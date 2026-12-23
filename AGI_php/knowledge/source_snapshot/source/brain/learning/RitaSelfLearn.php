<?php
declare(strict_types=1);

require_once __DIR__ . '/../knowledge/world/RitaLearned.php';

/**
 * Самообучение (Rita/docs/43-SELF-LEARNING.md, D-258r): Рита сама выводит правила из текстов и применяет их.
 *
 * Методика — строки rita_order learn.* (пишет руководитель): пороги, что считать опорой костяка, какая опора к какому
 * виду знания. Правила — rita_learn_rule (выводит Рита): конструкции предложений (construct) и строки связи слов
 * (syntax), со статусом, опорой, примерами и причиной решения. Знания — rita_learn_knowledge: что сказано в тексте,
 * разобранное принятой конструкцией, с цитатой. Мера — на проверочной части корпуса, которую Рита при выводе не видит.
 *
 *   run(files, opts) → { run, before, after, construct: {…}, syntax: {…}, knowledge }
 *   definition(lemmas) → ?{ obj, quote, source } — выученное определение для ответа «что такое …»
 */
final class RitaSelfLearn
{
    private array $method = [];
    private array $kinds = [];
    private array $anchors = ['pos' => [], 'punct' => [], 'lemma' => [], 'verb' => false];
    private array $skipSlot = [];
    private array $skipAnchor = [];
    private array $boundary = [];
    private array $roles = [];
    private array $termSkip = [];

    public function __construct(private RitaMemory $mem, private RitaWord $word, private RitaSentence $parser, private ?RitaTrace $trace = null)
    {
        // Базы, созданные до новых столбцов (CREATE TABLE IF NOT EXISTS их не добавляет), получают недостающие столбцы.
        foreach (['term' => 'VARCHAR(200)', 'genus' => 'VARCHAR(120)'] as $col => $type) {
            try { $mem->pdo->query("SELECT {$col} FROM rita_learn_knowledge LIMIT 0"); }
            catch (Throwable) { try { $mem->pdo->exec("ALTER TABLE rita_learn_knowledge ADD COLUMN {$col} {$type}"); } catch (Throwable) { } }
        }
        foreach ($mem->rows("SELECT tbl, key_name, dir FROM rita_order WHERE version = 1 AND tbl LIKE 'learn.%' ORDER BY tbl, n") as $r) {
            match ((string)$r['tbl']) {
                'learn.method' => $this->method[(string)$r['key_name']] = (string)$r['dir'],
                'learn.kind' => $this->kinds[(string)$r['key_name']] ??= (string)$r['dir'],
                'learn.slot' => $this->skipSlot[(string)$r['key_name']] = true,
                'learn.anchor_skip' => $this->skipAnchor[(string)$r['key_name']] = true,
                'learn.boundary' => $this->boundary[(string)$r['key_name']] = true,
                'learn.role' => $this->roles[(string)$r['key_name']] = (string)$r['dir'],
                'learn.term_skip' => $this->termSkip[(string)$r['key_name']] = true,
                'learn.anchor' => $r['dir'] === 'verb' ? $this->anchors['verb'] = true : $this->anchors[(string)$r['dir']][(string)$r['key_name']] = true,
                default => null,
            };
        }
    }

    private function m(string $k, float $def): float { return isset($this->method[$k]) ? (float)$this->method[$k] : $def; }

    // ── Корпус ──────────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Тексты → предложения с разбором. Единица корпуса — текст, а у книги с главами (не меньше holdout глав) — глава:
     * каждая holdout-я единица по порядку — проверочная (на ней не учатся, на ней меряют).
     */
    public function corpus(array $files, int $limitPerFile = 0): array
    {
        sort($files);
        $every = max(2, (int)$this->m('holdout', 5));
        $reader = new RitaRead($this->mem, $this->word);
        $units = [];
        foreach ($files as $f) {
            $book = RitaRead::extract($f);
            $name = basename(dirname($f)) . '/' . pathinfo($f, PATHINFO_FILENAME);
            $chapters = $book['chapters'];
            // Сплошная книга без глав (больше chunk_chars знаков) — части по абзацам, чтобы и в ней были проверочные.
            $size = (int)$this->m('chunk_chars', 100000);
            if (count($chapters) < $every && strlen(implode('', array_column($chapters, 1))) > $size) {
                $paras = preg_split('/\n\s*\n|\r?\n(?=\s{2,}|\S)/u', implode("\n\n", array_column($chapters, 1))) ?: [];
                $parts = max($every * 2, 10); $per = (int)ceil(count($paras) / $parts);
                $chapters = [];
                foreach (array_chunk($paras, max(1, $per)) as $k => $chunk) $chapters[] = ['часть ' . ($k + 1), implode("\n\n", $chunk)];
            }
            if (count($chapters) >= $every) foreach ($chapters as $k => $ch) $units[] = [$name . '#' . ($k + 1), ['chapters' => [$ch]] + $book];
            else $units[] = [$name, $book];
        }
        $out = ['learn' => [], 'check' => [], 'files' => ['learn' => [], 'check' => []]];
        foreach ($units as $k => [$name, $book]) {
            $part = ($k % $every) === $every - 1 ? 'check' : 'learn';
            $out['files'][$part][] = $name;
            $sents = $reader->sentences($book);
            if ($limitPerFile > 0) $sents = array_slice($sents, 0, $limitPerFile);
            foreach ($sents as $n => [, $text]) {
                if (mb_strlen($text) < 8 || mb_strlen($text) > 300) continue;
                if (($this->method['unglue'] ?? '') === 'yes') $text = $this->unglue($text);
                // Правило чтения: короткая черта или дефис между пробелами — тире («близнецы – это индивидуальности»).
                $text = (string)preg_replace('/(?<=\s)[–-](?=\s)/u', '—', $text);
                $sit = $this->parser->understand((new RitaPerceive())->units($text));
                // Компактно: у слова — только то, что читают ученики; вход разбора — только где есть несвязанные (песочница).
                $tree = $sit['tree'];
                $tree['words'] = array_map(fn($w) => ['i' => $w['i'], 'word' => $w['word'], 'lemma' => $w['lemma'], 'pos' => $w['pos'], 'class' => $w['class'] ?? '',
                    'head' => $w['head'], 'link' => $w['link'], 'feats' => ['case' => $w['feats']['case'] ?? []]], $tree['words']);
                $out[$part][] = ['file' => $name, 'n' => $n + 1, 'text' => $text, 'in' => $tree['loose'] !== [] ? ($sit['tree_in'] ?? []) : [], 'dashes' => $sit['dashes'] ?? [],
                    'names' => $tree['loose'] !== [] ? ($sit['names'] ?? []) : [], 'tree' => $tree];
                unset($sit);
            }
        }
        return $out;
    }

    private array $known = [];

    /**
     * Правило чтения (learn.method unglue): незнакомое слово, склеенное из двух знакомых, — два слова. В текстах книг
     * при переводе в .txt пропадают пробелы вокруг выделенного: «называетсяэнтимемой», «этоформа мышления». Разрез —
     * там, где левая часть длиннее всего и обе части знакомы.
     */
    public function unglue(string $text): string
    {
        return (string)preg_replace_callback('/\p{L}{6,}/u', function ($m) {
            $w = $m[0];
            if ($this->knows($w)) return $w;
            $n = mb_strlen($w);
            for ($i = $n - 2; $i >= 2; $i--) {
                $l = mb_substr($w, 0, $i); $r = mb_substr($w, $i);
                if ($this->knows($l) && $this->knows($r) && (mb_strlen($l) > 2 || mb_strlen($r) > 3)) return $l . ' ' . $r;
            }
            return $w;
        }, $text);
    }

    private function knows(string $w): bool
    {
        $k = mb_strtolower($w);
        return $this->known[$k] ??= $this->word->analyze($k) !== [];
    }

