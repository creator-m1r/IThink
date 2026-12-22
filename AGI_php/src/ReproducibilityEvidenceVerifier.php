<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.8 — joins independently validated evidence into one bounded
 * reproducibility assessment.
 *
 * The verifier checks structure, digest links, artifact bytes supplied by the
 * caller, AL-182 exported-history consistency and declared chronology. It
 * cannot authenticate the exporter, host, operator, physical execution, or
 * scientific validity. A valid hash chain is not proof against a privileged
 * party capable of replacing both the history and its checkpoint.
 */
final class ReproducibilityEvidenceVerifier
{
    public const VERSION = 'AL-186-PHP-0.1.0';

    /** @param array<string,mixed> $bundle
     *  @return array<string,mixed>
     */
    public function verify(array $bundle): array
    {
        $issues = [];
        $warnings = [];
        $checks = [];
        $required = [
            'original_record', 'replay_record',
            'original_manifest', 'replay_manifest',
            'workflow', 'replay_plan',
            'al182_events', 'al182_head_hash',
            'artifact_bytes',
        ];
        foreach ($required as $field) {
            if (!array_key_exists($field, $bundle)) {
                $issues[] = $this->issue('EVIDENCE_FIELD_MISSING', $field);
            }
        }
        if ($issues !== []) {
            return $this->report('INCOMPLETE', $issues, $warnings, $checks);
        }

        $original = $this->toArray($bundle['original_record']);
        $replay = $this->toArray($bundle['replay_record']);
        $originalManifest = $this->toArray($bundle['original_manifest']);
        $replayManifest = $this->toArray($bundle['replay_manifest']);
        $workflow = $this->toArray($bundle['workflow']);
        $plan = $this->toArray($bundle['replay_plan']);
        $artifactBytes = $bundle['artifact_bytes'];

        foreach ([
            'original_record' => $original,
            'replay_record' => $replay,
            'original_manifest' => $originalManifest,
            'replay_manifest' => $replayManifest,
            'workflow' => $workflow,
            'replay_plan' => $plan,
        ] as $field => $value) {
            if ($value === null) {
                $issues[] = $this->issue('EVIDENCE_OBJECT_INVALID', $field);
            }
        }
        if (!is_array($artifactBytes) || array_is_list($artifactBytes)) {
            $issues[] = $this->issue('ARTIFACT_BYTES_MAP_INVALID', 'artifact_bytes');
        }
        if (!is_array($bundle['al182_events']) || !array_is_list($bundle['al182_events'])) {
            $issues[] = $this->issue('AL182_EVENTS_INVALID', 'al182_events');
        }
        if ($issues !== []) {
            return $this->report('INCOMPLETE', $issues, $warnings, $checks);
        }

        $recordValidator = new ExecutionRecordValidator();
        $manifestValidator = new EnvironmentManifestValidator();
        $workflowValidator = new WorkflowDefinitionValidator();
        $planValidator = new ReplayPlanValidator();

        try {
            $originalValidation = $recordValidator->validate($original);
            $replayValidation = $recordValidator->validate($replay);
            $originalManifestValidation = $manifestValidator->validate($originalManifest);
            $replayManifestValidation = $manifestValidator->validate($replayManifest);
            $workflowValidation = $workflowValidator->validate($workflow);
            $planValidation = $planValidator->validate($plan);
        } catch (\Throwable $error) {
            $issues[] = $this->issue('EVIDENCE_VALIDATOR_EXCEPTION', 'evidence_objects', [
                'exception_type' => get_class($error),
            ]);
            return $this->report('INCOMPLETE', $issues, $warnings, $checks);
        }

        $checks['original_record_valid'] = $originalValidation['status'] === 'AL186_EXECUTION_RECORD_VALID';
        $checks['replay_record_valid'] = $replayValidation['status'] === 'AL186_EXECUTION_RECORD_VALID';
        $checks['original_manifest_valid'] = $originalManifestValidation['status'] === 'AL186_ENVIRONMENT_MANIFEST_VALID';
        $checks['replay_manifest_valid'] = $replayManifestValidation['status'] === 'AL186_ENVIRONMENT_MANIFEST_VALID';
        $checks['workflow_valid'] = $workflowValidation['status'] === 'AL186_WORKFLOW_DEFINITION_VALID';
        $checks['replay_plan_valid'] = $planValidation['status'] === 'AL186_REPLAY_PLAN_VALID';

        foreach ([
            'ORIGINAL_RECORD_INVALID' => $originalValidation,
            'REPLAY_RECORD_INVALID' => $replayValidation,
            'ORIGINAL_MANIFEST_INVALID' => $originalManifestValidation,
            'REPLAY_MANIFEST_INVALID' => $replayManifestValidation,
            'WORKFLOW_INVALID' => $workflowValidation,
            'REPLAY_PLAN_INVALID' => $planValidation,
        ] as $code => $validation) {
            if ($validation['issue_count'] > 0) {
                $issues[] = $this->issue($code, null, ['issue_count' => $validation['issue_count'], 'issues' => $validation['issues']]);
            }
        }

        $this->checkRecordLinks($original, $replay, $originalManifest, $replayManifest, $workflow, $plan, $issues, $checks);
        $this->checkWorkflowDigest($workflow, $issues, $checks);
        $this->checkManifestDigests($original, $replay, $originalManifest, $replayManifest, $issues, $checks);
        $artifactReport = $this->verifyArtifactBytes($original, $replay, $plan, $artifactBytes, $issues);
        $checks['artifact_bytes_verified'] = $artifactReport['status'] === 'VERIFIED';

        $history = ExperimentEventLedger::verifyExportedHistory(
            $bundle['al182_events'],
            is_string($bundle['al182_head_hash']) ? $bundle['al182_head_hash'] : '',
            is_string($original['experiment_id'] ?? null) ? $original['experiment_id'] : null
        );
        $checks['al182_history_valid'] = $history['status'] === 'AL182_EXPORTED_HISTORY_VERIFIED';
        if (!$checks['al182_history_valid']) {
            $issues[] = $this->issue('AL182_HISTORY_INVALID', 'al182_events', ['errors' => $history['errors'] ?? []]);
        }

        $eventIndex = $this->indexEvents($bundle['al182_events']);
        $eventChecks = $this->verifyEventReferences($original, $replay, $plan, $eventIndex, $issues);
        $checks = array_merge($checks, $eventChecks);
        $chronology = $this->verifyChronology($original, $replay, $plan, $eventIndex, $issues);
        $checks = array_merge($checks, $chronology);

        $independence = (new EnvironmentIndependenceAssessor())->assess(
            $originalManifest,
            $replayManifest,
            ['requirements' => $plan['environment_requirements'] ?? []]
        );
        $checks['environment_assessment_available'] = $independence['status'] === 'AL186_INDEPENDENCE_ASSESSED';
        $environmentRequirementStatus = $independence['requirements']['status'] ?? 'NOT_EVALUATED';
        $checks['environment_requirements_satisfied'] = $environmentRequirementStatus === 'OBSERVATION_CRITERIA_MATCHED';
        if (!$checks['environment_assessment_available']) {
            $warnings[] = $this->issue('ENVIRONMENT_INDEPENDENCE_ASSESSMENT_INCOMPLETE', 'environment');
        }
        if (!$checks['environment_requirements_satisfied']) {
            $warnings[] = $this->issue('ENVIRONMENT_REQUIREMENTS_NOT_MET', 'replay_plan.environment_requirements', [
                'status' => $environmentRequirementStatus,
                'items' => $independence['requirements']['items'] ?? [],
            ]);
        }

        $comparison = $this->compareRequiredMatches($original, $replay, $plan, $artifactBytes, $issues);
        $checks['required_matches_passed'] = $comparison['status'] === 'ALL_MATCHED';

        $acceptance = (new AcceptanceCriteriaEvaluator())->evaluate($plan, $original, $replay, $artifactBytes);
        $checks['acceptance_criteria_evaluated'] = in_array($acceptance['status'], ['ALL_PASSED', 'HAS_FAILURES'], true);
        $checks['acceptance_criteria_passed'] = $acceptance['status'] === 'ALL_PASSED';
        if ($acceptance['status'] !== 'ALL_PASSED') {
            $warnings[] = $this->issue('ACCEPTANCE_CRITERIA_NOT_PASSED', 'replay_plan.acceptance_criteria', [
                'status' => $acceptance['status'],
                'failed_count' => $acceptance['failed_count'] ?? 0,
                'indeterminate_count' => $acceptance['indeterminate_count'] ?? 0,
                'not_evaluated_count' => $acceptance['not_evaluated_count'] ?? 0,
            ]);
        }

        $structuralChecks = [
            'original_record_valid',
            'replay_record_valid',
            'original_manifest_valid',
            'replay_manifest_valid',
            'workflow_valid',
            'workflow_definition_digest_valid',
            'replay_plan_valid',
            'record_links_valid',
            'manifest_digests_valid',
            'artifact_bytes_verified',
            'al182_history_valid',
            'plan_event_references_valid',
            'record_event_references_valid',
            'original_record_head_matches_event_refs',
            'replay_record_head_matches_event_refs',
            'plan_preregistered_before_replay',
            'plan_created_after_original',
        ];
        $allStructural = $issues === [];
        foreach ($structuralChecks as $name) {
            $allStructural = $allStructural && (($checks[$name] ?? false) === true);
        }
        $acceptanceDeterminatelyEvaluated = in_array($acceptance['status'], ['ALL_PASSED', 'HAS_FAILURES'], true);
        $environmentRequirementsEvaluated = in_array($environmentRequirementStatus, ['OBSERVATION_CRITERIA_MATCHED', 'NOT_MATCHED'], true);
        $reproduced = $allStructural
            && $comparison['status'] === 'ALL_MATCHED'
            && $acceptance['status'] === 'ALL_PASSED'
            && $checks['environment_requirements_satisfied'];
        $evidenceComplete = $allStructural
            && $comparison['status'] === 'ALL_MATCHED'
            && $acceptanceDeterminatelyEvaluated
            && $environmentRequirementsEvaluated;

        return [
            'schema_id' => 'ithink.reproducibility-evidence-report',
            'schema_version' => '1.0.0',
            'verifier_version' => self::VERSION,
            'status' => $evidenceComplete ? 'REPRODUCIBILITY_EVIDENCE_COMPLETE' : ($issues === [] ? 'REPRODUCIBILITY_EVIDENCE_INCOMPLETE' : 'REPRODUCIBILITY_EVIDENCE_INVALID'),
            'assessment' => $reproduced
                ? 'REPRODUCED_WITHIN_DECLARED_REQUIRED_MATCHES'
                : ($acceptance['status'] === 'HAS_FAILURES'
                    ? 'ACCEPTANCE_CRITERIA_FAILED'
                    : ($environmentRequirementStatus === 'NOT_MATCHED' ? 'ENVIRONMENT_REQUIREMENTS_NOT_MET' : 'NOT_ESTABLISHED')),
            'issue_count' => count($issues),
            'issues' => $issues,
            'warnings' => $warnings,
            'checks' => $checks,
            'artifact_verification' => $artifactReport,
            'event_history' => [
                'status' => $history['status'] ?? 'NOT_VERIFIED',
                'event_count' => $history['event_count'] ?? 0,
                'head_hash' => $history['head_hash'] ?? null,
                'plan_registration_event_id' => $chronology['plan_registration_event_id'] ?? null,
            ],
            'environment_independence' => $independence,
            'required_match_comparisons' => $comparison,
            'acceptance_criteria' => $acceptance,
            'claims' => [
                'record_and_manifest_links_verified' => ($checks['record_links_valid'] ?? false) && ($checks['manifest_digests_valid'] ?? false) && ($checks['workflow_definition_digest_valid'] ?? false),
                'supplied_artifact_bytes_verified' => $checks['artifact_bytes_verified'],
                'al182_exported_chain_consistency_verified' => $checks['al182_history_valid'],
                'plan_precedes_replay_in_declared_event_history' => $checks['plan_preregistered_before_replay'],
                'independent_physical_host_authenticated' => false,
                'event_exporter_authenticated' => false,
                'execution_authenticity_verified' => false,
                'scientific_validity_verified' => false,
                'universal_reproducibility_proven' => false,
                'reproduction_established' => $reproduced,
            ],
            'limitations' => [
                'AL-182 verification proves consistency of the supplied exported chain against its supplied head hash, not authenticity or completeness of the export.',
                'The verifier does not authenticate physical machines, operators, capture tools, clocks, or the fact that a process actually ran.',
                'Artifact byte verification covers only bytes explicitly supplied in artifact_bytes; absent artifacts remain unverifiable.',
                'Acceptance criteria are evaluated against supplied artifact bytes using the sealed plan and digest-pinned comparator profiles; this does not establish that the criteria, measurements or uncertainty model are scientifically justified.',
                'Environment independence is reported separately and is not inferred from different environment IDs.',
                'A reproduced verdict is limited to the exact run pair, declared inputs, workflow revision and required-match set.',
            ],
        ];
    }

