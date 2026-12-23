<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use PDO;
use Throwable;

/**
 * AL-186.61 — exports every revision from one consistent, read-only MySQL view.
 * The exporter never modifies source rows and never restores/imports an archive.
 */
final class FullHistoryPortableKnowledgeArchiveExporter
{
    private const SNAPSHOTS='ithink_knowledge_snapshots';
    private const EDGES='ithink_knowledge_dependency_edges';
    private const EVENTS='ithink_knowledge_snapshot_events';
    private const HEADS='ithink_knowledge_model_heads';
    private const OPERATIONS='ithink_knowledge_snapshot_operations';
    private const RECOVERY_EVENTS='ithink_knowledge_recovery_events';

    public function __construct(
        private PDO $pdo,
        private PortableKnowledgeVerificationPackage $packageBuilder,
        private FullHistoryPortableKnowledgeArchive $archiveBuilder
    ){
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
    }

    public function export(string $modelId): array
    {
        if(trim($modelId)==='')return ['status'=>'INVALID_INPUT','code'=>'MODEL_ID_EMPTY'];
        if($this->pdo->inTransaction())return ['status'=>'INVALID_CONNECTION_STATE','code'=>'EXPORT_REQUIRES_OWN_TRANSACTION'];
        try{
            $this->pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ, READ ONLY');
            $this->pdo->beginTransaction();

            $q=$this->pdo->prepare('SELECT snapshot_id,model_id,revision,parent_revision,snapshot_json,model_json,'
                .'dependency_index_json,snapshot_fingerprint,model_fingerprint,index_fingerprint,created_at '
                .'FROM '.self::SNAPSHOTS.' WHERE model_id=:model ORDER BY revision ASC');
            $q->execute(['model'=>$modelId]);$snapshots=$q->fetchAll(PDO::FETCH_ASSOC);
            if($snapshots===[])throw new \RuntimeException('MODEL_SNAPSHOTS_NOT_FOUND');

            $q=$this->pdo->prepare('SELECT current_revision,current_snapshot_id,updated_at FROM '.self::HEADS.' WHERE model_id=:model');
            $q->execute(['model'=>$modelId]);$head=$q->fetch(PDO::FETCH_ASSOC);
            if(!$head)throw new \RuntimeException('MODEL_HEAD_NOT_FOUND');
            $lineage=[];
            foreach($snapshots as $snapshot)$lineage[]=[
                'revision'=>(int)$snapshot['revision'],
                'parent_revision'=>$snapshot['parent_revision']===null?null:(int)$snapshot['parent_revision'],
                'snapshot_id'=>$snapshot['snapshot_id'],
                'snapshot_fingerprint'=>$snapshot['snapshot_fingerprint']
            ];

            $edgeQuery=$this->pdo->prepare('SELECT premise_id,conclusion_id,rule_id FROM '.self::EDGES
                .' WHERE snapshot_id=:snapshot ORDER BY premise_id,conclusion_id,rule_id');
            $eventQuery=$this->pdo->prepare('SELECT event_ordinal,event_json FROM '.self::EVENTS
                .' WHERE snapshot_id=:snapshot ORDER BY event_ordinal');
            $operationQuery=$this->pdo->prepare('SELECT operation_id,model_id,revision,expected_parent_revision,expected_parent_known,'
                .'operation_fingerprint,model_fingerprint,index_fingerprint,status,snapshot_id,failure_code,created_at,completed_at '
                .'FROM '.self::OPERATIONS.' WHERE model_id=:model AND revision=:revision');
            $recoveryQuery=$this->pdo->prepare('SELECT recovery_event_id,operation_id,model_id,revision,from_status,to_status,assessment_json,created_at '
                .'FROM '.self::RECOVERY_EVENTS.' WHERE operation_id=:operation ORDER BY recovery_event_id');

            $packages=[];
            foreach($snapshots as $snapshot){
                $revision=(int)$snapshot['revision'];
                $edgeQuery->execute(['snapshot'=>$snapshot['snapshot_id']]);$edges=$edgeQuery->fetchAll(PDO::FETCH_ASSOC);
                $eventQuery->execute(['snapshot'=>$snapshot['snapshot_id']]);$events=$eventQuery->fetchAll(PDO::FETCH_ASSOC);
                $operationQuery->execute(['model'=>$modelId,'revision'=>$revision]);$operation=$operationQuery->fetch(PDO::FETCH_ASSOC);
                if(!$operation)throw new \RuntimeException('REVISION_OPERATION_MISSING_'.$revision);
                $recoveryQuery->execute(['operation'=>$operation['operation_id']]);$recovery=$recoveryQuery->fetchAll(PDO::FETCH_ASSOC);

                $created=$this->packageBuilder->create([
                    'model_id'=>$modelId,'revision'=>$revision,'snapshot_record'=>$snapshot,
                    'dependency_edges'=>$edges,'snapshot_event_rows'=>$events,
                    'operation_record'=>$operation,'recovery_events'=>$recovery,
                    'revision_lineage'=>$lineage,'model_head'=>[
                        'model_id'=>$modelId,'current_revision'=>$head['current_revision']===null?null:(int)$head['current_revision'],
                        'current_snapshot_id'=>$head['current_snapshot_id']
                    ]
                ]);
                if(($created['status']??null)!=='PACKAGE_CREATED')
                    throw new \RuntimeException('REVISION_PACKAGE_BUILD_FAILED_'.$revision);
                $packages[]=$created['package'];
            }
            $created=$this->archiveBuilder->create(['model_id'=>$modelId,'revision_packages'=>$packages]);
            if(($created['status']??null)!=='ARCHIVE_CREATED')
                throw new \RuntimeException('ARCHIVE_BUILD_FAILED');
            $this->pdo->commit();
            $verificationStatus=$created['verification']['status']??'VERIFICATION_ERRORS';
            $exportStatus=$verificationStatus==='VERIFICATION_ERRORS'?'EXPORTED_WITH_VERIFICATION_ERRORS':
                ($verificationStatus==='VERIFIED_WITH_WARNINGS'?'EXPORTED_WITH_WARNINGS':'EXPORTED');
            return ['status'=>$exportStatus,'archive'=>$created['archive'],'verification'=>$created['verification'],
                'source_read_only'=>true,'source_transaction'=>'REPEATABLE_READ_READ_ONLY',
                'revision_count'=>count($packages)];
        }catch(Throwable $e){
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            $code=preg_match('/^[A-Z0-9_]+$/',$e->getMessage())?$e->getMessage():'EXPORT_FAILED';
            return ['status'=>'EXPORT_FAILED','code'=>$code,'source_read_only'=>true];
        }
    }
}
