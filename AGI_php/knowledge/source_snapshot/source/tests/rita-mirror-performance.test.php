<?php
declare(strict_types=1);

/**
 * Функциональная проверка стоимости зеркала Риты: большой набор, пределы сверки по
 * объектам, байтам и времени, отказ снимка до записи и измеренная стоимость.
 * Запускается из Rita/tests/rita-mirror-performance.test.mjs.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorScheduler.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSetTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorScheduleTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorBudget.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-performance-' . bin2hex(random_bytes(6));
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
function openScheduler(string $file): PDO
{
    $pdo = new PDO('sqlite:' . $file, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('PRAGMA busy_timeout=5000');
    return $pdo;
}
/** @return array<string,array<string,int|string>> */
function objects(int $count, string $salt = ''): array
{
    $out = [];
    for ($i = 0; $i < $count; $i++) {
        $out[sprintf('obj-%04d', $i)] = ['n' => $i, 'text' => 'значение ' . $i . $salt];
    }
    return $out;
}

// 1. Большой набор: снимок измеряет стоимость и не ограничен при щедром бюджете.
$largeRoot = $tmp . '/large';
$large = new RitaMirrorSetTarget($largeRoot, 'test-source', 'knowledge', 'epoch-a');
$started = microtime(true);
$written = $large->replicate(objects(1200), 1700100000, 'v1', ['maxSeconds' => 60]);
$replicateSeconds = microtime(true) - $started;
check($written['status'] === 'complete' && $written['objectCount'] === 1200, 'большой набор записан целиком');
check(isset($written['cost']['used']) && $written['cost']['used']['objects'] === 1200, 'стоимость снимка: 1200 объектов');
check($written['cost']['used']['bytes'] > 0 && $written['cost']['used']['elapsedMs'] >= 0, 'стоимость снимка: байты и время измерены');
check($written['cost']['limited'] === false, 'щедрый бюджет не ограничивает снимок');
check($replicateSeconds < 60, 'снимок 1200 объектов завершился без зависания');
$same = $large->replicate(objects(1200), 1700100001, 'v1', ['maxSeconds' => 60]);
check($same['status'] === 'unchanged' && isset($same['cost']), 'повтор без изменений тоже возвращает стоимость');

// 2. Полная сверка большого набора: все объекты, стоимость измерена, без зависания.
$started = microtime(true);
$full = $large->verify(['mode' => 'full', 'maxSeconds' => 60]);
$verifySeconds = microtime(true) - $started;
check($full['result'] === 'match' && $full['checkedObjects'] === 1200 && $full['totalObjects'] === 1200, 'полная сверка 1200 объектов: match');
check($full['limited'] === false && $full['limitReason'] === null, 'щедрый бюджет сверки не сработал');
check($full['complete'] === true && $full['partial'] === false, 'полная сверка отмечена завершённой');
check($full['bytesRead'] > 0 && $full['elapsedMs'] >= 0 && $full['cost']['used']['objects'] === 1200, 'стоимость сверки измерена');
check($full['bytesRead'] === $full['cost']['used']['bytes'], 'прочитанные байты совпадают в результате и стоимости');
check($verifySeconds < 60, 'сверка 1200 объектов завершилась без зависания');

// 3. Предел числа объектов: проверяется детерминированный поднабор, лимит соблюдён.
$byObjects = $large->verify(['mode' => 'full', 'maxObjects' => 100, 'maxSeconds' => 60]);
check($byObjects['result'] === 'match' && $byObjects['totalObjects'] === 1200, 'предел объектов не отменяет общий размер набора');
check($byObjects['checkedObjects'] === 100 && count($byObjects['checked']) === 100, 'проверено ровно 100 объектов из 1200');
check($byObjects['limited'] === true && $byObjects['limitReason'] === 'max-objects', 'причина останова — max-objects');
check($byObjects['partial'] === true && $byObjects['mode'] === 'sample', 'частичная сверка отмечена как sample');
$byObjectsAgain = $large->verify(['mode' => 'full', 'maxObjects' => 100, 'maxSeconds' => 60]);
check($byObjectsAgain['checked'] === $byObjects['checked'], 'поднабор по пределу воспроизводим');

