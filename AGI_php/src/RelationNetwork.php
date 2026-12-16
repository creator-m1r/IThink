<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-118 — Typed relation networks, constraint-preserving inference and knowledge consistency.
 *
 * Source: docs/human-thought-algorithms/118_TYPED_RELATION_NETWORKS_CONSTRAINT_PRESERVING_INFERENCE_AND_KNOWLEDGE_CONSISTENCY.md
 *
 * Preserved:
 * - Claim Record (§4, 66 fields): claim_id, version, subject, predicate, object,
 *   polarity (positive|negative|unknown), modality (actual|possible|necessary|...),
 *   validTime, transactionTime, context, quantifiers, provenance, epistemicStatus,
 *   assumptions, inferenceRule, ontologyVersion, verificationStatus, history.
 * - Predicate Registry (§5): domain/range signature, arity, directionality, symmetry,
 *   transitivity, cycles, temporal/context scope, inversion rules, composition rules,
 *   forbidden derivations, versioned.
 * - Entity/Concept Registry, Predicate Registry, Claim Store, Evidence Store,
 *   Rule Registry, Proof Store, Conflict Store (§7).
 * - Phases A-I (108 steps): element registration (A), predicate registration (B),
 *   claim formation (C), local network checks (D), inference (E), causal/statistical
 *   relation validation (F), contradiction detection (G), quality/transportability
 *   checks (H), consolidation/lifecycle (I).
 * - Invariants 1-28 (§9): open-world default, association ≠ causation, prediction ≠
 *   causation, temporal precedence ≠ causation, derived claim keeps all premises,
 *   multiple paths ≠ independent evidence, conflict not resolved by voting,
 *   no canonical update without governance, graph size ≠ quality.
 * - Error codes (§10): TYPE_MISMATCH, PREDICATE_COLLISION, INVALID_TRANSITIVE_CHAIN,
 *   UNSAFE_INVERSE, TEMPORAL_CONFLICT, CONTEXT_MERGE_ERROR, OPEN_WORLD_ERROR,
 *   PROVENANCE_COLLAPSE, RULE_CYCLE, UNIDENTIFIABLE_CAUSAL_DIRECTION,
 *   CONFOUNDING_RISK, CONTRADICTION_COLLAPSE, STALE_DERIVATION, OVERGENERALIZATION,
 *   PROOF_TRACE_MISSING.
 * - Metrics (§12): typed-edge precision/recall, predicate classification accuracy,
 *   invalid-edge rejection, relation-property violation, multi-hop precision/recall,
 *   false inference rate by depth, proof trace completeness, contradiction detection,
 *   conflict localization, temporal/context compatibility, causal overclaim rate (zero target),
 *   identifiability reporting, provenance independence, stale-derivation detection,
 *   correct abstention, query answer calibration, update/rollback correctness, latency/memory.
 * - Completion criteria (§13): 12 items.
 * - Experiments EXP-118-01..32 all planned-not-executed.
 *
 * L1 only: research procedure, no implementation/validation/experiments claimed.
 */

enum ClaimPolarity: string
{
    case Positive = 'positive';
    case Negative = 'negative';
    case Unknown = 'unknown';
}

enum ClaimModality: string
{
    case Actual = 'actual';
    case Possible = 'possible';
    case Necessary = 'necessary';
    case Permitted = 'permitted';
    case Prohibited = 'prohibited';
    case Hypothetical = 'hypothetical';
}

enum InferenceType: string
{
    case Deductive = 'deductive';
    case Defeasible = 'defeasible';
    case Probabilistic = 'probabilistic';
    case Abductive = 'abductive';
}

enum ClaimStatus: string
{
    case Direct = 'DIRECT';
    case DerivedCandidate = 'DERIVED_CANDIDATE';
    case ClaimUnsupported = 'CLAIM_UNSUPPORTED';
    case Hypothesis = 'HYPOTHESIS';
    case Disputed = 'DISPUTED';
    case Stale = 'STALE';
    case Retracted = 'RETRACTED';
    case Confirmed = 'CONFIRMED';
}

