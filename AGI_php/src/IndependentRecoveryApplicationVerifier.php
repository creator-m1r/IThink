<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use PDO;
use PDOException;
use Throwable;

/**
 * AL-186.67 — independent, read-only verification of guarded DAG recovery applications.
 *
 * The verifier does not call the AL-186.66 executor and does not trust its return
 * value. It reads the durable proposal, attestations, decision events, application
 * receipt, operation journal and immutable DAG records in one read-only snapshot.
 *
 * The historical pre-application evidence is retained in the AL-186.65 proposal.
 * This verifier validates its canonical fingerprint and independently cross-checks
 * all immutable fields against SQL. Mutable branch pointers are checked for valid
 * forward evolution; the verifier never rewinds them or attempts to reconstruct
 * unavailable historical database snapshots.
 */
final class IndependentRecoveryApplicationVerifier
{
    public const VERSION='AL-186.67-PHP-0.1.0';

    private const DECISIONS='ithink_knowledge_dag_recovery_decisions';
    private const ATTESTATIONS='ithink_knowledge_dag_recovery_attestations';
    private const DECISION_EVENTS='ithink_knowledge_dag_recovery_decision_events';
    private const APPLICATIONS='ithink_knowledge_dag_recovery_applications';
    private const OPERATIONS='ithink_knowledge_dag_operations';
    private const NODES='ithink_knowledge_history_nodes';
    private const PARENTS='ithink_knowledge_history_parent_edges';
    private const CHANGES='ithink_knowledge_history_changes';
    private const BRANCHES='ithink_knowledge_history_branches';
    private const BRANCH_EVENTS='ithink_knowledge_dag_branch_events';

    private const ROLES=['INVESTIGATOR','INDEPENDENT_VERIFIER','APPROVER'];

    public function __construct(
        private PDO $pdo,
        private DagAwareKnowledgeHistoryEngine $graphEngine
    ) {
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
    }

    /** Verify a receipt by its application ID. */
    public function verifyApplication(string $applicationId): array
    {
        if(trim($applicationId)==='')return $this->failure('INVALID_INPUT','APPLICATION_ID_EMPTY');
        return $this->withReadSnapshot(function()use($applicationId):array{
            $stmt=$this->pdo->prepare('SELECT * FROM '.self::APPLICATIONS.' WHERE application_id=:application');
            $stmt->execute(['application'=>$applicationId]);
            $application=$stmt->fetch(PDO::FETCH_ASSOC);
            if(!$application)return $this->failure('NOT_FOUND','APPLICATION_NOT_FOUND');
            return $this->verifyReceipt($application);
        });
    }

    /** Verify the application associated with a decision; no application is not success. */
    public function verifyDecision(string $decisionId): array
    {
        if(trim($decisionId)==='')return $this->failure('INVALID_INPUT','DECISION_ID_EMPTY');
        return $this->withReadSnapshot(function()use($decisionId):array{
            $stmt=$this->pdo->prepare('SELECT * FROM '.self::APPLICATIONS.' WHERE decision_id=:decision');
            $stmt->execute(['decision'=>$decisionId]);
            $application=$stmt->fetch(PDO::FETCH_ASSOC);
            if(!$application)return $this->failure('NOT_APPLIED','APPLICATION_RECEIPT_NOT_FOUND');
            return $this->verifyReceipt($application);
        });
    }

    /** Verify the application associated with an operation. */
    public function verifyOperation(string $operationId): array
    {
        if(trim($operationId)==='')return $this->failure('INVALID_INPUT','OPERATION_ID_EMPTY');
        return $this->withReadSnapshot(function()use($operationId):array{
            $stmt=$this->pdo->prepare('SELECT * FROM '.self::APPLICATIONS.' WHERE operation_id=:operation');
            $stmt->execute(['operation'=>$operationId]);
            $application=$stmt->fetch(PDO::FETCH_ASSOC);
            if(!$application)return $this->failure('NOT_APPLIED','APPLICATION_RECEIPT_NOT_FOUND');
            return $this->verifyReceipt($application);
        });
    }

