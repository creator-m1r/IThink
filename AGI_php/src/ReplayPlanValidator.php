<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186 — validates a preregistered, immutable replay plan.
 *
 * The plan defines comparison rules before replay. Validation checks its
 * structure, self-digest and explicit criteria; it does not prove when the
 * plan was created, authenticate its author, or prove that a later execution
 * complied with it. Those claims require a trusted event/evidence verifier.
 */
final class ReplayPlanValidator
{
    public const VERSION = 'AL-186-PHP-0.1.0';

    private const MATCH_COMPARATORS = ['EXACT_VALUE', 'SHA256', 'BYTE_LENGTH', 'EXACT_BYTES'];
    private const ENVIRONMENT_ASSESSMENTS = ['INDEPENDENT', 'SHARED', 'PARTIALLY_SHARED', 'UNKNOWN', 'NOT_APPLICABLE'];
    private const ACCEPTANCE_OPERATORS = ['EQ', 'NEQ', 'LTE', 'GTE', 'ABS_DIFF_LTE', 'REL_DIFF_LTE', 'IN_SET'];
    private const COMPARATOR_ALGORITHMS = ['EXACT_BYTES', 'SHA256', 'CANONICAL_JSON', 'NUMERIC_TOLERANCE'];
    private const NETWORK_POLICIES = ['DENY', 'ALLOWLIST', 'DECLARED_ENDPOINTS_ONLY', 'UNRESTRICTED_WITH_APPROVAL'];

    /** @param array<string,mixed> $plan
     *  @return array<string,mixed>
     */
    public function validate(array $plan): array
    {
        $issues = [];
        foreach ([
            'schema_id', 'schema_version', 'plan_id', 'revision', 'plan_sha256',
            'experiment_id', 'created_at', 'created_by', 'status',
            'target_original_run_id', 'target_original_record_sha256',
            'workflow_id', 'workflow_revision', 'workflow_sha256',
            'required_inputs', 'required_matches', 'allowed_differences',
            'environment_requirements', 'acceptance_criteria', 'nondeterminism',
            'execution_constraints', 'stop_conditions', 'comparator_profiles',
            'event_refs', 'supersedes',
        ] as $field) {
            if (!array_key_exists($field, $plan)) {
                $issues[] = $this->issue('REQUIRED_FIELD_MISSING', $field);
            }
        }

        if (($plan['schema_id'] ?? null) !== 'ithink.replay-plan') {
            $issues[] = $this->issue('SCHEMA_ID_UNSUPPORTED', 'schema_id');
        }
        if (($plan['schema_version'] ?? null) !== '1.1.0') {
            $issues[] = $this->issue('SCHEMA_VERSION_UNSUPPORTED', 'schema_version');
        }
        foreach ([
            'plan_id', 'experiment_id', 'created_by', 'target_original_run_id',
            'workflow_id', 'workflow_revision',
        ] as $field) {
            if (!$this->nonEmpty($plan[$field] ?? null)) {
                $issues[] = $this->issue('IDENTIFIER_INVALID', $field);
            }
        }
        if (!is_int($plan['revision'] ?? null) || $plan['revision'] < 1) {
            $issues[] = $this->issue('REVISION_INVALID', 'revision');
        }
        if (($plan['status'] ?? null) !== 'SEALED') {
            $issues[] = $this->issue('PLAN_MUST_BE_SEALED', 'status');
        }
        if ($this->parseTimestamp($plan['created_at'] ?? null) === null) {
            $issues[] = $this->issue('CREATED_AT_INVALID', 'created_at');
        }
        if (!$this->isSha256($plan['target_original_record_sha256'] ?? null)) {
            $issues[] = $this->issue('ORIGINAL_RECORD_DIGEST_INVALID', 'target_original_record_sha256');
        }
        if (!$this->isSha256($plan['workflow_sha256'] ?? null)) {
            $issues[] = $this->issue('WORKFLOW_DIGEST_INVALID', 'workflow_sha256');
        }
        $digestVerified = $this->validatePlanDigest($plan, $issues);
        $this->validateSupersedes($plan, $issues);

        $this->validateArtifactRefs($plan['required_inputs'] ?? null, 'required_inputs', $issues);
        $this->validateRequiredMatches($plan['required_matches'] ?? null, $issues);
        $this->validateAllowedDifferences($plan['allowed_differences'] ?? null, $issues);
        $this->validateEnvironmentRequirements($plan['environment_requirements'] ?? null, $issues);
        $this->validateAcceptanceCriteria($plan['acceptance_criteria'] ?? null, $issues);
        $this->validateNondeterminism($plan['nondeterminism'] ?? null, $issues);
        $this->validateExecutionConstraints($plan['execution_constraints'] ?? null, $issues);
        $this->validateStopConditions($plan['stop_conditions'] ?? null, $issues);
        $this->validateComparatorProfiles($plan['comparator_profiles'] ?? null, $issues);
        $this->validateEventRefs($plan['event_refs'] ?? null, $issues);
        $this->validateCrossReferences($plan, $issues);

        return [
            'status' => $issues === [] ? 'AL186_REPLAY_PLAN_VALID' : 'AL186_REPLAY_PLAN_INVALID',
            'validator_version' => self::VERSION,
            'issue_count' => count($issues),
            'issues' => $issues,
            'claims' => [
                'plan_structure_validated' => $issues === [],
                'plan_digest_verified' => $digestVerified,
                'plan_temporal_preregistration_verified' => false,
                'author_authenticated' => false,
                'original_execution_authenticated' => false,
                'criteria_scientifically_justified' => false,
                'future_replay_compliance_verified' => false,
                'reproduction_established' => false,
            ],
        ];
    }

