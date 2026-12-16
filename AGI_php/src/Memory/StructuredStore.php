<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

/**
 * Structured / Semantic Store (14): slow, generalizing, compressed, robust
 * to interference. Stores extracted rules / structured knowledge with source
 * and boundary (Scope), verified only after independent check.
 *
 * Normative source: 14_COMPLEMENTARY_MEMORY_AND_LEARNING.md
 * - A rule enters only as a candidate (lesson candidate) until verified on
 *   its boundaries; it is never merged with an unrelated rule without
 *   checking Scope of each side (01 Scope primitive).
 */
final class StructuredStore
{
    /** @var list<array<string,mixed>> rules */
    private array $rules = [];

    /** @param array{rule:string,conditions:string} $rule */
    public function addRule(array $rule): void
    {
        $entry = $rule + ['status' => 'candidate'];
        $this->rules[] = $entry;
    }

    /** Find a rule by exact text (no fuzzy search). */
    public function find(string $rule): ?array
    {
        foreach ($this->rules as $r) {
            if (($r['rule'] ?? '') === $rule) {
                return $r;
            }
        }
        return null;
    }

    /** Promote a rule to active after verification (caller records the check). */
    public function activate(string $rule): void
    {
        foreach ($this->rules as &$r) {
            if (($r['rule'] ?? '') === $rule) {
                $r['status'] = 'active';
                break;
            }
        }
        unset($r);
    }

    /** @return list<array<string,mixed>> */
    public function all(): array
    {
        return $this->rules;
    }

    /** Rules with status candidate (lesson candidates, not yet verified). */
    public function candidates(): array
    {
        return array_values(array_filter($this->rules, static fn (array $r): bool => ($r['status'] ?? '') === 'candidate'));
    }

    /** @return list<array<string,mixed>> */
    public function active(): array
    {
        return array_values(array_filter($this->rules, static fn (array $r): bool => ($r['status'] ?? '') === 'active'));
    }
}