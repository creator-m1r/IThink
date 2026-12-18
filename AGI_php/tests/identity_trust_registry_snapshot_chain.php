<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\IdentityTrustRegistryRootSignatureVerifier;
use IThink\AgiPhp\Identity\IdentityTrustRegistrySnapshotChainValidator;
use IThink\AgiPhp\Identity\IdentityTrustRegistrySnapshotCodec;

if (!function_exists('sodium_crypto_sign_keypair')) {
    fwrite(STDERR, "FAIL ext-sodium is required; skipping is prohibited.\\n");
    exit(1);
}

$codec = new IdentityTrustRegistrySnapshotCodec();
$rootPair = sodium_crypto_sign_keypair();
$rootSecret = sodium_crypto_sign_secretkey($rootPair);
$rootPublic = sodium_crypto_sign_publickey($rootPair);
$anchors = [
    'root-a' => [
        'key_id' => 'root-a',
        'algorithm' => 'Ed25519',
        'status' => 'ACTIVE',
        'public_key_base64' => base64_encode($rootPublic),
        'public_key_sha256' => hash('sha256', $rootPublic),
    ],
];
$validator = new IdentityTrustRegistrySnapshotChainValidator(
    $codec,
    new IdentityTrustRegistryRootSignatureVerifier($codec)
);
$passed = 0;
$failed = 0;

function checkTrustChain(string $name, bool $condition): void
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

if (!function_exists('sodium_crypto_sign_keypair')) {
    fwrite(STDERR, "FAIL ext-sodium is required; skipping is prohibited.\n");
    exit(1);
}

$checkpointKeyA = sodium_crypto_sign_publickey(sodium_crypto_sign_keypair());
$checkpointKeyB = sodium_crypto_sign_publickey(sodium_crypto_sign_keypair());
$keyA = [
    'key_id' => 'checkpoint-a',
    'algorithm' => 'Ed25519',
    'public_key_base64' => base64_encode($checkpointKeyA),
    'public_key_sha256' => hash('sha256', $checkpointKeyA),
    'purpose' => IdentityTrustRegistrySnapshotCodec::PURPOSE_IDENTITY_CHECKPOINT_SIGNING,
    'introduced_in_sequence' => 0,
];
$eventA = [
    'event_id' => 'event-a-register',
    'key_id' => 'checkpoint-a',
    'event_type' => 'KEY_REGISTERED',
    'effective_at' => '2026-12-18T18:00:00Z',
    'recorded_at' => '2026-12-18T18:00:00Z',
    'reason_code' => 'INITIAL_REGISTRATION',
    'evidence_refs' => ['operator-record:root-chain-test'],
    'supersedes_event_id' => null,
    'introduced_in_sequence' => 0,
];

function sealAndSign(array $unsigned, IdentityTrustRegistrySnapshotCodec $codec, string $rootSecret): array
{
    $sealed = $codec->sealPayload($unsigned);
    if (($sealed['status'] ?? null) !== 'IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID') {
        throw new RuntimeException('Invalid test snapshot fixture: ' . json_encode($sealed));
    }
    $payload = $sealed['payload'];
    $signature = sodium_crypto_sign_detached($codec->canonicalJson($payload), $rootSecret);
    return [
        'payload' => $payload,
        'envelope' => [
            'signature_format_version' => 1,
            'algorithm' => 'Ed25519',
            'root_key_id' => 'root-a',
            'signature_base64' => base64_encode($signature),
        ],
    ];
}

$genesisUnsigned = [
    'registry_format_version' => 1,
    'registry_id' => 'ithink-trust',
    'sequence' => 0,
    'previous_snapshot_sha256' => null,
    'created_at' => '2026-12-18T18:00:00Z',
    'policy_id' => 'policy-v1',
    'keys' => [$keyA],
    'events' => [$eventA],
];
$genesis = sealAndSign($genesisUnsigned, $codec, $rootSecret);
$nextUnsigned = $genesisUnsigned;
$nextUnsigned['sequence'] = 1;
$nextUnsigned['previous_snapshot_sha256'] = $genesis['payload']['registry_payload_sha256'];
$nextUnsigned['keys'][] = [
    'key_id' => 'checkpoint-b',
    'algorithm' => 'Ed25519',
    'public_key_base64' => base64_encode($checkpointKeyB),
    'public_key_sha256' => hash('sha256', $checkpointKeyB),
    'purpose' => IdentityTrustRegistrySnapshotCodec::PURPOSE_IDENTITY_CHECKPOINT_SIGNING,
    'introduced_in_sequence' => 1,
];
$nextUnsigned['events'][] = [
    'event_id' => 'event-b-register',
    'key_id' => 'checkpoint-b',
    'event_type' => 'KEY_REGISTERED',
    'effective_at' => '2026-12-18T19:00:00Z',
    'recorded_at' => '2026-12-18T19:00:00Z',
    'reason_code' => 'KEY_ROTATION_PREPARATION',
    'evidence_refs' => ['operator-record:rotation-test'],
    'supersedes_event_id' => null,
    'introduced_in_sequence' => 1,
];
$snapshot1 = sealAndSign($nextUnsigned, $codec, $rootSecret);

