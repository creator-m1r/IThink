<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/** Resolves only explicitly declared canonical owners against a trusted directory. */
final class CanonicalOwnerResolver
{
    /** @param array<string,array<string,mixed>> $directory */
    public function resolve(string $ownerId,array $directory): array
    {
        if(trim($ownerId)==='') throw new InvalidArgumentException('AL27277_OWNER_ID_EMPTY');
        if(!isset($directory[$ownerId])) return ['status'=>'OWNER_UNRESOLVED','owner_id'=>$ownerId,'reason'=>'OWNER_NOT_REGISTERED'];
        $entry=$directory[$ownerId];
        if(!is_array($entry)
            || ($entry['owner_id']??null)!==$ownerId
            || !is_string($entry['owner_type']??null) || trim($entry['owner_type'])===''
            || !is_string($entry['authority_ref']??null) || trim($entry['authority_ref'])===''
            || !in_array($entry['status']??null,['ACTIVE','SUSPENDED','REVOKED'],true)) {
            return ['status'=>'OWNER_UNRESOLVED','owner_id'=>$ownerId,'reason'=>'OWNER_DIRECTORY_ENTRY_INVALID'];
        }
        if($entry['status']!=='ACTIVE') {
            return ['status'=>'OWNER_UNRESOLVED','owner_id'=>$ownerId,'reason'=>'OWNER_NOT_ACTIVE','directory_status'=>$entry['status']];
        }
        return [
            'status'=>'OWNER_RESOLVED',
            'owner_id'=>$ownerId,
            'owner_type'=>$entry['owner_type'],
            'authority_ref'=>$entry['authority_ref'],
            'directory_status'=>'ACTIVE',
        ];
    }
}
