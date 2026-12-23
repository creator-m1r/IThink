<?php
declare(strict_types=1);

/**
 * Шаг исправления (Rita/docs/51-ENTITY-MODEL.md, этапы 8–9, D-273r) — аналог градиентного спуска на правилах
 * перекрёстных связей: Рита сама ищет правку правила, которая уменьшает ошибку на вердиктах проверяющих.
 *   мера ошибки — по парам понятий (идентификаторы групп при правке меняются, пары — нет): из вердиктов — пара «оба на
 *     месте» (должна оказаться вместе) и пара с отвергнутым членом (не должна); fp — неверная пара собрана, fn — верная
 *     потеряна; пары делятся на учебные и отложенные по хешу (holdout_mod);
 *   варианты правки правила: уровень роли ±1, без роли, плюс роль, слоёв ±1;
 *   правка выбирается по учебной части, принимается, только если ошибка на отложенной уменьшилась и ни одна верная
 *     отложенная пара не потеряна; иначе — no_gain;
 *   правка правила — правка рассуждения: Рита её предлагает (proposed), применяет руководитель (applied, RitaCross::rules).
 */
final class RitaLearnStep
{
    private const TOGETHER = ['family', 'derived', 'analogy'];
    private array $method;

    public function __construct(private RitaMemory $mem, private RitaCross $cross)
    {
        $this->method = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'learn.step' AND version = 1"), 'dir', 'key_name');
    }

    /** Размеченные пары из вердиктов текущих групп (своё не подтверждает себя — как в RitaCross). → {pos: {ключ: true}, neg: {…}} */
    public function labels(): array
    {
        $base = $this->cross->build(null, false);
        $lane = fn(string $s) => RitaEvidence::laneOf($s);
        $frameLane = [];
        foreach ($this->mem->rows('SELECT DISTINCT concept, source FROM rita_cross_frame') as $f) $frameLane[(string)$f['concept']][$lane((string)$f['source'])] = true;
        $verdict = [];
        foreach ($this->mem->rows('SELECT grp, concept, verdict, source FROM rita_cross_verdict') as $v)
            if (!isset($frameLane[(string)$v['concept']][$lane((string)$v['source'])])) $verdict[$v['grp']][$v['concept']][] = (string)$v['verdict'];
        $byGroup = [];
        foreach ($base['list'] as $m) $byGroup[$m['grp']][] = $m['concept'];
        $pos = []; $neg = [];
        foreach ($byGroup as $g => $cs) {
            if (!in_array($base['kinds'][$g] ?? '', self::TOGETHER, true) || !isset($verdict[$g])) continue;
            $ok = fn($c) => isset($verdict[$g][$c]) && !in_array('wrong', $verdict[$g][$c], true);
            $bad = fn($c) => isset($verdict[$g][$c]) && in_array('wrong', $verdict[$g][$c], true);
            foreach ($cs as $i => $a) foreach (array_slice($cs, $i + 1) as $b) {
                $k = self::pair($a, $b);
                if ($bad($a) || $bad($b)) $neg[$k] = true;
                elseif ($ok($a) && $ok($b)) $pos[$k] = true;
            }
        }
        return ['pos' => $pos, 'neg' => array_diff_key($neg, $pos)];
    }

    /** Ошибка набора правил на парах: {train: {fp, fn}, holdout: {fp, fn}}. */
    public function loss(array $rules, array $labels): array
    {
        $r = $this->cross->build($rules, false);
        $together = [];
        $byGroup = [];
        foreach ($r['list'] as $m) if (in_array($r['kinds'][$m['grp']] ?? '', self::TOGETHER, true)) $byGroup[$m['grp']][] = $m['concept'];
        foreach ($byGroup as $cs) foreach ($cs as $i => $a) foreach (array_slice($cs, $i + 1) as $b) $together[self::pair($a, $b)] = true;
        $out = ['train' => ['fp' => 0, 'fn' => 0], 'holdout' => ['fp' => 0, 'fn' => 0]];
        foreach ($labels['pos'] as $k => $_) if (!isset($together[$k])) $out[$this->part($k)]['fn']++;
        foreach ($labels['neg'] as $k => $_) if (isset($together[$k])) $out[$this->part($k)]['fp']++;
        return $out;
    }

    /** Варианты правки: [{target, patch, rules}]. */
    public function candidates(array $rules): array
    {
        $roles = $this->mem->rows('SELECT id, tree FROM rita_cross_role ORDER BY n');
        $tree = array_column($roles, 'tree', 'id');
        $out = [];
        foreach ($rules as $i => $rule) {
            $spec = array_values(array_filter(array_map(fn($x) => explode(':', trim($x)), explode(',', (string)$rule['roles'])), fn($x) => $x[0] !== ''));
            if ($spec === []) continue;
            $variants = [];
            foreach ($spec as $j => [$role, $lvl]) {
                [$lo, $hi] = (int)($tree[$role] ?? 0) ? [0, 1] : [1, 2];
                foreach ([(int)$lvl - 1, (int)$lvl + 1] as $nl) if ($nl >= $lo && $nl <= $hi) { $s2 = $spec; $s2[$j] = [$role, (string)$nl]; $variants[] = ['roles' => $s2]; }
                if (count($spec) > 1) { $s2 = $spec; array_splice($s2, $j, 1); $variants[] = ['roles' => $s2]; }
            }
            $have = array_column($spec, 0);
            foreach ($roles as $ro) if (!in_array($ro['id'], $have, true)) $variants[] = ['roles' => [...$spec, [(string)$ro['id'], (int)$ro['tree'] ? '1' : '2']]];
            foreach ([(int)$rule['min_layers'] - 1, (int)$rule['min_layers'] + 1] as $ml) if ($ml >= 1 && $ml <= 3) $variants[] = ['min_layers' => $ml];
            foreach ($variants as $v) {
                $patch = isset($v['roles']) ? ['roles' => implode(',', array_map(fn($x) => $x[0] . ':' . $x[1], $v['roles']))] : $v;
                $rs = $rules; $rs[$i] = array_merge($rule, $patch);
                $out[] = ['target' => (string)$rule['id'], 'patch' => $patch, 'rules' => $rs];
            }
        }
        return array_slice($out, 0, (int)($this->method['max_patches'] ?? 200));
    }

