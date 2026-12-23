<?php
declare(strict_types=1);

/**
 * Часть решателя уравнений RitaEquation: Ход решения по таблице алгоритмов: узнавание, шаги, преобразования, замены, корни многочлена.
 * Методы класса RitaEquation, вынесенные по смыслу целиком; свойства, константы и вход — в RitaEquation.php.
 */
trait RitaEquationAlgo
{
    /** → {roots, none, any, algo} или null (нет подходящего алгоритма) */
    private function solveEq(array $L, array $R, int $depth): ?array
    {
        if ($depth > self::MAX_DEPTH) throw new RangeException('слишком глубокое преобразование');
        $f = $this->features($L, $R);
        $eqText = isset($f['p']) ? $this->polyText($f['p']) : $this->show($L) . ' = ' . $this->show($R);
        foreach ($this->algos as $a) {
            if (!$this->cond((string)$a['recognize'], $f)) continue;
            $this->steps[] = ($depth ? 'решаю ' : '') . $eqText . ' — ' . $a['title'];
            $this->trace?->step('think', 'equation.algo@1', (string)$a['id']);
            return $this->run($a, $L, $R, $f, $depth, $eqText) + ['algo' => (string)$a['id']];
        }
        return null;
    }

    private function run(array $algo, array $L, array $R, array $f, int $depth, string $eqText): array
    {
        $vals = $f; $roots = []; $none = false; $any = false;
        $lines = preg_split('/\R|;\s*(?=(?:let|if|root|none|any|say|transform|stop)\b)/u', (string)$algo['steps']) ?: [];
        foreach ($lines as $line) {
            $line = trim($line); if ($line === '' || str_starts_with($line, '#')) continue;
            $r = $this->exec($line, $vals, $roots, $none, $any, $L, $R, $f, $depth, $eqText);
            if ($r === 'stop' || $none || $any) break;
        }
        return ['roots' => $roots, 'none' => $none, 'any' => $any];
    }

    /** Один шаг. → 'stop' | null */
    private function exec(string $line, array &$vals, array &$roots, bool &$none, bool &$any, array $L, array $R, array $f, int $depth, string $eqText): ?string
    {
        if (preg_match('/^if\s+(.+?)\s*->\s*(.+)$/u', $line, $m)) {
            return $this->cond($m[1], $vals) ? $this->exec(trim($m[2]), $vals, $roots, $none, $any, $L, $R, $f, $depth, $eqText) : null;
        }
        if (preg_match('/^let\s+([a-zA-Z_]\w*)\s*=\s*(.+)$/u', $line, $m)) { $vals[$m[1]] = $this->expr($m[2], $vals); return null; }
        if (preg_match('/^root\s+(.+)$/u', $line, $m)) { $roots[] = $this->expr($m[1], $vals); return null; }
        if (preg_match('/^none\b\s*(.*)$/u', $line, $m)) { $none = true; if ($m[1] !== '') $this->steps[] = $this->fill($m[1], $vals, $eqText); return 'stop'; }
        if (preg_match('/^any\b\s*(.*)$/u', $line, $m)) { $any = true; if ($m[1] !== '') $this->steps[] = $this->fill($m[1], $vals, $eqText); return 'stop'; }
        if (preg_match('/^say\s+(.+)$/u', $line, $m)) { $this->steps[] = $this->fill($m[1], $vals, $eqText); return null; }
        if ($line === 'stop') return 'stop';
        if (preg_match('/^transform\s+(\w+)$/u', $line, $m)) {
            foreach ($this->transform($m[1], $L, $R, $f) as $tr) {
                [$l2, $r2, $map] = $tr;
                if (isset($tr[3])) { foreach ($tr[3] as $x) $roots[] = $x; continue; }   // готовые серии
                if ($l2 === null) { foreach (isset($map['approx']) ? [$map] : [] as $x) $roots[] = $x; continue; }
                // После замены уравнение — от t: так и пишется в ходе решения.
                $own = $this->var;
                if (in_array($m[1], ['substitute_square', 'exp_substitute', 'trig'], true)) $this->var = 't';
                try { $sub = $this->solveEq($l2, $r2, $depth + 1); } finally { $this->var = $own; }
                if ($sub === null) throw new RuntimeException('после преобразования «' . $m[1] . '» нет алгоритма');
                // «Любое» после неравносильного преобразования (модуль, квадрат, знаменатели) — не ответ: решение там —
                // промежуток или всё, кроме нулей знаменателя (|x| = x, x/x = 1). Только вынесение x равносильно.
                if ($sub['any']) { if ($map === null && $m[1] === 'factor_x') { $any = true; return 'stop'; } throw new RuntimeException('решение — промежуток, а не отдельные корни'); }
                foreach ($sub['roots'] as $t) foreach ($map ? $map($t) : [$t] as $x) $roots[] = $x;
            }
            if ($roots === []) $none = true;
            return 'stop';
        }
        throw new RuntimeException("неизвестный шаг алгоритма: {$line}");
    }