    private function validatePlanDigest(array $plan, array &$issues): bool
    {
        $claimed = $plan['plan_sha256'] ?? null;
        if (!$this->isSha256($claimed)) {
            $issues[] = $this->issue('PLAN_DIGEST_INVALID', 'plan_sha256');
            return false;
        }
        $copy = $plan;
        unset($copy['plan_sha256']);
        try {
            $actual = hash('sha256', self::canonicalJson($copy));
        } catch (\Throwable) {
            $issues[] = $this->issue('PLAN_CANONICALIZATION_FAILED', 'plan_sha256');
            return false;
        }
        if (!hash_equals($claimed, $actual)) {
            $issues[] = $this->issue('PLAN_DIGEST_MISMATCH', 'plan_sha256');
            return false;
        }
        return true;
    }

    private function validateSupersedes(array $plan, array &$issues): void
    {
        $revision = $plan['revision'] ?? null;
        $supersedes = $plan['supersedes'] ?? null;
        if ($revision === 1) {
            if ($supersedes !== null) {
                $issues[] = $this->issue('FIRST_REVISION_CANNOT_SUPERSEDE', 'supersedes');
            }
            return;
        }
        if (!is_array($supersedes)
            || !$this->nonEmpty($supersedes['plan_id'] ?? null)
            || !is_int($supersedes['revision'] ?? null)
            || $supersedes['revision'] !== $revision - 1
            || !$this->isSha256($supersedes['plan_sha256'] ?? null)) {
            $issues[] = $this->issue('SUPERSEDES_REFERENCE_INVALID', 'supersedes');
            return;
        }
        if (($supersedes['plan_id'] ?? null) !== ($plan['plan_id'] ?? null)) {
            $issues[] = $this->issue('SUPERSEDED_PLAN_ID_MISMATCH', 'supersedes.plan_id');
        }
    }

