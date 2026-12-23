<?php
declare(strict_types=1);

/**
 * Связи между фактами, принадлежащими разным предложениям базы смысла.
 * Сигналы конструкции хранятся в rita_gist_link_cue; код только выбирает
 * направление и ближайшие факты, не содержит русских слов.
 */
final class RitaGistLinks
{
    public const FORMAT = 'rita-gist-links/1';

    public function __construct(private RitaMemory $mem) {}

    /** @return array{format:string,links:list<array<string,mixed>>} */
    public function run(array $in): array
    {
        foreach ($in as $key => $_) if (!in_array($key, ['facts', 'sentences'], true)) {
            throw new InvalidArgumentException('Unknown gist-links field: ' . $key);
        }
        $facts = (array)($in['facts'] ?? []);
        $sentences = (array)($in['sentences'] ?? []);
        if ($sentences === [] || $facts === []) return ['format' => self::FORMAT, 'links' => []];
        return ['format' => self::FORMAT, 'links' => $this->extract($facts, $sentences)];
    }

    /** @param list<array<string,mixed>> $facts @param list<array<string,mixed>|string> $sentences */
    public function extract(array $facts, array $sentences): array
    {
        $cues = $this->cues();
        $bySentence = [];
        foreach ($facts as $fact) {
            $k = (int)($fact['k'] ?? -1);
            if ($k < 0 || (($fact['goal_of'] ?? null) !== null)) continue;
            $bySentence[$k][] = $fact;
        }
        if (count($bySentence) < 2) return [];
        ksort($bySentence);
        $keys = array_keys($bySentence);
        $links = [];
        foreach ($keys as $pos => $k) {
            $text = is_array($sentences[$k] ?? null) ? (string)($sentences[$k]['text'] ?? '') : (string)($sentences[$k] ?? '');
            $cue = $this->cue($text, $cues);
            if ($cue === null) continue;
            $left = $this->first($bySentence[$k]);
            $right = $this->first(isset($keys[$pos + 1]) ? ($bySentence[$keys[$pos + 1]] ?? []) : []);
            $previous = $this->first(isset($keys[$pos - 1]) ? ($bySentence[$keys[$pos - 1]] ?? []) : []);
            if ($left === null) continue;
            if (in_array($cue['kind'], ['condition', 'time'], true) && $right !== null) {
                $links[] = $this->edge($left, $right, $cue, $k, $keys[$pos + 1]);
            } elseif ($cue['kind'] === 'cause' && $previous !== null) {
                $links[] = $this->edge($left, $previous, $cue, $k, $keys[$pos - 1]);
            } elseif ($cue['kind'] === 'effect' && $previous !== null) {
                $links[] = $this->edge($previous, $left, $cue, $keys[$pos - 1], $k);
            }
        }
        return $this->unique($links);
    }

    private function cues(): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT kind, key_name, forms FROM rita_gist_link_cue ORDER BY n, key_name') as $row) {
            foreach (explode('|', (string)$row['forms']) as $form) {
                $form = trim($form);
                if ($form !== '') $out[] = ['kind' => (string)$row['kind'], 'key' => (string)$row['key_name'], 'form' => $form];
            }
        }
        return $out;
    }

    private function cue(string $text, array $cues): ?array
    {
        $norm = mb_strtolower(trim($text));
        foreach ($cues as $cue) {
            if (preg_match('/(?:^|[\s,;:—-])' . preg_quote($cue['form'], '/') . '(?:$|[\s,;:—-])/u', $norm)) return $cue;
        }
        return null;
    }

    private function first(array $facts): ?array
    {
        if ($facts === []) return null;
        usort($facts, static fn($a, $b) => ((int)($a['n'] ?? 0)) <=> ((int)($b['n'] ?? 0)));
        return $facts[0];
    }

    private function edge(array $from, array $to, array $cue, int $fromSentence, int $toSentence): array
    {
        return ['from' => (int)$from['n'], 'to' => (int)$to['n'], 'rel' => $cue['kind'], 'cue' => $cue['key'],
            'from_sentence' => $fromSentence, 'to_sentence' => $toSentence, 'proof' => 'word:' . $cue['key']];
    }

    private function unique(array $links): array
    {
        $seen = [];
        return array_values(array_filter($links, static function (array $link) use (&$seen): bool {
            $key = implode(':', [$link['from'], $link['to'], $link['rel']]);
            if (isset($seen[$key])) return false;
            $seen[$key] = true;
            return true;
        }));
    }
}
