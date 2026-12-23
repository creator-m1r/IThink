<?php
declare(strict_types=1);

/**
 * Часть решателя уравнений RitaEquation: Уравнения с параметром: куски прямой параметра и ответ «при каких a».
 * Методы класса RitaEquation, вынесенные по смыслу целиком; свойства, константы и вход — в RitaEquation.php.
 */
trait RitaEquationParam
{
    /**
     * L = R с неизвестным x и параметром a: L − R = Σ Cᵢ(a)·xⁱ (Cᵢ — многочлены от a). Строка таблицы по признакам
     * form = param, deg (степень по x): param_constant, param_linear, param_quadratic. Особые значения a — нули
     * старшего коэффициента и дискриминанта (точным решателем); между ними — метод интервалов. Вопрос «при каких a
     * … два корня / один / нет / есть / бесконечно много» — ответ промежутками и точками.
     */
    private function solveParam(array $src, string $text): array
    {
        $this->steps = [];
        $m = $this->mpoly(['-', $src[0], $src[1]], fn($n) => $n[0] === 'v' ? 0 : ($n[0] === 'p' ? 1 : null));
        if ($m === null) throw new RuntimeException('с параметром решаю уравнения-многочлены: x и ' . $this->param . ' только в сумме степеней');
        $C = [];
        foreach ($m as $k => $c) { [$i, $j] = array_map('intval', explode(',', $k)); $C[$i][$j] = $c; }
        $deg = $C === [] ? 0 : max(array_keys($C));
        $P = []; for ($i = 0; $i <= $deg; $i++) { $row = []; for ($j = 0; $j <= max(array_keys($C[$i] ?? [0 => 0])); $j++) $row[$j] = $C[$i][$j] ?? [0, 1]; $P[$i] = self::trim($row ?: [[0, 1]]); }
        $f = ['form' => 'param', 'deg' => self::q([$deg, 1])]; for ($k = 0; $k <= 4; $k++) $f["c{$k}"] = self::q([0, 1]);   // у param коэффициенты — многочлены, в условиях не участвуют
        $algo = null;
        foreach ($this->algos as $a) if ($this->cond((string)$a['recognize'], $f) && preg_match('/transform\s+(param_\w+)/', (string)$a['steps'], $tm)) { $algo = [$a, $tm[1]]; break; }
        if ($algo === null) throw new RuntimeException($deg > 2 ? 'с параметром пока решаю уравнения первой и второй степени по ' . $this->var : 'нет алгоритма для такого уравнения');
        $this->steps[] = $this->eqTextParam($P) . ' — ' . $algo[0]['title'] . ' (параметр ' . $this->param . ')';
        $parts = match ($algo[1]) {
            'param_linear', 'param_constant' => $this->paramLinear($P[1] ?? [[0, 1]], $P[0]),
            'param_quadratic' => $this->paramQuadratic($P[2], $P[1] ?? [[0, 1]], $P[0]),
            default => throw new RuntimeException('неизвестное преобразование: ' . $algo[1]),
        };
        // Вопрос о числе корней — ответ промежутками; иначе — решение кусками.
        $ask = self::askCount($text);
        if ($ask !== null) $this->steps[] = 'по значениям ' . $this->param . ': ' . $this->piecesText($parts);
        $answer = $ask === null ? $this->piecesText($parts) : $this->whereText($parts, $ask);
        return ['ok' => true, 'roots' => [], 'none' => false, 'any' => false, 'algo' => (string)$algo[0]['id'], 'steps' => $this->steps, 'var' => $this->var,
            'form' => 'param', 'param' => ['name' => $this->param, 'parts' => $parts, 'ask' => $ask, 'answer' => $answer]];
    }

