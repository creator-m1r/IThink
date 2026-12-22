<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use IThink\AgiPhp\Memory\MemoryRepository;
use InvalidArgumentException;
use Throwable;

/**
 * AL-272-74 — persist a DID and its cross-owner provenance manifest.
 *
 * The service consumes an already accepted AL-272-73 binding receipt.
 * It never resolves owners, copies source payloads, validates scientific truth,
 * promotes knowledge, or authorizes execution.
 */
final class CrossOwnerDossierPersistenceService
{
    public const SERVICE_ID = 'AL-AR04-272-74';
    public const MANIFEST_SCHEMA_VERSION = '1.0.0';
    private const CONSISTENCY_MODEL = 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER';
    private const MAX_DOSSIER_BYTES = 8388608;
    private const MAX_MANIFEST_BYTES = 4194304;
    private const MAX_RECEIPT_BYTES = 2097152;
    private const MAX_INPUTS = 2500;

    public function __construct(private readonly MemoryRepository $memory)
    {
    }

    /**
     * @param array<string,mixed> $request
     * @return array<string,mixed>
     */
    public function persist(array $request): array
    {
        try {
            return $this->persistInternal($request);
        } catch (Throwable $error) {
            $code = $this->stableErrorCode($error);
            if ($code === 'DID_COMMIT_OUTCOME_UNCERTAIN' || $code === 'DID_PROVENANCE_COMMIT_OUTCOME_UNCERTAIN') {
                return [
                    'status' => 'DID_PROVENANCE_COMMIT_OUTCOME_UNCERTAIN',
                    'service_id' => self::SERVICE_ID,
                    'diagnostics' => ['code' => 'DID_PROVENANCE_COMMIT_OUTCOME_UNCERTAIN'],
                    'persistence' => 'COMMIT_OUTCOME_UNCERTAIN',
                    'recovery_action' => 'REREAD_EXACT_DID_AND_MANIFEST_REVISIONS_BEFORE_RETRY',
                    'scientific_validation' => 'NOT_PERFORMED',
                    'canonical_promotion' => 'NOT_PROMOTED',
                    'execution_authorization' => 'NOT_AUTHORIZED',
                ];
            }
            return $this->rejected('DID_PROVENANCE_PERSISTENCE_REJECTED', [
                'diagnostic_code' => $code,
            ]);
        }
    }

