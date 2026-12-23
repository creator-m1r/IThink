<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * AL-AR04-270 — typed model-envelope adequacy and open-world coverage audit.
 *
 * This is a narrow AL-123 integration stage, not a replacement for AL-041.
 * It checks exact-context interval compatibility between supplied observations
 * and explicitly versioned model predictions. It does not estimate parameters,
 * perform statistical goodness-of-fit tests, diagnose causes, or falsify a
 * scientific theory. Existing AL-86 owns causal prediction-error diagnosis;
 * AL-041 owns full research-result interpretation and model-adequacy review.
 */
final class AL123ModelAdequacyAssessor
{
    private const UTILITY_FORMAT = 'ithink.al123-diagnostic-utility-profile/1';
    private const OUTPUT_FORMAT = 'ithink.al123-model-adequacy-assessment/1';
    private const OBSERVATION_GATES = [
        'comparability_status' => ['ASSESSED_COMPARABLE', 'NOT_COMPARABLE', 'UNKNOWN'],
        'measurement_status' => ['VERIFIED_VALID', 'DEFECT_CONFIRMED', 'UNKNOWN'],
        'selection_status' => ['ASSESSED_NO_BLOCKING_SELECTION', 'BLOCKING_SELECTION_CONFIRMED', 'UNKNOWN'],
        'scenario_status' => ['ASSESSED_MATCH', 'DEVIATION_CONFIRMED', 'UNKNOWN'],
    ];
    private const PREDICTION_SCOPE = ['WITHIN_DECLARED_SCOPE', 'OUTSIDE_DECLARED_SCOPE', 'UNKNOWN'];

