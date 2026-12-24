<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use IThink\AgiPhp\Analysis\KnowledgeDependencyImpactAnalyzer;
use InvalidArgumentException;
use PDO;
use RuntimeException;

final class KnowledgeDependencyRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('KnowledgeDependencyRepository requires SQLite PDO');
        }
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
        $this->pdo = $pdo;
    }

    public function addDependency(array $dependency, string $actor): array
    {
        foreach (['dependency_id','source_kind','source_id','dependent_kind','dependent_id','relation_type'] as $field) {
            $this->required($dependency[$field] ?? null, $field);
        }
        $actor = $this->required($actor, 'actor');
        $now = gmdate('Y-m-d\TH:i:s\Z');
        $provenance = $dependency['provenance'] ?? [];
        if (!is_array($provenance)) {
            throw new InvalidArgumentException('provenance must be an array');
        }
        $json = HypothesisMemoryRepository::encode($provenance);
        $row = [
            'dependency_id' => $dependency['dependency_id'],
            'source_kind' => $dependency['source_kind'],
            'source_id' => $dependency['source_id'],
            'source_version' => $dependency['source_version'] ?? null,
            'dependent_kind' => $dependency['dependent_kind'],
            'dependent_id' => $dependency['dependent_id'],
            'dependent_version' => $dependency['dependent_version'] ?? null,
            'relation_type' => $dependency['relation_type'],
            'provenance_json' => $json,
            'created_at' => $now,
            'created_by' => $actor,
        ];
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO memory_knowledge_dependencies
                 (dependency_id,source_kind,source_id,source_version,dependent_kind,dependent_id,dependent_version,relation_type,provenance_json,created_at,created_by)
                 VALUES (:dependency_id,:source_kind,:source_id,:source_version,:dependent_kind,:dependent_id,:dependent_version,:relation_type,:provenance_json,:created_at,:created_by)'
            );
            $stmt->execute($row);
            $this->event('DEPENDENCY_REGISTERED', $row['source_kind'], $row['source_id'], $row['source_version'], null, $actor, 'explicit_dependency_registered', [
                'dependency_id' => $row['dependency_id'], 'dependent_kind' => $row['dependent_kind'],
                'dependent_id' => $row['dependent_id'], 'dependent_version' => $row['dependent_version'],
                'relation_type' => $row['relation_type'],
            ], $now);
            $this->pdo->commit();
        } catch (\Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
        $row['provenance'] = $provenance;
        unset($row['provenance_json']);
        return $row;
    }

    public function analyzeAndStoreImpact(
        string $rootKind,
        string $rootId,
        ?string $rootVersion,
        string $triggeringEventRef,
        array $limits,
        string $actor,
        string $reason
    ): array {
        $rootKind = $this->required($rootKind, 'rootKind');
        $rootId = $this->required($rootId, 'rootId');
        $triggeringEventRef = $this->required($triggeringEventRef, 'triggeringEventRef');
        $actor = $this->required($actor, 'actor');
        $reason = $this->required($reason, 'reason');

        $stmt = $this->pdo->query('SELECT dependency_id,source_kind,source_id,source_version,dependent_kind,dependent_id,dependent_version,relation_type FROM memory_knowledge_dependencies ORDER BY dependency_id');
        $analysis = (new KnowledgeDependencyImpactAnalyzer())->analyze($rootKind, $rootId, $rootVersion, $stmt->fetchAll(), $limits);
        $reportId = bin2hex(random_bytes(16));
        $now = gmdate('Y-m-d\TH:i:s\Z');
        $resultJson = HypothesisMemoryRepository::encode($analysis);
        $limitsJson = HypothesisMemoryRepository::encode($analysis['limits']);

        $this->pdo->beginTransaction();
        try {
            $insert = $this->pdo->prepare(
                'INSERT INTO memory_knowledge_impact_reports
                 (impact_report_id,root_kind,root_id,root_version,triggering_event_ref,limits_json,result_json,result_hash,completeness_status,created_at,created_by)
                 VALUES (:id,:kind,:root,:version,:event,:limits,:result,:hash,:status,:created,:actor)'
            );
            $insert->execute([
                ':id' => $reportId, ':kind' => $rootKind, ':root' => $rootId, ':version' => $rootVersion,
                ':event' => $triggeringEventRef, ':limits' => $limitsJson, ':result' => $resultJson,
                ':hash' => hash('sha256', $resultJson), ':status' => $analysis['completeness_status'],
                ':created' => $now, ':actor' => $actor,
            ]);
            $item = $this->pdo->prepare(
                'INSERT INTO memory_knowledge_impact_items
                 (impact_report_id,item_ordinal,entity_kind,entity_id,entity_version,minimum_depth,dependency_path_json,review_status)
                 VALUES (:report,:ordinal,:kind,:id,:version,:depth,:path,:status)'
            );
            foreach ($analysis['items'] as $ordinal => $entry) {
                $entity = $entry['entity'];
                $item->execute([
                    ':report' => $reportId, ':ordinal' => $ordinal, ':kind' => $entity['kind'],
                    ':id' => $entity['id'], ':version' => $entity['version'], ':depth' => $entry['minimum_depth'],
                    ':path' => HypothesisMemoryRepository::encode($entry['dependency_path']),
                    ':status' => 'RECHECK_REQUIRED',
                ]);
                $this->event('RECHECK_REQUIRED', $entity['kind'], $entity['id'], $entity['version'], $reportId, $actor, $reason, [
                    'root_kind' => $rootKind, 'root_id' => $rootId, 'triggering_event_ref' => $triggeringEventRef,
                    'minimum_depth' => $entry['minimum_depth'],
                ], $now);
            }
            $this->event('IMPACT_ANALYSIS_STORED', $rootKind, $rootId, $rootVersion, $reportId, $actor, $reason, [
                'completeness_status' => $analysis['completeness_status'],
                'affected_count' => count($analysis['items']),
                'truncation_reasons' => $analysis['truncation_reasons'],
            ], $now);
            $this->pdo->commit();
        } catch (\Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
        $analysis['impact_report_id'] = $reportId;
        $analysis['triggering_event_ref'] = $triggeringEventRef;
        return $analysis;
    }

    /**
     * Export explicit knowledge dependency edges as a read-only receipt.
     * Endpoint content metadata is owned by other repositories and is not fabricated here.
     *
     * @return array<string,mixed>
     */
    public function exportDependencyInventoryReceipt(int $sourceRevisionNo, int $limit = 10000): array
    {
        if ($sourceRevisionNo < 1) {
            throw new InvalidArgumentException('KNOWLEDGE_DEPENDENCY_EXPORT_SOURCE_REVISION_INVALID');
        }
        if ($limit < 1 || $limit > 10000) {
            throw new InvalidArgumentException('KNOWLEDGE_DEPENDENCY_EXPORT_LIMIT_INVALID');
        }
        $ownsTransaction = !$this->pdo->inTransaction();
        if ($ownsTransaction) {
            $this->pdo->beginTransaction();
        }
        try {
            $totalRows = (int) $this->pdo->query('SELECT COUNT(*) FROM memory_knowledge_dependencies')->fetchColumn();
            $stmt = $this->pdo->prepare(
                'SELECT dependency_id,source_kind,source_id,source_version,dependent_kind,dependent_id,dependent_version,relation_type,provenance_json,created_at,created_by
                 FROM memory_knowledge_dependencies ORDER BY dependency_id ASC LIMIT :limit'
            );
            $stmt->bindValue(':limit', $limit + 1, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll();
            $truncated = count($rows) > $limit;
            if ($truncated) {
                array_pop($rows);
            }
            $edges = [];
            $unresolved = [];
            $manifest = [];
            foreach ($rows as $row) {
                $provenance = json_decode((string) $row['provenance_json'], true, 512, JSON_THROW_ON_ERROR);
                $sourceId = $this->dependencyEndpointId((string) $row['source_kind'], (string) $row['source_id'], $row['source_version']);
                $dependentId = $this->dependencyEndpointId((string) $row['dependent_kind'], (string) $row['dependent_id'], $row['dependent_version']);
                $evidenceRef = is_array($provenance) ? ($provenance['evidence_ref'] ?? $provenance['source_evidence_ref'] ?? null) : null;
                $validEvidence = is_string($evidenceRef) && trim($evidenceRef) !== '';
                if ($validEvidence) {
                    $edges[] = [
                        'source_id' => $sourceId,
                        'dependent_id' => $dependentId,
                        'relation' => (string) $row['relation_type'],
                        'evidence_ref' => $evidenceRef,
                    ];
                } else {
                    $unresolved[] = [
                        'code' => 'KNOWLEDGE_DEPENDENCY_EVIDENCE_REFERENCE_MISSING',
                        'dependency_id' => (string) $row['dependency_id'],
                        'source_endpoint' => $sourceId,
                        'dependent_endpoint' => $dependentId,
                    ];
                }
                $manifest[] = [
                    'dependency_id' => (string) $row['dependency_id'],
                    'source_id' => $sourceId,
                    'dependent_id' => $dependentId,
                    'relation' => (string) $row['relation_type'],
                    'provenance_sha256' => hash('sha256', (string) $row['provenance_json']),
                    'created_at' => (string) $row['created_at'],
                    'created_by' => (string) $row['created_by'],
                    'evidence_ref_present' => $validEvidence,
                ];
            }
            $enumerationComplete = !$truncated && count($rows) === $totalRows;
            $digest = hash('sha256', HypothesisMemoryRepository::encode([
                'domain' => 'knowledge_store',
                'source_revision_no' => $sourceRevisionNo,
                'total_dependency_count' => $totalRows,
                'manifest' => $manifest,
                'unresolved' => $unresolved,
            ]));
            $receipt = [
                'domain' => 'knowledge_store',
                'snapshot_id' => 'knowledge-dependencies-read:' . $digest,
                'source_revision_no' => $sourceRevisionNo,
                'coverage_complete' => false,
                'enumeration_complete' => $enumerationComplete,
                'evidence_ref' => 'knowledge-dependency-manifest-sha256:' . $digest,
                'enumerated_node_count' => 0,
                'enumerated_edge_count' => count($edges),
                'enumerated_dependency_count' => count($rows),
                'total_dependency_count' => $totalRows,
                'nodes' => [],
                'edges' => $edges,
                'unresolved_records' => $unresolved,
                'endpoint_metadata_status' => 'NOT_OWNED_BY_KNOWLEDGE_DEPENDENCY_REPOSITORY',
                'snapshot_consistency' => 'single_sqlite_read_transaction',
                'checkpoint_revision_binding' => 'coordinator_asserted_not_cross_store_atomic',
                'receipt_sha256' => $digest,
                'mutation_performed' => false,
            ];
            if ($ownsTransaction) {
                $this->pdo->commit();
            }
            return $receipt;
        } catch (\\Throwable $error) {
            if ($ownsTransaction && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }

    private function dependencyEndpointId(string $kind, string $id, mixed $version): string
    {
        return $kind . ':' . $id . ($version === null ? '' : '@' . (string) $version);
    }

    public function getImpactReport(string $reportId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM memory_knowledge_impact_reports WHERE impact_report_id=:id');
        $stmt->execute([':id' => $reportId]);
        $report = $stmt->fetch();
        if (!$report) {
            return null;
        }
        $report['result'] = json_decode($report['result_json'], true, 512, JSON_THROW_ON_ERROR);
        unset($report['result_json']);
        $items = $this->pdo->prepare('SELECT * FROM memory_knowledge_impact_items WHERE impact_report_id=:id ORDER BY item_ordinal');
        $items->execute([':id' => $reportId]);
        $report['items'] = $items->fetchAll();
        foreach ($report['items'] as &$item) {
            $item['dependency_path'] = json_decode($item['dependency_path_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($item['dependency_path_json']);
        }
        unset($item);
        return $report;
    }

    private function event(string $type, string $kind, string $id, ?string $version, ?string $reportId, string $actor, string $reason, array $payload, string $now): void
    {
        $json = HypothesisMemoryRepository::encode($payload);
        $stmt = $this->pdo->prepare(
            'INSERT INTO memory_knowledge_dependency_events
             (event_id,event_type,entity_kind,entity_id,entity_version,impact_report_id,actor_id,reason,payload_json,payload_hash,created_at)
             VALUES (:event,:type,:kind,:id,:version,:report,:actor,:reason,:payload,:hash,:created)'
        );
        $stmt->execute([
            ':event' => bin2hex(random_bytes(16)), ':type' => $type, ':kind' => $kind, ':id' => $id,
            ':version' => $version, ':report' => $reportId, ':actor' => $actor, ':reason' => $reason,
            ':payload' => $json, ':hash' => hash('sha256', $json), ':created' => $now,
        ]);
    }

    private function required(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be non-empty text');
        }
        return $value;
    }
}
