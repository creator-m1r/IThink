<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../knowledge/rules/RitaExpression.php';

/**
 * Многомерный анализ чувствительности и запаса робастности конструкции (f6-2-3, ai-engineer/11, строка 37;
 * ai-engineer/04, §2; ai-engineer/07, §2, уровень 1 ремонта).
 *
 * Условие предельного состояния задаётся выражением g_k(x) над переменными конструкции; знак выбран так, что
 * g_k <= 0 — условие выполнено, g_k > 0 — нарушено (то же соглашение, что у главного инженера). Матрица
 * чувствительностей J[k][i] = ∂g_k/∂x_i считается центральной конечной разностью по каждой переменной; из неё
 * берётся логарифмическая чувствительность (эластичность) S_ki = (x_i / g_k)·∂g_k/∂x_i, показывающая, какая
 * переменная сильнее двигает нарушенное условие (и признак направления: плюс — увеличивать, минус — уменьшать).
 *
 * Тест перегрузки: внешние нагрузки (`kind = load`, либо явный список `loads`) умножаются на (1 ± load_factor),
 * по умолчанию +20 %; условия пересчитываются, а по линейной оценке ищется запас до отказа — насколько ещё можно
 * поднять или опустить нагрузку, прежде чем первое условие выйдет на границу. Конструкция получает статус
 * `robust` (запас не меньше порога), `fragile` (работает, но запас меньше порога — на доработку) или `violated`
 * (уже нарушено). Числа норм и русские слова в код не пишутся: условия и пределы приходят данными.
 */
final class RitaRobustSweep
{
    /** Тест перегрузки по умолчанию: ±20 %. */
    public const DEFAULT_LOAD_FACTOR = 0.2;
    /** Порог «хрупкости»: запас до отказа меньше 10 % — конструкция хрупкая (ai-engineer/04, §2). */
    public const DEFAULT_ROBUST_MARGIN = 0.1;
    /** Относительный шаг центральной разности; снизу ограничен абсолютным полом. */
    private const REL_STEP = 1e-5;
    private const FLOOR_STEP = 1e-7;
    private const EPS = 1e-12;
    private const LOAD_KIND = 'load';

    /**
     * Полный разбор: значения условий, матрица ∂g_k/∂x_i, эластичности, тест перегрузки и статус робастности.
     *
     * @param array{variables?:mixed,constraints?:mixed,loads?:list<string>,load_factor?:float,robust_margin?:float} $model
     * @param array{load_factor?:float,robust_margin?:float,step?:float} $options
     * @return array{ok:bool,error:?string,warnings:list<string>,variables:list<array>,constraints:list<array>,
     *     jacobian:list<list<float>>,gradients:list<array>,loads:list<string>,overload:?array,robustness:?array}
     */
    public function sweep(array $model, array $options = []): array
    {
        try {
            return $this->run($model, $options);
        } catch (\Throwable $e) {
            return $this->fail('calculation error');
        }
    }

    /** Только тест перегрузки: тот же расчёт, но ответ сводится к блоку перегрузки и статусу. */
    public function overload(array $model, array $options = []): array
    {
        $r = $this->sweep($model, $options);
        if (($r['ok'] ?? false) !== true) {
            return ['ok' => false, 'error' => $r['error'], 'factor' => null, 'loads' => [], 'overload' => null, 'robustness' => null];
        }
        return ['ok' => true, 'error' => null, 'factor' => $r['overload']['factor'], 'loads' => $r['loads'],
            'overload' => $r['overload'], 'robustness' => $r['robustness']];
    }

    /**
     * Число в текст формулы без экспоненты: разборщик выражений принимает только десятичную запись. Нужен там,
     * где выражение условия собирается программно (например, порт размерных цепей), чтобы не вписать число в код.
     */
    public static function number(float $value): string
    {
        if (abs($value) < 1e-12) return '0';
        $s = rtrim(rtrim(sprintf('%.12F', $value), '0'), '.');
        return ($s === '' || $s === '-') ? '0' : $s;
    }

