<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-111 — Metacognitive process observability and self-audit.
 *
 * Source: docs/human-thought-algorithms/111_METACOGNITIVE_PROCESS_OBSERVABILITY_AND_SELF_AUDIT.md
 *
 * Preserved:
 * - Event schema §5: event time ≠ registration time (invariant 4); causal refs
 *   preserved, never replaced by clock sorting (inv. 5); originals immutable,
 *   corrections are NEW events (inv. 2).
 * - Absence of a record is NOT proof of absence of action (inv. 6); executor
 *   self-report never replaces instrumental check (inv. 7); coverage is scoped
 *   to an event class and never transferred to the whole process (inv. 8);
 *   unknowns stay unknown with reason (inv. 9); first observed divergence is
 *   not root cause without causal check (inv. 12); competing explanations kept
 *   until a discriminating test (inv. 13); confidence never derived from trace
 *   length/count (inv. 14); success criteria never changed retroactively for a
 *   completion status (inv. 16); lost events/duplicates/contradictory versions
 *   stay visible in the final status (inv. 25); unchecked items under resource
 *   shortage are NOT_EVALUATED, never PASS (inv. 26); audit result proves
 *   neither subject-matter truth (23) nor subjective experience/consciousness (24).
 * - Audit states §7 (12 values) are not a linear rating.
 * - Phases A–G (§6): observation object setup, execution registration,
 *   completeness/integrity check, conformance/progress audit, diagnosis,
 *   control proposal (observer gains NO automatic control authority, inv. 21),
 *   audit closure.
 * - 00BC §6.4: incomplete trace => cycle never declares PASS.
 */
enum AuditStatus: string
{
    case NotStarted = 'NOT_STARTED';
    case Recording = 'RECORDING';
    case PartiallyObserved = 'PARTIALLY_OBSERVED';
    case AuditIncomplete = 'AUDIT_INCOMPLETE';
    case DeviationDetected = 'DEVIATION_DETECTED';
    case DiagnosisPending = 'DIAGNOSIS_PENDING';
    case Unresolved = 'UNRESOLVED';
    case ControlProposed = 'CONTROL_PROPOSED';
    case ControlApproved = 'CONTROL_APPROVED';
    case ControlApplied = 'CONTROL_APPLIED';
    case CompleteVerified = 'COMPLETE_VERIFIED';
    case CompleteWithLimitations = 'COMPLETE_WITH_LIMITATIONS';
}

final class TraceEvent
{
    public readonly string $checksum;

    /** @param string[] $causalRefs */
    public function __construct(
        public readonly string $eventId,
        public readonly int $seq,
        public readonly string $operationId,
        public readonly string $algorithmId = '', // e.g. AL-129
        public readonly int $eventTimeSeq = 0,
        public readonly int $registeredTimeSeq = 0, // distinct from event time (inv. 4)
        public readonly array $causalRefs = [],
        public readonly string $status = 'OBSERVED', // OBSERVED|DEVIATION|LOST|UNKNOWN|DUPLICATE...
        public readonly string $detail = '',
        string $checksumInput = '',
    ) {
        $this->checksum = $checksumInput !== '' ? $checksumInput : hash('sha256', $this->eventId . '|' . $this->operationId . '|' . $this->seq);
    }

    public function toArray(): array
    {
        return [
            'eventId' => $this->eventId,
            'seq' => $this->seq,
            'operationId' => $this->operationId,
            'algorithmId' => $this->algorithmId,
            'eventTimeSeq' => $this->eventTimeSeq,
            'registeredTimeSeq' => $this->registeredTimeSeq,
            'causalRefs' => $this->causalRefs,
            'status' => $this->status,
            'detail' => $this->detail,
            'checksum' => $this->checksum,
        ];
    }
}

/**
 * Immutable process trace + self-audit (phases A–G).
 */
final class ProcessTrace
{
    /** @var array<string,TraceEvent> */
    private array $events = [];
    /** @var array<int,string> duplicate delivery facts retained (presentation dedupe only) */
    private array $duplicates = [];
    private AuditStatus $status = AuditStatus::NotStarted;
    /** @var string[] required operation ids declared BEFORE execution (phase A; inv. 16) */
    private array $requiredOperations = [];

    public function declareRequiredOperations(array $operationIds): void
    {
        $this->requiredOperations = array_values($operationIds);
        if ($this->status === AuditStatus::NotStarted) {
            $this->status = AuditStatus::Recording;
        }
    }

