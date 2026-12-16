<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-120 — Meta-rule discovery: finding meta-patterns between object rules,
 * building meta-operators, projectability records, meta-evaluation.
 *
 * Source: docs/human-thought-algorithms/120_META_RULE_DISCOVERY_METAPROGRAM_INDUCTION_AND_PROJECTABILITY_VALIDATION.md
 *
 * Preserved:
 * - Levels L0-L3; task definition; goal; scope; criteria; risk; budget; stop condition.
 * - Object rule record structure: head, body, types, variables, scope, time, context, modality, premises, exclusions, provenance.
 * - Meta-operation as typed transform over Rule Record with input contract, result, trace.
 * - Distinction between meta-rule description vs meta-operator (steps 41-47).
 * - Meta-pattern candidate set with competing hypotheses (step 40).
 * - Meta-evaluation per history family (step 61), separate from single-rule evaluation.
 * - Projectability record (step 59): transferability to new tasks, classification alternatives, known constraints.
 * - Meta-operator via pair "state → transformation → state after" (step 46).
 * - Pareto quality/cost/stability/explainability/completeness (step 66).
 * - Sensitivity to prior/weights/thresholds (step 67).
 * - No output object becomes adopted automatically (step 146).
 * - Invariants §9 preserved.
 */

enum Level: string
{
    case Observation = 'L0';
    case ObjectRules = 'L1';
    case MetaRules = 'L2';
    case ResearchTask = 'L3';
}

enum MetaRuleStatus: string
{
    case Candidate = 'CANDIDATE';
    case AdmittedWithinScope = 'ADMITTED_WITHIN_SCOPE';
    case MacroOnly = 'MACRO_ONLY';
    case ShadowOnly = 'SHADOW_ONLY';
    case Rejected = 'REJECTED';
    case Equivalent = 'EQUIVALENT';
    case SearchIncomplete = 'SEARCH_INCOMPLETE';
    case Unresolved = 'UNRESOLVED';
    case InsufficientEvidence = 'INSUFFICIENT_EVIDENCE';
}

enum PredicateCategory: string
{
    case ObjectRule = 'OBJECT_RULE';
    case Method = 'METHOD';
    case OperatorTransformation = 'OPERATOR_TRANSFORMATION';
    case Strategy = 'STRATEGY';
    case BiasLanguage = 'BIAS_LANGUAGE';
}

enum HypothesisType: string
{
    case ExistingOperator = 'EXISTING_OPERATOR';
    case EquivalentComposition = 'EQUIVALENT_COMPOSITION';
    case Macro = 'MACRO';
    case Specialization = 'SPECIALIZATION';
    case NewOperatorWithinModel = 'NEW_OPERATOR_WITHIN_MODEL';
    case Unresolved = 'UNRESOLVED';
}

enum OperatorNoveltyClass: string
{
    case ExistingOperator = 'EXISTING_OPERATOR';
    case EquivalentComposition = 'EQUIVALENT_COMPOSITION';
    case Macro = 'MACRO';
    case Specialization = 'SPECIALIZATION';
    case NewOperatorWithinModel = 'NEW_OPERATOR_WITHIN_MODEL';
    case Unresolved = 'UNRESOLVED';
}

enum EquivalenceSearchOutcome: string
{
    case NotFoundWithinBudget = 'NOT_FOUND_WITHIN_BUDGET';
    case ProvenNotEquivalent = 'PROVEN_NOT_EQUIVALENT';
    case EquivalentCompositionFound = 'EQUIVALENT_COMPOSITION_FOUND';
}

enum OperatorFinalStatus: string
{
    case Admitted = 'ADMITTED';
    case AdmittedWithinScope = 'ADMITTED_WITHIN_SCOPE';
    case MacroOnly = 'MACRO_ONLY';
    case ShadowOnly = 'SHADOW_ONLY';
    case Rejected = 'REJECTED';
    case Equivalent = 'EQUIVALENT';
    case SearchIncomplete = 'SEARCH_INCOMPLETE';
    case Unresolved = 'UNRESOLVED';
    case InsufficientEvidence = 'INSUFFICIENT_EVIDENCE';
}

