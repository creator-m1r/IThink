<?php
declare(strict_types=1);

/**
 * Разбор незнакомого слова по морфемам и аналогии парадигмы (Ф9-L1, f9-1-1): приставки, корень и суффиксы берутся из
 * данных rita_affix и rita_root, готовая словообразовательная связь — из rita_deriv; склонение неизвестного
 * существительного угадывается по образцу похожих слов (RitaWord::guessLemma — парадигма, род, падеж). Каждому разбору
 * — уверенность из накопленных признаков (знакомая связь, найденный корень, известный аффикс, вес парадигмы): догадка
 * без опоры и догадка по готовой связи не равны.
 *
 * Слова языка в коде нет: аффиксы, корни и значения — строки SQL. Модуль только держит порядок разбора и счёт опоры.
 */
final class RitaMorphGuess
{
    /** @var array<string, array{affix: string, meaning: string}> приставки по основе без дефиса */
    private array $prefixes = [];
    /** @var array<string, array{affix: string, meaning: string}> суффиксы по основе без дефиса */
    private array $suffixes = [];
    /** @var array<string, array{affix: string, meaning: string}> приставки, стоящие в начале слова (аффикс кончается дефисом) */
    private array $wordPrefixes = [];
    /** @var array<string, array{affix: string, meaning: string}> суффиксы, стоящие в конце слова (аффикс начинается дефисом и им не кончается) */
    private array $wordSuffixes = [];
    /** @var array<string, string> корень (без дефиса) → значение */
    private array $roots = [];
    /** @var array<string, array{0: string, 1: string, 2: string}> производное → [основа, аффикс, модель] */
    private array $deriv = [];
    /** @var array<string, string> модель словообразования → русское название */
    private array $models = [];

    public function __construct(private RitaMemory $mem, private RitaWord $word)
    {
        foreach ($this->mem->rows('SELECT affix, kind, meaning FROM rita_affix') as $r) {
            $surface = trim((string)$r['affix'], '-');
            if ($surface === '') continue;
            $entry = ['affix' => (string)$r['affix'], 'meaning' => (string)$r['meaning']];
            if ((string)$r['kind'] === 'prefix') {
                $this->prefixes[$surface] = $entry;
                // Приставка стоит в начале слова, если её запись кончается дефисом («пере-»); «-ся» — постфикс, не сюда.
                if (str_ends_with((string)$r['affix'], '-') && !str_starts_with((string)$r['affix'], '-')) $this->wordPrefixes[$surface] = $entry;
            } elseif ((string)$r['kind'] === 'suffix') {
                $this->suffixes[$surface] = $entry;
                // Словообразующий суффикс в конце слова: запись начинается дефисом и им не кончается («-ние», «-ость»);
                // «-и-», «-овк-» — основы внутри слова и словом не заканчиваются.
                if (str_starts_with((string)$r['affix'], '-') && !str_ends_with((string)$r['affix'], '-')) $this->wordSuffixes[$surface] = $entry;
            }
        }
        foreach ($this->mem->rows('SELECT root, meaning FROM rita_root') as $r) {
            $surface = trim((string)$r['root'], '-');
            if ($surface !== '') $this->roots[$surface] = (string)$r['meaning'];
        }
        foreach ($this->mem->rows('SELECT derived, base, affix, model FROM rita_deriv') as $r)
            $this->deriv[(string)$r['derived']] = [(string)$r['base'], (string)$r['affix'], (string)$r['model']];
        foreach ($this->mem->rows('SELECT id, title_ru FROM rita_wf_model') as $r) $this->models[(string)$r['id']] = (string)$r['title_ru'];
    }

    /**
     * Догадка о незнакомом слове: аналогия парадигмы (лемма, часть речи, парадигма, падеж) и морфемный разбор.
     * Уверенность — сумма опор. Нет ни парадигмы, ни морфем — null (честно: сказать нечего). Известное слово не
     * разбирается здесь (его ведёт RitaMorphAnalysis через RitaWord::analyze).
     * @return ?array{lemma: ?string, pos: ?string, paradigm: ?string, gram: string, guess: bool, confidence: float, morphemes: list<array<string, mixed>>, signals: list<string>}
     */
    public function guess(string $word): ?array
    {
        $w = RitaWord::norm($word);
        if ($w === '' || $this->word->analyze($w) !== []) return null;

        $mor = $this->morphemes($word);
        $read = $this->word->guessLemma($w);
        if ($read === null && $mor === null) return null;

        $conf = 0.0;
        $signals = [];
        if ($read !== null) {
            $conf += 0.3;
            if ((int)($read['weight'] ?? 0) > 0) { $conf += 0.2; $signals[] = 'paradigm_weight'; }
            else { $conf += 0.05; $signals[] = 'paradigm_tail'; }
            if (!empty($read['like'])) $signals[] = 'like:' . (string)$read['like'];
        }
        if ($mor !== null) {
            if (($mor['base'] ?? null) !== null && ($mor['model'] ?? null) !== null) { $conf += 0.35; $signals[] = 'deriv'; }
            foreach ($mor['parts'] as $p) {
                if ($p['kind'] === 'root' && $p['meaning'] !== null) { $conf += 0.15; $signals[] = 'root'; break; }
            }
            foreach ($mor['parts'] as $p) if ($p['kind'] === 'prefix') { $conf += 0.05; $signals[] = 'prefix'; break; }
            foreach ($mor['parts'] as $p) if ($p['kind'] === 'suffix') { $conf += 0.05; $signals[] = 'suffix'; break; }
        }
        $conf = min(0.95, max(0.05, $conf));

        return [
            'lemma' => $read['lemma'] ?? null,
            'pos' => $read === null ? null : 'NOUN',
            'paradigm' => $read['paradigm'] ?? null,
            'gram' => (string)($read['gram'] ?? ''),
            'guess' => true,
            'confidence' => $conf,
            'morphemes' => $mor['parts'] ?? [],
            'signals' => $signals,
        ];
    }

