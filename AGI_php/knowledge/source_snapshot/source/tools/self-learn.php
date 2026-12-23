<?php
declare(strict_types=1);

/**
 * Самообучение Риты (Rita/docs/43-SELF-LEARNING.md): Рита проходит тексты и сама выводит правила — конструкции
 * предложений и строки связи слов, проверяет их на копии правил и на проверочных текстах, принимает или отвергает,
 * разбирает тексты принятым в знания. Руководитель читает отчёт и правит методику (rita_order learn.*), а не правила.
 *
 *   php Rita/tools/self-learn.php [файлы…] [--db=путь.sqlite] [--limit=N] [--dry] [--noexport] [--json]   — пройти тексты
 *   (выученное выгружается в SQL-ветку этой машины Rita/memory/<машина>/ и уходит в git; --noexport — не выгружать)
 *   php Rita/tools/self-learn.php --report [--db=…]                                         — что выучено и почему
 *   php Rita/tools/self-learn.php --reject=<id правила> --why="…" [--db=…]                   — отозвать правило
 *
 * Без файлов — все лекции Академии (data/academy/*\/*.txt) и книги папки book/ (.txt, .md, .fb2, .epub, .html). База по умолчанию — Rita/var/learn/brain.sqlite;
 * для приложения МИР 4D Lite — его база разговоров (~/Library/Application Support/МИР 4D Lite/rita-brain.sqlite).
 * После прохода: эталон понимания с выведенными строками не хуже, чем без них (иначе строки связи слов отзываются).
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/learning/RitaSelfLearn.php';
ini_set('memory_limit', '3072M');

$opt = []; $files = [];
foreach (array_slice($argv, 1) as $a) {
    if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true; else $files[] = $a;
}
$root = dirname(__DIR__, 2);
$db = (string)($opt['db'] ?? $root . '/Rita/var/learn/brain.sqlite');
@mkdir(dirname($db), 0777, true);
$mem = RitaMemory::open($db);
// Память — общая SQL-ветка Rita/memory (все машины): Рита продолжает с выученного другими, а не с нуля.
$mem->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$word = new RitaWord($mem);
$world = new RitaWorld($mem, new RitaTrace());
$parser = new RitaSentence($word, $mem, new RitaTrace(), fn($l) => $word->senses($l) !== [] || $world->findByName($l, []) !== null || $world->hasHead($l));
$learn = new RitaSelfLearn($mem, $word, $parser);

if (isset($opt['reject'])) {
    $n = $mem->exec("UPDATE rita_learn_rule SET status = 'rejected', why = ? WHERE id = ?", ['руководитель: ' . (string)($opt['why'] ?? 'отозвано'), (string)$opt['reject']]);
    echo $n ? "Отозвано: {$opt['reject']}\n" : "Нет правила {$opt['reject']}\n";
    exit($n ? 0 : 1);
}

if (isset($opt['report'])) {
    $run = $mem->row('SELECT * FROM rita_learn_run ORDER BY id DESC LIMIT 1');
    if ($run === null) { echo "Рита ещё не училась на этой базе.\n"; exit(0); }
    $st = json_decode((string)$run['stats'], true);
    printf("Прогон %d (%s): учебных текстов %d, проверочных %d; предложений %d / %d\n", $run['id'], substr((string)$run['at'], 0, 16),
        count($st['files']['learn']), count($st['files']['check']), $st['sentences']['learn'], $st['sentences']['check']);
    printf("Мера на проверочных текстах: связано слов %.1f %% → %.1f %%; узнана конструкция у %.1f %% предложений\n",
        $st['before']['linked_check'], $st['after']['linked_check'], $st['after']['constructs_check']);
    if (isset($st['understanding'])) {
        $u = $st['understanding'];
        printf("Понято полностью: %d из %d проверочных предложений (%.1f %%)\n", $u['full'], $u['total'], $u['total'] ? 100 * $u['full'] / $u['total'] : 0);
        foreach ($u['why'] as $reason => $x) printf("  %s — %d: %s\n", $reason, $x['n'], implode(', ', array_map(fn($k, $v) => "$k ($v)", array_keys($x['top']), $x['top'])));
    }
    foreach (['construct' => 'Конструкции', 'syntax' => 'Связи слов', 'punct' => 'Пунктуация', 'wordform' => 'Словообразование', 'lexicon' => 'Слова'] as $l => $title) {
        $c = $mem->rows("SELECT status, COUNT(*) n FROM rita_learn_rule WHERE learner = ? GROUP BY status", [$l]);
        echo "\n{$title}: " . implode(', ', array_map(fn($r) => "{$r['status']} {$r['n']}", $c)) . "\n";
        foreach ($mem->rows("SELECT * FROM rita_learn_rule WHERE learner = ? ORDER BY status = 'rejected', support DESC LIMIT 25", [$l]) as $r) {
            $ex = json_decode((string)$r['examples'], true)[0] ?? '';
            printf("  [%s] %s%s · опора %d, текстов %d — %s%s\n", $r['status'], substr((string)$r['id'], strlen($l) + 1), $r['kind'] ? " ({$r['kind']})" : '', $r['support'], $r['files'], $r['why'],
                $ex !== '' ? "\n      напр. " . mb_substr($ex, 0, 160) : '');
        }
    }
    echo "\nЗнания: " . implode(', ', array_map(fn($r) => "{$r['kind']} {$r['n']}", $mem->rows('SELECT kind, COUNT(*) n FROM rita_learn_knowledge GROUP BY kind'))) . "\n";
    foreach ($mem->rows("SELECT * FROM rita_learn_knowledge WHERE kind IN ('definition', 'rule', 'procedure') ORDER BY kind, id LIMIT 15") as $k)
        printf("  [%s] %s → %s\n      %s\n", $k['kind'], $k['subj'], mb_substr((string)$k['obj'], 0, 120), $k['source']);
    exit(0);
}

// Без файлов — лекции Академии и книги папки book/ (Rita/docs/43-SELF-LEARNING.md; book/README.md).
if ($files === []) $files = array_merge(glob($root . '/data/academy/*/*.txt') ?: [],
    array_values(array_filter(glob($root . '/book/*.{txt,md,fb2,epub,html,htm}', GLOB_BRACE) ?: [], fn($f) => basename($f) !== 'README.md')));
