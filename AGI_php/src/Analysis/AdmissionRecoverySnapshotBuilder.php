<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use IThink\AgiPhp\Memory\MemoryRepository;
use InvalidArgumentException;
use Throwable;

/**
 * AL-AR04-272-91 — read-only evidence assembler.
 *
 * It reads only exact records referenced by the owner gate. It never uses
 * latest-version fallback, mutates Memory Core, releases a gate, changes
 * budgets/circuit state, invokes an adapter, or authorizes execution.
 *
 * Supervisor proof and human approval are intentionally not accepted as
 * caller-supplied booleans. Until a typed verified-attestation integration
 * exists, this assembler always marks both as false.
 */
final class AdmissionRecoverySnapshotBuilder
{
    public const SERVICE_ID = 'AL-AR04-272-91-RECOVERY-SNAPSHOT-BUILDER';

    private readonly OwnerInFlightConcurrencyGateService $gate;
    private readonly OwnerCircuitBreakerStateService $circuits;
    private readonly AdmissionCrashBoundaryClassifier $classifier;

    public function __construct(private readonly MemoryRepository $memory)
    {
        $this->gate = new OwnerInFlightConcurrencyGateService($memory);
        $this->circuits = new OwnerCircuitBreakerStateService($memory);
        $this->classifier = new AdmissionCrashBoundaryClassifier();
    }

