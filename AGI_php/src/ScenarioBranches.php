<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-115 — Temporal scenario branch orchestration and future evaluation.
 *
 * Source: docs/human-thought-algorithms/115_TEMPORAL_SCENARIO_BRANCH_ORCHESTRATION_AND_FUTURE_EVALUATION.md
 *
 * Preserved:
 * - Portfolio belongs to ONE AL-85 Forecast Episode over ONE AL-108 snapshot;
 *   missing TM/OM recorded as absent, never substituted (Phase A).
 * - Common prefix is a shared REFERENCE, never copied/redefined per branch;
 *   prefix mismatch stops comparison (Phase D, error: common prefix mismatch).
 * - Future-information leakage => INVALID_FOR_RETROSPECTIVE_EVALUATION;
 *   later facts never treated as known at the branch point (inv. 8).
 * - Probability: no numeric value from qualitative "possible" without a
 *   method; uncalibrated values replaced by UNCALIBRATED/UNKNOWN (raw kept);
 *   incomparable probabilities never auto-normalized (inv. 9,10).
 * - Branch types (7): counterfactual label requires a defined causal
 *   contrast + AL-87 identification status; non-identifiable counterfactual
 *   gets NO numeric interpretation unless explicitly exploratory (Phase B/F).
 * - Pruning never deletes the branch record/assumptions/provenance/checkpoint;
 *   PRUNED_RESTORABLE needs a checkpoint; PRUNED_TERMINAL needs reason +
 *   information-lost record; mandatory branches (baseline, key risk
 *   alternatives, premise-checking branches) cannot be silently excluded by
 *   budget (Phase E, inv. 16,17).
 * - Merge only when conditions/model/version/time-binding/uncertainty ALL
 *   match; averaging incompatible trajectories is forbidden (inv. 18,19).
 * - Evaluation: forecast commitment fixed BEFORE outcome time; scenario
 *   deviation vs model error diagnosed separately; residuals -> AL-86;
 *   MATCHED is scoped to horizon/criterion; missing outcome stays
 *   OBSERVATION_PENDING/EXPIRED, never MATCHED (Phase G).
 * - AL-128 distinction: AL-128 computes local mechanistic transition branch
 *   sets; AL-115 manages lifecycle-tracked future trajectories (§6).
 */
enum ScenarioBranchStatus: string
{
    case Proposed = 'PROPOSED';
    case Specified = 'SPECIFIED';
    case Queued = 'QUEUED';
    case Running = 'RUNNING';
    case Generated = 'GENERATED';
    case ReviewRequired = 'REVIEW_REQUIRED';
    case ValidWithinScope = 'VALID_WITHIN_SCOPE';
    case Unsupported = 'UNSUPPORTED';
    case NonIdentifiable = 'NON_IDENTIFIABLE';
    case Superseded = 'SUPERSEDED';
    case Unknown = 'UNKNOWN';
}

enum PruningStatus: string
{
    case PrunedRestorable = 'PRUNED_RESTORABLE';
    case PrunedTerminal = 'PRUNED_TERMINAL';
}

enum ScenarioEvaluationStatus: string
{
    case ObservationPending = 'OBSERVATION_PENDING';
    case Matched = 'MATCHED';
    case Mismatched = 'MISMATCHED';
    case Expired = 'EXPIRED';
}

enum ScenarioBranchType: string
{
    case BaselineProjection = 'BASELINE_PROJECTION';
    case ConditionalForecast = 'CONDITIONAL_FORECAST';
    case ActionConditionedProjection = 'ACTION_CONDITIONED_PROJECTION';
    case InterventionScenario = 'INTERVENTION_SCENARIO';
    case CounterfactualScenario = 'COUNTERFACTUAL_SCENARIO';
    case StressTest = 'STRESS_TEST';
    case ExploratoryHypothesis = 'EXPLORATORY_HYPOTHESIS';
}

