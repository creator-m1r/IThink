<?php
declare(strict_types=1);

/**
 * Слово как конструкция (04-WORD): разбор словоформы и построение формы по лемме и граммеме.
 *
 * Данные — только из памяти: rita_lemma (+ кандидаты rita_lemma_cand), rita_ending, rita_spelling,
 * rita_wordform_exception, rita_sense. Алгоритм склеивает основу и окончание, применяет правила правописания
 * по порядку и заменяет форму исключением, если оно записано. Возвратный постфикс -ся/-сь снимается до склейки и
 * возвращается после. Винительный одушевлённых берётся из родительного. Разбор — обратный индекс тех же форм,
 * поэтому всё, что Рита умеет сказать, она умеет и прочитать (обратная проверка, 08-GENERATION).
 */
final class RitaWord
{
    /** @var array<string, array<string, mixed>> */
    private array $lemmas = [];
    /** @var array<string, array<string, string>> парадигма → gram → окончание */
    private array $endings = [];
    /** @var list<array<string, mixed>> */
    private array $spelling = [];
    /** @var array<string, array<string, string>> */
    private array $exceptions = [];
    /** @var array<string, list<array<string, mixed>>> */
    private array $senses = [];
    /** @var array<string, list<array<string, mixed>>>|null */
    private ?array $index = null;
    /** @var array<string, list<array{0: string, 1: string}>>|null большой словарь: окончание без ё → [парадигма, граммема] */
    private ?array $lexEnd = null;
    /** @var array<string, list<array<string, mixed>>> разборы большого словаря, уже найденные */
    private array $lexCache = [];
    private ?array $partRules = null;
    private array $partParadigm = [];
    /** @var ?array<string, array{0: int, 1: string}> парадигма существительного → [слов в словаре, частый род] */
    private ?array $paradigmWeight = null;
    /** @var ?array<string, int> «парадигма|две последние буквы основы» → сколько таких слов в словаре */
    private ?array $paradigmTail = null;

    public function __construct(private RitaMemory $mem)
    {
        foreach ($mem->rows('SELECT * FROM rita_lemma ORDER BY lemma') as $r) $this->lemmas[$r['lemma']] = $r + ['status' => 'kb'];
        foreach ($mem->rows('SELECT * FROM rita_lemma_cand ORDER BY lemma') as $r) {
            if (!isset($this->lemmas[$r['lemma']])) $this->lemmas[$r['lemma']] = $r + ['stem' => '', 'stem_past' => null];
        }
        foreach ($mem->rows('SELECT paradigm, gram, ending FROM rita_ending ORDER BY paradigm, gram') as $r) {
            $this->endings[$r['paradigm']][$r['gram']] = (string)$r['ending'];
        }
        $this->spelling = $mem->rows('SELECT * FROM rita_spelling ORDER BY n');
        foreach ($mem->rows('SELECT * FROM rita_wordform_exception ORDER BY lemma, gram') as $r) $this->exceptions[$r['lemma']][$r['gram']] = $r['form'];
        $this->kbExceptions = $this->exceptions;   // для разбора — только исключения базы, не выученные на лету
        foreach ($mem->rows('SELECT * FROM rita_sense ORDER BY lemma, n') as $r) $this->senses[$r['lemma']][] = $r;
        $this->own = array_fill_keys(array_keys($this->lemmas), true);
        $this->indexKey();
    }

    /** Строка леммы: свой словарь, кандидаты, затем большой словарь Rita/lex (статус lex). */
    public function lemma(string $lemma): ?array
    {
        if (isset($this->lemmas[$lemma])) return $this->lemmas[$lemma];
        $lex = $this->lexRow($lemma);
        // Причастие вне словаря («всасывающий») — лемма по правилу причастий: склоняется по образцу того же суффикса (Т6).
        if ($lex === null) foreach ($this->participle(self::norm($lemma)) as $a) {
            if ($a['lemma'] !== $lemma || $a['gram'] !== 'nom_sg_m') continue;
            $lex = ['lemma' => $lemma, 'pos' => 'ADJ', 'paradigm' => $a['paradigm'], 'stem' => $a['stem'], 'stem_past' => null, 'gender' => null, 'anim' => 0, 'status' => 'lex', 'kind' => 'common'];
            break;
        }
        // Незнакомое прилагательное в начальной форме («созревательный») — склонение по образцу догадки.
        if ($lex === null && preg_match('/(ый|ий|ой)$/u', $lemma)) foreach ($this->guessAdjective(self::norm($lemma)) as $a) {
            if ($a['gram'] !== 'nom_sg_m' || $a['lemma'] !== self::norm($lemma)) continue;
            // Основа — из записанной леммы (с «ё»): «четырёхзвенного», а не «четырехзвенного».
            $lex = ['lemma' => $lemma, 'pos' => 'ADJ', 'paradigm' => $a['paradigm'], 'stem' => mb_substr($lemma, 0, mb_strlen((string)$a['stem'])), 'stem_past' => null, 'gender' => null, 'anim' => 0, 'status' => 'lex', 'kind' => 'common'];
            break;
        }
        if ($lex !== null) $this->lemmas[$lemma] = $lex;
        return $lex;
    }

    /** Лемма большого словаря: начальная форма с этим словом. */
    private function lexRow(string $lemma): ?array
    {
        foreach ($this->lexAnalyze(self::norm($lemma)) as $a) {
            if ($a['lemma'] === $lemma && in_array($a['gram'], ['nom_sg', 'nom_sg_m', 'inf', 'inv', 'nom_pl'], true)) {
                return ['lemma' => $lemma, 'pos' => $a['pos'], 'paradigm' => $a['paradigm'], 'stem' => $a['stem'],
                    'stem_past' => null, 'gender' => $a['gender'], 'anim' => $a['anim'], 'status' => 'lex', 'kind' => $a['kind']];
            }
        }
        return null;
    }

    /** @return list<array<string, mixed>> значения слова по порядку n */
    public function senses(string $lemma): array { return $this->senses[$lemma] ?? []; }

    /** Первая лемма, у которой есть значение с этим понятием (для речи). */
    public function lemmaOf(string $concept): ?string
    {
        foreach ($this->senses as $lemma => $rows) foreach ($rows as $r) if ($r['concept'] === $concept && (int)$r['n'] === 1) return (string)$lemma;
        return null;
    }

    /** Вещественное слово (мёд, трава, сено): в перечне не ставится во множественное число. */
    public function isMass(string $lemma): bool { return isset($this->exceptions[$lemma]['mass']); }

    /** Предлог места при слове: «на заводе», «на кухне» — у таких слов отметка prep_on; иначе «в». */
    public function placePrep(string $lemma): string { return isset($this->exceptions[$lemma]['prep_on']) ? 'на' : 'в'; }

