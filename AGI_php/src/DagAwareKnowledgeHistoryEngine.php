<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use Throwable;

/**
 * AL-186.62 — deterministic DAG history validation, branch navigation and
 * conflict-aware merge planning. This class is pure: it never persists,
 * deletes, rewrites or activates knowledge.
 */
final class DagAwareKnowledgeHistoryEngine
{
    public const VERSION='AL-186.62-PHP-0.1.0';
    public const SCHEMA='ithink.knowledge-history-dag';
    private const OPERATIONS=['ASSERT','UPDATE','RETRACT'];

    /** Validate node identities, parent edges, model boundaries and acyclicity. */
    public function validateGraph(array $graph): array
    {
        $findings=[];
        $nodes=$graph['nodes']??null;$branches=$graph['branches']??null;
        if(!is_array($nodes)||!array_is_list($nodes)||!is_array($branches)||($branches!==[]&&array_is_list($branches)))
            return $this->report([ $this->finding('STRUCTURE','GRAPH_NODES_OR_BRANCHES_INVALID',[]) ]);
        $byId=[];
        foreach($nodes as $position=>$node){
            if(!is_array($node)){$findings[]=$this->finding('STRUCTURE','NODE_NOT_OBJECT',['position'=>$position]);continue;}
            $id=$node['node_id']??null;$model=$node['model_id']??null;$parents=$node['parents']??null;
            if(!is_string($id)||$id===''||!is_string($model)||$model===''||!is_array($parents)||!array_is_list($parents)){
                $findings[]=$this->finding('STRUCTURE','NODE_ID_MODEL_OR_PARENTS_INVALID',['position'=>$position]);continue;
            }
            if(isset($byId[$id])){$findings[]=$this->finding('STRUCTURE','DUPLICATE_NODE_ID',['node_id'=>$id]);continue;}
            $byId[$id]=$node;
            if(!in_array($node['node_kind']??null,['ROOT','CHANGE','MERGE'],true))
                $findings[]=$this->finding('STRUCTURE','NODE_KIND_INVALID',['node_id'=>$id]);
            $parentsAreStrings=count(array_filter($parents,static fn($parent)=>is_string($parent)&&$parent!==''))===count($parents);
            if(!$parentsAreStrings)
                $findings[]=$this->finding('STRUCTURE','PARENT_ID_INVALID',['node_id'=>$id]);
            elseif(count($parents)!==count(array_unique($parents,SORT_STRING)))
                $findings[]=$this->finding('STRUCTURE','DUPLICATE_PARENT_EDGE',['node_id'=>$id]);
            if(count($parents)===0&&($node['node_kind']??'ROOT')!=='ROOT')
                $findings[]=$this->finding('STRUCTURE','NON_ROOT_NODE_WITHOUT_PARENT',['node_id'=>$id]);
            if(count($parents)>0&&($node['node_kind']??'')==='ROOT')
                $findings[]=$this->finding('STRUCTURE','ROOT_NODE_HAS_PARENT',['node_id'=>$id]);
            if(($node['node_kind']??null)==='MERGE'&&count($parents)<2)
                $findings[]=$this->finding('STRUCTURE','MERGE_NODE_REQUIRES_MULTIPLE_PARENTS',['node_id'=>$id]);
            if(($node['node_kind']??null)==='CHANGE'&&count($parents)!==1)
                $findings[]=$this->finding('STRUCTURE','CHANGE_NODE_REQUIRES_ONE_PARENT',['node_id'=>$id]);
            $fingerprint=$node['payload_fingerprint']??null;
            if(!is_string($fingerprint)||!preg_match('/^[a-f0-9]{64}$/',$fingerprint))
                $findings[]=$this->finding('INTEGRITY','NODE_PAYLOAD_FINGERPRINT_INVALID',['node_id'=>$id]);
            $nodeFingerprint=$node['node_fingerprint']??null;$unsignedNode=$node;unset($unsignedNode['node_fingerprint']);
            if(!is_string($nodeFingerprint)||!preg_match('/^[a-f0-9]{64}$/',$nodeFingerprint)
                ||!hash_equals((string)$nodeFingerprint,$this->digest($unsignedNode)))
                $findings[]=$this->finding('INTEGRITY','NODE_FINGERPRINT_MISMATCH',['node_id'=>$id]);
            if(!is_array($node['changes']??[])||!array_is_list($node['changes']??[]))
                $findings[]=$this->finding('STRUCTURE','NODE_CHANGES_NOT_LIST',['node_id'=>$id]);
            $seenEntities=[];
            foreach(is_array($node['changes']??[]) ? $node['changes'] : [] as $changePosition=>$change){
                if(!is_array($change)||!is_string($change['entity_id']??null)||$change['entity_id']===''
                    ||isset($seenEntities[$change['entity_id']])
                    ||!in_array($change['operation']??null,self::OPERATIONS,true)
                    ||!array_key_exists('value_fingerprint',$change)
                    ||($change['value_fingerprint']!==null&&!preg_match('/^[a-f0-9]{64}$/',(string)$change['value_fingerprint']))
                    ||(($change['base_fingerprint']??null)!==null&&!preg_match('/^[a-f0-9]{64}$/',(string)$change['base_fingerprint'])))
                    $findings[]=$this->finding('STRUCTURE','NODE_CHANGE_RECORD_INVALID',['node_id'=>$id,'position'=>$changePosition]);
                elseif(is_array($change)&&is_string($change['entity_id']??null))$seenEntities[$change['entity_id']]=true;
            }
        }
        foreach($byId as $id=>$node){
            foreach($node['parents'] as $parentId){
                if(!is_string($parentId)||$parentId===''||!isset($byId[$parentId])){
                    $findings[]=$this->finding('STRUCTURE','PARENT_NODE_MISSING',['node_id'=>$id,'parent_id'=>$parentId]);continue;
                }
                if(($byId[$parentId]['model_id']??null)!==($node['model_id']??null))
                    $findings[]=$this->finding('STRUCTURE','CROSS_MODEL_PARENT_EDGE',['node_id'=>$id,'parent_id'=>$parentId]);
            }
        }
        foreach($branches as $name=>$head){
            if(!is_string($name)||$name===''||!is_string($head)||!isset($byId[$head]))
                $findings[]=$this->finding('STRUCTURE','BRANCH_HEAD_INVALID',['branch'=>$name,'head'=>$head]);
        }
        $parentsComplete=true;
        foreach($byId as $node)foreach($node['parents'] as $parent)
            if(!is_string($parent)||!isset($byId[$parent]))$parentsComplete=false;
        $order=$parentsComplete?$this->topologicalIds($byId):null;
        if($parentsComplete&&$order===null)$findings[]=$this->finding('CYCLE','HISTORY_GRAPH_CYCLE_DETECTED',[]);
        return $this->report($findings,['node_count'=>count($byId),'branch_count'=>count($branches),
            'topological_order'=>$order??[],'acyclic'=>$parentsComplete&&$order!==null]);
    }