    private function checkRecordLinks(array $original, array $replay, array $leftManifest, array $rightManifest, array $workflow, array $plan, array &$issues, array &$checks): void
    {
        $valid = true;
        $pairs = [
            [($original['run_role'] ?? null) === 'ORIGINAL', 'ORIGINAL_RUN_ROLE_INVALID'],
            [($replay['run_role'] ?? null) === 'REPLAY', 'REPLAY_RUN_ROLE_INVALID'],
            [($replay['parent_run_id'] ?? null) === ($original['run_id'] ?? null), 'REPLAY_PARENT_MISMATCH'],
            [($original['experiment_id'] ?? null) === ($replay['experiment_id'] ?? null), 'EXPERIMENT_ID_MISMATCH'],
            [($original['experiment_id'] ?? null) === ($plan['experiment_id'] ?? null), 'PLAN_EXPERIMENT_MISMATCH'],
            [($original['run_id'] ?? null) === ($plan['target_original_run_id'] ?? null), 'PLAN_ORIGINAL_RUN_MISMATCH'],
            [($original['record_sha256'] ?? null) === ($plan['target_original_record_sha256'] ?? null), 'PLAN_ORIGINAL_RECORD_DIGEST_MISMATCH'],
            [($original['workflow_id'] ?? null) === ($workflow['workflow_id'] ?? null), 'ORIGINAL_WORKFLOW_ID_MISMATCH'],
            [($replay['workflow_id'] ?? null) === ($workflow['workflow_id'] ?? null), 'REPLAY_WORKFLOW_ID_MISMATCH'],
            [(string) ($original['workflow_revision'] ?? '') === (string) ($workflow['revision'] ?? ''), 'ORIGINAL_WORKFLOW_REVISION_MISMATCH'],
            [(string) ($replay['workflow_revision'] ?? '') === (string) ($workflow['revision'] ?? ''), 'REPLAY_WORKFLOW_REVISION_MISMATCH'],
            [($original['workflow_sha256'] ?? null) === ($workflow['definition_sha256'] ?? null), 'ORIGINAL_WORKFLOW_DIGEST_MISMATCH'],
            [($replay['workflow_sha256'] ?? null) === ($workflow['definition_sha256'] ?? null), 'REPLAY_WORKFLOW_DIGEST_MISMATCH'],
            [($plan['workflow_id'] ?? null) === ($workflow['workflow_id'] ?? null), 'PLAN_WORKFLOW_ID_MISMATCH'],
            [(string) ($plan['workflow_revision'] ?? '') === (string) ($workflow['revision'] ?? ''), 'PLAN_WORKFLOW_REVISION_MISMATCH'],
            [($plan['workflow_sha256'] ?? null) === ($workflow['definition_sha256'] ?? null), 'PLAN_WORKFLOW_DIGEST_MISMATCH'],
            [($original['environment_id'] ?? null) === ($leftManifest['environment_id'] ?? null), 'ORIGINAL_ENVIRONMENT_ID_MISMATCH'],
            [($replay['environment_id'] ?? null) === ($rightManifest['environment_id'] ?? null), 'REPLAY_ENVIRONMENT_ID_MISMATCH'],
        ];
        foreach ($pairs as [$condition, $code]) {
            if (!$condition) {
                $valid = false;
                $issues[] = $this->issue($code, 'cross_references');
            }
        }
        $checks['record_links_valid'] = $valid;
    }

