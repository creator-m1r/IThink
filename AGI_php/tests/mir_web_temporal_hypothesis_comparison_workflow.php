<?php
declare(strict_types=1);

use IThink\\AgiPhp\\Integration\\MirWeb\\TemporalHypothesisComparisonEngine;
use IThink\\AgiPhp\\Integration\\MirWeb\\TemporalHypothesisComparisonSqliteRepository;
use IThink\\AgiPhp\\Integration\\MirWeb\\TemporalHypothesisComparisonWorkflow;

$base = dirname(__DIR__);
require_once $base . '/src/Integration/MirWeb/TemporalHypothesisComparisonEngine.php';
require_once $base . '/src/Integration/MirWeb/TemporalHypothesisComparisonSqliteRepository.php';
require_once $base . '/src/Integration/MirWeb/TemporalHypothesisComparisonWorkflow.php';

function temporalWorkflowCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
    echo "SKIP: PDO SQLite driver is unavailable.\n";
    exit(0);
}

$from = '2026-01-03T00:00:00Z';
$to = '2026-01-07T00:00:00Z';
$events = [
    ['format' => 'ithink-temporal-event-candidate/1', 'event_id' => 'event-a',
        'execution_status' => 'NOT_EXECUTABLE', 'replay_status' => 'PROHIBITED',
        'evidence' => [['evidence_id' => 'evidence-a', 'evidence_classification' => 'DIRECT']]],
    ['format' => 'ithink-temporal-event-candidate/1', 'event_id' => 'event-b',
        'execution_status' => 'NOT_EXECUTABLE', 'replay_status' => 'PROHIBITED',
        'evidence' => [['evidence_id' => 'evidence-b', 'evidence_classification' => 'INDIRECT']]],
];
$assertions = [
    ['assertion_id' => 'assertion-a', 'event_id' => 'event-a', 'entity_ref' => 'entity:1',
        'property_ref' => 'property:state', 'value_fingerprint' => 'value:a',
        'valid_from' => '2026-01-01T00:00:00Z', 'valid_to' => '2026-01-10T00:00:00Z',
        'evidence_ids' => ['evidence-a'], 'review_status' => 'REVIEWED'],
    ['assertion_id' => 'assertion-b', 'event_id' => 'event-b', 'entity_ref' => 'entity:1',
        'property_ref' => 'property:state', 'value_fingerprint' => 'value:b',
        'valid_from' => '2026-01-01T00:00:00Z', 'valid_to' => '2026-01-10T00:00:00Z',
        'evidence_ids' => ['evidence-b'], 'review_status' => 'REVIEWED'],
];
$hypotheses = [
    'format' => 'ithink-temporal-state-hypotheses/1',
    'hypotheses' => [
        ['hypothesis_id' => 'hypothesis-a', 'scope_id' => 'scope-1', 'entity_ref' => 'entity:1',
            'property_ref' => 'property:state',
            'valid_interval' => ['from' => $from, 'to' => $to, 'semantics' => '[FROM, TO)'],
            'state_value_fingerprint' => 'value:a', 'supporting_assertion_ids' => ['assertion-a'],
            'supporting_event_ids' => ['event-a'], 'evidence_ids' => ['evidence-a']],
        ['hypothesis_id' => 'hypothesis-b', 'scope_id' => 'scope-1', 'entity_ref' => 'entity:1',
            'property_ref' => 'property:state',
            'valid_interval' => ['from' => $from, 'to' => $to, 'semantics' => '[FROM, TO)'],
            'state_value_fingerprint' => 'value:b', 'supporting_assertion_ids' => ['assertion-b'],
            'supporting_event_ids' => ['event-b'], 'evidence_ids' => ['evidence-b']],
    ],
];

