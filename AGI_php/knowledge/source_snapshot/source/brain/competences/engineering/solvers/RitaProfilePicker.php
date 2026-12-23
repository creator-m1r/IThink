<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/**
 * Подбор прокатного профиля из справочника `rita_eng_profile` (ai-engineer/06, 21): по требованию к сечению
 * (вид проката, нужный момент сопротивления, предельная высота, предельная масса) отдаёт самый лёгкий
 * подходящий профиль. Справочник читается одним индексированным запросом и пересчитывается только при смене
 * поколения таблицы (`mem->tableGen`), поэтому подбор в цикле по кандидатам не читает базу повторно.
 *
 * Геометрия берётся из справочной строки. Там, где в таблице стоит заглушка (моменты равны единице у
 * сортамента с прочерком), величины выводятся из размеров по той же модели сечения, что и в `std-verify.php`.
 * Единицы: размеры мм, A мм², Iy/Iz мм⁴, Wy/Wz мм³, масса кг/м.
 */
final class RitaProfilePicker
{
    /** @var list<array>|null нормализованный справочник */
    private ?array $cache = null;
    private string $cacheGen = '';

    public function __construct(private RitaMemory $mem) {}

    /**
     * Нормализованные профили по возрастанию массы. $kind = null — все виды проката.
     * @return list<array>
     */
    public function series(?string $kind = null): array
    {
        $gen = $this->mem->tableGen('rita_eng_profile');
        if ($this->cache === null || $this->cacheGen !== $gen) {
            $this->cache = $this->load();
            $this->cacheGen = $gen;
        }
        if ($kind === null || $kind === '') return $this->cache;
        return array_values(array_filter($this->cache, static fn(array $p): bool => $p['kind'] === $kind));
    }

    /**
     * Профили вида $kind, проходящие требование, по возрастанию массы.
     * @param array{kind?:string,min_Wy?:float,min_Iy?:float,max_h?:float,max_mass?:float} $need
     * @return list<array>
     */
    public function filter(array $need, ?string $kind = null): array
    {
        $kind ??= (string)($need['kind'] ?? 'tube_rect');
        $minWy = (float)($need['min_Wy'] ?? 0.0);
        $minIy = (float)($need['min_Iy'] ?? 0.0);
        $maxH = (float)($need['max_h'] ?? 0.0);
        $maxMass = (float)($need['max_mass'] ?? 0.0);
        $out = [];
        foreach ($this->series($kind) as $p) {
            if ($minWy > 0.0 && $p['Wy'] < $minWy) continue;
            if ($minIy > 0.0 && $p['Iy'] < $minIy) continue;
            if ($maxH > 0.0 && $p['h'] > $maxH) continue;
            if ($maxMass > 0.0 && $p['mass'] > $maxMass) continue;
            $out[] = $p;
        }
        return $out;
    }

    /**
     * Самый лёгкий профиль, проходящий требование. null — подходящего нет.
     * @param array{kind?:string,min_Wy?:float,min_Iy?:float,max_h?:float,max_mass?:float} $need
     * @return array|null
     */
    public function pick(array $need): ?array
    {
        return $this->filter($need)[0] ?? null;
    }

    /** @return list<array> */
    private function load(): array
    {
        $rows = $this->mem->rows(
            'SELECT id, kind, standard, label_ru, h_mm, b_mm, s_mm, area_mm2, Iy_mm4, Iz_mm4, Wy_mm3, Wz_mm3, J_mm4, mass_kg_m '
            . 'FROM rita_eng_profile WHERE verified = 1 ORDER BY mass_kg_m ASC, h_mm ASC');
        $out = [];
        foreach ($rows as $row) {
            $p = self::normalize($row);
            if ($p !== null) $out[] = $p;
        }
        return $out;
    }

