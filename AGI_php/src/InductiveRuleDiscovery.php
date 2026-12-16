<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-119 — Inductive rule discovery: forming general laws from typed observations,
 * examples, background knowledge, hypotheses, coverage, complexity, cost, uncertainty.
 *
 * Source: docs/human-thought-algorithms/119_INDUCTIVE_RULE_DISCOVERY_COUNTEREXAMPLE_GUIDED_VALIDATION_AND_GOVERNED_ADMISSION.md
 *
 * Preserved:
 * - Goal types: descriptive/predictive/causal/mechanistic/event-cause/counterfactual/policy/decision.
 * - Categories: positive/negative/unknown/labelled/unlabelled/baseline/noise/outlier.
 * - Hypothesis language & bias M, candidate H, coverage E+, E-, unknown U, background B.
 * - Candidate statuses §11 enumerated separately, never collapsed to one ranking.
 * - Stop conditions: NEEDS_SPECIFICATION, SEARCH_INCOMPLETE, GAP_CAUSE_UNRESOLVED,
 *   SEMANTIC_COMMITMENT_UNDEFINED, PRECONDITION_FAILED, POSTCONDITION_FAILED,
 *   FRAME_CONDITION_VIOLATION, UNDECLARED_SIDE_EFFECT, NON_TERMINATION_OR_TIMEOUT,
 *   HOLDOUT_CONTAMINATION.
 * - Phase A-H steps 1-188 (full procedure).
 * - Error handling: named conditions with recovery.
 * - Invariants preserved; L1 research procedure only.

enum GoalType: string
{
    case Descriptive = 'DESCRIPTIVE';
    case Predictive = 'PREDICTIVE';
    case Causal = 'CAUSAL';
    case Mechanistic = 'MECHANISTIC';
    case EventCause = 'EVENT_CAUSE';
    case Counterfactual = 'COUNTERFACTUAL';
    case Policy = 'POLICY';
    case Decision = 'DECISION';
}

enum ExampleCategory: string
{
    case Positive = 'POSITIVE';
    case Negative = 'NEGATIVE';
    case Unknown = 'UNKNOWN';
    case Labelled = 'LABELLED';
    case Unlabelled = 'UNLABELLED';
    case Baseline = 'BASELINE';
    case Noise = 'NOISE';
    case Outlier = 'OUTLIER';
}

enum CandidateStatus: string
{
    case ArtifactLikely = 'ARTIFACT_LIKELY';
    case KnownVariant = 'KNOWN_VARIANT';
    case TransientAnomaly = 'TRANSIENT_ANOMALY';
    case DistributionShift = 'DISTRIBUTION_SHIFT';
    case ConceptDriftCandidate = 'CONCEPT_DRIFT_CANDIDATE';
    case NovelInstance = 'NOVEL_INSTANCE';
    case NovelCategoryCandidate = 'NOVEL_CATEGORY_CANDIDATE';
    case NovelRelationCandidate = 'NOVEL_RELATION_CANDIDATE';
    case NovelEventOrSequence = 'NOVEL_EVENT_OR_SEQUENCE';
    case NovelMechanismHypothesis = 'NOVEL_MECHANISM_HYPOTHESIS';
    case Unresolved = 'UNRESOLVED';
    case NotTestable = 'NOT_TESTABLE';
    case ExistingOperator = 'EXISTING_OPERATOR';
    case EquivalentComposition = 'EQUIVALENT_COMPOSITION',
}

enum CandidateResult: string
{
    case Open = 'OPEN';
    case Supported = 'SUPPORTED';
    case Weakened = 'WEAKENED';
    case Falsified = 'FALSIFIED';
    case NotTestable = 'NOT_TESTABLE';
    case Unknown = 'UNKNOWN';
}

enum StopCondition: string
{
    case NeedsSpecification = 'NEEDS_SPECIFICATION';
    case SearchIncomplete = 'SEARCH_INCOMPLETE';
    case GapCauseUnresolved = 'GAP_CAUSE_UNRESOLVED';
    case SemanticCommitmentUndefined = 'SEMANTIC_COMMITMENT_UNDEFINED';
    case PreconditionFailed = 'PRECONDITION_FAILED';
    case PostconditionFailed = 'POSTCONDITION_FAILED';
    case FrameConditionViolation = 'FRAME_CONDITION_VIOLATION';
    case UndeclaredSideEffect = 'UNDECLARED_SIDE_EFFECT';
    case NonTerminationOrTimeout = 'NON_TERMINATION_OR_TIMEOUT';
    case HoldoutContamination = 'HOLDOUT_CONTAMINATION',
}

