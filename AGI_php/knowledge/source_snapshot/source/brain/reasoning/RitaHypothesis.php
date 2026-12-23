<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaHypRead.php';

/**
 * Модуль гипотез связей — координатор динамических связей (Rita/docs/68-HYPOTHESIS-MODULE.md, D-348r, П-22…П-33).
 *
 * Свободный контур с СОБСТВЕННОЙ памятью: общая картина мира доступна только на чтение (RitaHypRead: драйвер READONLY +
 * фильтр запросов), всё своё — в отдельной базе модуля (по умолчанию в памяти процесса):
 *   временная память сеанса  rh_session, rh_node, rh_edge, rh_rule, rh_trace  — живёт до close();
 *   журнал гипотез           rh_journal                                      — только дописывается (INSERT), никогда UPDATE/DELETE.
 * Наружу модуль отдаёт только гипотезы с доказательствами и итогом жёстких проверок; в общую базу не пишет ничего.
 *
 * Ход сеанса (девять шагов ТЗ, раздел 9.1): задача → сущности (seeds) → известные связи (copy: срез N шагов, KNOWN) →
 * временная структура (activate: распространение с затуханием по расстоянию и вееру) → дополнительные связи
 * (генераторы: path_rule — правила путей R1∘R2[∘R3]⇒R с опорой и уверенностью, найденные в копии; link_score — общие
 * соседи; base — предсказатель основной системы как один из голосов, только чтение) → варианты (propose) →
 * проверка (check: self, range, kind_part, contradiction, rejected_before, known) → запись опыта (журнал).
 *
 * Состояния связи в копии: KNOWN (скопирована), INFERRED (выведена правилом из KNOWN с уверенностью ≥ inferred_conf),
 * HYPOTHESIS, REJECTED (с причиной; в этом журнале повторно не предлагается — П-26). Статус гипотезы не растёт от
 * повторного использования: повтор — строка `duplicate`, уверенность берётся только из доказательств (П-56).
 */
final class RitaHypothesis
{
    public const STATES = ['KNOWN', 'INFERRED', 'HYPOTHESIS', 'REJECTED'];
    public const CATEGORIES = ['accepted', 'rejected-rule', 'no-algorithm', 'no-data', 'contradiction', 'duplicate'];

    /** Параметры по умолчанию; данные rita_order hypothesis.method (если есть) переопределяют, вызов — тоже. */
    private array $cfg = [
        'hops' => 3, 'max_nodes' => 2000, 'hub' => 250, 'path_len' => 3, 'branch' => 40,
        'min_support' => 2, 'min_conf' => 0.05, 'inferred_conf' => 0.6, 'inferred_support' => 3,
        'decay' => 0.5, 'act_limit' => 400,
        'w_rule' => 1.0, 'w_link' => 0.2, 'w_act' => 0.0, 'w_base' => 1.0, 'w_rule_max' => 0.0,
        'checks' => 1, 'genus_kinds' => 0,
    ];
    private array $inverse = ['has_part' => 'part_of', 'part_of' => 'has_part'];
    private PDO $own;
    private array $g;
    private array $doubts;
    private array $range = [];
    private array $anc = [];
    private array $s = [];
    private int $seq = 0;
    /** @var null|callable(string $subj, string $rel): array<array{value:string,score:float}> */
    private $base = null;

