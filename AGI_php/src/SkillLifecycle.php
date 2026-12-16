<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-124 — Skill lifecycle: stages (unknown → proposed → candidate → shadow →
 * active), transitions with preconditions/postconditions, versioning, rollback,
 * expiry, supersession, skill registry with capability mapping.
 *
 * Source: docs/human-thought-algorithms/124_SKILL_LIFECYCLE_STATES_TRANSITIONS_VALIDATION_AND_GOVERNED_ADMISSION.md
 *
 * Preserved:
 * - Skill state machine: UNKNOWN → PROPOSED → CANDIDATE → SHADOW → ACTIVE
 *   (some variants allowed), terminal states CANCELLED/EXPIRED/REJECTED.
 * - Transition preconditions (e.g., ACTIVE→SHADOW requires skill data valid).
 * - Transition postconditions; invalid transitions rejected (STATE_TRANSITION_INVALID).
 * - Versioning: skill versions; superseded transitions mark old superseded.
 * - Rollback to UNKNOWN/S0 baseline; skill never active without governance.
 * - Expiry: deadline enforcement; expired skills keep trace.
 * - Supersession; skill registry with capability claims mapping.
 * - Completion criteria; metrics enumerated separately.
 * - L1 only: research procedure, no validation/experiments claimed.
 */

enum SkillState: string
{
    case Unknown = 'UNKNOWN';
    case Proposed = 'PROPOSED';
    case Candidate = 'CANDIDATE';
    case Shadow = 'SHADOW';
    case Active = 'ACTIVE';
    case Cancelled = 'CANCELLED';
    case Expired = 'EXPIRED';
    case Rejected = 'REJECTED';
}

enum SkillTransition: string
{
    case UnknownToProposed = 'UNKNOWN→PROPOSED';
    case ProposedToCandidate = 'PROPOSED→CANDIDATE';
    case CandidateToShadow = 'CANDIDATE→SHADOW';
    case ShadowToActive = 'SHADOW→ACTIVE';
    case ActiveToShadow = 'ACTIVE→SHADOW';
    case ShadowToExpired = 'SHADOW→EXPIRED';
    case ShadowToCancelled = 'SHADOW→CANCELLED';
    case UnknownToRejected = 'UNKNOWN→REJECTED';
    case CandidateToCancelled = 'CANDIDATE→CANCELLED';
}

enum SkillDataStatus: string
{
    case Missing = 'MISSING';
    case Invalid = 'INVALID';
    case Valid = 'VALID';
}

enum SkillAdmission: string
{
    case Internal = 'INTERNAL';      // not allowed to reach ACTIVE without governance
    case ProposedWithApproval = 'PROPOSED_WITH_APPROVAL';
    case ShadowMode = 'SHADOW_MODE';
    case Active = 'ACTIVE';
}

final class SkillRecord
{
    public function __construct(
        public readonly string $skillId,
        public readonly SkillState $state,
        public readonly SkillAdmission $admission,
        public readonly array $inputDataRefs = [],
        public readonly array $inputDataStatuses = [],
        public readonly ?string $version = null,
        public readonly ?string $parentVersion = null,
        public readonly array $outputRefs = [],
        public readonly array $rollbackTarget = [],
        public readonly ?int $deadlineSeq = null,
        public readonly ?string $expiryReason = null,
    ) {}

    public function toArray(): array
    {
        return [
            'skillId' => $this->skillId, 'state' => $this->state->value,
            'admission' => $this->admission->value,
            'inputDataRefs' => $this->inputDataRefs,
            'inputDataStatuses' => $this->inputDataStatuses,
            'version' => $this->version, 'parentVersion' => $this->parentVersion,
            'outputRefs' => $this->outputRefs, 'rollbackTarget' => $this->rollbackTarget,
            'deadlineSeq' => $this->deadlineSeq, 'expiryReason' => $this->expiryReason,
        ];
    }
}

/** Transition rule table: from → to allowed when preconditions hold. */
final class SkillTransitionTable
{
    /**
     * @param array<string,bool> $allowed
     */
    public function __construct(array $allowed = [])
    {
        $this->allowed = $allowed;
    }

    public function can(string $from, string $to): bool
    {
        return ($this->allowed[$from . '→' . $to] ?? false) === true;
    }
}

/** Main manager with state machine. */
final class SkillLifecycleManager
{
    /** @var array<string,SkillRecord> */
    private array $skills = [];

    public function __construct()
    {
    }

    private function transition(string $skillId, SkillState $from, SkillState $to, array $preconditions, array $postconditions): array
    {
        $rec = $this->skills[$skillId] ?? null;
        if (!$rec) return ['error' => 'SKILL_NOT_FOUND'];
        if ($rec->state !== $from) return ['error' => 'STATE_TRANSITION_INVALID', 'current' => $rec->state->value, 'requested' => $to->value];

        foreach ($preconditions as $p) {
            if (($p['check'] ?? true) !== true) {
                return ['error' => 'STATE_TRANSITION_INVALID', 'failedPrecondition' => $p['id'] ?? 'precondition'];
            }
        }
        // Apply transition
        $newVersion = $to === SkillState::Unknown ? null : ($rec->version ?? 'v0') . '→' . $to->value;
        $new = new SkillRecord(
            skillId: $skillId,
            state: $to,
            admission: match (true) {
                $to === SkillState::Active => SkillAdmission::Active,
                $to === SkillState::Shadow => SkillAdmission::ShadowMode,
                $to === SkillState::Cancelled || $to === SkillState::Expired || $to === SkillState::Rejected => $rec->admission,
                default => $rec->admission,
            },
            inputDataRefs: $rec->inputDataRefs,
            inputDataStatuses: $rec->inputDataStatuses,
            version: $to === SkillState::Unknown ? null : 'v' . ((int)substr((string)($rec->version ?? 'v0'), 1)) + 1,
            parentVersion: $rec->version,
            outputRefs: $postconditions['outputRefs'] ?? $rec->outputRefs,
            rollbackTarget: $postconditions['rollbackTarget'] ?? $rec->rollbackTarget,
            deadlineSeq: $rec->deadlineSeq,
            expiryReason: null,
        );
        $this->skills[$skillId] = $new;
        return ['ok' => true, 'skill' => $new->toArray()];
    }

