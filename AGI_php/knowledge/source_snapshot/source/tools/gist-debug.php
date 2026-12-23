<?php
declare(strict_types=1);
/**
 * Отладка базы смысла на полном тексте (D-295r): предложение → факты-коды → обратно в слова; главные сущности,
 * пересказ сжатый и по эпизодам. Для разбора ошибок группами (что теряется, что искажается).
 *   php Rita/tools/gist-debug.php data/academy/math/04-falez-pifagor.txt [--facts=40] [--from=0] [--size=6] [--json]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$opt = []; $args = [];
foreach (array_slice($argv, 1) as $a) { if (preg_match('/^--([a-z_]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true; else $args[] = $a; }
$file = $args[0] ?? '';
$m = RitaMemory::open((string)($opt['db'] ?? sys_get_temp_dir() . '/rita-gist-debug-' . getmypid() . '.sqlite'));
$m->deploy(null, sys_get_temp_dir() . '/rita-gist-debug-memory');
$w = new RitaWorld($m, new RitaTrace()); $wd = new RitaWord($m);
$sp = new RitaSpeak($wd, $w, new RitaBranch($m, new RitaTrace()), $m, new RitaTrace());
$g = new RitaGist($m, $w, new RitaTextEntities($m, $w, $wd), new RitaProcessAbstract($m, $w), fn($c, $k, $n = 'sg', $mods = []) => $sp->phrase($c, $k, $n, $mods), $wd);
$t0 = microtime(true);
$r = $g->read((string)file_get_contents($file), 'text:debug', basename($file));
$facts = $g->facts('text:debug'); $byN = array_column($facts, null, 'n');
$sent = $r['sentences'];
printf("%s: предложений %d, фактов %d, %.1f с; герой %s\n", basename($file), count($sent), count($facts), microtime(true) - $t0, $r['hero']);
$top = array_slice($r['salience'], 0, 12, true);
echo 'Главные: ' . implode(', ', array_map(fn($k, $v) => $k . ' ' . round($v, 1), array_keys($top), $top)) . "\n";
$how = array_count_values(array_column($facts, 'how')); arsort($how);
echo 'Как найден деятель: ' . json_encode($how, JSON_UNESCAPED_UNICODE) . "\n";
echo "Пересказ: " . $g->tell('text:debug', (int)($opt['size'] ?? 6)) . "\n\n";
$from = (int)($opt['from'] ?? 0); $n = (int)($opt['facts'] ?? 30);
$byK = [];
foreach ($r['facts'] as $f) $byK[$f['k']][] = $f['n'];
foreach (array_slice(array_keys($sent), $from, $n) as $k) {
    echo "[$k] " . $sent[$k] . "\n";
    foreach ($byK[$k] ?? [] as $fn) { $f = $byN[$fn]; echo '   ' . ($f['is_key'] ? '★' : ' ') . " {$f['how']}: {$f['agent']} {$f['act']}" . ($f['patient'] ? ' → ' . implode(',', $f['patient']) : '') . ($f['place'] ? ' @ ' . implode(',', array_map(fn($p) => ($p['prep'] ?? '') . ' ' . $p['ref'], $f['place'])) : '') . "\n      = " . $g->factText($f, $byN) . "\n"; }
}
foreach (['', '-wal', '-shm'] as $sfx) @unlink(sys_get_temp_dir() . '/rita-gist-debug-' . getmypid() . '.sqlite' . $sfx);   // база и её журналы (журнал WAL — до 60 МБ на прогон)
