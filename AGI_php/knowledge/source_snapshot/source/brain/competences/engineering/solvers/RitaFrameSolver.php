<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';
require_once __DIR__ . '/RitaDenseMatrix.php';
require_once __DIR__ . '/RitaProfilePicker.php';

/**
 * Плоская стержневая рама методом перемещений (МКЭ): любые прямые стержни, жёсткие и шарнирные опоры,
 * узловые силы и моменты, равномерная нагрузка q по местной оси y и собственный вес стержней. Степени
 * свободы узла — ux, uy, rz; единицы строго мм, Н, МПа (E·A — Н, E·I — Н·мм²).
 *
 * Изгиб — балка Тимошенко: задан сдвиг (`G` — модуль сдвига в МПа, `As` — площадь сдвига в мм²), то
 * жёсткости делятся на (1 + Φ), Φ = 12·E·I/(G·As·L²); сдвиг не задан — Φ = 0 и остаётся точная балка
 * Эйлера — Бернулли. Собственный вес включается автоматически при плотности стержня `rho` (кг/мм³) и
 * векторе гравитации сцены `gravity` (мм/с², число — вниз по −y): распределённая нагрузка ρ·A·g/1000
 * по местным осям переводится в узловые силы, как и q. Множитель 1000 переводит кг·мм/с² в Н.
 *
 * Шарнир на конце стержня — статическая конденсация освобождённой степени свободы до сборки (вместе с
 * эквивалентной нагрузкой). Глобальная
 * матрица решается своим Холецким на плотной матрице. Встретилась диагональ не больше 1e-12 от нормы своей
 * строки до исключения — это механизм: ответ не считается, возвращается узел и незакреплённая степень свободы
 * (D-327r, ai-engineer/15, L-236). Сравнение безразмерное: жёсткость переноса и жёсткость поворота имеют разные
 * единицы, общий максимум матрицы для порога не годится.
 *
 * Проверки предельных состояний (f3-2-3) собираются там же, после решения, если у стержня заданы прочностные
 * данные: `yield`/`Ry` (МПа), момент сопротивления `W`/`Wy` (мм³) и площадь сдвига `As` (мм², по умолчанию A).
 * - Мизес: σ_экв = √((|N|/A + |M|/W)² + 3·(Q/As)²) ≤ R_y·γ_c/[n] по СП 16.13330 (прочность);
 * - устойчивость сжатого стержня: λ = μ·L/√(I/A), λ̄ = λ·√(R_y/E), φ(λ̄) по формуле СП 16.13330, |N| ≤ φ·A·R_y·γ_c;
 * - прогиб: max_deflection ≤ deflection_limit (мм);
 * - первая частота f₁ из (K, M) методом обратных итераций; массы — `masses` узлов (кг) и `mass`/`rho` стержней;
 *   при `excitation_frequency` (Гц) — отстройка от резонанса |f₁/f_возб − 1| ≥ 0.3.
 * Нет данных о сечении/материале — проверка не выдумывается; при `checks: true` нехватка данных это отказ
 * `check.section`. Русские слова норм и формул в код не пишутся: стандарт отдаётся кодом, текст живёт в SQL.
 *
 * Подбор профиля (f3-2-4): если у стержня нет размеров сечения, а есть требование `profile` (вид проката,
 * `min_Wy`, `max_h`, `max_mass`), сечение берётся из справочника `rita_eng_profile` через `RitaProfilePicker`.
 * Метод `design` перебирает ряд профилей по возрастанию массы и отдаёт самый лёгкий, у которого все проверки
 * предельных состояний пройдены (`scene.auto_profile` — требование ко всем стержням без сечения).
 */
final class RitaFrameSolver
{
    private const DOF = ['ux', 'uy', 'rz'];

    /** 1 Н = 1000 кг·мм/с²; собственный вес собирается в Н/мм из ρ·A·g, где g в мм/с². */
    private const GRAVITY = 1000.0;

    /** Приведённая длина по закреплению стержня, если явная `mu` не задана. */
    private const MU = ['pinned' => 1.0, 'fixed-free' => 2.0, 'fixed-fixed' => 0.5, 'fixed-pinned' => 0.7];

    public function __construct(private RitaMemory $mem) {}