    public function __construct(private RitaHypRead $kb, string $ownPath = ':memory:', array $cfg = [])
    {
        try { foreach ($kb->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'hypothesis.method' AND version = 1") as $r) $this->cfg[(string)$r['key_name']] = (float)$r['dir']; }
        catch (Throwable) {}
        $this->cfg = array_merge($this->cfg, $cfg);
        $this->own = new PDO('sqlite:' . $ownPath);
        $this->own->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->own->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->schema();
        $this->g = $kb->graph();
        $this->doubts = $kb->doubtedEdges();
        foreach ($this->g['out'] as $subj => $rels) foreach ($rels as $rel => $objs) foreach ($objs as $o) {
            $p = strstr((string)$o, ':', true) ?: '';
            $this->range[$rel][$p] = ($this->range[$rel][$p] ?? 0) + 1;
        }
    }

    public function config(array $set = []): array { $this->cfg = array_merge($this->cfg, $set); return $this->cfg; }

    /** Предсказатель основной системы как один голос (только чтение; версия Б = основная система + координатор). */
    public function useBase(?callable $f): void { $this->base = $f; }

    public function own(): PDO { return $this->own; }

    private function schema(): void
    {
        $this->own->exec('CREATE TABLE IF NOT EXISTS rh_session (id INTEGER PRIMARY KEY, task TEXT, goal TEXT, created TEXT, ttl INTEGER)');
        $this->own->exec('CREATE TABLE IF NOT EXISTS rh_node (session INTEGER, id TEXT, layer TEXT, hop INTEGER, activation REAL, copied_from TEXT)');
        $this->own->exec('CREATE TABLE IF NOT EXISTS rh_edge (session INTEGER, subj TEXT, rel TEXT, obj TEXT, layer TEXT, state TEXT, weight REAL, confidence REAL, origin TEXT, evidence TEXT, cond TEXT, history TEXT)');
        $this->own->exec('CREATE TABLE IF NOT EXISTS rh_rule (session INTEGER, head TEXT, body TEXT, support INTEGER, body_count INTEGER, confidence REAL, examples TEXT)');
        $this->own->exec('CREATE TABLE IF NOT EXISTS rh_trace (session INTEGER, step INTEGER, what TEXT, data TEXT)');
        $this->own->exec('CREATE TABLE IF NOT EXISTS rh_journal (id INTEGER PRIMARY KEY, at TEXT, task TEXT, subj TEXT, rel TEXT, obj TEXT, origin TEXT, confidence REAL, evidence TEXT, checks TEXT, state TEXT, category TEXT, note TEXT)');
        $this->own->exec('CREATE INDEX IF NOT EXISTS rh_journal_key ON rh_journal (subj, rel, obj)');
        // Собственная картина мира модуля (П-60, слово владельца): образы, загруженные Ритой, живут сколько нужно, без
        // удаления; в общую базу не уходят; в копию сеанса входят с состоянием OWN, если включено own_picture.
        $this->own->exec('CREATE TABLE IF NOT EXISTS rh_own (subj TEXT, rel TEXT, obj TEXT, confidence REAL, origin TEXT, at TEXT, PRIMARY KEY (subj, rel, obj))');
    }

    /** Слой отношения (П-27): structure, function, causal, time, information, control — по виду связи. */
    public static function layer(string $rel): string
    {
        return match (true) {
            in_array($rel, ['has_part', 'part_of', 'made_of', 'made_from', 'is_a', 'lives_in'], true) => 'structure',
            in_array($rel, ['used_for', 'can', 'gives', 'serves', 'uses_tool', 'needs'], true) => 'function',
            in_array($rel, ['causes', 'undergoes'], true) => 'causal',
            in_array($rel, ['next', 'before', 'after'], true) => 'time',
            in_array($rel, ['measured_in', 'has_quality'], true) => 'information',
            in_array($rel, ['controls', 'regulates'], true) => 'control',
            default => 'other',
        };
    }

    /**
     * Сеанс задачи: срез-копия окрестности seeds (hops шагов, не больше max_nodes узлов; узел-«хаб» с веером > hub в срез
     * входит, но дальше не раскрывается). $hide — связи, скрытые в копии задачи: [[subj, rel]] (все значения) или
     * [[subj, rel, obj]]. → номер сеанса
     */
    public function open(string $task, array $seeds, array|Closure $hide = [], string $goal = ''): int
    {
        $sid = ++$this->seq;
        $hs = []; $ht = [];
        if ($hide instanceof Closure) $hidden = $hide;
        else {
            foreach ($hide as $h) { if (count($h) === 2) $hs["{$h[0]}|{$h[1]}"] = true; else $ht["{$h[0]}|{$h[1]}|{$h[2]}"] = true; }
            $hidden = fn(string $a, string $r, string $b): bool => isset($hs["$a|$r"]) || isset($ht["$a|$r|$b"]);
        }
        $out = $this->g['out']; $in = $this->g['in'];
        $hop = [];
        foreach ($seeds as $x) $hop[$x] = 0;
        $front = array_keys($hop);
        for ($k = 1; $k <= (int)$this->cfg['hops'] && $front !== [] && count($hop) < $this->cfg['max_nodes']; $k++) {
            $next = [];
            foreach ($front as $x) {
                if ($this->fan($x) > $this->cfg['hub'] && $k > 1) continue;
                foreach ([$out[$x] ?? [], $in[$x] ?? []] as $dir => $rels) foreach ($rels as $rel => $ys) foreach ($ys as $y) {
                    if ($dir === 0 ? $hidden($x, $rel, $y) : $hidden($y, $rel, $x)) continue;
                    if (isset($hop[$y])) continue;
                    if (count($hop) >= $this->cfg['max_nodes']) break 3;
                    $hop[$y] = $k; $next[] = $y;
                }
            }
            $front = $next;
        }
        $adj = []; $edges = [];
        foreach ($hop as $x => $_) foreach ($out[$x] ?? [] as $rel => $ys) foreach ($ys as $y) {
            if (!isset($hop[$y]) || $hidden($x, $rel, $y)) continue;
            $adj[$x][] = [$rel, $y]; $adj[$y][] = [$rel . '~', $x];
            $edges[] = [$x, $rel, $y];
        }
        if (!empty($this->cfg['own_picture'])) {
            $q = $this->own->prepare('SELECT subj, rel, obj FROM rh_own WHERE confidence >= ?');
            $q->execute([(float)($this->cfg['own_min'] ?? 0)]);
            foreach ($q->fetchAll() as $r) {
                [$x, $rel, $y] = [$r['subj'], $r['rel'], $r['obj']];
                if (!isset($hop[$x]) || !isset($hop[$y]) || $hidden($x, $rel, $y)) continue;
                $adj[$x][] = [$rel, $y]; $adj[$y][] = [$rel . '~', $x]; $edges[] = [$x, $rel, $y];
            }
        }
        $this->s[$sid] = ['task' => $task, 'seeds' => $seeds, 'hop' => $hop, 'adj' => $adj, 'edges' => $edges, 'hidden' => $hidden, 'trace' => 0];
        $this->own->beginTransaction();
        $this->own->prepare('INSERT INTO rh_session (id, task, goal, created, ttl) VALUES (?,?,?,?,?)')->execute([$sid, $task, $goal, gmdate('c'), 3600]);
        $n = $this->own->prepare('INSERT INTO rh_node (session, id, layer, hop, activation, copied_from) VALUES (?,?,?,?,?,?)');
        foreach ($hop as $x => $k) $n->execute([$sid, $x, strstr((string)$x, ':', true) ?: '', $k, 0.0, 'rita_concept:' . $x]);
        $e = $this->own->prepare('INSERT INTO rh_edge (session, subj, rel, obj, layer, state, weight, confidence, origin, evidence, cond, history) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
        foreach ($edges as [$a, $r, $b]) $e->execute([$sid, $a, $r, $b, self::layer($r), 'KNOWN', 1.0, 1.0, 'copy', "rita_relation:$a|$r|$b", null, null]);
        $this->own->commit();
        $this->trace($sid, 'copy', ['nodes' => count($hop), 'edges' => count($edges)]);
        return $sid;
    }

    public function close(int $sid): void
    {
        foreach (['rh_node', 'rh_edge', 'rh_rule', 'rh_trace'] as $t) $this->own->prepare("DELETE FROM $t WHERE session = ?")->execute([$sid]);
        $this->own->prepare('DELETE FROM rh_session WHERE id = ?')->execute([$sid]);
        unset($this->s[$sid]);
    }

    public function slice(int $sid): array { $s = $this->s[$sid]; return ['nodes' => count($s['hop']), 'edges' => count($s['edges'])]; }

    private function fan(string $x): int
    {
        $n = 0;
        foreach ([$this->g['out'][$x] ?? [], $this->g['in'][$x] ?? []] as $rels) foreach ($rels as $ys) $n += count($ys);
        return $n;
    }

    private function trace(int $sid, string $what, array $data): void
    {
        $this->own->prepare('INSERT INTO rh_trace (session, step, what, data) VALUES (?,?,?,?)')->execute([$sid, ++$this->s[$sid]['trace'], $what, json_encode($data, JSON_UNESCAPED_UNICODE)]);
    }

    /**
     * Распространение активации по копии (П-24): a(seed) = 1, сосед получает a·decay / ln(e + веер) за шаг; сумма по путям.
     * Достигнутое — кандидаты, не связи. → [id => активация] по убыванию (без seeds)
     */
    public function activate(int $sid, ?array $from = null): array
    {
        $s = $this->s[$sid];
        $a = []; $front = [];
        foreach ($from ?? $s['seeds'] as $x) { $a[$x] = 1.0; $front[$x] = 1.0; }
        for ($k = 1; $k <= (int)$this->cfg['hops'] + 1 && $front !== []; $k++) {
            $next = [];
            foreach ($front as $x => $v) {
                $nb = $s['adj'][$x] ?? [];
                if ($nb === []) continue;
                $give = $v * $this->cfg['decay'] / log(M_E + count($nb));
                foreach ($nb as [, $y]) { $a[$y] = ($a[$y] ?? 0) + $give; $next[$y] = ($next[$y] ?? 0) + $give; }
            }
            arsort($next);
            $front = array_slice($next, 0, (int)$this->cfg['act_limit'], true);
        }
        foreach ($from ?? $s['seeds'] as $x) unset($a[$x]);
        arsort($a);
        return $a;
    }

    /** Пути из x длиной 1..path_len по копии: [тело "r1/r2~/r3" => [y => true]] (без возврата в x, ветвление ограничено). */
    private function paths(int $sid, string $x): array
    {
        $adj = $this->s[$sid]['adj'];
        $res = [];
        $layer = [['', $x, [$x => true]]];
        for ($k = 1; $k <= (int)$this->cfg['path_len']; $k++) {
            $next = [];
            foreach ($layer as [$body, $z, $seen]) {
                $nb = $adj[$z] ?? [];
                if ($k > 1 && count($nb) > $this->cfg['hub']) continue;
                if (count($nb) > $this->cfg['branch']) $nb = array_slice($nb, 0, (int)$this->cfg['branch']);
                foreach ($nb as [$r, $y]) {
                    if (isset($seen[$y])) continue;
                    $b = $body === '' ? $r : "$body/$r";
                    $res[$b][$y] = true;
                    if ($k < $this->cfg['path_len']) $next[] = [$b, $y, $seen + [$y => true]];
                }
            }
            $layer = $next;
        }
        return $res;
    }

    /**
     * Правила путей для связи $rel (П-25, вид AMIE: тело ⇒ rel), найденные в копии на понятиях с известной rel:
     * опора = пар (x, y) с путём и rel(x, y); уверенность PCA = опора / пар с путём у x, имеющих rel. → [тело => [support, count, conf]]
     */
    public function mineRules(int $sid, string $rel, array $exclude = []): array
    {
        $s = $this->s[$sid];
        $ex = array_flip($exclude);
        $sup = []; $cnt = [];
        $n = 0;
        foreach ($s['edges'] as [$a, $r]) {
            if ($r !== $rel || isset($ex[$a]) || isset($done[$a])) continue;
            $done[$a] = true;
            if (++$n > 300) break;
            $truth = [];
            foreach ($s['adj'][$a] as [$rr, $y]) if ($rr === $rel) $truth[$y] = true;
            foreach ($this->paths($sid, $a) as $body => $ys) {
                if ($body === $rel) continue;
                foreach ($ys as $y => $_) { $cnt[$body] = ($cnt[$body] ?? 0) + 1; if (isset($truth[$y])) $sup[$body] = ($sup[$body] ?? 0) + 1; }
            }
        }
        $rules = [];
        foreach ($sup as $b => $v) {
            $conf = $v / $cnt[$b];
            if ($v >= $this->cfg['min_support'] && $conf >= $this->cfg['min_conf']) $rules[$b] = [$v, $cnt[$b], round($conf, 4)];
        }
        uasort($rules, fn($p, $q) => $q[2] <=> $p[2]);
        $st = $this->own->prepare('INSERT INTO rh_rule (session, head, body, support, body_count, confidence, examples) VALUES (?,?,?,?,?,?,?)');
        foreach (array_slice($rules, 0, 50, true) as $b => [$v, $c, $conf]) $st->execute([$sid, $rel, $b, $v, $c, $conf, null]);
        $this->trace($sid, 'rules', ['head' => $rel, 'n' => count($rules), 'examples' => $n]);
        return $rules;
    }

    /** Предки по is_a в общей картине мира (только чтение). */
    private function ancestors(string $x): array
    {
        if (isset($this->anc[$x])) return $this->anc[$x];
        $seen = []; $st = [$x];
        while ($st !== [] && count($seen) < 60) { $z = array_pop($st); foreach ($this->g['out'][$z]['is_a'] ?? [] as $p) if (!isset($seen[$p])) { $seen[$p] = true; $st[] = $p; } }
        return $this->anc[$x] = $seen;
    }

    /**
     * Жёсткие проверки (П-29, раздел 3.3): → [state, category, checks{имя: pass|fail}]
     *   self — не сама сущность; range — вид значения допустим для связи (по данным: доля префикса среди значений rel);
     *   kind_part — для частей значение не род и не вид сущности (ошибка «вид — часть рода»);
     *   contradiction — нет открытого сомнения на эту связь и нет обратной связи того же вида (часть ↔ целое наоборот);
     *   rejected_before — в журнале не было REJECTED на эту связь (повторно не предлагаем); known — связь уже есть.
     */
    public function check(int $sid, string $subj, string $rel, string $obj, string $origin, float $conf, int $support = 0): array
    {
        $c = [];
        $c['self'] = $obj !== $subj;
        $p = strstr($obj, ':', true) ?: '';
        $tot = array_sum($this->range[$rel] ?? []);
        $c['range'] = $tot === 0 || ($this->range[$rel][$p] ?? 0) / $tot >= 0.01;
        // Только части и целое: у материалов вид и материал совпадают законно (лёд — айсберг is_a и made_of; L-129).
        $c['kind_part'] = !in_array($rel, ['has_part', 'part_of'], true)
            || (!isset($this->ancestors($subj)[$obj]) && !isset($this->ancestors($obj)[$subj]));
        // Обратная связь того же вида (o rel s) для несимметричных связей — противоречие (часть не содержит целое).
        $asym = in_array($rel, ['has_part', 'part_of', 'made_of', 'made_from', 'is_a'], true);
        // Скрытое в сеансе не видно и проверке (иначе мерило подсматривает ответ).
        $c['contradiction'] = !isset($this->doubts["$subj|$rel|$obj"]) && !($asym && in_array($subj, $this->g['out'][$obj][$rel] ?? [], true) && !($this->s[$sid]['hidden'])($obj, $rel, $subj));
        // Порядок «часть — целое» (L-136, подсказка): понятие, которое в картине мира чаще бывает частью, вряд ли содержит
        // понятие, которое чаще бывает целым. Ранг = (раз частью) − (раз целым) по has_part/part_of без скрытого в сеансе.
        if (in_array($rel, ['has_part', 'part_of'], true)) {
            [$whole, $part] = $rel === 'has_part' ? [$subj, $obj] : [$obj, $subj];
            [$rw, $nw] = $this->partRank($sid, $whole); [$rp, $np] = $this->partRank($sid, $part);
            // Решающая только при достаточных сведениях об обоих (≥ 3 упоминаний) и явной разнице (≥ 3), иначе — нет подсказки.
            $hint = $nw < 3 || $np < 3 || abs($rw - $rp) < 3 ? null : $rw < $rp;
        }
        // Род — понятие, у которого в картине мира есть и другие виды (П-83): «измерение», «последовательность» родами
        // не служат. Включается genus_kinds (число других видов, 0 — выключено).
        if ($rel === 'is_a' && (int)$this->cfg['genus_kinds'] > 0) {
            $hid = $this->s[$sid]['hidden'] ?? fn() => false; $k = 0;
            foreach ($this->g['in'][$obj]['is_a'] ?? [] as $x) if ($x !== $subj && !$hid($x, 'is_a', $obj)) $k++;
            $c['genus_kinds'] = $k >= (int)$this->cfg['genus_kinds'];
        }
        $c['rejected_before'] = !$this->rejectedBefore($subj, $rel, $obj);
        if (!(bool)$this->cfg['checks']) $c = array_map(fn() => true, $c);
        // Подсказка, не проверка (E-48: жёсткой проверкой отвергала верное при скудных сведениях о понятии) — только для
        // разрешения спора внутри найденного (RitaSeek::compare).
        $hintOnly = isset($hint) && $hint !== null ? ['part_whole_hint' => $hint] : [];
        $known = in_array($obj, $this->g['out'][$subj][$rel] ?? [], true) && !($this->s[$sid]['hidden'])($subj, $rel, $obj);
        $failed = array_keys(array_filter($c, fn($v) => !$v));
        $c += $hintOnly;
        if ($known) return ['KNOWN', 'duplicate', $c];
        if ($failed !== []) {
            $cat = in_array('contradiction', $failed, true) ? 'contradiction' : (in_array('rejected_before', $failed, true) ? 'duplicate' : 'rejected-rule');
            return ['REJECTED', $cat, $c];
        }
        $state = $origin === 'path_rule' && $conf >= $this->cfg['inferred_conf'] && $support >= $this->cfg['inferred_support'] ? 'INFERRED' : 'HYPOTHESIS';
        return [$state, 'accepted', $c];
    }

    /** [ранг «частности», число свидетельств]: + раз частью, − раз целым (has_part, part_of), скрытое в сеансе не считается. */
    public function partRank(int $sid, string $x): array
    {
        $hid = $this->s[$sid]['hidden'] ?? fn() => false;
        $asPart = 0; $asWhole = 0;
        foreach ($this->g['in'][$x]['has_part'] ?? [] as $w) if (!$hid($w, 'has_part', $x)) $asPart++;
        foreach ($this->g['out'][$x]['part_of'] ?? [] as $w) if (!$hid($x, 'part_of', $w)) $asPart++;
        foreach ($this->g['out'][$x]['has_part'] ?? [] as $p) if (!$hid($x, 'has_part', $p)) $asWhole++;
        foreach ($this->g['in'][$x]['part_of'] ?? [] as $p) if (!$hid($p, 'part_of', $x)) $asWhole++;
        return [$asPart - $asWhole, $asPart + $asWhole];
    }

    private function rejectedBefore(string $s, string $r, string $o): bool
    {
        $st = $this->own->prepare("SELECT 1 FROM rh_journal WHERE subj = ? AND rel = ? AND obj = ? AND state = 'REJECTED' LIMIT 1");
        $st->execute([$s, $r, $o]);
        return $st->fetchColumn() !== false;
    }

    /**
     * Варианты значения связи (subj, rel, ?) из копии: генераторы → сборка с весами → проверки.
     * → [{value, score, state, category, origin: {генератор: оценка}, evidence: [...], checks}] по убыванию оценки
     */
    public function propose(int $sid, string $subj, string $rel, int $k = 10): array
    {
        $f = [];   // value → generator → score
        $ev = [];
        $rules = $this->mineRules($sid, $rel, [$subj]);
        $best = []; $bestSup = [];
        foreach ($this->paths($sid, $subj) as $body => $ys) {
            if (!isset($rules[$body])) continue;
            [$sup, , $conf] = $rules[$body];
            foreach ($ys as $y => $_) {
                $f[$y]['rule'] = 1 - (1 - ($f[$y]['rule'] ?? 0)) * (1 - $conf);
                if ($conf > ($best[$y] ?? 0)) { $best[$y] = $conf; $bestSup[$y] = $sup; }
                if (count($ev[$y] ?? []) < 3) $ev[$y][] = "rule:$body=>$rel($conf/$sup)";
            }
        }
        foreach ($best as $y => $v) $f[$y]['rule_max'] = $v;
        $act = $this->activate($sid, [$subj]);
        $max = $act === [] ? 1 : max($act);
        $mine = [];
        foreach ($this->s[$sid]['adj'][$subj] ?? [] as [, $z]) $mine[$z] = true;
        foreach (array_slice($act, 0, 200, true) as $y => $v) {
            $f[$y]['act'] = $v / $max;
            $cn = 0.0;
            foreach ($this->s[$sid]['adj'][$y] ?? [] as [, $z]) if (isset($mine[$z])) $cn += 1 / log(M_E + count($this->s[$sid]['adj'][$z] ?? []));
            if ($cn > 0) $f[$y]['link'] = $cn;
        }
        if ($this->base !== null) {
            $bs = ($this->base)($subj, $rel);
            $bm = $bs === [] ? 1 : max(1e-9, (float)$bs[0]['score']);
            foreach (array_slice($bs, 0, 30) as $i => $b) { $f[$b['value']]['base'] = (float)$b['score'] / $bm; $ev[$b['value']][] = 'base'; }
        }
        $lm = 1e-9; foreach ($f as $x) $lm = max($lm, $x['link'] ?? 0);
        $out = [];
        foreach ($f as $y => $x) {
            $y = (string)$y;
            $score = $this->cfg['w_rule'] * ($x['rule'] ?? 0) + $this->cfg['w_rule_max'] * ($x['rule_max'] ?? 0)
                + $this->cfg['w_link'] * (($x['link'] ?? 0) / $lm) + $this->cfg['w_act'] * ($x['act'] ?? 0) + $this->cfg['w_base'] * ($x['base'] ?? 0);
            if ($score <= 0) continue;
            $out[] = ['value' => $y, 'score' => round($score, 5), 'origin' => $x, 'evidence' => $ev[$y] ?? []];
        }
        usort($out, fn($a, $b) => [$b['score'], $a['value']] <=> [$a['score'], $b['value']]);
        $res = [];
        foreach ($out as $o) {
            if (count($res) >= $k) break;
            $origin = isset($o['origin']['rule']) ? 'path_rule' : (isset($o['origin']['base']) ? 'base' : (isset($o['origin']['link']) ? 'link_score' : 'activation'));
            [$state, $cat, $checks] = $this->check($sid, $subj, $rel, $o['value'], $origin, (float)($best[$o['value']] ?? 0), (int)($bestSup[$o['value']] ?? 0));
            $o += ['state' => $state, 'category' => $cat, 'checks' => $checks, 'gen' => $origin];
            if ($state === 'REJECTED' || $state === 'KNOWN') { $o['passed'] = false; } else $o['passed'] = true;
            $res[] = $o;
        }
        $this->trace($sid, 'propose', ['subj' => $subj, 'rel' => $rel, 'candidates' => count($out)]);
        return $res;
    }

    /**
     * Конфигурации управления по состояниям (П-27, П-58; образ Ст. Бира: «природа и объём управления видны в поведении
     * соединений», тип соединения меняется во времени). Из переходов rita_state_trans (только чтение) для класса: в каждом
     * состоянии — управляющие соединения = величины условий выхода из него (self.v, exec.g …) → переход. Пишутся в копию
     * (rh_edge, layer control, cond = условие, state HYPOTHESIS, origin config). Поведение соединений: какие величины
     * управляют в каждом состоянии, какие общие для всех (стержень управления), какие только в одном (местное управление),
     * меняется ли набор соединений (структура) или только значения при той же структуре (состояние).
     * → {states: {состояние: {exits: [[в, условие, [величины]]], control: [величины]}}, core: [...], local: [...], structure_changes, same_structure}
     */
    public function configurations(int $sid, string $class): array
    {
        $st = [];
        foreach ($this->kb->rows('SELECT from_state, to_state, cond, process FROM rita_state_trans WHERE class = ? ORDER BY from_state, to_state', [$class]) as $r) {
            preg_match_all('/\b(self|exec|env)\.([A-Za-z_][A-Za-z0-9_]*)/', (string)$r['cond'], $m);
            $vars = array_values(array_unique(array_map(fn($a, $b) => "$a.$b", $m[1], $m[2])));
            $st[$r['from_state']]['exits'][] = [$r['to_state'], (string)$r['cond'], $vars];
            $st[$r['to_state']] ??= ['exits' => []];
        }
        $e = $this->own->prepare('INSERT INTO rh_edge (session, subj, rel, obj, layer, state, weight, confidence, origin, evidence, cond, history) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
        $count = [];
        foreach ($st as $s => &$x) {
            $ctl = [];
            foreach ($x['exits'] as [$to, $cond, $vars]) foreach ($vars as $v) {
                $ctl[$v] = true;
                $e->execute([$sid, "$class@$s", 'controlled_by', $v, 'control', 'HYPOTHESIS', 1.0, 0.5, 'config', "rita_state_trans:$class|$s|$to", $cond, null]);
            }
            $x['control'] = array_keys($ctl);
            foreach ($x['control'] as $v) $count[$v] = ($count[$v] ?? 0) + 1;
        }
        unset($x);
        $active = array_filter($st, fn($x) => $x['control'] !== []);
        $n = count($active);
        $core = array_keys(array_filter($count, fn($c) => $n > 1 && $c === $n));
        $local = array_keys(array_filter($count, fn($c) => $c === 1));
        $sets = array_unique(array_map(fn($x) => implode(',', $x['control']), $active));
        return ['states' => $st, 'core' => $core, 'local' => $local, 'with_control' => $n, 'configs' => count($sets),
            'structure_changes' => count($sets) > 1, 'same_structure' => $n > 1 && count($sets) === 1];
    }

    /**
     * Конкретные цепочки тела правила от x до y в копии (для разбора «почему»): [[x, r1, z1, r2, y], …], не больше $limit.
     */
    public function chains(int $sid, string $x, string $body, string $y, int $limit = 3): array
    {
        $adj = $this->s[$sid]['adj'] ?? [];
        $steps = explode('/', $body);
        $res = [];
        $walk = function (string $z, int $i, array $path) use (&$walk, &$res, $adj, $steps, $y, $limit) {
            if (count($res) >= $limit) return;
            if ($i === count($steps)) { if ($z === $y) $res[] = $path; return; }
            foreach ($adj[$z] ?? [] as [$r, $n]) if ($r === $steps[$i] && !in_array($n, $path, true)) $walk((string)$n, $i + 1, array_merge($path, [$r, (string)$n]));
        };
        $walk($x, 0, [$x]);
        return $res;
    }

    /** Веер сущности в копии (число соединений) — для разбора: путь через «хаб» объясняет слабо. */
    public function sliceFan(int $sid, string $x): int { return count($this->s[$sid]['adj'][$x] ?? []); }

    /** Правила сеанса для связи (как нашёл mineRules последним вызовом): [тело => [support, count, conf]]. */
    public function sessionRules(int $sid, string $rel): array
    {
        $st = $this->own->prepare('SELECT body, support, body_count, confidence FROM rh_rule WHERE session = ? AND head = ?');
        $st->execute([$sid, $rel]);
        $o = []; foreach ($st->fetchAll() as $r) $o[$r['body']] = [(int)$r['support'], (int)$r['body_count'], (float)$r['confidence']];
        return $o;
    }

    /** Виды сущности (обратные is_a) в общей картине мира — следствие связи по наследованию. */
    public function kinds(string $x, int $max = 200): array
    {
        $seen = []; $st = [$x];
        while ($st !== [] && count($seen) < $max) { $z = array_pop($st); foreach ($this->g['in'][$z]['is_a'] ?? [] as $k) if (!isset($seen[$k])) { $seen[$k] = true; $st[] = $k; } }
        return array_keys($seen);
    }

    public function globalFan(string $x): int { return $this->fan($x); }

    /**
     * Граф величин области проектирования (П-28, И-6): ребро a → b, если a входит в выражение расчёта b; узлы вложенных
     * узлов называются как у решателя (префикс_величина), вход вложенного — из выражения карты родителя. Только чтение.
     * → ['edges' => [a => [b => выражение]], 'unit' => [величина => единица], 'title' => [величина => название]]
     */
    public function quantityGraph(string $domain, string $pre = '', int $depth = 0, ?array &$g = null): array
    {
        $g ??= ['edges' => [], 'unit' => [], 'title' => []];
        if ($depth > 4) return $g;
        $fn = ['min', 'max', 'sqrt', 'ceil', 'floor', 'abs', 'round', 'pow', 'log', 'exp', 'sin', 'cos', 'tan', 'pi'];
        $ids = function (string $e) use ($fn): array { preg_match_all('/\b[a-z_][a-z0-9_]*\b/i', $e, $m); return array_values(array_diff(array_unique($m[0]), $fn)); };
        foreach ($this->kb->rows('SELECT var, unit, title, kind FROM rita_design_var WHERE domain = ?', [$domain]) as $v) { $g['unit'][$pre . $v['var']] = (string)$v['unit']; $g['title'][$pre . $v['var']] = (string)$v['title']; $g['kind'][$pre . $v['var']] = (string)$v['kind']; }
        foreach ($this->kb->rows("SELECT var, expr, cond FROM rita_design_calc WHERE domain = ?", [$domain]) as $c) {
            foreach ($ids((string)$c['expr']) as $d) if ($d !== $c['var']) $g['edges'][$pre . $d][$pre . $c['var']] = (string)$c['expr'];
            // Выбор исполнения действует через условие строки (material=water): ребро «выбор → величина».
            if (preg_match_all('/\b([a-z_][a-z0-9_]*)\s*(?:=|!=|<|>)/i', (string)$c['cond'], $cm))
                foreach (array_unique($cm[1]) as $d) if ($d !== $c['var']) $g['edges'][$pre . $d][$pre . $c['var']] = 'cond:' . $c['cond'];
        }
        foreach ($this->kb->rows('SELECT child, prefix, map FROM rita_design_child WHERE domain = ? ORDER BY n', [$domain]) as $k) {
            $cp = $pre . $k['prefix'] . '_';
            foreach (array_filter(array_map('trim', explode(';', (string)$k['map']))) as $pair) {
                if (!str_contains($pair, '=')) continue;
                [$in, $expr] = array_map('trim', explode('=', $pair, 2));
                foreach ($ids($expr) as $d) $g['edges'][$pre . $d][$cp . $in] = "map:$expr";
            }
            $this->quantityGraph((string)$k['child'], $cp, $depth + 1, $g);
        }
        return $g;
    }

    /** Кратчайшая цепочка величин from → to (поиск в ширину). → [[величина, выражение-звено], …] или null */
    public function quantityChain(array $g, string $from, string $to, int $max = 8): ?array
    {
        $prev = [$from => null]; $q = [$from];
        while ($q !== []) {
            $x = array_shift($q);
            if ($x === $to) break;
            foreach ($g['edges'][$x] ?? [] as $y => $e) if (!array_key_exists($y, $prev)) { $prev[$y] = [$x, $e]; $q[] = $y; }
        }
        if (!array_key_exists($to, $prev)) return null;
        $chain = []; $x = $to;
        while ($prev[$x] !== null) { $chain[] = [$x, $prev[$x][1]]; $x = $prev[$x][0]; }
        $chain[] = [$from, null];
        $chain = array_reverse($chain);
        return count($chain) - 1 <= $max ? $chain : null;
    }

    /** Загрузить образ в собственную картину мира (П-60): только своя память, без срока. */
    public function remember(string $subj, string $rel, string $obj, float $conf, string $origin): void
    {
        $this->own->prepare('INSERT OR IGNORE INTO rh_own (subj, rel, obj, confidence, origin, at) VALUES (?,?,?,?,?,?)')->execute([$subj, $rel, $obj, $conf, $origin, gmdate('c')]);
    }

    public function cfg(string $k): float { return (float)$this->cfg[$k]; }

    /** Запись в журнал (только INSERT): повтор той же связи — категория duplicate, уверенность не растёт (П-56). */
    public function journal(int $sid, string $subj, string $rel, array $h, string $note = ''): void
    {
        $st = $this->own->prepare('SELECT COUNT(*) FROM rh_journal WHERE subj = ? AND rel = ? AND obj = ?');
        $st->execute([$subj, $rel, $h['value']]);
        $cat = (int)$st->fetchColumn() > 0 && $h['category'] === 'accepted' ? 'duplicate' : $h['category'];
        $this->own->prepare('INSERT INTO rh_journal (at, task, subj, rel, obj, origin, confidence, evidence, checks, state, category, note) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([gmdate('c'), $this->s[$sid]['task'] ?? '', $subj, $rel, $h['value'], $h['gen'] ?? '', $h['score'], json_encode($h['evidence'] ?? [], JSON_UNESCAPED_UNICODE),
                json_encode($h['checks'] ?? []), $h['state'], $cat, $note]);
    }

    /** Сводка журнала по категориям. */
    public function journalSummary(): array
    {
        return array_column($this->own->query('SELECT category, COUNT(*) n FROM rh_journal GROUP BY category ORDER BY n DESC')->fetchAll(), 'n', 'category');
    }
}
