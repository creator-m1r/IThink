<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Linear algebra over exact GMP rationals: matrices and vectors are lists of
 * rationals. Determinant by elimination, product, sum, transpose, rank and
 * inverse by Gauss-Jordan, dot and cross products. All divisions are exact.
 */
final class ExactLinearAlgebraSolver
{
    public const FORMAT = 'ithink-exact-linear-algebra/1';

    /**
     * Pure operation wrapper used by the internal runtime. Matrix entries are
     * explicit rational strings or integers (for example "1", "0.5", "-3/2").
     *
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public static function analyze(array $input): array
    {
        $allowed = ['operation', 'a', 'b', 'sign'];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown exact linear algebra field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'det';
        if (!is_string($operation) || !in_array($operation, [
            'det', 'mul', 'add', 'transpose', 'rank', 'inverse', 'dot', 'cross', 'text',
        ], true)) {
            throw new InvalidArgumentException(
                'operation must be det, mul, add, transpose, rank, inverse, dot, cross or text.'
            );
        }

        $result = match ($operation) {
            'dot' => self::textRational(self::dot(
                self::vectorInput($input, 'a'),
                self::vectorInput($input, 'b')
            )),
            'cross' => self::textMatrix(self::cross(
                self::vectorInput($input, 'a'),
                self::vectorInput($input, 'b')
            )),
            'det' => self::textRational(self::det(self::matrixInput($input, 'a'))),
            'mul' => self::textMatrix(self::mul(
                self::matrixInput($input, 'a'),
                self::matrixInput($input, 'b')
            )),
            'add' => self::textMatrix(self::add(
                self::matrixInput($input, 'a'),
                self::matrixInput($input, 'b'),
                self::signInput($input)
            )),
            'transpose' => self::textMatrix(self::transpose(self::matrixInput($input, 'a'))),
            'rank' => self::rank(self::matrixInput($input, 'a')),
            'inverse' => (static function (?array $inverse): ?string {
                return $inverse === null ? null : self::textMatrix($inverse);
            })(self::inverse(self::matrixInput($input, 'a'))),
            'text' => self::textAny(
                self::isVectorInput($input['a'] ?? null)
                    ? self::vectorInput($input, 'a')
                    : self::matrixInput($input, 'a')
            ),
        };

        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    private static function isVectorInput(mixed $value): bool
    {
        if (!is_array($value) || !array_is_list($value)) {
            return false;
        }
        return $value !== [] && !is_array($value[0]);
    }

    private static function matrixInput(array $input, string $key): array
    {
        $rows = $input[$key] ?? null;
        if (!is_array($rows) || !array_is_list($rows) || $rows === []) {
            throw new InvalidArgumentException($key . ' must be a non-empty list of rows.');
        }
        $out = [];
        foreach ($rows as $i => $row) {
            if (!is_array($row) || !array_is_list($row)) {
                throw new InvalidArgumentException($key . '[' . $i . '] must be a list of rational entries.');
            }
            $out[$i] = [];
            foreach ($row as $j => $value) {
                $out[$i][$j] = GmpRational::parseValue($value, $key . '[' . $i . '][' . $j . ']');
            }
        }
        return $out;
    }

    private static function vectorInput(array $input, string $key): array
    {
        $values = $input[$key] ?? null;
        if (!is_array($values) || !array_is_list($values) || $values === []) {
            throw new InvalidArgumentException($key . ' must be a non-empty list of rational entries.');
        }
        $out = [];
        foreach ($values as $i => $value) {
            $out[$i] = GmpRational::parseValue($value, $key . '[' . $i . ']');
        }
        return $out;
    }

    private static function signInput(array $input): int
    {
        if (!array_key_exists('sign', $input)) {
            return 1;
        }
        $sign = $input['sign'];
        if ($sign !== 1 && $sign !== -1) {
            throw new InvalidArgumentException('sign must be 1 or -1.');
        }
        return $sign;
    }

    private static function textRational(array $q): string
    {
        return GmpRational::text($q);
    }

    private static function textMatrix(array $m): string
    {
        $text = self::text($m);
        return $text;
    }

    /** @param array $m matrix or vector */
    private static function textAny(array $m): string
    {
        return self::text($m);
    }

    private static function square(array $a): void
    {
        if (count($a) !== count($a[0])) {
            throw new InvalidArgumentException('square');
        }
    }

    /** Determinant by reduction to triangular form: all fraction steps are exact. */
    public static function det(array $a): array
    {
        self::square($a);
        $n = count($a);
        $d = GmpRational::of(1);
        for ($c = 0; $c < $n; $c++) {
            $p = null;
            for ($r = $c; $r < $n; $r++) {
                if (!GmpRational::zero($a[$r][$c])) {
                    $p = $r;
                    break;
                }
            }
            if ($p === null) {
                return GmpRational::of(0);
            }
            if ($p !== $c) {
                [$a[$p], $a[$c]] = [$a[$c], $a[$p]];
                $d = GmpRational::neg($d);
            }
            $d = GmpRational::mul($d, $a[$c][$c]);
            for ($r = $c + 1; $r < $n; $r++) {
                $f = GmpRational::div($a[$r][$c], $a[$c][$c]);
                for ($k = $c; $k < $n; $k++) {
                    $a[$r][$k] = GmpRational::sub(
                        $a[$r][$k],
                        GmpRational::mul($f, $a[$c][$k])
                    );
                }
            }
        }
        return $d;
    }

