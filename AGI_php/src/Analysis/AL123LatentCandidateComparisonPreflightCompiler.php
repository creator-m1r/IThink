<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * AL-AR04-272 — Typed preflight compiler for AL-122-07/08.
 *
 * Validates a traceable residual-evidence packet, candidate hypotheses and a
 * preregistered fair model-comparison protocol. It does not discover factors,
 * estimate associations, fit models, calculate scores or rank explanations.
 */
final class AL123LatentCandidateComparisonPreflightCompiler
{
    private const INTAKE_FORMAT = 'ithink.al123-latent-factor-research-intake/1';
    private const OUTPUT_FORMAT = 'ithink.al123-latent-candidate-comparison-preflight/1';

    private const CANDIDATE_TYPES = [
        'PHYSICAL', 'BIOLOGICAL', 'SOCIAL', 'ORGANIZATIONAL',
        'TEMPORAL', 'MEASUREMENT', 'COMPUTATIONAL', 'UNKNOWN',
    ];

    private const REPRESENTATION_KINDS = [
        'MATHEMATICAL_LATENT_VARIABLE',
        'REAL_WORLD_ENTITY_HYPOTHESIS',
    ];

    private const TEMPORAL_RELATIONS = [
        'PRECEDES_ALL_TARGETS',
        'OVERLAPS_TARGET_WINDOW',
        'FOLLOWS_TARGETS',
        'TIME_POSITION_UNKNOWN',
    ];

    private const FALSIFIABLE_RELATIONS = [
        'POSITIVE_ASSOCIATION',
        'NEGATIVE_ASSOCIATION',
        'NO_ASSOCIATION',
        'INCREASE',
        'DECREASE',
        'THRESHOLD_CROSSING',
        'ORDERING',
        'DOMAIN_DEFINED',
    ];

    private const COMPARISON_METHODS = [
        'MDL',
        'PREDICTIVE_LOG_SCORE',
        'CROSS_VALIDATION',
        'BAYESIAN_SCORE',
        'OTHER_DECLARED_METHOD',
    ];

    /**
     * @param array<string,mixed> $intake sealed AL-271 report
     * @param string $intakeCaseId exact intake case ID
     * @param array<string,mixed> $residualEvidence reproducible residual evidence
     * @param list<array<string,mixed>> $candidateRegistry candidate proposals from AL-122-07
     * @param array<string,mixed> $comparisonProtocol preregistered AL-122-08 protocol
     * @return array<string,mixed>
     */
    public function compile(
        array $intake,
        string $intakeCaseId,
        array $residualEvidence,
        array $candidateRegistry,
        array $comparisonProtocol
    ): array {
        $case = $this->verifyIntake($intake, $intakeCaseId);
        $residual = $this->validateResidualEvidence($case, $residualEvidence);
        $candidates = $this->validateCandidates($case, $residual, $candidateRegistry);
        $protocol = $this->validateComparisonProtocol($case, $residual, $candidates, $comparisonProtocol);

        $candidateIds = array_column($candidates, 'candidate_id');
        $modelIds = array_column($protocol['candidate_models'], 'model_id');
        sort($candidateIds, SORT_STRING);
        sort($modelIds, SORT_STRING);

        $result = [
            'format' => self::OUTPUT_FORMAT,
            'schema_version' => '1.0.0',
            'algorithm_id' => 'AL-AR04-272',
            'stage' => 'AL-122-07_08_TYPED_CANDIDATE_AND_COMPARISON_PREFLIGHT',
            'parent_intake' => [
                'format' => $intake['format'],
                'algorithm_id' => $intake['algorithm_id'],
                'intake_sha256' => $intake['intake_sha256'],
                'intake_case_id' => $intakeCaseId,
                'status' => $case['status'],
            ],
            'residual_evidence' => $residual,
            'candidate_registry' => $candidates,
            'comparison_protocol' => $protocol,
            'candidate_count' => count($candidates),
            'candidate_model_count' => count($protocol['candidate_models']),
            'candidate_ids' => $candidateIds,
            'candidate_model_ids' => $modelIds,
            'preflight_status' => 'READY_FOR_GOVERNED_AL122_07_08_REVIEW',
            'execution_status' => 'NOT_EXECUTED',
            'comparison_status' => 'NOT_COMPUTED',
            'candidate_status' => 'PROPOSAL_ONLY',
            'epistemic_boundaries' => [
                'latent_factor_discovered' => false,
                'latent_factor_exists' => 'NOT_ESTABLISHED',
                'candidate_is_observed_entity' => false,
                'statistical_dependence_established_by_this_compiler' => false,
                'causal_structure_identified' => false,
                'model_fitted' => false,
                'comparison_score_computed' => false,
                'models_ranked' => false,
                'holdout_used_for_candidate_generation' => false,
                'experiment_selected' => false,
                'authorization_granted' => false,
                'active_model_mutated' => false,
                'knowledge_promoted' => false,
            ],
            'required_reviews' => [
                'AL-122-07_CANDIDATE_AND_CAUSAL_ALTERNATIVE_REVIEW',
                'AL-122-08_MODEL_COMPARISON_PROTOCOL_REVIEW',
                'AL-130_DISCREPANCY_AND_RESIDUAL_REVIEW',
                'AL-131_HYPOTHESIS_PROVENANCE_AND_GOVERNANCE_REVIEW',
                'AL-041_SCIENTIFIC_MODEL_ADEQUACY_REVIEW',
            ],
            'conditional_downstream' => [
                'AL-164' => 'ONLY_AFTER_CANDIDATE_AND_OBSERVATION_TRANSITION_MODEL_CONTRACT_EXIST',
                'AL-210' => 'WHEN_SHARED_MULTI_METHOD_MEASUREMENT_CONSTRUCT_IS_CLAIMED',
                'AL-091_AL-129' => 'ONLY_FOR_GOVERNED_DISCRIMINATING_MEASUREMENT_OR_INTERVENTION_PLANNING',
            ],
            'limitations' => [
                'PREFLIGHT_VALIDATES_CONTRACTS_NOT_SCIENTIFIC_TRUTH',
                'RESIDUAL_PATTERN_REQUIRES_INDEPENDENT_STATISTICAL_AND_DOMAIN_REVIEW',
                'CANDIDATE_REGISTRY_IS_NOT_A_DISCOVERY_RESULT',
                'A_SCORE_IS_NOT_A_PROBABILITY_OF_REAL_WORLD_EXISTENCE',
                'OBSERVATIONAL_EQUIVALENCE_MUST_BE_PRESERVED',
                'MODEL_CLASS_INCOMPLETENESS_REMAINS_POSSIBLE',
                'HASH_INTEGRITY_IS_NOT_A_DIGITAL_SIGNATURE_OR_EXECUTION_ATTESTATION',
            ],
        ];
        $result['preflight_sha256'] = hash('sha256', $this->canonicalJson($result));
        return $result;
    }

