<?php
declare(strict_types=1);

/**
 * Часть решателя уравнений RitaEquation: Тригонометрические уравнения: многочлен от функции, однородные, серии корней.
 * Методы класса RitaEquation, вынесенные по смыслу целиком; свойства, константы и вход — в RitaEquation.php.
 */
trait RitaEquationTrig
{
    /**
     * Тригонометрическое уравнение от одного линейного аргумента u = a·x + b. Многочлен от одной функции — замена t;
     * sin и cos, одна только в чётных степенях, — sin² = 1 − cos²; однородное a·sinᵈ + … + c·cosᵈ = 0 — деление на cosᵈ
     * (cos u = 0 — корень, только если нет чистого sinᵈ), tg; простейшее fn(u) = c — серии по таблице углов.
     */
    private function trig(array $L, array $R): array
    {
        $E = ['-', $L, $R];
        $nodes = []; $this->collect($E, 'trig', $nodes);
        $arg = null; $fns = [];
        foreach ($nodes as $n) {
            if ($arg !== null && $n[2] !== $arg) throw new RuntimeException('trig: функции разных аргументов (' . $this->show($arg) . ' и ' . $this->show($n[2]) . ')');
            $arg = $n[2]; $fns[$n[1]] = true;
        }
        // u = a·x + b, b = q·π + r (sin(x − π/4)).
        $lin = $arg === null ? null : self::piLinear($arg);
        if ($lin === null || $lin['x'][0] === 0) throw new RuntimeException('trig: аргумент не линейный');
        $u = ['a' => $lin['x'], 'b' => $lin['c'], 'bpi' => $lin['pi'], 'text' => $this->show($arg)];
        $fns = array_keys($fns); sort($fns);
        if (count($fns) === 1) {
            $m = $this->mpoly($E, fn($n) => $n[0] === 'trig' ? 0 : null);
            if ($m !== null) return $this->trigPoly($fns[0], $m, $u, 0);
            // Коэффициенты с корнем, π (sin 2x = √3/2): линейно по функции — A·t + B = 0, t = −B/A точно (p + q√m).
            $at = function (int $k) use ($E) { $n = $this->replaceTrig($E, ['n', [$k, 1]]); return $this->dependsOnVar($n) ? null : $this->evalAt($n, self::q([0, 1])); };
            try { $e0 = $at(0); $e1 = $at(1); $e2 = $at(2); } catch (Throwable) { $e0 = null; }
            if ($e0 === null || $e1 === null || $e2 === null) throw new RuntimeException('trig: не многочлен от ' . $fns[0]);
            $A = self::num($e1, '-', $e0);
            if (abs($A['approx']) < 1e-12 || abs($e2['approx'] - (2 * $A['approx'] + $e0['approx'])) > 1e-9 * max(1, abs($e2['approx']))) throw new RuntimeException('trig: не многочлен от ' . $fns[0]);
            $c = self::num(self::num(self::q([0, 1]), '-', $e0), '/', $A);
            return [[null, null, null, $this->series($fns[0], $c, $u)]];
        }
        if ($fns !== ['cos', 'sin']) throw new RuntimeException('trig: сочетание ' . implode(' и ', $fns) . ' пока не умею');
        $m = $this->mpoly($E, fn($n) => $n[0] === 'trig' ? ($n[1] === 'sin' ? 0 : 1) : null);
        if ($m === null) {
            // a·sin u + b·cos u = 0 с корнем в коэффициентах: значения при (sin, cos) = (0,0), (1,0), (0,1), (1,1).
            $at = function (int $sv, int $cv) use ($E) {
                $n = $this->replaceTrig($E, null, ['sin' => ['n', [$sv, 1]], 'cos' => ['n', [$cv, 1]]]);
                return $this->dependsOnVar($n) ? null : $this->evalAt($n, self::q([0, 1]));
            };
            try { $z = $at(0, 0); $A = $at(1, 0); $B = $at(0, 1); $AB = $at(1, 1); } catch (Throwable) { $z = null; }
            if ($z === null || $A === null || $B === null || $AB === null || abs($z['approx']) > 1e-12 || abs($AB['approx'] - $A['approx'] - $B['approx']) > 1e-9)
                throw new RuntimeException('trig: не многочлен от sin и cos');
            if (abs($A['approx']) < 1e-12) return [[null, null, null, $this->series('cos', self::q([0, 1]), $u)]];
            $this->steps[] = 'однородное первой степени: делю на cos(' . $u['text'] . ') ≠ 0 — tg(' . $u['text'] . ') = −b/a';
            return [[null, null, null, $this->series('tg', self::num(self::num(self::q([0, 1]), '-', $B), '/', $A), $u)]];
        }
        // Одна функция только в чётных степенях — основное тождество sin² + cos² = 1.
        foreach ([[0, 'cos', 1], [1, 'sin', 0]] as [$even, $fn, $keep]) {
            if (array_filter(array_keys($m), fn($k) => explode(',', $k)[$even] % 2 === 1)) continue;
            $one = [];
            foreach ($m as $k => $c) {
                $e = array_map('intval', explode(',', $k));
                $term = ['0,0' => $c];
                for ($i = 0; $i < $e[$even] / 2; $i++) $term = self::mMul($term, ['0,0' => [1, 1], ($keep === 1 ? '0,2' : '2,0') => [-1, 1]]);
                $shift = $keep === 1 ? '0,' . $e[1] : $e[0] . ',0';
                $term = self::mMul($term, [$shift => [1, 1]]);
                $one = self::mAdd($one, $term);
            }
            $this->steps[] = 'основное тождество: ' . ($even === 0 ? 'sin² = 1 − cos²' : 'cos² = 1 − sin²') . ' — уравнение от одной функции ' . $fn;
            $single = [];
            foreach ($one as $k => $c) { $e = array_map('intval', explode(',', $k)); $single['0,' . $e[$keep]] = RitaArith::op('+', $single['0,' . $e[$keep]] ?? [0, 1], $c); }
            return $this->trigPoly($fn, $single, $u, 1);
        }
        return $this->trigHomogeneous($m, $u);
    }

