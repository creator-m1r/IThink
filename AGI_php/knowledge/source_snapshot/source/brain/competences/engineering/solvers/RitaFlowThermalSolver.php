<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';
require_once __DIR__ . '/RitaDenseMatrix.php';

/**
 * Гидравлическая и тепловая сеть машины: узлы с напорами, ветви с сопротивлениями, насосы с рабочей точкой и
 * кавитационным запасом, теплообмен через стенку, оребрение и рубашку (ai-engineer/15, раздел 3в; ai-engineer/04,
 * раздел 4). Единицы строго СИ: м, м³/с, Па, кг, с, К, Вт.
 *
 * Сцена.
 *   `network.nodes[]`   — `id`, напор `head` (м, пьезометрический относительно атмосферы), `fixed` (граница),
 *                          отбор `demand` (м³/с, положительный — из узла), тепловыделение `power_w`,
 *                          предел температуры `limit_K`, фиксированная температура `fixed_temp_K`/`temperature_K`;
 *   `network.branches[]`— `id`, `from`, `to`, `length_m`, `diameter_m`, `roughness_m` (или материал `material`),
 *                          местные потери `zeta` / `losses` (component, state, count) / `component`+`state`,
 *                          явное сопротивление `R` (м/(м³/с)²), `kind` = pipe|pump,
 *                          у насоса `pump`: `head0_m`, `a`, `efficiency`, `npsh_r_m`, `suction_node`;
 *   `fluid`             — имя жидкости (`water`, `air`, `oil_iso_vg46`) или блок со значениями СИ;
 *   `ambient_K`         — температура среды;
 *   `atmosphere_pa`     — атмосферное давление (по умолчанию из `rita_eng_flow_factor`);
 *   `thermal.sources[]` — `node`, `power_w`;
 *   `thermal.exchangers[]` — `hot_node`, `cold_node`, `k_w_m2k`, `area_m2`, `fin_area_m2`, `fin_efficiency`,
 *                          `flow_hot_m3s`, `flow_cold_m3s`, `capacity_hot_w_k`, `capacity_cold_w_k`;
 *   `thermal.walls[]`   — `node`, `ambient_node`, `k_w_m2k`, `area_m2`, `fin_area_m2`, `fin_efficiency`,
 *                          `conductance_w_k`;
 *   `thermal.limits`    — `{node: limit_K}`.
 *
 * Гидравлика (узловой метод Ньютона — Рафсона). Для ветви `i → j`:
 *   ΔH = H_i − H_j + H_насос(Q) − R·Q·|Q| = 0,  H_насос = H_0 − a·Q²;
 *   R = (λ·L/D + Σζ) / (2·g·A²),  λ(Re, ε/D) — Дарси, Re = ρ·v·D/μ.
 * Неразрывность в свободном узле: ΣQ_вых − ΣQ_вх − q_отбор = 0. Неизвестные — напоры свободных узлов и расходы ветвей;
 * система линеаризуется аналитической матрицей Якоби и решается `RitaDenseMatrix::qrSolve`, шаг — с дроблением.
 *
 * Насос и кавитация. Рабочая точка — из решения сети. Располагаемый запас
 *   NPSH_a = H_вс + (p_атм − p_пар)/(ρ·g) + v²/(2·g),
 * запас `NPSH_a − NPSH_r` сравнивается с требуемым `rita_eng_flow_factor.npsh_margin_min` (не менее).
 *
 * Теплообмен. Узлы тепловой сети — узлы гидравлики с тепловыделением и связями. Теплообменник — противоточная схема
 * с эффективностью ε(NTU, C_min/C_max) и проводимостью `G = ε·C_min`: Q = G·(T_гор − T_хол). Стенка и оребрение —
 * `G = k·(F + η·F_рёбер)`. Установившиеся температуры — решение линейной системы `ΣG·(T_i − T_j) = P_i`
 * (симметричная матрица, `RitaDenseMatrix::solveSymmetric`); `ΔT_ln` теплообменника восстанавливается из Q, G и
 * теплоёмкостей сторон.
 *
 * Отказы — кодом: `input`, `fluid`, `network.nodes`, `network.branches`, `network.node`, `network.reference`,
 * `network.branch`, `network.convergence`, `branch.diameter`, `branch.length`, `branch.zeta`, `branch.pump`,
 * `thermal.ambient`, `thermal.node`, `thermal.flow`, `thermal.wall`, `thermal.reference`, `thermal.singular`,
 * `calculation`. Нормы и справочные числа — строки `rita_eng_fluid_property`, `rita_eng_flow_factor`,
 * `rita_eng_local_loss`, `rita_eng_roughness` (Rita/kb/99-eng-knowledge-vessels-fluids.sql,
 * Rita/kb/99-repair-fluid-network.sql).
 */
final class RitaFlowThermalSolver
{
    private const TOL = 1e-9;
    private const INF = 1.0e30;

    /** @var array<string,mixed>|null справочники картины мира */
    private ?array $data = null;
    private string $dataGen = '';

    public function __construct(private RitaMemory $mem) {}

    /**
     * @param array{network?:array,fluid?:mixed,ambient_K?:float,atmosphere_pa?:float,thermal?:array} $scene
     * @return array<string,mixed>
     */
    public function solve(array $scene): array
    {
        try {
            $network = $scene['network'] ?? null;
            if (!is_array($network)) return $this->fail('input');

            $fluid = $this->fluid($scene, $network);
            if (!$fluid['ok']) return $this->fail((string)$fluid['error']);

            $atmo = (float)($scene['atmosphere_pa'] ?? 0.0);
            if ($atmo <= 0.0) $atmo = $this->flowFactor('atmosphere_pa');
            if ($atmo <= 0.0) $atmo = 101325.0;

            $hyd = $this->hydraulics($network, $fluid, $atmo);
            if (!$hyd['ok']) return $this->fail((string)$hyd['error']);

            $thermal = $this->thermal($scene, $network, $hyd, $fluid);
            if (!$thermal['ok']) return $this->fail((string)$thermal['error']);

            $checks = array_merge($hyd['checks'], $thermal['checks']);
            $npshMargin = $hyd['npsh_margin_m'];

            return [
                'ok' => true,
                'error' => null,
                'pressures_pa' => $hyd['pressures_pa'],
                'flow_m3s' => $hyd['flow_m3s'],
                'temps_K' => $thermal['temps_K'],
                'npsh_margin_m' => $npshMargin,
                'iterations' => $hyd['iterations'],
                'residual' => $hyd['residual'],
                'atmosphere_pa' => $atmo,
                'fluid' => $fluid['name'],
                'nodes' => $hyd['nodes'],
                'branches' => $hyd['branches'],
                'pumps' => $hyd['pumps'],
                'npsh' => $hyd['npsh'],
                'thermal' => $thermal['block'],
                'checks' => $checks,
                'warnings' => array_merge($hyd['warnings'], $thermal['warnings']),
            ];
        } catch (\Throwable $e) {
            return $this->fail('calculation');
        }
    }

