<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Throwable;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-AR04-272-88 — durable per-owner single-flight gate.
 *
 * The gate uses one versioned Memory Core record per owner and Memory Core
 * compareAndSwapRecord(). It deliberately has no automatic TTL takeover:
 * expiry cannot prove that a paused worker or remote request has stopped.
 * An unresolved dispatch therefore quarantines the owner until explicit,
 * evidence-backed human reconciliation.
 */
final class OwnerInFlightConcurrencyGateService
{
    public const SERVICE_ID = 'AL-AR04-272-88-GATE';
    public const RECORD_TYPE = 'owner_resolution_inflight_gate';
    public const NAMESPACE_PREFIX = 'analysis/owner_resolution_inflight_gate/';
    public const SCHEMA_VERSION = '1.0.0';

    private const MAX_CAS_RETRIES = 3;

    public function __construct(private readonly MemoryRepository $memory)
    {
    }

    public function acquire(
        string $ownerId,
        string $requestId,
        string $workerId,
        string $actor,
        string $now
    ): array {
        $this->validateIdentity($ownerId, $requestId, $workerId, $actor);
        $timestamp = $this->parseUtc($now)->format('Y-m-d\TH:i:s\Z');
        $recordId = $this->recordId($ownerId);
        $record = $this->memory->getRecord($recordId, 1);

        if ($record === null) {
            $initial = $this->initialContent($ownerId, $timestamp, $actor);
            try {
                $record = $this->memory->storeRecord([
                    'record_id' => $recordId,
                    'namespace' => self::NAMESPACE_PREFIX . $ownerId,
                    'record_type' => self::RECORD_TYPE,
                    'logical_key' => $ownerId,
                    'title' => 'Owner in-flight gate ' . $ownerId,
                    'content' => $initial,
                    'status' => 'candidate',
                    'created_by' => $actor,
                    'created_at' => $timestamp,
                    'change_reason' => 'initialize_owner_inflight_gate',
                ]);
            } catch (Throwable) {
                $record = $this->memory->getRecord($recordId);
                if ($record === null) {
                    return ['status' => 'GATE_INITIALIZATION_RACE_REQUIRES_REINSPECTION', 'permitted' => false];
                }
            }
        } else {
            $record = $this->memory->getRecord($recordId);
        }

        if ($record === null || !$this->verifyRecord($record, $ownerId)) {
            throw new InvalidArgumentException('AL27288_GATE_RECORD_INTEGRITY_FAILURE');
        }
        $state = $record['content'];
        if ($state['status'] === 'HELD') {
            return [
                'status' => 'OWNER_ALREADY_IN_FLIGHT',
                'permitted' => false,
                'owner_id' => $ownerId,
                'active_request_id' => $state['operation_id'],
                'active_worker_id' => $state['worker_id'],
                'phase' => $state['phase'],
                'fencing_token' => $state['fencing_token'],
                'automatic_takeover' => 'FORBIDDEN',
            ];
        }
        if ($state['fencing_token'] >= PHP_INT_MAX) {
            return [
                'status' => 'OWNER_GATE_FENCING_GENERATION_EXHAUSTED',
                'permitted' => false,
                'human_review' => 'REQUIRED',
            ];
        }
        if ($state['status'] === 'QUARANTINED') {
            return [
                'status' => 'OWNER_GATE_QUARANTINED',
                'permitted' => false,
                'owner_id' => $ownerId,
                'active_request_id' => $state['operation_id'],
                'phase' => $state['phase'],
                'fencing_token' => $state['fencing_token'],
                'human_reconciliation' => 'REQUIRED',
            ];
        }

        $next = $this->appendEvent($state, [
            'event_kind' => 'OWNER_GATE_ACQUIRED',
            'occurred_at' => $timestamp,
            'actor' => $actor,
            'request_id' => $requestId,
            'worker_id' => $workerId,
            'fencing_token' => $state['fencing_token'] + 1,
            'phase' => 'GATE_ACQUIRED',
            'status' => 'HELD',
        ]);
        $next['status'] = 'HELD';
        $next['operation_id'] = $requestId;
        $next['worker_id'] = $workerId;
        $next['fencing_token'] = $state['fencing_token'] + 1;
        $next['phase'] = 'GATE_ACQUIRED';
        $next['claimed_at'] = $timestamp;
        $next['attempt_intent_id'] = null;
        $next['attempt_outcome_id'] = null;
        $next['last_diagnostic'] = null;

        $saved = $this->memory->compareAndSwapRecord(
            $recordId,
            (int) $record['current_version'],
            $next,
            'acquire_owner_inflight_gate',
            $actor,
            null,
            $timestamp
        );
        if (($saved['status'] ?? null) !== 'CAS_UPDATED') {
            return [
                'status' => 'OWNER_GATE_ACQUIRE_RACE_LOST',
                'permitted' => false,
                'automatic_replay' => 'FORBIDDEN',
                'fresh_inspection_required' => true,
            ];
        }
        return [
            'status' => 'OWNER_GATE_ACQUIRED',
            'permitted' => true,
            'owner_id' => $ownerId,
            'request_id' => $requestId,
            'worker_id' => $workerId,
            'fencing_token' => $next['fencing_token'],
            'record_id' => $recordId,
            'record_version' => $saved['observed_version'],
            'phase' => 'GATE_ACQUIRED',
            'automatic_takeover' => 'FORBIDDEN',
        ];
    }

