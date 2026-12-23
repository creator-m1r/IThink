<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Multidimensional sensitivity analysis and structural robustness reserve.
 *
 * Limit-state conditions are expressions g_k(x) over structural variables;
 * the sign convention is g_k <= 0 satisfied, g_k > 0 violated. The
 * sensitivity matrix J[k][i] = dg_k/dx_i is computed by central finite
 * differences per variable; logarithmic sensitivity (elasticity)
 * S_ki = (x_i / g_k) * dg_k/dx_i shows which variable moves a condition
 * strongest and its direction.
 *
 * Overload test: external loads (`kind = load` or explicit `loads` list) are
 * scaled by (1 +/- load_factor), default +20%; conditions are recalculated,
 * and the linear estimate gives the reserve before failure. The structure
 * status is `robust` (reserve >= threshold), `fragile` (satisfied but reserve
 * below threshold) or `violated` (already violated). Condition expressions and
 * limits come from data.
 */
final class RobustSensitivitySweep
{
    public const FORMAT = 'ithink-robustness-sweep/1';

    /** Default overload test: +/-20%. */
    public const DEFAULT_LOAD_FACTOR = 0.2;
    /** "Fragile" threshold: reserve below 10% makes the structure fragile. */
    public const DEFAULT_ROBUST_MARGIN = 0.1;
    /** Relative step of the central difference; bounded below by an absolute floor. */
    private const REL_STEP = 1e-5;
    private const FLOOR_STEP = 1e-7;
    private const EPS = 1e-12;
    private const LOAD_KIND = 'load';

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $allowed = ['operation', 'model', 'options', 'value'];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown robustness sweep field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'sweep';
        if (!is_string($operation) || !in_array($operation, ['sweep', 'overload', 'number'], true)) {
            throw new InvalidArgumentException('operation must be sweep, overload or number.');
        }
        if ($operation === 'number') {
            $value = $input['value'] ?? null;
            if (!is_int($value) && !is_float($value)) {
                throw new InvalidArgumentException('value must be a number.');
            }
            $result = self::number((float) $value);
        } else {
            $model = $input['model'] ?? null;
            if (!is_array($model)) {
                throw new InvalidArgumentException('model must be an array.');
            }
            $options = $input['options'] ?? [];
            if (!is_array($options)) {
                throw new InvalidArgumentException('options must be an array.');
            }
            $result = $operation === 'sweep' ? $this->sweep($model, $options) : $this->overload($model, $options);
        }
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * Full analysis: condition values, matrix dg_k/dx_i, elasticities,
     * overload test and robustness status.
     *
     * @param array{variables?:mixed,constraints?:mixed,loads?:list<string>,load_factor?:float,robust_margin?:float} $model
     * @param array{load_factor?:float,robust_margin?:float,step?:float} $options
     * @return array{ok:bool,error:?string,warnings:list<string>,variables:list<array<string,mixed>>,constraints:list<array<string,mixed>>,jacobian:list<list<float>>,gradients:list<array<string,mixed>>,loads:list<string>,overload:?array,robustness:?array}
     */
    public function sweep(array $model, array $options = []): array
    {
        try {
            return $this->run($model, $options);
        } catch (\Throwable $e) {
            return $this->fail('calculation error');
        }
    }

    /** Only the overload test: same calculation, answer reduced to overload block and status. */
    public function overload(array $model, array $options = []): array
    {
        $r = $this->sweep($model, $options);
        if (($r['ok'] ?? false) !== true) {
            return [
                'ok' => false,
                'error' => $r['error'],
                'factor' => null,
                'loads' => [],
                'overload' => null,
                'robustness' => null,
            ];
        }
        return [
            'ok' => true,
            'error' => null,
            'factor' => $r['overload']['factor'],
            'loads' => $r['loads'],
            'overload' => $r['overload'],
            'robustness' => $r['robustness'],
        ];
    }

