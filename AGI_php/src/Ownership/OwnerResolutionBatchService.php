<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Ownership;

use Throwable;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-72 — deterministic, read-only coordination of exact owner resolutions.
 *
 * The service does not provide a distributed transaction, global-time
 * snapshot, truth assessment, inference, persistence or authorization.
 */
final class OwnerResolutionBatchService
{
    public const SERVICE_ID = 'AL-AR04-272-72';
    public const POLICY_VERSION = '1.0.0';
    public const CONSISTENCY_MODEL = 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER';
    public const MAX_REQUESTS = 256;
    public const MAX_REQUEST_BYTES = 1048576;
    public const MAX_UNIQUE_OBJECTS = 256;
    public const MAX_CONTENT_BYTES = 16777216;

    private OwnerAdapterRegistry $registry;

    public function __construct(OwnerAdapterRegistry $registry)
    {
        $this->registry = $registry;
    }

    /** @param array<string,mixed> $request */
    public function resolveBatch(array $request): array
    {
        try {
            return $this->resolveBatchInternal($request);
        } catch (Throwable) {
            return $this->failure(
                'BATCH_INTERNAL_ERROR',
                ['BATCH_COORDINATOR_UNEXPECTED_FAILURE']
            );
        }
    }

    private function resolveBatchInternal(array $request): array
    {
        $topFields = ['batch_id', 'batch_revision', 'snapshot_id', 'requests'];
        if (!$this->hasExactKeys($request, $topFields)) {
            return $this->failure('INVALID_REQUEST', ['BATCH_ENVELOPE_FIELDS_INVALID']);
        }
        if (!$this->validIdentifier($request['batch_id'])
            || !is_int($request['batch_revision']) || $request['batch_revision'] < 1
            || !$this->validIdentifier($request['snapshot_id'])
            || !is_array($request['requests']) || !array_is_list($request['requests'])
            || $request['requests'] === []) {
            return $this->failure('INVALID_REQUEST', ['BATCH_ENVELOPE_VALUES_INVALID']);
        }

        if (count($request['requests']) > self::MAX_REQUESTS) {
            return $this->failure('RESOURCE_BUDGET_EXCEEDED', ['BATCH_REQUEST_COUNT_BUDGET_EXCEEDED'], [
                'request_count' => count($request['requests']),
                'max_requests' => self::MAX_REQUESTS,
            ]);
        }
        try {
            $canonicalRequest = MemoryRepository::encodeCanonical($request);
        } catch (Throwable) {
            return $this->failure('INVALID_REQUEST', ['BATCH_REQUEST_NOT_CANONICALIZABLE']);
        }
        $requestBytes = strlen($canonicalRequest);
        if ($requestBytes > self::MAX_REQUEST_BYTES) {
            return $this->failure('RESOURCE_BUDGET_EXCEEDED', ['BATCH_REQUEST_BUDGET_EXCEEDED'], [
                'request_bytes' => $requestBytes,
                'request_count' => count($request['requests']),
                'max_request_bytes' => self::MAX_REQUEST_BYTES,
                'max_requests' => self::MAX_REQUESTS,
            ]);
        }

        $normalizedRequests = [];
        $requestIds = [];
        $objectGroups = [];
        $requiredCount = 0;
        foreach ($request['requests'] as $entry) {
            if (!is_array($entry) || !$this->hasAllowedRequestKeys($entry)) {
                return $this->failure('INVALID_REQUEST', ['BATCH_REQUEST_ENTRY_FIELDS_INVALID']);
            }
            if (!$this->validIdentifier($entry['request_id'] ?? null)
                || !is_bool($entry['required'] ?? null)
                || !is_array($entry['object_ref'] ?? null)
                || !$this->validObjectRef($entry['object_ref'])) {
                return $this->failure('INVALID_REQUEST', ['BATCH_REQUEST_ENTRY_VALUES_INVALID']);
            }
            $requestId = $entry['request_id'];
            if (isset($requestIds[$requestId])) {
                return $this->failure('INVALID_REQUEST', ['BATCH_REQUEST_ID_DUPLICATE']);
            }
            $requestIds[$requestId] = true;
            if ($entry['required']) {
                $requiredCount++;
            }

            $expectedHash = $entry['expected_content_hash'] ?? null;
            if (array_key_exists('expected_content_hash', $entry)
                && (!is_string($expectedHash) || !preg_match('/\A[a-f0-9]{64}\z/', $expectedHash))) {
                return $this->failure('INVALID_REQUEST', ['BATCH_EXPECTED_HASH_INVALID']);
            }

            try {
                $canonicalRef = MemoryRepository::encodeCanonical($entry['object_ref']);
            } catch (Throwable) {
                return $this->failure('INVALID_REQUEST', ['BATCH_OBJECT_REF_NOT_CANONICALIZABLE']);
            }
            $objectKey = hash('sha256', $canonicalRef);
            if (!isset($objectGroups[$objectKey])) {
                $objectGroups[$objectKey] = [
                    'canonical_ref' => $canonicalRef,
                    'object_ref' => $entry['object_ref'],
                    'request_ids' => [],
                ];
            } elseif (!hash_equals($objectGroups[$objectKey]['canonical_ref'], $canonicalRef)) {
                return $this->failure('BATCH_INTERNAL_ERROR', ['BATCH_OBJECT_KEY_COLLISION']);
            }
            $objectGroups[$objectKey]['request_ids'][] = $requestId;
            $normalizedRequests[] = [
                'request_id' => $requestId,
                'required' => $entry['required'],
                'object_ref' => $entry['object_ref'],
                'object_key' => $objectKey,
                'expected_content_hash' => $expectedHash,
            ];
        }

        if ($requiredCount === 0) {
            return $this->failure('INVALID_REQUEST', ['BATCH_REQUIRED_SET_EMPTY']);
        }
        if (count($objectGroups) > self::MAX_UNIQUE_OBJECTS) {
            return $this->failure('RESOURCE_BUDGET_EXCEEDED', ['BATCH_UNIQUE_OBJECT_BUDGET_EXCEEDED']);
        }

        ksort($objectGroups, SORT_STRING);
        usort($normalizedRequests, static fn(array $a, array $b): int => strcmp($a['request_id'], $b['request_id']));

        $objectResults = [];
        $contentBytes = 0;
        $contentBudgetExceeded = false;
        foreach ($objectGroups as $objectKey => $group) {
            $ownerResult = $this->registry->resolve($group['object_ref']);
            $objectStatus = $ownerResult['status'] ?? 'ADAPTER_CONTRACT_VIOLATION';
            $objectResult = [
                'object_key' => $objectKey,
                'requested_ref' => $group['object_ref'],
                'status' => $objectStatus,
                'diagnostics' => $ownerResult['diagnostics'] ?? ['OWNER_RESULT_MALFORMED'],
                'metadata' => $ownerResult['metadata'] ?? [],
                'content_bytes' => 0,
            ];

            if ($objectStatus === 'RESOLVED') {
                $content = $ownerResult['content'];
                $contentSize = strlen(MemoryRepository::encodeCanonical($content));
                $objectResult['resolved_ref'] = $ownerResult['resolved_ref'];
                $objectResult['content_hash'] = $ownerResult['content_hash'];
                $objectResult['content_bytes'] = $contentSize;
                if ($contentBytes + $contentSize > self::MAX_CONTENT_BYTES) {
                    $objectResult['status'] = 'CONTENT_BUDGET_EXCEEDED';
                    $objectResult['diagnostics'][] = 'BATCH_AGGREGATE_CONTENT_BUDGET_EXCEEDED';
                    $contentBudgetExceeded = true;
                } else {
                    $objectResult['content'] = $content;
                    $contentBytes += $contentSize;
                }
            }
            $objectResults[$objectKey] = $objectResult;
        }

        $requestResults = [];
        $allRequestedResolved = true;
        $requiredSetComplete = true;
        foreach ($normalizedRequests as $entry) {
            $object = $objectResults[$entry['object_key']];
            $status = $object['status'];
            $diagnostics = $object['diagnostics'];
            if ($status === 'RESOLVED' && isset($entry['expected_content_hash'])
                && !hash_equals($entry['expected_content_hash'], $object['content_hash'])) {
                $status = 'EXPECTED_HASH_MISMATCH';
                $diagnostics[] = 'BATCH_CALLER_EXPECTED_HASH_DIFFERS';
            }
            $resolved = $status === 'RESOLVED';
            if (!$resolved) {
                $allRequestedResolved = false;
                if ($entry['required']) {
                    $requiredSetComplete = false;
                }
            }
            $requestResult = [
                'request_id' => $entry['request_id'],
                'required' => $entry['required'],
                'object_key' => $entry['object_key'],
                'status' => $status,
                'diagnostics' => array_values(array_unique($diagnostics)),
            ];
            if (isset($entry['expected_content_hash'])) {
                $requestResult['expected_content_hash'] = $entry['expected_content_hash'];
            }
            if (isset($object['content_hash'])) {
                $requestResult['actual_content_hash'] = $object['content_hash'];
            }
            $requestResults[] = $requestResult;
        }

        if ($contentBudgetExceeded) {
            $aggregateStatus = 'RESOURCE_BUDGET_EXCEEDED';
        } elseif (!$requiredSetComplete) {
            $aggregateStatus = 'INCOMPLETE_REQUIRED_FAILURES';
        } elseif (!$allRequestedResolved) {
            $aggregateStatus = 'COMPLETE_WITH_OPTIONAL_FAILURES';
        } else {
            $aggregateStatus = 'COMPLETE';
        }

        $body = [
            'policy_version' => self::POLICY_VERSION,
            'batch_ref' => [
                'batch_id' => $request['batch_id'],
                'batch_revision' => $request['batch_revision'],
                'snapshot_id' => $request['snapshot_id'],
            ],
            'consistency_model' => self::CONSISTENCY_MODEL,
            'status' => $aggregateStatus,
            'all_requested_resolved' => $allRequestedResolved,
            'required_set_complete' => $requiredSetComplete,
            'request_manifest' => $normalizedRequests,
            'request_results' => $requestResults,
            'object_results' => array_values($objectResults),
            'resource_usage' => [
                'request_bytes' => $requestBytes,
                'request_count' => count($normalizedRequests),
                'unique_object_count' => count($objectResults),
                'included_content_bytes' => $contentBytes,
                'max_request_bytes' => self::MAX_REQUEST_BYTES,
                'max_requests' => self::MAX_REQUESTS,
                'max_unique_objects' => self::MAX_UNIQUE_OBJECTS,
                'max_content_bytes' => self::MAX_CONTENT_BYTES,
            ],
            'diagnostics' => $contentBudgetExceeded ? ['BATCH_AGGREGATE_CONTENT_BUDGET_EXCEEDED'] : [],
        ];
        $digest = hash('sha256', MemoryRepository::encodeCanonical($body));

        return $body + [
            'service_id' => self::SERVICE_ID,
            'snapshot_sha256' => $digest,
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
        ];
    }

