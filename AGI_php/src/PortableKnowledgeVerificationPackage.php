<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use JsonException;
use Throwable;

/**
 * AL-186.60 — portable, self-contained verification package.
 *
 * The builder accepts records exported by a trusted read-only adapter.
 * Verification is offline and does not require PDO, SQL or prior repository state.
 * Package hashes detect accidental/partial changes; they do not authenticate origin.
 */
final class PortableKnowledgeVerificationPackage
{
    public const VERSION='AL-186.60-PHP-0.1.0';
    public const SCHEMA='ithink.portable-knowledge-verification-package';
    private const ARTIFACTS=[
        'snapshot_record','dependency_edges','snapshot_event_rows',
        'operation_record','recovery_events','revision_lineage','model_head'
    ];

    /**
     * Input contains the exact raw JSON strings read from AL-186.57/58 tables.
     * No re-encoding of those source strings occurs before their raw hashes are checked.
     */
    public function create(array $source): array
    {
        $required=['model_id','revision','snapshot_record','dependency_edges','snapshot_event_rows',
            'operation_record','recovery_events','revision_lineage','model_head'];
        foreach($required as $key){
            if(!array_key_exists($key,$source))return $this->failure('SOURCE_FIELD_MISSING',['field'=>$key]);
        }
        if(!is_string($source['model_id'])||trim($source['model_id'])===''||!is_int($source['revision'])||$source['revision']<1)
            return $this->failure('SOURCE_IDENTITY_INVALID');
        foreach(['dependency_edges','snapshot_event_rows','recovery_events','revision_lineage'] as $key)
            if(!is_array($source[$key]))return $this->failure('SOURCE_COLLECTION_INVALID',['field'=>$key]);
        foreach(['snapshot_record','operation_record','model_head'] as $key)
            if(!is_array($source[$key]))return $this->failure('SOURCE_RECORD_INVALID',['field'=>$key]);

        $artifacts=[];
        foreach(self::ARTIFACTS as $name)$artifacts[$name]=$source[$name];
        $manifest=[];
        foreach(self::ARTIFACTS as $name)$manifest[]=[
            'artifact'=>$name,'encoding'=>'canonical-json','sha256'=>$this->digest($artifacts[$name])
        ];
        $package=[
            'schema'=>self::SCHEMA,'schema_version'=>'1.0.0','package_format'=>'JSON',
            'producer'=>['component'=>self::VERSION,'claimed_source'=>'AL-186.57/58 SQL snapshot'],
            'subject'=>['model_id'=>$source['model_id'],'revision'=>$source['revision']],
            'artifacts'=>$artifacts,'manifest'=>$manifest,
            'assurance'=>[
                'hash_algorithm'=>'SHA-256','hashes_authenticate_origin'=>false,
                'lineage_scope'=>'revision metadata only; historical payloads are not embedded',
                'source_database_transaction'=> 'not attestable by this package alone'
            ]
        ];
        $package['package_fingerprint']=$this->digest($package);
        $verification=$this->verify($package);
        $package['creation_verification']=$verification;
        return ['status'=>'PACKAGE_CREATED','package'=>$package,'verification'=>$verification];
    }

    /** Serialize package as portable JSON without changing artifact payload strings. */
    public function encode(array $package): array
    {
        try{return ['status'=>'ENCODED','json'=>$this->json($package)];}
        catch(Throwable $e){return $this->failure('PACKAGE_ENCODING_FAILED',['code'=>$this->safeCode($e)]);}
    }

    /** Decode an offline package. Input is untrusted data. */
    public function decode(string $json): array
    {
        try{
            $value=json_decode($json,true,512,JSON_THROW_ON_ERROR);
            if(!is_array($value))return $this->failure('PACKAGE_ROOT_INVALID');
            return ['status'=>'DECODED','package'=>$value];
        }catch(Throwable $e){return $this->failure('PACKAGE_DECODING_FAILED',['code'=>$this->safeCode($e)]);}
    }

