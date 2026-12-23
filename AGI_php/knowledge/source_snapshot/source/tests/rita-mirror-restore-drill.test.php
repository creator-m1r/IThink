<?php
declare(strict_types=1);

/**
 * Функциональная проверка учений по восстановлению зеркала Риты: успешное учение на
 * изолированной копии, испорченный архив, безопасность повтора и неизменность живой
 * цели. Запускается из Rita/tests/rita-mirror-restore-drill.test.mjs.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorScheduleTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSetTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorQuorum.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorRestoreDrill.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-drill-' . bin2hex(random_bytes(6));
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
function objects(int $count): array
{
    $out = [];
    for ($i = 0; $i < $count; $i++) $out[sprintf('obj-%02d', $i)] = ['n' => $i, 'text' => 'значение ' . $i];
    return $out;
}
function drillDirs(string $base): array
{
    $out = [];
    foreach (is_dir($base) ? (scandir($base) ?: []) : [] as $name) {
        if (str_starts_with($name, RitaMirrorRestoreDrill::DIR_PREFIX)) $out[] = $name;
    }
    return $out;
}
function removePath(string $path): void
{
    if (!is_dir($path)) return;
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $entry) {
        if ($entry->isDir() && !$entry->isLink()) rmdir($entry->getPathname()); else unlink($entry->getPathname());
    }
    rmdir($path);
}

$sourceRoot = $tmp . '/source';
$set = new RitaMirrorSetTarget($sourceRoot, 'test-source', 'knowledge', 'epoch-a');
$created = $set->replicate(objects(12), 1700000000, 'v1');
$currentBefore = file_get_contents($sourceRoot . '/current.json');
$sourceBefore = (new RitaMirrorSampledVerify())->verify($sourceRoot, ['mode' => 'full']);
$base = $tmp . '/drills';

// 1. Успешное учение: копия перенесена, сверена и удалена; живая цель не изменилась.
$drill = new RitaMirrorRestoreDrill($sourceRoot, $base);
$report = $drill->run(['now' => 1700000100]);
check($report['status'] === 'ok' && $report['ok'] === true, 'успешное учение: status=ok');
check($report['source']['result'] === 'match' && $report['source']['totalObjects'] === 12, 'источник исправен, 12 объектов');
check($report['restore']['result'] === 'match' && $report['restore']['checkedObjects'] === 12, 'копия сверена полной проверкой');
check($report['restore']['hash'] === $sourceBefore['hash'], 'hash восстановленной копии равен источнику');
check($report['restore']['epoch'] === 'epoch-a' && $report['restore']['sequence'] === $created['sequence'], 'ревизия копии совпадает с источником');
check($report['integrity'] === true, 'целостность подтверждена');
check($report['liveUntouched'] === true, 'живая цель не изменилась');
check($report['cleanup'] === ['removed' => true, 'code' => null], 'тестовая копия удалена');
check($report['stages'] === ['source' => true, 'copied' => true, 'verified' => true, 'cleanup' => true, 'liveUntouched' => true], 'все этапы отмечены');
check(drillDirs($base) === [], 'в каталоге учений не осталось копий');
check(file_get_contents($sourceRoot . '/current.json') === $currentBefore, 'current.json источника байт в байт прежний');
check((new RitaMirrorSampledVerify())->verify($sourceRoot, ['mode' => 'full'])['result'] === 'match', 'источник после учения по-прежнему исправен');

// 2. Приватность: ни путей, ни значений payload в отчёте.
$json = json_encode($report, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check(!str_contains($json, $tmp), 'в отчёте нет абсолютных путей');
check(!str_contains($json, 'значение'), 'в отчёте нет значений payload');

// 3. Безопасность повтора: второй прогон снова успешен и ничего не накапливает.
$again = $drill->run(['now' => 1700000200]);
check($again['status'] === 'ok' && $again['ok'] === true, 'повторное учение снова успешно');
check($again['staleSwept'] === 0, 'свежих копий для уборки нет');
check(drillDirs($base) === [], 'после повтора копий не осталось');
check(file_get_contents($sourceRoot . '/current.json') === $currentBefore, 'повтор не изменил source');

// 4. Брошенная копия прошлого учения убирается, свежая и посторонняя — нет.
$stale = $base . '/' . RitaMirrorRestoreDrill::DIR_PREFIX . 'stale';
mkdir($stale, 0700, true);
file_put_contents($stale . '/left.txt', 'x');
touch($stale, 1700000000 - 7200);
$fresh = $base . '/' . RitaMirrorRestoreDrill::DIR_PREFIX . 'fresh';
mkdir($fresh, 0700, true);
file_put_contents($fresh . '/live.txt', 'y');
$foreign = $base . '/other-tool';
mkdir($foreign, 0700, true);
$swept = $drill->run(['now' => 1700000000, 'staleAfter' => 3600]);
check($swept['staleSwept'] === 1, 'брошенная копия учтена и убрана');
check(!is_dir($stale), 'старая копия удалена');
check(is_dir($fresh), 'свежая копия не тронута');
check(is_dir($foreign), 'посторонний каталог не тронут');
check($swept['status'] === 'ok', 'уборка не мешает учению');
removePath($fresh);
removePath($foreign);

// 5. Небезопасная цель: каталог учений внутри источника отклоняется без записи.
$unsafe = (new RitaMirrorRestoreDrill($sourceRoot, $sourceRoot . '/drills'))->run();
check($unsafe['status'] === 'unsafe-target' && $unsafe['reasonCode'] === 'drill-inside-source', 'каталог внутри источника отклонён');
check(!is_dir($sourceRoot . '/drills'), 'в живую цель ничего не записано');
check(file_get_contents($sourceRoot . '/current.json') === $currentBefore, 'отклонение не изменило источник');
$same = (new RitaMirrorRestoreDrill($sourceRoot, $sourceRoot))->run();
check($same['status'] === 'unsafe-target', 'совпадение каталога с источником отклонено');

// 6. Испорченный архив: копия не совпала, учение неуспешно, источник не «вылечен».
$corruptRoot = $tmp . '/corrupt-source';
$corrupt = new RitaMirrorSetTarget($corruptRoot, 'test-source', 'knowledge', 'epoch-a');
$corrupt->replicate(objects(8), 1700000300, 'v1');
$corruptFile = $corruptRoot . '/revisions/epoch-a/1/objects/obj-03';
file_put_contents($corruptFile, 'x', FILE_APPEND);
$corruptBefore = file_get_contents($corruptRoot . '/current.json');
$bad = (new RitaMirrorRestoreDrill($corruptRoot, $base))->run(['now' => 1700000400]);
check($bad['status'] === 'restore-mismatch' && $bad['ok'] === false, 'испорченный архив: учение неуспешно');
check($bad['source']['result'] === 'mismatch', 'испорченный источник виден уже при чтении');
check($bad['restore']['result'] === 'mismatch' && $bad['restore']['reasonCode'] === 'payload-hash-mismatch', 'копия не прошла сверку: payload-hash-mismatch');
check($bad['integrity'] === false, 'целостность не подтверждена');
check($bad['liveUntouched'] === true, 'испорченный источник не изменён');
check($bad['cleanup']['removed'] === true, 'тестовая копия испорченного архива удалена');
check(drillDirs($base) === [], 'после неудачи копий не осталось');
check(file_get_contents($corruptRoot . '/current.json') === $corruptBefore, 'source испорченного архива не перезаписан');
check((new RitaMirrorSampledVerify())->verify($corruptRoot, ['mode' => 'full'])['result'] === 'mismatch', 'испорченный источник не «вылечен» автоматически');

// 7. Недоступный источник: учение не создаёт копию и честно сообщает причину.
$gone = (new RitaMirrorRestoreDrill($tmp . '/no-source', $base))->run(['now' => 1700000500]);
check($gone['status'] === 'source-unavailable' && $gone['reasonCode'] === 'root-unavailable', 'нет источника: source-unavailable / root-unavailable');
check($gone['cleanup']['removed'] === false && $gone['cleanup']['code'] === 'not-created', 'копия не создавалась');
check(drillDirs($base) === [], 'недоступный источник не оставил копий');

// 8. Одиночный manifest этапа 21 восстанавливается тем же путём.
$singleRoot = $tmp . '/single-source';
(new RitaMirrorScheduleTarget($singleRoot, 'test-source', 'knowledge', 'epoch-a'))->replicate(['a' => ['z' => null, 't' => 'Привет']], 1700000600, 'v1');
$single = (new RitaMirrorRestoreDrill($singleRoot, $base))->run(['now' => 1700000700]);
check($single['status'] === 'ok' && $single['restore']['totalObjects'] === 1, 'одиночный manifest: учение успешно');
check($single['restore']['hash'] === (new RitaMirrorSampledVerify())->verify($singleRoot, ['mode' => 'full'])['hash'], 'hash одиночной копии совпал');
check(drillDirs($base) === [], 'одиночное учение не оставило копий');

if ($failures > 0) {
    fwrite(STDERR, 'FAILED: ' . $failures . ' из ' . $checks . "\n");
    exit(1);
}
echo 'PASS: ' . $checks . "\n";
exit(0);
