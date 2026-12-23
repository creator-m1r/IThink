<?php
declare(strict_types=1);

/**
 * Абдукция — поиск наилучшего объяснения (Rita/docs/82-CONSCIOUS-V2.md, D-427m;
 * Rita/ai-engineer/24-MIND-UPGRADE-ARCHITECTURE.md, раздел 3).
 *
 * Наблюдается неожиданный факт (событие, поломка, следствие). Обратный обход причинных связей и переходов процессов
 * даёт гипотезы-причины; у каждой считаются длина пути, число независимых путей и собственная опора. Для конкурирующих
 * гипотез ищется различающий признаки — следствие, которое ожидается только у одной, — чтобы не гадать, а проверить.
 *
 * explain() — наилучшее объяснение нескольких наблюдений сразу: одна корневая причина, объясняющая все симптомы, бьёт
 * пару редких причин (штраф Оккама); различающая проверка выбирается по приросту информации ΔI (D-470r).
 *
 * Класс только читает причинную сеть; он не подтверждает причины сам и не пишет в картину мира.
 */
final class RitaAbduction
{
    public const MAX_DEPTH = 4;
    public const MAX_HYPOTHESES = 12;

    private ?array $params = null;
    private array $subj = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Гипотезы-причины наблюдаемого. → list<{cause, name, depth, paths, support, score}>
     * Пути: переход процесса (trigger next) и причинная связь событий (rita_causal).
     */
    public function causes(string $effect, int $depth = 3): array
    {
        $depth = max(1, min(self::MAX_DEPTH, $depth));
        $found = [];
        $front = [$effect => 0];
        $seen = [$effect => true];
        for ($d = 1; $d <= $depth; $d++) {
            $next = [];
            foreach (array_keys($front) as $node) {
                foreach ($this->parents((string)$node) as $p) {
                    $found[$p]['depth'] = min($found[$p]['depth'] ?? $d, $d);
                    $found[$p]['paths'] = ($found[$p]['paths'] ?? 0) + 1;
                    if (!isset($seen[$p])) { $seen[$p] = true; $next[$p] = $d; }
                }
            }
            if ($next === []) break;
            $front = $next;
        }
        $out = [];
        foreach ($found as $cause => $f) {
            $c = (string)$cause;
            $isEvent = str_starts_with($c, 'ev:');
            $isProc = str_starts_with($c, 'proc:');
            $name = $isEvent ? (string)($this->mem->value('SELECT id FROM rita_event WHERE id = ?', [$c]) ?? $c)
                : ($isProc ? (string)($this->mem->value('SELECT name_ru FROM rita_process WHERE id = ?', [$c]) ?? $c) : $c);
            $out[] = ['cause' => $c, 'name' => $name, 'depth' => (int)$f['depth'], 'paths' => (int)$f['paths'],
                'score' => round(((int)$f['paths']) / max(1, (int)$f['depth']), 4)];
        }
        usort($out, static fn(array $a, array $b) => $b['score'] <=> $a['score'] ?: $a['depth'] <=> $b['depth'] ?: strcmp($a['cause'], $b['cause']));
        return array_slice($out, 0, self::MAX_HYPOTHESES);
    }

    /** Прямые и близкие родители узла причинной сети. */
    private function parents(string $node): array
    {
        $out = [];
        if (str_starts_with($node, 'ev:')) {
            foreach ($this->mem->rows('SELECT cause FROM rita_causal WHERE effect = ? ORDER BY cause', [$node]) as $r) $out[] = (string)$r['cause'];
        }
        if (str_starts_with($node, 'proc:')) {
            foreach ($this->mem->rows("SELECT process FROM rita_process_trigger WHERE next = ? ORDER BY process", [$node]) as $r) $out[] = (string)$r['process'];
            foreach ($this->mem->rows("SELECT process FROM rita_process_link WHERE rel = 'causes' AND target = ? ORDER BY process", [$node]) as $r) $out[] = (string)$r['process'];
        }
        // Мост «событие ↔ процесс»: у процесса может быть событие-результат и наоборот.
        if (str_starts_with($node, 'ev:')) {
            foreach ($this->mem->rows("SELECT process FROM rita_process_link WHERE rel = 'event' AND target = ? ORDER BY process", [$node]) as $r) $out[] = (string)$r['process'];
        }
        return array_values(array_unique($out));
    }

