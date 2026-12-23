<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/**
 * Пространственная стержневая рама методом перемещений (МКЭ): стержень в пространстве с растяжением,
 * кручением и изгибом в двух плоскостях. Степени свободы узла — ux, uy, uz, rx, ry, rz; единицы строго
 * мм, Н, МПа (E·A — Н, E·I — Н·мм², G·J — Н·мм²).
 *
 * Локальная матрица 12×12 (балка Тимошенко): осевая EA/L, кручение GJ/L и два блока изгиба 4×4
 * (v–rz с EI_z и w–ry с EI_y). Задан сдвиг (`Asy`, `Asz` — площади сдвига в мм²), тогда блоки делятся на
 * (1 + Φ), Φy = 12·E·I_z/(G·Asy·L²), Φz = 12·E·I_y/(G·Asz·L²); не задан — Φ = 0 и остаётся точная балка
 * Эйлера — Бернулли. Собственный вес собирается при плотности `rho` (кг/мм³) и гравитации сцены `gravity`
 * (мм/с², число — вниз по −y): нагрузка ρ·A·g/1000 по местным осям переходит в узловые силы. Множитель
 * 1000 переводит кг·мм/с² в Н. Равномерная нагрузка по местным осям — `q` (ось y) и `qz` (ось z) в Н/мм.
 *
 * Ось x идёт по стержню, ось y лежит в плоскости XY (у вертикального стержня берётся глобальная Y и
 * ортогонализуется), ось z дополняет правую тройку — вырождения направляющих косинусов нет.
 *
 * Шарнир на конце стержня — статическая конденсация освобождённой степени свободы (вместе с эквивалентной
 * нагрузкой) до трансформации, как у плоской рамы.
 *
 * Сборка в глобальную матрицу, плотный Холецкий с детектором механизма: диагональ не больше 1e-12 от нормы
 * своей строки до исключения — механизм, ответ не считается, возвращается узел и незакреплённая степень свободы.
 * Сравнение безразмерное: перенос и поворот имеют разные единицы, общий максимум матрицы не годится (L-236).
 */
final class RitaFrame3DSolver
{
    private const DOF = ['ux', 'uy', 'uz', 'rx', 'ry', 'rz'];

    /** 1 Н = 1000 кг·мм/с²; собственный вес собирается в Н/мм из ρ·A·g, где g в мм/с². */
    private const GRAVITY = 1000.0;

    public function __construct(private RitaMemory $mem) {}

