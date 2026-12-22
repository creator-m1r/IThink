<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.47 — evidence-based knowledge conflict detection.
 *
 * Detects disagreements without selecting a winner, deleting hypotheses,
 * or converting source count / signatures into a truth score.
 */
final class KnowledgeConflictEvidenceAnalyzer
{
    public const VERSION = 'AL-186.47-PHP-0.1.0';

    private const REQUIRED = ['assertion_id', 'entity_id', 'predicate', 'polarity', 'scope'];

    /**
     * Analyze a collection of assertions.
     *
     * Assertion fields:
     * assertion_id, entity_id, predicate, polarity (positive|negative),
     * scope (conditions, definition_id, measurement_method, unit, interval),
     * statement, evidence_ids[], depends_on[].
     *
     * Evidence records may contain evidence_id, source_id, source_family_id,
     * method_id, observation, status, and provenance.
     */
    public function analyze(array $assertions, array $evidence = [], array $dependencyEdges = []): array
    {
        $issues = [];
        $normalized = [];
        $seen = [];
        foreach ($assertions as $index => $assertion) {
            $path = 'assertions.' . $index;
            if (!is_array($assertion)) {
                $issues[] = $this->issue('ASSERTION_NOT_OBJECT', $path);
                continue;
            }
            $assertionValid = true;
            foreach (self::REQUIRED as $field) {
                if (!array_key_exists($field, $assertion)) {
                    $issues[] = $this->issue('ASSERTION_FIELD_MISSING', $path . '.' . $field);
                    $assertionValid = false;
                }
            }
            if (!$assertionValid) continue;
            $id = $assertion['assertion_id'] ?? null;
            if (!is_string($id) || trim($id) === '') {
                $issues[] = $this->issue('ASSERTION_ID_INVALID', $path . '.assertion_id');
                continue;
            }
            if (isset($seen[$id])) {
                $issues[] = $this->issue('ASSERTION_ID_DUPLICATE', $path . '.assertion_id');
                continue;
            }
            $seen[$id] = true;
            if (!is_string($assertion['entity_id'] ?? null) || trim($assertion['entity_id']) === ''
                || !is_string($assertion['predicate'] ?? null) || trim($assertion['predicate']) === '') {
                $issues[] = $this->issue('ASSERTION_SUBJECT_OR_PREDICATE_INVALID', $path);
                continue;
            }
            if (!in_array($assertion['polarity'] ?? null, ['positive', 'negative'], true)) {
                $issues[] = $this->issue('ASSERTION_POLARITY_INVALID', $path . '.polarity');
                continue;
            }
            if (!is_array($assertion['scope'] ?? null)) {
                $issues[] = $this->issue('ASSERTION_SCOPE_INVALID', $path . '.scope');
                continue;
            }
            $assertion['evidence_ids'] = $this->stringList($assertion['evidence_ids'] ?? []);
            $assertion['depends_on'] = $this->stringList($assertion['depends_on'] ?? []);
            $normalized[$id] = $assertion;
        }

        $evidenceIndex = [];
        foreach ($evidence as $index => $record) {
            if (!is_array($record) || !is_string($record['evidence_id'] ?? null)
                || trim($record['evidence_id']) === '') {
                $issues[] = $this->issue('EVIDENCE_RECORD_INVALID', 'evidence.' . $index);
                continue;
            }
            if (isset($evidenceIndex[$record['evidence_id']])) {
                $issues[] = $this->issue('EVIDENCE_ID_DUPLICATE', 'evidence.' . $index . '.evidence_id');
                continue;
            }
            $evidenceIndex[$record['evidence_id']] = $record;
        }

        foreach ($normalized as $assertionId => $assertion) {
            foreach ($assertion['evidence_ids'] as $evidenceId) {
                if (!isset($evidenceIndex[$evidenceId])) {
                    $issues[] = $this->issue('EVIDENCE_REFERENCE_MISSING', 'assertions.' . $assertionId . '.evidence_ids');
                }
            }
        }

        $pairs = [];
        $ids = array_keys($normalized);
        $count = count($ids);
        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $left = $normalized[$ids[$i]];
                $right = $normalized[$ids[$j]];
                if ($left['entity_id'] !== $right['entity_id'] || $left['predicate'] !== $right['predicate']) {
                    continue;
                }
                $classification = $this->classifyPair($left, $right);
                if ($classification === null) continue;
                $pairs[] = $this->pairReport($left, $right, $classification, $evidenceIndex);
            }
        }

        $dependencyReport = $this->analyzeDependencies($normalized, $dependencyEdges);
        $evidenceReport = $this->analyzeEvidenceDependencies($normalized, $evidenceIndex);
        $hypotheses = [];
        foreach ($normalized as $id => $assertion) {
            $hypotheses[] = [
                'assertion_id' => $id,
                'preserved' => true,
                'deleted' => false,
                'selected_as_winner' => false,
                'statement' => $assertion['statement'] ?? null,
                'evidence_ids' => $assertion['evidence_ids'],
            ];
        }

        return [
            'schema_id' => 'ithink.knowledge-conflict-analysis',
            'schema_version' => '1.0.0',
            'analyzer_version' => self::VERSION,
            'status' => $issues === [] ? 'ANALYSIS_COMPLETED' : 'ANALYSIS_WITH_INPUT_ISSUES',
            'assertion_count' => count($normalized),
            'candidate_pair_count' => count($pairs),
            'conflicts' => $pairs,
            'dependency_analysis' => $dependencyReport,
            'evidence_dependency_analysis' => $evidenceReport,
            'input_issues' => $issues,
            'hypothesis_registry' => $hypotheses,
            'resolution' => [
                'status' => 'UNRESOLVED_REQUIRES_RESEARCH',
                'winner_selected' => false,
                'hypotheses_deleted' => false,
                'automatic_truth_score' => null,
                'majority_vote_used' => false,
                'human_review_required' => true,
            ],
            'claims' => [
                'candidate_disagreement_detected' => $pairs !== [],
                'formal_logical_contradiction_proven' => false,
                'scientific_truth_established' => false,
                'source_authenticity_proven' => false,
                'causal_dependency_proven' => false,
                'analysis_authorized' => false,
            ],
        ];
    }

    private function classifyPair(array $a, array $b): ?array
    {
        $sa = $a['scope'];
        $sb = $b['scope'];
        $different = [];
        foreach (['conditions', 'definition_id', 'measurement_method', 'unit', 'interval', 'context_id'] as $field) {
            if ($this->canonical($sa[$field] ?? null) !== $this->canonical($sb[$field] ?? null)) {
                $different[] = $field;
            }
        }
        if ($different !== []) {
            $types = [];
            if (in_array('definition_id', $different, true)) $types[] = 'DEFINITIONAL_MISMATCH';
            if (in_array('measurement_method', $different, true) || in_array('unit', $different, true)) $types[] = 'MEASUREMENT_MISMATCH';
            if (in_array('conditions', $different, true) || in_array('interval', $different, true)
                || in_array('context_id', $different, true)) $types[] = 'SCOPE_OR_CONDITION_DIFFERENCE';
            return [
                'primary_type' => 'CONTEXT_DEPENDENT_DISAGREEMENT',
                'types' => $types,
                'scope_differences' => $different,
                'direct_logical_contradiction' => false,
            ];
        }
        if ($a['polarity'] !== $b['polarity']) {
            return [
                'primary_type' => 'DIRECT_POLARITY_CONTRADICTION',
                'types' => ['LOGICAL_POLARITY_CONFLICT'],
                'scope_differences' => [],
                'direct_logical_contradiction' => true,
            ];
        }
        $valueA = $a['value'] ?? null;
        $valueB = $b['value'] ?? null;
        if ($this->canonical($valueA) !== $this->canonical($valueB)) {
            return [
                'primary_type' => 'SAME_SCOPE_VALUE_DISAGREEMENT',
                'types' => ['VALUE_OR_OBSERVATION_DISAGREEMENT'],
                'scope_differences' => [],
                'direct_logical_contradiction' => false,
            ];
        }
        return null;
    }

    private function pairReport(array $a, array $b, array $classification, array $evidence): array
    {
        $evidenceA = $a['evidence_ids'];
        $evidenceB = $b['evidence_ids'];
        $common = array_values(array_intersect($evidenceA, $evidenceB));
        $sourcesA = $this->sourceFamilies($evidenceA, $evidence);
        $sourcesB = $this->sourceFamilies($evidenceB, $evidence);
        $commonSources = array_values(array_intersect($sourcesA, $sourcesB));
        return [
            'assertion_ids' => [$a['assertion_id'], $b['assertion_id']],
            'entity_id' => $a['entity_id'],
            'predicate' => $a['predicate'],
            'classification' => $classification,
            'assertions' => [
                ['id' => $a['assertion_id'], 'polarity' => $a['polarity'], 'statement' => $a['statement'] ?? null,
                    'scope' => $a['scope'], 'value' => $a['value'] ?? null],
                ['id' => $b['assertion_id'], 'polarity' => $b['polarity'], 'statement' => $b['statement'] ?? null,
                    'scope' => $b['scope'], 'value' => $b['value'] ?? null],
            ],
            'evidence_comparison' => [
                'common_evidence_ids' => $common,
                'common_source_families' => $commonSources,
                'potential_shared_source_dependency' => $common !== [] || $commonSources !== [],
                'missing_evidence_ids' => array_values(array_diff(array_merge($evidenceA, $evidenceB), array_keys($evidence))),
            ],
            'resolution' => 'UNRESOLVED',
            'winner_selected' => false,
        ];
    }

    private function sourceFamilies(array $ids, array $evidence): array
    {
        $families = [];
        foreach ($ids as $id) {
            $record = $evidence[$id] ?? null;
            if (!is_array($record)) continue;
            $family = $record['source_family_id'] ?? $record['source_id'] ?? null;
            if (is_string($family) && $family !== '') $families[$family] = true;
        }
        return array_keys($families);
    }

    private function analyzeDependencies(array $assertions, array $edges): array
    {
        $adjacency = [];
        $invalid = [];
        foreach ($edges as $index => $edge) {
            if (!is_array($edge) || !is_string($edge['from'] ?? null) || !is_string($edge['to'] ?? null)
                || !isset($assertions[$edge['from']], $assertions[$edge['to']])) {
                $invalid[] = $this->issue('DEPENDENCY_EDGE_INVALID_OR_DANGLING', 'dependency_edges.' . $index);
                continue;
            }
            $adjacency[$edge['from']][] = $edge['to'];
        }
        foreach ($assertions as $id => $assertion) {
            foreach ($assertion['depends_on'] as $target) {
                if (!isset($assertions[$target])) {
                    $invalid[] = $this->issue('ASSERTION_DEPENDENCY_TARGET_MISSING', 'assertions.' . $id . '.depends_on');
                    continue;
                }
                $adjacency[$id][] = $target;
            }
        }
        $cycles = $this->findCycles($adjacency);
        return [
            'edge_count' => array_sum(array_map('count', $adjacency)),
            'cycles' => $cycles,
            'cycle_count' => count($cycles),
            'invalid_edges' => $invalid,
            'causality_claimed' => false,
        ];
    }

    private function findCycles(array $adjacency): array
    {
        $state = [];
        $stack = [];
        $cycles = [];
        $visit = function (string $node) use (&$visit, &$state, &$stack, &$cycles, $adjacency): void {
            if (($state[$node] ?? 0) === 2) return;
            if (($state[$node] ?? 0) === 1) {
                $position = array_search($node, $stack, true);
                if ($position !== false) $cycles[] = array_slice($stack, $position);
                return;
            }
            $state[$node] = 1;
            $stack[] = $node;
            foreach ($adjacency[$node] ?? [] as $next) $visit($next);
            array_pop($stack);
            $state[$node] = 2;
        };
        foreach (array_keys($adjacency) as $node) $visit((string)$node);
        return $cycles;
    }

    private function analyzeEvidenceDependencies(array $assertions, array $evidence): array
    {
        $uses = [];
        foreach ($assertions as $assertionId => $assertion) {
            foreach ($assertion['evidence_ids'] as $evidenceId) {
                if (!isset($evidence[$evidenceId])) continue;
                $record = $evidence[$evidenceId];
                $source = $record['source_family_id'] ?? $record['source_id'] ?? null;
                if (is_string($source) && $source !== '') $uses[$source][$assertionId] = true;
            }
        }
        $shared = [];
        foreach ($uses as $source => $assertionIds) {
            if (count($assertionIds) > 1) $shared[] = [
                'source_family_id' => $source,
                'assertion_ids' => array_keys($assertionIds),
                'independence_warning' => true,
            ];
        }
        return [
            'shared_source_groups' => $shared,
            'shared_source_group_count' => count($shared),
            'source_independence_proven' => false,
        ];
    }

    private function stringList(mixed $value): array
    {
        if (!is_array($value)) return [];
        $out = [];
        foreach ($value as $item) if (is_string($item) && $item !== '') $out[$item] = true;
        return array_keys($out);
    }

    private function canonical(mixed $value): string
    {
        return json_encode($this->sortRecursive($value),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
    }

    private function sortRecursive(mixed $value): mixed
    {
        if (!is_array($value)) return $value;
        if (array_is_list($value)) return array_map(fn($v) => $this->sortRecursive($v), $value);
        $keys = array_keys($value);
        usort($keys, fn($a, $b) => strcmp((string)$a, (string)$b));
        $result = [];
        foreach ($keys as $key) $result[$key] = $this->sortRecursive($value[$key]);
        return $result;
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }
}