    private function verifyReceipt(array $application): array
    {
        $findings=[];$checks=[];
        $add=static function(string $code,array $details=[])use(&$findings):void{
            $findings[]=['code'=>$code,'severity'=>'ERROR','details'=>$details];
        };

        $decision=$this->fetchOne('SELECT * FROM '.self::DECISIONS.' WHERE decision_id=:id',
            ['id'=>$application['decision_id']]);
        $operation=$this->fetchOne('SELECT * FROM '.self::OPERATIONS.' WHERE operation_id=:id',
            ['id'=>$application['operation_id']]);
        if($decision===null){$add('DECISION_RECORD_MISSING');return $this->report($application,$findings,$checks);}
        if($operation===null){$add('OPERATION_RECORD_MISSING');return $this->report($application,$findings,$checks);}

        $attestations=$this->fetchAll('SELECT attestation_id,decision_id,actor_id,actor_role,'
            .'attested_evidence_fingerprint,attestation,rationale,credential_reference,created_at '
            .'FROM '.self::ATTESTATIONS.' WHERE decision_id=:id ORDER BY attestation_id',
            ['id'=>$decision['decision_id']]);
        $events=$this->fetchAll('SELECT event_id,decision_id,event_type,evidence_fingerprint,event_payload_json,created_at '
            .'FROM '.self::DECISION_EVENTS.' WHERE decision_id=:id ORDER BY event_id',
            ['id'=>$decision['decision_id']]);

        $proposal=$this->decodeObject((string)$decision['proposal_json']);
        if($proposal===null){$add('PROPOSAL_JSON_INVALID');return $this->report($application,$findings,$checks);}
        $inspection=$proposal['inspection']??null;
        $evidence=is_array($inspection)?($inspection['evidence']??null):null;
        if(!is_array($evidence)){$add('PROPOSAL_EVIDENCE_MISSING');return $this->report($application,$findings,$checks);}

        $evidenceFingerprint=$this->fingerprint($evidence);
        $checks['proposal_evidence_fingerprint']=$evidenceFingerprint;
        if(!hash_equals((string)$decision['evidence_fingerprint'],$evidenceFingerprint))
            $add('DECISION_EVIDENCE_FINGERPRINT_MISMATCH');
        if(!hash_equals((string)$application['evidence_fingerprint'],$evidenceFingerprint))
            $add('APPLICATION_EVIDENCE_FINGERPRINT_MISMATCH');
        if(($proposal['schema']??null)!=='ithink.dag-recovery-decision/1'
            ||(string)($proposal['decision_id']??'')!==(string)$decision['decision_id']
            ||(string)($proposal['operation_id']??'')!==(string)$decision['operation_id']
            ||(string)($proposal['model_id']??'')!==(string)$decision['model_id']
            ||(string)($proposal['created_by']??'')!==(string)$decision['created_by']
            ||(string)($proposal['classification']??'')!==(string)$decision['classification']
            ||(string)($proposal['requested_resolution']??'')!==(string)$decision['requested_resolution'])
            $add('PROPOSAL_METADATA_MISMATCH');

        $this->verifyDecisionEventHistory($events,$attestations,$decision,$application,$add,$checks);
        $this->verifyAttestations($attestations,$decision,$application,$add,$checks);
        $this->verifyOperationAndReceipt($operation,$decision,$application,$evidence,$inspection,$add,$checks);
        $this->verifyImmutableGraphEvidence($operation,$evidence,$application,$add,$checks);
        $this->verifyCurrentGraph((string)$operation['model_id'],$evidence,$application,$add,$checks);

        return $this->report($application,$findings,$checks);
    }