    public function transition(
        string $ownerId,
        string $requestId,
        int $fencingToken,
        string $expectedPhase,
        string $nextPhase,
        array $metadata,
        string $actor,
        string $now
    ): array {
        if (preg_match('/\A[a-z][a-z0-9._-]{1,63}\z/', $ownerId) !== 1
            || preg_match('/\Ar-[a-f0-9]{64}\z/', $requestId) !== 1
            || $fencingToken < 1 || trim($actor) === '') {
            throw new InvalidArgumentException('AL27288_TRANSITION_INPUT_INVALID');
        }
        $timestamp = $this->parseUtc($now)->format('Y-m-d\TH:i:s\Z');
        $recordId = $this->recordId($ownerId);
        for ($try = 0; $try < self::MAX_CAS_RETRIES; $try++) {
            $record = $this->memory->getRecord($recordId);
            if ($record === null || !$this->verifyRecord($record, $ownerId)) {
                throw new InvalidArgumentException('AL27288_GATE_RECORD_INTEGRITY_FAILURE');
            }
            $state = $record['content'];
            if ($state['status'] !== 'HELD'
                || $state['operation_id'] !== $requestId
                || $state['fencing_token'] !== $fencingToken) {
                return ['status' => 'GATE_FENCING_TOKEN_OR_OWNER_MISMATCH', 'permitted' => false];
            }
            if ($state['phase'] !== $expectedPhase) {
                return [
                    'status' => 'GATE_PHASE_CONFLICT',
                    'permitted' => false,
                    'observed_phase' => $state['phase'],
                    'expected_phase' => $expectedPhase,
                ];
            }
            if (!$this->isAllowedTransition($expectedPhase, $nextPhase)) {
                throw new InvalidArgumentException('AL27288_PHASE_TRANSITION_FORBIDDEN');
            }
            $next = $this->appendEvent($state, [
                'event_kind' => $nextPhase,
                'occurred_at' => $timestamp,
                'actor' => $actor,
                'request_id' => $requestId,
                'worker_id' => $state['worker_id'],
                'fencing_token' => $fencingToken,
                'phase' => $nextPhase,
                'metadata' => $metadata,
            ]);
            $next['phase'] = $nextPhase;
            if (isset($metadata['attempt_intent_id'])) $next['attempt_intent_id'] = $metadata['attempt_intent_id'];
            if (isset($metadata['attempt_outcome_id'])) $next['attempt_outcome_id'] = $metadata['attempt_outcome_id'];
            if (isset($metadata['diagnostic_code'])) $next['last_diagnostic'] = $metadata['diagnostic_code'];
            $saved = $this->memory->compareAndSwapRecord(
                $recordId, (int) $record['current_version'], $next,
                'owner_inflight_gate_transition_' . strtolower($nextPhase), $actor, null, $timestamp
            );
            if (($saved['status'] ?? null) === 'CAS_UPDATED') {
                return [
                    'status' => 'GATE_PHASE_RECORDED',
                    'owner_id' => $ownerId,
                    'request_id' => $requestId,
                    'fencing_token' => $fencingToken,
                    'phase' => $nextPhase,
                    'record_version' => $saved['observed_version'],
                ];
            }
            if (($saved['status'] ?? null) !== 'CAS_VERSION_CONFLICT') {
                return ['status' => 'GATE_TRANSITION_WRITE_FAILED', 'permitted' => false];
            }
        }
        return ['status' => 'GATE_TRANSITION_CONTENTION_REQUIRES_REINSPECTION', 'permitted' => false];
    }