    // ── Костяк предложения ─────────────────────────────────────────────────────────────────────────────────────

    /**
     * Костяк: предложение делится на части по границам (learn.boundary: запятая, точка с запятой, двоеточие); костяк —
     * опора начальной части, если та начинается с союза («если …», «чтобы …», «когда …»), и опоры главной части — той,
     * где корень предложения: союзы (кроме learn.anchor_skip), тире, «это», главный глагол. Между опорами — места; части
     * после главной (придаточные «которые …») дописываются к последнему месту.
     * → { sig, anchors, slots: list<list<word>>, at: позиция каждой опоры в словах } или null — опор нет.
     */
    public function skeleton(array $s): ?array
    {
        $words = $s['tree']['words'] ?? [];
        $root = $s['tree']['root'] ?? null;
        $dash = array_flip($s['dashes'] ?? []);
        // Части предложения: [начало, конец) по границам.
        $parts = []; $from = 0;
        foreach ($words as $i => $w) if ($w['pos'] === 'PUNCT' && isset($this->boundary[$w['word']])) { $parts[] = [$from, $i]; $from = $i + 1; }
        $parts[] = [$from, count($words)];
        $main = 0;
        foreach ($parts as $k => [$a, $b]) if ($root !== null && $root >= $a && $root < $b) { $main = $k; break; }
        $anchorAt = function (int $i) use ($words, $root, $dash): ?string {
            $w = $words[$i];
            $lemma = (string)($w['lemma'] ?? mb_strtolower((string)$w['word']));
            if (isset($this->skipAnchor[$lemma])) return null;
            if (isset($this->anchors['pos'][$w['pos']]) || isset($this->anchors['lemma'][$lemma]) || ($this->anchors['verb'] && $i === $root && $w['pos'] === 'VERB')) return $lemma;
            return null;
        };
        $anchors = []; $slots = []; $at = [];
        // Начальная часть с союзом — условие или цель: одна опора и одно место.
        if ($main > 0) {
            [$a, $b] = $parts[0];
            $first = $a < $b ? $anchorAt($a) : null;
            if ($first !== null && isset($this->kinds[$first])) { $anchors[] = $first; $at[] = $a; $slots[] = array_values(array_filter(array_slice($words, $a + 1, $b - $a - 1), fn($w) => $w['pos'] !== 'PUNCT')); }
        }
        [$a, $b] = $parts[$main];
        $slots[] = [];
        for ($i = $a; $i < $b; $i++) {
            if (isset($dash[$i]) && isset($this->anchors['punct']['—'])) { $anchors[] = '—'; $at[] = $i; $slots[] = []; }
            $an = $anchorAt($i);
            if ($an !== null) { $anchors[] = $an; $at[] = $i; $slots[] = []; continue; }
            if ($words[$i]['pos'] !== 'PUNCT') $slots[count($slots) - 1][] = $words[$i];
        }
        if ($anchors === []) return null;
        // Методика (verb_slot_with_marker): есть метка вида знания («если», «чтобы», «—») — главный глагол без своей метки
        // обобщается до V: «если …, засыхает» и «если …, голодают» — одна конструкция правила.
        if (($this->method['verb_slot_with_marker'] ?? '') === 'yes' && array_filter($anchors, fn($a) => isset($this->kinds[$a])) !== [])
            foreach ($anchors as $k => $a) if ($root !== null && ($at[$k] ?? null) === $root && !isset($this->kinds[$a])) {
                // Глагол остаётся в тексте: начало места после опоры («дерево болеет»).
                $anchors[$k] = 'V';
                $slots[$k] = array_merge($slots[$k], [$words[$root]], $slots[$k + 1] ?? []);
                $slots[$k + 1] = [];
            }
        // Части после главной — продолжение последнего места («числа, которые делятся …»).
        foreach (array_slice($parts, $main + 1) as [$x, $y]) {
            // Стык частей — запятая в тексте места («ткань, по которой …»); в разборе места она не участвует.
            if ($slots[count($slots) - 1] !== []) $slots[count($slots) - 1][] = ['i' => $x - 1, 'word' => ',', 'lemma' => null, 'pos' => 'PUNCT', 'feats' => []];
            foreach (array_slice($words, $x, $y - $x) as $w) if ($w['pos'] !== 'PUNCT') $slots[count($slots) - 1][] = $w;
        }
        $max = (int)$this->m('max_anchors', 4);
        if (count($anchors) > $max) {
            // Длинный костяк — частный случай: правило — его начало; хвост — в последнем месте.
            $tail = array_merge(...array_slice($slots, $max));
            $anchors = array_slice($anchors, 0, $max); $at = array_slice($at, 0, $max);
            $slots = array_merge(array_slice($slots, 0, $max), [$tail]);
        }
        return ['sig' => implode('|', $anchors), 'anchors' => $anchors, 'slots' => $slots, 'at' => $at];
    }

    /** Вид знания конструкции по опорам и меткам методики (learn.kind); глагол без метки — связь. */
    private function kindOf(array $anchors, bool $hasVerb): string
    {
        foreach ($anchors as $a) if (isset($this->kinds[$a])) return $this->kinds[$a];
        return $hasVerb ? 'relation' : 'pattern';
    }

    /** Место заполнено: в нём есть слово-предмет (не только местоимение и служебное — learn.slot). */
    private function filled(array $slot): bool
    {
        foreach ($slot as $w) if (in_array($w['pos'], ['NOUN', 'ADJ', 'NUM', 'PROPN', 'VERB', 'X'], true) && !isset($this->skipSlot[$w['pos']])) return true;
        return false;
    }

    private static function text(array $slot): string
    {
        return trim((string)preg_replace('/\s+([,.;:!?])/u', '$1', implode(' ', array_map(fn($w) => (string)$w['word'], $slot))), ' ,');
    }

    /** Леммы слов-предметов места: «простыми числами» → «простой число». */
    private static function lemmas(array $slot, array $pos = ['NOUN', 'ADJ', 'PROPN', 'X']): string
    {
        return implode(' ', array_map(fn($w) => (string)($w['lemma'] ?? mb_strtolower((string)$w['word'])), array_filter($slot, fn($w) => in_array($w['pos'], $pos, true))));
    }

    // ── Ученик конструкций ─────────────────────────────────────────────────────────────────────────────────────

