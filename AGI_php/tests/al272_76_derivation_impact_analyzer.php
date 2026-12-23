<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\DerivationImpactAnalyzer;

function al27276DerivationCheck(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-76 DERIVATION TEST FAIL: ' . $message);
}

$nodes = [];
foreach (['A','B','C','D','E','F','G','H'] as $id) {
    $nodes[] = ['node_id'=>$id,'epistemic_type'=>'SOURCE_ASSERTION'];
}
$steps = [
    ['step_id'=>'S1','premise_node_ids'=>['A','B'],'output_node_id'=>'C'],
    ['step_id'=>'S2','premise_node_ids'=>['C'],'output_node_id'=>'D'],
    ['step_id'=>'S3','premise_node_ids'=>['A'],'output_node_id'=>'E'],
    ['step_id'=>'S4','premise_node_ids'=>['B'],'output_node_id'=>'F'],
    ['step_id'=>'S5','premise_node_ids'=>['G'],'output_node_id'=>'H'],
];
$analyzer = new DerivationImpactAnalyzer();
$result = $analyzer->analyze($nodes,$steps,['A','B']);
al27276DerivationCheck($result['status']==='ANALYSIS_COMPLETE','valid acyclic graph completes');
al27276DerivationCheck($result['affected_node_ids']===['A','B','C','D','E','F'],'only reachable nodes are affected');
al27276DerivationCheck(count($result['affected_steps'])===4,'unrelated branch is excluded');
al27276DerivationCheck($result['cycle_report']['is_acyclic']===true,'acyclic graph is recognized');
$s1Path = array_values(array_filter($result['paths'],static fn(array $p): bool => $p['step_id']==='S1'))[0] ?? null;
al27276DerivationCheck($s1Path!==null && $s1Path['affected_premise_node_ids']===['A','B'],'alternate affected premises for one inference are preserved');
al27276DerivationCheck($result['scientific_validation']==='NOT_PERFORMED' && $result['claim_truth_changed']===false,'reachability does not mutate scientific truth');

$cycle = $analyzer->analyze(
    array_slice($nodes,0,4),
    [
        ['step_id'=>'C1','premise_node_ids'=>['A'],'output_node_id'=>'B'],
        ['step_id'=>'C2','premise_node_ids'=>['B'],'output_node_id'=>'A'],
        ['step_id'=>'C3','premise_node_ids'=>['B'],'output_node_id'=>'C'],
    ],
    ['A']
);
al27276DerivationCheck($cycle['cycle_report']['is_acyclic']===false,'cycle is detected');
al27276DerivationCheck($cycle['cycle_report']['cyclic_node_ids']===['A','B'],'downstream node C is not mislabeled as cyclic');

$bounded = $analyzer->analyze($nodes,$steps,['A','B'],1,100);
al27276DerivationCheck($bounded['status']==='ANALYSIS_INCOMPLETE','node visit budget produces incomplete result');

$invalidBudgetRejected = false;
try {
    $analyzer->analyze($nodes,$steps,['A'],0,10);
} catch (InvalidArgumentException) {
    $invalidBudgetRejected = true;
}
al27276DerivationCheck($invalidBudgetRejected,'invalid resource budget is rejected');
$collectionBounded = $analyzer->analyze($nodes,$steps,['A'],2,100);
al27276DerivationCheck($collectionBounded['status']==='ANALYSIS_INCOMPLETE','oversized graph input collections are rejected before indexing');

echo "AL-272-76 DerivationImpactAnalyzer: PASS (11 assertions)\\n";
