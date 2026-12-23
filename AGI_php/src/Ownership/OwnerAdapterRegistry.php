<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Ownership;

use InvalidArgumentException;
use Throwable;

/**
 * AL-272-71 — explicit, immutable owner-to-adapter routing registry.
 * No dynamic loading, fallback, caching, network access or persistence.
 */
final class OwnerAdapterRegistry
{
    /** @var array<string,OwnerObjectAdapterInterface> */
    private array $adapters = [];

    /** @param list<OwnerObjectAdapterInterface> $adapters */
    public function __construct(array $adapters)
    {
        foreach ($adapters as $adapter) {
            if (!$adapter instanceof OwnerObjectAdapterInterface) {
                throw new InvalidArgumentException('OWNER_ADAPTER_INSTANCE_INVALID');
            }
            $ownerId = $adapter->ownerId();
            if (!is_string($ownerId) || trim($ownerId) === '') {
                throw new InvalidArgumentException('OWNER_ADAPTER_ID_INVALID');
            }
            if (isset($this->adapters[$ownerId])) {
                throw new InvalidArgumentException('OWNER_ADAPTER_ID_DUPLICATE:' . $ownerId);
            }
            $this->adapters[$ownerId] = $adapter;
        }
        ksort($this->adapters, SORT_STRING);
    }

    /** @param array<string,mixed> $objectRef */
    public function resolve(array $objectRef): array
    {
        if (!$this->validObjectRef($objectRef)) {
            return $this->registryFailure('INVALID_OBJECT_REF', $objectRef, ['OBJECT_REF_SHAPE_OR_TYPES_INVALID']);
        }
        $ownerId = $objectRef['owner_id'];
        if (!isset($this->adapters[$ownerId])) {
            return $this->registryFailure('OWNER_ADAPTER_NOT_REGISTERED', $objectRef, ['NO_EXACT_OWNER_ADAPTER_REGISTERED']);
        }

        try {
            $result = $this->adapters[$ownerId]->resolve($objectRef);
        } catch (Throwable) {
            return $this->registryFailure('OWNER_UNAVAILABLE', $objectRef, ['OWNER_ADAPTER_CALL_FAILED']);
        }

        if (!$this->validAdapterEnvelope($result, $ownerId, $objectRef)) {
            return $this->registryFailure('ADAPTER_CONTRACT_VIOLATION', $objectRef, ['OWNER_ADAPTER_RESPONSE_INVALID']);
        }

        if ($result['status'] === 'RESOLVED') {
            if (!$this->sameObjectRef($result['resolved_ref'] ?? null, $objectRef)
                || !is_string($result['content_hash'] ?? null)
                || !preg_match('/\A[a-f0-9]{64}\z/', $result['content_hash'])
                || !is_array($result['content'] ?? null)) {
                return $this->registryFailure('ADAPTER_CONTRACT_VIOLATION', $objectRef, ['RESOLVED_RESULT_NOT_EXACT']);
            }
        } elseif (array_key_exists('resolved_ref', $result)
            || array_key_exists('content_hash', $result)
            || array_key_exists('content', $result)) {
            return $this->registryFailure('ADAPTER_CONTRACT_VIOLATION', $objectRef, ['FAILED_RESULT_CONTAINS_RESOLVED_CONTENT']);
        }
        return $result;
    }

    private function sameObjectRef(mixed $actual, array $expected): bool
    {
        if (!is_array($actual) || count($actual) !== 4) return false;
        foreach (['owner_id', 'object_type', 'stable_id', 'revision_id'] as $field) {
            if (!array_key_exists($field, $actual) || $actual[$field] !== $expected[$field]) return false;
        }
        return true;
    }

    private function validObjectRef(array $objectRef): bool
    {
        $required = ['owner_id', 'object_type', 'stable_id', 'revision_id'];
        if (count($objectRef) !== count($required)) return false;
        foreach ($required as $field) if (!array_key_exists($field, $objectRef)) return false;
        return is_string($objectRef['owner_id']) && trim($objectRef['owner_id']) !== ''
            && is_string($objectRef['object_type']) && trim($objectRef['object_type']) !== ''
            && is_string($objectRef['stable_id']) && trim($objectRef['stable_id']) !== ''
            && is_int($objectRef['revision_id']) && $objectRef['revision_id'] > 0;
    }

    private function validAdapterEnvelope(array $result, string $ownerId, array $objectRef): bool
    {
        $allowedStatuses = ['RESOLVED', 'INVALID_OBJECT_REF', 'OBJECT_NOT_FOUND', 'OBJECT_TYPE_MISMATCH', 'REVISION_MISMATCH', 'CONTENT_HASH_MISMATCH', 'OWNER_UNAVAILABLE'];
        if (!in_array($result['status'] ?? null, $allowedStatuses, true)
            || ($result['owner_id'] ?? null) !== $ownerId
            || ($result['requested_ref'] ?? null) !== $objectRef
            || !is_array($result['metadata'] ?? null)
            || !is_array($result['diagnostics'] ?? null)
            || !array_is_list($result['diagnostics'])) return false;
        foreach ($result['diagnostics'] as $diagnostic) {
            if (!is_string($diagnostic) || trim($diagnostic) === '') return false;
        }
        return true;
    }

    private function registryFailure(string $status, array $objectRef, array $diagnostics): array
    {
        return [
            'status' => $status,
            'owner_id' => is_string($objectRef['owner_id'] ?? null) ? $objectRef['owner_id'] : null,
            'requested_ref' => $objectRef,
            'metadata' => [],
            'diagnostics' => $diagnostics,
        ];
    }
}
