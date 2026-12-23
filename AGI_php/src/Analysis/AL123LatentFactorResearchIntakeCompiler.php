<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * AL-AR04-271 — Evidence-gated intake compiler for AL-122 latent-common-cause review.
 *
 * This component does not discover, instantiate, estimate or assert a latent
 * variable. It validates an AL-270 coverage-gap artifact against its original
 * immutable input manifests, groups co-occurring unexplained observations by
 * exact declared context, and routes only sufficiently audited cases to AL-122 review.
 *
 * It deliberately does not call the legacy AL-131 generateCandidate() or
 * evaluateCandidate() heuristics. It does not treat an interval coverage gap
 * as a residual time series, covariance pattern, causal effect or latent cause.
 */
final class AL123LatentFactorResearchIntakeCompiler
{
    private const PARENT_FORMAT = 'ithink.al123-model-adequacy-assessment/1';
    private const OUTPUT_FORMAT = 'ithink.al123-latent-factor-research-intake/1';
    private const AUDIT_FIELDS = [
        'measurement_artifact',
        'selection_bias',
        'source_dependence',
        'regime_mixture_or_shift',
        'known_functional_form_or_interaction',
        'parameter_mismatch',
        'stochastic_variation_or_multiple_search',
    ];
    private const AUDIT_STATUSES = [
        'ASSESSED_ABSENT',
        'ASSESSED_PRESENT',
        'UNKNOWN',
        'NOT_ASSESSED',
    ];

