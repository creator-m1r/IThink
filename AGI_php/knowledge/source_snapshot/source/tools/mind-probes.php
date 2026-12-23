<?php
declare(strict_types=1);
/**
 * Прогон проб модулей мышления (D-576m): php Rita/tools/mind-probes.php [модуль]
 * Каждая проба — свой разговор на копии памяти (основная не меняется): реплики по очереди, последний ответ сверяется с
 * ожидаемым. Итог — по модулям-владельцам: что сломалось, чей это модуль, журнал хода мысли провалившейся пробы.
 */
putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
putenv('RITA_ROOT=' . $root);
require 'Rita/brain/core/think/RitaThink.php';
$copy = sys_get_temp_dir() . '/rita-probes-' . getmypid() . '.sqlite';
copy('Rita/var/brain.sqlite', $copy);
$mem = RitaMemory::open($copy);
$mem->pdo->exec((string)file_get_contents('Rita/kb/99-mind-probes.sql')); // несколько операторов: exec() с prepare выполнил бы только первый
$only = $argv[1] ?? '';
$rows = $mem->rows('SELECT * FROM rita_mind_probe' . ($only !== '' ? ' WHERE module = ?' : '') . ' ORDER BY n', $only !== '' ? [$only] : []);
$t = new RitaThink($mem);
$ok = 0; $bad = [];
foreach ($rows as $p) {
    $ses = 'probe-' . $p['n'] . '-' . getmypid();
    $reply = '';
    foreach ((array)json_decode((string)$p['inputs'], true) as $q) { $r = $t->think($ses, (string)$q); $reply = (string)($r['reply'] ?? ''); }
    $pass = @preg_match('~' . str_replace('~', '\~', (string)$p['expect']) . '~iu', $reply) === 1;
    if ($pass) { $ok++; continue; }
    $log = (string)($mem->value("SELECT log FROM rita_think_log WHERE session = ? AND stage = 'reply' ORDER BY rowid DESC LIMIT 1", [$ses]) ?? '');
    $who = [];
    foreach ((array)json_decode($log, true) as $e) if (!empty($e['changed']) || !empty($e['err'])) $who[] = $e['module'] . (!empty($e['err']) ? ' (ошибка)' : '');
    $bad[] = sprintf("✗ %s #%d: ждали /%s/, ответ «%s»; изменили: %s", $p['module'], $p['n'], $p['expect'], mb_substr($reply, 0, 120), $who ? implode(', ', $who) : 'никто (ответ ядра)');
}
printf("проб: %d, прошли: %d, не прошли: %d\n", count($rows), $ok, count($bad));
foreach ($bad as $b) echo $b, "\n";
@unlink($copy);
