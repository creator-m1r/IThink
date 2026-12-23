<?php
declare(strict_types=1);

/**
 * Часть решателя уравнений RitaEquation: Точные числа: дроби, p + q·√m, корни, степени, логарифмы, подстановка и невязка.
 * Методы класса RitaEquation, вынесенные по смыслу целиком; свойства, константы и вход — в RitaEquation.php.
 */
trait RitaEquationNumbers
{
    private function ms(float $t0): float { return round((microtime(true) - $t0) * 1000, 2); }

    private static function q(array $f): array { return ['exact' => $f, 'approx' => $f[0] / $f[1], 'text' => RitaArith::text($f)]; }

    private static function f(float $x, string $text): array { return ['exact' => null, 'approx' => $x, 'text' => $text]; }

    /** Число вида p + q·√m (p, q — дроби, m — целое без квадратов): в нём точны формулы корней квадратного уравнения. */
    private static function s(array $p, array $q, int $m): array
    {
        if ($q[0] === 0 || $m === 1) return self::q($m === 1 ? RitaArith::op('+', $p, $q) : $p);
        $x = $p[0] / $p[1] + $q[0] / $q[1] * sqrt($m);
        // Запись: общий знаменатель — «(a ± b√m)/c», без дроби — «a ± b√m».
        $d = intdiv($p[1] * $q[1], RitaArith::gcd($p[1], $q[1]));
        $a = intdiv($p[0] * $d, $p[1]); $b = intdiv($q[0] * $d, $q[1]);
        $rt = (abs($b) === 1 ? '' : abs($b)) . '√' . $m;
        $t = $a === 0 ? ($b < 0 ? '−' : '') . $rt : $a . ($b < 0 ? ' − ' : ' + ') . $rt;
        if ($d !== 1) $t = ($a === 0 ? $t : "({$t})") . '/' . $d;
        return ['exact' => null, 'approx' => $x, 'text' => str_replace('-', '−', $t), 's' => [$p, $q, $m]];
    }

    /** Вид p + q√m числа (дробь — q = 0) или null. */
    private static function sv(array $a): ?array { return $a['exact'] !== null ? [$a['exact'], [0, 1], 1] : ($a['s'] ?? null); }

    private static function num(array $a, string $op, array $b): array
    {
        if ($a['exact'] !== null && $b['exact'] !== null) return self::q(RitaArith::op($op, $a['exact'], $b['exact']));
        // Точно в виде p + q√m: сложение и вычитание с тем же m, умножение и деление на дробь.
        if (($x = self::sv($a)) !== null && ($y = self::sv($b)) !== null) {
            $m = $x[2] !== 1 ? $x[2] : $y[2];
            if (in_array($op, ['+', '-'], true) && ($x[2] === 1 || $y[2] === 1 || $x[2] === $y[2]))
                return self::s(RitaArith::op($op, $x[0], $y[0]), RitaArith::op($op, $x[1], $y[1]), $m);
            if ($op === '*' && $y[2] === 1) return self::s(RitaArith::op('*', $x[0], $y[0]), RitaArith::op('*', $x[1], $y[0]), $x[2]);
            if ($op === '*' && $x[2] === 1) return self::s(RitaArith::op('*', $y[0], $x[0]), RitaArith::op('*', $y[1], $x[0]), $y[2]);
            if ($op === '/' && $y[2] === 1 && $y[0][0] !== 0) return self::s(RitaArith::op('/', $x[0], $y[0]), RitaArith::op('/', $x[1], $y[0]), $x[2]);
            // Одинаковый корень: (p₁ + q₁√m)(p₂ + q₂√m) = p₁p₂ + q₁q₂m + (p₁q₂ + p₂q₁)√m; деление — на сопряжённое.
            if (in_array($op, ['*', '/'], true) && $y[2] !== 1 && ($x[2] === 1 || $x[2] === $y[2])) {
                $m = $y[2];
                if ($op === '/') {
                    $den = RitaArith::op('-', RitaArith::op('*', $y[0], $y[0]), RitaArith::op('*', RitaArith::op('*', $y[1], $y[1]), [$m, 1]));
                    if ($den[0] === 0) throw new DivisionByZeroError('деление на ноль');
                    $y = [RitaArith::op('/', $y[0], $den), RitaArith::op('/', [-$y[1][0], $y[1][1]], $den), $m];
                }
                return self::s(RitaArith::op('+', RitaArith::op('*', $x[0], $y[0]), RitaArith::op('*', RitaArith::op('*', $x[1], $y[1]), [$m, 1])),
                    RitaArith::op('+', RitaArith::op('*', $x[0], $y[1]), RitaArith::op('*', $x[1], $y[0])), $m);
            }
        }
        $x = match ($op) { '+' => $a['approx'] + $b['approx'], '-' => $a['approx'] - $b['approx'], '*' => $a['approx'] * $b['approx'],
            '/' => $b['approx'] == 0.0 ? throw new DivisionByZeroError('деление на ноль') : $a['approx'] / $b['approx'], '^' => $a['approx'] ** $b['approx'] };
        if ($op === '-' && $a['exact'] === [0, 1]) return self::f(-$b['approx'], '−' . (str_contains($b['text'], ' ') && !preg_match('/^√\([^()]*\)$/u', $b['text']) ? '(' . $b['text'] . ')' : $b['text']));
        $sym = ['+' => ' + ', '-' => ' − ', '*' => '·', '/' => '/', '^' => '^'][$op];
        return self::f($x, '(' . $a['text'] . $sym . $b['text'] . ')');
    }