    private function verifyDecisionEventHistory(
        array $events,array $attestations,array $decision,array $application,
        callable $add,array &$checks
    ): void {
        if($events===[]){$add('DECISION_EVENT_HISTORY_EMPTY');return;}
        $appliedIndexes=[];
        $attestedEvents=[];
        $evaluationEvents=[];
        foreach($events as $index=>$event){
            if((string)$event['decision_id']!==(string)$decision['decision_id'])
                $add('EVENT_DECISION_BINDING_MISMATCH',['event_id'=>$event['event_id']]);
            $payload=$this->decodeObject((string)$event['event_payload_json']);
            if($payload===null){$add('EVENT_PAYLOAD_INVALID',['event_id'=>$event['event_id']]);continue;}
            if($event['event_type']==='PROPOSED'){
                if($index!==0)$add('PROPOSED_EVENT_NOT_FIRST',['event_id'=>$event['event_id']]);
                if(!hash_equals((string)$decision['evidence_fingerprint'],(string)$event['evidence_fingerprint']))
                    $add('PROPOSED_EVENT_FINGERPRINT_MISMATCH');
                if((string)($payload['operation_id']??'')!==(string)$decision['operation_id']
                    ||(string)($payload['classification']??'')!==(string)$decision['classification']
                    ||(string)($payload['resolution']??'')!==(string)$decision['requested_resolution'])
                    $add('PROPOSED_EVENT_PAYLOAD_MISMATCH');
            }elseif($event['event_type']==='ATTESTED'){
                $attestedEvents[]=['event'=>$event,'payload'=>$payload];
            }elseif(str_starts_with((string)$event['event_type'],'EVALUATED_')){
                $evaluationEvents[]=['event'=>$event,'payload'=>$payload];
            }elseif($event['event_type']==='APPLIED'){
                $appliedIndexes[]=$index;
                if(!hash_equals((string)$decision['evidence_fingerprint'],(string)$event['evidence_fingerprint']))
                    $add('APPLIED_EVENT_FINGERPRINT_MISMATCH');
                if((string)($payload['application_id']??'')!==(string)$application['application_id']
                    ||(string)($payload['operation_id']??'')!==(string)$application['operation_id']
                    ||(string)($payload['actor_id']??'')!==(string)$application['applied_by']
                    ||(string)($payload['resolution']??'')!==(string)$application['resolution']
                    ||(string)($payload['from_status']??'')!==(string)$application['from_status']
                    ||(string)($payload['to_status']??'')!==(string)$application['to_status']
                    ||(string)($payload['application_fingerprint']??'')!==(string)$application['application_fingerprint'])
                    $add('APPLIED_EVENT_RECEIPT_MISMATCH');
            }else{
                $add('UNKNOWN_DECISION_EVENT_TYPE',['event_id'=>$event['event_id'],'event_type'=>$event['event_type']]);
            }
        }
        if(count(array_filter($events,static fn($e)=>$e['event_type']==='PROPOSED'))!==1)
            $add('PROPOSED_EVENT_CARDINALITY_INVALID');
        if(count($appliedIndexes)!==1)$add('APPLIED_EVENT_CARDINALITY_INVALID');
        elseif($appliedIndexes[0]!==count($events)-1)$add('EVENT_EXISTS_AFTER_APPLIED');

        $expectedAttestationEvents=[];
        foreach($attestations as $row){
            $key=$this->canonicalJson([(string)$row['actor_id'],(string)$row['actor_role'],(string)$row['attestation'],
                (string)$row['attested_evidence_fingerprint']]);
            $expectedAttestationEvents[$key]=($expectedAttestationEvents[$key]??0)+1;
        }
        $actualAttestationEvents=[];
        foreach($attestedEvents as $entry){
            $p=$entry['payload'];$key=$this->canonicalJson([(string)($p['actor_id']??''),(string)($p['actor_role']??''),
                (string)($p['attestation']??''),(string)$entry['event']['evidence_fingerprint']]);
            $actualAttestationEvents[$key]=($actualAttestationEvents[$key]??0)+1;
        }
        ksort($expectedAttestationEvents);ksort($actualAttestationEvents);
        if($expectedAttestationEvents!==$actualAttestationEvents)$add('ATTESTATION_EVENT_LEDGER_MISMATCH');
        if(count($attestedEvents)!==count($attestations))$add('ATTESTATION_EVENT_COUNT_MISMATCH');

        $ready=[];
        foreach($evaluationEvents as $entry){
            if($entry['event']['event_type']==='EVALUATED_READY'
                &&hash_equals((string)$decision['evidence_fingerprint'],(string)$entry['event']['evidence_fingerprint'])
                &&($entry['payload']['evaluation_status']??null)==='READY_FOR_GUARDED_EXECUTION'){
                $roles=$entry['payload']['supporting_roles']??[];
                if(!is_array($roles))$roles=[];
                sort($roles,SORT_STRING);
                $expectedRoles=self::ROLES;sort($expectedRoles,SORT_STRING);
                if($roles!==$expectedRoles||(int)($entry['payload']['reject_count']??-1)!==0
                    ||($entry['payload']['distinct_actors']??false)!==true
                    ||($entry['payload']['duplicate_support_roles']??[])!==[]
                    ||($entry['payload']['same_evidence']??false)!==true
                    ||($entry['payload']['same_classification']??false)!==true
                    ||($entry['payload']['resolution_allowed']??false)!==true)
                    $add('READY_EVALUATION_QUORUM_PAYLOAD_INVALID');
                $ready[]=$entry;
            }
        }
        if($ready===[])$add('READY_EVALUATION_EVENT_MISSING');
        $lastEvaluation=$evaluationEvents===[]?null:$evaluationEvents[count($evaluationEvents)-1];
        if($lastEvaluation===null||$lastEvaluation['event']['event_type']!=='EVALUATED_READY'
            ||!hash_equals((string)$decision['evidence_fingerprint'],(string)$lastEvaluation['event']['evidence_fingerprint']))
            $add('LAST_EVALUATION_WAS_NOT_READY');
        $checks['decision_event_count']=count($events);
        $checks['attestation_event_count']=count($attestedEvents);
        $checks['evaluation_event_count']=count($evaluationEvents);
        $checks['applied_event_count']=count($appliedIndexes);
    }

    private function verifyAttestations(
        array $rows,array $decision,array $application,callable $add,array &$checks
    ): void {
        $byRole=[];$actors=[];
        foreach($rows as $row){
            if((string)$row['decision_id']!==(string)$decision['decision_id'])
                $add('ATTESTATION_DECISION_BINDING_MISMATCH');
            if(!hash_equals((string)$decision['evidence_fingerprint'],(string)$row['attested_evidence_fingerprint']))
                $add('ATTESTATION_FINGERPRINT_MISMATCH',['attestation_id'=>$row['attestation_id']]);
            $role=(string)$row['actor_role'];
            if(!in_array($role,self::ROLES,true)){$add('ATTESTATION_ROLE_INVALID',['role'=>$role]);continue;}
            if(isset($byRole[$role]))$add('DUPLICATE_ATTESTATION_ROLE',['role'=>$role]);
            $byRole[$role]=$row;
            if(isset($actors[(string)$row['actor_id']]))$add('ATTESTATION_ACTORS_NOT_DISTINCT');
            $actors[(string)$row['actor_id']]=true;
            if($row['attestation']!=='SUPPORT')$add('NON_SUPPORT_ATTESTATION_PRESENT',['role'=>$role]);
        }
        foreach(self::ROLES as $role)if(!isset($byRole[$role]))$add('REQUIRED_ROLE_MISSING',['role'=>$role]);
        if(count($rows)!==3)$add('ATTESTATION_COUNT_INVALID',['count'=>count($rows)]);
        if(!isset($byRole['APPROVER'])
            ||!hash_equals((string)$byRole['APPROVER']['actor_id'],(string)$application['applied_by']))
            $add('APPLICATION_ACTOR_NOT_APPROVER');
        $checks['attestation_count']=count($rows);
        $checks['attestation_roles']=array_keys($byRole);
        $checks['distinct_actor_count']=count($actors);
    }

