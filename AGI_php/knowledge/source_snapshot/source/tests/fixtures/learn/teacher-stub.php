<?php
// Учитель-заглушка петли «Рита-ученица» (Rita/docs/90): протокол OpenAI, ответ — записанный перевод главы chN.json
// по заголовку «Глава N.» в запросе. Запуск: php -S 127.0.0.1:18080 Rita/tests/fixtures/learn/teacher-stub.php
$in = json_decode((string)file_get_contents('php://input'), true);
$text = (string)($in['messages'][1]['content'] ?? '');
$n = preg_match('/Глава (\d+)\./u', $text, $m) ? $m[1] : '0';
// Режим «составь вопросы по главе» — quizN.json, иначе перевод главы chN.json.
$file = __DIR__ . (str_contains($text, 'Составь вопросы') ? "/quiz{$n}.json" : "/ch{$n}.json");
$answer = is_file($file) ? "Вот перевод главы:\n" . file_get_contents($file) : '{}';
header('Content-Type: application/json');
echo json_encode(['model' => 'stub', 'choices' => [['message' => ['role' => 'assistant', 'content' => $answer], 'finish_reason' => 'stop']]], JSON_UNESCAPED_UNICODE);