    /**
     * Number as formula text without exponent: the expression parser accepts
     * only decimal notation. Used where a condition expression is assembled
     * programmatically, so no number is embedded in code.
     */
    public static function number(float $value): string
    {
        if (abs($value) < 1e-12) {
            return '0';
        }
        $s = rtrim(rtrim(sprintf('%.12F', $value), '0'), '.');
        return ($s === '' || $s === '-') ? '0' : $s;
    }

    /** @return array<string,mixed> */
    private function run(array $model, array $options): array
    {
        $vars = $this->variables($model['variables'] ?? $model['vars'] ?? $model['x'] ?? null);
        if (is_string($vars)) {
            return $this->fail($vars);
        }
        if ($vars === []) {
            return $this->fail('variables');
        }

        $cons = $this->constraints($model['constraints'] ?? $model['limits'] ?? $model['g'] ?? null);
        if (is_string($cons)) {
            return $this->fail($cons);
        }
        if ($cons === []) {
            return $this->fail('constraints');
        }

        $nameIndex = [];
        $base = [];
        foreach ($vars as $i => $v) {
            if (isset($nameIndex[$v['name']])) {
                return $this->fail('variable.duplicate');
            }
            $nameIndex[$v['name']] = $i;
            $base[$v['name']] = $v['value'];
        }
        $cNames = [];
        foreach ($cons as $c) {
            if (isset($cNames[$c['name']])) {
                return $this->fail('constraint.duplicate');
            }
            $cNames[$c['name']] = true;
        }

        foreach ($cons as $c) {
            foreach (ExpressionEvaluator::names($c['expression']) as $n) {
                if (!isset($nameIndex[$n])) {
                    return $this->fail('constraint.' . $c['name'] . '.variable');
                }
            }
        }

        $baseG = [];
        foreach ($cons as $c) {
            try {
                $baseG[] = ExpressionEvaluator::evaluate($c['expression'], $base);
            } catch (\InvalidArgumentException $e) {
                return $this->fail('constraint.' . $c['name'] . '.expression');
            }
        }

        $jacobian = [];
        foreach ($cons as $k => $c) {
            $row = [];
            foreach ($vars as $v) {
                $h = $v['step'] ?? max(abs($v['value']) * self::REL_STEP, self::FLOOR_STEP);
                $plus = $base;
                $plus[$v['name']] = $v['value'] + $h;
                $minus = $base;
                $minus[$v['name']] = $v['value'] - $h;
                try {
                    $fp = ExpressionEvaluator::evaluate($c['expression'], $plus);
                    $fm = ExpressionEvaluator::evaluate($c['expression'], $minus);
                } catch (\InvalidArgumentException $e) {
                    return $this->fail('constraint.' . $c['name'] . '.evaluate');
                }
                $row[] = ($fp - $fm) / (2.0 * $h);
            }
            $jacobian[] = $row;
        }

        $gradients = $this->gradients($cons, $vars, $baseG, $jacobian);
        $loads = $this->loadNames($model, $vars);
        [$overload, $robustness] = $this->robustness($cons, $vars, $baseG, $jacobian, $nameIndex, $loads, $model, $options);

        $outVars = [];
        foreach ($vars as $v) {
            $outVars[] = [
                'name' => $v['name'],
                'value' => $v['value'],
                'kind' => $v['kind'],
                'step' => $v['step'] ?? max(abs($v['value']) * self::REL_STEP, self::FLOOR_STEP),
            ];
        }
        $outCons = [];
        foreach ($cons as $k => $c) {
            $outCons[] = [
                'name' => $c['name'],
                'kind' => $c['kind'],
                'g' => $baseG[$k],
                'margin' => -$baseG[$k],
                'passed' => $baseG[$k] <= self::EPS,
            ];
        }

        return [
            'ok' => true,
            'error' => null,
            'warnings' => [],
            'variables' => $outVars,
            'constraints' => $outCons,
            'jacobian' => $jacobian,
            'gradients' => $gradients,
            'loads' => $loads,
            'overload' => $overload,
            'robustness' => $robustness,
        ];
    }

