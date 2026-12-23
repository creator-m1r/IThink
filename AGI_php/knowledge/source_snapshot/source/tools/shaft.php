<?php
declare(strict_types=1);

/**
 * Прямой запуск решателя ступенчатого вала (Rita/docs/84-ENG-SOLVERS.md).
 *   php Rita/tools/shaft.php --scene=scene.json
 * Сцена — объект {steps, supports, loads, material}; ответ — JSON RitaShaftSolver. Неверная сцена — JSON
 * {ok: false, field, error} и код 1: поле названо, PHP не падает.
 */
require_once dirname(__DIR__) . '/brain/infra/RitaMemory.php';
require_once dirname(__DIR__) . '/brain/competences/engineering/solvers/RitaShaftSolver.php';

$refuse = static function (string $field, string $message): never {
    echo json_encode(['ok' => false, 'field' => $field, 'error' => $message],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), "\n";
    exit(1);
};

$sceneFile = '';
foreach (array_slice($argv, 1) as $arg) {
    if (str_starts_with($arg, '--scene=')) $sceneFile = substr($arg, 8);
    else $refuse('scene', "Неизвестный аргумент: {$arg}");
}
if ($sceneFile === '') {
    $refuse('scene', 'Нужна сцена: php Rita/tools/shaft.php --scene=файл.json');
}
if (!is_file($sceneFile)) {
    $refuse('scene', "Файл сцены не найден: {$sceneFile}");
}

try {
    $scene = json_decode((string)file_get_contents($sceneFile), true, 512, JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    $refuse('scene', 'сцена не читается как JSON: ' . $e->getMessage());
}
if (!is_array($scene) || array_is_list($scene)) {
    $refuse('scene', 'сцена должна быть объектом с полями steps, supports, loads, material');
}

$isNumber = static fn(mixed $v): bool => is_int($v) || (is_float($v) && is_finite($v));

$steps = $scene['steps'] ?? null;
if (!is_array($steps) || $steps === []) {
    $refuse('steps', 'нужны ступени: непустой список {d, L} в мм от левого торца');
}
$steps = array_values($steps);
foreach ($steps as $k => $step) {
    if (!is_array($step) || array_is_list($step)) {
        $refuse("steps[{$k}]", 'ступень должна быть объектом с полями d и L');
    }
    if (!array_key_exists('d', $step) || !$isNumber($step['d']) || (float)$step['d'] <= 0.0) {
        $refuse("steps[{$k}].d", 'диаметр должен быть числом больше нуля (мм)');
    }
    if (!array_key_exists('L', $step) || !$isNumber($step['L']) || (float)$step['L'] <= 0.0) {
        $refuse("steps[{$k}].L", 'длина должна быть числом больше нуля (мм)');
    }
}

$supports = $scene['supports'] ?? [];
if (!is_array($supports)) $refuse('supports', 'поле supports должно быть списком позиций опор');
$supports = array_values($supports);
foreach ($supports as $s => $pos) {
    if (!$isNumber($pos)) {
        $refuse("supports[{$s}]", 'позиция опоры должна быть числом (мм от левого торца)');
    }
}

$loads = $scene['loads'] ?? [];
if (!is_array($loads)) $refuse('loads', 'поле loads должно быть списком нагрузок');
$loads = array_values($loads);
foreach ($loads as $l => $load) {
    if (!is_array($load) || array_is_list($load)) {
        $refuse("loads[{$l}]", 'нагрузка должна быть объектом с полями at, Fy, Fz, T');
    }
    if (!array_key_exists('at', $load) || !$isNumber($load['at'])) {
        $refuse("loads[{$l}].at", 'положение нагрузки должно быть числом (мм от левого торца)');
    }
    foreach (['Fy', 'Fz', 'T'] as $field) {
        if (array_key_exists($field, $load) && !$isNumber($load[$field])) {
            $refuse("loads[{$l}].{$field}", 'должно быть числом (Н или Н·мм)');
        }
    }
}

$material = $scene['material'] ?? null;
if (!is_array($material) || array_is_list($material)) {
    $refuse('material', 'нужен объект material с полями E и yield (МПа)');
}
foreach (['E', 'yield'] as $field) {
    if (!array_key_exists($field, $material) || !$isNumber($material[$field]) || (float)$material[$field] <= 0.0) {
        $refuse("material.{$field}", 'должно быть числом больше нуля (МПа)');
    }
}

$scene['steps'] = $steps;
$scene['supports'] = $supports;
$scene['loads'] = $loads;

try {
    $mem = RitaMemory::open(':memory:');
    $mem->deploy();
    $answer = (new RitaShaftSolver($mem))->solve($scene);
} catch (Throwable $e) {
    $refuse('scene', 'решатель не запустился: ' . $e->getMessage());
}

echo json_encode($answer, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), "\n";
exit($answer['error'] === null ? 0 : 1);
