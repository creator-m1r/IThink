<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.23 — construct and verify a PSD covariance witness from explicit
 * caller-supplied hypothetical Gram coordinates.
 *
 * The source graph is never modified. Coordinates are candidate assumptions,
 * not measurements. The generated matrix is a mathematical witness only.
 */
final class SparsePsdCompletionWitnessGenerator
{
    public const VERSION = 'AL-186.23-PHP-0.1.0';

    public function generate(array $graph, array $candidate): array
    {
        $issues = [];
        $graphId = $graph['graph_id'] ?? null;
        $candidateId = $candidate['candidate_id'] ?? null;
        $nodes = $graph['nodes'] ?? null;
        $edges = $graph['edges'] ?? null;
        $vectors = $candidate['vectors'] ?? null;
        $tolerance = $candidate['numeric_tolerance'] ?? 1.0e-10;
        $maxNodes = $candidate['max_nodes'] ?? 64;
        $maxDimension = $candidate['max_dimension'] ?? 64;
        $maxCells = $candidate['max_matrix_cells'] ?? 4096;

        if (!is_string($graphId) || trim($graphId) === '') $issues[] = $this->issue('GRAPH_ID_INVALID', 'graph.graph_id');
        if (!is_string($candidateId) || trim($candidateId) === '') $issues[] = $this->issue('CANDIDATE_ID_INVALID', 'candidate.candidate_id');
        if (!is_array($nodes) || !array_is_list($nodes) || $nodes === []) $issues[] = $this->issue('NODES_INVALID', 'graph.nodes');
        if (!is_array($edges) || !array_is_list($edges)) $issues[] = $this->issue('EDGES_INVALID', 'graph.edges');
        if (!is_array($vectors) || $vectors === []) $issues[] = $this->issue('CANDIDATE_VECTORS_INVALID', 'candidate.vectors');
        if (!$this->finite($tolerance) || $tolerance < 0.0) $issues[] = $this->issue('NUMERIC_TOLERANCE_INVALID', 'candidate.numeric_tolerance');
        if (!is_int($maxNodes) || $maxNodes < 1) $issues[] = $this->issue('MAX_NODES_INVALID', 'candidate.max_nodes');
        if (!is_int($maxDimension) || $maxDimension < 1) $issues[] = $this->issue('MAX_DIMENSION_INVALID', 'candidate.max_dimension');
        if (!is_int($maxCells) || $maxCells < 1) $issues[] = $this->issue('MAX_MATRIX_CELLS_INVALID', 'candidate.max_matrix_cells');
        if ($issues !== []) return $this->report('INVALID', $graphId, $candidateId, $issues, null);

        $n = count($nodes);
        if ($n > $maxNodes || $n * $n > $maxCells) {
            return $this->report('LIMIT_EXCEEDED', $graphId, $candidateId, [], [
                'node_count' => $n, 'maximum_nodes' => $maxNodes,
                'matrix_cells' => $n * $n, 'maximum_matrix_cells' => $maxCells,
            ]);
        }

        $ids = [];
        foreach ($nodes as $index => $node) {
            if (!is_array($node) || !is_string($node['quantity_id'] ?? null) || trim($node['quantity_id']) === '') {
                $issues[] = $this->issue('NODE_ID_INVALID', 'graph.nodes.' . $index);
                continue;
            }
            $id = $node['quantity_id'];
            if (array_key_exists($id, $ids)) $issues[] = $this->issue('NODE_ID_DUPLICATE', 'graph.nodes.' . $index);
            else $ids[$id] = $index;
        }
        if ($issues !== []) return $this->report('INVALID', $graphId, $candidateId, $issues, null);

        $dimension = null;
        $orderedVectors = [];
        foreach ($nodes as $index => $node) {
            $id = $node['quantity_id'];
            if (!array_key_exists($id, $vectors) || !is_array($vectors[$id]) || !array_is_list($vectors[$id]) || $vectors[$id] === []) {
                $issues[] = $this->issue('CANDIDATE_VECTOR_MISSING_OR_INVALID', 'candidate.vectors.' . $id);
                continue;
            }
            $vector = $vectors[$id];
            if ($dimension === null) $dimension = count($vector);
            if (count($vector) !== $dimension) {
                $issues[] = $this->issue('CANDIDATE_VECTOR_DIMENSION_MISMATCH', 'candidate.vectors.' . $id);
                continue;
            }
            if (count($vector) > $maxDimension) {
                $issues[] = $this->issue('MAX_DIMENSION_EXCEEDED', 'candidate.vectors.' . $id);
                continue;
            }
            foreach ($vector as $coordinate => $value) {
                if (!$this->finite($value)) $issues[] = $this->issue('CANDIDATE_COORDINATE_NOT_FINITE', 'candidate.vectors.' . $id . '.' . $coordinate);
            }
            $orderedVectors[] = array_map('floatval', $vector);
        }
        foreach ($vectors as $id => $_) {
            if (!is_string($id) || !array_key_exists($id, $ids)) $issues[] = $this->issue('CANDIDATE_VECTOR_FOR_UNKNOWN_NODE', 'candidate.vectors.' . (string)$id);
        }
        if ($issues !== []) return $this->report('INVALID', $graphId, $candidateId, $issues, null);

        $knownPairs = [];
        foreach ($edges as $index => $edge) {
            $path = 'graph.edges.' . $index;
            if (!is_array($edge)) { $issues[] = $this->issue('EDGE_INVALID', $path); continue; }
            $left = $edge['left_id'] ?? null;
            $right = $edge['right_id'] ?? null;
            if (!is_string($left) || !array_key_exists($left, $ids) || !is_string($right) || !array_key_exists($right, $ids)) {
                $issues[] = $this->issue('EDGE_ENDPOINT_UNKNOWN', $path); continue;
            }
            $i = $ids[$left]; $j = $ids[$right];
            $key = min($i, $j) . ':' . max($i, $j);
            if (array_key_exists($key, $knownPairs)) { $issues[] = $this->issue('DUPLICATE_UNORDERED_PAIR', $path); continue; }
            $state = $edge['state'] ?? null;
            if (!in_array($state, ['KNOWN_VALUE', 'KNOWN_ZERO', 'UNKNOWN'], true)) {
                $issues[] = $this->issue('EDGE_STATE_INVALID', $path); continue;
            }
            if ($state === 'KNOWN_VALUE') {
                if (!$this->finite($edge['value'] ?? null)) { $issues[] = $this->issue('KNOWN_VALUE_NOT_FINITE', $path . '.value'); continue; }
                $value = (float)$edge['value'];
            } else {
                if (array_key_exists('value', $edge)) { $issues[] = $this->issue('VALUE_FOR_NON_VALUE_STATE', $path . '.value'); continue; }
                if ($state === 'UNKNOWN' && $i === $j) { $issues[] = $this->issue('UNKNOWN_DIAGONAL_VARIANCE', $path); continue; }
                $value = $state === 'KNOWN_ZERO' ? 0.0 : null;
            }
            if ($i === $j && $value !== null && $value < 0.0) { $issues[] = $this->issue('NEGATIVE_VARIANCE', $path); continue; }
            $knownPairs[$key] = ['left_index' => $i, 'right_index' => $j, 'state' => $state, 'value' => $value, 'evidence_id' => $edge['evidence_id'] ?? null, 'source_ref' => $edge['source_ref'] ?? null];
        }
        if ($issues !== []) return $this->report('INVALID', $graphId, $candidateId, $issues, null);

        $matrix = array_fill(0, $n, array_fill(0, $n, 0.0));
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i; $j < $n; $j++) {
                $sum = 0.0;
                for ($k = 0; $k < $dimension; $k++) {
                    $product = $orderedVectors[$i][$k] * $orderedVectors[$j][$k];
                    if (!is_finite($product)) {
                        $issues[] = $this->issue('GRAM_PRODUCT_NOT_FINITE', 'candidate.vectors.' . $i . ':' . $j . '.' . $k);
                        break 2;
                    }
                    $sum += $product;
                    if (!is_finite($sum)) {
                        $issues[] = $this->issue('GRAM_SUM_NOT_FINITE', 'candidate.vectors.' . $i . ':' . $j);
                        break 2;
                    }
                }
                $matrix[$i][$j] = $sum;
                $matrix[$j][$i] = $sum;
            }
        }
        if ($issues !== []) return $this->report('INVALID', $graphId, $candidateId, $issues, null);

        $mismatches = [];
        foreach ($knownPairs as $key => $record) {
            if (!in_array($record['state'], ['KNOWN_VALUE', 'KNOWN_ZERO'], true)) continue;
            $i = $record['left_index']; $j = $record['right_index'];
            $expected = (float)$record['value'];
            $actual = $matrix[$i][$j];
            $scale = max(1.0, abs($expected), abs($actual));
            $difference = abs($actual - $expected);
            if ($difference > (float)$tolerance * $scale) {
                $mismatches[] = [
                    'pair_key' => $key,
                    'left_id' => $nodes[$i]['quantity_id'],
                    'right_id' => $nodes[$j]['quantity_id'],
                    'expected_known_value' => $expected,
                    'candidate_value' => $actual,
                    'absolute_difference' => $difference,
                    'allowed_difference' => (float)$tolerance * $scale,
                    'evidence_id' => $record['evidence_id'],
                    'source_ref' => $record['source_ref'],
                ];
            }
        }
        if ($mismatches !== []) {
            return $this->report('CANDIDATE_REJECTED', $graphId, $candidateId, [], [
                'mismatch_count' => count($mismatches),
                'mismatches' => $mismatches,
                'source_graph_modified' => false,
                'candidate_values_are_measurements' => false,
                'psd_by_gram_construction' => true,
            ]);
        }

        $unknownCount = count(array_filter($knownPairs, fn($pair) => $pair['state'] === 'UNKNOWN'));
        $unspecifiedCount = intdiv($n * ($n + 1), 2) - count($knownPairs);
        $witness = [
            'witness_schema_id' => 'ithink.psd-covariance-completion-witness',
            'witness_schema_version' => '1.0.0',
            'graph_id' => $graphId,
            'candidate_id' => $candidateId,
            'node_order' => array_map(fn($node) => $node['quantity_id'], $nodes),
            'matrix' => $matrix,
            'matrix_semantics' => 'HYPOTHETICAL_PSD_COMPLETION_WITNESS',
            'candidate_representation' => 'CALLER_SUPPLIED_EUCLIDEAN_GRAM_VECTORS',
            'candidate_dimension' => $dimension,
            'source_known_pairs_checked' => count(array_filter($knownPairs, fn($pair) => in_array($pair['state'], ['KNOWN_VALUE', 'KNOWN_ZERO'], true))),
            'unknown_pairs_assigned_hypothetically' => $unknownCount,
            'unspecified_pairs_assigned_hypothetically' => $unspecifiedCount,
            'unknown_values_are_measurements' => false,
            'source_graph_modified' => false,
            'psd_guarantee' => 'GRAM_MATRIX_IS_POSITIVE_SEMIDEFINITE_IN_EXACT_ARITHMETIC; FLOATING_POINT_VALUES_REQUIRE NUMERICAL REVIEW',
            'numeric_tolerance' => (float)$tolerance,
            'engine_version' => self::VERSION,
        ];
        $fingerprintPayload = $witness;
        $fingerprintPayload['matrix'] = array_map(fn($row) => array_map(fn($v) => sprintf('%.17g', $v), $row), $matrix);
        $witness['witness_sha256'] = hash('sha256', json_encode($fingerprintPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
        return $this->report('WITNESS_ACCEPTED', $graphId, $candidateId, [], $witness);
    }

    private function finite(mixed $value): bool
    {
        return (is_int($value) || is_float($value)) && is_finite((float)$value);
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }

    private function report(string $status, ?string $graphId, ?string $candidateId, array $issues, ?array $result): array
    {
        return [
            'schema_id' => 'ithink.psd-completion-witness-report',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'graph_id' => $graphId,
            'candidate_id' => $candidateId,
            'status' => $status,
            'issue_count' => count($issues),
            'issues' => $issues,
            'result' => $result,
            'claims' => [
                'source_graph_modified' => false,
                'unknown_covariance_inferred_as_measurement' => false,
                'unspecified_covariance_inferred_as_measurement' => false,
                'witness_is_psd_by_gram_construction' => $status === 'WITNESS_ACCEPTED' || $status === 'CANDIDATE_REJECTED',
                'candidate_vectors_are_measurements' => false,
            ],
        ];
    }
}
