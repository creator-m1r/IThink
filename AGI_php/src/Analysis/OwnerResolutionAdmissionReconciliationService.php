<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-AR04-272-88 — deterministic recovery of partial local admission steps.
 *
 * The service never repeats an external read. It can finish local bookkeeping
 * from a verified immutable outcome; otherwise it quarantines the owner or
 * requires explicit evidence that a worker stopped before an intent existed.
 */
final class OwnerResolutionAdmissionReconciliationService
{
    public const SERVICE_ID = 'AL-AR04-272-88-RECONCILIATION';

    private readonly OwnerInFlightConcurrencyGateService $gate;
    private readonly OwnerCircuitBreakerStateService $circuits;

    public function __construct(private readonly MemoryRepository $memory)
    {
        $this->gate = new OwnerInFlightConcurrencyGateService($memory);
        $this->circuits = new OwnerCircuitBreakerStateService($memory);
    }

    /**
     * Reconcile a held/quarantined owner gate. Does not perform network I/O.
     *
     * @param array<string,int> $circuitPolicy
     * @return array<string,mixed>
     */
    public function reconcile(
        string $ownerId,
        string $actor,
        string $now,
        array $circuitPolicy = []
    ): array {
        $gate = $this->gate->inspect($ownerId);
        if (($gate['status'] ?? null) === 'GATE_NOT_INITIALIZED') {
            return ['status' => 'NO_GATE_TO_RECONCILE', 'network_call' => 'NOT_PERFORMED'];
        }
        if (($gate['status'] ?? null) !== 'GATE_STATE_VERIFIED') {
            return ['status' => 'GATE_INTEGRITY_FAILURE', 'network_call' => 'NOT_PERFORMED'];
        }
        if (($gate['gate_status'] ?? null) === 'FREE') {
            return ['status' => 'GATE_ALREADY_FREE', 'network_call' => 'NOT_PERFORMED'];
        }

        $requestId = (string) ($gate['operation_id'] ?? '');
        $fence = (int) ($gate['fencing_token'] ?? 0);
        $intentId = $gate['attempt_intent_id'] ?? null;
        $outcomeId = $gate['attempt_outcome_id'] ?? null;
        if (!is_string($intentId) || !is_string($outcomeId)) {
            return [
                'status' => 'PRE_DISPATCH_HUMAN_TERMINATION_ATTESTATION_REQUIRED',
                'gate' => $gate,
                'network_call' => 'NOT_PERFORMED',
            ];
        }

        $intent = $this->readExactAttemptRecord($intentId, BoundedResolutionAttemptController::INTENT_TYPE);
        $outcome = $this->readExactAttemptRecord($outcomeId, BoundedResolutionAttemptController::OUTCOME_TYPE);

        if ($intent === null) {
            return [
                'status' => 'PRE_DISPATCH_HUMAN_TERMINATION_ATTESTATION_REQUIRED',
                'gate' => $gate,
                'network_call' => 'NOT_PERFORMED',
                'automatic_release' => 'FORBIDDEN',
            ];
        }
        if ($outcome === null) {
            if (($gate['gate_status'] ?? null) === 'HELD') {
                $this->gate->quarantine(
                    $ownerId, $requestId, $fence, 'ATTEMPT_INTENT_EXISTS_WITHOUT_VERIFIED_OUTCOME',
                    $actor, $now
                );
            }
            return [
                'status' => 'REMOTE_OUTCOME_UNKNOWN_OWNER_QUARANTINED',
                'gate' => $this->gate->inspect($ownerId),
                'network_call' => 'NOT_PERFORMED',
                'automatic_replay' => 'FORBIDDEN',
                'automatic_release' => 'FORBIDDEN',
            ];
        }

        if (($outcome['content']['intent_id'] ?? null) !== $intentId
            || ($outcome['content']['campaign_key'] ?? null) !== ($intent['content']['campaign_key'] ?? null)
            || ($outcome['content']['object_ref'] ?? null) !== ($intent['content']['object_ref'] ?? null)
            || ($outcome['content']['expected_content_hash'] ?? null) !== ($intent['content']['expected_content_hash'] ?? null)) {
            return ['status' => 'ATTEMPT_INTENT_OUTCOME_LINK_MISMATCH', 'human_review' => 'REQUIRED'];
        }

        if (($gate['gate_status'] ?? null) === 'HELD'
            && ($gate['phase'] ?? null) === 'CIRCUIT_OUTCOME_RECORDED') {
            if (!$this->circuits->hasRecordedOutcome($ownerId, $requestId)) {
                return ['status' => 'GATE_CLAIMS_CIRCUIT_OUTCOME_BUT_LEDGER_DISAGREES', 'human_review' => 'REQUIRED'];
            }
            $released = $this->gate->release($ownerId, $requestId, $fence, $actor, $now);
            return [
                'status' => ($released['released'] ?? false) ? 'ADMISSION_TRANSACTION_RECONCILED' : 'GATE_RELEASE_PENDING',
                'gate_release' => $released,
                'network_call' => 'NOT_PERFORMED',
                'automatic_replay' => 'FORBIDDEN',
            ];
        }

        if (($gate['gate_status'] ?? null) === 'QUARANTINED') {
            $restored = $this->gate->restoreVerifiedOutcome($ownerId, $requestId, $fence, $actor, $now);
            if (($restored['restored'] ?? false) !== true) {
                return ['status' => 'VERIFIED_OUTCOME_RESTORE_FAILED', 'restore' => $restored];
            }
        } elseif (($gate['phase'] ?? null) !== 'ATTEMPT_OUTCOME_COMMITTED') {
            $transition = $this->gate->transition(
                $ownerId, $requestId, $fence, (string) $gate['phase'], 'ATTEMPT_OUTCOME_COMMITTED',
                ['attempt_intent_id' => $intentId, 'attempt_outcome_id' => $outcomeId,
                    'recovered_from_memory' => true],
                $actor, $now
            );
            if (($transition['status'] ?? null) !== 'GATE_PHASE_RECORDED') {
                return ['status' => 'GATE_OUTCOME_PHASE_RECONCILIATION_FAILED', 'transition' => $transition];
            }
        }

        if (!$this->circuits->hasRecordedOutcome($ownerId, $requestId)) {
            $decision = $outcome['content']['decision'] ?? null;
            $success = $decision === 'SUCCEEDED';
            $diagnostic = $success ? null : (is_string($outcome['content']['diagnostic_code'] ?? null)
                ? $outcome['content']['diagnostic_code'] : 'OWNER_ADAPTER_RESPONSE_INVALID');
            $circuit = $this->circuits->recordOutcome(
                $ownerId, $requestId, $success, $diagnostic, $actor, $now, $circuitPolicy
            );
        } else {
            $circuit = [
                'status' => 'CIRCUIT_OUTCOME_ALREADY_RECORDED',
                'idempotent_recovery' => true,
            ];
        }

        $transition = $this->gate->transition(
            $ownerId, $requestId, $fence, 'ATTEMPT_OUTCOME_COMMITTED', 'CIRCUIT_OUTCOME_RECORDED',
            ['circuit_outcome_status' => $circuit['status'] ?? 'UNKNOWN', 'reconciled' => true],
            $actor, $now
        );
        if (($transition['status'] ?? null) !== 'GATE_PHASE_RECORDED') {
            return ['status' => 'CIRCUIT_RECORDED_GATE_RELEASE_PENDING', 'circuit' => $circuit, 'transition' => $transition];
        }
        $released = $this->gate->release($ownerId, $requestId, $fence, $actor, $now);
        return [
            'status' => ($released['released'] ?? false) ? 'ADMISSION_TRANSACTION_RECONCILED' : 'GATE_RELEASE_PENDING',
            'circuit' => $circuit,
            'gate_release' => $released,
            'network_call' => 'NOT_PERFORMED',
            'automatic_replay' => 'FORBIDDEN',
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
        ];
    }

