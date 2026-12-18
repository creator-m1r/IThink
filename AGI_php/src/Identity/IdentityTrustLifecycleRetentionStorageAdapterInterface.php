<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

/**
 * Transport/storage boundary for LC-08.
 *
 * Implementations must document authentication, TLS/endpoint validation,
 * authorization, request limits, idempotency persistence, retry semantics,
 * object versioning, and provider error mapping. The interface itself does
 * not establish any of those properties.
 */
interface IdentityTrustLifecycleRetentionStorageAdapterInterface
{
    /**
     * Submit the complete package. Repeated calls with the same idempotency
     * key MUST resolve to the same logical stored object and receipt, or return
     * a provider-defined conflict without silently creating another object.
     *
     * @param array<string,mixed> $package
     * @return array<string,mixed> Signed receipt envelope: receipt + signature
     */
    public function putPackage(array $package, string $idempotencyKey): array;

    /**
     * Retrieve the complete package object identified by the provider receipt.
     *
     * @return array<string,mixed> Retrieved package object
     */
    public function getPackage(string $storageObjectId): array;
}
