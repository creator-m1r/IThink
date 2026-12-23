<?php
declare(strict_types=1);

ini_set('memory_limit', '1G');   // таблицы проектирования: снимок вырос

/**
 * Кросс-СУБД сверка знаний Риты: совпадение значений, NULL против пустой строки,
 * несовместимость типов, кодировка, порядок строк, пропавшие строки и столбцы.
 * Функциональный сценарий запускается из Rita/tests/rita-mirror-cross-db.test.mjs,
 * потому что исполнителю разрешён только php -l.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorCrossDb.php';
require_once __DIR__ . '/../brain/api/RitaEngine.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-cross-db-' . bin2hex(random_bytes(6));
mkdir($tmp, 0700, true);
register_shutdown_function(static function () use ($tmp): void {
    if (!is_dir($tmp)) return;
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($tmp, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $entry) {
        if ($entry->isDir() && !$entry->isLink()) rmdir($entry->getPathname()); else unlink($entry->getPathname());
    }
    rmdir($tmp);
});

$checks = 0;
$failures = 0;
function check(bool $condition, string $message): void
{
    global $checks, $failures;
    $checks++;
    if ($condition) return;
    $failures++;
    fwrite(STDERR, 'FAIL: ' . $message . "\n");
}
/** @return list<string> */
function codes(array $report): array
{
    return array_map(static fn(array $finding): string => (string)$finding['code'], $report['findings'] ?? []);
}
function tableOf(array $report, string $name): array
{
    foreach ($report['tables'] as $table) if (($table['name'] ?? null) === $name) return $table;
    return [];
}

$spec = [
    'widget' => ['order' => 'ord, name', 'key' => ['ord', 'name']],
    'note' => ['order' => 'id', 'key' => ['id']],
];
$primary = [
    'widget' => [
        ['ord' => '1', 'name' => 'box', 'w' => '1.5', 'enabled' => '1', 'tag' => null, 'ru' => 'Ёлка'],
        ['ord' => '2', 'name' => 'bar', 'w' => '2', 'enabled' => '0', 'tag' => '', 'ru' => 'ель'],
    ],
    'note' => [
        ['id' => '1', 'text' => 'привет'],
    ],
];
$representation = [
    'widget' => [
        ['ord' => 1, 'name' => 'box', 'w' => 1.5, 'enabled' => '1', 'tag' => null, 'ru' => 'Ёлка'],
        ['ord' => 2, 'name' => 'bar', 'w' => 2.0, 'enabled' => '0', 'tag' => '', 'ru' => 'ель'],
    ],
    'note' => [
        ['id' => '1', 'text' => 'привет'],
    ],
];
$compare = new RitaMirrorCrossDb();

// 1. Совпадение значений при разных типах носителей: MySQL отдаёт числа строками,
//    SQLite — числами; NULL остаётся NULL, пустая строка — пустой строкой.
$report = $compare->compare($primary, $representation, $spec, ['primaryLabel' => 'mysql', 'primaryFormat' => 'mysql', 'representationLabel' => 'sqlite', 'representationFormat' => 'sqlite']);
check($report['schemaVersion'] === RitaMirrorCrossDb::SCHEMA, 'схема отчёта');
check($report['status'] === 'match' && $report['reasonCode'] === null, 'значения совпали: статус match');
check($report['counts']['tables'] === 2 && $report['counts']['matchedTables'] === 2, 'две таблицы, обе совпали');
check($report['counts']['cellsCompared'] === 14 && $report['counts']['valuesMatched'] === 14, 'сравнено 14 ячеек, все совпали');
check($report['counts']['valueMismatches'] === 0 && $report['counts']['nullEmpty'] === 0 && $report['counts']['typeIncompatible'] === 0, 'расхождений значений, NULL и типов нет');
check($report['counts']['rowsPrimary'] === 3 && $report['counts']['rowsRepresentation'] === 3, 'по три строки с каждой стороны');
check($report['primary']['format'] === 'mysql' && $report['representation']['format'] === 'sqlite', 'носители названы');
check(tableOf($report, 'widget')['orderVerified'] === true, 'порядок проверен');
check($report['findings'] === [], 'находок нет');

$differentNumber = $representation;
$differentNumber['widget'][0]['w'] = 1.5000000001;
$numberReport = $compare->compare($primary, $differentNumber, $spec);
check($numberReport['counts']['valueMismatches'] === 1, 'малое различие чисел не скрывается допуском');
$largePrimary = $primary;
$largeRepresentation = $representation;
$largePrimary['widget'][0]['w'] = '9007199254740992';
$largeRepresentation['widget'][0]['w'] = '9007199254740993';
$numberReport = $compare->compare($largePrimary, $largeRepresentation, $spec);
check($numberReport['counts']['valueMismatches'] === 1, 'большие целые сравниваются без потери точности');

