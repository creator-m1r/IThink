<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use PDO;
use Throwable;

/**
 * AL-186.58 — deterministic reconciliation of interrupted snapshot commits.
 *
 * The engine never infers success from a client response. It verifies the
 * durable snapshot, dependency edges, events, revision chain and model head.
 * All state transitions are serialized with row locks and audited.
 */
final class CrashRecoveryCommitReconciliationEngine
{
    public const VERSION = 'AL-186.58-PHP-0.1.0';

    private const SNAPSHOTS = 'ithink_knowledge_snapshots';
    private const EDGES = 'ithink_knowledge_dependency_edges';
    private const EVENTS = 'ithink_knowledge_snapshot_events';
    private const HEADS = 'ithink_knowledge_model_heads';
    private const OPERATIONS = 'ithink_knowledge_snapshot_operations';
    private const RECOVERY_EVENTS = 'ithink_knowledge_recovery_events';

    public function __construct(
        private PDO $pdo,
        private PersistentKnowledgeDependencyIndex $indexEngine
    ) {
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    }

    /**
     * Read-only assessment. No status is changed and no recovery event is
     * written. A caller may safely use this for dashboards and diagnostics.
     */
    public function inspectOperation(string $operationId): array
    {
        if (trim($operationId) === '') return $this->failure('INVALID_INPUT', 'OPERATION_ID_EMPTY');
        try {
            $operation = $this->fetchOperation($operationId, false);
            if ($operation === null) return $this->failure('NOT_FOUND', 'OPERATION_NOT_FOUND');
            return $this->assess($operation);
        } catch (Throwable $error) {
            return $this->failure('INSPECTION_FAILED', $this->safeCode($error));
        }
    }

    /**
     * Reconcile one operation. Only STARTED rows are candidates.
     *
     * Safe outcomes:
     * - ABANDONED: no snapshot exists and model head still equals expected parent.
     * - RECOVERED_COMMITTED: complete snapshot exists and is on current head lineage.
     * - RECOVERY_REQUIRED: evidence is contradictory, incomplete or unverifiable.
     *
     * RECOVERY_REQUIRED is deliberately terminal for automatic reconciliation.
     * A human/operator workflow must resolve it with additional evidence.
     */
    public function reconcileOperation(string $operationId): array
    {
        if (trim($operationId) === '') return $this->failure('INVALID_INPUT', 'OPERATION_ID_EMPTY');

        try {
            $this->pdo->beginTransaction();
            // Use the same lock order as AL-186.57 writers: model head first,
            // then operation row. This avoids a head↔operation lock inversion.
            $preview = $this->fetchOperation($operationId, false);
            if ($preview === null) {
                $this->pdo->rollBack();
                return $this->failure('NOT_FOUND', 'OPERATION_NOT_FOUND');
            }
            $head = $this->fetchHead((string)$preview['model_id'], true);
            $operation = $this->fetchOperation($operationId, true);
            if ($operation === null) {
                throw new \RuntimeException('OPERATION_DISAPPEARED_DURING_RECONCILIATION');
            }
            if ((string)$operation['model_id'] !== (string)$preview['model_id']) {
                throw new \RuntimeException('OPERATION_MODEL_CHANGED_DURING_RECONCILIATION');
            }
            if ($operation['status'] !== 'STARTED') {
                $this->pdo->commit();
                return [
                    'status'=>'NO_ACTION',
                    'operation_id'=>$operationId,
                    'operation_status'=>$operation['status'],
                    'reason'=>'OPERATION_NOT_STARTABLE_FOR_RECONCILIATION',
                ];
            }

            $assessment = $this->assess($operation, $head);
            $nextStatus = match ($assessment['status']) {
                'SAFE_TO_MARK_ABANDONED' => 'ABANDONED',
                'SAFE_TO_MARK_RECOVERED_COMMITTED' => 'RECOVERED_COMMITTED',
                default => 'RECOVERY_REQUIRED',
            };

            $details = [
                'assessment'=>$assessment,
                'from_status'=>'STARTED',
                'to_status'=>$nextStatus,
                'model_id'=>$operation['model_id'],
                'revision'=>(int)$operation['revision'],
                'expected_parent_revision'=>$operation['expected_parent_revision'] === null
                    ? null : (int)$operation['expected_parent_revision'],
            ];
            $detailsJson = $this->encode($details);

            $recoveredSnapshotId = $nextStatus === 'RECOVERED_COMMITTED'
                ? ((string)$operation['model_id'].':'.(int)$operation['revision']) : null;
            $update = $this->pdo->prepare(
                'UPDATE '.self::OPERATIONS.' SET status = :next_status, '
                .'snapshot_id = COALESCE(:snapshot_id, snapshot_id), completed_at = CURRENT_TIMESTAMP '
                .'WHERE operation_id = :operation_id AND status = :started'
            );
            $update->execute([
                'next_status'=>$nextStatus,'snapshot_id'=>$recoveredSnapshotId,
                'operation_id'=>$operationId,'started'=>'STARTED'
            ]);
            if ($update->rowCount() !== 1) {
                throw new \RuntimeException('OPERATION_STATE_CHANGED_DURING_RECONCILIATION');
            }

            $event = $this->pdo->prepare(
                'INSERT INTO '.self::RECOVERY_EVENTS
                .' (operation_id, model_id, revision, from_status, to_status, assessment_json) '
                .'VALUES (:operation_id,:model_id,:revision,:from_status,:to_status,:assessment)'
            );
            $event->execute([
                'operation_id'=>$operationId,
                'model_id'=>$operation['model_id'],
                'revision'=>$operation['revision'],
                'from_status'=>'STARTED',
                'to_status'=>$nextStatus,
                'assessment'=>$detailsJson,
            ]);

            $this->pdo->commit();
            return [
                'status'=>$nextStatus,
                'operation_id'=>$operationId,
                'assessment'=>$assessment,
                'recovery_event_written'=>true,
                'transaction_committed'=>true,
            ];
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            return $this->failure('RECONCILIATION_FAILED', $this->safeCode($error));
        }
    }

