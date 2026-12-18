<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

use Throwable;

/**
 * Coordinates LC-08 storage adapter calls while keeping content verification
 * in the LC-07 package, receipt, and read-back verifiers.
 *
 * No automatic retry is performed: retry policy belongs to the adapter and
 * its provider-specific idempotency contract.
 */
final class IdentityTrustLifecycleRetentionTransportCoordinator
{
    public function __construct(
        private readonly IdentityTrustLifecycleRetentionPackageBuilder $packageBuilder = new IdentityTrustLifecycleRetentionPackageBuilder(),
        private readonly IdentityTrustLifecycleRetentionReceiptVerifier $receiptVerifier = new IdentityTrustLifecycleRetentionReceiptVerifier(),
        private readonly IdentityTrustLifecycleRetentionReadBackVerifier $readBackVerifier = new IdentityTrustLifecycleRetentionReadBackVerifier(),
        private readonly IdentityTrustRegistrySnapshotCodec $codec = new IdentityTrustRegistrySnapshotCodec()
    ) {
    }

    /**
     * Validate, submit once, and authenticate the returned provider receipt.
     *
     * The idempotency key is deterministic for the exact canonical package.
     * It is a request-deduplication key, not a secret or authentication token.
     *
     * @param array<string,mixed> $package
     * @param array<string,mixed> $providerTrust
     * @return array<string,mixed>
     */
    public function store(
        array $package,
        IdentityTrustLifecycleRetentionStorageAdapterInterface $adapter,
        array $providerTrust
    ): array {
        $packageCheck = $this->packageBuilder->verify($package);
        if (($packageCheck['status'] ?? null) !== 'IDENTITY_TRUST_RETENTION_PACKAGE_VERIFIED') {
            return $this->failure('IDV-RET-030', 'Invalid package rejected before any adapter call.', [
                'package_verification' => $packageCheck,
                'adapter_called' => false,
            ]);
        }

        try {
            $packageDigest = hash('sha256', $this->codec->canonicalJson($package));
        } catch (Throwable) {
            return $this->failure('IDV-RET-030', 'Package canonicalization failed before adapter call.', [
                'adapter_called' => false,
            ]);
        }

        $idempotencyKey = 'ithink-retention-v1-' . $packageDigest;
        try {
            $receiptEnvelope = $adapter->putPackage($package, $idempotencyKey);
        } catch (Throwable $exception) {
            return $this->failure('IDV-RET-031', 'Storage adapter submission failed or returned an exception.', [
                'adapter_called' => true,
                'idempotency_key' => $idempotencyKey,
                'exception_class' => get_class($exception),
                'exception_message' => $exception->getMessage(),
                'automatic_retry_performed' => false,
            ]);
        }

        if (!is_array($receiptEnvelope)) {
            return $this->failure('IDV-RET-032', 'Storage adapter returned a malformed receipt envelope.', [
                'adapter_called' => true,
                'idempotency_key' => $idempotencyKey,
            ]);
        }

        $receiptCheck = $this->receiptVerifier->verify($package, $receiptEnvelope, $providerTrust);
        if (($receiptCheck['status'] ?? null) !== IdentityTrustLifecycleRetentionReceiptVerifier::SUCCESS) {
            return $this->failure('IDV-RET-033', 'Provider receipt rejected; storage acceptance is not established by IThink.', [
                'adapter_called' => true,
                'idempotency_key' => $idempotencyKey,
                'receipt_verification' => $receiptCheck,
            ]);
        }

        return [
            'status' => 'IDENTITY_TRUST_RETENTION_TRANSPORT_SUBMISSION_RECEIPT_VERIFIED',
            'idempotency_key' => $idempotencyKey,
            'package_sha256' => $packageDigest,
            'provider_id' => $receiptCheck['provider_id'],
            'provider_key_id' => $receiptCheck['provider_key_id'],
            'storage_object_id' => $receiptCheck['storage_object_id'],
            'receipt_envelope' => $receiptEnvelope,
            'provider_signature_verified' => true,
            'receipt_package_bindings_verified' => true,
            'adapter_called' => true,
            'automatic_retry_performed' => false,
            'transport_channel_authenticated' => false,
            'trusted_timestamp_verified' => false,
            'retention_policy_enforcement_verified' => false,
            'object_read_back_verified' => false,
            'input_mutated' => false,
            'limitations' => [
                'The adapter call was made once by this coordinator; retry and idempotency durability are adapter responsibilities.',
                'The signed receipt is verified under caller-supplied provider trust; trust bootstrap remains external.',
                'This result does not authenticate the transport channel or prove trusted time, durable retention, or object retrieval.',
            ],
        ];
    }