    public function release(
        string $ownerId,
        string $requestId,
        int $fencingToken,
        string $actor,
        string $now
    ): array {
        $recordId = $this->recordId($ownerId);
        $record = $this->memory->getRecord($recordId);
        if ($record === null || !$this->verifyRecord($record, $ownerId)) {
            throw new InvalidArgumentException('AL27288_GATE_RECORD_INTEGRITY_FAILURE');
        }
        $state = $record['content'];
        if ($state['status'] !== 'HELD' || $state['operation_id'] !== $requestId
            || $state['fencing_token'] !== $fencingToken) {
            return ['status' => 'GATE_RELEASE_IDENTITY_MISMATCH', 'released' => false];
        }
        if (!in_array($state['phase'], [
            'CIRCUIT_OUTCOME_RECORDED',
            'ADMISSION_REJECTED',
            'ABANDONED_PRE_DISPATCH_HUMAN_VERIFIED',
        ], true)) {
            return [
                'status' => 'GATE_RELEASE_BLOCKED_UNSAFE_PHASE',
                'released' => false,
                'phase' => $state['phase'],
                'quarantine_required' => in_array($state['phase'], [
                    'ATTEMPT_INTENT_COMMITTED', 'REMOTE_CALL_STARTED', 'ATTEMPT_OUTCOME_UNKNOWN',
                ], true),
            ];
        }
        $timestamp = $this->parseUtc($now)->format('Y-m-d\TH:i:s\Z');
        $next = $this->appendEvent($state, [
            'event_kind' => 'OWNER_GATE_RELEASED',
            'occurred_at' => $timestamp,
            'actor' => $actor,
            'request_id' => $requestId,
            'worker_id' => $state['worker_id'],
            'fencing_token' => $fencingToken,
            'phase' => 'GATE_RELEASED',
        ]);
        $next['status'] = 'FREE';
        $next['phase'] = 'FREE';
        $next['last_operation_id'] = $requestId;
        $next['last_worker_id'] = $state['worker_id'];
        $next['last_fencing_token'] = $fencingToken;
        $next['operation_id'] = null;
        $next['worker_id'] = null;
        $next['claimed_at'] = null;
        $next['attempt_intent_id'] = null;
        $next['attempt_outcome_id'] = null;
        $saved = $this->memory->compareAndSwapRecord(
            $recordId, (int) $record['current_version'], $next,
            'release_owner_inflight_gate', $actor, null, $timestamp
        );
        return [
            'status' => ($saved['status'] ?? null) === 'CAS_UPDATED' ? 'OWNER_GATE_RELEASED' : 'GATE_RELEASE_RACE_LOST',
            'released' => ($saved['status'] ?? null) === 'CAS_UPDATED',
            'record_version' => $saved['observed_version'] ?? null,
        ];
    }