    /**
     * Строка справочника → профиль с рабочей геометрией. Непригодная строка (нет площади или размеров) — null.
     * @return array|null
     */
    public static function normalize(array $row): ?array
    {
        $A = (float)($row['area_mm2'] ?? 0.0);
        $h = (float)($row['h_mm'] ?? 0.0);
        $b = (float)($row['b_mm'] ?? 0.0);
        $s = (float)($row['s_mm'] ?? 0.0);
        if ($A <= 0.0 || $h <= 0.0) return null;

        $kind = (string)($row['kind'] ?? '');
        $geo = self::geometry($kind, $h, $b, $s);

        $Iy = self::stored($row['Iy_mm4'] ?? 0.0, $geo['Iy']);
        $Iz = self::stored($row['Iz_mm4'] ?? 0.0, $geo['Iz']);
        $Wy = self::stored($row['Wy_mm3'] ?? 0.0, $geo['Wy'] > 0.0 ? $geo['Wy'] : 2.0 * $Iy / $h);
        $Wz = self::stored($row['Wz_mm3'] ?? 0.0, $geo['Wz'] > 0.0 ? $geo['Wz'] : ($b > 0.0 ? 2.0 * $Iz / $b : 0.0));
        $J = self::stored($row['J_mm4'] ?? 0.0, $Iy + $Iz);
        $mass = (float)($row['mass_kg_m'] ?? 0.0);

        return [
            'id' => (string)($row['id'] ?? ''), 'kind' => $kind, 'standard' => (string)($row['standard'] ?? ''),
            'label' => (string)($row['label_ru'] ?? ($row['id'] ?? '')),
            'h' => $h, 'b' => $b, 's' => $s,
            'A' => $A, 'Iy' => $Iy, 'Iz' => $Iz, 'Wy' => $Wy, 'Wz' => $Wz, 'J' => $J,
            'mass' => $mass,
            // плотность кг/мм³: масса погонного метра на площадь миллиметрового отрезка (A·1000).
            'rho' => $mass > 0.0 ? $mass / ($A * 1000.0) : 0.0,
        ];
    }

    /** Заранее посчитанное значение из справочника; заглушка (не больше единицы) заменяется выводом из размеров. */
    private static function stored(mixed $value, float $fallback): float
    {
        $v = is_numeric($value) ? (float)$value : 0.0;
        return $v > 1.0 ? $v : $fallback;
    }

    /**
     * Модель сечения справочника (та же, что в std-verify.php): вывод геометрии из габаритов h, b, s.
     * Для видов, у которых в таблице лежат выверенные моменты, вывод не нужен — он вернёт нули.
     * @return array{Iy:float,Iz:float,Wy:float,Wz:float}
     */
    private static function geometry(string $kind, float $h, float $b, float $s): array
    {
        $zero = ['Iy' => 0.0, 'Iz' => 0.0, 'Wy' => 0.0, 'Wz' => 0.0];
        if ($h <= 0.0 || $b <= 0.0 || $s <= 0.0 || 2.0 * $s >= $h || 2.0 * $s >= $b) return $zero;
        switch ($kind) {
            case 'tube_rect':
                $Iy = ($b * $h ** 3 - ($b - 2.0 * $s) * ($h - 2.0 * $s) ** 3) / 12.0;
                $Iz = ($h * $b ** 3 - ($h - 2.0 * $s) * ($b - 2.0 * $s) ** 3) / 12.0;
                return ['Iy' => $Iy, 'Iz' => $Iz, 'Wy' => 2.0 * $Iy / $h, 'Wz' => 2.0 * $Iz / $b];
            case 'tube_round':
                $iy = M_PI * ($b ** 4 - ($b - 2.0 * $s) ** 4) / 64.0;
                return ['Iy' => $iy, 'Iz' => $iy, 'Wy' => $iy / ($b / 2.0), 'Wz' => $iy / ($b / 2.0)];
            case 'ibeam':
                // Двутавр с одинаковой толщиной полки и стенки s — как учтено в площади справочника.
                $Iy = ($b * $h ** 3 - ($b - $s) * ($h - 2.0 * $s) ** 3) / 12.0;
                $Iz = (2.0 * $s * $b ** 3 + ($h - 2.0 * $s) * $s ** 3) / 12.0;
                return ['Iy' => $Iy, 'Iz' => $Iz, 'Wy' => 2.0 * $Iy / $h, 'Wz' => 2.0 * $Iz / $b];
            case 'channel':
                // Швеллер: стенка плюс две полки; сильная ось совпадает с высотой h.
                $Iy = $s * $h ** 3 / 12.0 + 2.0 * ($b * $s ** 3 / 12.0 + $b * $s * (($h - $s) / 2.0) ** 2);
                $Iz = ($h - 2.0 * $s) * $s ** 3 / 12.0 + 2.0 * $s * $b ** 3 / 12.0;
                return ['Iy' => $Iy, 'Iz' => $Iz, 'Wy' => 2.0 * $Iy / $h, 'Wz' => 2.0 * $Iz / $b];
            case 'angle_equal':
            case 'angle_unequal':
                // Уголок: два пера; ось Y совпадает с пером h.
                $Iy = $s * $h ** 3 / 12.0 + $b * $s ** 3 / 12.0;
                $Iz = $s * $b ** 3 / 12.0 + $h * $s ** 3 / 12.0;
                return ['Iy' => $Iy, 'Iz' => $Iz, 'Wy' => 2.0 * $Iy / $h, 'Wz' => 2.0 * $Iz / $b];
            default:
                return $zero;
        }
    }
}
