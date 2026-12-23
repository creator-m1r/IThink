<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Throwable;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-AR04-272-86 — owner-isolated, append-only circuit breaker state machine.
 *
 * The service is a deterministic state coordinator, not a network client or
 * scheduler. Callers must invoke authorize() before an owner request and
 * recordOutcome() after it. Memory Core sequence IDs serialize state writes:
 * concurrent writers for the same sequence cannot create divergent branches.
 */
final class OwnerCircuitBreakerStateService
{
    public const SERVICE_ID = 'AL-AR04-272-86';
    public const EVENT_TYPE = 'owner_circuit_breaker_event';
    public const MEMORY_NAMESPACE_PREFIX = 'analysis/owner_circuit_breakers/';
    public const SCHEMA_VERSION = '1.0.0';

    private const RETRYABLE_FAILURES = [
        'OWNER_UNREACHABLE',
        'TIMEOUT',
        'TEMPORARILY_UNAVAILABLE',
        'HTTP_429',
        'HTTP_5XX',
        'CONNECTION_RESET',
    ];

    private const MAX_HISTORY_EVENTS = 1000;
    private const MAX_FAILURE_THRESHOLD = 10;
    private const MAX_OPEN_SECONDS = 86400;
    private const MAX_PROBES = 5;

    public function __construct(private readonly MemoryRepository $memory)
    {
    }

    /**
     * Ask permission before calling the external owner.
     *
     * @return array<string,mixed>
     */
    public function authorize(
        string $ownerId,
        string $requestId,
        string $actor,
        string $now,
        array $policy = []
    ): array {
        $this->assertOwnerAndRequest($ownerId, $requestId, $actor);
        $nowUtc = $this->parseUtc($now);
        $p = $this->normalizePolicy($policy);
        $state = $this->readState($ownerId);
        $this->assertPolicyCompatibility($state, $p);

        if ($state['state'] === 'OPEN') {
            $openUntil = $this->parseUtc((string) $state['open_until']);
            if ($nowUtc < $openUntil) {
                return $this->authorizationResult('BLOCKED_OPEN', $ownerId, $state, null);
            }
            $state = $this->appendEvent($ownerId, $state, [
                'event_kind' => 'HALF_OPEN_ENTERED',
                'occurred_at' => $nowUtc->format('Y-m-d\TH:i:s\Z'),
                'actor' => $actor,
                'request_id' => null,
                'state' => 'HALF_OPEN',
                'consecutive_failures' => 0,
                'half_open_successes' => 0,
                'probe_claims' => [],
                'opened_at' => $state['opened_at'],
                'open_until' => $state['open_until'],
                'open_count' => $state['open_count'],
                'diagnostic_code' => 'OPEN_COOLDOWN_ELAPSED',
                'manual_override' => null,
                'policy' => $p,
            ]);
        }

        if ($state['state'] === 'HALF_OPEN') {
            foreach ($state['probe_claims'] as $claim) {
                if (($claim['request_id'] ?? null) === $requestId) {
                    $status = ($claim['status'] ?? 'CLAIMED') === 'CLAIMED'
                        ? 'BLOCKED_PROBE_OUTCOME_UNKNOWN'
                        : 'BLOCKED_PROBE_ALREADY_COMPLETED';
                    return $this->authorizationResult($status, $ownerId, $state, $requestId);
                }
            }
            if (count($state['probe_claims']) >= $p['half_open_max_probes']) {
                return $this->authorizationResult('BLOCKED_HALF_OPEN_PROBE_LIMIT', $ownerId, $state, null);
            }
            $slot = count($state['probe_claims']) + 1;
            $claims = $state['probe_claims'];
            $claims[] = [
                'slot' => $slot,
                'request_id' => $requestId,
                'claimed_at' => $nowUtc->format('Y-m-d\TH:i:s\Z'),
                'claimed_by' => $actor,
                'status' => 'CLAIMED',
            ];
            $state = $this->appendEvent($ownerId, $state, [
                'event_kind' => 'HALF_OPEN_PROBE_CLAIMED',
                'occurred_at' => $nowUtc->format('Y-m-d\TH:i:s\Z'),
                'actor' => $actor,
                'request_id' => $requestId,
                'state' => 'HALF_OPEN',
                'consecutive_failures' => $state['consecutive_failures'],
                'half_open_successes' => $state['half_open_successes'],
                'probe_claims' => $claims,
                'opened_at' => $state['opened_at'],
                'open_until' => $state['open_until'],
                'open_count' => $state['open_count'],
                'diagnostic_code' => 'HALF_OPEN_PROBE_SLOT_RESERVED',
                'manual_override' => null,
                'policy' => $p,
            ]);
            return $this->authorizationResult('PERMITTED_HALF_OPEN_PROBE', $ownerId, $state, $requestId);
        }

        if (in_array($requestId, $state['processed_request_ids'], true)
            || in_array($requestId, $state['authorized_request_ids'], true)) {
            return $this->authorizationResult('BLOCKED_REQUEST_ALREADY_AUTHORIZED_OR_PROCESSED', $ownerId, $state, $requestId);
        }
        $authorized = array_slice(
            array_merge($state['authorized_request_ids'], [$requestId]),
            -self::MAX_HISTORY_EVENTS
        );
        $state = $this->appendEvent($ownerId, $state, [
            'event_kind' => 'CLOSED_REQUEST_AUTHORIZED',
            'occurred_at' => $nowUtc->format('Y-m-d\\TH:i:s\\Z'),
            'actor' => $actor,
            'request_id' => $requestId,
            'state' => 'CLOSED',
            'consecutive_failures' => $state['consecutive_failures'],
            'half_open_successes' => $state['half_open_successes'],
            'probe_claims' => $state['probe_claims'],
            'processed_request_ids' => $state['processed_request_ids'],
            'authorized_request_ids' => $authorized,
            'opened_at' => $state['opened_at'],
            'open_until' => $state['open_until'],
            'open_count' => $state['open_count'],
            'diagnostic_code' => 'CLOSED_STATE_REQUEST_ADMITTED',
            'manual_override' => null,
            'policy' => $p,
        ]);
        return $this->authorizationResult('PERMITTED_CLOSED', $ownerId, $state, $requestId);
    }

