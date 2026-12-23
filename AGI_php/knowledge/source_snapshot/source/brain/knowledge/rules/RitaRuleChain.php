<?php
declare(strict_types=1);

/**
 * Цепочка «опыт → веса → алгоритм из блоков → правила → сверка с правилами людей» (Rita/docs/54-WEIGHTS-TO-RULES.md, D-280r).
 * Задача — восстановление скрытой связи (s, rel, ?) пятью гипотезами RitaPredict. Порядок и пороги — данные chain.method,
 * блоки — rita_chain_block, правила людей — rita_rule_human.
 *   1. Опыт: догадки каждой гипотезы на учебных и отложенных задачах считаются один раз (дальше всё — в памяти).
 *   2. Веса (ландшафт): покоординатный поиск ×шаг / ÷шаг от текущих весов; каждая точка сохраняется (rita_weight_point);
 *      важность гипотезы — падение меры без неё. Аналог: обучение полезности продукций ACT-R.
 *   3. Алгоритм: список ветвей «если блок дал ответ — он, иначе следующая» из блоков first(h, t), agree(h1, h2), sum, ask;
 *      собирается жадно по учебной мере, без весов; потеря против весов меряется на отложенных; соседи хранятся.
 *   4. Правила: ветви алгоритма и правила путей, на которые он опирается, записываются в единой форме (rel ⇐ тело), с
 *      достоверностью, опорой и происхождением. Аналог: chunking в Soar — решение превращается в правило.
 *   5. Сверка: свои правила против правил людей по единой записи: совпало, уточняет, противоречит, новое, не найдено.
 */
final class RitaRuleChain
{
    public const HYPS = RitaPredict::HYPS;
    private array $m = [];          // chain.method
    private array $G = [];          // part → rel → [[task, h → [value → p]]]
    private string $run;

    public function __construct(private RitaMemory $mem, private RitaPredict $predict)
    {
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'chain.method' AND version = 1") as $r) $this->m[(string)$r['key_name']] = (string)$r['dir'];
        $this->run = 'run:' . date('Ymd-His');
    }

    /** Правило цепочки на этот прогон (не меняя данных): limit, step… */
    public function set(string $k, string $v): void { $this->m[$k] = $v; }

    private function num(string $k, float $d): float { return isset($this->m[$k]) ? (float)$this->m[$k] : $d; }

    /** 1. Опыт: догадки гипотез на задачах (верхние 10 каждой). */
    public function collect(array $rels): void
    {
        $limit = (int)$this->num('limit', 300);
        foreach (['train', 'valid', 'holdout'] as $part) foreach ($rels as $rel) {
            $this->G[$part][$rel] = [];
            foreach ($this->predict->tasks([$rel], $limit, $part) as $t) {
                $g = [];
                foreach (self::HYPS as $h) {
                    $v = array_map(fn($x) => $x[0], $this->predict->hyp($h, (string)$t['subj'], $rel));
                    arsort($v);
                    $g[$h] = array_slice($v, 0, 10, true);
                }
                $this->G[$part][$rel][] = [$t, $g];
            }
        }
    }

    /** Сумма гипотез с весами → значения по убыванию. */
    private static function sumRank(array $g, array $w): array
    {
        $s = [];
        foreach ($g as $h => $vals) foreach ($vals as $v => $p) $s[$v] = ($s[$v] ?? 0) + ($w[$h] ?? 0) * $p;
        arsort($s);
        return array_keys(array_filter($s, fn($x) => $x > 0));
    }

    /** Исполнение блока на догадках одной задачи → значения по убыванию (пусто — блок не сработал). */
    public static function runBlock(array $b, array $g, array $w): array
    {
        switch ($b[0]) {
            case 'first':
                return array_keys(array_filter($g[$b[1]] ?? [], fn($p) => $p >= (float)$b[2]));
            case 'agree':
                $a = array_slice($g[$b[1]] ?? [], 0, 3, true); $c = array_slice($g[$b[2]] ?? [], 0, 3, true);
                $both = array_intersect_key($a, $c);
                foreach ($both as $v => $_) $both[$v] = $a[$v] + $c[$v];
                arsort($both);
                return array_keys($both);
            case 'sum':
                return self::sumRank($g, $w);
            default:
                return [];
        }
    }