    /**
     * @param array{nodes:array,elements:array,supports:array,loads:array,gravity?:mixed} $scene
     * @return array{ok:bool,mechanism:?array,displacements:array,reactions:array,forces:array,error:?string}
     */
    public function solve(array $scene): array
    {
        $nodes = array_values($scene['nodes'] ?? []);
        $n = count($nodes);
        if ($n === 0) return $this->fail('no_nodes');

        $gravity = $this->gravityVector($scene);
        $ndof = 6 * $n;
        $K = array_fill(0, $ndof, array_fill(0, $ndof, 0.0));
        $F = array_fill(0, $ndof, 0.0);
        $elements = [];

        foreach (array_values($scene['elements'] ?? []) as $el) {
            $i = (int)($el['i'] ?? -1);
            $j = (int)($el['j'] ?? -1);
            if (!isset($nodes[$i], $nodes[$j]) || $i === $j) return $this->fail('element.nodes');
            $dx = (float)$nodes[$j][0] - (float)$nodes[$i][0];
            $dy = (float)$nodes[$j][1] - (float)$nodes[$i][1];
            $dz = (float)$nodes[$j][2] - (float)$nodes[$i][2];
            $L = sqrt($dx * $dx + $dy * $dy + $dz * $dz);
            if ($L <= 0.0) return $this->fail('element.length');
            $E = (float)($el['E'] ?? 0.0);
            $G = (float)($el['G'] ?? 0.0);
            $A = (float)($el['A'] ?? 0.0);
            $Iy = (float)($el['Iy'] ?? 0.0);
            $Iz = (float)($el['Iz'] ?? 0.0);
            $J = (float)($el['J'] ?? 0.0);
            if ($E <= 0.0 || $G <= 0.0 || $A <= 0.0 || $Iy <= 0.0 || $Iz <= 0.0 || $J <= 0.0) {
                return $this->fail('element.section');
            }

            $axes = $this->directions($dx, $dy, $dz, $L);
            $phis = $this->shearFactors($el, $E, $G, $Iy, $Iz, $L);
            $kl = $this->localStiffness($E, $G, $A, $Iy, $Iz, $J, $L, $phis[0], $phis[1]);
            $weight = $this->selfWeight($el, $gravity, $A, $axes);
            if ($weight === null) return $this->fail('gravity');
            $load = $this->distributedLoad(
                (float)($el['q'] ?? 0.0) + $weight[1],
                (float)($el['qz'] ?? 0.0) + $weight[2],
                $L
            );
            $fl = $load['f'];

            $this->condense($kl, $this->releasedIndices($el['releases'] ?? []), $fl);
            $T = $this->transform($axes);
            $kg = $this->matMul($this->transpose($T), $this->matMul($kl, $T));
            $map = [];
            for ($k = 0; $k < 6; $k++) $map[] = 6 * $i + $k;
            for ($k = 0; $k < 6; $k++) $map[] = 6 * $j + $k;
            for ($a = 0; $a < 12; $a++) {
                for ($b = 0; $b < 12; $b++) $K[$map[$a]][$map[$b]] += $kg[$a][$b];
            }
            $fg = $this->matVec($this->transpose($T), $fl);
            for ($a = 0; $a < 12; $a++) $F[$map[$a]] += $fg[$a];
            $elements[] = ['i' => $i, 'j' => $j, 'L' => $L, 'q' => $load['q'], 'qz' => $load['qz'],
                'T' => $T, 'k' => $kl, 'f' => $fl, 'map' => $map];
        }

        foreach ($scene['loads'] ?? [] as $load) {
            $node = (int)($load['node'] ?? -1);
            if (!isset($nodes[$node])) return $this->fail('load.node');
            $F[6 * $node] += (float)($load['fx'] ?? 0.0);
            $F[6 * $node + 1] += (float)($load['fy'] ?? 0.0);
            $F[6 * $node + 2] += (float)($load['fz'] ?? 0.0);
            $F[6 * $node + 3] += (float)($load['mx'] ?? 0.0);
            $F[6 * $node + 4] += (float)($load['my'] ?? 0.0);
            $F[6 * $node + 5] += (float)($load['mz'] ?? 0.0);
        }

        $fixed = array_fill(0, $ndof, false);
        foreach ($scene['supports'] ?? [] as $support) {
            $node = (int)($support['node'] ?? -1);
            if (!isset($nodes[$node])) return $this->fail('support.node');
            foreach ($support['fix'] ?? [] as $dof) {
                $k = array_search((string)$dof, self::DOF, true);
                if ($k === false) return $this->fail('support.dof');
                $fixed[6 * $node + $k] = true;
            }
        }

        $free = [];
        for ($d = 0; $d < $ndof; $d++) if (!$fixed[$d]) $free[] = $d;

        $U = array_fill(0, $ndof, 0.0);
        $mechanism = null;

        // Степень свободы без жёсткости и без нагрузки ни на что не влияет; с нагрузкой — механизм. Порог — от нормы
        // своей строки, а не от общего максимума: величины строк разной размерности.
        $solve = [];
        foreach ($free as $d) {
            $row = 0.0;
            foreach ($free as $e) $row = max($row, abs($K[$d][$e]));
            if ($row <= 1e-12 * max(1.0, abs($K[$d][$d]))) {
                if (abs($F[$d]) > 0.0) {
                    $mechanism = ['node' => intdiv($d, 6), 'dof' => self::DOF[$d % 6]];
                    break;
                }
                continue;
            }
            $solve[] = $d;
        }

        if ($mechanism === null && $solve !== []) {
            $m = count($solve);
            $Kff = array_fill(0, $m, array_fill(0, $m, 0.0));
            $ff = array_fill(0, $m, 0.0);
            for ($a = 0; $a < $m; $a++) {
                $ff[$a] = $F[$solve[$a]];
                for ($b = 0; $b < $m; $b++) $Kff[$a][$b] = $K[$solve[$a]][$solve[$b]];
            }
            [$Lmat, $bad] = $this->cholesky($Kff);
            if ($bad !== null) {
                $d = $solve[$bad];
                $mechanism = ['node' => intdiv($d, 6), 'dof' => self::DOF[$d % 6]];
            } else {
                $uf = $this->choleskySolve($Lmat, $ff);
                for ($a = 0; $a < $m; $a++) $U[$solve[$a]] = $uf[$a];
            }
        }

        $displacements = [];
        for ($node = 0; $node < $n; $node++) {
            $row = [];
            for ($k = 0; $k < 6; $k++) $row[] = $this->clean($U[6 * $node + $k]);
            $displacements[] = $row;
        }

        if ($mechanism !== null) {
            return ['ok' => false, 'mechanism' => $mechanism, 'displacements' => $displacements,
                'reactions' => array_fill(0, $n, [0.0, 0.0, 0.0, 0.0, 0.0, 0.0]), 'forces' => [], 'error' => null];
        }

        // Реакция — невязка K·u − F в закреплённых степенях свободы.
        $reactions = array_fill(0, $n, [0.0, 0.0, 0.0, 0.0, 0.0, 0.0]);
        for ($d = 0; $d < $ndof; $d++) {
            if (!$fixed[$d]) continue;
            $r = -$F[$d];
            for ($e = 0; $e < $ndof; $e++) $r += $K[$d][$e] * $U[$e];
            $reactions[intdiv($d, 6)][$d % 6] = $this->clean($r);
        }

        $forces = [];
        foreach ($elements as $element) {
            $d = [];
            foreach ($element['map'] as $g) $d[] = $U[$g];
            $dl = $this->matVec($element['T'], $d);
            $fl = $this->matVec($element['k'], $dl);
            for ($a = 0; $a < 12; $a++) $fl[$a] -= $element['f'][$a];
            $nAxial = $fl[6];
            $torsion = $fl[9];
            $my0 = -$fl[4];
            $my2 = $fl[10];
            $mz0 = -$fl[5];
            $mz2 = $fl[11];
            $L = $element['L'];
            $myMid = ($my0 + $my2) / 2.0 - $element['qz'] * $L * $L / 8.0;
            $mzMid = ($mz0 + $mz2) / 2.0 - $element['q'] * $L * $L / 8.0;
            $forces[] = [
                'N' => [$this->clean($nAxial), $this->clean($nAxial), $this->clean($nAxial)],
                'My' => [$this->clean($my0), $this->clean($myMid), $this->clean($my2)],
                'Mz' => [$this->clean($mz0), $this->clean($mzMid), $this->clean($mz2)],
                'T' => [$this->clean($torsion), $this->clean($torsion), $this->clean($torsion)],
            ];
        }

        return ['ok' => true, 'mechanism' => null, 'displacements' => $displacements,
            'reactions' => $reactions, 'forces' => $forces, 'error' => null];
    }

