<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use PDO;
use Throwable;

/**
 * AL-186.59 — independent read-only verification of persisted knowledge.
 * This class does not call AL-186.56/57/58 verification components.
 * Deploy with a SELECT-only database account.
 */
final class IndependentKnowledgeSnapshotVerifier
{
    public const VERSION = 'AL-186.59-PHP-0.1.0';
    private const SNAPSHOTS='ithink_knowledge_snapshots';
    private const EDGES='ithink_knowledge_dependency_edges';
    private const EVENTS='ithink_knowledge_snapshot_events';
    private const HEADS='ithink_knowledge_model_heads';
    private const OPERATIONS='ithink_knowledge_snapshot_operations';

    public function __construct(private PDO $pdo)
    {
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
    }

    public function verifyRevision(string $modelId,int $revision): array
    {
        if(trim($modelId)===''||$revision<1)return $this->failure('INVALID_INPUT','MODEL_OR_REVISION_INVALID');
        try{
            $this->pdo->beginTransaction();
            $row=$this->fetchSnapshot($modelId,$revision);
            if($row===null){$this->pdo->commit();return $this->failure('NOT_FOUND','SNAPSHOT_NOT_FOUND');}
            $report=$this->verifyLoadedRevision($row);
            $this->pdo->commit();
            return $report;
        }catch(Throwable $e){
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            return $this->failure('VERIFICATION_FAILED',$this->safeCode($e));
        }
    }

    public function verifyModel(string $modelId,int $limit=10000): array
    {
        if(trim($modelId)==='')return $this->failure('INVALID_INPUT','MODEL_ID_EMPTY');
        $limit=max(1,min(50000,$limit));
        try{
            $this->pdo->beginTransaction();
            $q=$this->pdo->prepare(
                'SELECT snapshot_id,model_id,revision,parent_revision,snapshot_json,model_json,'
                .'dependency_index_json,snapshot_fingerprint,model_fingerprint,index_fingerprint '
                .'FROM '.self::SNAPSHOTS.' WHERE model_id=:model_id ORDER BY revision ASC LIMIT '.($limit+1)
            );
            $q->execute(['model_id'=>$modelId]);
            $rows=$q->fetchAll(PDO::FETCH_ASSOC);
            $truncated=count($rows)>$limit;
            if($truncated)$rows=array_slice($rows,0,$limit);
            $reports=[];$findings=[];$previous=null;$lastId=null;
            foreach($rows as $row){
                $r=$this->verifyLoadedRevision($row,false);$reports[]=$r;
                foreach($r['findings'] as $f)$findings[]=$f;
                $rev=(int)$row['revision'];
                $parent=$row['parent_revision']===null?null:(int)$row['parent_revision'];
                if($parent!==$previous)$findings[]=$this->finding('STRUCTURAL','REVISION_PARENT_CHAIN_BROKEN','ERROR',[
                    'revision'=>$rev,'expected_parent_revision'=>$previous,'actual_parent_revision'=>$parent]);
                if($rev<1||($previous!==null&&$rev<=$previous))
                    $findings[]=$this->finding('STRUCTURAL','REVISION_ORDER_INVALID','ERROR',['revision'=>$rev]);
                $previous=$rev;$lastId=(string)$row['snapshot_id'];
            }
            $head=$this->fetchHead($modelId);
            if($head===null)$findings[]=$this->finding('STRUCTURAL','MODEL_HEAD_MISSING','ERROR',[]);
            else{
                $headRevision=$head['current_revision']===null?null:(int)$head['current_revision'];
                if($headRevision!==$previous||$head['current_snapshot_id']!==$lastId)
                    $findings[]=$this->finding('STRUCTURAL','MODEL_HEAD_DOES_NOT_MATCH_LATEST_SNAPSHOT','ERROR',[
                        'head_revision'=>$headRevision,'latest_snapshot_revision'=>$previous,
                        'head_snapshot_id'=>$head['current_snapshot_id'],'latest_snapshot_id'=>$lastId]);
            }
            $this->pdo->commit();
            $summary=$this->summarize($findings);
            $report=[
                'schema'=>'ithink.independent-knowledge-verification-report','schema_version'=>'1.0.0',
                'verifier_version'=>self::VERSION,'model_id'=>$modelId,'examined_revisions'=>count($rows),
                'truncated'=>$truncated,'revision_reports'=>$reports,'findings'=>$findings,'summary'=>$summary,
            ];
            $report['report_fingerprint']=$this->digest($report);
            $report['status']=$summary['error_count']>0?'VERIFICATION_ERRORS':
                ($summary['warning_count']>0?'VERIFIED_WITH_WARNINGS':'VERIFIED');
            return $report;
        }catch(Throwable $e){
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            return $this->failure('MODEL_VERIFICATION_FAILED',$this->safeCode($e));
        }
    }

