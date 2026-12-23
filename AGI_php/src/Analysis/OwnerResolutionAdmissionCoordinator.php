<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use Throwable;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-AR04-272-88 — serialized owner admission with durable reconciliation.
 *
 * The per-owner gate is acquired before budget/circuit admission. The attempt
 * controller remains the only retry owner and emits lifecycle checkpoints
 * after immutable intent/outcome commits. Unknown dispatch outcomes quarantine
 * the owner; no lease timeout silently transfers in-flight authority.
 */
final class OwnerResolutionAdmissionCoordinator
{
    public const SERVICE_ID = 'AL-AR04-272-88';

    private readonly BoundedResolutionAttemptController $attempts;
    private readonly OwnerCircuitBreakerStateService $circuits;
    private readonly OwnerResolutionAdmissionBudgetService $budgets;
    private readonly OwnerInFlightConcurrencyGateService $gate;

    public function __construct(
        MemoryRepository $memory,
        ExactObjectRevisionReader $reader
    ) {
        $this->attempts = new BoundedResolutionAttemptController($memory, $reader);
        $this->circuits = new OwnerCircuitBreakerStateService($memory);
        $this->budgets = new OwnerResolutionAdmissionBudgetService($memory);
        $this->gate = new OwnerInFlightConcurrencyGateService($memory);
    }

