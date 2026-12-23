<?php
declare(strict_types=1);

/**
 * Функциональная проверка нескольких целей зеркала и кворума: три согласованные копии,
 * две из трёх, одна из трёх, конфликт версий и полная недоступность. Отдельно проверяется,
 * что испорченная цель не голосует, одиночная копия не объявляется кворумом, а пути и
 * значения без нужды не попадают в результат. Запускается из
 * Rita/tests/rita-mirror-quorum.test.mjs.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSetTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorQuorum.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-quorum-' . bin2hex(random_bytes(6));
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
function publish(string $root, array $rows, int $now = 1700000000, string $version = 'v1'): array
{
    return (new RitaMirrorSetTarget($root, 'test-source', 'knowledge', 'epoch-a'))->replicate($rows, $now, $version);
}
function appendToObject(string $root, string $id, string $suffix = 'x'): void
{
    file_put_contents($root . '/revisions/epoch-a/1/objects/' . $id, $suffix, FILE_APPEND);
}
/** @param list<array{id:string,root:string}> $targets */
function quorum(array $targets): RitaMirrorQuorum
{
    return new RitaMirrorQuorum($targets);
}

// 1. Три согласованные копии: кворум есть, все цели здоровы и совпадают.
$r1 = $tmp . '/one';
$r2 = $tmp . '/two';
$r3 = $tmp . '/three';
publish($r1, objects(6));
publish($r2, objects(6));
publish($r3, objects(6));
$three = quorum([
    ['id' => 'a', 'root' => $r1],
    ['id' => 'b', 'root' => $r2],
    ['id' => 'c', 'root' => $r3],
])->verify(['mode' => 'full']);
check($three['result'] === 'match' && $three['reasonCode'] === null, 'три согласованные копии: match');
check($three['quorum'] === true && $three['quorumReason'] === 'all-targets-agree', 'три согласованные копии дают кворум');
check($three['totalTargets'] === 3 && $three['availableTargets'] === 3 && $three['healthyTargets'] === 3, 'все три цели доступны и здоровы');
check($three['requiredTargets'] === 2 && $three['majorityCount'] === 3, 'для трёх целей нужно две, совпали три');
check(count($three['revisionGroups']) === 1 && $three['revisionGroups'][0]['count'] === 3, 'одна группа ревизий из трёх целей');
check($three['revisionGroups'][0]['targets'] === ['a', 'b', 'c'], 'группа называет все метки целей');
check(is_string($three['majorityHash']) && str_starts_with($three['majorityHash'], 'sha256:'), 'hash большинства — sha256 ревизии');

// 2. Две из трёх: одна цель испорчена, но две здоровые совпадают — кворум по большинству.
$rCorrupt = $tmp . '/corrupt';
publish($rCorrupt, objects(6));
appendToObject($rCorrupt, 'obj-000');
$twoHealthy = quorum([
    ['id' => 'a', 'root' => $r1],
    ['id' => 'b', 'root' => $r2],
    ['id' => 'c', 'root' => $rCorrupt],
])->verify(['mode' => 'full']);
check($twoHealthy['result'] === 'majority' && $twoHealthy['quorum'] === true, 'две здоровые из трёх дают кворум по большинству');
check($twoHealthy['availableTargets'] === 3 && $twoHealthy['healthyTargets'] === 2, 'испорченная цель доступна, но не голосует');
check($twoHealthy['majorityCount'] === 2 && count($twoHealthy['revisionGroups']) === 1, 'большинство — две одинаковые ревизии');
$corruptTarget = $twoHealthy['targets'][2];
check($corruptTarget['id'] === 'c' && $corruptTarget['result'] === 'mismatch', 'испорченная цель отмечена mismatch');
check($corruptTarget['reasonCode'] === 'payload-hash-mismatch', 'причина порчи — payload-hash-mismatch');

// 3. Две из трёх при недоступной третьей: две доступные и здоровые совпадают.
$missing = $tmp . '/missing-node';
$twoAvailable = quorum([
    ['id' => 'a', 'root' => $r1],
    ['id' => 'b', 'root' => $r2],
    ['id' => 'c', 'root' => $missing],
])->verify(['mode' => 'full']);
check($twoAvailable['result'] === 'majority' && $twoAvailable['quorum'] === true, 'две доступные из трёх дают кворум');
check($twoAvailable['availableTargets'] === 2 && $twoAvailable['healthyTargets'] === 2, 'недоступная цель не считается здоровой');
check(($twoAvailable['targets'][2]['result'] ?? null) === 'unavailable', 'недоступная цель отмечена unavailable');
check($twoAvailable['requiredTargets'] === 2 && $twoAvailable['majorityCount'] === 2, 'двух из трёх достаточно, третья не голосует');

// 4. Одна из трёх: кворума нет, даже если единственная доступная цель исправна.
$one = quorum([
    ['id' => 'a', 'root' => $r1],
    ['id' => 'b', 'root' => $tmp . '/missing-b'],
    ['id' => 'c', 'root' => $tmp . '/missing-c'],
])->verify(['mode' => 'full']);
check($one['result'] === 'insufficient' && $one['quorum'] === false, 'одна из трёх не даёт кворума');
check($one['reasonCode'] === 'not-enough-nodes' && $one['quorumReason'] === 'fewer-than-required-healthy-targets', 'причина — не хватает здоровых целей');
check($one['availableTargets'] === 1 && $one['healthyTargets'] === 1 && $one['majorityCount'] === 1, 'доступна и здорова одна цель');

