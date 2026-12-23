<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Ownership\OwnerAdapterRegistry;
use Throwable;

/**
 * AL-272-75 — append-only assessment of the present state of pinned provenance.
 *
 * Historical DID and manifest records are read-only inputs. This service
 * resolves each exact source revision, compares canonical hashes and evaluates
 * only explicitly declared owner lifecycle/current-revision metadata.
 */
final class ProvenanceRevalidationService
{
    public const SERVICE_ID = 'AL-AR04-272-75';
    public const POLICY_VERSION = '1.0.0';
    public const ASSESSMENT_RECORD_TYPE = 'source_provenance_assessment';
    public const MANIFEST_RECORD_TYPE = 'derived_insight_provenance_manifest';
    public const CONSISTENCY_MODEL = 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER';
    public const MAX_BINDINGS = 2500;
    public const MAX_MANIFEST_BYTES = 4194304;
    public const MAX_ASSESSMENT_BYTES = 4194304;
    public const MAX_SINGLE_SOURCE_CONTENT_BYTES = 8388608;
    public const MAX_TOTAL_SOURCE_CONTENT_BYTES = 16777216;
    private const REVOKED_STATES = ['revoked', 'withdrawn', 'retracted', 'deleted', 'invalidated'];
    private const ACCESS_REVOKED_STATES = ['access_revoked', 'access_withdrawn', 'restricted_access'];

    public function __construct(
        private readonly MemoryRepository $memory,
        private readonly OwnerAdapterRegistry $registry
    ) {
    }

    /** @param array<string,mixed> $request */
    public function assess(array $request): array
    {
        try {
            return $this->assessInternal($request);
        } catch (Throwable) {
            return $this->failure('PROVENANCE_REVALIDATION_INTERNAL_ERROR');
        }
    }

