<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/../../competences/math/RitaMathMind.php';
require_once __DIR__ . '/RitaClause.php';

/**
 * Правила восприятия предложения (Rita/docs/39-COMPREHEND.md, раздел 2): как части речи связываются между собой.
 *
 * Слово приходит из морфологического ядра (RitaWord: основа, окончание → лемма, часть речи, граммемы: падеж, число, род,
 * лицо, время). Связи слов — строки таблицы rita_syntax_rule: какая часть речи (dep) к какой (head) примыкает, с какой
 * стороны и на каком расстоянии, что у них должно совпасть (согласование: падеж, число, род, лицо) и какой падеж нужен
 * зависимому (управление). Код только применяет строки по порядку:
 *
 *   0. dep, head — части речи («NOUN|PRON»); side — где главное: right, left, any; win — окно в словах;
 *      agree — что совпадает (cn — падеж с числом одной формы, gender, number, case); dcase — падеж зависимого;
 *      dform, hform — форма глагола (fin, past, inf, imper); dclass — смысловой класс; dprep — есть ли у зависимого
 *      предлог; dash — связь через тире (связка);
 *   1. корень предложения — личный глагол (или связка: тире, «это»; иначе первое существительное в именительном);
 *   2. каждое слово по порядку строк получает главное слово: ближайшее подходящее с нужной стороны, у которого
 *      выполнены согласование и управление, без петли в дереве;
 *   3. не нашедшее главного слово остаётся «несвязанным» — это видно в следе и в мере понимания: правило, которого
 *      не хватает, добавляется строкой таблицы, а не кодом.
 *
 * → { root, words: [{i, word, lemma, pos, feats, head, link, rule}], loose: [i…], links: n }
 */
final class RitaSyntax
{
    private const CASES = ['nom', 'gen', 'dat', 'acc', 'ins', 'prep'];

    /** @var list<array<string, mixed>> */
    private array $rules = [];
    private ?array $units = null;
    private ?array $ops = null;
    private ?RitaClause $clauseTree = null;

    public function __construct(private RitaMemory $mem, private RitaWord $word)
    {
        try { $this->rules = $mem->rows('SELECT * FROM rita_syntax_rule ORDER BY n'); } catch (Throwable) { $this->rules = []; }
        // Строки, которые Рита вывела сама из текстов и подтвердила (RitaSelfLearn, rita_learn_rule) — после написанных людьми.
        try {
            foreach ($mem->rows("SELECT body FROM rita_learn_rule WHERE learner = 'syntax' AND status = 'confirmed' ORDER BY id") as $r) {
                $row = json_decode((string)$r['body'], true);
                if (is_array($row) && isset($row['dep'], $row['head'], $row['side'])) $this->rules[] = $row + self::BLANK;
            }
        } catch (Throwable) { }
    }

    /** Пустые условия строки rita_syntax_rule: выведенная строка задаёт только то, что нужно. */
    public const BLANK = ['n' => 9000, 'link' => 'learned', 'win' => 1, 'agree' => '', 'dcase' => '', 'dform' => '', 'hform' => '', 'dclass' => '', 'dprep' => '',
        'dlemma' => '', 'dash' => '', 'note_ru' => 'выведено Ритой', 'example' => ''];

    public function rules(): array { return $this->rules; }

    private function clause(): RitaClause { return $this->clauseTree ??= new RitaClause($this->mem, $this->word); }

    /** Песочница самообучения: те же правила и ещё строки-кандидаты (не записываются). */
    public function withExtra(array $rows): self
    {
        $c = clone $this;
        foreach ($rows as $r) $c->rules[] = $r + self::BLANK;
        return $c;
    }

