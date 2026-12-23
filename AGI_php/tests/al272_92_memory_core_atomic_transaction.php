<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Memory\MemoryTransactionContext;

function al27292Assert(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL27292 FAIL: ' . $message);
    }
}

$root = dirname(__DIR__, 2);
$schema = file_get_contents($root . '/database/schema/001_memory_core.sql');
al27292Assert(is_string($schema) && $schema !== '', 'canonical Memory Core schema must be readable');

$directory = sys_get_temp_dir() . '/ithink-al27292-' . bin2hex(random_bytes(8));
al27292Assert(mkdir($directory, 0700), 'temporary test directory creation failed');
$databasePath = $directory . '/memory.sqlite';

try {
    $pdo = new PDO('sqlite:' . $databasePath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA journal_mode = DELETE');
    $pdo->exec('PRAGMA synchronous = FULL');
    $pdo->exec($schema);
    $memory = new MemoryRepository($pdo);

    $makeRecord = static function (string $id, string $namespace, array $content): array {
        return [
            'record_id' => $id,
            'namespace' => $namespace,
            'record_type' => 'transaction_test_record',
            'logical_key' => $id,
            'title' => 'AL-272-92 test ' . $id,
            'content' => $content,
            'created_by' => 'al27292-test',
            'change_reason' => 'atomic_transaction_fixture',
        ];
    };

    $memory->storeRecord($makeRecord('record-a', 'al27292/base', ['value' => 1]));
    $memory->storeRecord($makeRecord('record-b', 'al27292/base', ['value' => 1]));
    $beforeEvents = (int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn();

    $successful = $memory->transaction(static function (MemoryTransactionContext $tx): array {
        $a = $tx->compareAndSwapRecord('record-a', 1, ['value' => 2], 'atomic_update_a', 'al27292-test');
        $b = $tx->compareAndSwapRecord('record-b', 1, ['value' => 2], 'atomic_update_b', 'al27292-test');
        $receipt = $tx->storeRecord([
            'record_id' => 'receipt-success',
            'namespace' => 'al27292/receipts',
            'record_type' => 'recovery_receipt_test',
            'logical_key' => 'success-case',
            'title' => 'Atomic success receipt',
            'content' => [
                'record_a_version' => $a['observed_version'],
                'record_b_version' => $b['observed_version'],
                'transaction' => 'ONE_OUTER_COMMIT',
            ],
            'created_by' => 'al27292-test',
            'change_reason' => 'atomic_recovery_receipt_fixture',
        ]);
        return ['a' => $a, 'b' => $b, 'receipt' => $receipt];
    });

    al27292Assert(($successful['a']['observed_version'] ?? null) === 2, 'first CAS must advance to version 2');
    al27292Assert(($successful['b']['observed_version'] ?? null) === 2, 'second CAS must advance to version 2');
    al27292Assert($memory->getRecord('receipt-success', 1) !== null, 'receipt must commit with both record updates');
    al27292Assert(($memory->getRecord('record-a')['content']['value'] ?? null) === 2, 'first record update must be durable');
    al27292Assert(($memory->getRecord('record-b')['content']['value'] ?? null) === 2, 'second record update must be durable');
    $historical = $memory->transaction(static fn (MemoryTransactionContext $tx): ?array => $tx->getRecord('record-a', 1));
    al27292Assert(($historical['content']['value'] ?? null) === 1, 'transaction context must read the exact requested immutable revision');
    $readMethod = new ReflectionMethod(MemoryTransactionContext::class, 'getRecord');
    al27292Assert($readMethod->getNumberOfRequiredParameters() === 2, 'transaction context must not permit latest-version fallback');
    al27292Assert((int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn() === $beforeEvents + 3, 'both CAS events and receipt event must commit together');
    al27292Assert(!$pdo->inTransaction(), 'successful outer transaction must close PDO transaction');

    $beforeRollbackEvents = (int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn();
    $thrown = false;
    try {
        $memory->transaction(static function (MemoryTransactionContext $tx) use ($makeRecord): void {
            $tx->compareAndSwapRecord('record-a', 2, ['value' => 3], 'rollback_update_a', 'al27292-test');
            $tx->compareAndSwapRecord('record-b', 2, ['value' => 3], 'rollback_update_b', 'al27292-test');
            $tx->storeRecord($makeRecord('receipt-rollback', 'al27292/rollback-only', ['must_not_exist' => true]));
            throw new RuntimeException('INJECTED_FAILURE_BEFORE_COMMIT');
        });
    } catch (RuntimeException $error) {
        $thrown = $error->getMessage() === 'INJECTED_FAILURE_BEFORE_COMMIT';
    }
    al27292Assert($thrown, 'injected exception must propagate');
    al27292Assert(($memory->getRecord('record-a')['content']['value'] ?? null) === 2, 'first update must roll back');
    al27292Assert(($memory->getRecord('record-b')['content']['value'] ?? null) === 2, 'second update must roll back');
    al27292Assert($memory->getRecord('receipt-rollback') === null, 'receipt must roll back with all other writes');
    al27292Assert($pdo->query("SELECT COUNT(*) FROM memory_namespaces WHERE namespace_key='al27292/rollback-only'")->fetchColumn() == 0, 'namespace creation must roll back with failed record creation');
    al27292Assert((int) $pdo->query('SELECT COUNT(*) FROM memory_events')->fetchColumn() === $beforeRollbackEvents, 'event ledger must roll back with failed transaction');
    al27292Assert(!$pdo->inTransaction(), 'failed outer transaction must leave no active PDO transaction');

    $savepointRecovery = $memory->transaction(static function (MemoryTransactionContext $tx) use ($makeRecord): bool {
        try {
            $tx->storeRecord($makeRecord('record-a', 'al27292/savepoint-rollback', ['value' => 999]));
        } catch (InvalidArgumentException) {
            // The failed nested write must roll back only its savepoint.
        }
        $tx->storeRecord($makeRecord('record-c', 'al27292/savepoint-commit', ['value' => 5]));
        return true;
    });
    al27292Assert($savepointRecovery, 'outer transaction must continue after a handled nested operation failure');
    al27292Assert($memory->getRecord('record-c') !== null, 'later valid nested write must commit');
    al27292Assert((int) $pdo->query("SELECT COUNT(*) FROM memory_namespaces WHERE namespace_key='al27292/savepoint-rollback'")->fetchColumn() === 0, 'failed nested savepoint must roll back namespace creation');
    al27292Assert(!method_exists(new MemoryTransactionContext($memory), 'commit'), 'transaction context must not expose commit control');

    $conflictThrown = false;
    try {
        $memory->transaction(static function (MemoryTransactionContext $tx): void {
            $tx->compareAndSwapRecord('record-a', 2, ['value' => 4], 'before_conflict', 'al27292-test');
            $tx->compareAndSwapRecord('record-b', 1, ['value' => 4], 'intentional_stale_version', 'al27292-test');
        });
    } catch (RuntimeException $error) {
        $conflictThrown = str_starts_with($error->getMessage(), 'MEMORY_TRANSACTION_CAS_CONFLICT:');
    }
    al27292Assert($conflictThrown, 'CAS conflict must abort the complete outer transaction');
    al27292Assert(($memory->getRecord('record-a')['content']['value'] ?? null) === 2, 'earlier CAS must roll back after later CAS conflict');

    $nestedRejected = false;
    try {
        $memory->transaction(static function (MemoryTransactionContext $tx) use ($memory): void {
            $memory->transaction(static fn (MemoryTransactionContext $tx): null => null);
        });
    } catch (RuntimeException $error) {
        $nestedRejected = $error->getMessage() === 'MEMORY_TRANSACTION_NESTED_ROOT_FORBIDDEN';
    }
    al27292Assert($nestedRejected, 'nested root transaction must be rejected');

    $unmanagedRejected = false;
    $pdo->beginTransaction();
    try {
        $memory->storeRecord($makeRecord('external-tx-record', 'al27292/external', ['value' => 1]));
    } catch (RuntimeException $error) {
        $unmanagedRejected = $error->getMessage() === 'MEMORY_UNMANAGED_EXTERNAL_TRANSACTION_FORBIDDEN';
    } finally {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
    al27292Assert($unmanagedRejected, 'unmanaged external PDO transaction must be rejected');

    echo json_encode([
        'status' => 'AUTHORED_ASSERTIONS_PASS',
        'experiment' => 'AL-272-92-MEMORY-CORE-ATOMIC-TRANSACTION',
        'assertion_count' => 26,
        'runtime_execution' => 'NOT_RUN',
        'ci' => 'NOT_INVOKED',
        'external_effects' => 'NOT_PERFORMED',
    ], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES) . PHP_EOL;
} finally {
    unset($memory, $pdo);
    foreach ([$databasePath, $databasePath . '-journal', $databasePath . '-wal', $databasePath . '-shm'] as $file) {
        @unlink($file);
    }
    @rmdir($directory);
}
