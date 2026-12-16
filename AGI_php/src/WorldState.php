<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-108 — Persistent world-state model and continuous state forecasting
 * (+ governance gate per AL-88/129 phase F separation of powers).
 *
 * Source: docs/human-thought-algorithms/108_PERSISTENT_WORLD_STATE_MODEL_AND_CONTINUOUS_STATE_FORECASTING.md
 *
 * Preserved:
 * - WSR fields §4.1: version/parent, scope, valid/recorded time, entities,
 *   attributes (value/unit/range/source status), relations, processes,
 *   constraints, latent candidates (hypothesis-marked), unknowns with reasons,
 *   evidence refs, uncertainty profile, assumptions, applicability scope,
 *   stale conditions, validation level, conflicts, open questions.
 * - Knowledge statuses §4.2 (11 values) — not a confidence ladder, never
 *   auto-replaced; missing value carries UNKNOWN status, never a default
 *   number that looks observed (§4.1 closing note).
 * - TM vs OM separation §4.3: transition model output is not outcome proof.
 *   (TM/OM live in TransitionPredictor AL-128; here forecast records from
 *   AL-85 ledger are attached per version via references.)
 * - Steps 19–21: model update is a CANDIDATE; shadow comparison produces a
 *   version decision by the governance owner; publication (step 22) only
 *   after admission. Active version unchanged while CANDIDATE/PENDING.
 * - Governance statuses (129 §54): ADMITTED|RESTRICTED|SHADOW_ONLY|REJECTED|
 *   RETEST|REQUEST_EVIDENCE|UNKNOWN — decision requires an external approver
 *   and approval reference; a candidate never admits itself (00BC F-08).
 */
enum KnowledgeStatus: string
{
    case Observed = 'OBSERVED';
    case Measured = 'MEASURED';
    case Derived = 'DERIVED';
    case Inferred = 'INFERRED';
    case Hypothesis = 'HYPOTHESIS';
    case Predicted = 'PREDICTED';
    case Recalled = 'RECALLED';
    case Conflicted = 'CONFLICTED';
    case Unknown = 'UNKNOWN';
    case NotApplicable = 'NOT_APPLICABLE';
    case Stale = 'STALE';
}

enum GovernanceDecision: string
{
    case Admitted = 'ADMITTED';
    case Restricted = 'RESTRICTED';
    case ShadowOnly = 'SHADOW_ONLY';
    case Rejected = 'REJECTED';
    case Retest = 'RETEST';
    case RequestEvidence = 'REQUEST_EVIDENCE';
    case Unknown = 'UNKNOWN';
}

final class StateAttribute
{
    public function __construct(
        public readonly string $name,
        public readonly mixed $value,           // null => must pair with UNKNOWN (never faked)
        public readonly KnowledgeStatus $status,
        public readonly ?string $unit = null,
        public readonly ?array $range = null,
        public readonly string $source = '',
        public readonly string $staleCondition = '',
    ) {
        if ($value === null && $status !== KnowledgeStatus::Unknown && $status !== KnowledgeStatus::NotApplicable) {
            throw new \InvalidArgumentException("attribute '$name': null value requires UNKNOWN/NOT_APPLICABLE status (§4.1)");
        }
    }

    public function toArray(): array
    {
        return ['name' => $this->name, 'value' => $this->value, 'status' => $this->status->value,
            'unit' => $this->unit, 'range' => $this->range, 'source' => $this->source, 'staleCondition' => $this->staleCondition];
    }
}

/** World State Record (§4.1). Immutable once published; updates are new versions. */
final class WorldStateRecord
{
    /** @param StateAttribute[] $attributes @param array<int,array<string,mixed>> $relations */
    public function __construct(
        public readonly string $worldModelId,
        public readonly int $stateVersion,
        public readonly ?int $parentVersion,
        public readonly string $scope,
        public readonly string $validTime,
        public readonly string $recordedTime,
        public readonly array $entities = [],
        public readonly array $attributes = [],
        public readonly array $relations = [],
        public readonly array $processes = [],
        public readonly array $constraints = [],
        public readonly array $latentCandidates = [], // hypotheses only, marked as such
        public readonly array $unknowns = [],         // [{field,reason}]
        public readonly array $evidenceRefs = [],
        public readonly array $uncertaintyProfile = [],
        public readonly array $modelAssumptions = [],
        public readonly string $applicabilityScope = '',
        public readonly array $staleConditions = [],
        public readonly string $validationLevel = 'SPECIFIED',
        public readonly array $conflicts = [],
        public readonly array $openQuestions = [],
    ) {
    }

    public function attribute(string $name): ?StateAttribute
    {
        foreach ($this->attributes as $a) {
            if ($a->name === $name) {
                return $a;
            }
        }
        return null;
    }

    /** Step 20 shadow comparison: name-level diff between two versions. */
    public function diffAgainst(WorldStateRecord $other): array
    {
        $mine = [];
        foreach ($this->attributes as $a) {
            $mine[$a->name] = $a;
        }
        $theirs = [];
        foreach ($other->attributes as $a) {
            $theirs[$a->name] = $a;
        }
        $changed = [];
        foreach ($mine as $name => $a) {
            if (!isset($theirs[$name]) || $theirs[$name]->value !== $a->value || $theirs[$name]->status !== $a->status) {
                $changed[] = $name;
            }
        }
        foreach (array_keys($theirs) as $name) {
            if (!isset($mine[$name])) {
                $changed[] = $name;
            }
        }
        return ['fromVersion' => $other->stateVersion, 'toVersion' => $this->stateVersion, 'changedAttributes' => array_values(array_unique($changed))];
    }