    /**
     * Offline integrity and semantic verification.
     * No network, database connection, filesystem access or external trust store.
     */
    public function verify(array $package): array
    {
        $findings=[];
        if(($package['schema']??null)!==self::SCHEMA||($package['schema_version']??null)!=='1.0.0')
            $findings[]=$this->finding('STRUCTURAL','PACKAGE_SCHEMA_UNSUPPORTED','ERROR');
        $artifacts=$package['artifacts']??null;
        if(!is_array($artifacts))return $this->report($package,[$this->finding('STRUCTURAL','ARTIFACT_MAP_MISSING','ERROR')]);
        foreach(self::ARTIFACTS as $name)if(!array_key_exists($name,$artifacts))
            $findings[]=$this->finding('STRUCTURAL','ARTIFACT_MISSING','ERROR',['artifact'=>$name]);
        $manifest=$package['manifest']??null;
        if(!is_array($manifest))$findings[]=$this->finding('STRUCTURAL','MANIFEST_MISSING','ERROR');
        else{
            $seen=[];
            foreach($manifest as $entry){
                if(!is_array($entry)||!is_string($entry['artifact']??null)||!is_string($entry['sha256']??null)){
                    $findings[]=$this->finding('STRUCTURAL','MANIFEST_ENTRY_INVALID','ERROR');continue;
                }
                $name=$entry['artifact'];
                if(($entry['encoding']??null)!=='canonical-json')
                    $findings[]=$this->finding('STRUCTURAL','MANIFEST_ENCODING_UNSUPPORTED','ERROR',['artifact'=>$name]);
                if(isset($seen[$name])){$findings[]=$this->finding('STRUCTURAL','MANIFEST_DUPLICATE_ENTRY','ERROR',['artifact'=>$name]);continue;}
                $seen[$name]=true;
                if(!array_key_exists($name,$artifacts)){$findings[]=$this->finding('STRUCTURAL','MANIFEST_ARTIFACT_MISSING','ERROR',['artifact'=>$name]);continue;}
                $actual=$this->digest($artifacts[$name]);
                if(!hash_equals($entry['sha256'],$actual))
                    $findings[]=$this->finding('INTEGRITY','ARTIFACT_DIGEST_MISMATCH','ERROR',[
                        'artifact'=>$name,'expected'=>$entry['sha256'],'actual'=>$actual]);
            }
            foreach(self::ARTIFACTS as $name)if(!isset($seen[$name]))
                $findings[]=$this->finding('STRUCTURAL','MANIFEST_ENTRY_ABSENT','ERROR',['artifact'=>$name]);
        }
        $fingerprint=$package['package_fingerprint']??null;
        $unsigned=$package;unset($unsigned['package_fingerprint'],$unsigned['creation_verification']);
        $actualPackageDigest=$this->digest($unsigned);
        if(!is_string($fingerprint)||!preg_match('/^[a-f0-9]{64}$/',$fingerprint)
            ||!hash_equals($fingerprint,$actualPackageDigest))
            $findings[]=$this->finding('INTEGRITY','PACKAGE_FINGERPRINT_MISMATCH','ERROR',[
                'expected'=>$fingerprint,'actual'=>$actualPackageDigest]);

        $subject=$package['subject']??[];
        $record=$artifacts['snapshot_record']??[];
        if(!is_array($record)){
            $findings[]=$this->finding('STRUCTURAL','SNAPSHOT_RECORD_INVALID','ERROR');
            return $this->report($package,$findings);
        }
        foreach(['dependency_edges','snapshot_event_rows','recovery_events','revision_lineage'] as $collection){
            if(!is_array($artifacts[$collection]??null)){
                $findings[]=$this->finding('STRUCTURAL','ARTIFACT_COLLECTION_INVALID','ERROR',['artifact'=>$collection]);
                return $this->report($package,$findings);
            }
        }
        foreach(['operation_record','model_head'] as $recordName){
            if(!is_array($artifacts[$recordName]??null)){
                $findings[]=$this->finding('STRUCTURAL','ARTIFACT_RECORD_INVALID','ERROR',['artifact'=>$recordName]);
                return $this->report($package,$findings);
            }
        }
        $modelId=(string)($subject['model_id']??'');$revision=(int)($subject['revision']??0);
        if($modelId===''||$revision<1||(string)($record['model_id']??'')!==$modelId
            ||(int)($record['revision']??0)!==$revision
            ||(string)($record['snapshot_id']??'')!==$modelId.':'.$revision)
            $findings[]=$this->finding('STRUCTURAL','PACKAGE_SUBJECT_SNAPSHOT_IDENTITY_MISMATCH','ERROR');
        try{
            $snapshot=$this->decodeArtifact($record['snapshot_json']??null,'snapshot_json');
            $model=$this->decodeArtifact($record['model_json']??null,'model_json');
            $index=$this->decodeArtifact($record['dependency_index_json']??null,'dependency_index_json');
        }catch(Throwable $e){
            $findings[]=$this->finding('INTEGRITY','SOURCE_JSON_INVALID','ERROR',['code'=>$this->safeCode($e)]);
            return $this->report($package,$findings);
        }
        $rawSnapshot=(string)$record['snapshot_json'];
        $snapshotHash=hash('sha256',$rawSnapshot);
        if(!hash_equals((string)($record['snapshot_fingerprint']??''),$snapshotHash))
            $findings[]=$this->finding('INTEGRITY','RAW_SNAPSHOT_FINGERPRINT_MISMATCH','ERROR');
        if(($snapshot['status']??null)!=='RECONCILED'||(int)($snapshot['revision']??0)!==$revision
            ||!is_array($snapshot['statuses']??null)||!is_array($snapshot['active_fact_ids']??null))
            $findings[]=$this->finding('STRUCTURAL','KNOWLEDGE_SNAPSHOT_CONTRACT_INVALID','ERROR');

        $rebuilt=$this->rebuildIndex($model,$revision);
        if(!($rebuilt['valid']??false))
            $findings[]=$this->finding('LOGICAL','MODEL_INDEX_REBUILD_FAILED','ERROR',['issues'=>$rebuilt['issues']]);
        else{
            if(!$this->same($index['index']??null,$rebuilt['index']))
                $findings[]=$this->finding('LOGICAL','INDEX_DIFFERS_FROM_OFFLINE_REBUILD','ERROR');
            if(!hash_equals($rebuilt['model_fingerprint'],(string)($index['model_fingerprint']??''))||
                !hash_equals($rebuilt['index_fingerprint'],(string)($index['index_fingerprint']??'')))
                $findings[]=$this->finding('INTEGRITY','INDEX_INTERNAL_FINGERPRINT_MISMATCH','ERROR');
            if(!hash_equals((string)($record['model_fingerprint']??''),$rebuilt['model_fingerprint'])
                ||!hash_equals((string)($record['index_fingerprint']??''),$rebuilt['index_fingerprint']))
                $findings[]=$this->finding('INTEGRITY','DATABASE_FINGERPRINT_FIELDS_MISMATCH','ERROR');
            $this->checkEdges($artifacts['dependency_edges']??[],$rebuilt['index'],$findings);
        }
        $this->checkEvents($artifacts['snapshot_event_rows']??[],$snapshot,$findings);
        $this->checkOperation($artifacts['operation_record']??[],$record,$modelId,$revision,$findings);
        $this->checkRecoveryEvents($artifacts['recovery_events']??[],$artifacts['operation_record']??[],$modelId,$revision,$findings);
        $this->checkLineage($artifacts['revision_lineage']??[],$artifacts['model_head']??[],$record,$modelId,$revision,$findings);
        return $this->report($package,$findings,[
            'snapshot_sha256'=>$snapshotHash,
            'model_fingerprint'=>$rebuilt['model_fingerprint']??null,
            'index_fingerprint'=>$rebuilt['index_fingerprint']??null,
            'historical_payloads_included'=>false
        ]);
    }

