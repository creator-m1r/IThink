<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaPoly.php';

/** Линейная алгебра над точными дробями (Rita/docs/73-MATH-FORMAL.md): матрицы и векторы — списки дробей RitaQ. */
final class RitaLinear
{
    private static function square(array $a): void { if (count($a) !== count($a[0])) throw new InvalidArgumentException('square'); }
    /** Определитель приведением к треугольному виду: шаги над дробями точны. */
    public static function det(array $a): array
    {
        self::square($a);
        $n = count($a); $d = RitaQ::of(1);
        for ($c = 0; $c < $n; $c++) {
            $p = null;
            for ($r = $c; $r < $n; $r++) if (!RitaQ::zero($a[$r][$c])) { $p = $r; break; }
            if ($p === null) return RitaQ::of(0);
            if ($p !== $c) { [$a[$p], $a[$c]] = [$a[$c], $a[$p]]; $d = RitaQ::neg($d); }
            $d = RitaQ::mul($d, $a[$c][$c]);
            for ($r = $c + 1; $r < $n; $r++) {
                $f = RitaQ::div($a[$r][$c], $a[$c][$c]);
                for ($k = $c; $k < $n; $k++) $a[$r][$k] = RitaQ::sub($a[$r][$k], RitaQ::mul($f, $a[$c][$k]));
            }
        }
        return $d;
    }
    public static function mul(array $a, array $b): array
    {
        if (count($a[0]) !== count($b)) throw new InvalidArgumentException('sizes');
        $o = [];
        foreach ($a as $i => $row) foreach (array_keys($b[0]) as $j) {
            $s = RitaQ::of(0);
            foreach ($row as $k => $x) $s = RitaQ::add($s, RitaQ::mul($x, $b[$k][$j]));
            $o[$i][$j] = $s;
        }
        return $o;
    }
    public static function add(array $a, array $b, int $sign = 1): array
    {
        if (count($a) !== count($b) || count($a[0]) !== count($b[0])) throw new InvalidArgumentException('sizes');
        $o = [];
        foreach ($a as $i => $row) foreach ($row as $j => $x) $o[$i][$j] = $sign > 0 ? RitaQ::add($x, $b[$i][$j]) : RitaQ::sub($x, $b[$i][$j]);
        return $o;
    }
    public static function transpose(array $a): array { $o = []; foreach ($a as $i => $row) foreach ($row as $j => $x) $o[$j][$i] = $x; return $o; }
    /** Ступенчатый вид: ранг и обратная по Гауссу. */
    public static function rank(array $a): int
    {
        $rows = count($a); $cols = count($a[0]); $r = 0;
        for ($c = 0; $c < $cols && $r < $rows; $c++) {
            $p = null;
            for ($i = $r; $i < $rows; $i++) if (!RitaQ::zero($a[$i][$c])) { $p = $i; break; }
            if ($p === null) continue;
            [$a[$p], $a[$r]] = [$a[$r], $a[$p]];
            for ($i = $r + 1; $i < $rows; $i++) {
                $f = RitaQ::div($a[$i][$c], $a[$r][$c]);
                for ($k = $c; $k < $cols; $k++) $a[$i][$k] = RitaQ::sub($a[$i][$k], RitaQ::mul($f, $a[$r][$k]));
            }
            $r++;
        }
        return $r;
    }
    public static function inverse(array $a): ?array
    {
        self::square($a);
        $n = count($a);
        foreach ($a as $i => &$row) for ($j = 0; $j < $n; $j++) $row[] = RitaQ::of($i === $j ? 1 : 0);
        unset($row);
        for ($c = 0; $c < $n; $c++) {
            $p = null;
            for ($r = $c; $r < $n; $r++) if (!RitaQ::zero($a[$r][$c])) { $p = $r; break; }
            if ($p === null) return null;
            [$a[$p], $a[$c]] = [$a[$c], $a[$p]];
            $inv = RitaQ::div(RitaQ::of(1), $a[$c][$c]);
            foreach ($a[$c] as $k => $x) $a[$c][$k] = RitaQ::mul($x, $inv);
            for ($r = 0; $r < $n; $r++) if ($r !== $c && !RitaQ::zero($a[$r][$c])) {
                $f = $a[$r][$c];
                foreach ($a[$c] as $k => $x) $a[$r][$k] = RitaQ::sub($a[$r][$k], RitaQ::mul($f, $x));
            }
        }
        return array_map(fn($row) => array_slice($row, $n), $a);
    }
    public static function dot(array $a, array $b): array
    {
        if (count($a) !== count($b)) throw new InvalidArgumentException('sizes');
        $s = RitaQ::of(0);
        foreach ($a as $i => $x) $s = RitaQ::add($s, RitaQ::mul($x, $b[$i]));
        return $s;
    }
    public static function cross(array $a, array $b): array
    {
        if (count($a) !== 3 || count($b) !== 3) throw new InvalidArgumentException('sizes');
        $m = fn($i, $j) => RitaQ::sub(RitaQ::mul($a[$i], $b[$j]), RitaQ::mul($a[$j], $b[$i]));
        return [$m(1, 2), $m(2, 0), $m(0, 1)];
    }
    public static function text(array $m): string
    {
        $row = fn(array $r) => '[' . implode(', ', array_map([RitaQ::class, 'text'], $r)) . ']';
        return is_array($m[0][0] ?? null) ? '[' . implode(', ', array_map($row, $m)) . ']' : $row($m);
    }
}