    /**
     * Вектор гравитации сцены в мм/с²: число — вниз по −y, тройка `[gx, gy, gz]` — как есть. Нет поля —
     * гравитации нет, собственный вес не собирается.
     * @return ?array{0:float,1:float,2:float}
     */
    private function gravityVector(array $scene): ?array
    {
        $g = $scene['gravity'] ?? null;
        if ($g === null) return null;
        if (is_array($g)) return [(float)($g[0] ?? 0.0), (float)($g[1] ?? 0.0), (float)($g[2] ?? 0.0)];
        return [0.0, -(float)$g, 0.0];
    }

    /**
     * Коэффициенты сдвига Тимошенко `[Φy, Φz]`: Φy = 12·E·I_z/(G·Asy·L²), Φz = 12·E·I_y/(G·Asz·L²).
     * `Asy`/`Asz` не заданы или не положительны — 0, стержень считается точной балкой Эйлера — Бернулли.
     * @return array{0:float,1:float}
     */
    private function shearFactors(array $el, float $E, float $G, float $Iy, float $Iz, float $L): array
    {
        $Asy = (float)($el['Asy'] ?? 0.0);
        $Asz = (float)($el['Asz'] ?? 0.0);
        $l2 = $L * $L;
        $phiy = ($Asy > 0.0) ? 12.0 * $E * $Iz / ($G * $Asy * $l2) : 0.0;
        $phiz = ($Asz > 0.0) ? 12.0 * $E * $Iy / ($G * $Asz * $l2) : 0.0;
        return [$phiy, $phiz];
    }

