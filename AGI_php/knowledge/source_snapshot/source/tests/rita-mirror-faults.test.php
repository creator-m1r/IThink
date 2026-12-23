<?php
declare(strict_types=1);

/**
 * Испытания отказами зеркала Риты: обрыв записи, порча одной записи, порча артефакта,
 * недоступный узел, повторная доставка. Каждое испытание проверяет обнаружение и
 * восстановление, живой источник остаётся неизменным, а повтор даёт те же значения.
 * Запускается из Rita/tests/rita-mirror-faults.test.mjs.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSetTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorFaultDrill.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-faults-' . bin2hex(random_bytes(6));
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
/** @return array<string,string> */
function fingerprint(string $root): array
{
    $out = [];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST) as $entry) {
        if (!$entry->isFile()) continue;
        $out[str_replace($root . '/', '', $entry->getPathname())] = hash_file('sha256', $entry->getPathname());
    }
    ksort($out, SORT_STRING);
    return $out;
}
/** @return array<string,array<string,mixed>> */
function scenarioMap(array $report): array
{
    $out = [];
    foreach ($report['scenarios'] as $scenario) $out[$scenario['id']] = $scenario;
    return $out;
}

$objects = [
    'knowledge' => ['items' => [['id' => 1, 'text' => 'правило'], ['id' => 2, 'text' => 'ещё правило']]],
    'table.learned' => [['id' => 1, 'answer' => 'да'], ['id' => 2, 'answer' => 'нет']],
    'settings' => ['locale' => 'ru', 'version' => 1],
    'stats' => ['count' => 2],
];
$sourceRoot = $tmp . '/source';
$source = new RitaMirrorSetTarget($sourceRoot);
$source->replicate($objects, 1700300000, 'v1');
$sourceVerification = (new RitaMirrorSampledVerify())->verify($sourceRoot, ['mode' => 'full']);
check($sourceVerification['result'] === 'match' && $sourceVerification['totalObjects'] === 4, 'источник: четыре объекта, сверка совпала');
$before = fingerprint($sourceRoot);

$drill = new RitaMirrorFaultDrill($sourceRoot, $tmp . '/drills');
$report = $drill->run(['now' => 1700300000]);

check(($report['schemaVersion'] ?? null) === 'rita-mirror-fault-drill/1', 'схема отчёта испытаний');
check($report['status'] === 'ok' && $report['ok'] === true && $report['reasonCode'] === null, 'все испытания прошли');
check($report['scenarioCount'] === 5 && $report['expectedScenarios'] === RitaMirrorFaultDrill::SCENARIOS, 'пять ожидаемых испытаний');
check($report['checks'] >= 45, 'испытания выполнили не меньше 45 проверок');
check($report['failures'] === [], 'внутренних провалов нет');
check($report['sourceHash'] === $sourceVerification['hash'], 'hash источника перенесён в учения');
check($report['cleanup']['removed'] === true && glob($tmp . '/drills/rita-mirror-fault-*') === [], 'песочница удалена');

$scenarios = scenarioMap($report);
foreach (RitaMirrorFaultDrill::SCENARIOS as $id) {
    check(isset($scenarios[$id]), 'испытание присутствует: ' . $id);
    check(($scenarios[$id]['ok'] ?? false) === true, 'испытание прошло: ' . $id);
}

$write = $scenarios['write-interruption'];
check($write['detected'] === true && $write['fault'] === 'interrupted-before-publish', 'обрыв записи обнаружен');
check($write['detection']['staging'] === 1 && $write['detection']['currentTmp'] === 1, 'промежуточный каталог и current.json.tmp найдены');
check($write['detection']['publishedRevisions'] === ['epoch-1/1'], 'частичная ревизия не опубликована');
check($write['detection']['currentSequence'] === '1' && $write['detection']['result'] === 'match', 'текущая ревизия после обрыва цела');
check($write['detection']['checkedObjects'] === 4, 'после обрыва проверены все четыре объекта');
check($write['recovered'] === true, 'обрыв записи восстановлен');
check($write['recovery']['removedStaging'] === 1 && $write['recovery']['removedCurrentTmp'] === 1, 'уборка удалила ровно промежуточные файлы');
check($write['recovery']['status'] === 'complete' && $write['recovery']['sequence'] === '2', 'повторная запись создала ревизию 2');
check($write['recovery']['result'] === 'match' && $write['recovery']['objectCount'] === 4, 'после повторной записи сверка совпала');

$record = $scenarios['corruption-record'];
check($record['detected'] === true && $record['fault'] === 'payload-mutated', 'порча одной записи обнаружена');
check($record['detection']['result'] === 'mismatch' && $record['detection']['reasonCode'] === 'payload-hash-mismatch', 'причина порчи записи — payload-hash-mismatch');
check($record['detection']['object'] === 'knowledge' && $record['detection']['mismatches'] === ['knowledge'], 'назван только испорченный объект');
check($record['detection']['checkedObjects'] === 4 && $record['detection']['totalObjects'] === 4, 'порча записи найдена полной сверкой четырёх объектов');
check($record['recovered'] === true && $record['recovery']['result'] === 'match' && $record['recovery']['sequence'] === '1', 'восстановление вернуло проверенную точку');
check($record['recovery']['preservedRevisions'] === 2 && $record['recovery']['corruptedRevisionPreserved'] === true, 'испорченная ревизия сохранена вместе с исправной');

