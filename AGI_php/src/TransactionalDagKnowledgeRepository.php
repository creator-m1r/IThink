<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use PDO;
use PDOException;
use Throwable;

/**
 * AL-186.63 — transactional persistence for immutable DAG nodes and branch heads.
 *
 * Nodes, parent edges and entity deltas are append-only by application policy.
 * A branch move and its audit event commit atomically with the new node.
 * A durable STARTED operation is written before the data transaction so a
 * process crash leaves an inspectable operation instead of a false success.
 */
final class TransactionalDagKnowledgeRepository
{
    public const VERSION='AL-186.63-PHP-0.1.0';

    private const NODES='ithink_knowledge_history_nodes';
    private const PARENTS='ithink_knowledge_history_parent_edges';
    private const CHANGES='ithink_knowledge_history_changes';
    private const BRANCHES='ithink_knowledge_history_branches';
    private const OPERATIONS='ithink_knowledge_dag_operations';
    private const BRANCH_EVENTS='ithink_knowledge_dag_branch_events';

    public function __construct(private PDO $pdo,private DagAwareKnowledgeHistoryEngine $engine)
    {
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
    }

    /**
     * Create one immutable node and advance exactly one branch using CAS.
     * For a merge node, expectedHead must be one of its parents; the other
     * parent is retained as provenance but its branch pointer is not moved.
     */
    public function commitNode(
        string $modelId,string $branchName,string $expectedHead,int $expectedVersion,
        string $operationId,array $node
    ): array {
        if(trim($modelId)===''||trim($branchName)===''||trim($expectedHead)===''
            ||trim($operationId)===''||$expectedVersion<1)
            return $this->failure('INVALID_INPUT','COMMIT_ARGUMENT_INVALID');
        if(($node['model_id']??null)!==$modelId||!is_string($node['node_id']??null)||$node['node_id']==='')
            return $this->failure('INVALID_INPUT','NODE_MODEL_OR_ID_INVALID');
        if(!is_array($node['parents']??null)||!array_is_list($node['parents'])
            ||!is_array($node['changes']??null)||!array_is_list($node['changes']))
            return $this->failure('INVALID_INPUT','NODE_PARENTS_OR_CHANGES_INVALID');
        foreach($node['changes'] as $change){
            if(!is_array($change))return $this->failure('INVALID_INPUT','NODE_CHANGE_RECORD_INVALID');
            if(isset($change['resolution'])&&!in_array($change['resolution'],[null,'EXPLICIT'],true))
                return $this->failure('INVALID_INPUT','NODE_CHANGE_RESOLUTION_INVALID');
        }
        if(isset($node['payload_location'])&&$node['payload_location']!==null&&!is_string($node['payload_location']))
            return $this->failure('INVALID_INPUT','NODE_PAYLOAD_LOCATION_INVALID');

        $node=$this->normalizeNode($node);
        $node=$this->engine->sealNode($node);
        $fingerprint=$this->digest([
            'model_id'=>$modelId,'branch_name'=>$branchName,'expected_head'=>$expectedHead,
            'expected_version'=>$expectedVersion,'node'=>$node
        ]);

        try {
            $existing=$this->fetchOperation($operationId);
            if($existing!==null){
                if(!hash_equals((string)$existing['operation_fingerprint'],$fingerprint))
                    return $this->failure('OPERATION_ID_REUSED','OPERATION_FINGERPRINT_MISMATCH');
                if($existing['status']==='COMMITTED')
                    return ['status'=>'ALREADY_COMMITTED','operation_id'=>$operationId,
                        'node_id'=>$existing['node_id'],'branch_name'=>$existing['branch_name'],
                        'idempotent'=>true];
                if($existing['status']==='STARTED')
                    return ['status'=>'RECOVERY_REQUIRED','operation_id'=>$operationId,
                        'reason'=>'PREVIOUS_ATTEMPT_REQUIRES_INSPECTION'];
                return $this->failure('PREVIOUS_OPERATION_NOT_RETRYABLE',(string)$existing['status']);
            }
            $this->insertStartedOperation($operationId,$modelId,$branchName,$expectedHead,
                $expectedVersion,(string)$node['node_id'],$fingerprint);
        } catch(Throwable $e) {
            return $this->failure('OPERATION_START_FAILED',$this->safeCode($e));
        }

        try {
            $this->pdo->beginTransaction();
            $modelCheck=$this->pdo->prepare('SELECT root_node_id FROM ithink_knowledge_dag_models WHERE model_id=:model FOR UPDATE');
            $modelCheck->execute(['model'=>$modelId]);
            if(!$modelCheck->fetch(PDO::FETCH_ASSOC))throw new \\RuntimeException('MODEL_NOT_INITIALIZED');
            $branch=$this->lockBranch($modelId,$branchName);
            if($branch===null)throw new \RuntimeException('BRANCH_NOT_FOUND');
            if((string)$branch['head_node_id']!==$expectedHead
                ||(int)$branch['pointer_version']!==$expectedVersion)
                throw new \RuntimeException('BRANCH_COMPARE_AND_SWAP_FAILED');

            $graph=$this->loadGraph($modelId);
            $byId=[];foreach($graph['nodes'] as $existingNode)$byId[$existingNode['node_id']]=$existingNode;
            if(isset($byId[$node['node_id']]))throw new \RuntimeException('NODE_ID_ALREADY_EXISTS');
            if(!in_array($expectedHead,$node['parents'],true))
                throw new \RuntimeException('EXPECTED_BRANCH_HEAD_NOT_A_PARENT');
            foreach($node['parents'] as $parent)
                if(!isset($byId[$parent]))throw new \RuntimeException('PARENT_NODE_NOT_FOUND');

            $candidate=$graph;$candidate['nodes'][]=$node;
            $validation=$this->engine->validateGraph($candidate);
            if(($validation['status']??null)!=='VERIFIED')
                throw new \RuntimeException('CANDIDATE_GRAPH_INVALID');

            $this->insertNode($node);
            $this->insertParents($node);
            $this->insertChanges($node);

            $newVersion=$expectedVersion+1;
            $update=$this->pdo->prepare('UPDATE '.self::BRANCHES
                .' SET head_node_id=:new_head,pointer_version=pointer_version+1'
                .' WHERE model_id=:model AND branch_name=:branch AND head_node_id=:expected_head'
                .' AND pointer_version=:expected_version');
            $update->execute(['new_head'=>$node['node_id'],'model'=>$modelId,'branch'=>$branchName,
                'expected_head'=>$expectedHead,'expected_version'=>$expectedVersion]);
            if($update->rowCount()!==1)throw new \RuntimeException('BRANCH_COMPARE_AND_SWAP_FAILED');

            $event=$this->pdo->prepare('INSERT INTO '.self::BRANCH_EVENTS
                .' (operation_id,model_id,branch_name,from_node_id,to_node_id,from_version,to_version,node_fingerprint)'
                .' VALUES (:operation,:model,:branch,:from_node,:to_node,:from_version,:to_version,:fingerprint)');
            $event->execute(['operation'=>$operationId,'model'=>$modelId,'branch'=>$branchName,
                'from_node'=>$expectedHead,'to_node'=>$node['node_id'],'from_version'=>$expectedVersion,
                'to_version'=>$newVersion,'fingerprint'=>$node['node_fingerprint']]);

            $complete=$this->pdo->prepare('UPDATE '.self::OPERATIONS
                .' SET status=:committed,completed_at=CURRENT_TIMESTAMP'
                .' WHERE operation_id=:operation AND status=:started');
            $complete->execute(['committed'=>'COMMITTED','operation'=>$operationId,'started'=>'STARTED']);
            if($complete->rowCount()!==1)throw new \RuntimeException('OPERATION_STATE_CHANGED');

            $this->pdo->commit();
            return ['status'=>'COMMITTED','operation_id'=>$operationId,'model_id'=>$modelId,
                'branch_name'=>$branchName,'previous_head'=>$expectedHead,'head_node_id'=>$node['node_id'],
                'pointer_version'=>$newVersion,'node_fingerprint'=>$node['node_fingerprint'],
                'parent_count'=>count($node['parents']),'transaction_committed'=>true];
        } catch(Throwable $e) {
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            $code=$this->safeCode($e);
            $this->markOperationFailedBestEffort($operationId,$code);
            return $this->failure('COMMIT_FAILED',$code);
        }
    }

