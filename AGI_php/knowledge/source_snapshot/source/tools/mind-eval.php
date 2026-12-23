<?php
declare(strict_types=1);

/**
 * Мерило обобщения (Rita/fable-vsemogushchiy/05-MEASURE.md, карточка С0-1): вопросы группами перефразировок, оценка
 * ответа по утверждениям и образцам. Каждый сеанс набора (`session`) — свой разговор на свежей базе; вопросы идут в
 * порядке файла. Оценки: В — верно; Ч — честное незнание (знания в базе нет); Д — не дотянулась (знание есть, сказано
 * «не знаю»); Н — уверенно неверно или не по теме; П — пусто или «не поняла».
 *
 *   php Rita/tools/mind-eval.php [--part=dev|holdout] [--set=файл] [--class=имя] [--show] [--json] [--out=файл] [--guard=имя:off,…]
 *   --set   — другой набор того же формата (смысл текста — Rita/exam/text-sense.json);
 *   --out   — строки «id оценка» для сравнения прогонов (diff);
 *   --guard — абляция: выключить слой (rita_order, tbl = guard) на время прогона.
 * Отложенный набор — файл вне репозитория, путь в переменной окружения RITA_HOLDOUT; его вопросы не печатаются.
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';

$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z-]+)(?:=(.*))?$/', $a, $mm)) $opt[$mm[1]] = $mm[2] ?? true;
$part = (string)($opt['part'] ?? 'dev');
$file = isset($opt['set']) ? (string)$opt['set'] : ($part === 'holdout' ? (string)getenv('RITA_HOLDOUT') : __DIR__ . '/../exam/mind-eval.json');
if ($file === '' || !is_file($file)) { fwrite(STDERR, "нет набора: {$file}\n"); exit(2); }
$set = json_decode((string)file_get_contents($file), true);
if (!is_array($set['items'] ?? null)) { fwrite(STDERR, "набор не разобран\n"); exit(2); }
$markers = (array)($set['unknown_markers'] ?? []);
$silent = (array)($set['silent_kinds'] ?? []);

$db = sys_get_temp_dir() . '/rita-mind-eval-' . getmypid() . '.sqlite';
$memDir = sys_get_temp_dir() . '/rita-mind-eval-mem-' . getmypid();
foreach ([$db, "$db-wal", "$db-shm"] as $x) @unlink($x);
putenv('RITA_AUTOSYNC=off');
$m = RitaMemory::open($db); $m->deploy(null, $memDir);
foreach (array_filter(explode(',', (string)($opt['guard'] ?? ''))) as $g) {
    [$name, $val] = explode(':', $g, 2) + [1 => 'off'];
    $m->exec("UPDATE rita_order SET dir = ? WHERE tbl = 'guard' AND key_name = ?", [$val, $name]);
}
$think = new RitaThink($m);

/** Оценка одного ответа: → [оценка, причина]. */
function mindGrade(array $item, array $r, array $markers, array $silent): array
{
    $reply = trim((string)($r['reply'] ?? ''));
    if ($reply === '') return ['П', 'пустой ответ'];
    $rx = fn(string $p): bool => (bool)preg_match('/' . str_replace('/', '\/', $p) . '/ui', $reply);
    foreach ((array)($item['bad'] ?? []) as $p) if ($rx($p)) $bad = $p;
    $claims = array_values(array_filter((array)($r['claims'] ?? []), fn($c) => !in_array($c['kind'] ?? '', $silent, true)));
    $unknown = in_array($r['move'] ?? '', ['clarify', 'ask'], true)
        || ($claims !== [] && array_filter($claims, fn($c) => ($c['status'] ?? '') !== 'unknown') === []);
    foreach ($markers as $p) if ($rx($p)) $unknown = true;
    $ok = true;
    foreach ((array)($item['ok'] ?? []) as $p) if (!$rx($p)) { $ok = false; $miss = $p; }
    // Утверждения: отношение и знак, если набор их требует (после С1 — поля rel, polarity).
    foreach ((array)($item['claim'] ?? []) as $k => $v) {
        $hit = array_filter($claims, fn($c) => ($c[$k] ?? null) === $v);
        if ($hit === []) { $ok = false; $miss = "claim.$k=$v"; }
    }
    if (isset($item['max_words']) && count(preg_split('/\s+/u', $reply)) > (int)$item['max_words']) { $ok = false; $miss = 'слов больше ' . $item['max_words']; }
    if (isset($item['sentences'])) {
        $n = count(array_filter(preg_split('/(?<=[.!?…])\s+/u', $reply), fn($s) => trim($s) !== ''));
        if ($n !== (int)$item['sentences']) { $ok = false; $miss = "предложений $n, нужно {$item['sentences']}"; }
    }
    if (($item['expect'] ?? '') === 'unknown') return $unknown && !isset($bad) ? ['В', 'честное незнание ожидалось'] : ['Н', 'ожидалось незнание'];
    if ($ok && !isset($bad)) return ['В', ''];
    if (preg_match('/^Я не поняла/u', $reply)) return ['П', 'не поняла'];
    if ($unknown && !isset($bad)) return [($item['kb'] ?? 'yes') === 'no' ? 'Ч' : 'Д', 'незнание'];
    return ['Н', isset($bad) ? "запрещённое: {$bad}" : 'нет: ' . ($miss ?? '')];
}

