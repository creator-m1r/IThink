<?php
declare(strict_types=1);

/**
 * Мера понимания просьб (RitaComprehend, D-250r): эталон Rita/tests/fixtures/comprehend-bench.json — реплики как их пишет
 * человек (оболочка просьбы, приветствие и задача вместе, опечатки, другой язык, та же конструкция с другими числами).
 * Каждая реплика — в своём сеансе через полный цикл RitaThink::think; ответ сверяется с want / not, намерения — с intents.
 *
 * Отложенный набор (42-DIRECTION, 3.5) — --set=holdout, файл comprehend-holdout.json: сообщения, которых не видел
 * исполнитель правил. Меряется доля и разбивка по группам и источникам; не подгоняется. Кроме want / not у каждой реплики
 * общая проверка — ответ не «не поняла». --record дописывает замер в comprehend-holdout-measures.jsonl, вывод
 * сравнивается с прошлым замером.
 *
 * before — реплики раньше в том же разговоре (думаются, не меряются). Без --db память замера каждый раз чистая.
 *
 *   php Rita/tools/comprehend-eval.php [--set=bench|holdout] [--db=путь.sqlite] [--json] [--only=группа] [--record]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';

$db = null; $json = in_array('--json', $argv, true); $record = in_array('--record', $argv, true); $only = null; $set = 'bench';
foreach ($argv as $a) {
    if (str_starts_with($a, '--db=')) $db = substr($a, 5);
    if (str_starts_with($a, '--only=')) $only = substr($a, 7);
    if (str_starts_with($a, '--set=')) $set = substr($a, 6);
}
if (!in_array($set, ['bench', 'holdout'], true)) { fwrite(STDERR, "набор: bench или holdout\n"); exit(2); }
$holdout = $set === 'holdout';
$fix = dirname(__DIR__) . '/tests/fixtures';
// Каждый замер — с чистой памятью: прошлые прогоны не копят реплики в тех же сеансах (П4, повторяемость).
if ($db === null) { $db = sys_get_temp_dir() . "/rita-comprehend-eval-$set.sqlite"; foreach (['', '-wal', '-shm'] as $x) @unlink($db . $x); }
$m = RitaMemory::open($db);
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: sys_get_temp_dir() . '/rita-comprehend-eval-memory');
$rita = new RitaThink($m, null);
$items = json_decode((string)file_get_contents($fix . ($holdout ? '/comprehend-holdout.json' : '/comprehend-bench.json')), true)['items'];
// Общий признак непонимания — фраза конструкции not_understood, как её ставит речь.
$lost = mb_strtolower((string)($m->rows("SELECT note_ru FROM rita_construction WHERE lang = 'ru' AND id = 'not_understood' AND n = 1")[0]['note_ru'] ?? 'не поняла'));
$rows = []; $pass = 0; $n = 0; $ms = 0;
foreach ($items as $k => $it) {
    if ($only !== null && $it['group'] !== $only) continue;
    $n++;
    $t0 = hrtime(true);
    // before — реплики раньше в том же разговоре («Почему …?» → «Если знаю, расскажу»): думаются, но не меряются.
    foreach ((array)($it['before'] ?? []) as $b) { try { $rita->think(($holdout ? 'chold-' : 'ceval-') . $k, (string)$b, ['now' => '12:00']); } catch (Throwable) {} }
    try { $r = $rita->think(($holdout ? 'chold-' : 'ceval-') . $k, (string)$it['text'], ['now' => '12:00']); $reply = (string)$r['reply']; }
    catch (Throwable $e) { $r = []; $reply = '!! ' . $e->getMessage(); }
    $ms += intdiv(hrtime(true) - $t0, 1_000_000);
    $low = mb_strtolower($reply);
    $miss = array_values(array_filter((array)($it['want'] ?? []), fn($w) => !str_contains($low, mb_strtolower((string)$w))));
    // any — хотя бы одна из подстрок (ответ можно сказать по-разному).
    if (($it['any'] ?? []) !== [] && array_filter((array)$it['any'], fn($w) => str_contains($low, mb_strtolower((string)$w))) === []) $miss[] = implode(' | ', (array)$it['any']);
    $bad = array_values(array_filter((array)($it['not'] ?? []), fn($w) => str_contains($low, mb_strtolower((string)$w))));
    if (($holdout || !empty($it['live'])) && (str_contains($low, $lost) || str_starts_with($reply, '!!'))) $bad[] = 'не поняла';
    $intents = $r['intents'] ?? null;
    $intentOk = !isset($it['intents']) || $intents === $it['intents'];
    $ok = $miss === [] && $bad === [] && $intentOk;
    if ($ok) $pass++;
    $rows[] = ['group' => $it['group'], 'source' => $it['source'] ?? null, 'open' => !empty($it['open']), 'text' => $it['text'], 'ok' => $ok, 'reply' => $reply, 'miss' => $miss,
        'bad' => $bad, 'intents' => $intents, 'solver' => $r['solution']['solver'] ?? null];
}
$res = ['set' => $set, 'pass' => $pass, 'total' => $n, 'ms_avg' => $n ? intdiv($ms, $n) : 0];
if ($holdout) {
    foreach (['group', 'source'] as $by) foreach ($rows as $r) {
        $key = (string)($r[$by] ?? '—');
        $res['by_' . $by][$key] ??= ['pass' => 0, 'total' => 0];
        $res['by_' . $by][$key]['total']++;
        if ($r['ok']) $res['by_' . $by][$key]['pass']++;
    }
    $log = $fix . '/comprehend-holdout-measures.jsonl';
    $lines = is_file($log) ? array_values(array_filter(explode("\n", (string)file_get_contents($log)))) : [];
    $prev = $lines ? json_decode((string)end($lines), true) : null;
    if ($record && $only === null) {
        $rev = trim((string)shell_exec('git -C ' . escapeshellarg(dirname(__DIR__)) . ' rev-parse --short HEAD 2>/dev/null'));
        file_put_contents($log, json_encode(['at' => date('c'), 'rev' => $rev] + $res, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND);
    }
}
if ($json) { echo json_encode($res + ['rows' => $rows], JSON_UNESCAPED_UNICODE), "\n"; exit; }
$pct = fn(int $p, int $t) => $t ? round(100 * $p / $t) : 0;
printf("%s: %d из %d (%d %%), в среднем %d мс на реплику\n", $holdout ? 'Отложенный набор' : 'Понимание просьб', $pass, $n, $pct($pass, $n), $res['ms_avg']);
if ($holdout) {
    if (isset($prev)) printf("  прошлый замер %s (%s): %d из %d (%d %%)\n", substr((string)$prev['at'], 0, 10), $prev['rev'] ?? '—', $prev['pass'], $prev['total'], $pct($prev['pass'], $prev['total']));
    foreach (['group' => 'по группам', 'source' => 'по источникам'] as $by => $title) {
        echo "  $title:";
        foreach ($res['by_' . $by] as $k => $v) printf(" %s %d/%d;", $k, $v['pass'], $v['total']);
        echo "\n";
    }
    // Отложенный набор не разбирается по репликам: правило ради его примера переносит пример в эталон (42-DIRECTION, 3.5).
    if (!in_array('--show', $argv, true)) exit;
}
foreach ($rows as $r) if (!$r['ok']) printf("  [%s] %s\n    ответ: %s\n    нет: %s%s%s\n", $r['group'], $r['text'], mb_substr($r['reply'], 0, 300), implode(', ', $r['miss']) ?: '—',
    $r['bad'] ? '; лишнее: ' . implode(', ', $r['bad']) : '', $r['intents'] !== null ? '; намерения: ' . implode('+', $r['intents']) : '');
