<?php
declare(strict_types=1);

/**
 * Планировщик опытов цифровой лаборатории (Rita/docs/82-CONSCIOUS-V2.md, D-428m;
 * Rita/ai-engineer/27-DIGITAL-LAB-AND-THOUGHT-EXPERIMENTS.md).
 *
 * Считает план факторного опыта без случайности: углы гиперкуба (2^k) или латинский гиперкуб с фиксированной
 * перестановкой. Сам опыты не запускает — их исполняет Rita/tools/lab.php через мост fea-headless.mjs; класс
 * принимает результаты и отбирает лучший и недоминируемые варианты.
 *
 * Пишет только строку плана в rita_lab_plan (локальная память машины); картину мира не меняет.
 */
final class RitaLabDirector
{
    public const MAX_FACTORS = 4;
    public const MAX_RUNS = 16;

    public function __construct(private RitaMemory $mem, private $clock = null) {}

    private function now(): int { return $this->clock !== null ? (int)($this->clock)() : time(); }

    private static function json(mixed $v): string
    {
        return (string)json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
    }

    /**
     * Углы гиперкуба: все сочетания нижней и верхней границы факторов.
     * @param array<string,array{0: float, 1: float}> $factors имя → [lo, hi]
     * @return list<array{values: array<string,float>}>
     */
    public function corners(array $factors): array
    {
        $this->validate($factors);
        $names = array_keys($factors);
        $k = count($names);
        $out = [];
        for ($mask = 0; $mask < (1 << $k); $mask++) {
            $v = [];
            foreach ($names as $i => $n) $v[$n] = ($mask >> $i) & 1 ? (float)$factors[$n][1] : (float)$factors[$n][0];
            $out[] = ['values' => $v];
        }
        return $out;
    }

    /**
     * Латинский гиперкуб без случайности: в каждом столбце — каждая доля ровно один раз, смещение по столбцу —
     * фиксированная перестановка (шаг, взаимно простой с числом опытов). Тот же вход — тот же план.
     * @return list<array{values: array<string,float>}>
     */
    public function lhs(array $factors, int $runs): array
    {
        $this->validate($factors);
        $runs = max(1, min(self::MAX_RUNS, $runs));
        $names = array_keys($factors);
        $out = [];
        for ($i = 0; $i < $runs; $i++) {
            $v = [];
            foreach ($names as $j => $n) {
                $perm = $this->permutation($i, $runs, $j + 1);
                [$lo, $hi] = [(float)$factors[$n][0], (float)$factors[$n][1]];
                $v[$n] = round($lo + ($perm + 0.5) / $runs * ($hi - $lo), 6);
            }
            $out[] = ['values' => $v];
        }
        return $out;
    }

    /** Перестановка ранга: (шаг·i + смещение) mod runs, где шаг и runs взаимно просты. */
    private function permutation(int $i, int $runs, int $offset): int
    {
        $step = 1;
        for ($s = 3; $s < $runs; $s++) if ($this->gcd($s, $runs) === 1) { $step = $s; break; }
        return (($step * $i) + ($offset - 1)) % $runs;
    }

    private function gcd(int $a, int $b): int { while ($b !== 0) { [$a, $b] = [$b, $a % $b]; } return abs($a); }

    /** Пределы числа факторов: иначе перебор углов и опытов вырастает без пользы. */
    private function validate(array $factors): void
    {
        if ($factors === []) throw new InvalidArgumentException('no factors');
        if (count($factors) > self::MAX_FACTORS) throw new InvalidArgumentException('too many factors');
        foreach ($factors as $name => $pair) {
            if (!is_array($pair) || count($pair) !== 2 || !is_numeric($pair[0]) || !is_numeric($pair[1]))
                throw new InvalidArgumentException('factor bounds must be [lo, hi]: ' . (string)$name);
            if ((float)$pair[0] > (float)$pair[1]) throw new InvalidArgumentException('factor lo > hi: ' . (string)$name);
        }
    }

