<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

/**
 * Read one immutable object revision from its authoritative owner.
 *
 * Implementations must not silently resolve a missing revision to "latest".
 * The returned envelope is untrusted until ExactDependentDossierResolver
 * validates its identity and canonical content hash.
 */
interface ExactObjectRevisionReader
{
    /**
     * @param array{owner_id:string,object_type:string,stable_id:string,revision_id:int} $objectRef
     * @return array{status:string,record_id?:string,record_type?:string,version_no?:int,content_hash?:string,content?:array<string,mixed>}
     */
    public function readExact(array $objectRef): array;
}
