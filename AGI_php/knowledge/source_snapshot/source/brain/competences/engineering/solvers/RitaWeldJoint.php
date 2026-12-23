<?php
declare(strict_types=1);

/**
 * Сварной угловой шов: срез и изгиб моментом в плоскости шва по заданным пределам.
 *
 * Вход `['leg'=>мм (катет),'length'=>мм,'F'=>Н,'M'=>Н·мм (момент в плоскости шва),
 * 'planes'=>1|2,'limits'=>['shear'=>МПа],'count'=>1]`.
 *
 * Рабочая толщина шва: throat = 0,7·leg.
 * Срез:      A = throat·length·planes·count,       τ  = F/A,  запас = limits.shear/τ;
 * изгиб:     W = throat·length²·planes·count/6,    τм = M/W;
 * суммарное: τ = sqrt(τ² + τм²),                   запас = limits.shear/τ.
 *
 * Нормативные коэффициенты не выдумываются: предел среза берётся из входа, не заданный
 * предел — отказ `limit`.
 *
 * Отказы — кодом: leg, length, count не положительны, planes вне {1,2},
 * отрицательная нагрузка или F и M одновременно нули, нет предела среза.
 */
final class RitaWeldJoint
{
    private const THROAT_RATIO = 0.7;

    /**
     * @param array{leg:float,length:float,F?:float,M?:float,planes:int,limits:array<string,float>,count?:int} $j
     * @return array{ok:bool,throat:?float,shear_stress:?float,bending_stress:?float,total_stress:?float,safety:?float,error:?string}
     */
    public function solve(array $j): array
    {
        try {
            return $this->run($j);
        } catch (\Throwable $e) {
            return $this->fail('calculation');
        }
    }

    private function run(array $j): array
    {
        $leg = (float)($j['leg'] ?? 0.0);
        $length = (float)($j['length'] ?? 0.0);
        $force = (float)($j['F'] ?? 0.0);
        $moment = (float)($j['M'] ?? 0.0);
        $planes = (int)($j['planes'] ?? 0);
        $count = (int)($j['count'] ?? 1);
        $limits = is_array($j['limits'] ?? null) ? $j['limits'] : [];

        if ($leg <= 0.0) return $this->fail('leg');
        if ($length <= 0.0) return $this->fail('length');
        if ($count <= 0) return $this->fail('count');
        if ($planes !== 1 && $planes !== 2) return $this->fail('planes');
        if ($force < 0.0 || $moment < 0.0) return $this->fail('load');
        if ($force === 0.0 && $moment === 0.0) return $this->fail('load');

        $shearLimit = (float)($limits['shear'] ?? 0.0);
        if ($shearLimit <= 0.0) return $this->fail('limit');

        $throat = self::THROAT_RATIO * $leg;
        $section = $throat * $length * $planes * $count;

        $shearStress = $force / $section;
        $bendingStress = 0.0;
        if ($moment > 0.0) {
            $sectionModulus = $throat * $length * $length * $planes * $count / 6.0;
            $bendingStress = $moment / $sectionModulus;
        }

        $totalStress = sqrt($shearStress * $shearStress + $bendingStress * $bendingStress);

        return [
            'ok' => true,
            'throat' => $throat,
            'shear_stress' => $shearStress,
            'bending_stress' => $bendingStress,
            'total_stress' => $totalStress,
            'safety' => $shearLimit / $totalStress,
            'error' => null,
        ];
    }

    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'throat' => null,
            'shear_stress' => null,
            'bending_stress' => null,
            'total_stress' => null,
            'safety' => null,
            'error' => $error,
        ];
    }
}
