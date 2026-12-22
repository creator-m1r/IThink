<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use PDO;
use PDOException;
use Throwable;

/**
 * AL-186.64 — read-only crash evidence analysis for the persisted knowledge DAG.
 *
 * This component never changes operation states, branch pointers, nodes,
 * parent edges, entity deltas or branch events. It emits evidence, findings
 * and a guarded recovery proposal for an explicit human/supervisor decision.
 */
final class DagCrashRecoveryReconciliationEngine
{
    public const VERSION='AL-186.64-PHP-0.1.0';

    private const NODES='ithink_knowledge_history_nodes';
    private const PARENTS='ithink_knowledge_history_parent_edges';
    private const CHANGES='ithink_knowledge_history_changes';
    private const BRANCHES='ithink_knowledge_history_branches';
    private const OPERATIONS='ithink_knowledge_dag_operations';
    private const EVENTS='ithink_knowledge_dag_branch_events';

    public function __construct(
        private PDO $pdo,
        private DagAwareKnowledgeHistoryEngine $graphEngine,
        private TransactionalDagKnowledgeRepository $repository
    ) {
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
    }

    /** Inspect one durable operation using one consistent read-only snapshot. */
    public function inspectOperation(string $operationId): array
    {
        if(trim($operationId)==='')return $this->failure('INVALID_INPUT','OPERATION_ID_EMPTY');
        return $this->withReadSnapshot(function()use($operationId):array{
            $operation=$this->fetchOperation($operationId);
            if($operation===null)return $this->failure('NOT_FOUND','OPERATION_NOT_FOUND');
            $graphReport=$this->inspectGraph((string)$operation['model_id']);
            return $this->reconcileEvidence($operation,$graphReport);
        });
    }

    /**
     * Re-inspect an operation inside a caller-owned transaction.
     * The caller must lock the operation and branch rows before invoking this
     * method. No transaction is opened or committed here.
     */
    public function inspectOperationWithinTransaction(string $operationId): array
    {
        if(trim($operationId)==='')return $this->failure('INVALID_INPUT','OPERATION_ID_EMPTY');
        if(!$this->pdo->inTransaction())
            return $this->failure('TRANSACTION_REQUIRED','CALLER_TRANSACTION_REQUIRED');
        $operation=$this->fetchOperation($operationId);
        if($operation===null)return $this->failure('NOT_FOUND','OPERATION_NOT_FOUND');
        $graphReport=$this->inspectGraph((string)$operation['model_id']);
        return $this->reconcileEvidence($operation,$graphReport);
    }