    /**
     * Reconcile a bounded batch of STARTED operations for one model.
     * Each operation uses its own transaction so one corrupt operation does
     * not prevent independent operations from being inspected.
     */
    public function reconcileModel(string $modelId, int $limit = 100): array
    {
        if (trim($modelId) === '') return $this->failure('INVALID_INPUT', 'MODEL_ID_EMPTY');
        $limit = max(1, min(500, $limit));
        try {
            $stmt = $this->pdo->prepare(
                'SELECT operation_id FROM '.self::OPERATIONS
                .' WHERE model_id = :model_id AND status = :status '
                .'ORDER BY created_at ASC LIMIT '.$limit
            );
            $stmt->execute(['model_id'=>$modelId,'status'=>'STARTED']);
            $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
            $results = [];
            foreach ($ids as $id) $results[] = $this->reconcileOperation((string)$id);
            $counts = ['ABANDONED'=>0,'RECOVERED_COMMITTED'=>0,'RECOVERY_REQUIRED'=>0,'ERROR'=>0];
            foreach ($results as $result) {
                $key = $result['status'] ?? 'ERROR';
                if (array_key_exists($key, $counts)) $counts[$key]++;
                elseif ($key !== 'NO_ACTION') $counts['ERROR']++;
            }
            return [
                'status'=>'BATCH_RECONCILED',
                'model_id'=>$modelId,
                'examined'=>count($ids),
                'counts'=>$counts,
                'results'=>$results,
            ];
        } catch (Throwable $error) {
            return $this->failure('BATCH_RECONCILIATION_FAILED', $this->safeCode($error));
        }
    }