    // ─────────────────────────────── Жидкость ───────────────────────────────

    /**
     * @return array{ok:bool,error:?string,name:string,density:float,viscosity:float,vapor_pressure:float,cp:float,temperature_c:float}
     */
    private function fluid(array $scene, array $network): array
    {
        $spec = $scene['fluid'] ?? $network['fluid'] ?? null;
        if ($spec === null) return $this->fluidFail('fluid');

        if (is_array($spec)) {
            $tempC = (float)($spec['temperature_c'] ?? 0.0);
            $density = (float)($spec['density'] ?? $spec['density_kg_m3'] ?? 0.0);
            $viscosity = (float)($spec['viscosity'] ?? $spec['viscosity_pa_s'] ?? 0.0);
            $cp = (float)($spec['cp'] ?? $spec['specific_heat_j_kgk'] ?? 0.0);
            $vapor = (float)($spec['vapor_pressure'] ?? $spec['vapor_pressure_pa'] ?? 0.0);
            $name = (string)($spec['name'] ?? 'custom');
            if ($density <= 0.0 || $viscosity <= 0.0) return $this->fluidFail('fluid');
            if ($cp <= 0.0) $cp = $this->fluidValue($name, 'specific_heat', $tempC) ?? 0.0;
            if ($vapor <= 0.0) $vapor = max(0.0, $this->fluidValue($name, 'vapor_pressure', $tempC) ?? 0.0);
            return ['ok' => true, 'error' => null, 'name' => $name, 'density' => $density,
                'viscosity' => $viscosity, 'vapor_pressure' => $vapor, 'cp' => $cp, 'temperature_c' => $tempC];
        }

        $name = (string)$spec;
        if ($name === '') return $this->fluidFail('fluid');
        $ambient = (float)($scene['ambient_K'] ?? 0.0);
        $tempC = (float)($scene['fluid_temperature_c'] ?? ($ambient > 0.0 ? $ambient - 273.15 : 20.0));
        $density = $this->fluidValue($name, 'density', $tempC);
        $viscosity = $this->fluidValue($name, 'dynamic_viscosity', $tempC);
        if ($density === null || $viscosity === null) return $this->fluidFail('fluid');
        $cp = $this->fluidValue($name, 'specific_heat', $tempC) ?? 0.0;
        $vapor = $this->fluidValue($name, 'vapor_pressure', $tempC) ?? 0.0;
        return ['ok' => true, 'error' => null, 'name' => $name, 'density' => $density,
            'viscosity' => $viscosity, 'vapor_pressure' => $vapor, 'cp' => $cp, 'temperature_c' => $tempC];
    }

    /** @return array{ok:bool,error:?string} */
    private function fluidFail(string $error): array
    {
        return ['ok' => false, 'error' => $error, 'name' => '', 'density' => 0.0, 'viscosity' => 0.0,
            'vapor_pressure' => 0.0, 'cp' => 0.0, 'temperature_c' => 0.0];
    }

    // ─────────────────────────────── Гидравлика ───────────────────────────────

