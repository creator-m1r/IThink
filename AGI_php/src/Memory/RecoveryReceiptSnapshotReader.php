<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

/**
 * Builds one immutable reconciliation input from a single SQLite read snapshot.
 *
 * The supplied PDO connection is permanently switched to query_only mode.
 * The caller must provide a dedicated connection; an existing transaction is
 * rejected rather than nested or silently reused.
 */
final class RecoveryReceiptSnapshotReader
{
    /**
     * @param array{
     *   expected_receipt:array{record_id:string,version_no:int,content_hash:string},
     *   participants:list<array{record_id:string,before_version:int,after_version:int}>,
     *   expected_events:list<array{event_type:string,entity_type:string,entity_id:string,actor_id:string,reason:string,payload:array}>
     * } $manifest
     *
     * @return array<string,mixed> Exact input schema accepted by RecoveryReceiptReconciler.
     */
    public static function read(PDO $pdo, string $databaseIdentity, array $manifest, ?RecoverySnapshotReadFaultInjector $faultInjector = null): array
    {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('RECOVERY_SNAPSHOT_REQUIRES_SQLITE');
        }
        if (trim($databaseIdentity) === '') {
            throw new InvalidArgumentException('RECOVERY_SNAPSHOT_DATABASE_IDENTITY_REQUIRED');
        }
        if ($pdo->inTransaction()) {
            throw new RuntimeException('RECOVERY_SNAPSHOT_EXTERNAL_TRANSACTION_FORBIDDEN');
        }
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::validateManifest($manifest);

        $queryOnly = (int) $pdo->query('PRAGMA query_only')->fetchColumn();
        if ($queryOnly !== 0) {
            throw new RuntimeException('RECOVERY_SNAPSHOT_CONNECTION_QUERY_ONLY_STATE_UNEXPECTED');
        }
        $pdo->exec('PRAGMA query_only = ON');
        if ((int) $pdo->query('PRAGMA query_only')->fetchColumn() !== 1) {
            throw new RuntimeException('RECOVERY_SNAPSHOT_QUERY_ONLY_NOT_ENFORCED');
        }

