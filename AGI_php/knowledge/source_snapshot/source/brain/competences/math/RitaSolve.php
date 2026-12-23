<?php
declare(strict_types=1);

require_once __DIR__ . '/../../knowledge/rules/RitaExpression.php';
require_once __DIR__ . '/../../../../server/http/problem-details.php';

final class RitaSolve
{
    public function __construct(private array $snapshot) {}

    private function calculate(string $expr, array $vars = []): float
    {
        if (strlen($expr) > 4096) throw new InvalidArgumentException('Слишком длинная формула.');
        // Степени вычисляются справа налево; результаты передаются разборщику как переменные.
        // Отдельное рекурсивное выражение скобок, без исполнения кода.
        $pattern = '/(?(DEFINE)(?<par>\((?:[^()]++|(?&par))*\)))(?=((?:[a-zA-Z_]\w*\s*)?(?&par)|[a-zA-Z_]\w*|\d+(?:\.\d+)?)\s*\^\s*(-?(?:(?:[a-zA-Z_]\w*\s*)?(?&par)|[a-zA-Z_]\w*|\d+(?:\.\d+)?)))/';
        while (str_contains($expr, '^')) {
            preg_match_all($pattern, $expr, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
            if (!$matches) throw new InvalidArgumentException('Не удалось разобрать степень.');
            $m = end($matches);
            $left = $this->calculate($m[2][0], $vars);
            $right = $this->calculate($m[3][0], $vars);
            $value = $left ** $right;
            if (!is_finite($value)) throw new InvalidArgumentException('Степень дала неопределённое или бесконечное значение.');
            do { $key = '_power' . bin2hex(random_bytes(8)); } while (array_key_exists($key, $vars) || str_contains($expr, $key));
            $vars[$key] = $value;
            $start = $m[0][1];
            $length = $m[3][1] + strlen($m[3][0]) - $start;
            $expr = substr_replace($expr, $key, $start, $length);
        }
        return RitaExpression::evaluate($expr, $vars);
    }

    public function arithmetic(string $expr): array
    {
        try { $value = $this->calculate($expr); }
        catch (InvalidArgumentException $e) { throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage()); }
        return ['value' => $value, 'steps' => ["Вычисляем выражение: $expr", "Результат: $value"]];
    }

