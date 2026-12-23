<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaRestoreCorpus.php';

/**
 * Восстановление смысла предложения (Rita/docs/46-RESTORE.md, D-265m): в предложении нет одного–трёх слов (пропуск в
 * середине, нет начала, нет конца) или слово неразборчиво (опечатка, абракадабра). Рита достраивает его тремя опорами
 * и честно говорит, насколько уверена:
 *
 *   1. что обычно стоит здесь в прочитанном — корпус RitaRestoreCorpus: тройки и пары слов с границами предложения,
 *      поиск лучом по всем длинам пропуска (1–3 слова) с откатом троек к парам и к одиночным словам;
 *   2. что позволяет грамматика — падеж после предлога (rita_restore_prep), согласование прилагательного и
 *      существительного (род, число, падеж) по морфологическому ядру;
 *   3. что связано по картине мира — значение связи глагола у понятия предложения (V5, в обе стороны) и связь кандидата
 *      с понятиями предложения (V6), в нужной форме.
 *
 * Неразборчивое слово: близкие по написанию слова (одна-две правки) с тем же отбором по контексту; далёкое от любого
 * слова — абракадабра, тогда это пропуск одного слова. Метки пропуска: «_» — одно слово, «___», «…», «...», «*», «[?]» —
 * одно–три слова. Пропуск в начале или в конце — та же задача с границей предложения вместо соседнего слова.
 *
 *   restore(text, opt) → {text, restored, variants: [{text, score}], slots: [{kind, given, words, candidates}], confidence}
 */
final class RitaRestore
{
    private const BACKOFF = -0.92;          // ln 0.4 — откат тройки к паре, пары к слову
    private const BEAM = 24;
    /** Признаки кандидата, у каждого — вес. Оценка — сумма признаков с весами ситуации. */
    public const FEATURES = ['form', 'lemma', 'grammar', 'world', 'edit', 'length'];
    /** Уровни весов по авторитету: автор (человек, руководитель, база знаний), агент (Алиса), Рита (свои). */
    public const TIERS = ['author', 'agent', 'rita'];
    /** Запасные веса автора (ситуация «*»), если таблицы нет. */
    public array $wt = ['form' => 1.0, 'lemma' => 0.6, 'grammar' => 1.6, 'world' => 3.0, 'edit' => 1.6, 'length' => 1.2, 'floor' => -9.0];
    /** ситуация → признак → уровень → вес (rita_restore_weights) */
    public array $sw = [];
    private string $sit = '*';
    /** Уровни, чьи веса решили текущее место: признак → уровень. */
    private array $used = [];

    private PDO $c;
    private array $cache = [];
    private int $total;
    private int $vocab;
    private ?array $prep = null;

    public function __construct(private RitaMemory $mem, private RitaWord $word, private ?RitaWorld $world = null, private ?RitaSentence $parser = null, ?string $corpus = null)
    {
        $corpus ??= dirname(__DIR__, 3) . '/var/restore/corpus.sqlite';
        if (!is_file($corpus)) RitaRestoreCorpus::build(dirname(__DIR__, 4), $mem, $corpus);
        $this->c = new PDO('sqlite:' . $corpus);
        $this->c->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->total = (int)$this->c->query("SELECT v FROM meta WHERE k = 'words'")->fetchColumn();
        $this->vocab = (int)$this->c->query("SELECT v FROM meta WHERE k = 'vocab'")->fetchColumn();
        try {
            foreach ($mem->rows('SELECT situation, name, tier, value FROM rita_restore_weights') as $r) $this->sw[(string)$r['situation']][(string)$r['name']][(string)$r['tier']] = (float)$r['value'];
        } catch (Throwable) { }
    }

    // ── Разбор входа ──────────────────────────────────────────────────────────────────────────────────────────────

