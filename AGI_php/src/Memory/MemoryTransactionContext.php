<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use RuntimeException;

/**
 * Narrow local-only capability exposed inside MemoryRepository::transaction().
 *
 * This object has no PDO handle, transaction controls, adapter registry,
 * network client, process launcher, or filesystem API.
 */
final class MemoryTransactionContext
{
    public function __construct(private readonly MemoryRepository $memory)
    {
    }

    /** Read only an explicitly named immutable revision; no latest fallback. */
    public function getRecord(string $recordId, int $version): ?array
    {
        if (trim($recordId) === '' || $version < 1) {
            throw new RuntimeException('MEMORY_TRANSACTION_EXACT_READ_IDENTITY_INVALID');
        }
        return $this->memory->getRecord($recordId, $version);
    }

    /** Read the current record revision inside the caller's transaction. */
    public function getCurrentRecord(string $recordId): ?array
    {
        if (trim($recordId) === '') {
            throw new RuntimeException('MEMORY_TRANSACTION_CURRENT_READ_IDENTITY_INVALID');
        }
        return $this->memory->getRecord($recordId);
    }

    public function hasSource(string $sourceId): bool
    {
        if (trim($sourceId) === '') {
            throw new RuntimeException('MEMORY_TRANSACTION_SOURCE_ID_INVALID');
        }
        return $this->memory->hasSource($sourceId);
    }

    /** Store a new record inside the caller's outer transaction. */
    public function storeRecord(array $record): array
    {
        return $this->memory->storeRecord($record);
    }

    /** Store source provenance inside the caller's outer transaction. */
    public function addSource(array $source): void
    {
        $this->memory->addSource($source);
    }

    public function linkSource(string $recordId, string $sourceId, string $role = 'origin'): void
    {
        $this->memory->linkSource($recordId, $sourceId, $role);
    }

    /** Store evidence inside the caller's outer transaction. */
    public function addEvidence(array $evidence): void
    {
        $this->memory->addEvidence($evidence);
    }

    /**
     * Append a revision using CAS. A conflict throws so an uncaught conflict
     * aborts the complete outer transaction rather than silently committing
     * a partially applied multi-record update.
     */
    public function compareAndSwapRecord(
        string $recordId,
        int $expectedCurrentVersion,
        array $content,
        string $reason,
        string $actor = 'system',
        ?string $status = null,
        ?string $occurredAt = null
    ): array {
        $result = $this->memory->compareAndSwapRecord(
            $recordId,
            $expectedCurrentVersion,
            $content,
            $reason,
            $actor,
            $status,
            $occurredAt
        );
        if (($result['status'] ?? null) !== 'CAS_UPDATED') {
            throw new RuntimeException('MEMORY_TRANSACTION_CAS_CONFLICT:' . (string) ($result['status'] ?? 'UNKNOWN'));
        }
        return $result;
    }
}
