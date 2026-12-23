<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaEquation.php';

/**
 * Геометрия на координатах и векторы, треугольник по сторонам (Rita/docs/38-EQUATIONS.md, раздел «Геометрия»;
 * D-242l). Числа точные: дроби и p + q√m (решатель уравнений). Ответ сверяется другим путём:
 *   векторы  — длина, сумма, разность, k·a, скалярное произведение (сверка: |a + b|² = |a|² + 2a·b + |b|²), угол (cos —
 *              точно, табличный — градусами), коллинеарность и перпендикулярность, векторное произведение (ортогонально
 *              обоим множителям);
 *   точки    — расстояние, середина, координаты вектора AB, уравнение прямой (обе точки на ней), площадь и периметр
 *              треугольника (площадь — формулой Шнурков и Героном);
 *   стороны  — Пифагор (катет, гипотенуза), площадь по Герону, углы по теореме косинусов (сумма 180°), вид треугольника.
 */
final class RitaGeometry
{
    /** @var list<string> */
    private array $steps = [];

    public function solve(string $text): ?array
    {
        $t = str_replace(['−', '–', '{', '}', '·'], ['-', '-', '(', ')', '*'], $text);
        $low = mb_strtolower($t);
        $this->steps = [];
        try {
            return $this->vectors($t, $low) ?? $this->points($t, $low) ?? $this->triangle($low);
        } catch (Throwable $e) {
            return ['ok' => false, 'kind' => 'calculus', 'answer' => 'Такую задачу по геометрии я пока не умею решать: ' . $e->getMessage() . '.', 'steps' => $this->steps];
        }
    }
    private function done(string $answer): array { return ['ok' => true, 'kind' => 'geometry', 'answer' => 'Ответ: ' . $answer . '.', 'steps' => $this->steps]; }

    // ── Числа ───────────────────────────────────────────────────────────────────────────────────────────────────

    private static function n(string $s): array { return RitaEquation::numQ(RitaPerceive::fraction(str_replace(',', '.', trim($s)))); }
    private static function add(array $a, array $b): array { return RitaEquation::numOp($a, '+', $b); }
    private static function sub(array $a, array $b): array { return RitaEquation::numOp($a, '-', $b); }
    private static function mul(array $a, array $b): array { return RitaEquation::numOp($a, '*', $b); }
    private static function div(array $a, array $b): array { return RitaEquation::numOp($a, '/', $b); }
    private static function sqrt(array $a): array { return RitaEquation::numSqrt($a); }
    private static function z(): array { return RitaEquation::numQ([0, 1]); }
    private static function tx(array $v): string
    {
        $t = str_replace('-', '−', $v['text']);
        if ($v['exact'] !== null || !isset($v['s'])) return $v['exact'] === null ? $t . ' ≈ ' . RitaEquation::approx($v['approx']) : $t;
        return $t . ' ≈ ' . RitaEquation::approx($v['approx']);
    }
    private static function eq(array $a, array $b): bool { return abs($a['approx'] - $b['approx']) <= 1e-9 * max(1, abs($a['approx'])); }

    /** Координаты «(1; 2)», «(1, 2, 3)», «(1,5; −2)» → список чисел. */
    private static function coords(string $s): array
    {
        $s = trim($s, '() ');
        $parts = str_contains($s, ';') ? explode(';', $s) : preg_split('/\s*,\s+|\s*,(?=-?\d)(?<!\d,\d)/u', $s);
        return array_map(fn($x) => self::n($x), array_values(array_filter(array_map('trim', $parts), fn($x) => $x !== '')));
    }

    // ── Векторы ─────────────────────────────────────────────────────────────────────────────────────────────────

