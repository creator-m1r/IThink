<?php
declare(strict_types=1);

/**
 * Функциональная проверка метрик зеркала Риты: отставание растёт и снижается, время последней
 * сверки берётся из настоящих заданий, RPO отражает состояние цели и не выдаёт асинхронную
 * репликацию за «синхронно». Запускается из Rita/tests/rita-mirror-metrics.test.mjs.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorScheduler.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorScheduleTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorMetrics.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-metrics-' . bin2hex(random_bytes(6));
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
function openMirrorMetrics(string $file): PDO
{
    $pdo = new PDO('sqlite:' . $file, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('PRAGMA busy_timeout=5000');
    return $pdo;
}

// 1. Пока нет ни наблюдения, ни успешной репликации, лаг и RPO неизвестны — не ноль.
$pdo = openMirrorMetrics($tmp . '/initial.sqlite');
$s = new RitaMirrorScheduler($pdo);
$m = new RitaMirrorMetrics($s);
$r = $m->snapshot(1000);
check($r['replication']['lagSeconds'] === null, 'без данных лаг неизвестен');
check($r['replication']['lagKnown'] === false, 'lagKnown=false, а не поддельный ноль');
check($r['rpo']['seconds'] === null && $r['rpo']['known'] === false, 'RPO неизвестен, а не ноль');
check($r['rpo']['basis'] === 'unknown', 'причина неизвестного RPO — unknown');
check($r['verification']['result'] === 'never', 'сверки ещё не было');
check($r['verification']['lastAttemptAt'] === null, 'время последней сверки отсутствует');
check($r['health']['state'] === 'unknown', 'состояние unknown');
check($r['mode'] === 'asynchronous' && $r['synchronous'] === false, 'репликация не выдаётся за синхронную');

// 2. Наблюдаемый лаг растёт и снижается; RPO следует за реальным отставанием.
$s->observeLag(10, 1000, 'replicate');
$r = $m->snapshot(1000);
check($r['replication']['lagSeconds'] === 10 && $r['replication']['lagKnown'] === true, 'лаг 10 с');
check($r['rpo']['seconds'] === 10 && $r['rpo']['recoverableAt'] === 990, 'RPO 10 с, точка восстановления 990');
check($r['health']['state'] === 'lagging', 'состояние lagging при отставании');
check($r['synchronous'] === false, 'лаг 10 с — не синхронно');
$s->observeLag(60, 1001, 'replicate');
$r = $m->snapshot(1001);
check($r['replication']['lagSeconds'] === 60 && $r['rpo']['seconds'] === 60, 'лаг вырос до 60 с, RPO тоже');
$s->observeLag(5, 1002, 'replicate');
$r = $m->snapshot(1002);
check($r['replication']['lagSeconds'] === 5 && $r['rpo']['seconds'] === 5, 'лаг снизился до 5 с, RPO тоже');
check($r['rpo']['recoverableAt'] === 997, 'точка восстановления сдвинулась к 997');

// 3. После успешной репликации лаг не замирает нулём: он растёт со временем от последнего успеха.
$pdo = openMirrorMetrics($tmp . '/replicate.sqlite');
$s = new RitaMirrorScheduler($pdo);
$m = new RitaMirrorMetrics($s);
$targetDir = $tmp . '/target';
$target = new RitaMirrorScheduleTarget($targetDir, 'test-source', 'knowledge', 'epoch-a');
$s->configure('replicate', ['interval_seconds' => 100000, 'max_pending' => 5], 1090);
$s->configure('verify', ['enabled' => 0], 1090);
$s->tick(1100);
$ran = $s->runDue(fn(array $job, int $at): array => $target->replicate(['n' => 1], $at, 'v1'), 'test-worker', 1100);
check($ran !== null && $ran['job']['status'] === 'done', 'репликация выполнена через настоящее задание');
$r = $m->snapshot(1100);
check($r['replication']['lagSeconds'] === 0 && $r['rpo']['seconds'] === 0, 'сразу после успеха лаг 0');
check($r['replication']['lastSuccessAt'] === 1100, 'время последней успешной репликации 1100');
check($r['health']['state'] === 'current', 'сразу после успеха состояние current');
check($r['rpo']['trusted'] === false, 'без сверки RPO — оценка, а не гарантия');
$r = $m->snapshot(1112);
check($r['replication']['lagSeconds'] === 12 && $r['rpo']['seconds'] === 12, 'через 12 с лаг 12 с, а не замерший 0');
check($r['rpo']['recoverableAt'] === 1100, 'точка восстановления — время последнего успеха');
$r = $m->snapshot(1130);
check($r['replication']['lagSeconds'] === 30 && $r['rpo']['seconds'] === 30, 'лаг растёт до 30 с');
$s->observeLag(3, 1131, 'replicate');
$r = $m->snapshot(1131);
check($r['replication']['lagSeconds'] === 3 && $r['rpo']['seconds'] === 3, 'наблюдение снижает лаг до 3 с');

// 4. Время последней сверки и результат берутся из настоящего задания сверки.
$s->configure('replicate', ['enabled' => 0], 1131);
$s->configure('verify', ['interval_seconds' => 10, 'max_pending' => 5, 'enabled' => 1], 1131);
$s->tick(1140);
$ran = $s->runDue(fn(array $job, int $at): array => $target->verify(), 'test-worker', 1140);
check($ran !== null && $ran['job']['status'] === 'done', 'сверка выполнена через настоящее задание');
$r = $m->snapshot(1140);
check($r['verification']['result'] === 'match', 'результат сверки — match');
check($r['verification']['lastAttemptAt'] === 1140, 'время последней сверки 1140');
check($r['verification']['lastSuccessAt'] === 1140, 'время успешной сверки 1140');
check($r['rpo']['trusted'] === true, 'после сверки текущая реплика подтверждена');
check($r['health']['state'] === 'lagging' && $r['synchronous'] === false, 'подтверждённая реплика всё равно асинхронная');
check($r['rpo']['guarantee'] === false, 'RPO остаётся оценкой, не гарантией');

// 5. Порча цели: сверка mismatch, RPO становится неизвестным, состояние degraded.
file_put_contents($targetDir . '/revisions/epoch-a/1/objects/snapshot', 'x', FILE_APPEND);
$s->tick(1151);
$ran = $s->runDue(fn(array $job, int $at): array => $target->verify(), 'test-worker', 1151);
check($ran !== null && $ran['job']['status'] === 'done', 'сверка испорченной цели выполнена');
$r = $m->snapshot(1151);
check($r['verification']['result'] === 'mismatch', 'результат сверки — mismatch');
check($r['verification']['reasonCode'] === 'payload-hash-mismatch', 'причина — payload-hash-mismatch');
check($r['verification']['lastAttemptAt'] === 1151, 'время последней сверки обновилось');
check($r['verification']['lastSuccessAt'] === 1140, 'время последней успешной сверки осталось 1140');
check($r['rpo']['seconds'] === null && $r['rpo']['known'] === false, 'при порче RPO неизвестен, а не ноль');
check($r['rpo']['basis'] === 'verification-failed', 'причина неизвестного RPO — verification-failed');
check($r['health']['state'] === 'degraded' && $r['health']['verificationBroken'] === true, 'состояние degraded');
check($r['synchronous'] === false, 'порча не выдаётся за синхронность');

// 6. Восстановление: новая ревизия и успешная сверка снова дают известный RPO.
$s->configure('replicate', ['enabled' => 1, 'interval_seconds' => 10], 1160);
$s->tick(1160);
$ran = $s->runDue(fn(array $job, int $at): array => $target->replicate(['n' => 2], $at, 'v2'), 'test-worker', 1160);
check($ran !== null && $ran['job']['status'] === 'done', 'восстановительная репликация выполнена');
$r = $m->snapshot(1160);
check($r['rpo']['seconds'] === null && $r['health']['state'] === 'degraded', 'до сверки новая ревизия ещё не подтверждена');
$s->configure('replicate', ['enabled' => 0], 1160);
$s->tick(1170);
$ran = $s->runDue(fn(array $job, int $at): array => $target->verify(), 'test-worker', 1170);
check($ran !== null && $ran['job']['status'] === 'done', 'сверка восстановленной цели выполнена');
$r = $m->snapshot(1170);
check($r['verification']['result'] === 'match' && $r['verification']['lastSuccessAt'] === 1170, 'сверка снова match в 1170');
check($r['rpo']['seconds'] === 10 && $r['rpo']['known'] === true, 'RPO снова известен: 10 с отставания');
check($r['rpo']['trusted'] === true, 'новая ревизия подтверждена сверкой');
check($r['health']['state'] === 'lagging' && $r['health']['verificationBroken'] === false, 'состояние восстановлено');
check($r['synchronous'] === false, 'и после восстановления не «синхронно»');

if ($failures > 0) {
    fwrite(STDERR, 'FAILED: ' . $failures . ' из ' . $checks . "\n");
    exit(1);
}
echo 'PASS: ' . $checks . "\n";
exit(0);
