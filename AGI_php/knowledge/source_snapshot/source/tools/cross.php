<?php
declare(strict_types=1);
/**
 * Перекрёстные связи (RitaCross, Rita/docs/50-CROSS-LINKS.md): память разворачивается из Rita/kb в памяти процесса (как
 * world-check), группы считает код Риты.
 *   php Rita/tools/cross.php --build                         — собрать группы, сводка и качество правил
 *   php Rita/tools/cross.php --report [--layer=science.geology] [--kind=family|analogy|derived|senses] [--unjudged] — группы для проверки
 *   php Rita/tools/cross.php --candidates [--layer=science] [--limit=300] — что описать рамками
 *   php Rita/tools/cross.php --check [--source=world:cross/]  — рамки по договору (код выхода 1 — есть ошибки)
 *   php Rita/tools/cross.php --of=obj:erosion                — группы понятия
 *   php Rita/tools/cross.php --learn                         — шаг исправления правил по вердиктам (предложение)
 *   php Rita/tools/cross.php --apply=<номер шага>            — применить предложенную правку (решение руководителя)
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$mem = RitaMemory::open(':memory:');
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-cross-empty-' . getmypid(), $root . '/lex');
$x = new RitaCross($mem, new RitaWorld($mem, new RitaTrace()));
if (isset($opt['check'])) {
    $err = $x->check((string)($opt['source'] ?? ''));
    foreach ($err as $e) echo "ОШИБКА  {$e}\n";
    if ($x->stale > 0) echo "заметка: вердиктов к группам, которых больше нет (правила изменились), — {$x->stale}\n";
    echo $err === [] ? "Итог: ошибок нет\n" : 'Итог: ошибок ' . count($err) . "\n";
    exit($err === [] ? 0 : 1);
}
if (isset($opt['candidates'])) {
    foreach ($x->candidates((string)($opt['layer'] ?? ''), (int)($opt['limit'] ?? 300)) as $c) echo "{$c['concept']} «{$c['head']}» [{$c['layer']}] — {$c['why']}: " . mb_substr($c['essence'], 0, 140) . "\n";
    exit(0);
}
if (isset($opt['learn'])) {
    // Шаг исправления (этапы 8–9): Рита ищет правку правила по вердиктам; применяет руководитель (--apply=<номер>).
    $step = (new RitaLearnStep($mem, $x))->step();
    echo $step === null ? "Нечего исправлять: ошибок на вердиктах нет\n" : json_encode($step, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
    exit(0);
}
if (isset($opt['apply'])) { echo (new RitaLearnStep($mem, $x))->apply((int)$opt['apply']) ? "Правка {$opt['apply']} применена\n" : "Нет предложенной правки {$opt['apply']}\n"; exit(0); }
if (isset($opt['report'])) { echo $x->report((string)($opt['layer'] ?? ''), (string)($opt['kind'] ?? ''), isset($opt['unjudged'])), "\n"; exit(0); }
if (isset($opt['of'])) { echo json_encode($x->of((string)$opt['of']), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
$r = $x->build();
printf("Рамок %d, групп %d (%s), членов %d\n", $r['frames'], $r['groups'], implode(', ', array_map(fn($k, $v) => "$k $v", array_keys($r['by_kind']), $r['by_kind'])), $r['members']);
foreach ($r['rules'] as $id => $q) printf("  правило %s: членов %d, проверено %d, отвергнуто %d%s\n", $id, $q['members'], $q['judged'], $q['rejected'], $q['suspect'] ? ' — ПОДОЗРИТЕЛЬНО' : '');
foreach ($r['needs'] as $what => $cs) printf("  НЕ ХВАТАЕТ СЛОЁВ: %s — %d: %s\n", $what, count($cs), implode(', ', array_slice($cs, 0, 8)));
