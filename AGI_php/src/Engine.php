<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use IThink\AgiPhp\Memory\EpisodicBuffer;
use IThink\AgiPhp\Memory\StructuredStore;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * Unified Tick Engine (15_UNIFIED_COGNITIVE_CYCLE.md).
 *
 * 23-field tick card, phases 0–10, prediction branches, outcome types,
 * broadcast tick vs final, six stop conditions from 04 §7.
 *
 * Core sequence per tick:
 *   0. Reset / clear state (15 §5: every tick starts fresh, episode per tick)
 *   1. Goal   — G1/G2/G3 from GoalStack (if needed) / mission text from
 *           18: hierarchical goal stack
 *   2. Sense  — input, lemmas from 01, proposed items to Workspace
 *   3. Workspace — propose/compete/select (12 §W1–W3); score 0..2 scale
 *   4. Route  — Router::selectProcessor() → primary processor ID
 *   5. Predict — PredictiveLoop::predict() with P1–P7 handling
 *   6. Act    — ActionSelector chooses from A1–A5; Go/NoGo columns, RPE
 *   7. Process — profile-specific operation (processor runs its task)
 *   8. Compare & Error — observe, compare, error cause (86 category),
 *           patch OR escalate (predictive loop P2–P7)
 *   9. Broadcast — broadcast.tick payload (12 W4 table); active IDs, deferred,
 *           compete table, scoring variant — this is the ONLY output to other modules
 *   10. Learn  — episode recorded, lesson candidate → StructuredStore, meta check
 *   11. Meta   — ConfidenceAssessor assess; control decision; stop condition
 *   12. Check  — six stop conditions (04 §7): goal achieved, deadline, error cost,
 *           reversibility, conflict, overload
 *   13. Final  — broadcast.final (distinct from broadcast.tick); optional post-tick
 *           summary; must not mix lifecycle with SwiftUI/OpenGL context.
 *
 * Invariants (00BB §1):
 * - one episode per tick (never reused across ticks)
 * - prediction_status ∈ {made, internal_commit, DEFERRED_NO_MODEL}
 * - outcome_type ∈ {observed, internal_commit, deferred, no_model}
 * - broadcast.tick is the ONLY visible output; hidden state bypassing broadcast
 *   is forbidden
 * - error = NOT_APPLICABLE for deferred; RPE for observed; consistency_gain
 *   for internal_commit
 * - confidence is stated with its basis (63): confidence without basis is not
 *   filled
 *
 * Every tick produces a TickCard with all 23 fields (plus extension fields).
 */
final class Engine
{
    /** @var int tick counter per run */
    private int $tickNumber = 0;
    /** @var TickCard */
    private TickCard $tickCard;
    /** @var Workspace */
    private Workspace $workspace;
    /** @var GoalStack */
    private GoalStack $goalStack;
    /** @var PredictiveLoop */
    private PredictiveLoop $predictiveLoop;
    /** @var Router */
    private Router $router;
    /** @var ProcessorDispatcher */
    private ProcessorDispatcher $processorDispatcher;
    /** @var ActionSelector */
    private ActionSelector $actionSelector;
    /** @var ConfidenceAssessor */
    private ConfidenceAssessor $confidenceAssessor;
    /** @var ConflictAnalyzer */
    private ConflictAnalyzer $conflictAnalyzer;
    /** @var EpisodicBuffer */
    private EpisodicBuffer $episodicBuffer;
    /** @var StructuredStore */
    private StructuredStore $structuredStore;
    private ?MemoryRepository $memoryRepository = null;
    /** @var array<string,mixed> last tick card result */
    private array $lastResult = [];