    /** Единицы: слово, пропуск (k — точная длина или null), знак. */
    private function units(string $text): array
    {
        preg_match_all('/\[\?\]|_+|\.\.\.|…|\*|\d+(?:[.,]\d+)?|[\p{L}]+(?:-[\p{L}]+)*|[^\s\p{L}\d]/u', $text, $m);
        $out = [];
        foreach ($m[0] as $i => $t) {
            if ($t === '_') $out[] = ['t' => 'gap', 'k' => 1];
            elseif (preg_match('/^(\[\?\]|_{2,}|\.\.\.|…|\*)$/u', $t)) $out[] = ['t' => 'gap', 'k' => null];
            elseif (preg_match('/^[\p{L}\d]/u', $t)) {
                $w = RitaRestoreCorpus::words($t)[0] ?? null;
                // Неразборчивое: не кириллица или нет ни в словаре, ни в прочитанном; имя с заглавной в середине — не трогать.
                $bad = $w === null || ($this->word->analyze($w) === [] && $this->n1($w) === 0 && !($i > 0 && preg_match('/^\p{Lu}/u', $t)));
                $out[] = ['t' => $bad ? 'bad' : 'word', 'w' => $w ?? '', 'raw' => $t];
            } else $out[] = ['t' => 'sign', 'raw' => $t];
        }
        return $out;
    }

    // ── Счёт корпуса ──────────────────────────────────────────────────────────────────────────────────────────────

    private function n1(string $a): int { return $this->cache["1|{$a}"] ??= (int)($this->q('SELECT n FROM uni WHERE w = ?', [$a])[0]['n'] ?? 0); }
    private function n2(string $a, string $b): int { return $this->cache["2|{$a}|{$b}"] ??= (int)($this->q('SELECT n FROM bi WHERE a = ? AND b = ?', [$a, $b])[0]['n'] ?? 0); }
    private function n3(string $a, string $b, string $c): int { return $this->cache["3|{$a}|{$b}|{$c}"] ??= (int)($this->q('SELECT n FROM tri WHERE a = ? AND b = ? AND c = ?', [$a, $b, $c])[0]['n'] ?? 0); }

    /**
     * Вес признака в текущей ситуации: самый частный уровень ситуации (своя → all → «*»), в нём — самый авторитетный
     * (автор → агент → Рита). Какой уровень решил — запоминается (решение на весах одной Риты — «проверить»).
     */
    public function w(string $name): float
    {
        foreach ([$this->sit, 'all', '*'] as $s) foreach (self::TIERS as $t) if (isset($this->sw[$s][$name][$t])) { $this->used[$name] = $t; return $this->sw[$s][$name][$t]; }
        $this->used[$name] = 'author';
        return $this->wt[$name];
    }

    /** Чьи веса решили место: «автор», «агент», «Рита» — по самому низкому авторитету среди признаков места. */
    private function decidedBy(): string
    {
        $u = array_values($this->used);
        return in_array('rita', $u, true) ? 'rita' : (in_array('agent', $u, true) ? 'agent' : 'author');
    }

    /** Оценка кандидата по признакам. */
    public function score(array $f, ?string $sit = null): float
    {
        $keep = $this->sit; if ($sit !== null) $this->sit = $sit;
        $s = 0.0; foreach (self::FEATURES as $k) $s += $this->w($k) * ($f[$k] ?? 0.0);
        $this->sit = $keep;
        return $s;
    }

    private function q(string $sql, array $p): array { $s = $this->c->prepare($sql); $s->execute($p); return $s->fetchAll(PDO::FETCH_ASSOC); }

    /** ln P(c | a b) с откатом: тройка → пара → слово. */
    private function lp(string $a, string $b, string $c): float
    {
        if ($a !== '' && ($t = $this->n3($a, $b, $c)) > 0) return log($t / max(1, $this->n2($a, $b)));
        $back = $a !== '' ? self::BACKOFF : 0.0;
        if (($t = $this->n2($b, $c)) > 0) return $back + log($t / max(1, $this->n1($b)));
        // Корпус молчит о паре — пол: редкое слово не проигрывает частому только из-за редкости (смысл решают грамматика и мир).
        return $back + self::BACKOFF + max($this->wt['floor'], log(($this->n1($c) + 0.5) / ($this->total + $this->vocab)));
    }

    private function lemma(string $w): string { return $this->cache["l|{$w}"] ??= (string)($this->q('SELECT l FROM lem WHERE w = ?', [$w])[0]['l'] ?? ($this->forms($w)[0]['lemma'] ?? $w)); }

