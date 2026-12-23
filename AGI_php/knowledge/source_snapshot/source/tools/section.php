<?php
declare(strict_types=1);

/**
 * Прямой запуск решателя геометрии сечения (Rita/docs/84-ENG-SOLVERS.md).
 *   php Rita/tools/section.php --section=section.json
 * Сечение — объект {shape, …}: rect {b, h}, circle {d}, ring {d, di}, ibeam {h, b, tw, tf}; ответ — JSON RitaSection.
 * Неверное описание — JSON {ok: false, field, error} и код 1: поле названо, PHP не падает.
 */
require_once dirname(__DIR__) . '/brain/competences/engineering/solvers/RitaSection.php';

$refuse = static function (string $field, string $message): never {
    echo json_encode(['ok' => false, 'field' => $field, 'error' => $message],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), "\n";
    exit(1);
};

$sectionFile = '';
foreach (array_slice($argv, 1) as $arg) {
    if (str_starts_with($arg, '--section=')) $sectionFile = substr($arg, 10);
    else $refuse('section', "Неизвестный аргумент: {$arg}");
}
if ($sectionFile === '') {
    $refuse('section', 'Нужно сечение: php Rita/tools/section.php --section=файл.json');
}
if (!is_file($sectionFile)) {
    $refuse('section', "Файл сечения не найден: {$sectionFile}");
}

try {
    $section = json_decode((string)file_get_contents($sectionFile), true, 512, JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    $refuse('section', 'сечение не читается как JSON: ' . $e->getMessage());
}
if (!is_array($section) || array_is_list($section)) {
    $refuse('section', 'сечение должно быть объектом с полем shape');
}

$isNumber = static fn(mixed $v): bool => is_int($v) || (is_float($v) && is_finite($v));

$shape = $section['shape'] ?? null;
$dimensions = match ($shape) {
    'rect' => ['b', 'h'],
    'circle' => ['d'],
    'ring' => ['d', 'di'],
    'ibeam' => ['h', 'b', 'tw', 'tf'],
    default => null,
};
if ($dimensions === null) {
    $refuse('shape', 'нужна форма: rect, circle, ring или ibeam');
}
foreach ($dimensions as $field) {
    if (!array_key_exists($field, $section) || !$isNumber($section[$field])) {
        $refuse($field, 'должно быть числом (мм)');
    }
}

$answer = (new RitaSection())->of($section);

echo json_encode($answer, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), "\n";
exit($answer['error'] === null ? 0 : 1);
