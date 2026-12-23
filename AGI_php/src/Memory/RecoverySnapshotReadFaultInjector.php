<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

/**
 * Fail-closed test seam for deterministic snapshot read-boundary fault tests.
 *
 * Implementations may throw before a named read boundary. They cannot provide,
 * replace, or mutate database rows or the snapshot returned by the reader.
 */
interface RecoverySnapshotReadFaultInjector
{
    public function beforeRead(string $boundary): void;
}
