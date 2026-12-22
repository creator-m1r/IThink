<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use JsonException;

/**
 * AL-272-69 — deterministic, side-effect-free structural validation of DID envelopes.
 *
 * This validator does not resolve external ObjectRefs, verify scientific claims,
 * run inference, approve owner reviews, persist records or promote knowledge.
 * Those responsibilities remain with their canonical owners and Memory Core.
 */
final class DerivedInsightDossierValidator
{
    public const VALIDATOR_ID = 'AL-AR04-272-69';
    public const REPORT_SCHEMA_VERSION = '1.0.0';

    private const REQUIRED_FIELDS = [
        'dossier_schema_version', 'dossier_id', 'dossier_revision', 'question',
        'target_claim', 'knowledge_snapshot', 'inputs', 'nodes', 'edges',
        'derivation_steps', 'assumptions', 'alternatives', 'residuals', 'scope',
        'predictions', 'falsifiers', 'owner_reviews', 'uncertainty', 'limitations',
        'lifecycle_status', 'content_hash_algorithm',
    ];

    private const TOP_LEVEL_FIELDS = [
        'dossier_schema_version', 'dossier_id', 'dossier_revision', 'question',
        'target_claim', 'knowledge_snapshot', 'inputs', 'nodes', 'edges',
        'derivation_steps', 'assumptions', 'alternatives', 'residuals', 'scope',
        'predictions', 'falsifiers', 'owner_reviews', 'uncertainty', 'limitations',
        'lifecycle_status', 'content_hash_algorithm', 'created_at', 'created_by',
        'change_reason',
    ];

    private const NODE_FIELDS = [
        'node_id', 'node_type', 'epistemic_type', 'object_ref', 'candidate_local',
        'content_hash', 'scope_ref', 'scope', 'scope_status', 'schema_version',
        'owner_id', 'label', 'description', 'metadata',
    ];

    private const EDGE_FIELDS = [
        'edge_id', 'from_node_id', 'to_node_id', 'edge_type', 'epistemic_type',
        'derivation_step_id', 'supporting_refs', 'context', 'scope', 'scope_ref',
        'schema_version', 'metadata',
    ];

    private const STEP_FIELDS = [
        'step_id', 'inference_kind', 'premise_node_ids', 'output_node_id',
        'procedure_ref', 'procedure_version', 'transformation', 'assumptions',
        'preconditions', 'scope', 'required_validation_owner', 'validation_state',
        'validation_ref', 'uncertainty_propagation', 'expected_invariants',
        'known_failure_modes', 'required_test', 'metadata',
    ];

    private const EPISTEMIC_TYPES = [
        'OBSERVATION', 'SOURCE_ASSERTION', 'VALIDATED_RESULT', 'SYNTHESIS_RESULT',
        'REPLICATION_RESULT', 'ANALYTICAL_RESULT', 'FORMAL_RESULT', 'CAUSAL_RESULT',
        'ASSUMPTION', 'ANALOGY_MAPPING', 'INFERENCE_STEP',
        'DERIVED_INSIGHT_CANDIDATE', 'UNKNOWN',
    ];

    private const EDGE_TYPES = [
        'SUPPORTS', 'CONTRADICTS', 'QUALIFIES', 'DERIVED_FROM',
        'REQUIRES_ASSUMPTION', 'ANALOGOUS_TO', 'PREDICTS', 'TESTED_BY',
        'FALSIFIED_BY', 'BOUNDED_BY', 'REVIEWED_BY',
    ];

    private const INFERENCE_KINDS = [
        'DEDUCTIVE', 'INDUCTIVE', 'ABDUCTIVE', 'ANALOGICAL',
        'STATISTICAL', 'CAUSAL', 'HEURISTIC',
    ];

    private const LIFECYCLE_STATES = [
        'ASSEMBLY_REQUESTED', 'INPUTS_PINNED', 'GRAPH_VALIDATED_STRUCTURALLY',
        'CANDIDATE_STORED', 'INCOMPLETE_CANDIDATE_STORED',
        'REJECTED_BEFORE_PERSISTENCE', 'SUPERSEDED_BY_NEW_DOSSIER_REVISION',
    ];

    private const OWNER_BY_INFERENCE = [
        'DEDUCTIVE' => 'AL-272-42',
        'STATISTICAL' => 'AL-272-40',
        'CAUSAL' => 'AL-272-38',
    ];

    private const DEFAULT_LIMITS = [
        'max_payload_bytes' => 1048576,
        'max_nesting_depth' => 48,
        'max_total_values' => 100000,
        'max_inputs' => 2500,
        'max_nodes' => 5000,
        'max_edges' => 10000,
        'max_derivation_steps' => 2500,
    ];

    private const ABSOLUTE_LIMITS = [
        'max_payload_bytes' => 8388608,
        'max_nesting_depth' => 96,
        'max_total_values' => 500000,
        'max_inputs' => 10000,
        'max_nodes' => 20000,
        'max_edges' => 40000,
        'max_derivation_steps' => 10000,
    ];

