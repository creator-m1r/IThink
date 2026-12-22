<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Al178MemoryConsolidator;

function al178Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $message);
    }
}

$episodes = [
    [
        'episode_id' => 'EP-001',
        'context' => ['domain' => 'workshop', 'environment' => 'indoor'],
        'features' => [[
            'feature_type' => 'relation:part_of',
            'value' => ['whole' => 'assembly-A', 'part' => 'component-X'],
            'polarity' => 'SUPPORTS',
            'source_refs' => ['source:001#L1-L4'],
            'source_independence_group' => 'dataset-A',
        ]],
    ],
    [
        'episode_id' => 'EP-002',
        'context' => ['domain' => 'workshop', 'environment' => 'indoor'],
        'features' => [[
            'feature_type' => 'relation:part_of',
            'value' => ['part' => 'component-X', 'whole' => 'assembly-A'],
            'polarity' => 'SUPPORTS',
            'source_refs' => ['source:002#L3-L8'],
            'source_independence_group' => 'dataset-B',
        ]],
    ],
    [
        'episode_id' => 'EP-003',
        'context' => ['domain' => 'workshop', 'environment' => 'indoor'],
        'features' => [[
            'feature_type' => 'relation:part_of',
            'value' => ['whole' => 'assembly-A', 'part' => 'component-X'],
            'polarity' => 'SUPPORTS',
            'source_refs' => ['source:003#L2-L5'],
            'source_independence_group' => 'dataset-C',
        ]],
    ],
    [
        'episode_id' => 'EP-004',
        'context' => ['domain' => 'workshop', 'environment' => 'indoor'],
        'features' => [[
            'feature_type' => 'relation:part_of',
            'value' => ['whole' => 'assembly-A', 'part' => 'component-X'],
            'polarity' => 'COUNTEREXAMPLE',
            'source_refs' => ['source:004#L1-L2'],
            'source_independence_group' => 'dataset-D',
        ]],
    ],
    [
        'episode_id' => 'EP-005',
        'features' => [[
            'feature_type' => 'state:temperature',
            'value' => 'UNKNOWN',
            'polarity' => 'UNKNOWN',
            'source_refs' => [],
        ]],
    ],
    [
        'episode_id' => 'EP-006',
        'features' => [[
            'feature_type' => 'state:pressure',
            'value' => 1.5,
            'polarity' => 'SUPPORTS',
            'source_refs' => [],
        ]],
    ],
];

$before = serialize($episodes);
$consolidator = new Al178MemoryConsolidator();
$result = $consolidator->generateCandidates($episodes, 'RUN-TEST-001', 3);

al178Check($result['status'] === 'CANDIDATES_ONLY', 'run emits candidates only');
al178Check($result['candidate_count'] === 1, 'one recurring typed feature candidate is found');
al178Check($result['candidates'][0]['status'] === 'COUNTEREXAMPLE_CONFLICT', 'counterexample blocks clean validation status');
al178Check($result['candidates'][0]['support_count'] === 3, 'support is counted by unique episode');
al178Check($result['candidates'][0]['counterexample_count'] === 1, 'counterexample remains visible');
al178Check(count($result['unknown_features']) === 1, 'unknown feature is preserved separately');
al178Check(count($result['excluded_features']) === 1, 'feature without provenance is excluded from support');
al178Check($result['invariants']['canonical_knowledge_changed'] === false, 'canonical knowledge is not modified');
al178Check(serialize($episodes) === $before, 'input episodes remain unchanged');

$independentOnly = array_slice($episodes, 0, 3);
$second = $consolidator->generateCandidates($independentOnly, 'RUN-TEST-002', 3);
al178Check($second['candidates'][0]['status'] === 'CANDIDATE_FOR_VALIDATION', 'independent source groups allow validation candidate');
al178Check($second['candidates'][0]['independent_source_group_count'] === 3, 'independent source groups are counted separately');

$unknownIndependence = $independentOnly;
foreach ($unknownIndependence as &$episode) {
    unset($episode['features'][0]['source_independence_group']);
}
unset($episode);
$third = $consolidator->generateCandidates($unknownIndependence, 'RUN-TEST-003', 3);
al178Check($third['candidates'][0]['status'] === 'REPLICATION_PENDING', 'unknown source independence does not count as replication');

$duplicateRejected = false;
try {
    $consolidator->generateCandidates([$episodes[0], $episodes[0]], 'RUN-TEST-004', 2);
} catch (InvalidArgumentException $error) {
    $duplicateRejected = str_contains($error->getMessage(), 'Duplicate episode_id');
}
al178Check($duplicateRejected, 'duplicate episode IDs are rejected');

echo "PASS: AL-178 deterministic recurrence candidate checks\n";
