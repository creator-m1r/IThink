<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * AL-272-76 — read-only orchestration of graph impact and exact DID verification.
 *
 * The service consumes a previously hash-verified dependency index. It does not
 * enumerate or mutate memory, persist assessments, route approvals, revalidate
 * scientific claims, or promote knowledge.
 */
final class DependencyImpactAssessmentService
{
    public function __construct(
        private readonly InterDossierImpactTraversal $traversal,
        private readonly ExactDependentDossierResolver $resolver
    ) {
    }

    /**
     * @param list<array{object_ref:array<string,mixed>,content_hash?:string|null}> $seedDossiers
     * @param array<string,list<array<string,mixed>>> $dependencyIndex
     * @return array<string,mixed>
     */
    public function assess(
        array $seedDossiers,
        array $dependencyIndex,
        int $maxDepth=64,
        int $maxNodes=20000,
        int $maxEdges=50000,
        int $maxPaths=20000
    ): array {
        if (!array_is_list($seedDossiers)) {
            throw new InvalidArgumentException('AL27276_ASSESSMENT_SEEDS_MUST_BE_LIST');
        }
        $graph=$this->traversal->traverse($seedDossiers,$dependencyIndex,$maxDepth,$maxNodes,$maxEdges,$maxPaths);
        $verified=[];
        $unresolved=[];
        foreach($graph['nodes'] as $node){
            $hash=$node['content_hash']??null;
            if(!is_string($hash) || preg_match('/\A[a-f0-9]{64}\z/',$hash)!==1){
                $unresolved[]=[
                    'status'=>'EXACT_REVISION_UNRESOLVED',
                    'object_ref'=>$node['object_ref'],
                    'diagnostics'=>[['code'=>'DOSSIER_CONTENT_HASH_UNAVAILABLE']],
                    'verification'=>['identity'=>'NOT_VERIFIED','content_hash'=>'NOT_VERIFIED'],
                ];
                continue;
            }
            $result=$this->resolver->resolve([
                'object_ref'=>$node['object_ref'],
                'content_hash'=>$hash,
            ]);
            if(($result['status']??null)==='EXACT_REVISION_VERIFIED') {
                $result['canonical_content_bytes']=strlen(\IThink\AgiPhp\Memory\MemoryRepository::encodeCanonical($result['content']));
                $result['review_routing_declaration']=$result['review_routing_declaration']??['status'=>'NOT_DECLARED','declaration'=>null];
                unset($result['content']);
                $verified[]=$result;
            }
            else $unresolved[]=$result;
        }
        $diagnostics=$graph['diagnostics'];
        foreach($unresolved as $item){
            foreach($item['diagnostics']??[] as $diagnostic){
                $diagnostics[]=[
                    'code'=>'DEPENDENT_DOSSIER_RESOLUTION_FAILED',
                    'object_ref_key'=>ExactDependencyIndex::objectRefKey($item['object_ref']),
                    'reason'=>$diagnostic['code']??'UNKNOWN',
                ];
            }
        }
        usort($diagnostics,static fn(array $a,array $b):int=>$a<=>$b);
        $complete=$graph['status']==='TRAVERSAL_COMPLETE' && $unresolved===[];
        return [
            'status'=>$complete?'DEPENDENCY_IMPACT_ASSESSMENT_COMPLETE':'DEPENDENCY_IMPACT_ASSESSMENT_INCOMPLETE',
            'graph'=>$graph,
            'verified_dossiers'=>$verified,
            'unresolved_dossiers'=>$unresolved,
            'counts'=>[
                'discovered_dossiers'=>$graph['counts']['nodes'],
                'verified_dossiers'=>count($verified),
                'unresolved_dossiers'=>count($unresolved),
                'dependency_edges'=>$graph['counts']['edges'],
                'dependency_paths'=>$graph['counts']['paths'],
            ],
            'diagnostics'=>$diagnostics,
            'scientific_validation'=>'NOT_PERFORMED',
            'claim_truth_changed'=>false,
            'canonical_promotion'=>'NOT_PROMOTED',
            'owner_review_routing'=>'NOT_PERFORMED',
            'persistence'=>'NOT_ATTEMPTED',
        ];
    }
}
