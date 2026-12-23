<?php
declare(strict_types=1);

/**
 * Функциональная проверка восстановления зеркала Риты на момент времени: журнал
 * ревизий, точка между изменениями, отсутствующая точка, выбор последней валидной
 * ревизии, сверка до переключения и сохранение обеих версий при порче.
 * Запускается из Rita/tests/rita-mirror-point-restore.test.mjs.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorScheduleTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSetTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorJournal.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorPointRestore.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-point-' . bin2hex(random_bytes(6));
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
function findEntry(array $timeline, string $sequence): ?array
{
    foreach ($timeline['entries'] as $entry) if ((string)$entry['sequence'] === $sequence) return $entry;
    return null;
}

$root = $tmp . '/target';
$set = new RitaMirrorSetTarget($root, 'test-source', 'knowledge', 'epoch-a');
$v1 = $set->replicate(['obj-a' => ['n' => 1]], 1700000000, 'v1');
$v2 = $set->replicate(['obj-a' => ['n' => 2]], 1700000100, 'v2');
$v3 = $set->replicate(['obj-a' => ['n' => 3], 'obj-b' => ['n' => 4]], 1700000200, 'v3');
check($v1['sequence'] === '1' && $v2['sequence'] === '2' && $v3['sequence'] === '3', 'журнал: три ревизии в порядке изменений');
check($v1['hash'] !== $v2['hash'] && $v2['hash'] !== $v3['hash'], 'hash ревизий различаются');

// 1. Журнал: ревизии, время, hash, отсутствие payload и путей.
$journal = new RitaMirrorJournal($root);
$timeline = $journal->timeline();
check($timeline['present'] === true && $timeline['count'] === 3, 'журнал содержит три записи');
check($timeline['invalidLines'] === 0 && $timeline['conflicts'] === [], 'журнал без испорченных строк и конфликтов');
check(array_map(static fn(array $e): int => (int)$e['timestamp'], $timeline['entries']) === [1700000000, 1700000100, 1700000200], 'время записей совпадает с моментами изменений');
$entry1 = findEntry($timeline, '1');
$entry2 = findEntry($timeline, '2');
$entry3 = findEntry($timeline, '3');
check($entry1 !== null && $entry1['hash'] === $v1['hash'] && $entry1['objectCount'] === 1, 'запись 1: hash и число объектов из manifest');
check($entry2 !== null && $entry2['hash'] === $v2['hash'], 'запись 2: hash из manifest');
check($entry3 !== null && $entry3['hash'] === $v3['hash'] && $entry3['objectCount'] === 2, 'запись 3: hash и два объекта');
check($entry1 !== null && $entry1['source'] === 'journal' && $entry1['available'] === true, 'ревизия 1 доступна из журнала');
$journalJson = json_encode($timeline, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check(!str_contains($journalJson, $tmp), 'в журнале нет абсолютных путей');
check(!str_contains($journalJson, 'obj-a') && !str_contains($journalJson, '"n"'), 'в журнале нет идентификаторов и значений payload');

// 2. Повтор тех же байтов не создаёт запись в журнале.
$same = $set->replicate(['obj-a' => ['n' => 3], 'obj-b' => ['n' => 4]], 1700000900, 'v3');
check($same['status'] === 'unchanged' && $same['sequence'] === '3', 'повтор тех же байтов не создаёт ревизию');
check((new RitaMirrorJournal($root))->timeline()['count'] === 3, 'дубликат ревизии не дописан в журнал');

$restore = new RitaMirrorPointRestore($root);
$currentBeforeDryRun = file_get_contents($root . '/current.json');

// 3. Точка между изменениями: выбирается ревизия на этот момент, без переключения в плане.
$plan = $restore->plan(['at' => 1700000050]);
check($plan['status'] === 'reachable' && $plan['reachable'] === true, 'точка между изменениями достижима');
check($plan['point'] === ['type' => 'time', 'at' => 1700000050, 'epoch' => null, 'sequence' => null], 'план описывает точку по времени');
check($plan['selected']['sequence'] === '1' && $plan['selected']['hash'] === $v1['hash'], 'для 1700000050 выбрана ревизия 1');
check($plan['verified']['result'] === 'match' && $plan['verified']['checkedObjects'] === 1, 'выбранная ревизия сверена полностью');
check($plan['journal']['entries'] === 3 && $plan['journal']['present'] === true, 'план видит журнал');
check(file_get_contents($root . '/current.json') === $currentBeforeDryRun, 'план не переключает текущую ревизию');

// 4. Переключение на точку между изменениями: текущая ревизия 3 → 1.
$moved = $restore->restore(['at' => 1700000050]);
check($moved['status'] === 'restored' && $moved['ok'] === true, 'восстановление на момент времени успешно');
check($moved['before']['sequence'] === '3' && $moved['after']['sequence'] === '1', 'переключение 3 → 1');
check($moved['selected']['sequence'] === '1' && $moved['selected']['hash'] === $v1['hash'], 'выбрана ревизия 1 с ожидаемым hash');
check($moved['switch'] === ['performed' => true, 'code' => null], 'переключение выполнено');
check($moved['postVerify']['result'] === 'match' && $moved['postVerify']['matchesSelected'] === true, 'после переключения сверка совпала с выбранной ревизией');
check(state($root)['sequence'] === '1' && state($root)['hash'] === $v1['hash'], 'current.json указывает на ревизию 1');
check(fullVerify($root)['result'] === 'match' && fullVerify($root)['sequence'] === '1', 'настоящая сверка цели подтверждает ревизию 1');

// 5. Отсутствующая точка: до первой ревизии — неуспех без переключения.
$missingBefore = file_get_contents($root . '/current.json');
$missingPlan = $restore->plan(['at' => 1699999999]);
check($missingPlan['status'] === 'not-reachable' && $missingPlan['reasonCode'] === 'point-before-first', 'точка до первой ревизии недостижима');
check($missingPlan['selected'] === null && $missingPlan['reachable'] === false, 'для недостижимой точки ничего не выбрано');
$missing = $restore->restore(['at' => 1699999999]);
check($missing['status'] === 'not-reachable' && $missing['ok'] === false, 'восстановление недостижимой точки неуспешно');
check($missing['switch']['performed'] === false && $missing['switch']['code'] === 'not-performed', 'недостижимая точка не переключает ревизию');
check(file_get_contents($root . '/current.json') === $missingBefore, 'недостижимая точка не изменила current.json');

// 6. Отсутствующая ревизия: явная точка, которой нет в журнале.
$missingRevision = $restore->restore(['epoch' => 'epoch-a', 'sequence' => '99']);
check($missingRevision['status'] === 'not-reachable' && $missingRevision['reasonCode'] === 'revision-missing', 'отсутствующая ревизия недостижима');
check($missingRevision['switch']['performed'] === false, 'отсутствующая ревизия не переключила цель');
check(file_get_contents($root . '/current.json') === $missingBefore, 'отсутствующая ревизия не изменила current.json');
$missingEpoch = $restore->plan(['epoch' => 'epoch-b', 'sequence' => '1']);
check($missingEpoch['status'] === 'not-reachable' && $missingEpoch['reasonCode'] === 'revision-missing', 'чужая эпоха недостижима');

// 7. Явная ревизия: восстановление на ревизию 2 и сверка.
$toTwo = $restore->restore(['epoch' => 'epoch-a', 'sequence' => '2']);
check($toTwo['status'] === 'restored' && $toTwo['ok'] === true, 'восстановление на явную ревизию 2 успешно');
check($toTwo['before']['sequence'] === '1' && $toTwo['after']['sequence'] === '2', 'переключение 1 → 2');
check($toTwo['after']['hash'] === $v2['hash'] && fullVerify($root)['result'] === 'match', 'ревизия 2 совпала при сверке');

// 8. Последняя валидная ревизия: порча ревизии 3 откатывает выбор на ревизию 2.
$restore->restore(['at' => 1700000050]);
check(state($root)['sequence'] === '1', 'перед проверкой отката текущая ревизия 1');
$corruptFile = $root . '/revisions/epoch-a/3/objects/obj-a';
file_put_contents($corruptFile, 'x', FILE_APPEND);
$corruptLength = strlen((string)file_get_contents($corruptFile));
$fallbackPlan = $restore->plan(['at' => 1700000300]);
check($fallbackPlan['status'] === 'reachable' && $fallbackPlan['reachable'] === true, 'точка после последней ревизии достижима');
check($fallbackPlan['selected']['sequence'] === '2' && $fallbackPlan['selected']['hash'] === $v2['hash'], 'вместо испорченной ревизии 3 выбрана последняя валидная 2');
check(count($fallbackPlan['skipped']) === 1, 'испорченная ревизия 3 попала в пропущенные');
check($fallbackPlan['skipped'][0]['sequence'] === '3' && $fallbackPlan['skipped'][0]['reasonCode'] === 'payload-hash-mismatch', 'причина пропуска ревизии 3 — порча payload');
check($fallbackPlan['conflicts'] === [], 'порча payload не выдаётся за конфликт журнала');
$fallback = $restore->restore(['at' => 1700000300]);
check($fallback['status'] === 'restored' && $fallback['ok'] === true, 'восстановление на последнюю валидную успешно');
check($fallback['before']['sequence'] === '1' && $fallback['after']['sequence'] === '2', 'переключение 1 → 2 при порче ревизии 3');
check(fullVerify($root)['result'] === 'match' && state($root)['sequence'] === '2', 'current.json и сверка подтверждают ревизию 2');
check(is_dir($root . '/revisions/epoch-a/3') && strlen((string)file_get_contents($corruptFile)) === $corruptLength, 'испорченная ревизия 3 сохранена как есть');
$again = $restore->plan(['at' => 1700000300]);
check($again['selected']['sequence'] === '2' && $again['skipped'][0]['sequence'] === '3', 'повторный план снова выбирает ревизию 2');

// 9. Точка после последней ревизии при исправных данных выбирает последнюю.
$futureRoot = $tmp . '/future';
$future = new RitaMirrorSetTarget($futureRoot, 'test-source', 'knowledge', 'epoch-a');
$f1 = $future->replicate(['obj-a' => ['n' => 1]], 1700000500, 'v1');
$f2 = $future->replicate(['obj-a' => ['n' => 2]], 1700000600, 'v2');
$futurePlan = (new RitaMirrorPointRestore($futureRoot))->plan(['at' => 1700009999]);
check($futurePlan['reachable'] === true && $futurePlan['selected']['sequence'] === '2' && $futurePlan['selected']['hash'] === $f2['hash'], 'точка после последней ревизии выбирает последнюю');
$futureRestore = (new RitaMirrorPointRestore($futureRoot))->restore(['at' => 1700009999]);
check($futureRestore['status'] === 'restored' && $futureRestore['after']['sequence'] === '2', 'восстановление после последней ревизии сохраняет последнюю');
check($futureRestore['before']['sequence'] === '2' && $futureRestore['switch'] === ['performed' => false, 'code' => 'already-current'], 'совпадение с текущей ревизией не переключает повторно');
check(fullVerify($futureRoot)['sequence'] === '2' && $futureRestore['selected']['hash'] === $f2['hash'], 'последняя ревизия совпала');

// 10. Нет ни одной валидной ревизии: неуспех без переключения.
$badRoot = $tmp . '/bad';
$bad = new RitaMirrorSetTarget($badRoot, 'test-source', 'knowledge', 'epoch-a');
$bad->replicate(['obj-a' => ['n' => 1]], 1700000700, 'v1');
$bad->replicate(['obj-a' => ['n' => 2]], 1700000800, 'v2');
foreach (['1', '2'] as $seq) file_put_contents($badRoot . '/revisions/epoch-a/' . $seq . '/objects/obj-a', 'x', FILE_APPEND);
$badBefore = file_get_contents($badRoot . '/current.json');
$badPlan = (new RitaMirrorPointRestore($badRoot))->plan(['at' => 1700000700]);
check($badPlan['status'] === 'integrity-failed' && $badPlan['reachable'] === false, 'нет валидной ревизии: integrity-failed');
check($badPlan['reasonCode'] === 'payload-hash-mismatch' && $badPlan['skipped'] !== [], 'причина — порча единственной ревизии');
$badRestore = (new RitaMirrorPointRestore($badRoot))->restore(['at' => 1700000700]);
check($badRestore['status'] === 'integrity-failed' && $badRestore['ok'] === false, 'восстановление без валидной ревизии неуспешно');
check($badRestore['switch']['performed'] === false && file_get_contents($badRoot . '/current.json') === $badBefore, 'испорченная цель не переключена и не «вылечена»');

// 11. Журнал отсутствует (старая цель): точка берётся из manifest, без перезаписи.
$legacyRoot = $tmp . '/legacy';
$legacy = new RitaMirrorSetTarget($legacyRoot, 'test-source', 'knowledge', 'epoch-a');
$l1 = $legacy->replicate(['obj-a' => ['n' => 1]], 1700001000, 'v1');
$l2 = $legacy->replicate(['obj-a' => ['n' => 2]], 1700001100, 'v2');
unlink($legacyRoot . '/journal.jsonl');
$legacyPlan = (new RitaMirrorPointRestore($legacyRoot))->plan(['at' => 1700001150]);
check($legacyPlan['journal']['present'] === false && $legacyPlan['journal']['legacyEntries'] === 2, 'без журнала видны две ревизии из manifest');
check($legacyPlan['reachable'] === true && $legacyPlan['selected']['sequence'] === '2' && $legacyPlan['selected']['source'] === 'manifest', 'старая цель восстанавливается по manifest');
$legacyRestore = (new RitaMirrorPointRestore($legacyRoot))->restore(['at' => 1700001150]);
check($legacyRestore['status'] === 'restored' && $legacyRestore['after']['hash'] === $l2['hash'], 'старая цель переключена на ревизию 2');
check(fullVerify($legacyRoot)['result'] === 'match', 'сверка старой цели после переключения успешна');

// 12. Конфликт журнала и manifest показывается и не выбирается автоматически.
$conflictRoot = $tmp . '/conflict';
$conflict = new RitaMirrorSetTarget($conflictRoot, 'test-source', 'knowledge', 'epoch-a');
$c1 = $conflict->replicate(['obj-a' => ['n' => 1]], 1700001200, 'v1');
$c2 = $conflict->replicate(['obj-a' => ['n' => 2]], 1700001300, 'v2');
$badLine = json_encode([
    'schemaVersion' => RitaMirrorJournal::SCHEMA,
    'epoch' => 'epoch-a',
    'sequence' => '2',
    'timestamp' => 1700001300,
    'hash' => 'sha256:' . str_repeat('a', 64),
    'objectCount' => 1,
], JSON_UNESCAPED_SLASHES) . "\n";
file_put_contents($conflictRoot . '/journal.jsonl', $badLine, FILE_APPEND);
$conflictTimeline = (new RitaMirrorJournal($conflictRoot))->timeline();
check(count($conflictTimeline['conflicts']) === 1 && $conflictTimeline['conflicts'][0]['code'] === 'journal-duplicate', 'дубликат журнала показан как конфликт');
$conflictEntry = findEntry($conflictTimeline, '2');
check($conflictEntry !== null && $conflictEntry['conflict'] === true, 'конфликтная ревизия 2 помечена');
$conflictPlan = (new RitaMirrorPointRestore($conflictRoot))->plan(['at' => 1700001350]);
check($conflictPlan['conflicts'] !== [] && $conflictPlan['selected']['sequence'] === '1', 'конфликт не выбран: берётся предыдущая валидная ревизия 1');
$conflictExplicit = (new RitaMirrorPointRestore($conflictRoot))->restore(['epoch' => 'epoch-a', 'sequence' => '2']);
check($conflictExplicit['status'] === 'integrity-failed' && $conflictExplicit['reasonCode'] === 'journal-conflict', 'явная конфликтная ревизия не переключается');
check(state($conflictRoot)['sequence'] === '2', 'конфликт не изменил текущую ревизию');

// 13. Одиночный manifest этапа 21 восстанавливается по журналу.
$singleRoot = $tmp . '/single';
(new RitaMirrorScheduleTarget($singleRoot, 'test-source', 'knowledge', 'epoch-a'))->replicate(['a' => ['z' => null, 't' => 'Привет']], 1700001400, 'v1');
$singlePlan = (new RitaMirrorPointRestore($singleRoot))->plan(['at' => 1700001450]);
check($singlePlan['reachable'] === true && $singlePlan['selected']['sequence'] === '1' && $singlePlan['verified']['totalObjects'] === 1, 'одиночный manifest: точка достижима и сверена');
$singleRestore = (new RitaMirrorPointRestore($singleRoot))->restore(['at' => 1700001450]);
check($singleRestore['status'] === 'restored' && fullVerify($singleRoot)['result'] === 'match', 'одиночный manifest переключён и совпал');

// 14. Приватность отчёта восстановления: без путей и значений payload.
$restoreJson = json_encode($moved, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check(!str_contains($restoreJson, $tmp), 'в отчёте восстановления нет абсолютных путей');
check(!str_contains($restoreJson, 'obj-a') && !str_contains($restoreJson, '"n"'), 'в отчёте восстановления нет идентификаторов и значений payload');
$conflictJson = json_encode($conflictPlan, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check(!str_contains($conflictJson, $tmp), 'в плане конфликта нет абсолютных путей');

if ($failures > 0) {
    fwrite(STDERR, 'FAILED: ' . $failures . ' из ' . $checks . "\n");
    exit(1);
}
echo 'PASS: ' . $checks . "\n";
exit(0);
