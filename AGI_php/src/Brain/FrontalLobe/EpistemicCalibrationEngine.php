<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Two-dimensional epistemic calibration and false-precision guard.
 *
 * Truth is represented by (s, c): strength s is the weighted share of support
 * inside independent source families; confidence c = n / (n + k) where n is
 * the effective number of distinct source families. Revision adds evidence
 * only for disjoint families. Inference chains multiply strength and confidence
 * with per-link decay. Interval propagation through a callable gives a
 * conservative range and an honest number of significant digits.
 */
final class EpistemicCalibrationEngine
{
    public const MAX_INPUTS = 10;
    public const GRID_INPUTS = 5;

    private const DEFAULTS = [
        'k' => 1.0,
        'chain_decay' => 0.9,
        'rel_known' => 0.01,
        'rel_derived' => 0.05,
        'rel_assumed' => 0.3,
        'rel_hypothesis' => 0.5,
        'interval_rel' => 0.05,
        'digits_max' => 6,
        'confident_c' => 0.6,
        'strong_s' => 0.8,
    ];

    /** @var array<string,float> */
    private array $params;

    /** @param array<string,mixed> $override */
    public function __construct(array $override = [])
    {
        $params = self::DEFAULTS;
        foreach ($override as $key => $value) {
            if (!is_string($key) || trim($key) === '') {
                throw new InvalidArgumentException('Parameter key must be a non-empty string.');
            }
            if (!is_int($value) && !is_float($value)) {
                throw new InvalidArgumentException('Parameter value must be numeric: ' . $key);
            }
            $params[$key] = (float) $value;
        }
        $this->params = $params;
    }

    public function param(string $key): float
    {
        return (float) ($this->params[$key] ?? 0.0);
    }

    /**
     * @param list<array<string,mixed>> $evidence
     * @param array<string,string> $sourceFamilies explicit prefix => family map
     * @return array<string,mixed>
     */
    public function truth(array $evidence, array $sourceFamilies = []): array
    {
        $familyAgg = [];
        foreach ($evidence as $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $family = isset($entry['family']) && (string) $entry['family'] !== ''
                ? (string) $entry['family']
                : $this->familyOf((string) ($entry['source'] ?? ''), $sourceFamilies);
            if ($family === '') {
                $family = 'unknown';
            }
            if (array_key_exists('strength', $entry)) {
                $strength = (float) $entry['strength'];
            } else {
                $strength = ((int) ($entry['sign'] ?? 1)) > 0 ? 1.0 : 0.0;
            }
            $weight = max(0.0, min(1.0, (float) ($entry['weight'] ?? 1.0)));
            if ($weight <= 0.0) {
                continue;
            }
            $familyAgg[$family]['sum'] = ($familyAgg[$family]['sum'] ?? 0.0) + $weight * max(0.0, min(1.0, $strength));
            $familyAgg[$family]['w'] = ($familyAgg[$family]['w'] ?? 0.0) + $weight;
            $familyAgg[$family]['wmax'] = max($familyAgg[$family]['wmax'] ?? 0.0, $weight);
            $familyAgg[$family]['count'] = ($familyAgg[$family]['count'] ?? 0) + 1;
        }

        ksort($familyAgg);
        $n = 0.0;
        $sum = 0.0;
        $out = [];
        foreach ($familyAgg as $family => $agg) {
            $strength = $agg['sum'] / $agg['w'];
            $out[$family] = [
                's' => round($strength, 4),
                'w' => round($agg['wmax'], 4),
                'count' => $agg['count'],
            ];
            $n += $agg['wmax'];
            $sum += $agg['wmax'] * $strength;
        }
        $strength = $n > 0 ? $sum / $n : 0.5;
        $confidence = $this->conf($n);
        return [
            's' => round($strength, 4),
            'c' => round($confidence, 4),
            'n' => round($n, 4),
            'families' => $out,
            'label' => $this->label($strength, $confidence),
        ];
    }

    /**
     * @param array<string,mixed> $a
     * @param array<string,mixed> $b
     * @return array<string,mixed>
     */
    public function revise(array $a, array $b): array
    {
        $familiesA = array_keys((array) ($a['families'] ?? []));
        $familiesB = array_keys((array) ($b['families'] ?? []));
        $overlap = $familiesA !== [] && $familiesB !== [] && array_intersect($familiesA, $familiesB) !== [];
        if ($overlap) {
            $best = (float) ($a['c'] ?? 0) >= (float) ($b['c'] ?? 0) ? $a : $b;
            return [
                's' => (float) $best['s'],
                'c' => (float) $best['c'],
                'n' => (float) ($best['n'] ?? $this->count((float) $best['c'])),
                'families' => array_replace((array) ($b['families'] ?? []), (array) ($a['families'] ?? [])),
                'overlap' => true,
                'label' => $this->label((float) $best['s'], (float) $best['c']),
            ];
        }
        $na = isset($a['n']) ? (float) $a['n'] : $this->count((float) ($a['c'] ?? 0));
        $nb = isset($b['n']) ? (float) $b['n'] : $this->count((float) ($b['c'] ?? 0));
        $n = $na + $nb;
        if ($n > 0) {
            $strength = ($na * (float) ($a['s'] ?? 0.5) + $nb * (float) ($b['s'] ?? 0.5)) / $n;
        } else {
            $strength = 0.5;
        }
        $confidence = $this->conf($n);
        return [
            's' => round($strength, 4),
            'c' => round($confidence, 4),
            'n' => round($n, 4),
            'families' => (array) ($a['families'] ?? []) + (array) ($b['families'] ?? []),
            'overlap' => false,
            'label' => $this->label($strength, $confidence),
        ];
    }

