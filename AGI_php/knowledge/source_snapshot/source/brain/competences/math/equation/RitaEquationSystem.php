<?php
declare(strict_types=1);

/**
 * Часть решателя уравнений RitaEquation: Системы двух уравнений: подстановка, произведение, исключение степеней.
 * Методы класса RitaEquation, вынесенные по смыслу целиком; свойства, константы и вход — в RitaEquation.php.
 */
trait RitaEquationSystem
{
    /**
     * Система двух уравнений с двумя неизвестными (многочлены): подстановка — неизвестное, входящее в одно уравнение
     * линейно с числом-коэффициентом, выражается и подставляется (уравнение от одного неизвестного — этим решателем);
     * иначе — исключение: два одночлена (x², y², …) как неизвестные линейной системы. Каждая пара проверяется
     * подстановкой в оба уравнения. → {ok, answer, steps, pairs} или null (не система).
     */
    public function system(string $text): ?array
    {
        $t0 = microtime(true);
        // Русские «х», «у» — неизвестные, только когда стоят отдельно (не буква слова «систему»).
        $t = preg_replace(['/(?<!\p{L})[хХ](?=[^\p{L}]|$)/u', '/(?<!\p{L})[уУ](?=[^\p{L}]|$)/u'], ['x', 'y'], $text);
        $t = str_replace(['−', '–', '×', '·', '²', '³', '⁴'], ['-', '-', '*', '*', '^2', '^3', '^4'], $t);
        preg_match_all('/[0-9a-zA-Z()+\-*\/^=. \t]+/u', str_replace([',', ';'], ["\n", "\n"], preg_replace('/(\d),(\d)/', '$1.$2', $t)), $rm);
        $eqs = array_values(array_filter(array_map('trim', $rm[0]), fn($x) => substr_count($x, '=') === 1 && preg_match('/[a-zA-Z]/', $x)));
        if (count($eqs) !== 2) return null;
        $letters = array_values(array_unique(str_split(preg_replace('/[^a-zA-Z]/', '', implode('', $eqs)))));
        sort($letters);
        if (count($letters) !== 2) return null;
        $fail = fn(string $why) => ['ok' => false, 'answer' => 'такую систему я пока не умею решать: ' . $why, 'steps' => $this->steps, 'error' => $why, 'ms' => $this->ms($t0)];
        [$this->var, $this->param] = $letters; $X = $this->var; $Y = $this->param;
        $this->steps = [];
        $trees = []; $M = [];
        try {
            foreach ($eqs as $e) { [$l, $r] = explode('=', $e, 2); $trees[] = [$this->parse($l), $this->parse($r)]; }
        } catch (Throwable $e) { return $fail(self::why($e->getMessage())); }
        foreach ($trees as [$l, $r]) {
            $m = $this->mpoly(['-', $l, $r], fn($n) => $n[0] === 'v' ? 0 : ($n[0] === 'p' ? 1 : null));
            if ($m === null) return $fail('решаю системы из многочленов');
            $M[] = $m;
        }
        $this->steps[] = 'система: ' . implode('; ', array_map(fn($tr) => $this->show($tr[0]) . ' = ' . $this->show($tr[1]), $trees));
        $pairs = null;
        // 1. Подстановка.
        foreach ([0, 1] as $k) foreach ([0, 1] as $vi) {
            if ($pairs !== null) break 2;
            $lin = self::linearIn($M[$k], $vi);
            if ($lin === null) continue;
            $pairs = $this->substitute($M[1 - $k], $lin, $vi, [$X, $Y]);
        }
        // 2. Произведение: a·xy + b = 0 (b ≠ 0) — y = −b/(a·x), x ≠ 0; второе уравнение, умноженное на степень x, — многочлен.
        foreach ([0, 1] as $k) {
            if ($pairs !== null) break;
            $m = $M[$k];
            if (count($m) === 2 && isset($m['1,1'], $m['0,0'])) $pairs = $this->productSub($M[1 - $k], RitaArith::op('/', [-$m['0,0'][0], $m['0,0'][1]], $m['1,1']), [$X, $Y]);
        }
        // 3. Исключение одночленов.
        if ($pairs === null) $pairs = $this->eliminate($M, [$X, $Y]);
        if ($pairs === null) return $fail('ни одно неизвестное не выражается линейно и одночленов больше двух');
        if ($pairs === 'many') return ['ok' => true, 'answer' => 'бесконечно много решений: уравнения зависимы', 'steps' => $this->steps, 'pairs' => [], 'ms' => $this->ms($t0)];
        // Проверка каждой пары подстановкой в оба уравнения.
        $good = [];
        foreach ($pairs as [$xv, $yv]) {
            $this->pval = $yv; $okp = true;
            foreach ($trees as [$l, $r]) { $e = $this->residual($l, $r, $xv); if ($e === null || $e > ($xv['exact'] === null || $yv['exact'] === null ? 1e-7 : 1e-9)) $okp = false; }
            $this->pval = null;
            if ($okp && !array_filter($good, fn($g) => abs($g[0]['approx'] - $xv['approx']) < 1e-9 && abs($g[1]['approx'] - $yv['approx']) < 1e-9)) $good[] = [$xv, $yv];
            elseif (!$okp) $this->steps[] = "проверка: ({$xv['text']}; {$yv['text']}) — не подходит";
        }
        usort($good, fn($a, $b) => [$a[0]['approx'], $a[1]['approx']] <=> [$b[0]['approx'], $b[1]['approx']]);
        $this->steps[] = 'каждая пара проверена подстановкой в оба уравнения';
        $answer = $good === [] ? 'решений нет' : "({$X}; {$Y}) = " . implode(', ', array_map(fn($g) => '(' . str_replace('-', '−', $g[0]['text']) . '; ' . str_replace('-', '−', $g[1]['text']) . ')', $good));
        return ['ok' => true, 'answer' => $answer, 'steps' => $this->steps, 'pairs' => $good, 'ms' => $this->ms($t0)];
    }