    /** @param array{scoringVariant?:string,processorRegistry?:ProcessorRegistry} $opts */
    public function __construct(array $opts = [])
    {
        $this->memoryRepository = $opts['memoryRepository'] ?? null;
        if ($this->memoryRepository !== null && !$this->memoryRepository instanceof MemoryRepository) {
            throw new \InvalidArgumentException('memoryRepository must be a MemoryRepository');
        }
        $this->workspace = new Workspace($opts['scoringVariant'] ?? Workspace::SCORING_12_W2);
        $this->goalStack = new GoalStack('MIR 4D Agent Mission', new GoalRecord('вопрос'));
        $this->predictiveLoop = new PredictiveLoop();
        $this->router = new Router();
        $processorRegistry = $opts['processorRegistry'] ?? ProcessorRegistry::withBuiltIns();
        if (!$processorRegistry instanceof ProcessorRegistry) {
            throw new \InvalidArgumentException('processorRegistry must be a ProcessorRegistry');
        }
        $this->processorDispatcher = new ProcessorDispatcher($processorRegistry);
        $this->actionSelector = new ActionSelector();
        $this->confidenceAssessor = new ConfidenceAssessor();
        $this->conflictAnalyzer = new ConflictAnalyzer();
        $this->episodicBuffer = new EpisodicBuffer($this->memoryRepository);
        $this->structuredStore = new StructuredStore($this->memoryRepository);
        $this->tickCard = new TickCard();
    }

    /** Reset for a new run. */
    public function reset(): void
    {
        $this->tickNumber = 0;
        $this->tickCard = new TickCard();
        $this->workspace = new Workspace(Workspace::SCORING_12_W2);
        $this->goalStack = new GoalStack('MIR 4D Agent Mission', new GoalRecord('вопрос'));
        $this->predictiveLoop = new PredictiveLoop();
        $this->episodicBuffer = new EpisodicBuffer($this->memoryRepository);
        $this->structuredStore = new StructuredStore($this->memoryRepository);
    }

    /** @return int */
    public function tickNumber(): int
    {
        return $this->tickNumber;
    }

