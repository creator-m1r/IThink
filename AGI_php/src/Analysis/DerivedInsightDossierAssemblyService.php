<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-70 — deterministic DID assembly coordinator.
 *
 * The service validates a caller-supplied dossier, binds each exact Memory Core
 * input to exactly one persisted graph node, creates revision-scoped relation
 * projections, and delegates the atomic write to MemoryRepository.
 *
 * It does not resolve external owners, synthesize claims, execute inference,
 * perform scientific validation, authorize experiments or promote knowledge.
 */
final class DerivedInsightDossierAssemblyService
{
    public const SERVICE_ID = 'AL-AR04-272-70';
    public const RELATION_SCHEMA_VERSION = '1.0';

    private DerivedInsightDossierValidator $validator;
    private MemoryRepository $memory;

    public function __construct(
        DerivedInsightDossierValidator $validator,
        MemoryRepository $memory
    ) {
        $this->validator = $validator;
        $this->memory = $memory;
    }

    /**
     * @param array<string,mixed> $dossier
     * @param array<string,mixed> $context
     * @return array<string,mixed>
     */
    public function assembleAndPersist(array $dossier, array $context): array
    {
        $requiredContext = ['namespace', 'title', 'expected_current_version'];
        foreach ($requiredContext as $field) {
            if (!array_key_exists($field, $context)) {
                throw new InvalidArgumentException('DID_ASSEMBLY_CONTEXT_FIELD_MISSING:' . $field);
            }
        }
        foreach (['namespace', 'title'] as $field) {
            if (!is_string($context[$field]) || trim($context[$field]) === '') {
                throw new InvalidArgumentException('DID_ASSEMBLY_CONTEXT_FIELD_INVALID:' . $field);
            }
        }
        $expectedVersion = $context['expected_current_version'];
        if (!is_int($expectedVersion) || $expectedVersion < 0) {
            throw new InvalidArgumentException('DID_ASSEMBLY_EXPECTED_VERSION_INVALID');
        }
        if (!is_string($dossier['dossier_id'] ?? null) || trim($dossier['dossier_id']) === ''
            || !is_int($dossier['dossier_revision'] ?? null) || $dossier['dossier_revision'] < 1) {
            return $this->rejected('DID_ASSEMBLY_DOSSIER_IDENTITY_INVALID');
        }

        $validation = $this->validator->validate($dossier);
        if (($validation['valid'] ?? false) !== true || ($validation['persistable'] ?? false) !== true) {
            return [
                'status' => 'VALIDATION_REJECTED',
                'service_id' => self::SERVICE_ID,
                'validation' => $validation,
                'persistence' => 'NOT_ATTEMPTED',
                'scientific_validation' => 'NOT_PERFORMED',
                'canonical_promotion' => 'NOT_PROMOTED',
                'execution_authorization' => 'NOT_AUTHORIZED',
            ];
        }

        // Memory Core's current AL-272-68 write contract accepts only the
        // CANDIDATE payload lifecycle. Other validator-safe lifecycle states
        // require an explicit persistence-contract extension, never rewriting.
        if (($dossier['lifecycle_status'] ?? null) !== 'CANDIDATE') {
            return $this->rejected('DID_ASSEMBLY_LIFECYCLE_MUST_REMAIN_CANDIDATE', $validation);
        }

        $expectedHash = $validation['canonical_sha256'] ?? null;
        $actualHash = hash('sha256', MemoryRepository::encodeCanonical($dossier));
        if (!is_string($expectedHash) || !hash_equals(strtolower($expectedHash), $actualHash)) {
            return $this->rejected('DID_ASSEMBLY_CANONICAL_HASH_DISAGREEMENT', $validation);
        }

        // Bind dossier_revision to the actual Memory Core version before writing.
        // A retry of the current revision is allowed only when the stored content hash
        // is identical; otherwise a stale caller could accidentally append revision N+1
        // while claiming to persist dossier revision N.
        $targetRevision = $dossier['dossier_revision'];
        $existing = $this->memory->getRecord($dossier['dossier_id']);
        if ($existing === null) {
            if ($targetRevision !== 1 || $expectedVersion !== 0) {
                return $this->rejected('DID_ASSEMBLY_INITIAL_REVISION_EXPECTATION_MISMATCH', $validation);
            }
        } else {
            if (($existing['record_type'] ?? null) !== 'derived_insight_dossier') {
                return $this->rejected('DID_ASSEMBLY_RECORD_TYPE_CONFLICT', $validation);
            }
            $currentVersion = (int) ($existing['current_version'] ?? 0);
            if ($currentVersion === $targetRevision - 1) {
                if ($expectedVersion !== $currentVersion) {
                    return $this->rejected('DID_ASSEMBLY_STALE_EXPECTED_VERSION', $validation);
                }
            } elseif ($currentVersion === $targetRevision) {
                if ($expectedVersion !== $currentVersion) {
                    return $this->rejected('DID_ASSEMBLY_STALE_EXPECTED_VERSION', $validation);
                }
                if (!is_string($existing['content_hash'] ?? null)
                    || !hash_equals(strtolower($existing['content_hash']), strtolower((string) $expectedHash))) {
                    return $this->rejected('DID_ASSEMBLY_EXISTING_REVISION_CONTENT_CONFLICT', $validation);
                }
            } else {
                return $this->rejected('DID_ASSEMBLY_REVISION_EXPECTATION_MISMATCH', $validation);
            }
        }

        $inputs = $dossier['inputs'] ?? null;
        $nodes = $dossier['nodes'] ?? null;
        if (!is_array($inputs) || !array_is_list($inputs) || !is_array($nodes) || !array_is_list($nodes)) {
            return $this->rejected('DID_ASSEMBLY_INPUT_GRAPH_SHAPE_INVALID', $validation);
        }

        $nodeMap = [];
        foreach ($nodes as $node) {
            if (!is_array($node) || !isset($node['object_ref']) || !is_array($node['object_ref'])) {
                continue;
            }
            $key = MemoryRepository::encodeCanonical($node['object_ref']);
            $nodeMap[$key][] = $node;
        }

        $externalOwners = [];
        foreach ($inputs as $input) {
            if (!is_array($input) || !is_array($input['object_ref'] ?? null)) {
                return $this->rejected('DID_ASSEMBLY_INPUT_REFERENCE_INVALID', $validation);
            }
            $owner = $input['object_ref']['owner_id'] ?? null;
            if ($owner !== 'memory_core') {
                if (is_string($owner) && trim($owner) !== '') {
                    $externalOwners[$owner] = true;
                } else {
                    return $this->rejected('DID_ASSEMBLY_INPUT_OWNER_INVALID', $validation);
                }
            }
        }
        if ($externalOwners !== []) {
            $owners = array_keys($externalOwners);
            sort($owners, SORT_STRING);
            return [
                'status' => 'OWNER_ADAPTER_REQUIRED',
                'service_id' => self::SERVICE_ID,
                'required_owners' => $owners,
                'validation' => $validation,
                'persistence' => 'NOT_ATTEMPTED',
                'scientific_validation' => 'NOT_PERFORMED',
                'canonical_promotion' => 'NOT_PROMOTED',
                'execution_authorization' => 'NOT_AUTHORIZED',
            ];
        }

        $relations = [];
        foreach ($inputs as $input) {
            $ref = $input['object_ref'];
            foreach (['owner_id', 'object_type', 'stable_id', 'revision_id'] as $field) {
                if (!array_key_exists($field, $ref)) {
                    return $this->rejected('DID_ASSEMBLY_OBJECT_REF_INCOMPLETE', $validation);
                }
            }
            if ($ref['owner_id'] !== 'memory_core' || !is_string($ref['stable_id'])
                || !is_string($ref['object_type']) || !is_int($ref['revision_id']) || $ref['revision_id'] < 1) {
                return $this->rejected('DID_ASSEMBLY_OBJECT_REF_NOT_EXACT_MEMORY_CORE', $validation);
            }
            if ($ref['stable_id'] === $dossier['dossier_id']) {
                return $this->rejected('DID_ASSEMBLY_SELF_REFERENCE_NOT_ALLOWED', $validation);
            }

            $key = MemoryRepository::encodeCanonical($ref);
            $matches = $nodeMap[$key] ?? [];
            if (count($matches) !== 1) {
                return $this->rejected(
                    count($matches) === 0
                        ? 'DID_ASSEMBLY_INPUT_NODE_NOT_FOUND'
                        : 'DID_ASSEMBLY_INPUT_NODE_MAPPING_AMBIGUOUS',
                    $validation
                );
            }
            $node = $matches[0];
            if (!is_string($node['node_id'] ?? null) || trim($node['node_id']) === '') {
                return $this->rejected('DID_ASSEMBLY_INPUT_NODE_ID_INVALID', $validation);
            }
            $inputHash = $input['content_hash'] ?? null;
            $epistemicType = $input['epistemic_type'] ?? null;
            $role = $input['role'] ?? null;
            if (!is_string($inputHash) || preg_match('/\A[a-f0-9]{64}\z/i', $inputHash) !== 1
                || !is_string($epistemicType) || trim($epistemicType) === ''
                || !is_string($role) || trim($role) === '') {
                return $this->rejected('DID_ASSEMBLY_INPUT_DESCRIPTOR_INVALID', $validation);
            }
            if (($node['content_hash'] ?? null) !== null
                && (!is_string($node['content_hash']) || !hash_equals(strtolower($inputHash), strtolower($node['content_hash'])))) {
                return $this->rejected('DID_ASSEMBLY_NODE_HASH_DISAGREEMENT', $validation);
            }

            $relationIdentity = $dossier['dossier_id'] . "\0"
                . $targetRevision . "\0" . MemoryRepository::encodeCanonical($ref);
            $relationId = 'didrel-' . substr(hash('sha256', $relationIdentity), 0, 48);
            $evidence = [];
            foreach (['input_id', 'source_refs', 'owner_result_ref', 'metadata'] as $field) {
                if (array_key_exists($field, $input)) {
                    $evidence[$field] = $input[$field];
                }
            }
            $relations[] = [
                'relation_id' => $relationId,
                'to_record_id' => $ref['stable_id'],
                'object_ref' => $ref,
                'input_content_hash' => strtolower($inputHash),
                'epistemic_type' => $epistemicType,
                'role' => $role,
                'node_id' => $node['node_id'],
                'relation_schema_version' => self::RELATION_SCHEMA_VERSION,
                'evidence' => $evidence,
            ];
        }

        $record = [
            'record_id' => $dossier['dossier_id'],
            'namespace' => $context['namespace'],
            'record_type' => 'derived_insight_dossier',
            'logical_key' => $dossier['dossier_id'],
            'title' => $context['title'],
            'content' => $dossier,
            'status' => 'candidate',
            'expected_current_version' => $expectedVersion,
            'created_by' => $context['created_by'] ?? 'derived-insight-assembly',
            'change_reason' => $context['change_reason'] ?? 'derived_insight_dossier_assembled',
        ];
        if (isset($context['created_at'])) {
            $record['created_at'] = $context['created_at'];
        }

        $receipt = $this->memory->storeRecordWithRelations($record, $relations);
        return [
            'status' => 'ASSEMBLED_AND_PERSISTED',
            'service_id' => self::SERVICE_ID,
            'dossier_id' => $dossier['dossier_id'],
            'dossier_revision' => $targetRevision,
            'validation' => $validation,
            'persistence' => $receipt,
            'relation_count' => count($relations),
            'canonical_sha256' => $expectedHash,
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
        ];
    }

    /** @param array<string,mixed>|null $validation */
    private function rejected(string $code, ?array $validation = null): array
    {
        return [
            'status' => 'ASSEMBLY_REJECTED',
            'service_id' => self::SERVICE_ID,
            'code' => $code,
            'validation' => $validation,
            'persistence' => 'NOT_ATTEMPTED',
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
        ];
    }
}
