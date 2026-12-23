<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Throwable;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-AR04-272-87 — shared per-owner admission budgets.
 *
 * Reservations are immutable records in the existing Memory Core. A fixed
 * UTC-minute window has independent INITIAL, RETRY and RECOVERY_PROBE quotas.
 * Deterministic slot IDs make concurrent writers contend for the same next
 * slot; a loser fails closed rather than oversubscribing the quota.
 *
 * This is a conservative admission budget, not a distributed token bucket:
 * reservations are not refunded after a later circuit denial or process crash.
 */
final class OwnerResolutionAdmissionBudgetService
{
    public const SERVICE_ID = 'AL-AR04-272-87-BUDGET';
    public const RECORD_TYPE = 'owner_resolution_admission_budget_reservation';
    public const MEMORY_NAMESPACE_PREFIX = 'analysis/owner_resolution_admission_budget/';
    public const SCHEMA_VERSION = '1.0.0';

    private const MAX_HISTORY_RECORDS = 10000;

    public function __construct(private readonly MemoryRepository $memory)
    {
    }

    /**
     * @param array<string,int> $policy
     * @return array<string,mixed>
     */
    public function reserve(
        string $ownerId,
        string $requestId,
        int $attemptNo,
        string $circuitState,
        string $now,
        string $actor,
        array $policy = []
    ): array {
        if (preg_match('/\A[a-z][a-z0-9._-]{1,63}\z/', $ownerId) !== 1
            || preg_match('/\Ar-[a-f0-9]{64}\z/', $requestId) !== 1
            || $attemptNo < 1
            || !in_array($circuitState, ['CLOSED', 'OPEN', 'HALF_OPEN'], true)
            || trim($actor) === '' || strlen($actor) > 256) {
            throw new InvalidArgumentException('AL27287_BUDGET_INPUT_INVALID');
        }
        $nowUtc = $this->parseUtc($now);
        $p = $this->normalizePolicy($policy);
        $category = $circuitState === 'HALF_OPEN'
            ? 'RECOVERY_PROBE'
            : ($attemptNo === 1 ? 'INITIAL' : 'RETRY');
        $windowStart = $nowUtc->format('Y-m-d\TH:i:00\Z');
        $namespace = self::MEMORY_NAMESPACE_PREFIX . $ownerId;

        $versions = $this->memory->listRecordVersionsByType(
            self::RECORD_TYPE,
            $namespace,
            self::MAX_HISTORY_RECORDS + 1
        );
        if (count($versions) > self::MAX_HISTORY_RECORDS) {
            throw new InvalidArgumentException('AL27287_BUDGET_HISTORY_EXCEEDED');
        }

        $matching = [];
        foreach ($versions as $meta) {
            if (($meta['version_no'] ?? null) !== 1 || ($meta['current_version'] ?? null) !== 1) {
                throw new InvalidArgumentException('AL27287_BUDGET_RECORD_MUTABILITY_VIOLATION');
            }
            $record = $this->memory->getRecord((string) $meta['record_id'], 1);
            if ($record === null
                || ($record['record_type'] ?? null) !== self::RECORD_TYPE
                || ($record['namespace_key'] ?? null) !== $namespace
                || ($record['version_no'] ?? null) !== 1) {
                throw new InvalidArgumentException('AL27287_BUDGET_EXACT_READ_FAILED');
            }
            $canonical = MemoryRepository::encodeCanonical($record['content']);
            $actualHash = hash('sha256', $canonical);
            if (!hash_equals((string) ($meta['content_hash'] ?? ''), $actualHash)
                || !hash_equals((string) ($record['content_hash'] ?? ''), $actualHash)) {
                throw new InvalidArgumentException('AL27287_BUDGET_HASH_MISMATCH');
            }
            $entry = $record['content'];
            if (($entry['owner_id'] ?? null) !== $ownerId
                || !is_string($entry['request_id'] ?? null)
                || !is_string($entry['category'] ?? null)
                || !in_array($entry['category'], ['INITIAL', 'RETRY', 'RECOVERY_PROBE'], true)
                || !is_string($entry['window_start'] ?? null)
                || !is_int($entry['slot'] ?? null)
                || ($entry['slot'] ?? 0) < 1
                || ($record['record_id'] ?? null) !== 'OARB-' . hash(
                    'sha256',
                    $ownerId . ':' . $entry['window_start'] . ':' . $entry['category'] . ':' . $entry['slot']
                )) {
                throw new InvalidArgumentException('AL27287_BUDGET_RECORD_IDENTITY_INVALID');
            }
            if ($entry['request_id'] === $requestId) {
                if (($entry['category'] ?? null) !== $category
                    || ($entry['window_start'] ?? null) !== $windowStart
                    || ($entry['policy'] ?? null) !== $p) {
                    return [
                        'status' => 'BUDGET_RESERVATION_STALE_OR_POLICY_CHANGED',
                        'permitted' => false,
                        'automatic_replay' => 'FORBIDDEN',
                        'human_review' => 'REQUIRED',
                    ];
                }
                return [
                    'status' => 'BUDGET_RESERVATION_ALREADY_HELD',
                    'permitted' => true,
                    'owner_id' => $ownerId,
                    'request_id' => $requestId,
                    'category' => $category,
                    'window_start' => $windowStart,
                    'slot' => $entry['slot'],
                    'policy' => $p,
                    'reservation_id' => $record['record_id'],
                ];
            }
            if ($entry['category'] === $category && $entry['window_start'] === $windowStart) {
                if (($entry['policy'] ?? null) !== $p) {
                    throw new InvalidArgumentException('AL27287_BUDGET_POLICY_DRIFT_WITHIN_WINDOW');
                }
                $matching[] = $entry;
            }
        }

        $limit = $p[$category === 'INITIAL'
            ? 'initial_per_minute'
            : ($category === 'RETRY' ? 'retry_per_minute' : 'recovery_probe_per_minute')];
        $used = count($matching);
        if ($used >= $limit) {
            return [
                'status' => 'OWNER_ADMISSION_BUDGET_EXHAUSTED',
                'permitted' => false,
                'owner_id' => $ownerId,
                'request_id' => $requestId,
                'category' => $category,
                'window_start' => $windowStart,
                'used' => $used,
                'limit' => $limit,
                'retry_after_window' => (new DateTimeImmutable($windowStart, new DateTimeZone('UTC')))
                    ->modify('+1 minute')->format('Y-m-d\TH:i:s\Z'),
                'automatic_owner_reassignment' => 'FORBIDDEN',
            ];
        }

        $slot = $used + 1;
        $reservationId = 'OARB-' . hash('sha256', $ownerId . ':' . $windowStart . ':' . $category . ':' . $slot);
        $reservation = [
            'schema_version' => self::SCHEMA_VERSION,
            'service_id' => self::SERVICE_ID,
            'owner_id' => $ownerId,
            'request_id' => $requestId,
            'attempt_no' => $attemptNo,
            'category' => $category,
            'window_start' => $windowStart,
            'slot' => $slot,
            'limit' => $limit,
            'policy' => $p,
            'reserved_at' => $nowUtc->format('Y-m-d\TH:i:s\Z'),
            'reserved_by' => $actor,
            'circuit_state_observed' => $circuitState,
            'reservation_semantics' => 'CONSUMED_ON_ADMISSION_DECISION_NO_REFUND',
            'latest_fallback' => 'FORBIDDEN',
            'automatic_owner_reassignment' => 'FORBIDDEN',
            'scientific_validation' => 'NOT_PERFORMED',
        ];

        try {
            $this->memory->storeRecord([
                'record_id' => $reservationId,
                'namespace' => $namespace,
                'record_type' => self::RECORD_TYPE,
                'logical_key' => $ownerId . ':' . $windowStart . ':' . $category . ':' . $slot,
                'title' => 'Owner admission budget reservation ' . $ownerId . ' ' . $category . ' #' . $slot,
                'content' => $reservation,
                'status' => 'candidate',
                'created_by' => $actor,
                'created_at' => $reservation['reserved_at'],
                'change_reason' => 'immutable_owner_admission_budget_reservation',
            ]);
        } catch (Throwable $error) {
            $raced = $this->memory->getRecord($reservationId, 1);
            if ($raced !== null) {
                $racedHash = hash('sha256', MemoryRepository::encodeCanonical($raced['content']));
                if (($raced['record_type'] ?? null) !== self::RECORD_TYPE
                    || ($raced['namespace_key'] ?? null) !== $namespace
                    || ($raced['version_no'] ?? null) !== 1
                    || ($raced['current_version'] ?? null) !== 1
                    || !hash_equals((string) ($raced['content_hash'] ?? ''), $racedHash)
                    || ($raced['content']['owner_id'] ?? null) !== $ownerId
                    || ($raced['content']['window_start'] ?? null) !== $windowStart
                    || ($raced['content']['category'] ?? null) !== $category
                    || ($raced['content']['slot'] ?? null) !== $slot) {
                    throw new InvalidArgumentException('AL27287_BUDGET_SLOT_IDENTITY_CONFLICT');
                }
                return [
                    'status' => 'BUDGET_SLOT_RACE_LOST',
                    'permitted' => false,
                    'owner_id' => $ownerId,
                    'request_id' => $requestId,
                    'category' => $category,
                    'reservation_id' => $reservationId,
                    'automatic_replay' => 'FORBIDDEN',
                    'retry_requires_fresh_preflight' => true,
                ];
            }
            throw $error;
        }

        return [
            'status' => 'BUDGET_RESERVED',
            'permitted' => true,
            'owner_id' => $ownerId,
            'request_id' => $requestId,
            'category' => $category,
            'window_start' => $windowStart,
            'slot' => $slot,
            'limit' => $limit,
            'reservation_id' => $reservationId,
            'policy' => $p,
        ];
    }

