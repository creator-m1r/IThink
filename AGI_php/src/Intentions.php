<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-114 — Persistent intention and temporal activity control.
 *
 * Source: docs/human-thought-algorithms/114_PERSISTENT_INTENTION_AND_TEMPORAL_ACTIVITY_CONTROL.md
 *
 * Preserved:
 * - Intention Record fields (20): owner identity, origin, provenance, goal +
 *   completion criteria, Action/Trigger Contracts, trigger type, time fields
 *   with clock source, retention/expiration, priority VECTOR (components
 *   never collapsed, inv. 20), capabilities + Authority Envelope, Resource
 *   Envelope + monitoring cost, Resume Point, risk/reversibility/safety,
 *   reminder endpoints + confirmed reliability, last/next review, reasons,
 *   execution trace links (AL-62/111/113), version lineage.
 * - Trigger types (5) with separate wake-condition vs action-permission
 *   condition (Phase B); trigger fired != relevance checked != authorized
 *   != executed != goal achieved (inv. 2-6) — gates are separate methods.
 * - Phases A-I: DRAFT stays DRAFT when action undefined; duplicates LINKED
 *   not deleted; ARMED only after validation (authority/capability/resource
 *   gates); intentions stored separately from Workspace focus; trigger
 *   detection dedupes by event, discriminates competing intentions (first
 *   match never auto-chosen); READY_FOR_REVIEW, never straight to EXECUTING;
 *   execution via executor module with idempotency key, dispatch/ack/fact
 *   separate; EXECUTING only on confirmed start; Resume Point only from
 *   confirmed state; COMPLETED only on completion-criteria evidence;
 *   cancellation propagates, never auto-stops physical action; version
 *   conflicts resolved by governance (not last timestamp); audit measures
 *   coverage, false triggers, misses, monitoring load, intention debt.
 * - Source defines NO explicit transition matrix (validity checked per gate
 *   in phases F-H): the map below encodes exactly those phase gates;
 *   invalid transitions are rejected AND journal a diagnostic event.
 * - Errors §10 (12 named conditions) as recovery notes on results.
 */
enum IntentionState: string
{
    case Draft = 'DRAFT';
    case Validated = 'VALIDATED';
    case Active = 'ACTIVE';
    case Armed = 'ARMED';
    case Triggered = 'TRIGGERED';
    case ReadyForReview = 'READY_FOR_REVIEW';
    case Executing = 'EXECUTING';
    case Waiting = 'WAITING';
    case Suspended = 'SUSPENDED';
    case Resumable = 'RESUMABLE';
    case Completed = 'COMPLETED';
    case Cancelled = 'CANCELLED';
    case Expired = 'EXPIRED';
    case Superseded = 'SUPERSEDED';
    case Blocked = 'BLOCKED';
    case Unknown = 'UNKNOWN';
}

enum TriggerType: string
{
    case EventBased = 'EVENT_BASED';
    case TimeBased = 'TIME_BASED';
    case ConditionBased = 'CONDITION_BASED';
    case ResponseBased = 'RESPONSE_BASED';
    case Compound = 'COMPOUND';
}

enum MonitoringMode: string
{
    case ActiveMonitoring = 'ACTIVE_MONITORING';
    case RareCheck = 'RARE_CHECK';
    case ExternalSignal = 'EXTERNAL_SIGNAL';
    case CalendarWakeup = 'CALENDAR_WAKEUP';
    case ManualRequest = 'MANUAL_REQUEST';
}