    private function checkWorkflowDigest(array $workflow, array &$issues, array &$checks): void
    {
        $claimed = $workflow['definition_sha256'] ?? null;
        $copy = $workflow;
        unset($copy['definition_sha256']);
        try {
            $actual = hash('sha256', ReplayPlanValidator::canonicalJson($copy));
        } catch (\Throwable) {
            $issues[] = $this->issue('WORKFLOW_CANONICALIZATION_FAILED', 'workflow');
            $checks['workflow_definition_digest_valid'] = false;
            return;
        }
        $valid = is_string($claimed) && hash_equals($claimed, $actual);
        if (!$valid) {
            $issues[] = $this->issue('WORKFLOW_DEFINITION_DIGEST_MISMATCH', 'workflow.definition_sha256', [
                'calculated_sha256' => $actual,
            ]);
        }
        $checks['workflow_definition_digest_valid'] = $valid;
    }

    private function checkManifestDigests(array $original, array $replay, array $leftManifest, array $rightManifest, array &$issues, array &$checks): void
    {
        try {
            $leftDigest = hash('sha256', ReplayPlanValidator::canonicalJson($leftManifest));
            $rightDigest = hash('sha256', ReplayPlanValidator::canonicalJson($rightManifest));
        } catch (\Throwable) {
            $issues[] = $this->issue('MANIFEST_CANONICALIZATION_FAILED', 'manifests');
            $checks['manifest_digests_valid'] = false;
            return;
        }
        $valid = hash_equals((string) ($original['environment_manifest_sha256'] ?? ''), $leftDigest)
            && hash_equals((string) ($replay['environment_manifest_sha256'] ?? ''), $rightDigest);
        if (!$valid) {
            $issues[] = $this->issue('MANIFEST_DIGEST_LINK_MISMATCH', 'manifests', [
                'original_calculated_sha256' => $leftDigest,
                'replay_calculated_sha256' => $rightDigest,
            ]);
        }
        $checks['manifest_digests_valid'] = $valid;
    }