$invalidFile = $tmp . '/invalid.json';
file_put_contents($invalidFile, '{"tables":{"widget":[{"ord":1},false]}}');
$rejected = false;
try { RitaMirrorCrossDb::tablesFromJsonFile($invalidFile); } catch (RuntimeException) { $rejected = true; }
check($rejected, 'повреждённая строка JSON не пропускается молча');

// 2. NULL и пустая строка — разные факты, а не совпадение.
$nullEmpty = $representation;
$nullEmpty['widget'][1]['tag'] = null; // в первичной базе — пустая строка
$report = $compare->compare($primary, $nullEmpty, $spec);
check($report['status'] === 'mismatch' && $report['reasonCode'] === 'null-empty-difference', 'NULL против пустой строки обнаружен');
check(in_array('null-empty-difference', codes($report), true), 'код находки null-empty-difference');
check($report['counts']['nullEmpty'] === 1 && $report['counts']['valueMismatches'] === 0, 'это не обычное расхождение значений');

$nullValue = $representation;
$nullValue['note'][0]['text'] = null;
$report = $compare->compare($primary, $nullValue, $spec);
check($report['counts']['nullDifference'] === 1, 'NULL против непустого значения отделён от пустой строки');
check(in_array('null-difference', codes($report), true), 'код находки null-difference');

// 3. Несовместимость типов: текст в числовом столбце и список в строковом.
$badType = $representation;
$badType['widget'][0]['w'] = 'abc';
$report = $compare->compare($primary, $badType, $spec);
check($report['status'] === 'incompatible' && $report['reasonCode'] === 'type-incompatible', 'несовместимость типов обнаружена');
check($report['counts']['typeIncompatible'] === 1 && $report['counts']['valueMismatches'] === 0, 'тип не выдан за расхождение значения');
$badFinding = $report['findings'][0] ?? [];
check(($badFinding['expectedType'] ?? null) === 'number' && ($badFinding['column'] ?? null) === 'w', 'названы столбец и ожидаемый тип');
check(($badFinding['representationType'] ?? null) === 'string', 'назван фактический тип представления');

$badArray = $representation;
$badArray['note'][0]['text'] = ['x'];
$report = $compare->compare($primary, $badArray, $spec);
check($report['status'] === 'incompatible' && in_array('type-incompatible', codes($report), true), 'список в строковом столбце — несовместимость');

// 4. Кодировка: недопустимый UTF-8 и разная нормализация Unicode.
$invalidUtf8 = $representation;
$invalidUtf8['widget'][0]['ru'] = "\xC3\x28";
$report = $compare->compare($primary, $invalidUtf8, $spec);
check($report['status'] === 'incompatible' && $report['reasonCode'] === 'encoding-invalid', 'недопустимый UTF-8 обнаружен');
check($report['counts']['encodingInvalid'] === 1, 'счётчик encodingInvalid');
$invalidFinding = $report['findings'][0] ?? [];
check(($invalidFinding['representationUtf8'] ?? null) === false && ($invalidFinding['primaryUtf8'] ?? null) === true, 'сторона с испорченной кодировкой названа');

$nfc = $primary;
$nfc['widget'][0]['ru'] = 'й';
$nfd = $representation;
$nfd['widget'][0]['ru'] = "и\u{0306}"; // «й» в разложенной форме, в первичной базе — целая
$report = $compare->compare($nfc, $nfd, $spec);
$hasNormalizer = class_exists('Normalizer', false);
if ($hasNormalizer) {
    check($report['counts']['encodingNormalization'] === 1 && in_array('encoding-normalization', codes($report), true), 'разная нормализация Unicode обнаружена');
    check($report['status'] === 'mismatch' && $report['counts']['valueMismatches'] === 0, 'нормализация не выдана за расхождение значения');
} else {
    check($report['counts']['valueMismatches'] === 1, 'без intl различие форм честно показано как расхождение значений');
}

$spaces = $representation;
$spaces['widget'][0]['ru'] = ' Ёлка ';
$report = $compare->compare($primary, $spaces, $spec);
check($report['counts']['whitespaceDifference'] === 1 && in_array('whitespace-difference', codes($report), true), 'различие в краевых пробелах обнаружено');

// 5. Порядок строк: тот же набор, другой порядок.
$reordered = $representation;
$reordered['widget'] = [$representation['widget'][1], $representation['widget'][0]];
$report = $compare->compare($primary, $reordered, $spec);
check($report['status'] === 'mismatch' && $report['reasonCode'] === 'order-mismatch', 'другой порядок строк обнаружен');
check($report['counts']['orderMismatches'] === 1 && $report['counts']['valueMismatches'] === 0, 'порядок отделён от значений');
$orderFinding = $report['findings'][0] ?? [];
check(($orderFinding['position'] ?? null) === 0, 'названа позиция первого расхождения порядка');
check(tableOf($report, 'widget')['orderVerified'] === true, 'порядок был проверен');

