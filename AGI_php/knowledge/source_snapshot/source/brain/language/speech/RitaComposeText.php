<?php
declare(strict_types=1);

/**
 * Абзацы и связность (f9-3-2, Rita/ai-engineer/36, раздел 3.2; 08-GENERATION): готовые предложения ответа собираются
 * в абзацы — одна мысль на часть смыслового плана (главное → обоснование → подробности → оговорки → следующий шаг).
 * Между частями ставится связка по отношению (rita_discourse_link): причина, уступка, пример, вывод. Повторы
 * убираются (двойные предложения и повтор соседней связки), ритм предложений измеряется по границам rita_order
 * (discourse.rhythm), пунктуация наводится правилами (rita_discourse_punct).
 *
 * Код — только порядок и меры; слова, связки и нормы — строки Rita/kb/99-lang-compose.sql. Ответ собирается из уже
 * порождённых RitaSpeak предложений и строку мыслей не меняет: места частей берутся из _discourse_part.
 */
final class RitaComposeText
{
    private ?string $linkGen = null;
    private array $links = [];
    private ?string $punctGen = null;
    private array $punct = [];
    private ?string $orderGen = null;
    private array $cfg = [];
    private array $markers = [];

    public function __construct(private RitaMemory $mem) {}

    /** Связка между частями: точная пара сильнее общей по to_part. → array{link: string, intro: bool}|null */
    public function link(string $fromPart, string $toPart): ?array
    {
        $this->loadLinks();
        $exact = null;
        $generic = null;
        foreach ($this->links as $row) {
            if ((string)$row['to_part'] !== $toPart) continue;
            $from = (string)$row['from_part'];
            if ($from === $fromPart) { if ($exact === null) $exact = $row; }
            elseif ($from === '*') { if ($generic === null) $generic = $row; }
        }
        $row = $exact ?? $generic;
        if ($row === null) return null;
        return ['link' => (string)$row['link'], 'intro' => (int)$row['intro'] === 1];
    }

    /**
     * Разложить предложения по абзацам: части смыслового плана идут подряд, смена части открывает новый абзац.
     * @param list<array<string,mixed>> $claims утверждения плана (несут _discourse_part)
     * @param list<string> $sentences порождённые предложения в том же порядке
     * @return list<array{part: string, sentences: list<string>}>
     */
    public function paragraphs(array $claims, array $sentences): array
    {
        $out = [];
        foreach (array_values($sentences) as $i => $sentence) {
            $sentence = trim((string)$sentence);
            if ($sentence === '') continue;
            $sentence = $this->finish($sentence);
            $part = (string)($claims[$i]['_discourse_part'] ?? 'main');
            $last = count($out) - 1;
            if ($last < 0 || $out[$last]['part'] !== $part) $out[] = ['part' => $part, 'sentences' => [$sentence]];
            else $out[$last]['sentences'][] = $sentence;
        }
        return $out;
    }

    /** Убрать двойные предложения подряд (без повтора). → list<string> */
    public function dedup(array $sentences): array
    {
        $out = [];
        foreach ($sentences as $sentence) {
            $sentence = trim((string)$sentence);
            if ($sentence === '') continue;
            if ($out !== [] && $this->norm($out[count($out) - 1]) === $this->norm($sentence)) continue;
            $out[] = $sentence;
        }
        return $out;
    }

    /**
     * Мера ритма: длины предложений, средняя, самая длинная серия одной длины (short/normal/long) и укладывается ли
     * ответ в границы rita_order discourse.rhythm.
     * @return array{count: int, lengths: list<int>, avg: float, monotone: int, ok: bool}
     */
    public function rhythm(array $sentences): array
    {
        $short = (int)$this->num('discourse.rhythm', 'short_chars', 28);
        $long = (int)$this->num('discourse.rhythm', 'long_chars', 180);
        $maxMonotone = (int)$this->num('discourse.rhythm', 'max_monotone', 2);
        $maxSentences = (int)$this->num('discourse.rhythm', 'max_sentences', 8);
        $lengths = [];
        $run = 0;
        $monotone = 0;
        $shortCount = 0;
        $longCount = 0;
        $prevLen = null;
        foreach ($sentences as $sentence) {
            $len = mb_strlen(trim((string)$sentence));
            if ($len === 0) continue;
            $lengths[] = $len;
            if ($len <= $short) $shortCount++;
            if ($len >= $long) $longCount++;
            $run = $len === $prevLen ? $run + 1 : 1;
            $prevLen = $len;
            if ($run > $monotone) $monotone = $run;
        }
        $count = count($lengths);
        return [
            'count' => $count,
            'lengths' => $lengths,
            'avg' => $count === 0 ? 0.0 : round(array_sum($lengths) / $count, 1),
            'short' => $shortCount,
            'long' => $longCount,
            'monotone' => $monotone,
            'ok' => $monotone <= $maxMonotone && $count <= $maxSentences,
        ];
    }

