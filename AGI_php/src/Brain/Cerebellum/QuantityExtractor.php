<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Explicit quantity extraction: value, written unit, value in base units and
 * dimension. Units and aliases are supplied as data; no database is opened.
 *
 * Supports unit forms from the supplied registry, aliases, compound units via
 * "/", "·", "*", integer powers ²/³/2/3, and case-insensitive fallback only
 * when the lowercase form is unambiguous.
 */
final class QuantityExtractor
{
    public const FORMAT = 'ithink-quantity-extractor/1';

    /** @var list<array<string,mixed>> */
    private array $unitRows;

    /** @var list<array<string,mixed>> */
    private array $aliasRows;

    /** @var array<string,array<string,mixed>> */
    private array $unitsByForm = [];

    /** @var array<string,string> */
    private array $aliases = [];

    /** @var array<string,string>|null */
    private ?array $cased = null;

    /** @var array<string,array{dim: array<string,int|float>, f: float}|null> */
    private array $cache = [];

    /**
     * @param list<array<string,mixed>> $units rows {form, base, num, den}
     * @param list<array<string,mixed>> $aliases rows {form, same}
     */
    public function __construct(array $units = [], array $aliases = [])
    {
        $this->setData($units, $aliases);
    }

    /**
     * @param list<array<string,mixed>> $units
     * @param list<array<string,mixed>> $aliases
     */
    private function setData(array $units, array $aliases): void
    {
        $this->unitRows = [];
        $this->aliasRows = [];
        $this->unitsByForm = [];
        $this->aliases = [];
        $this->cased = null;
        $this->cache = [];
        foreach ($units as $row) {
            if (!is_array($row) || !is_string($row['form'] ?? null) || $row['form'] === '') {
                throw new InvalidArgumentException('units rows require a non-empty form string.');
            }
            if (!is_string($row['base'] ?? null)) {
                throw new InvalidArgumentException('units rows require a base string.');
            }
            $this->unitRows[] = [
                'form' => $row['form'],
                'base' => $row['base'],
                'num' => (int) ($row['num'] ?? 1),
                'den' => (int) ($row['den'] ?? 1),
            ];
            $this->unitsByForm[$row['form']] = end($this->unitRows);
        }
        foreach ($aliases as $row) {
            if (!is_array($row) || !is_string($row['form'] ?? null) || $row['form'] === '') {
                throw new InvalidArgumentException('aliases rows require a non-empty form string.');
            }
            if (!is_string($row['same'] ?? null)) {
                throw new InvalidArgumentException('aliases rows require a same string.');
            }
            $this->aliasRows[] = ['form' => $row['form'], 'same' => $row['same']];
            $this->aliases[$row['form']] = $row['same'];
        }
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $allowed = ['operation', 'text', 'unit', 'depth', 'a', 'b', 'units', 'aliases'];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown quantity extractor field: ' . $key . '.');
            }
        }
        $extractor = $this;
        if (array_key_exists('units', $input) || array_key_exists('aliases', $input)) {
            $units = $input['units'] ?? $this->unitRows;
            $aliases = $input['aliases'] ?? $this->aliasRows;
            if (!is_array($units) || !is_array($aliases)) {
                throw new InvalidArgumentException('units and aliases must be lists.');
            }
            $extractor = new self(array_values($units), array_values($aliases));
        }
        $operation = $input['operation'] ?? 'extract';
        if (!is_string($operation) || !in_array($operation, ['extract', 'unit_of', 'same_dim'], true)) {
            throw new InvalidArgumentException('operation must be extract, unit_of or same_dim.');
        }
        $result = match ($operation) {
            'extract' => $extractor->extract($this->requireString($input, 'text')),
            'unit_of' => $extractor->unitOf(
                $this->requireString($input, 'unit'),
                $this->optionalDepth($input)
            ),
            'same_dim' => $extractor->sameDim(
                $this->requireDimensions($input, 'a'),
                $this->requireDimensions($input, 'b')
            ),
        };
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
        ];
    }

    /**
     * All quantities found in the text in order.
     *
     * @return list<array{value: float, unit: string, si: float, dim: array<string,int|float>, at: int, before: string}>
     */
    public function extract(string $text): array
    {
        $out = [];
        if (preg_match_all(
            '/(?<![\p{L}\d])(\d+(?:[.,]\d+)?)\s*([\p{L}°][\p{L}°²³23]*(?:\s*[\/·*]\s*[\p{L}°][\p{L}°²³23]*)*)?/u',
            $text,
            $matches,
            PREG_SET_ORDER | PREG_OFFSET_CAPTURE
        ) === 0) {
            return [];
        }
        foreach ($matches as $hit) {
            $value = (float) str_replace(',', '.', $hit[1][0]);
            $raw = isset($hit[2]) ? trim((string) $hit[2][0]) : '';
            $unit = null;
            $parsed = null;
            if ($raw !== '') {
                $parts = preg_split('/(?<=[^\s\/·*])\s+(?=[^\s\/·*])/u', $raw) ?: [$raw];
                for ($k = count($parts); $k > 0 && $parsed === null; $k--) {
                    $candidate = implode(' ', array_slice($parts, 0, $k));
                    $parsed = $this->unitOf((string) preg_replace('/\s*([\/·*])\s*/u', '$1', $candidate));
                    if ($parsed !== null) {
                        $unit = $candidate;
                    }
                }
            }
            $at = (int) $hit[1][1];
            $before = mb_strtolower(mb_substr(substr($text, 0, $at), -40));
            $out[] = [
                'value' => $value,
                'unit' => $unit ?? '',
                'si' => $parsed === null ? $value : $value * $parsed['f'],
                'dim' => $parsed['dim'] ?? [],
                'at' => $at,
                'before' => $before,
            ];
        }
        return $out;
    }

    /**
     * Dimension and multiplier of a unit form, or null when unknown.
     *
     * @return array{dim: array<string,int|float>, f: float}|null
     */
    public function unitOf(string $source, int $depth = 0): ?array
    {
        $unit = trim($source);
        if ($unit === '' || $depth > 5) {
            return null;
        }
        if ($depth === 0 && array_key_exists($unit, $this->cache)) {
            return $this->cache[$unit];
        }
        $alias = $this->aliases[$unit] ?? null;
        $name = $alias === null || $alias === '' ? $unit : $alias;
        $row = $this->unitsByForm[$name] ?? null;
        $result = null;
        if ($row === null && $alias === null && ($cased = $this->cased($name)) !== null && $cased !== $name) {
            $result = $this->unitOf($cased, $depth + 1);
        } elseif ($row !== null && $row['base'] !== $name) {
            $base = $this->unitOf($row['base'], $depth + 1);
            if ($base !== null) {
                $result = [
                    'dim' => $base['dim'],
                    'f' => $base['f'] * ($row['num'] / max(1, $row['den'])),
                ];
            }
        } elseif ($row !== null) {
            $result = [
                'dim' => [$name => 1],
                'f' => $row['num'] / max(1, $row['den']),
            ];
        } elseif (preg_match('/^(.+)\/([^\/]+)$/u', $name, $matches) === 1) {
            $left = $this->unitOf($matches[1], $depth + 1);
            $right = $this->unitOf($matches[2], $depth + 1);
            if ($left !== null && $right !== null) {
                $result = self::mul($left, $right, -1);
            }
        } elseif (preg_match('/[·*]/u', $name) === 1) {
            $accumulator = ['dim' => [], 'f' => 1.0];
            foreach (preg_split('/[·*]/u', $name) ?: [] as $part) {
                $item = $this->unitOf($part, $depth + 1);
                if ($item === null) {
                    $accumulator = null;
                    break;
                }
                $accumulator = self::mul($accumulator, $item);
            }
            $result = $accumulator;
        } elseif (preg_match('/^(.+?)([²³23])$/u', $name, $matches) === 1) {
            $base = $this->unitOf($matches[1], $depth + 1);
            $power = in_array($matches[2], ['²', '2'], true) ? 2 : 3;
            if ($base !== null) {
                $result = [
                    'dim' => array_map(static fn ($exponent) => $exponent * $power, $base['dim']),
                    'f' => $base['f'] ** $power,
                ];
            }
        }
        if ($depth === 0) {
            $this->cache[$unit] = $result;
        }
        return $result;
    }

    /**
     * @param array<string,int|float> $a
     * @param array<string,int|float> $b
     */
    public static function sameDim(array $a, array $b): bool
    {
        $a = array_filter($a, static fn ($exponent) => $exponent != 0);
        $b = array_filter($b, static fn ($exponent) => $exponent != 0);
        ksort($a);
        ksort($b);
        return $a == $b;
    }

    /**
     * @param array{dim: array<string,int|float>, f: float} $a
     * @param array{dim: array<string,int|float>, f: float} $b
     * @return array{dim: array<string,int|float>, f: float}
     */
    private static function mul(array $a, array $b, int $sign = 1): array
    {
        $dim = $a['dim'];
        foreach ($b['dim'] as $key => $exponent) {
            $dim[$key] = ($dim[$key] ?? 0) + $sign * $exponent;
        }
        return [
            'dim' => array_filter($dim, static fn ($exponent) => $exponent != 0),
            'f' => $sign > 0 ? $a['f'] * $b['f'] : $a['f'] / $b['f'],
        ];
    }

    private function cased(string $name): ?string
    {
        if ($this->cased === null) {
            $this->cased = [];
            $duplicates = [];
            foreach (array_merge($this->unitRows, $this->aliasRows) as $row) {
                $form = (string) $row['form'];
                $lower = mb_strtolower($form);
                if (isset($this->cased[$lower]) && $this->cased[$lower] !== $form) {
                    $duplicates[$lower] = true;
                }
                $this->cased[$lower] = $form;
            }
            foreach (array_keys($duplicates) as $lower) {
                unset($this->cased[$lower]);
            }
        }
        return $this->cased[mb_strtolower($name)] ?? null;
    }

    /**
     * @param array<string,mixed> $input
     */
    private function requireString(array $input, string $field): string
    {
        $value = $input[$field] ?? null;
        if (!is_string($value)) {
            throw new InvalidArgumentException($field . ' must be a string.');
        }
        return $value;
    }

    /**
     * @param array<string,mixed> $input
     */
    private function optionalDepth(array $input): int
    {
        $depth = $input['depth'] ?? 0;
        if (!is_int($depth) || $depth < 0) {
            throw new InvalidArgumentException('depth must be a non-negative integer.');
        }
        return $depth;
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,int|float>
     */
    private function requireDimensions(array $input, string $field): array
    {
        $value = $input[$field] ?? null;
        if (!is_array($value) || ($value !== [] && array_is_list($value))) {
            throw new InvalidArgumentException($field . ' must be a dimension map.');
        }
        $out = [];
        foreach ($value as $base => $exponent) {
            if (!is_string($base) || (!is_int($exponent) && !is_float($exponent))) {
                throw new InvalidArgumentException($field . ' must map base names to numbers.');
            }
            $out[$base] = $exponent;
        }
        return $out;
    }
}