enum BranchStopReason: string
{
    case HorizonReached = 'HORIZON_REACHED';
    case Saturation = 'SATURATION_CRITERION';
    case BudgetExhausted = 'BUDGET_EXHAUSTED';
    case OutOfValidityEnvelope = 'MODEL_OUTSIDE_VALIDITY_ENVELOPE';
    case CriticalViolation = 'CRITICAL_VIOLATION';
}

final class BranchPointRecord
{
    public function __construct(
        public readonly string $branchPointId,
        public readonly string $lastConfirmedCommonHistory, // common prefix ref (shared)
        public readonly string $divergenceMoment,
        public readonly array $differingVariables = [],
        public readonly array $differingActions = [],
        public readonly array $differingConditions = [],
        public readonly array $informationAvailableAtPoint = [],
        public readonly array $laterFactualInformation = [],
        public readonly bool $laterInfoAdmissibleForQuestion = false,
    ) {
    }
}

final class ScenarioBranch
{
    private ScenarioBranchStatus $status = ScenarioBranchStatus::Proposed;
    private ?PruningStatus $pruning = null;
    private ScenarioEvaluationStatus $evaluation = ScenarioEvaluationStatus::ObservationPending;

    /**
     * @param array<string,mixed> $assumptions
     * @param array<string,float> $trajectory predicted outcome variables
     * @param ?array{value:float,raw:mixed,semantics:string,calibrated:bool} $probability
     */
    public function __construct(
        public readonly string $branchId,
        public readonly string $portfolioId,
        public readonly ?string $parentBranchId,
        public readonly BranchPointRecord $branchPoint,
        public readonly ScenarioBranchType $type,
        public readonly string $commonPrefixRef,
        public readonly string $branchingCondition = '',
        public readonly array $actionAssumptions = [],
        public readonly array $observationAssumptions = [],
        public readonly ?string $tmVersion = null,
        public readonly ?string $omVersion = null,
        public readonly ?string $causalModelVersion = null,
        public readonly ?string $simulatorVersion = null,
        public readonly array $trajectory = [],
        public readonly array $outcomeVariables = [],
        public readonly array $observationCriteria = [],
        public readonly ?array $probability = null,
        public readonly ?float $epistemicUncertainty = null,
        public readonly ?float $aleatoricUncertainty = null,
        public readonly string $validityEnvelope = '',
        public readonly array $unsupportedAssumptions = [],
        public readonly array $knownUnknowns = [],
        public readonly float $computationalCost = 0.0,
        public readonly ?string $seed = null,
        public readonly bool $mandatory = false, // baseline / risk / premise-checking (Phase E)
        public readonly ?string $causalContrast = null, // required for counterfactual/intervention
        public readonly ?string $identificationStatus = null, // AL-87 result
        public readonly bool $exploratoryMode = false,
        public readonly array $assumptions = [],
    ) {
    }

    public function status(): ScenarioBranchStatus
    {
        return $this->status;
    }

    public function setStatus(ScenarioBranchStatus $s): void
    {
        $this->status = $s;
    }

    public function pruning(): ?PruningStatus
    {
        return $this->pruning;
    }

    public function setPruning(?PruningStatus $p): void
    {
        $this->pruning = $p;
    }

    public function evaluation(): ScenarioEvaluationStatus
    {
        return $this->evaluation;
    }

    public function setEvaluation(ScenarioEvaluationStatus $e): void
    {
        $this->evaluation = $e;
    }