    /** Re-check a detached report digest; this does not authenticate its producer. */
    public function verifyReportEnvelope(array $report): array
    {
        $fingerprint=$report['report_fingerprint']??null;
        if(!is_string($fingerprint)||!preg_match('/^[a-f0-9]{64}$/',$fingerprint))
            return $this->failure('INVALID_REPORT','REPORT_FINGERPRINT_INVALID');
        unset($report['report_fingerprint']);
        if(($report['schema']??null)==='ithink.independent-knowledge-verification-report')unset($report['status']);
        $actual=$this->digest($report);$valid=hash_equals($fingerprint,$actual);
        return ['status'=>$valid?'REPORT_INTEGRITY_VERIFIED':'REPORT_INTEGRITY_FAILED',
            'valid'=>$valid,'expected_fingerprint'=>$fingerprint,'actual_fingerprint'=>$actual,
            'identity_authenticated'=>false];
    }

    private function verifyLoadedRevision(array $row,bool $includeLineage=true): array
    {
        $findings=[];$modelId=(string)$row['model_id'];$revision=(int)$row['revision'];$snapshotId=(string)$row['snapshot_id'];
        try{
            $snapshot=$this->decode((string)$row['snapshot_json']);
            $model=$this->decode((string)$row['model_json']);
            $storedIndex=$this->decode((string)$row['dependency_index_json']);
        }catch(Throwable $e){
            return $this->revisionReport($modelId,$revision,$snapshotId,[
                $this->finding('STORAGE','PAYLOAD_JSON_INVALID','ERROR',['error'=>$this->safeCode($e)])]);
        }
        $rawHash=hash('sha256',(string)$row['snapshot_json']);
        if(!hash_equals((string)$row['snapshot_fingerprint'],$rawHash))
            $findings[]=$this->finding('STORAGE','SNAPSHOT_RAW_FINGERPRINT_MISMATCH','ERROR',[
                'stored'=>$row['snapshot_fingerprint'],'computed'=>$rawHash]);
        if($snapshotId!==$modelId.':'.$revision)
            $findings[]=$this->finding('STRUCTURAL','SNAPSHOT_IDENTIFIER_MISMATCH','ERROR',[
                'expected'=>$modelId.':'.$revision,'actual'=>$snapshotId]);
        if(array_key_exists('events',$snapshot)&&!is_array($snapshot['events']))
            $findings[]=$this->finding('STRUCTURAL','SNAPSHOT_EVENT_COLLECTION_INVALID','ERROR',[]);
        if(($snapshot['status']??null)!=='RECONCILED'||(int)($snapshot['revision']??0)!==$revision
            ||!is_array($snapshot['statuses']??null)||!is_array($snapshot['active_fact_ids']??null))
            $findings[]=$this->finding('STRUCTURAL','KNOWLEDGE_SNAPSHOT_CONTRACT_INVALID','ERROR',[
                'snapshot_status'=>$snapshot['status']??null,'snapshot_revision'=>$snapshot['revision']??null]);
        $rebuilt=$this->independentIndex($model,$revision);
        if(!($rebuilt['valid']??false))
            $findings[]=$this->finding('LOGICAL','MODEL_CANNOT_REBUILD_EXPECTED_INDEX','ERROR',['issues'=>$rebuilt['issues']??[]]);
        else{
            $this->compareIndex($storedIndex,$rebuilt['artifact'],$findings);
            if(!hash_equals((string)$row['model_fingerprint'],$rebuilt['artifact']['model_fingerprint']))
                $findings[]=$this->finding('STORAGE','DATABASE_MODEL_FINGERPRINT_MISMATCH','ERROR',[]);
            if(!hash_equals((string)$row['index_fingerprint'],$rebuilt['artifact']['index_fingerprint']))
                $findings[]=$this->finding('STORAGE','DATABASE_INDEX_FINGERPRINT_MISMATCH','ERROR',[]);
        }
        $this->verifyEdges($snapshotId,$storedIndex,$findings);
        $this->verifyEvents($snapshotId,$snapshot,$findings);
        $this->verifyOperation($modelId,$revision,$row,$findings);
        if($includeLineage){
            $lineage=$this->lineage($modelId,$revision);
            if(!($lineage['valid']??false))$findings[]=$this->finding('STRUCTURAL','REVISION_LINEAGE_INVALID','ERROR',$lineage);
        }
        return $this->revisionReport($modelId,$revision,$snapshotId,$findings,[
            'snapshot_fingerprint'=>$rawHash,
            'independent_model_fingerprint'=>$rebuilt['artifact']['model_fingerprint']??null,
            'independent_index_fingerprint'=>$rebuilt['artifact']['index_fingerprint']??null]);
    }