    /** @return array<string,int> */
    private function normalizePolicy(array $policy): array
    {
        $defaults = [
            'initial_per_minute' => 60,
            'retry_per_minute' => 6,
            'recovery_probe_per_minute' => 2,
        ];
        if (array_diff(array_keys($policy), array_keys($defaults)) !== []) {
            throw new InvalidArgumentException('AL27287_BUDGET_POLICY_FIELDS_INVALID');
        }
        $p = array_merge($defaults, $policy);
        foreach ($p as $value) {
            if (!is_int($value)) throw new InvalidArgumentException('AL27287_BUDGET_POLICY_VALUE_INVALID');
        }
        if ($p['initial_per_minute'] < 1 || $p['initial_per_minute'] > 1000
            || $p['retry_per_minute'] < 0 || $p['retry_per_minute'] > 100
            || $p['recovery_probe_per_minute'] < 1 || $p['recovery_probe_per_minute'] > 10) {
            throw new InvalidArgumentException('AL27287_BUDGET_POLICY_BOUNDS_INVALID');
        }
        return $p;
    }

    private function parseUtc(string $value): DateTimeImmutable
    {
        if (preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z\z/', $value) !== 1) {
            throw new InvalidArgumentException('AL27287_TIMESTAMP_INVALID');
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i:s\Z', $value, new DateTimeZone('UTC'));
        $errors = DateTimeImmutable::getLastErrors();
        if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $date->format('Y-m-d\TH:i:s\Z') !== $value) {
            throw new InvalidArgumentException('AL27287_TIMESTAMP_INVALID');
        }
        return $date;
    }
}
