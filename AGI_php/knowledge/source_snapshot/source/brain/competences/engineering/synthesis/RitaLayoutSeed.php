<?php
declare(strict_types=1);

/**
 * Начальный 3D-скелет синтеза (Rita/ai-engineer/14 §4 п. 2, 23 f5-3-2): граф портов rita-port-graph/1 → габаритные
 * зоны узлов, раскладка по оси потока и стержневой граф несущей рамы.
 *
 * 1. Габарит каждого узла — первое приближение масштабного закона rita_eng_unit_envelope: размер0 · (X / X0)^k, где X —
 *    мощность на входе, момент на выходе или сила (по состоянию потока из графа портов). Узел без закона получает
 *    условную оболочку «*» и находку no_envelope — оценка не выдаётся за каталожный размер.
 * 2. Раскладка по rita_eng_flow_axis: валопровод — горизонтально вдоль +x с зазором layout.norm.gap_mm, оси валов
 *    соосны (подставка под узел — pedestal_mm); самотёк вещества — сверху вниз; кожух — поверх закрываемого узла.
 * 3. Рама: два продольных рельса под всеми узлами на опорах и поперечины по краям каждого узла (frame3d — узлы и стержни
 *    в мм для сварной рамы RCL-2) и плоская расчётная схема рельса (frame2d — сцена solver.frame: мм, Н, МПа; вес узлов
 *    приложен к поперечинам, автоподбор профиля, предельный прогиб L/defl_ratio) — она уходит в RitaFrameSolver на И3.
 * Числа (зазоры, сталь, прогиб, g) — строки layout.norm; здесь только порядок раскладки. Выход — rita-layout/1.
 */
final class RitaLayoutSeed
{
    public const SCHEMA = 'rita-layout/1';

    public function __construct(private RitaMemory $mem) {}

