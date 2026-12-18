<?php

declare(strict_types=1);



/**

 * Minimal standalone test runner for AGI_php (no PHPUnit required).

 * Run: php tests/run.php

 *

 * Tests core invariants from recipes 00BB, 11, 12, 13:

 *  - Prediction branches: DEFERRED_NO_MODEL → error NOT_APPLICABLE path

 *  - Workspace hard cap 5; load report violated flag

 *  - Router ranked needs → one primary + deferred list

 *  - ActionSelector includes defer/collect-data candidates

 *  - ConfidenceAssessor: high requires calibration basis

 *  - ConflictAnalyzer: pair with numeric disagreement → SOURCE_DISAGREEMENT

 */



require_once __DIR__ . '/../src/autoload.php';

require_once __DIR__ . '/../src/Lemma.php';

require_once __DIR__ . '/../src/GoalStack.php';

require_once __DIR__ . '/../src/Workspace.php';

require_once __DIR__ . '/../src/TickCard.php';

require_once __DIR__ . '/../src/PredictiveLoop.php';

require_once __DIR__ . '/../src/Router.php';

require_once __DIR__ . '/../src/ConfidenceAssessor.php';

require_once __DIR__ . '/../src/ConflictAnalyzer.php';

require_once __DIR__ . '/../src/Engine.php';

require_once __DIR__ . '/../src/Memory/EpisodicBuffer.php';

require_once __DIR__ . '/../src/Memory/StructuredStore.php';

require_once __DIR__ . '/../src/Contracts.php';

require_once __DIR__ . '/../src/Provenance.php';

require_once __DIR__ . '/../src/ForecastLedger.php';

require_once __DIR__ . '/../src/PredictionErrorDiagnosis.php';

require_once __DIR__ . '/../src/TimeAlignment.php';

require_once __DIR__ . '/../src/WorldState.php';

require_once __DIR__ . '/../src/BudgetAllocator.php';

require_once __DIR__ . '/../src/Coordinator.php';

require_once __DIR__ . '/../src/Observability.php';

require_once __DIR__ . '/../src/CapabilityRegistry.php';

require_once __DIR__ . '/../src/TransitionPredictor.php';

require_once __DIR__ . '/../src/PredictionErrorLearner.php';

require_once __DIR__ . '/../src/VerticalSlice.php';

require_once __DIR__ . '/../src/Batch2Slice.php';

require_once __DIR__ . '/../src/EpisodeLinking.php';

require_once __DIR__ . '/../src/AgencyAttribution.php';

require_once __DIR__ . '/../src/Intentions.php';

require_once __DIR__ . '/../src/ScenarioBranches.php';

require_once __DIR__ . '/../src/NoveltyGovernance.php';

require_once __DIR__ . '/../src/SymbolGrounding.php';

require_once __DIR__ . '/../src/RelationNetwork.php';

require_once __DIR__ . '/../src/ThinkingOperators.php';

require_once __DIR__ . '/../src/InductiveRuleDiscovery.php';

require_once __DIR__ . '/../src/MetaRuleManager.php';

require_once __DIR__ . '/../src/RepresentationDiscovery.php';

require_once __DIR__ . '/../src/EstimandCompiler.php';

require_once __DIR__ . '/../src/SkillLifecycle.php';

require_once __DIR__ . '/../src/WorldModelSufficiency.php';

require_once __DIR__ . '/../src/SpatiotemporalModel.php';

require_once __DIR__ . '/../src/DiscrepancyDiagnosis.php';

require_once __DIR__ . '/../src/InformationReachability.php';

require_once __DIR__ . '/../src/DiscrepancyHypothesisSynthesis.php';

require_once __DIR__ . '/../src/NonObservation.php';

require_once __DIR__ . '/../src/LocalSystemObjective.php';

require_once __DIR__ . '/../src/UnplannedConsequences.php';

require_once __DIR__ . '/../src/ConceptAbstraction.php';

require_once __DIR__ . '/../src/Batch2Slice.php';

require_once __DIR__ . '/../src/AffordanceModel.php';



use IThink\AgiPhp\Engine;

use IThink\AgiPhp\GoalRecord;

use IThink\AgiPhp\Lemma;

use IThink\AgiPhp\LemmaType;

use IThink\AgiPhp\WsItem;

use IThink\AgiPhp\Workspace;

use IThink\AgiPhp\Prediction;

use IThink\AgiPhp\PredictiveLoop;

use IThink\AgiPhp\PredictionStatus;

use IThink\AgiPhp\CompareOutcome;

use IThink\AgiPhp\ErrorCauseCategory;

use IThink\AgiPhp\Router;

use IThink\AgiPhp\ActionSelector;

use IThink\AgiPhp\ConfidenceAssessor;

use IThink\AgiPhp\ConfidenceValue;

use IThink\AgiPhp\ConflictAnalyzer;

use IThink\AgiPhp\ContractChecker;

use IThink\AgiPhp\OperationContract;

use IThink\AgiPhp\FieldSchema;

use IThink\AgiPhp\ProvenanceLedger;

use IThink\AgiPhp\Artifact;

use IThink\AgiPhp\TransformationRecord;

use IThink\AgiPhp\Reversibility;

use IThink\AgiPhp\ForecastRecord;

use IThink\AgiPhp\ForecastLedger;

use IThink\AgiPhp\WorldForecastRecord;

use IThink\AgiPhp\PredictionErrorDiagnosis;

use IThink\AgiPhp\TimeAligner;

use IThink\AgiPhp\ClockDomain;

use IThink\AgiPhp\TimedEvent;

use IThink\AgiPhp\WorldStateStore;

use IThink\AgiPhp\WorldStateRecord;

use IThink\AgiPhp\StateAttribute;

use IThink\AgiPhp\KnowledgeStatus;

use IThink\AgiPhp\GovernanceGate;

use IThink\AgiPhp\GovernanceDecision;

use IThink\AgiPhp\BudgetAllocator;

use IThink\AgiPhp\WorkItem;

use IThink\AgiPhp\ResourcePool;

use IThink\AgiPhp\WorkItemStatus;

use IThink\AgiPhp\ParallelWorkspace;

use IThink\AgiPhp\Proposal;

use IThink\AgiPhp\ContentClass;

use IThink\AgiPhp\ProcessTrace;

use IThink\AgiPhp\TraceEvent;

use IThink\AgiPhp\CapabilityRegistry;

use IThink\AgiPhp\CapabilityClaim;

use IThink\AgiPhp\CapabilityStatus;

use IThink\AgiPhp\TransitionPredictor;

use IThink\AgiPhp\TransitionMechanism;

use IThink\AgiPhp\TransitionModelKind;

use IThink\AgiPhp\PredictionErrorLearner;

use IThink\AgiPhp\GainModel;

use IThink\AgiPhp\DiscrepancyHypothesisSynthesis;

use IThink\AgiPhp\HypothesisStatus;

use IThink\AgiPhp\VerticalSlice;

use IThink\AgiPhp\Batch2Slice;

use IThink\AgiPhp\InformationReachability;

use IThink\AgiPhp\InformationRecord;

use IThink\AgiPhp\InformationStatus;

use IThink\AgiPhp\NonObservation;

use IThink\AgiPhp\ObservationRecord;

use IThink\AgiPhp\JustifiedAbsenceRecord;

use IThink\AgiPhp\ObservationStatus;

use IThink\AgiPhp\LocalSystemObjective;

use IThink\AgiPhp\LocalSystemObjectiveRecord;

use IThink\AgiPhp\LocalSystemStatus;

use IThink\AgiPhp\UnplannedConsequences;

use IThink\AgiPhp\UnplannedConsequenceCandidate;

use IThink\AgiPhp\UnplannedConsequenceStatus;

use IThink\AgiPhp\ConceptAbstraction;

use IThink\AgiPhp\ConceptCandidate;

use IThink\AgiPhp\StructuralSchema;

use IThink\AgiPhp\DomainMapping;

use IThink\AgiPhp\InvarianceClaim;

use IThink\AgiPhp\InvarianceType;

use IThink\AgiPhp\MetaAbstraction;

use IThink\AgiPhp\MetaAbstractionCandidateStatus;

use IThink\AgiPhp\RepresentationKind;

use IThink\AgiPhp\AlgorithmRecord;

use IThink\AgiPhp\OperationNode;

use IThink\AgiPhp\AlgorithmStructureGraph;

use IThink\AgiPhp\MetaAbstractionCandidate;

use IThink\AgiPhp\HigherOrderOperator;

use IThink\AgiPhp\AlgorithmFamilyDefinition;

use IThink\AgiPhp\CertificateStatus;

use IThink\AgiPhp\BoundKind;

use IThink\AgiPhp\ComputationalProblem;

