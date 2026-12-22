<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-180 evaluator for an explicitly supplied source-to-target mapping.
 * Does not discover mappings, infer truth, or mutate either graph.
 */
final class Al180AnalogyEvaluator
{
    public const VERSION = 'AL-180-PHP-0.1.0';

    /** @param array<int,array<string,mixed>> $sourceNodes
     *  @param array<int,array<string,mixed>> $sourceRelations
     *  @param array<int,array<string,mixed>> $targetNodes
     *  @param array<int,array<string,mixed>> $targetRelations
     *  @param array<string,string> $mapping source concept ID => target concept ID
     *  @return array<string,mixed>
     */
    public function evaluate(
        array $sourceNodes,
        array $sourceRelations,
        array $targetNodes,
        array $targetRelations,
        array $mapping,
        string $runId,
        ?string $targetGoal = null
    ): array {
        if (trim($runId) === '') {
            throw new \InvalidArgumentException('runId must be non-empty');
        }
        $before = serialize([$sourceNodes, $sourceRelations, $targetNodes, $targetRelations, $mapping]);
        $sourceBefore = serialize([$sourceNodes, $sourceRelations]);
        $targetBefore = serialize([$targetNodes, $targetRelations]);

        $sourceIndex = $this->indexNodes($sourceNodes, 'source');
        $targetIndex = $this->indexNodes($targetNodes, 'target');
        $sourceEdges = $this->indexRelations($sourceRelations, $sourceIndex, 'source');
        $targetEdges = $this->indexRelations($targetRelations, $targetIndex, 'target');

        $usedTargets = [];
        foreach ($mapping as $sourceId => $targetId) {
            if (!is_string($sourceId) || !isset($sourceIndex[$sourceId])) {
                throw new \InvalidArgumentException('UNKNOWN_MAPPING_SOURCE: ' . (string) $sourceId);
            }
            if (!is_string($targetId) || !isset($targetIndex[$targetId])) {
                throw new \InvalidArgumentException('UNKNOWN_MAPPING_TARGET: ' . (string) $targetId);
            }
            if (isset($usedTargets[$targetId])) {
                throw new \InvalidArgumentException('NON_INJECTIVE_MAPPING: ' . $targetId);
            }
            $usedTargets[$targetId] = true;
        }

        $targetLookup = [];
        foreach ($targetEdges as $edge) {
            $key = $this->edgeKey($edge['from_concept_id'], $edge['relation_type'], $edge['to_concept_id']);
            $targetLookup[$key][] = $edge;
        }

        $preserved = [];
        $conflicts = [];
        $candidates = [];
        $unmappedRelations = [];
        $examined = 0;
        $mappedTargetPairs = [];

        foreach ($sourceEdges as $edge) {
            $from = $edge['from_concept_id'];
            $to = $edge['to_concept_id'];
            if (!isset($mapping[$from], $mapping[$to])) {
                $unmappedRelations[] = [
                    'relation_id' => $edge['relation_id'],
                    'reason' => 'UNMAPPED_ARGUMENT',
                    'source_relation' => $edge,
                ];
                continue;
            }

            $examined++;
            $targetFrom = $mapping[$from];
            $targetTo = $mapping[$to];
            $mappedTargetPairs[$targetFrom . "\0" . $targetTo] = true;
            $exactKey = $this->edgeKey($targetFrom, $edge['relation_type'], $targetTo);
            if (isset($targetLookup[$exactKey])) {
                $preserved[] = [
                    'source_relation_id' => $edge['relation_id'],
                    'target_relation_ids' => array_column($targetLookup[$exactKey], 'relation_id'),
                    'relation_type' => $edge['relation_type'],
                    'mapped_from' => $targetFrom,
                    'mapped_to' => $targetTo,
                    'source_refs' => $edge['source_refs'],
                    'target_source_refs' => array_values(array_merge(...array_map(
                        static fn(array $item): array => $item['source_refs'],
                        $targetLookup[$exactKey]
                    ))),
                ];
                continue;
            }

            $otherRelations = [];
            foreach ($targetEdges as $targetEdge) {
                if ($targetEdge['from_concept_id'] === $targetFrom && $targetEdge['to_concept_id'] === $targetTo) {
                    $otherRelations[] = $targetEdge;
                }
            }

            if ($otherRelations !== []) {
                $conflicts[] = [
                    'source_relation_id' => $edge['relation_id'],
                    'expected_relation_type' => $edge['relation_type'],
                    'target_relation_ids' => array_column($otherRelations, 'relation_id'),
                    'target_relation_types' => array_values(array_unique(array_column($otherRelations, 'relation_type'))),
                    'mapped_from' => $targetFrom,
                    'mapped_to' => $targetTo,
                    'source_refs' => $edge['source_refs'],
                ];
            } else {
                $candidates[] = [
                    'candidate_id' => 'AL180-' . hash('sha256', $runId . '|' . $edge['relation_id'] . '|' . $targetFrom . '|' . $targetTo),
                    'status' => 'UNVERIFIED',
                    'source_relation_id' => $edge['relation_id'],
                    'proposed_relation_type' => $edge['relation_type'],
                    'target_from' => $targetFrom,
                    'target_to' => $targetTo,
                    'source_refs' => $edge['source_refs'],
                    'reason' => 'Source relation has no exact counterpart in target graph; empirical verification required.',
                ];
            }
        }

        $additionalTargetRelations = [];
        foreach ($targetEdges as $edge) {
            $reverseSourceFrom = array_search($edge['from_concept_id'], $mapping, true);
            $reverseSourceTo = array_search($edge['to_concept_id'], $mapping, true);
            if ($reverseSourceFrom === false || $reverseSourceTo === false) {
                continue;
            }
            $sourceHasEquivalent = false;
            foreach ($sourceEdges as $sourceEdge) {
                if ($sourceEdge['from_concept_id'] === $reverseSourceFrom
                    && $sourceEdge['to_concept_id'] === $reverseSourceTo
                    && $sourceEdge['relation_type'] === $edge['relation_type']) {
                    $sourceHasEquivalent = true;
                    break;
                }
            }
            if (!$sourceHasEquivalent) {
                $additionalTargetRelations[] = [
                    'target_relation_id' => $edge['relation_id'],
                    'relation_type' => $edge['relation_type'],
                    'source_from' => $reverseSourceFrom,
                    'source_to' => $reverseSourceTo,
                    'target_refs' => $edge['source_refs'],
                ];
            }
        }

        $coverage = $examined > 0 ? count($preserved) / $examined : null;
        return [
            'algorithm' => self::VERSION,
            'run_id' => $runId,
            'status' => 'REVIEW_REQUIRED',
            'target_goal' => $targetGoal,
            'target_relevance_status' => $targetGoal === null || trim($targetGoal) === '' ? 'UNKNOWN' : 'GOAL_DECLARED_NOT_EVALUATED',
            'mapping' => $mapping,
            'mapping_count' => count($mapping),
            'source_node_count' => count($sourceIndex),
            'target_node_count' => count($targetIndex),
            'examined_source_relation_count' => $examined,
            'preserved_relation_count' => count($preserved),
            'structural_conflict_count' => count($conflicts),
            'transfer_candidate_count' => count($candidates),
            'unmapped_relation_count' => count($unmappedRelations),
            'structural_coverage' => $coverage,
            'structural_coverage_semantics' => 'Descriptive fraction of examined source relations preserved exactly; not analogy truth, probability, or utility.',
            'preserved_relations' => $preserved,
            'structural_conflicts' => $conflicts,
            'transfer_candidates' => $candidates,
            'unmapped_source_relations' => $unmappedRelations,
            'additional_target_relations' => $additionalTargetRelations,
            'unmapped_source_nodes' => array_values(array_diff(array_keys($sourceIndex), array_keys($mapping))),
            'unmapped_target_nodes' => array_values(array_diff(array_keys($targetIndex), array_values($mapping))),
            'invariants' => [
                'source_graph_unchanged' => serialize([$sourceNodes, $sourceRelations]) === $sourceBefore,
                'target_graph_unchanged' => serialize([$targetNodes, $targetRelations]) === $targetBefore,
                'mapping_is_injective' => count($usedTargets) === count($mapping),
                'target_graph_mutated' => false,
                'transfer_candidates_admitted' => false,
                'truth_inferred_from_structural_match' => false,
                'provenance_preserved' => true,
                'input_snapshot_unchanged' => serialize([$sourceNodes, $sourceRelations, $targetNodes, $targetRelations, $mapping]) === $before,
            ],
        ];
    }