    private function verifyArtifactBytes(array $original, array $replay, array $plan, array $bytesById, array &$issues): array
    {
        $artifactIssues = [];
        $refs = [];
        foreach (['inputs', 'outputs', 'log_artifacts'] as $field) {
            foreach ([$original, $replay] as $record) {
                $recordRefs = is_array($record[$field] ?? null) ? $record[$field] : [];
                foreach ($recordRefs as $ref) {
                    if (is_array($ref) && is_string($ref['artifact_id'] ?? null)) {
                        $id = $ref['artifact_id'];
                        if (isset($refs[$id]) && ($refs[$id]['sha256'] ?? null) !== ($ref['sha256'] ?? null)) {
                            $artifactIssues[] = $this->issue('ARTIFACT_ID_CONTENT_CONFLICT', $id);
                        }
                        $refs[$id] = $ref;
                    }
                }
            }
        }
        $planInputs = is_array($plan['required_inputs'] ?? null) ? $plan['required_inputs'] : [];
        $plannedInputIds = [];
        foreach ($planInputs as $plannedInput) {
            if (is_array($plannedInput) && is_string($plannedInput['artifact_id'] ?? null)) {
                $plannedInputIds[$plannedInput['artifact_id']] = true;
            }
        }
        foreach (['original' => $original, 'replay' => $replay] as $runLabel => $record) {
            $runInputs = is_array($record['inputs'] ?? null) ? $record['inputs'] : [];
            foreach ($runInputs as $runInput) {
                if (is_array($runInput) && is_string($runInput['artifact_id'] ?? null)
                    && !isset($plannedInputIds[$runInput['artifact_id']])) {
                    $artifactIssues[] = $this->issue('UNPLANNED_INPUT_ARTIFACT', $runInput['artifact_id'], ['run' => $runLabel]);
                }
            }
        }
        foreach ($planInputs as $ref) {
            if (is_array($ref) && is_string($ref['artifact_id'] ?? null)) {
                $id = $ref['artifact_id'];
                foreach (['original' => $original, 'replay' => $replay] as $runLabel => $record) {
                    $present = false;
                    $runInputs = is_array($record['inputs'] ?? null) ? $record['inputs'] : [];
                    foreach ($runInputs as $runInput) {
                        if (is_array($runInput) && ($runInput['artifact_id'] ?? null) === $id
                            && ($runInput['sha256'] ?? null) === ($ref['sha256'] ?? null)
                            && ($runInput['byte_length'] ?? null) === ($ref['byte_length'] ?? null)) {
                            $present = true;
                            break;
                        }
                    }
                    if (!$present) {
                        $artifactIssues[] = $this->issue('PLAN_REQUIRED_INPUT_NOT_USED_BY_BOTH_RUNS', $id, ['run' => $runLabel]);
                    }
                }
                if (isset($refs[$id]) && (($refs[$id]['sha256'] ?? null) !== ($ref['sha256'] ?? null)
                    || ($refs[$id]['byte_length'] ?? null) !== ($ref['byte_length'] ?? null))) {
                    $artifactIssues[] = $this->issue('PLAN_INPUT_DIGEST_CONFLICT', $id);
                }
                $refs[$id] = $ref;
            }
        }
        $reports = [];
        foreach ($refs as $id => $ref) {
            if (!array_key_exists($id, $bytesById) || !is_string($bytesById[$id])) {
                $reports[] = ['artifact_id' => $id, 'status' => 'BYTES_NOT_SUPPLIED'];
                $artifactIssues[] = $this->issue('ARTIFACT_BYTES_NOT_SUPPLIED', $id);
                continue;
            }
            $bytes = $bytesById[$id];
            $actualHash = hash('sha256', $bytes);
            $actualLength = strlen($bytes);
            $expectedHash = $ref['sha256'] ?? null;
            $expectedLength = $ref['byte_length'] ?? null;
            $matches = is_string($expectedHash) && hash_equals($expectedHash, $actualHash)
                && is_int($expectedLength) && $expectedLength === $actualLength;
            $reports[] = [
                'artifact_id' => $id,
                'status' => $matches ? 'VERIFIED' : 'MISMATCH',
                'expected_sha256' => $expectedHash,
                'actual_sha256' => $actualHash,
                'expected_byte_length' => $expectedLength,
                'actual_byte_length' => $actualLength,
            ];
            if (!$matches) {
                $artifactIssues[] = $this->issue('ARTIFACT_BYTE_INTEGRITY_MISMATCH', $id);
            }
        }
        foreach ($artifactIssues as $artifactIssue) {
            $issues[] = $artifactIssue;
        }
        return [
            'status' => $artifactIssues === [] && $reports !== [] ? 'VERIFIED' : 'INCOMPLETE_OR_INVALID',
            'artifact_count' => count($reports),
            'verified_count' => count(array_filter($reports, static fn(array $item): bool => $item['status'] === 'VERIFIED')),
            'reports' => $reports,
        ];
    }