    /**
     * @param list<array<string,mixed>> $links
     * @return array<string,mixed>
     */
    public function chain(array $links): array
    {
        if ($links === []) {
            return ['s' => 0.5, 'c' => 0.0, 'n' => 0.0, 'length' => 0, 'weakest' => null, 'label' => 'unknown'];
        }
        $strength = 1.0;
        $confidence = 1.0;
        $weakest = null;
        $weakestC = 2.0;
        foreach (array_values($links) as $index => $link) {
            $linkS = max(0.0, min(1.0, (float) ($link['s'] ?? 0.5)));
            $linkC = max(0.0, min(1.0, (float) ($link['c'] ?? 0.0)));
            $strength *= $linkS;
            $confidence *= $linkC;
            if ((float) ($link['c'] ?? 0.0) < $weakestC) {
                $weakestC = (float) ($link['c'] ?? 0.0);
                $weakest = $link['id'] ?? $index;
            }
        }
        $confidence *= $this->params['chain_decay'] ** (count($links) - 1);
        return [
            's' => round($strength, 4),
            'c' => round($confidence, 4),
            'n' => round($this->count($confidence), 4),
            'length' => count($links),
            'weakest' => $weakest,
            'label' => $this->label($strength, $confidence),
        ];
    }

    public function label(float $s, float $c): string
    {
        if ($c < 1e-9) {
            return 'unknown';
        }
        $strong = $this->params['strong_s'];
        $conf = $this->params['confident_c'];
        if ($c >= $conf) {
            return $s >= $strong ? 'established' : ($s <= 1 - $strong ? 'refuted' : 'contested');
        }
        return $s >= $strong ? 'plausible' : ($s <= 1 - $strong ? 'doubtful' : 'open');
    }

    /** @param array<string,string> $sourceFamilies */
    public function familyOf(string $source, array $sourceFamilies = []): string
    {
        if ($source === '') {
            return '';
        }
        $pairs = [];
        foreach ($sourceFamilies as $prefix => $family) {
            if (!is_string($prefix) || !is_string($family)) {
                throw new InvalidArgumentException('sourceFamilies must map string prefixes to string families.');
            }
            $pairs[$prefix] = $family;
        }
        uksort($pairs, static function (string $a, string $b): int {
            $lengthCompare = strlen($b) <=> strlen($a);
            return $lengthCompare !== 0 ? $lengthCompare : strcmp($a, $b);
        });
        foreach ($pairs as $prefix => $family) {
            if ($prefix !== '' && str_starts_with($source, $prefix)) {
                return $family;
            }
        }
        $trimmed = preg_replace('/^(verdict|probe|eval|mask):/', '', $source);
        $trimmed = is_string($trimmed) ? $trimmed : $source;
        if (str_starts_with($trimmed, 'world:')) {
            return explode('/', $trimmed)[0];
        }
        return explode(':', $trimmed)[0];
    }

    /**
     * @param array<string,mixed> $item
     * @return array{0:float,1:float,2:float}
     */
    public function interval(array $item): array
    {
        if (isset($item['min'], $item['max'])) {
            $lo = (float) $item['min'];
            $hi = (float) $item['max'];
            if ($lo > $hi) {
                [$lo, $hi] = [$hi, $lo];
            }
            $mid = isset($item['value']) ? (float) $item['value'] : ($lo + $hi) / 2;
            return [$lo, $mid, $hi];
        }
        $value = (float) ($item['value'] ?? 0.0);
        if (isset($item['rel'])) {
            $rel = (float) $item['rel'];
        } else {
            $statusKey = 'rel_' . (string) ($item['status'] ?? 'known');
            $rel = $this->params[$statusKey] ?? $this->params['rel_assumed'];
        }
        $delta = abs($value) * max(0.0, $rel);
        return [$value - $delta, $value, $value + $delta];
    }

