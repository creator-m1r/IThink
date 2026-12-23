<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/**
 * Спецификация ГОСТ 2.106 из дерева сборки, стандартных изделий и масс тел (ai-engineer/06 раздел 2.5,
 * ai-engineer/17 раздел 4, CODEBASE-BLUEPRINT-40K №58): раскладывает состав изделия по разделам
 * документация → сборочные единицы → детали → стандартные изделия → материалы, присваивает номера позиций,
 * считает массу основной надписи и сверяет её с массой тел B-Rep ΣρV.
 *
 * Слова и числа справочников — данные базы, PHP держит только порядок: названия и порядок разделов —
 * rita_draw_rule (bom.sections, bom.section.*); плотность материала — rita_eng_material; масса и стандарт
 * покупного изделия — rita_eng_std_part; норма расхождения масс — rita_draw_rule.mass_tolerance_pct.
 *
 * Вход build(assembly, opts): изделие {designation, name, mass_kg?, items[]}; item — составная часть:
 *   kind        document | assembly | part | standard | material — вид части (раздел спецификации);
 *   designation обозначение (у стандартных изделий графа обозначения пуста — по ГОСТ 2.106);
 *   name        наименование; qty — количество (без него единица); format, zone, note — графы листа;
 *   material    обозначение материала детали (mat:…) — источник плотности;
 *   bodies[]    тела B-Rep детали: {volume_mm3} каждого тела — объём в мм³;
 *   std_id      обозначение покупного изделия (std:…) — источник массы и стандарта;
 *   mass_kg     заявленная масса одной части (сверяется с массой тела B-Rep).
 * Выход — rita-bom/1: sections, плоские bom_rows, mass и mass_check.
 *
 * Единицы: объём мм³, плотность кг/м³, масса кг.
 */
final class RitaBomBuilder
{
    public const SCHEMA = 'rita-bom/1';
    /** Запасная норма расхождения массы, пока в rita_draw_rule нет строки mass_tolerance_pct (данные важнее). */
    private const DEFAULT_TOLERANCE_PCT = 5.0;
    /** Разделы, строки которых получают номер позиции (материалы и документация — без позиций). */
    private const POSITIONED = ['assemblies', 'parts', 'standard'];
    /** Вид составной части → код раздела спецификации ГОСТ 2.106. */
    private const KIND_SECTION = [
        'document' => 'documentation',
        'assembly' => 'assemblies',
        'part' => 'parts',
        'standard' => 'standard',
        'material' => 'materials',
    ];
    /** Запасной порядок разделов, если картина мира не дала строки rita_draw_rule. */
    private const FALLBACK_ORDER = ['documentation', 'assemblies', 'parts', 'standard', 'materials'];

    /** @var array<string,float>|null плотности материалов kg/m³ по обозначению */
    private ?array $materials = null;
    /** @var array<string,array>|null покупные изделия по обозначению */
    private ?array $stdParts = null;
    private string $matGen = '';
    private string $stdGen = '';

    public function __construct(private RitaMemory $mem) {}

    /**
     * Собрать спецификацию изделия. $opts: mass_tolerance_pct — переопределить норму расхождения масс.
     * @return array rita-bom/1
     */
    public function build(array $assembly, array $opts = []): array
    {
        $tolerance = (float)($opts['mass_tolerance_pct'] ?? $this->tolerancePct());
        if ($tolerance < 0.0) $tolerance = 0.0;

        $issues = [];
        $rows = $this->normalize($assembly, $issues);
        $this->assignMasses($rows, $issues);

        $sections = $this->sections();
        $this->sortRows($rows);
        $this->assignPositions($rows, $sections);

        $grouped = [];
        foreach ($sections as $s) $grouped[$s['code']] = [];
        foreach ($rows as $r) $grouped[$r['section']][] = $this->publicRow($r);

        $out = [];
        $flat = [];
        foreach ($sections as $s) {
            $gr = $grouped[$s['code']] ?? [];
            $out[] = ['code' => $s['code'], 'title' => $s['title'], 'rows' => $gr];
            foreach ($gr as $r) $flat[] = $r;
        }

        $mass = $this->sumMass($rows);
        $massCheck = $this->checkMass($assembly, $rows, $mass, $tolerance, $issues);
        $mass['title_block_kg'] = round($mass['parts_kg'] + $mass['standard_kg'] + $mass['materials_kg'], 6);

        usort($issues, static fn(array $a, array $b): int => [$a['code'], $a['ref']] <=> [$b['code'], $b['ref']]);

        return [
            'schema' => self::SCHEMA,
            'designation' => (string)($assembly['designation'] ?? ''),
            'name' => (string)($assembly['name'] ?? ''),
            'sections' => $out,
            'bom_rows' => $flat,
            'mass' => $mass,
            'mass_check' => $massCheck,
            'issues' => array_values($issues),
        ];
    }

