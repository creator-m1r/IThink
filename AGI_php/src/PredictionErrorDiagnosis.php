<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-86 — Causal decomposition of action-consequence forecast error and diagnosis.
 *
 * Source: docs/human-thought-algorithms/86_CAUSAL_PREDICTION_ERROR_DECOMPOSITION_AND_DIAGNOSIS.md
 *
 * Preserved:
 * - Step 1: invalid forecast/outcome pair => NOT_COMPARABLE, causal diagnosis stops.
 * - Step 4: first divergence with resolution interval (never invented for missing steps).
 * - Step 5: residual components (bias, variability, scale, time shift, sign,
 *   distribution shape, missed event, cross-variable dependence, accumulation) —
 *   recorded separately, never summed as independent without basis.
 * - Steps 6–9: scenario deviation, execution deviation, measurement loop, context
 *   shift checked as SEPARATE hypotheses (invariants 3,4).
 * - Step 10 minimal cause classes A–K (enum below verbatim semantics).
 * - Step 12: identifiability — indistinguishable causes stay an equivalence set
 *   with NOT_IDENTIFIABLE, never ranked into a winner (129 invariants 10,11).
 * - Step 15: Diagnostic Report statuses SUPPORTED|WEAKENED|UNTESTED|CONTRADICTED|
 *   NOT_IDENTIFIABLE, each with evidence, counterevidence, assumptions, next
 *   discriminating test, forbidden conclusions.
 * - Step 16 routing: measurement defect -> AL-74/75 layer; scenario deviation is
 *   not model error; model world update only via AL-88 after independent checks.
 *   AL-86 owns diagnosis; AL-129 must not repeat it (129 invariant 8).
 */
enum CauseClass: string
{
    case ScenarioDeviation = 'A_SCENARIO_DEVIATION';
    case ExecutionDeviation = 'B_EXECUTION_DEVIATION';
    case ObservationError = 'C_OBSERVATION_MEASUREMENT_ERROR';
    case ParameterDrift = 'D_PARAMETER_DRIFT';
    case StructuralMisspecification = 'E_STRUCTURAL_MODEL_MISSPECIFICATION';
    case LatentFactor = 'F_OMITTED_LATENT_FACTOR';
    case InteractionFeedbackDelay = 'G_INTERACTION_NONLINEARITY_FEEDBACK_DELAY';
    case StochasticVariability = 'H_STOCHASTIC_VARIABILITY';
    case TargetContractMismatch = 'I_TARGET_CONTRACT_MISMATCH';
    case CombinedCause = 'J_COMBINED_CAUSE';
    case Unknown = 'K_UNKNOWN';
}

enum CauseStatus: string
{
    case Supported = 'SUPPORTED';
    case Weakened = 'WEAKENED';
    case Untested = 'UNTESTED';
    case Contradicted = 'CONTRADICTED';
    case NotIdentifiable = 'NOT_IDENTIFIABLE';
}

