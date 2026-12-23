<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-AR04-272-87 — single-layer owner admission and retry coordination.
 *
 * The read-only attempt preflight runs before circuit admission so a campaign
 * that is merely waiting, already complete, or ambiguous does not consume a
 * HALF_OPEN probe. For a ready attempt, the owner circuit must admit the exact
 * attempt identity before the attempt controller can contact the adapter.
 *
 * This facade does not add another retry loop: BoundedResolutionAttemptController
 * remains the only retry owner. Each invocation can execute at most one exact
 * owner read. A circuit outcome is recorded only when the attempt controller
 * confirms that this invocation actually executed an attempt.
 */
final class OwnerResolutionAdmissionCoordinator
{
    public const SERVICE_ID = 'AL-AR04-272-87';
    public const SCHEMA_VERSION = '1.0.0';

    private readonly BoundedResolutionAttemptController $attempts;
    private readonly OwnerCircuitBreakerStateService $circuits;
    private readonly OwnerResolutionAdmissionBudgetService $budgets;

    public function __construct(
        MemoryRepository $memory,
        ExactObjectRevisionReader $reader
    ) {
        $this->attempts = new BoundedResolutionAttemptController($memory, $reader);
        $this->circuits = new OwnerCircuitBreakerStateService($memory);
        $this->budgets = new OwnerResolutionAdmissionBudgetService($memory);
    }

    /**
     * Admit and execute no more than one exact resolution attempt.
     *
     * @param array{owner_id:string,object_type:string,stable_id:string,revision_id:int} $objectRef
     * @param array<string,int> $attemptPolicy
     * @param array<string,int> $circuitPolicy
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
        array $budgetPolicy = []
    ): array {
        $preflight = $this->attempts->inspectNext(
            $objectRef,
            $expectedContentHash,
            $resolutionRunId,
            $actor,
            $now,
            $attemptPolicy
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
        $observedOwnerState = $this->circuits->inspect($ownerId);
        if (($observedOwnerState['state'] ?? null) === 'OPEN'
            && is_string($observedOwnerState['open_until'] ?? null)
            && $now < $observedOwnerState['open_until']) {
            return [
                'status' => 'OWNER_CIRCUIT_BLOCKED',
                'preflight' => $preflight,
                'owner_state' => $observedOwnerState,
                'attempt_executed' => false,
                'owner_call' => 'NOT_PERFORMED',
                'automatic_owner_reassignment' => 'FORBIDDEN',
                'latest_fallback' => 'FORBIDDEN',
            ];
        }
        $budgetCircuitState = ($observedOwnerState['state'] ?? null) === 'OPEN'
            ? 'HALF_OPEN'
            : (string) ($observedOwnerState['state'] ?? 'CLOSED');
        $budget = $this->budgets->reserve(
            $ownerId,
            $requestId,
            (int) $preflight['attempt_no'],
            $budgetCircuitState,
            $now,
            $actor,
            $budgetPolicy
        );
        if (($budget['permitted'] ?? false) !== true) {
            return [
                'status' => 'OWNER_ADMISSION_BUDGET_BLOCKED',
                'preflight' => $preflight,
                'budget' => $budget,
                'attempt_executed' => false,
                'owner_call' => 'NOT_PERFORMED',
                'automatic_owner_reassignment' => 'FORBIDDEN',
                'latest_fallback' => 'FORBIDDEN',
            ];
        }

        $admission = $this->circuits->authorize(
            $ownerId,
            $requestId,
            $actor,
            $now,
            $circuitPolicy
        );

        if (($admission['permitted'] ?? false) !== true) {
            return [
                'status' => 'OWNER_CIRCUIT_BLOCKED',
                'preflight' => $preflight,
                'admission' => $admission,
                'budget' => $budget,
                'attempt_executed' => false,
                'owner_call' => 'NOT_PERFORMED',
                'automatic_owner_reassignment' => 'FORBIDDEN',
                'latest_fallback' => 'FORBIDDEN',
                'scientific_validation' => 'NOT_PERFORMED',
                'canonical_promotion' => 'NOT_PROMOTED',
            ];
        }

        $attemptResult = $this->attempts->runNext(
            $objectRef,
            $expectedContentHash,
            $resolutionRunId,
            $actor,
            $now,
            $attemptPolicy
        );

        $attemptExecuted = ($attemptResult['attempt_executed'] ?? false) === true;
        $circuitOutcome = null;
        if ($attemptExecuted) {
            $succeeded = ($attemptResult['status'] ?? null) === 'RESOLUTION_SUCCEEDED';
            $diagnostic = $succeeded
                ? null
                : (is_string($attemptResult['diagnostic_code'] ?? null)
                    ? $attemptResult['diagnostic_code']
                    : 'OWNER_ADAPTER_RESPONSE_INVALID');

            $circuitOutcome = $this->circuits->recordOutcome(
                $ownerId,
                $requestId,
                $succeeded,
                $diagnostic,
                $actor,
                $now,
                $circuitPolicy
            );
        }

        return [
            'status' => $attemptResult['status'] ?? 'ATTEMPT_RESULT_INVALID',
            'preflight' => $preflight,
            'admission' => $admission,
            'budget' => $budget,
            'attempt' => $attemptResult,
            'attempt_executed' => $attemptExecuted,
            'circuit_outcome' => $circuitOutcome,
            'owner_call' => $attemptExecuted ? 'ONE_EXACT_READ_PERFORMED' : 'NOT_CONFIRMED',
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

    /** Read-only owner circuit state projection. */
    public function inspectOwner(string $ownerId): array
    {
        return $this->circuits->inspect($ownerId);
    }
}