    /** @return list<array<string,mixed>>|string variable list or failure code */
    private function variables(mixed $raw): array|string
    {
        if (!is_array($raw) || $raw === []) {
            return 'variables';
        }
        $list = array_is_list($raw)
            ? array_values($raw)
            : array_map(
                static fn ($name, $value): array => ['name' => (string) $name, 'value' => $value],
                array_keys($raw),
                array_values($raw)
            );

        $out = [];
        foreach ($list as $i => $v) {
            if (is_string($v)) {
                $v = ['name' => $v];
            }
            if (!is_array($v)) {
                return 'variable.' . $i;
            }
            $name = $v['name'] ?? null;
            if (!is_string($name) || $name === '') {
                return 'variable.' . $i . '.name';
            }
            $value = $v['value'] ?? $v['nominal'] ?? $v['x'] ?? null;
            $value = $this->num($value);
            if ($value === null) {
                return 'variable.' . $i . '.value';
            }
            $step = null;
            if (array_key_exists('step', $v) && $v['step'] !== null) {
                $step = $this->num($v['step']);
                if ($step === null || $step <= 0.0) {
                    return 'variable.' . $i . '.step';
                }
            }
            $kind = isset($v['kind']) ? strtolower(trim((string) $v['kind'])) : '';
            $out[] = ['name' => $name, 'value' => $value, 'kind' => $kind, 'step' => $step];
        }
        return $out;
    }

    /** @return list<array{name:string,expression:string,kind:string}>|string conditions or failure code */
    private function constraints(mixed $raw): array|string
    {
        if (!is_array($raw) || $raw === []) {
            return 'constraints';
        }
        if (array_is_list($raw)) {
            $list = array_values($raw);
        } else {
            $list = [];
            foreach ($raw as $name => $expr) {
                if (is_array($expr)) {
                    $expr['name'] = $expr['name'] ?? (string) $name;
                    $list[] = $expr;
                } else {
                    $list[] = ['name' => (string) $name, 'expression' => $expr];
                }
            }
        }

        $out = [];
        foreach ($list as $i => $c) {
            if (is_string($c)) {
                $c = ['name' => 'g' . $i, 'expression' => $c];
            }
            if (!is_array($c)) {
                return 'constraint.' . $i;
            }
            $name = $c['name'] ?? ('g' . $i);
            if (!is_string($name) || $name === '') {
                return 'constraint.' . $i . '.name';
            }
            $expr = $c['expression'] ?? $c['expr'] ?? $c['g'] ?? null;
            if (!is_string($expr) || trim($expr) === '') {
                return 'constraint.' . $i . '.expression';
            }
            $kind = isset($c['kind']) ? strtolower(trim((string) $c['kind'])) : '';
            $out[] = ['name' => $name, 'expression' => $expr, 'kind' => $kind];
        }
        return $out;
    }