    /** Independent implementation of the AL-186.56 normalization/index contract. */
    private function independentIndex(array $model,int $revision): array
    {
        if($revision<1)return ['valid'=>false,'issues'=>[['code'=>'REVISION_INVALID']]];
        foreach(['known_proposition_ids','rules','contradiction_pairs'] as $field)
            if(!is_array($model[$field]??null))return ['valid'=>false,'issues'=>[['code'=>'MODEL_FIELD_INVALID','field'=>$field]]];
        $issues=[];$props=[];
        foreach($model['known_proposition_ids'] as $i=>$id){
            if(!is_string($id)||trim($id)==='')$issues[]=['code'=>'PROPOSITION_ID_INVALID','position'=>$i];
            else $props[$id]=true;
        }
        $rules=[];$seen=[];
        foreach($model['rules'] as $i=>$rule){
            if(!is_array($rule)||!is_string($rule['rule_id']??null)||trim($rule['rule_id'])===''
                ||!is_string($rule['conclusion_id']??null)||trim($rule['conclusion_id'])===''
                ||!is_array($rule['premises']??null)){
                $issues[]=['code'=>'RULE_DECLARATION_INVALID','position'=>$i];continue;
            }
            $rid=$rule['rule_id'];
            if(isset($seen[$rid])){$issues[]=['code'=>'RULE_IDENTIFIER_REPEATED','rule_id'=>$rid];continue;}
            $seen[$rid]=true;$premiseSet=[];
            foreach($rule['premises'] as $j=>$premise){
                if(!is_string($premise)||trim($premise)===''){$issues[]=['code'=>'PREMISE_IDENTIFIER_INVALID','rule_id'=>$rid,'position'=>$j];continue;}
                $premiseSet[$premise]=true;$props[$premise]=true;
            }
            $props[$rule['conclusion_id']]=true;$premises=array_keys($premiseSet);sort($premises,SORT_STRING);
            $rules[]=['rule_id'=>$rid,'conclusion_id'=>$rule['conclusion_id'],'premises'=>$premises];
        }
        usort($rules,static fn(array $a,array $b):int=>strcmp($a['rule_id'],$b['rule_id']));
        $pairs=[];
        foreach($model['contradiction_pairs'] as $i=>$pair){
            if(!is_array($pair)||!is_string($pair['left']??null)||!is_string($pair['right']??null)
                ||trim($pair['left'])===''||trim($pair['right'])===''||$pair['left']===$pair['right']){
                $issues[]=['code'=>'CONTRADICTION_DECLARATION_INVALID','position'=>$i];continue;
            }
            $sides=[$pair['left'],$pair['right']];sort($sides,SORT_STRING);
            $pairs[implode("\0",$sides)]=['left'=>$sides[0],'right'=>$sides[1]];
            $props[$sides[0]]=true;$props[$sides[1]]=true;
        }
        if($issues!==[])return ['valid'=>false,'issues'=>$issues];
        ksort($props,SORT_STRING);ksort($pairs,SORT_STRING);
        $normalized=['proposition_ids'=>array_keys($props),'rule_ids'=>array_column($rules,'rule_id'),
            'rules'=>$rules,'contradiction_pairs'=>array_values($pairs),'issues'=>[]];
        $forward=[];$reverse=[];$byConclusion=[];
        foreach($rules as $rule){
            $rid=$rule['rule_id'];$target=$rule['conclusion_id'];$byConclusion[$target][]=$rid;
            foreach($rule['premises'] as $premise){$forward[$rid][$premise]=true;$reverse[$premise][$target][$rid]=true;}
        }
        $forwardMap=[];
        foreach($forward as $rid=>$set){$ids=array_keys($set);sort($ids,SORT_STRING);$forwardMap[$rid]=$ids;}
        ksort($forwardMap,SORT_STRING);
        $reverseMap=[];
        foreach($reverse as $premise=>$targets){
            $reverseMap[$premise]=[];
            foreach($targets as $target=>$set){$ids=array_keys($set);sort($ids,SORT_STRING);$reverseMap[$premise][$target]=$ids;}
            ksort($reverseMap[$premise],SORT_STRING);
        }
        ksort($reverseMap,SORT_STRING);
        foreach($byConclusion as &$ids)sort($ids,SORT_STRING);
        unset($ids);ksort($byConclusion,SORT_STRING);
        $payload=['forward_rule_premises'=>$forwardMap,'reverse_premise_dependents'=>$reverseMap,
            'rule_ids_by_conclusion'=>$byConclusion,'proposition_ids'=>$normalized['proposition_ids'],
            'rule_ids'=>$normalized['rule_ids'],'contradiction_pairs'=>$normalized['contradiction_pairs']];
        return ['valid'=>true,'issues'=>[],'artifact'=>[
            'schema'=>'ithink.knowledge-dependency-index','schema_version'=>'1.0.0','revision'=>$revision,
            'model_fingerprint'=>$this->digest($normalized),'index_fingerprint'=>$this->digest($payload),'index'=>$payload]];
    }