final class PredictionErrorDiagnosis
{
    /**
     * @param array{
     *   comparable:bool,
     *   scenarioDeviation:?bool, executionDeviation:?bool, measurementDefect:?bool,
     *   parameterConsistent:?bool, structuralEvidence:?bool, latentEvidence:?bool,
     *   stochasticEvidence:?bool, contextShift:?bool,
     *   firstDivergenceSeq:?int, divergenceInterval:?array{0:int,1:int},
     *   residualComponents:array<string,mixed>, evidenceRefs:array<int,string>,
     *   discriminatingTestAvailable:bool
     * } $input  null booleans mean NOT CHECKED (recorded as such, never as false)
     */
    public function diagnose(array $input): array
    {
        $evidence = $input['evidenceRefs'] ?? [];
        $report = [
            'status' => 'DIAGNOSED',
            'firstDivergence' => $input['firstDivergenceSeq'] ?? null,
            'firstDivergenceInterval' => $input['divergenceInterval'] ?? null,
            'residualComponents' => $input['residualComponents'] ?? [],
            'causes' => [],
            'equivalenceSet' => [],
            'nextDiscriminatingTest' => null,
            'forbiddenConclusions' => [],
            'routing' => [],
        ];

        // Step 1: validity gate.
        if (!($input['comparable'] ?? false)) {
            $report['status'] = 'NOT_COMPARABLE';
            $report['forbiddenConclusions'] = ['any causal attribution of the discrepancy'];
            $report['causes'][] = $this->cause(
                CauseClass::TargetContractMismatch, CauseStatus::Supported,
                ['forecast/outcome pair failed AL-85 comparability'], [], 'fix target/unit/horizon/stratum protocol first', $evidence
            );
            return $report;
        }

        $mk = fn (CauseClass $c, CauseStatus $s, array $ev, string $next) => $this->cause($c, $s, $ev, [], $next, $evidence);

        // Steps 6–9 checks with explicit NOT_CHECKED preserved as UNTESTED.
        $scenario = $input['scenarioDeviation'] ?? null;
        $execution = $input['executionDeviation'] ?? null;
        $measurement = $input['measurementDefect'] ?? null;

        if ($measurement === true) {
            // §16/129-inv19: measurement defect goes to the measurement layer, not model fitting.
            $report['causes'][] = $mk(CauseClass::ObservationError, CauseStatus::Supported, ['measurement loop defect confirmed'], 'recalibrate sensor / fix units,timestamps,lineage (AL-74/75)');
            $report['routing'][] = 'AL-74/75 measurement layer (do NOT fit world model to corrupted signal)';
            $report['forbiddenConclusions'][] = 'parameter update of the transition model on corrupted measurements';
            $report['status'] = 'MEASUREMENT_BLOCKED';
            return $report;
        }
        if ($scenario === true) {
            $report['causes'][] = $mk(CauseClass::ScenarioDeviation, CauseStatus::Supported, ['planned vs actual conditions differ (source/time/magnitude recorded)'], 're-run under planned scenario or mark episode scenario-deviation');
            $report['routing'][] = 'episode classified SCENARIO_DEVIATION; not automatic evidence of model error (129 phase B.15)';
            $report['status'] = 'SCENARIO_DEVIATION';
            return $report;
        }
        if ($execution === true) {
            $report['causes'][] = $mk(CauseClass::ExecutionDeviation, CauseStatus::Supported, ['planned→requested→accepted→executed chain broken'], 'action/trace diagnosis (AL-39/62)');
            $report['routing'][] = 'action/trace diagnosis; do not train transition model on action not executed as specified (129 phase B.16)';
            $report['status'] = 'EXECUTION_DEVIATION';
            return $report;
        }

        // Step 10/12: competing model-side causes.
        $param = $input['parameterConsistent'] ?? null;
        $struct = $input['structuralEvidence'] ?? null;
        $latent = $input['latentEvidence'] ?? null;
        $stoch = $input['stochasticEvidence'] ?? null;
        $testAvailable = (bool) ($input['discriminatingTestAvailable'] ?? false);

        $candidates = [];
        if ($param === true) {
            $candidates[] = [$mk(CauseClass::ParameterDrift, CauseStatus::Supported, ['residual pattern consistent with a single parameter offset across episodes'], 'independent holdout replay with re-estimated parameter'), 'D'];
        }
        if ($struct === true) {
            $candidates[] = [$mk(CauseClass::StructuralMisspecification, CauseStatus::Supported, ['residual structure incompatible with current model form'], 'discriminating intervention AL-91'), 'E'];
        }
        if ($latent === true) {
            $candidates[] = [$mk(CauseClass::LatentFactor, CauseStatus::Supported, ['unexplained residual structure (AL-89 candidate)'], 'AL-89/116 latent-factor investigation'), 'F'];
        }
        if ($stoch === true) {
            $candidates[] = [$mk(CauseClass::StochasticVariability, CauseStatus::Supported, ['residual within declared stochastic band'], 'accumulate comparable episodes; check calibration AL-85'), 'H'];
        }

        if (count($candidates) > 1 && !$testAvailable) {
            // Step 12: indistinguishable => equivalence set, NOT_IDENTIFIABLE.
            foreach ($candidates as [$cause]) {
                $cause['status'] = CauseStatus::NotIdentifiable->value;
                $report['causes'][] = $cause;
                $report['equivalenceSet'][] = $cause['class'];
            }
            $report['status'] = 'NOT_IDENTIFIED';
            $report['nextDiscriminatingTest'] = 'discriminating observation/intervention (AL-91) required before choosing';
            $report['forbiddenConclusions'] = ['declaring any single cause proven by residual size alone', 'ranking hidden causes as a winner'];
            return $report;
        }
        if (count($candidates) === 1) {
            $report['causes'][] = $candidates[0][0];
            // Remaining model-side classes stay explicitly UNTESTED (not silently absent).
            foreach ([CauseClass::ParameterDrift, CauseClass::StructuralMisspecification, CauseClass::LatentFactor, CauseClass::StochasticVariability] as $c) {
                if ($c->value !== $candidates[0][0]['class']) {
                    $report['causes'][] = $this->cause($c, CauseStatus::Untested, [], [], 'not checked against this episode', $evidence);
                }
            }
            if ($scenario === null) {
                $report['causes'][] = $mk(CauseClass::ScenarioDeviation, CauseStatus::Untested, [], 'scenario check not performed');
            }
            if ($execution === null) {
                $report['causes'][] = $mk(CauseClass::ExecutionDeviation, CauseStatus::Untested, [], 'execution check not performed');
            }
            $report['routing'][] = 'model-change candidate may proceed to AL-129 only with named cause class + discriminating evidence';
            return $report;
        }

        // No cause confirmed and no discriminating evidence: honest NOT_IDENTIFIED.
        $report['status'] = 'NOT_IDENTIFIED';
        $report['equivalenceSet'] = [
            CauseClass::ParameterDrift->value, CauseClass::StructuralMisspecification->value,
            CauseClass::LatentFactor->value, CauseClass::StochasticVariability->value,
        ];
        foreach ([CauseClass::ParameterDrift, CauseClass::StructuralMisspecification, CauseClass::LatentFactor, CauseClass::Unknown] as $c) {
            $report['causes'][] = $this->cause(
                $c, CauseStatus::NotIdentifiable,
                ['single residual does not prove a cause (invariant 2)'], [],
                'discriminating diagnostic (AL-91) or repeated comparable episodes required', $evidence
            );
        }
        if (($input['contextShift'] ?? null) === true) {
            $report['causes'][] = $mk(CauseClass::Unknown, CauseStatus::Supported, ['context/distribution shift detected; type not asserted as proven cause'], 'classify shift type (AL-94) before model attribution');
        }
        $report['nextDiscriminatingTest'] = 'AL-91 discriminating observation or AL-85 repeated comparable episodes';
        $report['forbiddenConclusions'] = ['attributing the residual to a specific parameter/structure from one episode'];
        return $report;
    }

    private function cause(CauseClass $class, CauseStatus $status, array $evidence, array $counter, string $next, array $refs): array
    {
        return [
            'class' => $class->value,
            'status' => $status->value,
            'evidence' => $evidence,
            'counterevidence' => $counter,
            'assumptions' => [],
            'nextDiscriminatingTest' => $next,
            'evidenceRefs' => $refs,
        ];
    }
}