    /**
     * Retrieve the object named by a verified receipt and compare it with the
     * exact package bound by that receipt.
     *
     * @param array<string,mixed> $expectedPackage
     * @param array<string,mixed> $receiptEnvelope
     * @param array<string,mixed> $providerTrust
     * @return array<string,mixed>
     */
    public function readBack(
        array $expectedPackage,
        array $receiptEnvelope,
        IdentityTrustLifecycleRetentionStorageAdapterInterface $adapter,
        array $providerTrust
    ): array {
        $receiptCheck = $this->receiptVerifier->verify($expectedPackage, $receiptEnvelope, $providerTrust);
        if (($receiptCheck['status'] ?? null) !== IdentityTrustLifecycleRetentionReceiptVerifier::SUCCESS) {
            return $this->failure('IDV-RET-034', 'Receipt rejected before retrieval; adapter was not called.', [
                'adapter_called' => false,
                'receipt_verification' => $receiptCheck,
            ]);
        }

        try {
            $retrievedPackage = $adapter->getPackage($receiptCheck['storage_object_id']);
        } catch (Throwable $exception) {
            return $this->failure('IDV-RET-035', 'Storage adapter retrieval failed or returned an exception.', [
                'adapter_called' => true,
                'storage_object_id' => $receiptCheck['storage_object_id'],
                'exception_class' => get_class($exception),
                'exception_message' => $exception->getMessage(),
            ]);
        }

        if (!is_array($retrievedPackage)) {
            return $this->failure('IDV-RET-036', 'Storage adapter returned a malformed retrieved package.', [
                'adapter_called' => true,
                'storage_object_id' => $receiptCheck['storage_object_id'],
            ]);
        }

        $readBackCheck = $this->readBackVerifier->verify(
            $expectedPackage,
            $retrievedPackage,
            $receiptEnvelope,
            $providerTrust
        );
        if (($readBackCheck['status'] ?? null) !== 'IDENTITY_TRUST_RETENTION_READ_BACK_CONTENT_MATCHED') {
            return $this->failure('IDV-RET-037', 'Retrieved content does not match the receipt-bound package.', [
                'adapter_called' => true,
                'storage_object_id' => $receiptCheck['storage_object_id'],
                'read_back_verification' => $readBackCheck,
            ]);
        }

        return [
            'status' => 'IDENTITY_TRUST_RETENTION_TRANSPORT_READ_BACK_VERIFIED',
            'provider_id' => $receiptCheck['provider_id'],
            'provider_key_id' => $receiptCheck['provider_key_id'],
            'storage_object_id' => $receiptCheck['storage_object_id'],
            'package_sha256' => $readBackCheck['package_sha256'],
            'provider_signature_verified' => true,
            'receipt_package_bindings_verified' => true,
            'retrieved_content_matches_receipt_bound_package' => true,
            'adapter_called' => true,
            'transport_channel_authenticated' => false,
            'retrieval_time_trusted' => false,
            'future_availability_verified' => false,
            'retention_policy_enforcement_verified' => false,
            'input_mutated' => false,
            'limitations' => [
                'This operation verifies the object returned by the adapter at this invocation only.',
                'The coordinator does not authenticate the transport channel or establish trusted retrieval time.',
                'A successful read-back does not prove future availability, immutability, or legal retention enforcement.',
            ],
        ];
    }

    /** @param array<string,mixed> $extra
     * @return array<string,mixed>
     */
    private function failure(string $code, string $message, array $extra = []): array
    {
        return array_merge([
            'status' => 'IDENTITY_TRUST_RETENTION_TRANSPORT_REJECTED',
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
            'adapter_called' => false,
            'transport_channel_authenticated' => false,
            'input_mutated' => false,
        ], $extra);
    }
}
