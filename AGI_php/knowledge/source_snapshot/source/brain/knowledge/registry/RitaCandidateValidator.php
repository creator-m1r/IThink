<?php
declare(strict_types=1);

require_once __DIR__ . '/../rules/RitaExpression.php';

/** Проверка данных, не подтверждение и не публикация алгоритма. */
final class RitaCandidateValidator
{
    /** Входы, которые принимает доверенный расчёт балки RitaEngineer::beam. */
    public const BEAM_INPUTS = ['spanMm', 'widthMm', 'heightMm', 'loadN', 'material'];
    /** Пределы, которые версия может задать ограниченными данными. */
    public const BEAM_LIMITS = ['safetyFactor', 'deflectionRatio'];

    public static function validate(array $draft): array
    {
        return match ($draft['algorithmId'] ?? '') {
            'rita.expression.evaluate' => self::expression($draft),
            'rita.engineer.beam' => self::beam($draft),
            default => [['field' => 'type', 'message' => 'Для этого алгоритма схема проверки конфигурации не определена.']],
        };
    }

    private static function expression(array $draft): array
    {
        $errors = [];
        $add = static function (string $field, string $message) use (&$errors): void { $errors[] = ['field' => $field, 'message' => $message]; };
        if (($draft['type'] ?? '') !== 'expression') {
            $add('type', 'Для этого алгоритма схема проверки конфигурации не определена.');
            return $errors;
        }
        $inputs = $draft['inputs'] ?? null;
        $config = $draft['config'] ?? null;
        if (!is_array($inputs) || !array_is_list($inputs) || count($inputs) > 128) {
            $add('inputs', 'Ожидается список не более 128 имён входных переменных.');
            return $errors;
        }
        if (!is_array($config) || array_keys($config) !== ['expressions'] || !is_array($config['expressions']) || !$config['expressions'] || array_is_list($config['expressions']) || count($config['expressions']) > 128) {
            $add('config', 'Ожидается объект expressions с именованными формулами, не более 128.');
            return $errors;
        }
        $formulas = $config['expressions'];
        $validName = static fn($name): bool => is_string($name) && (bool)preg_match('/^[A-Za-z_][A-Za-z0-9_]{0,63}$/D', $name)
            && !in_array($name, ['pi', 'min', 'max', 'round', 'floor', 'ceil', 'abs', 'sqrt', 'sin', 'cos', 'ifz', 'step', 'tab'], true);
        $names = [];
        foreach ($inputs as $name) {
            if (!$validName($name) || isset($names[$name])) { $add('inputs', 'Некорректное или повторное имя входа.'); continue; }
            $names[$name] = true;
        }
        foreach ($formulas as $name => $src) {
            if (!$validName($name) || isset($names[$name])) { $add('config.expressions', 'Некорректное или повторное имя формулы.'); continue; }
            $names[$name] = true;
        }
        $edges = [];
        foreach ($formulas as $name => $src) {
            $field = 'config.expressions.' . $name;
            if (!is_string($src)) { $add($field, 'Формула должна быть строкой.'); continue; }
            try { RitaExpression::validate($src, array_keys($names)); }
            catch (InvalidArgumentException $e) { $add($field, $e->getMessage()); continue; }
            $edges[$name] = array_values(array_intersect(RitaExpression::names($src), array_keys($formulas)));
        }
        $state = [];
        $visit = static function ($name) use (&$visit, &$state, $edges, $add): void {
            if (($state[$name] ?? 0) === 1) { $add('config.expressions.' . $name, 'Циклическая зависимость формул.'); return; }
            if (($state[$name] ?? 0) === 2) return;
            $state[$name] = 1;
            foreach ($edges[$name] ?? [] as $dep) $visit($dep);
            $state[$name] = 2;
        };
        foreach (array_keys($edges) as $name) $visit($name);
        return $errors;
    }

    /**
     * Балка принимает только ограниченные данные: список входов из доверенного расчёта и пределы в config.limits.
     * Сама физика остаётся в PHP (RitaEngineer::beam); версия не исполняет код и не задаёт формулы.
     */
    private static function beam(array $draft): array
    {
        $errors = [];
        $add = static function (string $field, string $message) use (&$errors): void { $errors[] = ['field' => $field, 'message' => $message]; };
        if (($draft['type'] ?? '') !== 'calculation') {
            $add('type', 'Для расчёта балки ожидается тип calculation.');
            return $errors;
        }
        $inputs = $draft['inputs'] ?? null;
        if (!is_array($inputs) || !array_is_list($inputs) || count($inputs) > count(self::BEAM_INPUTS)) {
            $add('inputs', 'Ожидается список входов расчёта балки.');
            return $errors;
        }
        $declared = [];
        foreach ($inputs as $name) {
            if (!is_string($name) || !in_array($name, self::BEAM_INPUTS, true) || isset($declared[$name])) {
                $add('inputs', 'Недопустимое или повторное имя входа расчёта балки.');
                continue;
            }
            $declared[$name] = true;
        }
        foreach (self::BEAM_INPUTS as $name) {
            if (!isset($declared[$name])) $add('inputs', 'Для расчёта балки нужны все входы: ' . implode(', ', self::BEAM_INPUTS) . '.');
        }
        $config = $draft['config'] ?? null;
        if (!is_array($config) || array_keys($config) !== ['limits'] || !is_array($config['limits'])
            || array_is_list($config['limits']) || !$config['limits']) {
            $add('config', 'Ожидается объект limits хотя бы с одним пределом.');
            return $errors;
        }
        foreach ($config['limits'] as $key => $value) {
            if (!in_array($key, self::BEAM_LIMITS, true)) { $add('config.limits', 'Допустимы только safetyFactor и deflectionRatio.'); continue; }
            if ((!is_int($value) && !is_float($value)) || !is_finite((float)$value) || $value <= 0 || $value > 1_000_000) {
                $add('config.limits.' . $key, 'Предел должен быть конечным положительным числом.');
            }
        }
        return $errors;
    }
}
