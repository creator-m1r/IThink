<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\KnowledgeDependencyImpactAnalyzer;
use IThink\AgiPhp\Memory\KnowledgeDependencyRepository;
use IThink\AgiPhp\Memory\MemoryDatabase;

function checkImpact(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $message);
    }
}

$pdo = new PDO('sqlite::memory:');
$database = new MemoryDatabase($pdo);
$database->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
$repository = new KnowledgeDependencyRepository($pdo);

$edges = [
    ['dependency_id' => 'D-1', 'source_kind' => 'evidence', 'source_id' => 'E-1',
     'dependent_kind' => 'hypothesis', 'dependent_id' => 'H-1', 'dependent_version' => '2',
     'relation_type' => 'EVIDENCE_SUPPORTS_HYPOTHESIS', 'provenance' => ['reviewer' => 'R-1']],
    ['dependency_id' => 'D-2', 'source_kind' => 'hypothesis', 'source_id' => 'H-1', 'source_version' => '2',
     'dependent_kind' => 'conclusion', 'dependent_id' => 'C-1', 'dependent_version' => '1',
     'relation_type' => 'HYPOTHESIS_SUPPORTS_CONCLUSION'],
    ['dependency_id' => 'D-3', 'source_kind' => 'conclusion', 'source_id' => 'C-1', 'source_version' => '1',
     'dependent_kind' => 'algorithm', 'dependent_id' => 'A-1', 'dependent_version' => '3',
     'relation_type' => 'CONCLUSION_USED_BY_ALGORITHM'],
    ['dependency_id' => 'D-4', 'source_kind' => 'algorithm', 'source_id' => 'A-1', 'source_version' => '3',
     'dependent_kind' => 'skill', 'dependent_id' => 'S-1', 'dependent_version' => '1',
     'relation_type' => 'ALGORITHM_REQUIRED_BY_SKILL'],
    ['dependency_id' => 'D-5', 'source_kind' => 'conclusion', 'source_id' => 'C-1', 'source_version' => '1',
     'dependent_kind' => 'hypothesis', 'dependent_id' => 'H-1', 'dependent_version' => '2',
     'relation_type' => 'CYCLE_FIXTURE'],
];
foreach ($edges as $edge) {
    $repository->addDependency($edge, 'test-runner');
}

$analyzer = new KnowledgeDependencyImpactAnalyzer();
$analysis = $analyzer->analyze('evidence', 'E-1', null, $edges);
checkImpact($analysis['completeness_status'] === 'COMPLETE', 'unbounded fixture traversal is complete');
checkImpact(count($analysis['items']) === 4, 'four unique dependent entities are reported');
checkImpact($analysis['items'][0]['entity']['id'] === 'H-1', 'first dependent is the hypothesis');
checkImpact($analysis['items'][1]['minimum_depth'] === 2, 'second layer has depth two');
checkImpact(count($analysis['cycles']) >= 1, 'cycle encounter is reported');

$diamond = [
    ['dependency_id' => 'X-1', 'source_kind' => 'root', 'source_id' => 'R',
     'dependent_kind' => 'node', 'dependent_id' => 'A', 'relation_type' => 'R_TO_A'],
    ['dependency_id' => 'X-2', 'source_kind' => 'root', 'source_id' => 'R',
     'dependent_kind' => 'node', 'dependent_id' => 'B', 'relation_type' => 'R_TO_B'],
    ['dependency_id' => 'X-3', 'source_kind' => 'node', 'source_id' => 'A',
     'dependent_kind' => 'node', 'dependent_id' => 'C', 'relation_type' => 'A_TO_C'],
    ['dependency_id' => 'X-4', 'source_kind' => 'node', 'source_id' => 'B',
     'dependent_kind' => 'node', 'dependent_id' => 'C', 'relation_type' => 'B_TO_C'],
];
$diamondReport = $analyzer->analyze('root', 'R', null, $diamond);
checkImpact(count($diamondReport['items']) === 3, 'diamond convergence emits each entity once');
checkImpact($diamondReport['cycles'] === [], 'diamond convergence is not misclassified as a cycle');

$exactVersion = $analyzer->analyze('hypothesis', 'H-1', '3', $edges);
checkImpact(count($exactVersion['items']) === 0, 'version 3 does not inherit version 2 edges');

$limited = $analyzer->analyze('evidence', 'E-1', null, $edges, ['max_depth' => 1, 'max_nodes' => 100, 'max_edges' => 100]);
checkImpact($limited['completeness_status'] === 'INCOMPLETE', 'depth truncation is explicit');
checkImpact(in_array('MAX_DEPTH', $limited['truncation_reasons'], true), 'depth truncation reason is present');

$stored = $repository->analyzeAndStoreImpact(
    'evidence', 'E-1', null, 'evidence-review:E-1:withdrawal-1',
    ['max_depth' => 32, 'max_nodes' => 100, 'max_edges' => 100],
    'test-runner', 'source review requires dependent knowledge recheck'
);
checkImpact(isset($stored['impact_report_id']), 'impact report ID is returned');
$roundTrip = $repository->getImpactReport($stored['impact_report_id']);
checkImpact($roundTrip !== null, 'impact report can be read back');
checkImpact(count($roundTrip['items']) === 4, 'all dependent items round-trip');
checkImpact($roundTrip['triggering_event_ref'] === 'evidence-review:E-1:withdrawal-1', 'trigger event reference persists');

$immutableRejected = false;
try {
    $pdo->exec("UPDATE memory_knowledge_dependencies SET relation_type='CHANGED' WHERE dependency_id='D-1'");
} catch (PDOException) {
    $immutableRejected = true;
}
checkImpact($immutableRejected, 'dependency edge is append-only');

$reportImmutable = false;
try {
    $pdo->exec("DELETE FROM memory_knowledge_impact_reports WHERE impact_report_id='" . $stored['impact_report_id'] . "'");
} catch (PDOException) {
    $reportImmutable = true;
}
checkImpact($reportImmutable, 'impact report is append-only');

echo "PASS: knowledge dependency impact smoke checks\n";
