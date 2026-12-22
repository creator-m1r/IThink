<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.16 — explicit, versioned unit conversion with affine quantity support.
 *
 * Registry definitions map a unit value to its canonical SI representation:
 * canonical = value * scale + offset.
 * Conversion is permitted only between equal physical dimensions and matching
 * quantity semantics (linear, point, or interval).
 */
final class SIUnitRegistryAndConversionEngine
{
    public const ENGINE_VERSION = 'AL-186.16-PHP-0.1.0';
    public const REGISTRY_VERSION = 'ithink-si-core-2026.1';
    private const BASES = ['L', 'M', 'T', 'I', 'Theta', 'N', 'J'];
    private const PREFIXES = [
        'Q' => 30, 'R' => 27, 'Y' => 24, 'Z' => 21,
        'E' => 18, 'P' => 15, 'T' => 12, 'G' => 9,
        'M' => 6, 'k' => 3, 'h' => 2, 'da' => 1,
        'd' => -1, 'c' => -2, 'm' => -3, 'u' => -6, 'µ' => -6,
        'n' => -9, 'p' => -12, 'f' => -15, 'a' => -18,
        'z' => -21, 'y' => -24, 'r' => -27, 'q' => -30,
    ];

    /** @var array<string,array<string,mixed>> */
    private array $units;

    public function __construct()
    {
        $z = $this->dimension();
        $L = $this->dimension(['L' => 1]);
        $M = $this->dimension(['M' => 1]);
        $T = $this->dimension(['T' => 1]);
        $I = $this->dimension(['I' => 1]);
        $Th = $this->dimension(['Theta' => 1]);
        $N = $this->dimension(['N' => 1]);
        $J = $this->dimension(['J' => 1]);
        $this->units = [];
        $this->add('1', 'one', $z, 1, 1);
        $this->add('m', 'metre', $L, 1, 1, ['meter']);
        $this->add('s', 'second', $T, 1, 1, ['sec']);
        $this->add('kg', 'kilogram', $M, 1, 1);
        $this->add('g', 'gram', $M, 1, 1000);
        $this->add('A', 'ampere', $I, 1, 1);
        $this->add('K', 'kelvin', $Th, 1, 1, [], 'point');
        $this->add('mol', 'mole', $N, 1, 1);
        $this->add('cd', 'candela', $J, 1, 1);
        $this->add('rad', 'radian', $z, 1, 1);
        $this->add('sr', 'steradian', $z, 1, 1);
        $this->add('Hz', 'hertz', $this->dimension(['T' => -1]), 1, 1);
        $this->add('N', 'newton', $this->dimension(['L' => 1, 'M' => 1, 'T' => -2]), 1, 1);
        $this->add('Pa', 'pascal', $this->dimension(['L' => -1, 'M' => 1, 'T' => -2]), 1, 1);
        $this->add('J', 'joule', $this->dimension(['L' => 2, 'M' => 1, 'T' => -2]), 1, 1);
        $this->add('W', 'watt', $this->dimension(['L' => 2, 'M' => 1, 'T' => -3]), 1, 1);
        $this->add('C', 'coulomb', $this->dimension(['T' => 1, 'I' => 1]), 1, 1);
        $this->add('V', 'volt', $this->dimension(['L' => 2, 'M' => 1, 'T' => -3, 'I' => -1]), 1, 1);
        $this->add('F', 'farad', $this->dimension(['L' => -2, 'M' => -1, 'T' => 4, 'I' => 2]), 1, 1);
        $this->add('Ohm', 'ohm', $this->dimension(['L' => 2, 'M' => 1, 'T' => -3, 'I' => -2]), 1, 1, ['Ω']);
        $this->add('S', 'siemens', $this->dimension(['L' => -2, 'M' => -1, 'T' => 3, 'I' => 2]), 1, 1);
        $this->add('Wb', 'weber', $this->dimension(['L' => 2, 'M' => 1, 'T' => -2, 'I' => -1]), 1, 1);
        $this->add('T_unit', 'tesla', $this->dimension(['M' => 1, 'T' => -2, 'I' => -1]), 1, 1, ['T']);
        $this->add('H', 'henry', $this->dimension(['L' => 2, 'M' => 1, 'T' => -2, 'I' => -2]), 1, 1);
        $this->add('lm', 'lumen', $J, 1, 1);
        $this->add('lx', 'lux', $this->dimension(['L' => -2, 'J' => 1]), 1, 1);
        $this->add('Bq', 'becquerel', $this->dimension(['T' => -1]), 1, 1);
        $this->add('Gy', 'gray', $this->dimension(['L' => 2, 'T' => -2]), 1, 1);
        $this->add('Sv', 'sievert', $this->dimension(['L' => 2, 'T' => -2]), 1, 1);
        $this->add('kat', 'katal', $this->dimension(['T' => -1, 'N' => 1]), 1, 1);
        $this->add('L', 'litre', $this->dimension(['L' => 3]), 1, 1000, ['l']);
        $this->add('min', 'minute', $T, 60, 1);
        $this->add('h', 'hour', $T, 3600, 1, ['hr']);
        $this->add('d', 'day', $T, 86400, 1);
        $this->add('ha', 'hectare', $this->dimension(['L' => 2]), 10000, 1);
        $this->add('bar', 'bar', $this->dimension(['L' => -1, 'M' => 1, 'T' => -2]), 100000, 1);
        $this->add('atm', 'standard atmosphere', $this->dimension(['L' => -1, 'M' => 1, 'T' => -2]), 101325, 1);
        $this->add('in', 'inch', $L, 127, 5000);
        $this->add('ft', 'foot', $L, 381, 1250);
        $this->add('yd', 'yard', $L, 1143, 1250);
        $this->add('mi', 'mile', $L, 201168, 125);
        $this->add('lb', 'pound avoirdupois', $M, 45359237, 100000000);
        $this->add('degC', 'degree Celsius', $Th, 1, 1, ['°C'], 'point', 27315, 100);
        $this->add('degF', 'degree Fahrenheit', $Th, 5, 9, ['°F'], 'point', 45967, 180);
        $this->add('delta_degC', 'Celsius temperature interval', $Th, 1, 1, ['Δ°C'], 'interval');
        $this->add('delta_degF', 'Fahrenheit temperature interval', $Th, 5, 9, ['Δ°F'], 'interval');
    }

