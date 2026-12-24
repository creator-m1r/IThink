<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;
use IThink\AgiPhp\Brain\Brainstem\UnifiedWorkingState;
use IThink\AgiPhp\Brain\Brainstem\WorkingStateDependencyInventoryBuilder;

function al647Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-647: ' . $message);
    }
}

function al647Node(string $id, int $revision = 1): array
{
    return [
        'id' => $id, 'kind' => 'memory_record',
        'created_revision_no' => $revision,
        'created_state_version' => $revision,
        'created_cycle' => $revision,
        'content_sha256' => hash('sha256', 'content:' . $id),
    ];
}

function al647Receipts(int $revision = 4): array
{
    $domains = ['long_term_memory','procedure_registry','goal_registry','causal_trace_store','knowledge_store','external_effect_ledger'];
    $receipts = [];
    foreach ($domains as $domain) {
        $nodes = $domain === 'long_term_memory' ? [al647Node('memory:source', 1)] : [];
        $receipts[] = [
            'domain' => $domain, 'snapshot_id' => 'snapshot:' . $domain . ':' . $revision,
            'source_revision_no' => $revision, 'coverage_complete' => true, 'enumeration_complete' => true,
            'evidence_ref' => 'receipt:' . $domain, 'enumerated_node_count' => count($nodes),
            'enumerated_edge_count' => 0, 'nodes' => $nodes, 'edges' => [],
        ];
    }
    return $receipts;
}

function al647Checkpoint(): array
{
    $record = ['procedure_id' => 'procedure:one', 'output' => 'derived'];
    $record['dependency_metadata'] = [
        'node_id' => 'procedure:one', 'kind' => 'procedure_result',
        'created_revision_no' => 4, 'created_state_version' => 7, 'created_cycle' => 4,
        'content_sha256' => UnifiedCanonical::sha256(['procedure_id' => 'procedure:one', 'output' => 'derived']),
        'dependency_refs' => [
            ['target_id' => 'memory:source', 'relation' => 'read_from', 'evidence_ref' => 'trace:procedure-one:memory-read'],
        ],
    ];
    $snapshot = [
        'format' => UnifiedWorkingState::FORMAT, 'system_id' => 'system:al647',
        'state_version' => 7, 'cycle' => 4, 'previous_state_sha256' => hash('sha256', 'previous'),
        'goal_record' => [], 'goal_stack' => [], 'attention' => [], 'input' => [],
        'procedure_results' => [$record], 'knowledge_candidates' => [], 'trace' => [],
        'open_questions' => [], 'conflicts' => [], 'memory_refs' => [], 'limitations' => [], 'metadata' => [],
    ];
    $snapshot['state_sha256'] = UnifiedCanonical::sha256($snapshot);
    return $snapshot;
}

$builder = new WorkingStateDependencyInventoryBuilder();
$checkpoint = al647Checkpoint();
$receipts = al647Receipts();
$result = $builder->build($checkpoint, 4, $receipts);
al647Check($result['coverage_complete'] === true, 'six complete receipts plus explicit local metadata produce complete inventory');
al647Check($result['node_count'] === 2, 'local and external nodes are combined');
al647Check($result['edge_count'] === 1, 'typed local reference creates one edge');
al647Check($result['edges'][0]['source_id'] === 'memory:source' && $result['edges'][0]['dependent_id'] === 'procedure:one', 'edge direction is prerequisite to dependent');
al647Check(count($result['covered_domains']) === 6, 'all required domains are represented');
al647Check($result['source_checkpoint_sha256'] === UnifiedCanonical::sha256($checkpoint), 'inventory binds exact checkpoint');
al647Check($result['mutation_performed'] === false && $result['restore_performed'] === false, 'builder is read-only');

$missing = $receipts; array_pop($missing);
$missingResult = $builder->build($checkpoint, 4, $missing);
al647Check(!$missingResult['coverage_complete'], 'missing receipt blocks completeness');
al647Check(in_array('DOMAIN_RECEIPT_MISSING', array_column($missingResult['findings'], 'code'), true), 'missing domain is explicit');

$partial = $receipts; $partial[0]['coverage_complete'] = false;
$partialResult = $builder->build($checkpoint, 4, $partial);
al647Check(!$partialResult['coverage_complete'], 'partial coverage blocks completeness');
al647Check(in_array('DOMAIN_RECEIPT_INCOMPLETE_OR_INVALID', array_column($partialResult['findings'], 'code'), true), 'partial receipt is reported');

$stale = $receipts; $stale[1]['source_revision_no'] = 3;
al647Check(!$builder->build($checkpoint, 4, $stale)['coverage_complete'], 'stale source revision blocks completeness');

$wrongCount = $receipts; $wrongCount[0]['enumerated_node_count'] = 99;
al647Check(!$builder->build($checkpoint, 4, $wrongCount)['coverage_complete'], 'enumeration count must match returned records');