$duplicate = $representation;
$duplicate['widget'] = [$representation['widget'][0], $representation['widget'][0]];
$report = $compare->compare($primary, $duplicate, $spec);
check($report['counts']['rowKeyDuplicate'] === 1 && $report['counts']['orderAmbiguous'] === 1, 'одинаковые ключи делают порядок неоднозначным');
check(in_array('row-key-duplicate', codes($report), true) && in_array('order-ambiguous', codes($report), true), 'неоднозначность не выдана за проверенный порядок');

// 6. Пропавшие и лишние строки и столбцы.
$missingRow = $representation;
$missingRow['widget'] = [$representation['widget'][0]];
$report = $compare->compare($primary, $missingRow, $spec);
check($report['counts']['rowsMissing'] === 1 && in_array('row-missing', codes($report), true), 'пропавшая строка обнаружена');
check($report['counts']['cellsCompared'] === 8 && $report['counts']['valuesMatched'] === 8, 'отсутствующая строка не сравнивается как значение');

$extraRow = $representation;
$extraRow['widget'][] = ['ord' => 3, 'name' => 'baz', 'w' => 3, 'enabled' => '1', 'tag' => null, 'ru' => 'осина'];
$report = $compare->compare($primary, $extraRow, $spec);
check($report['counts']['rowsExtra'] === 1 && in_array('row-extra', codes($report), true), 'лишняя строка обнаружена');

$missingColumn = $representation;
foreach ($missingColumn['widget'] as &$row) unset($row['ru']);
unset($row);
$report = $compare->compare($primary, $missingColumn, $spec);
check($report['counts']['columnMissing'] === 1 && in_array('column-missing', codes($report), true), 'пропавший столбец обнаружен');
check($report['counts']['cellsCompared'] === 12, 'пропавший столбец не считается совпавшим');

$extraColumn = $representation;
foreach ($extraColumn['widget'] as &$row) $row['extra'] = 'новое';
unset($row);
$report = $compare->compare($primary, $extraColumn, $spec);
check($report['counts']['columnExtra'] === 1 && in_array('column-extra', codes($report), true), 'лишний столбец обнаружен');

$missingTable = $representation;
unset($missingTable['note']);
$report = $compare->compare($primary, $missingTable, $spec);
check($report['status'] === 'mismatch' && $report['reasonCode'] === 'table-missing', 'пропавшая таблица обнаружена');
check($report['counts']['tablesMissing'] === 1, 'счётчик пропавших таблиц');

$unknownTable = $representation;
$unknownTable['mystery'] = [['id' => 1]];
$report = $compare->compare($primary, $unknownTable, $spec);
check($report['counts']['tablesUnknown'] === 1 && $report['reasonCode'] === 'table-unknown', 'неизвестная таблица обнаружена');

