<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMorphGuess.php';
require_once __DIR__ . '/RitaMorphWordForm.php';
require_once __DIR__ . '/RitaNormalize.php';

/**
 * Полный морфологический разбор слова (Ф9-L1, f9-1-1): лемма, часть речи, все граммемы с русскими названиями,
 * ударение; незнакомое слово разбирается по морфемам и аналогии парадигмы (RitaMorphGuess) с пометкой guess и
 * уверенностью.
 *
 * Устройство — код есть порядок, а слова и числа — строки SQL (Rita/kb/99-lang-word.sql):
 *   - разбор словоформы даёт RitaWord::analyze (ядро словаря: основа + окончание → лемма, часть речи, граммема);
 *   - граммема-код раскладывается на категории (падеж, число, род, лицо, время, вид, залог, наклонение, степень,
 *     одушевлённость, особая форма) правилами этого модуля, а русские названия категорий и значений берутся из
 *     rita_gram_cat и rita_gram_value;
 *   - ударение слова — из rita_stress (номер ударной гласной леммы), для незнакомого слова — догадка по rita_stress_rule
 *     и по аналогии с известными словами того же конца;
 *   - ударный знак ставится на словоформу сочетающимся знаком ударения (U+0301), форма его не содержит.
 *
 * Данные-таблицы rita_gram_cat, rita_gram_value, rita_letter, rita_stress, rita_stress_rule — знание, а не выученное в
 * разговоре: читаются один раз при создании модуля (меняются только вместе со сборкой базы).
 */
final class RitaMorphAnalysis
{
    /** @var array<string, string> категория → русское название */
    private array $cats = [];
    /** @var array<string, string> «категория|код» → русское название значения */
    private array $vals = [];
    /** @var array<string, bool> буква → гласная ли она */
    private array $vowel = [];
    /** @var array<string, int> лемма → номер ударной гласной */
    private array $stress = [];
    /** @var list<array<string, mixed>> правила догадки об ударении (по концу слова) */
    private array $stressRules = [];
    /** @var array<string, string> часть речи → русское название */
    private array $pos = [];
    /** @var array<string, string> парадигма → русское название */
    private array $paradigm = [];
    /** @var array<string, array{aspect: ?string, trans: ?int}> признаки леммы (вид, переходность) */
    private array $lemmaMeta = [];
    private RitaMorphGuess $guesser;
    private RitaMorphWordForm $wordForm;
    private RitaNormalize $normalize;

    public function __construct(private RitaMemory $mem, private RitaWord $word)
    {
        foreach ($this->mem->rows('SELECT cat, title_ru FROM rita_gram_cat') as $r) $this->cats[(string)$r['cat']] = (string)$r['title_ru'];
        foreach ($this->mem->rows('SELECT cat, code, title_ru FROM rita_gram_value') as $r) $this->vals[$r['cat'] . '|' . $r['code']] = (string)$r['title_ru'];
        foreach ($this->mem->rows('SELECT letter, kind FROM rita_letter') as $r) $this->vowel[(string)$r['letter']] = ((string)$r['kind'] === 'vowel');
        foreach ($this->mem->rows('SELECT lemma, vowel FROM rita_stress') as $r) $this->stress[(string)$r['lemma']] = (int)$r['vowel'];
        foreach ($this->mem->rows('SELECT tail, vowel_from_end, confidence FROM rita_stress_rule ORDER BY length(tail) DESC') as $r)
            $this->stressRules[] = ['tail' => (string)$r['tail'], 'from_end' => (int)$r['vowel_from_end'], 'confidence' => (float)$r['confidence']];
        foreach ($this->mem->rows('SELECT code, title_ru FROM rita_pos') as $r) $this->pos[(string)$r['code']] = (string)$r['title_ru'];
        foreach ($this->mem->rows('SELECT id, title_ru FROM rita_paradigm') as $r) $this->paradigm[(string)$r['id']] = (string)$r['title_ru'];
        $this->guesser = new RitaMorphGuess($this->mem, $this->word);
        $this->wordForm = new RitaMorphWordForm($this->mem, $this->word);
        $this->normalize = new RitaNormalize($this->mem, $this->word);
    }

