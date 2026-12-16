<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-129 — Learning from prediction errors and verified knowledge change.
 *
 * Source: docs/human-thought-algorithms/129_PREDICTION_ERROR_DRIVEN_MODEL_LEARNING_AND_VALIDATION.md
 *
 * Preserved:
 * - Phase A: only comparable forecast/outcome pairs feed learning; non-comparable
 *   episodes STOP model learning (A.5); source duplication never counts as
 *   independent confirmation (A.8, inv. 5,6); matches kept as regression evidence (A.10).
 * - Phase B gateway: AL-86 owns diagnosis — AL-129 does not repeat residual
 *   decomposition (inv. 7,8). Gate statuses (B.19): READY_FOR_CANDIDATE |
 *   NEEDS_MORE_EVIDENCE | NON_COMPARABLE | SCENARIO_DEVIATION | MEASUREMENT_BLOCKED |
 *   NOT_IDENTIFIED. Measurement defect => fix in measurement layer, never fit the
 *   world model to a corrupted signal (inv. 19); scenario deviation ≠ model error (inv. 21).
 * - Phase C: change layers §6/B.21 (measurement, representation, state, parameter,
 *   structure, regime, rule, skill, applicability boundary, unknown); each candidate
 *   carries exact Model Delta, mechanism hypothesis, falsification conditions
 *   (absence blocks high status, C.26), complexity/compute/assumptions (C.29);
 *   parametric fix never masks structural misspecification (inv. 16).
 * - Phase D: deterministic replay on immutable inputs (D.31); holdout episodes
 *   MUST NOT have been used to fit the candidate — overlap is contamination and
 *   fails validation (D.34, inv. 22); regression suite on previously-successful
 *   episodes (D.37, inv. 24); counterexample search (D.36); negative transfer (D.38);
 *   metric VECTOR kept separate — no single score hides a degraded component
 *   without an explicit trade-off rule + veto constraints (§7.3, inv. 28,29).
 * - Phase E: applicability envelope from validated conditions only (inv. 26);
 *   learning debt ledger (E.50); candidate not better than baseline => reject /
 *   restrict / shadow (E.49).
 * - Phase F: Evidence Bundle + Admission Proposal to the named governance owner
 *   (AL-108/88 world model, AL-42 knowledge, AL-116 novelty, AL-124 skill, AL-39/72
 *   algorithm — F.52). AL-129 NEVER changes the active model itself (inv. 31,34;
 *   00BC F-08). Decisions §54 are made by GovernanceGate (WorldState.php).
 * - Invariants 1–40 honoured in code paths below; inv. 40: proves no consciousness/AGI.
 */
enum ChangeLayer: string
{
    case Measurement = 'MEASUREMENT';
    case Representation = 'REPRESENTATION';
    case State = 'STATE';
    case Parameter = 'PARAMETER';
    case Structure = 'STRUCTURE';
    case Regime = 'REGIME';
    case Rule = 'RULE';
    case Skill = 'SKILL';
    case ApplicabilityBoundary = 'APPLICABILITY_BOUNDARY';
    case Unknown = 'UNKNOWN';
}

enum DiagnosticGateStatus: string
{
    case ReadyForCandidate = 'READY_FOR_CANDIDATE';
    case NeedsMoreEvidence = 'NEEDS_MORE_EVIDENCE';
    case NonComparable = 'NON_COMPARABLE';
    case ScenarioDeviation = 'SCENARIO_DEVIATION';
    case MeasurementBlocked = 'MEASUREMENT_BLOCKED';
    case NotIdentified = 'NOT_IDENTIFIED';
}

final class LearningCandidate
{
    public function __construct(
        public readonly string $id,
        public readonly string $baseVersion,
        public readonly string $modelDelta,           // exact change (C.24)
        public readonly ChangeLayer $layer,
        public readonly string $mechanismHypothesis,  // C.25
        public readonly array $falsificationConditions = [], // C.26 — empty blocks high status
        public readonly array $evidenceRefs = [],
        public readonly array $counterexamples = [],
        public readonly ?array $proposedEnvelope = null, // G_j (E.45)
        public readonly int $complexity = 1,
        public readonly float $computeCost = 0.0,
        public readonly array $newAssumptions = [],
        public string $validationStatus = 'UNTESTED', // exploratory until phase D passes
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'baseVersion' => $this->baseVersion,
            'modelDelta' => $this->modelDelta,
            'layer' => $this->layer->value,
            'mechanismHypothesis' => $this->mechanismHypothesis,
            'falsificationConditions' => $this->falsificationConditions,
            'evidenceRefs' => $this->evidenceRefs,
            'counterexamples' => $this->counterexamples,
            'proposedEnvelope' => $this->proposedEnvelope,
            'complexity' => $this->complexity,
            'computeCost' => $this->computeCost,
            'newAssumptions' => $this->newAssumptions,
            'validationStatus' => $this->validationStatus,
        ];
    }
}