    /**
     * Отбор по результатам: лучший по критерию и фронт недоминируемых.
     * @param list<array{values: array<string,float>, metrics: array<string,float>}> $runs
     * @param array<string,int> $maximize метрика → 1 (больше лучше) или -1 (меньше лучше)
     */
    public function evaluate(array $runs, array $maximize): array
    {
        if ($runs === []) return ['best' => null, 'pareto' => []];
        // Метрика, которой нет ни в одном результате, — ошибка имени, а не «все равны»: иначе отбор молча врёт.
        foreach (array_keys($maximize) as $m) {
            $known = false;
            foreach ($runs as $r) if (array_key_exists((string)$m, (array)($r['metrics'] ?? []))) { $known = true; break; }
            if (!$known) throw new InvalidArgumentException('unknown metric: ' . (string)$m);
        }
        $better = function (array $a, array $b) use ($maximize): bool {
            $strict = false;
            foreach ($maximize as $m => $dir) {
                $va = (float)($a['metrics'][$m] ?? 0.0); $vb = (float)($b['metrics'][$m] ?? 0.0);
                if ($dir >= 0 ? $va < $vb : $va > $vb) return false;
                if ($va !== $vb) $strict = true;
            }
            return $strict || $a == $b;
        };
        $pareto = [];
        foreach ($runs as $r) {
            $dominated = false;
            foreach ($runs as $o) if ($o !== $r && $better($o, $r) && !$better($r, $o)) { $dominated = true; break; }
            if (!$dominated) $pareto[] = $r;
        }
        $score = static function (array $r) use ($maximize): float {
            $s = 0.0;
            foreach ($maximize as $m => $dir) $s += $dir * (float)($r['metrics'][$m] ?? 0.0);
            return $s;
        };
        usort($pareto, static fn(array $a, array $b) => $score($b) <=> $score($a));
        return ['best' => $pareto[0] ?? null, 'pareto' => $pareto];
    }

    /**
     * Дихотомия по одному монотонному фактору: наименьшее значение, при котором опыт проходит.
     * Проверку «проходит ли» ведёт вызывающий (мост МКЭ или закрытая формула), а класс задаёт порядок проб:
     * сначала верхняя граница, затем нижняя, далее половина остатка — тем же входом всегда тот же ход.
     * @param array<string,array{0:float,1:float}> $factor ровно один фактор имя → [lo, hi]
     * @return array{name:string, lo:float, hi:float, found:?float, verdict:string, probes:int, points:list<array{values:array<string,float>}>}
     */
    public function dichotomy(array $factor, callable $feasible, int $probes = 5): array
    {
        if (count($factor) !== 1) throw new InvalidArgumentException('dichotomy needs exactly one factor');
        $this->validate($factor);
        $name = (string)array_key_first($factor);
        $lo = (float)$factor[$name][0]; $hi = (float)$factor[$name][1];
        $limit = max(2, min(20, $probes));
        $points = [];
        $eval = function (float $x) use ($feasible, $name, &$points): bool {
            $points[] = ['values' => [$name => $x]];
            return (bool)$feasible($x);
        };
        $head = ['name' => $name, 'lo' => $lo, 'hi' => $hi];
        if (!$eval($hi)) return $head + ['found' => null, 'verdict' => 'infeasible', 'probes' => count($points), 'points' => $points];
        if ($eval($lo)) return $head + ['found' => $lo, 'verdict' => 'confirmed', 'probes' => count($points), 'points' => $points];
        $left = $lo; $right = $hi;
        while (count($points) < $limit) {
            $mid = ($left + $right) / 2.0;
            if ($mid <= $left || $mid >= $right) break;
            if ($eval($mid)) $right = $mid; else $left = $mid;
        }
        return $head + ['found' => $right, 'verdict' => 'confirmed', 'probes' => count($points), 'points' => $points];
    }

    /** Уровни кодированного фактора: -1 → низ, 0 → середина, +1 → верх. */
    private function codeToValue(array $bounds, int $code): float
    {
        $lo = (float)$bounds[0]; $hi = (float)$bounds[1];
        if ($code < 0) return $lo;
        if ($code > 0) return $hi;
        return ($lo + $hi) / 2.0;
    }

    /** Кодированное значение фактора в точке: (x − середина) / полуразмах, то есть -1, 0 или +1 на узлах плана. */
    private function coded(array $factors, array $values, string $name): float
    {
        $lo = (float)$factors[$name][0]; $hi = (float)$factors[$name][1];
        $mid = ($lo + $hi) / 2.0; $half = ($hi - $lo) / 2.0;
        return $half != 0.0 ? ((float)($values[$name] ?? $mid) - $mid) / $half : 0.0;
    }

