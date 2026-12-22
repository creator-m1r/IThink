<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use PDO;
use PDOException;
use Throwable;

/**
 * AL-186.66 — applies only approved, evidence-bound terminal journal transitions.
 *
 * The executor never creates, deletes or moves DAG nodes/edges/branch pointers.
 * It only reconciles STARTED -> FAILED when no graph effect exists, or
 * STARTED -> COMMITTED when the complete atomic graph effect already exists.
 */
final class GuardedDagRecoveryExecutor
{
    public const VERSION='AL-186.66-PHP-0.1.0';

    private const DECISIONS='ithink_knowledge_dag_recovery_decisions';
    private const ATTESTATIONS='ithink_knowledge_dag_recovery_attestations';
    private const DECISION_EVENTS='ithink_knowledge_dag_recovery_decision_events';
    private const OPERATIONS='ithink_knowledge_dag_operations';
    private const BRANCHES='ithink_knowledge_history_branches';
    private const APPLICATIONS='ithink_knowledge_dag_recovery_applications';

    private const ROLES=['INVESTIGATOR','INDEPENDENT_VERIFIER','APPROVER'];

    public function __construct(
        private PDO $pdo,
        private DagCrashRecoveryReconciliationEngine $reconciler
    ) {
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
    }

    /**
     * Apply one previously evaluated decision.
     *
     * $actorId must be supplied by trusted authentication middleware and must
     * equal the APPROVER who attested SUPPORT. The DB role must be restricted
     * to this executor's narrowly scoped operation-status update.
     */
    public function apply(
        string $decisionId,string $applicationId,string $actorId,string $rationale
    ): array {
        if(trim($decisionId)===''||trim($applicationId)===''||trim($actorId)===''||trim($rationale)==='')
            return $this->failure('INVALID_INPUT','APPLICATION_IDENTITY_OR_RATIONALE_REQUIRED');
        if($this->pdo->inTransaction())
            return $this->failure('TRANSACTION_ALREADY_ACTIVE','OWN_TRANSACTION_REQUIRED');

        try{
            // Preflight lookups run in autocommit mode; they do not establish a
            // transaction snapshot that could become stale while waiting for locks.
            $decisionLookup=$this->pdo->prepare('SELECT operation_id,model_id FROM '.self::DECISIONS
                .' WHERE decision_id=:decision');
            $decisionLookup->execute(['decision'=>$decisionId]);
            $decisionHint=$decisionLookup->fetch(PDO::FETCH_ASSOC);
            if(!$decisionHint)throw new \RuntimeException('DECISION_NOT_FOUND');

            $operationLookup=$this->pdo->prepare('SELECT operation_id,model_id,branch_name FROM '.self::OPERATIONS
                .' WHERE operation_id=:operation');
            $operationLookup->execute(['operation'=>$decisionHint['operation_id']]);
            $operationHint=$operationLookup->fetch(PDO::FETCH_ASSOC);
            if(!$operationHint)throw new \RuntimeException('OPERATION_NOT_FOUND');
            if((string)$operationHint['model_id']!==(string)$decisionHint['model_id'])
                throw new \RuntimeException('DECISION_OPERATION_MODEL_MISMATCH');

            $this->pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
            $this->pdo->beginTransaction();

            // Model registry is a per-model write mutex. AL-186.63 commitNode()
            // and createBranch() acquire the same lock before branch locks.
            $modelLock=$this->pdo->prepare('SELECT root_node_id FROM ithink_knowledge_dag_models'
                .' WHERE model_id=:model FOR UPDATE');
            $modelLock->execute(['model'=>$operationHint['model_id']]);
            if(!$modelLock->fetch(PDO::FETCH_ASSOC))throw new \RuntimeException('MODEL_ROOT_NOT_REGISTERED');

            // Lock order: model registry -> branch -> operation -> decision -> attestations.
            $branchLock=$this->pdo->prepare('SELECT head_node_id,pointer_version FROM '.self::BRANCHES
                .' WHERE model_id=:model AND branch_name=:branch FOR UPDATE');
            $branchLock->execute(['model'=>$operationHint['model_id'],'branch'=>$operationHint['branch_name']]);
            $lockedBranch=$branchLock->fetch(PDO::FETCH_ASSOC)?:null;

            $operationLock=$this->pdo->prepare('SELECT operation_id,model_id,branch_name,expected_head,'
                .'expected_version,node_id,operation_fingerprint,status,failure_code'
                .' FROM '.self::OPERATIONS.' WHERE operation_id=:operation FOR UPDATE');
            $operationLock->execute(['operation'=>$decisionHint['operation_id']]);
            $operation=$operationLock->fetch(PDO::FETCH_ASSOC);
            if(!$operation)throw new \RuntimeException('OPERATION_NOT_FOUND');
            if($operation['status']!=='STARTED'){
                $existing=$this->findApplicationByOperation((string)$operation['operation_id']);
                if($existing!==null&&(string)$existing['decision_id']===$decisionId){
                    $this->pdo->commit();
                    return ['status'=>'ALREADY_APPLIED','application_id'=>$existing['application_id'],
                        'decision_id'=>$decisionId,'operation_id'=>$operation['operation_id'],
                        'to_status'=>$existing['to_status'],'idempotent'=>true,
                        'automatic_recovery'=>false,'graph_mutated'=>false];
                }
                throw new \RuntimeException('OPERATION_NOT_STARTED');
            }

            // Lock the decision row. AL-186.65 attest() now locks this same row,
            // so no new attestation can race between quorum verification and commit.
            $decisionLock=$this->pdo->prepare('SELECT decision_id,operation_id,model_id,evidence_fingerprint,'
                .'classification,requested_resolution FROM '.self::DECISIONS
                .' WHERE decision_id=:decision FOR UPDATE');
            $decisionLock->execute(['decision'=>$decisionId]);
            $decision=$decisionLock->fetch(PDO::FETCH_ASSOC);
            if(!$decision)throw new \RuntimeException('DECISION_NOT_FOUND');
            if((string)$decision['operation_id']!==(string)$operation['operation_id']
                ||(string)$decision['model_id']!==(string)$operation['model_id'])
                throw new \RuntimeException('DECISION_OPERATION_BINDING_MISMATCH');

            $priorDecisionApplication=$this->findApplicationByDecision($decisionId);
            if($priorDecisionApplication!==null){
                $this->pdo->commit();
                return ['status'=>'ALREADY_APPLIED','application_id'=>$priorDecisionApplication['application_id'],
                    'decision_id'=>$decisionId,'operation_id'=>$operation['operation_id'],
                    'to_status'=>$priorDecisionApplication['to_status'],'idempotent'=>true,
                    'automatic_recovery'=>false,'graph_mutated'=>false];
            }
            $priorOperationApplication=$this->findApplicationByOperation((string)$operation['operation_id']);
            if($priorOperationApplication!==null)throw new \RuntimeException('OPERATION_ALREADY_RECOVERED');

            if(!in_array($decision['requested_resolution'],['RECONCILE_AS_FAILED','RECONCILE_AS_COMMITTED'],true))
                throw new \RuntimeException('REVIEW_ONLY_CANNOT_BE_APPLIED');

            $attestStmt=$this->pdo->prepare('SELECT actor_id,actor_role,attested_evidence_fingerprint,attestation'
                .' FROM '.self::ATTESTATIONS.' WHERE decision_id=:decision ORDER BY attestation_id FOR UPDATE');
            $attestStmt->execute(['decision'=>$decisionId]);
            $attestations=$attestStmt->fetchAll(PDO::FETCH_ASSOC);
            $support=[];$rejects=0;
            foreach($attestations as $attestation){
                if(!hash_equals((string)$decision['evidence_fingerprint'],(string)$attestation['attested_evidence_fingerprint']))
                    continue;
                if($attestation['attestation']==='REJECT'){$rejects++;continue;}
                if($attestation['attestation']==='SUPPORT'){
                    if(isset($support[$attestation['actor_role']]))
                        throw new \\RuntimeException('DUPLICATE_SUPPORT_ROLE');
                    $support[$attestation['actor_role']]=$attestation;
                }
            }
            if($rejects>0)throw new \RuntimeException('DECISION_HAS_REJECTION');
            $actors=[];
            foreach(self::ROLES as $role){
                if(!isset($support[$role]))throw new \RuntimeException('ATTESTATION_QUORUM_INCOMPLETE');
                $supportActor=(string)$support[$role]['actor_id'];
                if(isset($actors[$supportActor]))throw new \RuntimeException('ATTESTATION_ACTORS_NOT_DISTINCT');
                $actors[$supportActor]=true;
            }
            if(!isset($support['APPROVER'])||!hash_equals((string)$support['APPROVER']['actor_id'],$actorId))
                throw new \RuntimeException('APPLYING_ACTOR_IS_NOT_APPROVER');

            $readyStmt=$this->pdo->prepare('SELECT event_id FROM '.self::DECISION_EVENTS
                .' WHERE decision_id=:decision AND event_type=:event AND evidence_fingerprint=:fingerprint'
                .' ORDER BY event_id DESC LIMIT 1 FOR UPDATE');
            $readyStmt->execute(['decision'=>$decisionId,'event'=>'EVALUATED_READY',
                'fingerprint'=>$decision['evidence_fingerprint']]);
            if(!$readyStmt->fetch(PDO::FETCH_ASSOC))throw new \RuntimeException('CURRENT_READY_EVALUATION_REQUIRED');

            if($lockedBranch!==null){
                // The AL-186.64 inspector will compare the locked pointer with
                // the operation's expected before/after state in this transaction.
            }
            $inspection=$this->reconciler->inspectOperationWithinTransaction((string)$operation['operation_id']);
            if(!isset($inspection['evidence'])||!is_array($inspection['evidence']))
                throw new \RuntimeException('CURRENT_EVIDENCE_UNAVAILABLE');
            $currentFingerprint=$this->fingerprint($inspection['evidence']);
            if(!hash_equals((string)$decision['evidence_fingerprint'],$currentFingerprint))
                throw new \RuntimeException('EVIDENCE_FINGERPRINT_STALE');
            if((string)$decision['classification']!==(string)($inspection['classification']??''))
                throw new \RuntimeException('CLASSIFICATION_STALE');
            if((string)$inspection['evidence']['operation']['status']!=='STARTED')
                throw new \RuntimeException('OPERATION_STATUS_CHANGED');
            if(($inspection['evidence']['graph_validation']['status']??null)!=='VERIFIED')
                throw new \RuntimeException('MODEL_GRAPH_NOT_VERIFIED');

            $resolution=(string)$decision['requested_resolution'];
            $classification=(string)$inspection['classification'];
            if($resolution==='RECONCILE_AS_FAILED'){
                if($classification!=='NO_GRAPH_EFFECT_OBSERVED'
                    ||($inspection['status']??null)!=='EVIDENCE_CONSISTENT'
                    ||($inspection['findings']??[])!==[])
                    throw new \RuntimeException('NO_GRAPH_EFFECT_NOT_PROVEN');
                if(!in_array($inspection['evidence']['node']['state']??null,['ABSENT','PREEXISTING_SOURCE_NODE'],true))
                    throw new \RuntimeException('UNEXPECTED_NODE_EFFECT');
                if(!in_array($inspection['evidence']['branch_pointer']['state']??null,['ABSENT','AT_EXPECTED_PRE_STATE'],true))
                    throw new \RuntimeException('BRANCH_PRE_STATE_NOT_PROVEN');
                $targetStatus='FAILED';$failureCode='RECOVERED_NO_GRAPH_EFFECT';
            }else{
                $findings=$inspection['findings']??[];
                $expectedFinding=count($findings)===1&&($findings[0]['code']??null)==='ATOMIC_COMMIT_EVIDENCE_BUT_OPERATION_NOT_COMMITTED';
                if($classification!=='ATOMIC_COMMIT_EVIDENCE_WITH_STALE_OPERATION_STATUS'
                    ||($inspection['status']??null)!=='EVIDENCE_REQUIRES_REVIEW'
                    ||!$expectedFinding
                    ||($inspection['evidence']['node']['state']??null)!=='PRESENT'
                    ||($inspection['evidence']['branch_events'][0]['linked_operation_status']??null)!=='STARTED'
                    ||($inspection['evidence']['branch_pointer']['state']??null)!=='AT_EXPECTED_POST_STATE')
                    throw new \RuntimeException('ATOMIC_COMMIT_EFFECT_NOT_PROVEN');
                $targetStatus='COMMITTED';$failureCode=null;
            }

            $applicationFingerprint=$this->fingerprint([
                'decision_id'=>$decisionId,'operation_id'=>$operation['operation_id'],
                'model_id'=>$operation['model_id'],'actor_id'=>$actorId,'rationale'=>$rationale,
                'resolution'=>$resolution,'classification'=>$classification,
                'evidence_fingerprint'=>$currentFingerprint,'from_status'=>'STARTED','to_status'=>$targetStatus
            ]);
            $insert=$this->pdo->prepare('INSERT INTO '.self::APPLICATIONS
                .' (application_id,decision_id,operation_id,model_id,applied_by,rationale,resolution,classification,'
                .'evidence_fingerprint,from_status,to_status,application_fingerprint)'
                .' VALUES (:application,:decision,:operation,:model,:actor,:rationale,:resolution,:classification,'
                .':evidence,:from_status,:to_status,:application_fingerprint)');
            $insert->execute(['application'=>$applicationId,'decision'=>$decisionId,
                'operation'=>$operation['operation_id'],'model'=>$operation['model_id'],'actor'=>$actorId,
                'rationale'=>$rationale,'resolution'=>$resolution,'classification'=>$classification,
                'evidence'=>$currentFingerprint,'from_status'=>'STARTED','to_status'=>$targetStatus,
                'application_fingerprint'=>$applicationFingerprint]);

            $update=$this->pdo->prepare('UPDATE '.self::OPERATIONS
                .' SET status=:target,failure_code=:failure,completed_at=CURRENT_TIMESTAMP'
                .' WHERE operation_id=:operation AND model_id=:model AND status=:started'
                .' AND operation_fingerprint=:operation_fingerprint');
            $update->execute(['target'=>$targetStatus,'failure'=>$failureCode,
                'operation'=>$operation['operation_id'],'model'=>$operation['model_id'],
                'started'=>'STARTED','operation_fingerprint'=>$operation['operation_fingerprint']]);
            if($update->rowCount()!==1)throw new \RuntimeException('OPERATION_COMPARE_AND_SWAP_FAILED');

            // Freeze the decision's attestation set after successful application.
            // AL-186.65 attest() checks this APPLIED event while holding the same
            // decision-row lock, so no later SUPPORT/REJECT can be appended.
            $appliedEvent=$this->pdo->prepare('INSERT INTO '.self::DECISION_EVENTS
                .' (decision_id,event_type,evidence_fingerprint,event_payload_json)'
                .' VALUES (:decision,:event,:fingerprint,:payload)');
            $appliedEvent->execute(['decision'=>$decisionId,'event'=>'APPLIED',
                'fingerprint'=>$currentFingerprint,'payload'=>$this->encode([
                    'application_id'=>$applicationId,'operation_id'=>$operation['operation_id'],
                    'actor_id'=>$actorId,'resolution'=>$resolution,'from_status'=>'STARTED',
                    'to_status'=>$targetStatus,'application_fingerprint'=>$applicationFingerprint
                ])]);

            $this->pdo->commit();
            return ['status'=>'APPLIED','application_id'=>$applicationId,'decision_id'=>$decisionId,
                'operation_id'=>$operation['operation_id'],'from_status'=>'STARTED','to_status'=>$targetStatus,
                'resolution'=>$resolution,'classification'=>$classification,
                'evidence_fingerprint'=>$currentFingerprint,'application_fingerprint'=>$applicationFingerprint,
                'transaction_committed'=>true,'idempotent'=>false,
                'automatic_recovery'=>false,'graph_mutated'=>false,'branch_pointer_mutated'=>false];
        }catch(Throwable $e){
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            return $this->failure('APPLICATION_REJECTED',$this->safeCode($e));
        }
    }