    private function rebuildIndex(array $model,int $revision): array
    {
        foreach(['known_proposition_ids','rules','contradiction_pairs'] as $field)
            if(!is_array($model[$field]??null))return ['valid'=>false,'issues'=>[['code'=>'MODEL_FIELD_INVALID','field'=>$field]]];
        $issues=[];$props=[];
        foreach($model['known_proposition_ids'] as $i=>$id){
            if(!is_string($id)||trim($id)==='')$issues[]=['code'=>'PROPOSITION_ID_INVALID','index'=>$i];
            else $props[$id]=true;
        }
        $rules=[];$seen=[];
        foreach($model['rules'] as $i=>$rule){
            if(!is_array($rule)||!is_string($rule['rule_id']??null)||trim($rule['rule_id'])===''
                ||!is_string($rule['conclusion_id']??null)||trim($rule['conclusion_id'])===''
                ||!is_array($rule['premises']??null)){$issues[]=['code'=>'RULE_INVALID','index'=>$i];continue;}
            $rid=$rule['rule_id'];
            if(isset($seen[$rid])){$issues[]=['code'=>'RULE_ID_DUPLICATE','rule_id'=>$rid];continue;}
            $seen[$rid]=true;$premises=[];
            foreach($rule['premises'] as $j=>$p){
                if(!is_string($p)||trim($p)===''){$issues[]=['code'=>'PREMISE_INVALID','rule_id'=>$rid,'index'=>$j];continue;}
                $premises[$p]=true;$props[$p]=true;
            }
            $props[$rule['conclusion_id']]=true;$ids=array_keys($premises);sort($ids,SORT_STRING);
            $rules[]=['rule_id'=>$rid,'conclusion_id'=>$rule['conclusion_id'],'premises'=>$ids];
        }
        usort($rules,static fn(array $a,array $b):int=>strcmp($a['rule_id'],$b['rule_id']));
        $pairs=[];
        foreach($model['contradiction_pairs'] as $i=>$pair){
            if(!is_array($pair)||!is_string($pair['left']??null)||!is_string($pair['right']??null)
                ||trim($pair['left'])===''||trim($pair['right'])===''||$pair['left']===$pair['right']){
                $issues[]=['code'=>'CONTRADICTION_PAIR_INVALID','index'=>$i];continue;}
            $sides=[$pair['left'],$pair['right']];sort($sides,SORT_STRING);
            $pairs[implode("\0",$sides)]=['left'=>$sides[0],'right'=>$sides[1]];
            $props[$sides[0]]=true;$props[$sides[1]]=true;
        }
        if($issues!==[])return ['valid'=>false,'issues'=>$issues];
        ksort($props,SORT_STRING);ksort($pairs,SORT_STRING);
        $normalized=['proposition_ids'=>array_keys($props),'rule_ids'=>array_column($rules,'rule_id'),
            'rules'=>$rules,'contradiction_pairs'=>array_values($pairs),'issues'=>[]];
        $forward=[];$reverse=[];$byConclusion=[];
        foreach($rules as $rule){$rid=$rule['rule_id'];$target=$rule['conclusion_id'];$byConclusion[$target][]=$rid;
            foreach($rule['premises'] as $p){$forward[$rid][$p]=true;$reverse[$p][$target][$rid]=true;}}
        $fm=[];foreach($forward as $rid=>$set){$ids=array_keys($set);sort($ids,SORT_STRING);$fm[$rid]=$ids;}ksort($fm,SORT_STRING);
        $rm=[];foreach($reverse as $p=>$targets){$rm[$p]=[];foreach($targets as $target=>$set){$ids=array_keys($set);sort($ids,SORT_STRING);$rm[$p][$target]=$ids;}
            ksort($rm[$p],SORT_STRING);}ksort($rm,SORT_STRING);
        foreach($byConclusion as &$ids)sort($ids,SORT_STRING);unset($ids);ksort($byConclusion,SORT_STRING);
        $payload=['forward_rule_premises'=>$fm,'reverse_premise_dependents'=>$rm,
            'rule_ids_by_conclusion'=>$byConclusion,'proposition_ids'=>$normalized['proposition_ids'],
            'rule_ids'=>$normalized['rule_ids'],'contradiction_pairs'=>$normalized['contradiction_pairs']];
        return ['valid'=>true,'issues'=>[],'model_fingerprint'=>$this->digest($normalized),
            'index_fingerprint'=>$this->digest($payload),'index'=>$payload];
    }

