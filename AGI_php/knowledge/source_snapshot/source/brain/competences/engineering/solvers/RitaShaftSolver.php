<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';
require_once __DIR__ . '/RitaFrameSolver.php';
require_once __DIR__ . '/RitaStressConcentration.php';

/**
 * Ступенчатый вал на опорах: изгиб в двух плоскостях, кручение, эквивалентное напряжение по Мизесу и запас по
 * текучести. Единицы строго мм, Н, МПа (моменты — Н·мм).
 *
 * Сцена: `steps` — ступени `['d'=>мм,'L'=>мм]` от левого торца; `supports` — позиции опор по длине; `loads` —
 * `['at'=>мм,'Fy'=>Н,'Fz'=>Н,'T'=>Н·мм]`; `wheels` — зубчатые и ременные колёса; `material` — `['E'=>МПа,'yield'=>МПа]`.
 *
 * Колёса — `wheels` (Rita/ai-engineer/15, §3): венец диаметра `dw` с моментом `T` (знак — направление вращения) в
 * точке зацепления под углом `phi` (град от +y к +z) даёт в узел вала:
 * - окружная сила `Ft = 2·T/dw` (направление по знаку `T`);
 * - радиальная сила `Fr = |Ft|·tan(alpha)/cos(beta)` (к оси вала; `kind`='belt' по умолчанию `alpha`=0);
 * - осевая сила `Fa = hand·Ft·tan(beta)` — на оси вала даёт сосредоточенный изгибающий момент
 *   `M = Fa·dw/2` в плоскости зацепления (классический пропуск у упрощённых калькуляторов).
 *
 * Опоры:
 * - ни одной — вал консольный, защемлён левым торцом (изгибающий момент берётся от свободного правого торца);
 * - одна — механизм: одиночная опора (подшипник) не держит изгибающий момент, ответ не считается;
 * - две — статически определимая балка на шарнирных опорах, реакции из равновесия;
 * - больше двух — статически неопределимый многоопорный вал: реакции и эпюры даёт общий балочный решатель
 *   метода перемещений `RitaFrameSolver` по ступеням с моментами инерции `I = π·d⁴/64` (ai-engineer/15, §3.2).
 *
 * Упругая линия (f3-3-2): прогиб под каждым венцом и угол перекоса вала в каждой опоре считаются тем же
 * `RitaFrameSolver` в двух плоскостях — `xy` (силы `Fy`, моменты `Mz`) и `xz` (силы `Fz`, моменты `My`). Ответ
 * дополняется `deflections` (прогибы под колёсами) и `misalignment` (углы поворота в опорах); при заданных
 * `misalignment_limit` (рад) и `deflection_limit` (мм) — проверкой `checks`. Нормы-числа в код не вписываются:
 * пределы приходят сценой (или из базы знаний), как и у `RitaFrameSolver`.
 *
 * В опасном сечении σэкв = sqrt((M/W)² + 3·(T/(2W))²), W = π·d³/32, M = sqrt(Mz² + My²); запас n = yield/σэкв.
 * Опасное сечение ищется по всем ступеням и характерным точкам (границы ступеней, опоры, точки нагрузок).
 *
 * Усталостный запас по ГОСТ 25.504 (f3-3-3) считается, если сцена даёт блок `fatigue` (см. `RitaStressConcentration`):
 * для каждого названного концентратора (галтель `shoulder`, шпоночный паз `keyway`, посадка с натягом `fit`,
 * резьба `thread`) берутся K_sigma, K_tau, epsilon_sigma, epsilon_tau, beta из кривых картины мира, амплитуды
 * σa = M/W, τa и средние цикла выходят из эпюр, и запас n = n_σ·n_τ/√(n_σ²+n_τ²) дополняется проверкой по [n].
 * Числа норм в код не вписаны: материал (`id` в `material` или поле `fatigue.material`), пределы выносливости,
 * шероховатость и допускаемый запас приходят сценой или из базы знаний.
 *
 * Ресурс подшипников (f3-3-4) считается, если сцена даёт блок `bearings`:
 * `['rpm'=>об/мин,'hours'=>ч,'kind'=>'ball|taper|spherical|auto','locating'=>индекс опоры,
 * 'axial'=>[Fa по опорам]|null,'a1','a23']`. Для каждой опоры радиальная нагрузка `Fr = sqrt(Fy²+Fz²)` берётся из
 * реакций, осевая `Fa` — из `axial` или (для несущей опоры `locating`) из суммы осевых сил колёс. Типоразмер
 * подбирается из `rita_eng_std_part` под диаметр шейки (посадочный размер) — самый лёгкий, чья динамическая
 * грузоподъёмность достаточна на требуемый ресурс. Эквивалентная динамическая нагрузка `P = X·Fr + Y·Fa` (при
 * `Fa/Fr > e`, иначе `P = Fr`) и статическая `P0` берутся с коэффициентами `X, Y, e, X0, Y0` из
 * `rita_eng_bearing_factor` (по виду подшипника и `Fa/C0`), долговечность `L10h` — `RitaBearing` по ГОСТ 18855.
 */
final class RitaShaftSolver
{
    private const TOL = 1e-6;

    public function __construct(private RitaMemory $mem) {}

    /**
     * @param array{steps:array,supports?:array,loads?:array,wheels?:array,material:array,
     *     misalignment_limit?:float,deflection_limit?:float,fatigue?:array,bearings?:array} $scene
     * @return array{ok:bool,reactions:array,max_stress:float,safety:?float,critical_section:?float,diagrams:array,
     *     error:?string,wheels?:array,deflections?:array,misalignment?:array,checks?:array,fatigue?:array,bearings?:array}
     */
    public function solve(array $scene): array
    {
        try {
            return $this->run($scene);
        } catch (\Throwable $e) {
            return $this->fail('calculation: ' . $e->getMessage());
        }
    }