    /** @param array $graph rita-port-graph/1 */
    public function place(array $graph): array
    {
        $gap = (float)$this->norm('gap_mm', '60');
        $margin = (float)$this->norm('margin_mm', '40');
        $g = (float)$this->norm('g', '9.81');
        $issues = [];
        $units = array_values((array)($graph['units'] ?? []));
        $kindAfter = [];   // вид связи, по которой узел получает поток
        foreach ((array)($graph['links'] ?? []) as $l) $kindAfter[$l['to']['unit']] ??= (string)$l['kind'];
        $mountOf = [];
        foreach ((array)($graph['mounts'] ?? []) as $m) $mountOf[$m['unit']][] = $m;

        // 1. Габариты.
        $boxes = [];
        foreach ($units as $u) {
            $env = $this->envelope((string)$u['concept'], (array)($u['state'] ?? []), (array)($u['need'] ?? []));
            if ($env['fallback']) $issues[] = ['code' => 'no_envelope', 'unit' => $u['id'], 'concept' => $u['concept']];
            $boxes[$u['id']] = ['unit' => $u['id'], 'concept' => (string)$u['concept'], 'size' => $env['size'], 'mass_kg' => $env['mass'], 'cost_k' => $env['cost_k'],
                'shaft_h' => $env['shaft_h'], 'scale' => $env['scale'], 'covers' => $u['covers'] ?? null, 'at' => [0.0, 0.0, 0.0],
                'pedestal_mm' => 0.0, 'axis' => '+x', 'mounted' => isset($mountOf[$u['id']]), 'estimate' => !$env['verified']];
        }

        // 2. Раскладка: по потоку; вертикальная ветка (самотёк) — вниз под предыдущим узлом.
        $x = 0.0; $prevId = null;
        foreach ($units as $u) {
            $id = $u['id'];
            if ($boxes[$id]['covers'] !== null) continue;
            $kind = $kindAfter[$id] ?? 'mech_rot';
            $axis = $this->axis($kind);
            $boxes[$id]['axis'] = $axis['axis'];
            [$L, , $H] = $boxes[$id]['size'];
            if ($prevId !== null && $axis['gravity']) {
                $p = $boxes[$prevId];
                $boxes[$id]['at'] = [$p['at'][0], $p['at'][1], $p['at'][2] - $gap - $H];
            } else {
                $boxes[$id]['at'] = [$x, 0.0, 0.0];
                $x += $L + $gap;
            }
            $prevId = $id;
        }
        // Соосность валов: общая высота оси — по самому высокому узлу горизонтальной линии; ниже стоящим — подставки.
        $axisZ = 0.0;
        foreach ($boxes as $b) if ($b['covers'] === null && $b['at'][2] >= 0 && $b['axis'] === '+x') $axisZ = max($axisZ, $b['size'][2] * $b['shaft_h']);
        foreach ($boxes as $id => $b) {
            if ($b['covers'] !== null || $b['at'][2] < 0 || $b['axis'] !== '+x') continue;
            $ped = $axisZ - $b['size'][2] * $b['shaft_h'];
            $boxes[$id]['pedestal_mm'] = round($ped, 1);
            $boxes[$id]['at'][2] = round($ped, 1);
        }
        // Кожух — поверх закрываемого узла с запасом.
        foreach ($boxes as $id => $b) {
            if ($b['covers'] === null || !isset($boxes[$b['covers']])) continue;
            $c = $boxes[$b['covers']];
            $boxes[$id]['size'] = [$c['size'][0] + 2 * $margin, $c['size'][1] + 2 * $margin, $c['size'][2] + $margin];
            $boxes[$id]['at'] = [$c['at'][0] - $margin, 0.0, $c['at'][2]];
            $boxes[$id]['axis'] = $c['axis'];
        }

        // 3. Рама под узлами горизонтальной линии на опорах.
        $based = array_values(array_filter($boxes, static fn(array $b): bool => $b['covers'] === null && $b['mounted'] && $b['at'][2] >= 0));
        $frame = $this->frame($based, $margin, $g, $issues);

        $mass = array_sum(array_column($boxes, 'mass_kg'));
        $lo = [INF, INF, INF]; $hi = [-INF, -INF, -INF];
        foreach ($boxes as $b) for ($k = 0; $k < 3; $k++) {
            $c0 = $k === 1 ? -$b['size'][1] / 2 : $b['at'][$k];
            $lo[$k] = min($lo[$k], $c0); $hi[$k] = max($hi[$k], $c0 + $b['size'][$k]);
        }
        return ['schema' => self::SCHEMA, 'boxes' => array_values($boxes), 'frame3d' => $frame['3d'], 'frame2d' => $frame['2d'],
            'mass_kg' => round($mass, 2), 'bbox_mm' => $boxes === [] ? null : [array_map(static fn($v) => round($v, 1), $lo), array_map(static fn($v) => round($v, 1), $hi)],
            'axis_z_mm' => round($axisZ, 1), 'issues' => $issues];
    }

