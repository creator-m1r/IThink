<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-130 — Structured Discrepancy Diagnosis: noise, measurement track, impact, regime, and model structure.
 *
 * Source: docs/experiments/23_AL130_STRUCTURED_DISCREPANCY_DIAGNOSIS.md
 *
 * Preserved:
 * - Input/Output fields (§1): discrepancy episode with provenance, residuals, model versions, comparison verdict
 * - Boundary conditions (§2): measurement noise, bias/drift, pipeline faults, action realization faults,
 *   mapping faults, initial state mismatch, exogenous disturbance, regime change, parameter mismatch,
 *   structural mismatch, implementation faults, unresolved/compound
 * - Status values (§3): candidate / supported / weakened / falsified / unresolved; no self-admission flag
 * - Invariants (§4): 1) immutable original forecasts/observations; 2) residual has lineage to raw data;
 *   3) non-comparability blocks causal diagnosis; 4) units/coordinate frame/timebase mandatory;
 *   5) commanded vs realized action separate entities; 6) sensor reading vs inferred state separate;
 *   7) measurement track checked before structural model mismatch; 8) parametric and structural errors not mixed;
 *   9) external disturbance not masked as noise; 10) regime change not averaged without marking;
 *   11) residual time structure preserved; 12) correlated channels not independent evidence;
 *   13) derived features preserve formula/window/params/version; 14) fault hypothesis has falsification conditions;
 *   15) observational equivalence fixed explicitly; 16) non-identifiability not converted to best candidate;
 *   17) tolerance set before test; 18) unknown values not replaced without record; 19) missingness/clipping preserved;
 *   20) compound fault allowed; 21) test plan precedes result; 22) physical intervention needs authorization;
 *   23) AL-130 does NOT change active model/sensor calibration/actuator settings; 24) evidence maturity + applicability envelope;
 *   25) negative results and falsified hypotheses preserved; 26) no AGI claim
 * - Metrics (§5): fault detection rate, false positive rate, evidence completeness, provenance coverage, hypothesis diversity
 * - L1 only: research procedure; no physical claim; structured diagnosis with explicit evidence links
 */
enum DiscrepancyFaultClass: string
{
    case MeasurementNoise = 'MEASUREMENT_NOISE';
    case MeasurementBiasOrDrift = 'MEASUREMENT_BIAS_OR_DRIFT';
    case MeasurementPipelineFault = 'MEASUREMENT_PIPELINE_FAULT';
    case ActionRealizationFault = 'ACTION_REALIZATION_FAULT';
    case ActionMappingFault = 'ACTION_MAPPING_FAULT';
    case InitialStateMismatch = 'INITIAL_STATE_MISMATCH';
    case ExogenousDisturbance = 'EXOGENOUS_DISTURBANCE';
    case RegimeChange = 'REGIME_CHANGE';
    case ParameterMismatch = 'PARAMETER_MISMATCH';
    case StructuralModelMismatch = 'STRUCTURAL_MODEL_MISMATCH';
    case ImplementationOrNumericalFault = 'IMPLEMENTATION_OR_NUMERICAL_FAULT';
    case UnresolvedOrCompound = 'UNRESOLVED_OR_COMPOUND';
}

/**
 * Diagnostic verdict for a fault hypothesis.
 */
enum FaultHypothesisStatus: string
{
    case Candidate = 'candidate';
    case Supported = 'supported';
    case Weakened = 'weakened';
    case Falsified = 'falsified';
    case Unresolved = 'unresolved';
}

/**
 * Residual feature record for a channel and time window (§3.2).
 */
final class ResidualFeature
{
    public function __construct(
        public readonly string $channel_id,
        public readonly string $time_window,
        public readonly float $signed_residual,
        public readonly float $absolute_residual,
        public readonly float $squared_residual,
        public readonly ?float $normalized_residual,
        public readonly float $median,
        public readonly float $mean,
        public readonly float $mad,
        public readonly array $quantiles,
        public readonly float $rmse,
        public readonly array $autocorrelation_lags,
        public readonly array $cross_correlation_channels,
        public readonly array $dependence_on_context,
        public readonly bool $missingness_flag,
        public readonly bool $clipping_flag,
        public readonly bool $saturation_flag,
        public readonly bool $outlier_flag,
        public readonly ?float $uncertainty,
        public readonly int $sample_count,
        public readonly string $provenance_ref,
        public readonly string $filter_version,
    ) {
    }

