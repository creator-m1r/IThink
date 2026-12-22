<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use Throwable;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-73 — verifies AL-272-72 snapshots and binds their exact owner objects
 * to DID inputs and unique persisted graph nodes. Read-only; no persistence.
 */
final class EvidenceSnapshotIntegrationService
{
    public const SERVICE_ID = 'AL-AR04-272-73';
    public const POLICY_VERSION = '1.0.0';
    public const BATCH_SERVICE_ID = 'AL-AR04-272-72';
    public const BATCH_POLICY_VERSION = '1.0.0';
    public const CONSISTENCY_MODEL = 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER';
    public const MAX_INPUTS = 256;
    public const MAX_REQUESTS = 256;
    public const MAX_OBJECTS = 256;
    public const MAX_BATCH_BYTES = 20971520;
    public const MAX_DOSSIER_BYTES = 20971520;
    public const MAX_CONTENT_BYTES = 16777216;
    public const MAX_NODES = 256;

    private const BATCH_OUTER_FIELDS = [
        'policy_version', 'batch_ref', 'consistency_model', 'status',
        'all_requested_resolved', 'required_set_complete', 'request_manifest',
        'request_results', 'object_results', 'resource_usage', 'diagnostics',
        'service_id', 'snapshot_sha256', 'scientific_validation',
        'canonical_promotion', 'execution_authorization',
    ];

    public function verifyAndBind(array $dossier, array $batchSnapshot): array
    {
        try {
            return $this->verifyAndBindInternal($dossier, $batchSnapshot);
        } catch (Throwable) {
            return $this->rejected([[
                'code' => 'EVIDENCE_CANONICALIZATION_FAILED',
                'path' => '$',
            ]]);
        }
    }

