<?php
declare(strict_types=1);

/**
 * Слои мозга Риты (Rita/brain/README.md, D-296r): слой файла — его папка; зависеть можно от своего слоя и нижних.
 * Правила — данные: Rita/contracts/layers.json (порядок слоёв, таблицы знаний и кто вправе в них писать, предел строк).
 * Уже существующие нарушения записаны в Rita/contracts/layers-baseline.json: число их может только уменьшаться.
 *
 *   php Rita/tools/layers.php            — проверка: новые нарушения → код 1 и что исправить
 *   php Rita/tools/layers.php --map      — матрица зависимостей между слоями (сколько связей кто → кого)
 *   php Rita/tools/layers.php --file=RitaWorld  — слой файла, от кого он зависит и кто от него
 *   php Rita/tools/layers.php --accept   — записать текущие нарушения как базу (только когда нарушение осознанно); дописать
 *                                        историю долга (layers-history.jsonl) и пересобрать Rita/docs/63-ARCHITECTURE-STATUS.md
 *   php Rita/tools/layers.php --status   — только пересобрать документ архитектурного статуса
 *   --json — то же данными
 *
 * Зависимость — упоминание класса из другого файла мозга в коде (new X, X::, тип, extends) или require.
 */
$root = dirname(__DIR__, 2);
$cfg = json_decode((string)file_get_contents("$root/Rita/contracts/layers.json"), true, 512, JSON_THROW_ON_ERROR);
$basePath = "$root/Rita/contracts/layers-baseline.json";
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? true;

$order = array_flip(array_column($cfg['layers'], 'id'));
$layerOf = function (string $rel) use ($cfg): ?string {
    foreach ($cfg['layers'] as $l) foreach ($l['dirs'] as $d) if (str_starts_with($rel, "Rita/brain/$d/")) return $l['id'];
    return null;
};

// Файлы мозга и объявленные в них классы.
$files = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/Rita/brain", FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) if ($f->getExtension() === 'php') $files[] = substr($f->getPathname(), strlen($root) + 1);
sort($files);
$classFile = [];
foreach ($files as $rel) {
    $t = token_get_all((string)file_get_contents("$root/$rel"));
    foreach ($t as $i => $tok) {
        if (!is_array($tok) || !in_array($tok[0], [T_CLASS, T_INTERFACE, T_TRAIT, T_ENUM], true)) continue;
        $prev = $t[$i - 1] ?? null; $prev2 = $t[$i - 2] ?? null;
        if (is_array($prev2) && $prev2[0] === T_DOUBLE_COLON) continue; // X::class
        for ($j = $i + 1; isset($t[$j]); $j++) if (is_array($t[$j]) && $t[$j][0] === T_STRING) { $classFile[$t[$j][1]] = $rel; break; } elseif (!is_array($t[$j]) || $t[$j][0] !== T_WHITESPACE) break;
    }
}

// Зависимости, записи в таблицы знаний, размер.
$skip = [T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON, T_FUNCTION, T_CONST];
$deps = []; $writes = []; $lines = []; $words = []; $allWrites = [];
$writeRe = '/\b(?:INSERT(?:\s+OR\s+\w+)?\s+INTO|REPLACE\s+INTO|UPDATE|DELETE\s+FROM)\s+`?(rita_[a-z0-9_]+)`?/i';
$know = array_flip($cfg['knowledge_tables']);
foreach ($files as $rel) {
    $t = token_get_all((string)file_get_contents("$root/$rel")); // второй проход: токены всех файлов разом не держим в памяти
    $lines[$rel] = substr_count((string)file_get_contents("$root/$rel"), "\n") + 1;
    $prev = null; $prev2 = null; $inThrow = false;
    foreach ($t as $tok) {
        if (!is_array($tok)) { if ($tok === ';') $inThrow = false; $prev2 = $prev; $prev = $tok; continue; }
        if ($tok[0] === T_THROW) $inThrow = true;
        [$id, $text] = $tok;
        if ($id === T_WHITESPACE || $id === T_COMMENT || $id === T_DOC_COMMENT) continue;
        if ($id === T_STRING || $id === T_NAME_QUALIFIED || $id === T_NAME_FULLY_QUALIFIED) {
            $name = ltrim(strrchr('\\' . $text, '\\'), '\\');
            $pid = is_array($prev) ? $prev[0] : null;
            if (isset($classFile[$name]) && $classFile[$name] !== $rel && !in_array($pid, $skip, true)) $deps[$rel][$classFile[$name]] = true;
        } elseif ($id === T_CONSTANT_ENCAPSED_STRING || $id === T_ENCAPSED_AND_WHITESPACE) {
            // Слова в коде: строка с русскими буквами — слово, фраза или правило, которому место в данных (rita_order,
            // rita_construction), а не в PHP. Считаются по файлу; число в файле не растёт.
            // Текст исключения (throw …) — сообщение программисту, а не слово Риты: не считается.
            if (!$inThrow && preg_match('/\p{Cyrillic}/u', $text)) $words[$rel] = ($words[$rel] ?? 0) + 1;
            // Запись через ворота выученного — RitaLearned::of(…)->write('SQL', …): строка SQL сразу после «write(».
            $gated = $prev === '(' && is_array($prev2) && $prev2[0] === T_STRING && $prev2[1] === 'write';
            if (preg_match_all($writeRe, $text, $mm)) foreach ($mm[1] as $tbl) {
                $allWrites[$rel][strtolower($tbl)] = true;
                if (isset($know[strtolower($tbl)]) && !$gated) $writes[$rel][strtolower($tbl)] = true;
            }
        }
        $prev2 = $prev; $prev = $tok;
    }
}