    /** @param array<string,mixed> $request */
    private function assessInternal(array $request): array
    {
        if (!$this->exactKeys($request, [
            'manifest_ref','assessment_id','namespace','assessed_at','actor_id'
        ])) return $this->failure('PROVENANCE_REVALIDATION_REQUEST_INVALID');

        $manifestRef = $request['manifest_ref'];
        if (!is_array($manifestRef) || !$this->validObjectRef($manifestRef)
            || $manifestRef['owner_id'] !== 'memory_core'
            || $manifestRef['object_type'] !== self::MANIFEST_RECORD_TYPE
            || !$this->validIdentifier($request['assessment_id'] ?? null)
            || !$this->validIdentifier($request['namespace'] ?? null)
            || !$this->validIdentifier($request['actor_id'] ?? null)
            || !$this->validTimestamp($request['assessed_at'] ?? null)) {
            return $this->failure('PROVENANCE_REVALIDATION_REQUEST_INVALID');
        }

        $manifestResult = $this->registry->resolve($manifestRef);
        if (($manifestResult['status'] ?? null) !== 'RESOLVED'
            || ($manifestResult['resolved_ref'] ?? null) !== $manifestRef) {
            return $this->failure('PROVENANCE_MANIFEST_UNAVAILABLE', [
                'owner_resolution_status' => $manifestResult['status'] ?? 'MALFORMED',
            ]);
        }
        $manifest = $manifestResult['content'];
        $manifestHash = $manifestResult['content_hash'];
        if (!is_array($manifest) || !is_string($manifestHash)
            || strlen(MemoryRepository::encodeCanonical($manifest)) > self::MAX_MANIFEST_BYTES
            || !$this->validManifest($manifest, $manifestRef)) {
            return $this->failure('PROVENANCE_MANIFEST_INVALID');
        }

        $bindings = $manifest['inputs'];
        if ($bindings === [] || count($bindings) > self::MAX_BINDINGS) {
            return $this->failure('PROVENANCE_REVALIDATION_RESOURCE_BUDGET_EXCEEDED');
        }

        $sourceAssessments = [];
        $resolvedContentBytes = 0;
        foreach ($bindings as $binding) {
            $sourceAssessments[] = $this->assessBinding($binding, $resolvedContentBytes);
        }
        usort($sourceAssessments, static fn(array $a, array $b): int => strcmp($a['object_key'], $b['object_key']));

        $counts = [];
        foreach ($sourceAssessments as $source) {
            $counts[$source['status']] = ($counts[$source['status']] ?? 0) + 1;
        }
        ksort($counts, SORT_STRING);
        $aggregate = $this->aggregateStatus($sourceAssessments);

        $assessment = [
            'assessment_schema_version' => '1.0.0',
            'assessment_id' => $request['assessment_id'],
            'assessment_policy_version' => self::POLICY_VERSION,
            'manifest_ref' => $manifestRef,
            'manifest_content_sha256' => $manifestHash,
            'dossier_ref' => $manifest['dossier_ref'],
            'dossier_content_hash' => $manifest['dossier_content_hash'],
            'batch_ref' => $manifest['batch_ref'],
            'batch_snapshot_sha256' => $manifest['batch_snapshot_sha256'],
            'binding_receipt_sha256' => $manifest['binding_receipt_sha256'],
            'consistency_model' => self::CONSISTENCY_MODEL,
            'assessed_at' => $request['assessed_at'],
            'assessed_by' => $request['actor_id'],
            'aggregate_status' => $aggregate,
            'source_count' => count($sourceAssessments),
            'status_counts' => $counts,
            'sources' => $sourceAssessments,
            'limitations' => [
                'EXACT_REVISION_REVALIDATION_IS_NOT_GLOBAL_CROSS_OWNER_ATOMIC',
                'CURRENT_HEAD_IS_UNKNOWN_WHEN_OWNER_DOES_NOT_EXPOSE_CURRENT_REVISION',
                'HASH_INTEGRITY_DOES_NOT_ESTABLISH_SCIENTIFIC_TRUTH',
                'OWNER_METADATA_IS_ACCEPTED_ONLY_AS_AN_EXPLICIT_ADAPTER_ASSERTION',
            ],
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'dossier_mutation' => 'NOT_ATTEMPTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
        ];
        $assessmentCanonical = MemoryRepository::encodeCanonical($assessment);
        if (strlen($assessmentCanonical) > self::MAX_ASSESSMENT_BYTES) {
            return $this->failure('PROVENANCE_REVALIDATION_RESOURCE_BUDGET_EXCEEDED');
        }

        $record = [
            'record_id' => $request['assessment_id'],
            'namespace' => $request['namespace'],
            'record_type' => self::ASSESSMENT_RECORD_TYPE,
            'logical_key' => 'source-provenance-assessment:' . $request['assessment_id'],
            'title' => 'Source provenance assessment ' . $request['assessment_id'],
            'content' => $assessment,
            'status' => 'candidate',
            'created_at' => $request['assessed_at'],
            'created_by' => $request['actor_id'],
            'change_reason' => 'append_only_source_provenance_revalidation',
        ];

        try {
            $stored = $this->memory->storeRecord($record);
        } catch (Throwable) {
            try {
                $existing = $this->memory->getRecord($request['assessment_id'], 1);
                if ($existing === null) return $this->failure('PROVENANCE_ASSESSMENT_PERSISTENCE_REJECTED');
                $existingCanonicalHash = hash('sha256', MemoryRepository::encodeCanonical($existing['content']));
                $expectedHash = hash('sha256', $assessmentCanonical);
                if (!hash_equals((string) ($existing['content_hash'] ?? ''), $existingCanonicalHash)) {
                    return $this->failure('PROVENANCE_ASSESSMENT_COMMITTED_READBACK_UNVERIFIED');
                }
                if (!$this->assessmentRecordIdentityMatches($existing, $request, $expectedHash)) {
                    return $this->failure('PROVENANCE_ASSESSMENT_IDENTITY_CONFLICT');
                }
                return $this->successReceipt($existing, 'UNCHANGED', $aggregate, $counts);
            } catch (Throwable) {
                return [
                    'status' => 'PROVENANCE_ASSESSMENT_COMMIT_OUTCOME_UNCERTAIN',
                    'service_id' => self::SERVICE_ID,
                    'persistence' => 'COMMIT_OUTCOME_UNCERTAIN',
                    'recovery_action' => 'REREAD_EXACT_ASSESSMENT_RECORD_BEFORE_RETRY',
                    'diagnostics' => ['code' => 'PROVENANCE_ASSESSMENT_COMMIT_OUTCOME_UNCERTAIN'],
                    'scientific_validation' => 'NOT_PERFORMED',
                    'canonical_promotion' => 'NOT_PROMOTED',
                    'execution_authorization' => 'NOT_AUTHORIZED',
                ];
            }
        }

        try {
            $readBack = $this->memory->getRecord($request['assessment_id'], 1);
        } catch (Throwable) {
            return $this->uncertainCommitReceipt();
        }
        $expectedAssessmentHash = hash('sha256', $assessmentCanonical);
        try {
            $readBackCanonicalHash = is_array($readBack['content'] ?? null)
                ? hash('sha256', MemoryRepository::encodeCanonical($readBack['content']))
                : '';
        } catch (Throwable) {
            return $this->failure('PROVENANCE_ASSESSMENT_COMMITTED_READBACK_UNVERIFIED');
        }
        if ($readBack === null
            || !hash_equals((string) ($readBack['content_hash'] ?? ''), $readBackCanonicalHash)
            || !$this->assessmentRecordIdentityMatches($readBack, $request, $expectedAssessmentHash)) {
            return $this->failure('PROVENANCE_ASSESSMENT_COMMITTED_READBACK_UNVERIFIED');
        }
        return $this->successReceipt($readBack, 'CREATED', $aggregate, $counts);
    }