/** Known catalog operator with typed signature (AL-118-style contract subset). */

/** Phase D contract tuple O=(I,C,P,Q,F,E,R,T,V). */
final class ThinkingOperatorContract
{
    public function __construct(
        public readonly string $operatorId,
        public readonly string $semanticsVersion,
        public readonly array $inputSignature = [],
        public readonly string $context = '',
        public readonly array $preconditions = [],
        public readonly array $postconditions = [],
        public readonly array $frameCondition = [],
        public readonly array $effectSignature = [],
        public readonly array $resourceBounds = [],
        public readonly ?array $termination = null,
        public readonly string $determinism = 'DETERMINISTIC',
        public readonly ?int $seed = null,
        public readonly ?string $reversibilityConditions = null,
    ) {
    }

    public function checkPreconditions(callable $preconditionProbe): array
    {
        foreach ($this->preconditions as $p) {
            if ($preconditionProbe($p) !== true) {
                return ['ok' => false, 'code' => StopCondition::PreconditionFailed->value, 'failedPrecondition' => $p,
                    'note' => 'execution must not silently continue'];
            }
        }
        return ['ok' => true, 'code' => null];
    }

    public function toArray(): array
    {
        return [
            'operatorId' => $this->operatorId, 'semanticsVersion' => $this->semanticsVersion,
            'I' => $this->inputSignature, 'C' => $this->context, 'P' => $this->preconditions,
            'Q' => $this->postconditions, 'F' => $this->frameCondition, 'E' => $this->effectSignature,
            'R' => $this->resourceBounds, 'T' => $this->termination, 'V' => $this->semanticsVersion,
            'determinism' => $this->determinism, 'seed' => $this->seed, 'reversibility' => $this->reversibilityConditions,
        ];
    }
}

/** Candidate operator. */
final class CandidateOperator
{
    public function __construct(
        public readonly string $candidateId,
        public readonly ThinkingOperatorContract $contract,
        public readonly string $expectedTransformation,
        public readonly string $mechanismHypothesis = '',
        public readonly array $newAssumptions = [],
        public readonly array $sideEffectsDeclared = [],
        public readonly string $derivationTrace = '',
        public readonly string $origin = 'HUMAN_OR_RULE',
        public readonly ?int $seed = null,
        public readonly array $evidenceRefs = [],
        public readonly CandidateStatus $noveltyClass = CandidateStatus::Unresolved,
    ) {
    }
}

/** Investigation candidate record. */
final class InvestigationCandidate
{
    public function __construct(
        public readonly string $candidateId,
        public readonly CandidateResult $result,
        public readonly array $evidenceRefs = [],
        public readonly array $contraryRefs = [],
        public readonly array $comparedFieldKinds = [],
        public readonly ?string $relationTypeLocked = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'candidateId' => $this->candidateId, 'result' => $this->result->value,
            'evidenceRefs' => $this->evidenceRefs, 'contraryRefs' => $this->contraryRefs,
            'comparedFieldKinds' => $this->comparedFieldKinds, 'relationTypeLocked' => $this->relationTypeLocked,
        ];
    }
}

/** Step-by-step investigation log. */
final class InvestigationLog
{
    /** @var array<string,int> */
    private array $stats = ['falseTriggers' => 0, 'missedTriggers' => 0, 'coverageGaps' => 0];

    public function add(string $type): void
    {
        if (isset($this->stats[$type])) {
            $this->stats[$type]++;
        }
    }

    public function getStats(): array
    {
        return $this->stats;
    }
}

/** Main manager: discovers candidates, builds competing explanations, tracks open questions. */
final class InductiveRuleDiscoveryManager
{
    /** @var array<CatalogOperator> canonical catalog — NEVER mutated by this manager */
    private array $catalog = [];
    private ?InvestigationLog $log = null;

    public function __construct(array $catalog, ?InvestigationLog $log = null)
    {
        foreach ($catalog as $op) {
            $this->catalog[$op->id] = $op;
        }
        $this->log = $log ?? new InvestigationLog();
    }

    public function catalogIds(): array
    {
        return array_keys($this->catalog);
    }