    /**
     * @param array{nodes:array,elements:array,supports:array,loads:array,gravity?:mixed,material?:array,
     *     masses?:array,deflection_limit?:float,excitation_frequency?:float,resonance_margin?:float,
     *     gamma_c?:float,required_safety?:float,checks?:bool} $scene
     * @return array{ok:bool,mechanism:?array,displacements:array,reactions:array,forces:array,max_moment:float,
     *     max_deflection:float,frequency?:float,checks?:array,error:?string}
     */
    public function solve(array $scene): array
    {
        $nodes = array_values($scene['nodes'] ?? []);
        $n = count($nodes);
        if ($n === 0) return $this->fail('no_nodes');

        $gravity = $this->gravityVector($scene);
        $material = is_array($scene['material'] ?? null) ? $scene['material'] : [];
        $gammaC = $this->positive($scene['gamma_c'] ?? $material['gamma_c'] ?? 1.0, 1.0);
        $required = $this->positive($scene['required_safety'] ?? $material['required_safety'] ?? 1.0, 1.0);
        $requireChecks = (bool)($scene['checks'] ?? false);
        $ndof = 3 * $n;
        $K = RitaDenseMatrix::zeros($ndof);
        $F = array_fill(0, $ndof, 0.0);
        $elements = [];
        $profileIds = [];
        $picker = null;

        foreach (array_values($scene['elements'] ?? []) as $e => $el) {
            $i = (int)($el['i'] ?? -1);
            $j = (int)($el['j'] ?? -1);
            if (!isset($nodes[$i], $nodes[$j]) || $i === $j) return $this->fail('element.nodes');
            $dx = (float)$nodes[$j][0] - (float)$nodes[$i][0];
            $dy = (float)$nodes[$j][1] - (float)$nodes[$i][1];
            $L = hypot($dx, $dy);
            if ($L <= 0.0) return $this->fail('element.length');
            $E = (float)($el['E'] ?? $material['E'] ?? 0.0);
            $A = (float)($el['A'] ?? 0.0);
            $I = (float)($el['I'] ?? 0.0);
            $profileId = is_string($el['profile_id'] ?? null) ? $el['profile_id'] : null;

            // Сечение не задано числами, но задано требование к прокату — берём самый лёгкий подходящий профиль.
            if (($A <= 0.0 || $I <= 0.0) && is_array($el['profile'] ?? null)) {
                $picker ??= new RitaProfilePicker($this->mem);
                $picked = $picker->pick($el['profile']);
                if ($picked === null) return $this->fail('profile.none');
                $A = $picked['A'];
                $I = $picked['Iy'];
                if (!isset($el['W']) && !isset($el['Wy'])) $el['W'] = $picked['Wy'];
                if (!isset($el['rho']) && isset($scene['gravity']) && $picked['rho'] > 0.0) $el['rho'] = $picked['rho'];
                $profileId = $picked['id'];
            }
            if ($E <= 0.0 || $A <= 0.0 || $I <= 0.0) return $this->fail('element.section');

            $yield = $this->positive($el['yield'] ?? $el['Ry'] ?? $el['sigma_y'] ?? $material['yield'] ?? 0.0);
            $resistance = $this->positive($el['W'] ?? $el['Wy'] ?? $material['W'] ?? $material['Wy'] ?? 0.0);
            if ($requireChecks && ($yield <= 0.0 || $resistance <= 0.0)) return $this->fail('check.section');

            $c = $dx / $L;
            $s = $dy / $L;
            $phi = $this->shearFactor($el, $E, $I, $L);
            $kl = $this->localStiffness($E, $A, $I, $L, $phi);

            $q = (float)($el['q'] ?? 0.0);
            $weight = $this->selfWeight($el, $gravity, $A, $c, $s);
            if ($weight === null) return $this->fail('gravity');
            $qTotal = $q + $weight[1];
            $fl = $this->distributedLoad($weight[0], $qTotal, $L);

            $this->condense($kl, $this->releasedIndices($el['releases'] ?? []), $fl);
            $T = $this->transform($c, $s);
            $kg = $this->matMul($this->transpose($T), $this->matMul($kl, $T));
            $map = [3 * $i, 3 * $i + 1, 3 * $i + 2, 3 * $j, 3 * $j + 1, 3 * $j + 2];
            for ($a = 0; $a < 6; $a++) {
                for ($b = 0; $b < 6; $b++) $K->add($map[$a], $map[$b], $kg[$a][$b]);
            }
            $fg = $this->matVec($this->transpose($T), $fl);
            for ($a = 0; $a < 6; $a++) $F[$map[$a]] += $fg[$a];
            $elements[] = ['i' => $i, 'j' => $j, 'L' => $L, 'q' => $qTotal, 'T' => $T, 'k' => $kl, 'f' => $fl, 'map' => $map,
                'E' => $E, 'A' => $A, 'I' => $I, 'yield' => $yield, 'resistance' => $resistance,
                'shear_area' => $this->positive($el['As'] ?? $A, $A), 'mu' => $this->muOf($el),
                'rho' => $this->positive($el['rho'] ?? $material['rho'] ?? 0.0),
                'mass' => $this->positive($el['mass'] ?? 0.0),
                'gamma_c' => $this->positive($el['gamma_c'] ?? $gammaC, $gammaC),
                'required' => $this->positive($el['required_safety'] ?? $required, $required),
                'profile_id' => $profileId];
            $profileIds[] = $profileId;
        }

        foreach ($scene['loads'] ?? [] as $load) {
            $node = (int)($load['node'] ?? -1);
            if (!isset($nodes[$node])) return $this->fail('load.node');
            $F[3 * $node] += (float)($load['fx'] ?? 0.0);
            $F[3 * $node + 1] += (float)($load['fy'] ?? 0.0);
            $F[3 * $node + 2] += (float)($load['mz'] ?? 0.0);
        }

        $fixed = array_fill(0, $ndof, false);
        foreach ($scene['supports'] ?? [] as $support) {
            $node = (int)($support['node'] ?? -1);
            if (!isset($nodes[$node])) return $this->fail('support.node');
            foreach ($support['fix'] ?? [] as $dof) {
                $k = array_search((string)$dof, self::DOF, true);
                if ($k === false) return $this->fail('support.dof');
                $fixed[3 * $node + $k] = true;
            }
        }

        $free = [];
        for ($d = 0; $d < $ndof; $d++) if (!$fixed[$d]) $free[] = $d;

        $U = array_fill(0, $ndof, 0.0);
        $mechanism = null;

        // Степень свободы без жёсткости и без нагрузки ни на что не влияет (свободный поворот шарнирной опоры):
        // её не решаем. Та же степень с нагрузкой — незакреплённое движение, то есть механизм. Порог — от нормы
        // своей строки, а не от общего максимума: величины строк разной размерности.
        $solve = [];
        foreach ($free as $d) {
            $row = 0.0;
            foreach ($free as $e) $row = max($row, abs($K->get($d, $e)));
            if ($row <= 1e-12 * max(1.0, abs($K->get($d, $d)))) {
                if (abs($F[$d]) > 0.0) {
                    $mechanism = ['node' => intdiv($d, 3), 'dof' => self::DOF[$d % 3]];
                    break;
                }
                continue;
            }
            $solve[] = $d;
        }

        if ($mechanism === null && $solve !== []) {
            $m = count($solve);
            $Kff = $K->subarray($solve);
            $ff = [];
            for ($a = 0; $a < $m; $a++) $ff[$a] = $F[$solve[$a]];
            $result = RitaDenseMatrix::solveSymmetric($Kff, $ff);
            if (!$result['ok']) {
                $d = $solve[$result['bad']];
                $mechanism = ['node' => intdiv($d, 3), 'dof' => self::DOF[$d % 3]];
            } else {
                for ($a = 0; $a < $m; $a++) $U[$solve[$a]] = $result['x'][$a];
            }
        }

        $displacements = [];
        for ($node = 0; $node < $n; $node++) {
            $displacements[] = [$this->clean($U[3 * $node]), $this->clean($U[3 * $node + 1]), $this->clean($U[3 * $node + 2])];
        }

        if ($mechanism !== null) {
            return ['ok' => false, 'mechanism' => $mechanism, 'displacements' => $displacements,
                'reactions' => array_fill(0, $n, [0.0, 0.0, 0.0]), 'forces' => [],
                'max_moment' => 0.0, 'max_deflection' => 0.0, 'error' => null];
        }

        // Реакция — невязка K·u − F в закреплённых степенях свободы.
        $reactions = array_fill(0, $n, [0.0, 0.0, 0.0]);
        $Ku = $K->matVec($U);
        for ($d = 0; $d < $ndof; $d++) {
            if (!$fixed[$d]) continue;
            $reactions[intdiv($d, 3)][$d % 3] = $this->clean($Ku[$d] - $F[$d]);
        }

        $forces = [];
        $maxMoment = 0.0;
        foreach ($elements as $element) {
            $d = [];
            foreach ($element['map'] as $g) $d[] = $U[$g];
            $dl = $this->matVec($element['T'], $d);
            $fl = $this->matVec($element['k'], $dl);
            for ($a = 0; $a < 6; $a++) $fl[$a] -= $element['f'][$a];
            $m0 = -$fl[2];
            $m2 = $fl[5];
            $q = $element['q'];
            $L = $element['L'];
            $m1 = ($m0 + $m2) / 2.0 - $q * $L * $L / 8.0;
            $shear = ($m0 - $m2) / $L;
            $q0 = $shear + $q * $L / 2.0;
            $qm = $shear;
            $q2 = $shear - $q * $L / 2.0;
            $forces[] = ['N' => $this->clean($fl[3]),
                'M' => [$this->clean($m0), $this->clean($m1), $this->clean($m2)],
                'Q' => [$this->clean($q0), $this->clean($qm), $this->clean($q2)]];
            foreach ([$m0, $m1, $m2] as $moment) $maxMoment = max($maxMoment, abs($moment));
        }

        $maxDeflection = 0.0;
        foreach ($displacements as $u) $maxDeflection = max($maxDeflection, hypot($u[0], $u[1]));

        $frequency = $this->firstFrequency($scene, $K, $solve, $elements);
        $checks = $this->limitChecks($scene, $elements, $forces, $maxDeflection, $frequency, $gammaC, $required);

        $answer = ['ok' => true, 'mechanism' => null, 'displacements' => $displacements, 'reactions' => $reactions,
            'forces' => $forces, 'max_moment' => $this->clean($maxMoment), 'max_deflection' => $this->clean($maxDeflection), 'error' => null];
        if ($frequency !== null) $answer['frequency'] = $this->clean($frequency);
        if ($checks !== []) $answer['checks'] = $checks;
        // Имена выбранных профилей — только когда подбор был: у обычной сцены поля нет, вид ответа не меняется.
        if (array_filter($profileIds, static fn($v): bool => $v !== null) !== []) $answer['profiles'] = $profileIds;
        return $answer;
    }