    /**
     * Морфемный разбор: готовая связь rita_deriv (основа, аффикс, модель) или членение на известную приставку,
     * корень и суффикс. → { base, affix, model, model_title, parts } или null, если ни одной морфемы не узнано.
     * @return ?array{base: ?string, affix: ?string, model: ?string, model_title: ?string, parts: list<array<string, mixed>>}
     */
    public function morphemes(string $word): ?array
    {
        $w = RitaWord::norm($word);
        if (isset($this->deriv[$w])) {
            [$base, $affix, $model] = $this->deriv[$w];
            return ['base' => $base, 'affix' => $affix, 'model' => $model, 'model_title' => $this->models[$model] ?? null,
                'parts' => $this->derivParts($base, $affix)];
        }
        $parts = [];
        $known = false;
        $rest = $w;
        $prefix = $this->longest($rest, $this->wordPrefixes, true);
        if ($prefix !== null) $rest = mb_substr($rest, mb_strlen($prefix['surface']));
        $suffix = $this->longest($rest, $this->wordSuffixes, false);
        $body = $suffix === null ? $rest : mb_substr($rest, 0, mb_strlen($rest) - mb_strlen($suffix['surface']));
        $root = $this->rootIn($body);
        if ($root !== null) {
            // Приставка признаётся морфемой только вместе с найденным корнем: «пере-» + «грев», а не случайное «о-» + «порник».
            if ($prefix !== null) {
                $parts[] = ['kind' => 'prefix', 'text' => $prefix['surface'], 'affix' => $prefix['entry']['affix'], 'meaning' => $prefix['entry']['meaning']];
                $known = true;
            }
            $at = mb_strpos($body, $root['surface']);
            $left = $at === false ? '' : mb_substr($body, 0, $at);
            $right = $at === false ? $body : mb_substr($body, $at + mb_strlen($root['surface']));
            if ($left !== '') $parts[] = ['kind' => 'part', 'text' => $left, 'affix' => null, 'meaning' => null];
            $parts[] = ['kind' => 'root', 'text' => $root['surface'], 'affix' => null, 'meaning' => $root['meaning']];
            if ($right !== '') $parts[] = ['kind' => 'part', 'text' => $right, 'affix' => null, 'meaning' => null];
            $known = true;
        } else {
            // Корня нет: вся середина (со «снятой» приставкой обратно) — неизвестная часть; приставку не выделяем.
            $chunk = ($prefix !== null ? $prefix['surface'] : '') . $body;
            if ($chunk !== '') $parts[] = ['kind' => 'part', 'text' => $chunk, 'affix' => null, 'meaning' => null];
        }
        if ($suffix !== null) {
            $parts[] = ['kind' => 'suffix', 'text' => $suffix['surface'], 'affix' => $suffix['entry']['affix'], 'meaning' => $suffix['entry']['meaning']];
            $known = true;
        }
        if (!$known) return null;
        return ['base' => null, 'affix' => null, 'model' => null, 'model_title' => null, 'parts' => $parts];
    }

    /** Морфемы готовой связи: приставка перед основой или суффикс после неё — по записи аффикса. */
    private function derivParts(string $base, string $affix): array
    {
        $parts = [];
        $bare = trim($affix, '-');
        if ($bare !== '' && str_ends_with($affix, '-') && !str_starts_with($affix, '-')) {
            $parts[] = ['kind' => 'prefix', 'text' => $bare, 'affix' => $affix, 'meaning' => $this->prefixes[$bare]['meaning'] ?? null];
        }
        $parts[] = ['kind' => 'base', 'text' => $base, 'affix' => null, 'meaning' => null];
        if ($bare !== '' && str_starts_with($affix, '-')) {
            $parts[] = ['kind' => 'suffix', 'text' => $bare, 'affix' => $affix, 'meaning' => $this->suffixes[$bare]['meaning'] ?? null];
        }
        return $parts;
    }

    /**
     * Самая длинная морфема, которой слово начинается (prefix) или кончается (иначе), из таблицы основ.
     * @param array<string, array{affix: string, meaning: string}> $table
     * @return ?array{surface: string, entry: array{affix: string, meaning: string}}
     */
    private function longest(string $text, array $table, bool $atStart): ?array
    {
        $best = null; $bestLen = 0;
        foreach ($table as $surface => $entry) {
            $len = mb_strlen($surface);
            if ($len <= $bestLen || $len > mb_strlen($text)) continue;
            $match = $atStart ? str_starts_with($text, $surface) : str_ends_with($text, $surface);
            if ($match) { $best = ['surface' => $surface, 'entry' => $entry]; $bestLen = $len; }
        }
        return $best;
    }

    /** Самый длинный известный корень, встречающийся в основе (предпочтение — корню у начала). @return ?array{surface: string, meaning: string} */
    private function rootIn(string $body): ?array
    {
        $best = null; $bestLen = 0; $bestAt = PHP_INT_MAX;
        foreach ($this->roots as $surface => $meaning) {
            $len = mb_strlen($surface);
            $at = mb_strpos($body, $surface);
            if ($at === false) continue;
            if ($len > $bestLen || ($len === $bestLen && $at < $bestAt)) { $best = ['surface' => $surface, 'meaning' => $meaning]; $bestLen = $len; $bestAt = $at; }
        }
        return $best;
    }
}