    /**
     * Преобразования — уравнения, которые нужно решить, и как вернуть их корни к исходной переменной.
     * → list<[L, R, ?callable(root): list<root>]>; [null, null, корень] — готовый корень (численно)
     */
    private function transform(string $name, array $L, array $R, array $f): array
    {
        switch ($name) {
            case 'factor_x':
                // c0 = 0: x·(…) = 0 → x = 0 и уравнение степенью ниже.
                $p = $f['p'] ?? throw new RuntimeException('factor_x — только для многочлена');
                if ($p[0][0] !== 0) throw new RuntimeException('factor_x: свободный член не ноль');
                $this->steps[] = 'выношу ' . $this->var . ' за скобки: ' . $this->var . ' = 0 или ' . $this->polyText(array_slice($p, 1));
                return [[['v'], ['n', [0, 1]], null], [self::fromPoly(array_slice($p, 1)), ['n', [0, 1]], null]];
            case 'substitute_square':
                // Чётные степени: t = x², уравнение в t; затем x = ±√t для t ≥ 0.
                $p = $f['p'] ?? throw new RuntimeException('substitute_square — только для многочлена');
                $q = [];
                foreach ($p as $k => $c) { if ($k % 2 === 1 && $c[0] !== 0) throw new RuntimeException('substitute_square: есть нечётная степень'); if ($k % 2 === 0) $q[$k / 2] = $c; }
                $this->steps[] = 'замена t = ' . $this->var . '^2: ' . str_replace($this->var, 't', $this->polyText(self::trim($q)));
                $back = function (array $t): array {
                    if ($t['approx'] < 0) { $this->steps[] = 't = ' . $t['text'] . ' < 0 — ' . $this->var . '^2 не может быть отрицательным'; return []; }
                    $s = self::sqrtN($t);
                    $this->steps[] = $this->var . '^2 = ' . $t['text'] . ' → ' . $this->var . ' = ±' . $s['text'];
                    return $s['approx'] == 0.0 ? [$s] : [$s, self::num(self::q([0, 1]), '-', $s)];
                };
                return [[self::fromPoly(self::trim($q)), ['n', [0, 1]], $back]];
            case 'rational_root':
                // Рациональный корень r = ±p/q (p — делитель свободного члена, q — старшего, после приведения к целым);
                // деление на (x − r) схемой Горнера: x = r и уравнение степенью ниже.
                $p = $f['p'] ?? throw new RuntimeException('rational_root — только для многочлена');
                $l = 1; foreach ($p as $c) $l = intdiv($l * $c[1], RitaArith::gcd($l, $c[1]));
                $ints = array_map(fn($c) => intdiv($c[0] * $l, $c[1]), $p);
                $a0 = abs($ints[0]); $an = abs(end($ints));
                if ($a0 === 0) throw new RuntimeException('rational_root: свободный член ноль — сначала factor_x');
                $divs = fn(int $n) => array_values(array_filter(range(1, min($n, 100000)), fn($k) => $n % $k === 0));
                foreach ($divs($a0) as $num) foreach ($divs($an) as $den) foreach ([1, -1] as $sg) {
                    $r = RitaArith::reduce($sg * $num, $den);
                    $acc = [0, 1]; $q = [];
                    for ($k = count($p) - 1; $k >= 0; $k--) { $acc = RitaArith::op('+', RitaArith::op('*', $acc, $r), $p[$k]); $q[] = $acc; }
                    if (end($q)[0] !== 0) continue;   // остаток не ноль — не корень
                    array_pop($q); $q = array_reverse($q);
                    $this->steps[] = 'корень подбором среди делителей: ' . $this->var . ' = ' . RitaArith::text($r) . '; делю на (' . $this->var . ' − ' . RitaArith::text($r) . '): ' . $this->polyText($q);
                    return [[['v'], ['n', $r], null], [self::fromPoly($q), ['n', [0, 1]], null]];
                }
                $this->steps[] = 'рациональных корней нет — ищу корни численно';
                return $this->transform('numeric', $L, $R, $f);
            case 'numeric':
                $p = $f['p'] ?? throw new RuntimeException('numeric — только для многочлена');
                $xs = self::realRoots(array_map(fn($c) => $c[0] / $c[1], self::trim($p)));
                $this->steps[] = $xs ? 'корни численно: ' . $this->var . ' ≈ ' . implode(', ', array_map(fn($x) => self::approxText($x), $xs)) : 'действительных корней нет (многочлен не меняет знака)';
                // Готовые корни; корень, который на деле дробь с малым знаменателем (точная подстановка — ноль), — точно.
                return array_map(function (float $x) use ($p) {
                    for ($den = 1; $den <= 12; $den++) {
                        $r = RitaArith::reduce((int)round($x * $den), $den);
                        $acc = [0, 1]; for ($k = count($p) - 1; $k >= 0; $k--) $acc = RitaArith::op('+', RitaArith::op('*', $acc, $r), $p[$k]);
                        if ($acc[0] === 0) return [null, null, self::q($r)];
                    }
                    return [null, null, self::f($x, self::approxText($x))];
                }, $xs);
            case 'abs_split':
                // |A| = B → A = B или A = −B (при B ≥ 0 — проверка подстановкой отбросит лишнее).
                [$A, $B] = $this->isolate('abs', $L, $R);
                $this->steps[] = 'модуль: ' . $this->show($A) . ' = ' . $this->show($B) . ' или ' . $this->show($A) . ' = −(' . $this->show($B) . ')';
                return [[$A, $B, null], [$A, ['neg', $B], null]];
            case 'square':
                // √A = B → A = B² (посторонние корни уберёт проверка подстановкой).
                [$A, $B] = $this->isolate('sqrt', $L, $R);
                $this->steps[] = 'возвожу обе части в квадрат: ' . $this->show($A) . ' = (' . $this->show($B) . ')^2';
                return [[$A, ['^', $B, 2], null]];
            case 'exp_substitute':
                return $this->expSubstitute($L, $R);
            case 'log_unfold':
                return $this->logUnfold($L, $R);
            case 'trig':
                return $this->trig($L, $R);
            case 'clear_denominators':
                // Умножить обе части на произведение знаменателей с переменной (их нули уберёт проверка подстановкой).
                $den = $this->denominators(['-', $L, $R]);
                if ($den === []) throw new RuntimeException('clear_denominators: знаменателей с переменной нет');
                $prod = array_reduce($den, fn($a, $d) => $a === null ? $d : ['*', $a, $d], null);
                $this->steps[] = 'умножаю обе части на ' . $this->show($prod) . ' (он не равен нулю)';
                return [[$this->mulOut(['-', $L, $R], $prod), ['n', [0, 1]], null]];
        }
        throw new RuntimeException("неизвестное преобразование: {$name}");
    }