    /**
     * Resolve only a pre-dispatch crash with a supervisor attestation. A
     * HALF_OPEN probe authorization is deliberately not auto-cancelled.
     *
     * @param array<string,mixed> $evidence
     * @param array<string,int> $circuitPolicy
     */
    public function confirmPreDispatchAbandonment(
        string $ownerId,
        string $actor,
        string $now,
        array $evidence,
        array $circuitPolicy = []
    ): array {
        if (($evidence['worker_terminated'] ?? false) !== true
            || ($evidence['dispatch_absence_verified'] ?? false) !== true
            || !is_string($evidence['termination_reference'] ?? null)
            || trim($evidence['termination_reference']) === ''
            || strlen($evidence['termination_reference']) > 512) {
            throw new InvalidArgumentException('AL27288_PRE_DISPATCH_EVIDENCE_INCOMPLETE');
        }
        $gate = $this->gate->inspect($ownerId);
        if (($gate['status'] ?? null) !== 'GATE_STATE_VERIFIED'
            || !in_array($gate['gate_status'] ?? null, ['HELD', 'QUARANTINED'], true)) {
            return ['status' => 'NO_ACTIVE_GATE_TO_RELEASE', 'released' => false];
        }
        $requestId = (string) ($gate['operation_id'] ?? '');
        $fence = (int) ($gate['fencing_token'] ?? 0);
        $intentId = $gate['attempt_intent_id'] ?? null;
        if (is_string($intentId) && $this->memory->getRecord($intentId, 1) !== null) {
            return ['status' => 'ATTEMPT_INTENT_EXISTS_RELEASE_FORBIDDEN', 'released' => false];
        }
        $circuit = $this->circuits->inspect($ownerId);
        $preQuarantinePhase = $gate['phase_before_quarantine'] ?? $gate['phase'];
        if (in_array($preQuarantinePhase, ['CIRCUIT_AUTHORIZATION_STARTED', 'CIRCUIT_AUTHORIZED'], true)
            && ($circuit['state'] ?? null) === 'HALF_OPEN') {
            return [
                'status' => 'HALF_OPEN_PROBE_REQUIRES_SEPARATE_HUMAN_CIRCUIT_RESOLUTION',
                'released' => false,
            ];
        }
        if (in_array($preQuarantinePhase, ['CIRCUIT_AUTHORIZATION_STARTED', 'CIRCUIT_AUTHORIZED'], true)
            && ($circuit['state'] ?? null) === 'CLOSED') {
            $cancel = $this->circuits->cancelUnusedAuthorization(
                $ownerId, $requestId, $actor,
                (string) ($evidence['termination_reference'] ?? 'supervisor-attested-pre-dispatch-abandonment'),
                $now, $circuitPolicy
            );
            if (($cancel['cancelled'] ?? false) !== true) {
                return ['status' => 'UNUSED_CIRCUIT_AUTHORIZATION_NOT_CANCELLED', 'released' => false, 'circuit' => $cancel];
            }
        }
        $released = $this->gate->resolvePreDispatchAbandonment(
            $ownerId, $requestId, $fence, $evidence, $actor, $now
        );
        return [
            'status' => ($released['released'] ?? false) ? 'PRE_DISPATCH_ABANDONMENT_RECONCILED' : 'PRE_DISPATCH_RECONCILIATION_BLOCKED',
            'gate' => $released,
            'network_call' => 'NOT_PERFORMED',
            'automatic_replay' => 'FORBIDDEN',
        ];
    }

    private function readExactAttemptRecord(string $recordId, string $recordType): ?array
    {
        $record = $this->memory->getRecord($recordId, 1);
        if ($record === null) return null;
        if (($record['record_type'] ?? null) !== $recordType
            || ($record['namespace_key'] ?? null) !== BoundedResolutionAttemptController::MEMORY_NAMESPACE
            || ($record['version_no'] ?? null) !== 1
            || ($record['current_version'] ?? null) !== 1) {
            throw new InvalidArgumentException('AL27288_ATTEMPT_RECORD_IDENTITY_INVALID');
        }
        $hash = hash('sha256', MemoryRepository::encodeCanonical($record['content']));
        if (!hash_equals((string) ($record['content_hash'] ?? ''), $hash)) {
            throw new InvalidArgumentException('AL27288_ATTEMPT_RECORD_HASH_MISMATCH');
        }
        return $record;
    }
}
