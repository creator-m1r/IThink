<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-122 — Discovery and validation of new thinking operators.
 *
 * Source: docs/human-thought-algorithms/122_DISCOVERY_AND_VALIDATION_OF_NEW_THINKING_OPERATORS.md
 *
 * Preserved:
 * - Operator = reproducible typed transformation with contract O=(I,C,P,Q,F,E,R,T,V)
 *   (inputs, context, preconditions, postconditions, frame condition, effect
 *   signature, resources, termination/failure, semantics version). Composition
 *   O2∘O1 requires Q(O1) to satisfy signature+P(O2) semantically, not by names.
 * - Phases A-B: required EFFECT fixed before generation; existing operators and
 *   bounded compositions searched BEFORE any gap claim; authorization gap is
 *   NOT an operator gap (no generation); unobservable effect =>
 *   NEEDS_OPERATIONALIZATION stop; unresolved cause => GAP_CAUSE_UNRESOLVED.
 * - Phase C: grammar/budget fixed before search; unknown token without formal
 *   definition cannot execute (SEMANTIC_COMMITMENT_UNDEFINED); LLM-produced
 *   candidates are proposals, never evidence; derivation trace + seed kept.
 * - Phase E: macro / specialization / new primitive are different classes;
 *   "not found within budget" (SEARCH_INCOMPLETE) never conflated with
 *   PROVEN_NOT_EQUIVALENT (inv. 4,5).
 * - Phase F: tests preregistered; holdout contamination branch; pre/post/
 *   frame/side-effect/termination checks with exact error tokens; benefit
 *   compared against best known composition at EQUAL budgets.
 * - Phase G: generator cannot approve its own operator; GOVERNANCE_NOT_APPROVED
 *   without external approval; final statuses (9); stop never deletes the
 *   candidate (trace, reason, contract version, counterexamples, resume kept).
 * - Runtime contract: proposal-only manager — reads catalog/traces, builds
 *   candidates, runs isolated checks, emits AdmissionProposal; NEVER mutates
 *   the canonical catalog itself (inv. 26,27).
 */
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

/** Known catalog operator with typed signature (AL-74-style contract subset). */
final class CatalogOperator
{
    /**
     * @param string[] $inputTypes @param string[] $outputTypes
     * @param string[] $preconditions @param string[] $postconditions
     * @param string[] $sideEffects effect signature entries
     */
    public function __construct(
        public readonly string $id,
        public readonly string $semanticsVersion,
        public readonly array $inputTypes = [],
        public readonly array $outputTypes = [],
        public readonly array $preconditions = [],
        public readonly array $postconditions = [],
        public readonly array $sideEffects = [],
        public readonly float $resourceCost = 1.0,
    ) {
    }
}

