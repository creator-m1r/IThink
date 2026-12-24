<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\ExternalEffectLedger;
use IThink\AgiPhp\Memory\ExternalEffectLedgerInventoryProvider;
use IThink\AgiPhp\Memory\ExternalEffectRecord;
use IThink\AgiPhp\Memory\DependencyInventoryProviderCoordinator;
use IThink\AgiPhp\Memory\MemoryRepository;

function al653Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-653: ' . $message);
}

$pdo = new PDO('sqlite::memory:');
$schema = file_get_contents(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
if (!is_string($schema)) throw new RuntimeException('AL-653: schema unavailable');
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);
$ledger = new ExternalEffectLedger($memory);
$effect = new ExternalEffectRecord(
    'effect-1','idem-001','send_notification','service:notify',
    hash('sha256','payload'),'runtime',
    'ACKNOWLEDGED','EFFECT_OBSERVED','INDEPENDENTLY_VERIFIED',
    ['evidence:delivery-receipt'],'receipt:delivery-1','low',
    '2026-12-24T12:00:00Z'
);
$first = $ledger->append($effect);
$again = $ledger->append($effect);
al653Check($first['status'] === 'RECORDED', 'first append persists effect evidence');
al653Check($first['current_version'] === 1, 'new effect evidence starts at immutable version one');
al653Check($again['status'] === 'ALREADY_RECORDED', 'same idempotency key and payload is idempotent');
al653Check($again['mutation_performed'] === false, 'idempotent replay performs no write');
$conflict = false;
try {
    $ledger->append(new ExternalEffectRecord(
        'effect-1','idem-001','send_notification','service:notify',
        hash('sha256','different-payload'),'runtime',
        'ACKNOWLEDGED','EFFECT_OBSERVED','INDEPENDENTLY_VERIFIED',
        ['evidence:delivery-receipt'],'receipt:delivery-1','low',
        '2026-12-24T12:00:00Z'
    ));
} catch (InvalidArgumentException $error) {
    $conflict = $error->getMessage() === 'EXTERNAL_EFFECT_IDEMPOTENCY_CONFLICT';
}
al653Check($conflict, 'same idempotency key cannot silently change payload');
$provider = new ExternalEffectLedgerInventoryProvider($ledger);
$before = $ledger->listRecords();
$receipt = $provider->provide(34, 100);
$after = $ledger->listRecords();
al653Check($provider->domain() === 'external_effect_ledger', 'required provider domain');
al653Check($receipt['enumeration_complete'] === true, 'all records enumerated');
al653Check($receipt['coverage_complete'] === false, 'ledger alone cannot prove all external effects were captured');
al653Check($receipt['persistence_status'] === 'MEMORY_CORE_APPEND_ONLY_RECORDS', 'durable memory-backed persistence declared');
al653Check($receipt['external_world_coverage'] === 'NOT_ESTABLISHED_BY_LEDGER_ALONE', 'external-world coverage limitation explicit');
al653Check($receipt['records'][0]['content']['verification_status'] === 'INDEPENDENTLY_VERIFIED', 'verification status retained');
al653Check($receipt['records'][0]['content']['verification_evidence_refs'][0] === 'evidence:delivery-receipt', 'verification evidence retained');
al653Check($receipt['records'][0]['content']['request_digest'] === hash('sha256','payload'), 'request digest retained');
al653Check($receipt['dispatch_status_counts']['ACKNOWLEDGED'] === 1, 'dispatch summary computed');
al653Check($receipt['outcome_status_counts']['EFFECT_OBSERVED'] === 1, 'outcome summary computed');
al653Check($receipt['verification_status_counts']['INDEPENDENTLY_VERIFIED'] === 1, 'verification summary computed');
al653Check($before === $after, 'provider performs read-only enumeration');
al653Check($receipt['mutation_performed'] === false && $receipt['external_action_performed'] === false, 'provider neither writes nor performs external action');
$limited = $provider->provide(34, 1);
al653Check($limited['enumeration_complete'] === true, 'single-record ledger fits one-item limit');
$unverifiedRejected = false;
try {
    $ledger->append(new ExternalEffectRecord(
        'effect-2','idem-002','delete_resource','service:storage',
        hash('sha256','delete'),'runtime','ACKNOWLEDGED','EFFECT_OBSERVED',
        'INDEPENDENTLY_VERIFIED',[],'receipt:missing','unknown',
        '2026-12-24T12:01:00Z'
    ));
} catch (InvalidArgumentException $error) {
    $unverifiedRejected = $error->getMessage() === 'EXTERNAL_EFFECT_INDEPENDENT_VERIFICATION_REQUIRES_EVIDENCE';
}
al653Check($unverifiedRejected, 'independent verification requires evidence and receipt');
$observedRejected = false;
try {
    $ledger->append(new ExternalEffectRecord(
        'effect-3','idem-003','update_resource','service:storage',
        hash('sha256','update'),'runtime','ACKNOWLEDGED','EFFECT_OBSERVED',
        'NOT_VERIFIED',[],'','unknown','2026-12-24T12:02:00Z'
    ));
} catch (InvalidArgumentException $error) {
    $observedRejected = $error->getMessage() === 'EXTERNAL_EFFECT_OBSERVED_OUTCOME_REQUIRES_EVIDENCE';
}
al653Check($observedRejected, 'observed outcome requires evidence reference');
$compensationRejected = false;
try {
    $ledger->append(new ExternalEffectRecord(
        'effect-4','idem-004','restore_resource','service:storage',
        hash('sha256','restore'),'runtime','ACKNOWLEDGED','COMPENSATION_OBSERVED',
        'NOT_VERIFIED',[],'','unknown','2026-12-24T12:03:00Z'
    ));
} catch (InvalidArgumentException $error) {
    $compensationRejected = $error->getMessage() === 'EXTERNAL_EFFECT_COMPENSATION_TARGET_REQUIRED';
}
al653Check($compensationRejected, 'compensation record requires target effect identity');
$collection = (new DependencyInventoryProviderCoordinator([$provider]))->collect(34, 100);
al653Check(in_array('external_effect_ledger', $collection['registered_domains'], true), 'coordinator registers external effect ledger');
al653Check(!in_array('external_effect_ledger', $collection['missing_domains'], true), 'external effect ledger no longer missing');
al653Check($collection['collection_complete'] === false, 'other absent providers keep collection incomplete');

echo "AL-653 External effect ledger: PASS (25 assertions)\n";
