<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use Throwable;

/**
 * AL-186.61 — full-history portable archive builder and offline verifier.
 *
 * Every revision is represented by a complete AL-186.60 package. The archive
 * verifies each package independently, then verifies complete revision
 * coverage, parent continuity, package ordering and a deterministic chain.
 */
final class FullHistoryPortableKnowledgeArchive
{
    public const VERSION='AL-186.61-PHP-0.1.0';
    public const SCHEMA='ithink.full-history-portable-knowledge-archive';

    public function __construct(private PortableKnowledgeVerificationPackage $packageVerifier)
    {
    }

    /** @param array{model_id:string,revision_packages:array} $source */
    public function create(array $source): array
    {
        if(!is_string($source['model_id']??null)||trim($source['model_id'])==='')
            return $this->failure('MODEL_ID_INVALID');
        if(!is_array($source['revision_packages']??null)||$source['revision_packages']===[])
            return $this->failure('REVISION_PACKAGES_EMPTY');

        $packages=array_values($source['revision_packages']);
        $manifest=[];$chain=[];$previousChain=null;
        foreach($packages as $position=>$package){
            if(!is_array($package))return $this->failure('REVISION_PACKAGE_INVALID',['position'=>$position]);
            $subject=$package['subject']??[];
            if(!is_array($subject)||(string)($subject['model_id']??'')!==$source['model_id'])
                return $this->failure('REVISION_PACKAGE_MODEL_MISMATCH',['position'=>$position]);
            $revision=(int)($subject['revision']??0);
            if($revision<1)return $this->failure('REVISION_PACKAGE_REVISION_INVALID',['position'=>$position]);
            $manifest[]=['position'=>$position,'revision'=>$revision,
                'package_fingerprint'=>(string)($package['package_fingerprint']??'')];
            $link=$this->chainLink($previousChain,$revision,$package);
            $chain[]=['position'=>$position,'revision'=>$revision,'previous_chain_fingerprint'=>$previousChain,
                'package_fingerprint'=>(string)($package['package_fingerprint']??''),
                'chain_fingerprint'=>$link];
            $previousChain=$link;
        }
        $archive=[
            'schema'=>self::SCHEMA,'schema_version'=>'1.0.0','archive_format'=>'JSON',
            'producer'=>['component'=>self::VERSION,'package_contract'=>'AL-186.60'],
            'subject'=>['model_id'=>$source['model_id']],
            'revision_count'=>count($packages),
            'revision_packages'=>$packages,
            'manifest'=>$manifest,
            'revision_chain'=>$chain,
            'assurance'=>[
                'hash_algorithm'=>'SHA-256','hashes_authenticate_origin'=>false,
                'all_revision_payloads_included'=>true,
                'historical_source_database_transaction_attested'=>false,
                'archive_is_restore_authorization'=>false
            ]
        ];
        $archive['archive_fingerprint']=$this->digest($archive);
        $verification=$this->verify($archive);
        return ['status'=>'ARCHIVE_CREATED','archive'=>$archive,'verification'=>$verification];
    }

    public function encode(array $archive): array
    {
        try{return ['status'=>'ENCODED','json'=>$this->json($archive)];}
        catch(Throwable $e){return $this->failure('ARCHIVE_ENCODING_FAILED',['code'=>$this->safeCode($e)]);}
    }

    public function decode(string $json): array
    {
        try{
            $value=json_decode($json,true,512,JSON_THROW_ON_ERROR);
            if(!is_array($value))return $this->failure('ARCHIVE_ROOT_INVALID');
            return ['status'=>'DECODED','archive'=>$value];
        }catch(Throwable $e){return $this->failure('ARCHIVE_DECODING_FAILED',['code'=>$this->safeCode($e)]);}
    }

    /** Offline verification; malformed untrusted input is reported, not allowed to escape. */
    public function verify(array $archive): array
    {
        try{return $this->verifyInternal($archive);}
        catch(Throwable $e){
            return $this->report($archive,[$this->finding('STRUCTURAL','ARCHIVE_VERIFICATION_EXCEPTION','ERROR',[
                'code'=>$this->safeCode($e)])]);
        }
    }

