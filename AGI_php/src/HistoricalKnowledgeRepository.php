<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use PDO;
use RuntimeException;
use InvalidArgumentException;

/**
 * Append-only SQLite repository for historical knowledge provenance graphs.
 *
 * This class is deliberately separate from Engine's per-tick working memory.
 * It persists data only when explicitly constructed with a PDO SQLite
 * connection and installSchema() has been called.
 *
 * It does not establish truth, source authenticity, safety, licensing, or
 * deployment eligibility. A successful commit is a persistence result only.
 */
final class HistoricalKnowledgeRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('HistoricalKnowledgeRepository requires a PDO SQLite connection');
        }
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->pdo = $pdo;
    }

    /**
     * Create missing schema objects without replacing existing data.
     * UPDATE and DELETE are rejected by database triggers for all historical
     * tables. Database-file administrators remain outside this protection.
     */
    public function installSchema(): void
    {
        $statements = [
            'PRAGMA foreign_keys = ON',
            'CREATE TABLE IF NOT EXISTS hk_events (
                sequence INTEGER PRIMARY KEY AUTOINCREMENT,
                event_id TEXT NOT NULL UNIQUE,
                event_type TEXT NOT NULL,
                created_at TEXT NOT NULL,
                created_by TEXT NOT NULL,
                reason TEXT NOT NULL,
                record_count INTEGER NOT NULL,
                relation_count INTEGER NOT NULL,
                graph_hash TEXT NOT NULL,
                validator_status TEXT NOT NULL,
                warnings_json TEXT NOT NULL
            )',
            'CREATE TABLE IF NOT EXISTS hk_records (
                record_id TEXT PRIMARY KEY,
                logical_id TEXT NOT NULL,
                supersedes_record_id TEXT NULL,
                entity_type TEXT NOT NULL,
                schema_version TEXT NOT NULL,
                created_at TEXT NOT NULL,
                created_by TEXT NOT NULL,
                payload_json TEXT NOT NULL,
                record_json TEXT NOT NULL,
                content_hash TEXT NOT NULL,
                event_sequence INTEGER NOT NULL,
                FOREIGN KEY (supersedes_record_id) REFERENCES hk_records(record_id),
                FOREIGN KEY (event_sequence) REFERENCES hk_events(sequence)
            )',
            'CREATE INDEX IF NOT EXISTS hk_records_logical_sequence
                ON hk_records(logical_id, event_sequence DESC)',
            'CREATE TABLE IF NOT EXISTS hk_relations (
                relation_id TEXT PRIMARY KEY,
                logical_relation_id TEXT NOT NULL,
                supersedes_relation_id TEXT NULL,
                from_record_id TEXT NOT NULL,
                relation_type TEXT NOT NULL,
                to_record_id TEXT NOT NULL,
                created_at TEXT NOT NULL,
                created_by TEXT NOT NULL,
                evidence_refs_json TEXT NOT NULL,
                relation_json TEXT NOT NULL,
                content_hash TEXT NOT NULL,
                event_sequence INTEGER NOT NULL,
                FOREIGN KEY (supersedes_relation_id) REFERENCES hk_relations(relation_id),
                FOREIGN KEY (from_record_id) REFERENCES hk_records(record_id),
                FOREIGN KEY (to_record_id) REFERENCES hk_records(record_id),
                FOREIGN KEY (event_sequence) REFERENCES hk_events(sequence)
            )',
            'CREATE INDEX IF NOT EXISTS hk_relations_from
                ON hk_relations(from_record_id, event_sequence)',
            'CREATE INDEX IF NOT EXISTS hk_relations_to
                ON hk_relations(to_record_id, event_sequence)',
            'CREATE INDEX IF NOT EXISTS hk_relations_logical_sequence
                ON hk_relations(logical_relation_id, event_sequence DESC)',
            'CREATE TABLE IF NOT EXISTS hk_event_chain (
                event_sequence INTEGER PRIMARY KEY,
                chain_format TEXT NOT NULL,
                previous_event_hash TEXT NOT NULL,
                payload_hash TEXT NOT NULL,
                event_hash TEXT NOT NULL,
                FOREIGN KEY (event_sequence) REFERENCES hk_events(sequence)
            )',
            'CREATE INDEX IF NOT EXISTS hk_event_chain_hash
                ON hk_event_chain(event_hash)',
            'CREATE TABLE IF NOT EXISTS hk_schema_migrations (
                migration_id TEXT PRIMARY KEY,
                applied_at TEXT NOT NULL,
                details_json TEXT NOT NULL
            )',
            'CREATE TABLE IF NOT EXISTS hk_repository_migrations (
                migration_id TEXT PRIMARY KEY,
                created_at TEXT NOT NULL,
                event_count INTEGER NOT NULL,
                chain_head_hash TEXT NOT NULL
            )',
            'CREATE TABLE IF NOT EXISTS hk_review_tasks (
                task_id TEXT PRIMARY KEY,
                source_record_id TEXT NOT NULL,
                affected_record_id TEXT NOT NULL,
                dependency_path_json TEXT NOT NULL,
                reason TEXT NOT NULL,
                status TEXT NOT NULL,
                created_at TEXT NOT NULL,
                event_sequence INTEGER NOT NULL,
                FOREIGN KEY (source_record_id) REFERENCES hk_records(record_id),
                FOREIGN KEY (affected_record_id) REFERENCES hk_records(record_id),
                FOREIGN KEY (event_sequence) REFERENCES hk_events(sequence)
            )',
        ];

        foreach ($statements as $sql) {
            $this->pdo->exec($sql);
        }

        $this->migrateCanonicalEnvelopeColumns();

        $foreignKeysEnabled = (int) $this->pdo->query('PRAGMA foreign_keys')->fetchColumn();
        if ($foreignKeysEnabled !== 1) {
            throw new RuntimeException('SQLite foreign key enforcement could not be enabled');
        }

        foreach (['hk_events', 'hk_records', 'hk_relations', 'hk_review_tasks', 'hk_event_chain', 'hk_repository_migrations', 'hk_schema_migrations'] as $table) {
            $this->pdo->exec(
                'CREATE TRIGGER IF NOT EXISTS ' . $table . '_no_update
                 BEFORE UPDATE ON ' . $table . '
                 BEGIN SELECT RAISE(ABORT, \'append_only_table_update_forbidden\'); END'
            );
            $this->pdo->exec(
                'CREATE TRIGGER IF NOT EXISTS ' . $table . '_no_delete
                 BEFORE DELETE ON ' . $table . '
                 BEGIN SELECT RAISE(ABORT, \'append_only_table_delete_forbidden\'); END'
            );
        }

        $this->initializeEventChainIfNeeded();
    }

    /**
     * Append a complete validated graph atomically.
     *
     * Each input record may additionally contain logical_id and
     * supersedes_record_id. Each relation may additionally contain
     * logical_relation_id and supersedes_relation_id.
     *
     * @param array<int,array<string,mixed>> $records
     * @param array<int,array<string,mixed>> $relations
     * @param array{created_by:string,reason:string,allow_open_lineage?:bool,event_id?:string,created_at?:string} $audit
     * @return array{status:string,event_id:string,sequence:int,graph_hash:string,event_hash:string,payload_hash:string,validator:array<string,mixed>,review_tasks_created:int}
     */
    public function appendGraph(array $records, array $relations, array $audit): array
    {
        $actor = $audit['created_by'] ?? null;
        $reason = $audit['reason'] ?? null;
        if (!is_string($actor) || trim($actor) === '') {
            throw new InvalidArgumentException('audit.created_by must be a non-empty string');
        }
        if (!is_string($reason) || trim($reason) === '') {
            throw new InvalidArgumentException('audit.reason must be a non-empty string');
        }
        if ($this->pdo->inTransaction()) {
            throw new RuntimeException('Nested transactions are not supported by HistoricalKnowledgeRepository');
        }
        if ($records === [] && $relations === []) {
            throw new InvalidArgumentException('An append event must contain at least one record or relation');
        }

        $this->pdo->beginTransaction();
        try {
            $existingChainIntegrity = $this->verifyEventChain();
            if ($existingChainIntegrity['errors'] !== []) {
                throw new RuntimeException(
                    'Cannot append to a repository with an invalid event chain: ' . implode('; ', $existingChainIntegrity['errors'])
                );
            }

            $validationGraph = $this->composeValidationGraph($records, $relations);
            $validation = HistoricalKnowledgeLineageValidator::validateGraph(
                $validationGraph['records'],
                $validationGraph['relations']
            );
            if ($validation['status'] === 'INVALID') {
                throw new InvalidArgumentException(
                    'Historical knowledge graph is invalid: ' . implode('; ', $validation['errors'])
                );
            }
            if ($validation['status'] === 'VALID_WITH_OPEN_LINEAGE'
                && ($audit['allow_open_lineage'] ?? false) !== true) {
                throw new InvalidArgumentException(
                    'Open provenance lineage requires explicit audit.allow_open_lineage=true'
                );
            }
    
            $recordIds = [];
            $logicalRecordIds = [];
            foreach ($records as $record) {
                if (!is_array($record) || !isset($record['record_id'])) {
                    throw new InvalidArgumentException('Every record must have a valid record_id');
                }
                $recordId = (string) $record['record_id'];
                if (isset($recordIds[$recordId])) {
                    throw new InvalidArgumentException('Duplicate record_id in append batch: ' . $recordId);
                }
                $recordIds[$recordId] = true;
                $logicalId = $record['logical_id'] ?? $recordId;
                if (!is_string($logicalId) || trim($logicalId) === '') {
                    throw new InvalidArgumentException('logical_id must be a non-empty string');
                }
                if (isset($logicalRecordIds[$logicalId])) {
                    throw new InvalidArgumentException('Only one version per logical_id is allowed in one append batch: ' . $logicalId);
                }
                $logicalRecordIds[$logicalId] = true;
                $supersedes = $record['supersedes_record_id'] ?? null;
                if ($supersedes !== null && (!is_string($supersedes) || trim($supersedes) === '')) {
                    throw new InvalidArgumentException('supersedes_record_id must be null or a non-empty string');
                }
            }
    
            $relationIds = [];
            $logicalRelationIds = [];
            foreach ($relations as $relation) {
                if (!is_array($relation) || !isset($relation['relation_id'])) {
                    throw new InvalidArgumentException('Every relation must have a valid relation_id');
                }
                $relationId = (string) $relation['relation_id'];
                if (isset($relationIds[$relationId])) {
                    throw new InvalidArgumentException('Duplicate relation_id in append batch: ' . $relationId);
                }
                $relationIds[$relationId] = true;
                $logicalId = $relation['logical_relation_id'] ?? $relationId;
                if (!is_string($logicalId) || trim($logicalId) === '') {
                    throw new InvalidArgumentException('logical_relation_id must be a non-empty string');
                }
                if (isset($logicalRelationIds[$logicalId])) {
                    throw new InvalidArgumentException('Only one version per logical_relation_id is allowed in one append batch: ' . $logicalId);
                }
                $logicalRelationIds[$logicalId] = true;
                $supersedes = $relation['supersedes_relation_id'] ?? null;
                if ($supersedes !== null && (!is_string($supersedes) || trim($supersedes) === '')) {
                    throw new InvalidArgumentException('supersedes_relation_id must be null or a non-empty string');
                }
            }
    
            $createdAt = $audit['created_at'] ?? gmdate('Y-m-d\TH:i:s\Z');
            if (!is_string($createdAt) || trim($createdAt) === '') {
                throw new InvalidArgumentException('audit.created_at must be a non-empty timestamp string');
            }
            $eventId = $audit['event_id'] ?? self::newId('event');
            if (!is_string($eventId) || trim($eventId) === '') {
                throw new InvalidArgumentException('audit.event_id must be a non-empty string');
            }
    
            // Canonicalization and all JSON encoding finish before the first INSERT; the read/validation snapshot is already protected by this transaction.
            $recordRows = [];
            foreach ($records as $record) {
                $recordId = (string) $record['record_id'];
                $logicalId = (string) ($record['logical_id'] ?? $recordId);
                $payloadJson = self::encodeCanonical($record['payload']);
                $supersedesRecordId = $record['supersedes_record_id'] ?? null;
                $recordEnvelope = $record;
                $recordEnvelope['logical_id'] = $logicalId;
                $recordEnvelope['supersedes_record_id'] = $supersedesRecordId;
                $recordEnvelopeJson = self::encodeCanonical($recordEnvelope);
                $recordRows[] = [
                    'record' => $record,
                    'record_id' => $recordId,
                    'logical_id' => $logicalId,
                    'supersedes_record_id' => $supersedesRecordId,
                    'payload_json' => $payloadJson,
                    'record_json' => $recordEnvelopeJson,
                    'content_hash' => hash('sha256', $recordEnvelopeJson),
                ];
            }
            $relationRows = [];
            foreach ($relations as $relation) {
                $relationId = (string) $relation['relation_id'];
                $logicalId = (string) ($relation['logical_relation_id'] ?? $relationId);
                $evidenceJson = self::encodeCanonical($relation['evidence_refs']);
                $supersedesRelationId = $relation['supersedes_relation_id'] ?? null;
                $relationEnvelope = $relation;
                $relationEnvelope['logical_relation_id'] = $logicalId;
                $relationEnvelope['supersedes_relation_id'] = $supersedesRelationId;
                $relationEnvelopeJson = self::encodeCanonical($relationEnvelope);
                $relationRows[] = [
                    'relation' => $relation,
                    'relation_id' => $relationId,
                    'logical_relation_id' => $logicalId,
                    'supersedes_relation_id' => $supersedesRelationId,
                    'evidence_refs_json' => $evidenceJson,
                    'relation_json' => $relationEnvelopeJson,
                    'content_hash' => hash('sha256', $relationEnvelopeJson),
                ];
            }
            $graphHash = hash('sha256', self::encodeCanonical([
                'records' => $records,
                'relations' => $relations,
            ]));

            $reviewTasksCreated = 0;
            $event = $this->pdo->prepare(
                'INSERT INTO hk_events
                (event_id,event_type,created_at,created_by,reason,record_count,relation_count,graph_hash,validator_status,warnings_json)
                VALUES (:event_id,:event_type,:created_at,:created_by,:reason,:record_count,:relation_count,:graph_hash,:validator_status,:warnings_json)'
            );
            $event->execute([
                ':event_id' => $eventId,
                ':event_type' => 'GRAPH_APPENDED',
                ':created_at' => $createdAt,
                ':created_by' => $actor,
                ':reason' => $reason,
                ':record_count' => count($records),
                ':relation_count' => count($relations),
                ':graph_hash' => $graphHash,
                ':validator_status' => $validation['status'],
                ':warnings_json' => self::encodeCanonical($validation['warnings']),
            ]);
            $sequence = (int) $this->pdo->lastInsertId();

            $recordInsert = $this->pdo->prepare(
                'INSERT INTO hk_records
                (record_id,logical_id,supersedes_record_id,entity_type,schema_version,created_at,created_by,payload_json,record_json,content_hash,event_sequence)
                VALUES (:record_id,:logical_id,:supersedes_record_id,:entity_type,:schema_version,:created_at,:created_by,:payload_json,:record_json,:content_hash,:event_sequence)'
            );
            foreach ($recordRows as $row) {
                $record = $row['record'];
                $supersedes = $row['supersedes_record_id'];
                if ($supersedes !== null) {
                    $previous = $this->fetchRecordMetadata($supersedes);
                    if ($previous === null || $previous['logical_id'] !== $row['logical_id']) {
                        throw new InvalidArgumentException('supersedes_record_id must reference an existing version of the same logical record');
                    }
                    $latestPrevious = $this->pdo->prepare('SELECT record_id FROM hk_records WHERE logical_id = :logical_id ORDER BY event_sequence DESC LIMIT 1');
                    $latestPrevious->execute([':logical_id' => $row['logical_id']]);
                    if (($latestPrevious->fetchColumn() ?: null) !== $supersedes) {
                        throw new InvalidArgumentException('supersedes_record_id must reference the latest existing version');
                    }
                    if ($previous['entity_type'] !== $record['entity_type']) {
                        throw new InvalidArgumentException('A record version cannot change entity_type');
                    }
                } else {
                    $existing = $this->pdo->prepare('SELECT record_id FROM hk_records WHERE logical_id = :logical_id LIMIT 1');
                    $existing->execute([':logical_id' => $row['logical_id']]);
                    if ($existing->fetch() !== false) {
                        throw new InvalidArgumentException('A later logical record version must explicitly supersede its predecessor');
                    }
                }

                $recordInsert->execute([
                    ':record_id' => $row['record_id'],
                    ':logical_id' => $row['logical_id'],
                    ':supersedes_record_id' => $supersedes,
                    ':entity_type' => (string) $record['entity_type'],
                    ':schema_version' => (string) $record['schema_version'],
                    ':created_at' => (string) $record['created_at'],
                    ':created_by' => (string) $record['created_by'],
                    ':payload_json' => $row['payload_json'],
                    ':record_json' => $row['record_json'],
                    ':content_hash' => $row['content_hash'],
                    ':event_sequence' => $sequence,
                ]);
            }

            $relationInsert = $this->pdo->prepare(
                'INSERT INTO hk_relations
                (relation_id,logical_relation_id,supersedes_relation_id,from_record_id,relation_type,to_record_id,created_at,created_by,evidence_refs_json,relation_json,content_hash,event_sequence)
                VALUES (:relation_id,:logical_relation_id,:supersedes_relation_id,:from_record_id,:relation_type,:to_record_id,:created_at,:created_by,:evidence_refs_json,:relation_json,:content_hash,:event_sequence)'
            );
            foreach ($relationRows as $row) {
                $relation = $row['relation'];
                $supersedes = $row['supersedes_relation_id'];
                if ($supersedes !== null) {
                    $previous = $this->fetchRelationMetadata($supersedes);
                    if ($previous === null || $previous['logical_relation_id'] !== $row['logical_relation_id']) {
                        throw new InvalidArgumentException('supersedes_relation_id must reference an existing version of the same logical relation');
                    }
                    $latestPrevious = $this->pdo->prepare('SELECT relation_id FROM hk_relations WHERE logical_relation_id = :logical_id ORDER BY event_sequence DESC LIMIT 1');
                    $latestPrevious->execute([':logical_id' => $row['logical_relation_id']]);
                    if (($latestPrevious->fetchColumn() ?: null) !== $supersedes) {
                        throw new InvalidArgumentException('supersedes_relation_id must reference the latest existing version');
                    }
                } else {
                    $existing = $this->pdo->prepare('SELECT relation_id FROM hk_relations WHERE logical_relation_id = :logical_id LIMIT 1');
                    $existing->execute([':logical_id' => $row['logical_relation_id']]);
                    if ($existing->fetch() !== false) {
                        throw new InvalidArgumentException('A later logical relation version must explicitly supersede its predecessor');
                    }
                }

                $relationInsert->execute([
                    ':relation_id' => $row['relation_id'],
                    ':logical_relation_id' => $row['logical_relation_id'],
                    ':supersedes_relation_id' => $supersedes,
                    ':from_record_id' => (string) $relation['from_record_id'],
                    ':relation_type' => (string) $relation['relation_type'],
                    ':to_record_id' => (string) $relation['to_record_id'],
                    ':created_at' => (string) $relation['created_at'],
                    ':created_by' => (string) $relation['created_by'],
                    ':evidence_refs_json' => $row['evidence_refs_json'],
                    ':relation_json' => $row['relation_json'],
                    ':content_hash' => $row['content_hash'],
                    ':event_sequence' => $sequence,
                ]);
            }

            foreach ($recordRows as $row) {
                $record = $row['record'];
                if (($record['entity_type'] ?? null) === 'HistoricalSource'
                    && $row['supersedes_record_id'] !== null) {
                    $dependents = $this->findDependentsInternal((string) $row['supersedes_record_id']);
                    foreach ($dependents as $dependent) {
                        $taskId = self::newId('review');
                        $task = $this->pdo->prepare(
                            'INSERT INTO hk_review_tasks
                            (task_id,source_record_id,affected_record_id,dependency_path_json,reason,status,created_at,event_sequence)
                            VALUES (:task_id,:source_record_id,:affected_record_id,:dependency_path_json,:reason,:status,:created_at,:event_sequence)'
                        );
                        $task->execute([
                            ':task_id' => $taskId,
                            ':source_record_id' => $row['record_id'],
                            ':affected_record_id' => $dependent['record_id'],
                            ':dependency_path_json' => self::encodeCanonical($dependent['path']),
                            ':reason' => 'A newer version of the historical source was appended; assess evidence impact.',
                            ':status' => 'REVIEW_REQUIRED',
                            ':created_at' => $createdAt,
                            ':event_sequence' => $sequence,
                        ]);
                        $reviewTasksCreated++;
                    }
                }
            }

            $eventPayload = $this->eventPayload($sequence);
            $payloadHash = hash('sha256', self::encodeCanonical($eventPayload));
            $previousEventHash = $this->latestEventHash();
            $chainFormat = 'sha256-chain-v1';
            $eventEnvelope = $this->eventHashEnvelope(
                $sequence,
                $eventId,
                'GRAPH_APPENDED',
                $createdAt,
                $actor,
                $reason,
                count($records),
                count($relations),
                $graphHash,
                $validation['status'],
                self::encodeCanonical($validation['warnings']),
                $payloadHash,
                $previousEventHash,
                $chainFormat
            );
            $eventHash = hash('sha256', self::encodeCanonical($eventEnvelope));
            $chainInsert = $this->pdo->prepare(
                'INSERT INTO hk_event_chain
                (event_sequence,chain_format,previous_event_hash,payload_hash,event_hash)
                VALUES (:event_sequence,:chain_format,:previous_event_hash,:payload_hash,:event_hash)'
            );
            $chainInsert->execute([
                ':event_sequence' => $sequence,
                ':chain_format' => $chainFormat,
                ':previous_event_hash' => $previousEventHash,
                ':payload_hash' => $payloadHash,
                ':event_hash' => $eventHash,
            ]);

            $this->pdo->commit();
        } catch (\Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }

        return [
            'status' => 'COMMITTED',
            'event_id' => $eventId,
            'sequence' => $sequence,
            'graph_hash' => $graphHash,
            'event_hash' => $eventHash,
            'payload_hash' => $payloadHash,
            'validator' => $validation,
            'review_tasks_created' => $reviewTasksCreated,
        ];
    }

    /** Restore the active graph state immediately after a committed event. */
    public function snapshot(int $sequence): array
    {
        if ($sequence < 1) {
            throw new InvalidArgumentException('Snapshot sequence must be positive');
        }
        $event = $this->pdo->prepare('SELECT sequence FROM hk_events WHERE sequence = :sequence');
        $event->execute([':sequence' => $sequence]);
        if ($event->fetch() === false) {
            throw new InvalidArgumentException('Unknown snapshot sequence: ' . $sequence);
        }

        $records = $this->pdo->prepare(
            'SELECT r.* FROM hk_records r
             WHERE r.event_sequence <= :sequence
               AND NOT EXISTS (
                   SELECT 1 FROM hk_records newer
                   WHERE newer.logical_id = r.logical_id
                     AND newer.event_sequence <= :sequence
                     AND newer.event_sequence > r.event_sequence
               )
             ORDER BY r.logical_id'
        );
        $records->execute([':sequence' => $sequence]);
        $recordRows = $records->fetchAll();
        $activeIds = [];
        $recordOutput = [];
        foreach ($recordRows as $row) {
            $recordOutput[] = self::decodeJson($row['record_json']);
            $activeIds[$row['record_id']] = true;
        }

        $relations = $this->pdo->prepare(
            'SELECT r.* FROM hk_relations r
             WHERE r.event_sequence <= :sequence
               AND NOT EXISTS (
                   SELECT 1 FROM hk_relations newer
                   WHERE newer.logical_relation_id = r.logical_relation_id
                     AND newer.event_sequence <= :sequence
                     AND newer.event_sequence > r.event_sequence
               )
             ORDER BY r.logical_relation_id'
        );
        $relations->execute([':sequence' => $sequence]);
        $relationOutput = [];
        foreach ($relations->fetchAll() as $row) {
            if (!isset($activeIds[$row['from_record_id']]) || !isset($activeIds[$row['to_record_id']])) {
                continue;
            }
            $relationOutput[] = self::decodeJson($row['relation_json']);
        }

        $snapshotHash = hash('sha256', self::encodeCanonical([
            'records' => $recordOutput,
            'relations' => $relationOutput,
        ]));

        return [
            'status' => 'RESTORED',
            'snapshot_sequence' => $sequence,
            'records' => $recordOutput,
            'relations' => $relationOutput,
            'snapshot_hash' => $snapshotHash,
            'may_be_deployed' => false,
        ];
    }

    /** Restore the latest committed graph, or report an actually empty store. */
    public function latestSnapshot(): array
    {
        $row = $this->pdo->query('SELECT MAX(sequence) AS max_sequence FROM hk_events')->fetch();
        $sequence = (int) ($row['max_sequence'] ?? 0);
        if ($sequence === 0) {
            return ['status' => 'EMPTY', 'snapshot_sequence' => null, 'records' => [], 'relations' => [], 'may_be_deployed' => false];
        }
        return $this->snapshot($sequence);
    }

    /**
     * Return a verified chain/snapshot checkpoint at a historical sequence.
     * Null selects the current head; zero represents the genesis state.
     *
     * @return array{status:string,sequence:int|null,event_count:int,head_event_hash:string,snapshot_hash:string|null}
     */
    public function checkpointAtSequence(?int $sequence): array
    {
        $integrity = $this->integrityCheck();
        if (($integrity['status'] ?? null) !== 'INTEGRITY_OK' || ($integrity['errors'] ?? null) !== []) {
            throw new RuntimeException('Cannot read a checkpoint from an invalid historical repository');
        }

        $latestRow = $this->pdo->query('SELECT MAX(sequence) AS max_sequence, COUNT(*) AS event_count FROM hk_events')->fetch();
        $latestSequence = $latestRow['max_sequence'] === null ? null : (int) $latestRow['max_sequence'];
        $latestCount = (int) $latestRow['event_count'];
        if ($sequence === null) {
            $sequence = $latestSequence ?? 0;
        }

        if ($sequence === 0) {
            if ($latestCount !== 0) {
                return ['status' => 'CHECKPOINT_NOT_PRESENT', 'sequence' => 0, 'event_count' => 0, 'head_event_hash' => self::genesisEventHash(), 'snapshot_hash' => null];
            }
            return ['status' => 'CHECKPOINT_VALID', 'sequence' => null, 'event_count' => 0, 'head_event_hash' => self::genesisEventHash(), 'snapshot_hash' => null];
        }
        if ($sequence < 1 || $latestSequence === null || $sequence > $latestSequence) {
            return ['status' => 'CHECKPOINT_NOT_PRESENT', 'sequence' => $sequence, 'event_count' => 0, 'head_event_hash' => '', 'snapshot_hash' => null];
        }

        $event = $this->pdo->prepare('SELECT event_hash FROM hk_event_chain WHERE event_sequence = :sequence');
        $event->execute([':sequence' => $sequence]);
        $eventHash = $event->fetchColumn();
        if (!is_string($eventHash)) {
            return ['status' => 'CHECKPOINT_NOT_PRESENT', 'sequence' => $sequence, 'event_count' => 0, 'head_event_hash' => '', 'snapshot_hash' => null];
        }

        $count = $this->pdo->prepare('SELECT COUNT(*) FROM hk_events WHERE sequence <= :sequence');
        $count->execute([':sequence' => $sequence]);
        $snapshot = $this->snapshot($sequence);
        return [
            'status' => 'CHECKPOINT_VALID',
            'sequence' => $sequence,
            'event_count' => (int) $count->fetchColumn(),
            'head_event_hash' => $eventHash,
            'snapshot_hash' => $snapshot['snapshot_hash'],
        ];
    }

    /** Return all immutable versions for one logical record in event order. */
    public function recordHistory(string $logicalId): array
    {
        if (trim($logicalId) === '') {
            throw new InvalidArgumentException('logicalId must be non-empty');
        }
        $statement = $this->pdo->prepare(
            'SELECT * FROM hk_records WHERE logical_id = :logical_id ORDER BY event_sequence, record_id'
        );
        $statement->execute([':logical_id' => $logicalId]);
        $history = [];
        foreach ($statement->fetchAll() as $row) {
            $history[] = [
                'record_id' => $row['record_id'],
                'logical_id' => $row['logical_id'],
                'supersedes_record_id' => $row['supersedes_record_id'],
                'entity_type' => $row['entity_type'],
                'created_at' => $row['created_at'],
                'created_by' => $row['created_by'],
                'payload' => self::decodeJson($row['payload_json']),
                'record' => self::decodeJson($row['record_json']),
                'content_hash' => $row['content_hash'],
                'event_sequence' => (int) $row['event_sequence'],
            ];
        }
        return $history;
    }

    /**
     * Find all reachable downstream entities from a source record, preserving
     * each dependency path. The source itself is not returned as a dependent.
     */
    public function findSourceDependents(string $sourceRecordId): array
    {
        $source = $this->fetchRecordMetadata($sourceRecordId);
        if ($source === null || $source['entity_type'] !== 'HistoricalSource') {
            throw new InvalidArgumentException('Unknown record or record is not a HistoricalSource: ' . $sourceRecordId);
        }
        return $this->findDependentsInternal($sourceRecordId);
    }

    /** Verify indexed columns, stored row hashes, event payloads, the SHA-256 chain, and supersedes references. */
    public function integrityCheck(): array
    {
        $errors = [];
        $checkedRecords = 0;
        $checkedRelations = 0;

        foreach ($this->pdo->query('SELECT * FROM hk_records ORDER BY event_sequence, record_id')->fetchAll() as $row) {
            try {
                $record = self::decodeJson($row['record_json']);
                $payload = self::decodeJson($row['payload_json']);
                $recordColumnExpectations = [
                    'record_id' => (string) ($record['record_id'] ?? ''),
                    'entity_type' => (string) ($record['entity_type'] ?? ''),
                    'schema_version' => (string) ($record['schema_version'] ?? ''),
                    'created_at' => (string) ($record['created_at'] ?? ''),
                    'created_by' => (string) ($record['created_by'] ?? ''),
                ];
                if (array_key_exists('logical_id', $record)) {
                    $recordColumnExpectations['logical_id'] = (string) $record['logical_id'];
                }
                if (array_key_exists('supersedes_record_id', $record)) {
                    $recordColumnExpectations['supersedes_record_id'] = $record['supersedes_record_id'];
                }
                foreach ($recordColumnExpectations as $column => $expectedValue) {
                    if ($row[$column] !== $expectedValue) {
                        $errors[] = 'record_' . $column . '_column_mismatch:' . $row['record_id'];
                    }
                }
                if (($record['payload'] ?? null) !== $payload) {
                    $errors[] = 'record_payload_column_mismatch:' . $row['record_id'];
                }
                if (!hash_equals($row['content_hash'], hash('sha256', self::encodeCanonical($record)))) {
                    $errors[] = 'record_hash_mismatch:' . $row['record_id'];
                }
                if ($row['supersedes_record_id'] !== null) {
                    $previous = $this->fetchRecordMetadata($row['supersedes_record_id']);
                    if ($previous === null || $previous['logical_id'] !== $row['logical_id']) {
                        $errors[] = 'record_supersedes_chain_invalid:' . $row['record_id'];
                    }
                }
                $checkedRecords++;
            } catch (\Throwable $error) {
                $errors[] = 'record_integrity_error:' . $row['record_id'] . ':' . $error->getMessage();
            }
        }

        foreach ($this->pdo->query('SELECT * FROM hk_relations ORDER BY event_sequence, relation_id')->fetchAll() as $row) {
            try {
                $relation = self::decodeJson($row['relation_json']);
                $evidenceRefs = self::decodeJson($row['evidence_refs_json']);
                $relationColumnExpectations = [
                    'relation_id' => (string) ($relation['relation_id'] ?? ''),
                    'from_record_id' => (string) ($relation['from_record_id'] ?? ''),
                    'relation_type' => (string) ($relation['relation_type'] ?? ''),
                    'to_record_id' => (string) ($relation['to_record_id'] ?? ''),
                    'created_at' => (string) ($relation['created_at'] ?? ''),
                    'created_by' => (string) ($relation['created_by'] ?? ''),
                ];
                if (array_key_exists('logical_relation_id', $relation)) {
                    $relationColumnExpectations['logical_relation_id'] = (string) $relation['logical_relation_id'];
                }
                if (array_key_exists('supersedes_relation_id', $relation)) {
                    $relationColumnExpectations['supersedes_relation_id'] = $relation['supersedes_relation_id'];
                }
                foreach ($relationColumnExpectations as $column => $expectedValue) {
                    if ($row[$column] !== $expectedValue) {
                        $errors[] = 'relation_' . $column . '_column_mismatch:' . $row['relation_id'];
                    }
                }
                if (($relation['evidence_refs'] ?? null) !== $evidenceRefs) {
                    $errors[] = 'relation_evidence_column_mismatch:' . $row['relation_id'];
                }
                if (!hash_equals($row['content_hash'], hash('sha256', self::encodeCanonical($relation)))) {
                    $errors[] = 'relation_hash_mismatch:' . $row['relation_id'];
                }
                if ($row['supersedes_relation_id'] !== null) {
                    $previous = $this->fetchRelationMetadata($row['supersedes_relation_id']);
                    if ($previous === null || $previous['logical_relation_id'] !== $row['logical_relation_id']) {
                        $errors[] = 'relation_supersedes_chain_invalid:' . $row['relation_id'];
                    }
                }
                $checkedRelations++;
            } catch (\Throwable $error) {
                $errors[] = 'relation_integrity_error:' . $row['relation_id'] . ':' . $error->getMessage();
            }
        }

        foreach ($this->pdo->query('PRAGMA foreign_key_check')->fetchAll() as $foreignKeyError) {
            $errors[] = 'foreign_key_violation:' . ($foreignKeyError['table'] ?? 'unknown') . ':' . ($foreignKeyError['rowid'] ?? 'unknown');
        }

        $eventChain = $this->verifyEventChain();
        foreach ($eventChain['errors'] as $chainError) {
            $errors[] = $chainError;
        }

        $latest = $this->latestSnapshot();
        $lineageStatus = 'EMPTY';
        $lineageWarnings = [];
        if ($latest['status'] !== 'EMPTY') {
            $lineage = HistoricalKnowledgeLineageValidator::validateGraph($latest['records'], $latest['relations']);
            $lineageStatus = $lineage['status'];
            $lineageWarnings = $lineage['warnings'];
            foreach ($lineage['errors'] as $lineageError) {
                $errors[] = 'latest_graph:' . $lineageError;
            }
        }

        return [
            'status' => $errors === [] ? 'INTEGRITY_OK' : 'INTEGRITY_ERRORS',
            'records_checked' => $checkedRecords,
            'relations_checked' => $checkedRelations,
            'events_checked' => $eventChain['events_checked'],
            'chain_head_hash' => $eventChain['chain_head_hash'],
            'lineage_status' => $lineageStatus,
            'lineage_warnings' => $lineageWarnings,
            'errors' => $errors,
            'may_be_deployed' => false,
        ];
    }

    /**
     * Recompute every event payload and chained hash from persisted rows.
     * This detects accidental or unauthorized edits when the attacker has
     * not also replaced the complete chain and its external trust anchor.
     *
     * @return array{errors:array<int,string>,events_checked:int,chain_head_hash:string}
     */
    private function verifyEventChain(): array
    {
        $errors = [];
        $eventsChecked = 0;
        $previousHash = self::genesisEventHash();
        $events = $this->pdo->query(
            'SELECT e.*, c.chain_format, c.previous_event_hash, c.payload_hash, c.event_hash
             FROM hk_events e
             LEFT JOIN hk_event_chain c ON c.event_sequence = e.sequence
             ORDER BY e.sequence'
        )->fetchAll();
        $chainCount = (int) $this->pdo->query('SELECT COUNT(*) FROM hk_event_chain')->fetchColumn();
        if ($chainCount !== count($events)) {
            $errors[] = 'event_chain_count_mismatch:events=' . count($events) . ':chain=' . $chainCount;
        }

        $migration = $this->pdo->query(
            "SELECT event_count,chain_head_hash FROM hk_repository_migrations WHERE migration_id = 'event_chain_v1'"
        )->fetch();
        if ($migration === false) {
            $errors[] = 'event_chain_migration_marker_missing';
        } elseif ((int) $migration['event_count'] > count($events)) {
            $errors[] = 'event_chain_migration_event_count_exceeds_ledger';
        }

        foreach ($events as $event) {
            $sequence = (int) $event['sequence'];
            if (!is_string($event['event_hash'])) {
                $errors[] = 'event_chain_entry_missing:' . $sequence;
                $previousHash = 'MISSING_EVENT_CHAIN_ENTRY:' . $sequence;
                continue;
            }

            try {
                $payload = $this->eventPayload($sequence);
                $payloadHash = hash('sha256', self::encodeCanonical($payload));
                if (!hash_equals((string) $event['payload_hash'], $payloadHash)) {
                    $errors[] = 'event_payload_hash_mismatch:' . $sequence;
                }
                if (count($payload['records']) !== (int) $event['record_count']) {
                    $errors[] = 'event_record_count_mismatch:' . $sequence;
                }
                if (count($payload['relations']) !== (int) $event['relation_count']) {
                    $errors[] = 'event_relation_count_mismatch:' . $sequence;
                }
                if (!hash_equals((string) $event['previous_event_hash'], $previousHash)) {
                    $errors[] = 'event_chain_previous_hash_mismatch:' . $sequence;
                }
                if ($event['chain_format'] !== 'sha256-chain-v1') {
                    $errors[] = 'event_chain_format_unknown:' . $sequence;
                }

                $envelope = $this->eventHashEnvelope(
                    $sequence,
                    (string) $event['event_id'],
                    (string) $event['event_type'],
                    (string) $event['created_at'],
                    (string) $event['created_by'],
                    (string) $event['reason'],
                    (int) $event['record_count'],
                    (int) $event['relation_count'],
                    (string) $event['graph_hash'],
                    (string) $event['validator_status'],
                    (string) $event['warnings_json'],
                    $payloadHash,
                    $previousHash,
                    (string) $event['chain_format']
                );
                $expectedEventHash = hash('sha256', self::encodeCanonical($envelope));
                if (!hash_equals((string) $event['event_hash'], $expectedEventHash)) {
                    $errors[] = 'event_hash_mismatch:' . $sequence;
                }
                $previousHash = $expectedEventHash;
                $eventsChecked++;
            } catch (\\Throwable $error) {
                $errors[] = 'event_chain_integrity_error:' . $sequence . ':' . $error->getMessage();
                $previousHash = 'INVALID_EVENT_CHAIN_ENTRY:' . $sequence;
            }
        }

        if ($migration !== false) {
            $baselineCount = (int) $migration['event_count'];
            $expectedBaselineHash = self::genesisEventHash();
            if ($baselineCount > 0 && isset($events[$baselineCount - 1]['event_hash'])) {
                $expectedBaselineHash = (string) $events[$baselineCount - 1]['event_hash'];
            }
            if (!hash_equals((string) $migration['chain_head_hash'], $expectedBaselineHash)) {
                $errors[] = 'event_chain_migration_anchor_mismatch';
            }
        }

        return [
            'errors' => $errors,
            'events_checked' => $eventsChecked,
            'chain_head_hash' => $previousHash,
        ];
    }

    /**
     * Compose the current active graph with the submitted append-only delta.
     * New versions replace their predecessors only in this validation view;
     * historical rows remain untouched in SQLite.
     *
     * @param array<int,array<string,mixed>> $newRecords
     * @param array<int,array<string,mixed>> $newRelations
     * @return array{records:array<int,array<string,mixed>>,relations:array<int,array<string,mixed>>}
     */
    private function composeValidationGraph(array $newRecords, array $newRelations): array
    {
        foreach ($newRecords as $index => $record) {
            if (!is_array($record) || !isset($record['record_id']) || !is_string($record['record_id']) || trim($record['record_id']) === '') {
                throw new InvalidArgumentException('records[' . $index . '].record_id must be a non-empty string');
            }
            $logicalId = $record['logical_id'] ?? $record['record_id'];
            if (!is_string($logicalId) || trim($logicalId) === '') {
                throw new InvalidArgumentException('records[' . $index . '].logical_id must be a non-empty string');
            }
        }
        foreach ($newRelations as $index => $relation) {
            if (!is_array($relation) || !isset($relation['relation_id']) || !is_string($relation['relation_id']) || trim($relation['relation_id']) === '') {
                throw new InvalidArgumentException('relations[' . $index . '].relation_id must be a non-empty string');
            }
            $logicalId = $relation['logical_relation_id'] ?? $relation['relation_id'];
            if (!is_string($logicalId) || trim($logicalId) === '') {
                throw new InvalidArgumentException('relations[' . $index . '].logical_relation_id must be a non-empty string');
            }
        }

        $current = $this->latestSnapshot();
        $recordMap = [];
        foreach ($current['records'] as $record) {
            $logicalId = $record['logical_id'] ?? $record['record_id'];
            $recordMap[$record['record_id']] = $record;
            $recordMap[$record['record_id']]['logical_id'] = $logicalId;
        }

        $replacedLogicalIds = [];
        foreach ($newRecords as $record) {
            $logicalId = $record['logical_id'] ?? $record['record_id'];
            $replacedLogicalIds[$logicalId] = true;
        }
        foreach ($recordMap as $recordId => $record) {
            $logicalId = $record['logical_id'] ?? $recordId;
            if (isset($replacedLogicalIds[$logicalId])) {
                unset($recordMap[$recordId]);
            }
        }
        foreach ($newRecords as $record) {
            $recordMap[$record['record_id']] = $record;
        }

        $activeRecordIds = array_fill_keys(array_keys($recordMap), true);
        $relationMap = [];
        foreach ($current['relations'] as $relation) {
            if (!isset($activeRecordIds[$relation['from_record_id']])
                || !isset($activeRecordIds[$relation['to_record_id']])) {
                continue;
            }
            $logicalId = $relation['logical_relation_id'] ?? $relation['relation_id'];
            $relation['logical_relation_id'] = $logicalId;
            $relationMap[$relation['relation_id']] = $relation;
        }

        $replacedRelationIds = [];
        foreach ($newRelations as $relation) {
            $logicalId = $relation['logical_relation_id'] ?? $relation['relation_id'];
            $replacedRelationIds[$logicalId] = true;
        }
        foreach ($relationMap as $relationId => $relation) {
            $logicalId = $relation['logical_relation_id'] ?? $relationId;
            if (isset($replacedRelationIds[$logicalId])) {
                unset($relationMap[$relationId]);
            }
        }
        foreach ($newRelations as $relation) {
            $relationMap[$relation['relation_id']] = $relation;
        }

        return [
            'records' => array_values($recordMap),
            'relations' => array_values($relationMap),
        ];
    }

    /**
     * Upgrade databases created before canonical record/relation envelopes
     * were persisted. Legacy envelopes are reconstructed only when their
     * historical content hashes match exactly; otherwise migration stops.
     */
    private function migrateCanonicalEnvelopeColumns(): void
    {
        $migration = $this->pdo->prepare(
            'SELECT migration_id FROM hk_schema_migrations WHERE migration_id = :migration_id'
        );
        $migration->execute([':migration_id' => 'canonical_envelopes_v1']);
        if ($migration->fetch() !== false) {
            return;
        }
        if ($this->pdo->inTransaction()) {
            throw new RuntimeException('Cannot migrate canonical envelopes inside an external transaction');
        }

        $recordColumnNames = array_column(
            $this->pdo->query('PRAGMA table_info(hk_records)')->fetchAll(),
            'name'
        );
        $relationColumnNames = array_column(
            $this->pdo->query('PRAGMA table_info(hk_relations)')->fetchAll(),
            'name'
        );
        $recordNeedsColumn = !in_array('record_json', $recordColumnNames, true);
        $relationNeedsColumn = !in_array('relation_json', $relationColumnNames, true);

        $this->pdo->beginTransaction();
        try {
            // Existing installations may already have the append-only UPDATE
            // triggers. They are temporarily removed only for this one-time
            // schema enrichment; all rows are hash-checked before migration.
            $this->pdo->exec('DROP TRIGGER IF EXISTS hk_records_no_update');
            $this->pdo->exec('DROP TRIGGER IF EXISTS hk_relations_no_update');
            $this->pdo->exec('DROP TRIGGER IF EXISTS hk_schema_migrations_no_update');

            if ($recordNeedsColumn) {
                $this->pdo->exec('ALTER TABLE hk_records ADD COLUMN record_json TEXT');
            }
            if ($relationNeedsColumn) {
                $this->pdo->exec('ALTER TABLE hk_relations ADD COLUMN relation_json TEXT');
            }

            $recordsMigrated = 0;
            foreach ($this->pdo->query('SELECT * FROM hk_records ORDER BY event_sequence, record_id')->fetchAll() as $row) {
                if (!isset($row['record_json']) || $row['record_json'] === null || $row['record_json'] === '') {
                    $legacyRecord = [
                        'record_id' => $row['record_id'],
                        'entity_type' => $row['entity_type'],
                        'schema_version' => $row['schema_version'],
                        'created_at' => $row['created_at'],
                        'created_by' => $row['created_by'],
                        'payload' => self::decodeJson($row['payload_json']),
                    ];
                    $legacyHash = hash('sha256', self::encodeCanonical($legacyRecord));
                    if (!hash_equals((string) $row['content_hash'], $legacyHash)) {
                        throw new RuntimeException('Cannot migrate record with unverifiable legacy hash: ' . $row['record_id']);
                    }
                    $update = $this->pdo->prepare('UPDATE hk_records SET record_json = :record_json WHERE record_id = :record_id');
                    $update->execute([
                        ':record_json' => self::encodeCanonical($legacyRecord),
                        ':record_id' => $row['record_id'],
                    ]);
                    $recordsMigrated++;
                } else {
                    $existingRecord = self::decodeJson($row['record_json']);
                    $existingHash = hash('sha256', self::encodeCanonical($existingRecord));
                    if (!hash_equals((string) $row['content_hash'], $existingHash)) {
                        throw new RuntimeException('Existing record envelope hash is invalid: ' . $row['record_id']);
                    }
                }
            }

            $relationsMigrated = 0;
            foreach ($this->pdo->query('SELECT * FROM hk_relations ORDER BY event_sequence, relation_id')->fetchAll() as $row) {
                if (!isset($row['relation_json']) || $row['relation_json'] === null || $row['relation_json'] === '') {
                    $legacyRelation = [
                        'relation_id' => $row['relation_id'],
                        'from_record_id' => $row['from_record_id'],
                        'relation_type' => $row['relation_type'],
                        'to_record_id' => $row['to_record_id'],
                        'created_at' => $row['created_at'],
                        'created_by' => $row['created_by'],
                        'evidence_refs' => self::decodeJson($row['evidence_refs_json']),
                    ];
                    $legacyHash = hash('sha256', self::encodeCanonical($legacyRelation));
                    if (!hash_equals((string) $row['content_hash'], $legacyHash)) {
                        throw new RuntimeException('Cannot migrate relation with unverifiable legacy hash: ' . $row['relation_id']);
                    }
                    $update = $this->pdo->prepare('UPDATE hk_relations SET relation_json = :relation_json WHERE relation_id = :relation_id');
                    $update->execute([
                        ':relation_json' => self::encodeCanonical($legacyRelation),
                        ':relation_id' => $row['relation_id'],
                    ]);
                    $relationsMigrated++;
                } else {
                    $existingRelation = self::decodeJson($row['relation_json']);
                    $existingHash = hash('sha256', self::encodeCanonical($existingRelation));
                    if (!hash_equals((string) $row['content_hash'], $existingHash)) {
                        throw new RuntimeException('Existing relation envelope hash is invalid: ' . $row['relation_id']);
                    }
                }
            }

            $insert = $this->pdo->prepare(
                'INSERT INTO hk_schema_migrations (migration_id,applied_at,details_json)
                 VALUES (:migration_id,:applied_at,:details_json)'
            );
            $insert->execute([
                ':migration_id' => 'canonical_envelopes_v1',
                ':applied_at' => gmdate('Y-m-d\\TH:i:s\\Z'),
                ':details_json' => self::encodeCanonical([
                    'records_migrated' => $recordsMigrated,
                    'relations_migrated' => $relationsMigrated,
                    'legacy_hashes_verified' => true,
                ]),
            ]);
            $this->pdo->commit();
        } catch (\\Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }

    /**
     * Seal pre-chain events once during the explicit schema migration.
     * This establishes a verifiable baseline from the data present at
     * migration time; it cannot prove that legacy data was never altered.
     */
    private function initializeEventChainIfNeeded(): void
    {
        $migration = $this->pdo->prepare(
            'SELECT migration_id FROM hk_repository_migrations WHERE migration_id = :migration_id'
        );
        $migration->execute([':migration_id' => 'event_chain_v1']);
        if ($migration->fetch() !== false) {
            return;
        }

        $existingChainRows = (int) $this->pdo->query('SELECT COUNT(*) FROM hk_event_chain')->fetchColumn();
        if ($existingChainRows !== 0) {
            throw new RuntimeException('Event chain exists without its migration marker; automatic resealing is forbidden');
        }
        if ($this->pdo->inTransaction()) {
            throw new RuntimeException('Cannot initialize event chain inside an external transaction');
        }

        $this->pdo->beginTransaction();
        try {
            $previousHash = self::genesisEventHash();
            $events = $this->pdo->query('SELECT * FROM hk_events ORDER BY sequence')->fetchAll();
            foreach ($events as $event) {
                $sequence = (int) $event['sequence'];
                $payloadHash = hash('sha256', self::encodeCanonical($this->eventPayload($sequence)));
                $chainFormat = 'sha256-chain-v1';
                $envelope = $this->eventHashEnvelope(
                    $sequence,
                    $event['event_id'],
                    $event['event_type'],
                    $event['created_at'],
                    $event['created_by'],
                    $event['reason'],
                    (int) $event['record_count'],
                    (int) $event['relation_count'],
                    $event['graph_hash'],
                    $event['validator_status'],
                    $event['warnings_json'],
                    $payloadHash,
                    $previousHash,
                    $chainFormat
                );
                $eventHash = hash('sha256', self::encodeCanonical($envelope));
                $insert = $this->pdo->prepare(
                    'INSERT INTO hk_event_chain
                    (event_sequence,chain_format,previous_event_hash,payload_hash,event_hash)
                    VALUES (:event_sequence,:chain_format,:previous_event_hash,:payload_hash,:event_hash)'
                );
                $insert->execute([
                    ':event_sequence' => $sequence,
                    ':chain_format' => $chainFormat,
                    ':previous_event_hash' => $previousHash,
                    ':payload_hash' => $payloadHash,
                    ':event_hash' => $eventHash,
                ]);
                $previousHash = $eventHash;
            }

            $migrationInsert = $this->pdo->prepare(
                'INSERT INTO hk_repository_migrations
                (migration_id,created_at,event_count,chain_head_hash)
                VALUES (:migration_id,:created_at,:event_count,:chain_head_hash)'
            );
            $migrationInsert->execute([
                ':migration_id' => 'event_chain_v1',
                ':created_at' => gmdate('Y-m-d\\TH:i:s\\Z'),
                ':event_count' => count($events),
                ':chain_head_hash' => $previousHash,
            ]);
            $this->pdo->commit();
        } catch (\\Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }

    /** @return array{records:array<int,mixed>,relations:array<int,mixed>} */
    private function eventPayload(int $sequence): array
    {
        $records = $this->pdo->prepare(
            'SELECT record_json FROM hk_records WHERE event_sequence = :sequence ORDER BY record_id'
        );
        $records->execute([':sequence' => $sequence]);
        $recordValues = [];
        foreach ($records->fetchAll() as $row) {
            $recordValues[] = self::decodeJson($row['record_json']);
        }

        $relations = $this->pdo->prepare(
            'SELECT relation_json FROM hk_relations WHERE event_sequence = :sequence ORDER BY relation_id'
        );
        $relations->execute([':sequence' => $sequence]);
        $relationValues = [];
        foreach ($relations->fetchAll() as $row) {
            $relationValues[] = self::decodeJson($row['relation_json']);
        }

        return ['records' => $recordValues, 'relations' => $relationValues];
    }

    private function latestEventHash(): string
    {
        $hash = $this->pdo->query(
            'SELECT event_hash FROM hk_event_chain ORDER BY event_sequence DESC LIMIT 1'
        )->fetchColumn();
        return is_string($hash) ? $hash : self::genesisEventHash();
    }

    private static function genesisEventHash(): string
    {
        return hash('sha256', 'IThink::HistoricalKnowledgeRepository::event-chain::genesis::v1');
    }

    /**
     * @return array<string,mixed>
     */
    private function eventHashEnvelope(
        int $sequence,
        string $eventId,
        string $eventType,
        string $createdAt,
        string $createdBy,
        string $reason,
        int $recordCount,
        int $relationCount,
        string $graphHash,
        string $validatorStatus,
        string $warningsJson,
        string $payloadHash,
        string $previousEventHash,
        string $chainFormat
    ): array {
        return [
            'sequence' => $sequence,
            'event_id' => $eventId,
            'event_type' => $eventType,
            'created_at' => $createdAt,
            'created_by' => $createdBy,
            'reason' => $reason,
            'record_count' => $recordCount,
            'relation_count' => $relationCount,
            'graph_hash' => $graphHash,
            'validator_status' => $validatorStatus,
            'warnings_json' => $warningsJson,
            'payload_hash' => $payloadHash,
            'previous_event_hash' => $previousEventHash,
            'chain_format' => $chainFormat,
        ];
    }

    /** @return array<string,mixed>|null */
    private function fetchRecordMetadata(string $recordId): ?array
    {
        $statement = $this->pdo->prepare('SELECT record_id,logical_id,entity_type FROM hk_records WHERE record_id = :record_id');
        $statement->execute([':record_id' => $recordId]);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    /** @return array<string,mixed>|null */
    private function fetchRelationMetadata(string $relationId): ?array
    {
        $statement = $this->pdo->prepare('SELECT relation_id,logical_relation_id FROM hk_relations WHERE relation_id = :relation_id');
        $statement->execute([':relation_id' => $relationId]);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    /**
     * Traverse stored outgoing edges. The traversal is bounded by visited
     * record IDs, so malformed cycles cannot cause an infinite loop.
     *
     * @return array<int,array{record_id:string,path:array<int,string>}>
     */
    private function findDependentsInternal(string $sourceRecordId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT r.from_record_id,r.to_record_id FROM hk_relations r
             WHERE NOT EXISTS (
                 SELECT 1 FROM hk_relations newer
                 WHERE newer.logical_relation_id = r.logical_relation_id
                   AND newer.event_sequence > r.event_sequence
             )
             ORDER BY r.event_sequence, r.relation_id'
        );
        $statement->execute();
        $adjacency = [];
        foreach ($statement->fetchAll() as $edge) {
            $adjacency[$edge['from_record_id']][] = $edge['to_record_id'];
        }

        $queue = [[$sourceRecordId, [$sourceRecordId]]];
        $queueIndex = 0;
        $visited = [$sourceRecordId => true];
        $result = [];
        while ($queueIndex < count($queue)) {
            [$current, $path] = $queue[$queueIndex++];
            foreach ($adjacency[$current] ?? [] as $next) {
                if (isset($visited[$next])) {
                    continue;
                }
                $visited[$next] = true;
                $nextPath = array_merge($path, [$next]);
                $result[] = ['record_id' => $next, 'path' => $nextPath];
                $queue[] = [$next, $nextPath];
            }
        }
        return $result;
    }

    private static function newId(string $prefix): string
    {
        return $prefix . '-' . bin2hex(random_bytes(16));
    }

    /**
     * Deterministic JSON: associative keys are sorted recursively; list order
     * is preserved. Only arrays and scalar JSON values are accepted. PHP's
     * empty array is encoded as [] and is never silently cast to an object.
     */
    private static function encodeCanonical(mixed $value): string
    {
        $normalized = self::normalizeCanonical($value);
        return json_encode(
            $normalized,
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION
        );
    }

    private static function normalizeCanonical(mixed $value): mixed
    {
        if (is_object($value) || is_resource($value)) {
            throw new InvalidArgumentException('Canonical JSON accepts arrays and scalar values only');
        }
        if (!is_array($value)) {
            return $value;
        }
        if (self::isList($value)) {
            $normalized = [];
            foreach ($value as $child) {
                $normalized[] = self::normalizeCanonical($child);
            }
            return $normalized;
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $child) {
            $value[$key] = self::normalizeCanonical($child);
        }
        return $value;
    }

    /** PHP 8.0-compatible list detection. */
    private static function isList(array $value): bool
    {
        $expected = 0;
        foreach ($value as $key => $_) {
            if ($key !== $expected) {
                return false;
            }
            $expected++;
        }
        return true;
    }

    private static function decodeJson(string $json): mixed
    {
        return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    }
}