    /**
     * Дерево по чтениям слов RitaSentence (лемма и часть речи уже выбраны по смыслу и предлогу); граммемы — все разборы
     * этой леммы у словоформы (омонимия форм снимается согласованием).
     * @param list<array{word: string, lemma: ?string, pos: ?string, gram?: array}> $readings
     * @param list<int> $dashes  позиции тире (перед словом с этим индексом)
     */
    public function tree(array $readings, array $dashes = [], array $names = []): array
    {
        $w = [];
        if ($this->ops === null) {
            $this->ops = [];
            try { foreach ($this->mem->rows("SELECT form FROM rita_connector WHERE layer IN ('ru', 'en') AND concept LIKE 'op:%'") as $o) $this->ops[mb_strtolower(explode(' ', (string)$o['form'])[0])] = true; }
            catch (Throwable) { }
            // Первое слово действия, которое само предлог («в» из «в квадрате», «на» из «умножить на»), — не действие.
            foreach (array_keys($this->ops) as $o) foreach ($this->word->analyze($o) as $a) if (($a['pos'] ?? '') === 'PREP') { unset($this->ops[$o]); break; }
        }
        $this->units ??= array_fill_keys(array_map(fn($r) => mb_strtolower((string)$r['form']), $this->mem->rows('SELECT form FROM rita_si_unit')), true);
        foreach (array_values($readings) as $i => $r) {
            $lemma = $r['lemma'] ?? null; $pos = (string)($r['pos'] ?? '');
            $grams = (array)($r['gram'] ?? []);
            if (isset($r['loc'])) $grams[] = (string)$r['loc'];
            // Единица измерения («км», «ч», «метра») — особая часть: примыкает к числу; имя собственное — к нарицательному.
            if (isset($this->units[mb_strtolower((string)$r['word'])]) && in_array($pos, ['', 'NOUN', 'X'], true)) $pos = 'UNIT';
            // Действие из слоя коннекторов («плюс», «минус», «умножить»): слово со смыслом op:* — часть OP.
            elseif (isset($this->ops[mb_strtolower((string)$r['word'])])) $pos = 'OP';
            // Незнакомое слово с окончанием личной формы глагола («движется», «барражирует») — глагол (syntax.verb_ending).
            elseif ($lemma === null && ($vg = $this->verbEnding(mb_strtolower((string)$r['word']))) !== null) { $pos = 'VERB'; $grams[] = $vg; }
            // Числительное словами, которого нет в словаре («двенадцать»), — число по строению числового разбора.
            elseif ($lemma === null && array_filter(RitaMathMind::tokens((string)$r['word']), fn($t) => $t['t'] === 'num') !== []) $pos = 'NUM';
            elseif (in_array((string)$r['word'], $names, true) && (!empty($r['cap']) || $lemma === null)) $pos = 'PROPN';
            $gender = null;
            foreach ($this->word->analyze(mb_strtolower((string)$r['word'])) as $a) {
                if ($lemma !== null && $a['lemma'] !== $lemma) continue;
                if (!in_array($a['gram'], $grams, true)) $grams[] = (string)$a['gram'];
                $gender ??= isset($a['gender']) && $a['gender'] !== '' ? (string)$a['gender'] : null;
            }
            // Неизменяемые части речи: падежи разбора у них — не признак (частица, союз, наречие, предлог).
            if (in_array($pos, ['PART', 'CONJ', 'ADV', 'PREP', 'INTJ'], true)) $grams = [];
            // Сравнительная степень — по суффиксу (rita_order syntax.comparative: -ее, -ей, -ше, -же): «больше», «быстрее».
            $comp = in_array($pos, ['ADV', 'ADJ'], true) && $this->comparative(mb_strtolower((string)$r['word']));
            $w[$i] = ['i' => $i, 'r' => $r['r'] ?? $i, 'word' => (string)$r['word'], 'lemma' => $lemma, 'pos' => $pos ?: 'X', 'class' => (string)($r['class'] ?? ''), 'feats' => self::feats($grams, $pos, $gender), 'head' => null, 'link' => null, 'rule' => null];
            if ($comp) $w[$i]['feats']['vform'][] = 'comp';
        }
        $n = count($w);
        if ($n === 0) return ['root' => null, 'words' => [], 'loose' => [], 'links' => 0];
        $root = $this->root($w, $dashes);
        if ($root !== null) $w[$root]['link'] = 'root';
        // Предлог читается вместе со своим существительным: падеж существительного — по управлению предлога.
        foreach ($this->rules as $rule) {
            for ($i = 0; $i < $n; $i++) {
                if ($i === $root || $w[$i]['head'] !== null || $w[$i]['pos'] === 'PUNCT' || !self::posIs($w[$i]['pos'], (string)$rule['dep'])) continue;
                $h = $this->find($w, $i, $rule, $dashes);
                if ($h === null) continue;
                $w[$i]['head'] = $h; $w[$i]['link'] = (string)$rule['link']; $w[$i]['rule'] = (int)$rule['n'];
            }
        }
        $this->clauses($w, $root);
        // Дерево сложного предложения (RitaClause): части по союзам и относительным словам, однородные, обособления, вводные.
        $clause = $this->clause()->analyze($w, $root, $dashes);
        $loose = [];
        foreach ($w as $x) if ($x['i'] !== $root && $x['head'] === null && $x['pos'] !== 'PUNCT') $loose[] = $x['i'];
        $words = count(array_filter($w, fn($x) => $x['pos'] !== 'PUNCT'));
        return ['root' => $root, 'words' => array_values($w), 'loose' => $loose, 'links' => $words - count($loose) - ($root !== null ? 1 : 0),
            'clauses' => $clause['clauses'], 'intro' => $clause['intro'], 'isolated' => $clause['isolated'], 'homogeneous' => $clause['homogeneous'],
            'semantics' => $clause['semantics']];
    }

