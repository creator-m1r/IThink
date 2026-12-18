<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\IdentityTrustRegistryRootSignatureVerifier;
use IThink\AgiPhp\Identity\IdentityTrustRegistrySnapshotCodec;

$codec = new IdentityTrustRegistrySnapshotCodec();
$verifier = new IdentityTrustRegistryRootSignatureVerifier($codec);
$passed = 0;
$failed = 0;

function checkTrustRoot(string $name, bool $condition): void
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

$rootPair = sodium_crypto_sign_keypair();
$rootSecret = sodium_crypto_sign_secretkey($rootPair);
$rootPublic = sodium_crypto_sign_publickey($rootPair);
$payloadPair = sodium_crypto_sign_keypair();
$payloadPublic = sodium_crypto_sign_publickey($payloadPair);

$unsignedPayload = [
    'registry_format_version' => 1,
    'registry_id' => 'ithink-identity-trust',
    'sequence' => 0,
    'previous_snapshot_sha256' => null,
    'created_at' => '2026-12-18T18:00:00Z',
    'policy_id' => 'identity-checkpoint-policy-v1',
    'keys' => [[
        'key_id' => 'checkpoint-key-2026-01',
        'algorithm' => 'Ed25519',
        'public_key_base64' => base64_encode($payloadPublic),
        'public_key_sha256' => hash('sha256', $payloadPublic),
        'purpose' => IdentityTrustRegistrySnapshotCodec::PURPOSE_IDENTITY_CHECKPOINT_SIGNING,
        'introduced_in_sequence' => 0,
    ]],
    'events' => [[
        'event_id' => 'event-register-001',
        'key_id' => 'checkpoint-key-2026-01',
        'event_type' => 'KEY_REGISTERED',
        'effective_at' => '2026-12-18T18:00:00Z',
        'recorded_at' => '2026-12-18T18:00:00Z',
        'reason_code' => 'INITIAL_REGISTRATION',
        'evidence_refs' => ['operator-record:bootstrap-001'],
        'supersedes_event_id' => null,
        'introduced_in_sequence' => 0,
    ]],
];
$sealed = $codec->sealPayload($unsignedPayload);
if (($sealed['status'] ?? null) !== 'IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID') {
    fwrite(STDERR, "Fixture construction failed.\n");
    exit(1);
}
$payload = $sealed['payload'];
$signature = sodium_crypto_sign_detached($codec->canonicalJson($payload), $rootSecret);
$envelope = [
    'signature_format_version' => 1,
    'algorithm' => 'Ed25519',
    'root_key_id' => 'ithink-root-2026-a',
    'signature_base64' => base64_encode($signature),
];
$anchors = [
    'ithink-root-2026-a' => [
        'key_id' => 'ithink-root-2026-a',
        'algorithm' => 'Ed25519',
        'status' => 'ACTIVE',
        'public_key_base64' => base64_encode($rootPublic),
        'public_key_sha256' => hash('sha256', $rootPublic),
    ],
];

$valid = $verifier->verify($payload, $envelope, $anchors);
checkTrustRoot('valid root-signed genesis accepted',
    ($valid['status'] ?? null) === IdentityTrustRegistryRootSignatureVerifier::SUCCESS
    && ($valid['payload_digest_verified'] ?? false) === true
    && ($valid['root_signature_verified'] ?? false) === true
    && ($valid['snapshot_chain_verified'] ?? true) === false);

$unknown = $envelope;
$unknown['root_key_id'] = 'unconfigured-root';
checkTrustRoot('root key declared only by envelope is not trusted',
    ($verifier->verify($payload, $unknown, $anchors)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-005');

$inactive = $anchors;
$inactive['ithink-root-2026-a']['status'] = 'REVOKED';
checkTrustRoot('inactive root anchor rejected',
    ($verifier->verify($payload, $envelope, $inactive)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-005');

$badFingerprint = $anchors;
$badFingerprint['ithink-root-2026-a']['public_key_sha256'] = str_repeat('0', 64);
checkTrustRoot('root public-key fingerprint mismatch rejected',
    ($verifier->verify($payload, $envelope, $badFingerprint)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-005');

$badEncoding = $anchors;
$badEncoding['ithink-root-2026-a']['public_key_base64'] = 'not-base64!';
checkTrustRoot('malformed root public-key encoding rejected',
    ($verifier->verify($payload, $envelope, $badEncoding)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-005');

$wrongSignature = $envelope;
$wrongSignature['signature_base64'] = base64_encode(str_repeat("\\0", SODIUM_CRYPTO_SIGN_BYTES));
checkTrustRoot('invalid detached root signature rejected',
    ($verifier->verify($payload, $wrongSignature, $anchors)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-006');

$alteredPayload = $payload;
$alteredPayload['policy_id'] = 'altered-policy';
checkTrustRoot('payload mutation rejected before root trust acceptance',
    $verifier->verify($alteredPayload, $envelope, $anchors)['status'] === 'IDENTITY_TRUST_REGISTRY_ROOT_SIGNATURE_REJECTED');

$unsupported = $envelope;
$unsupported['algorithm'] = 'RSA';
checkTrustRoot('unsupported root signature algorithm rejected',
    ($verifier->verify($payload, $unsupported, $anchors)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-004');

$missing = $envelope;
unset($missing['root_key_id']);
checkTrustRoot('missing root key identifier rejected',
    ($verifier->verify($payload, $missing, $anchors)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-004');

$inputPayloadBefore = $payload;
$inputEnvelopeBefore = $envelope;
$inputAnchorsBefore = $anchors;
$verifier->verify($payload, $envelope, $anchors);
checkTrustRoot('verification does not mutate payload envelope or anchor configuration',
    $payload === $inputPayloadBefore && $envelope === $inputEnvelopeBefore && $anchors === $inputAnchorsBefore);

$wrongAnchorId = $anchors;
$wrongAnchorId['ithink-root-2026-a']['key_id'] = 'different-id';
checkTrustRoot('anchor key identity must match exact configured map key',
    ($verifier->verify($payload, $envelope, $wrongAnchorId)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-005');

echo "\n=== IdentityTrustRegistryRootSignatureVerifier: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