    /** @return array<string,mixed> */
    public function build(string $ownerId): array
    {
        if (preg_match('/\A[a-z][a-z0-9._-]{1,63}\z/', $ownerId) !== 1) {
            throw new InvalidArgumentException('AL27291_OWNER_ID_INVALID');
        }

        try {
            $gate = $this->gate->inspect($ownerId);
            if (($gate['status'] ?? null) === 'GATE_NOT_INITIALIZED') {
                return [
                    'service_id' => self::SERVICE_ID,
                    'status' => 'NO_GATE_TO_INSPECT',
                    'snapshot' => null,
                    'classification' => null,
                    'network_call' => 'NOT_PERFORMED',
                    'mutation' => 'NOT_PERFORMED',
                ];
            }
            if (($gate['status'] ?? null) !== 'GATE_STATE_VERIFIED') {
                return $this->blocked('GATE_INTEGRITY_NOT_VERIFIED');
            }

            $effectivePhase = $gate['gate_status'] === 'QUARANTINED'
                ? ($gate['phase_before_quarantine'] ?? 'UNKNOWN')
                : ($gate['phase'] ?? 'UNKNOWN');
            if (!is_string($effectivePhase) || $effectivePhase === '') {
                $effectivePhase = 'UNKNOWN';
            }

            $intentState = 'ABSENT';
            $outcomeState = 'ABSENT';
            $dispatchState = 'NOT_STARTED';
            $identity = [
                'owner_id' => $ownerId,
                'request_id' => $gate['operation_id'] ?? null,
                'worker_id' => $gate['worker_id'] ?? null,
                'fencing_token' => $gate['fencing_token'] ?? null,
                'gate_record_version' => $gate['record_version'] ?? null,
                'gate_journal_sequence' => $gate['journal_sequence'] ?? null,
                'gate_journal_head_hash' => $gate['journal_head_hash'] ?? null,
                'attempt_intent_id' => $gate['attempt_intent_id'] ?? null,
                'attempt_outcome_id' => $gate['attempt_outcome_id'] ?? null,
            ];

            $intentId = $gate['attempt_intent_id'] ?? null;
            $outcomeId = $gate['attempt_outcome_id'] ?? null;
            $intent = null;
            $outcome = null;

            if ($intentId !== null) {
                if (!is_string($intentId) || $intentId === '') {
                    $intentState = 'INVALID';
                } else {
                    $intent = $this->readExactImmutableRecord(
                        $intentId,
                        BoundedResolutionAttemptController::INTENT_TYPE
                    );
                    $intentState = $intent === null ? 'INVALID' : 'VERIFIED';
                }
            }

            if ($outcomeId !== null) {
                if (!is_string($outcomeId) || $outcomeId === '') {
                    $outcomeState = 'INVALID';
                } else {
                    $outcome = $this->readExactImmutableRecord(
                        $outcomeId,
                        BoundedResolutionAttemptController::OUTCOME_TYPE
                    );
                    $outcomeState = $outcome === null ? 'INVALID' : 'VERIFIED';
                }
            }

            if ($intentState === 'ABSENT'
                && in_array($effectivePhase, [
                    'ATTEMPT_INTENT_COMMITTED', 'REMOTE_CALL_STARTED',
                    'ATTEMPT_OUTCOME_COMMITTED', 'ATTEMPT_OUTCOME_UNKNOWN',
                    'CIRCUIT_OUTCOME_RECORDED',
                ], true)) {
                $intentState = 'UNKNOWN';
            }

            if ($intentState === 'VERIFIED') {
                $dispatchState = in_array($effectivePhase, [
                    'REMOTE_CALL_STARTED', 'ATTEMPT_OUTCOME_COMMITTED',
                    'ATTEMPT_OUTCOME_UNKNOWN', 'CIRCUIT_OUTCOME_RECORDED',
                ], true) ? 'STARTED' : 'NOT_STARTED';
            }

            if ($intent !== null && $outcome !== null) {
                $intentContent = $intent['content'];
                $outcomeContent = $outcome['content'];
                $linksMatch = ($outcomeContent['intent_id'] ?? null) === $intentId
                    && ($outcomeContent['campaign_key'] ?? null) === ($intentContent['campaign_key'] ?? null)
                    && ($outcomeContent['object_ref'] ?? null) === ($intentContent['object_ref'] ?? null)
                    && ($outcomeContent['expected_content_hash'] ?? null) === ($intentContent['expected_content_hash'] ?? null)
                    && ($outcomeContent['attempt_no'] ?? null) === ($intentContent['attempt_no'] ?? null);
                if (!$linksMatch) {
                    $outcomeState = 'INVALID';
                }
            }

            $circuit = $this->circuits->inspect($ownerId);
            if (($circuit['history_integrity'] ?? null) !== 'VERIFIED') {
                return $this->blocked('CIRCUIT_HISTORY_NOT_VERIFIED', $identity);
            }
            $circuitOutcomeState = 'ABSENT';
            if (is_string($identity['request_id']) && $identity['request_id'] !== '') {
                $circuitOutcomeState = $this->circuits->hasRecordedOutcome($ownerId, $identity['request_id'])
                    ? 'VERIFIED' : 'ABSENT';
            }

            // Detect changes while assembling this read-only multi-record view.
            // This is not a cross-record transaction; a mutator must re-read
            // every identity and revision inside its own atomic boundary.
            $gateAfter = $this->gate->inspect($ownerId);
            $circuitAfter = $this->circuits->inspect($ownerId);
            if (($gateAfter['status'] ?? null) !== 'GATE_STATE_VERIFIED'
                || ($gateAfter['record_version'] ?? null) !== ($gate['record_version'] ?? null)
                || ($gateAfter['journal_sequence'] ?? null) !== ($gate['journal_sequence'] ?? null)
                || ($gateAfter['journal_head_hash'] ?? null) !== ($gate['journal_head_hash'] ?? null)
                || ($gateAfter['operation_id'] ?? null) !== ($gate['operation_id'] ?? null)
                || ($gateAfter['fencing_token'] ?? null) !== ($gate['fencing_token'] ?? null)
                || ($circuitAfter['history_integrity'] ?? null) !== 'VERIFIED'
                || ($circuitAfter['sequence'] ?? null) !== ($circuit['sequence'] ?? null)
                || ($circuitAfter['head_event_id'] ?? null) !== ($circuit['head_event_id'] ?? null)
                || ($circuitAfter['state'] ?? null) !== ($circuit['state'] ?? null)) {
                return $this->blocked('CONCURRENT_STATE_CHANGE_DURING_SNAPSHOT', $identity);
            }

            if ($intent !== null) {
                $intentContent = $intent['content'];
                if (($intentContent['attempt_id'] ?? null) !== $intentId
                    || !is_string($intentContent['campaign_key'] ?? null)
                    || !is_int($intentContent['attempt_no'] ?? null)
                    || !is_array($intentContent['object_ref'] ?? null)
                    || !is_string($intentContent['expected_content_hash'] ?? null)
                    || preg_match('/\\A[a-f0-9]{64}\\z/', $intentContent['expected_content_hash']) !== 1) {
                    $intentState = 'INVALID';
                }
            }
            if ($outcome !== null) {
                $outcomeDecision = $outcome['content']['decision'] ?? null;
                if (!in_array($outcomeDecision, ['SUCCEEDED', 'RETRY_SCHEDULED', 'TERMINAL_FAILURE'], true)) {
                    $outcomeState = 'INVALID';
                }
            }

            $snapshot = [
                'gate_integrity_verified' => true,
                'gate_status' => (string) ($gate['gate_status'] ?? 'UNKNOWN'),
                'phase' => $effectivePhase,
                'attempt_intent_state' => $intentState,
                'dispatch_state' => $dispatchState,
                'outcome_state' => $outcomeState,
                'circuit_outcome_state' => $circuitOutcomeState,
                'circuit_state' => (string) ($circuit['state'] ?? 'UNKNOWN'),
                'supervisor_evidence_verified' => false,
                'exact_gate_revision_bound' => false,
                'process_scope_complete' => false,
                'no_dispatch_capable_children' => false,
                'human_approval' => false,
            ];

            try {
                $classification = $this->classifier->classify($snapshot);
            } catch (Throwable) {
                return $this->blocked('RECOVERY_SNAPSHOT_CLASSIFICATION_FAILED', $identity);
            }

            return [
                'service_id' => self::SERVICE_ID,
                'status' => 'READ_ONLY_RECOVERY_SNAPSHOT_BUILT',
                'identity' => $identity,
                'snapshot_consistency' => 'STABLE_DURING_READ_WINDOW_NOT_A_CROSS_RECORD_TRANSACTION',
                'evidence' => [
                    'gate' => 'VERIFIED',
                    'intent' => $intentState,
                    'outcome' => $outcomeState,
                    'circuit_history' => 'VERIFIED',
                    'circuit_outcome' => $circuitOutcomeState,
                    'supervisor_attestation' => 'NOT_ACCEPTED_BY_BUILDER',
                    'human_approval' => 'NOT_ACCEPTED_BY_BUILDER',
                ],
                'snapshot' => $snapshot,
                'classification' => $classification,
                'network_call' => 'NOT_PERFORMED',
                'mutation' => 'NOT_PERFORMED',
                'adapter_capability' => 'ABSENT',
                'execution_authorization' => 'NOT_GRANTED',
            ];
        } catch (Throwable $error) {
            return $this->blocked('EVIDENCE_READ_FAILED:' . $error::class);
        }
    }