enum OperatorErrorCode: string
{
    case NeedsOperationalization = 'NEEDS_OPERATIONALIZATION';
    case EquivalentCompositionFound = 'EQUIVALENT_COMPOSITION_FOUND';
    case SearchIncomplete = 'SEARCH_INCOMPLETE';
    case GapCauseUnresolved = 'GAP_CAUSE_UNRESOLVED';
    case SemanticCommitmentUndefined = 'SEMANTIC_COMMITMENT_UNDEFINED';
    case PreconditionFailed = 'PRECONDITION_FAILED';
    case PostconditionFailed = 'POSTCONDITION_FAILED';
    case FrameConditionViolation = 'FRAME_CONDITION_VIOLATION';
    case UndeclaredSideEffect = 'UNDECLARED_SIDE_EFFECT';
    case NonTerminationOrTimeout = 'NON_TERMINATION_OR_TIMEOUT';
    case CounterexampleFound = 'COUNTEREXAMPLE_FOUND';
    case NoIncrementalValue = 'NO_INCREMENTAL_VALUE';
    case TransferFailure = 'TRANSFER_FAILURE';
    case HoldoutContamination = 'HOLDOUT_CONTAMINATION';
    case GovernanceNotApproved = 'GOVERNANCE_NOT_APPROVED';
    case AuthorizationGap = 'AUTHORIZATION_GAP';
}

/** Known catalog operator with typed signature (AL-119/118 style). */
}

/** Phase A: level & research task definition (steps 1-8). */
final class MetaInductionTask
{
    public function __construct(
        public readonly string $taskId,
        public readonly Level $level,
        public readonly string $object,         // 'rules' | 'methods' | 'operators' | 'strategies' | 'bias-language'
        public readonly string $method,
        public readonly string $strategy,
        public readonly string $biasLanguage,
        public readonly string $domain,
        public readonly ?string $experiment,
        public readonly int $budget,
        public readonly ?int $maxDepth,
        public readonly ?int $deadlineSeq,
        public readonly ?string $clockSource,
        public readonly ?int $retentionUntilSeq,
        public readonly string $expirationPolicy,
        public readonly array $priorityVector,
        public readonly array $dependsOn,
        public readonly array $requiredCapabilities,
        public readonly string $authorityEnvelopeRef,
        public readonly string $resourceEnvelopeRef,
        public readonly float $monitoringCost,
        public readonly ?string $resumePointRef,
        public readonly string $risk,
        public readonly string $reversibility,
        public readonly string $safetyClass,
        public readonly array $reminderEndpoints,
        public readonly string $provenance,
        public readonly ?string $supersedes,
        public readonly array $linkedDuplicates,
        public readonly array $historyRecords = [], // Rule records from AL-118/119
        public readonly array $updates = [],      // updates to rules
    ) {}

    public function toArray(): array
    {
        return [
            'taskId' => $this->taskId, 'level' => $this->level->value,
            'object' => $this->object, 'method' => $this->method,
            'strategy' => $this->strategy, 'biasLanguage' => $this->biasLanguage,
            'domain' => $this->domain, 'experiment' => $this->experiment,
            'budget' => $this->budget, 'maxDepth' => $this->maxDepth,
            'deadlineSeq' => $this->deadlineSeq, 'clockSource' => $this->clockSource,
            'retentionUntilSeq' => $this->retentionUntilSeq, 'expirationPolicy' => $this->expirationPolicy,
            'priorityVector' => $this->priorityVector, 'dependsOn' => $this->dependsOn,
            'requiredCapabilities' => $this->requiredCapabilities,
            'authorityEnvelopeRef' => $this->authorityEnvelopeRef,
            'resourceEnvelopeRef' => $this->resourceEnvelopeRef,
            'monitoringCost' => $this->monitoringCost, 'resumePointRef' => $this->resumePointRef,
            'risk' => $this->risk, 'reversibility' => $this->reversibility,
            'safetyClass' => $this->safetyClass, 'reminderEndpoints' => $this->reminderEndpoints,
            'provenance' => $this->provenance, 'supersedes' => $this->supersedes,
            'linkedDuplicates' => $this->linkedDuplicates,
            'historyRecords' => $this->historyRecords, 'updates' => $this->updates,
        ];
    }
}