    /** Многочлен от одной функции fn(u): замена t = fn(u), затем серии fn(u) = t. */
    private function trigPoly(string $fn, array $m, array $u, int $pos): array
    {
        $p = [];
        foreach ($m as $k => $c) { $i = (int)explode(',', $k)[$pos]; $p[$i] = RitaArith::op('+', $p[$i] ?? [0, 1], $c); }
        $deg = max(array_keys($p)); $q = [];
        for ($i = 0; $i <= $deg; $i++) $q[$i] = $p[$i] ?? [0, 1];
        $q = self::trim($q);
        if (count($q) < 2) throw new RuntimeException('trig: функция сократилась');
        $tv = $fn . '(' . $u['text'] . ')';
        if (count($q) > 2) $this->steps[] = 'замена t = ' . $tv . ': ' . str_replace($this->var, 't', $this->polyText($q));
        $back = fn(array $t): array => $this->series($fn, $t, $u);
        return [[self::fromPoly($q), ['n', [0, 1]], $back]];
    }

    /** Однородное от sin и cos: деление на cosᵈ даёт многочлен от tg; cos u = 0 — серия, если чистого sinᵈ нет. */
    private function trigHomogeneous(array $m, array $u): array
    {
        $deg = array_unique(array_map(fn($k) => array_sum(array_map('intval', explode(',', $k))), array_keys(array_filter($m, fn($c) => $c[0] !== 0))));
        // a·sin² + b·sin·cos + c·cos² = k: k = k·(sin² + cos²) — однородное второй степени.
        if (count($deg) === 2 && in_array(0, $deg, true) && in_array(2, $deg, true)) {
            $k = $m['0,0']; unset($m['0,0']);
            $m = self::mAdd($m, ['2,0' => $k, '0,2' => $k]);
            $this->steps[] = 'число ' . RitaArith::text($k) . ' = ' . RitaArith::text($k) . '·(sin² + cos²) — однородное второй степени';
            $deg = [2];
        }
        // a·sin u + b·cos u = c — вспомогательный угол: √(a² + b²)·sin(u + φ) = c, tg φ = b/a (φ — табличный).
        if (count($deg) === 2 && in_array(0, $deg, true) && in_array(1, $deg, true) && count($m) <= 3) {
            $a = $m['1,0'] ?? [0, 1]; $b = $m['0,1'] ?? [0, 1]; $c = [-($m['0,0'] ?? [0, 1])[0], ($m['0,0'] ?? [0, 1])[1]];
            if ($a[0] !== 0 && $b[0] !== 0) {
                $phi = self::tableAngle(self::ATAN, self::q(RitaArith::op('/', $b, $a)));
                if ($phi !== null) {
                    if ($a[0] < 0) $phi = RitaArith::op('+', $phi, [1, 1]);
                    $Rr = self::sqrtN(self::q(RitaArith::op('+', RitaArith::op('*', $a, $a), RitaArith::op('*', $b, $b))));
                    $pt = self::piText($phi);
                    $this->steps[] = 'вспомогательный угол: ' . $Rr['text'] . '·sin(' . $u['text'] . ' + φ) = ' . RitaArith::text($c) . ', φ = ' . $pt;
                    $u2 = $u; $u2['bpi'] = RitaArith::op('+', $u['bpi'] ?? [0, 1], $phi); $u2['text'] = $u['text'] . (str_starts_with($pt, '−') ? ' − ' . mb_substr($pt, 1) : ' + ' . $pt);
                    return [[null, null, null, $this->series('sin', self::num(self::q($c), '/', $Rr), $u2)]];
                }
            }
        }
        if (count($deg) !== 1 || reset($deg) === 0) throw new RuntimeException('trig: sin и cos вместе, не однородное — пока не умею');
        $d = reset($deg); $out = [];
        while ($d > 0 && (($m[$d . ',0'] ?? [0, 1])[0] === 0)) {
            // Нет чистого sinᵈ — cos u выносится: cos u = 0 — серия корней.
            $this->steps[] = 'cos(' . $u['text'] . ') — общий множитель: cos(' . $u['text'] . ') = 0';
            foreach ($this->series('cos', self::q([0, 1]), $u) as $r) $out[] = [null, null, $r];
            $m2 = []; foreach ($m as $k => $c) { $e = array_map('intval', explode(',', $k)); if ($c[0] !== 0) $m2[$e[0] . ',' . ($e[1] - 1)] = $c; }
            $m = $m2; $d--;
        }
        if ($d === 0) return $out;
        $p = []; for ($i = 0; $i <= $d; $i++) $p[$i] = $m[$i . ',' . ($d - $i)] ?? [0, 1];
        $this->steps[] = 'однородное степени ' . $d . ': делю на cos' . ($d > 1 ? '^' . $d : '') . '(' . $u['text'] . ') ≠ 0, t = tg(' . $u['text'] . '): ' . str_replace($this->var, 't', $this->polyText(self::trim($p)));
        $out[] = [self::fromPoly(self::trim($p)), ['n', [0, 1]], fn(array $t): array => $this->series('tg', $t, $u)];
        return $out;
    }