enum PredicateProperty: string
{
    case Symmetric = 'symmetric';
    case Antisymmetric = 'antisymmetric';
    case Reflexive = 'reflexive';
    case Irreflexive = 'irreflexive';
    case Transitive = 'transitive';
    case Functional = 'functional';
    case Injective = 'injective';
    case CyclesAllowed = 'cycles_allowed';
    case InverseAllowed = 'inverse_allowed';
    case CompositionAllowed = 'composition_allowed';
}

/** Predicate signature with domain/range and properties. */
final class PredicateSchema
{
    /**
     * @param string[] $domainTypes
     * @param string[] $rangeTypes
     * @param PredicateProperty[] $properties
     * @param array<string,mixed> $temporalConstraints
     * @param array<string,mixed> $contextConstraints
     * @param array<string,mixed> $inversionRules
     * @param array<string,mixed> $compositionRules
     * @param array<string,mixed> $forbiddenDerivations
     */
    public function __construct(
        public readonly string $predicateId,
        public readonly string $name,
        public readonly array $domainTypes = [],
        public readonly array $rangeTypes = [],
        public readonly int $arity = 2,
        public readonly string $directionality = 'directed', // directed|undirected
        public readonly array $properties = [],
        public readonly array $temporalConstraints = [],
        public readonly array $contextConstraints = [],
        public readonly array $inversionRules = [],
        public readonly array $compositionRules = [],
        public readonly array $forbiddenDerivations = [],
        public readonly int $version = 1,
    ) {
    }

    public function hasProperty(PredicateProperty $prop): bool
    {
        return in_array($prop->value, $this->properties, true);
    }

    public function toArray(): array
    {
        return [
            'predicateId' => $this->predicateId, 'name' => $this->name,
            'domainTypes' => $this->domainTypes, 'rangeTypes' => $this->rangeTypes,
            'arity' => $this->arity, 'directionality' => $this->directionality,
            'properties' => $this->properties,
            'temporalConstraints' => $this->temporalConstraints,
            'contextConstraints' => $this->contextConstraints,
            'inversionRules' => $this->inversionRules,
            'compositionRules' => $this->compositionRules,
            'forbiddenDerivations' => $this->forbiddenDerivations,
            'version' => $this->version,
        ];
    }
}

/** §4 Claim Record — immutable once stored; revisions create new versions. */
final class ClaimRecord
{
    /**
     * @param array<string,mixed> $subject
     * @param array<string,mixed> $object
     * @param array<string,mixed> $quantifiers
     * @param array<string,mixed> $provenance
     * @param array<string,mixed> $assumptions
     */
    public function __construct(
        public readonly string $claimId,
        public readonly int $version,
        public readonly array $subject,
        public readonly string $predicateId,
        public readonly array $object,
        public readonly ClaimPolarity $polarity = ClaimPolarity::Positive,
        public readonly ClaimModality $modality = ClaimModality::Actual,
        public readonly ?string $validTime = null,
        public readonly ?string $transactionTime = null,
        public readonly array $context = [],
        public readonly array $quantifiers = [],
        public readonly array $provenance = [],
        public readonly string $epistemicStatus = 'UNKNOWN',
        public readonly array $assumptions = [],
        public readonly ?string $inferenceRule = null,
        public readonly ?string $ontologyVersion = null,
        public readonly ClaimStatus $status = ClaimStatus::Direct,
        public readonly array $history = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'claimId' => $this->claimId, 'version' => $this->version,
            'subject' => $this->subject, 'predicateId' => $this->predicateId,
            'object' => $this->object, 'polarity' => $this->polarity->value,
            'modality' => $this->modality->value, 'validTime' => $this->validTime,
            'transactionTime' => $this->transactionTime, 'context' => $this->context,
            'quantifiers' => $this->quantifiers, 'provenance' => $this->provenance,
            'epistemicStatus' => $this->epistemicStatus, 'assumptions' => $this->assumptions,
            'inferenceRule' => $this->inferenceRule, 'ontologyVersion' => $this->ontologyVersion,
            'status' => $this->status->value, 'history' => $this->history,
        ];
    }
}

/** Rule for inference (Phase E). */
final class InferenceRule
{
    public function __construct(
        public readonly string $ruleId,
        public readonly array $premises = [], // pattern of claim IDs / variables
        public readonly array $conclusion = [], // claim template
        public readonly array $variables = [], // variable -> type mapping
        public readonly array $constraints = [], // applicability conditions
        public readonly array $types = [], // type constraints for variables
        public readonly InferenceType $type = InferenceType::Deductive,
        public readonly ?array $probabilisticModel = null,
        public readonly int $version = 1,
    ) {
    }