    /** Частые костяки → конструкции-кандидаты; проверка заполнения мест на проверочной части. */
    public function learnConstructs(array $corpus): array
    {
        $by = [];
        foreach (['learn', 'check'] as $part) foreach ($corpus[$part] as $s) {
            $sk = $this->skeleton($s);
            if ($sk === null) continue;
            $b = &$by[$sk['sig']];
            $b ??= ['anchors' => $sk['anchors'], 'learn' => 0, 'check' => 0, 'files' => [], 'fill' => ['learn' => 0, 'check' => 0], 'examples' => [], 'verb' => false];
            $b[$part]++;
            if ($part === 'learn') $b['files'][$s['file']] = true;
            $root = $s['tree']['root'] ?? null;
            if ($root !== null && ($s['tree']['words'][$root]['pos'] ?? '') === 'VERB') $b['verb'] = true;
            // Пример годный, если из него тем же разбором извлекается знание: оба места заполнены по роли опоры.
            $probe = ['id' => 'probe', 'kind' => $this->kindOf($sk['anchors'], $b['verb']), 'body' => ['anchors' => $sk['anchors']]];
            if ($this->extract($s, $probe) !== null) $b['fill'][$part]++;
            if (count($b['examples']) < 3 && $part === 'learn') $b['examples'][] = "{$s['file']}:{$s['n']}: {$s['text']}";
            unset($b);
        }
        $minS = (int)$this->m('min_support', 3); $minF = (int)$this->m('min_files', 2); $ratio = $this->m('fill_ratio', 0.6); $conf = (int)$this->m('confirm_support', 8);
        $out = ['hypotheses' => 0, 'status' => ['candidate' => 0, 'confirmed' => 0, 'rejected' => 0], 'rules' => []];
        foreach ($by as $sig => $b) {
            if ($b['learn'] < $minS) continue;
            $out['hypotheses']++;
            $kind = $this->kindOf($b['anchors'], $b['verb']);
            $files = count($b['files']);
            // Проверка на отложенных текстах: места заполняются так же часто; нет примеров там — по учебной части.
            $fillCheck = $b['check'] > 0 ? $b['fill']['check'] / $b['check'] : $b['fill']['learn'] / max(1, $b['learn']);
            $why = null;
            if ($files < $minF) $why = "только в одном тексте ({$files})";
            elseif ($fillCheck < $ratio) $why = sprintf('места заполнены в %d %% примеров, нужно %d %%', (int)round(100 * $fillCheck), (int)round(100 * $ratio));
            elseif ($kind === 'pattern') $why = 'вид знания не определён методикой — костяк без глагола и без метки';
            $status = $why !== null ? 'rejected' : ($b['learn'] >= $conf ? 'confirmed' : 'candidate');
            $why ??= sprintf('опора %d в %d текстах, места заполнены в %d %% проверочных примеров', $b['learn'], $files, (int)round(100 * $fillCheck));
            $out['status'][$status]++;
            $out['rules'][] = ['id' => 'construct:' . $sig, 'learner' => 'construct', 'body' => ['anchors' => $b['anchors'], 'kind' => $kind], 'kind' => $kind, 'status' => $status,
                'support' => $b['learn'], 'files' => $files, 'gain' => $b['fill']['learn'], 'harm' => $b['check'] - $b['fill']['check'], 'why' => $why, 'examples' => $b['examples']];
        }
        return $out;
    }

    /**
     * Знание из предложения по принятой конструкции. Определение — по роли опоры (learn.role): before — термин в месте
     * прямо перед опорой, определение — всё после неё («синус — это длина катета …»); ins — термин — слова в
     * творительном падеже главной части, определение — остальное («простыми называют числа, которые …»). Правило и
     * порядок действий — условие (цель) и следствие; связь — о чём (первое место) и что сказано (остальное).
     */
    public function extract(array $s, array $rule): ?array
    {
        $sk = $this->skeleton($s);
        if ($sk === null || $sk['sig'] !== implode('|', $rule['body']['anchors'])) return null;
        $kind = (string)$rule['kind'];
        $x = null; $y = null; $rel = implode('…', $sk['anchors']);
        if ($kind === 'definition') {
            foreach ($sk['anchors'] as $k => $an) {
                $role = $this->roles[$an] ?? null;
                if ($role === 'before') { $x = $sk['slots'][$k]; $y = array_merge(...array_slice($sk['slots'], $k + 1)); $rel = $an; break; }
                if ($role === 'ins') {
                    // Термин — слова в творительном подряд рядом с опорой: сразу перед ней или сразу после.
                    $before = $sk['slots'][$k]; $after = $sk['slots'][$k + 1] ?? [];
                    $isIns = fn($w) => in_array('ins', (array)($w['feats']['case'] ?? []), true) && in_array($w['pos'], ['NOUN', 'ADJ'], true);
                    $x = [];
                    for ($j = count($before) - 1; $j >= 0 && $isIns($before[$j]); $j--) array_unshift($x, $before[$j]);
                    if ($x === []) foreach ($after as $w) { if (!$isIns($w)) break; $x[] = $w; }
                    if ($x === []) return null;
                    $y = array_values(array_filter(array_merge(...array_slice($sk['slots'], $k + 1)), fn($w) => !in_array($w, $x, true)));
                    $rel = $an; break;
                }
            }
        }
        if ($x === null) {
            $content = array_values(array_filter($sk['slots'], fn($sl) => $this->filled($sl)));
            if (count($content) < 2) return null;
            $x = $content[0]; $y = array_merge(...array_slice($content, 1));
            if ($kind === 'relation') foreach (array_reverse($sk['anchors']) as $an) if (!isset($this->kinds[$an]) && preg_match('/^\p{L}{4,}$/u', $an)) { $rel = $an; break; }
        }
        // Начальные союз и частица — не термин: «И календарь — …», «Ведь струна — …».
        while ($x !== [] && in_array($x[0]['pos'], ['CONJ', 'PART'], true)) array_shift($x);
        if ($x === [] || $y === [] || !$this->filled($x) || !$this->filled($y)) return null;
        if ($kind === 'definition') {
            $content = array_values(array_filter($x, fn($w) => $w['pos'] !== 'PUNCT'));
            // Методика (learn.term_skip): квантор или указатель в начале термина — суждение («некоторые депутаты — юристы»).
            if (isset($this->termSkip[(string)($content[0]['lemma'] ?? '')])) return null;
            // Методика (term_max_words): термин короткий.
            if (count($content) > (int)$this->m('term_max_words', 4)) return null;
            // Правило мышления: термин — не обрывок предложения. Не начинается с предлога («в научном плане —») и не
            // содержит сказуемого («деталь должна прижиматься —», «насос известен давно —»).
            if (($content[0]['pos'] ?? '') === 'PREP') return null;
            foreach ($content as $w) if ($w['pos'] === 'VERB') return null;
            // Правило мышления: высказывание с подписью автора в конце — цитата («… — зеркало, в котором … В. Гёте»), а не
            // определение: определение безлично.
            $tail = array_values(array_filter($y, fn($w) => $w['pos'] !== 'PUNCT'));
            if ($tail !== [] && in_array(end($tail)['pos'], ['PROPN'], true)) return null;
            if (count($tail) >= 2 && preg_match('/^\p{Lu}$/u', (string)$tail[count($tail) - 2]['word']) && preg_match('/^\p{Lu}/u', (string)end($tail)['word'])) return null;
            // Методика (definition_no_neg): «киты — не рыбы» — отрицательное суждение.
            $y0 = array_values(array_filter($y, fn($w) => $w['pos'] !== 'PUNCT'))[0] ?? null;
            if (($this->method['definition_no_neg'] ?? '') === 'yes' && $y0 !== null && ($y0['lemma'] ?? '') === 'не') return null;
        }
        // Методика (term_no_prep): место с предлогом в начале — обстоятельство («в руке — тростинка»), а не термин.
        if ($kind === 'definition' && ($this->method['term_no_prep'] ?? '') === 'yes' && $this->prepBefore($s, $x)) return null;
        // Методика (learn.method definition_genus): у определения есть род — существительное в именительном («стадий —
        // греческая мера длины»); «каждое равенство — словами» не определение.
        if ($kind === 'definition' && ($this->method['definition_genus'] ?? '') === 'nom'
            && array_filter($y, fn($w) => $w['pos'] === 'NOUN' && in_array('nom', (array)($w['feats']['case'] ?? []), true)) === []) return null;
        $head = null;
        foreach ($x as $w) if ($w['pos'] === 'NOUN') { $head = (string)$w['lemma']; break; }
        // Ключ знания — леммы слов-предметов; у правила и порядка действий цель или условие — и глагол («вычислить хорду»).
        $subj = self::lemmas($x, $kind === 'definition' ? ['NOUN', 'ADJ', 'PROPN', 'X'] : ['NOUN', 'ADJ', 'PROPN', 'X', 'VERB']);
        if ($subj === '') return null;
        // Род определения — первое существительное в именительном с согласованными прилагательными перед ним.
        $genus = null;
        if ($kind === 'definition') foreach ($y as $j => $w) if ($w['pos'] === 'NOUN' && in_array('nom', (array)($w['feats']['case'] ?? []), true)) {
            $mods = [];
            for ($q = $j - 1; $q >= 0 && ($y[$q]['pos'] ?? '') === 'ADJ'; $q--) array_unshift($mods, (string)$y[$q]['lemma']);
            $genus = implode(' ', [...$mods, (string)$w['lemma']]);
            break;
        }
        return ['kind' => $kind, 'subj' => mb_substr($subj, 0, 120), 'head' => $head, 'genus' => $genus, 'term' => mb_substr(self::text($x), 0, 200), 'rel' => mb_substr($rel, 0, 60), 'obj' => self::text($y), 'quote' => $s['text'],
            'source' => "self:lecture:{$s['file']}:{$s['n']}", 'rule_id' => $rule['id']];
    }

