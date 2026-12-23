<?php
declare(strict_types=1);

/**
 * Система времени Риты (Rita/docs/77-TIME.md, D-376r): шкала лет и системы событий через коннекторы.
 *
 *   php Rita/tools/time.php [--db=база.sqlite] --systems            — реестр систем событий
 *   php Rita/tools/time.php --check [--need=…|--all]                 — формы «когда» без разбора, «следствие раньше причины»
 *   php Rita/tools/time.php --parse="около XXVI века до н. э."       — запись «когда» → промежуток лет
 *   php Rita/tools/time.php --compare=obj:writing,obj:printing       — порядок двух событий или понятий
 *   php Rita/tools/time.php --timeline [--system=es:world] [--limit=20]
 *   php Rita/tools/time.php --emit-sample                            — образец коннектора-команды (контракт time.events)
 * --need — потребность (chronology, origin, bridge): какие системы подключить; --all — все включённые.
 * Без --db база разворачивается во временный файл из Rita/kb.
 */

require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';
require_once dirname(__DIR__) . '/brain/knowledge/time/RitaTime.php';

$opt = getopt('', ['db:', 'systems', 'check', 'need:', 'all', 'parse:', 'compare:', 'timeline', 'system:', 'limit:', 'emit-sample', 'json']);

if (isset($opt['emit-sample'])) {
    echo json_encode(['system' => 'es:external', 'source' => 'sample', 'events' => [
        ['id' => 'ext:sample_1', 'when' => '1961', 'note' => 'sample event: first human spaceflight', 'domains' => ['dom:science.astronomy']],
    ]], JSON_UNESCAPED_UNICODE), "\n";
    exit(0);
}

putenv('RITA_AUTOSYNC=off');
$db = $opt['db'] ?? null;
if ($db === null) {
    $db = sys_get_temp_dir() . '/rita-time-' . getmypid() . '.sqlite';
    @unlink($db);
    $m = RitaMemory::open($db);
    $m->deploy(null, sys_get_temp_dir() . '/rita-time-mem-' . getmypid());
    register_shutdown_function(fn() => @unlink($db));
} else $m = RitaMemory::open($db);

$t = new RitaTime($m);
$es = $t->systems();
if (isset($opt['all'])) { foreach ($es->systems() as $s) if ((int)$s['enabled'] === 1) $es->attach((string)$s['id']); }
else $t->need((string)($opt['need'] ?? 'chronology'));
$out = fn($v) => print(json_encode($v, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");
$fmt = fn(?array $e) => $e === null ? '—' : sprintf('%s [%d…%d]%s', $e['when'] !== '' ? $e['when'] : '?', $e['span']['from'], $e['span']['to'], $e['span']['about'] ? ' ≈' : '');

if (isset($opt['systems'])) {
    foreach ($es->systems() as $s) printf("%-16s %-8s %-7s %-26s %s%s\n", $s['id'], $s['connector'], $s['mode'], $s['need'], $s['title_ru'], (int)$s['enabled'] === 1 ? '' : ' (выключена)');
    exit(0);
}
if (isset($opt['parse'])) { $out($t->parse((string)$opt['parse'])); exit(0); }
if (isset($opt['compare'])) {
    [$a, $b] = array_map('trim', explode(',', (string)$opt['compare'], 2)) + [1 => ''];
    $r = $t->compare($a, $b);
    if (isset($opt['json'])) { $out($r); exit(0); }
    printf("%s ? %s → %s (%s)\n  %s: %s %s\n  %s: %s %s\n", $a, $b, $r['order'], $r['by'], $a, $fmt($r['a']), $r['a']['id'] ?? '', $b, $fmt($r['b']), $r['b']['id'] ?? '');
    if ($r['chain'] !== []) echo '  цепочка причин: ', implode(' → ', $r['chain']), "\n";
    exit(0);
}
if (isset($opt['timeline'])) {
    foreach ($t->timeline($opt['system'] ?? null, (int)($opt['limit'] ?? 30)) as $e) printf("%12d  %-40s %s\n", $e['span']['from'], $fmt($e), $e['note'] !== '' ? mb_substr($e['note'], 0, 70) : $e['id']);
    exit(0);
}
$c = $t->check();
if (isset($opt['json'])) { $out($c); exit($c['violations'] === [] ? 0 : 1); }
printf("Системы: %s\nСобытий: %d, со временем: %d, запись «когда» не читается: %d, «следствие раньше причины»: %d\n",
    implode(', ', $c['systems']), $c['events'], $c['stamped'], count($c['unparsed']), count($c['violations']));
foreach ($c['failed'] as $id => $why) echo "  не подключилась {$id}: {$why}\n";
$byForm = [];
foreach ($c['unparsed'] as $u) $byForm[$u['when']][] = $u['id'];
arsort($byForm);
foreach (array_slice($byForm, 0, 15, true) as $w => $ids) printf("  не читается «%s» — %d (%s)\n", $w, count($ids), implode(', ', array_slice($ids, 0, 2)));
foreach ($c['violations'] as $v) printf("  ✗ %s (%s) → %s (%s)\n", $v['cause'], $v['cause_when'], $v['effect'], $v['effect_when']);
exit($c['violations'] === [] ? 0 : 1);