    private function verifyIntake(array $intake, string $caseId): array
    {
        if (trim($caseId) === '' || ($intake['format'] ?? null) !== self::INTAKE_FORMAT
            || ($intake['algorithm_id'] ?? null) !== 'AL-AR04-271') {
            throw new InvalidArgumentException('AL272_PARENT_INTAKE_INVALID');
        }
        $digest = $intake['intake_sha256'] ?? null;
        if (!is_string($digest) || preg_match('/^[a-f0-9]{64}$/D', $digest) !== 1) {
            throw new InvalidArgumentException('AL272_PARENT_INTAKE_DIGEST_INVALID');
        }
        $unsigned = $intake;
        unset($unsigned['intake_sha256']);
        if (!hash_equals(hash('sha256', $this->canonicalJson($unsigned)), $digest)) {
            throw new InvalidArgumentException('AL272_PARENT_INTAKE_DIGEST_MISMATCH');
        }
        $cases = $intake['intake_cases'] ?? null;
        if (!is_array($cases) || !array_is_list($cases)) {
            throw new InvalidArgumentException('AL272_PARENT_INTAKE_CASES_INVALID');
        }
        foreach ($cases as $case) {
            if (!is_array($case) || ($case['intake_case_id'] ?? null) !== $caseId) {
                continue;
            }
            if (($case['status'] ?? null) !== 'READY_FOR_AL122_REVIEW_ONLY') {
                throw new InvalidArgumentException('AL272_INTAKE_CASE_NOT_READY_FOR_AL122');
            }
            if (($case['latent_factor_status'] ?? null) !== 'NOT_ESTABLISHED_BY_AL270_COVERAGE_GAP') {
                throw new InvalidArgumentException('AL272_INTAKE_EPISTEMIC_STATUS_INVALID');
            }
            return $case;
        }
        throw new InvalidArgumentException('AL272_INTAKE_CASE_NOT_FOUND');
    }

