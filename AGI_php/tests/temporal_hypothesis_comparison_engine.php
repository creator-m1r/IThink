<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\TemporalLobe\TemporalHypothesisComparisonEngine;

require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/TemporalHypothesisComparisonEngine.php';

function temporalComparisonCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$from = '2026-01-03T00:00:00Z';
$to = '2026-01-07T00:00:00Z';
$events = [
    ['format' => 'ithink-temporal-event-candidate/1', 'event_id' => 'event-a', 'execution_status' => 'NOT_EXECUTABLE', 'replay_status' => 'PROHIBITED', 'evidence' => [
        ['evidence_id' => 'evidence-shared', 'evidence_classification' => 'DIRECT'],
        ['evidence_id' => 'evidence-a', 'evidence_classification' => 'INDIRECT'],
    ]],
    ['format' => 'ithink-temporal-event-candidate/1', 'event_id' => 'event-b', 'execution_status' => 'NOT_EXECUTABLE', 'replay_status' => 'PROHIBITED', 'evidence' => [
        ['evidence_id' => 'evidence-shared', 'evidence_classification' => 'DIRECT'],
        ['evidence_id' => 'evidence-b'],
    ]],
    ['format' => 'ithink-temporal-event-candidate/1', 'event_id' => 'event-c', 'execution_status' => 'NOT_EXECUTABLE', 'replay_status' => 'PROHIBITED', 'evidence' => [
        ['evidence_id' => 'evidence-c', 'evidence_classification' => 'ASSUMPTION'],
    ]],
];
$assertions = [
    ['assertion_id' => 'assertion-a', 'event_id' => 'event-a', 'entity_ref' => 'entity:1',
        'property_ref' => 'property:state', 'value_fingerprint' => 'value:running',
        'valid_from' => '2026-01-01T00:00:00Z', 'valid_to' => '2026-01-10T00:00:00Z',
        'evidence_ids' => ['evidence-shared', 'evidence-a'], 'review_status' => 'REVIEWED'],
    ['assertion_id' => 'assertion-b', 'event_id' => 'event-b', 'entity_ref' => 'entity:1',
        'property_ref' => 'property:state', 'value_fingerprint' => 'value:stopped',
        'valid_from' => '2026-01-02T00:00:00Z', 'valid_to' => '2026-01-08T00:00:00Z',
        'evidence_ids' => ['evidence-shared', 'evidence-b'], 'review_status' => 'REVIEWED'],
    ['assertion_id' => 'assertion-c', 'event_id' => 'event-c', 'entity_ref' => 'entity:2',
        'property_ref' => 'property:state', 'value_fingerprint' => 'value:unknown',
        'valid_from' => '2026-01-01T00:00:00Z', 'valid_to' => '2026-01-10T00:00:00Z',
        'evidence_ids' => ['evidence-c'], 'review_status' => 'REVIEWED'],
];
$hypotheses = [
    'format' => 'ithink-temporal-state-hypotheses/1',
    'hypotheses' => [
        ['hypothesis_id' => 'hypothesis-a', 'scope_id' => 'scope-1', 'entity_ref' => 'entity:1',
            'property_ref' => 'property:state', 'valid_interval' => ['from' => $from, 'to' => $to, 'semantics' => '[FROM, TO)'],
            'state_value_fingerprint' => 'value:running', 'supporting_assertion_ids' => ['assertion-a'],
            'supporting_event_ids' => ['event-a'], 'evidence_ids' => ['evidence-shared', 'evidence-a']],
        ['hypothesis_id' => 'hypothesis-b', 'scope_id' => 'scope-1', 'entity_ref' => 'entity:1',
            'property_ref' => 'property:state', 'valid_interval' => ['from' => $from, 'to' => $to, 'semantics' => '[FROM, TO)'],
            'state_value_fingerprint' => 'value:stopped', 'supporting_assertion_ids' => ['assertion-b'],
            'supporting_event_ids' => ['event-b'], 'evidence_ids' => ['evidence-shared', 'evidence-b']],
        ['hypothesis_id' => 'hypothesis-c', 'scope_id' => 'scope-2', 'entity_ref' => 'entity:2',
            'property_ref' => 'property:state', 'valid_interval' => ['from' => $from, 'to' => $to, 'semantics' => '[FROM, TO)'],
            'state_value_fingerprint' => 'value:unknown', 'supporting_assertion_ids' => ['assertion-c'],
            'supporting_event_ids' => ['event-c'], 'evidence_ids' => ['evidence-c']],
    ],
];
$beforeHypotheses = $hypotheses;
$beforeAssertions = $assertions;
$engine = new TemporalHypothesisComparisonEngine();
$result = $engine->compare($hypotheses, $assertions, $events, [
    ['left_hypothesis_id' => 'hypothesis-a', 'right_hypothesis_id' => 'hypothesis-b'],
    ['left_hypothesis_id' => 'hypothesis-a', 'right_hypothesis_id' => 'hypothesis-c'],
], ['DIRECT', 'INDIRECT']);

