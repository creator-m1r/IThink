<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

use InvalidArgumentException;

/**
 * The single versioned Working State of the unified cognitive system.
 *
 * It stores references and typed summaries, never a second copy of long-term
 * memory. Every mutation increments state_version and every checkpoint carries
 * a deterministic SHA-256 and the previous checkpoint hash.
 */
final class UnifiedWorkingState
{
    public const FORMAT = 'unified-working-state/1';

    private string $systemId;
    private int $version = 0;
    private int $cycle = 0;
    private ?string $previousHash = null;

    /** @var array<string,mixed> */
    private array $current = [];

    public function __construct(string $systemId)
    {
        if (trim($systemId) === '') {
            throw new InvalidArgumentException('Unified working state requires a system_id.');
        }
        $this->systemId = $systemId;
        $this->resetCurrent();
    }

    /** @param array<string,mixed> $snapshot */
    public static function fromSnapshot(array $snapshot, string $systemId): self
    {
        if (($snapshot['format'] ?? null) !== self::FORMAT) {
            throw new InvalidArgumentException('Unsupported unified working state format.');
        }
        if (($snapshot['system_id'] ?? null) !== $systemId) {
            throw new InvalidArgumentException('Working state checkpoint belongs to a different system identity.');
        }
        $state = new self($systemId);
        $state->version = (int) ($snapshot['state_version'] ?? 0);
        $state->cycle = (int) ($snapshot['cycle'] ?? 0);
        $state->previousHash = is_string($snapshot['previous_state_sha256'] ?? null)
            ? $snapshot['previous_state_sha256']
            : null;
        foreach (array_keys($state->current) as $field) {
            if (array_key_exists($field, $snapshot) && is_array($snapshot[$field])) {
                $state->current[$field] = $snapshot[$field];
            }
        }
        return $state;
    }

    public function systemId(): string
    {
        return $this->systemId;
    }

    public function version(): int
    {
        return $this->version;
    }

    public function cycle(): int
    {
        return $this->cycle;
    }

    public function goalId(): ?string
    {
        $goalId = $this->current['goal_record']['goal_id'] ?? null;
        return is_string($goalId) && trim($goalId) !== '' ? $goalId : null;
    }

    /**
     * Start a new cycle of the same identity. Per-cycle items are reset, while
     * long-term memory remains in the shared memory gateway.
     *
     * @param array<string,mixed> $goalRecord
     * @param array<string,mixed> $goalStack
     * @param array<string,mixed> $input
     */
    public function startCycle(int $cycle, array $goalRecord, array $goalStack, array $input): void
    {
        if ($cycle < 1 || $cycle <= $this->cycle) {
            throw new InvalidArgumentException('Cycle number must increase monotonically.');
        }
        $this->cycle = $cycle;
        $this->resetCurrent();
        $this->current['goal_record'] = $goalRecord;
        $this->current['goal_stack'] = $goalStack;
        $this->current['input'] = $input;
        $this->version++;
    }

    /**
     * @param list<string> $activeIds
     * @param list<string> $deferredIds
     * @param array<string,mixed> $attentionDetails
     */
    public function setAttention(array $activeIds, array $deferredIds, array $attentionDetails): void
    {
        $this->current['attention'] = [
            'active_ids' => $activeIds,
            'deferred_ids' => $deferredIds,
            'details' => $attentionDetails,
        ];
        $this->version++;
    }

    /** @param array<string,mixed> $record */
    public function appendProcedureResult(array $record): void
    {
        $this->current['procedure_results'][] = $record;
        $this->version++;
    }

    /**
     * Append an integrated procedure result only if the canonical state still
     * has the exact version that was admitted for this invocation.
     *
     * The comparison and append are one mutation boundary inside this
     * WorkingState owner. A mismatch performs no write and no version change.
     *
     * @param array<string,mixed> $record
     */
    public function appendProcedureResultIfVersion(array $record, int $expectedVersion): bool
    {
        if ($expectedVersion < 0 || $this->version !== $expectedVersion) {
            return false;
        }

        $this->current['procedure_results'][] = $record;
        $this->version++;
        return true;
    }