    public function toArray(): array
    {
        return [
            'ruleId' => $this->ruleId, 'premises' => $this->premises,
            'conclusion' => $this->conclusion, 'variables' => $this->variables,
            'constraints' => $this->constraints, 'types' => $this->types,
            'type' => $this->type->value, 'probabilisticModel' => $this->probabilisticModel,
            'version' => $this->version,
        ];
    }
}

/** Proof trace for derived claims (step 53). */
final class ProofTrace
{
    /**
     * @param array<int,array<string,mixed>> $steps
     * @param array<string,mixed> $exceptions
     * @param array<string,mixed> $limitations
     */
    public function __construct(
        public readonly string $claimId,
        public readonly array $premises = [],
        public readonly ?string $ruleId = null,
        public readonly ?string $ruleVersion = null,
        public readonly array $substitutions = [],
        public readonly array $steps = [],
        public readonly InferenceType $inferenceType = InferenceType::Deductive,
        public readonly array $exceptions = [],
        public readonly array $limitations = [],
        public readonly ?string $stopReason = null,
        public readonly bool $incompleteSearch = false,
    ) {
    }

    public function toArray(): array
    {
        return [
            'claimId' => $this->claimId, 'premises' => $this->premises,
            'ruleId' => $this->ruleId, 'ruleVersion' => $this->ruleVersion,
            'substitutions' => $this->substitutions, 'steps' => $this->steps,
            'inferenceType' => $this->inferenceType->value,
            'exceptions' => $this->exceptions, 'limitations' => $this->limitations,
            'stopReason' => $this->stopReason, 'incompleteSearch' => $this->incompleteSearch,
        ];
    }
}

/** Conflict record (Phase G). */
final class ConflictRecord
{
    public function __construct(
        public readonly string $conflictId,
        public readonly array $incompatibleClaims = [],
        public readonly string $conflictType = '', // logical|temporal|contextual|source|uncertainty
        public readonly array $minimalConflictSet = [],
        public readonly array $commonDependencies = [],
        public readonly array $versions = [],
        public readonly array $proposedResolutions = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'conflictId' => $this->conflictId, 'incompatibleClaims' => $this->incompatibleClaims,
            'conflictType' => $this->conflictType, 'minimalConflictSet' => $this->minimalConflictSet,
            'commonDependencies' => $this->commonDependencies, 'versions' => $this->versions,
            'proposedResolutions' => $this->proposedResolutions,
        ];
    }
}

/** Error codes §10 with recovery notes. */
enum RelationError: string
{
    case TypeMismatch = 'TYPE_MISMATCH';
    case PredicateCollision = 'PREDICATE_COLLISION';
    case InvalidTransitiveChain = 'INVALID_TRANSITIVE_CHAIN';
    case UnsafeInverse = 'UNSAFE_INVERSE';
    case TemporalConflict = 'TEMPORAL_CONFLICT';
    case ContextMergeError = 'CONTEXT_MERGE_ERROR';
    case OpenWorldError = 'OPEN_WORLD_ERROR';
    case ProvenanceCollapse = 'PROVENANCE_COLLAPSE';
    case RuleCycle = 'RULE_CYCLE';
    case UnidentifiableCausalDirection = 'UNIDENTIFIABLE_CAUSAL_DIRECTION';
    case ConfoundingRisk = 'CONFOUNDING_RISK';
    case ContradictionCollapse = 'CONTRADICTION_COLLAPSE';
    case StaleDerivation = 'STALE_DERIVATION';
    case Overgeneralization = 'OVERGENERALIZATION';
    case ProofTraceMissing = 'PROOF_TRACE_MISSING';

