<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use PDO;
use PDOException;
use Throwable;

/**
 * AL-182 — append-only, hash-chained experimental event history.
 *
 * The ledger records what happened and what was reported. It does not execute
 * experiments, verify instrument truth, authorize actions, or promote claims.
 * A valid hash chain proves internal consistency of the retrieved history,
 * not authenticity, completeness, scientific validity, or resistance to a
 * privileged administrator who can replace the database and all checkpoints.
 */
final class ExperimentEventLedger
{
    public const VERSION = 'AL-182-PHP-0.1.1';
    public const FORMAT_VERSION = 1;
    public const GENESIS_HASH = '0000000000000000000000000000000000000000000000000000000000000000';

    private const EVENT_TYPES = [
        'EXPERIMENT_REGISTERED',
        'PROTOCOL_FROZEN',
        'AUTHORIZATION_RECORDED',
        'RUN_STARTED',
        'ACTION_RECORDED',
        'DEVIATION_RECORDED',
        'DEVIATION_ASSESSMENT_RECORDED',
        'OBSERVATION_CAPTURED',
        'MEASUREMENT_CAPTURED',
        'RAW_ARTIFACT_REGISTERED',
        'ANALYSIS_EXECUTED',
        'RESULT_CLASSIFIED',
        'RUN_ABORTED',
        'RUN_COMPLETED',
        'HYPOTHESIS_REVIEW_REQUESTED',
        'HYPOTHESIS_VERSION_SUPERSEDED',
        'DEPENDENCY_RECHECK_REQUESTED',
        'CORRECTION_APPENDED',
        'REPLICATION_LINKED',
        'DATA_WITHDRAWAL_RECORDED',
        'REVIEW_DECISION_RECORDED',
        'RECOVERY_MANIFEST_REGISTERED',
    ];