    private function validateArtifactRefs(mixed $items, string $field, array &$issues): void
    {
        if (!is_array($items) || !array_is_list($items) || $items === []) {
            $issues[] = $this->issue('REQUIRED_INPUTS_MUST_BE_NON_EMPTY_LIST', $field);
            return;
        }
        $seen = [];
        foreach ($items as $index => $item) {
            $path = $field . '[' . $index . ']';
            if (!is_array($item)) {
                $issues[] = $this->issue('INPUT_REFERENCE_INVALID', $path);
                continue;
            }
            $id = $item['artifact_id'] ?? null;
            if (!$this->nonEmpty($id) || isset($seen[$id])) {
                $issues[] = $this->issue('INPUT_ARTIFACT_ID_INVALID_OR_DUPLICATE', $path . '.artifact_id');
            } else {
                $seen[$id] = true;
            }
            if (!$this->isSha256($item['sha256'] ?? null)) {
                $issues[] = $this->issue('INPUT_ARTIFACT_DIGEST_INVALID', $path . '.sha256');
            }
            if (!is_int($item['byte_length'] ?? null) || $item['byte_length'] < 0) {
                $issues[] = $this->issue('INPUT_ARTIFACT_LENGTH_INVALID', $path . '.byte_length');
            }
            if (!$this->nonEmpty($item['role'] ?? null)) {
                $issues[] = $this->issue('INPUT_ARTIFACT_ROLE_INVALID', $path . '.role');
            }
        }
    }

    private function validateRequiredMatches(mixed $items, array &$issues): void
    {
        if (!is_array($items) || !array_is_list($items) || $items === []) {
            $issues[] = $this->issue('REQUIRED_MATCHES_MUST_BE_NON_EMPTY_LIST', 'required_matches');
            return;
        }
        $seen = [];
        foreach ($items as $index => $item) {
            $path = 'required_matches[' . $index . ']';
            if (!is_array($item)) {
                $issues[] = $this->issue('REQUIRED_MATCH_INVALID', $path);
                continue;
            }
            $id = $item['criterion_id'] ?? null;
            if (!$this->nonEmpty($id) || isset($seen[$id])) {
                $issues[] = $this->issue('MATCH_CRITERION_ID_INVALID_OR_DUPLICATE', $path . '.criterion_id');
            } else {
                $seen[$id] = true;
            }
            if (!$this->validJsonPointer($item['subject_path'] ?? null)) {
                $issues[] = $this->issue('SUBJECT_PATH_INVALID', $path . '.subject_path');
            }
            $comparator = $item['comparator'] ?? null;
            if (!in_array($comparator, self::MATCH_COMPARATORS, true)) {
                $issues[] = $this->issue('MATCH_COMPARATOR_INVALID', $path . '.comparator');
            }
            if (!array_key_exists('expected_value', $item)) {
                $issues[] = $this->issue('EXPECTED_VALUE_MISSING', $path . '.expected_value');
            }
            if (!$this->nonEmpty($item['rationale'] ?? null)) {
                $issues[] = $this->issue('MATCH_RATIONALE_REQUIRED', $path . '.rationale');
            }
            if (in_array($comparator, ['SHA256', 'EXACT_BYTES'], true)
                && !$this->isSha256($item['expected_value'] ?? null)) {
                $issues[] = $this->issue('MATCH_EXPECTED_DIGEST_INVALID', $path . '.expected_value');
            }
            if ($comparator === 'BYTE_LENGTH'
                && (!is_int($item['expected_value'] ?? null) || $item['expected_value'] < 0)) {
                $issues[] = $this->issue('MATCH_EXPECTED_LENGTH_INVALID', $path . '.expected_value');
            }
            if (isset($item['unit']) && !$this->nonEmpty($item['unit'])) {
                $issues[] = $this->issue('MATCH_UNIT_INVALID', $path . '.unit');
            }
        }
    }

