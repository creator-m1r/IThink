<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/**
 * Сосуд и аппарат: цилиндрическая обечайка, днища, наружное давление (вакуум) с кольцами жёсткости и укрепление
 * отверстий штуцеров по ГОСТ 34233.1 / 34233.2 / 34233.3 (ai-engineer/15, раздел 3б). Единицы строго мм, МПа, Н.
 *
 * Обечайка под внутренним избыточным давлением `p` (внутренний диаметр `D`, допускаемое напряжение `[σ]`):
 *   s_r = p·D / (2·φ·[σ] − p);          s = s_r + c1 + c2 + c3;
 *   [p] = 2·φ·[σ]·(s − c) / (D + (s − c)).
 * `φ` — коэффициент прочности сварного шва (из `rita_eng_vessel_factor` по способу контроля), прибавки `c1` —
 * коррозия за срок службы (скорость из `rita_eng_vessel_factor`), `c2` — минусовой допуск проката, `c3` —
 * технологическая. Допускаемое напряжение берётся из сцены `sigma` либо из материала: [σ] = min(σ_в/n_в, σ_т/n_т),
 * запасы `n_т`, `n_в` — из `rita_eng_vessel_stress` (числами код не распоряжается).
 *
 * Днище (эллиптическое, отбортованное, полусферическое): радиус кривизны в вершине `R` — из высоты выпуклой части
 * `R = D²/(4·H)` при заданной `H`, иначе из `rita_eng_vessel_factor` (`head_coefficient` как доля диаметра), для
 * полусферы `R = D/2`:
 *   s_r = p·R / (2·φ·[σ] − 0,5·p);      [p] = 2·φ·[σ]·(s − c) / (R + 0,5·(s − c)).
 * Коническое днище (`kind` начинается с `con`) — по полууглу при вершине `α` (сцена `alpha`/`half_angle` в градусах,
 * иначе `cone_half_angle` из `rita_eng_vessel_stability`):
 *   s_r = p·D / (2·φ·[σ]·cos α − p);    [p] = 2·φ·[σ]·cos α·(s − c) / (D + (s − c)).
 *
 * Наружное давление (вакуум). Обечайка между кольцами жёсткости шагом `l`:
 *   p_проч = 2·φ·[σ]·(s − c) / (D + (s − c));   (предел по прочности)
 *   p_упр  = K_у·E·((s − c)/D)²·((s − c)/l_эф);  l_эф = min(l, K_l·D);   (устойчивость в пределах упругости)
 *   [p]нар = p_проч / sqrt(1 + (p_проч/p_упр)²).
 * `K_у`, `K_l` — из `rita_eng_vessel_stability`; `E` — из сцены или материала. Если вакуум не проходит, решатель
 * называет необходимое число промежуточных колец жёсткости `rings_required`.
 *
 * Укрепление отверстия штуцера (ГОСТ 34233.3). Диаметр, не требующий укрепления, `d_0 = K_n·sqrt(D·(s − c))`;
 * при `d > d_0` площадь ослабления `A_отв = d·s_r` компенсируется избытком металла обечайки в зоне шириной
 * `b = sqrt(D·(s − c))`, избытком стенки штуцера и накладным кольцом (из сцены):
 *   A_об + 2·h_ш·(s_ш − c_ш − s_ш,r) + A_накл ≥ A_отв.
 *
 * Отказы — кодом: `input`, `shell.D`, `shell.p`, `shell.sigma`, `shell.phi`, `shell.c`, `shell.s`,
 * `head.D`, `head.p`, `head.sigma`, `head.kind`, `head.s`, `vacuum.p`, `vacuum.length`, `vacuum.s`, `vacuum.E`,
 * `nozzle.d`, `nozzle.s`, `nozzle.length`, `nozzle.sigma`, `calculation`.
 */
final class RitaShellVesselSolver
{
    private const TOL = 1e-9;

    /** @var array<string,mixed>|null справочники картины мира */
    private ?array $data = null;
    private string $dataGen = '';

    public function __construct(private RitaMemory $mem) {}