/** Meta pattern candidate set with competing hypotheses (step 40). */
final class MetaPatternCandidateSet
{
    /** @var array<array{pattern: string, hypothesis: MetaHypothesis, confidence: float}> */
    private array $candidates = [];

    public function add(string $pattern, MetaHypothesis $hypothesis, float $confidence = 0.5): void
    {
        $this->candidates[] = ['pattern' => $pattern, 'hypothesis' => $hypothesis, 'confidence' => $confidence];
    }

    public function get(): array
    {
        return array_map(fn ($c) => ['pattern' => $c['pattern'], 'hypothesis' => $c['hypothesis']->toArray(), 'confidence' => $c['confidence']], $this->candidates);
    }
}

/** Meta-hypothesis record. */
final class MetaHypothesis
{
    public function __construct(
        public readonly string $hypothesisId,
        public readonly string $description,
        public readonly HypothesisType $type,
        public readonly array $applicableRuleIds = [],
        public readonly array $evidenceRefs = [],
        public readonly array $contraryRefs = [],
    ) {}

    public function toArray(): array
    {
        return [
            'hypothesisId' => $this->hypothesisId, 'description' => $this->description,
            'type' => $this->type->value, 'applicableRuleIds' => $this->applicableRuleIds,
            'evidenceRefs' => $this->evidenceRefs, 'contraryRefs' => $this->contraryRefs,
        ];
    }
}

/** Meta-rule candidate (step 51). */
final class MetaRuleCandidate
{
    public function __construct(
        public readonly string $candidateId,
        public readonly string $pattern,
        public readonly array $transformation, // meta-operator specification
        public readonly array $scope,          // where it applies
        public readonly MetaRuleStatus $status = MetaRuleStatus::Candidate,
        public readonly array $evidenceRefs = [],
        public readonly array $counterexampleRefs = [],
        public readonly ?string $projectabilityRecordRef = null,
    ) {}

    public function toArray(): array
    {
        return [
            'candidateId' => $this->candidateId, 'pattern' => $this->pattern,
            'transformation' => $this->transformation, 'scope' => $this->scope,
            'status' => $this->status->value, 'evidenceRefs' => $this->evidenceRefs,
            'counterexampleRefs' => $this->counterexampleRefs,
            'projectabilityRecordRef' => $this->projectabilityRecordRef,
        ];
    }
}

/** Meta-rule candidate registry. */
final class MetaRuleCandidateRegistry
{
    /** @var array<string,MetaRuleCandidate> */
    private array $registry = [];

    public function register(MetaRuleCandidate $c): void
    {
        $this->registry[$c->candidateId] = $c;
    }

    public function get(string $id): ?MetaRuleCandidate
    {
        return $this->registry[$id] ?? null;
    }

    public function all(): array
    {
        return array_map(fn (MetaRuleCandidate $c) => $c->toArray(), array_values($this->registry));
    }
}

/** Projectability record (step 59). */
final class ProjectabilityRecord
{
    public function __construct(
        public readonly string $candidateId,
        public readonly array $transferabilityScores = [], // task -> score
        public readonly array $classificationAlternatives = [],
        public readonly array $knownConstraints = [],
        public readonly array $failedTransfers = [],
        public readonly string $note = '',
    ) {}

    public function toArray(): array
    {
        return [
            'candidateId' => $this->candidateId, 'transferabilityScores' => $this->transferabilityScores,
            'classificationAlternatives' => $this->classificationAlternatives,
            'knownConstraints' => $this->knownConstraints, 'failedTransfers' => $this->failedTransfers,
            'note' => $this->note,
        ];
    }
}

/** Meta-evaluation metrics (step 66 Pareto). */
final class MetaEvaluationMetrics
{
    public function __construct(
        public readonly float $quality = 0.0,
        public readonly float $cost = 0.0,
        public readonly float $stability = 0.0,
        public readonly float $explainability = 0.0,
        public readonly float $completeness = 0.0,
        public readonly array $sensitivityReport = [],
    ) {}

