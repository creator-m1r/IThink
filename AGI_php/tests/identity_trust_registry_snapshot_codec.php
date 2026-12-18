<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\IdentityTrustRegistrySnapshotCodec;

$codec = new IdentityTrustRegistrySnapshotCodec();
$passed = 0;
$failed = 0;

function checkTrustCodec(string $name, bool $condition): void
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
    fwrite(STDERR, "FAIL ext-sodium is required for Ed25519 fixture generation.\n");
    exit(1);
}

$keypair = sodium_crypto_sign_keypair();
$publicKey = sodium_crypto_sign_publickey($keypair);
$publicKeyBase64 = base64_encode($publicKey);

$base = [
    'registry_format_version' => 1,
    'registry_id' => 'ithink-identity-trust',
    'sequence' => 0,
    'previous_snapshot_sha256' => null,
    'created_at' => '2026-12-18T18:00:00Z',
    'policy_id' => 'identity-checkpoint-policy-v1',
    'keys' => [[
        'key_id' => 'checkpoint-key-2026-01',
        'algorithm' => 'Ed25519',
        'public_key_base64' => $publicKeyBase64,
        'public_key_sha256' => hash('sha256', $publicKey),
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

$sealed = $codec->sealPayload($base);
checkTrustCodec('valid genesis payload seals', $sealed['status'] === 'IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID');
$payload = $sealed['payload'] ?? [];
checkTrustCodec('payload digest verifies', $codec->validatePayload($payload)['payload_digest_verified'] ?? false);
checkTrustCodec('genesis sequence requires null predecessor', array_key_exists('previous_snapshot_sha256', $payload) && $payload['previous_snapshot_sha256'] === null);

$reordered = $base;
$reordered = [
    'events' => $base['events'],
    'keys' => $base['keys'],
    'policy_id' => $base['policy_id'],
    'created_at' => $base['created_at'],
    'previous_snapshot_sha256' => $base['previous_snapshot_sha256'],
    'sequence' => $base['sequence'],
    'registry_id' => $base['registry_id'],
    'registry_format_version' => $base['registry_format_version'],
];
checkTrustCodec('canonical JSON ignores associative key insertion order',
    $codec->canonicalJson($base) === $codec->canonicalJson($reordered));

$changedListOrder = $base;
$changedListOrder['events'][] = $base['events'][0];
checkTrustCodec('canonical JSON preserves list order and multiplicity',
    $codec->canonicalJson($base) !== $codec->canonicalJson($changedListOrder));

$missing = $base;
unset($missing['policy_id']);
checkTrustCodec('missing required field rejected', $codec->sealPayload($missing)['status'] === 'IDENTITY_TRUST_REGISTRY_PAYLOAD_REJECTED');

$unsupported = $base;
$unsupported['registry_format_version'] = 2;
checkTrustCodec('unsupported format version rejected',
    ($codec->sealPayload($unsupported)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-002');

$badTimestamp = $base;
$badTimestamp['created_at'] = '2026-02-30T12:00:00Z';
checkTrustCodec('impossible calendar date rejected',
    $codec->sealPayload($badTimestamp)['status'] === 'IDENTITY_TRUST_REGISTRY_PAYLOAD_REJECTED');

$badPredecessor = $base;
$badPredecessor['sequence'] = 1;
checkTrustCodec('non-genesis sequence requires predecessor digest',
    $codec->sealPayload($badPredecessor)['status'] === 'IDENTITY_TRUST_REGISTRY_PAYLOAD_REJECTED');

$badKeyFingerprint = $base;
$badKeyFingerprint['keys'][0]['public_key_sha256'] = str_repeat('0', 64);
checkTrustCodec('incorrect public-key fingerprint rejected',
    ($codec->sealPayload($badKeyFingerprint)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-010');

$badKeyLength = $base;
$badKeyLength['keys'][0]['public_key_base64'] = base64_encode('short');
$badKeyLength['keys'][0]['public_key_sha256'] = hash('sha256', 'short');
checkTrustCodec('incorrect Ed25519 public-key length rejected',
    ($codec->sealPayload($badKeyLength)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-010');

$duplicateKey = $base;
$duplicateKey['keys'][] = $base['keys'][0];
checkTrustCodec('duplicate key identifier rejected',
    ($codec->sealPayload($duplicateKey)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-011');

$duplicateEvent = $base;
$duplicateEvent['events'][] = $base['events'][0];
checkTrustCodec('duplicate lifecycle event identifier rejected',
    ($codec->sealPayload($duplicateEvent)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-011');

$unknownKeyEvent = $base;
$unknownKeyEvent['events'][0]['key_id'] = 'not-registered';
checkTrustCodec('event referencing unknown key rejected',
    ($codec->sealPayload($unknownKeyEvent)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-012');

$unknownEventType = $base;
$unknownEventType['events'][0]['event_type'] = 'KEY_MAGICALLY_TRUSTED';
checkTrustCodec('unknown lifecycle event type rejected',
    ($codec->sealPayload($unknownEventType)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-012');

$mutatedPayload = $payload;
$mutatedPayload['keys'][0]['purpose'] = 'UNRESTRICTED';
checkTrustCodec('post-seal payload mutation rejected by digest and schema',
    $codec->validatePayload($mutatedPayload)['status'] === 'IDENTITY_TRUST_REGISTRY_PAYLOAD_REJECTED');

$inputBefore = $base;
$codec->sealPayload($base);
checkTrustCodec('sealing does not mutate caller input', $base === $inputBefore);

$invalidDigest = $payload;
$invalidDigest['registry_payload_sha256'] = str_repeat('f', 64);
checkTrustCodec('incorrect payload digest rejected',
    ($codec->validatePayload($invalidDigest)['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-TR-003');

$validLaterSequence = $base;
$validLaterSequence['sequence'] = 1;
$validLaterSequence['previous_snapshot_sha256'] = hash('sha256', 'prior-snapshot');
$validLaterSequence['keys'][0]['introduced_in_sequence'] = 0;
$validLaterSequence['events'][0]['introduced_in_sequence'] = 0;
checkTrustCodec('later sequence with predecessor digest accepted structurally',
    $codec->sealPayload($validLaterSequence)['status'] === 'IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID');

echo "\n=== IdentityTrustRegistrySnapshotCodec: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