    private function run(array $scene): array
    {
        $segments = $this->segments($scene['steps'] ?? []);
        if (is_string($segments)) return $this->fail($segments);
        $total = $segments[count($segments) - 1]['b'];

        $material = $scene['material'] ?? [];
        $E = (float)($material['E'] ?? 0.0);
        $yield = (float)($material['yield'] ?? 0.0);
        if ($E <= 0.0) return $this->fail('material.E');
        if ($yield <= 0.0) return $this->fail('material.yield');

        $loaded = $this->loads($scene['loads'] ?? [], $total);
        if (is_string($loaded)) return $this->fail($loaded);
        [$fy, $fz, $torque] = $loaded;

        $wheels = $this->wheels($scene['wheels'] ?? [], $total);
        if (is_string($wheels)) return $this->fail($wheels);
        foreach ($wheels['forces'] as [$at, $wy, $wz]) {
            if ($wy != 0.0) $fy[] = [$at, $wy];
            if ($wz != 0.0) $fz[] = [$at, $wz];
        }
        foreach ($wheels['torques'] as [$at, $t]) $torque[] = [$at, $t];

        $supports = $this->supports($scene['supports'] ?? [], $total);
        if (is_string($supports)) return $this->fail($supports);

        $type = $this->type($supports, $total);
        if (!in_array($type, ['cantilever', 'simply', 'multi'], true)) return $this->fail($type);

        // Момент от осевой силы входит в эпюру по-разному: у балки на двух опорах он складывается с моментом сил
        // слева, у консоли — справа; плоскость Mz накапливается прямым знаком, плоскость My — обратным.
        $sign = $type === 'cantilever' ? -1.0 : 1.0;
        $mzCouples = [];
        $myCouples = [];
        foreach ($wheels['couples'] as [$at, $cy, $cz]) {
            $mzCouples[] = [$at, -$sign * $cz];
            $myCouples[] = [$at, $sign * $cy];
        }

        $stations = $this->stations($segments, $supports, $fy, $fz, $torque, $total);

        // Упругая линия и, для многоопорного вала, реакции с эпюрами: общий балочный решатель метода перемещений
        // по ступеням (I = π·d⁴/64), две плоскости — xy (Fy, Mz) и xz (Fz, My). Консоль — защемление левого торца.
        $frame = $this->frameFlexure($segments, $stations, $supports, $fy, $fz, $mzCouples, $myCouples, $type, $E);
        $multi = $type === 'multi';
        if (is_string($frame)) {
            if ($multi) return $this->fail($frame);
            $frame = null;
        }

        // Реакции по двум плоскостям и момент защемления (для консоли).
        if ($multi) {
            $ry = $frame['ry'];
            $rz = $frame['rz'];
            $clampMz = 0.0;
            $clampMy = 0.0;
        } elseif ($type === 'cantilever') {
            $ry = [[0.0, -$this->sum($fy)]];
            $rz = [[0.0, -$this->sum($fz)]];
            $clampMz = 0.0;
            foreach ($fy as [$at, $f]) $clampMz -= $f * $at;
            foreach ($mzCouples as [, $m]) $clampMz -= $m;
            $clampMy = 0.0;
            foreach ($fz as [$at, $f]) $clampMy -= $f * $at;
            foreach ($myCouples as [, $m]) $clampMy -= $m;
        } else {
            [$s0, $s1] = $supports;
            $ry = $this->simpleReactions($fy, $mzCouples, $s0, $s1);
            $rz = $this->simpleReactions($fz, $myCouples, $s0, $s1);
            $clampMz = 0.0;
            $clampMy = 0.0;
        }

        $torqueAt = function (float $x) use ($torque): float {
            $t = 0.0;
            foreach ($torque as [$at, $v]) if ($at <= $x + self::TOL) $t += $v;
            return $t;
        };

        $maxStress = 0.0;
        $critical = null;
        $criticalD = null;
        $diagrams = ['stations' => $stations, 'Mz' => [], 'My' => [], 'T' => []];

        foreach ($stations as $k => $x) {
            if ($multi) {
                // Эпюры многоопорного вала берутся прямо из решения метода перемещений (знаки согласованы с
                // равновесием левой части): изгибающие моменты в узлах по концам стержней балки.
                $mz = $frame['mz'][$k];
                $my = $frame['my'][$k];
            } else {
                $mz = $this->planeMoment($fy, $ry, $type, $x) + $this->coupleMoment($mzCouples, $type, $x);
                $my = $this->planeMoment($fz, $rz, $type, $x) + $this->coupleMoment($myCouples, $type, $x);
            }
            $t = $torqueAt($x);
            $diagrams['Mz'][] = $this->clean($mz);
            $diagrams['My'][] = $this->clean($my);
            $diagrams['T'][] = $this->clean($t);

            foreach ($this->diametersAt($segments, $x) as $d) {
                $sigma = $this->equivalentStress(hypot($mz, $my), $t, $d);
                if ($sigma > $maxStress + 1e-12) {
                    $maxStress = $sigma;
                    $critical = $x;
                    $criticalD = $d;
                }
            }
        }

        $answer = [
            'ok' => true,
            'reactions' => $this->reactionList($type, $ry, $rz, $clampMz, $clampMy),
            'max_stress' => $this->clean($maxStress),
            'safety' => $maxStress > 0.0 ? $this->clean($yield / $maxStress) : null,
            'critical_section' => $critical === null ? null : $this->clean($critical),
            'diagrams' => $diagrams,
            'error' => null,
        ];
        if ($wheels['report'] !== []) $answer['wheels'] = $wheels['report'];
        foreach ($this->flexureReport($scene, $frame, $stations, $supports, $wheels['report']) as $key => $value) {
            $answer[$key] = $value;
        }

        $fatigue = $this->fatigueReport($scene, $type, $fy, $fz, $ry, $rz, $mzCouples, $myCouples, $torque,
            $segments, $total, $stations, $frame, $critical, $criticalD);
        if ($fatigue !== null) {
            $fatigueChecks = $fatigue['checks'] ?? [];
            unset($fatigue['checks']);
            $answer['fatigue'] = $fatigue;
            if ($fatigueChecks !== []) $answer['checks'] = array_merge($answer['checks'] ?? [], $fatigueChecks);
        }

        $bearing = $this->bearingReport($scene, $segments, $supports, $ry, $rz, $wheels['report']);
        if ($bearing !== null) {
            $bearingChecks = $bearing['checks'] ?? [];
            unset($bearing['checks']);
            $answer['bearings'] = $bearing;
            if ($bearingChecks !== []) $answer['checks'] = array_merge($answer['checks'] ?? [], $bearingChecks);
        }
        return $answer;
    }

    /**
     * Ступени вала от левого торца; ошибка — строкой.
     * @return array<int,array{a:float,b:float,d:float}>|string
     */
    private function segments(array $steps): array|string
    {
        $steps = array_values($steps);
        if ($steps === []) return 'steps.none';
        $segments = [];
        $x = 0.0;
        foreach ($steps as $k => $step) {
            $d = (float)($step['d'] ?? 0.0);
            $L = (float)($step['L'] ?? 0.0);
            if ($d <= 0.0) return 'steps.diameter';
            if ($L <= 0.0) return 'steps.length';
            $segments[] = ['a' => $x, 'b' => $x + $L, 'd' => $d];
            $x += $L;
        }
        return $segments;
    }