    /**
     * @param array<string,mixed> $modelAdequacyAssessment AL-270 canonical report
     * @param list<array<string,mixed>> $observations exact original AL-270 observations
     * @param list<array<string,mixed>> $modelPredictions exact original AL-270 predictions
     * @param array<string,mixed> $alternativeAudit AL-130/AL-122 evidence audit
     * @param array<string,mixed> $holdoutProtocol frozen split and baseline contract
     * @return array<string,mixed>
     */
    public function compile(
        array $modelAdequacyAssessment,
        array $observations,
        array $modelPredictions,
        array $alternativeAudit,
        array $holdoutProtocol
    ): array {
        $this->verifyParentAssessment($modelAdequacyAssessment, $observations, $modelPredictions);
        $audit = $this->validateAlternativeAudit($alternativeAudit);
        $holdout = $this->validateHoldoutProtocol($holdoutProtocol);

        $observationIndex = [];
        foreach ($observations as $observation) {
            if (!is_array($observation) || !is_string($observation['observation_id'] ?? null)) {
                throw new InvalidArgumentException('AL271_OBSERVATION_RECORD_INVALID');
            }
            $id = $observation['observation_id'];
            if (isset($observationIndex[$id])) {
                throw new InvalidArgumentException('AL271_DUPLICATE_OBSERVATION_ID');
            }
            $observationIndex[$id] = $observation;
        }

        $assessmentRows = $modelAdequacyAssessment['observation_results'] ?? null;
        if (!is_array($assessmentRows) || !array_is_list($assessmentRows)) {
            throw new InvalidArgumentException('AL271_PARENT_OBSERVATION_RESULTS_INVALID');
        }
        $resultById = [];
        foreach ($assessmentRows as $row) {
            if (!is_array($row) || !is_string($row['observation_id'] ?? null)
                || !isset($observationIndex[$row['observation_id']])) {
                throw new InvalidArgumentException('AL271_PARENT_OBSERVATION_LINEAGE_INVALID');
            }
            $id = $row['observation_id'];
            if (isset($resultById[$id])) {
                throw new InvalidArgumentException('AL271_PARENT_DUPLICATE_OBSERVATION_RESULT');
            }
            $allowedStatuses = [
                'BLOCKED_NON_COMPARABLE',
                'INDETERMINATE_CONTEXT',
                'BLOCKED_MEASUREMENT_DEFECT',
                'INDETERMINATE_MEASUREMENT',
                'BLOCKED_SELECTION',
                'INDETERMINATE_SELECTION',
                'BLOCKED_SCENARIO_DEVIATION',
                'INDETERMINATE_SCENARIO',
                'NOT_ASSESSED_NO_MATCHING_PREDICTIONS',
                'NOT_ASSESSED_NO_IN_SCOPE_PREDICTIONS',
                'INDETERMINATE_MODEL_APPLICABILITY',
                'OUTSIDE_DECLARED_APPLICABILITY',
                'PARTIALLY_UNRESOLVED_APPLICABILITY',
                'AT_LEAST_ONE_MODEL_COMPATIBLE',
                'UNEXPLAINED_BY_ALL_DECLARED_IN_SCOPE_MODELS',
            ];
            if (!in_array($row['status'] ?? null, $allowedStatuses, true)) {
                throw new InvalidArgumentException('AL271_PARENT_OBSERVATION_STATUS_INVALID');
            }
            if (($row['candidate_id'] ?? null) !== ($observationIndex[$id]['candidate_id'] ?? null)) {
                throw new InvalidArgumentException('AL271_PARENT_OBSERVATION_CANDIDATE_MISMATCH');
            }
            $resultById[$id] = $row;
        }
        if (count($resultById) !== count($observationIndex)) {
            throw new InvalidArgumentException('AL271_PARENT_OBSERVATION_COVERAGE_INCOMPLETE');
        }

        $gapRows = [];
        foreach ($resultById as $id => $row) {
            if (($row['status'] ?? null) !== 'UNEXPLAINED_BY_ALL_DECLARED_IN_SCOPE_MODELS') {
                continue;
            }
            $observation = $observationIndex[$id];
            $this->validateGroupingFields($observation);
            $gapRows[] = $observation;
        }

        $clusters = $this->groupExactContext($gapRows);
        $alternativeGate = $this->alternativeGate($audit);
        $baselineReady = $holdout['residual_baseline_status'] === 'VERIFIED_PREDECLARED';
        $holdoutReady = $holdout['holdout_frozen_before_candidate_generation'] === true
            && $holdout['candidate_generation_used_holdout'] === false;

        $cases = [];
        foreach ($clusters as $cluster) {
            $caseStatus = 'BLOCKED_INCOMPLETE_ALTERNATIVE_AUDIT';
            if ($alternativeGate === 'ALTERNATIVE_EXPLANATION_PRESENT') {
                $caseStatus = 'BLOCKED_ALTERNATIVE_EXPLANATION_PRESENT';
            } elseif ($alternativeGate === 'ALL_ALTERNATIVES_ASSESSED_ABSENT' && !$baselineReady) {
                $caseStatus = 'BLOCKED_RESIDUAL_BASELINE_NOT_ESTABLISHED';
            } elseif ($alternativeGate === 'ALL_ALTERNATIVES_ASSESSED_ABSENT' && !$holdoutReady) {
                $caseStatus = 'BLOCKED_HOLDOUT_PROTOCOL_INVALID';
            } elseif ($alternativeGate === 'ALL_ALTERNATIVES_ASSESSED_ABSENT') {
                $caseStatus = 'READY_FOR_AL122_REVIEW_ONLY';
            }

            $caseId = 'LFC-INTAKE-' . substr(hash('sha256', $this->canonicalJson([
                'candidate_id' => $cluster['candidate_id'],
                'time_window' => $cluster['time_window'],
                'conditions' => $cluster['conditions'],
                'observation_ids' => $cluster['observation_ids'],
            ])), 0, 24);

            $cases[] = [
                'intake_case_id' => $caseId,
                'status' => $caseStatus,
                'candidate_id' => $cluster['candidate_id'],
                'time_window' => $cluster['time_window'],
                'conditions' => $cluster['conditions'],
                'observation_ids' => $cluster['observation_ids'],
                'observed_dimensions' => $cluster['observed_dimensions'],
                'pattern_class' => count($cluster['observed_dimensions']) > 1
                    ? 'CO_OCCURRING_MULTI_DIMENSIONAL_COVERAGE_GAP'
                    : 'SINGLE_DIMENSION_COVERAGE_GAP',
                'grouping_method' => 'EXACT_CANDIDATE_TIME_WINDOW_AND_TYPED_CONDITIONS; NO_STATISTICAL_CLUSTERING',
                'alternative_audits' => $audit['alternative_audits'],
                'latent_factor_status' => 'NOT_ESTABLISHED_BY_AL270_COVERAGE_GAP',
                'required_next_competence' => 'AL-122-07_08_LATENT_COMMON_FACTOR_CANDIDATE_AND_MODEL_COMPARISON',
                'required_parallel_review' => ['AL-130', 'AL-131', 'AL-041'],
                'candidate_generation_performed' => false,
                'latent_variable_entity_created' => false,
                'causal_edges_created' => false,
                'holdout_protocol' => $holdout,
                'evidence_refs' => $cluster['evidence_refs'],
                'limitations' => [
                    'AN_AL270_INTERVAL_COVERAGE_GAP_IS_NOT_A_RESIDUAL_TIME_SERIES',
                    'CO_OCCURRENCE_IS_NOT_COVARIANCE_OR_CAUSAL_DEPENDENCE',
                    'A_CLUSTER_IS_NOT_EVIDENCE_OF_A_COMMON_LATENT_FACTOR',
                    'UNMEASURED_FACTOR_EXISTENCE_AND_IDENTITY_REMAIN_UNESTABLISHED',
                    'NO_PROBABILITY_OR_CONFIDENCE_VALUE_IS_INFERRED',
                ],
            ];
        }

        usort($cases, static fn (array $a, array $b): int => strcmp($a['intake_case_id'], $b['intake_case_id']));
        $result = [
            'format' => self::OUTPUT_FORMAT,
            'schema_version' => '1.0.0',
            'algorithm_id' => 'AL-AR04-271',
            'parent_model_adequacy_assessment' => [
                'format' => $modelAdequacyAssessment['format'],
                'assessment_sha256' => $modelAdequacyAssessment['assessment_sha256'],
                'observation_set_sha256' => $modelAdequacyAssessment['input_manifest']['observation_set_sha256'],
                'model_prediction_set_sha256' => $modelAdequacyAssessment['input_manifest']['model_prediction_set_sha256'],
            ],
            'alternative_audit' => $audit,
            'holdout_protocol' => $holdout,
            'coverage_gap_observation_count' => count($gapRows),
            'intake_case_count' => count($cases),
            'intake_cases' => $cases,
            'routing' => [
                'latent_factor_candidate_discovery' => 'AL-122-07_08_REVIEW_REQUIRED',
                'latent_cause_measurement_artifact_and_selection_differentiation' => 'AL-122',
                'structured_discrepancy_diagnosis' => 'AL-130',
                'full_scientific_interpretation' => 'AL-041',
                'hypothesis_governance' => 'AL-131_GOVERNED_REVIEW; LEGACY_HEURISTIC_NOT_INVOKED',
                'dynamic_state_estimation' => 'AL-164_ONLY_AFTER_CANDIDATE_REGISTRATION_AND_MODEL_CONTRACT',
                'measurement_construct_validity' => 'AL-210_WHEN_MULTI_METHOD_CONSTRUCT_CLAIMED',
            ],
            'epistemic_boundaries' => [
                'latent_factor_discovered' => false,
                'latent_factor_exists' => 'NOT_ESTABLISHED',
                'causal_structure_identified' => false,
                'candidate_hypothesis_generated' => false,
                'residual_pattern_established' => false,
                'statistical_dependence_established' => false,
                'holdout_examined_for_candidate_generation' => false,
                'experiment_selected' => false,
                'authorization_granted' => false,
                'experiment_executed' => false,
                'active_model_mutated' => false,
                'knowledge_promoted' => false,
            ],
        ];
        $result['intake_sha256'] = hash('sha256', $this->canonicalJson($result));
        return $result;
    }

