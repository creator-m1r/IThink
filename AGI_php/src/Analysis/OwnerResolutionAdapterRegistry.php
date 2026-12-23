<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use Throwable;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-84 — allow-listed exact owner adapter boundary.
 *
 * This registry is deliberately transport-agnostic. It never accepts a URL,
 * endpoint, redirect target, latest-version selector or arbitrary callback
 * from a knowledge record. Owner adapters are injected by trusted application
 * composition and receive only a four-field exact ObjectRef.
 *
 * Network adapters remain responsible for their own bounded connect/read
 * timeouts, redirect prohibition, TLS policy, DNS/IP controls and request
 * cancellation. This class validates their returned envelope; it cannot
 * safely impose a timeout on arbitrary synchronous PHP code.
 */
final class OwnerResolutionAdapterRegistry implements ExactObjectRevisionReader
{
    public const SERVICE_ID = 'AL-AR04-272-84';
    public const MAX_RESPONSE_BYTES = 8388608;

    private const SAFE_FAILURE_STATUSES = [
        'EXACT_REVISION_NOT_FOUND', 'OWNER_NOT_SUPPORTED', 'OWNER_UNREACHABLE',
        'TIMEOUT', 'FORBIDDEN', 'UNSUPPORTED_RESOLVER', 'TEMPORARILY_UNAVAILABLE',
        'NOT_FOUND', 'GONE', 'MALFORMED_RESPONSE',
    ];

    /** @param array<string,ExactObjectRevisionReader> $adapters owner_id => adapter */
    public function __construct(private readonly array $adapters)
    {
        foreach ($adapters as $ownerId => $adapter) {
            if (!is_string($ownerId)
                || preg_match('/\A[a-z][a-z0-9._-]{1,63}\z/', $ownerId) !== 1
                || !$adapter instanceof ExactObjectRevisionReader
                || $adapter instanceof self) {
                throw new InvalidArgumentException('AL27284_ADAPTER_REGISTRY_INVALID');
            }
        }
    }

    /**
     * @param array<string,mixed> $objectRef
     * @return array<string,mixed>
     */
    public function readExact(array $objectRef): array
    {
        if (!$this->validObjectRef($objectRef)) {
            throw new InvalidArgumentException('AL27284_EXACT_OBJECT_REF_INVALID');
        }

        $ownerId = $objectRef['owner_id'];
        if (!isset($this->adapters[$ownerId])) {
            return $this->failure('OWNER_ADAPTER_NOT_REGISTERED', $objectRef);
        }

        try {
            $response = $this->adapters[$ownerId]->readExact($objectRef);
        } catch (Throwable $error) {
            return $this->failure('OWNER_ADAPTER_EXCEPTION', $objectRef, [
                'exception_class' => get_class($error),
            ]);
        }

        if (!is_array($response) || ($response['status'] ?? null) !== 'EXACT_REVISION_READ') {
            $reportedStatus = is_array($response) && is_string($response['status'] ?? null)
                ? $response['status'] : null;
            $status = $reportedStatus !== null && in_array($reportedStatus, self::SAFE_FAILURE_STATUSES, true)
                ? $reportedStatus : 'OWNER_ADAPTER_RESPONSE_INVALID';
            return $this->failure($status, $objectRef);
        }

        $allowed = ['status','record_id','record_type','version_no','content_hash','content'];
        if (array_diff(array_keys($response), $allowed) !== []
            || array_diff($allowed, array_keys($response)) !== []) {
            return $this->failure('OWNER_ADAPTER_RESPONSE_SCHEMA_INVALID', $objectRef);
        }

        if (($response['record_id'] ?? null) !== $objectRef['stable_id']
            || ($response['record_type'] ?? null) !== $objectRef['object_type']
            || ($response['version_no'] ?? null) !== $objectRef['revision_id']) {
            return $this->failure('OWNER_ADAPTER_EXACT_IDENTITY_MISMATCH', $objectRef, [
                'observed_record_id' => $response['record_id'] ?? null,
                'observed_record_type' => $response['record_type'] ?? null,
                'observed_version_no' => $response['version_no'] ?? null,
            ]);
        }

        if (!is_array($response['content'] ?? null) || array_is_list($response['content'])
            || !is_string($response['content_hash'] ?? null)
            || preg_match('/\A[a-f0-9]{64}\z/', $response['content_hash']) !== 1) {
            return $this->failure('OWNER_ADAPTER_CONTENT_ENVELOPE_INVALID', $objectRef);
        }

        try {
            $canonical = MemoryRepository::encodeCanonical($response['content']);
        } catch (Throwable) {
            return $this->failure('OWNER_ADAPTER_CONTENT_CANONICALIZATION_FAILED', $objectRef);
        }

        if (strlen($canonical) > self::MAX_RESPONSE_BYTES) {
            return $this->failure('OWNER_ADAPTER_RESPONSE_BUDGET_EXCEEDED', $objectRef, [
                'maximum_bytes' => self::MAX_RESPONSE_BYTES,
                'observed_bytes' => strlen($canonical),
            ]);
        }

        $computedHash = hash('sha256', $canonical);
        if (!hash_equals($response['content_hash'], $computedHash)) {
            return $this->failure('OWNER_ADAPTER_CONTENT_HASH_MISMATCH', $objectRef, [
                'owner_reported_hash' => $response['content_hash'],
                'computed_hash' => $computedHash,
            ]);
        }

        return [
            'status' => 'EXACT_REVISION_READ',
            'record_id' => $response['record_id'],
            'record_type' => $response['record_type'],
            'version_no' => $response['version_no'],
            'content_hash' => $computedHash,
            'content' => $response['content'],
            'adapter_boundary' => [
                'service_id' => self::SERVICE_ID,
                'owner_id' => $ownerId,
                'latest_fallback' => 'FORBIDDEN',
                'redirect_policy' => 'ADAPTER_MUST_DISABLE',
                'network_timeout_policy' => 'ADAPTER_MUST_ENFORCE',
                'response_size_limit_bytes' => self::MAX_RESPONSE_BYTES,
                'owner_authenticity' => 'NOT_VERIFIED_BY_REGISTRY',
                'scientific_validation' => 'NOT_PERFORMED',
            ],
        ];
    }

    /** @param array<string,mixed> $ref */
    private function validObjectRef(array $ref): bool
    {
        return count($ref) === 4
            && array_diff(array_keys($ref), ['owner_id','object_type','stable_id','revision_id']) === []
            && array_diff(['owner_id','object_type','stable_id','revision_id'], array_keys($ref)) === []
            && is_string($ref['owner_id'] ?? null)
            && preg_match('/\A[a-z][a-z0-9._-]{1,63}\z/', $ref['owner_id']) === 1
            && is_string($ref['object_type'] ?? null)
            && trim($ref['object_type']) !== ''
            && strlen($ref['object_type']) <= 128
            && is_string($ref['stable_id'] ?? null)
            && trim($ref['stable_id']) !== ''
            && strlen($ref['stable_id']) <= 512
            && is_int($ref['revision_id'] ?? null)
            && $ref['revision_id'] >= 1;
    }

    /** @param array<string,mixed> $ref @param array<string,mixed> $details */
    private function failure(string $reason, array $ref, array $details = []): array
    {
        return [
            'status' => 'EXACT_REVISION_READ_FAILED',
            'object_ref' => $ref,
            'diagnostics' => [['code' => $reason] + $details],
            'latest_fallback' => 'FORBIDDEN',
            'owner_authenticity' => 'NOT_VERIFIED',
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
            'canonical_promotion' => 'NOT_PROMOTED',
        ];
    }
}
