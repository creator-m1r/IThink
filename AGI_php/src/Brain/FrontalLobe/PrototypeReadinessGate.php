<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Explicit data gate evaluated before bounded prototype search.
 *
 * The gate checks parent slots, confirmed evidence share, saturation, source
 * diversity and an explicitly supplied unfound list. A ready dossier only
 * permits the caller to continue internal search; it never grants truth,
 * deployment or external action authority.
 */
final class PrototypeReadinessGate
{
    public const FORMAT = 'ithink-prototype-readiness/1';

    private const RULE_DEFAULTS = [
        'min_confirmed_share' => 0.8,
        'max_saturation_new_share' => 0.1,
        'required_source_kinds' => 4,
    ];

    private const CONFIRMED_STATUSES = ['confirmed', 'almost_confirmed', 'verified', 'known'];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function check(array $input): array
    {
        $parents = $input['parents'] ?? null;
        if (!is_array($parents) || !array_is_list($parents)) {
            throw new InvalidArgumentException('parents must be a list.');
        }
        $context = $input['context'] ?? [];
        if (!is_array($context)) {
            throw new InvalidArgumentException('context must be an array.');
        }
        $rules = self::resolveRules($input['rules'] ?? []);

        $declaredSlots = $this->validateStringList($context['required_slots'] ?? [], 'context.required_slots');
        $missing = [];
        $parentsReport = [];
        $confirmed = 0;
        $known = 0;
        $seenParentIds = [];

        foreach ($parents as $index => $parent) {
            if (!is_array($parent)) {
                throw new InvalidArgumentException('Parent at index ' . $index . ' must be an array.');
            }
            $parentId = $parent['id'] ?? null;
            if (!is_string($parentId) || trim($parentId) === '') {
                throw new InvalidArgumentException('Parent at index ' . $index . ' requires non-empty id.');
            }
            if (isset($seenParentIds[$parentId])) {
                throw new InvalidArgumentException('Duplicate parent id: ' . $parentId);
            }
            $seenParentIds[$parentId] = true;

            $facts = $parent['facts'] ?? [];
            if (!is_array($facts) || !array_is_list($facts)) {
                throw new InvalidArgumentException('Parent facts must be a list: ' . $parentId);
            }
            $factFields = [];
            foreach ($facts as $factIndex => $fact) {
                if (!is_array($fact)) {
                    throw new InvalidArgumentException('Fact at index ' . $factIndex . ' must be an array for: ' . $parentId);
                }
                $field = $fact['field'] ?? $fact['rel'] ?? null;
                if (!is_string($field) || trim($field) === '') {
                    throw new InvalidArgumentException('Fact at index ' . $factIndex . ' requires non-empty field or rel for: ' . $parentId);
                }
                $status = $fact['status'] ?? '';
                if (!is_string($status)) {
                    throw new InvalidArgumentException('Fact status must be a string for: ' . $parentId);
                }
                $factFields[$field] = true;
                $known++;
                if (in_array($status, self::CONFIRMED_STATUSES, true)) {
                    $confirmed++;
                }
            }

            $required = $declaredSlots;
            $slots = $parent['slots'] ?? [];
            if (!is_array($slots) || !array_is_list($slots)) {
                throw new InvalidArgumentException('Parent slots must be a list: ' . $parentId);
            }
            foreach ($slots as $slotIndex => $slot) {
                if (is_array($slot)) {
                    $key = $slot['key'] ?? $slot['field'] ?? '';
                } elseif (is_string($slot)) {
                    $key = $slot;
                } else {
                    throw new InvalidArgumentException('Slot at index ' . $slotIndex . ' must be a string or array for: ' . $parentId);
                }
                if (!is_string($key)) {
                    throw new InvalidArgumentException('Slot key must be a string at index ' . $slotIndex . ' for: ' . $parentId);
                }
                if (trim($key) !== '') {
                    $required[] = $key;
                }
            }
            foreach ($facts as $fact) {
                $field = $fact['field'] ?? null;
                if (is_string($field) && $field !== '') {
                    $required[] = $field;
                }
            }
            $required = array_values(array_unique($required));
            $empty = [];
            foreach ($required as $slotKey) {
                if (!isset($factFields[$slotKey])) {
                    $empty[] = $slotKey;
                }
            }
            if ($empty !== []) {
                $missing[] = [
                    'parent' => $parentId,
                    'slots' => array_values(array_unique($empty)),
                    'reason' => 'slot_missing',
                ];
            }
            $parentsReport[] = [
                'parent' => $parentId,
                'facts' => count($facts),
                'missing' => $empty,
            ];
        }

        $share = $known > 0 ? $confirmed / $known : 0.0;
        $sourceKinds = [];
        $rawSourceKinds = $context['source_kinds'] ?? [];
        if (!is_array($rawSourceKinds) || !array_is_list($rawSourceKinds)) {
            throw new InvalidArgumentException('context.source_kinds must be a list.');
        }
        foreach ($rawSourceKinds as $kind) {
            if (!is_scalar($kind)) {
                throw new InvalidArgumentException('context.source_kinds items must be scalar.');
            }
            $value = (string) $kind;
            if ($value !== '' && !in_array($value, $sourceKinds, true)) {
                $sourceKinds[] = $value;
            }
        }
        $newShare = $context['new_share'] ?? 0.0;
        if (!is_int($newShare) && !is_float($newShare)) {
            throw new InvalidArgumentException('context.new_share must be numeric.');
        }
        $unfound = $context['unfound'] ?? [];
        if (!is_array($unfound)) {
            throw new InvalidArgumentException('context.unfound must be an array when present.');
        }
        $unfoundPresent = array_key_exists('unfound', $context);

        $checks = [
            'slots' => $missing === [],
            'evidence' => $share >= $rules['min_confirmed_share'],
            'saturation' => (float) $newShare <= $rules['max_saturation_new_share'],
            'sources' => count($sourceKinds) >= $rules['required_source_kinds'],
            'unfound_list' => $unfoundPresent,
        ];
        $failed = array_keys(array_filter($checks, static fn (bool $ok): bool => !$ok));

        return [
            'format' => self::FORMAT,
            'ready' => $failed === [],
            'checks' => $checks,
            'failed' => $failed,
            'parents' => $parentsReport,
            'evidence' => [
                'confirmed' => $confirmed,
                'known' => $known,
                'share' => round($share, 6),
            ],
            'source_kinds' => $sourceKinds,
            'unfound' => array_values($unfound),
            'rules' => $rules,
            'readiness_gate_only' => true,
            'truth_verified' => false,
            'execution_authorized' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param mixed $value
     * @return array{min_confirmed_share:float,max_saturation_new_share:float,required_source_kinds:int}
     */
    private static function resolveRules(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('rules must be an array.');
        }
        $rules = self::RULE_DEFAULTS;
        foreach ($value as $key => $item) {
            if (!array_key_exists($key, $rules)) {
                throw new InvalidArgumentException('Unknown readiness rule: ' . (string) $key);
            }
            if (!is_int($item) && !is_float($item)) {
                throw new InvalidArgumentException('Readiness rule must be numeric: ' . $key);
            }
            if ($key === 'required_source_kinds') {
                if (!is_int($item) || $item < 0) {
                    throw new InvalidArgumentException('required_source_kinds must be a non-negative integer.');
                }
                $rules[$key] = $item;
            } else {
                if ($item < 0 || $item > 1) {
                    throw new InvalidArgumentException('Readiness share rule must be in 0..1: ' . $key);
                }
                $rules[$key] = (float) $item;
            }
        }
        return $rules;
    }

    /**
     * @param mixed $value
     * @return list<string>
     */
    private function validateStringList(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        $out = [];
        foreach ($value as $index => $item) {
            if (!is_string($item) || trim($item) === '') {
                throw new InvalidArgumentException($field . ' item at index ' . $index . ' must be a non-empty string.');
            }
            if (!in_array($item, $out, true)) {
                $out[] = $item;
            }
        }
        return $out;
    }
}