    /**
     * Разложить состав по строкам-прототипам и слить одинаковые обозначения (сумма количества).
     * @param list<array> $issues
     * @return list<array>
     */
    private function normalize(array $assembly, array &$issues): array
    {
        $byKey = [];
        foreach ((array)($assembly['items'] ?? []) as $i => $item) {
            if (!is_array($item)) continue;
            $kind = (string)($item['kind'] ?? '');
            $section = self::KIND_SECTION[$kind] ?? null;
            $ref = (string)($item['designation'] ?? $item['std_id'] ?? ('#' . $i));
            if ($section === null) {
                $issues[] = ['code' => 'kind_unknown', 'severity' => 'error', 'ref' => $ref];
                continue;
            }
            $qty = max(1, (int)round((float)($item['qty'] ?? 1)));
            $key = $section . "\x1f" . ($item['designation'] ?? '') . "\x1f" . ($item['std_id'] ?? '') . "\x1f" . ($item['material'] ?? '') . "\x1f" . ($item['name'] ?? '');
            if (!isset($byKey[$key])) {
                $byKey[$key] = [
                    'kind' => $kind, 'section' => $section,
                    'designation' => (string)($item['designation'] ?? ''),
                    'name' => (string)($item['name'] ?? ($item['designation'] ?? '')),
                    'standard' => (string)($item['standard'] ?? ''),
                    'material' => (string)($item['material'] ?? ''),
                    'std_id' => (string)($item['std_id'] ?? ''),
                    'format' => $item['format'] ?? null,
                    'zone' => $item['zone'] ?? null,
                    'note' => $item['note'] ?? null,
                    'size' => isset($item['size']) ? (float)$item['size'] : null,
                    'qty' => 0,
                    'declared_kg' => isset($item['mass_kg']) ? (float)$item['mass_kg'] : null,
                    'volumes' => [],
                    'catalog_kg' => null,
                    'unit_kg' => null,
                    'brep_kg' => null,
                    'position' => null,
                ];
            }
            $r = &$byKey[$key];
            $r['qty'] += $qty;
            // Тела B-Rep описывают одну составную часть: у одинаковых обозначений берутся у первой записи.
            if ($r['volumes'] === []) foreach ((array)($item['bodies'] ?? []) as $b) {
                $v = (float)(is_array($b) ? ($b['volume_mm3'] ?? 0.0) : 0.0);
                if ($v > 0.0) $r['volumes'][] = $v;
            }
            if ($r['declared_kg'] === null && isset($item['mass_kg'])) $r['declared_kg'] = (float)$item['mass_kg'];
            unset($r);
        }
        return array_values($byKey);
    }

    /**
     * Масса каждой строки: деталь — из тел B-Rep и плотности материала, покупное — из справочника; рядом
     * запоминается расхождение между заявленной массой и массой тела. Тут же копятся замечания о данных.
     * @param list<array> $rows
     * @param list<array> $issues
     */
    private function assignMasses(array &$rows, array &$issues): void
    {
        foreach ($rows as &$r) {
            $rem = ($r['designation'] !== '' ? $r['designation'] : ($r['std_id'] !== '' ? $r['std_id'] : $r['name']));
            $brep = null;
            if ($r['kind'] === 'part') {
                if ($r['volumes'] === []) {
                    $issues[] = ['code' => 'part_without_brep', 'severity' => 'warn', 'ref' => $rem];
                } elseif ($r['material'] === '') {
                    $issues[] = ['code' => 'material_missing', 'severity' => 'error', 'ref' => $rem];
                } else {
                    $rho = $this->materialRho($r['material']);
                    if ($rho === null) {
                        $issues[] = ['code' => 'material_unknown', 'severity' => 'error', 'ref' => $rem];
                    } else {
                        $brep = $rho * array_sum($r['volumes']) * 1e-9;
                    }
                }
            }
            $r['brep_kg'] = $brep;

            if ($r['kind'] === 'standard' && $r['std_id'] !== '') {
                $part = $this->stdPart($r['std_id']);
                if ($part === null) {
                    $issues[] = ['code' => 'std_part_unknown', 'severity' => 'error', 'ref' => $rem];
                } else {
                    $r['catalog_kg'] = (float)$part['mass_kg'];
                    if ($r['standard'] === '') $r['standard'] = (string)$part['standard'];
                    if ($r['size'] === null) $r['size'] = (float)$part['key_size_mm'];
                }
            }

            $r['unit_kg'] = $brep ?? $r['declared_kg'] ?? $r['catalog_kg'];
            if ($r['unit_kg'] === null) {
                $issues[] = ['code' => $r['kind'] === 'part' ? 'part_without_mass' : 'row_without_mass', 'severity' => 'warn', 'ref' => $rem];
            }

            // Опорная масса для сверки: у детали — масса тела B-Rep, у покупного — масса справочника.
            $reference = $r['kind'] === 'standard' ? $r['catalog_kg'] : $brep;
            $r['mass_deviation_pct'] = ($reference !== null && $reference > 0.0 && $r['declared_kg'] !== null)
                ? round(abs($r['declared_kg'] - $reference) / $reference * 100.0, 4)
                : null;
        }
        unset($r);
    }

