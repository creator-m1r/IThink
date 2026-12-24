<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Brain\Brainstem\CognitiveResultBatchReconciler;
use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;
use IThink\AgiPhp\Brain\Brainstem\UnifiedWorkingState;

function al643Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-643: ' . $message);
    }
}

$state = new UnifiedWorkingState('system:al643');
$state->startCycle(4, ['goal' => 'reconcile', 'goal_id' => 'goal:al643'], [], ['input' => 'fixture']);
$invocationVersion = $state->version();
$output = ['answer' => 'candidate'];
$proposals = [['record_id' => 'al643-candidate-0001']];
$outputHash = UnifiedCanonical::sha256($output);
$proposalHash = UnifiedCanonical::sha256($proposals);
$state->appendProcedureResult([
    'procedure_id' => 'fixture.reconcile', 'state_version_before' => $invocationVersion,
    'output' => $output, 'output_sha256' => $outputHash,
    'memory_proposals' => $proposals, 'memory_proposals_sha256' => $proposalHash,
]);
$batchId = 'cognitive-result-batch-' . str_repeat('a', 40);
al643Check($state->annotateProcedureResult('fixture.reconcile', $invocationVersion, $outputHash, [
    'memory_batch_id' => $batchId, 'memory_commit_status' => 'COMPLETED',
    'memory_imported_count' => 1, 'memory_proposals_sha256' => $proposalHash,
]), 'exact invocation tuple annotates one admitted result');
$checkpoint = $state->snapshot();
$envelope = [
    'format' => 'cognitive-result-batch/1', 'runtime_id' => 'system:al643', 'cycle' => 4,
    'goal_id' => 'goal:al643', 'procedure_id' => 'fixture.reconcile',
    'output_sha256' => $outputHash,
    'result' => ['output' => $output, 'memory_proposals' => $proposals],
];
$journal = [
    'batch_id' => $batchId, 'journal_status' => 'COMMITTED', 'current_version' => 2,
    'envelope' => $envelope, 'envelope_sha256' => UnifiedCanonical::sha256($envelope),
    'receipt' => ['status' => 'COMPLETED', 'imported_count' => 1],
];
$reconciler = new CognitiveResultBatchReconciler();
$consistent = $reconciler->inspect($checkpoint, [$journal]);
al643Check($consistent['status'] === 'CONSISTENT', 'matching committed receipt and checkpoint annotation reconcile');

$replayedCheckpoint = $checkpoint;
$replayedCheckpoint['procedure_results'][0]['memory_commit_status'] = 'UNCHANGED';
$replayedPayload = $replayedCheckpoint;
unset($replayedPayload['state_sha256']);
$replayedCheckpoint['state_sha256'] = UnifiedCanonical::sha256($replayedPayload);
al643Check($reconciler->inspect($replayedCheckpoint, [$journal])['status'] === 'CONSISTENT',
    'idempotent commit replay status UNCHANGED agrees with original durable COMPLETED receipt');

al643Check($consistent['mutation_performed'] === false && $consistent['replay_performed'] === false
    && $consistent['authorization_granted'] === false, 'inspection has no mutation, replay or authorization capability');

$prepared = $journal;
$prepared['journal_status'] = 'PREPARED';
$prepared['receipt'] = null;
al643Check($reconciler->inspect($checkpoint, [$prepared])['status'] === 'OWNER_REVIEW_REQUIRED',
    'prepared batch is surfaced for owner review without replay');

$unreferenced = $journal;
$unreferenced['batch_id'] = 'cognitive-result-batch-' . str_repeat('b', 40);
al643Check($reconciler->inspect($checkpoint, [$unreferenced])['status'] === 'OWNER_REVIEW_REQUIRED',
    'current-cycle journal without checkpoint reference is reported');

$mismatch = $journal;
$mismatch['envelope']['output_sha256'] = str_repeat('0', 64);
$mismatch['envelope_sha256'] = UnifiedCanonical::sha256($mismatch['envelope']);
al643Check($reconciler->inspect($checkpoint, [$mismatch])['status'] === 'BLOCKING_DISCREPANCY',
    'matching journal digest cannot conceal output identity mismatch');

$historic = $journal;
$historic['envelope']['cycle'] = 3;
$historic['envelope_sha256'] = UnifiedCanonical::sha256($historic['envelope']);
al643Check($reconciler->inspect($checkpoint, [$historic])['status'] === 'BLOCKING_DISCREPANCY',
    'checkpoint reference to a journal outside its cycle is reported missing');

