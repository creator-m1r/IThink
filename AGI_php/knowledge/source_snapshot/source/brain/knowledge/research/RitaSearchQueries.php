<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';

/**
 * Query builder for the research search gateway (Rita/ai-engineer/37 §2, f10-2-1).
 *
 * Takes a question frame (subject, predicate, terms, synonyms, question text) and produces search
 * queries in Russian and English. Term translations, query patterns and stop words are rows of
 * rita_search_term and rita_order tables; this class only carries the order of assembly.
 */
final class RitaSearchQueries
{
    public function __construct(private RitaMemory $mem) {}

    /** @var array<string, array{gen: string, rows: array}> */
    private array $orderCache = [];

    /** Rows of a rita_order table ordered by n; cache is bound to the table generation. */
    public function orderList(string $tbl): array
    {
        $gen = $this->mem->tableGen('rita_order');
        if (($this->orderCache[$tbl]['gen'] ?? '') === $gen) return $this->orderCache[$tbl]['rows'];
        $rows = [];
        foreach ($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]) as $r)
            $rows[] = [(string)$r['key_name'], (string)$r['dir']];
        $this->orderCache[$tbl] = ['gen' => $gen, 'rows' => $rows];
        return $rows;
    }

    /** Map key_name => dir of a rita_order table; repeated keys keep the last row. */
    public function order(string $tbl): array
    {
        $out = [];
        foreach ($this->orderList($tbl) as [$key, $dir]) $out[$key] = $dir;
        return $out;
    }

    /** @var array<string, array{gen: string, rows: array}> */
    private array $termCache = [];

    /** Translations of one term: concept => [lang => term]. */
    private function translations(string $term): array
    {
        $gen = $this->mem->tableGen('rita_search_term');
        if (($this->termCache['all']['gen'] ?? '') !== $gen) {
            $byConcept = [];
            $byTerm = [];
            foreach ($this->mem->rows('SELECT concept, lang, term FROM rita_search_term ORDER BY concept, lang') as $r) {
                $c = strtolower(trim((string)$r['concept']));
                $lang = strtolower(trim((string)$r['lang']));
                $byConcept[$c][$lang] = (string)$r['term'];
                $byTerm[strtolower(trim((string)$r['term']))] = $c;
            }
            $this->termCache['all'] = ['gen' => $gen, 'rows' => ['concepts' => $byConcept, 'terms' => $byTerm]];
        }
        $key = mb_strtolower(trim($term));
        $concept = isset($this->termCache['all']['rows']['concepts'][$key]) ? $key
            : ($this->termCache['all']['rows']['terms'][$key] ?? '');
        if ($concept === '' || !isset($this->termCache['all']['rows']['concepts'][$concept])) return ['concept' => '', 'terms' => []];
        return ['concept' => $concept, 'terms' => $this->termCache['all']['rows']['concepts'][$concept]];
    }

    /**
     * Build queries from input: either frame (array) or question (string).
     * Returns frame, term table and the ordered query list.
     */
    public function build(array $in): array
    {
        $frameIn = $in['frame'] ?? $in['question_frame'] ?? [];
        if (!is_array($frameIn)) $frameIn = [];
        $question = trim((string)($in['question'] ?? ($frameIn['question'] ?? '')));
        $subject = trim((string)($frameIn['subject'] ?? ''));
        $predicate = trim((string)($frameIn['predicate'] ?? ''));
        $langIn = strtolower(trim((string)($in['lang'] ?? ($frameIn['lang'] ?? ''))));
        $terms = [];
        $add = static function (string $t) use (&$terms): void {
            $t = trim($t);
            if ($t === '' || str_contains($t, ':')) return;
            $k = strtolower($t);
            if (!isset($terms[$k])) $terms[$k] = $t;
        };
        $add($subject);
        foreach ((array)($frameIn['terms'] ?? []) as $t) if (is_string($t)) $add($t);
        foreach ((array)($frameIn['synonyms'] ?? []) as $t) if (is_string($t)) $add($t);
        if ($question !== '') foreach ($this->contentWords($question, $langIn) as $t) $add($t);
        // A frame with a predicate keeps the whole phrase as one query when no terms were named.
        if ($terms === [] && $predicate !== '') $add($predicate);

        $concepts = [];
        $seen = [];
        foreach ($terms as $t) {
            $tr = $this->translations($t);
            $concept = $tr['concept'] !== '' ? $tr['concept'] : strtolower($t);
            if (isset($seen[$concept])) continue;
            $seen[$concept] = true;
            $pair = $tr['terms'];
            $pair['ru'] ??= $t;
            $pair['en'] ??= $t;
            $concepts[] = ['concept' => $concept, 'ru' => $pair['ru'], 'en' => $pair['en']];
        }

        $limit = (int)($in['max_queries'] ?? ($this->order('research.search.limit')['max_queries'] ?? 24));
        if ($limit <= 0) $limit = 24;
        $patternMap = [];
        foreach ($this->orderList('research.search.pattern') as [$lang, $pattern]) $patternMap[$lang][] = $pattern;
        $langs = $langIn !== '' ? [$langIn] : [];
        foreach ((array)($in['langs'] ?? []) as $l) if (is_string($l) && $l !== '') $langs[] = strtolower($l);
        if ($langs === []) $langs = array_keys($this->order('research.search.lang'));
        if ($langs === []) $langs = ['ru', 'en'];
        $langs = array_values(array_unique(array_filter($langs, static fn(string $l): bool => $l === 'ru' || $l === 'en')));

        $queries = [];
        $seenQuery = [];
        foreach ($concepts as $c) {
            foreach ($langs as $lang) {
                $term = $c[$lang] ?? $c['ru'] ?? $c['en'];
                foreach (($patternMap[$lang] ?? ['%s']) as $pattern) {
                    $text = trim(str_replace('%s', $term, $pattern));
                    if ($text === '') continue;
                    $key = $lang . '|' . strtolower($text);
                    if (isset($seenQuery[$key])) continue;
                    $seenQuery[$key] = true;
                    $queries[] = ['lang' => $lang, 'text' => $text, 'concept' => $c['concept'], 'pattern' => $pattern];
                    if (count($queries) >= $limit) break 3;
                }
            }
        }

        return ['frame' => [
            'question' => $question,
            'subject' => $subject,
            'predicate' => $predicate,
            'terms' => array_values($terms),
            'langs' => $langs,
        ], 'terms' => $concepts, 'queries' => $queries, 'limits' => ['max_queries' => $limit]];
    }

    /** Content words of a question without stop words; language is detected by script when not given. */
    public function contentWords(string $text, string $lang = ''): array
    {
        $stop = [];
        foreach (['ru', 'en'] as $l)
            foreach (explode(',', (string)($this->order('research.search.stop')[$l] ?? '')) as $w) {
                $w = strtolower(trim($w));
                if ($w !== '') $stop[$l][$w] = true;
            }
        if ($lang === '') $lang = preg_match('/\p{Cyrillic}/u', $text) ? 'ru' : 'en';
        $out = [];
        foreach (preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text)) ?: [] as $w) {
            if (mb_strlen($w) < 3) continue;
            if (isset($stop[$lang][$w])) continue;
            if (!in_array($w, $out, true)) $out[] = $w;
        }
        return $out;
    }
}