    /**
     * Admit and execute no more than one exact resolution attempt.
     *
     * @param array{owner_id:string,object_type:string,stable_id:string,revision_id:int} $objectRef
     * @param array<string,int> $attemptPolicy
     * @param array<string,int> $circuitPolicy
     * @param array<string,int> $budgetPolicy
     * @return array<string,mixed>
     */
    public function runNext(
        array $objectRef,
        string $expectedContentHash,
        string $resolutionRunId,
        string $actor,
        string $now,
        array $attemptPolicy = [],
        array $circuitPolicy = [],
        array $budgetPolicy = [],
        ?string $workerId = null
    ): array {
        $preflight = $this->attempts->inspectNext(
            $objectRef, $expectedContentHash, $resolutionRunId, $actor, $now, $attemptPolicy
        );
        if (($preflight['status'] ?? null) !== 'READY_TO_ATTEMPT') {
            return [
                'status' => 'ATTEMPT_NOT_ADMITTED',
                'preflight' => $preflight,
                'attempt_executed' => false,
                'owner_call' => 'NOT_PERFORMED',
                'automatic_replay' => 'NOT_AUTHORIZED',
                'scientific_validation' => 'NOT_PERFORMED',
                'canonical_promotion' => 'NOT_PROMOTED',
            ];
        }

        $ownerId = $objectRef['owner_id'];
        $requestId = $preflight['request_id'];
        $workerId ??= 'worker-' . substr(hash('sha256', $actor), 0, 24);
        $gate = $this->gate->acquire($ownerId, $requestId, $workerId, $actor, $now);
        if (($gate['permitted'] ?? false) !== true) {
            return [
                'status' => 'OWNER_IN_FLIGHT_BLOCKED',
                'preflight' => $preflight,
                'gate' => $gate,
                'attempt_executed' => false,
                'owner_call' => 'NOT_PERFORMED',
                'automatic_owner_reassignment' => 'FORBIDDEN',
                'latest_fallback' => 'FORBIDDEN',
            ];
        }
        $fence = (int) $gate['fencing_token'];
        $phase = 'GATE_ACQUIRED';

        $ownerState = $this->circuits->inspect($ownerId);
        if (($ownerState['state'] ?? null) === 'OPEN'
            && is_string($ownerState['open_until'] ?? null)
            && $now < $ownerState['open_until']) {
            $this->gate->transition($ownerId, $requestId, $fence, $phase, 'ADMISSION_REJECTED',
                ['reason' => 'CIRCUIT_OPEN'], $actor, $now);
            $released = $this->gate->release($ownerId, $requestId, $fence, $actor, $now);
            return [
                'status' => 'OWNER_CIRCUIT_BLOCKED',
                'preflight' => $preflight,
                'owner_state' => $ownerState,
                'gate_release' => $released,
                'attempt_executed' => false,
                'owner_call' => 'NOT_PERFORMED',
                'automatic_owner_reassignment' => 'FORBIDDEN',
            ];
        }

        $budgetState = ($ownerState['state'] ?? null) === 'OPEN' ? 'HALF_OPEN' : (string) ($ownerState['state'] ?? 'CLOSED');
        $budget = $this->budgets->reserve(
            $ownerId, $requestId, (int) $preflight['attempt_no'], $budgetState, $now, $actor, $budgetPolicy
        );
        if (($budget['permitted'] ?? false) !== true) {
            $this->gate->transition($ownerId, $requestId, $fence, $phase, 'ADMISSION_REJECTED',
                ['reason' => 'OWNER_ADMISSION_BUDGET_BLOCKED', 'budget_status' => $budget['status'] ?? 'UNKNOWN'],
                $actor, $now);
            $released = $this->gate->release($ownerId, $requestId, $fence, $actor, $now);
            return [
                'status' => 'OWNER_ADMISSION_BUDGET_BLOCKED',
                'preflight' => $preflight,
                'budget' => $budget,
                'gate_release' => $released,
                'attempt_executed' => false,
                'owner_call' => 'NOT_PERFORMED',
            ];
        }
        $transition = $this->gate->transition(
            $ownerId, $requestId, $fence, $phase, 'BUDGET_RESERVED',
            [
                'budget_reservation_id' => $budget['reservation_id'] ?? null,
                'attempt_intent_id' => $preflight['attempt_id'],
                'attempt_outcome_id' => 'ORAO-' . hash('sha256', $preflight['attempt_id']),
            ], $actor, $now
        );
        if (($transition['status'] ?? null) !== 'GATE_PHASE_RECORDED') {
            $this->gate->quarantine($ownerId, $requestId, $fence, 'GATE_TRANSITION_FAILED_AFTER_BUDGET', $actor, $now);
            return ['status' => 'OWNER_GATE_REQUIRES_RECONCILIATION', 'budget' => $budget, 'gate' => $transition];
        }
        $phase = 'BUDGET_RESERVED';

        $transition = $this->gate->transition(
            $ownerId, $requestId, $fence, $phase, 'CIRCUIT_AUTHORIZATION_STARTED',
            ['budget_reservation_id' => $budget['reservation_id'] ?? null], $actor, $now
        );
        if (($transition['status'] ?? null) !== 'GATE_PHASE_RECORDED') {
            $this->gate->quarantine($ownerId, $requestId, $fence, 'GATE_TRANSITION_FAILED_BEFORE_CIRCUIT_AUTHORIZATION', $actor, $now);
            return ['status' => 'OWNER_GATE_REQUIRES_RECONCILIATION', 'budget' => $budget, 'gate' => $transition];
        }
        $phase = 'CIRCUIT_AUTHORIZATION_STARTED';

        $admission = $this->circuits->authorize($ownerId, $requestId, $actor, $now, $circuitPolicy);
        if (($admission['permitted'] ?? false) !== true) {
            $this->gate->transition($ownerId, $requestId, $fence, $phase, 'ADMISSION_REJECTED',
                ['reason' => 'CIRCUIT_ADMISSION_DENIED', 'admission_status' => $admission['status'] ?? 'UNKNOWN'],
                $actor, $now);
            $released = $this->gate->release($ownerId, $requestId, $fence, $actor, $now);
            return [
                'status' => 'OWNER_CIRCUIT_BLOCKED',
                'preflight' => $preflight,
                'admission' => $admission,
                'budget' => $budget,
                'gate_release' => $released,
                'attempt_executed' => false,
                'owner_call' => 'NOT_PERFORMED',
            ];
        }

        $transition = $this->gate->transition(
            $ownerId, $requestId, $fence, $phase, 'CIRCUIT_AUTHORIZED',
            ['circuit_state_event_id' => $admission['state_event_id'] ?? null], $actor, $now
        );
        if (($transition['status'] ?? null) !== 'GATE_PHASE_RECORDED') {
            $this->gate->quarantine($ownerId, $requestId, $fence, 'CIRCUIT_AUTHORIZED_GATE_CHECKPOINT_FAILED', $actor, $now);
            return ['status' => 'OWNER_GATE_REQUIRES_RECONCILIATION', 'admission' => $admission, 'gate' => $transition];
        }
        $phase = 'CIRCUIT_AUTHORIZED';

        $observer = function (string $event, array $metadata) use (
            $ownerId, $requestId, $fence, $actor, $now, &$phase
        ): void {
            $next = $event;
            $result = $this->gate->transition(
                $ownerId, $requestId, $fence, $phase, $next, $metadata, $actor, $now
            );
            if (($result['status'] ?? null) !== 'GATE_PHASE_RECORDED') {
                throw new \RuntimeException('AL27288_GATE_LIFECYCLE_CHECKPOINT_FAILED:' . $event);
            }
            $phase = $next;
        };

        try {
            $attemptResult = $this->attempts->runNext(
                $objectRef, $expectedContentHash, $resolutionRunId, $actor, $now, $attemptPolicy, $observer
            );
        } catch (Throwable $error) {
            $this->gate->quarantine(
                $ownerId, $requestId, $fence,
                'ATTEMPT_EXECUTION_EXCEPTION:' . substr(hash('sha256', $error->getMessage()), 0, 16),
                $actor, $now
            );
            return [
                'status' => 'OWNER_GATE_QUARANTINED_AFTER_ATTEMPT_EXCEPTION',
                'gate' => $this->gate->inspect($ownerId),
                'attempt_executed' => false,
                'automatic_replay' => 'FORBIDDEN',
                'human_reconciliation' => 'REQUIRED',
            ];
        }

        $attemptExecuted = ($attemptResult['attempt_executed'] ?? false) === true;
        if (!$attemptExecuted || $phase !== 'ATTEMPT_OUTCOME_COMMITTED') {
            $this->gate->quarantine(
                $ownerId, $requestId, $fence, 'ATTEMPT_OUTCOME_NOT_CONFIRMED',
                $actor, $now
            );
            return [
                'status' => 'OWNER_GATE_QUARANTINED_OUTCOME_UNKNOWN',
                'preflight' => $preflight,
                'admission' => $admission,
                'budget' => $budget,
                'attempt' => $attemptResult,
                'attempt_executed' => false,
                'automatic_replay' => 'FORBIDDEN',
                'human_reconciliation' => 'REQUIRED',
            ];
        }

        $succeeded = ($attemptResult['status'] ?? null) === 'RESOLUTION_SUCCEEDED';
        $diagnostic = $succeeded ? null : (is_string($attemptResult['diagnostic_code'] ?? null)
            ? $attemptResult['diagnostic_code'] : 'OWNER_ADAPTER_RESPONSE_INVALID');

        try {
            $circuitOutcome = $this->circuits->recordOutcome(
                $ownerId, $requestId, $succeeded, $diagnostic, $actor, $now, $circuitPolicy
            );
            $transition = $this->gate->transition(
                $ownerId, $requestId, $fence, 'ATTEMPT_OUTCOME_COMMITTED', 'CIRCUIT_OUTCOME_RECORDED',
                ['circuit_outcome_status' => $circuitOutcome['status'] ?? 'UNKNOWN'], $actor, $now
            );
            if (($transition['status'] ?? null) !== 'GATE_PHASE_RECORDED') {
                throw new \RuntimeException('AL27288_CIRCUIT_OUTCOME_CHECKPOINT_FAILED');
            }
            $released = $this->gate->release($ownerId, $requestId, $fence, $actor, $now);
        } catch (Throwable $error) {
            $this->gate->quarantine(
                $ownerId, $requestId, $fence,
                'CIRCUIT_OUTCOME_RECONCILIATION_REQUIRED:' . substr(hash('sha256', $error->getMessage()), 0, 16),
                $actor, $now
            );
            return [
                'status' => 'OWNER_GATE_QUARANTINED_AFTER_OUTCOME',
                'attempt' => $attemptResult,
                'attempt_executed' => true,
                'human_reconciliation' => 'REQUIRED',
                'automatic_replay' => 'FORBIDDEN',
            ];
        }

        return [
            'status' => $attemptResult['status'] ?? 'ATTEMPT_RESULT_INVALID',
            'preflight' => $preflight,
            'admission' => $admission,
            'budget' => $budget,
            'gate' => $gate,
            'attempt' => $attemptResult,
            'attempt_executed' => true,
            'circuit_outcome' => $circuitOutcome,
            'gate_release' => $released,
            'owner_call' => 'ONE_EXACT_READ_PERFORMED',
            'request_id' => $requestId,
            'object_ref' => $objectRef,
            'latest_fallback' => 'FORBIDDEN',
            'automatic_owner_reassignment' => 'FORBIDDEN',
            'automatic_replay' => 'FORBIDDEN',
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorized' => false,
        ];
    }

    public function inspectOwner(string $ownerId): array
    {
        return $this->circuits->inspect($ownerId);
    }

    public function inspectInFlightGate(string $ownerId): array
    {
        return $this->gate->inspect($ownerId);
    }
}
