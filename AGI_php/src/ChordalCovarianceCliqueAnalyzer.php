<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.22 — chordal pattern, maximal cliques and PSD completion analysis.
 *
 * The specified pattern contains only explicitly known off-diagonal entries.
 * UNKNOWN and absent pairs are not graph edges and are never assigned zero.
 */
final class ChordalCovarianceCliqueAnalyzer
{
    public const VERSION = 'AL-186.22-PHP-0.1.0';

    public function analyze(array $graph): array
    {
        $issues = [];
        $nodes = $graph['nodes'] ?? null;
        $edges = $graph['edges'] ?? null;
        $tolerance = $graph['numeric_tolerance'] ?? 1.0e-12;
        $maxNodes = $graph['max_nodes'] ?? 48;
        $maxCliqueSearchSteps = $graph['max_clique_search_steps'] ?? 100000;
        if (!is_string($graph['graph_id'] ?? null) || trim($graph['graph_id']) === '') $issues[] = $this->issue('GRAPH_ID_INVALID', 'graph_id');
        if (!is_array($nodes) || !array_is_list($nodes) || $nodes === []) $issues[] = $this->issue('NODES_INVALID', 'nodes');
        if (!is_array($edges) || !array_is_list($edges)) $issues[] = $this->issue('EDGES_INVALID', 'edges');
        if (!$this->finite($tolerance) || $tolerance < 0) $issues[] = $this->issue('NUMERIC_TOLERANCE_INVALID', 'numeric_tolerance');
        if (!is_int($maxNodes) || $maxNodes < 1) $issues[] = $this->issue('MAX_NODES_INVALID', 'max_nodes');
        if (!is_int($maxCliqueSearchSteps) || $maxCliqueSearchSteps < 1) $issues[] = $this->issue('MAX_CLIQUE_SEARCH_STEPS_INVALID', 'max_clique_search_steps');
        if ($issues !== []) return $this->report('INVALID', $graph, $issues, null);

        $n = count($nodes);
        if ($n > $maxNodes) return $this->report('LIMIT_EXCEEDED', $graph, [], ['limit' => 'max_nodes', 'observed' => $n, 'maximum' => $maxNodes]);
        $ids = [];
        foreach ($nodes as $i => $node) {
            if (!is_array($node) || !is_string($node['quantity_id'] ?? null) || trim($node['quantity_id']) === '') {
                $issues[] = $this->issue('NODE_ID_INVALID', 'nodes.' . $i);
                continue;
            }
            $id = $node['quantity_id'];
            if (isset($ids[$id])) $issues[] = $this->issue('NODE_ID_DUPLICATE', 'nodes.' . $i);
            else $ids[$id] = $i;
        }
        if ($issues !== []) return $this->report('INVALID', $graph, $issues, null);

        $adj = array_fill(0, $n, []);
        $known = [];
        $variances = [];
        foreach ($edges as $index => $edge) {
            $path = 'edges.' . $index;
            if (!is_array($edge)) { $issues[] = $this->issue('EDGE_INVALID', $path); continue; }
            $left = $edge['left_id'] ?? null;
            $right = $edge['right_id'] ?? null;
            if (!is_string($left) || !array_key_exists($left, $ids) || !is_string($right) || !array_key_exists($right, $ids)) {
                $issues[] = $this->issue('EDGE_ENDPOINT_UNKNOWN', $path); continue;
            }
            $i = $ids[$left]; $j = $ids[$right];
            $a = min($i, $j); $b = max($i, $j); $key = $a . ':' . $b;
            if (isset($known[$key])) { $issues[] = $this->issue('DUPLICATE_UNORDERED_PAIR', $path); continue; }
            $state = $edge['state'] ?? null;
            if (!in_array($state, ['KNOWN_VALUE', 'KNOWN_ZERO', 'UNKNOWN'], true)) { $issues[] = $this->issue('EDGE_STATE_INVALID', $path); continue; }
            if ($state === 'KNOWN_VALUE') {
                if (!$this->finite($edge['value'] ?? null)) { $issues[] = $this->issue('KNOWN_VALUE_NOT_FINITE', $path . '.value'); continue; }
                $value = (float)$edge['value'];
            } else {
                if (array_key_exists('value', $edge)) { $issues[] = $this->issue('VALUE_FOR_NON_VALUE_STATE', $path . '.value'); continue; }
                $value = $state === 'KNOWN_ZERO' ? 0.0 : null;
            }
            if ($i === $j) {
                if ($state === 'UNKNOWN') { $issues[] = $this->issue('DIAGONAL_VARIANCE_UNKNOWN', $path); continue; }
                if ($value < 0.0) { $issues[] = $this->issue('NEGATIVE_VARIANCE', $path); continue; }
                $variances[$i] = $value;
            } else {
                $known[$key] = ['state' => $state, 'value' => $value];
                if (in_array($state, ['KNOWN_VALUE', 'KNOWN_ZERO'], true)) {
                    $adj[$i][$j] = true;
                    $adj[$j][$i] = true;
                }
            }
        }
        if ($issues !== []) return $this->report('INVALID', $graph, $issues, null);

        $mcs = $this->maximumCardinalitySearch($adj, $n);
        $peo = array_reverse($mcs['selection']);
        $chordality = $this->checkPerfectEliminationOrder($adj, $peo);
        $searchSteps = 0;
        $limitReached = false;
        $cliques = $this->maximalCliques($adj, $n, $searchSteps, $maxCliqueSearchSteps, $limitReached);
        if ($limitReached) return $this->report('LIMIT_EXCEEDED', $graph, [], [
            'limit' => 'max_clique_search_steps', 'observed' => $searchSteps, 'maximum' => $maxCliqueSearchSteps,
            'chordal' => $chordality['chordal'], 'perfect_elimination_order' => array_map(fn($i) => $nodes[$i]['quantity_id'], $peo),
        ]);

        $cliqueReports = [];
        $contradictions = [];
        foreach ($cliques as $cliqueIndex => $clique) {
            $missingDiagonal = [];
            foreach ($clique as $vertex) if (!array_key_exists($vertex, $variances)) $missingDiagonal[] = $nodes[$vertex]['quantity_id'];
            $matrix = [];
            $fullyKnown = $missingDiagonal === [];
            foreach ($clique as $i) {
                $row = [];
                foreach ($clique as $j) {
                    if ($i === $j) { $row[] = $variances[$i] ?? null; continue; }
                    $key = min($i, $j) . ':' . max($i, $j);
                    if (!isset($known[$key]) || !in_array($known[$key]['state'], ['KNOWN_VALUE', 'KNOWN_ZERO'], true)) {
                        $fullyKnown = false; $row[] = null;
                    } else $row[] = (float)$known[$key]['value'];
                }
                $matrix[] = $row;
            }
            $psd = $fullyKnown ? $this->positiveSemidefinite($matrix, (float)$tolerance) : null;
            if ($fullyKnown && $psd === false) {
                $contradictions[] = ['code' => 'MAXIMAL_CLIQUE_NOT_PSD', 'clique_index' => $cliqueIndex,
                    'quantity_ids' => array_map(fn($v) => $nodes[$v]['quantity_id'], $clique)];
            }
            $cliqueReports[] = [
                'clique_index' => $cliqueIndex,
                'quantity_ids' => array_map(fn($v) => $nodes[$v]['quantity_id'], $clique),
                'fully_specified' => $fullyKnown,
                'missing_diagonal_variances' => $missingDiagonal,
                'psd_check' => $psd === null ? 'NOT_CHECKED_INCOMPLETE' : ($psd ? 'PASS' : 'FAIL'),
            ];
        }

        $cliqueForest = $this->maximumSpanningCliqueForest($cliques);
        $runningIntersection = $this->checkRunningIntersection($cliques, $cliqueForest, $n);
        $allCliquesPsd = count($cliqueReports) > 0;
        foreach ($cliqueReports as $item) if ($item['psd_check'] !== 'PASS') $allCliquesPsd = false;
        $allDiagonalsKnown = count($variances) === $n;
        $completionProven = $chordality['chordal'] && $runningIntersection && $allCliquesPsd && $allDiagonalsKnown && $contradictions === [];
        $status = $contradictions !== [] ? 'CONTRADICTION'
            : ($completionProven ? 'PSD_COMPLETION_EXISTS_BY_CHORDAL_THEOREM'
            : ($chordality['chordal'] ? 'INDETERMINATE' : 'NONCHORDAL_INDETERMINATE'));

        $details = [
            'node_order' => array_map(fn($node) => $node['quantity_id'], $nodes),
            'specified_pattern_edge_count' => array_sum(array_map('count', $adj)) / 2,
            'unknown_edge_count' => count(array_filter($known, fn($edge) => $edge['state'] === 'UNKNOWN')),
            'chordal' => $chordality['chordal'],
            'maximum_cardinality_selection_order' => array_map(fn($i) => $nodes[$i]['quantity_id'], $mcs['selection']),
            'perfect_elimination_order' => array_map(fn($i) => $nodes[$i]['quantity_id'], $peo),
            'chordality_witness' => $chordality['witness'] === null ? null : array_map(fn($i) => $nodes[$i]['quantity_id'], $chordality['witness']),
            'maximal_cliques' => $cliqueReports,
            'clique_forest_edges' => $cliqueForest,
            'running_intersection_property' => $runningIntersection,
            'all_maximal_cliques_psd' => $allCliquesPsd,
            'all_diagonal_variances_known' => $allDiagonalsKnown,
            'psd_completion_existence_proven' => $completionProven,
            'contradictions' => $contradictions,
            'theorem_scope' => 'For a chordal specified pattern with all diagonal entries known, PSD completion exists iff every fully specified maximal-clique principal matrix is PSD.',
            'limitations' => [
                'UNKNOWN and unspecified covariance pairs are absent from the specified pattern; they are not zero.',
                'For nonchordal patterns, PSD maximal cliques alone do not prove global PSD completion.',
                'A missing diagonal variance prevents the chordal PSD-completion theorem from being applied.',
                'Numerical PSD checks use floating-point arithmetic and tolerance, not exact arithmetic.',
                'Clique enumeration is bounded by max_nodes and max_clique_search_steps.',
                'A completion is not constructed and unknown covariance values are not emitted.',
            ],
        ];
        $payload = ['graph_id' => $graph['graph_id'], 'node_order' => $details['node_order'],
            'known_pattern' => $known, 'variances' => $variances, 'tolerance' => (float)$tolerance,
            'chordal' => $details['chordal'], 'cliques' => array_map(fn($c) => $c['quantity_ids'], $cliqueReports),
            'status' => $status, 'engine_version' => self::VERSION];
        $details['record_sha256'] = hash('sha256', json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
        return $this->report($status, $graph, [], $details);
    }

    private function maximumCardinalitySearch(array $adj, int $n): array
    {
        $weights = array_fill(0, $n, 0); $selected = array_fill(0, $n, false); $order = [];
        for ($step = 0; $step < $n; $step++) {
            $best = -1;
            for ($v = 0; $v < $n; $v++) if (!$selected[$v] && ($best === -1 || $weights[$v] > $weights[$best])) $best = $v;
            $selected[$best] = true; $order[] = $best;
            foreach ($adj[$best] as $neighbor => $_) if (!$selected[$neighbor]) $weights[$neighbor]++;
        }
        return ['selection' => $order];
    }

    private function checkPerfectEliminationOrder(array $adj, array $peo): array
    {
        $position = [];
        foreach ($peo as $p => $v) $position[$v] = $p;
        foreach ($peo as $v) {
            $later = [];
            foreach ($adj[$v] as $neighbor => $_) if ($position[$neighbor] > $position[$v]) $later[] = $neighbor;
            usort($later, fn($a, $b) => $position[$a] <=> $position[$b]);
            if (count($later) < 2) continue;
            $parent = $later[0];
            for ($i = 1; $i < count($later); $i++) {
                if (!isset($adj[$parent][$later[$i]])) return ['chordal' => false, 'witness' => [$v, $parent, $later[$i]]];
            }
        }
        return ['chordal' => true, 'witness' => null];
    }

    /** Enumerate maximal cliques with pivoted Bron-Kerbosch recursion. */
    private function maximalCliques(array $adj, int $n, int &$steps, int $limit, bool &$limitReached): array
    {
        $result = [];
        $bron = function(array $r, array $p, array $x) use (&$bron, &$result, &$steps, $limit, &$limitReached, $adj): void {
            if (++$steps > $limit) { $limitReached = true; return; }
            if ($p === [] && $x === []) { sort($r); $result[implode(',', $r)] = $r; return; }
            $union = array_unique(array_merge($p, $x));
            $pivot = null; $best = -1;
            foreach ($union as $u) {
                $count = 0;
                foreach ($p as $v) if (isset($adj[$u][$v])) $count++;
                if ($count > $best) { $best = $count; $pivot = $u; }
            }
            $candidates = [];
            foreach ($p as $v) if ($pivot === null || !isset($adj[$pivot][$v])) $candidates[] = $v;
            foreach ($candidates as $v) {
                if ($limitReached) return;
                $newP = []; foreach ($p as $w) if (isset($adj[$v][$w])) $newP[] = $w;
                $newX = []; foreach ($x as $w) if (isset($adj[$v][$w])) $newX[] = $w;
                $nextR = $r; $nextR[] = $v;
                $bron($nextR, $newP, $newX);
                $p = array_values(array_filter($p, fn($w) => $w !== $v));
                $x[] = $v;
            }
        };
        $p = range(0, $n - 1);
        $bron([], $p, []);
        $cliques = array_values($result);
        usort($cliques, fn($a, $b) => strcmp(implode(',', $a), implode(',', $b)));
        return $cliques;
    }

    private function maximumSpanningCliqueForest(array $cliques): array
    {
        $count = count($cliques); $candidates = [];
        for ($i = 0; $i < $count; $i++) for ($j = $i + 1; $j < $count; $j++) {
            $intersection = array_values(array_intersect($cliques[$i], $cliques[$j]));
            if ($intersection !== []) $candidates[] = ['left' => $i, 'right' => $j, 'weight' => count($intersection), 'intersection' => $intersection];
        }
        usort($candidates, fn($a, $b) => ($b['weight'] <=> $a['weight']) ?: (($a['left'] <=> $b['left']) ?: ($a['right'] <=> $b['right'])));
        $parent = range(0, max(0, $count - 1));
        $find = function(int $x) use (&$find, &$parent): int { if ($parent[$x] !== $x) $parent[$x] = $find($parent[$x]); return $parent[$x]; };
        $forest = [];
        foreach ($candidates as $edge) {
            $a = $find($edge['left']); $b = $find($edge['right']);
            if ($a === $b) continue;
            $parent[$a] = $b;
            $forest[] = $edge;
        }
        return $forest;
    }

    private function checkRunningIntersection(array $cliques, array $forest, int $n): bool
    {
        for ($v = 0; $v < $n; $v++) {
            $members = [];
            foreach ($cliques as $i => $clique) if (in_array($v, $clique, true)) $members[] = $i;
            if (count($members) < 2) continue;
            $allowed = array_fill_keys($members, true);
            $start = $members[0]; $seen = [$start => true]; $queue = [$start];
            while ($queue !== []) {
                $current = array_shift($queue);
                foreach ($forest as $edge) {
                    $next = $edge['left'] === $current ? $edge['right'] : ($edge['right'] === $current ? $edge['left'] : null);
                    if ($next !== null && isset($allowed[$next]) && !isset($seen[$next])) { $seen[$next] = true; $queue[] = $next; }
                }
            }
            if (count($seen) !== count($members)) return false;
        }
        return true;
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
                for ($i = $k; $i < $n; $i++) for ($j = $k; $j < $n; $j++) if (abs($matrix[$i][$j]) > $tolerance) return false;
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
        return (is_int($value) || is_float($value)) && is_finite((float)$value);
    }

    private function issue(string $code, string $path): array { return ['code' => $code, 'path' => $path]; }

    private function report(string $status, array $graph, array $issues, ?array $result): array
    {
        return ['schema_id' => 'ithink.chordal-covariance-clique-report', 'schema_version' => '1.0.0',
            'engine_version' => self::VERSION, 'graph_id' => $graph['graph_id'] ?? null,
            'status' => $status, 'issue_count' => count($issues), 'issues' => $issues, 'result' => $result,
            'claims' => ['psd_completion_existence_proven' => $result['psd_completion_existence_proven'] ?? false,
                'unknown_covariance_inferred' => false, 'unspecified_covariance_inferred' => false,
                'statistical_independence_inferred' => false, 'causality_inferred' => false]];
    }
}