    public static function mul(array $a, array $b): array
    {
        if (count($a[0]) !== count($b)) {
            throw new InvalidArgumentException('sizes');
        }
        $o = [];
        foreach ($a as $i => $row) {
            foreach (array_keys($b[0]) as $j) {
                $s = GmpRational::of(0);
                foreach ($row as $k => $x) {
                    $s = GmpRational::add($s, GmpRational::mul($x, $b[$k][$j]));
                }
                $o[$i][$j] = $s;
            }
        }
        return $o;
    }

    public static function add(array $a, array $b, int $sign = 1): array
    {
        if (count($a) !== count($b) || count($a[0]) !== count($b[0])) {
            throw new InvalidArgumentException('sizes');
        }
        $o = [];
        foreach ($a as $i => $row) {
            foreach ($row as $j => $x) {
                $o[$i][$j] = $sign > 0
                    ? GmpRational::add($x, $b[$i][$j])
                    : GmpRational::sub($x, $b[$i][$j]);
            }
        }
        return $o;
    }

    public static function transpose(array $a): array
    {
        $o = [];
        foreach ($a as $i => $row) {
            foreach ($row as $j => $x) {
                $o[$j][$i] = $x;
            }
        }
        return $o;
    }

    /** Echelon form: rank and Gauss inverse. */
    public static function rank(array $a): int
    {
        $rows = count($a);
        $cols = count($a[0]);
        $r = 0;
        for ($c = 0; $c < $cols && $r < $rows; $c++) {
            $p = null;
            for ($i = $r; $i < $rows; $i++) {
                if (!GmpRational::zero($a[$i][$c])) {
                    $p = $i;
                    break;
                }
            }
            if ($p === null) {
                continue;
            }
            [$a[$p], $a[$r]] = [$a[$r], $a[$p]];
            for ($i = $r + 1; $i < $rows; $i++) {
                $f = GmpRational::div($a[$i][$c], $a[$r][$c]);
                for ($k = $c; $k < $cols; $k++) {
                    $a[$i][$k] = GmpRational::sub(
                        $a[$i][$k],
                        GmpRational::mul($f, $a[$r][$k])
                    );
                }
            }
            $r++;
        }
        return $r;
    }

    public static function inverse(array $a): ?array
    {
        self::square($a);
        $n = count($a);
        foreach ($a as $i => &$row) {
            for ($j = 0; $j < $n; $j++) {
                $row[] = GmpRational::of($i === $j ? 1 : 0);
            }
        }
        unset($row);
        for ($c = 0; $c < $n; $c++) {
            $p = null;
            for ($r = $c; $r < $n; $r++) {
                if (!GmpRational::zero($a[$r][$c])) {
                    $p = $r;
                    break;
                }
            }
            if ($p === null) {
                return null;
            }
            [$a[$p], $a[$c]] = [$a[$c], $a[$p]];
            $inv = GmpRational::div(GmpRational::of(1), $a[$c][$c]);
            foreach ($a[$c] as $k => $x) {
                $a[$c][$k] = GmpRational::mul($x, $inv);
            }
            for ($r = 0; $r < $n; $r++) {
                if ($r !== $c && !GmpRational::zero($a[$r][$c])) {
                    $f = $a[$r][$c];
                    foreach ($a[$c] as $k => $x) {
                        $a[$r][$k] = GmpRational::sub($a[$r][$k], GmpRational::mul($f, $x));
                    }
                }
            }
        }
        return array_map(static fn($row) => array_slice($row, $n), $a);
    }

    public static function dot(array $a, array $b): array
    {
        if (count($a) !== count($b)) {
            throw new InvalidArgumentException('sizes');
        }
        $s = GmpRational::of(0);
        foreach ($a as $i => $x) {
            $s = GmpRational::add($s, GmpRational::mul($x, $b[$i]));
        }
        return $s;
    }

    public static function cross(array $a, array $b): array
    {
        if (count($a) !== 3 || count($b) !== 3) {
            throw new InvalidArgumentException('sizes');
        }
        $m = static fn($i, $j) => GmpRational::sub(
            GmpRational::mul($a[$i], $b[$j]),
            GmpRational::mul($a[$j], $b[$i])
        );
        return [$m(1, 2), $m(2, 0), $m(0, 1)];
    }

    public static function text(array $m): string
    {
        $row = static fn(array $r) => '[' . implode(', ', array_map([GmpRational::class, 'text'], $r)) . ']';
        return is_array($m[0][0] ?? null)
            ? '[' . implode(', ', array_map($row, $m)) . ']'
            : $row($m);
    }
}
