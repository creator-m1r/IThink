<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaAlgebra.php';
require_once __DIR__ . '/../../knowledge/rules/RitaExpression.php';

/**
 * Виды задач с развёрнутым решением (Rita/docs/37-SOLUTION.md, раздел 11): система линейных уравнений, неравенство
 * с одной переменной, задача на проценты. Ядро узнаёт вид (parse*) и выбирает его таблицей consciousness.kind, сердце
 * считает (system, inequalityRoots, percent), ядро проверяет итог и строит решение (RitaSolution).
 */
final class RitaKinds
{
    // ── Разбор ──────────────────────────────────────────────────────────────────────────────────────────────────

    /** Части текста с формулами: по «;», переводу строки, «, » и « и ». */
    private static function parts(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\s*;\s*|\n|,\s+|\s+и\s+/u', $text) ?: []), static fn($p) => $p !== ''));
    }

    /** Самый длинный отрезок формулы в части: латиница, числа, знаки, отношения. */
    private static function formula(string $part): ?string
    {
        preg_match_all('/[A-Za-z0-9_.,+\-−*\/^()=<>≤≥\s²³]+/u', $part, $m);
        $best = null;
        foreach ($m[0] as $run) {
            $run = trim($run, " \t\n,.");
            if (!preg_match('/[A-Za-z]/', $run) || !preg_match('/[=<>≤≥]/u', $run)) continue;
            if ($best === null || strlen($run) > strlen($best)) $best = $run;
        }
        if ($best === null) return null;
        $e = str_replace(['−', '²', '³', '≤', '≥'], ['-', '^2', '^3', '<=', '>='], $best);
        return preg_replace('/(\d),(\d)/', '$1.$2', $e) ?? $e;
    }

    private static function side(string $s): string
    {
        $s = RitaCore::implicit(trim($s));
        return preg_replace('/(^|\()\s*-/', '${1}0-', $s) ?? $s;
    }

    private static function vars(string $expr): array { return array_values(array_diff(RitaExpression::names($expr), ['pi'])); }

    /**
     * Система линейных уравнений: от двух до трёх уравнений с тем же числом неизвестных. → { equations: [исходные],
     * vars, A, b } или null. Линейность проверяется вычислением в нескольких точках.
     */
    public static function parseSystem(string $text): ?array
    {
        $eqs = [];
        foreach (self::parts($text) as $p) {
            $f = self::formula($p);
            if ($f === null || preg_match('/[<>]/', $f) || substr_count($f, '=') !== 1) continue;
            [$l, $r] = explode('=', $f, 2);
            $eqs[] = ['shown' => trim($l) . ' = ' . trim($r), 'f' => '(' . self::side($l) . ')-(' . self::side($r) . ')'];
        }
        if (count($eqs) < 2 || count($eqs) > 3) return null;
        $vars = []; foreach ($eqs as $e) { try { RitaExpression::validate($e['f'], self::vars($e['f'])); } catch (InvalidArgumentException) { return null; } $vars = [...$vars, ...self::vars($e['f'])]; }
        $vars = array_values(array_unique($vars)); sort($vars);
        if (count($vars) !== count($eqs)) return null;
        $A = []; $b = [];
        foreach ($eqs as $e) {
            $at = static fn(array $p) => RitaExpression::evaluate($e['f'], $p);
            $zero = array_fill_keys($vars, 0.0);
            try {
                $c = $at($zero); $row = [];
                foreach ($vars as $v) $row[] = self::clean($at([$v => 1.0] + $zero) - $c);
                foreach ([[1.5, -2.0, 3.0], [-0.5, 4.0, 2.5]] as $pt) {
                    $p = []; foreach ($vars as $k => $v) $p[$v] = $pt[$k];
                    $lin = $c; foreach ($vars as $k => $v) $lin += $row[$k] * $p[$v];
                    if (abs($at($p) - $lin) > 1e-9 * max(1.0, abs($lin))) return null;
                }
            } catch (InvalidArgumentException) { return null; }
            $A[] = $row; $b[] = self::clean(-$c);
        }
        return ['equations' => array_column($eqs, 'shown'), 'vars' => $vars, 'A' => $A, 'b' => $b];
    }

