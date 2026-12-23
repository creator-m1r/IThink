<?php
declare(strict_types=1);

/**
 * Первая частота изгибных колебаний балки — оценка по Рэлею.
 *
 * Вход `['L'=>мм,'E'=>МПа,'I'=>мм⁴,'A'=>мм²,'rho'=>кг/мм³ (плотность),
 * 'end'=>'pinned|fixed-free|fixed-fixed']`.
 *
 * λ по закреплению: π (шарнир-шарнир), 1,8751 (консоль), 4,7300 (защемлённая-защемлённая).
 * ω = λ²/L²·sqrt(E·I/(rho·A)); f = ω/(2π).
 *
 * Единицы: E МПа = Н/мм², rho кг/мм³, размеры мм. Внутри sqrt стоит множитель 1000
 * (перевод кг·м/с² в кг·мм/с²), иначе частота выходит в sqrt(1000) раз больше герц.
 *
 * Отказы — кодом: L, E, I, A или rho не положительны, неизвестное закрепление.
 */
final class RitaBeamMode
{
    private const TOL = 1e-12;

    private const LAMBDA = [
        'pinned' => M_PI,
        'fixed-free' => 1.8751,
        'fixed-fixed' => 4.7300,
    ];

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