    /**
     * @param array<string,mixed> $utilityProfile exact AL-269 parent artifact
     * @param list<array<string,mixed>> $observations typed observation records
     * @param list<array<string,mixed>> $modelPredictions versioned model envelopes
     * @param array<string,mixed> $contract explicit open-world assessment contract
     * @return array<string,mixed>
     */
    public function assess(array $utilityProfile, array $observations, array $modelPredictions, array $contract): array
    {
        $this->verifyUtilityProfile($utilityProfile);
        $validatedContract = $this->validateContract($contract);
        if (!array_is_list($observations) || !array_is_list($modelPredictions)) {
            throw new InvalidArgumentException('AL270_INPUT_COLLECTIONS_MUST_BE_LISTS');
        }

        $predictionIndex = $this->indexPredictions($modelPredictions, $validatedContract);
        $seenObservations = [];
        $observationResults = [];
        $candidateIds = [];
        foreach ($utilityProfile['candidate_profiles'] as $profile) {
            $id = $profile['candidate_id'] ?? null;
            if (!is_string($id) || $id === '' || isset($candidateIds[$id])) {
                throw new InvalidArgumentException('AL270_PARENT_CANDIDATE_ID_INVALID_OR_DUPLICATE');
            }
            $candidateIds[$id] = true;
        }

        foreach ($predictionIndex as $prediction) {
            if (!isset($candidateIds[$prediction['candidate_id']])) {
                throw new InvalidArgumentException('AL270_PREDICTION_CANDIDATE_OUTSIDE_PARENT');
            }
        }

        foreach ($observations as $observation) {
            if (!is_array($observation)) {
                throw new InvalidArgumentException('AL270_OBSERVATION_RECORD_INVALID');
            }
            $id = $observation['observation_id'] ?? null;
            $candidateId = $observation['candidate_id'] ?? null;
            if (!is_string($id) || $id === '' || isset($seenObservations[$id])) {
                throw new InvalidArgumentException('AL270_OBSERVATION_ID_INVALID_OR_DUPLICATE');
            }
            if (!is_string($candidateId) || !isset($candidateIds[$candidateId])) {
                throw new InvalidArgumentException('AL270_OBSERVATION_CANDIDATE_OUTSIDE_PARENT');
            }
            $seenObservations[$id] = true;
            $observationResults[] = $this->assessObservation($observation, $predictionIndex, $validatedContract);
        }

        usort($observationResults, static fn (array $a, array $b): int => strcmp($a['observation_id'], $b['observation_id']));
        $candidateResults = [];
        foreach (array_keys($candidateIds) as $candidateId) {
            $items = array_values(array_filter(
                $observationResults,
                static fn (array $item): bool => $item['candidate_id'] === $candidateId
            ));
            $unexplained = count(array_filter($items, static fn (array $item): bool =>
                $item['status'] === 'UNEXPLAINED_BY_ALL_DECLARED_IN_SCOPE_MODELS'
            ));
            $compatible = count(array_filter($items, static fn (array $item): bool =>
                $item['status'] === 'AT_LEAST_ONE_MODEL_COMPATIBLE'
            ));
            $blocked = count(array_filter($items, static fn (array $item): bool =>
                in_array($item['status'], [
                    'BLOCKED_NON_COMPARABLE',
                    'BLOCKED_MEASUREMENT_DEFECT',
                    'BLOCKED_SELECTION',
                    'BLOCKED_SCENARIO_DEVIATION',
                ], true)
            ));
            $outside = count(array_filter($items, static fn (array $item): bool =>
                $item['status'] === 'OUTSIDE_DECLARED_APPLICABILITY'
            ));
            $unresolved = count($items) - $unexplained - $compatible - $blocked - $outside;
            $status = $unexplained > 0
                ? 'MODEL_SET_COVERAGE_GAP_DETECTED'
                : ($items === []
                    ? 'NOT_ASSESSED_NO_OBSERVATIONS'
                    : (($unresolved + $blocked + $outside) > 0
                        ? 'MODEL_ADEQUACY_REMAINS_UNRESOLVED'
                        : 'NO_UNEXPLAINED_OBSERVATION_DETECTED_IN_ASSESSED_SET'));
            $candidateResults[] = [
                'candidate_id' => $candidateId,
                'status' => $status,
                'observation_count' => count($items),
                'compatible_observation_count' => $compatible,
                'unexplained_observation_count' => $unexplained,
                'blocked_observation_count' => $blocked,
                'outside_applicability_observation_count' => $outside,
                'unresolved_observation_count' => $unresolved,
                'observation_ids' => array_column($items, 'observation_id'),
                'interpretation' => 'DESCRIPTIVE_COVERAGE_ONLY; NOT A SCIENTIFIC VERDICT OR HYPOTHESIS TRUTH ESTIMATE',
            ];
        }
        usort($candidateResults, static fn (array $a, array $b): int => strcmp($a['candidate_id'], $b['candidate_id']));

        $observationManifest = $observations;
        usort($observationManifest, static fn (array $a, array $b): int => strcmp((string) ($a['observation_id'] ?? ''), (string) ($b['observation_id'] ?? '')));
        $predictionManifest = $modelPredictions;
        usort($predictionManifest, static fn (array $a, array $b): int => strcmp((string) ($a['prediction_id'] ?? ''), (string) ($b['prediction_id'] ?? '')));

        $result = [
            'format' => self::OUTPUT_FORMAT,
            'schema_version' => '1.0.0',
            'algorithm_id' => 'AL-AR04-270',
            'parent_utility_profile' => [
                'format' => $utilityProfile['format'],
                'utility_profile_sha256' => $utilityProfile['utility_profile_sha256'],
            ],
            'assessment_contract' => $validatedContract,
            'input_manifest' => [
                'observation_set_sha256' => hash('sha256', $this->canonicalJson($observationManifest)),
                'model_prediction_set_sha256' => hash('sha256', $this->canonicalJson($predictionManifest)),
                'observation_count' => count($observations),
                'model_prediction_count' => count($modelPredictions),
            ],
            'observation_results' => $observationResults,
            'candidate_results' => $candidateResults,
            'coverage_semantics' => [
                'compatible' => 'OBSERVED_INTERVAL_INTERSECTS_AT_LEAST_ONE_IN_SCOPE_PREDICTED_INTERVAL; COMPATIBILITY_IS_NOT_CONFIRMATION',
                'unexplained' => 'OBSERVED_INTERVAL_DISJOINT_FROM_EVERY_ASSESSED_IN_SCOPE_PREDICTION; THIS_IS_A_MODEL_SET_COVERAGE_GAP_NOT_PROOF_ALL_HYPOTHESES_ARE_FALSE',
                'outside_applicability' => 'NO_IN_SCOPE_PREDICTION_AVAILABLE; NOT COUNTED AS MODEL_FAILURE',
                'unknown' => 'MISSING_OR_UNRESOLVED_CONTEXT_OR_MODEL_INFORMATION_IS_NOT_CONVERTED_TO_A_NEGATIVE_RESULT',
            ],
            'routing' => [
                'full_scientific_model_adequacy_and_claim_interpretation' => 'AL-041',
                'causal_prediction_error_decomposition' => 'AL-86',
                'latent_cause_measurement_artifact_and_selection_differentiation' => 'AL-122',
                'new_discrepancy_hypothesis_governance' => 'AL-131_AND_AL-123_REVIEW',
                'model_change_candidate_validation' => 'AL-129',
            ],
            'epistemic_boundaries' => [
                'statistical_goodness_of_fit' => 'NOT_COMPUTED',
                'parameter_estimation' => 'NOT_PERFORMED',
                'causal_attribution' => 'NOT_PERFORMED',
                'hypothesis_falsification' => 'NOT_PERFORMED',
                'open_world_completeness' => 'NOT_ESTABLISHED',
                'model_truth' => 'NOT_ESTABLISHED',
                'candidate_ranking_or_selection' => 'NOT_PERFORMED',
                'authorization_granted' => false,
                'experiment_execution' => false,
                'active_model_mutation' => false,
                'knowledge_promotion' => false,
            ],
        ];
        $result['assessment_sha256'] = hash('sha256', $this->canonicalJson($result));
        return $result;
    }