    /**
     * @param array{shell?:array,head?:array,vacuum?:array,nozzles?:array} $scene
     * @return array{ok:bool,error:?string,shell:?array,head:?array,vacuum:?array,nozzles:?array,checks:array}
     */
    public function solve(array $scene): array
    {
        try {
            $hasShell = is_array($scene['shell'] ?? null);
            $hasHead = is_array($scene['head'] ?? null);
            $hasVacuum = is_array($scene['vacuum'] ?? null);
            $hasNozzles = is_array($scene['nozzles'] ?? null);
            if (!$hasShell && !$hasHead && !$hasVacuum && !$hasNozzles) {
                return $this->fail('input');
            }

            $out = ['ok' => true, 'error' => null, 'shell' => null, 'head' => null, 'vacuum' => null, 'nozzles' => null, 'checks' => []];
            $ctx = [];

            if ($hasShell) {
                $out['shell'] = $this->shell($scene['shell']);
                if (!$out['shell']['ok']) $this->mark($out, $out['shell']['error']);
                else $ctx = $out['shell'];
            }
            if ($hasHead) {
                $out['head'] = $this->head($scene['head'], $ctx);
                if (!$out['head']['ok']) $this->mark($out, $out['head']['error']);
            }
            if ($hasVacuum) {
                $out['vacuum'] = $this->vacuum($scene['vacuum'], $ctx);
                if (!$out['vacuum']['ok']) $this->mark($out, $out['vacuum']['error']);
            }
            if ($hasNozzles) {
                $out['nozzles'] = $this->nozzles($scene['nozzles'], $ctx);
                if ($out['nozzles'] === []) $this->mark($out, 'nozzle.d');
                else foreach ($out['nozzles'] as $n) if (!$n['ok']) { $this->mark($out, $n['error']); break; }
            }

            foreach (['shell', 'head', 'vacuum'] as $k)
                if (is_array($out[$k]) && $out[$k]['ok']) foreach ($out[$k]['checks'] as $c) $out['checks'][] = $c;
            if (is_array($out['nozzles'])) foreach ($out['nozzles'] as $n) foreach ($n['checks'] as $c) $out['checks'][] = $c;

            return $out;
        } catch (\Throwable $e) {
            return $this->fail('calculation');
        }
    }

    /** @param array<string,mixed> $out */
    private function mark(array &$out, ?string $error): void
    {
        $out['ok'] = false;
        $out['error'] ??= $error;
    }

    // ─────────────────────────────── Обечайка ───────────────────────────────

    /** @return array<string,mixed> */
    private function shell(array $g): array
    {
        try { return $this->runShell($g); }
        catch (\Throwable $e) { return $this->shellFail('calculation'); }
    }

    /** @return array<string,mixed> */
    private function runShell(array $g): array
    {
        $D = (float)($g['D'] ?? 0.0);
        if ($D <= 0.0) return $this->shellFail('shell.D');
        $p = (float)($g['p'] ?? 0.0);
        if ($p <= 0.0) return $this->shellFail('shell.p');

        $material = (string)($g['material'] ?? '');
        [$sigma, $E] = $this->allowable($g, $material);
        if ($sigma <= 0.0) return $this->shellFail('shell.sigma');
        $phi = $this->phiOf($g, []);
        if ($phi <= 0.0) return $this->shellFail('shell.phi');

        $c1 = array_key_exists('c1', $g) ? (float)$g['c1'] : $this->corrosion($g, $material);
        $c2 = (float)($g['c2'] ?? 0.0);
        $c3 = (float)($g['c3'] ?? 0.0);
        $c = $c1 + $c2 + $c3;
        if ($c < 0.0) return $this->shellFail('shell.c');

        $sR = $p * $D / (2.0 * $phi * $sigma - $p);
        $s = (float)($g['s'] ?? 0.0);
        $s = $s > 0.0 ? $s : $sR + $c;
        $sEff = $s - $c;
        if ($sEff <= self::TOL) return $this->shellFail('shell.s');

        $pAllow = 2.0 * $phi * $sigma * $sEff / ($D + $sEff);
        $safety = $p > self::TOL ? $pAllow / $p : null;
        $required = (float)($g['required_safety'] ?? 0.0);
        $checks = [$this->checkItem('shell_strength', 'shell_strength', 'shell', $p, $pAllow, $safety, $required,
            $p <= $pAllow, 'gost34233.1-2017',
            's_r = p D / (2 \\varphi [\\sigma] - p)',
            ['governing_vars' => ['p', 'D', 'phi', 'sigma', 's']])];

        return ['ok' => true, 'D' => $D, 'p' => $p, 'phi' => $phi, 'sigma' => $sigma, 'E' => $E,
            'material' => $material, 'c1' => $c1, 'c2' => $c2, 'c3' => $c3, 'c' => $c, 's_r' => $sR, 's' => $s,
            's_eff' => $sEff, 'p_allow' => $pAllow, 'safety' => $safety, 'standard' => 'gost34233.1-2017',
            'checks' => $checks, 'error' => null];
    }

