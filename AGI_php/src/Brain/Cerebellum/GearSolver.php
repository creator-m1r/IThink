<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * Spur cylindrical gear pair: dimensions, tangential force, contact and bending stress.
 *
 * Input `['m'=>mm,'z1','z2','b'=>mm,'T1'=>N·mm,'E'=>MPa,'nu'=>0.3,
 * 'Y'=>0.35,'limits'=>['contact'=>MPa,'bending'=>MPa]]`.
 *
 * d1 = m·z1, d2 = m·z2, u = z2/z1, a = (d1 + d2)/2;
 * Ft = 2·T1/d1.
 *
 * Hertz contact for a pair of cylinders (ν1 = ν2 = ν):
 *   E* = E/(2·(1 − ν²)),  R = d1·u/(u + 1),
 *   σH = sqrt(Ft·E* / (π·b·R))
 *      = sqrt(1/(2·π·(1 − ν²))) · sqrt(Ft·(u + 1)/(b·d1·u)·E)
 *      = ZH · sqrt(Ft·(u + 1)/(b·d1·u)·E),
 *   ZH = sqrt(1/(2·π·(1 − ν²))) = sqrt(2/π/(1 − ν²))/2 ≈ 0.418 at ν = 0.3.
 *
 * Bending: σF = Ft/(b·m·Y), shape factor Y defaults to 0.35.
 *
 * Safety: contact = limits.contact/σH, bending = limits.bending/σF;
 * `safety` is the least, `governing` is its kind.
 *
 * Failures are returned as codes: m, b, T1 non-positive, z < 8, E non-positive,
 * ν outside (−1, 1), Y non-positive, missing required limit.
 */
final class GearSolver
{
    public const FORMAT = 'ithink-gear-solver/1';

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
     * @param array{m:float,z1:int,z2:int,b:float,T1:float,E:float,nu?:float,Y?:float,limits:array<string,float>} $g
     * @return array{ok:bool,d1:?float,d2:?float,ratio:?float,center:?float,force:?float,contact_stress:?float,bending_stress:?float,safety:?float,governing:?string,error:?string}
     */
    public function solve(array $g): array
    {
        try {
            return $this->run($g);
        } catch (\Throwable $e) {
            return $this->fail('calculation');
        }
    }

    private function run(array $g): array
    {
        $module = (float)($g['m'] ?? 0.0);
        $z1 = (int)($g['z1'] ?? 0);
        $z2 = (int)($g['z2'] ?? 0);
        $width = (float)($g['b'] ?? 0.0);
        $torque = (float)($g['T1'] ?? 0.0);
        $modulus = (float)($g['E'] ?? 0.0);
        $nu = (float)($g['nu'] ?? 0.3);
        $form = (float)($g['Y'] ?? 0.35);
        $limits = is_array($g['limits'] ?? null) ? $g['limits'] : [];

        if ($module <= 0.0) return $this->fail('m');
        if ($z1 < 8 || $z2 < 8) return $this->fail('z');
        if ($width <= 0.0) return $this->fail('b');
        if ($torque <= 0.0) return $this->fail('T');
        if ($modulus <= 0.0) return $this->fail('E');
        if ($nu <= -1.0 || $nu >= 1.0) return $this->fail('nu');
        if ($form <= 0.0) return $this->fail('Y');

        $contactLimit = (float)($limits['contact'] ?? 0.0);
        $bendingLimit = (float)($limits['bending'] ?? 0.0);
        if ($contactLimit <= 0.0) return $this->fail('limit');
        if ($bendingLimit <= 0.0) return $this->fail('limit');

        $d1 = $module * $z1;
        $d2 = $module * $z2;
        $ratio = $z2 / $z1;
        $center = ($d1 + $d2) / 2.0;
        $force = 2.0 * $torque / $d1;
        if ($force <= 0.0) return $this->fail('calculation');

        $zh = sqrt(1.0 / (2.0 * M_PI * (1.0 - $nu ** 2)));
        $contact = $zh * sqrt($force * ($ratio + 1.0) / ($width * $d1 * $ratio) * $modulus);
        $bending = $force / ($width * $module * $form);
        if ($contact <= 0.0 || $bending <= 0.0) return $this->fail('calculation');

        $safety = [
            'contact' => $contactLimit / $contact,
            'bending' => $bendingLimit / $bending,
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
            'd1' => $d1,
            'd2' => $d2,
            'ratio' => $ratio,
            'center' => $center,
            'force' => $force,
            'contact_stress' => $contact,
            'bending_stress' => $bending,
            'safety' => $least,
            'governing' => $governing,
            'error' => null,
        ];
    }

    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'd1' => null,
            'd2' => null,
            'ratio' => null,
            'center' => null,
            'force' => null,
            'contact_stress' => null,
            'bending_stress' => null,
            'safety' => null,
            'governing' => null,
            'error' => $error,
        ];
    }
}
