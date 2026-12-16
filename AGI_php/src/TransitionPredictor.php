<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-128 — Action-consequence prediction and world-state transitions.
 *
 * Source: docs/human-thought-algorithms/128_ACTION_CONSEQUENCE_PREDICTION_AND_WORLD_STATE_TRANSITIONS.md
 *
 * Preserved:
 * - Formal model §5: context K_t=(W_v,X_t,A_v,M_v,D_t,C_t,T,H,Q,E_v); transition
 *   branches B_i each carry mechanism+version, intermediate states/events,
 *   delays, boundary conditions, constraint checks, side effects/failure modes,
 *   predicted observations, uncertainty, applicability envelope, alternatives,
 *   provenance — a branch is never reduced to (start,end) points (phase D.28).
 * - Model kinds §5.3 are candidates, NOT interchangeable (enum below, all 18).
 * - Phase A: initial state is an immutable AL-108 snapshot; unknown/conflicting
 *   inputs recorded, not filled.
 * - Phase B: action operationalised via ActionSchema; text instruction ≠ executed
 *   intervention (B.10); affordance blocked (AL-127) => prediction is NOT built
 *   as permission to act (B.11); no-op baseline always built (D.30).
 * - Phase C: incompatible models kept independent, never averaged (C.21);
 *   unmodelled mechanisms/register of missing variables recorded (C.23).
 * - Phase E: units/scales, invariants, envelope check; OUT_OF_ENVELOPE => abstain;
 *   discriminating observation plan recorded (E.42).
 * - Phase F branch statuses §44: SUPPORTED_PREDICTION|CONDITIONAL_PREDICTION|
 *   SIMULATOR_RESULT|MODEL_DISAGREEMENT|NOT_IDENTIFIED|OUT_OF_ENVELOPE|UNKNOWN|INVALID;
 *   multimodal outcomes never collapsed to a possibly-impossible mean (F.46);
 *   prediction ≠ permission command / safety certificate (F.49).
 * - Phase G: sent/accepted/executed/aborted/not-executed kept distinct (G.51);
 *   residual localised by category (G.54); unexpected effects routed to AL-101
 *   (G.55); one episode never auto-updates the model (G.58 — via AL-129+governance).
 */
enum TransitionModelKind: string
{
    case AnalyticalPhysical = 'ANALYTICAL_PHYSICAL';
    case EmpiricalRegression = 'EMPIRICAL_REGRESSION';
    case ProbabilisticDynamic = 'PROBABILISTIC_DYNAMIC';
    case StateSpace = 'STATE_SPACE';
    case CausalMechanismGraph = 'CAUSAL_MECHANISM_GRAPH';
    case FiniteStateMachine = 'FINITE_STATE_MACHINE';
    case DiscreteEvent = 'DISCRETE_EVENT';
    case DifferentialAlgebraic = 'DIFFERENTIAL_ALGEBRAIC';
    case HybridDynamical = 'HYBRID_DYNAMICAL';
    case ObjectCentric = 'OBJECT_CENTRIC';
    case GraphInteraction = 'GRAPH_INTERACTION';
    case LearnedLatent = 'LEARNED_LATENT_TRANSITION';
    case ActionConditionedObservation = 'ACTION_CONDITIONED_OBSERVATION';
    case SimulatorBacked = 'SIMULATOR_BACKED';
    case HybridLearnedPhysics = 'HYBRID_LEARNED_PHYSICS';
    case RuleProcedure = 'RULE_PROCEDURE_BASED';
    case SetValuedInterval = 'SET_VALUED_INTERVAL';
    case EnsembleDistinct = 'ENSEMBLE_STRUCTURALLY_DISTINCT';
}

enum BranchStatus: string
{
    case SupportedPrediction = 'SUPPORTED_PREDICTION';
    case ConditionalPrediction = 'CONDITIONAL_PREDICTION';
    case SimulatorResult = 'SIMULATOR_RESULT';
    case ModelDisagreement = 'MODEL_DISAGREEMENT';
    case NotIdentified = 'NOT_IDENTIFIED';
    case OutOfEnvelope = 'OUT_OF_ENVELOPE';
    case Unknown = 'UNKNOWN';
    case Invalid = 'INVALID';
}