    // ─────────────────────────────── Днище ───────────────────────────────

    /** @return array<string,mixed> */
    private function head(array $h, array $ctx): array
    {
        try { return $this->runHead($h, $ctx); }
        catch (\Throwable $e) { return $this->headFail('calculation'); }
    }

    /** @return array<string,mixed> */
    private function runHead(array $h, array $ctx): array
    {
        $kind = (string)($h['kind'] ?? 'elliptic_2_1');
        $D = (float)($h['D'] ?? $ctx['D'] ?? 0.0);
        if ($D <= 0.0) return $this->headFail('head.D');
        $p = (float)($h['p'] ?? $ctx['p'] ?? 0.0);
        if ($p <= 0.0) return $this->headFail('head.p');

        $material = (string)($h['material'] ?? $ctx['material'] ?? '');
        $sigma = $this->sigmaOf($h, $material, $ctx);
        if ($sigma <= 0.0) return $this->headFail('head.sigma');
        $phi = $this->phiOf($h, $ctx);
        if ($phi <= 0.0) return $this->headFail('head.sigma');

        $c = $this->cOf($h, $ctx);
        $isCone = str_starts_with($kind, 'con');
        $alpha = 0.0;
        $cosA = 1.0;
        if ($isCone) {
            $alpha = $this->coneHalfAngle($h, $kind);
            if ($alpha <= 0.0 || $alpha >= 90.0) return $this->headFail('head.kind');
            $cosA = cos(deg2rad($alpha));
            if ($cosA <= self::TOL) return $this->headFail('head.kind');
            $denom = 2.0 * $phi * $sigma * $cosA - $p;
            if ($denom <= self::TOL) return $this->headFail('head.s');
            $R = $D / (2.0 * $cosA);
            $sR = $p * $D / $denom;
        } else {
            $R = $this->headRadius($h, $kind, $D);
            if ($R <= 0.0) return $this->headFail('head.kind');
            $sR = $p * $R / (2.0 * $phi * $sigma - 0.5 * $p);
        }
        $s = (float)($h['s'] ?? 0.0);
        $s = $s > 0.0 ? $s : $sR + $c;
        $sEff = $s - $c;
        if ($sEff <= self::TOL) return $this->headFail('head.s');

        $pAllow = $isCone
            ? 2.0 * $phi * $sigma * $cosA * $sEff / ($D + $sEff)
            : 2.0 * $phi * $sigma * $sEff / ($R + 0.5 * $sEff);
        $safety = $p > self::TOL ? $pAllow / $p : null;
        $checks = [$this->checkItem('head_strength', 'head_strength', 'head', $p, $pAllow, $safety,
            (float)($h['required_safety'] ?? 0.0), $p <= $pAllow, 'gost34233.2-2017',
            $isCone ? 's_r = p D / (2 \\varphi [\\sigma] \\cos \\alpha - p)'
                    : 's_r = p R / (2 \\varphi [\\sigma] - 0.5 p)',
            ['governing_vars' => $isCone ? ['p', 'D', 'alpha', 'phi', 'sigma'] : ['p', 'D', 'R', 'phi', 'sigma']])];

        return ['ok' => true, 'kind' => $kind, 'D' => $D, 'p' => $p, 'phi' => $phi, 'sigma' => $sigma,
            'R' => $R, 'K' => $R / $D, 'conical' => $isCone, 'alpha' => $alpha, 'cos_alpha' => $cosA,
            'c' => $c, 's_r' => $sR, 's' => $s, 's_eff' => $sEff, 'p_allow' => $pAllow,
            'safety' => $safety, 'standard' => 'gost34233.2-2017', 'checks' => $checks, 'error' => null];
    }

