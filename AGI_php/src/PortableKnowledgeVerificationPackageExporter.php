<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use PDO;
use Throwable;

/**
 * AL-186.60 — read-only MySQL adapter that assembles source rows in one
 * REPEATABLE READ, READ ONLY transaction before creating the offline package.
 */
final class PortableKnowledgeVerificationPackageExporter
{
    private const SNAPSHOTS='ithink_knowledge_snapshots';
    private const EDGES='ithink_knowledge_dependency_edges';
    private const EVENTS='ithink_knowledge_snapshot_events';
    private const HEADS='ithink_knowledge_model_heads';
    private const OPERATIONS='ithink_knowledge_snapshot_operations';
    private const RECOVERY_EVENTS='ithink_knowledge_recovery_events';

    public function __construct(private PDO $pdo,private PortableKnowledgeVerificationPackage $packageBuilder)
    {
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
    }

    public function export(string $modelId,int $revision): array
    {
        if(trim($modelId)===''||$revision<1)
            return ['status'=>'INVALID_INPUT','code'=>'MODEL_OR_REVISION_INVALID'];
        if($this->pdo->inTransaction())
            return ['status'=>'INVALID_CONNECTION_STATE','code'=>'EXPORT_REQUIRES_OWN_TRANSACTION'];
        try{
            // Applies to the next transaction; all subsequent InnoDB consistent
            // reads observe one repeatable snapshot and cannot write.
            $this->pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ, READ ONLY');
            $this->pdo->beginTransaction();

            $q=$this->pdo->prepare('SELECT snapshot_id,model_id,revision,parent_revision,snapshot_json,model_json,'
                .'dependency_index_json,snapshot_fingerprint,model_fingerprint,index_fingerprint '
                .'FROM '.self::SNAPSHOTS.' WHERE model_id=:model AND revision=:revision');
            $q->execute(['model'=>$modelId,'revision'=>$revision]);
            $snapshot=$q->fetch(PDO::FETCH_ASSOC);
            if(!$snapshot)throw new \RuntimeException('SNAPSHOT_NOT_FOUND');

            $q=$this->pdo->prepare('SELECT premise_id,conclusion_id,rule_id FROM '.self::EDGES
                .' WHERE snapshot_id=:snapshot ORDER BY premise_id,conclusion_id,rule_id');
            $q->execute(['snapshot'=>$snapshot['snapshot_id']]);$edges=$q->fetchAll(PDO::FETCH_ASSOC);

            $q=$this->pdo->prepare('SELECT event_ordinal,event_json FROM '.self::EVENTS
                .' WHERE snapshot_id=:snapshot ORDER BY event_ordinal');
            $q->execute(['snapshot'=>$snapshot['snapshot_id']]);$events=$q->fetchAll(PDO::FETCH_ASSOC);

            $q=$this->pdo->prepare('SELECT operation_id,model_id,revision,expected_parent_revision,expected_parent_known,'
                .'operation_fingerprint,model_fingerprint,index_fingerprint,status,snapshot_id '
                .'FROM '.self::OPERATIONS.' WHERE model_id=:model AND revision=:revision');
            $q->execute(['model'=>$modelId,'revision'=>$revision]);$operation=$q->fetch(PDO::FETCH_ASSOC);
            if(!$operation)throw new \RuntimeException('OPERATION_RECORD_NOT_FOUND');

            $q=$this->pdo->prepare('SELECT recovery_event_id,operation_id,model_id,revision,from_status,to_status,assessment_json '
                .'FROM '.self::RECOVERY_EVENTS.' WHERE operation_id=:operation ORDER BY recovery_event_id');
            $q->execute(['operation'=>$operation['operation_id']]);$recoveryEvents=$q->fetchAll(PDO::FETCH_ASSOC);

            $q=$this->pdo->prepare('SELECT revision,parent_revision,snapshot_id,snapshot_fingerprint '
                .'FROM '.self::SNAPSHOTS.' WHERE model_id=:model ORDER BY revision');
            $q->execute(['model'=>$modelId]);$lineage=$q->fetchAll(PDO::FETCH_ASSOC);

            $q=$this->pdo->prepare('SELECT model_id,current_revision,current_snapshot_id '
                .'FROM '.self::HEADS.' WHERE model_id=:model');
            $q->execute(['model'=>$modelId]);$head=$q->fetch(PDO::FETCH_ASSOC);
            if(!$head)throw new \RuntimeException('MODEL_HEAD_NOT_FOUND');

            $source=[
                'model_id'=>$modelId,'revision'=>$revision,'snapshot_record'=>$snapshot,
                'dependency_edges'=>$edges,'snapshot_event_rows'=>$events,
                'operation_record'=>$operation,'recovery_events'=>$recoveryEvents,
                'revision_lineage'=>$lineage,'model_head'=>$head
            ];
            $created=$this->packageBuilder->create($source);
            $this->pdo->commit();
            if(($created['status']??null)!=='PACKAGE_CREATED')
                return ['status'=>'PACKAGE_BUILD_FAILED','details'=>$created,'source_transaction_committed'=>true];
            return ['status'=>'EXPORTED','package'=>$created['package'],
                'verification'=>$created['verification'],'source_read_only'=>true,
                'source_transaction'=>'REPEATABLE_READ_READ_ONLY'];
        }catch(Throwable $e){
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            $code=preg_match('/^[A-Z0-9_]+$/',$e->getMessage())?$e->getMessage():'EXPORT_FAILED';
            return ['status'=>'EXPORT_FAILED','code'=>$code,'source_read_only'=>true];
        }
    }
}