    /** @param array<int,array<string,mixed>> $nodes
     *  @return array<string,array<string,mixed>>
     */
    private function indexNodes(array $nodes, string $domain): array
    {
        $index = [];
        foreach ($nodes as $node) {
            if (!is_array($node) || !isset($node['concept_id']) || !is_string($node['concept_id']) || trim($node['concept_id']) === '') {
                throw new \InvalidArgumentException('INVALID_' . strtoupper($domain) . '_NODE');
            }
            if (isset($index[$node['concept_id']])) {
                throw new \InvalidArgumentException('DUPLICATE_' . strtoupper($domain) . '_NODE_ID: ' . $node['concept_id']);
            }
            $index[$node['concept_id']] = $node;
        }
        return $index;
    }

    /** @param array<int,array<string,mixed>> $relations
     *  @param array<string,array<string,mixed>> $nodes
     *  @return array<int,array<string,mixed>>
     */
    private function indexRelations(array $relations, array $nodes, string $domain): array
    {
        $index = [];
        $seen = [];
        foreach ($relations as $relation) {
            if (!is_array($relation)) {
                throw new \InvalidArgumentException('INVALID_' . strtoupper($domain) . '_RELATION');
            }
            foreach (['relation_id', 'from_concept_id', 'relation_type', 'to_concept_id', 'source_refs'] as $field) {
                if (!array_key_exists($field, $relation)) {
                    throw new \InvalidArgumentException('INVALID_RELATION_ARGUMENTS: missing ' . $field);
                }
            }
            $id = $relation['relation_id'];
            if (!is_string($id) || trim($id) === '') {
                throw new \InvalidArgumentException('INVALID_RELATION_ARGUMENTS: relation_id must be non-empty text');
            }
            if (isset($seen[$id])) {
                throw new \InvalidArgumentException('DUPLICATE_RELATION_ID: ' . $id);
            }
            $seen[$id] = true;
            if (!is_string($relation['from_concept_id']) || !is_string($relation['to_concept_id'])
                || !is_string($relation['relation_type']) || trim($relation['relation_type']) === '') {
                throw new \InvalidArgumentException('INVALID_RELATION_ARGUMENTS: endpoints and relation_type must be text');
            }
            if (!isset($nodes[$relation['from_concept_id']], $nodes[$relation['to_concept_id']])) {
                throw new \InvalidArgumentException('UNKNOWN_RELATION_ENDPOINT: ' . $id);
            }
            if (!is_array($relation['source_refs']) || $relation['source_refs'] === []) {
                throw new \InvalidArgumentException('MISSING_RELATION_PROVENANCE: ' . $id);
            }
            $index[] = $relation;
        }
        return $index;
    }

    private function edgeKey(string $from, string $type, string $to): string
    {
        return $from . "\0" . $type . "\0" . $to;
    }
}
