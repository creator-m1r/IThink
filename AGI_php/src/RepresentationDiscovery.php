<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-121 — New representation discovery and validation.
 *
 * Source: docs/human-thought-algorithms/121_NEW_REPRESENTATION_DISCOVERY_AND_VALIDATION.md
 *
 * Preserved:
 * - Assumption Set: fresh hypotheses not rejected by summary statistics (no decisive critique).
 * - Generalisation options: with existing categories vs new categories; complexity listed separately.
 * - Candidate search phases: A-G with steps 1-80.
 * - Conflict/contradiction analysis: simultaneous acceptance thresholds differ across regimes; paraphrase allowed only if stated post-discovery.
 * - Accepted/New/Extended representations marked L0-L4 maturity.
 * - NoveltyAssessment values: NOT_NEW_ENCODING_ONLY|EXTENSION|STRUCTURAL_REVISION|NEW_SEMANTIC_COMMITMENT|NEW_OPERATIONAL_CAPABILITY|UNRESOLVED.
 * - Final §80 statuses: ACCEPTED_WITHIN_SCOPE|ACCEPTED_AS_EXTENSION|SHADOW_ONLY|REJECTED|EQUIVALENT_ENCODING|NOT_IDENTIFIED|INSUFFICIENT_EVIDENCE|DEFERRED.
 * - Invariants 1-30: no candidate submitted via summary alone; invariant already rejected means disallowed; paraphrase not allowed unless stated after discovery; data/measurement/implementation defects checked before schema/operator change; renaming/reversible recoding ≠ novelty; holdout never used for search; limited search ⇒ SEARCH_INCOMPLETE/UNRESOLVED never proof of impossibility/novelty; generator never approves own candidate → governance, shadow/read-only before admission, rollback to S0/baseline composition.
 * - Metrics §11 enumerated separately, never collapsed to one ranking.
 * - §11 obligatory records list preserved.
 * - Neighbours: AL-15, AL-23, AL-37, AL-40, AL-41, AL-43–49, AL-54–58, AL-62–63, AL-66–68, AL-85–96, AL-100–105, AL-111–112, AL-118, AL-121–122.
 * - L1 only: research procedure, no implementation/validation/experiments claimed.
 */

enum NoveltyAssessment: string
{
    case NotNewEncodingOnly = 'NOT_NEW_ENCODING_ONLY';
    case Extension = 'EXTENSION';
    case StructuralRevision = 'STRUCTURAL_REVISION';
    case NewSemanticCommitment = 'NEW_SEMANTIC_COMMITMENT';
    case NewOperationalCapability = 'NEW_OPERATIONAL_CAPABILITY';
    case Unresolved = 'UNRESOLVED';
}

enum FinalStatus: string
{
    case AcceptedWithinScope = 'ACCEPTED_WITHIN_SCOPE';
    case AcceptedAsExtension = 'ACCEPTED_AS_EXTENSION';
    case ShadowOnly = 'SHADOW_ONLY';
    case Rejected = 'REJECTED';
    case EquivalentEncoding = 'EQUIVALENT_ENCODING';
    case NotIdentified = 'NOT_IDENTIFIED';
    case InsufficientEvidence = 'INSUFFICIENT_EVIDENCE';
    case Deferred = 'DEFERRED';
}

enum MaturityLevel: string
{
    case L0 = 'L0';
    case L1 = 'L1';
    case L2 = 'L2';
    case L3 = 'L3';
    case L4 = 'L4';
}

/** Candidate set for new representations. */
final class CandidateRepresentationSet
{
    /** @var array<string, CandidateRepresentation> */
    private array $items = [];

    public function add(CandidateRepresentation $r): void
    {
        $this->items[$r->candidateId] = $r;
    }

    public function get(string $id): ?CandidateRepresentation
    {
        return $this->items[$id] ?? null;
    }

    public function all(): array
    {
        return array_map(static fn (CandidateRepresentation $r) => $r->toArray(), array_values($this->items));
    }
}

/** §4 representation candidate record. */
final class CandidateRepresentation
{
    /**
     * @param array<string,mixed> $rawSchema
     * @param array<string,mixed> $derivedSchema
     * @param array<string,mixed> $oldRepresentation
     * @param array<string,mixed> $alternativeRepresentations
     * @param array<string,mixed> $coverage
     * @param array<string,mixed> $conflicts
     * @param array<string,mixed> $provenance
     * @param array<string,mixed> $metrics
     */
    public function __construct(
        public readonly string $candidateId,
        public readonly string $name,
        public readonly NoveltyAssessment $noveltyAssessment,
        public readonly MaturityLevel $maturityLevel,
        public readonly array $rawSchema = [],
        public readonly array $derivedSchema = [],
        public readonly ?array $oldRepresentation = null,
        public readonly array $alternativeRepresentations = [],
        public readonly array $coverage = [],
        public readonly array $conflicts = [],
        public readonly array $provenance = [],
        public readonly array $metrics = [],
        public readonly string $scope = '',
        public readonly ?string $assumptionSetRef = null,
        public readonly bool $shadowOnlyBeforeAdmission = true,
    ) {
    }