    /** Все действительные корни многочлена (коэффициенты по степеням): между соседними корнями производной он монотонен —
     *  на отрезке со сменой знака ровно один корень (деление пополам, затем Ньютон); кратный — в корне производной. */
    private static function realRoots(array $a): array
    {
        while (count($a) > 1 && end($a) == 0.0) array_pop($a);
        if (count($a) > 1 && $a[0] == 0.0) {   // множитель x — корень 0 точно, дальше без него (иначе 0 — «почти корень»)
            $z = 0; while ($a[$z] == 0.0) $z++;
            $rest = self::realRoots(array_slice($a, $z));
            return in_array(0.0, $rest, true) ? $rest : (function () use ($rest) { $rest[] = 0.0; sort($rest); return $rest; })();
        }
        $n = count($a) - 1;
        if ($n < 1) return [];
        if ($n === 1) return [-$a[0] / $a[1]];
        $val = function (float $x) use ($a): float { $v = 0.0; for ($k = count($a) - 1; $k >= 0; $k--) $v = $v * $x + $a[$k]; return $v; };
        $mag = function (float $x) use ($a): float { $v = 0.0; for ($k = count($a) - 1; $k >= 0; $k--) $v = $v * abs($x) + abs($a[$k]); return $v; };
        $d = []; for ($k = 1; $k <= $n; $k++) $d[] = $k * $a[$k];
        $B = 1.0; for ($k = 0; $k < $n; $k++) $B = max($B, 1 + abs($a[$k] / $a[$n]));
        $pts = array_merge([-$B], array_filter(self::realRoots($d), fn($c) => abs($c) < $B), [$B]);
        $out = [];
        for ($i = 0; $i < count($pts); $i++) {
            $c = $pts[$i];
            if ($i > 0 && $i < count($pts) - 1 && abs($val($c)) <= 1e-12 * $mag($c)) { $out[] = $c; continue; }   // кратный
            if ($i === count($pts) - 1) break;
            $lo = $c; $hi = $pts[$i + 1]; $fl = $val($lo); $fh = $val($hi);
            if ($fl == 0.0 || $fh == 0.0 || ($fl < 0) === ($fh < 0)) continue;
            for ($k = 0; $k < 200 && $hi - $lo > 1e-15 * max(1, abs($lo)); $k++) { $m = ($lo + $hi) / 2; $fm = $val($m); if (($fm < 0) === ($fl < 0)) { $lo = $m; $fl = $fm; } else $hi = $m; }
            $x = ($lo + $hi) / 2;
            $dv = 0.0; for ($k = count($d) - 1; $k >= 0; $k--) $dv = $dv * $x + $d[$k];
            if ($dv != 0.0) { $y = $x - $val($x) / $dv; if ($y >= $c && $y <= $pts[$i + 1]) $x = $y; }
            $out[] = $x;
        }
        $u = []; foreach ($out as $x) if (!array_filter($u, fn($y) => abs($y - $x) <= 1e-9 * max(1, abs($x)))) $u[] = $x;
        sort($u);
        return $u;
    }

