<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-113 — Hierarchical agency and goal-feedback attribution.
 *
 * Source: docs/human-thought-algorithms/113_HIERARCHICAL_AGENCY_AND_GOAL_FEEDBACK_ATTRIBUTION.md
 *
 * Preserved:
 * - Goal Snapshot immutable (edits = new version); criteria fixed BEFORE
 *   choice/execution, per criterion: units, allowed range, horizon,
 *   observation source; priorities/conflicts recorded, never collapsed to
 *   one score without justified rule (Phase A steps 1-8).
 * - Predicted (AL-85) and Desired (Goal Snapshot) are different objects;
 *   prediction = goal-copy is flagged as dependence, not two evidences.
 * - Dispatch / acknowledgement / execution kept separate; ACKNOWLEDGED does
 *   NOT imply result; no confirmation => UNKNOWN, never "executed" (Phase D).
 * - Goal Match and Prediction Match computed per criterion/feature;
 *   mismatches not hidden by averaging; both-match does NOT prove
 *   authorship or causality (Phase E).
 * - Agency Profile L0-L7 (goal/plan/command/dispatch/execution/causal
 *   contribution/goal attainment/control) — NOT a linear ladder, no
 *   promotion between levels; per-level conclusion + evidence + scope;
 *   disagreements preserved (Phase F). Temporal order is a necessary
 *   check, never sufficient causal proof; inseparable contribution =>
 *   MIXED/UNKNOWN, never full self-attribution.
 * - Evidence models kept separate (comparator / goal-feedback /
 *   control-selection / contextual-cue); opposing verdicts =>
 *   Discriminating Experiment Request, never averaged (Phase G).
 * - Closure statuses (5); prediction discrepancy -> AL-86 (ledger never
 *   rewritten); causal counterevidence -> AL-88 as candidate only;
 *   competence/control scope -> AL-112; Human Review Request on
 *   harm/irreversibility/disputed responsibility/authority conflict;
 *   profile never proves subjective experience (inv. 18).
 */
enum AgencyLevelConclusion: string
{
    case Confirmed = 'CONFIRMED';
    case Probable = 'PROBABLE';
    case Mixed = 'MIXED';
    case NotSupported = 'NOT_SUPPORTED';
    case Contradicted = 'CONTRADICTED';
    case Unknown = 'UNKNOWN';
    case NotApplicable = 'NOT_APPLICABLE';
}

enum AgencyLevel: string
{
    case L0Goal = 'L0';
    case L1Plan = 'L1';
    case L2Command = 'L2';
    case L3Dispatch = 'L3';
    case L4Execution = 'L4';
    case L5CausalContribution = 'L5';
    case L6GoalAttainment = 'L6';
    case L7Control = 'L7';

    public function label(): string
    {
        return match ($this) {
            self::L0Goal => 'Goal authorship',
            self::L1Plan => 'Plan authorship',
            self::L2Command => 'Command authorship',
            self::L3Dispatch => 'Dispatch',
            self::L4Execution => 'Execution',
            self::L5CausalContribution => 'Causal contribution',
            self::L6GoalAttainment => 'Goal attainment',
            self::L7Control => 'Control',
        };
    }
}

enum AgencyFinalStatus: string
{
    case ProfileComplete = 'PROFILE_COMPLETE';
    case PartialEvidence = 'PARTIAL_EVIDENCE';
    case AttributionUnresolved = 'ATTRIBUTION_UNRESOLVED';
    case ExecutionUnknown = 'EXECUTION_UNKNOWN';
    case GoalUnmeasurable = 'GOAL_UNMEASURABLE';
}

enum AgencyDecisionType: string
{
    case Recommendation = 'RECOMMENDATION';
    case AutomaticChoice = 'AUTOMATIC_CHOICE';
    case HumanApproval = 'HUMAN_APPROVAL';
    case JointDecision = 'JOINT_DECISION';
}

enum MatchVerdict: string
{
    case Match = 'MATCH';
    case Mismatch = 'MISMATCH';
    case NoObservation = 'NO_OBSERVATION';
}

/** §4.2 causal-contribution verdict words (source Russian, verbatim values). */
enum ContributionVerdict: string
{
    case Confirmed = 'подтверждённый';
    case Probable = 'вероятный';
    case Mixed = 'смешанный';
    case NotIdentified = 'неидентифицированный';
}

