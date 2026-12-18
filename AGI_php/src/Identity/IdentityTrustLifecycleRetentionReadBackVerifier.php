<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

use Throwable;

/**
 * Compares a package retrieved by an external adapter with the exact package
 * bound by a provider-signed receipt.
 *
 * This class performs no retrieval and does not authenticate the transport.
 */
final class IdentityTrustLifecycleRetentionReadBackVerifier
{
    public function __construct(
        private readonly IdentityTrustLifecycleRetentionPackageBuilder $packageBuilder = new IdentityTrustLifecycleRetentionPackageBuilder(),
        private readonly IdentityTrustLifecycleRetentionReceiptVerifier $receiptVerifier = new IdentityTrustLifecycleRetentionReceiptVerifier(),
        private readonly IdentityTrustRegistrySnapshotCodec $codec = new IdentityTrustRegistrySnapshotCodec()
    ) {
    }

    /**
     * @param array<string,mixed> $expectedPackage
     * @param array<string,mixed> $retrievedPackage Already retrieved package object
     * @param array<string,mixed> $receiptEnvelope
     * @param array<string,mixed> $providerTrust
     * @return array<string,mixed>
     */
    public function verify(
        array $expectedPackage,
        array $retrievedPackage,
        array $receiptEnvelope,
        array $providerTrust
    ): array {
        $expectedCheck = $this->packageBuilder->verify($expectedPackage);
        if (($expectedCheck['status'] ?? null) !== 'IDENTITY_TRUST_RETENTION_PACKAGE_VERIFIED') {
            return $this->failure('IDV-RET-020', 'Expected package is invalid; read-back comparison cannot proceed.', [
                'expected_package_verification' => $expectedCheck,
            ]);
        }

        $retrievedCheck = $this->packageBuilder->verify($retrievedPackage);
        if (($retrievedCheck['status'] ?? null) !== 'IDENTITY_TRUST_RETENTION_PACKAGE_VERIFIED') {
            return $this->failure('IDV-RET-021', 'Retrieved package is invalid or internally inconsistent.', [
                'retrieved_package_verification' => $retrievedCheck,
            ]);
        }

        $receiptCheck = $this->receiptVerifier->verify($expectedPackage, $receiptEnvelope, $providerTrust);
        if (($receiptCheck['status'] ?? null) !== IdentityTrustLifecycleRetentionReceiptVerifier::SUCCESS) {
            return $this->failure('IDV-RET-023', 'Provider receipt does not authenticate the expected package.', [
                'receipt_verification' => $receiptCheck,
            ]);
        }

        try {
            $expectedDigest = hash('sha256', $this->codec->canonicalJson($expectedPackage));
            $retrievedDigest = hash('sha256', $this->codec->canonicalJson($retrievedPackage));
        } catch (Throwable) {
            return $this->failure('IDV-RET-021', 'Expected or retrieved package cannot be encoded as canonical JSON.');
        }

        if (!hash_equals($expectedDigest, $retrievedDigest)
            || !hash_equals($receiptCheck['package_sha256'], $retrievedDigest)) {
            return $this->failure('IDV-RET-022', 'Retrieved package bytes-as-canonical-object do not match the receipt-bound expected package.', [
                'expected_package_sha256' => $expectedDigest,
                'retrieved_package_sha256' => $retrievedDigest,
            ]);
        }

        return [
            'status' => 'IDENTITY_TRUST_RETENTION_READ_BACK_CONTENT_MATCHED',
            'provider_id' => $receiptCheck['provider_id'],
            'provider_key_id' => $receiptCheck['provider_key_id'],
            'storage_object_id' => $receiptCheck['storage_object_id'],
            'package_sha256' => $expectedDigest,
            'manifest_sha256' => $expectedCheck['manifest_sha256'],
            'report_sha256' => $expectedCheck['report_sha256'],
            'provider_signature_verified' => true,
            'receipt_package_bindings_verified' => true,
            'retrieved_package_integrity_verified' => true,
            'retrieved_content_matches_receipt_bound_package' => true,
            'retrieval_channel_authenticated' => false,
            'retrieval_time_trusted' => false,
            'future_availability_verified' => false,
            'retention_policy_enforcement_verified' => false,
            'input_mutated' => false,
            'limitations' => [
                'This verifier checks an already retrieved package; it does not perform the retrieval operation.',
                'The transport or retrieval channel is not authenticated by this class.',
                'The result establishes content equality at the time this supplied object was checked only.',
                'The result does not prove future availability, legal retention enforcement, WORM immutability, or trusted retrieval time.',
            ],
        ];
    }

    /** @param array<string,mixed> $extra
     * @return array<string,mixed>
     */
    private function failure(string $code, string $message, array $extra = []): array
    {
        return array_merge([
            'status' => 'IDENTITY_TRUST_RETENTION_READ_BACK_REJECTED',
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
            'retrieved_content_matches_receipt_bound_package' => false,
            'retrieval_channel_authenticated' => false,
            'future_availability_verified' => false,
            'input_mutated' => false,
        ], $extra);
    }
}
