<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Hippocampus;

use IThink\AgiPhp\Brain\Brainstem\InternalResult;
use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;
use IThink\AgiPhp\Brain\Brainstem\UnifiedWorkingState;

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\MemoryTransactionContext;
use InvalidArgumentException;

/**
 * Controlled access to the single logical long-term memory.
 *
 * Internal procedures never write memory directly. They return candidate memory
 * proposals; this gateway validates them, stores only quarantined candidate
 * records in one namespace and records checkpoints/episodes for the same
 * cognitive system. Existing content is never overwritten.
 */
final class UnifiedMemoryGateway
{
    public const NAMESPACE = 'unified_memory';
    public const NAMESPACE_DESCRIPTION = 'Single logical long-term memory of the unified cognitive system.';
    public const ACTOR = 'unified_runtime';

    public function __construct(private readonly ?MemoryRepository $memory)
    {
    }

    public function hasMemory(): bool
    {
        return $this->memory !== null;
    }

    /**
     * Commit candidate memory proposals returned by internal procedures.
     *
     * @return array<string,mixed>
     */
    public function commitProposals(InternalResult $result, string $actor = self::ACTOR): array
    {
        $summary = [
            'status' => 'NO_PROPOSALS',
            'proposals_total' => count($result->memoryProposals),
            'imported_count' => 0,
            'unchanged_count' => 0,
            'conflicted_count' => 0,
            'not_persisted_count' => 0,
            'items' => [],
        ];
        if ($result->memoryProposals === []) {
            return $summary;
        }
        if ($this->memory === null) {
            $summary['status'] = 'NOT_PERSISTED_NO_MEMORY';
            $summary['not_persisted_count'] = count($result->memoryProposals);
            foreach ($result->memoryProposals as $index => $proposal) {
                $summary['items'][] = [
                    'index' => $index,
                    'status' => 'NOT_PERSISTED_NO_MEMORY',
                    'record_type' => is_array($proposal) ? (string) ($proposal['record_type'] ?? '') : '',
                    'logical_key' => is_array($proposal) ? (string) ($proposal['logical_key'] ?? '') : '',
                ];
            }
            return $summary;
        }

        // One InternalResult is one proposal batch. Nested repository writes
        // use savepoints under this root transaction; any thrown validation or
        // persistence error rolls back every earlier proposal in this batch.
        return $this->memory->transaction(function (MemoryTransactionContext $transaction) use ($result, $actor): array {
            $summary = [
                'status' => 'NO_PROPOSALS',
                'proposals_total' => count($result->memoryProposals),
                'imported_count' => 0,
                'unchanged_count' => 0,
                'conflicted_count' => 0,
                'not_persisted_count' => 0,
                'items' => [],
            ];

            foreach ($result->memoryProposals as $index => $proposal) {
                $item = $this->commitProposal($proposal, $actor, $transaction);
                $item['index'] = $index;
                $summary['items'][] = $item;
                if ($item['status'] === 'IMPORTED_AS_CANDIDATE') {
                    $summary['imported_count']++;
                } elseif ($item['status'] === 'UNCHANGED') {
                    $summary['unchanged_count']++;
                } elseif ($item['status'] === 'CONFLICTED') {
                    $summary['conflicted_count']++;
                } else {
                    $summary['not_persisted_count']++;
                }
            }

            $summary['status'] = $summary['conflicted_count'] > 0 ? 'COMPLETED_WITH_CONFLICTS' : 'COMPLETED';
            return $summary;
        });
    }