    private function verifyUtilityProfile(array $profile): void
    {
        if (($profile['format'] ?? null) !== self::UTILITY_FORMAT
            || ($profile['algorithm_id'] ?? null) !== 'AL-AR04-269'
            || !is_array($profile['candidate_profiles'] ?? null)
            || !array_is_list($profile['candidate_profiles'])) {
            throw new InvalidArgumentException('AL270_PARENT_UTILITY_PROFILE_INVALID');
        }
        $digest = $profile['utility_profile_sha256'] ?? null;
        if (!is_string($digest) || preg_match('/^[a-f0-9]{64}$/D', $digest) !== 1) {
            throw new InvalidArgumentException('AL270_PARENT_DIGEST_INVALID');
        }
        $without = $profile;
        unset($without['utility_profile_sha256']);
        if (!hash_equals(hash('sha256', $this->canonicalJson($without)), $digest)) {
            throw new InvalidArgumentException('AL270_PARENT_DIGEST_MISMATCH');
        }
    }

    private function validateContract(array $contract): array
    {
        foreach (['assessment_id', 'assessment_version', 'model_set_id', 'model_set_version', 'world_assumption'] as $field) {
            if (!is_string($contract[$field] ?? null) || trim($contract[$field]) === '') {
                throw new InvalidArgumentException('AL270_CONTRACT_FIELD_REQUIRED_' . strtoupper($field));
            }
        }
        if ($contract['world_assumption'] !== 'OPEN_WORLD') {
            throw new InvalidArgumentException('AL270_CLOSED_WORLD_ASSUMPTION_FORBIDDEN');
        }
        $refs = $contract['assessment_basis_refs'] ?? null;
        if (!is_array($refs) || !array_is_list($refs) || $refs === []) {
            throw new InvalidArgumentException('AL270_ASSESSMENT_BASIS_REFS_REQUIRED');
        }
        foreach ($refs as $ref) {
            if (!is_string($ref) || trim($ref) === '') {
                throw new InvalidArgumentException('AL270_ASSESSMENT_BASIS_REF_INVALID');
            }
        }
        return [
            'assessment_id' => $contract['assessment_id'],
            'assessment_version' => $contract['assessment_version'],
            'model_set_id' => $contract['model_set_id'],
            'model_set_version' => $contract['model_set_version'],
            'world_assumption' => 'OPEN_WORLD',
            'assessment_basis_refs' => array_values(array_unique($refs)),
            'probability_model' => 'NOT_SUPPLIED_NOT_REQUIRED_FOR_INTERVAL_COMPATIBILITY',
        ];
    }