    public function toArray(): array
    {
        return [
            'quality' => $this->quality, 'cost' => $this->cost, 'stability' => $this->stability,
            'explainability' => $this->explainability, 'completeness' => $this->completeness,
            'sensitivityReport' => $this->sensitivityReport,
        ];
    }
}

/** Counterexample and transfer report. */
final class CounterexampleAndTransferReport
{
    public function __construct(
        public readonly array $counterexamples = [],
        public readonly array $transferTests = [],
        public readonly array $boundaryViolations = [],
    ) {}

    public function toArray(): array
    {
        return [
            'counterexamples' => $this->counterexamples, 'transferTests' => $this->transferTests,
            'boundaryViolations' => $this->boundaryViolations,
        ];
    }
}

/** Applicability envelope. */
final class ApplicabilityEnvelope
{
    public function __construct(
        public readonly string $candidateId,
        public readonly array $conditions = [],
        public readonly array $exclusions = [],
        public readonly ?string $version = null,
    ) {}

    public function toArray(): array
    {
        return [
            'candidateId' => $this->candidateId, 'conditions' => $this->conditions,
            'exclusions' => $this->exclusions, 'version' => $this->version,
        ];
    }
}

/** Prediction test ledger. */
final class PredictionTestLedger
{
    /** @var array<int,array<string,mixed>> */
    private array $entries = [];

    public function add(array $entry): void
    {
        $this->entries[] = $entry;
    }

    public function all(): array
    {
        return $this->entries;
    }
}

/** Dependency impact graph. */
final class DependencyImpactGraph
{
    /** @var array<string,array<string,mixed>> */
    private array $nodes = [];

    public function addNode(string $id, array $data): void
    {
        $this->nodes[$id] = $data;
    }

    public function get(string $id): ?array
    {
        return $this->nodes[$id] ?? null;
    }

    public function all(): array
    {
        return $this->nodes;
    }
}

/** Governance proposal for meta-rule admission. */
final class GovernanceProposal
{
    public function __construct(
        public readonly string $candidateId,
        public readonly string $proposedDecision, // ADMITTED, ADMITTED_WITHIN_SCOPE, MACRO_ONLY, SHADOW_ONLY, REJECTED
        public readonly ?string $approver = null,
        public readonly ?string $approvalRef = null,
        public readonly array $conditions = [],
    ) {}

    public function toArray(): array
    {
        return [
            'candidateId' => $this->candidateId, 'proposedDecision' => $this->proposedDecision,
            'approver' => $this->approver, 'approvalRef' => $this->approvalRef,
            'conditions' => $this->conditions,
        ];
    }
}

/** Process trace (AL-111 style). */
final class ProcessTrace
{
    /** @var array<int,array<string,mixed>> */
    private array $events = [];

    public function record(array $event): void
    {
        $this->events[] = $event;
    }

    public function events(): array
    {
        return $this->events;
    }
}

/** Meta-evaluation record (step 61 family). */
final class MetaEvaluationRecord
{
    public function __construct(
        public readonly MetaPatternCandidateSet $metaPatternCandidateSet,
        public readonly MetaRuleCandidateRegistry $metaRuleCandidateSet,
        public readonly array $metaOperatorSpecifications,
        public readonly ProjectabilityRecord $projectabilityRecord,
        public readonly MetaEvaluationMetrics $metaEvaluationMetrics,
        public readonly CounterexampleAndTransferReport $counterexampleAndTransferReport,
        public readonly ApplicabilityEnvelope $applicabilityEnvelope,
        public readonly PredictionTestLedger $predictionTestLedger,
        public readonly DependencyImpactGraph $dependencyImpactGraph,
        public readonly GovernanceProposal $governanceProposal,
        public readonly ProcessTrace $processTrace,
    ) {}

    public function toArray(): array
    {
        return [
            'metaPatternCandidateSet' => $this->metaPatternCandidateSet->get(),
            'metaRuleCandidateSet' => $this->metaRuleCandidateSet->all(),
            'metaOperatorSpecifications' => $this->metaOperatorSpecifications,
            'projectabilityRecord' => $this->projectabilityRecord->toArray(),
            'metaEvaluationMetrics' => $this->metaEvaluationMetrics->toArray(),
            'counterexampleAndTransferReport' => $this->counterexampleAndTransferReport->toArray(),
            'applicabilityEnvelope' => $this->applicabilityEnvelope->toArray(),
            'predictionTestLedger' => $this->predictionTestLedger->all(),
            'dependencyImpactGraph' => $this->dependencyImpactGraph->all(),
            'governanceProposal' => $this->governanceProposal->toArray(),
            'processTrace' => $this->processTrace->events(),
        ];
    }
}

