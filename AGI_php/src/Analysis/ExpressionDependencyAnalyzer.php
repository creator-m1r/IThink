<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * Deterministic, non-executing dependency analysis for an immutable expression-set snapshot.
 *
 * The analyzer derives only explicit variable references and explicit variable targets.
 * It never evaluates AST operators, assumes assignment order, or resolves unknown semantics.
 */
final class ExpressionDependencyAnalyzer
{
    /**
     * @param array<string,mixed> $expressionSet Hydrated result of AlgorithmExpressionRepository::getExpressionSet()
     * @return array<string,mixed>
     */
    public function analyze(array $expressionSet): array
    {
        foreach (['expression_set_id', 'graph_id', 'expressions'] as $field) {
            if (!array_key_exists($field, $expressionSet)) {
                throw new InvalidArgumentException('Missing expression-set field: ' . $field);
            }
        }
        if (!is_string($expressionSet['expression_set_id']) || trim($expressionSet['expression_set_id']) === '') {
            throw new InvalidArgumentException('expression_set_id must be a non-empty string');
        }
        if (!is_string($expressionSet['graph_id']) || trim($expressionSet['graph_id']) === '') {
            throw new InvalidArgumentException('graph_id must be a non-empty string');
        }
        if (!is_array($expressionSet['expressions'])) {
            throw new InvalidArgumentException('expressions must be an array');
        }

        $variables = [];
        $dependencies = [];
        $writers = [];
        $readers = [];
        $unboundExpressions = [];
        $unresolvedNodes = [];
        $expressionKeys = [];

        foreach ($expressionSet['expressions'] as $expression) {
            if (!is_array($expression)) {
                throw new InvalidArgumentException('Every expression must be an array');
            }
            foreach (['expression_key', 'target_kind', 'target_key', 'target_scope_key', 'nodes'] as $field) {
                if (!array_key_exists($field, $expression)) {
                    throw new InvalidArgumentException('Expression is missing field: ' . $field);
                }
            }
            $expressionKey = $this->requiredString($expression['expression_key'], 'expression_key');
            if (isset($expressionKeys[$expressionKey])) {
                throw new InvalidArgumentException('Duplicate expression_key: ' . $expressionKey);
            }
            $expressionKeys[$expressionKey] = true;

            $targetKind = $this->requiredString($expression['target_kind'], 'target_kind');
            $targetKey = $this->requiredString($expression['target_key'], 'target_key', true);
            $targetScope = $this->requiredString($expression['target_scope_key'], 'target_scope_key');
            $target = null;
            if ($targetKind === 'variable') {
                if ($targetKey === '') {
                    throw new InvalidArgumentException('Variable-target expression has an empty target_key');
                }
                $target = $this->variableId($targetScope, $targetKey);
                $variables[$target] = ['scope_key' => $targetScope, 'variable_key' => $targetKey];
                $writers[$target][] = $expressionKey;
            } elseif ($targetKind === 'unbound') {
                $unboundExpressions[] = $expressionKey;
            }

            if (!is_array($expression['nodes'])) {
                throw new InvalidArgumentException('Expression nodes must be an array');
            }
            $seenNodeIds = [];
            $expressionReads = [];
            foreach ($expression['nodes'] as $node) {
                if (!is_array($node) || !isset($node['expression_node_id'], $node['node_type_key'])) {
                    throw new InvalidArgumentException('Expression node lacks identity or node_type_key');
                }
                $nodeId = $this->requiredString($node['expression_node_id'], 'expression_node_id');
                if (isset($seenNodeIds[$nodeId])) {
                    throw new InvalidArgumentException('Duplicate expression_node_id: ' . $nodeId);
                }
                $seenNodeIds[$nodeId] = true;

                if ($node['node_type_key'] === 'variable_reference') {
                    $scope = $this->requiredString($node['variable_scope_key'] ?? null, 'variable_scope_key');
                    $key = $this->requiredString($node['variable_key'] ?? null, 'variable_key');
                    $variableId = $this->variableId($scope, $key);
                    $variables[$variableId] = ['scope_key' => $scope, 'variable_key' => $key];
                    $expressionReads[$variableId] = true;
                    $readers[$variableId][] = $expressionKey;
                } elseif ($node['node_type_key'] === 'unknown') {
                    $unresolvedNodes[] = [
                        'expression_key' => $expressionKey,
                        'expression_node_id' => $nodeId,
                        'reason' => 'UNKNOWN_NODE_TYPE',
                    ];
                }
            }

            if ($target !== null) {
                foreach (array_keys($expressionReads) as $inputVariable) {
                    $dependencies[] = [
                        'from' => $inputVariable,
                        'to' => $target,
                        'expression_key' => $expressionKey,
                        'kind' => $inputVariable === $target ? 'SELF_DEPENDENCY' : 'EXPLICIT_VARIABLE_DEPENDENCY',
                    ];
                }
            }
        }

        $variableIds = array_keys($variables);
        sort($variableIds, SORT_STRING);
        foreach ($variableIds as $id) {
            $writers[$id] = array_values(array_unique($writers[$id] ?? []));
            $readers[$id] = array_values(array_unique($readers[$id] ?? []));
            sort($writers[$id], SORT_STRING);
            sort($readers[$id], SORT_STRING);
        }

        usort($dependencies, static function (array $a, array $b): int {
            return [$a['from'], $a['to'], $a['expression_key']] <=> [$b['from'], $b['to'], $b['expression_key']];
        });

        $adjacency = [];
        foreach ($variableIds as $id) {
            $adjacency[$id] = [];
        }
        foreach ($dependencies as $dependency) {
            $adjacency[$dependency['from']][] = $dependency['to'];
        }
        foreach ($adjacency as &$targets) {
            $targets = array_values(array_unique($targets));
            sort($targets, SORT_STRING);
        }
        unset($targets);

        $components = $this->stronglyConnectedComponents($adjacency);
        $cycles = [];
        foreach ($components as $component) {
            $selfLoop = count($component) === 1 && in_array($component[0], $adjacency[$component[0]] ?? [], true);
            if (count($component) > 1 || $selfLoop) {
                $cycles[] = [
                    'variable_ids' => $component,
                    'cycle_kind' => $selfLoop && count($component) === 1 ? 'SELF_CYCLE' : 'DEPENDENCY_CYCLE',
                    'status' => 'CYCLE_DETECTED_NOT_EXECUTION_ORDER',
                ];
            }
        }

        $multipleWriters = [];
        foreach ($writers as $variableId => $expressionIds) {
            if (count($expressionIds) > 1) {
                $multipleWriters[] = [
                    'variable_id' => $variableId,
                    'expression_keys' => $expressionIds,
                    'status' => 'WRITE_CONFLICT_REQUIRES_REVIEW',
                ];
            }
        }

        $unresolvedReads = [];
        foreach ($readers as $variableId => $expressionIds) {
            if (($writers[$variableId] ?? []) === []) {
                $unresolvedReads[] = [
                    'variable_id' => $variableId,
                    'expression_keys' => $expressionIds,
                    'status' => 'NO_WRITER_IN_THIS_EXPRESSION_SET',
                ];
            }
        }

        usort($unresolvedNodes, static fn(array $a, array $b): int =>
            [$a['expression_key'], $a['expression_node_id']] <=> [$b['expression_key'], $b['expression_node_id']]
        );
        $unboundExpressions = array_values(array_unique($unboundExpressions));
        sort($unboundExpressions, SORT_STRING);

        $hasCycles = $cycles !== [];
        $hasWriteConflicts = $multipleWriters !== [];
        $status = $hasCycles || $hasWriteConflicts ? 'REVIEW_REQUIRED' : 'DEPENDENCIES_EXTRACTED';
        if ($unresolvedNodes !== []) {
            $status = 'PARTIALLY_UNRESOLVED';
        }

        return [
            'analysis_contract' => 'ALG-EXPR-DEP-001',
            'analysis_version' => '1.0.0',
            'expression_set_id' => $expressionSet['expression_set_id'],
            'graph_id' => $expressionSet['graph_id'],
            'status' => $status,
            'execution_authorized' => false,
            'semantic_correctness_proven' => false,
            'variable_registry' => array_map(
                static fn(string $id): array => ['variable_id' => $id] + $variables[$id],
                $variableIds
            ),
            'dependencies' => $dependencies,
            'adjacency' => $adjacency,
            'cycles' => $cycles,
            'multiple_writers' => $multipleWriters,
            'unresolved_reads' => $unresolvedReads,
            'unbound_expressions' => $unboundExpressions,
            'unresolved_nodes' => $unresolvedNodes,
            'counts' => [
                'variables' => count($variables),
                'dependencies' => count($dependencies),
                'cycles' => count($cycles),
                'multiple_writer_variables' => count($multipleWriters),
                'unresolved_reads' => count($unresolvedReads),
                'unresolved_nodes' => count($unresolvedNodes),
            ],
            'limitations' => [
                'No expression evaluation is performed.',
                'No source-language assignment semantics are inferred.',
                'No execution order is inferred from expression ordering.',
                'A missing writer may be external, initialized elsewhere, or absent from this snapshot.',
                'Multiple writers may represent alternatives, versions, or a genuine conflict; control-flow proof is not performed.',
                'Cycles are structural dependency findings, not proof of non-termination.',
                'Unknown AST nodes are not interpreted.',
                'Variable references are trusted only as already validated by the expression repository.',
            ],
        ];
    }

