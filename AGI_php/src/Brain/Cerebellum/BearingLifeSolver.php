<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * Rolling bearing: nominal rating life from dynamic load rating.
 *
 * Input `['C'=>N,'P'=>N,'n'=>rpm,'kind'=>'ball|roller','a1'=>1,'a23'=>1]`.
 *
 * Exponent: p = 3 for ball, p = 10/3 for roller.
 * L10 = (C/P)^p millions of revolutions, L10h = 10⁶·L10/(60·n) hours,
 * adjusted L = a1·a23·L10.
 *
 * Failures are returned as codes: C, P, n non-positive, unknown kind, coefficients
 * non-positive.
 */
final class BearingLifeSolver
{
    public const FORMAT = 'ithink-bearing-life/1';

    private const KINDS = ['ball' => 3.0, 'roller' => 10.0 / 3.0];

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
     * @param array{C:float,P:float,n:float,kind?:string,a1?:float,a23?:float} $b
     * @return array{ok:bool,p:?float,l10:?float,l10h:?float,adjusted:?float,error:?string}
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
        $c = (float)($b['C'] ?? 0.0);
        $p = (float)($b['P'] ?? 0.0);
        $n = (float)($b['n'] ?? 0.0);
        $kind = (string)($b['kind'] ?? 'ball');

        if ($c <= 0.0) return $this->fail('C');
        if ($p <= 0.0) return $this->fail('P');
        if ($n <= 0.0) return $this->fail('n');
        if (!array_key_exists($kind, self::KINDS)) return $this->fail('kind');

        $a1 = (float)($b['a1'] ?? 1.0);
        $a23 = (float)($b['a23'] ?? 1.0);
        if ($a1 <= 0.0) return $this->fail('a1');
        if ($a23 <= 0.0) return $this->fail('a23');

        $exponent = self::KINDS[$kind];
        $l10 = ($c / $p) ** $exponent;
        $l10h = 1e6 * $l10 / (60.0 * $n);
        $adjusted = $a1 * $a23 * $l10;

        return [
            'ok' => true,
            'p' => $exponent,
            'l10' => $l10,
            'l10h' => $l10h,
            'adjusted' => $adjusted,
            'error' => null,
        ];
    }

    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'p' => null,
            'l10' => null,
            'l10h' => null,
            'adjusted' => null,
            'error' => $error,
        ];
    }
}