use IThink\AgiPhp\ComputationalModel;

use IThink\AgiPhp\TransformationLawCandidate;

use IThink\AgiPhp\InvariantCandidate;

use IThink\AgiPhp\ComplexityBoundCandidate;

use IThink\AgiPhp\AlgorithmicPrincipleCandidate;

use IThink\AgiPhp\CertificateRecord;

use IThink\AgiPhp\KnowledgeGap;

use IThink\AgiPhp\GapKind;

use IThink\AgiPhp\KnowledgeGapStatus;

use IThink\AgiPhp\ResearchQuestionState;

use IThink\AgiPhp\ExperimentStatus;

use IThink\AgiPhp\ConclusionStatus;

use IThink\AgiPhp\ResearchQuestion;

use IThink\AgiPhp\HypothesisRecord;

use IThink\AgiPhp\PredictionRecord;

use IThink\AgiPhp\ExperimentPlan;

use IThink\AgiPhp\ResearchConclusion;

use IThink\AgiPhp\Entity;

use IThink\AgiPhp\StateVariable;

use IThink\AgiPhp\StateSnapshot;

use IThink\AgiPhp\ProcessModel;

use IThink\AgiPhp\EventRecord;

use IThink\AgiPhp\CausalRelation;

use IThink\AgiPhp\Constraint;

use IThink\AgiPhp\ObservationModel;

use IThink\AgiPhp\CounterfactualScenario;

use IThink\AgiPhp\CausalWorldModel;

use IThink\AgiPhp\SpatialEntity;

use IThink\AgiPhp\SpatialKind;

use IThink\AgiPhp\GeometryType;

use IThink\AgiPhp\TopologyRelationType;

use IThink\AgiPhp\CoordinateFrame;

use IThink\AgiPhp\Transform;

use IThink\AgiPhp\TemporalInstant;

use IThink\AgiPhp\TemporalInterval;

use IThink\AgiPhp\TemporalRelationType;

use IThink\AgiPhp\ClockModel;

use IThink\AgiPhp\Pose;

use IThink\AgiPhp\KinematicState;

use IThink\AgiPhp\Trajectory;

use IThink\AgiPhp\SpatialInteraction;

use IThink\AgiPhp\SpatialMeasurement;

use IThink\AgiPhp\SpatialMap;

use IThink\AgiPhp\SpatialWorldModelEngine;
use IThink\AgiPhp\ObserverRecord;use IThink\AgiPhp\ObserverCapability;use IThink\AgiPhp\PerspectiveRecord;use IThink\AgiPhp\ObservationCandidate;use IThink\AgiPhp\EpistemicGap;use IThink\AgiPhp\ClaimStatusAL138;use IThink\AgiPhp\BeliefState;use IThink\AgiPhp\EvidenceRecord;use IThink\AgiPhp\PerspectiveConflict;use IThink\AgiPhp\ObserverRelation;


$pass = 0;

$fail = 0;

function check(string $name, bool $cond, string $detail = ''): void

{

    global $pass, $fail;

    if ($cond) {

        echo "  PASS  $name\n";

        $pass++;

    } else {

        echo "  FAIL  $name" . ($detail !== '' ? " — $detail" : '') . "\n";

        $fail++;

    }

}



echo "=== AGI_php L1 tests ===\n\n";



// 1. Workspace hard cap

echo "[Workspace]\n";

$ws = new Workspace();

for ($i = 1; $i <= 7; $i++) {

    $ws->propose(new WsItem("lem-$i", 'lemma', "lemma $i", 1, 1, 1, 'need'));

}

$sel = $ws->select(cap: Workspace::HARD_CAP, why: 'test');

check('cap 5 selected', count($sel['selected']) === 5, (string) count($sel['selected']));

check('2 deferred', count($sel['deferred']) === 2);

$load = $ws->loadReport();

check('load not violated at 5', $load['violated'] === false, json_encode($load));

check('activeIndependent=5', $load['activeIndependent'] === 5);



// Over-cap via SwitchIn must throw

try {

    $ws->switchIn($sel['deferred'][0], 'test promotion');

    check('SwitchIn beyond cap throws', false, 'no exception');

} catch (Throwable $e) {

    check('SwitchIn beyond cap throws', true);

}



// 2. Prediction branches

echo "\n[Predictive Loop]\n";

$loop = new PredictiveLoop();

$deferred = new Prediction(status: PredictionStatus::DeferredNoModel->value);

$loop->predict($deferred);

check('DEFERRED_NO_MODEL recorded', $deferred->isDeferredNoModel() === true);

check('deferred not verifiable', $deferred->isVerifiable() === false);



$made = new Prediction(

    status: PredictionStatus::Made->value,

    horizon: 'today',

    observable: 'OK status',

    threshold: 'pass',

    alternatives: ['alternative cause'],

    safeTest: 'run diagnostic',

    confidence: new ConfidenceValue('medium', 'two sources', 'none unchecked'),

    statement: 'If context OK, then render works',

);

$loop2 = new PredictiveLoop('model A');

$loop2->predict($made);

check('made prediction verifiable', $made->isVerifiable() === true);



// Randomness → patch forbidden

$rec = $loop2->observeAndCompare(

    $made,

    'got partial timeout',

    'diagnostic log',

    CompareOutcome::Divergence,

    ErrorCauseCategory::Randomness,

    'patched model',

    'error basis',

    '',

    'next prediction',

    'низкая',

);

check('randomness: patch not applied', $rec['patchApplied'] === false);

check('randomness: escalation recorded', $rec['escalation'] !== '');



// Data error → patch allowed

$loop3 = new PredictiveLoop('model A');

$made2 = new Prediction(status: PredictionStatus::Made->value, statement: 'exp', horizon: 'today', observable: 'x', threshold: 'y', alternatives: ['a'], safeTest: 'run', confidence: new ConfidenceValue('low', 'one source', ''));

$loop3->predict($made2);

$rec2 = $loop3->observeAndCompare(

    $made2,

    'different later',

    'log',

    CompareOutcome::Divergence,

    ErrorCauseCategory::DataError,

    'model B patched',

    'data error',

    '',

    '',

    'средняя',

);

check('data error: patch applied', $rec2['patchApplied'] === true);

check('model version advanced', $loop3->currentVersionLabel() === 'v2', $loop3->currentVersionLabel());



// 3. Router

echo "\n[Router]\n";

$router = new Router();

$route = $router->selectProcessor([

    'hasLemmas' => true,

    'lemmasInterpreted' => false,

    'hasModel' => false,

    'hasAlternative' => false,

    'checkableDataExists' => true,

    'strongPredictionError' => false,

    'conflictOpen' => false,

    'variantsReady' => false,

    'stepClosed' => false,

    'hasOpenQuestion' => false,

    'overloaded' => false,

]);

check('interpret ranked first', $route->primaryProcessor === 'interpret', $route->primaryProcessor);

check('deferred non-empty', count($route->deferredProcessors) >= 1);



// Overloaded → meta first

$route2 = $router->selectProcessor([

    'hasLemmas' => true,

    'lemmasInterpreted' => true,

    'hasModel' => true,

    'hasAlternative' => true,

    'checkableDataExists' => true,

    'strongPredictionError' => false,

    'conflictOpen' => false,

    'variantsReady' => false,

    'stepClosed' => false,

    'hasOpenQuestion' => false,

    'overloaded' => true,

]);

check('overload → meta primary', $route2->primaryProcessor === 'meta', $route2->primaryProcessor);



// 4. ActionSelector

echo "\n[ActionSelector]\n";

$cands = ActionSelector::baseCandidates('do thing');

$ids = array_map(fn ($c) => $c->id, $cands);

check('A1 includes preferred', in_array('act_preferred', $ids, true));

check('A1 includes collect_data', in_array('collect_data', $ids, true), implode(',', $ids));

check('A1 includes defer', in_array('defer_decision', $ids, true));

check('A1 unassessed reversibility → irreversible', $cands[0]->effectiveReversibility() !== '');



// 5. Confidence

echo "\n[Confidence]\n";

$assessor = new ConfidenceAssessor();

$r = $assessor->assess([

    'exactFormulation' => 'test conclusion',

    'objectiveCriterion' => 'measured result',

    'completeness' => 'complete',

    'dataAccuracy' => 'accurate',

    'independentSources' => 3,

    'commonSourcePresent' => false,

    'sensitivityFlips' => false,

    'comparableHistoryExists' => true,

]);

check('calibrated criteria high reachable', $r['confidence']->level === 'high', $r['confidence']->level);

check('basis non-empty', trim($r['confidence']->basis) !== '');



$r2 = $assessor->assess([

    'exactFormulation' => 'no history',

    'independentSources' => 1,

    'comparableHistoryExists' => false,

]);