    /**
     * Подбор оптимального профиля: перебирает ряд проката одного вида по возрастанию массы, подставляет сечение
     * стержням без заданных размеров и решает раму с проверками. Ответ — самый лёгкий профиль, у которого прошли
     * все проверки предельных состояний; если ни один не проходит — самый тяжёлый из перебранных с `selected:false`.
     *
     * @param array $scene та же сцена, что у `solve`, плюс `auto_profile` — требование к сечению
     *     {kind, min_Wy?, min_Iy?, max_h?, max_mass?}
     * @return array ответ `solve` + {profile, profile_id, profile_label, selected, attempts}
     */
    public function design(array $scene): array
    {
        $need = is_array($scene['auto_profile'] ?? null) ? $scene['auto_profile'] : [];
        $candidates = (new RitaProfilePicker($this->mem))->filter($need);
        if ($candidates === []) {
            return $this->fail('profile.none') + ['profile' => null, 'profile_id' => null,
                'profile_label' => null, 'selected' => false, 'attempts' => []];
        }

        $attempts = [];
        $last = null;
        foreach ($candidates as $p) {
            $answer = $this->solve($this->withProfile($scene, $p));
            $failed = $this->failedKinds($answer);
            $passed = $answer['ok'] === true && $failed === [];
            $attempts[] = ['id' => $p['id'], 'mass_kg_m' => $p['mass'], 'passed' => $passed, 'failed' => $failed];
            $last = $answer;
            if ($passed) {
                return $answer + ['profile' => $this->profileOut($p), 'profile_id' => $p['id'],
                    'profile_label' => $p['label'], 'selected' => true, 'attempts' => $attempts];
            }
        }

        return ($last ?? $this->fail('profile.none')) + ['profile' => null, 'profile_id' => null,
            'profile_label' => null, 'selected' => false, 'attempts' => $attempts];
    }