    /** Следствия причины (вперёд) — то, что можно проверить наблюдением. */
    public function consequences(string $cause, int $depth = 2): array
    {
        $depth = max(1, min(self::MAX_DEPTH, $depth));
        $out = []; $front = [$cause]; $seen = [$cause => true];
        for ($d = 1; $d <= $depth; $d++) {
            $next = [];
            foreach ($front as $node) {
                $kids = [];
                if (str_starts_with((string)$node, 'ev:')) foreach ($this->mem->rows('SELECT effect FROM rita_causal WHERE cause = ? ORDER BY effect', [$node]) as $r) $kids[] = (string)$r['effect'];
                if (str_starts_with((string)$node, 'proc:')) {
                    foreach ($this->mem->rows("SELECT next FROM rita_process_trigger WHERE process = ? AND next <> '' ORDER BY next", [$node]) as $r) $kids[] = (string)$r['next'];
                    foreach ($this->mem->rows("SELECT target FROM rita_process_link WHERE rel = 'causes' AND process = ? ORDER BY target", [$node]) as $r) $kids[] = (string)$r['target'];
                }
                foreach (array_unique($kids) as $k) if (!isset($seen[$k])) { $seen[$k] = true; $out[$k] = $d; $next[] = $k; }
            }
            if ($next === []) break;
            $front = $next;
        }
        return $out;
    }

    /**
     * Различающая проверка конкурирующих гипотез по приросту информации (док. 24, раздел 3):
     *   ΔI(e) = H(p) − Σ_v P(e=v)·H(p | e=v),  P(e=1 | h) = step^глубина или утечка, если e не следствие h.
     * Вероятности гипотез — поле p (из explain), без него — поровну. Уже наблюдаемое ($skip) не предлагается.
     * → {observe, distinguishes: list<cause>, split: [n_with, n_total], gain: биты, p_yes} или null, если гипотезы неразличимы.
     */
    public function discriminatingTest(array $hypotheses, array $skip = [], ?array $about = null): ?array
    {
        $cons = []; $prior = [];
        foreach ($hypotheses as $h) {
            $causes = isset($h['causes']) ? array_map('strval', (array)$h['causes']) : [(string)($h['cause'] ?? '')];
            $causes = array_values(array_filter($causes, fn($c) => $c !== ''));
            if ($causes === []) continue;
            $key = implode('+', $causes);
            // Следствия составной гипотезы — объединение следствий её причин, глубина — ближайшая.
            $set = [];
            foreach ($causes as $c) foreach ($this->consequences($c, 2) as $k => $d) $set[$k] = min($set[$k] ?? $d, $d);
            $cons[$key] = ['set' => $set, 'causes' => $causes];
            $prior[$key] = isset($h['p']) ? max(0.0, (float)$h['p']) : 1.0;
        }
        if (count($cons) < 2) return null;
        $z = array_sum($prior);
        if ($z <= 0) return null;
        foreach ($prior as $k => $v) $prior[$k] = $v / $z;
        $step = $this->param('step'); $leak = $this->param('leak');
        $total = count($cons); $best = null;
        $all = [];
        foreach ($cons as $key => $x) foreach (array_keys($x['set']) as $k) $all[$k][] = $key;
        $skipSet = array_flip(array_map('strval', $skip));
        $h0 = self::entropy($prior);
        foreach ($all as $effect => $with) {
            if (isset($skipSet[$effect]) || isset($cons[$effect])) continue;
            // Наблюдать можно только то, что касается предмета разговора (он сам или его род): у вала не смотрят на балку.
            if ($about !== null && !isset($about[$this->subjOf((string)$effect)])) continue;
            if (count($with) >= $total) continue; // ожидается у всех — почти не различает
            $like = [];
            foreach ($cons as $key => $x) $like[$key] = isset($x['set'][$effect]) ? $step ** (int)$x['set'][$effect] : $leak;
            $gain = self::gain($prior, $like, $h0);
            if ($best === null || $gain > $best['gain'] + 1e-12 || (abs($gain - $best['gain']) <= 1e-12 && strcmp((string)$effect, $best['observe']) < 0)) {
                $pYes = 0.0; foreach ($prior as $key => $p) $pYes += $p * $like[$key];
                $dist = [];
                foreach ($with as $key) foreach ($cons[$key]['causes'] as $c) $dist[$c] = true;
                $best = ['observe' => (string)$effect, 'distinguishes' => array_keys($dist), 'split' => [count($with), $total],
                    'gain' => $gain, 'p_yes' => round($pYes, 4)];
            }
        }
        if ($best !== null) $best['gain'] = round($best['gain'], 4);
        return $best;
    }