    private function validateAllowedDifferences(mixed $items, array &$issues): void
    {
        if (!is_array($items) || !array_is_list($items)) {
            $issues[] = $this->issue('ALLOWED_DIFFERENCES_MUST_BE_LIST', 'allowed_differences');
            return;
        }
        $seen = [];
        foreach ($items as $index => $item) {
            $path = 'allowed_differences[' . $index . ']';
            if (!is_array($item)) {
                $issues[] = $this->issue('ALLOWED_DIFFERENCE_INVALID', $path);
                continue;
            }
            $id = $item['difference_id'] ?? null;
            if (!$this->nonEmpty($id) || isset($seen[$id])) {
                $issues[] = $this->issue('DIFFERENCE_ID_INVALID_OR_DUPLICATE', $path . '.difference_id');
            } else {
                $seen[$id] = true;
            }
            if (!$this->validJsonPointer($item['subject_path'] ?? null)) {
                $issues[] = $this->issue('SUBJECT_PATH_INVALID', $path . '.subject_path');
            }
            foreach (['reason', 'scope', 'handling'] as $field) {
                if (!$this->nonEmpty($item[$field] ?? null)) {
                    $issues[] = $this->issue('ALLOWED_DIFFERENCE_EXPLANATION_REQUIRED', $path . '.' . $field);
                }
            }
            if (!array_key_exists('expected_variation', $item)) {
                $issues[] = $this->issue('EXPECTED_VARIATION_REQUIRED', $path . '.expected_variation');
            }
        }
    }

    private function validateEnvironmentRequirements(mixed $items, array &$issues): void
    {
        if (!is_array($items) || !array_is_list($items) || $items === []) {
            $issues[] = $this->issue('ENVIRONMENT_REQUIREMENTS_MUST_BE_NON_EMPTY_LIST', 'environment_requirements');
            return;
        }
        $seen = [];
        foreach ($items as $index => $item) {
            $path = 'environment_requirements[' . $index . ']';
            if (!is_array($item)) {
                $issues[] = $this->issue('ENVIRONMENT_REQUIREMENT_INVALID', $path);
                continue;
            }
            $dimension = $item['dimension'] ?? null;
            if (!$this->nonEmpty($dimension) || isset($seen[$dimension])) {
                $issues[] = $this->issue('ENVIRONMENT_DIMENSION_INVALID_OR_DUPLICATE', $path . '.dimension');
            } else {
                $seen[$dimension] = true;
            }
            if (!in_array($item['required_assessment'] ?? null, self::ENVIRONMENT_ASSESSMENTS, true)) {
                $issues[] = $this->issue('ENVIRONMENT_ASSESSMENT_INVALID', $path . '.required_assessment');
            }
            if (!$this->nonEmpty($item['rationale'] ?? null)) {
                $issues[] = $this->issue('ENVIRONMENT_RATIONALE_REQUIRED', $path . '.rationale');
            }
            if (in_array($item['required_assessment'] ?? null, ['UNKNOWN', 'NOT_APPLICABLE'], true)
                && ($item['allow_unknown'] ?? false) !== true) {
                $issues[] = $this->issue('UNKNOWN_ENVIRONMENT_REQUIRES_EXPLICIT_ALLOWANCE', $path . '.allow_unknown');
            }
        }
    }