    /**
     * Record the result of a previously permitted request.
     *
     * Success is a transport-level exact read that has already passed AL-272-84
     * envelope and identity checks. This service does not validate scientific
     * content or authorize its promotion.
     *
     * @return array<string,mixed>
     */
    public function recordOutcome(
        string $ownerId,
        string $requestId,
        bool $success,
        ?string $diagnosticCode,
        string $actor,
        string $now,
        array $policy = []
    ): array {
        $this->assertOwnerAndRequest($ownerId, $requestId, $actor);
        $nowUtc = $this->parseUtc($now);
        $p = $this->normalizePolicy($policy);
        $state = $this->readState($ownerId);
        $this->assertPolicyCompatibility($state, $p);
        if (in_array($requestId, $state['processed_request_ids'], true)) {
            throw new InvalidArgumentException('AL27286_DUPLICATE_OUTCOME_REQUEST_ID');
        }

        if ($state['state'] === 'CLOSED'
            && !in_array($requestId, $state['authorized_request_ids'], true)) {
            throw new InvalidArgumentException('AL27286_REQUEST_NOT_AUTHORIZED');
        }

        if ($state['state'] === 'HALF_OPEN') {
            $claimed = false;
            foreach ($state['probe_claims'] as $claim) {
                if (($claim['request_id'] ?? null) === $requestId) {
                    $claimed = true;
                    break;
                }
            }
            if (!$claimed) {
                throw new InvalidArgumentException('AL27286_HALF_OPEN_PROBE_NOT_CLAIMED');
            }
        }

        if (!$success && ($diagnosticCode === null
            || !in_array($diagnosticCode, self::RETRYABLE_FAILURES, true))) {
            $ignored = [
                'event_kind' => 'NON_AVAILABILITY_FAILURE_IGNORED',
                'occurred_at' => $nowUtc->format('Y-m-d\TH:i:s\Z'),
                'actor' => $actor,
                'request_id' => $requestId,
                'state' => $state['state'],
                'consecutive_failures' => $state['consecutive_failures'],
                'half_open_successes' => $state['half_open_successes'],
                'probe_claims' => $state['state'] === 'HALF_OPEN'
                    ? $this->completeClaim($state['probe_claims'], $requestId, 'COMPLETED_NON_AVAILABILITY')
                    : $state['probe_claims'],
                'opened_at' => $state['opened_at'],
                'open_until' => $state['open_until'],
                'open_count' => $state['open_count'],
                'diagnostic_code' => $diagnosticCode ?? 'UNCLASSIFIED_FAILURE',
                'manual_override' => null,
                'policy' => $p,
                'processed_request_ids' => array_slice(
                    array_merge($state['processed_request_ids'], [$requestId]),
                    -self::MAX_HISTORY_EVENTS
                ),
            ];
            $savedIgnored = $this->appendEvent($ownerId, $state, $ignored);
            return [
                'status' => 'OUTCOME_NOT_COUNTED_AS_AVAILABILITY_FAILURE',
                'owner_id' => $ownerId,
                'request_id' => $requestId,
                'event_id' => $savedIgnored['head_event_id'],
                'diagnostic_code' => $diagnosticCode ?? 'UNCLASSIFIED_FAILURE',
                'state' => $savedIgnored['state'],
                'availability_failure_counted' => false,
                'scientific_validation' => 'NOT_PERFORMED',
            ];
        }

        $eventKind = $success ? 'REQUEST_SUCCEEDED' : 'REQUEST_FAILED';
        $next = [
            'event_kind' => $eventKind,
            'occurred_at' => $nowUtc->format('Y-m-d\TH:i:s\Z'),
            'actor' => $actor,
            'request_id' => $requestId,
            'state' => $state['state'],
            'consecutive_failures' => $state['consecutive_failures'],
            'half_open_successes' => $state['half_open_successes'],
            'probe_claims' => $state['probe_claims'],
            'opened_at' => $state['opened_at'],
            'open_until' => $state['open_until'],
            'open_count' => $state['open_count'],
            'diagnostic_code' => $success ? null : $diagnosticCode,
            'manual_override' => null,
            'policy' => $p,
        ];

        if ($state['state'] === 'HALF_OPEN') {
            if (!$success) {
                $next['state'] = 'OPEN';
                $next['consecutive_failures'] = 0;
                $next['half_open_successes'] = 0;
                $next['probe_claims'] = [];
                $next['open_count'] = $state['open_count'] + 1;
                $duration = $this->openDuration($p, $next['open_count']);
                $next['opened_at'] = $nowUtc->format('Y-m-d\TH:i:s\Z');
                $next['open_until'] = $nowUtc->modify('+' . $duration . ' seconds')->format('Y-m-d\TH:i:s\Z');
                $next['event_kind'] = 'HALF_OPEN_FAILED_REOPENED';
            } else {
                $next['half_open_successes'] = $state['half_open_successes'] + 1;
                $next['probe_claims'] = $this->completeClaim($state['probe_claims'], $requestId, 'COMPLETED_SUCCESS');
                if ($next['half_open_successes'] >= $p['half_open_successes_to_close']) {
                    $next['state'] = 'CLOSED';
                    $next['consecutive_failures'] = 0;
                    $next['half_open_successes'] = 0;
                    $next['probe_claims'] = [];
                    $next['opened_at'] = null;
                    $next['open_until'] = null;
                    $next['open_count'] = 0;
                    $next['event_kind'] = 'HALF_OPEN_RECOVERY_CONFIRMED';
                } else {
                    $next['event_kind'] = 'HALF_OPEN_PROBE_SUCCEEDED';
                }
            }
        } elseif ($state['state'] === 'CLOSED') {
            if ($success) {
                $next['consecutive_failures'] = 0;
            } else {
                $next['consecutive_failures'] = $state['consecutive_failures'] + 1;
                if ($next['consecutive_failures'] >= $p['failure_threshold']) {
                    $next['state'] = 'OPEN';
                    $next['open_count'] = $state['open_count'] + 1;
                    $duration = $this->openDuration($p, $next['open_count']);
                    $next['opened_at'] = $nowUtc->format('Y-m-d\TH:i:s\Z');
                    $next['open_until'] = $nowUtc->modify('+' . $duration . ' seconds')->format('Y-m-d\TH:i:s\Z');
                    $next['event_kind'] = 'FAILURE_THRESHOLD_OPENED';
                }
            }
        } else {
            return [
                'status' => 'OUTCOME_IGNORED_CIRCUIT_OPEN',
                'owner_id' => $ownerId,
                'request_id' => $requestId,
                'state' => $state['state'],
                'scientific_validation' => 'NOT_PERFORMED',
            ];
        }

        $next['diagnostic_code'] = $success ? null : $diagnosticCode;
        $next['processed_request_ids'] = array_slice(
            array_merge($state['processed_request_ids'], [$requestId]),
            -self::MAX_HISTORY_EVENTS
        );
        $saved = $this->appendEvent($ownerId, $state, $next);
        return [
            'status' => 'OUTCOME_RECORDED',
            'owner_id' => $ownerId,
            'request_id' => $requestId,
            'event_id' => $saved['head_event_id'],
            'event_kind' => $next['event_kind'],
            'state' => $saved['state'],
            'consecutive_failures' => $saved['consecutive_failures'],
            'open_until' => $saved['open_until'],
            'availability_failure_counted' => !$success,
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
        ];
    }

