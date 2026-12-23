<?php
declare(strict_types=1);

/**
 * Новые слова учителя — в память Риты, чтобы они вышли в общую базу (Rita/memory/README.md, D-241p).
 *
 *   php Rita/tools/words-import.php [--db=Rita/var/lab/brain.sqlite] [--file=Rita/var/lab/fill/new-words.txt]
 *
 * Алиса не пишет слова в словарь (он ей закрыт): слова, которых в словаре нет, она складывает в fill/new-words.txt
 * («слово<TAB>слой»). Здесь каждое такое слово становится кандидатом `rita_learn` (kind = word, status = new, источник
 * alice:new-words): `memory-publish.php` выгружает его в папку машины, и после `git pull` кандидат есть у всех исполнителей.
 * Словарь пополняет человек или руководитель. Повторный запуск ничего не дублирует.
 */
require_once dirname(__DIR__) . '/brain/infra/RitaMemory.php';

$db = 'Rita/var/lab/brain.sqlite'; $file = 'Rita/var/lab/fill/new-words.txt';
foreach (array_slice($argv, 1) as $a) {
    if (str_starts_with($a, '--db=')) $db = substr($a, 5);
    elseif (str_starts_with($a, '--file=')) $file = substr($a, 7);
}
if (!is_file($file)) { fwrite(STDERR, "Нет файла {$file}\n"); exit(2); }
$mem = RitaMemory::open($db);
$now = gmdate('Y-m-d H:i:s');
$added = 0; $seen = 0;
foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
    [$word, $layer] = array_pad(explode("\t", $line, 2), 2, '');
    $word = trim(mb_strtolower($word));
    if ($word === '' || mb_strlen($word) > 60 || !preg_match('/^[\p{L}][\p{L} \-π]*$/u', $word)) continue;
    if ($mem->value("SELECT COUNT(*) FROM rita_learn WHERE kind = 'word' AND text = ?", [$word]) > 0) { $seen++; continue; }
    $mem->exec('INSERT INTO rita_learn (kind, text, lemma, context, suggest, domain, status, seen, first_at, last_at, source) VALUES (?,?,?,?,?,?,?,1,?,?,?)',
        ['word', $word, $word, mb_substr(trim($layer), 0, 400), 'нового слова нет в словаре: добавить словарём', null, 'new', $now, $now, 'alice:new-words']);
    $added++;
}
echo "Слов: добавлено {$added}, уже было {$seen}.\n";