    private function verifyOperationAndReceipt(
        array $operation,array $decision,array $application,array $evidence,array $inspection,
        callable $add,array &$checks
    ): void {
        foreach(['operation_id','model_id'] as $field){
            if((string)$operation[$field] !== (string)$application[$field]
                ||(string)$decision[$field] !== (string)$application[$field])
                $add('OPERATION_DECISION_APPLICATION_BINDING_MISMATCH',['field'=>$field]);
        }
        if((string)$operation['status']!==(string)$application['to_status'])
            $add('OPERATION_STATUS_DIFFERS_FROM_RECEIPT');
        if((string)$application['from_status']!=='STARTED')$add('APPLICATION_FROM_STATUS_INVALID');
        if(!in_array($application['to_status'],['FAILED','COMMITTED'],true))
            $add('APPLICATION_TO_STATUS_INVALID');
        $expectedResolution=$application['to_status']==='FAILED'?'RECONCILE_AS_FAILED':'RECONCILE_AS_COMMITTED';
        if((string)$application['resolution']!==$expectedResolution
            ||(string)$decision['requested_resolution']!==$expectedResolution)
            $add('APPLICATION_RESOLUTION_STATUS_MISMATCH');
        if((string)$decision['classification']!==(string)$application['classification']
            ||(string)($inspection['classification']??'')!==(string)$application['classification'])
            $add('APPLICATION_CLASSIFICATION_MISMATCH');
        if((string)($evidence['operation']['status']??'')!=='STARTED')
            $add('PRE_APPLICATION_STATUS_INVALID');
        if(($evidence['operation']['failure_code']??null)!==null)
            $add('PRE_APPLICATION_FAILURE_CODE_NOT_EMPTY');
        $historicalFindings=$inspection['findings']??null;
        if($application['to_status']==='FAILED'){
            if(($inspection['classification']??null)!=='NO_GRAPH_EFFECT_OBSERVED'
                ||($inspection['status']??null)!=='EVIDENCE_CONSISTENT'
                ||$historicalFindings!==[]
                ||!in_array($evidence['node']['state']??null,['ABSENT','PREEXISTING_SOURCE_NODE'],true)
                ||!in_array($evidence['branch_pointer']['state']??null,['ABSENT','AT_EXPECTED_PRE_STATE'],true)
                ||($evidence['branch_events']??[])!==[])
                $add('FAILED_APPLICATION_HISTORICAL_EVIDENCE_INVALID');
        }elseif($application['to_status']==='COMMITTED'){
            $expectedFinding=count($historicalFindings??[])===1
                &&($historicalFindings[0]['code']??null)==='ATOMIC_COMMIT_EVIDENCE_BUT_OPERATION_NOT_COMMITTED';
            if(($inspection['classification']??null)!=='ATOMIC_COMMIT_EVIDENCE_WITH_STALE_OPERATION_STATUS'
                ||($inspection['status']??null)!=='EVIDENCE_REQUIRES_REVIEW'
                ||!$expectedFinding
                ||($evidence['node']['state']??null)!=='PRESENT'
                ||count($evidence['branch_events']??[])!==1
                ||($evidence['branch_events'][0]['linked_operation_status']??null)!=='STARTED'
                ||($evidence['branch_pointer']['state']??null)!=='AT_EXPECTED_POST_STATE')
                $add('COMMITTED_APPLICATION_HISTORICAL_EVIDENCE_INVALID');
        }
        if((string)($evidence['operation']['operation_id']??'')!==(string)$operation['operation_id']
            ||(string)($evidence['operation']['model_id']??'')!==(string)$operation['model_id']
            ||(string)($evidence['operation']['operation_fingerprint']??'')!==(string)$operation['operation_fingerprint']
            ||(string)($evidence['operation']['branch_name']??'')!==(string)$operation['branch_name']
            ||(string)($evidence['operation']['node_id']??'')!==(string)$operation['node_id']
            ||(string)($evidence['operation']['expected_head']??'')!==(string)$operation['expected_head']
            ||(int)($evidence['operation']['expected_version']??-1)!==(int)$operation['expected_version'])
            $add('PRE_APPLICATION_OPERATION_EVIDENCE_MISMATCH');
        if(($inspection['status']??null)!==($application['to_status']==='FAILED'?'EVIDENCE_CONSISTENT':'EVIDENCE_REQUIRES_REVIEW'))
            $add('PRE_APPLICATION_INSPECTION_STATUS_INVALID');

        $expectedFingerprint=$this->fingerprint([
            'decision_id'=>$application['decision_id'],'operation_id'=>$application['operation_id'],
            'model_id'=>$application['model_id'],'actor_id'=>$application['applied_by'],
            'rationale'=>$application['rationale'],'resolution'=>$application['resolution'],
            'classification'=>$application['classification'],'evidence_fingerprint'=>$application['evidence_fingerprint'],
            'from_status'=>$application['from_status'],'to_status'=>$application['to_status']
        ]);
        if(!hash_equals((string)$application['application_fingerprint'],$expectedFingerprint))
            $add('APPLICATION_FINGERPRINT_MISMATCH');
        if($application['to_status']==='FAILED'
            &&(string)$operation['failure_code']!=='RECOVERED_NO_GRAPH_EFFECT')
            $add('FAILED_OPERATION_CODE_MISMATCH');
        if($application['to_status']==='COMMITTED'&&$operation['failure_code']!==null)
            $add('COMMITTED_OPERATION_FAILURE_CODE_NOT_CLEARED');

        $checks['operation_status']=(string)$operation['status'];
        $checks['application_fingerprint_recomputed']=$expectedFingerprint;
    }

