<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Ownership;

/**
 * AL-272-71 — read-only contract for resolving an exact owner-owned object.
 *
 * Implementations must not substitute a current revision, mutate owner data,
 * create shadow records, or interpret content as scientifically validated.
 */
interface OwnerObjectAdapterInterface
{
    /** Return the one exact, stable owner identifier served by this adapter. */
    public function ownerId(): string;

    /**
     * Resolve the exact ObjectRef supplied by the registry.
     *
     * @param array{owner_id:string,object_type:string,stable_id:string,revision_id:int} $objectRef
     * @return array<string,mixed> Stable owner resolution envelope.
     */
    public function resolve(array $objectRef): array;
}