    /**
     * @param array<string,mixed> $network
     * @param array<string,mixed> $fluid
     * @return array<string,mixed>
     */
    private function hydraulics(array $network, array $fluid, float $atmo): array
    {
        $nodesRaw = $network['nodes'] ?? null;
        if (!is_array($nodesRaw) || $nodesRaw === []) return $this->hydFail('network.nodes');

        $nodes = [];
        foreach ($nodesRaw as $r) {
            if (!is_array($r)) return $this->hydFail('network.nodes');
            $id = (string)($r['id'] ?? '');
            if ($id === '' || isset($nodes[$id])) return $this->hydFail('network.nodes');
            $fixedTemp = null;
            if (array_key_exists('fixed_temp_K', $r) && $r['fixed_temp_K'] !== null) $fixedTemp = (float)$r['fixed_temp_K'];
            elseif (array_key_exists('temperature_K', $r) && $r['temperature_K'] !== null) $fixedTemp = (float)$r['temperature_K'];
            $nodes[$id] = [
                'id' => $id,
                'head' => (float)($r['head'] ?? 0.0),
                'fixed' => (bool)($r['fixed'] ?? false),
                'demand' => (float)($r['demand'] ?? 0.0),
                'power' => (float)($r['power_w'] ?? 0.0),
                'limit' => array_key_exists('limit_K', $r) ? (float)$r['limit_K'] : null,
                'fixed_temp' => $fixedTemp,
            ];
        }

        $branchesRaw = $network['branches'] ?? null;
        if (!is_array($branchesRaw) || $branchesRaw === []) return $this->hydFail('network.branches');

        $branches = [];
        $used = [];
        foreach ($branchesRaw as $k => $r) {
            if (!is_array($r)) return $this->hydFail('network.branches');
            $from = (string)($r['from'] ?? '');
            $to = (string)($r['to'] ?? '');
            if ($from === '' || $to === '' || $from === $to || !isset($nodes[$from]) || !isset($nodes[$to]))
                return $this->hydFail('network.node');
            $id = (string)($r['id'] ?? ('b' . $k));
            if (isset($used[$id])) $id .= '_' . $k;
            $used[$id] = true;

            $diameter = (float)($r['diameter_m'] ?? 0.0);
            if ($diameter <= 0.0) return $this->hydFail('branch.diameter');
            $length = (float)($r['length_m'] ?? 0.0);
            if ($length < 0.0) return $this->hydFail('branch.length');

            $zeta = (float)($r['zeta'] ?? 0.0);
            if ($zeta < 0.0) return $this->hydFail('branch.zeta');
            $losses = $r['losses'] ?? null;
            if (is_array($losses)) {
                foreach ($losses as $l) {
                    if (!is_array($l)) continue;
                    $z = $this->localZeta((string)($l['component'] ?? ''), (string)($l['state'] ?? ''), $diameter * 1000.0);
                    if ($z <= 0.0) return $this->hydFail('branch.zeta');
                    $zeta += $z * (float)($l['count'] ?? 1.0);
                }
            } elseif (isset($r['component'])) {
                $z = $this->localZeta((string)$r['component'], (string)($r['state'] ?? ''), $diameter * 1000.0);
                if ($z <= 0.0) return $this->hydFail('branch.zeta');
                $zeta += $z;
            }

            $roughness = (float)($r['roughness_m'] ?? -1.0);
            if ($roughness < 0.0 && isset($r['material'])) {
                $roughness = $this->roughness((string)$r['material']);
                if ($roughness < 0.0) return $this->hydFail('branch.zeta');
            }
            if ($roughness < 0.0 || $roughness > $diameter) $roughness = 0.0;

            $kind = (string)($r['kind'] ?? 'pipe');
            if ($kind !== 'pipe' && $kind !== 'pump') return $this->hydFail('network.branch');
            $pump = null;
            if ($kind === 'pump' || is_array($r['pump'] ?? null)) {
                $p = is_array($r['pump'] ?? null) ? $r['pump'] : [];
                $head0 = (float)($p['head0_m'] ?? 0.0);
                $a = (float)($p['a'] ?? 0.0);
                if ($head0 <= 0.0 || $a < 0.0) return $this->hydFail('branch.pump');
                $pump = [
                    'head0' => $head0,
                    'a' => $a,
                    'efficiency' => (float)($p['efficiency'] ?? 0.0),
                    'npsh_r' => array_key_exists('npsh_r_m', $p) ? (float)$p['npsh_r_m'] : null,
                    'margin_min' => array_key_exists('npsh_margin_min_m', $p) ? (float)$p['npsh_margin_min_m'] : null,
                    'suction_node' => (string)($p['suction_node'] ?? $from),
                ];
                $kind = 'pump';
            }

            $branches[] = [
                'id' => $id,
                'from' => $from,
                'to' => $to,
                'kind' => $kind,
                'length' => $length,
                'diameter' => $diameter,
                'area' => M_PI * $diameter * $diameter / 4.0,
                'roughness' => $roughness,
                'zeta' => $zeta,
                'R0' => max(0.0, (float)($r['R'] ?? 0.0)),
                'pump' => $pump,
            ];
        }

        $free = [];
        foreach ($nodes as $id => $n) if (!$n['fixed']) $free[] = (string)$id;
        if (count($free) === count($nodes)) return $this->hydFail('network.reference');

        $g = $this->gravity();
        $nF = count($free);
        $nB = count($branches);
        $freeIndex = [];
        foreach ($free as $i => $id) $freeIndex[$id] = $i;

        $heads = [];
        foreach ($nodes as $id => $n) $heads[$id] = $n['head'];
        $fixedAvg = 0.0; $fixedCount = 0;
        foreach ($nodes as $n) if ($n['fixed']) { $fixedAvg += $n['head']; $fixedCount++; }
        if ($fixedCount > 0) $fixedAvg /= $fixedCount;
        foreach ($free as $id) $heads[$id] = $fixedAvg;

        $flows = [];
        foreach ($branches as $b) $flows[$b['id']] = 1.0e-3;

        $maxIter = (int)($network['max_iterations'] ?? 80);
        if ($maxIter < 1) $maxIter = 80;

        $iterations = 0;
        $residual = INF;
        $converged = false;

        if ($nF === 0) {
            foreach ($branches as $bi => $b) {
                $dH = $heads[$b['from']] - $heads[$b['to']];
                $R = $this->branchResistance($b, $flows[$b['id']], $fluid);
                $flows[$b['id']] = $this->flowFromHead($b, $dH, $R);
            }
            $converged = true;
            $iterations = 1;
            $residual = 0.0;
        } else {
            for ($iter = 0; $iter < $maxIter; $iter++) {
                $R = [];
                foreach ($branches as $b) $R[$b['id']] = $this->branchResistance($b, $flows[$b['id']], $fluid);

                [$F, $J] = $this->residualAndJacobian($nodes, $free, $freeIndex, $branches, $heads, $flows, $R);
                $maxHead = 0.0; $maxFlow = 0.0;
                for ($i = 0; $i < $nF; $i++) $maxFlow = max($maxFlow, abs($F[$i]));
                for ($i = 0; $i < $nB; $i++) $maxHead = max($maxHead, abs($F[$nF + $i]));
                $residual = max($maxHead, $maxFlow);
                if ($maxHead < 1.0e-7 && $maxFlow < 1.0e-10) { $converged = true; $iterations = $iter + 1; break; }

                $rhs = [];
                foreach ($F as $v) $rhs[] = -$v;
                $dx = RitaDenseMatrix::qrSolve($J, $rhs);
                if ($dx === null) return $this->hydFail('network.convergence');

                $step = 1.0;
                $baseNorm = $this->residualNorm($F);
                $newHeads = $heads; $newFlows = $flows;
                for ($ls = 0; $ls < 10; $ls++) {
                    $newHeads = $heads; $newFlows = $flows;
                    for ($i = 0; $i < $nF; $i++) $newHeads[$free[$i]] += $step * $dx[$i];
                    foreach ($branches as $bi => $b) $newFlows[$b['id']] += $step * $dx[$nF + $bi];
                    [$F2] = $this->residualAndJacobian($nodes, $free, $freeIndex, $branches, $newHeads, $newFlows, $R, false);
                    if ($this->residualNorm($F2) <= $baseNorm) break;
                    $step *= 0.5;
                }
                $heads = $newHeads; $flows = $newFlows;
                $iterations = $iter + 1;
            }
        }

        if (!$converged) return $this->hydFail('network.convergence');

        $pressure = [];
        $nodeList = [];
        $nodeFlow = [];
        foreach ($nodes as $id => $n) $nodeFlow[$id] = 0.0;
        foreach ($branches as $b) {
            $nodeFlow[$b['from']] += abs($flows[$b['id']]) / 2.0;
            $nodeFlow[$b['to']] += abs($flows[$b['id']]) / 2.0;
        }
        foreach ($nodes as $id => $n) {
            $p = $fluid['density'] * $g * $heads[$id];
            $pressure[$id] = $p;
            $nodeList[] = [
                'id' => $id,
                'head_m' => $heads[$id],
                'pressure_pa' => $p,
                'pressure_abs_pa' => $p + $atmo,
                'demand_m3s' => $n['demand'],
                'fixed' => $n['fixed'],
            ];
        }

        $branchList = [];
        $maxVelocity = 0.0;
        foreach ($branches as $b) {
            $q = $flows[$b['id']];
            $v = abs($q) / $b['area'];
            $re = $this->reynolds($fluid, $v, $b['diameter']);
            $lambda = $this->frictionFactor($re, $b['roughness'] / $b['diameter']);
            $R = $this->branchResistance($b, $q, $fluid);
            $loss = $R * $q * abs($q);
            $pumpHead = $b['pump'] !== null ? max(0.0, $b['pump']['head0'] - $b['pump']['a'] * $q * $q) : null;
            $maxVelocity = max($maxVelocity, $v);
            $branchList[] = [
                'id' => $b['id'],
                'from' => $b['from'],
                'to' => $b['to'],
                'kind' => $b['kind'],
                'flow_m3s' => $q,
                'velocity_mps' => $v,
                'reynolds' => $re,
                'friction_factor' => $lambda,
                'head_loss_m' => $loss,
                'pressure_drop_pa' => $loss * $fluid['density'] * $g,
                'pump_head_m' => $pumpHead,
            ];
        }

        $pumps = [];
        $npshMargin = null;
        $npshGoverning = null;
        $checks = [];
        $warnings = [];
        foreach ($branches as $b) {
            if ($b['pump'] === null) continue;
            $p = $b['pump'];
            $q = $flows[$b['id']];
            $suction = isset($nodes[$p['suction_node']]) ? $p['suction_node'] : $b['from'];
            $v = abs($q) / $b['area'];
            $npshA = $heads[$suction]
                + ($atmo - $fluid['vapor_pressure']) / max(self::TOL, $fluid['density'] * $g)
                + $v * $v / (2.0 * $g);
            $npshR = $p['npsh_r'];
            $margin = $npshR === null ? null : $npshA - $npshR;
            $required = $p['margin_min'] ?? $this->flowFactor('npsh_margin_min');
            if ($required <= 0.0) $required = 0.0;
            $passed = $margin === null ? null : $margin >= $required;
            $head = max(0.0, $p['head0'] - $p['a'] * $q * $q);
            $hydraulicPower = $fluid['density'] * $g * max(0.0, $q) * $head;
            $shaft = $p['efficiency'] > 0.0 ? $hydraulicPower / $p['efficiency'] : null;
            $pumps[] = [
                'id' => $b['id'],
                'flow_m3s' => $q,
                'head_m' => $head,
                'efficiency' => $p['efficiency'] > 0.0 ? $p['efficiency'] : null,
                'hydraulic_power_w' => $hydraulicPower,
                'shaft_power_w' => $shaft,
                'suction_node' => $suction,
                'npsh_a_m' => $npshA,
                'npsh_r_m' => $npshR,
                'margin_m' => $margin,
                'required_margin_m' => $required,
                'passed' => $passed,
            ];
            if ($margin !== null && ($npshMargin === null || $margin < $npshMargin)) {
                $npshMargin = $margin;
                $npshGoverning = $b['id'];
            }
            if ($margin !== null) {
                $checks[] = $this->checkItem('npsh_' . $b['id'], 'npsh', 'pump:' . $b['id'], $margin, $required,
                    $margin > self::TOL ? $margin / $required : null, $required, $margin >= $required, 'gost6134-2019',
                    'NPSH_a - NPSH_r \\ge [\\Delta NPSH]',
                    ['governing_vars' => ['H_suction', 'v_suction', 'p_vapor', 'NPSH_r']]);
            } else {
                $warnings[] = 'npsh.required_missing';
            }
        }

        if (isset($network['velocity_limit_mps'])) {
            $limit = (float)$network['velocity_limit_mps'];
            if ($limit > 0.0) {
                $checks[] = $this->checkItem('velocity_max', 'velocity', 'network', $maxVelocity, $limit,
                    $maxVelocity > self::TOL ? $limit / $maxVelocity : null, 1.0, $maxVelocity <= $limit,
                    'sp30.13330.2020', 'v_{max} \\le [v]', ['governing_vars' => ['Q', 'A']]);
            }
        }

        $npsh = null;
        if ($npshMargin !== null) {
            $required = 0.0;
            foreach ($pumps as $p) if ($p['id'] === $npshGoverning) $required = (float)$p['required_margin_m'];
            $npsh = ['pump' => $npshGoverning, 'margin_m' => $npshMargin, 'required_margin_m' => $required,
                'passed' => $npshMargin >= $required];
        }

        return [
            'ok' => true,
            'error' => null,
            'nodes_raw' => $nodes,
            'pressure_map' => $pressure,
            'node_flow' => $nodeFlow,
            'pressures_pa' => $pressure,
            'flow_m3s' => $flows,
            'nodes' => $nodeList,
            'branches' => $branchList,
            'pumps' => $pumps,
            'npsh' => $npsh,
            'npsh_margin_m' => $npshMargin,
            'checks' => $checks,
            'warnings' => $warnings,
            'iterations' => $iterations,
            'residual' => $residual,
            'max_velocity' => $maxVelocity,
        ];
    }

