<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * Forward must-dataflow analysis over a source-grounded operation graph.
 *
 * Reads and writes are supplied as explicit, reviewed node effects. The class
 * never guesses effects from prose or arbitrary node payload fields.
 */
final class ControlFlowDefiniteAssignmentAnalyzer
{
    /**
     * @param array<string,mixed> $graph Hydrated AlgorithmOperationGraphRepository::getGraph() result
     * @param array<string,array{reads?:list<string>,writes?:list<string>}> $nodeEffects
     * @param list<string> $controlEdgeTypeKeys Exact edge types approved as CONTROL/EXCEPTION by caller
     * @return array<string,mixed>
     */
    public function analyze(array $graph, array $nodeEffects, array $controlEdgeTypeKeys): array
    {
        foreach (['graph_id', 'nodes', 'edges', 'variables'] as $field) {
            if (!array_key_exists($field, $graph)) {
                throw new InvalidArgumentException('Missing graph field: ' . $field);
            }
        }
        foreach (['nodes', 'edges', 'variables'] as $field) {
            if (!is_array($graph[$field])) {
                throw new InvalidArgumentException('Graph collection must be an array: ' . $field);
            }
        }
        if (!is_string($graph['graph_id']) || trim($graph['graph_id']) === '') {
            throw new InvalidArgumentException('graph_id must be a non-empty string');
        }
        if ($controlEdgeTypeKeys === []) {
            throw new InvalidArgumentException('At least one explicit CONTROL/EXCEPTION edge type is required');
        }

        $controlTypes = [];
        foreach ($controlEdgeTypeKeys as $type) {
            if (!is_string($type) || trim($type) === '') {
                throw new InvalidArgumentException('Control edge type keys must be non-empty strings');
            }
            $controlTypes[$type] = true;
        }

        $nodes = [];
        $nodeKeyById = [];
        $entries = [];
        foreach ($graph['nodes'] as $node) {
            if (!is_array($node) || !isset($node['node_key'], $node['node_type_key'])) {
                throw new InvalidArgumentException('Every graph node needs node_key and node_type_key');
            }
            $key = $this->requiredString($node['node_key'], 'node_key');
            if (isset($nodes[$key])) {
                throw new InvalidArgumentException('Duplicate graph node_key: ' . $key);
            }
            $nodes[$key] = $node;
            if (isset($node['node_id']) && is_string($node['node_id'])) {
                $nodeKeyById[$node['node_id']] = $key;
            }
            if ($node['node_type_key'] === 'entry') {
                $entries[] = $key;
            }
        }
        if (count($entries) !== 1) {
            throw new InvalidArgumentException('Definite-assignment analysis requires exactly one entry node');
        }

        $variables = [];
        $initiallyAssigned = [];
        foreach ($graph['variables'] as $variable) {
            if (!is_array($variable) || !isset($variable['variable_key'], $variable['scope_key'])) {
                throw new InvalidArgumentException('Every graph variable needs variable_key and scope_key');
            }
            $id = $this->variableId(
                $this->requiredString($variable['scope_key'], 'scope_key'),
                $this->requiredString($variable['variable_key'], 'variable_key')
            );
            if (isset($variables[$id])) {
                throw new InvalidArgumentException('Duplicate scoped graph variable');
            }
            $variables[$id] = [
                'scope_key' => $variable['scope_key'],
                'variable_key' => $variable['variable_key'],
            ];
            // The repository exposes decoded initial_value, but SQL's default
            // JSON null is indistinguishable from an explicitly initialized null.
            // Therefore only a non-null initial value is treated as definitely assigned.
            if (array_key_exists('initial_value', $variable) && $variable['initial_value'] !== null) {
                $initiallyAssigned[$id] = true;
            }
        }

        $successors = array_fill_keys(array_keys($nodes), []);
        $predecessors = array_fill_keys(array_keys($nodes), []);
        $controlEdges = [];
        foreach ($graph['edges'] as $edge) {
            if (!is_array($edge) || !isset($edge['edge_type_key'])) {
                throw new InvalidArgumentException('Every graph edge needs edge_type_key');
            }
            if (!isset($controlTypes[$edge['edge_type_key']])) {
                continue;
            }
            $from = isset($edge['from_node_key'])
                ? $this->requiredString($edge['from_node_key'], 'from_node_key')
                : $nodeKeyById[$this->requiredString($edge['from_node_id'] ?? null, 'from_node_id')] ?? '';
            $to = isset($edge['to_node_key'])
                ? $this->requiredString($edge['to_node_key'], 'to_node_key')
                : $nodeKeyById[$this->requiredString($edge['to_node_id'] ?? null, 'to_node_id')] ?? '';
            if ($from === '' || $to === '') {
                throw new InvalidArgumentException('Control edge references an unknown node identifier');
            }
            if (!isset($nodes[$from], $nodes[$to])) {
                throw new InvalidArgumentException('Control edge references an unknown node');
            }
            $successors[$from][] = $to;
            $predecessors[$to][] = $from;
            $controlEdges[] = [
                'from' => $from,
                'to' => $to,
                'edge_type_key' => $edge['edge_type_key'],
                'condition' => $edge['condition'] ?? null,
            ];
        }
        foreach ($successors as &$items) {
            $items = array_values(array_unique($items));
            sort($items, SORT_STRING);
        }
        unset($items);
        foreach ($predecessors as &$items) {
            $items = array_values(array_unique($items));
            sort($items, SORT_STRING);
        }
        unset($items);

        $normalizedEffects = [];
        foreach ($nodeEffects as $nodeKey => $effect) {
            if (!isset($nodes[$nodeKey]) || !is_array($effect)) {
                throw new InvalidArgumentException('Node effect references an unknown node or is malformed');
            }
            $reads = $this->normalizeVariableList($effect['reads'] ?? [], $variables, 'reads');
            $writes = $this->normalizeVariableList($effect['writes'] ?? [], $variables, 'writes');
            $normalizedEffects[$nodeKey] = ['reads' => $reads, 'writes' => $writes];
        }
        foreach ($nodes as $nodeKey => $_node) {
            $normalizedEffects[$nodeKey] ??= ['reads' => [], 'writes' => []];
        }

        $reachable = [];
        $queue = [$entries[0]];
        for ($cursor = 0; $cursor < count($queue); $cursor++) {
            $current = $queue[$cursor];
            if (isset($reachable[$current])) {
                continue;
            }
            $reachable[$current] = true;
            foreach ($successors[$current] as $next) {
                if (!isset($reachable[$next])) {
                    $queue[] = $next;
                }
            }
        }

        $universe = array_fill_keys(array_keys($variables), true);
        $in = [];
        $out = [];
        foreach (array_keys($nodes) as $nodeKey) {
            $in[$nodeKey] = $nodeKey === $entries[0] ? $initiallyAssigned : $universe;
            $out[$nodeKey] = $nodeKey === $entries[0]
                ? $this->union($initiallyAssigned, $normalizedEffects[$nodeKey]['writes'])
                : $universe;
        }

        // Monotone forward must-analysis. The entry boundary is fixed; every
        // other reachable node receives the intersection of reachable predecessor
        // OUT sets. Iteration stops at the least fixed point for definite facts.
        $changed = true;
        $iterations = 0;
        $iterationLimit = max(1, count($nodes) * (count($variables) + 1) * 4);
        while ($changed) {
            $changed = false;
            $iterations++;
            if ($iterations > $iterationLimit) {
                throw new InvalidArgumentException('Dataflow fixed-point iteration limit exceeded; result withheld');
            }
            foreach (array_keys($nodes) as $nodeKey) {
                if (!isset($reachable[$nodeKey]) || $nodeKey === $entries[0]) {
                    continue;
                }
                $incomingPreds = array_values(array_filter(
                    $predecessors[$nodeKey],
                    static fn(string $pred): bool => isset($reachable[$pred])
                ));
                if ($incomingPreds === []) {
                    $newIn = [];
                } else {
                    $newIn = $out[$incomingPreds[0]];
                    foreach (array_slice($incomingPreds, 1) as $pred) {
                        $newIn = array_intersect_key($newIn, $out[$pred]);
                    }
                }
                $newOut = $this->union($newIn, $normalizedEffects[$nodeKey]['writes']);
                if ($newIn !== $in[$nodeKey] || $newOut !== $out[$nodeKey]) {
                    $in[$nodeKey] = $newIn;
                    $out[$nodeKey] = $newOut;
                    $changed = true;
                }
            }
        }

        $readBeforeWrite = [];
        $nodeStates = [];
        foreach ($nodes as $nodeKey => $_node) {
            if (!isset($reachable[$nodeKey])) {
                $nodeStates[$nodeKey] = ['status' => 'UNREACHABLE', 'definitely_assigned_before' => [], 'definitely_assigned_after' => []];
                continue;
            }
            $missing = array_values(array_diff(
                $normalizedEffects[$nodeKey]['reads'],
                array_keys($in[$nodeKey])
            ));
            sort($missing, SORT_STRING);
            foreach ($missing as $variableId) {
                $readBeforeWrite[] = [
                    'node_key' => $nodeKey,
                    'variable_id' => $variableId,
                    'status' => 'NOT_DEFINITELY_ASSIGNED_ON_ALL_REACHABLE_INCOMING_PATHS',
                ];
            }
            $before = array_keys($in[$nodeKey]);
            $after = array_keys($out[$nodeKey]);
            sort($before, SORT_STRING);
            sort($after, SORT_STRING);
            $nodeStates[$nodeKey] = [
                'status' => $missing === [] ? 'READS_DEFINITELY_ASSIGNED' : 'READ_BEFORE_DEFINITE_ASSIGNMENT',
                'definitely_assigned_before' => $before,
                'definitely_assigned_after' => $after,
                'unassigned_reads' => $missing,
            ];
        }

        usort($readBeforeWrite, static fn(array $a, array $b): int =>
            [$a['node_key'], $a['variable_id']] <=> [$b['node_key'], $b['variable_id']]
        );
        ksort($nodeStates, SORT_STRING);
        $reachableNodeKeys = array_keys($reachable);
        sort($reachableNodeKeys, SORT_STRING);
        $status = $readBeforeWrite === [] ? 'NO_UNASSIGNED_READS_DETECTED' : 'UNASSIGNED_READS_DETECTED';

        return [
            'analysis_contract' => 'ALG-CFG-DA-001',
            'analysis_version' => '1.0.0',
            'graph_id' => $graph['graph_id'],
            'status' => $status,
            'execution_authorized' => false,
            'semantic_correctness_proven' => false,
            'control_edge_type_keys' => array_keys($controlTypes),
            'entry_node_key' => $entries[0],
            'reachable_node_keys' => $reachableNodeKeys,
            'node_states' => $nodeStates,
            'read_before_definite_assignment' => $readBeforeWrite,
            'control_edges' => $controlEdges,
            'counts' => [
                'nodes' => count($nodes),
                'reachable_nodes' => count($reachable),
                'unreachable_nodes' => count($nodes) - count($reachable),
                'variables' => count($variables),
                'read_before_definite_assignment' => count($readBeforeWrite),
                'fixed_point_iterations' => $iterations,
            ],
            'limitations' => [
                'Node read/write effects must be explicitly supplied from reviewed source-grounded mappings.',
                'At join points, definite assignment is the intersection across all reachable predecessors.',
                'Branch condition expressions are preserved on edges but never evaluated or assumed mutually exclusive.',
                'This is a forward must-analysis, not full path enumeration or symbolic path analysis.',
                'A non-null initial value is considered initialized; SQL null/default ambiguity is conservatively treated as not definitely initialized.',
                'Unreachable nodes are reported, not deleted or rewritten.',
                'No assignment compatibility, alias analysis, side-effect analysis, termination proof, or execution is performed.',
            ],
        ];
    }

    private function variableId(string $scope, string $key): string
    {
        return strlen($scope) . ':' . $scope . ':' . $key;
    }

    /** @param mixed $value @return list<string> */
    private function normalizeVariableList(mixed $value, array $variables, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('Node effect ' . $field . ' must be an array');
        }
        $normalized = [];
        foreach ($value as $id) {
            if (!is_string($id) || !isset($variables[$id])) {
                throw new InvalidArgumentException('Node effect ' . $field . ' contains an unknown variable identity');
            }
            $normalized[$id] = true;
        }
        $result = array_keys($normalized);
        sort($result, SORT_STRING);
        return $result;
    }

    private function requiredString(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be a non-empty string');
        }
        return $value;
    }

    private function union(array $assigned, array $writes): array
    {
        foreach ($writes as $variableId) {
            $assigned[$variableId] = true;
        }
        ksort($assigned, SORT_STRING);
        return $assigned;
    }
}