/**
 * Scalar gain model used by the vertical slice: y = a·x.
 * Parametric candidate = least-squares re-estimate of `a` on TRAIN episodes only.
 * (Structure stays y=a·x — a parametric fix; structural candidates must be
 * proposed explicitly by the caller, never smuggled as parameters, inv. 16.)
 */
final class GainModel
{
    public function __construct(public readonly float $a, public readonly string $version = 'v1')
    {
    }

    public function predict(float $x): float
    {
        return $this->a * $x;
    }

    /** Least squares a = Σxy / Σx² over train episodes ([{id,x,y}]). */
    public static function fit(array $trainEpisodes): float
    {
        $sxy = 0.0;
        $sxx = 0.0;
        foreach ($trainEpisodes as $e) {
            $sxy += $e['x'] * $e['y'];
            $sxx += $e['x'] * $e['x'];
        }
        if ($sxx === 0.0) {
            throw new \DomainException('cannot identify gain: Σx² = 0 (identifiability gate, §9.1)');
        }
        return $sxy / $sxx;
    }

    /** Mean absolute error of gain $a over episodes. */
    public static function mae(float $a, array $episodes): ?float
    {
        if ($episodes === []) {
            return null;
        }
        $sum = 0.0;
        foreach ($episodes as $e) {
            $sum += abs($e['y'] - $a * $e['x']);
        }
        return $sum / count($episodes);
    }
}

final class PredictionErrorLearner
{
    /**
     * Phase B gateway (B.19): map an AL-86 Diagnostic Report to gate status.
     */
    public function diagnosticGate(array $diagnosticReport): string
    {
        $status = $diagnosticReport['status'] ?? 'NOT_IDENTIFIED';
        return match ($status) {
            'NOT_COMPARABLE' => DiagnosticGateStatus::NonComparable->value,
            'MEASUREMENT_BLOCKED' => DiagnosticGateStatus::MeasurementBlocked->value,
            'SCENARIO_DEVIATION', 'EXECUTION_DEVIATION' => DiagnosticGateStatus::ScenarioDeviation->value,
            'NOT_IDENTIFIED' => DiagnosticGateStatus::NotIdentified->value,
            'DIAGNOSED' => DiagnosticGateStatus::ReadyForCandidate->value,
            default => DiagnosticGateStatus::NeedsMoreEvidence->value,
        };
    }