    private function indexPredictions(array $predictions, array $contract): array
    {
        $index = [];
        foreach ($predictions as $prediction) {
            if (!is_array($prediction)) {
                throw new InvalidArgumentException('AL270_PREDICTION_RECORD_INVALID');
            }
            foreach (['prediction_id', 'candidate_id', 'hypothesis_id', 'hypothesis_version', 'model_version', 'model_set_id', 'model_set_version', 'prediction_ref', 'variable_id', 'outcome_id', 'unit', 'time_window'] as $field) {
                if (!is_string($prediction[$field] ?? null) || trim($prediction[$field]) === '') {
                    throw new InvalidArgumentException('AL270_PREDICTION_FIELD_REQUIRED_' . strtoupper($field));
                }
            }
            if ($prediction['model_set_id'] !== $contract['model_set_id']
                || $prediction['model_set_version'] !== $contract['model_set_version']) {
                throw new InvalidArgumentException('AL270_PREDICTION_MODEL_SET_VERSION_MISMATCH');
            }
            if (isset($index[$prediction['prediction_id']])) {
                throw new InvalidArgumentException('AL270_DUPLICATE_PREDICTION_ID');
            }
            $scope = $prediction['applicability_status'] ?? null;
            if (!in_array($scope, self::PREDICTION_SCOPE, true)) {
                throw new InvalidArgumentException('AL270_PREDICTION_APPLICABILITY_STATUS_INVALID');
            }
            $interval = $this->validateInterval($prediction['predicted_interval'] ?? null, 'PREDICTED');
            $conditions = $prediction['conditions'] ?? null;
            if (!is_array($conditions) || $conditions === []) {
                throw new InvalidArgumentException('AL270_PREDICTION_CONDITIONS_REQUIRED');
            }
            $index[$prediction['prediction_id']] = [
                'prediction_id' => $prediction['prediction_id'],
                'candidate_id' => $prediction['candidate_id'],
                'hypothesis_id' => $prediction['hypothesis_id'],
                'hypothesis_version' => $prediction['hypothesis_version'],
                'model_version' => $prediction['model_version'],
                'model_set_id' => $prediction['model_set_id'],
                'model_set_version' => $prediction['model_set_version'],
                'variable_id' => $prediction['variable_id'],
                'outcome_id' => $prediction['outcome_id'],
                'unit' => $prediction['unit'],
                'time_window' => $prediction['time_window'],
                'conditions' => $conditions,
                'predicted_interval' => $interval,
                'applicability_status' => $scope,
                'prediction_ref' => $prediction['prediction_ref'],
            ];
        }
        ksort($index, SORT_STRING);
        return $index;
    }

