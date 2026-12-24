<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

/**
 * AL-666 — independent retention boundary for signed journal anchors.
 *
 * Implementations must store outside the mutable journal domain. A successful
 * publish receipt must be durable according to the adapter's declared policy.
 * This interface does not itself make any adapter trustworthy.
 */
interface SnapshotJournalAnchorStore
{
    /** @param array<string,mixed> $signedAnchor @return array<string,mixed> */
    public function publish(string $retentionKey, array $signedAnchor): array;

    /** @return array<string,mixed>|null */
    public function read(string $retentionKey): ?array;
}
