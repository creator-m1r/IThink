<?php
declare(strict_types=1);

/**
 * Восприятие (уровень 0, 05-SENTENCE): знаки → единицы. Слова, числа (целые и десятичные — точной дробью),
 * знаки действий, тире, знаки препинания. Регистр первой буквы сохраняется: по нему узнаются имена.
 */
final class RitaPerceive
{
    /** @return list<array{t: string, text: string, low?: string, cap?: bool, num?: array{0: int, 1: int}}> */
    public function units(string $text): array
    {
        $text = str_replace("\u{00A0}", ' ', trim($text));
        // × — знак размера («1200×800»), а не умножения: умножение — звёздочка.
        preg_match_all('/(\d+(?:[.,]\d+)?)|([\p{L}]+(?:-[\p{L}]+)*)|(\s[-–—]\s|^[-–—]\s|[–—])|([+\-*\/:=^()×])|([?!.,;…«»"])/u', $text, $m, PREG_SET_ORDER);
        $out = [];
        foreach ($m as $g) {
            if (($g[1] ?? '') !== '') $out[] = ['t' => 'num', 'text' => $g[1], 'num' => self::fraction($g[1])];
            elseif (($g[2] ?? '') !== '') {
                $low = RitaWord::norm($g[2]);
                $out[] = ['t' => 'word', 'text' => $g[2], 'low' => $low, 'cap' => mb_substr($g[2], 0, 1) !== mb_strtolower(mb_substr($g[2], 0, 1))];
            } elseif (($g[3] ?? '') !== '') $out[] = ['t' => 'dash', 'text' => '—'];
            elseif (($g[4] ?? '') !== '') $out[] = ['t' => 'op', 'text' => $g[4]];
            elseif (($g[5] ?? '') !== '') $out[] = ['t' => 'punct', 'text' => $g[5]];
        }
        return $out;
    }

    /** «2,5» → [5, 2]: числитель и знаменатель, без чисел с плавающей точкой. */
    public static function fraction(string $s): array
    {
        $s = str_replace(',', '.', $s);
        if (!str_contains($s, '.')) return [(int)$s, 1];
        [$a, $b] = explode('.', $s, 2);
        $den = (int)('1' . str_repeat('0', strlen($b)));
        return RitaArith::reduce((int)$a * $den + (int)$b, $den);
    }
}

/** Точная арифметика дробей на целых (13-SCIENCE): сложение, вычитание, умножение, деление, степень. */
final class RitaArith
{
    public static function gcd(int $a, int $b): int { $a = abs($a); $b = abs($b); while ($b !== 0) [$a, $b] = [$b, $a % $b]; return $a === 0 ? 1 : $a; }

    public static function reduce(int $n, int $d): array
    {
        if ($d === 0) throw new DivisionByZeroError('E_DIV0');
        if ($d < 0) { $n = -$n; $d = -$d; }
        $g = self::gcd($n, $d);
        return [intdiv($n, $g), intdiv($d, $g)];
    }

    public static function op(string $op, array $x, array $y): array
    {
        return match ($op) {
            '+' => self::reduce($x[0] * $y[1] + $y[0] * $x[1], $x[1] * $y[1]),
            '-' => self::reduce($x[0] * $y[1] - $y[0] * $x[1], $x[1] * $y[1]),
            '*' => self::reduce($x[0] * $y[0], $x[1] * $y[1]),
            '/', ':' => self::reduce($x[0] * $y[1], $x[1] * $y[0]),
            '^' => self::pow($x, $y),
        };
    }

    private static function pow(array $x, array $y): array
    {
        if ($y[1] !== 1 || $y[0] < 0 || $y[0] > 64) throw new RangeException('E_RANGE');
        $r = [1, 1];
        for ($i = 0; $i < $y[0]; $i++) $r = self::reduce($r[0] * $x[0], $r[1] * $x[1]);
        return $r;
    }

    /**
     * Выражение из единиц восприятия: числа, + - * / : ^, скобки. Приоритеты — обычные. → дробь или null.
     * @param list<array<string, mixed>> $units
     */
    public static function evaluate(array $units): ?array
    {
        $toks = [];
        foreach ($units as $u) {
            if ($u['t'] === 'num') $toks[] = $u['num'];
            elseif ($u['t'] === 'op' && $u['text'] !== '=') $toks[] = $u['text'];
            elseif ($u['t'] === 'dash' && $toks && is_array(end($toks))) $toks[] = '-';
        }
        if (count($toks) < 3) return null;
        $i = 0;
        try {
            $v = self::sum($toks, $i);
            return $i === count($toks) ? $v : null;
        } catch (Throwable) { return null; }
    }

    private static function sum(array $t, int &$i): array
    {
        $a = self::prod($t, $i);
        while (in_array($t[$i] ?? null, ['+', '-'], true)) { $op = $t[$i++]; $a = self::op($op, $a, self::prod($t, $i)); }
        return $a;
    }

    private static function prod(array $t, int &$i): array
    {
        $a = self::power($t, $i);
        while (in_array($t[$i] ?? null, ['*', '/', ':'], true)) { $op = $t[$i++]; $a = self::op($op, $a, self::power($t, $i)); }
        return $a;
    }

    private static function power(array $t, int &$i): array
    {
        $a = self::atom($t, $i);
        if (($t[$i] ?? null) === '^') { $i++; $a = self::op('^', $a, self::atom($t, $i)); }
        return $a;
    }

    private static function atom(array $t, int &$i): array
    {
        $x = $t[$i++] ?? null;
        if ($x === '(') { $v = self::sum($t, $i); if (($t[$i++] ?? null) !== ')') throw new RuntimeException('скобка'); return $v; }
        if ($x === '-') { $v = self::atom($t, $i); return [-$v[0], $v[1]]; }
        if (is_array($x)) return $x;
        throw new RuntimeException('число');
    }

    /** Запись дроби: целое, «7/2» или конечная десятичная «3,5». */
    public static function text(array $f): string
    {
        [$n, $d] = $f;
        if ($d === 1) return (string)$n;
        $dd = $d; $p2 = 0; $p5 = 0;
        while ($dd % 2 === 0) { $dd = intdiv($dd, 2); $p2++; }
        while ($dd % 5 === 0) { $dd = intdiv($dd, 5); $p5++; }
        if ($dd !== 1) return "{$n}/{$d}";
        $k = max($p2, $p5);
        // Длинная десятичная (2,00708992315): n·10ᵏ не помещается в целое — запись через число с плавающей точкой.
        if ($k > 15 || abs($n) > intdiv(PHP_INT_MAX, 10 ** $k)) return str_replace('.', ',', rtrim(rtrim(sprintf('%.' . min($k, 15) . 'F', $n / $d), '0'), '.'));
        $scaled = intdiv($n * (10 ** $k), $d);
        $sign = $scaled < 0 ? '-' : '';
        $s = str_pad((string)abs($scaled), $k + 1, '0', STR_PAD_LEFT);
        return $sign . substr($s, 0, -$k) . ',' . substr($s, -$k);
    }
}
