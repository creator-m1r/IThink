<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

/**
 * Structured semantic memory adapter. SQL mode is append-versioned; a rule
 * remains a candidate until an explicit verification-based promotion.
 */
final class StructuredStore
{
    /** @var list<array<string,mixed>> */
    private array $rules = [];
    private ?MemoryRepository $repository;

    public function __construct(?MemoryRepository $repository = null)
    {
        $this->repository = $repository;
    }

    public function addRule(array $rule): void
    {
        $entry = $rule + ['status' => 'candidate'];
        if ($this->repository !== null) {
            $id = 'rule-' . bin2hex(random_bytes(12));
            $this->repository->storeRecord([
                'record_id' => $id,
                'namespace' => 'semantic_memory',
                'record_type' => 'rule',
                'logical_key' => $id,
                'title' => (string) ($entry['rule'] ?? $id),
                'content' => $entry,
                'status' => (string) ($entry['status'] ?? 'candidate'),
                'created_by' => 'cognitive_engine',
                'change_reason' => 'lesson_candidate_from_cognitive_cycle',
            ]);
            return;
        }
        $this->rules[] = $entry;
    }

    public function find(string $rule): ?array
    {
        if ($this->repository !== null) {
            foreach ($this->repository->listRecords('rule') as $record) {
                if (($record['content']['rule'] ?? '') === $rule) {
                    return array_merge($record['content'], ['record_id' => $record['record_id'], 'status' => $record['lifecycle_status']]);
                }
            }
            return null;
        }
        foreach ($this->rules as $r) {
            if (($r['rule'] ?? '') === $rule) {
                return $r;
            }
        }
        return null;
    }

    public function activate(string $rule): void
    {
        if ($this->repository !== null) {
            $record = null;
            foreach ($this->repository->listRecords('rule') as $candidate) {
                if (($candidate['content']['rule'] ?? '') === $rule) {
                    $record = $candidate;
                    break;
                }
            }
            if ($record !== null && $record['lifecycle_status'] !== 'active') {
                $content = $record['content'];
                $content['status'] = 'active';
                $this->repository->reviseRecord($record['record_id'], $content, 'rule_promoted_after_external_verification', 'human_or_verifier', 'active');
            }
            return;
        }
        foreach ($this->rules as &$r) {
            if (($r['rule'] ?? '') === $rule) {
                $r['status'] = 'active';
                break;
            }
        }
        unset($r);
    }

    public function all(): array
    {
        if ($this->repository !== null) {
            return array_map(static fn (array $r): array => array_merge($r['content'], ['record_id' => $r['record_id'], 'status' => $r['lifecycle_status']]), $this->repository->listRecords('rule'));
        }
        return $this->rules;
    }

    public function candidates(): array
    {
        if ($this->repository !== null) {
            return array_map(static fn (array $r): array => $r['content'] + ['record_id' => $r['record_id'], 'status' => $r['lifecycle_status']], $this->repository->listRecords('rule', 'candidate'));
        }
        return array_values(array_filter($this->rules, static fn (array $r): bool => ($r['status'] ?? '') === 'candidate'));
    }

    public function active(): array
    {
        if ($this->repository !== null) {
            return array_map(static fn (array $r): array => $r['content'] + ['record_id' => $r['record_id'], 'status' => $r['lifecycle_status']], $this->repository->listRecords('rule', 'active'));
        }
        return array_values(array_filter($this->rules, static fn (array $r): bool => ($r['status'] ?? '') === 'active'));
    }
}