    /**
     * План Бокса — Бенкена (док. 27 §3): рёбра куба — по два фактора на ±1, остальные в середине, плюс центр.
     * Для двух факторов это полный фактор 2² с центральными точками, для трёх — двенадцать рёбер и три центра (15 опытов).
     * @return list<array{values: array<string,float>}>
     */
    public function boxBehnken(array $factors, int $centers = 3): array
    {
        $this->validate($factors);
        $names = array_keys($factors);
        $k = count($names);
        if ($k < 2 || $k > 3) throw new InvalidArgumentException('box-behnken supports two or three factors');
        $centers = max(1, min(5, $centers));
        $out = [];
        for ($i = 0; $i < $k; $i++) {
            for ($j = $i + 1; $j < $k; $j++) {
                foreach ([-1, 1] as $si) foreach ([-1, 1] as $sj) {
                    $v = [];
                    foreach ($names as $idx => $n) {
                        $v[$n] = $this->codeToValue($factors[$n], $idx === $i ? $si : ($idx === $j ? $sj : 0));
                    }
                    $out[] = ['values' => $v];
                }
            }
        }
        $center = [];
        foreach ($names as $n) $center[$n] = $this->codeToValue($factors[$n], 0);
        for ($c = 0; $c < $centers; $c++) $out[] = ['values' => $center];
        return $out;
    }

    /** Столбец свободного члена, линейных и парных членов поверхности отклика для кодированной точки. */
    private function quadraticTerms(array $names, array $coded): array
    {
        $t = [1.0];
        foreach ($names as $n) $t[] = $coded[$n];
        $k = count($names);
        for ($i = 0; $i < $k; $i++) for ($j = $i + 1; $j < $k; $j++) $t[] = $coded[$names[$i]] * $coded[$names[$j]];
        return $t;
    }

    /** Имена коэффициентов поверхности отклика: b0, b_имя, b_имя:имя — тот же порядок, что у quadraticTerms. */
    private function quadraticLabels(array $names): array
    {
        $l = ['b0'];
        foreach ($names as $n) $l[] = 'b_' . $n;
        $k = count($names);
        for ($i = 0; $i < $k; $i++) for ($j = $i + 1; $j < $k; $j++) $l[] = 'b_' . $names[$i] . ':' . $names[$j];
        return $l;
    }

    /**
     * Локальная поверхность отклика (док. 27 §3): y = b0 + Σ b_i x_i + Σ b_ij x_i x_j, x — кодированные -1..+1.
     * Малые квадраты на нормальных уравнениях; вырожденный или слишком короткий план → null (экстраполяция запрещена).
     * @param list<array{values:array<string,float>, metrics:array<string,float>}> $runs
     * @return array{labels:list<string>, coeff:array<string,float>, factors:array<string,array{0:float,1:float}>}|null
     */
    public function fitQuadratic(array $runs, string $metric, array $factors): ?array
    {
        $this->validate($factors);
        $names = array_keys($factors);
        $rows = []; $y = [];
        foreach ($runs as $r) {
            if (!array_key_exists($metric, (array)($r['metrics'] ?? []))) continue;
            $coded = [];
            foreach ($names as $n) $coded[$n] = $this->coded($factors, (array)($r['values'] ?? []), (string)$n);
            $rows[] = $this->quadraticTerms($names, $coded);
            $y[] = (float)$r['metrics'][$metric];
        }
        if ($rows === []) return null;
        $n = count($rows[0]);
        if (count($rows) < $n) return null;
        $A = array_fill(0, $n, array_fill(0, $n, 0.0));
        $b = array_fill(0, $n, 0.0);
        foreach ($rows as $ri => $row) {
            for ($a = 0; $a < $n; $a++) {
                $b[$a] += $row[$a] * $y[$ri];
                for ($c = 0; $c < $n; $c++) $A[$a][$c] += $row[$a] * $row[$c];
            }
        }
        $sol = $this->solveLinear($A, $b);
        if ($sol === null) return null;
        $labels = $this->quadraticLabels($names);
        $coeff = [];
        foreach ($labels as $i => $lab) $coeff[$lab] = round($sol[$i], 9);
        return ['labels' => $labels, 'coeff' => $coeff, 'factors' => $factors];
    }