    public function quarantine(
        string $ownerId,
        string $requestId,
        int $fencingToken,
        string $reason,
        string $actor,
        string $now
    ): array {
        $recordId = $this->recordId($ownerId);
        $record = $this->memory->getRecord($recordId);
        if ($record === null || !$this->verifyRecord($record, $ownerId)) {
            throw new InvalidArgumentException('AL27288_GATE_RECORD_INTEGRITY_FAILURE');
        }
        $state = $record['content'];
        if ($state['status'] !== 'HELD' || $state['operation_id'] !== $requestId
            || $state['fencing_token'] !== $fencingToken) {
            return ['status' => 'GATE_QUARANTINE_IDENTITY_MISMATCH', 'quarantined' => false];
        }
        $timestamp = $this->parseUtc($now)->format('Y-m-d\TH:i:s\Z');
        $next = $this->appendEvent($state, [
            'event_kind' => 'OWNER_GATE_QUARANTINED',
            'occurred_at' => $timestamp,
            'actor' => $actor,
            'request_id' => $requestId,
            'worker_id' => $state['worker_id'],
            'fencing_token' => $fencingToken,
            'phase' => 'ATTEMPT_OUTCOME_UNKNOWN',
            'reason' => $reason,
        ]);
        $next['status'] = 'QUARANTINED';
        $next['phase_before_quarantine'] = $state['phase'];
        $next['phase'] = 'ATTEMPT_OUTCOME_UNKNOWN';
        $next['quarantine_reason'] = $reason;
        $saved = $this->memory->compareAndSwapRecord(
            $recordId, (int) $record['current_version'], $next,
            'quarantine_owner_inflight_gate', $actor, null, $timestamp
        );
        return [
            'status' => ($saved['status'] ?? null) === 'CAS_UPDATED' ? 'OWNER_GATE_QUARANTINED' : 'GATE_QUARANTINE_RACE_LOST',
            'quarantined' => ($saved['status'] ?? null) === 'CAS_UPDATED',
        ];
    }

    /**
     * Re-open a quarantined gate only after an exact immutable attempt outcome
     * is found and hash-verified in Memory Core.
     */
    public function restoreVerifiedOutcome(
        string $ownerId,
        string $requestId,
        int $fencingToken,
        string $actor,
        string $now
    ): array {
        $recordId = $this->recordId($ownerId);
        $record = $this->memory->getRecord($recordId);
        if ($record === null || !$this->verifyRecord($record, $ownerId)) {
            throw new InvalidArgumentException('AL27288_GATE_RECORD_INTEGRITY_FAILURE');
        }
        $state = $record['content'];
        if ($state['status'] !== 'QUARANTINED' || $state['operation_id'] !== $requestId
            || $state['fencing_token'] !== $fencingToken
            || !is_string($state['attempt_outcome_id'] ?? null)) {
            return ['status' => 'GATE_OUTCOME_RESTORE_IDENTITY_MISMATCH', 'restored' => false];
        }
        $outcome = $this->memory->getRecord($state['attempt_outcome_id'], 1);
        if ($outcome === null
            || ($outcome['record_type'] ?? null) !== BoundedResolutionAttemptController::OUTCOME_TYPE
            || ($outcome['namespace_key'] ?? null) !== BoundedResolutionAttemptController::MEMORY_NAMESPACE
            || ($outcome['version_no'] ?? null) !== 1
            || ($outcome['current_version'] ?? null) !== 1
            || ($outcome['content']['intent_id'] ?? null) !== $state['attempt_intent_id']
            || !in_array($outcome['content']['decision'] ?? null, ['SUCCEEDED', 'RETRY_SCHEDULED', 'TERMINAL_FAILURE'], true)) {
            return ['status' => 'GATE_OUTCOME_NOT_VERIFIED', 'restored' => false];
        }
        $hash = hash('sha256', MemoryRepository::encodeCanonical($outcome['content']));
        if (!hash_equals((string) ($outcome['content_hash'] ?? ''), $hash)) {
            return ['status' => 'GATE_OUTCOME_HASH_MISMATCH', 'restored' => false];
        }
        $timestamp = $this->parseUtc($now)->format('Y-m-d\TH:i:s\Z');
        $next = $this->appendEvent($state, [
            'event_kind' => 'VERIFIED_OUTCOME_RESTORED_FROM_QUARANTINE',
            'occurred_at' => $timestamp,
            'actor' => $actor,
            'request_id' => $requestId,
            'worker_id' => $state['worker_id'],
            'fencing_token' => $fencingToken,
            'phase' => 'ATTEMPT_OUTCOME_COMMITTED',
            'verified_outcome_record_id' => $state['attempt_outcome_id'],
            'verified_outcome_hash' => $hash,
        ]);
        $next['status'] = 'HELD';
        $next['phase'] = 'ATTEMPT_OUTCOME_COMMITTED';
        $saved = $this->memory->compareAndSwapRecord(
            $recordId, (int) $record['current_version'], $next,
            'restore_verified_attempt_outcome', $actor, null, $timestamp
        );
        return [
            'status' => ($saved['status'] ?? null) === 'CAS_UPDATED' ? 'GATE_OUTCOME_RESTORED' : 'GATE_OUTCOME_RESTORE_RACE_LOST',
            'restored' => ($saved['status'] ?? null) === 'CAS_UPDATED',
        ];
    }