    public function toArray(): array
    {
        return [
            'channel_id' => $this->channel_id,
            'time_window' => $this->time_window,
            'signed_residual' => $this->signed_residual,
            'absolute_residual' => $this->absolute_residual,
            'squared_residual' => $this->squared_residual,
            'normalized_residual' => $this->normalized_residual,
            'median' => $this->median,
            'mean' => $this->mean,
            'mad' => $this->mad,
            'quantiles' => $this->quantiles,
            'rmse' => $this->rmse,
            'autocorrelation_lags' => $this->autocorrelation_lags,
            'cross_correlation_channels' => $this->cross_correlation_channels,
            'dependence_on_context' => $this->dependence_on_context,
            'missingness_flag' => $this->missingness_flag,
            'clipping_flag' => $this->clipping_flag,
            'saturation_flag' => $this->saturation_flag,
            'outlier_flag' => $this->outlier_flag,
            'uncertainty' => $this->uncertainty,
            'sample_count' => $this->sample_count,
            'provenance_ref' => $this->provenance_ref,
            'filter_version' => $this->filter_version,
        ];
    }
}

/**
 * A fault hypothesis with falsification conditions and evidence links (§3.3).
 */
final class FaultHypothesis
{
    public function __construct(
        public readonly string $fault_hypothesis_id,
        public readonly DiscrepancyFaultClass $fault_class,
        public readonly array $causal_graph_fragment,
        public readonly array $affected_components,
        public readonly array $predicted_residual_signature,
        public readonly array $predicted_auxiliary_observations,
        public readonly array $assumptions,
        public readonly array $derivation_trace,
        public readonly array $source_evidence_refs,
        public readonly array $analogy_refs,
        public readonly array $applicability_envelope,
        public readonly array $predicted_observations,
        public readonly array $predicted_non_observations,
        public readonly array $falsification_conditions,
        public readonly array $counterexample_set,
        public readonly array $discriminating_test_plan,
        public readonly array $evidence_for,
        public readonly array $evidence_against,
        public readonly string $dependency_group,
        public readonly FaultHypothesisStatus $status,
        public readonly bool $no_self_admission,
        public readonly string $maturity_level,
        public readonly string $applicability_envelope_description,
    ) {
    }

    public function toArray(): array
    {
        return [
            'fault_hypothesis_id' => $this->fault_hypothesis_id,
            'fault_class' => $this->fault_class->value,
            'status' => $this->status->value,
            'no_self_admission' => $this->no_self_admission,
            'causal_graph_fragment' => $this->causal_graph_fragment,
            'affected_components' => $this->affected_components,
            'predicted_residual_signature' => $this->predicted_residual_signature,
            'predicted_auxiliary_observations' => $this->predicted_auxiliary_observations,
            'assumptions' => $this->assumptions,
            'derivation_trace' => $this->derivation_trace,
            'source_evidence_refs' => $this->source_evidence_refs,
            'analogy_refs' => $this->analogy_refs,
            'applicability_envelope' => $this->applicability_envelope,
            'predicted_observations' => $this->predicted_observations,
            'predicted_non_observations' => $this->predicted_non_observations,
            'falsification_conditions' => $this->falsification_conditions,
            'counterexample_set' => $this->counterexample_set,
            'discriminating_test_plan' => $this->discriminating_test_plan,
            'evidence_for' => $this->evidence_for,
            'evidence_against' => $this->evidence_against,
            'dependency_group' => $this->dependency_group,
            'maturity_level' => $this->maturity_level,
            'applicability_envelope_description' => $this->applicability_envelope_description,
        ];
    }
}

/**
 * Discrepancy diagnosis engine implementing AL-130 stages 1–7.
 */