    /** Add a deterministic node fingerprint to a node payload. */
    public function sealNode(array $node): array
    {
        unset($node['node_fingerprint']);
        $node['node_fingerprint']=$this->digest($node);
        return $node;
    }

    /** Return deterministic topological ordering; lexical node ID breaks ties. */
    public function topologicalOrder(array $graph): array
    {
        $validation=$this->validateGraph($graph);
        if(($validation['status']??null)!=='VERIFIED')
            return ['status'=>'INVALID_GRAPH','validation'=>$validation];
        $byId=[];foreach($graph['nodes'] as $node)$byId[$node['node_id']]=$node;
        return ['status'=>'ORDERED','node_ids'=>$this->topologicalIds($byId)];
    }

    /**
     * Compare two branch heads from their unique maximal common ancestor.
     * Change records are deltas: entity_id + operation + value_fingerprint.
     */
    public function planMerge(array $graph,string $sourceBranch,string $targetBranch): array
    {
        $validation=$this->validateGraph($graph);
        if(($validation['status']??null)!=='VERIFIED')
            return ['status'=>'INVALID_GRAPH','validation'=>$validation];
        $branches=$graph['branches'];$nodes=[];
        foreach($graph['nodes'] as $node)$nodes[$node['node_id']]=$node;
        if(!isset($branches[$sourceBranch],$branches[$targetBranch]))
            return ['status'=>'BRANCH_NOT_FOUND'];
        $sourceHead=$branches[$sourceBranch];$targetHead=$branches[$targetBranch];
        if($sourceHead===$targetHead)return ['status'=>'NOTHING_TO_MERGE','head'=>$sourceHead];
        if($nodes[$sourceHead]['model_id']!==$nodes[$targetHead]['model_id'])
            return ['status'=>'CROSS_MODEL_MERGE_REJECTED'];
        $sourceAncestors=$this->ancestors($nodes,$sourceHead);
        $targetAncestors=$this->ancestors($nodes,$targetHead);
        $common=array_values(array_intersect(array_keys($sourceAncestors),array_keys($targetAncestors)));
        if($common===[])return ['status'=>'NO_COMMON_ANCESTOR'];
        $maximal=[];
        foreach($common as $candidate){
            $shadowed=false;
            foreach($common as $other){
                if($candidate!==$other&&isset($this->ancestors($nodes,$other)[$candidate])){
                    $shadowed=true;break;
                }
            }
            if(!$shadowed)$maximal[]=$candidate;
        }
        sort($maximal,SORT_STRING);
        if(count($maximal)!==1)
            return ['status'=>'AMBIGUOUS_MERGE_BASE','merge_bases'=>$maximal,
                'requires_explicit_base_selection'=>true];
        $base=$maximal[0];$order=$this->topologicalIds($nodes);
        $sourceChanges=$this->effectiveChanges($nodes,$order,$sourceHead,$base);
        $targetChanges=$this->effectiveChanges($nodes,$order,$targetHead,$base);
        $entityIds=array_unique(array_merge(array_keys($sourceChanges),array_keys($targetChanges)));
        sort($entityIds,SORT_STRING);$merged=[];$conflicts=[];
        foreach($entityIds as $entityId){
            $left=$sourceChanges[$entityId]??null;$right=$targetChanges[$entityId]??null;
            if($left===null)$merged[$entityId]=$right;
            elseif($right===null)$merged[$entityId]=$left;
            elseif($this->sameState($left,$right))$merged[$entityId]=$left;
            else $conflicts[]=['entity_id'=>$entityId,'base_fingerprint'=>$left['base_fingerprint']??$right['base_fingerprint']??null,
                'source'=>$left,'target'=>$right,'conflict_type'=>'DIVERGENT_ENTITY_CHANGE'];
        }
        $plan=['schema'=>'ithink.knowledge-merge-plan','schema_version'=>'1.0.0',
            'model_id'=>$nodes[$sourceHead]['model_id'],'source_branch'=>$sourceBranch,'target_branch'=>$targetBranch,
            'source_head'=>$sourceHead,'target_head'=>$targetHead,'merge_base'=>$base,
            'merged_changes'=>$merged,'conflicts'=>$conflicts,
            'policy'=>['automatic_conflict_resolution'=>false,'source_branch_modified'=>false,
                'target_branch_modified'=>false,'knowledge_activated'=>false]];
        $plan['plan_fingerprint']=$this->digest($plan);
        return ['status'=>$conflicts===[]?'MERGE_READY':'MERGE_CONFLICTS','plan'=>$plan,
            'conflict_count'=>count($conflicts)];
    }