    /** Предсказание поверхности отклика в точке (факторы — те же, что при fitQuadratic). */
    public function predictQuadratic(array $model, array $values): float
    {
        if (!is_array($model['factors'] ?? null) || !is_array($model['coeff'] ?? null)) throw new InvalidArgumentException('invalid model');
        $factors = $model['factors'];
        $names = array_keys($factors);
        $coded = [];
        foreach ($names as $n) {
            if (!array_key_exists((string)$n, $values)) throw new InvalidArgumentException('missing factor: ' . (string)$n);
            $coded[$n] = $this->coded($factors, $values, (string)$n);
        }
        $terms = $this->quadraticTerms($names, $coded);
        $labels = $model['labels'] ?? $this->quadraticLabels($names);
        $sum = 0.0;
        foreach ($labels as $i => $lab) $sum += (float)($model['coeff'][$lab] ?? 0.0) * $terms[$i];
        return $sum;
    }

    /** Решение A·x = b методом Гаусса с выбором главного элемента; вырожденная матрица → null. */
    private function solveLinear(array $A, array $b): ?array
    {
        $n = count($b);
        for ($col = 0; $col < $n; $col++) {
            $pivot = $col; $best = abs((float)$A[$col][$col]);
            for ($r = $col + 1; $r < $n; $r++) if (abs((float)$A[$r][$col]) > $best) { $best = abs((float)$A[$r][$col]); $pivot = $r; }
            if ($best < 1e-12) return null;
            if ($pivot !== $col) { [$A[$pivot], $A[$col]] = [$A[$col], $A[$pivot]]; [$b[$pivot], $b[$col]] = [$b[$col], $b[$pivot]]; }
            for ($r = 0; $r < $n; $r++) {
                if ($r === $col) continue;
                $f = (float)$A[$r][$col] / (float)$A[$col][$col];
                if ($f === 0.0) continue;
                for ($c = $col; $c < $n; $c++) $A[$r][$c] = (float)$A[$r][$c] - $f * (float)$A[$col][$c];
                $b[$r] = (float)$b[$r] - $f * (float)$b[$col];
            }
        }
        $x = [];
        for ($i = 0; $i < $n; $i++) $x[$i] = (float)$b[$i] / (float)$A[$i][$i];
        return $x;
    }

    /** Пиковое напряжение вне сингулярного ребра: p99 сетки, иначе общий максимум (мост МКЭ отдаёт оба). */
    private static function peakStress(array $run): float
    {
        $m = (array)($run['metrics'] ?? ($run['static'] ?? $run));
        foreach (['p99', 'p99_mises_mpa', 'mises', 'max_mises_mpa', 'maxStressMPa'] as $key) {
            if (isset($m[$key]) && (float)$m[$key] > 0.0) return (float)$m[$key];
        }
        return 0.0;
    }

    /**
     * Контроль сходимости сетки (док. 27 §3): та же точка на сгущённой в 1,5 раза сетке.
     * Расхождение пикового напряжения вне сингулярного ребра больше tol — приговор mesh_sensitive
     * и консервативный поправочный множитель, иначе confirmed.
     * @return array{coarse:float, fine:float, delta:float, converged:bool, verdict:string, conserve:float}
     */
    public function meshConvergence(array $coarse, array $fine, float $tol = 0.08): array
    {
        if ($tol <= 0.0) throw new InvalidArgumentException('tol must be positive');
        $c = self::peakStress($coarse); $f = self::peakStress($fine);
        if ($c <= 0.0) throw new InvalidArgumentException('coarse stress must be positive');
        if ($f <= 0.0) throw new InvalidArgumentException('fine stress must be positive');
        $delta = abs($f - $c) / $c;
        $converged = $delta <= $tol;
        return ['coarse' => $c, 'fine' => $f, 'delta' => $delta, 'converged' => $converged,
            'verdict' => $converged ? 'confirmed' : 'mesh_sensitive',
            'conserve' => $f > $c ? $f / $c : 1.0];
    }