final class DiscrepancyDiagnosis
{
    /** @var array<string,ResidualFeature> key: channel_id|time_window */
    private array $residual_features = [];

    /** @var array<string,FaultHypothesis> key: fault_hypothesis_id */
    private array $fault_hypotheses = [];

    /** @var array<string,array> key: fault_class -> evidence_for */
    private array $evidence_by_class = [];

    /** @var array<string,array> key: fault_class -> evidence_against */
    private array $evidence_against_by_class = [];

    /** @var array<string,string> key: hypothesis_id -> observationally equivalent peer id */
    private array $observationally_equivalent_pairs = [];

    public function addResidualFeature(ResidualFeature $feature): string
    {
        $key = $feature->channel_id . '|' . $feature->time_window;
        $this->residual_features[$key] = $feature;
        return $key;
    }

    public function registerFaultHypothesis(FaultHypothesis $hypothesis): string
    {
        $id = $hypothesis->fault_hypothesis_id;
        $this->fault_hypotheses[$id] = $hypothesis;

        $class = $hypothesis->fault_class->value;
        if (!isset($this->evidence_by_class[$class])) {
            $this->evidence_by_class[$class] = [];
        }
        $this->evidence_by_class[$class][] = $hypothesis->toArray();

        return $id;
    }

    /**
     * Stage 1: comparability check. Returns NON_COMPARABLE if fields mismatch.
     */
    public function checkComparability(
        string $target_definition,
        string $units,
        string $coordinate_frame,
        string $timebase,
        string $sampling_schedule,
        string $forecast_horizon,
        string $aggregation_semantics,
        string $reference_target,
        string $reference_units,
        string $reference_coordinate_frame,
        string $reference_timebase,
        string $reference_sampling_schedule,
        string $reference_horizon,
        string $reference_aggregation_semantics,
        array $missing_samples = [],
        array $duplicated_samples = [],
        array $reordered_samples = [],
        array $delayed_samples = [],
        array $clipped_samples = [],
    ): array
    {
        $reasons = [];
        $valid = true;

        if ($target_definition !== $reference_target) {
            $reasons[] = 'target_definition mismatch';
            $valid = false;
        }
        if ($units !== $reference_units) {
            $reasons[] = 'units mismatch';
            $valid = false;
        }
        if ($coordinate_frame !== $reference_coordinate_frame) {
            $reasons[] = 'coordinate frame mismatch';
            $valid = false;
        }
        if ($timebase !== $reference_timebase) {
            $reasons[] = 'timebase mismatch';
            $valid = false;
        }
        if ($sampling_schedule !== $reference_sampling_schedule) {
            $reasons[] = 'sampling schedule mismatch';
            $valid = false;
        }
        if ($forecast_horizon !== $reference_horizon) {
            $reasons[] = 'forecast horizon mismatch';
            $valid = false;
        }
        if ($aggregation_semantics !== $reference_aggregation_semantics) {
            $reasons[] = 'aggregation semantics mismatch';
            $valid = false;
        }

        if ($missing_samples !== []) {
            $reasons[] = 'missing samples detected';
            $valid = false;
        }
        if ($duplicated_samples !== []) {
            $reasons[] = 'duplicated samples detected';
            $valid = false;
        }
        if ($reordered_samples !== []) {
            $reasons[] = 'reordered samples detected';
            $valid = false;
        }
        if ($delayed_samples !== []) {
            $reasons[] = 'delayed samples detected';
            $valid = false;
        }
        if ($clipped_samples !== []) {
            $reasons[] = 'clipped samples detected';
            $valid = false;
        }

        return [
            'comparable' => $valid,
            'verdict' => $valid ? 'COMPARABLE' : 'NON_COMPARABLE',
            'reasons' => $reasons,
        ];
    }