    private function compareIndex(array $stored,array $expected,array &$findings): void
    {
        if(($stored['schema']??null)!==$expected['schema']||($stored['schema_version']??null)!==$expected['schema_version']
            ||(int)($stored['revision']??0)!==$expected['revision'])
            $findings[]=$this->finding('STRUCTURAL','INDEX_ENVELOPE_MISMATCH','ERROR',[]);
        if(!is_array($stored['index']??null)){
            $findings[]=$this->finding('STRUCTURAL','INDEX_PAYLOAD_MISSING','ERROR',[]);return;
        }
        $modelFp=$stored['model_fingerprint']??null;$indexFp=$stored['index_fingerprint']??null;
        $actualDigest=$this->digest($stored['index']);
        if(!is_string($modelFp)||!hash_equals($expected['model_fingerprint'],$modelFp))
            $findings[]=$this->finding('LOGICAL','STORED_MODEL_FINGERPRINT_DIFFERS_FROM_REBUILD','ERROR',[]);
        if(!is_string($indexFp)||!hash_equals($actualDigest,$indexFp))
            $findings[]=$this->finding('STORAGE','STORED_INDEX_SELF_FINGERPRINT_INVALID','ERROR',[]);
        if(!is_string($indexFp)||!hash_equals($expected['index_fingerprint'],$indexFp))
            $findings[]=$this->finding('LOGICAL','STORED_INDEX_DIFFERS_FROM_INDEPENDENT_REBUILD','ERROR',[]);
        if($this->canonicalize($stored['index'])!==$this->canonicalize($expected['index']))
            $findings[]=$this->finding('LOGICAL','INDEX_STRUCTURE_DIFFERS_FROM_REBUILD','ERROR',[]);
    }

    private function verifyEdges(string $snapshotId,array $index,array &$findings): void
    {
        $expected=[];
        foreach(($index['index']['reverse_premise_dependents']??[]) as $premise=>$targets){
            if(!is_array($targets)){$findings[]=$this->finding('STRUCTURAL','INDEX_REVERSE_TARGETS_INVALID','ERROR',[]);return;}
            foreach($targets as $target=>$ruleIds){
                if(!is_array($ruleIds)){$findings[]=$this->finding('STRUCTURAL','INDEX_RULE_LIST_INVALID','ERROR',[]);return;}
                foreach($ruleIds as $rid)$expected[]=['premise_id'=>(string)$premise,'conclusion_id'=>(string)$target,'rule_id'=>(string)$rid];
            }
        }
        $q=$this->pdo->prepare('SELECT premise_id,conclusion_id,rule_id FROM '.self::EDGES.' WHERE snapshot_id=:id');
        $q->execute(['id'=>$snapshotId]);
        $actual=array_map(static fn(array $r):array=>['premise_id'=>(string)$r['premise_id'],
            'conclusion_id'=>(string)$r['conclusion_id'],'rule_id'=>(string)$r['rule_id']],$q->fetchAll(PDO::FETCH_ASSOC));
        usort($expected,fn(array $a,array $b):int=>$this->compareEdge($a,$b));
        usort($actual,fn(array $a,array $b):int=>$this->compareEdge($a,$b));
        if($expected!==$actual)$findings[]=$this->finding('STORAGE','PERSISTED_DEPENDENCY_EDGES_DIFFER_FROM_INDEX','ERROR',[
            'expected_count'=>count($expected),'actual_count'=>count($actual),
            'missing_edges'=>$this->boundedDifference($expected,$actual),
            'unexpected_edges'=>$this->boundedDifference($actual,$expected)]);
    }