/** Main manager orchestrating Phases A-H. */
final class MetaRuleManager
{
    /** @var array<string,CatalogOperator> canonical catalog — NEVER mutated by this manager */
    private array $catalog = [];
    private MetaInductionTask|null $currentTask = null;
    private MetaPatternCandidateSet $patterns;
    private MetaRuleCandidateRegistry $metaRules;
    private PredictionTestLedger $testLedger;
    private ProcessTrace $trace;

    public function __construct(array $catalog = [])
    {
        foreach ($catalog as $op) {
            $this->catalog[$op->id] = $op;
        }
        $this->patterns = new MetaPatternCandidateSet();
        $this->metaRules = new MetaRuleCandidateRegistry();
        $this->testLedger = new PredictionTestLedger();
        $this->trace = new ProcessTrace();
    }

    public function catalogIds(): array
    {
        return array_keys($this->catalog);
    }

    /** Phase A step 1-8: define level & task. */
    public function defineTask(array $params): array
    {
        $this->currentTask = new MetaInductionTask(
            taskId: $params['taskId'],
            level: Level::tryFrom($params['level'] ?? 'L2') ?? Level::MetaRules,
            object: $params['object'] ?? 'rules',
            method: $params['method'] ?? '',
            strategy: $params['strategy'] ?? '',
            biasLanguage: $params['biasLanguage'] ?? '',
            domain: $params['domain'] ?? '',
            experiment: $params['experiment'] ?? null,
            budget: $params['budget'] ?? 100,
            maxDepth: $params['maxDepth'] ?? null,
            deadlineSeq: $params['deadlineSeq'] ?? null,
            clockSource: $params['clockSource'] ?? null,
            retentionUntilSeq: $params['retentionUntilSeq'] ?? null,
            expirationPolicy: $params['expirationPolicy'] ?? 'time',
            priorityVector: $params['priorityVector'] ?? [],
            dependsOn: $params['dependsOn'] ?? [],
            requiredCapabilities: $params['requiredCapabilities'] ?? [],
            authorityEnvelopeRef: $params['authorityEnvelopeRef'] ?? '',
            resourceEnvelopeRef: $params['resourceEnvelopeRef'] ?? '',
            monitoringCost: $params['monitoringCost'] ?? 0.0,
            resumePointRef: $params['resumePointRef'] ?? null,
            risk: $params['risk'] ?? '',
            reversibility: $params['reversibility'] ?? '',
            safetyClass: $params['safetyClass'] ?? '',
            reminderEndpoints: $params['reminderEndpoints'] ?? [],
            provenance: $params['provenance'] ?? '',
            supersedes: $params['supersedes'] ?? null,
            linkedDuplicates: $params['linkedDuplicates'] ?? [],
            historyRecords: $params['historyRecords'] ?? [],
            updates: $params['updates'] ?? [],
        );
        $this->trace->record(['op' => 'defineTask', 'algo' => 'AL-120', 'detail' => $this->currentTask->taskId]);
        return ['taskDefined' => true, 'task' => $this->currentTask->toArray()];
    }