    private function verifyImmutableGraphEvidence(
        array $operation,array $evidence,array $application,callable $add,array &$checks
    ): void {
        $modelId=(string)$operation['model_id'];$nodeId=(string)$operation['node_id'];
        $node=$this->fetchOne('SELECT node_id,node_kind,payload_fingerprint,node_fingerprint,payload_location '
            .'FROM '.self::NODES.' WHERE model_id=:model AND node_id=:node',
            ['model'=>$modelId,'node'=>$nodeId]);
        $nodeEvidence=$evidence['node']??[];
        $expectedNodeState=(string)($nodeEvidence['state']??'');
        if($expectedNodeState==='ABSENT'&&$node!==null)$add('NODE_APPEARED_AFTER_NO_EFFECT_APPLICATION');
        if(in_array($expectedNodeState,['PRESENT','PREEXISTING_SOURCE_NODE'],true)&&$node===null)
            $add('HISTORICAL_NODE_MISSING');
        if($node===null&&((int)($nodeEvidence['parent_count']??0)!==0
            ||(int)($nodeEvidence['change_count']??0)!==0
            ||($nodeEvidence['parent_rows']??[])!==[]||($nodeEvidence['change_rows']??[])!==[]))
            $add('ABSENT_NODE_HAS_CHILD_EVIDENCE');
        if($node!==null){
            if((int)($nodeEvidence['parent_count']??-1)!==count($nodeEvidence['parent_rows']??[])
                ||(int)($nodeEvidence['change_count']??-1)!==count($nodeEvidence['change_rows']??[]))
                $add('NODE_EVIDENCE_ROW_COUNTS_INVALID');
            if((string)($nodeEvidence['node_fingerprint']??'')!==(string)$node['node_fingerprint']
                ||(string)($nodeEvidence['kind']??'')!==(string)$node['node_kind'])
                $add('IMMUTABLE_NODE_EVIDENCE_MISMATCH');
            $parents=$this->fetchAll('SELECT parent_node_id,parent_ordinal FROM '.self::PARENTS
                .' WHERE model_id=:model AND child_node_id=:node ORDER BY parent_ordinal',
                ['model'=>$modelId,'node'=>$nodeId]);
            $changes=$this->fetchAll('SELECT entity_id,operation,value_fingerprint,resolution_kind FROM '.self::CHANGES
                .' WHERE model_id=:model AND node_id=:node ORDER BY entity_id',
                ['model'=>$modelId,'node'=>$nodeId]);
            if($this->canonicalJson($parents)!==$this->canonicalJson($nodeEvidence['parent_rows']??[]))
                $add('IMMUTABLE_PARENT_EDGE_EVIDENCE_MISMATCH');
            if($this->canonicalJson($changes)!==$this->canonicalJson($nodeEvidence['change_rows']??[]))
                $add('IMMUTABLE_ENTITY_CHANGE_EVIDENCE_MISMATCH');
        }

        $eventRows=$this->fetchAll('SELECT e.branch_event_id,e.from_node_id,e.to_node_id,e.from_version,e.to_version,'
            .'e.node_fingerprint,o.status AS linked_operation_status,n.node_fingerprint AS stored_node_fingerprint '
            .'FROM '.self::BRANCH_EVENTS.' e JOIN '.self::OPERATIONS.' o ON o.operation_id=e.operation_id '
            .'LEFT JOIN '.self::NODES.' n ON n.model_id=e.model_id AND n.node_id=e.to_node_id '
            .'WHERE e.operation_id=:operation AND e.model_id=:model',
            ['operation'=>$operation['operation_id'],'model'=>$modelId]);
        $historicalEvents=$evidence['branch_events']??[];
        if(count($eventRows)!==count($historicalEvents))$add('IMMUTABLE_BRANCH_EVENT_COUNT_MISMATCH');
        if(count($eventRows)===count($historicalEvents)){
            foreach($historicalEvents as $i=>$old){
                $current=$eventRows[$i]??[];
                foreach(['branch_event_id','from_node_id','to_node_id','from_version','to_version','node_fingerprint','stored_node_fingerprint'] as $field)
                    if((string)($old[$field]??'')!==(string)($current[$field]??''))$add('IMMUTABLE_BRANCH_EVENT_FIELD_MISMATCH',['field'=>$field]);
                if((string)($old['linked_operation_status']??'')!=='STARTED')
                    $add('HISTORICAL_EVENT_PRE_STATUS_INVALID');
                if((string)($current['linked_operation_status']??'')!==(string)$application['to_status'])
                    $add('CURRENT_EVENT_OPERATION_STATUS_MISMATCH');
                $expectedVersion=(int)$operation['expected_version'];
                $expectedHead=(string)$operation['expected_head'];
                $kind=$expectedVersion===0?($expectedHead===''?'INITIALIZE':'CREATE_BRANCH'):'COMMIT_NODE';
                $expectedFrom=$kind==='COMMIT_NODE'?$expectedHead:null;
                $expectedTo=$kind==='CREATE_BRANCH'?$expectedHead:(string)$operation['node_id'];
                $fromVersion=$kind==='COMMIT_NODE'?$expectedVersion:0;
                if(($old['from_node_id']??null)!==$expectedFrom
                    ||(string)($old['to_node_id']??'')!==$expectedTo
                    ||(int)($old['from_version']??-1)!==$fromVersion
                    ||(int)($old['to_version']??-1)!==$fromVersion+1)
                    $add('HISTORICAL_BRANCH_EVENT_DOES_NOT_MATCH_OPERATION');
            }
        }

        $pointerEvidence=$evidence['branch_pointer']??[];
        $branch=$this->fetchOne('SELECT head_node_id,pointer_version FROM '.self::BRANCHES
            .' WHERE model_id=:model AND branch_name=:branch',
            ['model'=>$modelId,'branch'=>$operation['branch_name']]);
        if(($pointerEvidence['state']??null)==='AT_EXPECTED_POST_STATE'){
            if($branch===null||(int)$branch['pointer_version']<(int)($pointerEvidence['pointer_version']??0)
                ||!$this->isAncestorInCurrentGraph($modelId,(string)$pointerEvidence['head_node_id'],(string)($branch['head_node_id']??'')))
                $add('POST_APPLICATION_BRANCH_POINTER_NOT_FORWARD');
        }elseif(($pointerEvidence['state']??null)==='AT_EXPECTED_PRE_STATE'&&$branch!==null){
            if((int)$branch['pointer_version']<(int)($pointerEvidence['pointer_version']??0)
                ||!$this->isAncestorInCurrentGraph($modelId,(string)$pointerEvidence['head_node_id'],(string)$branch['head_node_id']))
                $add('PRE_STATE_BRANCH_POINTER_NOT_FORWARD');
        }elseif(($pointerEvidence['state']??null)==='ABSENT'&&$branch!==null){
            $checks['branch_created_after_application']=true;
        }elseif(($pointerEvidence['state']??null)!=='ABSENT'){
            $add('HISTORICAL_BRANCH_POINTER_STATE_INVALID');
        }
        $checks['historical_node_state']=$expectedNodeState;
        $checks['historical_branch_event_count']=count($historicalEvents);
        $checks['current_branch_pointer']=$branch;
    }

