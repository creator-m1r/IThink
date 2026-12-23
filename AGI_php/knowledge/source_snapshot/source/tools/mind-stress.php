<?php
declare(strict_types=1);

/**
 * Стресс-проверка мышления со стороны собеседника (Rita/docs/25-MIND.md, раздел 7): каждому понятию картины мира —
 * вопросы всех видов (суть, строение, происхождение, слабые места, размышление, работа), имя ставится в нужный падеж
 * морфологией самой Риты. Ответ «не поняла» или пустой — ступор: сбой разбора или пробел знания.
 *
 *   php Rita/tools/mind-stress.php                  — сводка по видам вопросов и примеры ступора
 *   php Rita/tools/mind-stress.php --kind=origin    — только один вид; --limit=N — сколько примеров показать
 *   php Rita/tools/mind-stress.php --json           — все ответы
 *   --db=<путь SQLite>; RITA_MEMORY_DIR — папка выученного
 */

require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';

$opt = ['json' => false, 'kind' => null, 'db' => null, 'limit' => 12];
foreach (array_slice($argv, 1) as $a) {
    if ($a === '--json') $opt['json'] = true;
    elseif (str_starts_with($a, '--kind=')) $opt['kind'] = substr($a, 7);
    elseif (str_starts_with($a, '--db=')) $opt['db'] = substr($a, 5);
    elseif (str_starts_with($a, '--limit=')) $opt['limit'] = (int)substr($a, 8);
}
$mem = RitaMemory::open($opt['db']);
$mem->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$trace = new RitaTrace();
$word = new RitaWord($mem);
$world = new RitaWorld($mem, $trace);
$speak = new RitaSpeak($word, $world, new RitaBranch($mem, $trace), $mem, $trace);
$rita = new RitaThink($mem, null);

// Вид вопроса → шаблон (падеж имени) и вопрос к графу, который должен сработать.
$kinds = [
    'define' => ['Что такое %s?', 'nom'],
    'decomp' => ['Из чего состоит %s?', 'nom'],
    'origin' => ['Откуда взялся %s?', 'nom'],
    'weak' => ['Где слабое место %s?', 'gen'],
    'reflect' => ['Что ты думаешь о %s?', 'prep'],
];
if ($opt['kind'] !== null) $kinds = array_intersect_key($kinds, [$opt['kind'] => 1]);
$stupor = ['not_understood', 'unknown_word', 'word_known', 'why_unknown', 'lineage_unknown', 'no_relation', 'weak_none', 'none'];
$res = []; $all = [];
foreach ($mem->rows("SELECT id FROM rita_concept WHERE class = 'object' AND status = 'kb' AND id LIKE 'obj:%' ORDER BY id") as $i => $r) {
    $c = (string)$r['id'];
    foreach ($kinds as $k => [$tpl, $case]) {
        $name = $speak->phrase($c, $case);
        if ($name === '' || preg_match('/[a-z]/', $name)) continue;
        $q = sprintf($tpl, $name);
        $out = $rita->think('stress-' . $k . '-' . $i, $q, ['now' => '14:00']);
        $kindsSaid = array_column($out['claims'], 'kind');
        $bad = $out['query'] === 'none' || array_intersect($kindsSaid, $stupor) !== [] && count(array_diff($kindsSaid, $stupor, ['corrected', 'guess'])) === 0;
        $res[$k]['n'] = ($res[$k]['n'] ?? 0) + 1;
        if ($bad) $res[$k]['bad'][] = ['q' => $q, 'a' => $out['reply'], 'query' => $out['query']];
        $all[] = ['concept' => $c, 'kind' => $k, 'q' => $q, 'query' => $out['query'], 'a' => $out['reply'], 'stupor' => $bad];
    }
}
if ($opt['json']) { echo json_encode($all, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
echo "Стресс-проверка: ответ без ступора\n";
foreach ($res as $k => $v) {
    $bad = count($v['bad'] ?? []);
    printf("  %-8s %4d вопросов  %3d %%\n", $k, $v['n'], intdiv(($v['n'] - $bad) * 100, max(1, $v['n'])));
}
foreach ($res as $k => $v) {
    if (empty($v['bad'])) continue;
    echo "\nСтупор — {$k}:\n";
    foreach (array_slice($v['bad'], 0, $opt['limit']) as $b) echo "  «{$b['q']}» [{$b['query']}] → {$b['a']}\n";
}