    /** Корень: из точного квадрата — точно, иначе √ с приближением. */
    private static function sqrtN(array $a): array
    {
        if ($a['approx'] < 0) throw new RangeException('корень из отрицательного');
        if ($a['exact'] !== null) {
            [$n, $d] = $a['exact'];
            $rn = (int)round(sqrt($n)); $rd = (int)round(sqrt($d));
            if ($rn * $rn === $n && $rd * $rd === $d) return self::q(RitaArith::reduce($rn, $rd));
            // √(n/d) = √(n·d)/d = k√m/d, m без квадратов.
            $nd = $n * $d; $k = 1; $m = $nd;
            if ($nd < 1e12) { for ($i = 2; $i * $i <= $m; $i++) while ($m % ($i * $i) === 0) { $m = intdiv($m, $i * $i); $k *= $i; } return self::s([0, 1], RitaArith::reduce($k, $d), $m); }
        }
        return self::f(sqrt($a['approx']), '√' . (preg_match('/^[\d,√]+$/u', $a['text']) ? $a['text'] : '(' . $a['text'] . ')'));
    }

    private function evalAt(array $n, array $x): array
    {
        return match ($n[0]) {
            'n' => self::q($n[1]), 'v' => $x, 'neg' => self::num(self::q([0, 1]), '-', $this->evalAt($n[1], $x)),
            '+', '-', '*', '/' => self::num($this->evalAt($n[1], $x), $n[0], $this->evalAt($n[2], $x)),
            '^' => $this->powN($this->evalAt($n[1], $x), $n[2]),
            'sqrt' => self::sqrtN($this->evalAt($n[1], $x)),
            'abs' => (function (array $v) { return $v['exact'] !== null ? self::q([abs($v['exact'][0]), $v['exact'][1]]) : self::f(abs($v['approx']), '|' . $v['text'] . '|'); })($this->evalAt($n[1], $x)),
            'c' => $this->evalAt(self::fromPoly($n[1]), $x),
            'p' => $this->pval ?? throw new RuntimeException('значение параметра не задано'),
            'e' => self::f(M_E, 'e'),
            'pi' => self::f(M_PI, 'π'),
            'atrig' => (function (array $v, string $fn) {
                $a = $v['approx'];
                if (in_array($fn, ['arcsin', 'arccos'], true) && abs($a) > 1 + 1e-12) throw new RangeException("{$fn} вне [−1; 1]");
                $y = match ($fn) { 'arcsin' => asin(max(-1, min(1, $a))), 'arccos' => acos(max(-1, min(1, $a))), 'arctg' => atan($a), 'arcctg' => M_PI / 2 - atan($a) };
                return self::f($y, $fn . '(' . $v['text'] . ')');
            })($this->evalAt($n[2], $x), $n[1]),
            'trig' => (function (array $v, string $fn) {
                $a = $v['approx'];
                $y = match ($fn) { 'sin' => sin($a), 'cos' => cos($a), 'tg' => abs(cos($a)) < 1e-12 ? throw new DivisionByZeroError('tg не определён') : tan($a),
                    'ctg' => abs(sin($a)) < 1e-12 ? throw new DivisionByZeroError('ctg не определён') : 1 / tan($a) };
                return self::f(abs($y) < 1e-15 ? 0.0 : $y, $fn . '(' . $v['text'] . ')');
            })($this->evalAt($n[2], $x), $n[1]),
            'exp' => self::expN($this->evalAt($n[1], $x), $this->evalAt($n[2], $x)),
            'log' => self::logN($this->evalAt($n[1], $x), $this->evalAt($n[2], $x)),
        };
    }

