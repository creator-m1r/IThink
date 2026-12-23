<?php
declare(strict_types=1);
/**
 * Мерило базы смысла на лекциях Академии (D-295r): полный текст → коды → сжатая суть; сверка с описанием темы,
 * написанным человеком (data/academy/catalog.json, summary и title) — только для оценки, в память не идёт.
 *   охват — доля понятий описания (слово → понятие картины мира или имя), которые есть среди главных сущностей суть
 *   (15 самых значимых) или в ключевых фактах пересказа;
 *   герой в названии — главный герой (имя) назван в заголовке темы, если там есть имя.
 *   php Rita/tools/gist-eval.php [--disc=math] [--limit=40] [--show]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z_]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__, 2);
$cat = json_decode((string)file_get_contents("{$root}/data/academy/catalog.json"), true);
$m = RitaMemory::open(sys_get_temp_dir() . '/rita-gist-eval-' . getmypid() . '.sqlite');
$m->deploy(null, sys_get_temp_dir() . '/rita-gist-eval-memory');
$w = new RitaWorld($m, new RitaTrace()); $wd = new RitaWord($m);
$sp = new RitaSpeak($wd, $w, new RitaBranch($m, new RitaTrace()), $m, new RitaTrace());
$g = new RitaGist($m, $w, new RitaTextEntities($m, $w, $wd), new RitaProcessAbstract($m, $w), fn($c, $k, $n = 'sg', $mods = []) => $sp->phrase($c, $k, $n, $mods), $wd);
// Слово описания → код: имя (с большой буквы не в начале), понятие по лемме.
$codes = function (string $s) use ($w, $wd): array {
    $out = [];
    foreach (preg_split('/[^\p{L}-]+/u', $s, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $i => $tok) {
        if (mb_strlen($tok) < 3) continue;
        $low = mb_strtolower($tok);
        $lem = array_values(array_unique(array_merge([$low], array_column($wd->analyze($low), 'lemma'))));
        $c = null;
        foreach ($lem as $l) if (($c = $w->findByName((string)$l, [])) !== null) break;
        if ($c !== null && count($w->genera($c)) > 0) { $out[$c] = $tok; continue; }
        if (($i > 0 || $c === null) && preg_match('/^\p{Lu}/u', $tok)) $out['name:' . mb_convert_case($lem[1] ?? $low, MB_CASE_TITLE)] = $tok;
    }
    return $out;
};
$rows = []; $n = 0; $lim = (int)($opt['limit'] ?? 40);
foreach ($cat['disciplines'] as $d) {
    if (isset($opt['disc']) && $d['id'] !== $opt['disc']) continue;
    foreach ($d['topics'] as $t) {
        $f = "{$root}/data/academy/{$d['id']}/{$t['id']}.txt";
        if (!is_file($f) || $n++ >= $lim) continue;
        $t0 = microtime(true);
        $r = $g->read((string)file_get_contents($f), "text:{$t['id']}", (string)$t['title']);
        $sec = microtime(true) - $t0;
        $facts = $g->facts("text:{$t['id']}");
        $have = array_slice(array_keys($r['salience']), 0, 15);
        foreach ($facts as $fa) if ((int)$fa['is_key'] === 1) $have = array_merge($have, [$fa['agent'], ...$fa['patient'], ...array_column($fa['place'], 'ref')]);
        $haveN = array_map(fn($c) => mb_strtolower(preg_replace('/^name:/', '', $c)), $have);
        $want = $codes($t['summary'] . ' ' . $t['title']);
        $hit = [];
        foreach ($want as $c => $tok) {
            $ok = in_array($c, $have, true) || in_array(mb_strtolower(preg_replace('/^name:/', '', $c)), $haveN, true);
            // Имя — по основе (падеж в описании другой: «Египта» — «Египет»).
            if (!$ok && str_starts_with($c, 'name:')) { $st = mb_substr(mb_strtolower(substr($c, 5)), 0, max(4, mb_strlen(substr($c, 5)) - 2)); foreach ($haveN as $h) if (str_starts_with($h, $st) || str_starts_with($st, mb_substr($h, 0, max(4, mb_strlen($h) - 2)))) { $ok = true; break; } }
            if (!$ok && $w->concept($c) !== null) foreach ($have as $h) if ($h !== '' && $w->concept($h) !== null && ($w->isa($h, $c) || $w->isa($c, $h))) { $ok = true; break; }
            $hit[$c] = $ok;
        }
        $titleNames = array_keys(array_filter($codes((string)$t['title']), fn($tok, $c) => str_starts_with($c, 'name:'), ARRAY_FILTER_USE_BOTH));
        // Имя в заголовке может стоять в другом падеже («Галилея»): сравнение по началу основы.
        $stem = fn(string $s) => mb_substr(mb_strtolower($s), 0, max(4, mb_strlen($s) - 2));
        $heroOk = $titleNames === [] ? null : array_filter($titleNames, fn($c) => $stem(substr($c, 5)) === $stem((string)preg_replace('/^name:/', '', $r['hero']))) !== [];
        $rec = $want === [] ? 0 : count(array_filter($hit)) / count($want);
        $rows[] = ['id' => $t['id'], 'recall' => $rec, 'hero' => $heroOk, 'facts' => count($facts), 'sec' => $sec];
        printf("%-26s охват %3d %% (%d/%d)  герой %-14s %s  фактов %d  %.1f с\n", $t['id'], $rec * 100, count(array_filter($hit)), count($want), preg_replace('/^[a-z]+:/', '', $r['hero']), $heroOk === null ? ' ' : ($heroOk ? '✓' : '✗'), count($facts), $sec);
        if (isset($opt['show'])) {
            echo '   нет: ' . implode(', ', array_map(fn($c) => $want[$c], array_keys(array_filter($hit, fn($x) => !$x)))) . "\n";
            echo '   суть: ' . $g->tell("text:{$t['id']}", 5) . "\n";
        }
    }
}
$heroes = array_filter(array_column($rows, 'hero'), fn($x) => $x !== null);
printf("\nИтог: тем %d, охват %.1f %%, герой назван в заголовке %d/%d, время %.1f с\n", count($rows), array_sum(array_column($rows, 'recall')) / max(1, count($rows)) * 100,
    count(array_filter($heroes)), count($heroes), array_sum(array_column($rows, 'sec')));
foreach (['', '-wal', '-shm'] as $sfx) @unlink(sys_get_temp_dir() . '/rita-gist-eval-' . getmypid() . '.sqlite' . $sfx);   // база и её журналы (журнал WAL — до 60 МБ на прогон)