    /**
     * Плоские силы и крутящие моменты; ошибка — строкой.
     * @return array{0:array,1:array,2:array}|string
     */
    private function loads(array $loads, float $total): array|string
    {
        $fy = $fz = $torque = [];
        foreach (array_values($loads) as $i => $load) {
            $at = (float)($load['at'] ?? NAN);
            if (!is_finite($at)) return 'load.at';
            if ($at < -self::TOL || $at > $total + self::TOL) return 'load.position';
            $at = max(0.0, min($total, $at));
            $y = (float)($load['Fy'] ?? 0.0);
            $z = (float)($load['Fz'] ?? 0.0);
            $t = (float)($load['T'] ?? 0.0);
            if (!is_finite($y) || !is_finite($z) || !is_finite($t)) return 'load.value';
            if ($y != 0.0) $fy[] = [$at, $y];
            if ($z != 0.0) $fz[] = [$at, $z];
            if ($t != 0.0) $torque[] = [$at, $t];
        }
        return [$fy, $fz, $torque];
    }

    /**
     * Разбор зубчатых и ременных колёс в точечные 3D-нагрузки узла вала (Rita/ai-engineer/15, §3).
     * Окружная сила Ft = 2T/dw (знак T — направление), радиальная Fr = |Ft|·tanα/cosβ (к оси вала), осевая
     * Fa = hand·Ft·tanβ; осевая сила с плечом dw/2 даёт сосредоточенный изгибающий момент на ось вала.
     * Ошибка — строкой.
     * @return array{forces:array,torques:array,couples:array,report:array}|string
     */
    private function wheels(array $wheels, float $total): array|string
    {
        $kinds = ['gear' => 20.0, 'belt' => 0.0, 'chain' => 0.0, 'sprocket' => 0.0];
        $forces = [];
        $torques = [];
        $couples = [];
        $report = [];
        foreach (array_values($wheels) as $wheel) {
            if (!is_array($wheel) || array_is_list($wheel)) return 'wheel.shape';
            $at = (float)($wheel['at'] ?? NAN);
            if (!is_finite($at)) return 'wheel.at';
            if ($at < -self::TOL || $at > $total + self::TOL) return 'wheel.position';
            $at = max(0.0, min($total, $at));

            $dw = (float)($wheel['dw'] ?? 0.0);
            if (!is_finite($dw) || $dw <= 0.0) return 'wheel.dw';
            $torque = (float)($wheel['T'] ?? 0.0);
            if (!is_finite($torque)) return 'wheel.torque';

            $kind = (string)($wheel['kind'] ?? 'gear');
            if (!array_key_exists($kind, $kinds)) return 'wheel.kind';
            $alpha = array_key_exists('alpha', $wheel) ? (float)$wheel['alpha'] : $kinds[$kind];
            $beta = array_key_exists('beta', $wheel) ? (float)$wheel['beta'] : 0.0;
            $phi = array_key_exists('phi', $wheel) ? (float)$wheel['phi'] : 0.0;
            if (!is_finite($alpha) || !is_finite($beta) || !is_finite($phi)) return 'wheel.angle';
            if ($alpha < 0.0 || $alpha >= 90.0) return 'wheel.alpha';
            if (abs($beta) >= 90.0) return 'wheel.beta';
            $hand = (float)($wheel['hand'] ?? 1.0);
            if ($hand !== 1.0 && $hand !== -1.0) return 'wheel.hand';

            $ar = deg2rad($phi);
            $aa = deg2rad($alpha);
            $ab = deg2rad($beta);
            $ft = 2.0 * $torque / $dw;
            $fr = abs($ft) * tan($aa) / cos($ab);
            $fa = $hand * $ft * tan($ab);
            $cos = cos($ar);
            $sin = sin($ar);

            $fy = $ft * (-$sin) - $fr * $cos;
            $fz = $ft * $cos - $fr * $sin;
            $radius = $dw / 2.0;
            $my = $radius * $sin * $fa;
            $mz = -$radius * $cos * $fa;

            if (abs($fy) > self::TOL || abs($fz) > self::TOL) $forces[] = [$at, $fy, $fz];
            if (abs($torque) > self::TOL) $torques[] = [$at, $torque];
            if (abs($my) > self::TOL || abs($mz) > self::TOL) $couples[] = [$at, $my, $mz];

            $report[] = [
                'at' => $this->clean($at),
                'kind' => $kind,
                'dw' => $this->clean($dw),
                'T' => $this->clean($torque),
                'Ft' => $this->clean($ft),
                'Fr' => $this->clean($fr),
                'Fa' => $this->clean($fa),
                'Fy' => $this->clean($fy),
                'Fz' => $this->clean($fz),
                'axial_moment' => $this->clean($fa * $radius),
                'Mz' => $this->clean($mz),
                'My' => $this->clean($my),
            ];
        }
        return ['forces' => $forces, 'torques' => $torques, 'couples' => $couples, 'report' => $report];
    }

    /** Позиции опор по возрастанию; ошибка — строкой. @return array<int,float>|string */
    private function supports(array $supports, float $total): array|string
    {
        $positions = [];
        foreach (array_values($supports) as $i => $pos) {
            $at = (float)$pos;
            if (!is_finite($at) || $at < -self::TOL || $at > $total + self::TOL) return 'support.position';
            $positions[] = max(0.0, min($total, $at));
        }
        sort($positions);
        return $positions;
    }

    /** Тип расчётной схемы; ошибка (механизм) — строкой. Многоопорный вал (3+) решается методом перемещений. */
    private function type(array $supports, float $total): string
    {
        $n = count($supports);
        if ($n === 0) return 'cantilever';
        if ($n === 1) return 'support.count';
        if ($n === 2) {
            $scale = max(1.0, abs($total));
            if (abs($supports[1] - $supports[0]) <= self::TOL * $scale) {
                return 'support.same';
            }
            return 'simply';
        }
        return 'multi';
    }

    /**
     * Реакции статически определимой балки на двух шарнирных опорах: силы и сосредоточенные моменты (от колёс).
     * Равновесие берётся по моменту относительно правой опоры: Σ f·(s1 − at) + Σ m + R0·(s1 − s0) = 0.
     * @return array<int,array{0:float,1:float}>
     */
    private function simpleReactions(array $loads, array $couples, float $s0, float $s1): array
    {
        $den = $s1 - $s0;
        $sum = 0.0;
        $atRight = 0.0;
        foreach ($loads as [$at, $f]) {
            $sum += $f;
            $atRight += $f * ($s1 - $at);
        }
        foreach ($couples as [, $m]) $atRight += $m;
        $r0 = -$atRight / $den;
        $r1 = -$sum - $r0;
        return [[$s0, $r0], [$s1, $r1]];
    }

    /** Вклад сосредоточенных моментов колёс в эпюру: у консоли — справа от сечения, у балки — слева. */
    private function coupleMoment(array $couples, string $type, float $x): float
    {
        $m = 0.0;
        foreach ($couples as [$at, $c]) {
            if ($type === 'cantilever') {
                if ($at > $x + self::TOL) $m += $c;
            } elseif ($at <= $x + self::TOL) {
                $m += $c;
            }
        }
        return $m;
    }