    private function verifyCurrentGraph(
        string $modelId,array $evidence,array $application,callable $add,array &$checks
    ): void {
        $graph=$this->loadGraphIndependently($modelId);
        $validation=$this->graphEngine->validateGraph($graph);
        $root=$this->fetchOne('SELECT root_node_id FROM ithink_knowledge_dag_models WHERE model_id=:model',
            ['model'=>$modelId]);
        $rootId=$root['root_node_id']??null;
        $rootFindings=[];
        $nodes=[];foreach($graph['nodes'] as $node)$nodes[$node['node_id']]=$node;
        if(!is_string($rootId)||$rootId===''||!isset($nodes[$rootId])||($nodes[$rootId]['node_kind']??null)!=='ROOT')
            $rootFindings[]=['code'=>'MODEL_ROOT_REGISTRY_INVALID'];
        elseif(!$this->allNodesDescendFromRoot($nodes,$rootId))
            $rootFindings[]=['code'=>'NODE_OUTSIDE_CANONICAL_ROOT_LINEAGE'];
        $graphStatus=($validation['status']??null)==='VERIFIED'&&$rootFindings===[]?'VERIFIED':'MODEL_GRAPH_INVALID';
        $checks['current_graph_status']=$graphStatus;
        $checks['current_graph_node_count']=count($graph['nodes']);
        $checks['current_graph_finding_count']=count($validation['findings']??[])+count($rootFindings);
        if($graphStatus!=='VERIFIED')$add('CURRENT_MODEL_DAG_INVALID',['status'=>$graphStatus]);
        if(($evidence['graph_validation']['status']??null)!=='VERIFIED')
            $add('HISTORICAL_GRAPH_WAS_NOT_VERIFIED');
        $branchName=$this->operationBranch((string)$application['operation_id']);
        $timeline=$this->verifyBranchTimeline($modelId,$branchName);
        $checks['branch_timeline_status']=$timeline['status'];
        $checks['branch_timeline_event_count']=$timeline['event_count'];
        if($timeline['status']!=='VERIFIED')
            $add('CURRENT_BRANCH_EVENT_TIMELINE_INVALID',['issues'=>$timeline['issues']]);
        if($application['to_status']==='COMMITTED'){
            $currentHead=$this->currentBranchHead($modelId,$branchName);
            $historicalHead=(string)($evidence['branch_pointer']['head_node_id']??'');
            if(!$this->isAncestorInCurrentGraph($modelId,$historicalHead,$currentHead))
                $add('COMMITTED_BRANCH_HEAD_NOT_DESCENDANT_OF_HISTORICAL_HEAD');
        }
    }

