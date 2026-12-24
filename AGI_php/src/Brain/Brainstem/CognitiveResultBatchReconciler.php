<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

use InvalidArgumentException;

/** Read-only comparison of one checkpoint with durable result-batch journals. */
final class CognitiveResultBatchReconciler
{
    /** @param list<array<string,mixed>> $journals @return array<string,mixed> */
    public function inspect(array $checkpoint, array $journals): array
    {
        $checkpointHash = $checkpoint['state_sha256'] ?? null;
        $payload = $checkpoint;
        unset($payload['state_sha256']);
        if (($checkpoint['format'] ?? null) !== UnifiedWorkingState::FORMAT
            || !is_string($checkpoint['system_id'] ?? null)
            || !is_int($checkpoint['state_version'] ?? null)
            || !is_int($checkpoint['cycle'] ?? null)
            || !is_array($checkpoint['procedure_results'] ?? null)
            || !is_string($checkpointHash)
            || preg_match('/^[a-f0-9]{64}$/D', $checkpointHash) !== 1
            || !hash_equals($checkpointHash, UnifiedCanonical::sha256($payload))) {
            return [
                'format' => 'cognitive-result-batch-reconciliation/1',
                'status' => 'INVALID_CHECKPOINT',
                'checkpoint_identity' => null,
                'journal_count' => count($journals),
                'in_scope_journal_count' => 0,
                'findings' => [['code' => 'CHECKPOINT_INVALID_OR_HASH_MISMATCH', 'severity' => 'BLOCKING']],
                'mutation_performed' => false,
                'replay_performed' => false,
                'authorization_granted' => false,
            ];
        }

        $systemId = $checkpoint['system_id'];
        $cycle = $checkpoint['cycle'];
        $findings = [];
        $journalById = [];
        $inScope = [];
        foreach ($journals as $index => $journal) {
            if (!is_array($journal) || !is_string($journal['batch_id'] ?? null)
                || !is_string($journal['journal_status'] ?? null)
                || !is_int($journal['current_version'] ?? null)
                || !is_array($journal['envelope'] ?? null)
                || !is_string($journal['envelope_sha256'] ?? null)
                || !hash_equals($journal['envelope_sha256'], UnifiedCanonical::sha256($journal['envelope']))) {
                $findings[] = ['code' => 'JOURNAL_ENTRY_INVALID', 'severity' => 'BLOCKING', 'journal_index' => $index];
                continue;
            }
            $batchId = $journal['batch_id'];
            if (isset($journalById[$batchId])) {
                $findings[] = ['code' => 'DUPLICATE_JOURNAL_BATCH_ID', 'severity' => 'BLOCKING', 'batch_id' => $batchId];
                continue;
            }
            $journalById[$batchId] = $journal;
            $envelope = $journal['envelope'];
            if (($envelope['runtime_id'] ?? null) !== $systemId || ($envelope['cycle'] ?? null) !== $cycle) {
                continue;
            }
            $inScope[$batchId] = $journal;
        }

        $checkpointBatchIds = [];
        foreach ($checkpoint['procedure_results'] as $index => $record) {
            if (!is_array($record)) {
                $findings[] = ['code' => 'CHECKPOINT_PROCEDURE_RESULT_INVALID', 'severity' => 'BLOCKING', 'result_index' => $index];
                continue;
            }
            $batchId = $record['memory_batch_id'] ?? null;
            if ($batchId === null) {
                if (($record['memory_proposals_count'] ?? 0) > 0
                    && !(($record['status'] ?? null) === 'STALE_CONTEXT_REJECTED'
                        && ($record['memory_commit_status'] ?? null) === 'NOT_ATTEMPTED')) {
                    $unpersistedStatus = $record['memory_commit_status'] ?? null;
                    $findings[] = [
                        'code' => $unpersistedStatus === 'NOT_PERSISTED_NO_MEMORY'
                            ? 'PROPOSALS_NOT_JOURNALED_NO_MEMORY'
                            : 'PROPOSAL_BATCH_ID_MISSING',
                        'severity' => 'REVIEW',
                        'result_index' => $index,
                    ];
                }
                continue;
            }
            if (!is_string($batchId) || !isset($inScope[$batchId])) {
                $findings[] = ['code' => 'CHECKPOINT_BATCH_JOURNAL_MISSING', 'severity' => 'BLOCKING',
                    'result_index' => $index, 'batch_id' => is_string($batchId) ? $batchId : null];
                continue;
            }
            if (isset($checkpointBatchIds[$batchId])) {
                $findings[] = ['code' => 'CHECKPOINT_BATCH_REFERENCE_DUPLICATED', 'severity' => 'BLOCKING', 'batch_id' => $batchId];
                continue;
            }
            $checkpointBatchIds[$batchId] = true;
            $journal = $inScope[$batchId];
            $envelope = $journal['envelope'];
            $result = $envelope['result'] ?? null;
            if (!is_array($result)
                || ($envelope['procedure_id'] ?? null) !== ($record['procedure_id'] ?? null)
                || !is_string($record['output_sha256'] ?? null)
                || !hash_equals((string) ($envelope['output_sha256'] ?? ''), $record['output_sha256'])
                || !is_string($record['memory_proposals_sha256'] ?? null)
                || !hash_equals(UnifiedCanonical::sha256($result['memory_proposals'] ?? []), $record['memory_proposals_sha256'])
                || !hash_equals(UnifiedCanonical::sha256($result['output'] ?? []), $record['output_sha256'])) {
                $findings[] = ['code' => 'BATCH_CHECKPOINT_IDENTITY_MISMATCH', 'severity' => 'BLOCKING', 'batch_id' => $batchId];
                continue;
            }
            if (($journal['journal_status'] ?? null) === 'PREPARED') {
                $findings[] = ['code' => 'PREPARED_BATCH_REQUIRES_OWNER_REVIEW', 'severity' => 'REVIEW', 'batch_id' => $batchId];
            } elseif (($journal['journal_status'] ?? null) !== 'COMMITTED') {
                $findings[] = ['code' => 'BATCH_JOURNAL_STATE_UNKNOWN', 'severity' => 'BLOCKING', 'batch_id' => $batchId];
            } else {
                $receipt = $journal['receipt'] ?? null;
                $checkpointCommitStatus = $record['memory_commit_status'] ?? null;
                $receiptStatus = $receipt['status'] ?? null;
                $statusMatches = $checkpointCommitStatus === $receiptStatus
                    || ($checkpointCommitStatus === 'UNCHANGED' && $receiptStatus === 'COMPLETED');
                if (!is_array($receipt)
                    || !$statusMatches
                    || ($record['memory_imported_count'] ?? null) !== ($receipt['imported_count'] ?? null)) {
                    $findings[] = ['code' => 'COMMITTED_RECEIPT_CHECKPOINT_OUTCOME_MISMATCH', 'severity' => 'BLOCKING', 'batch_id' => $batchId];
                }
            }
        }

        foreach ($inScope as $batchId => $journal) {
            if (!isset($checkpointBatchIds[$batchId])) {
                $findings[] = ['code' => ($journal['journal_status'] ?? null) === 'PREPARED'
                    ? 'UNREFERENCED_PREPARED_BATCH' : 'UNREFERENCED_CURRENT_CYCLE_BATCH',
                    'severity' => 'REVIEW', 'batch_id' => $batchId];
            }
        }

        usort($findings, static fn (array $a, array $b): int =>
            [$a['code'], $a['batch_id'] ?? '', $a['result_index'] ?? -1]
            <=> [$b['code'], $b['batch_id'] ?? '', $b['result_index'] ?? -1]
        );
        $blocking = count(array_filter($findings, static fn (array $f): bool => $f['severity'] === 'BLOCKING'));
        $review = count(array_filter($findings, static fn (array $f): bool => $f['severity'] === 'REVIEW'));
        return [
            'format' => 'cognitive-result-batch-reconciliation/1',
            'status' => $blocking > 0 ? 'BLOCKING_DISCREPANCY' : ($review > 0 ? 'OWNER_REVIEW_REQUIRED' : 'CONSISTENT'),
            'checkpoint_identity' => ['system_id' => $systemId, 'cycle' => $cycle, 'state_version' => $checkpoint['state_version'], 'state_sha256' => $checkpointHash],
            'journal_count' => count($journals),
            'in_scope_journal_count' => count($inScope),
            'checkpoint_batch_reference_count' => count($checkpointBatchIds),
            'blocking_finding_count' => $blocking,
            'review_finding_count' => $review,
            'findings' => $findings,
            'mutation_performed' => false,
            'replay_performed' => false,
            'authorization_granted' => false,
        ];
    }
}
