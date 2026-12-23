<?php
declare(strict_types=1);

/**
 * Публикация выученного этой машины в GitHub (Rita/memory/README.md).
 *
 *   php Rita/tools/memory-publish.php            — выгрузить в Rita/memory/<машина>/ и проверить; git не трогать
 *   php Rita/tools/memory-publish.php --commit   — то же и коммит только этой папки
 *   php Rita/tools/memory-publish.php --push     — коммит и git push; отказ сервера — git pull и повтор
 *   --db=<путь к SQLite> (по умолчанию память мозга), --machine=<имя> (по умолчанию RITA_MACHINE или Rita/var/machine),
 *   --force — публиковать и при расхождениях с другими машинами
 *
 * Перед коммитом: выгрузка разворачивается в чистую память SQLite вместе с папками всех машин — файл, который
 * сломал бы развёртывание у других, не уходит; расхождения с другими машинами (один ключ — разные значения)
 * останавливают публикацию. Каждая машина пишет только свою папку, поэтому при слиянии конфликтов нет.
 * Опыт — разговоры людей — остаётся на машине (Rita/memory/.gitignore).
 */
require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';
require_once __DIR__ . '/memory-check.php';

$opt = ['commit' => false, 'push' => false, 'force' => false, 'db' => null];
foreach (array_slice($argv, 1) as $a) {
    if ($a === '--commit') $opt['commit'] = true;
    elseif ($a === '--push') { $opt['commit'] = true; $opt['push'] = true; }
    elseif ($a === '--force') $opt['force'] = true;
    elseif (str_starts_with($a, '--db=')) $opt['db'] = substr($a, 5);
    elseif (str_starts_with($a, '--machine=')) putenv('RITA_MACHINE=' . substr($a, 10));
}
putenv('RITA_MEMORY_DIR');                         // общий режим: папка этой машины внутри Rita/memory
$root = dirname(__DIR__, 2);
$memRoot = RitaMemory::memoryRoot();                 // Rita/memory или RITA_MEMORY_ROOT (проверки)
$machine = RitaMemory::machine();
$say = static fn(string $s) => fwrite(STDOUT, $s . "\n");
$fail = static function (string $s, int $code) { fwrite(STDERR, $s . "\n"); exit($code); };

$git = static function (string $args, ?array &$out = null) use ($memRoot): int {
    $out = [];
    exec('git -C ' . escapeshellarg($memRoot) . ' ' . $args . ' 2>&1', $out, $code);
    return $code;
};

// 0. С --push — сначала свежее из GitHub: расхождение с только что опубликованным другой машиной видно до отправки.
if ($opt['push'] && $git('rev-parse --abbrev-ref --symbolic-full-name @{u}') === 0) {
    if ($git('pull --no-rebase --no-edit', $out) !== 0) {
        $git('merge --abort');
        $fail('git pull не слился сам: ' . implode("\n", array_slice($out, -5)) . "\nРазрешите конфликт вне Rita/memory и повторите.", 6);
    }
}

// 1. Память этой машины — с уже опубликованным знанием других — и выгрузка своей папки.
$mem = RitaMemory::open($opt['db']);
$mem->deploy();
$export = (new RitaSync($mem))->export();
$dir = "{$memRoot}/{$machine}";
$rows = array_sum(array_diff_key($export['files'], array_flip(RitaSync::LOCAL_ONLY)));
$say("Машина {$machine}: выгружено строк {$rows} в {$dir} (" . implode(', ', array_map(static fn($f, $n) => "{$f}: {$n}", array_keys($export['files']), $export['files'])) . ').');

// 2. Расхождения с другими машинами.
$check = rita_memory_check($root);
$mine = array_values(array_filter($check['conflicts'], static fn($c) => isset($c['values'][$machine])));
foreach ($mine as $c) $say("Расхождение {$c['key']}: " . implode('; ', array_map(static fn($m, $v) => "{$m} = {$v}", array_keys($c['values']), $c['values'])));
if ($mine !== [] && !$opt['force']) $fail('Публикация остановлена: у этой машины и другой разные значения одних строк. Поправьте строку в базе (php Rita/tools/rita-cell.php) или --force.', 3);

// 3. Развёртывание в чистую память вместе с папками всех машин: сломанный файл не должен уйти к другим.
$probe = sys_get_temp_dir() . '/rita-publish-' . bin2hex(random_bytes(4)) . '.sqlite';
try {
    RitaMemory::open($probe)->deploy(null, $memRoot);
} catch (Throwable $e) {
    $fail('Публикация остановлена: выгрузка не разворачивается в чистую память: ' . $e->getMessage(), 4);
} finally {
    foreach ([$probe, "{$probe}-wal", "{$probe}-shm"] as $f) if (is_file($f)) @unlink($f);
}
$say('Проверка: выгрузка разворачивается в чистую память вместе с папками всех машин.');
if (!$opt['commit']) { $say('Git не трогали: --commit — коммит папки, --push — коммит и отправка.'); exit(0); }

// 4. Коммит только своей папки (и правил папки Rita/memory), остальная работа в рабочей копии не затрагивается.
// git — из папки памяти: репозиторий тот, где она лежит; пути — относительно неё.
$paths = implode(' ', array_map('escapeshellarg', array_values(array_filter([$machine, '.gitignore', 'README.md'], static fn($p) => file_exists("{$memRoot}/{$p}")))));
$git("add -- {$paths}");
if ($git("diff --cached --quiet -- {$paths}") === 0) { $say('Нового для публикации нет.'); if (!$opt['push']) exit(0); }
else {
    $counts = [];
    foreach (['10-learned-language.sql' => 'язык', '20-learned-world.sql' => 'мир', '30-learned-text.sql' => 'текст', '40-edits.sql' => 'правки'] as $f => $t) {
        if (isset($export['files'][$f])) $counts[] = "{$t} {$export['files'][$f]}";
    }
    $msg = "Рита: выученное машины {$machine} — " . implode(', ', $counts) . "\n\nВыгрузка RitaSync (Rita/tools/memory-publish.php), ревизия памяти {$export['revision']}.";
    if ($git('commit -m ' . escapeshellarg($msg) . " -- {$paths}", $out) !== 0) $fail("git commit: " . implode("\n", $out), 5);
    $say("Коммит: {$msg}");
}
if (!$opt['push']) exit(0);

// 5. Отправка: отказ сервера (на ветке появились чужие коммиты) — слияние и повтор; папки машин не пересекаются.
$git('rev-parse --abbrev-ref HEAD', $out);
$branch = trim($out[0] ?? '');
for ($try = 1; $try <= 4; $try++) {
    if ($git('push origin HEAD', $out) === 0) { $say("Отправлено в origin/{$branch}."); exit(0); }
    $say("Отправка не принята (попытка {$try}): " . trim(implode(' ', array_slice($out, -2))));
    if ($git('pull --no-rebase --no-edit origin ' . escapeshellarg($branch), $out) !== 0) {
        $git('merge --abort');
        $fail("git pull не слился сам: " . implode("\n", array_slice($out, -5)) . "\nРазрешите конфликт вне Rita/memory и повторите.", 6);
    }
    sleep(2 ** $try);
}
$fail('Отправить не удалось после четырёх попыток: проверьте доступ к GitHub.', 7);
