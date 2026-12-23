<?php
declare(strict_types=1);

/**
 * Болтовое соединение: срез, смятие и растяжение по заданным пределам.
 *
 * Вход `['d'=>мм,'area'=>мм² (по резьбе),'planes'=>1|2,'t'=>мм (толщина пакета),'F'=>Н,
 * 'kind'=>'shear|tension','limits'=>['shear'=>МПа,'bearing'=>МПа,'tension'=>МПа],'count'=>1]`.
 *
 * Срез:    τ  = F/(area·planes·count),  запас = limits.shear/τ;
 * смятие:  σb = F/(d·t·count),          запас = limits.bearing/σb;
 * растяжение: σ = F/(area·count),       запас = limits.tension/σ.
 *
 * `safety` — наименьший из применимых запасов, `governing` — его вид. Для `shear`
 * применимы срез и смятие, для `tension` — только растяжение. Нормативные
 * коэффициенты не выдумываются: пределы берутся из входа, не заданный предел —
 * отказ `limit`.
 *
 * Отказы — кодом: d, area, t, count не положительны, planes вне {1,2},
 * неизвестный kind, нет нужного предела.
 */
final class RitaBoltJoint
{
    private const KINDS = ['shear', 'tension'];

    /**
     * @param array{d:float,area:float,planes:int,t:float,F:float,kind:string,limits:array<string,float>,count?:int} $j
     * @return array{ok:bool,shear_stress:?float,bearing_stress:?float,tension_stress:?float,safety:?float,governing:?string,error:?string}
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
        $diameter = (float)($j['d'] ?? 0.0);
        $area = (float)($j['area'] ?? 0.0);
        $planes = (int)($j['planes'] ?? 0);
        $thickness = (float)($j['t'] ?? 0.0);
        $force = (float)($j['F'] ?? 0.0);
        $kind = (string)($j['kind'] ?? '');
        $count = (int)($j['count'] ?? 1);
        $limits = is_array($j['limits'] ?? null) ? $j['limits'] : [];

        if ($diameter <= 0.0) return $this->fail('d');
        if ($area <= 0.0) return $this->fail('area');
        if ($thickness <= 0.0) return $this->fail('t');
        if ($count <= 0) return $this->fail('count');
        if ($planes !== 1 && $planes !== 2) return $this->fail('planes');
        if (!in_array($kind, self::KINDS, true)) return $this->fail('kind');
        if ($force <= 0.0) return $this->fail('F');

        $shearStress = null;
        $bearingStress = null;
        $tensionStress = null;
        $safety = [];

        if ($kind === 'shear') {
            $shearLimit = (float)($limits['shear'] ?? 0.0);
            $bearingLimit = (float)($limits['bearing'] ?? 0.0);
            if ($shearLimit <= 0.0) return $this->fail('limit');
            if ($bearingLimit <= 0.0) return $this->fail('limit');

            $shearStress = $force / ($area * $planes * $count);
            $bearingStress = $force / ($diameter * $thickness * $count);
            $safety['shear'] = $shearLimit / $shearStress;
            $safety['bearing'] = $bearingLimit / $bearingStress;
        } else {
            $tensionLimit = (float)($limits['tension'] ?? 0.0);
            if ($tensionLimit <= 0.0) return $this->fail('limit');

            $tensionStress = $force / ($area * $count);
            $safety['tension'] = $tensionLimit / $tensionStress;
        }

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
            'shear_stress' => $shearStress,
            'bearing_stress' => $bearingStress,
            'tension_stress' => $tensionStress,
            'safety' => $least,
            'governing' => $governing,
            'error' => null,
        ];
    }

    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'shear_stress' => null,
            'bearing_stress' => null,
            'tension_stress' => null,
            'safety' => null,
            'governing' => null,
            'error' => $error,
        ];
    }
}
