<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.48 — explicit conditional claims and context-sensitive hypothesis views.
 *
 * This component evaluates declared, typed condition atoms only. It does not
 * infer missing facts, execute user expressions, or choose a globally true claim.
 */
final class ConditionalKnowledgeResolutionEngine
{
    public const VERSION = 'AL-186.48-PHP-0.1.0';
    private const OPERATORS = ['eq', 'neq', 'gt', 'gte', 'lt', 'lte', 'in', 'not_in', 'exists'];

    /**
     * Claim shape:
     * claim_id, entity_id, predicate, polarity (positive|negative),
     * conditions: [{variable, operator, value?}], statement?, evidence_ids[].
     */
    public function analyze(array $claims): array
    {
        $valid = [];
        $issues = [];
        foreach ($claims as $index => $claim) {
            $path = 'claims.' . $index;
            if (!is_array($claim)) {
                $issues[] = $this->issue('CLAIM_NOT_OBJECT', $path);
                continue;
            }
            $ok = true;
            foreach (['claim_id', 'entity_id', 'predicate', 'polarity', 'conditions'] as $field) {
                if (!array_key_exists($field, $claim)) {
                    $issues[] = $this->issue('CLAIM_FIELD_MISSING', $path . '.' . $field);
                    $ok = false;
                }
            }
            if (!$ok) continue;
            foreach (['claim_id', 'entity_id', 'predicate'] as $field) {
                if (!is_string($claim[$field]) || trim($claim[$field]) === '') {
                    $issues[] = $this->issue('CLAIM_FIELD_INVALID', $path . '.' . $field);
                    $ok = false;
                }
            }
            if (!in_array($claim['polarity'], ['positive', 'negative'], true)) {
                $issues[] = $this->issue('CLAIM_POLARITY_INVALID', $path . '.polarity');
                $ok = false;
            }
            if (!is_array($claim['conditions'])) {
                $issues[] = $this->issue('CLAIM_CONDITIONS_INVALID', $path . '.conditions');
                $ok = false;
            }
            if (!$ok) continue;
            if (isset($valid[$claim['claim_id']])) {
                $issues[] = $this->issue('CLAIM_ID_DUPLICATE', $path . '.claim_id');
                continue;
            }
            $conditionResult = $this->validateConditions($claim['conditions'], $path . '.conditions');
            array_push($issues, ...$conditionResult['issues']);
            if (!$conditionResult['valid']) continue;
            $claim['conditions'] = $conditionResult['conditions'];
            $claim['evidence_ids'] = $this->stringList($claim['evidence_ids'] ?? []);
            $valid[$claim['claim_id']] = $claim;
        }

        $pairs = [];
        $items = array_values($valid);
        for ($i = 0, $n = count($items); $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $a = $items[$i];
                $b = $items[$j];
                if ($a['entity_id'] !== $b['entity_id'] || $a['predicate'] !== $b['predicate']) continue;
                $relation = $this->conditionRelation($a['conditions'], $b['conditions']);
                if ($relation['relation'] === 'DISJOINT') {
                    $kind = 'MUTUALLY_EXCLUSIVE_CONDITIONS';
                } elseif ($relation['relation'] === 'OVERLAP' && $a['polarity'] !== $b['polarity']) {
                    $kind = 'CONTRADICTORY_POLARITY_IN_OVERLAPPING_SCOPE';
                } elseif ($relation['relation'] === 'OVERLAP' && $a['polarity'] === $b['polarity']) {
                    $kind = 'COMPATIBLE_SAME_POLARITY';
                } else {
                    $kind = 'CONDITION_RELATION_UNKNOWN';
                }
                $pairs[] = [
                    'claim_ids' => [$a['claim_id'], $b['claim_id']],
                    'entity_id' => $a['entity_id'],
                    'predicate' => $a['predicate'],
                    'condition_relation' => $relation,
                    'classification' => $kind,
                    'requires_investigation' => $kind === 'CONTRADICTORY_POLARITY_IN_OVERLAPPING_SCOPE'
                        || $kind === 'CONDITION_RELATION_UNKNOWN',
                    'winner_selected' => false,
                ];
            }
        }

        $registry = [];
        foreach ($valid as $id => $claim) {
            $registry[] = [
                'claim_id' => $id,
                'entity_id' => $claim['entity_id'],
                'predicate' => $claim['predicate'],
                'polarity' => $claim['polarity'],
                'conditions' => $claim['conditions'],
                'statement' => $claim['statement'] ?? null,
                'evidence_ids' => $claim['evidence_ids'],
                'preserved' => true,
                'deleted' => false,
            ];
        }

