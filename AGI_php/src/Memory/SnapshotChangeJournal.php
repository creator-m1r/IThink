<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;

/**
 * AL-664 — append-only, hash-chained observation journal.
 *
 * This object builds deterministic journal entries; durable append-only storage
 * and independent signer/clock trust remain responsibilities of the caller.
 */
final class SnapshotChangeJournal
{
    public const FORMAT = 'snapshot-change-journal/1';
    public const GENESIS_HASH = '0000000000000000000000000000000000000000000000000000000000000000';
    private const EVENTS = [
        'FENCE_ACQUIRED',
        'READ_STARTED',
        'READ_COMPLETED',
        'FENCE_VERIFIED',
        'CHANGE_DETECTED',
        'TOKEN_EXPIRED',
        'OPERATION_FAILED',
        'FENCE_RELEASED',
    ];

    /** @var list<array<string,mixed>> */
    private array $events = [];

    public function append(
        string $operationId,
        string $domain,
        string $eventType,
        int $sourceRevisionNo,
        string $occurredAtUtc,
        array $metadata = []
    ): array {
        if ($operationId === '' || trim($operationId) !== $operationId
            || !in_array($domain, DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS, true)
            || !in_array($eventType, self::EVENTS, true)
            || $sourceRevisionNo < 1
            || !self::validUtc($occurredAtUtc)) {
            throw new InvalidArgumentException('SNAPSHOT_JOURNAL_EVENT_INPUT_INVALID');
        }
        $sequence = count($this->events) + 1;
        $previousHash = $this->events === []
            ? self::GENESIS_HASH
            : $this->events[array_key_last($this->events)]['event_sha256'];
        $event = [
            'sequence_no' => $sequence,
            'operation_id' => $operationId,
            'domain' => $domain,
            'event_type' => $eventType,
            'source_revision_no' => $sourceRevisionNo,
            'occurred_at_utc' => $occurredAtUtc,
            'metadata' => $metadata,
            'previous_event_sha256' => $previousHash,
        ];
        $event['event_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($event));
        $this->events[] = $event;
        return $event;
    }

    /** @return list<array<string,mixed>> */
    public function events(): array
    {
        return $this->events;
    }

    /**
     * Verify the global hash chain and each domain's lifecycle state machine.
     * Hash integrity proves byte-level linkage, not truthfulness of event claims.
     *
     * @param list<array<string,mixed>> $events
     * @param list<string>|null $requiredDomains
     */
    public static function audit(array $events, string $operationId, int $expectedRevisionNo, ?array $requiredDomains = null): array
    {
        $domains = $requiredDomains ?? DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS;
        $findings = [];
        if ($operationId === '' || trim($operationId) !== $operationId || $expectedRevisionNo < 1
            || $domains === [] || count(array_unique($domains)) !== count($domains)) {
            throw new InvalidArgumentException('SNAPSHOT_JOURNAL_AUDIT_INPUT_INVALID');
        }
        foreach ($domains as $domain) {
            if (!in_array($domain, DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS, true)) {
                throw new InvalidArgumentException('SNAPSHOT_JOURNAL_DOMAIN_UNSUPPORTED');
            }
        }

        $previousHash = self::GENESIS_HASH;
        $states = array_fill_keys($domains, 'NOT_STARTED');
        $lastSequence = 0;
        foreach ($events as $index => $event) {
            if (!is_array($event)) {
                $findings[] = ['code' => 'JOURNAL_EVENT_NOT_AN_OBJECT', 'index' => $index];
                continue;
            }
            $sequence = $event['sequence_no'] ?? null;
            if (!is_int($sequence) || $sequence !== $lastSequence + 1) {
                $findings[] = ['code' => 'JOURNAL_SEQUENCE_GAP_OR_REORDER', 'index' => $index];
            }
            $lastSequence = is_int($sequence) ? $sequence : $lastSequence;
            $domain = $event['domain'] ?? null;
            $type = $event['event_type'] ?? null;
            if (!is_string($domain) || !array_key_exists($domain, $states)) {
                $findings[] = ['code' => 'JOURNAL_DOMAIN_UNEXPECTED', 'index' => $index];
                continue;
            }
            if (($event['operation_id'] ?? null) !== $operationId) {
                $findings[] = ['code' => 'JOURNAL_OPERATION_ID_MISMATCH', 'index' => $index, 'domain' => $domain];
            }
            if (($event['source_revision_no'] ?? null) !== $expectedRevisionNo) {
                $findings[] = ['code' => 'JOURNAL_SOURCE_REVISION_MISMATCH', 'index' => $index, 'domain' => $domain];
            }
            if (!is_string($event['occurred_at_utc'] ?? null) || !self::validUtc($event['occurred_at_utc'])) {
                $findings[] = ['code' => 'JOURNAL_TIMESTAMP_INVALID', 'index' => $index, 'domain' => $domain];
            }
            if (($event['previous_event_sha256'] ?? null) !== $previousHash) {
                $findings[] = ['code' => 'JOURNAL_PREVIOUS_HASH_MISMATCH', 'index' => $index];
            }
            $claimedHash = $event['event_sha256'] ?? null;
            $body = $event;
            unset($body['event_sha256']);
            $computedHash = hash('sha256', MemoryRepository::encodeCanonical($body));
            if (!is_string($claimedHash) || preg_match('/\A[a-f0-9]{64}\z/', $claimedHash) !== 1
                || !hash_equals($computedHash, $claimedHash)) {
                $findings[] = ['code' => 'JOURNAL_EVENT_HASH_INVALID', 'index' => $index];
            } else {
                $previousHash = $claimedHash;
            }
            if (!is_string($type) || !in_array($type, self::EVENTS, true)) {
                $findings[] = ['code' => 'JOURNAL_EVENT_TYPE_UNSUPPORTED', 'index' => $index, 'domain' => $domain];
                continue;
            }
            $next = self::nextState($states[$domain], $type);
            if ($next === null) {
                $findings[] = ['code' => 'JOURNAL_LIFECYCLE_TRANSITION_INVALID', 'index' => $index, 'domain' => $domain,
                    'from' => $states[$domain], 'event_type' => $type];
            } else {
                $states[$domain] = $next;
            }
        }

        foreach ($states as $domain => $state) {
            if ($state !== 'RELEASED' && $state !== 'FAILED_RELEASED') {
                $findings[] = ['code' => 'JOURNAL_DOMAIN_NOT_TERMINALLY_RELEASED', 'domain' => $domain, 'state' => $state];
            }
        }
        $valid = $findings === [];
        $body = [
            'format' => self::FORMAT,
            'operation_id' => $operationId,
            'expected_revision_no' => $expectedRevisionNo,
            'event_count' => count($events),
            'last_event_sha256' => $previousHash,
            'domain_states' => $states,
            'findings' => $findings,
            'status' => $valid ? 'JOURNAL_CHAIN_AND_LIFECYCLES_VALID' : 'JOURNAL_INVALID_OR_INCOMPLETE',
            'authenticity_established' => false,
            'source_truth_established' => false,
            'durable_append_only_storage_established' => false,
        ];
        $body['audit_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($body));
        return $body;
    }

    private static function nextState(string $state, string $event): ?string
    {
        $transitions = [
            'NOT_STARTED' => ['FENCE_ACQUIRED' => 'ACQUIRED'],
            'ACQUIRED' => [
                'READ_STARTED' => 'READING',
                'CHANGE_DETECTED' => 'FAILED',
                'TOKEN_EXPIRED' => 'FAILED',
                'OPERATION_FAILED' => 'FAILED',
                'FENCE_RELEASED' => 'RELEASED',
            ],
            'READING' => [
                'READ_COMPLETED' => 'READ',
                'CHANGE_DETECTED' => 'FAILED',
                'TOKEN_EXPIRED' => 'FAILED',
                'OPERATION_FAILED' => 'FAILED',
            ],
            'READ' => [
                'FENCE_VERIFIED' => 'VERIFIED',
                'CHANGE_DETECTED' => 'FAILED',
                'TOKEN_EXPIRED' => 'FAILED',
                'OPERATION_FAILED' => 'FAILED',
                'FENCE_RELEASED' => 'RELEASED',
            ],
            'VERIFIED' => ['FENCE_RELEASED' => 'RELEASED'],
            'FAILED' => ['FENCE_RELEASED' => 'FAILED_RELEASED'],
        ];
        return $transitions[$state][$event] ?? null;
    }

    private static function validUtc(string $value): bool
    {
        if (preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d{1,6})?Z\z/', $value) !== 1) return false;
        try {
            $date = new \DateTimeImmutable($value);
            return $date->format('Y-m-d\TH:i:s\Z') === substr($value, 0, 20)
                || ($date->format('Y-m-d\TH:i:s\Z') === substr($value, 0, 19) . 'Z');
        } catch (\Throwable) {
            return false;
        }
    }
}