    /**
     * Human-authorized manual closure. This is an auditable override, not proof
     * that the remote owner is healthy; a subsequent controlled probe is still
     * required before the application should rely on that owner.
     *
     * @return array<string,mixed>
     */
    public function manualClose(
        string $ownerId,
        string $overrideId,
        string $actor,
        string $reason,
        string $now
    ): array {
        $this->assertOwnerAndRequest($ownerId, $overrideId, $actor);
        if (trim($reason) === '' || strlen($reason) > 2000) {
            throw new InvalidArgumentException('AL27286_MANUAL_OVERRIDE_REASON_INVALID');
        }
        $nowUtc = $this->parseUtc($now);
        $state = $this->readState($ownerId);
        if (in_array($overrideId, $state['processed_request_ids'], true)) {
            throw new InvalidArgumentException('AL27286_DUPLICATE_MANUAL_OVERRIDE_ID');
        }
        $saved = $this->appendEvent($ownerId, $state, [
            'event_kind' => 'HUMAN_MANUAL_CLOSE',
            'occurred_at' => $nowUtc->format('Y-m-d\TH:i:s\Z'),
            'actor' => $actor,
            'request_id' => null,
            'state' => 'CLOSED',
            'consecutive_failures' => 0,
            'half_open_successes' => 0,
            'probe_claims' => [],
            'processed_request_ids' => array_slice(
                array_merge($state['processed_request_ids'], [$overrideId]),
                -self::MAX_HISTORY_EVENTS
            ),
            'policy' => $state['policy'],
            'opened_at' => null,
            'open_until' => null,
            'open_count' => 0,
            'diagnostic_code' => 'HUMAN_OVERRIDE',
            'manual_override' => [
                'override_id' => $overrideId,
                'reason' => $reason,
                'authorized_by' => $actor,
                'occurred_at' => $nowUtc->format('Y-m-d\TH:i:s\Z'),
                'health_verified' => false,
            ],
        ]);
        return [
            'status' => 'MANUAL_CLOSE_RECORDED',
            'owner_id' => $ownerId,
            'state' => $saved['state'],
            'event_id' => $saved['head_event_id'],
            'health_verified' => false,
            'human_authority' => 'RECORDED',
        ];
    }

