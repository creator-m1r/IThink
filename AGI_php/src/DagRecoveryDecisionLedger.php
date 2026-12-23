<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use PDO;
use PDOException;
use Throwable;

/**
 * AL-186.65 — append-only decision and attestation ledger for DAG recovery.
 *
 * This component can create proposals, collect role-separated attestations
 * and evaluate whether a proposal is still supported by current evidence.
 * It deliberately cannot execute a recovery or mutate the DAG operation log.
 */
final class DagRecoveryDecisionLedger
{
    public const VERSION='AL-186.65-PHP-0.1.0';

    private const DECISIONS='ithink_knowledge_dag_recovery_decisions';
    private const ATTESTATIONS='ithink_knowledge_dag_recovery_attestations';
    private const EVENTS='ithink_knowledge_dag_recovery_decision_events';

    private const ROLES=['INVESTIGATOR','INDEPENDENT_VERIFIER','APPROVER'];
    private const RESOLUTIONS=['RECONCILE_AS_FAILED','RECONCILE_AS_COMMITTED','REVIEW_ONLY'];

    public function __construct(
        private PDO $pdo,
        private DagCrashRecoveryReconciliationEngine $reconciler
    ) {
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
    }

    /** Create an immutable proposal bound to the exact observed evidence. */
    public function propose(
        string $operationId,string $decisionId,string $resolution,string $createdBy
    ): array {
        if(trim($operationId)===''||trim($decisionId)===''||trim($createdBy)==='')
            return $this->failure('INVALID_INPUT','PROPOSAL_IDENTITY_INVALID');
        if(!in_array($resolution,self::RESOLUTIONS,true))
            return $this->failure('INVALID_INPUT','RESOLUTION_NOT_ALLOWED');

        $inspection=$this->reconciler->inspectOperation($operationId);
        if(($inspection['status']??null)==='NOT_FOUND')
            return $this->failure('OPERATION_NOT_FOUND','OPERATION_NOT_FOUND');
        if(!isset($inspection['evidence'])||!is_array($inspection['evidence']))
            return $this->failure('INSPECTION_NOT_USABLE','INSPECTION_HAS_NO_EVIDENCE');

        $classification=(string)($inspection['classification']??'UNRESOLVED');
        if(!$this->resolutionMatchesEvidence($resolution,$classification))
            return $this->failure('RESOLUTION_NOT_SUPPORTED_BY_EVIDENCE','CLASSIFICATION_RESOLUTION_MISMATCH');

        $fingerprint=$this->fingerprint($inspection['evidence']);
        $proposal=[
            'schema'=>'ithink.dag-recovery-decision/1',
            'decision_id'=>$decisionId,
            'operation_id'=>$operationId,
            'model_id'=>(string)($inspection['evidence']['operation']['model_id']??''),
            'evidence_fingerprint'=>$fingerprint,
            'classification'=>$classification,
            'requested_resolution'=>$resolution,
            'inspection'=>$inspection,
            'created_by'=>$createdBy
        ];
        $json=$this->encode($proposal);
        if($json===null)return $this->failure('SERIALIZATION_FAILED','PROPOSAL_JSON_INVALID');

        try{
            if($this->pdo->inTransaction())return $this->failure('TRANSACTION_ALREADY_ACTIVE','OWN_TRANSACTION_REQUIRED');
            $this->pdo->beginTransaction();
            $insert=$this->pdo->prepare('INSERT INTO '.self::DECISIONS
                .' (decision_id,operation_id,model_id,evidence_fingerprint,classification,requested_resolution,proposal_json,created_by)'
                .' VALUES (:decision,:operation,:model,:fingerprint,:classification,:resolution,:proposal,:actor)');
            $insert->execute(['decision'=>$decisionId,'operation'=>$operationId,
                'model'=>$proposal['model_id'],'fingerprint'=>$fingerprint,'classification'=>$classification,
                'resolution'=>$resolution,'proposal'=>$json,'actor'=>$createdBy]);
            $this->appendEvent($decisionId,'PROPOSED',$fingerprint,[
                'operation_id'=>$operationId,'classification'=>$classification,'resolution'=>$resolution]);
            $this->pdo->commit();
            return ['status'=>'PROPOSED','decision_id'=>$decisionId,'operation_id'=>$operationId,
                'evidence_fingerprint'=>$fingerprint,'classification'=>$classification,
                'requested_resolution'=>$resolution,'writes_performed'=>true];
        }catch(Throwable $e){
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            return $this->failure('PROPOSAL_WRITE_FAILED',$this->safeCode($e));
        }
    }