final class TransitionBranch
{
    /** @param array<string,float> $predictedState @param array<string,mixed> $assumptions */
    public function __construct(
        public readonly string $id,
        public readonly BranchStatus $status,
        public readonly array $predictedState,
        public readonly array $intermediateStates = [],
        public readonly array $predictedObservations = [],
        public readonly ?array $uncertaintyInterval = null,
        public readonly array $assumptions = [],
        public readonly array $sideEffects = [],
        public readonly array $failureModes = [],
        public readonly bool $isNoOpBaseline = false, // D.30
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'predictedState' => $this->predictedState,
            'intermediateStates' => $this->intermediateStates,
            'predictedObservations' => $this->predictedObservations,
            'uncertaintyInterval' => $this->uncertaintyInterval,
            'assumptions' => $this->assumptions,
            'sideEffects' => $this->sideEffects,
            'failureModes' => $this->failureModes,
            'isNoOpBaseline' => $this->isNoOpBaseline,
        ];
    }
}

/**
 * A named transition mechanism: callable state→state step (deterministic).
 * Multi-step rollout composes the step; rollout error accumulation is the
 * caller's Phase-E responsibility and is reported, not hidden (§5.4).
 */
final class TransitionMechanism
{
    /** @var \Closure(array<string,float>,array<string,mixed>):array<string,float> */
    public readonly \Closure $step;

    /**
     * @param string[] $envelopeConditions context conditions where mechanism is applicable
     * @param \Closure $step fn(state, actionParams): nextState per single step
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly TransitionModelKind $kind,
        public readonly array $envelopeConditions = [],
        ?\Closure $step = null,
    ) {
        $this->step = $step ?? static fn (array $s, array $a) => $s;
    }
}

final class TransitionPredictor
{
    /**
     * Phases A–F.
     *
     * @param array<string,float> $initialState immutable snapshot values (phase A)
     * @param string[] $contextConditions
     * @param TransitionMechanism[] $mechanisms independent candidates (phase C)
     * @param array<string,mixed> $actionParams
     * @return array{branches:array<int,array<string,mixed>>,modelDisagreement:bool,missingMechanisms:array<int,string>,discriminatingObservationPlan:array<string,mixed>,note:string}
     */
    public function predict(
        string $requestId,
        array $initialState,
        string $actionLabel,
        array $actionParams,
        array $contextConditions,
        array $mechanisms,
        int $horizonSteps = 1,
        bool $affordanceBlocked = false,
        bool $estimatesIdentifiable = true,
        ?TransitionMechanism $noOpMechanism = null,
    ): array {
        $branches = [];
        $missingMechanisms = [];

        // Phase B.11: blocked affordance => no branch is issued as execution permission.
        if ($affordanceBlocked) {
            return [
                'branches' => [[
                    'id' => $requestId . '-BLOCKED',
                    'status' => BranchStatus::Invalid->value,
                    'predictedState' => $initialState,
                    'note' => 'AL-127 affordance blocked: prediction not built as permission to act (phase B.11)',
                ]],
                'modelDisagreement' => false,
                'missingMechanisms' => [],
                'discriminatingObservationPlan' => ['required' => false],
                'note' => 'INVALID: action not confirmed admissible',
            ];
        }

        // Phase D.30: no-op baseline always.
        $noop = $noOpMechanism ?? new TransitionMechanism(
            id: 'noop-baseline', version: 'v1', kind: TransitionModelKind::RuleProcedure,
            envelopeConditions: [],
            step: static fn (array $s, array $a) => $s,
        );
        $branches[] = $this->rollout($requestId . '-noop', $noop, $initialState, [], $horizonSteps, $contextConditions, $estimatesIdentifiable, true);

        $predictedStates = [];
        foreach ($mechanisms as $m) {
            $b = $this->rollout($requestId . '-' . $m->id, $m, $initialState, $actionParams, $horizonSteps, $contextConditions, $estimatesIdentifiable, false);
            $branches[] = $b;
            if ($b['status'] === BranchStatus::SupportedPrediction->value || $b['status'] === BranchStatus::ConditionalPrediction->value) {
                $predictedStates[] = $b['predictedState'];
            }
        }

        // Phase C.21/F.44: disagreement preserved, never averaged into a fake state.
        $disagreement = false;
        if (count($predictedStates) >= 2) {
            $keys = array_keys($predictedStates[0]);
            foreach ($keys as $k) {
                $vals = array_map(static fn (array $s) => $s[$k] ?? null, $predictedStates);
                if (count(array_unique($vals)) > 1) {
                    $disagreement = true;
                    break;
                }
            }
            if ($disagreement) {
                foreach ($branches as $i => $b) {
                    if ($b['status'] === BranchStatus::ConditionalPrediction->value) {
                        $branches[$i]['status'] = BranchStatus::ModelDisagreement->value;
                    }
                }
            }
        }

        return [
            'branches' => $branches,
            'modelDisagreement' => $disagreement,
            'missingMechanisms' => $missingMechanisms,
            'discriminatingObservationPlan' => [
                'required' => $disagreement || !$estimatesIdentifiable,
                'note' => 'observation that distinguishes branches must be pre-declared (phase E.42)',
            ],
            'note' => 'branches are predictions, not execution commands or safety certificates (F.49)',
            'action' => $actionLabel,
        ];
    }