    private function verifyParentAssessment(array $assessment, array $observations, array $predictions): void
    {
        if (($assessment['format'] ?? null) !== self::PARENT_FORMAT
            || ($assessment['algorithm_id'] ?? null) !== 'AL-AR04-270') {
            throw new InvalidArgumentException('AL271_PARENT_ASSESSMENT_INVALID');
        }
        $digest = $assessment['assessment_sha256'] ?? null;
        if (!is_string($digest) || preg_match('/^[a-f0-9]{64}$/D', $digest) !== 1) {
            throw new InvalidArgumentException('AL271_PARENT_DIGEST_INVALID');
        }
        $without = $assessment;
        unset($without['assessment_sha256']);
        if (!hash_equals(hash('sha256', $this->canonicalJson($without)), $digest)) {
            throw new InvalidArgumentException('AL271_PARENT_DIGEST_MISMATCH');
        }
        if (!array_is_list($observations) || !array_is_list($predictions)) {
            throw new InvalidArgumentException('AL271_ORIGINAL_INPUTS_MUST_BE_LISTS');
        }
        foreach ($observations as $observation) {
            if (!is_array($observation) || !is_string($observation['observation_id'] ?? null)
                || trim($observation['observation_id']) === '') {
                throw new InvalidArgumentException('AL271_ORIGINAL_OBSERVATION_ID_INVALID');
            }
        }
        $seenPredictionIds = [];
        foreach ($predictions as $prediction) {
            if (!is_array($prediction) || !is_string($prediction['prediction_id'] ?? null)
                || trim($prediction['prediction_id']) === '') {
                throw new InvalidArgumentException('AL271_ORIGINAL_PREDICTION_ID_INVALID');
            }
            if (isset($seenPredictionIds[$prediction['prediction_id']])) {
                throw new InvalidArgumentException('AL271_DUPLICATE_ORIGINAL_PREDICTION_ID');
            }
            $seenPredictionIds[$prediction['prediction_id']] = true;
        }
        $manifest = $assessment['input_manifest'] ?? null;
        if (!is_array($manifest)
            || ($manifest['observation_count'] ?? null) !== count($observations)
            || ($manifest['model_prediction_count'] ?? null) !== count($predictions)) {
            throw new InvalidArgumentException('AL271_PARENT_INPUT_MANIFEST_COUNT_MISMATCH');
        }
        $observationManifest = $observations;
        usort($observationManifest, static fn (array $a, array $b): int => strcmp((string) ($a['observation_id'] ?? ''), (string) ($b['observation_id'] ?? '')));
        $predictionManifest = $predictions;
        usort($predictionManifest, static fn (array $a, array $b): int => strcmp((string) ($a['prediction_id'] ?? ''), (string) ($b['prediction_id'] ?? '')));
        if (!hash_equals((string) ($manifest['observation_set_sha256'] ?? ''), hash('sha256', $this->canonicalJson($observationManifest)))
            || !hash_equals((string) ($manifest['model_prediction_set_sha256'] ?? ''), hash('sha256', $this->canonicalJson($predictionManifest)))) {
            throw new InvalidArgumentException('AL271_PARENT_INPUT_MANIFEST_MISMATCH');
        }
        if (($assessment['assessment_contract']['world_assumption'] ?? null) !== 'OPEN_WORLD') {
            throw new InvalidArgumentException('AL271_PARENT_NOT_OPEN_WORLD');
        }
    }