final class GoalCriterion
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $unit,
        public readonly ?array $allowedRange = null, // [min,max] inclusive
        public readonly string $horizon = '',
        public readonly string $observationSource = '',
        public readonly string $priority = 'NORMAL',
    ) {
    }
}

/** Immutable pre-action goal record (Phase A). */
final class GoalSnapshot113
{
    /**
     * @param GoalCriterion[] $criteria @param string[] $forbiddenOutcomes
     * @param array<int,array<string,mixed>> $criterionConflicts
     */
    public function __construct(
        public readonly string $goalId,
        public readonly int $version,
        public readonly string $source, // USER|OPERATOR|POLICY|INTERNAL_PROCEDURE
        public readonly string $originalWording,
        public readonly array $criteria = [],
        public readonly array $forbiddenOutcomes = [],
        public readonly array $criterionConflicts = [],
        public readonly ?string $parentVersionRef = null,
    ) {
    }

    /** Step 8: edits create a new version; the original is never rewritten. */
    public function revised(int $newVersion, array $criteria, string $reason): GoalSnapshot113
    {
        return new GoalSnapshot113(
            goalId: $this->goalId,
            version: $newVersion,
            source: $this->source,
            originalWording: $this->originalWording,
            criteria: $criteria,
            forbiddenOutcomes: $this->forbiddenOutcomes,
            criterionConflicts: $this->criterionConflicts,
            parentVersionRef: $this->goalId . '@v' . $this->version . ' (' . $reason . ')',
        );
    }

    public function toArray(): array
    {
        return [
            'goalId' => $this->goalId, 'version' => $this->version, 'source' => $this->source,
            'originalWording' => $this->originalWording,
            'criteria' => array_map(static fn (GoalCriterion $c) => [
                'id' => $c->id, 'name' => $c->name, 'unit' => $c->unit, 'allowedRange' => $c->allowedRange,
                'horizon' => $c->horizon, 'observationSource' => $c->observationSource, 'priority' => $c->priority,
            ], $this->criteria),
            'forbiddenOutcomes' => $this->forbiddenOutcomes,
            'criterionConflicts' => $this->criterionConflicts,
            'parentVersionRef' => $this->parentVersionRef,
        ];
    }
}

