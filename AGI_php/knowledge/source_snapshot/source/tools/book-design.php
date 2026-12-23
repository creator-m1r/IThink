<?php
declare(strict_types=1);

/**
 * Опыт проектирования из книг (D-309r, Rita/docs/66-BOOKS-SELF-LEARNING.md): Рита читает книгу и выписывает правила
 * конструктора и порядок проектирования — со статусом и цитатой; одинаковые правила разных книг закрепляются.
 *
 *   php Rita/tools/book-design.php <книга.txt|.md|.fb2|.epub|.pdf|скан.png>… [--from=1] [--pages=50] [--db=…]  — прочитать
 *   php Rita/tools/book-design.php --report [--db=…] [--limit=20]                                     — что извлечено
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/learning/RitaRead.php';
require_once __DIR__ . '/../brain/learning/RitaBookDesign.php';
require_once __DIR__ . '/../brain/perception/RitaDecode.php';
require_once __DIR__ . '/../brain/competences/engineering/solvers/RitaDimsFull.php';

$files = []; $o = [];
foreach (array_slice($argv, 1) as $a) { if (str_starts_with($a, '--')) { [$k, $v] = array_pad(explode('=', substr($a, 2), 2), 2, true); $o[$k] = $v; } else $files[] = $a; }
$db = (string)($o['db'] ?? __DIR__ . '/../var/read/brain.sqlite');
@mkdir(dirname($db), 0777, true);
$mem = RitaMemory::open($db);
$mem->deploy();
$word = new RitaWord($mem);
// Размерности формул книг сверяет полный анализатор СИ (П-36): слой обучения его сам не зовёт — анализатор подаётся от входа.
$dims = RitaDimsFull::fromRows(
    $mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'dim.unit' AND version = 1"),
    $mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'dim.const' AND version = 1")
);
$bd = new RitaBookDesign($mem, $word, $dims);

foreach ($files as $f) {
    // Книга любого вида: текст сам, PDF и сканы — через коннектор декодирования (поставщики — данные decode.provider).
    $book = (new RitaDecode($mem))->extract($f, (int)($o['from'] ?? 1), (int)($o['pages'] ?? 50)) ?? RitaRead::extract($f) + ['provider' => 'own', 'pages' => []];
    $sentences = (new RitaRead($mem, $word))->sentences($book);
    $n = $bd->read(substr(sha1_file($f), 0, 16), (string)($book['title'] ?? basename($f)), $sentences);
    $src = array_count_values(array_column($book['pages'] ?? [], 'source'));
    echo basename($f) . ': предложений ' . count($sentences) . ", правил и шагов проектирования {$n}" . ($src ? ' (страниц: ' . implode(', ', array_map(fn($k, $v) => "{$k} {$v}", array_keys($src), $src)) . ", поставщик {$book['provider']})" : '') . "\n";
}
if (isset($o['report']) || !$files) {
    $lim = (int)($o['limit'] ?? 20);
    foreach ($mem->rows('SELECT status, COUNT(*) AS n FROM rita_design_rule GROUP BY status') as $r) echo "{$r['status']}: {$r['n']}\n";
    foreach ($mem->rows("SELECT kind, status, subjects, quote FROM rita_design_rule ORDER BY CASE status WHEN 'law_candidate' THEN 0 WHEN 'stage' THEN 1 ELSE 2 END, n LIMIT {$lim}") as $r)
        echo "[{$r['kind']}/{$r['status']}] {$r['subjects']}: " . mb_substr($r['quote'], 0, 160) . "\n";
}