    private static function approxText(float $x): string
    {
        $r = round($x, 6);
        return str_replace(['.', '-'], [',', '−'], rtrim(rtrim(number_format($r == 0.0 ? 0.0 : $r, 6, '.', ''), '0'), '.'));
    }

    /**
     * Показательное: все степени — rᵐˣ⁺ᵈ одного целого r (2, 4 = 2², 1/8 = 2⁻³) → многочлен от t = rˣ (t > 0); корни t
     * возвращаются к x = log_r t (целая степень r — точно). → преобразование для transform.
     */
    private function expSubstitute(array $L, array $R): array
    {
        $bases = []; $this->collect(['-', $L, $R], 'exp', $bases);
        $r = null;
        foreach ($bases as $b) {
            if ($b[1][0] === 'e') throw new RuntimeException('exp_substitute: основание e — пока не умею');
            $rb = self::intRoot($b[1][1]);
            if ($rb === null) throw new RuntimeException('exp_substitute: основание не целая степень целого числа');
            if ($r !== null && $r !== $rb[0]) throw new RuntimeException('exp_substitute: разные основания (' . $r . ' и ' . $rb[0] . ')');
            $r = $rb[0];
        }
        if ($r === null) throw new RuntimeException('exp_substitute: нет показательной функции');
        // t = rˣ; степени с отрицательным показателем ((1/2)ˣ = 2⁻ˣ) — замена t = r⁻ˣ.
        $sg = 1; $p = $this->tpoly(['-', $L, $R], $r, 1);
        if ($p === null) { $sg = -1; $p = $this->tpoly(['-', $L, $R], $r, -1); }
        if ($p === null) throw new RuntimeException('exp_substitute: не сводится к многочлену от t = ' . $r . '^x');
        $tv = $r . '^' . ($sg < 0 ? '(−' . $this->var . ')' : $this->var);
        $this->steps[] = 'замена t = ' . $tv . ' (t > 0): ' . str_replace($this->var, 't', $this->polyText(self::trim($p)));
        $back = function (array $t) use ($r, $sg, $tv): array {
            if ($t['approx'] <= 0) { $this->steps[] = 't = ' . $t['text'] . ' — ' . $tv . ' > 0, не подходит'; return []; }
            $x = self::logN(self::q([$r, 1]), $t);
            if ($sg < 0) $x = self::num(self::q([0, 1]), '-', $x);
            $this->steps[] = $tv . ' = ' . $t['text'] . ' → ' . $this->var . ' = ' . $x['text'];
            return [$x];
        };
        return [[self::fromPoly(self::trim($p)), ['n', [0, 1]], $back]];
    }