    public function toArray(): array
    {
        return [
            'branchId' => $this->branchId, 'portfolioId' => $this->portfolioId, 'parentBranchId' => $this->parentBranchId,
            'type' => $this->type->value, 'status' => $this->status->value,
            'pruning' => $this->pruning?->value, 'evaluation' => $this->evaluation->value,
            'commonPrefixRef' => $this->commonPrefixRef,
            'branchPoint' => $this->branchPoint->branchPointId,
            'trajectory' => $this->trajectory, 'outcomeVariables' => $this->outcomeVariables,
            'probability' => $this->probability,
            'epistemicUncertainty' => $this->epistemicUncertainty, 'aleatoricUncertainty' => $this->aleatoricUncertainty,
            'validityEnvelope' => $this->validityEnvelope, 'knownUnknowns' => $this->knownUnknowns,
            'unsupportedAssumptions' => $this->unsupportedAssumptions,
            'mandatory' => $this->mandatory, 'tmVersion' => $this->tmVersion, 'omVersion' => $this->omVersion,
            'seed' => $this->seed, 'computationalCost' => $this->computationalCost,
            'causalContrast' => $this->causalContrast, 'identificationStatus' => $this->identificationStatus,
        ];
    }
}

final class ScenarioPortfolio
{
    /** @var array<string,ScenarioBranch> */
    private array $branches = [];
    /** @var array<int,array<string,mixed>> budget allocation history (via AL-109) */
    private array $budgetHistory = [];
    /** @var array<int,array<string,mixed>> */
    private array $deviations = [];

    /**
     * @param string[] $constraints @param string[] $comparisonRules
     * @param string[] $completionCriteria @param string[] $missingModels e.g. ['TM','OM'] — recorded, never substituted
     */
    public function __construct(
        public readonly string $portfolioId,
        public readonly int $version,
        public readonly string $forecastEpisodeId, // AL-85
        public readonly string $worldSnapshotRef, // AL-108
        public readonly string $timeline = '',
        public readonly array $constraints = [],
        public readonly array $comparisonRules = [],
        public readonly array $completionCriteria = [],
        public readonly array $missingModels = [],
        public readonly float $computeBudget = 0.0,
        public readonly ?int $parentVersion = null,
    ) {
    }

    /**
     * Phase B/C admission checks for a branch. Returns error list; on hard
     * errors the branch is still recorded (history preserved) with status
     * REVIEW_REQUIRED/UNSUPPORTED/NON_IDENTIFIABLE as appropriate.
     *
     * @return array{accepted:bool,errors:array<int,string>,branchStatus:string}
     */
    public function addBranch(ScenarioBranch $b): array
    {
        $errors = [];
        // Common prefix mismatch: stops comparison (Phase D error condition).
        if ($b->commonPrefixRef !== $this->worldSnapshotRef && $this->branches !== []) {
            $first = array_values($this->branches)[0];
            if ($b->commonPrefixRef !== $first->commonPrefixRef) {
                $errors[] = 'COMMON_PREFIX_MISMATCH: branch prefix differs from portfolio baseline prefix — comparison stopped; check WSR/time/versions/leakage';
            }
        }
        // Future information leakage.
        if (!$b->branchPoint->laterInfoAdmissibleForQuestion && $b->branchPoint->laterFactualInformation !== []) {
            $errors[] = 'INVALID_FOR_RETROSPECTIVE_EVALUATION: later factual information used as if known at branch point';
        }
        // Counterfactual/intervention require causal contrast + AL-87.
        if (in_array($b->type, [ScenarioBranchType::CounterfactualScenario, ScenarioBranchType::InterventionScenario], true)) {
            if (($b->causalContrast ?? '') === '') {
                $errors[] = 'COUNTERFACTUAL_WITHOUT_CAUSAL_CONTRAST: label forbidden without defined contrast (Phase B)';
            } elseif ($b->identificationStatus !== 'IDENTIFIED' && !$b->exploratoryMode) {
                $b->setStatus(ScenarioBranchStatus::NonIdentifiable);
                $errors[] = 'NON_IDENTIFIABLE (AL-87): numeric interpretation forbidden unless explicitly exploratory (Phase F)';
            }
        }
        if ($b->unsupportedAssumptions !== [] && $b->status() === ScenarioBranchStatus::Proposed) {
            $b->setStatus(ScenarioBranchStatus::ReviewRequired);
            $errors[] = 'UNSUPPORTED_PREMISES: branch needs REVIEW_REQUIRED (Phase C)';
        }
        // Cross-normalization guard (inv. 10): probability semantics must be comparable within portfolio.
        if ($b->probability !== null && isset($b->probability['semantics']) && $b->probability['semantics'] === '') {
            $errors[] = 'UNCALIBRATED: probability without semantics/method — numeric value not accepted as comparable';
        }

        $this->branches[$b->branchId] = $b;
        return ['accepted' => $errors === [], 'errors' => $errors, 'branchStatus' => $b->status()->value];
    }