    /** @return array<string,mixed> */
    /**
     * Cancel a CLOSED-state permit only after the caller has independently
     * verified that no attempt intent was committed and the worker is stopped.
     */
    public function cancelUnusedAuthorization(
        string $ownerId,
        string $requestId,
        string $actor,
        string $reason,
        string $now,
        array $policy = []
    ): array {
        $this->assertOwnerAndRequest($ownerId, $requestId, $actor);
        if (trim($reason) === '') throw new InvalidArgumentException('AL27286_CANCELLATION_REASON_REQUIRED');
        $timestamp = $this->parseUtc($now);
        $p = $this->normalizePolicy($policy);
        $state = $this->readState($ownerId);
        $this->assertPolicyCompatibility($state, $p);
        if ($state['state'] !== 'CLOSED'
            || in_array($requestId, $state['processed_request_ids'], true)) {
            return ['status' => 'UNUSED_AUTHORIZATION_NOT_CANCELLABLE', 'cancelled' => false];
        }
        if (!in_array($requestId, $state['authorized_request_ids'], true)) {
            return [
                'status' => 'NO_CLOSED_AUTHORIZATION_TO_CANCEL',
                'cancelled' => true,
                'no_op' => true,
                'owner_id' => $ownerId,
                'request_id' => $requestId,
            ];
        }
        $authorized = array_values(array_filter(
            $state['authorized_request_ids'],
            static fn (string $id): bool => $id !== $requestId
        ));
        $cancelled = array_slice(array_merge($state['cancelled_request_ids'], [$requestId]), -self::MAX_HISTORY_EVENTS);
        $saved = $this->appendEvent($ownerId, $state, [
            'event_kind' => 'CLOSED_AUTHORIZATION_CANCELLED_PRE_DISPATCH',
            'occurred_at' => $timestamp->format('Y-m-d\TH:i:s\Z'),
            'actor' => $actor,
            'request_id' => $requestId,
            'state' => 'CLOSED',
            'consecutive_failures' => $state['consecutive_failures'],
            'half_open_successes' => $state['half_open_successes'],
            'probe_claims' => $state['probe_claims'],
            'processed_request_ids' => $state['processed_request_ids'],
            'authorized_request_ids' => $authorized,
            'cancelled_request_ids' => $cancelled,
            'opened_at' => $state['opened_at'],
            'open_until' => $state['open_until'],
            'open_count' => $state['open_count'],
            'diagnostic_code' => 'PRE_DISPATCH_ABANDONMENT:' . substr(hash('sha256', $reason), 0, 16),
            'manual_override' => null,
            'policy' => $p,
        ]);
        return [
            'status' => 'UNUSED_AUTHORIZATION_CANCELLED',
            'cancelled' => true,
            'event_id' => $saved['head_event_id'],
            'owner_id' => $ownerId,
            'request_id' => $requestId,
        ];
    }

