<?php
declare(strict_types=1);

/**
 * Аудит решений (гипотеза H-РЕШ-1, Rita/docs/64-HYPOTHESES-JOURNEY.md): решение опирается на худший статус своих
 * оснований. Вопросы — пробы картины мира (Rita/kb/world/**\/probes-*.json); на каждый — ответ Риты, ход, утверждения
 * со статусами. Нарушение — ход «ответ» при худшем основании hypothesis или unknown без слова-маркера предположения или
 * незнания (маркеры — данные rita_order decision.hedge): Рита говорит уверенно о том, чего не знает.
 *
 *   php Rita/tools/decision-audit.php [--limit=400] [--show=10] [--json]
 *   php Rita/tools/decision-audit.php --replay [--limit=400]   — повторяемость (H-САМ-1): два независимых развёртывания
 *       одной ревизии памяти, те же вопросы — ответ, ход и статусы должны совпасть; расхождение — ошибка кода
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';

$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $mm)) $opt[$mm[1]] = $mm[2] ?? true;
$root = dirname(__DIR__, 2);
$qs = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/Rita/kb/world", FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) if (preg_match('/^probes-.*\.json$/', $f->getFilename()))
    foreach ((array)json_decode((string)file_get_contents($f->getPathname()), true) as $p) if (is_string($p['q'] ?? null)) $qs[] = $p['q'];
sort($qs);
$limit = (int)($opt['limit'] ?? 400);
// Равномерная выборка по всему корпусу (одинаковая при каждом запуске — детерминизм).
$step = max(1, intdiv(count($qs), $limit));
$qs = array_values(array_filter($qs, fn($i) => $i % $step === 0, ARRAY_FILTER_USE_KEY));
$qs = array_slice($qs, 0, $limit);

if (isset($opt['replay'])) {
    // Каждый вопрос — в свежем сеансе: рабочая память разговора не должна влиять на сравнение.
    // --order=reverse: второе развёртывание задаёт вопросы в обратном порядке — ответ не должен зависеть от того, что
    // спрашивали до него (скрытое состояние: кэши, выученное по ходу, L-56).
    $run = function (string $tag, bool $reverse = false) use ($qs): array {
        $db = sys_get_temp_dir() . "/rita-replay-{$tag}.sqlite";
        foreach ([$db, "$db-wal", "$db-shm"] as $x) @unlink($x);
        $m = RitaMemory::open($db); $m->deploy(null, sys_get_temp_dir() . "/rita-replay-mem-{$tag}");
        $t = new RitaThink($m);
        $order = array_keys($qs); if ($reverse) $order = array_reverse($order);
        $out = array_fill(0, count($qs), null);
        foreach ($order as $i) { $q = $qs[$i];
            try { $r = $t->think("replay{$i}", $q); $out[$i] = [$r['reply'], $r['move'] ?? '', array_map(fn($c) => ($c['kind'] ?? '') . ':' . ($c['status'] ?? ''), $r['claims'] ?? [])]; }
            catch (Throwable $e) { $out[$i] = ['ошибка: ' . get_class($e), '', []]; }
        }
        $rev = $m->revision();
        foreach ([$db, "$db-wal", "$db-shm"] as $x) @unlink($x);
        return [$rev, $out];
    };
    [$revA, $a] = $run('a'); [$revB, $b] = $run('b', ($opt['order'] ?? '') === 'reverse');
    $diff = [];
    foreach ($qs as $i => $q) if ($a[$i] !== $b[$i]) $diff[] = ['q' => $q, 'a' => mb_substr($a[$i][0], 0, 120), 'b' => mb_substr($b[$i][0], 0, 120), 'part' => $a[$i][0] !== $b[$i][0] ? 'ответ' : ($a[$i][1] !== $b[$i][1] ? 'ход' : 'статусы')];
    $res = ['вопросов' => count($qs), 'ревизии' => [$revA, $revB], 'расхождений' => count($diff), 'примеры' => array_slice($diff, 0, (int)($opt['show'] ?? 10))];
    if (isset($opt['json'])) { echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit; }
    printf("Повторяемость: %d вопросов, ревизии %s / %s, расхождений %d\n", count($qs), $revA, $revB, count($diff));
    foreach ($res['примеры'] as $d) echo "  [{$d['part']}] «{$d['q']}»\n     1: {$d['a']}\n     2: {$d['b']}\n";
    exit(count($diff) ? 1 : 0);
}

$db = sys_get_temp_dir() . '/rita-decision-audit.sqlite';
foreach ([$db, "$db-wal", "$db-shm"] as $x) @unlink($x);
$m = RitaMemory::open($db); $m->deploy(null, sys_get_temp_dir() . '/rita-decision-audit-mem');
$hedge = array_column($m->rows("SELECT key_name FROM rita_order WHERE tbl = 'decision.hedge' AND version = 1"), 'key_name');
$t = new RitaThink($m);
$rank = RitaWorld::STATUS;
$by = []; $bad = []; $n = 0;
foreach ($qs as $q) {
    try { $r = $t->think('audit', $q); } catch (Throwable $e) { $by['ошибка кода']['—'] = ($by['ошибка кода']['—'] ?? 0) + 1; continue; }
    $n++;
    $worst = 'known';
    foreach ($r['claims'] ?? [] as $c) $worst = RitaWorld::worst($worst, RitaWorld::norm((string)($c['status'] ?? 'unknown')));
    if (($r['claims'] ?? []) === []) $worst = 'нет утверждений';
    $move = (string)($r['move'] ?? '?');
    $by[$move][$worst] = ($by[$move][$worst] ?? 0) + 1;
    $low = mb_strtolower((string)$r['reply']);
    $hedged = array_filter($hedge, fn($h) => str_contains($low, $h)) !== [];
    if ($move === 'answer' && ($rank[$worst] ?? 0) >= 4 && !$hedged) $bad[] = ['q' => $q, 'worst' => $worst, 'reply' => mb_substr((string)$r['reply'], 0, 160)];
}
$out = ['вопросов' => $n, 'ход × худшее основание' => $by, 'уверенно о слабом' => count($bad), 'доля' => $n ? round(count($bad) / $n, 3) : 0, 'примеры' => array_slice($bad, 0, (int)($opt['show'] ?? 10))];
foreach ([$db, "$db-wal", "$db-shm"] as $x) @unlink($x);
if (isset($opt['json'])) { echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit; }
echo "Аудит решений: {$n} вопросов\n\nХод × худший статус оснований:\n";
foreach ($by as $mv => $ws) { arsort($ws); echo "  {$mv}: " . implode(', ', array_map(fn($w, $k) => "{$w} {$k}", array_keys($ws), $ws)) . "\n"; }
printf("\nОтвет уверенно при основании hypothesis/unknown (без маркера): %d (%.1f %%)\n", count($bad), 100 * $out['доля']);
foreach ($out['примеры'] as $b) echo "  [{$b['worst']}] «{$b['q']}» → {$b['reply']}\n";
