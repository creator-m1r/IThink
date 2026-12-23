<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use IThink\AgiPhp\Memory\MemoryRepository;

/** Exact-revision adapter for the local Memory Core owner. */
final class MemoryCoreExactObjectRevisionReader implements ExactObjectRevisionReader
{
    public function __construct(private readonly MemoryRepository $memory)
    {
    }

    public function readExact(array $objectRef): array
    {
        if (($objectRef['owner_id'] ?? null) !== 'memory_core') {
            return ['status'=>'OWNER_NOT_SUPPORTED'];
        }
        $record = $this->memory->getRecord($objectRef['stable_id'], $objectRef['revision_id']);
        if ($record === null) {
            return ['status'=>'EXACT_REVISION_NOT_FOUND'];
        }
        return [
            'status'=>'EXACT_REVISION_READ',
            'record_id'=>$record['record_id'] ?? null,
            'record_type'=>$record['record_type'] ?? null,
            'version_no'=>$record['version_no'] ?? null,
            'content_hash'=>$record['content_hash'] ?? null,
            'content'=>$record['content'] ?? null,
        ];
    }
}