    private function validateAlternativeAudit(array $audit): array
    {
        foreach (['audit_id', 'audit_version'] as $field) {
            if (!is_string($audit[$field] ?? null) || trim($audit[$field]) === '') {
                throw new InvalidArgumentException('AL271_AUDIT_FIELD_REQUIRED_' . strtoupper($field));
            }
        }
        $items = $audit['alternative_audits'] ?? null;
        if (!is_array($items) || !array_is_list($items)) {
            throw new InvalidArgumentException('AL271_ALTERNATIVE_AUDITS_REQUIRED');
        }
        $index = [];
        foreach ($items as $item) {
            if (!is_array($item) || !is_string($item['alternative_class'] ?? null)
                || !in_array($item['alternative_class'], self::AUDIT_FIELDS, true)
                || isset($index[$item['alternative_class']])) {
                throw new InvalidArgumentException('AL271_ALTERNATIVE_AUDIT_ID_INVALID_OR_DUPLICATE');
            }
            $status = $item['status'] ?? null;
            if (!in_array($status, self::AUDIT_STATUSES, true)) {
                throw new InvalidArgumentException('AL271_ALTERNATIVE_AUDIT_STATUS_INVALID');
            }
            $refs = $item['evidence_refs'] ?? null;
            if (!is_array($refs) || !array_is_list($refs)) {
                throw new InvalidArgumentException('AL271_ALTERNATIVE_AUDIT_EVIDENCE_REFS_INVALID');
            }
            if (in_array($status, ['ASSESSED_ABSENT', 'ASSESSED_PRESENT'], true) && $refs === []) {
                throw new InvalidArgumentException('AL271_ASSESSED_ALTERNATIVE_REQUIRES_EVIDENCE');
            }
            $reviewRef = $item['review_ref'] ?? null;
            if (in_array($status, ['ASSESSED_ABSENT', 'ASSESSED_PRESENT'], true)
                && (!is_string($reviewRef) || trim($reviewRef) === '')) {
                throw new InvalidArgumentException('AL271_ASSESSED_ALTERNATIVE_REQUIRES_REVIEW_REF');
            }
            foreach ($refs as $ref) {
                if (!is_string($ref) || trim($ref) === '') {
                    throw new InvalidArgumentException('AL271_ALTERNATIVE_AUDIT_EVIDENCE_REF_INVALID');
                }
            }
            $index[$item['alternative_class']] = [
                'alternative_class' => $item['alternative_class'],
                'status' => $status,
                'evidence_refs' => array_values(array_unique($refs)),
                'review_ref' => is_string($reviewRef) ? $reviewRef : null,
            ];
        }
        foreach (self::AUDIT_FIELDS as $field) {
            if (!isset($index[$field])) {
                throw new InvalidArgumentException('AL271_ALTERNATIVE_AUDIT_CLASS_MISSING_' . strtoupper($field));
            }
        }
        ksort($index, SORT_STRING);
        return ['audit_id' => $audit['audit_id'], 'audit_version' => $audit['audit_version'], 'alternative_audits' => array_values($index)];
    }