    /** Append one role-bound attestation; caller must supply authenticated actor identity. */
    public function attest(
        string $decisionId,string $actorId,string $role,string $attestation,
        string $evidenceFingerprint,string $rationale,?string $credentialReference=null
    ): array {
        if(trim($decisionId)===''||trim($actorId)===''||trim($rationale)==='')
            return $this->failure('INVALID_INPUT','ATTESTATION_FIELDS_REQUIRED');
        if(!in_array($role,self::ROLES,true))
            return $this->failure('INVALID_INPUT','ATTESTATION_ROLE_INVALID');
        if(!in_array($attestation,['SUPPORT','REJECT'],true))
            return $this->failure('INVALID_INPUT','ATTESTATION_VALUE_INVALID');
        if(!preg_match('/^[a-f0-9]{64}$/',$evidenceFingerprint))
            return $this->failure('INVALID_INPUT','EVIDENCE_FINGERPRINT_INVALID');

        try{
            if($this->pdo->inTransaction())return $this->failure('TRANSACTION_ALREADY_ACTIVE','OWN_TRANSACTION_REQUIRED');
            $this->pdo->beginTransaction();
            // Serialize attestations against a concurrent guarded application:
            // the executor locks this same decision row before checking quorum.
            $decisionStmt=$this->pdo->prepare('SELECT evidence_fingerprint FROM '.self::DECISIONS
                .' WHERE decision_id=:decision FOR UPDATE');
            $decisionStmt->execute(['decision'=>$decisionId]);
            $decision=$decisionStmt->fetch(PDO::FETCH_ASSOC);
            if(!$decision){
                $this->pdo->rollBack();
                return $this->failure('DECISION_NOT_FOUND','DECISION_NOT_FOUND');
            }
            if(!hash_equals((string)$decision['evidence_fingerprint'],$evidenceFingerprint)){
                $this->pdo->rollBack();
                return $this->failure('ATTESTATION_EVIDENCE_MISMATCH','EVIDENCE_FINGERPRINT_MISMATCH');
            }
            $applied=$this->pdo->prepare('SELECT event_id FROM '.self::EVENTS
                .' WHERE decision_id=:decision AND event_type=:applied LIMIT 1 FOR UPDATE');
            $applied->execute(['decision'=>$decisionId,'applied'=>'APPLIED']);
            if($applied->fetch(PDO::FETCH_ASSOC)){
                $this->pdo->rollBack();
                return $this->failure('DECISION_ALREADY_APPLIED','ATTESTATIONS_FROZEN_AFTER_APPLICATION');
            }
            $insert=$this->pdo->prepare('INSERT INTO '.self::ATTESTATIONS
                .' (decision_id,actor_id,actor_role,attested_evidence_fingerprint,attestation,rationale,credential_reference)'
                .' VALUES (:decision,:actor,:role,:fingerprint,:attestation,:rationale,:credential)');
            $insert->execute(['decision'=>$decisionId,'actor'=>$actorId,'role'=>$role,
                'fingerprint'=>$evidenceFingerprint,'attestation'=>$attestation,
                'rationale'=>$rationale,'credential'=>$credentialReference]);
            $this->appendEvent($decisionId,'ATTESTED',$evidenceFingerprint,[
                'actor_id'=>$actorId,'actor_role'=>$role,'attestation'=>$attestation]);
            $this->pdo->commit();
            return ['status'=>'ATTESTED','decision_id'=>$decisionId,'actor_role'=>$role,
                'attestation'=>$attestation,'writes_performed'=>true];
        }catch(Throwable $e){
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            return $this->failure('ATTESTATION_WRITE_FAILED',$this->safeCode($e));
        }
    }