    /** Неизвестное с номером $vi входит линейно с числом-коэффициентом: {c, rest} (c·v + rest = 0, rest — без v) или null. */
    private static function linearIn(array $m, int $vi): ?array
    {
        $c = null; $rest = [];
        foreach ($m as $k => $coef) {
            $e = array_map('intval', explode(',', $k));
            if ($e[$vi] === 0) { $rest[$k] = $coef; continue; }
            if ($e[$vi] === 1 && $e[1 - $vi] === 0) { $c = $coef; continue; }
            return null;
        }
        return $c === null ? null : ['c' => $c, 'rest' => $rest];
    }

    /** v = −rest/c подставляется в другое уравнение: многочлен от второго неизвестного. → пары [x, y] | 'many' | []. */
    private function substitute(array $other, array $lin, int $vi, array $names): array|string
    {
        $wi = 1 - $vi;
        // v как многочлен от w.
        $vp = []; foreach ($lin['rest'] as $k => $coef) { $e = array_map('intval', explode(',', $k)); $vp[$e[$wi]] = RitaArith::op('+', $vp[$e[$wi]] ?? [0, 1], RitaArith::op('/', [-$coef[0], $coef[1]], $lin['c'])); }
        $vpoly = []; for ($i = 0; $i <= ($vp === [] ? 0 : max(array_keys($vp))); $i++) $vpoly[$i] = $vp[$i] ?? [0, 1];
        $keepVar = $this->var; $this->var = $names[$wi];
        $this->steps[] = 'выражаю из линейного уравнения: ' . $names[$vi] . ' = ' . substr($this->polyText(self::trim($vpoly)), 0, -4) . ' и подставляю во второе';
        $q = [[0, 1]];
        foreach ($other as $k => $coef) {
            $e = array_map('intval', explode(',', $k));
            $term = [$coef]; for ($i = 0; $i < $e[$vi]; $i++) $term = self::pMul($term, $vpoly);
            $shift = array_merge(array_fill(0, $e[$wi], [0, 1]), $term);
            $q = self::pAdd($q, $shift);
        }
        $q = self::trim($q);
        if (self::isZeroPoly($q)) { $this->var = $keepVar; return 'many'; }
        $this->steps[] = 'уравнение от ' . $names[$wi] . ': ' . $this->polyText($q);
        if (count($q) === 1) { $this->var = $keepVar; return []; }
        try { $ws = $this->treeRoots(self::fromPoly($q)); } finally { $this->var = $keepVar; }
        $pairs = [];
        foreach ($ws as $w) { $v = $this->evalAt(self::fromPoly(self::trim($vpoly)), $w); $pairs[] = $vi === 0 ? [$v, $w] : [$w, $v]; }
        return $pairs;
    }

