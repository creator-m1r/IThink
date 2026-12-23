<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use DivisionByZeroError;
use GMP;
use InvalidArgumentException;

/**
 * Exact rational arithmetic on arbitrary-precision GMP integers.
 *
 * A rational is represented internally as [\GMP numerator, \GMP denominator]
 * in lowest terms with a positive denominator. Decimal strings such as
 * "0,25" or "2.5" are converted exactly; explicit base 10 is used when
 * initialising GMP values so leading zeros are never treated as octal.
 *
 * The port keeps the original exact apparatus: fractional identities are
 * decided by exact equality, not floating point approximation.
 */
final class GmpRational
{
    public const FORMAT = 'ithink-gmp-rational/1';

    /** @return array{0:\GMP,1:\GMP} */
    public static function of(int|string|\GMP $n, int|string|\GMP $d = 1): array
    {
        // Explicit base 10: otherwise gmp_init reads a leading zero as octal ("017" = 15).
        $n = gmp_init(is_string($n) ? $n : gmp_strval($n), 10);
        $d = gmp_init(is_string($d) ? $d : gmp_strval($d), 10);
        if (gmp_sign($d) === 0) {
            throw new DivisionByZeroError();
        }
        if (gmp_sign($d) < 0) {
            $n = gmp_neg($n);
            $d = gmp_neg($d);
        }
        $g = gmp_gcd($n, $d);
        return gmp_cmp($g, 1) > 0 ? [gmp_div_q($n, $g), gmp_div_q($d, $g)] : [$n, $d];
    }

    /** Decimal string "0,25" or "2.5" as an exact fraction. */
    public static function dec(string $s): array
    {
        $s = str_replace(',', '.', $s);
        if (!str_contains($s, '.')) {
            return self::of($s);
        }
        [$a, $b] = explode('.', $s, 2);
        return self::of(($a === '' ? '0' : $a) . $b, gmp_pow(10, strlen($b)));
    }

    /**
     * Boundary parser for explicit strings: decimal values and "n/d" fractions.
     * Uses dec() for each decimal part so the conversion remains exact.
     *
     * @return array{0:\GMP,1:\GMP}
     */
    public static function parseValue(mixed $value, string $field = 'value'): array
    {
        if ($value instanceof GMP) {
            return self::of($value);
        }
        if (is_int($value)) {
            return self::of($value);
        }
        if (!is_string($value)) {
            throw new InvalidArgumentException($field . ' must be a rational string or integer.');
        }
        $value = trim($value);
        if ($value === '') {
            throw new InvalidArgumentException($field . ' must not be empty.');
        }
        if (str_contains($value, '/')) {
            $parts = explode('/', $value, 2);
            if (trim($parts[0]) === '' || trim($parts[1]) === '') {
                throw new InvalidArgumentException($field . ' has an incomplete fraction.');
            }
            return self::div(self::dec(trim($parts[0])), self::dec(trim($parts[1])));
        }
        return self::dec($value);
    }

    /** External representation without GMP objects. @return array{num:string,den:string,text:string} */
    public static function export(array $q): array
    {
        return ['num' => gmp_strval($q[0]), 'den' => gmp_strval($q[1]), 'text' => self::text($q)];
    }

    public static function add(array $a, array $b): array
    {
        return self::of($a[0] * $b[1] + $b[0] * $a[1], $a[1] * $b[1]);
    }

    public static function sub(array $a, array $b): array
    {
        return self::of($a[0] * $b[1] - $b[0] * $a[1], $a[1] * $b[1]);
    }

    public static function mul(array $a, array $b): array
    {
        return self::of($a[0] * $b[0], $a[1] * $b[1]);
    }

    public static function div(array $a, array $b): array
    {
        return self::of($a[0] * $b[1], $a[1] * $b[0]);
    }

    public static function neg(array $a): array
    {
        return [gmp_neg($a[0]), $a[1]];
    }

    public static function zero(array $a): bool
    {
        return gmp_sign($a[0]) === 0;
    }

    public static function int(array $a): bool
    {
        return gmp_cmp($a[1], 1) === 0;
    }

    public static function cmp(array $a, array $b): int
    {
        return gmp_cmp($a[0] * $b[1], $b[0] * $a[1]);
    }

    public static function pow(array $a, int $k): array
    {
        if ($k < 0) {
            return self::pow(self::div(self::of(1), $a), -$k);
        }
        return [gmp_pow($a[0], $k), gmp_pow($a[1], $k)];
    }

    public static function float(array $a): float
    {
        return gmp_cmp(gmp_abs($a[0]), gmp_pow(10, 300)) > 0
            ? INF
            : (float) gmp_strval($a[0]) / (float) gmp_strval($a[1]);
    }

    public static function text(array $a): string
    {
        return self::int($a) ? gmp_strval($a[0]) : gmp_strval($a[0]) . '/' . gmp_strval($a[1]);
    }
}