    public function hasRecordedOutcome(string $ownerId, string $requestId): bool
    {
        $state = $this->readState($ownerId);
        return in_array($requestId, $state['processed_request_ids'], true);
    }

    public function inspect(string $ownerId): array
    {
        $this->assertOwnerAndRequest($ownerId, 'inspect', 'system');
        $state = $this->readState($ownerId);
        return [
            'owner_id' => $ownerId,
            'state' => $state['state'],
            'sequence' => $state['sequence'],
            'head_event_id' => $state['head_event_id'],
            'consecutive_failures' => $state['consecutive_failures'],
            'half_open_successes' => $state['half_open_successes'],
            'half_open_probe_claims' => count($state['probe_claims']),
            'opened_at' => $state['opened_at'],
            'open_until' => $state['open_until'],
            'open_count' => $state['open_count'],
            'history_integrity' => 'VERIFIED',
        ];
    }

    /** @return array<string,mixed> */
    private function readState(string $ownerId): array
    {
        $namespace = self::MEMORY_NAMESPACE_PREFIX . $ownerId;
        $versions = $this->memory->listRecordVersionsByType(self::EVENT_TYPE, $namespace, self::MAX_HISTORY_EVENTS + 1);
        if (count($versions) > self::MAX_HISTORY_EVENTS) {
            throw new InvalidArgumentException('AL27286_HISTORY_BUDGET_EXCEEDED');
        }

        $events = [];
        foreach ($versions as $meta) {
            if (($meta['version_no'] ?? null) !== 1 || ($meta['current_version'] ?? null) !== 1) {
                throw new InvalidArgumentException('AL27286_EVENT_MUTABILITY_VIOLATION');
            }
            $record = $this->memory->getRecord((string) $meta['record_id'], 1);
            if ($record === null
                || ($record['record_type'] ?? null) !== self::EVENT_TYPE
                || ($record['namespace_key'] ?? null) !== $namespace
                || ($record['version_no'] ?? null) !== 1) {
                throw new InvalidArgumentException('AL27286_EVENT_EXACT_READ_FAILED');
            }
            $canonical = MemoryRepository::encodeCanonical($record['content']);
            $actualHash = hash('sha256', $canonical);
            if (!hash_equals((string) $meta['content_hash'], $actualHash)
                || !hash_equals((string) $record['content_hash'], $actualHash)) {
                throw new InvalidArgumentException('AL27286_EVENT_HASH_MISMATCH');
            }
            $event = $record['content'];
            if (($event['owner_id'] ?? null) !== $ownerId
                || !is_int($event['sequence'] ?? null)
                || ($event['event_id'] ?? null) !== $record['record_id']
                || $record['record_id'] !== 'OCBE-' . hash('sha256', $ownerId . ':' . $event['sequence'])) {
                throw new InvalidArgumentException('AL27286_EVENT_SEQUENCE_INVALID');
            }
            $events[] = $event;
        }

        usort($events, static fn (array $a, array $b): int => $a['sequence'] <=> $b['sequence']);
        foreach ($events as $index => $event) {
            if ($event['sequence'] !== $index + 1) {
                throw new InvalidArgumentException('AL27286_EVENT_SEQUENCE_GAP');
            }
        }

        $state = $this->initialState();
        foreach ($events as $event) {
            if (($event['previous_event_id'] ?? null) !== $state['head_event_id']) {
                throw new InvalidArgumentException('AL27286_EVENT_CHAIN_CONFLICT');
            }
            $state = [
                'state' => $event['state'],
                'sequence' => $event['sequence'],
                'head_event_id' => $event['event_id'],
                'consecutive_failures' => $event['consecutive_failures'],
                'half_open_successes' => $event['half_open_successes'],
                'probe_claims' => $event['probe_claims'],
                'processed_request_ids' => is_array($event['processed_request_ids'] ?? null) ? $event['processed_request_ids'] : $state['processed_request_ids'],
                'authorized_request_ids' => is_array($event['authorized_request_ids'] ?? null) ? $event['authorized_request_ids'] : $state['authorized_request_ids'],
                'cancelled_request_ids' => is_array($event['cancelled_request_ids'] ?? null) ? $event['cancelled_request_ids'] : $state['cancelled_request_ids'],
                'policy' => is_array($event['policy'] ?? null) ? $event['policy'] : null,
                'opened_at' => $event['opened_at'],
                'open_until' => $event['open_until'],
                'open_count' => $event['open_count'],
            ];
            if (!in_array($state['state'], ['CLOSED', 'OPEN', 'HALF_OPEN'], true)) {
                throw new InvalidArgumentException('AL27286_EVENT_STATE_INVALID');
            }
        }
        return $state;
    }

