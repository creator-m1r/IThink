<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * Vibration isolation of a machine on elastic mounts: natural frequency and force transmission.
 *
 * Input `['m'=>kg,'k'=>N/mm,'c'=>N·s/mm,'f'=>Hz (excitation) or 'rpm'=>rev/min,'F'=>N]`.
 * Excitation frequency: if `f` is absent, it is derived from `rpm/60`.
 *
 * ω = 2πf; ωn = sqrt(k·1000/m); ζ = c·1000/(2·sqrt(k·1000·m)); r = ω/ωn;
 * T = sqrt((1 + (2ζr)²)/((1−r²)² + (2ζr)²)); foundation force Ft = F·T.
 *
 * With c = 0 and r = 1 transmission is unbounded (resonance) — failure `resonance`.
 *
 * Failures are returned as codes: m or k non-positive, c < 0, neither f nor rpm,
 * f or rpm <= 0, undamped resonance.
 */
final class IsolationSolver
{
    public const FORMAT = 'ithink-isolation-solver/1';

    private const TOL = 1e-9;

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
     * @param array{m?:float,k?:float,c?:float,f?:float,rpm?:float,F?:float} $i
     * @return array{ok:bool,fn:?float,zeta:?float,ratio:?float,transmissibility:?float,force:?float,error:?string}
     */
    public function solve(array $i): array
    {
        try {
            return $this->run($i);
        } catch (\Throwable $e) {
            return $this->fail('calculation');
        }
    }

    private function run(array $i): array
    {
        $mass = (float)($i['m'] ?? 0.0);
        $stiffness = (float)($i['k'] ?? 0.0);
        $damping = (float)($i['c'] ?? 0.0);
        $force = (float)($i['F'] ?? 0.0);

        if ($mass <= 0.0) return $this->fail('m');
        if ($stiffness <= 0.0) return $this->fail('k');
        if ($damping < 0.0) return $this->fail('c');

        $hasFrequency = array_key_exists('f', $i) && $i['f'] !== null;
        $hasSpeed = array_key_exists('rpm', $i) && $i['rpm'] !== null;

        if ($hasFrequency) {
            $hertz = (float)$i['f'];
            if ($hertz <= 0.0) return $this->fail('f');
        } elseif ($hasSpeed) {
            $rpm = (float)$i['rpm'];
            if ($rpm <= 0.0) return $this->fail('rpm');
            $hertz = $rpm / 60.0;
        } else {
            return $this->fail('f');
        }

        $stiffnessSi = $stiffness * 1000.0;
        $dampingSi = $damping * 1000.0;

        $omega = 2.0 * M_PI * $hertz;
        $omegaN = sqrt($stiffnessSi / $mass);
        if ($omegaN <= 0.0) return $this->fail('calculation');

        $zeta = $dampingSi / (2.0 * sqrt($stiffnessSi * $mass));
        $ratio = $omega / $omegaN;
        $twice = 2.0 * $zeta * $ratio;
        $denominator = (1.0 - $ratio * $ratio) ** 2 + $twice ** 2;

        if ($denominator <= 0.0 || ($zeta <= 0.0 && abs($ratio - 1.0) <= self::TOL)) {
            return $this->fail('resonance');
        }

        $transmissibility = sqrt((1.0 + $twice ** 2) / $denominator);

        return [
            'ok' => true,
            'fn' => $omegaN / (2.0 * M_PI),
            'zeta' => $zeta,
            'ratio' => $ratio,
            'transmissibility' => $transmissibility,
            'force' => $force * $transmissibility,
            'error' => null,
        ];
    }

    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'fn' => null,
            'zeta' => null,
            'ratio' => null,
            'transmissibility' => null,
            'force' => null,
            'error' => $error,
        ];
    }
}