    /** Build an immutable merge node; every conflict needs an explicit resolution. */
    public function buildMergeNode(array $graph,array $plan,string $nodeId,string $payloadFingerprint,array $resolutions=[]): array
    {
        if(($plan['schema']??null)!=='ithink.knowledge-merge-plan'
            ||!preg_match('/^[a-f0-9]{64}$/',$payloadFingerprint)||$nodeId==='')
            return ['status'=>'INVALID_MERGE_INPUT'];
        $unsignedPlan=$plan;unset($unsignedPlan['plan_fingerprint']);
        if(!is_string($plan['plan_fingerprint']??null)
            ||!hash_equals($this->digest($unsignedPlan),$plan['plan_fingerprint']))
            return ['status'=>'TAMPERED_MERGE_PLAN'];
        $current=$this->planMerge($graph,(string)$plan['source_branch'],(string)$plan['target_branch']);
        if(!in_array($current['status']??null,['MERGE_READY','MERGE_CONFLICTS'],true)
            ||!hash_equals((string)($current['plan']['plan_fingerprint']??''),(string)($plan['plan_fingerprint']??'')))
            return ['status'=>'STALE_MERGE_PLAN'];
        $changes=$plan['merged_changes']??[];$unresolved=[];$conflictIds=[];
        foreach($plan['conflicts']??[] as $conflict)$conflictIds[]=$conflict['entity_id']??null;
        foreach(array_keys($resolutions) as $resolutionId)
            if(!in_array($resolutionId,$conflictIds,true))return ['status'=>'UNEXPECTED_RESOLUTION_ENTITY','entity_id'=>$resolutionId];
        foreach($plan['conflicts']??[] as $conflict){
            $entity=$conflict['entity_id'];
            if(!isset($resolutions[$entity])||!is_array($resolutions[$entity])
                ||!in_array($resolutions[$entity]['operation']??null,self::OPERATIONS,true)
                ||(($resolutions[$entity]['value_fingerprint']??null)!==null
                    &&!preg_match('/^[a-f0-9]{64}$/',(string)$resolutions[$entity]['value_fingerprint']))){
                $unresolved[]=$entity;continue;
            }
            $changes[$entity]=['entity_id'=>$entity,'operation'=>$resolutions[$entity]['operation'],
                'value_fingerprint'=>$resolutions[$entity]['value_fingerprint']??null,
                'base_fingerprint'=>$conflict['base_fingerprint']??null,'resolution'=>'EXPLICIT'];
        }
        if($unresolved!==[])return ['status'=>'UNRESOLVED_CONFLICTS','entity_ids'=>$unresolved];
        foreach($changes as $entity=>$change)if(!isset($change['entity_id']))
            $changes[$entity]['entity_id']=$entity;
        ksort($changes,SORT_STRING);
        $node=['node_id'=>$nodeId,'model_id'=>$plan['model_id'],'node_kind'=>'MERGE',
            'parents'=>[$plan['target_head'],$plan['source_head']],
            'payload_fingerprint'=>$payloadFingerprint,'changes'=>array_values($changes),
            'merge_metadata'=>['merge_base'=>$plan['merge_base'],'plan_fingerprint'=>$plan['plan_fingerprint'],
                'source_branch'=>$plan['source_branch'],'target_branch'=>$plan['target_branch'],
                'explicit_resolution_count'=>count($resolutions)]];
        $node['node_fingerprint']=$this->digest($node);
        $candidate=$graph;$candidate['nodes'][]=$node;
        $validation=$this->validateGraph($candidate);
        if(($validation['status']??null)!=='VERIFIED')
            return ['status'=>'MERGE_NODE_INVALID','validation'=>$validation];
        return ['status'=>'MERGE_NODE_BUILT','node'=>$node,'candidate_graph'=>$candidate,
            'branch_pointers_unchanged'=>true,'persistence_performed'=>false];
    }