    public function toArray(): array
    {
        return [
            'worldModelId' => $this->worldModelId,
            'stateVersion' => $this->stateVersion,
            'parentVersion' => $this->parentVersion,
            'scope' => $this->scope,
            'validTime' => $this->validTime,
            'recordedTime' => $this->recordedTime,
            'entities' => $this->entities,
            'attributes' => array_map(static fn (StateAttribute $a) => $a->toArray(), $this->attributes),
            'relations' => $this->relations,
            'processes' => $this->processes,
            'constraints' => $this->constraints,
            'latentCandidates' => $this->latentCandidates,
            'unknowns' => $this->unknowns,
            'evidenceRefs' => $this->evidenceRefs,
            'uncertaintyProfile' => $this->uncertaintyProfile,
            'modelAssumptions' => $this->modelAssumptions,
            'applicabilityScope' => $this->applicabilityScope,
            'staleConditions' => $this->staleConditions,
            'validationLevel' => $this->validationLevel,
            'conflicts' => $this->conflicts,
            'openQuestions' => $this->openQuestions,
        ];
    }
}

/**
 * External governance owner (129 phase F / 00BC F-08): admission, restriction,
 * shadow mode, rejection and rollback live HERE — never inside AL-129 or the
 * candidate proposer. Without approver + approval reference the decision
 * remains UNKNOWN/PENDING and the active model is unchanged.
 */
final class GovernanceGate
{
    /** @var array<int,array<string,mixed>> decision history (old versions/decisions preserved, 129 inv.36) */
    private array $history = [];

    public function decide(
        string $subjectId,
        GovernanceDecision $decision,
        string $approverId = '',
        string $approvalRef = '',
        string $reason = '',
        ?string $restrictedScope = null,
    ): array {
        $effective = $decision;
        if ($decision === GovernanceDecision::Admitted || $decision === GovernanceDecision::Restricted) {
            if ($approverId === '' || $approvalRef === '') {
                // Candidate must not admit itself: no external approval => no admission.
                $effective = GovernanceDecision::Unknown;
                $reason = trim($reason . ' [WITHHELD: external approver/approvalRef missing; active model unchanged]');
            }
        }
        $record = [
            'subject' => $subjectId,
            'decision' => $effective->value,
            'requestedDecision' => $decision->value,
            'approver' => $approverId,
            'approvalRef' => $approvalRef,
            'reason' => $reason,
            'restrictedScope' => $restrictedScope,
        ];
        $this->history[] = $record;
        return $record;
    }

    public function history(): array
    {
        return $this->history;
    }
}

/**
 * Versioned world-state store. Publication gate (steps 19–22): a candidate
 * record becomes active only with an ADMITTED/RESTRICTED governance decision
 * from GovernanceGate; PENDING/REJECTED/SHADOW_ONLY keep the active version.
 */
final class WorldStateStore
{
    private ?WorldStateRecord $active = null;
    /** @var WorldStateRecord[] */
    private array $versions = [];
    /** @var array<int,array<string,mixed>> */
    private array $candidateLog = [];

    public function __construct(private readonly GovernanceGate $gate)
    {
    }

    public function bootstrap(WorldStateRecord $initial): void
    {
        $this->active = $initial;
        $this->versions[] = $initial;
    }

    public function active(): ?WorldStateRecord
    {
        return $this->active;
    }

    /**
     * Steps 19–21. $decisionRecord is a GovernanceGate::decide() result.
     * Returns publication outcome; active model changes ONLY on ADMITTED/RESTRICTED.
     */
    public function proposeAndPublish(WorldStateRecord $candidate, array $decisionRecord): array
    {
        $decision = $decisionRecord['decision'] ?? GovernanceDecision::Unknown->value;
        $shadow = $this->active !== null ? $candidate->diffAgainst($this->active) : ['changedAttributes' => []];
        $entry = [
            'candidateVersion' => $candidate->stateVersion,
            'governanceDecision' => $decision,
            'shadowDiff' => $shadow,
            'published' => false,
        ];
        if ($decision === GovernanceDecision::Admitted->value || $decision === GovernanceDecision::Restricted->value) {
            $this->active = $candidate;
            $this->versions[] = $candidate;
            $entry['published'] = true;
            $entry['activeVersion'] = $candidate->stateVersion;
        } else {
            $entry['activeVersion'] = $this->active?->stateVersion;
            $entry['note'] = 'active model unchanged (candidate kept in history for audit/rollback)';
            $this->candidateLog[] = $candidate; // SHADOW_ONLY/PENDING candidates preserved, not deleted
        }
        $this->candidateLog[] = $entry;
        return $entry;
    }

    /** Candidates retained for audit (including rejected/shadow). */
    public function proposals(): array
    {
        return $this->candidateLog;
    }

    public function version(int $v): ?WorldStateRecord
    {
        foreach ($this->versions as $ver) {
            if ($ver->stateVersion === $v) {
                return $ver;
            }
        }
        return null;
    }
}