    /** xy = c: y = c/x в другое уравнение; xⁱyʲ → cʲ·xⁱ⁻ʲ, умножение на x^J — многочлен от x (x = 0 не корень). */
    private function productSub(array $other, array $c, array $names): array
    {
        $J = 0; foreach (array_keys($other) as $k) $J = max($J, (int)explode(',', $k)[1]);
        $q = [];
        foreach ($other as $k => $coef) {
            [$i, $j] = array_map('intval', explode(',', $k));
            $cj = [1, 1]; for ($t = 0; $t < $j; $t++) $cj = RitaArith::op('*', $cj, $c);
            $deg = $i - $j + $J; $q[$deg] = RitaArith::op('+', $q[$deg] ?? [0, 1], RitaArith::op('*', $coef, $cj));
        }
        $p = []; for ($d = 0; $d <= max(array_keys($q)); $d++) $p[$d] = $q[$d] ?? [0, 1];
        $p = self::trim($p);
        $this->steps[] = 'из ' . $names[0] . '·' . $names[1] . ' = ' . RitaArith::text($c) . ': ' . $names[1] . ' = ' . RitaArith::text($c) . '/' . $names[0] . ' (' . $names[0] . ' ≠ 0); подставляю и умножаю на ' . $names[0] . ($J > 1 ? '^' . $J : '') . ': ' . $this->polyText($p);
        if (count($p) < 2) return [];
        $pairs = [];
        foreach ($this->treeRoots(self::fromPoly($p)) as $x) {
            if (abs($x['approx']) < 1e-15) continue;
            $pairs[] = [$x, self::num(self::q($c), '/', $x)];
        }
        return $pairs;
    }