    /** Вопрос «при каких a … имеет»: two | one | none | some | inf или null. */
    private static function askCount(string $t): ?string
    {
        $t = mb_strtolower($t);
        if (!preg_match('/при\s+как\w+/u', $t)) return null;
        return match (true) {
            (bool)preg_match('/бесконечно\s+много|любое\s+число|любой/u', $t) => 'inf',
            (bool)preg_match('/(не\s+имеет|нет)\s+(действительных\s+)?корн|не\s+имеет\s+решен/u', $t) => 'none',
            (bool)preg_match('/два\s+(различных\s+|разных\s+)?(действительных\s+)?корн|2\s+корн/u', $t) => 'two',
            (bool)preg_match('/(один|единственн\w+|ровно\s+один|1)\s+(действительн\w+\s+)?(корень|решени)/u', $t) => 'one',
            (bool)preg_match('/(имеет|есть)\s+(хотя\s+бы\s+один\s+)?(действительн\w+\s+)?(корн|корень|решени)/u', $t) => 'some',
            default => null,
        };
    }

    /** Значение многочлена от a в точке (точно, если точка точная). */
    private function atA(array $p, array $a0): array { return $this->evalAt(self::fromPoly($p), $a0); }

    private static function isZero(array $v): bool { return $v['exact'] !== null ? $v['exact'][0] === 0 : abs($v['approx']) < 1e-10; }

    private static function isZeroPoly(array $p): bool { foreach ($p as $c) if ($c[0] !== 0) return false; return true; }

    /** Корни многочлена от a — точным решателем (все действительные), с записью. */
    private function rootsA(array $p): array
    {
        $p = self::trim($p);
        if (count($p) < 2) return [];
        $keep = [$this->steps, $this->var, $this->param];
        $this->var = (string)$this->param; $this->param = null;
        try {
            $res = $this->solveEq(self::fromPoly($p), ['n', [0, 1]], 1);
            $roots = $res['roots'] ?? [];
            // Полнота — сверкой с численным поиском, как у обычных многочленов.
            $xs = self::realRoots(array_map(fn($c) => $c[0] / $c[1], $p));
            $roots = array_values(array_filter($this->uniq($roots), fn($r) => abs($this->residualPoly($p, $r)) < 1e-9));
            usort($roots, fn($x, $y) => $x['approx'] <=> $y['approx']);
            if (count($roots) !== count($xs)) $roots = array_map(fn($x) => self::f($x, self::approxText($x)), $xs);
        } finally { [$this->steps, $this->var, $this->param] = $keep; }
        return $roots;
    }

    private function residualPoly(array $p, array $r): float { $v = 0.0; for ($k = count($p) - 1; $k >= 0; $k--) $v = $v * $r['approx'] + $p[$k][0] / $p[$k][1]; $s = 0.0; for ($k = count($p) - 1; $k >= 0; $k--) $s = $s * abs($r['approx']) + abs($p[$k][0] / $p[$k][1]); return $v / max(1.0, $s); }

    /** Запись многочлена от a без «= 0». */
    private function pa(array $p): string
    {
        $keep = $this->var; $this->var = (string)$this->param;
        try { return substr($this->polyText(self::trim($p)), 0, -4); } finally { $this->var = $keep; }
    }

    private function eqTextParam(array $P): string
    {
        $parts = [];
        for ($i = count($P) - 1; $i >= 0; $i--) {
            if (self::isZeroPoly($P[$i])) continue;
            $c = $this->pa($P[$i]); $xm = $i === 0 ? '' : ($i === 1 ? $this->var : $this->var . '^' . $i);
            $sum = (bool)preg_match('/ [+−] /u', $c);
            $parts[] = $i === 0 ? ($sum ? '(' . $c . ')' : $c) : ($sum ? '(' . $c . ')' . $xm : ($c === '1' ? $xm : ($c === '−1' ? '−' . $xm : $c . $xm)));
        }
        $out = '';
        foreach ($parts as $k => $t) $out .= $k === 0 ? $t : (str_starts_with($t, '−') ? ' − ' . mb_substr($t, 1) : ' + ' . $t);
        return $out . ' = 0';
    }

    /** «(B)/(A)» с сокращением общего множителя. */
    private function fracA(array $num, array $den): string
    {
        $g = self::pgcd($num, $den);
        if (count($g) > 1) { $num = self::pdiv($num, $g); $den = self::pdiv($den, $g); }
        // Знаменатель — число: делим.
        if (count(self::trim($den)) === 1) { $k = self::trim($den)[0]; return $this->pa(array_map(fn($c) => RitaArith::op('/', $c, $k), $num)); }
        $w = fn(string $x) => preg_match('/[ +−]/u', ltrim($x, '−')) ? '(' . $x . ')' : $x;
        return $w($this->pa($num)) . '/' . $w($this->pa($den));
    }