    /** Неравенство с одной переменной: «2x − 3 > 5», «x² − 5x + 6 ≤ 0». → { shown, f, op, var, poly } или null. */
    public static function parseInequality(string $text): ?array
    {
        $f = self::formula($text);
        if ($f === null || !preg_match('/^(.+?)(<=|>=|<|>)(.+)$/', $f, $m) || preg_match('/[<>]/', $m[3])) return null;
        $expr = '(' . self::side($m[1]) . ')-(' . self::side($m[3]) . ')';
        try { RitaExpression::validate($expr, self::vars($expr)); } catch (InvalidArgumentException) { return null; }
        $vars = self::vars($expr);
        if (count($vars) !== 1) return null;
        $poly = RitaAlgebra::polynomial($expr, $vars[0]);
        $op = ['<=' => '≤', '>=' => '≥', '<' => '<', '>' => '>'][$m[2]];
        return ['shown' => trim($m[1]) . " {$op} " . trim($m[3]), 'f' => $expr, 'op' => $op, 'var' => $vars[0], 'poly' => $poly];
    }

    private static function num(string $s): float { return (float)str_replace([',', ' '], ['.', ''], $s); }

    /**
     * Задача на проценты. Виды: of — «найди 15 % от 240»; share — «сколько процентов составляет 30 от 120»;
     * whole — «найди число, 15 % которого равны 36»; change — «число увеличили на 20 % и получили 360, найди число».
     */
    public static function parsePercent(string $text): ?array
    {
        $t = str_replace(['ё', '−'], ['е', '-'], mb_strtolower($text));
        $n = '(\d+(?:[.,]\d+)?)'; $pct = '\s*(?:%|процент\w*)';
        if (preg_match("/{$n}{$pct}\s+от\s+(?:числа\s+)?{$n}/u", $t, $m) && !preg_match('/сколько\s+процент|какой\s+процент|какую\s+часть/u', $t)) return ['kind' => 'of', 'p' => self::num($m[1]), 'n' => self::num($m[2])];
        if (preg_match('/(?:сколько\s+процентов|какой\s+процент|какую\s+часть\s+в\s+процентах)\s+(?:составля\w+\s+)?(?:число\s+)?' . $n . '\s+от\s+(?:числа\s+)?' . $n . '/u', $t, $m)) return ['kind' => 'share', 'a' => self::num($m[1]), 'n' => self::num($m[2])];
        if (preg_match("/{$n}{$pct}\s+(?:которого|которой|числа|от\s+числа)\s+(?:равн\w+|составля\w+)\s+{$n}/u", $t, $m)) return ['kind' => 'whole', 'p' => self::num($m[1]), 'a' => self::num($m[2])];
        if (preg_match("/(увелич\w+|повыс\w+|вырос\w*|подорож\w+|уменьш\w+|сниз\w+|подешев\w+)\s+на\s+{$n}{$pct}.*?(?:получ\w+|стал\w*|стоит|равн\w+)\s+{$n}/u", $t, $m)) {
            $up = (bool)preg_match('/^(увелич|повыс|вырос|подорож)/u', $m[1]);
            return ['kind' => 'change', 'p' => self::num($m[2]), 'a' => self::num($m[3]), 'up' => $up];
        }
        return null;
    }