    private function alternativeGate(array $audit): string
    {
        $present = false;
        $complete = true;
        foreach ($audit['alternative_audits'] as $item) {
            if ($item['status'] === 'ASSESSED_PRESENT') {
                $present = true;
            } elseif ($item['status'] !== 'ASSESSED_ABSENT') {
                $complete = false;
            }
        }
        if ($present) {
            return 'ALTERNATIVE_EXPLANATION_PRESENT';
        }
        return $complete ? 'ALL_ALTERNATIVES_ASSESSED_ABSENT' : 'ALTERNATIVE_AUDIT_INCOMPLETE';
    }

    private function validateHoldoutProtocol(array $protocol): array
    {
        if (!is_string($protocol['protocol_id'] ?? null) || trim($protocol['protocol_id']) === ''
            || !is_string($protocol['protocol_version'] ?? null) || trim($protocol['protocol_version']) === '') {
            throw new InvalidArgumentException('AL271_HOLDOUT_PROTOCOL_ID_REQUIRED');
        }
        $baseline = $protocol['residual_baseline_status'] ?? null;
        if (!in_array($baseline, ['VERIFIED_PREDECLARED', 'NOT_ESTABLISHED', 'UNKNOWN'], true)) {
            throw new InvalidArgumentException('AL271_RESIDUAL_BASELINE_STATUS_INVALID');
        }
        foreach (['holdout_frozen_before_candidate_generation', 'candidate_generation_used_holdout'] as $field) {
            if (!is_bool($protocol[$field] ?? null)) {
                throw new InvalidArgumentException('AL271_HOLDOUT_FLAG_REQUIRED_' . strtoupper($field));
            }
        }
        $refs = $protocol['holdout_refs'] ?? null;
        if (!is_array($refs) || !array_is_list($refs) || $refs === []) {
            throw new InvalidArgumentException('AL271_HOLDOUT_REFS_REQUIRED');
        }
        foreach ($refs as $ref) {
            if (!is_string($ref) || trim($ref) === '') {
                throw new InvalidArgumentException('AL271_HOLDOUT_REF_INVALID');
            }
        }
        return [
            'protocol_id' => $protocol['protocol_id'],
            'protocol_version' => $protocol['protocol_version'],
            'residual_baseline_status' => $baseline,
            'holdout_frozen_before_candidate_generation' => $protocol['holdout_frozen_before_candidate_generation'],
            'candidate_generation_used_holdout' => $protocol['candidate_generation_used_holdout'],
            'holdout_refs' => array_values(array_unique($refs)),
        ];
    }

