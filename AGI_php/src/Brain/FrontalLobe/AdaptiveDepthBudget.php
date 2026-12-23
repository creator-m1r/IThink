<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Resolves a named cognitive depth level into bounded resource budgets supplied
 * as explicit data. Value 0 means "no explicit restriction"; an unknown level
 * falls back to the declared default level without guessing budgets.
 */
final class AdaptiveDepthBudget
{
    public const FORMAT = 'ithink-adaptive-depth-budget/1';

    /**
     * @param array<string,array<string,int>> $budgets level => budget key => non-negative integer
     * @param list<string> $levels
     * @return array<string,mixed>
     */
    public function resolve(
        string $level,
        array $budgets,
        array $levels = ['fast', 'normal', 'deep', 'max'],
        string $defaultLevel = 'normal'
    ): array {
        if ($levels === [] || !array_is_list($levels)) {
            throw new InvalidArgumentException('levels must be a non-empty list.');
        }
        $known = [];
        foreach ($levels as $candidate) {
            if (!is_string($candidate) || trim($candidate) === '') {
                throw new InvalidArgumentException('Every depth level must be a non-empty string.');
            }
            if (isset($known[$candidate])) {
                throw new InvalidArgumentException('Duplicate depth level: ' . $candidate);
            }
            $known[$candidate] = true;
        }
        if (!isset($known[$defaultLevel])) {
            throw new InvalidArgumentException('Default depth level must be declared in levels: ' . $defaultLevel);
        }
        foreach ($budgets as $budgetLevel => $budgetMap) {
            if (!is_string($budgetLevel) || !isset($known[$budgetLevel])) {
                throw new InvalidArgumentException('Budget refers to an undeclared depth level: ' . (string) $budgetLevel);
            }
            if (!is_array($budgetMap)) {
                throw new InvalidArgumentException('Budget map must be an array for level: ' . $budgetLevel);
            }
            foreach ($budgetMap as $key => $value) {
                if (!is_string($key) || trim($key) === '') {
                    throw new InvalidArgumentException('Budget key must be non-empty for level: ' . $budgetLevel);
                }
                if (!is_int($value) || $value < 0) {
                    throw new InvalidArgumentException('Budget value must be a non-negative integer: ' . $budgetLevel . '.' . $key);
                }
            }
        }

        $resolvedLevel = isset($known[$level]) ? $level : $defaultLevel;
        if (!array_key_exists($resolvedLevel, $budgets)) {
            throw new InvalidArgumentException('Missing explicit budget data for resolved level: ' . $resolvedLevel);
        }
        $resolved = [];
        $keys = array_keys($budgets[$resolvedLevel]);
        sort($keys, SORT_STRING);
        foreach ($keys as $key) {
            $raw = $budgets[$resolvedLevel][$key];
            $resolved[$key] = [
                'raw' => $raw,
                'unlimited' => $raw === 0,
                'effective' => $raw === 0 ? null : $raw,
            ];
        }

        return [
            'format' => self::FORMAT,
            'requested_level' => $level,
            'resolved_level' => $resolvedLevel,
            'fallback_applied' => $level !== $resolvedLevel,
            'default_level' => $defaultLevel,
            'levels' => array_values($levels),
            'budget_keys' => $keys,
            'budgets' => $resolved,
            'interpretation' => '0 means no explicit restriction; effective=null represents an unbounded budget.',
            'resource_authorization_granted' => false,
        ];
    }
}