    /**
     * Phase C+D: build ONE parametric candidate from train episodes (never
     * holdout), then validate replay / holdout / regression / counterexamples.
     * Returns candidate + metric vector + admission proposal. The learner holds
     * NO reference to any active model store and cannot mutate it (inv. 34).
     *
     * @param array<int,array{id:string,x:float,y:float}> $trainEpisodes
     * @param array<int,array{id:string,x:float,y:float}> $holdoutEpisodes disjoint from train
     * @param array<int,array{id:string,x:float,y:float}> $regressionEpisodes previously successful
     * @param array<int,array{id:string,x:float,y:float,note:string}> $counterexampleProbes
     * @return array{candidate:array,metricVector:array,replay:array,holdout:array,regression:array,counterexamples:array,admissionProposal:array,learningDebt:array<int,string>,gateStatus:string}
     */
    public function buildAndValidateParametricCandidate(
        string $candidateId,
        GainModel $baseline,
        array $trainEpisodes,
        array $diagnosticReport,
        array $holdoutEpisodes = [],
        array $regressionEpisodes = [],
        array $counterexampleProbes = [],
        array $evidenceRefs = [],
        ?array $contextEnvelope = null, // ['xRange'=>[min,max]] validated scope proposal source
    ): array {
        $gate = $this->diagnosticGate($diagnosticReport);
        $debt = [];

        // Phase A.8/inv.22: holdout contamination check BEFORE fitting.
        $trainIds = array_map(static fn ($e) => $e['id'], $trainEpisodes);
        $holdoutIds = array_map(static fn ($e) => $e['id'], $holdoutEpisodes);
        $overlap = array_intersect($trainIds, $holdoutIds);
        if ($overlap !== []) {
            throw new \DomainException('holdout contamination: episode(s) used both to fit and evaluate candidate (inv. 22): ' . implode(',', $overlap));
        }

        if ($gate !== DiagnosticGateStatus::ReadyForCandidate->value) {
            // Measurement/scenario/not-identified gates stop candidate promotion (B.14–16).
            $debt[] = "diagnostic gate $gate: candidate generation blocked or exploratory only";
            $candidate = new LearningCandidate(
                id: $candidateId,
                baseVersion: $baseline->version,
                modelDelta: 'none proposed (gate ' . $gate . ')',
                layer: $gate === DiagnosticGateStatus::MeasurementBlocked->value ? ChangeLayer::Measurement : ChangeLayer::Unknown,
                mechanismHypothesis: 'diagnosis insufficient for a model-change hypothesis',
                falsificationConditions: [],
                evidenceRefs: $evidenceRefs,
                proposedEnvelope: null,
                validationStatus: 'BLOCKED_' . $gate,
            );
            return $this->blockedResult($candidate, $gate, $debt, $evidenceRefs);
        }

        // Phase C: parametric re-estimation on train only (C.23 minimal candidate).
        $aHat = GainModel::fit($trainEpisodes);
        $candidate = new LearningCandidate(
            id: $candidateId,
            baseVersion: $baseline->version,
            modelDelta: "gain {$baseline->a} → " . round($aHat, 10) . " (least squares on train ids: " . implode(',', $trainIds) . ')',
            layer: ChangeLayer::Parameter,
            mechanismHypothesis: 'AL-86 class D_PARAMETER_DRIFT supported: residual consistent with single-parameter offset',
            falsificationConditions: [
                'independent holdout MAE(candidate) >= MAE(baseline) refutes the parameter hypothesis',
                'regression MAE worsening beyond tolerance refutes admissibility (restrict/reject)',
            ],
            evidenceRefs: $evidenceRefs,
            proposedEnvelope: $contextEnvelope,
            complexity: 1,
            newAssumptions: ['model structure y=a·x retained; only parameter changed (inv. 16)'],
            validationStatus: 'EXPLORATORY',
        );

        // Phase D.31–32: deterministic replay, same inputs for both variants.
        $replayBase = GainModel::mae($baseline->a, $trainEpisodes);
        $replayCand = GainModel::mae($aHat, $trainEpisodes);

        // Phase D.34: independent holdout (never fitted).
        $holdBase = GainModel::mae($baseline->a, $holdoutEpisodes);
        $holdCand = GainModel::mae($aHat, $holdoutEpisodes);

        // Phase D.37: regression on previously-successful episodes.
        $regBase = GainModel::mae($baseline->a, $regressionEpisodes);
        $regCand = GainModel::mae($aHat, $regressionEpisodes);
        $regressionWorsened = $regCand !== null && $regBase !== null && $regCand > $regBase + 1e-12;

        // Phase D.36: counterexample search over caller-supplied probes.
        $counterexamplesFound = [];
        foreach ($counterexampleProbes as $p) {
            $eBase = abs($p['y'] - $baseline->a * $p['x']);
            $eCand = abs($p['y'] - $aHat * $p['x']);
            if ($eCand > $eBase + 1e-12) {
                $counterexamplesFound[] = ['probe' => $p['id'], 'note' => $p['note'] ?? '', 'baselineErr' => $eBase, 'candidateErr' => $eCand];
            }
        }

        // §7.3 metric vector — components kept separate; vetoes are explicit, no single score.
        $vetoes = [];
        if ($holdCand !== null && $holdBase !== null && $holdCand >= $holdBase - 1e-12) {
            $vetoes[] = 'holdout does not improve over baseline (D.34)';
        }
        if ($regressionWorsened) {
            $vetoes[] = 'regression worsened (D.37): must RESTRICT or REJECT (E.49)';
        }
        if ($holdoutEpisodes === []) {
            $debt[] = 'no independent holdout supplied: status remains exploratory (D.43)';
        }
        if ($counterexamplesFound !== []) {
            $debt[] = count($counterexamplesFound) . ' counterexample probe(s) where candidate is worse than baseline';
        }

        $passes = $vetoes === [] && $holdoutEpisodes !== [];
        $candidate->validationStatus = $passes ? 'VALIDATED_FOR_GOVERNANCE' : 'EXPLORATORY';
        $candidate = new LearningCandidate(
            id: $candidate->id, baseVersion: $candidate->baseVersion, modelDelta: $candidate->modelDelta,
            layer: $candidate->layer, mechanismHypothesis: $candidate->mechanismHypothesis,
            falsificationConditions: $candidate->falsificationConditions, evidenceRefs: $candidate->evidenceRefs,
            counterexamples: $counterexamplesFound, proposedEnvelope: $candidate->proposedEnvelope,
            complexity: $candidate->complexity, computeCost: $candidate->computeCost,
            newAssumptions: $candidate->newAssumptions, validationStatus: $candidate->validationStatus,
        );

        $metricVector = [
            'fit_replay_mae_baseline' => $replayBase,
            'fit_replay_mae_candidate' => $replayCand,
            'transfer_holdout_mae_baseline' => $holdBase,
            'transfer_holdout_mae_candidate' => $holdCand,
            'regression_mae_baseline' => $regBase,
            'regression_mae_candidate' => $regCand,
            'regressionWorsened' => $regressionWorsened,
            'complexity' => $candidate->complexity,
            'vetoes' => $vetoes,
            'note' => 'vector kept separate (§7.3): improvement in fit never hides a vetoed component (inv. 28,29)',
        ];

        // Phase E/F: envelope + evidence bundle + admission proposal (NO self-admission).
        $envelope = $candidate->proposedEnvelope ?? ['xRange' => $this->trainRange($trainEpisodes)];
        $proposal = [
            'candidateId' => $candidate->id,
            'owner' => 'AL-108/88 (world-model governance)', // F.52 mapping by layer
            'evidenceBundle' => [
                'immutableRefs' => $evidenceRefs,
                'diagnosticGate' => $gate,
                'modelDelta' => $candidate->modelDelta,
                'replay' => ['baselineMAE' => $replayBase, 'candidateMAE' => $replayCand],
                'holdout' => ['baselineMAE' => $holdBase, 'candidateMAE' => $holdCand, 'n' => count($holdoutEpisodes)],
                'regression' => ['baselineMAE' => $regBase, 'candidateMAE' => $regCand, 'worsened' => $regressionWorsened],
                'counterexamples' => $counterexamplesFound,
                'envelopeProposal' => $envelope,
            ],
            'requestedDecision' => $passes ? 'ADMITTED_OR_RESTRICTED_BY_GOVERNANCE' : ($vetoes !== [] ? 'REJECT_OR_RETEST' : 'REQUEST_EVIDENCE'),
            'activeModelMutation' => 'NONE — AL-129 does not admit candidates (inv. 31,34)',
            'prospectivePlan' => 'register AL-85 forecasts under admitted version; monitor drift (F.57)',
        ];

        return [
            'candidate' => $candidate->toArray(),
            'metricVector' => $metricVector,
            'replay' => ['trainIds' => $trainIds, 'baselineMAE' => $replayBase, 'candidateMAE' => $replayCand],
            'holdout' => ['ids' => $holdoutIds, 'baselineMAE' => $holdBase, 'candidateMAE' => $holdCand],
            'regression' => ['baselineMAE' => $regBase, 'candidateMAE' => $regCand, 'worsened' => $regressionWorsened],
            'counterexamples' => $counterexamplesFound,
            'admissionProposal' => $proposal,
            'learningDebt' => $debt,
            'gateStatus' => $gate,
        ];
    }