    private function validateAcceptanceCriteria(mixed $items, array &$issues): void
    {
        if (!is_array($items) || !array_is_list($items) || $items === []) {
            $issues[] = $this->issue('ACCEPTANCE_CRITERIA_MUST_BE_NON_EMPTY_LIST', 'acceptance_criteria');
            return;
        }
        $seen = [];
        foreach ($items as $index => $item) {
            $path = 'acceptance_criteria[' . $index . ']';
            if (!is_array($item)) {
                $issues[] = $this->issue('ACCEPTANCE_CRITERION_INVALID', $path);
                continue;
            }
            $id = $item['criterion_id'] ?? null;
            if (!$this->nonEmpty($id) || isset($seen[$id])) {
                $issues[] = $this->issue('ACCEPTANCE_CRITERION_ID_INVALID_OR_DUPLICATE', $path . '.criterion_id');
            } else {
                $seen[$id] = true;
            }
            foreach (['metric', 'rationale', 'unit', 'comparator_id', 'comparator_version'] as $field) {
                if (!$this->nonEmpty($item[$field] ?? null)) {
                    $issues[] = $this->issue('ACCEPTANCE_CRITERION_FIELD_REQUIRED', $path . '.' . $field);
                }
            }
            if (!in_array($item['operator'] ?? null, self::ACCEPTANCE_OPERATORS, true)) {
                $issues[] = $this->issue('ACCEPTANCE_OPERATOR_INVALID', $path . '.operator');
            }
            $threshold = $item['threshold'] ?? null;
            $operator = $item['operator'] ?? null;
            if ($operator === 'IN_SET') {
                if (!is_array($threshold) || !array_is_list($threshold) || $threshold === []) {
                    $issues[] = $this->issue('IN_SET_REQUIRES_NON_EMPTY_LIST', $path . '.threshold');
                } else {
                    foreach ($threshold as $allowedIndex => $allowedValue) {
                        if ((!is_int($allowedValue) && !is_float($allowedValue))
                            || !is_finite((float) $allowedValue)) {
                            $issues[] = $this->issue('IN_SET_NUMERIC_VALUE_INVALID', $path . '.threshold[' . $allowedIndex . ']');
                        }
                    }
                }
            } elseif (in_array($operator, ['LTE', 'GTE', 'ABS_DIFF_LTE', 'REL_DIFF_LTE'], true)) {
                if ((!is_int($threshold) && !is_float($threshold))
                    || !is_finite((float) $threshold)
                    || (in_array($operator, ['ABS_DIFF_LTE', 'REL_DIFF_LTE'], true) && $threshold < 0)) {
                    $issues[] = $this->issue('NUMERIC_THRESHOLD_REQUIRED', $path . '.threshold');
                }
            } elseif (in_array($operator, ['EQ', 'NEQ'], true)) {
                if ((!is_int($threshold) && !is_float($threshold)) || !is_finite((float) $threshold)) {
                    $issues[] = $this->issue('ACCEPTANCE_THRESHOLD_INVALID', $path . '.threshold');
                }
            }
            if (!$this->isSha256($item['comparator_sha256'] ?? null)) {
                $issues[] = $this->issue('COMPARATOR_DIGEST_INVALID', $path . '.comparator_sha256');
            }
            if (!$this->nonEmpty($item['uncertainty_model'] ?? null)) {
                $issues[] = $this->issue('UNCERTAINTY_MODEL_REQUIRED', $path . '.uncertainty_model');
            }
            $binding = $item['measurement_binding'] ?? null;
            if (!is_array($binding)
                || !is_array($binding['original'] ?? null)
                || !is_array($binding['replay'] ?? null)) {
                $issues[] = $this->issue('MEASUREMENT_BINDING_INVALID', $path . '.measurement_binding');
            } else {
                foreach (['original', 'replay'] as $side) {
                    $reference = $binding[$side];
                    if (!$this->nonEmpty($reference['artifact_id'] ?? null)) {
                        $issues[] = $this->issue('MEASUREMENT_ARTIFACT_ID_REQUIRED', $path . '.measurement_binding.' . $side . '.artifact_id');
                    }
                    if (!$this->validJsonPointer($reference['json_pointer'] ?? null)) {
                        $issues[] = $this->issue('MEASUREMENT_JSON_POINTER_INVALID', $path . '.measurement_binding.' . $side . '.json_pointer');
                    }
                }
                if (($binding['original']['artifact_id'] ?? null) === ($binding['replay']['artifact_id'] ?? null)) {
                    $issues[] = $this->issue('MEASUREMENT_ARTIFACT_IDS_MUST_BE_DISTINCT', $path . '.measurement_binding');
                }
            }
        }
    }