    /** Main tick: phases 0–10 → one TickCard returned. */
    public function runTick(array $input = []): TickCard
    {
        $this->tickNumber++;
        $tc = new TickCard();
        $tc->setNumber($this->tickNumber);

        // ── Phase 0: Reset per-tick state ──
        $this->workspace = new Workspace(Workspace::SCORING_12_W2);
        $this->goalStack = new GoalStack('MIR 4D Agent Mission', new GoalRecord('вопрос'));

        // ── Phase 1: Goal ──
        // GoalRecord may be injected from outside; otherwise use the stack's top text.
        $goalRec = $input['goalRecord'] ?? null;
        if ($goalRec instanceof GoalRecord) {
            $tc->goal = $goalRec->question;
            if ($goalRec->mission !== '') {
                $this->goalStack = new GoalStack($goalRec->mission, $goalRec);
            }
        } else {
            $tc->goal = $this->goalStack->top()['text'] ?? 'вопрос';
        }

        // ── Phase 2: Sense ──
        // Sense: input text / data arrives; lemmas extracted.
        // We accept a pre-prepared lemma array from the caller; the engine
        // does not reimplement 01 extraction, it consumes it.
        $lemmas = $input['lemmas'] ?? [];
        $tc->sense = $lemmas !== [] ? 'lemmas extracted: ' . count($lemmas) . ' шт.' : 'нет входных лемм';

        // Populate Workspace with proposed items from lemmas
        foreach ($lemmas as $i => $l) {
            $wsItem = new WsItem(
                id: $l['id'] ?? 'lem-' . $i,
                kind: 'lemma',
                summary: $l['formulation'] ?? '',
                relevance: 1,
                urgency: 1,
                ignoreCost: 0,
                whySelected: 'поступило на вход (Sense)',
            );
            $this->workspace->propose($wsItem);
        }

        // ── Phase 3: Workspace ──
        // Compete/select up to hard cap 5
        $selection = $this->workspace->select(cap: Workspace::HARD_CAP, why: 'распределение внимания, hard cap 5');
        $activeIds = $selection['selected'];
        $deferredIds = $selection['deferred'];

        // Record active items on tick card
        foreach ($activeIds as $id) {
            $item = $this->workspace->item($id);
            if ($item !== null) {
                $tc->workspaceActive[] = $id;
            }
        }
        foreach ($deferredIds as $id) {
            $tc->workspaceDeferred[] = $id;
        }

        // ── Phase 4: Route ──
        // State diagnosis for Router
        $hasLemmas = $lemmas !== [];
        $lemmasInterpreted = ($input['lemmasInterpreted'] ?? false) === true;
        $hasModel = $input['hasModel'] ?? false;
        $hasAlternative = $input['hasAlternative'] ?? false;
        $checkableDataExists = $input['checkableDataExists'] ?? false;
        $strongPredictionError = $input['strongPredictionError'] ?? false;
        $conflictOpen = $input['conflictOpen'] ?? false;
        $variantsReady = $input['variantsReady'] ?? false;
        $stepClosed = $input['stepClosed'] ?? false;
        $hasOpenQuestion = $input['hasOpenQuestion'] ?? false;
        $overloaded = ($input['overloaded'] ?? false) === true; // explicit upstream signal; automatic measurement remains separate

        $state = [
            'hasLemmas' => $hasLemmas,
            'lemmasInterpreted' => $lemmasInterpreted,
            'hasModel' => $hasModel,
            'hasAlternative' => $hasAlternative,
            'checkableDataExists' => $checkableDataExists,
            'strongPredictionError' => $strongPredictionError,
            'conflictOpen' => $conflictOpen,
            'variantsReady' => $variantsReady,
            'stepClosed' => $stepClosed,
            'hasOpenQuestion' => $hasOpenQuestion,
            'overloaded' => $overloaded,
            'overloadSignalStatus' => array_key_exists('overloaded', $input) ? ($overloaded ? 'OVERLOADED' : 'NOT_OVERLOADED_DECLARED') : 'UNKNOWN',
            'operationsResearchRequested' => isset($input['operationsResearch']) && is_array($input['operationsResearch']),
        ];

        $route = $this->router->selectProcessor($state);
        $tc->processor = $route->primaryProcessor;
        $tc->processorScoringVariant = $this->workspace->scoringVariant;

        // ── Phase 5: Predict ──
        // Build Prediction from state; pass to PredictiveLoop::predict()
        $predictionStatus = PredictionStatus::Made->value;
        if ($hasModel === false) {
            $predictionStatus = PredictionStatus::DeferredNoModel->value;
        }
        // Minimal prediction object
        $prediction = new Prediction(
            status: $predictionStatus,
            horizon: $input['horizon'] ?? '',
            observable: $input['observable'] ?? '',
            threshold: $input['threshold'] ?? '',
            alternatives: $input['alternatives'] ?? [],
            safeTest: $input['safeTest'] ?? '',
        );
        $prediction = $this->predictiveLoop->predict($prediction);
        $tc->predict = $prediction->statement !== '' ? $prediction->statement : $prediction->status;
        $tc->predictionStatus = match ($prediction->status) {
            PredictionStatus::DeferredNoModel->value => PredictionStatus::DeferredNoModel,
            PredictionStatus::Consistency->value => PredictionStatus::Consistency,
            default => PredictionStatus::Made,
        };

        // Prediction outcome type (15 §10) — chosen at phase 6
        $tc->outcomeType = match ($tc->predictionStatus) {
            PredictionStatus::Made => OutcomeType::Observed,
            PredictionStatus::Consistency => OutcomeType::InternalCommit,
            PredictionStatus::DeferredNoModel => OutcomeType::Deferred,
        };

        // ── Phase 6: Act ──
        // Action selection from A1–A5
        $preferredAction = $activeIds !== [] ? 'proceed with selected workspace item' : 'collect_data';
        $alternativeAction = $deferredIds !== [] ? 'defer_decision' : '';
        $candidates = $this->actionSelector->baseCandidates($preferredAction, $alternativeAction);

        // Pick the first applicable candidate; in a real engine the Go/NoGo
        // columns would be populated from the processor's output.
        $selectedCandidate = $candidates[0] ?? null;
        if ($selectedCandidate !== null) {
            $tc->act = $selectedCandidate->description;
        }

        // ── Phase 7: Process ──
        // Route selection is not execution. Only an explicitly registered
        // handler may run; missing handlers remain NOT_REGISTERED.
        $routeReason = $route->rankedNeeds[0]['reason'] ?? 'route reason unavailable';
        $invocation = new ProcessorInvocation(
            invocationId: 'tick-' . $this->tickNumber . ':' . $tc->processor,
            processorId: $tc->processor,
            tickNumber: $this->tickNumber,
            routeReason: $routeReason,
            payload: [
                'goal' => $tc->goal,
                'lemmas' => $lemmas,
                'term_definitions' => $input['termDefinitions'] ?? [],
                'operations_research' => $input['operationsResearch'] ?? null,
                'workspace_active' => $activeIds,
                'workspace_deferred' => $deferredIds,
                'routing_state' => $state,
                'prediction' => [
                    'status' => $prediction->status,
                    'statement' => $prediction->statement,
                    'horizon' => $prediction->horizon,
                    'observable' => $prediction->observable,
                ],
                'selected_action' => $tc->act,
            ],
        );
        $tc->processorExecution = $this->processorDispatcher->dispatch($invocation);
        $executionStatus = $tc->processorExecution['status'] ?? 'UNKNOWN';
        if ($executionStatus === 'COMPLETED') {
            $tc->processBrief = (string) ($tc->processorExecution['result']['summary'] ?? 'handler completed without summary');
        } elseif ($executionStatus === 'FAILED') {
            $tc->processBrief = 'handler failed; see processor_execution.error';
        } else {
            $tc->processBrief = 'handler not executed: ' . $executionStatus;
        }

        // ── Phase 8: Compare & Error ──
        // Observation + comparison + error cause classification
        $observation = $input['observation'] ?? '';
        $observationSource = $input['observationSource'] ?? '';
        $compare = CompareOutcome::Match; // will be set by P4 logic in full system
        if ($observation !== '' && $compare === CompareOutcome::Match) {
            $compare = CompareOutcome::Partial;
        }
        $errorCause = ErrorCauseCategory::DataError; // default; full system uses 86

        // Call predictive loop P2–P7 for observe+compare+error
        if ($observation !== '' || $observationSource !== '') {
            $loopRecord = $this->predictiveLoop->observeAndCompare(
                $prediction,
                $observation,
                $observationSource,
                $compare,
                $errorCause,
                $input['patchFormulation'] ?? null,
                $input['patchBasis'] ?? '',
                $input['escalationTarget'] ?? '',
                $input['nextExpectation'] ?? '',
                $input['criticality'] ?? 'средняя',
            );
            $tc->error = $loopRecord['predictionError'] ?? $errorCause->value;
            // Store conflict info if present
            if (isset($loopRecord['conflict'])) {
                $tc->conflicts = $loopRecord['conflict'];
            }
        } else {
            $tc->error = $errorCause->value;
        }

        // ── Phase 9: Broadcast ──
        // broadcast.tick: the ONLY visible output to other modules
        $broadcast = [
            'activeIds' => $activeIds,
            'activeIndependent' => count($activeIds),
            'deferredIds' => $deferredIds,
            'scoringVariant' => $this->workspace->scoringVariant,
            'competeTable' => $this->workspace->competeTable(),
        ];
        $tc->broadcast = $broadcast;

        // ── Phase 10: Learn ──
        // Record episode (15 phase 9: each tick leaves an episode)
        $episodeId = 'tick-' . $this->tickNumber;
        $executionStatus = $tc->processorExecution['status'] ?? 'UNKNOWN';
        $learnNote = 'такт ' . $this->tickNumber
            . ': route=' . $tc->processor
            . '; handler_execution=' . $executionStatus
            . '; selected_action=' . ($tc->act ?? 'нет выбранного действия')
            . '; action_execution=NOT_ASSERTED';
        $this->episodicBuffer->record([
            'context' => $activeIds,
            'processor' => $tc->processor,
            'processorExecutionStatus' => $executionStatus,
            'processorExecution' => $tc->processorExecution,
            'selectedAction' => $tc->act,
            'actionExecutionStatus' => 'NOT_ASSERTED',
            'outcome' => $tc->outcome,
            'episodeId' => $episodeId,
            'tag' => 'tick',
        ]);
        $tc->episodeId = $episodeId;
        $tc->learnNotes = $learnNote;

        // Candidate lesson → StructuredStore (slow consolidation)
        // The lesson candidate is the error + outcome; it stays candidate until
        // verified by an external check (04 §5, 63). We add it as candidate here.
        $lessonCandidate = [
            'rule' => 'lesson from tick ' . $this->tickNumber,
            'conditions' => 'processor_execution=' . $executionStatus . ', action_execution=NOT_ASSERTED, outcome=' . ($tc->outcome ?? 'не задан') . ', error=' . ($tc->error ?? 'не задан'),
            'status' => 'candidate',
        ];
        $this->structuredStore->addRule($lessonCandidate);

        // ── Phase 11: Meta ──
        // Confidence assessment (63): input includes confidence control params.
        $confInput = [
            'exactFormulation' => $tc->goal,
            'objectiveCriterion' => $input['objectiveCriterion'] ?? null,
            'completeness' => 'complete',
            'dataAccuracy' => 'accurate',
            'independentSources' => 1,
            'commonSourcePresent' => false,
            'measurementVsModel' => 'no model yet' . ($hasModel ? ' model exists' : ''),
            'interpretationAmbiguity' => 'lemmas fresh',
            'sensitivityFlips' => false,
            'sensitiveAssumptions' => [],
            'executionUncertainty' => $tc->error,
            'comparableHistoryExists' => false,
            'errorCost' => $tc->error !== '' ? 'unknown' : 'none',
            'verificationCanChangeDecision' => true,
            'uncheckedCritical' => [],
        ];
        $assessment = $this->confidenceAssessor->assess($confInput);
        $tc->confidence = $assessment['confidence'];
        // Record meta fields
        $tc->conflicts = $tc->conflicts ?? $assessment['decomposition']['competenceScope'] ?? 'нет конфликтов';

        // ── Phase 12: Check ── six stop conditions (04 §7)
        $stopCondition = $this->checkStopConditions($input, $tc);
        $tc->stopCondition = $stopCondition;

        // ── Phase 13: Final ── broadcast.final if applicable
        // Distinct from broadcast.tick; optional post-tick summary.
        // Must NOT create MirEngine / OpenGL context / viewport here.

        $this->lastResult = $tc->toArray();
        return $tc;
    }