    /** Список ветвей → ответ: первая сработавшая ветвь, недостающие до трёх — из следующих. */
    public static function runList(array $branches, array $g, array $w): array
    {
        $out = [];
        foreach ($branches as $b) {
            foreach (self::runBlock($b, $g, $w) as $v) if (!in_array((string)$v, $out, true)) $out[] = (string)$v;
            if (count($out) >= 3) break;
        }
        return array_slice($out, 0, 3);
    }

    /** hit@3 функции ответа на задачах части. */
    private function hit(string $part, string $rel, callable $answer): float
    {
        $tasks = $this->G[$part][$rel] ?? [];
        if ($tasks === []) return 0.0;
        $h = 0;
        foreach ($tasks as [$t, $g]) if (in_array((string)$t['obj'], $answer($g), true)) $h++;
        return round($h / count($tasks), 4);
    }

    private function weightsFor(string $rel): array
    {
        $all = $this->predict->weights(); $w = [];
        foreach (self::HYPS as $h) $w[$h] = (float)($all["{$rel}:{$h}"] ?? $all[$h] ?? 1.0);
        return $w;
    }

    /** 2. Ландшафт весов для rel. → {weights, train, holdout, importance} */
    public function landscape(string $rel): array
    {
        $step = $this->num('step', 2); $gain = $this->num('min_gain', 0.005);
        $w = $this->weightsFor($rel);
        $score = fn(array $w, string $part) => $this->hit($part, $rel, fn($g) => array_slice(self::sumRank($g, $w), 0, 3));
        $cur = $score($w, 'train'); $curV = $score($w, 'valid');
        $parent = $this->point($rel, $w, $cur, $score($w, 'holdout'), null, 1);
        for ($r = 0; $r < (int)$this->num('rounds', 3); $r++) {
            $moved = false;
            foreach (self::HYPS as $h) foreach ([$step, 1 / $step, 0.0] as $k) {
                $try = $w; $try[$h] = $k === 0.0 ? 0.0 : max(0.0, $w[$h] > 0 ? $w[$h] * $k : $k);
                if ($try[$h] === $w[$h]) continue;
                $tr = $score($try, 'train');
                // Шаг принимается при росте на учебной и не хуже на проверочной (L-48): подгонка под учебную не проходит.
                $va = ($this->G['valid'][$rel] ?? []) === [] ? $curV : $score($try, 'valid');
                $ok = $tr >= $cur + $gain && $va >= $curV;
                $id = $this->point($rel, $try, $tr, $score($try, 'holdout'), $parent, $ok ? 1 : 0);
                if ($ok) { $w = $try; $cur = $tr; $curV = $va; $parent = $id; $moved = true; }
            }
            if (!$moved) break;
        }
        $imp = [];
        foreach (self::HYPS as $h) { $z = $w; $z[$h] = 0.0; $imp[$h] = round($cur - $score($z, 'train'), 4); }
        arsort($imp);
        return ['weights' => $w, 'train' => $cur, 'holdout' => $score($w, 'holdout'), 'importance' => $imp];
    }