    /** bᵉ: целый показатель при точном основании — точно, иначе приближённо. */
    private static function expN(array $b, array $e): array
    {
        if ($b['exact'] !== null && $e['exact'] !== null && $e['exact'][1] === 1 && abs($e['exact'][0]) <= 60) {
            $r = [1, 1]; for ($k = 0; $k < abs($e['exact'][0]); $k++) $r = RitaArith::op('*', $r, $b['exact']);
            return self::q($e['exact'][0] < 0 ? RitaArith::op('/', [1, 1], $r) : $r);
        }
        return self::f($b['approx'] ** $e['approx'], $b['text'] . '^(' . $e['text'] . ')');
    }

    /** log_b v: v ≤ 0 — вне области определения; v — целая степень b — точно. */
    private static function logN(array $b, array $v): array
    {
        if ($v['approx'] <= 0) throw new RangeException('логарифм неположительного числа');
        if ($b['exact'] !== null && $v['exact'] !== null) foreach ([$b['exact'], RitaArith::op('/', [1, 1], $b['exact'])] as $sgn => $base) {
            // Целые степени основания (и обратного), пока числа помещаются в целые: совпала — логарифм точный.
            $r = [1, 1];
            for ($k = 0; $k <= 62; $k++) {
                if ($r === $v['exact']) return self::q([$sgn ? -$k : $k, 1]);
                $n = $r[0] * $base[0]; $d = $r[1] * $base[1];
                if (!is_int($n) || !is_int($d) || abs($n) > 1e15 || $d > 1e15) break;
                $r = RitaArith::reduce($n, $d);
            }
        }
        return self::f(log($v['approx']) / log($b['approx']), ($b['text'] === 'e' ? 'ln' : 'log_' . $b['text']) . '(' . $v['text'] . ')');
    }

    /** Значение выражения без переменной — дробь или null (корень, логарифм). */
    private static function constOf(array $n): ?array
    {
        return match ($n[0]) {
            'n' => $n[1], 'neg' => ($a = self::constOf($n[1])) === null ? null : [-$a[0], $a[1]],
            '+', '-', '*' => ($a = self::constOf($n[1])) === null || ($b = self::constOf($n[2])) === null ? null : RitaArith::op($n[0], $a, $b),
            '/' => ($a = self::constOf($n[1])) === null || ($b = self::constOf($n[2])) === null || $b[0] === 0 ? null : RitaArith::op('/', $a, $b),
            '^' => ($a = self::constOf($n[1])) === null || ($a[0] === 0 && $n[2] < 0) ? null : (function () use ($a, $n) { $r = [1, 1]; for ($k = 0; $k < abs($n[2]); $k++) $r = RitaArith::op('*', $r, $a); return $n[2] < 0 ? RitaArith::op('/', [1, 1], $r) : $r; })(),
            default => null,
        };
    }

    private function powN(array $a, int $e): array
    {
        $r = self::q([1, 1]);
        for ($k = 0; $k < abs($e); $k++) $r = self::num($r, '*', $a);
        return $e < 0 ? self::num(self::q([1, 1]), '/', $r) : $r;
    }

    /** Невязка равенства при этом значении: 0 — точно (дроби), иначе относительная; null — не вычисляется (деление на
     *  ноль, корень из отрицательного) — значение не подходит. */
    private function residual(array $L, array $R, array $x): ?float
    {
        try { $l = $this->evalAt($L, $x); $r = $this->evalAt($R, $x); } catch (Throwable) { return null; }
        if ($l['exact'] !== null && $r['exact'] !== null) return $l['exact'] === $r['exact'] ? 0.0 : INF;
        return abs($l['approx'] - $r['approx']) / max(1.0, abs($l['approx']), abs($r['approx']));
    }

    private function uniq(array $roots): array
    {
        $out = [];
        foreach ($roots as $r) {
            $dup = false;
            foreach ($out as $o) {
                if (isset($r['fam']) !== isset($o['fam'])) continue;
                if (!isset($r['fam'])) { if (abs($o['approx'] - $r['approx']) < 1e-12) { $dup = true; break; } continue; }
                // Серии совпадают: тот же период и начала отличаются на целое число периодов.
                $T = $r['fam']['T'][0] / $r['fam']['T'][1] * M_PI;
                if ($o['fam']['T'] === $r['fam']['T'] && abs(fmod(fmod($o['approx'] - $r['approx'], $T) + $T, $T)) < 1e-9 || abs(fmod(fmod($o['approx'] - $r['approx'], $T) + $T, $T) - $T) < 1e-9 && $o['fam']['T'] === $r['fam']['T']) { $dup = true; break; }
            }
            if (!$dup) $out[] = $r;
        }
        return $out;
    }
}
