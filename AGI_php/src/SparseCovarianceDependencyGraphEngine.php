<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.20 — sparse covariance evidence graph.
 *
 * The graph is an evidence-bearing representation, not a statistical
 * independence detector. Missing edges are UNSPECIFIED, never zero.
 */
final class SparseCovarianceDependencyGraphEngine
{
    public const VERSION = 'AL-186.20-PHP-0.1.0';

    /**
     * @param array<string,mixed> $graph
     * nodes: ordered [{quantity_id, unit?, role?}]
     * edges: [{left_id,right_id,state,value?,evidence_id?,source_ref?}]
     * state: KNOWN_VALUE | KNOWN_ZERO | UNKNOWN
     */
    public function analyze(array $graph): array
    {
        $issues = [];
        $nodes = $graph['nodes'] ?? null;
        $edges = $graph['edges'] ?? null;
        if (!is_string($graph['graph_id'] ?? null) || trim($graph['graph_id']) === '') {
            $issues[] = $this->issue('GRAPH_ID_INVALID', 'graph_id');
        }
        if (!is_array($nodes) || !array_is_list($nodes) || $nodes === []) {
            $issues[] = $this->issue('NODES_INVALID', 'nodes');
        }
        if (!is_array($edges) || !array_is_list($edges)) {
            $issues[] = $this->issue('EDGES_INVALID', 'edges');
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
                $issues[] = $this->issue('NODE_ID_DUPLICATE', 'nodes.' . $i . '.quantity_id');
                continue;
            }
            $ids[$id] = count($order);
            $order[] = $id;
        }
        if ($issues !== []) return $this->report('INVALID', $graph, $issues, null);