    /**
     * Части сложного предложения (правило восприятия): у каждой части между запятыми — своё сказуемое (личный глагол).
     * Сказуемое части без главного слова подчиняется: в части с относительным словом «который» — существительному перед
     * запятой («предмет, о котором идёт речь»: идёт → предмет), в остальных — сказуемому главной части («если оно не
     * согласуется, … отбрасывают»). Связь — clause; зависимые слова части уже держатся за её сказуемое.
     */
    private function clauses(array &$w, ?int $root): void
    {
        if ($root === null) return;
        $n = count($w);
        // Части: [начало, конец) по запятым.
        $parts = []; $from = 0;
        for ($i = 0; $i < $n; $i++) if ($w[$i]['pos'] === 'PUNCT' && $w[$i]['word'] === ',') { $parts[] = [$from, $i]; $from = $i + 1; }
        $parts[] = [$from, $n];
        foreach ($parts as [$a, $b]) {
            $main = $root >= $a && $root < $b;
            // 1. Сказуемое придаточной части (личный глагол) — к антецеденту «который» или к сказуемому главной части.
            if (!$main) for ($i = $a; $i < $b; $i++) {
                if ($w[$i]['pos'] !== 'VERB' || $w[$i]['head'] !== null || array_intersect($w[$i]['feats']['vform'], ['fin', 'past', 'imper']) === []) continue;
                $rel = null;
                for ($j = $a; $j < $i; $j++) if ((string)$w[$j]['lemma'] === 'который') { $rel = $j; break; }
                $h = null;
                if ($rel !== null) for ($j = $a - 2; $j >= 0; $j--) { if ($w[$j]['pos'] === 'NOUN') { $h = $j; break; } if ($w[$j]['pos'] === 'VERB') break; }
                $h ??= $root;
                if ($h !== $i && !$this->cycle($w, $i, $h)) { $w[$i]['head'] = $h; $w[$i]['link'] = 'clause'; $w[$i]['rule'] = 0; }
                break;
            }
            // 2. Остальные глаголы части (инфинитив, причастие) — к ближайшему глаголу своей части: слева, иначе справа;
            // инфинитив без глагола — к слову состояния слева («трудно ответить», «нужно уметь»); иначе — к сказуемому
            // главной части.
            for ($i = $a; $i < $b; $i++) {
                if ($w[$i]['pos'] !== 'VERB' || $w[$i]['head'] !== null || $i === $root) continue;
                $h = null;
                for ($j = $i - 1; $j >= $a && $h === null; $j--) if ($w[$j]['pos'] === 'VERB') $h = $j;
                for ($j = $i + 1; $j < $b && $h === null; $j++) if ($w[$j]['pos'] === 'VERB') $h = $j;
                if ($h === null && in_array('inf', $w[$i]['feats']['vform'], true)) for ($j = $i - 1; $j >= $a && $h === null; $j--) if (in_array($w[$j]['pos'], ['ADV', 'PART'], true)) $h = $j;
                $h ??= $main ? null : $root;
                if ($h === null || $h === $i || $this->cycle($w, $i, $h)) continue;
                $w[$i]['head'] = $h; $w[$i]['link'] = 'clause'; $w[$i]['rule'] = 0;
            }
        }
    }