    private function validateNondeterminism(mixed $items, array &$issues): void
    {
        if (!is_array($items) || !array_is_list($items)) {
            $issues[] = $this->issue('NONDETERMINISM_MUST_BE_LIST', 'nondeterminism');
            return;
        }
        $seen = [];
        foreach ($items as $index => $item) {
            $path = 'nondeterminism[' . $index . ']';
            if (!is_array($item)) {
                $issues[] = $this->issue('NONDETERMINISM_ENTRY_INVALID', $path);
                continue;
            }
            $fieldPath = $item['field_path'] ?? null;
            if (!$this->validJsonPointer($fieldPath) || isset($seen[$fieldPath])) {
                $issues[] = $this->issue('NONDETERMINISM_PATH_INVALID_OR_DUPLICATE', $path . '.field_path');
            } else {
                $seen[$fieldPath] = true;
            }
            foreach (['source', 'method', 'seed_policy', 'comparison_method', 'rationale'] as $field) {
                if (!$this->nonEmpty($item[$field] ?? null)) {
                    $issues[] = $this->issue('NONDETERMINISM_METADATA_REQUIRED', $path . '.' . $field);
                }
            }
        }
    }

    private function validateExecutionConstraints(mixed $constraints, array &$issues): void
    {
        if (!is_array($constraints)) {
            $issues[] = $this->issue('EXECUTION_CONSTRAINTS_INVALID', 'execution_constraints');
            return;
        }
        if (!is_int($constraints['timeout_seconds'] ?? null) || $constraints['timeout_seconds'] < 1) {
            $issues[] = $this->issue('TIMEOUT_SECONDS_INVALID', 'execution_constraints.timeout_seconds');
        }
        if (!is_int($constraints['max_attempts'] ?? null) || $constraints['max_attempts'] < 1) {
            $issues[] = $this->issue('MAX_ATTEMPTS_INVALID', 'execution_constraints.max_attempts');
        }
        if (!in_array($constraints['network_policy'] ?? null, self::NETWORK_POLICIES, true)) {
            $issues[] = $this->issue('NETWORK_POLICY_INVALID', 'execution_constraints.network_policy');
        }
        if (!is_bool($constraints['side_effects_allowed'] ?? null)) {
            $issues[] = $this->issue('SIDE_EFFECT_POLICY_INVALID', 'execution_constraints.side_effects_allowed');
        }
        if (!is_array($constraints['resource_constraints'] ?? null)) {
            $issues[] = $this->issue('RESOURCE_CONSTRAINTS_INVALID', 'execution_constraints.resource_constraints');
        }
    }

    private function validateStopConditions(mixed $items, array &$issues): void
    {
        if (!is_array($items) || !array_is_list($items) || $items === []) {
            $issues[] = $this->issue('STOP_CONDITIONS_MUST_BE_NON_EMPTY_LIST', 'stop_conditions');
            return;
        }
        foreach ($items as $index => $item) {
            if (!$this->nonEmpty($item)) {
                $issues[] = $this->issue('STOP_CONDITION_INVALID', 'stop_conditions[' . $index . ']');
            }
        }
    }

    private function validateComparatorProfiles(mixed $items, array &$issues): void
    {
        if (!is_array($items) || !array_is_list($items) || $items === []) {
            $issues[] = $this->issue('COMPARATOR_PROFILES_MUST_BE_NON_EMPTY_LIST', 'comparator_profiles');
            return;
        }
        $seen = [];
        foreach ($items as $index => $item) {
            $path = 'comparator_profiles[' . $index . ']';
            if (!is_array($item)) {
                $issues[] = $this->issue('COMPARATOR_PROFILE_INVALID', $path);
                continue;
            }
            $id = $item['comparator_id'] ?? null;
            if (!$this->nonEmpty($id) || isset($seen[$id])) {
                $issues[] = $this->issue('COMPARATOR_ID_INVALID_OR_DUPLICATE', $path . '.comparator_id');
            } else {
                $seen[$id] = true;
            }
            if (!$this->nonEmpty($item['version'] ?? null)) {
                $issues[] = $this->issue('COMPARATOR_VERSION_REQUIRED', $path . '.version');
            }
            if (!in_array($item['algorithm'] ?? null, self::COMPARATOR_ALGORITHMS, true)) {
                $issues[] = $this->issue('COMPARATOR_ALGORITHM_UNSUPPORTED', $path . '.algorithm');
            }
            $claimedDigest = $item['sha256'] ?? null;
            if (!$this->isSha256($claimedDigest)) {
                $issues[] = $this->issue('COMPARATOR_PROFILE_DIGEST_INVALID', $path . '.sha256');
            } else {
                $profileCopy = $item;
                unset($profileCopy['sha256']);
                try {
                    $actualDigest = hash('sha256', self::canonicalJson($profileCopy));
                    if (!hash_equals($claimedDigest, $actualDigest)) {
                        $issues[] = $this->issue('COMPARATOR_PROFILE_DIGEST_MISMATCH', $path . '.sha256');
                    }
                } catch (\Throwable) {
                    $issues[] = $this->issue('COMPARATOR_PROFILE_CANONICALIZATION_FAILED', $path);
                }
            }
        }
    }

