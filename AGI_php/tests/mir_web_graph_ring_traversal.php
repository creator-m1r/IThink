<?php
declare(strict_types=1);

use IThink\AgiPhp\Integration\MirWeb\KnowledgeGraphRingTraversal;

require_once dirname(__DIR__) . '/src/Integration/MirWeb/KnowledgeGraphRingTraversal.php';

function ringCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$graph = new KnowledgeGraphRingTraversal([
    ['from' => 'A', 'to' => 'B', 'relation' => 'is_a', 'order' => 1],
    ['from' => 'C', 'to' => 'B', 'relation' => 'is_a', 'order' => 2],
    ['from' => 'B', 'to' => 'D', 'relation' => 'part_of', 'order' => 1],
    ['from' => 'C', 'to' => 'E', 'relation' => 'uses', 'order' => 1],
    ['from' => 'A', 'to' => 'Z', 'relation' => 'unlisted', 'order' => 0],
], ['is_a' => 1, 'part_of' => 2, 'uses' => 3], 10);

$rings = $graph->around(['A'], 2);
ringCheck(($rings['A']['ring'] ?? null) === 0, 'Seed must be ring zero.');
ringCheck(($rings['B']['ring'] ?? null) === 1, 'Direct neighbor must be ring one.');
ringCheck(($rings['D']['ring'] ?? null) === 2, 'Second-hop neighbor must be ring two.');
ringCheck(($rings['C']['back'] ?? null) === true, 'Incoming relation must be traversable in reverse.');
ringCheck(!isset($rings['Z']), 'Unlisted relation type must not be traversed.');

ringCheck($graph->out('A', 'is_a') === ['B'], 'out() must preserve edge direction.');
ringCheck($graph->out('B', 'is_a') === ['C'], 'Reverse traversal must not change out() direction.');

$nearest = $graph->nearest('A', static fn(string $node): bool => $node === 'D', 2);
ringCheck($nearest !== null && $nearest[0] === 'D' && $nearest[1] === ['A', 'B', 'D'], 'Nearest must return a deterministic path.');

$limited = $graph->around(['A'], 3, 2);
ringCheck(count($limited) === 2, 'Node budget must stop expansion.');

$analogyGraph = new KnowledgeGraphRingTraversal([
    ['from' => 'x1', 'to' => 'shared', 'relation' => 'used_for', 'order' => 1],
    ['from' => 'x2', 'to' => 'shared', 'relation' => 'used_for', 'order' => 2],
    ['from' => 'x1', 'to' => 'x2', 'relation' => 'similar_to', 'order' => 1],
], ['used_for' => 1, 'similar_to' => 2]);
$analogy = $analogyGraph->analogy('x1', ['used_for']);
ringCheck($analogy !== null && $analogy[0] === 'x2' && $analogy[1] === ['shared'], 'Analogy must return shared outgoing targets as a candidate.');

echo "PASS: MIR Web deterministic graph ring traversal.\n";
