<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Rolled-section profile picker over an explicit list of profile rows.
 *
 * For a required section kind and limits (minimum Wy/Iy, maximum height and
 * mass) it returns the lightest matching profile. Geometry is taken from
 * stored rows when present; placeholder values (<= 1) are derived from the
 * section dimensions by the same section model. Units: mm, mm^2, mm^4, mm^3,
 * kg/m. No database, SQL or external file is opened; rows are passed as data.
 */
final class ProfilePickerSolver
{
    public const FORMAT = 'ithink-profile-picker/1';

    /** @var list<array<string,mixed>> explicit profile rows */
    private array $rows;

    /** @var list<array<string,mixed>>|null normalized rows ordered by mass, then height */
    private ?array $cache = null;

    /**
     * @param list<array<string,mixed>> $profileRows
     */
    public function __construct(array $profileRows = [])
    {
        $this->rows = array_values($profileRows);
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $allowed = ['operation', 'profiles', 'need', 'kind', 'row'];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown profile picker field: ' . $key . '.');
            }
        }
        $picker = $this;
        if (array_key_exists('profiles', $input)) {
            if (!is_array($input['profiles'])) {
                throw new InvalidArgumentException('profiles must be a list of profile rows.');
            }
            $picker = new self(array_values($input['profiles']));
        }
        $operation = $input['operation'] ?? 'pick';
        if (!is_string($operation) || !in_array($operation, ['pick', 'filter', 'series', 'normalize'], true)) {
            throw new InvalidArgumentException('operation must be pick, filter, series or normalize.');
        }
        $kind = $input['kind'] ?? null;
        if ($kind !== null && !is_string($kind)) {
            throw new InvalidArgumentException('kind must be a string or null.');
        }
        $result = match ($operation) {
            'pick' => $picker->pick(self::need($input)),
            'filter' => $picker->filter(self::need($input), $kind),
            'series' => $picker->series($kind),
            'normalize' => self::normalize(self::row($input)),
        };
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * Normalized profiles ordered by ascending mass; $kind = null means all kinds.
     *
     * @return list<array<string,mixed>>
     */
    public function series(?string $kind = null): array
    {
        if ($this->cache === null) {
            $this->cache = $this->load();
        }
        if ($kind === null || $kind === '') {
            return $this->cache;
        }
        return array_values(array_filter(
            $this->cache,
            static fn (array $p): bool => $p['kind'] === $kind
        ));
    }

    /**
     * Profiles of $kind satisfying the requirement, in ascending mass order.
     *
     * @param array{kind?:string,min_Wy?:float,min_Iy?:float,max_h?:float,max_mass?:float} $need
     * @return list<array<string,mixed>>
     */
    public function filter(array $need, ?string $kind = null): array
    {
        $kind ??= (string) ($need['kind'] ?? 'tube_rect');
        $minWy = (float) ($need['min_Wy'] ?? 0.0);
        $minIy = (float) ($need['min_Iy'] ?? 0.0);
        $maxH = (float) ($need['max_h'] ?? 0.0);
        $maxMass = (float) ($need['max_mass'] ?? 0.0);
        $out = [];
        foreach ($this->series($kind) as $p) {
            if ($minWy > 0.0 && $p['Wy'] < $minWy) {
                continue;
            }
            if ($minIy > 0.0 && $p['Iy'] < $minIy) {
                continue;
            }
            if ($maxH > 0.0 && $p['h'] > $maxH) {
                continue;
            }
            if ($maxMass > 0.0 && $p['mass'] > $maxMass) {
                continue;
            }
            $out[] = $p;
        }
        return $out;
    }

    /**
     * Lightest profile satisfying the requirement; null when none matches.
     *
     * @param array{kind?:string,min_Wy?:float,min_Iy?:float,max_h?:float,max_mass?:float} $need
     * @return array<string,mixed>|null
     */
    public function pick(array $need): ?array
    {
        return $this->filter($need)[0] ?? null;
    }

    /**
     * Explicit row to normalized profile with working geometry. A row without
     * a positive area or height is rejected with null.
     *
     * @param array<string,mixed> $row
     * @return array<string,mixed>|null
     */
    public static function normalize(array $row): ?array
    {
        $A = (float) ($row['area_mm2'] ?? 0.0);
        $h = (float) ($row['h_mm'] ?? 0.0);
        $b = (float) ($row['b_mm'] ?? 0.0);
        $s = (float) ($row['s_mm'] ?? 0.0);
        if ($A <= 0.0 || $h <= 0.0) {
            return null;
        }

        $kind = (string) ($row['kind'] ?? '');
        $geo = self::geometry($kind, $h, $b, $s);

        $Iy = self::stored($row['Iy_mm4'] ?? 0.0, $geo['Iy']);
        $Iz = self::stored($row['Iz_mm4'] ?? 0.0, $geo['Iz']);
        $Wy = self::stored($row['Wy_mm3'] ?? 0.0, $geo['Wy'] > 0.0 ? $geo['Wy'] : 2.0 * $Iy / $h);
        $Wz = self::stored($row['Wz_mm3'] ?? 0.0, $geo['Wz'] > 0.0 ? $geo['Wz'] : ($b > 0.0 ? 2.0 * $Iz / $b : 0.0));
        $J = self::stored($row['J_mm4'] ?? 0.0, $Iy + $Iz);
        $mass = (float) ($row['mass_kg_m'] ?? 0.0);

        return [
            'id' => (string) ($row['id'] ?? ''),
            'kind' => $kind,
            'standard' => (string) ($row['standard'] ?? ''),
            'label' => (string) ($row['label_ru'] ?? ($row['id'] ?? '')),
            'h' => $h,
            'b' => $b,
            's' => $s,
            'A' => $A,
            'Iy' => $Iy,
            'Iz' => $Iz,
            'Wy' => $Wy,
            'Wz' => $Wz,
            'J' => $J,
            'mass' => $mass,
            // kg/mm^3: linear mass divided by the area of a 1000 mm segment.
            'rho' => $mass > 0.0 ? $mass / ($A * 1000.0) : 0.0,
        ];
    }

    /** Precomputed catalogue value; a placeholder (not greater than one) falls back to geometry. */
    private static function stored(mixed $value, float $fallback): float
    {
        $v = is_numeric($value) ? (float) $value : 0.0;
        return $v > 1.0 ? $v : $fallback;
    }

    /**
     * Section model used for placeholder catalogue rows, derived from overall
     * dimensions h, b, s. Unsupported kinds return zeroes.
     *
     * @return array{Iy:float,Iz:float,Wy:float,Wz:float}
     */
    private static function geometry(string $kind, float $h, float $b, float $s): array
    {
        $zero = ['Iy' => 0.0, 'Iz' => 0.0, 'Wy' => 0.0, 'Wz' => 0.0];
        if ($h <= 0.0 || $b <= 0.0 || $s <= 0.0 || 2.0 * $s >= $h || 2.0 * $s >= $b) {
            return $zero;
        }
        switch ($kind) {
            case 'tube_rect':
                $Iy = ($b * $h ** 3 - ($b - 2.0 * $s) * ($h - 2.0 * $s) ** 3) / 12.0;
                $Iz = ($h * $b ** 3 - ($h - 2.0 * $s) * ($b - 2.0 * $s) ** 3) / 12.0;
                return ['Iy' => $Iy, 'Iz' => $Iz, 'Wy' => 2.0 * $Iy / $h, 'Wz' => 2.0 * $Iz / $b];
            case 'tube_round':
                $iy = M_PI * ($b ** 4 - ($b - 2.0 * $s) ** 4) / 64.0;
                return ['Iy' => $iy, 'Iz' => $iy, 'Wy' => $iy / ($b / 2.0), 'Wz' => $iy / ($b / 2.0)];
            case 'ibeam':
                // I-beam with equal flange and web thickness s.
                $Iy = ($b * $h ** 3 - ($b - $s) * ($h - 2.0 * $s) ** 3) / 12.0;
                $Iz = (2.0 * $s * $b ** 3 + ($h - 2.0 * $s) * $s ** 3) / 12.0;
                return ['Iy' => $Iy, 'Iz' => $Iz, 'Wy' => 2.0 * $Iy / $h, 'Wz' => 2.0 * $Iz / $b];
            case 'channel':
                // Channel: web plus two flanges; strong axis along h.
                $Iy = $s * $h ** 3 / 12.0 + 2.0 * ($b * $s ** 3 / 12.0 + $b * $s * (($h - $s) / 2.0) ** 2);
                $Iz = ($h - 2.0 * $s) * $s ** 3 / 12.0 + 2.0 * $s * $b ** 3 / 12.0;
                return ['Iy' => $Iy, 'Iz' => $Iz, 'Wy' => 2.0 * $Iy / $h, 'Wz' => 2.0 * $Iz / $b];
            case 'angle_equal':
            case 'angle_unequal':
                // Angle: two legs; Y axis along leg h.
                $Iy = $s * $h ** 3 / 12.0 + $b * $s ** 3 / 12.0;
                $Iz = $s * $b ** 3 / 12.0 + $h * $s ** 3 / 12.0;
                return ['Iy' => $Iy, 'Iz' => $Iz, 'Wy' => 2.0 * $Iy / $h, 'Wz' => 2.0 * $Iz / $b];
            default:
                return $zero;
        }
    }

    /** @return list<array<string,mixed>> */
    private function load(): array
    {
        $out = [];
        foreach ($this->rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            if (array_key_exists('verified', $row) && (int) $row['verified'] !== 1) {
                continue;
            }
            $p = self::normalize($row);
            if ($p !== null) {
                $out[] = $p;
            }
        }
        usort($out, static function (array $a, array $b): int {
            return ($a['mass'] <=> $b['mass']) ?: ($a['h'] <=> $b['h']);
        });
        return $out;
    }

    /** @param array<string,mixed> $input @return array<string,mixed> */
    private static function need(array $input): array
    {
        $need = $input['need'] ?? [];
        if (!is_array($need)) {
            throw new InvalidArgumentException('need must be an array.');
        }
        return $need;
    }

    /** @param array<string,mixed> $input @return array<string,mixed> */
    private static function row(array $input): array
    {
        $row = $input['row'] ?? null;
        if (!is_array($row)) {
            throw new InvalidArgumentException('normalize requires a row array.');
        }
        return $row;
    }
}