    private function validateResidualEvidence(array $case, array $evidence): array
    {
        foreach (['evidence_id', 'evidence_version', 'residual_formula_ref',
            'baseline_model_id', 'baseline_model_version', 'noise_baseline_ref',
            'residual_feature_report_ref', 'common_dependence_assessment_ref',
            'measurement_audit_ref', 'selection_audit_ref'] as $field) {
            $this->requireString($evidence, $field, 'AL272_RESIDUAL_EVIDENCE_FIELD_REQUIRED_' . strtoupper($field));
        }
        if (($evidence['case_id'] ?? null) !== $case['intake_case_id']) {
            throw new InvalidArgumentException('AL272_RESIDUAL_CASE_ID_MISMATCH');
        }
        if (($evidence['residual_status'] ?? null) !== 'VERIFIED_REPRODUCIBLE') {
            throw new InvalidArgumentException('AL272_RESIDUALS_NOT_VERIFIED_REPRODUCIBLE');
        }
        if (($evidence['residual_pattern_status'] ?? null) !== 'ASSESSED_PATTERN') {
            throw new InvalidArgumentException('AL272_RESIDUAL_PATTERN_NOT_ASSESSED_OR_ABSENT');
        }
        if (($evidence['common_dependence_status'] ?? null) !== 'ASSESSED_SHARED_DEPENDENCE') {
            throw new InvalidArgumentException('AL272_COMMON_DEPENDENCE_NOT_ESTABLISHED_FOR_CANDIDATE_INTAKE');
        }
        if (($evidence['measurement_audit_status'] ?? null) !== 'ASSESSED_NO_BLOCKING_ARTIFACT'
            || ($evidence['selection_audit_status'] ?? null) !== 'ASSESSED_NO_BLOCKING_SELECTION') {
            throw new InvalidArgumentException('AL272_MEASUREMENT_OR_SELECTION_AUDIT_NOT_CLEARED');
        }
        $records = $evidence['residual_records'] ?? null;
        if (!is_array($records) || !array_is_list($records) || $records === []) {
            throw new InvalidArgumentException('AL272_RESIDUAL_RECORDS_REQUIRED');
        }
        $expectedObservationIds = $case['observation_ids'] ?? [];
        $expectedDimensions = [];
        foreach (($case['observed_dimensions'] ?? []) as $dimension) {
            $expectedDimensions[$dimension['variable_id']] = $dimension;
        }
        $seen = [];
        $residualIds = [];
        $variables = [];
        $recordHashes = [];
        foreach ($records as $record) {
            if (!is_array($record)) {
                throw new InvalidArgumentException('AL272_RESIDUAL_RECORD_INVALID');
            }
            foreach (['residual_id', 'observation_id', 'variable_id', 'unit',
                'time_key', 'formula_ref'] as $field) {
                $this->requireString($record, $field, 'AL272_RESIDUAL_RECORD_FIELD_REQUIRED_' . strtoupper($field));
            }
            $id = $record['residual_id'];
            if (isset($seen[$id])) {
                throw new InvalidArgumentException('AL272_DUPLICATE_RESIDUAL_ID');
            }
            $seen[$id] = true;
            if (!in_array($record['observation_id'], $expectedObservationIds, true)) {
                throw new InvalidArgumentException('AL272_RESIDUAL_OBSERVATION_OUTSIDE_INTAKE');
            }
            if (!isset($expectedDimensions[$record['variable_id']])
                || $expectedDimensions[$record['variable_id']]['unit'] !== $record['unit']) {
                throw new InvalidArgumentException('AL272_RESIDUAL_VARIABLE_OR_UNIT_MISMATCH');
            }
            if (!is_int($record['time_order'] ?? null) && !is_float($record['time_order'] ?? null)) {
                throw new InvalidArgumentException('AL272_RESIDUAL_TIME_ORDER_REQUIRED');
            }
            if (!is_finite((float) $record['time_order'])) {
                throw new InvalidArgumentException('AL272_RESIDUAL_TIME_ORDER_INVALID');
            }
            if (!is_int($record['value'] ?? null) && !is_float($record['value'] ?? null)) {
                throw new InvalidArgumentException('AL272_RESIDUAL_VALUE_REQUIRED');
            }
            if (!is_finite((float) $record['value'])) {
                throw new InvalidArgumentException('AL272_RESIDUAL_VALUE_INVALID');
            }
            if (($record['formula_ref'] ?? null) !== $evidence['residual_formula_ref']) {
                throw new InvalidArgumentException('AL272_RESIDUAL_FORMULA_REF_MISMATCH');
            }
            $refs = $record['evidence_refs'] ?? null;
            if (!is_array($refs) || !array_is_list($refs) || $refs === []) {
                throw new InvalidArgumentException('AL272_RESIDUAL_EVIDENCE_REFS_REQUIRED');
            }
            foreach ($refs as $ref) {
                if (!is_string($ref) || trim($ref) === '') {
                    throw new InvalidArgumentException('AL272_RESIDUAL_EVIDENCE_REF_INVALID');
                }
            }
            $residualIds[] = $id;
            $variables[$record['variable_id']] = true;
            $recordHashes[] = $record;
        }
        if (count($variables) < 2) {
            throw new InvalidArgumentException('AL272_RESIDUAL_MULTIVARIABLE_EVIDENCE_REQUIRED');
        }
        foreach (array_keys($expectedDimensions) as $variableId) {
            if (!isset($variables[$variableId])) {
                throw new InvalidArgumentException('AL272_RESIDUAL_DIMENSION_COVERAGE_INCOMPLETE');
            }
        }
        usort($recordHashes, static fn (array $a, array $b): int => strcmp($a['residual_id'], $b['residual_id']));
        $computed = hash('sha256', $this->canonicalJson($recordHashes));
        $declared = $evidence['residual_set_sha256'] ?? null;
        if (!is_string($declared) || !hash_equals($computed, $declared)) {
            throw new InvalidArgumentException('AL272_RESIDUAL_SET_DIGEST_MISMATCH');
        }
        $refs = [];
        foreach (['raw_forecast_refs', 'raw_observation_refs', 'domain_context_refs'] as $field) {
            $refs[$field] = $this->validateRefList($evidence[$field] ?? null, 'AL272_' . strtoupper($field) . '_REQUIRED');
        }
        sort($residualIds, SORT_STRING);
        $variableIds = array_keys($variables);
        sort($variableIds, SORT_STRING);
        return [
            'evidence_id' => $evidence['evidence_id'],
            'evidence_version' => $evidence['evidence_version'],
            'residual_set_sha256' => $computed,
            'residual_pattern_status' => $evidence['residual_pattern_status'],
            'common_dependence_status' => $evidence['common_dependence_status'],
            'measurement_audit_status' => $evidence['measurement_audit_status'],
            'selection_audit_status' => $evidence['selection_audit_status'],
            'residual_formula_ref' => $evidence['residual_formula_ref'],
            'baseline_model_id' => $evidence['baseline_model_id'],
            'baseline_model_version' => $evidence['baseline_model_version'],
            'noise_baseline_ref' => $evidence['noise_baseline_ref'],
            'residual_feature_report_ref' => $evidence['residual_feature_report_ref'],
            'common_dependence_assessment_ref' => $evidence['common_dependence_assessment_ref'],
            'measurement_audit_ref' => $evidence['measurement_audit_ref'],
            'selection_audit_ref' => $evidence['selection_audit_ref'],
            'residual_count' => count($records),
            'residual_ids' => $residualIds,
            'variable_ids' => $variableIds,
            'raw_forecast_refs' => $refs['raw_forecast_refs'],
            'raw_observation_refs' => $refs['raw_observation_refs'],
            'domain_context_refs' => $refs['domain_context_refs'],
            'scientific_dependence_verdict' => 'NOT_REASSESSED_BY_AL272',
        ];
    }