    /**
     * Полный разбор: { schema, word, found, lemma, best, guess, confidence, readings, normalized, fixed_from }.
     * readings — список разборов в порядке словаря; у каждого лемма, часть речи (код и название), парадигма (код и
     * название), граммема (код), граммемы категориями (код и русское название), статус, пометка guess, уверенность и
     * ударение. Незнакомое слово — один разбор-догадка (guess = true), либо found = false без разборов.
     * Незнакомое слово сперва нормализуется (RitaNormalize: опечатки, латиница, разговорная форма): разбор ведётся по
     * исправленной записи (`normalized`), а каждая правка честно лежит в `fixed_from`, поле `word` остаётся исходным.
     */
    public function analyze(string $word): array
    {
        $raw = trim($word);
        $fixed = $raw;
        $fixes = [];
        if ($raw !== '' && $this->word->analyze($raw) === []) {
            $n = $this->normalize->word($raw);
            if ($n['changed']) { $fixed = (string)$n['fixed']; $fixes = $n['fixed_from']; }
        }
        $readings = [];
        foreach ($this->word->analyze($fixed) as $a) $readings[] = $this->reading($a, $fixed);

        $guessed = false;
        if ($readings === []) {
            $g = $this->guesser->guess($fixed);
            if ($g !== null) { $readings[] = $this->guessReading($g, $fixed); $guessed = true; }
        }
        $best = 0;
        if ($readings !== []) {
            // Лучшим считается самый уверенный разбор; при равенстве — первый (порядок словаря).
            foreach ($readings as $i => $r) if (($r['confidence'] ?? 0) > ($readings[$best]['confidence'] ?? 0)) $best = $i;
        }
        $b = $readings[$best] ?? null;
        return [
            'schema' => 'rita-morph/1',
            'word' => $raw,
            'normalized' => $fixed,
            'fixed_from' => $fixes,
            'found' => $readings !== [],
            'lemma' => $b['lemma'] ?? null,
            'best' => $b === null ? -1 : $best,
            'guess' => $guessed,
            'confidence' => $b['confidence'] ?? 0.0,
            'readings' => $readings,
        ];
    }

    /** Разбор известного слова: граммемы, названия, ударение, уверенность по статусу разбора. */
    private function reading(array $a, string $word): array
    {
        $lemma = (string)$a['lemma'];
        $gram = (string)$a['gram'];
        $meta = $this->lemmaMeta($lemma);
        $grammemes = $this->grammemes($gram, (string)$a['pos'], $a, $meta);
        $status = (string)($a['status'] ?? 'kb');
        $conf = match ($status) {
            'kb', 'lex' => 1.0,
            'rule', 'participle', 'gerund', 'prep_variant' => 0.9,
            'guess' => 0.6,
            default => 0.85,
        };
        return [
            'lemma' => $lemma,
            'pos' => (string)$a['pos'],
            'pos_title' => $this->pos[(string)$a['pos']] ?? null,
            'paradigm' => $a['paradigm'] ?? null,
            'paradigm_title' => isset($a['paradigm']) ? ($this->paradigm[(string)$a['paradigm']] ?? null) : null,
            'gram' => $gram,
            'grammemes' => $grammemes,
            'grammemes_ru' => $this->titles($grammemes),
            'status' => $status,
            'guess' => $status === 'guess',
            'confidence' => $conf,
            'stress' => $this->stressFor($word, $lemma),
        ];
    }

    /** Словообразование слова (Ф9-L1, f9-1-2): значение производного из корня и аффиксов по правилам rita_wf_rule. */
    public function wordForm(string $word): ?array
    {
        return $this->wordForm->derive($word);
    }