    /** Копия сцены, где стержни без размеров сечения получают геометрию профиля; проверки включаются. */
    private function withProfile(array $scene, array $profile): array
    {
        $gravity = isset($scene['gravity']);
        $elements = [];
        foreach (array_values($scene['elements'] ?? []) as $el) {
            if ((float)($el['A'] ?? 0.0) <= 0.0 || (float)($el['I'] ?? 0.0) <= 0.0) {
                $el['A'] = $profile['A'];
                $el['I'] = $profile['Iy'];
                if (!isset($el['W']) && !isset($el['Wy'])) $el['W'] = $profile['Wy'];
                if (!isset($el['As'])) $el['As'] = $profile['A'];
                if (!isset($el['rho']) && $gravity && $profile['rho'] > 0.0) $el['rho'] = $profile['rho'];
                $el['profile_id'] = $profile['id'];
            }
            $elements[] = $el;
        }
        $scene['elements'] = $elements;
        $scene['checks'] = true;
        return $scene;
    }

    /** Проверки, которые не прошли (или признак отказа решателя); пусто — всё прошло. @return list<string> */
    private function failedKinds(array $answer): array
    {
        if (($answer['ok'] ?? false) !== true) return [(string)($answer['error'] ?? 'solve')];
        $failed = [];
        foreach ($answer['checks'] ?? [] as $check) {
            if (($check['passed'] ?? false) !== true) $failed[] = (string)($check['kind'] ?? $check['id'] ?? 'check');
        }
        return $failed;
    }