$valid = $validator->validateChain([$genesis, $snapshot1], $anchors);
checkTrustChain('valid genesis plus contiguous signed extension accepted',
    ($valid['status'] ?? null) === 'IDENTITY_TRUST_REGISTRY_CHAIN_VERIFIED'
    && ($valid['snapshot_count'] ?? 0) === 2
    && ($valid['historical_prefixes_verified'] ?? false) === true);

$pinned = $validator->validateChain([$genesis, $snapshot1], $anchors, $genesis['payload']['registry_payload_sha256']);
checkTrustChain('independently pinned genesis digest accepted',
    ($pinned['status'] ?? null) === 'IDENTITY_TRUST_REGISTRY_CHAIN_VERIFIED');

$wrongPin = $validator->validateChain([$genesis, $snapshot1], $anchors, str_repeat('0', 64));
checkTrustChain('wrong independently pinned genesis digest rejected',
    ($wrongPin['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-008');

$gapUnsigned = $nextUnsigned;
$gapUnsigned['sequence'] = 2;
$gap = sealAndSign($gapUnsigned, $codec, $rootSecret);
$gapResult = $validator->validateChain([$genesis, $gap], $anchors);
checkTrustChain('sequence gap rejected',
    ($gapResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-007');

$wrongPrevUnsigned = $nextUnsigned;
$wrongPrevUnsigned['previous_snapshot_sha256'] = hash('sha256', 'not-the-genesis');
$wrongPrev = sealAndSign($wrongPrevUnsigned, $codec, $rootSecret);
$wrongPrevResult = $validator->validateChain([$genesis, $wrongPrev], $anchors);
checkTrustChain('incorrect predecessor digest rejected',
    ($wrongPrevResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-008');

$forkUnsigned = $nextUnsigned;
$forkUnsigned['policy_id'] = 'forked-policy';
$fork = sealAndSign($forkUnsigned, $codec, $rootSecret);
$forkResult = $validator->validateChain([$genesis, $snapshot1, $fork], $anchors);
checkTrustChain('two different signed snapshots at same sequence rejected as fork',
    ($forkResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-009');

$rollbackResult = $validator->validateChain([$genesis, $snapshot1, $genesis], $anchors);
checkTrustChain('duplicate genesis sequence after later snapshot rejected',
    ($rollbackResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-009');

$wrongRegistryUnsigned = $nextUnsigned;
$wrongRegistryUnsigned['registry_id'] = 'different-registry';
$wrongRegistry = sealAndSign($wrongRegistryUnsigned, $codec, $rootSecret);
$wrongRegistryResult = $validator->validateChain([$genesis, $wrongRegistry], $anchors);
checkTrustChain('registry identifier change rejected',
    ($wrongRegistryResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-001');

$removedKeyUnsigned = $nextUnsigned;
$removedKeyUnsigned['keys'] = [];
$removedKeyUnsigned['events'] = [];
$removedKey = sealAndSign($removedKeyUnsigned, $codec, $rootSecret);
$removedKeyResult = $validator->validateChain([$genesis, $removedKey], $anchors);
checkTrustChain('historical key and event removal rejected',
    in_array($removedKeyResult['diagnostics'][0]['diagnostic_code'] ?? null, ['IDV-TR-010', 'IDV-TR-012'], true));

$removedEventUnsigned = $nextUnsigned;
$removedEventUnsigned['events'] = [];
$removedEvent = sealAndSign($removedEventUnsigned, $codec, $rootSecret);
$removedEventResult = $validator->validateChain([$genesis, $removedEvent], $anchors);
checkTrustChain('historical event removal rejected',
    ($removedEventResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-012');

$mutatedKeyUnsigned = $nextUnsigned;
$mutatedKeyUnsigned['keys'][0]['public_key_base64'] = base64_encode($checkpointKeyB);
$mutatedKeyUnsigned['keys'][0]['public_key_sha256'] = hash('sha256', $checkpointKeyB);
$mutatedKey = sealAndSign($mutatedKeyUnsigned, $codec, $rootSecret);
$mutatedKeyResult = $validator->validateChain([$genesis, $mutatedKey], $anchors);
checkTrustChain('historical key mutation rejected by payload validation or prefix check',
    $mutatedKeyResult['status'] === 'IDENTITY_TRUST_REGISTRY_CHAIN_REJECTED');

$retroactiveUnsigned = $nextUnsigned;
$retroactiveUnsigned['keys'][1]['introduced_in_sequence'] = 0;
$retroactive = sealAndSign($retroactiveUnsigned, $codec, $rootSecret);
$retroactiveResult = $validator->validateChain([$genesis, $retroactive], $anchors);
checkTrustChain('new key retroactively inserted into earlier sequence rejected',
    ($retroactiveResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-010');

$badSignature = $snapshot1;
$badSignature['envelope']['signature_base64'] = base64_encode(str_repeat("\0", SODIUM_CRYPTO_SIGN_BYTES));
$badSignatureResult = $validator->validateChain([$genesis, $badSignature], $anchors);
checkTrustChain('snapshot with invalid root signature rejected',
    ($badSignatureResult['root_signature_report']['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-006');

$inputBefore = [$genesis, $snapshot1];
$validator->validateChain($inputBefore, $anchors);
checkTrustChain('chain validation does not mutate supplied snapshots', $inputBefore === [$genesis, $snapshot1]);

echo "\n=== IdentityTrustRegistrySnapshotChainValidator: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