/** Phase D contract tuple O=(I,C,P,Q,F,E,R,T,V). */
final class ThinkingOperatorContract
{
    /**
     * @param string[] $inputSignature @param string[] $preconditions @param string[] $postconditions
     * @param string[] $frameCondition @param string[] $effectSignature
     * @param array<string,mixed> $resourceBounds e.g. {time:float,memory:float,maxOps:int}
     * @param array<string,mixed> $termination {condition:?string, explicitLimit:?int, timeoutStatus:string}
     */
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
        public readonly string $determinism = 'DETERMINISTIC', // or PROBABILISTIC with seed field
        public readonly ?int $seed = null,
        public readonly ?string $reversibilityConditions = null,
    ) {
    }

    /** Phase D stop rule: false/unverifiable preconditions must not silently continue. */
    public function checkPreconditions(callable $preconditionProbe): array
    {
        foreach ($this->preconditions as $p) {
            if ($preconditionProbe($p) !== true) {
                return ['ok' => false, 'code' => OperatorErrorCode::PreconditionFailed->value, 'failedPrecondition' => $p,
                    'note' => 'execution must not silently continue (Phase D step 50)'];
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

final class CandidateOperator
{
    /** @param string[] $newAssumptions @param string[] $evidenceRefs */
    public function __construct(
        public readonly string $candidateId,
        public readonly ThinkingOperatorContract $contract,
        public readonly string $expectedTransformation,
        public readonly string $mechanismHypothesis = '',
        public readonly array $newAssumptions = [],
        public readonly array $sideEffectsDeclared = [],
        public readonly string $derivationTrace = '', // Phase C step 33
        public readonly string $origin = 'HUMAN_OR_RULE', // LLM_PROPOSAL never counts as correctness evidence (inv. 19)
        public readonly ?int $seed = null,
        public readonly array $evidenceRefs = [],
        public OperatorNoveltyClass $noveltyClass = OperatorNoveltyClass::Unresolved,
    ) {
    }
}

final class OperatorDiscoveryManager
{
    /** @var array<string,CatalogOperator> canonical catalog — NEVER mutated by this manager */
    private array $catalog;

    /** @param CatalogOperator[] $catalog */
    public function __construct(array $catalog)
    {
        foreach ($catalog as $op) {
            $this->catalog[$op->id] = $op;
        }
    }

    public function catalogIds(): array
    {
        return array_keys($this->catalog);
    }

    /**
     * Phases A-B. Bounded composition search over the catalog by SIGNATURE
     * (not names): depth-limited BFS over type chains inputTypes -> outputTypes.
     *
     * @param array<string,mixed> $case {effectObservable:bool,effectVerifiable:bool,gapCause:string
     *   (OPERATOR|AUTHORIZATION|UNRESOLVED|DATA), requiredInputType:string, requiredOutputType:string,
     *   maxDepth:int, budgetOps:float}
     * @return array<string,mixed>
     */
    public function searchCompositions(array $case): array
    {
        if (!(($case['effectObservable'] ?? false) && ($case['effectVerifiable'] ?? false))) {
            return ['status' => OperatorErrorCode::NeedsOperationalization->value,
                'note' => 'required effect not observable/verifiable — generation does not start (Phase A step 12)'];
        }
        if (($case['gapCause'] ?? 'OPERATOR') === 'AUTHORIZATION') {
            return ['status' => OperatorErrorCode::AuthorizationGap->value,
                'note' => 'access/authority gap, not an operator gap — no operator generated (Phase B step 18)'];
        }
        if (($case['gapCause'] ?? 'OPERATOR') === 'UNRESOLVED') {
            return ['status' => OperatorErrorCode::GapCauseUnresolved->value,
                'note' => 'gap cause undistinguished — additional data/experiment requested; generation not justified (Phase B step 22)'];
        }
        $in = (string) ($case['requiredInputType'] ?? '');
        $out = (string) ($case['requiredOutputType'] ?? '');
        $maxDepth = (int) ($case['maxDepth'] ?? 2);
        $budget = (float) ($case['budgetOps'] ?? 100.0);

        // Depth-1: exact existing operator.
        foreach ($this->catalog as $op) {
            if (in_array($in, $op->inputTypes, true) && in_array($out, $op->outputTypes, true)) {
                return ['status' => OperatorErrorCode::EquivalentCompositionFound->value,
                    'outcome' => EquivalenceSearchOutcome::EquivalentCompositionFound->value,
                    'composition' => [$op->id], 'noveltyClass' => OperatorNoveltyClass::ExistingOperator->value,
                    'note' => 'existing operator matches signature (Phase B step 16)'];
            }
        }
        // Depth >=2: BFS type-chain compositions within budget.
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
                return ['status' => OperatorErrorCode::SearchIncomplete->value,
                    'outcome' => EquivalenceSearchOutcome::NotFoundWithinBudget->value,
                    'note' => 'bounded search exhausted budget — composition impossibility NOT proven (inv. 4)'];
            }
            if (in_array($out, $node['types'], true)) {
                return ['status' => OperatorErrorCode::EquivalentCompositionFound->value,
                    'outcome' => EquivalenceSearchOutcome::EquivalentCompositionFound->value,
                    'composition' => $node['chain'], 'noveltyClass' => OperatorNoveltyClass::EquivalentComposition->value,
                    'note' => 'register as MacroCandidate, not a new primitive (Phase B step 20)'];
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
            'outcome' => EquivalenceSearchOutcome::NotFoundWithinBudget->value,
            'note' => 'absence of found composition does NOT prove novelty (inv. 5); distinguish from PROVEN_NOT_EQUIVALENT only via proof'];
    }

    /**
     * Phase C gate: unknown tokens require formal definition before execution.
     * @param string[] $usedTokens @param string[] $definedTokens
     */
    public function checkGeneratable(array $usedTokens, array $definedTokens): array
    {
        $undefined = array_diff($usedTokens, $definedTokens);
        if ($undefined !== []) {
            return ['ok' => false, 'code' => OperatorErrorCode::SemanticCommitmentUndefined->value,
                'undefinedTokens' => array_values($undefined),
                'note' => 'new token/operator only with formal definition + composition rules (step 29)'];
        }
        return ['ok' => true, 'code' => null];
    }

    /**
     * Phase F verification over preregistered tests (caller records whether
     * the SET was preregistered before testing). Test case shape:
     * {id, preconditionHolds:bool, expectedPostHold:bool, frameViolated:bool,
     *  actualSideEffects:string[], terminated:bool, outputQuality:float}
     * Benefit: candidate outputQuality vs bestCompositionQuality at equal budget.
     *
     * @param array<int,array<string,mixed>> $tests
     * @param array<string,mixed> $meta {preregistered:bool, generationTestIds:string[], benefitBaseline:float, transferOk:bool}
     * @return array{errors:array<int,string>,passed:bool,counterexamples:array<int,string>,report:array<string,mixed>}
     */
    public function verify(CandidateOperator $cand, array $tests, array $meta): array
    {
        $errors = [];
        $counterexamples = [];
        $testIds = array_map(static fn ($t) => (string) ($t['id'] ?? ''), $tests);
        // Step 60: closed test set; overlap with generation set = contamination.
        if (array_intersect($testIds, $meta['generationTestIds'] ?? []) !== []) {
            $errors[] = OperatorErrorCode::HoldoutContamination->value;
        }
        foreach ($tests as $t) {
            $id = (string) ($t['id'] ?? '?');
            if (($t['preconditionHolds'] ?? true) === true && ($t['postconditionHeld'] ?? true) === false) {
                $errors[] = OperatorErrorCode::PostconditionFailed->value;
                $counterexamples[] = $id;
            }
            if (($t['frameViolated'] ?? false) === true) {
                $errors[] = OperatorErrorCode::FrameConditionViolation->value;
                $counterexamples[] = $id;
            }
            $undeclared = array_diff($t['actualSideEffects'] ?? [], $cand->sideEffectsDeclared);
            if ($undeclared !== []) {
                $errors[] = OperatorErrorCode::UndeclaredSideEffect->value;
                $counterexamples[] = $id;
            }
            if (($t['terminated'] ?? true) === false) {
                $errors[] = OperatorErrorCode::NonTerminationOrTimeout->value;
                $counterexamples[] = $id;
            }
        }
        $errors = array_values(array_unique($errors));
        $counterexamples = array_values(array_unique($counterexamples));
        $qualities = array_map(static fn ($t) => (float) ($t['outputQuality'] ?? 0.0), $tests);
        $meanQ = $qualities === [] ? null : array_sum($qualities) / count($qualities);
        $baseline = $meta['benefitBaseline'] ?? null;
        $noGain = $baseline !== null && $meanQ !== null && $meanQ <= (float) $baseline;
        if ($noGain && !in_array(OperatorErrorCode::NoIncrementalValue->value, $errors, true)) {
            $errors[] = OperatorErrorCode::NoIncrementalValue->value;
        }
        if (($meta['transferOk'] ?? true) === false) {
            $errors[] = OperatorErrorCode::TransferFailure->value;
        }
        $passed = $errors === [] && $tests !== [];
        return [
            'errors' => $errors,
            'passed' => $passed,
            'counterexamples' => $counterexamples,
            'report' => [
                'candidateId' => $cand->candidateId,
                'origin' => $cand->origin,
                'preregistered' => $meta['preregistered'] ?? false,
                'meanOutputQuality' => $meanQ,
                'benefitBaseline' => $baseline,
                'counterexamplesBoundToContractVersion' => $cand->contract->semanticsVersion . ':' . implode(',', $counterexamples),
                'note' => 'counterexamples preserved and bound to contract version (inv. 22); LLM origin is never correctness evidence (inv. 19)',
            ],
        ];
    }

    /**
     * Phase G decision. Generator never approves itself: without external
     * approver + approval reference the outcome is GOVERNANCE_NOT_APPROVED
     * and the status stays SHADOW_ONLY. The catalog is NEVER mutated here.
     *
     * @param array<string,mixed> $verification verify() result
     * @param array<string,mixed> $gov {approverId:string,approvalRef:string,scope:?string,shadowOnly:bool}
     */
    public function decide(CandidateOperator $cand, array $verification, EquivalenceSearchOutcome $searchOutcome, array $gov): array
    {
        $novelty = $cand->noveltyClass;
        $status = OperatorFinalStatus::Unresolved;
        $reason = '';
        if (in_array(OperatorErrorCode::EquivalentCompositionFound->value, $verification['errors'] ?? [], true)
            || $novelty === OperatorNoveltyClass::EquivalentComposition || $novelty === OperatorNoveltyClass::ExistingOperator) {
            $status = $novelty === OperatorNoveltyClass::Macro ? OperatorFinalStatus::MacroOnly : OperatorFinalStatus::Equivalent;
            $reason = 'equivalent composition/operator exists — macro, not new primitive (step 72)';
        } elseif (($verification['passed'] ?? false) !== true) {
            if (in_array(OperatorErrorCode::SearchIncomplete->value, $verification['errors'] ?? [], true)) {
                $status = OperatorFinalStatus::SearchIncomplete;
            } else {
                $status = OperatorFinalStatus::Rejected;
            }
            $reason = 'contract not verified (step 74); counterexamples preserved: ' . implode(',', $verification['counterexamples'] ?? []);
        } elseif ($searchOutcome === EquivalenceSearchOutcome::NotFoundWithinBudget) {
            // Not-found within budget is not proven novelty (inv. 5): cap at shadow/unresolved.
            $status = OperatorFinalStatus::Unresolved;
            $reason = 'novelty UNRESOLVED: composition merely not found within budget (step 56)';
        } else {
            $hasApproval = (($gov['approverId'] ?? '') !== '' && ($gov['approvalRef'] ?? '') !== '');
            if (!$hasApproval) {
                $status = OperatorFinalStatus::ShadowOnly;
                $reason = OperatorErrorCode::GovernanceNotApproved->value . ': generator cannot approve own operator (step 75)';
            } elseif (($gov['scope'] ?? null) !== null) {
                $status = OperatorFinalStatus::AdmittedWithinScope;
                $reason = 'benefit confirmed only within scope=' . $gov['scope'] . ' (step 73)';
            } elseif (($gov['shadowOnly'] ?? false) === true) {
                $status = OperatorFinalStatus::ShadowOnly;
                $reason = 'admitted to shadow/read-only comparison first (steps 76-77)';
            } else {
                $status = OperatorFinalStatus::Admitted;
                $reason = 'verified + externally approved; catalog admission is a separate governance act';
            }
        }
        return [
            'candidateId' => $cand->candidateId,
            'finalStatus' => $status->value,
            'reason' => $reason,
            'noveltyClass' => $novelty->value,
            'searchOutcome' => $searchOutcome->value,
            'governance' => $gov,
            'catalogMutated' => false,
            'catalogIdsUnchanged' => $this->catalogIds(),
            'admissionProposal' => [
                'candidate' => $cand->candidateId,
                'contract' => $cand->contract->toArray(),
                'verificationErrors' => $verification['errors'] ?? [],
                'counterexamples' => $verification['counterexamples'] ?? [],
                'rollback' => 'versioned lineage + rollback record required on admission (step 78)',
            ],
            'note' => 'stop never deletes the candidate: trace, cause, contract version, counterexamples, resume condition preserved (Phase G stop rule)',
        ];
    }
}
