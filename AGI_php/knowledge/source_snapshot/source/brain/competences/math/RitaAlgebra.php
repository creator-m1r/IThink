<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/knowledge/rules/RitaExpression.php';

/**
 * Алгебра для развёрнутого решения (Rita/docs/37-SOLUTION.md): формула — дерево, неизвестное выражается по шагам словами, как в
 * тетради. «v = s / t, найти t» → «умножаем обе части на t: v · t = s» → «делим обе части на v: t = s / v».
 *
 *   parse, show, ascii — формула ↔ дерево; запись для человека (·, ², √) и для вычисления (RitaExpression)
 *   isolate            — выразить символ, встречающийся в равенстве один раз; шаги с равенством после каждого
 *   mathml             — та же формула в несколько этажей (MathML): дробь, корень, степень, индекс — как на бумаге
 *   polynomial         — многочлен степени не выше двух по одной переменной: коэффициенты (для развёрнутых решений уравнений)
 *
 * Дерево: ['n', число] | ['s', имя] | ['o', знак, левое, правое] (+ − * / ^) | ['m', узел] (минус) | ['f', функция, узел].
 */
final class RitaAlgebra
{
    // ── Разбор ──────────────────────────────────────────────────────────────────────────────────────────────────

    public static function parse(string $src): array
    {
        $src = str_replace(['·', '×', '−', '²', '³'], ['*', '*', '-', '^2', '^3'], $src);
        preg_match_all('/\d+(?:[.,]\d+)?|[A-Za-z_]\w*|[-+*\/^()]/', $src, $m);
        $t = $m[0]; $i = 0;
        $ast = self::sum($t, $i);
        if ($i !== count($t)) throw new InvalidArgumentException('Не разобрана формула: ' . $src);
        return $ast;
    }

    private static function sum(array $t, int &$i): array
    {
        $a = self::product($t, $i);
        while (in_array($t[$i] ?? null, ['+', '-'], true)) { $o = $t[$i++]; $a = ['o', $o, $a, self::product($t, $i)]; }
        return $a;
    }

    private static function product(array $t, int &$i): array
    {
        $a = self::unary($t, $i);
        while (in_array($t[$i] ?? null, ['*', '/'], true)) { $o = $t[$i++]; $a = ['o', $o, $a, self::unary($t, $i)]; }
        return $a;
    }

    private static function unary(array $t, int &$i): array
    {
        if (($t[$i] ?? null) === '-') { $i++; return ['m', self::unary($t, $i)]; }
        return self::power($t, $i);
    }

    private static function power(array $t, int &$i): array
    {
        $a = self::atom($t, $i);
        if (($t[$i] ?? null) === '^') { $i++; return ['o', '^', $a, self::unary($t, $i)]; }
        return $a;
    }

    private static function atom(array $t, int &$i): array
    {
        $x = $t[$i++] ?? throw new InvalidArgumentException('Формула оборвана.');
        if ($x === '(') { $a = self::sum($t, $i); if (($t[$i++] ?? null) !== ')') throw new InvalidArgumentException('Нет закрывающей скобки.'); return $a; }
        if (preg_match('/^\d/', $x)) return ['n', (float)str_replace(',', '.', $x)];
        if (($t[$i] ?? null) === '(' && in_array($x, ['sqrt', 'sin', 'cos', 'abs'], true)) { $i++; $a = self::sum($t, $i); if (($t[$i++] ?? null) !== ')') throw new InvalidArgumentException('Нет закрывающей скобки.'); return ['f', $x, $a]; }
        return ['s', $x];
    }

    // ── Запись ──────────────────────────────────────────────────────────────────────────────────────────────────

    private const PREC = ['+' => 1, '-' => 1, '*' => 2, '/' => 2, '^' => 3];