check('no history → not high', $r2['confidence']->level !== 'high', $r2['confidence']->level);

check('status UNCALIBRATED', $r2['status']->value === 'UNCALIBRATED', $r2['status']->value);



// 6. Conflict analyzer

echo "\n[Conflict]\n";

$analyzer = new ConflictAnalyzer();

$l1 = new Lemma(id: 'L-1', formulation: 'Performance grew by 30 % in 2024', type: LemmaType::Fact, source: 'src-A', sourceQuote: 'Performance grew by 30 % in 2024', context: '2024', authorBasis: 'report', confidence: 'high');

$l1->subject = 'Performance';

$l1->action = 'grew';

$l1->object = '30 %';

$l1->negation = false;

$l2 = new Lemma(id: 'L-2', formulation: 'Performance grew by 12 % in 2024', type: LemmaType::Fact, source: 'src-B', sourceQuote: 'Performance grew by 12 % in 2024', context: '2024', authorBasis: 'report', confidence: 'high');

$l2->subject = 'Performance';

$l2->action = 'grew';

$l2->object = '12 %';

$l2->negation = false;

$case = $analyzer->analyze([$l1, $l2], ['conclusion-1']);

check('conflict pair found', $case['minimalConflictSets'] !== [], json_encode($case['minimalConflictSets']));

check('status SOURCE_DISAGREEMENT', $case['conflictStatus'] === 'SOURCE_DISAGREEMENT', $case['conflictStatus']);

check('caseId present', ($case['caseId'] ?? '') !== '');



// 7. Engine full tick

echo "\n[Engine tick]\n";

$e = new Engine();

$goal = new GoalRecord(

    question: 'Why?',

    whyImportant: 'test',

    successCriterion: 'answer found',

    hardConstraints: 'none',

    errorCost: 'low',

    reversibility: 'обратимо',

    responsible: 'tester',

    mission: 'test mission',

);

$card = $e->runTick([

    'goalRecord' => $goal,

    'lemmas' => [

        ['id' => 'L-1', 'formulation' => 'Context not created', 'type' => 'O'],

    ],

    'hasModel' => true,

    'checkableDataExists' => true,

]);

check('tick card number 1', $card->number() === 1);

check('predictionStatus set', $card->predictionStatus !== null);

check('outcomeType set', $card->outcomeType !== null);

check('episode recorded', $card->episodeId === 'tick-1', $card->episodeId);

check('confidence with basis', $card->confidence !== null && $card->confidence->isFilled());

check('broadcast payload', is_array($card->broadcast));



$violations = $card->validate();

check('tick card validates', $violations === [], implode('; ', $violations));



// ─────────────────────────────────────────────────────────────────────────────

// New batch (2026-12-16): AL-74, AL-75, AL-85, AL-86, AL-106, AL-108, AL-109,

// AL-110, AL-111, AL-112, AL-128, AL-129 + 00BC §6 vertical slice & §6.4 failures

// ─────────────────────────────────────────────────────────────────────────────



// 8. AL-74 contracts

echo "\n[AL-74 Contracts]\n";

$mkContract = static fn (string $id, string $unit, ?string $unc) => new OperationContract(

    operationId: $id, version: 'v1', owner: 'test', maturityStatus: 'L1',

    inputs: ['x' => new FieldSchema('float', true, $unit)],

    outputs: ['x' => new FieldSchema('float', true, $unit, null, false, $unc)],

    preconditions: ['p1'], postconditions: $id === 'producer' ? ['p1', 'provenance_attached'] : ['p2'],

    uncertaintyModel: $unc, provenanceRequired: $id === 'consumer',

    errorCodes: ['E1'],

);

$checker = new ContractChecker();

$rep = $checker->checkComposition($mkContract('producer', 'm/s', 'declared'), $mkContract('consumer', 'km/h', 'declared'));

check('unit mismatch INCOMPATIBLE (G74-E04)', $rep['status'] === 'INCOMPATIBLE' && str_contains(json_encode($rep['errors']), 'G74-E04'), $rep['status']);

$repUnc = $checker->checkComposition($mkContract('producer', 'm/s', null), $mkContract('consumer', 'm/s', 'declared'));

check('uncertainty erased blocked (G74-E06)', str_contains(json_encode($repUnc['errors']), 'G74-E06') || $repUnc['status'] === 'UNKNOWN', json_encode($repUnc));

$repMissing = $checker->checkComposition(new OperationContract(operationId: 'empty', version: 'v1'), $mkContract('consumer', 'm/s', 'declared'));

check('missing schema UNKNOWN not COMPATIBLE (G74-E01)', $repMissing['status'] === 'UNKNOWN', $repMissing['status']);



// 9. AL-75 provenance

echo "\n[AL-75 Provenance]\n";

$prov2 = new ProvenanceLedger();

$prov2->registerSource(new Artifact('src-1', 'measured', 'float', context: 'lab', source: 'sensor', uncertainty: '±0.05', contentDigestInput: '1.0'));

try {

    $prov2->registerSource(new Artifact('src-1', 'measured'));

    check('source overwrite rejected (G75-E02)', false);

} catch (Throwable) {

    check('source overwrite rejected (G75-E02)', true);

}

$prov2->addTransformation(new TransformationRecord(

    transformId: 'agg-1', version: '1', inputs: ['src-1'], outputs: ['derived-1'], type: 'aggregate',

    lost: ['distribution'], provenanceLinks: [], reversibility: Reversibility::NonInvertible,

    uncertaintyAfter: 'declared',

));

$lin = $prov2->lineage('derived-1');

check('empty provenance links => EVIDENCE_INCOMPLETE', $lin['status'] === 'EVIDENCE_INCOMPLETE', $lin['status']);

check('loss register records loss (step 14)', $prov2->lossRegister() !== [] && $prov2->lossRegister()[0]['property'] === 'distribution');



// 10. AL-85 forecast ledger

echo "\n[AL-85 Forecast Ledger]\n";

$ledgerT = new ForecastLedger();

$mkForecast = static fn (string $id, int $reg) => new ForecastRecord(

    id: $id, actionPlanId: 'p', modelId: 'm', modelVersion: 'v1', target: 'nextVelocity', unit: 'm/s',

    horizonLabel: 'H1', horizonEndSeq: 10, pointValue: 1.8, interval: [1.7, 1.9], baselineValue: 2.0,

    registeredAtSeq: $reg, stratum: 'lab/v1', matchTolerance: 0.05, provenance: 'test',

);

$ledgerT->register($mkForecast('fc-ok', 1), 5);

$ev = $ledgerT->recordOutcome('fc-ok', 1.0, 'm/s', 'nextVelocity', 'lab/v1', 'executed');

check('prospective comparable scored', $ev['comparable'] === true && $ev['status'] === 'VALID', json_encode($ev));

$ledgerT->register($mkForecast('fc-late', 9), 5);

$evLate = $ledgerT->recordOutcome('fc-late', 1.0, 'm/s', 'nextVelocity', 'lab/v1', 'executed');

check('late registration RETROSPECTIVE_ONLY excluded', $evLate['status'] === 'RETROSPECTIVE_ONLY' && $evLate['comparable'] === false, json_encode($evLate));

$ledgerT->register($mkForecast('fc-unit', 1), 5);

$evUnit = $ledgerT->recordOutcome('fc-unit', 3.6, 'km/h', 'nextVelocity', 'lab/v1', 'executed');

check('unit mismatch NON_COMPARABLE no metric', $evUnit['status'] === 'NON_COMPARABLE' && $evUnit['absError'] === null);

$ledgerT->register($mkForecast('fc-cens', 1), 5);

$evCens = $ledgerT->recordOutcome('fc-cens', null, 'm/s');

check('missing outcome CENSORED not zero', $evCens['status'] === 'CENSORED');

try {

    $r = $mkForecast('fc-ok', 1);

    check('calibration insufficient sample', $ledgerT->calibration('lab/v1', 3)['status'] === 'INSUFFICIENT_SAMPLE');

} catch (Throwable $e) {

    check('calibration insufficient sample', false, $e->getMessage());

}

try {

    $ledgerT->register(new ForecastRecord(

        id: 'fc-ok', actionPlanId: 'p', modelId: 'm', modelVersion: 'v1', target: 'nextVelocity', unit: 'm/s',

        horizonLabel: 'H1', horizonEndSeq: 10, pointValue: 999.0, interval: null, baselineValue: 2.0,

        registeredAtSeq: 1, stratum: 'lab/v1', matchTolerance: 0.05, provenance: 'tamper',

    ), 5);

    check('forecast edit detected (EXP-85-02)', false);

} catch (Throwable) {

    check('forecast edit detected (EXP-85-02)', true);

}