        $pdo->beginTransaction();
        try {
            // Metadata probes precede the first data-table SELECT. The Receipt read
            // establishes the SQLite data snapshot; all later table reads share it.
            self::beforeRead($faultInjector, 'snapshot.journal_mode');
            $journalMode = strtoupper((string) $pdo->query('PRAGMA journal_mode')->fetchColumn());
            self::beforeRead($faultInjector, 'snapshot.sqlite_version');
            $sqliteVersion = (string) $pdo->query('SELECT sqlite_version()')->fetchColumn();
            self::beforeRead($faultInjector, 'snapshot.schema_version');
            $schemaVersion = (int) $pdo->query('PRAGMA schema_version')->fetchColumn();
            self::beforeRead($faultInjector, 'snapshot.data_version_before');
            $dataVersionBefore = (int) $pdo->query('PRAGMA data_version')->fetchColumn();

            $receipt = self::readExactRecord(
                $pdo,
                $manifest['expected_receipt']['record_id'],
                $manifest['expected_receipt']['version_no'],
                $faultInjector
            );

            $participants = [];
            foreach ($manifest['participants'] as $participant) {
                $head = self::readCurrentVersion($pdo, $participant['record_id'], $faultInjector);
                if ($head === null) {
                    throw new RuntimeException('RECOVERY_SNAPSHOT_PARTICIPANT_RECORD_MISSING:' . $participant['record_id']);
                }
                $exact = self::readExactVersion($pdo, $participant['record_id'], $participant['after_version'], $faultInjector);
                $participants[] = [
                    'record_id' => $participant['record_id'],
                    'before_version' => $participant['before_version'],
                    'after_version' => $participant['after_version'],
                    'current_version' => $head,
                    'exact_version' => $exact,
                ];
            }

            $observedEvents = self::readExpectedEventCandidates($pdo, $manifest['expected_events'], $faultInjector);
            self::beforeRead($faultInjector, 'snapshot.data_version_after');
            $dataVersionAfter = (int) $pdo->query('PRAGMA data_version')->fetchColumn();
            if ($dataVersionAfter !== $dataVersionBefore) {
                throw new RuntimeException('RECOVERY_SNAPSHOT_DATA_VERSION_CHANGED_WITHIN_READ_TRANSACTION');
            }

            if (!$pdo->commit()) {
                throw new RuntimeException('RECOVERY_SNAPSHOT_READ_TRANSACTION_COMMIT_FAILED');
            }

            $snapshot = [
                'snapshot_id' => '',
                'database_identity' => $databaseIdentity,
                'consistent' => true,
                'expected_receipt' => $manifest['expected_receipt'],
                'receipt' => $receipt,
                'participants' => $participants,
                'expected_events' => $manifest['expected_events'],
                'observed_events' => $observedEvents,
            ];
            $identity = [
                'database_identity' => $databaseIdentity,
                'journal_mode' => $journalMode,
                'sqlite_version' => $sqliteVersion,
                'schema_version' => $schemaVersion,
                'data_version' => $dataVersionBefore,
                'expected_receipt' => $manifest['expected_receipt'],
                'receipt' => $receipt,
                'participants' => $participants,
                'expected_events' => $manifest['expected_events'],
                'observed_events' => $observedEvents,
            ];
            $snapshot['snapshot_id'] = hash('sha256', MemoryRepository::encodeCanonical($identity));
            return $snapshot;
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }
    }

    private static function beforeRead(?RecoverySnapshotReadFaultInjector $faultInjector, string $boundary): void
    {
        if ($faultInjector !== null) {
            $faultInjector->beforeRead($boundary);
        }
    }

    private static function validateManifest(array $manifest): void
    {
        self::exactKeys($manifest, ['expected_receipt', 'participants', 'expected_events'], 'RECOVERY_SNAPSHOT_MANIFEST_SCHEMA_INVALID');
        $receipt = $manifest['expected_receipt'];
        if (!is_array($receipt)) {
            throw new InvalidArgumentException('RECOVERY_SNAPSHOT_EXPECTED_RECEIPT_INVALID');
        }
        self::exactKeys($receipt, ['record_id', 'version_no', 'content_hash'], 'RECOVERY_SNAPSHOT_EXPECTED_RECEIPT_SCHEMA_INVALID');
        self::requireText($receipt['record_id'], 'RECOVERY_SNAPSHOT_EXPECTED_RECEIPT_ID_INVALID');
        self::requirePositiveInt($receipt['version_no'], 'RECOVERY_SNAPSHOT_EXPECTED_RECEIPT_VERSION_INVALID');
        self::requireHash($receipt['content_hash'], 'RECOVERY_SNAPSHOT_EXPECTED_RECEIPT_HASH_INVALID');

        if (!is_array($manifest['participants']) || $manifest['participants'] === [] || count($manifest['participants']) > 1000) {
            throw new InvalidArgumentException('RECOVERY_SNAPSHOT_PARTICIPANT_MANIFEST_INVALID');
        }
        $participantIds = [];
        foreach ($manifest['participants'] as $participant) {
            if (!is_array($participant)) {
                throw new InvalidArgumentException('RECOVERY_SNAPSHOT_PARTICIPANT_ENTRY_INVALID');
            }
            self::exactKeys($participant, ['record_id', 'before_version', 'after_version'], 'RECOVERY_SNAPSHOT_PARTICIPANT_SCHEMA_INVALID');
            self::requireText($participant['record_id'], 'RECOVERY_SNAPSHOT_PARTICIPANT_ID_INVALID');
            self::requirePositiveInt($participant['before_version'], 'RECOVERY_SNAPSHOT_PARTICIPANT_BEFORE_INVALID');
            self::requirePositiveInt($participant['after_version'], 'RECOVERY_SNAPSHOT_PARTICIPANT_AFTER_INVALID');
            if ($participant['after_version'] !== $participant['before_version'] + 1) {
                throw new InvalidArgumentException('RECOVERY_SNAPSHOT_PARTICIPANT_TRANSITION_INVALID');
            }
            if (isset($participantIds[$participant['record_id']])) {
                throw new InvalidArgumentException('RECOVERY_SNAPSHOT_PARTICIPANT_DUPLICATED');
            }
            $participantIds[$participant['record_id']] = true;
        }
        if (isset($participantIds[$receipt['record_id']])) {
            throw new InvalidArgumentException('RECOVERY_SNAPSHOT_RECEIPT_CANNOT_BE_A_PARTICIPANT');
        }

        if (!is_array($manifest['expected_events']) || $manifest['expected_events'] === [] || count($manifest['expected_events']) > 1000) {
            throw new InvalidArgumentException('RECOVERY_SNAPSHOT_EVENT_MANIFEST_INVALID');
        }
        foreach ($manifest['expected_events'] as $event) {
            if (!is_array($event)) {
                throw new InvalidArgumentException('RECOVERY_SNAPSHOT_EVENT_ENTRY_INVALID');
            }
            self::exactKeys($event, ['event_type', 'entity_type', 'entity_id', 'actor_id', 'reason', 'payload'], 'RECOVERY_SNAPSHOT_EVENT_SCHEMA_INVALID');
            foreach (['event_type', 'entity_type', 'entity_id', 'actor_id', 'reason'] as $field) {
                self::requireText($event[$field], 'RECOVERY_SNAPSHOT_EVENT_' . strtoupper($field) . '_INVALID');
            }
            if (!is_array($event['payload'])) {
                throw new InvalidArgumentException('RECOVERY_SNAPSHOT_EVENT_PAYLOAD_INVALID');
            }
        }
    }

    private static function readExactRecord(PDO $pdo, string $recordId, int $version, ?RecoverySnapshotReadFaultInjector $faultInjector): ?array
    {
        self::beforeRead($faultInjector, 'receipt.exact_version');
        $stmt = $pdo->prepare(
            'SELECT v.version_no,v.content_json,v.content_hash
             FROM memory_records r
             INNER JOIN memory_record_versions v ON v.record_id=r.record_id
             WHERE r.record_id=:record_id AND v.version_no=:version_no'
        );
        $stmt->execute([':record_id' => $recordId, ':version_no' => $version]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row === false) {
            return null;
        }
        return [
            'record_id' => $recordId,
            'version_no' => (int) $row['version_no'],
            'content_hash' => (string) $row['content_hash'],
            'content' => self::decodeContent((string) $row['content_json'], 'RECEIPT'),
        ];
    }

    private static function readCurrentVersion(PDO $pdo, string $recordId, ?RecoverySnapshotReadFaultInjector $faultInjector): ?int
    {
        self::beforeRead($faultInjector, 'participant.current_version:' . $recordId);
        $stmt = $pdo->prepare('SELECT current_version FROM memory_records WHERE record_id=:record_id');
        $stmt->execute([':record_id' => $recordId]);
        $value = $stmt->fetchColumn();
        return $value === false ? null : (int) $value;
    }

    private static function readExactVersion(PDO $pdo, string $recordId, int $version, ?RecoverySnapshotReadFaultInjector $faultInjector): ?array
    {
        self::beforeRead($faultInjector, 'participant.exact_version:' . $recordId);
        $stmt = $pdo->prepare(
            'SELECT version_no,content_json,content_hash
             FROM memory_record_versions
             WHERE record_id=:record_id AND version_no=:version_no'
        );
        $stmt->execute([':record_id' => $recordId, ':version_no' => $version]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row === false) {
            return null;
        }
        return [
            'version_no' => (int) $row['version_no'],
            'content_hash' => (string) $row['content_hash'],
            'content' => self::decodeContent((string) $row['content_json'], 'PARTICIPANT'),
        ];
    }

    /**
     * Fetch only rows matching one of the expected event descriptors.
     * Duplicate candidates are preserved so the reconciler can classify
     * ambiguity rather than silently deduplicating it.
     */
    private static function readExpectedEventCandidates(PDO $pdo, array $expectedEvents, ?RecoverySnapshotReadFaultInjector $faultInjector): array
    {
        $stmt = $pdo->prepare(
            'SELECT event_id,event_type,entity_type,entity_id,actor_id,reason,payload_json,payload_hash
             FROM memory_events
             WHERE event_type=:event_type AND entity_type=:entity_type AND entity_id=:entity_id
               AND actor_id=:actor_id AND reason=:reason
             ORDER BY event_sequence ASC
             LIMIT 10001'
        );
        $eventsById = [];
        foreach ($expectedEvents as $expectedIndex => $expected) {
            self::beforeRead($faultInjector, 'events.expected_candidate:' . $expectedIndex);
            $stmt->execute([
                ':event_type' => $expected['event_type'],
                ':entity_type' => $expected['entity_type'],
                ':entity_id' => $expected['entity_id'],
                ':actor_id' => $expected['actor_id'],
                ':reason' => $expected['reason'],
            ]);
            while (($row = $stmt->fetch(PDO::FETCH_ASSOC)) !== false) {
                $id = (string) $row['event_id'];
                $eventsById[$id] = [
                    'event_id' => $id,
                    'event_type' => (string) $row['event_type'],
                    'entity_type' => (string) $row['entity_type'],
                    'entity_id' => (string) $row['entity_id'],
                    'actor_id' => (string) $row['actor_id'],
                    'reason' => (string) $row['reason'],
                    'payload' => self::decodeContent((string) $row['payload_json'], 'EVENT'),
                    'payload_hash' => (string) $row['payload_hash'],
                ];
                if (count($eventsById) > 10000) {
                    throw new RuntimeException('RECOVERY_SNAPSHOT_EVENT_CANDIDATE_LIMIT_EXCEEDED');
                }
            }
        }
        return array_values($eventsById);
    }

    private static function decodeContent(string $json, string $kind): array
    {
        $value = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($value)) {
            throw new RuntimeException('RECOVERY_SNAPSHOT_' . $kind . '_CONTENT_NOT_OBJECT_OR_LIST');
        }
        return $value;
    }

    private static function exactKeys(array $value, array $expected, string $error): void
    {
        $actual = array_keys($value);
        sort($actual, SORT_STRING);
        sort($expected, SORT_STRING);
        if ($actual !== $expected) {
            throw new InvalidArgumentException($error);
        }
    }

    private static function requireText(mixed $value, string $error): void
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($error);
        }
    }

    private static function requirePositiveInt(mixed $value, string $error): void
    {
        if (!is_int($value) || $value < 1) {
            throw new InvalidArgumentException($error);
        }
    }

    private static function requireHash(mixed $value, string $error): void
    {
        if (!is_string($value) || preg_match('/\\A[a-f0-9]{64}\\z/', $value) !== 1) {
            throw new InvalidArgumentException($error);
        }
    }
}