    private function point(string $rel, array $w, float $tr, float $ho, ?int $parent, int $acc): int
    {
        $this->mem->exec('INSERT INTO rita_weight_point (run, rel, weights, train, holdout, parent, accepted) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$this->run, $rel, json_encode($w), $tr, $ho, $parent, $acc]);
        return (int)$this->mem->value('SELECT MAX(id) FROM rita_weight_point');
    }

    /** 3. Алгоритм из блоков для rel по весам ландшафта. → [best, neighbors] */
    public function algorithm(string $rel, array $land): array
    {
        $w = $land['weights'];
        $live = array_keys(array_filter($w, fn($x) => $x > 0));
        $cands = [];
        foreach ($live as $h) foreach (explode(',', $this->m['thresholds'] ?? '0.05,0.2,0.4,0.6') as $t) $cands[] = ['first', $h, (float)$t];
        foreach ($live as $i => $a) foreach (array_slice($live, $i + 1) as $b) $cands[] = ['agree', $a, $b];
        $tr = fn(array $list) => $this->hit('train', $rel, fn($g) => self::runList($list, $g, $w));
        // Жадная сборка: на каждом шаге — ветвь, больше всего поднимающая учебную меру; первый шаг даёт соседей.
        $grow = function (array $start) use ($cands, $tr): array {
            $list = $start; $best = $tr($list);
            while (count($list) < (int)$this->num('max_branches', 5)) {
                $pick = null; $pv = $best;
                foreach ($cands as $c) { if (in_array($c, $list, true)) continue; $v = $tr([...$list, $c]); if ($v > $pv + 1e-9) { $pv = $v; $pick = $c; } }
                if ($pick === null) break;
                $list[] = $pick; $best = $pv;
            }
            return $list;
        };
        $firsts = [];
        foreach ($cands as $c) $firsts[] = [$c, $tr([$c])];
        usort($firsts, fn($a, $b) => $b[1] <=> $a[1]);
        $versions = [];
        foreach (array_slice($firsts, 0, 1 + (int)$this->num('neighbors', 3)) as [$c]) $versions[] = $grow([$c]);
        $out = [];
        foreach ($versions as $list) {
            $pure = [...$list, ['ask']];
            $out[] = ['branches' => $pure, 'train' => $tr($pure), 'holdout' => $this->hit('holdout', $rel, fn($g) => self::runList($pure, $g, $w))];
        }
        // Лучший алгоритм — по проверочной части (при равенстве — по учебной); отложенная — только для отчёта.
        foreach ($out as &$o) $o['valid'] = $this->hit('valid', $rel, fn($g) => self::runList($o['branches'], $g, $w));
        unset($o);
        usort($out, fn($a, $b) => [$b['valid'], $b['train']] <=> [$a['valid'], $a['train']]);
        $loss = $land['holdout'] - $out[0]['holdout'];
        if ($loss > $this->num('max_loss', 0.02)) {
            // Чистый алгоритм теряет слишком много — принятый: ветви + запасная сумма весов; чистый остаётся соседом.
            $hy = [...array_slice($out[0]['branches'], 0, -1), ['sum'], ['ask']];
            array_unshift($out, ['branches' => $hy, 'train' => $tr($hy), 'holdout' => $this->hit('holdout', $rel, fn($g) => self::runList($hy, $g, $w))]);
        }
        foreach ($out as $i => $a) $this->mem->exec('REPLACE INTO rita_chain_algo (run, rel, version, branches, train, holdout, weights_holdout, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$this->run, $rel, $i + 1, json_encode($a['branches'], JSON_UNESCAPED_UNICODE), $a['train'], $a['holdout'], $land['holdout'], $i === 0 ? 'accepted' : 'neighbor']);
        return ['best' => $out[0], 'neighbors' => array_slice($out, 1), 'loss' => round($land['holdout'] - $out[0]['holdout'], 4), 'pure_loss' => round($loss, 4)];
    }

    public static function ruleKey(string $rel, string $b, string $dir, int $len): string { return "{$rel}<={$b}.{$dir}" . ($len === 2 ? "+{$rel}" : ''); }

    /** 4. Правила из принятого алгоритма rel: правила путей и ветви гипотез (точность ветви — на учебных). */
    public function rules(string $rel, array $algo): array
    {
        $found = [];
        $branches = $algo['best']['branches'];
        $uses = array_unique(array_merge(...array_map(fn($b) => in_array($b[0], ['first'], true) ? [$b[1]] : ($b[0] === 'agree' ? [$b[1], $b[2]] : ($b[0] === 'sum' ? self::HYPS : [])), $branches)));
        if (in_array('rules', $uses, true) || in_array('genus', $uses, true))
            foreach (array_slice($this->predict->rules($rel), 0, (int)$this->num('rule_top', 8)) as $r) {
                if ($r['support'] < (int)$this->num('rule_min_support', 3)) continue;
                $k = self::ruleKey($rel, $r['body'], $r['dir'], $r['len']);
                $found[$k] = ['text' => $k, 'conf' => $r['conf'], 'support' => $r['support'], 'origin' => "алгоритм {$rel}: ветвь гипотезы rules (правило пути)"];
            }
        foreach ($branches as $i => $b) {
            if (!in_array($b[0], ['first', 'agree'], true)) continue;
            [$fired, $ok] = [0, 0];
            foreach ($this->G['train'][$rel] ?? [] as [$t, $g]) { $v = array_slice(self::runBlock($b, $g, []), 0, 3); if ($v === []) continue; $fired++; if (in_array((string)$t['obj'], $v, true)) $ok++; }
            if ($ok < (int)$this->num('rule_min_support', 3)) continue;
            $k = $b[0] === 'first' ? "{$rel}<=hyp.{$b[1]}@{$b[2]}" : "{$rel}<=agree.{$b[1]}+{$b[2]}";
            $found[$k] = ['text' => $b[0] === 'first' ? "{$rel}: догадка гипотезы {$b[1]} с уверенностью ≥ {$b[2]} — в первых трёх" : "{$rel}: значение, которое дают и {$b[1]}, и {$b[2]}", 'conf' => round($ok / max(1, $fired), 4), 'support' => $ok, 'origin' => "алгоритм {$rel}: ветвь " . ($i + 1)];
        }
        foreach ($found as $k => $f) $this->mem->exec('REPLACE INTO rita_rule_found (run, rule_key, text_ru, conf, support, origin) VALUES (?, ?, ?, ?, ?, ?)', [$this->run, $k, $f['text'], $f['conf'], $f['support'], $f['origin']]);
        return $found;
    }

    /** 5. Сверка своих правил с правилами людей. → [rule_key => [outcome, human, note]] */
    public function match(array $found, array $rels): array
    {
        $min = ['definitional' => 0.95, 'typical' => 0.5, 'limited' => 0.2];
        $below = $this->num('contradict_below', 0.05);
        $out = [];
        foreach ($this->mem->rows('SELECT * FROM rita_rule_human ORDER BY id') as $h) {
            $k = (string)$h['rule_key'];
            if (!preg_match('/^([a-z_]+)<=([a-z_]+)\.(fwd|inv)(\+\1)?$/', $k, $m) || !in_array($m[1], $rels, true)) continue;
            // Правило людей меряется на данных Риты всегда: сколько раз применимо (made) и сколько раз подтвердилось.
            $meas = $this->predict->measureRule($m[1], $m[2], $m[3], isset($m[4]) && $m[4] !== '' ? 2 : 1);
            $conf = (float)$meas['conf']; $sup = (int)$meas['support']; $made = (int)$meas['made'];
            $need = $min[$h['strength']] ?? 0.5;
            if ($made < (int)$this->num('rule_min_support', 3)) $o = ['не найдено', "правило применимо лишь {$made} раз — данных мало, проверить нельзя: нужны связи (задание Luna)"];
            elseif ($conf >= $need) $o = ['совпало', "достоверность {$conf} ≥ {$need} ({$h['strength']}) на {$sup} случаях: Рита переоткрыла правило людей"];
            elseif ($conf >= $below) $o = ['уточняет', "достоверность {$conf} < {$need}: правило верно с исключениями (" . round(100 * (1 - $conf)) . " % случаев не следуют) — исключения — слой или ошибки данных"];
            else $o = ['противоречит', "применимо {$made} раз, подтвердилось {$sup} (достоверность {$conf}): данные Риты не подтверждают правило людей — в базу сомнений"];
            $out[$k] = [$o[0], (string)$h['id'], $o[1]];
        }
        foreach ($found as $k => $f) if (!isset($out[$k])) $out[$k] = ['новое', null, "у людей такого правила в базе нет: достоверность {$f['conf']}, опора {$f['support']} — малое доверие, искать в литературе"];
        foreach ($out as $k => [$o, $h, $n]) $this->mem->exec('REPLACE INTO rita_rule_match (run, rule_key, human_id, outcome, note_ru) VALUES (?, ?, ?, ?, ?)', [$this->run, $k, $h, $o, $n]);
        return $out;
    }

    /**
     * Интуиция и обоснование (D-283r; двойной процесс Канемана, предсказательное кодирование): интуиция — первая догадка
     * внимания (attend, система 1), обоснование — первая догадка правил путей (rules, система 2). На отложенных задачах:
     * как часто права интуиция, когда они согласны и когда расходятся (метапознание: когда интуиции верить); расхождения —
     * ошибки предсказания, материал обучения. → {agree: [n, right], disagree: [n, intuition_right, reason_right], none}
     */
    public function intuition(string $rel): array
    {
        $out = ['agree' => [0, 0], 'disagree' => [0, 0, 0], 'only_intuition' => [0, 0]];
        foreach ($this->G['holdout'][$rel] ?? [] as [$t, $g]) {
            $i = array_key_first($g['attend'] ?? []); $r = array_key_first($g['rules'] ?? []); $gold = (string)$t['obj'];
            if ($i === null) continue;
            if ($r === null) { $out['only_intuition'][0]++; if ((string)$i === $gold) $out['only_intuition'][1]++; continue; }
            if ((string)$i === (string)$r) { $out['agree'][0]++; if ((string)$i === $gold) $out['agree'][1]++; }
            else { $out['disagree'][0]++; if ((string)$i === $gold) $out['disagree'][1]++; if ((string)$r === $gold) $out['disagree'][2]++; }
        }
        return $out;
    }

    /** Настройка человека из rita_mode (режим весов, отклонение…); на прогон можно подставить через set(). */
    public function mode(string $k, string $d): string
    {
        if (isset($this->m["mode:{$k}"])) return $this->m["mode:{$k}"];
        try { return (string)($this->mem->value('SELECT setting FROM rita_mode WHERE k = ?', ["weights.{$k}"]) ?? $d); } catch (Throwable) { return $d; }
    }

    /**
     * Исследование (режим research, D-284r): веса отклоняются от принятых в допустимом диапазоне — по одному и парами,
     * в стороны (1 − d) и (1 + d), выключенная гипотеза включается на d; остаются варианты, которые на учебной части
     * хуже лучшего не больше чем на допуск; для каждого — свой алгоритм из блоков. Строгий режим — пусто.
     * → [[weights, train, holdout, branches]]
     */
    public function explore(string $rel, array $land): array
    {
        if ($this->mode('mode', 'strict') !== 'research') return [];
        $d = (float)$this->mode('deviation', '0.3'); $tol = (float)$this->mode('tolerance', '0.03'); $n = (int)$this->mode('variants', '5');
        $w0 = $land['weights'];
        $moves = [];
        foreach (self::HYPS as $h) foreach ([1 - $d, 1 + $d] as $k) { $w = $w0; $w[$h] = $w0[$h] > 0 ? round($w0[$h] * $k, 4) : ($k > 1 ? $d : 0.0); if ($w !== $w0) $moves[] = $w; }
        foreach (self::HYPS as $i => $a) foreach (array_slice(self::HYPS, $i + 1) as $b) foreach ([[1 - $d, 1 + $d], [1 + $d, 1 - $d]] as [$ka, $kb]) {
            $w = $w0; $w[$a] = round($w0[$a] * $ka, 4); $w[$b] = round($w0[$b] * $kb, 4); if ($w !== $w0) $moves[] = $w;
        }
        $score = fn(array $w, string $part) => $this->hit($part, $rel, fn($g) => array_slice(self::sumRank($g, $w), 0, 3));
        $out = [];
        foreach ($moves as $w) {
            $tr = $score($w, 'train');
            if ($tr < $land['train'] - $tol) continue;
            $out[] = ['weights' => $w, 'train' => $tr, 'holdout' => $score($w, 'holdout')];
        }
        usort($out, fn($a, $b) => $b['train'] <=> $a['train']);
        $out = array_slice($out, 0, $n);
        foreach ($out as &$v) { $v['branches'] = $this->algorithm($rel, ['weights' => $v['weights'], 'holdout' => $v['holdout']])['best']['branches']; }
        unset($v);
        return $out;
    }

    /** Вся цепочка. → отчёт */
    public function run(array $rels): array
    {
        $this->collect($rels);
        $rep = ['run' => $this->run, 'rels' => [], 'rules' => [], 'match' => []];
        $found = [];
        foreach ($rels as $rel) {
            $land = $this->landscape($rel);
            $algo = $this->algorithm($rel, $land);
            $found += $this->rules($rel, $algo);
            $rep['rels'][$rel] = ['weights' => $land['weights'], 'importance' => $land['importance'], 'weights_train' => $land['train'], 'weights_holdout' => $land['holdout'],
                'intuition' => in_array('attend', self::HYPS, true) ? $this->intuition($rel) : null,
                'variants' => $this->explore($rel, $land),
                'algorithm' => $algo['best']['branches'], 'algo_holdout' => $algo['best']['holdout'], 'loss' => $algo['loss'], 'pure_loss' => $algo['pure_loss'], 'neighbors' => count($algo['neighbors'])];
        }
        $rep['rules'] = $found;
        $rep['match'] = $this->match($found, $rels);
        return $rep;
    }

    public function runId(): string { return $this->run; }
}