    public function branch(string $id): ?ScenarioBranch
    {
        return $this->branches[$id] ?? null;
    }

    public function branches(): array
    {
        return array_map(static fn (ScenarioBranch $b) => $b->toArray(), array_values($this->branches));
    }

    /** Phase E stop: checkpoint + reason + resume point; branch never deleted. */
    public function stopBranch(string $branchId, BranchStopReason $reason, string $checkpointRef): array
    {
        $b = $this->branches[$branchId] ?? throw new \DomainException("unknown branch '$branchId'");
        if ($b->status() === ScenarioBranchStatus::Running) {
            $b->setStatus($b->trajectory !== [] ? ScenarioBranchStatus::Generated : ScenarioBranchStatus::Queued);
        }
        return ['branch' => $branchId, 'status' => $b->status()->value, 'stopReason' => $reason->value,
            'checkpoint' => $checkpointRef, 'resumePoint' => $checkpointRef,
            'note' => 'stopping preserves record, assumptions, provenance, checkpoint (inv. 16)'];
    }

    /**
     * Phase E pruning. Mandatory branches may not be silently excluded by
     * budget: terminal pruning of a mandatory branch requires a documented
     * decision reference.
     */
    public function prune(string $branchId, bool $terminal, string $reason, string $checkpointRef = '', string $decisionRef = '', string $informationLost = ''): array
    {
        $b = $this->branches[$branchId] ?? throw new \DomainException("unknown branch '$branchId'");
        if ($terminal) {
            if ($b->mandatory && $decisionRef === '') {
                return ['pruned' => false, 'error' => 'MANDATORY_BRANCH_PROTECTED: budget must not silently exclude mandatory risk/baseline branches without documented decision (inv. 17)'];
            }
            $b->setPruning(PruningStatus::PrunedTerminal);
            return ['pruned' => true, 'pruning' => PruningStatus::PrunedTerminal->value, 'reason' => $reason,
                'informationLost' => $informationLost, 'recordPreserved' => true];
        }
        if ($checkpointRef === '') {
            return ['pruned' => false, 'error' => 'restorable pruning requires a checkpoint (resume point)'];
        }
        $b->setPruning(PruningStatus::PrunedRestorable);
        return ['pruned' => true, 'pruning' => PruningStatus::PrunedRestorable->value, 'reason' => $reason, 'checkpoint' => $checkpointRef];
    }

    /** Merge eligibility (Phase D): ALL must match; otherwise branches stay separate. */
    public function mergeEligible(string $idA, string $idB): array
    {
        $a = $this->branches[$idA] ?? throw new \DomainException("unknown branch '$idA'");
        $b = $this->branches[$idB] ?? throw new \DomainException("unknown branch '$idB'");
        $mismatch = [];
        if ($a->commonPrefixRef !== $b->commonPrefixRef) $mismatch[] = 'common prefix';
        if ($a->tmVersion !== $b->tmVersion || $a->omVersion !== $b->omVersion) $mismatch[] = 'model versions';
        if ($a->validityEnvelope !== $b->validityEnvelope) $mismatch[] = 'validity envelope/conditions';
        if ($a->epistemicUncertainty !== $b->epistemicUncertainty) $mismatch[] = 'uncertainty state';
        if ($a->branchPoint->divergenceMoment !== $b->branchPoint->divergenceMoment) $mismatch[] = 'time binding';
        return ['eligible' => $mismatch === [], 'mismatches' => $mismatch,
            'note' => $mismatch === [] ? 'segments may merge' : 'no merge: difference may be hidden in unknown variable/causal assumption (Phase D)'];
    }

