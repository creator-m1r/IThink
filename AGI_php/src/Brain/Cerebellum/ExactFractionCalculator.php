<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;
use RangeException;

/**
 * Exact rational arithmetic over integer pairs and small expression units.
 *
 * Parses decimal/comma numbers into reduced fractions, performs + - * / :
 * and bounded integer powers, evaluates simple arithmetic token streams with
 * parentheses and unary minus, and formats results as integer, fraction or
 * terminating decimal. No floating point is used in arithmetic.
 */
final class ExactFractionCalculator
{
    public const FORMAT = 'ithink-exact-fraction/1';
    public const MAX_POWER = 64;

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? 'fraction';
        if (!is_string($operation)) {
            throw new InvalidArgumentException('operation must be a string.');
        }
        $result = match ($operation) {
            'fraction' => self::fraction(is_string($input['value'] ?? null) ? $input['value'] : throw new InvalidArgumentException('fraction requires string value.')),
            'reduce' => self::reduce(
                is_int($input['num'] ?? null) ? $input['num'] : throw new InvalidArgumentException('reduce requires integer num.'),
                is_int($input['den'] ?? null) ? $input['den'] : throw new InvalidArgumentException('reduce requires integer den.')
            ),
            'op' => self::op(
                is_string($input['op'] ?? null) ? $input['op'] : throw new InvalidArgumentException('op requires operator.'),
                $this->fractionPair($input['a'] ?? null, 'a'),
                $this->fractionPair($input['b'] ?? null, 'b')
            ),
            'evaluate' => self::evaluate(is_array($input['units'] ?? null) ? $input['units'] : throw new InvalidArgumentException('evaluate requires units list.')),
            'text' => self::text($this->fractionPair($input['fraction'] ?? null, 'fraction')),
            default => throw new InvalidArgumentException('Unsupported exact fraction operation: ' . $operation),
        };
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'float_used' => false,
            'input_mutated' => false,
        ];
    }

    /** @return array{0:int,1:int} */
    public static function fraction(string $value): array
    {
        if (preg_match('/^[+-]?\d+(?:[.,]\d+)?$/', $value) !== 1) {
            throw new InvalidArgumentException('value must be an integer or decimal number.');
        }
        $normalized = str_replace(',', '.', $value);
        if (!str_contains($normalized, '.')) {
            return [(int) $normalized, 1];
        }
        $sign = str_starts_with($normalized, '-') ? -1 : 1;
        $absolute = ltrim($normalized, '+-');
        [$whole, $fraction] = explode('.', $absolute, 2);
        $den = (int) ('1' . str_repeat('0', strlen($fraction)));
        return self::reduce($sign * ((int) $whole * $den + (int) $fraction), $den);
    }

    public static function gcd(int $a, int $b): int
    {
        $a = abs($a);
        $b = abs($b);
        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }
        return $a === 0 ? 1 : $a;
    }

    /** @return array{0:int,1:int} */
    public static function reduce(int $n, int $d): array
    {
        if ($d === 0) {
            throw new \DivisionByZeroError('E_DIV0');
        }
        if ($d < 0) {
            $n = -$n;
            $d = -$d;
        }
        $g = self::gcd($n, $d);
        return [intdiv($n, $g), intdiv($d, $g)];
    }

    /**
     * @param array{0:int,1:int} $x
     * @param array{0:int,1:int} $y
     * @return array{0:int,1:int}
     */
    public static function op(string $operator, array $x, array $y): array
    {
        return match ($operator) {
            '+' => self::reduce($x[0] * $y[1] + $y[0] * $x[1], $x[1] * $y[1]),
            '-' => self::reduce($x[0] * $y[1] - $y[0] * $x[1], $x[1] * $y[1]),
            '*' => self::reduce($x[0] * $y[0], $x[1] * $y[1]),
            '/', ':' => self::reduce($x[0] * $y[1], $x[1] * $y[0]),
            '^' => self::power($x, $y),
            default => throw new InvalidArgumentException('Unsupported fraction operator: ' . $operator),
        };
    }

    /**
     * @param array{0:int,1:int} $x
     * @param array{0:int,1:int} $y
     * @return array{0:int,1:int}
     */
    private static function power(array $x, array $y): array
    {
        if ($y[1] !== 1 || $y[0] < 0 || $y[0] > self::MAX_POWER) {
            throw new RangeException('E_RANGE');
        }
        $result = [1, 1];
        for ($i = 0; $i < $y[0]; $i++) {
            $result = self::reduce($result[0] * $x[0], $result[1] * $x[1]);
        }
        return $result;
    }

    /**
     * Units: {t|type: 'num'|'op'|'dash', num?: [n,d], text?: string}.
     *
     * @param list<array<string,mixed>> $units
     * @return array{0:int,1:int}|null
     */
    public static function evaluate(array $units): ?array
    {
        $tokens = [];
        foreach ($units as $unit) {
            if (!is_array($unit)) {
                continue;
            }
            $kind = $unit['t'] ?? $unit['type'] ?? '';
            if ($kind === 'num') {
                $num = $unit['num'] ?? null;
                if (!is_array($num) || count($num) !== 2 || !is_int($num[0] ?? null) || !is_int($num[1] ?? null) || $num[1] === 0) {
                    return null;
                }
                $tokens[] = [$num[0], $num[1]];
            } elseif ($kind === 'op' && ($unit['text'] ?? null) !== '=') {
                if (!is_string($unit['text'] ?? null)) {
                    return null;
                }
                $tokens[] = $unit['text'];
            } elseif ($kind === 'dash' && $tokens !== [] && is_array(end($tokens))) {
                $tokens[] = '-';
            }
        }
        if (count($tokens) < 3) {
            return null;
        }
        $index = 0;
        try {
            $value = self::parseSum($tokens, $index);
            return $index === count($tokens) ? $value : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @param array{0:int,1:int} $fraction
     */
    public static function text(array $fraction): string
    {
        [$n, $d] = $fraction;
        if ($d === 0) {
            throw new \DivisionByZeroError('E_DIV0');
        }
        if ($d === 1) {
            return (string) $n;
        }
        $den = $d;
        $power2 = 0;
        $power5 = 0;
        while ($den % 2 === 0) {
            $den = intdiv($den, 2);
            $power2++;
        }
        while ($den % 5 === 0) {
            $den = intdiv($den, 5);
            $power5++;
        }
        if ($den !== 1) {
            return $n . '/' . $d;
        }
        $k = max($power2, $power5);
        if ($k > 15 || abs($n) > intdiv(PHP_INT_MAX, 10 ** $k)) {
            $formatted = sprintf('%.' . min($k, 15) . 'F', $n / $d);
            return str_replace('.', ',', rtrim(rtrim($formatted, '0'), '.'));
        }
        $scaled = intdiv($n * (10 ** $k), $d);
        $sign = $scaled < 0 ? '-' : '';
        $digits = str_pad((string) abs($scaled), $k + 1, '0', STR_PAD_LEFT);
        return $sign . substr($digits, 0, -$k) . ',' . substr($digits, -$k);
    }

    /**
     * @param list<mixed> $tokens
     * @return array{0:int,1:int}
     */
    private static function parseSum(array $tokens, int &$index): array
    {
        $value = self::parseProduct($tokens, $index);
        while (in_array($tokens[$index] ?? null, ['+', '-'], true)) {
            $operator = $tokens[$index++];
            $value = self::op($operator, $value, self::parseProduct($tokens, $index));
        }
        return $value;
    }

    /**
     * @param list<mixed> $tokens
     * @return array{0:int,1:int}
     */
    private static function parseProduct(array $tokens, int &$index): array
    {
        $value = self::parsePower($tokens, $index);
        while (in_array($tokens[$index] ?? null, ['*', '/', ':'], true)) {
            $operator = $tokens[$index++];
            $value = self::op($operator, $value, self::parsePower($tokens, $index));
        }
        return $value;
    }

    /**
     * @param list<mixed> $tokens
     * @return array{0:int,1:int}
     */
    private static function parsePower(array $tokens, int &$index): array
    {
        $value = self::parseAtom($tokens, $index);
        if (($tokens[$index] ?? null) === '^') {
            $index++;
            $value = self::op('^', $value, self::parseAtom($tokens, $index));
        }
        return $value;
    }

    /**
     * @param list<mixed> $tokens
     * @return array{0:int,1:int}
     */
    private static function parseAtom(array $tokens, int &$index): array
    {
        $token = $tokens[$index++] ?? null;
        if ($token === '(') {
            $value = self::parseSum($tokens, $index);
            if (($tokens[$index++] ?? null) !== ')') {
                throw new \RuntimeException('Invalid grouping.');
            }
            return $value;
        }
        if ($token === '-') {
            $value = self::parseAtom($tokens, $index);
            return [-$value[0], $value[1]];
        }
        if (is_array($token) && count($token) === 2) {
            return [$token[0], $token[1]];
        }
        throw new \RuntimeException('Expected number.');
    }

    /**
     * @return array{0:int,1:int}
     */
    private function fractionPair(mixed $value, string $field): array
    {
        if (!is_array($value) || count($value) !== 2 || !array_is_list($value) || !is_int($value[0] ?? null) || !is_int($value[1] ?? null) || $value[1] === 0) {
            throw new InvalidArgumentException($field . ' must be [integer numerator, non-zero integer denominator].');
        }
        return [$value[0], $value[1]];
    }
}
