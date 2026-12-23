<?php
declare(strict_types=1);

/**
 * Разбор рассказа в три варианта (D-183m): учитель раскладывает свой рассказ в псевдокод, Рита — своим разбором,
 * Рита сравнивает и составляет третий вариант, учитель проверяет его построчно, Рита записывает верное и учится на
 * ошибках. Псевдокод — строки «Предмет.поле = значение»:
 *   род is_a · часть has_part · материал made_of · состав made_from · назначение used_for · место lives_in ·
 *   умеет can · ест eats · работает_в works_in · использует uses_tool · входит_в part_of · свойство has_quality.
 * Значения — понятия картины мира (существительное в именительном, действие — инфинитивом); незнакомое
 * остаётся текстом и не пишется.
 *
 * Третий вариант: совпавшее у обоих; строки учителя, которые Рита привязала к своим понятиям и которые не спорят
 * с её правилами (RitaVerify::sanity); свои строки, которых нет у учителя, — с пометкой «моё», учитель решит.
 * Проверка: «да» — запись и утверждение (auto:alice-parse); «нет — где и почему» — не пишется, урок в
 * rita_parse_lesson; исправленная строка учителя — привязывается, проверяется правилами и пишется.
 * Проверка старого самоизученного — тем же псевдокодом пакетами с ловушками (ложными строками): принял ловушку —
 * пакету не верим, утверждений нет.
 */