    /** @param array<string,int|float> $overrides */
    private function dimension(array $overrides = []): array
    {
        $result = array_fill_keys(self::BASES, 0.0);
        foreach ($overrides as $key => $value) {
            if (!array_key_exists($key, $result)) {
                throw new \InvalidArgumentException('Unknown base dimension: ' . $key);
            }
            $result[$key] = (float) $value;
        }
        return $result;
    }

    private function add(string $id, string $name, array $dimension, int $scaleN, int $scaleD, array $aliases = [], string $kind = 'linear', int $offsetN = 0, int $offsetD = 1): void
    {
        $definition = [
            'id' => $id, 'name' => $name, 'dimension' => $dimension,
            'scale' => ['numerator' => $scaleN, 'denominator' => $scaleD],
            'offset' => ['numerator' => $offsetN, 'denominator' => $offsetD],
            'kind' => $kind, 'aliases' => $aliases,
        ];
        $this->units[$id] = $definition;
        foreach ($aliases as $alias) {
            if (!isset($this->units[$alias])) $this->units[$alias] = $definition;
        }
    }

    /** @return array<string,mixed> */
    public function describe(string $unit): array
    {
        $resolved = $this->resolve($unit);
        if ($resolved === null) {
            return ['status' => 'UNKNOWN_UNIT', 'unit' => $unit, 'registry_version' => self::REGISTRY_VERSION];
        }
        return ['status' => 'RESOLVED', 'unit' => $resolved, 'registry_version' => self::REGISTRY_VERSION];
    }