    private function validateCandidates(array $case, array $residual, array $registry): array
    {
        if (!array_is_list($registry) || $registry === []) {
            throw new InvalidArgumentException('AL272_CANDIDATE_REGISTRY_REQUIRED');
        }
        $seen = [];
        $normalized = [];
        foreach ($registry as $candidate) {
            if (!is_array($candidate)) {
                throw new InvalidArgumentException('AL272_CANDIDATE_RECORD_INVALID');
            }
            foreach (['candidate_id', 'candidate_version', 'candidate_type',
                'representation_kind', 'candidate_statement', 'derivation_trace_ref',
                'temporal_relation', 'temporal_evidence_ref'] as $field) {
                $this->requireString($candidate, $field, 'AL272_CANDIDATE_FIELD_REQUIRED_' . strtoupper($field));
            }
            $id = $candidate['candidate_id'];
            if (isset($seen[$id])) {
                throw new InvalidArgumentException('AL272_DUPLICATE_CANDIDATE_ID');
            }
            $seen[$id] = true;
            if (!in_array($candidate['candidate_type'], self::CANDIDATE_TYPES, true)
                || !in_array($candidate['representation_kind'], self::REPRESENTATION_KINDS, true)
                || !in_array($candidate['temporal_relation'], self::TEMPORAL_RELATIONS, true)) {
                throw new InvalidArgumentException('AL272_CANDIDATE_ENUM_INVALID');
            }
            if (trim($candidate['candidate_statement']) === '') {
                throw new InvalidArgumentException('AL272_CANDIDATE_STATEMENT_EMPTY');
            }
            $targetIds = $this->validateRefList($candidate['target_variable_ids'] ?? null, 'AL272_CANDIDATE_TARGET_VARIABLES_REQUIRED', true);
            sort($targetIds, SORT_STRING);
            if (count($targetIds) < 2) {
                throw new InvalidArgumentException('AL272_CANDIDATE_REQUIRES_TWO_TARGET_VARIABLES');
            }
            foreach ($targetIds as $targetId) {
                if (!in_array($targetId, $residual['variable_ids'], true)) {
                    throw new InvalidArgumentException('AL272_CANDIDATE_TARGET_OUTSIDE_RESIDUAL_SET');
                }
            }
            $domainRefs = $this->validateRefList($candidate['domain_basis_refs'] ?? null, 'AL272_CANDIDATE_DOMAIN_BASIS_REQUIRED');
            $evidenceRefs = $this->validateRefList($candidate['evidence_refs'] ?? null, 'AL272_CANDIDATE_EVIDENCE_REFS_REQUIRED');
            $assumptions = $candidate['assumptions'] ?? null;
            if (!is_array($assumptions) || !array_is_list($assumptions) || $assumptions === []) {
                throw new InvalidArgumentException('AL272_CANDIDATE_ASSUMPTIONS_REQUIRED');
            }
            foreach ($assumptions as $assumption) {
                if (!is_array($assumption) || !is_string($assumption['assumption_id'] ?? null)
                    || !is_string($assumption['statement'] ?? null) || trim($assumption['statement']) === '') {
                    throw new InvalidArgumentException('AL272_CANDIDATE_ASSUMPTION_INVALID');
                }
                $this->validateRefList($assumption['evidence_refs'] ?? null, 'AL272_CANDIDATE_ASSUMPTION_EVIDENCE_REQUIRED');
            }
            $paths = $candidate['proposed_influence_paths'] ?? null;
            if (!is_array($paths) || !array_is_list($paths) || count($paths) < 2) {
                throw new InvalidArgumentException('AL272_CANDIDATE_INFLUENCE_PATHS_REQUIRED');
            }
            $pathTargets = [];
            foreach ($paths as $path) {
                if (!is_array($path) || !is_string($path['target_variable_id'] ?? null)
                    || !is_string($path['path_statement'] ?? null) || trim($path['path_statement']) === ''
                    || !is_string($path['path_basis_ref'] ?? null) || trim($path['path_basis_ref']) === '') {
                    throw new InvalidArgumentException('AL272_CANDIDATE_INFLUENCE_PATH_INVALID');
                }
                if (!in_array($path['target_variable_id'], $targetIds, true)) {
                    throw new InvalidArgumentException('AL272_CANDIDATE_INFLUENCE_TARGET_MISMATCH');
                }
                if (isset($pathTargets[$path['target_variable_id']])) {
                    throw new InvalidArgumentException('AL272_DUPLICATE_CANDIDATE_INFLUENCE_TARGET');
                }
                if (isset($pathTargets[$path['target_variable_id']])) {
                    throw new InvalidArgumentException('AL272_DUPLICATE_CANDIDATE_INFLUENCE_TARGET');
                }
                $pathTargets[$path['target_variable_id']] = true;
            }
            foreach ($targetIds as $targetId) {
                if (!isset($pathTargets[$targetId])) {
                    throw new InvalidArgumentException('AL272_CANDIDATE_INFLUENCE_PATH_COVERAGE_INCOMPLETE');
                }
            }
            $implications = $candidate['falsifiable_implications'] ?? null;
            if (!is_array($implications) || !array_is_list($implications) || $implications === []) {
                throw new InvalidArgumentException('AL272_CANDIDATE_FALSIFIABLE_IMPLICATIONS_REQUIRED');
            }
            $normalizedImplications = [];
            $implicationIds = [];
            foreach ($implications as $implication) {
                if (!is_array($implication) || !is_string($implication['implication_id'] ?? null)
                    || !is_string($implication['target_variable_id'] ?? null)
                    || !in_array($implication['expected_relation'] ?? null, self::FALSIFIABLE_RELATIONS, true)
                    || !is_string($implication['falsification_condition'] ?? null)
                    || trim($implication['falsification_condition']) === ''
                    || !is_string($implication['observable_outcome_ref'] ?? null)
                    || trim($implication['observable_outcome_ref']) === '') {
                    throw new InvalidArgumentException('AL272_CANDIDATE_FALSIFIABLE_IMPLICATION_INVALID');
                }
                if (!in_array($implication['target_variable_id'], $targetIds, true)) {
                    throw new InvalidArgumentException('AL272_CANDIDATE_IMPLICATION_TARGET_MISMATCH');
                }
                if (isset($implicationIds[$implication['implication_id']])) {
                    throw new InvalidArgumentException('AL272_DUPLICATE_CANDIDATE_IMPLICATION_ID');
                }
                $implicationIds[$implication['implication_id']] = true;
                $normalizedImplications[] = [
                    'implication_id' => $implication['implication_id'],
                    'target_variable_id' => $implication['target_variable_id'],
                    'expected_relation' => $implication['expected_relation'],
                    'falsification_condition' => $implication['falsification_condition'],
                    'observable_outcome_ref' => $implication['observable_outcome_ref'],
                ];
            }
            usort($normalizedImplications, static fn (array $a, array $b): int => strcmp($a['implication_id'], $b['implication_id']));
            $normalizedAssumptions = [];
            $assumptionIds = [];
            foreach ($assumptions as $assumption) {
                if (isset($assumptionIds[$assumption['assumption_id']])) {
                    throw new InvalidArgumentException('AL272_DUPLICATE_CANDIDATE_ASSUMPTION_ID');
                }
                $assumptionIds[$assumption['assumption_id']] = true;
                $assumption['evidence_refs'] = $this->validateRefList($assumption['evidence_refs'] ?? null, 'AL272_CANDIDATE_ASSUMPTION_EVIDENCE_REQUIRED');
                $normalizedAssumptions[] = $assumption;
            }
            usort($normalizedAssumptions, static fn (array $a, array $b): int => strcmp($a['assumption_id'], $b['assumption_id']));
            $normalizedPaths = $paths;
            usort($normalizedPaths, static fn (array $a, array $b): int => strcmp($a['target_variable_id'] . '|' . $a['path_basis_ref'], $b['target_variable_id'] . '|' . $b['path_basis_ref']));
            $normalized[] = [
                'candidate_id' => $id,
                'candidate_version' => $candidate['candidate_version'],
                'candidate_type' => $candidate['candidate_type'],
                'representation_kind' => $candidate['representation_kind'],
                'candidate_statement' => $candidate['candidate_statement'],
                'target_variable_ids' => $targetIds,
                'derivation_trace_ref' => $candidate['derivation_trace_ref'],
                'domain_basis_refs' => $domainRefs,
                'evidence_refs' => $evidenceRefs,
                'temporal_position' => [
                    'relation' => $candidate['temporal_relation'],
                    'evidence_ref' => $candidate['temporal_evidence_ref'],
                ],
                'proposed_influence_paths' => $normalizedPaths,
                'assumptions' => $normalizedAssumptions,
                'falsifiable_implications' => $normalizedImplications,
                'ontological_commitment' => 'NOT_ESTABLISHED',
                'status' => 'PROPOSAL_ONLY',
            ];
        }
        usort($normalized, static fn (array $a, array $b): int => strcmp($a['candidate_id'], $b['candidate_id']));
        return $normalized;
    }