final class IntentionRecord
{
    /** Phase-gate transition map (source: no explicit matrix; gates F-H encoded). */
    public const TRANSITIONS = [
        'DRAFT' => ['VALIDATED', 'CANCELLED', 'EXPIRED', 'SUPERSEDED'],
        'VALIDATED' => ['ACTIVE', 'SUSPENDED', 'BLOCKED', 'CANCELLED', 'EXPIRED', 'SUPERSEDED'],
        'ACTIVE' => ['ARMED', 'SUSPENDED', 'BLOCKED', 'CANCELLED', 'EXPIRED', 'SUPERSEDED'],
        'ARMED' => ['TRIGGERED', 'ACTIVE', 'SUSPENDED', 'BLOCKED', 'CANCELLED', 'EXPIRED', 'SUPERSEDED', 'UNKNOWN'],
        'TRIGGERED' => ['READY_FOR_REVIEW', 'BLOCKED', 'UNKNOWN', 'SUSPENDED', 'CANCELLED', 'EXPIRED'],
        'READY_FOR_REVIEW' => ['EXECUTING', 'BLOCKED', 'SUSPENDED', 'UNKNOWN', 'CANCELLED', 'EXPIRED', 'SUPERSEDED'],
        'EXECUTING' => ['WAITING', 'COMPLETED', 'BLOCKED', 'SUSPENDED', 'RESUMABLE', 'UNKNOWN'],
        'WAITING' => ['EXECUTING', 'RESUMABLE', 'BLOCKED', 'SUSPENDED', 'COMPLETED', 'CANCELLED', 'UNKNOWN'],
        'SUSPENDED' => ['RESUMABLE', 'ACTIVE', 'BLOCKED', 'CANCELLED', 'EXPIRED', 'SUPERSEDED', 'UNKNOWN'],
        'RESUMABLE' => ['READY_FOR_REVIEW', 'TRIGGERED', 'EXECUTING', 'WAITING', 'BLOCKED', 'UNKNOWN'],
        'BLOCKED' => ['READY_FOR_REVIEW', 'RESUMABLE', 'UNKNOWN', 'CANCELLED', 'EXPIRED'],
        'UNKNOWN' => ['READY_FOR_REVIEW', 'BLOCKED', 'CANCELLED', 'EXPIRED', 'SUPERSEDED'],
        'COMPLETED' => [],
        'CANCELLED' => [],
        'EXPIRED' => [],
        'SUPERSEDED' => [],
    ];

    private IntentionState $state = IntentionState::Draft;
    /** @var array<int,array<string,mixed>> */
    private array $journal = [];

    /**
     * @param array<string,mixed> $priorityVector importance/urgency/deadline/risk/delayCost/dependency/reversibility/confidence (verbatim components)
     * @param array<string,mixed> $triggerContract type-specific params, logic AND/OR/NOT, wake vs permission conditions, negative ignore conditions
     * @param array<string,mixed> $actionContract action, constraints, completion criteria refs
     * @param string[] $dependsOn
     */
    public function __construct(
        public readonly string $intentionId,
        public readonly int $version,
        public readonly string $ownerId,
        public readonly string $origin, // USER|OPERATOR|POLICY|PLANNER|INTERNAL_INFERENCE
        public readonly string $goal,
        public readonly array $completionCriteria = [],
        public readonly bool $actionDefined = true,
        public readonly ?array $triggerContract = null,
        public readonly ?TriggerType $triggerType = null,
        public readonly ?int $earliestStartSeq = null,
        public readonly ?int $dueSeq = null,
        public readonly ?int $deadlineSeq = null,
        public readonly string $clockSource = 'UNKNOWN', // inv. 11: checked where time matters
        public readonly ?int $retentionUntilSeq = null,
        public readonly string $expirationPolicy = '',
        public readonly array $priorityVector = [],
        public readonly array $dependsOn = [],
        public readonly array $requiredCapabilities = [],
        public readonly string $authorityEnvelopeRef = '',
        public readonly string $resourceEnvelopeRef = '',
        public readonly float $monitoringCost = 0.0,
        public readonly ?string $resumePointRef = null,
        public readonly string $risk = 'UNKNOWN',
        public readonly string $reversibility = 'UNKNOWN',
        public readonly string $safetyClass = 'UNKNOWN',
        public readonly array $reminderEndpoints = [], // [{endpoint,confirmedReliable}]
        public readonly string $provenance = '',
        public readonly ?string $supersedes = null,
        public readonly array $linkedDuplicates = [],
    ) {
    }