    // ── Счёт (сердце) ───────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Метод Гаусса с записью каждого действия: вычитание строки, умноженной на число, затем обратный ход.
     * → { status: one|none|many, x, det, steps: [{say, A, b}] }.
     */
    public static function system(array $A, array $b): array
    {
        $n = count($A); $steps = []; $det = 1.0;
        for ($k = 0; $k < $n; $k++) {
            // Как в школе: уравнения меняются местами, только если при неизвестном стоит ноль.
            $p = $k; if (abs($A[$k][$k]) < 1e-12) for ($i = $k + 1; $i < $n; $i++) if (abs($A[$i][$k]) > 1e-12) { $p = $i; break; }
            if (abs($A[$p][$k]) < 1e-12) { $det = 0.0; continue; }
            if ($p !== $k) { [$A[$k], $A[$p]] = [$A[$p], $A[$k]]; [$b[$k], $b[$p]] = [$b[$p], $b[$k]]; $det = -$det; $steps[] = ['say' => 'меняем местами уравнения ' . ($k + 1) . ' и ' . ($p + 1) . ', чтобы при неизвестном стоял ненулевой коэффициент', 'A' => $A, 'b' => $b]; }
            $det *= $A[$k][$k];
            for ($i = $k + 1; $i < $n; $i++) {
                if (abs($A[$i][$k]) < 1e-15) continue;
                $m = $A[$i][$k] / $A[$k][$k];
                for ($j = $k; $j < $n; $j++) $A[$i][$j] = self::clean($A[$i][$j] - $m * $A[$k][$j]);
                $b[$i] = self::clean($b[$i] - $m * $b[$k]);
                $steps[] = ['say' => 'из уравнения ' . ($i + 1) . ' вычитаем уравнение ' . ($k + 1) . ', умноженное на ' . RitaCore::fmt($m) . ' — исключаем неизвестное', 'A' => $A, 'b' => $b, 'row' => $i];
            }
        }
        for ($i = 0; $i < $n; $i++) if (array_sum(array_map('abs', $A[$i])) < 1e-12) {
            return ['status' => abs($b[$i]) < 1e-12 ? 'many' : 'none', 'x' => [], 'det' => 0.0, 'steps' => $steps];
        }
        $x = array_fill(0, $n, 0.0);
        for ($i = $n - 1; $i >= 0; $i--) {
            $s = $b[$i]; for ($j = $i + 1; $j < $n; $j++) $s -= $A[$i][$j] * $x[$j];
            $x[$i] = self::clean($s / $A[$i][$i]);
        }
        return ['status' => 'one', 'x' => $x, 'det' => self::clean($det), 'steps' => $steps];
    }

    /** Корни многочлена не выше второй степени (для неравенства). */
    public static function polyRoots(array $poly): array
    {
        [$a, $b, $c] = $poly;
        if ($a == 0.0) return $b == 0.0 ? [] : [self::clean(-$c / $b)];
        $D = $b * $b - 4 * $a * $c;
        if ($D < -1e-12) return [];
        if (abs($D) <= 1e-12) return [self::clean(-$b / (2 * $a))];
        $r = [self::clean((-$b - sqrt($D)) / (2 * $a)), self::clean((-$b + sqrt($D)) / (2 * $a))]; sort($r);
        return $r;
    }

    /** Проценты: значение и запись действия. */
    public static function percent(array $q): array
    {
        return match ($q['kind']) {
            'of' => ['value' => self::clean($q['n'] * $q['p'] / 100)],
            'share' => ['value' => self::clean($q['a'] / $q['n'] * 100)],
            'whole' => ['value' => self::clean($q['a'] * 100 / $q['p'])],
            'change' => ['value' => self::clean($q['a'] / (1 + ($q['up'] ? 1 : -1) * $q['p'] / 100))],
        };
    }

    public static function clean(float $v): float
    {
        $r = round($v, 9);
        return abs($r - round($r)) < 1e-9 ? (float)round($r) : $r;
    }

    // ── Запись ──────────────────────────────────────────────────────────────────────────────────────────────────

    /** Линейное уравнение по коэффициентам: «2x + 3y = 12». */
    public static function linear(array $row, float $rhs, array $vars): string
    {
        $out = '';
        foreach ($vars as $k => $v) {
            $c = $row[$k]; if ($c == 0.0) continue;
            $abs = abs($c); $num = $abs == 1.0 ? '' : RitaCore::fmt($abs);
            $out .= ($out === '' ? ($c < 0 ? '−' : '') : ($c < 0 ? ' − ' : ' + ')) . $num . $v;
        }
        return ($out === '' ? '0' : $out) . ' = ' . RitaCore::fmt($rhs);
    }
}
