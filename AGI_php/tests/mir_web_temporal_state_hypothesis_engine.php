<?php
declare(strict_types=1);

use IThink\AgiPhp\Integration\MirWeb\TemporalStateHypothesisEngine;

require_once dirname(__DIR__) . '/src/Integration/MirWeb/TemporalStateHypothesisEngine.php';

function temporalHypothesisCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function temporalHypothesisEvent(string $id): array
{
    return ['format' => 'ithink-temporal-event-candidate/1', 'event_id' => $id, 'evidence' => [['evidence_id' => 'evidence:' . $id]]];
}

function temporalHypothesisAssertion(string $id, string $event, string $value, string $from, string $to): array
{
    return [
        'assertion_id' => $id,
        'event_id' => $event,
        'entity_ref' => 'entity:machine-1',
        'property_ref' => 'property:operating-state',
        'value_fingerprint' => $value,
        'valid_from' => $from,
        'valid_to' => $to,
        'evidence_ids' => ['evidence:' . $event],
        'review_status' => 'REVIEWED',
    ];
}

$events = [temporalHypothesisEvent('event-a'), temporalHypothesisEvent('event-b'), temporalHypothesisEvent('event-c')];
$order = [
    'format' => 'ithink-temporal-order-resolution/1',
    'resolution_status' => 'ORDER_PARTIAL_AMBIGUOUS',
    'event_count' => 3,
    'event_relations' => [
        'event-a' => ['event_id' => 'event-a'],
        'event-b' => ['event_id' => 'event-b'],
        'event-c' => ['event_id' => 'event-c'],
    ],
];
$scope = [[
    'scope_id' => 'scope-january',
    'entity_ref' => 'entity:machine-1',
    'property_ref' => 'property:operating-state',
    'from' => '2026-01-03T00:00:00Z',
    'to' => '2026-01-07T00:00:00Z',
]];
$engine = new TemporalStateHypothesisEngine();
$assertions = [
    temporalHypothesisAssertion('assertion-running', 'event-a', 'value:running', '2026-01-01T00:00:00Z', '2026-01-10T00:00:00Z'),
    temporalHypothesisAssertion('assertion-stopped', 'event-b', 'value:stopped', '2026-01-02T00:00:00Z', '2026-01-08T00:00:00Z'),
];
$before = $assertions;
$result = $engine->generate($events, $order, $assertions, $scope);
temporalHypothesisCheck($result['generation_status'] === 'CANDIDATES_GENERATED', 'Explicit assertions must produce candidate hypotheses.');
temporalHypothesisCheck($result['hypothesis_count'] === 2, 'Contradictory explicit values must remain separate alternatives.');
temporalHypothesisCheck($result['hypotheses'][0]['status'] === 'ALTERNATIVE_UNRESOLVED', 'Conflicting alternatives must remain unresolved.');
temporalHypothesisCheck($result['hypotheses'][0]['selection_status'] === 'NOT_SELECTED', 'The engine must not select a winning alternative.');
temporalHypothesisCheck($result['ordering_used_to_select_hypothesis'] === false, 'Partial event order must not select a state value.');
temporalHypothesisCheck($result['transition_inference'] === 'PROHIBITED', 'The engine must not invent transitions.');
temporalHypothesisCheck($assertions === $before, 'Input assertions must remain unchanged.');

$reorderedInput = $engine->generate(array_reverse($events), $order, $assertions, $scope);
temporalHypothesisCheck($reorderedInput['hypothesis_count'] === 2, 'Input event array order must not affect exact event-set validation or hypothesis generation.');

$sameValue = $engine->generate($events, $order, [
    temporalHypothesisAssertion('assertion-same-a', 'event-a', 'value:running', '2026-01-01T00:00:00Z', '2026-01-10T00:00:00Z'),
    temporalHypothesisAssertion('assertion-same-b', 'event-b', 'value:running', '2026-01-02T00:00:00Z', '2026-01-08T00:00:00Z'),
], $scope);
temporalHypothesisCheck($sameValue['hypothesis_count'] === 1, 'Same value fingerprints must form one evidence-backed candidate.');
temporalHypothesisCheck(count($sameValue['hypotheses'][0]['supporting_assertion_ids']) === 2, 'All matching supporting assertions must be retained.');

$partialCoverage = $engine->generate($events, $order, [
    temporalHypothesisAssertion('assertion-partial', 'event-a', 'value:running', '2026-01-04T00:00:00Z', '2026-01-06T00:00:00Z'),
], $scope);
temporalHypothesisCheck($partialCoverage['hypothesis_count'] === 0, 'An assertion that covers only part of the scope must not be extrapolated.');
temporalHypothesisCheck($partialCoverage['unknown_scopes'][0]['status'] === 'UNKNOWN_PARTIAL_ASSERTION_COVERAGE', 'Partial evidence must be explicitly classified as incomplete.');

$noEvidence = $engine->generate($events, $order, [], $scope);
temporalHypothesisCheck($noEvidence['unknown_scopes'][0]['status'] === 'UNKNOWN_NO_ASSERTION_COVERS_SCOPE', 'No assertion must remain unknown, not become a negative fact.');

$failed = false;
try {
    $bad = temporalHypothesisAssertion('assertion-detached', 'event-a', 'value:x', '2026-01-01T00:00:00Z', '2026-01-10T00:00:00Z');
    $bad['evidence_ids'] = ['evidence:event-c'];
    $engine->generate($events, $order, [$bad], $scope);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'EVIDENCE_INVALID');
}
temporalHypothesisCheck($failed, 'Assertion evidence must belong to its own event.');

$failed = false;
try {
    $engine->generate($events, [
        'format' => 'ithink-temporal-order-resolution/1',
        'resolution_status' => 'ORDER_CONFLICT_CYCLE',
        'event_count' => 3,
    'event_relations' => [
        'event-a' => ['event_id' => 'event-a'],
        'event-b' => ['event_id' => 'event-b'],
        'event-c' => ['event_id' => 'event-c'],
    ],
    ], $assertions, $scope);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'NOT_USABLE');
}
temporalHypothesisCheck($failed, 'A cyclic ordering result must block hypothesis generation.');

$failed = false;
try {
    $badOrder = $order;
    unset($badOrder['event_relations']['event-c']);
    $engine->generate($events, $badOrder, $assertions, $scope);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'EVENT_SET_MISMATCH');
}
temporalHypothesisCheck($failed, 'Ordering resolution must refer to the exact same event set.');

$failed = false;
try {
    $engine->generate($events, $order, $assertions, $scope, 1);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'LIMIT_EXCEEDED');
}
temporalHypothesisCheck($failed, 'The engine must reject overflow instead of silently truncating branches.');

echo "PASS: temporal state hypothesis engine fixtures.\n";