    private function checkEdges(array $rows,array $index,array &$findings): void
    {
        $expected=[];
        foreach($index['reverse_premise_dependents'] as $premise=>$targets)
            foreach($targets as $target=>$ids)foreach($ids as $rid)
                $expected[]=['premise_id'=>$premise,'conclusion_id'=>$target,'rule_id'=>$rid];
        $actual=[];
        foreach($rows as $row){
            if(!is_array($row)){$findings[]=$this->finding('STRUCTURAL','EDGE_ROW_INVALID','ERROR');continue;}
            $actual[]=['premise_id'=>(string)($row['premise_id']??''),'conclusion_id'=>(string)($row['conclusion_id']??''),
                'rule_id'=>(string)($row['rule_id']??'')];
        }
        $sort=static function(array &$items):void{usort($items,static fn($a,$b)=>[$a['premise_id'],$a['conclusion_id'],$a['rule_id']]<=>[$b['premise_id'],$b['conclusion_id'],$b['rule_id']]);};
        $sort($expected);$sort($actual);
        if($expected!==$actual)$findings[]=$this->finding('LOGICAL','EDGE_ROWS_DIFFER_FROM_INDEX','ERROR',[
            'expected_count'=>count($expected),'actual_count'=>count($actual)]);
    }

    private function checkEvents(array $rows,array $snapshot,array &$findings): void
    {
        $expected=is_array($snapshot['events']??null)?array_values($snapshot['events']):[];$actual=[];$ord=[];
        foreach($rows as $row){
            if(!is_array($row)){$findings[]=$this->finding('STRUCTURAL','EVENT_ROW_INVALID','ERROR');continue;}
            $ord[]=(int)($row['event_ordinal']??-1);
            try{$actual[]=$this->decodeArtifact($row['event_json']??null,'event_json');}
            catch(Throwable){$findings[]=$this->finding('INTEGRITY','EVENT_JSON_INVALID','ERROR');}
        }
        if($ord!==($expected===[]?[]:range(0,count($expected)-1)))
            $findings[]=$this->finding('STRUCTURAL','EVENT_ORDINALS_INVALID','ERROR',['actual'=>$ord]);
        if(!$this->same($expected,$actual))
            $findings[]=$this->finding('LOGICAL','EVENT_ROWS_DIFFER_FROM_SNAPSHOT','ERROR',[
                'expected_count'=>count($expected),'actual_count'=>count($actual)]);
    }