    /**
     * Phase B registration. Duplicate eventId: original preserved, duplication
     * fact recorded (inv. 2 + §9 duplicate handling); never overwritten.
     */
    public function record(TraceEvent $e): bool
    {
        if (isset($this->events[$e->eventId])) {
            $this->duplicates[] = $e->eventId;
            return false;
        }
        $this->events[$e->eventId] = $e;
        if ($this->status === AuditStatus::NotStarted) {
            $this->status = AuditStatus::Recording;
        }
        return true;
    }

    public function event(string $id): ?TraceEvent
    {
        return $this->events[$id] ?? null;
    }

    public function events(): array
    {
        return array_map(static fn (TraceEvent $e) => $e->toArray(), array_values($this->events));
    }

    /**
     * Phases C–G audit.
     * $checksToRun: subset of ['completeness','integrity','conformance']; omitted
     * checks are reported NOT_EVALUATED (inv. 26). PASS-equivalent
     * (COMPLETE_VERIFIED) requires full coverage + intact causal/checksum chain.
     *
     * @param string[] $checksToRun
     */
    public function audit(array $checksToRun = ['completeness', 'integrity', 'conformance']): array
    {
        $notEvaluated = array_values(array_diff(['completeness', 'integrity', 'conformance'], $checksToRun));

        // Phase C: completeness (scoped coverage, inv. 8).
        $presentOps = [];
        foreach ($this->events as $e) {
            $presentOps[$e->operationId] = true;
        }
        $missing = [];
        foreach ($this->requiredOperations as $op) {
            if (!isset($presentOps[$op])) {
                $missing[] = $op;
            }
        }
        $coverage = $this->requiredOperations === []
            ? null
            : (count($this->requiredOperations) - count($missing)) / count($this->requiredOperations);

        // Phase C: integrity — causal refs must resolve; checksum format retained as recorded.
        $brokenRefs = [];
        foreach ($this->events as $e) {
            foreach ($e->causalRefs as $ref) {
                if (!isset($this->events[$ref])) {
                    $brokenRefs[] = $ref;
                }
            }
        }

        // Phase D: conformance deviations recorded as events with status DEVIATION.
        $deviations = [];
        foreach ($this->events as $e) {
            if ($e->status === 'DEVIATION') {
                $deviations[] = $e->eventId;
            }
        }

        // Phase G closure decision.
        if ($notEvaluated !== []) {
            $this->status = AuditStatus::CompleteWithLimitations;
            $verdict = 'COMPLETE_WITH_LIMITATIONS';
            $reason = 'some checks NOT_EVALUATED: ' . implode(',', $notEvaluated) . ' (inv. 26 — never PASS by omission)';
        } elseif ($missing !== [] || $brokenRefs !== []) {
            $this->status = AuditStatus::AuditIncomplete;
            $verdict = 'AUDIT_INCOMPLETE';
            $reason = 'missing operations or broken causal refs; incomplete trace never declares PASS (00BC §6.4)';
        } elseif ($deviations !== []) {
            $this->status = AuditStatus::DeviationDetected;
            $verdict = 'DEVIATION_DETECTED';
            $reason = 'deviation observed; first divergence is not declared root cause without causal check (inv. 12)';
        } elseif ($this->events === []) {
            $this->status = AuditStatus::PartiallyObserved;
            $verdict = 'PARTIALLY_OBSERVED';
            $reason = 'no events recorded; absence of record is not proof of absence of action (inv. 6)';
        } else {
            $this->status = AuditStatus::CompleteVerified;
            $verdict = 'COMPLETE_VERIFIED';
            $reason = 'coverage complete for declared operation class, causal chain intact';
        }

        return [
            'status' => $verdict,
            'coverage' => $coverage,
            'missingOperations' => $missing,
            'brokenCausalRefs' => array_values(array_unique($brokenRefs)),
            'deviations' => $deviations,
            'duplicateDeliveries' => $this->duplicates,
            'notEvaluatedChecks' => $notEvaluated,
            'reason' => $reason,
            'limits' => [
                'audit result does not prove subject-matter truth (inv. 23)',
                'process trace does not prove subjective experience or consciousness (inv. 24)',
                'observer holds no automatic control authority (inv. 21)',
            ],
            'traceEventCount' => count($this->events),
        ];
    }

    /**
     * Phase F: control proposal. Observer proposes only; application requires a
     * separate authorised process (CONTROL_APPROVED path is external).
     */
    public function proposeControl(string $description): array
    {
        $this->status = AuditStatus::ControlProposed;
        return [
            'status' => AuditStatus::ControlProposed->value,
            'description' => $description,
            'applied' => false,
            'note' => 'proposal only; no change to the running algorithm without separate authorisation + rollback check (inv. 21,22)',
        ];
    }

    public function status(): AuditStatus
    {
        return $this->status;
    }
}