temporalComparisonCheck($result['comparison_count'] === 2, 'Both explicitly requested pairs must be compared.');
$conflict = null;
$notComparable = null;
foreach ($result['comparisons'] as $comparison) {
    if ($comparison['status'] === 'VALUE_DISAGREEMENT_REQUIRES_REVIEW') {
        $conflict = $comparison;
    }
    if ($comparison['status'] === 'NOT_COMPARABLE') {
        $notComparable = $comparison;
    }
}
temporalComparisonCheck($conflict !== null, 'Different values in the same exact scope must be flagged for review.');
temporalComparisonCheck(
    preg_match('/^[a-f0-9]{64}$/D', $conflict['left_hypothesis_snapshot_sha256']) === 1
        && preg_match('/^[a-f0-9]{64}$/D', $conflict['right_hypothesis_snapshot_sha256']) === 1,
    'Comparison must bind both exact source hypothesis snapshots by SHA-256.'
);
temporalComparisonCheck($conflict['common_evidence_ids'] === ['evidence-shared'], 'Shared evidence must be identified exactly.');
temporalComparisonCheck(count($conflict['assertion_disagreements']) === 1, 'Incompatible source assertions must be linked.');
temporalComparisonCheck($conflict['evidence_classifications']['evidence-shared'] === 'DIRECT', 'Explicit evidence classification must be preserved.');
temporalComparisonCheck($conflict['evidence_classifications']['evidence-b'] === 'EVIDENCE_CLASSIFICATION_UNKNOWN', 'Unclassified evidence must remain unknown.');
temporalComparisonCheck($conflict['missing_required_classes']['left'] === [], 'Available required classes must not be reported missing.');
temporalComparisonCheck($conflict['missing_required_classes']['right'] === ['INDIRECT'], 'Missing required class must be reported per hypothesis.');
temporalComparisonCheck($notComparable !== null, 'Different scopes must not be treated as conflicting.');
temporalComparisonCheck($result['winner_selection'] === 'PROHIBITED', 'Comparison must not select a winner.');
temporalComparisonCheck($hypotheses === $beforeHypotheses && $assertions === $beforeAssertions, 'Inputs must remain immutable.');