    private function vectors(string $t, string $low): ?array
    {
        if (!preg_match('/вектор|\|\s*[a-z]\s*\|/u', $low)) return null;
        // a(1; 2), a = (1; 2), вектор a{1; 2}; строчная буква — вектор.
        preg_match_all('/(?<![A-Za-z])([a-z])\s*=?\s*(\(\s*-?\d[^()]*\))/u', $t, $m, PREG_SET_ORDER);
        $V = []; foreach ($m as $x) $V[$x[1]] = self::coords($x[2]);
        if ($V === []) return null;
        $dims = array_unique(array_map('count', $V));
        if (count($dims) !== 1 || !in_array(reset($dims), [2, 3], true)) throw new RuntimeException('векторы должны быть одной размерности, на плоскости или в пространстве');
        $names = array_keys($V);
        $vt = fn(array $v) => '(' . implode('; ', array_map(fn($c) => str_replace('-', '−', $c['text']), $v)) . ')';
        $len = function (array $v): array { $s = self::z(); foreach ($v as $c) $s = self::add($s, self::mul($c, $c)); return self::sqrt($s); };
        $dot = function (array $a, array $b): array { $s = self::z(); foreach ($a as $i => $c) $s = self::add($s, self::mul($c, $b[$i])); return $s; };
        [$a, $b] = [$names[0], $names[1] ?? null];
        // Линейная комбинация «2a − 3b», «a + b».
        if ($b !== null && preg_match('/(-?\d*)\s*' . $a . '\s*([+-])\s*(\d*)\s*' . $b . '(?![a-z])/u', str_replace(' ', '', $t), $lm) && !preg_match('/скалярн|угол|произведени/u', $low)) {
            $ka = self::n($lm[1] === '' ? '1' : ($lm[1] === '-' ? '-1' : $lm[1])); $kb = self::n(($lm[2] === '-' ? '-' : '') . ($lm[3] === '' ? '1' : $lm[3]));
            $r = array_map(fn($x, $y) => self::add(self::mul($ka, $x), self::mul($kb, $y)), $V[$a], $V[$b]);
            $this->steps[] = 'по координатам: ' . RitaArith::text($ka['exact']) . '·' . $vt($V[$a]) . ' + ' . RitaArith::text($kb['exact']) . '·' . $vt($V[$b]);
            return $this->done(str_replace('-', '−', preg_replace('/([a-z])([+-])/', '$1 $2 ', str_replace(' ', '', $lm[0]))) . ' = ' . $vt($r));
        }
        if ($b !== null && preg_match('/сумм/u', $low)) { $r = array_map(fn($x, $y) => self::add($x, $y), $V[$a], $V[$b]); $this->steps[] = 'координаты складываются'; return $this->done("{$a} + {$b} = " . $vt($r)); }
        if ($b !== null && preg_match('/разност/u', $low)) { $r = array_map(fn($x, $y) => self::sub($x, $y), $V[$a], $V[$b]); $this->steps[] = 'координаты вычитаются'; return $this->done("{$a} − {$b} = " . $vt($r)); }
        if ($b !== null && preg_match('/скалярн/u', $low)) {
            $d = $dot($V[$a], $V[$b]);
            // Сверка: |a + b|² = |a|² + 2·a·b + |b|².
            $s = array_map(fn($x, $y) => self::add($x, $y), $V[$a], $V[$b]);
            if (!self::eq($dot($s, $s), self::add(self::add($dot($V[$a], $V[$a]), self::mul(self::n('2'), $d)), $dot($V[$b], $V[$b])))) throw new LogicException('скалярное произведение не сошлось');
            $this->steps[] = 'сумма произведений соответствующих координат; сверка: |a + b|² = |a|² + 2·a·b + |b|²';
            return $this->done("{$a}·{$b} = " . self::tx($d));
        }
        if ($b !== null && preg_match('/угол/u', $low)) {
            $la = $len($V[$a]); $lb = $len($V[$b]);
            if (abs($la['approx']) < 1e-15 || abs($lb['approx']) < 1e-15) throw new RuntimeException('у нулевого вектора нет направления');
            // |a|·|b| = √(|a|²·|b|²) — один корень, точная запись (√5·√10 = 5√2).
            $c = self::div($dot($V[$a], $V[$b]), self::sqrt(self::mul($dot($V[$a], $V[$a]), $dot($V[$b], $V[$b]))));
            $this->steps[] = 'cos φ = (a·b)/(|a|·|b|) = ' . self::tx($c);
            return $this->done('угол между векторами ' . self::angleText($c));
        }
        if ($b !== null && preg_match('/коллинеар|параллел/u', $low)) {
            $ok = true; $d = count($V[$a]);
            for ($i = 0; $i < $d; $i++) for ($j = $i + 1; $j < $d; $j++) if (!self::eq(self::mul($V[$a][$i], $V[$b][$j]), self::mul($V[$a][$j], $V[$b][$i]))) $ok = false;
            $this->steps[] = 'коллинеарны, если координаты пропорциональны (все «крест-накрест» произведения равны)';
            return $this->done($ok ? "векторы {$a} и {$b} коллинеарны" : "векторы {$a} и {$b} не коллинеарны");
        }
        if ($b !== null && preg_match('/перпендикуляр|ортогонал/u', $low)) {
            $d = $dot($V[$a], $V[$b]); $this->steps[] = 'перпендикулярны, если скалярное произведение равно нулю: ' . self::tx($d);
            return $this->done(abs($d['approx']) < 1e-12 ? "векторы {$a} и {$b} перпендикулярны" : "векторы {$a} и {$b} не перпендикулярны");
        }
        if ($b !== null && preg_match('/векторн\w*\s+произведени/u', $low)) {
            if (count($V[$a]) !== 3) throw new RuntimeException('векторное произведение — для векторов в пространстве');
            [$x1, $y1, $z1] = $V[$a]; [$x2, $y2, $z2] = $V[$b];
            $r = [self::sub(self::mul($y1, $z2), self::mul($z1, $y2)), self::sub(self::mul($z1, $x2), self::mul($x1, $z2)), self::sub(self::mul($x1, $y2), self::mul($y1, $x2))];
            if (abs($dot($r, $V[$a])['approx']) > 1e-9 || abs($dot($r, $V[$b])['approx']) > 1e-9) throw new LogicException('векторное произведение не перпендикулярно множителям');
            $this->steps[] = 'определитель по координатам; сверка: результат перпендикулярен обоим векторам';
            return $this->done("{$a} × {$b} = " . $vt($r));
        }
        if (preg_match('/длин|модул|\|\s*' . $a . '\s*\|/u', $low)) {
            $l = $len($V[$a]); $this->steps[] = '|a| = √(сумма квадратов координат)';
            return $this->done("|{$a}| = " . self::tx($l));
        }
        return null;
    }
    /** Угол по косинусу: табличный — градусами точно, иначе arccos и приближение. */
    private static function angleText(array $c): string
    {
        foreach ([[1, 0], [0.8660254037844386, 30], [M_SQRT1_2, 45], [0.5, 60], [0.0, 90], [-0.5, 120], [-M_SQRT1_2, 135], [-0.8660254037844386, 150], [-1, 180]] as [$v, $deg])
            if (abs($c['approx'] - $v) < 1e-12) return "{$deg}°";
        $d = acos(max(-1, min(1, $c['approx']))) * 180 / M_PI;
        return 'arccos(' . str_replace('-', '−', $c['text']) . ') ≈ ' . RitaEquation::approx($d) . '°';
    }