    private function validateEventRefs(mixed $items, array &$issues): void
    {
        if (!is_array($items) || !array_is_list($items) || $items === []) {
            $issues[] = $this->issue('EVENT_REFS_MUST_BE_NON_EMPTY_LIST', 'event_refs');
            return;
        }
        $seen = [];
        foreach ($items as $index => $item) {
            $path = 'event_refs[' . $index . ']';
            if (!is_array($item) || !$this->nonEmpty($item['event_id'] ?? null)
                || !$this->isSha256($item['event_hash'] ?? null)) {
                $issues[] = $this->issue('EVENT_REF_INVALID', $path);
                continue;
            }
            if (isset($seen[$item['event_id']])) {
                $issues[] = $this->issue('EVENT_REF_DUPLICATE', $path . '.event_id');
            }
            $seen[$item['event_id']] = true;
        }
    }

    private function validateCrossReferences(array $plan, array &$issues): void
    {
        $profileMap = [];
        $profiles = is_array($plan['comparator_profiles'] ?? null) ? $plan['comparator_profiles'] : [];
        foreach ($profiles as $profile) {
            if (is_array($profile) && $this->nonEmpty($profile['comparator_id'] ?? null)) {
                $profileMap[$profile['comparator_id']] = $profile;
            }
        }
        $acceptanceCriteria = is_array($plan['acceptance_criteria'] ?? null) ? $plan['acceptance_criteria'] : [];
        foreach ($acceptanceCriteria as $index => $criterion) {
            if (!is_array($criterion)) {
                continue;
            }
            $id = $criterion['comparator_id'] ?? null;
            $profile = is_string($id) ? ($profileMap[$id] ?? null) : null;
            if (!is_array($profile)
                || ($profile['version'] ?? null) !== ($criterion['comparator_version'] ?? null)
                || !is_string($criterion['comparator_sha256'] ?? null)
                || !hash_equals((string) ($profile['sha256'] ?? ''), $criterion['comparator_sha256'])) {
                $issues[] = $this->issue('ACCEPTANCE_COMPARATOR_PROFILE_NOT_PINNED', 'acceptance_criteria[' . $index . '].comparator_id');
                continue;
            }
            $operator = $criterion['operator'] ?? null;
            if (($profile['algorithm'] ?? null) !== 'NUMERIC_TOLERANCE') {
                $issues[] = $this->issue('ACCEPTANCE_COMPARATOR_ALGORITHM_MISMATCH', 'acceptance_criteria[' . $index . '].comparator_id');
            }
            if (($profile['unit'] ?? null) !== ($criterion['unit'] ?? null)) {
                $issues[] = $this->issue('ACCEPTANCE_COMPARATOR_UNIT_MISMATCH', 'acceptance_criteria[' . $index . '].unit');
            }
            if (($profile['uncertainty_model'] ?? null) !== ($criterion['uncertainty_model'] ?? null)) {
                $issues[] = $this->issue('ACCEPTANCE_UNCERTAINTY_MODEL_MISMATCH', 'acceptance_criteria[' . $index . '].uncertainty_model');
            }
            $profileTolerance = $profile['tolerance'] ?? null;
            if ((!is_int($profileTolerance) && !is_float($profileTolerance))
                || !is_finite((float) $profileTolerance) || $profileTolerance < 0) {
                $issues[] = $this->issue('ACCEPTANCE_COMPARATOR_TOLERANCE_INVALID', 'acceptance_criteria[' . $index . '].comparator_id');
            } elseif (in_array($operator, ['ABS_DIFF_LTE', 'REL_DIFF_LTE'], true)) {
                if ((!is_int($criterion['threshold'] ?? null) && !is_float($criterion['threshold'] ?? null))
                    || (float) $profileTolerance !== (float) $criterion['threshold']) {
                    $issues[] = $this->issue('ACCEPTANCE_COMPARATOR_TOLERANCE_MISMATCH', 'acceptance_criteria[' . $index . '].threshold');
                }
            } elseif ((float) $profileTolerance !== 0.0) {
                $issues[] = $this->issue('ACCEPTANCE_COMPARATOR_TOLERANCE_MISMATCH', 'acceptance_criteria[' . $index . '].comparator_id');
            }
        }

        $requiredPaths = [];
        $requiredMatches = is_array($plan['required_matches'] ?? null) ? $plan['required_matches'] : [];
        foreach ($requiredMatches as $criterion) {
            if (is_array($criterion) && is_string($criterion['subject_path'] ?? null)) {
                $requiredPaths[$criterion['subject_path']] = true;
            }
        }
        $allowedPaths = [];
        $allowedDifferences = is_array($plan['allowed_differences'] ?? null) ? $plan['allowed_differences'] : [];
        foreach ($allowedDifferences as $difference) {
            if (is_array($difference) && is_string($difference['subject_path'] ?? null)) {
                $allowedPaths[$difference['subject_path']] = true;
                if (isset($requiredPaths[$difference['subject_path']])) {
                    $issues[] = $this->issue('PATH_CANNOT_BE_REQUIRED_AND_ALLOWED_DIFFERENCE', 'allowed_differences');
                }
            }
        }
        $nondeterminism = is_array($plan['nondeterminism'] ?? null) ? $plan['nondeterminism'] : [];
        foreach ($nondeterminism as $index => $entry) {
            if (is_array($entry) && is_string($entry['field_path'] ?? null)
                && !isset($allowedPaths[$entry['field_path']])) {
                $issues[] = $this->issue('NONDETERMINISM_MUST_HAVE_ALLOWED_DIFFERENCE', 'nondeterminism[' . $index . '].field_path');
            }
        }
    }