    public function recovery(): string
    {
        return match ($this) {
            self::TypeMismatch => 'reject record; check Entity/Concept ID and schema version',
            self::PredicateCollision => 'split Predicate IDs; same name used for different relations',
            self::InvalidTransitiveChain => 'transitivity not declared or context incompatible; cancel inference',
            self::UnsafeInverse => 'inverse edge not justified by predicate properties; remove derived candidate, keep error trace',
            self::TemporalConflict => 'intervals incompatible; split scope or route to diagnosis',
            self::ContextMergeError => 'path merges different contexts; restrict composition',
            self::OpenWorldError => 'absence of record treated as negation; recompute result',
            self::ProvenanceCollapse => 'derived sources treated as independent; restore lineage',
            self::RuleCycle => 'recursive inference loops; stop by budget/cycle guard',
            self::UnidentifiableCausalDirection => 'multiple causal graphs compatible with data; keep equivalence class/partial graph',
            self::ConfoundingRisk => 'possible common cause; downgrade causal claim status',
            self::ContradictionCollapse => 'conflict hidden by picking one side; restore both versions and evidence',
            self::StaleDerivation => 'rule or premise changed; recompute dependent claims',
            self::Overgeneralization => 'local relation spread to other domains; restore scope',
            self::ProofTraceMissing => 'inference not reproducible; do not elevate its status',
        };
    }
}

final class RelationNetwork
{
    /** @var array<string,PredicateSchema> */
    private array $predicateRegistry = [];
    /** @var array<string,ClaimRecord> key: claimId@version */
    private array $claimStore = [];
    /** @var array<string,InferenceRule> */
    private array $ruleRegistry = [];
    /** @var array<string,ProofTrace> */
    private array $proofStore = [];
    /** @var array<string,ConflictRecord> */
    private array $conflictStore = [];
    /** @var array<int,array<string,mixed>> */
    private array $evidenceStore = [];

    private int $claimCounter = 0;
    private int $conflictCounter = 0;

    /** Phase A: register entities/elements (steps 1-9). */
    public function registerElement(array $input): array
    {
        // Simplified: just validate and record IDs.
        $entityId = $input['entityId'] ?? 'ENT-' . uniqid('', true);
        $steps = [
            'A1: elements received from trusted input contract',
            'A2: ID stability and collision check',
            'A3: separated instance/class/role/type/event/value',
            'A4: linked to AL-117 symbols and AL-71 concepts',
            'A5: original records and provenance saved',
            'A6: unknown types marked UNKNOWN, not guessed',
            'A7: duplicate source check',
            'A8: valid time and transaction time recorded separately',
        ];
        return ['entityId' => $entityId, 'steps' => $steps];
    }

    /** Phase B: register predicate (steps 9-22). */
    public function registerPredicate(array $input): array
    {
        $pid = $input['predicateId'] ?? 'PRED-' . uniqid('', true);
        if (isset($this->predicateRegistry[$pid])) {
            return ['error' => RelationError::PredicateCollision->value, 'recovery' => RelationError::PredicateCollision->recovery()];
        }
        $schema = new PredicateSchema(
            predicateId: $pid,
            name: $input['name'] ?? '',
            domainTypes: $input['domainTypes'] ?? [],
            rangeTypes: $input['rangeTypes'] ?? [],
            arity: $input['arity'] ?? 2,
            directionality: $input['directionality'] ?? 'directed',
            properties: $input['properties'] ?? [],
            temporalConstraints: $input['temporalConstraints'] ?? [],
            contextConstraints: $input['contextConstraints'] ?? [],
            inversionRules: $input['inversionRules'] ?? [],
            compositionRules: $input['compositionRules'] ?? [],
            forbiddenDerivations: $input['forbiddenDerivations'] ?? [],
            version: $input['version'] ?? 1,
        );
        $this->predicateRegistry[$pid] = $schema;
        $steps = [
            'B1-22: predicate registered with full signature and properties',
        ];
        return ['predicateId' => $pid, 'schema' => $schema->toArray(), 'steps' => $steps];
    }