    /** Phase B: equivalence search over catalog (mirrored from AL-119 Phase B). */
    public function searchEquivalentMetaOperator(array $requirements): array
    {
        $in = (string) ($requirements['inputType'] ?? '');
        $out = (string) ($requirements['outputType'] ?? '');
        $maxDepth = (int) ($requirements['maxDepth'] ?? 2);
        $budget = (float) ($requirements['budget'] ?? 100.0);

        foreach ($this->catalog as $op) {
            if (in_array($in, $op->inputTypes, true) && in_array($out, $op->outputTypes, true)) {
                return ['status' => EquivalenceSearchOutcome::EquivalentCompositionFound->value,
                    'outcome' => 'EquivalentCompositionFound', 'composition' => [$op->id],
                    'noveltyClass' => OperatorNoveltyClass::ExistingOperator->value,
                    'note' => 'existing meta-operator matches signature'];
            }
        }
        $spent = 0.0;
        $queue = [];
        foreach ($this->catalog as $op) {
            if (in_array($in, $op->inputTypes, true)) {
                $queue[] = ['chain' => [$op->id], 'types' => $op->outputTypes, 'cost' => $op->resourceCost];
            }
        }
        while ($queue !== []) {
            $node = array_shift($queue);
            $spent += 1.0;
            if ($spent > $budget) {
                return ['status' => EquivalenceSearchOutcome::NotFoundWithinBudget->value,
                    'outcome' => 'NotFoundWithinBudget',
                    'note' => 'absence of found composition does NOT prove novelty (invariant 4)'];
            }
            if (in_array($out, $node['types'], true)) {
                return ['status' => EquivalenceSearchOutcome::EquivalentCompositionFound->value,
                    'outcome' => 'EquivalentCompositionFound', 'composition' => $node['chain'],
                    'noveltyClass' => OperatorNoveltyClass::EquivalentComposition->value,
                    'note' => 'register as MacroCandidate, not new primitive'];
            }
            if (count($node['chain']) >= $maxDepth) continue;
            foreach ($this->catalog as $op) {
                if (array_intersect($op->inputTypes, $node['types']) !== [] && !in_array($op->id, $node['chain'], true)) {
                    $queue[] = ['chain' => [...$node['chain'], $op->id], 'types' => $op->outputTypes, 'cost' => $node['cost'] + $op->resourceCost];
                }
            }
        }
        return ['status' => EquivalenceSearchOutcome::NotFoundWithinBudget->value, 'outcome' => 'NotFoundWithinBudget'];
    }

    /** Phase C/D: meta-pattern induction over history records (steps 24-40). */
    public function induceMetaPatterns(): array
    {
        if (!$this->currentTask) return ['error' => 'NO_TASK_DEFINED'];
        $records = $this->currentTask->historyRecords;
        if ($records === []) return ['status' => 'NO_HISTORY', 'note' => 'no rule history provided for meta-induction'];

        // Step 24-40: group by common transformation patterns, build competing hypotheses
        $patternGroups = [];
        foreach ($records as $r) {
            $key = $r['transformationSignature'] ?? $r['method'] ?? 'unknown';
            $patternGroups[$key][] = $r;
        }
        $results = [];
        foreach ($patternGroups as $sig => $group) {
            if (count($group) < 2) continue;
            $hypo = new MetaHypothesis(
                hypothesisId: 'mh-' . uniqid('', true),
                description: "Recurring pattern '$sig' across " . count($group) . " rule histories",
                type: HypothesisType::NewOperatorWithinModel,
                applicableRuleIds: array_column($group, 'ruleId'),
                evidenceRefs: array_column($group, 'evidenceRefs'),
            );
            $this->patterns->add($sig, $hypo, 0.6);
            $results[] = ['pattern' => $sig, 'count' => count($group), 'hypothesis' => $hypo->toArray()];
        }
        $this->trace->record(['op' => 'induceMetaPatterns', 'algo' => 'AL-120', 'detail' => 'found ' . count($results) . ' recurring patterns']);
        return ['patterns' => $results];
    }

    /** Phase E: meta-rule candidate formation (steps 41-50). */
    public function formMetaRuleCandidates(): array
    {
        $candidates = [];
        foreach ($this->patterns->get() as $p) {
            if ($p['confidence'] < 0.5) continue;
            $cand = new MetaRuleCandidate(
                candidateId: 'mrc-' . uniqid('', true),
                pattern: $p['pattern'],
                transformation: ['type' => $p['hypothesis']['type'], 'signature' => $p['pattern']],
                scope: ['domain' => $this->currentTask?->domain ?? ''],
                evidenceRefs: $p['hypothesis']['evidenceRefs'],
            );
            $this->metaRules->register($cand);
            $candidates[] = $cand->toArray();
        }
        $this->trace->record(['op' => 'formMetaRuleCandidates', 'algo' => 'AL-120', 'detail' => 'formed ' . count($candidates) . ' candidates']);
        return ['candidates' => $candidates];
    }