    /**
     * Attach durable memory-batch outcome metadata to the already admitted
     * procedure result. The result is located by its immutable invocation
     * tuple; ambiguous or missing matches are rejected rather than guessed.
     *
     * @param array<string,mixed> $annotations
     */
    public function annotateProcedureResult(
        string $procedureId,
        int $invocationStateVersion,
        string $outputSha256,
        array $annotations
    ): bool {
        if (trim($procedureId) === '' || $invocationStateVersion < 0
            || preg_match('/^[a-f0-9]{64}$/D', $outputSha256) !== 1) {
            throw new InvalidArgumentException('PROCEDURE_RESULT_ANNOTATION_IDENTITY_INVALID');
        }
        $allowed = ['memory_batch_id', 'memory_commit_status', 'memory_imported_count', 'memory_proposals_sha256'];
        foreach (array_keys($annotations) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('PROCEDURE_RESULT_ANNOTATION_FIELD_NOT_ALLOWED:' . (string) $key);
            }
        }
        if (isset($annotations['memory_batch_id'])
            && (!is_string($annotations['memory_batch_id'])
                || preg_match('/^cognitive-result-batch-[a-f0-9]{40}$/D', $annotations['memory_batch_id']) !== 1)) {
            throw new InvalidArgumentException('PROCEDURE_RESULT_ANNOTATION_BATCH_ID_INVALID');
        }
        if (isset($annotations['memory_commit_status']) && !is_string($annotations['memory_commit_status'])) {
            throw new InvalidArgumentException('PROCEDURE_RESULT_ANNOTATION_STATUS_INVALID');
        }
        if (isset($annotations['memory_imported_count'])
            && (!is_int($annotations['memory_imported_count']) || $annotations['memory_imported_count'] < 0)) {
            throw new InvalidArgumentException('PROCEDURE_RESULT_ANNOTATION_COUNT_INVALID');
        }
        if (isset($annotations['memory_proposals_sha256'])
            && (!is_string($annotations['memory_proposals_sha256'])
                || preg_match('/^[a-f0-9]{64}$/D', $annotations['memory_proposals_sha256']) !== 1)) {
            throw new InvalidArgumentException('PROCEDURE_RESULT_ANNOTATION_PROPOSAL_HASH_INVALID');
        }

        $matches = [];
        foreach ($this->current['procedure_results'] as $index => $record) {
            if (($record['procedure_id'] ?? null) === $procedureId
                && ($record['state_version_before'] ?? null) === $invocationStateVersion
                && ($record['output_sha256'] ?? null) === $outputSha256) {
                $matches[] = $index;
            }
        }
        if (count($matches) !== 1) {
            return false;
        }
        $index = $matches[0];
        foreach ($annotations as $key => $value) {
            if (array_key_exists($key, $this->current['procedure_results'][$index])) {
                throw new InvalidArgumentException('PROCEDURE_RESULT_ANNOTATION_ALREADY_SET:' . $key);
            }
            $this->current['procedure_results'][$index][$key] = $value;
        }
        $this->version++;
        $this->current['procedure_results'][$index]['state_version_after'] = $this->version;
        return true;
    }

    /** @param array<string,mixed> $candidate */
    public function appendKnowledgeCandidate(array $candidate): void
    {
        $this->current['knowledge_candidates'][] = $candidate;
        $this->version++;
    }

    /** @param array<string,mixed> $ref */
    public function addMemoryRef(array $ref): void
    {
        $this->current['memory_refs'][] = $ref;
        $this->version++;
    }

    public function addOpenQuestion(string $id, string $question, string $reason = ''): void
    {
        $this->current['open_questions'][] = [
            'id' => $id,
            'question' => $question,
            'reason' => $reason,
            'status' => 'OPEN',
        ];
        $this->version++;
    }

    /** @param array<string,mixed> $conflict */
    public function addConflict(array $conflict): void
    {
        $this->current['conflicts'][] = $conflict;
        $this->version++;
    }

    public function addLimitation(string $limitation): void
    {
        if (trim($limitation) === '') {
            return;
        }
        if (!in_array($limitation, $this->current['limitations'], true)) {
            $this->current['limitations'][] = $limitation;
            $this->version++;
        }
    }

    /** @param array<string,mixed> $event */
    public function addTrace(array $event): void
    {
        $this->current['trace'][] = $event;
        $this->version++;
    }

    /** @param array<string,mixed> $metadata */
    public function setMetadata(array $metadata): void
    {
        $this->current['metadata'] = $metadata;
        $this->version++;
    }

    public function markCheckpointed(string $snapshotHash): void
    {
        $this->previousHash = $snapshotHash;
    }

    /** @return array<string,mixed> */
    public function snapshot(): array
    {
        $payload = $this->payload();
        $payload['state_sha256'] = UnifiedCanonical::sha256($payload);
        return $payload;
    }

    public function stateHash(): string
    {
        return UnifiedCanonical::sha256($this->payload());
    }

    /** @return array<string,mixed> */
    private function payload(): array
    {
        return [
            'format' => self::FORMAT,
            'system_id' => $this->systemId,
            'state_version' => $this->version,
            'cycle' => $this->cycle,
            'previous_state_sha256' => $this->previousHash,
            'goal_record' => $this->current['goal_record'],
            'goal_stack' => $this->current['goal_stack'],
            'attention' => $this->current['attention'],
            'input' => $this->current['input'],
            'procedure_results' => $this->current['procedure_results'],
            'knowledge_candidates' => $this->current['knowledge_candidates'],
            'trace' => $this->current['trace'],
            'open_questions' => $this->current['open_questions'],
            'conflicts' => $this->current['conflicts'],
            'memory_refs' => $this->current['memory_refs'],
            'limitations' => $this->current['limitations'],
            'metadata' => $this->current['metadata'],
        ];
    }

    private function resetCurrent(): void
    {
        $this->current = [
            'goal_record' => [],
            'goal_stack' => [],
            'attention' => [],
            'input' => [],
            'procedure_results' => [],
            'knowledge_candidates' => [],
            'open_questions' => [],
            'conflicts' => [],
            'memory_refs' => [],
            'trace' => [],
            'limitations' => [],
            'metadata' => [],
        ];
    }
}
