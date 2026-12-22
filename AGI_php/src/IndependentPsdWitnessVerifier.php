<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.24 — independently inspect a serialized PSD completion witness.
 *
 * This verifier does not trust the generator's status or PSD claim. It checks
 * the matrix numerically, recomputes the payload fingerprint, and optionally
 * compares the witness with the original covariance graph.
 */
final class IndependentPsdWitnessVerifier
{
    public const VERSION = 'AL-186.24-PHP-0.1.0';

    public function verify(array $witness, ?array $sourceGraph = null, array $options = []): array
    {
        $issues = [];
        $tolerance = $options['numeric_tolerance'] ?? ($witness['numeric_tolerance'] ?? 1.0e-10);
        $maxNodes = $options['max_nodes'] ?? 64;
        $maxCells = $options['max_matrix_cells'] ?? 4096;

        if (!$this->finite($tolerance) || $tolerance < 0.0) {
            $issues[] = $this->issue('NUMERIC_TOLERANCE_INVALID', 'options.numeric_tolerance');
        }
        if (!is_int($maxNodes) || $maxNodes < 1) {
            $issues[] = $this->issue('MAX_NODES_INVALID', 'options.max_nodes');
        }
        if (!is_int($maxCells) || $maxCells < 1) {
            $issues[] = $this->issue('MAX_MATRIX_CELLS_INVALID', 'options.max_matrix_cells');
        }
        if (($witness['witness_schema_id'] ?? null) !== 'ithink.psd-covariance-completion-witness') {
            $issues[] = $this->issue('WITNESS_SCHEMA_ID_INVALID', 'witness.witness_schema_id');
        }
        if (($witness['witness_schema_version'] ?? null) !== '1.0.0') {
            $issues[] = $this->issue('WITNESS_SCHEMA_VERSION_UNSUPPORTED', 'witness.witness_schema_version');
        }
        if (!is_string($witness['graph_id'] ?? null) || trim($witness['graph_id']) === '') {
            $issues[] = $this->issue('GRAPH_ID_INVALID', 'witness.graph_id');
        }
        if (!is_string($witness['candidate_id'] ?? null) || trim($witness['candidate_id']) === '') {
            $issues[] = $this->issue('CANDIDATE_ID_INVALID', 'witness.candidate_id');
        }
        if (($witness['matrix_semantics'] ?? null) !== 'HYPOTHETICAL_PSD_COMPLETION_WITNESS') {
            $issues[] = $this->issue('MATRIX_SEMANTICS_INVALID', 'witness.matrix_semantics');
        }
        if (($witness['source_graph_modified'] ?? null) !== false) {
            $issues[] = $this->issue('SOURCE_IMMUTABILITY_CLAIM_INVALID', 'witness.source_graph_modified');
        }
        if (($witness['unknown_values_are_measurements'] ?? null) !== false) {
            $issues[] = $this->issue('EPISTEMIC_LABEL_INVALID', 'witness.unknown_values_are_measurements');
        }
        if (!is_string($witness['witness_sha256'] ?? null) || !preg_match('/^[a-f0-9]{64}$/', $witness['witness_sha256'])) {
            $issues[] = $this->issue('WITNESS_FINGERPRINT_INVALID', 'witness.witness_sha256');
        }
        $nodes = $witness['node_order'] ?? null;
        $matrix = $witness['matrix'] ?? null;
        if (!is_array($nodes) || !array_is_list($nodes) || $nodes === []) {
            $issues[] = $this->issue('NODE_ORDER_INVALID', 'witness.node_order');
        }
        if (!is_array($matrix) || !array_is_list($matrix)) {
            $issues[] = $this->issue('MATRIX_INVALID', 'witness.matrix');
        }
        if ($issues !== []) return $this->report('INVALID', $issues, null);

        $n = count($nodes);
        if ($n > $maxNodes || $n * $n > $maxCells) {
            return $this->report('LIMIT_EXCEEDED', [], [
                'node_count' => $n, 'matrix_cells' => $n * $n,
                'maximum_nodes' => $maxNodes, 'maximum_matrix_cells' => $maxCells,
            ]);
        }
        $seen = [];
        foreach ($nodes as $index => $id) {
            if (!is_string($id) || trim($id) === '') {
                $issues[] = $this->issue('NODE_ID_INVALID', 'witness.node_order.' . $index);
            } elseif (array_key_exists($id, $seen)) {
                $issues[] = $this->issue('NODE_ID_DUPLICATE', 'witness.node_order.' . $index);
            } else {
                $seen[$id] = $index;
            }
        }
        if (count($matrix) !== $n) $issues[] = $this->issue('MATRIX_ROW_COUNT_MISMATCH', 'witness.matrix');
        $numeric = [];
        foreach ($matrix as $i => $row) {
            if (!is_array($row) || !array_is_list($row) || count($row) !== $n) {
                $issues[] = $this->issue('MATRIX_ROW_DIMENSION_INVALID', 'witness.matrix.' . $i);
                continue;
            }
            $numericRow = [];
            foreach ($row as $j => $value) {
                if (!$this->finite($value)) {
                    $issues[] = $this->issue('MATRIX_VALUE_NOT_FINITE', 'witness.matrix.' . $i . '.' . $j);
                    $numericRow[] = 0.0;
                } else {
                    $numericRow[] = (float)$value;
                }
            }
            $numeric[] = $numericRow;
        }
        if ($issues !== []) return $this->report('INVALID', $issues, null);

        $matrixScale = 1.0;
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) $matrixScale = max($matrixScale, abs($numeric[$i][$j]));
        }
        $symmetryIssues = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $difference = abs($numeric[$i][$j] - $numeric[$j][$i]);
                $allowed = (float)$tolerance * $matrixScale;
                if ($difference > $allowed) {
                    $symmetryIssues[] = [
                        'code' => 'MATRIX_NOT_SYMMETRIC',
                        'left_index' => $i, 'right_index' => $j,
                        'upper_value' => $numeric[$i][$j],
                        'lower_value' => $numeric[$j][$i],
                        'absolute_difference' => $difference,
                        'allowed_difference' => $allowed,
                    ];
                }
            }
        }
        if ($symmetryIssues !== []) {
            return $this->report('MATRIX_NOT_SYMMETRIC', $symmetryIssues, [
                'matrix_scale' => $matrixScale,
                'source_graph_checked' => false,
                'fingerprint_checked' => false,
            ]);
        }

        $psd = $this->checkPsd($numeric, (float)$tolerance * $matrixScale);
        if (!$psd['accepted']) {
            return $this->report('NOT_PSD', [[
                'code' => $psd['code'],
                'pivot_index' => $psd['pivot_index'],
                'pivot_value' => $psd['pivot_value'],
                'minimum_residual_diagonal' => $psd['minimum_residual_diagonal'],
                'residual_max_abs' => $psd['residual_max_abs'],
                'allowed_tolerance' => (float)$tolerance * $matrixScale,
            ]], [
                'matrix_scale' => $matrixScale,
                'source_graph_checked' => false,
                'fingerprint_checked' => false,
            ]);
        }

        $fingerprintValid = $this->verifyFingerprint($witness);
        if (!$fingerprintValid) {
            return $this->report('FINGERPRINT_MISMATCH', [[
                'code' => 'WITNESS_FINGERPRINT_RECOMPUTATION_MISMATCH',
                'path' => 'witness.witness_sha256',
            ]], [
                'numerical_psd_check' => $psd,
                'source_graph_checked' => false,
                'fingerprint_checked' => true,
            ]);
        }

        $sourceCheck = null;
        if ($sourceGraph !== null) {
            if (($sourceGraph['graph_id'] ?? null) !== $witness['graph_id']) {
                return $this->report('SOURCE_MISMATCH', [$this->issue('SOURCE_GRAPH_ID_MISMATCH', 'source.graph_id')], [
                    'numerical_psd_check' => $psd,
                    'fingerprint_checked' => true,
                    'source_graph_checked' => true,
                ]);
            }
            $sourceCheck = $this->compareSource($sourceGraph, $nodes, $numeric, (float)$tolerance);
            if (!$sourceCheck['accepted']) {
                return $this->report('SOURCE_MISMATCH', $sourceCheck['issues'], [
                    'numerical_psd_check' => $psd,
                    'fingerprint_checked' => true,
                    'source_graph_checked' => true,
                    'source_comparison' => $sourceCheck,
                ]);
            }
        }

        return $this->report('VERIFIED', [], [
            'graph_id' => $witness['graph_id'],
            'candidate_id' => $witness['candidate_id'],
            'node_count' => $n,
            'matrix_scale' => $matrixScale,
            'numerical_psd_check' => $psd,
            'fingerprint_checked' => true,
            'fingerprint_valid' => true,
            'source_graph_checked' => $sourceGraph !== null,
            'source_comparison' => $sourceCheck,
            'matrix_semantics' => 'HYPOTHETICAL_PSD_COMPLETION_WITNESS',
            'measurement_truth_claim' => false,
            'digital_signature_verified' => false,
            'engine_version' => self::VERSION,
        ]);
    }

    private function checkPsd(array $matrix, float $tolerance): array
    {
        $n = count($matrix);
        $a = $matrix;
        $minimumDiagonal = INF;
        $maximumResidual = 0.0;

        for ($k = 0; $k < $n; $k++) {
            $pivotIndex = $k;
            $largestDiagonal = $a[$k][$k];
            for ($i = $k + 1; $i < $n; $i++) {
                if ($a[$i][$i] > $largestDiagonal) {
                    $largestDiagonal = $a[$i][$i];
                    $pivotIndex = $i;
                }
            }
            if ($largestDiagonal < -$tolerance) {
                return [
                    'accepted' => false, 'code' => 'NEGATIVE_RESIDUAL_DIAGONAL',
                    'pivot_index' => $pivotIndex, 'pivot_value' => $largestDiagonal,
                    'minimum_residual_diagonal' => min($minimumDiagonal, $largestDiagonal),
                    'residual_max_abs' => $maximumResidual,
                ];
            }
            if ($largestDiagonal <= $tolerance) {
                $minimumDiagonal = min($minimumDiagonal, $largestDiagonal);
                $maximumResidual = 0.0;
                for ($i = $k; $i < $n; $i++) {
                    for ($j = $k; $j < $n; $j++) {
                        $maximumResidual = max($maximumResidual, abs($a[$i][$j]));
                    }
                }
                if ($maximumResidual > $tolerance) {
                    return [
                        'accepted' => false, 'code' => 'NONZERO_RESIDUAL_WITH_ZERO_DIAGONAL',
                        'pivot_index' => $k, 'pivot_value' => $largestDiagonal,
                        'minimum_residual_diagonal' => $minimumDiagonal,
                        'residual_max_abs' => $maximumResidual,
                    ];
                }
                return [
                    'accepted' => true, 'code' => 'PSD_WITHIN_TOLERANCE',
                    'pivot_index' => $k, 'pivot_value' => $largestDiagonal,
                    'minimum_residual_diagonal' => $minimumDiagonal,
                    'residual_max_abs' => $maximumResidual,
                ];
            }

            if ($pivotIndex !== $k) {
                [$a[$k], $a[$pivotIndex]] = [$a[$pivotIndex], $a[$k]];
                for ($i = 0; $i < $n; $i++) {
                    [$a[$i][$k], $a[$i][$pivotIndex]] = [$a[$i][$pivotIndex], $a[$i][$k]];
                }
            }
            $pivot = $a[$k][$k];
            $minimumDiagonal = min($minimumDiagonal, $pivot);
            for ($i = $k + 1; $i < $n; $i++) {
                for ($j = $i; $j < $n; $j++) {
                    $updated = $a[$i][$j] - ($a[$i][$k] * $a[$j][$k] / $pivot);
                    if (!is_finite($updated)) {
                        return [
                            'accepted' => false, 'code' => 'PSD_RESIDUAL_NOT_FINITE',
                            'pivot_index' => $k, 'pivot_value' => $pivot,
                            'minimum_residual_diagonal' => $minimumDiagonal,
                            'residual_max_abs' => INF,
                        ];
                    }
                    $a[$i][$j] = $updated;
                    $a[$j][$i] = $updated;
                }
            }
        }
        return [
            'accepted' => true, 'code' => 'PSD_WITHIN_TOLERANCE',
            'pivot_index' => $n - 1, 'pivot_value' => $a[$n - 1][$n - 1],
            'minimum_residual_diagonal' => $minimumDiagonal,
            'residual_max_abs' => $maximumResidual,
        ];
    }

    private function verifyFingerprint(array $witness): bool
    {
        $expected = $witness['witness_sha256'] ?? null;
        unset($witness['witness_sha256']);
        if (!is_array($witness['matrix'] ?? null)) return false;
        $witness['matrix'] = array_map(
            fn($row) => array_map(fn($value) => sprintf('%.17g', (float)$value), $row),
            $witness['matrix']
        );
        try {
            $payload = json_encode(
                $witness,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
            );
        } catch (\JsonException) {
            return false;
        }
        return is_string($expected) && hash_equals($expected, hash('sha256', $payload));
    }

    private function compareSource(array $graph, array $nodeOrder, array $matrix, float $tolerance): array
    {
        $issues = [];
        if (($graph['graph_id'] ?? null) === null || !is_string($graph['graph_id']) || trim($graph['graph_id']) === '') {
            return ['accepted' => false, 'issues' => [$this->issue('SOURCE_GRAPH_ID_INVALID', 'source.graph_id')]];
        }
        $nodes = $graph['nodes'] ?? null;
        $edges = $graph['edges'] ?? null;
        if (!is_array($nodes) || !array_is_list($nodes) || !is_array($edges) || !array_is_list($edges)) {
            return ['accepted' => false, 'issues' => [$this->issue('SOURCE_GRAPH_STRUCTURE_INVALID', 'source')]];
        }
        if (count($nodes) !== count($nodeOrder)) {
            $issues[] = $this->issue('SOURCE_NODE_COUNT_MISMATCH', 'source.nodes');
        }
        $index = [];
        foreach ($nodes as $position => $node) {
            $id = is_array($node) ? ($node['quantity_id'] ?? null) : null;
            if (!is_string($id) || !isset($nodeOrder[$position]) || $id !== $nodeOrder[$position]) {
                $issues[] = $this->issue('SOURCE_NODE_ORDER_MISMATCH', 'source.nodes.' . $position);
            } else {
                $index[$id] = $position;
            }
        }
        if ($issues !== []) return ['accepted' => false, 'issues' => $issues];

        $seen = [];
        foreach ($edges as $position => $edge) {
            $path = 'source.edges.' . $position;
            if (!is_array($edge)) { $issues[] = $this->issue('SOURCE_EDGE_INVALID', $path); continue; }
            $left = $edge['left_id'] ?? null;
            $right = $edge['right_id'] ?? null;
            if (!is_string($left) || !array_key_exists($left, $index) || !is_string($right) || !array_key_exists($right, $index)) {
                $issues[] = $this->issue('SOURCE_EDGE_ENDPOINT_UNKNOWN', $path); continue;
            }
            $i = $index[$left]; $j = $index[$right];
            $key = min($i, $j) . ':' . max($i, $j);
            if (isset($seen[$key])) { $issues[] = $this->issue('SOURCE_DUPLICATE_PAIR', $path); continue; }
            $seen[$key] = true;
            $state = $edge['state'] ?? null;
            if ($state === 'UNKNOWN') {
                if (array_key_exists('value', $edge)) $issues[] = $this->issue('SOURCE_UNKNOWN_HAS_VALUE', $path . '.value');
                if ($i === $j) $issues[] = $this->issue('SOURCE_UNKNOWN_DIAGONAL', $path);
                continue;
            }
            if ($state === 'KNOWN_ZERO') {
                if (array_key_exists('value', $edge)) $issues[] = $this->issue('SOURCE_KNOWN_ZERO_HAS_VALUE', $path . '.value');
                $expected = 0.0;
            } elseif ($state === 'KNOWN_VALUE') {
                if (!$this->finite($edge['value'] ?? null)) { $issues[] = $this->issue('SOURCE_KNOWN_VALUE_INVALID', $path . '.value'); continue; }
                $expected = (float)$edge['value'];
                if ($i === $j && $expected < 0.0) { $issues[] = $this->issue('SOURCE_NEGATIVE_VARIANCE', $path); continue; }
            } else {
                $issues[] = $this->issue('SOURCE_EDGE_STATE_INVALID', $path . '.state');
                continue;
            }
            $actual = $matrix[$i][$j];
            $allowed = $tolerance * max(1.0, abs($expected), abs($actual));
            $difference = abs($actual - $expected);
            if ($difference > $allowed) {
                $issues[] = [
                    'code' => 'SOURCE_KNOWN_ENTRY_MISMATCH',
                    'path' => $path,
                    'left_id' => $left, 'right_id' => $right,
                    'expected' => $expected, 'actual' => $actual,
                    'absolute_difference' => $difference,
                    'allowed_difference' => $allowed,
                    'evidence_id' => $edge['evidence_id'] ?? null,
                    'source_ref' => $edge['source_ref'] ?? null,
                ];
            }
        }
        return ['accepted' => $issues === [], 'issues' => $issues, 'known_pairs_checked' => count($seen)];
    }

    private function finite(mixed $value): bool
    {
        return (is_int($value) || is_float($value)) && is_finite((float)$value);
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }

    private function report(string $status, array $issues, ?array $result): array
    {
        return [
            'schema_id' => 'ithink.independent-psd-witness-verification-report',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'status' => $status,
            'issue_count' => count($issues),
            'issues' => $issues,
            'result' => $result,
            'claims' => [
                'generator_status_trusted' => false,
                'matrix_numerically_checked' => in_array($status, ['VERIFIED', 'SOURCE_MISMATCH', 'FINGERPRINT_MISMATCH'], true),
                'fingerprint_checked' => in_array($status, ['VERIFIED', 'SOURCE_MISMATCH', 'FINGERPRINT_MISMATCH'], true),
                'source_graph_checked' => $result['source_graph_checked'] ?? false,
                'measurement_truth_proven' => false,
                'digital_signature_verified' => false,
            ],
        ];
    }
}