    /**
     * Наилучшее объяснение нескольких наблюдений (док. 24, раздел 3): обратный обход от каждого наблюдения, одиночные
     * и составные гипотезы, правдоподобие noisy-OR с утечкой, штраф Оккама (априорная у пары — квадрат одиночной),
     * апостериорные вероятности и различающая проверка для лучших.
     * → {observations, hypotheses: list<{causes, covers, misses, p, composite, score}>, best, sure, test, unexplained}
     */
    public function explain(array $observations, int $depth = 3): array
    {
        $obs = array_values(array_unique(array_filter(array_map('strval', $observations), fn($o) => $o !== '')));
        if ($obs === []) throw new InvalidArgumentException('no observations');
        $depth = max(1, min(self::MAX_DEPTH, $depth));
        $step = $this->param('step'); $leak = $this->param('leak'); $prior = $this->param('prior');
        // Предки каждого наблюдения: глубина и число путей.
        $anc = [];
        foreach ($obs as $o) $anc[$o] = $this->ancestors($o, $depth);
        $obsSet = array_flip($obs);
        $cands = [];
        foreach ($anc as $o => $set) foreach ($set as $h => $_) if (!isset($obsSet[$h])) $cands[$h] = true;
        // Наблюдение может объяснять другое наблюдение (трещина → поломка), но не само себя; его не надо искать —
        // оно уже видно, поэтому как гипотеза оно не предлагается, а покрытие им учитывается в «объяснено цепочкой».
        $pOf = function (array $causes) use ($anc, $step, $leak): array {
            $p = [];
            foreach ($anc as $o => $set) {
                $miss = 1.0 - $leak;
                foreach ($causes as $h) {
                    if (!isset($set[$h])) continue;
                    // Несколько путей — несколько независимых возможностей вызвать следствие.
                    $one = $step ** (int)$set[$h]['depth'];
                    $miss *= (1.0 - $one) ** max(1, min(3, (int)$set[$h]['paths']));
                }
                $p[$o] = 1.0 - $miss;
            }
            return $p;
        };
        $hyps = [];
        $score = function (array $causes) use ($pOf, $prior, $obs): array {
            $p = $pOf($causes);
            $ll = log($prior) * count($causes);
            foreach ($obs as $o) $ll += log(max(1e-12, $p[$o]));
            return [$ll, $p];
        };
        foreach (array_keys($cands) as $h) {
            [$ll, $p] = $score([(string)$h]);
            $hyps[] = ['causes' => [(string)$h], 'll' => $ll, 'pobs' => $p];
        }
        usort($hyps, fn($a, $b) => $b['ll'] <=> $a['ll'] ?: strcmp($a['causes'][0], $b['causes'][0]));
        // Составные: пара из лучших одиночных, если она покрывает больше каждой из своих частей.
        $top = array_slice($hyps, 0, max(2, (int)$this->param('pairs_from')));
        $covers = fn(array $causes) => array_values(array_filter($obs, function ($o) use ($causes, $anc) {
            foreach ($causes as $h) if (isset($anc[$o][$h])) return true;
            return false;
        }));
        $pairs = [];
        for ($i = 0; $i < count($top); $i++) for ($j = $i + 1; $j < count($top); $j++) {
            $a = $top[$i]['causes'][0]; $b = $top[$j]['causes'][0];
            $ca = $covers([$a]); $cb = $covers([$b]); $cab = $covers([$a, $b]);
            if (count($cab) <= max(count($ca), count($cb))) continue;
            $pair = [$a, $b]; sort($pair);
            [$ll, $p] = $score($pair);
            $pairs[] = ['causes' => $pair, 'll' => $ll, 'pobs' => $p];
        }
        $all = array_merge($hyps, $pairs);
        if ($all === []) return ['observations' => $obs, 'hypotheses' => [], 'best' => null, 'sure' => false, 'test' => null, 'unexplained' => $obs];
        // Апостериорные: нормировка по всем гипотезам (log-sum-exp).
        $m = max(array_column($all, 'll'));
        $z = 0.0; foreach ($all as $h) $z += exp($h['ll'] - $m);
        foreach ($all as &$h) {
            $h['p'] = exp($h['ll'] - $m) / $z;
            $h['covers'] = $covers($h['causes']);
            $h['misses'] = array_values(array_diff($obs, $h['covers']));
        }
        unset($h);
        usort($all, fn($a, $b) => $b['p'] <=> $a['p'] ?: count($a['causes']) <=> count($b['causes']) ?: strcmp(implode('+', $a['causes']), implode('+', $b['causes'])));
        $keep = array_slice($all, 0, max(1, (int)$this->param('keep')));
        $out = array_map(fn($h) => ['causes' => $h['causes'], 'covers' => $h['covers'], 'misses' => $h['misses'],
            'p' => round($h['p'], 4), 'composite' => count($h['causes']) > 1, 'score' => round($h['ll'], 4)], $keep);
        $best = $out[0];
        $sure = $best['p'] >= $this->param('sure_p') && $best['misses'] === [];
        $about = [];
        foreach ($obs as $o) foreach ($this->lineage($this->subjOf($o)) as $x) $about[$x] = true;
        unset($about['']);
        $test = $sure ? null : $this->discriminatingTest(array_slice($out, 0, 4), $obs, $about);
        $covered = [];
        foreach ($out as $h) foreach ($h['covers'] as $o) $covered[$o] = true;
        return ['observations' => $obs, 'hypotheses' => $out, 'best' => $best, 'sure' => $sure, 'test' => $test,
            'unexplained' => array_values(array_filter($obs, fn($o) => !isset($covered[$o])))];
    }