    /** Многочлен от t = rˣ: коэффициенты (точные дроби) или null. */
    private function tpoly(array $n, int $r, int $sg = 1): ?array
    {
        $add = function (array $a, array $b, string $op): array { $o = []; for ($k = 0; $k < max(count($a), count($b)); $k++) $o[$k] = RitaArith::op($op, $a[$k] ?? [0, 1], $b[$k] ?? [0, 1]); return $o; };
        $mul = function (array $a, array $b): array { $o = array_fill(0, count($a) + count($b) - 1, [0, 1]); foreach ($a as $i => $x) foreach ($b as $j => $y) $o[$i + $j] = RitaArith::op('+', $o[$i + $j], RitaArith::op('*', $x, $y)); return $o; };
        switch ($n[0]) {
            case 'n': return [$n[1]];
            case 'neg': $a = $this->tpoly($n[1], $r, $sg); return $a === null ? null : array_map(fn($c) => [-$c[0], $c[1]], $a);
            case '+': case '-': $a = $this->tpoly($n[1], $r, $sg); $b = $this->tpoly($n[2], $r, $sg); return $a === null || $b === null ? null : $add($a, $b, $n[0]);
            case '*': $a = $this->tpoly($n[1], $r, $sg); $b = $this->tpoly($n[2], $r, $sg); return $a === null || $b === null || count($a) + count($b) > 12 ? null : $mul($a, $b);
            case '/': $a = $this->tpoly($n[1], $r, $sg); $c = self::constOf($n[2]); return $a === null || $c === null || $c[0] === 0 ? null : array_map(fn($x) => RitaArith::op('/', $x, $c), $a);
            case '^': $a = $this->tpoly($n[1], $r, $sg); if ($a === null || $n[2] < 0 || $n[2] > 6) return null; $o = [[1, 1]]; for ($k = 0; $k < $n[2]; $k++) $o = $mul($o, $a); return $o;
            case 'exp':
                // b^(p·x + q), b = r^k: t^(k·p) · r^(k·q); k·p — целое ≥ 0, k·q — целое (иначе множитель неточен).
                $k = self::intRoot($n[1][1])[1] ?? null; $f = $this->poly($n[2]);
                if ($k === null || $f === null || count($f) > 2) return null;
                $m = RitaArith::op('*', [$sg * $k, 1], $f[1] ?? [0, 1]); $d = RitaArith::op('*', [$k, 1], $f[0]);
                if ($m[1] !== 1 || $m[0] < 0 || $m[0] > 8 || $d[1] !== 1 || abs($d[0]) > 30) return null;
                $c = [1, 1]; for ($i = 0; $i < abs($d[0]); $i++) $c = RitaArith::op('*', $c, [$r, 1]);
                if ($d[0] < 0) $c = RitaArith::op('/', [1, 1], $c);
                $o = array_fill(0, $m[0] + 1, [0, 1]); $o[$m[0]] = $c;
                return $o;
        }
        return null;   // x вне показателя, корень, модуль, логарифм
    }

