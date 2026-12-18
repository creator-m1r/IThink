<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\IdentityCheckpointSignatureVerifier;

$passed = 0;
$failed = 0;
function checkSignature(string $name, bool $condition): void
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

$verifier = new IdentityCheckpointSignatureVerifier();
$keypair = sodium_crypto_sign_keypair();
$secretKey = sodium_crypto_sign_secretkey($keypair);
$publicKey = sodium_crypto_sign_publickey($keypair);

$checkpoint = [
    'checkpoint_format_version' => 1,
    'ledger_id' => 'identity-review-main',
    'record_count' => 2,
    'head_hash' => hash('sha256', 'ledger-head'),
    'captured_at' => '2026-12-18T19:06:00Z',
];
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
$checkpoint['checkpoint_sha256'] = hash('sha256', json_encode(
    $canonicalize($checkpoint),
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
));

$canonicalCheckpoint = json_encode(
    $canonicalize($checkpoint),
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
);
$signature = sodium_crypto_sign_detached($canonicalCheckpoint, $secretKey);
$envelope = [
    'signature_format_version' => 1,
    'algorithm' => 'Ed25519',
    'key_id' => 'test-key-2026-01',
    'signature_base64' => base64_encode($signature),
];
$trustedKeys = [
    'test-key-2026-01' => [
        'algorithm' => 'Ed25519',
        'status' => 'ACTIVE',
        'public_key_base64' => base64_encode($publicKey),
    ],
];

$valid = $verifier->verify($checkpoint, $envelope, $trustedKeys);
checkSignature('valid Ed25519 signature accepted', $valid['status'] === 'IDENTITY_CHECKPOINT_SIGNATURE_VERIFIED'
    && $valid['checkpoint_digest_verified'] === true
    && $valid['signature_verified'] === true
    && $valid['private_key_accessed'] === false);

$altered = $checkpoint;
$altered['record_count'] = 3;
$rejectedAltered = $verifier->verify($altered, $envelope, $trustedKeys);
checkSignature('modified checkpoint rejected before signature trust', 
    $rejectedAltered['status'] === 'IDENTITY_CHECKPOINT_SIGNATURE_REJECTED');

$unknown = $envelope;
$unknown['key_id'] = 'unknown-key';
$rejectedUnknown = $verifier->verify($checkpoint, $unknown, $trustedKeys);
checkSignature('unknown key ID rejected', 
    ($rejectedUnknown['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-SIG-002');

$revokedKeys = $trustedKeys;
$revokedKeys['test-key-2026-01']['status'] = 'REVOKED';
$rejectedRevoked = $verifier->verify($checkpoint, $envelope, $revokedKeys);
checkSignature('revoked key rejected', 
    ($rejectedRevoked['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-SIG-002');

$wrongSignature = $envelope;
$wrongSignature['signature_base64'] = base64_encode(random_bytes(SODIUM_CRYPTO_SIGN_BYTES));
$rejectedSignature = $verifier->verify($checkpoint, $wrongSignature, $trustedKeys);
checkSignature('invalid signature bytes rejected', 
    ($rejectedSignature['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-SIG-004');

$wrongAlgorithm = $envelope;
$wrongAlgorithm['algorithm'] = 'RSA';
$rejectedAlgorithm = $verifier->verify($checkpoint, $wrongAlgorithm, $trustedKeys);
checkSignature('unsupported algorithm rejected', 
    ($rejectedAlgorithm['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-SIG-003');

$badDigest = $checkpoint;
$badDigest['checkpoint_sha256'] = str_repeat('0', 64);
$rejectedDigest = $verifier->verify($badDigest, $envelope, $trustedKeys);
checkSignature('invalid checkpoint digest rejected', 
    ($rejectedDigest['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-SIG-001');

echo "\n=== IdentityCheckpointSignatureVerifier: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
