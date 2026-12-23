<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * Fillet weld: shear and in-plane bending by explicitly supplied limits.
 *
 * Input `['leg'=>mm,'length'=>mm,'F'=>N,'M'=>N·mm (in-plane moment),
 * 'planes'=>1|2,'limits'=>['shear'=>MPa],'count'=>1]`.
 *
 * Effective throat: throat = 0.7·leg.
 * Shear:  A = throat·length·planes·count,       τ  = F/A,  safety = limits.shear/τ;
 * bend:   W = throat·length²·planes·count/6,    τm = M/W;
 * total:  τ = sqrt(τ² + τm²),                   safety = limits.shear/τ.
 *
 * Normative coefficients are not invented: the shear limit comes from input, a
 * missing limit yields failure `limit`.
 *
 * Failures are returned as codes: leg, length, count non-positive, planes outside
 * {1,2}, negative load or F and M both zero, missing shear limit.
 */
final class WeldJointSolver
{
    public const FORMAT = 'ithink-weld-joint/1';

    private const THROAT_RATIO = 0.7;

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