$t0 = microtime(true);
$r = $learn->run($files, ['limit' => (int)($opt['limit'] ?? 0), 'dry' => isset($opt['dry'])]);
$r['seconds'] = round(microtime(true) - $t0, 1);

// Сквозная проверка: эталон понимания на копии памяти с выведенным, что меняет разбор и речь (связи слов, пунктуация), —
// не хуже, чем без него.
if (!isset($opt['dry']) && !isset($opt['noguard']) && ($r['syntax']['status']['confirmed'] + $r['punct']['status']['confirmed']) > 0) {
    $eval = fn(string $dbx) => json_decode((string)shell_exec('php ' . escapeshellarg($root . '/Rita/tools/comprehend-eval.php') . ' --json --db=' . escapeshellarg($dbx) . ' 2>/dev/null'), true)['pass'] ?? -1;
    $tmp = sys_get_temp_dir() . '/rita-self-learn-guard-' . getmypid();
    @mkdir($tmp);
    copy($db, "$tmp/with.sqlite");
    $with = $eval("$tmp/with.sqlite");
    $p = new PDO("sqlite:$tmp/with.sqlite"); $p->exec("UPDATE rita_learn_rule SET status = 'rejected' WHERE learner IN ('syntax', 'punct')"); $p = null;
    $without = $eval("$tmp/with.sqlite");
    array_map('unlink', glob("$tmp/*") ?: []); @rmdir($tmp);
    $r['guard'] = ['bench_with' => $with, 'bench_without' => $without];
    if ($with < $without) {
        $mem->exec("UPDATE rita_learn_rule SET status = 'rejected', why = ? WHERE learner IN ('syntax', 'punct') AND run = ? AND status <> 'rejected'", ["эталон понимания хуже: {$with} против {$without}", $r['run']]);
        $r['guard']['rolled_back'] = true;
    }
}

