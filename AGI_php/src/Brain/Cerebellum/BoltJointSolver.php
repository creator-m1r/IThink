<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * Bolted joint: shear, bearing and tension by explicitly supplied limits.
 *
 * Input `['d'=>mm,'area'=>mm² (thread area),'planes'=>1|2,'t'=>mm (grip thickness),'F'=>N,
 * 'kind'=>'shear|tension','limits'=>['shear'=>MPa,'bearing'=>MPa,'tension'=>MPa],'count'=>1]`.
 *
 * Shear:      τ  = F/(area·planes·count),  safety = limits.shear/τ;
 * bearing:    σb = F/(d·t·count),          safety = limits.bearing/σb;
 * tension:    σ  = F/(area·count),         safety = limits.tension/σ.
 *
 * `safety` is the least applicable safety factor, `governing` is its kind. For `shear`
 * shear and bearing apply; for `tension` only tension applies. Normative coefficients
 * are not invented: limits come from input, a missing required limit yields failure `limit`.
 *
 * Failures are returned as codes: d, area, t, count non-positive, planes outside {1,2},
 * unknown kind, missing required limit.
 */
final class BoltJointSolver
{
    public const FORMAT = 'ithink-bolt-joint/1';

    private const KINDS = ['shear', 'tension'];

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
