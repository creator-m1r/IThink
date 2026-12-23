<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Ownership;

use Throwable;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-71 — exact, read-only adapter for canonical Memory Core.
 * Resolution verifies exact revision and content integrity, not scientific truth.
 */
final class MemoryCoreOwnerObjectAdapter implements OwnerObjectAdapterInterface
{
    public const OWNER_ID = 'memory_core';
    private MemoryRepository $memory;

    public function __construct(MemoryRepository $memory)
    {
        $this->memory = $memory;
    }

    public function ownerId(): string
    {
        return self::OWNER_ID;
    }

    public function resolve(array $objectRef): array
    {
        if (!$this->validObjectRef($objectRef) || $objectRef['owner_id'] !== self::OWNER_ID) {
            return $this->failure('INVALID_OBJECT_REF', $objectRef, ['OBJECT_REF_SHAPE_OR_OWNER_INVALID']);
        }

        try {
            $record = $this->memory->getRecord($objectRef['stable_id'], $objectRef['revision_id']);
            if ($record === null) {
                return $this->failure('OBJECT_NOT_FOUND', $objectRef, ['EXACT_OBJECT_REVISION_NOT_FOUND']);
            }
            if (($record['record_type'] ?? null) !== $objectRef['object_type']) {
                return $this->failure('OBJECT_TYPE_MISMATCH', $objectRef, ['OWNER_OBJECT_TYPE_DIFFERS']);
            }
            if (($record['version_no'] ?? null) !== $objectRef['revision_id']) {
                return $this->failure('REVISION_MISMATCH', $objectRef, ['OWNER_RETURNED_DIFFERENT_REVISION']);
            }

            $content = $record['content'] ?? null;
            $storedHash = $record['content_hash'] ?? null;
            if (!is_array($content) || !is_string($storedHash)
                || !preg_match('/\A[a-f0-9]{64}\z/i', $storedHash)) {
                return $this->failure('CONTENT_HASH_MISMATCH', $objectRef, ['OWNER_CONTENT_OR_HASH_INVALID']);
            }
            $computedHash = hash('sha256', MemoryRepository::encodeCanonical($content));
            if (!hash_equals(strtolower($storedHash), $computedHash)) {
                return $this->failure('CONTENT_HASH_MISMATCH', $objectRef, ['CANONICAL_CONTENT_HASH_DIFFERS']);
            }

            return [
                'status' => 'RESOLVED',
                'owner_id' => self::OWNER_ID,
                'requested_ref' => $objectRef,
                'resolved_ref' => [
                    'owner_id' => self::OWNER_ID,
                    'object_type' => $objectRef['object_type'],
                    'stable_id' => $objectRef['stable_id'],
                    'revision_id' => $objectRef['revision_id'],
                ],
                'content_hash' => $computedHash,
                'content' => $content,
                'metadata' => [
                    'namespace' => is_string($record['namespace_key'] ?? null) ? $record['namespace_key'] : null,
                    'record_status' => is_string($record['lifecycle_status'] ?? null) ? $record['lifecycle_status'] : null,
                    'version_no' => $record['version_no'],
                    'current_revision_id' => is_int($record['current_version'] ?? null) ? $record['current_version'] : (int) ($record['current_version'] ?? 0),
                    'lifecycle_status' => is_string($record['lifecycle_status'] ?? null) ? $record['lifecycle_status'] : null,
                    'version_created_at' => $record['version_created_at'] ?? null,
                    'version_created_by' => $record['version_created_by'] ?? null,
                    'change_reason' => $record['change_reason'] ?? null,
                ],
                'diagnostics' => [],
            ];
        } catch (Throwable) {
            return $this->failure('OWNER_UNAVAILABLE', $objectRef, ['MEMORY_CORE_READ_OR_INTEGRITY_CHECK_FAILED']);
        }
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

    private function failure(string $status, array $objectRef, array $diagnostics): array
    {
        return [
            'status' => $status,
            'owner_id' => self::OWNER_ID,
            'requested_ref' => $objectRef,
            'metadata' => [],
            'diagnostics' => $diagnostics,
        ];
    }
}