    /** @return array{ok:bool,error:?string} */
    private function hydFail(string $error): array
    {
        return ['ok' => false, 'error' => $error, 'pressures_pa' => [], 'flow_m3s' => [], 'nodes' => [],
            'branches' => [], 'pumps' => [], 'npsh' => null, 'npsh_margin_m' => null, 'checks' => [],
            'warnings' => [], 'iterations' => 0, 'residual' => 0.0, 'max_velocity' => 0.0,
            'nodes_raw' => [], 'node_flow' => [], 'pressure_map' => []];
    }

    /**
     * Остаток и матрица Якоби системы «неразрывность свободных узлов + характеристика ветвей».
     * Порядок неизвестных: напоры свободных узлов, затем расходы ветвей.
     * @param array<string,array> $nodes
     * @param list<string> $free
     * @param array<string,int> $freeIndex
     * @param list<array> $branches
     * @param array<string,float> $heads
     * @param array<string,float> $flows
     * @param array<string,float> $R
     * @return array{0:list<float>,1:RitaDenseMatrix}
     */
    private function residualAndJacobian(array $nodes, array $free, array $freeIndex, array $branches,
        array $heads, array $flows, array $R, bool $withJacobian = true): array
    {
        $nF = count($free);
        $nB = count($branches);
        $F = array_fill(0, $nF + $nB, 0.0);
        $J = $withJacobian ? RitaDenseMatrix::zeros($nF + $nB) : null;

        for ($i = 0; $i < $nF; $i++) {
            $id = $free[$i];
            $F[$i] = $nodes[$id]['demand'];
        }
        foreach ($branches as $bi => $b) {
            $q = $flows[$b['id']];
            if (isset($freeIndex[$b['from']])) {
                $r = $freeIndex[$b['from']];
                $F[$r] += $q;
                if ($J !== null) $J->add($r, $nF + $bi, 1.0);
            }
            if (isset($freeIndex[$b['to']])) {
                $r = $freeIndex[$b['to']];
                $F[$r] -= $q;
                if ($J !== null) $J->add($r, $nF + $bi, -1.0);
            }

            $pumpHead = $b['pump'] !== null ? $b['pump']['head0'] - $b['pump']['a'] * $q * $q : 0.0;
            $loss = $R[$b['id']] * $q * abs($q);
            $F[$nF + $bi] = $heads[$b['from']] - $heads[$b['to']] + $pumpHead - $loss;
            if ($J !== null) {
                if (isset($freeIndex[$b['from']])) $J->add($nF + $bi, $freeIndex[$b['from']], 1.0);
                if (isset($freeIndex[$b['to']])) $J->add($nF + $bi, $freeIndex[$b['to']], -1.0);
                $dq = -2.0 * $R[$b['id']] * abs($q);
                if ($b['pump'] !== null) $dq -= 2.0 * $b['pump']['a'] * $q;
                $J->add($nF + $bi, $nF + $bi, $dq);
            }
        }
        return [$F, $J ?? RitaDenseMatrix::zeros(0)];
    }