    private function checkOperation(array $op,array $record,string $modelId,int $revision,array &$findings): void
    {
        if((string)($op['model_id']??'')!==$modelId||(int)($op['revision']??0)!==$revision)
            $findings[]=$this->finding('STRUCTURAL','OPERATION_IDENTITY_MISMATCH','ERROR');
        if(!in_array($op['status']??null,['COMMITTED','RECOVERED_COMMITTED'],true))
            $findings[]=$this->finding('STRUCTURAL','OPERATION_NOT_COMMITTED','ERROR',['status'=>$op['status']??null]);
        if(!hash_equals((string)($record['model_fingerprint']??''),(string)($op['model_fingerprint']??''))||
            !hash_equals((string)($record['index_fingerprint']??''),(string)($op['index_fingerprint']??'')))
            $findings[]=$this->finding('INTEGRITY','OPERATION_FINGERPRINT_FIELDS_MISMATCH','ERROR');
        if((int)($op['expected_parent_known']??0)===1){
            $parent=$op['expected_parent_revision']===null?null:(int)$op['expected_parent_revision'];
            $snapshotParent=$record['parent_revision']===null?null:(int)$record['parent_revision'];
            if($parent!==$snapshotParent)$findings[]=$this->finding('STRUCTURAL','OPERATION_PARENT_MISMATCH','ERROR');
            $fp=hash('sha256',$modelId."\0".$revision."\0".$parent."\0".$record['model_fingerprint']."\0"
                .$record['index_fingerprint']."\0".hash('sha256',(string)$record['snapshot_json']));
            if(!hash_equals((string)($op['operation_fingerprint']??''),$fp))
                $findings[]=$this->finding('INTEGRITY','OPERATION_FINGERPRINT_INVALID','ERROR');
        }else $findings[]=$this->finding('STRUCTURAL','LEGACY_PARENT_UNKNOWN','WARNING');
        if(($op['snapshot_id']??null)!==null&&(string)$op['snapshot_id']!==(string)$record['snapshot_id'])
            $findings[]=$this->finding('STRUCTURAL','OPERATION_SNAPSHOT_REFERENCE_MISMATCH','ERROR');
    }