    // ── Точки ───────────────────────────────────────────────────────────────────────────────────────────────────

    private function points(string $t, string $low): ?array
    {
        preg_match_all('/(?<![A-Za-z])([A-Z])\s*\(\s*(-?\d[^()]*)\)/u', $t, $m, PREG_SET_ORDER);
        $P = []; foreach ($m as $x) $P[$x[1]] = self::coords($x[2]);
        if (count($P) < 2) return null;
        $pt = fn(array $v) => '(' . implode('; ', array_map(fn($c) => str_replace('-', '−', $c['text']), $v)) . ')';
        $dist = function (array $p, array $q): array { $s = self::z(); foreach ($p as $i => $c) { $d = self::sub($q[$i], $c); $s = self::add($s, self::mul($d, $d)); } return self::sqrt($s); };
        $names = array_keys($P); [$A, $B] = $names; $C = $names[2] ?? null;
        if (preg_match('/треугольник/u', $low) && $C !== null) {
            if (count($P[$A]) !== 2) throw new RuntimeException('площадь треугольника по координатам — на плоскости');
            [$x1, $y1] = $P[$A]; [$x2, $y2] = $P[$B]; [$x3, $y3] = $P[$C];
            // Формула Шнурков: S = |x1(y2 − y3) + x2(y3 − y1) + x3(y1 − y2)|/2.
            $s2 = self::add(self::add(self::mul($x1, self::sub($y2, $y3)), self::mul($x2, self::sub($y3, $y1))), self::mul($x3, self::sub($y1, $y2)));
            $S = self::div(RitaEquation::numQ([abs($s2['exact'][0]), $s2['exact'][1]]), self::n('2'));
            $a = $dist($P[$B], $P[$C]); $b = $dist($P[$A], $P[$C]); $c = $dist($P[$A], $P[$B]);
            if ($S['approx'] < 1e-12) return $this->done('точки лежат на одной прямой — треугольника нет');
            $p = ($a['approx'] + $b['approx'] + $c['approx']) / 2;
            $heron = sqrt(max(0, $p * ($p - $a['approx']) * ($p - $b['approx']) * ($p - $c['approx'])));
            if (abs($heron - $S['approx']) > 1e-9 * max(1, $S['approx'])) throw new LogicException('площадь не сошлась с формулой Герона');
            $this->steps[] = "стороны: {$A}{$B} = " . self::tx($c) . ", {$B}{$C} = " . self::tx($a) . ", {$A}{$C} = " . self::tx($b);
            $this->steps[] = 'площадь — формулой Шнурков по координатам; сверка формулой Герона';
            if (preg_match('/периметр/u', $low)) return $this->done('периметр ' . self::tx(self::add(self::add($a, $b), $c)));
            return $this->done('площадь ' . self::tx($S));
        }
        if (preg_match('/середин/u', $low)) {
            $M = array_map(fn($x, $y) => self::div(self::add($x, $y), self::n('2')), $P[$A], $P[$B]);
            $this->steps[] = 'координаты середины — полусумма координат концов';
            return $this->done("середина отрезка {$A}{$B}: " . $pt($M));
        }
        if (preg_match('/уравнени\w*\s+прям/u', $low)) {
            if (count($P[$A]) !== 2) throw new RuntimeException('уравнение прямой — на плоскости');
            [$x1, $y1] = $P[$A]; [$x2, $y2] = $P[$B];
            if (self::eq($x1, $x2)) { $this->steps[] = 'абсциссы равны — прямая вертикальна'; return $this->done('x = ' . str_replace('-', '−', $x1['text'])); }
            $k = self::div(self::sub($y2, $y1), self::sub($x2, $x1)); $b = self::sub($y1, self::mul($k, $x1));
            // Обе точки — на прямой.
            if (!self::eq(self::add(self::mul($k, $x2), $b), $y2)) throw new LogicException('вторая точка не на прямой');
            $this->steps[] = 'k = (y₂ − y₁)/(x₂ − x₁) = ' . self::tx($k) . '; b = y₁ − k·x₁ = ' . self::tx($b) . '; обе точки на прямой';
            $kt = $k['exact'] === [1, 1] ? '' : ($k['exact'] === [-1, 1] ? '−' : str_replace('-', '−', $k['text']));
            $bt = abs($b['approx']) < 1e-15 ? '' : ($b['approx'] < 0 ? ' − ' . ltrim(str_replace('-', '', $b['text']), '−') : ' + ' . $b['text']);
            return $this->done('y = ' . ($k['exact'] === [0, 1] ? '' : $kt . 'x') . ($k['exact'] === [0, 1] ? str_replace('-', '−', $b['text']) : $bt));
        }
        if (preg_match('/координат\w*\s+вектор/u', $low)) {
            $v = array_map(fn($x, $y) => self::sub($y, $x), $P[$A], $P[$B]);
            $this->steps[] = 'из координат конца вычитаются координаты начала';
            return $this->done("{$A}{$B} = " . $pt($v));
        }
        if (preg_match('/расстояни|длин\w*\s+отрезк|длин/u', $low)) {
            $d = $dist($P[$A], $P[$B]);
            $this->steps[] = 'd = √((x₂ − x₁)² + (y₂ − y₁)²' . (count($P[$A]) === 3 ? ' + (z₂ − z₁)²' : '') . ')';
            return $this->done("{$A}{$B} = " . self::tx($d));
        }
        return null;
    }