    private function verifyEventReferences(array $original, array $replay, array $plan, array $eventIndex, array &$issues): array
    {
        $planValid = $this->allEventRefsExist($plan['event_refs'] ?? [], $eventIndex);
        $recordValid = $this->allEventRefsExist($original['event_refs'] ?? [], $eventIndex)
            && $this->allEventRefsExist($replay['event_refs'] ?? [], $eventIndex);
        $originalHeadValid = $this->recordHeadMatchesReferences($original, $eventIndex);
        $replayHeadValid = $this->recordHeadMatchesReferences($replay, $eventIndex);
        if (!$planValid) {
            $issues[] = $this->issue('PLAN_EVENT_REFERENCE_NOT_IN_HISTORY', 'replay_plan.event_refs');
        }
        if (!$recordValid) {
            $issues[] = $this->issue('RECORD_EVENT_REFERENCE_NOT_IN_HISTORY', 'execution_records.event_refs');
        }
        if (!$originalHeadValid) {
            $issues[] = $this->issue('ORIGINAL_RECORD_HEAD_HASH_MISMATCH', 'original_record.al182_head_hash');
        }
        if (!$replayHeadValid) {
            $issues[] = $this->issue('REPLAY_RECORD_HEAD_HASH_MISMATCH', 'replay_record.al182_head_hash');
        }
        return [
            'plan_event_references_valid' => $planValid,
            'record_event_references_valid' => $recordValid,
            'original_record_head_matches_event_refs' => $originalHeadValid,
            'replay_record_head_matches_event_refs' => $replayHeadValid,
        ];
    }

