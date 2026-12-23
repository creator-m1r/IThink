<?php
declare(strict_types=1);

/** Selects physical carriers without embedding domain vocabulary in PHP. */
final class RitaPrincipleMatcher
{
    public function __construct(private RitaMemory $mem) {}

    /** @return list<array<string,mixed>> */
    public function match(string $funcId, array $limits = []): array
    {
        $rows = $this->mem->rows('SELECT p.func_id, p.n, p.law_or_proc, p.carrier_concept, p.applicability, p.efficiency_typ, p.pros_ru, p.cons_ru, p.source, e.input_min, e.input_max, e.output_min, e.output_max FROM rita_eng_principle p LEFT JOIN rita_eng_effect e ON e.func_id = p.func_id AND e.n = p.n WHERE p.func_id = ? ORDER BY p.n', [$funcId]);
        if ($rows === []) {
            $rows = $this->mem->rows('SELECT func_id, n, law_or_proc, carrier_concept, applicability, 0.85 AS efficiency_typ, limits_ru AS pros_ru, limits_ru AS cons_ru, source, input_min, input_max, output_min, output_max FROM rita_eng_effect WHERE func_id = ? ORDER BY n', [$funcId]);
        }
        $actual = $this->flattenLimits($limits);
        return array_values(array_filter(array_map(function (array $row) use ($actual): ?array {
            $app = (string)$row['applicability'];
            if (!$this->applies($app, $actual)) return null;
            foreach (['input' => 'input', 'output' => 'output'] as $key => $prefix) {
                if (!array_key_exists($key, $actual)) continue;
                $value = $this->number($actual[$key]);
                if ($value === null) continue;
                $min = $this->number($row[$prefix . '_min'] ?? null);
                $max = $this->number($row[$prefix . '_max'] ?? null);
                if (($min !== null && $value < $min) || ($max !== null && $value > $max)) return null;
            }
            return ['func_id' => (string)$row['func_id'], 'n' => (int)$row['n'], 'law_or_proc' => (string)$row['law_or_proc'],
                'carrier_concept' => (string)$row['carrier_concept'], 'applicability' => $app, 'efficiency_typ' => (float)$row['efficiency_typ'],
                'pros_ru' => (string)$row['pros_ru'], 'cons_ru' => (string)$row['cons_ru'], 'source' => (string)$row['source']];
        }, $rows)));
    }

    /** @return array<string,mixed> */
    private function flattenLimits(array $limits): array
    {
        $out = $limits;
        foreach (['environment', 'conditions', 'params'] as $group) {
            if (isset($limits[$group]) && is_array($limits[$group])) $out = array_replace($out, $limits[$group]);
        }
        if (isset($out['environment']) && is_string($out['environment'])) $out['medium'] ??= $out['environment'];
        return $out;
    }

    /** @param array<string,mixed> $actual */
    private function applies(string $applicability, array $actual): bool
    {
        foreach (array_filter(array_map('trim', explode(';', $applicability)), static fn(string $v): bool => $v !== '') as $condition) {
            if (!preg_match('/^([a-z][a-z0-9_]*)\s*(<=|>=|=|<|>|\.\.)?\s*(.*?)$/i', $condition, $m)) continue;
            $key = strtolower($m[1]);
            if (!array_key_exists($key, $actual)) continue;
            $expected = trim($m[3]);
            $value = $actual[$key];
            if ($m[2] === '..' || ($m[2] === '=' && str_contains($expected, '..'))) {
                $parts = array_map('trim', explode('..', $expected, 2));
                $number = $this->number($value);
                if ($number === null || count($parts) !== 2 || $number < (float)$parts[0] || $number > (float)$parts[1]) return false;
                continue;
            }
            if ($m[2] === '') {
                if (!$this->truthy($value)) return false;
                continue;
            }
            $number = $this->number($value); $bound = $this->number($expected);
            if ($number !== null && $bound !== null) {
                $ok = match ($m[2]) { '<=' => $number <= $bound, '>=' => $number >= $bound, '<' => $number < $bound, '>' => $number > $bound, '=' => abs($number - $bound) < 1e-12 };
            } else {
                $ok = $m[2] === '=' && strcasecmp((string)$value, $expected) === 0;
            }
            if (!$ok) return false;
        }
        return true;
    }

    private function truthy(mixed $value): bool
    {
        return !in_array(strtolower(trim((string)$value)), ['', '0', 'false', 'no', 'off'], true);
    }

    private function number(mixed $value): ?float
    {
        return is_int($value) || is_float($value) || (is_string($value) && is_numeric(trim($value))) ? (float)$value : null;
    }
}