        $n = count($order);
        $records = [];
        $adjacency = array_fill(0, $n, []);
        $knownPairs = [];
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
            $key = $a <= $b ? $a . ':' . $b : $b . ':' . $a;
            if (isset($knownPairs[$key])) {
                $issues[] = $this->issue('DUPLICATE_UNORDERED_PAIR', $path);
                continue;
            }
            $knownPairs[$key] = true;
            $state = $edge['state'] ?? null;
            if (!in_array($state, ['KNOWN_VALUE', 'KNOWN_ZERO', 'UNKNOWN'], true)) {
                $issues[] = $this->issue('EDGE_STATE_INVALID', $path . '.state');
                continue;
            }
            $value = null;
            if ($state === 'KNOWN_VALUE') {
                if (!$this->finite($edge['value'] ?? null)) {
                    $issues[] = $this->issue('KNOWN_VALUE_NOT_FINITE', $path . '.value');
                    continue;
                }
                $value = (float) $edge['value'];
            } elseif (array_key_exists('value', $edge)) {
                $issues[] = $this->issue('VALUE_FOR_NON_VALUE_STATE', $path . '.value');
                continue;
            }
            if ($a === $b && in_array($state, ['UNKNOWN'], true)) {
                $issues[] = $this->issue('DIAGONAL_VARIANCE_MUST_BE_RESOLVED', $path);
            }
            if ($a === $b && $state === 'KNOWN_VALUE' && $value < 0.0) {
                $issues[] = $this->issue('NEGATIVE_VARIANCE', $path . '.value');
            }
            $records[] = [
                'left_id' => $left, 'right_id' => $right,
                'canonical_pair' => [$order[min($a, $b)], $order[max($a, $b)]],
                'state' => $state, 'value' => $value,
                'evidence_id' => $edge['evidence_id'] ?? null,
                'source_ref' => $edge['source_ref'] ?? null,
            ];
            if ($a !== $b && $state === 'KNOWN_VALUE' && $value != 0.0) {
                $adjacency[$a][] = $b;
                $adjacency[$b][] = $a;
            }
        }
        if ($issues !== []) return $this->report('INVALID', $graph, $issues, null);

        $knownEntries = [];
        $unknown = [];
        $resolvedPairCount = 0;
        foreach ($records as $record) {
            $a = $ids[$record['left_id']];
            $b = $ids[$record['right_id']];
            $state = $record['state'];
            if ($state === 'UNKNOWN') {
                $unknown[] = ['left_id' => $record['left_id'], 'right_id' => $record['right_id'], 'reason' => 'EXPLICITLY_UNKNOWN'];
                continue;
            }
            $value = $state === 'KNOWN_ZERO' ? 0.0 : $record['value'];
            $knownEntries[] = [
                'left_index' => min($a, $b), 'right_index' => max($a, $b),
                'left_id' => $order[min($a, $b)], 'right_id' => $order[max($a, $b)],
                'covariance' => $value,
            ];
            $resolvedPairCount++;
        }

        $expectedPairCount = intdiv($n * ($n + 1), 2);
        $unspecifiedPairCount = $expectedPairCount - count($records);
        $unspecifiedSample = [];
        if ($unspecifiedPairCount > 0) {
            $explicitKeys = [];
            foreach ($records as $record) {
                $a = $ids[$record['left_id']];
                $b = $ids[$record['right_id']];
                $explicitKeys[$a <= $b ? $a . ':' . $b : $b . ':' . $a] = true;
            }
            for ($i = 0; $i < $n && count($unspecifiedSample) < 100; $i++) {
                for ($j = $i; $j < $n && count($unspecifiedSample) < 100; $j++) {
                    if (!isset($explicitKeys[$i . ':' . $j])) {
                        $unspecifiedSample[] = ['left_id' => $order[$i], 'right_id' => $order[$j], 'reason' => 'NO_EDGE_RECORD'];
                    }
                }
            }
        }
        $components = $this->components($adjacency, $order);
        $complete = $unknown === [] && $unspecifiedPairCount === 0;
        $psd = null;
        $dense = null;
        if ($complete) {
            $dense = array_fill(0, $n, array_fill(0, $n, 0.0));
            foreach ($knownEntries as $entry) {
                $a = $entry['left_index'];
                $b = $entry['right_index'];
                $dense[$a][$b] = $entry['covariance'];
                $dense[$b][$a] = $entry['covariance'];
            }
            $tol = $graph['numeric_tolerance'] ?? 1.0e-12;
            if (!$this->finite($tol) || $tol < 0) {
                $issues[] = $this->issue('NUMERIC_TOLERANCE_INVALID', 'numeric_tolerance');
            } else {
                $psd = $this->positiveSemidefinite($dense, (float) $tol);
                if (!$psd) $issues[] = $this->issue('COVARIANCE_NOT_POSITIVE_SEMIDEFINITE', 'edges');
            }
        }
        if ($issues !== []) return $this->report('INVALID', $graph, $issues, null);

        $components = $this->components($adjacency, $order);
        $complete = $unknown === [] && $unspecified === [];
        $psd = null;
        if ($complete) {
            $dense = [];
            for ($i = 0; $i < $n; $i++) for ($j = 0; $j < $n; $j++) $dense[$i][$j] = (float) $matrix[$i][$j];
            $tol = $graph['numeric_tolerance'] ?? 1.0e-12;
            if (!$this->finite($tol) || $tol < 0) {
                $issues[] = $this->issue('NUMERIC_TOLERANCE_INVALID', 'numeric_tolerance');
            } else {
                $psd = $this->positiveSemidefinite($dense, (float) $tol);
                if (!$psd) $issues[] = $this->issue('COVARIANCE_NOT_POSITIVE_SEMIDEFINITE', 'edges');
            }
        }
        if ($issues !== []) return $this->report('INVALID', $graph, $issues, null);

        $details = [
            'node_order' => $order,
            'edge_records' => $records,
            'known_covariance_entries' => $knownEntries,
            'known_covariance_matrix' => $complete ? $dense : null,
            'expected_unordered_pair_count' => $expectedPairCount,
            'resolved_pair_count' => $resolvedPairCount,
            'unspecified_pair_count' => $unspecifiedPairCount,
            'unspecified_pair_sample' => $unspecifiedSample,
            'matrix_complete' => $complete,
            'matrix_status' => $complete ? ($psd ? 'COMPLETE_PSD' : 'COMPLETE_PSD_NOT_CONFIRMED') : 'INCOMPLETE',
            'unknown_pairs' => $unknown,
            'unspecified_pair_count' => $unspecifiedPairCount,
            'dependency_adjacency' => $this->adjacencyById($adjacency, $order),
            'connected_components' => $components,
            'claims' => [
                'missing_edge_means_zero' => false,
                'explicit_zero_is_distinguished' => true,
                'unknown_is_distinguished_from_unspecified' => true,
                'dependency_graph_uses_known_nonzero_covariance_edges_only' => true,
                'complete_matrix_psd_checked' => $complete,
                'statistical_independence_inferred' => false,
            ],
            'stage_versions' => ['engine' => self::VERSION],
        ];
        $payload = [
            'graph_id' => $graph['graph_id'],
            'node_order' => $order,
            'edge_records' => $records,
            'matrix_status' => $details['matrix_status'],
            'unknown_pairs' => $unknown,
            'unspecified_pair_count' => $unspecifiedPairCount,
            'stage_versions' => $details['stage_versions'],
        ];
        $details['provenance_payload'] = $payload;
        $details['record_sha256'] = hash('sha256', json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
        return $this->report($complete ? 'COMPLETE' : 'INCOMPLETE', $graph, [], $details);
    }

    private function components(array $adjacency, array $order): array
    {
        $seen = [];
        $result = [];
        foreach ($order as $start => $_id) {
            if (isset($seen[$start])) continue;
            $queue = [$start];
            $seen[$start] = true;
            $members = [];
            while ($queue !== []) {
                $current = array_shift($queue);
                $members[] = $order[$current];
                foreach ($adjacency[$current] as $next) {
                    if (!isset($seen[$next])) {
                        $seen[$next] = true;
                        $queue[] = $next;
                    }
                }
            }
            $result[] = $members;
        }
        return $result;
    }

    private function adjacencyById(array $adjacency, array $order): array
    {
        $result = [];
        foreach ($adjacency as $i => $neighbors) {
            $result[$order[$i]] = array_map(static fn(int $j): string => $order[$j], $neighbors);
        }
        return $result;
    }

    /** Pivoted Schur-complement test for positive semidefiniteness. */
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
            'schema_id' => 'ithink.sparse-covariance-dependency-graph-report',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'graph_id' => $graph['graph_id'] ?? null,
            'status' => $status,
            'issue_count' => count($issues),
            'issues' => $issues,
            'result' => $details,
            'claims' => [
                'graph_structure_analyzed' => $details !== null,
                'covariance_matrix_complete' => $details['matrix_complete'] ?? false,
                'statistical_independence_proven' => false,
                'causality_inferred' => false,
            ],
            'limitations' => [
                'A missing edge is unspecified, not a zero covariance.',
                'An UNKNOWN edge is explicit epistemic uncertainty, not a numeric value.',
                'Only explicitly known nonzero covariance edges enter dependency connectivity.',
                'A covariance dependency edge does not establish causality.',
                'A zero covariance does not establish statistical independence in general.',
                'Positive-semidefinite validation is performed only for a complete matrix.',
                'The graph does not infer missing covariance entries.',
            ],
        ];
    }
}
