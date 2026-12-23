<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaFuncTree.php';
require_once __DIR__ . '/RitaPrincipleMatcher.php';
require_once __DIR__ . '/RitaPortGraph.php';
require_once __DIR__ . '/RitaLayoutSeed.php';
require_once __DIR__ . '/RitaRcl2Emitter.php';
require_once __DIR__ . '/../solvers/RitaFrameSolver.php';

/**
 * Сборка ансамбля принципиальных схем (Rita/ai-engineer/03 §3, 14 §4, 23 Ф5-L3; порт eng.synth, действие synthesize):
 *
 *   носители функций (заданы цепочкой units или выведены из дерева функций и принципов)
 *     → RitaPortGraph::variants — 4–8 принципиально разных схем с переходниками, муфтами и кожухами
 *     → RitaLayoutSeed — габариты, раскладка, рама
 *     → RitaFrameSolver::design — самый лёгкий профиль рамы, проходящий Мизеса, устойчивость и прогиб
 *     → RitaRcl2Emitter — программа RCL-2 и расстановка для сборки в МИР 4D.
 *
 * Кандидат rita-arch-cand/1 честен: находки графа (нехватка момента, нет стыковки), раскладки (нет закона габарита)
 * и рамы (профиль не найден) остаются в нём, а не прячутся; готовым считается кандидат без блокирующих находок.
 * Ранжирование — сначала готовые, затем меньшая масса и больший КПД цепи. Слова и числа — в SQL, здесь только порядок.
 */
final class RitaArchSynth
{
    public const SCHEMA = 'rita-arch-cand-set/1';
    /** Находки, при которых схема не может считаться готовой. */
    private const BLOCKING = ['no_port_match', 'no_ports', 'unknown_unit', 'ratio_out_of_range', 'adapter_without_ports', 'torque_short', 'speed_mismatch', 'frame_failed', 'frame_degenerate'];

    public function __construct(private RitaMemory $mem) {}

    /**
     * @param array{units?:list<array>, functions?:list, drive?:array, need?:array, variants?:int, links?:list} $in
     */
    public function synthesize(array $in): array
    {
        $missing = [];
        $units = (array)($in['units'] ?? []);
        $tree = null;
        if ($units === [] && !empty($in['functions'])) [$units, $tree, $missing] = $this->unitsFromFunctions($in);
        if ($units === []) {
            return ['schema' => self::SCHEMA, 'nodes' => [], 'edges' => [], 'missing' => array_values(array_unique(array_merge($missing, ['units']))),
                'complete' => false, 'ready' => false, 'candidates' => []];
        }
        $limit = max(1, (int)($in['variants'] ?? $this->norm('variants', '4')));
        $graphs = (new RitaPortGraph($this->mem))->variants($units, $limit, isset($in['links']) ? ['links' => $in['links']] : []);
        $seed = new RitaLayoutSeed($this->mem);
        $emitter = new RitaRcl2Emitter($this->mem);
        $solver = new RitaFrameSolver($this->mem);
        $cands = [];
        foreach ($graphs as $k => $g) {
            $layout = $seed->place($g);
            $frame = null;
            $issues = array_merge($g['issues'], $layout['issues']);
            if (is_array($layout['frame2d'])) {
                $d = $solver->design($layout['frame2d']);
                $frame = ['ok' => (bool)($d['ok'] ?? false) && (bool)($d['selected'] ?? false), 'profile_id' => $d['profile_id'] ?? null,
                    'max_deflection_mm' => isset($d['max_deflection']) ? round((float)$d['max_deflection'], 3) : null,
                    'deflection_limit_mm' => $layout['frame2d']['deflection_limit'],
                    'checks' => array_map(static fn(array $c): array => ['kind' => $c['kind'], 'passed' => (bool)$c['passed']], (array)($d['checks'] ?? [])),
                    'error' => $d['error'] ?? null];
                if (!$frame['ok']) $issues[] = ['code' => 'frame_failed', 'error' => $frame['error']];
            }
            $id = 'cand-' . ($k + 1);
            $cand = ['schema' => 'rita-arch-cand/1', 'id' => $id, 'choice' => $g['choice'] ?? [], 'graph' => $g, 'layout' => $layout,
                'frame_profile' => $frame['profile_id'] ?? ($layout['frame3d']['profile'] ?? null)];
            $rcl = $emitter->emit($cand);
            $issues = array_merge($issues, $rcl['issues']);
            $eta = 1.0;
            foreach ($g['units'] as $u) if (!empty($u['inserted'])) $eta *= (float)($u['efficiency'] ?? 1);
            $codes = array_values(array_unique(array_column($issues, 'code')));
            $frameMass = $this->frameMass($layout['frame3d'] ?? null, (string)($cand['frame_profile'] ?? ''));
            $cost = $frameMass * (float)$this->norm('frame_cost_k', '0.6');
            foreach ($layout['boxes'] as $bx) $cost += $bx['mass_kg'] * (float)($bx['cost_k'] ?? 1);
            $cands[] = ['schema' => 'rita-arch-cand/1', 'id' => $id, 'choice' => $g['choice'] ?? [],
                'units' => array_map(static fn(array $u): array => array_intersect_key($u, array_flip(['id', 'concept', 'inserted', 'reason', 'u', 'efficiency', 'state', 'covers'])), $g['units']),
                'links' => $g['links'], 'mounts' => $g['mounts'], 'layout' => $layout, 'frame' => $frame,
                'rcl' => ['text' => $rcl['text'], 'placements' => $rcl['placements'], 'mates' => $rcl['mates']],
                'title' => implode(' → ', array_map(static fn(array $u): string => preg_replace('/^obj:/', '', (string)$u['concept']), array_filter($g['units'], static fn(array $u): bool => empty($u['covers'])))),
                'metrics' => ['mass_kg' => round($layout['mass_kg'] + $frameMass, 2), 'frame_kg' => round($frameMass, 2), 'cost_rel' => round($cost, 2),
                    'efficiency' => round($eta, 4), 'units' => count($g['units']),
                    'inserted' => count(array_filter($g['units'], static fn(array $u): bool => !empty($u['inserted'])))],
                // Проверки для каскада F1 главного инженера: рама уходит в solver.frame тем же путём подбора.
                'checks' => is_array($layout['frame2d']) ? [['port' => 'solver.frame', 'kind' => 'frame', 'scene' => $layout['frame2d']]] : [],
                'issues' => $issues, 'ok' => array_intersect($codes, self::BLOCKING) === []];
        }
        usort($cands, static fn(array $a, array $b): int => [$b['ok'], $a['metrics']['mass_kg'], -$a['metrics']['efficiency']]
            <=> [$a['ok'], $b['metrics']['mass_kg'], -$b['metrics']['efficiency']]);
        $best = $cands[0] ?? null;
        $ready = $best !== null && $best['ok'];
        return ['schema' => self::SCHEMA, 'nodes' => $best['units'] ?? [], 'edges' => $best['links'] ?? [],
            'missing' => $ready ? $missing : array_values(array_unique(array_merge($missing, array_column($best['issues'] ?? [], 'code')))),
            'complete' => $ready, 'ready' => $ready, 'tree' => $tree, 'candidates' => $cands];
    }

