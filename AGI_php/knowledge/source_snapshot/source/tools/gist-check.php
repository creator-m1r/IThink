<?php
declare(strict_types=1);
/**
 * Проверка кратких содержаний для базы смысла (RitaGist, D-295r): каждое произведение папки (строки rita_book файлов)
 * кодируется в факты; нужно: герой найден, фактов не меньше пяти, доля сущностей картины мира (не слов) — от половины.
 * Печатает пересказ из кодов — исполнитель видит, что Рита поняла. Код выхода 1 — есть ошибки.
 *   php Rita/tools/gist-check.php Rita/kb/world/gist/gb1
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$dir = $argv[1] ?? '';
if (!is_dir($dir)) { fwrite(STDERR, "нужна папка\n"); exit(2); }
$ids = [];
foreach (glob(rtrim($dir, '/') . '/*.sql') as $f) { preg_match_all("/^\\('([a-z0-9_]+)',\\s*'/mu", (string)file_get_contents($f), $mm); foreach ($mm[1] as $id) $ids[$id] = basename($f); }
$m = RitaMemory::open(sys_get_temp_dir() . '/rita-gist-check-' . getmypid() . '.sqlite');
$m->deploy(null, sys_get_temp_dir() . '/rita-gist-check-memory');
$w = new RitaWorld($m, new RitaTrace()); $wd = new RitaWord($m);
$sp = new RitaSpeak($wd, $w, new RitaBranch($m, new RitaTrace()), $m, new RitaTrace());
$g = new RitaGist($m, $w, new RitaTextEntities($m, $w, $wd), new RitaProcessAbstract($m, $w), fn($c, $k, $n = 'sg', $mods = []) => $sp->phrase($c, $k, $n, $mods), $wd);
$err = 0;
foreach ($ids as $id => $file) {
    $b = $m->row('SELECT * FROM rita_book WHERE id = ?', [$id]);
    if ($b === null) { echo "ОШИБКА {$id} ({$file}): строки rita_book нет в базе — синтаксис файла?\n"; $err++; continue; }
    $r = $g->read((string)$b['plot'], 'book:' . $id, (string)$b['title'], 'book');
    $refs = array_merge(...array_map(fn($f) => [$f['agent'], ...$f['patient'], ...array_column($f['place'], 'ref')], $r['facts'] ?: [['agent' => '', 'patient' => [], 'place' => []]]));
    $refs = array_values(array_filter($refs));
    $known = count(array_filter($refs, fn($x) => str_starts_with($x, 'obj:') || str_starts_with($x, 'name:')));
    $share = $refs === [] ? 0 : $known / count($refs);
    $bad = [];
    if ($r['hero'] === '') $bad[] = 'герой не найден';
    if (count($r['facts']) < 5) $bad[] = 'фактов ' . count($r['facts']) . ' (< 5)';
    if ($share < 0.5) $bad[] = sprintf('понятных сущностей %d %%', $share * 100);
    printf("%s «%s»: фактов %d, герой %s, сущностей картины мира %d %%\n  %s\n", $bad === [] ? 'ок    ' : 'ОШИБКА', $b['title'], count($r['facts']), $r['hero'] ?: '—', $share * 100, $g->tell('book:' . $id, 6));
    if ($bad !== []) { echo '  → ' . implode('; ', $bad) . "\n"; $err++; }
}
foreach (['', '-wal', '-shm'] as $sfx) @unlink(sys_get_temp_dir() . '/rita-gist-check-' . getmypid() . '.sqlite' . $sfx);   // база и её журналы (журнал WAL — до 60 МБ на прогон)
echo $err === 0 ? "Итог: ошибок нет (" . count($ids) . " произведений)\n" : "Итог: ошибок {$err}\n";
exit($err === 0 ? 0 : 1);