    /**
     * Отбор строк раздела: по возрастанию обозначения. Материалы и документация — по обозначению, стандартные
     * изделия — по алфавиту наименований, затем по стандарту и по возрастанию размера (ГОСТ 2.106).
     * @param list<array> $rows
     */
    private function sortRows(array &$rows): void
    {
        usort($rows, static function (array $a, array $b): int {
            $sec = strcmp($a['section'], $b['section']);
            if ($sec !== 0) return $sec;
            if ($a['section'] === 'standard') {
                return [$a['name'], $a['standard'], (float)($a['size'] ?? 0.0), $a['std_id']]
                    <=> [$b['name'], $b['standard'], (float)($b['size'] ?? 0.0), $b['std_id']];
            }
            return strcmp($a['designation'] !== '' ? $a['designation'] : $a['name'], $b['designation'] !== '' ? $b['designation'] : $b['name']);
        });
    }

    /**
     * Сквозная нумерация позиций по разделам: сборочные единицы → детали → стандартные изделия.
     * @param list<array> $rows
     * @param list<array> $sections
     */
    private function assignPositions(array &$rows, array $sections): void
    {
        $order = array_flip(array_column($sections, 'code'));
        $n = 0;
        foreach (self::POSITIONED as $code) {
            if (!isset($order[$code])) continue;
            foreach ($rows as &$r) {
                if ($r['section'] === $code && $r['qty'] > 0) $r['position'] = ++$n;
            }
            unset($r);
        }
    }

    /**
     * Итоговые массы разделов: детали, покупные, материалы и масса тел B-Rep.
     * @param list<array> $rows
     * @return array<string,float>
     */
    private function sumMass(array $rows): array
    {
        $parts = 0.0; $standard = 0.0; $materials = 0.0; $brep = 0.0;
        foreach ($rows as $r) {
            $unit = (float)($r['unit_kg'] ?? 0.0);
            $sum = $unit * (int)$r['qty'];
            if ($r['kind'] === 'part') $parts += $sum;
            elseif ($r['kind'] === 'standard') $standard += $sum;
            elseif ($r['kind'] === 'material') $materials += $sum;
            if ($r['brep_kg'] !== null) $brep += $r['brep_kg'] * (int)$r['qty'];
        }
        return [
            'parts_kg' => round($parts, 6),
            'standard_kg' => round($standard, 6),
            'materials_kg' => round($materials, 6),
            'brep_kg' => round($brep, 6),
        ];
    }

    /**
     * Сверка массы основной надписи с массой тел B-Rep и заявленной массой изделия.
     * @param list<array> $rows
     * @param array<string,float> $mass
     * @param list<array> $issues
     * @return array
     */
    private function checkMass(array $assembly, array $rows, array $mass, float $tolerance, array &$issues): array
    {
        $offenders = [];
        foreach ($rows as $r) {
            if ($r['mass_deviation_pct'] !== null && $r['mass_deviation_pct'] > $tolerance) {
                $offenders[] = [
                    'ref' => $r['designation'] !== '' ? $r['designation'] : $r['name'],
                    'kind' => $r['kind'],
                    'brep_kg' => round((float)($r['brep_kg'] ?? $r['catalog_kg'] ?? 0.0), 6),
                    'declared_kg' => round((float)($r['declared_kg'] ?? 0.0), 6),
                    'deviation_pct' => (float)$r['mass_deviation_pct'],
                ];
            }
        }
        $hasDeclared = array_key_exists('mass_kg', $assembly) && $assembly['mass_kg'] !== null;
        $declared = $hasDeclared ? (float)$assembly['mass_kg'] : ($mass['parts_kg'] + $mass['standard_kg'] + $mass['materials_kg']);
        $deviation = ($mass['parts_kg'] + $mass['standard_kg'] + $mass['materials_kg']) - $declared;
        $pct = $declared > 0.0 ? abs($deviation) / $declared * 100.0 : 0.0;
        $totalOk = !$hasDeclared || $pct <= $tolerance;
        // Деталь без тела B-Rep или без массы тела подтвердить нечем: сверка не может считаться полной.
        $unverified = 0;
        foreach ($rows as $r) if ($r['kind'] === 'part' && $r['brep_kg'] === null) $unverified++;
        $ok = $offenders === [] && $totalOk && $unverified === 0;
        if ($hasDeclared && !$totalOk) {
            $issues[] = ['code' => 'total_mass_mismatch', 'severity' => 'error', 'ref' => (string)($assembly['designation'] ?? '')];
        }
        return [
            'ok' => $ok,
            'brep_kg' => $mass['brep_kg'],
            'declared_kg' => round($declared, 6),
            'deviation_kg' => round($deviation, 6),
            'deviation_pct' => round($pct, 4),
            'tolerance_pct' => round($tolerance, 4),
            'offenders' => $offenders,
        ];
    }

