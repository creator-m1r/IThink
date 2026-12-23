<?php
declare(strict_types=1);
/**
 * Представления сущности (RitaRepr, Rita/docs/51-ENTITY-MODEL.md, этапы 22 и 24).
 *   php Rita/tools/repr.php --of=obj:table        — виды представлений и сверка строение ↔ 3D
 *   php Rita/tools/repr.php --coverage            — покрытие и расхождения изделий (кандидаты на связи has_part)
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '3072M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$mem = RitaMemory::open(':memory:');
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-repr-empty-' . getmypid(), $root . '/lex');
$w = new RitaWorld($mem, new RitaTrace()); $r = new RitaRepr($mem, $w);
if (isset($opt['of'])) { echo json_encode(['of' => $r->of((string)$opt['of']), 'parts' => $r->checkParts((string)$opt['of'])], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
$c = $r->coverage();
printf("Понятий с двумя и более представлениями: %d; по видам: %s\nИзделий сверено %d, строение совпало хоть в одной детали у %d\n", $c['multi'],
    implode(', ', array_map(fn($k, $v) => "$k $v", array_keys($c['kinds']), $c['kinds'])), $c['products_checked'], $c['products_agree']);
foreach (array_column($mem->rows("SELECT id FROM rita_concept WHERE id LIKE 'obj:%' ORDER BY id"), 'id') as $id) {
    $x = $r->checkParts((string)$id);
    if ($x !== null && $x['only3d'] !== []) echo "  {$id} ({$x['product']}): в 3D есть, в строении нет — " . implode(', ', $x['only3d']) . "\n";
}