    /**
     * Изгибающий момент в сечении x одной плоскости.
     * Консоль защемлена слева: момент — от свободной правой части (только нагрузки).
     * Балка на двух опорах: момент — от левой части (нагрузки и реакции).
     */
    private function planeMoment(array $loads, array $reactions, string $type, float $x): float
    {
        $m = 0.0;
        if ($type === 'cantilever') {
            foreach ($loads as [$at, $f]) if ($at > $x + self::TOL) $m += $f * ($at - $x);
            return $m;
        }
        foreach ($loads as [$at, $f]) if ($at <= $x + self::TOL) $m += $f * ($x - $at);
        foreach ($reactions as [$at, $r]) if ($at <= $x + self::TOL) $m += $r * ($x - $at);
        return $m;
    }

    /** σэкв по Мизесу; W — осевой момент сопротивления круглого сечения. */
    private function equivalentStress(float $moment, float $torque, float $d): float
    {
        $w = M_PI * $d ** 3 / 32.0;
        if ($w <= 0.0) return 0.0;
        return sqrt(($moment / $w) ** 2 + 3.0 * ($torque / (2.0 * $w)) ** 2);
    }

    /** Характерные сечения: торцы, границы ступеней, опоры, точки нагрузок. @return array<int,float> */
    private function stations(array $segments, array $supports, array $fy, array $fz, array $torque, float $total): array
    {
        $points = [0.0, $total];
        foreach ($segments as $s) {
            $points[] = $s['a'];
            $points[] = $s['b'];
        }
        foreach ($supports as $p) $points[] = $p;
        foreach ($fy as [$at]) $points[] = $at;
        foreach ($fz as [$at]) $points[] = $at;
        foreach ($torque as [$at]) $points[] = $at;

        sort($points);
        $out = [];
        foreach ($points as $p) {
            $v = max(0.0, min($total, $p));
            if ($out === [] || abs($v - $out[count($out) - 1]) > self::TOL) $out[] = $v;
        }
        return $out;
    }

    /** Диаметры ступеней, содержащих сечение x (на границе ступеней их два). @return array<int,float> */
    private function diametersAt(array $segments, float $x): array
    {
        $out = [];
        foreach ($segments as $s) {
            if ($x >= $s['a'] - self::TOL && $x <= $s['b'] + self::TOL) $out[] = $s['d'];
        }
        return $out;
    }

    private function reactionList(string $type, array $ry, array $rz, float $clampMz, float $clampMy): array
    {
        $list = [];
        foreach ($ry as $i => [$at, $r]) {
            $entry = ['at' => $this->clean($at), 'Fy' => $this->clean($r), 'Fz' => $this->clean($rz[$i][1])];
            if ($type === 'cantilever') {
                $entry['Mz'] = $this->clean($clampMz);
                $entry['My'] = $this->clean($clampMy);
            }
            $list[] = $entry;
        }
        return $list;
    }

    private function sum(array $loads): float
    {
        $s = 0.0;
        foreach ($loads as [, $f]) $s += $f;
        return $s;
    }

    /**
     * Упругая линия вала общим балочным решателем метода перемещений `RitaFrameSolver` (ai-engineer/15, §3.2):
     * узлы — все характерные сечения `stations`, стержни — между ними с моментом инерции `I = π·d⁴/64` и площадью
     * `A = π·d²/4` своей ступени; опоры шарнирные (закрепляют `ux`, `uy`), консоль защемлена левым торцом
     * (`ux`, `uy`, `rz`). Решаются две плоскости: `xy` (силы `Fy`, моменты `Mz`) и `xz` (силы `Fz`, моменты `My`).
     * Возвращает реакции опор, моменты в узлах и перемещения/углы по узлам; ошибка — строкой.
     *
     * @param array<int,array{a:float,b:float,d:float}> $segments
     * @param array<int,float> $stations
     * @param array<int,float> $supports
     * @param array<int,array{0:float,1:float}> $fy
     * @param array<int,array{0:float,1:float}> $fz
     * @param array<int,array{0:float,1:float}> $mzCouples
     * @param array<int,array{0:float,1:float}> $myCouples
     * @return array{ok:bool,ry:array,rz:array,mz:array,my:array,uy:array,uz:array,theta_y:array,theta_z:array}|string
     */
    private function frameFlexure(array $segments, array $stations, array $supports, array $fy, array $fz,
        array $mzCouples, array $myCouples, string $type, float $E): array|string
    {
        $count = count($stations);
        $nodes = [];
        foreach ($stations as $x) $nodes[] = [$x, 0.0];

        $elements = [];
        for ($k = 0; $k + 1 < $count; $k++) {
            $d = $this->diameterContaining($segments, 0.5 * ($stations[$k] + $stations[$k + 1]));
            if ($d <= 0.0) return 'frame.section';
            $elements[] = ['i' => $k, 'j' => $k + 1, 'E' => $E,
                'A' => M_PI * $d * $d / 4.0, 'I' => M_PI * $d ** 4 / 64.0];
        }
        if ($elements === []) return 'frame.section';

        $fixes = [];
        if ($type === 'cantilever') {
            $fixes[] = ['node' => 0, 'fix' => ['ux', 'uy', 'rz']];
        } else {
            foreach ($supports as $at) {
                $k = $this->stationIndex($stations, $at);
                if ($k === null) return 'frame.support';
                $fixes[] = ['node' => $k, 'fix' => ['ux', 'uy']];
            }
        }

        $xy = $this->solvePlane($nodes, $elements, $fixes, $stations, $fy, $mzCouples);
        if (is_string($xy)) return $xy;
        $xz = $this->solvePlane($nodes, $elements, $fixes, $stations, $fz, $myCouples);
        if (is_string($xz)) return $xz;

        $ry = [];
        $rz = [];
        foreach ($supports as $at) {
            $k = $this->stationIndex($stations, $at);
            $ry[] = [$at, (float)$xy['reactions'][$k][1]];
            $rz[] = [$at, (float)$xz['reactions'][$k][1]];
        }

        $mz = array_fill(0, $count, 0.0);
        $my = array_fill(0, $count, 0.0);
        foreach ($xy['forces'] as $e => $force) {
            $mz[$elements[$e]['i']] = (float)$force['M'][0];
            $mz[$elements[$e]['j']] = (float)$force['M'][2];
        }
        foreach ($xz['forces'] as $e => $force) {
            $my[$elements[$e]['i']] = (float)$force['M'][0];
            $my[$elements[$e]['j']] = (float)$force['M'][2];
        }

        $uy = array_fill(0, $count, 0.0);
        $uz = array_fill(0, $count, 0.0);
        $thetaY = array_fill(0, $count, 0.0);
        $thetaZ = array_fill(0, $count, 0.0);
        for ($k = 0; $k < $count; $k++) {
            $uy[$k] = (float)$xy['displacements'][$k][1];
            $thetaZ[$k] = (float)$xy['displacements'][$k][2];
            $uz[$k] = (float)$xz['displacements'][$k][1];
            // В плоскости xz положительный прогиб +u_z даёт отрицательный поворот вокруг +y (правило правого винта).
            $thetaY[$k] = -(float)$xz['displacements'][$k][2];
        }

        return ['ok' => true, 'ry' => $ry, 'rz' => $rz, 'mz' => $mz, 'my' => $my,
            'uy' => $uy, 'uz' => $uz, 'theta_y' => $thetaY, 'theta_z' => $thetaZ];
    }

