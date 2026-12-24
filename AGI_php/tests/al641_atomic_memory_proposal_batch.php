<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Brain\Brainstem\InternalResult;
use IThink\AgiPhp\Brain\Hippocampus\UnifiedMemoryGateway;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

function al641Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-641: ' . $message);
    }
}

$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
$memory = new MemoryRepository($pdo);
$gateway = new UnifiedMemoryGateway($memory);

$firstProposal = [
    'record_id' => 'al641-atomic-first-0001',
    'record_type' => 'fixture_candidate',
    'logical_key' => 'al641-first',
    'title' => 'First atomic candidate',
    'status' => 'candidate',
    'review_required' => true,
    'content' => ['value' => 'first', 'execution_status' => 'NOT_EXECUTABLE'],
    'source' => [
        'source_id' => 'al641-source-0001',
        'source_type' => 'test_fixture',
        'title' => 'AL-641 transaction fixture source',
    ],
    'evidence' => [
        'evidence_type' => 'test_fixture_evidence',
        'excerpt' => 'Atomic rollback fixture.',
        'locator' => 'fixture:al641:1',
    ],
];
$invalidSecondProposal = [
    'record_id' => 'al641-atomic-second-0001',
    'record_type' => 'fixture_candidate',
    'logical_key' => 'al641-second',
    // title intentionally omitted: failure occurs after first proposal writes.
    'content' => ['value' => 'second', 'execution_status' => 'NOT_EXECUTABLE'],
];

$failedAsExpected = false;
try {
    $gateway->commitProposals(new InternalResult(
        status: InternalResult::STATUS_COMPLETED,
        summary: 'Atomic rollback fixture.',
        memoryProposals: [$firstProposal, $invalidSecondProposal]
    ));
} catch (InvalidArgumentException $error) {
    $failedAsExpected = str_contains($error->getMessage(), 'title');
}
al641Check($failedAsExpected, 'invalid later proposal aborts the complete batch');
al641Check($memory->getRecord('al641-atomic-first-0001') === null, 'earlier candidate record is rolled back');
al641Check(!$memory->hasSource('al641-source-0001'), 'earlier source descriptor is rolled back with its record');
$remainingRows = (int) $pdo->query('SELECT COUNT(*) FROM memory_records')->fetchColumn();
al641Check($remainingRows === 0, 'failed batch leaves no partial memory record rows');

$secondValidProposal = [
    'record_id' => 'al641-atomic-second-0002',
    'record_type' => 'fixture_candidate',
    'logical_key' => 'al641-second-valid',
    'title' => 'Second valid candidate',
    'status' => 'candidate',
    'review_required' => true,
    'content' => ['value' => 'second', 'execution_status' => 'NOT_EXECUTABLE'],
];
$committed = $gateway->commitProposals(new InternalResult(
    status: InternalResult::STATUS_COMPLETED,
    summary: 'Atomic success fixture.',
    memoryProposals: [
        [
            'record_id' => 'al641-atomic-first-0002',
            'record_type' => 'fixture_candidate',
            'logical_key' => 'al641-first-valid',
            'title' => 'First valid candidate',
            'status' => 'candidate',
            'review_required' => true,
            'content' => ['value' => 'first', 'execution_status' => 'NOT_EXECUTABLE'],
            'source' => [
                'source_id' => 'al641-success-source-0001',
                'source_type' => 'test_fixture',
                'title' => 'AL-641 successful batch source',
            ],
            'evidence' => [
                'evidence_type' => 'test_fixture_evidence',
                'excerpt' => 'Successful batch provenance fixture.',
                'locator' => 'fixture:al641:success',
            ],
        ],
        $secondValidProposal,
    ]
));
al641Check($committed['status'] === 'COMPLETED', 'valid batch completes');
al641Check($committed['imported_count'] === 2, 'both candidates commit in one batch');
al641Check($memory->getRecord('al641-atomic-first-0002') !== null, 'first candidate is readable after commit');
al641Check($memory->getRecord('al641-atomic-second-0002') !== null, 'second candidate is readable after commit');

al641Check($memory->hasSource('al641-success-source-0001'), 'successful batch commits its source descriptor');
$successEvidenceCount = (int) $pdo->query("SELECT COUNT(*) FROM memory_evidence WHERE record_id='al641-atomic-first-0002'")->fetchColumn();
al641Check($successEvidenceCount === 1, 'successful batch commits evidence with its candidate');

echo "AL-641 atomic memory proposal batch: PASS (10 assertions)\n";
