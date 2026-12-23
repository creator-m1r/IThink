<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * Thermal stresses of a bar: free elongation and restraint.
 *
 * Input `['L'=>mm,'A'=>mm²,'E'=>MPa,'alpha'=>1/K,'dT'=>K,'fix'=>'free|both|one','limit'=>MPa]`:
 * ΔL = alpha·dT·L; for `both` σ = −E·alpha·dT (heating compresses), N = σ·A, safety n = limit/|σ|;
 * for `free` and `one` the bar elongates freely, σ = 0, N = 0, no safety factor.
 *
 * Stress sign: positive dT gives compression (σ < 0), negative dT gives tension.
 * Safety is calculated only when σ != 0; full restraint requires a positive limit.
 *
 * Failures are returned as codes: L, A, E non-positive, alpha < 0, unknown fixation,
 * no positive limit for `both`.
 */
final class ThermalStressSolver
{
    public const FORMAT = 'ithink-thermal-stress/1';

    private const TOL = 1e-12;

    private const FIX = ['free', 'both', 'one'];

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
     * @param array{L:float,A:float,E:float,alpha:float,dT:float,fix:string,limit?:float} $case
     * @return array{ok:bool,elongation:?float,stress:?float,force:?float,safety:?float,error:?string}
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
        $length = (float)($case['L'] ?? 0.0);
        $area = (float)($case['A'] ?? 0.0);
        $elastic = (float)($case['E'] ?? 0.0);
        $alpha = (float)($case['alpha'] ?? 0.0);
        $delta = (float)($case['dT'] ?? 0.0);
        $fix = (string)($case['fix'] ?? '');
        $limit = (float)($case['limit'] ?? 0.0);

        if ($length <= 0.0) return $this->fail('L');
        if ($area <= 0.0) return $this->fail('A');
        if ($elastic <= 0.0) return $this->fail('E');
        if ($alpha < 0.0) return $this->fail('alpha');
        if (!in_array($fix, self::FIX, true)) return $this->fail('fix');
        if ($fix === 'both' && $limit <= 0.0) return $this->fail('limit');

        $elongation = $alpha * $delta * $length;
        $stress = $fix === 'both' ? -$elastic * $alpha * $delta : 0.0;
        $force = $stress * $area;
        $safety = abs($stress) > self::TOL ? $limit / abs($stress) : null;

        return [
            'ok' => true,
            'elongation' => $this->clean($elongation),
            'stress' => $this->clean($stress),
            'force' => $this->clean($force),
            'safety' => $safety === null ? null : $this->clean($safety),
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
            'elongation' => null,
            'stress' => null,
            'force' => null,
            'safety' => null,
            'error' => $error,
        ];
    }
}