    /** Create the first ROOT node and its initial branch atomically. */
    public function initializeModel(string $modelId,string $branchName,string $operationId,array $root): array
    {
        if(trim($modelId)===''||trim($branchName)===''||trim($operationId)==='')
            return $this->failure('INVALID_INPUT','INITIALIZATION_ARGUMENT_INVALID');
        $root['model_id']=$modelId;$root['node_kind']='ROOT';$root['parents']=[];
        if(!is_array($root['changes']??[]))return $this->failure('INVALID_INPUT','ROOT_CHANGES_INVALID');
        $root['changes']=$root['changes']??[];
        foreach($root['changes'] as $change){
            if(!is_array($change))return $this->failure('INVALID_INPUT','ROOT_CHANGE_RECORD_INVALID');
            if(isset($change['resolution'])&&!in_array($change['resolution'],[null,'EXPLICIT'],true))
                return $this->failure('INVALID_INPUT','ROOT_CHANGE_RESOLUTION_INVALID');
        }
        if(isset($root['payload_location'])&&$root['payload_location']!==null&&!is_string($root['payload_location']))
            return $this->failure('INVALID_INPUT','ROOT_PAYLOAD_LOCATION_INVALID');
        $root=$this->normalizeNode($root);$root=$this->engine->sealNode($root);
        if(($root['node_id']??'')==='')return $this->failure('INVALID_INPUT','ROOT_NODE_ID_EMPTY');
        $rootValidation=$this->engine->validateGraph(['nodes'=>[$root],'branches'=>[$branchName=>$root['node_id']]]);
        if(($rootValidation['status']??null)!=='VERIFIED')return $this->failure('ROOT_NODE_INVALID','ROOT_GRAPH_VALIDATION_FAILED');
        $fingerprint=$this->digest(['model_id'=>$modelId,'branch_name'=>$branchName,'root'=>$root]);
        $operationStartedByThisCall=false;
        try{
            $existing=$this->fetchOperation($operationId);
            if($existing!==null){
                if(!hash_equals((string)$existing['operation_fingerprint'],$fingerprint))
                    return $this->failure('OPERATION_ID_REUSED','OPERATION_FINGERPRINT_MISMATCH');
                if($existing['status']==='COMMITTED')return ['status'=>'ALREADY_INITIALIZED','operation_id'=>$operationId,'idempotent'=>true];
                if($existing['status']==='STARTED')return ['status'=>'RECOVERY_REQUIRED','operation_id'=>$operationId];
                return $this->failure('PREVIOUS_OPERATION_NOT_RETRYABLE',(string)$existing['status']);
            }
            $this->insertStartedOperation($operationId,$modelId,$branchName,'',0,
                (string)$root['node_id'],$fingerprint);
            $operationStartedByThisCall=true;
            $this->pdo->beginTransaction();
            if($this->loadGraph($modelId)['nodes']!==[])throw new \RuntimeException('MODEL_ALREADY_INITIALIZED');
            $this->insertNode($root);$this->insertParents($root);$this->insertChanges($root);
            $modelRow=$this->pdo->prepare('INSERT INTO ithink_knowledge_dag_models (model_id,root_node_id) VALUES (:model,:root)');
            $modelRow->execute(['model'=>$modelId,'root'=>$root['node_id']]);
            $branch=$this->pdo->prepare('INSERT INTO '.self::BRANCHES
                .' (model_id,branch_name,head_node_id,pointer_version) VALUES (:model,:branch,:head,1)');
            $branch->execute(['model'=>$modelId,'branch'=>$branchName,'head'=>$root['node_id']]);
            $event=$this->pdo->prepare('INSERT INTO '.self::BRANCH_EVENTS
                .' (operation_id,model_id,branch_name,from_node_id,to_node_id,from_version,to_version,node_fingerprint)'
                .' VALUES (:operation,:model,:branch,NULL,:head,0,1,:fingerprint)');
            $event->execute(['operation'=>$operationId,'model'=>$modelId,'branch'=>$branchName,
                'head'=>$root['node_id'],'fingerprint'=>$root['node_fingerprint']]);
            $done=$this->pdo->prepare('UPDATE '.self::OPERATIONS
                .' SET status=:committed,completed_at=CURRENT_TIMESTAMP WHERE operation_id=:operation AND status=:started');
            $done->execute(['committed'=>'COMMITTED','operation'=>$operationId,'started'=>'STARTED']);
            if($done->rowCount()!==1)throw new \RuntimeException('OPERATION_STATE_CHANGED');
            $this->pdo->commit();
            return ['status'=>'INITIALIZED','operation_id'=>$operationId,'model_id'=>$modelId,
                'branch_name'=>$branchName,'head_node_id'=>$root['node_id'],'pointer_version'=>1,
                'transaction_committed'=>true];
        }catch(Throwable $e){
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            if($operationStartedByThisCall)$this->markOperationFailedBestEffort($operationId,$this->safeCode($e));
            return $this->failure('INITIALIZATION_FAILED',$this->safeCode($e));
        }
    }

