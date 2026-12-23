<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/fixtures/al273_04_signed_recovery_fixture.php';

use IThink\AgiPhp\Memory\RecoveryReceiptManifestRegistry;

$fixture = al27304CreateSignedRecoveryFixture();
$pdo = $fixture['pdo'];
$assertions = $fixture['assertions'];
$origin = $fixture['origin'];
$recorded = $fixture['recorded'];
$rootPublic = $fixture['rootPublic'];
$experimentId = $fixture['experimentId'];
$now = $fixture['now'];
$claims = $fixture['claims'];
$contract = $fixture['contract'];
$verified = $fixture['verified'];
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        throw new RuntimeException('AL-272-98 FAIL: ' . $message);
    }
};

$pdo->exec('PRAGMA query_only = OFF');
$registered = RecoveryReceiptManifestRegistry::register(
    $pdo,
    'sqlite-al27298-test-db',
    $contract,
    base64_encode($rootPublic),
    'fixture:manifest-registrar',
    'Register sealed recovery manifest before any operation execution',
    $now->modify('+1 seconds')->format('Y-m-d\TH:i:s\Z')
);
$assert(($registered['status'] ?? null) === RecoveryReceiptManifestRegistry::STATUS_REGISTERED, 'manifest must be appended to AL-182 before execution');
$assert(($registered['contract_hash'] ?? null) === $contract['contract_hash'], 'registration must bind exact contract hash');
$assert(($registered['execution_authorized'] ?? null) === false, 'registration must not authorize execution');

$resolved = RecoveryReceiptManifestRegistry::assertRegistered(
    $pdo,
    $experimentId,
    $contract['contract_id'],
    $contract['contract_hash'],
    $contract['operation_id']
);
$assert(($resolved['status'] ?? null) === 'AL27298_REGISTERED_CONTRACT_VERIFIED', 'executor lookup must resolve exact registered contract');
$assert($resolved['contract'] === $contract, 'executor lookup must return exact registered contract structure');
$assert(($resolved['release_authority'] ?? 'NONE') === 'NONE', 'registration lookup must not grant release authority');

$registeredAgain = RecoveryReceiptManifestRegistry::register(
    $pdo,
    'sqlite-al27298-test-db',
    $contract,
    base64_encode($rootPublic),
    'fixture:manifest-registrar',
    'Idempotent registration retry',
    $now->modify('+2 seconds')->format('Y-m-d\TH:i:s\Z')
);
$assert(($registeredAgain['status'] ?? null) === RecoveryReceiptManifestRegistry::STATUS_ALREADY_REGISTERED, 'same contract registration must be idempotent');
$assert(($registeredAgain['event_hash'] ?? null) === ($registered['event_hash'] ?? null), 'idempotent registration must preserve original event identity');


$duplicateOperationClaims = $claims;
$duplicateOperationClaims['contract_id'] = str_repeat('c', 32);
$duplicateOperationContract = RecoveryReceiptManifestContract::create($duplicateOperationClaims);
$duplicateOperationRejected = false;
try {
    RecoveryReceiptManifestRegistry::register(
        $pdo,
        'sqlite-al27298-test-db',
        $duplicateOperationContract,
        base64_encode($rootPublic),
        'fixture:manifest-registrar',
        'Attempt duplicate operation identity',
        $now->modify('+3 seconds')->format('Y-m-d\TH:i:s\Z')
    );
} catch (Throwable $error) {
    $duplicateOperationRejected = $error->getMessage() === 'AL27298_CONTRACT_ID_OR_OPERATION_ID_ALREADY_BOUND';
}
$assert($duplicateOperationRejected, 'a different contract must not register the same operation_id');

$wrongHashRejected = false;
try {
    RecoveryReceiptManifestRegistry::assertRegistered(
        $pdo,
        $experimentId,
        $contract['contract_id'],
        str_repeat('f', 64),
        $contract['operation_id']
    );
} catch (Throwable $error) {
    $wrongHashRejected = $error->getMessage() === 'AL27298_REGISTERED_CONTRACT_BINDING_MISMATCH';
}
$assert($wrongHashRejected, 'executor lookup must reject a substituted contract hash');


