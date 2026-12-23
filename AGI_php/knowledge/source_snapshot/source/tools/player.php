<?php
declare(strict_types=1);
/**
 * Плеер воображения (Rita/docs/60-PROCESS-ABSTRACTION.md, раздел 6, D-295r): текст → сущности → слои процесса → сжатая
 * абстракция в долговременную память → обратно: конкретные сущности → расчёт → пространство → 3D-образы → сцена.
 *   php Rita/tools/player.php "Эвакуатор тянет застрявшую машину тросом на 500 кг." [--bind=agent:obj:tractor] [--env=exec:moon_surface] [--json]
 *   php Rita/tools/player.php --memory — что в долговременной памяти абстракций
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$opt = []; $args = [];
foreach (array_slice($argv, 1) as $a) { if (preg_match('/^--([a-z_]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true; else $args[] = $a; }
$m = RitaMemory::open((string)($opt['db'] ?? sys_get_temp_dir() . '/rita-player.sqlite'));
$m->deploy(null, sys_get_temp_dir() . '/rita-player-memory');
$w = new RitaWorld($m, new RitaTrace());
$word = new RitaWord($m);
$abs = new RitaProcessAbstract($m, $w);
$name = fn(string $c): string => (string)($w->concept($c)['head'] ?? $c);
$player = new RitaPlayer($m, $w, new RitaImagine($m, $w, $word, new RitaTrace(), $name), $abs, new RitaRepr($m, $w));
if (isset($opt['memory'])) {
    foreach ($abs->memory() as $r) printf("%s  %s [%s] исход %s, роли %s, видела %d\n", $r['id'], $abs->name($r['process']), implode(' → ', array_map([$abs, 'name'], $r['schemas'])), $r['outcome'] ?: '—', json_encode($r['roles'], JSON_UNESCAPED_UNICODE), $r['seen']);
    exit(0);
}
$text = implode(' ', $args);
$ps = new RitaProcessScene($m, $w, $word);
$sc = $ps->build($text, isset($opt['env']) ? (string)$opt['env'] : null);
$ids = $abs->compress($sc, $text);
if ($ids === []) { echo "Процесса мира в тексте не нашла — абстракции нет.\n" . $ps->narrate($sc) . "\n"; exit(1); }
$bind = [];
foreach (array_filter(explode(',', (string)($opt['bind'] ?? ''))) as $x) { [$r, $c] = explode(':', $x, 2); $bind[$r] = $c; }
foreach ($ids as $id) {
    $r = $player->play($id, $bind, isset($opt['env']) ? (string)$opt['env'] : null);
    echo isset($opt['json']) ? json_encode($r, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n" : "{$id}\n" . $player->narrate($r) . "\n";
}