    /** Доля повторённых слов (длиннее min_len) среди всех таких слов ответа. → float 0..1 */
    public function repeats(array $sentences): float
    {
        $minLen = max(1, (int)$this->num('discourse.repeat', 'min_len', 4));
        $seen = [];
        $total = 0;
        $dup = 0;
        foreach ($sentences as $sentence) {
            preg_match_all('/[\p{L}-]{' . $minLen . ',}/u', mb_strtolower((string)$sentence), $m);
            foreach ($m[0] as $word) {
                $total++;
                if (isset($seen[$word])) $dup++;
                $seen[$word] = true;
            }
        }
        return $total === 0 ? 0.0 : round($dup / $total, 3);
    }

    /** Навести пунктуацию правилами rita_discourse_punct (вводная запятая, двойная точка, пробелы, тире). */
    public function punctuate(string $text): string
    {
        $this->loadPunct();
        $text = (string)$text;
        foreach ($this->punct as $rule) {
            $name = (string)$rule['rule'];
            if ($name === 'intro_comma') $text = $this->introComma($text);
            elseif ($name === 'double_dot') $text = (string)preg_replace('/(?<!\.)\.\.(?!\.)/u', '.', $text);
            elseif ($name === 'space_before_punct') $text = (string)preg_replace('/\s+([,.?!:;])/u', '$1', $text);
            elseif ($name === 'dash_space') $text = (string)preg_replace('/\s*—\s*/u', ' — ', $text);
        }
        return (string)preg_replace('/[ \t]+/u', ' ', $text);
    }

    /**
     * Собрать ответ из предложений и утверждений плана: абзацы по частям, связки между частями, без повторов,
     * ритм и пунктуация. Короткий ответ (частей меньше paragraph_parts) не трогаем — связки нужны многочастному
     * ответу; абзацы разделяются пустой строкой, когда частей не меньше paragraph_parts или просит opts.
     * @param list<array<string,mixed>> $claims
     * @param list<string> $sentences
     * @param array{paragraphs?: bool} $opts
     * @return array{parts: list<string>, paragraphs: list<array>, links: array<string,string>, sentences: list<string>,
     *   rhythm: array, repeats: float, ok: bool, text: string, changed: bool}
     */
    public function flow(array $claims, array $sentences, array $opts = []): array
    {
        $paras = $this->paragraphs($claims, $sentences);
        $breakAt = (int)$this->num('discourse.compose', 'paragraph_parts', 4);
        $linkOn = count($paras) >= (int)$this->num('discourse.compose', 'link_parts', 3);
        $lines = [];
        $plain = [];
        $flat = [];
        $links = [];
        $changed = false;
        $prevPart = null;
        foreach ($paras as $para) {
            $sents = $this->dedup($para['sentences']);
            if ($sents === []) { $prevPart = $para['part']; continue; }
            if (count($sents) !== count($para['sentences'])) $changed = true;
            $plainText = implode(' ', $sents);
            $text = $plainText;
            if ($prevPart !== null && $linkOn) {
                $lk = $this->link($prevPart, $para['part']);
                if ($lk !== null && !$this->startsWith($text, $lk['link']) && !$this->marked($text)) {
                    $text = $this->prepend($text, $lk);
                    $links[$para['part']] = $lk['link'];
                    $changed = true;
                }
            }
            $lines[] = $text;
            $plain[] = $plainText;
            $flat = array_merge($flat, $sents);
            $prevPart = $para['part'];
        }
        $separator = (!empty($opts['paragraphs']) || count($lines) >= $breakAt) ? "\n\n" : ' ';
        $text = $this->punctuate(implode($separator, $lines));
        $base = $this->punctuate(implode($separator, $plain));
        $rhythm = $this->rhythm($flat);
        return [
            'parts' => array_values(array_column($paras, 'part')),
            'paragraphs' => $paras,
            'links' => $links,
            'sentences' => $flat,
            'rhythm' => $rhythm,
            'repeats' => $this->repeats($flat),
            'ok' => $rhythm['ok'] && $this->repeats($flat) <= $this->num('discourse.repeat', 'max_share', 0.34),
            'text' => $text,
            'changed' => $changed || $text !== $base,
        ];
    }

