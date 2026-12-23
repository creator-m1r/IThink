<?php
declare(strict_types=1);

/**
 * Петля «Рита-ученица» (Rita/docs/90): Рита сама пишет код петли из шифров Claude (Rita/learn/loop/*.cipher, навык
 * RitaCodeCipher через её мышление), затем учится по книге: нерешённые задачи → учитель (модель) переводит главу на её
 * язык → проверка → решение задачника → закрепление (NARS) → сон. Постоянная память не меняется: ученица работает
 * на копии, выученное — файлом SQL для супервизора.
 *
 *   php Rita/tools/learn-loop.php [--book=Rita/learn/mechanics] [--rounds=2] [--work=Rita/var/learn/<книга>]
 *        [--base=Rita/var/brain.sqlite] [--compile-only] [--out=Rita/var/code/cipher] [--kind=physics|world]
 *   --kind=world — петля картины мира (шифры Rita/learn/loop-world, вопросы разговора, книга Rita/learn/geo)
 *   --library=<папка глав> — учиться по главам без задачника (chapters.json): вопросы составляет учитель, Рита отбирает
 *   --explore=N [--repeat=K] — K кругов по N новых тем (пройденные темы помнятся); исследовать: N тем из того, что Рита не знает (слова её сути без понятий, пробелы разговоров); главы пишет
 *        учитель; всё — файлами в Rita/var/learn/explore-<время>
 *   --test-code=<файл,файл|all> — тесты пишет и проверяет локальный агент (gpt-oss): шифры Rita/var/code/cipher, отчёт
 *        Rita/var/learn/tester.md (пишущий код не тестирует — навык rita)
 *   --doctor — доктор навыков мышления: сломанные модули (rita_mind_hook) чинит агент, бесполезные списываются;
 *        отчёт Rita/var/learn/doctor.md
 *   --talk-test=N — проверка разговора агентом: N реплик от gpt-oss, ответы Риты на копии памяти, оценки агента;
 *        отчёт Rita/var/learn/talk-test.md
 *   --wikidata=N — сверка картины мира с Викиданными (CC0) для N новых понятий: Rita/var/learn/kb-wikidata.sqlite,
 *        кандидаты для супервизора Rita/var/learn/kb-wikidata-new.sql
 *   --book-file=<учебник.txt> — нарезать книгу на главы (заголовки «Глава N», «§ N»; длинные — по абзацам) и учиться
 *        по ней как по папке; главы — Rita/var/learn/<имя>/chapters
 *   учитель: RITA_TEACHER_URL (по умолчанию http://127.0.0.1:11434/v1, gpt-oss), заглушка для проверки —
 *   php -S 127.0.0.1:18080 Rita/tests/fixtures/learn/teacher-stub.php и RITA_TEACHER_URL=http://127.0.0.1:18080/v1
 */