    /** Compare-and-swap branch movement. Call only after a separately approved commit. */
    public function moveBranch(array $graph,string $branch,string $expectedHead,string $newHead): array
    {
        $validation=$this->validateGraph($graph);
        if(($validation['status']??null)!=='VERIFIED')return ['status'=>'INVALID_GRAPH','validation'=>$validation];
        $nodes=[];foreach($graph['nodes'] as $node)$nodes[$node['node_id']]=$node;
        if(!isset($graph['branches'][$branch]))return ['status'=>'BRANCH_NOT_FOUND'];
        if($graph['branches'][$branch]!==$expectedHead)return ['status'=>'BRANCH_HEAD_CHANGED','actual_head'=>$graph['branches'][$branch]];
        if(!isset($nodes[$newHead]))return ['status'=>'NEW_HEAD_NOT_FOUND'];
        if($nodes[$newHead]['model_id']!==$nodes[$expectedHead]['model_id'])
            return ['status'=>'CROSS_MODEL_BRANCH_MOVE_REJECTED'];
        if(!isset($this->ancestors($nodes,$newHead)[$expectedHead]))
            return ['status'=>'NON_FAST_FORWARD_MOVE_REQUIRES_SEPARATE_POLICY'];
        $candidate=$graph;$candidate['branches'][$branch]=$newHead;
        return ['status'=>'BRANCH_MOVED','graph'=>$candidate,'compare_and_swap'=>true];
    }

