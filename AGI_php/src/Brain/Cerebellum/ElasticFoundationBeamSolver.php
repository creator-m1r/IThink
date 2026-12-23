<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

/**
 * Beam on an elastic (Winkler) foundation: deflection and moment along length.
 *
 * Input `['L'=>mm,'E'=>MPa,'I'=>mm^4,'k'=>N/mm^2,'loads'=>[['x'=>mm,'P'=>N],...],
 * 'steps'=>count,'end'=>'cantilever|pinned']`. The equation EI*y'''' + k*y = q
 * is solved by finite differences with step h = L/(steps-1). Discrete bending
 * energy gives a symmetric banded matrix (half-bandwidth 2), solved by
 * Cholesky without a dense matrix. Cantilever is fixed at x = 0 and free at
 * x = L; pinned has hinges at both ends.
 *
 * Deflection is positive downward; moment M = E*I*y'' is taken by absolute
 * value in max_moment. Support reactions follow from equilibrium with the
 * foundation reaction. Failures are error codes: L, E, I, k, steps, load, end.
 */
final class ElasticFoundationBeamSolver
{
    public const FORMAT = 'ithink-elastic-foundation-beam/1';
    private const BAND = 2;
    private const TOL = 1e-12;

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
     * @param array{L:float,E:float,I:float,k:float,loads:array,steps:int,end:string} $scene
     * @return array{ok:bool,y:array,max_deflection:float,max_moment:float,reactions:array,error:?string}
     */
    public function solve(array $scene): array
    {
        try {
            return $this->run($scene);
        } catch (\Throwable $e) {
            return $this->fail('calculation');
        }
    }

