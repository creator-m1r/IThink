<?php
declare(strict_types=1);
/**
 * Пробелы картины мира по корпусу текстов (D-295r): какие существительные текстов не нашли понятия (word:, kinds:) — по
 * частоте, с примером предложения. Список — задание Luna: заведи понятие, и база смысла сразу его подхватит (код не меняется).
 *   php -d memory_limit=3G Rita/tools/gist-gaps.php [--top=150] [--md=файл.md]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z_]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__, 2);
$m = RitaMemory::open(sys_get_temp_dir() . '/rita-gist-gaps-' . getmypid() . '.sqlite');
$m->deploy(null, sys_get_temp_dir() . '/rita-gist-gaps-memory');
$w = new RitaWorld($m, new RitaTrace()); $wd = new RitaWord($m);
$te = new RitaTextEntities($m, $w, $wd);
$cnt = []; $ex = []; $files = 0;
foreach (glob("{$root}/data/academy/*/*.txt") as $f) {
    $files++;
    foreach ($te->read((string)file_get_contents($f))['sentences'] as $s) foreach ($s['entities'] ?? [] as $e) {
        $id = (string)($e['id'] ?? '');
        if (!in_array($e['how'] ?? '', ['word', 'kinds', 'unknown', 'genus'], true) && $id !== '') continue;
        if (($e['how'] ?? '') === 'name') continue;
        $h = mb_strtolower((string)$e['head']);
        if (mb_strlen($h) < 3 || $w->findByName($h, []) !== null) continue;
        $cnt[$h] = ($cnt[$h] ?? 0) + 1;
        $ex[$h] ??= mb_substr((string)$s['text'], 0, 140);
    }
}
arsort($cnt);
$top = array_slice($cnt, 0, (int)($opt['top'] ?? 150), true);
$lines = [];
foreach ($top as $h => $n) $lines[] = "| {$h} | {$n} | {$ex[$h]} |";
$md = "| Слово | Раз | Пример |\n| --- | --- | --- |\n" . implode("\n", $lines) . "\n";
if (isset($opt['md'])) file_put_contents((string)$opt['md'], $md); else echo $md;
fwrite(STDERR, "файлов {$files}, слов без понятия " . count($cnt) . "\n");
foreach (['', '-wal', '-shm'] as $sfx) @unlink(sys_get_temp_dir() . '/rita-gist-gaps-' . getmypid() . '.sqlite' . $sfx);   // база и её журналы (журнал WAL — до 60 МБ на прогон)