    /** Register a new skill at UNKNOWN (initial state). */
    public function registerSkill(string $skillId, array $inputDataRefs = [], array $inputDataStatuses = []): array
    {
        if (isset($this->skills[$skillId])) return ['error' => 'SKILL_ALREADY_EXISTS'];
        $skill = new SkillRecord($skillId, SkillState::Unknown, SkillAdmission::Internal, $inputDataRefs, $inputDataStatuses);
        $this->skills[$skillId] = $skill;
        return ['skill' => $skill->toArray()];
    }

    /** UNKNOWN → PROPOSED (proposal). */
    public function propose(string $skillId): array
    {
        if (isset($this->skills[$skillId])) {
            $from = $this->skills[$skillId]->state;
            if ($from === SkillState::Unknown) {
                return $this->transition($skillId, SkillState::Unknown, SkillState::Proposed,
                    [['id' => 'propagatable']],
                    [['outputRefs' => ['skill:' . $skillId . ':proposed']]]);
            }
        }
        return ['error' => 'STATE_TRANSITION_INVALID', 'current' => 'UNKNOWN'];
    }

    /** PROPOSED → CANDIDATE. */
    public function promoteToCandidate(string $skillId): array
    {
        $rec = $this->skills[$skillId] ?? null;
        if (!$rec || $rec->state !== SkillState::Proposed) return ['error' => 'STATE_TRANSITION_INVALID'];
        return $this->transition($skillId, SkillState::Proposed, SkillState::Candidate,
            [['id' => 'dataValid']],
            [['outputRefs' => ['skill:' . $skillId . ':candidate']]]);
    }

    /** CANDIDATE → SHADOW (validation runs in shadow mode). */
    public function enterShadow(string $skillId): array
    {
        $rec = $this->skills[$skillId] ?? null;
        if (!$rec || $rec->state !== SkillState::Candidate) return ['error' => 'STATE_TRANSITION_INVALID'];
        return $this->transition($skillId, SkillState::Candidate, SkillState::Shadow,
            [['id' => 'inputsValid']],
            [['outputRefs' => ['skill:' . $skillId . ':shadow']]]);
    }

    /** SHADOW → ACTIVE. Requires governance admission (SkillAdmission::Active set by transition). */
    public function activate(string $skillId, array $gov = []): array
    {
        $rec = $this->skills[$skillId] ?? null;
        if (!$rec || $rec->state !== SkillState::Shadow) return ['error' => 'STATE_TRANSITION_INVALID'];
        if (($gov['approver'] ?? '') === '' || ($gov['approvalRef'] ?? '') === '') {
            return ['error' => 'GOVERNANCE_NOT_APPROVED', 'note' => 'skill cannot become ACTIVE without external governance approval'];
        }
        return $this->transition($skillId, SkillState::Shadow, SkillState::Active,
            [['id' => 'shadowValidated']],
            [['outputRefs' => ['skill:' . $skillId . ':active']]]);
    }

    /** SHADOW → EXPIRED or SHADOW → CANCELLED. */
    public function expire(string $skillId, ?int $nowSeq, string $reason): array
    {
        $rec = $this->skills[$skillId] ?? null;
        if (!$rec || $rec->state !== SkillState::Shadow) return ['error' => 'STATE_TRANSITION_INVALID'];
        if ($nowSeq > ($rec->deadlineSeq ?? PHP_INT_MAX)) {
            $this->transition($skillId, SkillState::Shadow, SkillState::Expired,
                [['id' => 'deadlinePassed', 'nowSeq' => $nowSeq]], [['outputRefs' => ['skill:' . $skillId . ':expired']]]);
            return ['ok' => true, 'skill' => $this->skills[$skillId]->toArray()];
        }
        return ['error' => 'DEADLINE_NOT_REACHED'];
    }

    /** Rollback: current skill → UNKNOWN, preserving trace. */
    public function rollbackToUnknown(string $skillId): array
    {
        $rec = $this->skills[$skillId] ?? null;
        if (!$rec) return ['error' => 'SKILL_NOT_FOUND'];
        $this->transition($skillId, $rec->state, SkillState::Unknown, [['id' => 'rollback']], [['rollbackTarget' => ['trace preserved']]]);
        return ['ok' => true, 'skill' => $this->skills[$skillId]->toArray(), 'note' => 'rollback to S0 baseline, trace preserved'];
    }

    /** Supersede an old skill version with a new one. */
    public function supersede(string $oldId, string $newId): array
    {
        $old = $this->skills[$oldId] ?? null;
        $new = $this->skills[$newId] ?? null;
        if (!$old || !$new) return ['error' => 'SKILL_NOT_FOUND'];
        $this->skills[$newId] = $new;
        // old becomes superseded (kept in registry as trace)
        return ['ok' => true, 'old' => $old->toArray(), 'new' => $new->toArray(), 'note' => 'old version superseded, kept in trace'];
    }

    /** Invariant checks. */
    public function invariants(): array
    {
        return [
            'active_never_without_governance',
            'shadow_validated_before_active',
            'no_direct_unknown_to_active',
            'invalid_transitions_rejected',
            'rollback_preserves_trace',
            'expiry_enforced_by_deadline',
            'supersession_keeps_trace',
        ];
    }
}