    /**
     * @param array<string,mixed> $proposal
     * @return array<string,mixed>
     */
    private function commitProposal(array $proposal, string $actor, MemoryTransactionContext $transaction): array
    {
        foreach (['record_type', 'logical_key', 'title', 'content'] as $field) {
            if (!array_key_exists($field, $proposal)) {
                throw new InvalidArgumentException('Memory proposal missing required field: ' . $field);
            }
        }
        if (!is_string($proposal['record_type']) || trim($proposal['record_type']) === ''
            || !is_string($proposal['logical_key']) || trim($proposal['logical_key']) === ''
            || !is_string($proposal['title']) || trim($proposal['title']) === '') {
            throw new InvalidArgumentException('Memory proposal identity fields must be non-empty strings.');
        }
        if (!is_array($proposal['content'])) {
            throw new InvalidArgumentException('Memory proposal content must be an array.');
        }
        if (($proposal['status'] ?? 'candidate') !== 'candidate') {
            throw new InvalidArgumentException('Unified memory proposals must remain candidates.');
        }
        if (($proposal['review_required'] ?? true) !== true) {
            throw new InvalidArgumentException('Unified memory proposals must require review.');
        }
        if (isset($proposal['content']['execution_status']) && $proposal['content']['execution_status'] !== 'NOT_EXECUTABLE') {
            throw new InvalidArgumentException('Unified memory proposal content must remain NOT_EXECUTABLE.');
        }
        if (isset($proposal['content']['admission_status'])
            && in_array($proposal['content']['admission_status'], ['ACTIVE', 'VERIFIED', 'CONFIRMED', 'EXECUTABLE', 'AUTHORIZED'], true)) {
            throw new InvalidArgumentException('Unified memory proposal cannot claim verified or active admission status.');
        }
        if (isset($proposal['record_id'])) {
            if (!is_string($proposal['record_id']) || preg_match('/^[a-zA-Z0-9._:-]{8,120}$/D', $proposal['record_id']) !== 1) {
                throw new InvalidArgumentException('Memory proposal record_id is invalid.');
            }
            $recordId = $proposal['record_id'];
        } else {
            $recordId = 'unified-' . substr(UnifiedCanonical::sha256([
                'record_type' => $proposal['record_type'],
                'logical_key' => $proposal['logical_key'],
            ]), 0, 40);
        }

        $content = $proposal['content'];
        $existing = $transaction->getCurrentRecord($recordId);
        if ($existing !== null) {
            $expectedHash = hash('sha256', MemoryRepository::encodeCanonical($content));
            if (($existing['content_hash'] ?? null) === $expectedHash) {
                return [
                    'status' => 'UNCHANGED',
                    'record_id' => $recordId,
                    'record_type' => $proposal['record_type'],
                    'logical_key' => $proposal['logical_key'],
                    'namespace' => self::NAMESPACE,
                ];
            }
            return [
                'status' => 'CONFLICTED',
                'record_id' => $recordId,
                'record_type' => $proposal['record_type'],
                'logical_key' => $proposal['logical_key'],
                'namespace' => self::NAMESPACE,
                'reason' => 'existing_record_content_differs',
            ];
        }

        $source = $proposal['source'] ?? null;
        $sourceId = null;
        if ($source !== null) {
            if (!is_array($source)) {
                throw new InvalidArgumentException('Memory proposal source must be an array.');
            }
            foreach (['source_type', 'title'] as $field) {
                if (!isset($source[$field]) || !is_string($source[$field]) || trim($source[$field]) === '') {
                    throw new InvalidArgumentException('Memory proposal source requires: ' . $field);
                }
            }
            $sourceId = isset($source['source_id']) && is_string($source['source_id']) && trim($source['source_id']) !== ''
                ? $source['source_id']
                : 'source-' . substr(UnifiedCanonical::sha256($source), 0, 40);
            if (!$transaction->hasSource($sourceId)) {
                $source['source_id'] = $sourceId;
                $transaction->addSource($source);
            }
        }

        $evidence = $proposal['evidence'] ?? null;
        if ($evidence !== null) {
            if (!is_array($evidence)) {
                throw new InvalidArgumentException('Memory proposal evidence must be an array.');
            }
            if ($sourceId === null) {
                throw new InvalidArgumentException('Memory proposal evidence requires a source descriptor.');
            }
            foreach (['evidence_type'] as $field) {
                if (!isset($evidence[$field]) || !is_string($evidence[$field]) || trim($evidence[$field]) === '') {
                    throw new InvalidArgumentException('Memory proposal evidence requires: ' . $field);
                }
            }
            if (!isset($evidence['evidence_id']) || !is_string($evidence['evidence_id']) || trim($evidence['evidence_id']) === '') {
                $evidence['evidence_id'] = 'evidence-' . substr(UnifiedCanonical::sha256([
                    'record_id' => $recordId,
                    'evidence' => $evidence,
                ]), 0, 40);
            }
        }

        $record = [
            'record_id' => $recordId,
            'namespace' => self::NAMESPACE,
            'namespace_description' => self::NAMESPACE_DESCRIPTION,
            'record_type' => $proposal['record_type'],
            'logical_key' => $proposal['logical_key'],
            'title' => self::truncateTitle($proposal['title']),
            'status' => 'candidate',
            'created_by' => $actor,
            'change_reason' => 'unified_runtime_candidate_proposal',
            'content' => $content,
        ];
        $transaction->storeRecord($record);
        if ($sourceId !== null) {
            $transaction->linkSource($recordId, $sourceId, 'origin');
        }
        if ($evidence !== null && $sourceId !== null) {
            $transaction->addEvidence([
                'evidence_id' => $evidence['evidence_id'],
                'record_id' => $recordId,
                'source_id' => $sourceId,
                'evidence_type' => $evidence['evidence_type'],
                'excerpt' => (string) ($evidence['excerpt'] ?? ''),
                'locator' => (string) ($evidence['locator'] ?? ''),
                'assessment_status' => (string) ($evidence['assessment_status'] ?? 'unassessed'),
                'metadata' => is_array($evidence['metadata'] ?? null) ? $evidence['metadata'] : [],
            ]);
        }
        return [
            'status' => 'IMPORTED_AS_CANDIDATE',
            'record_id' => $recordId,
            'record_type' => $proposal['record_type'],
            'logical_key' => $proposal['logical_key'],
            'source_id' => $sourceId,
            'namespace' => self::NAMESPACE,
        ];
    }