    public function state(): IntentionState
    {
        return $this->state;
    }

    public function journal(): array
    {
        return $this->journal;
    }

    /** Invalid transition: rejected + diagnostic event (source Phase F-H rule). */
    public function transitionTo(IntentionState $next, string $reason = ''): void
    {
        $allowed = self::TRANSITIONS[$this->state->value] ?? [];
        if (!in_array($next->value, $allowed, true)) {
            $this->journal[] = ['type' => 'INVALID_TRANSITION_DIAGNOSTIC', 'from' => $this->state->value, 'to' => $next->value, 'reason' => $reason];
            throw new \DomainException("invalid intention transition {$this->state->value} → {$next->value} for '{$this->intentionId}'");
        }
        $from = $this->state->value;
        $this->state = $next;
        $this->journal[] = ['type' => 'TRANSITION', 'from' => $from, 'to' => $next->value, 'reason' => $reason];
    }

    public function toArray(): array
    {
        return [
            'intention_id' => $this->intentionId, 'version' => $this->version, 'owner' => $this->ownerId,
            'origin' => $this->origin, 'goal' => $this->goal, 'completionCriteria' => $this->completionCriteria,
            'actionDefined' => $this->actionDefined, 'state' => $this->state->value,
            'triggerType' => $this->triggerType?->value, 'triggerContract' => $this->triggerContract,
            'earliestStartSeq' => $this->earliestStartSeq, 'dueSeq' => $this->dueSeq, 'deadlineSeq' => $this->deadlineSeq,
            'clockSource' => $this->clockSource, 'retentionUntilSeq' => $this->retentionUntilSeq, 'expirationPolicy' => $this->expirationPolicy,
            'priorityVector' => $this->priorityVector, 'dependsOn' => $this->dependsOn,
            'requiredCapabilities' => $this->requiredCapabilities, 'authorityEnvelope' => $this->authorityEnvelopeRef,
            'resourceEnvelope' => $this->resourceEnvelopeRef, 'monitoringCost' => $this->monitoringCost,
            'resumePoint' => $this->resumePointRef, 'risk' => $this->risk, 'reversibility' => $this->reversibility,
            'safetyClass' => $this->safetyClass, 'reminderEndpoints' => $this->reminderEndpoints,
            'provenance' => $this->provenance, 'supersedes' => $this->supersedes, 'linkedDuplicates' => $this->linkedDuplicates,
            'journal' => $this->journal,
        ];
    }
}

final class IntentionController
{
    /** @var array<string,IntentionRecord> key: id@version */
    private array $records = [];
    /** @var array<string,bool> processed trigger event ids (dedup, Phase E) */
    private array $processedEvents = [];
    /** @var array<int,array<string,mixed>> */
    private array $stats = ['falseTriggers' => 0, 'missedTriggers' => 0, 'coverageGaps' => 0];

    private function key(IntentionRecord $r): string
    {
        return $r->intentionId . '@v' . $r->version;
    }

    /**
     * Phase A: duplicate detected => LINKED (record kept, never deleted).
     * Undefined action stays DRAFT (validation refused until defined).
     */
    public function register(IntentionRecord $r): array
    {
        $links = [];
        foreach ($this->records as $existing) {
            if ($existing->intentionId === $r->intentionId && $existing->version !== $r->version) {
                $links[] = $this->key($existing);
            } elseif ($existing->goal === $r->goal && $existing->triggerType === $r->triggerType && $existing->intentionId !== $r->intentionId) {
                $links[] = $this->key($existing);
            }
        }
        $this->records[$this->key($r)] = $r;
        return ['registered' => $this->key($r), 'state' => $r->state()->value, 'linkedDuplicates' => $links,
            'note' => $links !== [] ? 'duplicates linked, not deleted (Phase A)' : null];
    }