    private function verifyBranchTimeline(string $modelId,string $branchName): array
    {
        $rows=$this->fetchAll('SELECT e.from_node_id,e.to_node_id,e.from_version,e.to_version,'
            .'e.node_fingerprint,o.status AS operation_status,n.node_fingerprint AS stored_node_fingerprint '
            .'FROM '.self::BRANCH_EVENTS.' e JOIN '.self::OPERATIONS.' o ON o.operation_id=e.operation_id '
            .'JOIN '.self::NODES.' n ON n.model_id=e.model_id AND n.node_id=e.to_node_id '
            .'WHERE e.model_id=:model AND e.branch_name=:branch ORDER BY e.branch_event_id',
            ['model'=>$modelId,'branch'=>$branchName]);
        $issues=[];$previousNode=null;$previousVersion=0;
        foreach($rows as $position=>$row){
            if($row['from_node_id']!==$previousNode
                ||(int)$row['from_version']!==$previousVersion
                ||(int)$row['to_version']!==(int)$row['from_version']+1)
                $issues[]=['code'=>'BRANCH_EVENT_CHAIN_BROKEN','position'=>$position];
            if($row['operation_status']!=='COMMITTED'
                ||!hash_equals((string)$row['node_fingerprint'],(string)$row['stored_node_fingerprint']))
                $issues[]=['code'=>'BRANCH_EVENT_PROVENANCE_INVALID','position'=>$position];
            $previousNode=$row['to_node_id'];$previousVersion=(int)$row['to_version'];
        }
        $pointer=$this->fetchOne('SELECT head_node_id,pointer_version FROM '.self::BRANCHES
            .' WHERE model_id=:model AND branch_name=:branch',['model'=>$modelId,'branch'=>$branchName]);
        if($rows===[]&&$pointer!==null)$issues[]=['code'=>'BRANCH_POINTER_WITHOUT_EVENT_HISTORY'];
        elseif($rows!==[]&&$pointer===null)$issues[]=['code'=>'BRANCH_EVENT_HISTORY_WITHOUT_POINTER'];
        elseif($pointer!==null&&($previousNode!==$pointer['head_node_id']
            ||$previousVersion!==(int)$pointer['pointer_version']))
            $issues[]=['code'=>'BRANCH_POINTER_DIFFERS_FROM_EVENT_HISTORY'];
        return ['status'=>$issues===[]?'VERIFIED':'INCONSISTENT','event_count'=>count($rows),
            'issues'=>$issues,'head_node_id'=>$pointer['head_node_id']??null,
            'pointer_version'=>isset($pointer['pointer_version'])?(int)$pointer['pointer_version']:null];
    }

    private function loadGraphIndependently(string $modelId): array
    {
        $nodeRows=$this->fetchAll('SELECT node_id,node_kind,payload_fingerprint,node_fingerprint,node_metadata_json,payload_location '
            .'FROM '.self::NODES.' WHERE model_id=:model ORDER BY node_id',['model'=>$modelId]);
        $nodes=[];
        foreach($nodeRows as $row){
            $metadata=$this->decodeObject((string)$row['node_metadata_json']);
            if($metadata===null)throw new \RuntimeException('NODE_METADATA_INVALID');
            $nodes[$row['node_id']]=[
                'node_id'=>$row['node_id'],'model_id'=>$modelId,'node_kind'=>$row['node_kind'],
                'payload_fingerprint'=>$row['payload_fingerprint'],'payload_location'=>$row['payload_location'],
                'changes'=>[],'parents'=>[]]+$metadata;
            $nodes[$row['node_id']]['node_fingerprint']=$row['node_fingerprint'];
        }
        $parentRows=$this->fetchAll('SELECT child_node_id,parent_node_id,parent_ordinal FROM '.self::PARENTS
            .' WHERE model_id=:model ORDER BY child_node_id,parent_ordinal',['model'=>$modelId]);
        foreach($parentRows as $edge){
            if(!isset($nodes[$edge['child_node_id']]))throw new \RuntimeException('PARENT_EDGE_CHILD_MISSING');
            $nodes[$edge['child_node_id']]['parents'][]=$edge['parent_node_id'];
        }
        $changeRows=$this->fetchAll('SELECT node_id,entity_id,operation,base_fingerprint,value_fingerprint,resolution_kind,change_metadata_json '
            .'FROM '.self::CHANGES.' WHERE model_id=:model ORDER BY node_id,entity_id',['model'=>$modelId]);
        foreach($changeRows as $change){
            if(!isset($nodes[$change['node_id']]))throw new \RuntimeException('CHANGE_NODE_MISSING');
            $metadata=$this->decodeObject((string)$change['change_metadata_json']);
            if($metadata===null)throw new \RuntimeException('CHANGE_METADATA_INVALID');
            $nodes[$change['node_id']]['changes'][]=[
                'entity_id'=>$change['entity_id'],'operation'=>$change['operation'],
                'base_fingerprint'=>$change['base_fingerprint'],'value_fingerprint'=>$change['value_fingerprint'],
                'resolution'=>$change['resolution_kind']==='EXPLICIT'?'EXPLICIT':null
            ]+$metadata;
        }
        $branchRows=$this->fetchAll('SELECT branch_name,head_node_id FROM '.self::BRANCHES
            .' WHERE model_id=:model ORDER BY branch_name',['model'=>$modelId]);
        $branches=[];foreach($branchRows as $row)$branches[$row['branch_name']]=$row['head_node_id'];
        return ['nodes'=>array_values($nodes),'branches'=>$branches];
    }