    public function equation(array $in): array
    {
        $type = $in['type'] ?? null;
        if (!in_array($type, ['linear', 'quadratic'], true)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Неизвестный тип уравнения.');
        foreach ($type === 'linear' ? ['a', 'b'] : ['a', 'b', 'c'] as $key) {
            if (!isset($in[$key]) || !is_numeric($in[$key]) || !is_finite((float)$in[$key])) throw new MirProblem(422, 'VALIDATION_ERROR', "Нужен числовой коэффициент $key.");
            $$key = (float)$in[$key];
        }
        if ($a == 0.0) {
            if ($type === 'quadratic') return $this->equation(['type' => 'linear', 'a' => $b, 'b' => $c]);
            return ['roots' => [], 'steps' => [$b == 0.0 ? 'Любое число является решением.' : 'Решений нет.'], 'solution' => $b == 0.0 ? 'any' : 'none'];
        }
        if ($type === 'linear') {
            $x = -$b / $a;
            if (!is_finite($x)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Результат вне диапазона чисел.');
            return ['roots' => [$x], 'steps' => ["$a*x + $b = 0", "x = -($b) / ($a) = $x"]];
        }
        $d = $b * $b - 4 * $a * $c;
        if (!is_finite($d)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Дискриминант вне диапазона чисел.');
        $steps = ["D = ($b)^2 - 4*($a)*($c) = $d"];
        if ($d < 0) return ['discriminant' => $d, 'roots' => [], 'steps' => [...$steps, 'Действительных корней нет.']];
        $x1 = (-$b + sqrt($d)) / (2 * $a); $x2 = (-$b - sqrt($d)) / (2 * $a);
        if (!is_finite($x1) || !is_finite($x2)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Корни вне диапазона чисел.');
        return ['discriminant' => $d, 'roots' => [$x1, $x2], 'steps' => [...$steps, "x1 = (-($b) + sqrt($d)) / (2*($a)) = $x1", "x2 = (-($b) - sqrt($d)) / (2*($a)) = $x2"]];
    }

    public function geometry(array $in): array
    {
        $shapes = [
            'rect' => ['Прямоугольник', ['a', 'b'], ['area' => ['area_rect', 'м²']]],
            'square' => ['Квадрат', ['a'], ['area' => ['area_square', 'м²']]],
            'circle' => ['Круг', ['r'], ['area' => ['area_circle', 'м²'], 'circumference' => ['circumference', 'м']]],
            'triangle' => ['Треугольник', ['a', 'h'], ['area' => ['area_triangle', 'м²']]],
            'box' => ['Прямоугольный параллелепипед', ['a', 'b', 'c'], ['volume' => ['volume_box', 'м³']]],
            'cylinder' => ['Цилиндр', ['r', 'h'], ['volume' => ['volume_cylinder', 'м³']]],
            'sphere' => ['Шар', ['r'], ['volume' => ['volume_sphere', 'м³'], 'surface' => ['surface_sphere', 'м²']]],
            'cone' => ['Конус', ['r', 'h'], ['volume' => ['volume_cone', 'м³']]],
            'pythagorean' => ['Теорема Пифагора', ['a', 'b'], ['c' => ['pythagorean', 'м']]],
        ];
        $shape = $in['shape'] ?? null;
        if (!is_string($shape) || !isset($shapes[$shape])) throw new MirProblem(422, 'VALIDATION_ERROR', 'Неизвестная фигура.');
        [$name, $params, $formulas] = $shapes[$shape];
        $steps = [];
        if (in_array($shape, ['circle', 'cylinder'], true) && !array_key_exists('r', $in) && array_key_exists('d', $in)) {
            if (!is_numeric($in['d']) || !is_finite((float)$in['d']) || (float)$in['d'] <= 0) throw new MirProblem(422, 'VALIDATION_ERROR', 'Нужен положительный числовой диаметр d.');
            $in['r'] = (float)$in['d'] / 2;
            $steps[] = "Радиус: r = d / 2 = {$in['r']} (d = {$in['d']}).";
        }
        $vars = [];
        foreach ($params as $param) {
            if (!isset($in[$param]) || !is_numeric($in[$param]) || !is_finite((float)$in[$param]) || (float)$in[$param] <= 0) throw new MirProblem(422, 'VALIDATION_ERROR', "Нужен положительный числовой размер $param.");
            $vars[$param] = (float)$in[$param];
        }
        $result = []; $units = [];
        foreach ($formulas as $key => [$id, $unit]) {
            $calculation = $this->formula($id, $vars);
            $result[$key] = $calculation['result'];
            $units[$key] = $unit;
            $steps = [...$steps, ...$calculation['steps']];
        }
        return ['name_ru' => $name, 'result' => $result, 'steps' => $steps, 'units' => $units];
    }

    public function physics(array $in): array
    {
        $id = $in['id'] ?? $in['goal'] ?? null;
        $vars = $in['vars'] ?? [];
        if (!is_string($id) || $id === '' || !is_array($vars)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите формулу и переменные.');
        if (!isset($in['id'])) {
            $goals = ['ohms_law', 'power', 'kinetic_energy', 'potential_energy', 'newton2', 'weight', 'density', 'speed', 'work', 'pressure'];
            if (!in_array($id, $goals, true)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Неизвестная цель физической задачи.');
            if ($id === 'power') $id = array_key_exists('F', $vars) || array_key_exists('v', $vars) ? 'power_mech' : 'power_el';
        }
        foreach ($this->snapshot['tables']['formula'] ?? [] as $formula) {
            if ($formula['id'] !== $id || $formula['kind'] !== 'physics') continue;
            $expr = explode('=', $formula['expr'], 2);
            if (count($expr) !== 2) throw new MirProblem(422, 'VALIDATION_ERROR', 'Формула не выражает результат.');
            $names = RitaExpression::names($expr[1]);
            foreach ($vars as $name => $value) {
                if (!in_array($name, $names, true)) throw new MirProblem(422, 'VALIDATION_ERROR', "Неизвестная переменная: $name.");
            }
            $steps = [];
            foreach (['g' => 9.81, 'G' => 6.674e-11, 'R' => 8.314] as $name => $value) {
                if (in_array($name, $names, true) && !array_key_exists($name, $vars) && !($id === 'ohms_law' && $name === 'R')) {
                    $vars[$name] = $value;
                    $steps[] = "Постоянная: $name = $value (СИ).";
                }
            }
            $calculation = $this->formula($id, $vars);
            return ['name_ru' => $formula['name_ru'], 'formula' => $formula['expr'], 'result' => $calculation['result'], 'units' => explode(',', $formula['units'])[0], 'steps' => [...$steps, ...$calculation['steps']]];
        }
        throw new MirProblem(404, 'NOT_FOUND', 'Физическая формула не найдена.');
    }

    public function chemistry(array $in): array
    {
        $goal = $in['goal'] ?? null;
        $vars = $in['vars'] ?? null;
        $ids = ['mole', 'mass_fraction', 'molarity', 'dilution', 'gas_law', 'thermal_exp'];
        if (!is_string($goal) || !in_array($goal, $ids, true) || !is_array($vars)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите известную цель и переменные.');
        $formula = null;
        foreach ($this->snapshot['tables']['formula'] ?? [] as $row) {
            if ($row['id'] === $goal && $row['kind'] === ($goal === 'thermal_exp' ? 'physics' : 'chemistry')) { $formula = $row; break; }
        }
        if ($formula === null) throw new MirProblem(404, 'NOT_FOUND', 'Формула не найдена.');
        $expressions = match ($goal) {
            'dilution' => ['c1' => 'c2*V2/V1', 'V1' => 'c2*V2/c1', 'c2' => 'c1*V1/V2', 'V2' => 'c1*V1/c2'],
            'gas_law' => ['P' => 'n*R*T/V', 'V' => 'n*R*T/P', 'n' => 'P*V/(R*T)', 'R' => 'P*V/(n*T)', 'T' => 'P*V/(n*R)'],
            default => [],
        };
        $names = explode(',', $formula['vars']);
        $unitNames = explode(',', $formula['units']);
        $units = array_combine($names, $unitNames);
        if ($goal === 'molarity') $units = ['c' => 'моль/л', 'n' => 'моль', 'V' => 'л'];
        if ($goal === 'dilution') $units = ['c1' => 'моль/л', 'V1' => 'л', 'c2' => 'моль/л', 'V2' => 'л'];
        foreach ($vars as $name => $value) {
            if (!in_array($name, $names, true) || !is_numeric($value) || !is_finite((float)$value)) throw new MirProblem(422, 'VALIDATION_ERROR', "Недопустимая переменная: $name.");
        }
        $steps = [];
        if ($expressions) {
            $missing = array_values(array_diff(array_keys($expressions), array_keys($vars)));
            if ($goal === 'gas_law' && in_array('R', $missing, true) && count($missing) === 2) {
                $vars['R'] = 8.314;
                $steps[] = 'Постоянная: R = 8.314 Дж/(моль*К).';
                $missing = array_values(array_diff($missing, ['R']));
            }
            if (count($missing) !== 1) throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите все величины, кроме одной неизвестной.');
            $target = $missing[0];
            $snapshot = $this->snapshot;
            foreach ($snapshot['tables']['formula'] as &$row) {
                if ($row['id'] === $goal) { $row['expr'] = $target . '=' . $expressions[$target]; break; }
            }
            unset($row);
            $calculation = (new self($snapshot))->formula($goal, $vars);
        } else {
            $target = $names[0];
            if (array_key_exists($target, $vars)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Результат должен быть неизвестен.');
            $calculation = $this->formula($goal, $vars);
        }
        foreach ($vars as $name => $value) $steps[] = "$name = $value {$units[$name]}.";
        $steps = [...$steps, ...$calculation['steps'], "$target = {$calculation['result']} {$units[$target]}."];
        return ['name_ru' => $formula['name_ru'], 'formula' => $formula['expr'], 'result' => $calculation['result'], 'units' => $units[$target], 'steps' => $steps];
    }

    public function formula(string $id, array $vars): array
    {
        foreach ($this->snapshot['tables']['formula'] ?? [] as $formula) {
            if ($formula['id'] !== $id) continue;
            $expr = $formula['expr'];
            if (str_contains($expr, '=')) $expr = explode('=', $expr, 2)[1];
            foreach (RitaExpression::names($expr) as $name) {
                if (!array_key_exists($name, $vars) || !is_numeric($vars[$name]) || !is_finite((float)$vars[$name])) throw new MirProblem(422, 'VALIDATION_ERROR', "Нужна числовая переменная: $name.");
            }
            try { $result = $this->calculate($expr, $vars); }
            catch (InvalidArgumentException $e) { throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage()); }
            $substitutions = [];
            foreach (RitaExpression::names($expr) as $name) $substitutions[] = "$name = " . $vars[$name];
            return ['name_ru' => $formula['name_ru'], 'result' => $result, 'steps' => ["Формула: {$formula['expr']}", 'Подстановка: ' . implode(', ', $substitutions), "Результат: $result"], 'note' => 'Метод подставляет значения в формулы любых наук из базы rita_formula.'];
        }
        throw new MirProblem(404, 'NOT_FOUND', 'Формула не найдена.');
    }
}