    /** @param array<string,mixed> $binding @return array<string,mixed> */
    private function assessBinding(array $binding, int &$resolvedContentBytes): array
    {
        $ref = $binding['object_ref'];
        $expectedHash = $binding['content_hash'];
        $base = [
            'request_id' => $binding['request_id'],
            'input_id' => $binding['input_id'],
            'object_key' => $binding['object_key'],
            'object_ref' => $ref,
            'expected_content_hash' => $expectedHash,
            'owner_id' => $ref['owner_id'],
            'status' => 'OWNER_RESOLUTION_FAILED',
            'exact_revision_available' => false,
            'current_revision_id' => null,
            'lifecycle_status' => null,
            'actual_content_hash' => null,
            'diagnostics' => [],
        ];
        if ($resolvedContentBytes > self::MAX_TOTAL_SOURCE_CONTENT_BYTES) {
            $base['status'] = 'SOURCE_CONTENT_BUDGET_EXCEEDED';
            $base['diagnostics'] = ['REVALIDATION_SOURCE_CONTENT_BUDGET_EXCEEDED'];
            return $base;
        }
        $result = $this->registry->resolve($ref);
        $base['diagnostics'] = $this->safeDiagnostics($result['diagnostics'] ?? []);
        $resolutionStatus = $result['status'] ?? 'ADAPTER_CONTRACT_VIOLATION';
        if ($resolutionStatus !== 'RESOLVED') {
            $base['status'] = match ($resolutionStatus) {
                'OBJECT_NOT_FOUND' => 'PINNED_REVISION_NOT_FOUND',
                'OBJECT_TYPE_MISMATCH' => 'OWNER_OBJECT_TYPE_MISMATCH',
                'REVISION_MISMATCH' => 'OWNER_REVISION_MISMATCH',
                'CONTENT_HASH_MISMATCH' => 'OWNER_CONTENT_INTEGRITY_FAILURE',
                'OWNER_UNAVAILABLE' => 'OWNER_UNAVAILABLE',
                'OWNER_ADAPTER_NOT_REGISTERED' => 'OWNER_ADAPTER_NOT_REGISTERED',
                'ADAPTER_CONTRACT_VIOLATION', 'INVALID_OBJECT_REF' => 'OWNER_ADAPTER_CONTRACT_VIOLATION',
                default => 'OWNER_RESOLUTION_FAILED',
            };
            return $base;
        }

        $contentCanonical = MemoryRepository::encodeCanonical($result['content']);
        $contentBytes = strlen($contentCanonical);
        if ($contentBytes > self::MAX_SINGLE_SOURCE_CONTENT_BYTES
            || $resolvedContentBytes + $contentBytes > self::MAX_TOTAL_SOURCE_CONTENT_BYTES) {
            $base['status'] = 'SOURCE_CONTENT_BUDGET_EXCEEDED';
            $base['diagnostics'][] = 'REVALIDATION_SOURCE_CONTENT_BUDGET_EXCEEDED';
            $resolvedContentBytes = self::MAX_TOTAL_SOURCE_CONTENT_BYTES + 1;
            return $base;
        }
        $resolvedContentBytes += $contentBytes;
        $computedOwnerHash = hash('sha256', $contentCanonical);
        if (!hash_equals($result['content_hash'], $computedOwnerHash)) {
            $base['status'] = 'OWNER_CONTENT_INTEGRITY_FAILURE';
            $base['diagnostics'][] = 'OWNER_HASH_DOES_NOT_MATCH_RETURNED_CONTENT';
            return $base;
        }
        $base['exact_revision_available'] = true;
        $base['actual_content_hash'] = $computedOwnerHash;
        $metadata = $result['metadata'] ?? [];
        $lifecycle = $metadata['lifecycle_status'] ?? $metadata['record_status'] ?? null;
        if ($lifecycle !== null) {
            if (!is_string($lifecycle) || strlen($lifecycle) > 64 || !preg_match('/\\A[a-zA-Z0-9_:-]+\\z/', $lifecycle)) {
                $base['status'] = 'OWNER_ADAPTER_CONTRACT_VIOLATION';
                $base['diagnostics'][] = 'LIFECYCLE_METADATA_INVALID';
                $base['exact_revision_available'] = false;
                return $base;
            }
            $lifecycle = strtolower(trim($lifecycle));
            $base['lifecycle_status'] = $lifecycle;
        }
        $currentRevision = $metadata['current_revision_id'] ?? null;
        if ($currentRevision !== null && (!is_int($currentRevision) || $currentRevision < 1)) {
            $base['status'] = 'OWNER_ADAPTER_CONTRACT_VIOLATION';
            $base['diagnostics'][] = 'CURRENT_REVISION_METADATA_INVALID';
            $base['exact_revision_available'] = false;
            return $base;
        }
        $base['current_revision_id'] = $currentRevision;

        if (!hash_equals($expectedHash, $result['content_hash'])) {
            $base['status'] = 'SOURCE_CONTENT_HASH_MISMATCH';
            return $base;
        }
        if (is_string($lifecycle) && in_array($lifecycle, self::REVOKED_STATES, true)) {
            $base['status'] = 'SOURCE_REVOKED';
            return $base;
        }
        if (is_string($lifecycle) && in_array($lifecycle, self::ACCESS_REVOKED_STATES, true)) {
            $base['status'] = 'SOURCE_ACCESS_REVOKED';
            return $base;
        }
        if ($currentRevision !== null) {
            if ($currentRevision < $ref['revision_id']) {
                $base['status'] = 'SOURCE_REVISION_REGRESSION';
                return $base;
            }
            $base['status'] = $currentRevision > $ref['revision_id']
                ? 'SOURCE_REVISION_SUPERSEDED'
                : 'SOURCE_REVISION_CURRENT';
            return $base;
        }
        $base['status'] = 'PINNED_REVISION_INTACT_CURRENT_HEAD_UNKNOWN';
        return $base;
    }

