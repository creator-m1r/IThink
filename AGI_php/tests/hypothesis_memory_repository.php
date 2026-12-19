<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\HypothesisMemoryRepository;

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $message);
    }
}

$pdo = new PDO('sqlite::memory:');
$database = new MemoryDatabase($pdo);
$database->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
$memory = new HypothesisMemoryRepository($pdo);

$hypothesisA = [
    'hypothesis_id' => 'H-A',
    'statement' => 'Mechanism A explains the measured change',
    'formalization' => [],
    'scope' => ['system' => 'test-rig-1'],
    'assumptions' => ['sensor calibration is valid'],
    'predictions' => ['signal rises under condition X'],
    'falsifiers' => ['signal remains unchanged under condition X'],
];
$hypothesisB = [
    'hypothesis_id' => 'H-B',
    'statement' => 'Measurement drift explains the measured change',
    'formalization' => [],
    'scope' => ['system' => 'test-rig-1'],
    'assumptions' => [],
    'predictions' => ['reference channel drifts with temperature'],
    'falsifiers' => ['reference channel remains stable'],
];

$memory->registerHypothesis($hypothesisA, 'test-runner', 'initial registration');
$memory->registerHypothesis($hypothesisB, 'test-runner', 'initial registration');
check($memory->getHypothesis('H-A')['version_no'] === 1, 'initial version is one');

$revisedA = $hypothesisA;
$revisedA['assumptions'][] = 'temperature is stable';
$memory->reviseHypothesis('H-A', 1, $revisedA, 'add explicit assumption', 'test-runner');
check(count($memory->getHypothesisHistory('H-A')) === 2, 'revision history contains two versions');
check(count($memory->getHypothesis('H-A', 1)['content']['assumptions']) === 1, 'version one remains unchanged');

$staleRejected = false;
try {
    $memory->reviseHypothesis('H-A', 1, $revisedA, 'stale revision', 'test-runner');
} catch (RuntimeException $error) {
    $staleRejected = str_contains($error->getMessage(), 'STALE_HYPOTHESIS_VERSION');
}
check($staleRejected, 'stale revision is rejected');

$memory->restoreHypothesisVersion('H-A', 1, 2, 'restore reviewed baseline', 'test-runner');
check($memory->getHypothesis('H-A')['version_no'] === 3, 'restore appends a new version instead of rewinding history');
check(count($memory->getHypothesis('H-A')['content']['assumptions']) === 1, 'restored version contains historical content');

$memory->recordEvidence([
    'evidence_id' => 'E-1',
    'description' => 'Reference channel measurement',
    'review_status' => 'VERIFIED',
    'observation_state' => 'OBSERVED',
    'source_ref' => 'dataset:run-17',
    'source_independence_group' => 'dataset:run-17',
], 'test-runner');
$memory->linkEvidence('L-1', 'H-A', 3, 'E-1', 'CONTRADICTS', 'HIGH', 'Conflicts with the declared prediction', 'reviewer-1', 'test-runner');
check(count($memory->getEvidenceLinks('H-A', 3)) === 1, 'evidence link resolves to exact hypothesis version');

$immutableRejected = false;
try {
    $pdo->exec("UPDATE memory_hypothesis_versions SET statement='tampered' WHERE hypothesis_id='H-A' AND version_no=1");
} catch (PDOException) {
    $immutableRejected = true;
}
check($immutableRejected, 'immutable version trigger rejects update');

$report = [
    'analysis_contract' => 'AL-AR04-231',
    'matrix_version' => 'ACH-TEST-001',
    'hypotheses' => [
        ['id' => 'H-A', 'version' => '3'],
        ['id' => 'H-B', 'version' => '1'],
    ],
    'evidence' => [['id' => 'E-1']],
    'matrix' => [[
        'evidence' => ['id' => 'E-1'],
        'cells' => [
            ['hypothesis_id' => 'H-A', 'status' => 'INCONSISTENT', 'assignments' => []],
            ['hypothesis_id' => 'H-B', 'status' => 'MISSING_CODING', 'assignments' => []],
        ],
    ]],
];
$snapshot = $memory->storeMatrixSnapshot('M-1', $report, 'test-runner');
check($snapshot['matrix_version'] === 'ACH-TEST-001', 'matrix snapshot is retrievable');
check(count($snapshot['cells']) === 2, 'all matrix cells including missing coding are persisted');
check(count($memory->listHypotheses()) === 2, 'hypothesis heads are queryable');

echo "PASS: hypothesis memory smoke checks\n";
