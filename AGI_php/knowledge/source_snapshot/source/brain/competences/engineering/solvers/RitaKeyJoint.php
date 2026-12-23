<?php
declare(strict_types=1);

/**
 * Шпоночное соединение (призматическая шпонка): смятие и срез по заданным пределам.
 *
 * Вход `['d'=>мм (вал),'b'=>мм (ширина),'h'=>мм (высота),'l'=>мм (рабочая длина),
 * 'T'=>Н·мм,'limits'=>['bearing'=>МПа,'shear'=>МПа]]`.
 *
 * Сила:    F   = 2·T/d;
 * смятие:  Aсм = (h/2)·l,  σсм = F/Aсм,  запас = limits.bearing/σсм;
 * срез:    Aср = b·l,      τ   = F/Aср,  запас = limits.shear/τ.
 *
 * `safety` — наименьший из запасов, `governing` — его вид (bearing или shear).
 * Пределы берутся из входа, не заданный предел — отказ `limit`.
 *
 * Отказы — кодом: d, b, h, l, T не положительны, h ≥ d (шпонка выше вала),
 * нет нужного предела.
 */
final class RitaKeyJoint
{
    /**
     * @param array{d:float,b:float,h:float,l:float,T:float,limits:array<string,float>} $k
     * @return array{ok:bool,force:?float,bearing_stress:?float,shear_stress:?float,safety:?float,governing:?string,error:?string}
     */
    public function solve(array $k): array
    {
        try {
            return $this->run($k);
        } catch (\Throwable $e) {
            return $this->fail('calculation');
        }
    }

    private function run(array $k): array
    {
        $diameter = (float)($k['d'] ?? 0.0);
        $width = (float)($k['b'] ?? 0.0);
        $height = (float)($k['h'] ?? 0.0);
        $length = (float)($k['l'] ?? 0.0);
        $torque = (float)($k['T'] ?? 0.0);
        $limits = is_array($k['limits'] ?? null) ? $k['limits'] : [];

        if ($diameter <= 0.0) return $this->fail('d');
        if ($width <= 0.0) return $this->fail('b');
        if ($height <= 0.0) return $this->fail('h');
        if ($length <= 0.0) return $this->fail('l');
        if ($torque <= 0.0) return $this->fail('T');
        if ($height >= $diameter) return $this->fail('height');

        $bearingLimit = (float)($limits['bearing'] ?? 0.0);
        $shearLimit = (float)($limits['shear'] ?? 0.0);
        if ($bearingLimit <= 0.0) return $this->fail('limit');
        if ($shearLimit <= 0.0) return $this->fail('limit');

        $force = 2.0 * $torque / $diameter;
        $bearingArea = ($height / 2.0) * $length;
        $shearArea = $width * $length;
        if ($bearingArea <= 0.0 || $shearArea <= 0.0) return $this->fail('calculation');

        $bearingStress = $force / $bearingArea;
        $shearStress = $force / $shearArea;

        $safety = [
            'bearing' => $bearingLimit / $bearingStress,
            'shear' => $shearLimit / $shearStress,
        ];
        $governing = null;
        $least = null;
        foreach ($safety as $name => $value) {
            if ($least === null || $value < $least) {
                $least = $value;
                $governing = $name;
            }
        }

        return [
            'ok' => true,
            'force' => $force,
            'bearing_stress' => $bearingStress,
            'shear_stress' => $shearStress,
            'safety' => $least,
            'governing' => $governing,
            'error' => null,
        ];
    }

    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'force' => null,
            'bearing_stress' => null,
            'shear_stress' => null,
            'safety' => null,
            'governing' => null,
            'error' => $error,
        ];
    }
}
