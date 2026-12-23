<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\LimbicSystem;

use InvalidArgumentException;

/**
 * Evaluates explicit value rules against explicit facts and returns which
 * values a situation serves or contradicts. Value names, conditions and weights
 * are data supplied by the caller; the evaluator never chooses an action.
 */
final class ValueRuleEvaluator
{
    public const FORMAT = 'ithink-value-rule-evaluation/1';

    /**
     * @param array<string,mixed> $facts
     * @param list<array<string,mixed>> $rules
     * @param list<string> $valueOrder
     * @return array<string,mixed>
     */
    public function evaluate(array $facts, array $rules, array $valueOrder = []): array
    {
        if (!array_is_list($rules)) {
            throw new InvalidArgumentException('rules must be a list.');
        }
        if (!array_is_list($valueOrder)) {
            throw new InvalidArgumentException('valueOrder must be a list.');
        }
        foreach ($valueOrder as $value) {
            if (!is_string($value) || trim($value) === '') {
                throw new InvalidArgumentException('valueOrder entries must be non-empty strings.');
            }
        }
        $orderIndex = array_flip(array_values($valueOrder));
        $sums = [];
        $firstSeen = [];
        $contributions = [];
        $matchedRuleIds = [];
        foreach ($rules as $index => $rule) {
            if (!is_array($rule)) {
                throw new InvalidArgumentException('Rule at index ' . $index . ' must be an array.');
            }
            $ruleId = isset($rule['rule_id']) && is_string($rule['rule_id']) && trim($rule['rule_id']) !== ''
                ? $rule['rule_id']
                : 'rule-' . $index;
            $value = $rule['value'] ?? null;
            if (!is_string($value) || trim($value) === '') {
                throw new InvalidArgumentException('Rule requires non-empty value: ' . $ruleId);
            }
            $weight = $rule['weight'] ?? null;
            if (!is_int($weight)) {
                throw new InvalidArgumentException('Rule weight must be an integer: ' . $ruleId);
            }
            $when = $rule['when'] ?? [];
            if (!is_array($when)) {
                throw new InvalidArgumentException('Rule when must be an array: ' . $ruleId);
            }
            $matched = $this->matchesAll($when, $facts);
            $contributions[] = [
                'rule_id' => $ruleId,
                'value' => $value,
                'weight' => $weight,
                'matched' => $matched,
            ];
            if (!$matched) {
                continue;
            }
            $matchedRuleIds[] = $ruleId;
            if (!isset($firstSeen[$value])) {
                $firstSeen[$value] = $index;
            }
            $sums[$value] = ($sums[$value] ?? 0) + $weight;
        }

        $serves = [];
        $against = [];
        foreach ($sums as $value => $sum) {
            if ($sum > 0) {
                $serves[$value] = $sum;
            } elseif ($sum < 0) {
                $against[$value] = $sum;
            }
        }
        uksort($serves, static function (string $a, string $b) use ($serves, $orderIndex, $firstSeen): int {
            return [
                $serves[$b],
                $orderIndex[$a] ?? PHP_INT_MAX,
                $firstSeen[$a] ?? PHP_INT_MAX,
                $a,
            ] <=> [
                $serves[$a],
                $orderIndex[$b] ?? PHP_INT_MAX,
                $firstSeen[$b] ?? PHP_INT_MAX,
                $b,
            ];
        });
        // Sort against deterministically by most negative weight, then declared/preferred order.
        $againstKeys = array_keys($against);
        usort($againstKeys, static function (string $a, string $b) use ($against, $orderIndex, $firstSeen): int {
            return [
                $against[$a],
                $orderIndex[$a] ?? PHP_INT_MAX,
                $firstSeen[$a] ?? PHP_INT_MAX,
                $a,
            ] <=> [
                $against[$b],
                $orderIndex[$b] ?? PHP_INT_MAX,
                $firstSeen[$b] ?? PHP_INT_MAX,
                $b,
            ];
        });
        $sortedAgainst = [];
        foreach ($againstKeys as $key) {
            $sortedAgainst[$key] = $against[$key];
        }

        return [
            'format' => self::FORMAT,
            'serves' => $serves,
            'against' => $sortedAgainst,
            'top' => $serves === [] ? null : array_key_first($serves),
            'matched_rule_ids' => $matchedRuleIds,
            'contributions' => $contributions,
            'decision_performed' => false,
            'authority_granted' => false,
            'input_mutated' => false,
        ];
    }

    /** @param array<string,mixed> $conditions */
    private function matchesAll(array $conditions, array $facts): bool
    {
        foreach ($conditions as $path => $expected) {
            if (!is_string($path) || trim($path) === '') {
                throw new InvalidArgumentException('Condition path must be a non-empty string.');
            }
            [$exists, $actual] = $this->resolve($path, $facts);
            if (is_array($expected) && isset($expected['op']) && is_string($expected['op'])) {
                if ($expected['op'] === 'exists') {
                    $want = ($expected['value'] ?? true) === true;
                    if ($exists !== $want) {
                        return false;
                    }
                    continue;
                }
                if (!$exists) {
                    return false;
                }
                $operand = $expected['value'] ?? null;
                $ok = match ($expected['op']) {
                    'equals' => $actual === $operand,
                    'not_equals' => $actual !== $operand,
                    'in' => is_array($operand) && in_array($actual, $operand, true),
                    'not_in' => is_array($operand) && !in_array($actual, $operand, true),
                    'gt' => is_numeric($actual) && is_numeric($operand) && (float) $actual > (float) $operand,
                    'gte' => is_numeric($actual) && is_numeric($operand) && (float) $actual >= (float) $operand,
                    'lt' => is_numeric($actual) && is_numeric($operand) && (float) $actual < (float) $operand,
                    'lte' => is_numeric($actual) && is_numeric($operand) && (float) $actual <= (float) $operand,
                    default => throw new InvalidArgumentException('Unsupported value rule operator: ' . $expected['op']),
                };
                if (!$ok) {
                    return false;
                }
                continue;
            }
            if (!$exists || $actual !== $expected) {
                return false;
            }
        }
        return true;
    }

    /** @param array<string,mixed> $facts @return array{0:bool,1:mixed} */
    private function resolve(string $path, array $facts): array
    {
        if (array_key_exists($path, $facts)) {
            return [true, $facts[$path]];
        }
        $current = $facts;
        foreach (explode('.', $path) as $segment) {
            if (!is_array($current) || !array_key_exists($segment, $current)) {
                return [false, null];
            }
            $current = $current[$segment];
        }
        return [true, $current];
    }
}
