<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/**
 * Стык: группа болтов в плоскости стыка под пространственной силой и моментом и произвольный контур углового
 * сварного шва (ai-engineer/15, раздел 3а). Единицы строго мм, Н, Н·мм, МПа.
 *
 * Плоскость стыка — YZ, нормаль — ось X. Приведённые к центру группы нагрузки: отрыв `Fx` (Н), сдвиг `Qy`, `Qz` (Н),
 * крутящий момент в плоскости стыка `Mx` и опрокидывающие моменты `My`, `Mz` (Н·мм). Сцена — блок `bolt_group`
 * (`bolts` — координаты `[y, z]`, `loads`, `bolt`, `chi`, `friction`, `friction_planes`, `slip_factor`,
 * `shear_mode`, `limits`, `required_safety`) и/или блок `weld` (`segments` — отрезки контура `y1, z1, y2, z2` с
 * катетом `leg`, `leg`, `steel_group`, `thickness`, `process`, `beta_f`, `Rwf`, `gamma_c`, `closed`, `crater`).
 *
 * Группа болтов. Центр тяжести `(ȳ, z̄)`; для болта `k`:
 *   Q_k = sqrt( (Qy/m − Mx·(z_k−z̄)/Σr²)² + (Qz/m + Mx·(y_k−ȳ)/Σr²)² );
 *   N_k = Fx/m + Mz·(y_k−ȳ)/Σ(y−ȳ)² + My·(z_k−z̄)/Σ(z−z̄)².
 * Требуемая затяжка нераскрытия и несдвига:
 *   F_зат = max( seal_factor·(1−χ)·N_max, slip_factor·Q_max/(μ·i) ),
 * а расчётное напряжение стержня (со скручиванием при затяжке): σ = (twist_factor·F_зат + χ·N_max)/A_s.
 * Площадь по резьбе `A_s` и предел текучести берутся из картины мира (`rita_eng_thread_area`, `rita_eng_bolt_class`)
 * либо задаются сценой; коэффициент трения — из `rita_eng_friction`; коэффициенты `seal_factor`, `twist_factor`,
 * `slip_factor`, `chi_default` — из `rita_eng_joint_factor`. Нормативными числами код не распоряжается.
 *
 * Контур шва. Каждый отрезок длиной `l_s` с расчётной толщиной `β_f·k_f` даёт площадь; центр тяжести, осевые и
 * полярный моменты инерции считаются интегрированием по отрезкам. В каждой вершине контура:
 *   τ_Σ = sqrt( (Fx/A_w + Mz·(y−ȳ_w)/I_wz + My·(z−z̄_w)/I_wy)²
 *             + (Qy/A_w − Mx·(z−z̄_w)/J_w)² + (Qz/A_w + Mx·(y−ȳ_w)/J_w)² ) ≤ R_wf·γ_c.
 * Незамкнутый конец теряет кратер `crater_leg_factor·k_f`. `β_f` — из `rita_eng_weld_factor`, `R_wf` — из
 * `rita_eng_weld_resistance` (по группе стали и толщине).
 *
 * Отказы — кодом: `input`, `bolts`, `bolt.section`, `bolt.area`, `bolt.yield`, `bolt.class`, `bolt.designation`,
 * `bolt.factor`, `bolt.chi`, `bolt.friction`, `bolt.shear_mode`, `bolt.limit`, `segments`, `weld.section`,
 * `weld.process`, `weld.group`, `weld.gamma_c`, `calculation`.
 */
final class RitaJointSolver
{
    private const TOL = 1e-9;

    /** @var array<string,mixed>|null справочники картины мира */
    private ?array $data = null;
    private string $dataGen = '';

    public function __construct(private RitaMemory $mem) {}

