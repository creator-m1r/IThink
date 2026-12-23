<?php
declare(strict_types=1);

require_once __DIR__ . '/../brain/learning/RitaBookIngest.php';

$opt = [];
foreach (array_slice($argv, 1) as $arg) {
    if (preg_match('/^--([a-zA-Z][a-zA-Z0-9_-]*)(?:=(.*))?$/s', $arg, $m)) $opt[$m[1]] = $m[2] ?? true;
}
if (!isset($opt['port']) || (!isset($opt['next']) && !isset($opt['list']) && !isset($opt['answer']) && !isset($opt['defer']) && !isset($opt['unknown']))) {
    fwrite(STDERR, "Usage: php Rita/tools/book-questions.php --port=PORT --next|--list=waiting|--answer=ID --text=TEXT|--defer=ID|--unknown=ID\n");
    exit(2);
}
try {
    $bridge = new RitaBookIngest((string)$opt['port']);
    if (isset($opt['next'])) $out = $bridge->nextQuestion();
    elseif (isset($opt['list'])) $out = $bridge->questions(is_string($opt['list']) ? $opt['list'] : 'waiting');
    elseif (isset($opt['defer'])) $out = $bridge->deferQuestion((string)$opt['defer']);
    elseif (isset($opt['unknown'])) $out = $bridge->answerQuestion((string)$opt['unknown'], '', true);
    else $out = $bridge->answerQuestion((string)$opt['answer'], (string)($opt['text'] ?? ''));
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
