<?php
declare(strict_types=1);

require_once __DIR__ . '/../brain/learning/RitaBookIngest.php';

$opt = []; $files = [];
foreach (array_slice($argv, 1) as $arg) {
    if (preg_match('/^--([a-zA-Z][a-zA-Z0-9_-]*)(?:=(.*))?$/s', $arg, $m)) $opt[$m[1]] = $m[2] ?? true;
    else $files[] = $arg;
}
if (!isset($opt['port']) || (count($files) !== 1 && !isset($opt['next']) && !isset($opt['list']) && !isset($opt['answer']) && !isset($opt['defer']) && !isset($opt['unknown']))) {
    fwrite(STDERR, "Использование: php Rita/tools/book-ingest.php файл --port=изолированный.sqlite --meta=метаданные.json | --port=... --next|--list=waiting|--answer=id --text=...|--defer=id|--unknown=id\n");
    exit(2);
}
try {
    if (count($files) === 1 && !in_array(strtolower(pathinfo($files[0], PATHINFO_EXTENSION)), ['txt', 'md', 'fb2', 'epub'], true)) {
        echo json_encode(['ok' => false, 'status' => 'unsupported', 'format' => strtolower(pathinfo($files[0], PATHINFO_EXTENSION)) ?: null, 'candidates' => []], JSON_UNESCAPED_UNICODE), "\n";
        exit(0);
    }
    $action = isset($opt['next']) || isset($opt['list']) || isset($opt['answer']) || isset($opt['defer']) || isset($opt['unknown']);
    if ($action) {
        $bridge = new RitaBookIngest((string)$opt['port']);
        if (isset($opt['next'])) { echo json_encode($bridge->nextQuestion(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
        if (isset($opt['list'])) { echo json_encode($bridge->questions(is_string($opt['list']) ? $opt['list'] : 'waiting'), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
        if (isset($opt['defer'])) { echo json_encode($bridge->deferQuestion((string)$opt['defer']), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
        if (isset($opt['unknown'])) { echo json_encode($bridge->answerQuestion((string)$opt['unknown'], '', true), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
        if (isset($opt['answer'])) { echo json_encode($bridge->answerQuestion((string)$opt['answer'], (string)($opt['text'] ?? '')), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
    }
} catch (Throwable $e) { fwrite(STDERR, $e->getMessage() . "\n"); exit(1); }
$meta = isset($opt['meta']) && is_string($opt['meta']) ? json_decode((string)@file_get_contents($opt['meta'])) : null;
if (!is_object($meta)) { fwrite(STDERR, "Метаданные должны быть JSON-объектом\n"); exit(2); }
$meta = (array)$meta;
try { $bridge ??= new RitaBookIngest((string)$opt['port']); }
catch (Throwable $e) { fwrite(STDERR, $e->getMessage() . "\n"); exit(1); }
try { echo json_encode($bridge->ingest($files[0], $meta), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; }
catch (Throwable $e) { fwrite(STDERR, $e->getMessage() . "\n"); exit(1); }