    private function validManifest(array $manifest, array $manifestRef): bool
    {
        if (!$this->exactKeys($manifest, [
            'manifest_schema_version','manifest_id','manifest_revision','dossier_ref',
            'dossier_content_hash','batch_ref','batch_snapshot_sha256','binding_receipt',
            'binding_receipt_sha256','consistency_model','inputs','optional_unresolved_request_ids',
            'optional_unused_request_ids','created_by','change_reason'
        ]) || ($manifest['manifest_schema_version'] ?? null) !== '1.0.0'
            || ($manifest['manifest_id'] ?? null) !== $manifestRef['stable_id']
            || ($manifest['manifest_revision'] ?? null) !== $manifestRef['revision_id']
            || !is_array($manifest['dossier_ref'] ?? null) || count($manifest['dossier_ref']) !== 5
            || !$this->exactKeys($manifest['dossier_ref'], ['owner_id','object_type','stable_id','revision_id','content_hash'])
            || !is_array($manifest['batch_ref'] ?? null) || count($manifest['batch_ref']) !== 3
            || !$this->exactKeys($manifest['batch_ref'], ['batch_id','batch_revision','snapshot_id'])
            || !is_string($manifest['dossier_content_hash'] ?? null)
            || !preg_match('/\A[a-f0-9]{64}\z/', $manifest['dossier_content_hash'])
            || !is_string($manifest['batch_snapshot_sha256'] ?? null)
            || !preg_match('/\A[a-f0-9]{64}\z/', $manifest['batch_snapshot_sha256'])
            || ($manifest['consistency_model'] ?? null) !== self::CONSISTENCY_MODEL
            || !is_array($manifest['binding_receipt'] ?? null)
            || !is_string($manifest['binding_receipt_sha256'] ?? null)
            || !preg_match('/\A[a-f0-9]{64}\z/', $manifest['binding_receipt_sha256'])
            || !is_array($manifest['inputs'] ?? null) || !array_is_list($manifest['inputs'])
            || $manifest['inputs'] === []
            || !is_array($manifest['optional_unresolved_request_ids'] ?? null) || !array_is_list($manifest['optional_unresolved_request_ids'])
            || !is_array($manifest['optional_unused_request_ids'] ?? null) || !array_is_list($manifest['optional_unused_request_ids'])
            || ($manifest['dossier_ref']['owner_id'] ?? null) !== 'memory_core'
            || ($manifest['dossier_ref']['object_type'] ?? null) !== 'derived_insight_dossier'
            || !is_string($manifest['dossier_ref']['stable_id'] ?? null) || trim($manifest['dossier_ref']['stable_id']) === ''
            || !is_int($manifest['dossier_ref']['revision_id'] ?? null) || $manifest['dossier_ref']['revision_id'] < 1
            || ($manifest['dossier_ref']['content_hash'] ?? null) !== $manifest['dossier_content_hash']
            || !is_string($manifest['batch_ref']['batch_id'] ?? null) || trim($manifest['batch_ref']['batch_id']) === ''
            || !is_int($manifest['batch_ref']['batch_revision'] ?? null) || $manifest['batch_ref']['batch_revision'] < 1
            || !is_string($manifest['batch_ref']['snapshot_id'] ?? null) || trim($manifest['batch_ref']['snapshot_id']) === ''
            || !is_string($manifest['created_by'] ?? null) || trim($manifest['created_by']) === ''
            || !is_string($manifest['change_reason'] ?? null) || trim($manifest['change_reason']) === ''
            || !$this->sortedUniqueStrings($manifest['optional_unresolved_request_ids'])
            || !$this->sortedUniqueStrings($manifest['optional_unused_request_ids'])) return false;

        $receipt = $manifest['binding_receipt'];
        if (!$this->exactKeys($receipt, [
                'policy_version','batch_ref','batch_snapshot_sha256','consistency_model','dossier_ref',
                'bindings','required_request_count','bound_input_count','optional_unresolved_request_ids',
                'optional_unused_request_ids','diagnostics','status','service_id','receipt_sha256',
                'scientific_validation','canonical_promotion','persistence','execution_authorization'
            ])
            || ($receipt['policy_version'] ?? null) !== '1.0.0'
            || ($receipt['status'] ?? null) !== 'EVIDENCE_SNAPSHOT_ACCEPTED'
            || ($receipt['service_id'] ?? null) !== 'AL-AR04-272-73'
            || ($receipt['scientific_validation'] ?? null) !== 'NOT_PERFORMED'
            || ($receipt['canonical_promotion'] ?? null) !== 'NOT_PROMOTED'
            || ($receipt['persistence'] ?? null) !== 'NOT_ATTEMPTED'
            || ($receipt['execution_authorization'] ?? null) !== 'NOT_AUTHORIZED'
            || ($receipt['receipt_sha256'] ?? null) !== $manifest['binding_receipt_sha256']
            || ($receipt['batch_snapshot_sha256'] ?? null) !== $manifest['batch_snapshot_sha256']
            || ($receipt['consistency_model'] ?? null) !== self::CONSISTENCY_MODEL
            || ($receipt['batch_ref'] ?? null) !== $manifest['batch_ref']
            || !is_array($receipt['dossier_ref'] ?? null)
            || !$this->exactKeys($receipt['dossier_ref'], ['dossier_id','dossier_revision','dossier_schema_version','content_hash_algorithm','dossier_content_sha256'])
            || ($receipt['dossier_ref']['dossier_id'] ?? null) !== $manifest['dossier_ref']['stable_id']
            || ($receipt['dossier_ref']['dossier_revision'] ?? null) !== $manifest['dossier_ref']['revision_id']
            || ($receipt['dossier_ref']['dossier_schema_version'] ?? null) !== '1.0.0'
            || ($receipt['dossier_ref']['content_hash_algorithm'] ?? null) !== 'sha256'
            || ($receipt['dossier_ref']['dossier_content_sha256'] ?? null) !== $manifest['dossier_content_hash']
            || ($receipt['optional_unresolved_request_ids'] ?? null) !== $manifest['optional_unresolved_request_ids']
            || ($receipt['optional_unused_request_ids'] ?? null) !== $manifest['optional_unused_request_ids']
            || !is_array($receipt['bindings'] ?? null) || !array_is_list($receipt['bindings'])
            || ($receipt['required_request_count'] ?? null) !== count($manifest['inputs'])
            || ($receipt['bound_input_count'] ?? null) !== count($manifest['inputs'])
            || ($receipt['diagnostics'] ?? null) !== []
            || !is_array($receipt['optional_unresolved_request_ids'] ?? null)
            || !array_is_list($receipt['optional_unresolved_request_ids'])
            || !is_array($receipt['optional_unused_request_ids'] ?? null)
            || !array_is_list($receipt['optional_unused_request_ids'])) return false;

        $body = $receipt;
        foreach (['status','service_id','receipt_sha256','scientific_validation','canonical_promotion','persistence','execution_authorization'] as $field) unset($body[$field]);
        if (!hash_equals($manifest['binding_receipt_sha256'], hash('sha256', MemoryRepository::encodeCanonical($body)))
            || MemoryRepository::encodeCanonical($receipt['bindings']) !== MemoryRepository::encodeCanonical($manifest['inputs'])) return false;

        $seen = $seenRequests = $seenNodes = $seenInputs = [];
        foreach ($manifest['inputs'] as $binding) {
            if (!is_array($binding) || !$this->exactKeys($binding, [
                'input_id','request_id','object_key','object_ref','node_id','epistemic_type','role','content_hash'
            ]) || !is_array($binding['object_ref'] ?? null) || !$this->validObjectRef($binding['object_ref'])
                || !is_string($binding['request_id'] ?? null) || trim($binding['request_id']) === ''
                || (!is_null($binding['input_id']) && (!is_string($binding['input_id']) || trim($binding['input_id']) === ''))
                || !is_string($binding['node_id'] ?? null) || trim($binding['node_id']) === ''
                || !is_string($binding['epistemic_type'] ?? null) || trim($binding['epistemic_type']) === ''
                || !is_string($binding['role'] ?? null) || trim($binding['role']) === ''
                || !is_string($binding['object_key'] ?? null)
                || $binding['object_key'] !== hash('sha256', MemoryRepository::encodeCanonical($binding['object_ref']))
                || !is_string($binding['content_hash'] ?? null)
                || !preg_match('/\A[a-f0-9]{64}\z/', $binding['content_hash'])
                || isset($seen[$binding['object_key']])
                || isset($seenRequests[$binding['request_id']])
                || isset($seenNodes[$binding['node_id']])
                || (is_string($binding['input_id']) && isset($seenInputs[$binding['input_id']]))) return false;
            $seen[$binding['object_key']] = true;
            $seenRequests[$binding['request_id']] = true;
            $seenNodes[$binding['node_id']] = true;
            if (is_string($binding['input_id'])) $seenInputs[$binding['input_id']] = true;
        }
        return true;
    }