final class RitaParse
{
    public const FIELDS = ['род' => 'is_a', 'часть' => 'has_part', 'материал' => 'made_of', 'состав' => 'made_from', 'назначение' => 'used_for',
        'место' => 'lives_in', 'умеет' => 'can', 'ест' => 'eats', 'работает_в' => 'works_in', 'использует' => 'uses_tool', 'входит_в' => 'part_of',
        'свойство' => 'has_quality', 'даёт' => 'gives', 'измеряется_в' => 'measured_in', 'нуждается_в' => 'needs'];

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaWord $word, private RitaSentence $parser, private Closure $name) {}

    /** Обрезать пробелы, точки, кавычки «» и знаки по краям — посимвольно (trim режет UTF-8 по байтам: «стол»» → «сто\xD0»). */
    public static function strip(string $x): string
    {
        return (string)preg_replace('/^[\s.,!?«»"]+|[\s.,!?«»"]+$/u', '', $x);
    }

    /** Строка псевдокода связи. */
    public function line(string $subj, string $rel, string $obj): string
    {
        $field = array_search($rel, self::FIELDS, true) ?: $rel;
        return ($this->name)($subj) . '.' . $field . ' = ' . ($this->world->concept($obj) !== null ? ($this->name)($obj) : $obj);
    }

    /** Разобрать псевдокод учителя. → [[subj, rel, obj, text, why]] — subj/obj — понятия или null, why — почему не привязано */
    public function read(string $code, ?string $about = null): array
    {
        $out = [];
        // Значение — в контексте рассказа (D-157): «зонт.часть = ручка» — рукоять, а не пишущая ручка.
        $this->context($about, $code);
        foreach (preg_split('/\R/u', $code) ?: [] as $raw) {
            $l = trim(preg_replace('/^[\s\d.)*\-•]+/u', '', $raw));
            // Разметка (D-189m): «нож.часть = лезвие ← нож состоит из лезвия» — отрывок текста, из которого строка;
            // «← вывод» — знание учителя, а не текст (его чтение и не должно находить).
            $frag = ''; $inferred = false;
            $parts = preg_split('/\s*(?:←|<-|<—|⟵)\s*/u', $l, 2) ?: [$l];
            if (count($parts) === 2) {
                [$l, $frag] = $parts;
                $frag = self::strip($frag);
                $inferred = (bool)preg_match('/^(вывод|из знаний|не в тексте|общее знание|знание)/iu', $frag);
                if ($inferred) $frag = '';
            }
            if (preg_match('/^(.+?)\s*\.\s*([а-яё_ ]+?)\s*[=:]\s*(.+)$/u', $l, $m)) {}
            elseif (preg_match('/^([а-яё_]+)\s*[:=]\s*(.+)$/iu', $l, $mm) && isset(self::FIELDS[str_replace(' ', '_', mb_strtolower($mm[1]))])) $m = [$l, '', $mm[1], $mm[2]];
            else continue;
            $field = str_replace(' ', '_', mb_strtolower(trim($m[2])));
            $rel = self::FIELDS[$field] ?? null;
            if ($rel === null) { $out[] = [null, null, null, $l, "поле «{$field}» не из списка"]; continue; }
            // «Предмет», «объект», «понятие» в начале строки — понятие рассказа (так учитель читает образец).
            $subjText = mb_strtolower(self::strip($m[1]));
            $subjSelf = $subjText === '' || in_array($subjText, ['предмет', 'объект', 'понятие', 'это', 'он', 'она', 'оно'], true);
            foreach (preg_split('/\s*[,;]\s*/u', self::strip($m[3])) ?: [] as $v) {
                if ($v === '' || preg_match('/^(—|-|нет|отсутству|не\s|неизвестно|не указано)/u', mb_strtolower($v))) continue;
                $s = $subjSelf ? $about : ($this->bind($subjText) ?? $about);
                $o = $this->bySense($v, $rel) ?? $this->bind($v, in_array($rel, ['used_for', 'can'], true));
                $out[] = [$s, $rel, $o, $s !== null && $o !== null ? $this->line($s, $rel, $o) : ($s !== null ? ($this->name)($s) : trim($m[1])) . ".{$field} = {$v}", $s === null ? 'предмет не из картины мира' : ($o === null ? "«{$v}» мне незнакомо" : null), $o === null && $s !== null ? $v : null, $frag, $inferred];
            }
        }
        return $out;
    }

    /**
     * Значение по виду связи (rita_order extract.obj_genus): «часть = ручка» — ручка-деталь, «материал = дерево» —
     * древесина. Нет предпочтения связи или подходящего значения — null.
     */
    public function bySense(string $text, string $rel): ?string
    {
        $t = mb_strtolower(self::strip($text));
        $heads = [$t];
        foreach ($this->word->analyze(preg_split('/\s+/u', $t)[0] ?? $t) as $a) $heads[] = (string)$a['lemma'];
        $genus = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'extract.obj_genus' AND version = 1 AND key_name = ?", [$rel]);
        if ($genus === null) return null;
        // Значения с признаками тоже: «ручка» у зонта — «мебельная ручка» (деталь), а не пишущая.
        foreach (array_unique($heads) as $h) foreach ($this->world->allByHead($h) as $c) if ($this->world->isa($c, (string)$genus)) return $c;
        return null;
    }

    /** Контекст привязки: понятие рассказа (его область решает) и слова текста. */
    public function context(?string $about, string $text): void
    {
        $lemmas = [];
        foreach (preg_split('/[^\p{L}-]+/u', mb_strtolower($text)) ?: [] as $w) if (mb_strlen($w) > 2) foreach (array_slice($this->word->analyze($w), 0, 1) as $a) $lemmas[] = (string)$a['lemma'];
        $this->world->setContext(['lemmas' => array_values(array_unique($lemmas)), 'concepts' => $about !== null ? [$about] : []]);
    }

    /** Понятие по тексту значения: слово или сочетание («печь», «каменный уголь», «резать»). */
    public function bind(string $text, bool $act = false): ?string
    {
        $t = mb_strtolower(self::strip($text));
        if ($t === '') return null;
        // Заготовки «new:…» — не понятия; есть с тем же именем настоящее («new:процесс» и obj:process) — оно.
        $real = function (?string $c) {
            if ($c === null || !str_starts_with($c, 'new:')) return $c;
            $c2 = $this->world->concept($c);
            foreach ($this->world->findAllByName((string)($c2['head'] ?? ''), array_values(array_filter(explode(' ', (string)($c2['mods'] ?? ''))))) as $x) if (!str_starts_with($x, 'new:')) return $x;
            return null;
        };
        // Назначение и умение — действие: первое слово глаголом («сохранять текущее состояние» → сохранять), не существительное.
        if ($act) {
            $v = preg_split('/\s+/u', $t)[0];
            if (($c = $real($this->world->findByName($v, []))) !== null && str_starts_with($c, 'act:')) return $c;
            foreach ($this->word->analyze($v) as $a) if (($c = $real($this->world->findByName((string)$a['lemma'], []))) !== null && str_starts_with($c, 'act:')) return $c;
            return null;
        }
        if (!str_contains($t, ' ')) {
            if (($c = $real($this->world->findByName($t, []))) !== null) return $c;
            foreach ($this->word->analyze($t) as $a) if (($c = $real($this->world->findByName((string)$a['lemma'], []))) !== null) return $c;
        }
        foreach ($this->parser->understand((new RitaPerceive())->units($t))['nps'] as $n) {
            if (!is_string($n['head'] ?? null)) continue;
            $mods = array_values(array_filter(array_map(fn($x) => $x['lemma'] ?? null, $n['mods'] ?? [])));
            return $real($this->world->findByName((string)$n['head'], $mods) ?? $this->world->findByName((string)$n['head'], []));
        }
        return null;
    }

    /** Разбор Риты: связи предложений рассказа её чтением (RitaRead без записи), подлежащее по умолчанию — понятие рассказа. */
    public function rita(string $about, string $text): array
    {
        $reader = new RitaRead($this->mem, $this->word, false);
        $learner = new RitaLearn($this->mem, $this->world, $this->word);
        $out = [];
        // Текст учителя — без опечаток: слово из словаря не «исправляется» к осмысленному («клюва» — не «клюква»),
        // исправление остаётся для речи человека и распознанного голоса.
        $parser = new RitaSentence($this->word, $this->mem, new RitaTrace(), fn(string $l): bool => true);
        foreach (preg_split('/(?<=[.!?…])\s+/u', trim($text)) ?: [] as $s) {
            if (mb_strlen($s) < 4) continue;
            $r = $reader->readSentence($parser, $this->world, $learner, $s, $about, 'parse');
            foreach ($r['claims'] as [$rel, $cs, $co]) {
                if (!isset(array_flip(self::FIELDS)[$rel]) || !is_string($cs) || !is_string($co) || $co === '' || str_starts_with($co, 'new:') || str_starts_with($cs, 'new:')) continue;
                if ($this->world->concept($cs) === null || $this->world->concept($co) === null) continue;
                $out["{$cs}|{$rel}|{$co}"] = [$cs, $rel, $co, $this->line($cs, $rel, $co), null];
            }
        }
        return array_values($out);
    }

    /**
     * Правило из примера (D-184m): проверенная связь subj —rel→ obj, которую Рита не выделила. В предложениях рассказа —
     * группа, привязанная к obj; её предлог и падеж при глаголе предложения — кандидат правила «глагол + предлог +
     * падеж → связь». → [scheme, head, prep, gram, rel, theme] или null
     */
    public function pattern(string $text, string $subj, string $rel, string $obj): ?array
    {
        if (in_array($rel, ['is_a', 'used_for', 'can'], true)) return null;   // род — связкой, действия — глаголом, не группой
        foreach (preg_split('/(?<=[.!?…])\s+/u', trim($text)) ?: [] as $s) {
            $sit = $this->parser->understand((new RitaPerceive())->units($s));
            $hit = null; $subjNp = null;
            foreach ($sit['nps'] as $n) {
                if (!is_string($n['head'] ?? null)) continue;
                $mods = array_values(array_filter(array_map(fn($x) => $x['lemma'] ?? null, $n['mods'] ?? [])));
                $c = $this->world->findByName((string)$n['head'], $mods) ?? $this->world->findByName((string)$n['head'], []);
                if ($c === $obj || ($c !== null && $this->world->isa($c, $obj))) $hit ??= $n;
                if ($c === $subj || (($n['pos'] ?? '') === 'PRON')) $subjNp ??= $n;
            }
            if ($hit === null) continue;
            $verb = $sit['verb'] ?? null;
            // Вспомогательный глагол («может состоять», «начинает расти») — правило о главном, неопределённой форме.
            if (in_array($verb, ['мочь', 'уметь', 'начинать', 'начать', 'стать', 'становиться', 'продолжать', 'хотеть', 'любить', 'пытаться', 'стараться'], true)) {
                $verb = null;
                foreach ($sit['verbs'] as $v) if (in_array('inf', (array)($v['grams'] ?? []), true)) { $verb = (string)$v['lemma']; break; }
                if ($verb === null) continue;
            }
            $gram = (array)($hit['cases'] ?? []);
            if (count($gram) !== 1 || $gram[0] === 'nom') continue;   // падеж неоднозначен или это подлежащее — правило не вывести
            if ($verb !== null) {
                $theme = $subjNp !== null && in_array('acc', (array)$subjNp['cases'], true) && !in_array('nom', (array)$subjNp['cases'], true) ? 'obj' : 'subj';
                return ['verb', (string)$verb, (string)($hit['prep'] ?? ''), (string)$gram[0], $rel, $theme];
            }
            if ($sit['copula'] === 'yes' && ($hit['prep'] ?? null) !== null) return ['copula_attr', '', (string)$hit['prep'], (string)$gram[0], $rel, 'left'];
        }
        return null;
    }

    /** Учесть пример: за правило (подтвердилось) или против (строка по нему отвергнута). → статус правила */
    public function learnPattern(array $p, string $concept, bool $good): string
    {
        [$sch, $head, $prep, $gram, $rel, $theme] = $p;
        $row = $this->mem->row('SELECT support, fail, seen, status FROM rita_extract_learn WHERE scheme = ? AND head = ? AND prep = ? AND gram = ? AND rel = ?', [$sch, $head, $prep, $gram, $rel]);
        $seen = json_decode((string)($row['seen'] ?? '[]'), true) ?: [];
        $support = (int)($row['support'] ?? 0); $fail = (int)($row['fail'] ?? 0);
        if ($good && !in_array($concept, $seen, true)) { $seen[] = $concept; $support++; }
        if (!$good) $fail++;
        // Один и тот же «глагол + предлог + падеж» у разных связей — правило включается, только если эта связь явно
        // преобладает (не меньше 70% подтверждений этого сочетания).
        $others = (int)$this->mem->value('SELECT COALESCE(SUM(support), 0) FROM rita_extract_learn WHERE scheme = ? AND head = ? AND prep = ? AND gram = ? AND rel <> ?', [$sch, $head, $prep, $gram, $rel]);
        $status = $fail > $support ? 'off' : ($support >= 2 && $support >= 0.7 * ($support + $others) ? 'active' : 'candidate');
        $this->mem->exec('REPLACE INTO rita_extract_learn (scheme, head, prep, gram, rel, theme, support, fail, status, seen, at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$sch, $head, $prep, $gram, $rel, $theme, $support, $fail, $status, json_encode(array_slice($seen, -20), JSON_UNESCAPED_UNICODE), gmdate('c')]);
        return $status;
    }

    /**
     * Замер пропусков по разобранным рассказам: доля привязанных строк учителя, которые Рита выделила сама.
     * → {stories, alice, hit, recall}
     */
    public function bench(int $limit = 200): array
    {
        // Строка Алисы «из текста», если слово её значения есть в рассказе (по леммам): её Рита может и должна найти
        // сама; остальное — домысел учителя (D-226l). Пропуски из текста — с предложением, где лежит значение.
        $a = 0; $hit = 0; $n = 0; $stated = 0; $hitStated = 0; $misses = [];
        foreach ($this->mem->rows('SELECT concept, alice FROM rita_parse WHERE alice IS NOT NULL AND alice <> \'\' ORDER BY at DESC LIMIT ' . (int)$limit) as $r) {
            $text = '';
            foreach ($this->mem->rows("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'told' ORDER BY n", [$r['concept']]) as $t) { if (mb_strlen($text) > 700) break; $text .= trim((string)$t['note_ru']) . ' '; }
            if ($this->world->concept((string)$r['concept']) === null) continue;
            $n++;
            $rita = [];
            foreach ($this->rita((string)$r['concept'], $text) as $x) $rita["{$x[0]}|{$x[1]}|{$x[2]}"] = true;
            $marked = (bool)preg_match('/←|<-/u', (string)$r['alice']);
            $sents = preg_split('/(?<=[.!?…])\s+/u', trim($text)) ?: [];
            $lemmas = [];
            foreach ($sents as $k => $s1) foreach ($this->parser->understand((new RitaPerceive())->units($s1))['readings'] as $rd) if (is_string($rd['lemma'] ?? null)) $lemmas[$rd['lemma']][$k] = true;
            foreach ($this->read((string)$r['alice'], (string)$r['concept']) as $x) {
                if ($x[0] === null || $x[2] === null || in_array($x[1], ['is_a', 'used_for', 'can'], true)) continue;
                if ($marked && (!empty($x[7]) || (string)($x[6] ?? '') === '')) continue;   // размечено: вывод — не пропуск
                $a++; $ok = isset($rita["{$x[0]}|{$x[1]}|{$x[2]}"]); if ($ok) $hit++;
                $c = $this->world->concept((string)$x[2]);
                $head = $c !== null ? (string)$c['head'] : '';
                if ($head === '' || !isset($lemmas[$head])) continue;
                $stated++; if ($ok) { $hitStated++; continue; }
                if (count($misses) < 60) $misses[] = ['line' => $this->line((string)$x[0], (string)$x[1], (string)$x[2]), 'rel' => $x[1], 'sentence' => $sents[array_key_first($lemmas[$head])] ?? ''];
            }
        }
        return ['stories' => $n, 'alice' => $a, 'hit' => $hit, 'recall' => $a ? round(100 * $hit / $a, 1) : 0,
            'stated' => $stated, 'hit_stated' => $hitStated, 'recall_stated' => $stated ? round(100 * $hitStated / $stated, 1) : 0, 'misses' => $misses];
    }

    /**
     * Гипотезы по аналогии (D-187m): виды того же рода — что у большинства из них есть (не меньше двух и 25%), то,
     * вероятно, есть и у понятия. → [[subj, rel, obj, line, 'гипотеза']]
     */
    public function hypotheses(string $concept, int $limit = 6): array
    {
        // Соседи по роду; у ближайшего рода их мало — род выше (до двух ступеней).
        $sibs = [];
        for ($g = $this->world->genus($concept), $up = 0; $g !== null && $up < 2 && count($sibs) < 3; $g = $this->world->genus($g), $up++)
            $sibs = array_values(array_unique(array_merge($sibs, array_filter(array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ? AND status IN ('kb', 'confirmed') AND subj <> ? LIMIT 60", [$g, $concept]), 'subj'), 'is_string'))));
        if (count($sibs) < 2) return [];
        $rels = "'" . implode("', '", array_diff(self::FIELDS, ['is_a'])) . "'";
        $in = implode(',', array_fill(0, count($sibs), '?'));
        $out = [];
        foreach ($this->mem->rows("SELECT rel, obj, COUNT(DISTINCT subj) n FROM rita_relation WHERE subj IN ({$in}) AND rel IN ({$rels}) AND status IN ('kb', 'confirmed') GROUP BY rel, obj HAVING n >= 2 ORDER BY n DESC LIMIT 40", $sibs) as $r) {
            if ((int)$r['n'] < 0.25 * count($sibs)) continue;
            $o = (string)$r['obj'];
            if ($this->world->concept($o) === null || $this->mem->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$concept, $r['rel'], $o])) continue;
            $out[] = [$concept, (string)$r['rel'], $o, $this->line($concept, (string)$r['rel'], $o), 'гипотеза'];
            if (count($out) >= $limit) break;
        }
        return $out;
    }

    /**
     * Сравнение и третий вариант. → {both, alice_only, rita_only, unbound, third: [[subj, rel, obj, line, from]]}
     * from — «оба», «Алиса», «моё».
     */
    public function compare(array $alice, array $rita, RitaVerify $verify, array $hyp = []): array
    {
        $key = fn($x) => "{$x[0]}|{$x[1]}|{$x[2]}";
        $a = []; $unbound = []; $rejected = [];
        foreach ($alice as $x) if ($x[0] !== null && $x[2] !== null) $a[$key($x)] = $x; else $unbound[] = ['line' => $x[3], 'why' => $x[4]] + (($x[5] ?? null) !== null && !in_array($x[1], ['used_for', 'can'], true) ? ['value' => $x[5]] : []);
        $r = []; foreach ($rita as $x) $r[$key($x)] = $x;
        $third = [];
        foreach ($a as $k => $x) {
            $bad = $verify->sanity($x[0], $x[1], $x[2]);
            if ($bad !== null) { $rejected[] = ['line' => $this->line($x[0], $x[1], $x[2]), 'why' => $bad]; continue; }
            $third[] = [$x[0], $x[1], $x[2], $this->line($x[0], $x[1], $x[2]), isset($r[$k]) ? 'оба' : 'Алиса', (string)($x[6] ?? ''), (bool)($x[7] ?? false)];
        }
        foreach ($r as $k => $x) if (!isset($a[$k]) && $verify->sanity($x[0], $x[1], $x[2]) === null) $third[] = [$x[0], $x[1], $x[2], $x[3], 'моё'];
        // Гипотезы по аналогии: совпала со строкой учителя — подтверждение («оба»), иначе — на проверку как гипотеза.
        foreach ($hyp as $x) {
            $k = $key($x);
            if (isset($a[$k])) { foreach ($third as &$t) if ($key($t) === $k) $t[4] = 'оба'; unset($t); continue; }
            if (!isset($r[$k]) && $verify->sanity($x[0], $x[1], $x[2]) === null) $third[] = $x;
        }
        // Пропуск Риты — только строка из текста: вывод учителя чтение и не должно находить (D-189m).
        $missText = count(array_filter(array_diff_key($a, $r), fn($x) => empty($x[7])));
        return ['both' => count(array_intersect_key($a, $r)), 'alice_only' => count(array_diff_key($a, $r)), 'alice_only_text' => $missText, 'rita_only' => count(array_diff_key($r, $a)),
            'unbound' => $unbound, 'rejected' => $rejected, 'third' => $third];
    }

    /** Ответ учителя по строкам: «3: нет — …». → [n => ['ok' => bool, 'why' => string]] */
    /**
     * Шифр места незнакомого понятия (D-183m): «шифр: полоска | род: деталь | область: одежда | связи: материал = ткань».
     * Рита заводит понятие по шифру: род — понятие картины мира, область — по названию области или её понятия, а не
     * найдена — область понятия рассказа (контекст). → [{name, genus, domain, links: [[rel, obj]], why}]
     */
    public function ciphers(string $reply, ?string $about = null, ?string $topic = null): array
    {
        $out = []; $seen = false;
        // Без «шифр:» — строки «род: …», «область: …», «связи: …» о самой теме.
        if ($topic !== null && !preg_match('/шифр\s*:/iu', $reply)) {
            $kv = [];
            foreach (preg_split('/\R|\|/u', $reply) ?: [] as $l) if (preg_match('/^\s*[*\-•]?\s*(род|область|связи)\s*:\s*(.+)$/iu', trim(str_replace('*', '', $l)), $mm)) $kv[] = mb_strtolower($mm[1]) . ': ' . trim($mm[2]);
            if ($kv !== []) $reply = "шифр: {$topic} | " . implode(' | ', $kv);
        }
        foreach (preg_split('/\R/u', $reply) ?: [] as $raw) {
            $l = trim(preg_replace('/^[\s\d.)*\-•]+/u', '', $raw));
            if (!preg_match('/^шифр\s*:\s*([^|]+)\|(.+)$/iu', $l, $m)) continue;
            $seen = true;
            $name = mb_strtolower(self::strip($m[1]));
            $parts = [];
            foreach (explode('|', $m[2]) as $p) if (preg_match('/^\s*([а-яё_ ]+?)\s*:\s*(.+)$/u', $p, $pm)) $parts[mb_strtolower(trim($pm[1]))] = self::strip($pm[2]);
            $genus = isset($parts['род']) ? $this->bind($parts['род']) : null;
            $domain = isset($parts['область']) ? $this->domainOf($parts['область']) : null;
            $domain ??= $about !== null ? $this->mem->value('SELECT domain FROM rita_domain_member WHERE concept = ? ORDER BY LENGTH(domain) DESC LIMIT 1', [$about]) : null;
            if ($domain === null && $genus !== null) $domain = $this->mem->value('SELECT domain FROM rita_domain_member WHERE concept = ? ORDER BY LENGTH(domain) DESC LIMIT 1', [$genus]);
            $links = [];
            foreach (preg_split('/\s*;\s*/u', (string)($parts['связи'] ?? '')) ?: [] as $ln) {
                if (!preg_match('/^([а-яё_ ]+?)\s*=\s*(.+)$/u', trim($ln), $lm) || !isset(self::FIELDS[str_replace(' ', '_', mb_strtolower(trim($lm[1])))])) continue;
                $rel = self::FIELDS[str_replace(' ', '_', mb_strtolower(trim($lm[1])))];
                if ($rel === 'is_a') continue;
                foreach (preg_split('/\s*,\s*/u', $lm[2]) ?: [] as $v) if (($o = $this->bind($v, in_array($rel, ['used_for', 'can'], true))) !== null) $links[] = [$rel, $o];
            }
            $out[] = ['name' => $name, 'genus' => $genus, 'domain' => is_string($domain) ? $domain : null, 'links' => $links,
                'why' => $genus === null ? 'род «' . ($parts['род'] ?? '—') . '» мне незнаком' : ($domain === null ? 'область не найдена' : null)];
        }
        return $out;
    }

    /** Область по названию: «биология», «зоология», «одежда» — понятие области или код dom:… */
    public function domainOf(string $text): ?string
    {
        $t = mb_strtolower(trim($text));
        if (str_starts_with($t, 'dom:') && $this->mem->value('SELECT 1 FROM rita_domain WHERE id = ?', [$t])) return $t;
        foreach (preg_split('/[\s\/.,>]+/u', $t) ?: [] as $w) if ($w !== '' && ($c = $this->bind($w)) !== null && ($d = $this->mem->value('SELECT id FROM rita_domain WHERE concept = ?', [$c])) !== null) $found = (string)$d;
        return $found ?? null;
    }

    /** Исправление учителя в пояснении: строка после «верно:» / «правильно:». */
    public static function correction(string $why): string
    {
        return preg_match('/(?:верно|правильно)\s*:\s*(.+)$/iu', $why, $m) ? trim($m[1]) : '';
    }

    public static function verdicts(string $reply): array
    {
        $out = [];
        foreach (preg_split('/\R/u', $reply) ?: [] as $l) {
            $l = trim(str_replace(['**', '*'], '', $l));
            if (preg_match('/^\s*(\d+)\s*[.:)\-—]\s*(да|нет|верно|неверно)\b[\s,.:—-]*(.*)$/iu', $l, $m)) {}
            // «1. Ренессанс — это стиль. — нет — почему: …» — строка повторена, вердикт после тире.
            elseif (preg_match('/^\s*(\d+)\s*[.:)]\s*.*?\s[—–-]\s*(да|нет|верно|неверно)\b[\s,.:—–-]*(.*)$/iu', $l, $m)) {}
            else continue;
            $ok = in_array(mb_strtolower($m[2]), ['да', 'верно'], true);
            $out[(int)$m[1]] = ['ok' => $ok, 'why' => trim(preg_replace('/^почему\s*:\s*/iu', '', trim($m[3])))];
        }
        return $out;
    }
}

/**
 * Быстрая проверка самоизученного (D-183m): правила Риты — без учителя, мгновенно; учитель — пакетами по двадцать
 * строк псевдокода с ловушками.
 */
final class RitaVerify
{
    /** Пустые роды: «X — это понятие / предмет» — не ложь, но и не знание (D-188m); учитель — тоже (T10, D-264m). */
    public const EMPTY_GENERA = ['понятие', 'предмет', 'объект', 'вещь', 'сущность', 'общий понятие', 'общее понятие', 'явление', 'штука', 'нечто'];

    public function __construct(private RitaMemory $mem, private RitaWorld $world) {}

    /** Сколько видов под понятием (по is_a, все уровни; счёт останавливается на 30 — больше не нужно). */
    public function descendants(string $id, int $cap = 30): int
    {
        static $kids = null;
        $kids ??= (function () { $k = []; foreach ($this->mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'is_a'") as $r) $k[(string)$r['obj']][] = (string)$r['subj']; return $k; })();
        $seen = [$id => true]; $queue = [$id]; $n = 0;
        while ($queue !== [] && $n < $cap) foreach ($kids[array_shift($queue)] ?? [] as $c) if (!isset($seen[$c])) { $seen[$c] = true; $queue[] = $c; if (++$n >= $cap) break; }
        return $n;
    }

    /** Нарушение правил связи — причина или null: сама с собой, род по кругу, несовместимые роды, место не место. */
    public function sanity(string $subj, string $rel, string $obj): ?string
    {
        if ($subj === $obj) return 'связь с самим собой';
        // Общий род (тридцать и больше видов) не переподчиняется и не наделяется связями из ненадёжного источника: его
        // связи унаследуют все виды («понятие — это фольклор» сделало стекло «из сказки и легенды»). Это решает человек.
        if ($this->descendants($subj) >= 30) return 'общий род — связи наследуют все его виды, решает человек';
        if ($this->world->concept($subj) === null || $this->world->concept($obj) === null) return 'понятия нет в картине мира';
        if ($rel === 'is_a' && $this->world->isa($obj, $subj)) return 'род по кругу';
        // Пустой род: «X — это понятие / предмет / общее понятие» — не ложь, но и не знание (независимая проверка D-188m:
        // почти четверть подтверждённого).
        if ($rel === 'is_a' && in_array(trim(($this->world->concept($obj)['mods'] ?? '') . ' ' . ($this->world->concept($obj)['head'] ?? '')), self::EMPTY_GENERA, true)) return 'род слишком общий';
        // Род вместо значения («волк.место = млекопитающее») — ошибка; но хищник ест своих («щука ест рыбу»).
        if (!in_array($rel, ['is_a', 'part_of', 'eats'], true) && $this->world->isa($subj, $obj)) return 'это его род, а не ' . $rel;
        if ($rel === 'is_a') foreach ($this->mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'disjoint'") as $d)
            foreach ([[$d['subj'], $d['obj']], [$d['obj'], $d['subj']]] as [$x, $y]) if ($this->world->isa($subj, (string)$x) && $this->world->isa($obj, (string)$y) && !$this->world->isa($subj, $obj)) return 'несовместимые роды';
        if (!$this->world->linkTypeOk($subj, $rel, $obj)) return 'место — не место';
        return null;
    }

    /**
     * Пакет на проверку: самоизученные связи без решения (утверждения, извлечения, второго «нет») и ловушки —
     * чужое значение той же связи. → [{id, subj, rel, obj, decoy}]
     */
    public function pick(int $limit = 20, int $decoys = 4): array
    {
        // Перепроверка (:recheck) — первой: выделенное и проверенное одной Алисой ждёт второго, независимого «да».
        $done = "SELECT item FROM rita_self_mark WHERE action IN ('approve', 'remove')";
        $rows = $this->mem->rows("SELECT subj, rel, obj FROM rita_relation WHERE status = 'self' AND rel IN ('" . implode("', '", RitaParse::FIELDS) . "')
            AND ('rel:' || subj || '|' || rel || '|' || obj) NOT IN ({$done}) ORDER BY (source LIKE '%:recheck') DESC, RANDOM() LIMIT " . (int)$limit);
        $out = [];
        foreach ($rows as $r) $out[] = ['id' => "rel:{$r['subj']}|{$r['rel']}|{$r['obj']}", 'subj' => $r['subj'], 'rel' => $r['rel'], 'obj' => $r['obj'], 'decoy' => false];
        return $this->withDecoys($out, $decoys);
    }

    /**
     * Ловушки в пакет: предмет строки с чужим значением той же связи, если такой связи нет и она нелепа по роду.
     * $few — пакет из одной-двух строк (часть летописи, D-223a): ловушка строится и от единственной строки.
     */
    public function withDecoys(array $out, int $decoys, bool $few = false): array
    {
        $tries = 0;
        for ($i = 0; $i < $decoys && count($out) > ($few ? 0 : 2) && $tries < 80; $tries++) {
            $a = $out[array_rand($out)]; $b = $out[array_rand($out)];
            if ($a['decoy'] || $b['decoy'] || (!$few && ($a['subj'] === $b['subj'] || $a['obj'] === $b['obj']))) continue;
            $o = $this->mem->value('SELECT obj FROM rita_relation WHERE rel = ? AND subj <> ? ORDER BY RANDOM() LIMIT 1', [$a['rel'], $a['subj']]);
            if (!is_string($o) || $this->mem->value('SELECT 1 FROM rita_relation WHERE subj = ? AND obj = ?', [$a['subj'], $o]) || $this->world->isa($a['subj'], $o) || $this->world->isa($o, $a['subj'])) continue;
            // Ловушка не должна быть правдой по соседству: у рода предмета такой связи тоже нет.
            $g = $this->world->genus($a['subj']);
            if ($g !== null && $this->mem->value('SELECT 1 FROM rita_relation WHERE subj = ? AND obj = ?', [$g, $o])) continue;
            if (!$this->far($a['subj'], $o)) continue;
            array_splice($out, random_int(0, count($out)), 0, [['id' => 'decoy', 'subj' => $a['subj'], 'rel' => $a['rel'], 'obj' => $o, 'decoy' => true]]);
            $i++;
        }
        return $out;
    }

    /** Далеко ли понятия друг от друга: нет общей ветви областей (dom:a.b) — ловушка заведомо нелепа, а не спорна. */
    public function far(string $a, string $b): bool
    {
        $br = function (string $x): array {
            $d = array_column($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ?', [$x]), 'domain');
            if ($d === [] && ($g = $this->world->genus($x)) !== null) $d = array_column($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ?', [$g]), 'domain');
            return array_unique(array_map(fn($y) => implode('.', array_slice(explode('.', (string)$y), 0, 2)), $d));
        };
        $da = $br($a); $db = $br($b);
        return $da !== [] && $db !== [] && array_intersect($da, $db) === [];
    }

    /** Ловушки для разбора: значения чужих связей при этом предмете — заведомо не про него. → [[subj, rel, obj]] */
    public function decoysFor(string $subj, int $n = 2): array
    {
        $out = [];
        $rels = "'" . implode("', '", array_diff(RitaParse::FIELDS, ['is_a'])) . "'";
        foreach ($this->mem->rows("SELECT rel, obj FROM rita_relation WHERE status = 'kb' AND rel IN ({$rels}) AND subj <> ? ORDER BY RANDOM() LIMIT 60", [$subj]) as $r) {
            $o = (string)$r['obj'];
            if ($this->world->concept($o) === null || $this->mem->value('SELECT 1 FROM rita_relation WHERE subj = ? AND obj = ?', [$subj, $o]) || $this->world->isa($subj, $o) || $this->world->isa($o, $subj)) continue;
            $g = $this->world->genus($subj);
            if ($g !== null && $this->mem->value('SELECT 1 FROM rita_relation WHERE subj = ? AND obj = ?', [$g, $o])) continue;
            if (!$this->far($subj, $o)) continue;
            $out[] = [$subj, (string)$r['rel'], $o];
            if (count($out) >= $n) break;
        }
        return $out;
    }

    /**
     * Решения по пакету: ловушку приняли — утверждений нет (только «нет» учитываются); «да» — утвердить (учитель-модель
     * этим только предлагает, переносит супервизор: RitaSelf::approve, П-246);
     * первое «нет» — замечание; второе «нет» — извлечь. → {approved, flagged, removed, trusted}
     */
    public function apply(array $items, array $verdicts, RitaSelf $self, string $by): array
    {
        $trusted = true;
        foreach ($items as $i => $it) if ($it['decoy'] && ($verdicts[$i + 1]['ok'] ?? false)) $trusted = false;
        $res = ['approved' => 0, 'flagged' => 0, 'removed' => 0, 'trusted' => $trusted, 'decoys_caught' => 0];
        foreach ($items as $i => $it) {
            $v = $verdicts[$i + 1] ?? null;
            if ($it['decoy']) { if ($v !== null && !$v['ok']) $res['decoys_caught']++; continue; }
            if ($v === null) continue;
            if ($v['ok']) {
                if ($trusted && $self->approve($it['id'], $by)) {
                    $res['approved']++;
                    // Род нового понятия подтверждён — и само понятие.
                    if ($it['rel'] === 'is_a' && $this->mem->value("SELECT 1 FROM rita_concept WHERE id = ? AND status = 'self'", [$it['subj']])) $self->approve("concept:{$it['subj']}", $by);
                }
                continue;
            }
            $before = (int)$this->mem->value("SELECT COUNT(*) FROM rita_self_mark WHERE item = ? AND action = 'flag' AND by_whom = ?", [$it['id'], $by]);
            if ($before >= 1) { if ($self->remove($it['id'], $by)) $res['removed']++; }
            else { $self->flag($it['id'], 'Алиса: неверно' . ($v['why'] !== '' ? ' — ' . $v['why'] : ''), $by); $res['flagged']++; }
        }
        return $res;
    }
}