    /** Разбор-догадка незнакомого слова: морфемы, аналогия парадигмы, уверенность из RitaMorphGuess. */
    private function guessReading(array $g, string $word): array
    {
        $gram = (string)($g['gram'] ?? '');
        $grammemes = $this->grammemes($gram, (string)$g['pos'], $g, ['aspect' => null, 'trans' => null]);
        return [
            'lemma' => $g['lemma'],
            'pos' => $g['pos'],
            'pos_title' => $this->pos[(string)$g['pos']] ?? null,
            'paradigm' => $g['paradigm'] ?? null,
            'paradigm_title' => isset($g['paradigm']) ? ($this->paradigm[(string)$g['paradigm']] ?? null) : null,
            'gram' => $gram,
            'grammemes' => $grammemes,
            'grammemes_ru' => $this->titles($grammemes),
            'status' => 'guess',
            'guess' => true,
            'confidence' => (float)($g['confidence'] ?? 0.3),
            'morphemes' => $g['morphemes'] ?? [],
            'signals' => $g['signals'] ?? [],
            'derivation' => $this->wordForm->derive($word),
            'stress' => $this->stressFor($word, (string)$g['lemma']),
        ];
    }

    /**
     * Раскладка граммема-кода на категории. gram — код формы (nom_sg, nom_sg_m, 1s, past_f, inf, comp, short_m …);
     * pos и разбор дают род и одушевлённость; meta леммы — вид и переходность глагола.
     * @return array<string, string>
     */
    public function grammemes(string $gram, string $pos, array $reading, array $meta): array
    {
        $out = [];
        foreach ($gram === '' ? [] : explode('_', $gram) as $tok) {
            if (preg_match('/^([123])([sp])$/', $tok, $m)) { $out['person'] = $m[1]; $out['number'] = $m[2] === 's' ? 'sg' : 'pl'; continue; }
            switch ($tok) {
                case 'nom': case 'gen': case 'dat': case 'acc': case 'ins': case 'prep': case 'loc': case 'voc': $out['case'] = $tok; break;
                case 'sg': case 'pl': $out['number'] = $tok; break;
                case 'm': case 'f': case 'n': $out['gender'] = $tok; break;
                case 'past': case 'present': case 'future': $out['tense'] = $tok; break;
                case 'perf': case 'imperf': $out['aspect'] = $tok; break;
                case 'imper': $out['mood'] = 'imper'; break;
                case 'indic': $out['mood'] = 'indic'; break;
                case 'act': case 'pass': $out['voice'] = $tok; break;
                case 'comp': case 'sup': case 'pos': $out['degree'] = $tok; break;
                case 'anim': case 'inan': $out['animacy'] = $tok; break;
                case 'inf': case 'ger': case 'short': case 'full': case 'inv': $out['form'] = $tok; break;
                case 'part': $out['form'] = 'part'; break;
            }
        }
        if ($pos === 'NOUN' || $pos === 'ADJ' || $pos === 'PRON') {
            if (!isset($out['gender']) && in_array($reading['gender'] ?? null, ['m', 'f', 'n'], true)) $out['gender'] = (string)$reading['gender'];
        }
        if ($pos === 'NOUN') $out['animacy'] ??= ((int)($reading['anim'] ?? 0) === 1 ? 'anim' : 'inan');
        if ($pos === 'VERB') {
            if (isset($meta['aspect']) && in_array($meta['aspect'], ['perf', 'imperf'], true)) $out['aspect'] ??= (string)$meta['aspect'];
            // Изъявительное наклонение — у личной формы и прошедшего времени, если наклонение не повелительное.
            if (!isset($out['mood']) && (isset($out['person']) || in_array($out['tense'] ?? '', ['past', 'present', 'future'], true))) $out['mood'] = 'indic';
        }
        if ($pos === 'ADJ' && !isset($out['form'])) $out['form'] = str_starts_with($gram, 'short') ? 'short' : 'full';
        return $out;
    }

    /**
     * Русские названия граммем: категория → название значения. Пустое название честно опускается.
     * @param array<string, string> $grammemes
     * @return array<string, string>
     */
    public function titles(array $grammemes): array
    {
        $out = [];
        foreach ($grammemes as $cat => $code) {
            $title = $this->vals[$cat . '|' . $code] ?? null;
            if ($title !== null) $out[$cat] = $title;
        }
        return $out;
    }

    /** Русские названия категорий граммем — для подписи разбора. */
    public function catTitle(string $cat): ?string { return $this->cats[$cat] ?? null; }