    /** Профиль для ответа: только величины, нужные потребителю. */
    private function profileOut(array $p): array
    {
        return ['id' => $p['id'], 'kind' => $p['kind'], 'standard' => $p['standard'], 'label' => $p['label'],
            'h_mm' => $p['h'], 'b_mm' => $p['b'], 's_mm' => $p['s'], 'area_mm2' => $p['A'],
            'Iy_mm4' => $p['Iy'], 'Iz_mm4' => $p['Iz'], 'Wy_mm3' => $p['Wy'], 'Wz_mm3' => $p['Wz'],
            'J_mm4' => $p['J'], 'mass_kg_m' => $p['mass']];
    }

    /**
     * Проверки предельных состояний по уже посчитанным усилиям: Мизес и устойчивость по каждому стержню,
     * прогиб всей рамы, отстройка первой частоты от частоты возбуждения.
     * @return list<array>
     */
    private function limitChecks(array $scene, array $elements, array $forces, float $maxDeflection,
        ?float $frequency, float $gammaC, float $required): array
    {
        $checks = [];
        foreach ($elements as $e => $element) {
            $force = $forces[$e] ?? null;
            if ($force === null) continue;
            $mises = $this->misesCheck($element, $force, $e);
            if ($mises !== null) $checks[] = $mises;
            $buckling = $this->bucklingCheck($element, $force, $e);
            if ($buckling !== null) $checks[] = $buckling;
        }

        $deflectionLimit = $this->positive($scene['deflection_limit'] ?? 0.0);
        if ($deflectionLimit > 0.0) {
            $checks[] = $this->checkItem('frame_deflection', 'deflection', 'frame', $maxDeflection, $deflectionLimit,
                $maxDeflection > 0.0 ? $deflectionLimit / $maxDeflection : null, 1.0,
                $maxDeflection <= $deflectionLimit, 'sp20.13330.2016',
                '\\delta_{max} \\le [\\delta]',
                ['governing_vars' => ['delta_max', 'delta_limit'], 'deflection_mm' => $this->clean($maxDeflection)]);
        }

        $excitation = $this->positive($scene['excitation_frequency'] ?? 0.0);
        if ($frequency !== null && $excitation > 0.0) {
            $margin = abs($frequency / $excitation - 1.0);
            $need = $this->positive($scene['resonance_margin'] ?? 0.3, 0.3);
            $checks[] = $this->checkItem('frame_resonance', 'resonance', 'frame', $margin, $need,
                $need > 0.0 ? $margin / $need : null, 1.0, $margin >= $need, 'sp20.13330.2016',
                '\\left|f_1/f_{exc} - 1\\right| \\ge 0.3',
                ['governing_vars' => ['frequency', 'excitation_frequency'],
                    'frequency_hz' => $this->clean($frequency), 'excitation_hz' => $excitation]);
        }
        return $checks;
    }

    /** Проверка прочности по Мизесу: максимум по трём сечениям стержня (начало, середина, конец). */
    private function misesCheck(array $element, array $force, int $index): ?array
    {
        $resistance = $element['resistance'];
        $yield = $element['yield'];
        if ($resistance <= 0.0 || $yield <= 0.0) return null;

        $axial = abs($force['N']) / $element['A'];
        $shearArea = $element['shear_area'] > 0.0 ? $element['shear_area'] : $element['A'];
        $best = 0.0;
        $station = 0;
        $normal = 0.0;
        $shear = 0.0;
        foreach ([0, 1, 2] as $k) {
            $sigma = $axial + abs($force['M'][$k]) / $resistance;
            $tau = abs($force['Q'][$k]) / $shearArea;
            $equivalent = sqrt($sigma * $sigma + 3.0 * $tau * $tau);
            if ($equivalent >= $best) {
                $best = $equivalent;
                $station = $k;
                $normal = $sigma;
                $shear = $tau;
            }
        }

        $limit = $yield * $element['gamma_c'] / $element['required'];
        $safety = $best > 0.0 ? $limit / $best : null;
        return $this->checkItem('elem_' . $index . '_mises', 'stress_mises', 'frame.element_' . $index,
            $best, $limit, $safety, $element['required'], $best <= $limit, 'sp16.13330.2017/8.2.1',
            '\\sigma_{eq}=\\sqrt{(N/A+M/W)^2+3(Q/A_s)^2}\\le R_y\\gamma_c',
            ['governing_vars' => ['N', 'M', 'Q', 'A', 'W', 'As'],
                'section' => ['start', 'mid', 'end'][$station], 'normal_stress' => $this->clean($normal),
                'shear_stress' => $this->clean($shear), 'section_modulus' => $resistance, 'yield' => $yield]);
    }