    /** @param list<mixed> $values */
    private function sortedUniqueStrings(array $values): bool
    {
        foreach ($values as $value) if (!is_string($value) || trim($value) === '') return false;
        $sorted = $values;
        sort($sorted, SORT_STRING);
        return $sorted === $values && count(array_unique($values, SORT_STRING)) === count($values);
    }

    /** @param mixed $diagnostics @return list<string> */
    private function safeDiagnostics(mixed $diagnostics): array
    {
        if (!is_array($diagnostics) || !array_is_list($diagnostics)) return ['OWNER_DIAGNOSTICS_MALFORMED'];
        $safe = [];
        foreach (array_slice($diagnostics, 0, 16) as $diagnostic) {
            if (!is_string($diagnostic) || strlen($diagnostic) > 256
                || !preg_match('/\\A[A-Z0-9_:-]+\\z/', $diagnostic)) {
                $safe[] = 'OWNER_DIAGNOSTIC_OMITTED';
            } else {
                $safe[] = $diagnostic;
            }
        }
        return array_values(array_unique($safe));
    }

    private function aggregateStatus(array $sources): string
    {
        $statuses = array_column($sources, 'status');
        if (in_array('SOURCE_CONTENT_HASH_MISMATCH', $statuses, true)
            || in_array('OWNER_CONTENT_INTEGRITY_FAILURE', $statuses, true)) return 'SOURCE_INTEGRITY_FAILURE';
        if (in_array('SOURCE_REVOKED', $statuses, true)) return 'SOURCE_REVOKED';
        if (in_array('SOURCE_ACCESS_REVOKED', $statuses, true)) return 'SOURCE_ACCESS_REVOKED';
        if (in_array('SOURCE_CONTENT_BUDGET_EXCEEDED', $statuses, true)) return 'REVALIDATION_RESOURCE_BUDGET_EXCEEDED';
        if (in_array('OWNER_UNAVAILABLE', $statuses, true)
            || in_array('OWNER_ADAPTER_NOT_REGISTERED', $statuses, true)
            || in_array('OWNER_ADAPTER_CONTRACT_VIOLATION', $statuses, true)
            || in_array('OWNER_OBJECT_TYPE_MISMATCH', $statuses, true)
            || in_array('OWNER_REVISION_MISMATCH', $statuses, true)
            || in_array('OWNER_RESOLUTION_FAILED', $statuses, true)) return 'REVALIDATION_INCOMPLETE';
        if (in_array('PINNED_REVISION_NOT_FOUND', $statuses, true)) return 'SOURCE_REVISION_UNAVAILABLE';
        if (in_array('SOURCE_REVISION_REGRESSION', $statuses, true)) return 'OWNER_REVISION_REGRESSION';
        if (in_array('SOURCE_REVISION_SUPERSEDED', $statuses, true)) return 'SOURCE_SET_CHANGED';
        if ($sources !== [] && count(array_filter($statuses, static fn(string $s): bool => $s === 'SOURCE_REVISION_CURRENT')) === count($sources)) {
            return 'ALL_PINNED_SOURCES_CURRENT';
        }
        return 'ALL_PINNED_REVISIONS_INTACT_CURRENT_HEAD_UNKNOWN';
    }