    /**
     * Одна плоскость вала: узлы, стержни, закрепления и нагрузки уходят в `RitaFrameSolver`; ошибка — строкой.
     * @param array<int,array{0:float,1:float}> $transverse поперечные силы плоскости
     * @param array<int,array{0:float,1:float}> $couples сосредоточенные моменты плоскости
     */
    private function solvePlane(array $nodes, array $elements, array $fixes, array $stations,
        array $transverse, array $couples): array|string
    {
        $loads = [];
        foreach ($transverse as [$at, $f]) {
            $k = $this->stationIndex($stations, $at);
            if ($k === null) return 'frame.load';
            $loads[] = ['node' => $k, 'fy' => $f];
        }
        foreach ($couples as [$at, $m]) {
            $k = $this->stationIndex($stations, $at);
            if ($k === null) return 'frame.load';
            $loads[] = ['node' => $k, 'mz' => $m];
        }
        $scene = ['nodes' => $nodes, 'elements' => $elements, 'supports' => $fixes, 'loads' => $loads];
        $answer = (new RitaFrameSolver($this->mem))->solve($scene);
        return ($answer['ok'] ?? false) === true ? $answer : 'frame.mechanism';
    }

    /** Индекс характерного сечения, совпадающего с положением x (до допуска); нет — null. */
    private function stationIndex(array $stations, float $x): ?int
    {
        $best = null;
        $closest = INF;
        foreach ($stations as $k => $v) {
            $d = abs($v - $x);
            if ($d < $closest) { $closest = $d; $best = $k; }
        }
        return $closest <= self::TOL * max(1.0, abs($x)) + self::TOL ? $best : null;
    }

    /** Диаметр ступени, содержащей сечение x (середина стержня всегда внутри одной ступени). */
    private function diameterContaining(array $segments, float $x): float
    {
        foreach ($segments as $s) {
            if ($x >= $s['a'] - self::TOL && $x <= $s['b'] + self::TOL) return $s['d'];
        }
        return 0.0;
    }

