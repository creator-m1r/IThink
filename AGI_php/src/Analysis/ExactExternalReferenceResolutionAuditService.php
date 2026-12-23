<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use Throwable;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-83 — exact external reference resolution audit.
 *
 * Consumes observations produced by an explicitly selected owner adapter.
 * This class performs no network access and never substitutes a latest revision.
 * Availability, exact identity, content integrity and owner-origin evidence are
 * independent dimensions and are never collapsed into one "verified" boolean.
 */
final class ExactExternalReferenceResolutionAuditService
{
    public const SERVICE_ID = 'AL-AR04-272-83';
    public const RECORD_TYPE = 'external_reference_resolution_audit';
    public const MEMORY_NAMESPACE = 'analysis/reference_resolution_audits';
    public const SCHEMA_VERSION = '1.0.0';
    public const MAX_REFERENCES = 70000;
    public const MAX_OBSERVATIONS = 70000;
    public const MAX_AUDIT_BYTES = 67108864;

    private const OUTCOMES = [
        'EXACT_REVISION_RETURNED',
        'NOT_FOUND',
        'GONE',
        'FORBIDDEN',
        'TEMPORARILY_UNAVAILABLE',
        'TIMEOUT',
        'OWNER_UNREACHABLE',
        'UNSUPPORTED_RESOLVER',
        'MALFORMED_RESPONSE',
        'NOT_ATTEMPTED',
    ];

    public function __construct(
        private readonly MemoryRepository $memory,
        private readonly ScientificAssessmentSnapshotPersistenceService $snapshots
    ) {
    }

