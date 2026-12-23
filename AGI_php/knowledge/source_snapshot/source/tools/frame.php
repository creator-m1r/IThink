<?php
declare(strict_types=1);

/**
 * Прямой запуск решателя плоской стержневой рамы (Rita/docs/84-ENG-SOLVERS.md).
 *   php Rita/tools/frame.php --scene=scene.json
 * Сцена — объект {nodes, elements, supports, loads}; ответ — JSON RitaFrameSolver. Неверная сцена — JSON
 * {ok: false, field, error} и код 1: поле названо, PHP не падает.
 */
require_once dirname(__DIR__) . '/brain/infra/RitaMemory.php';
require_once dirname(__DIR__) . '/brain/competences/engineering/solvers/RitaFrameSolver.php';

$sceneFile = '';
foreach (array_slice($argv, 1) as $arg) {
    if (str_starts_with($arg, '--scene=')) $sceneFile = substr($arg, 8);
    else { fwrite(STDERR, "Неизвестный аргумент: {$arg}\n"); exit(1); }
}
if ($sceneFile === '') {
    fwrite(STDERR, "Нужна сцена: php Rita/tools/frame.php --scene=файл.json\n");
    exit(1);
}
if (!is_file($sceneFile)) {
    fwrite(STDERR, "Файл сцены не найден: {$sceneFile}\n");
    exit(1);
}

$refuse = static function (string $field, string $message): never {
    echo json_encode(['ok' => false, 'field' => $field, 'error' => $message],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), "\n";
    exit(1);
};

try {
    $scene = json_decode((string)file_get_contents($sceneFile), true, 512, JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    $refuse('scene', 'сцена не читается как JSON: ' . $e->getMessage());
}
if (!is_array($scene) || array_is_list($scene)) {
    $refuse('scene', 'сцена должна быть объектом с полями nodes, elements, supports, loads');
}

$isNumber = static fn(mixed $v): bool => is_int($v) || (is_float($v) && is_finite($v));
$isIndex = static fn(mixed $v): bool => $isNumber($v) && (float)$v === (float)(int)$v;

if (!isset($scene['nodes']) || !is_array($scene['nodes']) || $scene['nodes'] === []) {
    $refuse('nodes', 'нет узлов: нужно непустое поле nodes — пара координат [x, y] в мм');
}
$nodes = array_values($scene['nodes']);
$nodeCount = count($nodes);
foreach ($nodes as $n => $node) {
    if (!is_array($node) || !array_key_exists(0, $node) || !array_key_exists(1, $node)
        || !$isNumber($node[0]) || !$isNumber($node[1])) {
        $refuse("nodes[{$n}]", 'узел должен быть парой чисел [x, y] в мм');
    }
}

$elements = $scene['elements'] ?? null;
if (!is_array($elements)) {
    $refuse('elements', 'поле elements должно быть списком стержней');
}
$elements = array_values($elements);
foreach ($elements as $e => $el) {
    if (!is_array($el)) $refuse("elements[{$e}]", 'стержень должен быть объектом');
    foreach (['i', 'j'] as $end) {
        if (!array_key_exists($end, $el) || !$isIndex($el[$end])) {
            $refuse("elements[{$e}].{$end}", 'нужен номер узла');
        }
        if ((int)$el[$end] < 0 || (int)$el[$end] >= $nodeCount) {
            $refuse("elements[{$e}].{$end}", 'ссылка на несуществующий узел');
        }
    }
    if ((int)$el['i'] === (int)$el['j']) {
        $refuse("elements[{$e}].j", 'конец стержня совпадает с началом');
    }
    foreach (['E', 'A', 'I'] as $field) {
        if (!array_key_exists($field, $el) || !$isNumber($el[$field]) || (float)$el[$field] <= 0.0) {
            $refuse("elements[{$e}].{$field}", 'должно быть числом больше нуля (мм, Н, МПа)');
        }
    }
    if (array_key_exists('releases', $el)) {
        if (!is_array($el['releases'])) $refuse("elements[{$e}].releases", 'нужен объект с концами i и j');
        foreach (['i', 'j'] as $end) {
            if (!array_key_exists($end, $el['releases'])) continue;
            if (!is_array($el['releases'][$end])) $refuse("elements[{$e}].releases.{$end}", 'нужен список степеней свободы ux, uy, rz');
            foreach (array_values($el['releases'][$end]) as $dof) {
                if (!is_string($dof) || !in_array($dof, ['ux', 'uy', 'rz'], true)) {
                    $refuse("elements[{$e}].releases.{$end}", 'неизвестная степень свободы: только ux, uy, rz');
                }
            }
        }
    }
}

$supports = $scene['supports'] ?? [];
if (!is_array($supports)) $refuse('supports', 'поле supports должно быть списком опор');
$supports = array_values($supports);
foreach ($supports as $s => $support) {
    if (!is_array($support) || !array_key_exists('node', $support) || !$isIndex($support['node'])) {
        $refuse("supports[{$s}].node", 'нужен номер узла');
    }
    if ((int)$support['node'] < 0 || (int)$support['node'] >= $nodeCount) {
        $refuse("supports[{$s}].node", 'ссылка на несуществующий узел');
    }
    $fix = $support['fix'] ?? [];
    if (!is_array($fix)) $refuse("supports[{$s}].fix", 'нужен список степеней свободы ux, uy, rz');
    foreach (array_values($fix) as $dof) {
        if (!is_string($dof) || !in_array($dof, ['ux', 'uy', 'rz'], true)) {
            $refuse("supports[{$s}].fix", 'неизвестная степень свободы: только ux, uy, rz');
        }
    }
}

$loads = $scene['loads'] ?? [];
if (!is_array($loads)) $refuse('loads', 'поле loads должно быть списком нагрузок');
$loads = array_values($loads);
foreach ($loads as $l => $load) {
    if (!is_array($load) || !array_key_exists('node', $load) || !$isIndex($load['node'])) {
        $refuse("loads[{$l}].node", 'нужен номер узла');
    }
    if ((int)$load['node'] < 0 || (int)$load['node'] >= $nodeCount) {
        $refuse("loads[{$l}].node", 'ссылка на несуществующий узел');
    }
    foreach (['fx', 'fy', 'mz'] as $field) {
        if (array_key_exists($field, $load) && !$isNumber($load[$field])) {
            $refuse("loads[{$l}].{$field}", 'должно быть числом (Н или Н·мм)');
        }
    }
}

$scene['nodes'] = $nodes;
$scene['elements'] = $elements;
$scene['supports'] = $supports;
$scene['loads'] = $loads;

try {
    $mem = RitaMemory::open(':memory:');
    $mem->deploy();
    $answer = (new RitaFrameSolver($mem))->solve($scene);
} catch (Throwable $e) {
    fwrite(STDERR, 'Решатель не запустился: ' . $e->getMessage() . "\n");
    exit(1);
}

echo json_encode($answer, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), "\n";
exit($answer['error'] === null ? 0 : 1);
