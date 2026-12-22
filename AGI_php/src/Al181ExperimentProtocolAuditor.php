<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-181: structural readiness audit for a preregistered experiment protocol.
 * This component does not execute experiments or determine scientific truth.
 */
final class Al181ExperimentProtocolAuditor
{
    public const VERSION = 'AL-181-PHP-0.1.0';

    /**
     * @param array<string,mixed> $hypothesis
     * @param array<string,mixed> $experimentPlan
     * @param array<int,array<string,mixed>> $testContracts
     * @param array<string,mixed> $preregistration
     * @param array<int,array<string,mixed>> $alternatives
     * @return array<string,mixed>
     */
    public function audit(
        array $hypothesis,
        array $experimentPlan,
        array $testContracts,
        array $preregistration,
        array $alternatives = [],
        string $auditId = ''
    ): array {
        if (trim($auditId) === '') {
            throw new \InvalidArgumentException('auditId must be non-empty');
        }

        $snapshot = serialize([$hypothesis, $experimentPlan, $testContracts, $preregistration, $alternatives]);
        $blockers = [];
        $warnings = [];

        $requireText = static function (array $data, string $key, string $code, string $path, array &$issues): void {
            if (!isset($data[$key]) || !is_string($data[$key]) || trim($data[$key]) === '') {
                $issues[] = ['code' => $code, 'path' => $path . '.' . $key];
            }
        };
        $requireList = static function (array $data, string $key, string $code, string $path, array &$issues): void {
            if (!isset($data[$key]) || !is_array($data[$key]) || count($data[$key]) === 0) {
                $issues[] = ['code' => $code, 'path' => $path . '.' . $key];
            }
        };

        $requireText($hypothesis, 'hypothesis_id', 'MISSING_HYPOTHESIS_ID', 'hypothesis', $blockers);
        $requireText($hypothesis, 'version', 'MISSING_HYPOTHESIS_VERSION', 'hypothesis', $blockers);
        $requireText($hypothesis, 'formalization', 'MISSING_HYPOTHESIS_FORMALIZATION', 'hypothesis', $blockers);
        $requireList($hypothesis, 'scope', 'MISSING_HYPOTHESIS_SCOPE', 'hypothesis', $blockers);
        $requireList($hypothesis, 'assumptions', 'MISSING_HYPOTHESIS_ASSUMPTIONS', 'hypothesis', $blockers);
        $requireList($hypothesis, 'predictions', 'MISSING_PREDICTIONS', 'hypothesis', $blockers);
        $requireList($hypothesis, 'falsifiers', 'MISSING_FALSIFIERS', 'hypothesis', $blockers);

        $requireText($experimentPlan, 'experiment_id', 'MISSING_EXPERIMENT_ID', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'version', 'MISSING_EXPERIMENT_VERSION', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'question_id', 'MISSING_QUESTION_ID', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'hypothesis_set_version', 'MISSING_HYPOTHESIS_SET_VERSION', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'objective', 'MISSING_EXPERIMENT_OBJECTIVE', 'experiment_plan', $blockers);
        $requireList($experimentPlan, 'design_variables', 'MISSING_DESIGN_VARIABLES', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'treatment_or_intervention', 'MISSING_TREATMENT_OR_INTERVENTION', 'experiment_plan', $blockers);
        $requireList($experimentPlan, 'independent_variables', 'MISSING_INDEPENDENT_VARIABLES', 'experiment_plan', $blockers);
        $requireList($experimentPlan, 'dependent_variables', 'MISSING_DEPENDENT_VARIABLES', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'sample_instance_selection', 'MISSING_SAMPLE_SELECTION', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'randomization_or_blocking', 'MISSING_RANDOMIZATION_OR_BLOCKING', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'measurement_protocol', 'MISSING_MEASUREMENT_PROTOCOL', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'analysis_plan', 'MISSING_ANALYSIS_PLAN', 'experiment_plan', $blockers);
        $requireList($experimentPlan, 'stopping_rules', 'MISSING_STOPPING_RULES', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'safety_environmental_constraints', 'MISSING_SAFETY_CONSTRAINTS', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'authorization_requirements', 'MISSING_AUTHORIZATION_REQUIREMENTS', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'resource_estimate', 'MISSING_RESOURCE_ESTIMATE', 'experiment_plan', $blockers);
        $requireText($experimentPlan, 'reproducibility_package', 'MISSING_REPRODUCIBILITY_PACKAGE', 'experiment_plan', $blockers);
        $requireList($experimentPlan, 'rollback_or_abort_conditions', 'MISSING_ABORT_OR_ROLLBACK_CONDITIONS', 'experiment_plan', $blockers);
        $requireList($experimentPlan, 'expected_outcomes_under_each_hypothesis', 'MISSING_EXPECTED_OUTCOMES', 'experiment_plan', $blockers);

        if (!array_key_exists('repetitions', $experimentPlan)) {
            $blockers[] = ['code' => 'MISSING_REPETITIONS', 'path' => 'experiment_plan.repetitions'];
        } elseif (!is_int($experimentPlan['repetitions']) || $experimentPlan['repetitions'] < 1) {
            $blockers[] = ['code' => 'INVALID_REPETITION_COUNT', 'path' => 'experiment_plan.repetitions'];
        }
        if (isset($experimentPlan['hypothesis_version'], $hypothesis['version'])
            && is_string($experimentPlan['hypothesis_version'])
            && $experimentPlan['hypothesis_version'] !== $hypothesis['version']) {
            $blockers[] = ['code' => 'HYPOTHESIS_VERSION_MISMATCH', 'path' => 'experiment_plan.hypothesis_version'];
        }

        $predictionIds = [];
        foreach (($hypothesis['predictions'] ?? []) as $prediction) {
            if (is_string($prediction) && trim($prediction) !== '') {
                $predictionIds[$prediction] = true;
            } elseif (is_array($prediction) && isset($prediction['prediction_id']) && is_string($prediction['prediction_id'])) {
                $predictionIds[$prediction['prediction_id']] = true;
            }
        }

        if ($testContracts === []) {
            $blockers[] = ['code' => 'MISSING_TEST_CONTRACTS', 'path' => 'test_contracts'];
        }
        $seenTestIds = [];
        foreach ($testContracts as $index => $contract) {
            $path = 'test_contracts[' . $index . ']';
            if (!is_array($contract)) {
                $blockers[] = ['code' => 'INVALID_TEST_CONTRACT', 'path' => $path];
                continue;
            }
            foreach (['test_id', 'prediction_id', 'observable', 'measurement_method', 'decision_rule', 'falsifying_outcome', 'scope'] as $field) {
                if (!isset($contract[$field]) || !is_string($contract[$field]) || trim($contract[$field]) === '') {
                    $blockers[] = ['code' => 'TEST_WITHOUT_MEASURABLE_OUTCOME', 'path' => $path . '.' . $field];
                }
            }
            if (!isset($contract['source_refs']) || !is_array($contract['source_refs']) || $contract['source_refs'] === []) {
                $blockers[] = ['code' => 'TEST_WITHOUT_PROVENANCE', 'path' => $path . '.source_refs'];
            } else {
                foreach ($contract['source_refs'] as $sourceRefIndex => $sourceRef) {
                    if (!is_string($sourceRef) || trim($sourceRef) === '') {
                        $blockers[] = ['code' => 'INVALID_TEST_PROVENANCE_REFERENCE', 'path' => $path . '.source_refs[' . $sourceRefIndex . ']'];
                    }
                }
            }
            if (isset($contract['test_id']) && is_string($contract['test_id'])) {
                if (isset($seenTestIds[$contract['test_id']])) {
                    $blockers[] = ['code' => 'DUPLICATE_TEST_ID', 'path' => $path . '.test_id'];
                }
                $seenTestIds[$contract['test_id']] = true;
            }
            if (isset($contract['prediction_id']) && is_string($contract['prediction_id'])
                && !isset($predictionIds[$contract['prediction_id']])) {
                $blockers[] = ['code' => 'TEST_REFERENCES_UNKNOWN_PREDICTION', 'path' => $path . '.prediction_id'];
            }
        }

        $outcomes = $experimentPlan['expected_outcomes_under_each_hypothesis'] ?? [];
        if (!is_array($outcomes)) {
            $blockers[] = ['code' => 'INVALID_EXPECTED_OUTCOMES_STRUCTURE', 'path' => 'experiment_plan.expected_outcomes_under_each_hypothesis'];
            $outcomes = [];
        }
        $hypothesisId = $hypothesis['hypothesis_id'] ?? null;
        if (is_string($hypothesisId) && !array_key_exists($hypothesisId, $outcomes)) {
            $blockers[] = ['code' => 'MISSING_EXPECTED_OUTCOME_FOR_HYPOTHESIS', 'path' => 'experiment_plan.expected_outcomes_under_each_hypothesis.' . $hypothesisId];
        } elseif (is_string($hypothesisId) && (!is_string($outcomes[$hypothesisId]) || trim($outcomes[$hypothesisId]) === '') && (!is_array($outcomes[$hypothesisId]) || $outcomes[$hypothesisId] === [])) {
            $blockers[] = ['code' => 'EMPTY_EXPECTED_OUTCOME', 'path' => 'experiment_plan.expected_outcomes_under_each_hypothesis.' . $hypothesisId];
        }
        foreach ($alternatives as $index => $alternative) {
            if (!is_array($alternative) || !isset($alternative['hypothesis_id']) || !is_string($alternative['hypothesis_id'])) {
                $blockers[] = ['code' => 'INVALID_ALTERNATIVE_HYPOTHESIS', 'path' => 'alternatives[' . $index . ']'];
                continue;
            }
            $alternativeId = $alternative['hypothesis_id'];
            if (!array_key_exists($alternativeId, $outcomes)) {
                $blockers[] = ['code' => 'MISSING_EXPECTED_OUTCOME_FOR_ALTERNATIVE', 'path' => 'experiment_plan.expected_outcomes_under_each_hypothesis.' . $alternativeId];
            } elseif ((!is_string($outcomes[$alternativeId]) || trim($outcomes[$alternativeId]) === '') && (!is_array($outcomes[$alternativeId]) || $outcomes[$alternativeId] === [])) {
                $blockers[] = ['code' => 'EMPTY_EXPECTED_OUTCOME', 'path' => 'experiment_plan.expected_outcomes_under_each_hypothesis.' . $alternativeId];
            } elseif (is_string($hypothesisId) && array_key_exists($hypothesisId, $outcomes) && serialize($outcomes[$alternativeId]) === serialize($outcomes[$hypothesisId])) {
                $warnings[] = ['code' => 'NON_DISCRIMINATING_EXPECTATIONS', 'path' => 'experiment_plan.expected_outcomes_under_each_hypothesis.' . $alternativeId, 'message' => 'Declared outcome is byte-identical to the focal hypothesis outcome; expert review must determine whether the experiment distinguishes them.'];
            }
        }
        if ($alternatives === []) {
            $warnings[] = ['code' => 'NO_COMPETING_HYPOTHESIS_DECLARED', 'path' => 'alternatives', 'message' => 'Uniqueness of the focal hypothesis is not established.'];
        }

        $requireText($preregistration, 'registered_at', 'MISSING_PREREGISTRATION', 'preregistration', $blockers);
        $requireText($preregistration, 'registered_by', 'MISSING_PREREGISTRATION', 'preregistration', $blockers);
        $requireText($preregistration, 'protocol_version', 'MISSING_PREREGISTRATION', 'preregistration', $blockers);
        $requireText($preregistration, 'deviation_policy', 'MISSING_DEVIATION_POLICY', 'preregistration', $blockers);
        if (isset($preregistration['protocol_version'], $experimentPlan['version'])
            && is_string($preregistration['protocol_version'])
            && $preregistration['protocol_version'] !== $experimentPlan['version']) {
            $blockers[] = ['code' => 'PREREGISTRATION_VERSION_MISMATCH', 'path' => 'preregistration.protocol_version'];
        }

        if (!isset($experimentPlan['controls']) || $experimentPlan['controls'] === []) {
            $warnings[] = ['code' => 'NO_CONTROLS_DECLARED', 'path' => 'experiment_plan.controls', 'message' => 'Declare why controls are unnecessary or add control conditions.'];
        }
        if (!isset($experimentPlan['nuisance_variables']) || $experimentPlan['nuisance_variables'] === []) {
            $warnings[] = ['code' => 'NO_NUISANCE_VARIABLES_DECLARED', 'path' => 'experiment_plan.nuisance_variables', 'message' => 'Confirm that nuisance variables were considered.'];
        }

        $digest = hash('sha256', $snapshot);
        $unchanged = serialize([$hypothesis, $experimentPlan, $testContracts, $preregistration, $alternatives]) === $snapshot;

        return [
            'algorithm' => self::VERSION,
            'audit_id' => $auditId,
            'status' => $blockers === [] ? 'READY_FOR_HUMAN_REVIEW' : 'BLOCKED',
            'blocking_issue_count' => count($blockers),
            'warning_count' => count($warnings),
            'hypothesis_id' => $hypothesisId,
            'hypothesis_version' => $hypothesis['version'] ?? null,
            'experiment_id' => $experimentPlan['experiment_id'] ?? null,
            'prediction_count' => count($hypothesis['predictions'] ?? []),
            'test_contract_count' => count($testContracts),
            'alternative_hypothesis_count' => count($alternatives),
            'blockers' => $blockers,
            'warnings' => $warnings,
            'protocol_snapshot_sha256' => $digest,
            'protocol_version' => $experimentPlan['version'] ?? null,
            'execution_authorized' => false,
            'scientific_validity_established' => false,
            'human_review_required' => true,
            'input_unchanged' => $unchanged,
            'semantics' => 'Structural readiness only. This report is not scientific validation, ethics approval, execution authorization, or evidence that the hypothesis is true.',
        ];
    }
}