    private function verifyEvents(string $snapshotId,array $snapshot,array &$findings): void
    {
        $expected=is_array($snapshot['events']??null)?array_values($snapshot['events']):[];
        $q=$this->pdo->prepare('SELECT event_ordinal,event_json FROM '.self::EVENTS.' WHERE snapshot_id=:id ORDER BY event_ordinal');
        $q->execute(['id'=>$snapshotId]);$actual=[];$ordinals=[];
        try{foreach($q->fetchAll(PDO::FETCH_ASSOC) as $row){$actual[]=$this->decode((string)$row['event_json']);$ordinals[]=(int)$row['event_ordinal'];}}
        catch(Throwable $e){$findings[]=$this->finding('STORAGE','PERSISTED_EVENT_JSON_INVALID','ERROR',['error'=>$this->safeCode($e)]);return;}
        $expectedOrdinals=$expected===[]?[]:range(0,count($expected)-1);
        if($expectedOrdinals!==$ordinals)$findings[]=$this->finding('STRUCTURAL','EVENT_ORDINAL_SEQUENCE_INVALID','ERROR',[
            'expected_ordinals'=>$expectedOrdinals,'actual_ordinals'=>$ordinals]);
        if($this->canonicalize($expected)!==$this->canonicalize($actual))
            $findings[]=$this->finding('STORAGE','PERSISTED_EVENTS_DIFFER_FROM_SNAPSHOT','ERROR',[
                'expected_count'=>count($expected),'actual_count'=>count($actual)]);
    }

    private function verifyOperation(string $modelId,int $revision,array $row,array &$findings): void
    {
        $q=$this->pdo->prepare('SELECT operation_id,expected_parent_revision,expected_parent_known,operation_fingerprint,'
            .'model_fingerprint,index_fingerprint,status,snapshot_id FROM '.self::OPERATIONS
            .' WHERE model_id=:model AND revision=:revision');
        $q->execute(['model'=>$modelId,'revision'=>$revision]);$ops=$q->fetchAll(PDO::FETCH_ASSOC);
        if(count($ops)!==1){$findings[]=$this->finding('STRUCTURAL','OPERATION_JOURNAL_CARDINALITY_INVALID','ERROR',[
            'operation_count'=>count($ops)]);return;}
        $op=$ops[0];$parent=$row['parent_revision']===null?null:(int)$row['parent_revision'];
        if((int)($op['expected_parent_known']??0)===1){
            $expectedParent=$op['expected_parent_revision']===null?null:(int)$op['expected_parent_revision'];
            if($expectedParent!==$parent)$findings[]=$this->finding('STRUCTURAL','OPERATION_PARENT_DIFFERS_FROM_SNAPSHOT','ERROR',[
                'operation_parent'=>$expectedParent,'snapshot_parent'=>$parent]);
            $fp=hash('sha256',$modelId."\0".$revision."\0".$expectedParent."\0"
                .$row['model_fingerprint']."\0".$row['index_fingerprint']."\0".hash('sha256',(string)$row['snapshot_json']));
            if(!hash_equals((string)$op['operation_fingerprint'],$fp))
                $findings[]=$this->finding('STORAGE','OPERATION_FINGERPRINT_INVALID','ERROR',[]);
        }else{
            $findings[]=$this->finding('STRUCTURAL','OPERATION_PARENT_METADATA_UNKNOWN','WARNING',[
                'operation_status'=>$op['status']]);
        }
        if(!hash_equals((string)$op['model_fingerprint'],(string)$row['model_fingerprint'])
            ||!hash_equals((string)$op['index_fingerprint'],(string)$row['index_fingerprint']))
            $findings[]=$this->finding('STORAGE','OPERATION_FINGERPRINT_FIELDS_DIVERGE','ERROR',[]);
        if(!in_array($op['status'],['COMMITTED','RECOVERED_COMMITTED'],true))
            $findings[]=$this->finding('STRUCTURAL','SNAPSHOT_OPERATION_NOT_COMMITTED','ERROR',['status'=>$op['status']]);
        if($op['snapshot_id']!==null&&(string)$op['snapshot_id']!==(string)$row['snapshot_id'])
            $findings[]=$this->finding('STORAGE','OPERATION_SNAPSHOT_REFERENCE_MISMATCH','ERROR',[]);
        $this->verifyRecoveryJournal($modelId,$revision,$op,$findings);
    }