    /**
     * @param array<string,mixed> $snapshotRef
     * @param list<array<string,mixed>> $observations
     * @return array<string,mixed>
     */
    public function audit(
        array $snapshotRef,
        string $snapshotContentHash,
        array $observations,
        string $actor,
        string $auditRunId
    ): array {
        if (trim($actor) === '' || trim($auditRunId) === '') {
            throw new InvalidArgumentException('AL27283_ACTOR_AND_RUN_ID_REQUIRED');
        }
        if (!is_string($snapshotContentHash)
            || preg_match('/\A[a-f0-9]{64}\z/', $snapshotContentHash) !== 1) {
            throw new InvalidArgumentException('AL27283_SNAPSHOT_HASH_INVALID');
        }
        if (!array_is_list($observations) || count($observations) > self::MAX_OBSERVATIONS) {
            throw new InvalidArgumentException('AL27283_OBSERVATION_LIST_INVALID');
        }

        $snapshot = $this->snapshots->readExact($snapshotRef, $snapshotContentHash);
        if (($snapshot['status'] ?? null) !== 'ASSESSMENT_SNAPSHOT_EXACT_REVISION_VERIFIED') {
            return [
                'status' => 'EXTERNAL_REFERENCE_AUDIT_SNAPSHOT_NOT_VERIFIED',
                'snapshot_status' => $snapshot['status'] ?? 'UNKNOWN',
                'persistence' => 'NOT_ATTEMPTED',
                'scientific_validation' => 'NOT_PERFORMED',
                'claim_truth_changed' => false,
                'canonical_promotion' => 'NOT_PROMOTED',
                'execution_authorized' => false,
            ];
        }

        $expected = $this->collectExpectedReferences($snapshot['assessment'], $snapshot['provenance']);
        if (count($expected) > self::MAX_REFERENCES) {
            throw new InvalidArgumentException('AL27283_REFERENCE_BUDGET_EXCEEDED');
        }
        if (count($observations) > count($expected)) {
            throw new InvalidArgumentException('AL27283_TOO_MANY_OBSERVATIONS');
        }

        $byKey = [];
        foreach ($observations as $position => $observation) {
            if (!is_array($observation) || !is_array($observation['object_ref'] ?? null)) {
                throw new InvalidArgumentException('AL27283_OBSERVATION_ENVELOPE_INVALID:' . $position);
            }
            $allowedKeys = [
                'object_ref','outcome','observed_object_ref','observed_content_hash',
                'owner_origin','resolver_id','transport_status','observed_at','diagnostic_code',
            ];
            if (array_diff(array_keys($observation), $allowedKeys) !== []) {
                throw new InvalidArgumentException('AL27283_OBSERVATION_UNKNOWN_FIELDS:' . $position);
            }
            $ref = $observation['object_ref'];
            $this->assertObjectRef($ref, 'AL27283_OBSERVATION_OBJECT_REF_INVALID:' . $position);
            $key = self::objectRefKey($ref);
            if (!isset($expected[$key])) {
                throw new InvalidArgumentException('AL27283_UNEXPECTED_REFERENCE_OBSERVATION:' . $position);
            }
            if (isset($byKey[$key])) {
                throw new InvalidArgumentException('AL27283_DUPLICATE_REFERENCE_OBSERVATION:' . $position);
            }
            $byKey[$key] = $this->normalizeObservation($observation, $expected[$key]);
        }

        $results = [];
        foreach ($expected as $key => $reference) {
            $results[] = $byKey[$key] ?? $this->notAttempted($reference);
        }
        usort($results, static fn(array $a, array $b): int =>
            self::objectRefKey($a['object_ref']) <=> self::objectRefKey($b['object_ref'])
        );

        $counts = [
            'expected_references' => count($expected),
            'observed_references' => count($byKey),
            'not_attempted' => 0,
            'exact_revision_available' => 0,
            'exact_identity_matches' => 0,
            'content_integrity_matches' => 0,
            'owner_origin_confirmed' => 0,
            'unresolved_or_unavailable' => 0,
            'mismatched' => 0,
        ];
        foreach ($results as $result) {
            if ($result['availability'] === 'NOT_ATTEMPTED') $counts['not_attempted']++;
            if ($result['availability'] === 'AVAILABLE') $counts['exact_revision_available']++;
            if ($result['identity'] === 'EXACT_MATCH') $counts['exact_identity_matches']++;
            if ($result['content_integrity'] === 'MATCH') $counts['content_integrity_matches']++;
            if ($result['owner_origin'] === 'CRYPTOGRAPHICALLY_VERIFIED') $counts['owner_origin_confirmed']++;
            if (in_array($result['availability'], ['NOT_FOUND','GONE','FORBIDDEN','TEMPORARILY_UNAVAILABLE','TIMEOUT','OWNER_UNREACHABLE','UNSUPPORTED_RESOLVER','NOT_ATTEMPTED','MALFORMED_RESPONSE'], true)) {
                $counts['unresolved_or_unavailable']++;
            }
            if ($result['identity'] === 'MISMATCH' || $result['content_integrity'] === 'MISMATCH') $counts['mismatched']++;
        }

        $allAttempted = $counts['not_attempted'] === 0;
        $allAvailable = $counts['exact_revision_available'] === $counts['expected_references'];
        $allIdentity = $counts['exact_identity_matches'] === $counts['expected_references'];
        $allContent = $counts['content_integrity_matches'] === $counts['expected_references'];
        $allOwnerConfirmed = $counts['owner_origin_confirmed'] === $counts['expected_references'];
        $auditBody = [
            'schema_version' => self::SCHEMA_VERSION,
            'service_id' => self::SERVICE_ID,
            'audit_run_id' => $auditRunId,
            'snapshot_ref' => $snapshotRef,
            'snapshot_content_hash' => $snapshotContentHash,
            'snapshot_sha256' => $snapshot['snapshot_sha256'],
            'assessment_digest' => $snapshot['assessment_digest'],
            'observations' => $results,
            'counts' => $counts,
            'summary' => [
                'attempt_coverage' => $allAttempted ? 'COMPLETE' : 'INCOMPLETE',
                'exact_revision_availability' => $allAvailable ? 'ALL_AVAILABLE' : 'NOT_ALL_AVAILABLE',
                'exact_identity' => $allIdentity ? 'ALL_MATCH' : 'NOT_ALL_MATCH',
                'content_integrity' => $allContent ? 'ALL_MATCH' : 'NOT_ALL_MATCH',
                'owner_origin_evidence' => $allOwnerConfirmed ? 'ALL_CONFIRMED' : 'NOT_ALL_CONFIRMED',
            ],
            'interpretation' => [
                'scientific_validation' => 'NOT_PERFORMED',
                'claim_truth_changed' => false,
                'canonical_promotion' => 'NOT_PROMOTED',
                'approval_status' => 'NOT_REQUESTED',
                'dispatch_status' => 'NOT_DISPATCHED',
                'execution_authorized' => false,
            ],
            'initiated_by' => $actor,
        ];
        $canonical = MemoryRepository::encodeCanonical($auditBody);
        if (strlen($canonical) > self::MAX_AUDIT_BYTES) {
            throw new InvalidArgumentException('AL27283_AUDIT_RESOURCE_BUDGET_EXCEEDED');
        }
        $digest = hash('sha256', $canonical);
        $recordId = 'ERAR-' . $digest;
        $content = $auditBody + [
            'audit_id' => $recordId,
            'audit_sha256' => $digest,
        ];
        $contentHash = hash('sha256', MemoryRepository::encodeCanonical($content));

        $existing = $this->memory->getRecord($recordId, 1);
        if ($existing !== null) {
            return $this->verifyStored($existing, $recordId, $contentHash, $digest, false);
        }

        try {
            $stored = $this->memory->storeRecord([
                'record_id' => $recordId,
                'namespace' => self::MEMORY_NAMESPACE,
                'record_type' => self::RECORD_TYPE,
                'logical_key' => $recordId,
                'title' => 'External reference resolution audit ' . substr($digest, 0, 16),
                'content' => $content,
                'status' => 'candidate',
                'created_by' => $actor,
                'change_reason' => 'immutable_exact_external_reference_resolution_audit',
            ]);
        } catch (Throwable $error) {
            $raced = $this->memory->getRecord($recordId, 1);
            if ($raced !== null) return $this->verifyStored($raced, $recordId, $contentHash, $digest, false);
            throw $error;
        }

        $readBack = $this->memory->getRecord($recordId, 1);
        if ($readBack === null) {
            return [
                'status' => 'EXTERNAL_REFERENCE_AUDIT_COMMITTED_READBACK_MISSING',
                'record_id' => $recordId,
                'persistence' => 'COMMITTED_READBACK_UNVERIFIED',
            ];
        }
        return $this->verifyStored($readBack, $recordId, $contentHash, $digest, true, (int) ($stored['version_no'] ?? 1));
    }

