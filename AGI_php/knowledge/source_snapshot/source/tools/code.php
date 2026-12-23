<?php
declare(strict_types=1);

/**
 * Компетенция «Программирование» (Rita/docs/48-COMPETENCES.md, D-267v): Рита пишет проекты по описанию.
 *
 *   php Rita/tools/code.php make "учёт книг: название, автор, год; поиск и сортировка" [--lang=php] [--out=папка] [--json]
 *                                                       — понять, спланировать, написать проект в песочнице, проверить
 *   php Rita/tools/code.php think "описание" [--json]   — только как поняла и план с причинами, без файлов
 *   php Rita/tools/code.php show <алгоритм> [--lang=javascript]  — алгоритм или структура на языке
 *   php Rita/tools/code.php exam [--lang=python,php]     — все алгоритмы и структуры на всех языках: синтаксис и тесты, опыт
 *   php Rita/tools/code.php skills                       — что умеет и насколько уверена (опыт по сущностям и языкам)
 *   php Rita/tools/code.php teach <слово> <имя> [тип]    — научить слову поля или предмета: «стеллаж» shelf str
 *   php Rita/tools/code.php entities                     — картина программирования: сущности и связи
 *   php Rita/tools/code.php know <сущность>              — контейнер сущности: состав, потоки, параметры, зачем/как, мир
 *   php Rita/tools/code.php world                        — мост к картине мира: найдено и недостающее
 *   php Rita/tools/code.php catalog [game3d]             — что можно заказать у архитектуры: параметры, модули, библиотеки
 *   php Rita/tools/code.php game --spec=spec.json [--arch=game3d|model3d]  — 3D-гонка или 3D-модель в браузере по параметрам руководителя (Алиса)
 *   php Rita/tools/code.php competences                  — реестр компетенций и их области в базе
 *   php Rita/tools/code.php learned [--write]            — свои блоки из студии (status learned): показать или выгрузить в
 *                                                          Rita/brain/competences/code/kb/90-learned.sql (знание в git, на любом устройстве)
 *   --db=путь.sqlite (по умолчанию — память Риты Rita/var/brain.sqlite); песочница — Rita/var/code (RITA_CODE_SANDBOX)
 */
require_once __DIR__ . '/../brain/competences/code/src/RitaCode.php';