    /**
     * Append one immutable event at the next owner-specific sequence number.
     * A competing writer cannot silently fork the history: duplicate sequence
     * identity is detected and the caller must re-read before proceeding.
     *
     * @param array<string,mixed> $state
     * @param array<string,mixed> $eventData
     * @return array<string,mixed>
     */
    private function appendEvent(string $ownerId, array $state, array $eventData): array
    {
        $sequence = $state['sequence'] + 1;
        $eventId = 'OCBE-' . hash('sha256', $ownerId . ':' . $sequence);
        $event = [
            'schema_version' => self::SCHEMA_VERSION,
            'service_id' => self::SERVICE_ID,
            'owner_id' => $ownerId,
            'event_id' => $eventId,
            'sequence' => $sequence,
            'previous_event_id' => $state['head_event_id'],
            'event_kind' => $eventData['event_kind'],
            'occurred_at' => $eventData['occurred_at'],
            'actor' => $eventData['actor'],
            'request_id' => $eventData['request_id'],
            'state' => $eventData['state'],
            'consecutive_failures' => $eventData['consecutive_failures'],
            'half_open_successes' => $eventData['half_open_successes'],
            'probe_claims' => $eventData['probe_claims'],
            'opened_at' => $eventData['opened_at'],
            'open_until' => $eventData['open_until'],
            'open_count' => $eventData['open_count'],
            'diagnostic_code' => $eventData['diagnostic_code'],
            'manual_override' => $eventData['manual_override'],
            'processed_request_ids' => $eventData['processed_request_ids'] ?? $state['processed_request_ids'],
            'authorized_request_ids' => $eventData['authorized_request_ids'] ?? $state['authorized_request_ids'],
            'cancelled_request_ids' => $eventData['cancelled_request_ids'] ?? $state['cancelled_request_ids'],
            'policy' => $eventData['policy'] ?? $state['policy'],
            'automatic_owner_reassignment' => 'FORBIDDEN',
            'latest_fallback' => 'FORBIDDEN',
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
        ];

        try {
            $this->memory->storeRecord([
                'record_id' => $eventId,
                'namespace' => self::MEMORY_NAMESPACE_PREFIX . $ownerId,
                'record_type' => self::EVENT_TYPE,
                'logical_key' => $ownerId . ':' . $sequence,
                'title' => 'Owner circuit breaker event ' . $ownerId . ' #' . $sequence,
                'content' => $event,
                'status' => 'candidate',
                'created_by' => $event['actor'],
                'created_at' => $event['occurred_at'],
                'change_reason' => 'immutable_owner_circuit_breaker_event',
            ]);
        } catch (Throwable $error) {
            $existing = $this->memory->getRecord($eventId, 1);
            if ($existing !== null) {
                $existingHash = hash('sha256', MemoryRepository::encodeCanonical($existing['content']));
                if (($existing['content']['owner_id'] ?? null) === $ownerId
                    && ($existing['content']['sequence'] ?? null) === $sequence
                    && hash_equals((string) $existing['content_hash'], $existingHash)) {
                    throw new InvalidArgumentException('AL27286_CONCURRENT_STATE_WRITE_REQUIRES_REINSPECTION');
                }
            }
            throw $error;
        }

        return [
            'state' => $event['state'],
            'sequence' => $sequence,
            'head_event_id' => $eventId,
            'consecutive_failures' => $event['consecutive_failures'],
            'half_open_successes' => $event['half_open_successes'],
            'probe_claims' => $event['probe_claims'],
            'processed_request_ids' => $event['processed_request_ids'],
            'policy' => $event['policy'],
            'opened_at' => $event['opened_at'],
            'open_until' => $event['open_until'],
            'open_count' => $event['open_count'],
        ];
    }

