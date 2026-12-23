<?php
declare(strict_types=1);

$root = dirname(__DIR__, 2);
chdir($root);
putenv('RITA_AUTOSYNC=off');
require_once $root . '/Rita/var/code/cipher/mind_asm.php';

$args = array_slice($argv, 1);
$dbPath = (string)($args[0] ?? 'Rita/var/learn/meaning-books.sqlite');
$outDir = (string)($args[1] ?? 'Rita/kb/asm');
$limit = 0;
foreach ($args as $arg) {
    if (str_starts_with($arg, '--limit=')) $limit = (int)substr($arg, 8);
}
if (!is_dir($outDir)) mkdir($outDir, 0775, true);
$db = dbOpen($dbPath);
echo asmFromMeaning($db, $outDir, $limit) . PHP_EOL;
