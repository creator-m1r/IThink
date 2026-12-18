<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

use Throwable;

/**
 * Verifies Ed25519 signatures over canonical identity checkpoint payloads.
 *
 * The verifier receives public keys from an external trust registry. It never
 * reads private keys, signs checkpoints, changes key status, or persists trust.
 */
final class IdentityCheckpointSignatureVerifier
{
    /**
     * @param array<string,mixed> $checkpoint
     * @param array<string,mixed> $envelope
     * @param array<string,array<string,mixed>> $trustedKeys keyed by exact key ID
     * @return array<string,mixed>
     */
    public function verify(array $checkpoint, array $envelope, array $trustedKeys): array
    {
        if (!function_exists('sodium_crypto_sign_verify_detached')) {
            return $this->failure('IDV-SIG-005', 'The PHP sodium extension is unavailable; signature verification cannot be performed.');
        }

        foreach (['checkpoint_format_version', 'ledger_id', 'record_count', 'head_hash', 'captured_at', 'checkpoint_sha256'] as $field) {
            if (!array_key_exists($field, $checkpoint)) {
                return $this->failure('IDV-SIG-001', 'Checkpoint is missing required field: ' . $field);
            }
        }

        if ($checkpoint['checkpoint_format_version'] !== 1
            || !is_string($checkpoint['ledger_id'])
            || $checkpoint['ledger_id'] === ''
            || !is_int($checkpoint['record_count'])
            || $checkpoint['record_count'] < 0
            || !is_string($checkpoint['head_hash'])
            || !$this->isSha256($checkpoint['head_hash'])
            || !is_string($checkpoint['captured_at'])
            || !$this->validTimestamp($checkpoint['captured_at'])
            || !is_string($checkpoint['checkpoint_sha256'])
            || !$this->isSha256($checkpoint['checkpoint_sha256'])) {
            return $this->failure('IDV-SIG-001', 'Checkpoint payload fields are malformed or unsupported.');
        }

        $unsignedCheckpoint = $checkpoint;
        unset($unsignedCheckpoint['checkpoint_sha256']);
        try {
            $expectedDigest = hash('sha256', $this->canonicalJson($unsignedCheckpoint));
        } catch (Throwable) {
            return $this->failure('IDV-SIG-001', 'Checkpoint cannot be encoded as canonical JSON.');
        }
        if (!hash_equals($expectedDigest, $checkpoint['checkpoint_sha256'])) {
            return $this->failure('IDV-SIG-001', 'Checkpoint SHA-256 digest is invalid.');
        }

        foreach (['signature_format_version', 'algorithm', 'key_id', 'signature_base64'] as $field) {
            if (!array_key_exists($field, $envelope)) {
                return $this->failure('IDV-SIG-001', 'Signature envelope is missing field: ' . $field);
            }
        }
        if ($envelope['signature_format_version'] !== 1
            || $envelope['algorithm'] !== 'Ed25519'
            || !is_string($envelope['key_id'])
            || $envelope['key_id'] === ''
            || !is_string($envelope['signature_base64'])) {
            return $this->failure('IDV-SIG-003', 'Signature envelope format or algorithm is unsupported.');
        }

        $keyId = $envelope['key_id'];
        if (!array_key_exists($keyId, $trustedKeys)) {
            return $this->failure('IDV-SIG-002', 'Signature key ID is not present in the supplied trusted-key registry.');
        }

        $keyRecord = $trustedKeys[$keyId];
        if (!is_array($keyRecord)
            || ($keyRecord['algorithm'] ?? null) !== 'Ed25519'
            || ($keyRecord['status'] ?? null) !== 'ACTIVE'
            || !is_string($keyRecord['public_key_base64'] ?? null)) {
            return $this->failure('IDV-SIG-002', 'Trusted-key record is malformed, revoked, or not active for Ed25519 verification.');
        }

        $publicKey = base64_decode($keyRecord['public_key_base64'], true);
        $signature = base64_decode($envelope['signature_base64'], true);
        if (!is_string($publicKey)
            || strlen($publicKey) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES
            || !is_string($signature)
            || strlen($signature) !== SODIUM_CRYPTO_SIGN_BYTES) {
            return $this->failure('IDV-SIG-004', 'Decoded public key or signature has an invalid length or encoding.');
        }

        try {
            $message = $this->canonicalJson($checkpoint);
            $valid = sodium_crypto_sign_verify_detached($signature, $message, $publicKey);
        } catch (Throwable) {
            return $this->failure('IDV-SIG-004', 'Signature verification could not process the supplied cryptographic material.');
        }

        if (!$valid) {
            return $this->failure('IDV-SIG-004', 'Ed25519 signature does not match the canonical checkpoint payload.');
        }

        return [
            'status' => 'IDENTITY_CHECKPOINT_SIGNATURE_VERIFIED',
            'ledger_id' => $checkpoint['ledger_id'],
            'key_id' => $keyId,
            'algorithm' => 'Ed25519',
            'checkpoint_digest_verified' => true,
            'signature_verified' => true,
            'private_key_accessed' => false,
            'trust_registry_source_authenticated' => false,
            'limitations' => [
                'The caller supplied the trusted-key registry; this verifier does not authenticate the registry source or its distribution channel.',
                'Key activation, revocation, rotation, custody, and historical validity are governance responsibilities outside this class.',
                'A valid signature authenticates the signed bytes under the supplied public key; it does not by itself prove that the ledger state is correct. The caller must also compare the checkpoint with the SQL ledger using the integrity monitor.',
                'The checkpoint captured_at value is signed data, not a trusted timestamp authority assertion.',
            ],
        ];
    }

    /** @param array<string,mixed> $payload */
    private function canonicalJson(array $payload): string
    {
        return json_encode(
            $this->canonicalize($payload),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }

    /** @param mixed $value
     *  @return mixed
     */
    private function canonicalize($value)
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map(fn($item) => $this->canonicalize($item), $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $item) {
            $value[$key] = $this->canonicalize($item);
        }
        return $value;
    }

    private function isSha256(string $value): bool
    {
        return preg_match('/^[a-f0-9]{64}$/D', $value) === 1;
    }

    private function validTimestamp(string $value): bool
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/D', $value) !== 1) {
            return false;
        }
        try {
            $date = new \DateTimeImmutable($value);
            $errors = \DateTimeImmutable::getLastErrors();
            return $date !== false && ($errors === false
                || (($errors['warning_count'] ?? 0) === 0 && ($errors['error_count'] ?? 0) === 0));
        } catch (Throwable) {
            return false;
        }
    }

    /** @return array<string,mixed> */
    private function failure(string $code, string $message): array
    {
        return [
            'status' => 'IDENTITY_CHECKPOINT_SIGNATURE_REJECTED',
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
            'signature_verified' => false,
            'private_key_accessed' => false,
        ];
    }
}