    /** @return array */
    private function run(array $model, array $options): array
    {
        $vars = $this->variables($model['variables'] ?? $model['vars'] ?? $model['x'] ?? null);
        if (is_string($vars)) return $this->fail($vars);
        if ($vars === []) return $this->fail('variables');

        $cons = $this->constraints($model['constraints'] ?? $model['limits'] ?? $model['g'] ?? null);
        if (is_string($cons)) return $this->fail($cons);
        if ($cons === []) return $this->fail('constraints');

        $nameIndex = [];
        $base = [];
        foreach ($vars as $i => $v) {
            if (isset($nameIndex[$v['name']])) return $this->fail('variable.duplicate');
            $nameIndex[$v['name']] = $i;
            $base[$v['name']] = $v['value'];
        }
        $cNames = [];
        foreach ($cons as $c) {
            if (isset($cNames[$c['name']])) return $this->fail('constraint.duplicate');
            $cNames[$c['name']] = true;
        }

        foreach ($cons as $c) {
            foreach (RitaExpression::names($c['expression']) as $n) {
                if (!isset($nameIndex[$n])) return $this->fail('constraint.' . $c['name'] . '.variable');
            }
        }

        $baseG = [];
        foreach ($cons as $c) {
            try {
                $baseG[] = RitaExpression::evaluate($c['expression'], $base);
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
                    $fp = RitaExpression::evaluate($c['expression'], $plus);
                    $fm = RitaExpression::evaluate($c['expression'], $minus);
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
            $outVars[] = ['name' => $v['name'], 'value' => $v['value'], 'kind' => $v['kind'],
                'step' => $v['step'] ?? max(abs($v['value']) * self::REL_STEP, self::FLOOR_STEP)];
        }
        $outCons = [];
        foreach ($cons as $k => $c) {
            $outCons[] = ['name' => $c['name'], 'kind' => $c['kind'], 'g' => $baseG[$k],
                'margin' => -$baseG[$k], 'passed' => $baseG[$k] <= self::EPS];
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

    /** @return list<array>|string список переменных или код отказа */
    private function variables(mixed $raw): array|string
    {
        if (!is_array($raw) || $raw === []) return 'variables';
        $list = array_is_list($raw)
            ? array_values($raw)
            : array_map(static fn($name, $value): array => ['name' => (string)$name, 'value' => $value], array_keys($raw), array_values($raw));

        $out = [];
        foreach ($list as $i => $v) {
            if (is_string($v)) { $v = ['name' => $v]; }
            if (!is_array($v)) return 'variable.' . $i;
            $name = $v['name'] ?? null;
            if (!is_string($name) || $name === '') return 'variable.' . $i . '.name';
            $value = $v['value'] ?? $v['nominal'] ?? $v['x'] ?? null;
            $value = $this->num($value);
            if ($value === null) return 'variable.' . $i . '.value';
            $step = null;
            if (array_key_exists('step', $v) && $v['step'] !== null) {
                $step = $this->num($v['step']);
                if ($step === null || $step <= 0.0) return 'variable.' . $i . '.step';
            }
            $kind = isset($v['kind']) ? strtolower(trim((string)$v['kind'])) : '';
            $out[] = ['name' => $name, 'value' => $value, 'kind' => $kind, 'step' => $step];
        }
        return $out;
    }

    /** @return list<array{name:string,expression:string,kind:string}>|string условия или код отказа */
    private function constraints(mixed $raw): array|string
    {
        if (!is_array($raw) || $raw === []) return 'constraints';
        if (array_is_list($raw)) {
            $list = array_values($raw);
        } else {
            $list = [];
            foreach ($raw as $name => $expr) {
                if (is_array($expr)) { $expr['name'] = $expr['name'] ?? (string)$name; $list[] = $expr; }
                else $list[] = ['name' => (string)$name, 'expression' => $expr];
            }
        }

        $out = [];
        foreach ($list as $i => $c) {
            if (is_string($c)) { $c = ['name' => 'g' . $i, 'expression' => $c]; }
            if (!is_array($c)) return 'constraint.' . $i;
            $name = $c['name'] ?? ('g' . $i);
            if (!is_string($name) || $name === '') return 'constraint.' . $i . '.name';
            $expr = $c['expression'] ?? $c['expr'] ?? $c['g'] ?? null;
            if (!is_string($expr) || trim($expr) === '') return 'constraint.' . $i . '.expression';
            $kind = isset($c['kind']) ? strtolower(trim((string)$c['kind'])) : '';
            $out[] = ['name' => $name, 'expression' => $expr, 'kind' => $kind];
        }
        return $out;
    }

    /**
     * Плоский список чувствительностей: градиент, эластичность S_ki и доля влияния |S| внутри условия.
     * Порядок — по убыванию |эластичности|, затем по имени условия и переменной (устойчиво для тестов).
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
                if ($e !== null) $sumAbs += abs($e);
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
            if ($ea !== $eb) return $ea < $eb ? 1 : -1;
            return [$a['constraint'], $a['variable']] <=> [$b['constraint'], $b['variable']];
        });
        return $out;
    }

    /** Имена нагрузочных переменных: явный список `loads`, иначе все переменные вида `kind = load`. */
    private function loadNames(array $model, array $vars): array
    {
        $raw = $model['loads'] ?? null;
        if (is_array($raw)) {
            $out = [];
            foreach ($raw as $n) if (is_string($n) && $n !== '') $out[$n] = true;
            return array_keys($out);
        }
        $out = [];
        foreach ($vars as $v) if ($v['kind'] === self::LOAD_KIND) $out[$v['name']] = true;
        return array_keys($out);
    }

    /**
     * Пересчёт условий при (1 ± factor) нагрузки и запас до отказа. Матрица чувствительностей уже посчитана, поэтому
     * изменение условия при масштабе q нагрузки линейно: g_k(q) ≈ g_k(1) + slope_k·(q − 1), где
     * slope_k = Σ_{i∈loads} (∂g_k/∂x_i)·x_i. Граница margin_k = 0 наступает при запасе margin_k / |slope_k|.
     *
     * @return array{0:array,1:array} блок перегрузки и блок статуса
     */
    private function robustness(array $cons, array $vars, array $baseG, array $jacobian, array $nameIndex,
        array $loads, array $model, array $options): array
    {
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
                if (!isset($nameIndex[$ln])) continue;
                $idx = $nameIndex[$ln];
                $slope += $jacobian[$k][$idx] * $vars[$idx]['value'];
            }
            $margin = -$baseG[$k];
            if ($slope > self::EPS) {
                $r = $margin / $slope;
                if ($reserveUp === null || $r < $reserveUp) { $reserveUp = $r; $tieUp = $c['name']; }
            } elseif ($slope < -self::EPS) {
                $r = $margin / (-$slope);
                if ($reserveDown === null || $r < $reserveDown) { $reserveDown = $r; $tieDown = $c['name']; }
            }
        }
        $reserve = null;
        $tie = null;
        if ($reserveUp !== null) { $reserve = $reserveUp; $tie = $tieUp; }
        if ($reserveDown !== null && ($reserve === null || $reserveDown < $reserve)) { $reserve = $reserveDown; $tie = $tieDown; }

        $minMargin = INF;
        $worst = null;
        $passedAll = true;
        foreach ($cons as $k => $c) {
            $m = -$baseG[$k];
            if ($m < $minMargin) { $minMargin = $m; $worst = $c['name']; }
            if ($baseG[$k] > self::EPS) $passedAll = false;
        }

        $status = 'robust';
        if (!$passedAll) $status = 'violated';
        elseif ($reserve !== null && $reserve < $robust) $status = 'fragile';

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

    /** Условия при масштабе q нагрузки: значения, запасы, проход и самое зажатое условие. @return array */
    private function scenario(array $cons, array $vars, array $loads, float $scale): array
    {
        $map = [];
        foreach ($vars as $v) $map[$v['name']] = $v['value'];
        foreach ($loads as $n) if (isset($map[$n])) $map[$n] *= $scale;

        $checks = [];
        $passed = true;
        $min = INF;
        $tie = null;
        foreach ($cons as $c) {
            try {
                $g = RitaExpression::evaluate($c['expression'], $map);
            } catch (\InvalidArgumentException $e) {
                return ['scale' => $scale, 'constraints' => [], 'passed' => false, 'min_margin' => null, 'tie' => null];
            }
            $m = -$g;
            if ($g > self::EPS) $passed = false;
            if ($m < $min) { $min = $m; $tie = $c['name']; }
            $checks[] = ['name' => $c['name'], 'g' => $g, 'margin' => $m, 'passed' => $g <= self::EPS];
        }
        return ['scale' => $scale, 'constraints' => $checks, 'passed' => $passed,
            'min_margin' => $min === INF ? null : $min, 'tie' => $tie];
    }

    private function num(mixed $value): ?float
    {
        if (is_bool($value) || $value === null || !is_numeric($value)) return null;
        $n = (float)$value;
        return is_finite($n) ? $n : null;
    }

    private function positive(mixed $value, float $default): float
    {
        $n = $this->num($value);
        return ($n !== null && $n > 0.0) ? $n : $default;
    }

    /** @return array */
    private function fail(string $error): array
    {
        return ['ok' => false, 'error' => $error, 'warnings' => [], 'variables' => [], 'constraints' => [],
            'jacobian' => [], 'gradients' => [], 'loads' => [], 'overload' => null, 'robustness' => null];
    }
}