    private function validIdentifier(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '' && strlen($value) <= 512
            && preg_match('//u', $value) === 1;
    }

    private function validObjectRef(array $ref): bool
    {
        $fields = ['owner_id', 'object_type', 'stable_id', 'revision_id'];
        if (!$this->hasExactKeys($ref, $fields)) {
            return false;
        }
        return $this->validIdentifier($ref['owner_id'])
            && $this->validIdentifier($ref['object_type'])
            && $this->validIdentifier($ref['stable_id'])
            && is_int($ref['revision_id']) && $ref['revision_id'] > 0;
    }

    private function hasExactKeys(array $value, array $required): bool
    {
        if (count($value) !== count($required)) return false;
        foreach ($required as $key) if (!array_key_exists($key, $value)) return false;
        return true;
    }

    private function hasAllowedRequestKeys(array $entry): bool
    {
        $allowed = ['request_id', 'required', 'object_ref', 'expected_content_hash'];
        foreach (array_keys($entry) as $key) {
            if (!in_array($key, $allowed, true)) return false;
        }
        foreach (['request_id', 'required', 'object_ref'] as $key) {
            if (!array_key_exists($key, $entry)) return false;
        }
        return true;
    }

    private function failure(string $status, array $diagnostics, array $resourceUsage = []): array
    {
        return [
            'status' => $status,
            'service_id' => self::SERVICE_ID,
            'diagnostics' => $diagnostics,
            'resource_usage' => $resourceUsage,
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
        ];
    }
}