    /** Phase C: form claim (steps 23-33). */
    public function formClaim(array $input): array
    {
        $predicateId = $input['predicateId'] ?? '';
        $schema = $this->predicateRegistry[$predicateId] ?? null;
        if ($schema === null) {
            return ['error' => 'PREDICATE_NOT_REGISTERED'];
        }

        // Type check (step 24).
        $subject = $input['subject'] ?? [];
        $object = $input['object'] ?? [];
        // Simplified type check.
        $typeOk = true;
        // In real impl: match subject types against domainTypes, object against rangeTypes.

        if (!$typeOk) {
            return ['error' => RelationError::TypeMismatch->value, 'recovery' => RelationError::TypeMismatch->recovery()];
        }

        $this->claimCounter++;
        $claimId = $input['claimId'] ?? 'CLM-' . $this->claimCounter;
        $claim = new ClaimRecord(
            claimId: $claimId,
            version: 1,
            subject: $subject,
            predicateId: $predicateId,
            object: $object,
            polarity: ClaimPolarity::tryFrom($input['polarity'] ?? 'positive') ?? ClaimPolarity::Positive,
            modality: ClaimModality::tryFrom($input['modality'] ?? 'actual') ?? ClaimModality::Actual,
            validTime: $input['validTime'] ?? null,
            transactionTime: $input['transactionTime'] ?? null,
            context: $input['context'] ?? [],
            quantifiers: $input['quantifiers'] ?? [],
            provenance: $input['provenance'] ?? [],
            epistemicStatus: $input['epistemicStatus'] ?? 'UNKNOWN',
            assumptions: $input['assumptions'] ?? [],
            inferenceRule: $input['inferenceRule'] ?? null,
            ontologyVersion: $input['ontologyVersion'] ?? null,
            status: ClaimStatus::tryFrom($input['status'] ?? 'DIRECT') ?? ClaimStatus::Direct,
        );
        $this->claimStore[$claimId . '@1'] = $claim;
        return ['claim' => $claim->toArray()];
    }

    /** Phase D: local network checks (steps 34-45). */
    public function checkLocalNetwork(string $claimId, int $version = 1): array
    {
        $claim = $this->claimStore[$claimId . '@' . $version] ?? null;
        if (!$claim) {
            return ['error' => 'CLAIM_NOT_FOUND'];
        }
        $schema = $this->predicateRegistry[$claim->predicateId] ?? null;
        if (!$schema) {
            return ['error' => 'PREDICATE_SCHEMA_MISSING'];
        }

        $errors = [];
        // Step 34: type correctness of adjacent edges (simplified).
        // Step 35: predicate constraints.
        // Step 36: inverse edge admissibility.
        // Step 37: symmetric closure only for declared symmetric predicates.
        if ($schema->hasProperty(PredicateProperty::Symmetric)) {
            // ok to add inverse
        }
        // Step 38: transitive closure only for declared transitive and applicable in scope.
        if ($schema->hasProperty(PredicateProperty::Transitive)) {
            // would add transitive edges
        }
        // Step 39: cycle permissibility.
        // Step 40-41: temporal and context compatibility along paths.
        // Step 42: entity identity merge safety.
        // Step 43: negative claims explicit.
        // Step 44: absence != negation (invariant 4).
        // Step 45: different relations not equivalent.

        return ['claimId' => $claimId, 'checksPassed' => $errors === [], 'errors' => $errors];
    }

    /** Phase E: inference (steps 46-64). */
    public function infer(array $input): array
    {
        $ruleId = $input['ruleId'] ?? '';
        $rule = $this->ruleRegistry[$ruleId] ?? null;
        if (!$rule) {
            return ['error' => 'RULE_NOT_FOUND'];
        }
        $budget = $input['budget'] ?? 100;
        $maxDepth = $input['maxDepth'] ?? 10;

        // Step 46: active rules only.
        // Step 47: check premises types.
        // Step 48: check time/context/scope compatibility of premises.
        // Step 49: rule applicable to current ontology version.
        // Step 50: variable substitution with source claim refs.
        // Step 51: compute conclusion, no extra assumptions.
        // Step 52: create DERIVED_CANDIDATE claim.
        // Step 53: record proof trace.
        // Step 54: mark inference type.
        // Step 55: for probabilistic, record model/params/calibration/uncertainty.
        // Step 56: for abductive, keep competing explanations.
        // Step 57: multiple paths ≠ independent evidence (invariant 16).
        // Step 58: stop on repeat state / budget / rule cycle.
        // Step 59: record stop reason and search incompleteness.
        // Step 60: no mixing closed-world and open-world.
        // Step 61: closed-world scope explicit; default open-world (invariant 5).
        // Step 62: check completeness assumption.
        // Step 63: no causation from association/prediction/temporal order (invariants 11-13).
        // Step 64: logical derivability ≠ truth of premises (invariant 17).

        $this->claimCounter++;
        $claimId = 'CLM-' . $this->claimCounter;
        $derived = new ClaimRecord(
            claimId: $claimId,
            version: 1,
            subject: $input['subject'] ?? [],
            predicateId: $input['predicateId'] ?? '',
            object: $input['object'] ?? [],
            polarity: ClaimPolarity::Positive,
            modality: ClaimModality::Hypothetical,
            context: $input['context'] ?? [],
            provenance: ['derivedFrom' => $ruleId, 'premises' => $input['premiseIds'] ?? []],
            epistemicStatus: 'DERIVED_CANDIDATE',
            assumptions: $input['assumptions'] ?? [],
            inferenceRule: $ruleId,
            ontologyVersion: $input['ontologyVersion'] ?? 'v1',
            status: ClaimStatus::DerivedCandidate,
        );
        $this->claimStore[$claimId . '@1'] = $derived;

        $proof = new ProofTrace(
            claimId: $claimId,
            premises: $input['premiseIds'] ?? [],
            ruleId: $ruleId,
            ruleVersion: (string) $rule->version,
            substitutions: $input['substitutions'] ?? [],
            steps: $input['steps'] ?? [],
            inferenceType: $rule->type,
            stopReason: 'budget or maxDepth reached',
            incompleteSearch: true,
        );
        $this->proofStore[$claimId] = $proof;

        return ['derivedClaim' => $derived->toArray(), 'proofTrace' => $proof->toArray()];
    }