    /** Форма леммы по граммеме или null, если у парадигмы такой формы нет. */
    public function inflect(string $lemma, string $gram): ?string
    {
        $row = $this->lemma($lemma);
        if ($row === null) return null;
        if (isset($this->exceptions[$lemma][$gram])) return $this->exceptions[$lemma][$gram];
        // Местный падеж («в лесу», «на берегу»): своя форма — из исключений, иначе совпадает с предложным («в доме»).
        if (str_starts_with($gram, 'loc_')) return $this->inflect($lemma, 'prep_' . substr($gram, 4));
        if (($row['status'] ?? '') === 'lex') {
            // Большой словарь: основа и окончания записаны точно, без правил склейки.
            $this->lexEndings();
            if ($gram === 'inf' && $row['pos'] === 'VERB') return $lemma;
            // Винительный одушевлённого — как родительный; у мужского рода на «-а», «-я» («папу», «дядю», «Петю») своя форма:
            // признак — окончание винительного отличается от именительного.
            $pe = $this->endings[$row['paradigm']] ?? [];
            $ownAcc = isset($pe['acc_sg'], $pe['nom_sg']) && $pe['acc_sg'] !== $pe['nom_sg'];
            if ($row['pos'] === 'NOUN' && (int)$row['anim'] === 1 && ($gram === 'acc_pl' || ($gram === 'acc_sg' && $row['gender'] === 'm' && !$ownAcc))) {
                $gram = $gram === 'acc_pl' ? 'gen_pl' : 'gen_sg';
            }
            $e = $this->endings[$row['paradigm']][$gram] ?? null;
            return $e === null ? null : $row['stem'] . $e;
        }
        if ($gram === 'inf' && $row['pos'] === 'VERB') return $lemma;   // начальная форма глагола и есть инфинитив
        // Глагол малого словаря, записанный по общему образцу, а в большом — с точными формами («резать — режут», а не
        // «резают»): спряжение — по большому.
        if ($row['pos'] === 'VERB' && ($lex = $this->lexRow($lemma)) !== null && $lex['pos'] === 'VERB') {
            $this->lexEndings();
            $e = $this->endings[$lex['paradigm']][$gram] ?? null;
            if ($e !== null) return $lex['stem'] . $e;
        }
        // Существительное малого словаря — тоже по большому, где формы точные («камня», а не «каменьа»; «продавцом»).
        if ($row['pos'] === 'NOUN' && $gram !== 'nom_sg' && ($lex = $this->lexRow($lemma)) !== null && $lex['pos'] === 'NOUN'
            && ($lex['gender'] ?? null) === ($row['gender'] ?? $lex['gender'] ?? null)) {
            $this->lexEndings();
            $end = $this->endings[$lex['paradigm']] ?? [];
            $anim = (int)($row['anim'] ?? 0) === 1;   // одушевлённость — по малому словарю: в большом «язык», «робот» встречаются одушевлёнными омонимами
            $g = $gram;
            $ownAcc = isset($end['acc_sg'], $end['nom_sg']) && $end['acc_sg'] !== $end['nom_sg'];   // «папу», «дядю»
            if ($anim && ($g === 'acc_pl' || ($g === 'acc_sg' && $lex['gender'] === 'm' && !$ownAcc))) $g = $g === 'acc_pl' ? 'gen_pl' : 'gen_sg';
            // Винительный неодушевлённого мужского и среднего — сама лемма («тушить огонь»); несклоняемый омоним («соль» —
            // нота) не образец.
            $indecl = ($end['gen_sg'] ?? null) === ($end['nom_sg'] ?? null) && ($end['dat_sg'] ?? null) === ($end['nom_sg'] ?? null);
            if (!($g === 'acc_sg' && !$anim && in_array($lex['gender'], ['m', 'n'], true)) && !$indecl && isset($end[$g])) return $lex['stem'] . $end[$g];
        }
        $endings = $this->endings[$row['paradigm']] ?? [];
        $pos = (string)$row['pos'];

        if ($pos === 'NOUN' && (int)($row['anim'] ?? 0) === 0) {
            // Винительный неодушевлённых совпадает с именительным: во множественном всегда, в единственном — у мужского и
            // среднего рода (вижу стол, слово, столы); у женского — своё окончание (вижу полку).
            if ($gram === 'acc_pl') return $this->inflect($lemma, 'nom_pl');
            if ($gram === 'acc_sg' && in_array($row['gender'] ?? '', ['m', 'n'], true)) return $this->inflect($lemma, 'nom_sg');
        }
        if ($pos === 'NOUN' && (int)($row['anim'] ?? 0) === 1) {
            // Винительный одушевлённых совпадает с родительным: во множественном всегда, в единственном — у мужского рода.
            if ($gram === 'acc_pl') return $this->inflect($lemma, 'gen_pl');
            if ($gram === 'acc_sg' && ($row['gender'] ?? '') === 'm') return $this->inflect($lemma, 'gen_sg');
        }
        if (!array_key_exists($gram, $endings)) return null;

        [$base, $postfix] = self::splitPostfix($lemma, $pos);
        $stem = '';
        if (str_starts_with($gram, 'past_') && trim((string)($row['stem_past'] ?? '')) !== '') $stem = trim((string)$row['stem_past']);
        if ($stem === '') $stem = trim((string)($row['stem'] ?? ''));
        if ($stem === '') {
            $anchor = $endings[$pos === 'VERB' ? 'inf' : 'nom_sg'] ?? $endings['nom_sg_m'] ?? '';
            // Существительные на -ь в мягкой парадигме: «мебель», «поверхность» — основа без ь.
            if ($pos === 'NOUN' && str_ends_with($base, 'ь') && !str_ends_with($base, $anchor)) $anchor = 'ь';
            if ($anchor !== '' && !str_ends_with($base, $anchor) && ($lex = $this->lexRow($lemma)) !== null) {
                // Парадигма своего словаря не подходит к лемме («сердце» в noun_n с окончанием -о): формы — из большого.
                $this->lemmas[$lemma] = $lex;
                return $this->inflect($lemma, $gram);
            }
            $stem = ($anchor !== '' && str_ends_with($base, $anchor)) ? mb_substr($base, 0, mb_strlen($base) - mb_strlen($anchor)) : $base;
        }
        if (str_starts_with($gram, 'past_') && $pos === 'VERB' && trim((string)($row['stem_past'] ?? '')) === '') {
            // Прошедшее время — от основы инфинитива: говори-л, учи-л-ся.
            $stem = str_ends_with($base, 'ть') ? mb_substr($base, 0, mb_strlen($base) - 2) : $stem;
        }
        $ending = $endings[$gram];
        if ($pos === 'NOUN' && str_ends_with($lemma, 'ь') && in_array($gram, ['nom_sg', 'acc_sg'], true) && ($row['gender'] ?? '') === 'f') $ending = 'ь';
        $form = $this->spell($stem, $ending, $pos, (string)($row['paradigm'] ?? ''));
        if ($postfix !== '') $form .= preg_match('/[аеёиоуыэюя]$/u', $form) ? 'сь' : 'ся';
        return $form;
    }