    /** Проверка устойчивости сжатого стержня: гибкость, условная гибкость и φ по кривой СП 16.13330. */
    private function bucklingCheck(array $element, array $force, int $index): ?array
    {
        $compression = -$force['N'];
        if ($compression < 1.0) return null;
        $yield = $element['yield'];
        $area = $element['A'];
        $inertia = $element['I'];
        $elastic = $element['E'];
        if ($yield <= 0.0 || $area <= 0.0 || $inertia <= 0.0 || $elastic <= 0.0) return null;

        $effective = $element['mu'] * $element['L'];
        $radius = sqrt($inertia / $area);
        $slenderness = $effective / $radius;
        $lambdaBar = $slenderness * sqrt($yield / $elastic);
        $phi = $this->bucklingPhi($lambdaBar, $yield, $elastic);
        $euler = M_PI * M_PI * $elastic * $inertia / ($effective * $effective);
        $capacity = $phi * $area * $yield * $element['gamma_c'];
        $limit = $capacity / $element['required'];
        $safety = $compression > 0.0 ? $limit / $compression : null;
        return $this->checkItem('elem_' . $index . '_buckling', 'buckling', 'frame.element_' . $index,
            $compression, $limit, $safety, $element['required'], $compression <= $limit, 'sp16.13330.2017/7.1.3',
            '|N|\\le\\varphi(\\bar\\lambda)AR_y\\gamma_c, \\bar\\lambda=\\lambda\\sqrt{R_y/E}',
            ['governing_vars' => ['N', 'L', 'I', 'A', 'Ry', 'mu'],
                'slenderness' => $this->clean($slenderness), 'lambda_bar' => $this->clean($lambdaBar),
                'phi' => $this->clean($phi), 'pcr_euler' => $this->clean($euler),
                'capacity' => $this->clean($capacity), 'mu' => $this->clean($element['mu']),
                'yield' => $yield]);
    }

    /** Коэффициент продольного изгиба φ(λ̄) по формуле СП 16.13330 (табличная кривая центрального сжатия). */
    private function bucklingPhi(float $lambdaBar, float $yield, float $elastic): float
    {
        if ($lambdaBar <= 0.4) return 1.0;
        $phi = 1.0 - (0.073 - 5.53 * $yield / $elastic * $lambdaBar) * $lambdaBar * $lambdaBar;
        return $phi > 0.0 ? $phi : 0.0;
    }

    /** Приведённая длина: явная `mu`, имя закрепления `end` или оценка по шарнирам на концах. */
    private function muOf(array $el): float
    {
        $mu = $this->positive($el['mu'] ?? 0.0);
        if ($mu > 0.0) return $mu;
        $end = (string)($el['end'] ?? '');
        if (isset(self::MU[$end])) return self::MU[$end];
        $i = in_array('rz', $el['releases']['i'] ?? [], true);
        $j = in_array('rz', $el['releases']['j'] ?? [], true);
        if ($i && $j) return 1.0;
        if ($i || $j) return 0.7;
        return 1.0;
    }