    private function verifyRecoveryJournal(string $modelId,int $revision,array $operation,array &$findings): void
    {
        $q=$this->pdo->prepare('SELECT recovery_event_id,model_id,revision,from_status,to_status,assessment_json '
            .'FROM ithink_knowledge_recovery_events WHERE operation_id=:operation_id ORDER BY recovery_event_id ASC');
        $q->execute(['operation_id'=>$operation['operation_id']]);
        $rows=$q->fetchAll(PDO::FETCH_ASSOC);
        $previous=null;$last=null;
        foreach($rows as $row){
            if((string)$row['model_id']!==$modelId||(int)$row['revision']!==$revision){
                $findings[]=$this->finding('STRUCTURAL','RECOVERY_EVENT_TARGET_MISMATCH','ERROR',[
                    'event_id'=>(int)$row['recovery_event_id']]);
            }
            try{$details=$this->decode((string)$row['assessment_json']);}
            catch(Throwable $e){
                $findings[]=$this->finding('STORAGE','RECOVERY_EVENT_ASSESSMENT_INVALID','ERROR',[
                    'event_id'=>(int)$row['recovery_event_id'],'error'=>$this->safeCode($e)]);
                continue;
            }
            if($previous!==null&&(string)$row['from_status']!==$previous)
                $findings[]=$this->finding('STRUCTURAL','RECOVERY_EVENT_STATUS_CHAIN_BROKEN','ERROR',[
                    'event_id'=>(int)$row['recovery_event_id'],'expected_from'=>$previous,
                    'actual_from'=>$row['from_status']]);
            if(($details['to_status']??null)!==$row['to_status']
                ||($details['from_status']??null)!==$row['from_status']
                ||($details['model_id']??null)!==$modelId
                ||(int)($details['revision']??0)!==$revision)
                $findings[]=$this->finding('STORAGE','RECOVERY_EVENT_ASSESSMENT_FIELDS_DIVERGE','ERROR',[
                    'event_id'=>(int)$row['recovery_event_id']]);
            $previous=(string)$row['to_status'];$last=(string)$row['to_status'];
        }
        if($operation['status']==='RECOVERED_COMMITTED'&&$last!=='RECOVERED_COMMITTED')
            $findings[]=$this->finding('STRUCTURAL','RECOVERED_COMMIT_AUDIT_EVENT_MISSING','ERROR',[]);
        if($last!==null&&$last!==(string)$operation['status'])
            $findings[]=$this->finding('STRUCTURAL','RECOVERY_JOURNAL_FINAL_STATE_DIVERGES','ERROR',[
                'journal_final_status'=>$last,'operation_status'=>$operation['status']]);
    }

    private function lineage(string $modelId,int $targetRevision): array
    {
        $q=$this->pdo->prepare('SELECT revision,parent_revision,snapshot_id FROM '.self::SNAPSHOTS
            .' WHERE model_id=:model ORDER BY revision ASC');$q->execute(['model'=>$modelId]);
        $previous=null;$found=false;$lastId=null;$lastRevision=null;
        foreach($q->fetchAll(PDO::FETCH_ASSOC) as $row){
            $rev=(int)$row['revision'];$parent=$row['parent_revision']===null?null:(int)$row['parent_revision'];
            if($parent!==$previous)return ['valid'=>false,'issue'=>'PARENT_LINK_MISMATCH','revision'=>$rev,
                'expected_parent'=>$previous,'actual_parent'=>$parent];
            if($rev===$targetRevision)$found=true;
            if($rev<1||($lastRevision!==null&&$rev<=$lastRevision))return ['valid'=>false,'issue'=>'REVISION_ORDER_INVALID'];
            $previous=$rev;$lastRevision=$rev;$lastId=(string)$row['snapshot_id'];
        }
        $head=$this->fetchHead($modelId);if($head===null)return ['valid'=>false,'issue'=>'MODEL_HEAD_MISSING'];
        $headRevision=$head['current_revision']===null?null:(int)$head['current_revision'];
        $matches=$headRevision===$lastRevision&&$head['current_snapshot_id']===$lastId;
        return ['valid'=>$found&&$matches,'target_revision_found'=>$found,'head_matches_latest'=>$matches,
            'latest_revision'=>$lastRevision,'latest_snapshot_id'=>$lastId];
    }

