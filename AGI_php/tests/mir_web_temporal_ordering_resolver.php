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
    return ['format' => 'ithink-temporal-event-candidate/1', 'event_id' => $id, 'evidence' => [['evidence_id' => 'evidence:temporal-order']]];
}

function temporalOrderClaim(string $id, string $before, string $after): array
{
    return [
        'claim_id' => $id,
        'before_event_id' => $before,
        'after_event_id' => $after,
        'basis' => 'HUMAN_REVIEWED_SOURCE_SEQUENCE',
        'review_status' => 'REVIEWED',
        'evidence_ids' => ['evidence:temporal-order'],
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
temporalOrderCheck($partial['topological_layers'][0] === ['event-a', 'event-c'] && $partial['topological_layers'][1] === ['event-b'], 'Independent events must share an ambiguity layer.');

$cycle = $resolver->resolve([$a, $b, $c], [
    temporalOrderClaim('claim-ab-cycle', 'event-a', 'event-b'),
    temporalOrderClaim('claim-bc-cycle', 'event-b', 'event-c'),
    temporalOrderClaim('claim-ca-cycle', 'event-c', 'event-a'),
]);
temporalOrderCheck($cycle['resolution_status'] === 'ORDER_CONFLICT_CYCLE', 'Contradictory precedence cycle must be reported.');
temporalOrderCheck(count($cycle['cycle_event_ids']) === 3, 'Cycle members must be reported.');
temporalOrderCheck($cycle['blocked_event_ids'] === ['event-a', 'event-b', 'event-c'], 'All nodes blocked by a cycle must be reported separately.');

$tail = temporalOrderEvent('event-tail');
$cycleWithTail = $resolver->resolve([$a, $b, $c, $tail], [
    temporalOrderClaim('claim-ab-tail', 'event-a', 'event-b'),
    temporalOrderClaim('claim-bc-tail', 'event-b', 'event-c'),
    temporalOrderClaim('claim-ca-tail', 'event-c', 'event-a'),
    temporalOrderClaim('claim-ct-tail', 'event-c', 'event-tail'),
]);
temporalOrderCheck($cycleWithTail['cycle_event_ids'] === ['event-a', 'event-b', 'event-c'], 'Downstream blocked events must not be mislabeled as cycle members.');
temporalOrderCheck($cycleWithTail['blocked_event_ids'] === ['event-a', 'event-b', 'event-c', 'event-tail'], 'Downstream blocked events must remain visible.');

$longEvents = [];
$longClaims = [];
for ($index = 0; $index < 256; $index++) {
    $id = sprintf('event-long-%03d', $index);
    $longEvents[] = temporalOrderEvent($id);
    if ($index > 0) {
        $previous = sprintf('event-long-%03d', $index - 1);
        $longClaims[] = temporalOrderClaim(sprintf('claim-long-%03d', $index), $previous, $id);
    }
}
$longChain = $resolver->resolve($longEvents, $longClaims);
temporalOrderCheck($longChain['resolution_status'] === 'ORDER_TOTAL', 'A long explicit chain must resolve without relying on recursive graph traversal.');
temporalOrderCheck(count($longChain['topological_layers']) === 256, 'Every event in a long chain must occupy its own layer.');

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
    $unknownEvidence = temporalOrderClaim('claim-unknown-evidence', 'event-a', 'event-b');
    $unknownEvidence['evidence_ids'] = ['evidence:not-attached-to-events'];
    $resolver->resolve([$a, $b], [$unknownEvidence]);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'EVIDENCE_UNKNOWN');
}
temporalOrderCheck($failed, 'Ordering claims must reference evidence attached to an input event.');

$failed = false;
try {
    $resolver->resolve([$a, $b], [temporalOrderClaim('claim-unknown-event', 'event-a', 'event-z')]);
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'UNKNOWN_EVENT');
}
temporalOrderCheck($failed, 'Claims referencing unknown events must be rejected.');

temporalOrderCheck($a['event_id'] === 'event-a', 'Input event envelopes must remain unchanged.');
echo "PASS: temporal ordering resolver fixtures.\n";
