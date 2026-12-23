<?php
declare(strict_types=1);

/**
 * Винтовая цилиндрическая пружина растяжения-сжатия: жёсткость, осадка и напряжения.
 *
 * Вход `['d'=>мм (проволока),'D'=>мм (средний диаметр),'n'=>витков,'G'=>МПа,'F'=>Н,
 * 'limits'=>['shear'=>МПа]]`.
 *
 * Жёсткость: c = G·d⁴/(8·D³·n), осадка f = F/c.
 * Индекс:    C = D/d.
 * Напряжение с коэффициентом Вальа: τ = 8·F·D/(π·d³)·(4C−1)/(4C−4).
 * Запас:     n = limits.shear/τ.
 *
 * Формула Вальа применима при C ≥ 4; при меньшем индексе пружина ею не считается.
 * Нормативные пределы не выдумываются: предел берётся из входа, не заданный —
 * отказ `limit`.
 *
 * Отказы — кодом: d, D, G не положительны, n ≤ 0, C < 4, нет нужного предела.
 */
final class RitaSpring
{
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