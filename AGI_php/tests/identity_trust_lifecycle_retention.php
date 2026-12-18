<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\IdentityTrustKeyLifecycleReplay;
use IThink\AgiPhp\Identity\IdentityTrustLifecycleReportCanonicalizer;
use IThink\AgiPhp\Identity\IdentityTrustLifecycleRetentionPackageBuilder;
use IThink\AgiPhp\Identity\IdentityTrustLifecycleRetentionReceiptVerifier;
use IThink\AgiPhp\Identity\IdentityTrustLifecycleRetentionReadBackVerifier;
use IThink\AgiPhp\Identity\IdentityTrustLifecycleRetentionStorageAdapterInterface;
use IThink\AgiPhp\Identity\IdentityTrustLifecycleRetentionTransportCoordinator;
use IThink\AgiPhp\Identity\IdentityTrustRegistryRootSignatureVerifier;
use IThink\AgiPhp\Identity\IdentityTrustRegistrySnapshotChainValidator;
use IThink\AgiPhp\Identity\IdentityTrustRegistrySnapshotCodec;

if (!function_exists('sodium_crypto_sign_keypair')) {
    fwrite(STDERR, "FAIL ext-sodium is required; skipping is prohibited.\n");
    exit(1);
}

$codec = new IdentityTrustRegistrySnapshotCodec();
$canonicalizer = new IdentityTrustLifecycleReportCanonicalizer($codec);
$packageBuilder = new IdentityTrustLifecycleRetentionPackageBuilder($canonicalizer, $codec);
$receiptVerifier = new IdentityTrustLifecycleRetentionReceiptVerifier($packageBuilder, $codec);
$readBackVerifier = new IdentityTrustLifecycleRetentionReadBackVerifier($packageBuilder, $receiptVerifier, $codec);
$replay = new IdentityTrustKeyLifecycleReplay(
    new IdentityTrustRegistrySnapshotChainValidator(
        $codec,
        new IdentityTrustRegistryRootSignatureVerifier($codec)
    )
);
$passed = 0;
$failed = 0;

function checkRetention(string $name, bool $condition): void
{
    global $passed, $failed;
    if ($condition) {
        echo "PASS {$name}\n";
        $passed++;
    } else {
        echo "FAIL {$name}\n";
        $failed++;
    }
}

$rootPair = sodium_crypto_sign_keypair();
$rootSecret = sodium_crypto_sign_secretkey($rootPair);
$rootPublic = sodium_crypto_sign_publickey($rootPair);
$reportKeyPair = sodium_crypto_sign_keypair();
$reportPublic = sodium_crypto_sign_publickey($reportKeyPair);
$reportKey = [
    'key_id' => 'retention-report-key',
    'algorithm' => 'Ed25519',
    'public_key_base64' => base64_encode($reportPublic),
    'public_key_sha256' => hash('sha256', $reportPublic),
    'purpose' => IdentityTrustRegistrySnapshotCodec::PURPOSE_IDENTITY_CHECKPOINT_SIGNING,
    'introduced_in_sequence' => 0,
];
$events = [
    [
        'event_id' => 'retention-report-register',
        'key_id' => 'retention-report-key',
        'event_type' => 'KEY_REGISTERED',
        'effective_at' => '2026-12-18T18:00:00Z',
        'recorded_at' => '2026-12-18T18:00:00Z',
        'reason_code' => 'INITIAL_REGISTRATION',
        'evidence_refs' => ['operator-record:retention-test'],
        'supersedes_event_id' => null,
        'introduced_in_sequence' => 0,
    ],
    [
        'event_id' => 'retention-report-activate',
        'key_id' => 'retention-report-key',
        'event_type' => 'KEY_ACTIVATED',
        'effective_at' => '2026-12-18T18:01:00Z',
        'recorded_at' => '2026-12-18T18:01:00Z',
        'reason_code' => 'INITIAL_ACTIVATION',
        'evidence_refs' => ['operator-record:retention-test-activation'],
        'supersedes_event_id' => null,
        'introduced_in_sequence' => 0,
    ],
];
$unsignedPayload = [
    'registry_format_version' => 1,
    'registry_id' => 'ithink-retention-test',
    'sequence' => 0,
    'previous_snapshot_sha256' => null,
    'created_at' => '2026-12-18T18:00:00Z',
    'policy_id' => 'retention-test-policy',
    'keys' => [$reportKey],
    'events' => $events,
];
$sealedPayload = $codec->sealPayload($unsignedPayload);
if (($sealedPayload['status'] ?? null) !== 'IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID') {
    throw new RuntimeException('Invalid retention test trust-registry fixture.');
}
$payload = $sealedPayload['payload'];
$rootSignature = sodium_crypto_sign_detached($codec->canonicalJson($payload), $rootSecret);
$snapshots = [[
    'payload' => $payload,
    'envelope' => [
        'signature_format_version' => 1,
        'algorithm' => 'Ed25519',
        'root_key_id' => 'retention-test-root',
        'signature_base64' => base64_encode($rootSignature),
    ],
]];
$rootAnchors = [
    'retention-test-root' => [
        'key_id' => 'retention-test-root',
        'algorithm' => 'Ed25519',
        'status' => 'ACTIVE',
        'public_key_base64' => base64_encode($rootPublic),
        'public_key_sha256' => hash('sha256', $rootPublic),
    ],
];
$report = $replay->replay($snapshots, $rootAnchors);
$sealedReport = $canonicalizer->seal($report);
if (($sealedReport['status'] ?? null) !== 'IDENTITY_TRUST_LIFECYCLE_REPORT_SEALED') {
    throw new RuntimeException('Unable to create sealed lifecycle report fixture.');
}
$sealedReportObject = $sealedReport['sealed_report'];

