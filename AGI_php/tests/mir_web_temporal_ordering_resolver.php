<?php
declare(strict_types=1);

use IThink\AgiPhp\Integration\MirWeb\TemporalOrderingResolver;

require_once dirname(__DIR__) . '/src/Integration/MirWeb/TemporalOrderingResolver.php';

function temporalOrderCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function temporalOrderEvent(string $id): array
{
    return ['format' => 'ithink-temporal-event-candidate/1', 'event_id' => $id];
}

function temporalOrderClaim(string $id, string $before, string $after): array
{
    return [
        'claim_id' => $id,
        'before_event_id' => $before,
        'after_event_id' => $after,
        'basis' => 'HUMAN_REVIEWED_SOURCE_SEQUENCE',
        'review_status' => 'REVIEWED',
        'evidence_ids' => ['evidence:' . $id],
    ];
}

$resolver = new TemporalOrderingResolver();
$a = temporalOrderEvent('event-a');
$b = temporalOrderEvent('event-b');
$c = temporalOrderEvent('event-c');

$total = $resolver->resolve([$a, $b, $c], [
    temporalOrderClaim('claim-ab', 'event-a', 'event-b'),
    temporalOrderClaim('claim-bc', 'event-b', 'event-c'),
]);
temporalOrderCheck($total['resolution_status'] === 'ORDER_TOTAL', 'A fully constrained DAG must resolve as total order.');
temporalOrderCheck($total['topological_layers'] === [['event-a'], ['event-b'], ['event-c']], 'Total order layers must preserve explicit precedence.');
temporalOrderCheck($total['event_relations']['event-c']['predecessor_event_ids'] === ['event-b'], 'Direct predecessor relation must be retained.');

$partial = $resolver->resolve([$a, $b, $c], [
    temporalOrderClaim('claim-ab-only', 'event-a', 'event-b'),
]);
temporalOrderCheck($partial['resolution_status'] === 'ORDER_PARTIAL_AMBIGUOUS', 'Unconstrained events must remain ambiguous, not be ordered by array position.');
temporalOrderCheck($partial['topological_layers'][1] === ['event-b', 'event-c'], 'Independent events must share an ambiguity layer.');

$cycle = $resolver->resolve([$a, $b, $c], [
    temporalOrderClaim('claim-ab-cycle', 'event-a', 'event-b'),
    temporalOrderClaim('claim-bc-cycle', 'event-b', 'event-c'),
    temporalOrderClaim('claim-ca-cycle', 'event-c', 'event-a'),
]);
temporalOrderCheck($cycle['resolution_status'] === 'ORDER_CONFLICT_CYCLE', 'Contradictory precedence cycle must be reported.');
temporalOrderCheck(count($cycle['cycle_event_ids']) === 3, 'Cycle members must be reported.');

$failed = false;
try {
    $unreviewed = temporalOrderClaim('claim-unreviewed', 'event-a', 'event-b');
    $unreviewed['review_status'] = 'UNREVIEWED';
    $resolver->resolve([$a, $b], [$unreviewed]);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'NOT_REVIEWED');
}
temporalOrderCheck($failed, 'Unreviewed ordering assertions must not influence the graph.');

$failed = false;
try {
    $withoutEvidence = temporalOrderClaim('claim-no-evidence', 'event-a', 'event-b');
    $withoutEvidence['evidence_ids'] = [];
    $resolver->resolve([$a, $b], [$withoutEvidence]);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'EVIDENCE_REQUIRED');
}
temporalOrderCheck($failed, 'Ordering claims without evidence must be rejected.');

$failed = false;
try {
    $resolver->resolve([$a, $b], [temporalOrderClaim('claim-unknown-event', 'event-a', 'event-z')]);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'UNKNOWN_EVENT');
}
temporalOrderCheck($failed, 'Claims referencing unknown events must be rejected.');

temporalOrderCheck($a['event_id'] === 'event-a', 'Input event envelopes must remain unchanged.');
echo "PASS: temporal ordering resolver fixtures.\n";