    /**
     * Human-supervised release for a process proven terminated before any
     * attempt intent existed. No timestamp expiry alone can satisfy this.
     */
    public function resolvePreDispatchAbandonment(
        string $ownerId,
        string $requestId,
        int $fencingToken,
        array $evidence,
        string $actor,
        string $now
    ): array {
        if (($evidence['worker_terminated'] ?? false) !== true
            || ($evidence['dispatch_absence_verified'] ?? false) !== true
            || !is_string($evidence['termination_reference'] ?? null)
            || trim($evidence['termination_reference']) === ''
            || strlen($evidence['termination_reference']) > 512) {
            throw new InvalidArgumentException('AL27288_PRE_DISPATCH_EVIDENCE_INCOMPLETE');
        }
        $recordId = $this->recordId($ownerId);
        $record = $this->memory->getRecord($recordId);
        if ($record === null || !$this->verifyRecord($record, $ownerId)) {
            throw new InvalidArgumentException('AL27288_GATE_RECORD_INTEGRITY_FAILURE');
        }
        $state = $record['content'];
        if (!in_array($state['status'], ['HELD', 'QUARANTINED'], true)
            || $state['operation_id'] !== $requestId
            || $state['fencing_token'] !== $fencingToken
            || !in_array($state['phase'], [
                'GATE_ACQUIRED', 'BUDGET_RESERVED', 'CIRCUIT_AUTHORIZATION_STARTED', 'CIRCUIT_AUTHORIZED', 'ATTEMPT_OUTCOME_UNKNOWN',
            ], true)) {
            return ['status' => 'GATE_PRE_DISPATCH_RESOLUTION_NOT_APPLICABLE', 'released' => false];
        }
        $intentId = $state['attempt_intent_id'] ?? null;
        if (is_string($intentId) && $this->memory->getRecord($intentId, 1) !== null) {
            return [
                'status' => 'ATTEMPT_INTENT_EXISTS_PRE_DISPATCH_RELEASE_FORBIDDEN',
                'released' => false,
                'human_review' => 'REQUIRED',
            ];
        }
        $timestamp = $this->parseUtc($now)->format('Y-m-d\TH:i:s\Z');
        $next = $this->appendEvent($state, [
            'event_kind' => 'PRE_DISPATCH_ABANDONMENT_HUMAN_VERIFIED',
            'occurred_at' => $timestamp,
            'actor' => $actor,
            'request_id' => $requestId,
            'worker_id' => $state['worker_id'],
            'fencing_token' => $fencingToken,
            'phase' => 'ABANDONED_PRE_DISPATCH_HUMAN_VERIFIED',
            'evidence' => $evidence,
        ]);
        $next['status'] = 'HELD';
        $next['phase'] = 'ABANDONED_PRE_DISPATCH_HUMAN_VERIFIED';
        $saved = $this->memory->compareAndSwapRecord(
            $recordId, (int) $record['current_version'], $next,
            'human_verify_pre_dispatch_abandonment', $actor, null, $timestamp
        );
        if (($saved['status'] ?? null) !== 'CAS_UPDATED') {
            return ['status' => 'GATE_PRE_DISPATCH_RESOLUTION_RACE_LOST', 'released' => false];
        }
        return $this->release($ownerId, $requestId, $fencingToken, $actor, $timestamp);
    }

