<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.21 — consistency analysis for partially specified covariance graphs.
 *
 * This component checks necessary PSD conditions and reports pairwise bounds.
 * It never fills unknown entries or claims a PSD completion from local checks.
 */
final class CovarianceCompletionConsistencyAnalyzer
{
    public const VERSION = 'AL-186.21-PHP-0.1.0';

    public function analyze(array $graph): array
    {
        $issues = [];
        $nodes = $graph['nodes'] ?? null;
        $edges = $graph['edges'] ?? null;
        $tol = $graph['numeric_tolerance'] ?? 1.0e-12;
        if (!is_string($graph['graph_id'] ?? null) || trim($graph['graph_id']) === '') {
            $issues[] = $this->issue('GRAPH_ID_INVALID', 'graph_id');
        }
        if (!is_array($nodes) || !array_is_list($nodes) || $nodes === []) {
            $issues[] = $this->issue('NODES_INVALID', 'nodes');
        }
        if (!is_array($edges) || !array_is_list($edges)) {
            $issues[] = $this->issue('EDGES_INVALID', 'edges');
        }
        if (!$this->finite($tol) || $tol < 0) {
            $issues[] = $this->issue('NUMERIC_TOLERANCE_INVALID', 'numeric_tolerance');
        }
        if ($issues !== []) return $this->report('INVALID', $graph, $issues, null);

        $ids = [];
        $order = [];
        foreach ($nodes as $i => $node) {
            if (!is_array($node) || !is_string($node['quantity_id'] ?? null) || trim($node['quantity_id']) === '') {
                $issues[] = $this->issue('NODE_ID_INVALID', 'nodes.' . $i);
                continue;
            }
            $id = $node['quantity_id'];
            if (isset($ids[$id])) {
                $issues[] = $this->issue('NODE_ID_DUPLICATE', 'nodes.' . $i);
                continue;
            }
            $ids[$id] = count($order);
            $order[] = $id;
        }
        if ($issues !== []) return $this->report('INVALID', $graph, $issues, null);

        $n = count($order);
        $values = [];
        $states = [];
        $evidence = [];
        foreach ($edges as $i => $edge) {
            $path = 'edges.' . $i;
            if (!is_array($edge)) {
                $issues[] = $this->issue('EDGE_INVALID', $path);
                continue;
            }
            $left = $edge['left_id'] ?? null;
            $right = $edge['right_id'] ?? null;
            if (!is_string($left) || !isset($ids[$left]) || !is_string($right) || !isset($ids[$right])) {
                $issues[] = $this->issue('EDGE_ENDPOINT_UNKNOWN', $path);
                continue;
            }
            $a = $ids[$left];
            $b = $ids[$right];
            $i0 = min($a, $b);
            $j0 = max($a, $b);
            $key = $i0 . ':' . $j0;
            if (isset($states[$key])) {
                $issues[] = $this->issue('DUPLICATE_UNORDERED_PAIR', $path);
                continue;
            }
            $state = $edge['state'] ?? null;
            if (!in_array($state, ['KNOWN_VALUE', 'KNOWN_ZERO', 'UNKNOWN'], true)) {
                $issues[] = $this->issue('EDGE_STATE_INVALID', $path . '.state');
                continue;
            }
            if ($state === 'KNOWN_VALUE') {
                if (!$this->finite($edge['value'] ?? null)) {
                    $issues[] = $this->issue('KNOWN_VALUE_NOT_FINITE', $path . '.value');
                    continue;
                }
                $value = (float) $edge['value'];
            } else {
                if (array_key_exists('value', $edge)) {
                    $issues[] = $this->issue('VALUE_FOR_NON_VALUE_STATE', $path . '.value');
                    continue;
                }
                $value = $state === 'KNOWN_ZERO' ? 0.0 : null;
            }
            if ($i0 === $j0 && $state === 'UNKNOWN') {
                $issues[] = $this->issue('DIAGONAL_VARIANCE_UNKNOWN', $path);
                continue;
            }
            if ($i0 === $j0 && $value !== null && $value < 0.0) {
                $issues[] = $this->issue('NEGATIVE_VARIANCE', $path . '.value');
                continue;
            }
            $states[$key] = $state;
            $values[$key] = $value;
            $evidence[$key] = [
                'evidence_id' => $edge['evidence_id'] ?? null,
                'source_ref' => $edge['source_ref'] ?? null,
            ];
        }
        if ($issues !== []) return $this->report('INVALID', $graph, $issues, null);

        $knownVariance = [];
        for ($i = 0; $i < $n; $i++) {
            $key = $i . ':' . $i;
            if (isset($states[$key]) && in_array($states[$key], ['KNOWN_VALUE', 'KNOWN_ZERO'], true)) {
                $knownVariance[$i] = (float) $values[$key];
            }
        }

        $pairwiseBounds = [];
        $contradictions = [];
        $unknownPairs = [];
        $unspecifiedPairs = [];
        $expectedPairs = intdiv($n * ($n + 1), 2);
        foreach ($states as $key => $state) {
            if ($state === 'UNKNOWN') $unknownPairs[] = $key;
        }
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $key = $i . ':' . $j;
                $state = $states[$key] ?? 'UNSPECIFIED';
                if ($state === 'UNSPECIFIED') $unspecifiedPairs[] = [$order[$i], $order[$j]];
                if (!isset($knownVariance[$i], $knownVariance[$j])) continue;
                $varianceProduct = $knownVariance[$i] * $knownVariance[$j];
                if (!is_finite($varianceProduct)) {
                    $issues[] = $this->issue('PAIRWISE_BOUND_OVERFLOW', 'nodes.' . $i . ':' . $j);
                    continue;
                }
                $limit = sqrt($varianceProduct);
                if (!is_finite($limit)) {
                    $issues[] = $this->issue('PAIRWISE_BOUND_NOT_FINITE', 'nodes.' . $i . ':' . $j);
                    continue;
                }
                $lower = -$limit;
                $upper = $limit;
                $record = [
                    'left_id' => $order[$i], 'right_id' => $order[$j],
                    'state' => $state,
                    'necessary_lower_bound' => $lower,
                    'necessary_upper_bound' => $upper,
                    'bound_type' => 'PAIRWISE_CAUCHY_SCHWARZ_NECESSARY_ONLY',
                ];
                if (in_array($state, ['KNOWN_VALUE', 'KNOWN_ZERO'], true)) {
                    $value = (float) $values[$key];
                    $record['known_value'] = $value;
                    if ($value < $lower - (float) $tol || $value > $upper + (float) $tol) {
                        $contradictions[] = [
                            'code' => 'PAIRWISE_COVARIANCE_BOUND_VIOLATION',
                            'left_id' => $order[$i], 'right_id' => $order[$j],
                            'value' => $value, 'lower' => $lower, 'upper' => $upper,
                        ];
                    }
                }
                $pairwiseBounds[] = $record;
            }
        }

        $fullySpecifiedTriplesChecked = 0;
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                for ($k = $j + 1; $k < $n; $k++) {
                    $keys = [$i . ':' . $i, $j . ':' . $j, $k . ':' . $k, $i . ':' . $j, $i . ':' . $k, $j . ':' . $k];
                    $completeTriple = true;
                    foreach ($keys as $key) {
                        if (!isset($states[$key]) || !in_array($states[$key], ['KNOWN_VALUE', 'KNOWN_ZERO'], true)) {
                            $completeTriple = false;
                            break;
                        }
                    }
                    if (!$completeTriple) continue;
                    $fullySpecifiedTriplesChecked++;
                    $matrix = [
                        [(float)$values[$i.':'.$i], (float)$values[$i.':'.$j], (float)$values[$i.':'.$k]],
                        [(float)$values[$i.':'.$j], (float)$values[$j.':'.$j], (float)$values[$j.':'.$k]],
                        [(float)$values[$i.':'.$k], (float)$values[$j.':'.$k], (float)$values[$k.':'.$k]],
                    ];
                    if (!$this->positiveSemidefinite($matrix, (float) $tol)) {
                        $contradictions[] = [
                            'code' => 'FULLY_SPECIFIED_3X3_PRINCIPAL_SUBMATRIX_NOT_PSD',
                            'quantity_ids' => [$order[$i], $order[$j], $order[$k]],
                        ];
                    }
                }
            }
        }

        $complete = count($states) === $expectedPairs
            && count($unknownPairs) === 0;
        $fullMatrixPsd = null;
        if ($complete && $contradictions === []) {
            $dense = array_fill(0, $n, array_fill(0, $n, 0.0));
            foreach ($states as $key => $state) {
                [$i, $j] = array_map('intval', explode(':', $key));
                $dense[$i][$j] = (float) $values[$key];
                $dense[$j][$i] = (float) $values[$key];
            }
            $fullMatrixPsd = $this->positiveSemidefinite($dense, (float) $tol);
            if (!$fullMatrixPsd) {
                $contradictions[] = ['code' => 'COMPLETE_COVARIANCE_MATRIX_NOT_PSD'];
            }
        }

        $status = $contradictions !== [] ? 'CONTRADICTION'
            : (($unknownPairs !== [] || $unspecifiedPairs !== []) ? 'INDETERMINATE' : 'NO_CONTRADICTION_FOUND');
        $details = [
            'node_order' => $order,
            'known_pair_count' => count($states) - count($unknownPairs),
            'unknown_pair_count' => count($unknownPairs),
            'unspecified_pair_count' => count($unspecifiedPairs),
            'pairwise_necessary_bounds' => $pairwiseBounds,
            'fully_specified_3x3_principal_submatrices_checked' => $fullySpecifiedTriplesChecked,
            'contradictions' => $contradictions,
            'full_matrix_psd_confirmed' => $fullMatrixPsd === true,
            'completion_existence_proven' => false,
            'completion_constructed' => false,
            'unknown_pairs_are_not_zero' => true,
            'unspecified_pairs_are_not_zero' => true,
            'limitations' => [
                'Pairwise bounds are necessary but not sufficient for a global PSD completion.',
                'Fully specified 3x3 principal submatrices are checked; all larger partially specified principal patterns are not exhaustively enumerated.',
                'INDETERMINATE does not mean impossible and does not mean a completion exists.',
                'NO_CONTRADICTION_FOUND is not a completion-existence proof for incomplete matrices.',
                'No unknown covariance value is inferred or materialized.',
            ],
        ];
        $payload = [
            'graph_id' => $graph['graph_id'],
            'node_order' => $order,
            'states' => $states,
            'values' => $values,
            'numeric_tolerance' => (float) $tol,
            'engine_version' => self::VERSION,
            'status' => $status,
            'contradictions' => $contradictions,
        ];
        $details['provenance_payload'] = $payload;
        $details['record_sha256'] = hash('sha256', json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
        return $this->report($status, $graph, [], $details);
    }

    private function positiveSemidefinite(array $matrix, float $tolerance): bool
    {
        $n = count($matrix);
        for ($k = 0; $k < $n; $k++) {
            $pivotIndex = $k;
            for ($i = $k + 1; $i < $n; $i++) if ($matrix[$i][$i] > $matrix[$pivotIndex][$pivotIndex]) $pivotIndex = $i;
            if ($pivotIndex !== $k) {
                [$matrix[$k], $matrix[$pivotIndex]] = [$matrix[$pivotIndex], $matrix[$k]];
                for ($i = 0; $i < $n; $i++) [$matrix[$i][$k], $matrix[$i][$pivotIndex]] = [$matrix[$i][$pivotIndex], $matrix[$i][$k]];
            }
            $pivot = $matrix[$k][$k];
            if ($pivot < -$tolerance) return false;
            if ($pivot <= $tolerance) {
                for ($i = $k; $i < $n; $i++) for ($j = $k; $j < $n; $j++) {
                    if (abs($matrix[$i][$j]) > $tolerance) return false;
                }
                return true;
            }
            for ($i = $k + 1; $i < $n; $i++) for ($j = $k + 1; $j < $n; $j++) {
                $matrix[$i][$j] -= ($matrix[$i][$k] * $matrix[$k][$j]) / $pivot;
                if (!is_finite($matrix[$i][$j])) return false;
            }
        }
        return true;
    }

    private function finite(mixed $value): bool
    {
        return (is_int($value) || is_float($value)) && is_finite((float) $value);
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }

    private function report(string $status, array $graph, array $issues, ?array $details): array
    {
        return [
            'schema_id' => 'ithink.covariance-completion-consistency-report',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'graph_id' => $graph['graph_id'] ?? null,
            'status' => $status,
            'issue_count' => count($issues),
            'issues' => $issues,
            'result' => $details,
            'claims' => [
                'contradiction_detected' => $status === 'CONTRADICTION',
                'completion_existence_proven' => false,
                'unknown_covariance_inferred' => false,
                'statistical_independence_inferred' => false,
                'causality_inferred' => false,
            ],
        ];
    }
}