    public function get(string $id, int $version = 1): ?IntentionRecord
    {
        return $this->records[$id . '@v' . $version] ?? null;
    }

    /**
     * Phase C gates: higher-obligation conflict, Authority Envelope,
     * capability (AL-112 refs), resource envelope + monitoring cost.
     * $checks keys (bool): conflictsWithHigherObligation, authorityOk,
     * capabilitiesOk, resourcesOk. Failure => stays DRAFT with reasons.
     */
    public function validate(IntentionRecord $r, array $checks, MonitoringMode $mode, bool $cheapMechanismAvailable = false): array
    {
        $reasons = [];
        if (!$r->actionDefined) {
            $reasons[] = 'action undefined — stays DRAFT (Phase A)';
        }
        if ($r->triggerContract === null || $r->triggerType === null) {
            $reasons[] = 'Trigger Contract missing (Phase B)';
        }
        if (($checks['conflictsWithHigherObligation'] ?? false) === true) {
            $reasons[] = 'contradicts higher obligation/prohibition';
        }
        if (($checks['authorityOk'] ?? true) === false || $r->authorityEnvelopeRef === '') {
            $reasons[] = 'Authority Envelope gate failed/missing';
        }
        if (($checks['capabilitiesOk'] ?? true) === false) {
            $reasons[] = 'required capability unavailable (AL-112)';
        }
        if (($checks['resourcesOk'] ?? true) === false) {
            $reasons[] = 'Resource Envelope insufficient';
        }
        if ($reasons !== []) {
            return ['validated' => false, 'state' => $r->state()->value, 'reasons' => $reasons];
        }
        $r->transitionTo(IntentionState::Validated, 'Phase C gates passed');
        $r->transitionTo(IntentionState::Active, 'monitoring mode=' . $mode->value);
        // Expensive monitoring without a cheap mechanism => SUSPENDED/BLOCKED path (Phase C), record kept.
        if ($r->monitoringCost > 0 && !$cheapMechanismAvailable && $mode === MonitoringMode::ActiveMonitoring) {
            return ['validated' => true, 'state' => $r->state()->value, 'mode' => $mode->value,
                'note' => 'monitoring cost > 0 with active polling and no cheap mechanism: choose cheaper mode or SUSPEND/BLOCK before ARMED'];
        }
        return ['validated' => true, 'state' => $r->state()->value, 'mode' => $mode->value, 'revisitNextReview' => 'Phase D periodicity by next_review'];
    }

    /** ARMED only from ACTIVE after validation (Phase C). */
    public function arm(IntentionRecord $r): void
    {
        $r->transitionTo(IntentionState::Armed, 'wakeup signals registered');
    }