    public function verifyOperationHistory(string $operationId): array
    {
        if (trim($operationId) === '') return $this->failure('INVALID_INPUT', 'OPERATION_ID_EMPTY');
        try {
            $stmt = $this->pdo->prepare(
                'SELECT recovery_event_id, from_status, to_status, assessment_json, created_at '
                .'FROM '.self::RECOVERY_EVENTS.' WHERE operation_id = :operation_id '
                .'ORDER BY recovery_event_id ASC'
            );
            $stmt->execute(['operation_id'=>$operationId]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $events = [];
            $previous = null;
            foreach ($rows as $row) {
                $assessment = json_decode((string)$row['assessment_json'], true, 512, JSON_THROW_ON_ERROR);
                if (!is_array($assessment)) {
                    return $this->failure('HISTORY_INVALID', 'RECOVERY_EVENT_NOT_OBJECT');
                }
                if ($previous !== null && $row['from_status'] !== $previous) {
                    return [
                        'status'=>'HISTORY_INCONSISTENT',
                        'operation_id'=>$operationId,
                        'issue'=>'RECOVERY_STATUS_CHAIN_BROKEN',
                        'events'=>$events,
                    ];
                }
                $events[] = [
                    'recovery_event_id'=>(int)$row['recovery_event_id'],
                    'from_status'=>$row['from_status'],
                    'to_status'=>$row['to_status'],
                    'assessment'=>$assessment,
                    'created_at'=>$row['created_at'],
                ];
                $previous = $row['to_status'];
            }
            return ['status'=>'HISTORY_VERIFIED','operation_id'=>$operationId,'events'=>$events];
        } catch (Throwable $error) {
            return $this->failure('HISTORY_VERIFICATION_FAILED', $this->safeCode($error));
        }
    }

    private function assess(array $operation, ?array $lockedHead = null): array
    {
        $modelId = (string)$operation['model_id'];
        $revision = (int)$operation['revision'];
        $parentKnown = (int)($operation['expected_parent_known'] ?? 0) === 1;
        if (!$parentKnown && $operation['status'] === 'STARTED') {
            return $this->assessment('RECOVERY_REQUIRED', 'LEGACY_EXPECTED_PARENT_UNKNOWN', [
                'operation_status'=>$operation['status'],
                'revision'=>$revision,
            ]);
        }
        $expectedParent = $parentKnown && $operation['expected_parent_revision'] !== null
            ? (int)$operation['expected_parent_revision'] : null;
        if ($revision < 1 || ($expectedParent !== null && $expectedParent >= $revision)) {
            return $this->assessment('RECOVERY_REQUIRED', 'OPERATION_REVISION_LINEAGE_INVALID', [
                'revision'=>$revision,'expected_parent_revision'=>$expectedParent,
            ]);
        }

        $snapshotStmt = $this->pdo->prepare(
            'SELECT snapshot_id, model_id, revision, parent_revision, snapshot_json, model_json, '
            .'dependency_index_json, snapshot_fingerprint, model_fingerprint, index_fingerprint '
            .'FROM '.self::SNAPSHOTS.' WHERE model_id = :model_id AND revision = :revision'
        );
        $snapshotStmt->execute(['model_id'=>$modelId,'revision'=>$revision]);
        $snapshotRow = $snapshotStmt->fetch(PDO::FETCH_ASSOC) ?: null;

        $head = $lockedHead ?? $this->fetchHead($modelId, false);
        $headRevision = $head === null || $head['current_revision'] === null
            ? null : (int)$head['current_revision'];
        $headSnapshotId = $head === null ? null : $head['current_snapshot_id'];

        if ($snapshotRow === null) {
            $orphanCounts = $this->orphanChildCounts($modelId.':'.$revision);
            if ($orphanCounts['edges'] !== 0 || $orphanCounts['events'] !== 0) {
                return $this->assessment('RECOVERY_REQUIRED', 'ORPHAN_CHILD_ROWS_WITHOUT_SNAPSHOT', [
                    'orphan_child_counts'=>$orphanCounts,'head_revision'=>$headRevision,
                ]);
            }
            if ($headRevision === $expectedParent) {
                return $this->assessment('SAFE_TO_MARK_ABANDONED', 'SNAPSHOT_ABSENT_PARENT_HEAD_UNCHANGED', [
                    'head_revision'=>$headRevision,
                ]);
            }
            return $this->assessment('RECOVERY_REQUIRED', 'SNAPSHOT_ABSENT_BUT_HEAD_MOVED', [
                'head_revision'=>$headRevision,'expected_parent_revision'=>$expectedParent,
            ]);
        }

        $verificationOperation = $operation;
        if (!$parentKnown && $operation['status'] === 'COMMITTED') {
            $verificationOperation['expected_parent_revision'] = $snapshotRow['parent_revision'];
        }
        $integrity = $this->verifyStoredSnapshot($snapshotRow, $verificationOperation);
        if (!($integrity['valid'] ?? false)) {
            return $this->assessment('RECOVERY_REQUIRED', 'SNAPSHOT_OR_DEPENDENCY_INTEGRITY_FAILED', [
                'integrity'=>$integrity,'head_revision'=>$headRevision,
            ]);
        }

        $parent = $snapshotRow['parent_revision'] === null
            ? null : (int)$snapshotRow['parent_revision'];
        if (!$parentKnown && $operation['status'] === 'COMMITTED') $expectedParent = $parent;
        if ($parent !== $expectedParent) {
            return $this->assessment('RECOVERY_REQUIRED', 'PARENT_REVISION_MISMATCH', [
                'snapshot_parent_revision'=>$parent,'expected_parent_revision'=>$expectedParent,
            ]);
        }

        $children = $this->verifyChildRows((string)$snapshotRow['snapshot_id'], $integrity['snapshot']);
        if (!($children['valid'] ?? false)) {
            return $this->assessment('RECOVERY_REQUIRED', 'SNAPSHOT_CHILD_ROWS_INCOMPLETE_OR_DIVERGENT', [
                'children'=>$children,'head_revision'=>$headRevision,
            ]);
        }

        $chain = $this->verifyCurrentLineage($modelId, $revision, $headRevision, $headSnapshotId);
        if (!($chain['valid'] ?? false)) {
            return $this->assessment('RECOVERY_REQUIRED', 'SNAPSHOT_NOT_ON_VERIFIED_CURRENT_LINEAGE', [
                'lineage'=>$chain,'head_revision'=>$headRevision,
            ]);
        }

        if ($operation['status'] === 'COMMITTED') {
            return $this->assessment('COMMITTED_VERIFIED', 'COMMITTED_OPERATION_AND_SNAPSHOT_MATCH', [
                'integrity'=>$integrity,'children'=>$children,'lineage'=>$chain,
            ]);
        }
        if ($operation['status'] === 'STARTED') {
            return $this->assessment('SAFE_TO_MARK_RECOVERED_COMMITTED',
                'COMPLETE_SNAPSHOT_IS_ON_CURRENT_HEAD_LINEAGE', [
                    'integrity'=>$integrity,'children'=>$children,'lineage'=>$chain,
                ]);
        }
        return $this->assessment('NO_AUTOMATIC_ACTION', 'OPERATION_STATUS_NOT_RECONCILABLE', [
            'operation_status'=>$operation['status'],
        ]);
    }

    private function verifyStoredSnapshot(array $row, array $operation): array
    {
        try {
            $snapshot = $this->decode((string)$row['snapshot_json']);
            $model = $this->decode((string)$row['model_json']);
            $index = $this->decode((string)$row['dependency_index_json']);
            $snapshotHash = hash('sha256', (string)$row['snapshot_json']);
            $snapshotHashMatches = hash_equals((string)$row['snapshot_fingerprint'], $snapshotHash);
            $indexVerification = $this->indexEngine->verify($index, $model);
            $modelFingerprintMatches = hash_equals(
                (string)$operation['model_fingerprint'], (string)$row['model_fingerprint']
            ) && hash_equals((string)$row['model_fingerprint'], (string)($index['model_fingerprint'] ?? ''));
            $indexFingerprintMatches = hash_equals(
                (string)$operation['index_fingerprint'], (string)$row['index_fingerprint']
            ) && hash_equals((string)$row['index_fingerprint'], (string)($index['index_fingerprint'] ?? ''));
            $operationFingerprintMatches = null;
            if ((int)($operation['expected_parent_known'] ?? 0) === 1) {
                $operationFingerprint = $this->operationFingerprint(
                    (string)$operation['model_id'],
                    (int)$operation['revision'],
                    $operation['expected_parent_revision'] === null
                        ? null : (int)$operation['expected_parent_revision'],
                    (string)$row['model_fingerprint'],
                    (string)$row['index_fingerprint'],
                    $snapshotHash
                );
                $operationFingerprintMatches = hash_equals(
                    (string)$operation['operation_fingerprint'], $operationFingerprint
                );
            }
            $revisionMatches = (int)($snapshot['revision'] ?? 0) === (int)$operation['revision']
                && (int)$row['revision'] === (int)$operation['revision'];
            $valid = $snapshotHashMatches && ($indexVerification['valid'] ?? false)
                && $modelFingerprintMatches && $indexFingerprintMatches
                && ($operationFingerprintMatches !== false) && $revisionMatches;
            return [
                'valid'=>$valid,
                'snapshot'=>$snapshot,
                'model'=>$model,
                'index'=>$index,
                'snapshot_fingerprint_matches'=>$snapshotHashMatches,
                'model_fingerprint_matches'=>$modelFingerprintMatches,
                'index_fingerprint_matches'=>$indexFingerprintMatches,
                'operation_fingerprint_matches'=>$operationFingerprintMatches,
                'operation_fingerprint_check_skipped_legacy'=>$operationFingerprintMatches === null,
                'revision_matches'=>$revisionMatches,
                'index_verification'=>$indexVerification,
            ];
        } catch (Throwable $error) {
            return ['valid'=>false,'error'=>$this->safeCode($error)];
        }
    }

    private function verifyChildRows(string $snapshotId, array $snapshot): array
    {
        $expectedEdges = [];
        $index = $this->decode((string)$this->fetchSnapshotIndexJson($snapshotId));
        foreach (($index['index']['reverse_premise_dependents'] ?? []) as $premise=>$targets) {
            if (!is_array($targets)) return ['valid'=>false,'issue'=>'INDEX_TARGETS_INVALID'];
            foreach ($targets as $conclusion=>$ruleIds) {
                if (!is_array($ruleIds)) return ['valid'=>false,'issue'=>'INDEX_RULE_IDS_INVALID'];
                foreach ($ruleIds as $ruleId) {
                    $expectedEdges[] = [
                        'premise_id'=>(string)$premise,
                        'conclusion_id'=>(string)$conclusion,
                        'rule_id'=>(string)$ruleId,
                    ];
                }
            }
        }
        usort($expectedEdges, fn(array $a,array $b): int => [$a['premise_id'],$a['conclusion_id'],$a['rule_id']]
            <=> [$b['premise_id'],$b['conclusion_id'],$b['rule_id']]);

        $edgeStmt = $this->pdo->prepare(
            'SELECT premise_id, conclusion_id, rule_id FROM '.self::EDGES
            .' WHERE snapshot_id = :snapshot_id ORDER BY premise_id, conclusion_id, rule_id'
        );
        $edgeStmt->execute(['snapshot_id'=>$snapshotId]);
        $actualEdges = array_map(static fn(array $row): array => [
            'premise_id'=>(string)$row['premise_id'],
            'conclusion_id'=>(string)$row['conclusion_id'],
            'rule_id'=>(string)$row['rule_id'],
        ], $edgeStmt->fetchAll(PDO::FETCH_ASSOC));

        usort($actualEdges, fn(array $a,array $b): int => [$a['premise_id'],$a['conclusion_id'],$a['rule_id']]
            <=> [$b['premise_id'],$b['conclusion_id'],$b['rule_id']]);

        $expectedEvents = is_array($snapshot['events'] ?? null) ? array_values($snapshot['events']) : [];
        $eventStmt = $this->pdo->prepare(
            'SELECT event_ordinal, event_json FROM '.self::EVENTS
            .' WHERE snapshot_id = :snapshot_id ORDER BY event_ordinal ASC'
        );
        $eventStmt->execute(['snapshot_id'=>$snapshotId]);
        $eventRows = $eventStmt->fetchAll(PDO::FETCH_ASSOC);
        $actualEvents = [];
        $eventOrdinals = [];
        foreach ($eventRows as $row) {
            $actualEvents[] = json_decode((string)$row['event_json'], true, 512, JSON_THROW_ON_ERROR);
            $eventOrdinals[] = (int)$row['event_ordinal'];
        }
        $expectedOrdinals = $expectedEvents === [] ? [] : range(0, count($expectedEvents)-1);

        return [
            'valid'=>$expectedEdges === $actualEdges
                && $this->canonicalize($expectedEvents) === $this->canonicalize($actualEvents)
                && $expectedOrdinals === $eventOrdinals,
            'expected_edge_count'=>count($expectedEdges),
            'actual_edge_count'=>count($actualEdges),
            'expected_event_count'=>count($expectedEvents),
            'actual_event_count'=>count($actualEvents),
            'event_ordinals'=>$eventOrdinals,
        ];
    }

    private function verifyCurrentLineage(
        string $modelId, int $targetRevision, ?int $headRevision, ?string $headSnapshotId
    ): array {
        if ($headRevision === null || $headSnapshotId === null || $headRevision < $targetRevision) {
            return ['valid'=>false,'issue'=>'HEAD_BEFORE_TARGET_OR_EMPTY'];
        }
        $stmt = $this->pdo->prepare(
            'SELECT revision, parent_revision, snapshot_id FROM '.self::SNAPSHOTS
            .' WHERE model_id = :model_id ORDER BY revision ASC'
        );
        $stmt->execute(['model_id'=>$modelId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $previous = null;
        $targetFound = false;
        $lastSnapshotId = null;
        foreach ($rows as $row) {
            $revision = (int)$row['revision'];
            $parent = $row['parent_revision'] === null ? null : (int)$row['parent_revision'];
            if ($parent !== $previous) {
                return ['valid'=>false,'issue'=>'REVISION_CHAIN_BROKEN','revision'=>$revision];
            }
            if ($revision === $targetRevision) $targetFound = true;
            $previous = $revision;
            $lastSnapshotId = (string)$row['snapshot_id'];
        }
        $headMatchesRows = $previous === $headRevision && $lastSnapshotId === $headSnapshotId;
        return [
            'valid'=>$targetFound && $headMatchesRows,
            'target_found'=>$targetFound,
            'head_matches_latest_snapshot'=>$headMatchesRows,
            'latest_revision'=>$previous,
            'latest_snapshot_id'=>$lastSnapshotId,
        ];
    }

    private function orphanChildCounts(string $snapshotId): array
    {
        $result = [];
        foreach (['edges'=>self::EDGES,'events'=>self::EVENTS] as $key=>$table) {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM '.$table.' WHERE snapshot_id = :snapshot_id');
            $stmt->execute(['snapshot_id'=>$snapshotId]);
            $result[$key] = (int)$stmt->fetchColumn();
        }
        return $result;
    }

    private function fetchSnapshotIndexJson(string $snapshotId): string
    {
        $stmt = $this->pdo->prepare(
            'SELECT dependency_index_json FROM '.self::SNAPSHOTS.' WHERE snapshot_id = :snapshot_id'
        );
        $stmt->execute(['snapshot_id'=>$snapshotId]);
        $value = $stmt->fetchColumn();
        if (!is_string($value)) throw new \RuntimeException('SNAPSHOT_INDEX_NOT_FOUND');
        return $value;
    }

    private function fetchOperation(string $operationId, bool $forUpdate): ?array
    {
        $sql = 'SELECT * FROM '.self::OPERATIONS.' WHERE operation_id = :operation_id'
            .($forUpdate ? ' FOR UPDATE' : '');
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['operation_id'=>$operationId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function fetchHead(string $modelId, bool $forUpdate): ?array
    {
        $sql = 'SELECT current_revision, current_snapshot_id FROM '.self::HEADS
            .' WHERE model_id = :model_id'.($forUpdate ? ' FOR UPDATE' : '');
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['model_id'=>$modelId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function operationFingerprint(
        string $modelId, int $revision, ?int $parentRevision,
        string $modelFingerprint, string $indexFingerprint, string $snapshotHash
    ): string {
        return hash('sha256', $modelId."\0".$revision."\0".$parentRevision."\0"
            .$modelFingerprint."\0".$indexFingerprint."\0".$snapshotHash);
    }

    private function assessment(string $status, string $reason, array $evidence): array
    {
        return ['status'=>$status,'reason'=>$reason,'evidence'=>$evidence];
    }

    private function decode(string $json): array
    {
        $value = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($value)) throw new \RuntimeException('JSON_ROOT_NOT_ARRAY');
        return $value;
    }

    private function canonicalize(array $value): array
    {
        if (array_is_list($value)) {
            return array_map(fn(mixed $item): mixed => is_array($item) ? $this->canonicalize($item) : $item, $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key=>$item) {
            if (is_array($item)) $value[$key] = $this->canonicalize($item);
        }
        return $value;
    }

    private function encode(array $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    private function safeCode(Throwable $error): string
    {
        return preg_match('/^[A-Z0-9_]+$/', $error->getMessage())
            ? $error->getMessage() : 'UNEXPECTED_RECOVERY_ERROR';
    }

    private function failure(string $status, string $code): array
    {
        return ['status'=>$status,'error_code'=>$code,'transaction_committed'=>false];
    }
}