$writers = array_column($cfg['knowledge_writers'], 1, 0);
$found = ['layer' => [], 'nolayer' => [], 'write' => [], 'lines' => [], 'readme' => [], 'watch' => [], 'words' => []];
// Связи, за которыми следим (layers.json → watch): например, ядро зовёт навык напрямую, а не через реестр или порт.
$inPath = fn(string $rel, array $paths) => array_filter($paths, fn($p) => str_starts_with($rel, 'Rita/brain/' . $p)) !== [];
foreach ($cfg['watch'] ?? [] as $w) {
    foreach ($files as $rel) if ($inPath($rel, (array)$w['from']))
        foreach (array_keys($deps[$rel] ?? []) as $dep) if ($inPath($dep, (array)$w['to']))
            $found['watch'][] = "{$w['id']}: " . basename($rel, '.php') . ' → ' . basename($dep, '.php');
}
foreach ($words as $rel => $n) $found['words'][substr($rel, strlen('Rita/brain/'))] = $n;
// Законы зоны без долга (layers.json → zones): куда зона вправе писать и каких строк-статусов в её коде быть не может.
// Нейросетевой слой: пишет только свой журнал, доверие и сомнения; статус его ответа — только hypothesis.
$found['zone'] = [];
// Повысить статус (основания law, human ворот RitaLearned) могут только назначенные файлы (layers.json → learned_raise):
// законы — проверка догадок, человек — утверждение выученного. Самообучение и фон только предлагают.
foreach ($files as $rel) {
    if (!preg_match_all("/RitaLearned::of\\([^,]+,\\s*'(\\w+)'\\)/", (string)file_get_contents("$root/$rel"), $mm)) continue;
    foreach (array_unique($mm[1]) as $basis) {
        $may = $cfg['learned_raise'][$basis] ?? null;
        if ($may !== null && !in_array(substr($rel, strlen('Rita/brain/')), $may, true))
            $found['zone'][] = "выученное: " . basename($rel, '.php') . " повышает статус по основанию {$basis} — это право только " . implode(', ', $may);
    }
}
foreach ($cfg['zones'] ?? [] as $zone => $law) foreach ($files as $rel) {
    if (!str_starts_with($rel, "Rita/brain/$zone/")) continue;
    foreach (array_keys($allWrites[$rel] ?? []) as $tbl) if (!in_array($tbl, $law['writes'] ?? [], true)) $found['zone'][] = "$zone: " . basename($rel, '.php') . " пишет $tbl";
    // Статус выше разрешённого: присваивание 'status' => '…' (PHP) или status = '…' (SQL) со значением не из списка.
    if (preg_match_all('/[\'"]status[\'"]\s*=>\s*[\'"](\w+)[\'"]|\bstatus\s*=\s*[\'"](\w+)[\'"]/', (string)file_get_contents("$root/$rel"), $mm, PREG_SET_ORDER))
        foreach ($mm as $x) { $st = $x[1] !== '' ? $x[1] : $x[2]; if (!in_array($st, $law['statuses'] ?? [], true)) $found['zone'][] = "$zone: " . basename($rel, '.php') . " ставит статус «{$st}»"; }
}
ksort($found['words']);
// Каждый файл описан для людей: ближайший README.md выше по папкам называет его (путём от себя).
foreach ($files as $f) {
    for ($dir = dirname($f); !is_file("$root/$dir/README.md") && $dir !== 'Rita/brain'; $dir = dirname($dir));
    $name = substr($f, strlen($dir) + 1);
    if (!str_contains((string)@file_get_contents("$root/$dir/README.md"), $name)) $found['readme'][] = "$dir/README.md — не назван $name";
}
$matrix = [];
foreach ($files as $rel) {
    $from = $layerOf($rel);
    if ($from === null) { $found['nolayer'][] = $rel; continue; }
    foreach (array_keys($deps[$rel] ?? []) as $dep) {
        $to = $layerOf($dep);
        if ($to === null) continue;
        $matrix[$from][$to] = ($matrix[$from][$to] ?? 0) + 1;
        if ($order[$to] > $order[$from]) $found['layer'][] = basename($rel, '.php') . ' → ' . basename($dep, '.php') . " ($from → $to)";
    }
    foreach (array_keys($writes[$rel] ?? []) as $tbl) if (!isset($writers[$rel])) $found['write'][] = basename($rel, '.php') . " пишет $tbl";
    if ($lines[$rel] > $cfg['max_lines']) $found['lines'][basename($rel, '.php')] = $lines[$rel];
}