    /** ln P(b | a) по начальным формам (V2) с откатом к одиночной форме. */
    private function llp(string $a, string $b): float
    {
        [$la, $lb] = [$this->lemma($a), $this->lemma($b)];
        $n = $this->cache["lb|{$la}|{$lb}"] ??= (int)($this->q('SELECT n FROM lbi WHERE a = ? AND b = ?', [$la, $lb])[0]['n'] ?? 0);
        $na = $this->cache["lu|{$la}"] ??= (int)($this->q('SELECT n FROM luni WHERE l = ?', [$la])[0]['n'] ?? 0);
        $nb = $this->cache["lu|{$lb}"] ??= (int)($this->q('SELECT n FROM luni WHERE l = ?', [$lb])[0]['n'] ?? 0);
        if ($n > 0) return log($n / max(1, $na));
        return self::BACKOFF + max($this->wt['floor'], log(($nb + 0.5) / ($this->total + $this->vocab)));
    }

    /** Цепочка слов: [V1 — сумма ln P каждого после двух предыдущих, V2 — то же по начальным формам]. */
    private function chain(array $w, int $from): array
    {
        $s = 0.0; $l = 0.0;
        for ($i = max(1, $from), $n = count($w); $i < $n; $i++) { $s += $this->lp($w[$i - 2] ?? '', $w[$i - 1], $w[$i]); $l += $this->llp($w[$i - 1], $w[$i]); }
        return [$s, $l];
    }

    /** Кандидаты слова после (a, b) и перед (c): что стоит после пары, после слова, перед правым соседом, между ними. */
    private function next(string $a, string $b, ?string $c, int $lim = 30): array
    {
        $out = [];
        $add = function (array $rows) use (&$out) { foreach ($rows as $r) if (!str_starts_with((string)$r['w'], '<')) $out[(string)$r['w']] = true; };
        if ($a !== '') $add($this->q('SELECT c AS w FROM tri WHERE a = ? AND b = ? ORDER BY n DESC LIMIT ' . $lim, [$a, $b]));
        $add($this->q('SELECT b AS w FROM bi WHERE a = ? ORDER BY n DESC LIMIT ' . $lim, [$b]));
        if ($c !== null) {
            $add($this->q('SELECT b AS w FROM tri WHERE a = ? AND c = ? ORDER BY n DESC LIMIT ' . $lim, [$b, $c]));
            $add($this->q('SELECT a AS w FROM bi WHERE b = ? ORDER BY n DESC LIMIT ' . $lim, [$c]));
        }
        // V2: что стоит после начальной формы левого и перед начальной формой правого — во всех формах прочитанного.
        $lf = function (string $sql, array $p) use (&$out) { foreach ($this->q($sql, $p) as $r) foreach ($this->q('SELECT w FROM lem WHERE l = ? LIMIT 12', [(string)$r['l']]) as $f) if (!str_starts_with((string)$f['w'], '<')) $out[(string)$f['w']] = true; };
        if (!str_starts_with($b, '<')) $lf('SELECT b AS l FROM lbi WHERE a = ? ORDER BY n DESC LIMIT 15', [$this->lemma($b)]);
        if ($c !== null && !str_starts_with($c, '<')) $lf('SELECT a AS l FROM lbi WHERE b = ? ORDER BY n DESC LIMIT 15', [$this->lemma($c)]);
        return array_keys($out);
    }

    // ── Грамматика ────────────────────────────────────────────────────────────────────────────────────────────────

    /** Падежи после предлога или null. */
    private function prepCases(string $w): ?array
    {
        if ($this->prep === null) {
            $this->prep = [];
            foreach ($this->mem->rows('SELECT prep, gram FROM rita_restore_prep') as $r) $this->prep[(string)$r['prep']][] = (string)$r['gram'];
        }
        return $this->prep[$w] ?? null;
    }

    /** Разборы слова: [pos, case, number, gender]. */
    private function forms(string $w): array
    {
        return $this->cache["f|{$w}"] ??= array_map(function ($a) {
            $g = explode('_', (string)$a['gram']);
            return ['pos' => (string)$a['pos'], 'case' => $g[0] ?? '', 'num' => $g[1] ?? '', 'gen' => $a['pos'] === 'NOUN' ? (string)($a['gender'] ?? '') : ($g[2] ?? ''), 'lemma' => (string)$a['lemma']];
        }, $this->word->analyze($w));
    }

