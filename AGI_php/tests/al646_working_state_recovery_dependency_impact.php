<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;
use IThink\AgiPhp\Brain\Brainstem\WorkingStateRecoveryImpactAnalyzer;

function al646Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-646: ' . $message);
    }
}

function al646Node(string $id, int $revision): array
{
    return [
        'id' => $id,
        'kind' => 'procedure_result',
        'created_revision_no' => $revision,
        'created_state_version' => $revision,
        'created_cycle' => $revision,
        'content_sha256' => hash('sha256', 'node:' . $id),
    ];
}

function al646Fixture(): array
{
    return [
        'format' => 'working-state-recovery-assessment/1',
        'status' => 'CANDIDATES_READY_FOR_OWNER_REVIEW',
        'system_id' => 'system:al646',
        'current_checkpoint' => [
            'revision_no' => 5,
            'state_version' => 5,
            'cycle' => 5,
            'state_sha256' => hash('sha256', 'current'),
        ],
        'candidates_ranked_newest_first' => [
            [
                'revision_no' => 3,
                'state_version' => 3,
                'cycle' => 3,
                'state_sha256' => hash('sha256', 'candidate'),
                'eligible_for_owner_review' => true,
                'automatic_restore_permitted' => false,
            ],
        ],
        'recovery_point_selected' => false,
        'restore_performed' => false,
        'memory_mutation_performed' => false,
        'authorization_granted' => false,
    ];
}

function al646Inventory(): array
{
    return [
        'format' => 'working-state-dependency-inventory/1',
        'system_id' => 'system:al646',
        'coverage_complete' => true,
        'current_checkpoint_revision_no' => 5,
        'nodes' => [
            al646Node('memory:old', 2),
            al646Node('procedure:new', 4),
            al646Node('summary:new', 5),
            al646Node('consumer:derived', 5),
        ],
        'edges' => [
            ['source_id' => 'procedure:new', 'dependent_id' => 'summary:new', 'relation' => 'summarized_by', 'evidence_ref' => 'trace:1'],
            ['source_id' => 'summary:new', 'dependent_id' => 'consumer:derived', 'relation' => 'consumed_by', 'evidence_ref' => 'trace:2'],
            ['source_id' => 'memory:old', 'dependent_id' => 'procedure:new', 'relation' => 'read_by', 'evidence_ref' => 'trace:3'],
        ],
    ];
}

$analyzer = new WorkingStateRecoveryImpactAnalyzer();
$assessment = al646Fixture();
$inventory = al646Inventory();
$result = $analyzer->analyze($assessment, $inventory, 3);
al646Check($result['status'] === 'IMPACT_REVIEW_REQUIRED', 'valid dependency graph yields reviewable impact');
al646Check($result['affected_node_count'] === 3, 'all post-checkpoint nodes are included in impact closure');
al646Check($result['retained_node_count'] === 1, 'pre-checkpoint source remains in retained set');
al646Check($result['affected_nodes'][0]['id'] === 'consumer:derived', 'affected node output is deterministic and sorted');
al646Check($result['source_assessment_sha256'] === UnifiedCanonical::sha256($assessment), 'assessment is bound to source candidate report');
al646Check($result['source_dependency_inventory_sha256'] === UnifiedCanonical::sha256($inventory), 'inventory is bound by deterministic hash');
al646Check($result['recovery_point_selected'] === false && $result['restore_performed'] === false, 'impact analysis does not select or restore');
al646Check($result['memory_mutation_performed'] === false && $result['authorization_granted'] === false, 'impact analysis cannot mutate or authorize');

$missingCandidate = $analyzer->analyze($assessment, $inventory, 2);
al646Check($missingCandidate['status'] === 'IMPACT_ASSESSMENT_BLOCKED', 'candidate absent from assessment blocks analysis');
al646Check($missingCandidate['retained_nodes'][0]['impact'] === 'UNASSESSED', 'blocked analysis never labels nodes as retained candidates');
al646Check(in_array('RECOVERY_CANDIDATE_NOT_PRESENT_IN_ASSESSMENT', array_column($missingCandidate['findings'], 'code'), true), 'missing candidate reason is explicit');

$unavailableAssessment = $assessment;
$unavailableAssessment['status'] = 'ASSESSMENT_BLOCKED';
$blockedAssessment = $analyzer->analyze($unavailableAssessment, $inventory, 3);
al646Check($blockedAssessment['status'] === 'IMPACT_ASSESSMENT_BLOCKED', 'blocked candidate assessment cannot be used');
al646Check($blockedAssessment['affected_node_count'] === 0, 'blocked assessment does not generate an impact set');

$wrongSystem = $inventory;
$wrongSystem['system_id'] = 'system:other';
$wrongSystemResult = $analyzer->analyze($assessment, $wrongSystem, 3);
al646Check(in_array('DEPENDENCY_INVENTORY_SYSTEM_MISMATCH', array_column($wrongSystemResult['findings'], 'code'), true), 'inventory identity mismatch is rejected');