if (isset($opt['file'])) {
    $q = $opt['file'];
    $rel = $classFile[$q] ?? current(array_filter($files, fn($f) => basename($f, '.php') === $q || $f === $q)) ?: null;
    if ($rel === null) { fwrite(STDERR, "нет файла $q\n"); exit(1); }
    $out = ['file' => $rel, 'layer' => $layerOf($rel), 'lines' => $lines[$rel],
        'uses' => array_map(fn($d) => basename($d, '.php') . ' (' . $layerOf($d) . ')', array_keys($deps[$rel] ?? [])),
        'used_by' => array_values(array_map(fn($d) => basename($d, '.php') . ' (' . $layerOf($d) . ')', array_keys(array_filter($deps, fn($x) => isset($x[$rel])))))];
    echo isset($opt['json']) ? json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : "{$out['file']} — слой {$out['layer']}, строк {$out['lines']}\nзависит от: " . implode(', ', $out['uses']) . "\nот него зависят: " . implode(', ', $out['used_by']), "\n";
    exit;
}

if (isset($opt['map'])) {
    $ids = array_keys($order);
    if (isset($opt['json'])) { echo json_encode($matrix, JSON_UNESCAPED_UNICODE), "\n"; exit; }
    echo "Связей «строка → столбец»; выше диагонали (справа) — зависимость от верхнего слоя (нарушение).\n";
    printf("%-12s", ''); foreach ($ids as $c) printf('%6s', substr($c, 0, 5)); echo "\n";
    foreach ($ids as $r) { printf('%-12s', $r); foreach ($ids as $c) printf('%6s', $matrix[$r][$c] ?? '·'); echo "\n"; }
    exit;
}

foreach ($found as &$list) if (array_is_list($list)) { $list = array_values(array_unique($list)); sort($list); }
unset($list);
// Архитектурный статус — документ из проверки (Rita/docs/63-ARCHITECTURE-STATUS.md): законы, долг, история его погашения,
// зоны. Пересобирается при --accept и по --status; руками не правится.
$historyPath = "$root/Rita/contracts/layers-history.jsonl";
$counts = fn(array $f) => ['layer' => count($f['layer']), 'write' => count($f['write']), 'watch' => count($f['watch']), 'lines' => count($f['lines']), 'words' => array_sum($f['words'])];
$writeStatus = function () use ($root, $cfg, $found, $files, $lines, $layerOf, $historyPath, $counts): void {
    $c = $counts($found);
    $md = ["# 63. Архитектурный статус мозга", '',
        'Документ собирается проверкой `php Rita/tools/layers.php --status` (и при `--accept`); руками не правится. Законы и их',
        'проверки — [Rita/brain/README.md](../brain/README.md), решения по аудитам — [62-ARCHITECTURE-REVIEWS](62-ARCHITECTURE-REVIEWS.md).',
        'Журнал наполнения знаний — отдельно: [16-CURRENT-STATE](16-CURRENT-STATE.md), конвейеры — `tools/conveyor`.', '',
        '## Долг по законам (только убывает)', '', '| Закон | Нарушений |', '| --- | --- |',
        "| связи с зоной выше | {$c['layer']} |", "| запись в картину мира мимо загрузчика | {$c['write']} |",
        "| связи под наблюдением (ядро→навык, цикл→фон, мимо порта→нейросеть) | {$c['watch']} |",
        "| файлы длиннее {$cfg['max_lines']} строк | {$c['lines']} |", "| строк со словами в PHP | {$c['words']} |",
        '| законы зон без долга (нейросеть) | ' . count($found['zone']) . ' |', '', '## История долга', '',
        '| Дата | Вверх | Запись | Наблюдение | Длинные | Слова |', '| --- | --- | --- | --- | --- | --- |'];
    $hist = is_file($historyPath) ? array_filter(array_map(fn($l) => json_decode($l, true), file($historyPath))) : [];
    foreach (array_slice($hist, -12) as $h) $md[] = "| {$h['date']} | {$h['layer']} | {$h['write']} | {$h['watch']} | {$h['lines']} | {$h['words']} |";
    $md = [...$md, '', '## Зоны', '', '| Зона | Файлов | Строк | Что |', '| --- | --- | --- | --- |'];
    foreach ($cfg['layers'] as $l) {
        $fs = array_filter($files, fn($f) => $layerOf($f) === $l['id']);
        $md[] = "| `{$l['id']}` | " . count($fs) . ' | ' . array_sum(array_map(fn($f) => $lines[$f], $fs)) . " | {$l['about']} |";
    }
    file_put_contents("$root/Rita/docs/63-ARCHITECTURE-STATUS.md", implode("\n", $md) . "\n");
};
if (isset($opt['status'])) { $writeStatus(); echo "Записан Rita/docs/63-ARCHITECTURE-STATUS.md\n"; exit; }

