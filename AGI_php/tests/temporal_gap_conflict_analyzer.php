<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\TemporalLobe\TemporalGapConflictAnalyzer;

require_once dirname(__DIR__) . '/src/Brain/TemporalLobe/TemporalGapConflictAnalyzer.php';

function temporalGapCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function temporalGapEvent(string $id): array
{
    return [
        'format' => 'ithink-temporal-event-candidate/1',
        'event_id' => $id,
        'evidence' => [['evidence_id' => 'evidence:' . $id]],
    ];
}

function temporalAssertion(string $id, string $event, string $value, string $from, string $to): array
{
    return [
        'assertion_id' => $id,
        'event_id' => $event,
        'entity_ref' => 'entity:machine-1',
        'property_ref' => 'property:status',
        'value_fingerprint' => $value,
        'valid_from' => $from,
        'valid_to' => $to,
        'evidence_ids' => ['evidence:' . $event],
        'review_status' => 'REVIEWED',
    ];
}

$analyzer = new TemporalGapConflictAnalyzer();
$events = [temporalGapEvent('event-a'), temporalGapEvent('event-b'), temporalGapEvent('event-c')];
$assertions = [
    temporalAssertion('assertion-a', 'event-a', 'value:running', '2026-01-01T00:00:00Z', '2026-01-10T00:00:00Z'),
    temporalAssertion('assertion-b', 'event-b', 'value:stopped', '2026-01-05T00:00:00Z', '2026-01-08T00:00:00Z'),
];
$windows = [[
    'window_id' => 'window-main',
    'entity_ref' => 'entity:machine-1',
    'property_ref' => 'property:status',
    'from' => '2026-01-01T00:00:00Z',
    'to' => '2026-01-10T00:00:00Z',
]];
$coverage = [[
    'window_id' => 'coverage-left',
    'entity_ref' => 'entity:machine-1',
    'property_ref' => 'property:status',
    'from' => '2026-01-01T00:00:00Z',
    'to' => '2026-01-03T00:00:00Z',
    'event_id' => 'event-a',
    'evidence_ids' => ['evidence:event-a'],
], [
    'window_id' => 'coverage-right',
    'entity_ref' => 'entity:machine-1',
    'property_ref' => 'property:status',
    'from' => '2026-01-07T00:00:00Z',
    'to' => '2026-01-10T00:00:00Z',
    'event_id' => 'event-c',
    'evidence_ids' => ['evidence:event-c'],
]];

$result = $analyzer->analyze($events, $assertions, $windows, $coverage);
temporalGapCheck($result['analysis_status'] === 'CONFLICTS_AND_GAPS_FOUND', 'Conflict and evidence gap must both be reported.');
temporalGapCheck(count($result['conflicts']) === 1, 'Overlapping differing reviewed values must produce one conflict.');
temporalGapCheck($result['conflicts'][0]['overlap']['from'] === '2026-01-05T00:00:00Z', 'Conflict overlap start must be exact.');
temporalGapCheck(count($result['gaps']) === 1, 'Coverage subtraction must return one uncovered interval.');
temporalGapCheck($result['gaps'][0]['from'] === '2026-01-03T00:00:00Z', 'Gap start must be exact.');
temporalGapCheck($result['gaps'][0]['to'] === '2026-01-07T00:00:00Z', 'Gap end must be exact.');
temporalGapCheck($result['gaps'][0]['interpretation'] === 'UNKNOWN_NOT_PROOF_OF_NO_EVENT', 'A gap must not be interpreted as no event.');
temporalGapCheck($result['entity_identity_resolution'] === 'NOT_PERFORMED', 'Entity identity must not be inferred.');

$noConflict = $analyzer->analyze($events, [
    temporalAssertion('assertion-same-a', 'event-a', 'value:same', '2026-01-01T00:00:00Z', '2026-01-05T00:00:00Z'),
    temporalAssertion('assertion-same-b', 'event-b', 'value:same', '2026-01-03T00:00:00Z', '2026-01-08T00:00:00Z'),
], [], []);
temporalGapCheck($noConflict['conflicts'] === [], 'Same value fingerprints must not conflict.');

$disjoint = $analyzer->analyze($events, [
    temporalAssertion('assertion-disjoint-a', 'event-a', 'value:one', '2026-01-01T00:00:00Z', '2026-01-03T00:00:00Z'),
    temporalAssertion('assertion-disjoint-b', 'event-b', 'value:two', '2026-01-03T00:00:00Z', '2026-01-05T00:00:00Z'),
], [], []);
temporalGapCheck($disjoint['conflicts'] === [], 'Adjacent half-open intervals must not overlap.');

$failed = false;
try {
    $bad = temporalAssertion('assertion-bad', 'event-a', 'value:x', '2026-01-02T00:00:00Z', '2026-01-01T00:00:00Z');
    $analyzer->analyze($events, [$bad], [], []);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'INTERVAL_NOT_POSITIVE');
}
temporalGapCheck($failed, 'Non-positive assertion intervals must be rejected.');

$failed = false;
try {
    $bad = temporalAssertion('assertion-unknown-evidence', 'event-a', 'value:x', '2026-01-01T00:00:00Z', '2026-01-02T00:00:00Z');
    $bad['evidence_ids'] = ['evidence:missing'];
    $analyzer->analyze($events, [$bad], [], []);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'EVIDENCE_INVALID_OR_UNKNOWN');
}
temporalGapCheck($failed, 'Assertions must cite evidence attached to input events.');

$failed = false;
try {
    $bad = temporalAssertion('assertion-fractional-time', 'event-a', 'value:x', '2026-01-01T00:00:00.500Z', '2026-01-02T00:00:00Z');
    $analyzer->analyze($events, [$bad], [], []);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'SECOND_PRECISION');
}
temporalGapCheck($failed, 'Fractional-second values must be rejected until subsecond interval arithmetic is implemented.');

$failed = false;
try {
    $bad = temporalAssertion('assertion-cross-event-evidence', 'event-a', 'value:x', '2026-01-01T00:00:00Z', '2026-01-02T00:00:00Z');
    $bad['evidence_ids'] = ['evidence:event-b'];
    $analyzer->analyze($events, [$bad], [], []);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'EVIDENCE_INVALID_OR_UNKNOWN');
}
temporalGapCheck($failed, 'Assertion evidence must belong to its own referenced event.');

$failed = false;
try {
    $bad = temporalAssertion('assertion-invalid-calendar', 'event-a', 'value:x', '2026-02-31T00:00:00Z', '2026-03-02T00:00:00Z');
    $analyzer->analyze($events, [$bad], [], []);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'INVALID_CALENDAR_VALUE');
}
temporalGapCheck($failed, 'Invalid calendar dates must not be normalized silently.');

$failed = false;
try {
    $bad = temporalAssertion('assertion-unreviewed', 'event-a', 'value:x', '2026-01-01T00:00:00Z', '2026-01-02T00:00:00Z');
    $bad['review_status'] = 'UNREVIEWED';
    $analyzer->analyze($events, [$bad], [], []);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'NOT_REVIEWED');
}
temporalGapCheck($failed, 'Unreviewed assertions must not produce conflict conclusions.');

echo "PASS: temporal gap/conflict analyzer fixtures.\n";