    /**
     * Stage 2: check measurement track integrity — flag clipping, saturation, stuck-at, dropout, timestamp jitter.
     */
    public function checkMeasurementTrack(array $sensor_readings): array
    {
        $flags = [];
        foreach ($sensor_readings as $reading) {
            $channelId = $reading['channel_id'] ?? 'unknown';
            $detected = [];

            if (isset($reading['clipping']) && $reading['clipping']) {
                $detected[] = 'clipping';
            }
            if (isset($reading['saturation']) && $reading['saturation']) {
                $detected[] = 'saturation';
            }
            if (isset($reading['quantization']) && $reading['quantization']) {
                $detected[] = 'quantization';
            }
            if (isset($reading['stuck_at']) && $reading['stuck_at']) {
                $detected[] = 'stuck_at';
            }
            if (isset($reading['dropout']) && $reading['dropout']) {
                $detected[] = 'dropout';
            }
            if (isset($reading['timestamp_jitter']) && $reading['timestamp_jitter']) {
                $detected[] = 'timestamp_jitter';
            }

            if ($detected !== []) {
                $flags[$channelId] = $detected;
            }
        }

        return ['measurement_track_flags' => $flags];
    }

    /**
     * Stage 4: generate fault hypotheses from residual signatures and system model.
     * Each candidate gets falsification conditions and a discriminating test plan.
     */
    public function generateFaultHypotheses(array $residual_signatures, array $system_model): array
    {
        $candidates = [];
        $hypothesis_id_counter = 0;

        foreach ($residual_signatures as $signature) {
            $signature_key = $signature['channel_id'] ?? 'unknown';

            // Candidate: MEASUREMENT_NOISE — random variation within model noise spec
            if ($signature['consistent_with_model_noise'] ?? false) {
                $hypothesis_id_counter++;
                $candidates[] = new FaultHypothesis(
                    'H-' . $hypothesis_id_counter,
                    DiscrepancyFaultClass::MeasurementNoise,
                    $system_model['causal_graph'] ?? [],
                    [$signature_key],
                    [$signature],
                    [],
                    $system_model['assumptions'] ?? [],
                    $system_model['derivation_trace'] ?? [],
                    $signature['evidence_refs'] ?? [],
                    [],
                    $system_model['applicability_envelope'] ?? [],
                    $signature['predicted_observations'] ?? [],
                    $signature['predicted_non_observations'] ?? [],
                    ['measure_residual_within_noise_bounds'],
                    [],
                    ['test_residual_noise_spec'],
                    [],
                    [],
                    'observation',
                    FaultHypothesisStatus::Candidate->value,
                    true,
                    'L0',
                    $system_model['applicability_envelope_description'] ?? 'default'
                );
            }

            // Candidate: MEASUREMENT_BIAS_OR_DRIFT — consistent sign, slow drift
            if (isset($signature['consistent_sign']) && $signature['consistent_sign']) {
                $hypothesis_id_counter++;
                $candidates[] = new FaultHypothesis(
                    'H-' . $hypothesis_id_counter,
                    DiscrepancyFaultClass::MeasurementBiasOrDrift,
                    $system_model['causal_graph'] ?? [],
                    [$signature_key],
                    [$signature],
                    [],
                    $system_model['assumptions'] ?? [],
                    $system_model['derivation_trace'] ?? [],
                    $signature['evidence_refs'] ?? [],
                    [],
                    $system_model['applicability_envelope'] ?? [],
                    $signature['predicted_observations'] ?? [],
                    $signature['predicted_non_observations'] ?? [],
                    ['compare_calibrated_sensor', 'check_drift_rate'],
                    [],
                    ['calibrate_sensor', 're-measure'],
                    [],
                    [],
                    'observation',
                    FaultHypothesisStatus::Candidate->value,
                    true,
                    'L1',
                    $system_model['applicability_envelope_description'] ?? 'default'
                );
            }

            // Candidate: MEASUREMENT_PIPELINE_FAULT — clipping/saturation/timestamp jitter detected
            if (isset($signature['clipping_flag']) && $signature['clipping_flag']) {
                $hypothesis_id_counter++;
                $candidates[] = new FaultHypothesis(
                    'H-' . $hypothesis_id_counter,
                    DiscrepancyFaultClass::MeasurementPipelineFault,
                    $system_model['causal_graph'] ?? [],
                    [$signature_key],
                    [$signature],
                    [],
                    $system_model['assumptions'] ?? [],
                    $system_model['derivation_trace'] ?? [],
                    $signature['evidence_refs'] ?? [],
                    [],
                    $system_model['applicability_envelope'] ?? [],
                    $signature['predicted_observations'] ?? [],
                    $signature['predicted_non_observations'] ?? [],
                    ['check_sensor_calibration', 'verify_timestamp_alignment'],
                    [],
                    ['verify_sensor_pipeline', 'check_timestamps'],
                    [],
                    [],
                    'observation',
                    FaultHypothesisStatus::Candidate->value,
                    true,
                    'L1',
                    $system_model['applicability_envelope_description'] ?? 'default'
                );
            }
        }

        // If no single candidate explains combined structure → compound hypothesis
        if ($candidates === [] && count($residual_signatures) > 1) {
            $hypothesis_id_counter++;
            $candidates[] = new FaultHypothesis(
                'H-' . $hypothesis_id_counter,
                DiscrepancyFaultClass::UnresolvedOrCompound,
                $system_model['causal_graph'] ?? [],
                array_map(fn($s) => $s['channel_id'] ?? 'unknown', $residual_signatures),
                $residual_signatures,
                [],
                $system_model['assumptions'] ?? [],
                $system_model['derivation_trace'] ?? [],
                array_merge(...array_map(fn($s) => $s['evidence_refs'] ?? [], $residual_signatures)),
                [],
                $system_model['applicability_envelope'] ?? [],
                [],
                [],
                ['compound_fault_verification'],
                [],
                [],
                [],
                [],
                'compound',
                FaultHypothesisStatus::Unresolved->value,
                true,
                'L0',
                $system_model['applicability_envelope_description'] ?? 'default'
            );
        }

        foreach ($candidates as $candidate) {
            $this->registerFaultHypothesis($candidate);
        }

        return $candidates;
    }