$root = dirname(__DIR__, 2);
chdir($root);
if (getenv('RITA_AUTOSYNC') === false) putenv('RITA_AUTOSYNC=off');
putenv('RITA_NET=off');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([\w-]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? '1';
$book = rtrim($opt['book'] ?? 'Rita/learn/mechanics', '/');
$out = $opt['out'] ?? 'Rita/var/code/cipher';
$base = $opt['base'] ?? 'Rita/var/brain.sqlite';
$work = $opt['work'] ?? 'Rita/var/learn/' . basename($book);

require 'Rita/brain/core/think/RitaThink.php';
require_once 'Rita/brain/competences/code/src/RitaCodeCipher.php';
$cipher = new RitaCodeCipher(new RitaCode(RitaMemory::open($base)));
if (isset($opt['wikidata'])) {
    $r = $cipher->run((string)file_get_contents('Rita/learn/kb/1-wikidata.cipher'), $out);
    if (!$r['ok']) { fwrite(STDERR, json_encode($r['errors'], JSON_UNESCAPED_UNICODE) . "\n"); exit(2); }
    putenv('RITA_ROOT=' . $root);
    require $out . '/kb_wikidata.php';
    echo kCompare($base, 'Rita/var/learn/kb-wikidata.sqlite', (int)$opt['wikidata']), "\n";
    echo kExport('Rita/var/learn/kb-wikidata.sqlite', 'Rita/var/learn/kb-wikidata-new.sql'), " новых связей — Rita/var/learn/kb-wikidata-new.sql\n";
    exit(0);
}
if (isset($opt['talk-test'])) {
    $r = $cipher->run((string)file_get_contents('Rita/learn/loop-agent/3-talk.cipher'), $out);
    if (!$r['ok']) { fwrite(STDERR, json_encode($r['errors'], JSON_UNESCAPED_UNICODE) . "\n"); exit(2); }
    putenv('RITA_ROOT=' . $root);
    require $out . '/wagent_talk.php';
    copy($base, 'Rita/var/learn/talk.sqlite');
    echo aTalkTest('Rita/var/learn/talk.sqlite', (int)$opt['talk-test'], 'Rita/var/learn/talk-test.md');
    exit(0);
}
if (isset($opt['doctor'])) {
    $r = $cipher->run((string)file_get_contents('Rita/learn/loop-agent/2-doctor.cipher'), $out);
    if (!$r['ok']) { fwrite(STDERR, json_encode($r['errors'], JSON_UNESCAPED_UNICODE) . "\n"); exit(2); }
    putenv('RITA_ROOT=' . $root);
    require $out . '/wagent_doctor.php';
    echo aDoctor('Rita/var/learn/doctor.md');
    exit(0);
}
if (isset($opt['test-code'])) {
    // Агент-тестировщик: собрать его шифр, затем тесты — только от локального агента.
    $r = $cipher->run((string)file_get_contents('Rita/learn/loop-agent/1-tester.cipher'), $out);
    if (!$r['ok']) { fwrite(STDERR, json_encode($r['errors'], JSON_UNESCAPED_UNICODE) . "\n"); exit(2); }
    putenv('RITA_ROOT=' . $root);
    require $out . '/wagent_test.php';
    $list = $opt['test-code'] === 'all' ? array_map(fn($f) => basename($f, '.cipher'), glob('Rita/var/code/cipher/*.cipher') ?: []) : explode(',', $opt['test-code']);
    echo aTestAll($list, 'Rita/var/learn/tester.md');
    exit(0);
}
$world = ($opt['kind'] ?? 'physics') === 'world' || isset($opt['library']) || isset($opt['book-file']) || isset($opt['explore']);
// Петля картины мира подключает функции физической («A json_part», «A share»…): сначала шифры физической петли.
$files = glob('Rita/learn/loop/*.cipher') ?: [];
sort($files);
if ($world) { $w = glob('Rita/learn/loop-world/*.cipher') ?: []; sort($w); $files = [...$files, ...$w]; }
foreach ($files as $f) {
    $r = $cipher->run((string)file_get_contents($f), $out);
    fwrite(STDERR, ($r['brief'] ?? basename($f)) . ($r['ok'] ? '' : ' ' . json_encode($r['errors'], JSON_UNESCAPED_UNICODE)) . "\n");
    if (!$r['ok']) exit(2);
}
if (isset($opt['compile-only'])) exit(0);
@mkdir($work, 0777, true);
putenv('RITA_ROOT=' . $root);
// Один файл на запуск: в каждом собраны все нужные функции (повторное подключение — повторное объявление).
require $out . (isset($opt['explore']) ? '/wlearn_explore.php' : (isset($opt['library']) || isset($opt['book-file']) ? '/wlearn_quiz.php' : ($world ? '/wlearn_loop.php' : '/learn_loop.php')));
if (isset($opt['book-file'])) require_once $out . '/wlearn_split.php';
$rounds = (int)($opt['rounds'] ?? 2);
if (isset($opt['explore'])) {
    $stem = $opt['work'] ?? 'Rita/var/learn/explore-' . date('Ymd-His');
    for ($k = 1, $K = max(1, (int)($opt['repeat'] ?? 1)); $k <= $K; $k++) {
        $home = $K > 1 ? $stem . '-' . $k : $stem;
        @mkdir($home . '/chapters', 0777, true);
        foreach (['teacher-quiz-world.txt', 'teacher-format-world.txt', 'control-world.json'] as $f) copy('Rita/learn/' . $f, $home . '/' . $f);
        echo date('H:i:s'), ' круг ', $k, ': ', wExplore($base, $home, (int)$opt['explore'], (int)($opt['rounds'] ?? 1)), ' — папка ', $home, "\n";
    }
    exit(0);
}
if (isset($opt['book-file'])) {
    // Книга целиком: нарезка шифром Риты, рядом — памятки учителю и контроль (их ищут на уровень выше глав).
    $home = 'Rita/var/learn/' . pathinfo($opt['book-file'], PATHINFO_FILENAME);
    @mkdir($home . '/chapters', 0777, true);
    foreach (['teacher-quiz-world.txt', 'teacher-format-world.txt', 'control-world.json'] as $f) copy('Rita/learn/' . $f, $home . '/' . $f);
    fwrite(STDERR, 'глав: ' . wSplitBook($opt['book-file'], $home . '/chapters', (int)($opt['maxlen'] ?? 6000)) . "\n");
    $opt['library'] = $home . '/chapters';
    $opt['work'] ??= $home . '/self';
}
if (isset($opt['library'])) { $work = $opt['work'] ?? 'Rita/var/learn/' . basename(rtrim($opt['library'], '/')) . '-self'; @mkdir($work, 0777, true); echo wLearnLibrary(rtrim($opt['library'], '/'), $work, $base, $rounds), "\n", 'отчёт: ', $work, "/run/report.txt\n"; exit(0); }
echo $world ? wRun($book, $work, $base, $rounds) : run($book, $work, $base, $rounds), "\n", 'отчёт: ', $work, "/report.txt\n";
