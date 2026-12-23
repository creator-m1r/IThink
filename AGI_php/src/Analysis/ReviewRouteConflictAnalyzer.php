<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use IThink\AgiPhp\Memory\MemoryRepository;

/** Detects deterministic assignment conflicts without selecting a winner. */
final class ReviewRouteConflictAnalyzer
{
    /** @param list<array<string,mixed>> $obligations */
    public function analyze(array $obligations): array
    {
        $groups=[];$idOwners=[];$diagnostics=[];
        foreach($obligations as $position=>$obligation) {
            $id=$obligation['obligation_id']??null;
            if(!is_string($id)||$id==='') {
                $diagnostics[]=['code'=>'OBLIGATION_ID_MISSING','position'=>$position];
                continue;
            }
            $owner=$obligation['canonical_owner']['owner_id']??null;
            $competencies=array_column($obligation['competencies']??[],'competency_id');
            sort($competencies,SORT_STRING);
            $signature=hash('sha256',MemoryRepository::encodeCanonical(['owner_id'=>$owner,'competency_ids'=>$competencies]));
            $idOwners[$id][$signature]=true;
            $target=$obligation['target_object_ref_key']??'';
            $requirement=$obligation['requirement_id']??'';
            $groupKey=hash('sha256',$target."\0".$requirement);
            $groups[$groupKey][]=[
                'obligation_id'=>$id,
                'owner_id'=>$owner,
                'competency_ids'=>$competencies,
                'signature'=>$signature,
            ];
        }
        foreach($idOwners as $id=>$signatures) {
            if(count($signatures)>1) $diagnostics[]=['code'=>'OBLIGATION_ID_ASSIGNMENT_CONFLICT','obligation_id'=>$id];
        }
        foreach($groups as $groupKey=>$items) {
            $signatures=[];
            foreach($items as $item) $signatures[$item['signature']]=true;
            if(count($signatures)>1) {
                $diagnostics[]=['code'=>'CANONICAL_OWNER_OR_COMPETENCY_CONFLICT','obligation_group_key'=>$groupKey];
            }
            if(count($items)>1) $diagnostics[]=['code'=>'DUPLICATE_REVIEW_OBLIGATION','obligation_group_key'=>$groupKey];
        }
        usort($diagnostics,static fn(array $a,array $b):int=>$a<=>$b);
        return [
            'status'=>$diagnostics===[]?'NO_ROUTE_CONFLICTS':'ROUTE_CONFLICTS_DETECTED',
            'diagnostics'=>$diagnostics,
            'conflicts_present'=>$diagnostics!==[],
        ];
    }
}