    /** Inspect every STARTED operation and the DAG of one model in one snapshot. */
    public function inspectModel(string $modelId,int $limit=100): array
    {
        if(trim($modelId)==='')return $this->failure('INVALID_INPUT','MODEL_ID_EMPTY');
        $limit=max(1,min(500,$limit));
        return $this->withReadSnapshot(function()use($modelId,$limit):array{
            $graphReport=$this->inspectGraph($modelId);
            $stmt=$this->pdo->prepare('SELECT operation_id,model_id,branch_name,expected_head,expected_version,node_id,'
                .'operation_fingerprint,status,failure_code,created_at,completed_at FROM '.self::OPERATIONS
                .' WHERE model_id=:model AND status=:started ORDER BY created_at,operation_id LIMIT '.$limit);
            $stmt->execute(['model'=>$modelId,'started'=>'STARTED']);
            $operations=[];
            foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $operation)
                $operations[]=$this->reconcileEvidence($operation,$graphReport);
            return ['status'=>'INSPECTED','model_id'=>$modelId,'graph'=>$graphReport,
                'incomplete_operations'=>$operations,'count'=>count($operations),
                'automatic_recovery'=>false,'writes_performed'=>false];
        });
    }

    /** Verify all durable operation/event relationships without changing them. */
    public function verifyOperationHistory(string $modelId,int $limit=500): array
    {
        if(trim($modelId)==='')return $this->failure('INVALID_INPUT','MODEL_ID_EMPTY');
        $limit=max(1,min(2000,$limit));
        return $this->withReadSnapshot(function()use($modelId,$limit):array{
            $graphReport=$this->inspectGraph($modelId);
            $stmt=$this->pdo->prepare('SELECT operation_id,model_id,branch_name,expected_head,expected_version,node_id,'
                .'operation_fingerprint,status,failure_code,created_at,completed_at FROM '.self::OPERATIONS
                .' WHERE model_id=:model ORDER BY created_at,operation_id LIMIT '.$limit);
            $stmt->execute(['model'=>$modelId]);
            $reports=[];$issues=[];$branches=[];
            foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $operation){
                $report=$this->reconcileEvidence($operation,$graphReport);
                $reports[]=$report;$branches[(string)$operation['branch_name']]=true;
                foreach($report['findings']??[] as $finding)
                    $issues[]=['operation_id'=>$operation['operation_id']]+$finding;
            }
            $branchAudits=[];
            foreach(array_keys($branches) as $branchName){
                $audit=$this->repository->verifyBranchHistory($modelId,$branchName);
                $branchAudits[$branchName]=$audit;
                foreach($audit['issues']??[] as $finding)$issues[]=['branch_name'=>$branchName]+$finding;
            }
            if(($graphReport['status']??null)!=='VERIFIED')$issues[]=$this->finding('MODEL_GRAPH_INVALID',[
                'graph_status'=>$graphReport['status']??'UNKNOWN']);
            return ['status'=>$issues===[]?'HISTORY_VERIFIED':'HISTORY_INCONSISTENT',
                'model_id'=>$modelId,'operation_count'=>count($reports),
                'issue_count'=>count($issues),'operations'=>$reports,'branch_audits'=>$branchAudits,
                'issues'=>$issues,'writes_performed'=>false];
        });
    }

    private function reconcileEvidence(array $operation,?array $graphReport): array
    {
        $operationId=(string)$operation['operation_id'];
        $modelId=(string)$operation['model_id'];
        $branchName=(string)$operation['branch_name'];
        $nodeId=(string)$operation['node_id'];
        $expectedHead=(string)$operation['expected_head'];
        $expectedVersion=(int)$operation['expected_version'];
        $status=(string)$operation['status'];

        $nodeStmt=$this->pdo->prepare('SELECT node_id,node_kind,payload_fingerprint,node_fingerprint,payload_location '
            .'FROM '.self::NODES.' WHERE model_id=:model AND node_id=:node');
        $nodeStmt->execute(['model'=>$modelId,'node'=>$nodeId]);
        $node=$nodeStmt->fetch(PDO::FETCH_ASSOC)?:null;

        $parentCount=0;$changeCount=0;
        if($node!==null){
            $parents=$this->pdo->prepare('SELECT parent_node_id,parent_ordinal FROM '.self::PARENTS
                .' WHERE model_id=:model AND child_node_id=:node ORDER BY parent_ordinal');
            $parents->execute(['model'=>$modelId,'node'=>$nodeId]);
            $parentRows=$parents->fetchAll(PDO::FETCH_ASSOC);$parentCount=count($parentRows);
            $changes=$this->pdo->prepare('SELECT entity_id,operation,value_fingerprint,resolution_kind FROM '.self::CHANGES
                .' WHERE model_id=:model AND node_id=:node ORDER BY entity_id');
            $changes->execute(['model'=>$modelId,'node'=>$nodeId]);
            $changeRows=$changes->fetchAll(PDO::FETCH_ASSOC);$changeCount=count($changeRows);
        }else{$parentRows=[];$changeRows=[];}

        $eventStmt=$this->pdo->prepare('SELECT e.branch_event_id,e.from_node_id,e.to_node_id,e.from_version,e.to_version,'
            .'e.node_fingerprint,o.status AS linked_operation_status,n.node_fingerprint AS stored_node_fingerprint '
            .'FROM '.self::EVENTS.' e JOIN '.self::OPERATIONS.' o ON o.operation_id=e.operation_id '
            .'LEFT JOIN '.self::NODES.' n ON n.model_id=e.model_id AND n.node_id=e.to_node_id '
            .'WHERE e.operation_id=:operation AND e.model_id=:model');
        $eventStmt->execute(['operation'=>$operationId,'model'=>$modelId]);
        $events=$eventStmt->fetchAll(PDO::FETCH_ASSOC);

        $branchStmt=$this->pdo->prepare('SELECT head_node_id,pointer_version FROM '.self::BRANCHES
            .' WHERE model_id=:model AND branch_name=:branch');
        $branchStmt->execute(['model'=>$modelId,'branch'=>$branchName]);
        $branch=$branchStmt->fetch(PDO::FETCH_ASSOC)?:null;

        $findings=[];
        if(count($events)>1)$findings[]=$this->finding('MULTIPLE_EVENTS_FOR_OPERATION',['event_count'=>count($events)]);
        foreach($events as $event){
            if($event['linked_operation_status']!==$status)
                $findings[]=$this->finding('EVENT_OPERATION_STATUS_DISAGREEMENT',[
                    'event_id'=>(int)$event['branch_event_id'],'event_operation_status'=>$event['linked_operation_status'],
                    'operation_status'=>$status]);
            if($event['stored_node_fingerprint']===null
                ||!hash_equals((string)$event['node_fingerprint'],(string)$event['stored_node_fingerprint']))
                $findings[]=$this->finding('EVENT_NODE_FINGERPRINT_MISMATCH',[
                    'event_id'=>(int)$event['branch_event_id'],'to_node_id'=>$event['to_node_id']]);
        }

        $kind=$expectedVersion===0?($expectedHead===''?'INITIALIZE':'CREATE_BRANCH'):'COMMIT_NODE';
        $expectedEventFrom=$kind==='INITIALIZE'?null:($kind==='CREATE_BRANCH'?null:$expectedHead);
        $expectedEventTo=$nodeId;
        if($kind==='CREATE_BRANCH')$expectedEventTo=$expectedHead;
        if(count($events)===1){
            $event=$events[0];
            if($event['from_node_id']!==$expectedEventFrom||$event['to_node_id']!==$expectedEventTo)
                $findings[]=$this->finding('EVENT_DOES_NOT_MATCH_OPERATION_INTENT',[
                    'event_from'=>$event['from_node_id'],'event_to'=>$event['to_node_id'],
                    'expected_from'=>$expectedEventFrom,'expected_to'=>$expectedEventTo]);
            $expectedFromVersion=$kind==='COMMIT_NODE'?$expectedVersion:0;
            if((int)$event['from_version']!==$expectedFromVersion
                ||(int)$event['to_version']!==$expectedFromVersion+1)
                $findings[]=$this->finding('EVENT_VERSION_DOES_NOT_MATCH_OPERATION_INTENT',[
                    'event_from_version'=>(int)$event['from_version'],
                    'event_to_version'=>(int)$event['to_version']]);
        }

        $pointerMatchesBefore=$branch!==null
            &&(string)$branch['head_node_id']===$expectedHead
            &&(int)$branch['pointer_version']===$expectedVersion;
        $pointerMatchesAfter=$branch!==null
            &&(int)$branch['pointer_version']>=$expectedVersion+1
            &&$this->isAncestorInGraph($expectedEventTo,(string)$branch['head_node_id'],$graphReport);
        if($kind==='INITIALIZE'||$kind==='CREATE_BRANCH'){
            $pointerMatchesBefore=$branch===null;
            $pointerMatchesAfter=$branch!==null&&(int)$branch['pointer_version']>=1
                &&$this->isAncestorInGraph($expectedEventTo,(string)$branch['head_node_id'],$graphReport);
        }

        $nodeExpected=$kind!=='CREATE_BRANCH';
        if($node===null)$nodeState='ABSENT';
        elseif(!$nodeExpected)$nodeState='PREEXISTING_SOURCE_NODE';
        else $nodeState='PRESENT';
        $eventState=count($events)===0?'ABSENT':(count($events)===1?'PRESENT':'MULTIPLE');
        $pointerState=$branch===null?'ABSENT':($pointerMatchesBefore?'AT_EXPECTED_PRE_STATE':($pointerMatchesAfter?'AT_EXPECTED_POST_STATE':'DIVERGENT'));

        $classification='UNRESOLVED';
        $proposal='NO_AUTOMATIC_ACTION';
        if($status==='COMMITTED'){
            if($nodeExpected&&$node===null||$eventState!=='PRESENT'||!$pointerMatchesAfter){
                $classification='COMMITTED_WITH_INCOMPLETE_EVIDENCE';
                $findings[]=$this->finding('COMMITTED_OPERATION_EVIDENCE_INCOMPLETE',[
                    'node_state'=>$nodeState,'event_state'=>$eventState,'pointer_state'=>$pointerState]);
            }else{$classification='COMMITTED_EVIDENCE_CONSISTENT';}
        }elseif($status==='STARTED'){
            if((!$nodeExpected||$node===null)&&$eventState==='ABSENT'&&$pointerMatchesBefore){
                $classification='NO_GRAPH_EFFECT_OBSERVED';
                $proposal='HUMAN_REVIEW_BEFORE_RETRY_OR_TERMINALIZATION';
            }elseif($node!==null&&$eventState==='PRESENT'&&$pointerMatchesAfter){
                $classification='ATOMIC_COMMIT_EVIDENCE_WITH_STALE_OPERATION_STATUS';
                $findings[]=$this->finding('ATOMIC_COMMIT_EVIDENCE_BUT_OPERATION_NOT_COMMITTED',[]);
            }else{
                $classification='CONTRADICTORY_OR_PARTIAL_EVIDENCE';
                $findings[]=$this->finding('STARTED_OPERATION_EVIDENCE_CONTRADICTORY',[
                    'node_state'=>$nodeState,'event_state'=>$eventState,'pointer_state'=>$pointerState]);
            }
        }elseif($status==='FAILED'){
            if((!$nodeExpected||$node===null)&&$eventState==='ABSENT'&&$pointerMatchesBefore)
                $classification='FAILED_WITH_NO_GRAPH_EFFECT';
            else{
                $classification='FAILED_WITH_GRAPH_EVIDENCE';
                $findings[]=$this->finding('FAILED_OPERATION_HAS_GRAPH_EFFECTS',[
                    'node_state'=>$nodeState,'event_state'=>$eventState,'pointer_state'=>$pointerState]);
            }
        }else{
            $classification='TERMINAL_OR_RECOVERY_STATE_REQUIRES_REVIEW';
        }

        if($graphReport!==null&&($graphReport['status']??null)!=='VERIFIED')
            $findings[]=$this->finding('MODEL_DAG_VALIDATION_FAILED',['graph_status'=>$graphReport['status']??'UNKNOWN']);
        $evidence=[
            'operation'=>[
                'operation_id'=>$operationId,'model_id'=>$modelId,'branch_name'=>$branchName,
                'expected_head'=>$expectedHead,'expected_version'=>$expectedVersion,'node_id'=>$nodeId,
                'operation_fingerprint'=>$operation['operation_fingerprint'],'status'=>$status,
                'failure_code'=>$operation['failure_code']??null],
            'node'=>['state'=>$nodeState,'kind'=>$node['node_kind']??null,
                'node_fingerprint'=>$node['node_fingerprint']??null,'parent_count'=>$parentCount,
                'parent_rows'=>$parentRows,'change_count'=>$changeCount,'change_rows'=>$changeRows],
            'branch_events'=>$events,
            'branch_pointer'=>['state'=>$pointerState,'head_node_id'=>$branch['head_node_id']??null,
                'pointer_version'=>isset($branch['pointer_version'])?(int)$branch['pointer_version']:null],
            'graph_validation'=>$graphReport===null?null:array_diff_key($graphReport,['graph'=>true])
        ];
        return ['status'=>$findings===[]?'EVIDENCE_CONSISTENT':'EVIDENCE_REQUIRES_REVIEW',
            'classification'=>$classification,'proposal'=>$proposal,'operation_id'=>$operationId,
            'evidence'=>$evidence,'findings'=>$findings,'automatic_recovery'=>false,
            'writes_performed'=>false];
    }

    private function inspectGraph(string $modelId): array
    {
        try{
            $graph=$this->repository->loadGraph($modelId);
            $validation=$this->graphEngine->validateGraph($graph);
            $rootQuery=$this->pdo->prepare('SELECT root_node_id FROM ithink_knowledge_dag_models WHERE model_id=:model');
            $rootQuery->execute(['model'=>$modelId]);$rootRow=$rootQuery->fetch(PDO::FETCH_ASSOC)?:null;
            $rootId=$rootRow['root_node_id']??null;$nodes=[];
            foreach($graph['nodes'] as $node)$nodes[$node['node_id']]=$node;
            $rootIssues=[];
            if(!is_string($rootId)||$rootId===''||!isset($nodes[$rootId])||($nodes[$rootId]['node_kind']??null)!=='ROOT')
                $rootIssues[]=$this->finding('MODEL_ROOT_REGISTRY_INVALID',['root_node_id'=>$rootId]);
            elseif(!$this->allNodesDescendFromRoot($nodes,$rootId))
                $rootIssues[]=$this->finding('NODE_OUTSIDE_CANONICAL_ROOT_LINEAGE',['root_node_id'=>$rootId]);
            $status=($validation['status']??null)==='VERIFIED'&&$rootIssues===[]?'VERIFIED':'MODEL_GRAPH_INVALID';
            return array_merge($validation,['status'=>$status,'root_registry'=>['root_node_id'=>$rootId],
                'root_findings'=>$rootIssues,'graph'=>$graph]);
        }catch(Throwable $e){
            return ['status'=>'GRAPH_LOAD_FAILED','findings'=>[
                $this->finding('PERSISTED_GRAPH_CANNOT_BE_RECONSTRUCTED',['error_code'=>$this->safeCode($e)])]];
        }
    }

    private function allNodesDescendFromRoot(array $nodes,string $rootId): bool
    {
        if(!isset($nodes[$rootId]))return false;
        $children=[];
        foreach($nodes as $nodeId=>$node)foreach($node['parents']??[] as $parent)
            if(is_string($parent))$children[$parent][]=(string)$nodeId;
        $visited=[$rootId=>true];$queue=[$rootId];
        while($queue!==[]){
            $parent=array_shift($queue);
            foreach($children[$parent]??[] as $child)if(!isset($visited[$child])){
                $visited[$child]=true;$queue[]=$child;
            }
        }
        return count($visited)===count($nodes);
    }

    private function isAncestorInGraph(string $ancestor,string $descendant,?array $graphReport): bool
    {
        $graph=$graphReport['graph']??null;
        if(!is_array($graph)||!is_array($graph['nodes']??null))return false;
        $nodes=[];foreach($graph['nodes'] as $node)if(is_array($node)&&is_string($node['node_id']??null))$nodes[$node['node_id']]=$node;
        if(!isset($nodes[$ancestor],$nodes[$descendant]))return false;
        $pending=[$descendant];$seen=[];
        while($pending!==[]){
            $current=array_pop($pending);
            if($current===$ancestor)return true;
            if(isset($seen[$current]))continue;$seen[$current]=true;
            foreach($nodes[$current]['parents']??[] as $parent)if(is_string($parent)&&isset($nodes[$parent]))$pending[]=$parent;
        }
        return false;
    }

    private function fetchOperation(string $operationId): ?array
    {
        $stmt=$this->pdo->prepare('SELECT operation_id,model_id,branch_name,expected_head,expected_version,node_id,'
            .'operation_fingerprint,status,failure_code,created_at,completed_at FROM '.self::OPERATIONS
            .' WHERE operation_id=:operation');
        $stmt->execute(['operation'=>$operationId]);
        $row=$stmt->fetch(PDO::FETCH_ASSOC);
        return $row?:null;
    }

    private function withReadSnapshot(callable $callback): array
    {
        if($this->pdo->inTransaction())return $this->failure('TRANSACTION_ALREADY_ACTIVE','READ_SNAPSHOT_REQUIRES_OWN_CONNECTION');
        try{
            $this->pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
            $this->pdo->exec('SET TRANSACTION READ ONLY');
            $this->pdo->beginTransaction();
            $result=$callback();
            $this->pdo->commit();
            return $result;
        }catch(Throwable $e){
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            return $this->failure('INSPECTION_FAILED',$this->safeCode($e));
        }
    }

    private function finding(string $code,array $details): array
    {return ['code'=>$code,'details'=>$details];}

    private function safeCode(Throwable $e): string
    {
        $message=$e->getMessage();
        return preg_match('/^[A-Z0-9_]+$/',$message)?$message:
            ($e instanceof PDOException?'SQL_READ_FAILED':'INTERNAL_ERROR');
    }

    private function failure(string $status,string $code): array
    {return ['status'=>$status,'code'=>$code,'automatic_recovery'=>false,'writes_performed'=>false];}
}