    /**
     * Распределённая нагрузка собственного веса в местных осях: `[p по x, q по y, r по z]` в Н/мм.
     * `rho` не задана — нули; `rho` есть, а гравитации нет — `null` (отказ `gravity`).
     * @param array{0:array,1:array,2:array} $axes
     * @return ?array{0:float,1:float,2:float}
     */
    private function selfWeight(array $el, ?array $gravity, float $A, array $axes): ?array
    {
        $rho = (float)($el['rho'] ?? 0.0);
        if ($rho <= 0.0) return [0.0, 0.0, 0.0];
        if ($gravity === null) return null;
        $w = [];
        for ($k = 0; $k < 3; $k++) $w[$k] = $rho * $A * $gravity[$k] / self::GRAVITY;
        $local = [];
        foreach ($axes as $axis) {
            $local[] = $w[0] * $axis[0] + $w[1] * $axis[1] + $w[2] * $axis[2];
        }
        return [$local[0], $local[1], $local[2]];
    }

    /**
     * Эквивалентные узловые силы равномерной нагрузки по местным осям: поперечные `q` (ось y) и `r` (ось z),
     * Н/мм. Каждая даёт узловые силы q·L/2 и моменты ±q·L²/12 противоположного знака на концах.
     * @return array{f:array,q:float,qz:float}
     */
    private function distributedLoad(float $q, float $r, float $L): array
    {
        $f = array_fill(0, 12, 0.0);
        $f[1] = $q * $L / 2.0;
        $f[2] = $r * $L / 2.0;
        $f[4] = -$r * $L * $L / 12.0;
        $f[5] = $q * $L * $L / 12.0;
        $f[7] = $q * $L / 2.0;
        $f[8] = $r * $L / 2.0;
        $f[10] = $r * $L * $L / 12.0;
        $f[11] = -$q * $L * $L / 12.0;
        return ['f' => $f, 'q' => $q, 'qz' => $r];
    }