    /** Полуугол при вершине конического днища, градусы: сцена `alpha`/`half_angle`, иначе справочник. */
    private function coneHalfAngle(array $h, string $kind): float
    {
        $alpha = (float)($h['alpha'] ?? $h['half_angle'] ?? 0.0);
        if ($alpha > 0.0) return $alpha;
        $f = $this->factor('cone_half_angle', $kind);
        if ($f <= 0.0) $f = $this->factor('cone_half_angle', 'conical');
        return $f;
    }

    /** Радиус кривизны в вершине: по высоте выпуклой части, полусфера — D/2, иначе доля диаметра из справочника. */
    private function headRadius(array $h, string $kind, float $D): float
    {
        $H = (float)($h['height'] ?? 0.0);
        if ($H > 0.0) return $D * $D / (4.0 * $H);
        if ($kind === 'hemispherical') return $D / 2.0;
        $f = $this->factor('head_coefficient', $kind);
        return $f > 0.0 ? $f * $D : 0.0;
    }

    // ─────────────────────────────── Вакуум ───────────────────────────────

    /** @return array<string,mixed> */
    private function vacuum(array $v, array $ctx): array
    {
        try { return $this->runVacuum($v, $ctx); }
        catch (\Throwable $e) { return $this->vacuumFail('calculation'); }
    }

    /** @return array<string,mixed> */
    private function runVacuum(array $v, array $ctx): array
    {
        $pExt = (float)($v['p'] ?? $v['p_ext'] ?? 0.0);
        if ($pExt <= 0.0) return $this->vacuumFail('vacuum.p');
        $D = (float)($v['D'] ?? $ctx['D'] ?? 0.0);
        if ($D <= 0.0) return $this->vacuumFail('vacuum.p');
        $length = (float)($v['length'] ?? 0.0);
        if ($length <= 0.0) return $this->vacuumFail('vacuum.length');

        $material = (string)($v['material'] ?? $ctx['material'] ?? '');
        $sigma = $this->sigmaOf($v, $material, $ctx);
        if ($sigma <= 0.0) return $this->vacuumFail('vacuum.p');
        $phi = $this->phiOf($v, $ctx);
        if ($phi <= 0.0) return $this->vacuumFail('vacuum.p');

        $E = (float)($v['E'] ?? 0.0);
        if ($E <= 0.0) $E = (float)($ctx['E'] ?? 0.0);
        if ($E <= 0.0 && $material !== '') $E = (float)($this->material($material)['E'] ?? 0.0);
        if ($E <= 0.0) return $this->vacuumFail('vacuum.E');

        $c = $this->cOf($v, $ctx);
        $s = (float)($v['s'] ?? 0.0);
        $s = $s > 0.0 ? $s : (float)($ctx['s'] ?? 0.0);
        $sEff = $s - $c;
        if ($sEff <= self::TOL) return $this->vacuumFail('vacuum.s');

        $rings = (int)($v['rings']['count'] ?? 0);
        if ($rings < 0) return $this->vacuumFail('vacuum.length');
        $given = (float)($v['rings']['spacing'] ?? 0.0);
        $l = $given > 0.0 ? $given : ($rings > 0 ? $length / ($rings + 1.0) : $length);
        if ($l <= 0.0) return $this->vacuumFail('vacuum.length');

        [$pPro, $pE, $pAllow, $lEff] = $this->externalPressure($sEff, $D, $l, $E, $phi, $sigma);
        $safety = $pExt > self::TOL ? $pAllow / $pExt : null;
        $ringsRequired = $this->ringsRequired($pExt, $pPro, $sEff, $D, $length, $E);

        $checks = [$this->checkItem('shell_external', 'shell_external', 'vacuum', $pExt, $pAllow, $safety,
            (float)($v['required_safety'] ?? 0.0), $pExt <= $pAllow, 'gost34233.1-2017',
            '[p] = p_{proch} / \\sqrt{1 + (p_{proch}/p_{upr})^2}',
            ['governing_vars' => ['p', 'D', 's', 'l', 'E', 'p_pro', 'p_e']])];

        return ['ok' => true, 'D' => $D, 's_eff' => $sEff, 'length' => $length, 'l' => $l, 'l_eff' => $lEff,
            'E' => $E, 'phi' => $phi, 'sigma' => $sigma, 'p_pro' => $pPro, 'p_e' => $pE, 'p_allow' => $pAllow,
            'p_ext' => $pExt, 'safety' => $safety, 'rings' => $rings, 'rings_required' => $ringsRequired,
            'standard' => 'gost34233.1-2017', 'checks' => $checks, 'error' => null];
    }