    private function validateComparisonProtocol(
        array $case,
        array $residual,
        array $candidates,
        array $protocol
    ): array {
        foreach (['protocol_id', 'protocol_version', 'target_id', 'model_class_ref',
            'preprocessing_ref', 'loss_ref', 'preregistration_ref', 'split_manifest_ref',
            'overlap_audit_ref'] as $field) {
            $this->requireString($protocol, $field, 'AL272_COMPARISON_PROTOCOL_FIELD_REQUIRED_' . strtoupper($field));
        }
        if (($protocol['preregistered_before_comparison'] ?? null) !== true
            || ($protocol['candidate_generation_used_holdout'] ?? null) !== false
            || ($protocol['holdout_frozen_before_candidate_generation'] ?? null) !== true
            || ($protocol['holdout_sealed_until_final_evaluation'] ?? null) !== true) {
            throw new InvalidArgumentException('AL272_COMPARISON_PREREGISTRATION_OR_HOLDOUT_INVALID');
        }
        if (($protocol['residual_set_sha256'] ?? null) !== $residual['residual_set_sha256']) {
            throw new InvalidArgumentException('AL272_COMPARISON_RESIDUAL_SET_MISMATCH');
        }
        $observedIds = $residual['variable_ids'];
        $baseline = $protocol['baseline_model'] ?? null;
        if (!is_array($baseline)) {
            throw new InvalidArgumentException('AL272_BASELINE_MODEL_REQUIRED');
        }
        $this->validateModelSpec($baseline, $protocol, $residual, $observedIds, true);
        $baseline['observed_variable_ids'] = $this->validateRefList($baseline['observed_variable_ids'] ?? null, 'AL272_MODEL_VARIABLES_REQUIRED');
        $baseline['assumption_refs'] = $this->validateRefList($baseline['assumption_refs'] ?? null, 'AL272_MODEL_ASSUMPTIONS_REQUIRED');
        $baseline['candidate_ids'] = [];
        $candidateModels = $protocol['candidate_models'] ?? null;
        if (!is_array($candidateModels) || !array_is_list($candidateModels) || $candidateModels === []) {
            throw new InvalidArgumentException('AL272_CANDIDATE_MODELS_REQUIRED');
        }
        $candidateById = [];
        foreach ($candidates as $candidate) $candidateById[$candidate['candidate_id']] = true;
        $seenModelIds = [$baseline['model_id'] => true];
        $coveredCandidates = [];
        $models = [];
        foreach ($candidateModels as $model) {
            if (!is_array($model)) {
                throw new InvalidArgumentException('AL272_CANDIDATE_MODEL_INVALID');
            }
            $this->validateModelSpec($model, $protocol, $residual, $observedIds, false);
            if (isset($seenModelIds[$model['model_id']])) {
                throw new InvalidArgumentException('AL272_DUPLICATE_MODEL_ID');
            }
            $seenModelIds[$model['model_id']] = true;
            $ids = $model['candidate_ids'] ?? null;
            if (!is_array($ids) || !array_is_list($ids) || $ids === []) {
                throw new InvalidArgumentException('AL272_MODEL_CANDIDATE_IDS_REQUIRED');
            }
            foreach ($ids as $id) {
                if (!is_string($id) || !isset($candidateById[$id])) {
                    throw new InvalidArgumentException('AL272_MODEL_REFERENCES_UNKNOWN_CANDIDATE');
                }
                $coveredCandidates[$id] = true;
            }
            if (count(array_unique($ids, SORT_STRING)) !== count($ids)) {
                throw new InvalidArgumentException('AL272_DUPLICATE_MODEL_CANDIDATE_ID');
            }
            $model['candidate_ids'] = array_values($ids);
            sort($model['candidate_ids'], SORT_STRING);
            $model['observed_variable_ids'] = $this->validateRefList($model['observed_variable_ids'] ?? null, 'AL272_MODEL_VARIABLES_REQUIRED');
            $model['assumption_refs'] = $this->validateRefList($model['assumption_refs'] ?? null, 'AL272_MODEL_ASSUMPTIONS_REQUIRED');
            $models[] = $model;
        }
        foreach (array_keys($candidateById) as $id) {
            if (!isset($coveredCandidates[$id])) {
                throw new InvalidArgumentException('AL272_CANDIDATE_WITHOUT_COMPARISON_MODEL');
            }
        }
        $criteria = $protocol['comparison_criteria'] ?? null;
        if (!is_array($criteria) || !array_is_list($criteria) || $criteria === []) {
            throw new InvalidArgumentException('AL272_COMPARISON_CRITERIA_REQUIRED');
        }
        $normalizedCriteria = [];
        $criterionIds = [];
        foreach ($criteria as $criterion) {
            if (!is_array($criterion) || !is_string($criterion['criterion_id'] ?? null)
                || !is_string($criterion['method'] ?? null)
                || !in_array($criterion['method'], self::COMPARISON_METHODS, true)
                || !is_string($criterion['method_spec_ref'] ?? null)
                || !is_string($criterion['intended_interpretation'] ?? null)
                || trim($criterion['intended_interpretation']) === '') {
                throw new InvalidArgumentException('AL272_COMPARISON_CRITERION_INVALID');
            }
            if (isset($criterionIds[$criterion['criterion_id']])) {
                throw new InvalidArgumentException('AL272_DUPLICATE_CRITERION_ID');
            }
            $criterionIds[$criterion['criterion_id']] = true;
            $assumptions = $this->validateRefList($criterion['assumption_refs'] ?? null, 'AL272_CRITERION_ASSUMPTIONS_REQUIRED');
            if ($criterion['method'] === 'MDL') {
                $this->requireString($criterion, 'encoding_ref', 'AL272_MDL_ENCODING_REF_REQUIRED');
                $this->requireString($criterion, 'complexity_penalty_ref', 'AL272_MDL_COMPLEXITY_PENALTY_REF_REQUIRED');
            } elseif ($criterion['method'] === 'BAYESIAN_SCORE') {
                $this->requireString($criterion, 'prior_ref', 'AL272_BAYESIAN_PRIOR_REF_REQUIRED');
                $this->requireString($criterion, 'likelihood_ref', 'AL272_BAYESIAN_LIKELIHOOD_REF_REQUIRED');
            } elseif (in_array($criterion['method'], ['PREDICTIVE_LOG_SCORE', 'CROSS_VALIDATION'], true)) {
                $this->requireString($criterion, 'evaluation_metric_ref', 'AL272_PREDICTIVE_METRIC_REF_REQUIRED');
                $this->requireString($criterion, 'split_strategy_ref', 'AL272_SPLIT_STRATEGY_REF_REQUIRED');
            }
            $normalizedCriteria[] = [
                'criterion_id' => $criterion['criterion_id'],
                'method' => $criterion['method'],
                'method_spec_ref' => $criterion['method_spec_ref'],
                'intended_interpretation' => $criterion['intended_interpretation'],
                'assumption_refs' => $assumptions,
                'method_parameters' => $this->methodParameters($criterion),
            ];
        }
        usort($normalizedCriteria, static fn (array $a, array $b): int => strcmp($a['criterion_id'], $b['criterion_id']));
        usort($models, static fn (array $a, array $b): int => strcmp($a['model_id'], $b['model_id']));
        return [
            'protocol_id' => $protocol['protocol_id'],
            'protocol_version' => $protocol['protocol_version'],
            'target_id' => $protocol['target_id'],
            'model_class_ref' => $protocol['model_class_ref'],
            'preprocessing_ref' => $protocol['preprocessing_ref'],
            'loss_ref' => $protocol['loss_ref'],
            'preregistration_ref' => $protocol['preregistration_ref'],
            'split_manifest_ref' => $protocol['split_manifest_ref'],
            'overlap_audit_ref' => $protocol['overlap_audit_ref'],
            'residual_set_sha256' => $protocol['residual_set_sha256'],
            'baseline_model' => $baseline,
            'candidate_models' => $models,
            'comparison_criteria' => $normalizedCriteria,
            'holdout_controls' => [
                'preregistered_before_comparison' => true,
                'candidate_generation_used_holdout' => false,
                'holdout_frozen_before_candidate_generation' => true,
                'holdout_sealed_until_final_evaluation' => true,
            ],
        ];
    }