    /**
     * Flat sensitivity list: gradient, elasticity S_ki and influence share
     * |S| within the condition. Ordered by descending |elasticity|, then
     * condition name and variable name.
     *
     * @param list<array<string,mixed>> $cons
     * @param list<array<string,mixed>> $vars
     * @param list<float> $baseG
     * @param list<list<float>> $jacobian
     * @return list<array<string,mixed>>
     */
    private function gradients(array $cons, array $vars, array $baseG, array $jacobian): array
    {
        $out = [];
        foreach ($cons as $k => $c) {
            $row = $jacobian[$k];
            $els = [];
            $sumAbs = 0.0;
            foreach ($vars as $i => $v) {
                $e = null;
                if (abs($baseG[$k]) > self::EPS && abs($v['value']) > self::EPS) {
                    $e = $v['value'] / $baseG[$k] * $row[$i];
                }
                $els[$i] = $e;
                if ($e !== null) {
                    $sumAbs += abs($e);
                }
            }
            foreach ($vars as $i => $v) {
                $e = $els[$i];
                $out[] = [
                    'constraint' => $c['name'],
                    'variable' => $v['name'],
                    'gradient' => $row[$i],
                    'elasticity' => $e,
                    'share' => ($e !== null && $sumAbs > self::EPS) ? abs($e) / $sumAbs : null,
                ];
            }
        }
        usort($out, static function (array $a, array $b): int {
            $ea = $a['elasticity'] === null ? 0.0 : abs($a['elasticity']);
            $eb = $b['elasticity'] === null ? 0.0 : abs($b['elasticity']);
            if ($ea !== $eb) {
                return $ea < $eb ? 1 : -1;
            }
            return [$a['constraint'], $a['variable']] <=> [$b['constraint'], $b['variable']];
        });
        return $out;
    }

    /**
     * Load variable names: explicit `loads` list, otherwise all variables with
     * `kind = load`.
     *
     * @param array<string,mixed> $model
     * @param list<array<string,mixed>> $vars
     * @return list<string>
     */
    private function loadNames(array $model, array $vars): array
    {
        $raw = $model['loads'] ?? null;
        if (is_array($raw)) {
            $out = [];
            foreach ($raw as $n) {
                if (is_string($n) && $n !== '') {
                    $out[$n] = true;
                }
            }
            return array_keys($out);
        }
        $out = [];
        foreach ($vars as $v) {
            if ($v['kind'] === self::LOAD_KIND) {
                $out[$v['name']] = true;
            }
        }
        return array_keys($out);
    }

    /**
     * Recalculate conditions at (1 +/- factor) loads and estimate reserve.
     * The sensitivity matrix is already computed, so condition change under
     * load scale q is linear: g_k(q) ~= g_k(1) + slope_k*(q - 1), where
     * slope_k = sum_{i in loads} (dg_k/dx_i)*x_i. Boundary margin_k = 0 is
     * reached at reserve margin_k / |slope_k|.
     *
     * @param list<array<string,mixed>> $cons
     * @param list<array<string,mixed>> $vars
     * @param list<float> $baseG
     * @param list<list<float>> $jacobian
     * @param array<string,int> $nameIndex
     * @param list<string> $loads
     * @param array<string,mixed> $model
     * @param array<string,mixed> $options
     * @return array{0:array<string,mixed>,1:array<string,mixed>} overload block and status block
     */
    private function robustness(
        array $cons,
        array $vars,
        array $baseG,
        array $jacobian,
        array $nameIndex,
        array $loads,
        array $model,
        array $options
    ): array {
        $factor = $this->positive($options['load_factor'] ?? $model['load_factor'] ?? null, self::DEFAULT_LOAD_FACTOR);
        $robust = $this->positive($options['robust_margin'] ?? $model['robust_margin'] ?? null, self::DEFAULT_ROBUST_MARGIN);

        $up = $this->scenario($cons, $vars, $loads, 1.0 + $factor);
        $down = $this->scenario($cons, $vars, $loads, 1.0 - $factor);

        $reserveUp = null;
        $reserveDown = null;
        $tieUp = null;
        $tieDown = null;
        foreach ($cons as $k => $c) {
            $slope = 0.0;
            foreach ($loads as $ln) {
                if (!isset($nameIndex[$ln])) {
                    continue;
                }
                $idx = $nameIndex[$ln];
                $slope += $jacobian[$k][$idx] * $vars[$idx]['value'];
            }
            $margin = -$baseG[$k];
            if ($slope > self::EPS) {
                $r = $margin / $slope;
                if ($reserveUp === null || $r < $reserveUp) {
                    $reserveUp = $r;
                    $tieUp = $c['name'];
                }
            } elseif ($slope < -self::EPS) {
                $r = $margin / (-$slope);
                if ($reserveDown === null || $r < $reserveDown) {
                    $reserveDown = $r;
                    $tieDown = $c['name'];
                }
            }
        }
        $reserve = null;
        $tie = null;
        if ($reserveUp !== null) {
            $reserve = $reserveUp;
            $tie = $tieUp;
        }
        if ($reserveDown !== null && ($reserve === null || $reserveDown < $reserve)) {
            $reserve = $reserveDown;
            $tie = $tieDown;
        }

        $minMargin = INF;
        $worst = null;
        $passedAll = true;
        foreach ($cons as $k => $c) {
            $m = -$baseG[$k];
            if ($m < $minMargin) {
                $minMargin = $m;
                $worst = $c['name'];
            }
            if ($baseG[$k] > self::EPS) {
                $passedAll = false;
            }
        }

        $status = 'robust';
        if (!$passedAll) {
            $status = 'violated';
        } elseif ($reserve !== null && $reserve < $robust) {
            $status = 'fragile';
        }

        $overload = [
            'factor' => $factor,
            'loads' => $loads,
            'scale_up' => 1.0 + $factor,
            'scale_down' => 1.0 - $factor,
            'up' => $up,
            'down' => $down,
            'reserve' => $reserve,
            'reserve_constraint' => $tie,
        ];
        $robustness = [
            'status' => $status,
            'reserve' => $reserve,
            'reserve_constraint' => $tie,
            'margin' => $minMargin === INF ? null : $minMargin,
            'worst_constraint' => $worst,
            'robust_margin' => $robust,
            'min_margin_up' => $up['min_margin'],
            'min_margin_down' => $down['min_margin'],
        ];
        return [$overload, $robustness];
    }