    /**
     * Прочность и устойчивость обечайки при наружном давлении, шаг между кольцами `l`.
     * @return array{0:float,1:float,2:float,3:float} p_pro, p_e, [p], l_eff
     */
    private function externalPressure(float $sEff, float $D, float $l, float $E, float $phi, float $sigma): array
    {
        $pPro = 2.0 * $phi * $sigma * $sEff / ($D + $sEff);
        $kL = $this->factor('length_over_d_max', 'smooth_shell');
        $lEff = $kL > 0.0 ? min($l, $kL * $D) : $l;
        $kc = $this->factor('buckling_coefficient', 'smooth_shell');
        $ratio = $sEff / $D;
        $pE = $kc * $E * $ratio * $ratio * ($sEff / $lEff);
        if ($pE <= self::TOL) return [$pPro, 0.0, 0.0, $lEff];
        $pAllow = $pPro / sqrt(1.0 + ($pPro / $pE) * ($pPro / $pE));
        return [$pPro, $pE, $pAllow, $lEff];
    }

    /** Наименьшее число промежуточных колец, при котором [p]нар ≥ p_ext; -1 — прочность не держит сама по себе. */
    private function ringsRequired(float $pExt, float $pPro, float $sEff, float $D, float $length, float $E): int
    {
        if ($pExt >= $pPro) return -1;
        $need = $pPro / sqrt(($pPro / $pExt) * ($pPro / $pExt) - 1.0);
        $kc = $this->factor('buckling_coefficient', 'smooth_shell');
        $ratio = $sEff / $D;
        if ($kc <= 0.0 || $need <= self::TOL) return -1;
        $lMax = $kc * $E * $ratio * $ratio * $sEff / $need;
        if ($lMax <= self::TOL) return -1;
        $n = (int)ceil($length / $lMax) - 1;
        return $n < 0 ? 0 : $n;
    }

    // ─────────────────────────────── Штуцеры ───────────────────────────────

    /** @return list<array<string,mixed>> */
    private function nozzles(array $list, array $ctx): array
    {
        if (!array_is_list($list)) return [];
        $out = [];
        foreach ($list as $i => $nz) if (is_array($nz)) $out[] = $this->nozzle($nz, $ctx, $i);
        return $out;
    }

    /** @return array<string,mixed> */
    private function nozzle(array $nz, array $ctx, int $index): array
    {
        try { return $this->runNozzle($nz, $ctx, $index); }
        catch (\Throwable $e) { return $this->nozzleFail('calculation', (string)($nz['tag'] ?? 'nozzle_' . $index)); }
    }