    /** r и k: b = rᵏ, r — наименьшее целое ≥ 2 (b = 1/8 → [2, −3]); иначе null. */
    private static function intRoot(array $b): ?array
    {
        [$n, $d] = $b; $sign = 1;
        if ($n === 1 && $d > 1) { $n = $d; $sign = -1; } elseif ($d !== 1) return null;
        if ($n < 2) return null;
        for ($r = 2; $r <= $n; $r++) { $v = $r; $k = 1; while ($v < $n) { $v *= $r; $k++; } if ($v === $n) return [$r, $sign * $k]; if ($r * $r > $n) break; }
        return [$n, $sign];
    }

    /** Узлы вида $kind в дереве. */
    private function collect(array $n, string $kind, array &$out): void
    {
        if ($n[0] === $kind) $out[] = $n;
        foreach (array_slice($n, 1) as $c) if (is_array($c) && isset($c[0]) && is_string($c[0])) $this->collect($c, $kind, $out);
    }

    /**
     * Логарифмы одного основания: Σ kᵢ·log_b fᵢ + C = 0 (kᵢ — целые) → Π fᵢ^kᵢ (kᵢ > 0) = b^(−C) · Π fⱼ^|kⱼ| (kⱼ < 0).
     * Область определения (fᵢ > 0) проверит подстановка в исходное уравнение.
     */
    private function logUnfold(array $L, array $R): array
    {
        $terms = []; $C = [0, 1];
        if (!$this->terms(['-', $L, $R], [1, 1], $terms, $C)) throw new RuntimeException('log_unfold: не сумма логарифмов с целыми множителями');
        $base = null; $pos = null; $neg = null;
        foreach ($terms as [$k, $node]) {
            if ($k[1] !== 1) throw new RuntimeException('log_unfold: дробный множитель у логарифма');
            $b = $node[1];
            if ($base !== null && $b !== $base) throw new RuntimeException('log_unfold: логарифмы с разными основаниями');
            $base = $b;
            $f = abs($k[0]) === 1 ? $node[2] : ['^', $node[2], abs($k[0])];
            if ($k[0] > 0) $pos = $pos === null ? $f : ['*', $pos, $f]; else $neg = $neg === null ? $f : ['*', $neg, $f];
        }
        if ($base === null || $base[0] === 'e') throw new RuntimeException('log_unfold: натуральный логарифм — пока не умею');
        $e = [-$C[0], $C[1]];
        if ($e[1] !== 1 || abs($e[0]) > 60) throw new RuntimeException('log_unfold: степень основания не целая');
        $B = self::expN(self::q($base[1]), self::q($e))['exact'];
        $lhs = $pos ?? ['n', [1, 1]];
        $rhs = $neg === null ? ['n', $B] : ($B === [1, 1] ? $neg : ['*', ['n', $B], $neg]);
        $this->steps[] = 'по определению логарифма (основание ' . RitaArith::text($base[1]) . '): ' . $this->show($lhs) . ' = ' . $this->show($rhs) . '; область определения — проверка подстановкой';
        return [[$lhs, $rhs, null]];
    }