    /** Ровно два одночлена-степени (x^k, y^m) с числами: линейная система для них, затем корни степени. */
    private function eliminate(array $M, array $names): array|string|null
    {
        $mons = [];
        foreach ($M as $m) foreach (array_keys($m) as $k) if ($k !== '0,0') $mons[$k] = true;
        $mons = array_keys($mons);
        if (count($mons) !== 2) return null;
        foreach ($mons as $k) { $e = array_map('intval', explode(',', $k)); if ($e[0] !== 0 && $e[1] !== 0) return null; }
        [$u, $w] = $mons;
        $a = fn(int $i, string $k) => $M[$i][$k] ?? [0, 1];
        $det = RitaArith::op('-', RitaArith::op('*', $a(0, $u), $a(1, $w)), RitaArith::op('*', $a(0, $w), $a(1, $u)));
        if ($det[0] === 0) return null;
        $b0 = [-($a(0, '0,0'))[0], $a(0, '0,0')[1]]; $b1 = [-($a(1, '0,0'))[0], $a(1, '0,0')[1]];
        $U = RitaArith::op('/', RitaArith::op('-', RitaArith::op('*', $b0, $a(1, $w)), RitaArith::op('*', $a(0, $w), $b1)), $det);
        $W = RitaArith::op('/', RitaArith::op('-', RitaArith::op('*', $a(0, $u), $b1), RitaArith::op('*', $b0, $a(1, $u))), $det);
        $mt = function (string $k) use ($names) { $e = array_map('intval', explode(',', $k)); $i = $e[0] !== 0 ? 0 : 1; return [$i, $e[$i], $names[$i] . ($e[$i] > 1 ? '^' . $e[$i] : '')]; };
        [$iu, $pu, $tu] = $mt($u); [$iw, $pw, $tw] = $mt($w);
        if ($iu === $iw) return null;
        $this->steps[] = 'исключение: ' . $tu . ' и ' . $tw . ' — неизвестные линейной системы: ' . $tu . ' = ' . RitaArith::text($U) . ', ' . $tw . ' = ' . RitaArith::text($W);
        $rootsOf = function (array $val, int $pw): array {
            if ($pw === 1) return [self::q($val)];
            $v = self::q($val);
            if ($pw % 2 === 0) { if ($val[0] < 0) return []; if ($val[0] === 0) return [self::q([0, 1])]; $s = $pw === 2 ? self::sqrtN($v) : self::f($v['approx'] ** (1 / $pw), self::approxText($v['approx'] ** (1 / $pw))); return [self::num(self::q([0, 1]), '-', $s), $s]; }
            $r = ($val[0] < 0 ? -1 : 1) * abs($v['approx']) ** (1 / $pw);
            $ri = (int)round($r); if ($ri ** $pw === $val[0] && $val[1] === 1) return [self::q([$ri, 1])];
            return [self::f($r, self::approxText($r))];
        };
        $xs = $rootsOf($iu === 0 ? $U : $W, $iu === 0 ? $pu : $pw); $ys = $rootsOf($iu === 0 ? $W : $U, $iu === 0 ? $pw : $pu);
        $pairs = []; foreach ($xs as $x) foreach ($ys as $y) $pairs[] = [$x, $y];
        return $pairs;
    }

    /** Многочлен от «атомов» (индекс 0, 1): ключ «i,j» → дробь; иное — null. */
    private function mpoly(array $n, callable $atom): ?array
    {
        if (($i = $atom($n)) !== null) return [$i === 0 ? '1,0' : '0,1' => [1, 1]];
        switch ($n[0]) {
            case 'n': return ['0,0' => $n[1]];
            case 'neg': $a = $this->mpoly($n[1], $atom); return $a === null ? null : array_map(fn($c) => [-$c[0], $c[1]], $a);
            case '+': case '-':
                $a = $this->mpoly($n[1], $atom); $b = $this->mpoly($n[2], $atom);
                return $a === null || $b === null ? null : self::mAdd($a, $n[0] === '-' ? array_map(fn($c) => [-$c[0], $c[1]], $b) : $b);
            case '*': $a = $this->mpoly($n[1], $atom); $b = $this->mpoly($n[2], $atom); return $a === null || $b === null ? null : self::mMul($a, $b);
            case '/': $a = $this->mpoly($n[1], $atom); $c = self::constOf($n[2]); return $a === null || $c === null || $c[0] === 0 ? null : array_map(fn($x) => RitaArith::op('/', $x, $c), $a);
            case '^': $a = $this->mpoly($n[1], $atom); if ($a === null || $n[2] < 0 || $n[2] > 8) return null; $o = ['0,0' => [1, 1]]; for ($k = 0; $k < $n[2]; $k++) $o = self::mMul($o, $a); return $o;
        }
        return null;
    }

    private static function mAdd(array $a, array $b): array { foreach ($b as $k => $c) $a[$k] = RitaArith::op('+', $a[$k] ?? [0, 1], $c); return array_filter($a, fn($c) => $c[0] !== 0); }

    private static function mMul(array $a, array $b): array
    {
        $o = [];
        foreach ($a as $ka => $ca) foreach ($b as $kb => $cb) {
            $ea = explode(',', $ka); $eb = explode(',', $kb); $k = ((int)$ea[0] + (int)$eb[0]) . ',' . ((int)$ea[1] + (int)$eb[1]);
            $o[$k] = RitaArith::op('+', $o[$k] ?? [0, 1], RitaArith::op('*', $ca, $cb));
        }
        return array_filter($o, fn($c) => $c[0] !== 0);
    }
}
