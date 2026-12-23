<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * Shaft fatigue under variable stresses: amplitude and mean of the cycle,
 * effective amplitude with concentration, Goodman and Soderberg safety factors.
 * Units are MPa.
 *
 * Input `['smax'=>MPa,'smin'=>MPa,'s_1'=>MPa,'s_b'=>MPa,'yield'=>MPa,
 * 'ka'=>1,'kd'=>1,'ku'=>1,'kv'=>1]`: σa = (smax − smin)/2, σm = (smax + smin)/2,
 * σa_eff = σa·ka/(kd·ku·kv), nG = 1/(σa_eff/s_1 + σm/s_b), nS = 1/(σa_eff/s_1 + σm/yield).
 *
 * Failures are returned as codes: smax < smin, strength/yield limits and
 * coefficients non-positive.
 */
final class FatigueSolver
{
    public const FORMAT = 'ithink-fatigue-solver/1';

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
     * @param array{smax:float,smin:float,s_1:float,s_b:float,yield:float,ka?:float,kd?:float,ku?:float,kv?:float} $case
     * @return array{ok:bool,amplitude:float,mean:float,effective_amplitude:float,goodman:?float,soderberg:?float,error:?string}
     */
    public function solve(array $case): array
    {
        try {
            return $this->run($case);
        } catch (\Throwable $e) {
            return $this->fail('calculation');
        }
    }

    private function run(array $case): array
    {
        $smax = (float)($case['smax'] ?? 0.0);
        $smin = (float)($case['smin'] ?? 0.0);
        $s1 = (float)($case['s_1'] ?? 0.0);
        $sb = (float)($case['s_b'] ?? 0.0);
        $yield = (float)($case['yield'] ?? 0.0);

        if ($smax < $smin) return $this->fail('smax.smin');
        if ($s1 <= 0.0) return $this->fail('s_1');
        if ($sb <= 0.0) return $this->fail('s_b');
        if ($yield <= 0.0) return $this->fail('yield');

        $ka = (float)($case['ka'] ?? 1.0);
        $kd = (float)($case['kd'] ?? 1.0);
        $ku = (float)($case['ku'] ?? 1.0);
        $kv = (float)($case['kv'] ?? 1.0);
        foreach (['ka' => $ka, 'kd' => $kd, 'ku' => $ku, 'kv' => $kv] as $name => $value) {
            if ($value <= 0.0) return $this->fail($name);
        }

        $amplitude = ($smax - $smin) / 2.0;
        $mean = ($smax + $smin) / 2.0;
        $effective = $amplitude * $ka / ($kd * $ku * $kv);

        $goodman = $this->safety($effective / $s1 + $mean / $sb);
        $soderberg = $this->safety($effective / $s1 + $mean / $yield);

        return [
            'ok' => true,
            'amplitude' => $this->clean($amplitude),
            'mean' => $this->clean($mean),
            'effective_amplitude' => $this->clean($effective),
            'goodman' => $goodman,
            'soderberg' => $soderberg,
            'error' => null,
        ];
    }

    private function safety(float $demand): ?float
    {
        if ($demand <= self::TOL) return null;
        return $this->clean(1.0 / $demand);
    }

    private function clean(float $value): float
    {
        return abs($value) < self::TOL ? 0.0 : $value;
    }

    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'amplitude' => 0.0,
            'mean' => 0.0,
            'effective_amplitude' => 0.0,
            'goodman' => null,
            'soderberg' => null,
            'error' => $error,
        ];
    }
}