    private function assessObservation(array $observation, array $predictionIndex, array $contract): array
    {
        foreach (['observation_id', 'candidate_id', 'variable_id', 'outcome_id', 'unit', 'time_window'] as $field) {
            if (!is_string($observation[$field] ?? null) || trim($observation[$field]) === '') {
                throw new InvalidArgumentException('AL270_OBSERVATION_FIELD_REQUIRED_' . strtoupper($field));
            }
        }
        $conditions = $observation['conditions'] ?? null;
        if (!is_array($conditions) || $conditions === []) {
            throw new InvalidArgumentException('AL270_OBSERVATION_CONDITIONS_REQUIRED');
        }
        $observed = $this->validateInterval($observation['observed_interval'] ?? null, 'OBSERVED');
        foreach (self::OBSERVATION_GATES as $field => $allowed) {
            if (!in_array($observation[$field] ?? null, $allowed, true)) {
                throw new InvalidArgumentException('AL270_OBSERVATION_GATE_INVALID_' . strtoupper($field));
            }
        }
        $refs = $observation['evidence_refs'] ?? null;
        if (!is_array($refs) || !array_is_list($refs) || $refs === []) {
            throw new InvalidArgumentException('AL270_OBSERVATION_EVIDENCE_REFS_REQUIRED');
        }
        foreach ($refs as $ref) {
            if (!is_string($ref) || trim($ref) === '') {
                throw new InvalidArgumentException('AL270_OBSERVATION_EVIDENCE_REF_INVALID');
            }
        }

        $base = [
            'observation_id' => $observation['observation_id'],
            'candidate_id' => $observation['candidate_id'],
            'evidence_refs' => array_values(array_unique($refs)),
            'measurement_status' => $observation['measurement_status'],
            'selection_status' => $observation['selection_status'],
            'scenario_status' => $observation['scenario_status'],
            'observed_interval' => $observed,
            'comparability_status' => $observation['comparability_status'],
            'matched_prediction_ids' => [],
            'compatible_prediction_ids' => [],
            'incompatible_prediction_ids' => [],
            'unknown_scope_prediction_ids' => [],
            'outside_scope_prediction_ids' => [],
        ];
        if ($observation['comparability_status'] === 'NOT_COMPARABLE') {
            return $base + ['status' => 'BLOCKED_NON_COMPARABLE', 'reason' => 'OBSERVATION_CONTEXT_NOT_COMPARABLE'];
        }
        if ($observation['comparability_status'] === 'UNKNOWN') {
            return $base + ['status' => 'INDETERMINATE_CONTEXT', 'reason' => 'OBSERVATION_COMPARABILITY_UNKNOWN'];
        }
        if ($observation['measurement_status'] === 'DEFECT_CONFIRMED') {
            return $base + ['status' => 'BLOCKED_MEASUREMENT_DEFECT', 'reason' => 'MEASUREMENT_DEFECT_MUST_BE_RESOLVED_BEFORE_MODEL_ATTRIBUTION'];
        }
        if ($observation['measurement_status'] === 'UNKNOWN') {
            return $base + ['status' => 'INDETERMINATE_MEASUREMENT', 'reason' => 'MEASUREMENT_VALIDITY_UNKNOWN'];
        }
        if ($observation['selection_status'] === 'BLOCKING_SELECTION_CONFIRMED') {
            return $base + ['status' => 'BLOCKED_SELECTION', 'reason' => 'SELECTION_MECHANISM_REQUIRES_SEPARATE_ASSESSMENT'];
        }
        if ($observation['selection_status'] === 'UNKNOWN') {
            return $base + ['status' => 'INDETERMINATE_SELECTION', 'reason' => 'SELECTION_MECHANISM_UNKNOWN'];
        }
        if ($observation['scenario_status'] === 'DEVIATION_CONFIRMED') {
            return $base + ['status' => 'BLOCKED_SCENARIO_DEVIATION', 'reason' => 'SCENARIO_DEVIATION_IS_NOT_AUTOMATIC_MODEL_ERROR'];
        }
        if ($observation['scenario_status'] === 'UNKNOWN') {
            return $base + ['status' => 'INDETERMINATE_SCENARIO', 'reason' => 'SCENARIO_MATCH_UNKNOWN'];
        }

        $matched = [];
        foreach ($predictionIndex as $prediction) {
            if ($prediction['candidate_id'] !== $observation['candidate_id']
                || $prediction['variable_id'] !== $observation['variable_id']
                || $prediction['outcome_id'] !== $observation['outcome_id']
                || $prediction['unit'] !== $observation['unit']
                || $prediction['time_window'] !== $observation['time_window']
                || $this->canonicalJson($prediction['conditions']) !== $this->canonicalJson($conditions)) {
                continue;
            }
            $matched[] = $prediction;
        }
        $base['matched_prediction_ids'] = array_column($matched, 'prediction_id');
        $base['matched_prediction_records'] = array_map(static fn (array $prediction): array => [
            'prediction_id' => $prediction['prediction_id'],
            'hypothesis_id' => $prediction['hypothesis_id'],
            'hypothesis_version' => $prediction['hypothesis_version'],
            'model_version' => $prediction['model_version'],
            'prediction_ref' => $prediction['prediction_ref'],
            'predicted_interval' => $prediction['predicted_interval'],
            'applicability_status' => $prediction['applicability_status'],
        ], $matched);
        if ($matched === []) {
            return $base + ['status' => 'NOT_ASSESSED_NO_MATCHING_PREDICTIONS', 'reason' => 'NO_EXACT_CONTEXT_PREDICTION'];
        }

        $compatible = [];
        $incompatible = [];
        $unknownScope = [];
        $outsideScope = [];
        foreach ($matched as $prediction) {
            if ($prediction['applicability_status'] === 'UNKNOWN') {
                $unknownScope[] = $prediction['prediction_id'];
                continue;
            }
            if ($prediction['applicability_status'] === 'OUTSIDE_DECLARED_SCOPE') {
                $outsideScope[] = $prediction['prediction_id'];
                continue;
            }
            $range = $prediction['predicted_interval'];
            if ($observed['upper'] >= $range['lower'] && $range['upper'] >= $observed['lower']) {
                $compatible[] = $prediction['prediction_id'];
            } else {
                $incompatible[] = $prediction['prediction_id'];
            }
        }
        sort($compatible, SORT_STRING);
        sort($incompatible, SORT_STRING);
        sort($unknownScope, SORT_STRING);
        sort($outsideScope, SORT_STRING);
        $base['compatible_prediction_ids'] = $compatible;
        $base['incompatible_prediction_ids'] = $incompatible;
        $base['unknown_scope_prediction_ids'] = $unknownScope;
        $base['outside_scope_prediction_ids'] = $outsideScope;

        if ($compatible !== []) {
            return $base + ['status' => 'AT_LEAST_ONE_MODEL_COMPATIBLE', 'reason' => 'INTERVAL_INTERSECTION_IS_COMPATIBILITY_NOT_CONFIRMATION'];
        }
        if ($unknownScope !== []) {
            return $base + ['status' => 'INDETERMINATE_MODEL_APPLICABILITY', 'reason' => 'ONE_OR_MORE_MATCHED_MODELS_HAVE_UNKNOWN_APPLICABILITY'];
        }
        if ($incompatible === [] && $outsideScope !== []) {
            return $base + ['status' => 'OUTSIDE_DECLARED_APPLICABILITY', 'reason' => 'NO_MATCHED_MODEL_IS_DECLARED_APPLICABLE_TO_THIS_CONTEXT'];
        }
        if ($incompatible !== [] && $outsideScope !== []) {
            return $base + ['status' => 'PARTIALLY_UNRESOLVED_APPLICABILITY', 'reason' => 'SOME_MODELS_OUTSIDE_SCOPE_AND_ALL_IN_SCOPE_PREDICTIONS_ARE_INCOMPATIBLE'];
        }
        if ($incompatible !== []) {
            return $base + ['status' => 'UNEXPLAINED_BY_ALL_DECLARED_IN_SCOPE_MODELS', 'reason' => 'OBSERVED_INTERVAL_DISJOINT_FROM_EVERY_MATCHED_IN_SCOPE_PREDICTION'];
        }
        return $base + ['status' => 'NOT_ASSESSED_NO_IN_SCOPE_PREDICTIONS', 'reason' => 'NO_IN_SCOPE_PREDICTION_COULD_BE_EVALUATED'];
    }

    private function validateInterval(mixed $interval, string $label): array
    {
        if (!is_array($interval)
            || !is_int($interval['lower'] ?? null) && !is_float($interval['lower'] ?? null)
            || !is_int($interval['upper'] ?? null) && !is_float($interval['upper'] ?? null)
            || !is_finite((float) ($interval['lower'] ?? NAN))
            || !is_finite((float) ($interval['upper'] ?? NAN))
            || $interval['lower'] > $interval['upper']) {
            throw new InvalidArgumentException('AL270_' . $label . '_INTERVAL_INVALID');
        }
        return ['lower' => (float) $interval['lower'], 'upper' => (float) $interval['upper']];
    }

    private function canonicalJson(mixed $value): string
    {
        $json = json_encode($this->sortRecursively($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        if (!is_string($json)) {
            throw new InvalidArgumentException('AL270_CANONICAL_JSON_FAILED');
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