    /** Один шаг: лучший вариант по учебной части, решение по отложенной; запись в журнал. → строка шага или null (нечего исправлять) */
    public function step(): ?array
    {
        $labels = $this->labels();
        if ($labels['pos'] === [] && $labels['neg'] === []) return null;
        $rules = $this->cross->rules();
        $before = $this->loss($rules, $labels);
        $sum = fn(array $x) => $x['fp'] + $x['fn'];
        if ($sum($before['train']) + $sum($before['holdout']) === 0) return null;
        $best = null;
        foreach ($this->candidates($rules) as $c) {
            $l = $this->loss($c['rules'], $labels);
            if ($sum($l['train']) < $sum($before['train']) && ($best === null || $sum($l['train']) < $sum($best['loss']['train']))) $best = $c + ['loss' => $l];
        }
        if ($best === null) return $this->log('cross.rule', '', [], $before, $before, 'no_gain', 'ни одна правка не уменьшает ошибку на учебной части');
        $after = $best['loss'];
        $ok = $sum($after['holdout']) < $sum($before['holdout']) && $after['holdout']['fn'] <= $before['holdout']['fn'];
        return $this->log('cross.rule', $best['target'], $best['patch'], $before, $after, $ok ? 'proposed' : 'no_gain',
            $ok ? 'ошибка на отложенной части уменьшилась, верные пары не потеряны — правка предложена руководителю'
                : 'на учебной части лучше, на отложенной — нет: правка не обобщается');
    }

    /**
     * Шаг обучения весов осей вектора (этап 11): у каждой оси вес ×2 и ×0,5; мера — восстановление скрытых ролей
     * (RitaMask, hit@3, при равенстве hit@1) на учебных строках; правка принимается, только если мера выросла на
     * отложенных. Веса — данные методики: Рита предлагает (proposed), руководитель вписывает в rita_vector_axis.
     */
    public function stepWeights(RitaMask $mask, RitaVector $vector, int $limit = 300): array
    {
        $score = fn(array $r) => $r['hit3'] * 1000 + $r['hit1'];
        $base = $vector->weights();
        $vector->setWeights($base);
        $bTrain = $mask->run($limit, false, 'train', false); $bHold = $mask->run($limit, false, 'holdout', false);
        $best = null;
        foreach ($base as $axis => $w) foreach ([2.0, 0.5] as $f) {
            $vector->setWeights([$axis => $w * $f]);
            $r = $mask->run($limit, false, 'train', false);
            if ($score($r) > $score($bTrain) && ($best === null || $score($r) > $score($best['train']))) $best = ['axis' => $axis, 'weight' => round($w * $f, 4), 'train' => $r];
            $vector->setWeights([$axis => $w]);
        }
        $before = ['train' => ['hit1' => $bTrain['hit1'], 'hit3' => $bTrain['hit3']], 'holdout' => ['hit1' => $bHold['hit1'], 'hit3' => $bHold['hit3']]];
        if ($best === null) return $this->log('vector.weight', '', [], $before, $before, 'no_gain', 'ни один вес оси не улучшает восстановление скрытых ролей на учебных строках');
        $vector->setWeights([$best['axis'] => $best['weight']]);
        $hold = $mask->run($limit, false, 'holdout', false);
        $vector->setWeights($base);
        $after = ['train' => ['hit1' => $best['train']['hit1'], 'hit3' => $best['train']['hit3']], 'holdout' => ['hit1' => $hold['hit1'], 'hit3' => $hold['hit3']]];
        $ok = $score($hold) > $score($bHold);
        return $this->log('vector.weight', $best['axis'], ['weight' => $best['weight']], $before, $after, $ok ? 'proposed' : 'no_gain',
            $ok ? 'восстановление скрытых ролей выросло и на отложенных строках — вес предложен руководителю' : 'на учебных строках лучше, на отложенных — нет: вес не обобщается');
    }

    /** Применить предложенную правку (решение руководителя). */
    public function apply(int $id): bool
    {
        return $this->mem->exec("UPDATE rita_learn_step SET status = 'applied' WHERE id = ? AND status = 'proposed' AND area = 'cross.rule'", [$id]) > 0;
    }

    private function log(string $area, string $target, array $patch, array $before, array $after, string $status, string $why): array
    {
        $this->mem->exec('INSERT INTO rita_learn_step (at, area, target, patch, before, after, status, why) VALUES (?,?,?,?,?,?,?,?)',
            [gmdate('Y-m-d H:i:s'), $area, $target, json_encode($patch, JSON_UNESCAPED_UNICODE), json_encode($before), json_encode($after), $status, $why]);
        return ['id' => (int)$this->mem->value('SELECT MAX(id) FROM rita_learn_step'), 'target' => $target, 'patch' => $patch, 'before' => $before, 'after' => $after, 'status' => $status, 'why' => $why];
    }

    private function part(string $pairKey): string { return crc32($pairKey) % max(2, (int)($this->method['holdout_mod'] ?? 3)) === 0 ? 'holdout' : 'train'; }

    private static function pair(string $a, string $b): string { return strcmp($a, $b) < 0 ? "{$a}|{$b}" : "{$b}|{$a}"; }
}
