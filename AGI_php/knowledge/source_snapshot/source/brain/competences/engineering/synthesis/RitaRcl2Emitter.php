<?php
declare(strict_types=1);

/**
 * Трансляция кандидата архитектуры rita-arch-cand/1 в программу RCL-2 сопряжённой сборки (Rita/ai-engineer/14, 16,
 * 23 f5-3-3). Программа — текст, который разбирает Rita/js/rita-rcl-v2.mjs (parseRcl2) и строят генераторы тел
 * assets/js/cad/features/*; положение деталей в RCL-2 задают сопряжения, поэтому расстановка по раскладке отдаётся
 * отдельным списком placements (мм) для сборки.
 *
 *  - рама — frame_weldment по frame3d раскладки (узлы с 1, сечение — подобранное решателем или норма раскладки);
 *  - узел — оболочка по rita_eng_rcl_map (обычно shell_housing: внутренний объём = габарит − 2·стенка) с расточкой
 *    под вал по оси потока на высоте оси; диаметр — ∛(16·T/(π·[τ])) по моменту из графа портов;
 *  - сопряжения: соосность расточек соседних вращающихся узлов по связям графа, параллельность опорных плоскостей.
 * Имена деталей — латиница из id узлов, чтобы ссылки «деталь.порт» оставались однозначными.
 */
final class RitaRcl2Emitter
{
    public const SCHEMA = 'rita-rcl2-program/1';

    public function __construct(private RitaMemory $mem) {}

    /** @param array $cand rita-arch-cand/1: {id, graph: rita-port-graph/1, layout: rita-layout/1, frame_profile?} */
    public function emit(array $cand): array
    {
        $graph = (array)($cand['graph'] ?? []);
        $layout = (array)($cand['layout'] ?? []);
        $issues = [];
        $lines = ['# ' . (string)($cand['id'] ?? 'cand') . ' — ' . self::SCHEMA, 'datum name=base kind=plane at=0,0,0 normal=0,0,1'];
        $placements = [];

        $f = $layout['frame3d'] ?? null;
        if (is_array($f) && $f['nodes'] !== []) {
            $section = $this->section((string)($cand['frame_profile'] ?? $f['profile'] ?? ''), $issues);
            $nodes = implode(';', array_map(fn(array $p): string => implode(',', array_map([$this, 'n'], $p)), $f['nodes']));
            $members = implode(';', array_map(static fn(array $m): string => ($m[0] + 1) . '-' . ($m[1] + 1) . ':' . $section, $f['members']));
            $lines[] = "frame_weldment name=frame nodes=$nodes members=$members section=$section corner=miter";
            $placements[] = ['name' => 'frame', 'at' => [0, 0, 0]];
        }

        $stateOf = [];
        foreach ((array)($graph['units'] ?? []) as $u) $stateOf[$u['id']] = (array)($u['state'] ?? []);
        $names = [];
        foreach ((array)($layout['boxes'] ?? []) as $b) {
            $name = 'u_' . preg_replace('/[^A-Za-z0-9_]/', '_', (string)$b['unit']);
            $names[$b['unit']] = $name;
            $map = $this->mem->row('SELECT rcl_kind, wall_mm FROM rita_eng_rcl_map WHERE concept = ?', [(string)$b['concept']])
                ?? $this->mem->row("SELECT rcl_kind, wall_mm FROM rita_eng_rcl_map WHERE concept = '*'") ?? ['rcl_kind' => 'shell_housing', 'wall_mm' => 8];
            $w = (float)$map['wall_mm'];
            [$L, $B, $H] = $b['size'];
            $inner = [max($L - 2 * $w, $w), max($B - 2 * $w, $w), max($H - 2 * $w, $w)];
            $line = "shell_housing name=$name inner=" . implode(',', array_map([$this, 'n'], $inner)) . ' wall=' . $this->n($w);
            if ($b['covers'] === null && $b['axis'] === '+x') {
                $d = $this->shaftD((float)($stateOf[$b['unit']]['T_Nm'] ?? 0));
                if ($d < min($B, $H) - 2 * $w) $line .= ' bores=x:0,0,' . $this->n($H * (float)$b['shaft_h']) . ':' . $this->n($d);
                else $issues[] = ['code' => 'bore_too_large', 'unit' => $b['unit'], 'd_mm' => $d];
            }
            $lines[] = $line;
            $placements[] = ['name' => $name, 'unit' => $b['unit'], 'concept' => $b['concept'],
                'at' => [round($b['at'][0] + $L / 2, 1), round($b['at'][1], 1), round($b['at'][2], 1)], 'estimate' => (bool)($b['estimate'] ?? true)];
        }

        // Сопряжения по связям графа: соосность валов соседних узлов на горизонтальной линии, общая база опор.
        $bored = [];
        foreach ($lines as $l) if (preg_match('/^shell_housing name=(\S+) .*bores=/', $l, $m)) $bored[$m[1]] = true;
        $mates = [];
        foreach ((array)($graph['links'] ?? []) as $l) {
            if ($l['kind'] !== 'mech_rot') continue;
            $a = $names[$l['from']['unit']] ?? null; $b = $names[$l['to']['unit']] ?? null;
            if ($a === null || $b === null || !isset($bored[$a], $bored[$b])) continue;
            $mates["$a|$b"] = "mate kind=coaxial a=$a.bore_1 b=$b.bore_1";
        }
        $first = null;
        foreach ($names as $unit => $name) {
            if (!isset($bored[$name])) continue;
            if ($first === null) { $first = $name; continue; }
            $mates["$first|$name|base"] = "mate kind=parallel a=$first.mount_base b=$name.mount_base";
        }
        $lines = array_merge($lines, array_values($mates));
        return ['schema' => self::SCHEMA, 'text' => implode("\n", $lines) . "\n", 'placements' => $placements,
            'elements' => count($lines) - 2 - count($mates), 'mates' => count($mates), 'issues' => $issues];
    }