    private function validateModelSpec(array $model, array $protocol, array $residual, array $observedIds, bool $baseline): void
    {
        foreach (['model_id', 'model_version', 'target_id', 'model_class_ref',
            'preprocessing_ref', 'loss_ref', 'parameter_constraints_ref'] as $field) {
            $this->requireString($model, $field, 'AL272_MODEL_FIELD_REQUIRED_' . strtoupper($field));
        }
        if ($model['target_id'] !== $protocol['target_id']
            || $model['model_class_ref'] !== $protocol['model_class_ref']
            || $model['preprocessing_ref'] !== $protocol['preprocessing_ref']
            || $model['loss_ref'] !== $protocol['loss_ref']
            || ($model['residual_set_sha256'] ?? null) !== $residual['residual_set_sha256']) {
            throw new InvalidArgumentException('AL272_MODELS_NOT_COMPARABLE_ON_COMMON_TARGET_AND_DATA');
        }
        $variables = $this->validateRefList($model['observed_variable_ids'] ?? null, 'AL272_MODEL_VARIABLES_REQUIRED');
        sort($variables, SORT_STRING);
        if ($variables !== $observedIds) {
            throw new InvalidArgumentException('AL272_MODEL_OBSERVED_VARIABLE_SET_MISMATCH');
        }
        if ($baseline) {
            if (($model['contains_latent_factor'] ?? null) !== false
                || ($model['candidate_ids'] ?? []) !== []) {
                throw new InvalidArgumentException('AL272_BASELINE_MUST_HAVE_NO_LATENT_FACTOR');
            }
        } elseif (($model['contains_latent_factor'] ?? null) !== true) {
            throw new InvalidArgumentException('AL272_CANDIDATE_MODEL_MUST_DECLARE_LATENT_FACTOR');
        }
        $this->validateRefList($model['assumption_refs'] ?? null, 'AL272_MODEL_ASSUMPTIONS_REQUIRED');
    }