    /** Сгущение сетки спецификации в factor раз (element_mm делится): грубая → мелкая для контроля сходимости. */
    public function refineMesh(array $spec, float $factor = 1.5): array
    {
        if ($factor <= 1.0) throw new InvalidArgumentException('mesh factor must exceed one');
        $h = (float)($spec['element_mm'] ?? 0.0);
        if ($h <= 0.0) throw new InvalidArgumentException('spec element_mm must be positive');
        $spec['element_mm'] = round($h / $factor, 6);
        return $spec;
    }

    // ── Кинематический стенд проворота (LabKinematics, f8-4-2) ──────────────────────────────────────────

    public const KINEMATICS_MAX_ANGLES = 720;

    /**
     * Сетка углов проворота механизма φ = from…to с шагом step. Тот же вход — та же сетка.
     * Для полного оборота (0…360) при $inclusive = false точка 360 совпадает с 0 — снимается (замкнутый цикл).
     * @return array{fromDeg:float, toDeg:float, stepDeg:float, inclusive:bool, closed:bool, count:int, angles:list<float>}
     */
    public function kinematicsAngles(float $fromDeg = 0.0, float $toDeg = 360.0, float $stepDeg = 5.0, bool $inclusive = true): array
    {
        if ($stepDeg <= 0.0) throw new InvalidArgumentException('step must be positive');
        if ($toDeg < $fromDeg) throw new InvalidArgumentException('to < from');
        if (($toDeg - $fromDeg) / $stepDeg + 1.0 > self::KINEMATICS_MAX_ANGLES) throw new InvalidArgumentException('too many angles');
        $angles = [];
        for ($i = 0; ; $i++) {
            $x = $fromDeg + $i * $stepDeg;
            if ($x > $toDeg + 1e-9) break;
            $angles[] = round($x, 6);
        }
        $closed = ($toDeg - $fromDeg) >= 360.0 - 1e-9;
        if (!$inclusive && $closed && count($angles) > 1) array_pop($angles);
        return ['fromDeg' => $fromDeg, 'toDeg' => $toDeg, 'stepDeg' => $stepDeg, 'inclusive' => $inclusive,
            'closed' => $closed, 'count' => count($angles), 'angles' => $angles];
    }

    /**
     * Приговор проворота по точкам опыта: заклинивание (углы, где механизм не собирается), мёртвые точки
     * (угол передачи μ ниже допуска), динамические коллизии звеньев (зазор ниже допуска). Порядок разбора:
     * сначала заклинивание — при нём остальное не имеет смысла.
     * @param list<array{deg:float, ok?:bool, locked?:bool, muDeg?:?float, gapMm?:?float}> $rows
     * @return array{verdict:string, counts:array<string,int>, locked:list<float>, dead_points:list<array{deg:float,muDeg:float}>, collisions:list<array{deg:float,gapMm:float}>, min_mu_deg:?float, min_gap_mm:?float, full_turn:bool}
     */
    public function kinematicsVerdict(array $rows, float $minTransmissionDeg = 5.0, float $minGap = 0.0): array
    {
        if ($minTransmissionDeg < 0.0) throw new InvalidArgumentException('min transmission must not be negative');
        if ($minGap < 0.0) throw new InvalidArgumentException('min gap must not be negative');
        $locked = []; $dead = []; $hits = [];
        $minMu = null; $minGapSeen = null; $ok = 0;
        foreach ($rows as $r) {
            $deg = (float)($r['deg'] ?? 0.0);
            $alive = !isset($r['ok']) || (bool)$r['ok'];
            if (!$alive || !empty($r['locked'])) { $locked[] = $deg; continue; }
            $ok++;
            if (array_key_exists('muDeg', $r) && $r['muDeg'] !== null) {
                $mu = (float)$r['muDeg'];
                if ($minMu === null || $mu < $minMu) $minMu = $mu;
                if ($mu < $minTransmissionDeg) $dead[] = ['deg' => $deg, 'muDeg' => round($mu, 6)];
            }
            if (array_key_exists('gapMm', $r) && $r['gapMm'] !== null) {
                $g = (float)$r['gapMm'];
                if ($minGapSeen === null || $g < $minGapSeen) $minGapSeen = $g;
                if ($g < $minGap) $hits[] = ['deg' => $deg, 'gapMm' => round($g, 6)];
            }
        }
        $verdict = $locked !== [] ? 'jamming' : ($dead !== [] ? 'dead_point' : ($hits !== [] ? 'collision' : 'confirmed'));
        return ['verdict' => $verdict,
            'counts' => ['angles' => count($rows), 'ok' => $ok, 'locked' => count($locked), 'dead_points' => count($dead), 'collisions' => count($hits)],
            'locked' => $locked, 'dead_points' => $dead, 'collisions' => $hits,
            'min_mu_deg' => $minMu !== null ? round($minMu, 6) : null,
            'min_gap_mm' => $minGapSeen !== null ? round($minGapSeen, 6) : null,
            'full_turn' => $locked === [] && count($rows) > 1 && abs((float)($rows[count($rows) - 1]['deg'] ?? 0.0) - (float)($rows[0]['deg'] ?? 0.0)) >= 360.0 - 1e-9];
    }