    /** @return array<string,mixed> */
    private function uncertainCommitReceipt(): array
    {
        return [
            'status' => 'PROVENANCE_ASSESSMENT_COMMIT_OUTCOME_UNCERTAIN',
            'service_id' => self::SERVICE_ID,
            'persistence' => 'COMMIT_OUTCOME_UNCERTAIN',
            'recovery_action' => 'REREAD_EXACT_ASSESSMENT_RECORD_BEFORE_RETRY',
            'diagnostics' => ['code' => 'PROVENANCE_ASSESSMENT_COMMIT_OUTCOME_UNCERTAIN'],
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
        ];
    }

    /** @param array<string,mixed> $record @param array<string,mixed> $request */
    private function assessmentRecordIdentityMatches(array $record, array $request, string $expectedHash): bool
    {
        $content = $record['content'] ?? null;
        return ($record['record_type'] ?? null) === self::ASSESSMENT_RECORD_TYPE
            && ($record['namespace_key'] ?? null) === $request['namespace']
            && ($record['logical_key'] ?? null) === 'source-provenance-assessment:' . $request['assessment_id']
            && ($record['title'] ?? null) === 'Source provenance assessment ' . $request['assessment_id']
            && ($record['created_by'] ?? null) === $request['actor_id']
            && ($record['created_at'] ?? null) === $request['assessed_at']
            && ($record['change_reason'] ?? null) === 'append_only_source_provenance_revalidation'
            && ($record['lifecycle_status'] ?? null) === 'candidate'
            && (int) ($record['current_version'] ?? 0) === 1
            && ($record['version_no'] ?? null) === 1
            && is_array($content)
            && hash_equals($expectedHash, hash('sha256', MemoryRepository::encodeCanonical($content)))
            && hash_equals($expectedHash, (string) ($record['content_hash'] ?? ''));
    }

