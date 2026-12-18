<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

use DateTimeImmutable;
use Throwable;

/**
 * Verifies an external storage provider's signed retention receipt and binds
 * it to an exact deterministic retention package.
 *
 * The provider trust configuration must be provisioned independently.
 * A valid receipt authenticates a provider statement; it does not prove
 * trusted time, durable retention, or future object availability.
 */
final class IdentityTrustLifecycleRetentionReceiptVerifier
{
    public const SUCCESS = 'IDENTITY_TRUST_RETENTION_RECEIPT_SIGNATURE_AND_BINDINGS_VERIFIED';

    public function __construct(
        private readonly IdentityTrustLifecycleRetentionPackageBuilder $packageBuilder = new IdentityTrustLifecycleRetentionPackageBuilder(),
        private readonly IdentityTrustRegistrySnapshotCodec $codec = new IdentityTrustRegistrySnapshotCodec()
    ) {
    }

    /**
     * @param array<string,mixed> $package
     * @param array<string,mixed> $envelope
     * @param array<string,mixed> $providerTrust Independently provisioned provider trust configuration
     * @return array<string,mixed>
     */
    public function verify(array $package, array $envelope, array $providerTrust): array
    {
        if (!function_exists('sodium_crypto_sign_verify_detached')) {
            return $this->failure('IDV-RET-010', 'The PHP sodium extension is unavailable; receipt signature verification cannot be performed.');
        }

        $packageCheck = $this->packageBuilder->verify($package);
        if (($packageCheck['status'] ?? null) !== 'IDENTITY_TRUST_RETENTION_PACKAGE_VERIFIED') {
            return $this->failure('IDV-RET-011', 'Retention receipt cannot be evaluated against an invalid package.', [
                'package_verification' => $packageCheck,
            ]);
        }

        $receipt = $envelope['receipt'] ?? null;
        $signatureEnvelope = $envelope['signature'] ?? null;
        if (!is_array($receipt) || !is_array($signatureEnvelope)) {
            return $this->failure('IDV-RET-012', 'Receipt envelope must contain receipt and signature objects.');
        }

        $required = [
            'receipt_format_version',
            'receipt_status',
            'provider_id',
            'storage_object_id',
            'package_sha256',
            'manifest_sha256',
            'report_sha256',
            'report_object_sha256',
            'retention_policy_id',
            'stored_at',
            'retention_until',
        ];
        foreach ($required as $field) {
            if (!array_key_exists($field, $receipt)) {
                return $this->failure('IDV-RET-012', 'Receipt is missing required field: ' . $field);
            }
        }

        foreach (['signature_format_version', 'algorithm', 'key_id', 'signature_base64'] as $field) {
            if (!array_key_exists($field, $signatureEnvelope)) {
                return $this->failure('IDV-RET-012', 'Receipt signature envelope is missing field: ' . $field);
            }
        }

        if ($receipt['receipt_format_version'] !== 1
            || $receipt['receipt_status'] !== 'ACCEPTED'
            || !$this->validIdentifier($receipt['provider_id'])
            || !$this->validIdentifier($receipt['storage_object_id'])
            || !$this->isSha256($receipt['package_sha256'])
            || !$this->isSha256($receipt['manifest_sha256'])
            || !$this->isSha256($receipt['report_sha256'])
            || !$this->isSha256($receipt['report_object_sha256'])
            || !$this->validIdentifier($receipt['retention_policy_id'])
            || !$this->validTimestamp($receipt['stored_at'])
            || !($receipt['retention_until'] === null || (is_string($receipt['retention_until']) && $this->validTimestamp($receipt['retention_until'])))) {
            return $this->failure('IDV-RET-012', 'Receipt contains malformed, unsupported, or inconsistent fields.');
        }

        if (is_string($receipt['retention_until'])
            && (new DateTimeImmutable($receipt['retention_until'])) < (new DateTimeImmutable($receipt['stored_at']))) {
            return $this->failure('IDV-RET-012', 'Retention-until timestamp cannot precede the provider-stated stored-at timestamp.');
        }

        if ($signatureEnvelope['signature_format_version'] !== 1
            || $signatureEnvelope['algorithm'] !== 'Ed25519'
            || !$this->validIdentifier($signatureEnvelope['key_id'])
            || !is_string($signatureEnvelope['signature_base64'])) {
            return $this->failure('IDV-RET-012', 'Receipt signature envelope is malformed or unsupported.');
        }

        $manifest = $package['manifest'];
        try {
            $packageSha256 = hash('sha256', $this->codec->canonicalJson($package));
            $signedReceipt = $this->codec->canonicalJson($receipt);
        } catch (Throwable) {
            return $this->failure('IDV-RET-012', 'Receipt or package cannot be encoded as canonical JSON.');
        }

        $expectedBindings = [
            'provider_id' => $providerTrust['provider_id'] ?? null,
            'package_sha256' => $packageSha256,
            'manifest_sha256' => $manifest['manifest_sha256'],
            'report_sha256' => $manifest['report_sha256'],
            'report_object_sha256' => $manifest['report_object_sha256'],
            'retention_policy_id' => $manifest['retention_policy_id'],
        ];
        foreach ($expectedBindings as $field => $expected) {
            if (!is_string($expected) || !hash_equals($expected, (string) ($receipt[$field] ?? ''))) {
                return $this->failure('IDV-RET-013', 'Receipt binding mismatch for field: ' . $field);
            }
        }

        if (($providerTrust['status'] ?? null) !== 'ACTIVE'
            || !is_array($providerTrust['keys'] ?? null)) {
            return $this->failure('IDV-RET-014', 'Provider trust configuration is missing, inactive, or malformed.');
        }

        $providerId = $receipt['provider_id'];
        $keyId = $signatureEnvelope['key_id'];
        if (!array_key_exists($keyId, $providerTrust['keys'])) {
            return $this->failure('IDV-RET-014', 'Receipt signing key is not present in the independently provisioned provider trust configuration.');
        }
        $key = $providerTrust['keys'][$keyId];
        if (!is_array($key)
            || ($key['key_id'] ?? null) !== $keyId
            || ($key['algorithm'] ?? null) !== 'Ed25519'
            || ($key['status'] ?? null) !== 'ACTIVE'
            || !is_string($key['public_key_base64'] ?? null)
            || !$this->isSha256($key['public_key_sha256'] ?? null)) {
            return $this->failure('IDV-RET-014', 'Provider signing key is malformed, inactive, or not authorized for Ed25519.');
        }

        $publicKey = base64_decode($key['public_key_base64'], true);
        $signature = base64_decode($signatureEnvelope['signature_base64'], true);
        if (!is_string($publicKey)
            || strlen($publicKey) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES
            || !hash_equals(hash('sha256', $publicKey), $key['public_key_sha256'])
            || !is_string($signature)
            || strlen($signature) !== SODIUM_CRYPTO_SIGN_BYTES) {
            return $this->failure('IDV-RET-014', 'Provider public-key fingerprint or signature encoding is invalid.');
        }

        try {
            $signatureValid = sodium_crypto_sign_verify_detached($signature, $signedReceipt, $publicKey);
        } catch (Throwable) {
            return $this->failure('IDV-RET-015', 'Ed25519 receipt signature verification failed to execute.');
        }
        if (!$signatureValid) {
            return $this->failure('IDV-RET-015', 'Provider signature does not authenticate the canonical receipt.');
        }

        return [
            'status' => self::SUCCESS,
            'provider_id' => $providerId,
            'provider_key_id' => $keyId,
            'storage_object_id' => $receipt['storage_object_id'],
            'package_sha256' => $packageSha256,
            'manifest_sha256' => $manifest['manifest_sha256'],
            'report_sha256' => $manifest['report_sha256'],
            'retention_policy_id' => $manifest['retention_policy_id'],
            'provider_signature_verified' => true,
            'receipt_package_bindings_verified' => true,
            'trusted_timestamp_verified' => false,
            'retention_policy_enforcement_verified' => false,
            'object_retrieval_verified' => false,
            'provider_trust_source_independent' => false,
            'provider_trust_source_independence_required' => true,
            'input_mutated' => false,
            'limitations' => [
                'The signature authenticates the receipt under the provider key supplied by the caller; provider trust bootstrap is outside this verifier.',
                'stored_at and retention_until are provider statements, not trusted timestamp evidence.',
                'The receipt does not prove that the provider will retain the object until retention_until or that the object can be retrieved later.',
                'No retrieval challenge, periodic availability check, WORM enforcement proof, legal hold proof, or independent transparency log is performed.',
                'Provider key revocation history and historical signature-validity policy must be evaluated by an external trust-governance layer.',
            ],
        ];
    }

    private function validIdentifier(string $value): bool
    {
        return strlen($value) <= 128
            && preg_match('/^[A-Za-z0-9][A-Za-z0-9._:-]*$/D', $value) === 1;
    }

    private function isSha256($value): bool
    {
        return is_string($value) && preg_match('/^[a-f0-9]{64}$/D', $value) === 1;
    }

    private function validTimestamp(string $value): bool
    {
        try {
            $date = new DateTimeImmutable($value);
            $errors = DateTimeImmutable::getLastErrors();
            return $date->format('Y-m-d\TH:i:sP') !== ''
                && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
                && preg_match('/(?:Z|[+-][0-9]{2}:[0-9]{2})$/D', $value) === 1;
        } catch (Throwable) {
            return false;
        }
    }

    /** @param array<string,mixed> $extra
     * @return array<string,mixed>
     */
    private function failure(string $code, string $message, array $extra = []): array
    {
        return array_merge([
            'status' => 'IDENTITY_TRUST_RETENTION_RECEIPT_REJECTED',
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
            'provider_signature_verified' => false,
            'receipt_package_bindings_verified' => false,
            'trusted_timestamp_verified' => false,
            'input_mutated' => false,
        ], $extra);
    }
}