    private function validJsonPointer(mixed $value): bool
    {
        if (!is_string($value) || $value === '' || $value[0] !== '/') {
            return false;
        }
        return preg_match('/^(?:\/(?:[^~]|~[01])*)+$/u', $value) === 1;
    }

    private function parseTimestamp(mixed $value): ?\DateTimeImmutable
    {
        if (!is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $value) !== 1) {
            return null;
        }
        try {
            $date = new \DateTimeImmutable($value);
            $errors = \DateTimeImmutable::getLastErrors();
            if (is_array($errors) && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
                return null;
            }
            return $date;
        } catch (\Throwable) {
            return null;
        }
    }

    private function nonEmpty(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

    private function isSha256(mixed $value): bool
    {
        return is_string($value) && preg_match('/^[a-f0-9]{64}$/i', $value) === 1;
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }

    public static function canonicalJson(mixed $value): string
    {
        $normalized = self::sortRecursively($value);
        return json_encode($normalized, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
    }

    private static function sortRecursively(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map([self::class, 'sortRecursively'], $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $entry) {
            $value[$key] = self::sortRecursively($entry);
        }
        return $value;
    }

    public static function seal(array $plan): array
    {
        unset($plan['plan_sha256']);
        $plan['plan_sha256'] = hash('sha256', self::canonicalJson($plan));
        return $plan;
    }
}