    private static function pdivmod(array $a, array $b): array
    {
        $a = self::trim($a); $b = self::trim($b); $q = array_fill(0, max(1, count($a) - count($b) + 1), [0, 1]);
        while (count($a) >= count($b) && !(count($a) === 1 && $a[0][0] === 0)) {
            $k = count($a) - count($b); $c = RitaArith::op('/', end($a), end($b)); $q[$k] = $c;
            foreach ($b as $i => $bi) $a[$i + $k] = RitaArith::op('-', $a[$i + $k], RitaArith::op('*', $c, $bi));
            array_pop($a); if ($a === []) { $a = [[0, 1]]; break; } $a = self::trim($a);
            if (count($a) < count($b)) break;
        }
        return [self::trim($q), self::trim($a)];
    }

    private static function pdiv(array $a, array $b): array { return self::pdivmod($a, $b)[0]; }

    private static function pgcd(array $a, array $b): array
    {
        $a = self::trim($a); $b = self::trim($b);
        for ($i = 0; $i < 20 && !self::isZeroPoly($b); $i++) { $r = self::pdivmod($a, $b)[1]; $a = $b; $b = $r; }
        return self::trim($a);
    }

    /**
     * Особые точки и промежутки между ними: [{kind: point|interval, a: корень | [от, до], count: 0|1|2|INF, text}].
     */
    private function paramLinear(array $A, array $C0): array
    {
        $B = array_map(fn($c) => [-$c[0], $c[1]], $C0);   // A·x = B
        if (self::isZeroPoly($A)) {
            $this->steps[] = 'при ' . $this->var . ' коэффициент ноль: ' . $this->pa($C0) . ' = 0';
            $zs = $this->rootsA($C0);
            return $this->cut($zs, fn($a0) => self::isZero($this->atA($C0, $a0)) ? [INF, $this->var . ' — любое число'] : [0, 'корней нет'],
                fn() => self::isZeroPoly($C0) ? [INF, $this->var . ' — любое число'] : [0, 'корней нет']);
        }
        $ca = $this->pa($A); $ca = preg_match('/ [+−] /u', $ca) ? '(' . $ca . ')' : $ca;
        $this->steps[] = 'вид ' . $ca . '·' . $this->var . ' = ' . $this->pa($B) . '; особые значения — нули коэффициента при ' . $this->var . ': ' . $this->pa($A) . ' = 0';
        $zs = $this->rootsA($A);
        $xs = $this->var . ' = ' . $this->fracA($B, $A);
        return $this->cut($zs, function (array $a0) use ($B) {
            return self::isZero($this->atA($B, $a0)) ? [INF, '0·' . $this->var . ' = 0 — ' . $this->var . ' любое число'] : [0, '0·' . $this->var . ' = ' . $this->atA($B, $a0)['text'] . ' — корней нет'];
        }, fn() => [1, $xs]);
    }