        return [
            'schema_id' => 'ithink.conditional-knowledge-analysis',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'status' => $issues === [] ? 'ANALYSIS_COMPLETED' : 'ANALYSIS_WITH_INPUT_ISSUES',
            'claim_count' => count($valid),
            'pair_count' => count($pairs),
            'pair_relations' => $pairs,
            'claim_registry' => $registry,
            'input_issues' => $issues,
            'resolution' => [
                'status' => 'CONDITIONAL_MODEL_ONLY',
                'global_winner_selected' => false,
                'hypotheses_deleted' => false,
                'truth_established' => false,
                'human_review_required' => true,
            ],
        ];
    }

    /**
     * Build a context-specific view. Missing context variables yield UNKNOWN,
     * not FALSE. This is a view over claims, not a mutation of the knowledge base.
     */
    public function evaluateContext(array $claims, array $context): array
    {
        $analysis = $this->analyze($claims);
        $applicable = [];
        $excluded = [];
        $unknown = [];
        foreach ($analysis['claim_registry'] as $claim) {
            $result = $this->evaluateConditions($claim['conditions'], $context);
            $entry = [
                'claim_id' => $claim['claim_id'],
                'polarity' => $claim['polarity'],
                'statement' => $claim['statement'],
                'condition_result' => $result['status'],
                'condition_trace' => $result['trace'],
                'evidence_ids' => $claim['evidence_ids'],
                'claim_preserved' => true,
            ];
            if ($result['status'] === 'SATISFIED') $applicable[] = $entry;
            elseif ($result['status'] === 'NOT_SATISFIED') $excluded[] = $entry;
            else $unknown[] = $entry;
        }

        $oppositePairs = [];
        for ($i = 0, $n = count($applicable); $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                if ($applicable[$i]['polarity'] !== $applicable[$j]['polarity']) {
                    $oppositePairs[] = [$applicable[$i]['claim_id'], $applicable[$j]['claim_id']];
                }
            }
        }
        return [
            'status' => $analysis['input_issues'] === [] ? 'CONTEXT_EVALUATED' : 'CONTEXT_EVALUATED_WITH_INPUT_ISSUES',
            'applicable_claims' => $applicable,
            'excluded_claims' => $excluded,
            'unknown_claims' => $unknown,
            'active_opposite_polarity_pairs' => $oppositePairs,
            'context_conflict_detected' => $oppositePairs !== [],
            'unresolved_due_to_missing_context' => $unknown !== [],
            'original_knowledge_mutated' => false,
            'winner_selected' => false,
            'truth_established' => false,
            'input_issues' => $analysis['input_issues'],
            'human_review_required' => true,
        ];
    }

    private function validateConditions(array $conditions, string $path): array
    {
        $out = [];
        $issues = [];
        foreach ($conditions as $index => $condition) {
            if (!is_array($condition) || !is_string($condition['variable'] ?? null)
                || trim($condition['variable']) === ''
                || !in_array($condition['operator'] ?? null, self::OPERATORS, true)) {
                $issues[] = $this->issue('CONDITION_ATOM_INVALID', $path . '.' . $index);
                continue;
            }
            $operator = $condition['operator'];
            if ($operator !== 'exists' && !array_key_exists('value', $condition)) {
                $issues[] = $this->issue('CONDITION_VALUE_MISSING', $path . '.' . $index . '.value');
                continue;
            }
            if (in_array($operator, ['gt', 'gte', 'lt', 'lte'], true)
                && (!is_int($condition['value']) && !is_float($condition['value']))) {
                $issues[] = $this->issue('CONDITION_NUMERIC_VALUE_REQUIRED', $path . '.' . $index . '.value');
                continue;
            }
            if (in_array($operator, ['in', 'not_in'], true) && !is_array($condition['value'])) {
                $issues[] = $this->issue('CONDITION_LIST_VALUE_REQUIRED', $path . '.' . $index . '.value');
                continue;
            }
            $out[] = $condition;
        }
        return ['valid' => $issues === [], 'conditions' => $out, 'issues' => $issues];
    }

    private function evaluateConditions(array $conditions, array $context): array
    {
        $trace = [];
        $unknown = false;
        foreach ($conditions as $atom) {
            $variable = $atom['variable'];
            if (!array_key_exists($variable, $context)) {
                $trace[] = ['condition' => $atom, 'result' => 'UNKNOWN'];
                $unknown = true;
                continue;
            }
            $actual = $context[$variable];
            $matched = match ($atom['operator']) {
                'eq' => $actual === $atom['value'],
                'neq' => $actual !== $atom['value'],
                'gt' => (is_int($actual) || is_float($actual)) && $actual > $atom['value'],
                'gte' => (is_int($actual) || is_float($actual)) && $actual >= $atom['value'],
                'lt' => (is_int($actual) || is_float($actual)) && $actual < $atom['value'],
                'lte' => (is_int($actual) || is_float($actual)) && $actual <= $atom['value'],
                'in' => in_array($actual, $atom['value'], true),
                'not_in' => !in_array($actual, $atom['value'], true),
                'exists' => $actual !== null,
                default => false,
            };
            $trace[] = ['condition' => $atom, 'result' => $matched ? 'TRUE' : 'FALSE'];
            if (!$matched) return ['status' => 'NOT_SATISFIED', 'trace' => $trace];
        }
        if ($unknown) return ['status' => 'UNKNOWN', 'trace' => $trace];
        return ['status' => 'SATISFIED', 'trace' => $trace];
    }

    /**
     * Conservative satisfiability check for supported simple atoms.
     * Returns UNKNOWN when this limited solver cannot prove overlap or disjointness.
     */
    private function conditionRelation(array $left, array $right): array
    {
        $byVariable = [];
        foreach (array_merge($left, $right) as $atom) $byVariable[$atom['variable']][] = $atom;
        $unknown = false;
        foreach ($byVariable as $atoms) {
            for ($i = 0, $n = count($atoms); $i < $n; $i++) {
                for ($j = $i + 1; $j < $n; $j++) {
                    $result = $this->atomsConflict($atoms[$i], $atoms[$j]);
                    if ($result === true) {
                        return ['relation' => 'DISJOINT', 'reason' => 'PROVEN_ATOM_CONFLICT'];
                    }
                    if ($result === null) $unknown = true;
                }
            }
        }
        return [
            'relation' => $unknown ? 'UNKNOWN' : 'OVERLAP',
            'reason' => $unknown ? 'UNSUPPORTED_OR_UNDECIDABLE_CONDITION_COMBINATION' : 'NO_CONTRADICTION_FOUND',
        ];
    }

    private function atomsConflict(array $a, array $b): ?bool
    {
        $oa = $a['operator']; $ob = $b['operator'];
        $va = $a['value'] ?? null; $vb = $b['value'] ?? null;
        if ($oa === 'eq' && $ob === 'eq') return $va !== $vb;
        if ($oa === 'eq' && $ob === 'neq') return $va === $vb;
        if ($oa === 'neq' && $ob === 'eq') return $va === $vb;
        if ($oa === 'in' && $ob === 'in') return array_intersect($va, $vb) === [];
        if ($oa === 'eq' && $ob === 'in') return !in_array($va, $vb, true);
        if ($oa === 'in' && $ob === 'eq') return !in_array($vb, $va, true);
        if ($oa === 'eq' && $ob === 'not_in') return in_array($va, $vb, true);
        if ($oa === 'not_in' && $ob === 'eq') return in_array($vb, $va, true);
        if (in_array($oa, ['gt', 'gte', 'lt', 'lte'], true)
            && in_array($ob, ['gt', 'gte', 'lt', 'lte'], true)) {
            $lower = $this->lowerBound($a, $b);
            $upper = $this->upperBound($a, $b);
            if ($lower === null || $upper === null) return null;
            if ($lower['value'] > $upper['value']) return true;
            if ($lower['value'] === $upper['value'] && (!$lower['inclusive'] || !$upper['inclusive'])) return true;
            return false;
        }
        if ($oa === 'exists' || $ob === 'exists') return null;
        if ($oa === 'neq' || $ob === 'neq' || $oa === 'not_in' || $ob === 'not_in') return null;
        return null;
    }

    private function lowerBound(array $a, array $b): ?array
    {
        $bounds = [];
        foreach ([$a, $b] as $atom) {
            if ($atom['operator'] === 'gt' || $atom['operator'] === 'gte') {
                $bounds[] = ['value' => $atom['value'], 'inclusive' => $atom['operator'] === 'gte'];
            }
        }
        if ($bounds === []) return null;
        usort($bounds, fn($x, $y) => $y['value'] <=> $x['value']);
        if (count($bounds) === 2 && $bounds[0]['value'] === $bounds[1]['value']) {
            return ['value' => $bounds[0]['value'], 'inclusive' => $bounds[0]['inclusive'] && $bounds[1]['inclusive']];
        }
        return $bounds[0];
    }

    private function upperBound(array $a, array $b): ?array
    {
        $bounds = [];
        foreach ([$a, $b] as $atom) {
            if ($atom['operator'] === 'lt' || $atom['operator'] === 'lte') {
                $bounds[] = ['value' => $atom['value'], 'inclusive' => $atom['operator'] === 'lte'];
            }
        }
        if ($bounds === []) return null;
        usort($bounds, fn($x, $y) => $x['value'] <=> $y['value']);
        if (count($bounds) === 2 && $bounds[0]['value'] === $bounds[1]['value']) {
            return ['value' => $bounds[0]['value'], 'inclusive' => $bounds[0]['inclusive'] && $bounds[1]['inclusive']];
        }
        return $bounds[0];
    }

    private function stringList(mixed $value): array
    {
        if (!is_array($value)) return [];
        $out = [];
        foreach ($value as $item) if (is_string($item) && $item !== '') $out[$item] = true;
        return array_keys($out);
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }
}