    private function successReceipt(array $record, string $writeStatus, string $aggregate, array $counts): array
    {
        return [
            'status' => 'PROVENANCE_REVALIDATION_ASSESSMENT_PERSISTED',
            'service_id' => self::SERVICE_ID,
            'assessment_ref' => [
                'owner_id' => 'memory_core',
                'object_type' => self::ASSESSMENT_RECORD_TYPE,
                'stable_id' => $record['record_id'],
                'revision_id' => $record['version_no'],
            ],
            'assessment_content_sha256' => $record['content_hash'],
            'aggregate_status' => $aggregate,
            'status_counts' => $counts,
            'repository_status' => $writeStatus,
            'persistence' => 'COMMITTED_AND_READBACK_VERIFIED',
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'dossier_mutation' => 'NOT_ATTEMPTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
            'diagnostics' => [],
        ];
    }

    private function validTimestamp(mixed $value): bool
    {
        if (!is_string($value) || preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z\z/', $value) !== 1) return false;
        $parsed = \\DateTimeImmutable::createFromFormat('!Y-m-d\\TH:i:s\\Z', $value, new \\DateTimeZone('UTC'));
        return $parsed !== false && $parsed->format('Y-m-d\TH:i:s\Z') === $value;
    }

    private function validIdentifier(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '' && strlen($value) <= 256 && preg_match('//u', $value) === 1;
    }

    private function validObjectRef(array $ref): bool
    {
        return count($ref) === 4
            && is_string($ref['owner_id'] ?? null) && trim($ref['owner_id']) !== ''
            && is_string($ref['object_type'] ?? null) && trim($ref['object_type']) !== ''
            && is_string($ref['stable_id'] ?? null) && trim($ref['stable_id']) !== ''
            && is_int($ref['revision_id'] ?? null) && $ref['revision_id'] > 0;
    }

    private function exactKeys(array $value, array $keys): bool
    {
        if (count($value) !== count($keys)) return false;
        foreach ($keys as $key) if (!array_key_exists($key, $value)) return false;
        return true;
    }

    private function failure(string $code, array $details = []): array
    {
        return [
            'status' => 'PROVENANCE_REVALIDATION_REJECTED',
            'service_id' => self::SERVICE_ID,
            'diagnostics' => ['code' => $code] + $details,
            'persistence' => 'NOT_ATTEMPTED',
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'dossier_mutation' => 'NOT_ATTEMPTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
        ];
    }
}
