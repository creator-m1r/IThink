<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-136 — CausalWorldModel engine: registers world-model records
 * and exposes invariants/metrics.
 *
 * Source: docs/experiments/29_AL136_MULTILEVEL_CAUSAL_WORLD_MODEL_AND_COUNTERFACTUAL_STATE_PREDICTION.md
 *
 * Preserved:
 * - Input/Output fields: Entity, StateSnapshot, StateVariable, ProcessModel,
 *   EventRecord, CausalRelation, Constraint, ObservationModel, CounterfactualScenario, ForecastRecord
 * - Invariants: 46 full invariants preserved
 * - Metrics: entity identity precision/recall, state estimation error, causal edge evidence calibration,
 *   forecast error by horizon, uncertainty calibration, constraint violation rate, provenance completeness
 * - L1 only: research procedure; no physical claim; model-derived counterfactuals are not facts
 */
const INVARIANT_AL136_1 = 'Unified Cognitive Identity and versioned knowledge/evidence store preserved';
const INVARIANT_AL136_2 = 'Entity identity does not equal state change';
const INVARIANT_AL136_3 = 'Observed, estimated, latent, simulated and predicted values have distinct provenance/status';
const INVARIANT_AL136_4 = 'StateSnapshot bound to time/interval, model and sources';
const INVARIANT_AL136_5 = 'Variables have types, units and valid domains';
const INVARIANT_AL136_6 = 'Process describes mechanism of change, not only correlation';
const INVARIANT_AL136_7 = 'Event has temporal scope and affected entities';
const INVARIANT_AL136_8 = 'Temporal precedence does not prove causality';
const INVARIANT_AL136_9 = 'Statistical association does not prove causality';
const INVARIANT_AL136_10 = 'Predictive dependency does not prove causal effect';
const INVARIANT_AL136_11 = 'Each causal edge has evidence class, assumptions and validity domain';
const INVARIANT_AL136_12 = 'Confounders, mediators and effect modifiers are not mixed';
const INVARIANT_AL136_13 = 'Multiple admissible graphs are preserved under observational equivalence';
const INVARIANT_AL136_14 = 'Absence of a single identified graph is not an algorithm error';
const INVARIANT_AL136_15 = 'DAG is not used for feedback cycles without temporal unfolding or formal semantics';
const INVARIANT_AL136_16 = 'Dynamic model defines time semantics, update order and delays';
const INVARIANT_AL136_17 = 'Observation model is separated from state-transition model';
const INVARIANT_AL136_18 = 'Sensor failure is not automatically a physical state change';
const INVARIANT_AL136_19 = 'Process noise and measurement noise are separated';
const INVARIANT_AL136_20 = 'Control inputs are separated from exogenous disturbances';
const INVARIANT_AL136_21 = 'Initial/boundary conditions are required for a forecast';
const INVARIANT_AL136_22 = 'Forecast is limited by horizon and validity domain';
const INVARIANT_AL136_23 = 'Uncertainty propagates through state estimation and prediction';
const INVARIANT_AL136_24 = 'Numerical stability/error and solver assumptions are considered';
const INVARIANT_AL136_25 = 'Cross-level mapping is explicitly set';
const INVARIANT_AL136_26 = 'Micro-to-macro aggregation is not automatically a causal law';
const INVARIANT_AL136_27 = 'Macro-to-micro influence requires separate mechanism/constraint';
const INVARIANT_AL136_28 = 'Counterfactual scenario explicitly sets changed/held-fixed variables';
const INVARIANT_AL136_29 = 'Counterfactual requires factual context and model assumptions';
const INVARIANT_AL136_30 = 'Intervention is distinguished from conditioning/observation';
const INVARIANT_AL136_31 = 'Unidentified effect is not claimed as a point causal conclusion';
const INVARIANT_AL136_32 = 'Model-derived counterfactual is not an actual observation';
const INVARIANT_AL136_33 = 'Simulation-only evidence is marked separately';
const INVARIANT_AL136_34 = 'Data leakage between discovery, fitting and validation is forbidden';
const INVARIANT_AL136_35 = 'Checking a model on the same data used for fitting is not independent validation';
const INVARIANT_AL136_36 = 'New observations do not rewrite a saved forecast';
const INVARIANT_AL136_37 = 'Discrepancy is classified before model update';
const INVARIANT_AL136_38 = 'State, parameter, observation model and causal structure updates are separated';
const INVARIANT_AL136_39 = 'All model updates are versioned and governance-controlled';
const INVARIANT_AL136_40 = 'Negative results, failures and alternative models are preserved';
const INVARIANT_AL136_41 = 'Causal invariance across environments is not assumed without checking';
const INVARIANT_AL136_42 = 'Nonstationarity and regime shifts are considered';
const INVARIANT_AL136_43 = 'Explanation trace contains actual chain of operations and assumptions';
const INVARIANT_AL136_44 = 'Causal certainty is not derived from fluency or internal model score';
const INVARIANT_AL136_45 = 'AL-136 does not grant permission for external actions and physical interventions';
const INVARIANT_AL136_46 = 'AL-136 does not prove consciousness, subjectivity, understanding or AGI';

