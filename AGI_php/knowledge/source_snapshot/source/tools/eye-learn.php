<?php
declare(strict_types=1);

/**
 * Пакетное обучение образам из командной строки (Rita/docs/30-IMAGINATION.md, раздел 10; D-233m): файл JSON Lines с
 * разметками глаза-учителя rita-eye/1 (страница web/rita-eye.html → «Скачать разметку») → контуры и ядро образов в памяти.
 *
 *   php Rita/tools/eye-learn.php разметка.jsonl [--db=путь.sqlite]
 *
 * В конце — ядро: понятие, сторона, поза, сколько снимков вошло.
 */

require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';

$file = null; $db = null;
foreach (array_slice($argv, 1) as $a) { if (str_starts_with($a, '--db=')) $db = substr($a, 5); else $file = $a; }
if ($file === null || !is_file($file)) { fwrite(STDERR, "php Rita/tools/eye-learn.php разметка.jsonl [--db=…]\n"); exit(2); }
$mem = RitaMemory::open($db);
$mem->deploy();
$rita = new RitaThink($mem, null);
$n = 0; $bad = 0;
foreach (new SplFileObject($file) as $i => $line) {
    if (trim((string)$line) === '') continue;
    $eye = json_decode((string)$line, true);
    if (!is_array($eye) || ($eye['format'] ?? null) !== 'rita-eye/1') { $bad++; continue; }
    $rita->learnEye($eye, 'eye-file:' . basename($file) . ':' . ($eye['name'] ?? $i));
    $n++;
}
echo "Снимков: {$n}" . ($bad ? ", пропущено строк: {$bad}" : '') . "\n";
foreach ($mem->rows('SELECT concept, view, pose, n FROM rita_shape_core ORDER BY concept, view, n DESC') as $r) echo "  {$r['concept']}  {$r['view']}  поза {$r['pose']}: {$r['n']}\n";