    /** Create a new branch pointer at an existing node without modifying history. */
    public function createBranch(string $modelId,string $branchName,string $sourceNodeId,string $operationId): array
    {
        if(trim($modelId)===''||trim($branchName)===''||trim($sourceNodeId)===''||trim($operationId)==='')
            return $this->failure('INVALID_INPUT','BRANCH_CREATION_ARGUMENT_INVALID');
        $fingerprint=$this->digest(['model_id'=>$modelId,'branch_name'=>$branchName,'source_node_id'=>$sourceNodeId]);
        $operationStartedByThisCall=false;
        try{
            $existing=$this->fetchOperation($operationId);
            if($existing!==null){
                if(!hash_equals((string)$existing['operation_fingerprint'],$fingerprint))
                    return $this->failure('OPERATION_ID_REUSED','OPERATION_FINGERPRINT_MISMATCH');
                if($existing['status']==='COMMITTED')return ['status'=>'ALREADY_COMMITTED','operation_id'=>$operationId,'idempotent'=>true];
                return ['status'=>'RECOVERY_REQUIRED','operation_id'=>$operationId];
            }
            $this->insertStartedOperation($operationId,$modelId,$branchName,$sourceNodeId,0,$sourceNodeId,$fingerprint);
            $operationStartedByThisCall=true;
            $this->pdo->beginTransaction();
            $modelCheck=$this->pdo->prepare('SELECT root_node_id FROM ithink_knowledge_dag_models WHERE model_id=:model FOR UPDATE');
            $modelCheck->execute(['model'=>$modelId]);
            if(!$modelCheck->fetch(PDO::FETCH_ASSOC))throw new \\RuntimeException('MODEL_NOT_INITIALIZED');
            $graph=$this->loadGraph($modelId);$nodes=[];foreach($graph['nodes'] as $node)$nodes[$node['node_id']]=$node;
            if(!isset($nodes[$sourceNodeId]))throw new \\RuntimeException('SOURCE_NODE_NOT_FOUND');
            if(isset($graph['branches'][$branchName]))throw new \\RuntimeException('BRANCH_ALREADY_EXISTS');
            $graph['branches'][$branchName]=$sourceNodeId;
            $validation=$this->engine->validateGraph($graph);
            if(($validation['status']??null)!=='VERIFIED')throw new \\RuntimeException('SOURCE_GRAPH_INVALID');
            $insert=$this->pdo->prepare('INSERT INTO '.self::BRANCHES
                .' (model_id,branch_name,head_node_id,pointer_version) VALUES (:model,:branch,:head,1)');
            $insert->execute(['model'=>$modelId,'branch'=>$branchName,'head'=>$sourceNodeId]);
            $event=$this->pdo->prepare('INSERT INTO '.self::BRANCH_EVENTS
                .' (operation_id,model_id,branch_name,from_node_id,to_node_id,from_version,to_version,node_fingerprint)'
                .' VALUES (:operation,:model,:branch,NULL,:head,0,1,:fingerprint)');
            $event->execute(['operation'=>$operationId,'model'=>$modelId,'branch'=>$branchName,
                'head'=>$sourceNodeId,'fingerprint'=>$nodes[$sourceNodeId]['node_fingerprint']]);
            $done=$this->pdo->prepare('UPDATE '.self::OPERATIONS
                .' SET status=:committed,completed_at=CURRENT_TIMESTAMP WHERE operation_id=:operation AND status=:started');
            $done->execute(['committed'=>'COMMITTED','operation'=>$operationId,'started'=>'STARTED']);
            if($done->rowCount()!==1)throw new \\RuntimeException('OPERATION_STATE_CHANGED');
            $this->pdo->commit();
            return ['status'=>'BRANCH_CREATED','operation_id'=>$operationId,'model_id'=>$modelId,
                'branch_name'=>$branchName,'head_node_id'=>$sourceNodeId,'pointer_version'=>1,'transaction_committed'=>true];
        }catch(Throwable $e){
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            if($operationStartedByThisCall)$this->markOperationFailedBestEffort($operationId,$this->safeCode($e));
            return $this->failure('BRANCH_CREATION_FAILED',$this->safeCode($e));
        }
    }