    private function isAncestorInCurrentGraph(string $modelId,string $ancestor,string $descendant): bool
    {
        if($ancestor===''||$descendant==='')return false;
        $graph=$this->loadGraphIndependently($modelId);$nodes=[];
        foreach($graph['nodes'] as $node)$nodes[$node['node_id']]=$node;
        if(!isset($nodes[$ancestor],$nodes[$descendant]))return false;
        $pending=[$descendant];$seen=[];
        while($pending!==[]){
            $id=array_pop($pending);
            if($id===$ancestor)return true;
            if(isset($seen[$id]))continue;$seen[$id]=true;
            foreach($nodes[$id]['parents']??[] as $parent)if(is_string($parent))$pending[]=$parent;
        }
        return false;
    }

    private function allNodesDescendFromRoot(array $nodes,string $rootId): bool
    {
        if(!isset($nodes[$rootId]))return false;
        $children=[];
        foreach($nodes as $id=>$node)foreach($node['parents']??[] as $parent)
            if(is_string($parent))$children[$parent][]=(string)$id;
        $seen=[$rootId=>true];$queue=[$rootId];
        while($queue!==[]){
            $parent=array_shift($queue);
            foreach($children[$parent]??[] as $child)if(!isset($seen[$child])){$seen[$child]=true;$queue[]=$child;}
        }
        return count($seen)===count($nodes);
    }

    private function currentBranchHead(string $modelId,string $branch): string
    {
        $row=$this->fetchOne('SELECT head_node_id FROM '.self::BRANCHES.' WHERE model_id=:model AND branch_name=:branch',
            ['model'=>$modelId,'branch'=>$branch]);
        return (string)($row['head_node_id']??'');
    }

    private function operationBranch(string $operationId): string
    {
        $row=$this->fetchOne('SELECT branch_name FROM '.self::OPERATIONS.' WHERE operation_id=:id',['id'=>$operationId]);
        return (string)($row['branch_name']??'');
    }

    private function fetchOne(string $sql,array $params): ?array
    {
        $stmt=$this->pdo->prepare($sql);$stmt->execute($params);
        $row=$stmt->fetch(PDO::FETCH_ASSOC);return $row?:null;
    }

    private function fetchAll(string $sql,array $params): array
    {
        $stmt=$this->pdo->prepare($sql);$stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function withReadSnapshot(callable $callback): array
    {
        if($this->pdo->inTransaction())return $this->failure('TRANSACTION_ALREADY_ACTIVE','OWN_READ_SNAPSHOT_REQUIRED');
        try{
            $this->pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
            $this->pdo->exec('SET TRANSACTION READ ONLY');
            $this->pdo->beginTransaction();
            $result=$callback();
            $this->pdo->commit();
            return $result;
        }catch(Throwable $e){
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            return $this->failure('VERIFICATION_FAILED',$this->safeCode($e));
        }
    }

    private function report(array $application,array $findings,array $checks): array
    {
        $body=[
            'schema'=>'ithink.dag-recovery-application-verification/1',
            'verifier_version'=>self::VERSION,
            'status'=>$findings===[]?'VERIFIED':'VERIFICATION_ERRORS',
            'application_id'=>(string)$application['application_id'],
            'decision_id'=>(string)$application['decision_id'],
            'operation_id'=>(string)$application['operation_id'],
            'findings'=>$findings,'checks'=>$checks,
            'writes_performed'=>false,'automatic_recovery'=>false,'graph_mutated'=>false,
            'historical_snapshot_boundary'=>'The proposal preserves the pre-application evidence object. The verifier checks its fingerprint and cross-checks immutable SQL facts. It cannot recreate a historical MVCC snapshot or authenticate the database producer without an external trust anchor.'
        ];
        $body['report_fingerprint']=$this->fingerprint($body);
        $body['report_json']=$this->canonicalJson($body);
        return $body;
    }

    private function failure(string $status,string $code): array
    {
        return ['status'=>$status,'code'=>$code,'writes_performed'=>false,
            'automatic_recovery'=>false,'graph_mutated'=>false];
    }

    private function decodeObject(string $json): ?array
    {
        try{$value=json_decode($json,true,512,JSON_THROW_ON_ERROR);return is_array($value)?$value:null;}
        catch(Throwable){return null;}
    }

    private function canonicalize(mixed $value): mixed
    {
        if(!is_array($value))return $value;
        foreach($value as $key=>$item)$value[$key]=$this->canonicalize($item);
        if(!array_is_list($value))ksort($value,SORT_STRING);
        return $value;
    }

    private function canonicalJson(mixed $value): string
    {
        return json_encode($this->canonicalize($value),
            JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);
    }

    private function fingerprint(mixed $value): string
    {return hash('sha256',$this->canonicalJson($value));}

    private function safeCode(Throwable $e): string
    {
        $message=$e->getMessage();
        return preg_match('/^[A-Z0-9_]+$/',$message)?$message:
            ($e instanceof PDOException?'SQL_READ_FAILED':'INTERNAL_ERROR');
    }
}
