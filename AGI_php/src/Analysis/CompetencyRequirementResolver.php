<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/** Resolves declared competency identifiers against a versioned controlled taxonomy. */
final class CompetencyRequirementResolver
{
    /** @param list<string> $competencyIds @param array<string,array<string,mixed>> $registry */
    public function resolve(array $competencyIds,array $registry): array
    {
        if(!array_is_list($competencyIds) || $competencyIds===[]) throw new InvalidArgumentException('AL27277_COMPETENCIES_MUST_BE_NONEMPTY_LIST');
        $resolved=[];$unresolved=[];$taxonomyVersions=[];
        $unique=[];
        foreach($competencyIds as $id) {
            if(!is_string($id)||trim($id)==='') throw new InvalidArgumentException('AL27277_COMPETENCY_ID_INVALID');
            $unique[$id]=true;
        }
        $ids=array_keys($unique);sort($ids,SORT_STRING);
        foreach($ids as $id) {
            $entry=$registry[$id]??null;
            if(!is_array($entry)
                || ($entry['competency_id']??null)!==$id
                || !is_string($entry['taxonomy_version']??null) || trim($entry['taxonomy_version'])===''
                || !is_string($entry['definition_ref']??null) || trim($entry['definition_ref'])===''
                || !in_array($entry['status']??null,['ACTIVE','DEPRECATED','RETIRED'],true)) {
                $unresolved[]=['competency_id'=>$id,'reason'=>'COMPETENCY_NOT_REGISTERED_OR_INVALID'];
                continue;
            }
            if($entry['status']!=='ACTIVE') {
                $unresolved[]=['competency_id'=>$id,'reason'=>'COMPETENCY_NOT_ACTIVE','registry_status'=>$entry['status']];
                continue;
            }
            $taxonomyVersions[$entry['taxonomy_version']]=true;
            $resolved[]=[
                'competency_id'=>$id,
                'taxonomy_version'=>$entry['taxonomy_version'],
                'definition_ref'=>$entry['definition_ref'],
            ];
        }
        if(count($taxonomyVersions)>1) {
            $versions=array_keys($taxonomyVersions);
            sort($versions,SORT_STRING);
            $unresolved[]=['reason'=>'MIXED_COMPETENCY_TAXONOMY_VERSIONS','taxonomy_versions'=>$versions];
        }
        return [
            'status'=>$unresolved===[]?'COMPETENCIES_RESOLVED':'COMPETENCIES_UNRESOLVED',
            'resolved'=>$resolved,
            'unresolved'=>$unresolved,
        ];
    }
}
