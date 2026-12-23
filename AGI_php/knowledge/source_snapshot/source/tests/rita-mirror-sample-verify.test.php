<?php
declare(strict_types=1);

/**
 * Функциональная проверка сверки зеркала Риты с выборкой: полная и выборочная сверка
 * большого набора, воспроизводимость выборки по seed, найденное расхождение и
 * недоступный узел. Запускается из Rita/tests/rita-mirror-sample-verify.test.mjs.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorScheduler.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorScheduleTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSetTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorMetrics.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-sample-' . bin2hex(random_bytes(6));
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
        $id = sprintf('obj-%03d', $i);
        $out[$id] = ['n' => $i, 'text' => 'значение ' . $i . $salt];
    }
    return $out;
}
function appendToObject(string $root, string $epoch, string $sequence, string $id, string $suffix): void
{
    file_put_contents($root . '/revisions/' . $epoch . '/' . $sequence . '/objects/' . $id, $suffix, FILE_APPEND);
}
function checkedIds(array $result): array
{
    return is_array($result['checked'] ?? null) ? array_values($result['checked']) : [];
}

// 1. Большой набор публикуется как набор объектов; повтор не создаёт ревизию.
$setRoot = $tmp . '/set';
$set = new RitaMirrorSetTarget($setRoot, 'test-source', 'knowledge', 'epoch-a');
$first = $set->replicate(objects(50), 1700000000, 'v1');
check($first['status'] === 'complete' && $first['sequence'] === '1', 'набор опубликован как ревизия 1');
check($first['objectCount'] === 50, 'в manifest ровно 50 объектов');
$same = $set->replicate(objects(50), 1700000001, 'v1');
check($same['status'] === 'unchanged' && $same['sequence'] === '1', 'повтор тех же байтов не создаёт ревизию');

// 2. Полная сверка: проверены все 50 объектов.
$full = $set->verify(['mode' => 'full']);
check($full['result'] === 'match' && $full['reasonCode'] === null, 'полная сверка: match');
check($full['mode'] === 'full' && $full['totalObjects'] === 50 && $full['checkedObjects'] === 50, 'полная сверка проверяет все 50 объектов');
check(count(checkedIds($full)) === 50, 'список проверенных полный');
check(is_string($full['seed']) && $full['seed'] !== '', 'seed полной сверки — hash ревизии, а не пусто');

// 3. Выборочная сверка воспроизводима: тот же seed — тот же набор, другой seed — другой.
$sampleA = $set->verify(['mode' => 'sample', 'sampleSize' => 10, 'seed' => 'audit-2026']);
check($sampleA['result'] === 'match' && $sampleA['mode'] === 'sample', 'выборочная сверка: match, mode=sample');
check($sampleA['totalObjects'] === 50 && $sampleA['checkedObjects'] === 10, 'выборка из 50 объектов проверяет 10');
$expected = ['obj-001', 'obj-003', 'obj-009', 'obj-026', 'obj-033', 'obj-036', 'obj-037', 'obj-038', 'obj-039', 'obj-042'];
check(checkedIds($sampleA) === $expected, 'seed audit-2026 даёт заранее рассчитанный набор объектов');
$sampleB = $set->verify(['mode' => 'sample', 'sampleSize' => 10, 'seed' => 'audit-2026']);
check(checkedIds($sampleB) === checkedIds($sampleA), 'повтор с тем же seed проверяет тот же набор');
$sampleC = $set->verify(['mode' => 'sample', 'sampleSize' => 10, 'seed' => 'audit-2027']);
check(checkedIds($sampleC) !== checkedIds($sampleA), 'другой seed даёт другой набор');
$defaultA = $set->verify(['mode' => 'sample', 'sampleSize' => 10]);
$defaultB = $set->verify(['mode' => 'sample', 'sampleSize' => 10]);
check($defaultA['seed'] === $full['seed'], 'пустой seed заменяется hash ревизии');
check(checkedIds($defaultA) === checkedIds($defaultB), 'выборка по hash ревизии воспроизводима');
$selected = RitaMirrorSampledVerify::select(array_keys(objects(50)), 10, 'audit-2026');
check($selected === $expected, 'детерминированный выбор совпадает с ручным расчётом SHA-256');
check(RitaMirrorSampledVerify::select(array_keys(objects(50)), 10, 'audit-2026') === $selected, 'выбор не зависит от порядка вызова');
check(RitaMirrorSampledVerify::select(array_keys(objects(50)), 500, 'audit-2026') === array_keys(objects(50)), 'размер выборки больше набора проверяет всё');

// 4. Расхождение в проверенном объекте: выборка и полная сверка находят порчу.
$corruptSample = new RitaMirrorSetTarget($tmp . '/corrupt-sample', 'test-source', 'knowledge', 'epoch-a');
$corruptSample->replicate(objects(50), 1700000010, 'v1');
appendToObject($tmp . '/corrupt-sample', 'epoch-a', '1', $expected[0], 'x');
$brokenSample = $corruptSample->verify(['mode' => 'sample', 'sampleSize' => 10, 'seed' => 'audit-2026']);
check($brokenSample['result'] === 'mismatch', 'порча проверенного объекта обнаружена выборкой');
check($brokenSample['reasonCode'] === 'payload-hash-mismatch', 'причина — payload-hash-mismatch');
check(($brokenSample['mismatches'][0]['id'] ?? null) === $expected[0], 'в расхождении указан испорченный объект');
$brokenFull = $corruptSample->verify(['mode' => 'full']);
check($brokenFull['result'] === 'mismatch' && count($brokenFull['mismatches']) === 1, 'полная сверка находит ту же порчу');

// 5. Расхождение вне выборки: выборка его не видит, полная сверка видит.
$outside = array_values(array_diff(array_keys(objects(50)), $expected))[0];
$corruptOutside = new RitaMirrorSetTarget($tmp . '/corrupt-outside', 'test-source', 'knowledge', 'epoch-a');
$corruptOutside->replicate(objects(50), 1700000020, 'v1');
appendToObject($tmp . '/corrupt-outside', 'epoch-a', '1', $outside, 'y');
$sampleClean = $corruptOutside->verify(['mode' => 'sample', 'sampleSize' => 10, 'seed' => 'audit-2026']);
check($sampleClean['result'] === 'match' && $sampleClean['checkedObjects'] === 10, 'выборка не проверяет объект вне своего набора');
$fullDetects = $corruptOutside->verify(['mode' => 'full']);
check($fullDetects['result'] === 'mismatch' && ($fullDetects['mismatches'][0]['id'] ?? null) === $outside, 'полная сверка находит порчу вне выборки');

// 6. Автоматический режим: малый набор проверяется целиком, большой — выборкой.
$autoSmall = new RitaMirrorSetTarget($tmp . '/auto-small', 'test-source', 'knowledge', 'epoch-a');
$autoSmall->replicate(objects(5), 1700000030, 'v1');
$auto = $autoSmall->verify(['mode' => 'auto', 'sampleSize' => 10]);
check($auto['mode'] === 'full' && $auto['checkedObjects'] === 5, 'auto: набор не больше выборки проверяется целиком');
$autoBig = $set->verify(['mode' => 'auto', 'sampleSize' => 10]);
check($autoBig['mode'] === 'sample' && $autoBig['checkedObjects'] === 10, 'auto: большой набор проверяется выборкой');

// 7. Недоступный узел и недоступные части набора.
$missing = (new RitaMirrorSampledVerify())->verify($tmp . '/no-such-node', ['mode' => 'auto']);
check($missing['result'] === 'unavailable' && $missing['reasonCode'] === 'root-unavailable', 'недоступный узел: root-unavailable');
check($missing['nodeAvailable'] === false, 'недоступный узел отмечен nodeAvailable=false');
$noManifest = new RitaMirrorSetTarget($tmp . '/no-manifest', 'test-source', 'knowledge', 'epoch-a');
$noManifest->replicate(objects(4), 1700000040, 'v1');
unlink($tmp . '/no-manifest/revisions/epoch-a/1/manifest.json');
$gone = $noManifest->verify();
check($gone['result'] === 'unavailable' && $gone['reasonCode'] === 'manifest-missing', 'пропавший manifest: unavailable / manifest-missing');
check($gone['nodeAvailable'] === false, 'пропавший manifest — узел недоступен');
$noObject = new RitaMirrorSetTarget($tmp . '/no-object', 'test-source', 'knowledge', 'epoch-a');
$noObject->replicate(objects(30), 1700000050, 'v1');
$sampleObject = $noObject->verify(['mode' => 'sample', 'sampleSize' => 6, 'seed' => 'missing-object']);
$missingId = checkedIds($sampleObject)[0];
unlink($tmp . '/no-object/revisions/epoch-a/1/objects/' . $missingId);
$partial = $noObject->verify(['mode' => 'sample', 'sampleSize' => 6, 'seed' => 'missing-object']);
check($partial['result'] === 'unavailable' && $partial['reasonCode'] === 'object-missing', 'пропавший объект: unavailable / object-missing');
check(($partial['unavailable'][0]['id'] ?? null) === $missingId, 'в недоступности указан пропавший объект');

// 8. Одиночная цель этапа 21 сверяется тем же путём без изменения формата.
$singleRoot = $tmp . '/single';
$single = new RitaMirrorScheduleTarget($singleRoot, 'test-source', 'knowledge', 'epoch-a');
$single->replicate(['b' => [3, 2, 1], 'a' => ['z' => null, 'a' => 'Привет']], 1700000060, 'v1');
$singleOk = (new RitaMirrorSampledVerify())->verify($singleRoot, ['mode' => 'full']);
check($singleOk['result'] === 'match' && $singleOk['totalObjects'] === 1, 'одиночная цель: match, один объект');
appendToObject($singleRoot, 'epoch-a', '1', 'snapshot', 'z');
$singleBad = (new RitaMirrorSampledVerify())->verify($singleRoot, ['mode' => 'full']);
check($singleBad['result'] === 'mismatch' && $singleBad['reasonCode'] === 'payload-hash-mismatch', 'одиночная цель: порча найдена');

// 9. Снимок Риты раскладывается на объекты: таблицы — отдельные объекты.
$snapshot = ['format' => 'rita-kb/1', 'version' => 'abc', 'tables' => ['meta' => [['k' => 'x']], 'command' => []], 'learned' => [], 'lexemes' => []];
$split = RitaMirrorSetTarget::fromSnapshot($snapshot);
check(isset($split['table.meta']) && isset($split['table.command']), 'таблицы снимка стали отдельными объектами');
check(isset($split['format']) && isset($split['version']) && isset($split['learned']) && isset($split['lexemes']), 'остальные ключи снимка сохранены');
check(!isset($split['tables']), 'сводный ключ tables не дублируется объектом');
check(count($split) === 6, 'снимок разложен на 6 объектов: 4 ключа и 2 таблицы');

// 10. Расписание: задание verify использует политику выборки и настоящую цель.
$pdo = openScheduler($tmp . '/scheduler.sqlite');
$s = new RitaMirrorScheduler($pdo);
$s->configure('replicate', ['enabled' => 0], 4000);
$s->configure('verify', ['interval_seconds' => 10, 'max_pending' => 5, 'enabled' => 1], 4000);
$policy = $s->configureSampling('verify', ['mode' => 'sample', 'sample_size' => 7, 'seed' => 'sched-1'], 4000);
check($policy['mode'] === 'sample' && $policy['sample_size'] === 7 && $policy['seed'] === 'sched-1', 'политика выборки сохранена');
check($s->samplingPolicy('verify')['sample_size'] === 7, 'политика выборки читается обратно');
check($s->status(4000)['sampling']['verify']['mode'] === 'sample', 'политика выборки видна в status');
$s->tick(4000);
$ran = $s->runDue(fn(array $job, int $at): array => $set->verify($s->verifyOptions('verify')), 'test-worker', 4000);
check($ran !== null && $ran['job']['status'] === 'done', 'задание сверки выполнено через расписание');
check($ran['result']['result'] === 'match' && $ran['result']['mode'] === 'sample', 'задание сверки вернуло выборку и match');
check($ran['result']['checkedObjects'] === 7 && $ran['result']['totalObjects'] === 50, 'выборка задания — 7 из 50');
check($s->verification(4000)['result'] === 'match', 'результат задания записан как успешная сверка');
$metrics = (new RitaMirrorMetrics($s))->snapshot(4000);
check($metrics['verification']['result'] === 'match', 'метрики видят успешную выборочную сверку');
check($metrics['synchronous'] === false, 'выборочная сверка не выдаёт репликацию за синхронную');
$s->configureSampling('verify', ['mode' => 'full', 'seed' => ''], 4010);
$s->tick(4010);
$ranFull = $s->runDue(fn(array $job, int $at): array => $set->verify($s->verifyOptions('verify')), 'test-worker', 4010);
check($ranFull !== null && $ranFull['result']['mode'] === 'full' && $ranFull['result']['checkedObjects'] === 50, 'расписание умеет полную сверку по политике');

// 11. Неверный режим выборки отклоняется, а не подменяется молча.
$rejected = false;
try { $s->configureSampling('verify', ['mode' => 'fast'], 4020); } catch (InvalidArgumentException) { $rejected = true; }
check($rejected, 'неизвестный режим выборки отклонён');

if ($failures > 0) {
    fwrite(STDERR, 'FAILED: ' . $failures . ' из ' . $checks . "\n");
    exit(1);
}
echo 'PASS: ' . $checks . "\n";
exit(0);
