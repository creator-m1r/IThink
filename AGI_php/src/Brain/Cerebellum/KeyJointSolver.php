<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * Key joint (prismatic key): bearing and shear by explicitly supplied limits.
 *
 * Input `['d'=>mm (shaft),'b'=>mm (width),'h'=>mm (height),'l'=>mm (working length),
 * 'T'=>N·mm,'limits'=>['bearing'=>MPa,'shear'=>MPa]]`.
 *
 * Force:   F    = 2·T/d;
 * bearing: A_b  = (h/2)·l,  σ_b = F/A_b,  safety = limits.bearing/σ_b;
 * shear:   A_s  = b·l,      τ   = F/A_s,  safety = limits.shear/τ.
 *
 * `safety` is the least safety factor, `governing` is its kind (bearing or shear).
 * Limits come from input; a missing limit yields failure `limit`.
 *
 * Failures are returned as codes: d, b, h, l, T non-positive, h >= d (key taller
 * than shaft), missing required limit.
 */
final class KeyJointSolver
{
    public const FORMAT = 'ithink-key-joint/1';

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