    /** Все разборы словоформы: [{lemma, pos, gram, paradigm, status}] в порядке словаря. */
    public function analyze(string $word): array
    {
        $w = self::norm($word);
        // Исключения словоформ — и для разбора, а не только для речи (Т6, D-291r): «лет» — форма «год», а не «лёт».
        $exc = $this->exceptionAnalyses($w);
        if ($exc !== []) {
            $rest = $this->analyzeRegular($w);
            $have = array_flip(array_map(fn($a) => $a['lemma'] . '|' . $a['gram'], $exc));
            $lemmas = array_flip(array_column($exc, 'lemma'));
            return [...$exc, ...array_values(array_filter($rest, fn($a) => !isset($have[$a['lemma'] . '|' . $a['gram']]) && (isset($lemmas[$a['lemma']]) || !$this->shadowedByException($a, $w))))];
        }
        $reg = $this->analyzeRegular($w);
        // «неё», «них» — местоимение с н-; редкое имя большого словаря («Нея») ему не помеха.
        if (($reg === [] || array_filter($reg, fn($a) => ($a['kind'] ?? '') !== 'name') === []) && ($np = $this->nPronoun($w)) !== []) return $np;
        if ($reg === [] && ($ip = $this->affixPronoun($w)) !== []) return $ip;
        return $reg;
    }

    /**
     * Отрицательные и неопределённые местоимения (Т6): «никто», «никого» — ни + кто; «кто-то», «что-нибудь», «кое-что» —
     * то же местоимение с частицей. Лемма — с приставкой или частицей («никто», «кто-то»), часть речи и падеж — от основы.
     */
    private function affixPronoun(string $w): array
    {
        $variants = [];
        if (preg_match('/^(.+)-(то|либо|нибудь)$/u', $w, $m)) $variants[] = [$m[1], fn($l) => $l . '-' . $m[2]];
        if (preg_match('/^кое-(.+)$/u', $w, $m)) $variants[] = [$m[1], fn($l) => 'кое-' . $l];
        if (preg_match('/^ни(.{2,})$/u', $w, $m)) $variants[] = [$m[1], fn($l) => 'ни' . $l];
        foreach ($variants as [$base, $lem]) {
            $out = [];
            foreach ($this->analyzeRegular($base) as $a) if (in_array($a['pos'] ?? '', ['PRON', 'ADV'], true) || in_array($a['lemma'], ['какой', 'чей', 'который', 'сколько'], true)) $out[] = ['lemma' => $lem((string)$a['lemma']), 'status' => 'rule'] + $a;
            if ($out !== []) return $out;
        }
        return [];
    }

    /** Разборы из rita_wordform_exception: форма → (лемма, граммема); часть речи — из словаря. */
    private ?array $excByForm = null;
    private array $kbExceptions = [];

    private function exceptionAnalyses(string $w): array
    {
        if ($this->excByForm === null) {
            $this->excByForm = [];
            foreach ($this->kbExceptions as $lemma => $grams) foreach ($grams as $gram => $form) {
                if (!is_string($form) || $form === '' || !preg_match('/^(nom|gen|dat|acc|ins|prep|loc|voc)_(sg|pl)$/', (string)$gram)) continue;
                $this->excByForm[self::norm($form)][] = [(string)$lemma, (string)$gram];
            }
        }
        $out = [];
        foreach ($this->excByForm[$w] ?? [] as [$lemma, $gram]) {
            $row = $this->lemma($lemma);
            if ($row === null || ($row['pos'] ?? '') !== 'NOUN') continue;
            $out[] = ['lemma' => $lemma, 'pos' => 'NOUN', 'gram' => $gram, 'paradigm' => $row['paradigm'] ?? null, 'status' => $row['status'] ?? 'kb', 'gender' => $row['gender'] ?? null];
            // Винительный, выводимый из исключения, как при построении формы (inflect): у неодушевлённых — как именительный
            // (во множественном всегда, в единственном у мужского и среднего рода), у одушевлённых — как родительный
            // (во множественном, в единственном у мужского рода). Иначе «смотрела на звёзды» не видит винительного (D-661m).
            $anim = (int)($row['anim'] ?? 0) === 1;
            $mn = in_array($row['gender'] ?? '', ['m', 'n'], true);
            $acc = match (true) {
                !$anim && $gram === 'nom_pl', $anim && $gram === 'gen_pl' => 'acc_pl',
                !$anim && $mn && $gram === 'nom_sg', $anim && ($row['gender'] ?? '') === 'm' && $gram === 'gen_sg' => 'acc_sg',
                default => null,
            };
            if ($acc !== null && !isset($this->kbExceptions[$lemma][$acc]))
                $out[] = ['lemma' => $lemma, 'pos' => 'NOUN', 'gram' => $acc, 'paradigm' => $row['paradigm'] ?? null, 'status' => $row['status'] ?? 'kb', 'gender' => $row['gender'] ?? null];
        }
        return $out;
    }

    /** Разбор редкого слова, чья форма совпала с исключением частого («лёт» при «лет»), не нужен: исключение — правило языка. */
    private function shadowedByException(array $a, string $w): bool { return ($a['status'] ?? '') === 'lex' && self::norm((string)$a['lemma']) === $w; }

    /**
     * Омонимы большого словаря, заслонённые своим словарём (Т6, D-291r): «математика» — и наука (свой словарь), и род. п.
     * «математик» (большой). В разбор не входят (разбор не зависит от прошлого); выбирает их согласование (RitaSentence).
     */
    public function lexHomonyms(string $word, string $pos = 'NOUN'): array
    {
        $w = self::norm($word);
        return array_values(array_filter($this->lexAnalyze($w), fn($a) => !isset($this->own[$a['lemma']]) && ($a['pos'] ?? '') === $pos));
    }

    /**
     * Деепричастие (Т6, D-291r): «начиная» — начинать, «увидев» — увидеть, «рисуя» — рисовать. Правила — данные
     * `word.gerund` (конец деепричастия → конец инфинитива, варианты через |); глагол должен быть в словаре. Граммема ger.
     */
    private ?array $gerundRules = null;