    /**
     * Усталостный запас по ГОСТ 25.504 (f3-3-3): по блоку сцены `fatigue` для каждого концентратора берутся
     * коэффициенты из кривых картины мира (`RitaStressConcentration`), амплитуды и средние цикла — из эпюр вала
     * в этом сечении, и считается n = n_σ·n_τ/√(n_σ²+n_τ²) с проверкой по [n]. Блока нет — пусто (усталость не
     * выдумывается). Отказ сцены — `ok=false` с названной причиной; отказ отдельного участка — `error` в нём.
     *
     * `fatigue` = `['material'=>'mat:45'|null,'sigma_1','tau_1','psi_sigma','psi_tau','roughness_ra'|'beta',
     * 'torque_cycle'=>'pulsating|reversing','required_safety'|null,'sites'=>[['at','kind','r'|'depth'|'interference',
     * 'd'|null,'K_sigma'|…]]]`. Пределы выносливости и ψ при отсутствии в блоке берутся из `rita_eng_material`
     * (по `id`) и `rita_eng_asymmetry`; [n] — из `rita_eng_allowable`.
     * @return array<string,mixed>|null
     */
    private function fatigueReport(array $scene, string $type, array $fy, array $fz, array $ry, array $rz,
        array $mzCouples, array $myCouples, array $torque, array $segments, float $total, array $stations,
        ?array $frame, ?float $critical, ?float $criticalD): ?array
    {
        $block = $scene['fatigue'] ?? null;
        if (!is_array($block) || $block === [] || array_is_list($block)) return null;

        $module = new RitaStressConcentration($this->mem);
        $materialId = (string)($block['material'] ?? ((is_array($scene['material'] ?? null) ? ($scene['material']['id'] ?? '') : '')));

        $sigma1 = isset($block['sigma_1']) ? (float)$block['sigma_1'] : null;
        $tau1 = isset($block['tau_1']) ? (float)$block['tau_1'] : null;
        $category = '';
        if (($sigma1 === null || $tau1 === null) && $materialId !== '') {
            $endur = $module->endurance($materialId);
            if ($endur !== null) {
                $sigma1 ??= $endur['sigma_1'];
                $tau1 ??= $endur['tau_1'];
                $category = $endur['category'];
            }
        }
        if ($sigma1 === null || $tau1 === null || $sigma1 <= 0.0 || $tau1 <= 0.0) {
            return ['ok' => false, 'material' => $materialId !== '' ? $materialId : null, 'sites' => [], 'error' => 'fatigue.material'];
        }

        $psiS = isset($block['psi_sigma']) ? (float)$block['psi_sigma'] : null;
        $psiT = isset($block['psi_tau']) ? (float)$block['psi_tau'] : null;
        if ($psiS === null || $psiT === null) {
            $psi = $category !== '' ? $module->asymmetry($category) : ['psi_sigma' => 0.0, 'psi_tau' => 0.0];
            $psiS ??= $psi['psi_sigma'];
            $psiT ??= $psi['psi_tau'];
        }

        $beta = isset($block['beta']) ? (float)$block['beta'] : null;
        $ra = isset($block['roughness_ra']) ? (float)$block['roughness_ra'] : null;

        $cycle = (string)($block['torque_cycle'] ?? 'pulsating');
        if (!in_array($cycle, ['pulsating', 'reversing'], true)) {
            return ['ok' => false, 'material' => $materialId !== '' ? $materialId : null, 'sites' => [], 'error' => 'fatigue.cycle'];
        }

        $required = isset($block['required_safety']) ? (float)$block['required_safety'] : $module->requiredSafety($materialId, 'bending');

        $torqueAt = function (float $x) use ($torque): float {
            $t = 0.0;
            foreach ($torque as [$at, $v]) if ($at <= $x + self::TOL) $t += $v;
            return $t;
        };
        $momentAt = function (float $x) use ($type, $fy, $fz, $ry, $rz, $mzCouples, $myCouples, $frame, $stations): ?array {
            if ($type === 'multi') {
                $k = $this->stationIndex($stations, $x);
                if ($k === null) return null;
                return [$frame['mz'][$k], $frame['my'][$k]];
            }
            $mz = $this->planeMoment($fy, $ry, $type, $x) + $this->coupleMoment($mzCouples, $type, $x);
            $my = $this->planeMoment($fz, $rz, $type, $x) + $this->coupleMoment($myCouples, $type, $x);
            return [$mz, $my];
        };

        $sites = $block['sites'] ?? null;
        if (!is_array($sites) || $sites === []) {
            $sites = [['at' => $critical ?? 0.0, 'kind' => 'none', 'd' => $criticalD]];
        }

        $results = [];
        $minSafety = null;
        $governing = null;
        foreach (array_values($sites) as $i => $site) {
            if (!is_array($site) || array_is_list($site)) {
                $results[] = ['at' => 0.0, 'kind' => 'none', 'error' => 'fatigue.site'];
                continue;
            }
            $at = (float)($site['at'] ?? NAN);
            if (!is_finite($at) || $at < -self::TOL || $at > $total + self::TOL) {
                $results[] = ['at' => 0.0, 'kind' => (string)($site['kind'] ?? 'none'), 'error' => 'fatigue.site'];
                continue;
            }
            $at = max(0.0, min($total, $at));
            $kind = (string)($site['kind'] ?? 'none');
            $moments = $momentAt($at);
            if ($moments === null) {
                $results[] = ['at' => $this->clean($at), 'kind' => $kind, 'error' => 'fatigue.site'];
                continue;
            }
            $d = isset($site['d']) ? (float)$site['d'] : null;
            if ($d === null) {
                $candidates = $this->diametersAt($segments, $at);
                if ($candidates === []) {
                    $results[] = ['at' => $this->clean($at), 'kind' => $kind, 'error' => 'fatigue.section'];
                    continue;
                }
                $d = min($candidates);
            }
            [$mz, $my] = $moments;
            $moment = hypot($mz, $my);
            $torsion = $torqueAt($at);
            $w = M_PI * $d ** 3 / 32.0;
            $wp = M_PI * $d ** 3 / 16.0;
            $sigmaA = $w > 0.0 ? $moment / $w : 0.0;
            if ($cycle === 'reversing') {
                $tauA = $wp > 0.0 ? abs($torsion) / $wp : 0.0;
                $tauM = 0.0;
            } else {
                $tauA = $wp > 0.0 ? abs($torsion) / (2.0 * $wp) : 0.0;
                $tauM = $tauA;
            }
            $coef = $module->coefficients($site, $d, $beta, $ra);
            if (($coef['ok'] ?? false) !== true) {
                $results[] = ['at' => $this->clean($at), 'kind' => $kind, 'd' => $this->clean($d),
                    'ratio' => $coef['x'] === null ? null : $this->clean($coef['x']), 'error' => $coef['error']];
                continue;
            }
            $res = $module->safety($sigmaA, 0.0, $tauA, $tauM, $sigma1, $tau1, $coef, $psiS, $psiT);
            $results[] = [
                'at' => $this->clean($at), 'kind' => $kind, 'd' => $this->clean($d),
                'ratio' => $coef['x'] === null ? null : $this->clean($coef['x']),
                'K_sigma' => $this->clean($coef['K_sigma']), 'K_tau' => $this->clean($coef['K_tau']),
                'epsilon_sigma' => $this->clean($coef['epsilon_sigma']), 'epsilon_tau' => $this->clean($coef['epsilon_tau']),
                'beta' => $this->clean($coef['beta']),
                'sigma_a' => $this->clean($sigmaA), 'tau_a' => $this->clean($tauA), 'tau_m' => $this->clean($tauM),
                'n_sigma' => $res['n_sigma'], 'n_tau' => $res['n_tau'], 'safety' => $res['safety'],
                'error' => null,
            ];
            if ($res['safety'] !== null && ($minSafety === null || $res['safety'] < $minSafety)) {
                $minSafety = $res['safety'];
                $governing = $i;
            }
        }

        $checks = [];
        if ($required !== null && $required > 0.0 && $minSafety !== null) {
            $gAt = $governing !== null ? ($results[$governing]['at'] ?? 0.0) : 0.0;
            $checks[] = $this->checkItem('fatigue_' . ($governing ?? 0), 'fatigue', 'fatigue',
                $minSafety, $required, $minSafety, $required, $minSafety >= $required,
                'gost25.504-82', 'n = \\frac{n_\\sigma n_\\tau}{\\sqrt{n_\\sigma^2+n_\\tau^2}} \\ge [n]',
                ['at' => $gAt, 'governing' => $governing]);
        }

        return [
            'ok' => true,
            'material' => $materialId !== '' ? $materialId : null,
            'sigma_1' => $this->clean($sigma1),
            'tau_1' => $this->clean($tau1),
            'psi_sigma' => $this->clean($psiS),
            'psi_tau' => $this->clean($psiT),
            'torque_cycle' => $cycle,
            'required_safety' => $required === null ? null : $this->clean($required),
            'min_safety' => $minSafety,
            'governing' => $governing,
            'sites' => $results,
            'checks' => $checks,
            'error' => null,
        ];
    }

    /**
     * Прогибы под венцами и углы перекоса в опорах из решения метода перемещений; при заданных пределах сцены —
     * проверки. Пусто, если упругого решения нет.
     * @param array<int,array> $wheels паспорт колёс (поле `report`)
     * @return array<string,mixed>
     */
    private function flexureReport(array $scene, ?array $frame, array $stations, array $supports, array $wheels): array
    {
        if ($frame === null) return [];

        $misalignment = [];
        foreach ($supports as $at) {
            $k = $this->stationIndex($stations, $at);
            if ($k === null) continue;
            $ty = $frame['theta_y'][$k];
            $tz = $frame['theta_z'][$k];
            $misalignment[] = ['at' => $this->clean($at), 'theta_y' => $this->clean($ty),
                'theta_z' => $this->clean($tz), 'theta' => $this->clean(hypot($ty, $tz))];
        }

        $deflections = [];
        foreach ($wheels as $wheel) {
            $at = (float)$wheel['at'];
            $k = $this->stationIndex($stations, $at);
            if ($k === null) continue;
            $uy = $frame['uy'][$k];
            $uz = $frame['uz'][$k];
            $deflections[] = ['at' => $this->clean($at), 'uy' => $this->clean($uy),
                'uz' => $this->clean($uz), 'deflection' => $this->clean(hypot($uy, $uz))];
        }

        $out = [];
        if ($misalignment !== []) $out['misalignment'] = $misalignment;
        if ($deflections !== []) $out['deflections'] = $deflections;
        $checks = $this->deformationChecks($scene, $misalignment, $deflections);
        if ($checks !== []) $out['checks'] = $checks;
        return $out;
    }