    /** @param array<string,mixed> $request */
    public function convert(array $request): array
    {
        $value = $request['value'] ?? null;
        $fromId = $request['from_unit'] ?? null;
        $toId = $request['to_unit'] ?? null;
        $quantityKind = $request['quantity_kind'] ?? 'linear';
        $issues = [];
        if (!is_int($value) && !is_float($value)) $issues[] = $this->issue('VALUE_NOT_NUMERIC', 'value');
        elseif (!is_finite((float) $value)) $issues[] = $this->issue('VALUE_NOT_FINITE', 'value');
        if (!is_string($fromId) || trim($fromId) === '') $issues[] = $this->issue('FROM_UNIT_INVALID', 'from_unit');
        if (!is_string($toId) || trim($toId) === '') $issues[] = $this->issue('TO_UNIT_INVALID', 'to_unit');
        if (!in_array($quantityKind, ['linear', 'point', 'interval'], true)) $issues[] = $this->issue('QUANTITY_KIND_INVALID', 'quantity_kind');
        if ($issues !== []) return $this->report('INVALID', $issues, null);

        $from = $this->resolve($fromId);
        $to = $this->resolve($toId);
        if ($from === null) $issues[] = $this->issue('UNKNOWN_FROM_UNIT', 'from_unit');
        if ($to === null) $issues[] = $this->issue('UNKNOWN_TO_UNIT', 'to_unit');
        if ($issues !== []) return $this->report('INVALID', $issues, null);
        if (!$this->sameDimension($from['dimension'], $to['dimension'])) {
            return $this->report('INCOMPATIBLE_DIMENSIONS', [$this->issue('UNIT_DIMENSION_MISMATCH', 'to_unit')], null);
        }
        if ($quantityKind === 'point' && ($from['kind'] !== 'point' || $to['kind'] !== 'point')) {
            return $this->report('QUANTITY_SEMANTICS_MISMATCH', [$this->issue('POINT_REQUIRES_POINT_UNITS', 'quantity_kind')], null);
        }
        if ($quantityKind === 'interval' && (!in_array($from['kind'], ['interval', 'point'], true) || !in_array($to['kind'], ['interval', 'point'], true))) {
            return $this->report('QUANTITY_SEMANTICS_MISMATCH', [$this->issue('INTERVAL_REQUIRES_INTERVAL_UNITS', 'quantity_kind')], null);
        }
        if ($quantityKind === 'linear' && ($from['kind'] !== 'linear' || $to['kind'] !== 'linear')) {
            return $this->report('QUANTITY_SEMANTICS_MISMATCH', [$this->issue('AFFINE_UNIT_REQUIRES_POINT_OR_INTERVAL', 'quantity_kind')], null);
        }

        $x = (float) $value;
        $fromScale = $this->ratioFloat($from['scale']);
        $toScale = $this->ratioFloat($to['scale']);
        $fromOffset = $quantityKind === 'point' ? $this->ratioFloat($from['offset']) : 0.0;
        $toOffset = $quantityKind === 'point' ? $this->ratioFloat($to['offset']) : 0.0;
        $canonical = $x * $fromScale + $fromOffset;
        $converted = ($canonical - $toOffset) / $toScale;
        if (!is_finite($canonical) || !is_finite($converted)) {
            return $this->report('NUMERIC_OVERFLOW', [$this->issue('CONVERSION_RESULT_NOT_FINITE', 'value')], null);
        }

        $factor = $fromScale / $toScale;
        $shift = ($fromOffset - $toOffset) / $toScale;
        $record = [
            'schema_id' => 'ithink.unit-conversion-record',
            'schema_version' => '1.0.0',
            'engine_version' => self::ENGINE_VERSION,
            'registry_version' => self::REGISTRY_VERSION,
            'definition_references' => ['BIPM-SI-BROCHURE-9E-V4.01-2026', 'NIST-SP-811-APPENDIX-B'],
            'source' => ['unit_id' => $from['id'], 'scale' => $from['scale'], 'offset' => $from['offset'], 'prefix' => $from['prefix'] ?? null],
            'target' => ['unit_id' => $to['id'], 'scale' => $to['scale'], 'offset' => $to['offset'], 'prefix' => $to['prefix'] ?? null],
            'quantity_kind' => $quantityKind,
            'input_value' => $value,
            'output_value' => $converted,
            'canonical_value' => $canonical,
            'dimension' => $from['dimension'],
            'effective_affine_transform' => ['scale' => $factor, 'offset' => $shift],
            'formula' => 'target = (source * source_scale + source_offset - target_offset) / target_scale',
            'claims' => ['dimension_checked' => true, 'conversion_explicit' => true, 'measurement_accuracy_established' => false],
        ];
        $canonicalJson = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $record['record_sha256'] = hash('sha256', $canonicalJson);
        return $this->report('CONVERTED', [], $record);
    }

