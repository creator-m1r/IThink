<?php
declare(strict_types=1);

/**
 * Функциональная проверка политики хранения зеркала Риты: переполнение по числу,
 * ротация по сроку, защита текущей/самой новой/последней проверенной копии и отказ
 * удалить единственную исправную ревизию. Проверяются настоящие каталоги ревизий и
 * полная сверка после ротации.
 * Запускается из Rita/tests/rita-mirror-retention.test.mjs.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorScheduleTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSetTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorJournal.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorPointRestore.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorRetention.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-retention-' . bin2hex(random_bytes(6));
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
function state(string $root): array
{
    $row = json_decode((string)file_get_contents($root . '/current.json'), true);
    return is_array($row) ? $row : [];
}
function fullVerify(string $root): array
{
    return (new RitaMirrorSampledVerify())->verify($root, ['mode' => 'full']);
}
function sequences(array $rows): array
{
    $out = array_map(static fn(array $row): string => (string)$row['sequence'], $rows);
    sort($out, SORT_STRING);
    return $out;
}
function revisionExists(string $root, string $epoch, string $sequence): bool
{
    return is_dir($root . '/revisions/' . $epoch . '/' . $sequence);
}
function makeTarget(string $root): RitaMirrorSetTarget
{
    return new RitaMirrorSetTarget($root, 'test-source', 'knowledge', 'epoch-a');
}

// 1. Переполнение по числу: пять ревизий, хранить три.
$overflow = $tmp . '/overflow';
$set = makeTarget($overflow);
for ($i = 1; $i <= 5; $i++) {
    $set->replicate(['obj-a' => ['n' => $i]], 1700000000 + $i * 100, 'v' . $i);
}
$dry = (new RitaMirrorRetention($overflow))->run([
    'maxCount' => 3,
    'maxAgeSeconds' => 0,
    'minGood' => 1,
    'now' => 1700010000,
    'dryRun' => true,
]);
check($dry['status'] === 'planned' && $dry['ok'] === true, 'сухой прогон показывает план ротации');
check($dry['policy']['maxCount'] === 3 && $dry['policy']['maxAgeSeconds'] === 0 && $dry['policy']['dryRun'] === true, 'политика отражена в отчёте');
check(sequences($dry['delete']) === ['1', '2'], 'при переполнении к удалению — две старейшие ревизии');
check($dry['deleted'] === [] && $dry['counts']['deleted'] === 0, 'сухой прогон ничего не удаляет');
check($dry['lastVerified']['sequence'] === '5', 'последняя проверенная — самая новая ревизия');
check(revisionExists($overflow, 'epoch-a', '1') && revisionExists($overflow, 'epoch-a', '2'), 'сухой прогон сохранил старые ревизии на диске');

$rotated = (new RitaMirrorRetention($overflow))->run([
    'maxCount' => 3,
    'maxAgeSeconds' => 0,
    'minGood' => 1,
    'now' => 1700010000,
]);
check($rotated['status'] === 'rotated' && $rotated['ok'] === true, 'ротация по числу выполнена');
check(sequences($rotated['deleted']) === ['1', '2'], 'удалены ревизии 1 и 2');
check($rotated['counts'] === ['revisions' => 5, 'verified' => 5, 'eligible' => 2, 'delete' => 2, 'deleted' => 2, 'protected' => 0], 'счётчики переполнения совпадают с ручным расчётом');
check(!revisionExists($overflow, 'epoch-a', '1') && !revisionExists($overflow, 'epoch-a', '2'), 'старые каталоги ревизий удалены');
check(revisionExists($overflow, 'epoch-a', '3') && revisionExists($overflow, 'epoch-a', '4') && revisionExists($overflow, 'epoch-a', '5'), 'три новых ревизии остались');
check(state($overflow)['sequence'] === '5', 'текущая ревизия не изменилась');
check(fullVerify($overflow)['result'] === 'match' && fullVerify($overflow)['sequence'] === '5', 'полная сверка после ротации успешна');
$journal = (new RitaMirrorJournal($overflow))->timeline();
check($journal['count'] === 5, 'журнал сохраняет историю всех пяти ревизий');
check($journal['entries'][0]['available'] === false && $journal['entries'][1]['available'] === false, 'удалённые ревизии в журнале помечены недоступными');
check($journal['entries'][2]['available'] === true && $journal['entries'][4]['available'] === true, 'оставшиеся ревизии в журнале доступны');
$overflowJson = json_encode($rotated, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check(!str_contains($overflowJson, $tmp), 'в отчёте ротации нет абсолютных путей');
check(!str_contains($overflowJson, 'obj-a') && !str_contains($overflowJson, '"n"'), 'в отчёте ротации нет идентификаторов и значений payload');

// 2. Ротация по сроку: хранить не дольше 200 секунд, число не ограничено.
$age = $tmp . '/age';
$set = makeTarget($age);
for ($i = 1; $i <= 5; $i++) {
    $set->replicate(['obj-a' => ['n' => $i]], 1700100000 + $i * 100, 'v' . $i);
}
$aged = (new RitaMirrorRetention($age))->run([
    'maxCount' => 0,
    'maxAgeSeconds' => 200,
    'minGood' => 1,
    'now' => 1700100500,
]);
check($aged['status'] === 'rotated' && sequences($aged['deleted']) === ['1', '2'], 'по сроку удалены только ревизии старше 200 секунд');
check($aged['counts']['eligible'] === 2 && $aged['counts']['verified'] === 5, 'возраст посчитан от моментов ревизий');
check(revisionExists($age, 'epoch-a', '3') && revisionExists($age, 'epoch-a', '4') && revisionExists($age, 'epoch-a', '5'), 'ревизии в пределах срока остались');
check(!revisionExists($age, 'epoch-a', '1') && !revisionExists($age, 'epoch-a', '2'), 'ревизии вне срока удалены');
check(fullVerify($age)['result'] === 'match', 'цель после ротации по сроку цела');

// 3. Отказ удалить единственную исправную копию: новая ревизия испорчена.
$only = $tmp . '/only-good';
$set = makeTarget($only);
$set->replicate(['obj-a' => ['n' => 1]], 1700200100, 'v1');
$set->replicate(['obj-a' => ['n' => 2]], 1700200200, 'v2');
file_put_contents($only . '/revisions/epoch-a/2/objects/obj-a', 'x', FILE_APPEND);
$refused = (new RitaMirrorRetention($only))->run([
    'maxCount' => 1,
    'maxAgeSeconds' => 0,
    'minGood' => 1,
    'now' => 1700210000,
]);
check($refused['status'] === 'refused' && $refused['ok'] === true, 'ротация отказалась удалять единственную исправную копию');
check($refused['deleted'] === [] && $refused['counts']['deleted'] === 0, 'ни одна ревизия не удалена');
check(sequences($refused['delete']) === [], 'к удалению ничего не осталось');
check($refused['counts']['verified'] === 1 && $refused['counts']['eligible'] === 1, 'исправная ревизия одна и она вышла за предел числа');
check(count($refused['protected']) === 1 && $refused['protected'][0]['sequence'] === '1' && $refused['protected'][0]['reasonCode'] === 'only-good', 'единственная исправная копия защищена с причиной only-good');
check(revisionExists($only, 'epoch-a', '1') && revisionExists($only, 'epoch-a', '2'), 'обе ревизии сохранены на диске');
check(state($only)['sequence'] === '2', 'текущая испорченная ревизия не переключена автоматически');
$timeline = (new RitaMirrorJournal($only))->timeline();
$goodEntry = null;
foreach ($timeline['entries'] as $entry) if ((string)$entry['sequence'] === '1') $goodEntry = $entry;
$goodVerify = (new RitaMirrorPointRestore($only))->verifyRevision($goodEntry);
check($goodVerify['result'] === 'match', 'защищённая копия по-прежнему проходит полную сверку');
check(fullVerify($only)['result'] === 'mismatch', 'испорченная текущая ревизия не «вылечена» ротацией');

// 4. Защита последней проверенной копии: удаляется более старая исправная.
$last = $tmp . '/last-verified';
$set = makeTarget($last);
$set->replicate(['obj-a' => ['n' => 1]], 1700300100, 'v1');
$set->replicate(['obj-a' => ['n' => 2]], 1700300200, 'v2');
$set->replicate(['obj-a' => ['n' => 3]], 1700300300, 'v3');
file_put_contents($last . '/revisions/epoch-a/3/objects/obj-a', 'x', FILE_APPEND);
$lastRotated = (new RitaMirrorRetention($last))->run([
    'maxCount' => 1,
    'maxAgeSeconds' => 0,
    'minGood' => 0,
    'now' => 1700310000,
]);
check($lastRotated['status'] === 'rotated' && sequences($lastRotated['deleted']) === ['1'], 'удалена только более старая исправная ревизия');
check($lastRotated['lastVerified']['sequence'] === '2', 'последняя проверенная копия — ревизия 2');
check(in_array('last-verified', array_column($lastRotated['protected'], 'reasonCode'), true), 'ревизия 2 защищена как last-verified');
check(revisionExists($last, 'epoch-a', '2'), 'последняя проверенная копия осталась на диске');
check(!revisionExists($last, 'epoch-a', '1') && revisionExists($last, 'epoch-a', '3'), 'старая удалена, испорченная текущая сохранена');

// 5. Отказ только по причине last-verified.
$lastOnly = $tmp . '/last-only';
$set = makeTarget($lastOnly);
$set->replicate(['obj-a' => ['n' => 1]], 1700400100, 'v1');
$set->replicate(['obj-a' => ['n' => 2]], 1700400200, 'v2');
file_put_contents($lastOnly . '/revisions/epoch-a/2/objects/obj-a', 'x', FILE_APPEND);
$lastRefused = (new RitaMirrorRetention($lastOnly))->run([
    'maxCount' => 1,
    'maxAgeSeconds' => 0,
    'minGood' => 0,
    'now' => 1700410000,
]);
check($lastRefused['status'] === 'refused' && $lastRefused['deleted'] === [], 'последняя проверенная копия не удаляется даже при minGood=0');
check($lastRefused['protected'][0]['sequence'] === '1' && $lastRefused['protected'][0]['reasonCode'] === 'last-verified', 'причина отказа — last-verified');
check(revisionExists($lastOnly, 'epoch-a', '1'), 'единственная исправная копия осталась');

// 6. Испорченная ревизия вне пределов сохраняется как доказательство.
$corrupt = $tmp . '/corrupt-preserved';
$set = makeTarget($corrupt);
$set->replicate(['obj-a' => ['n' => 1]], 1700500100, 'v1');
$set->replicate(['obj-a' => ['n' => 2]], 1700500200, 'v2');
$set->replicate(['obj-a' => ['n' => 3]], 1700500300, 'v3');
file_put_contents($corrupt . '/revisions/epoch-a/2/objects/obj-a', 'x', FILE_APPEND);
$preserved = (new RitaMirrorRetention($corrupt))->run([
    'maxCount' => 1,
    'maxAgeSeconds' => 0,
    'minGood' => 0,
    'now' => 1700510000,
]);
check(sequences($preserved['deleted']) === ['1'], 'исправная старая ревизия удалена');
check(revisionExists($corrupt, 'epoch-a', '2'), 'испорченная ревизия сохранена');
check(in_array(['epoch' => 'epoch-a', 'sequence' => '2', 'reasonCode' => 'unverified'], $preserved['protected'], true), 'испорченная ревизия помечена unverified');
check(!revisionExists($corrupt, 'epoch-a', '1') && revisionExists($corrupt, 'epoch-a', '3'), 'текущая и испорченная ревизии не тронуты');

// 7. Оба предела отключены — ничего не удаляется.
$off = $tmp . '/limits-off';
$set = makeTarget($off);
for ($i = 1; $i <= 3; $i++) $set->replicate(['obj-a' => ['n' => $i]], 1700600000 + $i * 100, 'v' . $i);
$none = (new RitaMirrorRetention($off))->run(['maxCount' => 0, 'maxAgeSeconds' => 0, 'now' => 1800000000]);
check($none['status'] === 'nothing-to-delete' && $none['deleted'] === [] && $none['delete'] === [], 'без действующих пределов ротация ничего не делает');
check(revisionExists($off, 'epoch-a', '1') && revisionExists($off, 'epoch-a', '3'), 'все ревизии сохранены');

// 8. Политика из окружения включается только явно.
putenv('MIR_RITA_MIRROR_RETAIN');
putenv('MIR_RITA_MIRROR_RETAIN_COUNT');
putenv('MIR_RITA_MIRROR_RETAIN_DAYS');
putenv('MIR_RITA_MIRROR_RETAIN_MIN_GOOD');
check(RitaMirrorRetention::policyFromEnv() === null, 'без переменных окружения хранение не включается автоматически');
putenv('MIR_RITA_MIRROR_RETAIN=1');
putenv('MIR_RITA_MIRROR_RETAIN_COUNT=4');
putenv('MIR_RITA_MIRROR_RETAIN_DAYS=2');
putenv('MIR_RITA_MIRROR_RETAIN_MIN_GOOD=2');
$envPolicy = RitaMirrorRetention::policyFromEnv();
check($envPolicy === ['maxCount' => 4, 'maxAgeSeconds' => 172800, 'minGood' => 2], 'политика из окружения переведена в число и секунды');
putenv('MIR_RITA_MIRROR_RETAIN');
putenv('MIR_RITA_MIRROR_RETAIN_COUNT');
putenv('MIR_RITA_MIRROR_RETAIN_DAYS');
putenv('MIR_RITA_MIRROR_RETAIN_MIN_GOOD');

if ($failures > 0) {
    fwrite(STDERR, 'FAILED: ' . $failures . ' из ' . $checks . "\n");
    exit(1);
}
echo 'PASS: ' . $checks . "\n";
exit(0);