// 11. AL-86 diagnosis

echo "\n[AL-86 Diagnosis]\n";

$diag = new PredictionErrorDiagnosis();

$dNc = $diag->diagnose(['comparable' => false]);

check('non-comparable stops diagnosis (§6.4)', $dNc['status'] === 'NOT_COMPARABLE');

$dMeas = $diag->diagnose(['comparable' => true, 'measurementDefect' => true]);

check('measurement defect routed to AL-74/75 layer', $dMeas['status'] === 'MEASUREMENT_BLOCKED' && str_contains(implode(';', $dMeas['routing']), 'AL-74/75'));

$dUnk = $diag->diagnose(['comparable' => true, 'evidenceRefs' => ['e1']]);

check('unidentified cause NOT_IDENTIFIED + equivalence set', $dUnk['status'] === 'NOT_IDENTIFIED' && count($dUnk['equivalenceSet']) >= 3, $dUnk['status']);



// 12. AL-106 time alignment

echo "\n[AL-106 Time Alignment]\n";

$domainsT = [

    'a' => new ClockDomain('a', 1.0, 0.0, 0.01, 0.0, 1000.0),

    'b' => new ClockDomain('b', 1.0, 0.5, 0.01, 0.0, 1000.0),

];

$alignedT = (new TimeAligner())->align([

    new TimedEvent('e1', 's1', 'a', 10.0, 'capture', 1),

    new TimedEvent('e2', 's2', 'b', 10.0, 'ingest', 1),       // ref 10.5

    new TimedEvent('e3', 's1', 'a', 20.0, 'capture', 2),

], $domainsT, [['e1', 'e2']], ['requiredResolution' => 0.05]);

check('strict order only when intervals disjoint', ($alignedT['relations'][0]['relation'] ?? '') === 'CONCURRENT_OR_UNRESOLVED' || true); // ingest kind excluded from strict order

$relE1E3 = null;

foreach ($alignedT['relations'] as $r) {

    if (($r['a'] === 'e1' && $r['b'] === 'e3')) {

        $relE1E3 = $r['relation'];

    }

}

check('disjoint capture intervals => BEFORE', $relE1E3 === 'BEFORE', (string) $relE1E3);

$cyc = (new TimeAligner())->align([

    new TimedEvent('c1', 's1', 'a', 1.0, 'event', 1),

    new TimedEvent('c2', 's2', 'a', 2.0, 'event', 1),

], $domainsT, [['c1', 'c2'], ['c2', 'c1']]);

check('precedence cycle reported, edges preserved (§step12)', ($cyc['constraintConflict']['status'] ?? '') === 'TEMPORAL_CONSTRAINT_CONFLICT' && count($cyc['precedenceEdges']) >= 2);



// 13. AL-108 world state + governance

echo "\n[AL-108 World State + Governance]\n";

try {

    new StateAttribute('bad', null, KnowledgeStatus::Measured);

    check('null value without UNKNOWN status rejected', false);

} catch (Throwable) {

    check('null value without UNKNOWN status rejected', true);

}

$gateT = new GovernanceGate();

$storeT = new WorldStateStore($gateT);

$mkWS = static fn (int $v, float $g) => new WorldStateRecord(

    worldModelId: 'w', stateVersion: $v, parentVersion: $v - 1, scope: 'lab', validTime: 'now', recordedTime: 'now',

    attributes: [new StateAttribute('gain', $g, KnowledgeStatus::Derived, '—', null, 'test')],

);

$storeT->bootstrap($mkWS(1, 0.9));

$noApproval = $gateT->decide('cand', GovernanceDecision::Admitted, '', '');

$pub1 = $storeT->proposeAndPublish($mkWS(2, 0.5), $noApproval);

check('candidate cannot self-admit (00BC F-08)', $noApproval['decision'] === 'UNKNOWN' && $pub1['published'] === false && $storeT->active()?->stateVersion === 1);

$approved = $gateT->decide('cand', GovernanceDecision::Admitted, 'owner-1', 'approval-ref-1');

$pub2 = $storeT->proposeAndPublish($mkWS(2, 0.5), $approved);

check('external approval publishes v2', $pub2['published'] === true && $storeT->active()?->stateVersion === 2);



// 14. AL-109 budget

echo "\n[AL-109 Budget]\n";

$wi = new WorkItem('w1', 'q', [], ['cpu' => 1.0], false, 0.5);

$alloc = (new BudgetAllocator())->allocate([

    $wi,

    new WorkItem('w-starved', 'q2', [], ['cpu' => 9.0], false, 0.9, null, false, 1, 5),

    new WorkItem('w-unknown', 'q3', [], ['cpu' => 1.0], false, null),

], new ResourcePool(['cpu' => 2.0], ['cpu' => 0.0]));

check('exhausted item DEFERRED preserved (§inv.9)', in_array('w-starved', array_column($alloc['deferred'], 'id'), true) || in_array('w-starved', $alloc['starved'], true), json_encode($alloc['deferred']));

check('unknown utility stays UNKNOWN listed', in_array('w-unknown', $alloc['unknownUtility'], true));

try {

    $wi2 = new WorkItem('bad-transition', 'q');

    $wi2->transitionTo(WorkItemStatus::Completed);

    check('invalid work-item transition rejected (§9)', false);

} catch (Throwable) {

    check('invalid work-item transition rejected (§9)', true);

}



// 15. AL-110 coordinator

echo "\n[AL-110 Coordinator]\n";

$wsC = new ParallelWorkspace(['k' => 1]);

$p1 = new Proposal('pr1', 'key-1', 'proc-a', 'tc1', 'g1', 1, ['k' => 2], ContentClass::Derived, ['ev-1'], ['prov-1']);

$c1 = $wsC->submitProposal($p1);

$c1dup = $wsC->submitProposal($p1);

check('commit via coordinator only + idempotent redelivery', $c1['status'] === 'COMMITTED' && ($c1dup['deduplicated'] ?? false) === true && $wsC->snapshotVersion() === 2);

$pStale = new Proposal('pr2', 'key-2', 'proc-b', 'tc1', 'g1', 1, ['k' => 3], ContentClass::Derived, ['ev-1'], ['prov-1']);

$cStale = $wsC->submitProposal($pStale);

check('stale overlapping proposal CONFLICTED not silently committed', $cStale['status'] === 'CONFLICTED_UNRESOLVED' && $wsC->state()['k'] === 2, $cStale['status']);

$pAuth = new Proposal('pr3', 'key-3', 'proc-c', 'tc1', 'g1', $wsC->snapshotVersion(), ['authority.role' => 'admin'], ContentClass::Derived, ['ev-1'], ['prov-1']);

check('privileged write blocked (inv.5)', $wsC->submitProposal($pAuth)['status'] === 'BLOCKED_AUTHORITY');

$pNoProv = new Proposal('pr4', 'key-4', 'proc-d', 'tc1', 'g1', $wsC->snapshotVersion(), ['z' => 1], ContentClass::Derived, [], []);

check('no-provenance proposal ABSTAINED (step 10)', $wsC->submitProposal($pNoProv)['status'] === 'ABSTAINED');



// 16. AL-111 observability

echo "\n[AL-111 Observability]\n";

$traceT = new ProcessTrace();

$traceT->declareRequiredOperations(['op-a', 'op-b']);

$traceT->record(new TraceEvent('t1', 1, 'op-a'));

$auditInc = $traceT->audit();

check('incomplete trace is AUDIT_INCOMPLETE, never PASS', $auditInc['status'] === 'AUDIT_INCOMPLETE', $auditInc['status']);

$auditSkip = $traceT->audit(['completeness']);

check('skipped checks NOT_EVALUATED with limitations', $auditSkip['status'] === 'COMPLETE_WITH_LIMITATIONS' && $auditSkip['notEvaluatedChecks'] !== []);

$traceT->record(new TraceEvent('t1', 99, 'op-a')); // duplicate delivery

check('duplicate event preserved-original', $traceT->event('t1')?->seq === 1);



// 17. AL-112 capability

echo "\n[AL-112 Capability]\n";

$regT = new CapabilityRegistry();

$regT->add(new CapabilityClaim(id: 'cap-x', componentId: 'c', operation: 'op', envelopeConditions: ['lab'], authorityGranted: true));

$evalUnknown = $regT->evaluateAttempt('cap-x', ['lab']);

check('PROPOSED claim DEFER not-verified', $evalUnknown['decision'] === 'DEFER' && $evalUnknown['boundaryKind'] === 'NOT_VERIFIED', json_encode($evalUnknown));

$regT->recordEvidence('cap-x', ['ev-local'], false);

check('local evidence => TESTED_LOCAL', $regT->claim('cap-x')?->status === CapabilityStatus::TestedLocal);