    /** Участник события (rita_event.subj); у процесса — пусто. */
    private function subjOf(string $node): string
    {
        if (!str_starts_with($node, 'ev:')) return '';
        return $this->subj[$node] ??= (string)($this->mem->value('SELECT subj FROM rita_event WHERE id = ?', [$node]) ?? '');
    }

    /** Понятие и его роды вверх по is_a (до четырёх ступеней). */
    private function lineage(string $concept): array
    {
        if ($concept === '') return [];
        $out = [$concept]; $front = [$concept];
        for ($d = 0; $d < 4 && $front !== []; $d++) {
            $next = [];
            foreach ($front as $c) foreach ($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'is_a' ORDER BY obj", [$c]) as $r) {
                $g = (string)$r['obj'];
                if (!in_array($g, $out, true)) { $out[] = $g; $next[] = $g; }
            }
            $front = $next;
        }
        return $out;
    }

    /** Предки узла: {cause: {depth, paths}} обратным обходом. */
    private function ancestors(string $node, int $depth): array
    {
        $found = []; $front = [$node]; $seen = [$node => true];
        for ($d = 1; $d <= $depth; $d++) {
            $next = [];
            foreach ($front as $n) foreach ($this->parents($n) as $p) {
                if (isset($found[$p])) { $found[$p]['paths']++; $found[$p]['depth'] = min($found[$p]['depth'], $d); }
                else $found[$p] = ['depth' => $d, 'paths' => 1];
                if (!isset($seen[$p])) { $seen[$p] = true; $next[] = $p; }
            }
            if ($next === []) break;
            $front = $next;
        }
        return $found;
    }

    /** Параметры абдукции: rita_order mind.abduction; запасные числа — те же, что в данных. */
    public function param(string $key): float
    {
        if ($this->params === null) {
            $this->params = ['step' => 0.7, 'leak' => 0.05, 'prior' => 0.1, 'pairs_from' => 8, 'keep' => 8, 'sure_p' => 0.6];
            try {
                foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'mind.abduction' AND version = 1") as $r)
                    if (is_numeric($r['dir'])) $this->params[(string)$r['key_name']] = (float)$r['dir'];
            } catch (Throwable) {}
        }
        return (float)($this->params[$key] ?? 0.0);
    }

    private static function entropy(array $p): float
    {
        $h = 0.0;
        foreach ($p as $x) if ($x > 1e-15) $h -= $x * log($x, 2);
        return $h;
    }

    /** Прирост информации от ответа «да / нет» на наблюдение с правдоподобиями $like. */
    private static function gain(array $prior, array $like, float $h0): float
    {
        $pYes = 0.0; foreach ($prior as $k => $p) $pYes += $p * $like[$k];
        $pNo = 1.0 - $pYes;
        $post = function (bool $yes) use ($prior, $like): array {
            $o = []; $z = 0.0;
            foreach ($prior as $k => $p) { $o[$k] = $p * ($yes ? $like[$k] : 1.0 - $like[$k]); $z += $o[$k]; }
            if ($z <= 0) return [];
            foreach ($o as $k => $v) $o[$k] = $v / $z;
            return $o;
        };
        $h = 0.0;
        if ($pYes > 1e-15) $h += $pYes * self::entropy($post(true));
        if ($pNo > 1e-15) $h += $pNo * self::entropy($post(false));
        return max(0.0, $h0 - $h);
    }
}