// 5. Конфликт: две доступные цели с разными ревизиями, большинства нет.
$rOther = $tmp . '/other';
publish($rOther, objects(6, '-другая'));
$conflict = quorum([
    ['id' => 'a', 'root' => $r1],
    ['id' => 'b', 'root' => $rOther],
    ['id' => 'c', 'root' => $missing],
])->verify(['mode' => 'full']);
check($conflict['result'] === 'conflict' && $conflict['quorum'] === false, 'две разные ревизии — конфликт без кворума');
check($conflict['reasonCode'] === 'revisions-differ' && $conflict['quorumReason'] === 'no-strict-majority', 'причина — нет строгого большинства');
check(count($conflict['revisionGroups']) === 2 && $conflict['majorityCount'] === 1, 'обе версии сохранены и показаны отдельными группами');
$conflictHashes = array_map(static fn(array $g): string => (string)$g['hash'], $conflict['revisionGroups']);
check(count(array_unique($conflictHashes)) === 2, 'в конфликте две разные группы hash');

// 6. Три разные ревизии — тоже конфликт, ни одна не выбирается «правдой».
$rThird = $tmp . '/third';
publish($rThird, objects(6, '-третья'));
$allDifferent = quorum([
    ['id' => 'a', 'root' => $r1],
    ['id' => 'b', 'root' => $rOther],
    ['id' => 'c', 'root' => $rThird],
])->verify(['mode' => 'full']);
check($allDifferent['result'] === 'conflict' && $allDifferent['quorum'] === false, 'три разные ревизии — конфликт');
check(count($allDifferent['revisionGroups']) === 3, 'в конфликте показаны все три ревизии');

// 7. Полная недоступность: кворума нет и данных нет.
$none = quorum([
    ['id' => 'a', 'root' => $tmp . '/none-a'],
    ['id' => 'b', 'root' => $tmp . '/none-b'],
    ['id' => 'c', 'root' => $tmp . '/none-c'],
])->verify(['mode' => 'full']);
check($none['result'] === 'unavailable' && $none['quorum'] === false, 'полная недоступность — unavailable без кворума');
check($none['reasonCode'] === 'all-targets-unavailable' && $none['quorumReason'] === 'no-available-targets', 'причина — все цели недоступны');
check($none['availableTargets'] === 0 && $none['healthyTargets'] === 0 && $none['majorityHash'] === null, 'нет ни одной доступной цели и hash большинства');

// 8. Одиночная цель — обычная сверка, но не кворум.
$single = quorum([['id' => 'only', 'root' => $r1]])->verify(['mode' => 'full']);
check($single['result'] === 'match' && $single['quorum'] === false, 'одна цель не объявляется кворумом');
check($single['quorumReason'] === 'single-target' && $single['totalTargets'] === 1, 'одиночная цель отмечена отдельно');
check($single['mode'] === 'full' && $single['checkedObjects'] === 6, 'одиночная цель сохраняет обычные поля сверки');
check(array_key_exists('mismatches', $single) && $single['mismatches'] === [], 'одиночная сверка сохраняет список расхождений');

// 9. Запись в несколько целей: одинаковый набор и одинаковый hash ревизии.
$copyA = $tmp . '/copy-a';
$copyB = $tmp . '/copy-b';
$copyC = $tmp . '/copy-c';
$replicated = quorum([$copyA, $copyB, $copyC])->replicate(objects(5, '-копия'), 1700000100, 'v1');
check($replicated['status'] === 'complete' && $replicated['replicatedTargets'] === 3, 'набор записан во все три цели');
check($replicated['divergentTargets'] === 1 && count($replicated['targets']) === 3, 'все три цели дали одинаковый hash');
$copies = quorum([$copyA, $copyB, $copyC])->verify(['mode' => 'full']);
check($copies['result'] === 'match' && $copies['quorum'] === true, 'записанные копии дают кворум');
check($copies['majorityCount'] === 3, 'все три записанные копии совпали');

// 10. Сбой одной записи не выдаётся за полный успех и не создаёт кворум.
$blocked = $tmp . '/blocked';
file_put_contents($blocked, 'not a directory');
$partial = quorum([
    ['id' => 'a', 'root' => $copyA],
    ['id' => 'b', 'root' => $copyB],
    ['id' => 'c', 'root' => $blocked . '/inside'],
])->replicate(objects(5, '-копия'), 1700000200, 'v2');
check($partial['status'] === 'partial' && $partial['replicatedTargets'] === 2, 'сбой одной цели — partial, а не complete');
check(($partial['targets'][2]['status'] ?? null) === 'failed' && is_string($partial['targets'][2]['errorCode']), 'сбой цели содержит короткий код ошибки, не путь');

// 11. В результате нет абсолютных путей и значений payload.
$json = json_encode($three, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check(!str_contains((string)$json, $tmp), 'в результате кворума нет абсолютных путей');
check(!str_contains((string)$json, 'значение '), 'в результате кворума нет значений payload');
$targetIds = array_column($three['targets'], 'id');
check($targetIds === ['a', 'b', 'c'], 'в результате только метки целей');

// 12. Неверная конфигурация отклоняется, а не подменяется молча.
$errors = 0;
foreach ([
    [],
    [['id' => 'a', 'root' => $r1], ['id' => 'a', 'root' => $r2]],
    [['id' => 'a', 'root' => $r1], ['id' => 'b', 'root' => $r1]],
    [$tmp . '/x1', $tmp . '/x2', $tmp . '/x3', $tmp . '/x4'],
] as $bad) {
    try {
        new RitaMirrorQuorum($bad);
    } catch (InvalidArgumentException) {
        $errors++;
    }
}
check($errors === 4, 'пустой список, повтор метки, повтор каталога и четыре цели отклонены');

if ($failures > 0) {
    fwrite(STDERR, 'FAILED: ' . $failures . ' из ' . $checks . "\n");
    exit(1);
}
echo 'PASS: ' . $checks . "\n";
exit(0);
