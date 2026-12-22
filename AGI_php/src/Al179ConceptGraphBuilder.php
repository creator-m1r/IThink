<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-179 deterministic typed concept graph validator/builder.
 *
 * It preserves explicit concepts and relations, checks graph integrity and
 * forbidden IS_A cycles, and emits projections. It does not infer semantics,
 * merge nodes, authenticate sources, or mutate canonical knowledge.
 */
final class Al179ConceptGraphBuilder
{
    public const VERSION = 'AL-179-PHP-0.1.0';

    private const RELATION_TYPES = [
        'IS_A', 'INSTANCE_OF', 'PART_OF', 'HAS_PART', 'HAS_FUNCTION',
        'HAS_PROPERTY', 'CAUSES', 'ENABLES', 'CONSTRAINS', 'PRECEDES',
        'ANALOGOUS_TO', 'DERIVED_FROM',
    ];

    /** @param array<int,array<string,mixed>> $concepts
     *  @param array<int,array<string,mixed>> $relations
     *  @return array<string,mixed>
     */
    public function build(array $concepts, array $relations, string $runId): array
    {
        if (trim($runId) === '') {
            throw new \InvalidArgumentException('runId must be non-empty');
        }

        $before = serialize([$concepts, $relations]);
        $nodes = [];
        $errors = [];
        $warnings = [];
        $accepted = [];
        $seenRelationIds = [];

        foreach ($concepts as $index => $concept) {
            if (!is_array($concept)) {
                throw new \InvalidArgumentException('Concept at index ' . $index . ' must be an array');
            }
            foreach (['concept_id', 'label', 'source_refs', 'epistemic_status'] as $field) {
                if (!array_key_exists($field, $concept)) {
                    throw new \InvalidArgumentException('Concept missing field: ' . $field);
                }
            }
            $id = $concept['concept_id'];
            if (!is_string($id) || trim($id) === '') {
                throw new \InvalidArgumentException('concept_id must be non-empty text');
            }
            if (isset($nodes[$id])) {
                throw new \InvalidArgumentException('Duplicate concept_id: ' . $id);
            }
            if (!is_string($concept['label']) || trim($concept['label']) === '') {
                throw new \InvalidArgumentException('Concept label must be non-empty text');
            }
            if (!is_array($concept['source_refs'])) {
                throw new \InvalidArgumentException('Concept source_refs must be an array');
            }
            $nodes[$id] = $concept;
        }

        $isAAdjacency = [];
        foreach ($relations as $index => $relation) {
            if (!is_array($relation)) {
                throw new \InvalidArgumentException('Relation at index ' . $index . ' must be an array');
            }
            foreach (['relation_id', 'from_concept_id', 'relation_type', 'to_concept_id', 'source_refs', 'epistemic_status'] as $field) {
                if (!array_key_exists($field, $relation)) {
                    throw new \InvalidArgumentException('Relation missing field: ' . $field);
                }
            }

            $relationId = $relation['relation_id'];
            if (!is_string($relationId) || trim($relationId) === '') {
                throw new \InvalidArgumentException('relation_id must be non-empty text');
            }
            if (isset($seenRelationIds[$relationId])) {
                throw new \InvalidArgumentException('Duplicate relation_id: ' . $relationId);
            }
            $seenRelationIds[$relationId] = true;

            $from = $relation['from_concept_id'];
            $to = $relation['to_concept_id'];
            $type = $relation['relation_type'];
            $reason = null;

            if (!is_string($from) || !isset($nodes[$from]) || !is_string($to) || !isset($nodes[$to])) {
                $reason = 'UNKNOWN_ENDPOINT';
            } elseif (!is_string($type) || !in_array($type, self::RELATION_TYPES, true)) {
                $reason = 'UNSUPPORTED_RELATION_TYPE';
            } elseif (!is_array($relation['source_refs']) || $relation['source_refs'] === []) {
                $reason = 'MISSING_PROVENANCE';
            }

            if ($reason !== null) {
                $errors[] = ['relation_id' => $relationId, 'reason' => $reason, 'relation' => $relation];
                continue;
            }

            $candidate = $relation;
            if ($type === 'IS_A') {
                $path = $this->findPath($isAAdjacency, $to, $from);
                if ($from === $to || $path !== null) {
                    $errors[] = [
                        'relation_id' => $relationId,
                        'reason' => 'FORBIDDEN_IS_A_CYCLE',
                        'cycle_path' => array_merge([$from], $path ?? [$to]),
                        'relation' => $relation,
                    ];
                    continue;
                }
                $isAAdjacency[$from][] = $to;
            }

            $accepted[] = $candidate;
        }

        $parents = [];
        $children = [];
        $parts = [];
        $functions = [];
        $analogies = [];
        $isolated = [];

        foreach ($accepted as $relation) {
            $from = $relation['from_concept_id'];
            $to = $relation['to_concept_id'];
            switch ($relation['relation_type']) {
                case 'IS_A':
                    $parents[$from][] = $to;
                    $children[$to][] = $from;
                    break;
                case 'INSTANCE_OF':
                    $parents[$from][] = $to;
                    $children[$to][] = $from;
                    break;
                case 'PART_OF':
                case 'HAS_PART':
                    $parts[] = $relation;
                    break;
                case 'HAS_FUNCTION':
                    $functions[] = $relation;
                    break;
                case 'ANALOGOUS_TO':
                    $analogies[] = $relation;
                    break;
            }
        }

        foreach ($nodes as $id => $_node) {
            if (!isset($parents[$id]) && !isset($children[$id])) {
                $isolated[] = $id;
            }
        }

        $multiParent = [];
        foreach ($parents as $id => $parentIds) {
            $unique = array_values(array_unique($parentIds));
            if (count($unique) > 1) {
                $multiParent[$id] = $unique;
            }
        }

        $unchanged = serialize([$concepts, $relations]) === $before;
        return [
            'algorithm' => self::VERSION,
            'run_id' => $runId,
            'status' => 'REPORT_ONLY',
            'concept_count' => count($nodes),
            'input_relation_count' => count($relations),
            'accepted_relation_count' => count($accepted),
            'rejected_relation_count' => count($errors),
            'nodes' => array_values($nodes),
            'accepted_relations' => $accepted,
            'rejected_relations' => $errors,
            'hierarchy' => ['parents' => $parents, 'children' => $children],
            'part_whole_projection' => $parts,
            'function_projection' => $functions,
            'analogy_candidates' => $analogies,
            'multi_parent_nodes' => $multiParent,
            'isolated_concept_ids' => $isolated,
            'warnings' => $warnings,
            'invariants' => [
                'input_unchanged' => $unchanged,
                'canonical_knowledge_changed' => false,
                'nodes_merged' => false,
                'analogy_treated_as_identity' => false,
                'causality_inferred_from_sequence' => false,
                'source_lineage_preserved' => true,
            ],
        ];
    }

    /** @param array<string,array<int,string>> $adjacency
     *  @return array<int,string>|null
     */
    private function findPath(array $adjacency, string $start, string $target): ?array
    {
        $queue = [[$start]];
        $visited = [];
        while ($queue !== []) {
            $path = array_shift($queue);
            $node = $path[count($path) - 1];
            if ($node === $target) {
                return $path;
            }
            if (isset($visited[$node])) {
                continue;
            }
            $visited[$node] = true;
            foreach ($adjacency[$node] ?? [] as $next) {
                if (!isset($visited[$next])) {
                    $queue[] = array_merge($path, [$next]);
                }
            }
        }
        return null;
    }
}