    private function validateGroupingFields(array $observation): void
    {
        foreach (['candidate_id', 'variable_id', 'outcome_id', 'unit', 'time_window'] as $field) {
            if (!is_string($observation[$field] ?? null) || trim($observation[$field]) === '') {
                throw new InvalidArgumentException('AL271_GROUPING_FIELD_REQUIRED_' . strtoupper($field));
            }
        }
        if (!is_array($observation['conditions'] ?? null) || $observation['conditions'] === []) {
            throw new InvalidArgumentException('AL271_GROUPING_CONDITIONS_REQUIRED');
        }
    }

    private function groupExactContext(array $observations): array
    {
        $groups = [];
        foreach ($observations as $observation) {
            $keyData = [
                'candidate_id' => $observation['candidate_id'],
                'time_window' => $observation['time_window'],
                'conditions' => $observation['conditions'],
            ];
            $key = hash('sha256', $this->canonicalJson($keyData));
            if (!isset($groups[$key])) {
                $groups[$key] = $keyData + [
                    'observation_ids' => [],
                    'observed_dimensions' => [],
                    'evidence_refs' => [],
                ];
            }
            $groups[$key]['observation_ids'][] = $observation['observation_id'];
            $dimension = [
                'variable_id' => $observation['variable_id'],
                'outcome_id' => $observation['outcome_id'],
                'unit' => $observation['unit'],
            ];
            $groups[$key]['observed_dimensions'][$this->canonicalJson($dimension)] = $dimension;
            foreach ($observation['evidence_refs'] as $ref) {
                $groups[$key]['evidence_refs'][$ref] = $ref;
            }
        }
        foreach ($groups as &$group) {
            sort($group['observation_ids'], SORT_STRING);
            ksort($group['observed_dimensions'], SORT_STRING);
            $group['observed_dimensions'] = array_values($group['observed_dimensions']);
            ksort($group['evidence_refs'], SORT_STRING);
            $group['evidence_refs'] = array_values($group['evidence_refs']);
        }
        unset($group);
        ksort($groups, SORT_STRING);
        return array_values($groups);
    }

    private function canonicalJson(mixed $value): string
    {
        $json = json_encode($this->sortRecursively($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        if (!is_string($json)) {
            throw new InvalidArgumentException('AL271_CANONICAL_JSON_FAILED');
        }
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
}
