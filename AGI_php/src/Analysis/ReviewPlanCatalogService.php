<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-79 — bounded historical catalog of immutable governed review plans.
 *
 * Enumerates exact Memory Core versions, verifies each pinned revision and
 * reports unexpected revisions without selecting or rewriting a canonical head.
 */
final class ReviewPlanCatalogService
{
    public const DEFAULT_MAX_RECORDS = 1000;
    public const MAX_RECORDS = 9999;
    public const DEFAULT_MAX_TOTAL_BYTES = 67108864;
    public const MAX_TOTAL_BYTES = 536870912;

    public function __construct(
        private readonly MemoryRepository $memory,
        private readonly ReviewPlanPersistenceService $plans
    ) {
    }

    /**
     * @return array<string,mixed>
     */
    public function catalog(
        int $maxRecords = self::DEFAULT_MAX_RECORDS,
        int $maxTotalBytes = self::DEFAULT_MAX_TOTAL_BYTES
    ): array {
        if ($maxRecords < 1 || $maxRecords > self::MAX_RECORDS) {
            throw new InvalidArgumentException('AL27279_CATALOG_LIMIT_INVALID');
        }
        if ($maxTotalBytes < 1 || $maxTotalBytes > self::MAX_TOTAL_BYTES) {
            throw new InvalidArgumentException('AL27279_CATALOG_BYTE_BUDGET_INVALID');
        }

        // Fetch one extra row to distinguish a complete result from truncation.
        $rows = $this->memory->listRecordVersionsByType(
            ReviewPlanPersistenceService::RECORD_TYPE,
            ReviewPlanPersistenceService::MEMORY_NAMESPACE,
            $maxRecords + 1
        );
        $truncated = count($rows) > $maxRecords;
        if ($truncated) {
            $rows = array_slice($rows, 0, $maxRecords);
        }

        $records = [];
        $groups = [];
        $diagnostics = [];
        $bytesExamined = 0;
        foreach ($rows as $metadata) {
            $recordId = $metadata['record_id'];
            $version = $metadata['version_no'];
            $groups[$recordId]['metadata'][] = $metadata;
            $groups[$recordId]['versions'][] = $version;

            $ref = [
                'owner_id' => 'memory_core',
                'object_type' => ReviewPlanPersistenceService::RECORD_TYPE,
                'stable_id' => $recordId,
                'revision_id' => $version,
            ];
            $exact = $this->memory->getRecord($recordId, $version);
            if ($exact === null) {
                $records[] = [
                    'record_id' => $recordId,
                    'revision_id' => $version,
                    'status' => 'CATALOG_EXACT_REVISION_MISSING',
                    'verification' => 'NOT_VERIFIED',
                ];
                $diagnostics[] = [
                    'code' => 'CATALOG_EXACT_REVISION_MISSING',
                    'record_id' => $recordId,
                    'revision_id' => $version,
                ];
                continue;
            }

            $canonicalJson = MemoryRepository::encodeCanonical($exact['content'] ?? []);
            $canonicalBytes = strlen($canonicalJson);
            if ($bytesExamined + $canonicalBytes > $maxTotalBytes) {
                $records[] = [
                    'record_id' => $recordId,
                    'revision_id' => $version,
                    'status' => 'CATALOG_BYTE_BUDGET_NOT_PROCESSED',
                    'verification' => 'NOT_VERIFIED',
                ];
                $diagnostics[] = [
                    'code' => 'CATALOG_BYTE_BUDGET_EXCEEDED',
                    'record_id' => $recordId,
                    'revision_id' => $version,
                    'bytes_examined' => $bytesExamined,
                    'next_revision_bytes' => $canonicalBytes,
                    'max_total_bytes' => $maxTotalBytes,
                ];
                $truncated = true;
                break;
            }
            $bytesExamined += $canonicalBytes;
            $canonicalHash = hash('sha256', $canonicalJson);
            $metadataMatches = ($exact['record_id'] ?? null) === $recordId
                && ($exact['record_type'] ?? null) === ReviewPlanPersistenceService::RECORD_TYPE
                && ($exact['namespace_key'] ?? null) === ReviewPlanPersistenceService::MEMORY_NAMESPACE
                && (int) ($exact['version_no'] ?? 0) === $version
                && (int) ($exact['current_version'] ?? 0) === (int) $metadata['current_version']
                && hash_equals((string) $metadata['content_hash'], $canonicalHash)
                && hash_equals((string) ($exact['content_hash'] ?? ''), $canonicalHash);

            if (!$metadataMatches) {
                $records[] = [
                    'record_id' => $recordId,
                    'revision_id' => $version,
                    'current_version' => (int) $metadata['current_version'],
                    'status' => 'CATALOG_METADATA_OR_CONTENT_HASH_MISMATCH',
                    'verification' => 'FAILED',
                    'metadata_content_hash' => $metadata['content_hash'],
                    'actual_content_hash' => $canonicalHash,
                ];
                $diagnostics[] = [
                    'code' => 'CATALOG_METADATA_OR_CONTENT_HASH_MISMATCH',
                    'record_id' => $recordId,
                    'revision_id' => $version,
                ];
                continue;
            }

            $verified = $this->plans->readExact($ref, $canonicalHash);
            $verifiedStatus = $verified['status'] ?? 'UNKNOWN';
            $isVerified = $verifiedStatus === 'REVIEW_PLAN_EXACT_REVISION_VERIFIED';
            $records[] = [
                'record_id' => $recordId,
                'revision_id' => $version,
                'current_version' => (int) $metadata['current_version'],
                'is_current_head' => $version === (int) $metadata['current_version'],
                'content_hash' => $canonicalHash,
                'status' => $isVerified ? 'CATALOG_REVISION_VERIFIED' : 'CATALOG_REVISION_INVALID',
                'plan_verification_status' => $verifiedStatus,
                'verification' => $isVerified ? 'VERIFIED' : 'FAILED',
                'assessment_digest' => $verified['assessment_digest'] ?? null,
                'routing_policy_digest' => $verified['routing_policy_digest'] ?? null,
                'plan_sha256' => $verified['plan_sha256'] ?? null,
                'object_ref' => $ref,
                'route_plan' => $verified['route_plan'] ?? null,
                'routing_policy_snapshot' => $verified['routing_policy_snapshot'] ?? null,
                'version_created_at' => $exact['version_created_at'] ?? null,
                'version_created_by' => $exact['version_created_by'] ?? null,
                'change_reason' => $exact['change_reason'] ?? null,
            ];
            if (!$isVerified) {
                $diagnostics[] = [
                    'code' => 'CATALOG_PLAN_ENVELOPE_INVALID',
                    'record_id' => $recordId,
                    'revision_id' => $version,
                    'reason' => $verifiedStatus,
                ];
            }
        }

        $verifiedByRecord = [];
        foreach ($records as $revisionRecord) {
            if ($revisionRecord['verification'] === 'VERIFIED') {
                $verifiedByRecord[$revisionRecord['record_id']] = ($verifiedByRecord[$revisionRecord['record_id']] ?? 0) + 1;
            }
        }

        $recordSummaries = [];
        foreach ($groups as $recordId => $group) {
            $versions = $group['versions'];
            sort($versions, SORT_NUMERIC);
            $head = (int) $group['metadata'][0]['current_version'];
            $verifiedCount = $verifiedByRecord[$recordId] ?? 0;
            $unexpectedRevision = $head !== 1 || count($versions) !== 1 || $versions !== [1];
            $recordSummaries[] = [
                'record_id' => $recordId,
                'current_version' => $head,
                'enumerated_revisions' => $versions,
                'verified_revisions' => $verifiedCount,
                'status' => $unexpectedRevision
                    ? 'IMMUTABILITY_POLICY_VIOLATION'
                    : ($verifiedCount === 1 ? 'PLAN_INTEGRITY_VERIFIED' : 'PLAN_INTEGRITY_UNVERIFIED'),
            ];
            if ($unexpectedRevision) {
                $diagnostics[] = [
                    'code' => 'REVIEW_PLAN_UNEXPECTED_REVISION_HISTORY',
                    'record_id' => $recordId,
                    'current_version' => $head,
                    'enumerated_revisions' => $versions,
                ];
            }
        }

        usort($records, static fn(array $a, array $b): int =>
            [$a['record_id'], $a['revision_id']] <=> [$b['record_id'], $b['revision_id']]
        );
        usort($recordSummaries, static fn(array $a, array $b): int =>
            $a['record_id'] <=> $b['record_id']
        );
        usort($diagnostics, static fn(array $a, array $b): int => $a <=> $b);

        $verifiedRevisionCount = count(array_filter(
            $records,
            static fn(array $item): bool => $item['verification'] === 'VERIFIED'
        ));
        $invalidRevisionCount = count($records) - $verifiedRevisionCount;
        $policyViolationCount = count(array_filter(
            $recordSummaries,
            static fn(array $item): bool => $item['status'] === 'IMMUTABILITY_POLICY_VIOLATION'
        ));
        $complete = !$truncated && $invalidRevisionCount === 0 && $policyViolationCount === 0;

        return [
            'status' => $truncated
                ? 'REVIEW_PLAN_CATALOG_TRUNCATED'
                : ($complete ? 'REVIEW_PLAN_CATALOG_COMPLETE' : 'REVIEW_PLAN_CATALOG_WITH_FINDINGS'),
            'scope' => [
                'record_type' => ReviewPlanPersistenceService::RECORD_TYPE,
                'namespace' => ReviewPlanPersistenceService::MEMORY_NAMESPACE,
                'max_records' => $maxRecords,
                'max_total_bytes' => $maxTotalBytes,
                'bytes_examined' => $bytesExamined,
                'truncated' => $truncated,
            ],
            'counts' => [
                'records' => count($recordSummaries),
                'revisions' => count($records),
                'verified_revisions' => $verifiedRevisionCount,
                'invalid_revisions' => $invalidRevisionCount,
                'immutability_policy_violations' => $policyViolationCount,
                'diagnostics' => count($diagnostics),
            ],
            'records' => $recordSummaries,
            'revisions' => $records,
            'diagnostics' => $diagnostics,
            'canonical_head_selection' => 'NOT_PERFORMED',
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
            'dispatch_status' => 'NOT_DISPATCHED',
            'approval_status' => 'NOT_REQUESTED',
            'execution_authorized' => false,
            'canonical_promotion' => 'NOT_AUTHORIZED',
            'persistence' => 'NOT_ATTEMPTED',
        ];
    }
}
