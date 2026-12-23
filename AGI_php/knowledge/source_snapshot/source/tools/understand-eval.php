<?php
declare(strict_types=1);

/**
 * Мера понимания текста (D-224a): эталон Rita/tests/fixtures/understand-eval.json читается так же, как летопись и книги
 * (RitaRead::readSentence, без записи), цепочка предложений — с подлежащим предыдущего. Полнота — доля найденных связей
 * эталона между понятиями картины мира (понятия нет — отдельный счёт: это ширина картины мира, а не понимание); лишние —
 * связи из none и связи, которых в эталоне нет (кроме рассказа и рода из определения).
 *
 * Отложенный набор (--set=holdout) под правила не подгонялся: им меряется, не переучено ли понимание на эталоне.
 *
 *   php Rita/tools/understand-eval.php [--set=eval|holdout] [--db=Rita/var/brain.sqlite] [--json] [--verbose]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';

$db = null; $set = 'eval'; $json = in_array('--json', $argv, true); $verbose = in_array('--verbose', $argv, true);
foreach ($argv as $a) { if (str_starts_with($a, '--db=')) $db = substr($a, 5); if (str_starts_with($a, '--set=')) $set = preg_replace('/\W/', '', substr($a, 6)); }
$root = dirname(__DIR__);
$m = RitaMemory::open($db ?? sys_get_temp_dir() . '/rita-understand-eval.sqlite');
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: sys_get_temp_dir() . '/rita-understand-eval-memory');
$t = new RitaTrace(); $w = new RitaWorld($m, $t); $word = new RitaWord($m);
$parser = new RitaSentence($word, $m, $t, fn(string $l): bool => $word->senses($l) !== [] || $w->findByName($l, []) !== null || $w->hasHead($l));
$reader = new RitaRead($m, $word, false); $learner = new RitaLearn($m, $w, $word);
$id = fn(string $name) => $w->findByName(...(function () use ($name, $parser) {
    $sit = $parser->understand((new RitaPerceive())->units($name));
    $n = $sit['nps'][0] ?? null;
    return $n === null ? [$name, []] : [(string)$n['head'], array_values(array_filter(array_map(fn($x) => $x['lemma'] ?? null, $n['mods'])))];
})()) ?? "?{$name}";

$items = json_decode((string)file_get_contents($root . "/tests/fixtures/understand-{$set}.json"), true)['items'];
$found = 0; $total = 0; $extra = 0; $bad = 0; $absent = 0; $rows = [];
foreach ($items as $it) {
    $prev = null; $claims = [];
    foreach (preg_split('/(?<=[.!?])\s+/u', trim($it['text'])) as $s) {
        $r = $reader->readSentence($parser, $w, $learner, $s, $prev, 'eval');
        $prev = $r['subject'];
        foreach ($r['claims'] as $c) if ($c[0] !== 'told') $claims[] = [$c[0], (string)$c[1], (string)$c[2]];
    }
    $exp = array_map(fn($e) => [$e[0], $id($e[1]), $id($e[2])], $it['expect']);
    $none = array_map(fn($e) => [$e[0], $id($e[1]), $id($e[2])], $it['none'] ?? []);
    $key = fn($c) => implode('|', $c);
    $got = array_flip(array_map($key, $claims));
    // Понятия нет в картине мира — понять связь нельзя; такие строки считаются отдельно.
    $noConcept = array_values(array_filter($exp, fn($e) => str_starts_with($e[1], '?') || str_starts_with($e[2], '?')));
    $absent += count($noConcept);
    $exp = array_values(array_filter($exp, fn($e) => !str_starts_with($e[1], '?') && !str_starts_with($e[2], '?')));
    $miss = array_values(array_filter($exp, fn($e) => !isset($got[$key($e)])));
    $found += count($exp) - count($miss); $total += count($exp);
    $expK = array_flip(array_map($key, $exp));
    // Лишнее: запрещённое эталоном или не из эталона; род из определения («Кошка — домашнее животное») — не лишнее.
    $wrong = array_values(array_filter($claims, fn($c) => in_array($key($c), array_map($key, $none), true)));
    $unexp = array_values(array_filter($claims, fn($c) => !isset($expK[$key($c)]) && $c[0] !== 'is_a'));
    $bad += count($wrong); $extra += count($unexp);
    $rows[] = ['text' => $it['text'], 'miss' => $miss, 'wrong' => $wrong, 'extra' => $unexp, 'got' => $claims, 'absent' => $noConcept];
}
$res = ['recall' => $total ? round(100 * $found / $total) : null, 'found' => $found, 'total' => $total, 'wrong' => $bad, 'extra' => $extra, 'absent' => $absent, 'items' => count($items)];
if ($json) { echo json_encode($res + ['rows' => $rows], JSON_UNESCAPED_UNICODE), "\n"; exit; }
printf("Понимание: найдено %d из %d связей между понятиями картины мира (%d%%), запрещённых %d, неожиданных %d; ещё %d — понятия нет в картине мира — %d примеров\n", $found, $total, $res['recall'], $bad, $extra, $absent, count($items));
foreach ($rows as $r) {
    if (!$verbose && $r['miss'] === [] && $r['wrong'] === [] && $r['extra'] === []) continue;
    $f = fn($xs) => implode(', ', array_map(fn($c) => implode(' ', $c), $xs));
    printf("  %s\n    нет: %s%s%s\n", $r['text'], $f($r['miss']) ?: '—', $r['wrong'] ? "\n    запрещённое: " . $f($r['wrong']) : '', $r['extra'] ? "\n    лишнее: " . $f($r['extra']) : '');
}