    private function findApplicationByDecision(string $decisionId): ?array
    {
        $stmt=$this->pdo->prepare('SELECT application_id,decision_id,operation_id,to_status FROM '.self::APPLICATIONS
            .' WHERE decision_id=:decision FOR UPDATE');
        $stmt->execute(['decision'=>$decisionId]);$row=$stmt->fetch(PDO::FETCH_ASSOC);
        return $row?:null;
    }

    private function findApplicationByOperation(string $operationId): ?array
    {
        $stmt=$this->pdo->prepare('SELECT application_id,decision_id,operation_id,to_status FROM '.self::APPLICATIONS
            .' WHERE operation_id=:operation FOR UPDATE');
        $stmt->execute(['operation'=>$operationId]);$row=$stmt->fetch(PDO::FETCH_ASSOC);
        return $row?:null;
    }

    private function fingerprint(array $value): string
    {return hash('sha256',$this->encode($this->canonicalize($value)));}

    private function encode(mixed $value): string
    {return json_encode($value,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);}

    private function canonicalize(mixed $value): mixed
    {
        if(!is_array($value))return $value;
        foreach($value as $key=>$item)$value[$key]=$this->canonicalize($item);
        if(!array_is_list($value))ksort($value,SORT_STRING);
        return $value;
    }

    private function safeCode(Throwable $e): string
    {
        $message=$e->getMessage();
        return preg_match('/^[A-Z0-9_]+$/',$message)?$message:
            ($e instanceof PDOException?'SQL_TRANSACTION_FAILED':'INTERNAL_ERROR');
    }

    private function failure(string $status,string $code): array
    {return ['status'=>$status,'code'=>$code,'automatic_recovery'=>false,'graph_mutated'=>false];}
}