    /** @return array<string,mixed> */
    private function runNozzle(array $nz, array $ctx, int $index): array
    {
        $tag = (string)($nz['tag'] ?? ('nozzle_' . $index));
        $d = (float)($nz['d'] ?? 0.0);
        if ($d <= 0.0) return $this->nozzleFail('nozzle.d', $tag);
        $D = (float)($nz['D'] ?? $ctx['D'] ?? 0.0);
        if ($D <= 0.0) return $this->nozzleFail('nozzle.d', $tag);
        $s = (float)($nz['s'] ?? $ctx['s'] ?? 0.0);
        if ($s <= 0.0) return $this->nozzleFail('nozzle.s', $tag);

        $material = (string)($nz['material'] ?? $ctx['material'] ?? '');
        $sigma = $this->sigmaOf($nz, $material, $ctx);
        if ($sigma <= 0.0) return $this->nozzleFail('nozzle.sigma', $tag);
        $phi = $this->phiOf($nz, $ctx);
        if ($phi <= 0.0) return $this->nozzleFail('nozzle.sigma', $tag);
        $p = (float)($nz['p'] ?? $ctx['p'] ?? 0.0);
        if ($p <= 0.0) return $this->nozzleFail('nozzle.sigma', $tag);

        $c = $this->cOf($nz, $ctx);
        $sEff = $s - $c;
        if ($sEff <= self::TOL) return $this->nozzleFail('nozzle.s', $tag);

        $kn = $this->factor('d0_coefficient', 'single_hole');
        if ($kn <= 0.0) return $this->nozzleFail('nozzle.d', $tag);
        $d0 = $kn * sqrt($D * $sEff);
        $sR = $p * $D / (2.0 * $phi * $sigma - $p);
        $zone = sqrt($D * $sEff);
        $needs = $d > $d0;
        $aReq = $needs ? $d * $sR : 0.0;

        $aShell = $aNoz = $aPad = 0.0;
        if ($needs) {
            $aShell = max(0.0, $sEff - $sR) * $zone;
            $len = (float)($nz['length'] ?? 0.0);
            if ($len < 0.0) return $this->nozzleFail('nozzle.length', $tag);
            $sNoz = (float)($nz['s_nozzle'] ?? 0.0);
            if ($sNoz > 0.0 && $len > 0.0) {
                $sNozEff = $sNoz - (float)($nz['c_nozzle'] ?? 0.0);
                $sNozR = $p * $d / (2.0 * $phi * $sigma - $p);
                if ($sNozEff > $sNozR) $aNoz = 2.0 * $len * ($sNozEff - $sNozR);
            }
            if (is_array($nz['pad'] ?? null)) {
                $aPad = (float)($nz['pad']['width'] ?? 0.0) * (float)($nz['pad']['thickness'] ?? 0.0);
                if ($aPad < 0.0) $aPad = 0.0;
            }
        }
        $aHave = $aShell + $aNoz + $aPad;
        $safety = $needs && $aReq > self::TOL ? $aHave / $aReq : null;
        $passed = !$needs || $aHave >= $aReq - self::TOL;

        $checks = [$this->checkItem('nozzle_reinforcement', 'nozzle_reinforcement', $tag, $aReq,
            $needs ? $aHave : $aReq, $safety, 1.0, $passed, 'gost34233.3-2017',
            'A_{ob} + A_{sht} + A_{nakl} \\ge A_{otv}',
            ['governing_vars' => ['d', 'd0', 's', 's_nozzle', 'length']])];

        return ['ok' => true, 'tag' => $tag, 'd' => $d, 'd0' => $d0, 'needs_reinforcement' => $needs,
            's_r' => $sR, 'zone' => $zone, 'A_req' => $aReq, 'A_shell' => $aShell, 'A_nozzle' => $aNoz,
            'A_pad' => $aPad, 'A_have' => $aHave, 'safety' => $safety, 'passed' => $passed,
            'standard' => 'gost34233.3-2017', 'checks' => $checks, 'error' => null];
    }

    // ─────────────────────────────── Общее ───────────────────────────────

    /**
     * Допускаемое напряжение [σ] (МПа) и модуль упругости E (МПа). Сцена: `sigma` и/или `E`; иначе материал.
     * @return array{0:float,1:float}
     */
    private function allowable(array $g, string $material): array
    {
        $sigma = (float)($g['sigma'] ?? 0.0);
        $E = (float)($g['E'] ?? 0.0);
        if ($material === '') return [$sigma, $E];
        $row = $this->material($material);
        if ($row === null) return [$sigma, $E];
        if ($E <= 0.0) $E = $row['E'];
        if ($sigma <= 0.0) {
            $ny = $this->stressSafety($row['category'], 'yield');
            $nu = $this->stressSafety($row['category'], 'ultimate');
            if ($ny > 0.0 && $nu > 0.0) $sigma = min($row['sigma_u'] / $nu, $row['sigma_y'] / $ny);
        }
        return [$sigma, $E];
    }

