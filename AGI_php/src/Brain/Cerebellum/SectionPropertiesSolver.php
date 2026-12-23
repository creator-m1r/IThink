<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * Geometric properties of simple cross-sections (mm): area, moments of inertia,
 * section moduli and polar moment for circular sections.
 *
 * Input `['shape'=>'rect','b'=>,'h'=>]`, `['shape'=>'circle','d'=>]`,
 * `['shape'=>'ring','d'=>,'di'=>]`, `['shape'=>'ibeam','h'=>,'b'=>,'tw'=>,'tf'=>]`.
 *
 * rect: A=b·h, Iy=b·h³/12, Iz=h·b³/12, Wy=b·h²/6, Wz=h·b²/6.
 * circle: A=πd²/4, Iy=Iz=πd⁴/64, Wy=Wz=πd³/32, Ip=πd⁴/32.
 * ring: Iy=Iz=π(D⁴−d⁴)/64, Wy=Wz=Iy/(D/2), Ip=2·Iy.
 * ibeam: A=2·b·tf+(h−2tf)·tw, Iy=(b·h³−(b−tw)(h−2tf)³)/12,
 *        Iz=(2·tf·b³+(h−2tf)·tw³)/12, Wy=2·Iy/h, Wz=2·Iz/b.
 *
 * Failures are returned as codes: unknown shape, dimension <= 0, ring di >= d,
 * ibeam flange or web does not fit the overall dimensions.
 */
final class SectionPropertiesSolver
{
    public const FORMAT = 'ithink-section-properties/1';

    private const TOL = 1e-12;

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        return [
            'format' => self::FORMAT,
            'operation' => 'solve',
            'result' => $this->solve($input),
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array{shape:string,b?:float,h?:float,d?:float,di?:float,tw?:float,tf?:float} $section
     * @return array{ok:bool,area:?float,iy:?float,iz:?float,wy:?float,wz:?float,iy_torsion:?float,error:?string}
     */
    public function solve(array $section): array
    {
        try {
            return $this->run($section);
        } catch (\Throwable $e) {
            return $this->fail('calculation');
        }
    }

    private function run(array $section): array
    {
        $shape = (string)($section['shape'] ?? '');
        switch ($shape) {
            case 'rect':
                return $this->rect($section);
            case 'circle':
                return $this->circle($section);
            case 'ring':
                return $this->ring($section);
            case 'ibeam':
                return $this->ibeam($section);
            default:
                return $this->fail('shape');
        }
    }

    private function rect(array $section): array
    {
        $b = (float)($section['b'] ?? 0.0);
        $h = (float)($section['h'] ?? 0.0);
        if ($b <= 0.0) return $this->fail('b');
        if ($h <= 0.0) return $this->fail('h');

        $area = $b * $h;
        $iy = $b * $h ** 3 / 12.0;
        $iz = $h * $b ** 3 / 12.0;

        return $this->answer($area, $iy, $iz, $b * $h ** 2 / 6.0, $h * $b ** 2 / 6.0, null);
    }

    private function circle(array $section): array
    {
        $d = (float)($section['d'] ?? 0.0);
        if ($d <= 0.0) return $this->fail('d');

        $area = M_PI * $d ** 2 / 4.0;
        $inertia = M_PI * $d ** 4 / 64.0;
        $resistance = M_PI * $d ** 3 / 32.0;

        return $this->answer($area, $inertia, $inertia, $resistance, $resistance, M_PI * $d ** 4 / 32.0);
    }

    private function ring(array $section): array
    {
        $d = (float)($section['d'] ?? 0.0);
        $di = (float)($section['di'] ?? 0.0);
        if ($d <= 0.0) return $this->fail('d');
        if ($di <= 0.0) return $this->fail('di');
        if ($di >= $d) return $this->fail('ring');

        $area = M_PI * ($d ** 2 - $di ** 2) / 4.0;
        $inertia = M_PI * ($d ** 4 - $di ** 4) / 64.0;
        $resistance = $inertia / ($d / 2.0);

        return $this->answer($area, $inertia, $inertia, $resistance, $resistance, 2.0 * $inertia);
    }

    private function ibeam(array $section): array
    {
        $h = (float)($section['h'] ?? 0.0);
        $b = (float)($section['b'] ?? 0.0);
        $tw = (float)($section['tw'] ?? 0.0);
        $tf = (float)($section['tf'] ?? 0.0);
        if ($h <= 0.0) return $this->fail('h');
        if ($b <= 0.0) return $this->fail('b');
        if ($tw <= 0.0) return $this->fail('tw');
        if ($tf <= 0.0) return $this->fail('tf');
        if (2.0 * $tf >= $h) return $this->fail('flange');
        if ($tw >= $b) return $this->fail('web');

        $area = 2.0 * $b * $tf + ($h - 2.0 * $tf) * $tw;
        $iy = ($b * $h ** 3 - ($b - $tw) * ($h - 2.0 * $tf) ** 3) / 12.0;
        $iz = (2.0 * $tf * $b ** 3 + ($h - 2.0 * $tf) * $tw ** 3) / 12.0;

        return $this->answer($area, $iy, $iz, 2.0 * $iy / $h, 2.0 * $iz / $b, null);
    }

    private function answer(float $area, float $iy, float $iz, float $wy, float $wz, ?float $torsion): array
    {
        return [
            'ok' => true,
            'area' => $this->clean($area),
            'iy' => $this->clean($iy),
            'iz' => $this->clean($iz),
            'wy' => $this->clean($wy),
            'wz' => $this->clean($wz),
            'iy_torsion' => $torsion === null ? null : $this->clean($torsion),
            'error' => null,
        ];
    }

    private function clean(float $value): float
    {
        return abs($value) < self::TOL ? 0.0 : $value;
    }

    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'area' => null,
            'iy' => null,
            'iz' => null,
            'wy' => null,
            'wz' => null,
            'iy_torsion' => null,
            'error' => $error,
        ];
    }
}