    /** Для человека: «s / v», «2 · (a + b)», «√(S / π)», «a²». $names — подстановка имён («s» → «s₁» или «120 км»). */
    public static function show(array $a, array $names = [], int $outer = 0, bool $right = false): string
    {
        switch ($a[0]) {
            case 'n': return self::num($a[1]);
            case 's': return $names[$a[1]] ?? ($a[1] === 'pi' ? 'π' : ($a[1] === 'rho' ? 'ρ' : $a[1]));
            case 'm': $s = '−' . self::show($a[1], $names, 3); return $outer > 1 ? "({$s})" : $s;
            case 'f':
                $inner = self::show($a[2], $names);
                if ($a[1] === 'sqrt') return '√' . (in_array($a[2][0], ['s', 'n'], true) && !isset($names[$a[2][1] ?? '']) ? $inner : "({$inner})");
                return "{$a[1]}({$inner})";
        }
        [, $o, $l, $r] = $a;
        $p = self::PREC[$o];
        if ($o === '^' && $r[0] === 'n' && in_array($r[1], [2.0, 3.0], true)) {
            $base = self::show($l, $names, 4);
            if ($l[0] === 's' && isset($names[$l[1]]) && preg_match('/\s/u', $names[$l[1]])) $base = "({$base})";
            return $base . ($r[1] === 2.0 ? '²' : '³');
        }
        if ($o === '^' && $r[0] === 'n' && $r[1] === 0.5) return '√' . (in_array($l[0], ['s', 'n'], true) ? self::show($l, $names) : '(' . self::show($l, $names) . ')');
        $sign = ['+' => ' + ', '-' => ' − ', '*' => ' · ', '/' => ' / ', '^' => '^'][$o];
        // Число на букву — как в тетради: «5x», «2πr».
        if ($o === '*' && $l[0] === 'n' && ($r[0] === 's' && !isset($names[$r[1]]) || ($r[0] === 'o' && $r[1] === '^' && $r[2][0] === 's' && !isset($names[$r[2][1]])))) $sign = '';
        $s = self::show($l, $names, $p) . $sign . self::show($r, $names, $p, true);
        return $p < $outer || ($p === $outer && $right && in_array($o, ['-', '/', '+', '*'], true) && $outer !== 0) ? "({$s})" : $s;
    }

    /** Для вычисления — язык RitaExpression. */
    public static function ascii(array $a): string
    {
        return match ($a[0]) {
            'n' => self::numAscii($a[1]),
            's' => $a[1],
            'm' => '(0-' . self::ascii($a[1]) . ')',
            'f' => "{$a[1]}(" . self::ascii($a[2]) . ')',
            'o' => $a[1] === '^' && $a[2][0] !== 'n' && $a[3][0] === 'n' && $a[3][1] === 0.5 ? 'sqrt(' . self::ascii($a[2]) . ')'
                : '(' . self::ascii($a[2]) . ')' . $a[1] . '(' . self::ascii($a[3]) . ')',
        };
    }

    private static function num(float $v): string
    {
        $s = rtrim(rtrim(number_format($v, 6, '.', ''), '0'), '.');
        return str_replace('.', ',', $s === '-0' ? '0' : $s);
    }
    private static function numAscii(float $v): string { $s = rtrim(rtrim(sprintf('%.12F', $v), '0'), '.'); return $s === '' ? '0' : $s; }

    public static function has(array $a, string $x): int
    {
        return match ($a[0]) { 'n' => 0, 's' => $a[1] === $x ? 1 : 0, 'm' => self::has($a[1], $x), 'f' => self::has($a[2], $x), 'o' => self::has($a[2], $x) + self::has($a[3], $x) };
    }

    public static function value(array $a, array $vars): float { return RitaExpression::evaluate(self::ascii($a), $vars); }

    // ── Выразить неизвестное ────────────────────────────────────────────────────────────────────────────────────