    /** @param array<string,mixed> $request */
    private function persistInternal(array $request): array
    {
        if (!$this->exactKeys($request, [
            'dossier',
            'binding_receipt',
            'dossier_record',
            'manifest_record',
            'local_input_relations',
            'manifest_relation',
        ])) {
            return $this->rejected('DID_PROVENANCE_MANIFEST_SCHEMA_INVALID');
        }

        $dossier = $request['dossier'];
        $receipt = $request['binding_receipt'];
        $dossierRecord = $request['dossier_record'];
        $manifestRecord = $request['manifest_record'];
        $localRelations = $request['local_input_relations'];
        $manifestRelation = $request['manifest_relation'];

        if (!is_array($dossier) || $dossier === [] || array_is_list($dossier)
            || !is_array($receipt) || !is_array($dossierRecord) || !is_array($manifestRecord)
            || !is_array($localRelations) || !array_is_list($localRelations)
            || !is_array($manifestRelation)) {
            return $this->rejected('DID_PROVENANCE_MANIFEST_SCHEMA_INVALID');
        }
        if (!isset($dossierRecord['content']) || !is_array($dossierRecord['content'])
            || !hash_equals(
                hash('sha256', MemoryRepository::encodeCanonical($dossier)),
                hash('sha256', MemoryRepository::encodeCanonical($dossierRecord['content']))
            )) {
            return $this->rejected('DID_PROVENANCE_DOSSIER_BINDING_MISMATCH');
        }

        $dossierCanonical = MemoryRepository::encodeCanonical($dossier);
        $dossierHash = hash('sha256', $dossierCanonical);
        $structuralReport = (new DerivedInsightDossierValidator())->validate($dossier);
        if (($structuralReport['valid'] ?? false) !== true
            || ($structuralReport['persistable'] ?? false) !== true
            || !in_array($structuralReport['status'] ?? null, ['STRUCTURALLY_VALID', 'STRUCTURALLY_INCOMPLETE'], true)
            || ($structuralReport['canonical_sha256'] ?? null) !== $dossierHash
            || ($structuralReport['scientific_validation'] ?? null) !== 'NOT_PERFORMED'
            || ($structuralReport['canonical_promotion'] ?? null) !== 'NOT_PROMOTED') {
            return $this->rejected('DID_PROVENANCE_DOSSIER_NOT_PERSISTABLE');
        }
        if (strlen($dossierCanonical) > self::MAX_DOSSIER_BYTES) {
            return $this->rejected('DID_PROVENANCE_RESOURCE_BUDGET_EXCEEDED');
        }
        $receiptResult = $this->verifyBindingReceipt($dossier, $dossierHash, $receipt);
        if ($receiptResult !== null) {
            return $this->rejected($receiptResult);
        }

        if (!is_string($dossierRecord['record_id'] ?? null)
            || trim($dossierRecord['record_id']) === ''
            || !is_string($dossierRecord['namespace'] ?? null)
            || trim($dossierRecord['namespace']) === ''
            || ($dossierRecord['record_type'] ?? null) !== 'derived_insight_dossier'
            || ($dossierRecord['status'] ?? 'candidate') !== 'candidate') {
            return $this->rejected('DID_PROVENANCE_DOSSIER_BINDING_MISMATCH');
        }
        $dossierExpected = $dossierRecord['expected_current_version'] ?? null;
        if ($dossierExpected !== null && (!is_int($dossierExpected) || $dossierExpected < 0)) {
            return $this->rejected('DID_PROVENANCE_STALE_DOSSIER_REVISION');
        }
        $dossierRevision = ($dossierExpected ?? 0) + 1;
        if (($receipt['dossier_ref']['dossier_id'] ?? null) !== ($dossier['dossier_id'] ?? null)
            || ($receipt['dossier_ref']['dossier_revision'] ?? null) !== ($dossier['dossier_revision'] ?? null)
            || ($receipt['dossier_ref']['dossier_content_sha256'] ?? null) !== $dossierHash) {
            return $this->rejected('DID_PROVENANCE_DOSSIER_BINDING_MISMATCH');
        }

        $localRelationCheck = $this->validateLocalRelations($localRelations, $receipt['bindings']);
        if ($localRelationCheck !== null) {
            return $this->rejected($localRelationCheck);
        }

        if (!is_string($manifestRecord['record_id'] ?? null)
            || trim($manifestRecord['record_id']) === ''
            || $manifestRecord['record_id'] === $dossierRecord['record_id']
            || ($manifestRecord['record_type'] ?? null) !== 'derived_insight_provenance_manifest'
            || ($manifestRecord['namespace'] ?? null) !== $dossierRecord['namespace']
            || !is_string($manifestRecord['logical_key'] ?? null)
            || trim($manifestRecord['logical_key']) === ''
            || !is_string($manifestRecord['title'] ?? null)
            || trim($manifestRecord['title']) === '') {
            return $this->rejected('DID_PROVENANCE_MANIFEST_SCHEMA_INVALID');
        }
        $manifestExpected = $manifestRecord['expected_current_version'] ?? null;
        if ($manifestExpected !== null && (!is_int($manifestExpected) || $manifestExpected < 0)) {
            return $this->rejected('DID_PROVENANCE_STALE_MANIFEST_REVISION');
        }
        if (!is_string($manifestRelation['relation_id'] ?? null)
            || trim($manifestRelation['relation_id']) === '') {
            return $this->rejected('DID_PROVENANCE_RELATION_CONFLICT');
        }
        foreach ($localRelations as $relation) {
            if (!is_array($relation) || ($relation['object_ref']['owner_id'] ?? null) !== 'memory_core') {
                return $this->rejected('DID_PROVENANCE_EXTERNAL_RELATION_FORBIDDEN');
            }
        }

        $manifestRevision = ($manifestExpected ?? 0) + 1;
        $manifestContent = [
            'manifest_schema_version' => self::MANIFEST_SCHEMA_VERSION,
            'manifest_id' => $manifestRecord['record_id'],
            'manifest_revision' => $manifestRevision,
            'dossier_ref' => [
                'owner_id' => 'memory_core',
                'object_type' => 'derived_insight_dossier',
                'stable_id' => $dossierRecord['record_id'],
                'revision_id' => $dossierRevision,
            ],
            'dossier_content_hash' => $dossierHash,
            'batch_ref' => $receipt['batch_ref'],
            'batch_snapshot_sha256' => $receipt['batch_snapshot_sha256'],
            'binding_receipt' => $receipt,
            'binding_receipt_sha256' => $receipt['receipt_sha256'],
            'consistency_model' => self::CONSISTENCY_MODEL,
            'inputs' => $receipt['bindings'],
            'optional_unresolved_request_ids' => $receipt['optional_unresolved_request_ids'],
            'optional_unused_request_ids' => $receipt['optional_unused_request_ids'],
            'created_by' => $manifestRecord['created_by'] ?? $dossierRecord['created_by'] ?? 'system',
            'change_reason' => $manifestRecord['change_reason'] ?? 'cross_owner_did_provenance_persisted',
        ];
        $manifestCanonical = MemoryRepository::encodeCanonical($manifestContent);
        $receiptCanonical = MemoryRepository::encodeCanonical($receipt);
        if (strlen($manifestCanonical) > self::MAX_MANIFEST_BYTES
            || strlen($receiptCanonical) > self::MAX_RECEIPT_BYTES
            || count($receipt['bindings']) > self::MAX_INPUTS) {
            return $this->rejected('DID_PROVENANCE_RESOURCE_BUDGET_EXCEEDED');
        }
        $manifestRecord['content'] = $manifestContent;
        $manifestRecord['status'] = 'candidate';

        $result = $this->memory->storeDossierWithProvenanceManifest(
            $dossierRecord,
            $localRelations,
            $manifestRecord,
            [
                'relation_id' => $manifestRelation['relation_id'],
                'evidence' => [
                    'binding_receipt_sha256' => $receipt['receipt_sha256'],
                    'batch_snapshot_sha256' => $receipt['batch_snapshot_sha256'],
                ],
            ]
        );

        $status = $result['status'] ?? 'UNKNOWN';
        if (!in_array($status, ['CREATED', 'REVISED', 'UNCHANGED', 'COMMITTED_READBACK_UNVERIFIED'], true)) {
            return $this->rejected('DID_PROVENANCE_PERSISTENCE_REJECTED', [
                'repository_status' => is_string($status) ? $status : 'UNKNOWN',
            ]);
        }
        return [
            'status' => $status === 'COMMITTED_READBACK_UNVERIFIED'
                ? 'DID_PROVENANCE_COMMITTED_READBACK_UNVERIFIED'
                : 'DID_PROVENANCE_PERSISTED',
            'service_id' => self::SERVICE_ID,
            'repository_status' => $status,
            'persistence' => $status === 'COMMITTED_READBACK_UNVERIFIED' ? 'COMMITTED_READBACK_UNVERIFIED' : 'COMMITTED_AND_READBACK_VERIFIED',
            'dossier_ref' => [
                'owner_id' => 'memory_core',
                'object_type' => 'derived_insight_dossier',
                'stable_id' => $result['record_id'] ?? $dossierRecord['record_id'],
                'revision_id' => $result['version_no'] ?? $dossierRevision,
                'content_hash' => $result['content_hash'] ?? $dossierHash,
            ],
            'manifest_ref' => [
                'owner_id' => 'memory_core',
                'object_type' => 'derived_insight_provenance_manifest',
                'stable_id' => $result['provenance_manifest_record_id'] ?? $manifestRecord['record_id'],
                'revision_id' => $result['provenance_manifest_version_no'] ?? $manifestRevision,
                'content_hash' => $result['provenance_manifest_content_hash'] ?? hash('sha256', $manifestCanonical),
            ],
            'binding_receipt_sha256' => $receipt['receipt_sha256'],
            'batch_snapshot_sha256' => $receipt['batch_snapshot_sha256'],
            'relation_id' => $result['provenance_relation_id'] ?? $manifestRelation['relation_id'],
            'verified' => ($result['verified'] ?? false) === true,
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
            'recovery_action' => $result['recovery_action'] ?? null,
        ];
    }