    /** Рама: два рельса и поперечины по краям узлов (3D) и расчётная схема одного рельса (сцена solver.frame). */
    private function frame(array $based, float $margin, float $g, array &$issues): array
    {
        if ($based === []) return ['3d' => null, '2d' => null];
        $halfB = 0.0;
        $xs = [];
        foreach ($based as $b) {
            $halfB = max($halfB, $b['size'][1] / 2 + $margin);
            $xs[] = round($b['at'][0], 1);
            $xs[] = round($b['at'][0] + $b['size'][0], 1);
        }
        $xs[0] -= $margin; $xs[count($xs) - 1] += $margin;
        $xs = array_values(array_unique($xs));
        sort($xs);
        $nodes = [];
        foreach ($xs as $xv) { $nodes[] = [$xv, -$halfB, 0.0]; $nodes[] = [$xv, $halfB, 0.0]; }
        $members = [];
        $profile = (string)$this->norm('frame_profile', 'prof:30245_60x60x4');
        for ($i = 0; $i < count($xs); $i++) {
            $members[] = [2 * $i, 2 * $i + 1, $profile];                              // поперечина
            if ($i > 0) { $members[] = [2 * $i - 2, 2 * $i, $profile]; $members[] = [2 * $i - 1, 2 * $i + 1, $profile]; }   // рельсы
        }

        // Рельс как балка на двух опорах: вес узла — пополам на два рельса и пополам на две поперечины узла.
        $n2 = array_map(static fn(float $xv): array => [$xv, 0.0], $xs);
        $elements = [];
        $E = (float)$this->norm('E_MPa', '206000');
        for ($i = 1; $i < count($xs); $i++) $elements[] = ['i' => $i - 1, 'j' => $i, 'E' => $E];
        $loads = [];
        foreach ($based as $b) {
            $w = $b['mass_kg'] * $g / 4.0;
            foreach ([$b['at'][0], $b['at'][0] + $b['size'][0]] as $edge) {
                $k = $this->nearest($xs, $edge);
                $loads[$k] = ($loads[$k] ?? 0.0) - $w;
            }
        }
        $span = end($xs) - $xs[0];
        $scene = ['nodes' => $n2, 'elements' => $elements,
            'supports' => [['node' => 0, 'fix' => ['ux', 'uy']], ['node' => count($xs) - 1, 'fix' => ['uy']]],
            'loads' => array_map(static fn(int $k, float $fy): array => ['node' => $k, 'fy' => round($fy, 3)], array_keys($loads), array_values($loads)),
            'material' => ['yield' => (float)$this->norm('yield_MPa', '245')],
            'deflection_limit' => round($span / max(1.0, (float)$this->norm('defl_ratio', '400')), 3),
            'auto_profile' => ['kind' => 'tube_rect']];
        if ($span <= 0) $issues[] = ['code' => 'frame_degenerate'];
        return ['3d' => ['nodes' => $nodes, 'members' => $members, 'profile' => $profile, 'width_mm' => round(2 * $halfB, 1)], '2d' => $scene];
    }

    private function nearest(array $xs, float $v): int
    {
        $best = 0;
        foreach ($xs as $k => $x) if (abs($x - $v) < abs($xs[$best] - $v)) $best = $k;
        return $best;
    }

    /** Габарит по масштабному закону; без закона — условная оболочка «*». */
    private function envelope(string $concept, array $state, array $need): array
    {
        $row = $this->mem->row('SELECT * FROM rita_eng_unit_envelope WHERE concept = ?', [$concept]);
        $fallback = $row === null;
        $row ??= $this->mem->row("SELECT * FROM rita_eng_unit_envelope WHERE concept = '*'")
            ?? ['scale_by' => '', 'ref_value' => 1, 'exponent' => 0, 'l_mm' => 300, 'b_mm' => 200, 'h_mm' => 200, 'mass_kg' => 20, 'shaft_h' => 0.5, 'verified' => 0];
        $by = (string)$row['scale_by'];
        $x = match ($by) {
            'P' => (float)($state['P_W'] ?? $need['P_W'] ?? 0),
            'T' => (float)($state['T_Nm'] ?? $need['T_Nm'] ?? 0),
            'F' => (float)($need['F_N'] ?? $state['F_N'] ?? 0),
            default => 0.0,
        };
        $k = $by !== '' && $x > 0 && (float)$row['ref_value'] > 0 ? ($x / (float)$row['ref_value']) ** (float)$row['exponent'] : 1.0;
        $k = max(0.25, min(8.0, $k));   // за пределами 1/4…8 закон первого приближения не работает
        return ['size' => [round((float)$row['l_mm'] * $k, 1), round((float)$row['b_mm'] * $k, 1), round((float)$row['h_mm'] * $k, 1)],
            'mass' => round((float)$row['mass_kg'] * $k ** 3, 2), 'shaft_h' => (float)$row['shaft_h'], 'scale' => round($k, 4),
            'cost_k' => (float)($row['cost_k'] ?? 1), 'verified' => (int)$row['verified'] === 1, 'fallback' => $fallback];
    }

    private function axis(string $kind): array
    {
        $r = $this->mem->row('SELECT axis, gravity FROM rita_eng_flow_axis WHERE port_kind = ?', [$kind]);
        return ['axis' => (string)($r['axis'] ?? '+x'), 'gravity' => (int)($r['gravity'] ?? 0) === 1];
    }

    private function norm(string $key, string $fallback): string
    {
        $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'layout.norm' AND version = 1 AND key_name = ?", [$key]);
        return $v === null || $v === false ? $fallback : (string)$v;
    }
}