    private function paramQuadratic(array $A, array $B, array $C): array
    {
        $D = self::trim(self::pAdd(self::pMul($B, $B), array_map(fn($c) => RitaArith::op('*', [-4, 1], $c), self::pMul($A, $C))));
        $this->steps[] = 'дискриминант D = b² − 4ac = ' . $this->pa($D);
        $za = self::isZeroPoly(self::trim($A)) || count(self::trim($A)) === 1 ? [] : $this->rootsA($A);
        if ($za !== []) $this->steps[] = 'старший коэффициент ' . $this->pa($A) . ' = 0 при ' . $this->param . ' = ' . implode(', ', array_map(fn($r) => $r['text'], $za)) . ' — там уравнение линейное';
        $zd = count(self::trim($D)) < 2 ? [] : $this->rootsA($D);
        if ($zd !== []) $this->steps[] = 'D = 0 при ' . $this->param . ' = ' . implode(', ', array_map(fn($r) => $r['text'], $zd));
        $all = array_merge($za, $zd); usort($all, fn($x, $y) => $x['approx'] <=> $y['approx']); $all = $this->uniq($all);
        $xv = $this->var; $negB = $this->pa(array_map(fn($c) => [-$c[0], $c[1]], $B)); $twoA = $this->pa(array_map(fn($c) => RitaArith::op('*', [2, 1], $c), $A));
        $formula = $xv . ' = (' . ($negB === '0' ? '' : $negB . ' ') . '± √(' . $this->pa($D) . '))' . ($twoA === '1' ? '' : '/' . (preg_match('/[ +−]/u', ltrim($twoA, '−')) ? '(' . $twoA . ')' : $twoA));
        return $this->cut($all, function (array $a0) use ($A, $B, $C, $D, $xv) {
            $a = $this->atA($A, $a0); $b = $this->atA($B, $a0); $c = $this->atA($C, $a0);
            if (self::isZero($a)) {
                if (self::isZero($b)) return self::isZero($c) ? [INF, $xv . ' — любое число'] : [0, 'корней нет'];
                return [1, 'уравнение линейное: ' . $xv . ' = ' . self::num(self::num(self::q([0, 1]), '-', $c), '/', $b)['text']];
            }
            $d = $this->atA($D, $a0);
            if (self::isZero($d)) return [1, 'D = 0, один корень ' . $xv . ' = ' . self::num(self::num(self::q([0, 1]), '-', $b), '/', self::num(self::q([2, 1]), '*', $a))['text']];
            return $d['approx'] > 0 ? [2, 'два корня ' . $formula] : [0, 'D < 0 — корней нет'];
        }, function (float $mid) use ($A, $D, $formula) {
            $dv = 0.0; for ($k = count($D) - 1; $k >= 0; $k--) $dv = $dv * $mid + $D[$k][0] / $D[$k][1];
            if (self::isZeroPoly(self::trim($D))) return [1, 'D = 0, один корень'];
            return $dv > 0 ? [2, 'D > 0 — два корня ' . $formula] : [0, 'D < 0 — корней нет'];
        });
    }

    private static function pAdd(array $a, array $b): array { $o = []; for ($k = 0; $k < max(count($a), count($b)); $k++) $o[$k] = RitaArith::op('+', $a[$k] ?? [0, 1], $b[$k] ?? [0, 1]); return $o; }

    private static function pMul(array $a, array $b): array { $o = array_fill(0, count($a) + count($b) - 1, [0, 1]); foreach ($a as $i => $x) foreach ($b as $j => $y) $o[$i + $j] = RitaArith::op('+', $o[$i + $j], RitaArith::op('*', $x, $y)); return $o; }

    /** Прямая параметра, разрезанная особыми точками: в точке — $atPoint(корень), на промежутке — $onInterval(середина). */
    private function cut(array $points, callable $atPoint, callable $onInterval): array
    {
        usort($points, fn($x, $y) => $x['approx'] <=> $y['approx']);
        $out = []; $prev = null;
        foreach (array_merge($points, [null]) as $p) {
            $lo = $prev['approx'] ?? null; $hi = $p['approx'] ?? null;
            $mid = $lo === null && $hi === null ? 0.0 : ($lo === null ? $hi - 1 : ($hi === null ? $lo + 1 : ($lo + $hi) / 2));
            [$n, $t] = $onInterval($mid);
            $out[] = ['kind' => 'interval', 'from' => $prev, 'to' => $p, 'count' => $n, 'text' => $t];
            if ($p !== null) { [$n, $t] = $atPoint($p); $out[] = ['kind' => 'point', 'at' => $p, 'count' => $n, 'text' => $t]; }
            $prev = $p;
        }
        return $out;
    }

    /** «при a < 1: …; при a = 1: …; при a > 1: …» — соседние куски с одним ответом сливаются. */
    private function piecesText(array $parts): string
    {
        $a = (string)$this->param; $seg = []; $out = [];
        foreach ($this->segments($parts, fn($x) => true, true) as [$cond, $text]) $out[] = "при {$cond}: {$text}";
        return str_replace('-', '−', implode('; ', $out));
    }