    public function inspect(string $ownerId): array
    {
        $record = $this->memory->getRecord($this->recordId($ownerId));
        if ($record === null) return ['status' => 'GATE_NOT_INITIALIZED', 'owner_id' => $ownerId];
        if (!$this->verifyRecord($record, $ownerId)) {
            return ['status' => 'GATE_INTEGRITY_FAILURE', 'owner_id' => $ownerId];
        }
        return [
            'status' => 'GATE_STATE_VERIFIED',
            'owner_id' => $ownerId,
            'gate_status' => $record['content']['status'],
            'phase' => $record['content']['phase'],
            'phase_before_quarantine' => $record['content']['phase_before_quarantine'] ?? null,
            'operation_id' => $record['content']['operation_id'],
            'worker_id' => $record['content']['worker_id'],
            'fencing_token' => $record['content']['fencing_token'],
            'record_version' => $record['current_version'],
            'journal_sequence' => $record['content']['journal_sequence'],
            'journal_head_hash' => $record['content']['journal_head_hash'],
            'attempt_intent_id' => $record['content']['attempt_intent_id'],
            'attempt_outcome_id' => $record['content']['attempt_outcome_id'],
            'automatic_expiry_release' => 'FORBIDDEN',
        ];
    }

    private function initialContent(string $ownerId, string $now, string $actor): array
    {
        $state = [
            'schema_version' => self::SCHEMA_VERSION,
            'service_id' => self::SERVICE_ID,
            'owner_id' => $ownerId,
            'status' => 'FREE',
            'phase' => 'FREE',
            'fencing_token' => 0,
            'operation_id' => null,
            'worker_id' => null,
            'claimed_at' => null,
            'attempt_intent_id' => null,
            'attempt_outcome_id' => null,
            'last_operation_id' => null,
            'last_worker_id' => null,
            'last_fencing_token' => 0,
            'last_diagnostic' => null,
            'quarantine_reason' => null,
            'journal_sequence' => 0,
            'journal_head_hash' => str_repeat('0', 64),
            'last_event' => null,
            'created_at' => $now,
            'created_by' => $actor,
            'automatic_expiry_release' => 'FORBIDDEN',
        ];
        return $this->appendEvent($state, [
            'event_kind' => 'GATE_INITIALIZED',
            'occurred_at' => $now,
            'actor' => $actor,
            'request_id' => null,
            'phase' => 'FREE',
        ]);
    }

    private function appendEvent(array $state, array $event): array
    {
        $sequence = (int) $state['journal_sequence'] + 1;
        $event['sequence'] = $sequence;
        $event['previous_hash'] = $state['journal_head_hash'];
        $event['event_id'] = 'OIGE-' . hash('sha256', $state['owner_id'] . ':' . $sequence . ':' . ($event['event_kind'] ?? 'UNKNOWN'));
        $hash = hash('sha256', MemoryRepository::encodeCanonical($event));
        $state['journal_sequence'] = $sequence;
        $state['journal_head_hash'] = $hash;
        $state['last_event'] = $event + ['event_hash' => $hash];
        return $state;
    }

