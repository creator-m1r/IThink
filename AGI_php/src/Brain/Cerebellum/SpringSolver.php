<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * Helical cylindrical compression-extension spring: stiffness, deflection and stresses.
 *
 * Input `['d'=>mm (wire),'D'=>mm (mean diameter),'n'=>coils,'G'=>MPa,'F'=>N,
 * 'limits'=>['shear'=>MPa]]`.
 *
 * Stiffness: c = G·d⁴/(8·D³·n), deflection f = F/c.
 * Index:     C = D/d.
 * Stress with Wahl correction: τ = 8·F·D/(π·d³)·(4C−1)/(4C−4).
 * Safety:    n = limits.shear/τ.
 *
 * Wahl formula applies at C >= 4; at a lower index the spring is not evaluated by it.
 * Normative limits are not invented: the limit comes from input, missing one yields
 * failure `limit`.
 *
 * Failures are returned as codes: d, D, G non-positive, n <= 0, C < 4, missing limit.
 */
final class SpringSolver
{
    public const FORMAT = 'ithink-spring-solver/1';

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
     * @param array{d:float,D:float,n:float,G:float,F:float,limits:array<string,float>} $s
     * @return array{ok:bool,rate:?float,deflection:?float,index:?float,stress:?float,safety:?float,error:?string}
     */
    public function solve(array $s): array
    {
        try {
            return $this->run($s);
        } catch (\Throwable $e) {
            return $this->fail('calculation');
        }
    }

    private function run(array $s): array
    {
        $wire = (float)($s['d'] ?? 0.0);
        $mean = (float)($s['D'] ?? 0.0);
        $coils = (float)($s['n'] ?? 0.0);
        $modulus = (float)($s['G'] ?? 0.0);
        $force = (float)($s['F'] ?? 0.0);
        $limits = is_array($s['limits'] ?? null) ? $s['limits'] : [];

        if ($wire <= 0.0) return $this->fail('d');
        if ($mean <= 0.0) return $this->fail('D');
        if ($coils <= 0.0) return $this->fail('n');
        if ($modulus <= 0.0) return $this->fail('G');
        if ($force <= 0.0) return $this->fail('F');

        $index = $mean / $wire;
        if ($index < 4.0) return $this->fail('index');

        $shearLimit = (float)($limits['shear'] ?? 0.0);
        if ($shearLimit <= 0.0) return $this->fail('limit');

        $rate = $modulus * $wire ** 4 / (8.0 * $mean ** 3 * $coils);
        if ($rate <= 0.0) return $this->fail('calculation');

        $deflection = $force / $rate;
        $wahl = (4.0 * $index - 1.0) / (4.0 * $index - 4.0);
        $stress = 8.0 * $force * $mean / (M_PI * $wire ** 3) * $wahl;
        if ($stress <= 0.0) return $this->fail('calculation');

        return [
            'ok' => true,
            'rate' => $rate,
            'deflection' => $deflection,
            'index' => $index,
            'stress' => $stress,
            'safety' => $shearLimit / $stress,
            'error' => null,
        ];
    }

    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'rate' => null,
            'deflection' => null,
            'index' => null,
            'stress' => null,
            'safety' => null,
            'error' => $error,
        ];
    }
}