    /**
     * @param array<string,mixed> $scene
     * @return array{ok:bool,y:array,max_deflection:float,max_moment:float,reactions:array,error:?string}
     */
    private function run(array $scene): array
    {
        $length = (float) ($scene['L'] ?? 0.0);
        $elastic = (float) ($scene['E'] ?? 0.0);
        $inertia = (float) ($scene['I'] ?? 0.0);
        $foundation = (float) ($scene['k'] ?? 0.0);
        $steps = (int) ($scene['steps'] ?? 0);
        $end = (string) ($scene['end'] ?? ($scene['support']['end'] ?? ''));

        if ($length <= 0.0) {
            return $this->fail('L');
        }
        if ($elastic <= 0.0) {
            return $this->fail('E');
        }
        if ($inertia <= 0.0) {
            return $this->fail('I');
        }
        if ($foundation <= 0.0) {
            return $this->fail('k');
        }
        if ($steps < 5) {
            return $this->fail('steps');
        }
        if ($end !== 'cantilever' && $end !== 'pinned') {
            return $this->fail('end');
        }

        $loads = array_values((array) ($scene['loads'] ?? []));
        foreach ($loads as $load) {
            $x = (float) ($load['x'] ?? 0.0);
            if ($x < 0.0 || $x > $length) {
                return $this->fail('load');
            }
        }

        $n = $steps;
        $h = $length / ($n - 1);
        $p = self::BAND;

        // Band of the matrix: A[i][k] is column j = i - p + k (k = 0..p), only j <= i.
        $matrix = array_fill(0, $n, [0.0, 0.0, 0.0]);
        $rhs = array_fill(0, $n, 0.0);

        $fixed = [];
        $fixed[0] = true;
        if ($end === 'pinned') {
            $fixed[$n - 1] = true;
        }

        // Discrete bending energy: kappa_i = (y_{i-1} - 2*y_i + y_{i+1})/h^2.
        for ($i = 0; $i <= $n - 2; $i++) {
            if ($i < 1 && $end !== 'cantilever') {
                continue;
            }
            $weight = $i === 0 ? 0.5 : 1.0;
            $coef = [];
            if ($i === 0) {
                // Clamped end: y0 = 0, y'0 = 0 via ghost node y_{-1} = y_1.
                $coef[1] = 2.0 / ($h * $h);
            } else {
                $coef[$i - 1] = 1.0 / ($h * $h);
                $coef[$i] = -2.0 / ($h * $h);
                if ($i + 1 < $n) {
                    $coef[$i + 1] = 1.0 / ($h * $h);
                }
            }
            $pref = $elastic * $inertia * $h * $weight;
            $keys = array_keys($coef);
            $count = count($keys);
            for ($u = 0; $u < $count; $u++) {
                for ($v = $u; $v < $count; $v++) {
                    $iu = $keys[$u];
                    $iv = $keys[$v];
                    $this->addBand($matrix, $fixed, $p, $iu, $iv, $pref * $coef[$iu] * $coef[$iv]);
                }
            }
        }

        // Foundation reaction k*y: diagonal k*h (half trapezoid weight at ends).
        for ($j = 0; $j < $n; $j++) {
            if (isset($fixed[$j])) {
                continue;
            }
            $weight = ($j === 0 || $j === $n - 1) ? 0.5 : 1.0;
            $this->addBand($matrix, $fixed, $p, $j, $j, $foundation * $h * $weight);
        }

        // Concentrated forces go to the nearest node.
        foreach ($loads as $load) {
            $x = (float) ($load['x'] ?? 0.0);
            $j = (int) round($x / $h);
            if ($j < 0) {
                $j = 0;
            }
            if ($j > $n - 1) {
                $j = $n - 1;
            }
            if (isset($fixed[$j])) {
                continue;
            }
            $rhs[$j] += (float) ($load['P'] ?? 0.0);
        }
        // A load at a fixed node goes directly into the support, not unknowns.

        // Fixed node rows are unit rows.
        foreach ($fixed as $node => $_) {
            $matrix[$node] = [0.0, 0.0, 0.0];
            $matrix[$node][$p] = 1.0;
            $rhs[$node] = 0.0;
        }

        $y = $this->solveBanded($matrix, $rhs, $p);
        if ($y === null) {
            return $this->fail('calculation');
        }

        $maxDeflection = 0.0;
        $yOut = [];
        foreach ($y as $value) {
            $value = $this->clean((float) $value);
            $yOut[] = $value;
            $maxDeflection = max($maxDeflection, abs($value));
        }

        $maxMoment = 0.0;
        for ($i = 0; $i < $n; $i++) {
            if ($i === 0) {
                $d2 = ($y[0] - 2.0 * $y[1] + $y[2]) / ($h * $h);
            } elseif ($i === $n - 1) {
                $d2 = ($y[$n - 3] - 2.0 * $y[$n - 2] + $y[$n - 1]) / ($h * $h);
            } else {
                $d2 = ($y[$i - 1] - 2.0 * $y[$i] + $y[$i + 1]) / ($h * $h);
            }
            $maxMoment = max($maxMoment, abs($elastic * $inertia * $d2));
        }

        // Equilibrium: support reactions = external load minus foundation reaction.
        $totalLoad = 0.0;
        $loadMoment = 0.0;
        foreach ($loads as $load) {
            $force = (float) ($load['P'] ?? 0.0);
            $x = (float) ($load['x'] ?? 0.0);
            $totalLoad += $force;
            $loadMoment += $force * $x;
        }
        $foundationForce = 0.0;
        $foundationMoment = 0.0;
        for ($j = 0; $j < $n; $j++) {
            $weight = ($j === 0 || $j === $n - 1) ? 0.5 : 1.0;
            $w = $foundation * $h * $weight * $y[$j];
            $foundationForce += $w;
            $foundationMoment += $w * ($j * $h);
        }

        $reactions = [];
        if ($end === 'pinned') {
            $right = ($loadMoment - $foundationMoment) / $length;
            $left = ($totalLoad - $foundationForce) - $right;
            $reactions[] = ['x' => 0.0, 'R' => $this->clean($left)];
            $reactions[] = ['x' => $this->clean($length), 'R' => $this->clean($right)];
        } else {
            $reactions[] = [
                'x' => 0.0,
                'R' => $this->clean($totalLoad - $foundationForce),
                'M' => $this->clean($loadMoment - $foundationMoment),
            ];
        }

        return [
            'ok' => true,
            'y' => $yOut,
            'max_deflection' => $this->clean($maxDeflection),
            'max_moment' => $this->clean($maxMoment),
            'reactions' => $reactions,
            'error' => null,
        ];
    }