    /**
     * Первая собственная частота f₁ (Гц) из (K, M) методом обратных итераций. Массы сосредоточенные:
     * `masses` узлов (кг) и `mass`/`rho` стержней; безмассовые степени свободы поворота конденсируются
     * статически (сокращение Гайяна), поэтому матрица масс остаётся положительно определённой.
     */
    private function firstFrequency(array $scene, RitaDenseMatrix $K, array $free, array $elements): ?float
    {
        $ndof = 3 * count($scene['nodes'] ?? []);
        $mass = array_fill(0, $ndof, 0.0);
        foreach ($elements as $element) {
            $m = $element['mass'] > 0.0 ? $element['mass'] : $element['rho'] * $element['A'] * $element['L'];
            if ($m <= 0.0) continue;
            foreach ([0, 1] as $a) {
                $mass[3 * $element['i'] + $a] += $m / 2.0;
                $mass[3 * $element['j'] + $a] += $m / 2.0;
            }
        }
        $nodeMass = is_array($scene['masses'] ?? null) ? $scene['masses'] : [];
        foreach ($nodeMass as $node => $m) {
            $node = (int)$node;
            $value = $this->positive($m);
            if (!isset($mass[3 * $node]) || $value <= 0.0) continue;
            $mass[3 * $node] += $value;
            $mass[3 * $node + 1] += $value;
        }

        $dynamic = [];
        $static = [];
        foreach ($free as $d) {
            if (($mass[$d] ?? 0.0) > 0.0) $dynamic[] = $d; else $static[] = $d;
        }
        if ($dynamic === []) return null;

        $Kdd = $K->subarray($dynamic);
        // K в Н/мм, масса в кг: 1 Н/мм = 1000 Н/м, поэтому ω² = 1000·K/M, а диагональ масс делится на 1000.
        $Mdd = RitaDenseMatrix::diagonal(array_map(fn(int $d): float => $mass[$d] / self::GRAVITY, $dynamic));
        if ($static !== []) {
            $Kss = $K->subarray($static);
            $factor = $Kss->cholesky();
            if (!$factor['ok']) return null;
            $columns = [];
            foreach ($dynamic as $col => $dcol) {
                $rhs = [];
                foreach ($static as $row => $srow) $rhs[$row] = $K->get($srow, $dcol);
                $solution = RitaDenseMatrix::choleskySolve($factor['L'], $rhs);
                $columns[$col] = $solution;
            }
            foreach ($dynamic as $a => $da) {
                foreach ($dynamic as $b => $db) {
                    $sum = 0.0;
                    foreach ($static as $pos => $srow) $sum += $K->get($da, $srow) * $columns[$b][$pos];
                    $Kdd->set($a, $b, $Kdd->get($a, $b) - $sum);
                }
            }
        }

        $result = RitaDenseMatrix::firstFrequency($Kdd, $Mdd);
        return $result['ok'] ? (float)$result['frequency'] : null;
    }

    /** Единая запись проверки предельного состояния (ai-engineer/15, раздел 1). */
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
     * Вектор гравитации сцены в мм/с²: число — вниз по −y, пара `[gx, gy]` — как есть. Нет поля — гравитации
     * нет, собственный вес не собирается.
     * @return ?array{0:float,1:float}
     */
    private function gravityVector(array $scene): ?array
    {
        $g = $scene['gravity'] ?? null;
        if ($g === null) return null;
        if (is_array($g)) return [(float)($g[0] ?? 0.0), (float)($g[1] ?? 0.0)];
        return [0.0, -(float)$g];
    }

    /**
     * Коэффициент сдвига Тимошенко Φ = 12·E·I/(G·As·L²). `G` и `As` не заданы или не положительны — 0,
     * и стержень считается точной балкой Эйлера — Бернулли.
     */
    private function shearFactor(array $el, float $E, float $I, float $L): float
    {
        $G = (float)($el['G'] ?? 0.0);
        $As = (float)($el['As'] ?? 0.0);
        if ($G <= 0.0 || $As <= 0.0) return 0.0;
        return 12.0 * $E * $I / ($G * $As * $L * $L);
    }

    /**
     * Распределённая нагрузка собственного веса в местных осях: `[p по x, q по y]` в Н/мм.
     * `rho` не задана — нули; `rho` есть, а гравитации нет — `null` (отказ `gravity`).
     * @return ?array{0:float,1:float}
     */
    private function selfWeight(array $el, ?array $gravity, float $A, float $c, float $s): ?array
    {
        $rho = (float)($el['rho'] ?? 0.0);
        if ($rho <= 0.0) return [0.0, 0.0];
        if ($gravity === null) return null;
        $wx = $rho * $A * $gravity[0] / self::GRAVITY;
        $wy = $rho * $A * $gravity[1] / self::GRAVITY;
        return [$wx * $c + $wy * $s, -$wx * $s + $wy * $c];
    }

    /** Локальная матрица жёсткости 6×6 (балка Тимошенко): [ux_i, uy_i, rz_i, ux_j, uy_j, rz_j]. */
    private function localStiffness(float $E, float $A, float $I, float $L, float $phi): array
    {
        $ea = $E * $A / $L;
        $l2 = $L * $L;
        $l3 = $l2 * $L;
        $den = 1.0 + $phi;
        $a = 12.0 * $E * $I / ($den * $l3);
        $b = 6.0 * $E * $I / ($den * $l2);
        $c = (4.0 + $phi) * $E * $I / ($den * $L);
        $d = (2.0 - $phi) * $E * $I / ($den * $L);
        return [
            [$ea, 0.0, 0.0, -$ea, 0.0, 0.0],
            [0.0, $a, $b, 0.0, -$a, $b],
            [0.0, $b, $c, 0.0, -$b, $d],
            [-$ea, 0.0, 0.0, $ea, 0.0, 0.0],
            [0.0, -$a, -$b, 0.0, $a, -$b],
            [0.0, $b, $d, 0.0, -$b, $c],
        ];
    }