    private function variableId(string $scope, string $key): string
    {
        return strlen($scope) . ':' . $scope . ':' . $key;
    }

    private function requiredString(mixed $value, string $field, bool $allowEmpty = false): string
    {
        if (!is_string($value) || (!$allowEmpty && trim($value) === '')) {
            throw new InvalidArgumentException($field . ' must be a ' . ($allowEmpty ? 'string' : 'non-empty string'));
        }
        return $value;
    }

    /**
     * Tarjan SCC algorithm. Sorted traversal makes the report reproducible.
     *
     * @param array<string,list<string>> $adjacency
     * @return list<list<string>>
     */
    private function stronglyConnectedComponents(array $adjacency): array
    {
        $index = 0;
        $indices = [];
        $lowLinks = [];
        $stack = [];
        $onStack = [];
        $components = [];

        $visit = function (string $vertex) use (&$visit, &$index, &$indices, &$lowLinks, &$stack, &$onStack, &$components, $adjacency): void {
            $indices[$vertex] = $index;
            $lowLinks[$vertex] = $index;
            $index++;
            $stack[] = $vertex;
            $onStack[$vertex] = true;

            foreach ($adjacency[$vertex] ?? [] as $neighbor) {
                if (!array_key_exists($neighbor, $indices)) {
                    $visit($neighbor);
                    $lowLinks[$vertex] = min($lowLinks[$vertex], $lowLinks[$neighbor]);
                } elseif (!empty($onStack[$neighbor])) {
                    $lowLinks[$vertex] = min($lowLinks[$vertex], $indices[$neighbor]);
                }
            }

            if ($lowLinks[$vertex] === $indices[$vertex]) {
                $component = [];
                do {
                    $member = array_pop($stack);
                    unset($onStack[$member]);
                    $component[] = $member;
                } while ($member !== $vertex);
                sort($component, SORT_STRING);
                $components[] = $component;
            }
        };

        $vertices = array_keys($adjacency);
        sort($vertices, SORT_STRING);
        foreach ($vertices as $vertex) {
            if (!array_key_exists($vertex, $indices)) {
                $visit($vertex);
            }
        }
        usort($components, static fn(array $a, array $b): int => $a <=> $b);
        return $components;
    }
}
