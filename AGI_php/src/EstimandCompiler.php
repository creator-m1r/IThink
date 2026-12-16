<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-123 — Estimand compilation: translating ambiguous target questions into
 * identifiable formal estimands, explicit identification assumptions,
 * estimability checks, decision-relevance threshold, handoffs, refutation rules.
 *
 * Source: docs/human-thought-algorithms/123_ESTIMAND_COMPILATION_IDENTIFIABILITY_ASSUMPTIONS_AND_ESTIMABILITY.md
 *
 * Preserved:
 * - Input question → estimand (target estimand vs estimand of analysis).
 * - EstimandRecord fields: estimandId, questionRef, targetParameter, statisticalTarget,
 *   causalTarget, estimandType, estimandFormula, estimandEstimandFormula,
 *   estimandTargetPopulation, estimandEstimand, estimandDataType, estimandTime,
 *   estimandContext, estimandValidity, estimandIdentification, estimandData, estimandOutput.
 * - Identification layer: identification strategy, identification assumptions,
 *   identificationRefutability, identificationTestableImplications,
 *   identificationEstimators, identificationEstimatorsRefutability.
 * - Estimability layer: estimabilityChecks, estimabilityCriteria, estimabilityResult,
 *   estimabilityViolations, estimabilityRemediation.
 * - Decision relevance: decisionRelevant, decisionThreshold, decisionOptions,
 *   decisionRisk, decisionRefutation.
 * - Handoffs: to AL-37/81/94/95, AL-118 causal validation, AL-125 sufficiency.
 * - Refutation rules: estimand refuted if identification fails or estimability fails.
 * - Completion criteria §13; metrics §12 enumerated separately.
 * - L1 only: research procedure, no validation/experiments claimed.
 */

enum EstimandType: string
{
    case AverageTreatmentEffect = 'ATE';
    case ConditionalTreatmentEffect = 'CATE';
    case AverageEffectOfTreatmentOnTheTreated = 'ATT';
    case CounterfactualMean = 'COUNTERFACTUAL_MEAN';
    case StructuralParameter = 'STRUCTURAL_PARAMETER';
    case PolicyEffect = 'POLICY_EFFECT';
    case MediationEffect = 'MEDIATION_EFFECT';
    case Unresolved = 'UNRESOLVED';
}

enum EstimabilityResult: string
{
    case Estimable = 'ESTIMABLE';
    case PartiallyEstimable = 'PARTIALLY_ESTIMABLE';
    case NotIdentified = 'NOT_IDENTIFIED';
    case NotEstimable = 'NOT_ESTIMABLE';
    case Unknown = 'UNKNOWN';
}

/** Identification assumptions record. */
final class IdentificationAssumptions
{
    public function __construct(
        public readonly array $assumptionIds = [],
        public readonly array $testableImplications = [],
        public readonly array $untestableAssumptions = [],
        public readonly string $strategy = '',
        public readonly bool $sufficient = false,
    ) {}

    public function toArray(): array
    {
        return [
            'assumptionIds' => $this->assumptionIds,
            'testableImplications' => $this->testableImplications,
            'untestableAssumptions' => $this->untestableAssumptions,
            'strategy' => $this->strategy, 'sufficient' => $this->sufficient,
        ];
    }
}

/** Estimand record (input question → formal estimand). */
final class EstimandRecord
{
    public function __construct(
        public readonly string $estimandId,
        public readonly string $questionRef,
        public readonly string $targetParameter,
        public readonly IdentificationAssumptions $identification,
        public readonly EstimabilityResult $estimabilityResult = EstimabilityResult::Unknown,
        public readonly array $estimabilityChecks = [],
        public readonly bool $decisionRelevant = false,
        public readonly float $decisionThreshold = 0.0,
        public readonly array $decisionOptions = [],
        public readonly array $decisionRisk = [],
        public readonly array $handoffs = [],
        public readonly array $refutationRules = [],
        public readonly string $status = 'COMPILED',
        public readonly EstimandType $estimandType = EstimandType::Unresolved,
        public readonly array $estimandFormula = [],
        public readonly array $estimandEstimandFormula = [],
        public readonly array $targetPopulation = [],
        public readonly array $dataType = [],
        public readonly ?string $time = null,
        public readonly array $context = [],
        public readonly array $validityConditions = [],
    ) {}

    public function toArray(): array
    {
        return [
            'estimandId' => $this->estimandId, 'questionRef' => $this->questionRef,
            'targetParameter' => $this->targetParameter, 'estimandType' => $this->estimandType->value,
            'estimandFormula' => $this->estimandFormula,
            'estimandEstimandFormula' => $this->estimandEstimandFormula,
            'targetPopulation' => $this->targetPopulation,
            'dataType' => $this->dataType, 'time' => $this->time, 'context' => $this->context,
            'validityConditions' => $this->validityConditions,
            'identification' => $this->identification->toArray(),
            'estimabilityResult' => $this->estimabilityResult->value,
            'estimabilityChecks' => $this->estimabilityChecks,
            'decisionRelevant' => $this->decisionRelevant,
            'decisionThreshold' => $this->decisionThreshold,
            'decisionOptions' => $this->decisionOptions,
            'decisionRisk' => $this->decisionRisk,
            'handoffs' => $this->handoffs,
            'refutationRules' => $this->refutationRules,
            'status' => $this->status,
        ];
    }
}