    public function __construct(private readonly PDO $pdo)
    {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new \InvalidArgumentException('AL182_SQLITE_REQUIRED');
        }
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
    }

    /** Create a new experiment namespace and its first immutable event. */
    public function createExperiment(
        string $experimentId,
        string $createdAt,
        string $actorId,
        string $reason,
        array $hypothesisRef,
        array $protocolRef,
        string $eventId
    ): array {
        if (!$this->validIdentifier($experimentId) || !$this->validIdentifier($eventId)
            || !$this->validTimestamp($createdAt) || !$this->validActorReason($actorId, $reason)
            || !$this->validVersionedReference($hypothesisRef) || !$this->validVersionedReference($protocolRef)) {
            return $this->failure('AL182_CREATE_INPUT_INVALID');
        }
        if ($this->pdo->inTransaction()) {
            return $this->failure('AL182_NESTED_TRANSACTION_NOT_SUPPORTED');
        }

        try {
            $this->pdo->beginTransaction();
            $insert = $this->pdo->prepare(
                'INSERT INTO memory_experiment_event_heads
                 (experiment_id, format_version, event_count, head_hash, hypothesis_ref_json, protocol_ref_json, created_at, updated_at)
                 VALUES (:id, :format, 0, :genesis, :hypothesis, :protocol, :created, :updated)'
            );
            $insert->execute([
                ':id' => $experimentId,
                ':format' => self::FORMAT_VERSION,
                ':genesis' => self::GENESIS_HASH,
                ':hypothesis' => self::canonicalJson($hypothesisRef),
                ':protocol' => self::canonicalJson($protocolRef),
                ':created' => $createdAt,
                ':updated' => $createdAt,
            ]);

            $event = $this->buildEvent(
                $eventId, $experimentId, 1, 'EXPERIMENT_REGISTERED',
                $createdAt, $createdAt, $actorId, $reason,
                ['hypothesis_ref' => $hypothesisRef, 'protocol_ref' => $protocolRef],
                [], self::GENESIS_HASH
            );
            $this->insertEvent($event);
            $update = $this->pdo->prepare(
                'UPDATE memory_experiment_event_heads
                 SET event_count = 1, head_hash = :head, updated_at = :updated
                 WHERE experiment_id = :id AND event_count = 0 AND head_hash = :genesis'
            );
            $update->execute([
                ':head' => $event['event_hash'], ':updated' => $createdAt,
                ':id' => $experimentId, ':genesis' => self::GENESIS_HASH,
            ]);
            if ($update->rowCount() !== 1) {
                throw new \RuntimeException('AL182_HEAD_COMPARE_AND_SWAP_FAILED');
            }
            $this->pdo->commit();
            return [
                'status' => 'AL182_EXPERIMENT_CREATED',
                'experiment_id' => $experimentId,
                'event' => $event,
                'head_hash' => $event['event_hash'],
                'event_count' => 1,
                'execution_performed' => false,
                'authorization_granted' => false,
                'knowledge_promoted' => false,
            ];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return $this->failure('AL182_CREATE_REJECTED', $e->getMessage());
        }
    }

    /**
     * Append an event only when the caller supplies the currently observed
     * head hash. This compare-and-swap prevents silent concurrent branching.
     */
    public function appendEvent(
        string $experimentId,
        string $expectedHeadHash,
        string $eventId,
        string $eventType,
        string $occurredAt,
        string $recordedAt,
        string $actorId,
        string $reason,
        array $payload,
        array $artifactRefs = []
    ): array {
        if (!$this->validIdentifier($experimentId) || !$this->validIdentifier($eventId)
            || !$this->isSha256($expectedHeadHash) || !in_array($eventType, self::EVENT_TYPES, true)
            || !$this->validTimestamp($occurredAt) || !$this->validTimestamp($recordedAt)
            || !$this->validActorReason($actorId, $reason) || !$this->validArtifactRefs($artifactRefs)
            || ($payload !== [] && array_is_list($payload))) {
            return $this->failure('AL182_APPEND_INPUT_INVALID');
        }
        if ($this->pdo->inTransaction()) {
            return $this->failure('AL182_NESTED_TRANSACTION_NOT_SUPPORTED');
        }

        try {
            $this->pdo->beginTransaction();
            $headQuery = $this->pdo->prepare(
                'SELECT event_count, head_hash FROM memory_experiment_event_heads WHERE experiment_id = :id'
            );
            $headQuery->execute([':id' => $experimentId]);
            $head = $headQuery->fetch();
            if ($head === false) {
                throw new \RuntimeException('AL182_EXPERIMENT_NOT_FOUND');
            }
            if (!is_string($head['head_hash']) || !hash_equals($head['head_hash'], $expectedHeadHash)) {
                throw new \RuntimeException('AL182_STALE_HEAD_REJECTED');
            }

            $sequence = (int) $head['event_count'] + 1;
            $event = $this->buildEvent(
                $eventId, $experimentId, $sequence, $eventType,
                $occurredAt, $recordedAt, $actorId, $reason,
                $payload, $artifactRefs, $head['head_hash']
            );
            $this->insertEvent($event);

            $update = $this->pdo->prepare(
                'UPDATE memory_experiment_event_heads
                 SET event_count = :count, head_hash = :new_head, updated_at = :updated
                 WHERE experiment_id = :id AND event_count = :old_count AND head_hash = :old_head'
            );
            $update->execute([
                ':count' => $sequence, ':new_head' => $event['event_hash'],
                ':updated' => $recordedAt, ':id' => $experimentId,
                ':old_count' => (int) $head['event_count'], ':old_head' => $head['head_hash'],
            ]);
            if ($update->rowCount() !== 1) {
                throw new \RuntimeException('AL182_HEAD_COMPARE_AND_SWAP_FAILED');
            }
            $this->pdo->commit();

            return [
                'status' => 'AL182_EVENT_APPENDED',
                'experiment_id' => $experimentId,
                'event' => $event,
                'head_hash' => $event['event_hash'],
                'event_count' => $sequence,
                'source_or_prior_event_overwritten' => false,
                'knowledge_promoted' => false,
                'execution_authorized' => false,
            ];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            $code = $e->getMessage() === 'AL182_STALE_HEAD_REJECTED'
                ? 'AL182_STALE_HEAD_REJECTED'
                : ($e->getMessage() === 'AL182_EXPERIMENT_NOT_FOUND'
                    ? 'AL182_EXPERIMENT_NOT_FOUND'
                    : 'AL182_APPEND_REJECTED');
            return $this->failure($code, $e->getMessage());
        }
    }

    /** Reconstruct and verify the full chain against the separately stored head. */
    public function verifyIntegrity(string $experimentId): array
    {
        if (!$this->validIdentifier($experimentId)) {
            return ['status' => 'AL182_INTEGRITY_REJECTED', 'errors' => ['INVALID_EXPERIMENT_ID']];
        }
        try {
            $headQuery = $this->pdo->prepare(
                'SELECT format_version, event_count, head_hash FROM memory_experiment_event_heads WHERE experiment_id = :id'
            );
            $headQuery->execute([':id' => $experimentId]);
            $head = $headQuery->fetch();
            if ($head === false) {
                return ['status' => 'AL182_NOT_FOUND', 'errors' => ['EXPERIMENT_NOT_FOUND']];
            }
            if ((int) $head['format_version'] !== self::FORMAT_VERSION || !$this->isSha256((string) $head['head_hash']) || (int) $head['event_count'] < 1) {
                return ['status' => 'AL182_INTEGRITY_FAILED', 'errors' => ['HEAD_METADATA_INVALID']];
            }

            $query = $this->pdo->prepare(
                'SELECT sequence, event_id, event_type, occurred_at, recorded_at, actor_id, previous_event_hash, event_hash, event_json
                 FROM memory_experiment_events WHERE experiment_id = :id ORDER BY sequence ASC'
            );
            $query->execute([':id' => $experimentId]);
            $previous = self::GENESIS_HASH;
            $sequence = 0;
            $errors = [];
            while (($row = $query->fetch()) !== false) {
                $sequence++;
                if ((int) $row['sequence'] !== $sequence) {
                    $errors[] = 'NON_CONTIGUOUS_SEQUENCE:' . $sequence;
                    break;
                }
                try {
                    $event = json_decode((string) $row['event_json'], false, 512, JSON_THROW_ON_ERROR);
                } catch (Throwable) {
                    $errors[] = 'EVENT_JSON_INVALID:' . $sequence;
                    break;
                }
                if (!is_object($event) || ($event->sequence ?? null) !== $sequence
                    || ($event->experiment_id ?? null) !== $experimentId
                    || ($event->event_id ?? null) !== $row['event_id']
                    || ($event->format_version ?? null) !== self::FORMAT_VERSION
                    || !is_string($event->event_id ?? null) || !$this->validIdentifier($event->event_id)
                    || !in_array($event->event_type ?? null, self::EVENT_TYPES, true)
                    || !$this->validTimestamp((string) ($event->occurred_at ?? ''))
                    || !$this->validTimestamp((string) ($event->recorded_at ?? ''))
                    || !is_string($event->actor_id ?? null) || trim($event->actor_id) === ''
                    || !is_string($event->reason ?? null) || trim($event->reason) === ''
                    || !is_object($event->payload ?? null)
                    || !is_array($event->artifact_refs ?? null) || !array_is_list($event->artifact_refs)
                    || ($event->previous_event_hash ?? null) !== $previous
                    || ($event->previous_event_hash ?? null) !== $row['previous_event_hash']
                    || ($event->event_hash ?? null) !== $row['event_hash']
                    || ($event->event_type ?? null) !== $row['event_type']
                    || ($event->occurred_at ?? null) !== $row['occurred_at']
                    || ($event->recorded_at ?? null) !== $row['recorded_at']
                    || ($event->actor_id ?? null) !== $row['actor_id']) {
                    $errors[] = 'EVENT_CHAIN_FIELDS_MISMATCH:' . $sequence;
                    break;
                }
                $storedHash = $event->event_hash;
                unset($event->event_hash);
                $calculatedHash = hash('sha256', self::canonicalJson($event));
                if (!hash_equals((string) $storedHash, $calculatedHash)) {
                    $errors[] = 'EVENT_HASH_MISMATCH:' . $sequence;
                    break;
                }
                $event->event_hash = $storedHash;
                if (self::canonicalJson($event) !== (string) $row['event_json']) {
                    $errors[] = 'EVENT_JSON_NOT_CANONICAL:' . $sequence;
                    break;
                }
                $previous = (string) $storedHash;
            }
            if ($errors === [] && $sequence !== (int) $head['event_count']) {
                $errors[] = 'HEAD_EVENT_COUNT_MISMATCH';
            }
            if ($errors === [] && !hash_equals((string) $head['head_hash'], $previous)) {
                $errors[] = 'HEAD_HASH_MISMATCH';
            }

            return [
                'status' => $errors === [] ? 'AL182_INTEGRITY_VERIFIED_LOCAL' : 'AL182_INTEGRITY_FAILED',
                'experiment_id' => $experimentId,
                'event_count' => $sequence,
                'head_hash' => $previous,
                'errors' => $errors,
                'external_checkpoint_verified' => false,
                'privileged_database_rewrite_excluded' => false,
                'scientific_validity_established' => false,
            ];
        } catch (Throwable $e) {
            return ['status' => 'AL182_INTEGRITY_ERROR', 'errors' => [$e->getMessage()]];
        }
    }

    /** Read events in their persisted order; no state transition is inferred. */
    public function loadEvents(string $experimentId): array
    {
        $query = $this->pdo->prepare(
            'SELECT sequence, event_json FROM memory_experiment_events WHERE experiment_id = :id ORDER BY sequence ASC'
        );
        $query->execute([':id' => $experimentId]);
        $events = [];
        while (($row = $query->fetch()) !== false) {
            try {
                $events[] = json_decode((string) $row['event_json'], false, 512, JSON_THROW_ON_ERROR);
            } catch (Throwable) {
                return ['status' => 'AL182_READ_FAILED', 'events' => [], 'error' => 'EVENT_JSON_INVALID'];
            }
        }
        return ['status' => 'AL182_EVENTS_LOADED', 'events' => $events, 'event_count' => count($events)];
    }

    private function buildEvent(
        string $eventId, string $experimentId, int $sequence, string $eventType,
        string $occurredAt, string $recordedAt, string $actorId, string $reason,
        array $payload, array $artifactRefs, string $previousHash
    ): array {
        $event = [
            'format_version' => self::FORMAT_VERSION,
            'event_id' => $eventId,
            'experiment_id' => $experimentId,
            'sequence' => $sequence,
            'event_type' => $eventType,
            'occurred_at' => $occurredAt,
            'recorded_at' => $recordedAt,
            'actor_id' => trim($actorId),
            'reason' => trim($reason),
            'payload' => (object) $payload,
            'artifact_refs' => $artifactRefs,
            'previous_event_hash' => $previousHash,
        ];
        $event['event_hash'] = hash('sha256', self::canonicalJson($event));
        return $event;
    }

    private function insertEvent(array $event): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO memory_experiment_events
             (experiment_id, sequence, event_id, event_type, occurred_at, recorded_at, actor_id, previous_event_hash, event_hash, event_json)
             VALUES (:experiment, :sequence, :event_id, :type, :occurred, :recorded, :actor, :previous, :hash, :json)'
        );
        $stmt->execute([
            ':experiment' => $event['experiment_id'], ':sequence' => $event['sequence'],
            ':event_id' => $event['event_id'], ':type' => $event['event_type'],
            ':occurred' => $event['occurred_at'], ':recorded' => $event['recorded_at'],
            ':actor' => $event['actor_id'], ':previous' => $event['previous_event_hash'],
            ':hash' => $event['event_hash'], ':json' => self::canonicalJson($event),
        ]);
    }

    /**
     * Verify a detached export of the exact AL-182 event chain without opening SQLite.
     * This is the portable verification path used by AL-185 consumers.
     *
     * @param array $events Ordered event objects or associative arrays.
     * @return array status, experiment_id, event_count, head_hash, errors.
     */
    public static function verifyExportedHistory(
        array $events,
        string $expectedHeadHash,
        ?string $expectedExperimentId = null
    ): array {
        $errors = [];
        if (!array_is_list($events) || $events === []) {
            return ['status' => 'AL182_EXPORTED_HISTORY_INVALID', 'event_count' => 0, 'head_hash' => null, 'errors' => ['EVENT_LIST_EMPTY_OR_INVALID']];
        }
        if (preg_match('/^[a-f0-9]{64}$/i', $expectedHeadHash) !== 1) {
            return ['status' => 'AL182_EXPORTED_HISTORY_INVALID', 'event_count' => 0, 'head_hash' => null, 'errors' => ['EXPECTED_HEAD_HASH_INVALID']];
        }
        $previous = self::GENESIS_HASH;
        $experimentId = $expectedExperimentId;
        $seenEventIds = [];
        foreach ($events as $index => $eventValue) {
            $sequence = $index + 1;
            if (is_object($eventValue)) {
                $event = clone $eventValue;
                $data = get_object_vars($event);
            } elseif (is_array($eventValue) && !array_is_list($eventValue)) {
                $data = $eventValue;
                $event = $eventValue;
            } else {
                $errors[] = 'EVENT_SHAPE_INVALID:' . $sequence;
                continue;
            }
            $id = $data['event_id'] ?? null;
            $currentExperimentId = $data['experiment_id'] ?? null;
            if (($data['format_version'] ?? null) !== self::FORMAT_VERSION
                || ($data['sequence'] ?? null) !== $sequence
                || !is_string($id) || trim($id) === '' || $id !== trim($id) || strlen($id) > 200
                || !is_string($currentExperimentId) || trim($currentExperimentId) === ''
                || $currentExperimentId !== trim($currentExperimentId) || strlen($currentExperimentId) > 200) {
                $errors[] = 'EVENT_IDENTITY_OR_SEQUENCE_INVALID:' . $sequence;
                continue;
            }
            if (isset($seenEventIds[$id])) {
                $errors[] = 'EVENT_ID_DUPLICATE:' . $sequence;
            }
            $seenEventIds[$id] = true;
            if ($experimentId === null) {
                $experimentId = $currentExperimentId;
            }
            if ($currentExperimentId !== $experimentId) {
                $errors[] = 'EVENT_EXPERIMENT_SCOPE_MISMATCH:' . $sequence;
            }
            if (!is_string($data['event_type'] ?? null) || !in_array($data['event_type'], self::EVENT_TYPES, true)) {
                $errors[] = 'EVENT_TYPE_INVALID:' . $sequence;
            }
            foreach (['occurred_at', 'recorded_at'] as $timestampField) {
                $timestamp = $data[$timestampField] ?? null;
                if (!is_string($timestamp)
                    || preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $timestamp) !== 1) {
                    $errors[] = strtoupper($timestampField) . '_INVALID:' . $sequence;
                } else {
                    try {
                        new \DateTimeImmutable($timestamp);
                    } catch (Throwable) {
                        $errors[] = strtoupper($timestampField) . '_INVALID:' . $sequence;
                    }
                }
            }
            if (!is_string($data['actor_id'] ?? null) || trim($data['actor_id']) === ''
                || !is_string($data['reason'] ?? null) || trim($data['reason']) === '') {
                $errors[] = 'EVENT_ACTOR_OR_REASON_INVALID:' . $sequence;
            }
            if (!is_object($data['payload'] ?? null)
                && !(is_array($data['payload'] ?? null) && ($data['payload'] === [] || !array_is_list($data['payload'])))) {
                $errors[] = 'EVENT_PAYLOAD_INVALID:' . $sequence;
            }
            $refs = $data['artifact_refs'] ?? null;
            if (!is_array($refs) || !array_is_list($refs)) {
                $errors[] = 'EVENT_ARTIFACT_REFS_INVALID:' . $sequence;
            } else {
                foreach ($refs as $refIndex => $refValue) {
                    $ref = is_object($refValue) ? get_object_vars($refValue) : $refValue;
                    if (!is_array($ref) || !isset($ref['artifact_id'], $ref['sha256'], $ref['media_type'], $ref['byte_length'], $ref['locator'], $ref['role'])
                        || !is_string($ref['artifact_id']) || trim($ref['artifact_id']) === ''
                        || !is_string($ref['sha256']) || preg_match('/^[a-f0-9]{64}$/i', $ref['sha256']) !== 1
                        || !is_string($ref['media_type']) || trim($ref['media_type']) === ''
                        || !is_int($ref['byte_length']) || $ref['byte_length'] < 0
                        || !is_string($ref['locator']) || trim($ref['locator']) === ''
                        || !is_string($ref['role']) || trim($ref['role']) === '') {
                        $errors[] = 'EVENT_ARTIFACT_REF_INVALID:' . $sequence . ':' . $refIndex;
                    }
                }
            }
            if (($data['previous_event_hash'] ?? null) !== $previous) {
                $errors[] = 'EVENT_PREVIOUS_HASH_MISMATCH:' . $sequence;
            }
            $eventHash = $data['event_hash'] ?? null;
            if (!is_string($eventHash) || preg_match('/^[a-f0-9]{64}$/i', $eventHash) !== 1) {
                $errors[] = 'EVENT_HASH_INVALID:' . $sequence;
                continue;
            }
            if (is_object($event)) {
                unset($event->event_hash);
            } else {
                unset($event['event_hash']);
                if (($event['payload'] ?? null) === []) {
                    $event['payload'] = (object) [];
                }
            }
            try {
                $calculated = hash('sha256', self::canonicalJson($event));
            } catch (Throwable) {
                $errors[] = 'EVENT_CANONICAL_JSON_INVALID:' . $sequence;
                continue;
            }
            if (!hash_equals(strtolower($eventHash), $calculated)) {
                $errors[] = 'EVENT_HASH_MISMATCH:' . $sequence;
            }
            $previous = strtolower($eventHash);
        }
        if ($experimentId === null || trim($experimentId) === '') {
            $errors[] = 'EXPERIMENT_ID_MISSING';
        }
        if (!hash_equals(strtolower($expectedHeadHash), $previous)) {
            $errors[] = 'EVENT_HEAD_HASH_MISMATCH';
        }
        return [
            'status' => $errors === [] ? 'AL182_EXPORTED_HISTORY_VERIFIED' : 'AL182_EXPORTED_HISTORY_INVALID',
            'experiment_id' => $experimentId,
            'event_count' => count($events),
            'head_hash' => $previous,
            'errors' => $errors,
        ];
    }

    public static function canonicalJson(array|object $value): string
    {
        $normalize = function (mixed $item) use (&$normalize): mixed {
            if (is_object($item)) {
                $properties = get_object_vars($item);
                ksort($properties, SORT_STRING);
                foreach ($properties as $key => $child) {
                    $properties[$key] = $normalize($child);
                }
                return (object) $properties;
            }
            if (is_array($item)) {
                if (array_is_list($item)) {
                    return array_map($normalize, $item);
                }
                ksort($item, SORT_STRING);
                foreach ($item as $key => $child) {
                    $item[$key] = $normalize($child);
                }
                return (object) $item;
            }
            return $item;
        };
        return json_encode($normalize($value), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
    }

    private function validArtifactRefs(array $refs): bool
    {
        if (!array_is_list($refs)) {
            return false;
        }
        foreach ($refs as $ref) {
            if (!is_array($ref) || !isset($ref['artifact_id'], $ref['sha256'], $ref['media_type'], $ref['byte_length'], $ref['locator'], $ref['role'])
                || !$this->validIdentifier($ref['artifact_id'])
                || !$this->isSha256((string) $ref['sha256'])
                || !is_string($ref['media_type']) || trim($ref['media_type']) === ''
                || !is_int($ref['byte_length']) || $ref['byte_length'] < 0
                || !is_string($ref['locator']) || trim($ref['locator']) === ''
                || !is_string($ref['role']) || trim($ref['role']) === '') {
                return false;
            }
            if (array_key_exists('source_artifact_ids', $ref)) {
                $parents = $ref['source_artifact_ids'];
                if (!is_array($parents) || !array_is_list($parents)) {
                    return false;
                }
                $seenParents = [];
                foreach ($parents as $parentId) {
                    if (!is_string($parentId) || !$this->validIdentifier($parentId) || isset($seenParents[$parentId])) {
                        return false;
                    }
                    $seenParents[$parentId] = true;
                }
            }
            if (array_key_exists('derivation', $ref)) {
                if (!is_array($ref['derivation']) || array_is_list($ref['derivation'])) {
                    return false;
                }
            }
        }
        return true;
    }

    private function validVersionedReference(array $ref): bool
    {
        return isset($ref['id'], $ref['version'])
            && is_string($ref['id']) && $this->validIdentifier($ref['id'])
            && (is_string($ref['version']) || is_int($ref['version']))
            && trim((string) $ref['version']) !== '';
    }

    private function validIdentifier(string $value): bool
    {
        return trim($value) !== '' && $value === trim($value) && strlen($value) <= 200 && !str_contains($value, "\0");
    }

    private function validTimestamp(string $value): bool
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $value) !== 1) {
            return false;
        }
        try {
            new \DateTimeImmutable($value);
            return true;
        } catch (Throwable) {
            return false;
        }
    }

    private function validActorReason(string $actor, string $reason): bool
    {
        return trim($actor) !== '' && trim($reason) !== '';
    }

    private function isSha256(string $value): bool
    {
        return preg_match('/^[a-f0-9]{64}$/i', $value) === 1;
    }

    private function failure(string $code, string $detail = ''): array
    {
        return ['status' => $code, 'errors' => [$detail === '' ? $code : $detail]];
    }
}