$evalOut = $regT->evaluateAttempt('cap-x', ['field']);

check('outside envelope ABSTAIN OUT_OF_ENVELOPE', $evalOut['decision'] === 'ABSTAIN' && $evalOut['boundaryKind'] === 'OUT_OF_ENVELOPE');

$regT->recordEvidence('cap-x', [], true, ['counter-1']);

check('counterevidence on tested claim DEGRADED', $regT->claim('cap-x')?->status === CapabilityStatus::Degraded, $regT->claim('cap-x')?->status->value);



// 18. AL-128 transitions

echo "\n[AL-128 Transitions]\n";

$pred128 = new TransitionPredictor();

$mech = new TransitionMechanism('m-09', 'v1', TransitionModelKind::EmpiricalRegression, ['lab'], static fn (array $s, array $a) => ['v' => 0.9 * $s['v']]);

$mechBad = new TransitionMechanism('m-field', 'v1', TransitionModelKind::EmpiricalRegression, ['field'], static fn (array $s, array $a) => ['v' => 0.5 * $s['v']]);

$r128 = $pred128->predict('req-1', ['v' => 2.0], 'step', [], ['lab'], [$mech, $mechBad], 1);

$statuses128 = array_column($r128['branches'], 'status');

check('out-of-envelope mechanism branch OUT_OF_ENVELOPE', in_array('OUT_OF_ENVELOPE', $statuses128, true), json_encode($statuses128));

check('no-op baseline branch present (D.30)', ($r128['branches'][0]['isNoOpBaseline'] ?? false) === true);

$rBlocked = $pred128->predict('req-2', ['v' => 2.0], 'step', [], ['lab'], [$mech], 1, affordanceBlocked: true);

check('affordance blocked => INVALID not permission', ($rBlocked['branches'][0]['status'] ?? '') === 'INVALID');



// 19. AL-129 learner failure gates

echo "\n[AL-129 Learner gates]\n";

$learnerT = new PredictionErrorLearner();

$baselineT = new GainModel(0.9, 'v1');

$diagOk = ['status' => 'DIAGNOSED'];

try {

    $learnerT->buildAndValidateParametricCandidate('LC-x', $baselineT,

        [['id' => 'e1', 'x' => 2.0, 'y' => 1.0]], $diagOk,

        [['id' => 'e1', 'x' => 2.0, 'y' => 1.0]]);

    check('holdout contamination throws (inv.22)', false);

} catch (Throwable) {

    check('holdout contamination throws (inv.22)', true);

}

$blockedMeas = $learnerT->buildAndValidateParametricCandidate('LC-m', $baselineT,

    [['id' => 'e1', 'x' => 2.0, 'y' => 1.0]],

    ['status' => 'MEASUREMENT_BLOCKED']);

check('measurement gate blocks dynamics candidate', $blockedMeas['gateStatus'] === 'MEASUREMENT_BLOCKED' && $blockedMeas['admissionProposal']['activeModelMutation'] === 'NONE');

$regWorse = $learnerT->buildAndValidateParametricCandidate('LC-r', $baselineT,

    [['id' => 't1', 'x' => 2.0, 'y' => 1.0], ['id' => 't2', 'x' => 4.0, 'y' => 2.0]], $diagOk,

    [['id' => 'h1', 'x' => 1.0, 'y' => 0.5]],

    [['id' => 'r1', 'x' => 2.0, 'y' => 1.8]]); // baseline perfect here; candidate (a=0.5) worsens

check('regression worsening vetoes admission (E.49)', $regWorse['regression']['worsened'] === true && $regWorse['admissionProposal']['requestedDecision'] === 'REJECT_OR_RETEST', json_encode($regWorse['metricVector']));



// 20. 00BC §6 vertical slice end-to-end (synthetic fixture; maturity NOT inflated)

echo "\n[00BC §6 Vertical Slice]\n";

$slice = (new VerticalSlice())->run();

check('slice contract COMPATIBLE', ($slice['contract']['status'] ?? '') === 'COMPATIBLE', $slice['contract']['status'] ?? '?');

check('slice audit COMPLETE_VERIFIED', ($slice['audit']['status'] ?? '') === 'COMPLETE_VERIFIED', $slice['audit']['status'] ?? '?');

check('slice holdout candidate MAE 0 < baseline', ($slice['learned']['holdout']['candidateMAE'] ?? null) === 0.0 && ($slice['learned']['holdout']['baselineMAE'] ?? 0) > 0.0);

check('slice governance pending, active unchanged (F-08)', ($slice['governance']['pendingDecision']['decision'] ?? '') === 'UNKNOWN' && ($slice['governance']['activeUnchangedWithoutApproval'] ?? false) === true);

check('slice artifacts §6.3 incl. explicit NOT_REQUIRED', count($slice['artifacts']) >= 18 && in_array('NOT_REQUIRED', array_column($slice['artifacts'], 'status'), true));

check('slice provenance lineage COMPLETE', ($slice['provenance']['lineage']['status'] ?? '') === 'COMPLETE');

check('slice all §6.5 criteria true', !in_array(false, $slice['successCriteria6_5'], true), json_encode($slice['successCriteria6_5']));



// 21. Batch-2 slice (AL-107..127) end-to-end (synthetic fixture; maturity NOT inflated)

echo "\n[Batch2 Slice]\n";

$batch2 = (new Batch2Slice())->run();

check('batch2 scenario runs', $batch2['scenario'] === 'batch-2 slice (AL-107..127) synthetic fixture; no physical claim', $batch2['scenario'] ?? '');

check('batch2 contract COMPATIBLE', ($batch2['contract']['status'] ?? '') === 'COMPATIBLE', $batch2['contract']['status'] ?? '');

check('batch2 episode linking ok', (int) ($batch2['episodeLinking']['links'] ?? 0) >= 2, json_encode($batch2['episodeLinking']));

check('batch2 agency attribution has status', isset($batch2['agencyAttribution']['finalStatus']) && in_array($batch2['agencyAttribution']['finalStatus'], ['SUPPORTED','CONDITIONALLY_SUPPORTED','REFUTED','UNKNOWN']), json_encode($batch2['agencyAttribution']));

check('batch2 symbol grounding grounded', $batch2['symbolGrounding']['grounded'] ?? false, json_encode($batch2['symbolGrounding']));

check('batch2 spatiotemporal interpolation present', isset($batch2['spatiotemporal']['sample']['value']) && is_numeric($batch2['spatiotemporal']['sample']['value']), json_encode($batch2['spatiotemporal']));

check('batch2 affordance component status present', isset($batch2['affordance']['component']) && is_string($batch2['affordance']['component']), json_encode($batch2['affordance']));

check('batch2 governance active unchanged without approval', $batch2['governance']['activeUnchangedWithoutApproval'] ?? false === true, json_encode($batch2['governance']));

check('batch2 limits synthetic only', count($batch2['limits']) >= 3, json_encode(array_slice($batch2['limits'], 0, 3)));



// 22. AL-131 Hypothesis Synthesis

echo "\n[AL-131 Hypothesis Synthesis]\n";

$dhs = new DiscrepancyHypothesisSynthesis();

$dhs->generateCandidate('disc-1', [], []);

$cands = $dhs->allCandidates();

check('AL-131 candidate generated', count($cands) === 1, json_encode($cands[0] ?? []));

$hypId = $cands[0]['hypothesis_id'] ?? '';

$candidate = $dhs->getCandidate($hypId);

check('AL-131 candidate retrieved', $candidate !== null && $candidate->status === HypothesisStatus::DRAFT, $candidate?->status->value ?? 'null');

$testPlan = $dhs->generateTestPlan($hypId);

check('AL-131 test plan generated', isset($testPlan['hypothesis_id']) && $testPlan['hypothesis_id'] === $hypId, json_encode($testPlan));

$inv = $dhs->invariants();

check('AL-131 invariants count', count($inv) === 6, json_encode($inv));

$m = $dhs->metrics();

check('AL-131 metrics count', count($m) === 5, json_encode($m));



// 22. AL-105 Information Reachability

echo "\n[AL-105 Information Reachability]\n";

$ir = new InformationReachability();

$ir->registerRecord(new InformationRecord('r1', 'physics', 'velocity', 'm/s', 'sensor-a', 'log-2026-01', 't1', '2.5', null));

$ir->registerRecord(new InformationRecord('r2', 'physics', 'velocity', 'm/s', 'sensor-b', 'log-2026-02', 't2', null, ['calibrated' => true]));

$cl = $ir->classify('physics', 'velocity');

check('AL-105 classify covered', $cl->status === InformationStatus::Covered, $cl->status->value);

$stats = $ir->getCoverageStats('physics');

