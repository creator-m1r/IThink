<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use PDO;
use PDOException;
use Throwable;

/**
 * AL-186.57 — transactional SQL persistence for immutable knowledge snapshots.
 *
 * Requires MySQL/InnoDB and PDO. All SQL identifiers are fixed constants;
 * all caller-provided values are bound parameters.
 */
final class TransactionalKnowledgeSnapshotRepository
{
    public const VERSION = 'AL-186.57-PHP-0.1.0';

    private const SNAPSHOTS = 'ithink_knowledge_snapshots';
    private const EDGES = 'ithink_knowledge_dependency_edges';
    private const EVENTS = 'ithink_knowledge_snapshot_events';
    private const HEADS = 'ithink_knowledge_model_heads';
    private const OPERATIONS = 'ithink_knowledge_snapshot_operations';

    public function __construct(
        private PDO $pdo,
        private PersistentKnowledgeDependencyIndex $indexEngine
    ) {
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    }

    /**
     * Caller supplies a stable operation ID so retries are idempotent.
     * STARTED is committed before the snapshot transaction. A crash can
     * therefore leave a STARTED operation, which recovery must inspect.
     */
    public function commitSnapshot(
        string $modelId,
        int $revision,
        ?int $parentRevision,
        string $operationId,
        array $model,
        array $snapshot,
        array $dependencyIndex
    ): array {
        $inputIssue = $this->validateCommitInput(
            $modelId, $revision, $parentRevision, $operationId, $snapshot, $dependencyIndex
        );
        if ($inputIssue !== null) return $this->failure('INVALID_INPUT', $inputIssue);

        $verification = $this->indexEngine->verify($dependencyIndex, $model);
        if (!($verification['valid'] ?? false)) {
            return $this->failure('INDEX_VERIFICATION_FAILED', $verification);
        }
        if (($snapshot['status'] ?? null) !== 'RECONCILED'
            || (int)($snapshot['revision'] ?? 0) !== $revision
            || !is_array($snapshot['statuses'] ?? null)
            || !is_array($snapshot['active_fact_ids'] ?? null)) {
            return $this->failure('SNAPSHOT_INVALID', ['code'=>'SNAPSHOT_SCHEMA_OR_REVISION_INVALID']);
        }
        if ((int)($dependencyIndex['revision'] ?? 0) !== $revision) {
            return $this->failure('INDEX_REVISION_MISMATCH', ['code'=>'INDEX_REVISION_MISMATCH']);
        }

        $snapshotJson = $this->encode($snapshot);
        $snapshotFingerprint = hash('sha256', $snapshotJson);
        $indexJson = $this->encode($dependencyIndex);
        $modelJson = $this->encode($model);
        $events = is_array($snapshot['events'] ?? null) ? array_values($snapshot['events']) : [];
        foreach ($events as $event) {
            if (!is_array($event)) {
                return $this->failure('SNAPSHOT_INVALID', ['code'=>'SNAPSHOT_EVENT_INVALID']);
            }
        }
        $eventJson = array_map(fn(array $event): string => $this->encode($event), $events);
        $operationFingerprint = hash('sha256', $modelId."\0".$revision."\0".$parentRevision."\0"
            .$dependencyIndex['model_fingerprint']."\0".$dependencyIndex['index_fingerprint']."\0"
            .hash('sha256', $snapshotJson));

        $operationStartedByThisCall = false;
        try {
            $existing = $this->findOperation($operationId);
            if ($existing !== null) {
                if (!hash_equals((string)$existing['operation_fingerprint'], $operationFingerprint)) {
                    return $this->failure('OPERATION_ID_REUSED', ['code'=>'OPERATION_FINGERPRINT_MISMATCH']);
                }
                if (in_array($existing['status'], ['COMMITTED','RECOVERED_COMMITTED'], true)) {
                    return ['status'=>'ALREADY_COMMITTED','operation_id'=>$operationId,
                        'revision'=>(int)$existing['revision'],'idempotent'=>true,
                        'recovered'=>$existing['status']==='RECOVERED_COMMITTED'];
                }
                if ($existing['status'] === 'STARTED' || $existing['status'] === 'RECOVERY_REQUIRED') {
                    return ['status'=>'RECOVERY_REQUIRED','operation_id'=>$operationId,
                        'reason'=>'OPERATION_REQUIRES_RECOVERY_REVIEW'];
                }
                if ($existing['status'] === 'ABANDONED') {
                    return $this->failure('PREVIOUS_ATTEMPT_ABANDONED', ['operation_id'=>$operationId]);
                }
                if ($existing['status'] === 'FAILED') {
                    return $this->failure('PREVIOUS_ATTEMPT_FAILED', ['operation_id'=>$operationId]);
                }
            }

            $this->insertStartedOperation(
                $operationId, $modelId, $revision, $parentRevision, $operationFingerprint, $dependencyIndex
            );
            $operationStartedByThisCall = true;

            $this->pdo->beginTransaction();
            $this->ensureHeadRow($modelId);
            $head = $this->lockHead($modelId);
            $currentRevision = ($head === null || $head['current_revision'] === null)
                ? null : (int)$head['current_revision'];

            if ($parentRevision !== $currentRevision) {
                throw new \RuntimeException('PARENT_REVISION_MISMATCH');
            }
            if ($currentRevision !== null && $revision <= $currentRevision) {
                throw new \RuntimeException('REVISION_NOT_MONOTONIC');
            }

            $snapshotId = $modelId.':'.$revision;
            $this->insertSnapshot(
                $snapshotId, $modelId, $revision, $parentRevision, $snapshotJson,
                $modelJson, $indexJson, $dependencyIndex, $snapshotFingerprint
            );
            $this->insertEdges($snapshotId, $dependencyIndex);
            $this->insertEvents($snapshotId, $eventJson);
            $this->updateHead($modelId, $revision, $snapshotId);
            $this->markOperationCommitted($operationId, $snapshotId);
            $this->pdo->commit();

            return [
                'status'=>'COMMITTED',
                'operation_id'=>$operationId,
                'snapshot_id'=>$snapshotId,
                'revision'=>$revision,
                'parent_revision'=>$parentRevision,
                'model_fingerprint'=>$dependencyIndex['model_fingerprint'],
                'index_fingerprint'=>$dependencyIndex['index_fingerprint'],
                'events_written'=>count($eventJson),
                'transaction_committed'=>true,
            ];
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            $code = $error instanceof PDOException ? 'SQL_TRANSACTION_FAILED' : $error->getMessage();
            if ($operationStartedByThisCall) {
                $this->markOperationFailedBestEffort($operationId, $code);
            }
            return $this->failure('COMMIT_FAILED', ['code'=>$code]);
        }
    }