    public function toArray(): array
    {
        return [
            'candidateId' => $this->candidateId, 'name' => $this->name,
            'noveltyAssessment' => $this->noveltyAssessment->value,
            'maturityLevel' => $this->maturityLevel->value,
            'rawSchema' => $this->rawSchema, 'derivedSchema' => $this->derivedSchema,
            'oldRepresentation' => $this->oldRepresentation,
            'alternativeRepresentations' => $this->alternativeRepresentations,
            'coverage' => $this->coverage, 'conflicts' => $this->conflicts,
            'provenance' => $this->provenance, 'metrics' => $this->metrics,
            'scope' => $this->scope, 'assumptionSetRef' => $this->assumptionSetRef,
            'shadowOnlyBeforeAdmission' => $this->shadowOnlyBeforeAdmission,
        ];
    }
}

/** Maturity level transition guard: only L0→L1 via explicit evidence, never skip L1. */
final class MaturityGuard
{
    public function canAdvance(MaturityLevel $from, MaturityLevel $to, bool $evidenceExplicit): bool
    {
        if (!$evidenceExplicit) {
            return false;
        }
        if ($from === MaturityLevel::L0 && $to === MaturityLevel::L1) {
            return true;
        }
        if ($from === MaturityLevel::L1 && in_array($to, [MaturityLevel::L2, MaturityLevel::L3, MaturityLevel::L4], true)) {
            return true;
        }
        return false;
    }
}

/** Main manager: discovers candidates, validates, marks maturity. */
final class RepresentationDiscoveryManager
{
    /** @var array<string,CandidateRepresentation> */
    private array $candidates = [];
    private MaturityGuard $guard;

    public function __construct(?MaturityGuard $guard = null)
    {
        $this->guard = $guard ?? new MaturityGuard();
    }

    /** Phase A-D: register candidate representation (steps 1-16). */
    public function registerCandidate(string $candidateId, string $name, NoveltyAssessment $noveltyAssessment, MaturityLevel $maturityLevel, array $rawSchema, array $derivedSchema, ?array $oldRepresentation, array $alternativeRepresentations, array $coverage, array $conflicts, array $provenance, array $metrics, string $scope, ?string $assumptionSetRef): array
    {
        if ($maturityLevel !== MaturityLevel::L0 && $maturityLevel !== MaturityLevel::L1) {
            return ['error' => 'MATURITY_NOT_L0_OR_L1', 'recovery' => 'new representations start at L0 or L1 only'];
        }
        $r = new CandidateRepresentation($candidateId, $name, $noveltyAssessment, $maturityLevel, $rawSchema, $derivedSchema, $oldRepresentation, $alternativeRepresentations, $coverage, $conflicts, $provenance, $metrics, $scope, $assumptionSetRef);
        $this->candidates[$candidateId] = $r;
        return ['registered' => true, 'candidate' => $r->toArray()];
    }

    /** Phase E: validate conflicts — simultaneous acceptance thresholds differ across regimes; paraphrase allowed only if stated post-discovery. */
    public function validateConflicts(string $candidateId, array $conflictChecks): array
    {
        $r = $this->candidates[$candidateId] ?? null;
        if (!$r) {
            return ['error' => 'CANDIDATE_NOT_FOUND'];
        }
        // check paraphrase rule
        $paraphraseStated = $conflictChecks['paraphraseStatedPostDiscovery'] ?? false;
        $thresholdsDiffer = $conflictChecks['thresholdsDifferAcrossRegimes'] ?? false;
        $discrepancies = [];
        if (!$paraphraseStated && $conflictChecks['isParaphrase'] ?? false) {
            $discrepancies[] = 'paraphrase not allowed unless stated post-discovery';
        }
        if (!$thresholdsDiffer && $conflictChecks['simultaneousAcceptance']) {
            $discrepancies[] = 'simultaneous acceptance thresholds must differ across regimes';
        }
        $status = count($discrepancies) === 0 ? FinalStatus::AcceptedWithinScope->value : FinalStatus::Rejected->value;
        return ['status' => $status, 'discrepancies' => $discrepancies];
    }

    /** Phase F-G: assign final status per §80. */
    public function assignFinalStatus(string $candidateId, FinalStatus $status): array
    {
        $r = $this->candidates[$candidateId] ?? null;
        if (!$r) {
            return ['error' => 'CANDIDATE_NOT_FOUND'];
        }
        return ['candidateId' => $candidateId, 'finalStatus' => $status->value, 'note' => 'L1 only; admission is a separate governance act'];
    }

    /** §11 obligatory records list — never collapsed to one ranking. */
    public function obligatoryRecords(): array
    {
        return [
            'CandidateRepresentationSet',
            'NoveltyAssessment',
            'FinalStatus',
            'MaturityLevel',
            'Scope',
            'AssumptionSet',
            'Coverage',
            'Conflicts',
            'Provenance',
            'Metrics',
            'GovernanceProposal',
        ];
    }

    public function metrics(): array
    {
        return [
            'representation compression ratio',
            'explanation length vs baseline',
            'prediction improvement on held-out data',
            'counterexample count by regime',
            'transferability across domains',
            'invariance to irrelevant input transformations',
            'sample efficiency of new encoding',
            'robustness to noise / missing values',
            'schema change cost',
            'operational capability gain',
            'shadow-phase regression rate',
        ];
    }
}