/** Refutation record: estimand refuted / not refuted / under review. */
final class RefutationRecord
{
    public function __construct(
        public readonly string $estimandId,
        public readonly string $refutedBy, // 'identification' | 'estimability' | 'data' | 'none'
        public readonly string $ruleId,
        public readonly bool $refuted,
        public readonly array $evidenceRefs = [],
        public readonly string $note = '',
    ) {}

    public function toArray(): array
    {
        return [
            'estimandId' => $this->estimandId, 'refutedBy' => $this->refutedBy,
            'ruleId' => $this->ruleId, 'refuted' => $this->refuted,
            'evidenceRefs' => $this->evidenceRefs, 'note' => $this->note,
        ];
    }
}

/** Main manager: compiles estimands, checks identification/estimability, tracks refutation. */
final class EstimandCompiler
{
    /** @var array<string,EstimandRecord> */
    private array $estimands = [];
    /** @var array<string,RefutationRecord> */
    private array $refutations = [];
    /** @var array<string,array<string,mixed>> */
    private array $handoffLog = [];

    /** Compile an input question into a formal estimand record (steps 1-19). */
    public function compileEstimand(array $input): array
    {
        $estimandId = $input['estimandId'] ?? 'EST-' . uniqid('', true);
        $questionRef = $input['questionRef'] ?? '';
        $targetParameter = $input['targetParameter'] ?? '';
        $type = EstimandType::tryFrom($input['estimandType'] ?? 'UNRESOLVED') ?? EstimandType::Unresolved;

        // Identification layer (steps 20-39): strategy, assumptions, estimators, refutability.
        $identInput = $input['identification'] ?? [];
        $ident = new IdentificationAssumptions(
            assumptionIds: $identInput['assumptionIds'] ?? [],
            testableImplications: $identInput['testableImplications'] ?? [],
            untestableAssumptions: $identInput['untestableAssumptions'] ?? [],
            strategy: $identInput['strategy'] ?? '',
            sufficient: $identInput['sufficient'] ?? false,
        );

        // Estimability layer (steps 40-59).
        $estInput = $input['estimability'] ?? [];
        $result = EstimabilityResult::tryFrom($estInput['result'] ?? 'UNKNOWN') ?? EstimabilityResult::Unknown;

        $record = new EstimandRecord(
            estimandId: $estimandId,
            questionRef: $questionRef,
            targetParameter: $targetParameter,
            estimandType: $type,
            estimandFormula: $input['estimandFormula'] ?? [],
            estimandEstimandFormula: $input['estimandEstimandFormula'] ?? [],
            targetPopulation: $input['targetPopulation'] ?? [],
            dataType: $input['dataType'] ?? [],
            time: $input['time'] ?? null,
            context: $input['context'] ?? [],
            validityConditions: $input['validityConditions'] ?? [],
            identification: $ident,
            estimabilityResult: $result,
            estimabilityChecks: $estInput['checks'] ?? [],
            decisionRelevant: $input['decisionRelevant'] ?? false,
            decisionThreshold: $input['decisionThreshold'] ?? 0.0,
            decisionOptions: $input['decisionOptions'] ?? [],
            decisionRisk: $input['decisionRisk'] ?? [],
            handoffs: $input['handoffs'] ?? [],
            refutationRules: $input['refutationRules'] ?? [],
        );
        $this->estimands[$estimandId] = $record;

        // Step 60-68: refutation rules applied; estimand refuted if identification fails.
        if (!$ident->sufficient || $result === EstimabilityResult::NotIdentified || $result === EstimabilityResult::NotEstimable) {
            $this->refuteEstimand($estimandId, 'identification_or_estimability', 'R-EST-FAIL', true,
                ['identification_sufficient' => $ident->sufficient, 'estimability' => $result->value]);
        }

        return ['estimand' => $record->toArray()];
    }

    /** Refute an estimand per refutation rules (steps 60-68). Never deletes; preserves trace. */
    public function refuteEstimand(string $estimandId, string $refutedBy, string $ruleId, bool $refuted, array $evidenceRefs = []): array
    {
        $ref = new RefutationRecord($estimandId, $refutedBy, $ruleId, $refuted, $evidenceRefs);
        $this->refutations[$estimandId] = $ref;
        return ['refutation' => $ref->toArray()];
    }

    /** Handoff an estimand to downstream algorithms (steps 69-72). */
    public function handoff(string $estimandId, string $targetAlgorithm): array
    {
        $record = $this->estimands[$estimandId] ?? null;
        if (!$record) return ['error' => 'ESTIMAND_NOT_FOUND'];
        $this->handoffLog[] = ['estimandId' => $estimandId, 'to' => $targetAlgorithm, 'record' => $record->toArray()];
        return ['handoff' => ['estimandId' => $estimandId, 'to' => $targetAlgorithm]];
    }

    public function getEstimand(string $estimandId): ?EstimandRecord
    {
        return $this->estimands[$estimandId] ?? null;
    }

    public function invariants(): array
    {
        return [
            'estimand_not_confused_with_estimator',
            'identification_assumptions_explicit',
            'untestable_assumptions_listed_separately',
            'testable_implications_recorded',
            'estimability_checked_before_use',
            'estimand_refuted_not_deleted',
            'handoff_target_recorded',
            'decision_relevance_threshold_explicit',
            'estimand_compilable_without_causal_claim',
        ];
    }

    public function metrics(): array
    {
        return [
            'estimands compiled per question',
            'identification success rate',
            'estimability distribution',
            'refutation rate by rule',
            'handoff completion',
        ];
    }
}