    private function checkRecoveryEvents(array $events,array $op,string $modelId,int $revision,array &$findings): void
    {
        $previous=null;$last=null;$lastEventId=null;
        foreach($events as $event){
            if(!is_array($event)){$findings[]=$this->finding('STRUCTURAL','RECOVERY_EVENT_INVALID','ERROR');continue;}
            if((string)($event['model_id']??'')!==$modelId||(int)($event['revision']??0)!==$revision)
                $findings[]=$this->finding('STRUCTURAL','RECOVERY_EVENT_TARGET_MISMATCH','ERROR');
            if($previous!==null&&($event['from_status']??null)!==$previous)
                $findings[]=$this->finding('STRUCTURAL','RECOVERY_STATUS_CHAIN_BROKEN','ERROR');
            try{$details=$this->decodeArtifact($event['assessment_json']??null,'assessment_json');}
            catch(Throwable){$findings[]=$this->finding('INTEGRITY','RECOVERY_ASSESSMENT_INVALID','ERROR');continue;}
            // AL-186.58 persists an envelope: {assessment, from_status, to_status, model_id, revision, ...}.
            if(($details['from_status']??null)!==($event['from_status']??null)
                ||($details['to_status']??null)!==($event['to_status']??null)
                ||($details['model_id']??null)!==$modelId||(int)($details['revision']??0)!==$revision)
                $findings[]=$this->finding('INTEGRITY','RECOVERY_ASSESSMENT_FIELDS_MISMATCH','ERROR');
            if($previous===null&&($event['from_status']??null)!=='STARTED')
                $findings[]=$this->finding('STRUCTURAL','RECOVERY_JOURNAL_INITIAL_STATE_INVALID','ERROR');
            $eventId=(int)($event['recovery_event_id']??0);
            if($eventId<1||($lastEventId!==null&&$eventId<=$lastEventId))
                $findings[]=$this->finding('STRUCTURAL','RECOVERY_EVENT_ORDER_INVALID','ERROR');
            $lastEventId=$eventId;
            $previous=$event['to_status']??null;$last=$previous;
        }
        if(($op['status']??null)==='RECOVERED_COMMITTED'&&$last!=='RECOVERED_COMMITTED')
            $findings[]=$this->finding('STRUCTURAL','RECOVERY_COMMIT_EVENT_MISSING','ERROR');
        if($last!==null&&$last!==($op['status']??null))
            $findings[]=$this->finding('STRUCTURAL','RECOVERY_FINAL_STATE_MISMATCH','ERROR');
    }