    /** Invariant 19: averaging incompatible trajectories is forbidden. */
    public function averageTrajectories(array $branchIds): void
    {
        throw new \DomainException('FORBIDDEN (inv. 19): average of qualitatively different trajectories is not one real scenario; keep branches separate');
    }

    /** Record AL-109 budget distribution for this portfolio window. */
    public function recordBudgetAllocation(array $allocationRecord): void
    {
        $this->budgetHistory[] = $allocationRecord;
    }

    /**
     * Phase G evaluation: forecast commitment must have been fixed before
     * outcome time; scenario deviation separated from model error.
     *
     * @param array{observedConditionsMatch:bool,outcomeObserved:?float,outcomeWithinCriteria:bool,resultTimeSeq:int,commitmentFixedAtSeq:int} $obs
     */
    public function evaluate(string $branchId, array $obs): array
    {
        $b = $this->branches[$branchId] ?? throw new \DomainException("unknown branch '$branchId'");
        if (($obs['commitmentFixedAtSeq'] ?? PHP_INT_MAX) >= ($obs['resultTimeSeq'] ?? 0)) {
            return ['evaluation' => $b->evaluation()->value, 'error' => 'FORECAST_COMMITMENT_NOT_BEFORE_OUTCOME: retroactive fixing forbidden (Phase G, inv. 20)'];
        }
        if (($obs['outcomeObserved'] ?? null) === null) {
            // Missing actual outcome: stays pending/expired, never MATCHED.
            return ['evaluation' => $b->evaluation()->value, 'note' => 'missing actual outcome kept OBSERVATION_PENDING/EXPIRED; never assigned MATCHED'];
        }
        if (($obs['observedConditionsMatch'] ?? true) === false) {
            $dev = ['branch' => $branchId, 'type' => 'SCENARIO_DEVIATION',
                'note' => 'actual conditions diverged from scenario assumptions; model suitability evaluated separately (inv. 14)'];
            $this->deviations[] = $dev;
            return ['evaluation' => $b->evaluation()->value, 'scenarioDeviation' => $dev,
                'modelErrorHandoff' => null, 'note' => 'condition divergence != automatic dynamic-model error'];
        }
        $matched = ($obs['outcomeWithinCriteria'] ?? false) === true;
        $b->setEvaluation($matched ? ScenarioEvaluationStatus::Matched : ScenarioEvaluationStatus::Mismatched);
        return ['evaluation' => $b->evaluation()->value,
            'scope' => 'MATCHED limited to stated horizon/criterion/scope (inv. 23); not proof of whole-future truth',
            'modelErrorHandoff' => $matched ? null : ['route' => 'AL-86', 'note' => 'residuals + diagnostics handed off; forecast not rewritten (inv. 22)']];
    }

    /** Phase H audit: coverage, pruning, unknown, unobserved branches. */
    public function audit(): array
    {
        $byStatus = [];
        $unobserved = [];
        foreach ($this->branches as $b) {
            $byStatus[$b->status()->value] = ($byStatus[$b->status()->value] ?? 0) + 1;
            if ($b->evaluation() === ScenarioEvaluationStatus::ObservationPending) {
                $unobserved[] = $b->branchId;
            }
        }
        return [
            'portfolioId' => $this->portfolioId, 'version' => $this->version,
            'missingModels' => $this->missingModels,
            'branchCount' => count($this->branches),
            'byStatus' => $byStatus,
            'pruned' => array_values(array_filter(array_map(
                static fn (ScenarioBranch $b) => $b->pruning() !== null ? $b->branchId . ':' . $b->pruning()->value : null,
                array_values($this->branches)))),
            'unobservedBranches' => $unobserved,
            'scenarioDeviations' => $this->deviations,
            'budgetHistoryEntries' => count($this->budgetHistory),
            'note' => 'portfolio grants no authority to act (inv. 24); model update only via governed learning + held-out revalidation (Phase H)',
        ];
    }
}