    /** @param array<string,mixed> $assessment @param array<string,mixed> $provenance
     *  @return array<string,array<string,mixed>> */
    private function collectExpectedReferences(array $assessment, array $provenance): array
    {
        $expected = [];
        foreach (['verified_dossiers', 'unresolved_dossiers'] as $collection) {
            foreach (($assessment[$collection] ?? []) as $dossier) {
                if (!is_array($dossier) || !is_array($dossier['object_ref'] ?? null)) continue;
                $ref = $dossier['object_ref'];
                $this->assertObjectRef($ref, 'AL27283_SNAPSHOT_DID_REFERENCE_INVALID');
                $key = self::objectRefKey($ref);
                if (isset($expected[$key])) throw new InvalidArgumentException('AL27283_SNAPSHOT_REFERENCE_DUPLICATE');
                $expected[$key] = [
                    'object_ref' => $ref,
                    'reference_kind' => 'DID',
                    'expected_content_hash' => $dossier['content_hash'] ?? null,
                    'snapshot_classification' => $dossier['status'] ?? 'UNCLASSIFIED',
                ];
            }
        }
        foreach (($provenance['dependency_manifests'] ?? []) as $manifest) {
            if (!is_array($manifest) || !is_array($manifest['object_ref'] ?? null)) {
                throw new InvalidArgumentException('AL27283_SNAPSHOT_MANIFEST_REFERENCE_INVALID');
            }
            $ref = $manifest['object_ref'];
            $this->assertObjectRef($ref, 'AL27283_SNAPSHOT_MANIFEST_REFERENCE_INVALID');
            $key = self::objectRefKey($ref);
            if (isset($expected[$key])) throw new InvalidArgumentException('AL27283_SNAPSHOT_REFERENCE_DUPLICATE');
            $expected[$key] = [
                'object_ref' => $ref,
                'reference_kind' => 'DEPENDENCY_MANIFEST',
                'expected_content_hash' => $manifest['content_hash'] ?? null,
                'snapshot_classification' => 'MANIFEST_PINNED_BY_ASSESSMENT',
            ];
        }
        return $expected;
    }