    /** Load a consistent in-memory graph; caller controls surrounding transaction. */
    public function loadGraph(string $modelId): array
    {
        $nodesQuery=$this->pdo->prepare('SELECT node_id,node_kind,payload_fingerprint,node_fingerprint,node_metadata_json,payload_location'
            .' FROM '.self::NODES.' WHERE model_id=:model ORDER BY node_id');
        $nodesQuery->execute(['model'=>$modelId]);$rows=$nodesQuery->fetchAll(PDO::FETCH_ASSOC);
        $nodes=[];
        foreach($rows as $row){
            $metadata=json_decode((string)$row['node_metadata_json'],true,512,JSON_THROW_ON_ERROR);
            if(!is_array($metadata))throw new \RuntimeException('NODE_METADATA_INVALID');
            $nodes[$row['node_id']]=[
                'node_id'=>$row['node_id'],'model_id'=>$modelId,'node_kind'=>$row['node_kind'],
                'payload_fingerprint'=>$row['payload_fingerprint'],'payload_location'=>$row['payload_location'],
                'changes'=>[],'parents'=>[]]+$metadata;
            $nodes[$row['node_id']]['node_fingerprint']=$row['node_fingerprint'];
        }
        $parents=$this->pdo->prepare('SELECT child_node_id,parent_node_id,parent_ordinal FROM '.self::PARENTS
            .' WHERE model_id=:model ORDER BY child_node_id,parent_ordinal');
        $parents->execute(['model'=>$modelId]);
        foreach($parents->fetchAll(PDO::FETCH_ASSOC) as $edge){
            if(!isset($nodes[$edge['child_node_id']]))throw new \RuntimeException('PARENT_EDGE_CHILD_MISSING');
            $nodes[$edge['child_node_id']]['parents'][]=$edge['parent_node_id'];
        }
        $changes=$this->pdo->prepare('SELECT node_id,entity_id,operation,base_fingerprint,value_fingerprint,resolution_kind,change_metadata_json'
            .' FROM '.self::CHANGES.' WHERE model_id=:model ORDER BY node_id,entity_id');
        $changes->execute(['model'=>$modelId]);
        foreach($changes->fetchAll(PDO::FETCH_ASSOC) as $change){
            if(!isset($nodes[$change['node_id']]))throw new \RuntimeException('CHANGE_NODE_MISSING');
            $metadata=json_decode((string)$change['change_metadata_json'],true,512,JSON_THROW_ON_ERROR);
            if(!is_array($metadata))throw new \\RuntimeException('CHANGE_METADATA_INVALID');
            $nodes[$change['node_id']]['changes'][]=[
                'entity_id'=>$change['entity_id'],'operation'=>$change['operation'],
                'base_fingerprint'=>$change['base_fingerprint'],'value_fingerprint'=>$change['value_fingerprint'],
                'resolution'=>$change['resolution_kind']==='EXPLICIT'?'EXPLICIT':null
            ]+$metadata;
        }
        $branches=$this->pdo->prepare('SELECT branch_name,head_node_id FROM '.self::BRANCHES
            .' WHERE model_id=:model ORDER BY branch_name');
        $branches->execute(['model'=>$modelId]);$branchMap=[];
        foreach($branches->fetchAll(PDO::FETCH_ASSOC) as $row)$branchMap[$row['branch_name']]=$row['head_node_id'];
        return ['nodes'=>array_values($nodes),'branches'=>$branchMap];
    }

