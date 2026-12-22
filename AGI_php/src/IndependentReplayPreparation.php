<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-255 — prepares a sealed, offline replay request without executing it.
 *
 * The class validates the original run, source history, frozen workflow,
 * preregistered AL-186 ReplayPlan and exact original-run artifact closure (inputs, outputs and logs). It emits a portable
 * request descriptor. It never starts a process, installs dependencies,
 * accesses the network, writes SQL, or claims that replay occurred.
 */
final class IndependentReplayPreparation
{
    public const VERSION = 'AL-255-PHP-0.1.0';
    public const SCHEMA_ID = 'ithink.independent-replay-request';
    public const SCHEMA_VERSION = '1.0.0';

    /**
     * Required bundle keys:
     * original_record, original_manifest, workflow, replay_plan,
     * al182_events, al182_head_hash, artifact_bytes.
     *
     * @param array<string,mixed> $bundle
     * @return array<string,mixed>
     */
    public function prepare(array $bundle): array
    {
        foreach ([
            'original_record', 'original_manifest', 'workflow', 'replay_plan',
            'al182_events', 'al182_head_hash', 'artifact_bytes',
        ] as $field) {
            if (!array_key_exists($field, $bundle)) {
                return $this->failure('AL255_REQUIRED_FIELD_MISSING', ['field' => $field]);
            }
        }

        $record = $bundle['original_record'];
        $manifest = $bundle['original_manifest'];
        $workflow = $bundle['workflow'];
        $plan = $bundle['replay_plan'];
        $events = $bundle['al182_events'];
        $headHash = $bundle['al182_head_hash'];
        $artifactBytes = $bundle['artifact_bytes'];

        if (!is_array($record) || !is_array($manifest) || !is_array($workflow)
            || !is_array($plan) || !is_array($events) || !array_is_list($events)
            || !is_string($headHash) || !is_array($artifactBytes) || array_is_list($artifactBytes)) {
            return $this->failure('AL255_BUNDLE_SHAPE_INVALID');
        }

        $history = ExperimentEventLedger::verifyExportedHistory(
            $events,
            $headHash,
            is_string($record['experiment_id'] ?? null) ? $record['experiment_id'] : null
        );
        if (($history['status'] ?? null) !== 'AL182_EXPORTED_HISTORY_VERIFIED') {
            return $this->failure('AL255_AL182_HISTORY_INVALID', ['history' => $history]);
        }

        try {
            $recordValidation = (new ExecutionRecordValidator())->validate($record);
            $manifestValidation = (new EnvironmentManifestValidator())->validate($manifest);
            $workflowValidation = (new WorkflowDefinitionValidator())->validate($workflow);
            $planValidation = (new ReplayPlanValidator())->validate($plan);
        } catch (\Throwable $error) {
            return $this->failure('AL255_VALIDATOR_EXCEPTION', [
                'exception_type' => get_class($error),
            ]);
        }
        foreach ([
            'original_record' => [$recordValidation, 'AL186_EXECUTION_RECORD_VALID'],
            'original_manifest' => [$manifestValidation, 'AL186_ENVIRONMENT_MANIFEST_VALID'],
            'workflow' => [$workflowValidation, 'AL186_WORKFLOW_DEFINITION_VALID'],
            'replay_plan' => [$planValidation, 'AL186_REPLAY_PLAN_VALID'],
        ] as $name => [$validation, $expected]) {
            if (($validation['status'] ?? null) !== $expected) {
                return $this->failure('AL255_SOURCE_OBJECT_INVALID', [
                    'object' => $name,
                    'validation' => $validation,
                ]);
            }
        }

        if (($record['run_role'] ?? null) !== 'ORIGINAL'
            || ($record['run_status'] ?? null) !== 'SUCCEEDED'
            || ($record['parent_run_id'] ?? null) !== null
            || ($record['experiment_id'] ?? null) !== ($history['experiment_id'] ?? null)) {
            return $this->failure('AL255_ORIGINAL_RUN_NOT_ELIGIBLE');
        }

        if (($plan['experiment_id'] ?? null) !== ($record['experiment_id'] ?? null)
            || ($plan['target_original_run_id'] ?? null) !== ($record['run_id'] ?? null)
            || ($plan['target_original_record_sha256'] ?? null) !== ($record['record_sha256'] ?? null)) {
            return $this->failure('AL255_PLAN_ORIGINAL_BINDING_MISMATCH');
        }

        try {
            $workflowWithoutDigest = $workflow;
            unset($workflowWithoutDigest['definition_sha256']);
            $workflowDigest = hash('sha256', ReplayPlanValidator::canonicalJson($workflowWithoutDigest));
            $manifestDigest = hash('sha256', ReplayPlanValidator::canonicalJson($manifest));
        } catch (\Throwable $error) {
            return $this->failure('AL255_SOURCE_CANONICALIZATION_FAILED', [
                'exception_type' => get_class($error),
            ]);
        }
        if (($workflow['workflow_id'] ?? null) !== ($record['workflow_id'] ?? null)
            || (string) ($workflow['revision'] ?? '') !== (string) ($record['workflow_revision'] ?? '')
            || !hash_equals($workflowDigest, (string) ($workflow['definition_sha256'] ?? ''))
            || !hash_equals($workflowDigest, (string) ($record['workflow_sha256'] ?? ''))
            || ($manifest['environment_id'] ?? null) !== ($record['environment_id'] ?? null)
            || !hash_equals($manifestDigest, (string) ($record['environment_manifest_sha256'] ?? ''))
            || ($plan['workflow_id'] ?? null) !== ($workflow['workflow_id'] ?? null)
            || (string) ($plan['workflow_revision'] ?? '') !== (string) ($workflow['revision'] ?? '')
            || !hash_equals($workflowDigest, (string) ($plan['workflow_sha256'] ?? ''))) {
            return $this->failure('AL255_WORKFLOW_OR_ENVIRONMENT_BINDING_MISMATCH');
        }

        $networkMode = $workflow['network_policy']['mode'] ?? null;
        if (!in_array($networkMode, ['DISABLED', 'ALLOWLIST'], true)
            || ($workflow['safety']['approval_required'] ?? null) !== true) {
            return $this->failure('AL255_WORKFLOW_SAFETY_PRECONDITION_FAILED', [
                'network_mode' => $networkMode,
                'approval_required' => $workflow['safety']['approval_required'] ?? null,
            ]);
        }
        $constraints = $plan['execution_constraints'] ?? null;
        if (!is_array($constraints) || ($constraints['side_effects_allowed'] ?? null) !== false) {
            return $this->failure('AL255_SIDE_EFFECT_POLICY_NOT_RESTRICTIVE');
        }
        $planNetworkPolicy = $constraints['network_policy'] ?? null;
        $networkPolicyMatches = ($networkMode === 'DISABLED' && $planNetworkPolicy === 'DENY')
            || ($networkMode === 'ALLOWLIST' && $planNetworkPolicy === 'ALLOWLIST');
        if (!$networkPolicyMatches) {
            return $this->failure('AL255_NETWORK_POLICY_BINDING_MISMATCH', [
                'workflow_network_mode' => $networkMode,
                'plan_network_policy' => $planNetworkPolicy,
            ]);
        }
        if ($networkMode === 'ALLOWLIST'
            && (!is_array($workflow['network_policy']['allowlist'] ?? null)
                || $workflow['network_policy']['allowlist'] === [])) {
            return $this->failure('AL255_NETWORK_ALLOWLIST_EMPTY');
        }
        if (($workflow['side_effects'] ?? null) !== []) {
            return $this->failure('AL255_WORKFLOW_DECLARES_FORBIDDEN_SIDE_EFFECTS');
        }
        foreach ($workflow['steps'] as $step) {
            if (is_array($step) && isset($step['timeout_seconds'])
                && $step['timeout_seconds'] > $constraints['timeout_seconds']) {
                return $this->failure('AL255_STEP_TIMEOUT_EXCEEDS_PLAN_LIMIT', [
                    'step_id' => $step['step_id'] ?? null,
                ]);
            }
        }

        $eventIndex = [];
        foreach ($events as $event) {
            $data = $this->toArray($event);
            if ($data === null || !is_string($data['event_id'] ?? null)) {
                return $this->failure('AL255_EVENT_SHAPE_INVALID');
            }
            $eventIndex[$data['event_id']] = $data;
        }

        $recordRefs = $record['event_refs'] ?? null;
        if (!is_array($recordRefs) || !array_is_list($recordRefs) || $recordRefs === []) {
            return $this->failure('AL255_ORIGINAL_EVENT_REFS_INVALID');
        }
        $originalStartSequence = null;
        $originalTerminalSequence = null;
        $lastOriginalRefSequence = 0;
        foreach ($recordRefs as $ref) {
            if (!is_array($ref) || !is_string($ref['event_id'] ?? null)
                || !isset($eventIndex[$ref['event_id']])) {
                return $this->failure('AL255_ORIGINAL_EVENT_REFERENCE_MISSING');
            }
            $event = $eventIndex[$ref['event_id']];
            if (!hash_equals((string) ($event['event_hash'] ?? ''), (string) ($ref['event_hash'] ?? ''))) {
                return $this->failure('AL255_ORIGINAL_EVENT_REFERENCE_HASH_MISMATCH');
            }
            if (!is_int($event['sequence'] ?? null) || $event['sequence'] <= $lastOriginalRefSequence) {
                return $this->failure('AL255_ORIGINAL_EVENT_REFERENCE_ORDER_INVALID');
            }
            $lastOriginalRefSequence = $event['sequence'];
            $payload = $this->toArray($event['payload'] ?? null) ?? [];
            if (($payload['run_id'] ?? null) !== ($record['run_id'] ?? null)) {
                return $this->failure('AL255_ORIGINAL_EVENT_RUN_ID_MISMATCH');
            }
            if (($event['event_type'] ?? null) === 'RUN_STARTED') {
                $originalStartSequence = $event['sequence'] ?? null;
            }
            if (($event['event_type'] ?? null) === 'RUN_COMPLETED') {
                $originalTerminalSequence = $event['sequence'];
            } elseif (($event['event_type'] ?? null) === 'RUN_ABORTED') {
                return $this->failure('AL255_ORIGINAL_RUN_ABORTED');
            }
        }
        $lastOriginalRef = $recordRefs[array_key_last($recordRefs)] ?? null;
        if (!is_int($originalStartSequence) || !is_int($originalTerminalSequence)
            || $originalTerminalSequence <= $originalStartSequence
            || !is_array($lastOriginalRef)
            || ($lastOriginalRef['event_hash'] ?? null) !== ($record['al182_head_hash'] ?? null)
            || ($eventIndex[$lastOriginalRef['event_id']]['event_type'] ?? null) !== 'RUN_COMPLETED'
            || ($eventIndex[$lastOriginalRef['event_id']]['sequence'] ?? null) !== $originalTerminalSequence) {
            return $this->failure('AL255_ORIGINAL_RUN_EVENT_SEQUENCE_INVALID');
        }

        $planRefs = $plan['event_refs'] ?? null;
        if (!is_array($planRefs) || !array_is_list($planRefs) || $planRefs === []) {
            return $this->failure('AL255_PLAN_EVENT_REFS_INVALID');
        }
        foreach ($planRefs as $ref) {
            if (!is_array($ref) || !is_string($ref['event_id'] ?? null)
                || !isset($eventIndex[$ref['event_id']])) {
                return $this->failure('AL255_PLAN_EVENT_REFERENCE_MISSING');
            }
            $event = $eventIndex[$ref['event_id']];
            if (!hash_equals((string) ($event['event_hash'] ?? ''), (string) ($ref['event_hash'] ?? ''))) {
                return $this->failure('AL255_PLAN_EVENT_REFERENCE_HASH_MISMATCH');
            }
        }
        $planRegistration = null;
        foreach ($events as $eventValue) {
            $event = $this->toArray($eventValue) ?? [];
            $payload = $this->toArray($event['payload'] ?? null) ?? [];
            if (($event['event_type'] ?? null) === 'ACTION_RECORDED'
                && ($payload['evidence_kind'] ?? null) === 'REPLAY_PLAN_SEALED'
                && ($payload['plan_id'] ?? null) === ($plan['plan_id'] ?? null)
                && ($payload['plan_sha256'] ?? null) === ($plan['plan_sha256'] ?? null)) {
                $planRegistration = $event;
                break;
            }
        }
        if ($planRegistration === null
            || !is_int($planRegistration['sequence'] ?? null)
            || $planRegistration['sequence'] <= $originalTerminalSequence) {
            return $this->failure('AL255_PLAN_REGISTRATION_NOT_AFTER_ORIGINAL');
        }

        foreach ($events as $eventValue) {
            $event = $this->toArray($eventValue) ?? [];
            if (($event['event_type'] ?? null) === 'RUN_STARTED'
                && is_int($event['sequence'] ?? null)
                && $event['sequence'] > $planRegistration['sequence']) {
                return $this->failure('AL255_REPLAY_ALREADY_STARTED', [
                    'event_id' => $event['event_id'] ?? null,
                    'sequence' => $event['sequence'],
                ]);
            }
        }

        $createdAt = $this->timestamp($plan['created_at'] ?? null);
        $originalEndedAt = $this->timestamp($record['ended_at'] ?? null);
        $registeredAt = $this->timestamp($planRegistration['occurred_at'] ?? null);
        if ($createdAt === null || $originalEndedAt === null || $registeredAt === null
            || $createdAt < $originalEndedAt || $registeredAt < $createdAt) {
            return $this->failure('AL255_PLAN_TEMPORAL_ORDER_INVALID');
        }

        $requiredInputs = $plan['required_inputs'] ?? null;
        if (!is_array($requiredInputs) || !array_is_list($requiredInputs) || $requiredInputs === []) {
            return $this->failure('AL255_REQUIRED_INPUTS_INVALID');
        }

        // Preserve the complete original-run artifact closure needed for a
        // later comparison: inputs, original outputs and execution logs.
        $sourceArtifactMap = [];
        foreach (['inputs', 'outputs', 'log_artifacts'] as $category) {
            foreach (($record[$category] ?? []) as $artifact) {
                if (!is_array($artifact) || !is_string($artifact['artifact_id'] ?? null)) {
                    return $this->failure('AL255_ORIGINAL_ARTIFACT_REFERENCE_INVALID', ['category' => $category]);
                }
                $id = $artifact['artifact_id'];
                if (isset($sourceArtifactMap[$id])) {
                    return $this->failure('AL255_ORIGINAL_ARTIFACT_ID_DUPLICATE', ['artifact_id' => $id]);
                }
                $sourceArtifactMap[$id] = $artifact;
            }
        }

        $sourceIds = array_keys($sourceArtifactMap);
        $providedIds = array_keys($artifactBytes);
        sort($sourceIds, SORT_STRING);
        sort($providedIds, SORT_STRING);
        if ($sourceIds !== $providedIds) {
            return $this->failure('AL255_SOURCE_ARTIFACT_CLOSURE_MISMATCH', [
                'expected_artifact_ids' => $sourceIds,
                'provided_artifact_ids' => $providedIds,
            ]);
        }

        $verifiedSourceArtifacts = [];
        foreach ($sourceIds as $id) {
            $artifact = $sourceArtifactMap[$id];
            $bytes = $artifactBytes[$id];
            if (!is_string($bytes)) {
                return $this->failure('AL255_SOURCE_ARTIFACT_BYTES_INVALID', ['artifact_id' => $id]);
            }
            $sha256 = hash('sha256', $bytes);
            $length = strlen($bytes);
            if (!hash_equals((string) ($artifact['sha256'] ?? ''), $sha256)
                || ($artifact['byte_length'] ?? null) !== $length) {
                return $this->failure('AL255_SOURCE_ARTIFACT_INTEGRITY_MISMATCH', ['artifact_id' => $id]);
            }
            $verifiedSourceArtifacts[] = [
                'artifact_id' => $id,
                'sha256' => $sha256,
                'byte_length' => $length,
                'role' => $artifact['role'] ?? null,
                'category' => $this->artifactCategory($record, $id),
            ];
        }

        $originalInputs = [];
        foreach (($record['inputs'] ?? []) as $input) {
            if (is_array($input) && is_string($input['artifact_id'] ?? null)) {
                $originalInputs[$input['artifact_id']] = $input;
            }
        }
        $requiredIds = [];
        $verifiedInputs = [];
        foreach ($requiredInputs as $required) {
            if (!is_array($required) || !is_string($required['artifact_id'] ?? null)) {
                return $this->failure('AL255_REQUIRED_INPUT_REFERENCE_INVALID');
            }
            $id = $required['artifact_id'];
            if (isset($requiredIds[$id]) || !isset($originalInputs[$id])) {
                return $this->failure('AL255_REQUIRED_INPUT_MISSING_FROM_ORIGINAL', ['artifact_id' => $id]);
            }
            $originalInput = $originalInputs[$id];
            if (!hash_equals((string) ($required['sha256'] ?? ''), (string) ($originalInput['sha256'] ?? ''))
                || ($required['byte_length'] ?? null) !== ($originalInput['byte_length'] ?? null)
                || ($required['role'] ?? null) !== ($originalInput['role'] ?? null)) {
                return $this->failure('AL255_REQUIRED_INPUT_PLAN_BINDING_MISMATCH', ['artifact_id' => $id]);
            }
            $requiredIds[$id] = true;
            $verifiedInputs[] = [
                'artifact_id' => $id,
                'sha256' => $originalInput['sha256'],
                'byte_length' => $originalInput['byte_length'],
                'role' => $originalInput['role'],
            ];
        }

        $workflowInputIds = [];
        foreach (($workflow['inputs'] ?? []) as $input) {
            if (is_array($input) && is_string($input['artifact_id'] ?? null)) {
                $workflowInputIds[$input['artifact_id']] = true;
            }
        }
        foreach (array_keys($requiredIds) as $id) {
            if (!isset($workflowInputIds[$id])) {
                return $this->failure('AL255_WORKFLOW_INPUT_NOT_DECLARED', ['artifact_id' => $id]);
            }
        }

        $request = [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'preparation_version' => self::VERSION,
            'request_id' => 'IRR-' . strtoupper(substr(hash('sha256', ($plan['plan_sha256'] ?? '') . '|' . ($record['record_sha256'] ?? '')), 0, 20)),
            'experiment_id' => $record['experiment_id'],
            'source' => [
                'al182_head_hash' => strtolower($headHash),
                'event_count' => $history['event_count'],
                'original_run_id' => $record['run_id'],
                'original_record_sha256' => $record['record_sha256'],
                'original_environment_id' => $manifest['environment_id'],
                'original_environment_manifest_sha256' => $manifestDigest,
            ],
            'replay_plan' => $plan,
            'original_record' => $record,
            'original_environment_manifest' => $manifest,
            'workflow' => $workflow,
            'source_artifacts' => $verifiedSourceArtifacts,
            'required_input_artifacts' => $verifiedInputs,
            'execution_constraints' => $constraints,
            'target_environment_requirements' => $plan['environment_requirements'],
            'human_approval_required' => true,
            'execution_authorized' => false,
            'workflow_executed' => false,
            'replay_attempted' => false,
        ];
        try {
            $request['request_sha256'] = hash('sha256', ReplayPlanValidator::canonicalJson($request));
        } catch (\Throwable $error) {
            return $this->failure('AL255_REQUEST_CANONICALIZATION_FAILED', [
                'exception_type' => get_class($error),
            ]);
        }

        return [
            'status' => 'AL255_REPLAY_REQUEST_READY',
            'request' => $request,
            'request_sha256' => $request['request_sha256'],
            'checks' => [
                'al182_history_valid' => true,
                'original_record_valid' => true,
                'original_manifest_valid' => true,
                'workflow_valid' => true,
                'replay_plan_valid' => true,
                'plan_registration_event_verified' => true,
                'plan_preregistered_after_original' => true,
                'replay_not_started' => true,
                'required_input_bytes_verified' => true,
                'original_source_artifact_closure_verified' => true,
            ],
            'claims' => [
                'replay_request_prepared' => true,
                'workflow_executed' => false,
                'replay_attempted' => false,
                'execution_authorized' => false,
                'physical_host_independence_verified' => false,
                'reproduction_established' => false,
                'scientific_validity_established' => false,
            ],
            'writes_performed' => false,
            'knowledge_promoted' => false,
        ];
    }

