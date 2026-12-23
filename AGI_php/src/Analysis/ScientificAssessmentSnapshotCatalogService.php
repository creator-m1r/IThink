<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-82 — bounded, read-only catalog for immutable scientific assessment snapshots.
 *
 * Enumerates exact Memory Core revisions, verifies their content and snapshot
 * envelopes, and exposes compact provenance indexes without selecting a
 * canonical scientific result or resolving external owners to their latest state.
 */
final class ScientificAssessmentSnapshotCatalogService
{
    public const DEFAULT_MAX_REVISIONS = 1000;
    public const MAX_REVISIONS = 9999;
    public const DEFAULT_MAX_TOTAL_BYTES = 67108864;
    public const MAX_TOTAL_BYTES = 536870912;

    public function __construct(
        private readonly MemoryRepository $memory,
        private readonly ScientificAssessmentSnapshotPersistenceService $snapshots
    ) {
    }

    /**
     * @return array<string,mixed>
     */
    public function catalog(
        int $maxRevisions = self::DEFAULT_MAX_REVISIONS,
        int $maxTotalBytes = self::DEFAULT_MAX_TOTAL_BYTES
    ): array {
        if ($maxRevisions < 1 || $maxRevisions > self::MAX_REVISIONS) {
            throw new InvalidArgumentException('AL27282_CATALOG_REVISION_LIMIT_INVALID');
        }
        if ($maxTotalBytes < 1 || $maxTotalBytes > self::MAX_TOTAL_BYTES) {
            throw new InvalidArgumentException('AL27282_CATALOG_BYTE_BUDGET_INVALID');
        }

        $rows = $this->memory->listRecordVersionsByType(
            ScientificAssessmentSnapshotPersistenceService::RECORD_TYPE,
            ScientificAssessmentSnapshotPersistenceService::MEMORY_NAMESPACE,
            $maxRevisions + 1
        );
        $truncated = count($rows) > $maxRevisions;
        if ($truncated) {
            $rows = array_slice($rows, 0, $maxRevisions);
        }

        $groups = [];
        foreach ($rows as $metadata) {
            $recordId = (string) $metadata['record_id'];
            $groups[$recordId]['metadata'][] = $metadata;
            $groups[$recordId]['versions'][] = (int) $metadata['version_no'];
            $groups[$recordId]['current_version'] = (int) $metadata['current_version'];
        }

        $revisions = [];
        $diagnostics = [];
        $bytesExamined = 0;

        foreach ($rows as $metadata) {
            $recordId = (string) $metadata['record_id'];
            $version = (int) $metadata['version_no'];
            $objectRef = [
                'owner_id' => 'memory_core',
                'object_type' => ScientificAssessmentSnapshotPersistenceService::RECORD_TYPE,
                'stable_id' => $recordId,
                'revision_id' => $version,
            ];

            $exact = $this->memory->getRecord($recordId, $version);
            if ($exact === null) {
                $revisions[] = [
                    'record_id' => $recordId,
                    'revision_id' => $version,
                    'object_ref' => $objectRef,
                    'status' => 'ASSESSMENT_CATALOG_EXACT_REVISION_MISSING',
                    'verification' => 'NOT_VERIFIED',
                ];
                $diagnostics[] = [
                    'code' => 'ASSESSMENT_CATALOG_EXACT_REVISION_MISSING',
                    'record_id' => $recordId,
                    'revision_id' => $version,
                ];
                continue;
            }

            $canonicalJson = MemoryRepository::encodeCanonical($exact['content'] ?? []);
            $canonicalBytes = strlen($canonicalJson);
            if ($bytesExamined + $canonicalBytes > $maxTotalBytes) {
                $revisions[] = [
                    'record_id' => $recordId,
                    'revision_id' => $version,
                    'object_ref' => $objectRef,
                    'status' => 'ASSESSMENT_CATALOG_BYTE_BUDGET_NOT_PROCESSED',
                    'verification' => 'NOT_VERIFIED',
                ];
                $diagnostics[] = [
                    'code' => 'ASSESSMENT_CATALOG_BYTE_BUDGET_EXCEEDED',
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
            $actualHash = hash('sha256', $canonicalJson);
            $metadataMatches = ($exact['record_id'] ?? null) === $recordId
                && ($exact['record_type'] ?? null) === ScientificAssessmentSnapshotPersistenceService::RECORD_TYPE
                && ($exact['namespace_key'] ?? null) === ScientificAssessmentSnapshotPersistenceService::MEMORY_NAMESPACE
                && (int) ($exact['version_no'] ?? 0) === $version
                && (int) ($exact['current_version'] ?? 0) === (int) $metadata['current_version']
                && hash_equals((string) $metadata['content_hash'], $actualHash)
                && hash_equals((string) ($exact['content_hash'] ?? ''), $actualHash);

            if (!$metadataMatches) {
                $revisions[] = [
                    'record_id' => $recordId,
                    'revision_id' => $version,
                    'current_version' => (int) $metadata['current_version'],
                    'object_ref' => $objectRef,
                    'content_hash' => $actualHash,
                    'status' => 'ASSESSMENT_CATALOG_METADATA_OR_HASH_MISMATCH',
                    'verification' => 'FAILED',
                ];
                $diagnostics[] = [
                    'code' => 'ASSESSMENT_CATALOG_METADATA_OR_HASH_MISMATCH',
                    'record_id' => $recordId,
                    'revision_id' => $version,
                ];
                continue;
            }

            $verified = $this->snapshots->readExact($objectRef, $actualHash);
            $verifiedStatus = $verified['status'] ?? 'UNKNOWN';
            $isVerified = $verifiedStatus === 'ASSESSMENT_SNAPSHOT_EXACT_REVISION_VERIFIED';
            $entry = [
                'record_id' => $recordId,
                'revision_id' => $version,
                'current_version' => (int) $metadata['current_version'],
                'is_record_head' => $version === (int) $metadata['current_version'],
                'object_ref' => $objectRef,
                'content_hash' => $actualHash,
                'status' => $isVerified
                    ? 'ASSESSMENT_CATALOG_REVISION_VERIFIED'
                    : 'ASSESSMENT_CATALOG_REVISION_INVALID',
                'snapshot_verification_status' => $verifiedStatus,
                'verification' => $isVerified ? 'VERIFIED' : 'FAILED',
                'snapshot_sha256' => $verified['snapshot_sha256'] ?? null,
                'assessment_digest' => $verified['assessment_digest'] ?? null,
                'assessment_status' => $verified['assessment']['status'] ?? null,
                'assessment_counts' => $verified['assessment']['counts'] ?? null,
                'graph_counts' => $verified['assessment']['graph']['counts'] ?? null,
                'graph_status' => $verified['assessment']['graph']['status'] ?? null,
                'diagnostic_count' => is_array($verified['assessment']['diagnostics'] ?? null)
                    ? count($verified['assessment']['diagnostics']) : null,
                'provenance_index' => $isVerified
                    ? $this->buildProvenanceIndex($verified['assessment'], $verified['provenance'])
                    : null,
                'version_created_at' => $exact['version_created_at'] ?? null,
                'version_created_by' => $exact['version_created_by'] ?? null,
                'change_reason' => $exact['change_reason'] ?? null,
            ];
            $revisions[] = $entry;

            if (!$isVerified) {
                $diagnostics[] = [
                    'code' => 'ASSESSMENT_CATALOG_SNAPSHOT_ENVELOPE_INVALID',
                    'record_id' => $recordId,
                    'revision_id' => $version,
                    'reason' => $verifiedStatus,
                ];
            }
        }

        $verifiedByRecord = [];
        $revisionStates = [];
        foreach ($revisions as $revision) {
            $recordId = $revision['record_id'];
            $revisionStates[$recordId][] = $revision['verification'];
            if ($revision['verification'] === 'VERIFIED') {
                $verifiedByRecord[$recordId] = ($verifiedByRecord[$recordId] ?? 0) + 1;
            }
        }

        $recordSummaries = [];
        foreach ($groups as $recordId => $group) {
            $versions = $group['versions'];
            sort($versions, SORT_NUMERIC);
            $head = (int) $group['current_version'];
            $processedStates = $revisionStates[$recordId] ?? [];
            $unprocessed = count($processedStates) < count($versions);
            $policyViolation = $head !== 1 || count($versions) !== 1 || $versions !== [1];
            $verifiedCount = $verifiedByRecord[$recordId] ?? 0;

            $recordSummaries[] = [
                'record_id' => $recordId,
                'current_version' => $head,
                'enumerated_revisions' => $versions,
                'processed_revisions' => count($processedStates),
                'verified_revisions' => $verifiedCount,
                'status' => $unprocessed
                    ? 'CATALOG_RECORD_PARTIALLY_PROCESSED'
                    : ($policyViolation
                        ? 'IMMUTABILITY_POLICY_VIOLATION'
                        : ($verifiedCount === 1 ? 'ASSESSMENT_SNAPSHOT_INTEGRITY_VERIFIED' : 'ASSESSMENT_SNAPSHOT_INTEGRITY_UNVERIFIED')),
            ];

            if ($policyViolation) {
                $diagnostics[] = [
                    'code' => 'ASSESSMENT_SNAPSHOT_UNEXPECTED_REVISION_HISTORY',
                    'record_id' => $recordId,
                    'current_version' => $head,
                    'enumerated_revisions' => $versions,
                ];
            }
        }

        usort($revisions, static fn(array $a, array $b): int =>
            [$a['record_id'], $a['revision_id']] <=> [$b['record_id'], $b['revision_id']]
        );
        usort($recordSummaries, static fn(array $a, array $b): int =>
            $a['record_id'] <=> $b['record_id']
        );
        usort($diagnostics, static fn(array $a, array $b): int => $a <=> $b);

        $verifiedRevisionCount = count(array_filter(
            $revisions,
            static fn(array $item): bool => $item['verification'] === 'VERIFIED'
        ));
        $invalidRevisionCount = count(array_filter(
            $revisions,
            static fn(array $item): bool => $item['verification'] === 'FAILED'
                || $item['status'] === 'ASSESSMENT_CATALOG_EXACT_REVISION_MISSING'
        ));
        $unverifiedRevisionCount = count($revisions) - $verifiedRevisionCount;
        $policyViolationCount = count(array_filter(
            $recordSummaries,
            static fn(array $item): bool => $item['status'] === 'IMMUTABILITY_POLICY_VIOLATION'
        ));
        $complete = !$truncated
            && $unverifiedRevisionCount === 0
            && $policyViolationCount === 0;

        return [
            'status' => $truncated
                ? 'ASSESSMENT_SNAPSHOT_CATALOG_TRUNCATED'
                : ($complete ? 'ASSESSMENT_SNAPSHOT_CATALOG_COMPLETE' : 'ASSESSMENT_SNAPSHOT_CATALOG_WITH_FINDINGS'),
            'scope' => [
                'record_type' => ScientificAssessmentSnapshotPersistenceService::RECORD_TYPE,
                'namespace' => ScientificAssessmentSnapshotPersistenceService::MEMORY_NAMESPACE,
                'max_revisions' => $maxRevisions,
                'max_total_bytes' => $maxTotalBytes,
                'bytes_examined' => $bytesExamined,
                'truncated' => $truncated,
            ],
            'counts' => [
                'records' => count($recordSummaries),
                'revisions' => count($revisions),
                'verified_revisions' => $verifiedRevisionCount,
                'invalid_revisions' => $invalidRevisionCount,
                'unverified_revisions' => $unverifiedRevisionCount,
                'immutability_policy_violations' => $policyViolationCount,
                'diagnostics' => count($diagnostics),
            ],
            'records' => $recordSummaries,
            'revisions' => $revisions,
            'diagnostics' => $diagnostics,
            'canonical_assessment_selection' => 'NOT_PERFORMED',
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
            'approval_status' => 'NOT_REQUESTED',
            'dispatch_status' => 'NOT_DISPATCHED',
            'execution_authorized' => false,
            'canonical_promotion' => 'NOT_AUTHORIZED',
            'persistence' => 'NOT_ATTEMPTED',
        ];
    }

    /**
     * Compact navigational index; exact references only, no owner resolution.
     * @param array<string,mixed> $assessment
     * @param array<string,mixed> $provenance
     * @return array<string,mixed>
     */
    private function buildProvenanceIndex(array $assessment, array $provenance): array
    {
        $didRevisions = [];
        foreach (['verified_dossiers', 'unresolved_dossiers'] as $collection) {
            foreach (($assessment[$collection] ?? []) as $dossier) {
                if (!is_array($dossier) || !is_array($dossier['object_ref'] ?? null)) {
                    continue;
                }
                $didRevisions[] = [
                    'status' => $dossier['status'] ?? 'UNCLASSIFIED',
                    'object_ref' => $dossier['object_ref'],
                    'content_hash' => $dossier['content_hash'] ?? null,
                ];
            }
        }
        usort($didRevisions, static fn(array $a, array $b): int =>
            MemoryRepository::encodeCanonical($a['object_ref']) <=> MemoryRepository::encodeCanonical($b['object_ref'])
        );

        $manifestRevisions = [];
        foreach (($provenance['dependency_manifests'] ?? []) as $manifest) {
            $manifestRevisions[] = [
                'record_id' => $manifest['record_id'] ?? null,
                'revision_id' => $manifest['revision_id'] ?? null,
                'object_ref' => $manifest['object_ref'] ?? null,
                'content_hash' => $manifest['content_hash'] ?? null,
            ];
        }
        usort($manifestRevisions, static fn(array $a, array $b): int =>
            [$a['record_id'], $a['revision_id']] <=> [$b['record_id'], $b['revision_id']]
        );

        $algorithmArtifacts = [];
        foreach (($provenance['algorithm_manifest'] ?? []) as $algorithm) {
            $algorithmArtifacts[] = [
                'component_id' => $algorithm['component_id'] ?? null,
                'version' => $algorithm['version'] ?? null,
                'repository' => $algorithm['repository'] ?? null,
                'commit_sha' => $algorithm['commit_sha'] ?? null,
                'path' => $algorithm['path'] ?? null,
                'source_sha256' => $algorithm['source_sha256'] ?? null,
            ];
        }
        usort($algorithmArtifacts, static fn(array $a, array $b): int =>
            $a['component_id'] <=> $b['component_id']
        );

        return [
            'did_revision_count' => count($didRevisions),
            'did_revisions' => $didRevisions,
            'dependency_manifest_revision_count' => count($manifestRevisions),
            'dependency_manifest_revisions' => $manifestRevisions,
            'algorithm_artifact_count' => count($algorithmArtifacts),
            'algorithm_artifacts' => $algorithmArtifacts,
        ];
    }
}