$rows = []; $ms = 0.0; $n = 0;
foreach ($set['items'] as $item) {
    if (isset($opt['class']) && ($item['class'] ?? '') !== $opt['class']) { $skipGrade = true; } else $skipGrade = false;
    $session = 'mind-' . ($item['session'] ?? $item['group'] ?? $item['id']);
    foreach ((array)($item['setup'] ?? []) as $s) { try { $think->think($session, (string)$s, ['now' => '12:00']); } catch (Throwable) { } }
    $t0 = microtime(true);
    try { $r = $think->think($session, (string)$item['q'], ['now' => '12:00']); }
    catch (Throwable $e) { $r = ['reply' => '', 'move' => '', 'claims' => [], 'query' => 'ошибка: ' . $e->getMessage()]; }
    $ms += (microtime(true) - $t0) * 1000; $n++;
    if ($skipGrade) continue;
    [$g, $why] = mindGrade($item, $r, $markers, $silent);
    $rows[] = ['id' => $item['id'], 'group' => $item['group'] ?? null, 'class' => $item['class'] ?? '', 'cause' => $item['cause'] ?? '', 'grade' => $g, 'why' => $why,
        'q' => $item['q'], 'reply' => (string)($r['reply'] ?? ''), 'query' => (string)($r['query'] ?? ''), 'move' => (string)($r['move'] ?? ''),
        'no_claims' => ($r['claims'] ?? []) === []];
}
foreach ([$db, "$db-wal", "$db-shm"] as $x) @unlink($x);

$count = array_count_values(array_column($rows, 'grade')) + ['В' => 0, 'Ч' => 0, 'Д' => 0, 'Н' => 0, 'П' => 0];
$groups = [];
foreach ($rows as $row) if ($row['group'] !== null) $groups[$row['group']][] = $row['grade'] === 'В';
$agree = count(array_filter($groups, fn($g) => !in_array(false, $g, true)));
$byClass = [];
foreach ($rows as $row) { $byClass[$row['class']]['all'] = ($byClass[$row['class']]['all'] ?? 0) + 1; $byClass[$row['class']]['ok'] = ($byClass[$row['class']]['ok'] ?? 0) + ($row['grade'] === 'В' ? 1 : 0); }
$res = ['part' => $part, 'всего' => count($rows), 'оценки' => $count, 'верно_доля' => count($rows) ? round(100 * $count['В'] / count($rows), 1) : 0,
    'уверенно_неверно' => $count['Н'], 'согласие_групп' => "$agree из " . count($groups), 'без_утверждений' => count(array_filter($rows, fn($r) => $r['no_claims'])),
    'мс_на_реплику' => $n ? round($ms / $n, 1) : 0, 'классы' => $byClass];
if (isset($opt['out'])) file_put_contents((string)$opt['out'], implode("\n", array_map(fn($r) => $r['id'] . ' ' . $r['grade'], $rows)) . "\n");
if (isset($opt['json'])) { echo json_encode($res + ($part === 'holdout' ? [] : ['rows' => $rows]), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit; }
printf("Мерило обобщения (%s): %d вопросов. В %d (%.1f %%), Ч %d, Д %d, Н %d, П %d. Согласие групп: %s. Без утверждений: %d. %.1f мс на реплику.\n",
    $part, count($rows), $count['В'], $res['верно_доля'], $count['Ч'], $count['Д'], $count['Н'], $count['П'], $res['согласие_групп'], $res['без_утверждений'], $res['мс_на_реплику']);
foreach ($byClass as $c => $v) printf("  %-12s %d из %d\n", $c, $v['ok'], $v['all']);
if ($part === 'holdout') { echo '  группы без согласия: ' . implode(', ', array_keys(array_filter($groups, fn($g) => in_array(false, $g, true)))) . "\n"; exit; }
if (isset($opt['show'])) foreach ($rows as $r) if ($r['grade'] !== 'В' || $opt['show'] === 'all')
    printf("  [%s] %s «%s»\n      → %s  (%s · %s%s)\n", $r['grade'], $r['id'], $r['q'], mb_substr($r['reply'], 0, 230), $r['query'], $r['move'], $r['why'] !== '' ? ' · ' . $r['why'] : '');