    /** @param list<float> $f */
    private function residualNorm(array $f): float
    {
        $s = 0.0;
        foreach ($f as $v) $s += $v * $v;
        return sqrt($s);
    }

    /** @param array<string,mixed> $b */
    private function branchResistance(array $b, float $q, array $fluid): float
    {
        if ($b['R0'] > 0.0) return $b['R0'];
        $v = abs($q) / $b['area'];
        $re = $this->reynolds($fluid, $v, $b['diameter']);
        $lambda = $this->frictionFactor($re, $b['roughness'] / $b['diameter']);
        $g = $this->gravity();
        return ($lambda * $b['length'] / $b['diameter'] + $b['zeta']) / (2.0 * $g * $b['area'] * $b['area']);
    }

    /** @param array<string,mixed> $fluid */
    private function reynolds(array $fluid, float $v, float $diameter): float
    {
        return $fluid['density'] * $v * $diameter / max(self::TOL, $fluid['viscosity']);
    }

    private function frictionFactor(float $re, float $relative): float
    {
        if ($re <= 1.0e-9) return 0.0;
        if ($re < 2300.0) return 64.0 / $re;
        $arg = $relative / 3.7 + 5.74 / pow($re, 0.9);
        if ($arg <= 0.0) return 0.0;
        $den = log10($arg);
        if (abs($den) < self::TOL) return 0.0;
        return 0.25 / ($den * $den);
    }

    /** @param array<string,mixed> $b */
    private function flowFromHead(array $b, float $dH, float $R): float
    {
        if ($b['pump'] === null) {
            if ($R <= self::TOL) return 0.0;
            return ($dH >= 0.0 ? 1.0 : -1.0) * sqrt(abs($dH) / $R);
        }
        $p = $b['pump'];
        $q = $dH >= 0.0 ? 0.01 : -0.01;
        for ($i = 0; $i < 80; $i++) {
            $f = $p['head0'] - $p['a'] * $q * $q - $R * $q * abs($q) - $dH;
            $df = -2.0 * $p['a'] * $q - 2.0 * $R * abs($q);
            if (abs($df) < self::TOL) break;
            $step = $f / $df;
            $q -= $step;
            if (abs($step) < 1.0e-12) break;
        }
        return $q;
    }

    // ─────────────────────────────── Теплообмен ───────────────────────────────

