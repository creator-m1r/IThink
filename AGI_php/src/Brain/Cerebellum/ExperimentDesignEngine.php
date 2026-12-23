<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Deterministic experiment design and measurement analysis over explicit data.
 *
 * Covers hypercube corners, Latin hypercube, Pareto evaluation, interval
 * dichotomy, Box-Behnken plans, quadratic response surfaces, mesh convergence,
 * kinematics angle grids and jamming/dead-point/collision verdicts. Plan
 * records live in explicit state; no experiment is executed and no database
 * or external bridge is used.
 */
final class ExperimentDesignEngine
{
    public const FORMAT = 'ithink-experiment-design/1';
    public const MAX_FACTORS = 4;
    public const MAX_RUNS = 16;
    public const KINEMATICS_MAX_ANGLES = 720;

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? null;
        $allowed = [
            'corners', 'lhs', 'evaluate', 'dichotomy', 'box_behnken',
            'fit_quadratic', 'predict_quadratic', 'mesh_convergence', 'refine_mesh',
            'kinematics_angles', 'kinematics_verdict', 'record',
            'record_kinematics', 'finish', 'plan', 'recent',
        ];
        if (!is_string($operation) || !in_array($operation, $allowed, true)) {
            throw new InvalidArgumentException('operation must be one of: ' . implode(', ', $allowed) . '.');
        }
        $state = $this->loadState($input['state'] ?? null);
        $result = match ($operation) {
            'corners' => ['plan' => $this->corners($this->factors($input['factors'] ?? null))],
            'lhs' => ['plan' => $this->lhs(
                $this->factors($input['factors'] ?? null),
                $this->intValue($input['runs'] ?? null, 'runs')
            )],
            'evaluate' => $this->evaluate(
                $this->runList($input['runs'] ?? null),
                $this->objectiveMap($input['maximize'] ?? null)
            ),
            'dichotomy' => $this->dichotomy(
                $this->factors($input['factor'] ?? null),
                $this->intervals($input['feasible'] ?? null),
                $this->intValue($input['probes'] ?? 5, 'probes')
            ),
            'box_behnken' => ['plan' => $this->boxBehnken(
                $this->factors($input['factors'] ?? null),
                $this->intValue($input['centers'] ?? 3, 'centers')
            )],
            'fit_quadratic' => ['model' => $this->fitQuadratic(
                $this->runList($input['runs'] ?? null),
                $this->requiredString($input, 'metric'),
                $this->factors($input['factors'] ?? null)
            )],
            'predict_quadratic' => ['prediction' => $this->predictQuadratic(
                is_array($input['model'] ?? null) ? $input['model'] : throw new InvalidArgumentException('model must be an array.'),
                is_array($input['values'] ?? null) ? $input['values'] : throw new InvalidArgumentException('values must be a map.')
            )],
            'mesh_convergence' => $this->meshConvergence(
                is_array($input['coarse'] ?? null) ? $input['coarse'] : throw new InvalidArgumentException('coarse must be an array.'),
                is_array($input['fine'] ?? null) ? $input['fine'] : throw new InvalidArgumentException('fine must be an array.'),
                $this->numberValue($input['tol'] ?? 0.08, 'tol')
            ),
            'refine_mesh' => ['spec' => $this->refineMesh(
                is_array($input['spec'] ?? null) ? $input['spec'] : throw new InvalidArgumentException('spec must be an array.'),
                $this->numberValue($input['factor'] ?? 1.5, 'factor')
            )],
            'kinematics_angles' => ['grid' => $this->kinematicsAngles(
                $this->numberValue($input['from_deg'] ?? 0.0, 'from_deg'),
                $this->numberValue($input['to_deg'] ?? 360.0, 'to_deg'),
                $this->numberValue($input['step_deg'] ?? 5.0, 'step_deg'),
                $input['inclusive'] ?? true
            )],
            'kinematics_verdict' => $this->kinematicsVerdict(
                $this->rowList($input['rows'] ?? null),
                $this->numberValue($input['min_transmission_deg'] ?? 5.0, 'min_transmission_deg'),
                $this->numberValue($input['min_gap'] ?? 0.0, 'min_gap')
            ),
            'record' => $this->recordFromInput($state, $input),
            'record_kinematics' => $this->recordKinematicsFromInput($state, $input),
            'finish' => $this->finish(
                $state,
                $this->requiredString($input, 'plan_id'),
                $this->requiredString($input, 'verdict'),
                $input['surrogate'] ?? '',
                $input['runs'] ?? []
            ),
            'plan' => ['plan' => $this->plan($state, $this->requiredString($input, 'plan_id'))],
            'recent' => ['recent' => $this->recent(
                $state,
                $this->requiredString($input, 'session'),
                $this->intValue($input['limit'] ?? 5, 'limit')
            )],
        };
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'state' => $state,
            'experiments_executed' => false,
            'persisted' => false,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,array{0:float,1:float}> $factors
     * @return list<array{values:array<string,float>}>
     */
    public function corners(array $factors): array
    {
        $names = array_keys($factors);
        $k = count($names);
        $out = [];
        for ($mask = 0; $mask < (1 << $k); $mask++) {
            $values = [];
            foreach ($names as $i => $name) {
                $values[$name] = (($mask >> $i) & 1) ? (float) $factors[$name][1] : (float) $factors[$name][0];
            }
            $out[] = ['values' => $values];
        }
        return $out;
    }