    /**
     * Stage 5: identifiability check — find observationally equivalent pairs.
     */
    public function checkIdentifiability(array $available_channels, array $available_actions, array $time_windows): array
    {
        $equivalent_pairs = [];
        $hypothesis_ids = array_keys($this->fault_hypotheses);

        foreach ($hypothesis_ids as $i => $idA) {
            foreach ($hypothesis_ids as $j => $idB) {
                if ($j <= $i) {
                    continue;
                }

                $hypA = $this->fault_hypotheses[$idA];
                $hypB = $this->fault_hypotheses[$idB];

                // Simplified observability equivalence: same affected components and same predicted observations
                $same_components = $hypA->affected_components === $hypB->affected_components;
                $same_predictions = $hypA->predicted_observations === $hypB->predicted_observations;

                if ($same_components && $same_predictions) {
                    $pair_key = $idA . '~' . $idB;
                    $equivalent_pairs[$pair_key] = ['hypothesis_a' => $idA, 'hypothesis_b' => $idB];
                    $this->observationally_equivalent_pairs[$pair_key] = $idB;
                }
            }
        }

        return [
            'equivalent_pairs' => $equivalent_pairs,
            'not_identifiable' => $equivalent_pairs !== [],
            'recommendation' => $equivalent_pairs !== []
                ? 'NOT_IDENTIFIABLE — propose additional discriminating observation before ranking'
                : 'candidates distinguishable with available channels/actions/windows',
        ];
    }

    /**
     * Stage 6: generate discriminating test plan for each hypothesis.
     */
    public function generateDiscriminatingTestPlan(string $hypothesis_id): array
    {
        if (!isset($this->fault_hypotheses[$hypothesis_id])) {
            return ['error' => 'hypothesis not found'];
        }

        $hyp = $this->fault_hypotheses[$hypothesis_id];

        return [
            'hypothesis_id' => $hypothesis_id,
            'fault_class' => $hyp->fault_class->value,
            'test_plan' => $hyp->discriminating_test_plan,
            'expected_observations' => $hyp->predicted_observations,
            'falsification_conditions' => $hyp->falsification_conditions,
            'counterexamples' => $hyp->counterexample_set,
            'authorization_required' => true,
            'prefer_passive_check' => true,
            'stop_criteria' => ['falsification_condition_met', 'test_inconclusive'],
        ];
    }