$same = $engine->compare(['format' => 'ithink-temporal-state-hypotheses/1', 'hypotheses' => [
    $hypotheses['hypotheses'][0],
    array_merge($hypotheses['hypotheses'][0], ['hypothesis_id' => 'hypothesis-a-copy']),
]], $assertions, $events, [
    ['left_hypothesis_id' => 'hypothesis-a', 'right_hypothesis_id' => 'hypothesis-a-copy'],
]);
temporalComparisonCheck($same['comparisons'][0]['status'] === 'SAME_VALUE_FINGERPRINT', 'Equal value fingerprints must be distinguished from disagreement.');
$reverse = $engine->compare($hypotheses, $assertions, $events, [
    ['left_hypothesis_id' => 'hypothesis-b', 'right_hypothesis_id' => 'hypothesis-a'],
], ['DIRECT', 'INDIRECT']);
temporalComparisonCheck(
    $reverse['comparisons'][0]['comparison_id'] === $conflict['comparison_id'],
    'Reversing the requested pair must preserve canonical comparison identity.'
);
$annotatedHypotheses = $hypotheses;
$annotatedHypotheses['hypotheses'][0]['source_annotation'] = 'new provenance note';
$annotated = $engine->compare($annotatedHypotheses, $assertions, $events, [
    ['left_hypothesis_id' => 'hypothesis-a', 'right_hypothesis_id' => 'hypothesis-b'],
]);
temporalComparisonCheck(
    $annotated['comparisons'][0]['comparison_id'] !== $conflict['comparison_id'],
    'A changed source hypothesis snapshot must produce a distinct comparison identity.'
);

$failed = false;
try {
    $bad = $hypotheses;
    $bad['hypotheses'][0]['supporting_assertion_ids'] = ['assertion-b'];
    $engine->compare($bad, $assertions, $events, [
        ['left_hypothesis_id' => 'hypothesis-a', 'right_hypothesis_id' => 'hypothesis-b'],
    ]);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'SOURCE_MISMATCH');
}
temporalComparisonCheck($failed, 'Hypotheses must be re-bound to their exact source assertion.');

$failed = false;
try {
    $engine->compare($hypotheses, $assertions, $events, [
        ['left_hypothesis_id' => 'hypothesis-a', 'right_hypothesis_id' => 'hypothesis-b'],
    ], [], 0);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'LIMIT_OUT_OF_RANGE');
}
temporalComparisonCheck($failed, 'Invalid comparison limit must be rejected.');

$failed = false;
try {
    $engine->compare($hypotheses, $assertions, $events, [
        ['left_hypothesis_id' => 'hypothesis-a', 'right_hypothesis_id' => 'hypothesis-b'],
        ['left_hypothesis_id' => 'hypothesis-b', 'right_hypothesis_id' => 'hypothesis-a'],
    ]);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'PAIR_DUPLICATE');
}
temporalComparisonCheck($failed, 'The same unordered pair must not be compared twice.');

$failed = false;
try {
    $engine->compare($hypotheses, $assertions, $events, [
        ['left_hypothesis_id' => 'hypothesis-a', 'right_hypothesis_id' => 'hypothesis-b'],
    ], [], 1);
    $engine->compare($hypotheses, $assertions, $events, [
        ['left_hypothesis_id' => 'hypothesis-a', 'right_hypothesis_id' => 'hypothesis-b'],
        ['left_hypothesis_id' => 'hypothesis-a', 'right_hypothesis_id' => 'hypothesis-c'],
    ], [], 1);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'LIMIT_EXCEEDED');
}
temporalComparisonCheck($failed, 'Comparison overflow must fail explicitly without truncating pairs.');

$failed = false;
try {
    $unsafeEvents = $events;
    $unsafeEvents[0]['execution_status'] = 'EXECUTABLE';
    $engine->compare($hypotheses, $assertions, $unsafeEvents, [
        ['left_hypothesis_id' => 'hypothesis-a', 'right_hypothesis_id' => 'hypothesis-b'],
    ]);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'EVENT_INVALID');
}
temporalComparisonCheck($failed, 'Executable or replayable events must be rejected.');

$failed = false;
try {
    $engine->compare($hypotheses, $assertions, $events, [
        ['left_hypothesis_id' => 'hypothesis-a', 'right_hypothesis_id' => 'hypothesis-b'],
    ], [], 512, 1);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'INPUT_LIMIT_EXCEEDED');
}
temporalComparisonCheck($failed, 'Event input bound must reject oversized input without partial output.');

echo "PASS: temporal hypothesis comparison fixtures.\n";