$opt = [];
$args = [];
foreach (array_slice($argv, 1) as $a) {
    if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? '1'; else $args[] = $a;
}
$cmd = $args[0] ?? 'help';
$mem = RitaMemory::open($opt['db'] ?? null);
$json = static fn($x) => print(json_encode($x, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");

if ($cmd === 'competences') {
    foreach (RitaCompetence::all($mem) as $c) printf("%-14s %-9s область %-14s %s — %s\n", $c['id'], $c['status'], $c['area'], $c['dir'], $c['title_ru']);
    exit(0);
}
$code = new RitaCode($mem);

switch ($cmd) {
    case 'think':
    case 'make':
        $ask = $args[1] ?? throw new InvalidArgumentException('Нужно описание программы в кавычках');
        $r = $cmd === 'make' ? $code->make($ask, $opt['lang'] ?? null, $opt['out'] ?? null) : $code->think($ask, $opt['lang'] ?? null);
        if (isset($opt['json'])) { $json($cmd === 'think' ? ['understood' => $r['understood'], 'plan' => RitaCode::planView($r['plan'])] : $r); break; }
        $plan = $cmd === 'think' ? RitaCode::planView($r['plan']) : $r['plan'];
        echo "Как поняла:\n";
        foreach ($r['understood']['trace'] ?: ['ничего определённого'] as $t) echo "  — {$t}\n";
        echo "\nРешения:\n";
        foreach ($plan['reasons'] as $x) echo "  [{$x['rule']}] {$x['text']}\n";
        if ($plan['modules'] !== []) {
            echo "\nМодули:\n";
            foreach ($plan['modules'] as $m) echo "  {$m['name']} — {$m['title']}" . ($m['items'] ? ' (' . implode(', ', $m['items']) . ')' : '') . "\n";
            echo "\nСущности картины: " . implode(', ', $plan['entities']) . "\n";
        }
        foreach ($r['projects'] ?? [] as $p) {
            $c = $p['check'];
            echo "\n{$p['lang']}: {$p['dir']}\n  файлов " . count($p['files']) . '; синтаксис ' . ($c['syntax_ok'] ? 'верен' : 'с ошибками') . '; тесты ' . ($c['tests_ok'] ? "прошли ({$c['passed']})" : 'не прошли') . "; {$c['ms']} мс\n";
            foreach ($c['syntax'] as $s) if (!$s['ok']) echo "  ошибка в {$s['file']}: {$s['out']}\n";
            foreach ($c['failed'] as $f) echo "  упал тест: {$f}\n";
            foreach ($p['errors'] as $e) echo "  не смогла записать: {$e}\n";
            if (!$c['tests_ok'] && $c['syntax_ok']) echo '  ' . str_replace("\n", "\n  ", mb_substr($c['out'], 0, 1500)) . "\n";
        }
        if ($plan['questions'] !== []) { echo "\nВопросы:\n"; foreach ($plan['questions'] as $q) echo "  ? {$q}\n"; }
        break;

    case 'show':
        echo $code->show($args[1] ?? 'binary_search', $opt['lang'] ?? 'python');
        break;

    case 'exam':
        $r = $code->exam(isset($opt['lang']) ? explode(',', $opt['lang']) : null);
        if (isset($opt['json'])) { $json($r); break; }
        $bad = 0;
        foreach ($r as $l => $x) {
            printf("%-11s записано %d, синтаксис %s, тесты %s: прошло %d%s\n", $l, $x['written'], $x['syntax_ok'] ? 'верен' : 'С ОШИБКАМИ', $x['tests_ok'] ? 'прошли' : 'НЕ ПРОШЛИ', $x['passed'],
                $x['failed'] ? ', упали: ' . implode('; ', $x['failed']) : '');
            if ($x['unsupported']) echo '  не записать на ' . $l . ': ' . implode(', ', array_keys($x['unsupported'])) . ' — ' . reset($x['unsupported']) . "\n";
            if (!$x['tests_ok'] && $x['out'] !== '') echo '  ' . str_replace("\n", "\n  ", mb_substr($x['out'], 0, 2500)) . "\n";
            foreach ($x['syntax'] as $s) echo "  {$s['file']}: {$s['out']}\n";
            foreach ($x['errors'] as $e) echo "  {$e}\n";
            if (!$x['tests_ok'] || !$x['syntax_ok']) $bad++;
        }
        exit($bad > 0 ? 1 : 0);

    case 'skills':
        $rows = $code->skills();
        if (isset($opt['json'])) { $json($rows); break; }
        foreach ($rows as $s) printf("%-10s %-16s %-11s верно %d, сбоев %d%s\n", $s['status'], $s['item'], $s['lang'], $s['ok'], $s['fail'], $s['last_error'] ? ' — ' . mb_substr($s['last_error'], 0, 100) : '');
        break;

    case 'teach':
        [$word, $name, $type] = [mb_strtolower($args[1] ?? ''), $args[2] ?? '', $args[3] ?? null];
        if ($word === '' || !preg_match('/^[a-z][a-z0-9_]*$/', $name)) throw new InvalidArgumentException('teach <слово> <имя латиницей> [int|float|str|bool]');
        $stem = (string)preg_replace('/[аяоеьйыиу]$/u', '', $word);
        $mem->exec('REPLACE INTO rc_code_word (stem, kind, target, type, weight, source, label) VALUES (?, ?, ?, ?, ?, ?, ?)', [$stem, $type ? 'field' : 'noun', $name, $type, 12, 'human', $word]);
        echo "Запомнила: «{$word}» → {$name}" . ($type ? " ({$type})" : '') . " — основа «{$stem}».\n";
        break;

    case 'learned':
        $rows = $mem->rows("SELECT * FROM rc_code_algo WHERE status = 'learned' ORDER BY id");
        if (!isset($opt['write'])) { foreach ($rows as $r) echo "{$r['id']} — {$r['title_ru']}\n"; echo count($rows) . " своих блоков\n"; break; }
        $q = fn($v) => "'" . str_replace("'", "''", (string)$v) . "'";
        $sql = "-- Свои блоки, написанные в студии МИР Код и проверенные тестами (status learned): выгрузка php Rita/tools/code.php learned --write.\n";
        if ($rows !== []) {
            $sql .= "REPLACE INTO rc_code_algo (id, kind, entity, title_ru, words, complexity, needs, body, tests, about_ru, status) VALUES\n";
            $sql .= implode(",\n", array_map(fn($r) => '(' . implode(', ', array_map($q, [$r['id'], $r['kind'], $r['entity'], $r['title_ru'], $r['words'], $r['complexity'], $r['needs'], $r['body'], $r['tests'], $r['about_ru'], $r['status']])) . ')', $rows)) . ";\n";
        }
        if (str_contains($sql, '\\')) throw new RuntimeException('В блоке есть обратная косая черта — MySQL прочтёт её как экранирование; убери её из записи');
        file_put_contents(dirname(__DIR__) . '/brain/competences/code/kb/90-learned.sql', $sql);
        echo 'Выгружено своих блоков: ' . count($rows) . " → Rita/brain/competences/code/kb/90-learned.sql\n";
        break;

    case 'entities':
        foreach ($mem->rows('SELECT * FROM rc_code_entity ORDER BY kind, id') as $e) {
            $rels = $mem->rows('SELECT rel, obj FROM rc_code_rel WHERE subj = ?', [$e['id']]);
            printf("%-12s %-20s %s%s\n", $e['kind'], $e['id'], $e['name_ru'], $rels ? '  → ' . implode(', ', array_map(fn($r) => "{$r['rel']} {$r['obj']}", $rels)) : '');
        }
        break;

    case 'game':
        $spec = isset($opt['spec']) ? json_decode((string)file_get_contents($opt['spec']), true) : [];
        if (!is_array($spec)) throw new InvalidArgumentException('--spec=файл.json с параметрами игры');
        $r = $code->game($spec, $opt['out'] ?? null, $opt['arch'] ?? 'game3d');
        if (isset($opt['json'])) { $json($r); break; }
        foreach ($r['errors'] as $e) echo "отказ: {$e}\n";
        if ($r['project']) {
            $c = $r['project']['check'];
            echo "{$r['project']['dir']}\n  файлов " . count($r['project']['files']) . '; синтаксис ' . ($c['syntax_ok'] ? 'верен' : 'с ошибками') . '; тесты ' . ($c['tests_ok'] ? "прошли ({$c['passed']})" : 'не прошли') . ($r['jailed'] ? '; защищённая среда' : '') . "\n";
            foreach ($c['syntax'] as $x) if (!$x['ok']) echo "  ошибка в {$x['file']}: {$x['out']}\n";
            foreach ($c['failed'] as $f) echo "  упал тест: {$f}\n";
            foreach ($r['project']['errors'] as $e) echo "  не смогла записать: {$e}\n";
        }
        break;

    case 'review':
        // Сверка указаний: --spec=файл.json, текст замысла — аргументом.
        $spec = json_decode((string)file_get_contents($opt['spec'] ?? ''), true) ?: [];
        $json($code->reviewSpec((string)($args[1] ?? ''), $spec, $opt['arch'] ?? 'model3d'));
        break;

    case 'catalog':
        $json($code->catalog($args[1] ?? 'game3d'));
        break;

    case 'know':
        $k = $code->know(implode(' ', array_slice($args, 1)) ?: 'c:computer');
        if ($k === null) { echo "Такой сущности в картине навыка нет.\n"; exit(1); }
        if (isset($opt['json'])) { $json($k); break; }
        echo "{$k['name']} ({$k['id']}, {$k['kind']})" . ($k['form'] ? " — {$k['form']}" : '') . "\n  {$k['about']}\n";
        $show = ['genus' => 'род', 'kinds' => 'виды', 'parts' => 'состоит из', 'part_of' => 'часть', 'flows_from' => 'данные приходят из', 'flows_to' => 'данные идут в',
            'uses' => 'пользуется', 'used_by' => 'им пользуются', 'stores' => 'хранит / хранится в', 'converts_to' => 'переводится в', 'converts_from' => 'получается из', 'controls' => 'управляет', 'implements' => 'воплощает'];
        foreach ($show as $key => $title) if ($k[$key] !== []) echo "  {$title}: " . implode(', ', $k[$key]) . "\n";
        foreach ($k['params'] as $p) echo "  параметр {$p['name_ru']} ({$p['name']}: {$p['type']}" . ($p['unit'] ? ", {$p['unit']}" : '') . ')' . ($p['value'] !== '' ? " ≈ {$p['value']}" : '') . ($p['about_ru'] ? " — {$p['about_ru']}" : '') . "\n";
        foreach (['what' => 'что это', 'why' => 'зачем', 'how' => 'как работает', 'where' => 'где и куда', 'because' => 'почему так'] as $a => $t) foreach ($k['facts'][$a] ?? [] as $f) echo "  {$t}: {$f}\n";
        foreach ($k['world'] as $w) echo "  картина мира: {$w['id']} ({$w['rel']})" . ($w['found'] ? " — «{$w['name']}»" : ' — в этой памяти нет') . "\n";
        break;

    case 'world':
        $w = $code->worldLinks();
        echo "Связей с картиной мира найдено: {$w['found']}" . ($w['missing'] ? '; нет понятий: ' . implode(', ', $w['missing']) : '') . "\n";
        break;

    default:
        echo preg_replace('/^.*?\*\s?|\*\/.*$/s', '', (string)file_get_contents(__FILE__, false, null, 0, 2200)), "\n";
}