    private function effectiveChanges(array $nodes,array $order,string $head,string $base): array
    {
        $baseAncestors=$this->ancestors($nodes,$base);$headAncestors=$this->ancestors($nodes,$head);$state=[];
        foreach($order as $id){
            if(!isset($headAncestors[$id])||isset($baseAncestors[$id]))continue;
            foreach($nodes[$id]['changes']??[] as $change)$state[$change['entity_id']]=$change;
        }
        return $state;
    }
    private function ancestors(array $nodes,string $id): array
    {
        $seen=[];$stack=[$id];
        while($stack!==[]){$current=array_pop($stack);if(isset($seen[$current]))continue;$seen[$current]=true;
            foreach($nodes[$current]['parents']??[] as $parent)$stack[]=$parent;}
        return $seen;
    }
    private function topologicalIds(array $nodes): ?array
    {
        $indegree=[];$children=[];
        foreach($nodes as $id=>$node){$indegree[$id]=count($node['parents']??[]);
            foreach($node['parents']??[] as $parent){if(!is_string($parent)||!isset($nodes[$parent]))return null;$children[$parent][]=$id;}}
        $ready=[];foreach($indegree as $id=>$degree)if($degree===0)$ready[]=$id;sort($ready,SORT_STRING);$order=[];
        while($ready!==[]){$id=array_shift($ready);$order[]=$id;
            foreach($children[$id]??[] as $child){$indegree[$child]--;if($indegree[$child]===0){$ready[]=$child;sort($ready,SORT_STRING);}}}
        return count($order)===count($nodes)?$order:null;
    }
    private function sameState(array $a,array $b): bool
    {return ($a['operation']??null)===($b['operation']??null)
        &&($a['value_fingerprint']??null)===($b['value_fingerprint']??null)
        &&($a['base_fingerprint']??null)===($b['base_fingerprint']??null);}
    private function canonicalize(mixed $value): mixed
    {if(!is_array($value))return $value;foreach($value as $key=>$item)$value[$key]=$this->canonicalize($item);if(!array_is_list($value))ksort($value,SORT_STRING);return $value;}
    private function digest(mixed $value): string
    {return hash('sha256',json_encode($this->canonicalize($value),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR));}
    private function finding(string $category,string $code,array $evidence): array
    {return ['category'=>$category,'code'=>$code,'severity'=>'ERROR','evidence'=>$evidence];}
    private function report(array $findings,array $evidence=[]): array
    {$errors=count($findings);return ['status'=>$errors===0?'VERIFIED':'VERIFICATION_ERRORS',
        'schema'=>'ithink.dag-validation-report','schema_version'=>'1.0.0',
        'summary'=>['error_count'=>$errors,'finding_count'=>$errors],'findings'=>$findings,'evidence'=>$evidence];}
}
