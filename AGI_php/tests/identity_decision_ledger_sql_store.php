<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\IdentityDecisionLedger;
use IThink\AgiPhp\Identity\IdentityDecisionLedgerSqlStore;
use IThink\AgiPhp\Identity\IdentityLedgerIntegrityMonitor;

$passed = 0;
$failed = 0;
function checkSqlStore(string $name, bool $condition, string $detail = ''): void
{
    global $passed, $failed;
    if ($condition) {
        echo "PASS {$name}\n";
        $passed++;
    } else {
        echo "FAIL {$name}" . ($detail !== '' ? " — {$detail}" : '') . "\n";
        $failed++;
    }
}

if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
    fwrite(STDERR, "FAIL pdo_sqlite driver is required; skipping is prohibited.\n");
    exit(1);
}

$dbFile = tempnam(sys_get_temp_dir(), 'ithink-id-ledger-');
if ($dbFile === false) {
    fwrite(STDERR, "FAIL unable to allocate temporary SQLite database.\n");
    exit(1);
}

try {
    $domain = new IdentityDecisionLedger();
    $pdoA = new PDO('sqlite:' . $dbFile);
    $storeA = new IdentityDecisionLedgerSqlStore($pdoA, $domain);
    $schema = $storeA->installSchema();
    checkSqlStore('SQLite schema installed', $schema['status'] === 'IDENTITY_SQL_SCHEMA_READY');

    $created = $storeA->createLedger('identity-review-main', '2026-12-18T19:00:00Z');
    checkSqlStore('empty SQL ledger created', $created['status'] === 'IDENTITY_SQL_LEDGER_CREATED');

    $duplicate = $storeA->createLedger('identity-review-main', '2026-12-18T19:00:00Z');
    checkSqlStore('duplicate ledger creation rejected', $duplicate['diagnostics'][0]['diagnostic_code'] === 'IDV-SQL-004');

    $case = [
        'case_id' => 'IRV-SQL-00000000000000000001',
        'case_type' => 'DUPLICATE_DECLARED_IDENTIFIER',
        'status' => 'PENDING_HUMAN_REVIEW',
        'evidence' => ['raw_token' => 'AL-AR04-078', 'documents' => ['a', 'b']],
    ];
    $refs = [[
        'source_path' => 'docs/a.md',
        'source_blob_sha' => hash('sha256', 'sql-source-a'),
        'locator' => 'line:1',
        'evidence_sha256' => hash('sha256', 'sql-evidence-a'),
    ]];

    $empty = $domain->createEmpty();
    $first = $domain->appendDecision(
        $empty, $case, 'DISTINCT_DOCUMENTS', 'reviewer:sql-test',
        'Separate specifications are retained as separate documents.',
        '2026-12-18T19:01:00Z', $refs
    );
    checkSqlStore('domain creates candidate decision', $first['status'] === 'IDENTITY_DECISION_LEDGER_VALID');

    $append = $storeA->appendLedger(
        'identity-review-main', IdentityDecisionLedger::GENESIS_HASH,
        $first['ledger'], '2026-12-18T19:01:01Z'
    );
    checkSqlStore('first SQL append committed', $append['status'] === 'IDENTITY_SQL_APPEND_COMMITTED');

    // A new connection and new store instance prove persistence is not held
    // only in the first PHP object's memory.
    $pdoB = new PDO('sqlite:' . $dbFile);
    $storeB = new IdentityDecisionLedgerSqlStore($pdoB, $domain);
    $loaded = $storeB->loadLedger('identity-review-main');
    checkSqlStore('ledger restored through a new connection', $loaded['status'] === 'IDENTITY_SQL_LEDGER_LOADED');
    checkSqlStore('restored ledger hash matches committed append',
        ($loaded['head_hash'] ?? null) === ($append['head_hash'] ?? null));
    checkSqlStore('restored decision evidence is preserved',
        count($loaded['ledger']['records'][0]['evidence_references'] ?? []) === 1);

    $stale = $storeB->appendLedger(
        'identity-review-main', IdentityDecisionLedger::GENESIS_HASH,
        $first['ledger'], '2026-12-18T19:02:00Z'
    );
    checkSqlStore('stale expected head rejected',
        ($stale['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-SQL-010');

    $second = $domain->appendDecision(
        $loaded['ledger'], $case, 'CONFIRM_DUPLICATE', 'reviewer:sql-test-2',
        'A later review explicitly supersedes the first disposition.',
        '2026-12-18T19:03:00Z', $refs, $loaded['ledger']['head_hash']
    );
    $secondAppend = $storeB->appendLedger(
        'identity-review-main', $loaded['ledger']['head_hash'],
        $second['ledger'], '2026-12-18T19:03:01Z'
    );
    checkSqlStore('superseding decision committed',
        $secondAppend['status'] === 'IDENTITY_SQL_APPEND_COMMITTED');

    $restoredAgain = $storeA->loadLedger('identity-review-main');
    checkSqlStore('two-record revision chain survives reload',
        ($restoredAgain['record_count'] ?? null) === 2
        && $domain->validate($restoredAgain['ledger'])['status'] === 'IDENTITY_DECISION_LEDGER_VALID');

    // Fault injection: force the head metadata update to abort after the
    // record INSERT has executed. The transaction must roll the INSERT back.
    $third = $domain->appendDecision(
        $restoredAgain['ledger'], $case, 'DEFER', 'reviewer:sql-fault-test',
        'A fault-injection candidate used only to verify SQL atomicity.',
        '2026-12-18T19:04:00Z', $refs, $restoredAgain['ledger']['head_hash']
    );
    checkSqlStore('fault-injection candidate is domain-valid',
        $third['status'] === 'IDENTITY_DECISION_LEDGER_VALID');
    $pdoA->exec(
        "CREATE TRIGGER reject_identity_head_update BEFORE UPDATE ON identity_decision_ledger_heads
         BEGIN SELECT RAISE(ABORT, 'injected head update failure'); END"
    );
    $failedAtomicAppend = $storeA->appendLedger(
        'identity-review-main', $restoredAgain['ledger']['head_hash'],
        $third['ledger'], '2026-12-18T19:04:01Z'
    );
    checkSqlStore('head-update fault rejects append',
        $failedAtomicAppend['status'] === 'IDENTITY_SQL_OPERATION_REJECTED');
    $pdoA->exec('DROP TRIGGER reject_identity_head_update');
    $afterRollback = $storeB->loadLedger('identity-review-main');
    checkSqlStore('failed head update rolls back inserted record and head',
        ($afterRollback['record_count'] ?? null) === 2
        && ($afterRollback['head_hash'] ?? null) === $restoredAgain['head_hash']);

    // Two independent PDO connections contend for the same SQLite database.
    // This verifies bounded lock failure, not a simultaneous multi-process race.
    $pdoB->exec('PRAGMA busy_timeout = 100');
    $pdoA->exec('BEGIN IMMEDIATE');
    $contended = $storeB->appendLedger(
        'identity-review-main', $restoredAgain['ledger']['head_hash'],
        $third['ledger'], '2026-12-18T19:05:01Z'
    );
    $pdoA->exec('ROLLBACK');
    checkSqlStore('second SQLite connection receives bounded lock rejection',
        $contended['status'] === 'IDENTITY_SQL_OPERATION_REJECTED'
        && ($contended['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-SQL-018');
    $afterContention = $storeA->loadLedger('identity-review-main');
    checkSqlStore('lock contention leaves ledger unchanged and valid',
        ($afterContention['record_count'] ?? null) === 2
        && ($afterContention['head_hash'] ?? null) === $restoredAgain['head_hash']
        && $domain->validate($afterContention['ledger'])['status'] === 'IDENTITY_DECISION_LEDGER_VALID');

    // Add a second, empty ledger so batch enumeration and per-ledger
    // continuation are exercised against more than one namespace.
    $createdSecond = $storeA->createLedger('identity-review-secondary', '2026-12-18T19:05:30Z');
    checkSqlStore('second ledger created for batch audit', $createdSecond['status'] === 'IDENTITY_SQL_LEDGER_CREATED');
    $inventory = $storeA->listLedgerIds();
    checkSqlStore('ledger inventory returns deterministic sorted identifiers',
        $inventory['status'] === 'IDENTITY_SQL_LEDGER_IDS_LISTED'
        && $inventory['ledger_ids'] === ['identity-review-main', 'identity-review-secondary']
        && $inventory['ledger_count'] === 2);

    // Independent read-only integrity monitor and detached checkpoint.
    $monitor = new IdentityLedgerIntegrityMonitor($storeA);
    $localIntegrity = $monitor->inspect('identity-review-main');
    checkSqlStore('integrity monitor verifies local reconstructed chain',
        $localIntegrity['status'] === 'IDENTITY_INTEGRITY_VERIFIED_LOCAL'
        && ($localIntegrity['repair_performed'] ?? true) === false);

    $checkpointResult = $monitor->createCheckpoint($restoredAgain, '2026-12-18T19:06:00Z');
    checkSqlStore('integrity monitor creates deterministic checkpoint payload',
        $checkpointResult['status'] === 'IDENTITY_CHECKPOINT_CREATED');
    $checkpoint = $checkpointResult['checkpoint'];
    $anchoredIntegrity = $monitor->inspect('identity-review-main', $checkpoint);
    checkSqlStore('matching independent checkpoint verifies current head',
        $anchoredIntegrity['status'] === 'IDENTITY_INTEGRITY_VERIFIED_WITH_CHECKPOINT'
        && ($anchoredIntegrity['checks']['checkpoint'] ?? null) === 'MATCH');

    $secondaryLoaded = $storeA->loadLedger('identity-review-secondary');
    $secondaryCheckpointResult = $monitor->createCheckpoint($secondaryLoaded, '2026-12-18T19:06:30Z');
    $validBatch = $monitor->inspectAll([
        'identity-review-main' => $checkpoint,
        'identity-review-secondary' => $secondaryCheckpointResult['checkpoint'],
    ]);
    checkSqlStore('batch audit verifies every ledger with matching checkpoints',
        $validBatch['status'] === 'IDENTITY_INTEGRITY_BATCH_VERIFIED'
        && $validBatch['ledger_count'] === 2
        && $validBatch['verified_with_checkpoint_count'] === 2
        && $validBatch['failed_count'] === 0
        && $validBatch['repair_performed'] === false);

    $partiallyInvalidBatch = $monitor->inspectAll([
        'identity-review-main' => $checkpoint,
        'identity-review-secondary' => ['malformed' => true],
    ]);
    checkSqlStore('batch audit records one malformed checkpoint and continues',
        $partiallyInvalidBatch['status'] === 'IDENTITY_INTEGRITY_BATCH_FAILED'
        && $partiallyInvalidBatch['ledger_count'] === 2
        && $partiallyInvalidBatch['verified_with_checkpoint_count'] === 1
        && $partiallyInvalidBatch['failed_count'] === 1
        && count($partiallyInvalidBatch['reports']) === 2);

    $orphanCheckpointBatch = $monitor->inspectAll([
        'identity-review-main' => $checkpoint,
        'identity-review-secondary' => $secondaryCheckpointResult['checkpoint'],
        'deleted-ledger-checkpoint' => ['retained' => true],
    ]);
    checkSqlStore('orphan checkpoint is surfaced as warning without hiding ledger results',
        $orphanCheckpointBatch['status'] === 'IDENTITY_INTEGRITY_BATCH_COMPLETED_WITH_WARNINGS'
        && $orphanCheckpointBatch['unmatched_checkpoint_ids'] === ['deleted-ledger-checkpoint']
        && $orphanCheckpointBatch['ledger_count'] === 2);

    $wrongCheckpoint = $checkpoint;
    $wrongCheckpoint['head_hash'] = hash('sha256', 'different trusted head');
    $payloadForDigest = $wrongCheckpoint;
    unset($payloadForDigest['checkpoint_sha256']);
    $canonicalize = static function ($value) use (&$canonicalize) {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map($canonicalize, $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $item) {
            $value[$key] = $canonicalize($item);
        }
        return $value;
    };
    $wrongCheckpoint['checkpoint_sha256'] = hash('sha256', json_encode(
        $canonicalize($payloadForDigest),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
    ));
    $mismatch = $monitor->inspect('identity-review-main', $wrongCheckpoint);
    checkSqlStore('validly digested but divergent checkpoint is rejected',
        $mismatch['status'] === 'IDENTITY_INTEGRITY_FAILED'
        && ($mismatch['checks']['checkpoint'] ?? null) === 'MISMATCH');

    $damagedCheckpoint = $checkpoint;
    $damagedCheckpoint['record_count'] = 999;
    $invalidCheckpoint = $monitor->inspect('identity-review-main', $damagedCheckpoint);
    checkSqlStore('checkpoint payload tampering detected by checkpoint digest',
        $invalidCheckpoint['status'] === 'IDENTITY_INTEGRITY_FAILED'
        && ($invalidCheckpoint['checks']['checkpoint'] ?? null) === 'INVALID');

    // Simulate out-of-band database tampering. The store must detect it rather
    // than silently recomputing hashes or repairing the chain.
    $tamper = $pdoB->query(
        "SELECT record_json FROM identity_decision_ledger_records WHERE ledger_id = 'identity-review-main' AND sequence = 1"
    )->fetchColumn();
    $payload = json_decode((string) $tamper, true, 512, JSON_THROW_ON_ERROR);
    $payload['rationale'] = 'Out-of-band tampering';
    $canonical = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $update = $pdoB->prepare(
        "UPDATE identity_decision_ledger_records SET record_json = :payload WHERE ledger_id = :id AND sequence = 1"
    );
    $update->execute(['payload' => $canonical, 'id' => 'identity-review-main']);
    $corrupt = $storeA->loadLedger('identity-review-main');
    checkSqlStore('tampered persisted history rejected',
        ($corrupt['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-SQL-009');

    echo "\n=== IdentityDecisionLedgerSqlStore: {$passed} passed, {$failed} failed ===\n";
    exit($failed === 0 ? 0 : 1);
} finally {
    unset($pdoA, $pdoB, $storeA, $storeB);
    @unlink($dbFile);
}