    /** Read-only operation inspection; STARTED is never promoted automatically. */
    public function inspectIncompleteOperations(string $modelId,int $limit=100): array
    {
        if(trim($modelId)==='')return $this->failure('INVALID_INPUT','MODEL_ID_EMPTY');
        $limit=max(1,min(500,$limit));
        $stmt=$this->pdo->prepare('SELECT operation_id,branch_name,expected_head,expected_version,node_id,status,failure_code,created_at'
            .' FROM '.self::OPERATIONS.' WHERE model_id=:model AND status=:started'
            .' ORDER BY created_at ASC LIMIT '.$limit);
        $stmt->execute(['model'=>$modelId,'started'=>'STARTED']);
        return ['status'=>'INSPECTED','operations'=>$stmt->fetchAll(PDO::FETCH_ASSOC),
            'automatic_recovery'=>false];
    }

    /** Verify branch pointers and append-only event continuity without mutation. */
    public function verifyBranchHistory(string $modelId,string $branchName): array
    {
        $stmt=$this->pdo->prepare('SELECT e.branch_name,e.from_node_id,e.to_node_id,e.from_version,e.to_version,e.node_fingerprint,o.status AS operation_status,n.node_fingerprint AS stored_node_fingerprint'
            .' FROM '.self::BRANCH_EVENTS.' e JOIN '.self::OPERATIONS.' o ON o.operation_id=e.operation_id'
            .' JOIN '.self::NODES.' n ON n.model_id=e.model_id AND n.node_id=e.to_node_id'
            .' WHERE e.model_id=:model AND e.branch_name=:branch ORDER BY e.branch_event_id');
        $stmt->execute(['model'=>$modelId,'branch'=>$branchName]);$events=$stmt->fetchAll(PDO::FETCH_ASSOC);
        $issues=[];$previousNode=null;$previousVersion=0;
        foreach($events as $position=>$event){
            $from=$event['from_node_id'];$to=$event['to_node_id'];
            if($from!==$previousNode||(int)$event['from_version']!==$previousVersion
                ||(int)$event['to_version']!==(int)$event['from_version']+1)
                $issues[]=['code'=>'BRANCH_EVENT_CHAIN_BROKEN','position'=>$position];
            if($event['operation_status']!=='COMMITTED'||!hash_equals((string)$event['node_fingerprint'],(string)$event['stored_node_fingerprint']))
                $issues[]=['code'=>'BRANCH_EVENT_PROVENANCE_INVALID','position'=>$position];
            $previousNode=$to;$previousVersion=(int)$event['to_version'];
        }
        $head=$this->pdo->prepare('SELECT head_node_id,pointer_version FROM '.self::BRANCHES
            .' WHERE model_id=:model AND branch_name=:branch');
        $head->execute(['model'=>$modelId,'branch'=>$branchName]);$current=$head->fetch(PDO::FETCH_ASSOC);
        if(!$current)$issues[]=['code'=>'BRANCH_POINTER_MISSING'];
        elseif($previousNode!==$current['head_node_id']||$previousVersion!==(int)$current['pointer_version'])
            $issues[]=['code'=>'BRANCH_POINTER_DIFFERS_FROM_EVENT_HISTORY'];
        return ['status'=>$issues===[]?'HISTORY_VERIFIED':'HISTORY_INCONSISTENT',
            'model_id'=>$modelId,'branch_name'=>$branchName,'event_count'=>count($events),'issues'=>$issues,
            'current_head'=>$current['head_node_id']??null,'pointer_version'=>isset($current['pointer_version'])?(int)$current['pointer_version']:null];
    }