    /**
     * Phase E: match trigger event against Trigger Contracts.
     * Competing intentions are ALL kept as candidates; the first match is
     * never auto-chosen. Unique match -> TRIGGERED -> READY_FOR_REVIEW
     * (explicitly NOT EXECUTING). Duplicate event delivery is deduped.
     *
     * @param array{eventId:string,type:string,source:string,objectRef:string,context:string,contractVersion:int,fresh:bool,qualityOk:bool,temporalOrderOk:bool} $event
     * @return array<string,mixed>
     */
    public function onTriggerEvent(array $event): array
    {
        $eid = (string) ($event['eventId'] ?? '');
        if ($eid !== '' && isset($this->processedEvents[$eid])) {
            return ['status' => 'DUPLICATE_EVENT_IGNORED', 'eventId' => $eid, 'note' => 'already processed trigger event; no second firing (Phase E)'];
        }
        if ($eid !== '') {
            $this->processedEvents[$eid] = true;
        }
        if (!(($event['fresh'] ?? false) && ($event['qualityOk'] ?? false))) {
            $this->stats['coverageGaps']++;
            return ['status' => 'SIGNAL_REJECTED_STALE_OR_LOW_QUALITY', 'eventId' => $eid,
                'note' => 'coverage gap recorded; absence under incomplete coverage proves nothing (Phase D/E, inv. 7)'];
        }

        $candidates = [];
        foreach ($this->records as $r) {
            if ($r->state() !== IntentionState::Armed && $r->state() !== IntentionState::Active) {
                continue;
            }
            $tc = $r->triggerContract ?? [];
            $match = ($tc['eventType'] ?? null) === ($event['type'] ?? null)
                && (!isset($tc['source']) || $tc['source'] === ($event['source'] ?? null))
                && (!isset($tc['objectRef']) || $tc['objectRef'] === ($event['objectRef'] ?? null))
                && (!isset($tc['context']) || $tc['context'] === ($event['context'] ?? null));
            if ($match) {
                $candidates[] = $r;
            }
        }
        if ($candidates === []) {
            return ['status' => 'NO_MATCH', 'eventId' => $eid];
        }
        foreach ($candidates as $r) {
            $r->transitionTo(IntentionState::Triggered, 'trigger event ' . $eid);
        }
        if (count($candidates) > 1) {
            return ['status' => 'MULTIPLE_CANDIDATES', 'eventId' => $eid,
                'candidates' => array_map(static fn (IntentionRecord $r) => $r->intentionId, $candidates),
                'note' => 'all candidates kept TRIGGERED; discriminating observation requested; first match NOT auto-chosen (Phase E)'];
        }
        $r = $candidates[0];
        $r->transitionTo(IntentionState::ReadyForReview, 'unique trigger match; relevance review required before execution (Phase E/F)');
        return ['status' => 'READY_FOR_REVIEW', 'eventId' => $eid, 'intention' => $r->intentionId,
            'note' => 'trigger != permission (inv. 2,3); Phase F gates still required'];
    }

    /**
     * Phase F relevance/permission gates. Returns gate result; on lost
     * relevance the intention is closed with reason (record preserved);
     * on insufficient data BLOCKED/UNKNOWN. Passing gates only REQUEST
     * executor authorization — this method never executes anything.
     *
     * @param array<string,bool> $gates goalStillValid, alreadyDoneElsewhere, actionContractFresh,
     *   capabilityOk, authorityOk, safetyOk, resourcesOk, deadlineOk, dataSufficient
     * @param ?string $lostRelevanceClosure CANCELLED|EXPIRED|SUPERSEDED|SUSPENDED when goal invalidated
     */
    public function review(IntentionRecord $r, array $gates, ?string $lostRelevanceClosure = null, string $reason = ''): array
    {
        $failed = [];
        foreach (['capabilityOk', 'authorityOk', 'safetyOk', 'resourcesOk', 'deadlineOk'] as $g) {
            if (($gates[$g] ?? true) === false) {
                $failed[] = $g;
            }
        }
        if (($gates['alreadyDoneElsewhere'] ?? false) === true || ($gates['goalStillValid'] ?? true) === false) {
            $target = IntentionState::tryFrom($lostRelevanceClosure ?? 'CANCELLED') ?? IntentionState::Cancelled;
            if (in_array($target->value, IntentionRecord::TRANSITIONS[$r->state()->value] ?? [], true)) {
                $r->transitionTo($target, $reason !== '' ? $reason : 'relevance lost at Phase F review');
            }
            return ['review' => 'RELEVANCE_LOST', 'state' => $r->state()->value, 'reason' => $reason];
        }
        if (($gates['dataSufficient'] ?? true) === false) {
            $r->transitionTo(IntentionState::Blocked, 'insufficient data at review (Phase F)');
            return ['review' => 'BLOCKED_INSUFFICIENT_DATA', 'state' => $r->state()->value];
        }
        if ($failed !== []) {
            return ['review' => 'GATES_FAILED', 'failed' => $failed, 'state' => $r->state()->value,
                'note' => 'trigger presence != permission; fresh authority/safety check required (inv. 15)'];
        }
        return ['review' => 'PASSED', 'state' => $r->state()->value,
            'executionAuthorizationRequest' => ['intention' => $r->intentionId, 'note' => 'request to executor conduit only; AL-114 does not execute from intention memory (Phase G)']];
    }