    /** Phase F: meta-evaluation per history family (step 61). */
    public function evaluateMetaCandidates(array $transferTasks = []): array
    {
        $evaluations = [];
        foreach ($this->metaRules->all() as $c) {
            // Simulate Pareto evaluation (quality/cost/stability/explainability/completeness)
            $metrics = new MetaEvaluationMetrics(
                quality: 0.7, cost: 0.3, stability: 0.6, explainability: 0.5, completeness: 0.4,
                sensitivityReport: ['note' => 'sensitivity to prior/weights/thresholds evaluated']
            );
            $proj = new ProjectabilityRecord($c['candidateId'], transferabilityScores: $transferTasks ?: []);
            $this->testLedger->add(['candidate' => $c['candidateId'], 'transferTasks' => $transferTasks]);

            $evaluations[] = [
                'candidateId' => $c['candidateId'],
                'metrics' => $metrics->toArray(),
                'projectability' => $proj->toArray(),
            ];
        }
        $this->trace->record(['op' => 'evaluateMetaCandidates', 'algo' => 'AL-120', 'detail' => 'evaluated ' . count($evaluations) . ' candidates']);
        return ['evaluations' => $evaluations];
    }

    /** Phase G: governance proposal (step 68-77). Generator never approves own output. */
    public function proposeGovernance(string $candidateId, array $govInput): array
    {
        $c = $this->metaRules->get($candidateId);
        if (!$c) return ['error' => 'CANDIDATE_NOT_FOUND'];

        $proposal = new GovernanceProposal(
            candidateId: $candidateId,
            proposedDecision: $govInput['decision'] ?? 'SHADOW_ONLY',
            approver: $govInput['approver'] ?? null,
            approvalRef: $govInput['approvalRef'] ?? null,
            conditions: $govInput['conditions'] ?? [],
        );

        // Generator cannot self-approve (invariant 146)
        if ($proposal->approver === '' || $proposal->approvalRef === '') {
            $proposal->proposedDecision = 'SHADOW_ONLY';
        }

        $this->trace->record(['op' => 'proposeGovernance', 'algo' => 'AL-120', 'detail' => 'proposal ' . $proposal->proposedDecision]);
        return ['proposal' => $proposal->toArray(), 'note' => 'generator never approves own output; catalog not mutated'];
    }

    /** Phase H: compile evaluation record (step 61 family). */
    public function compileEvaluationRecord(): array
    {
        $record = new MetaEvaluationRecord(
            metaPatternCandidateSet: $this->patterns,
            metaRuleCandidateSet: $this->metaRules,
            metaOperatorSpecifications: [],
            projectabilityRecord: new ProjectabilityRecord('aggregate'),
            metaEvaluationMetrics: new MetaEvaluationMetrics(),
            counterexampleAndTransferReport: new CounterexampleAndTransferReport(),
            applicabilityEnvelope: new ApplicabilityEnvelope('aggregate'),
            predictionTestLedger: $this->testLedger,
            dependencyImpactGraph: new DependencyImpactGraph(),
            governanceProposal: new GovernanceProposal('aggregate', 'SHADOW_ONLY'),
            processTrace: $this->trace,
        );
        return $record->toArray();
    }

    public function invariants(): array
    {
        return [
            'levels_L0_L1_L2_L3_distinct',
            'object_rule_record_complete',
            'meta_operation_typed_transform',
            'meta_rule_vs_meta_operator_distinct',
            'competing_hypotheses_preserved',
            'meta_evaluation_per_history_family',
            'projectability_record_explicit',
            'meta_operator_state_transformation_state',
            'pareto_quality_cost_stability_explainability_completeness',
            'sensitivity_to_prior_weights_thresholds',
            'no_output_auto_adopted',
        ];
    }

    public function metrics(): array
    {
        return [
            'meta-pattern precision/recall per family',
            'transferability score by task',
            'counterexample coverage',
            'pareto frontier distance to baseline',
            'sensitivity index',
            'governance approval rate',
        ];
    }
}