    /** Дерево, где каждая тригонометрическая функция заменена узлом $to. */
    private function replaceTrig(array $n, ?array $to, array $byFn = []): array
    {
        if ($n[0] === 'trig') return $byFn[$n[1]] ?? $to ?? $n;
        foreach ($n as $k => $c) if ($k > 0 && is_array($c) && isset($c[0]) && is_string($c[0])) $n[$k] = $this->replaceTrig($c, $to, $byFn);
        return $n;
    }

    /** a·x + q·π + r — {x, pi, c} дробями или null. */
    private static function piLinear(array $n): ?array
    {
        $z = ['x' => [0, 1], 'pi' => [0, 1], 'c' => [0, 1]];
        $map = static fn(array $a, callable $f) => array_map($f, $a);
        switch ($n[0]) {
            case 'n': return ['c' => $n[1]] + $z;
            case 'v': return ['x' => [1, 1]] + $z;
            case 'pi': return ['pi' => [1, 1]] + $z;
            case 'neg': $a = self::piLinear($n[1]); return $a === null ? null : $map($a, fn($c) => [-$c[0], $c[1]]);
            case '+': case '-':
                $a = self::piLinear($n[1]); $b = self::piLinear($n[2]);
                return $a === null || $b === null ? null : ['x' => RitaArith::op($n[0], $a['x'], $b['x']), 'pi' => RitaArith::op($n[0], $a['pi'], $b['pi']), 'c' => RitaArith::op($n[0], $a['c'], $b['c'])];
            case '*':
                $a = self::piLinear($n[1]); $b = self::piLinear($n[2]); if ($a === null || $b === null) return null;
                // Одна из сторон — чистое число.
                if ($a['x'][0] === 0 && $a['pi'][0] === 0) return $map($b, fn($c) => RitaArith::op('*', $c, $a['c']));
                if ($b['x'][0] === 0 && $b['pi'][0] === 0) return $map($a, fn($c) => RitaArith::op('*', $c, $b['c']));
                return null;
            case '/':
                $a = self::piLinear($n[1]); $k = self::constOf($n[2]);
                return $a === null || $k === null || $k[0] === 0 ? null : $map($a, fn($c) => RitaArith::op('/', $c, $k));
        }
        return null;
    }