    /**
     * Rebuild the request from its source evidence and compare the complete
     * canonical object. No fields are accepted from the request as authority.
     */
    public function verifyRequest(array $request, array $bundle): array
    {
        $claimed = $request['request_sha256'] ?? null;
        if (!is_string($claimed) || preg_match('/^[a-f0-9]{64}$/', $claimed) !== 1) {
            return $this->failure('AL255_REQUEST_DIGEST_INVALID');
        }
        $withoutDigest = $request;
        unset($withoutDigest['request_sha256']);
        try {
            $actual = hash('sha256', ReplayPlanValidator::canonicalJson($withoutDigest));
        } catch (\Throwable $error) {
            return $this->failure('AL255_REQUEST_CANONICALIZATION_FAILED', [
                'exception_type' => get_class($error),
            ]);
        }
        if (!hash_equals($claimed, $actual)) {
            return $this->failure('AL255_REQUEST_DIGEST_MISMATCH');
        }
        $rebuilt = $this->prepare($bundle);
        try {
            $requestMatchesSource = ($rebuilt['status'] ?? null) === 'AL255_REPLAY_REQUEST_READY'
                && is_array($rebuilt['request'] ?? null)
                && ReplayPlanValidator::canonicalJson($rebuilt['request']) === ReplayPlanValidator::canonicalJson($request);
        } catch (\\Throwable $error) {
            return $this->failure('AL255_REQUEST_CANONICALIZATION_FAILED', [
                'exception_type' => get_class($error),
            ]);
        }
        if (!$requestMatchesSource) {
            return $this->failure('AL255_REQUEST_SOURCE_REBINDING_FAILED', [
                'preparation_status' => $rebuilt['status'] ?? null,
            ]);
        }
        return [
            'status' => 'AL255_REPLAY_REQUEST_VERIFIED',
            'request_sha256' => $actual,
            'workflow_executed' => false,
            'replay_attempted' => false,
            'execution_authorized' => false,
            'writes_performed' => false,
            'knowledge_promoted' => false,
        ];
    }

    private function artifactCategory(array $record, string $artifactId): string
    {
        foreach (['inputs', 'outputs', 'log_artifacts'] as $category) {
            foreach (($record[$category] ?? []) as $artifact) {
                if (is_array($artifact) && ($artifact['artifact_id'] ?? null) === $artifactId) {
                    return $category;
                }
            }
        }
        return 'UNKNOWN';
    }

    private function toArray(mixed $value): ?array
    {
        if (is_array($value)) {
            return $value;
        }
        if (is_object($value)) {
            return get_object_vars($value);
        }
        return null;
    }

    private function timestamp(mixed $value): ?\DateTimeImmutable
    {
        if (!is_string($value)) {
            return null;
        }
        try {
            return new \DateTimeImmutable($value);
        } catch (\Throwable) {
            return null;
        }
    }

    private function failure(string $status, array $details = []): array
    {
        return [
            'status' => $status,
            'details' => $details,
            'workflow_executed' => false,
            'replay_attempted' => false,
            'writes_performed' => false,
            'knowledge_promoted' => false,
        ];
    }
}