    /**
     * Выразить $x из равенства «$left = $right» (x — один раз). → { formula: дерево, steps: [{say, eq}] }, где say —
     * действие словами, eq — равенство после него. Корень берётся положительный (величины задач положительны).
     */
    public static function isolate(string $left, string $right, string $x): array
    {
        $L = self::parse($left); $R = self::parse($right);
        if (self::has($L, $x) + self::has($R, $x) !== 1) throw new InvalidArgumentException("{$x} должен входить в равенство один раз.");
        $steps = [];
        if (self::has($L, $x) === 0) { [$L, $R] = [$R, $L]; $steps[] = ['say' => 'меняем части равенства местами, чтобы неизвестное было слева', 'eq' => self::show($L) . ' = ' . self::show($R), 'eq_ml' => self::equation([$L, $R])]; }
        for ($k = 0; $k < 20 && $L[0] !== 's'; $k++) {
            $say = '';
            switch ($L[0]) {
                case 'm': $R = ['m', $R]; $L = $L[1]; $say = 'умножаем обе части на −1'; break;
                case 'f':
                    if ($L[1] !== 'sqrt') throw new InvalidArgumentException("Не умею обратить {$L[1]}.");
                    $R = ['o', '^', $R, ['n', 2.0]]; $L = $L[2]; $say = 'возводим обе части в квадрат'; break;
                case 'o':
                    [, $o, $a, $b] = $L; $inA = self::has($a, $x) === 1; $other = $inA ? $b : $a; $os = self::show($other);
                    switch ($o) {
                        case '+': $R = ['o', '-', $R, $other]; $L = $inA ? $a : $b; $say = "переносим {$os} в правую часть с обратным знаком"; break;
                        case '-':
                            if ($inA) { $R = ['o', '+', $R, $b]; $L = $a; $say = "переносим {$os} в правую часть с обратным знаком"; }
                            else { $R = ['o', '-', $a, $R]; $L = $b; $say = 'переносим неизвестное влево, а правую часть — вправо: вычитаемое равно уменьшаемому минус разность'; }
                            break;
                        case '*': $R = ['o', '/', $R, $other]; $L = $inA ? $a : $b; $say = "делим обе части на {$os}"; break;
                        case '/':
                            if ($inA) { $R = ['o', '*', $R, $b]; $L = $a; $say = "умножаем обе части на {$os}"; }
                            else { $R = ['o', '/', $a, $R]; $L = $b; $say = 'делитель равен делимому, делённому на частное'; }
                            break;
                        case '^':
                            if (!$inA || $b[0] !== 'n') throw new InvalidArgumentException('Неизвестное в показателе степени — нужен логарифм.');
                            $R = $b[1] === 2.0 ? ['f', 'sqrt', $R] : ['o', '^', $R, ['n', 1 / $b[1]]]; $L = $a;
                            $say = $b[1] === 2.0 ? 'извлекаем квадратный корень из обеих частей (берём положительный)' : 'извлекаем корень степени ' . self::num($b[1]);
                            break;
                    }
            }
            $steps[] = ['say' => $say, 'eq' => self::show($L) . ' = ' . self::show($R), 'eq_ml' => self::equation([$L, $R])];
        }
        return ['formula' => $R, 'steps' => $steps];
    }

    // ── Формулы в несколько этажей ──────────────────────────────────────────────────────────────────────────────

    /**
     * MathML формулы: «/» — дробь в два этажа, корень — с чертой, степень — вверху, индекс этапа — внизу (s₁ → s с 1).
     * $names — подстановка: символ → обозначение («s₁») или значение с единицей («180 км»). Текст экранируется.
     */
    public static function mathml(array $a, array $names = []): string { return '<math><mrow>' . self::ml($a, $names, 0) . '</mrow></math>'; }

    /** Равенство из частей: деревья, готовые куски MathML (['ml', …]) или значения ['v', «72 км/ч»]. */
    public static function equation(array $parts, array $names = []): string
    {
        $out = [];
        foreach ($parts as $p) $out[] = match ($p[0]) { 'ml' => $p[1], 'v' => self::token($p[1]), default => self::ml($p, $names, 0) };
        return '<math><mrow>' . implode('<mo>=</mo>', $out) . '</mrow></math>';
    }

