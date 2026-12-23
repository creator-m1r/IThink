<?php
declare(strict_types=1);

/**
 * Рита читает книгу (Rita/docs/25-READING.md): приём, оценка, нарезка, чтение каждого предложения своим мышлением,
 * итог — во временной памяти (rita_reading_sentence, rita_learn) и очередь на проверку руководителю с цитатами.
 *
 *   php Rita/tools/read-book.php <файл.txt|.md|.fb2|.epub> [--limit=N] [--force] [--assess]
 *        [--db=Rita/var/read/brain.sqlite] [--report=файл.md] [--json]
 *
 * --assess — только оценить книгу; --dry — не записывать понятое в память (только очередь); --force — читать и книгу с решением skip; --limit — первые N предложений.
 * Память — общая с лабораторией (Rita/var/lab): понятое записывается самоизученным (статус self, источник
 * self:book:<книга>:<предложение>) — Рита отвечает им сразу; утверждает или извлекает человек (Rita/tools/self-knowledge.php,
 * страница лаборатории). Rita/kb не меняется.
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '1024M');

$opt = []; $files = [];
foreach (array_slice($argv, 1) as $a) {
    if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? true; else $files[] = $a;
}
$path = $files[0] ?? null;
if ($path === null || !is_file($path)) { fwrite(STDERR, "Нужен файл книги\n"); exit(2); }

$root = dirname(__DIR__);
$mem = RitaMemory::open($opt['db'] ?? $root . '/var/lab/brain.sqlite');
$mem->deploy(null, getenv('RITA_MEMORY_DIR') ?: $root . '/var/lab/memory');
$word = new RitaWord($mem);
$reader = new RitaRead($mem, $word, !isset($opt['dry']));

$id = preg_replace('/[^\p{L}\d_-]+/u', '_', pathinfo($path, PATHINFO_FILENAME));
$book = RitaRead::extract($path);
$sentences = $reader->sentences($book);
$assess = $reader->assess($book, $sentences);
$f = $assess['features'];
echo "Книга «{$book['title']}»" . ($book['author'] ? " — {$book['author']}" : '') . ", {$book['format']}: глав " . count($book['chapters']) . ", предложений {$f['sentences']}, слов {$f['words']}\n";
echo "Оценка: {$assess['verdict']} ({$assess['kind']}) — {$assess['why']}; кириллица {$f['cyr']}, знакомых слов {$f['known']}, реплик {$f['dialogue']}, определений {$f['defs']}\n";
$reader->store($id, $path, $book, $assess, $sentences);
if (isset($opt['assess']) || ($assess['verdict'] === 'skip' && !isset($opt['force']))) exit(0);

$trace = new RitaTrace(); $world = new RitaWorld($mem, $trace);
$branch = new RitaBranch($mem, $trace); $branch->setIsa(fn($a, $b) => $world->isa($a, $b));
$parser = new RitaSentence($word, $mem, $trace, fn(string $l): bool => $word->senses($l) !== [] || $world->findByName($l, []) !== null);
$learner = new RitaLearn($mem, $world, $word);
$prev = null; $chapterNow = null;
$limit = isset($opt['limit']) ? (int)$opt['limit'] : PHP_INT_MAX;
$count = []; $t0 = microtime(true);
foreach ($sentences as $k => [$chapter, $text]) {
    if ($k >= $limit) break;
    $n = $k + 1;
    // Вопросы и восклицания автора («Почему же?») — не утверждения о мире; длинное — пока не по силам.
    if ($chapter !== $chapterNow) { $chapterNow = $chapter; $prev = null; }
    if (preg_match('/[?!]\s*[»"]?$/u', $text) || mb_strlen($text) > 400 || mb_strlen($text) < 8) { $prev = null; $reader->mark($id, $n, 'skipped', '', []); $count['skipped'] = ($count['skipped'] ?? 0) + 1; continue; }
    try {
        $r = $reader->readSentence($parser, $world, $learner, $text, $prev, "book:{$id}:{$n}");
        $status = $r['status']; $prev = $r['subject'];
        $reader->mark($id, $n, $status, '', array_map(fn($c) => trim(implode(' ', array_filter($c))), $r['claims']));
    } catch (Throwable $e) {
        $status = 'not_understood';
        $prev = null;
        $reader->mark($id, $n, $status, 'error', [$e->getMessage()]);
    }
    $count[$status] = ($count[$status] ?? 0) + 1;
    if ($n % 100 === 0) fwrite(STDERR, "… {$n} предложений, " . round(microtime(true) - $t0) . " с\n");
}

$read = array_sum($count) - ($count['skipped'] ?? 0);
$names = ['def' => 'определения (новый род)', 'part' => 'состав (части)', 'told' => 'рассказы о понятиях', 'known' => 'уже известно',
    'conflict' => 'спорит с картиной мира', 'review' => 'похоже на образ — решить', 'unbound' => 'подлежащее не из картины мира',
    'hearsay' => 'предание («говорят, что»)', 'not_understood' => 'не поняла', 'skipped' => 'пропущено'];
echo "Прочитано {$read} предложений за " . round(microtime(true) - $t0) . " с:\n";
foreach ($names as $k => $title) if (isset($count[$k])) echo sprintf("  %-26s %5d  %4.1f%%\n", $title, $count[$k], $read ? 100 * $count[$k] / max(1, $read) : 0);
$understood = ($count['def'] ?? 0) + ($count['part'] ?? 0) + ($count['told'] ?? 0) + ($count['known'] ?? 0) + ($count['conflict'] ?? 0) + ($count['review'] ?? 0);
echo 'Понято: ' . ($read ? round(100 * $understood / $read, 1) : 0) . "%\n";

// Очередь на проверку руководителю: новое и спорное — с цитатой и тем, что Рита из неё вывела.
if (isset($opt['report'])) {
    $md = ["# Чтение: «{$book['title']}» — на проверку", '', "Оценка: {$assess['verdict']} ({$assess['kind']}), {$assess['why']}. Понято "
        . ($read ? round(100 * $understood / $read, 1) : 0) . "% из {$read} предложений.", ''];
    foreach (['conflict' => 'Спорит с картиной мира', 'def' => 'Определения', 'review' => 'Похоже на образ', 'part' => 'Состав', 'told' => 'Рассказы о понятиях', 'unbound' => 'Подлежащее не из картины мира', 'not_understood' => 'Не поняла (образцы для разбора)'] as $st => $title) {
        $rows = $mem->rows('SELECT n, text, query, result FROM rita_reading_sentence WHERE book = ? AND status = ? ORDER BY n', [$id, $st]);
        if ($rows === []) continue;
        $md[] = "## {$title} — " . count($rows); $md[] = '';
        foreach (array_slice($rows, 0, $st === 'not_understood' ? 40 : 400) as $r) {
            $res = implode('; ', json_decode((string)$r['result'], true) ?: []);
            $md[] = "- [{$r['n']}] «{$r['text']}»" . ($res !== '' ? " → {$res}" : '') . ($st === 'not_understood' ? " ({$r['query']})" : '');
        }
        $md[] = '';
    }
    file_put_contents((string)$opt['report'], implode("\n", $md));
}
if (isset($opt['json'])) echo json_encode(['book' => $id, 'assess' => $assess, 'count' => $count], JSON_UNESCAPED_UNICODE), "\n";