    private function verifyRecord(array $record, string $ownerId): bool
    {
        if (($record['record_type'] ?? null) !== self::RECORD_TYPE
            || ($record['namespace_key'] ?? null) !== self::NAMESPACE_PREFIX . $ownerId
            || ($record['version_no'] ?? null) !== ($record['current_version'] ?? null)
            || ($record['content']['owner_id'] ?? null) !== $ownerId
            || !is_int($record['content']['fencing_token'] ?? null)
            || !is_int($record['content']['journal_sequence'] ?? null)
            || !is_string($record['content']['journal_head_hash'] ?? null)) {
            return false;
        }

        $versions = $this->memory->listRecordVersionsByType(self::RECORD_TYPE, self::NAMESPACE_PREFIX . $ownerId, 10000);
        if (count($versions) < 1 || count($versions) >= 10000) return false;
        $expectedSequence = 0;
        $previousHash = str_repeat('0', 64);
        $lastVersion = null;
        foreach ($versions as $meta) {
            if (($meta['record_id'] ?? null) !== $this->recordId($ownerId)
                || ($meta['version_no'] ?? null) !== $expectedSequence + 1
                || ($meta['current_version'] ?? null) !== ($record['current_version'] ?? null)) {
                return false;
            }
            $version = $this->memory->getRecord($this->recordId($ownerId), (int) $meta['version_no']);
            if ($version === null
                || ($version['record_type'] ?? null) !== self::RECORD_TYPE
                || ($version['namespace_key'] ?? null) !== self::NAMESPACE_PREFIX . $ownerId) {
                return false;
            }
            $contentHash = hash('sha256', MemoryRepository::encodeCanonical($version['content']));
            if (!hash_equals((string) ($meta['content_hash'] ?? ''), $contentHash)
                || !hash_equals((string) ($version['content_hash'] ?? ''), $contentHash)) {
                return false;
            }
            $event = $version['content']['last_event'] ?? null;
            if (!is_array($event)
                || ($event['sequence'] ?? null) !== $expectedSequence + 1
                || ($event['previous_hash'] ?? null) !== $previousHash
                || ($event['event_id'] ?? null) !== 'OIGE-' . hash(
                    'sha256',
                    $ownerId . ':' . ($expectedSequence + 1) . ':' . ($event['event_kind'] ?? 'UNKNOWN')
                )) {
                return false;
            }
            $eventHash = $event['event_hash'] ?? null;
            if (!is_string($eventHash)) return false;
            unset($event['event_hash']);
            $calculatedEventHash = hash('sha256', MemoryRepository::encodeCanonical($event));
            if (!hash_equals($eventHash, $calculatedEventHash)
                || !hash_equals((string) ($version['content']['journal_head_hash'] ?? ''), $eventHash)
                || ($version['content']['journal_sequence'] ?? null) !== $expectedSequence + 1) {
                return false;
            }
            $previousHash = $eventHash;
            $expectedSequence++;
            $lastVersion = $version;
        }
        if ($lastVersion === null
            || ($lastVersion['content_hash'] ?? null) !== ($record['content_hash'] ?? null)
            || ($lastVersion['current_version'] ?? null) !== ($record['current_version'] ?? null)) {
            return false;
        }

        $current = $record['content'];
        $lastEvent = $current['last_event'];
        $eventKind = $lastEvent['event_kind'] ?? null;
        if ($eventKind === 'GATE_INITIALIZED') {
            return ($current['status'] ?? null) === 'FREE'
                && ($current['phase'] ?? null) === 'FREE'
                && ($current['operation_id'] ?? null) === null
                && ($current['fencing_token'] ?? null) === 0;
        }
        if ($eventKind === 'OWNER_GATE_RELEASED') {
            return ($current['status'] ?? null) === 'FREE'
                && ($current['phase'] ?? null) === 'FREE'
                && ($current['operation_id'] ?? null) === null
                && ($current['last_operation_id'] ?? null) === ($lastEvent['request_id'] ?? null)
                && ($current['last_fencing_token'] ?? null) === ($lastEvent['fencing_token'] ?? null)
                && ($current['fencing_token'] ?? null) === ($lastEvent['fencing_token'] ?? null);
        }
        if ($eventKind === 'OWNER_GATE_QUARANTINED') {
            return ($current['status'] ?? null) === 'QUARANTINED'
                && ($current['phase'] ?? null) === 'ATTEMPT_OUTCOME_UNKNOWN'
                && ($current['operation_id'] ?? null) === ($lastEvent['request_id'] ?? null)
                && ($current['fencing_token'] ?? null) === ($lastEvent['fencing_token'] ?? null);
        }
        return ($current['status'] ?? null) === 'HELD'
            && ($current['phase'] ?? null) === ($lastEvent['phase'] ?? null)
            && ($current['operation_id'] ?? null) === ($lastEvent['request_id'] ?? null)
            && ($current['worker_id'] ?? null) === ($lastEvent['worker_id'] ?? null)
            && ($current['fencing_token'] ?? null) === ($lastEvent['fencing_token'] ?? null);
    }

