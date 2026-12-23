<?php
declare(strict_types=1);
/**
 * Понятия, бедные связями (для заданий конвейера «связи»): понятия слоёв с наименьшим числом связей, кроме is_a, — с родом,
 * сутью и тем, какие связи уже есть. Luna дописывает связи по этому списку.
 *   php Rita/tools/poor-links.php --layer=science.biology,science.medicine [--limit=40] [--offset=0] [--links=1]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '2048M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$mem = RitaMemory::open((string)($opt['db'] ?? $root . '/var/poor-links/brain.sqlite'));
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-poor-empty', $root . '/lex');
$w = new RitaWorld($mem, new RitaTrace());
$cross = new RitaCross($mem, $w);
$layers = array_filter(array_map('trim', explode(',', (string)($opt['layer'] ?? ''))));
$n = [];
foreach ($mem->rows("SELECT subj, COUNT(*) c FROM rita_relation WHERE rel <> 'is_a' GROUP BY subj") as $r) $n[$r['subj']] = (int)$r['c'];
$rows = [];
foreach ($mem->rows("SELECT id FROM rita_concept WHERE id LIKE 'obj:%' ORDER BY id") as $r) {
    $c = (string)$r['id']; $l = $cross->layer($c);
    if ($layers && !array_filter($layers, fn($p) => str_starts_with($l, $p))) continue;
    if (isset($opt['links']) && ($n[$c] ?? 0) !== (int)$opt['links']) continue;   // ровно столько связей (дорожки не пересекаются)
    $rows[] = [$n[$c] ?? 0, $c, $l];
}
usort($rows, fn($a, $b) => [$a[0], $a[1]] <=> [$b[0], $b[1]]);
$rows = array_slice($rows, (int)($opt['offset'] ?? 0), (int)($opt['limit'] ?? 40));
foreach ($rows as [$k, $c, $l]) {
    $cc = $w->concept($c);
    $name = trim(($cc['mods'] ?? '') . ' ' . ($cc['head'] ?? '') . ' ' . preg_replace('/:[a-z_]+/', '', (string)($cc['tail'] ?? '')));
    $ess = $w->essence($c)[0]['note_ru'] ?? '';
    $have = array_map(fn($r) => "{$r['rel']} {$r['obj']}", $mem->rows("SELECT rel, obj FROM rita_relation WHERE subj = ? AND rel <> 'is_a' ORDER BY rel, obj", [$c]));
    echo "{$c} «{$name}» [{$l}] род " . ($w->genus($c) ?? '—') . "; связей {$k}" . ($have ? ': ' . implode(', ', $have) : '') . "\n    суть: " . mb_substr($ess, 0, 160) . "\n";
}
echo 'Показано: ' . count($rows) . "\n";