    /** Корень: личный глагол; без него — сказуемое-существительное после тире или первое существительное в именительном. */
    private function root(array $w, array $dashes): ?int
    {
        foreach ($w as $x) if ($x['pos'] === 'VERB' && array_intersect($x['feats']['vform'], ['fin', 'past', 'imper']) !== []) {
            // Связка «X — Y, который …»: глагол после тире и запятой — в придаточном, главное — сказуемое после тире.
            if ($dashes !== [] && $dashes[0] <= $x['i'] && array_filter(array_slice($w, $dashes[0], $x['i'] - $dashes[0]), fn($y) => $y['pos'] === 'PUNCT') !== []) {
                foreach ($w as $y) if ($y['i'] >= $dashes[0] && in_array($y['pos'], ['NOUN', 'PRON'], true)) return $y['i'];
            }
            return $x['i'];
        }
        if ($dashes !== []) foreach ($w as $x) if ($x['i'] >= $dashes[0] && in_array($x['pos'], ['NOUN', 'PRON'], true)) return $x['i'];
        // Без глагола сказуемое — сравнительная степень: «Какое число больше: 0,7 или 0,65?».
        foreach ($w as $x) if (in_array('comp', $x['feats']['vform'], true)) return $x['i'];
        foreach ($w as $x) if (in_array($x['pos'], ['NOUN', 'PRON'], true) && in_array('nom', $x['feats']['case'], true)) return $x['i'];
        foreach ($w as $x) if ($x['pos'] === 'VERB') return $x['i'];
        // Безглагольное («В классе 25 учеников, из них 12 девочек»): первое существительное без своего предлога.
        foreach ($w as $x) if (in_array($x['pos'], ['NOUN', 'PRON', 'UNIT'], true) && !in_array($w[$x['i'] - 1]['pos'] ?? '', ['PREP', 'ADJ'], true)) return $x['i'];
        foreach ($w as $x) if (in_array($x['pos'], ['NOUN', 'PRON', 'UNIT', 'NUM'], true)) return $x['i'];
        // Фраза из одного слова («Привет!», «Спасибо») — оно и есть корень.
        foreach ($w as $x) if ($x['pos'] !== 'PUNCT') return $x['i'];
        return null;
    }

    /** Главное слово для $i по строке правила: ближайшее с нужной стороны в пределах окна. */
    private function find(array $w, int $i, array $rule, array $dashes): ?int
    {
        $side = (string)$rule['side']; $win = max(1, (int)$rule['win']);
        $order = [];
        // Сторона: right, left — только там; rl — сначала справа, потом слева; lr — наоборот; any — ближайшее, справа раньше.
        if ($side === 'rl' || $side === 'lr') {
            $first = $side === 'rl' ? 1 : -1;
            foreach ([$first, -$first] as $dir) for ($d = 1; $d <= $win; $d++) if (isset($w[$i + $dir * $d])) $order[] = $i + $dir * $d;
        } else for ($d = 1; $d <= $win; $d++) {
            if ($side !== 'left' && isset($w[$i + $d])) $order[] = $i + $d;    // главное справа от зависимого
            if ($side !== 'right' && isset($w[$i - $d])) $order[] = $i - $d;   // главное слева
        }
        foreach ($order as $h) {
            if (!self::posIs($w[$h]['pos'], (string)$rule['head'])) continue;
            if (!$this->fits($w, $i, $h, $rule)) continue;
            // Связь «один раз»: у главного уже есть зависимое с этой связью (второе подлежащее одного глагола).
            if (($rule['once'] ?? '') === 'yes' && array_filter($w, fn($x) => $x['head'] === $h && $x['link'] === $rule['link']) !== []) continue;
            if ($this->cycle($w, $i, $h)) continue;
            // Через тире связь не идёт, кроме связки (pred).
            // Тире: yes — связь только через тире (связка «X — Y»), any — можно, пусто — нельзя.
            $cross = self::crossesDash($i, $h, $dashes);
            $dash = (string)($rule['dash'] ?? '');
            if (($dash === 'yes' && !$cross) || ($dash === '' && $cross)) continue;
            return $h;
        }
        return null;
    }