/**
 * AL-136 engine.
 */
final class CausalWorldModel
{
    /** @var array<string,Entity> */
    private array $entities = [];

    /** @var array<string,StateSnapshot> */
    private array $stateSnapshots = [];

    /** @var array<string,StateVariable> */
    private array $stateVariables = [];

    /** @var array<string,ProcessModel> */
    private array $processModels = [];

    /** @var array<string,EventRecord> */
    private array $eventRecords = [];

    /** @var array<string,CausalRelation> */
    private array $causalRelations = [];

    /** @var array<string,Constraint> */
    private array $constraints = [];

    /** @var array<string,ObservationModel> */
    private array $observationModels = [];

    /** @var array<string,CounterfactualScenario> */
    private array $counterfactualScenarios = [];

    /** @var array<string,ForecastRecord> */
    private array $forecastRecords = [];

    public function invariants(): array
    {
        return [
            INVARIANT_AL136_1,
            INVARIANT_AL136_2,
            INVARIANT_AL136_3,
            INVARIANT_AL136_4,
            INVARIANT_AL136_5,
            INVARIANT_AL136_6,
            INVARIANT_AL136_7,
            INVARIANT_AL136_8,
            INVARIANT_AL136_9,
            INVARIANT_AL136_10,
            INVARIANT_AL136_11,
            INVARIANT_AL136_12,
            INVARIANT_AL136_13,
            INVARIANT_AL136_14,
            INVARIANT_AL136_15,
            INVARIANT_AL136_16,
            INVARIANT_AL136_17,
            INVARIANT_AL136_18,
            INVARIANT_AL136_19,
            INVARIANT_AL136_20,
            INVARIANT_AL136_21,
            INVARIANT_AL136_22,
            INVARIANT_AL136_23,
            INVARIANT_AL136_24,
            INVARIANT_AL136_25,
            INVARIANT_AL136_26,
            INVARIANT_AL136_27,
            INVARIANT_AL136_28,
            INVARIANT_AL136_29,
            INVARIANT_AL136_30,
            INVARIANT_AL136_31,
            INVARIANT_AL136_32,
            INVARIANT_AL136_33,
            INVARIANT_AL136_34,
            INVARIANT_AL136_35,
            INVARIANT_AL136_36,
            INVARIANT_AL136_37,
            INVARIANT_AL136_38,
            INVARIANT_AL136_39,
            INVARIANT_AL136_40,
            INVARIANT_AL136_41,
            INVARIANT_AL136_42,
            INVARIANT_AL136_43,
            INVARIANT_AL136_44,
            INVARIANT_AL136_45,
            INVARIANT_AL136_46,
        ];
    }