    /** @param array<string,mixed> $observation @param array<string,mixed> $expected */
    private function normalizeObservation(array $observation, array $expected): array
    {
        $outcome = $observation['outcome'] ?? null;
        if (!is_string($outcome) || !in_array($outcome, self::OUTCOMES, true)) {
            throw new InvalidArgumentException('AL27283_OBSERVATION_OUTCOME_INVALID');
        }
        $observedRef = $observation['observed_object_ref'] ?? null;
        $observedHash = $observation['observed_content_hash'] ?? null;
        $ownerOrigin = $observation['owner_origin'] ?? 'NOT_ASSESSED';
        $resolverId = $observation['resolver_id'] ?? null;
        $observedAt = $observation['observed_at'] ?? null;
        $transportStatus = $observation['transport_status'] ?? null;

        if (!is_string($ownerOrigin) || !in_array($ownerOrigin, ['OWNER_ASSERTED','UNCONFIRMED','NOT_ASSESSED'], true)
            || !is_string($resolverId) || trim($resolverId) === '' || strlen($resolverId) > 256
            || !is_string($observedAt)
            || preg_match('/\\A\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}(?:\\.\\d+)?(?:Z|[+-]\\d{2}:\\d{2})\\z/', $observedAt) !== 1) {
            throw new InvalidArgumentException('AL27283_OBSERVATION_PROVENANCE_INVALID');
        }
        if ($transportStatus !== null && (!is_int($transportStatus) || $transportStatus < 100 || $transportStatus > 599)) {
            throw new InvalidArgumentException('AL27283_TRANSPORT_STATUS_INVALID');
        }
        $statusCompatible = match ($outcome) {
            'EXACT_REVISION_RETURNED' => $transportStatus !== null && $transportStatus >= 200 && $transportStatus < 300,
            'NOT_FOUND' => $transportStatus === 404,
            'GONE' => $transportStatus === 410,
            'FORBIDDEN' => in_array($transportStatus, [403, 404], true),
            'TEMPORARILY_UNAVAILABLE' => $transportStatus === 503,
            'TIMEOUT' => $transportStatus === null || in_array($transportStatus, [408, 504], true),
            default => $transportStatus === null,
        };
        if (!$statusCompatible) {
            throw new InvalidArgumentException('AL27283_OUTCOME_TRANSPORT_STATUS_MISMATCH');
        }
        $diagnosticCode = $observation['diagnostic_code'] ?? null;
        if ($diagnosticCode !== null && (!is_string($diagnosticCode) || trim($diagnosticCode) === '')) {
            throw new InvalidArgumentException('AL27283_DIAGNOSTIC_CODE_INVALID');
        }

        $availability = match ($outcome) {
            'EXACT_REVISION_RETURNED' => 'AVAILABLE',
            'NOT_FOUND' => 'NOT_FOUND',
            'GONE' => 'GONE',
            'FORBIDDEN' => 'FORBIDDEN',
            'TEMPORARILY_UNAVAILABLE' => 'TEMPORARILY_UNAVAILABLE',
            'TIMEOUT' => 'TIMEOUT',
            'OWNER_UNREACHABLE' => 'OWNER_UNREACHABLE',
            'UNSUPPORTED_RESOLVER' => 'UNSUPPORTED_RESOLVER',
            'MALFORMED_RESPONSE' => 'MALFORMED_RESPONSE',
            default => 'NOT_ATTEMPTED',
        };

        $identity = 'NOT_ASSESSED';
        $contentIntegrity = 'NOT_ASSESSED';
        $actualHash = null;
        if ($outcome === 'EXACT_REVISION_RETURNED') {
            if (!is_array($observedRef)) {
                $identity = 'MISMATCH';
                $contentIntegrity = 'NOT_ASSESSED';
            } else {
                $this->assertObjectRef($observedRef, 'AL27283_OBSERVED_OBJECT_REF_INVALID');
                $identity = self::objectRefKey($observedRef) === self::objectRefKey($expected['object_ref'])
                    ? 'EXACT_MATCH' : 'MISMATCH';
            }
            if (is_string($observedHash) && preg_match('/\A[a-f0-9]{64}\z/', $observedHash) === 1) {
                $actualHash = $observedHash;
                $expectedHash = $expected['expected_content_hash'];
                $contentIntegrity = is_string($expectedHash)
                    && preg_match('/\A[a-f0-9]{64}\z/', $expectedHash) === 1
                    ? (hash_equals($expectedHash, $observedHash) ? 'MATCH' : 'MISMATCH')
                    : 'EXPECTED_HASH_UNAVAILABLE';
            } else {
                $contentIntegrity = 'OBSERVED_HASH_UNAVAILABLE';
            }
        }

        return [
            'object_ref' => $expected['object_ref'],
            'reference_kind' => $expected['reference_kind'],
            'expected_content_hash' => $expected['expected_content_hash'],
            'snapshot_classification' => $expected['snapshot_classification'],
            'outcome' => $outcome,
            'availability' => $availability,
            'identity' => $identity,
            'observed_object_ref' => $observedRef,
            'content_integrity' => $contentIntegrity,
            'observed_content_hash' => $actualHash,
            'owner_origin' => $ownerOrigin === 'OWNER_ASSERTED' ? 'ASSERTED_NOT_VERIFIED' : $ownerOrigin,
            'resolver_id' => $resolverId,
            'transport_status' => $transportStatus,
            'observed_at' => $observedAt,
            'diagnostic_code' => $diagnosticCode,
        ];
    }

