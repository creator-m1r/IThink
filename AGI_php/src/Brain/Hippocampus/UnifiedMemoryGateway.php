<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Hippocampus;

use IThink\AgiPhp\Brain\Brainstem\InternalResult;
use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;
use IThink\AgiPhp\Brain\Brainstem\UnifiedWorkingState;
use IThink\AgiPhp\Brain\Brainstem\WorkingStateCheckpointHistoryVerifier;
use IThink\AgiPhp\Brain\Brainstem\WorkingStateRecoveryPlanAdvisor;
use IThink\AgiPhp\Brain\Brainstem\WorkingStateRecoveryImpactAnalyzer;
use IThink\AgiPhp\Brain\Brainstem\WorkingStateDependencyInventoryBuilder;

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\DependencyInventoryProviderCoordinator;
use IThink\AgiPhp\Memory\MemoryRepositoryDependencyInventoryProvider;
use IThink\AgiPhp\Memory\KnowledgeDependencyRepository;
use IThink\AgiPhp\Memory\KnowledgeDependencyRepositoryInventoryProvider;
use IThink\AgiPhp\Brain\Thalamus\ProcedureRegistry;
use IThink\AgiPhp\Memory\GoalStackInventoryProvider;
use IThink\AgiPhp\Memory\ProcedureRegistryInventoryProvider;
use IThink\AgiPhp\GoalStack;
use IThink\AgiPhp\CausalWorldModel;
use IThink\AgiPhp\ExecutionTraceRecorder;
use IThink\AgiPhp\Memory\CausalTraceInventoryProvider;
use IThink\AgiPhp\Memory\ExternalEffectLedger;
use IThink\AgiPhp\Memory\ExternalEffectLedgerInventoryProvider;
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

    public function __construct(
        private readonly ?MemoryRepository $memory,
        private readonly ?KnowledgeDependencyRepository $knowledgeDependencies = null,
        private readonly ?ProcedureRegistry $procedureRegistry = null,
        private readonly ?GoalStack $goalStack = null,
        private readonly ?CausalWorldModel $causalWorldModel = null,
        private readonly array $executionTraces = [],
        private readonly ?ExternalEffectLedger $externalEffectLedger = null
    )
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
        return $this->memory->transaction(
            fn (MemoryTransactionContext $transaction): array => $this->commitProposalList($result->memoryProposals, $actor, $transaction)
        );
    }

    /** @param array<string,mixed> $envelope @return array<string,mixed> */
    public function prepareResultBatch(string $batchId, array $envelope, string $actor = self::ACTOR): array
    {
        if ($this->memory === null) {
            return ['status' => 'NOT_PERSISTED_NO_MEMORY', 'batch_id' => $batchId];
        }
        if (preg_match('/^cognitive-result-batch-[a-f0-9]{40}$/D', $batchId) !== 1) {
            throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_ID_INVALID');
        }
        $proposals = $envelope['result']['memory_proposals'] ?? null;
        if (($envelope['format'] ?? null) !== 'cognitive-result-batch/1'
            || !is_array($envelope['result'] ?? null)
            || !is_array($proposals) || !array_is_list($proposals)
            || !is_string($envelope['runtime_id'] ?? null)
            || !is_int($envelope['cycle'] ?? null)
            || !is_string($envelope['goal_id'] ?? null)
            || !is_string($envelope['procedure_id'] ?? null)) {
            throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_ENVELOPE_INVALID');
        }
        $envelopeHash = UnifiedCanonical::sha256($envelope);
        return $this->memory->transaction(function (MemoryTransactionContext $transaction) use ($batchId, $envelope, $envelopeHash, $actor): array {
            $existing = $transaction->getCurrentRecord($batchId);
            if ($existing !== null) {
                if (($existing['record_type'] ?? null) !== 'cognitive_result_batch_journal'
                    || !is_array($existing['content'] ?? null)
                    || !hash_equals((string) ($existing['content']['envelope_sha256'] ?? ''), $envelopeHash)) {
                    throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_ID_COLLISION');
                }
                return ['status' => ($existing['content']['journal_status'] ?? null) === 'COMMITTED' ? 'COMMITTED' : 'UNCHANGED',
                    'batch_id' => $batchId, 'version_no' => (int) $existing['current_version'], 'envelope_sha256' => $envelopeHash];
            }
            $transaction->storeRecord([
                'record_id' => $batchId, 'namespace' => self::NAMESPACE,
                'namespace_description' => self::NAMESPACE_DESCRIPTION,
                'record_type' => 'cognitive_result_batch_journal', 'logical_key' => $batchId,
                'title' => 'Cognitive result batch recovery journal', 'status' => 'journal',
                'created_by' => $actor, 'change_reason' => 'cognitive_result_batch_prepared',
                'content' => [
                    'format' => 'cognitive-result-batch-journal/1', 'batch_id' => $batchId,
                    'journal_status' => 'PREPARED', 'envelope' => $envelope,
                    'envelope_sha256' => $envelopeHash, 'prepared_at' => gmdate('Y-m-d\\TH:i:s\\Z'),
                    'attempt_failures' => [], 'receipt' => null,
                ],
            ]);
            return ['status' => 'PREPARED', 'batch_id' => $batchId, 'envelope_sha256' => $envelopeHash];
        });
    }

    /** @return array<string,mixed> */
    public function commitPreparedResultBatch(string $batchId, string $actor = self::ACTOR): array
    {
        if ($this->memory === null) {
            return ['status' => 'NOT_PERSISTED_NO_MEMORY', 'batch_id' => $batchId];
        }
        return $this->memory->transaction(function (MemoryTransactionContext $transaction) use ($batchId, $actor): array {
            $journal = $transaction->getCurrentRecord($batchId);
            if ($journal === null || ($journal['record_type'] ?? null) !== 'cognitive_result_batch_journal'
                || !is_array($journal['content'] ?? null)) {
                throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_NOT_FOUND');
            }
            $content = $journal['content'];
            if (($content['format'] ?? null) !== 'cognitive-result-batch-journal/1'
                || ($content['batch_id'] ?? null) !== $batchId
                || !is_array($content['envelope'] ?? null)
                || !hash_equals((string) ($content['envelope_sha256'] ?? ''), UnifiedCanonical::sha256($content['envelope']))) {
                throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_JOURNAL_INTEGRITY_FAILURE');
            }
            if (($content['journal_status'] ?? null) === 'COMMITTED') {
                if (!is_array($content['receipt'] ?? null)) {
                    throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_RECEIPT_MISSING');
                }
                $receipt = $content['receipt'];
                $receipt['status'] = 'UNCHANGED';
                $receipt['batch_id'] = $batchId;
                return $receipt;
            }
            if (($content['journal_status'] ?? null) !== 'PREPARED') {
                throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_STATE_NOT_COMMITTABLE');
            }
            $data = $content['envelope']['result'];
            $result = new InternalResult(
                status: (string) ($data['status'] ?? ''), summary: (string) ($data['summary'] ?? ''),
                output: is_array($data['output'] ?? null) ? $data['output'] : [],
                memoryProposals: is_array($data['memory_proposals'] ?? null) ? $data['memory_proposals'] : [],
                evidenceRefs: is_array($data['evidence_refs'] ?? null) ? $data['evidence_refs'] : [],
                limitations: is_array($data['limitations'] ?? null) ? $data['limitations'] : [],
                verificationStatus: (string) ($data['verification_status'] ?? 'NOT_VERIFIED'),
                warnings: is_array($data['warnings'] ?? null) ? $data['warnings'] : []
            );
            $receipt = $this->commitProposalList($result->memoryProposals, $actor, $transaction);
            $receipt['batch_id'] = $batchId;
            $receipt['envelope_sha256'] = $content['envelope_sha256'];
            $content['journal_status'] = 'COMMITTED';
            $content['committed_at'] = gmdate('Y-m-d\\TH:i:s\\Z');
            $content['receipt'] = $receipt;
            $transaction->compareAndSwapRecord($batchId, (int) $journal['current_version'], $content,
                'cognitive_result_batch_committed', $actor, 'journal');
            return $receipt;
        });
    }

    /** @return array<string,mixed> */
    public function recordResultBatchFailure(string $batchId, string $errorClass, string $errorMessage, string $actor = self::ACTOR): array
    {
        if ($this->memory === null) {
            return ['status' => 'NOT_RECORDED_NO_MEMORY'];
        }
        return $this->memory->transaction(function (MemoryTransactionContext $transaction) use ($batchId, $errorClass, $errorMessage, $actor): array {
            $journal = $transaction->getCurrentRecord($batchId);
            if ($journal === null || ($journal['record_type'] ?? null) !== 'cognitive_result_batch_journal'
                || !is_array($journal['content'] ?? null)) {
                throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_NOT_FOUND');
            }
            $content = $journal['content'];
            if (($content['format'] ?? null) !== 'cognitive-result-batch-journal/1'
                || !is_array($content['envelope'] ?? null)
                || !hash_equals((string) ($content['envelope_sha256'] ?? ''), UnifiedCanonical::sha256($content['envelope']))) {
                throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_JOURNAL_INTEGRITY_FAILURE');
            }
            if (($content['journal_status'] ?? null) !== 'PREPARED') {
                return ['status' => (string) ($content['journal_status'] ?? 'UNKNOWN'), 'batch_id' => $batchId];
            }
            $failures = is_array($content['attempt_failures'] ?? null) ? $content['attempt_failures'] : [];
            $failures[] = ['occurred_at' => gmdate('Y-m-d\\TH:i:s\\Z'),
                'error_class' => substr($errorClass, 0, 240), 'error_message' => substr($errorMessage, 0, 2000)];
            $content['attempt_failures'] = array_slice($failures, -20);
            $transaction->compareAndSwapRecord($batchId, (int) $journal['current_version'], $content,
                'cognitive_result_batch_attempt_failed', $actor, 'journal');
            return ['status' => 'PREPARED_WITH_FAILURE', 'batch_id' => $batchId, 'failure_count' => count($content['attempt_failures'])];
        });
    }

    /** Owner-visible journal enumeration; read-only and never replays. @return list<array<string,mixed>> */
    public function listResultBatchJournals(int $limit = 100): array
    {
        if ($this->memory === null) {
            return [];
        }
        if ($limit < 1 || $limit > 500) {
            throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_LIST_LIMIT_INVALID');
        }
        $versions = $this->memory->listRecordVersionsByType('cognitive_result_batch_journal', self::NAMESPACE, 1000);
        $ids = array_values(array_unique(array_column($versions, 'record_id')));
        $journals = [];
        foreach ($ids as $id) {
            $record = $this->memory->getRecord((string) $id);
            if ($record === null || !is_array($record['content'] ?? null)) {
                continue;
            }
            $content = $record['content'];
            if (($content['format'] ?? null) !== 'cognitive-result-batch-journal/1'
                || !is_array($content['envelope'] ?? null)
                || !hash_equals((string) ($content['envelope_sha256'] ?? ''), UnifiedCanonical::sha256($content['envelope']))) {
                throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_JOURNAL_INTEGRITY_FAILURE');
            }
            $journals[] = [
                'batch_id' => (string) $id,
                'journal_status' => (string) ($content['journal_status'] ?? 'UNKNOWN'),
                'current_version' => (int) $record['current_version'],
                'envelope_sha256' => (string) $content['envelope_sha256'],
                'envelope' => $content['envelope'],
                'attempt_failures' => $content['attempt_failures'] ?? [],
                'receipt' => $content['receipt'] ?? null,
            ];
            if (count($journals) >= $limit) {
                break;
            }
        }
        return $journals;
    }

    /** Pending-only projection; scans independently of committed-result count and never replays. @return list<array<string,mixed>> */
    public function listPreparedResultBatches(int $limit = 100): array
    {
        if ($this->memory === null) {
            return [];
        }
        if ($limit < 1 || $limit > 500) {
            throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_LIST_LIMIT_INVALID');
        }
        $versions = $this->memory->listRecordVersionsByType('cognitive_result_batch_journal', self::NAMESPACE, 10000);
        $ids = array_values(array_unique(array_column($versions, 'record_id')));
        $pending = [];
        foreach ($ids as $id) {
            $record = $this->memory->getRecord((string) $id);
            if ($record === null || !is_array($record['content'] ?? null)
                || ($record['content']['journal_status'] ?? null) !== 'PREPARED') {
                continue;
            }
            $content = $record['content'];
            if (($content['format'] ?? null) !== 'cognitive-result-batch-journal/1'
                || !is_array($content['envelope'] ?? null)
                || !hash_equals((string) ($content['envelope_sha256'] ?? ''), UnifiedCanonical::sha256($content['envelope']))) {
                throw new InvalidArgumentException('COGNITIVE_RESULT_BATCH_JOURNAL_INTEGRITY_FAILURE');
            }
            $pending[] = [
                'batch_id' => (string) $id,
                'journal_status' => 'PREPARED',
                'current_version' => (int) $record['current_version'],
                'envelope_sha256' => (string) $content['envelope_sha256'],
                'envelope' => $content['envelope'],
                'attempt_failures' => $content['attempt_failures'] ?? [],
                'receipt' => null,
            ];
            if (count($pending) >= $limit) {
                break;
            }
        }
        return $pending;
    }

    /** @param list<array<string,mixed>> $proposals @return array<string,mixed> */
    private function commitProposalList(array $proposals, string $actor, MemoryTransactionContext $transaction): array
    {
        $summary = ['status' => 'NO_PROPOSALS', 'proposals_total' => count($proposals),
            'imported_count' => 0, 'unchanged_count' => 0, 'conflicted_count' => 0,
            'not_persisted_count' => 0, 'items' => []];
        foreach ($proposals as $index => $proposal) {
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
     * Verify the immutable revision history of the canonical Working State record.
     *
     * Reads exact record versions only. A bounded suffix is explicitly reported
     * as incomplete; this method never restores, repairs or selects a checkpoint.
     *
     * @return array<string,mixed>
     */
    /**
     * Collect only receipts from installed providers; missing domains stay explicit.
     */
    public function collectWorkingStateDependencyReceipts(int $sourceRevisionNo, int $limit = 10000): array
    {
        $providers = [];
        if ($this->memory !== null) {
            $providers[] = new MemoryRepositoryDependencyInventoryProvider($this->memory);
        }
        if ($this->knowledgeDependencies !== null) {
            $providers[] = new KnowledgeDependencyRepositoryInventoryProvider($this->knowledgeDependencies);
        }
        if ($this->procedureRegistry !== null) {
            $providers[] = new ProcedureRegistryInventoryProvider($this->procedureRegistry);
        }
        if ($this->goalStack !== null) {
            $providers[] = new GoalStackInventoryProvider($this->goalStack);
        }
        if ($this->causalWorldModel !== null || $this->executionTraces !== []) {
            $providers[] = new CausalTraceInventoryProvider($this->causalWorldModel, $this->executionTraces);
        }
        if ($this->externalEffectLedger !== null) {
            $providers[] = new ExternalEffectLedgerInventoryProvider($this->externalEffectLedger);
        }
        return (new DependencyInventoryProviderCoordinator($providers))->collect($sourceRevisionNo, $limit);
    }

    public function inspectWorkingStateCheckpointHistory(string $systemId, int $maxVersions = 10000): array
    {
        if (trim($systemId) === '' || $maxVersions < 1 || $maxVersions > 10000) {
            throw new InvalidArgumentException('WORKING_STATE_HISTORY_INSPECTION_ARGUMENT_INVALID');
        }
        if ($this->memory === null) {
            return [
                'format' => 'working-state-checkpoint-history-report/1',
                'status' => 'MEMORY_UNAVAILABLE',
                'system_id' => $systemId,
                'coverage_complete' => false,
                'verified_revision_count' => 0,
                'findings' => [['code' => 'MEMORY_UNAVAILABLE', 'severity' => 'REVIEW']],
                'mutation_performed' => false,
                'restore_performed' => false,
                'recovery_point_selected' => false,
                'authorization_granted' => false,
            ];
        }

        $recordId = 'unified-working-state-' . substr(hash('sha256', $systemId), 0, 40);
        $current = $this->memory->getRecord($recordId);
        if ($current === null) {
            return [
                'format' => 'working-state-checkpoint-history-report/1',
                'status' => 'CHECKPOINT_HISTORY_NOT_FOUND',
                'system_id' => $systemId,
                'record_id' => $recordId,
                'coverage_complete' => false,
                'verified_revision_count' => 0,
                'findings' => [['code' => 'CHECKPOINT_HISTORY_NOT_FOUND', 'severity' => 'REVIEW']],
                'mutation_performed' => false,
                'restore_performed' => false,
                'recovery_point_selected' => false,
                'authorization_granted' => false,
            ];
        }

        $currentVersion = (int) ($current['current_version'] ?? 0);
        if ($currentVersion < 1) {
            throw new InvalidArgumentException('WORKING_STATE_HISTORY_CURRENT_VERSION_INVALID');
        }
        $firstVersion = max(1, $currentVersion - $maxVersions + 1);
        $revisions = [];
        for ($version = $firstVersion; $version <= $currentVersion; $version++) {
            $record = $this->memory->getRecord($recordId, $version);
            if ($record === null || !is_array($record['content'] ?? null)) {
                $revisions[] = [
                    'version_no' => $version,
                    'content_hash' => '',
                    'content' => [],
                ];
                continue;
            }
            $revisions[] = [
                'version_no' => $version,
                'content_hash' => (string) ($record['content_hash'] ?? ''),
                'content' => $record['content'],
            ];
        }

        $coverageComplete = $firstVersion === 1 && count($revisions) === $currentVersion;
        $report = (new WorkingStateCheckpointHistoryVerifier())
            ->inspect($revisions, $currentVersion, $coverageComplete);
        $report['record_id'] = $recordId;
        $report['coverage_start_version'] = $firstVersion;
        $report['coverage_end_version'] = $currentVersion;
        $report['max_versions'] = $maxVersions;
        return $report;
    }

    /**
     * Restore the latest working-state checkpoint for one identity.
     *
     * @return array<string,mixed>|null
     */
    /**
     * Assess rollback candidates from the exact immutable history evidence.
     * This method is advisory only and never restores or selects a checkpoint.
     *
     * @param array<string,mixed> $policy
     * @return array<string,mixed>
     */
    public function assessWorkingStateRecoveryCandidates(
        string $systemId,
        int $maxVersions = 10000,
        array $policy = []
    ): array {
        $history = $this->inspectWorkingStateCheckpointHistory($systemId, $maxVersions);
        return (new WorkingStateRecoveryPlanAdvisor())
            ->assess($history, $systemId, $policy);
    }

    /**
     * Assess the dependency impact of one explicitly named recovery candidate.
     * The candidate is evaluated hypothetically; this method never restores it.
     *
     * @param array<string,mixed> $dependencyInventory Trusted, read-only dependency inventory.
     * @param array<string,mixed> $policy Recovery candidate policy.
     * @return array<string,mixed>
     */
    /**
     * Build a checkpoint-bound dependency inventory from Working State metadata
     * and independently enumerated subsystem receipts. Read-only.
     *
     * @param list<array<string,mixed>> $domainReceipts
     * @return array<string,mixed>
     */
    public function buildWorkingStateDependencyInventory(
        string $systemId,
        array $domainReceipts,
        int $maxVersions = 10000,
        array $policy = []
    ): array {
        $assessment = $this->assessWorkingStateRecoveryCandidates($systemId, $maxVersions, $policy);
        if (!in_array($assessment['status'] ?? null, ['CANDIDATES_READY_FOR_OWNER_REVIEW', 'OWNER_REVIEW_REQUIRED'], true)) {
            return [
                'format' => WorkingStateDependencyInventoryBuilder::FORMAT,
                'system_id' => $systemId,
                'coverage_complete' => false,
                'findings' => [['code' => 'RECOVERY_CANDIDATE_ASSESSMENT_NOT_ACCEPTABLE', 'severity' => 'BLOCKING']],
                'mutation_performed' => false,
            ];
        }
        $current = $assessment['current_checkpoint'] ?? null;
        if (!is_array($current) || !is_int($current['revision_no'] ?? null)) {
            return [
                'format' => WorkingStateDependencyInventoryBuilder::FORMAT,
                'system_id' => $systemId,
                'coverage_complete' => false,
                'findings' => [['code' => 'CURRENT_CHECKPOINT_UNAVAILABLE', 'severity' => 'BLOCKING']],
                'mutation_performed' => false,
            ];
        }
        $checkpoint = $this->loadWorkingStateCheckpoint($systemId);
        if (!is_array($checkpoint)) {
            return [
                'format' => WorkingStateDependencyInventoryBuilder::FORMAT,
                'system_id' => $systemId,
                'coverage_complete' => false,
                'current_checkpoint_revision_no' => $current['revision_no'],
                'findings' => [['code' => 'WORKING_STATE_CHECKPOINT_UNAVAILABLE', 'severity' => 'BLOCKING']],
                'mutation_performed' => false,
            ];
        }
        if (($checkpoint['state_sha256'] ?? null) !== ($current['state_sha256'] ?? null)) {
            return [
                'format' => WorkingStateDependencyInventoryBuilder::FORMAT,
                'system_id' => $systemId,
                'coverage_complete' => false,
                'current_checkpoint_revision_no' => $current['revision_no'],
                'findings' => [['code' => 'WORKING_STATE_CHECKPOINT_CHANGED_DURING_INVENTORY', 'severity' => 'BLOCKING']],
                'mutation_performed' => false,
            ];
        }
        return (new WorkingStateDependencyInventoryBuilder())->build(
            $checkpoint,
            $current['revision_no'],
            $domainReceipts
        );
    }

    public function assessWorkingStateRecoveryImpact(
        string $systemId,
        int $candidateRevisionNo,
        array $dependencyInventory,
        int $maxVersions = 10000,
        array $policy = []
    ): array {
        if ($candidateRevisionNo < 1) {
            throw new InvalidArgumentException('WORKING_STATE_RECOVERY_CANDIDATE_REVISION_INVALID');
        }
        $assessment = $this->assessWorkingStateRecoveryCandidates($systemId, $maxVersions, $policy);
        return (new WorkingStateRecoveryImpactAnalyzer())->analyze(
            $assessment,
            $dependencyInventory,
            $candidateRevisionNo
        );
    }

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
