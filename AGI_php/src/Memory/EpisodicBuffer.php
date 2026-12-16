<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

/**
 * Episodic Buffer (14): fast, concrete, separate traces, high detail.
 *
 * Normative source: 14_COMPLEMENTARY_MEMORY_AND_LEARNING.md
 * - Episode per tick is mandatory (00BB invariant 1, 15 phase 9).
 * - Stores: context, action, expectation, outcome, error signal, lesson candidate.
 * - Retention: high detail, not generalized; consolidation to StructuredStore is
 *   a separate slow process (not implemented in this L1 core).
 * - Retrieval: exact match on context hash or time range; no semantic search.
 */
final class EpisodicBuffer
{
    /** @var list<array<string,mixed>> */
    private array $episodes = [];

    /** @var list<string> tags for each episode */
    private array $tags = [];

    /** Record one tick episode (14 §2 Episodic buffer fields + 15 phase 9). */
    public function record(array $episode): void
    {
        $e = $episode + [
            'timestamp' => date('c'),
            'tick' => $episode['tick'] ?? (count($this->episodes) + 1),
        ];
        // Context hash for exact retrieval (14: «точный контекст = ключ»).
        $ctx = $episode['context'] ?? [];
        $e['contextHash'] = $ctx === [] ? '' : md5(json_encode($ctx, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $this->episodes[] = $e;
        $this->tags[] = $episode['tag'] ?? 'tick';
    }

    /** Retrieve by exact context hash. */
    public function byContextHash(string $hash): array
    {
        return array_values(array_filter($this->episodes, static fn (array $e): bool => ($e['contextHash'] ?? '') === $hash));
    }

    /** Retrieve by tag. */
    public function byTag(string $tag): array
    {
        return array_values(array_filter($this->episodes, static fn (array $e, int $i): bool => ($this->tags[$i] ?? '') === $tag, ARRAY_FILTER_USE_BOTH));
    }

    /** Retrieve last N episodes. */
    public function recent(int $n = 10): array
    {
        return array_slice($this->episodes, -$n);
    }

    /** Total count. */
    public function count(): int
    {
        return count($this->episodes);
    }

    /** All episodes (for consolidation/export). */
    public function all(): array
    {
        return $this->episodes;
    }

    /** Clear (for tests only; in production buffer is append-only per run). */
    public function clear(): void
    {
        $this->episodes = [];
        $this->tags = [];
    }
}