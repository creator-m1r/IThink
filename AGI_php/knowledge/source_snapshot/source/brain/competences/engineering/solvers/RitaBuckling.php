<?php
declare(strict_types=1);

/**
 * Устойчивость одиночного стержня: критическая сила Эйлера, гибкость и запас.
 *
 * Вход `['L'=>мм,'E'=>МПа,'I'=>мм⁴,'A'=>мм²,'end'=>'pinned|fixed-free|fixed-fixed|fixed-pinned',
 * 'N'=>Н,'yield'=>МПа]`: μ по закреплению (1; 2; 0,5; 0,7), Pcr = π²·E·I/(μ·L)²,
 * i = sqrt(I/A), λ = μ·L/i, σcr = Pcr/A, n = Pcr/N.
 *
 * Предел текучести: если σcr > yield, стержень теряет прочность раньше устойчивости,
 * `yield_limited = true`, а запас считается по yield/N. Без положительного yield предел не применяется.
 *
 * Отказы — кодом: L, E, I, A не положительны, неизвестное закрепление, N не положительна.
 */
final class RitaBuckling
{
    private const TOL = 1e-12;

    private const MU = [
        'pinned' => 1.0,
        'fixed-free' => 2.0,
        'fixed-fixed' => 0.5,
        'fixed-pinned' => 0.7,
    ];

    /**
     * @param array{L:float,E:float,I:float,A:float,end:string,N:float,yield?:float} $case
     * @return array{ok:bool,mu:?float,pcr:?float,slenderness:?float,critical_stress:?float,safety:?float,yield_limited:bool,error:?string}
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
        $elastic = (float)($case['E'] ?? 0.0);
        $inertia = (float)($case['I'] ?? 0.0);
        $area = (float)($case['A'] ?? 0.0);
        $force = (float)($case['N'] ?? 0.0);
        $end = (string)($case['end'] ?? '');
        $yield = (float)($case['yield'] ?? 0.0);

        if ($length <= 0.0) return $this->fail('L');
        if ($elastic <= 0.0) return $this->fail('E');
        if ($inertia <= 0.0) return $this->fail('I');
        if ($area <= 0.0) return $this->fail('A');
        if (!array_key_exists($end, self::MU)) return $this->fail('end');
        if ($force <= 0.0) return $this->fail('N');

        $mu = self::MU[$end];
        $effective = $mu * $length;
        $pcr = M_PI * M_PI * $elastic * $inertia / ($effective * $effective);
        $radius = sqrt($inertia / $area);
        $slenderness = $effective / $radius;
        $stress = $pcr / $area;

        $yieldLimited = $yield > 0.0 && $stress > $yield;
        $safety = $yieldLimited ? $yield / $force : $pcr / $force;

        return [
            'ok' => true,
            'mu' => $this->clean($mu),
            'pcr' => $this->clean($pcr),
            'slenderness' => $this->clean($slenderness),
            'critical_stress' => $this->clean($stress),
            'safety' => $this->clean($safety),
            'yield_limited' => $yieldLimited,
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
            'mu' => null,
            'pcr' => null,
            'slenderness' => null,
            'critical_stress' => null,
            'safety' => null,
            'yield_limited' => false,
            'error' => $error,
        ];
    }
}
