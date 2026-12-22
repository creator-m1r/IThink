<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Al179ConceptGraphBuilder;

function al179Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $message);
    }
}

$concepts = [
    ['concept_id' => 'C-MACHINE', 'label' => 'Machine', 'source_refs' => ['src:1'], 'epistemic_status' => 'SOURCE_REPORTED'],
    ['concept_id' => 'C-PUMP', 'label' => 'Pump', 'source_refs' => ['src:2'], 'epistemic_status' => 'SOURCE_REPORTED'],
    ['concept_id' => 'C-IMPELLER', 'label' => 'Impeller', 'source_refs' => ['src:3'], 'epistemic_status' => 'OBSERVED'],
    ['concept_id' => 'C-FLUID', 'label' => 'Fluid', 'source_refs' => ['src:4'], 'epistemic_status' => 'SOURCE_REPORTED'],
    ['concept_id' => 'C-PROCESS', 'label' => 'Fluid transport', 'source_refs' => ['src:5'], 'epistemic_status' => 'HYPOTHESIS'],
];
$relations = [
    ['relation_id' => 'R1', 'from_concept_id' => 'C-PUMP', 'relation_type' => 'IS_A', 'to_concept_id' => 'C-MACHINE', 'source_refs' => ['src:2'], 'epistemic_status' => 'SOURCE_REPORTED'],
    ['relation_id' => 'R2', 'from_concept_id' => 'C-IMPELLER', 'relation_type' => 'PART_OF', 'to_concept_id' => 'C-PUMP', 'source_refs' => ['src:3'], 'epistemic_status' => 'OBSERVED'],
    ['relation_id' => 'R3', 'from_concept_id' => 'C-PUMP', 'relation_type' => 'HAS_FUNCTION', 'to_concept_id' => 'C-PROCESS', 'source_refs' => ['src:5'], 'epistemic_status' => 'HYPOTHESIS'],
    ['relation_id' => 'R4', 'from_concept_id' => 'C-PUMP', 'relation_type' => 'ANALOGOUS_TO', 'to_concept_id' => 'C-FLUID', 'source_refs' => ['src:6'], 'epistemic_status' => 'HYPOTHESIS'],
    ['relation_id' => 'R5', 'from_concept_id' => 'C-MACHINE', 'relation_type' => 'IS_A', 'to_concept_id' => 'C-PUMP', 'source_refs' => ['src:7'], 'epistemic_status' => 'HYPOTHESIS'],
    ['relation_id' => 'R6', 'from_concept_id' => 'C-PUMP', 'relation_type' => 'IS_A', 'to_concept_id' => 'C-MISSING', 'source_refs' => ['src:8'], 'epistemic_status' => 'HYPOTHESIS'],
    ['relation_id' => 'R7', 'from_concept_id' => 'C-PUMP', 'relation_type' => 'CAUSES', 'to_concept_id' => 'C-PROCESS', 'source_refs' => [], 'epistemic_status' => 'HYPOTHESIS'],
];

$before = serialize([$concepts, $relations]);
$builder = new Al179ConceptGraphBuilder();
$result = $builder->build($concepts, $relations, 'AL179-TEST-001');

al179Check($result['status'] === 'REPORT_ONLY', 'builder is report-only');
al179Check($result['concept_count'] === 5, 'all concepts retained');
al179Check($result['accepted_relation_count'] === 4, 'valid typed relations retained');
al179Check($result['rejected_relation_count'] === 3, 'cycle, unknown endpoint and missing provenance rejected');
al179Check(count($result['part_whole_projection']) === 1, 'part-whole relation remains separate');
al179Check(count($result['function_projection']) === 1, 'function relation remains separate');
al179Check(count($result['analogy_candidates']) === 1, 'analogy remains a candidate edge');
al179Check(!isset($result['hierarchy']['parents']['C-IMPELLER']), 'PART_OF is not converted into IS_A');
al179Check($result['invariants']['nodes_merged'] === false, 'no node merging');
al179Check($result['invariants']['canonical_knowledge_changed'] === false, 'canonical graph unchanged');
al179Check($result['invariants']['input_unchanged'] === true, 'inputs are immutable');

$duplicateRejected = false;
try {
    $builder->build([$concepts[0], $concepts[0]], [], 'AL179-TEST-002');
} catch (InvalidArgumentException $error) {
    $duplicateRejected = str_contains($error->getMessage(), 'Duplicate concept_id');
}
al179Check($duplicateRejected, 'duplicate concept IDs rejected');

echo "PASS: AL-179 typed concept graph checks\n";
