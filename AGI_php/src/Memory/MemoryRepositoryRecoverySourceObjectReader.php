<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use Throwable;

/**
 * AL-658 concrete read-only adapter for Memory Core's long_term_memory domain.
 *
 * The inventory node ID is version-specific:
 * memory-record:<record_id>@<version_no>
 *
 * It validates the stored version row's own canonical content hash before
 * removing dependency_metadata and returning the payload bytes whose hash is
 * asserted by the dependency inventory.
 */
final class MemoryRepositoryRecoverySourceObjectReader implements RecoverySourceObjectReader
{
    public function __construct(private readonly MemoryRepository $repository)
    {
    }

    public function readExact(array $node): array
    {
        $nodeId = $node['id'] ?? null;
        if (!is_string($nodeId)
            || preg_match('/\Amemory-record:(.+)@([1-9][0-9]*)\z/D', $nodeId, $matches) !== 1) {
            return ['status' => 'NOT_FOUND'];
        }
        $recordId = $matches[1];
        $versionNo = filter_var($matches[2], FILTER_VALIDATE_INT);
        if (!is_int($versionNo) || $versionNo < 1) {
            return ['status' => 'NOT_FOUND'];
        }

        try {
            $record = $this->repository->getRecord($recordId, $versionNo);
        } catch (Throwable) {
            return ['status' => 'SOURCE_UNAVAILABLE'];
        }
        if ($record === null) {
            return ['status' => 'NOT_FOUND'];
        }
        if (($record['record_id'] ?? null) !== $recordId
            || ($record['version_no'] ?? null) !== $versionNo
            || !is_array($record['content'] ?? null)
            || !is_string($record['content_hash'] ?? null)
            || preg_match('/\A[a-f0-9]{64}\z/', $record['content_hash']) !== 1) {
            return ['status' => 'SOURCE_IDENTITY_OR_REVISION_MISMATCH'];
        }

        try {
            $storedCanonicalBytes = MemoryRepository::encodeCanonical($record['content']);
        } catch (Throwable) {
            return ['status' => 'SOURCE_PAYLOAD_BYTES_INVALID'];
        }
        $storedDigest = hash('sha256', $storedCanonicalBytes);
        if (!hash_equals($record['content_hash'], $storedDigest)) {
            return ['status' => 'CONTENT_DIGEST_MISMATCH'];
        }

        $metadata = $record['content']['dependency_metadata'] ?? null;
        if (!is_array($metadata)) {
            return ['status' => 'SOURCE_DEPENDENCY_METADATA_MISSING'];
        }
        $expectedNodeId = 'memory-record:' . $recordId . '@' . $versionNo;
        if (($metadata['node_id'] ?? null) !== $expectedNodeId
            || ($metadata['created_revision_no'] ?? null) !== ($node['created_revision_no'] ?? null)
            || ($metadata['kind'] ?? null) !== ($node['kind'] ?? null)
            || ($metadata['created_state_version'] ?? null) !== ($node['created_state_version'] ?? null)
            || ($metadata['created_cycle'] ?? null) !== ($node['created_cycle'] ?? null)
            || ($metadata['content_sha256'] ?? null) !== ($node['content_sha256'] ?? null)) {
            return ['status' => 'SOURCE_IDENTITY_OR_REVISION_MISMATCH'];
        }

        $payload = $record['content'];
        unset($payload['dependency_metadata']);
        try {
            $payloadBytes = MemoryRepository::encodeCanonical($payload);
        } catch (Throwable) {
            return ['status' => 'SOURCE_PAYLOAD_BYTES_INVALID'];
        }
        $payloadDigest = hash('sha256', $payloadBytes);
        if (!hash_equals((string) $node['content_sha256'], $payloadDigest)) {
            return ['status' => 'CONTENT_DIGEST_MISMATCH'];
        }

        $receiptBody = [
            'domain' => 'long_term_memory',
            'node_id' => $expectedNodeId,
            'storage_version_no' => $versionNo,
            'stored_record_content_sha256' => $storedDigest,
            'dependency_payload_sha256' => $payloadDigest,
        ];
        return [
            'status' => 'AVAILABLE',
            'object_id' => $expectedNodeId,
            'provenance_revision_no' => $metadata['created_revision_no'],
            'payload_bytes' => $payloadBytes,
            'read_receipt' => 'memory-core-read-sha256:' . hash('sha256', MemoryRepository::encodeCanonical($receiptBody)),
            'storage_version_no' => $versionNo,
            'storage_content_sha256' => $storedDigest,
            'dependency_payload_sha256' => $payloadDigest,
        ];
    }
}