    private function resolve(string $id): ?array
    {
        if (isset($this->units[$id])) return $this->units[$id];
        // Prefix expansion is intentionally limited to unambiguous supported units.
        $prefixes = self::PREFIXES;
        uksort($prefixes, static fn(string $a, string $b): int => strlen($b) <=> strlen($a));
        foreach ($prefixes as $prefix => $power10) {
            if (!str_starts_with($id, $prefix) || strlen($id) <= strlen($prefix)) continue;
            $baseId = substr($id, strlen($prefix));
            if (!in_array($baseId, ['m', 's', 'g', 'Pa', 'J', 'Hz', 'N', 'V', 'A', 'F', 'Wb', 'H', 'L'], true)) continue;
            if (!isset($this->units[$baseId])) continue;
            $base = $this->units[$baseId];
            if ($base['kind'] !== 'linear') continue;
            $base['id'] = $id;
            $base['name'] = $prefix . $base['name'];
            $base['prefix'] = ['symbol' => $prefix, 'power_of_ten' => $power10];
            $base['scale_factor'] = $this->ratioFloat($base['scale']) * (10.0 ** $power10);
            $base['aliases'] = [];
            return $base;
        }
        return null;
    }

    private function ratioFloat(array $ratio): float
    {
        if (isset($ratio['scale_factor'])) return (float) $ratio['scale_factor'];
        return (float) $ratio['numerator'] / (float) $ratio['denominator'];
    }

    private function sameDimension(array $a, array $b): bool
    {
        foreach (self::BASES as $key) if (abs($a[$key] - $b[$key]) > 1.0e-12) return false;
        return true;
    }

    private function issue(string $code, string $path): array { return ['code' => $code, 'path' => $path]; }

    private function report(string $status, array $issues, ?array $result): array
    {
        return [
            'schema_id' => 'ithink.si-unit-conversion-report',
            'schema_version' => '1.0.0',
            'engine_version' => self::ENGINE_VERSION,
            'registry_version' => self::REGISTRY_VERSION,
            'status' => $status,
            'issue_count' => count($issues),
            'issues' => $issues,
            'result' => $result,
            'limitations' => [
                'The built-in registry is a curated initial subset, not a complete SI or non-SI catalogue.',
                'Conversion arithmetic is evaluated with PHP floating-point numbers; exact rational factors are retained as provenance metadata.',
                'The registry does not authenticate external calibration certificates or unit-definition authorities.',
                'Prefix expansion is deliberately restricted to an allowlist; ambiguous or unsupported prefixed symbols are rejected.',
                'No uncertainty propagation or significant-digit policy is applied to converted values.',
                'Temperature point and interval semantics must be declared by the caller.',
            ],
        ];
    }
}