    /** [σ] по материалу либо сцене с наследованием от обечайки (`ctx`). */
    private function sigmaOf(array $g, string $material, array $ctx): float
    {
        [$sigma] = $this->allowable($g, $material);
        if ($sigma <= 0.0) $sigma = (float)($ctx['sigma'] ?? 0.0);
        return $sigma;
    }

    /** Коэффициент прочности шва: из сцены `phi`, по `weld_control`, иначе наследуется либо по умолчанию. */
    private function phiOf(array $g, array $ctx): float
    {
        if (array_key_exists('phi', $g)) {
            $phi = (float)$g['phi'];
            return ($phi > 0.0 && $phi <= 1.0) ? $phi : 0.0;
        }
        if (array_key_exists('weld_control', $g)) {
            $feature = (string)$g['weld_control'] === 'full' ? 'full_control' : 'sample_control';
            return $this->factor('weld_strength', $feature);
        }
        if (($ctx['phi'] ?? 0.0) > 0.0) return (float)$ctx['phi'];
        return $this->factor('weld_strength', 'sample_control');
    }

    /** Прибавка c1 (коррозия) из скорости и срока службы, мм. */
    private function corrosion(array $g, string $material): float
    {
        $rate = (float)($g['corrosion_rate'] ?? 0.0);
        if ($rate <= 0.0) $rate = $this->corrosionRate($material !== '' ? $this->category($material) : 'carbon_steel');
        return $rate * (float)($g['life_years'] ?? 0.0);
    }

    /** Полная прибавка к толщине по сцене с наследованием от обечайки (`ctx`), мм. */
    private function cOf(array $g, array $ctx): float
    {
        if (array_key_exists('c1', $g) || array_key_exists('c2', $g) || array_key_exists('c3', $g))
            return (float)($g['c1'] ?? 0.0) + (float)($g['c2'] ?? 0.0) + (float)($g['c3'] ?? 0.0);
        if (array_key_exists('c', $g)) return (float)$g['c'];
        return (float)($ctx['c'] ?? 0.0);
    }

    /** Единая запись проверки предельного состояния (ai-engineer/15, раздел 1). */
    private function checkItem(string $id, string $kind, string $target, float $have, float $limit,
        ?float $safety, float $required, bool $passed, string $standard, string $formula, array $extra = []): array
    {
        return array_merge([
            'id' => $id, 'kind' => $kind, 'target_ref' => $target, 'have' => $have, 'limit' => $limit,
            'safety_factor' => $safety, 'required_safety' => $required, 'passed' => $passed,
            'governing_vars' => [], 'standard' => $standard, 'formula_tex' => $formula,
        ], $extra);
    }

    // ─────────────────────────────── Картина мира ───────────────────────────────

    /** @return array<string,mixed> */
    private function data(): array
    {
        $tables = ['rita_eng_vessel_factor', 'rita_eng_vessel_stability', 'rita_eng_vessel_stress',
            'rita_eng_nozzle_factor', 'rita_eng_material'];
        $gen = '';
        foreach ($tables as $t) $gen .= $this->mem->tableGen($t) . '|';
        if ($this->data !== null && $this->dataGen === $gen) return $this->data;

        $factor = [];
        foreach ($this->mem->rows('SELECT factor_kind, feature, value FROM rita_eng_vessel_factor WHERE verified = 1') as $r)
            $factor[(string)$r['factor_kind'] . '/' . (string)$r['feature']] = (float)$r['value'];
        foreach ($this->mem->rows('SELECT factor_kind, feature, value FROM rita_eng_vessel_stability WHERE verified = 1') as $r)
            $factor[(string)$r['factor_kind'] . '/' . (string)$r['feature']] = (float)$r['value'];
        foreach ($this->mem->rows('SELECT factor_kind, feature, value FROM rita_eng_nozzle_factor WHERE verified = 1') as $r)
            $factor[(string)$r['factor_kind'] . '/' . (string)$r['feature']] = (float)$r['value'];

        $stress = [];
        foreach ($this->mem->rows('SELECT material_category, safety_kind, value FROM rita_eng_vessel_stress WHERE verified = 1') as $r)
            $stress[(string)$r['material_category'] . '/' . (string)$r['safety_kind']] = (float)$r['value'];

        $material = [];
        foreach ($this->mem->rows('SELECT id, category, E_pa, sigma_y_pa, sigma_u_pa FROM rita_eng_material WHERE verified = 1') as $r)
            $material[(string)$r['id']] = ['category' => (string)$r['category'], 'E' => (float)$r['E_pa'] / 1.0e6,
                'sigma_y' => (float)$r['sigma_y_pa'] / 1.0e6, 'sigma_u' => (float)$r['sigma_u_pa'] / 1.0e6];

        $this->data = ['factor' => $factor, 'stress' => $stress, 'material' => $material];
        $this->dataGen = $gen;
        return $this->data;
    }