    /** @param list<array<string,mixed>> $relations @param list<array<string,mixed>> $bindings */
    private function validateLocalRelations(array $relations, array $bindings): ?string
    {
        $bindingByRef = [];
        foreach ($bindings as $binding) {
            $key = hash('sha256', MemoryRepository::encodeCanonical($binding['object_ref']));
            $bindingByRef[$key] = $binding;
        }
        $seen = [];
        foreach ($relations as $relation) {
            if (!is_array($relation) || !is_array($relation['object_ref'] ?? null)
                || ($relation['object_ref']['owner_id'] ?? null) !== 'memory_core') {
                return 'DID_PROVENANCE_EXTERNAL_RELATION_FORBIDDEN';
            }
            $ref = $relation['object_ref'];
            $key = hash('sha256', MemoryRepository::encodeCanonical($ref));
            if (!isset($bindingByRef[$key]) || isset($seen[$key])) {
                return 'DID_PROVENANCE_INPUT_SET_MISMATCH';
            }
            $binding = $bindingByRef[$key];
            if (($relation['to_record_id'] ?? null) !== $ref['stable_id']
                || ($relation['input_content_hash'] ?? null) !== $binding['content_hash']
                || ($relation['epistemic_type'] ?? null) !== $binding['epistemic_type']
                || ($relation['role'] ?? null) !== $binding['role']
                || ($relation['node_id'] ?? null) !== $binding['node_id']) {
                return 'DID_PROVENANCE_INPUT_SET_MISMATCH';
            }
            $seen[$key] = true;
        }
        foreach ($bindings as $binding) {
            if ($binding['object_ref']['owner_id'] === 'memory_core') {
                $key = hash('sha256', MemoryRepository::encodeCanonical($binding['object_ref']));
                if (!isset($seen[$key])) return 'DID_PROVENANCE_INPUT_SET_MISMATCH';
            }
        }
        return null;
    }