    /** Ответ на вопрос «при каких a»: объединение подходящих кусков промежутками. */
    private function whereText(array $parts, string $ask): string
    {
        $ok = fn(array $x) => match ($ask) { 'two' => $x['count'] === 2, 'one' => $x['count'] === 1, 'none' => $x['count'] === 0, 'some' => $x['count'] >= 1, 'inf' => $x['count'] === INF };
        $sets = self::unionSets($parts, $ok);
        return $sets === [] ? 'таких значений ' . $this->param . ' нет' : $this->param . ' ∈ ' . implode(' ∪ ', $sets);
    }

    /** Подходящие куски прямой — промежутками и точками: «(−∞; 1)», «[2; 5]», «{3}». */
    private static function unionSets(array $parts, callable $ok): array
    {
        $sets = [];
        $i = 0; $n = count($parts);
        while ($i < $n) {
            if (!$ok($parts[$i])) { $i++; continue; }
            $j = $i; while ($j + 1 < $n && $ok($parts[$j + 1])) $j++;
            $s = $parts[$i]; $e = $parts[$j];
            if ($i === $j && $s['kind'] === 'point') $sets[] = '{' . $s['at']['text'] . '}';
            else {
                $l = $s['kind'] === 'point' ? '[' . $s['at']['text'] : ($s['from'] === null ? '(−∞' : '(' . $s['from']['text']);
                $r = $e['kind'] === 'point' ? $e['at']['text'] . ']' : ($e['to'] === null ? '+∞)' : $e['to']['text'] . ')');
                $sets[] = $l . '; ' . $r;
            }
            $i = $j + 1;
        }
        return array_map(fn($x) => str_replace('-', '−', $x), $sets);
    }

    /** Куски с условием словами; соседние с одинаковым текстом — одним условием. */
    private function segments(array $parts, callable $pick, bool $merge): array
    {
        $a = (string)$this->param; $out = [];
        $i = 0; $n = count($parts);
        while ($i < $n) {
            $j = $i; while ($merge && $j + 1 < $n && $parts[$j + 1]['text'] === $parts[$i]['text']) $j++;
            $s = $parts[$i]; $e = $parts[$j];
            $txt = fn(array $r) => str_replace('-', '−', $r['text']);
            if ($i === $j && $s['kind'] === 'point') $cond = "{$a} = " . $txt($s['at']);
            else {
                $lo = $s['kind'] === 'point' ? [$s['at'], '≤'] : ($s['from'] === null ? null : [$s['from'], '<']);
                $hi = $e['kind'] === 'point' ? [$e['at'], '≤'] : ($e['to'] === null ? null : [$e['to'], '<']);
                $cond = $lo === null && $hi === null ? "любом {$a}" : ($lo === null ? "{$a} {$hi[1]} " . $txt($hi[0]) : ($hi === null ? "{$a} " . ($lo[1] === '<' ? '>' : '≥') . ' ' . $txt($lo[0]) : $txt($lo[0]) . " {$lo[1]} {$a} {$hi[1]} " . $txt($hi[0])));
            }
            // Две области с одним ответом по разные стороны точки — «a ≠ точка».
            $out[] = [$cond, $s['text']];
            $i = $j + 1;
        }
        // Все промежутки с одним ответом — «при a ≠ p₁, a ≠ p₂: …», затем особые точки.
        $iv = array_values(array_filter($parts, fn($x) => $x['kind'] === 'interval'));
        $pt = array_values(array_filter($parts, fn($x) => $x['kind'] === 'point'));
        if ($pt !== [] && count(array_unique(array_map(fn($x) => $x['text'], $iv))) === 1 && !array_filter($pt, fn($x) => $x['text'] === $iv[0]['text'])) {
            $res = [[implode(', ', array_map(fn($x) => "{$a} ≠ " . str_replace('-', '−', $x['at']['text']), $pt)), $iv[0]['text']]];
            foreach ($pt as $x) $res[] = ["{$a} = " . str_replace('-', '−', $x['at']['text']), $x['text']];
            return $res;
        }
        return $out;
    }
}