// Выгрузка в SQL-ветку этой машины (Rita/memory/<машина>/): выученное уходит в git вместе с книгами.
if (!isset($opt['dry']) && !isset($opt['noexport'])) $r['export'] = (new RitaSync($mem, getenv('RITA_MEMORY_DIR') ?: null))->export();
if (isset($opt['json'])) { echo json_encode(array_diff_key($r, ['rules' => 1]), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
printf("Рита прошла %d текстов (%d проверочных) за %.0f с: предложений %d + %d\n", count($r['files']['learn']) + count($r['files']['check']), count($r['files']['check']), $r['seconds'],
    $r['sentences']['learn'], $r['sentences']['check']);
printf("Конструкции: гипотез %d — принято %d, подтверждено %d, отвергнуто %d\n", $r['construct']['hypotheses'], $r['construct']['status']['candidate'], $r['construct']['status']['confirmed'], $r['construct']['status']['rejected']);
printf("Связи слов: гипотез %d — принято %d, подтверждено %d, отвергнуто %d\n", $r['syntax']['hypotheses'], $r['syntax']['status']['candidate'], $r['syntax']['status']['confirmed'], $r['syntax']['status']['rejected']);
printf("Проверочные тексты: связано слов %.1f %% → %.1f %%, узнана конструкция у %.1f %% предложений\n", $r['before']['linked_check'], $r['after']['linked_check'], $r['after']['constructs_check']);
echo 'Знания: ' . implode(', ', array_map(fn($k, $v) => "$k $v", array_keys($r['knowledge']), $r['knowledge'])) . "\n";
printf("Пунктуация: гипотез %d — подтверждено %d, отвергнуто %d; словообразование: гипотез %d — подтверждено %d, принято %d\n", $r['punct']['hypotheses'], $r['punct']['status']['confirmed'], $r['punct']['status']['rejected'],
    $r['wordform']['hypotheses'], $r['wordform']['status']['confirmed'], $r['wordform']['status']['candidate']);
printf("Слова: гипотез %d — встроено %d, вопросов учителю %d\n", $r['lexicon']['hypotheses'], $r['lexicon']['learned'], $r['lexicon']['status']['question'] ?? 0);
printf("Картина мира: добавлено понятий %d, ждут рода %d\n", $r['world']['added'], $r['world']['pending']);
$u = $r['understanding'];
printf("Понято полностью: %d из %d проверочных предложений (%.1f %%); почему не понято:\n", $u['full'], $u['total'], $u['total'] ? 100 * $u['full'] / $u['total'] : 0);
foreach ($u['why'] as $reason => $x) printf("  %s — %d: %s\n", $reason, $x['n'], implode(', ', array_map(fn($k, $v) => "$k ($v)", array_keys($x['top']), $x['top'])));
if (isset($r['guard'])) printf("Эталон понимания: с выведенным %d, без него %d%s\n", $r['guard']['bench_with'], $r['guard']['bench_without'], !empty($r['guard']['rolled_back']) ? ' — связи слов и пунктуация отозваны' : '');
if (isset($r['export'])) printf("Выгружено в SQL-ветку %s: %s\n", $r['export']['machine'] ?? 'Rita/memory', implode(', ', array_map(fn($f, $n) => "$f $n", array_keys($r['export']['files']), $r['export']['files'])));
echo "Подробно: php Rita/tools/self-learn.php --report" . (isset($opt['db']) ? ' --db=' . $opt['db'] : '') . "\n";