$partial = $inventory;
$partial['coverage_complete'] = false;
$partialResult = $analyzer->analyze($assessment, $partial, 3);
al646Check($partialResult['status'] === 'IMPACT_ASSESSMENT_BLOCKED', 'incomplete dependency inventory blocks full impact claims');
al646Check(in_array('DEPENDENCY_INVENTORY_INCOMPLETE', array_column($partialResult['findings'], 'code'), true), 'inventory incompleteness is explicit');

$wrongBaseline = $inventory;
$wrongBaseline['current_checkpoint_revision_no'] = 4;
$baselineResult = $analyzer->analyze($assessment, $wrongBaseline, 3);
al646Check(in_array('DEPENDENCY_INVENTORY_BASELINE_MISMATCH', array_column($baselineResult['findings'], 'code'), true), 'inventory must match the current verified checkpoint');

$badEndpoint = $inventory;
$badEndpoint['edges'][] = ['source_id' => 'absent', 'dependent_id' => 'summary:new', 'relation' => 'requires', 'evidence_ref' => 'trace:4'];
$endpointResult = $analyzer->analyze($assessment, $badEndpoint, 3);
al646Check(in_array('DEPENDENCY_EDGE_ENDPOINT_MISSING', array_column($endpointResult['findings'], 'code'), true), 'dangling graph endpoints block impact assessment');

$cycle = $inventory;
$cycle['edges'][] = ['source_id' => 'consumer:derived', 'dependent_id' => 'procedure:new', 'relation' => 'feedback', 'evidence_ref' => 'trace:5'];
$cycleResult = $analyzer->analyze($assessment, $cycle, 3);
al646Check(in_array('DEPENDENCY_GRAPH_CYCLE_DETECTED', array_column($cycleResult['findings'], 'code'), true), 'dependency cycles are detected');

$self = $inventory;
$self['edges'][] = ['source_id' => 'summary:new', 'dependent_id' => 'summary:new', 'relation' => 'self', 'evidence_ref' => 'trace:6'];
$selfResult = $analyzer->analyze($assessment, $self, 3);
al646Check(in_array('DEPENDENCY_SELF_REFERENCE', array_column($selfResult['findings'], 'code'), true), 'self-referential dependencies are rejected');

$duplicate = $inventory;
$duplicate['nodes'][] = al646Node('summary:new', 5);
$duplicateResult = $analyzer->analyze($assessment, $duplicate, 3);
al646Check(in_array('DEPENDENCY_NODE_ID_DUPLICATE', array_column($duplicateResult['findings'], 'code'), true), 'duplicate node identifiers are rejected');

$badTemporal = $inventory;
$badTemporal['edges'][] = ['source_id' => 'summary:new', 'dependent_id' => 'procedure:new', 'relation' => 'future_source', 'evidence_ref' => 'trace:7'];
$temporalResult = $analyzer->analyze($assessment, $badTemporal, 3);
al646Check(in_array('DEPENDENCY_TEMPORAL_ORDER_INVALID', array_column($temporalResult['findings'], 'code'), true), 'dependency creation order is validated');

$badMetadata = $inventory;
$badMetadata['nodes'][1]['content_sha256'] = 'invalid';
$metadataResult = $analyzer->analyze($assessment, $badMetadata, 3);
al646Check(in_array('DEPENDENCY_NODE_METADATA_INVALID', array_column($metadataResult['findings'], 'code'), true), 'invalid node content hash is rejected');

$badEdge = $inventory;
$badEdge['edges'][0]['evidence_ref'] = '';
$badEdgeResult = $analyzer->analyze($assessment, $badEdge, 3);
al646Check(in_array('DEPENDENCY_EDGE_METADATA_INVALID', array_column($badEdgeResult['findings'], 'code'), true), 'dependency edge requires provenance evidence');

$baselineNode = $inventory;
$baselineNode['nodes'][] = al646Node('future:node', 6);
$baselineNodeResult = $analyzer->analyze($assessment, $baselineNode, 3);
al646Check(in_array('DEPENDENCY_NODE_AFTER_CURRENT_BASELINE', array_column($baselineNodeResult['findings'], 'code'), true), 'future inventory nodes beyond baseline are rejected');

$noAffected = $inventory;
$noAffected['nodes'] = [al646Node('memory:old', 2)];
$noAffected['edges'] = [];
$noAffectedResult = $analyzer->analyze($assessment, $noAffected, 3);
al646Check($noAffectedResult['status'] === 'NO_POST_CHECKPOINT_DEPENDENCIES_FOUND', 'empty post-checkpoint impact is explicit');

$invalidCandidate = false;
try {
    $analyzer->analyze($assessment, $inventory, 0);
} catch (InvalidArgumentException) {
    $invalidCandidate = true;
}
al646Check($invalidCandidate, 'non-positive candidate revision is rejected');

echo "AL-646 Working State recovery dependency impact: PASS (27 assertions)\n";