    /**
     * @param array<string,mixed> $scene
     * @param array<string,mixed> $network
     * @param array<string,mixed> $hyd
     * @param array<string,mixed> $fluid
     * @return array<string,mixed>
     */
    private function thermal(array $scene, array $network, array $hyd, array $fluid): array
    {
        $t = $scene['thermal'] ?? null;
        if (!is_array($t)) return ['ok' => true, 'error' => null, 'block' => null, 'temps_K' => [], 'checks' => [], 'warnings' => []];

        $ambient = (float)($scene['ambient_K'] ?? $t['ambient_K'] ?? 0.0);
        if ($ambient <= 0.0) return $this->thermalFail('thermal.ambient');

        $nodes = $hyd['nodes_raw'];
        $ambientId = '__ambient__';

        $fixed = [$ambientId => $ambient];
        $power = [];
        $limits = [];
        $active = [];
        foreach ($nodes as $id => $n) {
            if ($n['fixed_temp'] !== null) {
                if ($n['fixed_temp'] <= 0.0) return $this->thermalFail('thermal.node');
                $fixed[(string)$id] = (float)$n['fixed_temp'];
                $active[(string)$id] = true;
            }
            if (abs($n['power']) > self::TOL) {
                $power[(string)$id] = ($power[(string)$id] ?? 0.0) + $n['power'];
                $active[(string)$id] = true;
            }
            if ($n['limit'] !== null) $limits[(string)$id] = (float)$n['limit'];
        }

        $sources = $t['sources'] ?? null;
        if (is_array($sources)) {
            foreach ($sources as $s) {
                if (!is_array($s)) continue;
                $id = (string)($s['node'] ?? '');
                if (!isset($nodes[$id])) return $this->thermalFail('thermal.node');
                $power[$id] = ($power[$id] ?? 0.0) + (float)($s['power_w'] ?? 0.0);
                $active[$id] = true;
            }
        }

        $limitsIn = $t['limits'] ?? null;
        if (is_array($limitsIn)) {
            foreach ($limitsIn as $id => $v) {
                if (!isset($nodes[$id])) return $this->thermalFail('thermal.node');
                $limits[(string)$id] = (float)$v;
            }
        }

        $links = [];
        $exchangers = [];
        $exchangersIn = $t['exchangers'] ?? null;
        if (is_array($exchangersIn)) {
            foreach ($exchangersIn as $k => $e) {
                if (!is_array($e)) return $this->thermalFail('thermal.node');
                $hot = (string)($e['hot_node'] ?? '');
                if (!isset($nodes[$hot])) return $this->thermalFail('thermal.node');
                $cold = (string)($e['cold_node'] ?? '');
                if ($cold === '') $cold = $ambientId;
                if ($cold === 'ambient') $cold = $ambientId;
                if (!isset($nodes[$cold]) && $cold !== $ambientId) return $this->thermalFail('thermal.node');

                $ua = $this->ua($e);
                if ($ua <= 0.0) return $this->thermalFail('thermal.wall');

                $ch = (float)($e['capacity_hot_w_k'] ?? 0.0);
                if ($ch <= 0.0) {
                    $qh = (float)($e['flow_hot_m3s'] ?? ($hyd['node_flow'][$hot] ?? 0.0));
                    if ($qh <= 0.0) return $this->thermalFail('thermal.flow');
                    $ch = $fluid['density'] * $fluid['cp'] * $qh;
                }
                if ($ch <= 0.0) return $this->thermalFail('thermal.flow');

                $cc = (float)($e['capacity_cold_w_k'] ?? 0.0);
                if ($cc <= 0.0 && $cold !== $ambientId) {
                    $qc = (float)($e['flow_cold_m3s'] ?? ($hyd['node_flow'][$cold] ?? 0.0));
                    if ($qc > 0.0) $cc = $fluid['density'] * $fluid['cp'] * $qc;
                }

                $effect = $this->effectiveness($ua, $ch, $cc);
                $g = $effect['effectiveness'] * $effect['cmin'];
                if ($g <= 0.0) return $this->thermalFail('thermal.wall');

                $links[] = ['a' => $hot, 'b' => $cold, 'G' => $g, 'kind' => 'exchanger'];
                $exchangers[] = [
                    'id' => (string)($e['id'] ?? ('hx' . $k)),
                    'hot_node' => $hot,
                    'cold_node' => $cold,
                    'UA_w_k' => $ua,
                    'hot_capacity_w_k' => $ch,
                    'cold_capacity_w_k' => $cc > 0.0 ? $cc : null,
                    'cmin_w_k' => $effect['cmin'],
                    'effectiveness' => $effect['effectiveness'],
                    'ntu' => $effect['ntu'],
                    'conductance_w_k' => $g,
                ];
                $active[$hot] = true;
                if ($cold !== $ambientId) $active[$cold] = true;
            }
        }

        $wallsIn = $t['walls'] ?? null;
        $walls = [];
        if (is_array($wallsIn)) {
            foreach ($wallsIn as $k => $w) {
                if (!is_array($w)) return $this->thermalFail('thermal.node');
                $node = (string)($w['node'] ?? '');
                if (!isset($nodes[$node])) return $this->thermalFail('thermal.node');
                $target = (string)($w['ambient_node'] ?? '');
                if ($target === '') $target = $ambientId;
                if ($target === 'ambient') $target = $ambientId;
                if (!isset($nodes[$target]) && $target !== $ambientId) return $this->thermalFail('thermal.node');
                $ua = $this->ua($w);
                if ($ua <= 0.0) return $this->thermalFail('thermal.wall');
                $links[] = ['a' => $node, 'b' => $target, 'G' => $ua, 'kind' => 'wall'];
                $walls[] = ['id' => (string)($w['id'] ?? ('wall' . $k)), 'node' => $node,
                    'ambient_node' => $target, 'UA_w_k' => $ua];
                $active[$node] = true;
                if ($target !== $ambientId) $active[$target] = true;
            }
        }

        $generic = $t['links'] ?? null;
        if (is_array($generic)) {
            foreach ($generic as $k => $l) {
                if (!is_array($l)) continue;
                $a = (string)($l['a'] ?? $l['from'] ?? '');
                $b = (string)($l['b'] ?? $l['to'] ?? '');
                if (!isset($nodes[$a])) return $this->thermalFail('thermal.node');
                if ($b === 'ambient') $b = $ambientId;
                if (!isset($nodes[$b]) && $b !== $ambientId) return $this->thermalFail('thermal.node');
                $g = (float)($l['conductance_w_k'] ?? 0.0);
                if ($g <= 0.0) return $this->thermalFail('thermal.wall');
                $links[] = ['a' => $a, 'b' => $b, 'G' => $g, 'kind' => 'link'];
                $active[$a] = true;
                if ($b !== $ambientId) $active[$b] = true;
            }
        }

        $free = [];
        foreach ($active as $id => $_) if (!isset($fixed[$id])) $free[] = (string)$id;
        $freeIndex = [];
        foreach ($free as $i => $id) $freeIndex[$id] = $i;
        $n = count($free);

        if (count($fixed) === 0) return $this->thermalFail('thermal.reference');

        $temps = $fixed;
        if ($n > 0) {
            $A = RitaDenseMatrix::zeros($n);
            $rhs = array_fill(0, $n, 0.0);
            foreach ($free as $i => $id) $rhs[$i] = $power[$id] ?? 0.0;

            foreach ($links as $l) {
                $a = $l['a']; $b = $l['b']; $g = $l['G'];
                if (isset($freeIndex[$a])) {
                    $ia = $freeIndex[$a];
                    $A->add($ia, $ia, $g);
                    if (isset($freeIndex[$b])) $A->add($ia, $freeIndex[$b], -$g);
                    else $rhs[$ia] += $g * (float)$fixed[$b];
                }
                if (isset($freeIndex[$b])) {
                    $ib = $freeIndex[$b];
                    $A->add($ib, $ib, $g);
                    if (isset($freeIndex[$a])) $A->add($ib, $freeIndex[$a], -$g);
                    else $rhs[$ib] += $g * (float)$fixed[$a];
                }
            }

            $res = RitaDenseMatrix::solveSymmetric($A, $rhs);
            if (!$res['ok']) return $this->thermalFail('thermal.singular');
            foreach ($free as $i => $id) $temps[$id] = $res['x'][$i];
        }

        $tempMap = [];
        foreach ($nodes as $id => $_) if (isset($temps[$id])) $tempMap[$id] = $temps[$id];
        if (isset($temps[$ambientId])) $tempMap['ambient'] = $temps[$ambientId];

        $exchangerOut = [];
        $removed = 0.0;
        foreach ($exchangers as $e) {
            $th = $temps[$e['hot_node']] ?? null;
            $tc = $temps[$e['cold_node']] ?? null;
            $q = ($th !== null && $tc !== null) ? $e['conductance_w_k'] * ($th - $tc) : null;
            $dtln = $q !== null ? $this->logMeanDelta($q, $e, $temps, $fluid) : null;
            $exchangerOut[] = $e + ['heat_w' => $q, 'dt_ln_K' => $dtln];
            if ($q !== null) $removed += $q;
        }

        $wallOut = [];
        foreach ($walls as $w) {
            $tn = $temps[$w['node']] ?? null;
            $ta = $temps[$w['ambient_node']] ?? null;
            $q = ($tn !== null && $ta !== null) ? $w['UA_w_k'] * ($tn - $ta) : null;
            $wallOut[] = $w + ['heat_w' => $q];
            if ($q !== null) $removed += $q;
        }

        $totalSource = 0.0;
        foreach ($power as $p) $totalSource += $p;

        $balance = 0.0;
        foreach ($free as $id) {
            $net = $power[$id] ?? 0.0;
            foreach ($links as $l) {
                if ($l['a'] === $id) $net -= $l['G'] * (($temps[$id] ?? 0.0) - ($temps[$l['b']] ?? 0.0));
                if ($l['b'] === $id) $net -= $l['G'] * (($temps[$id] ?? 0.0) - ($temps[$l['a']] ?? 0.0));
            }
            $balance += $net;
        }

        $checks = [];
        foreach ($limits as $id => $limit) {
            if (!isset($temps[$id]) || $limit <= 0.0) continue;
            $have = $temps[$id];
            $checks[] = $this->checkItem('temperature_' . $id, 'temperature', 'node:' . $id, $have, $limit,
                $have > $limit + self::TOL ? null : $limit / max(self::TOL, $have), 1.0, $have <= $limit,
                'gost31801-2012', 'T \\le [T]', ['governing_vars' => ['P_source', 'k', 'F', 'T_ambient']]);
        }

        $warnings = [];
        if ($totalSource > self::TOL && abs($balance) > max(1.0, 1.0e-6 * $totalSource))
            $warnings[] = 'thermal.balance';
        if (count($exchangers) > 0 && $fluid['cp'] <= 0.0) $warnings[] = 'fluid.cp_missing';

        return [
            'ok' => true,
            'error' => null,
            'temps_K' => $tempMap,
            'checks' => $checks,
            'warnings' => $warnings,
            'block' => [
                'ambient_K' => $ambient,
                'nodes' => array_map(fn(string $id): array => ['id' => $id,
                    'temperature_K' => $temps[$id] ?? null,
                    'power_w' => $power[$id] ?? 0.0,
                    'fixed' => isset($fixed[$id])], array_keys($active)),
                'exchangers' => $exchangerOut,
                'walls' => $wallOut,
                'total_source_w' => $totalSource,
                'total_removed_w' => $removed,
                'balance_error_w' => $balance,
                'link_count' => count($links),
            ],
        ];
    }

