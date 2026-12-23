<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\TemporalLobe\TemporalHypothesisComparisonSqliteRepository;

require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/TemporalHypothesisComparisonSqliteRepository.php';

function temporalHistoryCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
    echo "SKIP: PDO SQLite driver is unavailable.\n";
    exit(0);
}

$schemaPath = dirname(__DIR__) . '/knowledge/source_snapshot/schema/temporal_hypothesis_comparison.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema)) {
    throw new RuntimeException('Cannot read temporal comparison schema.');
}
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$repository = new TemporalHypothesisComparisonSqliteRepository($pdo);

$left = ['hypothesis_id' => 'hypothesis-left', 'scope_id' => 'scope-1', 'state_value_fingerprint' => 'value-a'];
$right = ['hypothesis_id' => 'hypothesis-right', 'scope_id' => 'scope-1', 'state_value_fingerprint' => 'value-b'];
$comparison = [
    'format' => 'ithink-temporal-hypothesis-comparisons/1',
    'comparison_id' => 'comparison-001',
    'left_hypothesis_id' => 'hypothesis-left',
    'right_hypothesis_id' => 'hypothesis-right',
    'left_hypothesis_snapshot_sha256' => 'a7407793f5af6e90f548eb3186e7f8d11829035b60b1f6bd4404827105d186be',
    'right_hypothesis_snapshot_sha256' => 'eec879770a7980b757ab67db3b97146f0318bb0cdecada5b22c2c5a0379b8f29',
    'status' => 'VALUE_DISAGREEMENT_REQUIRES_REVIEW',
    'common_evidence_ids' => ['evidence-1'],
    'truth_determination' => 'NOT_PERFORMED',
];
$recordedAt = '2026-12-20T09:00:00+01:00';

$first = $repository->recordComparison($comparison, $left, $right, $recordedAt);
$retry = $repository->recordComparison($comparison, $left, $right, $recordedAt);
temporalHistoryCheck($first['status'] === 'RECORDED', 'First comparison write must be recorded.');
temporalHistoryCheck($retry['status'] === 'ALREADY_RECORDED_IDENTICALLY', 'Identical retries must be idempotent.');
$loaded = $repository->findComparison('comparison-001');
temporalHistoryCheck(is_array($loaded) && count($loaded['snapshots']) === 2, 'Both exact source snapshots must be readable.');
temporalHistoryCheck($loaded['comparison']['comparison_id'] === 'comparison-001', 'Comparison JSON must round-trip.');
temporalHistoryCheck(
    $loaded['snapshots'][0]['snapshot_sha256'] === 'a7407793f5af6e90f548eb3186e7f8d11829035b60b1f6bd4404827105d186be',
    'Exact source hypothesis snapshot hash must be preserved.'
);

$evaluation = $repository->appendEvaluation(
    'evaluation-001',
    'comparison-001',
    'reviewer:opaque-1',
    'NEEDS_MORE_EVIDENCE',
    'The two source records need independent corroboration.',
    ['evidence-request:independent-source'],
    '2026-12-20T09:05:00+01:00'
);
$evaluationRetry = $repository->appendEvaluation(
    'evaluation-001',
    'comparison-001',
    'reviewer:opaque-1',
    'NEEDS_MORE_EVIDENCE',
    'The two source records need independent corroboration.',
    ['evidence-request:independent-source'],
    '2026-12-20T09:05:00+01:00'
);
temporalHistoryCheck($evaluation['status'] === 'APPENDED', 'Human evaluation must append a new event.');
temporalHistoryCheck($evaluationRetry['status'] === 'ALREADY_APPENDED_IDENTICALLY', 'Evaluation retry must be idempotent.');
temporalHistoryCheck(count($repository->listEvaluations('comparison-001')) === 1, 'Retry must not duplicate evaluation history.');
temporalHistoryCheck(
    $repository->listEvaluations('comparison-001')[0]['subject_hypothesis_id'] === null,
    'Unscoped evidence requests must remain distinct from hypothesis-specific decisions.'
);

 $failed = false;
try {
    $changedSnapshot = $left;
    $changedSnapshot['state_value_fingerprint'] = 'tampered-value';
    $repository->recordComparison($comparison, $changedSnapshot, $right, $recordedAt);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'FINGERPRINT_MISMATCH');
}
temporalHistoryCheck($failed, 'A changed source snapshot must fail before persistence.');

$failed = false;
try {
    $pdo->beginTransaction();
    $repository->appendEvaluation(
        'evaluation-invalid-subject',
        'comparison-001',
        'reviewer:opaque-1',
        'SUPPORTS',
        'The subject reference does not belong to this comparison.',
        [],
        '2026-12-20T09:04:00+01:00',
        'hypothesis-not-in-comparison'
    );
} catch (PDOException $error) {
    $failed = $pdo->inTransaction()
        && str_contains($error->getMessage(), 'FOREIGN KEY');
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}
temporalHistoryCheck($failed, 'Invalid subject must roll back to the nested savepoint and preserve outer transaction.');

$failed = false;
try {
    $repository->appendEvaluation(
        'evaluation-001',
        'comparison-001',
        'reviewer:opaque-2',
        'SUPPORTS',
        'Conflicting reuse of an evaluation ID.',
        [],
        '2026-12-20T09:06:00+01:00',
        'hypothesis-left'
    );
} catch (RuntimeException $error) {
    $failed = str_contains($error->getMessage(), 'ID_COLLISION');
}
temporalHistoryCheck($failed, 'Evaluation ID reuse with changed content must be rejected.');

$failed = false;
try {
    $pdo->exec("UPDATE temporal_hypothesis_comparison SET comparison_json = '{}' WHERE comparison_id = 'comparison-001'");
} catch (PDOException $error) {
    $failed = str_contains($error->getMessage(), 'IS_IMMUTABLE');
}
temporalHistoryCheck($failed, 'Database trigger must reject comparison mutation.');

$failed = false;
try {
    $pdo->exec("DELETE FROM temporal_hypothesis_comparison_snapshot WHERE comparison_id = 'comparison-001'");
} catch (PDOException $error) {
    $failed = str_contains($error->getMessage(), 'IS_IMMUTABLE');
}
temporalHistoryCheck($failed, 'Database trigger must reject snapshot deletion.');

$failed = false;
try {
    $changedComparison = $comparison;
    $changedComparison['left_hypothesis_id'] = 'hypothesis-right';
    $changedComparison['right_hypothesis_id'] = 'hypothesis-left';
    $changedComparison['left_hypothesis_snapshot_sha256'] = hash('sha256', json_encode(
        $right,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION
    ));
    $changedComparison['right_hypothesis_snapshot_sha256'] = hash('sha256', json_encode(
        $left,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION
    ));
    $repository->recordComparison($changedComparison, $right, $left, $recordedAt);
} catch (RuntimeException $error) {
    $failed = str_contains($error->getMessage(), 'ID_COLLISION');
}
temporalHistoryCheck($failed, 'Changed source snapshots under an existing comparison ID must be rejected.');

echo "PASS: temporal hypothesis comparison history fixtures.\n";
