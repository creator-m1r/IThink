<?php
declare(strict_types=1);

/**
 * Контактные напряжения Герца: площадка, давление и запас по заданному пределу.
 *
 * Вход `['kind'=>'sphere-sphere|sphere-plane|cylinder-cylinder','F'=>Н,
 * 'E1','E2'=>МПа,'nu1','nu2','R1','R2'=>мм,'L'=>мм (для цилиндров),'limit'=>МПа]`.
 * Для `sphere-plane` радиус `R2` не нужен.
 *
 * Приведённые величины:
 *   1/E* = (1−ν1²)/E1 + (1−ν2²)/E2;
 *   шар–шар        1/R = 1/R1 + 1/R2;
 *   шар–плоскость  1/R = 1/R1;
 *   цилиндр–цилиндр (параллельные оси) 1/R = 1/R1 + 1/R2.
 *
 * Шар:    a = (3·F·R/(4·E*))^(1/3), p0 = 3·F/(2·π·a²), δ = a²/R.
 * Цилиндр: b = sqrt(4·F·R/(π·L·E*)), p0 = 2·F/(π·b·L), сближение не определено.
 * Запас:  safety = limit/p0.
 *
 * Нормативные пределы не выдумываются: предел берётся из входа, не заданный —
 * отказ `limit`.
 *
 * Отказы — кодом: F, E, R, L не положительны, ν вне (−1, 0.5), неизвестный kind,
 * нет предела.
 */
final class RitaContact
{
    /**
     * @param array{kind:string,F:float,E1:float,E2:float,nu1:float,nu2:float,R1:float,R2?:float,L?:float,limit:float} $c
     * @return array{ok:bool,a:?float,b:?float,p0:?float,approach:?float,safety:?float,error:?string}
     */
    public function solve(array $c): array
    {
        try {
            return $this->run($c);
        } catch (\Throwable $e) {
            return $this->fail('calculation');
        }
    }

    private function run(array $c): array
    {
        $kind = (string)($c['kind'] ?? '');
        $force = (float)($c['F'] ?? 0.0);
        $e1 = (float)($c['E1'] ?? 0.0);
        $e2 = (float)($c['E2'] ?? 0.0);
        $nu1 = (float)($c['nu1'] ?? 0.0);
        $nu2 = (float)($c['nu2'] ?? 0.0);
        $r1 = (float)($c['R1'] ?? 0.0);
        $r2 = (float)($c['R2'] ?? 0.0);
        $length = (float)($c['L'] ?? 0.0);
        $limit = (float)($c['limit'] ?? 0.0);

        if (!in_array($kind, ['sphere-sphere', 'sphere-plane', 'cylinder-cylinder'], true)) {
            return $this->fail('kind');
        }
        if ($force <= 0.0) return $this->fail('F');
        if ($e1 <= 0.0) return $this->fail('E1');
        if ($e2 <= 0.0) return $this->fail('E2');
        if ($nu1 <= -1.0 || $nu1 >= 0.5) return $this->fail('nu1');
        if ($nu2 <= -1.0 || $nu2 >= 0.5) return $this->fail('nu2');
        if ($r1 <= 0.0) return $this->fail('R1');
        if ($kind !== 'sphere-plane' && $r2 <= 0.0) return $this->fail('R2');
        if ($kind === 'cylinder-cylinder' && $length <= 0.0) return $this->fail('L');
        if ($limit <= 0.0) return $this->fail('limit');

        $compliance = (1.0 - $nu1 ** 2) / $e1 + (1.0 - $nu2 ** 2) / $e2;
        if ($compliance <= 0.0) return $this->fail('calculation');
        $eStar = 1.0 / $compliance;

        $invR = 1.0 / $r1;
        if ($kind !== 'sphere-plane') {
            $invR += 1.0 / $r2;
        }
        if ($invR <= 0.0) return $this->fail('calculation');
        $radius = 1.0 / $invR;

        if ($kind === 'cylinder-cylinder') {
            $b = sqrt(4.0 * $force * $radius / (M_PI * $length * $eStar));
            if ($b <= 0.0) return $this->fail('calculation');
            $p0 = 2.0 * $force / (M_PI * $b * $length);
            if ($p0 <= 0.0) return $this->fail('calculation');

            return [
                'ok' => true,
                'a' => null,
                'b' => $b,
                'p0' => $p0,
                'approach' => null,
                'safety' => $limit / $p0,
                'error' => null,
            ];
        }

        $a = (3.0 * $force * $radius / (4.0 * $eStar)) ** (1.0 / 3.0);
        if ($a <= 0.0) return $this->fail('calculation');
        $p0 = 3.0 * $force / (2.0 * M_PI * $a ** 2);
        if ($p0 <= 0.0) return $this->fail('calculation');
        $approach = $a ** 2 / $radius;

        return [
            'ok' => true,
            'a' => $a,
            'b' => null,
            'p0' => $p0,
            'approach' => $approach,
            'safety' => $limit / $p0,
            'error' => null,
        ];
    }

    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'a' => null,
            'b' => null,
            'p0' => null,
            'approach' => null,
            'safety' => null,
            'error' => $error,
        ];
    }
}