    private function gerund(string $w): array
    {
        if (mb_strlen($w) < 4) return [];
        try { $this->gerundRules ??= $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'word.gerund' AND version = 1 ORDER BY n"); } catch (Throwable) { return []; }
        foreach ($this->gerundRules as $r) {
            $suf = (string)$r['key_name'];
            if (!str_ends_with($w, $suf) || mb_strlen($w) - mb_strlen($suf) < 2) continue;
            $base = mb_substr($w, 0, mb_strlen($w) - mb_strlen($suf));
            foreach (explode('|', (string)$r['dir']) as $end) {
                $verb = $base . $end;
                foreach ($this->analyzeRegular($verb) as $a) if (($a['pos'] ?? '') === 'VERB' && $a['lemma'] === $verb)
                    return [['lemma' => $verb, 'pos' => 'VERB', 'gram' => 'ger', 'paradigm' => $a['paradigm'] ?? null, 'status' => 'gerund', 'gender' => null, 'anim' => 0, 'stem' => $base, 'kind' => 'common']];
            }
        }
        return [];
    }

    /**
     * Формы, которых нет в большом словаре (Т6, D-291r), — по правилам `word.form` (конец формы → концы начальной формы,
     * часть речи, граммема) с проверкой: начальная форма должна быть в словаре с той же частью речи.
     * Сравнительная степень («быстрее» — быстрый), краткая форма («связана» — связанный, «должен» — должный), личная
     * форма с чередованием основы («движется» — двигаться: ж → г, word.alternation в обратную сторону).
     */
    private ?array $formRules = null;

    private function formByRule(string $w): array
    {
        if (mb_strlen($w) < 4) return [];
        try { $this->formRules ??= $this->mem->rows("SELECT key_name, dir, note_ru FROM rita_order WHERE tbl = 'word.form' AND version = 1 ORDER BY n"); } catch (Throwable) { return []; }
        $this->alternations ??= (function () { try { return array_map(fn($x) => [(string)$x['key_name'], (string)$x['dir']], $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'word.alternation' AND version = 1 ORDER BY n")); } catch (Throwable) { return []; } })();
        foreach ($this->formRules as $r) {
            $end = (string)$r['key_name'];
            [$pos, $gram, $ends] = array_pad(explode(':', (string)$r['dir'], 3), 3, '');
            if (!str_ends_with($w, $end) || mb_strlen($w) - mb_strlen($end) < 2) continue;
            $stem = mb_substr($w, 0, mb_strlen($w) - mb_strlen($end));
            $stems = [$stem];
            // Беглая гласная краткой формы: «должен» — должн-, «полон» — полн-.
            if (preg_match('/[оеё]([нкл])$/u', $stem, $mm)) $stems[] = mb_substr($stem, 0, -2) . $mm[1];
            if ($pos === 'VERB') foreach ($this->alternations as [$from, $to]) { $to0 = explode('/', $to)[0]; if ($to0 !== '' && str_ends_with($stem, $from)) $stems[] = mb_substr($stem, 0, -mb_strlen($from)) . $to0; }
            foreach ($stems as $s) foreach (explode('|', $ends) as $e) {
                $lemma = $s . $e;
                foreach ($this->analyzeRegular($lemma) as $a) if (($a['pos'] ?? '') === $pos && $a['lemma'] === $lemma && ($a['status'] ?? '') !== 'guess')
                    return [['lemma' => $lemma, 'pos' => $pos, 'gram' => $gram, 'paradigm' => $a['paradigm'] ?? null, 'status' => 'rule', 'gender' => null, 'anim' => 0, 'stem' => $s, 'kind' => 'common']];
                // Краткое причастие: «связана» — связанный (основа на -ан/-ен + «ный»), проверка — правилом причастий.
                if ($pos === 'ADJ' && $this->participleVerb($lemma) !== null)
                    return [['lemma' => $lemma, 'pos' => 'ADJ', 'gram' => $gram, 'paradigm' => null, 'status' => 'rule', 'gender' => null, 'anim' => 0, 'stem' => $s, 'kind' => 'common', 'verb' => $this->participleVerb($lemma)]];
            }
        }
        return [];
    }

    /** Местоимение с приставочным н- после предлога: «неё», «него», «ним» — она, он (форма без н-). */
    private function nPronoun(string $w): array
    {
        if (!str_starts_with($w, 'н') || mb_strlen($w) < 3 || mb_strlen($w) > 5) return [];
        return array_values(array_filter($this->analyzeRegular(mb_substr($w, 1)), fn($a) => ($a['pos'] ?? '') === 'PRON' && in_array($a['lemma'], ['он', 'она', 'оно', 'они'], true)));
    }

    /**
     * Незнакомое прилагательное по окончанию (Т6, D-291r): «режекторного», «экосистемная», «аксиально-поршневой» — лемма
     * (им. ед. м.) и склонение по образцу прилагательных большого словаря с той же основой (две последние буквы), окончания
     * и суффиксы — данные `word.adj_guess` (окончание формы; суффиксы основы, по которым слово — прилагательное). Сложное
     * через дефис — по известной второй части. Статус guess: догадка, не словарь.
     */
    private ?array $adjGuess = null;
    private ?array $adjParadigms = null;

    private function guessAdjective(string $w): array
    {
        if (mb_strlen($w) < 6) return [];
        if (($dash = mb_strrpos($w, '-')) !== false) {
            $out = [];
            foreach ($this->analyze(mb_substr($w, $dash + 1)) as $a) if (($a['pos'] ?? '') === 'ADJ') $out[] = ['lemma' => mb_substr($w, 0, $dash + 1) . $a['lemma'], 'status' => 'guess', 'stem' => mb_substr($w, 0, $dash + 1) . ($a['stem'] ?? '')] + $a;
            return $out;
        }
        if ($this->adjGuess === null) {
            $this->adjGuess = ['end' => [], 'suf' => []];
            try {
                foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'word.adj_guess' AND version = 1 ORDER BY n") as $r) $this->adjGuess[(string)$r['dir']][] = (string)$r['key_name'];
                $this->adjParadigms = [];
                foreach ($this->mem->rows("SELECT paradigm, substr(stem, -2) AS e, COUNT(*) AS c FROM rita_lex WHERE pos = 'ADJ' GROUP BY paradigm, substr(stem, -2) HAVING COUNT(*) >= 20") as $r) $this->adjParadigms[self::norm((string)$r['e'])][(string)$r['paradigm']] = (int)$r['c'];
            } catch (Throwable) {}
        }
        $end = null;
        foreach ($this->adjGuess['end'] as $e) if (str_ends_with($w, $e) && ($end === null || mb_strlen($e) > mb_strlen($end))) $end = $e;
        if ($end === null) return [];
        $this->lexEndings();
        $best = null;
        // Основа — слово без окончания образца: перебор парадигм с той же основой, окончание формы — из парадигмы.
        for ($cut = 2; $cut <= 3; $cut++) {
            $stem = mb_substr($w, 0, mb_strlen($w) - $cut);
            if (mb_strlen($stem) < 4) continue;
            $okSuf = false;
            foreach ($this->adjGuess['suf'] as $s) if (str_ends_with($stem, $s)) { $okSuf = true; break; }
            if (!$okSuf) continue;
            foreach ($this->adjParadigms[mb_substr($stem, -2)] ?? [] as $p => $c) {
                $grams = [];
                foreach ($this->endings[$p] ?? [] as $g => $e) if ($stem . self::norm((string)$e) === $w) $grams[] = (string)$g;
                $nom = $this->endings[$p]['nom_sg_m'] ?? null;
                if ($grams === [] || $nom === null) continue;
                // Форма, которая сама может быть начальной («пульсовой»), — начальная: не род. п. ж. р. от «пульсовый».
                // Ударное «-ой» — только после суффиксов word.adj_guess oy («пульсовой», «городской»); «двенадцатиперстной» —
                // род. п. от «-ный».
                $oy = false;
                foreach ($this->adjGuess['oy'] ?? [] as $s) if (str_ends_with($stem, $s)) { $oy = true; break; }
                $selfNom = $stem . self::norm((string)$nom) === $w && (!str_ends_with($w, 'ой') || $oy);
                $sc = [(int)$selfNom, $c];
                if ($best === null || $sc > $best[0]) $best = [$sc, $p, $stem, $grams, $stem . self::norm((string)$nom)];
            }
        }
        if ($best === null) return [];
        [, $p, $stem, $grams, $lemma] = $best;
        return array_map(fn($g) => ['lemma' => $lemma, 'pos' => 'ADJ', 'gram' => $g, 'paradigm' => $p, 'status' => 'guess', 'gender' => null, 'anim' => 0, 'stem' => $stem, 'kind' => 'common'], $grams);
    }

    private function analyzeRegular(string $w): array
    {
        $hit = $this->index()[$w] ?? null;
        if ($hit === null) {
            $lex = $this->lexAnalyze($w);
            // Беглая гласная предлога дополняет разбор: «обо» — и слово словаря, и предлог «о» («обо мне»).
            if ($lex !== []) return array_filter($lex, fn($a) => ($a['pos'] ?? '') === 'PREP') === [] ? [...$lex, ...$this->prepVariant($w)] : $lex;
            if (($pt = $this->participle($w)) !== []) return $pt;
            if (($pv = $this->prepVariant($w)) !== []) return $pv;
            if (($gr = $this->gerund($w)) !== []) return $gr;
            if (($fm = $this->formByRule($w)) !== []) return $fm;
            return $this->guessAdjective($w);
        }
        // Разбор не зависит от того, что разбиралось раньше: индекс — только свой словарь; леммы большого словаря,
        // подтянутые при разборе («среднее»), добавляют свои разборы этой формы, не заслоняя индекс.
        if (count($this->lemmas) > count($this->own)) {
            $have = [];
            foreach ($hit as $a) $have[$a['lemma'] . '|' . $a['gram']] = true;
            foreach ($this->lexAnalyze($w) as $a) if (!isset($this->own[$a['lemma']]) && isset($this->lemmas[$a['lemma']]) && !isset($have[$a['lemma'] . '|' . $a['gram']])) $hit[] = $a;
        }
        return $hit;
    }

    /**
     * Беглая гласная предлога: «со», «во», «ко», «обо», «изо», «подо» — тот же предлог, что без конечной «о» (перед
     * сочетанием согласных). Правило строения, а не список: форма без «о» должна быть предлогом словаря.
     */
    private function prepVariant(string $w): array
    {
        if (mb_strlen($w) < 2 || mb_strlen($w) > 5 || !str_ends_with($w, 'о')) return [];
        $base = mb_substr($w, 0, -1);
        $out = [];
        foreach ($this->index()[$base] ?? $this->lexAnalyze($base) as $a) if (($a['pos'] ?? '') === 'PREP') $out[] = ['status' => 'prep_variant'] + $a;
        return $out;
    }

    /**
     * Причастие вне словаря — по строению: «плавающая» = «плава-» + «-ющ-» + «-ая» → «плавающий» (им. ед. ж.) от глагола
     * «плавать» из словаря. Суффиксы и окончания основы глагола — rita_order word.participle; склонение — образец
     * словарных прилагательных с тем же суффиксом (самая частая парадигма). Основы-глагола нет — разбора нет.
     */
    private ?array $alternations = null;

    /** Глагол причастия по правилам (word.participle и чередования), даже если причастие есть в большом словаре («живший» — жить). */
    public function participleVerb(string $lemma): ?string
    {
        foreach ($this->participle(self::norm($lemma)) as $a) if (!empty($a['verb'])) return (string)$a['verb'];
        return null;
    }
    /** Разборы причастий — свой кэш: общий кэш словаря (lexCache) не должен заслоняться (вызов из lemma() с формой). */
    private array $partCache = [];

    private function participle(string $w): array
    {
        if (mb_strlen($w) < 6) return [];
        if (isset($this->partCache[$w])) return $this->partCache[$w];
        try {
            $this->partRules ??= $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'word.participle' AND version = 1 ORDER BY n");
        } catch (Throwable) { return []; }
        $this->lexEndings();
        $out = [];
        foreach ($this->partRules as $r) {
            $suf = (string)$r['key_name'];              // «ающий»: корень суффикса «ающ» + окончание словаря
            $core = mb_substr($suf, 0, -2);
            $at = mb_strrpos($w, $core);
            if ($at === false || $at < 1) continue;   // «живший» — ж + ивший: основа из одной буквы, глагол проверяется словарём
            $prefix = mb_substr($w, 0, $at);
            $end = mb_substr($w, $at + mb_strlen($core));
            if (!array_key_exists($suf, $this->partParadigm)) {
                $this->partParadigm[$suf] = $this->mem->value("SELECT paradigm FROM rita_lex WHERE pos = 'ADJ' AND lemma LIKE ? GROUP BY paradigm ORDER BY COUNT(*) DESC LIMIT 1", ['%' . $suf]);
            }
            $p = $this->partParadigm[$suf];
            if ($p === null) continue;
            $grams = array_keys(array_filter($this->endings[$p] ?? [], fn($e) => self::norm((string)$e) === $end));
            if ($grams === []) continue;
            $verb = null;
            // Чередование согласных основы (word.alternation, Т6): «брошенный» — бросить, «составленный» — составить,
            // «защищённый» — защитить, «найденный» — найти.
            $this->alternations ??= (function () { try { return array_map(fn($x) => [(string)$x['key_name'], (string)$x['dir']], $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'word.alternation' AND version = 1 ORDER BY n")); } catch (Throwable) { return []; } })();
            $bases = [[$prefix, explode('|', (string)$r['dir'])]];
            foreach ($this->alternations as [$from, $to]) if (str_ends_with($prefix, $from)) { [$tt, $ends] = array_pad(explode('/', $to, 2), 2, null); $bases[] = [mb_substr($prefix, 0, -mb_strlen($from)) . $tt, $ends !== null ? explode('|', $ends) : explode('|', (string)$r['dir'])]; }
            foreach ($bases as [$pre, $ends]) foreach ($ends as $be) {
                foreach ($this->analyze($pre . $be) as $a) if ($a['pos'] === 'VERB' && $a['lemma'] === $pre . $be) { $verb = $pre . $be; break 3; }
            }
            if ($verb === null) continue;
            foreach ($grams as $g) $out[] = ['lemma' => $prefix . $suf, 'pos' => 'ADJ', 'gram' => $g, 'paradigm' => $p, 'status' => 'participle',
                'gender' => null, 'anim' => 0, 'stem' => $prefix . $core, 'kind' => 'common', 'verb' => $verb];
            break;
        }
        return $this->partCache[$w] = $out;
    }

    /** Разбор по большому словарю: форма = основа + окончание; окончание и основа ищутся по началу ключа. */
    private function lexAnalyze(string $w): array
    {
        if ($w === '') return [];
        if (isset($this->lexCache[$w])) return $this->lexCache[$w];
        $this->lexEndings();
        $out = [];
        $len = mb_strlen($w);
        for ($i = $len; $i >= 0; $i--) {
            $end = mb_substr($w, $i);
            if (!isset($this->lexEnd[$end])) continue;
            $byParadigm = [];
            foreach ($this->lexEnd[$end] as [$p, $g]) $byParadigm[$p][] = $g;
            foreach ($this->mem->rows('SELECT * FROM rita_lex WHERE stem_n = ?', [mb_substr($w, 0, $i)]) as $r) {
                foreach ($byParadigm[$r['paradigm']] ?? [] as $g) {
                    $out[] = ['lemma' => $r['lemma'], 'pos' => $r['pos'], 'gram' => $g, 'paradigm' => $r['paradigm'], 'status' => 'lex',
                        'gender' => $r['gender'], 'anim' => $r['anim'], 'stem' => $r['stem'], 'kind' => $r['kind']];
                }
            }
        }
        return $this->lexCache[$w] = $out;
    }

    /** Окончания большого словаря — один раз на экземпляр (около двадцати тысяч строк). */
    private function lexEndings(): void
    {
        if ($this->lexEnd !== null) return;
        $this->lexEnd = [];
        try {
            foreach ($this->mem->rows('SELECT ending, paradigm, gram FROM rita_lex_ending') as $r) {
                $this->lexEnd[self::norm((string)$r['ending'])][] = [$r['paradigm'], $r['gram']];
                $this->endings[$r['paradigm']][$r['gram']] = (string)$r['ending'];
            }
        } catch (Throwable) { /* большого словаря нет — работает свой */ }
    }

    /** Угадать парадигму незнакомого существительного по концу слова — таблица ветвлений word.guess. */
    public function guessNoun(string $word, RitaBranch $branch): array
    {
        $w = self::norm($word);
        $d = $branch->decide('word.guess', ['end1' => mb_substr($w, -1), 'end2' => mb_substr($w, -2)]);
        [$paradigm, $gender] = array_pad(explode('/', (string)$d['value']), 2, '');
        return ['paradigm' => $paradigm, 'gender' => $gender, 'row' => $d['n']];
    }

    /**
     * Лемма незнакомой словоформы существительного по окончаниям большого словаря: «банкетки» при падежах gen/nom →
     * «банкетка». Для каждой парадигмы, где форма кончается окончанием одного из допустимых падежей, лемма — основа плюс
     * окончание им. ед.; из кандидатов берётся парадигма, где больше всего слов с такой же концовкой основы (так учится
     * ребёнок: по образцу похожих слов). Род — самый частый у этой парадигмы.
     * @param list<string> $cases допустимые падежи (по предлогу или согласованному прилагательному); пусто — любые
     * @return ?array{lemma: string, paradigm: string, gender: string, gram: string, weight: int, like?: string}
     */
    public function guessLemma(string $form, array $cases = []): ?array
    {
        $w = self::norm($form);
        $this->lexEndings();
        if ($this->paradigmWeight === null) {
            $this->paradigmWeight = [];
            try {
                foreach ($this->mem->rows("SELECT paradigm, gender, COUNT(*) AS c FROM rita_lex WHERE pos = 'NOUN' GROUP BY paradigm, gender") as $r) {
                    if (!isset($this->paradigmWeight[$r['paradigm']]) || (int)$r['c'] > $this->paradigmWeight[$r['paradigm']][0]) $this->paradigmWeight[$r['paradigm']] = [(int)$r['c'], (string)$r['gender']];
                }
                $this->paradigmTail = [];
                foreach ($this->mem->rows("SELECT paradigm, substr(stem, -2) AS e, COUNT(*) AS c FROM rita_lex WHERE pos = 'NOUN' GROUP BY paradigm, substr(stem, -2)") as $r) {
                    $this->paradigmTail[$r['paradigm'] . '|' . self::norm((string)$r['e'])] = (int)$r['c'];
                }
            } catch (Throwable) { /* большого словаря нет */ }
        }
        // Сложное слово — по известному концу: «видеокарте» — «видео» + «карте» (карта, предл. ед.) → «видеокарта».
        for ($i = 2, $n = mb_strlen($w); $n - $i >= 5; $i++) {
            foreach ($this->analyze(mb_substr($w, $i)) as $a) {
                if ($a['pos'] !== 'NOUN' || ($cases !== [] && !in_array(explode('_', (string)$a['gram'])[0], $cases, true))) continue;
                return ['lemma' => mb_substr($w, 0, $i) . self::norm((string)$a['lemma']), 'paradigm' => (string)$a['paradigm'], 'gender' => (string)($a['gender'] ?? 'm'),
                    'gram' => (string)$a['gram'], 'weight' => 0, 'like' => (string)$a['lemma']];
            }
        }
        $best = null;
        foreach ($this->paradigmWeight as $p => [$weight, $gender]) {
            $nom = $this->endings[$p]['nom_sg'] ?? null;
            if ($nom === null || $weight < 20) continue;   // редкие и особые парадигмы — не образец
            // Беглая гласная в окончании им. ед. («-ок»: мазок — мазка) по косвенной форме не восстановить: такая парадигма —
            // образец только для им. и вин. ед.
            $fleeting = (bool)preg_match('/[оеё][^аеёиоуыэюяь]$/u', self::norm($nom));
            foreach ($this->endings[$p] as $gram => $end) {
                if ($cases !== [] && !in_array(explode('_', $gram)[0], $cases, true)) continue;
                if ($fleeting && !in_array($gram, ['nom_sg', 'acc_sg'], true)) continue;
                $end = self::norm($end);
                if ($end !== '' && !str_ends_with($w, $end)) continue;
                // Нулевое окончание в косвенном падеже — у несклоняемых («кенгуру»), не образец; кроме род. мн. («лодок»).
                if ($end === '' && !in_array($gram, ['nom_sg', 'acc_sg', 'gen_pl'], true)) continue;
                if ($end === '' && $gram !== 'nom_sg' && preg_match('/[аеёиоуыэюя]$/u', $w)) continue;
                $stem = $end === '' ? $w : mb_substr($w, 0, mb_strlen($w) - mb_strlen($end));
                if (mb_strlen($stem) < 2) continue;
                $cand = ['lemma' => $stem . self::norm($nom), 'paradigm' => (string)$p, 'gender' => $gender, 'gram' => (string)$gram, 'weight' => $weight];
                // Основа должна быть похожа на основы слов этой парадигмы (те же две последние буквы: «банкетк-» склоняется как
                // «лодк-»); из похожих — парадигма, где таких основ больше всего.
                $tail = $this->paradigmTail[$p . '|' . mb_substr($stem, -2)] ?? 0;
                $score = [$tail, mb_strlen($end)];
                if ($best === null || $score > $best[0]) $best = [$score, $cand];
            }
        }
        return $best[1] ?? null;
    }

    /** Запомнить особую форму слова, услышанную в речи («в лесу» — местный падеж леммы «лес»). */
    public function learnForm(string $lemma, string $gram, string $form, string $note): bool
    {
        if (isset($this->exceptions[$lemma][$gram])) return false;
        $this->mem->exec('REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES (?,?,?,?)', [$lemma, $gram, $form, $note]);
        $this->exceptions[$lemma][$gram] = $form;
        return true;
    }

    /** Записать лемму-кандидата (узнанное слово) — она сразу участвует в разборе и речи. */
    public function learnLemma(string $lemma, string $pos, string $paradigm, string $gender, int $anim, string $status, string $source): void
    {
        if ($this->lemma($lemma) !== null) return;
        $this->mem->exec('REPLACE INTO rita_lemma_cand (lemma, pos, paradigm, gender, anim, status, source, rev) VALUES (?,?,?,?,?,?,?,?)',
            [$lemma, $pos, $paradigm, $gender, $anim, $status, $source, $this->mem->revision()]);
        $this->lemmas[$lemma] = ['lemma' => $lemma, 'pos' => $pos, 'paradigm' => $paradigm, 'gender' => $gender, 'anim' => $anim,
            'stem' => '', 'stem_past' => null, 'status' => $status];
        $this->own[$lemma] = true;
        $this->index = null; $this->ownKey = null; $this->indexKey();
    }

    public function learnSense(string $lemma, string $concept, string $class, string $status, string $source): void
    {
        foreach ($this->senses[$lemma] ?? [] as $s) if ($s['concept'] === $concept) return;
        $n = count($this->senses[$lemma] ?? []) + 1;
        $row = ['lemma' => $lemma, 'n' => $n, 'concept' => $concept, 'class' => $class, 'register' => 'common', 'status' => $status, 'source' => $source, 'note_ru' => null];
        $this->mem->exec('REPLACE INTO rita_sense (lemma, n, concept, class, register, status, source) VALUES (?,?,?,?,?,?,?)',
            [$lemma, $n, $concept, $class, 'common', $status, $source]);
        $this->senses[$lemma][] = $row;
    }

    /**
     * Исправление опечатки: варианты на одну правку — перестановка соседних букв, соседняя клавиша, путаница гласных,
     * лишняя буква, пропущенная, любая замена — в порядке rita_order word.correct. Берётся первый вариант, у которого
     * есть смысл ($meaningful: значение или контейнер графа). Исправлять в бессмысленное слово нельзя: лучше честное
     * «не знаю такого слова», чем выдуманное прочтение («ворп» не станет «воре»). → [слово, вид] или null
     */
    public function correct(string $word, callable $meaningful, ?array $kinds = null): ?array
    {
        $w = self::norm($word);
        $n = mb_strlen($w);
        if ($n < 3 || $n > 24) return null;
        $chars = mb_str_split($w);
        $alphabet = mb_str_split('абвгдежзийклмнопрстуфхцчшщъыьэюя');
        $vowels = ['а' => ['о'], 'о' => ['а'], 'е' => ['и', 'я'], 'и' => ['е', 'ы'], 'я' => ['е'], 'ы' => ['и'], 'у' => ['ю'], 'ю' => ['у']];
        $near = [];
        foreach ($this->mem->rows('SELECT k, near FROM rita_key_near') as $r) $near[$r['k']] = mb_str_split((string)$r['near']);
        $order = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'word.correct' AND version = 1 ORDER BY n"), 'key_name');
        foreach ($order as $kind) {
            if ($kinds !== null && !in_array($kind, $kinds, true)) continue;
            $cands = [];
            if ($kind === 'swap') for ($i = 0; $i < $n - 1; $i++) { $c = $chars; [$c[$i], $c[$i + 1]] = [$c[$i + 1], $c[$i]]; $cands[] = implode('', $c); }
            if ($kind === 'near') for ($i = 0; $i < $n; $i++) foreach ($near[$chars[$i]] ?? [] as $x) { $c = $chars; $c[$i] = $x; $cands[] = implode('', $c); }
            if ($kind === 'vowel') for ($i = 0; $i < $n; $i++) foreach ($vowels[$chars[$i]] ?? [] as $x) { $c = $chars; $c[$i] = $x; $cands[] = implode('', $c); }
            if ($kind === 'extra') for ($i = 0; $i < $n; $i++) { $c = $chars; array_splice($c, $i, 1); $cands[] = implode('', $c); }
            if ($kind === 'missing') for ($i = 0; $i <= $n; $i++) foreach ($alphabet as $x) { $c = $chars; array_splice($c, $i, 0, [$x]); $cands[] = implode('', $c); }
            if ($kind === 'replace') for ($i = 0; $i < $n; $i++) foreach ($alphabet as $x) { $c = $chars; $c[$i] = $x; $cands[] = implode('', $c); }
            foreach (array_unique($cands) as $cand) {
                if ($cand === $w) continue;
                $an = $this->analyze($cand);
                if ($an === []) continue;
                foreach ($an as $a) if ($meaningful($a['lemma'])) return [$cand, $kind];
            }
        }
        return null;
    }

    public static function norm(string $w): string { return str_replace('ё', 'е', mb_strtolower(trim($w))); }

    /** Склейка основы и окончания с правилами правописания rita_spelling (первое подходящее правило). */
    private function spell(string $stem, string $ending, string $pos, string $paradigm = ''): string
    {
        if ($stem === '' || $ending === '') return $stem . $ending;
        $last = mb_substr($stem, -1);
        foreach ($this->spelling as $r) {
            if ($r['pos'] !== '*' && $r['pos'] !== $pos && $r['pos'] !== "{$pos}:{$paradigm}") continue;   // «NOUN:noun_f_soft» — только эта парадигма
            if (!str_contains((string)$r['after'], $last)) continue;
            $from = (string)$r['from_s'];
            if (str_ends_with($from, '$')) { if ($ending !== rtrim($from, '$')) continue; $r['from_s'] = rtrim($from, '$'); }   // «$» — окончание целиком
            elseif (!str_starts_with($ending, $from)) continue;
            $to = (string)$r['to_s'];
            // «~» — заменить и последнюю букву основы: чай + а → чая (й сливается с гласной окончания).
            if (str_starts_with($to, '~')) return mb_substr($stem, 0, -1) . mb_substr($to, 1) . mb_substr($ending, mb_strlen((string)$r['from_s']));
            return $stem . $to . mb_substr($ending, mb_strlen((string)$r['from_s']));
        }
        return $stem . $ending;
    }

    /** Возвратный глагол: «учиться» → [«учить», «ся»]. */
    private static function splitPostfix(string $lemma, string $pos): array
    {
        if ($pos === 'VERB' && (str_ends_with($lemma, 'ться') || str_ends_with($lemma, 'чься') || str_ends_with($lemma, 'тись'))) {
            return [mb_substr($lemma, 0, mb_strlen($lemma) - 2), 'ся'];
        }
        return [$lemma, ''];
    }

    /** @var array<string, array> общая копия индекса словоформ на процесс: ключ состава словаря → индекс */
    private static array $sharedIndex = [];
    private ?string $ownKey = null;
    /** @var array<string, true> леммы своего словаря и выученные (не подтянутые из большого словаря при разборе) */
    private array $own = [];

    /**
     * Ключ состава словаря: леммы с парадигмами и признак базы знаний (окончания, правописание, исключения — из неё).
     * Одинаковый состав — одинаковый индекс, его можно не строить заново.
     */
    private function indexKey(): string
    {
        // Снимок своего словаря и кандидатов при загрузке (и после learnLemma): леммы, дополненные большим словарём при
        // разборе, состав не меняют.
        if ($this->ownKey === null) {
            $kb = (string)$this->mem->value('SELECT v FROM rita_meta WHERE k = ?', ['brain_kb_hash']);
            $h = hash_init('crc32b');
            $n = 0;
            foreach ($this->lemmas as $l => $r) { if (!isset($this->own[$l])) continue; $n++; hash_update($h, $l . ':' . ($r['paradigm'] ?? '') . ':' . ($r['pos'] ?? '') . ';'); }
            $this->ownKey = $kb . '|' . $n . '|' . hash_final($h);
        }
        return $this->ownKey;
    }

    /**
     * Индекс словоформ: главная копия — в базе (rita_form_index, ключ состава в rita_meta form_index_key), рабочая —
     * одна на процесс в PHP. Нет в процессе — читается из базы; нет в базе или состав изменился — строится и пишется в
     * базу. → форма → разборы
     */
    private function index(): array
    {
        if ($this->index !== null) return $this->index;
        $key = $this->indexKey();
        if (isset(self::$sharedIndex[$key])) return $this->index = self::$sharedIndex[$key];
        try {
            if ($this->mem->value('SELECT v FROM rita_meta WHERE k = ?', ['form_index_key']) === $key) {
                $idx = [];
                foreach ($this->mem->rows('SELECT form, lemma, pos, gram, paradigm, status, gender FROM rita_form_index') as $r)
                    $idx[(string)$r['form']][] = ['lemma' => (string)$r['lemma'], 'pos' => $r['pos'], 'gram' => $r['gram'], 'paradigm' => $r['paradigm'], 'status' => $r['status'], 'gender' => $r['gender']];
                if ($idx !== []) { if (count(self::$sharedIndex) > 4) self::$sharedIndex = []; return $this->index = self::$sharedIndex[$key] = $idx; }
            }
        } catch (Throwable) { /* таблицы ещё нет */ }
        $idx = $this->buildIndex();
        if (count(self::$sharedIndex) > 4) self::$sharedIndex = [];
        self::$sharedIndex[$key] = $idx;
        $this->storeIndex($key, $idx);
        return $this->index = $idx;
    }

    /** Записать главную копию индекса в базу одной транзакцией. */
    private function storeIndex(string $key, array $idx): void
    {
        try {
            $pdo = $this->mem->pdo;
            $own = !$pdo->inTransaction();
            if ($own) $pdo->beginTransaction();
            $pdo->exec('DELETE FROM rita_form_index');
            $st = $pdo->prepare('INSERT INTO rita_form_index (form, n, lemma, pos, gram, paradigm, status, gender) VALUES (?,?,?,?,?,?,?,?)');
            foreach ($idx as $form => $list) foreach ($list as $n => $a) $st->execute([$form, $n, $a['lemma'], $a['pos'], $a['gram'], $a['paradigm'], $a['status'], $a['gender']]);
            $this->mem->exec('REPLACE INTO rita_meta (k, v) VALUES (?, ?)', ['form_index_key', $key]);
            if ($own) $pdo->commit();
        } catch (Throwable) { if (isset($own, $pdo) && $own && $pdo->inTransaction()) $pdo->rollBack(); }
    }

    /**
     * Сверка рабочей копии словаря с главной в базе: состав, число словоформ, сумма. → { ok, key, php, db, why }
     */
    public function verifyIndex(): array
    {
        $idx = $this->index();
        $key = $this->indexKey();
        $php = 0; foreach ($idx as $l) $php += count($l);
        try { $db = (int)$this->mem->value('SELECT COUNT(*) FROM rita_form_index'); $dbKey = $this->mem->value('SELECT v FROM rita_meta WHERE k = ?', ['form_index_key']); }
        catch (Throwable) { return ['ok' => false, 'key' => $key, 'php' => $php, 'db' => 0, 'why' => 'в базе нет индекса словоформ']; }
        $ok = $db === $php && $dbKey === $key;
        return ['ok' => $ok, 'key' => $key, 'php' => $php, 'db' => $db, 'why' => $ok ? null : ($dbKey !== $key ? 'состав словаря в базе другой' : 'число словоформ расходится')];
    }

    private function buildIndex(): array
    {
        $idx = [];
        foreach ($this->lemmas as $lemma => $row) {
            // Только свой словарь и выученное: лемма большого словаря, подтянутая при разборе, дала бы в индексе часть форм и
            // заслонила бы полный разбор по словарю («добро» — только частица).
            if (!isset($this->own[$lemma])) continue;
            $grams = array_keys($this->endings[$row['paradigm']] ?? []);
            if ($grams === []) $grams = ['inv'];
            foreach ($grams as $gram) {
                $form = $gram === 'inv' ? (string)$lemma : $this->inflect((string)$lemma, $gram);
                if ($form === null || $form === '') continue;
                $idx[self::norm($form)][] = ['lemma' => (string)$lemma, 'pos' => $row['pos'], 'gram' => $gram,
                    'paradigm' => $row['paradigm'], 'status' => $row['status'] ?? 'kb', 'gender' => $row['gender'] ?? null];
            }
        }
        return $idx;
    }
}