    /** Индексы освобождённых локальных степеней свободы: i → 0..2, j → 3..5. */
    private function releasedIndices(array $releases): array
    {
        $indices = [];
        foreach (['i' => 0, 'j' => 3] as $end => $base) {
            foreach ($releases[$end] ?? [] as $dof) {
                $k = array_search((string)$dof, self::DOF, true);
                if ($k !== false) $indices[] = $base + $k;
            }
        }
        $indices = array_values(array_unique($indices));
        sort($indices);
        return $indices;
    }

    /** Статическая конденсация: K_ab − K_ar·K_rb/K_rr, затем освобождённая строка и столбец — нули. */
    private function condense(array &$k, array $released, ?array &$f = null): void
    {
        $n = count($k);
        foreach ($released as $r) {
            $pivot = $k[$r][$r];
            if (abs($pivot) < 1e-30) continue;
            if ($f !== null) {
                $fr = $f[$r];
                for ($a = 0; $a < $n; $a++) {
                    if ($a !== $r) $f[$a] -= $k[$a][$r] * $fr / $pivot;
                }
                $f[$r] = 0.0;
            }
            for ($a = 0; $a < $n; $a++) {
                if ($a === $r) continue;
                for ($b = 0; $b < $n; $b++) {
                    if ($b === $r) continue;
                    $k[$a][$b] -= $k[$a][$r] * $k[$r][$b] / $pivot;
                }
            }
            for ($a = 0; $a < $n; $a++) {
                $k[$r][$a] = 0.0;
                $k[$a][$r] = 0.0;
            }
        }
    }

    /**
     * Эквивалентные узловые силы равномерной нагрузки по местным осям: осевая `p` и поперечная `q` (Н/мм).
     * Поперечная даёт узловые силы q·L/2 и моменты ±q·L²/12, осевая — только силы p·L/2.
     */
    private function distributedLoad(float $p, float $q, float $L): array
    {
        $px = $p * $L / 2.0;
        $py = $q * $L / 2.0;
        $m = $q * $L * $L / 12.0;
        return [$px, $py, $m, $px, $py, -$m];
    }

    /** Переход глобальные → локальные: u_l = c·ux + s·uy, v_l = −s·ux + c·uy, θ_l = rz. */
    private function transform(float $c, float $s): array
    {
        $block = [[$c, $s, 0.0], [-$s, $c, 0.0], [0.0, 0.0, 1.0]];
        $T = array_fill(0, 6, array_fill(0, 6, 0.0));
        for ($i = 0; $i < 3; $i++) {
            for ($j = 0; $j < 3; $j++) {
                $T[$i][$j] = $block[$i][$j];
                $T[3 + $i][3 + $j] = $block[$i][$j];
            }
        }
        return $T;
    }

    private function transpose(array $m): array
    {
        $n = count($m);
        $out = array_fill(0, $n, array_fill(0, $n, 0.0));
        for ($i = 0; $i < $n; $i++) for ($j = 0; $j < $n; $j++) $out[$j][$i] = $m[$i][$j];
        return $out;
    }

    private function matMul(array $a, array $b): array
    {
        $n = count($a);
        $p = count($b[0] ?? []);
        $out = array_fill(0, $n, array_fill(0, $p, 0.0));
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $p; $j++) {
                $sum = 0.0;
                for ($k = 0; $k < $n; $k++) $sum += $a[$i][$k] * $b[$k][$j];
                $out[$i][$j] = $sum;
            }
        }
        return $out;
    }

    private function matVec(array $m, array $v): array
    {
        $out = [];
        foreach ($m as $row) {
            $sum = 0.0;
            foreach ($row as $k => $value) $sum += $value * $v[$k];
            $out[] = $sum;
        }
        return $out;
    }

    /**
     * Холецкий перенесён в общее ядро `RitaDenseMatrix`: глобальная матрица хранится плоским массивом,
     * а детектор механизма (безразмерный порог от нормы своей строки) живёт рядом с разложением.
     */
    private function clean(float $value): float
    {
        return abs($value) < 1e-12 ? 0.0 : $value;
    }

    /** Неотрицательное число входа: мусор и отрицательные значения дают запасное значение. */
    private function positive(mixed $value, float $fallback = 0.0): float
    {
        if (!is_numeric($value)) return $fallback;
        $number = (float)$value;
        return $number > 0.0 ? $number : $fallback;
    }

    private function fail(string $error): array
    {
        return ['ok' => false, 'mechanism' => null, 'displacements' => [], 'reactions' => [], 'forces' => [],
            'max_moment' => 0.0, 'max_deflection' => 0.0, 'error' => $error];
    }
}