    private function prepend(string $text, array $link): string
    {
        $tail = $this->commonFirst($text) ? $this->lcFirst($text) : $text;
        return $this->cap((string)$link['link']) . ($link['intro'] ? ',' : '') . ' ' . $tail;
    }

    private function startsWith(string $text, string $link): bool
    {
        $t = mb_strtolower(trim($text));
        $l = mb_strtolower($link);
        if (!str_starts_with($t, $l)) return false;
        return mb_strlen($t) === mb_strlen($l) || preg_match('/[\p{L},]/u', mb_substr($t, mb_strlen($l), 1)) !== 1;
    }

    private function introComma(string $text): string
    {
        $this->loadLinks();
        foreach ($this->links as $row) {
            if ((int)$row['intro'] !== 1) continue;
            $word = (string)$row['link'];
            if ($word === '') continue;
            $q = preg_quote($word, '/');
            $text = (string)preg_replace('/(^|[.!?]\s+|\n)(' . $q . ')(?![\p{L},])\s+/iu', '$1$2, ', $text);
        }
        return $text;
    }

    private function commonFirst(string $text): bool
    {
        $text = ltrim($text);
        if (preg_match('/^(\p{Lu}[\p{Ll}\-]*)(?![\p{L}])/u', $text, $m) !== 1) return false;
        $word = mb_strtolower($m[1]);
        $path = __DIR__ . '/../../knowledge/lexicon/RitaWord.php';
        if (!class_exists('RitaWord') && is_file($path)) require_once $path;
        if (!class_exists('RitaWord')) return true;
        try {
            foreach ((new RitaWord($this->mem))->analyze($word) as $analysis) {
                if (($analysis['kind'] ?? 'common') === 'name') return false;
            }
        } catch (Throwable) {
            return true;
        }
        return true;
    }

    private function num(string $tbl, string $key, float $default): float
    {
        $this->loadCfg();
        $value = $this->cfg[$tbl][$key] ?? null;
        return $value === null || $value === '' || !is_numeric($value) ? $default : (float)$value;
    }

    private function norm(string $text): string
    {
        return mb_strtolower((string)preg_replace('/\s+/u', ' ', trim($text)));
    }

    private function finish(string $sentence): string
    {
        return preg_match('/[.!?…]$/u', $sentence) === 1 ? $sentence : $sentence . '.';
    }

    private function cap(string $word): string
    {
        return mb_strtoupper(mb_substr($word, 0, 1)) . mb_substr($word, 1);
    }

    private function lcFirst(string $word): string
    {
        return mb_strtolower(mb_substr($word, 0, 1)) . mb_substr($word, 1);
    }

    private function loadLinks(): void
    {
        $gen = $this->mem->tableGen('rita_discourse_link');
        if ($this->linkGen === $gen) return;
        try {
            $this->links = $this->mem->rows('SELECT from_part, to_part, n, link, intro FROM rita_discourse_link WHERE enabled = 1 ORDER BY n');
        } catch (Throwable) {
            $this->links = [];
        }
        $this->linkGen = $gen;
    }

    private function loadPunct(): void
    {
        $gen = $this->mem->tableGen('rita_discourse_punct');
        if ($this->punctGen === $gen) return;
        try {
            $this->punct = $this->mem->rows('SELECT rule, n FROM rita_discourse_punct WHERE enabled = 1 ORDER BY n');
        } catch (Throwable) {
            $this->punct = [];
        }
        $this->punctGen = $gen;
    }

    private function loadCfg(): void
    {
        $gen = $this->mem->tableGen('rita_order');
        if ($this->orderGen === $gen) return;
        $this->cfg = [];
        $this->markers = [];
        try {
            foreach ($this->mem->rows("SELECT tbl, key_name, dir FROM rita_order WHERE version = 1 AND tbl IN ('discourse.repeat', 'discourse.rhythm', 'discourse.compose', 'discourse.marker')") as $row) {
                if ((string)$row['tbl'] === 'discourse.marker') { $this->markers[mb_strtolower((string)$row['key_name'])] = true; continue; }
                $this->cfg[(string)$row['tbl']][(string)$row['key_name']] = (string)$row['dir'];
            }
        } catch (Throwable) {
            // нет строк — значения по умолчанию
        }
        $this->orderGen = $gen;
    }

    /** Предложение уже начинается со связки (зачин): своей связки не добавляем. */
    private function marked(string $text): bool
    {
        $this->loadCfg();
        if ($this->markers === []) return false;
        $first = preg_split('/[\s,;:]+/u', mb_strtolower(ltrim($text)), 2)[0] ?? '';
        return $first !== '' && isset($this->markers[$first]);
    }
}