    private function verifyChronology(array $original, array $replay, array $plan, array $eventIndex, array &$issues): array
    {
        $registrations = [];
        foreach ($eventIndex as $event) {
            $payload = $this->toArray($event['payload'] ?? null) ?? [];
            if (($payload['evidence_kind'] ?? null) === 'REPLAY_PLAN_SEALED'
                && ($payload['plan_id'] ?? null) === ($plan['plan_id'] ?? null)
                && ($payload['plan_sha256'] ?? null) === ($plan['plan_sha256'] ?? null)) {
                $registrations[] = $event;
            }
        }
        if (count($registrations) !== 1) {
            $issues[] = $this->issue('PLAN_REGISTRATION_EVENT_MISSING_OR_AMBIGUOUS', 'al182_events');
            return ['plan_preregistered_before_replay' => false, 'plan_created_after_original' => false, 'plan_registration_event_id' => null];
        }
        $event = $registrations[0];
        $planTime = $this->timestamp($event['occurred_at'] ?? null);
        $declaredPlanTime = $this->timestamp($plan['created_at'] ?? null);
        $originalEnd = $this->timestamp($original['ended_at'] ?? null);
        $replayStart = $this->timestamp($replay['started_at'] ?? null);
        $afterOriginal = $planTime !== null && $originalEnd !== null && $planTime >= $originalEnd
            && $declaredPlanTime !== null && $declaredPlanTime >= $originalEnd
            && $declaredPlanTime <= $planTime;
        $beforeReplay = $planTime !== null && $replayStart !== null && $planTime <= $replayStart;
        if (!$afterOriginal) {
            $issues[] = $this->issue('PLAN_REGISTRATION_NOT_AFTER_ORIGINAL_OR_CREATED_AT_MISMATCH', 'al182_events');
        }
        if (!$beforeReplay) {
            $issues[] = $this->issue('PLAN_NOT_PREREGISTERED_BEFORE_REPLAY', 'al182_events');
        }
        return [
            'plan_preregistered_before_replay' => $beforeReplay,
            'plan_created_after_original' => $afterOriginal,
            'plan_registration_event_id' => $event['event_id'] ?? null,
        ];
    }

    private function compareRequiredMatches(array $original, array $replay, array $plan, array $bytesById, array &$issues): array
    {
        $profiles = [];
        $profileList = is_array($plan['comparator_profiles'] ?? null) ? $plan['comparator_profiles'] : [];
        foreach ($profileList as $profile) {
            if (is_array($profile) && is_string($profile['comparator_id'] ?? null)) {
                $profiles[$profile['comparator_id']] = $profile;
            }
        }
        $reports = [];
        $criteria = is_array($plan['required_matches'] ?? null) ? $plan['required_matches'] : [];
        foreach ($criteria as $index => $criterion) {
            if (!is_array($criterion)) {
                continue;
            }
            $criterionId = $criterion['criterion_id'] ?? ('criterion-' . $index);
            $leftPath = $criterion['original_path'] ?? $criterion['subject_path'] ?? null;
            $rightPath = $criterion['replay_path'] ?? $criterion['subject_path'] ?? null;
            $left = $this->resolvePointer($original, $leftPath);
            $right = $this->resolvePointer($replay, $rightPath);
            if (!$left['found'] || !$right['found']) {
                $reports[] = ['criterion_id' => $criterionId, 'status' => 'PATH_NOT_FOUND'];
                $issues[] = $this->issue('REQUIRED_MATCH_PATH_NOT_FOUND', (string) $criterionId);
                continue;
            }
            $leftValue = $this->comparisonValue($left['value'], $bytesById);
            $rightValue = $this->comparisonValue($right['value'], $bytesById);
            $result = $this->evaluateRequiredMatch($criterion, $leftValue, $rightValue, $profiles);
            $reports[] = [
                'criterion_id' => $criterionId,
                'status' => $result['status'],
                'comparator_id' => $result['comparator_id'] ?? null,
                'profile_sha256' => $result['profile_sha256'] ?? null,
                'comparison' => $result['comparison'] ?? [],
                'issues' => $result['issues'] ?? [],
            ];
            if ($result['status'] !== 'MATCH') {
                $issues[] = $this->issue('REQUIRED_MATCH_NOT_SATISFIED', (string) $criterionId, ['status' => $result['status']]);
            }
        }
        $allMatched = $reports !== [];
        foreach ($reports as $report) {
            $allMatched = $allMatched && $report['status'] === 'MATCH';
        }
        return [
            'status' => $allMatched ? 'ALL_MATCHED' : 'NOT_ALL_MATCHED',
            'criterion_count' => count($reports),
            'matched_count' => count(array_filter($reports, static fn(array $item): bool => $item['status'] === 'MATCH')),
            'reports' => $reports,
        ];
    }