$schema = file_get_contents($base . '/knowledge/mir_web/schema/temporal_hypothesis_comparison.sql');
if (!is_string($schema)) {
    throw new RuntimeException('Cannot read temporal comparison schema.');
}
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$repository = new TemporalHypothesisComparisonSqliteRepository($pdo);
$workflow = new TemporalHypothesisComparisonWorkflow(new TemporalHypothesisComparisonEngine(), $repository);
$recordedAt = '2026-12-20T09:00:00+01:00';

$first = $workflow->compareAndRecord(
    $hypotheses, $assertions, $events, 'hypothesis-b', 'hypothesis-a', $recordedAt, ['DIRECT']
);
temporalWorkflowCheck(
    $first['workflow_status'] === 'COMPARISON_COMPUTED_AND_HISTORY_RECORDED',
    'First explicit pair must be computed and persisted.'
);
temporalWorkflowCheck(
    $first['comparison']['left_hypothesis_id'] === 'hypothesis-a'
        && $first['comparison']['right_hypothesis_id'] === 'hypothesis-b',
    'Comparison engine canonical pair orientation must be retained.'
);
$stored = $repository->findComparison($first['comparison']['comparison_id']);
temporalWorkflowCheck(is_array($stored) && count($stored['snapshots']) === 2, 'Both snapshots must be persisted.');
temporalWorkflowCheck(
    $stored['snapshots'][0]['hypothesis_id'] === 'hypothesis-a'
        && $stored['snapshots'][0]['snapshot_json'] === json_encode(
            $hypotheses['hypotheses'][0],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION
        ),
    'Canonical left snapshot must bind to hypothesis-a, not the caller-side position.'
);
temporalWorkflowCheck(
    $stored['snapshots'][1]['hypothesis_id'] === 'hypothesis-b',
    'Canonical right snapshot must bind to hypothesis-b.'
);
temporalWorkflowCheck(
    $first['human_evaluation'] === 'NOT_APPENDED'
        && $repository->listEvaluations($first['comparison']['comparison_id']) === [],
    'Workflow must not manufacture or append a human evaluation.'
);
temporalWorkflowCheck(
    $first['winner_selection'] === 'PROHIBITED' && $first['automatic_fact_promotion'] === false,
    'Workflow must preserve non-selection and non-promotion safeguards.'
);

$retry = $workflow->compareAndRecord(
    $hypotheses, $assertions, $events, 'hypothesis-a', 'hypothesis-b', $recordedAt, ['DIRECT']
);
temporalWorkflowCheck(
    $retry['workflow_status'] === 'COMPARISON_COMPUTED_AND_IDENTICAL_HISTORY_CONFIRMED'
        && $retry['persistence']['status'] === 'ALREADY_RECORDED_IDENTICALLY',
    'Reversing pair input and retrying must be idempotent.'
);

$changed = $hypotheses;
$changed['hypotheses'][0]['source_annotation'] = 'updated source provenance';
$changedResult = $workflow->compareAndRecord(
    $changed, $assertions, $events, 'hypothesis-a', 'hypothesis-b', $recordedAt, ['DIRECT']
);
temporalWorkflowCheck(
    $changedResult['comparison']['comparison_id'] !== $first['comparison']['comparison_id']
        && $changedResult['persistence']['status'] === 'RECORDED',
    'Changed exact source snapshot must create a distinct comparison history record.'
);

$failed = false;
try {
    $workflow->compareAndRecord($hypotheses, $assertions, $events, 'hypothesis-a', 'hypothesis-a', $recordedAt);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'PAIR_INVALID');
}
temporalWorkflowCheck($failed, 'Self-comparison must be rejected before persistence.');

$failed = false;
try {
    $workflow->compareAndRecord($hypotheses, $assertions, $events, 'missing-a', 'hypothesis-b', $recordedAt);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'SOURCE_HYPOTHESIS_MISSING');
}
temporalWorkflowCheck($failed, 'Unknown source hypothesis must be rejected.');

echo "PASS: temporal hypothesis comparison workflow fixtures.\n";
