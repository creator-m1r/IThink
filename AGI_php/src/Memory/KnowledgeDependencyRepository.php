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
        } catch (\\Throwable $error) {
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