$packageResult = $packageBuilder->build($sealedReportObject, 'legal-retention-7y');
checkRetention('sealed lifecycle report converted into deterministic retention package',
    ($packageResult['status'] ?? null) === 'IDENTITY_TRUST_RETENTION_PACKAGE_BUILT');
$package = $packageResult['package'];
$packageCheck = $packageBuilder->verify($package);
checkRetention('retention package manifest and report object verify',
    ($packageCheck['status'] ?? null) === 'IDENTITY_TRUST_RETENTION_PACKAGE_VERIFIED');
$tamperedManifest = $package;
$tamperedManifest['manifest']['retention_policy_id'] = 'tampered-policy';
checkRetention('manifest mutation is detected by manifest digest',
    ($packageBuilder->verify($tamperedManifest)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-003');

$tamperedObjectDigest = $package;
$tamperedObjectDigest['manifest']['report_object_sha256'] = str_repeat('0', 64);
checkRetention('report-object digest substitution is detected',
    ($packageBuilder->verify($tamperedObjectDigest)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-003');

$packageAgain = $packageBuilder->build($sealedReportObject, 'legal-retention-7y');
checkRetention('repeated package construction is deterministic',
    ($packageAgain['manifest_sha256'] ?? null) === ($packageResult['manifest_sha256'] ?? null));
checkRetention('package builder does not claim storage or trusted time',
    ($packageResult['storage_operation_performed'] ?? true) === false
    && ($packageResult['external_retention_verified'] ?? true) === false
    && ($packageCheck['trusted_timestamp_verified'] ?? true) === false);

$packageSha256 = hash('sha256', $codec->canonicalJson($package));
$storePair = sodium_crypto_sign_keypair();
$storeSecret = sodium_crypto_sign_secretkey($storePair);
$storePublic = sodium_crypto_sign_publickey($storePair);
$providerTrust = [
    'provider_id' => 'archive-provider-a',
    'status' => 'ACTIVE',
    'keys' => [
        'archive-signing-key-1' => [
            'key_id' => 'archive-signing-key-1',
            'algorithm' => 'Ed25519',
            'status' => 'ACTIVE',
            'public_key_base64' => base64_encode($storePublic),
            'public_key_sha256' => hash('sha256', $storePublic),
        ],
    ],
];
$receipt = [
    'receipt_format_version' => 1,
    'receipt_status' => 'ACCEPTED',
    'provider_id' => 'archive-provider-a',
    'storage_object_id' => 'object-2026-000001',
    'package_sha256' => $packageSha256,
    'manifest_sha256' => $package['manifest']['manifest_sha256'],
    'report_sha256' => $package['manifest']['report_sha256'],
    'report_object_sha256' => $package['manifest']['report_object_sha256'],
    'retention_policy_id' => $package['manifest']['retention_policy_id'],
    'stored_at' => '2026-12-18T19:00:00Z',
    'retention_until' => '2033-12-18T19:00:00Z',
];
$receiptSignature = sodium_crypto_sign_detached($codec->canonicalJson($receipt), $storeSecret);
$envelope = [
    'receipt' => $receipt,
    'signature' => [
        'signature_format_version' => 1,
        'algorithm' => 'Ed25519',
        'key_id' => 'archive-signing-key-1',
        'signature_base64' => base64_encode($receiptSignature),
    ],
];
$valid = $receiptVerifier->verify($package, $envelope, $providerTrust);
checkRetention('valid provider receipt signature and package bindings accepted',
    ($valid['status'] ?? null) === IdentityTrustLifecycleRetentionReceiptVerifier::SUCCESS
    && ($valid['provider_signature_verified'] ?? false) === true
    && ($valid['receipt_package_bindings_verified'] ?? false) === true);

checkRetention('receipt verification does not claim trusted time or proven retention',
    ($valid['trusted_timestamp_verified'] ?? true) === false
    && ($valid['retention_policy_enforcement_verified'] ?? true) === false
    && ($valid['object_retrieval_verified'] ?? true) === false);

checkRetention('provider trust provenance is not asserted by the verifier',
    ($valid['provider_trust_source_independent'] ?? true) === false
    && ($valid['provider_trust_source_independence_required'] ?? false) === true);

$retentionBeforeStorage = $receipt;
$retentionBeforeStorage['retention_until'] = '2026-12-17T19:00:00Z';
$retentionBeforeStorageEnvelope = $envelope;
$retentionBeforeStorageEnvelope['receipt'] = $retentionBeforeStorage;
$retentionBeforeStorageEnvelope['signature']['signature_base64'] = base64_encode(
    sodium_crypto_sign_detached($codec->canonicalJson($retentionBeforeStorage), $storeSecret)
);
checkRetention('retention expiry cannot precede provider-stated storage time',
    ($receiptVerifier->verify($package, $retentionBeforeStorageEnvelope, $providerTrust)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-012');

$readBack = $readBackVerifier->verify($package, $package, $envelope, $providerTrust);
checkRetention('read-back content matching signed receipt is accepted',
    ($readBack['status'] ?? null) === 'IDENTITY_TRUST_RETENTION_READ_BACK_CONTENT_MATCHED'
    && ($readBack['retrieved_content_matches_receipt_bound_package'] ?? false) === true);

checkRetention('read-back does not claim authenticated transport, trusted time, or future availability',
    ($readBack['retrieval_channel_authenticated'] ?? true) === false
    && ($readBack['retrieval_time_trusted'] ?? true) === false
    && ($readBack['future_availability_verified'] ?? true) === false);

$alteredReadBack = $package;
$alteredReadBack['manifest']['retention_policy_id'] = 'altered-after-read';
checkRetention('read-back object differing from receipt-bound package is rejected',
    ($readBackVerifier->verify($package, $alteredReadBack, $envelope, $providerTrust)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-021');

$invalidReceiptReadBack = $envelope;
$invalidReceiptReadBack['signature']['signature_base64'] = base64_encode(str_repeat("\\0", SODIUM_CRYPTO_SIGN_BYTES));
checkRetention('read-back cannot pass without a valid provider receipt',
    ($readBackVerifier->verify($package, $package, $invalidReceiptReadBack, $providerTrust)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-023');

$changedReceipt = $envelope;
$changedReceipt['receipt']['storage_object_id'] = 'object-substituted';
checkRetention('receipt mutation invalidates provider signature',
    ($receiptVerifier->verify($package, $changedReceipt, $providerTrust)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-015');

$changedBinding = $receipt;
$changedBinding['package_sha256'] = str_repeat('0', 64);
$changedBindingEnvelope = $envelope;
$changedBindingEnvelope['receipt'] = $changedBinding;
$changedBindingEnvelope['signature']['signature_base64'] = base64_encode(
    sodium_crypto_sign_detached($codec->canonicalJson($changedBinding), $storeSecret)
);
checkRetention('validly signed receipt for a different package is rejected',
    ($receiptVerifier->verify($package, $changedBindingEnvelope, $providerTrust)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-013');

$unknownKey = $envelope;
$unknownKey['signature']['key_id'] = 'unconfigured-store-key';
checkRetention('unknown provider signing key rejected',
    ($receiptVerifier->verify($package, $unknownKey, $providerTrust)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-014');

$revokedTrust = $providerTrust;
$revokedTrust['keys']['archive-signing-key-1']['status'] = 'REVOKED';
checkRetention('revoked provider signing key rejected under supplied current trust policy',
    ($receiptVerifier->verify($package, $envelope, $revokedTrust)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-014');

$inactiveProvider = $providerTrust;
$inactiveProvider['status'] = 'SUSPENDED';
checkRetention('inactive provider trust record rejected',
    ($receiptVerifier->verify($package, $envelope, $inactiveProvider)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-014');

$wrongProvider = $envelope;
$wrongProvider['receipt']['provider_id'] = 'archive-provider-b';
$wrongProvider['signature']['signature_base64'] = base64_encode(
    sodium_crypto_sign_detached($codec->canonicalJson($wrongProvider['receipt']), $storeSecret)
);
checkRetention('receipt provider identity must match configured trust identity',
    ($receiptVerifier->verify($package, $wrongProvider, $providerTrust)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-013');

$badPackage = $package;
$badPackage['report']['keys']['retention-report-key']['operational_state'] = 'REVOKED';
checkRetention('tampered report inside package is rejected',
    ($packageBuilder->verify($badPackage)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-002');

$wrongRetentionPolicy = $packageBuilder->build($sealedReportObject, 'different-retention-policy');
checkRetention('receipt cannot be replayed against a package with another retention policy',
    ($receiptVerifier->verify($wrongRetentionPolicy['package'], $envelope, $providerTrust)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-013');

$malformedTime = $receipt;
$malformedTime['stored_at'] = '2026-02-30T25:61:00Z';
$malformedTimeEnvelope = $envelope;
$malformedTimeEnvelope['receipt'] = $malformedTime;
$malformedTimeEnvelope['signature']['signature_base64'] = base64_encode(
    sodium_crypto_sign_detached($codec->canonicalJson($malformedTime), $storeSecret)
);
checkRetention('malformed provider timestamp rejected even when signed',
    ($receiptVerifier->verify($package, $malformedTimeEnvelope, $providerTrust)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-012');

$inputPackageBefore = $package;
$inputEnvelopeBefore = $envelope;
$inputTrustBefore = $providerTrust;
$receiptVerifier->verify($package, $envelope, $providerTrust);
checkRetention('verification does not mutate package receipt or trust configuration',
    $package === $inputPackageBefore && $envelope === $inputEnvelopeBefore && $providerTrust === $inputTrustBefore);


$transportCoordinator = new IdentityTrustLifecycleRetentionTransportCoordinator(
    $packageBuilder,
    $receiptVerifier,
    $readBackVerifier,
    $codec
);
$adapter = new class($package, $envelope) implements IdentityTrustLifecycleRetentionStorageAdapterInterface {
    public array $putKeys = [];
    public array $getIds = [];
    public function __construct(private array $package, private array $receipt) {}
    public function putPackage(array $package, string $idempotencyKey): array {
        $this->putKeys[] = $idempotencyKey;
        return $this->receipt;
    }
    public function getPackage(string $storageObjectId): array {
        $this->getIds[] = $storageObjectId;
        return $this->package;
    }
};
$stored = $transportCoordinator->store($package, $adapter, $providerTrust);
checkRetention('transport submits valid package and verifies returned provider receipt',
    ($stored['status'] ?? null) === 'IDENTITY_TRUST_RETENTION_TRANSPORT_SUBMISSION_RECEIPT_VERIFIED'
    && ($stored['provider_signature_verified'] ?? false) === true
    && count($adapter->putKeys) === 1);

$storedAgain = $transportCoordinator->store($package, $adapter, $providerTrust);
checkRetention('repeated package submission derives the same deterministic idempotency key',
    ($storedAgain['idempotency_key'] ?? null) === ($stored['idempotency_key'] ?? null)
    && count($adapter->putKeys) === 2);

checkRetention('coordinator does not claim authenticated transport or durable retention',
    ($stored['transport_channel_authenticated'] ?? true) === false
    && ($stored['retention_policy_enforcement_verified'] ?? true) === false
    && ($stored['object_read_back_verified'] ?? true) === false);

$transportReadBack = $transportCoordinator->readBack($package, $envelope, $adapter, $providerTrust);
checkRetention('transport read-back retrieves receipt object and verifies exact package content',
    ($transportReadBack['status'] ?? null) === 'IDENTITY_TRUST_RETENTION_TRANSPORT_READ_BACK_VERIFIED'
    && ($transportReadBack['retrieved_content_matches_receipt_bound_package'] ?? false) === true
    && count($adapter->getIds) === 1
    && $adapter->getIds[0] === $receipt['storage_object_id']);

$invalidPackageAdapter = new class implements IdentityTrustLifecycleRetentionStorageAdapterInterface {
    public int $calls = 0;
    public function putPackage(array $package, string $idempotencyKey): array { $this->calls++; return []; }
    public function getPackage(string $storageObjectId): array { $this->calls++; return []; }
};
checkRetention('invalid package is rejected before storage adapter invocation',
    ($transportCoordinator->store([], $invalidPackageAdapter, $providerTrust)['adapter_called'] ?? true) === false
    && $invalidPackageAdapter->calls === 0);

$invalidReceiptAdapter = new class implements IdentityTrustLifecycleRetentionStorageAdapterInterface {
    public int $calls = 0;
    public function putPackage(array $package, string $idempotencyKey): array { $this->calls++; return []; }
    public function getPackage(string $storageObjectId): array { $this->calls++; return []; }
};
checkRetention('invalid receipt is rejected before read-back adapter invocation',
    ($transportCoordinator->readBack($package, [], $invalidReceiptAdapter, $providerTrust)['adapter_called'] ?? true) === false
    && $invalidReceiptAdapter->calls === 0);

$throwingAdapter = new class implements IdentityTrustLifecycleRetentionStorageAdapterInterface {
    public function putPackage(array $package, string $idempotencyKey): array { throw new RuntimeException('simulated provider timeout'); }
    public function getPackage(string $storageObjectId): array { throw new RuntimeException('simulated provider outage'); }
};
$submissionFailure = $transportCoordinator->store($package, $throwingAdapter, $providerTrust);
checkRetention('adapter submission exception is converted to explicit failure without automatic retry',
    ($submissionFailure['status'] ?? null) === 'IDENTITY_TRUST_RETENTION_TRANSPORT_REJECTED'
    && ($submissionFailure['automatic_retry_performed'] ?? true) === false
    && ($submissionFailure['adapter_called'] ?? false) === true);

$retrievalFailure = $transportCoordinator->readBack($package, $envelope, $throwingAdapter, $providerTrust);
checkRetention('adapter retrieval exception is surfaced without claiming read-back success',
    ($retrievalFailure['status'] ?? null) === 'IDENTITY_TRUST_RETENTION_TRANSPORT_REJECTED'
    && ($retrievalFailure['adapter_called'] ?? false) === true);

$alteredStorageAdapter = new class($alteredReadBack, $envelope) implements IdentityTrustLifecycleRetentionStorageAdapterInterface {
    public function __construct(private array $package, private array $receipt) {}
    public function putPackage(array $package, string $idempotencyKey): array { return $this->receipt; }
    public function getPackage(string $storageObjectId): array { return $this->package; }
};
$alteredStorageResult = $transportCoordinator->readBack($package, $envelope, $alteredStorageAdapter, $providerTrust);
checkRetention('transport rejects altered content returned by storage adapter',
    ($alteredStorageResult['status'] ?? null) === 'IDENTITY_TRUST_RETENTION_TRANSPORT_REJECTED'
    && ($alteredStorageResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-RET-037');

echo "\n=== IdentityTrustLifecycleRetention: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