    /** Add a value to the symmetric band (lower half only, j <= i). */
    private function addBand(array &$matrix, array $fixed, int $p, int $i, int $j, float $value): void
    {
        if (isset($fixed[$i]) || isset($fixed[$j])) {
            return;
        }
        if ($i < $j) {
            $tmp = $i;
            $i = $j;
            $j = $tmp;
        }
        $k = $j - ($i - $p);
        if ($k >= 0 && $k <= $p) {
            $matrix[$i][$k] += $value;
        }
    }

    private function getBand(array $matrix, int $i, int $j, int $p): float
    {
        if ($j < $i - $p || $j > $i) {
            return 0.0;
        }
        return $matrix[$i][$j - ($i - $p)] ?? 0.0;
    }

    private function setBand(array &$matrix, int $i, int $j, int $p, float $value): void
    {
        if ($j < $i - $p || $j > $i) {
            return;
        }
        $matrix[$i][$j - ($i - $p)] = $value;
    }

    /**
     * Cholesky for a symmetric positive-definite banded matrix and solution.
     *
     * @return array<int,float>|null
     */
    private function solveBanded(array $matrix, array $rhs, int $p): ?array
    {
        $n = count($rhs);
        $lower = array_fill(0, $n, [0.0, 0.0, 0.0]);

        for ($i = 0; $i < $n; $i++) {
            for ($j = max(0, $i - $p); $j <= $i; $j++) {
                $sum = $this->getBand($matrix, $i, $j, $p);
                $start = max(0, $i - $p, $j - $p);
                for ($t = $start; $t < $j; $t++) {
                    $sum -= $this->getBand($lower, $i, $t, $p) * $this->getBand($lower, $j, $t, $p);
                }
                if ($i === $j) {
                    if (!($sum > 1e-300)) {
                        return null;
                    }
                    $this->setBand($lower, $i, $j, $p, sqrt($sum));
                } else {
                    $pivot = $this->getBand($lower, $j, $j, $p);
                    if (abs($pivot) < 1e-300) {
                        return null;
                    }
                    $this->setBand($lower, $i, $j, $p, $sum / $pivot);
                }
            }
        }

        $z = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            $sum = $rhs[$i];
            for ($t = max(0, $i - $p); $t < $i; $t++) {
                $sum -= $this->getBand($lower, $i, $t, $p) * $z[$t];
            }
            $pivot = $this->getBand($lower, $i, $i, $p);
            if (abs($pivot) < 1e-300) {
                return null;
            }
            $z[$i] = $sum / $pivot;
        }

        $x = array_fill(0, $n, 0.0);
        for ($i = $n - 1; $i >= 0; $i--) {
            $sum = $z[$i];
            for ($t = $i + 1; $t <= min($n - 1, $i + $p); $t++) {
                $sum -= $this->getBand($lower, $t, $i, $p) * $x[$t];
            }
            $pivot = $this->getBand($lower, $i, $i, $p);
            if (abs($pivot) < 1e-300) {
                return null;
            }
            $x[$i] = $sum / $pivot;
        }

        return $x;
    }

    private function clean(float $value): float
    {
        return abs($value) < self::TOL ? 0.0 : $value;
    }

    /** @return array{ok:bool,y:array,max_deflection:float,max_moment:float,reactions:array,error:?string} */
    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'y' => [],
            'max_deflection' => 0.0,
            'max_moment' => 0.0,
            'reactions' => [],
            'error' => $error,
        ];
    }
}