    private function evaluateRequiredMatch(array $criterion, mixed $left, mixed $right, array $profiles): array
    {
        $comparator = $criterion['comparator'] ?? null;
        $expected = $criterion['expected_value'] ?? null;
        if ($comparator === 'EXACT_VALUE') {
            try {
                $leftCanonical = ReplayPlanValidator::canonicalJson($left);
                $rightCanonical = ReplayPlanValidator::canonicalJson($right);
                $expectedCanonical = ReplayPlanValidator::canonicalJson($expected);
            } catch (\Throwable) {
                return ['status' => 'INVALID_INPUT', 'issues' => [['code' => 'VALUE_CANONICALIZATION_FAILED']]];
            }
            $match = hash_equals(hash('sha256', $leftCanonical), hash('sha256', $rightCanonical))
                && hash_equals(hash('sha256', $leftCanonical), hash('sha256', $expectedCanonical));
            return ['status' => $match ? 'MATCH' : 'MISMATCH', 'comparison' => ['basis' => 'CANONICAL_VALUE_AND_EXPECTED_VALUE']];
        }
        if ($comparator === 'BYTE_LENGTH') {
            $leftLength = is_string($left) ? strlen($left) : null;
            $rightLength = is_string($right) ? strlen($right) : null;
            $match = $leftLength !== null && $rightLength !== null
                && $leftLength === $rightLength && $leftLength === $expected;
            return ['status' => $match ? 'MATCH' : 'MISMATCH', 'comparison' => [
                'left_byte_length' => $leftLength,
                'right_byte_length' => $rightLength,
                'expected_byte_length' => $expected,
            ]];
        }
        if (!in_array($comparator, ['SHA256', 'EXACT_BYTES'], true)
            || !is_string($left) || !is_string($right)) {
            return ['status' => 'INVALID_INPUT', 'issues' => [['code' => 'COMPARATOR_REQUIRES_SUPPLIED_BYTE_STRINGS']]];
        }
        $leftDigest = hash('sha256', $left);
        $rightDigest = hash('sha256', $right);
        $digestMatch = is_string($expected)
            && hash_equals($expected, $leftDigest)
            && hash_equals($expected, $rightDigest);
        if ($comparator === 'SHA256') {
            $profile = $this->findProfileForCriterion($criterion, $profiles);
            if ($profile === null || ($profile['algorithm'] ?? null) !== 'SHA256') {
                return ['status' => 'COMPARATOR_PROFILE_NOT_FOUND', 'issues' => [['code' => 'SHA256_PROFILE_MISSING']]];
            }
            return [
                'status' => $digestMatch ? 'MATCH' : 'MISMATCH',
                'comparator_id' => $profile['comparator_id'] ?? null,
                'profile_sha256' => $profile['sha256'] ?? null,
                'comparison' => [
                    'left_sha256' => $leftDigest,
                    'right_sha256' => $rightDigest,
                    'expected_sha256' => $expected,
                    'basis' => 'BOTH_RUNS_MATCH_PREDECLARED_DIGEST',
                ],
            ];
        }
        $profile = $this->findProfileForCriterion($criterion, $profiles);
        if ($profile === null) {
            return ['status' => 'COMPARATOR_PROFILE_NOT_FOUND', 'issues' => [['code' => 'EXACT_BYTES_PROFILE_MISSING']]];
        }
        $result = (new ReproductionComparator())->compare($profile, $left, $right);
        $status = $result['status'] === 'MATCH' && $digestMatch ? 'MATCH' : $result['status'] === 'MATCH' ? 'MISMATCH' : $result['status'];
        return [
            'status' => $status,
            'comparator_id' => $profile['comparator_id'] ?? null,
            'profile_sha256' => $profile['sha256'] ?? null,
            'comparison' => array_merge($result['comparison'] ?? [], [
                'left_sha256' => $leftDigest,
                'right_sha256' => $rightDigest,
                'expected_sha256' => $expected,
                'expected_digest_match' => $digestMatch,
            ]),
            'issues' => $result['issues'] ?? [],
        ];
    }

    private function findProfileForCriterion(array $criterion, array $profiles): ?array
    {
        $id = $criterion['comparator_profile_id'] ?? $criterion['comparator_id'] ?? null;
        if (is_string($id) && isset($profiles[$id])) {
            return $profiles[$id];
        }
        $algorithm = $criterion['comparator'] ?? null;
        $matches = [];
        foreach ($profiles as $profile) {
            if (($profile['algorithm'] ?? null) === $algorithm) {
                $matches[] = $profile;
            }
        }
        return count($matches) === 1 ? $matches[0] : null;
    }