    /** @return array<string,mixed> */
    private function initialState(): array
    {
        return [
            'state' => 'CLOSED',
            'sequence' => 0,
            'head_event_id' => null,
            'consecutive_failures' => 0,
            'half_open_successes' => 0,
            'probe_claims' => [],
            'processed_request_ids' => [],
            'authorized_request_ids' => [],
            'cancelled_request_ids' => [],
            'policy' => null,
            'opened_at' => null,
            'open_until' => null,
            'open_count' => 0,
        ];
    }

    /** @return array<string,mixed> */
    private function authorizationResult(string $status, string $ownerId, array $state, ?string $requestId): array
    {
        return [
            'status' => $status,
            'permitted' => str_starts_with($status, 'PERMITTED_'),
            'owner_id' => $ownerId,
            'request_id' => $requestId,
            'state' => $state['state'],
            'state_event_id' => $state['head_event_id'],
            'open_until' => $state['open_until'],
            'half_open_probe_claims' => count($state['probe_claims']),
            'latest_fallback' => 'FORBIDDEN',
            'automatic_owner_reassignment' => 'FORBIDDEN',
            'automatic_replay' => $status === 'BLOCKED_PROBE_OUTCOME_UNKNOWN' ? 'FORBIDDEN' : 'NOT_AUTHORIZED_BY_THIS_RESULT',
            'scientific_validation' => 'NOT_PERFORMED',
        ];
    }