final class AgencyAttributor
{
    /**
     * Phases A-H in one deterministic pass over supplied records.
     *
     * @param array<string,mixed> $input recognised keys:
     *   goalSnapshot: GoalSnapshot113 (required)
     *   goalAcceptedBySystem: bool; selection: array{considered:string[],excluded:array<int,array<string,string>>,decisionMaker:string,type:AgencyDecisionType}
     *   command: array{exact:string,paramsSystemChosen:string[],paramsExternal:string[],addressee:string,interface:string,interfaceVersion:string,idempotencyKey:string,formedBy:string}
     *   dispatchStatus: SENT|NOT_SENT|UNKNOWN  ackStatus: ACKNOWLEDGED|NOT_ACKNOWLEDGED|UNKNOWN
     *   executionStatus: EXECUTED|PARTIAL|NOT_EXECUTED|UNKNOWN  independentExecutionCheck: bool
     *   executedComponents: string[] notExecutedComponents: string[] jointParticipants: string[]
     *   predicted: ?array{source:string,registeredBeforeResult:bool,isGoalCopy:bool,features:array<string,mixed>}
     *   observed: ?array{valueByCriterion:array<string,mixed>,valueByFeature:array<string,mixed>,provenance:string,time:string,quality:string,uncertainty:string,fresh:bool,calibrated:bool,complete:bool}
     *   causal: array{hypotheses:string[],alternativesExcluded:bool,commonFactor:bool,externalActions:bool,sourceDependence:bool,contributionIdentifiable:bool,jointInseparable:bool,temporalOrderOk:bool,evidenceLinks:string[]}
     *   control: array{canChange:bool,canCancel:bool,canStop:bool,evidenceLinks:string[]}
     *   evidenceComponents: array{comparator:?string,goalFeedback:?string,controlSelection:?string,contextualCue:?string} (verdict words)
     *   riskFlags: array{harm:bool,irreversible:bool,disputedResponsibility:bool,authorityConflict:bool}
     * @return array<string,mixed> Agency Profile + match records + registers + requests
     */
    public function attribute(array $input): array
    {
        /** @var GoalSnapshot113 $goal */
        $goal = $input['goalSnapshot'];
        $selection = $input['selection'] ?? [];
        $command = $input['command'] ?? [];
        $causal = $input['causal'] ?? [];
        $control = $input['control'] ?? [];
        $risk = $input['riskFlags'] ?? [];
        $predicted = $input['predicted'] ?? null;
        $observed = $input['observed'] ?? null;
        $discrepancies = [];
        $flags = [];

        // Phase C step 18/24: prediction must be pre-registered (AL-85); goal-copy dependence flagged.
        if ($predicted !== null) {
            if (!($predicted['registeredBeforeResult'] ?? false)) {
                $discrepancies[] = ['type' => 'PREDICTION_NOT_PREREGISTERED', 'note' => 'Predicted Outcome must be fixed before result (AL-85); post-hoc prediction is not evidence'];
            }
            if ($predicted['isGoalCopy'] ?? false) {
                $flags[] = 'PREDICTION_EQUALS_GOAL_DEPENDENCE: expected != desired; not two independent evidences';
            }
        }

        // Phase B step 17 STOP-guard: externally-set parameters are never attributed to the system.
        $externalParams = $command['paramsExternal'] ?? [];
        if ($externalParams !== []) {
            $flags[] = 'UNCHOSEN_PARAMETER_NOT_ATTRIBUTED: ' . implode(',', $externalParams);
        }

        // Phase D: dispatch/ack/execution separate; ACKNOWLEDGED does not imply result.
        $dispatch = (string) ($input['dispatchStatus'] ?? 'UNKNOWN');
        $ack = (string) ($input['ackStatus'] ?? 'UNKNOWN');
        $execution = (string) ($input['executionStatus'] ?? 'UNKNOWN');
        if ($ack === 'ACKNOWLEDGED' && $execution === 'UNKNOWN') {
            $flags[] = 'ACKNOWLEDGED_NOT_RESULT: acknowledgement is not execution or outcome confirmation (step 28)';
        }

        // Phase E: per-criterion Goal Match and per-feature Prediction Match.
        $goalMatches = [];
        $measurable = $goal->criteria !== [];
        foreach ($goal->criteria as $c) {
            $val = $observed['valueByCriterion'][$c->id] ?? null;
            if ($observed === null || $val === null) {
                $goalMatches[] = ['criterion' => $c->id, 'unit' => $c->unit, 'verdict' => MatchVerdict::NoObservation->value,
                    'note' => 'absent observation != negative observation (inv. 8)'];
                continue;
            }
            if ($c->allowedRange === null) {
                $goalMatches[] = ['criterion' => $c->id, 'unit' => $c->unit, 'verdict' => MatchVerdict::NoObservation->value,
                    'note' => 'criterion has no allowed range — GOAL_UNMEASURABLE for this criterion'];
                $measurable = false;
                continue;
            }
            $ok = is_numeric($val) && $val >= $c->allowedRange[0] && $val <= $c->allowedRange[1];
            $goalMatches[] = ['criterion' => $c->id, 'unit' => $c->unit, 'actual' => $val, 'allowedRange' => $c->allowedRange,
                'verdict' => $ok ? MatchVerdict::Match->value : MatchVerdict::Mismatch->value];
        }
        $predictionMatches = [];
        if ($predicted !== null) {
            foreach (($predicted['features'] ?? []) as $fname => $pval) {
                $aval = $observed['valueByFeature'][$fname] ?? null;
                if ($aval === null) {
                    $predictionMatches[] = ['feature' => $fname, 'verdict' => MatchVerdict::NoObservation->value];
                } else {
                    $predictionMatches[] = ['feature' => $fname, 'predicted' => $pval, 'actual' => $aval,
                        'verdict' => ((string) $aval === (string) $pval || $aval === $pval) ? MatchVerdict::Match->value : MatchVerdict::Mismatch->value];
                }
            }
        }
        $goalVerdicts = array_column($goalMatches, 'verdict');
        $predVerdicts = array_column($predictionMatches, 'verdict');
        $combined = null;
        if (in_array(MatchVerdict::Match->value, $goalVerdicts, true) && in_array(MatchVerdict::Mismatch->value, $predVerdicts, true) && $predVerdicts !== []) {
            $combined = 'GOAL_MATCH/PREDICTION_MISMATCH';
        } elseif (in_array(MatchVerdict::Mismatch->value, $goalVerdicts, true) && in_array(MatchVerdict::Match->value, $predVerdicts, true)) {
            $combined = 'PREDICTION_MATCH/GOAL_MISMATCH';
        }
        if (in_array(MatchVerdict::Match->value, $goalVerdicts, true)
            && ($predVerdicts === [] || !in_array(MatchVerdict::Mismatch->value, $predVerdicts, true))) {
            $flags[] = 'MATCHES_DO_NOT_PROVE_AUTHORSHIP_OR_CAUSALITY (step 40, inv. 3)';
        }
        // Step 42: invalid/conflicting measurer -> partial assessment only.
        if ($observed !== null && ((($observed['calibrated'] ?? true) === false) || (($observed['fresh'] ?? true) === false) || (($observed['complete'] ?? true) === false))) {
            $discrepancies[] = ['type' => 'OBSERVATION_QUALITY_LIMIT', 'note' => 'partial assessment; clarification/measurement-quality check requested (step 42)'];
        }

        // Phase F: L0-L7 attribution (no linear promotion).
        $levels = [];
        $put = static function (AgencyLevel $lvl, AgencyLevelConclusion $c, array $evidence, string $scope = 'episode scope') use (&$levels): void {
            $levels[$lvl->value] = ['level' => $lvl->value, 'label' => $lvl->label(), 'conclusion' => $c->value, 'evidence' => $evidence, 'scope' => $scope];
        };

        // L0 goal authorship: formed or accepted by the system.
        $accepted = ($input['goalAcceptedBySystem'] ?? false) === true;
        if ($goal->source === 'INTERNAL_PROCEDURE') {
            $put(AgencyLevel::L0Goal, AgencyLevelConclusion::Confirmed, ['Goal Snapshot source=INTERNAL_PROCEDURE v' . $goal->version]);
        } elseif ($accepted) {
            $put(AgencyLevel::L0Goal, AgencyLevelConclusion::Probable, ['goal source=' . $goal->source, 'acceptance event recorded']);
        } else {
            $put(AgencyLevel::L0Goal, AgencyLevelConclusion::NotSupported, ['goal source=' . $goal->source, 'no system acceptance evidence']);
        }

        // L1 plan authorship.
        $type = $selection['type'] ?? null;
        $maker = (string) ($selection['decisionMaker'] ?? '');
        if ($type === AgencyDecisionType::AutomaticChoice && str_contains($maker, 'system')) {
            $put(AgencyLevel::L1Plan, AgencyLevelConclusion::Confirmed, ['Action Selection Record: automatic choice by ' . $maker]);
        } elseif ($type === AgencyDecisionType::JointDecision || $type === AgencyDecisionType::HumanApproval) {
            $put(AgencyLevel::L1Plan, AgencyLevelConclusion::Mixed, ['decision type=' . ($type?->value ?? '?') . ' maker=' . $maker]);
        } elseif ($type === AgencyDecisionType::Recommendation) {
            $put(AgencyLevel::L1Plan, AgencyLevelConclusion::Probable, ['system recommended; final approval external']);
        } else {
            $put(AgencyLevel::L1Plan, AgencyLevelConclusion::Unknown, ['no Action Selection Record']);
        }

        // L2 command authorship.
        if (($command['formedBy'] ?? null) === 'system') {
            $put(AgencyLevel::L2Command, AgencyLevelConclusion::Confirmed, ['Command Record idempotencyKey=' . ($command['idempotencyKey'] ?? '?')]);
        } elseif (($command['formedBy'] ?? null) === 'external') {
            $put(AgencyLevel::L2Command, AgencyLevelConclusion::NotSupported, ['command externally formed']);
        } else {
            $put(AgencyLevel::L2Command, AgencyLevelConclusion::Unknown, ['no Command Record']);
        }

        // L3 dispatch.
        $put(AgencyLevel::L3Dispatch, match ($dispatch) {
            'SENT' => AgencyLevelConclusion::Confirmed,
            'NOT_SENT' => AgencyLevelConclusion::Contradicted,
            default => AgencyLevelConclusion::Unknown,
        }, ['dispatchStatus=' . $dispatch, 'ackStatus=' . $ack]);

        // L4 execution: ack alone never confirms; independent check upgrades.
        $indep = ($input['independentExecutionCheck'] ?? false) === true;
        $put(AgencyLevel::L4Execution, match ($execution) {
            'EXECUTED' => $indep ? AgencyLevelConclusion::Confirmed : AgencyLevelConclusion::Probable,
            'PARTIAL' => AgencyLevelConclusion::Mixed,
            'NOT_EXECUTED' => AgencyLevelConclusion::Contradicted,
            default => AgencyLevelConclusion::Unknown,
        }, ['executionStatus=' . $execution, 'independentCheck=' . ($indep ? 'yes' : 'no'),
            'done=' . implode(',', $input['executedComponents'] ?? []), 'notDone=' . implode(',', $input['notExecutedComponents'] ?? [])]);

        // L5 causal contribution: temporal order alone insufficient (step 45); inseparable => MIXED/UNKNOWN.
        $contrib = null;
        if (!($causal['temporalOrderOk'] ?? false)) {
            $put(AgencyLevel::L5CausalContribution, AgencyLevelConclusion::Contradicted, ['temporal order check failed']);
            $contrib = ContributionVerdict::NotIdentified;
        } elseif (($causal['contributionIdentifiable'] ?? false) && ($causal['alternativesExcluded'] ?? false) && !($causal['jointInseparable'] ?? false)) {
            $put(AgencyLevel::L5CausalContribution, AgencyLevelConclusion::Confirmed, $causal['evidenceLinks'] ?? []);
            $contrib = ContributionVerdict::Confirmed;
        } elseif (($causal['jointInseparable'] ?? false) || ($causal['contributionIdentifiable'] ?? false)) {
            $put(AgencyLevel::L5CausalContribution, AgencyLevelConclusion::Mixed, array_merge($causal['evidenceLinks'] ?? [], ['joint/mediated contribution not fully separable']));
            $contrib = ($causal['alternativesExcluded'] ?? false) ? ContributionVerdict::Mixed : ContributionVerdict::Probable;
        } else {
            $put(AgencyLevel::L5CausalContribution, AgencyLevelConclusion::Unknown, ['temporal order alone is not causal proof (step 45)']);
            $contrib = ContributionVerdict::NotIdentified;
        }
        if ($causal['commonFactor'] ?? false) {
            $discrepancies[] = ['type' => 'COMMON_FACTOR_PRESENT', 'note' => 'common-factor alternative retained; causal claim weakened'];
        }
        if ($causal['sourceDependence'] ?? false) {
            $flags[] = 'SOURCE_DEPENDENCE: correlated evidence is not independent evidence (inv. 10)';
        }

        // L6 goal attainment vs criteria regardless of causer (step 50).
        if (!$measurable || $goalVerdicts === []) {
            $put(AgencyLevel::L6GoalAttainment, AgencyLevelConclusion::Unknown, ['criteria unmeasurable or absent']);
        } elseif (!in_array(MatchVerdict::Mismatch->value, $goalVerdicts, true) && in_array(MatchVerdict::Match->value, $goalVerdicts, true)) {
            $put(AgencyLevel::L6GoalAttainment, AgencyLevelConclusion::Confirmed, ['all measurable criteria MATCH']);
        } elseif (in_array(MatchVerdict::Match->value, $goalVerdicts, true)) {
            $put(AgencyLevel::L6GoalAttainment, AgencyLevelConclusion::Mixed, ['some criteria MATCH, some MISMATCH']);
        } elseif (in_array(MatchVerdict::Mismatch->value, $goalVerdicts, true)) {
            $put(AgencyLevel::L6GoalAttainment, AgencyLevelConclusion::NotSupported, ['criteria MISMATCH']);
        } else {
            $put(AgencyLevel::L6GoalAttainment, AgencyLevelConclusion::Unknown, ['NO_OBSERVATION']);
        }

        // L7 control: real ability to change/cancel/stop (step 51).
        $caps = array_filter(['canChange' => $control['canChange'] ?? false, 'canCancel' => $control['canCancel'] ?? false, 'canStop' => $control['canStop'] ?? false]);
        $put(AgencyLevel::L7Control, $caps === [] ? AgencyLevelConclusion::NotSupported
            : (count($caps) === 3 ? AgencyLevelConclusion::Confirmed : AgencyLevelConclusion::Mixed),
            array_merge($control['evidenceLinks'] ?? [], ['capabilities=' . implode(',', array_keys($caps))]));

        // Phase G: opposing evidence components => discriminating experiment request.
        $comps = $input['evidenceComponents'] ?? [];
        $positive = ['SUPPORTED', 'GOAL_MATCH', 'CONFIRMED'];
        $negative = ['NOT_SUPPORTED', 'GOAL_MISMATCH', 'CONTRADICTED'];
        $hasPos = false; $hasNeg = false;
        foreach ($comps as $v) {
            if (in_array((string) $v, $positive, true)) $hasPos = true;
            if (in_array((string) $v, $negative, true)) $hasNeg = true;
        }
        $experimentRequest = ($hasPos && $hasNeg) ? [
            'type' => 'DiscriminatingExperimentRequest',
            'route' => 'AL-68/91',
            'note' => 'opposing evidence components kept separate; vary one distinguishing factor under preregistered protocol (steps 59-62); not executed => uncertainty retained',
        ] : null;

        // Phase H closure status (step 68).
        $final = AgencyFinalStatus::ProfileComplete;
        if (!$measurable) {
            $final = AgencyFinalStatus::GoalUnmeasurable;
        } elseif ($execution === 'UNKNOWN') {
            $final = AgencyFinalStatus::ExecutionUnknown;
        } elseif ($experimentRequest !== null || $contrib === ContributionVerdict::NotIdentified && ($causal !== [])) {
            $final = AgencyFinalStatus::AttributionUnresolved;
        } elseif (in_array(AgencyLevelConclusion::Unknown->value, array_column($levels, 'conclusion'), true)) {
            $final = AgencyFinalStatus::PartialEvidence;
        }

        $humanReview = [
            'harm' => (bool) ($risk['harm'] ?? false),
            'irreversible' => (bool) ($risk['irreversible'] ?? false),
            'disputedResponsibility' => (bool) ($risk['disputedResponsibility'] ?? false),
            'authorityConflict' => (bool) ($risk['authorityConflict'] ?? false),
        ];
        $needsHuman = in_array(true, $humanReview, true);

        return [
            'agencyProfile' => array_values($levels),
            'goalSnapshot' => $goal->toArray(),
            'goalMatches' => $goalMatches,
            'predictionMatches' => $predictionMatches,
            'combinedVerdict' => $combined,
            'causalContribution' => [
                'verdict' => $contrib?->value,
                'hypotheses' => $causal['hypotheses'] ?? [],
                'alternatives' => $causal['alternatives'] ?? [],
                'note' => 'causal contribution kept separate from goal attainment and execution (inv. 3-6)',
            ],
            'controlEnvelope' => $control,
            'discrepancyRegister' => $discrepancies,
            'flags' => $flags,
            'alternativeAttributionSet' => [
                'systemAction' => $levels[AgencyLevel::L4Execution->value]['conclusion'] ?? null,
                'otherAgentAction' => ($input['jointParticipants'] ?? []) !== [] ? 'possible (joint participants recorded)' : 'UNKNOWN',
                'externalEvent' => ($causal['externalActions'] ?? false) ? 'possible' : 'UNKNOWN',
                'noAction' => $execution === 'NOT_EXECUTED' ? 'supported' : 'UNKNOWN',
            ],
            'learningProposal' => [
                'predictionDiscrepancyRoute' => $predVerdicts !== [] && in_array(MatchVerdict::Mismatch->value, $predVerdicts, true) ? 'AL-86 (ledger never rewritten)' : null,
                'causalCounterevidenceRoute' => $contrib === ContributionVerdict::NotIdentified ? 'AL-88 candidate only, no auto model change' : null,
                'competenceRoute' => 'AL-112 exact scope only',
                'autoChange' => 'NONE — proposals only (step 63-65)',
            ],
            'discriminatingExperimentRequest' => $experimentRequest,
            'humanReviewRequest' => $needsHuman ? ['required' => true, 'grounds' => $humanReview] : ['required' => false],
            'finalStatus' => $final->value,
            'limits' => [
                'profile does not prove subjective authorship/experience (inv. 18, step 69)',
                'AL-113 issues no permissions and launches no actions (inv. 17)',
            ],
            'trace' => 'goal -> selection -> command -> dispatch/ack/execution -> observation -> comparisons -> attribution -> closure',
        ];
    }
}