    private function comparisonValue(mixed $value, array $bytesById): mixed
    {
        $array = $this->toArray($value);
        if ($array !== null && is_string($array['artifact_id'] ?? null)) {
            return $bytesById[$array['artifact_id']] ?? null;
        }
        return $value;
    }

    private function resolvePointer(array $document, mixed $pointer): array
    {
        if (!is_string($pointer) || $pointer === '' || $pointer[0] !== '/') {
            return ['found' => false, 'value' => null];
        }
        $current = $document;
        foreach (explode('/', substr($pointer, 1)) as $segment) {
            $segment = str_replace(['~1', '~0'], ['/', '~'], $segment);
            if (is_array($current) && array_key_exists($segment, $current)) {
                $current = $current[$segment];
            } elseif (is_array($current) && ctype_digit($segment) && array_is_list($current) && array_key_exists((int) $segment, $current)) {
                $current = $current[(int) $segment];
            } elseif (is_object($current) && property_exists($current, $segment)) {
                $current = $current->{$segment};
            } else {
                return ['found' => false, 'value' => null];
            }
        }
        return ['found' => true, 'value' => $current];
    }

    private function allEventRefsExist(mixed $refs, array $eventIndex): bool
    {
        if (!is_array($refs) || !array_is_list($refs) || $refs === []) {
            return false;
        }
        foreach ($refs as $ref) {
            if (!is_array($ref) || !is_string($ref['event_id'] ?? null)
                || !isset($eventIndex[$ref['event_id']])
                || !hash_equals((string) ($eventIndex[$ref['event_id']]['event_hash'] ?? ''), (string) ($ref['event_hash'] ?? ''))) {
                return false;
            }
        }
        return true;
    }

    private function recordHeadMatchesReferences(array $record, array $eventIndex): bool
    {
        $refs = $record['event_refs'] ?? null;
        if (!is_array($refs) || !array_is_list($refs) || $refs === []) {
            return false;
        }
        $last = $refs[array_key_last($refs)];
        if (!is_array($last) || !is_string($last['event_id'] ?? null)
            || !isset($eventIndex[$last['event_id']])) {
            return false;
        }
        $event = $eventIndex[$last['event_id']];
        $head = $record['al182_head_hash'] ?? null;
        if (!is_string($head) || !is_string($event['event_hash'] ?? null)
            || !hash_equals($head, $event['event_hash'])) {
            return false;
        }
        $payload = $this->toArray($event['payload'] ?? null) ?? [];
        $runId = $record['run_id'] ?? null;
        $hasStart = false;
        $startSequence = null;
        foreach ($refs as $ref) {
            if (!is_array($ref) || !is_string($ref['event_id'] ?? null)
                || !isset($eventIndex[$ref['event_id']])) {
                continue;
            }
            $candidate = $eventIndex[$ref['event_id']];
            $candidatePayload = $this->toArray($candidate['payload'] ?? null) ?? [];
            if (($candidatePayload['run_id'] ?? null) === $runId
                && ($candidate['event_type'] ?? null) === 'RUN_STARTED') {
                $hasStart = true;
                $startSequence = $candidate['sequence'] ?? null;
            }
        }
        $terminalSequence = $event['sequence'] ?? null;
        return $hasStart && is_int($startSequence) && is_int($terminalSequence)
            && $startSequence < $terminalSequence
            && ($payload['run_id'] ?? null) === $runId
            && in_array($event['event_type'] ?? null, ['RUN_COMPLETED', 'RUN_ABORTED'], true);
    }

    private function indexEvents(array $events): array
    {
        $index = [];
        foreach ($events as $eventValue) {
            $event = $this->toArray($eventValue);
            if ($event !== null && is_string($event['event_id'] ?? null)) {
                $index[$event['event_id']] = $event;
            }
        }
        return $index;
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

    private function issue(string $code, ?string $path = null, array $details = []): array
    {
        return ['code' => $code, 'path' => $path, 'details' => $details];
    }

    private function report(string $status, array $issues, array $warnings, array $checks): array
    {
        return [
            'schema_id' => 'ithink.reproducibility-evidence-report',
            'schema_version' => '1.0.0',
            'verifier_version' => self::VERSION,
            'status' => $status === 'INCOMPLETE' ? 'REPRODUCIBILITY_EVIDENCE_INCOMPLETE' : 'REPRODUCIBILITY_EVIDENCE_INVALID',
            'assessment' => 'NOT_ESTABLISHED',
            'issue_count' => count($issues),
            'issues' => $issues,
            'warnings' => $warnings,
            'checks' => $checks,
            'claims' => [
                'record_and_manifest_links_verified' => false,
                'supplied_artifact_bytes_verified' => false,
                'al182_exported_chain_consistency_verified' => false,
                'plan_precedes_replay_in_declared_event_history' => false,
                'independent_physical_host_authenticated' => false,
                'event_exporter_authenticated' => false,
                'execution_authenticity_verified' => false,
                'scientific_validity_verified' => false,
                'universal_reproducibility_proven' => false,
                'reproduction_established' => false,
            ],
        ];
    }
}