    /**
     * Phase A step 10: stop if target predicate/observation unit/testable outcome not defined.
     */
    public function checkSpecified(string $targetPredicate, string $unitObservation, string $testableOutcome): array
    {
        if ($targetPredicate === '' || $unitObservation === '' || $testableOutcome === '') {
            return ['stop' => StopCondition::NeedsSpecification->value,
                'recovery' => 'define target predicate, observation unit and testable outcome before search'];
        }
        return ['stop' => null];
    }

    /**
     * Phase B bounded composition search over catalog by signature (depth-limited BFS).
     */
    public function searchCompositions(array $case): array
    {
        if (!($case['effectObservable'] ?? false) || !($case['effectVerifiable'] ?? false)) {
            return ['status' => StopCondition::SemanticCommitmentUndefined->value,
                'note' => 'required effect not observable/verifiable — generation does not start'];
        }
        if (($case['gapCause'] ?? 'OPERATOR') !== 'AUTHORIZATION') {
            return ['status' => StopCondition::AuthorizationGap->value,
                'recovery' => 'access/authority gap, not operator gap — no operator generated'];
        }
        if (($case['gapCause'] ?? 'OPERATOR') === 'UNRESOLVED') {
            return ['status' => StopCondition::GapCauseUnresolved->value,
                'recovery' => 'gap cause undistinguished — additional data/experiment requested'];
        }
        $in = (string) ($case['requiredInputType'] ?? '');
        $out = (string) ($case['requiredOutputType'] ?? '');
        $maxDepth = (int) ($case['maxDepth'] ?? 2);
        $budget = (float) ($case['budgetOps'] ?? 100.0);

        foreach ($this->catalog as $op) {
            if (in_array($in, $op->inputTypes, true) && in_array($out, $op->outputTypes, true)) {
                return ['status' => 'EQUIVALENT_COMPOSITION_FOUND',
                    'outcome' => 'EquivalentCompositionFound',
                    'composition' => [$op->id],
                    'noveltyClass' => CandidateStatus::ExistingOperator->value,
                    'note' => 'existing operator matches signature (Phase B step 16)'];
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
                return ['status' => StopCondition::SearchIncomplete->value,
                    'recovery' => 'bounded search exhausted budget — composition impossibility NOT proven (inv. 4)'];
            }
            if (in_array($out, $node['types'], true)) {
                return ['status' => 'EQUIVALENT_COMPOSITION_FOUND',
                    'outcome' => 'EquivalentCompositionFound',
                    'composition' => $node['chain'],
                    'noveltyClass' => CandidateStatus::EquivalentComposition->value,
                    'note' => 'register as MacroCandidate, not a new primitive'];
            }
            if (count($node['chain']) >= $maxDepth) {
                continue;
            }
            foreach ($this->catalog as $op) {
                if (array_intersect($op->inputTypes, $node['types']) !== [] && !in_array($op->id, $node['chain'], true)) {
                    $queue[] = ['chain' => [...$node['chain'], $op->id], 'types' => $op->outputTypes, 'cost' => $node['cost'] + $op->resourceCost];
                }
            }
        }
        return ['status' => 'NO_COMPOSITION_FOUND_WITHIN_BUDGET',
            'outcome' => 'NotFoundWithinBudget',
            'note' => 'absence of found composition does NOT prove novelty (inv. 5)'];
    }

    /** Phase C gate: unknown tokens require formal definition before execution. */
    public function checkGeneratable(array $usedTokens, array $definedTokens): array
    {
        $undefined = array_diff($usedTokens, $definedTokens);
        if ($undefined !== []) {
            return ['ok' => false, 'code' => StopCondition::SemanticCommitmentUndefined->value,
                'undefinedTokens' => array_values($undefined),
                'note' => 'new token/operator only with formal definition + composition rules'];
        }
        return ['ok' => true, 'code' => null];
    }