if (isset($opt['accept'])) {
    // История долга: строка на каждое принятие базы — видно, сколько погашено.
    file_put_contents($historyPath, json_encode(['date' => date('Y-m-d H:i')] + $counts($found), JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND);
    file_put_contents($basePath, json_encode(['about' => 'Нарушения слоёв на момент записи (layers.php --accept). Число может только уменьшаться: исправил — запусти --accept, база сожмётся.', 'date' => date('Y-m-d')] + $found, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");
    $writeStatus();
    printf("База записана: слоёв %d, записей в знания %d, длинных файлов %d, связей под наблюдением %d, слов в коде %d\n", count($found['layer']), count($found['write']), count($found['lines']), count($found['watch']), array_sum($found['words']));
    exit;
}

$base = is_file($basePath) ? json_decode((string)file_get_contents($basePath), true) : ['layer' => [], 'nolayer' => [], 'write' => [], 'lines' => []];
$new = [
    'layer' => array_values(array_diff($found['layer'], $base['layer'])),
    'nolayer' => array_values(array_diff($found['nolayer'], $base['nolayer'] ?? [])),
    'write' => array_values(array_diff($found['write'], $base['write'])),
    'readme' => array_values(array_diff($found['readme'], $base['readme'] ?? [])),
    'lines' => array_filter($found['lines'], fn($n, $f) => $n > ($base['lines'][$f] ?? $cfg['max_lines']), ARRAY_FILTER_USE_BOTH),
    'watch' => array_values(array_diff($found['watch'], $base['watch'] ?? [])),
    'words' => array_filter($found['words'], fn($n, $f) => $n > ($base['words'][$f] ?? 0), ARRAY_FILTER_USE_BOTH),
    'zone' => array_values(array_unique($found['zone'])),  // без базы: нарушение закона зоны — всегда ошибка
];
$fixed = count(array_diff($base['layer'], $found['layer'])) + count(array_diff($base['write'], $found['write'])) + count(array_diff($base['watch'] ?? [], $found['watch']));
if (isset($opt['json'])) { echo json_encode(['new' => $new, 'fixed' => $fixed, 'total' => array_map('count', $found)], JSON_UNESCAPED_UNICODE), "\n"; exit(array_filter($new) ? 1 : 0); }

$say = [
    'layer' => 'зависимость от верхнего слоя (вынеси общее вниз или зови через порт / реестр компетенций)',
    'nolayer' => 'файл вне слоёв (положи в папку зоны или добавь папку в layers.json)',
    'write' => 'запись в таблицы знаний мимо разрешённых модулей (знание — данными Rita/kb или через кандидата)',
    'lines' => "файл длиннее {$cfg['max_lines']} строк растёт (раздели по смыслу)",
    'readme' => 'папка не описана для людей (строка о файле в README.md папки: что он делает)',
    'watch' => 'новая связь из тех, за которыми следим (layers.json → watch: зови через порт или реестр компетенций)',
    'zone' => 'нарушен закон зоны (layers.json → zones), долга по нему нет',
    'words' => 'в коде прибавились русские строки (слова и фразы — в данные: rita_order, rita_construction; было столько-то)',
];
$bad = 0;
foreach ($new as $k => $list) {
    if (!$list) continue;
    echo "✗ {$say[$k]}:\n";
    foreach ($list as $f => $v) {
        echo '  ', is_int($f) ? $v : ($k === 'words' ? "$f — строк со словами $v (было " . ($base['words'][$f] ?? 0) . ')' : "$f — $v строк (было " . ($base['lines'][$f] ?? $cfg['max_lines']) . ')'), "\n";
        $bad++;
    }
}
printf("%s Слои: связей вверх %d (база %d), записей в знания %d (база %d), длинных файлов %d, под наблюдением %d (база %d), слов в коде %d (база %d); исправлено с базы %d%s\n",
    $bad ? '✗' : '✓', count($found['layer']), count($base['layer']), count($found['write']), count($base['write']), count($found['lines']),
    count($found['watch']), count($base['watch'] ?? []), array_sum($found['words']), array_sum($base['words'] ?? []), $fixed,
    $fixed ? ' — запусти --accept, чтобы база сжалась' : '');
exit($bad ? 1 : 0);