    /**
     * Append one immutable version of the unified working-state checkpoint.
     *
     * @return array<string,mixed>
     */
    public function persistWorkingState(UnifiedWorkingState $state, string $actor = self::ACTOR): array
    {
        $snapshot = $state->snapshot();
        if ($this->memory === null) {
            return ['status' => 'NOT_PERSISTED_NO_MEMORY', 'state_sha256' => $snapshot['state_sha256']];
        }
        $recordId = 'unified-working-state-' . substr(hash('sha256', $state->systemId()), 0, 40);
        $existing = $this->memory->getRecord($recordId);
        if ($existing === null) {
            $this->memory->storeRecord([
                'record_id' => $recordId,
                'namespace' => self::NAMESPACE,
                'namespace_description' => self::NAMESPACE_DESCRIPTION,
                'record_type' => 'unified_working_state',
                'logical_key' => $state->systemId(),
                'title' => 'Unified working state checkpoint',
                'status' => 'checkpoint',
                'created_by' => $actor,
                'change_reason' => 'unified_cycle_checkpoint',
                'content' => $snapshot,
            ]);
            $status = 'CREATED';
            $versionNo = 1;
        } else {
            $expectedHash = hash('sha256', MemoryRepository::encodeCanonical($snapshot));
            if (($existing['content_hash'] ?? null) === $expectedHash) {
                $state->markCheckpointed($snapshot['state_sha256']);
                return [
                    'status' => 'UNCHANGED',
                    'record_id' => $recordId,
                    'version_no' => (int) $existing['current_version'],
                    'state_sha256' => $snapshot['state_sha256'],
                ];
            }
            $revised = $this->memory->reviseRecord(
                $recordId,
                $snapshot,
                'unified_cycle_checkpoint',
                $actor,
                'checkpoint'
            );
            $status = 'REVISED';
            $versionNo = (int) $revised['current_version'];
        }
        $state->markCheckpointed($snapshot['state_sha256']);
        return [
            'status' => $status,
            'record_id' => $recordId,
            'version_no' => $versionNo,
            'state_sha256' => $snapshot['state_sha256'],
        ];
    }

    /**
     * Record one cycle episode in the same shared long-term memory.
     *
     * @param array<string,mixed> $payload
     * @return array<string,mixed>
     */
    public function recordCycleEpisode(string $episodeId, array $payload, int $cycle): array
    {
        if ($this->memory === null) {
            return ['status' => 'NOT_RECORDED_NO_MEMORY'];
        }
        if ($this->memory->hasEpisode($episodeId)) {
            return ['status' => 'UNCHANGED', 'episode_id' => $episodeId];
        }
        $this->memory->recordEpisode($episodeId, $payload, $cycle, 'candidate');
        return ['status' => 'RECORDED', 'episode_id' => $episodeId];
    }

    /**
     * Restore the latest working-state checkpoint for one identity.
     *
     * @return array<string,mixed>|null
     */
    public function loadWorkingStateCheckpoint(string $systemId): ?array
    {
        if ($this->memory === null) {
            return null;
        }
        $recordId = 'unified-working-state-' . substr(hash('sha256', $systemId), 0, 40);
        $record = $this->memory->getRecord($recordId);
        if ($record === null || !is_array($record['content'] ?? null)) {
            return null;
        }
        return $record['content'];
    }

    private static function truncateTitle(string $title): string
    {
        if (function_exists('mb_substr')) {
            return mb_substr($title, 0, 240, 'UTF-8');
        }
        return substr($title, 0, 240);
    }
}