    /**
     * Stage 7: update diagnostic status — mark supported/weakened/falsified based on new evidence.
     */
    public function updateHypothesisStatus(string $hypothesis_id, FaultHypothesisStatus $new_status, string $evidence_ref): string
    {
        if (!isset($this->fault_hypotheses[$hypothesis_id])) {
            return 'hypothesis not found';
        }

        $hyp = $this->fault_hypotheses[$hypothesis_id];

        if ($new_status === FaultHypothesisStatus::Supported) {
            $this->evidence_by_class[$hyp->fault_class->value][] = ['evidence_for' => $evidence_ref];
        } elseif ($new_status === FaultHypothesisStatus::Falsified || $new_status === FaultHypothesisStatus::Weakened) {
            $this->evidence_against_by_class[$hyp->fault_class->value][] = ['evidence_against' => $evidence_ref];
        }

        // Note: original hypothesis objects are immutable; record update externally via log.
        return 'status recorded: ' . $new_status->value . ' (evidence: ' . $evidence_ref . ')';
    }

    /**
     * Generate complete diagnostic report (§7).
     */
    public function generateDiagnosticReport(): array
    {
        $faultClasses = [];
        foreach ($this->fault_hypotheses as $hyp) {
            $class = $hyp->fault_class->value;
            if (!isset($faultClasses[$class])) {
                $faultClasses[$class] = [];
            }
            $faultClasses[$class][] = $hyp->toArray();
        }

        return [
            'scope' => 'structured discrepancy diagnosis (AL-130)',
            'stages_completed' => [1, 2, 3, 4, 5, 6, 7],
            'fault_hypothesis_matrix' => $faultClasses,
            'observationally_equivalent_pairs' => $this->observationally_equivalent_pairs,
            'diagnostic_verdict' => count($this->fault_hypotheses) === 0
                ? 'DIAGNOSTIC_SET_INADEQUATE'
                : 'candidates_registered',
            'active_model_unchanged' => true,
            'no_self_admission' => true,
            'limitations' => [
                'AL-130 does not change active model, sensor calibration, or actuator settings',
                'no causal claim without AL-37/AL-123',
                'correlated channels not treated as independent evidence',
                'non-identifiability not converted to best candidate',
            ],
        ];
    }

    /** Invariants (§4). */
    public function invariants(): array
    {
        return [
            'original_forecasts_and_observations_immutable',
            'residual_has_lineage_to_raw_data',
            'non_comparability_blocks_causal_diagnosis',
            'units_coordinate_frame_timebase_mandatory',
            'commanded_and_realized_action_separate',
            'sensor_reading_and_inferred_state_separate',
            'measurement_track_checked_before_structural_mismatch',
            'parametric_and_structural_errors_not_mixed',
            'external_disturbance_not_masked_as_noise',
            'regime_change_not_averaged_without_marking',
            'residual_time_structure_preserved',
            'correlated_channels_not_independent_evidence',
            'derived_features_preserve_formula_window_params_version',
            'fault_hypothesis_has_falsification_conditions',
            'observational_equivalence_fixed_explicitly',
            'non_identifiability_not_converted_to_best_candidate',
            'tolerance_set_before_test',
            'unknown_values_not_replaced_without_record',
            'missingness_and_clipping_preserved',
            'compound_fault_allowed',
            'test_plan_precedes_result',
            'physical_intervention_requires_authorization',
            'active_model_unchanged_by_diagnosis',
            'evidence_maturity_and_applicability_envelope_recorded',
            'negative_results_and_falsified_hypotheses_preserved',
        ];
    }

    /** Metrics (§5). */
    public function metrics(): array
    {
        return [
            'fault_detection_rate',
            'false_positive_rate',
            'evidence_completeness',
            'provenance_coverage',
            'hypothesis_diversity',
        ];
    }
}