    /**
     * @param callable(array<string,float>):float $f
     * @param array<string,array<string,mixed>|int|float> $inputs
     * @return array<string,mixed>
     */
    public function propagate(callable $f, array $inputs, string $prefer = 'max'): array
    {
        if (count($inputs) > self::MAX_INPUTS) {
            throw new InvalidArgumentException('too many inputs');
        }
        $intervals = [];
        foreach ($inputs as $name => $input) {
            $intervals[(string) $name] = $this->interval(is_array($input) ? $input : ['value' => $input]);
        }
        $mid = array_map(static fn (array $bounds): float => $bounds[1], $intervals);
        $center = (float) $f($mid);
        $names = array_keys($intervals);
        $grid = count($names) <= self::GRID_INPUTS;
        $lo = $center;
        $hi = $center;
        $combos = [[]];
        foreach ($names as $name) {
            if ($grid) {
                $values = array_values(array_unique([
                    $intervals[$name][0],
                    $intervals[$name][1],
                    ($intervals[$name][0] + $intervals[$name][2]) / 2,
                    $intervals[$name][2],
                ], SORT_REGULAR));
            } else {
                $values = [$intervals[$name][0], $intervals[$name][2]];
            }
            $next = [];
            foreach ($combos as $combo) {
                foreach ($values as $value) {
                    $next[] = $combo + [$name => $value];
                }
            }
            $combos = $next;
        }
        foreach ($combos as $point) {
            $y = (float) $f($point);
            if (!is_finite($y)) {
                continue;
            }
            $lo = min($lo, $y);
            $hi = max($hi, $y);
        }
        $swing = [];
        foreach ($names as $name) {
            $a = (float) $f([$name => $intervals[$name][0]] + $mid);
            $b = (float) $f([$name => $intervals[$name][2]] + $mid);
            $swing[$name] = round(abs($b - $a), 12);
        }
        arsort($swing);
        $rel = abs($center) > 1e-12 ? ($hi - $lo) / (2 * abs($center)) : ($hi - $lo > 0 ? 1.0 : 0.0);
        $honest = $this->honest($center, $lo, $hi);
        return [
            'value' => $center,
            'min' => $lo,
            'max' => $hi,
            'rel' => round($rel, 6),
            'conservative' => $prefer === 'min' ? $lo : $hi,
            'dominant' => $swing === [] ? null : array_key_first($swing),
            'swing' => $swing,
        ] + $honest;
    }

    /**
     * @return array{digits:int,shown:string,exact:bool}
     */
    public function honest(float $value, float $lo, float $hi): array
    {
        $half = ($hi - $lo) / 2;
        $rel = abs($value) > 1e-12 ? $half / abs($value) : 0.0;
        if ($half <= 0 || $rel < 1e-12) {
            $digits = (int) $this->params['digits_max'];
            return ['digits' => $digits, 'shown' => self::formatNumber(self::significant($value, $digits)), 'exact' => true];
        }
        if ($rel > $this->params['interval_rel']) {
            $digits = 2;
            $a = self::significant($lo, $digits);
            $b = self::significant($hi, $digits);
            $step = max(self::step($a, $digits), self::step($b, $digits));
            $decimals = max(0, (int) -floor(log10($step) + 1e-9));
            return [
                'digits' => $digits,
                'shown' => self::formatNumber($a, $decimals) . "\u{2013}" . self::formatNumber($b, $decimals),
                'exact' => false,
            ];
        }
        $digits = max(1, min((int) $this->params['digits_max'], (int) floor(log10(abs($value)) - floor(log10($half))) + 1));
        return ['digits' => $digits, 'shown' => self::formatNumber(self::significant($value, $digits)), 'exact' => false];
    }

    /**
     * @return list<array{number:string,digits:int,allowed:int}>
     */
    public function falsePrecision(string $text, float $rel): array
    {
        if ($rel <= 0) {
            return [];
        }
        $allowed = $rel > $this->params['interval_rel']
            ? 2
            : max(1, min((int) $this->params['digits_max'], (int) ceil(-log10($rel))));
        $out = [];
        if (preg_match_all('/(?<![\d.,])\d+(?:[.,]\d+)?(?![\d.,])/u', $text, $matches)) {
            foreach ($matches[0] as $number) {
                $digits = strlen(ltrim(str_replace([',', '.'], '', $number), '0'));
                if (!str_contains($number, ',') && !str_contains($number, '.')) {
                    $digits = strlen(rtrim(ltrim($number, '0'), '0'));
                }
                if ($digits > $allowed) {
                    $out[] = ['number' => $number, 'digits' => $digits, 'allowed' => $allowed];
                }
            }
        }
        return $out;
    }

    private function conf(float $n): float
    {
        $k = max(1e-9, $this->params['k']);
        return $n / ($n + $k);
    }

    private function count(float $c): float
    {
        $c = min(0.999999, max(0.0, $c));
        return $this->params['k'] * $c / (1 - $c);
    }

    private static function significant(float $x, int $digits): float
    {
        if ($x == 0.0) {
            return 0.0;
        }
        $precision = $digits - (int) floor(log10(abs($x))) - 1;
        return round($x, $precision);
    }

    private static function step(float $x, int $digits): float
    {
        if ($x == 0.0) {
            return 1.0;
        }
        return 10 ** ((int) floor(log10(abs($x))) - $digits + 1);
    }

    private static function formatNumber(float $x, ?int $decimals = null): string
    {
        if ($decimals === null) {
            $s = rtrim(rtrim(sprintf('%.10F', $x), '0'), '.');
            if ($s === '-0') {
                $s = '0';
            }
        } else {
            $s = number_format($x, $decimals, '.', '');
        }
        return str_replace('.', ',', $s);
    }
}