    // ── Треугольник по сторонам ─────────────────────────────────────────────────────────────────────────────────

    private function triangle(string $low): ?array
    {
        if (!preg_match('/треугольник|катет|гипотенуз/u', $low)) return null;
        $num = '(\d+(?:[.,]\d+)?)';
        // Прямоугольный: катеты → гипотенуза; гипотенуза и катет → катет.
        if (preg_match("/катет\w*(?:\s+\p{L}+){0,3}\s+{$num}\s*(?:и|,)\s*{$num}/u", $low, $m) && preg_match('/гипотенуз/u', $low)) {
            $c = self::sqrt(self::add(self::mul(self::n($m[1]), self::n($m[1])), self::mul(self::n($m[2]), self::n($m[2]))));
            $this->steps[] = 'теорема Пифагора: c = √(a² + b²)';
            return $this->done('гипотенуза ' . self::tx($c));
        }
        if (preg_match("/гипотенуз\w*\s+(?:равна\s+)?{$num}/u", $low, $mh) && preg_match("/катет\w*\s+(?:равен\s+)?{$num}/u", $low, $mk) && preg_match('/(друг|втор|найди\s+катет)/u', $low)) {
            $c = self::n($mh[1]); $a = self::n($mk[1]);
            if ($a['approx'] >= $c['approx']) throw new RuntimeException('катет должен быть меньше гипотенузы');
            $b = self::sqrt(self::sub(self::mul($c, $c), self::mul($a, $a)));
            $this->steps[] = 'теорема Пифагора: b = √(c² − a²)';
            return $this->done('катет ' . self::tx($b));
        }
        if (!preg_match("/сторон\w*\s+(?:равны\s+)?{$num}\s*,\s*{$num}\s*(?:,|и)\s*{$num}/u", $low, $m)) return null;
        [$a, $b, $c] = [self::n($m[1]), self::n($m[2]), self::n($m[3])];
        $s = [$a['approx'], $b['approx'], $c['approx']]; sort($s);
        if ($s[0] + $s[1] <= $s[2] + 1e-12) return $this->done('треугольника с такими сторонами нет: большая сторона не меньше суммы двух других');
        $sq = fn(array $x) => self::mul($x, $x);
        // Углы — по теореме косинусов: cos A = (b² + c² − a²)/(2bc).
        $cosA = self::div(self::sub(self::add($sq($b), $sq($c)), $sq($a)), self::mul(self::n('2'), self::mul($b, $c)));
        $cosB = self::div(self::sub(self::add($sq($a), $sq($c)), $sq($b)), self::mul(self::n('2'), self::mul($a, $c)));
        $cosC = self::div(self::sub(self::add($sq($a), $sq($b)), $sq($c)), self::mul(self::n('2'), self::mul($a, $b)));
        $deg = fn(array $x) => acos(max(-1, min(1, $x['approx']))) * 180 / M_PI;
        if (abs($deg($cosA) + $deg($cosB) + $deg($cosC) - 180) > 1e-7) throw new LogicException('сумма углов не 180°');
        if (preg_match('/угл/u', $low)) {
            $this->steps[] = 'теорема косинусов: cos A = (b² + c² − a²)/(2bc); сверка: сумма углов 180°';
            return $this->done('углы: против стороны ' . $m[1] . ' — ' . self::angleText($cosA) . ', против ' . $m[2] . ' — ' . self::angleText($cosB) . ', против ' . $m[3] . ' — ' . self::angleText($cosC));
        }
        if (preg_match('/вид|прямоугольн|тупоугольн|остроугольн/u', $low)) {
            $mn = min($cosA['approx'], $cosB['approx'], $cosC['approx']);
            $this->steps[] = 'по знаку косинуса большего угла (теорема косинусов)';
            return $this->done(abs($mn) < 1e-12 ? 'треугольник прямоугольный' : ($mn < 0 ? 'треугольник тупоугольный' : 'треугольник остроугольный'));
        }
        if (preg_match('/периметр/u', $low)) return $this->done('периметр ' . self::tx(self::add(self::add($a, $b), $c)));
        // Площадь по Герону; сверка — ½·b·c·sin A.
        $p = self::div(self::add(self::add($a, $b), $c), self::n('2'));
        $S = self::sqrt(self::mul(self::mul($p, self::sub($p, $a)), self::mul(self::sub($p, $b), self::sub($p, $c))));
        $alt = 0.5 * $b['approx'] * $c['approx'] * sqrt(max(0, 1 - $cosA['approx'] ** 2));
        if (abs($alt - $S['approx']) > 1e-9 * max(1, $S['approx'])) throw new LogicException('площадь не сошлась двумя способами');
        $this->steps[] = 'формула Герона: S = √(p(p − a)(p − b)(p − c)), p = ' . self::tx($p) . '; сверка: S = ½·b·c·sin A';
        return $this->done('площадь ' . self::tx($S));
    }
}
