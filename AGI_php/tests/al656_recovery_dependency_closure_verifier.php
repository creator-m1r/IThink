<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\RecoveryDependencyClosureVerifier;

function al656Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-656: ' . $message);
}
function al656Node(string $id, int $revision = 1): array
{
    return ['id' => $id, 'kind' => 'fixture', 'created_revision_no' => $revision,
        'created_state_version' => 1, 'created_cycle' => 1, 'content_sha256' => hash('sha256', 'content:' . $id)];
}
function al656Edge(array $source, array $dependent, string $relation = 'requires'): array
{
    return ['source_id' => $source['id'], 'dependent_id' => $dependent['id'], 'relation' => $relation,
        'evidence_ref' => 'evidence:' . $source['id'] . ':' . $dependent['id'],
        'source_created_revision_no' => $source['created_revision_no'],
        'source_content_sha256' => $source['content_sha256']];
}
function al656Inventory(array $nodes, array $edges): array
{
    return ['format' => 'working-state-dependency-inventory/1', 'nodes' => $nodes, 'edges' => $edges,
        'coverage_complete' => true, 'unresolved_working_state_records' => [], 'findings' => [],
        'mutation_performed' => false, 'restore_performed' => false, 'authorization_granted' => false];
}
$a = al656Node('A'); $b = al656Node('B'); $c = al656Node('C'); $outside = al656Node('OUTSIDE');
$inventory = al656Inventory([$a, $b, $c, $outside], [al656Edge($a, $b), al656Edge($b, $c)]);
$report = RecoveryDependencyClosureVerifier::verify($inventory, ['C']);
al656Check($report['closure_node_ids'] === ['A', 'B', 'C'], 'transitive incoming dependency closure contains A, B and C');
al656Check($report['closure_edge_count'] === 2, 'only edges in selected closure are returned');
al656Check(!in_array('OUTSIDE', $report['closure_node_ids'], true), 'unrelated inventory node excluded');
al656Check($report['topological_order'] === ['A', 'B', 'C'], 'acyclic dependency graph has deterministic topological order');
al656Check($report['status'] === 'CLOSURE_INCOMPLETE', 'payload availability remains unverified even for valid graph');
al656Check($report['payload_availability'] === 'NOT_VERIFIED' && $report['payload_integrity'] === 'NOT_REHASHED', 'node descriptors are not misrepresented as stored payload evidence');
al656Check($report['restore_authorized'] === false && $report['automatic_replay'] === 'FORBIDDEN', 'closure never grants recovery authority');
$repeat = RecoveryDependencyClosureVerifier::verify($inventory, ['C']);
al656Check($repeat['closure_sha256'] === $report['closure_sha256'], 'identical input yields deterministic digest');
$cycleInventory = al656Inventory([$a, $b, $c], [al656Edge($a, $b), al656Edge($b, $a), al656Edge($b, $c)]);
$cycle = RecoveryDependencyClosureVerifier::verify($cycleInventory, ['C']);
al656Check($cycle['cyclic_node_ids'] === ['A', 'B'], 'cycle nodes are explicitly identified');
al656Check($cycle['topological_order'] === null, 'cyclic graph has no fabricated topological order');
al656Check(in_array('DEPENDENCY_CYCLE_IN_CLOSURE', array_column($cycle['limitations'], 'code'), true), 'cycle is a closure limitation');
$unbound = al656Inventory([$a, $b], [['source_id' => 'A', 'dependent_id' => 'B', 'relation' => 'requires', 'evidence_ref' => 'evidence:A:B']]);
$unboundReport = RecoveryDependencyClosureVerifier::verify($unbound, ['B']);
al656Check(in_array('DEPENDENCY_EDGE_EXACT_SOURCE_VERSION_BINDING_MISSING_OR_MISMATCHED', array_column($unboundReport['limitations'], 'code'), true), 'edge without exact source version binding is surfaced');
$mismatch = al656Inventory([$a, $b], [array_merge(al656Edge($a, $b), ['source_content_sha256' => str_repeat('0', 64)])]);
$mismatchReport = RecoveryDependencyClosureVerifier::verify($mismatch, ['B']);
al656Check(in_array('DEPENDENCY_EDGE_EXACT_SOURCE_VERSION_BINDING_MISSING_OR_MISMATCHED', array_column($mismatchReport['limitations'], 'code'), true), 'wrong source digest cannot pass exact binding');
$missingEndpoint = al656Inventory([$b], [['source_id' => 'MISSING', 'dependent_id' => 'B', 'relation' => 'requires', 'evidence_ref' => 'e']]);
$missingEndpointReport = RecoveryDependencyClosureVerifier::verify($missingEndpoint, ['B']);
al656Check($missingEndpointReport['status'] === 'CLOSURE_STRUCTURALLY_INVALID', 'dangling dependency endpoint is structural failure');
al656Check(in_array('DEPENDENCY_EDGE_ENDPOINT_MISSING', array_column($missingEndpointReport['blocking_findings'], 'code'), true), 'dangling endpoint finding identifies graph defect');
$missingRoot = RecoveryDependencyClosureVerifier::verify(al656Inventory([$a], []), ['UNKNOWN']);
al656Check(in_array('RECOVERY_ROOT_NOT_FOUND', array_column($missingRoot['blocking_findings'], 'code'), true), 'unknown root is not silently ignored');
$duplicateNode = RecoveryDependencyClosureVerifier::verify(al656Inventory([$a, $a], []), ['A']);
al656Check(in_array('DEPENDENCY_NODE_DUPLICATE', array_column($duplicateNode['blocking_findings'], 'code'), true), 'duplicate node identity is rejected');
$contradictoryNode = $a; $contradictoryNode['content_sha256'] = str_repeat('f', 64);
$contradiction = RecoveryDependencyClosureVerifier::verify(al656Inventory([$a, $contradictoryNode], []), ['A']);
al656Check(in_array('DEPENDENCY_NODE_ID_CONTRADICTION', array_column($contradiction['blocking_findings'], 'code'), true), 'same node ID with conflicting descriptor is rejected');
$duplicateEdge = al656Inventory([$a, $b], [al656Edge($a, $b), al656Edge($a, $b)]);
$duplicateEdgeReport = RecoveryDependencyClosureVerifier::verify($duplicateEdge, ['B']);
al656Check(in_array('DEPENDENCY_EDGE_DUPLICATE_OR_CONTRADICTORY', array_column($duplicateEdgeReport['blocking_findings'], 'code'), true), 'duplicate edge is rejected');
$emptyRoots = RecoveryDependencyClosureVerifier::verify($inventory, []);
al656Check(in_array('RECOVERY_ROOT_SET_EMPTY', array_column($emptyRoots['limitations'], 'code'), true), 'empty root set cannot imply a successful closure');
$partial = al656Inventory([$a, $b], [al656Edge($a, $b)]);
$partial['coverage_complete'] = false;
$partialReport = RecoveryDependencyClosureVerifier::verify($partial, ['B']);
al656Check(in_array('UPSTREAM_INVENTORY_COVERAGE_INCOMPLETE', array_column($partialReport['limitations'], 'code'), true), 'upstream incomplete coverage propagates');
$badFlags = al656Inventory([$a], []);
$badFlags['restore_performed'] = true;
$badFlagsReport = RecoveryDependencyClosureVerifier::verify($badFlags, ['A']);
al656Check($badFlagsReport['status'] === 'CLOSURE_STRUCTURALLY_INVALID', 'upstream side effect flag is rejected');
$badRoots = false;
try { RecoveryDependencyClosureVerifier::verify($inventory, ['']); } catch (InvalidArgumentException) { $badRoots = true; }
al656Check($badRoots, 'blank root identifier is rejected');

echo "AL-656 Recovery dependency closure verifier: PASS (23 assertions)\n";