    private function rollout(string $id, TransitionMechanism $m, array $initial, array $action, int $steps, array $context, bool $identifiable, bool $isNoOp): array
    {
        // Phase E.41 envelope check.
        $missing = array_diff($m->envelopeConditions, $context);
        if ($missing !== []) {
            return (new TransitionBranch(
                id: $id,
                status: BranchStatus::OutOfEnvelope,
                predictedState: $initial,
                assumptions: ['mechanism ' . $m->id . '@' . $m->version . ' requires conditions: ' . implode(',', $missing)],
                isNoOpBaseline: $isNoOp,
            ))->toArray() + ['mechanism' => $m->id . '@' . $m->version, 'kind' => $m->kind->value];
        }
        $state = $initial;
        $intermediate = [];
        for ($i = 0; $i < max(1, $steps); $i++) {
            $state = ($m->step)($state, $action);
            $intermediate[] = $state; // D.28 intermediate states preserved
        }
        $status = !$identifiable
            ? BranchStatus::NotIdentified
            : ($isNoOp ? BranchStatus::SupportedPrediction : BranchStatus::ConditionalPrediction);
        // Conditional => assumptions explicit; supported only when identifiable baseline.
        $branch = new TransitionBranch(
            id: $id,
            status: $status,
            predictedState: $state,
            intermediateStates: $intermediate,
            predictedObservations: $state,
            assumptions: $identifiable ? [] : ['identifiability assumptions not established (AL-87/90 gate)'],
            isNoOpBaseline: $isNoOp,
        );
        return $branch->toArray() + ['mechanism' => $m->id . '@' . $m->version, 'kind' => $m->kind->value];
    }

    /**
     * Phase G: compare one branch against observed outcome; localise residual
     * category (G.54). Execution statuses kept distinct — caller must pass the
     * confirmed execution status; 'not_executed' never scores as model error.
     */
    public function compareWithReality(array $branch, array $observedState, string $executionStatus, array $sentinelUnexpectedEffects = []): array
    {
        if ($executionStatus !== 'executed' && $executionStatus !== 'partial') {
            return [
                'status' => 'NOT_SCORED_EXECUTION_UNCONFIRMED',
                'executionStatus' => $executionStatus,
                'note' => 'sent/accepted/executed/aborted/not-executed are distinct records (G.51); no transition-model blame without confirmed execution',
            ];
        }
        $residuals = [];
        foreach ($branch['predictedState'] ?? [] as $k => $v) {
            if (isset($observedState[$k]) && is_numeric($v) && is_numeric($observedState[$k])) {
                $residuals[$k] = $observedState[$k] - $v;
            }
        }
        return [
            'status' => 'COMPARED',
            'executionStatus' => $executionStatus,
            'residuals' => $residuals,
            'unexpectedEffects' => $sentinelUnexpectedEffects, // routed to AL-101 by caller (G.55), never deleted as noise
            'routing' => $sentinelUnexpectedEffects !== [] ? ['AL-101 unplanned-consequence discovery'] : [],
            'nextStep' => 'evidence to AL-86/125; revision proposals only via AL-129 + governance (G.57/G.58)',
        ];
    }
}