    private function methodParameters(array $criterion): array
    {
        $fields = match ($criterion['method']) {
            'MDL' => ['encoding_ref', 'complexity_penalty_ref'],
            'BAYESIAN_SCORE' => ['prior_ref', 'likelihood_ref'],
            'PREDICTIVE_LOG_SCORE', 'CROSS_VALIDATION' => ['evaluation_metric_ref', 'split_strategy_ref'],
            default => ['method_parameters_ref'],
        };
        $result = [];
        foreach ($fields as $field) {
            $this->requireString($criterion, $field, 'AL272_METHOD_PARAMETER_REQUIRED_' . strtoupper($field));
            $result[$field] = $criterion[$field];
        }
        return $result;
    }

    private function validateRefList(mixed $value, string $error, bool $rejectDuplicates = false): array
    {
        if (!is_array($value) || !array_is_list($value) || $value === []) {
            throw new InvalidArgumentException($error);
        }
        foreach ($value as $ref) {
            if (!is_string($ref) || trim($ref) === '') {
                throw new InvalidArgumentException('AL272_REFERENCE_INVALID');
            }
        }
        $unique = array_values(array_unique($value));
        if ($rejectDuplicates && count($unique) !== count($value)) {
            throw new InvalidArgumentException('AL272_DUPLICATE_REFERENCE_IN_LIST');
        }
        $value = $unique;
        sort($value, SORT_STRING);
        return $value;
    }

    private function requireString(array $record, string $field, string $error): void
    {
        if (!is_string($record[$field] ?? null) || trim($record[$field]) === '') {
            throw new InvalidArgumentException($error);
        }
    }

    private function canonicalJson(mixed $value): string
    {
        $json = json_encode($this->sortRecursively($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        if (!is_string($json)) {
            throw new InvalidArgumentException('AL272_CANONICAL_JSON_FAILED');
        }
        return $json;
    }

    private function sortRecursively(mixed $value): mixed
    {
        if (!is_array($value)) return $value;
        if (!array_is_list($value)) ksort($value, SORT_STRING);
        foreach ($value as $key => $child) $value[$key] = $this->sortRecursively($child);
        return $value;
    }
}