    /** Согласие слова x с соседями l (слева) и r (справа): +1 — согласно, −1 — противоречит, 0 — не видно. → [очки, почему] */
    private function grammar(string $x, ?string $l, ?string $r): array
    {
        $fx = $this->forms($x);
        if ($fx === []) return [-0.4, null];
        $named = fn(array $f) => array_filter($f, fn($a) => in_array($a['pos'], ['NOUN', 'ADJ', 'PRON', 'NPRO', 'NUM', 'PRTF'], true));
        if ($l !== null && ($cases = $this->prepCases($l)) !== null) {
            $nx = $named($fx);
            if ($nx === []) return [in_array($fx[0]['pos'], ['ADV', 'PREP', 'CONJ', 'PART'], true) ? -0.5 : -1.0, null];
            foreach ($nx as $a) if (in_array($a['case'], $cases, true)) return [1.0, "V3 после «{$l}» — " . self::CASE_RU[$a['case']]];
            return [-1.0, null];
        }
        $agree = fn(array $adj, array $noun) => $adj['case'] === $noun['case'] && $adj['num'] === $noun['num'] && ($noun['num'] !== 'sg' || $adj['gen'] === '' || $noun['gen'] === '' || $adj['gen'] === $noun['gen']);
        if ($l !== null && ($fl = $this->forms($l)) !== [] && !array_filter($fl, fn($a) => $a['pos'] !== 'ADJ')) {
            $nouns = array_filter($fx, fn($a) => $a['pos'] === 'NOUN');
            if ($nouns !== []) { foreach ($nouns as $n) foreach ($fl as $a) if ($agree($a, $n)) return [1.0, "V4 согласовано с «{$l}»"]; return [-1.0, null]; }
        }
        if ($r !== null && ($fr = $this->forms($r)) !== [] && !array_filter($fr, fn($a) => $a['pos'] !== 'NOUN')) {
            $adjs = array_filter($fx, fn($a) => $a['pos'] === 'ADJ');
            if ($adjs !== []) { foreach ($adjs as $a) foreach ($fr as $n) if ($agree($a, $n)) return [1.0, "V4 согласовано с «{$r}»"]; return [-1.0, null]; }
        }
        return [0.0, null];
    }

    private const CASE_RU = ['nom' => 'именительный', 'gen' => 'родительный', 'dat' => 'дательный', 'acc' => 'винительный', 'ins' => 'творительный', 'prep' => 'предложный'];