    private static function crossesDash(int $a, int $b, array $dashes): bool
    {
        foreach ($dashes as $d) if (min($a, $b) < $d && max($a, $b) >= $d) return true;
        return false;
    }

    /** Согласование, падеж зависимого, лемма главного или зависимого — условия строки. */
    private function fits(array $w, int $i, int $h, array $rule): bool
    {
        if ($w[$h]['pos'] === 'PUNCT') return false;
        $d = $w[$i]['feats']; $g = $w[$h]['feats'];
        if (($rule['hcase'] ?? '') !== '' && $g['case'] !== [] && array_intersect($g['case'], explode(',', (string)$rule['hcase'])) === []) return false;
        if (($rule['dcase'] ?? '') !== '' && array_intersect($d['case'], explode(',', (string)$rule['dcase'])) === []) return false;
        if (($rule['hform'] ?? '') !== '' && array_intersect($g['vform'], explode(',', (string)$rule['hform'])) === []) return false;
        if (($rule['dform'] ?? '') !== '' && array_intersect($d['vform'], explode(',', (string)$rule['dform'])) === []) return false;
        if (($rule['dlemma'] ?? '') !== '' && !in_array((string)$w[$i]['lemma'], explode(',', (string)$rule['dlemma']), true)) return false;
        if (($rule['dclass'] ?? '') !== '' && !in_array((string)$w[$i]['class'], explode(',', (string)$rule['dclass']), true)) return false;
        // Есть ли у зависимого свой предлог: «в лесу» — обстоятельство, «лес» без предлога — дополнение.
        if (($rule['dprep'] ?? '') !== '') {
            $has = array_filter($w, fn($x) => $x['head'] === $i && $x['link'] === 'case') !== [];
            if (($rule['dprep'] === 'yes') !== $has) return false;
        }
        // Однородные: союз между ними (строка coord) — та же часть речи и тот же падеж.
        if ($rule['link'] === 'conj' || $rule['link'] === 'arg') {
            // Однородные — через союз или запятую; второй операнд — через действие.
            $between = array_slice($w, min($i, $h) + 1, abs($i - $h) - 1);
            $sep = $rule['link'] === 'arg' ? ['OP'] : ['CONJ', 'PUNCT'];
            if (array_filter($between, fn($x) => in_array($x['pos'], $sep, true)) === []) return false;
        }
        foreach (array_filter(explode(',', (string)$rule['agree'])) as $cat) {
            if ($cat === 'case' && $d['case'] !== [] && $g['case'] !== [] && array_intersect($d['case'], $g['case']) === []) return false;
            if ($cat === 'number' && $d['number'] !== [] && $g['number'] !== [] && array_intersect($d['number'], $g['number']) === []) return false;
            if ($cat === 'gender' && $d['gender'] !== [] && $g['gender'] !== [] && array_intersect($d['gender'], $g['gender']) === [] && !in_array('pl', $g['number'], true)) return false;
            if ($cat === 'cn') {   // падеж и число одной и той же формы: «мягкое сиденье» — nom_sg с nom_sg
                $pairs = array_intersect($d['cn'], $g['cn']);
                if ($d['cn'] !== [] && $g['cn'] !== [] && $pairs === []) return false;
            }
        }
        return true;
    }

    private ?array $verbEndings = null;

