<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Plans which active decisions require review after an explicit specification
 * patch. Detects invalidated conditions, changed assumption parameters and
 * dependency cascades through explicit decision:seq grounds. Decisions are
 * never mutated or deleted; the result is a candidate review plan only.
 */
final class DecisionRevisionPlanner
{
    public const FORMAT = 'ithink-decision-revision-plan/1';

    /**
     * @param array<string,mixed> $spec
     * @return array<string,mixed>
     */
    public function flatten(array $spec, string $prefix = ''): array
    {
        $out = [];
        foreach ($spec as $key => $value) {
            $fullKey = $prefix === '' ? (string) $key : $prefix . '.' . $key;
            if (is_array($value) && $value !== [] && array_keys($value) !== range(0, count($value) - 1)) {
                $out += $this->flatten($value, $fullKey);
                continue;
            }
            $flatValue = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value;
            $out[$fullKey] = $flatValue;
            $short = (string) $key;
            if (!array_key_exists($short, $out)) {
                $out[$short] = $flatValue;
            }
        }
        return $out;
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyzePatch(array $input): array
    {
        $before = $input['before'] ?? null;
        $after = $input['after'] ?? null;
        if (!is_array($before) || !is_array($after)) {
            throw new InvalidArgumentException('before and after must be arrays.');
        }
        $project = $input['project'] ?? '';
        if (!is_string($project)) {
            throw new InvalidArgumentException('project must be a string.');
        }
        $rawDecisions = $input['decisions'] ?? [];
        if (!is_array($rawDecisions) || !array_is_list($rawDecisions)) {
            throw new InvalidArgumentException('decisions must be a list.');
        }
        $decisions = [];
        $seen = [];
        foreach ($rawDecisions as $index => $decision) {
            if (!is_array($decision)) {
                throw new InvalidArgumentException('Decision at index ' . $index . ' must be an array.');
            }
            $seq = $decision['seq'] ?? null;
            if (!is_int($seq) || $seq < 0) {
                throw new InvalidArgumentException('Decision at index ' . $index . ' requires non-negative integer seq.');
            }
            if (isset($seen[$seq])) {
                throw new InvalidArgumentException('Duplicate decision seq: ' . $seq);
            }
            $seen[$seq] = true;
            $point = $decision['point'] ?? '';
            $decisionProject = $decision['project'] ?? '';
            if (!is_string($point) || !is_string($decisionProject)) {
                throw new InvalidArgumentException('Decision point and project must be strings for seq ' . $seq . '.');
            }
            $assumptions = $this->validateScalarList($decision['assumptions'] ?? [], 'assumptions', $seq);
            $grounds = $this->validateScalarList($decision['grounds'] ?? [], 'grounds', $seq);
            $conditions = $this->validateConditions($decision['invalidation'] ?? [], $seq);
            $supersededBy = $decision['superseded_by'] ?? 0;
            if (!is_int($supersededBy) || $supersededBy < 0) {
                throw new InvalidArgumentException('Decision superseded_by must be a non-negative integer for seq ' . $seq . '.');
            }
            $decisions[] = [
                'seq' => $seq,
                'point' => $point,
                'project' => $decisionProject,
                'assumptions' => $assumptions,
                'grounds' => $grounds,
                'invalidation' => $conditions,
                'superseded_by' => $supersededBy,
            ];
        }

        $flatBefore = $this->flatten($before);
        $flatAfter = $this->flatten($after);
        $allKeys = array_unique(array_merge(array_keys($flatBefore), array_keys($flatAfter)));
        $changed = [];
        foreach ($allKeys as $key) {
            $x = $flatBefore[$key] ?? null;
            $y = $flatAfter[$key] ?? null;
            $same = is_numeric($x) && is_numeric($y)
                ? abs((float) $x - (float) $y) <= 1e-12 * max(1.0, abs((float) $x))
                : $x === $y;
            if (!$same) {
                $changed[] = (string) $key;
            }
        }
        if ($changed === []) {
            return [
                'format' => self::FORMAT,
                'status' => 'REVIEW_PLAN_CANDIDATE_ONLY',
                'changed' => [],
                'changed_count' => 0,
                'revisions' => [],
                'revision_count' => 0,
                'active_decision_count' => 0,
                'project' => $project,
                'decision_mutation_performed' => false,
                'journal_written' => false,
                'input_mutated' => false,
            ];
        }

        $active = [];
        foreach ($decisions as $decision) {
            if ($decision['superseded_by'] !== 0) {
                continue;
            }
            if ($project !== '' && $decision['project'] !== $project) {
                continue;
            }
            $active[] = $decision;
        }

        $hit = [];
        foreach ($active as $decision) {
            $reasons = [];
            if ($this->revisit($decision['invalidation'], $flatAfter)) {
                $reasons[] = 'invalidation';
            }
            foreach ($decision['assumptions'] as $assumption) {
                foreach ($changed as $key) {
                    if (self::mentions($assumption, $key)) {
                        $reasons[] = 'assumption:' . $key;
                        break;
                    }
                }
            }
            if ($reasons !== []) {
                $hit[$decision['seq']] = [
                    'seq' => $decision['seq'],
                    'point' => $decision['point'],
                    'reasons' => array_values(array_unique($reasons)),
                ];
            }
        }

        do {
            $grew = false;
            foreach ($active as $decision) {
                $seq = $decision['seq'];
                if (isset($hit[$seq])) {
                    continue;
                }
                foreach ($decision['grounds'] as $ground) {
                    if (preg_match('/^decision:(\d+)$/', $ground, $matches) === 1 && isset($hit[(int) $matches[1]])) {
                        $hit[$seq] = [
                            'seq' => $seq,
                            'point' => $decision['point'],
                            'reasons' => ['depends:' . $matches[1]],
                        ];
                        $grew = true;
                        break;
                    }
                }
            }
        } while ($grew);

        ksort($hit);
        $revisions = [];
        foreach (array_values($hit) as $entry) {
            $revisions[] = $entry + ['changed' => $changed];
        }

        return [
            'format' => self::FORMAT,
            'status' => 'REVIEW_PLAN_CANDIDATE_ONLY',
            'changed' => $changed,
            'changed_count' => count($changed),
            'revisions' => $revisions,
            'revision_count' => count($revisions),
            'active_decision_count' => count($active),
            'project' => $project,
            'decision_mutation_performed' => false,
            'journal_written' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param list<array<string,mixed>> $conditions
     * @param array<string,mixed> $params
     */
    private function revisit(array $conditions, array $params): bool
    {
        foreach ($conditions as $condition) {
            $param = $condition['param'];
            if (!array_key_exists($param, $params)) {
                continue;
            }
            $now = $params[$param];
            $was = $condition['value'];
            $numeric = is_numeric($now) && is_numeric($was);
            $a = $numeric ? (float) $now : (string) $now;
            $b = $numeric ? (float) $was : (string) $was;
            $hit = match ($condition['op']) {
                '>' => $a > $b,
                '>=' => $a >= $b,
                '<' => $a < $b,
                '<=' => $a <= $b,
                '==' => $a === $b,
                '!=' => $a !== $b,
                default => false,
            };
            if ($hit) {
                return true;
            }
        }
        return false;
    }

    private static function mentions(string $text, string $param): bool
    {
        $short = (string) preg_replace('/^.*\./', '', $param);
        foreach (array_unique([$param, $short]) as $candidate) {
            if ($candidate !== '' && preg_match('/(^|[^\p{L}\p{N}_.])' . preg_quote($candidate, '/') . '($|[^\p{L}\p{N}_])/u', $text) === 1) {
                return true;
            }
        }
        return false;
    }

    /**
     * @param mixed $value
     * @return list<string>
     */
    private function validateScalarList(mixed $value, string $field, int $seq): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('Decision ' . $field . ' must be a list for seq ' . $seq . '.');
        }
        $out = [];
        foreach ($value as $item) {
            if (!is_scalar($item)) {
                throw new InvalidArgumentException('Decision ' . $field . ' items must be scalar for seq ' . $seq . '.');
            }
            $out[] = (string) $item;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array{param:string,op:string,value:mixed}>
     */
    private function validateConditions(mixed $value, int $seq): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('Decision invalidation must be a list for seq ' . $seq . '.');
        }
        $out = [];
        foreach ($value as $index => $condition) {
            if (!is_array($condition)) {
                throw new InvalidArgumentException('Invalidation condition at index ' . $index . ' must be an array for seq ' . $seq . '.');
            }
            $param = $condition['param'] ?? null;
            $op = $condition['op'] ?? null;
            if (!is_string($param) || trim($param) === '' || !is_string($op)) {
                throw new InvalidArgumentException('Invalidation condition requires non-empty param and op for seq ' . $seq . '.');
            }
            if (!in_array($op, ['>', '>=', '<', '<=', '==', '!='], true)) {
                throw new InvalidArgumentException('Unsupported invalidation operator: ' . $op . ' for seq ' . $seq . '.');
            }
            $threshold = $condition['value'] ?? null;
            if ($threshold !== null && !is_scalar($threshold)) {
                throw new InvalidArgumentException('Invalidation value must be scalar or null for seq ' . $seq . '.');
            }
            $out[] = ['param' => $param, 'op' => $op, 'value' => $threshold];
        }
        return $out;
    }
}