    /** @param list<array<string,mixed>> $claims
     *  @return list<array<string,mixed>>
     */
    private function completeClaim(array $claims, string $requestId, string $status): array
    {
        foreach ($claims as &$claim) {
            if (($claim['request_id'] ?? null) === $requestId) {
                $claim['status'] = $status;
            }
        }
        unset($claim);
        return $claims;
    }

    /** @return array<string,int> */
    private function normalizePolicy(array $policy): array
    {
        $defaults = [
            'failure_threshold' => 3,
            'base_open_seconds' => 30,
            'max_open_seconds' => 3600,
            'half_open_max_probes' => 2,
            'half_open_successes_to_close' => 2,
        ];
        if (array_diff(array_keys($policy), array_keys($defaults)) !== []) {
            throw new InvalidArgumentException('AL27286_POLICY_FIELDS_INVALID');
        }
        $p = array_merge($defaults, $policy);
        foreach ($p as $key => $value) {
            if (!is_int($value)) {
                throw new InvalidArgumentException('AL27286_POLICY_VALUE_INVALID');
            }
        }
        if ($p['failure_threshold'] < 1 || $p['failure_threshold'] > self::MAX_FAILURE_THRESHOLD
            || $p['base_open_seconds'] < 1 || $p['base_open_seconds'] > self::MAX_OPEN_SECONDS
            || $p['max_open_seconds'] < $p['base_open_seconds'] || $p['max_open_seconds'] > self::MAX_OPEN_SECONDS
            || $p['half_open_max_probes'] < 1 || $p['half_open_max_probes'] > self::MAX_PROBES
            || $p['half_open_successes_to_close'] < 1 || $p['half_open_successes_to_close'] > $p['half_open_max_probes']) {
            throw new InvalidArgumentException('AL27286_POLICY_BOUNDS_INVALID');
        }
        return $p;
    }

    /** Reject policy drift within one immutable owner-state history. */
    private function assertPolicyCompatibility(array $state, array $policy): void
    {
        if ($state['policy'] !== null && $state['policy'] !== $policy) {
            throw new InvalidArgumentException('AL27286_POLICY_CHANGED_WITHIN_STATE_HISTORY');
        }
    }

    private function openDuration(array $policy, int $openCount): int
    {
        $exponent = min(20, max(0, $openCount - 1));
        $duration = $policy['base_open_seconds'] * (2 ** $exponent);
        return (int) min($policy['max_open_seconds'], $duration);
    }

    private function assertOwnerAndRequest(string $ownerId, string $requestId, string $actor): void
    {
        if (preg_match('/\A[a-z][a-z0-9._-]{1,63}\z/', $ownerId) !== 1
            || trim($requestId) === '' || strlen($requestId) > 128
            || preg_match('/\A[a-zA-Z0-9._:-]+\z/', $requestId) !== 1
            || trim($actor) === '' || strlen($actor) > 256) {
            throw new InvalidArgumentException('AL27286_OWNER_REQUEST_ACTOR_INVALID');
        }
    }

    private function parseUtc(string $value): DateTimeImmutable
    {
        if (preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z\z/', $value) !== 1) {
            throw new InvalidArgumentException('AL27286_TIMESTAMP_INVALID');
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i:s\Z', $value, new DateTimeZone('UTC'));
        $errors = DateTimeImmutable::getLastErrors();
        if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $date->format('Y-m-d\TH:i:s\Z') !== $value) {
            throw new InvalidArgumentException('AL27286_TIMESTAMP_INVALID');
        }
        return $date;
    }
}
