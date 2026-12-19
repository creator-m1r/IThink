<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * Bounded symbolic path exploration over explicitly normalized edge predicates.
 *
 * This is not a general SMT solver. It proves contradictions only for repeated
 * Boolean atoms with opposite polarity; unsupported predicates remain UNKNOWN.
 */
final class SymbolicPathAnalyzer
{
    /**
     * @param array<string,mixed> $graph Hydrated operation graph
     * @param array<string,list<array{atom:string,polarity:bool,source?:string}>> $edgePredicates
     * @param list<string> $controlEdgeTypeKeys Reviewed CONTROL/EXCEPTION edge types
     * @param int $maxPaths Maximum completed/cut paths retained
     * @param int $maxDepth Maximum edges traversed in one path
     * @return array<string,mixed>
     */
    public function analyze(
        array $graph,
        array $edgePredicates,
        array $controlEdgeTypeKeys,
        int $maxPaths = 1000,
        int $maxDepth = 256
    ): array {
        foreach (['graph_id', 'nodes', 'edges'] as $field) {
            if (!isset($graph[$field]) || !is_array($graph[$field])) {
                throw new InvalidArgumentException('Missing or invalid graph field: ' . $field);
            }
        }
        if (!is_string($graph['graph_id']) || trim($graph['graph_id']) === '') {
            throw new InvalidArgumentException('graph_id must be a non-empty string');
        }
        if ($maxPaths < 1 || $maxDepth < 1) {
            throw new InvalidArgumentException('Path and depth limits must be positive integers');
        }
        $allowedTypes = [];
        foreach ($controlEdgeTypeKeys as $type) {
            if (!is_string($type) || trim($type) === '') {
                throw new InvalidArgumentException('Control edge types must be non-empty strings');
            }
            $allowedTypes[$type] = true;
        }
        if ($allowedTypes === []) {
            throw new InvalidArgumentException('At least one reviewed control edge type is required');
        }

        $nodes = [];
        $entries = [];
        $terminals = [];
        foreach ($graph['nodes'] as $node) {
            if (!is_array($node) || !isset($node['node_key'], $node['node_type_key'])) {
                throw new InvalidArgumentException('Graph node requires node_key and node_type_key');
            }
            $key = $this->requiredString($node['node_key'], 'node_key');
            if (isset($nodes[$key])) {
                throw new InvalidArgumentException('Duplicate node key: ' . $key);
            }
            $nodes[$key] = $node;
            if ($node['node_type_key'] === 'entry') {
                $entries[] = $key;
            }
            if (in_array($node['node_type_key'], ['exit', 'return', 'error'], true)) {
                $terminals[$key] = true;
            }
        }
        if (count($entries) !== 1) {
            throw new InvalidArgumentException('Symbolic path analysis requires exactly one entry node');
        }

        $adjacency = array_fill_keys(array_keys($nodes), []);
        $seenEdgeKeys = [];
        foreach ($graph['edges'] as $edge) {
            if (!is_array($edge) || !isset($edge['edge_key'], $edge['edge_type_key'])) {
                throw new InvalidArgumentException('Graph edge requires edge_key and edge_type_key');
            }
            if (!isset($allowedTypes[$edge['edge_type_key']])) {
                continue;
            }
            $edgeKey = $this->requiredString($edge['edge_key'], 'edge_key');
            if (isset($seenEdgeKeys[$edgeKey])) {
                throw new InvalidArgumentException('Duplicate control edge key: ' . $edgeKey);
            }
            $seenEdgeKeys[$edgeKey] = true;
            $from = $this->requiredString($edge['from_node_key'] ?? null, 'from_node_key');
            $to = $this->requiredString($edge['to_node_key'] ?? null, 'to_node_key');
            if (!isset($nodes[$from], $nodes[$to])) {
                throw new InvalidArgumentException('Control edge references unknown node');
            }
            $predicates = $edgePredicates[$edgeKey] ?? [];
            if (!is_array($predicates)) {
                throw new InvalidArgumentException('Edge predicate list must be an array');
            }
            $normalized = [];
            foreach ($predicates as $predicate) {
                if (!is_array($predicate) || !isset($predicate['atom']) || !array_key_exists('polarity', $predicate)) {
                    throw new InvalidArgumentException('Predicate requires atom and Boolean polarity');
                }
                $atom = $this->requiredString($predicate['atom'], 'predicate atom');
                if (!is_bool($predicate['polarity'])) {
                    throw new InvalidArgumentException('Predicate polarity must be Boolean');
                }
                $normalized[] = [
                    'atom' => $atom,
                    'polarity' => $predicate['polarity'],
                    'source' => isset($predicate['source']) && is_string($predicate['source']) ? $predicate['source'] : null,
                ];
            }
            $adjacency[$from][] = [
                'edge_key' => $edgeKey,
                'to' => $to,
                'edge_type_key' => $edge['edge_type_key'],
                'predicates' => $normalized,
            ];
        }
        foreach ($adjacency as &$outgoing) {
            usort($outgoing, static fn(array $a, array $b): int => [$a['edge_key'], $a['to']] <=> [$b['edge_key'], $b['to']]);
        }
        unset($outgoing);

        // Validate that predicate mappings do not silently refer to non-control edges.
        foreach ($edgePredicates as $edgeKey => $_predicates) {
            if (!isset($seenEdgeKeys[$edgeKey])) {
                throw new InvalidArgumentException('Predicate mapping references an unknown or non-selected edge: ' . $edgeKey);
            }
        }

        $paths = [];
        $truncated = false;
        $walk = function (
            string $nodeKey,
            array $visited,
            array $edgePath,
            array $condition,
            array $conditionSources,
            int $depth
        ) use (&$walk, &$paths, &$truncated, $maxPaths, $maxDepth, $adjacency, $terminals): void {
            if (count($paths) >= $maxPaths) {
                $truncated = true;
                return;
            }
            if (isset($terminals[$nodeKey])) {
                $paths[] = $this->pathRecord($nodeKey, $edgePath, $condition, $conditionSources, 'TERMINAL_REACHED');
                return;
            }
            if ($depth >= $maxDepth) {
                $paths[] = $this->pathRecord($nodeKey, $edgePath, $condition, $conditionSources, 'DEPTH_LIMIT_REACHED');
                $truncated = true;
                return;
            }
            $outgoing = $adjacency[$nodeKey] ?? [];
            if ($outgoing === []) {
                $paths[] = $this->pathRecord($nodeKey, $edgePath, $condition, $conditionSources, 'DEAD_END_WITHOUT_TERMINAL');
                return;
            }
            $advanced = false;
            foreach ($outgoing as $edge) {
                if (count($paths) >= $maxPaths) {
                    $truncated = true;
                    break;
                }
                $nextCondition = $condition;
                $nextSources = $conditionSources;
                $isContradictory = false;
                foreach ($edge['predicates'] as $predicate) {
                    $atom = $predicate['atom'];
                    $polarity = $predicate['polarity'];
                    if (isset($nextCondition[$atom]) && $nextCondition[$atom] !== $polarity) {
                        $isContradictory = true;
                        $nextSources[] = [
                            'atom' => $atom,
                            'existing_polarity' => $nextCondition[$atom],
                            'conflicting_polarity' => $polarity,
                            'edge_key' => $edge['edge_key'],
                            'source' => $predicate['source'],
                        ];
                    } else {
                        $nextCondition[$atom] = $polarity;
                    }
                    if ($predicate['source'] !== null) {
                        $nextSources[] = ['atom' => $atom, 'polarity' => $polarity, 'edge_key' => $edge['edge_key'], 'source' => $predicate['source']];
                    }
                }
                $nextEdges = $edgePath;
                $nextEdges[] = $edge['edge_key'];
                if ($isContradictory) {
                    $paths[] = $this->pathRecord($edge['to'], $nextEdges, $nextCondition, $nextSources, 'CONTRADICTORY_PATH');
                    $advanced = true;
                    continue;
                }
                if (isset($visited[$edge['to']])) {
                    $paths[] = $this->pathRecord($edge['to'], $nextEdges, $nextCondition, $nextSources, 'CYCLE_CUT_REQUIRES_LOOP_ANALYSIS');
                    $advanced = true;
                    continue;
                }
                $nextVisited = $visited;
                $nextVisited[$edge['to']] = true;
                $walk($edge['to'], $nextVisited, $nextEdges, $nextCondition, $nextSources, $depth + 1);
                $advanced = true;
            }
            if (!$advanced) {
                $paths[] = $this->pathRecord($nodeKey, $edgePath, $condition, $conditionSources, 'NO_PATH_EXPLORED');
            }
        };

        $entry = $entries[0];
        $walk($entry, [$entry => true], [], [], [], 0);
        $counts = [
            'paths' => count($paths),
            'terminal_paths' => count(array_filter($paths, static fn(array $p): bool => $p['status'] === 'TERMINAL_REACHED')),
            'contradictory_paths' => count(array_filter($paths, static fn(array $p): bool => $p['status'] === 'CONTRADICTORY_PATH')),
            'cycle_cuts' => count(array_filter($paths, static fn(array $p): bool => $p['status'] === 'CYCLE_CUT_REQUIRES_LOOP_ANALYSIS')),
            'dead_ends' => count(array_filter($paths, static fn(array $p): bool => $p['status'] === 'DEAD_END_WITHOUT_TERMINAL')),
            'depth_limits' => count(array_filter($paths, static fn(array $p): bool => $p['status'] === 'DEPTH_LIMIT_REACHED')),
        ];
        $status = $truncated ? 'INCOMPLETE_BOUNDED_EXPLORATION'
            : (($counts['contradictory_paths'] > 0) ? 'CONTRADICTIONS_FOUND'
                : 'PATHS_ENUMERATED_WITH_LIMITED_BOOLEAN_REASONING');

        return [
            'analysis_contract' => 'ALG-CFG-SP-001',
            'analysis_version' => '1.0.0',
            'graph_id' => $graph['graph_id'],
            'status' => $status,
            'execution_authorized' => false,
            'semantic_correctness_proven' => false,
            'reasoning_model' => 'BOOLEAN_ATOM_CONSISTENCY_ONLY',
            'entry_node_key' => $entry,
            'selected_control_edge_types' => array_keys($allowedTypes),
            'paths' => $paths,
            'counts' => $counts,
            'limits' => ['max_paths' => $maxPaths, 'max_depth' => $maxDepth],
            'limitations' => [
                'Only explicitly supplied normalized Boolean atoms are interpreted.',
                'The analyzer detects contradictions only when the same atom occurs with opposite polarity on one path.',
                'No arithmetic, string, interval, equality, implication, quantifier, or general SMT reasoning is performed.',
                'Missing predicates mean UNKNOWN, not TRUE and not unconstrained proof of feasibility.',
                'A non-contradictory path is NOT proven feasible; its status is not a satisfiability certificate.',
                'Loops are cut when a node repeats; no loop invariant or termination claim is made.',
                'Bound exhaustion produces an incomplete status; omitted paths are never treated as absent.',
                'No graph mutation, expression evaluation, source execution, or execution authorization occurs.',
            ],
        ];
    }

    private function hasContradiction(array $sources): bool
    {
        $seen = [];
        foreach ($sources as $item) {
            if (!isset($item['atom'], $item['polarity']) || !is_bool($item['polarity'])) {
                continue;
            }
            $atom = $item['atom'];
            if (isset($seen[$atom]) && $seen[$atom] !== $item['polarity']) {
                return true;
            }
            $seen[$atom] = $item['polarity'];
        }
        return false;
    }

    private function pathRecord(string $end, array $edges, array $condition, array $sources, string $status): array
    {
        ksort($condition, SORT_STRING);
        return [
            'end_node_key' => $end,
            'edge_keys' => $edges,
            'condition' => $condition,
            'condition_sources' => $sources,
            'status' => $status,
        ];
    }

    private function requiredString(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be a non-empty string');
        }
        return $value;
    }
}