    /**
     * Re-inspect current operation evidence and evaluate three distinct roles.
     * READY means eligible for a later guarded executor, not permission to mutate.
     */
    public function evaluate(string $decisionId): array
    {
        if(trim($decisionId)==='')return $this->failure('INVALID_INPUT','DECISION_ID_EMPTY');
        if($this->pdo->inTransaction())return $this->failure('TRANSACTION_ALREADY_ACTIVE','OWN_CONNECTION_REQUIRED');
        try{
            // The first inspection is advisory. The decision lock below serializes
            // evaluation against attestations and guarded application.
            $decisionHint=$this->fetchDecision($decisionId);
            if($decisionHint===null)return $this->failure('DECISION_NOT_FOUND','DECISION_NOT_FOUND');
            $inspection=$this->reconciler->inspectOperation((string)$decisionHint['operation_id']);
            if(!isset($inspection['evidence'])||!is_array($inspection['evidence']))
                return $this->failure('CURRENT_INSPECTION_FAILED','CURRENT_EVIDENCE_UNAVAILABLE');
            $currentFingerprint=$this->fingerprint($inspection['evidence']);

            $this->pdo->beginTransaction();
            $lock=$this->pdo->prepare('SELECT decision_id,operation_id,model_id,evidence_fingerprint,'
                .'classification,requested_resolution FROM '.self::DECISIONS
                .' WHERE decision_id=:decision FOR UPDATE');
            $lock->execute(['decision'=>$decisionId]);
            $decision=$lock->fetch(PDO::FETCH_ASSOC);
            if(!$decision){
                $this->pdo->rollBack();
                return $this->failure('DECISION_NOT_FOUND','DECISION_NOT_FOUND');
            }
            $applied=$this->pdo->prepare('SELECT event_id FROM '.self::EVENTS
                .' WHERE decision_id=:decision AND event_type=:applied LIMIT 1 FOR UPDATE');
            $applied->execute(['decision'=>$decisionId,'applied'=>'APPLIED']);
            if($applied->fetch(PDO::FETCH_ASSOC)){
                $this->pdo->rollBack();
                return $this->failure('DECISION_ALREADY_APPLIED','EVALUATION_AFTER_APPLICATION_FORBIDDEN');
            }

            $sameEvidence=hash_equals((string)$decision['evidence_fingerprint'],$currentFingerprint);
            $sameClassification=(string)$decision['classification']===(string)($inspection['classification']??'UNRESOLVED');
            $resolutionAllowed=$this->resolutionMatchesEvidence(
                (string)$decision['requested_resolution'],(string)($inspection['classification']??'UNRESOLVED'));

            // Read attestations only after taking the same decision-row lock used
            // by attest() and AL-186.66 apply().
            $stmt=$this->pdo->prepare('SELECT actor_id,actor_role,attestation,attested_evidence_fingerprint'
                .' FROM '.self::ATTESTATIONS.' WHERE decision_id=:decision ORDER BY attestation_id FOR UPDATE');
            $stmt->execute(['decision'=>$decisionId]);$rows=$stmt->fetchAll(PDO::FETCH_ASSOC);
            $support=[];$rejects=[];$duplicateSupportRoles=[];
            foreach($rows as $row){
                if(!hash_equals((string)$decision['evidence_fingerprint'],(string)$row['attested_evidence_fingerprint']))continue;
                if($row['attestation']==='REJECT')$rejects[]=$row;
                if($row['attestation']==='SUPPORT'){
                    if(isset($support[$row['actor_role']]))$duplicateSupportRoles[]=(string)$row['actor_role'];
                    $support[$row['actor_role']]=$row;
                }
            }
            $actors=[];$distinct=true;
            foreach(self::ROLES as $role){
                if(!isset($support[$role]))continue;
                $actor=(string)$support[$role]['actor_id'];
                if(isset($actors[$actor]))$distinct=false;
                $actors[$actor]=true;
            }
            $quorum=count($support)===3&&$distinct&&$duplicateSupportRoles===[];
            if(!$sameEvidence||!$sameClassification)$status='STALE';
            elseif(!$resolutionAllowed)$status='BLOCKED';
            elseif($rejects!==[])$status='REJECTED';
            elseif(!$quorum)$status='INSUFFICIENT_ATTESTATIONS';
            else $status='READY_FOR_GUARDED_EXECUTION';

            $eventType=match($status){
                'STALE'=>'EVALUATED_STALE',
                'REJECTED'=>'EVALUATED_REJECTED',
                'INSUFFICIENT_ATTESTATIONS','BLOCKED'=>'EVALUATED_INSUFFICIENT',
                default=>'EVALUATED_READY'
            };
            $this->appendEvent($decisionId,$eventType,$currentFingerprint,[
                'evaluation_status'=>$status,'same_evidence'=>$sameEvidence,
                'same_classification'=>$sameClassification,'resolution_allowed'=>$resolutionAllowed,
                'supporting_roles'=>array_keys($support),'reject_count'=>count($rejects),
                'distinct_actors'=>$distinct,'duplicate_support_roles'=>$duplicateSupportRoles]);
            $this->pdo->commit();
            return ['status'=>$status,'decision_id'=>$decisionId,
                'stored_evidence_fingerprint'=>$decision['evidence_fingerprint'],
                'current_evidence_fingerprint'=>$currentFingerprint,
                'supporting_roles'=>array_keys($support),'reject_count'=>count($rejects),
                'distinct_actors'=>$distinct,'duplicate_support_roles'=>$duplicateSupportRoles,'automatic_recovery'=>false,
                'operation_mutated'=>false,'writes_performed'=>true,
                'next_boundary'=>'A separate guarded executor must revalidate under row locks.'];
        }catch(Throwable $e){
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            return $this->failure('EVALUATION_FAILED',$this->safeCode($e));
        }
    }

