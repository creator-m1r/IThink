<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

use Throwable;

/**
 * Authenticates trust-registry snapshot payloads against independently
 * configured Ed25519 root trust anchors.
 *
 * The snapshot cannot introduce or replace its own root trust anchor.
 * Snapshot-chain continuity and lifecycle-event replay are separate gates.
 */
final class IdentityTrustRegistryRootSignatureVerifier
{
    public const SUCCESS = 'IDENTITY_TRUST_REGISTRY_ROOT_SIGNATURE_VERIFIED';

    public function __construct(
        private readonly IdentityTrustRegistrySnapshotCodec $codec = new IdentityTrustRegistrySnapshotCodec()
    ) {
    }

    /**
     * @param array<string,mixed> $payload Complete sealed registry payload
     * @param array<string,mixed> $envelope Root signature envelope
     * @param array<string,array<string,mixed>> $configuredRootAnchors Externally configured anchors keyed by exact key ID
     * @return array<string,mixed>
     */
    public function verify(array $payload, array $envelope, array $configuredRootAnchors): array
    {
        if (!function_exists('sodium_crypto_sign_verify_detached')) {
            return $this->failure('IDV-TR-020', 'The PHP sodium extension is unavailable; root signature verification cannot be performed.');
        }

        $payloadResult = $this->codec->validatePayload($payload);
        if (($payloadResult['status'] ?? null) !== 'IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID') {
            return [
                'status' => 'IDENTITY_TRUST_REGISTRY_ROOT_SIGNATURE_REJECTED',
                'payload_validation' => $payloadResult,
                'payload_digest_verified' => false,
                'root_signature_verified' => false,
                'root_anchor_source_independent' => false,
            ];
        }

        foreach (['signature_format_version', 'algorithm', 'root_key_id', 'signature_base64'] as $field) {
            if (!array_key_exists($field, $envelope)) {
                return $this->failure('IDV-TR-004', 'Root signature envelope is missing required field: ' . $field);
            }
        }

        if ($envelope['signature_format_version'] !== 1
            || $envelope['algorithm'] !== 'Ed25519'
            || !is_string($envelope['root_key_id'])
            || !$this->validIdentifier($envelope['root_key_id'])
            || !is_string($envelope['signature_base64'])) {
            return $this->failure('IDV-TR-004', 'Root signature envelope is malformed or uses an unsupported format.');
        }

        $rootKeyId = $envelope['root_key_id'];
        if (!array_key_exists($rootKeyId, $configuredRootAnchors)) {
            return $this->failure('IDV-TR-005', 'Root key ID is not present in the independently configured trust-anchor set.');
        }

        $anchor = $configuredRootAnchors[$rootKeyId];
        if (!is_array($anchor)
            || ($anchor['key_id'] ?? null) !== $rootKeyId
            || ($anchor['algorithm'] ?? null) !== 'Ed25519'
            || ($anchor['status'] ?? null) !== 'ACTIVE'
            || !is_string($anchor['public_key_base64'] ?? null)
            || !is_string($anchor['public_key_sha256'] ?? null)
            || !$this->isSha256($anchor['public_key_sha256'])) {
            return $this->failure('IDV-TR-005', 'Configured root trust anchor is malformed, inactive, or not authorized for Ed25519.');
        }

        $publicKey = base64_decode($anchor['public_key_base64'], true);
        $signature = base64_decode($envelope['signature_base64'], true);
        if (!is_string($publicKey)
            || strlen($publicKey) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES
            || !hash_equals(hash('sha256', $publicKey), $anchor['public_key_sha256'])
            || !is_string($signature)
            || strlen($signature) !== SODIUM_CRYPTO_SIGN_BYTES) {
            return $this->failure('IDV-TR-005', 'Configured root public key fingerprint, encoding, or signature encoding is invalid.');
        }

        try {
            // The signature covers the complete payload, including its digest.
            $message = $this->codec->canonicalJson($payload);
            $valid = sodium_crypto_sign_verify_detached($signature, $message, $publicKey);
        } catch (Throwable) {
            return $this->failure('IDV-TR-006', 'Root signature verification could not process the canonical payload or cryptographic material.');
        }

        if (!$valid) {
            return $this->failure('IDV-TR-006', 'Ed25519 root signature does not match the canonical trust-registry payload.');
        }

        return [
            'status' => self::SUCCESS,
            'registry_id' => $payload['registry_id'],
            'sequence' => $payload['sequence'],
            'root_key_id' => $rootKeyId,
            'algorithm' => 'Ed25519',
            'payload_digest_verified' => true,
            'root_signature_verified' => true,
            'root_anchor_source_independent' => true,
            'snapshot_chain_verified' => false,
            'key_lifecycle_verified' => false,
            'input_mutated' => false,
            'limitations' => [
                'The root trust anchor was supplied by the caller and must be provisioned independently of the registry snapshot.',
                'This verifier does not establish registry snapshot sequence continuity, predecessor linkage, fork absence, or historical-prefix preservation.',
                'This verifier does not replay key lifecycle events or determine checkpoint-signing key authorization.',
                'The registry created_at field remains a publisher claim and is not trusted timestamp evidence.',
                'A valid root signature authenticates the payload under the configured root key; it does not prove that the configured root key was bootstrapped correctly.',
            ],
        ];
    }

    private function validIdentifier(string $value): bool
    {
        return strlen($value) <= 128
            && preg_match('/^[A-Za-z0-9][A-Za-z0-9._:-]*$/D', $value) === 1;
    }

    private function isSha256(string $value): bool
    {
        return preg_match('/^[a-f0-9]{64}$/D', $value) === 1;
    }

    /** @return array<string,mixed> */
    private function failure(string $code, string $message): array
    {
        return [
            'status' => 'IDENTITY_TRUST_REGISTRY_ROOT_SIGNATURE_REJECTED',
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
            'payload_digest_verified' => false,
            'root_signature_verified' => false,
            'root_anchor_source_independent' => false,
            'input_mutated' => false,
        ];
    }
}
