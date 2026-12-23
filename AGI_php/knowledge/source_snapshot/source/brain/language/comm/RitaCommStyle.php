<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';

/** Functional styles are evidence profiles, not disjoint word vocabularies. */
final class RitaCommStyle
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Read a functional style profile without inventing missing properties.
     * Condition: an attested style ID.
     * Source: Rozental, Practical Stylistics, section Functional Styles.
     * Example: profile('scientific').
     */
    public function profile(string $id): array
    {
        foreach ($this->data('rita_comm_style') as $row) {
            if ($row['id'] === $id) return ['status' => 'known', 'profile' => $row];
        }
        return ['status' => 'unknown', 'profile' => null];
    }

    /**
     * Rank lexical/constructional evidence, counting each marker once.
     * Condition: raw text; construction markers additionally require an externally
     * resolved construction ID. Quoted spans are explicitly supplied by the caller.
     * Source: Rozental, Practical Stylistics, sections Stylistic Lexicology and
     * Functional Styles. Example: detect($text, ['impersonal_result'], [$quote]).
     * Strength is an ordinal teaching weight, never a calibrated probability.
     */
    public function detect(string $text, array $constructions = [], array $quotes = []): array
    {
        $scores = [];
        $evidence = [];
        $excluded = [];
        foreach ($this->data('rita_comm_style') as $style) $scores[$style['id']] = 0;
        // Quoted language is not evidence about the narrator's own register.
        foreach ($quotes as $quote) {
            if (is_string($quote) && $quote !== '') $text = str_replace($quote, ' ', $text);
        }
        foreach ($this->data('rita_comm_style_marker') as $marker) {
            $id = $marker['style_id'];
            if (!array_key_exists($id, $scores)) continue;
            if ($marker['kind'] === 'construction') {
                $matches = in_array($marker['construction_id'], $constructions, true);
            } elseif ($marker['kind'] === 'word' || $marker['kind'] === 'phrase') {
                $parts = preg_split('/\s+/u', trim($marker['expression']));
                if (!$parts || $parts === ['']) continue;
                $pattern = implode('\s+', array_map(static fn(string $p): string => preg_quote($p, '~'), $parts));
                $matches = preg_match('~(?<![\p{L}\p{M}\p{N}_])' . $pattern
                    . '(?![\p{L}\p{M}\p{N}_])~iu', $text) === 1;
            } else {
                continue;
            }
            if (!$matches) continue;
            // Borrowed/ambiguous usages require a resolved sense, not a guessed one.
            if ($marker['requires_sense'] !== '') {
                $excluded[] = $marker['id'];
                continue;
            }
            $weight = (int)$marker['strength'];
            if ($weight <= 0) continue;
            $scores[$id] += $weight;
            $evidence[] = $marker;
        }
        arsort($scores, SORT_NUMERIC);
        $top = $scores === [] ? 0 : reset($scores);
        $leaders = array_keys(array_filter($scores, static fn(int $score): bool => $top > 0 && $score === $top));
        return ['status' => $top > 0 ? 'candidate' : 'unknown',
            'style_id' => count($leaders) === 1 ? $leaders[0] : null,
            'candidates' => $leaders, 'scores' => $scores, 'evidence' => $evidence,
            'excluded' => $excluded, 'scope' => 'markers_only'];
    }

    /**
     * Select styles by jointly attested communicative purpose and sphere.
     * Condition: both metadata codes supplied; matches may remain ambiguous.
     * Source: Rozental, Practical Stylistics, section Functional Styles.
     * Example: select('explain', 'research').
     */
    public function select(string $purpose, string $sphere): array
    {
        $matches = [];
        foreach ($this->data('rita_comm_style') as $row) {
            if (in_array($purpose, explode(',', $row['purpose_codes']), true)
                && in_array($sphere, explode(',', $row['sphere_codes']), true)) $matches[] = $row;
        }
        return ['status' => count($matches) === 1 ? 'known' : 'unknown',
            'style_id' => count($matches) === 1 ? $matches[0]['id'] : null, 'candidates' => $matches];
    }

    /**
     * Retrieve one attested thought in five registers; this is not free paraphrase.
     * Condition: exact semantic example ID; unknown IDs stay unknown.
     * Source: author teaching examples following Rozental, Functional Styles.
     * Example: examples('cooling').
     */
    public function examples(string $id): array
    {
        foreach ($this->data('rita_comm_style_example') as $row) {
            if ($row['id'] !== $id) continue;
            $variants = [];
            foreach ($this->data('rita_comm_style') as $style) {
                if (!isset($row[$style['id']]) || $row[$style['id']] === '') {
                    return ['status' => 'unknown', 'variants' => []];
                }
                $variants[$style['id']] = $row[$style['id']];
            }
            return ['status' => 'known', 'meaning' => $row['meaning'],
                'variants' => $variants, 'source' => $row['source']];
        }
        return ['status' => 'unknown', 'variants' => []];
    }

    private function data(string $table): array
    {
        $gen = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $gen) {
            $this->cache[$table] = $this->mem->rows('SELECT * FROM ' . $table);
            $this->generation[$table] = $gen;
        }
        return $this->cache[$table];
    }
}