$artifact = $scenarios['corruption-artifact'];
check($artifact['detected'] === true, 'порча артефактов обнаружена');
check($artifact['detection']['manifest']['reasonCode'] === 'manifest-missing', 'нечитаемый manifest обнаружен');
check($artifact['detection']['manifest']['nodeAvailable'] === false, 'узел с испорченным manifest не голосует');
check($artifact['detection']['current']['reasonCode'] === 'current-unreadable', 'нечитаемый current.json обнаружен');
check($artifact['recovered'] === true, 'порча артефактов восстановлена');
check($artifact['recovery']['manifestResult'] === 'match' && $artifact['recovery']['manifestSequence'] === '1', 'manifest восстановлен на предыдущую точку');
check($artifact['recovery']['currentResult'] === 'match' && $artifact['recovery']['currentSequence'] === '1', 'current.json восстановлен на ту же ревизию');
check($artifact['recovery']['corruptedArtifactsPreserved'] === true, 'испорченные артефакты не подменены');

$node = $scenarios['unavailable-node'];
check($node['detected'] === true, 'недоступный узел обнаружен');
check($node['detection']['result'] === 'majority' && $node['detection']['quorum'] === true, 'две исправные цели дают большинство');
check($node['detection']['requiredTargets'] === 2 && $node['detection']['availableTargets'] === 2 && $node['detection']['healthyTargets'] === 2, 'порог кворума и число доступных целей верны');
check($node['detection']['unavailableTarget'] === 'c' && $node['detection']['unavailableReason'] === 'no-snapshot', 'недоступный узел назван с причиной');
check($node['recovered'] === true && $node['recovery']['result'] === 'match' && $node['recovery']['quorum'] === true, 'повторная запись вернула кворум');
check($node['recovery']['status'] === 'complete' && $node['recovery']['replicatedTargets'] === 3, 'запись восстановила все три цели');
check($node['recovery']['availableTargets'] === 3 && $node['recovery']['healthyTargets'] === 3, 'после восстановления голосуют все три цели');

$repeat = $scenarios['repeated-delivery'];
check($repeat['detected'] === true, 'повторная доставка распознана');
check($repeat['detection']['replicateStatus'] === 'unchanged' && $repeat['detection']['sequence'] === '1', 'повторный набор не создал новую ревизию');
check($repeat['detection']['revisions'] === 1 && $repeat['detection']['journalEntries'] === 1, 'одна ревизия и одна запись журнала');
check($repeat['detection']['journalDuplicateAppended'] === false, 'дубль журнала не дописан');
check($repeat['detection']['schedulerJobs'] === 1, 'повторный tick не создал второе задание');
check($repeat['recovered'] === true && $repeat['recovery']['secondRun'] === 'none', 'повторное взятие задания ничего не доставило');
check($repeat['recovery']['revisions'] === 1 && $repeat['recovery']['journalEntries'] === 1 && $repeat['recovery']['schedulerJobs'] === 1, 'после повтора осталось по одному объекту каждого вида');

$after = fingerprint($sourceRoot);
check($after === $before, 'живой источник не изменён испытаниями');

$serialized = json_encode($report, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check(!str_contains($serialized, $tmp), 'в отчёте нет абсолютных путей');
check(!str_contains($serialized, 'правило'), 'в отчёте нет значений payload');

$secondReport = (new RitaMirrorFaultDrill($sourceRoot, $tmp . '/drills'))->run(['now' => 1700300000]);
$secondScenarios = scenarioMap($secondReport);
check($secondReport['status'] === 'ok' && $secondReport['checks'] === $report['checks'], 'повторное испытание дало то же число проверок');
check($secondReport['sourceHash'] === $report['sourceHash'], 'повторное испытание дало тот же hash источника');
check($secondScenarios['corruption-record']['detection']['object'] === 'knowledge', 'повтор назвал тот же испорченный объект');
check($secondScenarios['write-interruption']['recovery']['sequence'] === '2', 'повтор создал ту же следующую ревизию');
check($secondScenarios['unavailable-node']['detection']['availableTargets'] === 2, 'повтор показал те же две доступные цели');
check(fingerprint($sourceRoot) === $before, 'повторное испытание не изменило живой источник');

$missing = (new RitaMirrorFaultDrill($tmp . '/absent', $tmp . '/drills2'))->run();
check($missing['status'] === 'source-unavailable' && $missing['ok'] === false, 'недоступный источник не выдаётся за успех');
check($missing['reasonCode'] === 'root-unavailable' && $missing['scenarioCount'] === 0, 'причина недоступного источника — root-unavailable');

$baseFile = $tmp . '/base-is-file';
file_put_contents($baseFile, 'x');
$blocked = (new RitaMirrorFaultDrill($sourceRoot, $baseFile))->run();
check($blocked['status'] === 'base-unavailable' && $blocked['ok'] === false, 'недоступный каталог учений не выдаётся за успех');

fwrite(STDOUT, 'SCENARIOS: ' . json_encode(array_map(static fn(array $s): array => [
    'id' => $s['id'],
    'detected' => $s['detected'],
    'recovered' => $s['recovered'],
], $report['scenarios']), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n");
fwrite(STDOUT, 'SOURCE: ' . $sourceVerification['hash'] . "\n");

if ($failures > 0) {
    fwrite(STDERR, 'FAILED: ' . $failures . ' из ' . $checks . "\n");
    exit(1);
}
echo 'PASS: ' . $checks . "\n";
exit(0);