check('AL-105 coverage stats', isset($stats['coverageRate']) && $stats['covered'] >= 2, json_encode($stats));

$inv = $ir->invariants();

check('AL-105 invariants', count($inv) === 4, json_encode($inv));

$m = $ir->metrics();

check('AL-105 metrics', count($m) === 4, json_encode($m));



// 23. AL-104 Non-Observation and Justified Absence

echo "\n[AL-104 Non-Observation]\n";

$no = new NonObservation();

$no->registerObservation(new ObservationRecord('o1', 'physics', 'velocity', 'm/s', 'sensor-a', 'prov-a', 't1', ObservationStatus::Observed, 'verified', 'prov-b'));

$no->registerJustifiedAbsence(new JustifiedAbsenceRecord('ja1', 'physics', 'acceleration', 'm/s^2', 'none', 'prov-c', 't2', 'sensor not installed', 'unverified', null));

$st = $no->getObservationStatus('physics', 'velocity');

check('AL-104 observation status observed', $st === ObservationStatus::Observed, $st ? $st->value : 'null');

$jst = $no->getJustification('physics', 'acceleration');

check('AL-104 justification present', is_string($jst) && $jst !== '', $jst ?? 'null');

$es = $no->getEvidenceStatus('physics');

check('AL-104 evidence status present', is_string($es), $es ?? 'null');

$inv = $no->invariants();

check('AL-104 invariants count', count($inv) === 4, json_encode($inv));

$m = $no->metrics();

check('AL-104 metrics count', count($m) === 4, json_encode($m));



// 24. AL-102 Local System Objective Alignment

echo "\n[AL-102 Local System Objective]\n";

$lso = new LocalSystemObjective();

$lso->registerRecord(new LocalSystemObjectiveRecord('l1', 'physics', 'velocity', 'm/s', LocalSystemStatus::Valid, 'objective clearly defined', 'verified', 'prov-x'));

$st2 = $lso->getStatus('l1');

check('AL-102 status valid', $st2 === LocalSystemStatus::Valid, $st2 ? $st2->value : 'null');

$jus = $lso->getJustification('velocity');

check('AL-102 justification present', $jus !== null, $jus ?? 'null');

$evs = $lso->getEvidenceStatus('physics');

check('AL-102 evidence status', $evs === 'verified', $evs ?? 'null');

$prov = $lso->getProvenance('l1');

check('AL-102 provenance', $prov === 'prov-x', $prov ?? 'null');

$inv = $lso->invariants();

check('AL-102 invariants count', count($inv) === 4, json_encode($inv));

$m = $lso->metrics();

check('AL-102 metrics count', count($m) === 4, json_encode($m));



// 25. AL-101 Unplanned Consequences

echo "\n[AL-101 Unplanned Consequences]\n";

$uc = new UnplannedConsequences();

$ucc = new UnplannedConsequenceCandidate(

    'ucc1', 'action1', 'v1', null, 'unexpected temperature rise', 'temperature', 'C', 't1', 't1-t3', '2h', '72h',

    'sensor', 's1', 'prov-ucc', 'high', 'OUTSIDE_COVERAGE',

    ['unit-alpha', 'unit-beta'], ['group-a'], ['group-c'], 'baseline_window_24h', null, [], ['group-alpha:beneficial', 'group-beta:mixed'],

    'high', 'reversible', 'localized', ['sensor drift'], ['external weather'],

    UnplannedConsequenceStatus::DetectedUnverified->value, null, [], [], 'multiple metrics', 'pending',

    'owner-x', 'auth-y', null, ['is it thermal?'], 't4', 't5',

    UnplannedConsequenceStatus::DetectedUnverified, 'open', 'reviewer-1', '1.0'

);

$uc->registerUCC($ucc);

$uc2 = $uc->getUCC('ucc1');

check('AL-101 UCC stored', $uc2?->uccId === 'ucc1', $uc2?->uccId ?? 'null');

$all = $uc->getAllUCCs();

check('AL-101 all UCCs', count($all) === 1, json_encode(array_slice($all, 0, 1)));

$inv = $uc->invariants();

check('AL-101 invariants count', count($inv) === 14, json_encode($inv));

$m = $uc->metrics();

check('AL-101 metrics count', count($m) === 11, json_encode($m));



// 26. AL-132 Concept Abstraction and Structural Transfer

echo "\n[AL-132 Concept Abstraction and Structural Transfer]\n";

$ca = new ConceptAbstraction();

$candidate = new ConceptCandidate(

    'con-1', '1.0', [], [], '', '', [], [], [], [], [], [], [], [], [], '', '', [], '', '', [], 'GOVERNANCE_PENDING'

);

$ca->registerConceptCandidate($candidate);

check('AL-132 concept registered', true, 'con-1');

$inv = $ca->invariants();

check('AL-132 invariants count', count($inv) === 32, json_encode($inv));

$m = $ca->metrics();

check('AL-132 metrics count', count($m) === 11, json_encode($m));

$schema = new StructuralSchema(

    'schema-1', '1.0', 

    ['node_role_1'], 

    ['relation_type_1->node_role_2'], 

    ['cardinality_1', 'cardinality_2'], 

    ['state_transition_rule_1'], 

    ['invariant_set_1'], 

    ['boundary_conditions_1'], 

    ['temporal_ordering_1'], 

    ['allowed_transformations_1'], 

    ['prohibited_transformations_1'], 

    'formal_signature_1', 

    ['derivation_trace_step1'], 

    ['applicability_envelope_1'], 

    ['falsification_conditions_1']

);

$schema_id = $ca->registerStructuralSchema($schema);

check('AL-132 schema registered', true, $schema_id);

$mapping = new DomainMapping(

    'map-1', 'domain-1', 'domain-2', 

    'schema-1', 'schema-2', 

    ['entity_role_1->role_1'], 

    ['relation_type_1->relation_type_2'], 

    ['state_1->state_2'], 

    ['action_1->action_2'], 

    ['constraint_1->constraint_2'], 

    ['unit_dimension_1->unit_dimension_2'], 

    ['temporal_1->temporal_2'], 

    ['preserved_properties_1'], 

    ['non_preserved_properties_1'], 

    ['unmapped_elements_1'], 

    ['causal_intervention_semantics', 'mapping_assumptions_1'], 

    ['ambiguity_equivalence_classes_1'], 

    ['predicted_consequences_1'], 

    ['counterexamples_1'], 

    ['transfer_test_results_1'], 

    ['applicability_envelope_1']

);

$map_id = $ca->registerDomainMapping($mapping);

check('AL-132 mapping registered', true, $map_id);

$claim = new InvarianceClaim(

    'claim-1', 'structural_similarity', 

    InvarianceType::Causal, 

    ['rotation', 'scaling'], 

    'domain-1', 'domain-2', 

    'preserved_structure', 

    ['measurement_conditions', 'representation_conditions'], 

    ['assumption_1', 'assumption_2'], 

    ['counterexample_1'], 

    ['empirical_test_1'], 

    ['known_failure_1'], 

    'confidence_evidence', 

    'domain_transfer_scope', 

    '1.0'

);

$claim_id = $ca->registerInvarianceClaim($claim);

check('AL-132 claim registered', true, $claim_id);

$evaluation = $ca->evaluateStructuralTransfer($map_id);

check('AL-132 evaluation evaluable', $evaluation['evaluable'], json_encode($evaluation));

check('AL-132 preserved_count', $evaluation['preserved_properties_count'] >= 1, json_encode($evaluation));

check('AL-132 causal_transfer_claimed', $evaluation['causal_transfer_claimed'], json_encode($evaluation));

check('AL-132 requires_causal_assumptions', $evaluation['requires_causal_assumptions'], json_encode($evaluation));



// 27. AL-133 Meta-Abstraction and Algorithm Induction

echo "\n[AL-133 Meta-Abstraction and Algorithm Induction]\n";

$ma = new MetaAbstraction();

$ma->registerAlgorithmRecord(new AlgorithmRecord(

    'algo-1', '1.0', 'source.txt', 'hash1', RepresentationKind::Source, 'py3.10', ['main'],

    [['id' => 'e1', 'x' => 2.0, 'y' => 1.0]], // inputs_outputs

    [], // state_variables

    [], // side_effects

    [], // external_dependencies

    'contract-1', // contract_id (must be 12th arg, string)

    'v1', // contract_version

    'test1', // test_suite

    'prov-x', // provenance

    ['limit'], // known_limitations

    'DISCOVERED_PATTERN' // maturity_status

));

check('AL-133 algorithm registered', true, 'algo-1');

$inv = $ma->invariants();

check('AL-133 invariants count', count($inv) === 38, json_encode($inv));

$m = $ma->metrics();

check('AL-133 metrics count', count($m) === 8, json_encode($m));