    /** @return array{ok:bool,error:?string,block:?array,temps_K:array,checks:array,warnings:array} */
    private function thermalFail(string $error): array
    {
        return ['ok' => false, 'error' => $error, 'block' => null, 'temps_K' => [], 'checks' => [], 'warnings' => []];
    }

    /** Площадь теплопередачи блока: явная проводимость или k·(F + η·F_рёбер). @param array<string,mixed> $b */
    private function ua(array $b): float
    {
        $explicit = (float)($b['conductance_w_k'] ?? 0.0);
        if ($explicit > 0.0) return $explicit;
        $k = (float)($b['k_w_m2k'] ?? 0.0);
        $area = (float)($b['area_m2'] ?? 0.0);
        if ($k <= 0.0 || $area <= 0.0) return 0.0;
        $finArea = (float)($b['fin_area_m2'] ?? 0.0);
        $finEff = (float)($b['fin_efficiency'] ?? 1.0);
        if ($finEff < 0.0) $finEff = 0.0;
        if ($finEff > 1.0) $finEff = 1.0;
        return $k * ($area + $finEff * max(0.0, $finArea));
    }

    /**
     * Эффективность противоточного теплообменника.
     * @return array{effectiveness:float,cmin:float,cratio:float,ntu:float}
     */
    private function effectiveness(float $ua, float $ch, float $cc): array
    {
        $cmin = $ch;
        $cmax = $cc;
        if ($cc > 0.0 && $cc < $ch) { $cmin = $cc; $cmax = $ch; }
        if ($cmin <= 0.0) return ['effectiveness' => 0.0, 'cmin' => 0.0, 'cratio' => 0.0, 'ntu' => 0.0];
        $ntu = $ua / $cmin;
        if ($cc <= 0.0) {
            $eff = 1.0 - exp(-$ntu);
            return ['effectiveness' => max(0.0, min(1.0, $eff)), 'cmin' => $cmin, 'cratio' => 0.0, 'ntu' => $ntu];
        }
        $cr = min(1.0, $cmin / $cmax);
        if ($cr >= 1.0 - self::TOL) {
            $eff = $ntu / (1.0 + $ntu);
        } else {
            $e = exp(-$ntu * (1.0 - $cr));
            $den = 1.0 - $cr * $e;
            $eff = abs($den) < self::TOL ? 1.0 : (1.0 - $e) / $den;
        }
        return ['effectiveness' => max(0.0, min(1.0, $eff)), 'cmin' => $cmin, 'cratio' => $cr, 'ntu' => $ntu];
    }

    /**
     * ΔT_ln по Q, UA и теплоёмкостям: из Q = G·ΔT_ср и G = ε·C_min восстанавливается средний температурный напор.
     * @param array<string,mixed> $e
     * @param array<string,float> $temps
     * @param array<string,mixed> $fluid
     */
    private function logMeanDelta(float $q, array $e, array $temps, array $fluid): float
    {
        $th = $temps[$e['hot_node']] ?? 0.0;
        $tc = $temps[$e['cold_node']] ?? 0.0;
        $d1 = $th - $tc;
        $ch = $e['hot_capacity_w_k'];
        $cc = $e['cold_capacity_w_k'];
        if ($cc !== null && $cc > 0.0) {
            $d2 = $d1 - $q * (1.0 / $ch + 1.0 / $cc);
            if (abs($d1) > self::TOL && abs($d2) > self::TOL) {
                $ratio = $d1 / $d2;
                if (abs($ratio - 1.0) < 1.0e-6) return ($d1 + $d2) / 2.0;
                if ($ratio > 0.0) return ($d1 - $d2) / log($ratio);
            }
            return $d1;
        }
        if (abs($d1) > self::TOL) return $d1;
        return $e['UA_w_k'] > 0.0 ? $q / $e['UA_w_k'] : 0.0;
    }