    /**
     * Порядок и названия разделов из rita_draw_rule: строка bom.sections задаёт порядок названий, строки
     * bom.section.<код> связывают название с кодом раздела. Нет данных — латинский запасной порядок.
     * @return list<array{code:string,title:string}>
     */
    private function sections(): array
    {
        $order = [];
        foreach ($this->rules('bom.sections') as $v) foreach (explode(';', $v) as $t) {
            $t = trim($t);
            if ($t !== '') $order[] = $t;
        }
        $titles = [];
        foreach ($this->mem->rows("SELECT code, value FROM rita_draw_rule WHERE code LIKE 'bom.section.%'") as $r) {
            $titles[trim((string)$r['value'])] = substr((string)$r['code'], strlen('bom.section.'));
        }
        $out = [];
        foreach ($order as $t) if (isset($titles[$t])) $out[] = ['code' => $titles[$t], 'title' => $t];
        if ($out === []) foreach (self::FALLBACK_ORDER as $c) $out[] = ['code' => $c, 'title' => $c];
        return $out;
    }

    /** @return list<string> значения правила rita_draw_rule по коду */
    private function rules(string $code): array
    {
        return array_values(array_map(static fn(array $r): string => (string)$r['value'],
            $this->mem->rows('SELECT value FROM rita_draw_rule WHERE code = ?', [$code])));
    }

    /** Норму расхождения масс держим данными; пока строки нет — запасная. */
    private function tolerancePct(): float
    {
        $v = $this->mem->value("SELECT value FROM rita_draw_rule WHERE code = 'mass_tolerance_pct'");
        return is_numeric($v) ? (float)$v : self::DEFAULT_TOLERANCE_PCT;
    }

    /** Плотность материала (кг/м³) по обозначению; null — материала нет в справочнике. */
    private function materialRho(string $id): ?float
    {
        $this->loadMaterials();
        return $this->materials[$id] ?? null;
    }

    /** @return array|null строка покупного изделия (масса, стандарт, посадочный размер) */
    private function stdPart(string $id): ?array
    {
        $gen = $this->mem->tableGen('rita_eng_std_part');
        if ($this->stdParts === null || $this->stdGen !== $gen) {
            $this->stdParts = [];
            foreach ($this->mem->rows('SELECT id, mass_kg, standard, key_size_mm FROM rita_eng_std_part WHERE verified = 1') as $r) {
                $this->stdParts[(string)$r['id']] = [
                    'mass_kg' => (float)$r['mass_kg'],
                    'standard' => (string)$r['standard'],
                    'key_size_mm' => (float)$r['key_size_mm'],
                ];
            }
            $this->stdGen = $gen;
        }
        return $this->stdParts[$id] ?? null;
    }

    private function loadMaterials(): void
    {
        $gen = $this->mem->tableGen('rita_eng_material');
        if ($this->materials !== null && $this->matGen === $gen) return;
        $this->materials = [];
        foreach ($this->mem->rows('SELECT id, rho FROM rita_eng_material WHERE verified = 1') as $r) {
            $this->materials[(string)$r['id']] = (float)$r['rho'];
        }
        $this->matGen = $gen;
    }

    /**
     * Строка спецификации для выпуска: графы листа ГОСТ 2.106 + масса и материал.
     * @return array
     */
    private function publicRow(array $r): array
    {
        return [
            'section' => $r['section'],
            'position' => $r['position'],
            'designation' => $r['designation'],
            'name' => $r['name'],
            'qty' => (int)$r['qty'],
            'format' => $r['format'] !== null ? (string)$r['format'] : null,
            'zone' => $r['zone'] !== null ? (string)$r['zone'] : null,
            'note' => $r['note'] !== null ? (string)$r['note'] : null,
            'standard' => $r['standard'] !== '' ? $r['standard'] : null,
            'material' => $r['material'] !== '' ? $r['material'] : null,
            'mass_kg' => $r['unit_kg'] !== null ? round((float)$r['unit_kg'], 6) : null,
        ];
    }
}