    private function checkLineage(array $lineage,array $head,array $record,string $modelId,int $revision,array &$findings): void
    {
        $previous=null;$targetFound=false;$latest=null;$latestId=null;
        foreach($lineage as $entry){
            if(!is_array($entry)){$findings[]=$this->finding('STRUCTURAL','LINEAGE_ENTRY_INVALID','ERROR');continue;}
            $rev=(int)($entry['revision']??0);$parent=($entry['parent_revision']??null)===null?null:(int)$entry['parent_revision'];
            if($parent!==$previous)$findings[]=$this->finding('STRUCTURAL','LINEAGE_PARENT_MISMATCH','ERROR',[
                'revision'=>$rev,'expected_parent'=>$previous,'actual_parent'=>$parent]);
            if($rev<1||($latest!==null&&$rev<=$latest))
                $findings[]=$this->finding('STRUCTURAL','LINEAGE_ORDER_INVALID','ERROR',['revision'=>$rev]);
            if($rev===$revision&&(string)($entry['snapshot_id']??'')===(string)$record['snapshot_id']){
                $targetFound=true;
                if(!hash_equals((string)($entry['snapshot_fingerprint']??''),(string)$record['snapshot_fingerprint']))
                    $findings[]=$this->finding('INTEGRITY','TARGET_LINEAGE_FINGERPRINT_MISMATCH','ERROR');
            }
            $previous=$rev;$latest=$rev;$latestId=(string)($entry['snapshot_id']??'');
        }
        if(!$targetFound)$findings[]=$this->finding('STRUCTURAL','TARGET_NOT_IN_LINEAGE','ERROR');
        if((string)($head['model_id']??'')!==$modelId||(int)($head['current_revision']??0)!==$latest
            ||(string)($head['current_snapshot_id']??'')!==$latestId)
            $findings[]=$this->finding('STRUCTURAL','MODEL_HEAD_DIFFERS_FROM_LINEAGE','ERROR');
    }

    private function report(array $package,array $findings,array $evidence=[]): array
    {
        $errors=0;$warnings=0;
        foreach($findings as $f){if($f['severity']==='ERROR')$errors++;elseif($f['severity']==='WARNING')$warnings++;}
        $status=$errors>0?'VERIFICATION_ERRORS':($warnings>0?'VERIFIED_WITH_WARNINGS':'VERIFIED');
        return ['schema'=>'ithink.portable-package-verification-report','schema_version'=>'1.0.0',
            'verifier_version'=>self::VERSION,'status'=>$status,'subject'=>$package['subject']??null,
            'package_fingerprint'=>$package['package_fingerprint']??null,
            'summary'=>['error_count'=>$errors,'warning_count'=>$warnings,'finding_count'=>count($findings)],
            'findings'=>$findings,'evidence'=>$evidence,
            'producer_authenticated'=>false,'external_trust_anchor_present'=>false];
    }

    private function finding(string $category,string $code,string $severity,array $evidence=[]): array
    {return ['category'=>$category,'code'=>$code,'severity'=>$severity,'evidence'=>$evidence];}
    private function decodeArtifact(mixed $raw,string $field): array
    {
        if(!is_string($raw))throw new \RuntimeException('RAW_JSON_NOT_STRING_'.$field);
        $value=json_decode($raw,true,512,JSON_THROW_ON_ERROR);
        if(!is_array($value))throw new \RuntimeException('JSON_ROOT_INVALID_'.$field);
        return $value;
    }
    private function canonicalize(mixed $value): mixed
    {
        if(!is_array($value))return $value;
        foreach($value as $key=>$item)$value[$key]=$this->canonicalize($item);
        if(!array_is_list($value))ksort($value,SORT_STRING);
        return $value;
    }
    private function json(mixed $value): string
    {return json_encode($this->canonicalize($value),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);}
    private function digest(mixed $value): string{return hash('sha256',$this->json($value));}
    private function same(mixed $a,mixed $b): bool{return $this->json($a)===$this->json($b);}
    private function safeCode(Throwable $e): string
    {return preg_match('/^[A-Z0-9_]+$/',$e->getMessage())?$e->getMessage():'UNEXPECTED_PACKAGE_ERROR';}
    private function failure(string $status,array $details=[]): array
    {return ['status'=>$status,'details'=>$details,'producer_authenticated'=>false];}
}
