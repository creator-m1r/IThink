<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * First bending natural frequency of a beam — Rayleigh estimate.
 *
 * Input `['L'=>mm,'E'=>MPa,'I'=>mm⁴,'A'=>mm²,'rho'=>kg/mm³ (density),
 * 'end'=>'pinned|fixed-free|fixed-fixed']`.
 *
 * λ by end condition: π (pinned-pinned), 1.8751 (cantilever), 4.7300 (fixed-fixed).
 * ω = λ²/L²·sqrt(E·I/(rho·A)); f = ω/(2π).
 *
 * Units: E MPa = N/mm², rho kg/mm³, dimensions mm. Inside sqrt there is a factor 1000
 * (converting kg·m/s² to kg·mm/s²); otherwise frequency comes out sqrt(1000) times too high.
 *
 * Failures are returned as codes: L, E, I, A or rho non-positive, unknown end condition.
 */
final class BeamModeSolver
{
    public const FORMAT = 'ithink-beam-mode/1';

    private const TOL = 1e-12;

    private const LAMBDA = [
        'pinned' => M_PI,
        'fixed-free' => 1.8751,
        'fixed-fixed' => 4.7300,
    ];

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
     * @param array{L:float,E:float,I:float,A:float,rho:float,end:string} $b
     * @return array{ok:bool,lambda:?float,omega:?float,frequency:?float,error:?string}
     */
    public function solve(array $b): array
    {
        try {
            return $this->run($b);
        } catch (\Throwable $e) {
            return $this->fail('calculation');
        }
    }

    private function run(array $b): array
    {
        $length = (float)($b['L'] ?? 0.0);
        $elastic = (float)($b['E'] ?? 0.0);
        $inertia = (float)($b['I'] ?? 0.0);
        $area = (float)($b['A'] ?? 0.0);
        $density = (float)($b['rho'] ?? 0.0);
        $end = (string)($b['end'] ?? '');

        if ($length <= 0.0) return $this->fail('L');
        if ($elastic <= 0.0) return $this->fail('E');
        if ($inertia <= 0.0) return $this->fail('I');
        if ($area <= 0.0) return $this->fail('A');
        if ($density <= 0.0) return $this->fail('rho');
        if (!array_key_exists($end, self::LAMBDA)) return $this->fail('end');

        $lambda = self::LAMBDA[$end];
        $stiffness = $elastic * $inertia;
        $massPerLength = $density * $area;
        $velocity = sqrt(1000.0 * $stiffness / $massPerLength);
        $omega = $lambda * $lambda / ($length * $length) * $velocity;

        if ($omega <= 0.0) return $this->fail('calculation');

        return [
            'ok' => true,
            'lambda' => $this->clean($lambda),
            'omega' => $this->clean($omega),
            'frequency' => $this->clean($omega / (2.0 * M_PI)),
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
            'lambda' => null,
            'omega' => null,
            'frequency' => null,
            'error' => $error,
        ];
    }
}