    private function fetchSnapshot(string $modelId,int $revision): ?array
    {
        $q=$this->pdo->prepare('SELECT snapshot_id,model_id,revision,parent_revision,snapshot_json,model_json,'
            .'dependency_index_json,snapshot_fingerprint,model_fingerprint,index_fingerprint FROM '.self::SNAPSHOTS
            .' WHERE model_id=:model AND revision=:revision');
        $q->execute(['model'=>$modelId,'revision'=>$revision]);$row=$q->fetch(PDO::FETCH_ASSOC);return $row?:null;
    }
    private function fetchHead(string $modelId): ?array
    {
        $q=$this->pdo->prepare('SELECT current_revision,current_snapshot_id FROM '.self::HEADS.' WHERE model_id=:model');
        $q->execute(['model'=>$modelId]);$row=$q->fetch(PDO::FETCH_ASSOC);return $row?:null;
    }
    private function revisionReport(string $modelId,int $revision,string $snapshotId,array $findings,array $evidence=[]): array
    {
        $summary=$this->summarize($findings);
        $report=['schema'=>'ithink.independent-revision-verification-report','schema_version'=>'1.0.0',
            'verifier_version'=>self::VERSION,'model_id'=>$modelId,'revision'=>$revision,'snapshot_id'=>$snapshotId,
            'status'=>$summary['error_count']>0?'VERIFICATION_ERRORS':($summary['warning_count']>0?'VERIFIED_WITH_WARNINGS':'VERIFIED'),
            'summary'=>$summary,'findings'=>$findings,'evidence'=>$evidence];
        $report['report_fingerprint']=$this->digest($report);return $report;
    }
    private function finding(string $category,string $code,string $severity,array $evidence): array
    {return ['category'=>$category,'code'=>$code,'severity'=>$severity,'evidence'=>$evidence];}
    private function summarize(array $findings): array
    {
        $s=['error_count'=>0,'warning_count'=>0,'info_count'=>0,'storage_count'=>0,'structural_count'=>0,'logical_count'=>0];
        foreach($findings as $f){$sev=strtolower((string)($f['severity']??'info'));$cat=strtolower((string)($f['category']??''));
            if($sev==='error')$s['error_count']++;elseif($sev==='warning')$s['warning_count']++;else$s['info_count']++;
            $key=$cat.'_count';if(array_key_exists($key,$s))$s[$key]++;}
        return $s;
    }
    private function boundedDifference(array $left,array $right,int $limit=20): array
    {
        $set=[];foreach($right as $v)$set[$this->encode($v)]=true;$out=[];
        foreach($left as $v){if(!isset($set[$this->encode($v)]))$out[]=$v;if(count($out)>=$limit)break;}return $out;
    }
    private function compareEdge(array $a,array $b): int
    {return [$a['premise_id'],$a['conclusion_id'],$a['rule_id']]<=>[$b['premise_id'],$b['conclusion_id'],$b['rule_id']];}
    private function canonicalize(array $value): array
    {
        if(array_is_list($value))return array_map(fn(mixed $v):mixed=>is_array($v)?$this->canonicalize($v):$v,$value);
        ksort($value,SORT_STRING);foreach($value as $k=>$v)if(is_array($v))$value[$k]=$this->canonicalize($v);return $value;
    }
    private function digest(array $value): string{return hash('sha256',$this->encode($this->canonicalize($value)));}
    private function encode(array $value): string
    {return json_encode($value,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);}
    private function decode(string $json): array
    {$v=json_decode($json,true,512,JSON_THROW_ON_ERROR);if(!is_array($v))throw new \RuntimeException('JSON_ROOT_NOT_ARRAY');return $v;}
    private function safeCode(Throwable $e): string
    {return preg_match('/^[A-Z0-9_]+$/',$e->getMessage())?$e->getMessage():'UNEXPECTED_VERIFIER_ERROR';}
    private function failure(string $status,string $code): array
    {return ['status'=>$status,'error_code'=>$code,'read_only'=>true];}
}
