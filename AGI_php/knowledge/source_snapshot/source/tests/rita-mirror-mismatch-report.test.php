<?php
declare(strict_types=1);

/**
 * Функциональная проверка разбора расхождений зеркала Риты: одно расхождение на уровне
 * записи, несколько расхождений сразу, отсутствие данных (нет каталога, нет предыдущей
 * ревизии, совпадение) и нераскрытие значений payload. Запускается из
 * Rita/tests/rita-mirror-mismatch-report.test.mjs.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSetTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorScheduleTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorMismatchReport.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-diff-' . bin2hex(random_bytes(6));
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
/** @param mixed $value */
function writeObject(string $root, string $epoch, string $sequence, string $id, $value): void
{
    file_put_contents($root . '/revisions/' . $epoch . '/' . $sequence . '/objects/' . $id, json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
}
function objectReport(array $report, string $id): ?array
{
    foreach ($report['objects'] as $object) if (($object['id'] ?? null) === $id) return $object;
    return null;
}

// 1. Одно расхождение: изменилась одна запись, пропала другая.
$oneRoot = $tmp . '/one';
$one = new RitaMirrorSetTarget($oneRoot, 'rita-server', 'server-memory', 'epoch-1');
$v0 = [
    'format' => 'rita-kb/1',
    'table.learned' => [
        ['k' => 'alpha', 'v' => 'старое-значение-А'],
        ['k' => 'beta', 'v' => 'секрет-значение-Б'],
        ['k' => 'gamma', 'v' => 'секрет-значение-Г'],
    ],
];
$v1 = [
    'format' => 'rita-kb/1',
    'table.learned' => [
        ['k' => 'alpha', 'v' => 'новое-значение-А'],
        ['k' => 'beta', 'v' => 'секрет-значение-Б'],
        ['k' => 'gamma', 'v' => 'секрет-значение-Г'],
    ],
];
$one->replicate($v0, 1700000000, 'v0');
$second = $one->replicate($v1, 1700000100, 'v1');
check($second['sequence'] === '2', 'вторая ревизия опубликована');
writeObject($oneRoot, 'epoch-1', '2', 'table.learned', [
    ['k' => 'alpha', 'v' => 'подмена-значение-А'],
    ['k' => 'beta', 'v' => 'секрет-значение-Б'],
]);
$learnedFile = $oneRoot . '/revisions/epoch-1/2/objects/table.learned';
touch($learnedFile, 1700000200);
$verified = $one->verify(['mode' => 'full']);
check($verified['result'] === 'mismatch' && $verified['reasonCode'] === 'payload-hash-mismatch', 'порча одного объекта найдена сверкой');
$report = (new RitaMirrorMismatchReport($oneRoot))->fromVerification($verified, 1700000300);
check($report['schemaVersion'] === 'rita-mirror-diff/1', 'схема разбора');
check($report['result'] === 'mismatch' && $report['dataAvailable'] === true, 'разбор: mismatch, данные доступны');
check($report['source']['id'] === 'rita-server' && $report['source']['version'] === 'v1', 'источник и версия текущей ревизии');
check($report['revision']['epoch'] === 'epoch-1' && $report['revision']['sequence'] === '2', 'номер текущей ревизии');
check($report['revision']['timestamp'] === '2023-11-14T22:15:00.000Z', 'время текущей ревизии из manifest');
check($report['counts']['objects'] === 1 && $report['counts']['changedObjects'] === 1, 'ровно одно расходящееся объектное расхождение');
$object = objectReport($report, 'table.learned');
check($object !== null, 'в разборе назван объект table.learned');
check($object['reasonCode'] === 'payload-hash-mismatch', 'причина расхождения объекта');
check($object['expected']['hash'] !== $object['actual']['hash'], 'ожидаемый и фактический hash различаются');
check($object['actual']['modifiedAtUnix'] === 1700000200 && $object['actual']['modifiedAt'] === '2023-11-14T22:16:40Z', 'время изменения файла');
check($object['baseline'] !== null && $object['baseline']['revision']['sequence'] === '1', 'эталон сравнения — предыдущая ревизия 1');
check($object['baseline']['source']['version'] === 'v0' && $object['baseline']['timestamp'] === '2023-11-14T22:13:20.000Z', 'версия и время предыдущей ревизии');
check($object['records']['available'] === true, 'разбор записей доступен');
check($object['records']['baselineCount'] === 3 && $object['records']['actualCount'] === 2, 'число записей в обеих версиях');
check($object['records']['changed'] === ['#0'], 'изменена запись #0');
check($object['records']['removed'] === ['#2'], 'пропала запись #2');
check($object['records']['added'] === [], 'добавленных записей нет');
check($object['records']['changedCount'] === 1 && $object['records']['removedCount'] === 1, 'счётчики записей');
$json = json_encode($report, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check(strpos($json, 'секрет-значение-Б') === false && strpos($json, 'подмена-значение-А') === false, 'значения записей не раскрываются');
check(strpos($json, $tmp) === false, 'абсолютные пути не раскрываются');

// 2. Множественное расхождение: два объекта, разные виды изменений.
$manyRoot = $tmp . '/many';
$many = new RitaMirrorSetTarget($manyRoot, 'rita-server', 'server-memory', 'epoch-1');
$many->replicate([
    'obj-a' => [['n' => 0], ['n' => 1]],
    'obj-b' => [['n' => 0], ['n' => 1], ['n' => 2]],
    'obj-c' => [['n' => 0]],
], 1700001000, 'v0');
$many->replicate([
    'obj-a' => [['n' => 0], ['n' => 1], ['n' => 2]],
    'obj-b' => [['n' => 0], ['n' => 1]],
    'obj-c' => [['n' => 0]],
], 1700001100, 'v1');
writeObject($manyRoot, 'epoch-1', '2', 'obj-a', [['n' => 99], ['n' => 1], ['n' => 2]]);
writeObject($manyRoot, 'epoch-1', '2', 'obj-b', [['n' => 0], ['n' => 99]]);
$manyVerified = $many->verify(['mode' => 'full']);
check($manyVerified['result'] === 'mismatch' && count($manyVerified['mismatches']) === 2, 'сверка нашла два расхождения');
$manyReport = (new RitaMirrorMismatchReport($manyRoot))->fromVerification($manyVerified, 1700001200);
check($manyReport['counts']['objects'] === 2 && $manyReport['counts']['changedObjects'] === 2, 'разбор перечисляет два объекта');
check($manyReport['counts']['recordsChanged'] === 2, 'изменены две записи суммарно');
check($manyReport['counts']['recordsRemoved'] === 1 && $manyReport['counts']['recordsAdded'] === 1, 'одна запись пропала, одна добавилась');
$objA = objectReport($manyReport, 'obj-a');
$objB = objectReport($manyReport, 'obj-b');
check($objA['records']['changed'] === ['#0'] && $objA['records']['added'] === ['#2'], 'obj-a: изменена запись #0, добавлена #2');
check($objB['records']['changed'] === ['#1'] && $objB['records']['removed'] === ['#2'], 'obj-b: изменена #1, пропала #2');
check(objectReport($manyReport, 'obj-c') === null, 'неповреждённый объект в разбор не попадает');

// 3. Отсутствие данных: нет каталога цели.
$missing = (new RitaMirrorSampledVerify())->verify($tmp . '/absent', ['mode' => 'full']);
$missingReport = (new RitaMirrorMismatchReport($tmp . '/absent'))->fromVerification($missing, 1700002000);
check($missingReport['result'] === 'unavailable' && $missingReport['reasonCode'] === 'root-unavailable', 'нет каталога: unavailable / root-unavailable');
check($missingReport['dataAvailable'] === false && $missingReport['objects'] === [], 'нет данных: объектов нет');
check($missingReport['counts']['objects'] === 0, 'счётчик объектов нулевой');
$emptyReport = (new RitaMirrorMismatchReport($tmp . '/absent'))->fromVerification([], 1700002001);
check($emptyReport['result'] === 'no-data' && $emptyReport['objects'] === [], 'пустой результат сверки: no-data');

// 4. Отсутствие данных для сравнения: первая ревизия без предыдущей.
$firstRoot = $tmp . '/first';
$first = new RitaMirrorSetTarget($firstRoot, 'rita-server', 'server-memory', 'epoch-1');
$first->replicate(['only' => [['n' => 0], ['n' => 1]]], 1700003000, 'v0');
writeObject($firstRoot, 'epoch-1', '1', 'only', [['n' => 0], ['n' => 99]]);
$firstVerified = $first->verify(['mode' => 'full']);
$firstReport = (new RitaMirrorMismatchReport($firstRoot))->fromVerification($firstVerified, 1700003100);
$firstObject = objectReport($firstReport, 'only');
check($firstObject !== null && $firstObject['baseline'] === null, 'предыдущей ревизии нет — baseline пуст');
check($firstObject['records']['available'] === false && $firstObject['records']['reason'] === 'no-baseline', 'без предыдущей ревизии записи не сравниваются');
check($firstObject['expected'] !== null && $firstObject['actual'] !== null, 'объектный уровень известен и без предыдущей ревизии');

// 5. Совпадение: разбирать нечего, но данные ревизии видны.
$okRoot = $tmp . '/ok';
$ok = new RitaMirrorSetTarget($okRoot, 'rita-server', 'server-memory', 'epoch-1');
$ok->replicate(['obj' => [['n' => 1]]], 1700004000, 'v0');
$okReport = (new RitaMirrorMismatchReport($okRoot))->fromVerification($ok->verify(['mode' => 'full']), 1700004100);
check($okReport['result'] === 'match' && $okReport['dataAvailable'] === true, 'совпадение: match, данные доступны');
check($okReport['objects'] === [] && $okReport['counts']['objects'] === 0, 'при совпадении расхождений нет');
check($okReport['source']['version'] === 'v0' && $okReport['revision']['sequence'] === '1', 'при совпадении видны источник и ревизия');

// 6. Пропавший объект: ожидание есть, факта нет.
$goneRoot = $tmp . '/gone';
$gone = new RitaMirrorSetTarget($goneRoot, 'rita-server', 'server-memory', 'epoch-1');
$gone->replicate(['obj-x' => [['n' => 1]], 'obj-y' => [['n' => 2]]], 1700005000, 'v0');
$gone->replicate(['obj-x' => [['n' => 1]], 'obj-y' => [['n' => 3]]], 1700005050, 'v1');
unlink($goneRoot . '/revisions/epoch-1/2/objects/obj-x');
$goneReport = (new RitaMirrorMismatchReport($goneRoot))->fromVerification($gone->verify(['mode' => 'full']), 1700005100);
$goneObject = objectReport($goneReport, 'obj-x');
check($goneObject !== null && $goneObject['reasonCode'] === 'object-missing', 'пропавший объект: object-missing');
check($goneObject['actual'] === null && $goneObject['expected'] !== null, 'у пропавшего объекта есть ожидание и нет факта');
check($goneObject['records']['reason'] === 'object-missing', 'записи пропавшего объекта не разбираются');
check($goneReport['counts']['missingObjects'] === 1 && $goneReport['counts']['changedObjects'] === 0, 'пропавший объект учтён отдельно');

// 7. Одиночный manifest этапа 21 разбирается тем же путём.
$singleRoot = $tmp . '/single';
$single = new RitaMirrorScheduleTarget($singleRoot, 'rita-server', 'server-memory', 'epoch-1');
$single->replicate(['snapshot' => [['n' => 0], ['n' => 1]]], 1700006000, 'v0');
writeObject($singleRoot, 'epoch-1', '1', 'snapshot', [['n' => 0], ['n' => 99]]);
$singleReport = (new RitaMirrorMismatchReport($singleRoot))->fromVerification(
    (new RitaMirrorSampledVerify())->verify($singleRoot, ['mode' => 'full']),
    1700006100
);
check($singleReport['result'] === 'mismatch' && ($singleReport['objects'][0]['id'] ?? null) === 'snapshot', 'одиночная цель разбирается');
check($singleReport['objects'][0]['records']['reason'] === 'no-baseline', 'у одиночной цели одна ревизия — нет базы сравнения');

if ($failures > 0) {
    fwrite(STDERR, 'FAILED: ' . $failures . ' из ' . $checks . "\n");
    exit(1);
}
echo 'PASS: ' . $checks . "\n";
exit(0);