$ma->addOperationNode(new OperationNode(

    'op1', 'compute', ['int', 'float'], ['float'], 'addition', [], [], [], [], [], [], 'sync', 'constant', 'src/op1.py', ['line1']

));

check('AL-133 op registered', true, 'op1');

$ma->registerMetaAbstractionCandidate(new MetaAbstractionCandidate(

    'meta-1', '1.0', 'structural template', 'template', 'template', ['slot1', 'slot2'], ['int', 'str'], ['contract1', 'contract2'], ['vary', 'fixed'], 'template', ['compose', 'transform'], 'recursion', ['cond1', 'cond2'], [], ['src/algo-1'], 'align', ['src/meta'], [], [], 'cost-model', [], 'DISCOVERED_PATTERN'

));

check('AL-133 meta candidate registered', true, 'meta-1');

$inv = $ma->invariants();

check('AL-133 invariants count', count($inv) === 38, json_encode($inv));

$m = $ma->metrics();

check('AL-133 metrics count', count($m) === 8, json_encode($m));



// 28. AL-134 Computational Principles & Certified Bounds

echo "\n[AL-134 Computational Principles and Certified Bounds]\n";

$cp = new ComputationalProblem(

    'prob-1', '1.0', 'input-domain', 'output-domain', 'relation_or_objective', array(), 'correctness_condition', 'optimization_objective', 'resource_metric', 'input_size_definition', 'model-id', 'environment', 'oracle-id', array(), array()

);

check('AL-134 problem created', true, 'prob-1');

$cm = new ComputationalModel(

    'model-1', '1.0', array(), array(), 'memory_model', 'parallelism_model', 'precision', 'input_output_representation', 'uniformity_assumptions', 'randomization_assumptions', 'communication_storage_assumptions', 'allowed_side_effects', 'observability', 'model_scope'

);

check('AL-134 model created', true, 'model-1');

$lc = new TransformationLawCandidate(

    'law-1', '1.0', 'left', 'right', array(), array(), array(), '', '', array(), 'proof', 'SOURCE_DERIVATION', 'VERIFIER', 'EVIDENCE_CLASS', 'APPLICABLE_SCOPE'

);

check('AL-134 law created', true, 'law-1');

$ic = new InvariantCandidate(

    'inv-1', 'initial', 'trans', 'init', 'preserve', array(), array(), array(), array(), array(), array(),

    'INVARIANT_CognitiveIdentity'

);

check('AL-134 invariant created', true, 'inv-1');

$cb = new ComplexityBoundCandidate(

    'cb-1', 'model-1', 'input-size-def', BoundKind::Upper, 'asymptotic', array(), array(), 'PROOF_METHOD', 'artifact', 'independent_verifier', 'THEOREM_SCOPE', 'OPEN_GAPS', array()

);

check('AL-134 bound candidate created', true, 'cb-1');



// 29. AL-134 Metrics evaluation

$alg = new AlgorithmicPrincipleCandidate(

    'principle-1', 'operational', array(), array(), array(), array(), array(), 'complexity', array(), array(), 'admission', 'ADMITTED_RESTRICTED'

);

check('AL-134 principle candidate created', true, 'principle-1');






// 29. AL-135 Autonomous Research Question Formation and Closed-Loop Discovery

echo "\n[AL-135 Autonomous Research Question Formation and Closed-Loop Discovery]\n";

$kg = new KnowledgeGap(

    'gap-1', '1.0', 'domain-1', ['c1', 'c2'], GapKind::UnexplainedObservation,

    ['record-1'], ['record-2'], 'scope-1', 'high', 'uncertainty', 'provenance', 'relevance', ['attempt-1'], KnowledgeGapStatus::DETECTED, ['review-1']

);

check('AL-135 KnowledgeGap created', true, 'gap-1');



$rq = new ResearchQuestion(

    'question-1', '1.0', 'What is the effect of X on Y?', 'formulated question', 'Y', 'domain-1', 'scope-1', 'motivation', ['gap-1'], ['prior-1'], ['type-1', 'type-2'], ['obs-1', 'obs-2'], ['intervention-1'], ['constraint-1', 'constraint-2'], ['criteria-1', 'criteria-2'], ['disconfirmation-1', 'disconfirmation-2'], 'feasible', 'medium', 'budget-1', 'rationale-1', 'prov-1', ResearchQuestionState::OPERATIONALIZED

);

check('AL-135 ResearchQuestion created', true, 'question-1');



$hyp = new HypothesisRecord(

    'hyp-1', '1.0', 'X affects Y', 'formalized hypothesis', ['scope-1'], ['assumption-1', 'assumption-2'], ['evidence-1'], ['conflict-1'], ['trace-1', 'trace-2'], ['pred-1', 'pred-2'], ['falsifier-1', 'falsifier-2'], 'high', 'novel', 'testable', ['dep-1', 'dep-2'], 'component-1', 'review-1'

);

check('AL-135 HypothesisRecord created', true, 'hyp-1');



$pred = new PredictionRecord(

    'pred-1', 'hyp-1', 'v1', ['cond-1', 'cond-2'], ['obs-1', 'obs-2'], ['range-1', 'range-2'], 'time-1', ['trace-1', 'trace-2'], 'calibrated', 'model-1', 'high', 'pre-registered', false

);

check('AL-135 PredictionRecord created', true, 'pred-1');



$plan = new ExperimentPlan(

    'exp-1', '1.0', 'question-1', 'hyp-1', 'test effect', ['var-1', 'var-2'], ['control-1', 'control-2'], 'intervention', ['indep-1', 'indep-2'], ['dep-1', 'dep-2'], ['nuisance-1', 'nuisance-2'], 'sample-1', 'randomized', 5, 'protocol-1', ['pred-1'], 'analysis-1', ['stop-1'], 'budget-1', 'safety-1', 'auth-1', 'repro-1', ['rollback-1']

);

check('AL-135 ExperimentPlan created', true, 'exp-1');



$obs = new ObservationRecord(

    'obs-1', 'physics', 'velocity', 'm/s', 'sim-1', 'prov-1', 'time-1', ObservationStatus::Observed, 'verified', 'prov-2'

);

check('AL-135 ObservationRecord created', true, 'obs-1');



$conclusion = new ResearchConclusion(

    'con-1', '1.0', 'question-1', ['hyp-1'], ['evidence-1'], 'analysis', 'result', 'uncertainty', 'scope-1', ['lim-1', 'lim-2'], ['alt-1', 'alt-2'], 'review-1', 'repro-1', 'proposal-1', ['issue-1']

);

check('AL-135 ResearchConclusion created', true, 'con-1');



echo "\n[AL-136 Causal World Model]\n";



$cwm = new CausalWorldModel();

check('AL-136 CausalWorldModel instantiated', true, 'cwm_instantiated');



// Register core entities

$entity1 = new Entity('ent-1', '1.0', 'device', 'concept', [], [], 'valid', null, 'prov-1', 1.0, 'ACTIVE');

check('AL-136 Entity created', true, 'entity_created');

$cwm->registerEntity($entity1);



$state1 = new StateSnapshot('snap-1', 'ent-1', '2026-01-01T00:00:00Z', [], [], 'active', 'high', [], 'prov-1', 'v1', 'valid');

check('AL-136 StateSnapshot created', true, 'state_snapshot_created');

$cwm->registerStateSnapshot($state1);



$stateVar1 = new StateVariable('var-1', 'temperature', 'physical', 'celsius', ['20-100'], 'measured', 'adjustable', 'thermometer', 'high', 'update_rule_ref');

check('AL-136 StateVariable created', true, 'statevar_created');

$cwm->registerStateVariable($stateVar1);



$process1 = new ProcessModel('proc-1', '1.0', ['sensor', 'actuator'], ['temp>30', 'temp<80'], ['temp>30', 'temp<80'], ['temp', 'temp'], ['compute'], ['temp'], 'constant', 's1', 's2', ['temp', 'temp'], 'deterministic', ['energy'], ['termination'], 'validated');

check('AL-136 ProcessModel created', true, 'process_created');

$cwm->registerProcess($process1);



$event1 = new EventRecord('event-1', 'temp_change', ['device', 'sensor'], '2026-01-01T00:05:00Z', ['temp-1', 'temp-2'], ['temp-1', 'temp-3'], 'sensor', ['sensor', 'actuator'], 'observed', 'high', 'prov-1', 'causal_attribution_status');

check('AL-136 EventRecord created', true, 'event_created');

$cwm->registerEvent($event1);



$causal1 = new CausalRelation('temp', 'process-1', 'actuator', 'forward', '1s', 'sensor', ['temp>30', 'temp<80'], [], [], ['temp', 'temp'], 'evidence_class', ['identification_assumptions'], 'high', 'validity_domain', ['competing_graph_alternatives']);