    /** @return array<string,mixed>|null */
    private function readExactImmutableRecord(string $recordId, string $recordType): ?array
    {
        $record = $this->memory->getRecord($recordId, 1);
        if ($record === null
            || ($record['record_id'] ?? null) !== $recordId
            || ($record['record_type'] ?? null) !== $recordType
            || ($record['namespace_key'] ?? null) !== BoundedResolutionAttemptController::MEMORY_NAMESPACE
            || ($record['version_no'] ?? null) !== 1
            || ($record['current_version'] ?? null) !== 1
            || !is_array($record['content'] ?? null)) {
            return null;
        }
        $actualHash = hash('sha256', MemoryRepository::encodeCanonical($record['content']));
        if (!is_string($record['content_hash'] ?? null)
            || !hash_equals($record['content_hash'], $actualHash)) {
            return null;
        }
        return $record;
    }

    /** @param array<string,mixed> $identity */
    private function blocked(string $reason, array $identity = []): array
    {
        return [
            'service_id' => self::SERVICE_ID,
            'status' => 'RECOVERY_SNAPSHOT_BLOCKED',
            'reason' => $reason,
            'identity' => $identity,
            'snapshot' => null,
            'classification' => [
                'decision' => 'STOP_AND_PRESERVE_GATE',
                'gate_release' => 'FORBIDDEN',
                'automatic_replay' => 'FORBIDDEN',
            ],
            'network_call' => 'NOT_PERFORMED',
            'mutation' => 'NOT_PERFORMED',
            'adapter_capability' => 'ABSENT',
            'execution_authorization' => 'NOT_GRANTED',
        ];
    }
}
