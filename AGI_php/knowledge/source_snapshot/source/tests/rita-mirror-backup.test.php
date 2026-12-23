<?php
declare(strict_types=1);

// Проверки серверного порта политики хранения. Запуск PHP исполнителю недоступен:
// выполнен только `php -l`; настоящий прогон — на стенде руководителя.

require __DIR__ . '/../brain/infra/mirror/RitaMirrorBackup.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

check(RitaMirrorBackup::estimateBytes([1000, 24]) === 1024 + 2 * 256 + 4096, 'оценка места');
check(RitaMirrorBackup::checkSpace(500, 499)['code'] === 'insufficient-space', 'нехватка места');
check(RitaMirrorBackup::checkSpace(500, null)['checked'] === false, 'место неизвестно — проверка не заявлена');
check(RitaMirrorBackup::independence(['independence' => 'unknown', 'checkedAt' => '2026-10-28T12:00:00.000Z'])['independence'] === 'unknown', 'без проверки unknown');

$thrown = false;
try {
    RitaMirrorBackup::independence(['independence' => 'separate-device']);
} catch (InvalidArgumentException $error) {
    $thrown = true;
}
check($thrown, 'независимость без даты и основания отклоняется');

$records = [
    ['id' => 'w1', 'createdAt' => '2026-10-01T10:00:00.000Z', 'verified' => true],
    ['id' => 'w2', 'createdAt' => '2026-10-02T10:00:00.000Z', 'verified' => true],
    ['id' => 'w3', 'createdAt' => '2026-10-03T10:00:00.000Z', 'verified' => false],
    ['id' => 'p1', 'createdAt' => '2026-09-01T10:00:00.000Z', 'verified' => true, 'pinned' => true],
];
$plan = RitaMirrorBackup::planRetention($records, ['levels' => [['name' => 'recent', 'keep' => 1]], 'minVerified' => 3]);
check(count($plan['remove']) === 0, 'единственная хорошая копия не удаляется');
check($plan['newestVerified'] === 'w2', 'последняя проверенная копия');
check(count(array_filter($plan['keep'], static fn($item): bool => $item['id'] === 'p1' && $item['reason'] === 'pinned')) === 1, 'закреплённая копия');

$many = [];
for ($day = 7; $day >= 1; $day--) {
    $many[] = ['id' => "d{$day}", 'createdAt' => sprintf('2026-10-0%dT10:00:00.000Z', $day), 'verified' => true];
}
$planned = RitaMirrorBackup::planRetention($many, ['levels' => [['name' => 'recent', 'keep' => 1], ['name' => 'daily', 'keep' => 2]], 'minVerified' => 1]);
check(array_map(static fn($item): string => $item['id'], $planned['remove']) === ['d5', 'd4', 'd3', 'd2', 'd1'], 'уровни хранения');

fwrite(STDOUT, "OK: серверные правила резервных копий\n");
