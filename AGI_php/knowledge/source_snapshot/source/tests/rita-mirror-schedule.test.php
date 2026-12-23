<?php
declare(strict_types=1);

/**
 * Функциональная проверка расписания зеркала Риты на настоящем SQLite и настоящем
 * файловом каталоге цели. Запускается из Rita/tests/rita-mirror-schedule.test.mjs,
 * потому что исполнителю разрешён только php -l.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorScheduler.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorScheduleTarget.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-schedule-' . bin2hex(random_bytes(6));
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
function jobCount(PDO $pdo): int
{
    return (int)$pdo->query('SELECT COUNT(*) FROM rita_mirror_schedule_job')->fetchColumn();
}

// 1. Расписание срабатывает по интервалу и не дублирует задание при повторном tick.
$pdo = openScheduler($tmp . '/one.sqlite');
$s = new RitaMirrorScheduler($pdo);
$s->configure('replicate', ['interval_seconds' => 300, 'max_pending' => 5, 'max_attempts' => 3], 1000);
$s->configure('verify', ['interval_seconds' => 900, 'max_pending' => 5, 'max_attempts' => 3], 1000);
$r = $s->tick(1000);
check(count($r['enqueued']) === 2, 'tick(1000): replicate и verify поставлены');
check($r['lagKnown'] === false, 'до первого успеха отставание неизвестно, а не ноль');
check(jobCount($pdo) === 2, 'после первого tick две строки заданий');
$r = $s->tick(1050);
check(count($r['enqueued']) === 0, 'tick(1050): частота не превышена');
check(jobCount($pdo) === 2, 'повторный tick не создал дубликатов');
$r = $s->tick(1300);
check(count($r['enqueued']) === 1 && $r['enqueued'][0]['kind'] === 'replicate', 'tick(1300): следующая репликация по интервалу');
check(jobCount($pdo) === 3, 'ровно одна новая строка на новый интервал');
$r = $s->tick(1300);
check(count($r['enqueued']) === 0, 'тот же слот не создаёт новую строку');
check(jobCount($pdo) === 3, 'число строк не выросло при повторе');

// 2. Отставание тормозит сверку, а снятие отставания снова её разрешает.
$pdo = openScheduler($tmp . '/two.sqlite');
$s = new RitaMirrorScheduler($pdo);
$s->configure('replicate', ['enabled' => 0], 1000);
$s->configure('verify', ['interval_seconds' => 10, 'max_lag_seconds' => 60, 'max_pending' => 5], 1000);
$s->observeLag(120, 1000, 'replicate');
$r = $s->tick(1005);
check(count($r['enqueued']) === 0, 'отставание 120 с при пороге 60 с не ставит сверку');
check($r['lagSeconds'] === 120 && $r['lagKnown'] === true, 'отставание известно и равно 120 с');
check(count(array_filter($r['skipped'], fn(array $x): bool => $x['kind'] === 'verify' && $x['reason'] === 'lag')) === 1, 'причина пропуска — lag');
$s->observeLag(5, 1006, 'replicate');
$r = $s->tick(1006);
check(count($r['enqueued']) === 1 && $r['enqueued'][0]['kind'] === 'verify', 'после снижения отставания сверка поставлена');
check($r['lagSeconds'] === 5, 'отставание снизилось до 5 с');

// 3. Переполнение очереди останавливает новые задания (backpressure).
$pdo = openScheduler($tmp . '/three.sqlite');
$s = new RitaMirrorScheduler($pdo);
$s->configure('replicate', ['interval_seconds' => 10, 'max_pending' => 1], 1000);
$s->configure('verify', ['enabled' => 0], 1000);
check(count($s->tick(1000)['enqueued']) === 1, 'первое задание поставлено');
$r = $s->tick(1011);
check(count($r['enqueued']) === 0, 'при одном ожидающем задании новое не ставится');
check(count(array_filter($r['skipped'], fn(array $x): bool => $x['kind'] === 'replicate' && $x['reason'] === 'backlog')) === 1, 'причина — backlog');
check(jobCount($pdo) === 1, 'очередь не выросла');

// 4. Повтор использует ту же строку и заканчивается после max_attempts, без бесконечности.
$pdo = openScheduler($tmp . '/four.sqlite');
$s = new RitaMirrorScheduler($pdo);
$s->configure('replicate', ['interval_seconds' => 10, 'max_pending' => 5, 'max_attempts' => 2], 2000);
$s->configure('verify', ['enabled' => 0], 2000);
$s->tick(2000);
$job = $s->claim('test-worker', 2000);
check($job !== null && $job['attempts'] === 1 && $job['status'] === 'running', 'первое взятие: attempts=1');
$retry = $s->fail($job['id'], 'NETWORK', 2000);
check($retry['status'] === 'queued' && $retry['attempts'] === 1 && $retry['id'] === $job['id'], 'повтор — та же строка, снова queued');
check($s->claim('test-worker', 2001) === null, 'до backoff задание не берётся');
check(jobCount($pdo) === 1, 'повтор не создал вторую строку');
$r = $s->tick(2001);
check(count($r['enqueued']) === 0, 'tick во время backoff не ставит дубль');
check(jobCount($pdo) === 1, 'по-прежнему одна строка');
$job2 = $s->claim('test-worker', 2031);
check($job2 !== null && $job2['attempts'] === 2 && $job2['id'] === $job['id'], 'второе взятие той же строки: attempts=2');
$final = $s->fail($job2['id'], 'NETWORK', 2031);
check($final['status'] === 'failed' && $final['attempts'] === 2, 'после max_attempts задание окончательно failed');
$again = $s->fail($job2['id'], 'NETWORK', 2032);
check($again['status'] === 'failed' && $again['attempts'] === 2, 'повторный fail не увеличивает попытки');
check(jobCount($pdo) === 1, 'в журнале одна строка задания, без дублей повтора');

// 5. Настоящая цель: снимок, manifest, hash и обнаружение порчи.
$targetDir = $tmp . '/target';
$target = new RitaMirrorScheduleTarget($targetDir, 'test-source', 'knowledge', 'epoch-a');
$snapshot = ['b' => [3, 2, 1], 'a' => ['z' => null, 'a' => 'Привет']];
$first = $target->replicate($snapshot, 1700000000, 'v1');
check($first['status'] === 'complete' && $first['sequence'] === '1', 'снимок опубликован как ревизия 1');
check($target->verify()['result'] === 'match', 'сразу после записи сверка даёт match');
$second = $target->replicate($snapshot, 1700000001, 'v1');
check($second['status'] === 'unchanged' && $second['sequence'] === '1', 'те же байты не создают новую ревизию');
$changed = $snapshot;
$changed['a']['a'] = 'Пока';
$third = $target->replicate($changed, 1700000002, 'v1');
check($third['status'] === 'complete' && $third['sequence'] === '2', 'изменение создаёт ревизию 2');
check($target->verify()['result'] === 'match', 'ревизия 2 проходит сверку');
file_put_contents($targetDir . '/revisions/epoch-a/2/objects/snapshot', 'x', FILE_APPEND);
$broken = $target->verify();
check($broken['result'] === 'mismatch' && $broken['reasonCode'] === 'payload-hash-mismatch', 'порча байтов обнаружена как payload-hash-mismatch');

// 6. Задание расписания проходит настоящий путь до цели: replicate → done → verify match.
$pdo = openScheduler($tmp . '/five.sqlite');
$s = new RitaMirrorScheduler($pdo);
$s->configure('replicate', ['interval_seconds' => 10, 'max_pending' => 2], 3000);
$s->configure('verify', ['enabled' => 0], 3000);
$s->tick(3000);
$ran = $s->runDue(fn(array $job, int $at): array => $target->replicate(['n' => 2, 'm' => 1], $at, 'v2'), 'test-worker', 3000);
check($ran !== null && $ran['job']['status'] === 'done', 'задание расписания выполнено через настоящий обработчик');
check($target->verify()['result'] === 'match', 'результат задания проверяется настоящей сверкой');

if ($failures > 0) {
    fwrite(STDERR, 'FAILED: ' . $failures . ' из ' . $checks . "\n");
    exit(1);
}
echo 'PASS: ' . $checks . "\n";
exit(0);
