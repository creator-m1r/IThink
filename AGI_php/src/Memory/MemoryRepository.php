<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use PDO;
use RuntimeException;
use InvalidArgumentException;

/**
 * SQL-backed memory operations. Knowledge payloads are persisted as versioned
 * rows; PHP contains only operations and invariants, not the knowledge itself.
 */
final class MemoryRepository
{
    private PDO $pdo;
    /** @var list<array{kind:string,name?:string}> */
    private array $transactionScopes = [];
    private int $savepointSequence = 0;

    public function __construct(PDO $pdo)
    {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('MemoryRepository requires SQLite PDO');
        }
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
        $this->pdo = $pdo;
    }

    /**
     * Execute multiple Memory Core writes as one atomic SQLite transaction.
     *
     * Every repository mutator invoked through the supplied context opens a
     * SAVEPOINT and releases only that savepoint. Only this method commits the
     * outer transaction. Throwing from the callback rolls back the complete unit.
     *
     * The callback is a local persistence boundary: it must not perform network,
     * adapter, filesystem, process, or other external side effects. SQLite cannot
     * roll those effects back.
     */
    public function transaction(callable $operation): mixed
    {
        if ($this->transactionScopes !== []) {
            throw new RuntimeException('MEMORY_TRANSACTION_NESTED_ROOT_FORBIDDEN');
        }
        $this->begin();
        $context = new MemoryTransactionContext($this);
        try {
            $result = $operation($context);
            if (count($this->transactionScopes) !== 1
                || ($this->transactionScopes[0]['kind'] ?? null) !== 'transaction') {
                throw new RuntimeException('MEMORY_TRANSACTION_SCOPE_LEAKED');
            }
            $this->commitScope();
            return $result;
        } catch (\Throwable $error) {
            // The root owner must abort every nested SAVEPOINT at once.
            // Never roll back only the top scope and accidentally leave the
            // outer transaction active after an exception.
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            $this->transactionScopes = [];
            throw $error;
        }
    }

    /** @param array<string,mixed> $record */
    public function storeRecord(array $record): array
    {
        foreach (['record_id', 'namespace', 'record_type', 'logical_key', 'title', 'content'] as $field) {
            if (!array_key_exists($field, $record)) {
                throw new InvalidArgumentException('Missing memory record field: ' . $field);
            }
        }
        foreach (['record_id', 'namespace', 'record_type', 'logical_key', 'title'] as $field) {
            if (!is_string($record[$field]) || trim($record[$field]) === '') {
                throw new InvalidArgumentException('Memory record field must be non-empty text: ' . $field);
            }
        }
        if (!is_array($record['content'])) {
            throw new InvalidArgumentException('Memory record content must be an array');
        }

        $now = $record['created_at'] ?? gmdate('Y-m-d\TH:i:s\Z');
        $actor = $record['created_by'] ?? 'system';
        $status = $record['status'] ?? 'candidate';
        $reason = $record['change_reason'] ?? 'initial_record';
        $contentJson = self::encodeCanonical($record['content']);
        $contentHash = hash('sha256', $contentJson);
        $this->begin();
        try {
            $namespaceId = $this->ensureNamespace($record['namespace'], (string) ($record['namespace_description'] ?? ''), $now);
            $existing = $this->pdo->prepare('SELECT record_id,current_version FROM memory_records WHERE record_id=:id');
            $existing->execute([':id' => $record['record_id']]);
            $current = $existing->fetch();
            if ($current) {
                throw new InvalidArgumentException('Memory record_id already exists: ' . $record['record_id']);
            }
            $insert = $this->pdo->prepare(
                'INSERT INTO memory_records (record_id,namespace_id,record_type,logical_key,title,current_version,lifecycle_status,created_at,created_by)
                 VALUES (:id,:namespace,:type,:key,:title,1,:status,:created,:actor)'
            );
            $insert->execute([
                ':id' => $record['record_id'], ':namespace' => $namespaceId,
                ':type' => $record['record_type'], ':key' => $record['logical_key'],
                ':title' => $record['title'], ':status' => $status,
                ':created' => $now, ':actor' => $actor,
            ]);
            $this->insertVersion((string) $record['record_id'], 1, $contentJson, $contentHash, (string) $status, (string) $now, (string) $actor, (string) $reason);
            $this->insertTypedProjection((string) $record['record_id'], (string) $record['record_type'], $record['content']);
            $this->event('MEMORY_RECORD_CREATED', 'memory_record', (string) $record['record_id'], (string) $now, (string) $actor, (string) $reason, [
                'record_type' => $record['record_type'], 'content_hash' => $contentHash,
            ]);
            $this->commitScope();
        } catch (\Throwable $error) {
            if ($this->transactionScopes !== []) {
                $this->rollbackScope();
            }
            throw $error;
        }
        return $this->getRecord((string) $record['record_id']) ?? throw new RuntimeException('Stored memory record cannot be read back');
    }

    /** Append a new version; previous versions are immutable. */
    public function reviseRecord(string $recordId, array $content, string $reason, string $actor = 'system', ?string $status = null): array
    {
        if (trim($recordId) === '' || trim($reason) === '') {
            throw new InvalidArgumentException('recordId and revision reason are required');
        }
        $json = self::encodeCanonical($content);
        $hash = hash('sha256', $json);
        $now = gmdate('Y-m-d\TH:i:s\Z');
        $this->begin();
        try {
            $query = $this->pdo->prepare('SELECT current_version,lifecycle_status,record_type FROM memory_records WHERE record_id=:id');
            $query->execute([':id' => $recordId]);
            $row = $query->fetch();
            if (!$row) {
                throw new InvalidArgumentException('Unknown memory record: ' . $recordId);
            }
            $version = (int) $row['current_version'] + 1;
            $newStatus = $status ?? (string) $row['lifecycle_status'];
            $this->insertVersion($recordId, $version, $json, $hash, $newStatus, $now, $actor, $reason);
            $update = $this->pdo->prepare('UPDATE memory_records SET current_version=:version,lifecycle_status=:status WHERE record_id=:id');
            $update->execute([':version' => $version, ':status' => $newStatus, ':id' => $recordId]);
            $this->updateTypedProjection($recordId, (string) $row['record_type'], $content);
            $this->event('MEMORY_RECORD_REVISED', 'memory_record', $recordId, $now, $actor, $reason, [
                'version' => $version, 'content_hash' => $hash,
            ]);
            $this->commitScope();
        } catch (\Throwable $error) {
            if ($this->transactionScopes !== []) {
                $this->rollbackScope();
            }
            throw $error;
        }
        return $this->getRecord($recordId) ?? throw new RuntimeException('Revised memory record cannot be read back');
    }

    /**
     * Atomically append a revision only when the current version equals the
     * caller's observed version. Used for compare-and-swap coordination state.
     *
     * @return array{status:string,record?:array<string,mixed>,observed_version?:int}
     */
    public function compareAndSwapRecord(
        string $recordId,
        int $expectedCurrentVersion,
        array $content,
        string $reason,
        string $actor = 'system',
        ?string $status = null,
        ?string $occurredAt = null
    ): array {
        if (trim($recordId) === '' || $expectedCurrentVersion < 1
            || trim($reason) === '' || trim($actor) === '') {
            throw new InvalidArgumentException('MEMORY_CAS_INPUT_INVALID');
        }
        $now = $occurredAt ?? gmdate('Y-m-d\TH:i:s\Z');
        $json = self::encodeCanonical($content);
        $hash = hash('sha256', $json);

        $this->begin();
        try {
            $query = $this->pdo->prepare(
                'SELECT current_version,lifecycle_status,record_type FROM memory_records WHERE record_id=:id'
            );
            $query->execute([':id' => $recordId]);
            $row = $query->fetch();
            if (!$row) {
                $this->rollbackScope();
                return ['status' => 'CAS_RECORD_NOT_FOUND'];
            }
            $currentVersion = (int) $row['current_version'];
            if ($currentVersion !== $expectedCurrentVersion) {
                $this->rollbackScope();
                return [
                    'status' => 'CAS_VERSION_CONFLICT',
                    'observed_version' => $currentVersion,
                ];
            }

            $nextVersion = $currentVersion + 1;
            $newStatus = $status ?? (string) $row['lifecycle_status'];
            $this->insertVersion(
                $recordId, $nextVersion, $json, $hash, $newStatus,
                $now, $actor, $reason
            );
            $update = $this->pdo->prepare(
                'UPDATE memory_records
                 SET current_version=:next,lifecycle_status=:status
                 WHERE record_id=:id AND current_version=:expected'
            );
            $update->execute([
                ':next' => $nextVersion,
                ':status' => $newStatus,
                ':id' => $recordId,
                ':expected' => $expectedCurrentVersion,
            ]);
            if ($update->rowCount() !== 1) {
                throw new RuntimeException('MEMORY_CAS_CONDITIONAL_UPDATE_FAILED');
            }
            $this->updateTypedProjection($recordId, (string) $row['record_type'], $content);
            $this->event('MEMORY_RECORD_CAS_REVISED', 'memory_record', $recordId, $now, $actor, $reason, [
                'expected_version' => $expectedCurrentVersion,
                'new_version' => $nextVersion,
                'content_hash' => $hash,
            ]);
            $this->commitScope();
        } catch (\Throwable $error) {
            if ($this->transactionScopes !== []) $this->rollbackScope();
            throw $error;
        }

        return [
            'status' => 'CAS_UPDATED',
            'record' => $this->getRecord($recordId, $nextVersion),
            'observed_version' => $nextVersion,
        ];
    }

    public function getRecord(string $recordId, ?int $version = null): ?array
    {
        if ($version === null) {
            $sql = 'SELECT r.*,n.namespace_key,v.version_no,v.content_json,v.content_hash,v.created_at AS version_created_at,v.created_by AS version_created_by,v.change_reason
                    FROM memory_records r JOIN memory_namespaces n ON n.namespace_id=r.namespace_id
                    JOIN memory_record_versions v ON v.record_id=r.record_id AND v.version_no=r.current_version
                    WHERE r.record_id=:id';
        } else {
            $sql = 'SELECT r.*,n.namespace_key,v.version_no,v.content_json,v.content_hash,v.created_at AS version_created_at,v.created_by AS version_created_by,v.change_reason
                    FROM memory_records r JOIN memory_namespaces n ON n.namespace_id=r.namespace_id
                    JOIN memory_record_versions v ON v.record_id=r.record_id AND v.version_no=:version
                    WHERE r.record_id=:id';
        }
        $stmt = $this->pdo->prepare($sql);
        $params = [':id' => $recordId];
        if ($version !== null) {
            $params[':version'] = $version;
        }
        $stmt->execute($params);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['content'] = json_decode($row['content_json'], true, 512, JSON_THROW_ON_ERROR);
        unset($row['content_json']);
        return $row;
    }

    /**
     * Enumerate immutable historical revisions of one record type.
     *
     * This is a bounded, read-only projection over existing Memory Core tables.
     * It intentionally returns metadata only; callers must load each exact
     * revision with getRecord(record_id, version_no) and verify its content hash.
     *
     * @return list<array{record_id:string,record_type:string,namespace_key:string,version_no:int,current_version:int,content_hash:string}>
     */
    public function listRecordVersionsByType(string $recordType, string $namespace, int $limit): array
    {
        if (trim($recordType) === '' || trim($namespace) === '') {
            throw new InvalidArgumentException('MEMORY_VERSION_ENUMERATION_FILTER_INVALID');
        }
        if ($limit < 1 || $limit > 10000) {
            throw new InvalidArgumentException('MEMORY_VERSION_ENUMERATION_LIMIT_INVALID');
        }

        $stmt = $this->pdo->prepare(
            'SELECT r.record_id,r.record_type,n.namespace_key,v.version_no,r.current_version,v.content_hash
             FROM memory_records r
             INNER JOIN memory_namespaces n ON n.namespace_id=r.namespace_id
             INNER JOIN memory_record_versions v ON v.record_id=r.record_id
             WHERE r.record_type=:type AND n.namespace_key=:namespace
             ORDER BY r.record_id ASC,v.version_no ASC
             LIMIT :limit'
        );
        $stmt->bindValue(':type', $recordType, PDO::PARAM_STR);
        $stmt->bindValue(':namespace', $namespace, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['version_no'] = (int) $row['version_no'];
            $row['current_version'] = (int) $row['current_version'];
            if (!is_string($row['content_hash']) || preg_match('/\\A[a-f0-9]{64}\\z/', $row['content_hash']) !== 1) {
                throw new RuntimeException('MEMORY_VERSION_ENUMERATION_HASH_METADATA_INVALID');
            }
        }
        unset($row);
        return $rows;
    }

    /**
     * Export immutable Memory Core versions as an explicit dependency receipt.
     * The checkpoint revision is coordinator-asserted; there is no distributed
     * transaction clock shared with Working State.
     *
     * @return array<string,mixed>
     */
    public function exportDependencyInventoryReceipt(int $sourceRevisionNo, int $limit = 10000): array
    {
        if ($sourceRevisionNo < 1) throw new InvalidArgumentException('MEMORY_DEPENDENCY_EXPORT_SOURCE_REVISION_INVALID');
        if ($limit < 1 || $limit > 10000) throw new InvalidArgumentException('MEMORY_DEPENDENCY_EXPORT_LIMIT_INVALID');
        $ownsTransaction = !$this->pdo->inTransaction();
        if ($ownsTransaction) $this->pdo->beginTransaction();
        try {
            $totalRows = (int) $this->pdo->query('SELECT COUNT(*) FROM memory_record_versions')->fetchColumn();
            $stmt = $this->pdo->prepare(
                'SELECT r.record_id,r.record_type,r.current_version,v.version_no,v.content_json,v.content_hash
                 FROM memory_records r INNER JOIN memory_record_versions v ON v.record_id=r.record_id
                 ORDER BY r.record_id ASC,v.version_no ASC LIMIT :limit'
            );
            $stmt->bindValue(':limit', $limit + 1, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll();
            $truncated = count($rows) > $limit;
            if ($truncated) array_pop($rows);

            $nodes = [];
            $edges = [];
            $unresolved = [];
            $manifestRows = [];
            foreach ($rows as $row) {
                $recordId = (string) $row['record_id'];
                $versionNo = (int) $row['version_no'];
                $expectedNodeId = 'memory-record:' . $recordId . '@' . $versionNo;
                $contentJson = (string) $row['content_json'];
                $content = json_decode($contentJson, true, 512, JSON_THROW_ON_ERROR);
                if (!is_array($content) || !hash_equals((string) $row['content_hash'], hash('sha256', $contentJson))) {
                    $unresolved[] = ['code' => 'MEMORY_VERSION_CONTENT_HASH_MISMATCH', 'record_id' => $recordId, 'version_no' => $versionNo];
                    continue;
                }
                $metadata = $content['dependency_metadata'] ?? null;
                if (!is_array($metadata)) {
                    $unresolved[] = ['code' => 'MEMORY_VERSION_DEPENDENCY_METADATA_MISSING', 'record_id' => $recordId, 'version_no' => $versionNo];
                    $manifestRows[] = ['record_id' => $recordId, 'version_no' => $versionNo, 'content_hash' => $row['content_hash'], 'metadata_present' => false];
                    continue;
                }
                $payload = $content;
                unset($payload['dependency_metadata']);
                $payloadHash = hash('sha256', self::encodeCanonical($payload));
                $valid = ($metadata['node_id'] ?? null) === $expectedNodeId
                    && is_string($metadata['kind'] ?? null) && trim($metadata['kind']) !== ''
                    && is_int($metadata['created_revision_no'] ?? null) && $metadata['created_revision_no'] >= 1 && $metadata['created_revision_no'] <= $sourceRevisionNo
                    && is_int($metadata['created_state_version'] ?? null) && $metadata['created_state_version'] >= 0
                    && is_int($metadata['created_cycle'] ?? null) && $metadata['created_cycle'] >= 0
                    && is_string($metadata['content_sha256'] ?? null)
                    && preg_match('/^[a-f0-9]{64}$/D', $metadata['content_sha256']) === 1
                    && hash_equals($metadata['content_sha256'], $payloadHash);
                if (!$valid) {
                    $unresolved[] = ['code' => 'MEMORY_VERSION_DEPENDENCY_METADATA_INVALID', 'record_id' => $recordId, 'version_no' => $versionNo];
                    $manifestRows[] = ['record_id' => $recordId, 'version_no' => $versionNo, 'content_hash' => $row['content_hash'], 'metadata_present' => true, 'metadata_valid' => false];
                    continue;
                }
                $nodes[] = [
                    'id' => $expectedNodeId,
                    'kind' => $metadata['kind'],
                    'created_revision_no' => $metadata['created_revision_no'],
                    'created_state_version' => $metadata['created_state_version'],
                    'created_cycle' => $metadata['created_cycle'],
                    'content_sha256' => $metadata['content_sha256'],
                ];
                $references = $metadata['dependency_refs'] ?? null;
                if (!is_array($references) || !array_is_list($references)) {
                    $unresolved[] = ['code' => 'MEMORY_VERSION_DEPENDENCY_REFS_INVALID', 'record_id' => $recordId, 'version_no' => $versionNo];
                } else {
                    foreach ($references as $index => $reference) {
                        if (!is_array($reference)
                            || !is_string($reference['target_id'] ?? null) || trim($reference['target_id']) === ''
                            || !is_string($reference['relation'] ?? null) || trim($reference['relation']) === ''
                            || !is_string($reference['evidence_ref'] ?? null) || trim($reference['evidence_ref']) === '') {
                            $unresolved[] = ['code' => 'MEMORY_VERSION_DEPENDENCY_REF_INVALID', 'record_id' => $recordId, 'version_no' => $versionNo, 'reference_index' => $index];
                            continue;
                        }
                        $edges[] = [
                            'source_id' => $reference['target_id'],
                            'dependent_id' => $expectedNodeId,
                            'relation' => $reference['relation'],
                            'evidence_ref' => $reference['evidence_ref'],
                        ];
                    }
                }
                $manifestRows[] = [
                    'record_id' => $recordId,
                    'version_no' => $versionNo,
                    'record_type' => (string) $row['record_type'],
                    'current_version' => (int) $row['current_version'],
                    'content_hash' => (string) $row['content_hash'],
                    'metadata_present' => true,
                    'metadata_valid' => true,
                ];
            }
            $enumerationComplete = !$truncated && count($rows) === $totalRows;
            $digest = hash('sha256', self::encodeCanonical([
                'domain' => 'long_term_memory',
                'source_revision_no' => $sourceRevisionNo,
                'total_version_count' => $totalRows,
                'rows' => $manifestRows,
                'nodes' => $nodes,
                'edges' => $edges,
                'unresolved' => $unresolved,
            ]));
            $receipt = [
                'domain' => 'long_term_memory',
                'snapshot_id' => 'memory-core-read:' . $digest,
                'source_revision_no' => $sourceRevisionNo,
                'coverage_complete' => $enumerationComplete && $unresolved === [],
                'enumeration_complete' => $enumerationComplete,
                'evidence_ref' => 'memory-core-manifest-sha256:' . $digest,
                'enumerated_node_count' => count($nodes),
                'enumerated_edge_count' => count($edges),
                'enumerated_record_version_count' => count($rows),
                'total_record_version_count' => $totalRows,
                'nodes' => $nodes,
                'edges' => $edges,
                'unresolved_records' => $unresolved,
                'snapshot_consistency' => 'single_sqlite_read_transaction',
                'checkpoint_revision_binding' => 'coordinator_asserted_not_cross_store_atomic',
                'receipt_sha256' => $digest,
                'mutation_performed' => false,
            ];
            if ($ownsTransaction) $this->pdo->commit();
            return $receipt;
        } catch (\Throwable $error) {
            if ($ownsTransaction && $this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $error;
        }
    }

    /** @return list<array<string,mixed>> */
    public function search(string $query, ?string $recordType = null, int $limit = 50): array
    {
        $limit = max(1, min(500, $limit));
        $sql = 'SELECT r.record_id,r.record_type,r.logical_key,r.title,r.lifecycle_status,r.current_version,n.namespace_key
                FROM memory_records r JOIN memory_namespaces n ON n.namespace_id=r.namespace_id
                JOIN memory_record_versions v ON v.record_id=r.record_id AND v.version_no=r.current_version
                WHERE (r.title LIKE :query OR v.content_json LIKE :query)';
        $params = [':query' => '%' . $query . '%'];
        if ($recordType !== null) {
            $sql .= ' AND r.record_type=:type';
            $params[':type'] = $recordType;
        }
        $sql .= ' ORDER BY r.title,r.record_id LIMIT ' . $limit;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function addSource(array $source): void
    {
        foreach (['source_id', 'source_type', 'title'] as $field) {
            if (!is_string($source[$field] ?? null) || trim($source[$field]) === '') {
                throw new InvalidArgumentException('Source field required: ' . $field);
            }
        }
        $now = $source['retrieved_at'] ?? gmdate('Y-m-d\TH:i:s\Z');
        $stmt = $this->pdo->prepare(
            'INSERT INTO memory_sources (source_id,source_type,title,locator,publisher,published_at,retrieved_at,content_hash,metadata_json)
             VALUES (:id,:type,:title,:locator,:publisher,:published,:retrieved,:hash,:metadata)'
        );
        $stmt->execute([
            ':id' => $source['source_id'], ':type' => $source['source_type'], ':title' => $source['title'],
            ':locator' => $source['locator'] ?? '', ':publisher' => $source['publisher'] ?? '',
            ':published' => $source['published_at'] ?? null, ':retrieved' => $now,
            ':hash' => $source['content_hash'] ?? null,
            ':metadata' => self::encodeCanonical($source['metadata'] ?? []),
        ]);
        $this->event('MEMORY_SOURCE_ADDED', 'memory_source', (string) $source['source_id'], (string) $now, (string) ($source['created_by'] ?? 'system'), 'source_registration', $source);
    }

    public function relate(string $relationId, string $fromRecordId, string $relationType, string $toRecordId, array $context = [], array $evidence = [], string $actor = 'system'): void
    {
        $now = gmdate('Y-m-d\TH:i:s\Z');
        $stmt = $this->pdo->prepare(
            'INSERT INTO memory_relations (relation_id,from_record_id,relation_type,to_record_id,context_json,evidence_json,created_at,created_by)
             VALUES (:id,:from,:type,:to,:context,:evidence,:created,:actor)'
        );
        $stmt->execute([
            ':id' => $relationId, ':from' => $fromRecordId, ':type' => $relationType, ':to' => $toRecordId,
            ':context' => self::encodeCanonical($context), ':evidence' => self::encodeCanonical($evidence),
            ':created' => $now, ':actor' => $actor,
        ]);
        $this->event('MEMORY_RELATION_ADDED', 'memory_relation', $relationId, $now, $actor, 'relation_registration', [
            'from' => $fromRecordId, 'type' => $relationType, 'to' => $toRecordId,
        ]);
    }

    /**
     * Atomically persist a candidate Derived Insight Dossier and its exact input projections.
     *
     * This is intentionally narrower than relate(): only Memory Core input records
     * with immutable, hash-verified revisions can be attached. The dossier payload
     * remains the authoritative explanatory graph; relations are revision-scoped projections.
     *
     * @param array<string,mixed> $record
     * @param list<array<string,mixed>> $relations
     * @return array<string,mixed>
     */
    /** Atomically persist a candidate DID, its provenance manifest and local input projections. */
    public function storeDossierWithProvenanceManifest(array $record, array $localInputRelations, array $manifestRecord, array $manifestRelation): array
    {
        return $this->storeRecordWithRelations($record, $localInputRelations, [
            'record' => $manifestRecord,
            'relation' => $manifestRelation,
        ]);
    }

    public function storeRecordWithRelations(array $record, array $relations, ?array $provenanceManifest = null): array
    {
        foreach (['record_id', 'namespace', 'record_type', 'logical_key', 'title', 'content'] as $field) {
            if (!array_key_exists($field, $record)) {
                throw new InvalidArgumentException('Missing memory record field: ' . $field);
            }
        }
        foreach (['record_id', 'namespace', 'record_type', 'logical_key', 'title'] as $field) {
            if (!is_string($record[$field]) || trim($record[$field]) === '') {
                throw new InvalidArgumentException('Memory record field must be non-empty text: ' . $field);
            }
        }
        if ($record['record_type'] !== 'derived_insight_dossier') {
            throw new InvalidArgumentException('MEMORY_ATOMIC_RELATIONS_RECORD_TYPE_NOT_ALLOWED');
        }
        if (!is_array($record['content'])) {
            throw new InvalidArgumentException('Memory record content must be an array');
        }
        if (isset($record['content']['lifecycle_status']) && $record['content']['lifecycle_status'] !== 'CANDIDATE') {
            throw new InvalidArgumentException('DID_CONTENT_LIFECYCLE_MUST_REMAIN_CANDIDATE');
        }
        $status = $record['status'] ?? 'candidate';
        if ($status !== 'candidate') {
            throw new InvalidArgumentException('DID_LIFECYCLE_MUST_REMAIN_CANDIDATE');
        }
        $expectedCurrentVersion = $record['expected_current_version'] ?? null;
        if ($expectedCurrentVersion !== null
            && (!is_int($expectedCurrentVersion) || $expectedCurrentVersion < 0)) {
            throw new InvalidArgumentException('DID_EXPECTED_CURRENT_VERSION_INVALID');
        }
        if (!array_is_list($relations)) {
            throw new InvalidArgumentException('DID_RELATIONS_MUST_BE_A_LIST');
        }

        $preparedManifest = null;
        if ($provenanceManifest !== null) {
            if (count($provenanceManifest) !== 2
                || !array_key_exists('record', $provenanceManifest)
                || !array_key_exists('relation', $provenanceManifest)
                || !is_array($provenanceManifest['record']) || !is_array($provenanceManifest['relation'])) {
                throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_SCHEMA_INVALID');
            }
            $manifestRecord = $provenanceManifest['record'];
            $manifestRelation = $provenanceManifest['relation'];
            foreach (['record_id','namespace','record_type','logical_key','title','content'] as $field) {
                if (!array_key_exists($field, $manifestRecord)) throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_FIELD_MISSING:' . $field);
            }
            foreach (['record_id','namespace','record_type','logical_key','title'] as $field) {
                if (!is_string($manifestRecord[$field]) || trim($manifestRecord[$field]) === '') throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_FIELD_INVALID:' . $field);
            }
            if ($manifestRecord['record_type'] !== 'derived_insight_provenance_manifest'
                || $manifestRecord['namespace'] !== $record['namespace']
                || !is_array($manifestRecord['content'])
                || ($manifestRecord['status'] ?? 'candidate') !== 'candidate') {
                throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_SCHEMA_INVALID');
            }
            $manifestExpected = $manifestRecord['expected_current_version'] ?? null;
            if ($manifestExpected !== null && (!is_int($manifestExpected) || $manifestExpected < 0)) {
                throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_REVISION_CONFLICT');
            }
            if (!is_string($manifestRelation['relation_id'] ?? null) || trim($manifestRelation['relation_id']) === ''
                || !is_array($manifestRelation['evidence'] ?? [])
                || count($manifestRelation) !== 2
                || !array_key_exists('evidence', $manifestRelation)
                || $manifestRecord['record_id'] === $record['record_id']) {
                throw new InvalidArgumentException('DID_PROVENANCE_RELATION_CONFLICT');
            }
            $manifestContent = $manifestRecord['content'];
            $didHash = hash('sha256', self::encodeCanonical($record['content']));
            $manifestFields = [
                'manifest_schema_version','manifest_id','manifest_revision','dossier_ref','dossier_content_hash',
                'batch_ref','batch_snapshot_sha256','binding_receipt','binding_receipt_sha256',
                'consistency_model','inputs','optional_unresolved_request_ids','optional_unused_request_ids',
                'created_by','change_reason',
            ];
            if (count($manifestContent) !== count($manifestFields)) {
                throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_SCHEMA_INVALID');
            }
            foreach ($manifestFields as $field) {
                if (!array_key_exists($field, $manifestContent)) throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_SCHEMA_INVALID');
            }
            if (($manifestContent['manifest_schema_version'] ?? null) !== '1.0.0'
                || ($manifestContent['manifest_id'] ?? null) !== $manifestRecord['record_id']
                || !is_int($manifestContent['manifest_revision'] ?? null) || $manifestContent['manifest_revision'] < 1
                || !is_array($manifestContent['dossier_ref'] ?? null)
                || count($manifestContent['dossier_ref']) !== 4
                || !is_array($manifestContent['binding_receipt'] ?? null)
                || !is_array($manifestContent['optional_unresolved_request_ids'] ?? null)
                || !array_is_list($manifestContent['optional_unresolved_request_ids'])
                || !is_array($manifestContent['optional_unused_request_ids'] ?? null)
                || !array_is_list($manifestContent['optional_unused_request_ids'])
                || ($manifestContent['optional_unresolved_request_ids'] ?? null) !== ($manifestContent['binding_receipt']['optional_unresolved_request_ids'] ?? null)
                || ($manifestContent['optional_unused_request_ids'] ?? null) !== ($manifestContent['binding_receipt']['optional_unused_request_ids'] ?? null)
                || ($manifestContent['manifest_schema_version'] ?? null) !== '1.0.0'
                || ($manifestContent['dossier_content_hash'] ?? null) !== $didHash
                || !is_array($manifestContent['dossier_ref'] ?? null)
                || !is_array($manifestContent['binding_receipt'] ?? null)
                || !is_string($manifestContent['binding_receipt_sha256'] ?? null)
                || !preg_match('/\A[a-f0-9]{64}\z/', $manifestContent['binding_receipt_sha256'])
                || !is_string($manifestContent['batch_snapshot_sha256'] ?? null)
                || !preg_match('/\A[a-f0-9]{64}\z/', $manifestContent['batch_snapshot_sha256'])
                || ($manifestContent['consistency_model'] ?? null) !== 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER') {
                throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_SCHEMA_INVALID');
            }
            $receipt = $manifestContent['binding_receipt'];
            $receiptFields = [
                'policy_version','batch_ref','batch_snapshot_sha256','consistency_model','dossier_ref',
                'bindings','required_request_count','bound_input_count','optional_unresolved_request_ids',
                'optional_unused_request_ids','diagnostics','status','service_id','receipt_sha256',
                'scientific_validation','canonical_promotion','persistence','execution_authorization',
            ];
            if (count($receipt) !== count($receiptFields)) throw new InvalidArgumentException('DID_PROVENANCE_RECEIPT_INVALID');
            foreach ($receiptFields as $field) if (!array_key_exists($field, $receipt)) throw new InvalidArgumentException('DID_PROVENANCE_RECEIPT_INVALID');
            if (($receipt['status'] ?? null) !== 'EVIDENCE_SNAPSHOT_ACCEPTED'
                || ($receipt['service_id'] ?? null) !== 'AL-AR04-272-73'
                || ($receipt['policy_version'] ?? null) !== '1.0.0'
                || ($receipt['scientific_validation'] ?? null) !== 'NOT_PERFORMED'
                || ($receipt['canonical_promotion'] ?? null) !== 'NOT_PROMOTED'
                || ($receipt['persistence'] ?? null) !== 'NOT_ATTEMPTED'
                || ($receipt['execution_authorization'] ?? null) !== 'NOT_AUTHORIZED'
                || ($receipt['consistency_model'] ?? null) !== 'PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER'
                || !is_array($receipt['batch_ref'] ?? null) || count($receipt['batch_ref']) !== 3
                || !isset($receipt['batch_ref']['batch_id'], $receipt['batch_ref']['batch_revision'], $receipt['batch_ref']['snapshot_id'])
                || !is_array($receipt['dossier_ref'] ?? null) || count($receipt['dossier_ref']) !== 5
                || !is_array($receipt['optional_unresolved_request_ids'] ?? null) || !array_is_list($receipt['optional_unresolved_request_ids'])
                || !is_array($receipt['optional_unused_request_ids'] ?? null) || !array_is_list($receipt['optional_unused_request_ids'])
                || ($receipt['diagnostics'] ?? null) !== []) {
                throw new InvalidArgumentException('DID_PROVENANCE_RECEIPT_INVALID');
            }
            if (!is_array($receipt['bindings'] ?? null) || !array_is_list($receipt['bindings'])
                || !is_array($receipt['batch_ref'] ?? null) || count($receipt['batch_ref']) !== 3) {
                throw new InvalidArgumentException('DID_PROVENANCE_RECEIPT_INVALID');
            }
            $seenRequestIds = $seenObjectKeys = $seenNodeIds = $seenInputIds = [];
            foreach ($receipt['bindings'] as $binding) {
                if (!is_array($binding) || count($binding) !== 8
                    || !isset($binding['request_id'], $binding['object_key'], $binding['object_ref'], $binding['node_id'], $binding['epistemic_type'], $binding['role'], $binding['content_hash'])
                    || !array_key_exists('input_id', $binding)
                    || (!is_null($binding['input_id']) && (!is_string($binding['input_id']) || trim($binding['input_id']) === ''))
                    || !is_array($binding['object_ref']) || count($binding['object_ref']) !== 4
                    || !is_string($binding['object_ref']['owner_id'] ?? null) || trim($binding['object_ref']['owner_id']) === ''
                    || !is_string($binding['object_ref']['object_type'] ?? null) || trim($binding['object_ref']['object_type']) === ''
                    || !is_string($binding['object_ref']['stable_id'] ?? null) || trim($binding['object_ref']['stable_id']) === ''
                    || !is_int($binding['object_ref']['revision_id'] ?? null) || $binding['object_ref']['revision_id'] < 1
                    || !is_string($binding['request_id']) || trim($binding['request_id']) === ''
                    || !is_string($binding['node_id']) || trim($binding['node_id']) === ''
                    || !is_string($binding['epistemic_type']) || trim($binding['epistemic_type']) === ''
                    || !is_string($binding['role']) || trim($binding['role']) === ''
                    || !is_string($binding['content_hash'] ?? null)
                    || !preg_match('/\\A[a-f0-9]{64}\\z/', $binding['content_hash'])
                    || $binding['object_key'] !== hash('sha256', self::encodeCanonical($binding['object_ref']))
                    || isset($seenRequestIds[$binding['request_id']])
                    || isset($seenObjectKeys[$binding['object_key']])
                    || isset($seenNodeIds[$binding['node_id']])
                    || (is_string($binding['input_id']) && isset($seenInputIds[$binding['input_id']]))) {
                    throw new InvalidArgumentException('DID_PROVENANCE_INPUT_SET_MISMATCH');
                }
                $seenRequestIds[$binding['request_id']] = true;
                $seenObjectKeys[$binding['object_key']] = true;
                $seenNodeIds[$binding['node_id']] = true;
                if (is_string($binding['input_id'])) $seenInputIds[$binding['input_id']] = true;
            }
            if (!is_array($manifestContent['inputs'] ?? null) || !array_is_list($manifestContent['inputs'])
                || !is_array($receipt['bindings'] ?? null) || !array_is_list($receipt['bindings'])
                || self::encodeCanonical($manifestContent['inputs']) !== self::encodeCanonical($receipt['bindings'])
                || ($manifestContent['batch_snapshot_sha256'] ?? null) !== ($receipt['batch_snapshot_sha256'] ?? null)
                || self::encodeCanonical($manifestContent['batch_ref'] ?? null) !== self::encodeCanonical($receipt['batch_ref'] ?? null)) {
                throw new InvalidArgumentException('DID_PROVENANCE_INPUT_SET_MISMATCH');
            }
            foreach ($preparedRelations as $localRelation) {
                if ($localRelation['relation_id'] === $manifestRelation['relation_id']) {
                    throw new InvalidArgumentException('DID_PROVENANCE_RELATION_CONFLICT');
                }
            }
            $receipt = $manifestContent['binding_receipt'];
            if (($receipt['status'] ?? null) !== 'EVIDENCE_SNAPSHOT_ACCEPTED'
                || ($receipt['service_id'] ?? null) !== 'AL-AR04-272-73'
                || ($receipt['receipt_sha256'] ?? null) !== $manifestContent['binding_receipt_sha256']
                || !is_array($receipt['dossier_ref'] ?? null)
                || ($receipt['dossier_ref']['dossier_content_sha256'] ?? null) !== $didHash) {
                throw new InvalidArgumentException('DID_PROVENANCE_RECEIPT_INVALID');
            }
            $receiptBody = $receipt;
            foreach (['status','service_id','receipt_sha256','scientific_validation','canonical_promotion','persistence','execution_authorization'] as $field) unset($receiptBody[$field]);
            if (!hash_equals($receipt['receipt_sha256'], hash('sha256', self::encodeCanonical($receiptBody)))) {
                throw new InvalidArgumentException('DID_PROVENANCE_RECEIPT_DIGEST_MISMATCH');
            }
            $preparedManifest = [
                'record' => $manifestRecord,
                'content_json' => self::encodeCanonical($manifestRecord['content']),
                'content_hash' => hash('sha256', self::encodeCanonical($manifestRecord['content'])),
                'expected_current_version' => $manifestExpected,
                'relation_id' => $manifestRelation['relation_id'],
            ];
        }

        $now = $record['created_at'] ?? gmdate('Y-m-d\TH:i:s\Z');
        $actor = $record['created_by'] ?? 'system';
        $reason = $record['change_reason'] ?? 'derived_insight_dossier_created';
        if (!is_string($actor) || trim($actor) === '' || !is_string($reason) || trim($reason) === '') {
            throw new InvalidArgumentException('DID_ACTOR_AND_CHANGE_REASON_REQUIRED');
        }

        $contentJson = self::encodeCanonical($record['content']);
        $contentHash = hash('sha256', $contentJson);
        $preparedRelations = [];
        $seenRelationIds = [];
        foreach ($relations as $index => $relation) {
            if (!is_array($relation)) {
                throw new InvalidArgumentException('DID_RELATION_MUST_BE_AN_OBJECT:' . $index);
            }
            foreach (['relation_id', 'to_record_id', 'object_ref', 'input_content_hash', 'epistemic_type', 'role', 'node_id', 'relation_schema_version'] as $field) {
                if (!array_key_exists($field, $relation)) {
                    throw new InvalidArgumentException('DID_RELATION_FIELD_MISSING:' . $field);
                }
            }
            foreach (['relation_id', 'to_record_id', 'input_content_hash', 'epistemic_type', 'role', 'node_id', 'relation_schema_version'] as $field) {
                if (!is_string($relation[$field]) || trim($relation[$field]) === '') {
                    throw new InvalidArgumentException('DID_RELATION_FIELD_INVALID:' . $field);
                }
            }
            if (isset($seenRelationIds[$relation['relation_id']])) {
                throw new InvalidArgumentException('DID_RELATION_ID_DUPLICATE');
            }
            $seenRelationIds[$relation['relation_id']] = true;
            if ($relation['to_record_id'] === $record['record_id']) {
                throw new InvalidArgumentException('DID_SELF_REFERENCE_NOT_ALLOWED');
            }
            if (!is_array($relation['object_ref'])) {
                throw new InvalidArgumentException('DID_OBJECT_REF_INVALID');
            }
            $objectRef = $relation['object_ref'];
            foreach (['owner_id', 'object_type', 'stable_id', 'revision_id'] as $field) {
                if (!array_key_exists($field, $objectRef)) {
                    throw new InvalidArgumentException('DID_OBJECT_REF_FIELD_MISSING:' . $field);
                }
            }
            if (($objectRef['owner_id'] ?? null) !== 'memory_core'
                || !is_string($objectRef['object_type']) || trim($objectRef['object_type']) === ''
                || $objectRef['stable_id'] !== $relation['to_record_id']
                || (!is_int($objectRef['revision_id']) && !(is_string($objectRef['revision_id']) && ctype_digit($objectRef['revision_id'])))
                || (int) $objectRef['revision_id'] < 1) {
                throw new InvalidArgumentException('DID_OBJECT_REF_INVALID');
            }
            if (!preg_match('/\A[a-f0-9]{64}\z/i', $relation['input_content_hash'])) {
                throw new InvalidArgumentException('DID_INPUT_HASH_FORMAT_INVALID');
            }
            $input = $this->getRecord($relation['to_record_id'], (int) $objectRef['revision_id']);
            if ($input === null) {
                throw new InvalidArgumentException('DID_EXACT_INPUT_REVISION_NOT_FOUND:' . $relation['to_record_id']);
            }
            if ($input['record_type'] !== $objectRef['object_type']) {
                throw new InvalidArgumentException('DID_INPUT_OBJECT_TYPE_MISMATCH');
            }
            $providedInputHash = strtolower($relation['input_content_hash']);
            if (!hash_equals(strtolower((string) $input['content_hash']), $providedInputHash)) {
                throw new InvalidArgumentException('DID_INPUT_CONTENT_HASH_MISMATCH');
            }
            $evidence = $relation['evidence'] ?? [];
            if (!is_array($evidence)) {
                throw new InvalidArgumentException('DID_RELATION_EVIDENCE_MUST_BE_AN_ARRAY');
            }
            $preparedRelations[] = [
                'relation_id' => $relation['relation_id'],
                'to_record_id' => $relation['to_record_id'],
                'context_base' => [
                    'object_ref' => [
                        'owner_id' => 'memory_core',
                        'object_type' => $objectRef['object_type'],
                        'stable_id' => $relation['to_record_id'],
                        'revision_id' => (int) $objectRef['revision_id'],
                    ],
                    'input_content_hash' => strtolower($relation['input_content_hash']),
                    'epistemic_type' => $relation['epistemic_type'],
                    'role' => $relation['role'],
                    'node_id' => $relation['node_id'],
                    'relation_schema_version' => $relation['relation_schema_version'],
                ],
                'evidence' => $evidence,
            ];
        }

        $this->begin();
        try {
            // A DID writer may use only an explicitly provisioned namespace.
            // Namespace ownership/provisioning is outside this persistence method.
            $namespaceQuery = $this->pdo->prepare(
                'SELECT namespace_id FROM memory_namespaces WHERE namespace_key=:key'
            );
            $namespaceQuery->execute([':key' => $record['namespace']]);
            $namespaceId = $namespaceQuery->fetchColumn();
            if ($namespaceId === false) {
                throw new InvalidArgumentException('DID_NAMESPACE_NOT_CONFIGURED');
            }
            $namespaceId = (int) $namespaceId;
            $existingQuery = $this->pdo->prepare(
                'SELECT record_id,namespace_id,record_type,logical_key,title,current_version,lifecycle_status
                 FROM memory_records WHERE record_id=:id'
            );
            $existingQuery->execute([':id' => $record['record_id']]);
            $existing = $existingQuery->fetch();

            $logicalQuery = $this->pdo->prepare(
                'SELECT record_id FROM memory_records
                 WHERE namespace_id=:namespace AND record_type=:type AND logical_key=:key'
            );
            $logicalQuery->execute([
                ':namespace' => $namespaceId,
                ':type' => $record['record_type'],
                ':key' => $record['logical_key'],
            ]);
            $logicalOwner = $logicalQuery->fetchColumn();
            if ($logicalOwner !== false && $logicalOwner !== $record['record_id']) {
                throw new InvalidArgumentException('DID_LOGICAL_IDENTITY_ALREADY_BOUND');
            }

            if ($existing) {
                if ((int) $existing['namespace_id'] !== $namespaceId
                    || $existing['record_type'] !== $record['record_type']
                    || $existing['logical_key'] !== $record['logical_key']
                    || $existing['title'] !== $record['title']) {
                    throw new InvalidArgumentException('DID_RECORD_IDENTITY_CONFLICT');
                }
                $version = (int) $existing['current_version'];
                if ($expectedCurrentVersion !== null && $expectedCurrentVersion !== $version) {
                    throw new InvalidArgumentException('DID_STALE_CURRENT_VERSION');
                }
                $current = $this->getRecord((string) $record['record_id'], $version);
                if ($current === null) {
                    throw new RuntimeException('DID_CURRENT_VERSION_UNREADABLE');
                }
                if (hash_equals((string) $current['content_hash'], $contentHash)) {
                    $expected = [];
                    foreach ($preparedRelations as $relation) {
                        $context = $relation['context_base'];
                        $context['dossier_revision'] = $version;
                        $expected[] = [
                            'relation_id' => $relation['relation_id'],
                            'to_record_id' => $relation['to_record_id'],
                            'context_json' => self::encodeCanonical($context),
                            'evidence_json' => self::encodeCanonical($relation['evidence']),
                        ];
                    }
                    $relationQuery = $this->pdo->prepare(
                        'SELECT relation_id,to_record_id,context_json,evidence_json
                         FROM memory_relations WHERE from_record_id=:id AND relation_type=:type'
                    );
                    $relationQuery->execute([':id' => $record['record_id'], ':type' => 'derived_insight_input']);
                    $storedForVersion = [];
                    foreach ($relationQuery->fetchAll() as $storedRelation) {
                        $storedContext = json_decode((string) $storedRelation['context_json'], true, 512, JSON_THROW_ON_ERROR);
                        if (($storedContext['dossier_revision'] ?? null) === $version) {
                            $storedForVersion[] = $storedRelation;
                        }
                    }
                    $sortRows = static function (array $rows): array {
                        usort($rows, static fn (array $left, array $right): int => strcmp((string) $left['relation_id'], (string) $right['relation_id']));
                        return $rows;
                    };
                    if (self::encodeCanonical($sortRows($expected)) !== self::encodeCanonical($sortRows($storedForVersion))) {
                        throw new RuntimeException('DID_RELATION_ENVELOPE_CONFLICT');
                    }
                    $manifestResult = null;
                    if ($preparedManifest !== null) {
                        $manifestResult = $this->persistDidProvenanceManifest($record, $version, $contentHash, $preparedManifest, true, $now, (string) $actor);
                    }
                    $this->commitDidPersistence();
                    return $this->verifyDidPersistenceReadBack(
                        (string) $record['record_id'], $version, $contentHash, $preparedRelations, 'UNCHANGED', $manifestResult
                    );
                }
            foreach ($preparedRelations as $relation) {
                $relationIdQuery = $this->pdo->prepare(
                    'SELECT relation_id FROM memory_relations WHERE relation_id=:id'
                );
                $relationIdQuery->execute([':id' => $relation['relation_id']]);
                if ($relationIdQuery->fetchColumn() !== false) {
                    throw new InvalidArgumentException('DID_RELATION_ID_ALREADY_EXISTS:' . $relation['relation_id']);
                }
            }

                if ($expectedCurrentVersion === null) {
                    throw new InvalidArgumentException('DID_EXPECTED_CURRENT_VERSION_REQUIRED');
                }
                foreach ($preparedRelations as $relation) {
                    $relationIdQuery = $this->pdo->prepare(
                        'SELECT relation_id FROM memory_relations WHERE relation_id=:id'
                    );
                    $relationIdQuery->execute([':id' => $relation['relation_id']]);
                    if ($relationIdQuery->fetchColumn() !== false) {
                        throw new InvalidArgumentException('DID_RELATION_ID_ALREADY_EXISTS:' . $relation['relation_id']);
                    }
                }
                $version++;
                $update = $this->pdo->prepare(
                    'UPDATE memory_records
                     SET current_version=:version,lifecycle_status=:status
                     WHERE record_id=:id AND current_version=:expected'
                );
                $update->execute([
                    ':version' => $version,
                    ':status' => 'candidate',
                    ':id' => $record['record_id'],
                    ':expected' => $expectedCurrentVersion,
                ]);
                if ($update->rowCount() !== 1) {
                    throw new InvalidArgumentException('DID_STALE_CURRENT_VERSION');
                }
            } else {
                if ($expectedCurrentVersion !== null && $expectedCurrentVersion !== 0) {
                    throw new InvalidArgumentException('DID_STALE_CURRENT_VERSION');
                }
                $version = 1;
                $insert = $this->pdo->prepare(
                    'INSERT INTO memory_records
                     (record_id,namespace_id,record_type,logical_key,title,current_version,lifecycle_status,created_at,created_by)
                     VALUES (:id,:namespace,:type,:key,:title,1,:status,:created,:actor)'
                );
                $insert->execute([
                    ':id' => $record['record_id'],
                    ':namespace' => $namespaceId,
                    ':type' => $record['record_type'],
                    ':key' => $record['logical_key'],
                    ':title' => $record['title'],
                    ':status' => 'candidate',
                    ':created' => $now,
                    ':actor' => $actor,
                ]);
            }

            $this->insertVersion(
                (string) $record['record_id'],
                $version,
                $contentJson,
                $contentHash,
                'candidate',
                (string) $now,
                (string) $actor,
                (string) $reason
            );

            foreach ($preparedRelations as $relation) {
                $relationContext = $relation['context_base'];
                $relationContext['dossier_revision'] = $version;
                $insertRelation = $this->pdo->prepare(
                    'INSERT INTO memory_relations
                     (relation_id,from_record_id,relation_type,to_record_id,context_json,evidence_json,created_at,created_by)
                     VALUES (:id,:from,:type,:to,:context,:evidence,:created,:actor)'
                );
                $insertRelation->execute([
                    ':id' => $relation['relation_id'],
                    ':from' => $record['record_id'],
                    ':type' => 'derived_insight_input',
                    ':to' => $relation['to_record_id'],
                    ':context' => self::encodeCanonical($relationContext),
                    ':evidence' => self::encodeCanonical($relation['evidence']),
                    ':created' => $now,
                    ':actor' => $actor,
                ]);
            }

            $manifestResult = null;
            if ($preparedManifest !== null) {
                $manifestResult = $this->persistDidProvenanceManifest($record, $version, $contentHash, $preparedManifest, false, $now, (string) $actor);
            }

            $this->event(
                $existing ? 'MEMORY_RECORD_REVISED_WITH_RELATIONS' : 'MEMORY_RECORD_CREATED_WITH_RELATIONS',
                'memory_record',
                (string) $record['record_id'],
                (string) $now,
                (string) $actor,
                (string) $reason,
                [
                    'record_type' => 'derived_insight_dossier',
                    'version_no' => $version,
                    'content_hash' => $contentHash,
                    'relation_count' => count($preparedRelations),
                    'relation_ids' => array_column($preparedRelations, 'relation_id'),
                    'lifecycle_status' => 'candidate',
                ]
            );
            $this->commitDidPersistence();
        } catch (\PDOException $error) {
            if ($this->transactionScopes !== []) {
                $this->rollbackScope();
            }
            $databaseMessage = strtolower($error->getMessage());
            if (str_contains($databaseMessage, 'unique constraint failed')
                || str_contains($databaseMessage, 'database is locked')
                || str_contains($databaseMessage, 'database table is locked')) {
                throw new RuntimeException(
                    'DID_CONCURRENT_WRITE_CONFLICT: reread the exact current revision before retry',
                    0,
                    $error
                );
            }
            throw $error;
        } catch (\Throwable $error) {
            if ($this->transactionScopes !== []) {
                $this->rollbackScope();
            }
            throw $error;
        }

        return $this->verifyDidPersistenceReadBack(
            (string) $record['record_id'],
            $version,
            $contentHash,
            $preparedRelations,
            $existing ? 'REVISED' : 'CREATED',
            $manifestResult
        );
    }

    /**
     * Commit a DID transaction without treating an ambiguous commit exception as
     * proof that no durable write occurred. Callers must reread before retrying.
     */
    private function commitDidPersistence(): void
    {
        try {
            $this->commitScope();
        } catch (\Throwable $error) {
            if ($this->transactionScopes !== []) {
                $this->rollbackScope();
            }
            throw new RuntimeException(
                'DID_COMMIT_OUTCOME_UNCERTAIN: reread the exact dossier revision before retry',
                0,
                $error
            );
        }
    }

    /**
     * Verify a committed dossier revision and its revision-scoped input projections.
     * A read-back exception is not a write failure: COMMIT has already completed.
     *
     * @param list<array<string,mixed>> $preparedRelations
     * @return array<string,mixed>
     */
    private function persistDidProvenanceManifest(
        array $dossierRecord,
        int $dossierVersion,
        string $dossierContentHash,
        array $prepared,
        bool $unchangedDossier,
        string $now,
        string $actor
    ): array {
        $manifest = $prepared['record'];
        $manifestId = (string) $manifest['record_id'];
        $manifestContent = $manifest['content'];
        $ref = $manifestContent['dossier_ref'];
        if (($ref['owner_id'] ?? null) !== 'memory_core'
            || ($ref['object_type'] ?? null) !== 'derived_insight_dossier'
            || ($ref['stable_id'] ?? null) !== $dossierRecord['record_id']
            || ($ref['revision_id'] ?? null) !== $dossierVersion
            || ($manifestContent['dossier_content_hash'] ?? null) !== $dossierContentHash) {
            throw new InvalidArgumentException('DID_PROVENANCE_DOSSIER_BINDING_MISMATCH');
        }

        $namespaceQuery = $this->pdo->prepare('SELECT namespace_id FROM memory_namespaces WHERE namespace_key=:key');
        $namespaceQuery->execute([':key' => $manifest['namespace']]);
        $namespaceId = $namespaceQuery->fetchColumn();
        if ($namespaceId === false) throw new InvalidArgumentException('DID_NAMESPACE_NOT_CONFIGURED');
        $namespaceId = (int) $namespaceId;

        $historicalManifestQuery = $this->pdo->prepare(
            'SELECT to_record_id,context_json FROM memory_relations
             WHERE from_record_id=:dossier AND relation_type=:type'
        );
        $historicalManifestQuery->execute([
            ':dossier' => $dossierRecord['record_id'],
            ':type' => 'derived_insight_has_provenance_manifest',
        ]);
        $historicalManifestRows = $historicalManifestQuery->fetchAll();
        $expectedHistoricalLinks = $unchangedDossier ? $dossierVersion : $dossierVersion - 1;
        if (count($historicalManifestRows) !== $expectedHistoricalLinks) {
            throw new InvalidArgumentException('DID_PROVENANCE_RELATION_CONFLICT');
        }
        $historicalDossierRevisions = [];
        foreach ($historicalManifestRows as $historicalRow) {
            $historicalContext = json_decode((string) $historicalRow['context_json'], true, 512, JSON_THROW_ON_ERROR);
            $historicalRevision = $historicalContext['dossier_revision'] ?? null;
            if ($historicalRow['to_record_id'] !== $manifestId
                || !is_int($historicalRevision) || $historicalRevision < 1
                || ($historicalContext['manifest_revision'] ?? null) !== $historicalRevision
                || isset($historicalDossierRevisions[$historicalRevision])) {
                throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_IDENTITY_CONFLICT');
            }
            $historicalDossierRevisions[$historicalRevision] = true;
        }
        for ($historicalRevision = 1; $historicalRevision <= $expectedHistoricalLinks; $historicalRevision++) {
            if (!isset($historicalDossierRevisions[$historicalRevision])) {
                throw new InvalidArgumentException('DID_PROVENANCE_RELATION_CONFLICT');
            }
        }

        $existingQuery = $this->pdo->prepare(
            'SELECT record_id,namespace_id,record_type,logical_key,title,current_version
             FROM memory_records WHERE record_id=:id'
        );
        $existingQuery->execute([':id' => $manifestId]);
        $existing = $existingQuery->fetch();
        $logicalQuery = $this->pdo->prepare(
            'SELECT record_id FROM memory_records WHERE namespace_id=:namespace AND record_type=:type AND logical_key=:key'
        );
        $logicalQuery->execute([':namespace' => $namespaceId, ':type' => $manifest['record_type'], ':key' => $manifest['logical_key']]);
        $logicalOwner = $logicalQuery->fetchColumn();
        if ($logicalOwner !== false && $logicalOwner !== $manifestId) throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_IDENTITY_CONFLICT');

        if ($existing) {
            if ((int) $existing['namespace_id'] !== $namespaceId
                || $existing['record_type'] !== $manifest['record_type']
                || $existing['logical_key'] !== $manifest['logical_key']
                || $existing['title'] !== $manifest['title']) {
                throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_IDENTITY_CONFLICT');
            }
            $currentVersion = (int) $existing['current_version'];
            $expectedManifestCurrent = $unchangedDossier ? $dossierVersion : $dossierVersion - 1;
            if ($currentVersion !== $expectedManifestCurrent) {
                throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_REVISION_CONFLICT');
            }
            $current = $this->getRecord($manifestId, $currentVersion);
            if ($current === null) throw new RuntimeException('DID_PROVENANCE_MANIFEST_CURRENT_VERSION_UNREADABLE');
            if (hash_equals((string) $current['content_hash'], $prepared['content_hash'])) {
                if (!$unchangedDossier) throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_REVISION_CONFLICT');
                $manifestVersion = $currentVersion;
                $context = [
                    'dossier_revision' => $dossierVersion,
                    'manifest_revision' => $manifestVersion,
                    'dossier_content_hash' => $dossierContentHash,
                    'manifest_content_hash' => $prepared['content_hash'],
                ];
                $evidence = [
                    'binding_receipt_sha256' => $manifestContent['binding_receipt_sha256'],
                    'batch_snapshot_sha256' => $manifestContent['batch_snapshot_sha256'],
                ];
                $q = $this->pdo->prepare(
                    'SELECT relation_id,to_record_id,context_json,evidence_json FROM memory_relations
                     WHERE relation_id=:id AND from_record_id=:from AND relation_type=:type'
                );
                $q->execute([':id' => $prepared['relation_id'], ':from' => $dossierRecord['record_id'], ':type' => 'derived_insight_has_provenance_manifest']);
                $row = $q->fetch();
                if (!$row || $row['to_record_id'] !== $manifestId
                    || $row['context_json'] !== self::encodeCanonical($context)
                    || $row['evidence_json'] !== self::encodeCanonical($evidence)) {
                    throw new RuntimeException('DID_PROVENANCE_RELATION_CONFLICT');
                }
                return [
                    'record_id' => $manifestId, 'version_no' => $manifestVersion,
                    'content_hash' => $prepared['content_hash'], 'relation_id' => $prepared['relation_id'],
                    'relation_context' => $context, 'relation_evidence' => $evidence,
                ];
            }
            if ($unchangedDossier) throw new InvalidArgumentException('DID_PROVENANCE_CONTENT_CONFLICT');
            $expected = $prepared['expected_current_version'];
            if ($expected === null || $expected !== $currentVersion) throw new InvalidArgumentException('DID_PROVENANCE_STALE_MANIFEST_REVISION');
            $manifestVersion = $currentVersion + 1;
            $u = $this->pdo->prepare('UPDATE memory_records SET current_version=:v,lifecycle_status=:s WHERE record_id=:id AND current_version=:e');
            $u->execute([':v' => $manifestVersion, ':s' => 'candidate', ':id' => $manifestId, ':e' => $currentVersion]);
            if ($u->rowCount() !== 1) throw new InvalidArgumentException('DID_PROVENANCE_STALE_MANIFEST_REVISION');
        } else {
            if ($unchangedDossier || $dossierVersion !== 1
                || ($prepared['expected_current_version'] !== null && $prepared['expected_current_version'] !== 0)) {
                throw new InvalidArgumentException('DID_PROVENANCE_STALE_MANIFEST_REVISION');
            }
            $manifestVersion = 1;
            $i = $this->pdo->prepare(
                'INSERT INTO memory_records (record_id,namespace_id,record_type,logical_key,title,current_version,lifecycle_status,created_at,created_by)
                 VALUES (:id,:ns,:type,:key,:title,1,:status,:created,:actor)'
            );
            $i->execute([
                ':id' => $manifestId, ':ns' => $namespaceId, ':type' => $manifest['record_type'],
                ':key' => $manifest['logical_key'], ':title' => $manifest['title'],
                ':status' => 'candidate', ':created' => $now, ':actor' => $actor,
            ]);
        }

        if (($manifestContent['manifest_revision'] ?? null) !== $manifestVersion) {
            throw new InvalidArgumentException('DID_PROVENANCE_MANIFEST_REVISION_CONFLICT');
        }
        $sameRevisionQuery = $this->pdo->prepare(
            'SELECT relation_id,context_json FROM memory_relations
             WHERE from_record_id=:from AND relation_type=:type'
        );
        $sameRevisionQuery->execute([
            ':from' => $dossierRecord['record_id'],
            ':type' => 'derived_insight_has_provenance_manifest',
        ]);
        foreach ($sameRevisionQuery->fetchAll() as $existingLink) {
            $linkContext = json_decode((string) $existingLink['context_json'], true, 512, JSON_THROW_ON_ERROR);
            if (($linkContext['dossier_revision'] ?? null) === $dossierVersion) {
                throw new InvalidArgumentException('DID_PROVENANCE_RELATION_CONFLICT');
            }
        }
        $collision = $this->pdo->prepare('SELECT relation_id FROM memory_relations WHERE relation_id=:id');
        $collision->execute([':id' => $prepared['relation_id']]);
        if ($collision->fetchColumn() !== false) throw new InvalidArgumentException('DID_PROVENANCE_RELATION_CONFLICT');

        $this->insertVersion(
            $manifestId, $manifestVersion, $prepared['content_json'], $prepared['content_hash'],
            'candidate', (string) ($manifest['created_at'] ?? $now),
            (string) ($manifest['created_by'] ?? $actor),
            (string) ($manifest['change_reason'] ?? 'derived_insight_provenance_manifest_created')
        );
        $context = [
            'dossier_revision' => $dossierVersion,
            'manifest_revision' => $manifestVersion,
            'dossier_content_hash' => $dossierContentHash,
            'manifest_content_hash' => $prepared['content_hash'],
        ];
        $evidence = [
            'binding_receipt_sha256' => $manifestContent['binding_receipt_sha256'],
            'batch_snapshot_sha256' => $manifestContent['batch_snapshot_sha256'],
        ];
        $r = $this->pdo->prepare(
            'INSERT INTO memory_relations (relation_id,from_record_id,relation_type,to_record_id,context_json,evidence_json,created_at,created_by)
             VALUES (:id,:from,:type,:to,:context,:evidence,:created,:actor)'
        );
        $r->execute([
            ':id' => $prepared['relation_id'], ':from' => $dossierRecord['record_id'],
            ':type' => 'derived_insight_has_provenance_manifest', ':to' => $manifestId,
            ':context' => self::encodeCanonical($context), ':evidence' => self::encodeCanonical($evidence),
            ':created' => $now, ':actor' => $actor,
        ]);
        $this->event('MEMORY_DID_PROVENANCE_MANIFEST_LINKED', 'memory_relation', $prepared['relation_id'], $now, $actor,
            'derived_insight_provenance_manifest_linked', [
                'dossier_record_id' => $dossierRecord['record_id'],
                'dossier_revision' => $dossierVersion,
                'manifest_record_id' => $manifestId,
                'manifest_revision' => $manifestVersion,
            ]);
        $this->event('MEMORY_DID_PROVENANCE_MANIFEST_STORED', 'memory_record', $manifestId, $now, $actor,
            'derived_insight_provenance_manifest_stored', [
                'dossier_record_id' => $dossierRecord['record_id'],
                'dossier_revision' => $dossierVersion,
                'dossier_content_hash' => $dossierContentHash,
                'manifest_revision' => $manifestVersion,
                'manifest_content_hash' => $prepared['content_hash'],
                'binding_receipt_sha256' => $manifestContent['binding_receipt_sha256'],
            ]);
        return [
            'record_id' => $manifestId, 'version_no' => $manifestVersion,
            'content_hash' => $prepared['content_hash'], 'relation_id' => $prepared['relation_id'],
            'relation_context' => $context, 'relation_evidence' => $evidence,
        ];
    }

    private function verifyDidPersistenceReadBack(
        string $recordId,
        int $version,
        string $contentHash,
        array $preparedRelations,
        string $verifiedStatus,
        ?array $manifestResult = null
    ): array {
        try {
            $readBack = $this->getRecord($recordId, $version);
            if ($readBack === null || !hash_equals(strtolower((string) $readBack['content_hash']), strtolower($contentHash))) {
                throw new RuntimeException('DID_COMMITTED_RECORD_READBACK_MISMATCH');
            }
            $query = $this->pdo->prepare(
                'SELECT relation_id,to_record_id,context_json,evidence_json
                 FROM memory_relations WHERE from_record_id=:id AND relation_type=:type'
            );
            $query->execute([':id' => $recordId, ':type' => 'derived_insight_input']);
            $actual = [];
            foreach ($query->fetchAll() as $row) {
                $context = json_decode((string) $row['context_json'], true, 512, JSON_THROW_ON_ERROR);
                if (($context['dossier_revision'] ?? null) === $version) {
                    $actual[] = $row;
                }
            }
            $expected = [];
            foreach ($preparedRelations as $relation) {
                $context = $relation['context_base'];
                $context['dossier_revision'] = $version;
                $expected[] = [
                    'relation_id' => $relation['relation_id'],
                    'to_record_id' => $relation['to_record_id'],
                    'context_json' => self::encodeCanonical($context),
                    'evidence_json' => self::encodeCanonical($relation['evidence']),
                ];
            }
            $sortRows = static function (array $rows): array {
                usort($rows, static fn (array $left, array $right): int => strcmp((string) $left['relation_id'], (string) $right['relation_id']));
                return $rows;
            };
            if (self::encodeCanonical($sortRows($expected)) !== self::encodeCanonical($sortRows($actual))) {
                throw new RuntimeException('DID_COMMITTED_RELATION_READBACK_MISMATCH');
            }
            $manifestReadBack = null;
            if ($manifestResult !== null) {
                $manifestReadBack = $this->getRecord($manifestResult['record_id'], $manifestResult['version_no']);
                if ($manifestReadBack === null || !hash_equals((string) $manifestReadBack['content_hash'], (string) $manifestResult['content_hash'])) {
                    throw new RuntimeException('DID_PROVENANCE_MANIFEST_READBACK_MISMATCH');
                }
                $q = $this->pdo->prepare(
                    'SELECT to_record_id,context_json,evidence_json FROM memory_relations
                     WHERE relation_id=:id AND from_record_id=:from AND relation_type=:type'
                );
                $q->execute([':id' => $manifestResult['relation_id'], ':from' => $recordId, ':type' => 'derived_insight_has_provenance_manifest']);
                $row = $q->fetch();
                $allManifestLinks = $this->pdo->prepare(
                    'SELECT relation_id,context_json FROM memory_relations
                     WHERE from_record_id=:from AND relation_type=:type'
                );
                $allManifestLinks->execute([':from' => $recordId, ':type' => 'derived_insight_has_provenance_manifest']);
                $revisionLinkCount = 0;
                foreach ($allManifestLinks->fetchAll() as $linkRow) {
                    $linkContext = json_decode((string) $linkRow['context_json'], true, 512, JSON_THROW_ON_ERROR);
                    if (($linkContext['dossier_revision'] ?? null) === $version) $revisionLinkCount++;
                }
                if ($revisionLinkCount !== 1
                    || !$row || $row['to_record_id'] !== $manifestResult['record_id']
                    || $row['context_json'] !== self::encodeCanonical($manifestResult['relation_context'])
                    || $row['evidence_json'] !== self::encodeCanonical($manifestResult['relation_evidence'])) {
                    throw new RuntimeException('DID_PROVENANCE_RELATION_READBACK_MISMATCH');
                }
            }
            return [
                'status' => $verifiedStatus,
                'record' => $readBack,
                'record_id' => $recordId,
                'version_no' => $version,
                'content_hash' => $contentHash,
                'relation_count' => count($expected),
                'provenance_manifest' => $manifestReadBack,
                'provenance_manifest_record_id' => $manifestResult['record_id'] ?? null,
                'provenance_manifest_version_no' => $manifestResult['version_no'] ?? null,
                'provenance_manifest_content_hash' => $manifestResult['content_hash'] ?? null,
                'provenance_relation_id' => $manifestResult['relation_id'] ?? null,
                'verified' => true,
                'scientific_validation' => 'NOT_PERFORMED',
                'canonical_promotion' => 'NOT_PROMOTED',
            ];
        } catch (\Throwable) {
            return [
                'status' => 'COMMITTED_READBACK_UNVERIFIED',
                'record_id' => $recordId,
                'version_no' => $version,
                'content_hash' => $contentHash,
                'verified' => false,
                'lifecycle_status' => 'candidate',
                'scientific_validation' => 'NOT_PERFORMED',
                'canonical_promotion' => 'NOT_PROMOTED',
                'recovery_action' => 'REREAD_EXACT_DID_AND_MANIFEST_REVISIONS_BEFORE_RETRY',
            ];
        }
    }

    public function recordEpisode(string $episodeId, array $episode, ?int $tickNumber = null, string $status = 'candidate'): void
    {
        if (trim($episodeId) === '') {
            throw new InvalidArgumentException('episodeId is required');
        }
        $now = gmdate('Y-m-d\TH:i:s\Z');
        $occurredAt = $episode['timestamp'] ?? $now;
        $context = $episode['context'] ?? [];
        $contextHash = $context === [] ? '' : hash('sha256', self::encodeCanonical($context));
        $json = self::encodeCanonical($episode);
        $stmt = $this->pdo->prepare(
            'INSERT INTO memory_episodes (episode_id,tick_number,occurred_at,context_hash,episode_status,payload_json,content_hash,created_at)
             VALUES (:id,:tick,:occurred,:context,:status,:payload,:hash,:created)'
        );
        $stmt->execute([
            ':id' => $episodeId, ':tick' => $tickNumber ?? ($episode['tick'] ?? null),
            ':occurred' => $occurredAt, ':context' => $contextHash, ':status' => $status,
            ':payload' => $json, ':hash' => hash('sha256', $json), ':created' => $now,
        ]);
        $this->event('MEMORY_EPISODE_RECORDED', 'memory_episode', $episodeId, $now, 'system', 'episode_recorded', [
            'content_hash' => hash('sha256', $json),
        ]);
    }

    public function linkSource(string $recordId, string $sourceId, string $role = 'origin'): void
    {
        if (trim($recordId) === '' || trim($sourceId) === '' || trim($role) === '') {
            throw new InvalidArgumentException('Record, source and role identifiers are required');
        }
        $stmt = $this->pdo->prepare(
            'INSERT OR IGNORE INTO memory_record_sources (record_id,source_id,source_role) VALUES (:record,:source,:role)'
        );
        $stmt->execute([':record' => $recordId, ':source' => $sourceId, ':role' => $role]);
    }


    public function hasSource(string $sourceId): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM memory_sources WHERE source_id=:id');
        $stmt->execute([':id' => $sourceId]);
        return $stmt->fetchColumn() !== false;
    }

    public function linkEpisodeSource(string $episodeId, string $sourceId, string $role = 'origin'): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT OR IGNORE INTO memory_episode_sources (episode_id,source_id,source_role) VALUES (:episode,:source,:role)'
        );
        $stmt->execute([':episode' => $episodeId, ':source' => $sourceId, ':role' => $role]);
    }

    public function addEvidence(array $evidence): void
    {
        foreach (['evidence_id', 'record_id', 'source_id', 'evidence_type'] as $field) {
            if (!is_string($evidence[$field] ?? null) || trim($evidence[$field]) === '') {
                throw new InvalidArgumentException('Evidence field required: ' . $field);
            }
        }
        $stmt = $this->pdo->prepare(
            'INSERT INTO memory_evidence (evidence_id,record_id,source_id,evidence_type,excerpt,locator,assessment_status,metadata_json,created_at)
             VALUES (:id,:record,:source,:type,:excerpt,:locator,:status,:metadata,:created)'
        );
        $stmt->execute([
            ':id' => $evidence['evidence_id'], ':record' => $evidence['record_id'],
            ':source' => $evidence['source_id'], ':type' => $evidence['evidence_type'],
            ':excerpt' => $evidence['excerpt'] ?? '', ':locator' => $evidence['locator'] ?? '',
            ':status' => $evidence['assessment_status'] ?? 'unassessed',
            ':metadata' => self::encodeCanonical($evidence['metadata'] ?? []),
            ':created' => $evidence['created_at'] ?? gmdate('Y-m-d\TH:i:s\Z'),
        ]);
    }



    public function isEmpty(): bool
    {
        $records = (int) $this->pdo->query('SELECT COUNT(*) FROM memory_records')->fetchColumn();
        $episodes = (int) $this->pdo->query('SELECT COUNT(*) FROM memory_episodes')->fetchColumn();
        return $records === 0 && $episodes === 0;
    }


    /**
     * Store one immutable snapshot of a repository document.
     * Changed files append a version; historical text is never overwritten.
     */
    public function storeDocumentSnapshot(array $document): array
    {
        foreach (['document_id', 'source_path', 'document_type', 'title', 'content_text', 'content_sha256'] as $field) {
            if (!is_string($document[$field] ?? null) || trim($document[$field]) === '') {
                throw new InvalidArgumentException('Document field required: ' . $field);
            }
        }
        $actualHash = hash('sha256', $document['content_text']);
        if (!hash_equals($actualHash, $document['content_sha256'])) {
            throw new InvalidArgumentException('Document content SHA-256 does not match supplied hash');
        }
        $now = $document['imported_at'] ?? gmdate('Y-m-d\TH:i:s\Z');
        $sourceId = (string) ($document['source_id'] ?? ('docsrc-' . substr(hash('sha256', $document['source_path'] . "\0" . $actualHash), 0, 32)));
        $identityJson = self::encodeCanonical($document['identity'] ?? []);
        $metadataJson = self::encodeCanonical($document['metadata'] ?? []);
        $this->begin();
        try {
            $source = $this->pdo->prepare('SELECT 1 FROM memory_sources WHERE source_id=:id');
            $source->execute([':id' => $sourceId]);
            if ($source->fetchColumn() === false) {
                $insertSource = $this->pdo->prepare(
                    'INSERT INTO memory_sources (source_id,source_type,title,locator,publisher,published_at,retrieved_at,content_hash,metadata_json)
                     VALUES (:id,:type,:title,:locator,:publisher,NULL,:retrieved,:hash,:metadata)'
                );
                $insertSource->execute([
                    ':id' => $sourceId, ':type' => 'repository_document', ':title' => $document['title'],
                    ':locator' => $document['source_path'],
                    ':publisher' => (string) ($document['repository'] ?? 'creator-m1r/IThink'),
                    ':retrieved' => $now, ':hash' => $actualHash,
                    ':metadata' => self::encodeCanonical(['repository_ref' => $document['repository_ref'] ?? null, 'document_type' => $document['document_type']]),
                ]);
            }
            $lookup = $this->pdo->prepare(
                'SELECT d.current_version,d.source_path,d.document_type,d.title,v.content_sha256,v.identity_json,v.metadata_json,v.importer_version
                 FROM memory_documents d JOIN memory_document_versions v ON v.document_id=d.document_id AND v.version_no=d.current_version
                 WHERE d.document_id=:id'
            );
            $lookup->execute([':id' => $document['document_id']]);
            $current = $lookup->fetch();
            if ($current) {
                if ($current['source_path'] !== $document['source_path']) {
                    throw new InvalidArgumentException('Document identity cannot be rebound to another source path');
                }
                $currentVersion = (int) $current['current_version'];
                $sameSnapshot = hash_equals((string) $current['content_sha256'], $actualHash)
                    && $current['document_type'] === $document['document_type']
                    && $current['title'] === $document['title']
                    && $current['identity_json'] === $identityJson
                    && $current['metadata_json'] === $metadataJson
                    && $current['importer_version'] === ($document['importer_version'] ?? '1.0.0');
                if ($sameSnapshot) {
                    $this->commitScope();
                    return ['status' => 'UNCHANGED', 'document_id' => $document['document_id'], 'version_no' => $currentVersion, 'content_sha256' => $actualHash];
                }
                $version = $currentVersion + 1;
                $update = $this->pdo->prepare(
                    'UPDATE memory_documents SET document_type=:type,title=:title,current_version=:version,updated_at=:updated WHERE document_id=:id'
                );
                $update->execute([':type' => $document['document_type'], ':title' => $document['title'], ':version' => $version, ':updated' => $now, ':id' => $document['document_id']]);
            } else {
                $version = 1;
                $insertDocument = $this->pdo->prepare(
                    'INSERT INTO memory_documents (document_id,source_path,document_type,title,current_version,created_at,updated_at)
                     VALUES (:id,:path,:type,:title,1,:created,:updated)'
                );
                $insertDocument->execute([
                    ':id' => $document['document_id'], ':path' => $document['source_path'],
                    ':type' => $document['document_type'], ':title' => $document['title'],
                    ':created' => $now, ':updated' => $now,
                ]);
            }
            $insertVersion = $this->pdo->prepare(
                'INSERT INTO memory_document_versions
                 (document_id,version_no,source_id,repository_ref,repository_blob_sha,content_sha256,content_text,byte_count,line_count,identity_json,metadata_json,imported_at,importer_version)
                 VALUES (:document,:version,:source,:ref,:blob,:hash,:content,:bytes,:lines,:identity,:metadata,:imported,:importer)'
            );
            $insertVersion->execute([
                ':document' => $document['document_id'], ':version' => $version, ':source' => $sourceId,
                ':ref' => $document['repository_ref'] ?? 'working_tree',
                ':blob' => $document['repository_blob_sha'] ?? null, ':hash' => $actualHash,
                ':content' => $document['content_text'], ':bytes' => strlen($document['content_text']),
                ':lines' => substr_count($document['content_text'], "\n") + 1,
                ':identity' => $identityJson, ':metadata' => $metadataJson, ':imported' => $now,
                ':importer' => $document['importer_version'] ?? '1.0.0',
            ]);
            $this->event('MEMORY_DOCUMENT_SNAPSHOT_IMPORTED', 'memory_document', (string) $document['document_id'], (string) $now, (string) ($document['actor'] ?? 'document-importer'), 'repository_document_snapshot', [
                'source_path' => $document['source_path'], 'version_no' => $version,
                'content_sha256' => $actualHash, 'source_id' => $sourceId,
            ]);
            $this->commitScope();
            return ['status' => 'IMPORTED', 'document_id' => $document['document_id'], 'version_no' => $version, 'content_sha256' => $actualHash, 'source_id' => $sourceId];
        } catch (\Throwable $error) {
            if ($this->transactionScopes !== []) {
                $this->rollbackScope();
            }
            throw $error;
        }
    }


    /**
     * Store one exact source span. The span must match the referenced immutable document version.
     * Repeated extraction of the same key/version is idempotent.
     */
    public function storeDocumentExtraction(array $extraction): array
    {
        foreach (['extraction_id','document_id','document_version','extraction_key','extraction_kind','extractor_key','extractor_version','source_content_sha256','start_byte','end_byte','start_line','end_line','extracted_text','extracted_text_sha256'] as $field) {
            if (!array_key_exists($field, $extraction)) {
                throw new InvalidArgumentException('Missing document extraction field: ' . $field);
            }
        }
        $document = $this->getDocument((string) $extraction['document_id'], (int) $extraction['document_version']);
        if ($document === null) {
            throw new InvalidArgumentException('Referenced document version does not exist');
        }
        if (!hash_equals((string) $document['content_sha256'], (string) $extraction['source_content_sha256'])) {
            throw new InvalidArgumentException('Extraction source hash does not match document version');
        }
        $start = (int) $extraction['start_byte'];
        $end = (int) $extraction['end_byte'];
        $source = (string) $document['content_text'];
        if ($start < 0 || $end < $start || $end > strlen($source)) {
            throw new InvalidArgumentException('Extraction byte range is outside the source document');
        }
        $actualSpan = substr($source, $start, $end - $start);
        if ($actualSpan !== (string) $extraction['extracted_text']
            || !hash_equals(hash('sha256', $actualSpan), (string) $extraction['extracted_text_sha256'])) {
            throw new InvalidArgumentException('Extracted text does not match its exact source byte range');
        }
        $now = $extraction['created_at'] ?? gmdate('Y-m-d\\TH:i:s\\Z');
        $this->begin();
        try {
            $stmt = $this->pdo->prepare(
                'INSERT OR IGNORE INTO memory_document_extractions
                 (extraction_id,document_id,document_version,extraction_key,extraction_kind,extractor_key,extractor_version,source_content_sha256,start_byte,end_byte,start_line,end_line,heading_path_json,extracted_text,extracted_text_sha256,payload_json,extraction_status,created_at)
                 VALUES (:id,:document,:version,:key,:kind,:extractor,:extractor_version,:source_hash,:start,:end,:start_line,:end_line,:heading_path,:text,:text_hash,:payload,:status,:created)'
            );
            $stmt->execute([
                ':id' => $extraction['extraction_id'], ':document' => $extraction['document_id'],
                ':version' => (int) $extraction['document_version'], ':key' => $extraction['extraction_key'],
                ':kind' => $extraction['extraction_kind'], ':extractor' => $extraction['extractor_key'],
                ':extractor_version' => $extraction['extractor_version'], ':source_hash' => $extraction['source_content_sha256'],
                ':start' => $start, ':end' => $end, ':start_line' => (int) $extraction['start_line'],
                ':end_line' => (int) $extraction['end_line'],
                ':heading_path' => self::encodeCanonical($extraction['heading_path'] ?? []),
                ':text' => $actualSpan, ':text_hash' => $extraction['extracted_text_sha256'],
                ':payload' => self::encodeCanonical($extraction['payload'] ?? []),
                ':status' => $extraction['extraction_status'] ?? 'CANDIDATE', ':created' => $now,
            ]);
            $lookup = $this->pdo->prepare('SELECT extraction_id,extracted_text_sha256 FROM memory_document_extractions WHERE document_id=:document AND document_version=:version AND extractor_key=:extractor AND extractor_version=:extractor_version AND extraction_key=:key');
            $lookup->execute([
                ':document' => $extraction['document_id'], ':version' => (int) $extraction['document_version'],
                ':extractor' => $extraction['extractor_key'], ':extractor_version' => $extraction['extractor_version'],
                ':key' => $extraction['extraction_key'],
            ]);
            $stored = $lookup->fetch();
            if (!$stored || !hash_equals((string) $stored['extracted_text_sha256'], (string) $extraction['extracted_text_sha256'])) {
                throw new RuntimeException('Extraction identity collision or inconsistent duplicate');
            }
            if ($stmt->rowCount() > 0) {
                $this->event('MEMORY_DOCUMENT_EXTRACTION_CREATED', 'memory_document_extraction', (string) $stored['extraction_id'], (string) $now, 'document-section-extractor', 'source_span_extracted', [
                    'document_id' => $extraction['document_id'], 'document_version' => (int) $extraction['document_version'],
                    'extraction_kind' => $extraction['extraction_kind'], 'source_content_sha256' => $extraction['source_content_sha256'],
                    'extracted_text_sha256' => $extraction['extracted_text_sha256'],
                ]);
            }
            $this->commitScope();
            return ['status' => $stmt->rowCount() > 0 ? 'EXTRACTED' : 'UNCHANGED', 'extraction_id' => $stored['extraction_id']];
        } catch (\Throwable $error) {
            if ($this->transactionScopes !== []) {
                $this->rollbackScope();
            }
            throw $error;
        }
    }

    /** Append a human review decision; prior decisions remain immutable. */
    public function reviewDocumentExtraction(string $reviewId, string $extractionId, string $decision, string $reviewerId, string $reason, array $evidence = []): void
    {
        $allowed = ['ACCEPTED_FOR_STRUCTURING','REJECTED','NEEDS_REVISION','DEFERRED'];
        if (!in_array($decision, $allowed, true) || trim($reviewId) === '' || trim($reviewerId) === '' || trim($reason) === '') {
            throw new InvalidArgumentException('A valid review ID, decision, reviewer and reason are required');
        }
        $now = gmdate('Y-m-d\\TH:i:s\\Z');
        $this->begin();
        try {
            $stmt = $this->pdo->prepare('INSERT INTO memory_document_extraction_reviews (review_id,extraction_id,decision,reviewer_id,reason,evidence_json,reviewed_at) VALUES (:id,:extraction,:decision,:reviewer,:reason,:evidence,:at)');
            $stmt->execute([
                ':id' => $reviewId, ':extraction' => $extractionId, ':decision' => $decision,
                ':reviewer' => $reviewerId, ':reason' => $reason,
                ':evidence' => self::encodeCanonical($evidence), ':at' => $now,
            ]);
            $this->event('MEMORY_DOCUMENT_EXTRACTION_REVIEWED', 'memory_document_extraction', $extractionId, $now, $reviewerId, $reason, [
                'review_id' => $reviewId, 'decision' => $decision,
            ]);
            $this->commitScope();
        } catch (\Throwable $error) {
            if ($this->transactionScopes !== []) {
                $this->rollbackScope();
            }
            throw $error;
        }
    }



    /** @return list<array<string,mixed>> Append-only human review history for one extraction. */
    public function listDocumentExtractionReviews(string $extractionId): array
    {
        if (trim($extractionId) === '') {
            throw new InvalidArgumentException('Extraction ID is required');
        }
        $stmt = $this->pdo->prepare(
            'SELECT review_id,extraction_id,decision,reviewer_id,reason,evidence_json,reviewed_at
             FROM memory_document_extraction_reviews
             WHERE extraction_id=:id
             ORDER BY rowid'
        );
        $stmt->execute([':id' => $extractionId]);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['evidence'] = json_decode($row['evidence_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($row['evidence_json']);
        }
        return $rows;
    }

    /** @return list<array<string,mixed>> Current immutable document snapshots for explicit extraction runs. */
    public function listCurrentDocumentsForExtraction(int $limit = 5000): array
    {
        $limit = max(1, min(20000, $limit));
        $stmt = $this->pdo->query(
            'SELECT d.document_id,d.source_path,d.document_type,d.title,d.current_version AS version_no,
                    v.content_sha256,v.content_text
             FROM memory_documents d
             JOIN memory_document_versions v
               ON v.document_id=d.document_id AND v.version_no=d.current_version
             ORDER BY d.source_path
             LIMIT ' . $limit
        );
        return $stmt->fetchAll();
    }

    /** @return list<array<string,mixed>> */
    public function listDocumentExtractions(string $documentId, ?int $version = null): array
    {
        $sql = 'SELECT * FROM memory_document_extractions WHERE document_id=:document';
        $params = [':document' => $documentId];
        if ($version !== null) {
            $sql .= ' AND document_version=:version';
            $params[':version'] = $version;
        }
        $sql .= ' ORDER BY document_version,start_byte,extraction_id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['heading_path'] = json_decode($row['heading_path_json'], true, 512, JSON_THROW_ON_ERROR);
            $row['payload'] = json_decode($row['payload_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($row['heading_path_json'], $row['payload_json']);
        }
        return $rows;
    }


    /**
     * Persist a structured algorithm/skill candidate from reviewed, exact source spans.
     * This operation never promotes the candidate into memory_algorithms or memory_skills.
     */
    public function storeStructuredCandidate(array $candidate): array
    {
        foreach (['candidate_id','document_id','document_version','profile_key','profile_version','parser_key','parser_version','source_content_sha256','fields'] as $field) {
            if (!array_key_exists($field, $candidate)) {
                throw new InvalidArgumentException('Missing structured candidate field: ' . $field);
            }
        }
        if (!is_array($candidate['fields']) || $candidate['fields'] === []) {
            throw new InvalidArgumentException('Structured candidate must contain at least one reviewed field');
        }
        if (($candidate['candidate_status'] ?? 'CANDIDATE') !== 'CANDIDATE') {
            throw new InvalidArgumentException('Structured candidates must remain CANDIDATE');
        }

        $document = $this->getDocument((string) $candidate['document_id'], (int) $candidate['document_version']);
        if ($document === null || !hash_equals((string) $document['content_sha256'], (string) $candidate['source_content_sha256'])) {
            throw new InvalidArgumentException('Structured candidate source version/hash mismatch');
        }
        $profile = $this->pdo->prepare('SELECT 1 FROM memory_structuring_profiles WHERE profile_key=:key AND profile_version=:version');
        $profile->execute([':key' => $candidate['profile_key'], ':version' => $candidate['profile_version']]);
        if (!$profile->fetchColumn()) {
            throw new InvalidArgumentException('Unknown structured candidate profile');
        }

        $fieldRows = [];
        foreach ($candidate['fields'] as $field) {
            foreach (['field_key','occurrence_index','extraction_id','value_kind','value_text','value_sha256'] as $required) {
                if (!array_key_exists($required, $field)) {
                    throw new InvalidArgumentException('Missing structured candidate field value: ' . $required);
                }
            }
            $definition = $this->pdo->prepare(
                'SELECT value_kind FROM memory_structuring_field_definitions
                 WHERE profile_key=:profile AND profile_version=:version AND field_key=:field'
            );
            $definition->execute([
                ':profile' => $candidate['profile_key'],
                ':version' => $candidate['profile_version'],
                ':field' => $field['field_key'],
            ]);
            $valueKind = $definition->fetchColumn();
            if ($valueKind === false || $valueKind !== $field['value_kind']) {
                throw new InvalidArgumentException('Structured field is not defined by the selected profile');
            }
            $extractionQuery = $this->pdo->prepare(
                'SELECT * FROM memory_document_extractions
                 WHERE extraction_id=:id AND document_id=:document AND document_version=:version'
            );
            $extractionQuery->execute([
                ':id' => $field['extraction_id'],
                ':document' => $candidate['document_id'],
                ':version' => (int) $candidate['document_version'],
            ]);
            $extraction = $extractionQuery->fetch();
            if (!$extraction || !hash_equals((string) $candidate['source_content_sha256'], (string) $extraction['source_content_sha256'])) {
                throw new InvalidArgumentException('Structured field extraction provenance mismatch');
            }
            $reviewQuery = $this->pdo->prepare(
                'SELECT decision FROM memory_document_extraction_reviews
                 WHERE extraction_id=:id ORDER BY rowid DESC LIMIT 1'
            );
            $reviewQuery->execute([':id' => $field['extraction_id']]);
            if ($reviewQuery->fetchColumn() !== 'ACCEPTED_FOR_STRUCTURING') {
                throw new InvalidArgumentException('Structured fields require latest human review acceptance');
            }
            $sourceText = (string) preg_replace(
                '/\A[ \t]{0,3}#{1,6}[ \t]+[^\r\n]*(?:\r\n|\n|\r)?/u',
                '',
                (string) $extraction['extracted_text'],
                1
            );
            if ($sourceText !== (string) $field['value_text']
                || !hash_equals(hash('sha256', $sourceText), (string) $field['value_sha256'])) {
                throw new InvalidArgumentException('Structured field value differs from reviewed source extraction');
            }
            $fieldRows[] = array_merge($field, [
                'heading_path' => json_decode((string) $extraction['heading_path_json'], true, 512, JSON_THROW_ON_ERROR),
            ]);
        }

        $now = gmdate('Y-m-d\TH:i:s\Z');
        $completeness = self::encodeCanonical($candidate['completeness'] ?? []);
        $this->begin();
        try {
            // Recheck the latest human decision inside the write transaction to
            // prevent a review change between preflight validation and persistence.
            $latestReview = $this->pdo->prepare(
                'SELECT decision FROM memory_document_extraction_reviews
                 WHERE extraction_id=:id ORDER BY rowid DESC LIMIT 1'
            );
            foreach ($fieldRows as $field) {
                $latestReview->execute([':id' => $field['extraction_id']]);
                if ($latestReview->fetchColumn() !== 'ACCEPTED_FOR_STRUCTURING') {
                    throw new InvalidArgumentException('A source section review changed before candidate persistence');
                }
            }

            $existingCandidate = $this->pdo->prepare(
                'SELECT candidate_id,candidate_revision,source_content_sha256,completeness_json,profile_key,profile_version,parser_key,parser_version
                 FROM memory_structured_candidates WHERE candidate_id=:id'
            );
            $existingCandidate->execute([':id' => $candidate['candidate_id']]);
            $storedCandidate = $existingCandidate->fetch();
            $isNewCandidate = !$storedCandidate;
            if ($isNewCandidate) {
                $revisionQuery = $this->pdo->prepare(
                    'SELECT COALESCE(MAX(candidate_revision),0)+1
                     FROM memory_structured_candidates
                     WHERE document_id=:document AND document_version=:version
                       AND profile_key=:profile AND profile_version=:profile_version'
                );
                $revisionQuery->execute([
                    ':document' => $candidate['document_id'], ':version' => (int) $candidate['document_version'],
                    ':profile' => $candidate['profile_key'], ':profile_version' => $candidate['profile_version'],
                ]);
                $candidateRevision = (int) $revisionQuery->fetchColumn();
                $insert = $this->pdo->prepare(
                    'INSERT INTO memory_structured_candidates
                     (candidate_id,document_id,document_version,candidate_revision,profile_key,profile_version,parser_key,parser_version,source_content_sha256,candidate_status,completeness_json,created_at)
                     VALUES (:id,:document,:version,:revision,:profile,:profile_version,:parser,:parser_version,:source_hash,:status,:completeness,:created)'
                );
                $insert->execute([
                    ':id' => $candidate['candidate_id'], ':document' => $candidate['document_id'],
                    ':version' => (int) $candidate['document_version'], ':revision' => $candidateRevision,
                    ':profile' => $candidate['profile_key'], ':profile_version' => $candidate['profile_version'],
                    ':parser' => $candidate['parser_key'], ':parser_version' => $candidate['parser_version'],
                    ':source_hash' => $candidate['source_content_sha256'], ':status' => 'CANDIDATE',
                    ':completeness' => $completeness, ':created' => $now,
                ]);
            } else {
                if (!hash_equals((string) $storedCandidate['source_content_sha256'], (string) $candidate['source_content_sha256'])
                    || !hash_equals((string) $storedCandidate['completeness_json'], $completeness)
                    || $storedCandidate['profile_key'] !== $candidate['profile_key']
                    || $storedCandidate['profile_version'] !== $candidate['profile_version']
                    || $storedCandidate['parser_key'] !== $candidate['parser_key']
                    || $storedCandidate['parser_version'] !== $candidate['parser_version']) {
                    throw new RuntimeException('Structured candidate identity collision or inconsistent duplicate');
                }
            }

            foreach ($fieldRows as $field) {
                $fieldId = 'scf-' . substr(hash('sha256', implode("\0", [
                    $candidate['candidate_id'], $field['field_key'], (string) $field['occurrence_index'], $field['extraction_id'],
                ])), 0, 40);
                $fieldInsert = $this->pdo->prepare(
                    'INSERT OR IGNORE INTO memory_structured_candidate_fields
                     (candidate_field_id,candidate_id,field_key,occurrence_index,extraction_id,heading_path_json,value_kind,value_text,value_sha256,created_at)
                     VALUES (:id,:candidate,:field,:occurrence,:extraction,:heading_path,:kind,:text,:hash,:created)'
                );
                $fieldInsert->execute([
                    ':id' => $fieldId, ':candidate' => $candidate['candidate_id'],
                    ':field' => $field['field_key'], ':occurrence' => (int) $field['occurrence_index'],
                    ':extraction' => $field['extraction_id'],
                    ':heading_path' => self::encodeCanonical($field['heading_path'] ?? []),
                    ':kind' => $field['value_kind'], ':text' => $field['value_text'],
                    ':hash' => $field['value_sha256'], ':created' => $now,
                ]);
                $verify = $this->pdo->prepare(
                    'SELECT extraction_id,value_kind,value_text,value_sha256,heading_path_json
                     FROM memory_structured_candidate_fields
                     WHERE candidate_id=:candidate AND field_key=:field AND occurrence_index=:occurrence'
                );
                $verify->execute([
                    ':candidate' => $candidate['candidate_id'], ':field' => $field['field_key'],
                    ':occurrence' => (int) $field['occurrence_index'],
                ]);
                $storedField = $verify->fetch();
                $expectedHeadingPath = self::encodeCanonical($field['heading_path'] ?? []);
                if (!$storedField
                    || $storedField['extraction_id'] !== $field['extraction_id']
                    || $storedField['value_kind'] !== $field['value_kind']
                    || $storedField['value_text'] !== $field['value_text']
                    || !hash_equals((string) $storedField['value_sha256'], (string) $field['value_sha256'])
                    || $storedField['heading_path_json'] !== $expectedHeadingPath) {
                    throw new RuntimeException('Structured candidate field collision or inconsistent duplicate');
                }
            }
            if ($isNewCandidate) {
                $this->event('MEMORY_STRUCTURED_CANDIDATE_CREATED', 'memory_structured_candidate', (string) $candidate['candidate_id'], $now, 'algorithm-passport-structurer', 'reviewed_source_spans_structured', [
                    'document_id' => $candidate['document_id'],
                    'document_version' => (int) $candidate['document_version'],
                    'profile_key' => $candidate['profile_key'],
                    'profile_version' => $candidate['profile_version'],
                    'field_count' => count($fieldRows),
                    'candidate_status' => 'CANDIDATE',
                ]);
            }
            $this->commitScope();
        } catch (\Throwable $error) {
            if ($this->transactionScopes !== []) {
                $this->rollbackScope();
            }
            throw $error;
        }
        $revisionLookup = $this->pdo->prepare('SELECT candidate_revision FROM memory_structured_candidates WHERE candidate_id=:id');
        $revisionLookup->execute([':id' => $candidate['candidate_id']]);
        return [
            'status' => $isNewCandidate ? 'STRUCTURED_CANDIDATE_CREATED' : 'UNCHANGED',
            'candidate_id' => $candidate['candidate_id'],
            'candidate_revision' => (int) $revisionLookup->fetchColumn(),
        ];
    }

    /** Read one immutable structured candidate with its ordered fields. */
    public function getStructuredCandidate(string $candidateId): ?array
    {
        $query = $this->pdo->prepare('SELECT * FROM memory_structured_candidates WHERE candidate_id=:id');
        $query->execute([':id' => $candidateId]);
        $candidate = $query->fetch();
        if (!$candidate) {
            return null;
        }
        $candidate['completeness'] = json_decode($candidate['completeness_json'], true, 512, JSON_THROW_ON_ERROR);
        unset($candidate['completeness_json']);
        $fields = $this->pdo->prepare(
            'SELECT * FROM memory_structured_candidate_fields
             WHERE candidate_id=:id ORDER BY field_key,occurrence_index'
        );
        $fields->execute([':id' => $candidateId]);
        $candidate['fields'] = $fields->fetchAll();
        foreach ($candidate['fields'] as &$field) {
            $field['heading_path'] = json_decode($field['heading_path_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($field['heading_path_json']);
        }
        return $candidate;
    }

    /** Persist an append-only summary of one repository ingestion run. */
    public function recordDocumentIngestionRun(array $run): void
    {
        foreach (['run_id', 'started_at', 'completed_at', 'status', 'manifest_hash'] as $field) {
            if (!is_string($run[$field] ?? null) || trim($run[$field]) === '') {
                throw new InvalidArgumentException('Ingestion run field required: ' . $field);
            }
        }
        $stmt = $this->pdo->prepare(
            'INSERT INTO memory_document_ingestion_runs
             (run_id,started_at,completed_at,status,manifest_hash,scanned_count,imported_count,unchanged_count,failed_count,roots_json,report_json)
             VALUES (:id,:started,:completed,:status,:manifest,:scanned,:imported,:unchanged,:failed,:roots,:report)'
        );
        $stmt->execute([
            ':id' => $run['run_id'], ':started' => $run['started_at'], ':completed' => $run['completed_at'],
            ':status' => $run['status'], ':manifest' => $run['manifest_hash'],
            ':scanned' => (int) ($run['scanned_count'] ?? 0), ':imported' => (int) ($run['imported_count'] ?? 0),
            ':unchanged' => (int) ($run['unchanged_count'] ?? 0), ':failed' => (int) ($run['failed_count'] ?? 0),
            ':roots' => self::encodeCanonical($run['roots'] ?? []), ':report' => self::encodeCanonical($run['report'] ?? []),
        ]);
        $this->event('MEMORY_DOCUMENT_INGESTION_COMPLETED', 'memory_document_ingestion_run', (string) $run['run_id'], (string) $run['completed_at'], 'document-importer', 'repository_ingestion_run', [
            'status' => $run['status'], 'manifest_hash' => $run['manifest_hash'],
            'scanned_count' => $run['scanned_count'] ?? 0, 'imported_count' => $run['imported_count'] ?? 0,
            'unchanged_count' => $run['unchanged_count'] ?? 0, 'failed_count' => $run['failed_count'] ?? 0,
        ]);
    }

    /** @return list<array<string,mixed>> */
    public function searchDocuments(string $query, ?string $documentType = null, int $limit = 50): array
    {
        $limit = max(1, min(500, $limit));
        $sql = 'SELECT d.document_id,d.source_path,d.document_type,d.title,d.current_version,v.content_sha256,v.byte_count,v.line_count
                FROM memory_documents d JOIN memory_document_versions v
                ON v.document_id=d.document_id AND v.version_no=d.current_version
                WHERE (d.title LIKE :query OR d.source_path LIKE :query OR v.content_text LIKE :query)';
        $params = [':query' => '%' . $query . '%'];
        if ($documentType !== null) {
            $sql .= ' AND d.document_type=:type';
            $params[':type'] = $documentType;
        }
        $sql .= ' ORDER BY d.source_path LIMIT ' . $limit;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getDocument(string $documentId, ?int $version = null): ?array
    {
        $sql = 'SELECT d.*,v.version_no,v.source_id,v.repository_ref,v.repository_blob_sha,v.content_sha256,v.content_text,v.byte_count,v.line_count,v.identity_json,v.metadata_json,v.imported_at,v.importer_version
                FROM memory_documents d JOIN memory_document_versions v ON v.document_id=d.document_id
                WHERE d.document_id=:id';
        if ($version === null) {
            $sql .= ' AND v.version_no=d.current_version';
        } else {
            $sql .= ' AND v.version_no=:version';
        }
        $stmt = $this->pdo->prepare($sql);
        $params = [':id' => $documentId];
        if ($version !== null) {
            $params[':version'] = $version;
        }
        $stmt->execute($params);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['identity'] = json_decode($row['identity_json'], true, 512, JSON_THROW_ON_ERROR);
        $row['metadata'] = json_decode($row['metadata_json'], true, 512, JSON_THROW_ON_ERROR);
        unset($row['identity_json'], $row['metadata_json']);
        return $row;
    }

    /** @return list<array<string,mixed>> */
    public function listRecords(string $recordType, ?string $status = null, int $limit = 500): array
    {
        $limit = max(1, min(5000, $limit));
        $sql = 'SELECT r.record_id,r.record_type,r.logical_key,r.title,r.lifecycle_status,r.current_version,n.namespace_key,v.content_json,v.content_hash
                FROM memory_records r JOIN memory_namespaces n ON n.namespace_id=r.namespace_id
                JOIN memory_record_versions v ON v.record_id=r.record_id AND v.version_no=r.current_version
                WHERE r.record_type=:type';
        $params = [':type' => $recordType];
        if ($status !== null) {
            $sql .= ' AND r.lifecycle_status=:status';
            $params[':status'] = $status;
        }
        $sql .= ' ORDER BY r.created_at,r.record_id LIMIT ' . $limit;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['content'] = json_decode($row['content_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($row['content_json']);
        }
        unset($row);
        return $rows;
    }

    /** @return list<array<string,mixed>> */
    public function recentEpisodes(int $limit = 10): array
    {
        $limit = max(1, min(5000, $limit));
        $stmt = $this->pdo->query('SELECT * FROM memory_episodes ORDER BY occurred_at DESC, rowid DESC LIMIT ' . $limit);
        $rows = array_reverse($stmt->fetchAll());
        foreach ($rows as &$row) {
            $row['payload'] = json_decode($row['payload_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($row['payload_json']);
        }
        unset($row);
        return $rows;
    }

    /** @return list<array<string,mixed>> */
    public function allEpisodes(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM memory_episodes ORDER BY occurred_at,rowid');
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['payload'] = json_decode($row['payload_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($row['payload_json']);
        }
        unset($row);
        return $rows;
    }

    /** @return list<array<string,mixed>> */
    public function episodesByContextHash(string $hash): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM memory_episodes WHERE context_hash=:hash ORDER BY occurred_at,rowid');
        $stmt->execute([':hash' => $hash]);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['payload'] = json_decode($row['payload_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($row['payload_json']);
        }
        unset($row);
        return $rows;
    }

    /** @return list<array<string,mixed>> */
    public function episodesByTag(string $tag): array
    {
        $rows = $this->allEpisodes();
        return array_values(array_filter($rows, static fn (array $row): bool => ($row['payload']['tag'] ?? '') === $tag));
    }

    public function episodeCount(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM memory_episodes')->fetchColumn();
    }

    private function insertTypedProjection(string $recordId, string $type, array $content): void
    {
        if ($type === 'concept') {
            $stmt = $this->pdo->prepare('INSERT INTO memory_concepts (record_id,canonical_label,definition,language_code) VALUES (:id,:label,:definition,:language)');
            $stmt->execute([':id' => $recordId, ':label' => (string) ($content['canonical_label'] ?? $content['label'] ?? ''), ':definition' => (string) ($content['definition'] ?? ''), ':language' => (string) ($content['language_code'] ?? 'und')]);
        } elseif ($type === 'fact') {
            $stmt = $this->pdo->prepare('INSERT INTO memory_facts (record_id,subject_key,predicate_key,object_json,truth_status,valid_from,valid_until) VALUES (:id,:subject,:predicate,:object,:status,:from,:until)');
            $stmt->execute([':id' => $recordId, ':subject' => (string) ($content['subject_key'] ?? ''), ':predicate' => (string) ($content['predicate_key'] ?? ''), ':object' => self::encodeCanonical(is_array($content['object'] ?? null) ? $content['object'] : ['value' => $content['object'] ?? null]), ':status' => (string) ($content['truth_status'] ?? 'unverified'), ':from' => $content['valid_from'] ?? null, ':until' => $content['valid_until'] ?? null]);
        } elseif ($type === 'rule') {
            $stmt = $this->pdo->prepare('INSERT INTO memory_rules (record_id,rule_expression,conditions_json,verification_status,scope_json) VALUES (:id,:expression,:conditions,:verification,:scope)');
            $stmt->execute([':id' => $recordId, ':expression' => (string) ($content['rule'] ?? $content['rule_expression'] ?? ''), ':conditions' => self::encodeCanonical(is_array($content['conditions'] ?? null) ? $content['conditions'] : ['text' => (string) ($content['conditions'] ?? '')]), ':verification' => (string) ($content['verification_status'] ?? 'pending'), ':scope' => self::encodeCanonical(is_array($content['scope'] ?? null) ? $content['scope'] : ['boundary' => (string) ($content['scope'] ?? $content['boundary'] ?? '')])]);
        } elseif ($type === 'algorithm') {
            $stmt = $this->pdo->prepare('INSERT INTO memory_algorithms (record_id,algorithm_key,input_contract_json,operation_steps_json,output_contract_json,verification_status) VALUES (:id,:key,:input,:steps,:output,:verification)');
            $stmt->execute([':id' => $recordId, ':key' => (string) ($content['algorithm_key'] ?? $recordId), ':input' => self::encodeCanonical($content['input_contract'] ?? []), ':steps' => self::encodeCanonical($content['steps'] ?? $content['operation_steps'] ?? []), ':output' => self::encodeCanonical($content['output_contract'] ?? []), ':verification' => (string) ($content['verification_status'] ?? 'candidate')]);
        } elseif ($type === 'skill') {
            $stmt = $this->pdo->prepare('INSERT INTO memory_skills (record_id,skill_key,skill_version,skill_spec_json,lifecycle_status) VALUES (:id,:key,:version,:spec,:status)');
            $stmt->execute([':id' => $recordId, ':key' => (string) ($content['skill_key'] ?? $recordId), ':version' => (string) ($content['version'] ?? '1'), ':spec' => self::encodeCanonical($content), ':status' => (string) ($content['status'] ?? 'candidate')]);
        }
    }


    private function updateTypedProjection(string $recordId, string $type, array $content): void
    {
        if ($type === 'concept') {
            $stmt = $this->pdo->prepare('UPDATE memory_concepts SET canonical_label=:label,definition=:definition,language_code=:language WHERE record_id=:id');
            $stmt->execute([':label' => (string) ($content['canonical_label'] ?? $content['label'] ?? ''), ':definition' => (string) ($content['definition'] ?? ''), ':language' => (string) ($content['language_code'] ?? 'und'), ':id' => $recordId]);
        } elseif ($type === 'fact') {
            $stmt = $this->pdo->prepare('UPDATE memory_facts SET subject_key=:subject,predicate_key=:predicate,object_json=:object,truth_status=:status,valid_from=:from,valid_until=:until WHERE record_id=:id');
            $stmt->execute([':subject' => (string) ($content['subject_key'] ?? ''), ':predicate' => (string) ($content['predicate_key'] ?? ''), ':object' => self::encodeCanonical($content['object'] ?? []), ':status' => (string) ($content['truth_status'] ?? 'unverified'), ':from' => $content['valid_from'] ?? null, ':until' => $content['valid_until'] ?? null, ':id' => $recordId]);
        } elseif ($type === 'rule') {
            $stmt = $this->pdo->prepare('UPDATE memory_rules SET rule_expression=:expression,conditions_json=:conditions,verification_status=:verification,scope_json=:scope WHERE record_id=:id');
            $stmt->execute([':expression' => (string) ($content['rule'] ?? $content['rule_expression'] ?? ''), ':conditions' => self::encodeCanonical(is_array($content['conditions'] ?? null) ? $content['conditions'] : ['text' => (string) ($content['conditions'] ?? '')]), ':verification' => (string) ($content['verification_status'] ?? $content['status'] ?? 'pending'), ':scope' => self::encodeCanonical(is_array($content['scope'] ?? null) ? $content['scope'] : ['boundary' => (string) ($content['scope'] ?? $content['boundary'] ?? '')]), ':id' => $recordId]);
        } elseif ($type === 'algorithm') {
            $stmt = $this->pdo->prepare('UPDATE memory_algorithms SET algorithm_key=:key,input_contract_json=:input,operation_steps_json=:steps,output_contract_json=:output,verification_status=:verification WHERE record_id=:id');
            $stmt->execute([':key' => (string) ($content['algorithm_key'] ?? $recordId), ':input' => self::encodeCanonical($content['input_contract'] ?? []), ':steps' => self::encodeCanonical($content['steps'] ?? $content['operation_steps'] ?? []), ':output' => self::encodeCanonical($content['output_contract'] ?? []), ':verification' => (string) ($content['verification_status'] ?? 'candidate'), ':id' => $recordId]);
        } elseif ($type === 'skill') {
            $stmt = $this->pdo->prepare('UPDATE memory_skills SET skill_key=:key,skill_version=:version,skill_spec_json=:spec,lifecycle_status=:status WHERE record_id=:id');
            $stmt->execute([':key' => (string) ($content['skill_key'] ?? $recordId), ':version' => (string) ($content['version'] ?? '1'), ':spec' => self::encodeCanonical($content), ':status' => (string) ($content['status'] ?? 'candidate'), ':id' => $recordId]);
        }
    }

    public function hasEpisode(string $episodeId): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM memory_episodes WHERE episode_id=:id');
        $stmt->execute([':id' => $episodeId]);
        return $stmt->fetchColumn() !== false;
    }

    private function ensureNamespace(string $key, string $description, string $createdAt): int
    {
        $stmt = $this->pdo->prepare('INSERT OR IGNORE INTO memory_namespaces (namespace_key,description,created_at) VALUES (:key,:description,:created)');
        $stmt->execute([':key' => $key, ':description' => $description, ':created' => $createdAt]);
        $query = $this->pdo->prepare('SELECT namespace_id FROM memory_namespaces WHERE namespace_key=:key');
        $query->execute([':key' => $key]);
        $id = $query->fetchColumn();
        if ($id === false) {
            throw new RuntimeException('Cannot resolve memory namespace: ' . $key);
        }
        return (int) $id;
    }

    private function insertVersion(string $recordId, int $version, string $json, string $hash, string $status, string $createdAt, string $actor, string $reason): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO memory_record_versions (record_id,version_no,content_json,content_hash,lifecycle_status,created_at,created_by,change_reason)
             VALUES (:id,:version,:json,:hash,:status,:created,:actor,:reason)'
        );
        $stmt->execute([
            ':id' => $recordId, ':version' => $version, ':json' => $json, ':hash' => $hash,
            ':status' => $status, ':created' => $createdAt, ':actor' => $actor, ':reason' => $reason,
        ]);
    }

    private function event(string $type, string $entityType, string $entityId, string $at, string $actor, string $reason, array $payload): void
    {
        $json = self::encodeCanonical($payload);
        $stmt = $this->pdo->prepare(
            'INSERT INTO memory_events (event_id,event_type,entity_type,entity_id,occurred_at,actor_id,reason,payload_json,payload_hash)
             VALUES (:id,:type,:entity_type,:entity_id,:at,:actor,:reason,:payload,:hash)'
        );
        $stmt->execute([
            ':id' => bin2hex(random_bytes(16)), ':type' => $type, ':entity_type' => $entityType,
            ':entity_id' => $entityId, ':at' => $at, ':actor' => $actor, ':reason' => $reason,
            ':payload' => $json, ':hash' => hash('sha256', $json),
        ]);
    }

    private function begin(): void
    {
        if (!$this->pdo->inTransaction()) {
            if ($this->transactionScopes !== []) {
                throw new RuntimeException('MEMORY_TRANSACTION_SCOPE_WITHOUT_SQLITE_TRANSACTION');
            }
            $this->pdo->beginTransaction();
            $this->transactionScopes[] = ['kind' => 'transaction'];
            return;
        }

        if ($this->transactionScopes === []) {
            throw new RuntimeException('MEMORY_UNMANAGED_EXTERNAL_TRANSACTION_FORBIDDEN');
        }

        $name = 'memory_sp_' . (++$this->savepointSequence);
        $this->pdo->exec('SAVEPOINT ' . $name);
        $this->transactionScopes[] = ['kind' => 'savepoint', 'name' => $name];
    }

    private function commitScope(): void
    {
        if ($this->transactionScopes === []) {
            throw new RuntimeException('MEMORY_TRANSACTION_SCOPE_MISSING_ON_COMMIT');
        }
        $scope = $this->transactionScopes[array_key_last($this->transactionScopes)];
        if ($scope['kind'] === 'transaction') {
            if (!$this->pdo->commit()) {
                throw new RuntimeException('MEMORY_ROOT_COMMIT_RETURNED_FALSE');
            }
        } else {
            $this->pdo->exec('RELEASE SAVEPOINT ' . $scope['name']);
        }
        array_pop($this->transactionScopes);
    }

    private function rollbackScope(): void
    {
        if ($this->transactionScopes === []) {
            throw new RuntimeException('MEMORY_TRANSACTION_SCOPE_MISSING_ON_ROLLBACK');
        }
        $scope = $this->transactionScopes[array_key_last($this->transactionScopes)];
        if ($scope['kind'] === 'transaction') {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
        } elseif ($this->pdo->inTransaction()) {
            $this->pdo->exec('ROLLBACK TO SAVEPOINT ' . $scope['name']);
            $this->pdo->exec('RELEASE SAVEPOINT ' . $scope['name']);
        }
        array_pop($this->transactionScopes);
    }

    public static function encodeCanonical(mixed $value): string
    {
        return json_encode(
            self::normalize($value),
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION
        );
    }

    private static function normalize(mixed $value): mixed
    {
        if (!is_array($value)) {
            if (is_object($value) || is_resource($value)) {
                throw new InvalidArgumentException('Memory payload supports arrays and scalar values only');
            }
            return $value;
        }
        if (array_is_list($value)) {
            return array_map([self::class, 'normalize'], $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $child) {
            $value[$key] = self::normalize($child);
        }
        return $value;
    }
}