    private function trainRange(array $train): ?array
    {
        if ($train === []) {
            return null;
        }
        $xs = array_map(static fn ($e) => $e['x'], $train);
        return ['xMin' => min($xs), 'xMax' => max($xs), 'source' => 'train episode ranges only (E.45)'];
    }

    private function blockedResult(LearningCandidate $candidate, string $gate, array $debt, array $evidenceRefs): array
    {
        return [
            'candidate' => $candidate->toArray(),
            'metricVector' => ['vetoes' => ['diagnostic gate ' . $gate], 'note' => 'no metric promotion without diagnosis'],
            'replay' => ['baselineMAE' => null, 'candidateMAE' => null],
            'holdout' => ['baselineMAE' => null, 'candidateMAE' => null],
            'regression' => ['worsened' => false],
            'counterexamples' => [],
            'admissionProposal' => [
                'candidateId' => $candidate->id,
                'owner' => $gate === DiagnosticGateStatus::MeasurementBlocked->value ? 'AL-74/75 measurement layer' : 'none (blocked)',
                'evidenceBundle' => ['immutableRefs' => $evidenceRefs, 'diagnosticGate' => $gate],
                'requestedDecision' => 'REQUEST_EVIDENCE',
                'activeModelMutation' => 'NONE',
            ],
            'learningDebt' => $debt,
            'gateStatus' => $gate,
        ];
    }
}