    /**
     * @param array<string,array{0:float,1:float}> $factors
     * @return list<array{values:array<string,float>}>
     */
    public function lhs(array $factors, int $runs): array
    {
        $runs = max(1, min(self::MAX_RUNS, $runs));
        $names = array_keys($factors);
        $out = [];
        for ($i = 0; $i < $runs; $i++) {
            $values = [];
            foreach ($names as $j => $name) {
                $perm = $this->permutation($i, $runs, $j + 1);
                [$lo, $hi] = [(float) $factors[$name][0], (float) $factors[$name][1]];
                $values[$name] = round($lo + ($perm + 0.5) / $runs * ($hi - $lo), 6);
            }
            $out[] = ['values' => $values];
        }
        return $out;
    }

    private function permutation(int $i, int $runs, int $offset): int
    {
        $step = 1;
        for ($s = 3; $s < $runs; $s++) {
            if ($this->gcd($s, $runs) === 1) {
                $step = $s;
                break;
            }
        }
        return (($step * $i) + ($offset - 1)) % $runs;
    }

    private function gcd(int $a, int $b): int
    {
        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }
        return abs($a);
    }

    /**
     * @param list<array{values:array<string,float>,metrics:array<string,float>}> $runs
     * @param array<string,int> $maximize
     * @return array{best:?array,pareto:list<array>}
     */
    public function evaluate(array $runs, array $maximize): array
    {
        if ($runs === []) {
            return ['best' => null, 'pareto' => []];
        }
        foreach (array_keys($maximize) as $metric) {
            $known = false;
            foreach ($runs as $run) {
                if (array_key_exists((string) $metric, $run['metrics'] ?? [])) {
                    $known = true;
                    break;
                }
            }
            if (!$known) {
                throw new InvalidArgumentException('unknown metric: ' . (string) $metric);
            }
        }
        $better = static function (array $a, array $b) use ($maximize): bool {
            $strict = false;
            foreach ($maximize as $metric => $direction) {
                $va = (float) ($a['metrics'][$metric] ?? 0.0);
                $vb = (float) ($b['metrics'][$metric] ?? 0.0);
                if ($direction >= 0 ? $va < $vb : $va > $vb) {
                    return false;
                }
                if ($va !== $vb) {
                    $strict = true;
                }
            }
            return $strict || $a == $b;
        };
        $pareto = [];
        foreach ($runs as $run) {
            $dominated = false;
            foreach ($runs as $other) {
                if ($other !== $run && $better($other, $run) && !$better($run, $other)) {
                    $dominated = true;
                    break;
                }
            }
            if (!$dominated) {
                $pareto[] = $run;
            }
        }
        $score = static function (array $run) use ($maximize): float {
            $sum = 0.0;
            foreach ($maximize as $metric => $direction) {
                $sum += $direction * (float) ($run['metrics'][$metric] ?? 0.0);
            }
            return $sum;
        };
        usort($pareto, static fn (array $a, array $b): float => $score($b) <=> $score($a));
        return ['best' => $pareto[0] ?? null, 'pareto' => $pareto];
    }

    /**
     * @param array<string,array{0:float,1:float}> $factor
     * @param list<array{0:float,1:float}> $feasible
     * @return array<string,mixed>
     */
    public function dichotomy(array $factor, array $feasible, int $probes = 5): array
    {
        if (count($factor) !== 1) {
            throw new InvalidArgumentException('dichotomy needs exactly one factor');
        }
        $name = (string) array_key_first($factor);
        $lo = (float) $factor[$name][0];
        $hi = (float) $factor[$name][1];
        $limit = max(2, min(20, $probes));
        $points = [];
        $eval = function (float $x) use ($feasible, $name, &$points): bool {
            $points[] = ['values' => [$name => $x]];
            foreach ($feasible as [$left, $right]) {
                if ($x >= $left && $x <= $right) {
                    return true;
                }
            }
            return false;
        };
        $head = ['name' => $name, 'lo' => $lo, 'hi' => $hi];
        if (!$eval($hi)) {
            return $head + ['found' => null, 'verdict' => 'infeasible', 'probes' => count($points), 'points' => $points];
        }
        if ($eval($lo)) {
            return $head + ['found' => $lo, 'verdict' => 'confirmed', 'probes' => count($points), 'points' => $points];
        }
        $left = $lo;
        $right = $hi;
        while (count($points) < $limit) {
            $mid = ($left + $right) / 2.0;
            if ($mid <= $left || $mid >= $right) {
                break;
            }
            if ($eval($mid)) {
                $right = $mid;
            } else {
                $left = $mid;
            }
        }
        return $head + ['found' => $right, 'verdict' => 'confirmed', 'probes' => count($points), 'points' => $points];
    }

    private function codeToValue(array $bounds, int $code): float
    {
        $lo = (float) $bounds[0];
        $hi = (float) $bounds[1];
        if ($code < 0) {
            return $lo;
        }
        if ($code > 0) {
            return $hi;
        }
        return ($lo + $hi) / 2.0;
    }

    private function coded(array $factors, array $values, string $name): float
    {
        $lo = (float) $factors[$name][0];
        $hi = (float) $factors[$name][1];
        $mid = ($lo + $hi) / 2.0;
        $half = ($hi - $lo) / 2.0;
        return $half != 0.0 ? ((float) ($values[$name] ?? $mid) - $mid) / $half : 0.0;
    }

    /**
     * @param array<string,array{0:float,1:float}> $factors
     * @return list<array{values:array<string,float>}>
     */
    public function boxBehnken(array $factors, int $centers = 3): array
    {
        $names = array_keys($factors);
        $k = count($names);
        if ($k < 2 || $k > 3) {
            throw new InvalidArgumentException('box-behnken supports two or three factors');
        }
        $centers = max(1, min(5, $centers));
        $out = [];
        for ($i = 0; $i < $k; $i++) {
            for ($j = $i + 1; $j < $k; $j++) {
                foreach ([-1, 1] as $si) {
                    foreach ([-1, 1] as $sj) {
                        $values = [];
                        foreach ($names as $idx => $name) {
                            $values[$name] = $this->codeToValue($factors[$name], $idx === $i ? $si : ($idx === $j ? $sj : 0));
                        }
                        $out[] = ['values' => $values];
                    }
                }
            }
        }
        $center = [];
        foreach ($names as $name) {
            $center[$name] = $this->codeToValue($factors[$name], 0);
        }
        for ($c = 0; $c < $centers; $c++) {
            $out[] = ['values' => $center];
        }
        return $out;
    }

    /** @param list<string> $names */
    private function quadraticTerms(array $names, array $coded): array
    {
        $terms = [1.0];
        foreach ($names as $name) {
            $terms[] = $coded[$name];
        }
        $k = count($names);
        for ($i = 0; $i < $k; $i++) {
            for ($j = $i + 1; $j < $k; $j++) {
                $terms[] = $coded[$names[$i]] * $coded[$names[$j]];
            }
        }
        return $terms;
    }

    /** @param list<string> $names */
    private function quadraticLabels(array $names): array
    {
        $labels = ['b0'];
        foreach ($names as $name) {
            $labels[] = 'b_' . $name;
        }
        $k = count($names);
        for ($i = 0; $i < $k; $i++) {
            for ($j = $i + 1; $j < $k; $j++) {
                $labels[] = 'b_' . $names[$i] . ':' . $names[$j];
            }
        }
        return $labels;
    }

    /**
     * @param list<array{values:array<string,float>,metrics:array<string,float>}> $runs
     * @param array<string,array{0:float,1:float}> $factors
     * @return array{labels:list<string>,coeff:array<string,float>,factors:array<string,array{0:float,1:float}>}|null
     */
    public function fitQuadratic(array $runs, string $metric, array $factors): ?array
    {
        $names = array_keys($factors);
        $rows = [];
        $y = [];
        foreach ($runs as $run) {
            if (!array_key_exists($metric, $run['metrics'] ?? [])) {
                continue;
            }
            $coded = [];
            foreach ($names as $name) {
                $coded[$name] = $this->coded($factors, $run['values'] ?? [], (string) $name);
            }
            $rows[] = $this->quadraticTerms($names, $coded);
            $y[] = (float) $run['metrics'][$metric];
        }
        if ($rows === []) {
            return null;
        }
        $n = count($rows[0]);
        if (count($rows) < $n) {
            return null;
        }
        $matrix = array_fill(0, $n, array_fill(0, $n, 0.0));
        $vector = array_fill(0, $n, 0.0);
        foreach ($rows as $ri => $row) {
            for ($a = 0; $a < $n; $a++) {
                $vector[$a] += $row[$a] * $y[$ri];
                for ($c = 0; $c < $n; $c++) {
                    $matrix[$a][$c] += $row[$a] * $row[$c];
                }
            }
        }
        $solution = $this->solveLinear($matrix, $vector);
        if ($solution === null) {
            return null;
        }
        $labels = $this->quadraticLabels($names);
        $coeff = [];
        foreach ($labels as $i => $label) {
            $coeff[$label] = round($solution[$i], 9);
        }
        return ['labels' => $labels, 'coeff' => $coeff, 'factors' => $factors];
    }

    /** @param array<string,mixed> $model
     *  @param array<string,mixed> $values */
    public function predictQuadratic(array $model, array $values): float
    {
        if (!is_array($model['factors'] ?? null) || !is_array($model['coeff'] ?? null)) {
            throw new InvalidArgumentException('invalid model');
        }
        $factors = $this->factors($model['factors']);
        $names = array_keys($factors);
        $coded = [];
        foreach ($names as $name) {
            if (!array_key_exists($name, $values)) {
                throw new InvalidArgumentException('missing factor: ' . $name);
            }
            $coded[$name] = $this->coded($factors, $values, $name);
        }
        $terms = $this->quadraticTerms($names, $coded);
        $labels = $model['labels'] ?? $this->quadraticLabels($names);
        if (!is_array($labels) || !array_is_list($labels)) {
            throw new InvalidArgumentException('invalid model labels');
        }
        $sum = 0.0;
        foreach ($labels as $i => $label) {
            if (!is_string($label)) {
                throw new InvalidArgumentException('invalid model label');
            }
            $sum += (float) ($model['coeff'][$label] ?? 0.0) * $terms[$i];
        }
        return $sum;
    }

    /** @param list<list<float>> $matrix
     *  @param list<float> $vector
     *  @return list<float>|null */
    private function solveLinear(array $matrix, array $vector): ?array
    {
        $n = count($vector);
        for ($col = 0; $col < $n; $col++) {
            $pivot = $col;
            $best = abs((float) $matrix[$col][$col]);
            for ($r = $col + 1; $r < $n; $r++) {
                if (abs((float) $matrix[$r][$col]) > $best) {
                    $best = abs((float) $matrix[$r][$col]);
                    $pivot = $r;
                }
            }
            if ($best < 1e-12) {
                return null;
            }
            if ($pivot !== $col) {
                [$matrix[$pivot], $matrix[$col]] = [$matrix[$col], $matrix[$pivot]];
                [$vector[$pivot], $vector[$col]] = [$vector[$col], $vector[$pivot]];
            }
            for ($r = 0; $r < $n; $r++) {
                if ($r === $col) {
                    continue;
                }
                $f = (float) $matrix[$r][$col] / (float) $matrix[$col][$col];
                if ($f === 0.0) {
                    continue;
                }
                for ($c = $col; $c < $n; $c++) {
                    $matrix[$r][$c] = (float) $matrix[$r][$c] - $f * (float) $matrix[$col][$c];
                }
                $vector[$r] = (float) $vector[$r] - $f * (float) $vector[$col];
            }
        }
        $x = [];
        for ($i = 0; $i < $n; $i++) {
            $x[$i] = (float) $vector[$i] / (float) $matrix[$i][$i];
        }
        return $x;
    }

    private static function peakStress(array $run): float
    {
        $metrics = $run['metrics'] ?? ($run['static'] ?? $run);
        if (!is_array($metrics)) {
            return 0.0;
        }
        foreach (['p99', 'p99_mises_mpa', 'mises', 'max_mises_mpa', 'maxStressMPa'] as $key) {
            if (isset($metrics[$key]) && (float) $metrics[$key] > 0.0) {
                return (float) $metrics[$key];
            }
        }
        return 0.0;
    }

    public function meshConvergence(array $coarse, array $fine, float $tol = 0.08): array
    {
        if ($tol <= 0.0) {
            throw new InvalidArgumentException('tol must be positive');
        }
        $c = self::peakStress($coarse);
        $f = self::peakStress($fine);
        if ($c <= 0.0) {
            throw new InvalidArgumentException('coarse stress must be positive');
        }
        if ($f <= 0.0) {
            throw new InvalidArgumentException('fine stress must be positive');
        }
        $delta = abs($f - $c) / $c;
        $converged = $delta <= $tol;
        return [
            'coarse' => $c,
            'fine' => $f,
            'delta' => $delta,
            'converged' => $converged,
            'verdict' => $converged ? 'confirmed' : 'mesh_sensitive',
            'conserve' => $f > $c ? $f / $c : 1.0,
        ];
    }

    public function refineMesh(array $spec, float $factor = 1.5): array
    {
        if ($factor <= 1.0) {
            throw new InvalidArgumentException('mesh factor must exceed one');
        }
        $h = (float) ($spec['element_mm'] ?? 0.0);
        if ($h <= 0.0) {
            throw new InvalidArgumentException('spec element_mm must be positive');
        }
        $spec['element_mm'] = round($h / $factor, 6);
        return $spec;
    }

    public function kinematicsAngles(float $fromDeg = 0.0, float $toDeg = 360.0, float $stepDeg = 5.0, mixed $inclusive = true): array
    {
        if (!is_bool($inclusive)) {
            throw new InvalidArgumentException('inclusive must be boolean');
        }
        if ($stepDeg <= 0.0) {
            throw new InvalidArgumentException('step must be positive');
        }
        if ($toDeg < $fromDeg) {
            throw new InvalidArgumentException('to < from');
        }
        if (($toDeg - $fromDeg) / $stepDeg + 1.0 > self::KINEMATICS_MAX_ANGLES) {
            throw new InvalidArgumentException('too many angles');
        }
        $angles = [];
        for ($i = 0;; $i++) {
            $x = $fromDeg + $i * $stepDeg;
            if ($x > $toDeg + 1e-9) {
                break;
            }
            $angles[] = round($x, 6);
        }
        $closed = ($toDeg - $fromDeg) >= 360.0 - 1e-9;
        if (!$inclusive && $closed && count($angles) > 1) {
            array_pop($angles);
        }
        return [
            'fromDeg' => $fromDeg,
            'toDeg' => $toDeg,
            'stepDeg' => $stepDeg,
            'inclusive' => $inclusive,
            'closed' => $closed,
            'count' => count($angles),
            'angles' => $angles,
        ];
    }

    public function kinematicsVerdict(array $rows, float $minTransmissionDeg = 5.0, float $minGap = 0.0): array
    {
        if ($minTransmissionDeg < 0.0) {
            throw new InvalidArgumentException('min transmission must not be negative');
        }
        if ($minGap < 0.0) {
            throw new InvalidArgumentException('min gap must not be negative');
        }
        $locked = [];
        $dead = [];
        $hits = [];
        $minMu = null;
        $minGapSeen = null;
        $ok = 0;
        foreach ($rows as $row) {
            $deg = (float) ($row['deg'] ?? 0.0);
            $alive = !isset($row['ok']) || (bool) $row['ok'];
            if (!$alive || !empty($row['locked'])) {
                $locked[] = $deg;
                continue;
            }
            $ok++;
            if (array_key_exists('muDeg', $row) && $row['muDeg'] !== null) {
                $mu = (float) $row['muDeg'];
                if ($minMu === null || $mu < $minMu) {
                    $minMu = $mu;
                }
                if ($mu < $minTransmissionDeg) {
                    $dead[] = ['deg' => $deg, 'muDeg' => round($mu, 6)];
                }
            }
            if (array_key_exists('gapMm', $row) && $row['gapMm'] !== null) {
                $gap = (float) $row['gapMm'];
                if ($minGapSeen === null || $gap < $minGapSeen) {
                    $minGapSeen = $gap;
                }
                if ($gap < $minGap) {
                    $hits[] = ['deg' => $deg, 'gapMm' => round($gap, 6)];
                }
            }
        }
        $verdict = $locked !== [] ? 'jamming' : ($dead !== [] ? 'dead_point' : ($hits !== [] ? 'collision' : 'confirmed'));
        return [
            'verdict' => $verdict,
            'counts' => [
                'angles' => count($rows),
                'ok' => $ok,
                'locked' => count($locked),
                'dead_points' => count($dead),
                'collisions' => count($hits),
            ],
            'locked' => $locked,
            'dead_points' => $dead,
            'collisions' => $hits,
            'min_mu_deg' => $minMu !== null ? round($minMu, 6) : null,
            'min_gap_mm' => $minGapSeen !== null ? round($minGapSeen, 6) : null,
            'full_turn' => $locked === [] && count($rows) > 1
                && abs((float) ($rows[count($rows) - 1]['deg'] ?? 0.0) - (float) ($rows[0]['deg'] ?? 0.0)) >= 360.0 - 1e-9,
        ];
    }

    private function recordFromInput(array &$state, array $input): array
    {
        $planId = $this->record(
            $state,
            $this->requiredString($input, 'session'),
            $this->requiredString($input, 'bench'),
            $this->requiredString($input, 'hypothesis'),
            is_array($input['factors'] ?? null) ? $input['factors'] : throw new InvalidArgumentException('factors must be an array.'),
            $this->listValue($input['runs'] ?? null, 'runs'),
            $input['verdict'] ?? 'pending',
            $input['surrogate'] ?? '',
            $this->intValue($input['now'] ?? time(), 'now')
        );
        return ['plan_id' => $planId];
    }

    private function recordKinematicsFromInput(array &$state, array $input): array
    {
        $plan = is_array($input['plan'] ?? null) ? $input['plan'] : throw new InvalidArgumentException('plan must be an array.');
        $rows = $this->listValue($input['rows'] ?? null, 'rows');
        $angles = is_array($plan['angles'] ?? null) ? $plan['angles'] : [];
        $lo = $angles !== [] ? (float) $angles[0] : 0.0;
        $hi = $angles !== [] ? (float) $angles[count($angles) - 1] : 0.0;
        $planId = $this->record(
            $state,
            $this->requiredString($input, 'session'),
            'kinematics',
            $this->requiredString($input, 'hypothesis'),
            ['phi' => [$lo, $hi]],
            $rows,
            $input['verdict'] ?? 'pending',
            $input['surrogate'] ?? '',
            $this->intValue($input['now'] ?? time(), 'now')
        );
        return ['plan_id' => $planId];
    }

    private function record(
        array &$state,
        string $session,
        string $bench,
        string $hypothesis,
        array $factors,
        array $runs,
        mixed $verdict,
        mixed $surrogate,
        int $now
    ): string {
        if (!is_string($verdict) || !is_string($surrogate)) {
            throw new InvalidArgumentException('verdict and surrogate must be strings.');
        }
        $encodedFactors = (string) json_encode($factors, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
        $id = 'lp:' . substr(sha1($session . "\0" . $bench . "\0" . $encodedFactors . "\0" . count($runs) . "\0" . $now), 0, 16);
        $state['plans'][$id] = [
            'plan_id' => $id,
            'session' => $session,
            'bench' => mb_substr($bench, 0, 24),
            'hypothesis' => mb_substr($hypothesis, 0, 2000),
            'factors' => $factors,
            'runs' => $runs,
            'verdict' => $verdict,
            'surrogate' => $surrogate,
            'created_at' => $now,
        ];
        return $id;
    }

    private function finish(array &$state, string $planId, string $verdict, mixed $surrogate, mixed $runs): array
    {
        if (!in_array($verdict, ['pending', 'confirmed', 'refuted', 'mesh_sensitive', 'infeasible'], true)) {
            throw new InvalidArgumentException('unknown verdict');
        }
        if (!is_string($surrogate)) {
            throw new InvalidArgumentException('surrogate must be a string.');
        }
        $runs = $this->listValue($runs, 'runs');
        if (!isset($state['plans'][$planId])) {
            return ['updated' => false, 'plan_id' => $planId];
        }
        $state['plans'][$planId]['verdict'] = $verdict;
        $state['plans'][$planId]['surrogate'] = $surrogate;
        $state['plans'][$planId]['runs'] = $runs;
        return ['updated' => true, 'plan_id' => $planId];
    }

    private function plan(array $state, string $planId): ?array
    {
        $row = $state['plans'][$planId] ?? null;
        if ($row === null) {
            return null;
        }
        return [
            'plan_id' => $row['plan_id'],
            'session' => $row['session'],
            'bench' => $row['bench'],
            'hypothesis' => $row['hypothesis'],
            'factors' => $row['factors'],
            'runs' => $row['runs'],
            'verdict' => $row['verdict'],
            'surrogate' => $row['surrogate'],
        ];
    }

    private function recent(array $state, string $session, int $limit = 5): array
    {
        $rows = [];
        foreach ($state['plans'] as $row) {
            if ($row['session'] === $session) {
                $rows[] = $row;
            }
        }
        usort($rows, static fn (array $a, array $b): int => $b['created_at'] <=> $a['created_at']
            ?: strcmp($a['plan_id'], $b['plan_id']));
        $rows = array_slice($rows, 0, max(1, min(50, $limit)));
        return array_map(static fn (array $row): array => [
            'plan_id' => $row['plan_id'],
            'bench' => $row['bench'],
            'hypothesis' => $row['hypothesis'],
            'verdict' => $row['verdict'],
            'runs' => count($row['runs']),
        ], $rows);
    }

    private function loadState(mixed $value): array
    {
        $default = ['plans' => []];
        if ($value === null) {
            return $default;
        }
        if (!is_array($value)) {
            throw new InvalidArgumentException('state must be an array.');
        }
        if (isset($value['plans'])) {
            if (!is_array($value['plans'])) {
                throw new InvalidArgumentException('state.plans must be a map.');
            }
            foreach ($value['plans'] as $id => $row) {
                if (!is_string($id) || !is_array($row)) {
                    throw new InvalidArgumentException('state.plans must map ids to plan rows.');
                }
                foreach (['plan_id', 'session', 'bench', 'hypothesis', 'verdict', 'surrogate'] as $field) {
                    if (!is_string($row[$field] ?? null)) {
                        throw new InvalidArgumentException('state plan requires string ' . $field . '.');
                    }
                }
                if (!is_array($row['factors'] ?? null) || !is_array($row['runs'] ?? null)
                    || !is_int($row['created_at'] ?? null)) {
                    throw new InvalidArgumentException('state plan requires factors, runs arrays and integer created_at.');
                }
                $default['plans'][$id] = $row;
            }
        }
        return $default;
    }

    /** @return array<string,array{0:float,1:float}> */
    private function factors(mixed $value): array
    {
        if (!is_array($value) || $value === []) {
            throw new InvalidArgumentException('no factors');
        }
        if (count($value) > self::MAX_FACTORS) {
            throw new InvalidArgumentException('too many factors');
        }
        $out = [];
        foreach ($value as $name => $pair) {
            if (!is_string($name) || trim($name) === '') {
                throw new InvalidArgumentException('factor names must be non-empty strings.');
            }
            if (!is_array($pair) || count($pair) !== 2 || !array_is_list($pair)
                || (!is_int($pair[0]) && !is_float($pair[0])) || (!is_int($pair[1]) && !is_float($pair[1]))) {
                throw new InvalidArgumentException('factor bounds must be [lo, hi]: ' . $name);
            }
            if ((float) $pair[0] > (float) $pair[1]) {
                throw new InvalidArgumentException('factor lo > hi: ' . $name);
            }
            $out[$name] = [(float) $pair[0], (float) $pair[1]];
        }
        return $out;
    }

    /** @return list<array{0:float,1:float}> */
    private function intervals(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value) || $value === []) {
            throw new InvalidArgumentException('feasible must be a non-empty list of intervals.');
        }
        $out = [];
        foreach ($value as $index => $interval) {
            if (!is_array($interval)) {
                throw new InvalidArgumentException('feasible[' . $index . '] must be an interval.');
            }
            $lo = $interval['lo'] ?? ($interval[0] ?? null);
            $hi = $interval['hi'] ?? ($interval[1] ?? null);
            if ((!is_int($lo) && !is_float($lo)) || (!is_int($hi) && !is_float($hi)) || (float) $lo > (float) $hi) {
                throw new InvalidArgumentException('feasible[' . $index . '] requires numeric lo <= hi.');
            }
            $out[] = [(float) $lo, (float) $hi];
        }
        return $out;
    }

    /** @return list<array<string,mixed>> */
    private function runList(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('runs must be a list.');
        }
        $out = [];
        foreach ($value as $index => $run) {
            if (!is_array($run)) {
                throw new InvalidArgumentException('runs[' . $index . '] must be an array.');
            }
            $metrics = $run['metrics'] ?? [];
            if (!is_array($metrics)) {
                throw new InvalidArgumentException('runs[' . $index . '].metrics must be a map.');
            }
            foreach ($metrics as $key => $metric) {
                if (!is_string($key) || (!is_int($metric) && !is_float($metric))) {
                    throw new InvalidArgumentException('runs[' . $index . '].metrics must map strings to numbers.');
                }
            }
            $values = $run['values'] ?? [];
            if (!is_array($values)) {
                throw new InvalidArgumentException('runs[' . $index . '].values must be a map.');
            }
            $out[] = $run;
        }
        return $out;
    }

    /** @return array<string,int> */
    private function objectiveMap(mixed $value): array
    {
        if (!is_array($value) || $value === []) {
            throw new InvalidArgumentException('maximize must be a non-empty map.');
        }
        $out = [];
        foreach ($value as $metric => $direction) {
            if (!is_string($metric) || trim($metric) === '' || (!is_int($direction) && !is_float($direction))) {
                throw new InvalidArgumentException('maximize must map metrics to numeric directions.');
            }
            $out[$metric] = (int) $direction;
        }
        return $out;
    }

    /** @return list<array<string,mixed>> */
    private function rowList(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('rows must be a list.');
        }
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('rows[' . $index . '] must be an array.');
            }
        }
        return $value;
    }

    /** @return list<mixed> */
    private function listValue(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        return $value;
    }

    private function requiredString(array $input, string $field): string
    {
        $value = $input[$field] ?? null;
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be a non-empty string.');
        }
        return $value;
    }

    private function intValue(mixed $value, string $field): int
    {
        if (!is_int($value)) {
            throw new InvalidArgumentException($field . ' must be an integer.');
        }
        return $value;
    }

    private function numberValue(mixed $value, string $field): float
    {
        if (!is_int($value) && !is_float($value)) {
            throw new InvalidArgumentException($field . ' must be numeric.');
        }
        return (float) $value;
    }
}