    /**
     * Проверки упругой линии по пределам сцены: `misalignment_limit` (рад) — угол перекоса в опоре,
     * `deflection_limit` (мм) — прогиб под венцом. Предел не задан — проверка не выдумывается.
     * @param array<int,array> $misalignment
     * @param array<int,array> $deflections
     * @return list<array>
     */
    private function deformationChecks(array $scene, array $misalignment, array $deflections): array
    {
        $checks = [];
        $limitMis = (float)($scene['misalignment_limit'] ?? 0.0);
        if ($limitMis > 0.0) {
            foreach ($misalignment as $i => $m) {
                $checks[] = $this->checkItem('support_' . $i . '_misalignment', 'misalignment', 'support.' . $i,
                    $m['theta'], $limitMis, $m['theta'] > 0.0 ? $limitMis / $m['theta'] : null, 1.0,
                    $m['theta'] <= $limitMis, 'shaft.misalignment', '\\theta \\le [\\theta]', ['at' => $m['at']]);
            }
        }
        $limitDef = (float)($scene['deflection_limit'] ?? 0.0);
        if ($limitDef > 0.0) {
            foreach ($deflections as $i => $d) {
                $checks[] = $this->checkItem('wheel_' . $i . '_deflection', 'deflection', 'wheel.' . $i,
                    $d['deflection'], $limitDef, $d['deflection'] > 0.0 ? $limitDef / $d['deflection'] : null, 1.0,
                    $d['deflection'] <= $limitDef, 'shaft.deflection', 'y \\le [y]', ['at' => $d['at']]);
            }
        }
        return $checks;
    }

    /** Элемент проверки предельного состояния — тот же вид, что и у `RitaFrameSolver` (единый язык проверок). */
    private function checkItem(string $id, string $kind, string $target, float $have, float $limit,
        ?float $safety, float $required, bool $passed, string $standard, string $formula, array $extra = []): array
    {
        return array_merge([
            'id' => $id,
            'kind' => $kind,
            'target_ref' => $target,
            'have' => $this->clean($have),
            'limit' => $this->clean($limit),
            'safety_factor' => $safety === null ? null : $this->clean($safety),
            'required_safety' => $this->clean($required),
            'passed' => $passed,
            'governing_vars' => [],
            'standard' => $standard,
            'formula_tex' => $formula,
        ], $extra);
    }

    /**
     * Ресурс подшипников по ГОСТ 18855 (f3-3-4): для каждой опоры радиальная нагрузка из реакций, осевая — из
     * блока сцены или от суммы осевых сил колёс; типоразмер подбирается из `rita_eng_std_part` под диаметр шейки,
     * эквивалентная нагрузка — по коэффициентам `rita_eng_bearing_factor`, долговечность L10h — `RitaBearing`.
     * Блока `bearings` нет — null (ресурс не выдумывается).
     *
     * `bearings` = `['rpm'=>об/мин,'hours'=>ч,'kind'=>'ball|taper|spherical|auto','locating'=>индекс несущей опоры,
     * 'axial'=>[Fa по опорам]|null,'a1'=>1,'a23'=>1]`.
     *
     * @param array<int,array{a:float,b:float,d:float}> $segments
     * @param array<int,float> $supports
     * @param array<int,array{0:float,1:float}> $ry реакции опор в плоскости xy
     * @param array<int,array{0:float,1:float}> $rz реакции опор в плоскости xz
     * @param array<int,array> $wheelReport паспорт колёс (осевые силы Fa)
     * @return array<string,mixed>|null
     */
    private function bearingReport(array $scene, array $segments, array $supports, array $ry, array $rz, array $wheelReport): ?array
    {
        $block = $scene['bearings'] ?? null;
        if (!is_array($block) || $block === [] || array_is_list($block)) return null;

        require_once __DIR__ . '/RitaBearing.php';

        $rpm = (float)($block['rpm'] ?? 0.0);
        $hours = (float)($block['hours'] ?? 0.0);
        if ($rpm <= 0.0) return $this->bearingFail('bearing.rpm', $rpm, $hours);
        if ($hours <= 0.0) return $this->bearingFail('bearing.hours', $rpm, $hours);

        $kind = (string)($block['kind'] ?? 'auto');
        $map = ['ball' => 'bearing_ball', 'taper' => 'bearing_taper', 'spherical' => 'bearing_spherical'];
        if ($kind !== 'auto' && !isset($map[$kind])) return $this->bearingFail('bearing.kind', $rpm, $hours);
        $wantKinds = $kind === 'auto' ? array_values($map) : [$map[$kind]];

        $a1 = (float)($block['a1'] ?? 1.0);
        $a23 = (float)($block['a23'] ?? 1.0);
        if ($a1 <= 0.0) return $this->bearingFail('bearing.a1', $rpm, $hours);
        if ($a23 <= 0.0) return $this->bearingFail('bearing.a23', $rpm, $hours);

        $axial = is_array($block['axial'] ?? null) && array_is_list($block['axial']) ? $block['axial'] : null;
        $locating = (int)($block['locating'] ?? 0);
        $netAxial = 0.0;
        foreach ($wheelReport as $w) $netAxial += (float)($w['Fa'] ?? 0.0);
        $netAxial = abs($netAxial);

        $factors = $this->bearingFactors();

        $items = [];
        $checks = [];
        foreach ($supports as $i => $at) {
            $fr = hypot((float)($ry[$i][1] ?? 0.0), (float)($rz[$i][1] ?? 0.0));
            $fa = $axial !== null ? abs((float)($axial[$i] ?? 0.0)) : ($i === $locating ? $netAxial : 0.0);
            $d = $this->diameterContaining($segments, $at);
            $picked = $this->selectBearing($wantKinds, $d, $fr, $fa, $rpm, $hours, $factors);
            if (isset($picked['error'])) {
                $items[] = ['at' => $this->clean($at), 'd' => $this->clean($d), 'Fr' => $this->clean($fr),
                    'Fa' => $this->clean($fa), 'error' => $picked['error']];
                continue;
            }
            $fac = $picked['factor'];
            $p = $this->equivalentLoad($fr, $fa, $fac);
            $p0 = max($fr, $fac['x0'] * $fr + $fac['y0'] * $fa);
            $life = (new RitaBearing())->solve([
                'C' => $picked['C'], 'P' => $p, 'n' => $rpm,
                'kind' => $picked['kind'] === 'bearing_ball' ? 'ball' : 'roller', 'a1' => $a1, 'a23' => $a23,
            ]);
            if (($life['ok'] ?? false) !== true) {
                $items[] = ['at' => $this->clean($at), 'd' => $this->clean($d), 'Fr' => $this->clean($fr),
                    'Fa' => $this->clean($fa), 'error' => 'bearing.load'];
                continue;
            }
            $l10h = 1.0e6 * (float)$life['l10'] / (60.0 * $rpm) * $a1 * $a23;
            $staticSafety = $p0 > 0.0 ? $picked['C0'] / $p0 : null;
            $passed = $l10h >= $hours;
            $staticPassed = $staticSafety !== null && $staticSafety >= $fac['static_safety'];
            $items[] = [
                'at' => $this->clean($at), 'd' => $this->clean($d),
                'Fr' => $this->clean($fr), 'Fa' => $this->clean($fa),
                'P' => $this->clean($p), 'P0' => $this->clean($p0),
                'kind' => $picked['kind'], 'id' => $picked['id'], 'designation' => $picked['designation'],
                'standard' => $picked['standard'], 'mass_kg' => $this->clean($picked['mass_kg']),
                'C' => $this->clean($picked['C']), 'C0' => $this->clean($picked['C0']),
                'e' => $this->clean($fac['e']), 'X' => $this->clean($fac['x']), 'Y' => $this->clean($fac['y']),
                'p' => (float)$life['p'], 'L10' => (float)$life['l10'], 'L10h' => $l10h,
                'safety' => $this->clean($l10h / $hours),
                'static_safety' => $staticSafety === null ? null : $this->clean($staticSafety),
                'passed' => $passed && $staticPassed, 'error' => null,
            ];
            $checks[] = $this->checkItem('bearing_' . $i, 'bearing', 'support.' . $i, $l10h, $hours,
                $l10h / $hours, 1.0, $passed, 'gost18855-2013', 'L_{10h} \\ge [L_{10h}]',
                ['at' => $this->clean($at), 'bearing' => $picked['id']]);
            if ($staticSafety !== null) {
                $checks[] = $this->checkItem('bearing_' . $i . '_static', 'bearing_static', 'support.' . $i,
                    $staticSafety, $fac['static_safety'], $staticSafety / $fac['static_safety'], 1.0, $staticPassed,
                    'gost18855-2013', 'C_0 / P_0 \\ge [s_0]', ['at' => $this->clean($at), 'bearing' => $picked['id']]);
            }
        }

        $ok = $items !== [] && array_reduce($items, fn($c, $it) => $c && ($it['error'] ?? null) === null, true);
        return ['ok' => $ok, 'rpm' => $rpm, 'required_hours' => $hours, 'kind' => $kind,
            'items' => $items, 'checks' => $checks, 'error' => null];
    }