    // ── Картина мира ──────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Сущности картины мира для пропуска в формах, которые допускает место: [форма → [очки 0…1, почему]].
     * Главное — связь от понятий предложения по глаголу: «рыба живёт в _» → у рыбы (и её рода) lives_in → вода (1.0).
     * Обратно: «_ питается рыбой» — у кого связь глагола ведёт к понятию предложения (0.9). Связь кандидата с понятиями
     * предложения любой связью (V6) — отдельно, для каждого кандидата: link().
     */
    private function worldCands(string $visible, ?string $l): array
    {
        if ($this->world === null || trim($visible) === '') return [];
        $key = "w|{$visible}|{$l}";
        if (isset($this->cache[$key])) { $this->verbHit = $this->cache[$key . '|v']; return $this->cache[$key]; }
        $hits = [];   // слово → [очки, почему]
        $concepts = []; $verbs = [];
        foreach (explode(' ', $visible) as $v) foreach ($this->forms($v) as $a) {
            if ($a['pos'] === 'NOUN' && ($c = $this->world->anyByHead($a['lemma'])) !== null) $concepts[$c] = $a['lemma'];
            if (in_array($a['pos'], ['VERB', 'INFN', 'ADJ', 'PRTS'], true)) $verbs[$a['lemma']] = true;
        }
        $rels = []; $this->verbHit = false;
        foreach (array_keys($verbs) as $vb) foreach ($this->mem->rows('SELECT rel FROM rita_restore_verb WHERE lemma = ? AND prep IN (?, ?)', [$vb, $l ?? '', '']) as $r) $rels[(string)$r['rel']] = $vb;
        foreach ($concepts as $c => $lemma) {
            // Своё и унаследованное от родов (до трёх шагов): связь рода верна для вида.
            for ($i = 0, $x = $c; $i < 4 && $x !== null && $x !== 'obj:world'; $i++, $x = $this->world->genus($x)) {
                foreach ($rels as $rel => $vb) foreach ($this->mem->rows('SELECT obj FROM rita_relation WHERE subj = ? AND rel = ?', [$x, $rel]) as $r) {
                    $o = $this->world->concept((string)$r['obj']);
                    if ($o === null || $o['mods'] !== '' || $o['tail'] !== '' || (string)$r['obj'] === $c) continue;
                    $hits[(string)$o['head']] ??= [1.0 - 0.1 * $i, "V5 картина мира: {$lemma} — {$rel} «{$o['head']}» (по «{$vb}»)"];
                    $this->verbHit = true;
                }
            }
        }
        // Обратно (V5): «_ питается рыбой» — у кого связь глагола ведёт к понятию предложения или к его роду.
        foreach ($concepts as $c => $lemma) foreach ($rels as $rel => $vb)
            foreach ($this->mem->rows('SELECT subj FROM rita_relation WHERE rel = ? AND obj = ? LIMIT 40', [$rel, $c]) as $r) {
                $o = $this->world->concept((string)$r['subj']);
                if ($o === null || $o['mods'] !== '' || $o['tail'] !== '' || (string)$r['subj'] === $c) continue;
                $hits[(string)$o['head']] ??= [0.9, "V5 картина мира: «{$o['head']}» — {$rel} {$lemma} (по «{$vb}»)"];
                $this->verbHit = true;
            }
        $out = [];
        $cases = $l !== null ? ($this->prepCases($l) ?? null) : null;
        foreach ($hits as $w => [$sc, $why]) foreach ($cases ?? ['nom', 'acc', 'gen', 'ins', 'dat', 'prep'] as $cs) foreach (['sg', 'pl'] as $nm) {
            $f = $this->word->inflect((string)$w, "{$cs}_{$nm}");
            if ($f !== null && $f !== '') $out[RitaWord::norm($f)] ??= [$sc, $why];
        }
        $this->cache[$key . '|v'] = $this->verbHit;
        return $this->cache[$key] = $out;
    }

    private bool $verbHit = false;
    private array $here = [];   // понятия видимой части предложения (V6)

    /** V6: кандидат (его понятие или род) связан с понятием предложения любой связью, в любую сторону. → [0…0.5, почему] */
    private function link(string $x): array
    {
        if ($this->world === null || $this->here === []) return [0.0, null];
        $lm = $this->lemma($x);
        $c = $this->cache["c|{$lm}"] ??= ($this->world->anyByHead($lm) ?? '');
        if ($c === '' || isset($this->here[$c])) return [0.0, null];
        $key = "k|{$c}|" . implode(',', array_keys($this->here));
        if (!isset($this->cache[$key])) {
            $ids = array_keys($this->here); $in = implode(',', array_fill(0, count($ids), '?'));
            $r = $this->mem->rows("SELECT subj, rel, obj FROM rita_relation WHERE rel <> 'is_a' AND ((subj = ? AND obj IN ({$in})) OR (obj = ? AND subj IN ({$in}))) LIMIT 1", [$c, ...$ids, $c, ...$ids]);
            $this->cache[$key] = $r !== [] ? [0.5, "V6 картина мира: {$r[0]['subj']} {$r[0]['rel']} {$r[0]['obj']}"] : [0.0, null];
        }
        return $this->cache[$key];
    }

    /**
     * Ситуация места (по ней Рита берёт свои веса): вид места и что видно рядом — предлог перед местом (prep), глагол
     * с известной связью мира (verb), неразборчивое с близкими словами (near), иначе plain.
     */
    private function situation(string $kind, array $left, bool $verbHit): string
    {
        $l = end($left);
        $ctx = $verbHit ? 'verb' : (is_string($l) && $this->prepCases($l) !== null ? 'prep' : 'plain');
        return "{$kind}/{$ctx}";
    }

    // ── Неразборчивое слово ───────────────────────────────────────────────────────────────────────────────────────