    /** Перед первым словом места стоит предлог (в дереве: слово перед ним — PREP). */
    private function prepBefore(array $s, array $slot): bool
    {
        $first = $slot[0]['i'] ?? null;
        if ($first === null) return false;
        for ($j = (int)$first - 1; $j >= 0; $j--) {
            $w = $s['tree']['words'][$j] ?? null;
            if ($w === null || $w['pos'] === 'PUNCT') return false;
            if ($w['pos'] === 'PREP') return true;
            if (!in_array($w['pos'], ['ADJ', 'NUM', 'PRON'], true)) return false;
        }
        return false;
    }

    // ── Ученик связей слов ─────────────────────────────────────────────────────────────────────────────────────

    /**
     * Несвязанные слова: частые окружения → строки-кандидаты (dep — часть речи слова, head — часть речи соседа,
     * сторона и окно до трёх слов). Песочница: прирост на учебной части, применимость на проверочной.
     */
    public function learnSyntax(array $corpus): array
    {
        $env = [];
        foreach ($corpus['learn'] as $k => $s) foreach ($s['tree']['loose'] as $i) {
            $w = $s['tree']['words'][$i];
            for ($d = 1; $d <= 3; $d++) foreach (['left' => -1, 'right' => 1] as $side => $dir) {
                $h = $s['tree']['words'][$i + $dir * $d] ?? null;
                if ($h === null || $h['pos'] === 'PUNCT' || $h['pos'] === 'X') continue;
                $key = "{$w['pos']}>{$h['pos']}:{$side}:{$d}";
                $env[$key]['n'] = ($env[$key]['n'] ?? 0) + 1;
                $env[$key]['files'][$s['file']] = true;
            }
        }
        $minS = (int)$this->m('min_support', 3); $minF = (int)$this->m('min_files', 2); $conf = (int)$this->m('confirm_support', 8);
        uasort($env, fn($a, $b) => $b['n'] <=> $a['n']);
        $syntax = $this->parser->syntax();
        $base = ['learn' => self::looseCount($corpus['learn']), 'check' => self::looseCount($corpus['check'])];
        $out = ['hypotheses' => 0, 'status' => ['candidate' => 0, 'confirmed' => 0, 'rejected' => 0, 'question' => 0], 'rules' => [], 'base' => $base];
        $accepted = [];
        // Методика: сама Рита принимает только расширение известной пары (часть речи зависимого → главного) из правил
        // людей — другая сторона или окно. Новая пара («предлог при прилагательном») — вопрос учителю, не правило.
        $known = [];
        foreach ($syntax->rules() as $r) foreach (explode('|', (string)$r['dep']) as $d) foreach (explode('|', (string)$r['head']) as $h) $known["{$d}>{$h}"] = true;
        foreach (array_slice($env, 0, 40, true) as $key => $e) {
            if ($e['n'] < $minS) break;
            [$pair, $side, $win] = explode(':', $key);
            [$dep, $head] = explode('>', $pair);
            // Окно: ближайшее слово этой части речи на этой стороне не дальше win — одна строка на пару и сторону.
            if (isset($accepted["{$dep}>{$head}:{$side}"])) continue;
            $out['hypotheses']++;
            $row = ['n' => 9000 + $out['hypotheses'], 'dep' => $dep, 'head' => $head, 'side' => $side, 'win' => (int)$win, 'link' => 'learned', 'note_ru' => "выведено Ритой: {$dep} → {$head} {$side} в {$win}"];
            $trial = $syntax->withExtra([...array_values($accepted), $row]);
            $gain = self::looseCount($corpus['learn']) - self::looseCount($corpus['learn'], $trial) - array_sum(array_column($accepted, 'gain_l'));
            $gainCheck = $base['check'] - self::looseCount($corpus['check'], $trial) - array_sum(array_column($accepted, 'gain_c'));
            $files = count($e['files']);
            $why = null;
            if (!isset($known["{$dep}>{$head}"])) {
                $out['status']['question']++;
                $out['rules'][] = ['id' => "syntax:{$key}", 'learner' => 'syntax', 'body' => $row, 'kind' => null, 'status' => 'question', 'support' => $e['n'], 'files' => count($e['files']),
                    'gain' => 0, 'harm' => 0, 'why' => "новая пара {$dep} → {$head}: в правилах людей такой связи нет — вопрос учителю", 'examples' => []];
                continue;
            }
            if ($files < $minF) $why = "только в одном тексте";
            elseif ($gain < $minS) $why = "в песочнице связала {$gain} слов, нужно {$minS}";
            elseif ($gainCheck < 1) $why = 'на проверочных текстах не применилась ни разу — не обобщается';
            $status = $why !== null ? 'rejected' : ($gain >= $conf ? 'confirmed' : 'candidate');
            $why ??= "в песочнице связала {$gain} слов в учебной части и {$gainCheck} в проверочной";
            if ($status !== 'rejected') $accepted["{$dep}>{$head}:{$side}"] = $row + ['gain_l' => $gain, 'gain_c' => $gainCheck];
            $out['status'][$status]++;
            $out['rules'][] = ['id' => "syntax:{$key}", 'learner' => 'syntax', 'body' => array_diff_key($row, ['gain_l' => 1, 'gain_c' => 1]), 'kind' => null, 'status' => $status,
                'support' => $e['n'], 'files' => $files, 'gain' => max(0, $gain), 'harm' => 0, 'why' => $why, 'examples' => []];
        }
        $trial = $syntax->withExtra(array_values(array_map(fn($r) => array_diff_key($r, ['gain_l' => 1, 'gain_c' => 1]), $accepted)));
        $out['after'] = ['learn' => self::looseCount($corpus['learn'], $trial), 'check' => self::looseCount($corpus['check'], $trial)];
        return $out;
    }

    /** Несвязанных слов в части корпуса — с текущими правилами или с правилами песочницы. */
    private static function looseCount(array $part, ?RitaSyntax $syntax = null): int
    {
        $n = 0;
        foreach ($part as $s) {
            if ($s['tree']['loose'] === []) continue;   // всё связано — выведенные строки (после строк людей) его не меняют
            $t = $syntax === null ? $s['tree'] : $syntax->tree($s['in'], $s['dashes'], $s['names']);
            $n += count(array_filter($t['loose'], fn($i) => ($t['words'][$i]['pos'] ?? '') !== 'PUNCT'));
        }
        return $n;
    }

    private static function wordCount(array $part): int
    {
        $n = 0;
        foreach ($part as $s) $n += count(array_filter($s['tree']['words'], fn($w) => $w['pos'] !== 'PUNCT'));
        return $n;
    }

    // ── Цикл ───────────────────────────────────────────────────────────────────────────────────────────────────