    /** six stop conditions (04 §7). */
    private function checkStopConditions(array $input, TickCard $tc): string
    {
        // 1. Goal achieved: success criterion met
        $goalAchieved = false;
        $successCriterion = $input['goalRecord']?->successCriterion ?? '';
        if ($successCriterion !== '' && $successCriterion !== 'неизвестно') {
            // Simplified: if we have a criterion and the act mentions success,
            // we consider the goal achieved for the demo.
            $goalAchieved = mb_stripos($tc->act ?? '', 'успех') !== false
                || mb_stripos($tc->outcome ?? '', 'успех') !== false;
        }

        // 2. Deadline
        $deadline = $input['goalRecord']?->deadline ?? 'неизвестно';
        $deadlineMet = false;
        if ($deadline !== 'неизвестно' && $deadline !== '') {
            // In a real engine we'd compare against a real clock / tick count.
            $deadlineMet = false; // placeholder
        }

        // 3. Error cost
        $errorCost = $input['goalRecord']?->errorCost ?? 'неизвестно';
        $highErrorCost = mb_stripos($errorCost, 'высок') !== false;

        // 4. Reversibility
        $reversibility = $input['goalRecord']?->reversibility ?? null;
        $irreversible = $reversibility === null || $reversibility === ''
            || mb_stripos($reversibility, 'необратимо') !== false;

        // 5. Conflict
        $conflictOpen = $input['conflictOpen'] ?? false;

        // 6. Overload (09 rule 2)
        $overload = $input['overloaded'] ?? false;

        // Determine which condition fired (first found)
        if ($goalAchieved) {
            return 'goal_achieved';
        }
        if ($deadlineMet) {
            return 'deadline_met';
        }
        if ($conflictOpen) {
            return 'conflict';
        }
        if ($overload) {
            return 'overload';
        }
        if ($irreversible && $highErrorCost) {
            return 'irreversible_high_error';
        }
        return 'none';
    }

    /** @return array<string,mixed> */
    public function lastResult(): array
    {
        return $this->lastResult;
    }

    /** @return array<string,mixed> */
    public function lastTickCard(): array
    {
        return $this->lastResult;
    }
}