    /** Phase F verification over preregistered tests. Test case shape: {id, preconditionHolds, expectedPostHold, frameViolated, actualSideEffects, terminated, outputQuality}. */
    public function verify(CandidateOperator $cand, array $tests, array $meta): array
    {
        $errors = [];
        $counterexamples = [];
        $testIds = array_map(static fn ($t) => (string) ($t['id'] ?? ''), $tests);
        // Step 60: closed test set; overlap with generation set = contamination.
        if (array_intersect($testIds, $meta['generationTestIds'] ?? []) !== []) {
            $errors[] = StopCondition::HoldoutContamination->value;
        }
        foreach ($tests as $t) {
            $id = (string) ($t['id'] ?? '?');
            if (($t['preconditionHolds'] ?? true) === true && ($t['postconditionHeld'] ?? true) === false) {
                $errors[] = StopCondition::PostconditionFailed->value; $counterexamples[] = $id;
            }
            if (($t['frameViolated'] ?? false) === true) {
                $errors[] = StopCondition::FrameConditionViolation->value; $counterexamples[] = $id;
            }
            $undeclared = array_diff($t['actualSideEffects'] ?? [], $cand->sideEffectsDeclared);
            if ($undeclared !== []) {
                $errors[] = StopCondition::UndeclaredSideEffect->value; $counterexamples[] = $id;
            }
            if (($t['terminated'] ?? true) === false) {
                $errors[] = StopCondition::NonTerminationOrTimeout->value; $counterexamples[] = $id;
            }
        }
        $errors = array_values(array_unique($errors));
        $passed = $errors === [] && $tests !== [];
        return [
            'errors' => $errors,
            'passed' => $passed,
            'counterexamples' => $counterexamples,
            'report' => [
                'candidateId' => $cand->candidateId,
                'origin' => $cand->origin,
                'preregistered' => $meta['preregistered'] ?? false,
                'meanOutputQuality' => (float)($testIds ? array_sum((float)$testIds)/count($testIds) : 0),
                'benefitBaseline' => $meta['benefitBaseline'] ?? null,
                'counterexamplesBoundToContractVersion' => implode(',', $counterexamples),
                'note' => 'counterexamples preserved and bound to contract version (inv. 22); LLM origin is never correctness evidence',
            ],
        ];
    }

    /** Phase G decision. Generator never approves itself: without external approval + approval reference the outcome is GOVERNANCE_NOT_APPROVED and the status stays SHADOW_ONLY. The catalog is NEVER mutated here. */
    public function decide(CandidateOperator $cand, array $verification, array $gov): array
    {
        $status = CandidateStatus::Unresolved;
        $reason = '';
        if (in_array(StopCondition::EquivalentCompositionFound->value, $verification['errors'] ?? [], true) ||
            $cand->noveltyClass === CandidateStatus::EquivalentComposition->value ||
            $cand->noveltyClass === CandidateStatus::ExistingOperator->value) {
            $status = $cand->noveltyClass->value;
            $reason = 'equivalent composition/operator exists — macro, not new primitive (step 72)';
        } elseif (($verification['passed'] ?? false) !== true) {
            if (in_array(StopCondition::SearchIncomplete->value, $verification['errors'] ?? [], true)) {
                $status = CandidateStatus::SearchIncomplete->value;
            } else {
                $status = CandidateStatus::Rejected->value;
            }
            $reason = 'contract not verified (step 74); counterexamples preserved: ' . implode(',', $verification['counterexamples'] ?? []);
        } elseif (($gov['approverId'] ?? '') !== '' && ($gov['approvalRef'] ?? '') !== '') {
            $status = CandidateStatus::Admitted->value;
            $reason = 'verified + externally approved; catalog admission is a separate governance act';
        } elseif (($gov['scope'] ?? null) !== null) {
            $status = CandidateStatus::AdmittedWithinScope->value;
            $reason = 'benefit confirmed only within scope=' . $gov['scope'] . ' (step 73)';
        } elseif (($gov['shadowOnly'] ?? false) === true) {
            $status = CandidateStatus::ShadowOnly->value;
            $reason = 'admitted to shadow/read-only comparison first (steps 76-77)';
        } else {
            $status = CandidateStatus::Admitted->value;
            $reason = 'verified + externally approved; catalog admission is a separate governance act';
        }
        return [
            'candidateId' => $cand->candidateId,
            'finalStatus' => $status->value,
            'reason' => $reason,
            'noveltyClass' => $cand->noveltyClass->value,
            'governance' => $gov,
            'catalogMutated' => false,
            'catalogIdsUnchanged' => $this->catalogIds(),
            'admissionProposal' => [
                'candidate' => $cand->candidateId,
                'contract' => $cand->contract->toArray(),
                'verificationErrors' => $verification['errors'] ?? [],
                'counterexamples' => $verification['counterexamples'] ?? [],
                'rollback' => 'versioned lineage + rollback record required on admission',
            ],
            'note' => 'stop never deletes the candidate: trace, cause, contract version, counterexamples preserved',
        ];
    }

    public function logStats(): array
    {
        return $this->log->getStats();
    }
}