$corruptCheckpoint = $checkpoint;
$corruptCheckpoint['state_version']++;
al643Check($reconciler->inspect($corruptCheckpoint, [$journal])['status'] === 'INVALID_CHECKPOINT',
    'checkpoint hash mismatch blocks reconciliation');

$duplicate = $reconciler->inspect($checkpoint, [$journal, $journal]);
al643Check($duplicate['status'] === 'BLOCKING_DISCREPANCY',
    'duplicate batch identity is a blocking journal ambiguity');

$missing = $reconciler->inspect($checkpoint, []);
al643Check($missing['status'] === 'BLOCKING_DISCREPANCY', 'checkpoint reference without journal is blocking');

$noMemoryCheckpoint = $checkpoint;
$noMemoryCheckpoint['procedure_results'][0]['memory_batch_id'] = null;
$noMemoryCheckpoint['procedure_results'][0]['memory_commit_status'] = 'NOT_PERSISTED_NO_MEMORY';
$noMemoryPayload = $noMemoryCheckpoint;
unset($noMemoryPayload['state_sha256']);
$noMemoryCheckpoint['state_sha256'] = UnifiedCanonical::sha256($noMemoryPayload);
$noMemoryReport = $reconciler->inspect($noMemoryCheckpoint, []);
al643Check($noMemoryReport['status'] === 'OWNER_REVIEW_REQUIRED'
    && $noMemoryReport['findings'][0]['code'] === 'PROPOSALS_NOT_JOURNALED_NO_MEMORY',
    'non-empty proposals without a memory repository remain visible as an explicit review finding');

$quarantinedCheckpoint = $checkpoint;
$quarantinedCheckpoint['procedure_results'][0]['memory_batch_id'] = null;
$quarantinedCheckpoint['procedure_results'][0]['status'] = 'STALE_CONTEXT_REJECTED';
$quarantinedCheckpoint['procedure_results'][0]['memory_commit_status'] = 'NOT_ATTEMPTED';
$quarantinedPayload = $quarantinedCheckpoint;
unset($quarantinedPayload['state_sha256']);
$quarantinedCheckpoint['state_sha256'] = UnifiedCanonical::sha256($quarantinedPayload);
al643Check($reconciler->inspect($quarantinedCheckpoint, [])['status'] === 'CONSISTENT',
    'intentionally quarantined proposals are not misclassified as missing journal writes');



$proposalMismatch = $checkpoint;
$proposalMismatch['procedure_results'][0]['memory_proposals_sha256'] = str_repeat('f', 64);
$proposalPayload = $proposalMismatch;
unset($proposalPayload['state_sha256']);
$proposalMismatch['state_sha256'] = UnifiedCanonical::sha256($proposalPayload);
al643Check($reconciler->inspect($proposalMismatch, [$journal])['status'] === 'BLOCKING_DISCREPANCY',
    'proposal digest mismatch is detected independently of checkpoint integrity');

$receiptMismatch = $journal;
$receiptMismatch['receipt']['imported_count'] = 2;
al643Check($reconciler->inspect($checkpoint, [$receiptMismatch])['status'] === 'BLOCKING_DISCREPANCY',
    'durable receipt and checkpoint imported count must agree');

$checkpointBeforeInspect = serialize($checkpoint);
$journalBeforeInspect = serialize($journal);
$reconciler->inspect($checkpoint, [$journal]);
al643Check(serialize($checkpoint) === $checkpointBeforeInspect && serialize($journal) === $journalBeforeInspect,
    'read-only inspection leaves caller-owned checkpoint and journal values unchanged');

$repeatAnnotationRejected = false;
try {
    $state->annotateProcedureResult('fixture.reconcile', $invocationVersion, $outputHash, [
        'memory_commit_status' => 'COMPLETED',
    ]);
} catch (InvalidArgumentException) {
    $repeatAnnotationRejected = true;
}
al643Check($repeatAnnotationRejected, 'repeated annotation cannot overwrite an existing outcome');



$mutationRejected = false;
try {
    $state->annotateProcedureResult('fixture.reconcile', $invocationVersion, $outputHash, ['arbitrary' => 'mutation']);
} catch (InvalidArgumentException) {
    $mutationRejected = true;
}
al643Check($mutationRejected, 'result annotation rejects fields outside its explicit metadata allowlist');

echo "AL-643 cognitive result batch reconciliation: PASS (18 assertions)\n";