    private function verifyInternal(array $archive): array
    {
        $findings=[];
        if(($archive['schema']??null)!==self::SCHEMA||($archive['schema_version']??null)!=='1.0.0')
            $findings[]=$this->finding('STRUCTURAL','ARCHIVE_SCHEMA_UNSUPPORTED','ERROR');
        $modelId=(string)($archive['subject']['model_id']??'');
        $packages=$archive['revision_packages']??null;
        $manifest=$archive['manifest']??null;
        $chain=$archive['revision_chain']??null;
        if($modelId===''||!is_array($packages)||!array_is_list($packages)||$packages===[])
            return $this->report($archive,[$this->finding('STRUCTURAL','ARCHIVE_SUBJECT_OR_PACKAGES_INVALID','ERROR')]);
        if(!is_array($manifest)||!array_is_list($manifest))
            $findings[]=$this->finding('STRUCTURAL','ARCHIVE_MANIFEST_INVALID','ERROR');
        if(!is_array($chain)||!array_is_list($chain))
            $findings[]=$this->finding('STRUCTURAL','REVISION_CHAIN_INVALID','ERROR');
        if((int)($archive['revision_count']??-1)!==count($packages))
            $findings[]=$this->finding('STRUCTURAL','REVISION_COUNT_MISMATCH','ERROR');

        $manifestExpected=[];$chainExpected=[];$previousChain=null;
        $packageByRevision=[];$revisionReports=[];$lineageReference=null;$headReference=null;
        $previousRevision=null;$lineageEntriesReference=null;
        foreach($packages as $position=>$package){
            if(!is_array($package)){
                $findings[]=$this->finding('STRUCTURAL','REVISION_PACKAGE_INVALID','ERROR',['position'=>$position]);
                continue;
            }
            $subject=$package['subject']??[];
            $revision=(int)($subject['revision']??0);
            if((string)($subject['model_id']??'')!==$modelId||$revision<1){
                $findings[]=$this->finding('STRUCTURAL','REVISION_PACKAGE_IDENTITY_INVALID','ERROR',['position'=>$position]);
                continue;
            }
            if(isset($packageByRevision[$revision]))
                $findings[]=$this->finding('STRUCTURAL','DUPLICATE_REVISION_PACKAGE','ERROR',['revision'=>$revision]);
            $packageByRevision[$revision]=$package;
            $priorRevision=$previousRevision;
            if($priorRevision!==null&&$revision<=$priorRevision)
                $findings[]=$this->finding('STRUCTURAL','REVISION_PACKAGE_ORDER_INVALID','ERROR',['revision'=>$revision]);
            $previousRevision=$revision;

            $manifestExpected[]=['position'=>$position,'revision'=>$revision,
                'package_fingerprint'=>(string)($package['package_fingerprint']??'')];
            $link=$this->chainLink($previousChain,$revision,$package);
            $chainExpected[]=['position'=>$position,'revision'=>$revision,'previous_chain_fingerprint'=>$previousChain,
                'package_fingerprint'=>(string)($package['package_fingerprint']??''),
                'chain_fingerprint'=>$link];
            $previousChain=$link;

            try{$packageReport=$this->packageVerifier->verify($package);}
            catch(Throwable $e){
                $packageReport=['status'=>'VERIFICATION_ERRORS','summary'=>null,'exception_code'=>$this->safeCode($e)];
            }
            $revisionReports[]=['revision'=>$revision,'status'=>$packageReport['status']??'UNKNOWN',
                'summary'=>$packageReport['summary']??null];
            if(($packageReport['status']??'VERIFICATION_ERRORS')==='VERIFICATION_ERRORS')
                $findings[]=$this->finding('REVISION','REVISION_PACKAGE_VERIFICATION_FAILED','ERROR',[
                    'revision'=>$revision,'report'=>$packageReport]);
            elseif(($packageReport['status']??null)==='VERIFIED_WITH_WARNINGS')
                $findings[]=$this->finding('REVISION','REVISION_PACKAGE_HAS_WARNINGS','WARNING',[
                    'revision'=>$revision,'report'=>$packageReport]);

            $artifacts=$package['artifacts']??[];
            $record=$artifacts['snapshot_record']??[];
            if(!is_array($record)){
                $findings[]=$this->finding('STRUCTURAL','REVISION_SNAPSHOT_RECORD_INVALID','ERROR',['revision'=>$revision]);
                continue;
            }
            $recordRevision=(int)($record['revision']??0);
            if($recordRevision!==$revision||(string)($record['model_id']??'')!==$modelId)
                $findings[]=$this->finding('STRUCTURAL','REVISION_SNAPSHOT_RECORD_IDENTITY_MISMATCH','ERROR',['revision'=>$revision]);
            $parent=($record['parent_revision']??null)===null?null:(int)$record['parent_revision'];
            if($position===0&&$parent!==null)
                $findings[]=$this->finding('STRUCTURAL','FIRST_REVISION_HAS_PARENT','ERROR',['revision'=>$revision,'parent_revision'=>$parent]);
            if($position>0&&$parent!==$priorRevision)
                $findings[]=$this->finding('STRUCTURAL','REVISION_PARENT_LINK_MISMATCH','ERROR',[
                    'revision'=>$revision,'expected_parent'=>$priorRevision,'actual_parent'=>$parent]);

            $lineage=$artifacts['revision_lineage']??null;
            $head=$artifacts['model_head']??null;
            if(!is_array($lineage)||!is_array($head))
                $findings[]=$this->finding('STRUCTURAL','REVISION_LINEAGE_OR_HEAD_MISSING','ERROR',['revision'=>$revision]);
            else{
                $lineageDigest=$this->digest($lineage);$headDigest=$this->digest($head);
                if($lineageReference===null){$lineageReference=$lineageDigest;$lineageEntriesReference=$lineage;}
                elseif(!hash_equals($lineageReference,$lineageDigest))
                    $findings[]=$this->finding('STRUCTURAL','REVISION_LINEAGE_DIFFERS_BETWEEN_PACKAGES','ERROR',['revision'=>$revision]);
                if($headReference===null)$headReference=$headDigest;
                elseif(!hash_equals($headReference,$headDigest))
                    $findings[]=$this->finding('STRUCTURAL','MODEL_HEAD_DIFFERS_BETWEEN_PACKAGES','ERROR',['revision'=>$revision]);
                $lineageEntry=null;
                foreach($lineage as $entry)if(is_array($entry)&&(int)($entry['revision']??0)===$revision){$lineageEntry=$entry;break;}
                if($lineageEntry===null||(string)($lineageEntry['snapshot_id']??'')!==(string)($record['snapshot_id']??'')
                    ||(($lineageEntry['parent_revision']??null)===null?null:(int)$lineageEntry['parent_revision'])!==$parent)
                    $findings[]=$this->finding('STRUCTURAL','REVISION_NOT_MATCHED_TO_LINEAGE_METADATA','ERROR',['revision'=>$revision]);
            }
        }

        if(is_array($manifest)&&$this->json($manifest)!==$this->json($manifestExpected))
            $findings[]=$this->finding('INTEGRITY','ARCHIVE_MANIFEST_DIFFERS_FROM_PACKAGES','ERROR');
        if(is_array($chain)&&$this->json($chain)!==$this->json($chainExpected))
            $findings[]=$this->finding('INTEGRITY','REVISION_CHAIN_FINGERPRINT_MISMATCH','ERROR');
        if(count($packageByRevision)!==count($packages))
            $findings[]=$this->finding('STRUCTURAL','REVISION_PACKAGE_COVERAGE_INVALID','ERROR');

        if($lineageReference!==null){
            $lineage=$lineageEntriesReference??[];
            if(count($lineage)!==count($packages))
                $findings[]=$this->finding('STRUCTURAL','FULL_HISTORY_REVISION_COVERAGE_INCOMPLETE','ERROR',[
                    'lineage_count'=>count($lineage),'package_count'=>count($packages)]);
            foreach($lineage as $i=>$entry){
                if(!is_array($entry)){$findings[]=$this->finding('STRUCTURAL','LINEAGE_ENTRY_INVALID','ERROR',['position'=>$i]);continue;}
                $revision=(int)($entry['revision']??0);
                if(!isset($packageByRevision[$revision]))
                    $findings[]=$this->finding('STRUCTURAL','HISTORICAL_REVISION_PAYLOAD_MISSING','ERROR',['revision'=>$revision]);
                else{
                    $record=$packageByRevision[$revision]['artifacts']['snapshot_record']??[];
                    if((string)($entry['snapshot_id']??'')!==(string)($record['snapshot_id']??'')
                        ||!hash_equals((string)($entry['snapshot_fingerprint']??''),(string)($record['snapshot_fingerprint']??'')))
                        $findings[]=$this->finding('INTEGRITY','HISTORICAL_REVISION_METADATA_MISMATCH','ERROR',['revision'=>$revision]);
                }
            }
        }

        $unsigned=$archive;unset($unsigned['archive_fingerprint']);
        $actual=$this->digest($unsigned);$expected=$archive['archive_fingerprint']??null;
        if(!is_string($expected)||!preg_match('/^[a-f0-9]{64}$/',$expected)||!hash_equals($expected,$actual))
            $findings[]=$this->finding('INTEGRITY','ARCHIVE_FINGERPRINT_MISMATCH','ERROR',[
                'expected'=>$expected,'actual'=>$actual]);

        return $this->report($archive,$findings,['revision_reports'=>$revisionReports,
            'verified_revision_count'=>count($revisionReports),'archive_chain_root'=>$previousChain,
            'all_revision_payloads_checked'=>count($revisionReports)===count($packages)]);
    }