    /**
     * Return a deterministic validation report. No input is mutated and no I/O occurs.
     *
     * @param array<string,mixed> $dossier
     * @param array<string,int> $limits
     * @return array<string,mixed>
     */
    public function validate(array $dossier, array $limits = []): array
    {
        $violations = [];
        $unknowns = [];
        $incomplete = [];
        $effectiveLimits = $this->resolveLimits($limits, $violations);
        $metrics = [
            'lifecycle_status' => $dossier['lifecycle_status'] ?? null,
            'inputs' => 0, 'nodes' => 0, 'edges' => 0,
            'derivation_steps' => 0, 'total_values' => 0,
            'nesting_depth' => 0, 'payload_bytes' => null,
        ];

        if ($dossier === [] || array_is_list($dossier)) {
            $this->issue($violations, 'DID_ENVELOPE_NOT_OBJECT', '$', 'Dossier envelope must be a non-empty object-shaped associative array.');
            return $this->report($violations, $unknowns, $incomplete, $metrics, $effectiveLimits, null);
        }

        foreach (self::REQUIRED_FIELDS as $field) {
            if (!array_key_exists($field, $dossier)) {
                $this->issue($violations, 'DID_REQUIRED_FIELD_MISSING', '$.' . $field, 'Required envelope field is absent.');
            }
        }
        $this->checkUnknownFields($dossier, self::TOP_LEVEL_FIELDS, '$', $violations, $unknowns);

        $this->validateResourceBudget($dossier, $effectiveLimits, $metrics, $violations);
        $this->validateEnvelopeScalars($dossier, $violations);

        foreach (['inputs', 'nodes', 'edges', 'derivation_steps', 'assumptions', 'alternatives', 'residuals', 'predictions', 'falsifiers', 'owner_reviews', 'limitations'] as $field) {
            if (!array_key_exists($field, $dossier)) {
                continue;
            }
            if (!is_array($dossier[$field]) || !array_is_list($dossier[$field])) {
                $this->issue($violations, 'DID_COLLECTION_MUST_BE_LIST', '$.' . $field, 'Collection must be a JSON-list equivalent.');
            } else {
                $metrics[$field] = count($dossier[$field]);
            }
        }
        foreach (['knowledge_snapshot', 'scope', 'uncertainty'] as $field) {
            if (array_key_exists($field, $dossier) && (!is_array($dossier[$field]) || array_is_list($dossier[$field]))) {
                $this->issue($violations, 'DID_FIELD_MUST_BE_OBJECT', '$.' . $field, 'Field must be an object-shaped associative array.');
            }
        }

        if (isset($dossier['inputs']) && is_array($dossier['inputs']) && array_is_list($dossier['inputs'])) {
            $inputIndex = $this->validateInputs($dossier['inputs'], $violations, $unknowns);
        } else {
            $inputIndex = [];
        }

        if (isset($dossier['nodes']) && is_array($dossier['nodes']) && array_is_list($dossier['nodes'])) {
            $nodeIndex = $this->validateNodes($dossier['nodes'], $inputIndex, $violations, $unknowns);
        } else {
            $nodeIndex = [];
        }

        if (isset($dossier['derivation_steps']) && is_array($dossier['derivation_steps']) && array_is_list($dossier['derivation_steps'])) {
            $stepIndex = $this->validateSteps($dossier['derivation_steps'], $nodeIndex, $dossier['assumptions'] ?? [], $violations, $unknowns, $incomplete);
        } else {
            $stepIndex = [];
        }

        if (isset($dossier['edges']) && is_array($dossier['edges']) && array_is_list($dossier['edges'])) {
            $this->validateEdges($dossier['edges'], $nodeIndex, $stepIndex, $violations, $unknowns);
        }

        $this->validateLifecycle($dossier, $incomplete, $violations);
        $this->sortIssues($violations);
        $this->sortIssues($unknowns);
        $this->sortIssues($incomplete);

        $canonicalHash = null;
        if ($violations === []) {
            try {
                $canonicalJson = $this->canonicalJson($dossier);
                $actualBytes = strlen($canonicalJson);
                $metrics['payload_bytes'] = $actualBytes;
                if ($actualBytes > $effectiveLimits['max_payload_bytes']) {
                    $this->issue($violations, 'DID_RESOURCE_PAYLOAD_LIMIT_EXCEEDED', '

        return $this->report($violations, $unknowns, $incomplete, $metrics, $effectiveLimits, $canonicalHash);
    }

    /** @param array<string,int> $requested @param list<array<string,string>> $violations */
    private function resolveLimits(array $requested, array &$violations): array
    {
        $limits = self::DEFAULT_LIMITS;
        foreach ($requested as $name => $value) {
            if (!array_key_exists($name, self::DEFAULT_LIMITS) || !is_int($value) || $value < 1
                || $value > self::ABSOLUTE_LIMITS[$name]) {
                $this->issue($violations, 'DID_RESOURCE_LIMIT_INVALID', '$.limits.' . (string) $name, 'Unknown or unsafe resource limit.');
                continue;
            }
            $limits[$name] = $value;
        }
        return $limits;
    }

    /** @param list<array<string,string>> $violations */
    private function validateResourceBudget(array $dossier, array $limits, array &$metrics, array &$violations): void
    {
        $stack = [[$dossier, 1, '$']];
        $values = 0;
        $maxDepth = 0;
        $estimatedBytes = 2;
        $overflow = false;

        while ($stack !== []) {
            [$value, $depth, $path] = array_pop($stack);
            $values++;
            $maxDepth = max($maxDepth, $depth);
            if ($values > $limits['max_total_values']) {
                $this->issue($violations, 'DID_RESOURCE_VALUE_BUDGET_EXCEEDED', '$', 'Value traversal exceeded the configured total-value budget.');
                $overflow = true;
                break;
            }
            if ($depth > $limits['max_nesting_depth']) {
                $this->issue($violations, 'DID_RESOURCE_NESTING_LIMIT_EXCEEDED', $path, 'Payload nesting exceeds the configured depth limit.');
                $overflow = true;
                break;
            }
            if (is_array($value)) {
                foreach ($value as $key => $child) {
                    $estimatedBytes += is_string($key) ? strlen($key) + 4 : 4;
                    if ($estimatedBytes > $limits['max_payload_bytes']) {
                        $overflow = true;
                        break 2;
                    }
                    $stack[] = [$child, $depth + 1, $path . (is_int($key) ? '[' . $key . ']' : '.' . $key)];
                }
            } elseif (is_string($value)) {
                $estimatedBytes += strlen($value) + 2;
            } elseif (is_int($value) || is_float($value) || is_bool($value) || $value === null) {
                $estimatedBytes += 24;
            } else {
                $this->issue($violations, 'DID_VALUE_TYPE_UNSUPPORTED', $path, 'Payload contains a value that cannot be represented in the JSON envelope.');
            }
            if ($estimatedBytes > $limits['max_payload_bytes']) {
                $this->issue($violations, 'DID_RESOURCE_PAYLOAD_LIMIT_EXCEEDED', '$', 'Estimated serialized payload exceeds the configured byte budget.');
                $overflow = true;
                break;
            }
        }

        $metrics['total_values'] = $values;
        $metrics['nesting_depth'] = $maxDepth;
        $metrics['payload_bytes'] = $overflow ? null : $estimatedBytes;
        if ($overflow && $estimatedBytes > $limits['max_payload_bytes']) {
            $this->issue($violations, 'DID_RESOURCE_PAYLOAD_LIMIT_EXCEEDED', '$', 'Estimated serialized payload exceeds the configured byte budget.');
        }
    }

    /** @param list<array<string,string>> $violations */
    private function validateEnvelopeScalars(array $dossier, array &$violations): void
    {
        if (isset($dossier['dossier_schema_version']) && $dossier['dossier_schema_version'] !== '1.0.0') {
            $this->issue($violations, 'DID_SCHEMA_VERSION_UNSUPPORTED', '$.dossier_schema_version', 'Only dossier schema version 1.0.0 is supported by this validator.');
        }
        foreach (['dossier_id', 'question', 'target_claim', 'content_hash_algorithm'] as $field) {
            if (isset($dossier[$field]) && (!is_string($dossier[$field]) || trim($dossier[$field]) === '')) {
                $this->issue($violations, 'DID_TEXT_FIELD_INVALID', '$.' . $field, 'Field must be non-empty text.');
            }
        }
        if (isset($dossier['dossier_revision']) && (!is_int($dossier['dossier_revision']) || $dossier['dossier_revision'] < 1)) {
            $this->issue($violations, 'DID_REVISION_INVALID', '$.dossier_revision', 'Dossier revision must be a positive integer.');
        }
        if (isset($dossier['content_hash_algorithm']) && $dossier['content_hash_algorithm'] !== 'sha256') {
            $this->issue($violations, 'DID_HASH_ALGORITHM_UNSUPPORTED', '$.content_hash_algorithm', 'Only sha256 canonical content identity is supported.');
        }
        if (isset($dossier['knowledge_snapshot']) && is_array($dossier['knowledge_snapshot']) && $dossier['knowledge_snapshot'] === []) {
            $this->issue($violations, 'DID_KNOWLEDGE_SNAPSHOT_EMPTY', '$.knowledge_snapshot', 'A pinned knowledge snapshot descriptor is required.');
        }
        if (isset($dossier['lifecycle_status']) && !in_array($dossier['lifecycle_status'], self::LIFECYCLE_STATES, true)) {
            $this->issue($violations, 'DID_LIFECYCLE_STATUS_FORBIDDEN', '$.lifecycle_status', 'Lifecycle status is outside the candidate-only vocabulary.');
        }
        foreach (['scope', 'uncertainty'] as $field) {
            if (isset($dossier[$field]) && is_array($dossier[$field]) && $dossier[$field] === []) {
                $this->issue($violations, 'DID_FIELD_EMPTY', '$.' . $field, 'Field must declare its structure or explicit UNKNOWN state.');
            }
        }
    }

    /** @param list<array<string,mixed>> $inputs @param list<array<string,string>> $violations @param list<array<string,string>> $unknowns */
    private function validateInputs(array $inputs, array &$violations, array &$unknowns): array
    {
        $index = [];
        $seenInputIds = [];
        foreach ($inputs as $i => $input) {
            $path = '$.inputs[' . $i . ']';
            if (!is_array($input) || array_is_list($input)) {
                $this->issue($violations, 'DID_INPUT_NOT_OBJECT', $path, 'Input descriptor must be an object.');
                continue;
            }
            $this->requireFields($input, ['object_ref', 'content_hash', 'epistemic_type', 'role'], $path, $violations);
            if (isset($input['input_id'])) {
                $id = $input['input_id'];
                if (!is_string($id) || trim($id) === '' || isset($seenInputIds[$id])) {
                    $this->issue($violations, 'DID_INPUT_ID_INVALID_OR_DUPLICATE', $path . '.input_id', 'Input ID must be unique non-empty text.');
                } else {
                    $seenInputIds[$id] = true;
                }
            }
            $ref = $this->validateObjectRef($input['object_ref'] ?? null, $path . '.object_ref', $violations, $unknowns);
            $hash = $input['content_hash'] ?? null;
            if (!is_string($hash) || preg_match('/^[a-f0-9]{64}$/i', $hash) !== 1) {
                $this->issue($violations, 'DID_INPUT_CONTENT_HASH_INVALID', $path . '.content_hash', 'Input content hash must be a 64-character SHA-256 digest.');
            }
            if (!in_array($input['epistemic_type'] ?? null, self::EPISTEMIC_TYPES, true)) {
                $this->issue($violations, 'DID_EPISTEMIC_TYPE_INVALID', $path . '.epistemic_type', 'Input epistemic type is outside the versioned vocabulary.');
            }
            if (!is_string($input['role'] ?? null) || trim($input['role']) === '') {
                $this->issue($violations, 'DID_INPUT_ROLE_INVALID', $path . '.role', 'Input role must be declared.');
            }
            if ($ref !== null) {
                $key = $this->objectRefKey($ref);
                if (isset($index[$key])) {
                    $this->issue($violations, 'DID_DUPLICATE_INPUT_OBJECT_REF', $path . '.object_ref', 'The same exact ObjectRef appears more than once in inputs.');
                } else {
                    $index[$key] = [
                        'object_ref' => $ref,
                        'content_hash' => is_string($hash) ? strtolower($hash) : null,
                        'epistemic_type' => $input['epistemic_type'] ?? null,
                        'role' => $input['role'] ?? null,
                    ];
                }
            }
            $this->checkUnknownFields($input, ['input_id', 'object_ref', 'content_hash', 'epistemic_type', 'role', 'owner_result_ref', 'source_refs', 'metadata'], $path, $violations, $unknowns);
        }
        return $index;
    }

    /** @param list<array<string,mixed>> $nodes @param array<string,array<string,mixed>> $inputs */
    private function validateNodes(array $nodes, array $inputs, array &$violations, array &$unknowns): array
    {
        $index = [];
        foreach ($nodes as $i => $node) {
            $path = '$.nodes[' . $i . ']';
            if (!is_array($node) || array_is_list($node)) {
                $this->issue($violations, 'DID_NODE_NOT_OBJECT', $path, 'Node must be an object.');
                continue;
            }
            $this->requireFields($node, ['node_id', 'node_type', 'epistemic_type', 'schema_version'], $path, $violations);
            $id = $node['node_id'] ?? null;
            if (!is_string($id) || trim($id) === '' || isset($index[$id])) {
                $this->issue($violations, 'DID_NODE_ID_INVALID_OR_DUPLICATE', $path . '.node_id', 'Node ID must be unique non-empty text.');
                continue;
            }
            if (!is_string($node['node_type'] ?? null) || trim($node['node_type']) === '') {
                $this->issue($violations, 'DID_NODE_TYPE_INVALID', $path . '.node_type', 'Node type must be non-empty text.');
            }
            if (!in_array($node['epistemic_type'] ?? null, self::EPISTEMIC_TYPES, true)) {
                $this->issue($violations, 'DID_NODE_EPISTEMIC_TYPE_INVALID', $path . '.epistemic_type', 'Node epistemic type is outside the versioned vocabulary.');
            }
            if (!is_string($node['schema_version'] ?? null) || trim($node['schema_version']) === '') {
                $this->issue($violations, 'DID_NODE_SCHEMA_VERSION_INVALID', $path . '.schema_version', 'Node schema version is required.');
            }
            $hasRef = array_key_exists('object_ref', $node);
            $candidateLocal = ($node['candidate_local'] ?? false) === true;
            if ($hasRef === $candidateLocal) {
                $this->issue($violations, 'DID_NODE_ORIGIN_AMBIGUOUS', $path, 'Node must have exactly one origin: exact object_ref or candidate_local=true.');
            }
            if ($hasRef) {
                $ref = $this->validateObjectRef($node['object_ref'], $path . '.object_ref', $violations, $unknowns);
                if ($ref !== null) {
                    $key = $this->objectRefKey($ref);
                    if (!isset($inputs[$key])) {
                        $this->issue($violations, 'DID_NODE_INPUT_NOT_DECLARED', $path . '.object_ref', 'Persisted node must reference an exact input declared by this dossier.');
                    } else {
                        $nodeHash = $node['content_hash'] ?? null;
                        if (!is_string($nodeHash) || !hash_equals((string) $inputs[$key]['content_hash'], strtolower($nodeHash))) {
                            $this->issue($violations, 'DID_NODE_INPUT_HASH_MISMATCH', $path . '.content_hash', 'Persisted node hash must equal the pinned input content hash.');
                        }
                        if (($node['epistemic_type'] ?? null) !== $inputs[$key]['epistemic_type']) {
                            $this->issue($violations, 'DID_NODE_EPISTEMIC_TYPE_CHANGED', $path . '.epistemic_type', 'Persisted input node must preserve the input epistemic type.');
                        }
                    }
                }
            }
            if (!$hasRef && $candidateLocal && ($node['epistemic_type'] ?? null) === 'VALIDATED_RESULT') {
                $this->issue($violations, 'DID_CANDIDATE_NODE_CANNOT_CLAIM_VALIDATED_RESULT', $path . '.epistemic_type', 'Task-local candidate nodes cannot self-assert validated-result status.');
            }
            if (!array_key_exists('scope_ref', $node) && !array_key_exists('scope', $node) && ($node['scope_status'] ?? null) !== 'UNKNOWN') {
                $this->issue($violations, 'DID_NODE_SCOPE_UNDECLARED', $path, 'Node requires a scope reference/value or explicit scope_status=UNKNOWN.');
            }
            $index[$id] = $node;
            $this->checkUnknownFields($node, self::NODE_FIELDS, $path, $violations, $unknowns);
        }
        return $index;
    }

    /** @param list<array<string,mixed>> $steps @param array<string,array<string,mixed>> $nodes */
    private function validateSteps(array $steps, array $nodes, mixed $assumptions, array &$violations, array &$unknowns, array &$incomplete): array
    {
        $index = [];
        $assumptionIds = [];
        if (is_array($assumptions)) {
            foreach ($assumptions as $assumption) {
                if (is_array($assumption) && is_string($assumption['assumption_id'] ?? null)) {
                    $assumptionIds[$assumption['assumption_id']] = true;
                }
            }
        }
        foreach ($steps as $i => $step) {
            $path = '$.derivation_steps[' . $i . ']';
            if (!is_array($step) || array_is_list($step)) {
                $this->issue($violations, 'DID_STEP_NOT_OBJECT', $path, 'Derivation step must be an object.');
                continue;
            }
            $id = $step['step_id'] ?? null;
            if (!is_string($id) || trim($id) === '' || isset($index[$id])) {
                $this->issue($violations, 'DID_STEP_ID_INVALID_OR_DUPLICATE', $path . '.step_id', 'Step ID must be unique non-empty text.');
                continue;
            }
            $index[$id] = $step;
            $this->requireFields($step, ['step_id', 'inference_kind', 'premise_node_ids', 'output_node_id'], $path, $violations);
            if (!in_array($step['inference_kind'] ?? null, self::INFERENCE_KINDS, true)) {
                $this->issue($violations, 'DID_INFERENCE_KIND_INVALID', $path . '.inference_kind', 'Inference kind is outside the versioned vocabulary.');
            }
            $premises = $step['premise_node_ids'] ?? null;
            if (!is_array($premises) || !array_is_list($premises) || $premises === []) {
                $this->issue($violations, 'DID_STEP_PREMISES_INVALID', $path . '.premise_node_ids', 'A derivation step requires an ordered non-empty premise list.');
            } else {
                foreach ($premises as $premiseId) {
                    if (!is_string($premiseId) || !isset($nodes[$premiseId])) {
                        $this->issue($violations, 'DID_STEP_PREMISE_NODE_UNKNOWN', $path . '.premise_node_ids', 'Every premise must resolve to a node in this dossier.');
                    }
                }
            }
            $outputId = $step['output_node_id'] ?? null;
            if (!is_string($outputId) || !isset($nodes[$outputId])) {
                $this->issue($violations, 'DID_STEP_OUTPUT_NODE_UNKNOWN', $path . '.output_node_id', 'Step output must resolve to a node in this dossier.');
            }

            foreach (['procedure_ref', 'procedure_version', 'transformation', 'preconditions', 'scope', 'required_validation_owner', 'validation_state', 'uncertainty_propagation', 'expected_invariants', 'known_failure_modes', 'required_test'] as $field) {
                if (!array_key_exists($field, $step) || $step[$field] === null || $step[$field] === '' || $step[$field] === []) {
                    $incomplete[] = ['code' => 'DID_STEP_OBLIGATION_MISSING', 'path' => $path . '.' . $field, 'message' => 'Derivation obligation is absent; the step cannot be reported as verified.'];
                }
            }
            if (!array_key_exists('assumptions', $step) || !is_array($step['assumptions']) || !array_is_list($step['assumptions'])) {
                $this->issue($violations, 'DID_STEP_ASSUMPTIONS_INVALID', $path . '.assumptions', 'Step assumptions must be an ordered list, including an empty list when none apply.');
            } else {
                foreach ($step['assumptions'] as $assumptionId) {
                    if (!is_string($assumptionId) || !isset($assumptionIds[$assumptionId])) {
                        $this->issue($violations, 'DID_STEP_ASSUMPTION_UNKNOWN', $path . '.assumptions', 'Step assumption references must resolve to dossier assumption IDs.');
                    }
                }
            }
            $kind = $step['inference_kind'] ?? null;
            if (isset(self::OWNER_BY_INFERENCE[$kind]) && ($step['required_validation_owner'] ?? null) !== self::OWNER_BY_INFERENCE[$kind]) {
                $this->issue($violations, 'DID_SPECIALIST_VALIDATION_OWNER_MISMATCH', $path . '.required_validation_owner', 'Inference kind must route to its canonical specialist owner.');
            }
            if (($step['validation_state'] ?? null) === 'VALIDATED_BY_OWNER'
                && (!is_array($step['validation_ref'] ?? null) || $step['validation_ref'] === [])) {
                $this->issue($violations, 'DID_VALIDATION_REFERENCE_MISSING', $path . '.validation_ref', 'Owner-validated state requires an explicit validation reference.');
            }
            if (is_string($outputId) && isset($nodes[$outputId])) {
                $outputType = $nodes[$outputId]['epistemic_type'] ?? null;
                if ($outputType === 'FORMAL_RESULT'
                    && ($kind !== 'DEDUCTIVE' || ($step['required_validation_owner'] ?? null) !== 'AL-272-42'
                        || ($step['validation_state'] ?? null) !== 'VALIDATED_BY_OWNER'
                        || !is_array($step['validation_ref'] ?? null))) {
                    $this->issue($violations, 'DID_FORMAL_RESULT_NOT_OWNER_VALIDATED', $path . '.output_node_id', 'Formal result requires deductive inference and an exact AL-272-42 validation reference.');
                }
                if (in_array($outputType, ['VALIDATED_RESULT', 'CAUSAL_RESULT', 'SYNTHESIS_RESULT', 'REPLICATION_RESULT', 'ANALYTICAL_RESULT'], true)
                    && (($step['validation_state'] ?? null) !== 'VALIDATED_BY_OWNER' || !is_array($step['validation_ref'] ?? null))) {
                    $this->issue($violations, 'DID_VALIDATED_EPISTEMIC_UPGRADE_UNSUPPORTED', $path . '.output_node_id', 'Validated or specialist-owned result requires an explicit owner validation reference.');
                }
            }
            $this->checkUnknownFields($step, self::STEP_FIELDS, $path, $violations, $unknowns);
        }
        return $index;
    }

    /** @param list<array<string,mixed>> $edges @param array<string,array<string,mixed>> $nodes @param array<string,array<string,mixed>> $steps */
    private function validateEdges(array $edges, array $nodes, array $steps, array &$violations, array &$unknowns): void
    {
        $seen = [];
        foreach ($edges as $i => $edge) {
            $path = '$.edges[' . $i . ']';
            if (!is_array($edge) || array_is_list($edge)) {
                $this->issue($violations, 'DID_EDGE_NOT_OBJECT', $path, 'Edge must be an object.');
                continue;
            }
            $this->requireFields($edge, ['edge_id', 'from_node_id', 'to_node_id', 'edge_type', 'epistemic_type', 'supporting_refs', 'schema_version'], $path, $violations);
            $id = $edge['edge_id'] ?? null;
            if (!is_string($id) || trim($id) === '' || isset($seen[$id])) {
                $this->issue($violations, 'DID_EDGE_ID_INVALID_OR_DUPLICATE', $path . '.edge_id', 'Edge ID must be unique non-empty text.');
            } else {
                $seen[$id] = true;
            }
            foreach (['from_node_id', 'to_node_id'] as $endpoint) {
                if (!is_string($edge[$endpoint] ?? null) || !isset($nodes[$edge[$endpoint]])) {
                    $this->issue($violations, 'DID_EDGE_ENDPOINT_UNKNOWN', $path . '.' . $endpoint, 'Every edge endpoint must resolve inside this dossier.');
                }
            }
            if (!in_array($edge['edge_type'] ?? null, self::EDGE_TYPES, true)) {
                $this->issue($violations, 'DID_EDGE_TYPE_INVALID', $path . '.edge_type', 'Edge type is outside the versioned vocabulary.');
            }
            if (!in_array($edge['epistemic_type'] ?? null, self::EPISTEMIC_TYPES, true)) {
                $this->issue($violations, 'DID_EDGE_EPISTEMIC_TYPE_INVALID', $path . '.epistemic_type', 'Edge epistemic type is outside the versioned vocabulary.');
            }
            if (!is_array($edge['supporting_refs'] ?? null) || !array_is_list($edge['supporting_refs'])) {
                $this->issue($violations, 'DID_EDGE_SUPPORTING_REFS_INVALID', $path . '.supporting_refs', 'Supporting references must be a list, even when empty.');
            }
            if (isset($edge['derivation_step_id']) && (!is_string($edge['derivation_step_id']) || !isset($steps[$edge['derivation_step_id']]))) {
                $this->issue($violations, 'DID_EDGE_DERIVATION_STEP_UNKNOWN', $path . '.derivation_step_id', 'Referenced derivation step must exist in this dossier.');
            }
            if (!array_key_exists('context', $edge) && !array_key_exists('scope', $edge) && !array_key_exists('scope_ref', $edge)) {
                $this->issue($violations, 'DID_EDGE_CONTEXT_OR_SCOPE_MISSING', $path, 'Edge must declare context or scope.');
            }
            if (!is_string($edge['schema_version'] ?? null) || trim($edge['schema_version']) === '') {
                $this->issue($violations, 'DID_EDGE_SCHEMA_VERSION_INVALID', $path . '.schema_version', 'Edge schema version is required.');
            }
            $this->checkUnknownFields($edge, self::EDGE_FIELDS, $path, $violations, $unknowns);
        }
    }

    /** @param list<array<string,string>> $violations */
    private function validateLifecycle(array $dossier, array $incomplete, array &$violations): void
    {
        $state = $dossier['lifecycle_status'] ?? null;
        if ($state === 'INCOMPLETE_CANDIDATE_STORED' && $incomplete === []) {
            $this->issue($violations, 'DID_INCOMPLETE_STATUS_WITHOUT_OBLIGATIONS', '$.lifecycle_status', 'Incomplete lifecycle state requires at least one explicit missing obligation.');
        }
        if ($incomplete !== [] && $state !== 'INCOMPLETE_CANDIDATE_STORED') {
            $this->issue($violations, 'DID_INCOMPLETE_STATUS_NOT_DECLARED', '$.lifecycle_status', 'Missing derivation obligations require explicit INCOMPLETE_CANDIDATE_STORED status.');
        }
        if ($state === 'REJECTED_BEFORE_PERSISTENCE') {
            $this->issue($violations, 'DID_LIFECYCLE_REJECTED_BEFORE_PERSISTENCE', '$.lifecycle_status', 'Rejected dossier cannot be admitted for persistence.');
        }
        if ($state === 'GRAPH_VALIDATED_STRUCTURALLY' && $incomplete !== []) {
            $this->issue($violations, 'DID_GRAPH_MARKED_VALIDATED_WHILE_INCOMPLETE', '$.lifecycle_status', 'A structurally validated graph cannot contain missing derivation obligations.');
        }
        if ($state === 'CANDIDATE_STORED' && $incomplete !== []) {
            $this->issue($violations, 'DID_COMPLETE_CANDIDATE_HAS_MISSING_OBLIGATIONS', '$.lifecycle_status', 'A complete candidate cannot omit derivation obligations.');
        }
    }

    /** @return array<string,mixed>|null */
    private function validateObjectRef(mixed $value, string $path, array &$violations, array &$unknowns = []): ?array
    {
        if (!is_array($value) || array_is_list($value)) {
            $this->issue($violations, 'DID_OBJECT_REF_NOT_OBJECT', $path, 'ObjectRef must be an object.');
            return null;
        }
        foreach (['owner_id', 'object_type', 'stable_id', 'revision_id'] as $field) {
            if (!array_key_exists($field, $value)) {
                $this->issue($violations, 'DID_OBJECT_REF_FIELD_MISSING', $path . '.' . $field, 'Exact ObjectRef field is required.');
            }
        }
        foreach (['owner_id', 'object_type', 'stable_id'] as $field) {
            if (!is_string($value[$field] ?? null) || trim($value[$field]) === '') {
                $this->issue($violations, 'DID_OBJECT_REF_FIELD_INVALID', $path . '.' . $field, 'ObjectRef text field must be non-empty.');
            }
        }
        if (!is_int($value['revision_id'] ?? null) || $value['revision_id'] < 1) {
            $this->issue($violations, 'DID_OBJECT_REF_REVISION_NOT_EXACT', $path . '.revision_id', 'ObjectRef must pin a positive integer revision; floating references are prohibited.');
        }
        $this->checkUnknownFields($value, ['owner_id', 'object_type', 'stable_id', 'revision_id'], $path, $violations, $unknowns);
        return $value;
    }

    /** @param list<array<string,string>> $violations @param list<array<string,string>> $unknowns */
    private function checkUnknownFields(array $value, array $allowed, string $path, array &$violations, array &$unknowns): void
    {
        foreach ($value as $key => $_) {
            if (!is_string($key) || !in_array($key, $allowed, true)) {
                $item = ['code' => 'DID_UNKNOWN_FIELD', 'path' => $path . '.' . (string) $key, 'message' => 'Unknown field is not silently accepted; update the versioned schema or use an explicitly defined extension contract.'];
                $unknowns[] = $item;
                $violations[] = $item;
            }
        }
    }

    /** @param list<array<string,string>> $violations */
    private function requireFields(array $value, array $fields, string $path, array &$violations): void
    {
        foreach ($fields as $field) {
            if (!array_key_exists($field, $value)) {
                $this->issue($violations, 'DID_REQUIRED_FIELD_MISSING', $path . '.' . $field, 'Required field is absent.');
            }
        }
    }

    /** @param list<array<string,string>> $issues */
    private function issue(array &$issues, string $code, string $path, string $message): void
    {
        $issues[] = ['code' => $code, 'path' => $path, 'message' => $message];
    }

    private function objectRefKey(array $ref): string
    {
        return hash('sha256', $this->canonicalJson($ref));
    }

    private function canonicalJson(mixed $value): string
    {
        $json = json_encode($this->sortRecursively($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR, 96);
        return $json;
    }

    private function sortRecursively(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (!array_is_list($value)) {
            ksort($value, SORT_STRING);
        }
        foreach ($value as $key => $child) {
            $value[$key] = $this->sortRecursively($child);
        }
        return $value;
    }

    /** @param list<array<string,string>> $issues */
    private function sortIssues(array &$issues): void
    {
        usort($issues, static fn (array $a, array $b): int => [$a['path'], $a['code'], $a['message']] <=> [$b['path'], $b['code'], $b['message']]);
    }

    private function report(array $violations, array $unknowns, array $incomplete, array $metrics, array $limits, ?string $hash): array
    {
        $valid = $violations === [];
        $complete = $incomplete === [];
        $persistable = $valid && !in_array($metrics['lifecycle_status'] ?? null, ['REJECTED_BEFORE_PERSISTENCE', 'SUPERSEDED_BY_NEW_DOSSIER_REVISION'], true);
        return [
            'report_schema_version' => self::REPORT_SCHEMA_VERSION,
            'validator_id' => self::VALIDATOR_ID,
            'status' => !$valid ? 'REJECTED' : ($complete ? 'STRUCTURALLY_VALID' : 'STRUCTURALLY_INCOMPLETE'),
            'valid' => $valid,
            'persistable' => $persistable,
            'structurally_complete' => $complete,
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
            'canonical_sha256' => $hash,
            'metrics' => $metrics,
            'limits' => $limits,
            'violations' => $violations,
            'unknown_fields' => $unknowns,
            'incomplete_obligations' => $incomplete,
        ];
    }
}
, 'Canonical serialized payload exceeds the configured byte budget.');
                } else {
                    $canonicalHash = hash('sha256', $canonicalJson);
                }
            } catch (JsonException) {
                $this->issue($violations, 'DID_CANONICAL_SERIALIZATION_FAILED', '

        return $this->report($violations, $unknowns, $incomplete, $metrics, $effectiveLimits, $canonicalHash);
    }

    /** @param array<string,int> $requested @param list<array<string,string>> $violations */
    private function resolveLimits(array $requested, array &$violations): array
    {
        $limits = self::DEFAULT_LIMITS;
        foreach ($requested as $name => $value) {
            if (!array_key_exists($name, self::DEFAULT_LIMITS) || !is_int($value) || $value < 1
                || $value > self::ABSOLUTE_LIMITS[$name]) {
                $this->issue($violations, 'DID_RESOURCE_LIMIT_INVALID', '$.limits.' . (string) $name, 'Unknown or unsafe resource limit.');
                continue;
            }
            $limits[$name] = $value;
        }
        return $limits;
    }

    /** @param list<array<string,string>> $violations */
    private function validateResourceBudget(array $dossier, array $limits, array &$metrics, array &$violations): void
    {
        $stack = [[$dossier, 1, '$']];
        $values = 0;
        $maxDepth = 0;
        $estimatedBytes = 2;
        $overflow = false;

        while ($stack !== []) {
            [$value, $depth, $path] = array_pop($stack);
            $values++;
            $maxDepth = max($maxDepth, $depth);
            if ($values > $limits['max_total_values']) {
                $this->issue($violations, 'DID_RESOURCE_VALUE_BUDGET_EXCEEDED', '$', 'Value traversal exceeded the configured total-value budget.');
                $overflow = true;
                break;
            }
            if ($depth > $limits['max_nesting_depth']) {
                $this->issue($violations, 'DID_RESOURCE_NESTING_LIMIT_EXCEEDED', $path, 'Payload nesting exceeds the configured depth limit.');
                $overflow = true;
                break;
            }
            if (is_array($value)) {
                foreach ($value as $key => $child) {
                    $estimatedBytes += is_string($key) ? strlen($key) + 4 : 4;
                    if ($estimatedBytes > $limits['max_payload_bytes']) {
                        $overflow = true;
                        break 2;
                    }
                    $stack[] = [$child, $depth + 1, $path . (is_int($key) ? '[' . $key . ']' : '.' . $key)];
                }
            } elseif (is_string($value)) {
                $estimatedBytes += strlen($value) + 2;
            } elseif (is_int($value) || is_float($value) || is_bool($value) || $value === null) {
                $estimatedBytes += 24;
            } else {
                $this->issue($violations, 'DID_VALUE_TYPE_UNSUPPORTED', $path, 'Payload contains a value that cannot be represented in the JSON envelope.');
            }
            if ($estimatedBytes > $limits['max_payload_bytes']) {
                $this->issue($violations, 'DID_RESOURCE_PAYLOAD_LIMIT_EXCEEDED', '$', 'Estimated serialized payload exceeds the configured byte budget.');
                $overflow = true;
                break;
            }
        }

        $metrics['total_values'] = $values;
        $metrics['nesting_depth'] = $maxDepth;
        $metrics['payload_bytes'] = $overflow ? null : $estimatedBytes;
        if ($overflow && $estimatedBytes > $limits['max_payload_bytes']) {
            $this->issue($violations, 'DID_RESOURCE_PAYLOAD_LIMIT_EXCEEDED', '$', 'Estimated serialized payload exceeds the configured byte budget.');
        }
    }

    /** @param list<array<string,string>> $violations */
    private function validateEnvelopeScalars(array $dossier, array &$violations): void
    {
        if (isset($dossier['dossier_schema_version']) && $dossier['dossier_schema_version'] !== '1.0.0') {
            $this->issue($violations, 'DID_SCHEMA_VERSION_UNSUPPORTED', '$.dossier_schema_version', 'Only dossier schema version 1.0.0 is supported by this validator.');
        }
        foreach (['dossier_id', 'question', 'target_claim', 'content_hash_algorithm'] as $field) {
            if (isset($dossier[$field]) && (!is_string($dossier[$field]) || trim($dossier[$field]) === '')) {
                $this->issue($violations, 'DID_TEXT_FIELD_INVALID', '$.' . $field, 'Field must be non-empty text.');
            }
        }
        if (isset($dossier['dossier_revision']) && (!is_int($dossier['dossier_revision']) || $dossier['dossier_revision'] < 1)) {
            $this->issue($violations, 'DID_REVISION_INVALID', '$.dossier_revision', 'Dossier revision must be a positive integer.');
        }
        if (isset($dossier['content_hash_algorithm']) && $dossier['content_hash_algorithm'] !== 'sha256') {
            $this->issue($violations, 'DID_HASH_ALGORITHM_UNSUPPORTED', '$.content_hash_algorithm', 'Only sha256 canonical content identity is supported.');
        }
        if (isset($dossier['knowledge_snapshot']) && is_array($dossier['knowledge_snapshot']) && $dossier['knowledge_snapshot'] === []) {
            $this->issue($violations, 'DID_KNOWLEDGE_SNAPSHOT_EMPTY', '$.knowledge_snapshot', 'A pinned knowledge snapshot descriptor is required.');
        }
        if (isset($dossier['lifecycle_status']) && !in_array($dossier['lifecycle_status'], self::LIFECYCLE_STATES, true)) {
            $this->issue($violations, 'DID_LIFECYCLE_STATUS_FORBIDDEN', '$.lifecycle_status', 'Lifecycle status is outside the candidate-only vocabulary.');
        }
        foreach (['scope', 'uncertainty'] as $field) {
            if (isset($dossier[$field]) && is_array($dossier[$field]) && $dossier[$field] === []) {
                $this->issue($violations, 'DID_FIELD_EMPTY', '$.' . $field, 'Field must declare its structure or explicit UNKNOWN state.');
            }
        }
    }

    /** @param list<array<string,mixed>> $inputs @param list<array<string,string>> $violations @param list<array<string,string>> $unknowns */
    private function validateInputs(array $inputs, array &$violations, array &$unknowns): array
    {
        $index = [];
        $seenInputIds = [];
        foreach ($inputs as $i => $input) {
            $path = '$.inputs[' . $i . ']';
            if (!is_array($input) || array_is_list($input)) {
                $this->issue($violations, 'DID_INPUT_NOT_OBJECT', $path, 'Input descriptor must be an object.');
                continue;
            }
            $this->requireFields($input, ['object_ref', 'content_hash', 'epistemic_type', 'role'], $path, $violations);
            if (isset($input['input_id'])) {
                $id = $input['input_id'];
                if (!is_string($id) || trim($id) === '' || isset($seenInputIds[$id])) {
                    $this->issue($violations, 'DID_INPUT_ID_INVALID_OR_DUPLICATE', $path . '.input_id', 'Input ID must be unique non-empty text.');
                } else {
                    $seenInputIds[$id] = true;
                }
            }
            $ref = $this->validateObjectRef($input['object_ref'] ?? null, $path . '.object_ref', $violations);
            $hash = $input['content_hash'] ?? null;
            if (!is_string($hash) || preg_match('/^[a-f0-9]{64}$/i', $hash) !== 1) {
                $this->issue($violations, 'DID_INPUT_CONTENT_HASH_INVALID', $path . '.content_hash', 'Input content hash must be a 64-character SHA-256 digest.');
            }
            if (!in_array($input['epistemic_type'] ?? null, self::EPISTEMIC_TYPES, true)) {
                $this->issue($violations, 'DID_EPISTEMIC_TYPE_INVALID', $path . '.epistemic_type', 'Input epistemic type is outside the versioned vocabulary.');
            }
            if (!is_string($input['role'] ?? null) || trim($input['role']) === '') {
                $this->issue($violations, 'DID_INPUT_ROLE_INVALID', $path . '.role', 'Input role must be declared.');
            }
            if ($ref !== null) {
                $key = $this->objectRefKey($ref);
                if (isset($index[$key])) {
                    $this->issue($violations, 'DID_DUPLICATE_INPUT_OBJECT_REF', $path . '.object_ref', 'The same exact ObjectRef appears more than once in inputs.');
                } else {
                    $index[$key] = [
                        'object_ref' => $ref,
                        'content_hash' => is_string($hash) ? strtolower($hash) : null,
                        'epistemic_type' => $input['epistemic_type'] ?? null,
                        'role' => $input['role'] ?? null,
                    ];
                }
            }
            $this->checkUnknownFields($input, ['input_id', 'object_ref', 'content_hash', 'epistemic_type', 'role', 'owner_result_ref', 'source_refs', 'metadata'], $path, $violations, $unknowns);
        }
        return $index;
    }

    /** @param list<array<string,mixed>> $nodes @param array<string,array<string,mixed>> $inputs */
    private function validateNodes(array $nodes, array $inputs, array &$violations, array &$unknowns): array
    {
        $index = [];
        foreach ($nodes as $i => $node) {
            $path = '$.nodes[' . $i . ']';
            if (!is_array($node) || array_is_list($node)) {
                $this->issue($violations, 'DID_NODE_NOT_OBJECT', $path, 'Node must be an object.');
                continue;
            }
            $this->requireFields($node, ['node_id', 'node_type', 'epistemic_type', 'schema_version'], $path, $violations);
            $id = $node['node_id'] ?? null;
            if (!is_string($id) || trim($id) === '' || isset($index[$id])) {
                $this->issue($violations, 'DID_NODE_ID_INVALID_OR_DUPLICATE', $path . '.node_id', 'Node ID must be unique non-empty text.');
                continue;
            }
            if (!is_string($node['node_type'] ?? null) || trim($node['node_type']) === '') {
                $this->issue($violations, 'DID_NODE_TYPE_INVALID', $path . '.node_type', 'Node type must be non-empty text.');
            }
            if (!in_array($node['epistemic_type'] ?? null, self::EPISTEMIC_TYPES, true)) {
                $this->issue($violations, 'DID_NODE_EPISTEMIC_TYPE_INVALID', $path . '.epistemic_type', 'Node epistemic type is outside the versioned vocabulary.');
            }
            if (!is_string($node['schema_version'] ?? null) || trim($node['schema_version']) === '') {
                $this->issue($violations, 'DID_NODE_SCHEMA_VERSION_INVALID', $path . '.schema_version', 'Node schema version is required.');
            }
            $hasRef = array_key_exists('object_ref', $node);
            $candidateLocal = ($node['candidate_local'] ?? false) === true;
            if ($hasRef === $candidateLocal) {
                $this->issue($violations, 'DID_NODE_ORIGIN_AMBIGUOUS', $path, 'Node must have exactly one origin: exact object_ref or candidate_local=true.');
            }
            if ($hasRef) {
                $ref = $this->validateObjectRef($node['object_ref'], $path . '.object_ref', $violations);
                if ($ref !== null) {
                    $key = $this->objectRefKey($ref);
                    if (!isset($inputs[$key])) {
                        $this->issue($violations, 'DID_NODE_INPUT_NOT_DECLARED', $path . '.object_ref', 'Persisted node must reference an exact input declared by this dossier.');
                    } else {
                        $nodeHash = $node['content_hash'] ?? null;
                        if (!is_string($nodeHash) || !hash_equals((string) $inputs[$key]['content_hash'], strtolower($nodeHash))) {
                            $this->issue($violations, 'DID_NODE_INPUT_HASH_MISMATCH', $path . '.content_hash', 'Persisted node hash must equal the pinned input content hash.');
                        }
                        if (($node['epistemic_type'] ?? null) !== $inputs[$key]['epistemic_type']) {
                            $this->issue($violations, 'DID_NODE_EPISTEMIC_TYPE_CHANGED', $path . '.epistemic_type', 'Persisted input node must preserve the input epistemic type.');
                        }
                    }
                }
            }
            if (!$hasRef && $candidateLocal && ($node['epistemic_type'] ?? null) === 'VALIDATED_RESULT') {
                $this->issue($violations, 'DID_CANDIDATE_NODE_CANNOT_CLAIM_VALIDATED_RESULT', $path . '.epistemic_type', 'Task-local candidate nodes cannot self-assert validated-result status.');
            }
            if (!array_key_exists('scope_ref', $node) && !array_key_exists('scope', $node) && ($node['scope_status'] ?? null) !== 'UNKNOWN') {
                $this->issue($violations, 'DID_NODE_SCOPE_UNDECLARED', $path, 'Node requires a scope reference/value or explicit scope_status=UNKNOWN.');
            }
            $index[$id] = $node;
            $this->checkUnknownFields($node, self::NODE_FIELDS, $path, $violations, $unknowns);
        }
        return $index;
    }

    /** @param list<array<string,mixed>> $steps @param array<string,array<string,mixed>> $nodes */
    private function validateSteps(array $steps, array $nodes, mixed $assumptions, array &$violations, array &$unknowns, array &$incomplete): array
    {
        $index = [];
        $assumptionIds = [];
        if (is_array($assumptions)) {
            foreach ($assumptions as $assumption) {
                if (is_array($assumption) && is_string($assumption['assumption_id'] ?? null)) {
                    $assumptionIds[$assumption['assumption_id']] = true;
                }
            }
        }
        foreach ($steps as $i => $step) {
            $path = '$.derivation_steps[' . $i . ']';
            if (!is_array($step) || array_is_list($step)) {
                $this->issue($violations, 'DID_STEP_NOT_OBJECT', $path, 'Derivation step must be an object.');
                continue;
            }
            $id = $step['step_id'] ?? null;
            if (!is_string($id) || trim($id) === '' || isset($index[$id])) {
                $this->issue($violations, 'DID_STEP_ID_INVALID_OR_DUPLICATE', $path . '.step_id', 'Step ID must be unique non-empty text.');
                continue;
            }
            $index[$id] = $step;
            $this->requireFields($step, ['step_id', 'inference_kind', 'premise_node_ids', 'output_node_id'], $path, $violations);
            if (!in_array($step['inference_kind'] ?? null, self::INFERENCE_KINDS, true)) {
                $this->issue($violations, 'DID_INFERENCE_KIND_INVALID', $path . '.inference_kind', 'Inference kind is outside the versioned vocabulary.');
            }
            $premises = $step['premise_node_ids'] ?? null;
            if (!is_array($premises) || !array_is_list($premises) || $premises === []) {
                $this->issue($violations, 'DID_STEP_PREMISES_INVALID', $path . '.premise_node_ids', 'A derivation step requires an ordered non-empty premise list.');
            } else {
                foreach ($premises as $premiseId) {
                    if (!is_string($premiseId) || !isset($nodes[$premiseId])) {
                        $this->issue($violations, 'DID_STEP_PREMISE_NODE_UNKNOWN', $path . '.premise_node_ids', 'Every premise must resolve to a node in this dossier.');
                    }
                }
            }
            $outputId = $step['output_node_id'] ?? null;
            if (!is_string($outputId) || !isset($nodes[$outputId])) {
                $this->issue($violations, 'DID_STEP_OUTPUT_NODE_UNKNOWN', $path . '.output_node_id', 'Step output must resolve to a node in this dossier.');
            }

            foreach (['procedure_ref', 'procedure_version', 'transformation', 'preconditions', 'scope', 'required_validation_owner', 'validation_state', 'uncertainty_propagation', 'expected_invariants', 'known_failure_modes', 'required_test'] as $field) {
                if (!array_key_exists($field, $step) || $step[$field] === null || $step[$field] === '' || $step[$field] === []) {
                    $incomplete[] = ['code' => 'DID_STEP_OBLIGATION_MISSING', 'path' => $path . '.' . $field, 'message' => 'Derivation obligation is absent; the step cannot be reported as verified.'];
                }
            }
            if (!array_key_exists('assumptions', $step) || !is_array($step['assumptions']) || !array_is_list($step['assumptions'])) {
                $this->issue($violations, 'DID_STEP_ASSUMPTIONS_INVALID', $path . '.assumptions', 'Step assumptions must be an ordered list, including an empty list when none apply.');
            } else {
                foreach ($step['assumptions'] as $assumptionId) {
                    if (!is_string($assumptionId) || !isset($assumptionIds[$assumptionId])) {
                        $this->issue($violations, 'DID_STEP_ASSUMPTION_UNKNOWN', $path . '.assumptions', 'Step assumption references must resolve to dossier assumption IDs.');
                    }
                }
            }
            $kind = $step['inference_kind'] ?? null;
            if (isset(self::OWNER_BY_INFERENCE[$kind]) && ($step['required_validation_owner'] ?? null) !== self::OWNER_BY_INFERENCE[$kind]) {
                $this->issue($violations, 'DID_SPECIALIST_VALIDATION_OWNER_MISMATCH', $path . '.required_validation_owner', 'Inference kind must route to its canonical specialist owner.');
            }
            if (($step['validation_state'] ?? null) === 'VALIDATED_BY_OWNER'
                && (!is_array($step['validation_ref'] ?? null) || $step['validation_ref'] === [])) {
                $this->issue($violations, 'DID_VALIDATION_REFERENCE_MISSING', $path . '.validation_ref', 'Owner-validated state requires an explicit validation reference.');
            }
            if (is_string($outputId) && isset($nodes[$outputId])) {
                $outputType = $nodes[$outputId]['epistemic_type'] ?? null;
                if ($outputType === 'FORMAL_RESULT'
                    && ($kind !== 'DEDUCTIVE' || ($step['required_validation_owner'] ?? null) !== 'AL-272-42'
                        || ($step['validation_state'] ?? null) !== 'VALIDATED_BY_OWNER'
                        || !is_array($step['validation_ref'] ?? null))) {
                    $this->issue($violations, 'DID_FORMAL_RESULT_NOT_OWNER_VALIDATED', $path . '.output_node_id', 'Formal result requires deductive inference and an exact AL-272-42 validation reference.');
                }
                if (in_array($outputType, ['VALIDATED_RESULT', 'CAUSAL_RESULT', 'SYNTHESIS_RESULT', 'REPLICATION_RESULT', 'ANALYTICAL_RESULT'], true)
                    && (($step['validation_state'] ?? null) !== 'VALIDATED_BY_OWNER' || !is_array($step['validation_ref'] ?? null))) {
                    $this->issue($violations, 'DID_VALIDATED_EPISTEMIC_UPGRADE_UNSUPPORTED', $path . '.output_node_id', 'Validated or specialist-owned result requires an explicit owner validation reference.');
                }
            }
            $this->checkUnknownFields($step, self::STEP_FIELDS, $path, $violations, $unknowns);
        }
        return $index;
    }

    /** @param list<array<string,mixed>> $edges @param array<string,array<string,mixed>> $nodes @param array<string,array<string,mixed>> $steps */
    private function validateEdges(array $edges, array $nodes, array $steps, array &$violations, array &$unknowns): void
    {
        $seen = [];
        foreach ($edges as $i => $edge) {
            $path = '$.edges[' . $i . ']';
            if (!is_array($edge) || array_is_list($edge)) {
                $this->issue($violations, 'DID_EDGE_NOT_OBJECT', $path, 'Edge must be an object.');
                continue;
            }
            $this->requireFields($edge, ['edge_id', 'from_node_id', 'to_node_id', 'edge_type', 'epistemic_type', 'supporting_refs', 'schema_version'], $path, $violations);
            $id = $edge['edge_id'] ?? null;
            if (!is_string($id) || trim($id) === '' || isset($seen[$id])) {
                $this->issue($violations, 'DID_EDGE_ID_INVALID_OR_DUPLICATE', $path . '.edge_id', 'Edge ID must be unique non-empty text.');
            } else {
                $seen[$id] = true;
            }
            foreach (['from_node_id', 'to_node_id'] as $endpoint) {
                if (!is_string($edge[$endpoint] ?? null) || !isset($nodes[$edge[$endpoint]])) {
                    $this->issue($violations, 'DID_EDGE_ENDPOINT_UNKNOWN', $path . '.' . $endpoint, 'Every edge endpoint must resolve inside this dossier.');
                }
            }
            if (!in_array($edge['edge_type'] ?? null, self::EDGE_TYPES, true)) {
                $this->issue($violations, 'DID_EDGE_TYPE_INVALID', $path . '.edge_type', 'Edge type is outside the versioned vocabulary.');
            }
            if (!in_array($edge['epistemic_type'] ?? null, self::EPISTEMIC_TYPES, true)) {
                $this->issue($violations, 'DID_EDGE_EPISTEMIC_TYPE_INVALID', $path . '.epistemic_type', 'Edge epistemic type is outside the versioned vocabulary.');
            }
            if (!is_array($edge['supporting_refs'] ?? null) || !array_is_list($edge['supporting_refs'])) {
                $this->issue($violations, 'DID_EDGE_SUPPORTING_REFS_INVALID', $path . '.supporting_refs', 'Supporting references must be a list, even when empty.');
            }
            if (isset($edge['derivation_step_id']) && (!is_string($edge['derivation_step_id']) || !isset($steps[$edge['derivation_step_id']]))) {
                $this->issue($violations, 'DID_EDGE_DERIVATION_STEP_UNKNOWN', $path . '.derivation_step_id', 'Referenced derivation step must exist in this dossier.');
            }
            if (!array_key_exists('context', $edge) && !array_key_exists('scope', $edge) && !array_key_exists('scope_ref', $edge)) {
                $this->issue($violations, 'DID_EDGE_CONTEXT_OR_SCOPE_MISSING', $path, 'Edge must declare context or scope.');
            }
            if (!is_string($edge['schema_version'] ?? null) || trim($edge['schema_version']) === '') {
                $this->issue($violations, 'DID_EDGE_SCHEMA_VERSION_INVALID', $path . '.schema_version', 'Edge schema version is required.');
            }
            $this->checkUnknownFields($edge, self::EDGE_FIELDS, $path, $violations, $unknowns);
        }
    }

    /** @param list<array<string,string>> $violations */
    private function validateLifecycle(array $dossier, array $incomplete, array &$violations): void
    {
        $state = $dossier['lifecycle_status'] ?? null;
        if ($incomplete !== [] && $state !== 'INCOMPLETE_CANDIDATE_STORED') {
            $this->issue($violations, 'DID_INCOMPLETE_STATUS_NOT_DECLARED', '$.lifecycle_status', 'Missing derivation obligations require explicit INCOMPLETE_CANDIDATE_STORED status.');
        }
        if ($state === 'GRAPH_VALIDATED_STRUCTURALLY' && $incomplete !== []) {
            $this->issue($violations, 'DID_GRAPH_MARKED_VALIDATED_WHILE_INCOMPLETE', '$.lifecycle_status', 'A structurally validated graph cannot contain missing derivation obligations.');
        }
        if ($state === 'CANDIDATE_STORED' && $incomplete !== []) {
            $this->issue($violations, 'DID_COMPLETE_CANDIDATE_HAS_MISSING_OBLIGATIONS', '$.lifecycle_status', 'A complete candidate cannot omit derivation obligations.');
        }
    }

    /** @return array<string,mixed>|null */
    private function validateObjectRef(mixed $value, string $path, array &$violations): ?array
    {
        if (!is_array($value) || array_is_list($value)) {
            $this->issue($violations, 'DID_OBJECT_REF_NOT_OBJECT', $path, 'ObjectRef must be an object.');
            return null;
        }
        foreach (['owner_id', 'object_type', 'stable_id', 'revision_id'] as $field) {
            if (!array_key_exists($field, $value)) {
                $this->issue($violations, 'DID_OBJECT_REF_FIELD_MISSING', $path . '.' . $field, 'Exact ObjectRef field is required.');
            }
        }
        foreach (['owner_id', 'object_type', 'stable_id'] as $field) {
            if (!is_string($value[$field] ?? null) || trim($value[$field]) === '') {
                $this->issue($violations, 'DID_OBJECT_REF_FIELD_INVALID', $path . '.' . $field, 'ObjectRef text field must be non-empty.');
            }
        }
        if (!is_int($value['revision_id'] ?? null) || $value['revision_id'] < 1) {
            $this->issue($violations, 'DID_OBJECT_REF_REVISION_NOT_EXACT', $path . '.revision_id', 'ObjectRef must pin a positive integer revision; floating references are prohibited.');
        }
        $this->checkUnknownFields($value, ['owner_id', 'object_type', 'stable_id', 'revision_id'], $path, $violations, []);
        return $value;
    }

    /** @param list<array<string,string>> $violations @param list<array<string,string>> $unknowns */
    private function checkUnknownFields(array $value, array $allowed, string $path, array &$violations, array &$unknowns): void
    {
        foreach ($value as $key => $_) {
            if (!is_string($key) || !in_array($key, $allowed, true)) {
                $item = ['code' => 'DID_UNKNOWN_FIELD', 'path' => $path . '.' . (string) $key, 'message' => 'Unknown field is not silently accepted; update the versioned schema or use an explicitly defined extension contract.'];
                $unknowns[] = $item;
                $violations[] = $item;
            }
        }
    }

    /** @param list<array<string,string>> $violations */
    private function requireFields(array $value, array $fields, string $path, array &$violations): void
    {
        foreach ($fields as $field) {
            if (!array_key_exists($field, $value)) {
                $this->issue($violations, 'DID_REQUIRED_FIELD_MISSING', $path . '.' . $field, 'Required field is absent.');
            }
        }
    }

    /** @param list<array<string,string>> $issues */
    private function issue(array &$issues, string $code, string $path, string $message): void
    {
        $issues[] = ['code' => $code, 'path' => $path, 'message' => $message];
    }

    private function objectRefKey(array $ref): string
    {
        return hash('sha256', $this->canonicalJson($ref));
    }

    private function canonicalJson(mixed $value): string
    {
        $json = json_encode($this->sortRecursively($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR, 96);
        return $json;
    }

    private function sortRecursively(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (!array_is_list($value)) {
            ksort($value, SORT_STRING);
        }
        foreach ($value as $key => $child) {
            $value[$key] = $this->sortRecursively($child);
        }
        return $value;
    }

    /** @param list<array<string,string>> $issues */
    private function sortIssues(array &$issues): void
    {
        usort($issues, static fn (array $a, array $b): int => [$a['path'], $a['code'], $a['message']] <=> [$b['path'], $b['code'], $b['message']]);
    }

    private function report(array $violations, array $unknowns, array $incomplete, array $metrics, array $limits, ?string $hash): array
    {
        $valid = $violations === [];
        $complete = $incomplete === [];
        return [
            'report_schema_version' => self::REPORT_SCHEMA_VERSION,
            'validator_id' => self::VALIDATOR_ID,
            'status' => !$valid ? 'REJECTED' : ($complete ? 'STRUCTURALLY_VALID' : 'STRUCTURALLY_INCOMPLETE'),
            'valid' => $valid,
            'persistable' => $valid,
            'structurally_complete' => $complete,
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
            'canonical_sha256' => $hash,
            'metrics' => $metrics,
            'limits' => $limits,
            'violations' => $violations,
            'unknown_fields' => $unknowns,
            'incomplete_obligations' => $incomplete,
        ];
    }
}
, 'Canonical JSON serialization failed, including possible invalid UTF-8 or recursive values.');
            }
            $this->sortIssues($violations);
        }

        return $this->report($violations, $unknowns, $incomplete, $metrics, $effectiveLimits, $canonicalHash);
    }

    /** @param array<string,int> $requested @param list<array<string,string>> $violations */
    private function resolveLimits(array $requested, array &$violations): array
    {
        $limits = self::DEFAULT_LIMITS;
        foreach ($requested as $name => $value) {
            if (!array_key_exists($name, self::DEFAULT_LIMITS) || !is_int($value) || $value < 1
                || $value > self::ABSOLUTE_LIMITS[$name]) {
                $this->issue($violations, 'DID_RESOURCE_LIMIT_INVALID', '$.limits.' . (string) $name, 'Unknown or unsafe resource limit.');
                continue;
            }
            $limits[$name] = $value;
        }
        return $limits;
    }

    /** @param list<array<string,string>> $violations */
    private function validateResourceBudget(array $dossier, array $limits, array &$metrics, array &$violations): void
    {
        $stack = [[$dossier, 1, '$']];
        $values = 0;
        $maxDepth = 0;
        $estimatedBytes = 2;
        $overflow = false;

        while ($stack !== []) {
            [$value, $depth, $path] = array_pop($stack);
            $values++;
            $maxDepth = max($maxDepth, $depth);
            if ($values > $limits['max_total_values']) {
                $this->issue($violations, 'DID_RESOURCE_VALUE_BUDGET_EXCEEDED', '$', 'Value traversal exceeded the configured total-value budget.');
                $overflow = true;
                break;
            }
            if ($depth > $limits['max_nesting_depth']) {
                $this->issue($violations, 'DID_RESOURCE_NESTING_LIMIT_EXCEEDED', $path, 'Payload nesting exceeds the configured depth limit.');
                $overflow = true;
                break;
            }
            if (is_array($value)) {
                foreach ($value as $key => $child) {
                    $estimatedBytes += is_string($key) ? strlen($key) + 4 : 4;
                    if ($estimatedBytes > $limits['max_payload_bytes']) {
                        $overflow = true;
                        break 2;
                    }
                    $stack[] = [$child, $depth + 1, $path . (is_int($key) ? '[' . $key . ']' : '.' . $key)];
                }
            } elseif (is_string($value)) {
                $estimatedBytes += strlen($value) + 2;
            } elseif (is_int($value) || is_float($value) || is_bool($value) || $value === null) {
                $estimatedBytes += 24;
            } else {
                $this->issue($violations, 'DID_VALUE_TYPE_UNSUPPORTED', $path, 'Payload contains a value that cannot be represented in the JSON envelope.');
            }
            if ($estimatedBytes > $limits['max_payload_bytes']) {
                $this->issue($violations, 'DID_RESOURCE_PAYLOAD_LIMIT_EXCEEDED', '$', 'Estimated serialized payload exceeds the configured byte budget.');
                $overflow = true;
                break;
            }
        }

        $metrics['total_values'] = $values;
        $metrics['nesting_depth'] = $maxDepth;
        $metrics['payload_bytes'] = $overflow ? null : $estimatedBytes;
        if ($overflow && $estimatedBytes > $limits['max_payload_bytes']) {
            $this->issue($violations, 'DID_RESOURCE_PAYLOAD_LIMIT_EXCEEDED', '$', 'Estimated serialized payload exceeds the configured byte budget.');
        }
    }

    /** @param list<array<string,string>> $violations */
    private function validateEnvelopeScalars(array $dossier, array &$violations): void
    {
        if (isset($dossier['dossier_schema_version']) && $dossier['dossier_schema_version'] !== '1.0.0') {
            $this->issue($violations, 'DID_SCHEMA_VERSION_UNSUPPORTED', '$.dossier_schema_version', 'Only dossier schema version 1.0.0 is supported by this validator.');
        }
        foreach (['dossier_id', 'question', 'target_claim', 'content_hash_algorithm'] as $field) {
            if (isset($dossier[$field]) && (!is_string($dossier[$field]) || trim($dossier[$field]) === '')) {
                $this->issue($violations, 'DID_TEXT_FIELD_INVALID', '$.' . $field, 'Field must be non-empty text.');
            }
        }
        if (isset($dossier['dossier_revision']) && (!is_int($dossier['dossier_revision']) || $dossier['dossier_revision'] < 1)) {
            $this->issue($violations, 'DID_REVISION_INVALID', '$.dossier_revision', 'Dossier revision must be a positive integer.');
        }
        if (isset($dossier['content_hash_algorithm']) && $dossier['content_hash_algorithm'] !== 'sha256') {
            $this->issue($violations, 'DID_HASH_ALGORITHM_UNSUPPORTED', '$.content_hash_algorithm', 'Only sha256 canonical content identity is supported.');
        }
        if (isset($dossier['knowledge_snapshot']) && is_array($dossier['knowledge_snapshot']) && $dossier['knowledge_snapshot'] === []) {
            $this->issue($violations, 'DID_KNOWLEDGE_SNAPSHOT_EMPTY', '$.knowledge_snapshot', 'A pinned knowledge snapshot descriptor is required.');
        }
        if (isset($dossier['lifecycle_status']) && !in_array($dossier['lifecycle_status'], self::LIFECYCLE_STATES, true)) {
            $this->issue($violations, 'DID_LIFECYCLE_STATUS_FORBIDDEN', '$.lifecycle_status', 'Lifecycle status is outside the candidate-only vocabulary.');
        }
        foreach (['scope', 'uncertainty'] as $field) {
            if (isset($dossier[$field]) && is_array($dossier[$field]) && $dossier[$field] === []) {
                $this->issue($violations, 'DID_FIELD_EMPTY', '$.' . $field, 'Field must declare its structure or explicit UNKNOWN state.');
            }
        }
    }

    /** @param list<array<string,mixed>> $inputs @param list<array<string,string>> $violations @param list<array<string,string>> $unknowns */
    private function validateInputs(array $inputs, array &$violations, array &$unknowns): array
    {
        $index = [];
        $seenInputIds = [];
        foreach ($inputs as $i => $input) {
            $path = '$.inputs[' . $i . ']';
            if (!is_array($input) || array_is_list($input)) {
                $this->issue($violations, 'DID_INPUT_NOT_OBJECT', $path, 'Input descriptor must be an object.');
                continue;
            }
            $this->requireFields($input, ['object_ref', 'content_hash', 'epistemic_type', 'role'], $path, $violations);
            if (isset($input['input_id'])) {
                $id = $input['input_id'];
                if (!is_string($id) || trim($id) === '' || isset($seenInputIds[$id])) {
                    $this->issue($violations, 'DID_INPUT_ID_INVALID_OR_DUPLICATE', $path . '.input_id', 'Input ID must be unique non-empty text.');
                } else {
                    $seenInputIds[$id] = true;
                }
            }
            $ref = $this->validateObjectRef($input['object_ref'] ?? null, $path . '.object_ref', $violations);
            $hash = $input['content_hash'] ?? null;
            if (!is_string($hash) || preg_match('/^[a-f0-9]{64}$/i', $hash) !== 1) {
                $this->issue($violations, 'DID_INPUT_CONTENT_HASH_INVALID', $path . '.content_hash', 'Input content hash must be a 64-character SHA-256 digest.');
            }
            if (!in_array($input['epistemic_type'] ?? null, self::EPISTEMIC_TYPES, true)) {
                $this->issue($violations, 'DID_EPISTEMIC_TYPE_INVALID', $path . '.epistemic_type', 'Input epistemic type is outside the versioned vocabulary.');
            }
            if (!is_string($input['role'] ?? null) || trim($input['role']) === '') {
                $this->issue($violations, 'DID_INPUT_ROLE_INVALID', $path . '.role', 'Input role must be declared.');
            }
            if ($ref !== null) {
                $key = $this->objectRefKey($ref);
                if (isset($index[$key])) {
                    $this->issue($violations, 'DID_DUPLICATE_INPUT_OBJECT_REF', $path . '.object_ref', 'The same exact ObjectRef appears more than once in inputs.');
                } else {
                    $index[$key] = [
                        'object_ref' => $ref,
                        'content_hash' => is_string($hash) ? strtolower($hash) : null,
                        'epistemic_type' => $input['epistemic_type'] ?? null,
                        'role' => $input['role'] ?? null,
                    ];
                }
            }
            $this->checkUnknownFields($input, ['input_id', 'object_ref', 'content_hash', 'epistemic_type', 'role', 'owner_result_ref', 'source_refs', 'metadata'], $path, $violations, $unknowns);
        }
        return $index;
    }

    /** @param list<array<string,mixed>> $nodes @param array<string,array<string,mixed>> $inputs */
    private function validateNodes(array $nodes, array $inputs, array &$violations, array &$unknowns): array
    {
        $index = [];
        foreach ($nodes as $i => $node) {
            $path = '$.nodes[' . $i . ']';
            if (!is_array($node) || array_is_list($node)) {
                $this->issue($violations, 'DID_NODE_NOT_OBJECT', $path, 'Node must be an object.');
                continue;
            }
            $this->requireFields($node, ['node_id', 'node_type', 'epistemic_type', 'schema_version'], $path, $violations);
            $id = $node['node_id'] ?? null;
            if (!is_string($id) || trim($id) === '' || isset($index[$id])) {
                $this->issue($violations, 'DID_NODE_ID_INVALID_OR_DUPLICATE', $path . '.node_id', 'Node ID must be unique non-empty text.');
                continue;
            }
            if (!is_string($node['node_type'] ?? null) || trim($node['node_type']) === '') {
                $this->issue($violations, 'DID_NODE_TYPE_INVALID', $path . '.node_type', 'Node type must be non-empty text.');
            }
            if (!in_array($node['epistemic_type'] ?? null, self::EPISTEMIC_TYPES, true)) {
                $this->issue($violations, 'DID_NODE_EPISTEMIC_TYPE_INVALID', $path . '.epistemic_type', 'Node epistemic type is outside the versioned vocabulary.');
            }
            if (!is_string($node['schema_version'] ?? null) || trim($node['schema_version']) === '') {
                $this->issue($violations, 'DID_NODE_SCHEMA_VERSION_INVALID', $path . '.schema_version', 'Node schema version is required.');
            }
            $hasRef = array_key_exists('object_ref', $node);
            $candidateLocal = ($node['candidate_local'] ?? false) === true;
            if ($hasRef === $candidateLocal) {
                $this->issue($violations, 'DID_NODE_ORIGIN_AMBIGUOUS', $path, 'Node must have exactly one origin: exact object_ref or candidate_local=true.');
            }
            if ($hasRef) {
                $ref = $this->validateObjectRef($node['object_ref'], $path . '.object_ref', $violations);
                if ($ref !== null) {
                    $key = $this->objectRefKey($ref);
                    if (!isset($inputs[$key])) {
                        $this->issue($violations, 'DID_NODE_INPUT_NOT_DECLARED', $path . '.object_ref', 'Persisted node must reference an exact input declared by this dossier.');
                    } else {
                        $nodeHash = $node['content_hash'] ?? null;
                        if (!is_string($nodeHash) || !hash_equals((string) $inputs[$key]['content_hash'], strtolower($nodeHash))) {
                            $this->issue($violations, 'DID_NODE_INPUT_HASH_MISMATCH', $path . '.content_hash', 'Persisted node hash must equal the pinned input content hash.');
                        }
                        if (($node['epistemic_type'] ?? null) !== $inputs[$key]['epistemic_type']) {
                            $this->issue($violations, 'DID_NODE_EPISTEMIC_TYPE_CHANGED', $path . '.epistemic_type', 'Persisted input node must preserve the input epistemic type.');
                        }
                    }
                }
            }
            if (!$hasRef && $candidateLocal && ($node['epistemic_type'] ?? null) === 'VALIDATED_RESULT') {
                $this->issue($violations, 'DID_CANDIDATE_NODE_CANNOT_CLAIM_VALIDATED_RESULT', $path . '.epistemic_type', 'Task-local candidate nodes cannot self-assert validated-result status.');
            }
            if (!array_key_exists('scope_ref', $node) && !array_key_exists('scope', $node) && ($node['scope_status'] ?? null) !== 'UNKNOWN') {
                $this->issue($violations, 'DID_NODE_SCOPE_UNDECLARED', $path, 'Node requires a scope reference/value or explicit scope_status=UNKNOWN.');
            }
            $index[$id] = $node;
            $this->checkUnknownFields($node, self::NODE_FIELDS, $path, $violations, $unknowns);
        }
        return $index;
    }

    /** @param list<array<string,mixed>> $steps @param array<string,array<string,mixed>> $nodes */
    private function validateSteps(array $steps, array $nodes, mixed $assumptions, array &$violations, array &$unknowns, array &$incomplete): array
    {
        $index = [];
        $assumptionIds = [];
        if (is_array($assumptions)) {
            foreach ($assumptions as $assumption) {
                if (is_array($assumption) && is_string($assumption['assumption_id'] ?? null)) {
                    $assumptionIds[$assumption['assumption_id']] = true;
                }
            }
        }
        foreach ($steps as $i => $step) {
            $path = '$.derivation_steps[' . $i . ']';
            if (!is_array($step) || array_is_list($step)) {
                $this->issue($violations, 'DID_STEP_NOT_OBJECT', $path, 'Derivation step must be an object.');
                continue;
            }
            $id = $step['step_id'] ?? null;
            if (!is_string($id) || trim($id) === '' || isset($index[$id])) {
                $this->issue($violations, 'DID_STEP_ID_INVALID_OR_DUPLICATE', $path . '.step_id', 'Step ID must be unique non-empty text.');
                continue;
            }
            $index[$id] = $step;
            $this->requireFields($step, ['step_id', 'inference_kind', 'premise_node_ids', 'output_node_id'], $path, $violations);
            if (!in_array($step['inference_kind'] ?? null, self::INFERENCE_KINDS, true)) {
                $this->issue($violations, 'DID_INFERENCE_KIND_INVALID', $path . '.inference_kind', 'Inference kind is outside the versioned vocabulary.');
            }
            $premises = $step['premise_node_ids'] ?? null;
            if (!is_array($premises) || !array_is_list($premises) || $premises === []) {
                $this->issue($violations, 'DID_STEP_PREMISES_INVALID', $path . '.premise_node_ids', 'A derivation step requires an ordered non-empty premise list.');
            } else {
                foreach ($premises as $premiseId) {
                    if (!is_string($premiseId) || !isset($nodes[$premiseId])) {
                        $this->issue($violations, 'DID_STEP_PREMISE_NODE_UNKNOWN', $path . '.premise_node_ids', 'Every premise must resolve to a node in this dossier.');
                    }
                }
            }
            $outputId = $step['output_node_id'] ?? null;
            if (!is_string($outputId) || !isset($nodes[$outputId])) {
                $this->issue($violations, 'DID_STEP_OUTPUT_NODE_UNKNOWN', $path . '.output_node_id', 'Step output must resolve to a node in this dossier.');
            }

            foreach (['procedure_ref', 'procedure_version', 'transformation', 'preconditions', 'scope', 'required_validation_owner', 'validation_state', 'uncertainty_propagation', 'expected_invariants', 'known_failure_modes', 'required_test'] as $field) {
                if (!array_key_exists($field, $step) || $step[$field] === null || $step[$field] === '' || $step[$field] === []) {
                    $incomplete[] = ['code' => 'DID_STEP_OBLIGATION_MISSING', 'path' => $path . '.' . $field, 'message' => 'Derivation obligation is absent; the step cannot be reported as verified.'];
                }
            }
            if (!array_key_exists('assumptions', $step) || !is_array($step['assumptions']) || !array_is_list($step['assumptions'])) {
                $this->issue($violations, 'DID_STEP_ASSUMPTIONS_INVALID', $path . '.assumptions', 'Step assumptions must be an ordered list, including an empty list when none apply.');
            } else {
                foreach ($step['assumptions'] as $assumptionId) {
                    if (!is_string($assumptionId) || !isset($assumptionIds[$assumptionId])) {
                        $this->issue($violations, 'DID_STEP_ASSUMPTION_UNKNOWN', $path . '.assumptions', 'Step assumption references must resolve to dossier assumption IDs.');
                    }
                }
            }
            $kind = $step['inference_kind'] ?? null;
            if (isset(self::OWNER_BY_INFERENCE[$kind]) && ($step['required_validation_owner'] ?? null) !== self::OWNER_BY_INFERENCE[$kind]) {
                $this->issue($violations, 'DID_SPECIALIST_VALIDATION_OWNER_MISMATCH', $path . '.required_validation_owner', 'Inference kind must route to its canonical specialist owner.');
            }
            if (($step['validation_state'] ?? null) === 'VALIDATED_BY_OWNER'
                && (!is_array($step['validation_ref'] ?? null) || $step['validation_ref'] === [])) {
                $this->issue($violations, 'DID_VALIDATION_REFERENCE_MISSING', $path . '.validation_ref', 'Owner-validated state requires an explicit validation reference.');
            }
            if (is_string($outputId) && isset($nodes[$outputId])) {
                $outputType = $nodes[$outputId]['epistemic_type'] ?? null;
                if ($outputType === 'FORMAL_RESULT'
                    && ($kind !== 'DEDUCTIVE' || ($step['required_validation_owner'] ?? null) !== 'AL-272-42'
                        || ($step['validation_state'] ?? null) !== 'VALIDATED_BY_OWNER'
                        || !is_array($step['validation_ref'] ?? null))) {
                    $this->issue($violations, 'DID_FORMAL_RESULT_NOT_OWNER_VALIDATED', $path . '.output_node_id', 'Formal result requires deductive inference and an exact AL-272-42 validation reference.');
                }
                if (in_array($outputType, ['VALIDATED_RESULT', 'CAUSAL_RESULT', 'SYNTHESIS_RESULT', 'REPLICATION_RESULT', 'ANALYTICAL_RESULT'], true)
                    && (($step['validation_state'] ?? null) !== 'VALIDATED_BY_OWNER' || !is_array($step['validation_ref'] ?? null))) {
                    $this->issue($violations, 'DID_VALIDATED_EPISTEMIC_UPGRADE_UNSUPPORTED', $path . '.output_node_id', 'Validated or specialist-owned result requires an explicit owner validation reference.');
                }
            }
            $this->checkUnknownFields($step, self::STEP_FIELDS, $path, $violations, $unknowns);
        }
        return $index;
    }

    /** @param list<array<string,mixed>> $edges @param array<string,array<string,mixed>> $nodes @param array<string,array<string,mixed>> $steps */
    private function validateEdges(array $edges, array $nodes, array $steps, array &$violations, array &$unknowns): void
    {
        $seen = [];
        foreach ($edges as $i => $edge) {
            $path = '$.edges[' . $i . ']';
            if (!is_array($edge) || array_is_list($edge)) {
                $this->issue($violations, 'DID_EDGE_NOT_OBJECT', $path, 'Edge must be an object.');
                continue;
            }
            $this->requireFields($edge, ['edge_id', 'from_node_id', 'to_node_id', 'edge_type', 'epistemic_type', 'supporting_refs', 'schema_version'], $path, $violations);
            $id = $edge['edge_id'] ?? null;
            if (!is_string($id) || trim($id) === '' || isset($seen[$id])) {
                $this->issue($violations, 'DID_EDGE_ID_INVALID_OR_DUPLICATE', $path . '.edge_id', 'Edge ID must be unique non-empty text.');
            } else {
                $seen[$id] = true;
            }
            foreach (['from_node_id', 'to_node_id'] as $endpoint) {
                if (!is_string($edge[$endpoint] ?? null) || !isset($nodes[$edge[$endpoint]])) {
                    $this->issue($violations, 'DID_EDGE_ENDPOINT_UNKNOWN', $path . '.' . $endpoint, 'Every edge endpoint must resolve inside this dossier.');
                }
            }
            if (!in_array($edge['edge_type'] ?? null, self::EDGE_TYPES, true)) {
                $this->issue($violations, 'DID_EDGE_TYPE_INVALID', $path . '.edge_type', 'Edge type is outside the versioned vocabulary.');
            }
            if (!in_array($edge['epistemic_type'] ?? null, self::EPISTEMIC_TYPES, true)) {
                $this->issue($violations, 'DID_EDGE_EPISTEMIC_TYPE_INVALID', $path . '.epistemic_type', 'Edge epistemic type is outside the versioned vocabulary.');
            }
            if (!is_array($edge['supporting_refs'] ?? null) || !array_is_list($edge['supporting_refs'])) {
                $this->issue($violations, 'DID_EDGE_SUPPORTING_REFS_INVALID', $path . '.supporting_refs', 'Supporting references must be a list, even when empty.');
            }
            if (isset($edge['derivation_step_id']) && (!is_string($edge['derivation_step_id']) || !isset($steps[$edge['derivation_step_id']]))) {
                $this->issue($violations, 'DID_EDGE_DERIVATION_STEP_UNKNOWN', $path . '.derivation_step_id', 'Referenced derivation step must exist in this dossier.');
            }
            if (!array_key_exists('context', $edge) && !array_key_exists('scope', $edge) && !array_key_exists('scope_ref', $edge)) {
                $this->issue($violations, 'DID_EDGE_CONTEXT_OR_SCOPE_MISSING', $path, 'Edge must declare context or scope.');
            }
            if (!is_string($edge['schema_version'] ?? null) || trim($edge['schema_version']) === '') {
                $this->issue($violations, 'DID_EDGE_SCHEMA_VERSION_INVALID', $path . '.schema_version', 'Edge schema version is required.');
            }
            $this->checkUnknownFields($edge, self::EDGE_FIELDS, $path, $violations, $unknowns);
        }
    }

    /** @param list<array<string,string>> $violations */
    private function validateLifecycle(array $dossier, array $incomplete, array &$violations): void
    {
        $state = $dossier['lifecycle_status'] ?? null;
        if ($incomplete !== [] && $state !== 'INCOMPLETE_CANDIDATE_STORED') {
            $this->issue($violations, 'DID_INCOMPLETE_STATUS_NOT_DECLARED', '$.lifecycle_status', 'Missing derivation obligations require explicit INCOMPLETE_CANDIDATE_STORED status.');
        }
        if ($state === 'GRAPH_VALIDATED_STRUCTURALLY' && $incomplete !== []) {
            $this->issue($violations, 'DID_GRAPH_MARKED_VALIDATED_WHILE_INCOMPLETE', '$.lifecycle_status', 'A structurally validated graph cannot contain missing derivation obligations.');
        }
        if ($state === 'CANDIDATE_STORED' && $incomplete !== []) {
            $this->issue($violations, 'DID_COMPLETE_CANDIDATE_HAS_MISSING_OBLIGATIONS', '$.lifecycle_status', 'A complete candidate cannot omit derivation obligations.');
        }
    }

    /** @return array<string,mixed>|null */
    private function validateObjectRef(mixed $value, string $path, array &$violations): ?array
    {
        if (!is_array($value) || array_is_list($value)) {
            $this->issue($violations, 'DID_OBJECT_REF_NOT_OBJECT', $path, 'ObjectRef must be an object.');
            return null;
        }
        foreach (['owner_id', 'object_type', 'stable_id', 'revision_id'] as $field) {
            if (!array_key_exists($field, $value)) {
                $this->issue($violations, 'DID_OBJECT_REF_FIELD_MISSING', $path . '.' . $field, 'Exact ObjectRef field is required.');
            }
        }
        foreach (['owner_id', 'object_type', 'stable_id'] as $field) {
            if (!is_string($value[$field] ?? null) || trim($value[$field]) === '') {
                $this->issue($violations, 'DID_OBJECT_REF_FIELD_INVALID', $path . '.' . $field, 'ObjectRef text field must be non-empty.');
            }
        }
        if (!is_int($value['revision_id'] ?? null) || $value['revision_id'] < 1) {
            $this->issue($violations, 'DID_OBJECT_REF_REVISION_NOT_EXACT', $path . '.revision_id', 'ObjectRef must pin a positive integer revision; floating references are prohibited.');
        }
        $this->checkUnknownFields($value, ['owner_id', 'object_type', 'stable_id', 'revision_id'], $path, $violations, []);
        return $value;
    }

    /** @param list<array<string,string>> $violations @param list<array<string,string>> $unknowns */
    private function checkUnknownFields(array $value, array $allowed, string $path, array &$violations, array &$unknowns): void
    {
        foreach ($value as $key => $_) {
            if (!is_string($key) || !in_array($key, $allowed, true)) {
                $item = ['code' => 'DID_UNKNOWN_FIELD', 'path' => $path . '.' . (string) $key, 'message' => 'Unknown field is not silently accepted; update the versioned schema or use an explicitly defined extension contract.'];
                $unknowns[] = $item;
                $violations[] = $item;
            }
        }
    }

    /** @param list<array<string,string>> $violations */
    private function requireFields(array $value, array $fields, string $path, array &$violations): void
    {
        foreach ($fields as $field) {
            if (!array_key_exists($field, $value)) {
                $this->issue($violations, 'DID_REQUIRED_FIELD_MISSING', $path . '.' . $field, 'Required field is absent.');
            }
        }
    }

    /** @param list<array<string,string>> $issues */
    private function issue(array &$issues, string $code, string $path, string $message): void
    {
        $issues[] = ['code' => $code, 'path' => $path, 'message' => $message];
    }

    private function objectRefKey(array $ref): string
    {
        return hash('sha256', $this->canonicalJson($ref));
    }

    private function canonicalJson(mixed $value): string
    {
        $json = json_encode($this->sortRecursively($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR, 96);
        return $json;
    }

    private function sortRecursively(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (!array_is_list($value)) {
            ksort($value, SORT_STRING);
        }
        foreach ($value as $key => $child) {
            $value[$key] = $this->sortRecursively($child);
        }
        return $value;
    }

    /** @param list<array<string,string>> $issues */
    private function sortIssues(array &$issues): void
    {
        usort($issues, static fn (array $a, array $b): int => [$a['path'], $a['code'], $a['message']] <=> [$b['path'], $b['code'], $b['message']]);
    }

    private function report(array $violations, array $unknowns, array $incomplete, array $metrics, array $limits, ?string $hash): array
    {
        $valid = $violations === [];
        $complete = $incomplete === [];
        return [
            'report_schema_version' => self::REPORT_SCHEMA_VERSION,
            'validator_id' => self::VALIDATOR_ID,
            'status' => !$valid ? 'REJECTED' : ($complete ? 'STRUCTURALLY_VALID' : 'STRUCTURALLY_INCOMPLETE'),
            'valid' => $valid,
            'persistable' => $valid,
            'structurally_complete' => $complete,
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorization' => 'NOT_AUTHORIZED',
            'canonical_sha256' => $hash,
            'metrics' => $metrics,
            'limits' => $limits,
            'violations' => $violations,
            'unknown_fields' => $unknowns,
            'incomplete_obligations' => $incomplete,
        ];
    }
}
