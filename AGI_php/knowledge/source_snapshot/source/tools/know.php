<?php
declare(strict_types=1);
/**
 * База знаний из прочитанного (Rita/docs/78-KNOWLEDGE-SORT.md, D-393p): текст → факты смысла (RitaGist) → сортировка
 * (RitaKnow) → показ того, что и куда разложено. Для проверки декодера и разбора неразложенного группами.
 *   php Rita/tools/know.php <файл.txt> [ещё файлы] [--db=база.sqlite] [--who=Имя] [--shelf=dom:science.physics] [--json] [--rules]
 *   php Rita/tools/know.php --eval=Rita/exam/know-sort.json [--json]   — мерило сортировки
 * Без --db база временная и удаляется после показа.
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$opt = []; $files = [];
foreach (array_slice($argv, 1) as $a) { if (preg_match('/^--([a-z_]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true; else $files[] = $a; }
$keep = isset($opt['db']);
$db = (string)($opt['db'] ?? sys_get_temp_dir() . '/rita-know-' . getmypid() . '.sqlite');
$m = RitaMemory::open($db);
if (!$keep || !is_file($db) || filesize($db) < 100000) $m->deploy(null, sys_get_temp_dir() . '/rita-know-memory');
$w = new RitaWorld($m, new RitaTrace()); $wd = new RitaWord($m);
$sp = new RitaSpeak($wd, $w, new RitaBranch($m, new RitaTrace()), $m, new RitaTrace());
$g = new RitaGist($m, $w, new RitaTextEntities($m, $w, $wd), new RitaProcessAbstract($m, $w), fn($c, $k, $n = 'sg', $mods = []) => $sp->phrase($c, $k, $n, $mods), $wd);
$time = new RitaTime($m);
$know = new RitaKnow($m, $w, $g, $time); $base = new RitaKnowBase($m, $time);
$read = function (string $text, string $title) use ($g, $know): array {
    $work = 'text:' . substr(md5($text), 0, 12);
    return $know->sort($g->read($text, $work, $title), $title);
};
$done = function () use ($keep, $db): void { if (!$keep) foreach (['', '-wal', '-shm'] as $sfx) @unlink($db . $sfx); };

if (isset($opt['eval'])) {
    // Мерило: для каждого текста — запросы к базе и ожидаемые значения. Запрос — SQL с одной колонкой; ждём, что
    // каждое значение want есть среди строк (has) или что строк столько (count).
    $set = json_decode((string)file_get_contents((string)$opt['eval']), true);
    $rows = []; $ok = 0;
    foreach ($set['texts'] as $t) {
        $s = $read((string)$t['text'], (string)$t['id']);
        (new RitaKnowInfer($m))->run();
        foreach ($t['checks'] as $c) {
            $got = array_map(fn($r) => (string)array_values($r)[0], $m->rows(str_replace('{src}', $s['source'], (string)$c['sql'])));
            $pass = isset($c['count']) ? count($got) === (int)$c['count'] : array_diff((array)$c['has'], $got) === [];
            if (isset($c['not'])) $pass = $pass && array_intersect((array)$c['not'], $got) === [];
            $ok += $pass ? 1 : 0;
            $rows[] = ['text' => $t['id'], 'what' => $c['what'], 'pass' => $pass, 'got' => $got];
        }
    }
    if (isset($opt['json'])) echo json_encode(['всего' => count($rows), 'верно' => $ok, 'rows' => $rows], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
    else { foreach ($rows as $r) echo ($r['pass'] ? '  ✓ ' : '  ✗ ') . $r['text'] . ': ' . $r['what'] . ($r['pass'] ? '' : '  → ' . json_encode($r['got'], JSON_UNESCAPED_UNICODE)) . "\n"; echo "Верно {$ok} из " . count($rows) . "\n"; }
    $done();
    exit($ok === count($rows) ? 0 : 1);
}

$sums = [];
foreach ($files as $f) $sums[] = $read((string)file_get_contents($f), basename($f));
$inf = (new RitaKnowInfer($m))->run();
if (isset($opt['json'])) {
    $out = ['sources' => $sums];
    foreach (['entity', 'name', 'prop', 'context', 'event', 'role', 'statement', 'link', 'sort', 'unsorted'] as $t) $out[$t] = $m->rows("SELECT * FROM rita_know_{$t}");
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
    $done(); exit(0);
}
$T = fn(string $g, string $id) => $base->term($g, $id);
foreach ($sums as $s) {
    $src = $s['source'];
    printf("Источник %s: сущностей %d, событий %d, утверждений %d, свойств %d, связей %d, не разложено %d; область %s; главное лицо — %s\n",
        $src, $s['entities'], $s['events'], $s['statements'], $s['props'], $s['links'], $s['unsorted'], $s['domain'] ?: '—', $s['hero'] !== '' ? $base->label($s['hero']) : '—');
    echo "\nСущности:\n";
    foreach ($m->rows('SELECT * FROM rita_know_entity WHERE source = ? ORDER BY scope DESC, kind, id', [$src]) as $e) {
        $c = $base->card((string)$e['id']);
        $pr = implode('; ', array_map(fn($p) => $T('attr', $p['attr']) . ' — ' . $p['label'], $c['props']));
        echo '  ' . $e['label'] . ' — ' . $T('entity', (string)$e['kind']) . " [{$e['scope']}, {$e['rule']}]" . ($pr !== '' ? ': ' . $pr : '') . "\n";
    }
    echo "\nШкала времени:\n";
    foreach ($base->timeline($src) as $v) {
        $dom = (string)($m->value("SELECT value FROM rita_know_sort WHERE item = ? AND axis = 'domain'", [$v['id']]) ?: '—');
        $fc = (string)($m->value("SELECT value FROM rita_know_sort WHERE item = ? AND axis = 'facet'", [$v['id']]) ?: '');
        echo '  ' . str_pad((string)$v['ord'], 2, ' ', STR_PAD_LEFT) . '. ' . ($v['when'] !== '' ? '[' . $v['when'] . ($v['time_by'] === 'life' ? ', по годам жизни' : '') . '] ' : '') . $v['text']
            . '  — ' . $T('event', (string)$v['class']) . ($v['mode'] !== 'fact' ? ', ' . $v['mode'] : '') . '; ' . $T('facet', $fc) . '; ' . $dom . "\n";
    }
    echo "\nУтверждения:\n";
    foreach ($m->rows('SELECT * FROM rita_know_statement WHERE source = ? ORDER BY n', [$src]) as $st) {
        $dom = (string)($m->value("SELECT value FROM rita_know_sort WHERE item = ? AND axis = 'domain'", [$st['id']]) ?: '—');
        echo '  ' . $T('stmt', (string)$st['kind']) . ': ' . $st['text'] . ($st['holder'] !== '' ? ' (понял: ' . $base->label((string)$st['holder']) . ')' : '') . '; ' . $dom . " [{$st['rule']}]\n";
    }
    echo "\nСвязи:\n";
    $name = function (string $id) use ($m, $base): string {
        if (str_starts_with($id, 'kv:')) return '«' . (string)$m->value('SELECT text FROM rita_know_event WHERE id = ?', [$id]) . '»';
        if (str_starts_with($id, 'ks:')) return '«' . (string)$m->value('SELECT text FROM rita_know_statement WHERE id = ?', [$id]) . '»';
        return $base->label($id);
    };
    foreach ($m->rows("SELECT * FROM rita_know_link WHERE source = ? AND rel <> 'next' ORDER BY a, rel", [$src]) as $l) echo '  ' . $name((string)$l['a']) . ' — ' . $T('rel', (string)$l['rel']) . ' — ' . $name((string)$l['b']) . " [{$l['rule']}]\n";
    $un = $m->rows('SELECT * FROM rita_know_unsorted WHERE source = ? ORDER BY n', [$src]);
    if ($un !== []) { echo "\nНе разложено:\n"; foreach ($un as $u) echo "  {$u['why']}: {$u['text']}\n"; }
    echo "\n";
}
if (isset($opt['who']) && ($id = $base->find((string)$opt['who'])) !== null) {
    $c = $base->card($id);
    echo 'Карточка: ' . $c['entity']['label'] . ' — ' . $T('entity', (string)$c['entity']['kind']) . "\n";
    foreach ($c['props'] as $p) echo '  ' . $T('attr', $p['attr']) . ': ' . $p['label'] . "\n";
    foreach ($c['found'] as $f) {
        echo '  ' . $T('rel', $f['rel']) . ': ' . $f['label'] . "\n";
        foreach ($f['states'] as $st) echo '    ' . $T('rel', 'states') . ': ' . $st['text'] . "\n";
        foreach ($f['path'] as $i => $v) echo '    ' . ($i + 1) . ') ' . $v['text'] . implode('', array_map(fn($x) => ' → ' . $x['text'], $v['content'])) . "\n";
    }
}
if (!isset($opt['json'])) { echo "Сверка и вывод: противоречий {$inf['conflicts']}, согласий {$inf['agrees']}, выведено свойств {$inf['inferred']}\n"; foreach ($m->rows('SELECT * FROM rita_know_conflict ORDER BY id') as $c) echo '  ✗ ' . $base->label((string)$c['subject']) . ' — ' . $T('attr', (string)$c['attr']) . ": {$c['a_value']} ({$c['a_source']}) и {$c['b_value']} ({$c['b_source']})\n"; }
if (isset($opt['shelf'])) { echo "Полка {$opt['shelf']}:\n"; foreach ($base->shelf((string)$opt['shelf']) as $x) echo "  [{$x['what']}, " . $T('facet', $x['facet']) . "] {$x['text']}\n"; }
if (isset($opt['rules'])) foreach ($m->rows('SELECT rule, COUNT(*) AS c FROM (SELECT rule FROM rita_know_event UNION ALL SELECT rule FROM rita_know_statement UNION ALL SELECT rule FROM rita_know_prop UNION ALL SELECT rule FROM rita_know_link UNION ALL SELECT rule FROM rita_know_sort) x GROUP BY rule ORDER BY c DESC') as $r) echo "  {$r['rule']}: {$r['c']}\n";
$done();