    /** Близкие по написанию слова прочитанного: [слово → правок]; правок не больше трети длины (минимум одна). */
    private function near(string $bad): array
    {
        $len = mb_strlen($bad);
        $max = $len >= 5 ? 2 : 1;
        $enc = fn(string $s) => (string)mb_convert_encoding($s, 'Windows-1251', 'UTF-8');
        $b = $enc($bad);
        $out = [];
        foreach ($this->q("SELECT w FROM uni WHERE LENGTH(w) BETWEEN CAST(? AS INTEGER) AND CAST(? AS INTEGER) AND w NOT LIKE '<%'", [max(1, $len - $max), $len + $max]) as $r) {
            $d = levenshtein($b, $enc((string)$r['w']));
            if ($d <= $max) $out[(string)$r['w']] = $d;
        }
        // Перестановка соседних букв — одна правка (у levenshtein — две).
        $ch = mb_str_split($bad);
        for ($i = 0; $i + 1 < $len; $i++) { $c = $ch; [$c[$i], $c[$i + 1]] = [$c[$i + 1], $c[$i]]; $s = implode('', $c); if ($this->n1($s) > 0) $out[$s] = 1; }
        // Словарь Риты на одну правку (форма могла не встретиться в прочитанном): замена, вставка, пропуск, перестановка.
        $ab = mb_str_split('абвгдежзийклмнопрстуфхцчшщъыьэюя');
        $try = [];
        for ($i = 0; $i < $len; $i++) { $c = $ch; array_splice($c, $i, 1); $try[] = implode('', $c); foreach ($ab as $x) { $c = $ch; $c[$i] = $x; $try[] = implode('', $c); } }
        for ($i = 0; $i <= $len; $i++) foreach ($ab as $x) { $c = $ch; array_splice($c, $i, 0, [$x]); $try[] = implode('', $c); }
        for ($i = 0; $i + 1 < $len; $i++) { $c = $ch; [$c[$i], $c[$i + 1]] = [$c[$i + 1], $c[$i]]; $try[] = implode('', $c); }
        foreach (array_unique($try) as $t) if (!isset($out[$t]) && $this->word->analyze($t) !== []) $out[$t] = 1;
        unset($out[$bad]);
        return $out;
    }