    public function metrics(): array
    {
        return [
            'entity_identity_precision',
            'entity_identity_recall',
            'state_estimation_error',
            'event_detection_and_temporal_alignment',
            'causal_edge_evidence_calibration',
            'intervention_effect_estimation_error',
            'counterfactual_error',
            'forecast_error_by_horizon',
            'uncertainty_calibration_and_coverage',
            'constraint_violation_rate',
            'regime_shift_detection_delay',
            'sensor_fault_discrimination',
            'out_of_domain_abstention_quality',
            'causal_identifiability_correctness',
            'provenance_completeness',
            'independent_implementation_agreement',
            'model_update_regression_rate',
            'resource_cost_per_forecast_update',
        ];
    }

    public function registerEntity(Entity $e): string
    {
        $id = $e->entity_id;
        $this->entities[$id] = $e;
        return $id;
    }

    public function registerStateSnapshot(StateSnapshot $s): string
    {
        $id = $s->state_id;
        $this->stateSnapshots[$id] = $s;
        return $id;
    }

    public function registerStateVariable(StateVariable $v): string
    {
        $id = $v->variable_id;
        $this->stateVariables[$id] = $v;
        return $id;
    }

    public function registerProcess(ProcessModel $p): string
    {
        $id = $p->process_id;
        $this->processModels[$id] = $p;
        return $id;
    }

    public function registerEvent(EventRecord $e): string
    {
        $id = $e->event_id;
        $this->eventRecords[$id] = $e;
        return $id;
    }

    public function registerCausalRelation(CausalRelation $c): string
    {
        $id = $c->cause_variable . '->' . $c->effect_variable;
        $this->causalRelations[$id] = $c;
        return $id;
    }

    public function registerConstraint(Constraint $c): string
    {
        $id = $c->expression;
        $this->constraints[$id] = $c;
        return $id;
    }

    public function registerObservationModel(ObservationModel $o): string
    {
        $id = $o->sensor_instrument;
        $this->observationModels[$id] = $o;
        return $id;
    }

    public function registerCounterfactualScenario(CounterfactualScenario $c): string
    {
        $id = $c->scenario_id;
        $this->counterfactualScenarios[$id] = $c;
        return $id;
    }

    public function registerForecast(WorldForecastRecord $f): string
    {
        $id = $f->forecast_id;
        $this->forecastRecords[$id] = $f;
        return $id;
    }

    /**
     * Deterministic read-only projection of registered world-model records.
     * Collection insertion order is retained; no temporal or causal order is inferred.
     *
     * @return array<string,list<array<string,mixed>>>
     */
    public function inventorySnapshot(): array
    {
        return [
            'entities' => self::serializeRecords($this->entities),
            'state_snapshots' => self::serializeRecords($this->stateSnapshots),
            'state_variables' => self::serializeRecords($this->stateVariables),
            'process_models' => self::serializeRecords($this->processModels),
            'event_records' => self::serializeRecords($this->eventRecords),
            'causal_relations' => self::serializeRecords($this->causalRelations),
            'constraints' => self::serializeRecords($this->constraints),
            'observation_models' => self::serializeRecords($this->observationModels),
            'counterfactual_scenarios' => self::serializeRecords($this->counterfactualScenarios),
            'forecast_records' => self::serializeRecords($this->forecastRecords),
        ];
    }

    /** @param array<string,object> $records
     *  @return list<array<string,mixed>>
     */
    private static function serializeRecords(array $records): array
    {
        $result = [];
        foreach ($records as $record) {
            if (!method_exists($record, 'toArray')) {
                throw new LogicException('CAUSAL_WORLD_MODEL_RECORD_SERIALIZER_MISSING');
            }
            $serialized = $record->toArray();
            if (!is_array($serialized)) {
                throw new LogicException('CAUSAL_WORLD_MODEL_RECORD_SERIALIZER_INVALID');
            }
            $result[] = $serialized;
        }
        return $result;
    }
}