    public function run(array $files, array $opts = []): array
    {
        $corpus = $this->corpus($files, (int)($opts['limit'] ?? 0));
        // Номер прогона — время (ГГГГММДДЧЧММСС): прогоны разных машин в общей SQL-ветке не совпадают.
        $runId = (int)date('YmdHis');
        // Сначала слова: выученные леммы делают знакомыми формы, и предложения с ними перечитываются до вывода конструкций.
        $lex = $this->learnLexicon($corpus, empty($opts['dry']));
        $cons = $this->learnConstructs($corpus);
        $syn = $this->learnSyntax($corpus);
        $pun = $this->learnPunct($corpus);
        $wf = $this->learnWordform($corpus);
        $rules = [...$lex['rules'], ...$cons['rules'], ...$syn['rules'], ...$pun['rules'], ...$wf['rules']];
        if (empty($opts['dry'])) {
            foreach ($rules as $r) {
                // Отозванное руководителем не возвращается само: решение человека сильнее нового прогона.
                $prev = $this->mem->row('SELECT status, why FROM rita_learn_rule WHERE id = ?', [$r['id']]);
                if ($prev !== null && $prev['status'] === 'rejected' && str_starts_with((string)$prev['why'], 'руководитель:')) continue;
                $this->mem->exec('REPLACE INTO rita_learn_rule (id, learner, body, kind, status, support, files, gain, harm, why, examples, run) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)',
                    [$r['id'], $r['learner'], json_encode($r['body'], JSON_UNESCAPED_UNICODE), $r['kind'], $r['status'], $r['support'], $r['files'], $r['gain'], $r['harm'],
                        mb_substr((string)$r['why'], 0, 400), json_encode($r['examples'], JSON_UNESCAPED_UNICODE), $runId]);
            }
        }
        // Применение: принятые конструкции разбирают весь корпус в знания.
        $good = array_values(array_filter($cons['rules'], fn($r) => $r['status'] !== 'rejected'));
        $bySig = [];
        foreach ($good as $r) $bySig[implode('|', $r['body']['anchors'])] = $r;
        $know = []; $recognized = ['learn' => 0, 'check' => 0];
        // Мера понимания (к 100 %): проверочное предложение понято полностью, если все слова знакомы, все связаны,
        // конструкция узнана и разобрана в знание. Иначе — первая причина; частые причины — очередь правил.
        $full = 0; $why = ['слово незнакомо' => [], 'слово не связано' => [], 'конструкция не узнана' => [], 'места не разобраны' => []];
        foreach (['learn', 'check'] as $part) foreach ($corpus[$part] as $s) {
            $sk = $this->skeleton($s);
            $k = $sk !== null && isset($bySig[$sk['sig']]) ? $this->extract($s, $bySig[$sk['sig']]) : null;
            if ($sk !== null && isset($bySig[$sk['sig']])) $recognized[$part]++;
            if ($k !== null) $know[] = $k;
            if ($part !== 'check') continue;
            $unknown = array_values(array_filter($s['tree']['words'], fn($w) => $w['pos'] !== 'PUNCT' && $w['pos'] !== 'NUM' && ($w['lemma'] ?? null) === null));
            if ($unknown !== []) { $w0 = mb_strtolower((string)$unknown[0]['word']); $why['слово незнакомо'][$w0] = ($why['слово незнакомо'][$w0] ?? 0) + 1; continue; }
            if ($s['tree']['loose'] !== []) { $x = $s['tree']['words'][$s['tree']['loose'][0]]; $kx = $x['pos']; $why['слово не связано'][$kx] = ($why['слово не связано'][$kx] ?? 0) + 1; continue; }
            if ($sk === null || !isset($bySig[$sk['sig']])) { $kx = $sk['sig'] ?? '(без опор)'; $why['конструкция не узнана'][$kx] = ($why['конструкция не узнана'][$kx] ?? 0) + 1; continue; }
            if ($k === null) { $kx = $sk['sig']; $why['места не разобраны'][$kx] = ($why['места не разобраны'][$kx] ?? 0) + 1; continue; }
            $full++;
        }
        $understanding = ['full' => $full, 'total' => count($corpus['check'])];
        foreach ($why as $reason => $items) { arsort($items); $understanding['why'][$reason] = ['n' => array_sum($items), 'top' => array_slice($items, 0, 8, true)]; }
        if (empty($opts['dry'])) {
            $this->mem->exec("DELETE FROM rita_learn_knowledge WHERE source LIKE 'self:lecture:%'");
            // Номер знания — от его источника и вида: у одной и той же книги на любой машине он один, выгрузки не спорят.
            foreach ($know as $k) $this->mem->exec('REPLACE INTO rita_learn_knowledge (id, kind, subj, head, genus, term, rel, obj, quote, source, rule_id, status, run) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [crc32($k['source'] . '|' . $k['kind'] . '|' . $k['subj']), $k['kind'], $k['subj'], $k['head'], $k['genus'], $k['term'], $k['rel'], mb_substr($k['obj'], 0, 2000), mb_substr($k['quote'], 0, 2000), $k['source'], $k['rule_id'], 'self', $runId]);
        }
        $words = ['learn' => self::wordCount($corpus['learn']), 'check' => self::wordCount($corpus['check'])];
        $pct = fn(int $a, int $b) => $b > 0 ? round(100 * $a / $b, 1) : 0.0;
        $stats = [
            'run' => $runId, 'files' => $corpus['files'], 'sentences' => ['learn' => count($corpus['learn']), 'check' => count($corpus['check'])],
            'before' => ['linked_check' => $pct($words['check'] - $syn['base']['check'], $words['check']), 'constructs_check' => 0.0],
            'after' => ['linked_check' => $pct($words['check'] - $syn['after']['check'], $words['check']), 'constructs_check' => $pct($recognized['check'], count($corpus['check']))],
            'construct' => array_diff_key($cons, ['rules' => 1]), 'syntax' => array_diff_key($syn, ['rules' => 1]),
            'punct' => array_diff_key($pun, ['rules' => 1]), 'wordform' => array_diff_key($wf, ['rules' => 1]), 'lexicon' => array_diff_key($lex, ['rules' => 1]),
            'world' => empty($opts['dry']) ? $this->grow() : ['added' => 0, 'pending' => 0],
            'knowledge' => array_count_values(array_column($know, 'kind')),
            'understanding' => $understanding,
        ];
        if (empty($opts['dry'])) $this->mem->exec('INSERT INTO rita_learn_run (id, at, corpus, stats) VALUES (?,?,?,?)', [$runId, date('c'), mb_substr(implode(',', array_merge(...array_values($corpus['files']))), 0, 200), json_encode($stats, JSON_UNESCAPED_UNICODE)]);
        return $stats + ['rules' => $rules, 'sample' => array_slice($know, 0, 12)];
    }

    // ── Ученик слов ────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Незнакомые слова → леммы. Правило мышления: одна форма — догадка, несколько разных форм, которые сходятся к одной
     * основе и одной парадигме языка, — свидетельство («высших», «высшая», «высшие» → «высший»). Парадигмы — частые
     * парадигмы большого словаря (lex_min лемм), основа должна быть похожа на основы этой парадигмы (те же две последние
     * буквы). Принятое — лемма-кандидат морфологического ядра (rita_lemma_cand, статус hypothesis): форма сразу
     * читается, предложения с ней перечитываются. Проверка: формы встречаются и в проверочной части.
     */
    public function learnLexicon(array &$corpus, bool $write = true): array
    {
        $minForms = (int)$this->m('lex_min_forms', 2);
        // Не уверена — не встраивай: пока методика не разрешила (lex_apply), догадки идут учителю вопросом.
        $apply = $write && ($this->method['lex_apply'] ?? 'no') === 'yes';
        $paras = [];
        foreach ($this->mem->rows('SELECT pos, paradigm, COUNT(*) c FROM rita_lex GROUP BY pos, paradigm HAVING COUNT(*) >= CAST(? AS INTEGER) ORDER BY c DESC', [(int)$this->m('lex_min', 100)]) as $r)
            if (in_array($r['pos'], ['NOUN', 'ADJ', 'VERB'], true)) $paras[(string)$r['paradigm']] = ['pos' => (string)$r['pos'], 'n' => (int)$r['c']];
        if ($paras === []) return ['hypotheses' => 0, 'status' => ['candidate' => 0, 'confirmed' => 0, 'rejected' => 0, 'question' => 0], 'rules' => [], 'learned' => 0];
        $end = [];
        foreach ($this->mem->rows('SELECT paradigm, gram, ending FROM rita_lex_ending') as $r) if (isset($paras[$r['paradigm']])) $end[(string)$r['paradigm']][(string)$r['gram']] = (string)$r['ending'];
        $tail = [];
        foreach ($this->mem->rows('SELECT paradigm, substr(stem, -2) t, COUNT(*) c FROM rita_lex GROUP BY paradigm, substr(stem, -2)') as $r) if (isset($paras[$r['paradigm']])) $tail[$r['paradigm'] . '|' . $r['t']] = (int)$r['c'];
        // Незнакомые формы: со строчной (с заглавной в середине — имя), только буквы.
        $forms = ['learn' => [], 'check' => []];
        foreach (['learn', 'check'] as $part) foreach ($corpus[$part] as $s) foreach ($s['tree']['words'] as $k => $w) {
            if ($w['pos'] === 'PUNCT' || $w['lemma'] !== null) continue;
            $f = mb_strtolower((string)$w['word']);
            if (!preg_match('/^\p{Ll}{4,}$/u', $f) || ($k > 0 && preg_match('/^\p{Lu}/u', (string)$w['word']))) continue;
            $forms[$part][$f] = true;
        }
        // Кандидаты (основа, парадигма) → формы, которые они объясняют.
        $cand = [];
        foreach (array_keys($forms['learn']) as $f) foreach ($end as $pd => $grams) foreach ($grams as $g => $e) {
            if ($e !== '' && !str_ends_with($f, $e)) continue;
            $stem = $e === '' ? $f : mb_substr($f, 0, mb_strlen($f) - mb_strlen($e));
            if (mb_strlen($stem) < 3 || !isset($tail[$pd . '|' . mb_substr($stem, -2)])) continue;
            $cand[$stem . '|' . $pd][$f] = true;
        }
        $cite = ['NOUN' => 'nom_sg', 'ADJ' => 'nom_sg_m', 'VERB' => 'inf'];
        uksort($cand, fn($a, $b) => [count($cand[$b]), $tail[explode('|', $b)[1] . '|' . mb_substr(explode('|', $b)[0], -2)] ?? 0] <=> [count($cand[$a]), $tail[explode('|', $a)[1] . '|' . mb_substr(explode('|', $a)[0], -2)] ?? 0]);
        $taken = []; $out = ['hypotheses' => 0, 'status' => ['candidate' => 0, 'confirmed' => 0, 'rejected' => 0, 'question' => 0], 'rules' => [], 'learned' => 0];
        foreach ($cand as $key => $fs) {
            if (count($fs) < $minForms) break;
            $fs = array_keys(array_diff_key($fs, $taken));
            if (count($fs) < $minForms) continue;
            [$stem, $pd] = explode('|', $key);
            $pos = $paras[$pd]['pos'];
            $lemma = $stem . ($end[$pd][$cite[$pos]] ?? '');
            if ($this->word->lemma($lemma) !== null) continue;
            $out['hypotheses']++;
            foreach ($fs as $f) $taken[$f] = true;
            // Проверка: та же основа и парадигма объясняют формы проверочной части.
            $inCheck = 0;
            foreach ($end[$pd] as $e) if (isset($forms['check'][$stem . $e])) $inCheck++;
            $status = !$apply ? 'question' : ($inCheck > 0 ? 'confirmed' : 'candidate');
            $out['status'][$status]++;
            $out['rules'][] = ['id' => "lexicon:{$lemma}", 'learner' => 'lexicon', 'body' => ['lemma' => $lemma, 'pos' => $pos, 'paradigm' => $pd, 'forms' => $fs], 'kind' => $pos,
                'status' => $status, 'support' => count($fs), 'files' => 0, 'gain' => $inCheck, 'harm' => 0,
                'why' => sprintf('%d разных форм сходятся к основе «%s» парадигмы %s; в проверочной части форм: %d%s', count($fs), $stem, $pos, $inCheck, $apply ? '' : '; не встроено — вопрос учителю'), 'examples' => array_slice($fs, 0, 3)];
            if (!$apply) continue;
            if ($write) $this->word->learnLemma($lemma, $pos, $pd, $pos === 'NOUN' ? (string)($this->mem->value('SELECT gender FROM rita_lex WHERE paradigm = ? LIMIT 1', [$pd]) ?? 'm') : '', 0, 'hypothesis', 'self:lecture:lexicon');
            $out['learned']++;
        }
        // Перечитать предложения с незнакомыми словами: выученные леммы уже в ядре.
        if ($apply && $out['learned'] > 0) foreach (['learn', 'check'] as $part) foreach ($corpus[$part] as $k => $s) {
            if (array_filter($s['tree']['words'], fn($w) => $w['pos'] !== 'PUNCT' && $w['lemma'] === null && isset($taken[mb_strtolower((string)$w['word'])])) === []) continue;
            $corpus[$part][$k] = $this->sentence($s['file'], $s['n'], $s['text']);
        }
        return $out;
    }

    /** Разбор одного предложения в компактную запись корпуса. */
    private function sentence(string $file, int $n, string $text): array
    {
        $sit = $this->parser->understand((new RitaPerceive())->units($text));
        $tree = $sit['tree'];
        $tree['words'] = array_map(fn($w) => ['i' => $w['i'], 'word' => $w['word'], 'lemma' => $w['lemma'], 'pos' => $w['pos'], 'class' => $w['class'] ?? '',
            'head' => $w['head'], 'link' => $w['link'], 'feats' => ['case' => $w['feats']['case'] ?? []]], $tree['words']);
        return ['file' => $file, 'n' => $n, 'text' => $text, 'in' => $tree['loose'] !== [] ? ($sit['tree_in'] ?? []) : [], 'dashes' => $sit['dashes'] ?? [],
            'names' => $tree['loose'] !== [] ? ($sit['names'] ?? []) : [], 'tree' => $tree];
    }

    // ── Ученик пунктуации ──────────────────────────────────────────────────────────────────────────────────────

    /**
     * Запятая перед словом: Рита считает, как часто перед словом (не в начале предложения и не после служебного —
     * «потому что») в текстах стоит запятая. Почти всегда (punct_ratio) в учебной части и так же в проверочной —
     * правило «перед X — запятая». Применение — RitaSelfLearn::punctuate в собственных ответах Риты.
     */
    public function learnPunct(array $corpus): array
    {
        $cnt = [];
        foreach (['learn', 'check'] as $part) foreach ($corpus[$part] as $s) {
            $words = $s['tree']['words'];
            foreach ($words as $i => $w) {
                if ($i < 2 || $w['pos'] === 'PUNCT' || ($w['lemma'] ?? null) === null || !in_array($w['pos'], ['CONJ', 'PRON', 'ADV'], true)) continue;
                $prev = $words[$i - 1];
                $comma = $prev['pos'] === 'PUNCT' && $prev['word'] === ',';
                if (!$comma && ($prev['pos'] === 'PUNCT' || in_array($prev['pos'], ['CONJ', 'PREP', 'PART', 'ADV'], true))) continue;
                if ($comma && in_array($words[$i - 2]['pos'] ?? '', ['PUNCT'], true)) continue;
                $c = &$cnt[(string)$w['lemma']];
                $c ??= ['learn' => [0, 0], 'check' => [0, 0], 'ex' => []];
                $c[$part][0]++; if ($comma) $c[$part][1]++;
                if ($comma && count($c['ex']) < 2 && $part === 'learn') $c['ex'][] = "{$s['file']}:{$s['n']}: {$s['text']}";
                unset($c);
            }
        }
        $min = (int)$this->m('punct_min', 20); $ratio = $this->m('punct_ratio', 0.9); $conf = (int)$this->m('confirm_support', 8) * 5;
        $out = ['hypotheses' => 0, 'status' => ['candidate' => 0, 'confirmed' => 0, 'rejected' => 0], 'rules' => []];
        foreach ($cnt as $lemma => $c) {
            [$n, $k] = $c['learn'];
            if ($n < $min || $k / $n < 0.5) continue;
            $out['hypotheses']++;
            [$cn, $ck] = $c['check'];
            $why = null;
            if ($k / $n < $ratio) $why = sprintf('запятая перед «%s» в %d %% случаев, нужно %d %%', $lemma, (int)round(100 * $k / $n), (int)round(100 * $ratio));
            elseif ($cn > 0 && $ck / $cn < $ratio - 0.05) $why = sprintf('в проверочной части запятая только в %d %% случаев', (int)round(100 * $ck / $cn));
            $status = $why !== null ? 'rejected' : ($k >= $conf ? 'confirmed' : 'candidate');
            $why ??= sprintf('запятая перед «%s» в %d из %d случаев учебной части и в %d из %d проверочной', $lemma, $k, $n, $ck, $cn);
            $out['status'][$status]++;
            $out['rules'][] = ['id' => "punct:,>{$lemma}", 'learner' => 'punct', 'body' => ['sign' => ',', 'before' => $lemma], 'kind' => 'comma_before', 'status' => $status,
                'support' => $k, 'files' => 0, 'gain' => $k, 'harm' => $n - $k, 'why' => $why, 'examples' => $c['ex']];
        }
        return $out;
    }

    /** Применение пунктуации к тексту Риты: запятая перед словом подтверждённого правила, если её нет. → [текст, правки] */
    public static function punctuate(RitaMemory $mem, RitaWord $word, string $text): array
    {
        static $rules = null;
        try { $rules ??= array_flip(array_map(fn($r) => (string)json_decode((string)$r['body'], true)['before'], $mem->rows("SELECT body FROM rita_learn_rule WHERE learner = 'punct' AND status = 'confirmed'"))); }
        catch (Throwable) { $rules = []; }
        if ($rules === []) return [$text, []];
        $fixed = [];
        // То же условие, при котором правило выучено: не после служебного слова («так что», «потому что»), не «что-то»,
        // не после знака препинания.
        $parts = preg_split('/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];
        for ($i = 2; $i < count($parts); $i += 2) {
            $prevTok = $parts[$i - 2]; $tok = $parts[$i];
            if (!preg_match('/^(\p{L}+)(?![-\p{L}])/u', $tok, $mw) || !preg_match('/[\p{L}\d]$/u', $prevTok)) continue;
            preg_match('/(\p{L}+)$/u', $prevTok, $mp);
            $prev = isset($mp[1]) ? ($word->analyze(mb_strtolower($mp[1]))[0]['pos'] ?? '') : 'NUM';
            if (in_array($prev, ['CONJ', 'PREP', 'PART', 'ADV'], true)) continue;
            $low = mb_strtolower($mw[1]);
            foreach ($word->analyze($low) as $a) if (isset($rules[(string)$a['lemma']]) && in_array($a['pos'] ?? '', ['CONJ', 'PRON', 'ADV'], true)) { $parts[$i - 2] .= ','; $fixed[] = $low; break; }
        }
        $out = implode('', $parts);
        return [$out, $fixed];
    }

    // ── Ученик словообразования ────────────────────────────────────────────────────────────────────────────────

    /**
     * Суффиксы из пар слов текста: существительное = основа прилагательного или глагола + хвост («привлекательн-ый» →
     * «привлекательн-ость»). Окончания, которые снимаются с основы, — методика (learn.stem_end); хвосты — вывод Риты.
     * Правило — частый хвост с опорой wordform_min разных пар, встреченный и в проверочной части.
     */
    public function learnWordform(array $corpus): array
    {
        $ends = [];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'learn.stem_end' AND version = 1 ORDER BY n") as $r) $ends[(string)$r['dir']][] = (string)$r['key_name'];
        $lem = ['learn' => [], 'check' => []];
        foreach (['learn', 'check'] as $part) foreach ($corpus[$part] as $s) foreach ($s['tree']['words'] as $w) if (in_array($w['pos'], ['NOUN', 'ADJ', 'VERB'], true) && is_string($w['lemma'] ?? null))
            $lem[$part][$w['pos']][mb_strtolower((string)$w['lemma'])] = true;
        $pairs = ['learn' => [], 'check' => []];
        foreach (['learn', 'check'] as $part) {
            $stems = [];
            foreach (['ADJ', 'VERB'] as $pos) foreach (array_keys($lem[$part][$pos] ?? []) as $b) foreach ($ends[$pos] ?? [] as $e) if (str_ends_with($b, $e) && mb_strlen($b) - mb_strlen($e) >= 3) { $stems[mb_substr($b, 0, mb_strlen($b) - mb_strlen($e))][] = [$pos, $b]; break; }
            foreach (array_keys($lem[$part]['NOUN'] ?? []) as $n) {
                $len = mb_strlen($n);
                for ($i = $len - 2; $i >= 3 && $len - $i <= 5; $i--) {
                    $st = mb_substr($n, 0, $i);
                    if (!isset($stems[$st])) continue;
                    foreach ($stems[$st] as [$pos, $b]) $pairs[$part][$pos . '+' . mb_substr($n, $i)][$b . '→' . $n] = true;
                    break;
                }
            }
        }
        $min = (int)$this->m('wordform_min', 8);
        $out = ['hypotheses' => 0, 'status' => ['candidate' => 0, 'confirmed' => 0, 'rejected' => 0], 'rules' => []];
        foreach ($pairs['learn'] as $key => $ps) {
            if (count($ps) < $min) continue;
            [$pos, $tail] = explode('+', $key);
            $out['hypotheses']++;
            $check = count($pairs['check'][$key] ?? []);
            $why = $check < 1 ? 'в проверочной части такой пары нет — не обобщается' : null;
            $status = $why !== null ? 'rejected' : (count($ps) >= $min * 3 ? 'confirmed' : 'candidate');
            $why ??= sprintf('%d пар в учебной части, %d в проверочной', count($ps), $check);
            $out['status'][$status]++;
            $out['rules'][] = ['id' => "wordform:{$pos}+{$tail}", 'learner' => 'wordform', 'body' => ['from' => $pos, 'suffix' => $tail, 'to' => 'NOUN'], 'kind' => 'suffix', 'status' => $status,
                'support' => count($ps), 'files' => 0, 'gain' => $check, 'harm' => 0, 'why' => $why, 'examples' => array_slice(array_keys($ps), 0, 3)];
        }
        return $out;
    }

    // ── Рост картины мира ──────────────────────────────────────────────────────────────────────────────────────

    /**
     * Определения → понятия картины мира. Термин без понятия становится понятием new:<леммы> со связью is_a к роду,
     * статус self, источник — предложение; суть — само определение (rita_essence). Только если род уже есть в картине
     * мира: новое понятие сразу поднимается до мира. Проход повторяется — выученный род открывает следующие («силлогизм —
     * умозаключение», затем «энтимема — силлогизм»). У понятия, которое уже есть, добавляется только суть, если её нет.
     * → { added, essence, pending }
     */
    public function grow(): array
    {
        $added = 0; $essence = 0; $done = [];
        $rows = $this->mem->rows("SELECT id, subj, head, genus, term, obj, quote, source FROM rita_learn_knowledge WHERE kind = 'definition' AND genus IS NOT NULL AND head IS NOT NULL ORDER BY id");
        // Правило мышления: значение слова выбирается по теме всего читаемого — всех определений той же книги или папки
        // («ткань» в книге о стебле, листе и клетке — ткань организма), а не одной главы. Понятия, выученные из этого же
        // чтения, в контекст не входят: иначе первая ошибка подтверждала бы сама себя.
        $topic = fn(string $src) => explode('/', (string)(explode(':', $src)[2] ?? ''))[0];
        $ctxText = [];
        foreach ($rows as $r) { $f = $topic((string)$r['source']); $ctxText[$f] = ($ctxText[$f] ?? '') . ' ' . $r['quote']; }
        $ctxOf = [];
        for ($pass = 0; $pass < 6; $pass++) {
            $world = new RitaWorld($this->mem, new RitaTrace());
            $new = 0;
            foreach ($rows as $r) {
                if (isset($done[$r['id']])) continue;
                $gw = explode(' ', (string)$r['genus']); $gh = array_pop($gw);
                $f = $topic((string)$r['source']);
                $ctxOf[$f] ??= $this->context((string)$ctxText[$f], $world);
                $genus = $this->senseOf($world, $gh, $gw, $ctxOf[$f]['concepts']);
                if ($genus === null) continue;   // рода нет в картине мира или значения не различить — понятие ждёт
                // Правило мышления: род — то, что делится на виды. У «случая», «влияния» видов нет — это оценка, а не род.
                if ($this->mem->value("SELECT 1 FROM rita_relation WHERE rel = 'is_a' AND obj = ? LIMIT 1", [$genus]) === null) continue;
                $tw = array_values(array_diff(explode(' ', (string)$r['subj']), [(string)$r['head']]));
                $term = $tw !== [] ? $world->findByName((string)$r['head'], $tw) : $world->findByName((string)$r['head'], []);
                $note = mb_strtolower(mb_substr((string)$r['term'], 0, 1)) . mb_substr((string)$r['term'], 1) . ' — ' . (string)$r['obj'];
                $src = (string)$r['source'];
                if ($term === null) {
                    $id = 'new:' . str_replace(' ', '_', (string)$r['subj']);
                    if ($id === $genus) continue;
                    $world->newConcept($id, 'object', (string)$r['head'], implode(' ', $tw), null, 'self', $src);
                    $world->learn($id, 'is_a', $genus, 'self', $src);
                    $term = $id; $added++;
                } elseif ($term === $genus) { $done[$r['id']] = true; continue; }
                if ($this->mem->value('SELECT 1 FROM rita_essence WHERE concept = ? LIMIT 1', [$term]) === null) {
                    RitaLearned::of($this->mem, 'self')->write('REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES (?,?,?,?,?,?,?)', [$term, 1, 'essential', 'is_a', $genus, mb_substr($note, 0, 600), $src]);
                    $essence++;
                }
                $done[$r['id']] = true; $new++;
            }
            if ($new === 0) break;
        }
        return ['added' => $added, 'essence' => $essence, 'pending' => count($rows) - count($done)];
    }

    /**
     * Правило мышления: значение рода — по связям в графе, а не по буквам. У каждого значения считается связь с
     * понятиями темы: связь с понятием или с его родом +2 (наследование: «орган состоит из тканей», лист — орган, значит
     * и в листе ткани), общий близкий род (не выше трёх ступеней ни у одного) +1. Победитель должен
     * быть один: при равенстве Рита не выбирает наугад — «не уверена — не встраивай». → понятие или null
     */
    private function senseOf(RitaWorld $world, string $head, array $mods, array $ctx): ?string
    {
        $cands = $world->findAllByName($head, $mods) ?: $world->findAllByName($head, []);
        if (count($cands) <= 1) return $cands[0] ?? null;
        $near = function (string $c) use ($world): array {
            $out = [$c => 0]; $front = [$c];
            for ($d = 1; $d <= 3; $d++) { $next = []; foreach ($front as $x) foreach ($world->relations($x, 'is_a') as $r) if (!isset($out[$r['obj']])) { $out[$r['obj']] = $d; $next[] = (string)$r['obj']; } $front = $next; }
            return $out;
        };
        $score = [];
        foreach ($cands as $cand) {
            $score[$cand] = 0; $nc = $near($cand);
            foreach ($ctx as $c) {
                $nx = $near($c);
                foreach (array_keys($nx) as $up) if ($this->mem->value("SELECT 1 FROM rita_relation WHERE rel <> 'is_a' AND ((subj = ? AND obj = ?) OR (subj = ? AND obj = ?)) LIMIT 1", [$cand, $up, $up, $cand])) { $score[$cand] += 2; continue 2; }
                if (array_intersect_key($nc, $nx) !== []) $score[$cand]++;
            }
        }
        arsort($score);
        $vals = array_values($score);
        return $vals[0] > 0 && $vals[0] > ($vals[1] ?? -1) ? (string)array_key_first($score) : null;
    }

    /** Контекст для выбора значения: леммы слов текста и понятия картины мира, которые они называют. */
    private function context(string $text, RitaWorld $world): array
    {
        $lemmas = []; $concepts = [];
        preg_match_all('/\p{L}{4,}/u', mb_strtolower($text), $m);
        foreach (array_unique($m[0]) as $w) {
            $a = $this->word->analyze($w)[0] ?? null;
            if ($a === null) continue;
            $lemmas[] = (string)$a['lemma'];
            $c = ($a['pos'] ?? '') === 'NOUN' && count($world->findAllByName((string)$a['lemma'], [])) === 1 ? $world->findByName((string)$a['lemma'], []) : null;
            if ($c !== null && !str_starts_with($c, 'new:')) $concepts[] = $c;
        }
        return ['lemmas' => array_values(array_unique($lemmas)), 'concepts' => array_values(array_unique(array_filter($concepts)))];
    }

    // ── Применение ─────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Выученное определение для ответа: леммы слов-предметов вопроса («кривизна поверхность») — точное совпадение
     * термина, иначе термин, начинающийся с главного слова. → { term, def, lecture, source } или null.
     */
    public static function lookup(RitaMemory $mem, string $lemmas, ?string $head): ?array
    {
        $r = (new self($mem, new RitaWord($mem), new RitaSentence(new RitaWord($mem), $mem, new RitaTrace(), fn() => true)))->definition($lemmas, $head);
        if ($r === null) return null;
        $file = (string)(explode(':', (string)$r['source'])[2] ?? '');
        return ['term' => (string)($r['term'] ?: $r['subj']), 'def' => (string)$r['obj'], 'lecture' => self::lectureTitle($file), 'source' => (string)$r['source'], 'quote' => (string)$r['quote']];
    }

    /** Название лекции по каталогу Академии (data/academy/catalog.json): «math/01-schet» → «Зарубки на кости: …». */
    public static function lectureTitle(string $file): string
    {
        static $titles = null;
        if ($titles === null) {
            $titles = [];
            $cat = json_decode((string)@file_get_contents(dirname(__DIR__, 3) . '/data/academy/catalog.json'), true);
            foreach ((array)($cat['disciplines'] ?? []) as $d) foreach ((array)($d['topics'] ?? []) as $t) $titles[(string)$t['id']] = (string)$t['title'];
        }
        [$path, $chapter] = array_pad(explode('#', $file, 2), 2, null);
        $id = basename($path);
        return ($titles[$id] ?? $id) . ($chapter !== null ? ", глава {$chapter}" : '');
    }

    /** Выученное определение по леммам термина («простой число») или по главному слову. */
    public function definition(string $lemmas, ?string $head = null): ?array
    {
        try {
            $r = $this->mem->row("SELECT obj, quote, source, subj, term FROM rita_learn_knowledge WHERE kind = 'definition' AND subj = ? ORDER BY id LIMIT 1", [$lemmas])
                // Иначе — термин с тем же главным словом: «что такое силлогизм» — определение силлогизма, а не «… называется соритом».
                ?? ($head !== null ? $this->mem->row("SELECT obj, quote, source, subj, term FROM rita_learn_knowledge WHERE kind = 'definition' AND head = ? AND (subj = ? OR subj LIKE ? OR subj LIKE ?) ORDER BY length(subj), id LIMIT 1",
                    [$head, $head, '% ' . $head, $head . ' %']) : null);
        } catch (Throwable) { return null; }
        return $r;
    }
}