    /**
     * Phase G: execution record via executor. EXECUTING only on confirmed
     * start; WAITING with correlation id on async; COMPLETED only with
     * outcome evidence meeting completion criteria. Irreversible action
     * with unknown status is NEVER auto-repeated (inv. 16).
     *
     * @param array{dispatch:string,ack:string,execution:string,idempotencyKey:string,correlationId:?string,deadlineSeq:?int,doneComponents:string[],remainingComponents:string[],confirmedStateRef:?string,outcomeEvidenceMeetsCriteria:bool} $exec
     */
    public function recordExecution(IntentionRecord $r, array $exec): array
    {
        if (($exec['execution'] ?? 'UNKNOWN') === 'UNKNOWN' && $r->reversibility === 'IRREVERSIBLE') {
            return ['recorded' => false, 'code' => 'IRREVERSIBLE_UNKNOWN_STATUS_NO_REPEAT',
                'note' => 'status must be checked before any repeat (inv. 16); lost response => request status, do not repeat'];
        }
        if (($exec['execution'] ?? '') === 'EXECUTED' || ($exec['execution'] ?? '') === 'STARTED_CONFIRMED') {
            $r->transitionTo(IntentionState::Executing, 'confirmed execution start; idempotencyKey=' . ($exec['idempotencyKey'] ?? '?'));
        } elseif (($exec['execution'] ?? '') === 'ASYNC_PENDING') {
            if ($r->state() === IntentionState::ReadyForReview) {
                $r->transitionTo(IntentionState::Executing, 'dispatch confirmed, awaiting async result');
            }
            $r->transitionTo(IntentionState::Waiting, 'correlationId=' . ($exec['correlationId'] ?? '?') . ' deadline=' . ($exec['deadlineSeq'] ?? '?'));
            return ['recorded' => true, 'state' => $r->state()->value, 'correlationId' => $exec['correlationId'] ?? null,
                'resumePointConfirmedOnly' => $exec['confirmedStateRef'] ?? null,
                'note' => 'Resume Point built only from confirmed state, never desired state (Phase G)'];
        }
        if (($exec['outcomeEvidenceMeetsCriteria'] ?? false) === true) {
            $r->transitionTo(IntentionState::Completed, 'completion criteria evidence received (AL-62/113)');
            return ['recorded' => true, 'state' => $r->state()->value];
        }
        return ['recorded' => true, 'state' => $r->state()->value,
            'doneComponents' => $exec['doneComponents'] ?? [], 'remainingComponents' => $exec['remainingComponents'] ?? [],
            'note' => 'partial result preserved; missing outcome evidence never closes as COMPLETED (inv. 8)'];
    }

    /** Phase H suspension with checkpoint + resume condition. */
    public function suspend(IntentionRecord $r, string $reason, string $resumeCondition): array
    {
        $r->transitionTo(IntentionState::Suspended, $reason . ' | resume: ' . $resumeCondition);
        return ['state' => $r->state()->value, 'reason' => $reason, 'resumeCondition' => $resumeCondition,
            'note' => 'checkpoint must come from confirmed state at resume (Phase G/H, inv. 17)'];
    }