    /**
     * Вход по контракту документа 10 (главный инженер): rita-spec/1. Носители — из spec.synth (явная постановка
     * синтеза: units или functions с drive/need) либо из units/functions самого задания; без них — честный ответ
     * «не готово» с пробелом spec_functions, а не выдуманная схема. Бюджет тактов ограничивает число вариантов.
     */
    public function fromSpec(array $spec, int $budget = 0): array
    {
        $src = is_array($spec['synth'] ?? null) ? $spec['synth'] : $spec;
        $in = array_intersect_key($src, array_flip(['units', 'functions', 'drive', 'need', 'limits', 'links', 'variants']));
        if ($budget > 0) $in['variants'] = min((int)($in['variants'] ?? $this->norm('variants', '4')), max(1, $budget));
        if (empty($in['units']) && empty($in['functions'])) {
            return ['schema' => self::SCHEMA, 'nodes' => [], 'edges' => [], 'missing' => ['spec_functions'], 'complete' => false,
                'ready' => false, 'candidates' => []];
        }
        return $this->synthesize($in);
    }

    /**
     * Дерево функций → носители: каждому узлу дерева — первый подходящий носитель из принципов (с границами применимости
     * из limits); первый узел получает состояние привода drive, последний — потребность нагрузки need.
     * @return array{0:list<array>,1:array,2:list<string>}
     */
    private function unitsFromFunctions(array $in): array
    {
        $tree = (new RitaFuncTree($this->mem))->build(['functions' => $in['functions']]);
        $missing = $tree['missing'];
        $matcher = new RitaPrincipleMatcher($this->mem);
        $units = [];
        $n = count($tree['nodes']);
        foreach ($tree['nodes'] as $i => $node) {
            $carriers = $matcher->match((string)$node['func_id'], (array)($in['limits'] ?? []));
            if ($carriers === []) { $missing[] = 'carrier:' . $node['func_id']; continue; }
            $u = ['id' => 'n' . ($i + 1), 'concept' => (string)$carriers[0]['carrier_concept'], 'func_id' => $node['func_id']];
            if ($i === 0 && !empty($in['drive'])) $u['out'] = (array)$in['drive'];
            if ($i === $n - 1 && !empty($in['need'])) $u['need'] = (array)$in['need'];
            $units[] = $u;
        }
        return [$units, $tree, $missing];
    }

    /** Масса рамы: длина стержней frame3d × погонная масса подобранного профиля. */
    private function frameMass(?array $f, string $profile): float
    {
        if ($f === null || $profile === '') return 0.0;
        $kgm = (float)($this->mem->value('SELECT mass_kg_m FROM rita_eng_profile WHERE id = ?', [$profile]) ?? 0);
        $len = 0.0;
        foreach ($f['members'] as $m) { $a = $f['nodes'][$m[0]]; $b = $f['nodes'][$m[1]]; $len += sqrt(($b[0] - $a[0]) ** 2 + ($b[1] - $a[1]) ** 2 + ($b[2] - $a[2]) ** 2); }
        return $kgm * $len / 1000.0;
    }

    private function norm(string $key, string $fallback): string
    {
        $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'layout.norm' AND version = 1 AND key_name = ?", [$key]);
        return $v === null || $v === false ? $fallback : (string)$v;
    }
}