    /**
     * @param array{bolt_group?:array,weld?:array} $scene
     * @return array{ok:bool,error:?string,bolt_group:?array,weld:?array}
     */
    public function solve(array $scene): array
    {
        try {
            $hasBolt = is_array($scene['bolt_group'] ?? null);
            $hasWeld = is_array($scene['weld'] ?? null);
            if (!$hasBolt && !$hasWeld) return ['ok' => false, 'error' => 'input', 'bolt_group' => null, 'weld' => null];

            $out = ['ok' => true, 'error' => null, 'bolt_group' => null, 'weld' => null];
            if ($hasBolt) {
                $out['bolt_group'] = $this->boltGroup($scene['bolt_group']);
                if (!$out['bolt_group']['ok']) { $out['ok'] = false; $out['error'] ??= $out['bolt_group']['error']; }
            }
            if ($hasWeld) {
                $out['weld'] = $this->weldContour($scene['weld']);
                if (!$out['weld']['ok']) { $out['ok'] = false; $out['error'] ??= $out['weld']['error']; }
            }
            return $out;
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => 'calculation', 'bolt_group' => null, 'weld' => null];
        }
    }

    // ─────────────────────────────── Группа болтов ───────────────────────────────

    /** @return array<string,mixed> */
    private function boltGroup(array $g): array
    {
        try { return $this->runBoltGroup($g); }
        catch (\Throwable $e) { return $this->boltFail('calculation'); }
    }

    /** @return array<string,mixed> */
    private function runBoltGroup(array $g): array
    {
        $raw = $g['bolts'] ?? null;
        if (!is_array($raw) || $raw === []) return $this->boltFail('bolts');
        $coords = [];
        foreach ($raw as $b) {
            if (!is_array($b) || count($b) < 2 || !is_numeric($b[0]) || !is_numeric($b[1])) return $this->boltFail('bolts');
            $coords[] = [(float)$b[0], (float)$b[1]];
        }
        $m = count($coords);

        [$fx, $qy, $qz, $mx, $my, $mz] = $this->loads($g['loads'] ?? []);

        $ybar = 0.0; $zbar = 0.0;
        foreach ($coords as $c) { $ybar += $c[0]; $zbar += $c[1]; }
        $ybar /= $m; $zbar /= $m;

        $r2 = 0.0; $y2 = 0.0; $z2 = 0.0;
        foreach ($coords as $c) {
            $dy = $c[0] - $ybar; $dz = $c[1] - $zbar;
            $r2 += $dy * $dy + $dz * $dz; $y2 += $dy * $dy; $z2 += $dz * $dz;
        }
        if (abs($mx) > self::TOL && $r2 <= self::TOL) return $this->boltFail('bolt.section');
        if (abs($mz) > self::TOL && $y2 <= self::TOL) return $this->boltFail('bolt.section');
        if (abs($my) > self::TOL && $z2 <= self::TOL) return $this->boltFail('bolt.section');

        $perBolt = [];
        $qmax = 0.0; $qIndex = 0;
        $nmax = 0.0; $nIndex = 0;
        foreach ($coords as $k => $c) {
            $dy = $c[0] - $ybar; $dz = $c[1] - $zbar;
            $ty = $qy / $m - ($r2 > self::TOL ? $mx * $dz / $r2 : 0.0);
            $tz = $qz / $m + ($r2 > self::TOL ? $mx * $dy / $r2 : 0.0);
            $qk = sqrt($ty * $ty + $tz * $tz);
            $nk = $fx / $m + ($y2 > self::TOL ? $mz * $dy / $y2 : 0.0) + ($z2 > self::TOL ? $my * $dz / $z2 : 0.0);
            $perBolt[] = ['y' => $c[0], 'z' => $c[1], 'shear' => $qk, 'tension' => $nk];
            if ($qk > $qmax) { $qmax = $qk; $qIndex = $k; }
            if ($nk > $nmax) { $nmax = $nk; $nIndex = $k; }
        }
        if ($nmax < 0.0) { $nmax = 0.0; $nIndex = 0; }

        $bolt = is_array($g['bolt'] ?? null) ? $g['bolt'] : [];
        $area = (float)($bolt['area'] ?? 0.0);
        $designation = (string)($bolt['designation'] ?? '');
        if ($area <= 0.0 && $designation !== '') {
            $area = $this->threadArea($designation);
            if ($area <= 0.0) return $this->boltFail('bolt.designation');
        }
        $class = (string)($bolt['class'] ?? '');
        $yield = (float)($bolt['yield'] ?? 0.0);
        if ($yield <= 0.0 && $class !== '') {
            $yield = $this->boltYield($class);
            if ($yield <= 0.0) return $this->boltFail('bolt.class');
        }
        if ($area <= 0.0) return $this->boltFail('bolt.area');
        if ($yield <= 0.0) return $this->boltFail('bolt.yield');

        $chi = array_key_exists('chi', $g) ? (float)$g['chi'] : $this->factor('chi_default');
        if ($chi < 0.0 || $chi >= 1.0) return $this->boltFail('bolt.chi');
        $seal = array_key_exists('seal_factor', $g) ? (float)$g['seal_factor'] : $this->factor('seal_factor');
        $twist = array_key_exists('twist_factor', $g) ? (float)$g['twist_factor'] : $this->factor('twist_factor');
        $slip = array_key_exists('slip_factor', $g) ? (float)$g['slip_factor'] : $this->factor('slip_factor');
        if ($seal <= 0.0 || $twist <= 0.0 || $slip <= 0.0) return $this->boltFail('bolt.factor');

        $shearMode = (string)($g['shear_mode'] ?? 'friction');
        if ($shearMode !== 'friction' && $shearMode !== 'bearing') return $this->boltFail('bolt.shear_mode');

        $planes = (int)($g['friction_planes'] ?? 1);
        if ($planes < 1) return $this->boltFail('bolt.friction_planes');

        $friction = is_array($g['friction'] ?? null) ? $g['friction'] : [];
        $mu = (float)($friction['mu'] ?? 0.0);
        if ($mu <= 0.0) {
            $mu = $this->frictionMu(
                (string)($friction['joint_kind'] ?? 'bolt'),
                (string)($friction['surface'] ?? 'steel'),
                (string)($friction['condition'] ?? 'dry')
            );
        }

        $preload = $seal * (1.0 - $chi) * $nmax;
        if ($shearMode === 'friction') {
            if ($mu <= 0.0) return $this->boltFail('bolt.friction');
            $preload = max($preload, $slip * $qmax / ($mu * $planes));
        }
        $sigma = ($twist * $preload + $chi * $nmax) / $area;

        $required = (float)($g['required_safety'] ?? 0.0);
        $allowable = $required > 0.0 ? $yield / $required : $yield;
        $safety = $sigma > self::TOL ? $allowable / $sigma : null;

        $checks = [];
        $checks[] = $this->checkItem('bolt_tension', 'bolt_tension', 'bolt_group', $sigma, $allowable, $safety, $required,
            $sigma <= $allowable, 'iso898-1',
            '\\sigma = (f_t F_{pre} + \\chi N_{max}) / A_s',
            ['governing_vars' => ['F_pre', 'N_max', 'A_s', 'sigma']]);

        $shearStress = null;
        if ($shearMode === 'bearing') {
            $shearStress = $qmax / $area;
            $shearLimit = (float)($g['limits']['shear'] ?? 0.0);
            if ($shearLimit <= 0.0) return $this->boltFail('bolt.limit');
            $checks[] = $this->checkItem('bolt_shear', 'bolt_shear', 'bolt_group', $shearStress, $shearLimit,
                $shearStress > self::TOL ? $shearLimit / $shearStress : null, 1.0, $shearStress <= $shearLimit,
                'iso898-1', '\\tau = Q_{max} / A_s', ['governing_vars' => ['Q_max', 'A_s']]);
        }

        return [
            'ok' => true,
            'count' => $m,
            'centroid' => [$ybar, $zbar],
            'r2_sum' => $r2,
            'y2_sum' => $y2,
            'z2_sum' => $z2,
            'bolts' => $perBolt,
            'max_shear' => ['index' => $qIndex, 'value' => $qmax],
            'max_tension' => ['index' => $nIndex, 'value' => $nmax],
            'area_s' => $area,
            'bolt_class' => $class !== '' ? $class : null,
            'yield' => $yield,
            'allowable' => $allowable,
            'preload' => $preload,
            'sigma' => $sigma,
            'safety' => $safety,
            'shear_stress' => $shearStress,
            'mu' => $mu > 0.0 ? $mu : null,
            'checks' => $checks,
            'error' => null,
        ];
    }

    // ─────────────────────────────── Контур шва ───────────────────────────────

    /** @return array<string,mixed> */
    private function weldContour(array $w): array
    {
        try { return $this->runWeld($w); }
        catch (\Throwable $e) { return $this->weldFail('calculation'); }
    }

    /** @return array<string,mixed> */
    private function runWeld(array $w): array
    {
        $raw = $w['segments'] ?? null;
        if (!is_array($raw) || $raw === []) return $this->weldFail('segments');

        $defaultLeg = (float)($w['leg'] ?? 0.0);
        $betaF = (float)($w['beta_f'] ?? 0.0);
        $process = (string)($w['process'] ?? 'manual_arc');
        if ($betaF <= 0.0) {
            $betaF = $this->weldBeta($process, 'fillet');
            if ($betaF <= 0.0) return $this->weldFail('weld.process');
        }

        $rwf = (float)($w['Rwf'] ?? 0.0);
        if ($rwf <= 0.0) {
            $group = (string)($w['steel_group'] ?? '');
            $thickness = (float)($w['thickness'] ?? 0.0);
            if ($group === '' || $thickness <= 0.0) return $this->weldFail('weld.group');
            $rwf = $this->weldResistance($group, $thickness);
            if ($rwf <= 0.0) return $this->weldFail('weld.group');
        }
        $gammaC = (float)($w['gamma_c'] ?? 1.0);
        if ($gammaC <= 0.0) return $this->weldFail('weld.gamma_c');

        $segs = [];
        foreach ($raw as $s) {
            if (!is_array($s)) return $this->weldFail('segments');
            $leg = (float)($s['leg'] ?? $defaultLeg);
            if ($leg <= 0.0) return $this->weldFail('segments');
            $y1 = (float)($s['y1'] ?? 0.0); $z1 = (float)($s['z1'] ?? 0.0);
            $y2 = (float)($s['y2'] ?? 0.0); $z2 = (float)($s['z2'] ?? 0.0);
            $length = hypot($y2 - $y1, $z2 - $z1);
            if ($length <= self::TOL) return $this->weldFail('segments');
            $segs[] = ['y1' => $y1, 'z1' => $z1, 'y2' => $y2, 'z2' => $z2, 'leg' => $leg,
                'L' => $length, 't0' => 0.0, 't1' => 1.0, 'throat' => $betaF * $leg];
        }

        $closed = array_key_exists('closed', $w) ? (bool)$w['closed'] : $this->isClosed($segs);
        $crater = 0.0;
        if (!$closed) {
            $explicit = (float)($w['crater'] ?? 0.0);
            $crater = $explicit > 0.0 ? $explicit : $this->craterLength($segs[0]['leg']);
            $segs[0]['t0'] = min(1.0, $crater / $segs[0]['L']);
            $last = count($segs) - 1;
            $lastCrater = $explicit > 0.0 ? $explicit : $this->craterLength($segs[$last]['leg']);
            $segs[$last]['t1'] = max(0.0, 1.0 - $lastCrater / $segs[$last]['L']);
        }

        $aw = 0.0; $qy = 0.0; $qz = 0.0; $iy0 = 0.0; $iz0 = 0.0; $length = 0.0;
        foreach ($segs as $s) {
            if ($s['t1'] <= $s['t0'] + self::TOL) continue;
            $i = $this->segmentIntegrals($s);
            $aw += $s['throat'] * $i['L'];
            $qy += $s['throat'] * $i['Sy'];
            $qz += $s['throat'] * $i['Sz'];
            $iy0 += $s['throat'] * $i['Syy'];
            $iz0 += $s['throat'] * $i['Szz'];
            $length += $i['L'];
        }
        if ($aw <= self::TOL) return $this->weldFail('weld.section');

        $ybar = $qy / $aw; $zbar = $qz / $aw;
        $iwy = $iz0 - 2.0 * $zbar * $qz + $zbar * $zbar * $aw;
        $iwz = $iy0 - 2.0 * $ybar * $qy + $ybar * $ybar * $aw;
        $jw = $iwy + $iwz;

        [$fx, $qyLoad, $qzLoad, $mx, $my, $mz] = $this->loads($w['loads'] ?? []);
        if ($iwz <= self::TOL && abs($mz) > self::TOL) return $this->weldFail('weld.section');
        if ($iwy <= self::TOL && abs($my) > self::TOL) return $this->weldFail('weld.section');
        if ($jw <= self::TOL && abs($mx) > self::TOL) return $this->weldFail('weld.section');

        $points = [];
        $maxStress = 0.0; $maxY = 0.0; $maxZ = 0.0;
        foreach ($segs as $s) {
            foreach ([[$s['y1'], $s['z1']], [$s['y2'], $s['z2']]] as $p) {
                $dy = $p[0] - $ybar; $dz = $p[1] - $zbar;
                $t1 = $fx / $aw
                    + ($iwz > self::TOL ? $mz * $dy / $iwz : 0.0)
                    + ($iwy > self::TOL ? $my * $dz / $iwy : 0.0);
                $t2 = $qyLoad / $aw - ($jw > self::TOL ? $mx * $dz / $jw : 0.0);
                $t3 = $qzLoad / $aw + ($jw > self::TOL ? $mx * $dy / $jw : 0.0);
                $stress = sqrt($t1 * $t1 + $t2 * $t2 + $t3 * $t3);
                $points[] = ['y' => $p[0], 'z' => $p[1], 'stress' => $stress];
                if ($stress > $maxStress) { $maxStress = $stress; $maxY = $p[0]; $maxZ = $p[1]; }
            }
        }

        $limit = $rwf * $gammaC;
        $safety = $maxStress > self::TOL ? $limit / $maxStress : null;
        $checks = [];
        $checks[] = $this->checkItem('weld_shear', 'weld_shear', 'weld', $maxStress, $limit, $safety, 1.0,
            $maxStress <= $limit, 'sp16.13330.2017',
            '\\tau_\\Sigma \\le R_{wf} \\gamma_c',
            ['governing_vars' => ['Fx', 'Qy', 'Qz', 'Mx', 'My', 'Mz', 'A_w']]);

        return [
            'ok' => true,
            'area' => $aw,
            'centroid' => [$ybar, $zbar],
            'I_wy' => $iwy,
            'I_wz' => $iwz,
            'J_w' => $jw,
            'length' => $length,
            'leg' => $segs[0]['leg'],
            'throat' => $segs[0]['throat'],
            'beta_f' => $betaF,
            'Rwf' => $rwf,
            'gamma_c' => $gammaC,
            'crater' => $crater,
            'closed' => $closed,
            'points' => $points,
            'max_stress' => $maxStress,
            'safety' => $safety,
            'checks' => $checks,
            'error' => null,
        ];
    }

    /**
     * Интегралы по отрезку на участке [t0, t1]: длина, первые и вторые моменты координат.
     * @param array{y1:float,z1:float,y2:float,z2:float,L:float,t0:float,t1:float} $s
     * @return array{L:float,Sy:float,Sz:float,Syy:float,Szz:float}
     */
    private function segmentIntegrals(array $s): array
    {
        $dy = $s['y2'] - $s['y1']; $dz = $s['z2'] - $s['z1'];
        $t0 = $s['t0']; $t1 = $s['t1'];
        $dt = $t1 - $t0;
        $d2 = $t1 * $t1 - $t0 * $t0;
        $d3 = $t1 * $t1 * $t1 - $t0 * $t0 * $t0;
        $sy = $s['y1'] * $dt + $dy * $d2 / 2.0;
        $sz = $s['z1'] * $dt + $dz * $d2 / 2.0;
        $syy = $s['y1'] * $s['y1'] * $dt + $s['y1'] * $dy * $d2 + $dy * $dy * $d3 / 3.0;
        $szz = $s['z1'] * $s['z1'] * $dt + $s['z1'] * $dz * $d2 + $dz * $dz * $d3 / 3.0;
        return ['L' => $s['L'] * $dt, 'Sy' => $s['L'] * $sy, 'Sz' => $s['L'] * $sz,
            'Syy' => $s['L'] * $syy, 'Szz' => $s['L'] * $szz];
    }

    /** Контур замкнут: каждая вершина — общий конец двух отрезков (встречается чётно). */
    private function isClosed(array $segs): bool
    {
        $count = [];
        foreach ($segs as $s) {
            foreach ([[$s['y1'], $s['z1']], [$s['y2'], $s['z2']]] as $p) {
                $key = round($p[0], 6) . ':' . round($p[1], 6);
                $count[$key] = ($count[$key] ?? 0) + 1;
            }
        }
        foreach ($count as $n) if ($n % 2 !== 0) return false;
        return true;
    }

    // ─────────────────────────────── Общее ───────────────────────────────

    /** @return array{0:float,1:float,2:float,3:float,4:float,5:float} Fx, Qy, Qz, Mx, My, Mz */
    private function loads(mixed $loads): array
    {
        $l = is_array($loads) ? $loads : [];
        return [
            (float)($l['Fx'] ?? 0.0), (float)($l['Qy'] ?? 0.0), (float)($l['Qz'] ?? 0.0),
            (float)($l['Mx'] ?? 0.0), (float)($l['My'] ?? 0.0), (float)($l['Mz'] ?? 0.0),
        ];
    }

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

    // ─────────────────────────────── Картина мира ───────────────────────────────

    /** @return array<string,mixed> */
    private function data(): array
    {
        $tables = ['rita_eng_bolt_class', 'rita_eng_thread_area', 'rita_eng_weld_resistance',
            'rita_eng_weld_factor', 'rita_eng_friction', 'rita_eng_joint_factor'];
        $gen = '';
        foreach ($tables as $t) $gen .= $this->mem->tableGen($t) . '|';
        if ($this->data !== null && $this->dataGen === $gen) return $this->data;

        $factor = [];
        foreach ($this->mem->rows('SELECT factor_kind, value FROM rita_eng_joint_factor WHERE verified = 1') as $r)
            $factor[(string)$r['factor_kind']] = (float)$r['value'];

        $boltClass = [];
        foreach ($this->mem->rows('SELECT class_name, yield_mpa FROM rita_eng_bolt_class WHERE verified = 1') as $r)
            $boltClass[(string)$r['class_name']] = (float)$r['yield_mpa'];

        $thread = [];
        foreach ($this->mem->rows('SELECT designation, area_s_mm2 FROM rita_eng_thread_area WHERE verified = 1') as $r)
            $thread[(string)$r['designation']] = (float)$r['area_s_mm2'];

        $weldRes = [];
        foreach ($this->mem->rows('SELECT steel_group, thickness_min, thickness_max, Rwf_mpa FROM rita_eng_weld_resistance '
            . 'WHERE verified = 1 ORDER BY thickness_min ASC') as $r)
            $weldRes[] = ['group' => (string)$r['steel_group'], 'min' => (float)$r['thickness_min'],
                'max' => (float)$r['thickness_max'], 'Rwf' => (float)$r['Rwf_mpa']];

        $weldFac = [];
        foreach ($this->mem->rows('SELECT process, weld_kind, beta_f FROM rita_eng_weld_factor WHERE verified = 1') as $r)
            $weldFac[(string)$r['process'] . '/' . (string)$r['weld_kind']] = (float)$r['beta_f'];

        $friction = [];
        foreach ($this->mem->rows('SELECT joint_kind, surface, condition, mu_typ FROM rita_eng_friction WHERE verified = 1') as $r)
            $friction[(string)$r['joint_kind'] . '/' . (string)$r['surface'] . '/' . (string)$r['condition']] = (float)$r['mu_typ'];

        $this->data = ['factor' => $factor, 'boltClass' => $boltClass, 'thread' => $thread,
            'weldRes' => $weldRes, 'weldFac' => $weldFac, 'friction' => $friction];
        $this->dataGen = $gen;
        return $this->data;
    }

    private function factor(string $kind): float { return $this->data()['factor'][$kind] ?? 0.0; }
    private function boltYield(string $class): float { return $this->data()['boltClass'][$class] ?? 0.0; }
    private function threadArea(string $designation): float { return $this->data()['thread'][$designation] ?? 0.0; }
    private function weldBeta(string $process, string $kind): float { return $this->data()['weldFac'][$process . '/' . $kind] ?? 0.0; }

    private function frictionMu(string $jointKind, string $surface, string $condition): float
    {
        return $this->data()['friction'][$jointKind . '/' . $surface . '/' . $condition] ?? 0.0;
    }

    private function weldResistance(string $group, float $thickness): float
    {
        foreach ($this->data()['weldRes'] as $r)
            if ($r['group'] === $group && $thickness >= $r['min'] - self::TOL && $thickness <= $r['max'] + self::TOL)
                return $r['Rwf'];
        return 0.0;
    }

    private function craterLength(float $leg): float
    {
        $factor = $this->factor('crater_leg_factor');
        return $factor > 0.0 ? $factor * $leg : 0.0;
    }

    private function boltFail(string $error): array
    {
        return ['ok' => false, 'count' => 0, 'centroid' => [0.0, 0.0], 'r2_sum' => 0.0, 'y2_sum' => 0.0,
            'z2_sum' => 0.0, 'bolts' => [], 'max_shear' => ['index' => 0, 'value' => 0.0],
            'max_tension' => ['index' => 0, 'value' => 0.0], 'area_s' => 0.0, 'bolt_class' => null, 'yield' => 0.0,
            'allowable' => 0.0, 'preload' => 0.0, 'sigma' => 0.0, 'safety' => null, 'shear_stress' => null,
            'mu' => null, 'checks' => [], 'error' => $error];
    }

    private function weldFail(string $error): array
    {
        return ['ok' => false, 'area' => 0.0, 'centroid' => [0.0, 0.0], 'I_wy' => 0.0, 'I_wz' => 0.0, 'J_w' => 0.0,
            'length' => 0.0, 'leg' => 0.0, 'throat' => 0.0, 'beta_f' => 0.0, 'Rwf' => 0.0, 'gamma_c' => 0.0,
            'crater' => 0.0, 'closed' => false, 'points' => [], 'max_stress' => 0.0, 'safety' => null,
            'checks' => [], 'error' => $error];
    }
}