    private function verifyAndBindInternal(array $dossier, array $batch): array
    {
        if (!$this->hasExactKeys($batch, self::BATCH_OUTER_FIELDS)) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => '$batch']]);
        }
        if (($batch['service_id'] ?? null) !== self::BATCH_SERVICE_ID) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_SERVICE_ID_INVALID', 'path' => '$batch.service_id']]);
        }
        if (($batch['policy_version'] ?? null) !== self::BATCH_POLICY_VERSION) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_POLICY_UNSUPPORTED', 'path' => '$batch.policy_version']]);
        }
        if (($batch['consistency_model'] ?? null) !== self::CONSISTENCY_MODEL) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_CONSISTENCY_MODEL_INVALID', 'path' => '$batch.consistency_model']]);
        }
        $batchRef = $batch['batch_ref'] ?? null;
        if (!is_array($batchRef) || !$this->hasExactKeys($batchRef, ['batch_id', 'batch_revision', 'snapshot_id'])
            || !$this->validIdentifier($batchRef['batch_id'] ?? null)
            || !is_int($batchRef['batch_revision'] ?? null) || $batchRef['batch_revision'] < 1
            || !$this->validIdentifier($batchRef['snapshot_id'] ?? null)) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_REFERENCE_INVALID', 'path' => '$batch.batch_ref']]);
        }
        if (($batch['scientific_validation'] ?? null) !== 'NOT_PERFORMED'
            || ($batch['canonical_promotion'] ?? null) !== 'NOT_PROMOTED'
            || ($batch['execution_authorization'] ?? null) !== 'NOT_AUTHORIZED') {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => '$batch.governance']]);
        }

        $batchBytes = strlen($this->canonical($batch));
        if ($batchBytes > self::MAX_BATCH_BYTES) {
            return $this->rejected([['code' => 'EVIDENCE_RESOURCE_BUDGET_EXCEEDED', 'path' => '$batch']], [
                'batch_bytes' => $batchBytes,
            ]);
        }
        $digest = $batch['snapshot_sha256'] ?? null;
        if (!is_string($digest) || !preg_match('/\A[a-f0-9]{64}\z/', $digest)) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_DIGEST_MISSING', 'path' => '$batch.snapshot_sha256']]);
        }
        $batchBody = $batch;
        foreach (['service_id', 'snapshot_sha256', 'scientific_validation', 'canonical_promotion', 'execution_authorization'] as $field) {
            unset($batchBody[$field]);
        }
        if (!hash_equals($digest, hash('sha256', $this->canonical($batchBody)))) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_DIGEST_MISMATCH', 'path' => '$batch.snapshot_sha256']]);
        }

        if (!is_array($batch['diagnostics'] ?? null) || !array_is_list($batch['diagnostics'])) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => '$batch.diagnostics']]);
        }
        foreach ($batch['diagnostics'] as $diagnostic) {
            if (!is_string($diagnostic) || trim($diagnostic) === '') {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => '$batch.diagnostics']]);
            }
        }
        $manifest = $batch['request_manifest'] ?? null;
        $requestResults = $batch['request_results'] ?? null;
        $objectResults = $batch['object_results'] ?? null;
        if (!is_array($manifest) || !array_is_list($manifest)
            || !is_array($requestResults) || !array_is_list($requestResults)
            || !is_array($objectResults) || !array_is_list($objectResults)
            || count($manifest) < 1 || count($manifest) > self::MAX_REQUESTS
            || count($requestResults) !== count($manifest)
            || count($objectResults) < 1 || count($objectResults) > self::MAX_OBJECTS) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => '$batch.collections']]);
        }

        $dossierCanonical = $this->canonical($dossier);
        $dossierBytes = strlen($dossierCanonical);
        $dossierDigest = hash('sha256', $dossierCanonical);
        $inputs = $dossier['inputs'] ?? null;
        $nodes = $dossier['nodes'] ?? null;
        if ($dossierBytes > self::MAX_DOSSIER_BYTES
            || (is_array($inputs) && count($inputs) > self::MAX_INPUTS)
            || (is_array($nodes) && count($nodes) > self::MAX_NODES)) {
            return $this->rejected([['code' => 'EVIDENCE_RESOURCE_BUDGET_EXCEEDED', 'path' => '$dossier']], [
                'dossier_bytes' => $dossierBytes,
                'input_count' => is_array($inputs) ? count($inputs) : null,
                'node_count' => is_array($nodes) ? count($nodes) : null,
            ]);
        }
        if (!is_array($inputs) || !array_is_list($inputs) || $inputs === []
            || !is_array($nodes) || !array_is_list($nodes)) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => '$dossier.inputs_or_nodes']]);
        }
        if (($dossier['dossier_schema_version'] ?? null) !== '1.0.0'
            || ($dossier['content_hash_algorithm'] ?? null) !== 'sha256') {
            return $this->rejected([['code' => 'EVIDENCE_DOSSIER_SCHEMA_UNSUPPORTED', 'path' => '$dossier.dossier_schema_version']]);
        }
        if (!$this->validIdentifier($dossier['dossier_id'] ?? null)
            || !is_int($dossier['dossier_revision'] ?? null) || $dossier['dossier_revision'] < 1) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => '$dossier.identity']]);
        }

        $manifestById = [];
        $manifestByKey = [];
        $requiredCount = 0;
        $manifestKeys = [];
        $previousManifestId = null;
        foreach ($manifest as $index => $entry) {
            $path = '$batch.request_manifest[' . $index . ']';
            if (!is_array($entry) || !$this->hasExactKeys($entry, [
                'request_id', 'required', 'object_ref', 'object_key', 'expected_content_hash',
            ]) || !$this->validIdentifier($entry['request_id'] ?? null)
                || !is_bool($entry['required'] ?? null)
                || !is_array($entry['object_ref'] ?? null) || !$this->validObjectRef($entry['object_ref'])
                || !is_string($entry['object_key'] ?? null) || !preg_match('/\A[a-f0-9]{64}\z/', $entry['object_key'])) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path]]);
            }
            $expected = $entry['expected_content_hash'];
            if ($expected !== null && (!is_string($expected) || !preg_match('/\A[a-f0-9]{64}\z/', $expected))) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.expected_content_hash']]);
            }
            if (isset($manifestById[$entry['request_id']])) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_REQUEST_ID_DUPLICATE', 'path' => $path . '.request_id']]);
            }
            if ($previousManifestId !== null && strcmp($previousManifestId, $entry['request_id']) >= 0) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.request_id']]);
            }
            $previousManifestId = $entry['request_id'];
            $refCanonical = $this->canonical($entry['object_ref']);
            $computedKey = hash('sha256', $refCanonical);
            if (!hash_equals($computedKey, $entry['object_key'])) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_OBJECT_KEY_MISMATCH', 'path' => $path . '.object_key']]);
            }
            if (isset($manifestKeys[$entry['object_key']]) && $manifestKeys[$entry['object_key']] !== $refCanonical) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_OBJECT_KEY_DUPLICATE', 'path' => $path . '.object_key']]);
            }
            $manifestById[$entry['request_id']] = $entry;
            $manifestByKey[$entry['request_id']] = $entry['object_key'];
            $manifestKeys[$entry['object_key']] = $refCanonical;
            if ($entry['required']) $requiredCount++;
        }
        if ($requiredCount === 0) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_REQUIRED_SET_INCOHERENT', 'path' => '$batch.request_manifest']]);
        }

        $objectByKey = [];
        $aggregateContentBytes = 0;
        $previousObjectKey = null;
        foreach ($objectResults as $index => $object) {
            $path = '$batch.object_results[' . $index . ']';
            if (!is_array($object) || !$this->hasAllowedKeys($object, [
                'object_key', 'requested_ref', 'status', 'diagnostics', 'metadata',
                'content_bytes', 'resolved_ref', 'content_hash', 'content',
            ]) || !$this->validIdentifier($object['object_key'] ?? null)
                || !is_array($object['requested_ref'] ?? null) || !$this->validObjectRef($object['requested_ref'])
                || !is_string($object['status'] ?? null)
                || !is_array($object['diagnostics'] ?? null) || !array_is_list($object['diagnostics'])
                || !is_array($object['metadata'] ?? null)
                || !is_int($object['content_bytes'] ?? null) || $object['content_bytes'] < 0) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path]]);
            }
            $key = $object['object_key'];
            if (isset($objectByKey[$key])) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_OBJECT_KEY_DUPLICATE', 'path' => $path . '.object_key']]);
            }
            if ($previousObjectKey !== null && strcmp($previousObjectKey, $key) >= 0) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.object_key']]);
            }
            $previousObjectKey = $key;
            if (!isset($manifestKeys[$key]) || !hash_equals($manifestKeys[$key], $this->canonical($object['requested_ref']))) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_REQUEST_OBJECT_MISMATCH', 'path' => $path . '.requested_ref']]);
            }
            $allowedObjectStatuses = [
                'RESOLVED', 'INVALID_OBJECT_REF', 'OBJECT_NOT_FOUND', 'OBJECT_TYPE_MISMATCH',
                'REVISION_MISMATCH', 'CONTENT_HASH_MISMATCH', 'OWNER_UNAVAILABLE',
                'OWNER_ADAPTER_NOT_REGISTERED', 'ADAPTER_CONTRACT_VIOLATION', 'CONTENT_BUDGET_EXCEEDED',
            ];
            if (!in_array($object['status'], $allowedObjectStatuses, true)) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.status']]);
            }
            if ($object['status'] === 'RESOLVED') {
                if (!isset($object['resolved_ref'], $object['content_hash'], $object['content'])
                    || !is_array($object['resolved_ref']) || !$this->validObjectRef($object['resolved_ref'])
                    || !is_string($object['content_hash']) || !preg_match('/\A[a-f0-9]{64}\z/', $object['content_hash'])
                    || !is_array($object['content'])) {
                    return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.resolved_ref']]);
                }
                if ($this->canonical($object['resolved_ref']) !== $this->canonical($object['requested_ref'])) {
                    return $this->rejected([['code' => 'EVIDENCE_INPUT_RESOLVED_REF_MISMATCH', 'path' => $path . '.resolved_ref']]);
                }
                $actualBytes = strlen($this->canonical($object['content']));
                if ($actualBytes !== $object['content_bytes']) {
                    return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.content_bytes']]);
                }
                $aggregateContentBytes += $actualBytes;
                if ($aggregateContentBytes > self::MAX_CONTENT_BYTES) {
                    return $this->rejected([['code' => 'EVIDENCE_RESOURCE_BUDGET_EXCEEDED', 'path' => '$batch.object_results']]);
                }
                if (!hash_equals($object['content_hash'], hash('sha256', $this->canonical($object['content'])))) {
                    return $this->rejected([['code' => 'EVIDENCE_INPUT_CONTENT_HASH_MISMATCH', 'path' => $path . '.content']]);
                }
            } elseif ($object['status'] === 'CONTENT_BUDGET_EXCEEDED') {
                if (!isset($object['resolved_ref'], $object['content_hash'])
                    || !is_array($object['resolved_ref']) || !$this->validObjectRef($object['resolved_ref'])
                    || $this->canonical($object['resolved_ref']) !== $this->canonical($object['requested_ref'])
                    || !is_string($object['content_hash']) || !preg_match('/\\A[a-f0-9]{64}\\z/', $object['content_hash'])
                    || array_key_exists('content', $object) || $object['content_bytes'] < 1) {
                    return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.status']]);
                }
            } else {
                if (array_key_exists('content', $object) || array_key_exists('resolved_ref', $object)
                    || array_key_exists('content_hash', $object) || $object['content_bytes'] !== 0) {
                    return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.status']]);
                }
            }
            $objectByKey[$key] = $object;
        }
        if (count($objectByKey) !== count($manifestKeys)) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_OBJECT_RESULT_MISSING', 'path' => '$batch.object_results']]);
        }

        $resultById = [];
        $previousRequestId = null;
        foreach ($requestResults as $index => $result) {
            $path = '$batch.request_results[' . $index . ']';
            if (!is_array($result) || !$this->hasAllowedKeys($result, [
                'request_id', 'required', 'object_key', 'status', 'diagnostics',
                'expected_content_hash', 'actual_content_hash',
            ]) || !$this->validIdentifier($result['request_id'] ?? null)
                || !is_bool($result['required'] ?? null)
                || !is_string($result['object_key'] ?? null)
                || !is_string($result['status'] ?? null)
                || !is_array($result['diagnostics'] ?? null) || !array_is_list($result['diagnostics'])) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path]]);
            }
            $id = $result['request_id'];
            if (isset($resultById[$id]) || !isset($manifestById[$id])) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_REQUEST_ID_DUPLICATE', 'path' => $path . '.request_id']]);
            }
            if ($previousRequestId !== null && strcmp($previousRequestId, $id) >= 0) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.request_id']]);
            }
            $previousRequestId = $id;
            $manifestEntry = $manifestById[$id];
            if ($result['required'] !== $manifestEntry['required']
                || $result['object_key'] !== $manifestEntry['object_key']) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_REQUEST_OBJECT_MISMATCH', 'path' => $path]]);
            }
            $expected = $manifestEntry['expected_content_hash'];
            if ($expected !== null) {
                if (($result['expected_content_hash'] ?? null) !== $expected) {
                    return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.expected_content_hash']]);
                }
            } elseif (array_key_exists('expected_content_hash', $result)) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.expected_content_hash']]);
            }
            $object = $objectByKey[$result['object_key']] ?? null;
            if (!is_array($object)) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_OBJECT_RESULT_MISSING', 'path' => $path . '.object_key']]);
            }
            if (isset($object['content_hash'])) {
                if (($result['actual_content_hash'] ?? null) !== $object['content_hash']) {
                    return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.actual_content_hash']]);
                }
            } elseif (array_key_exists('actual_content_hash', $result)) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.actual_content_hash']]);
            }
            $expectedRequestStatus = $object['status'];
            if ($object['status'] === 'RESOLVED' && $expected !== null
                && !hash_equals($expected, $object['content_hash'])) {
                $expectedRequestStatus = 'EXPECTED_HASH_MISMATCH';
            }
            if ($result['status'] !== $expectedRequestStatus) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.status']]);
            }
            $resultById[$id] = $result;
        }
        if (count($resultById) !== count($manifestById)) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_REQUEST_RESULT_MISSING', 'path' => '$batch.request_results']]);
        }

        $allResolved = true;
        $requiredComplete = true;
        foreach ($manifestById as $id => $entry) {
            $resolved = ($resultById[$id]['status'] ?? null) === 'RESOLVED';
            if (!$resolved) {
                $allResolved = false;
                if ($entry['required']) $requiredComplete = false;
            }
        }
        if (($batch['all_requested_resolved'] ?? null) !== $allResolved
            || ($batch['required_set_complete'] ?? null) !== $requiredComplete) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_REQUIRED_SET_INCOHERENT', 'path' => '$batch.completeness']]);
        }
        $hasContentBudgetFailure = false;
        foreach ($objectByKey as $object) if ($object['status'] === 'CONTENT_BUDGET_EXCEEDED') $hasContentBudgetFailure = true;
        $expectedAggregate = $hasContentBudgetFailure ? 'RESOURCE_BUDGET_EXCEEDED'
            : (!$requiredComplete ? 'INCOMPLETE_REQUIRED_FAILURES'
                : (!$allResolved ? 'COMPLETE_WITH_OPTIONAL_FAILURES' : 'COMPLETE'));
        if (($batch['status'] ?? null) !== $expectedAggregate || !$requiredComplete) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_STATUS_INCOMPLETE', 'path' => '$batch.status']]);
        }

        $resource = $batch['resource_usage'] ?? null;
        if (!is_array($resource)
            || !$this->hasExactKeys($resource, [
                'request_bytes', 'request_count', 'unique_object_count', 'included_content_bytes',
                'max_request_bytes', 'max_requests', 'max_unique_objects', 'max_content_bytes',
            ])
            || !is_int($resource['request_bytes']) || $resource['request_bytes'] < 1
            || $resource['request_bytes'] > 1048576
            || $resource['request_count'] !== count($manifest)
            || $resource['unique_object_count'] !== count($objectByKey)
            || $resource['included_content_bytes'] !== $aggregateContentBytes
            || $resource['max_request_bytes'] !== 1048576
            || $resource['max_requests'] !== self::MAX_REQUESTS
            || $resource['max_unique_objects'] !== self::MAX_OBJECTS
            || $resource['max_content_bytes'] !== self::MAX_CONTENT_BYTES
            || $resource['request_count'] > self::MAX_REQUESTS
            || $resource['unique_object_count'] > self::MAX_OBJECTS
            || $resource['included_content_bytes'] > self::MAX_CONTENT_BYTES) {
            return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => '$batch.resource_usage']]);
        }

        $dossierInputs = [];
        $dossierInputKeys = [];
        $inputIds = [];
        foreach ($inputs as $index => $input) {
            $path = '$dossier.inputs[' . $index . ']';
            if (!is_array($input) || !$this->hasAllowedKeys($input, [
                'input_id', 'object_ref', 'content_hash', 'epistemic_type', 'role',
                'owner_result_ref', 'source_refs', 'metadata',
            ]) || !is_array($input['object_ref'] ?? null) || !$this->validObjectRef($input['object_ref'])
                || !is_string($input['content_hash'] ?? null)
                || !preg_match('/\A[a-f0-9]{64}\z/i', $input['content_hash'])
                || !$this->validIdentifier($input['epistemic_type'] ?? null)
                || !$this->validIdentifier($input['role'] ?? null)
                || (array_key_exists('input_id', $input) && !$this->validIdentifier($input['input_id']))) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path]]);
            }
            if (isset($input['input_id'])) {
                if (isset($inputIds[$input['input_id']])) {
                    return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => $path . '.input_id']]);
                }
                $inputIds[$input['input_id']] = true;
            }
            $refCanonical = $this->canonical($input['object_ref']);
            $key = hash('sha256', $refCanonical);
            if (isset($dossierInputKeys[$key])) {
                return $this->rejected([['code' => 'EVIDENCE_INPUT_REQUEST_AMBIGUOUS', 'path' => $path . '.object_ref']]);
            }
            $dossierInputKeys[$key] = true;
            $dossierInputs[$key] = [
                'index' => $index,
                'input' => $input,
                'ref_canonical' => $refCanonical,
            ];
        }

        $nodesByKey = [];
        $nodeIds = [];
        foreach ($nodes as $index => $node) {
            if (!is_array($node)) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => '$dossier.nodes[' . $index . ']']]);
            }
            if (!array_key_exists('object_ref', $node)) continue;
            if (($node['candidate_local'] ?? false) === true
                || !is_array($node['object_ref']) || !$this->validObjectRef($node['object_ref'])) {
                return $this->rejected([['code' => 'EVIDENCE_BATCH_COLLECTION_INVALID', 'path' => '$dossier.nodes[' . $index . '].object_ref']]);
            }
            $key = hash('sha256', $this->canonical($node['object_ref']));
            $nodesByKey[$key][] = ['index' => $index, 'node' => $node];
        }

        $requiredRequestsByKey = [];
        foreach ($manifestById as $id => $entry) {
            if ($entry['required']) $requiredRequestsByKey[$entry['object_key']][] = $id;
        }
        $bindings = [];
        $usedRequiredIds = [];
        foreach ($dossierInputs as $key => $descriptor) {
            $input = $descriptor['input'];
            $matches = $requiredRequestsByKey[$key] ?? [];
            if (count($matches) !== 1) {
                return $this->rejected([[
                    'code' => count($matches) === 0 ? 'EVIDENCE_INPUT_NOT_IN_REQUIRED_BATCH' : 'EVIDENCE_INPUT_REQUEST_AMBIGUOUS',
                    'path' => '$dossier.inputs[' . $descriptor['index'] . '].object_ref',
                ]]);
            }
            $requestId = $matches[0];
            $request = $manifestById[$requestId];
            if ($descriptor['ref_canonical'] !== $manifestKeys[$request['object_key']]) {
                return $this->rejected([['code' => 'EVIDENCE_INPUT_NOT_IN_REQUIRED_BATCH', 'path' => '$dossier.inputs[' . $descriptor['index'] . '].object_ref']]);
            }
            $requestResult = $resultById[$requestId];
            if ($requestResult['status'] !== 'RESOLVED') {
                return $this->rejected([['code' => 'EVIDENCE_INPUT_REQUEST_NOT_RESOLVED', 'path' => '$batch.request_results.' . $requestId]]);
            }
            $inputHash = strtolower($input['content_hash']);
            if (!is_string($request['expected_content_hash']) || !hash_equals($inputHash, $request['expected_content_hash'])) {
                return $this->rejected([['code' => 'EVIDENCE_INPUT_EXPECTED_HASH_MISMATCH', 'path' => '$batch.request_manifest.' . $requestId]]);
            }
            if (!is_string($requestResult['actual_content_hash'] ?? null)
                || !hash_equals($inputHash, $requestResult['actual_content_hash'])) {
                return $this->rejected([['code' => 'EVIDENCE_INPUT_ACTUAL_HASH_MISMATCH', 'path' => '$batch.request_results.' . $requestId]]);
            }
            $object = $objectByKey[$request['object_key']];
            if (!hash_equals($inputHash, $object['content_hash'])) {
                return $this->rejected([['code' => 'EVIDENCE_INPUT_ACTUAL_HASH_MISMATCH', 'path' => '$batch.object_results.' . $request['object_key'] . '.content_hash']]);
            }
            if ($this->canonical($object['resolved_ref']) !== $descriptor['ref_canonical']) {
                return $this->rejected([['code' => 'EVIDENCE_INPUT_RESOLVED_REF_MISMATCH', 'path' => '$batch.object_results.' . $request['object_key'] . '.resolved_ref']]);
            }
            $nodeMatches = $nodesByKey[$key] ?? [];
            if (count($nodeMatches) !== 1) {
                return $this->rejected([[
                    'code' => count($nodeMatches) === 0 ? 'EVIDENCE_NODE_NOT_FOUND' : 'EVIDENCE_NODE_MAPPING_AMBIGUOUS',
                    'path' => '$dossier.nodes',
                ]]);
            }
            $node = $nodeMatches[0]['node'];
            if (($node['content_hash'] ?? null) === null
                || !is_string($node['content_hash'])
                || !hash_equals($inputHash, strtolower($node['content_hash']))) {
                return $this->rejected([['code' => 'EVIDENCE_NODE_HASH_MISMATCH', 'path' => '$dossier.nodes[' . $nodeMatches[0]['index'] . '].content_hash']]);
            }
            if (($node['epistemic_type'] ?? null) !== $input['epistemic_type']) {
                return $this->rejected([['code' => 'EVIDENCE_NODE_EPISTEMIC_TYPE_MISMATCH', 'path' => '$dossier.nodes[' . $nodeMatches[0]['index'] . '].epistemic_type']]);
            }
            if (!$this->validIdentifier($node['node_id'] ?? null) || isset($nodeIds[$node['node_id']])) {
                return $this->rejected([['code' => 'EVIDENCE_NODE_MAPPING_AMBIGUOUS', 'path' => '$dossier.nodes[' . $nodeMatches[0]['index'] . '].node_id']]);
            }
            $nodeIds[$node['node_id']] = true;
            $usedRequiredIds[$requestId] = true;
            $bindings[] = [
                'input_id' => $input['input_id'] ?? null,
                'request_id' => $requestId,
                'object_key' => $request['object_key'],
                'object_ref' => $input['object_ref'],
                'node_id' => $node['node_id'],
                'epistemic_type' => $input['epistemic_type'],
                'role' => $input['role'],
                'content_hash' => $inputHash,
            ];
        }

        foreach ($requiredRequestsByKey as $key => $ids) {
            foreach ($ids as $id) {
                if (!isset($usedRequiredIds[$id])) {
                    return $this->rejected([['code' => 'EVIDENCE_REQUIRED_REQUEST_UNUSED', 'path' => '$batch.request_manifest.' . $id]]);
                }
            }
        }
        foreach ($nodesByKey as $key => $nodeRows) {
            if (!isset($dossierInputKeys[$key])) {
                return $this->rejected([['code' => 'EVIDENCE_NODE_NOT_FOUND', 'path' => '$dossier.nodes[' . $nodeRows[0]['index'] . '].object_ref']]);
            }
        }

        usort($bindings, static fn(array $a, array $b): int => strcmp($a['object_key'], $b['object_key']));
        $optionalUnresolved = [];
        $optionalUnused = [];
        foreach ($manifestById as $id => $entry) {
            if (!$entry['required']) {
                if (($resultById[$id]['status'] ?? null) !== 'RESOLVED') $optionalUnresolved[] = $id;
                $optionalUnused[] = $id;
            }
        }
        sort($optionalUnresolved, SORT_STRING);
        sort($optionalUnused, SORT_STRING);

        $receiptBody = [
            'policy_version' => self::POLICY_VERSION,
            'batch_ref' => $batchRef,
            'batch_snapshot_sha256' => $digest,
            'consistency_model' => self::CONSISTENCY_MODEL,
            'dossier_ref' => [
                'dossier_id' => $dossier['dossier_id'],
                'dossier_revision' => $dossier['dossier_revision'],
                'dossier_schema_version' => $dossier['dossier_schema_version'],
                'content_hash_algorithm' => $dossier['content_hash_algorithm'],
                'dossier_content_sha256' => $dossierDigest,
            ],
            'bindings' => $bindings,
            'required_request_count' => $requiredCount,
            'bound_input_count' => count($bindings),
            'optional_unresolved_request_ids' => $optionalUnresolved,
            'optional_unused_request_ids' => $optionalUnused,
            'diagnostics' => [],
        ];
        $receiptDigest = hash('sha256', $this->canonical($receiptBody));
        return $receiptBody + [
            'status' => 'EVIDENCE_SNAPSHOT_ACCEPTED',
            'service_id' => self::SERVICE_ID,
            'receipt_sha256' => $receiptDigest,
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'persistence' => 'NOT_ATTEMPTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
        ];
    }

    private function rejected(array $diagnostics, array $resourceUsage = []): array
    {
        usort($diagnostics, static fn(array $a, array $b): int => [$a['path'], $a['code']] <=> [$b['path'], $b['code']]);
        return [
            'status' => 'EVIDENCE_SNAPSHOT_REJECTED',
            'service_id' => self::SERVICE_ID,
            'diagnostics' => $diagnostics,
            'resource_usage' => $resourceUsage,
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'persistence' => 'NOT_ATTEMPTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
        ];
    }

    private function validIdentifier(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '' && strlen($value) <= 512 && preg_match('//u', $value) === 1;
    }

    private function validObjectRef(array $ref): bool
    {
        if (!$this->hasExactKeys($ref, ['owner_id', 'object_type', 'stable_id', 'revision_id'])) return false;
        return $this->validIdentifier($ref['owner_id'])
            && $this->validIdentifier($ref['object_type'])
            && $this->validIdentifier($ref['stable_id'])
            && is_int($ref['revision_id']) && $ref['revision_id'] > 0;
    }

    private function hasExactKeys(array $value, array $keys): bool
    {
        if (count($value) !== count($keys)) return false;
        foreach ($keys as $key) if (!array_key_exists($key, $value)) return false;
        return true;
    }

    private function hasAllowedKeys(array $value, array $allowed): bool
    {
        foreach (array_keys($value) as $key) if (!is_string($key) || !in_array($key, $allowed, true)) return false;
        return true;
    }

    private function canonical(mixed $value): string
    {
        return MemoryRepository::encodeCanonical($value);
    }
}