    public function loadSnapshot(string $modelId, int $revision): array
    {
        if (trim($modelId)==='' || $revision<1) {
            return $this->failure('INVALID_INPUT', ['code'=>'MODEL_OR_REVISION_INVALID']);
        }
        $stmt = $this->pdo->prepare(
            'SELECT snapshot_id, model_id, revision, parent_revision, snapshot_json, model_json, '
            .'dependency_index_json, snapshot_fingerprint, model_fingerprint, index_fingerprint '
            .'FROM '.self::SNAPSHOTS.' WHERE model_id = :model_id AND revision = :revision'
        );
        $stmt->execute(['model_id'=>$modelId,'revision'=>$revision]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return $this->failure('NOT_FOUND', ['code'=>'SNAPSHOT_NOT_FOUND']);

        try {
            $snapshot = $this->decode($row['snapshot_json']);
            $model = $this->decode($row['model_json']);
            $index = $this->decode($row['dependency_index_json']);
        } catch (Throwable) {
            return $this->failure('CORRUPT_SNAPSHOT', ['code'=>'JSON_DECODE_FAILED']);
        }

        $snapshotFingerprint = hash('sha256', $this->encode($snapshot));
        $snapshotPayloadMatches = is_string($row['snapshot_fingerprint'] ?? null)
            && hash_equals($row['snapshot_fingerprint'], $snapshotFingerprint);
        $verification = $this->indexEngine->verify($index, $model);
        if (!$snapshotPayloadMatches || !($verification['valid'] ?? false)
            || !hash_equals((string)$row['model_fingerprint'], (string)$index['model_fingerprint'])
            || !hash_equals((string)$row['index_fingerprint'], (string)$index['index_fingerprint'])) {
            return $this->failure('SNAPSHOT_INTEGRITY_FAILED', $verification);
        }

        return [
            'status'=>'LOADED',
            'snapshot_id'=>$row['snapshot_id'],
            'model_id'=>$row['model_id'],
            'revision'=>(int)$row['revision'],
            'parent_revision'=>$row['parent_revision'] === null ? null : (int)$row['parent_revision'],
            'snapshot'=>$snapshot,
            'model'=>$model,
            'dependency_index'=>$index,
            'verification'=>$verification,
        ];
    }

    public function loadCurrent(string $modelId): array
    {
        if (trim($modelId)==='') return $this->failure('INVALID_INPUT', ['code'=>'MODEL_ID_EMPTY']);
        $stmt = $this->pdo->prepare(
            'SELECT current_revision FROM '.self::HEADS.' WHERE model_id = :model_id'
        );
        $stmt->execute(['model_id'=>$modelId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row || $row['current_revision'] === null) {
            return $this->failure('NOT_FOUND', ['code'=>'CURRENT_SNAPSHOT_NOT_FOUND']);
        }
        return $this->loadSnapshot($modelId, (int)$row['current_revision']);
    }

    /**
     * Report incomplete STARTED operations. Never promotes or deletes one
     * automatically: operator policy must decide whether to retry or abandon.
     */
    public function inspectIncompleteOperations(string $modelId, int $limit = 100): array
    {
        $limit = max(1, min(1000, $limit));
        $stmt = $this->pdo->prepare(
            'SELECT operation_id, revision, status, failure_code, created_at '
            .'FROM '.self::OPERATIONS.' WHERE model_id = :model_id AND status = :status '
            .'ORDER BY created_at ASC LIMIT '.$limit
        );
        $stmt->execute(['model_id'=>$modelId,'status'=>'STARTED']);
        return ['status'=>'INSPECTED','operations'=>$stmt->fetchAll(PDO::FETCH_ASSOC)];
    }

    public function inspectRevisionChain(string $modelId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT revision, parent_revision, snapshot_id FROM '.self::SNAPSHOTS
            .' WHERE model_id = :model_id ORDER BY revision ASC'
        );
        $stmt->execute(['model_id'=>$modelId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $issues = [];
        $previous = null;
        foreach ($rows as $row) {
            $parent = $row['parent_revision'] === null ? null : (int)$row['parent_revision'];
            if ($parent !== $previous) {
                $issues[] = [
                    'code'=>'REVISION_CHAIN_BROKEN',
                    'revision'=>(int)$row['revision'],
                    'expected_parent_revision'=>$previous,
                    'actual_parent_revision'=>$parent,
                ];
            }
            $previous = (int)$row['revision'];
        }
        return ['status'=>$issues===[]?'CONSISTENT':'INCONSISTENT',
            'revision_count'=>count($rows),'issues'=>$issues];
    }

    private function validateCommitInput(
        string $modelId, int $revision, ?int $parentRevision, string $operationId,
        array $snapshot, array $index
    ): ?array {
        if (trim($modelId)==='' || trim($operationId)==='' || $revision<1
            || ($parentRevision !== null && $parentRevision<1)) {
            return ['code'=>'IDENTIFIER_OR_REVISION_INVALID'];
        }
        if ($parentRevision !== null && $parentRevision >= $revision) {
            return ['code'=>'PARENT_REVISION_NOT_OLDER'];
        }
        if (!is_string($index['model_fingerprint'] ?? null)
            || !is_string($index['index_fingerprint'] ?? null)
            || !is_array($index['index']['reverse_premise_dependents'] ?? null)) {
            return ['code'=>'INDEX_ARTIFACT_INVALID'];
        }
        return null;
    }

    private function findOperation(string $operationId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM '.self::OPERATIONS.' WHERE operation_id = :id');
        $stmt->execute(['id'=>$operationId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function insertStartedOperation(
        string $operationId, string $modelId, int $revision, ?int $parentRevision,
        string $fingerprint, array $index
    ): void {
        $stmt = $this->pdo->prepare(
            'INSERT INTO '.self::OPERATIONS
            .' (operation_id, model_id, revision, expected_parent_revision, expected_parent_known, operation_fingerprint, model_fingerprint, index_fingerprint, status)'
            .' VALUES (:id,:model,:revision,:parent,:parent_known,:fingerprint,:model_fp,:index_fp,:status)'
        );
        $stmt->execute([
            'id'=>$operationId,'model'=>$modelId,'revision'=>$revision,'parent'=>$parentRevision,'parent_known'=>1,'fingerprint'=>$fingerprint,
            'model_fp'=>$index['model_fingerprint'],'index_fp'=>$index['index_fingerprint'],'status'=>'STARTED'
        ]);
    }

    private function ensureHeadRow(string $modelId): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO '.self::HEADS.' (model_id, current_revision, current_snapshot_id)'
            .' VALUES (:model_id, NULL, NULL) ON DUPLICATE KEY UPDATE model_id = VALUES(model_id)'
        );
        $stmt->execute(['model_id'=>$modelId]);
    }

    private function lockHead(string $modelId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT current_revision, current_snapshot_id FROM '.self::HEADS
            .' WHERE model_id = :model_id FOR UPDATE'
        );
        $stmt->execute(['model_id'=>$modelId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function insertSnapshot(
        string $snapshotId, string $modelId, int $revision, ?int $parentRevision,
        string $snapshotJson, string $modelJson, string $indexJson, array $index,
        string $snapshotFingerprint
    ): void {
        $stmt = $this->pdo->prepare(
            'INSERT INTO '.self::SNAPSHOTS
            .' (snapshot_id, model_id, revision, parent_revision, snapshot_json, model_json, '
            .'dependency_index_json, snapshot_fingerprint, model_fingerprint, index_fingerprint)'
            .' VALUES (:id,:model,:revision,:parent,:snapshot,:model_json,:index_json,:snapshot_fp,:model_fp,:index_fp)'
        );
        $stmt->execute([
            'id'=>$snapshotId,'model'=>$modelId,'revision'=>$revision,'parent'=>$parentRevision,
            'snapshot'=>$snapshotJson,'model_json'=>$modelJson,'index_json'=>$indexJson,
            'snapshot_fp'=>$snapshotFingerprint,'model_fp'=>$index['model_fingerprint'],'index_fp'=>$index['index_fingerprint'],
        ]);
    }

    private function insertEdges(string $snapshotId, array $index): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO '.self::EDGES.' (snapshot_id,premise_id,conclusion_id,rule_id)'
            .' VALUES (:snapshot,:premise,:conclusion,:rule)'
        );
        $inserted = 0;
        foreach ($index['index']['reverse_premise_dependents'] as $premise=>$targets) {
            foreach ($targets as $conclusion=>$ruleIds) {
                foreach ($ruleIds as $ruleId) {
                    $stmt->execute([
                        'snapshot'=>$snapshotId,'premise'=>$premise,
                        'conclusion'=>$conclusion,'rule'=>$ruleId,
                    ]);
                    $inserted++;
                }
            }
        }
    }

    private function insertEvents(string $snapshotId, array $events): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO '.self::EVENTS.' (snapshot_id, event_ordinal, event_json)'
            .' VALUES (:snapshot,:ordinal,:event)'
        );
        foreach ($events as $i=>$eventJson) {
            $stmt->execute(['snapshot'=>$snapshotId,'ordinal'=>$i,'event'=>$eventJson]);
        }
    }

    private function updateHead(string $modelId, int $revision, string $snapshotId): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE '.self::HEADS.' SET current_revision = :revision, current_snapshot_id = :snapshot '
            .'WHERE model_id = :model_id'
        );
        $stmt->execute(['revision'=>$revision,'snapshot'=>$snapshotId,'model_id'=>$modelId]);
        if ($stmt->rowCount() !== 1) throw new \RuntimeException('MODEL_HEAD_UPDATE_FAILED');
    }