    /**
     * Подбор подшипника из `rita_eng_std_part` под диаметр шейки `d`: самый лёгкий, чья динамическая
     * грузоподъёмность `C` достаточна на ресурс `hours` при `rpm`; ни один не достаточен — сильнейший (проверка
     * тогда не пройдена). Отказы кодом: `bearing.section` (нет диаметра), `bearing.bore` (нет типоразмера).
     * @param list<string> $wantKinds виды-кандидаты (`bearing_ball`, `bearing_taper`, `bearing_spherical`)
     * @param array<string,list<array>> $factors коэффициенты по видам
     * @return array<string,mixed>
     */
    private function selectBearing(array $wantKinds, float $d, float $fr, float $fa, float $rpm, float $hours, array $factors): array
    {
        if ($d <= 0.0) return ['error' => 'bearing.section'];
        $rows = $this->mem->rows(
            'SELECT id, kind, standard, designation, dims_json, mass_kg FROM rita_eng_std_part '
            . 'WHERE verified = 1 AND key_size_mm = ? ORDER BY mass_kg ASC, id ASC', [$d]);
        $best = null;
        foreach ($rows as $row) {
            $kind = (string)$row['kind'];
            if (!in_array($kind, $wantKinds, true)) continue;
            $dims = json_decode((string)$row['dims_json'], true);
            if (!is_array($dims)) continue;
            $c = (float)($dims['C'] ?? 0.0);
            $c0 = (float)($dims['C0'] ?? 0.0);
            if ($c <= 0.0 || $c0 <= 0.0) continue;
            $fac = $this->factorsFor($factors, $kind, $fa / $c0);
            if ($fac === null) continue;
            $p = $this->equivalentLoad($fr, $fa, $fac);
            if ($p <= 0.0) continue;
            $exp = $kind === 'bearing_ball' ? 3.0 : 10.0 / 3.0;
            $cReq = $p * (60.0 * $rpm * $hours / 1.0e6) ** (1.0 / $exp);
            $candidate = ['id' => (string)$row['id'], 'kind' => $kind, 'designation' => (string)$row['designation'],
                'standard' => (string)$row['standard'], 'mass_kg' => (float)$row['mass_kg'],
                'C' => $c, 'C0' => $c0, 'factor' => $fac];
            if ($c >= $cReq) { $best = $candidate; break; }
            if ($best === null || $c > $best['C']) $best = $candidate;
        }
        return $best ?? ['error' => 'bearing.bore'];
    }

    /**
     * Коэффициенты вида подшипника по отношению Fa/C0: первая строка с fa_c0_max >= ratio; сверх последней — последняя.
     * @param array<string,list<array>> $factors
     * @return array{e:float,x:float,y:float,x0:float,y0:float,static_safety:float}|null
     */
    private function factorsFor(array $factors, string $kind, float $ratio): ?array
    {
        $list = $factors[$kind] ?? null;
        if ($list === null || $list === []) return null;
        foreach ($list as $row) if ($ratio <= $row['fa_c0_max'] + 1e-12) return $row;
        return $list[count($list) - 1];
    }

    /** Эквивалентная динамическая нагрузка P = X·Fr + Y·Fa при Fa/Fr > e, иначе P = Fr; чисто осевая — Y·Fa. */
    private function equivalentLoad(float $fr, float $fa, array $fac): float
    {
        if ($fr <= self::TOL) return $fac['y'] * $fa;
        return $fa / $fr > $fac['e'] ? $fac['x'] * $fr + $fac['y'] * $fa : $fr;
    }

    /** @return array<string,list<array{fa_c0_max:float,e:float,x:float,y:float,x0:float,y0:float,static_safety:float}>> */
    private function bearingFactors(): array
    {
        $rows = $this->mem->rows(
            'SELECT kind, fa_c0_max, e, x, y, x0, y0, static_safety FROM rita_eng_bearing_factor '
            . 'WHERE verified = 1 ORDER BY kind ASC, fa_c0_max ASC');
        $out = [];
        foreach ($rows as $row) {
            $out[(string)$row['kind']][] = [
                'fa_c0_max' => (float)$row['fa_c0_max'], 'e' => (float)$row['e'], 'x' => (float)$row['x'],
                'y' => (float)$row['y'], 'x0' => (float)$row['x0'], 'y0' => (float)$row['y0'],
                'static_safety' => (float)$row['static_safety'],
            ];
        }
        return $out;
    }

    private function bearingFail(string $error, float $rpm, float $hours): array
    {
        return ['ok' => false, 'rpm' => $rpm, 'required_hours' => $hours, 'kind' => null, 'items' => [], 'error' => $error];
    }

    private function clean(float $value): float
    {
        return abs($value) < 1e-12 ? 0.0 : $value;
    }

    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'reactions' => [],
            'max_stress' => 0.0,
            'safety' => null,
            'critical_section' => null,
            'diagrams' => ['stations' => [], 'Mz' => [], 'My' => [], 'T' => []],
            'error' => $error,
        ];
    }
}