$eventUpdateRejected = false;
try {
    $updateEvent = $pdo->prepare('UPDATE memory_experiment_events SET event_json = event_json WHERE event_id = :id');
    $updateEvent->execute([':id' => $registered['event_id']]);
} catch (Throwable) {
    $eventUpdateRejected = true;
}
$assert($eventUpdateRejected, 'AL-182 registration event must reject UPDATE');

$eventDeleteRejected = false;
try {
    $deleteEvent = $pdo->prepare('DELETE FROM memory_experiment_events WHERE event_id = :id');
    $deleteEvent->execute([':id' => $registered['event_id']]);
} catch (Throwable) {
    $eventDeleteRejected = true;
}
$assert($eventDeleteRejected, 'AL-182 registration event must reject DELETE');

$duplicateContractClaims = $claims;
$duplicateContractClaims['operation_id'] = 'operation-al27298-other';
$duplicateContractContract = RecoveryReceiptManifestContract::create($duplicateContractClaims);
$duplicateContractRejected = false;
try {
    RecoveryReceiptManifestRegistry::register(
        $pdo,
        'sqlite-al27298-test-db',
        $duplicateContractContract,
        base64_encode($rootPublic),
        'fixture:manifest-registrar',
        'Attempt duplicate contract identity',
        $now->modify('+4 seconds')->format('Y-m-d\TH:i:s\Z')
    );
} catch (Throwable $error) {
    $duplicateContractRejected = $error->getMessage() === 'AL27298_CONTRACT_ID_OR_OPERATION_ID_ALREADY_BOUND';
}
$assert($duplicateContractRejected, 'a different operation must not reuse a registered contract_id');

$pdo->exec('PRAGMA query_only = OFF');
$wrongEventClaims = $claims;
$wrongEventClaims['contract_id'] = str_repeat('c', 32);
$wrongEventClaims['human_approval']['event_hash'] = str_repeat('f', 64);
$wrongEventContract = RecoveryReceiptManifestContract::create($wrongEventClaims);
$wrongEventRejected = false;
try {
    RecoveryReceiptManifestProvenanceVerifier::verify(
        $pdo,
        'sqlite-al27298-test-db',
        $wrongEventContract,
        base64_encode($rootPublic)
    );
} catch (Throwable $error) {
    $wrongEventRejected = $error->getMessage() === 'RECOVERY_PROVENANCE_APPROVAL_BINDING_MISMATCH:event_hash';
}
$assert($wrongEventRejected, 'manifest must reject a different AL-182 approval event hash');

$pdo->exec('PRAGMA query_only = OFF');
$wrongOriginClaims = $claims;
$wrongOriginClaims['contract_id'] = str_repeat('d', 32);
$wrongOriginClaims['origin']['content_hash'] = str_repeat('e', 64);
$wrongOriginContract = RecoveryReceiptManifestContract::create($wrongOriginClaims);
$wrongOriginRejected = false;
try {
    RecoveryReceiptManifestProvenanceVerifier::verify(
        $pdo,
        'sqlite-al27298-test-db',
        $wrongOriginContract,
        base64_encode($rootPublic)
    );
} catch (Throwable $error) {
    $wrongOriginRejected = $error->getMessage() === 'RECOVERY_PROVENANCE_ORIGIN_CONTENT_HASH_MISMATCH';
}
$assert($wrongOriginRejected, 'manifest must reject an altered immutable origin digest');

echo json_encode([
    'test' => 'AL-272-98 Recovery Manifest Immutable Registration',
    'status' => 'AUTHORED_NOT_EXECUTED',
    'assertions' => $assertions,
    'runtime_execution' => 'NOT_RUN',
    'ci' => 'NOT_INVOKED',
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
