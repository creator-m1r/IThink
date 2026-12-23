<?php
declare(strict_types=1);

/**
 * Температурные напряжения стержня: свободное удлинение и защемление.
 *
 * Вход `['L'=>мм,'A'=>мм²,'E'=>МПа,'alpha'=>1/К,'dT'=>К,'fix'=>'free|both|one','limit'=>МПа]`:
 * ΔL = alpha·dT·L; при `both` σ = −E·alpha·dT (нагрев сжимает), N = σ·A, запас n = limit/|σ|;
 * при `free` и `one` стержень удлиняется свободно, σ = 0, N = 0, запаса нет.
 *
 * Знак напряжения: положительный dT даёт сжатие (σ < 0), отрицательный — растяжение.
 * Запас считается только при σ ≠ 0; при защемлении нужен положительный предел.
 *
 * Отказы — кодом: L, A, E не положительны, alpha < 0, неизвестное закрепление,
 * при `both` нет положительного предела.
 */
final class RitaThermal
{
    private const TOL = 1e-12;

    private const FIX = ['free', 'both', 'one'];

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