    /**
     * Записать опыт проворота в rita_lab_plan (стенд kinematics): сетка углов, точки движения и приговор.
     * @param array{angles:list<float>} $plan
     * @param list<array<string,mixed>> $rows
     */
    public function recordKinematics(string $session, string $hypothesis, array $plan, array $rows, string $verdict, string $surrogate = ''): string
    {
        $angles = (array)($plan['angles'] ?? []);
        $lo = $angles !== [] ? (float)$angles[0] : 0.0;
        $hi = $angles !== [] ? (float)$angles[count($angles) - 1] : 0.0;
        return $this->record($session, 'kinematics', $hypothesis, ['phi' => [$lo, $hi]], $rows, $verdict, $surrogate);
    }

    /** Сохранить план прогона: гипотеза, факторы, точки и итог. Возвращает адрес строки. */
    public function record(string $session, string $bench, string $hypothesis, array $factors, array $runs, string $verdict = 'pending', string $surrogate = ''): string
    {
        $id = 'lp:' . substr(sha1($session . "\0" . $bench . "\0" . self::json($factors) . "\0" . count($runs) . "\0" . $this->now()), 0, 16);
        $this->mem->exec('REPLACE INTO rita_lab_plan (plan_id, session_id, bench_kind, hypothesis, factors, runs, verdict, surrogate_law, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$id, $session, mb_substr($bench, 0, 24), mb_substr($hypothesis, 0, 2000), self::json($factors), self::json($runs), $verdict, $surrogate, $this->now()]);
        return $id;
    }

    /** Итог плана: приговор и уточнённый закон (из проверенных точек). */
    public function finish(string $planId, string $verdict, string $surrogate = '', array $runs = []): void
    {
        if (!in_array($verdict, ['pending', 'confirmed', 'refuted', 'mesh_sensitive', 'infeasible'], true)) throw new InvalidArgumentException('unknown verdict');
        $this->mem->exec('UPDATE rita_lab_plan SET verdict = ?, surrogate_law = ?, runs = ? WHERE plan_id = ?',
            [$verdict, $surrogate, self::json($runs), $planId]);
    }

    public function plan(string $planId): ?array
    {
        $r = $this->mem->row('SELECT * FROM rita_lab_plan WHERE plan_id = ?', [$planId]);
        if ($r === null) return null;
        return ['plan_id' => (string)$r['plan_id'], 'session' => (string)$r['session_id'], 'bench' => (string)$r['bench_kind'],
            'hypothesis' => (string)$r['hypothesis'], 'factors' => json_decode((string)$r['factors'], true) ?: [],
            'runs' => json_decode((string)$r['runs'], true) ?: [], 'verdict' => (string)$r['verdict'], 'surrogate' => (string)$r['surrogate_law']];
    }

    /** Последние планы сеанса. */
    public function recent(string $session, int $limit = 5): array
    {
        return array_map(static fn(array $r) => ['plan_id' => (string)$r['plan_id'], 'bench' => (string)$r['bench_kind'],
             'hypothesis' => (string)$r['hypothesis'], 'verdict' => (string)$r['verdict'],
             'runs' => count(json_decode((string)$r['runs'], true) ?: [])],
            $this->mem->rows('SELECT * FROM rita_lab_plan WHERE session_id = ? ORDER BY created_at DESC LIMIT ' . max(1, min(50, $limit)), [$session]));
    }
}
