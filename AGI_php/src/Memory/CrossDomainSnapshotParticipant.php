<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

/**
 * Opt-in participant in AL-663's multi-domain observation protocol.
 *
 * A token is opaque to the coordinator. Implementations must pin a source
 * version or explicitly declare BEST_EFFORT; they must never label a local
 * transaction as a global snapshot unless all participating stores share the
 * same externally enforced snapshot boundary.
 */
interface CrossDomainSnapshotParticipant
{
    public function domain(): string;

    /** @return array<string,mixed> Opaque token plus declared guarantee metadata. */
    public function beginSnapshot(string $operationId, int $checkpointRevisionNo): array;

    /** @param mixed $token Exact token returned by beginSnapshot. @return array<string,mixed> */
    public function readSnapshot(mixed $token, int $limit): array;

    /** @param mixed $token Exact token returned by beginSnapshot. @return array{unchanged:bool,source_revision_no?:int,global_snapshot_id?:string|null} */
    public function verifySnapshot(mixed $token): array;

    /** @param mixed $token Exact token returned by beginSnapshot. */
    public function releaseSnapshot(mixed $token): void;
}
