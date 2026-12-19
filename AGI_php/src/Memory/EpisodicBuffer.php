<?php
declare(strict_types=1);

namespace IThink\\AgiPhp\\Memory;

/**
 * Episodic memory adapter. With MemoryRepository it persists every episode in
 * SQL; without it, it remains an isolated in-memory test adapter.
 */
final class EpisodicBuffer
{
    /** @var list<array<string,mixed>> */
    private array $episodes = [];
    /** @var list<string> */
    private array $tags = [];
    private ?MemoryRepository $repository;

    public function __construct(?MemoryRepository $repository = null)
    {
        $this->repository = $repository;
    }

    public function record(array $episode): void
    {
        $e = $episode + [
            'timestamp' => gmdate('Y-m-d\\TH:i:s\\Z'),
            'tick' => $episode['tick'] ?? (count($this->episodes) + 1),
        ];
        $context = $episode['context'] ?? [];
        $e['contextHash'] = $context === [] ? '' : hash('sha256', MemoryRepository::encodeCanonical($context));

        if ($this->repository !== null) {
            $baseId = (string) ($episode['episodeId'] ?? ('episode-' . bin2hex(random_bytes(8))));
            $persistedId = $baseId;
            if ($this->repository->hasEpisode($persistedId)) {
                $persistedId .= '-' . bin2hex(random_bytes(8));
            }
            $this->repository->recordEpisode($persistedId, $e, isset($e['tick']) ? (int) $e['tick'] : null, (string) ($episode['status'] ?? 'candidate'));
        }

        $this->episodes[] = $e;
        $this->tags[] = $episode['tag'] ?? 'tick';
    }

    public function byContextHash(string $hash): array
    {
        if ($this->repository !== null) {
            return array_map(static fn (array $row): array => $row['payload'], $this->repository->episodesByContextHash($hash));
        }
        return array_values(array_filter($this->episodes, static fn (array $e): bool => ($e['contextHash'] ?? '') === $hash));
    }

    public function byTag(string $tag): array
    {
        if ($this->repository !== null) {
            return array_map(static fn (array $row): array => $row['payload'], $this->repository->episodesByTag($tag));
        }
        return array_values(array_filter($this->episodes, static fn (array $e, int $i): bool => ($this->tags[$i] ?? '') === $tag, ARRAY_FILTER_USE_BOTH));
    }

    public function recent(int $n = 10): array
    {
        if ($this->repository !== null) {
            return array_map(static fn (array $row): array => $row['payload'], $this->repository->recentEpisodes($n));
        }
        return array_slice($this->episodes, -$n);
    }

    public function count(): int
    {
        return $this->repository !== null ? $this->repository->episodeCount() : count($this->episodes);
    }

    public function all(): array
    {
        if ($this->repository !== null) {
            return array_map(static fn (array $row): array => $row['payload'], $this->repository->allEpisodes());
        }
        return $this->episodes;
    }

    /** Clear is intentionally restricted to the isolated in-memory test adapter. */
    public function clear(): void
    {
        if ($this->repository !== null) {
            throw new \\LogicException('Persistent episodic memory cannot be cleared; use an explicit retention procedure');
        }
        $this->episodes = [];
        $this->tags = [];
    }
}