    /** @param array<string,mixed> $dossier @param array<string,mixed> $receipt */
    private function verifyBindingReceipt(array $dossier, string $dossierHash, array $receipt): ?string
    {
        if (!$this->exactKeys($receipt, [
                'policy_version','batch_ref','batch_snapshot_sha256','consistency_model','dossier_ref',
                'bindings','required_request_count','bound_input_count','optional_unresolved_request_ids',
                'optional_unused_request_ids','diagnostics','status','service_id','receipt_sha256',
                'scientific_validation','canonical_promotion','persistence','execution_authorization',
            ])
            || ($receipt['status'] ?? null) !== 'EVIDENCE_SNAPSHOT_ACCEPTED'
            || ($receipt['service_id'] ?? null) !== 'AL-AR04-272-73'
            || ($receipt['policy_version'] ?? null) !== '1.0.0'
            || ($receipt['scientific_validation'] ?? null) !== 'NOT_PERFORMED'
            || ($receipt['canonical_promotion'] ?? null) !== 'NOT_PROMOTED'
            || ($receipt['persistence'] ?? null) !== 'NOT_ATTEMPTED'
            || ($receipt['execution_authorization'] ?? null) !== 'NOT_AUTHORIZED'
            || !is_array($receipt['batch_ref'] ?? null)
            || count($receipt['batch_ref']) !== 3
            || !isset($receipt['batch_ref']['batch_id'], $receipt['batch_ref']['batch_revision'], $receipt['batch_ref']['snapshot_id'])
            || !is_string($receipt['receipt_sha256'] ?? null)
            || !preg_match('/\A[a-f0-9]{64}\z/', $receipt['receipt_sha256'])
            || !is_array($receipt['dossier_ref'] ?? null) || count($receipt['dossier_ref']) !== 5
            || !is_array($receipt['bindings'] ?? null) || !array_is_list($receipt['bindings'])
            || !is_array($receipt['batch_ref'] ?? null)
            || !is_string($receipt['batch_snapshot_sha256'] ?? null)
            || !preg_match('/\A[a-f0-9]{64}\z/', $receipt['batch_snapshot_sha256'])
            || ($receipt['consistency_model'] ?? null) !== self::CONSISTENCY_MODEL
            || !is_array($receipt['optional_unresolved_request_ids'] ?? null)
            || !array_is_list($receipt['optional_unresolved_request_ids'])
            || !is_array($receipt['optional_unused_request_ids'] ?? null)
            || !array_is_list($receipt['optional_unused_request_ids'])
            || !$this->sortedUniqueStrings($receipt['optional_unresolved_request_ids'])
            || !$this->sortedUniqueStrings($receipt['optional_unused_request_ids'])) {
            return 'DID_PROVENANCE_RECEIPT_INVALID';
        }
        if (($receipt['dossier_ref']['dossier_id'] ?? null) !== ($dossier['dossier_id'] ?? null)
            || ($receipt['dossier_ref']['dossier_revision'] ?? null) !== ($dossier['dossier_revision'] ?? null)
            || ($receipt['dossier_ref']['dossier_schema_version'] ?? null) !== ($dossier['dossier_schema_version'] ?? null)
            || ($receipt['dossier_ref']['content_hash_algorithm'] ?? null) !== ($dossier['content_hash_algorithm'] ?? null)
            || ($receipt['dossier_ref']['dossier_content_sha256'] ?? null) !== $dossierHash) {
            return 'DID_PROVENANCE_DOSSIER_BINDING_MISMATCH';
        }
        $body = $receipt;
        foreach (['status','service_id','receipt_sha256','scientific_validation','canonical_promotion','persistence','execution_authorization'] as $field) unset($body[$field]);
        if (!hash_equals($receipt['receipt_sha256'], hash('sha256', MemoryRepository::encodeCanonical($body)))) {
            return 'DID_PROVENANCE_RECEIPT_DIGEST_MISMATCH';
        }
        if (($receipt['required_request_count'] ?? null) !== count($receipt['bindings'])
            || ($receipt['bound_input_count'] ?? null) !== count($receipt['bindings'])
            || ($receipt['diagnostics'] ?? null) !== []) {
            return 'DID_PROVENANCE_INPUT_SET_MISMATCH';
        }
        $seenRequests = $seenNodes = $seenRefs = [];
        foreach ($receipt['bindings'] as $binding) {
            if (!is_array($binding)
                || !$this->exactKeys($binding, ['input_id','request_id','object_key','object_ref','node_id','epistemic_type','role','content_hash'])
                || (!is_null($binding['input_id']) && (!is_string($binding['input_id']) || trim($binding['input_id']) === ''))
                || !is_array($binding['object_ref'] ?? null)
                || !$this->validObjectRef($binding['object_ref'])
                || !is_string($binding['request_id'] ?? null) || trim($binding['request_id']) === ''
                || !is_string($binding['node_id'] ?? null) || trim($binding['node_id']) === ''
                || !is_string($binding['epistemic_type'] ?? null) || trim($binding['epistemic_type']) === ''
                || !is_string($binding['role'] ?? null) || trim($binding['role']) === ''
                || !is_string($binding['content_hash'] ?? null)
                || !preg_match('/\\A[a-f0-9]{64}\\z/', $binding['content_hash'])
                || ($binding['object_key'] ?? null) !== hash('sha256', MemoryRepository::encodeCanonical($binding['object_ref']))
                || isset($seenRequests[$binding['request_id']])
                || isset($seenNodes[$binding['node_id']])
                || isset($seenRefs[$binding['object_key']])) {
                return 'DID_PROVENANCE_INPUT_SET_MISMATCH';
            }
            $seenRequests[$binding['request_id']] = true;
            $seenNodes[$binding['node_id']] = true;
            $seenRefs[$binding['object_key']] = true;
        }
        return null;
    }

