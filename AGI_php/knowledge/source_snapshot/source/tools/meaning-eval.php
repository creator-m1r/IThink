<?php
declare(strict_types=1);

// Preserve the existing understanding benchmark and expose next-event evaluation explicitly.
if (in_array('--prediction', $argv, true)) {
    require __DIR__ . '/meaning-prediction-eval.php';
    exit;
}

/**
 * Оценка восприятия смысла (Rita/docs/27-UNDERSTANDING.md, раздел «Смысл»): эталон Rita/tests/fixtures/meaning-bench.json.
 * Каждый текст читается по предложениям (RitaRead::readSentence, без записи), сводка — RitaMeaning::digest; ответ сверяется:
 *   kinds    — вид смысла каждого предложения (точность);
 *   topic    — тема текста (точность);
 *   facts    — связи [rel, subj, obj]: точность, полнота, F1 (микро по всем текстам);
 *   concepts — понятия эталона, которых нет в картине мира (это не ошибка Риты, а пробел знаний).
 *
 *   php Rita/tools/meaning-eval.php                — сводка
 *   php Rita/tools/meaning-eval.php --verbose      — по каждому тексту: предложения, факты, расхождения
 *   php Rita/tools/meaning-eval.php --json         — все цифры в JSON
 *   php Rita/tools/meaning-eval.php --set=<файл>   — другой эталон (тот же формат)
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require __DIR__ . '/../brain/language/understanding/RitaMeaning.php';

$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--(\w+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$setFile = is_string($opt['set'] ?? null) ? $opt['set'] : $root . '/tests/fixtures/meaning-bench.json';
$bench = json_decode((string)file_get_contents($setFile), true, 512, JSON_THROW_ON_ERROR);

// Чистая база: деплой знаний без выученного и без записи — каждое чтение независимо.
$tmp = sys_get_temp_dir() . '/rita-meaning-eval-' . getmypid();
@mkdir($tmp, 0777, true);
$m = RitaMemory::open($tmp . '/brain.sqlite');
$m->deploy(null, $tmp . '/memory');
$t = new RitaTrace();
$w = new RitaWorld($m, $t);
$word = new RitaWord($m);
$parser = new RitaSentence($word, $m, $t, fn($l) => $word->senses($l) !== [] || $w->findByName($l, []) !== null || $w->hasHead($l));
$reader = new RitaRead($m, $word, false);
$learner = new RitaLearn($m, $w, $word);

$kindTotal = 0; $kindOk = 0; $topicTotal = 0; $topicOk = 0;
$factTP = 0; $factPred = 0; $factGold = 0;
$missingConcepts = [];
$rows = [];

foreach ($bench['passages'] as $p) {
    // Тема и факты читаются по тексту целиком: местоимения — о подлежащем предыдущего предложения.
    $prev = null; $results = [];
    foreach ($p['sentences'] as $s) {
        $r = $reader->readSentence($parser, $w, $learner, $s, $prev, 'meaning:' . $p['id']);
        $results[] = $r;
        if (($r['subject'] ?? null) !== null) $prev = $r['subject'];
    }
    $d = RitaMeaning::digest($results, $p['sentences']);

    // Виды смысла.
    $kindMiss = [];
    foreach ($p['kinds'] as $i => $gold) {
        $kindTotal++;
        $got = $d['sentences'][$i]['kind'] ?? 'none';
        if ($got === $gold) $kindOk++; else $kindMiss[] = ['n' => $i, 'gold' => $gold, 'got' => $got];
    }

    // Тема.
    $topicTotal++;
    $topicOk += ($d['topic'] === $p['topic']) ? 1 : 0;

    // Факты — как множества троек; повтор не считается дважды.
    $pred = array_values(array_unique(array_map(fn($f) => $f['rel'] . '|' . $f['subj'] . '|' . $f['obj'], $d['facts'])));
    $gold = array_values(array_unique(array_map(fn($f) => implode('|', $f), $p['facts'])));
    $tp = array_values(array_intersect($pred, $gold));
    $factTP += count($tp); $factPred += count($pred); $factGold += count($gold);
    $factMiss = array_values(array_diff($gold, $pred));
    $factExtra = array_values(array_diff($pred, $gold));

    // Понятия эталона в картине мира.
    $concepts = $p['topic'] !== null ? [$p['topic']] : [];
    foreach ($p['facts'] as $f) array_push($concepts, $f[1], $f[2]);
    foreach (array_unique($concepts) as $c) {
        if ((int)$m->value('SELECT COUNT(*) FROM rita_concept WHERE id = ?', [$c]) === 0) $missingConcepts[$c] = true;
    }

    $rows[] = ['id' => $p['id'], 'group' => $p['group'], 'kindMiss' => $kindMiss, 'topic' => ['gold' => $p['topic'], 'got' => $d['topic']],
        'factMiss' => $factMiss, 'factExtra' => $factExtra, 'sentences' => $d['sentences'], 'facts' => $d['facts']];
}

$prec = $factPred > 0 ? $factTP / $factPred : 0.0;
$rec = $factGold > 0 ? $factTP / $factGold : 0.0;
$f1 = ($prec + $rec) > 0 ? 2 * $prec * $rec / ($prec + $rec) : 0.0;
$summary = [
    'passages' => count($rows),
    'kinds' => ['ok' => $kindOk, 'total' => $kindTotal, 'accuracy' => $kindTotal ? round($kindOk / $kindTotal, 3) : 0.0],
    'topic' => ['ok' => $topicOk, 'total' => $topicTotal, 'accuracy' => $topicTotal ? round($topicOk / $topicTotal, 3) : 0.0],
    'facts' => ['tp' => $factTP, 'predicted' => $factPred, 'gold' => $factGold,
        'precision' => round($prec, 3), 'recall' => round($rec, 3), 'f1' => round($f1, 3)],
    'missingConcepts' => array_keys($missingConcepts),
];

if (isset($opt['json'])) {
    echo json_encode(['summary' => $summary, 'rows' => $rows], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
} else {
    printf("Смысл: видов %d из %d (%.1f %%), тема %d из %d (%.1f %%), факты: точность %.2f, полнота %.2f, F1 %.2f (верно %d из эталона %d, лишних %d)\n",
        $kindOk, $kindTotal, 100 * $summary['kinds']['accuracy'], $topicOk, $topicTotal, 100 * $summary['topic']['accuracy'],
        $prec, $rec, $f1, $factTP, $factGold, $factPred - $factTP);
    if ($missingConcepts !== []) echo '  нет в картине мира (пробел знаний): ' . implode(', ', array_keys($missingConcepts)) . "\n";
    foreach ($rows as $r) {
        $bad = $r['kindMiss'] !== [] || $r['factMiss'] !== [] || $r['factExtra'] !== [] || $r['topic']['gold'] !== $r['topic']['got'];
        if (!$bad && !isset($opt['verbose'])) continue;
        echo "  [{$r['group']}] {$r['id']}\n";
        foreach ($r['kindMiss'] as $k) echo "    предложение {$k['n']}: ждали {$k['gold']}, получили {$k['got']}\n";
        if ($r['topic']['gold'] !== $r['topic']['got']) echo '    тема: ждали ' . ($r['topic']['gold'] ?? 'нет') . ', получили ' . ($r['topic']['got'] ?? 'нет') . "\n";
        foreach ($r['factMiss'] as $f) echo "    не найдено: $f\n";
        foreach ($r['factExtra'] as $f) echo "    лишнее: $f\n";
        if (isset($opt['verbose'])) foreach ($r['sentences'] as $s) echo "    · {$s['n']}: {$s['kind']}\n";
    }
}

// Уборка временной базы.
@array_map('unlink', glob($tmp . '/*') ?: []);
@rmdir($tmp);