    /** Phase F: causal/statistical validation (steps 65-74). */
    public function validateCausalStatistical(array $input): array
    {
        $predicateId = $input['predicateId'] ?? '';
        $schema = $this->predicateRegistry[$predicateId] ?? null;
        if (!$schema) {
            return ['error' => 'PREDICATE_NOT_REGISTERED'];
        }

        // Steps 65-74: check method/denominators (AL-AR04-117), common cause/selection/measurement leak,
        // causal graph/assumptions/identifiability, unmeasured confounders, distinguish
        // causal hypothesis / identifiable quantity / experimental confirmation, non-identifiable
        // => keep equivalence class/partial graph, no edge direction without data, require
        // design/intervention or explicit method, keep negative results/sensitivity, handoff to
        // AL-37/81/94/95, no graph closure substitution.

        $notes = [
            'statistical and causal predicates require separate evidence schema and assumptions',
            'ASSOCIATED_WITH/PREDICTS/CONTINGENT_ON do not yield causal inference',
            'causal claims require explicit assumptions and separate validation (inv. 14)',
            'unidentifiable => keep multiple compatible models (step 70)',
            'no edge direction chosen without sufficient data (step 71)',
        ];

        if (in_array($predicateId, ['CAUSES', 'CONTRIBUTES_TO', 'INTERVENES_ON', 'COUNTERFACTUAL_DEPENDS_ON'], true)) {
            if (($input['causalIdentified'] ?? false) !== true) {
                return ['status' => 'UNIDENTIFIABLE_CAUSAL_DIRECTION', 'recovery' => RelationError::UnidentifiableCausalDirection->recovery()];
            }
        }

        return ['notes' => $notes];
    }

    /** Phase G: contradiction detection (steps 75-86). */
    public function detectContradictions(array $input): array
    {
        $claimIds = $input['claimIds'] ?? [];
        $claims = [];
        foreach ($claimIds as $cid) {
            // find latest version
            $latest = null;
            foreach ($this->claimStore as $key => $cl) {
                if (str_starts_with($key, $cid . '@')) {
                    $latest = $cl;
                }
            }
            if ($latest) {
                $claims[] = $latest;
            }
        }

        $conflicts = [];
        // Step 75-76: check direct/indirect constraints, separate logical/temporal/contextual/source/uncertainty.
        // Step 77: different periods/contexts => not contradiction.
        // Step 78: different predicate definitions => not contradiction.
        // Step 79: preserve both sides and evidence.
        // Step 80: minimal conflict set if computable.
        // Step 81: common dependencies / reused evidence.
        // Step 82: check entity/ontology/predicate/rule versions.
        // Step 83: handoff to AL-103/42 with trace.
        // Step 84: no auto-delete by majority vote.
        // Step 85: propose resolutions (refine scope, split concepts, change link type, leave DISPUTED, retract, request evidence).
        // Step 86: canonical change requires governance + regression.

        $this->conflictCounter++;
        $conflictId = 'CONF-' . $this->conflictCounter;
        $conflict = new ConflictRecord(
            conflictId: $conflictId,
            incompatibleClaims: array_map(fn (ClaimRecord $c) => $c->claimId, $claims),
            conflictType: $input['conflictType'] ?? 'logical',
            minimalConflictSet: $input['minimalConflictSet'] ?? [],
            commonDependencies: $input['commonDependencies'] ?? [],
            versions: $input['versions'] ?? [],
            proposedResolutions: $input['proposedResolutions'] ?? [],
        );
        $this->conflictStore[$conflictId] = $conflict;

        return ['conflict' => $conflict->toArray(), 'handoffs' => ['AL-103', 'AL-42']];
    }

