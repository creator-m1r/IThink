<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Al180AnalogyEvaluator;

function al180Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $message);
    }
}

$sourceNodes = [
    ['concept_id' => 'S-ENERGY', 'label' => 'Energy source'],
    ['concept_id' => 'S-CONVERTER', 'label' => 'Converter'],
    ['concept_id' => 'S-OUTPUT', 'label' => 'Mechanical output'],
    ['concept_id' => 'S-LOAD', 'label' => 'Load'],
];
$targetNodes = [
    ['concept_id' => 'T-ENERGY', 'label' => 'Energy source'],
    ['concept_id' => 'T-CONVERTER', 'label' => 'Converter'],
    ['concept_id' => 'T-OUTPUT', 'label' => 'Electrical output'],
    ['concept_id' => 'T-EXTRA', 'label' => 'Target-specific controller'],
];
$sourceRelations = [
    ['relation_id' => 'SR1', 'from_concept_id' => 'S-ENERGY', 'relation_type' => 'ENABLES', 'to_concept_id' => 'S-CONVERTER', 'source_refs' => ['src:S1']],
    ['relation_id' => 'SR2', 'from_concept_id' => 'S-CONVERTER', 'relation_type' => 'CAUSES', 'to_concept_id' => 'S-OUTPUT', 'source_refs' => ['src:S2']],
    ['relation_id' => 'SR3', 'from_concept_id' => 'S-LOAD', 'relation_type' => 'CONSTRAINS', 'to_concept_id' => 'S-OUTPUT', 'source_refs' => ['src:S3']],
];
$targetRelations = [
    ['relation_id' => 'TR1', 'from_concept_id' => 'T-ENERGY', 'relation_type' => 'ENABLES', 'to_concept_id' => 'T-CONVERTER', 'source_refs' => ['src:T1']],
    ['relation_id' => 'TR2', 'from_concept_id' => 'T-CONVERTER', 'relation_type' => 'HAS_FUNCTION', 'to_concept_id' => 'T-OUTPUT', 'source_refs' => ['src:T2']],
];
$mapping = [
    'S-ENERGY' => 'T-ENERGY',
    'S-CONVERTER' => 'T-CONVERTER',
    'S-OUTPUT' => 'T-OUTPUT',
];

$before = serialize([$sourceNodes, $sourceRelations, $targetNodes, $targetRelations, $mapping]);
$evaluator = new Al180AnalogyEvaluator();
$result = $evaluator->evaluate($sourceNodes, $sourceRelations, $targetNodes, $targetRelations, $mapping, 'AL180-TEST-001', 'explain energy conversion');

al180Check($result['status'] === 'REVIEW_REQUIRED', 'result requires review');
al180Check($result['preserved_relation_count'] === 1, 'one exact relation preserved');
al180Check($result['structural_conflict_count'] === 1, 'different relation type is a conflict');
al180Check($result['transfer_candidate_count'] === 0, 'conflicting relation is not transferred as a candidate');
al180Check($result['unmapped_relation_count'] === 1, 'relation with unmapped argument retained');
al180Check($result['unmapped_source_nodes'] === ['S-LOAD'], 'unmapped source node retained');
al180Check($result['unmapped_target_nodes'] === ['T-EXTRA'], 'target-only node retained');
al180Check($result['target_goal'] === 'explain energy conversion', 'target goal retained separately');
al180Check($result['target_relevance_status'] === 'GOAL_DECLARED_NOT_EVALUATED', 'goal is not treated as evaluated relevance');
$candidateResult = $evaluator->evaluate($sourceNodes, $sourceRelations, $targetNodes, [$targetRelations[0]], $mapping, 'AL180-TEST-003');
al180Check($candidateResult['transfer_candidate_count'] === 1, 'missing target counterpart creates one candidate');
al180Check($candidateResult['transfer_candidates'][0]['status'] === 'UNVERIFIED', 'transfer candidate remains unverified');
al180Check($candidateResult['invariants']['transfer_candidates_admitted'] === false, 'transfer candidate is not admitted');
al180Check($candidateResult['invariants']['source_graph_unchanged'] === true, 'source graph remains unchanged');
al180Check($candidateResult['invariants']['target_graph_unchanged'] === true, 'target graph remains unchanged');

al180Check($result['invariants']['target_graph_mutated'] === false, 'target graph never mutated');
al180Check($result['invariants']['transfer_candidates_admitted'] === false, 'candidate never admitted');
al180Check(serialize([$sourceNodes, $sourceRelations, $targetNodes, $targetRelations, $mapping]) === $before, 'input structures unchanged');

$badMappingRejected = false;
try {
    $evaluator->evaluate($sourceNodes, $sourceRelations, $targetNodes, $targetRelations,
        ['S-ENERGY' => 'T-ENERGY', 'S-CONVERTER' => 'T-ENERGY'], 'AL180-TEST-002');
} catch (InvalidArgumentException $error) {
    $badMappingRejected = str_contains($error->getMessage(), 'NON_INJECTIVE_MAPPING');
}
al180Check($badMappingRejected, 'many-to-one mapping rejected in strict mode');

echo "PASS: AL-180 analogy evaluator checks\n";