    /**
     * Conditions at load scale q: values, margins, pass flag and tightest
     * condition.
     *
     * @param list<array<string,mixed>> $cons
     * @param list<array<string,mixed>> $vars
     * @param list<string> $loads
     * @return array<string,mixed>
     */
    private function scenario(array $cons, array $vars, array $loads, float $scale): array
    {
        $map = [];
        foreach ($vars as $v) {
            $map[$v['name']] = $v['value'];
        }
        foreach ($loads as $n) {
            if (isset($map[$n])) {
                $map[$n] *= $scale;
            }
        }

        $checks = [];
        $passed = true;
        $min = INF;
        $tie = null;
        foreach ($cons as $c) {
            try {
                $g = ExpressionEvaluator::evaluate($c['expression'], $map);
            } catch (\InvalidArgumentException $e) {
                return [
                    'scale' => $scale,
                    'constraints' => [],
                    'passed' => false,
                    'min_margin' => null,
                    'tie' => null,
                ];
            }
            $m = -$g;
            if ($g > self::EPS) {
                $passed = false;
            }
            if ($m < $min) {
                $min = $m;
                $tie = $c['name'];
            }
            $checks[] = ['name' => $c['name'], 'g' => $g, 'margin' => $m, 'passed' => $g <= self::EPS];
        }
        return [
            'scale' => $scale,
            'constraints' => $checks,
            'passed' => $passed,
            'min_margin' => $min === INF ? null : $min,
            'tie' => $tie,
        ];
    }

    private function num(mixed $value): ?float
    {
        if (is_bool($value) || $value === null || !is_numeric($value)) {
            return null;
        }
        $n = (float) $value;
        return is_finite($n) ? $n : null;
    }

    private function positive(mixed $value, float $default): float
    {
        $n = $this->num($value);
        return ($n !== null && $n > 0.0) ? $n : $default;
    }

    /** @return array<string,mixed> */
    private function fail(string $error): array
    {
        return [
            'ok' => false,
            'error' => $error,
            'warnings' => [],
            'variables' => [],
            'constraints' => [],
            'jacobian' => [],
            'gradients' => [],
            'loads' => [],
            'overload' => null,
            'robustness' => null,
        ];
    }
}