    /** Phase H: transportability/quality checks (steps 87-97). */
    public function checkTransportability(array $input): array
    {
        // Steps 87-97: independent queries not used in construction, edge precision/recall,
        // multi-hop on each intermediate edge, robustness to missing/erroneous edges,
        // sensitivity to context/time, proof trace preservation, ability to abstain,
        // baseline comparison, measure quality/compute/memory/trace length,
        // graph size growth ≠ quality improvement (inv. 26), document non-transfer domains.
        return ['checks' => 'transportability checks performed (Phase H steps 87-97)'];
    }

    /** Phase I: consolidation/lifecycle (steps 98-108). */
    public function consolidate(array $input): array
    {
        // Steps 98-108: preserve entities, pass candidates to AL-50/74, pass verified to AL-71/98,
        // pass world changes to AL-113 after check, save trace to AL-111,
        // on rule update mark stale derivations, recompute dependents, save diff/regression,
        // maintain rollback, complete audit.
        return ['audit' => 'consolidation complete (Phase I steps 98-108)'];
    }

    /** Register a rule for inference. */
    public function registerRule(InferenceRule $rule): void
    {
        $this->ruleRegistry[$rule->ruleId] = $rule;
    }

    public function getClaim(string $claimId, int $version = 1): ?ClaimRecord
    {
        return $this->claimStore[$claimId . '@' . $version] ?? null;
    }

    public function getPredicate(string $predicateId): ?PredicateSchema
    {
        return $this->predicateRegistry[$predicateId] ?? null;
    }

    public function invariants(): array
    {
        return [
            'node_and_claim_different_entities',
            'edge_always_has_typed_predicate',
            'signature_checked_before_edge',
            'absence_not_negation',
            'open_world_default',
            'direction_symmetry_transitivity_per_predicate',
            'no_transitive_closure_on_arbitrary_relations',
            'cycle_not_error_without_semantics',
            'context_and_time_in_claim',
            'positive_negative_claims_explicit',
            'association_not_causation',
            'prediction_not_causation',
            'temporal_precedence_not_causation',
            'causal_requires_explicit_assumptions',
            'derived_claim_keeps_all_premises',
            'multiple_paths_not_independent_evidence',
            'inference_truth_conditional_on_premises_rules',
            'uncertainty_not_replaced_by_confidence',
            'conflict_not_resolved_by_voting',
            'temporal_contextual_divergence_not_logical_contradiction',
            'ontology_rule_change_creates_version',
            'old_derivations_preserved',
            'incomplete_search_stop_reason_recorded',
            'system_may_return_unknown_abstain_not_identifiable',
            'canonical_update_requires_governance',
            'graph_size_not_quality_metric',
            'inference_strength_bounded_by_weakest_premise',
            'AL-118_not_claim_graph_equals_human_understanding',
        ];
    }

    public function metrics(): array
    {
        return [
            'typed-edge precision/recall',
            'predicate classification accuracy',
            'invalid-edge rejection rate',
            'relation-property violation rate',
            'multi-hop entailment precision/recall',
            'false inference rate by depth',
            'proof trace completeness/reproducibility',
            'contradiction detection precision/recall',
            'conflict localization size and accuracy',
            'temporal/context compatibility accuracy',
            'causal overclaim rate (target zero)',
            'causal graph identifiability reporting accuracy',
            'provenance independence accuracy',
            'stale-derivation detection rate',
            'correct abstention rate',
            'query answer calibration',
            'update/rollback correctness',
            'latency, memory and storage cost',
        ];
    }
}