    private function factor(string $kind, string $feature): float
    {
        return $this->data()['factor'][$kind . '/' . $feature] ?? 0.0;
    }

    private function corrosionRate(string $feature): float
    {
        return $this->data()['factor']['corrosion_rate/' . $feature] ?? 0.0;
    }

    private function stressSafety(string $category, string $kind): float
    {
        return $this->data()['stress'][$category . '/' . $kind] ?? 0.0;
    }

    /** @return array{category:string,E:float,sigma_y:float,sigma_u:float}|null */
    private function material(string $id): ?array
    {
        return $this->data()['material'][$id] ?? null;
    }

    private function category(string $id): string
    {
        return $this->material($id)['category'] ?? 'carbon_steel';
    }

    // ─────────────────────────────── Отказы ───────────────────────────────

    /** @return array<string,mixed> */
    private function fail(string $error): array
    {
        return ['ok' => false, 'error' => $error, 'shell' => null, 'head' => null, 'vacuum' => null,
            'nozzles' => null, 'checks' => []];
    }

    /** @return array<string,mixed> */
    private function shellFail(string $error): array
    {
        return ['ok' => false, 'D' => 0.0, 'p' => 0.0, 'phi' => 0.0, 'sigma' => 0.0, 'E' => 0.0, 'material' => '',
            'c1' => 0.0, 'c2' => 0.0, 'c3' => 0.0, 'c' => 0.0, 's_r' => 0.0, 's' => 0.0, 's_eff' => 0.0,
            'p_allow' => 0.0, 'safety' => null, 'standard' => 'gost34233.1-2017', 'checks' => [], 'error' => $error];
    }

    /** @return array<string,mixed> */
    private function headFail(string $error): array
    {
        return ['ok' => false, 'kind' => '', 'D' => 0.0, 'p' => 0.0, 'phi' => 0.0, 'sigma' => 0.0, 'R' => 0.0,
            'K' => 0.0, 'conical' => false, 'alpha' => 0.0, 'cos_alpha' => 0.0, 'c' => 0.0, 's_r' => 0.0, 's' => 0.0,
            's_eff' => 0.0, 'p_allow' => 0.0, 'safety' => null,
            'standard' => 'gost34233.2-2017', 'checks' => [], 'error' => $error];
    }

    /** @return array<string,mixed> */
    private function vacuumFail(string $error): array
    {
        return ['ok' => false, 'D' => 0.0, 's_eff' => 0.0, 'length' => 0.0, 'l' => 0.0, 'l_eff' => 0.0, 'E' => 0.0,
            'phi' => 0.0, 'sigma' => 0.0, 'p_pro' => 0.0, 'p_e' => 0.0, 'p_allow' => 0.0, 'p_ext' => 0.0,
            'safety' => null, 'rings' => 0, 'rings_required' => 0, 'standard' => 'gost34233.1-2017',
            'checks' => [], 'error' => $error];
    }

    /** @return array<string,mixed> */
    private function nozzleFail(string $error, string $tag): array
    {
        return ['ok' => false, 'tag' => $tag, 'd' => 0.0, 'd0' => 0.0, 'needs_reinforcement' => false, 's_r' => 0.0,
            'zone' => 0.0, 'A_req' => 0.0, 'A_shell' => 0.0, 'A_nozzle' => 0.0, 'A_pad' => 0.0, 'A_have' => 0.0,
            'safety' => null, 'passed' => false, 'standard' => 'gost34233.3-2017', 'checks' => [], 'error' => $error];
    }
}