    private function isAllowedTransition(string $from, string $to): bool
    {
        $allowed = [
            'GATE_ACQUIRED' => ['BUDGET_RESERVED', 'ADMISSION_REJECTED', 'CIRCUIT_AUTHORIZED', 'ABANDONED_PRE_DISPATCH_HUMAN_VERIFIED'],
            'BUDGET_RESERVED' => ['CIRCUIT_AUTHORIZATION_STARTED', 'ADMISSION_REJECTED', 'ABANDONED_PRE_DISPATCH_HUMAN_VERIFIED'],
            'CIRCUIT_AUTHORIZATION_STARTED' => ['CIRCUIT_AUTHORIZED', 'ADMISSION_REJECTED', 'ABANDONED_PRE_DISPATCH_HUMAN_VERIFIED'],
            'CIRCUIT_AUTHORIZED' => ['ATTEMPT_INTENT_COMMITTED', 'ADMISSION_REJECTED', 'ABANDONED_PRE_DISPATCH_HUMAN_VERIFIED'],
            'ATTEMPT_INTENT_COMMITTED' => ['REMOTE_CALL_STARTED', 'ATTEMPT_OUTCOME_COMMITTED', 'ATTEMPT_OUTCOME_UNKNOWN'],
            'REMOTE_CALL_STARTED' => ['ATTEMPT_OUTCOME_COMMITTED', 'ATTEMPT_OUTCOME_UNKNOWN'],
            'ATTEMPT_OUTCOME_COMMITTED' => ['CIRCUIT_OUTCOME_RECORDED', 'ATTEMPT_OUTCOME_UNKNOWN'],
            'CIRCUIT_OUTCOME_RECORDED' => ['GATE_RELEASED'],
            'ADMISSION_REJECTED' => ['GATE_RELEASED'],
            'ABANDONED_PRE_DISPATCH_HUMAN_VERIFIED' => ['GATE_RELEASED'],
        ];
        return in_array($to, $allowed[$from] ?? [], true);
    }

    private function validateIdentity(string $ownerId, string $requestId, string $workerId, string $actor): void
    {
        if (preg_match('/\A[a-z][a-z0-9._-]{1,63}\z/', $ownerId) !== 1
            || preg_match('/\Ar-[a-f0-9]{64}\z/', $requestId) !== 1
            || preg_match('/\A[a-zA-Z0-9._:-]{1,128}\z/', $workerId) !== 1
            || trim($actor) === '' || strlen($actor) > 256) {
            throw new InvalidArgumentException('AL27288_GATE_IDENTITY_INVALID');
        }
    }

    private function recordId(string $ownerId): string
    {
        return 'OIG-' . hash('sha256', $ownerId);
    }

    private function parseUtc(string $value): DateTimeImmutable
    {
        if (preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z\z/', $value) !== 1) {
            throw new InvalidArgumentException('AL27288_TIMESTAMP_INVALID');
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i:s\Z', $value, new DateTimeZone('UTC'));
        $errors = DateTimeImmutable::getLastErrors();
        if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $date->format('Y-m-d\TH:i:s\Z') !== $value) {
            throw new InvalidArgumentException('AL27288_TIMESTAMP_INVALID');
        }
        return $date;
    }
}