    /** @param list<mixed> $values */
    private function sortedUniqueStrings(array $values): bool
    {
        foreach ($values as $value) if (!is_string($value) || trim($value) === '') return false;
        $sorted = $values;
        sort($sorted, SORT_STRING);
        return $sorted === $values && count(array_unique($values, SORT_STRING)) === count($values);
    }

    /** @param array<string,mixed> $ref */
    private function validObjectRef(array $ref): bool
    {
        return count($ref) === 4
            && is_string($ref['owner_id'] ?? null) && trim($ref['owner_id']) !== ''
            && is_string($ref['object_type'] ?? null) && trim($ref['object_type']) !== ''
            && is_string($ref['stable_id'] ?? null) && trim($ref['stable_id']) !== ''
            && is_int($ref['revision_id'] ?? null) && $ref['revision_id'] > 0;
    }

    /** @param array<string,mixed> $value @param list<string> $keys */
    private function exactKeys(array $value, array $keys): bool
    {
        if (count($value) !== count($keys)) return false;
        foreach ($keys as $key) if (!array_key_exists($key, $value)) return false;
        return true;
    }

    private function stableErrorCode(Throwable $error): string
    {
        $message = $error->getMessage();
        if (str_starts_with($message, 'DID_COMMIT_OUTCOME_UNCERTAIN:')) return 'DID_COMMIT_OUTCOME_UNCERTAIN';
        if (str_starts_with($message, 'DID_CONCURRENT_WRITE_CONFLICT:')) return 'DID_CONCURRENT_WRITE_CONFLICT';
        if (preg_match('/\\A[A-Z0-9_:-]{4,160}\\z/', $message)) return $message;
        return 'DID_PROVENANCE_INTERNAL_ERROR';
    }

    /** @param array<string,mixed> $details @return array<string,mixed> */
    private function rejected(string $code, array $details = []): array
    {
        return [
            'status' => 'DID_PROVENANCE_PERSISTENCE_REJECTED',
            'service_id' => self::SERVICE_ID,
            'diagnostics' => array_merge(['code' => $code], $details),
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'persistence' => 'NOT_ATTEMPTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
        ];
    }
}