    // ── Восстановление ────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Восстановить предложение. $opt: world (true — опора на картину мира), k (точная длина каждого пропуска),
     * max (вариантов, 3).
     */
    public function restore(string $text, array $opt = []): array
    {
        $u = $this->units($text);
        $useWorld = (bool)($opt['world'] ?? true);
        $slots = [];
        foreach ($u as $i => $x) if ($x['t'] === 'gap' || $x['t'] === 'bad') $slots[] = $i;
        if ($slots === []) return ['text' => $text, 'restored' => $text, 'variants' => [], 'slots' => [], 'confidence' => 1.0];
        $fill = [];                                  // индекс единицы → слова, которыми она заполнена
        $report = [];
        foreach ($slots as $si) {
            $words = [];                             // видимые слова слева и справа (заполненное — тоже)
            $left = []; $right = [];
            for ($j = $si - 1; $j >= 0 && count($left) < 2; $j--) {
                if (isset($fill[$j])) { array_unshift($left, ...array_slice($fill[$j], -2)); continue; }
                if ($u[$j]['t'] === 'word') array_unshift($left, $u[$j]['w']);
                elseif ($u[$j]['t'] !== 'sign') break;
            }
            for ($j = $si + 1; $j < count($u) && count($right) < 2; $j++) {
                if ($u[$j]['t'] === 'word') $right[] = $u[$j]['w'];
                elseif ($u[$j]['t'] !== 'sign') break;
            }
            $left = array_slice($left, -2);
            $atStart = count($left) < 2 && !$this->anyWordBefore($u, $si, $fill);
            $atEnd = count($right) < 2 && !$this->anyWordAfter($u, $si);
            if ($atStart) array_unshift($left, '<s>');
            if ($atEnd) $right[] = '</s>';
            $left = array_slice($left, -2); $right = array_slice($right, 0, 2);
            $visible = implode(' ', array_map(fn($x) => $x['w'] ?? '', array_filter($u, fn($x) => $x['t'] === 'word')));
            $slot = $u[$si];
            $kind = $slot['t'] === 'bad' ? 'garbled' : (end($left) === '<s>' ? 'start' : ($right === ['</s>'] ? 'end' : 'gap'));
            $world = $useWorld ? $this->worldCands($visible, $left[count($left) - 1] ?? null) : [];
            $this->here = [];
            if ($useWorld && $this->world !== null) foreach (explode(' ', $visible) as $v) foreach ($this->forms($v) as $a) if ($a['pos'] === 'NOUN' && ($cc = $this->world->anyByHead($a['lemma'])) !== null) $this->here[$cc] = true;
            $this->sit = $this->situation($kind, $left, $useWorld && $this->verbHit);
            $cands = $slot['t'] === 'bad' ? $this->garbled($slot['w'], $left, $right, $world) : [];
            if ($cands === []) {
                if ($slot['t'] === 'bad') $this->sit = $this->situation('abra', $left, $useWorld && $this->verbHit);   // V8
                $ks = $slot['t'] === 'bad' ? [1] : (($slot['k'] ?? null) !== null ? [$slot['k']] : (isset($opt['k']) ? [(int)$opt['k']] : [1, 2, 3]));
                $cands = $this->gap($left, $right, $ks, $world, ($slot['k'] ?? null) === null && !isset($opt['k']));
            }
            $this->used = [];
            foreach ($cands as &$c) $c['score'] = $this->score($c['f']);
            unset($c);
            $by = $this->decidedBy();
            usort($cands, fn($a, $b) => $b['score'] <=> $a['score']);
            $keep = (int)($opt['max'] ?? 3);
            $fill[$si] = $cands !== [] ? $cands[0]['words'] : ['…'];
            $report[] = ['kind' => $kind, 'situation' => $this->sit, 'weights' => $by, 'check' => $by === 'rita', 'given' => $slot['t'] === 'bad' ? $slot['raw'] : null, 'words' => count($fill[$si]),
                'candidates' => array_map(fn($c) => ['text' => implode(' ', $c['words']), 'score' => round($c['score'], 2), 'why' => $c['why']] + (!empty($opt['features']) ? ['f' => $c['f']] : []), array_slice($cands, 0, $keep))];
            $this->sit = '*';
        }
        // Варианты всего предложения: лучший и замены в одном месте на второй–третий кандидат.
        $variants = [['text' => $this->render($u, $fill), 'score' => round(array_sum(array_map(fn($r) => $r['candidates'][0]['score'] ?? 0, $report)), 2)]];
        foreach ($report as $k => $r) foreach (array_slice($r['candidates'], 1) as $c) {
            $f = $fill; $f[$slots[$k]] = explode(' ', $c['text']);
            $variants[] = ['text' => $this->render($u, $f), 'score' => round($variants[0]['score'] - ($r['candidates'][0]['score'] - $c['score']), 2)];
        }
        usort($variants, fn($a, $b) => $b['score'] <=> $a['score']);
        $conf = 1.0;
        foreach ($report as $r) {
            $s = array_column($r['candidates'], 'score');
            $p = count($s) > 1 ? 1 / (1 + array_sum(array_map(fn($x) => exp($x - $s[0]), array_slice($s, 1)))) : (count($s) === 1 ? 0.6 : 0.0);
            $conf = min($conf, $p);
        }
        return ['text' => $text, 'restored' => $variants[0]['text'], 'variants' => array_slice($variants, 0, (int)($opt['max'] ?? 3)), 'slots' => $report, 'confidence' => round($conf, 2)];
    }

    private function anyWordBefore(array $u, int $si, array $fill): bool { for ($j = $si - 1; $j >= 0; $j--) if ($u[$j]['t'] === 'word' || isset($fill[$j])) return true; return false; }
    private function anyWordAfter(array $u, int $si): bool { for ($j = $si + 1; $j < count($u); $j++) if ($u[$j]['t'] !== 'sign') return true; return false; }