// 4. Предел байтов: не читаем больше разрешённого.
$byBytes = $large->verify(['mode' => 'full', 'maxBytes' => 4096, 'maxSeconds' => 60]);
check($byBytes['bytesRead'] <= 4096 && $byBytes['cost']['used']['bytes'] <= 4096, 'прочитано не больше 4096 байтов');
check($byBytes['checkedObjects'] > 0 && $byBytes['checkedObjects'] < 1200, 'предел байтов остановил сверку частично');
check($byBytes['limited'] === true && $byBytes['limitReason'] === 'max-bytes', 'причина останова — max-bytes');
check($byBytes['result'] === 'match', 'проверенная часть совпала с manifest');

// 5. Предел одного объекта: крупный объект пропускается, остальные проверяются.
$mixedRoot = $tmp . '/mixed';
$mixed = new RitaMirrorSetTarget($mixedRoot, 'test-source', 'knowledge', 'epoch-a');
$mixed->replicate(['big' => str_repeat('я', 4000), 'small' => ['n' => 1]], 1700100010, 'v1');
$byObject = $mixed->verify(['mode' => 'full', 'maxObjectBytes' => 1000, 'maxSeconds' => 60]);
check($byObject['limited'] === true && $byObject['limitReason'] === 'max-object-bytes', 'причина останова — max-object-bytes');
check(($byObject['skipped'][0]['id'] ?? null) === 'big' && ($byObject['skipped'][0]['reasonCode'] ?? null) === 'object-too-large', 'крупный объект пропущен с причиной');
check(in_array('small', $byObject['checked'], true) && $byObject['result'] === 'match', 'остальные объекты проверены');

// 6. Предел времени: подменённые часы останавливают чтение, а не ждут реально.
$ticks = 1.0;
$clock = static function () use (&$ticks): float { return $ticks++; };
$byTime = $large->verify(['mode' => 'full', 'maxSeconds' => 2, 'clock' => $clock]);
check($byTime['limited'] === true && $byTime['limitReason'] === 'max-seconds', 'причина останова — max-seconds');
check($byTime['checkedObjects'] < 1200 && $byTime['partial'] === true, 'сверка по времени частичная');
check(count($byTime['skipped']) >= 1 && $byTime['skipped'][0]['reasonCode'] === 'budget-exceeded', 'остановленный объект отмечен как пропущенный');

// 7. Выборочная сверка по построению частичная, полная — завершённая.
$sample = $large->verify(['mode' => 'sample', 'sampleSize' => 10, 'seed' => 'perf', 'maxSeconds' => 60]);
check($sample['checkedObjects'] === 10 && $sample['partial'] === true && $sample['complete'] === false, 'выборка отмечена частичной');
check($sample['limited'] === false, 'выборка не считается срабатыванием предела');