    /** Индексы освобождённых локальных степеней свободы: i → 0..5, j → 6..11. */
    private function releasedIndices(array $releases): array
    {
        $indices = [];
        foreach (['i' => 0, 'j' => 6] as $end => $base) {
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
     * Локальная матрица жёсткости 12×12 (балка Тимошенко):
     * [u_i, v_i, w_i, rx_i, ry_i, rz_i, u_j, v_j, w_j, rx_j, ry_j, rz_j].
     */
    private function localStiffness(float $E, float $G, float $A, float $Iy, float $Iz, float $J, float $L, float $phiy, float $phiz): array
    {
        $k = array_fill(0, 12, array_fill(0, 12, 0.0));
        $ea = $E * $A / $L;
        $gj = $G * $J / $L;
        $l2 = $L * $L;
        $l3 = $l2 * $L;
        $dy = 1.0 + $phiz;
        $dz = 1.0 + $phiy;
        $az = 12.0 * $E * $Iz / ($dz * $l3);
        $bz = 6.0 * $E * $Iz / ($dz * $l2);
        $cz = (4.0 + $phiy) * $E * $Iz / ($dz * $L);
        $ddz = (2.0 - $phiy) * $E * $Iz / ($dz * $L);
        $ay = 12.0 * $E * $Iy / ($dy * $l3);
        $by = 6.0 * $E * $Iy / ($dy * $l2);
        $cy = (4.0 + $phiz) * $E * $Iy / ($dy * $L);
        $ddy = (2.0 - $phiz) * $E * $Iy / ($dy * $L);

        $this->set($k, 0, 0, $ea);
        $this->set($k, 6, 6, $ea);
        $this->set($k, 0, 6, -$ea);

        $this->set($k, 3, 3, $gj);
        $this->set($k, 9, 9, $gj);
        $this->set($k, 3, 9, -$gj);

        $this->set($k, 1, 1, $az);
        $this->set($k, 1, 5, $bz);
        $this->set($k, 1, 7, -$az);
        $this->set($k, 1, 11, $bz);
        $this->set($k, 5, 5, $cz);
        $this->set($k, 5, 7, -$bz);
        $this->set($k, 5, 11, $ddz);
        $this->set($k, 7, 7, $az);
        $this->set($k, 7, 11, -$bz);
        $this->set($k, 11, 11, $cz);

        $this->set($k, 2, 2, $ay);
        $this->set($k, 2, 4, -$by);
        $this->set($k, 2, 8, -$ay);
        $this->set($k, 2, 10, -$by);
        $this->set($k, 4, 4, $cy);
        $this->set($k, 4, 8, $by);
        $this->set($k, 4, 10, $ddy);
        $this->set($k, 8, 8, $ay);
        $this->set($k, 8, 10, $by);
        $this->set($k, 10, 10, $cy);

        return $k;
    }

    private function set(array &$k, int $a, int $b, float $value): void
    {
        $k[$a][$b] = $value;
        $k[$b][$a] = $value;
    }

    /**
     * Направляющие косинусы: x — по стержню, y — в плоскости XY, z — правая тройка.
     * У вертикального стержня y строится от глобальной Y и ортогонализуется к x — вырождения нет.
     * @return array{0:array,1:array,2:array}
     */
    private function directions(float $dx, float $dy, float $dz, float $L): array
    {
        $x = [$dx / $L, $dy / $L, $dz / $L];
        $h = sqrt($dx * $dx + $dy * $dy);
        if ($h > 1e-9 * $L) {
            $y = [-$dy / $h, $dx / $h, 0.0];
        } else {
            $dot = $x[1];
            $y = [-$dot * $x[0], 1.0 - $dot * $x[1], -$dot * $x[2]];
            $len = sqrt($y[0] * $y[0] + $y[1] * $y[1] + $y[2] * $y[2]);
            $y = [$y[0] / $len, $y[1] / $len, $y[2] / $len];
        }
        $z = [
            $x[1] * $y[2] - $x[2] * $y[1],
            $x[2] * $y[0] - $x[0] * $y[2],
            $x[0] * $y[1] - $x[1] * $y[0],
        ];
        return [$x, $y, $z];
    }

    /** Переход глобальные → локальные: u_l = R·u_g для переносов и поворотов. */
    private function transform(array $axes): array
    {
        $T = array_fill(0, 12, array_fill(0, 12, 0.0));
        for ($block = 0; $block < 4; $block++) {
            for ($a = 0; $a < 3; $a++) {
                for ($b = 0; $b < 3; $b++) {
                    $T[3 * $block + $a][3 * $block + $b] = $axes[$a][$b];
                }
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
     * Холецкий K = L·Lᵀ. Диагональ меньше или равна 1e-12 от нормы своей строки до исключения — механизм:
     * возвращается индекс негодной степени свободы, деления на ноль нет. Норма строки хранится заранее и
     * сравнивается со своей диагональю безразмерно, а не с общим максимумом матрицы.
     * @return array{0:?array,1:?int}
     */
    private function cholesky(array $K): array
    {
        $n = count($K);
        $rowNorm = [];
        for ($i = 0; $i < $n; $i++) {
            $norm = 0.0;
            for ($j = 0; $j < $n; $j++) $norm = max($norm, abs($K[$i][$j]));
            $rowNorm[$i] = $norm;
        }
        $L = array_fill(0, $n, array_fill(0, $n, 0.0));
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j <= $i; $j++) {
                $sum = $K[$i][$j];
                for ($k = 0; $k < $j; $k++) $sum -= $L[$i][$k] * $L[$j][$k];
                if ($i === $j) {
                    if ($sum <= 1e-12 * max(1.0, $rowNorm[$i])) return [null, $i];
                    $L[$i][$i] = sqrt($sum);
                } else {
                    if ($L[$j][$j] == 0.0) return [null, $j];
                    $L[$i][$j] = $sum / $L[$j][$j];
                }
            }
        }
        return [$L, null];
    }

    private function choleskySolve(array $L, array $b): array
    {
        $n = count($b);
        $y = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            $sum = $b[$i];
            for ($k = 0; $k < $i; $k++) $sum -= $L[$i][$k] * $y[$k];
            $y[$i] = $sum / $L[$i][$i];
        }
        $x = array_fill(0, $n, 0.0);
        for ($i = $n - 1; $i >= 0; $i--) {
            $sum = $y[$i];
            for ($k = $i + 1; $k < $n; $k++) $sum -= $L[$k][$i] * $x[$k];
            $x[$i] = $sum / $L[$i][$i];
        }
        return $x;
    }

    private function clean(float $value): float
    {
        return abs($value) < 1e-12 ? 0.0 : $value;
    }

    private function fail(string $error): array
    {
        return ['ok' => false, 'mechanism' => null, 'displacements' => [], 'reactions' => [], 'forces' => [],
            'error' => $error];
    }
}