    /** Сумма → слагаемые k·log(…) и постоянная C; false — есть иное слагаемое с переменной. */
    private function terms(array $n, array $k, array &$out, array &$C): bool
    {
        if ($n[0] === 'log') { $out[] = [$k, $n]; return true; }   // и постоянный: log2(3) — множитель 3 после потенцирования
        if (!$this->dependsOnVar($n)) { $c = self::constOf($n); if ($c === null) return false; $C = RitaArith::op('+', $C, RitaArith::op('*', $k, $c)); return true; }
        switch ($n[0]) {
            case '+': return $this->terms($n[1], $k, $out, $C) && $this->terms($n[2], $k, $out, $C);
            case '-': return $this->terms($n[1], $k, $out, $C) && $this->terms($n[2], [-$k[0], $k[1]], $out, $C);
            case 'neg': return $this->terms($n[1], [-$k[0], $k[1]], $out, $C);
            case '*':
                if (($c = self::constOf($n[1])) !== null) return $this->terms($n[2], RitaArith::op('*', $k, $c), $out, $C);
                if (($c = self::constOf($n[2])) !== null) return $this->terms($n[1], RitaArith::op('*', $k, $c), $out, $C);
                return false;
            case 'log': $out[] = [$k, $n]; return true;
        }
        return false;
    }

    /** Отделить модуль или корень: «|A| + k = B» → [A, B − k]; «k·√A = B» → [A, B/k]. */
    private function isolate(string $kind, array $L, array $R): array
    {
        [$side, $other] = $this->has($L, $kind) ? [$L, $R] : [$R, $L];
        for ($guard = 0; $guard < 10; $guard++) {
            if ($side[0] === $kind) return [$side[1], $other];
            if (in_array($side[0], ['+', '-'], true)) {
                if ($this->has($side[1], $kind) && !$this->has($side[2], $kind)) { $other = [$side[0] === '+' ? '-' : '+', $other, $side[2]]; $side = $side[1]; continue; }
                if ($this->has($side[2], $kind) && !$this->has($side[1], $kind)) { $other = $side[0] === '+' ? ['-', $other, $side[1]] : ['-', $side[1], $other]; $side = $side[2]; continue; }
            }
            if ($side[0] === '*') {
                if ($this->has($side[2], $kind) && !$this->dependsOnVar($side[1])) { $other = ['/', $other, $side[1]]; $side = $side[2]; continue; }
                if ($this->has($side[1], $kind) && !$this->dependsOnVar($side[2])) { $other = ['/', $other, $side[2]]; $side = $side[1]; continue; }
            }
            if ($side[0] === 'neg') { $other = ['neg', $other]; $side = $side[1]; continue; }
            break;
        }
        throw new RuntimeException("не удалось отделить {$kind}");
    }

    /** Знаменатели с переменной. */
    private function denominators(array $n): array
    {
        $out = [];
        if ($n[0] === '/' && $this->dependsOnVar($n[2])) $out[] = $n[2];
        foreach (array_slice($n, 1) as $c) if (is_array($c)) foreach ($this->denominators($c) as $d) $out[] = $d;
        $uniq = []; foreach ($out as $d) $uniq[$this->show($d)] = $d;
        return array_values($uniq);
    }

    /** Умножить выражение на произведение знаменателей и сократить дроби, где делитель — один из них. */
    private function mulOut(array $n, array $prod): array
    {
        if (in_array($n[0], ['+', '-'], true)) return [$n[0], $this->mulOut($n[1], $prod), $this->mulOut($n[2], $prod)];
        if ($n[0] === 'neg') return ['neg', $this->mulOut($n[1], $prod)];
        if ($n[0] === '/' && $this->dependsOnVar($n[2])) return ['*', $n[1], $this->without($prod, $n[2])];
        if ($n[0] === '*' && $n[2][0] === '/' && $this->dependsOnVar($n[2][2])) return ['*', ['*', $n[1], $n[2][1]], $this->without($prod, $n[2][2])];
        return ['*', $n, $prod];
    }

    /** Произведение без одного множителя. */
    private function without(array $prod, array $d): array
    {
        if ($this->show($prod) === $this->show($d)) return ['n', [1, 1]];
        if ($prod[0] === '*') {
            if ($this->show($prod[2]) === $this->show($d)) return $prod[1];
            if ($this->show($prod[1]) === $this->show($d)) return $prod[2];
            return ['*', $this->without($prod[1], $d), $prod[2]];
        }
        return $prod;
    }