    /**
     * Ударение словоформы: { vowel, accented, source, confidence }. Лемма — из rita_stress (source dict); нет —
     * догадка по правилу конца (rule) или по аналогии с известными словами того же конца (analogy). Нет данных —
     * null: лучше честное «ударение неизвестно», чем выдуманное.
     */
    public function stressFor(string $word, string $lemma): ?array
    {
        $hit = $this->stress[$lemma] ?? null;
        $src = 'dict';
        $conf = 1.0;
        if ($hit === null) { $hit = $this->stressGuess($word); $src = $hit === null ? '' : 'rule'; $conf = (float)($this->stressGuessConf($word) ?? 0.0); }
        if ($hit === null || $hit < 1) return null;
        return ['vowel' => $hit, 'accented' => $this->accent($word, $hit), 'source' => $src, 'confidence' => $conf];
    }

    /** Номер ударной гласной незнакомого слова: сначала правило конца, затем аналогия по известным словам того же конца. */
    public function stressGuess(string $word): ?int
    {
        $w = RitaWord::norm($word);
        foreach ($this->stressRules as $r) if (str_ends_with($w, $r['tail'])) {
            $n = $this->vowelCount($w);
            $pos = $n - $r['from_end'] + 1;
            if ($pos >= 1) return $pos;
        }
        return $this->stressByAnalogy($w);
    }

    /** Уверенность догадки об ударении: правило — из строки, аналогия — доля совпадения по концу. */
    private function stressGuessConf(string $word): ?float
    {
        $w = RitaWord::norm($word);
        foreach ($this->stressRules as $r) if (str_ends_with($w, $r['tail'])) return $r['confidence'];
        $a = $this->stressByAnalogy($w);
        return $a === null ? null : 0.5;
    }

    /** Ударение по аналогии: у известных слов того же конца (три последние буквы) — самый частый номер гласной с конца. */
    private function stressByAnalogy(string $word): ?int
    {
        $w = RitaWord::norm($word);
        if (mb_strlen($w) < 4) return null;
        $tail = mb_substr($w, -3);
        $best = null; $bestN = 0; $tally = [];
        foreach ($this->stress as $lemma => $vowel) {
            if (!str_ends_with($lemma, $tail)) continue;
            $n = $this->vowelCount($lemma);
            $fromEnd = $n - $vowel + 1;
            if ($fromEnd < 1) continue;
            $tally[$fromEnd] = ($tally[$fromEnd] ?? 0) + 1;
            if ($tally[$fromEnd] > $bestN) { $bestN = $tally[$fromEnd]; $best = $fromEnd; }
        }
        if ($best === null || $bestN < 2) return null;
        $n = $this->vowelCount($w);
        $pos = $n - $best + 1;
        return $pos >= 1 ? $pos : null;
    }

    /** Расставить знак ударения (сочетающийся U+0301) после n-й гласной; гласной не хватает — после последней. */
    public function accent(string $word, int $vowel): string
    {
        $chars = mb_str_split($word);
        $seen = 0; $at = -1;
        foreach ($chars as $i => $ch) if ($this->isVowel($ch)) { $seen++; if ($seen === $vowel) { $at = $i; break; } }
        if ($at < 0) return $word;
        return implode('', array_slice($chars, 0, $at + 1)) . mb_chr(0x0301) . implode('', array_slice($chars, $at + 1));
    }

    /** Число гласных букв в слове. */
    public function vowelCount(string $word): int
    {
        $n = 0;
        foreach (mb_str_split(RitaWord::norm($word)) as $ch) if ($this->isVowel($ch)) $n++;
        return $n;
    }

    private function isVowel(string $ch): bool { return $this->vowel[$ch] ?? false; }

    /** Признаки леммы (вид, переходность) из rita_lemma; нет леммы — пусто. */
    private function lemmaMeta(string $lemma): array
    {
        if (!array_key_exists($lemma, $this->lemmaMeta)) {
            $r = $this->mem->rows('SELECT aspect, trans FROM rita_lemma WHERE lemma = ?', [$lemma]);
            $this->lemmaMeta[$lemma] = $r === [] ? ['aspect' => null, 'trans' => null]
                : ['aspect' => $r[0]['aspect'], 'trans' => $r[0]['trans']];
        }
        return $this->lemmaMeta[$lemma];
    }
}