    /**
     * Phase H cancellation: authorized source required; if execution has
     * started, cancellation is a separate stop request — it does NOT mean
     * physical action stopped. Propagates to all registered schedulers.
     */
    public function cancel(IntentionRecord $r, string $authorizedSource, string $reason, bool $alreadyExecuting = false): array
    {
        if ($authorizedSource === '') {
            return ['cancelled' => false, 'reason' => 'authorized source required (Phase H)'];
        }
        if ($alreadyExecuting || $r->state() === IntentionState::Executing || $r->state() === IntentionState::Waiting) {
            return ['cancelled' => false, 'state' => $r->state()->value,
                'stopRequest' => 'separate safe-stop command via executor conduit required; cancellation != physical stop (Phase H)'];
        }
        $r->transitionTo(IntentionState::Cancelled, $reason . ' by ' . $authorizedSource);
        return ['cancelled' => true, 'state' => $r->state()->value, 'propagateTo' => 'all schedulers/devices holding this version',
            'note' => 'future auto-firing of this version forbidden; history preserved (inv. 18)'];
    }

    /** Phase H expiry by retention/deadline; supersession keeps old version SUPERSEDED. */
    public function expireIfDue(IntentionRecord $r, int $nowSeq): ?array
    {
        $due = ($r->retentionUntilSeq !== null && $nowSeq > $r->retentionUntilSeq)
            || ($r->deadlineSeq !== null && $nowSeq > $r->deadlineSeq && $r->state() !== IntentionState::Active && $r->state() !== IntentionState::Armed);
        if (!$due) {
            return null;
        }
        if (!in_array(IntentionState::Expired->value, IntentionRecord::TRANSITIONS[$r->state()->value] ?? [], true)) {
            return ['expired' => false, 'state' => $r->state()->value, 'note' => 'expiry transition not valid from current state'];
        }
        $r->transitionTo(IntentionState::Expired, 'retention/deadline passed at seq ' . $nowSeq);
        return ['expired' => true, 'state' => $r->state()->value];
    }

    public function supersede(IntentionRecord $old, IntentionRecord $newVersion): array
    {
        $this->register($newVersion);
        if (in_array(IntentionState::Superseded->value, IntentionRecord::TRANSITIONS[$old->state()->value] ?? [], true)) {
            $old->transitionTo(IntentionState::Superseded, 'superseded by ' . $newVersion->intentionId . '@v' . $newVersion->version);
        }
        return ['old' => $old->intentionId . '@v' . $old->version, 'oldState' => $old->state()->value,
            'new' => $newVersion->intentionId . '@v' . $newVersion->version,
            'note' => 'authoritative version by governance/causal order, never by last timestamp alone (Phase H)'];
    }

    /**
     * Phase I audit: coverage, false/missed triggers (caller-measured),
     * monitoring load, intention debt (open intentions past review desire),
     * still-open intentions and unresolved conflicts listed explicitly.
     */
    public function audit(int $nowSeq, ?int $measuredCoverage = null): array
    {
        $open = [];
        $debt = [];
        foreach ($this->records as $r) {
            $terminal = in_array($r->state(), [IntentionState::Completed, IntentionState::Cancelled, IntentionState::Expired, IntentionState::Superseded], true);
            if (!$terminal) {
                $open[] = ['id' => $r->intentionId . '@v' . $r->version, 'state' => $r->state()->value];
                if ($r->deadlineSeq !== null && $nowSeq > $r->deadlineSeq) {
                    $debt[] = $r->intentionId . '@v' . $r->version;
                }
            }
        }
        return [
            'openIntentions' => $open,
            'intentionDebt' => $debt,
            'coverageMeasured' => $measuredCoverage, // null = UNKNOWN, never 100% by absence of records
            'falseTriggers' => $this->stats['falseTriggers'],
            'missedTriggers' => $this->stats['missedTriggers'],
            'coverageGaps' => $this->stats['coverageGaps'],
            'note' => 'accumulated intentions require audit, not unconditional launch (inv. 24); continuous record proves nothing about subjective time (inv. 25)',
            'governance' => 'monitoring/threshold changes pass shadow evaluation + governance (Phase I)',
        ];
    }

    public function noteFalseTrigger(): void
    {
        $this->stats['falseTriggers']++;
    }

    public function records(): array
    {
        return array_map(static fn (IntentionRecord $r) => $r->toArray(), array_values($this->records));
    }
}