$duplicate = $receipts; $duplicate[] = $receipts[0];
$duplicateResult = $builder->build($checkpoint, 4, $duplicate);
al647Check(in_array('DOMAIN_RECEIPT_DUPLICATE', array_column($duplicateResult['findings'], 'code'), true), 'duplicate domain receipt is rejected');

$unannotated = $checkpoint;
$unannotated['procedure_results'][0] = ['procedure_id' => 'procedure:unannotated'];
unset($unannotated['state_sha256']); $unannotated['state_sha256'] = UnifiedCanonical::sha256($unannotated);
$unannotatedResult = $builder->build($unannotated, 4, $receipts);
al647Check(!$unannotatedResult['coverage_complete'], 'missing local metadata blocks completeness');
al647Check(in_array('WORKING_STATE_DEPENDENCY_METADATA_MISSING', array_column($unannotatedResult['unresolved_working_state_records'], 'code'), true), 'unannotated local record is unresolved');

$badHash = $checkpoint; $badHash['state_sha256'] = hash('sha256', 'tampered');
al647Check(in_array('WORKING_STATE_CHECKPOINT_HASH_MISMATCH', array_column($builder->build($badHash, 4, $receipts)['findings'], 'code'), true), 'checkpoint hash is recomputed');

$badContent = $checkpoint; $badContent['procedure_results'][0]['output'] = 'tampered';
unset($badContent['state_sha256']); $badContent['state_sha256'] = UnifiedCanonical::sha256($badContent);
al647Check(in_array('WORKING_STATE_RECORD_CONTENT_HASH_MISMATCH', array_column($builder->build($badContent, 4, $receipts)['findings'], 'code'), true), 'record digest is recomputed');

$dangling = $checkpoint; $dangling['procedure_results'][0]['dependency_metadata']['dependency_refs'][0]['target_id'] = 'memory:absent';
unset($dangling['state_sha256']); $dangling['state_sha256'] = UnifiedCanonical::sha256($dangling);
al647Check(in_array('DEPENDENCY_EDGE_ENDPOINT_MISSING', array_column($builder->build($dangling, 4, $receipts)['findings'], 'code'), true), 'unknown target is not dropped');

$badRef = $checkpoint; $badRef['procedure_results'][0]['dependency_metadata']['dependency_refs'][0]['evidence_ref'] = '';
unset($badRef['state_sha256']); $badRef['state_sha256'] = UnifiedCanonical::sha256($badRef);
al647Check(in_array('WORKING_STATE_DEPENDENCY_REF_INVALID', array_column($builder->build($badRef, 4, $receipts)['findings'], 'code'), true), 'typed reference requires evidence');

$duplicateNode = $receipts; $duplicateNode[1]['nodes'] = [al647Node('memory:source', 2)]; $duplicateNode[1]['enumerated_node_count'] = 1;
al647Check(in_array('DEPENDENCY_NODE_ID_DUPLICATE', array_column($builder->build($checkpoint, 4, $duplicateNode)['findings'], 'code'), true), 'duplicate IDs across domains are rejected');

$badDomain = $receipts; $badDomain[0]['domain'] = 'unknown_domain';
al647Check(in_array('DOMAIN_RECEIPT_DOMAIN_INVALID', array_column($builder->build($checkpoint, 4, $badDomain)['findings'], 'code'), true), 'unknown domain is rejected');

$badNode = $receipts; $badNode[0]['nodes'][0]['content_sha256'] = 'bad';
al647Check(in_array('DEPENDENCY_NODE_METADATA_INVALID', array_column($builder->build($checkpoint, 4, $badNode)['findings'], 'code'), true), 'invalid node digest is rejected');

$badEdge = $receipts;
$badEdge[0]['edges'] = [['source_id'=>'memory:source','dependent_id'=>'procedure:one','relation'=>'used','evidence_ref'=>'']];
$badEdge[0]['enumerated_edge_count'] = 1;
al647Check(in_array('DOMAIN_EDGE_INVALID', array_column($builder->build($checkpoint, 4, $badEdge)['findings'], 'code'), true), 'domain edge requires provenance');

$badFormat = $checkpoint; $badFormat['format'] = 'unknown';
al647Check(in_array('WORKING_STATE_CHECKPOINT_METADATA_INVALID', array_column($builder->build($badFormat, 4, $receipts)['findings'], 'code'), true), 'unsupported checkpoint format is rejected');

$invalidRevision = false;
try { $builder->build($checkpoint, 0, $receipts); } catch (InvalidArgumentException) { $invalidRevision = true; }
al647Check($invalidRevision, 'non-positive revision is rejected');

$empty = $checkpoint; $empty['procedure_results'] = [];
unset($empty['state_sha256']); $empty['state_sha256'] = UnifiedCanonical::sha256($empty);
al647Check($builder->build($empty, 4, $receipts)['coverage_complete'] === true, 'empty collections do not create phantom unresolved records');

echo "AL-647 Working State dependency inventory builder: PASS (27 assertions)\n";