    public function fetchDecision(string $decisionId): ?array
    {
        $stmt=$this->pdo->prepare('SELECT decision_id,operation_id,model_id,evidence_fingerprint,classification,'
            .'requested_resolution,proposal_json,created_by,created_at FROM '.self::DECISIONS.' WHERE decision_id=:decision');
        $stmt->execute(['decision'=>$decisionId]);$row=$stmt->fetch(PDO::FETCH_ASSOC);
        return $row?:null;
    }

    private function resolutionMatchesEvidence(string $resolution,string $classification): bool
    {
        return match($resolution){
            'RECONCILE_AS_FAILED'=>$classification==='NO_GRAPH_EFFECT_OBSERVED',
            'RECONCILE_AS_COMMITTED'=>$classification==='ATOMIC_COMMIT_EVIDENCE_WITH_STALE_OPERATION_STATUS',
            'REVIEW_ONLY'=>true,
            default=>false
        };
    }

    private function appendEvent(string $decisionId,string $type,string $fingerprint,array $payload): void
    {
        $stmt=$this->pdo->prepare('INSERT INTO '.self::EVENTS
            .' (decision_id,event_type,evidence_fingerprint,event_payload_json)'
            .' VALUES (:decision,:type,:fingerprint,:payload)');
        $stmt->execute(['decision'=>$decisionId,'type'=>$type,'fingerprint'=>$fingerprint,
            'payload'=>$this->encode($payload)]);
    }

    private function fingerprint(array $evidence): string
    {return hash('sha256',$this->encode($evidence)??'');}

    private function encode(array $value): ?string
    {
        try{return json_encode($this->canonicalize($value),
            JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);}
        catch(Throwable){return null;}
    }

    private function canonicalize(array $value): array
    {
        foreach($value as $key=>$item)if(is_array($item))$value[$key]=$this->canonicalize($item);
        if(!array_is_list($value))ksort($value,SORT_STRING);
        return $value;
    }

    private function safeCode(Throwable $e): string
    {
        $message=$e->getMessage();
        return preg_match('/^[A-Z0-9_]+$/',$message)?$message:
            ($e instanceof PDOException?'SQL_WRITE_FAILED':'INTERNAL_ERROR');
    }

    private function failure(string $status,string $code): array
    {return ['status'=>$status,'code'=>$code,'automatic_recovery'=>false,'operation_mutated'=>false];}
}