    /** Условие узнавания или ветвления: сравнения через and / or; form = poly. */
    private function cond(string $c, array $vals): bool
    {
        foreach (preg_split('/\s+or\s+/u', trim($c)) as $alt) {
            $ok = true;
            foreach (preg_split('/\s+and\s+/u', trim($alt)) as $part) {
                if (!preg_match('/^(.+?)\s*(<=|>=|!=|=|<|>)\s*(.+)$/u', trim($part), $m)) throw new RuntimeException("непонятное условие: {$part}");
                [$a, $op, $b] = [trim($m[1]), $m[2], trim($m[3])];
                if ($a === 'form') { $ok = $ok && (($op === '=') === (($vals['form'] ?? '') === $b)); continue; }
                $x = $this->expr($a, $vals)['approx']; $y = $this->expr($b, $vals)['approx'];
                $eps = 1e-12;
                $ok = $ok && match ($op) { '=' => abs($x - $y) < $eps, '!=' => abs($x - $y) >= $eps, '<' => $x < $y - $eps, '>' => $x > $y + $eps, '<=' => $x <= $y + $eps, '>=' => $x >= $y - $eps };
            }
            if ($ok) return true;
        }
        return false;
    }

    private function expr(string $s, array $vals): array
    {
        preg_match_all('/\d+(?:[.,]\d+)?|sqrt|abs|[a-zA-Z_]\w*|[-+*\/^()]/', $s, $m);
        [$this->et, $this->ei, $this->ev] = [$m[0], 0, $vals];
        $v = $this->eSum();
        if ($this->ei !== count($this->et)) throw new RuntimeException("лишнее в выражении «{$s}»");
        return $v;
    }

    private function eSum(): array { $a = $this->eProd(); while (in_array($this->et[$this->ei] ?? null, ['+', '-'], true)) { $op = $this->et[$this->ei++]; $a = self::num($a, $op, $this->eProd()); } return $a; }

    private function eProd(): array { $a = $this->ePow(); while (in_array($this->et[$this->ei] ?? null, ['*', '/'], true)) { $op = $this->et[$this->ei++]; $a = self::num($a, $op, $this->ePow()); } return $a; }

    private function ePow(): array
    {
        $a = $this->eAtom();
        if (($this->et[$this->ei] ?? null) === '^') { $this->ei++; $e = $this->eAtom(); $a = $e['exact'] !== null && $e['exact'][1] === 1 ? $this->powN($a, $e['exact'][0]) : self::num($a, '^', $e); }
        return $a;
    }

    private function eAtom(): array
    {
        $x = $this->et[$this->ei++] ?? throw new RuntimeException('выражение оборвано');
        if ($x === '(') { $v = $this->eSum(); if (($this->et[$this->ei++] ?? '') !== ')') throw new RuntimeException('нет скобки'); return $v; }
        if ($x === '-') return self::num(self::q([0, 1]), '-', $this->ePow());
        if ($x === 'sqrt' || $x === 'abs') {
            if (($this->et[$this->ei++] ?? '') !== '(') throw new RuntimeException("{$x} — со скобками");
            $v = $this->eSum(); $this->ei++;
            return $x === 'sqrt' ? self::sqrtN($v) : ($v['exact'] !== null ? self::q([abs($v['exact'][0]), $v['exact'][1]]) : self::f(abs($v['approx']), '|' . $v['text'] . '|'));
        }
        if (preg_match('/^\d/', $x)) return self::q(RitaPerceive::fraction(str_replace(',', '.', $x)));
        if (isset($this->ev[$x]['approx'])) return $this->ev[$x];
        throw new RuntimeException("нет величины {$x}");
    }

    /** Подстановка величин в текст объяснения. */
    private function fill(string $s, array $vals, string $eqText): string
    {
        return preg_replace_callback('/\{(\w+)\}/u', fn($m) => $m[1] === 'eq' ? $eqText : (isset($vals[$m[1]]['text']) ? $vals[$m[1]]['text'] : $m[0]), $s);
    }
}