    /** @param array<string,mixed> $reference */
    private function notAttempted(array $reference): array
    {
        return [
            'object_ref' => $reference['object_ref'],
            'reference_kind' => $reference['reference_kind'],
            'expected_content_hash' => $reference['expected_content_hash'],
            'snapshot_classification' => $reference['snapshot_classification'],
            'outcome' => 'NOT_ATTEMPTED',
            'availability' => 'NOT_ATTEMPTED',
            'identity' => 'NOT_ASSESSED',
            'observed_object_ref' => null,
            'content_integrity' => 'NOT_ASSESSED',
            'observed_content_hash' => null,
            'owner_origin' => 'NOT_ASSESSED',
            'resolver_id' => 'NO_RESOLVER_OBSERVATION',
            'transport_status' => null,
            'observed_at' => null,
            'diagnostic_code' => 'EXTERNAL_REFERENCE_NOT_ATTEMPTED',
        ];
    }

    /** @param array<string,mixed> $ref */
    private function assertObjectRef(array $ref, string $code): void
    {
        if (count($ref) !== 4
            || array_diff(array_keys($ref), ['owner_id','object_type','stable_id','revision_id']) !== []
            || array_diff(['owner_id','object_type','stable_id','revision_id'], array_keys($ref)) !== []
            || !is_string($ref['owner_id'] ?? null) || trim($ref['owner_id']) === ''
            || !is_string($ref['object_type'] ?? null) || trim($ref['object_type']) === ''
            || !is_string($ref['stable_id'] ?? null) || trim($ref['stable_id']) === ''
            || !is_int($ref['revision_id'] ?? null) || $ref['revision_id'] < 1) {
            throw new InvalidArgumentException($code);
        }
    }

    /** @param array<string,mixed> $ref */
    private static function objectRefKey(array $ref): string
    {
        return hash('sha256', MemoryRepository::encodeCanonical([
            'owner_id' => $ref['owner_id'],
            'object_type' => $ref['object_type'],
            'stable_id' => $ref['stable_id'],
            'revision_id' => $ref['revision_id'],
        ]));
    }

    /** @param array<string,mixed> $record @return array<string,mixed> */
    private function verifyStored(
        array $record,
        string $recordId,
        string $expectedHash,
        string $digest,
        bool $created,
        int $version = 1
    ): array {
        $storedContent = $record['content'] ?? [];
        $storedDigestBody = $storedContent;
        unset($storedDigestBody['audit_id'], $storedDigestBody['audit_sha256']);
        $actual = hash('sha256', MemoryRepository::encodeCanonical($storedContent));
        $actualDigest = hash('sha256', MemoryRepository::encodeCanonical($storedDigestBody));
        if (($record['record_id'] ?? null) !== $recordId
            || ($record['record_type'] ?? null) !== self::RECORD_TYPE
            || ($record['namespace_key'] ?? null) !== self::MEMORY_NAMESPACE
            || (int) ($record['version_no'] ?? 0) !== 1
            || (int) ($record['current_version'] ?? 0) !== 1
            || !hash_equals($expectedHash, $actual)
            || !hash_equals((string) ($record['content_hash'] ?? ''), $actual)
            || ($record['content']['audit_id'] ?? null) !== $recordId
            || ($record['content']['audit_sha256'] ?? null) !== $digest
            || !hash_equals($digest, $actualDigest)) {
            return [
                'status' => 'EXTERNAL_REFERENCE_AUDIT_IDENTITY_CONFLICT',
                'record_id' => $recordId,
                'persistence' => 'NOT_VERIFIED',
            ];
        }
        return [
            'status' => 'EXTERNAL_REFERENCE_AUDIT_PERSISTED',
            'record_id' => $recordId,
            'record_version' => 1,
            'object_ref' => [
                'owner_id' => 'memory_core',
                'object_type' => self::RECORD_TYPE,
                'stable_id' => $recordId,
                'revision_id' => 1,
            ],
            'content_hash' => $actual,
            'audit_sha256' => $digest,
            'counts' => $record['content']['counts'],
            'summary' => $record['content']['summary'],
            'created' => $created,
            'persistence' => 'COMMITTED_AND_READBACK_VERIFIED',
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorized' => false,
        ];
    }
}
