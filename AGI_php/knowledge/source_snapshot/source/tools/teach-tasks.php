<?php
declare(strict_types=1);
/**
 * Проверка задач уроков (Rita/docs/49-TEACHING.md, teach.task): каждую задачу решает решатель Риты; задача годится, если
 * понятие темы есть в картине мира и в ответе решателя есть числа. Память — из Rita/kb в памяти процесса.
 *   php Rita/tools/teach-tasks.php [--from=1000]   — проверить строки teach.task с n ≥ from (код выхода 1 — есть ошибки)
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/learning/RitaTeach.php';
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$mem = RitaMemory::open(':memory:');
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-teach-tasks-empty-' . getmypid(), $root . '/lex');
$world = new RitaWorld($mem, new RitaTrace());
$err = []; $ok = 0;
foreach ($mem->rows("SELECT n, key_name, dir, note_ru FROM rita_order WHERE tbl = 'teach.task' AND version = 1 AND n >= ? ORDER BY n", [(int)($opt['from'] ?? 1000)]) as $t) {
    $where = "n={$t['n']} {$t['key_name']} «{$t['note_ru']}»";
    if ($world->concept((string)$t['key_name']) === null) { $err[] = "нет понятия темы: {$where}"; continue; }
    if (!in_array($t['dir'], ['example', 'practice'], true)) { $err[] = "вид не example и не practice: {$where}"; continue; }
    $reply = (string)((new RitaThink($mem, null))->think('teach:check', (string)$t['note_ru'])['reply'] ?? '');
    $head = preg_match('/^Ответ:\s*([^.]+?)(?:\s—|\.\s|$)/u', $reply, $m) ? $m[1] : (preg_match('/=\s*([^.]+?)(?:\.|$)/u', $reply, $m2) ? $m2[1] : '');
    if (!preg_match('/\d/u', $head)) { $err[] = "решатель Риты не дал числового ответа: {$where} → «" . mb_substr($reply, 0, 120) . '»'; continue; }
    $ok++;
}
foreach ($err as $e) echo "ОШИБКА  {$e}\n";
echo "Задач решено: {$ok}\n", $err === [] ? "Итог: ошибок нет\n" : 'Итог: ошибок ' . count($err) . "\n";
exit($err === [] ? 0 : 1);