    private function markOperationCommitted(string $operationId, string $snapshotId): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE '.self::OPERATIONS.' SET status = :status, snapshot_id = :snapshot, '
            .'completed_at = CURRENT_TIMESTAMP WHERE operation_id = :id AND status = :started'
        );
        $stmt->execute([
            'status'=>'COMMITTED','snapshot'=>$snapshotId,'id'=>$operationId,'started'=>'STARTED'
        ]);
        if ($stmt->rowCount() !== 1) throw new \RuntimeException('OPERATION_STATE_TRANSITION_FAILED');
    }

    private function markOperationFailedBestEffort(string $operationId, string $code): void
    {
        try {
            $stmt = $this->pdo->prepare(
                'UPDATE '.self::OPERATIONS.' SET status = :failed, failure_code = :code, '
                .'completed_at = CURRENT_TIMESTAMP WHERE operation_id = :id AND status = :started'
            );
            $stmt->execute([
                'failed'=>'FAILED','code'=>substr($code,0,255),'id'=>$operationId,'started'=>'STARTED'
            ]);
        } catch (Throwable) {
            // Preserve the original transaction error; STARTED remains inspectable.
        }
    }

    private function encode(array $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            | JSON_THROW_ON_ERROR);
    }

    private function decode(string $json): array
    {
        $value = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($value)) throw new \RuntimeException('JSON_ROOT_NOT_OBJECT');
        return $value;
    }

    private function failure(string $status, array $details): array
    {
        return ['status'=>$status,'details'=>$details,'transaction_committed'=>false];
    }
}