    private function verbEnding(string $word): ?string
    {
        if ($this->verbEndings === null) {
            try { $this->verbEndings = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'syntax.verb_ending' AND version = 1 ORDER BY LENGTH(key_name) DESC"), 'dir', 'key_name'); }
            catch (Throwable) { $this->verbEndings = []; }
        }
        if (mb_strlen($word) < 5 || !preg_match('/^\p{Cyrillic}+$/u', $word)) return null;
        foreach ($this->verbEndings as $end => $g) if (str_ends_with($word, (string)$end)) return (string)$g;
        return null;
    }

    private ?array $compSuffixes = null;

    private function comparative(string $word): bool
    {
        if ($this->compSuffixes === null) {
            try { $this->compSuffixes = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'syntax.comparative' AND version = 1 ORDER BY n"), 'key_name'); }
            catch (Throwable) { $this->compSuffixes = []; }
        }
        if (mb_strlen($word) < 5) return false;
        foreach ($this->compSuffixes as $suf) if (str_ends_with($word, (string)$suf)) return true;
        return false;
    }

    private function cycle(array $w, int $i, int $h): bool
    {
        for ($x = $h, $k = 0; $x !== null && $k < 64; $x = $w[$x]['head'], $k++) if ($x === $i) return true;
        return false;
    }

    private static function posIs(string $pos, string $spec): bool
    {
        return $spec === '*' || in_array($pos, explode('|', $spec), true);
    }

    /**
     * Признаки формы из граммем ядра: «nom_sg_f» → падеж nom, число sg, род f; «3s» → лицо 3, число sg, личная форма;
     * «past_f» → прошедшее, род f, число sg; «inf» → инфинитив.
     */
    public static function feats(array $grams, string $pos, ?string $gender): array
    {
        $f = ['case' => [], 'number' => [], 'gender' => [], 'person' => [], 'vform' => [], 'cn' => []];
        foreach ($grams as $g) {
            $p = explode('_', (string)$g);
            if (in_array($p[0], self::CASES, true) || $p[0] === 'loc') {
                $case = $p[0] === 'loc' ? 'prep' : $p[0];
                $f['case'][] = $case;
                if (isset($p[1])) { $f['number'][] = $p[1]; $f['cn'][] = $case . '_' . $p[1]; }
                if (isset($p[2])) $f['gender'][] = $p[2];
                continue;
            }
            if (preg_match('/^([123])([sp])$/', (string)$g, $m)) { $f['person'][] = $m[1]; $f['number'][] = $m[2] === 's' ? 'sg' : 'pl'; $f['vform'][] = 'fin'; continue; }
            if (str_starts_with((string)$g, 'past')) { $f['vform'][] = 'past'; $x = $p[1] ?? ''; if ($x === 'pl') $f['number'][] = 'pl'; elseif ($x !== '') { $f['number'][] = 'sg'; $f['gender'][] = $x; } continue; }
            if ($g === 'inf') { $f['vform'][] = 'inf'; continue; }
            if ($g === 'ger') { $f['vform'][] = 'ger'; continue; }
            if (str_starts_with((string)$g, 'imper')) { $f['vform'][] = 'imper'; continue; }
            if (str_starts_with((string)$g, 'fut')) { $f['vform'][] = 'fin'; continue; }
        }
        if ($gender !== null && $pos === 'NOUN' && $f['gender'] === []) $f['gender'][] = $gender;
        foreach ($f as $k => $v) $f[$k] = array_values(array_unique($v));
        return $f;
    }

    /** Дерево словами для следа и человека: «машина →subj ехала; часа →obl ехала …». */
    public static function text(array $t): string
    {
        $parts = [];
        foreach ($t['words'] as $x) {
            if ($x['pos'] === 'PUNCT') continue;
            if ($x['link'] === 'root') { $parts[] = "{$x['word']} (корень)"; continue; }
            $parts[] = $x['head'] === null ? "{$x['word']} (не связано)" : "{$x['word']} →{$x['link']} {$t['words'][$x['head']]['word']}";
        }
        return implode('; ', $parts);
    }
}