    /**
     * Пропуск: луч по позициям для каждой длины. Признаки кандидата — цепочка корпуса через пропуск до правого контекста
     * (V1, V2), грамматика (V3, V4), картина мира (V5, V6), длина пропуска неизвестной длины (V9); оценка — по весам ситуации.
     */
    private function gap(array $left, array $right, array $ks, array $world, bool $free): array
    {
        $out = [];
        foreach ($ks as $k) {
            $beam = [['w' => [], 'g' => 0.0, 'm' => 0.0, 'why' => []]];
            for ($i = 0; $i < $k; $i++) {
                $nb = [];
                $last = $i === $k - 1;
                foreach ($beam as $b) {
                    $ctx = array_merge($left, $b['w']);
                    $a = $ctx[count($ctx) - 2] ?? ''; $p = $ctx[count($ctx) - 1];
                    $pool = $this->next($a, $p, $last ? ($right[0] ?? null) : null);
                    if ($i === 0 || $last) foreach (array_keys($world) as $wf) $pool[] = $wf;
                    foreach (array_unique($pool) as $x) {
                        [$g, $gw] = $this->grammar($x, $p === '<s>' ? null : $p, $last ? (($right[0] ?? '</s>') === '</s>' ? null : $right[0]) : null);
                        $why = $b['why'];
                        if ($gw !== null) $why[] = $gw;
                        $wv = 0.0;
                        if (isset($world[$x])) { $wv = $world[$x][0]; $why[] = $world[$x][1]; }
                        elseif ((($lk = $this->link($x))[1]) !== null) { $wv = $lk[0]; $why[] = $lk[1]; }
                        $nb[] = ['w' => [...$b['w'], $x], 'g' => $b['g'] + $g, 'm' => $b['m'] + $wv, 'why' => $why];
                    }
                }
                foreach ($nb as &$c) {
                    [$fs, $ls] = $this->chain(array_merge($left, $c['w'], $last ? $right : []), count($left));
                    $c['f'] = ['form' => $fs, 'lemma' => $ls, 'grammar' => $c['g'], 'world' => $c['m'], 'edit' => 0.0, 'length' => $free ? (float)$k : 0.0];
                    $c['s'] = $this->score($c['f']);
                }
                unset($c);
                usort($nb, fn($x, $y) => $y['s'] <=> $x['s']);
                // Луч не отсекает подсказанное картиной мира: его судьбу решают веса ситуации, а не одна оценка корпуса.
                $beam = array_slice($nb, 0, self::BEAM);
                $beam = [...$beam, ...array_slice(array_values(array_filter(array_slice($nb, self::BEAM), fn($x) => $x['m'] > 0)), 0, self::BEAM)];
            }
            foreach ($beam as $b) $out[] = ['words' => $b['w'], 'f' => $b['f'], 'why' => array_values(array_unique($b['why']))];
        }
        return $out;
    }

    /** Неразборчивое слово (V7): близкие по написанию, отобранные контекстом; ничего близкого — пусто (V8: пропуск). */
    private function garbled(string $bad, array $left, array $right, array $world): array
    {
        $near = $this->near($bad);
        if ($near === []) return [];
        $p = $left[count($left) - 1];
        $out = [];
        foreach ($near as $x => $d) {
            [$g, $gw] = $this->grammar((string)$x, $p === '<s>' ? null : $p, ($right[0] ?? '</s>') === '</s>' ? null : $right[0]);
            $why = ["V7 похоже на «{$bad}»: правок {$d}"];
            if ($gw !== null) $why[] = $gw;
            [$fs, $ls] = $this->chain(array_merge($left, [(string)$x], $right), count($left));
            $wv = 0.0;
            if (isset($world[$x])) { $wv = $world[$x][0]; $why[] = $world[$x][1]; }
            elseif ((($lk = $this->link((string)$x))[1]) !== null) { $wv = $lk[0]; $why[] = $lk[1]; }
            $out[] = ['words' => [(string)$x], 'f' => ['form' => $fs, 'lemma' => $ls, 'grammar' => $g, 'world' => $wv, 'edit' => -(float)$d, 'length' => 0.0], 'why' => $why];
        }
        return $out;
    }

    /** Предложение из единиц и заполненного: первое слово — с заглавной, как во входе. */
    private function render(array $u, array $fill): string
    {
        $parts = [];
        foreach ($u as $i => $x) {
            if (isset($fill[$i])) { foreach ($fill[$i] as $w) $parts[] = ['w', $w]; continue; }
            $parts[] = [$x['t'] === 'sign' ? 's' : 'w', $x['raw'] ?? ''];
        }
        $s = '';
        foreach ($parts as $k => [$t, $v]) $s .= ($t === 's' && preg_match('/^[.,!?;:»)]$/u', $v)) || $k === 0 ? $v : ' ' . $v;
        return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1);
    }
}