    /** Диаметр вала первого приближения по моменту: ∛(16·T/(π·[τ])), не меньше нормы; округление до 2 мм. */
    private function shaftD(float $T): float
    {
        $tau = (float)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'rcl.norm' AND version = 1 AND key_name = 'shaft_tau_MPa'") ?? 20);
        $min = (float)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'rcl.norm' AND version = 1 AND key_name = 'shaft_min_mm'") ?? 12);
        $d = $T > 0 ? (16 * $T * 1000 / (M_PI * $tau)) ** (1 / 3) : 0;
        return max($min, 2 * ceil($d / 2));
    }

    /** Короткое имя сечения RCL-2 из профиля справочника (вид → приставка — строки rcl.profile_prefix). */
    private function section(string $profileId, array &$issues): string
    {
        $p = $profileId !== '' ? $this->mem->row('SELECT kind, h_mm, b_mm, s_mm FROM rita_eng_profile WHERE id = ?', [$profileId]) : null;
        $prefix = $p !== null ? $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'rcl.profile_prefix' AND version = 1 AND key_name = ?", [(string)$p['kind']]) : null;
        if ($p === null || $prefix === null || $prefix === false) {
            $issues[] = ['code' => 'section_unknown', 'profile' => $profileId];
            return 'tube60x60x4';
        }
        return (string)$prefix . ($p['kind'] === 'tube_round'
            ? $this->n((float)$p['h_mm']) . 'x' . $this->n((float)$p['s_mm'])
            : $this->n((float)$p['h_mm']) . 'x' . $this->n((float)$p['b_mm']) . 'x' . $this->n((float)$p['s_mm']));
    }

    private function n(float|int $v): string
    {
        $r = round((float)$v, 1);
        return $r == floor($r) ? (string)(int)$r : (string)$r;
    }
}
