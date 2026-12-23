<?php
declare(strict_types=1);

/**
 * Подшипник качения: номинальная долговечность по динамической грузоподъёмности.
 *
 * Вход `['C'=>Н,'P'=>Н,'n'=>об/мин,'kind'=>'ball|roller','a1'=>1,'a23'=>1]`.
 *
 * Показатель: p = 3 для шарикового, p = 10/3 для роликового.
 * L10 = (C/P)^p млн оборотов, L10h = 10⁶·L10/(60·n) часов,
 * скорректированная L = a1·a23·L10.
 *
 * Отказы — кодом: C, P, n не положительны, неизвестный kind, коэффициенты не положительны.
 */
final class RitaBearing
{
    private const KINDS = ['ball' => 3.0, 'roller' => 10.0 / 3.0];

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
