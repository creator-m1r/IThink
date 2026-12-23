<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\RecoveryReceiptSnapshotReader;
use IThink\AgiPhp\Memory\RecoverySnapshotReadFaultInjector;

if (!extension_loaded('pdo_sqlite')) {
    throw new RuntimeException('AL27304_TEST_PREREQUISITE_MISSING:pdo_sqlite');
}

$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        throw new RuntimeException('AL-273-04 FAIL: ' . $message);
    }
};

$root = dirname(__DIR__, 2);
$schema = file_get_contents($root . '/database/schema/001_memory_core.sql');
if (!is_string($schema) || trim($schema) === '') {
    throw new RuntimeException('AL27304_MEMORY_SCHEMA_UNAVAILABLE');
}
$directory = sys_get_temp_dir() . '/ithink-al27304-fault-' . bin2hex(random_bytes(8));
if (!mkdir($directory, 0700)) {
    throw new RuntimeException('AL27304_TEMP_DIRECTORY_CREATE_FAILED');
}
$databasePath = $directory . '/memory.sqlite';
$participantId = 'participant-al27304-001';
$receiptId = 'receipt-al27304-001';
$actor = 'fixture:al27304-writer';
$reason = 'AL27304_PARTICIPANT_CAS';
$beforeContent = ['state' => 'before', 'revision' => 1];
$afterContent = ['state' => 'committed', 'revision' => 2];
$afterHash = hash('sha256', MemoryRepository::encodeCanonical($afterContent));
$receiptContent = ['operation_id' => 'operation-al27304-001', 'outcome' => 'COMMITTED'];
$receiptHash = hash('sha256', MemoryRepository::encodeCanonical($receiptContent));

try {
    $writer = new PDO('sqlite:' . $databasePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $writer->exec($schema);
    $memory = new MemoryRepository($writer);
    $memory->storeRecord([
        'record_id' => $participantId,
        'namespace' => 'al27304/participants',
        'record_type' => 'recovery_participant',
        'logical_key' => $participantId,
        'title' => 'AL-273-04 participant',
        'content' => $beforeContent,
        'created_by' => 'fixture:initializer',
        'change_reason' => 'AL27304_INITIAL',
    ]);
    $cas = $memory->compareAndSwapRecord($participantId, 1, $afterContent, $reason, $actor);
    $memory->storeRecord([
        'record_id' => $receiptId,
        'namespace' => 'al27304/receipts',
        'record_type' => 'recovery_receipt',
        'logical_key' => 'operation-al27304-001',
        'title' => 'AL-273-04 Receipt',
        'content' => $receiptContent,
        'created_by' => $actor,
        'change_reason' => 'AL27304_RECEIPT_CREATED',
    ]);
    unset($memory);
    $assert(($cas['observed_version'] ?? null) === 2, 'fixture CAS must create exact participant revision 2');

    $manifest = [
        'expected_receipt' => [
            'record_id' => $receiptId,
            'version_no' => 1,
            'content_hash' => $receiptHash,
        ],
        'participants' => [[
            'record_id' => $participantId,
            'before_version' => 1,
            'after_version' => 2,
        ]],
        'expected_events' => [[
            'event_type' => 'MEMORY_RECORD_CAS_REVISED',
            'entity_type' => 'memory_record',
            'entity_id' => $participantId,
            'actor_id' => $actor,
            'reason' => $reason,
            'payload' => [
                'expected_version' => 1,
                'new_version' => 2,
                'content_hash' => $afterHash,
            ],
        ]],
    ];

    $openReader = static function () use ($databasePath): PDO {
        return new PDO('sqlite:' . $databasePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    };

    $baselinePdo = $openReader();
    $baseline = RecoveryReceiptSnapshotReader::read($baselinePdo, 'al27304:fault-fixture', $manifest);
    $assert(($baseline['consistent'] ?? false) === true, 'uninjected reader must return a consistent snapshot');
    $assert(($baseline['participants'][0]['exact_version']['version_no'] ?? null) === 2, 'baseline must contain exact participant revision 2');

    $boundaries = [
        'snapshot.journal_mode',
        'snapshot.sqlite_version',
        'snapshot.schema_version',
        'snapshot.data_version_before',
        'receipt.exact_version',
        'participant.current_version:' . $participantId,
        'participant.exact_version:' . $participantId,
        'events.expected_candidate:0',
        'snapshot.data_version_after',
    ];

    foreach ($boundaries as $boundary) {
        $readerPdo = $openReader();
        $injector = new class($boundary) implements RecoverySnapshotReadFaultInjector {
            public function __construct(private string $target)
            {
            }

            public function beforeRead(string $boundary): void
            {
                if ($boundary === $this->target) {
                    throw new RuntimeException('AL27304_INJECTED_READ_FAILURE:' . $boundary);
                }
            }
        };

        $caught = null;
        try {
            RecoveryReceiptSnapshotReader::read(
                $readerPdo,
                'al27304:fault-fixture:' . $boundary,
                $manifest,
                $injector
            );
        } catch (Throwable $error) {
            $caught = $error;
        }

        $assert($caught instanceof RuntimeException, 'fault at ' . $boundary . ' must abort snapshot acquisition');
        $assert(
            $caught instanceof RuntimeException
                && $caught->getMessage() === 'AL27304_INJECTED_READ_FAILURE:' . $boundary,
            'fault at ' . $boundary . ' must preserve its exact failure identity'
        );
        $assert(!$readerPdo->inTransaction(), 'fault at ' . $boundary . ' must roll back the read transaction');
        $assert((int) $readerPdo->query('PRAGMA query_only')->fetchColumn() === 1, 'fault at ' . $boundary . ' must leave the dedicated reader query-only');
    }

    echo json_encode([
        'test' => 'AL-273-04 Snapshot Read Fault Isolation',
        'status' => 'AUTHORED_NOT_EXECUTED',
        'assertions' => $assertions,
        'read_boundaries' => $boundaries,
        'baseline_snapshot' => 'EXPECTED_CONSISTENT',
        'fault_behavior' => 'EXACT_EXCEPTION_PRESERVED_TRANSACTION_ROLLED_BACK_QUERY_ONLY_RETAINED',
        'execution_authorized' => false,
        'automatic_replay' => 'FORBIDDEN',
        'release_authority' => 'NONE',
        'runtime_execution' => 'NOT_RUN',
        'ci' => 'NOT_INVOKED',
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
} finally {
    unset($writer, $baselinePdo);
    foreach (glob($directory . '/*') ?: [] as $file) {
        @unlink($file);
    }
    @rmdir($directory);
}