    /** Обозначение или значение: «s₁» → s с индексом 1; «180 км» → число и единица; «π» → π. */
    public static function token(string $t): string
    {
        $e = static fn(string $x) => htmlspecialchars($x, ENT_QUOTES | ENT_XML1, 'UTF-8');
        // Число в скобках «(−5)» — скобки и число, а не одно имя.
        if (preg_match('/^\((.+)\)$/u', $t, $m)) return '<mo>(</mo>' . self::token($m[1]) . '<mo>)</mo>';
        if (preg_match('/^([−-]?\d[\d\s]*(?:,\d+)?)(?:\s+(.+))?$/u', $t, $m)) return '<mn>' . $e(trim($m[1])) . '</mn>' . (isset($m[2]) ? '<mspace width="0.25em"/><mtext>' . $e($m[2]) . '</mtext>' : '');
        if (preg_match('/^([^\s₀-₉]+?)([₀-₉]+|ср|общ)$/u', $t, $m)) return '<msub><mi>' . $e($m[1]) . '</mi><mn>' . $e(strtr($m[2], ['₀' => '0', '₁' => '1', '₂' => '2', '₃' => '3', '₄' => '4', '₅' => '5', '₆' => '6', '₇' => '7', '₈' => '8', '₉' => '9'])) . '</mn></msub>';
        return '<mi>' . $e($t) . '</mi>';
    }

    private static function ml(array $a, array $names, int $outer): string
    {
        $paren = static fn(string $x) => '<mo>(</mo>' . $x . '<mo>)</mo>';
        switch ($a[0]) {
            case 'n': return '<mn>' . self::num($a[1]) . '</mn>';
            case 's': return self::token($names[$a[1]] ?? ($a[1] === 'pi' ? 'π' : ($a[1] === 'rho' ? 'ρ' : $a[1])));
            case 'm': $s = '<mo>−</mo>' . self::ml($a[1], $names, 3); return $outer > 1 ? $paren($s) : $s;
            case 'f': return $a[1] === 'sqrt' ? '<msqrt>' . self::ml($a[2], $names, 0) . '</msqrt>' : '<mi>' . $a[1] . '</mi>' . $paren(self::ml($a[2], $names, 0));
        }
        [, $o, $l, $r] = $a;
        if ($o === '/') return '<mfrac><mrow>' . self::ml($l, $names, 0) . '</mrow><mrow>' . self::ml($r, $names, 0) . '</mrow></mfrac>';
        if ($o === '^') {
            if ($r[0] === 'n' && $r[1] === 0.5) return '<msqrt>' . self::ml($l, $names, 0) . '</msqrt>';
            $base = self::ml($l, $names, 4);
            // Значение с единицей в основании степени — в скобках: (5 см)².
            if ($l[0] === 's' && isset($names[$l[1]]) && preg_match('/\s/u', $names[$l[1]])) $base = $paren($base);
            return '<msup><mrow>' . $base . '</mrow><mrow>' . self::ml($r, $names, 0) . '</mrow></msup>';
        }
        $p = self::PREC[$o];
        $sign = match ($o) { '+' => '<mo>+</mo>', '-' => '<mo>−</mo>', '*' => ($l[0] === 'n' && $r[0] !== 'n' && !($r[0] === 's' && isset($names[$r[1]]))) ? '<mo>&#8290;</mo>' : '<mo>·</mo>' };
        $s = self::ml($l, $names, $p) . $sign . self::ml($r, $names, $o === '-' || $o === '*' ? $p + 1 : $p);
        return $p < $outer ? $paren($s) : $s;
    }

    // ── Многочлены ──────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Коэффициенты многочлена не выше второй степени по $x: [a, b, c] для a·x² + b·x + c, или null, если выражение
     * не такое (проверка в пяти точках). Коэффициенты округляются до 10⁻⁹ — для школьных уравнений это точные числа.
     */
    public static function polynomial(string $expr, string $x, array $fixed = []): ?array
    {
        $f = static function (float $t) use ($expr, $x, $fixed): ?float { try { return RitaExpression::evaluate($expr, [$x => $t] + $fixed); } catch (InvalidArgumentException) { return null; } };
        $f0 = $f(0.0); $f1 = $f(1.0); $fm = $f(-1.0);
        if ($f0 === null || $f1 === null || $fm === null) return null;
        $c = $f0; $a = ($f1 + $fm) / 2 - $c; $b = ($f1 - $fm) / 2;
        foreach ([2.0, -3.0, 0.5] as $t) { $v = $f($t); if ($v === null || abs($v - ($a * $t * $t + $b * $t + $c)) > 1e-7 * max(1.0, abs($v))) return null; }
        $r = static fn($v) => abs($v - round($v, 9)) < 1e-12 ? round($v, 9) : $v;
        return [$r($a), $r($b), $r($c)];
    }
}
