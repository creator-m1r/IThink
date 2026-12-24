<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Brain\Hippocampus\UnifiedMemoryGateway;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;
use IThink\AgiPhp\Brain\Brainstem\InternalResult;

function al642Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-642: ' . $message);
    }
}

$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
$memory = new MemoryRepository($pdo);
$gateway = new UnifiedMemoryGateway($memory);

$proposal = [
    'record_id' => 'al642-valid-candidate-0001', 'record_type' => 'fixture_candidate',
    'logical_key' => 'al642-valid', 'title' => 'AL-642 recovery candidate',
    'status' => 'candidate', 'review_required' => true,
    'content' => ['value' => 'source-grounded candidate', 'execution_status' => 'NOT_EXECUTABLE'],
];
$result = new InternalResult(status: InternalResult::STATUS_COMPLETED, summary: 'AL-642 journal fixture.',
    output: ['answer' => 'candidate'], memoryProposals: [$proposal]);
$envelope = [
    'format' => 'cognitive-result-batch/1', 'runtime_id' => 'al642-runtime-fixture',
    'cycle' => 7, 'goal_id' => 'al642-goal-fixture', 'procedure_id' => 'al642.fixture',
    'procedure_version' => '1.0.0', 'invocation_state_version' => 19,
    'output_sha256' => UnifiedCanonical::sha256($result->output), 'result' => $result->toArray(),
];
$batchId = 'cognitive-result-batch-' . substr(hash('sha256', UnifiedCanonical::encode([
    'runtime_id' => $envelope['runtime_id'], 'cycle' => $envelope['cycle'], 'goal_id' => $envelope['goal_id'],
    'procedure_id' => $envelope['procedure_id'], 'procedure_version' => $envelope['procedure_version'],
    'invocation_state_version' => $envelope['invocation_state_version'], 'output_sha256' => $envelope['output_sha256'],
    'memory_proposals_sha256' => UnifiedCanonical::sha256($result->memoryProposals),
])), 0, 40);
$prepared = $gateway->prepareResultBatch($batchId, $envelope);
al642Check($prepared['status'] === 'PREPARED', 'first prepare durably records the immutable result envelope');
$pending = $gateway->listPreparedResultBatches();
al642Check(count($pending) === 1 && $pending[0]['batch_id'] === $batchId, 'prepared batch is discoverable without replay');
al642Check(hash_equals($pending[0]['envelope_sha256'], UnifiedCanonical::sha256($envelope)), 'pending enumeration retains exact envelope digest');
al642Check($gateway->prepareResultBatch($batchId, $envelope)['status'] === 'UNCHANGED', 'repeated prepare is idempotent');
$collisionRejected = false;
try {
    $changed = $envelope;
    $changed['goal_id'] = 'different-goal';
    $gateway->prepareResultBatch($batchId, $changed);
} catch (InvalidArgumentException $error) {
    $collisionRejected = str_contains($error->getMessage(), 'COLLISION');
}
al642Check($collisionRejected, 'same batch identity with changed envelope is rejected');
$receipt = $gateway->commitPreparedResultBatch($batchId);
al642Check($receipt['status'] === 'COMPLETED' && $receipt['imported_count'] === 1, 'candidate and committed receipt are written together');
al642Check($memory->getRecord('al642-valid-candidate-0001') !== null, 'candidate exists after transaction commit');
al642Check($gateway->listPreparedResultBatches() === [], 'committed batch disappears from pending enumeration');
$allJournals = $gateway->listResultBatchJournals();
al642Check(count($allJournals) === 1 && $allJournals[0]['journal_status'] === 'COMMITTED',
    'committed receipt remains discoverable for Working State reconciliation');
al642Check($gateway->commitPreparedResultBatch($batchId)['status'] === 'UNCHANGED', 'repeated commit returns durable receipt without duplicate writes');
al642Check((int) $pdo->query("SELECT COUNT(*) FROM memory_records WHERE record_id='al642-valid-candidate-0001'")->fetchColumn() === 1, 'idempotent commit creates exactly one candidate');

$valid = [
    'record_id' => 'al642-rollback-candidate-0001', 'record_type' => 'fixture_candidate',
    'logical_key' => 'al642-rollback', 'title' => 'Must roll back with failed batch',
    'status' => 'candidate', 'review_required' => true,
    'content' => ['value' => 'rollback', 'execution_status' => 'NOT_EXECUTABLE'],
];
$invalid = ['record_id' => 'al642-invalid-candidate-0001', 'record_type' => 'fixture_candidate',
    'logical_key' => 'al642-invalid', 'content' => ['value' => 'invalid', 'execution_status' => 'NOT_EXECUTABLE']];
$failedResult = new InternalResult(status: InternalResult::STATUS_COMPLETED, summary: 'Expected failure fixture.',
    memoryProposals: [$valid, $invalid]);
$failedEnvelope = $envelope;
$failedEnvelope['cycle'] = 8;
$failedEnvelope['result'] = $failedResult->toArray();
$failedBatchId = 'cognitive-result-batch-' . substr(hash('sha256', UnifiedCanonical::encode([
    'runtime_id' => $failedEnvelope['runtime_id'], 'cycle' => $failedEnvelope['cycle'], 'goal_id' => $failedEnvelope['goal_id'],
    'procedure_id' => $failedEnvelope['procedure_id'], 'procedure_version' => $failedEnvelope['procedure_version'],
    'invocation_state_version' => $failedEnvelope['invocation_state_version'], 'output_sha256' => $failedEnvelope['output_sha256'],
    'memory_proposals_sha256' => UnifiedCanonical::sha256($failedResult->memoryProposals),
])), 0, 40);
$gateway->prepareResultBatch($failedBatchId, $failedEnvelope);
$commitFailed = false;
try {
    $gateway->commitPreparedResultBatch($failedBatchId);
} catch (InvalidArgumentException $error) {
    $commitFailed = str_contains($error->getMessage(), 'title');
}
al642Check($commitFailed, 'invalid later proposal aborts prepared batch commit');
al642Check($memory->getRecord('al642-rollback-candidate-0001') === null, 'earlier candidate write rolls back');
$failure = $gateway->recordResultBatchFailure($failedBatchId, InvalidArgumentException::class, 'Expected title validation failure.');
al642Check($failure['status'] === 'PREPARED_WITH_FAILURE', 'failed attempt is recorded without changing the envelope');
$pendingAfterFailure = array_values(array_filter($gateway->listPreparedResultBatches(1),
    static fn (array $item): bool => $item['batch_id'] === $failedBatchId));
al642Check(count($pendingAfterFailure) === 1 && count($pendingAfterFailure[0]['attempt_failures']) === 1,
    'failed batch remains discoverable with failure history');
$allAfterFailure = $gateway->listResultBatchJournals();
al642Check(count($allAfterFailure) === 2, 'journal enumeration exposes both committed and pending receipts');

echo "AL-642 cognitive result batch journal: PASS (16 assertions)\n";