    // ─────────────────────────────── Проверки и отказы ───────────────────────────────

    /** Единая запись проверки предельного состояния (ai-engineer/15, раздел 1). */
    private function checkItem(string $id, string $kind, string $target, float $have, float $limit,
        ?float $safety, float $required, bool $passed, string $standard, string $formula, array $extra = []): array
    {
        return array_merge([
            'id' => $id,
            'kind' => $kind,
            'target_ref' => $target,
            'have' => $have,
            'limit' => $limit,
            'safety_factor' => $safety,
            'required_safety' => $required,
            'passed' => $passed,
            'governing_vars' => [],
            'standard' => $standard,
            'formula_tex' => $formula,
        ], $extra);
    }

    /** @return array<string,mixed> */
    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'error' => $error,
            'pressures_pa' => [],
            'flow_m3s' => [],
            'temps_K' => [],
            'npsh_margin_m' => null,
            'iterations' => 0,
            'residual' => 0.0,
            'atmosphere_pa' => 0.0,
            'fluid' => '',
            'nodes' => [],
            'branches' => [],
            'pumps' => [],
            'npsh' => null,
            'thermal' => null,
            'checks' => [],
            'warnings' => [],
        ];
    }

    private function gravity(): float
    {
        $g = $this->flowFactor('gravity');
        return $g > 0.0 ? $g : 9.80665;
    }

    // ─────────────────────────────── Картина мира ───────────────────────────────

    /** @return array<string,mixed> */
    private function data(): array
    {
        $tables = ['rita_eng_fluid_property', 'rita_eng_fluid_curve', 'rita_eng_flow_factor',
            'rita_eng_local_loss', 'rita_eng_roughness'];
        $gen = '';
        foreach ($tables as $t) $gen .= $this->mem->tableGen($t) . '|';
        if ($this->data !== null && $this->dataGen === $gen) return $this->data;

        $factor = [];
        foreach ($this->mem->rows('SELECT factor_kind, value FROM rita_eng_flow_factor WHERE verified = 1') as $r)
            $factor[(string)$r['factor_kind']] = (float)$r['value'];

        $fluid = [];
        foreach (['rita_eng_fluid_property', 'rita_eng_fluid_curve'] as $table) {
            foreach ($this->mem->rows('SELECT fluid, property, temperature_c, value, unit FROM ' . $table . ' WHERE verified = 1') as $r) {
                $name = (string)$r['fluid'];
                $prop = (string)$r['property'];
                $unit = (string)$r['unit'];
                $fluid[$name][$prop][] = ['t' => (float)$r['temperature_c'],
                    'v' => $this->convertUnit((float)$r['value'], $unit), 'unit' => $unit];
            }
        }
        foreach ($fluid as $name => $props) foreach ($props as $prop => $pts)
            usort($fluid[$name][$prop], static fn(array $a, array $b): int => $a['t'] <=> $b['t']);

        $localLoss = [];
        foreach ($this->mem->rows('SELECT component, state, zeta FROM rita_eng_local_loss WHERE verified = 1') as $r)
            $localLoss[(string)$r['component'] . '/' . (string)$r['state']] = (float)$r['zeta'];

        $roughness = [];
        foreach ($this->mem->rows('SELECT material, roughness_mm FROM rita_eng_roughness WHERE verified = 1') as $r)
            $roughness[(string)$r['material']] = (float)$r['roughness_mm'] / 1000.0;

        $this->data = ['factor' => $factor, 'fluid' => $fluid, 'local_loss' => $localLoss, 'roughness' => $roughness];
        $this->dataGen = $gen;
        return $this->data;
    }

    private function flowFactor(string $kind): float
    {
        return $this->data()['factor'][$kind] ?? 0.0;
    }

    private function localZeta(string $component, string $state, float $diameterMm): float
    {
        if ($component === '') return 0.0;
        if ($state === '') {
            foreach ($this->data()['local_loss'] as $key => $z) {
                [$c, $s] = explode('/', $key, 2);
                if ($c === $component) return $z;
            }
            return 0.0;
        }
        return $this->data()['local_loss'][$component . '/' . $state] ?? 0.0;
    }

    private function roughness(string $material): float
    {
        return $this->data()['roughness'][$material] ?? -1.0;
    }

    /** Значение свойства жидкости в точке T (линейная интерполяция, за крайними узлами — крайний узел). */
    private function fluidValue(string $fluid, string $property, float $tempC): ?float
    {
        $pts = $this->data()['fluid'][$fluid][$property] ?? null;
        if (!is_array($pts) || $pts === []) return null;
        if (count($pts) === 1) return (float)$pts[0]['v'];
        if ($tempC <= $pts[0]['t']) return (float)$pts[0]['v'];
        $last = count($pts) - 1;
        if ($tempC >= $pts[$last]['t']) return (float)$pts[$last]['v'];
        for ($i = 0; $i < $last; $i++) {
            $a = $pts[$i]; $b = $pts[$i + 1];
            if ($tempC >= $a['t'] && $tempC <= $b['t']) {
                $span = $b['t'] - $a['t'];
                if (abs($span) < self::TOL) return (float)$a['v'];
                $f = ($tempC - $a['t']) / $span;
                return (float)$a['v'] + $f * ((float)$b['v'] - (float)$a['v']);
            }
        }
        return (float)$pts[$last]['v'];
    }

    /** Приведение единицы строки картины мира к СИ. */
    private function convertUnit(float $value, string $unit): float
    {
        $u = strtolower(trim($unit));
        return match ($u) {
            'mpa.s' => $value * 1.0e-3,
            'pa.s', 'kg/m.s', 'kg/(m.s)' => $value,
            'kpa' => $value * 1.0e3,
            'mpa' => $value * 1.0e6,
            'kj/(kg.k)', 'kj/kgk' => $value * 1.0e3,
            default => $value,
        };
    }
}