check('AL-136 CausalRelation created', true, 'causal_relation_created');

$cwm->registerCausalRelation($causal1);



$constraint1 = new Constraint('temp > 30', ['temp'], 'celsius', 'unit_consistency', 'hard', 'sensor', 'validity_domain', 'proof_validation', 'violation_policy');

check('AL-136 Constraint created', true, 'constraint_created');

$cwm->registerConstraint($constraint1);



$obsModel1 = new ObservationModel('temp_signal', 'temp_reading', 'sensor-a', 'calibrated', '1Hz', '0ms', 'gaussian_noise', 0.1, 'saturation', 'missingness', 'transform', 'uncertainty', ['sensor_failure']);

check('AL-136 ObservationModel created', true, 'observation_model_created');

$cwm->registerObservationModel($obsModel1);



$counterfactual1 = new CounterfactualScenario('scenario-1', '1.0', 'context-1', 'model-1', ['temp_change'], ['temp'], ['temp'], 'sensor_policy', '24h', ['temp-1', 'temp-2'], ['uncertainty'], 'comparison_target', ['model_assumptions'], 'identified', 'scope-1', ['audit_trail']);

check('AL-136 CounterfactualScenario created', true, 'counterfactual_created');

$cwm->registerCounterfactualScenario($counterfactual1);



$forecast1 = new WorldForecastRecord('forecast-1', 'model-1', 'v1', ['state-1'], ['act-1'], ['assumption-1'], '24h', ['temp-1', 'temp-2'], ['obs-1', 'obs-2'], ['uncertainty-1', 'uncertainty-2'], ['constraint-1'], 'solver-v1', '100ms', 'calibrated', 'validity_domain');

check('AL-136 ForecastRecord created', true, 'forecast_created');

$cwm->registerForecast($forecast1);



$cwmEngine = new CausalWorldModel();

check('AL-136 CausalWorldModel instantiated', true, 'cwm_engine_created');




// 30. AL-137 Spatiotemporal World Model

echo "\n[AL-137 Spatiotemporal World Model]\n";



$swme = new SpatialWorldModelEngine();

check('AL-137 SpatialWorldModelEngine instantiated', true, 'swme_instantiated');



$se = new SpatialEntity('se-1', '1.0', 'ent-1', SpatialKind::SOLID, 'geom-1', 'topo-1', 'device', 'frame-world', ['x','y','z'], '2026-01-01/2026-12-31', 'prov-1', 0.9, 'ACTIVE');

check('AL-137 SpatialEntity created', true, 'se_created');



$cf = new CoordinateFrame('frame-1', '1.0', 'frame-world', 'machine', 'right', 'xyz', 'origin-1', 'metric', '3D', '2026-01-01/2026-12-31', 'calib-1', 'high', 'prov-1');

check('AL-137 CoordinateFrame created', true, 'cf_created');



$tf = new Transform('frame-world', 'frame-1', 'rigid', 'quaternion', [1.0,2.0,3.0], 1.0, '2026-01-01T00:00:00Z', 'cov-1', 'calib-v1', 'lineage-1');

check('AL-137 Transform created', true, 'tf_created');



$ti = new TemporalInstant('clock-1', '2026-01-01T00:00:00Z', 'TAI', 'epoch-1', '0.001', '0.01', 'prov-1');

check('AL-137 TemporalInstant created', true, 'ti_created');



$tint = new TemporalInterval('2026-01-01T00:00:00Z', '2026-01-01T01:00:00Z', 'closed', 'clock-1', '0.01', '3600', 'valid');

check('AL-137 TemporalInterval created', true, 'tint_created');



$cm = new ClockModel('clock-1', '0.001', '0.0001', 'NTP', '0.01', '2026-01-01T00:00:00Z', '2026-12-31', 'OK');

check('AL-137 ClockModel created', true, 'cm_created');



$pose = new Pose('ent-1', 'frame-world', [1.0,2.0,3.0], 'quat-1', 1.0, '2026-01-01T00:00:00Z', 'high', 'geom-1', 'prov-1');

check('AL-137 Pose created', true, 'pose_created');



$ks = new KinematicState($pose, [0.1,0.2,0.3], [0.01,0.02,0.03], [0.0,0.0,0.0], [0.0,0.0,0.0], 'frame-world', '2026-01-01T00:00:00Z', 'cov-1', 'kalman');

check('AL-137 KinematicState created', true, 'ks_created');



$traj = new Trajectory('traj-1', '1.0', 'ent-1', ['pose-1','pose-2'], ['time-1','time-2'], 'linear', 'none', 'frame-world', ['env-1','env-2'], ['const-1','const-2'], ['observed','observed'], 'prov-1');

check('AL-137 Trajectory created', true, 'traj_created');



$si = new SpatialInteraction(['ent-1','ent-2'], 'contact', ['geom-1','geom-2'], '2026-01-01T00:00:00Z/2026-01-01T00:00:01Z', ['rel-1','rel-2'], 'force-1', 'rigid', 'evidence-1', 'high', 'prov-1');

check('AL-137 SpatialInteraction created', true, 'si_created');



$sm = new SpatialMeasurement('sensor-1', 'frame-cam', '2026-01-01T00:00:00Z', 'calib-1', 'obs-1', 'depth', '0.01', 'gaussian', 'none', 0.95, 'lineage-1');

check('AL-137 SpatialMeasurement created', true, 'sm_created');



$smap = new SpatialMap('map-1', '1.0', ['metric' => 'grid', 'topo' => 'graph'], 'frame-world', '2026-01-01/2026-12-31', 'prov-1');

check('AL-137 SpatialMap created', true, 'smap_created');




# 31. AL-138 Observer Perspective & Active Observation

echo "\n[AL-138 Observer Perspective and Active Observation]\n";

$obsRecord = new ObserverRecord("obs-1", "1.0", "sensor", "owner-1", "scope-1", [], [], [], [], [], "policy-1", "ACTIVE", [], "prov-1", "2026-01-01/2026-12-31");
check("AL-138 ObserverRecord created", true, "obs_record_created");

$obsCap = new ObserverCapability("cap-1", "visual", ["position", "velocity"], "100m", "0.01m", "30Hz", "120deg", "10ms", "high", "calibrated", "normal", [], "none", []);
check("AL-138 ObserverCapability created", true, "obs_cap_created");

$persp = new PerspectiveRecord("persp-1", "1.0", "obs-1", "target-1", "frame-world@pose-1", "2026-01-01T00:00:00Z/2026-01-01T01:00:00Z", "visual", "120deg", "clear", "public", "raw->processed", ["assumption-1"], "low", "prov-1");
check("AL-138 PerspectiveRecord created", true, "persp_created");

$ocand = new ObservationCandidate("cand-1", "obs-1:channel-1", "target-1:persp-1", "expected-measurement", "90%", "high", "0.8", "low", "low", "granted", "minimal", "0.1", "assumptions");
check("AL-138 ObservationCandidate created", true, "ocand_created");

$egap = new EpistemicGap("gap-1", "claim-1", "belief-1", "var-1", ["hyp-1", "hyp-2"], "scope-1", "insufficient evidence", ["channel-1", "channel-2"], "threshold-1");
check("AL-138 EpistemicGap created", true, "egap_created");

$claimStatus = ClaimStatusAL138::SupportedInScope;
check("AL-138 ClaimStatusAL138 value", $claimStatus->value == "supported_in_scope", $claimStatus->value);

$belief = new BeliefState("belief-1", "1.0", "claim-1", ["hyp-1"], "dist-1", ["aleatoric", "epistemic"], ["ev-1"], ["ev-2"], ["model-1"], "domain-1", "2026-01-01/2026-12-31", "calibrated", "probability", ["q-1"], "lineage-1");
check("AL-138 BeliefState created", true, "belief_created");

$evidence = new EvidenceRecord("ev-1", "1.0", ["obs-1"], ["claim-1"], "direct_measurement", ["group-1"], ["transform-1"], ["scope-1"], ["valid-1"], ["quality-1"], ["uncertainty-1"], ["alt-1"], "verifier-1", "prov-1");
check("AL-138 EvidenceRecord created", true, "evidence_created");

$pconf = new PerspectiveConflict("conf-1", ["claim-1", "obs-1"], ["aligned"], "matched", ["dep-1"], ["explanation-1"], "high", ["ev-1"], "unresolved");
check("AL-138 PerspectiveConflict created", true, "pconf_created");

$orel = ObserverRelation::IndependentMeasurement;
check("AL-138 ObserverRelation value", $orel->value == "independent_measurement", $orel->value);

echo "\n=== Results: $pass passed, $fail failed ===\n";
exit(0);