    private function chainLink(?string $previous,int $revision,array $package): string
    {
        return $this->digest(['previous_chain_fingerprint'=>$previous,'revision'=>$revision,
            'package_fingerprint'=>$package['package_fingerprint']??null]);
    }

    private function report(array $archive,array $findings,array $evidence=[]): array
    {
        $errors=0;$warnings=0;
        foreach($findings as $finding){
            if(($finding['severity']??null)==='ERROR')$errors++;
            elseif(($finding['severity']??null)==='WARNING')$warnings++;
        }
        return ['schema'=>'ithink.full-history-archive-verification-report','schema_version'=>'1.0.0',
            'verifier_version'=>self::VERSION,'status'=>$errors>0?'VERIFICATION_ERRORS':($warnings>0?'VERIFIED_WITH_WARNINGS':'VERIFIED'),
            'model_id'=>$archive['subject']['model_id']??null,'revision_count'=>$archive['revision_count']??null,
            'archive_fingerprint'=>$archive['archive_fingerprint']??null,
            'summary'=>['error_count'=>$errors,'warning_count'=>$warnings,'finding_count'=>count($findings)],
            'findings'=>$findings,'evidence'=>$evidence,
            'producer_authenticated'=>false,'external_trust_anchor_present'=>false];
    }

    private function finding(string $category,string $code,string $severity,array $evidence=[]): array
    {return ['category'=>$category,'code'=>$code,'severity'=>$severity,'evidence'=>$evidence];}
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
    private function safeCode(Throwable $e): string
    {return preg_match('/^[A-Z0-9_]+$/',$e->getMessage())?$e->getMessage():'UNEXPECTED_ARCHIVE_ERROR';}
    private function failure(string $status,array $details=[]): array
    {return ['status'=>$status,'details'=>$details,'producer_authenticated'=>false];}
}
