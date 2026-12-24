<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

/**
 * AL-657 read-only adapter contract.
 *
 * Implementations must resolve the exact version-specific object ID without substituting another revision, and return
 * the original payload bytes. They must not repair, rewrite, migrate, restore,
 * execute, replay, or silently substitute a newer revision.
 */
interface RecoverySourceObjectReader
{
    /**
     * @param array<string,mixed> $node Exact dependency inventory node descriptor
     * @return array{status:string,object_id?:string,provenance_revision_no?:int,payload_bytes?:string,read_receipt?:string}
     */
    public function readExact(array $node): array;
}