    /** Угол по таблице: доля π или null (значение не табличное или приближённое). */
    private static function tableAngle(array $table, array $c): ?array
    {
        if ($c['exact'] === null && !isset($c['s'])) return null;
        foreach ($table as [$v, $q]) {
            if (abs($c['approx'] - $v) < 1e-12) return $q;
            if (abs($c['approx'] + $v) < 1e-12) return [-$q[0], $q[1]];
        }
        return null;
    }

    /** Серии корней fn(u) = c, u = a·x + b → x = α + T·n. */
    private function series(string $fn, array $c, array $u): array
    {
        $v = $c['approx']; $ct = str_replace('-', '−', $c['text']);
        $abst = ltrim($ct, '−');   // нечётные arcsin, arctg: arcsin(−a) = −arcsin(a)
        if (in_array($fn, ['sin', 'cos'], true) && abs($v) > 1 + 1e-12) { $this->steps[] = "{$fn}({$u['text']}) = {$ct} — |{$ct}| > 1, {$fn} таких значений не принимает"; return []; }
        $A = static fn(array $q, ?array $w = null) => ['q' => $q, 'w' => $w];   // угол: q·π + w
        $neg = static fn(array $a) => ['q' => [-$a['q'][0], $a['q'][1]], 'w' => $a['w'] === null ? null : ['approx' => -$a['w']['approx'], 'text' => '−' . $a['w']['text']]];
        $piMinus = static fn(array $a) => ['q' => RitaArith::op('-', [1, 1], $a['q']), 'w' => $a['w'] === null ? null : ['approx' => -$a['w']['approx'], 'text' => '−' . $a['w']['text']]];
        $set = [];
        switch ($fn) {
            case 'sin':
                if (abs($v) < 1e-15) { $set = [[$A([0, 1]), [1, 1]]]; break; }
                if (abs(abs($v) - 1) < 1e-15) { $set = [[$A([$v > 0 ? 1 : -1, 2]), [2, 1]]]; break; }
                $q = self::tableAngle(self::ASIN, $c); $al = $q !== null ? $A($q) : $A([0, 1], ['approx' => asin($v), 'text' => ($v < 0 ? '−' : '') . "arcsin({$abst})"]);
                $set = [[$al, [2, 1]], [$piMinus($al), [2, 1]]]; break;
            case 'cos':
                if (abs($v) < 1e-15) { $set = [[$A([1, 2]), [1, 1]]]; break; }
                if (abs(abs($v) - 1) < 1e-15) { $set = [[$A($v > 0 ? [0, 1] : [1, 1]), [2, 1]]]; break; }
                $q = self::tableAngle(self::ASIN, $c); $al = $q !== null ? $A(RitaArith::op('-', [1, 2], $q)) : $A([0, 1], ['approx' => acos($v), 'text' => "arccos({$ct})"]);
                $set = [[$al, [2, 1]], [$neg($al), [2, 1]]]; break;
            case 'tg':
                $q = self::tableAngle(self::ATAN, $c); $set = [[$q !== null ? $A($q) : $A([0, 1], ['approx' => atan($v), 'text' => ($v < 0 ? '−' : '') . "arctg({$abst})"]), [1, 1]]]; break;
            case 'ctg':
                $q = abs($v) < 1e-15 ? [0, 1] : self::tableAngle(self::ATAN, $c);
                $set = [[$q !== null ? $A(RitaArith::op('-', [1, 2], $q)) : $A([0, 1], ['approx' => M_PI / 2 - atan($v), 'text' => "arcctg({$ct})"]), [1, 1]]]; break;
        }
        $out = [];
        foreach ($set as [$al, $P]) {
            // x = (α − b)/a, период T = P/|a| (в долях π).
            $a = $u['a']; $q = RitaArith::op('/', RitaArith::op('-', $al['q'], $u['bpi'] ?? [0, 1]), $a); $r = RitaArith::op('/', [-$u['b'][0], $u['b'][1]], $a);
            $w = $al['w'] === null ? null : ['approx' => $al['w']['approx'] / ($a[0] / $a[1]), 'text' => $a === [1, 1] ? $al['w']['text'] : ($a === [-1, 1] ? '−' . $al['w']['text'] : $al['w']['text'] . '/' . RitaArith::text($a))];
            $T = RitaArith::op('/', $P, [abs($a[0]), $a[1]]);
            $base = $q[0] / $q[1] * M_PI + $r[0] / $r[1] + ($w['approx'] ?? 0.0);
            $out[] = ['exact' => null, 'approx' => $base, 'text' => self::seriesText($q, $r, $w, $T), 'fam' => ['q' => $q, 'r' => $r, 'w' => $w, 'T' => $T]];
        }
        $this->steps[] = "{$fn}({$u['text']}) = {$ct} → " . implode('; ', array_map(fn($x) => $this->var . ' = ' . $x['text'], $out));
        return $out;
    }

    /** Доля π словами: «π/4», «−3π/2». */
    private static function piText(array $f, string $tail = ''): string
    {
        [$n, $d] = $f; $num = abs($n) === 1 ? '' : (string)abs($n);
        return ($n < 0 ? '−' : '') . $num . 'π' . $tail . ($d === 1 ? '' : '/' . $d);
    }

    /** «π/6 + 2πn», «−π/2 + πn/2», «arcsin(1/3) + 2πn». */
    private static function seriesText(array $q, array $r, ?array $w, array $T): string
    {
        $parts = [];
        $pi = static fn(array $f, string $tail = ''): string => self::piText($f, $tail);
        if ($q[0] !== 0) $parts[] = $pi($q);
        if ($r[0] !== 0) $parts[] = str_replace('-', '−', RitaArith::text($r));
        if ($w !== null) $parts[] = $w['text'];
        $base = '';
        foreach ($parts as $k => $p) $base .= $k === 0 ? $p : (str_starts_with($p, '−') ? ' − ' . mb_substr($p, 1) : ' + ' . $p);
        $per = $pi($T, 'n');
        return $base === '' ? $per : $base . ' + ' . $per;
    }
}