    private function normalizeNode(array $node): array
    {
        $node['parents']=array_values($node['parents']??[]);
        $node['payload_location']=$node['payload_location']??null;
        $node['changes']=array_map(static function($change) {
            if(!is_array($change))return $change;
            $change['base_fingerprint']=$change['base_fingerprint']??null;
            $change['resolution']=$change['resolution']??null;
            return $change;
        },array_values($node['changes']??[]));
        usort($node['changes'],static fn($a,$b)=>strcmp((string)($a['entity_id']??''),(string)($b['entity_id']??'')));
        return $node;
    }
    private function insertNode(array $node): void
    {
        $metadata=$node;foreach(['node_id','model_id','node_kind','parents','changes','payload_fingerprint',
            'node_fingerprint','payload_location'] as $field)unset($metadata[$field]);
        $stmt=$this->pdo->prepare('INSERT INTO '.self::NODES
            .' (model_id,node_id,node_kind,payload_fingerprint,node_fingerprint,node_metadata_json,payload_location)'
            .' VALUES (:model,:node,:kind,:payload,:fingerprint,:metadata,:location)');
        $stmt->execute(['model'=>$node['model_id'],'node'=>$node['node_id'],'kind'=>$node['node_kind'],
            'payload'=>$node['payload_fingerprint'],'fingerprint'=>$node['node_fingerprint'],
            'metadata'=>$this->encode($metadata),'location'=>$node['payload_location']??null]);
    }
    private function insertParents(array $node): void
    {
        $stmt=$this->pdo->prepare('INSERT INTO '.self::PARENTS
            .' (model_id,child_node_id,parent_node_id,parent_ordinal) VALUES (:model,:child,:parent,:ordinal)');
        foreach($node['parents'] as $ordinal=>$parent)$stmt->execute([
            'model'=>$node['model_id'],'child'=>$node['node_id'],'parent'=>$parent,'ordinal'=>$ordinal]);
    }
    private function insertChanges(array $node): void
    {
        $stmt=$this->pdo->prepare('INSERT INTO '.self::CHANGES
            .' (model_id,node_id,entity_id,operation,base_fingerprint,value_fingerprint,resolution_kind,change_metadata_json)'
            .' VALUES (:model,:node,:entity,:operation,:base,:value,:resolution,:metadata)');
        foreach($node['changes'] as $change){
            $metadata=$change;foreach(['entity_id','operation','base_fingerprint','value_fingerprint','resolution'] as $field)unset($metadata[$field]);
            $stmt->execute([
                'model'=>$node['model_id'],'node'=>$node['node_id'],'entity'=>$change['entity_id'],
                'operation'=>$change['operation'],'base'=>$change['base_fingerprint']??null,
                'value'=>$change['value_fingerprint'],'resolution'=>($change['resolution']??null)==='EXPLICIT'?'EXPLICIT':'NONE',
                'metadata'=>$this->encode($metadata)]);
        }
    }
    private function insertStartedOperation(string $id,string $model,string $branch,string $head,int $version,string $node,string $fingerprint): void
    {
        $stmt=$this->pdo->prepare('INSERT INTO '.self::OPERATIONS
            .' (operation_id,model_id,branch_name,expected_head,expected_version,node_id,operation_fingerprint,status)'
            .' VALUES (:id,:model,:branch,:head,:version,:node,:fingerprint,:status)');
        $stmt->execute(['id'=>$id,'model'=>$model,'branch'=>$branch,'head'=>$head,'version'=>$version,
            'node'=>$node,'fingerprint'=>$fingerprint,'status'=>'STARTED']);
    }
    private function fetchOperation(string $id): ?array
    {
        $stmt=$this->pdo->prepare('SELECT operation_id,model_id,branch_name,expected_head,expected_version,node_id,operation_fingerprint,status'
            .' FROM '.self::OPERATIONS.' WHERE operation_id=:id');
        $stmt->execute(['id'=>$id]);$row=$stmt->fetch(PDO::FETCH_ASSOC);return $row?:null;
    }
    private function lockBranch(string $model,string $branch): ?array
    {
        $stmt=$this->pdo->prepare('SELECT head_node_id,pointer_version FROM '.self::BRANCHES
            .' WHERE model_id=:model AND branch_name=:branch FOR UPDATE');
        $stmt->execute(['model'=>$model,'branch'=>$branch]);$row=$stmt->fetch(PDO::FETCH_ASSOC);return $row?:null;
    }
    private function markOperationFailedBestEffort(string $id,string $code): void
    {
        try{$stmt=$this->pdo->prepare('UPDATE '.self::OPERATIONS
            .' SET status=:failed,failure_code=:code,completed_at=CURRENT_TIMESTAMP'
            .' WHERE operation_id=:id AND status=:started');
            $stmt->execute(['failed'=>'FAILED','code'=>$code,'id'=>$id,'started'=>'STARTED']);}catch(Throwable){}
    }
    private function digest(array $value): string
    {return hash('sha256',$this->encode($this->canonicalize($value)));}
    private function canonicalize(mixed $value): mixed
    {if(!is_array($value))return $value;foreach($value as $key=>$item)$value[$key]=$this->canonicalize($item);if(!array_is_list($value))ksort($value,SORT_STRING);return $value;}
    private function encode(mixed $value): string
    {return json_encode($value,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);}
    private function safeCode(Throwable $e): string
    {$message=$e->getMessage();return preg_match('/^[A-Z0-9_]+$/',$message)?$message:($e instanceof PDOException?'SQL_TRANSACTION_FAILED':'INTERNAL_ERROR');}
    private function failure(string $status,string $code): array
    {return ['status'=>$status,'code'=>$code];}
}