// 8. Снимок сверх пределов отклоняется до записи: ни ревизии, ни current.json.
$bytesRoot = $tmp . '/reject-bytes';
$bytesTarget = new RitaMirrorSetTarget($bytesRoot, 'test-source', 'knowledge', 'epoch-a');
$rejectedBytes = $bytesTarget->replicate(objects(50), 1700100020, 'v1', ['maxBytes' => 100]);
check($rejectedBytes['status'] === 'rejected' && $rejectedBytes['reasonCode'] === 'snapshot-bytes-limit', 'снимок сверх предела байтов отклонён');
check(!is_file($bytesRoot . '/current.json') && !is_dir($bytesRoot . '/revisions'), 'отклонённый снимок не записан');
check($rejectedBytes['cost']['limited'] === true && $rejectedBytes['cost']['reason'] === 'max-bytes', 'стоимость отклонения показывает причину');
$objectsRoot = $tmp . '/reject-objects';
$objectsTarget = new RitaMirrorSetTarget($objectsRoot, 'test-source', 'knowledge', 'epoch-a');
$rejectedObjects = $objectsTarget->replicate(objects(50), 1700100021, 'v1', ['maxObjects' => 10]);
check($rejectedObjects['status'] === 'rejected' && $rejectedObjects['reasonCode'] === 'snapshot-objects-limit', 'снимок сверх предела объектов отклонён');
check(!is_dir($objectsRoot), 'до проверки предела каталог цели не создаётся');
$objectRoot = $tmp . '/reject-object';
$objectTarget = new RitaMirrorSetTarget($objectRoot, 'test-source', 'knowledge', 'epoch-a');
$rejectedObject = $objectTarget->replicate(['big' => str_repeat('я', 4000)], 1700100022, 'v1', ['maxObjectBytes' => 100]);
check($rejectedObject['status'] === 'rejected' && $rejectedObject['reasonCode'] === 'snapshot-object-too-large', 'снимок с крупным объектом отклонён');
$ticks = 1.0;
$rejectedTime = $objectTarget->replicate(objects(5), 1700100023, 'v1', ['maxSeconds' => 1, 'clock' => $clock]);
check($rejectedTime['status'] === 'rejected' && $rejectedTime['reasonCode'] === 'snapshot-time-limit', 'снимок по времени отклонён');

// 9. Единичная цель этапа 21 тоже соблюдает предел снимка.
$singleRoot = $tmp . '/single-reject';
$singleTarget = new RitaMirrorScheduleTarget($singleRoot, 'test-source', 'knowledge', 'epoch-a');
$singleRejected = $singleTarget->replicate(['a' => str_repeat('x', 2000)], 1700100030, 'v1', ['maxBytes' => 100]);
check($singleRejected['status'] === 'rejected' && $singleRejected['reasonCode'] === 'snapshot-bytes-limit', 'единичный снимок сверх предела отклонён');
check(!is_file($singleRoot . '/current.json'), 'единичный отклонённый снимок не записан');

// 10. Настоящий путь: задание расписания получает пределы и возвращает стоимость.
$pdo = openScheduler($tmp . '/scheduler.sqlite');
$s = new RitaMirrorScheduler($pdo);
$s->configure('replicate', ['interval_seconds' => 10, 'max_pending' => 5, 'enabled' => 1], 4000);
$s->tick(4000);
$ran = $s->runDue(fn(array $job, int $at): array => $large->verify(['mode' => 'full', 'maxObjects' => 20, 'maxSeconds' => 60]), 'test-worker', 4000);
check($ran !== null && $ran['job']['status'] === 'done', 'задание сверки выполнено');
check($ran['result']['limited'] === true && $ran['result']['checkedObjects'] === 20, 'задание соблюло предел объектов');
check(isset($ran['result']['cost']['used']['elapsedMs']), 'задание сохранило измеренную стоимость');

fwrite(STDOUT, 'COST: ' . json_encode([
    'objects' => 1200,
    'snapshot' => $written['cost']['used'],
    'full' => ['checked' => $full['checkedObjects'], 'bytes' => $full['bytesRead'], 'elapsedMs' => $full['elapsedMs']],
    'maxObjects' => ['checked' => $byObjects['checkedObjects'], 'bytes' => $byObjects['bytesRead'], 'elapsedMs' => $byObjects['elapsedMs']],
    'maxBytes' => ['checked' => $byBytes['checkedObjects'], 'bytes' => $byBytes['bytesRead'], 'elapsedMs' => $byBytes['elapsedMs']],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n");

if ($failures > 0) {
    fwrite(STDERR, 'FAILED: ' . $failures . ' из ' . $checks . "\n");
    exit(1);
}
echo 'PASS: ' . $checks . "\n";
exit(0);