// 7. Отчёт не содержит значений (кроме ключей) и путей; повтор детерминирован.
$secret = $primary;
$secret['note'][0]['text'] = 'секрет-123';
$secretReport = $compare->compare($secret, $representation, $spec);
$serialized = json_encode($secretReport, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check(is_string($serialized) && !str_contains($serialized, 'секрет-123'), 'значения строк в отчёт не попадают');
check(is_string($serialized) && !str_contains($serialized, $tmp), 'абсолютных путей в отчёте нет');
$first = json_encode($compare->compare($primary, $representation, $spec), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$second = json_encode($compare->compare($primary, $representation, $spec), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check($first === $second, 'повтор даёт тот же отчёт');

// 8. Недоступность одной стороны не выдаётся за совпадение.
$unavailable = RitaMirrorCrossDb::unavailable('representation-missing', ['primaryLabel' => 'mysql', 'representationLabel' => 'kb.json']);
check($unavailable['status'] === 'unavailable' && $unavailable['reasonCode'] === 'representation-missing', 'недоступность представления');
check($unavailable['counts']['tables'] === 0 && $unavailable['tables'] === [], 'недоступность без таблиц и находок');

// 9. Числовые столбцы сверки совпадают с константой сервиса — знание не дублируется вслепую.
$numeric = (new ReflectionClassConstant(RitaEngine::class, 'NUMERIC'))->getValue();
check($numeric === RitaMirrorCrossDb::NUMERIC, 'список числовых столбцов совпадает с RitaEngine::NUMERIC');

// 10. Чтение с обеих сторон: первичная SQLite и JSON-снимок.
$sqlFiles = glob(__DIR__ . '/../../Rita/kb/*.sql') ?: [];
sort($sqlFiles);
$pdo = new PDO('sqlite:' . $tmp . '/primary.sqlite', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec('PRAGMA busy_timeout=5000');
foreach ($sqlFiles as $file) {
    foreach (RitaEngine::statements((string)file_get_contents($file)) as $statement) $pdo->exec($statement);
}
$kbSpec = RitaMirrorCrossDb::ritaKnowledgeSpec();
check(count($kbSpec) === 66, 'спецификация знаний: 66 таблиц');
$primaryTables = RitaMirrorCrossDb::tablesFromPdo($pdo, $kbSpec);
check(count($primaryTables) === 66, 'из первичной базы прочитаны все 66 таблиц');
$meta = [];
$kbFile = __DIR__ . '/../../Rita/snapshot/kb.json';
$representationTables = RitaMirrorCrossDb::tablesFromJsonFile($kbFile, $meta);
check(count($representationTables) === 66, 'из JSON-снимка прочитаны все 66 таблиц');
check(($meta['format'] ?? null) === 'rita-kb/1' && is_string($meta['version'] ?? null), 'формат снимка назван');
$kbReport = $compare->compare($primaryTables, $representationTables, $kbSpec, ['primaryLabel' => 'mysql', 'primaryFormat' => 'sqlite-в-тесте', 'representationLabel' => 'kb.json', 'representationFormat' => $meta['format']]);
check($kbReport['status'] === 'match' && $kbReport['reasonCode'] === null, 'живая база и снимок знаний совпали');
check($kbReport['counts']['matchedTables'] === 66 && $kbReport['counts']['mismatchedTables'] === 0, 'все таблицы совпали');
check($kbReport['counts']['cellsCompared'] >= 2000, 'сверено больше двух тысяч ячеек');
check($kbReport['counts']['rowsPrimary'] === $kbReport['counts']['rowsRepresentation'], 'число строк совпало');
check($kbReport['counts']['rowsPrimary'] >= 2900, 'в базе знаний не меньше 2900 строк');
check($kbReport['counts']['typeIncompatible'] === 0 && $kbReport['counts']['encodingInvalid'] === 0, 'типы и кодировка совместимы');

$sqliteTables = RitaMirrorCrossDb::tablesFromSqlite($tmp . '/primary.sqlite', $kbSpec);
$sqliteReport = $compare->compare($sqliteTables, $representationTables, $kbSpec);
check($sqliteReport['status'] === 'match', 'SQLite-представление и снимок совпали');

// 11. Повреждение снимка видно тем же путём: NULL вместо пустой строки, текст вместо числа.
$broken = $representationTables;
$broken['type_fit'][0]['w'] = 'много';
$brokenReport = $compare->compare($primaryTables, $broken, $kbSpec);
check($brokenReport['status'] === 'incompatible' && $brokenReport['reasonCode'] === 'type-incompatible', 'порча числового столбца в снимке обнаружена');
check($brokenReport['counts']['typeIncompatible'] === 1, 'одна несовместимость типа');

$emptyBroken = $representationTables;
$foundEmpty = false;
foreach ($emptyBroken as $table => $rows) {
    // Ключевые столбцы задают строку: их NULL сделал бы строку «пропавшей», а не пустой. Игнорируемые не сравниваются.
    $identity = $kbSpec[$table]['key'] ?? [];
    $ignored = $kbSpec[$table]['ignoreKeys'] ?? [];
    foreach ($rows as $i => $row) {
        foreach ($row as $column => $value) {
            if (in_array($column, $identity, true) || in_array($column, $ignored, true)) continue;
            if ($value === '') {
                $emptyBroken[$table][$i][$column] = null;
                $foundEmpty = true;
                break 3;
            }
        }
    }
}
if ($foundEmpty) {
    $emptyReport = $compare->compare($primaryTables, $emptyBroken, $kbSpec);
    check($emptyReport['counts']['nullEmpty'] >= 1 && in_array('null-empty-difference', codes($emptyReport), true), 'NULL вместо пустой строки в снимке обнаружен');
}

$reorderedTables = $representationTables;
$reorderedTables['type_fit'] = array_reverse($reorderedTables['type_fit']);
$reorderedReport = $compare->compare($primaryTables, $reorderedTables, $kbSpec);
check($reorderedReport['counts']['orderMismatches'] === 1, 'другой порядок строк в снимке обнаружен');

echo 'PASS: ' . $checks . "\n";
if ($failures > 0) {
    fwrite(STDERR, 'FAILURES: ' . $failures . "\n");
    exit(1);
}
