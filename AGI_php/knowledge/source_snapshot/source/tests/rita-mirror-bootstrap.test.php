<?php
declare(strict_types=1);

/**
 * Функциональная проверка первичного бутстрапа зеркала Риты: снимок и граница журнала,
 * запись во время загрузки, повторная идемпотентная загрузка и прерывание с продолжением.
 * Запускается из Rita/tests/rita-mirror-bootstrap.test.mjs.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorBootstrap.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSetTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorJournal.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-bootstrap-' . bin2hex(random_bytes(6));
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

/** Источник с журналом версий: запись меняет содержимое и версию. */
final class FakeSource
{
    public int $writes = 0;
    private int $revision = 1;

    public function __construct(private array $objects) {}

    public function snapshot(): array
    {
        $tables = [];
        $top = [];
        foreach ($this->objects as $id => $value) {
            if (str_starts_with((string)$id, 'table.')) $tables[substr((string)$id, 6)] = $value;
            else $top[(string)$id] = $value;
        }
        return ['format' => 'fake-kb/1', 'version' => 'v' . $this->revision, 'tables' => $tables] + $top;
    }

    public function append(string $id, array $row): void
    {
        $this->objects[$id][] = $row;
        $this->revision++;
        $this->writes++;
    }
}

function writerFor(string $root): callable
{
    return static fn(array $objects, int $at, array $options): array => (new RitaMirrorSetTarget($root))->replicate($objects, $at, null, $options);
}

function revisions(string $root): int
{
    $dir = $root . '/revisions/epoch-1';
    if (!is_dir($dir)) return 0;
    $count = 0;
    foreach (scandir($dir) ?: [] as $name) if (preg_match('/^[1-9][0-9]{0,19}$/', $name) === 1) $count++;
    return $count;
}

function currentSequence(string $root): ?string
{
    $bytes = @file_get_contents($root . '/current.json');
    if ($bytes === false) return null;
    $data = json_decode($bytes, true);
    return is_array($data) && isset($data['sequence']) ? (string)$data['sequence'] : null;
}

function objectRowsAt(string $root, string $sequence, string $id): ?array
{
    $bytes = @file_get_contents($root . '/revisions/epoch-1/' . $sequence . '/objects/' . $id);
    if ($bytes === false) return null;
    $data = json_decode($bytes, true);
    return is_array($data) ? $data : null;
}

function objectRows(string $root, string $id): ?array
{
    $sequence = currentSequence($root);
    if ($sequence === null) return null;
    return objectRowsAt($root, $sequence, $id);
}

function verifyFull(string $root): array
{
    return (new RitaMirrorSampledVerify())->verify($root, ['mode' => 'full']);
}

$source = new FakeSource([
    'knowledge' => [['id' => 1, 'text' => 'правило']],
    'table.learned' => [['id' => 1, 'answer' => 'да']],
]);
$root = $tmp . '/target';
$bootstrap = new RitaMirrorBootstrap($root);
$writer = writerFor($root);

// 1. Запись во время бутстрапа: после первого чтения, до публикации. Она не попадает
//    в первый снимок, но второй проход находит её и публикует догон без потери.
$injected = false;
$first = $bootstrap->run(
    fn(): array => $source->snapshot(),
    $writer,
    [
        'now' => 1700400000,
        'afterSnapshot' => static function (int $pass) use (&$injected, $source): void {
            if ($injected) return;
            $injected = true;
            $source->append('knowledge', ['id' => 2, 'text' => 'записано во время загрузки']);
            $source->append('table.learned', ['id' => 2, 'answer' => 'нет']);
        },
    ],
);

check($first['status'] === 'complete' && $first['ok'] === true, 'первый бутстрап завершён');
check($first['reasonCode'] === null, 'первый бутстрап без причины отказа');
check($first['passes'] >= 3, 'бутстрап перечитал источник после записи на стыке');
check($first['published'] >= 2, 'снимок и догон опубликованы отдельными ревизиями');
check(count($first['publishes']) === $first['published'], 'отчёт перечисляет все публикации');
check($first['markerWritten'] === true, 'граница журнала записана после стабилизации');
check(($first['publishes'][0]['stage'] ?? null) === 'snapshot', 'первая публикация — снимок');
check(($first['publishes'][1]['stage'] ?? null) === 'catch-up', 'вторая публикация — догон записей');
check(revisions($root) === $first['published'], 'число ревизий совпало с числом публикаций');

$marker = $bootstrap->marker();
$verify = verifyFull($root);
check(is_array($marker) && $marker['schemaVersion'] === RitaMirrorBootstrap::SCHEMA, 'маркер границы имеет свою схему');
check(($marker['status'] ?? null) === 'complete', 'маркер границы завершён');
check(($marker['boundary']['token'] ?? null) === $verify['hash'], 'граница совпала с hash текущей ревизии');
check(($marker['boundary']['sourceVersion'] ?? null) === 'v3', 'граница запомнила версию источника');
check(($marker['target']['sequence'] ?? null) === currentSequence($root), 'граница указывает текущую ревизию цели');
check($verify['result'] === 'match' && $verify['checkedObjects'] === $verify['totalObjects'], 'цель после бутстрапа сверена полностью');
check($marker['journal']['present'] === true && $marker['journal']['entries'] === $first['published'], 'журнал цели содержит все публикации');

$knowledge = objectRows($root, 'knowledge');
$learned = objectRows($root, 'table.learned');
$snapshotKnowledge = objectRowsAt($root, '1', 'knowledge');
check(is_array($snapshotKnowledge) && count($snapshotKnowledge) === 1, 'первый снимок не содержал запись, сделанную после чтения');
check(is_array($knowledge) && count($knowledge) === 2 && ($knowledge[1]['text'] ?? null) === 'записано во время загрузки', 'запись во время бутстрапа попала в зеркало догоном');
check(is_array($learned) && count($learned) === 2, 'вторая таблица тоже догнала запись на стыке');

$sequenceAfterFirst = currentSequence($root);
$revisionsAfterFirst = revisions($root);

// 2. Повтор идемпотентен: ни новой ревизии, ни новой записи журнала, маркер не переписан.
$second = $bootstrap->run(fn(): array => $source->snapshot(), $writer, ['now' => 1700400100]);
check($second['status'] === 'unchanged' && $second['ok'] === true, 'повторный бутстрап распознан как неизменный');
check($second['published'] === 0, 'повтор не опубликовал новую ревизию');
check($second['markerWritten'] === false, 'повтор не переписал границу');
check($second['passes'] === 2, 'повтор сделал два одинаковых чтения');
check(currentSequence($root) === $sequenceAfterFirst, 'ревизия цели после повтора та же');
check(revisions($root) === $revisionsAfterFirst, 'число ревизий после повтора то же');
check($bootstrap->marker()['boundary']['token'] === $marker['boundary']['token'], 'граница после повтора та же');

// 3. Прерывание после публикации: маркер не двигается, цель остаётся целой.
$source->append('knowledge', ['id' => 3, 'text' => 'после снимка']);
$interrupted = false;
try {
    $bootstrap->run(fn(): array => $source->snapshot(), $writer, [
        'now' => 1700400200,
        'afterPublish' => static function (int $round) use (&$interrupted): void {
            if ($interrupted) return;
            $interrupted = true;
            throw new RuntimeException('обрыв после публикации');
        },
    ]);
    check(false, 'прерывание должно было остановить бутстрап');
} catch (RuntimeException $e) {
    check($e->getMessage() === 'обрыв после публикации', 'прерывание произошло после публикации');
}
$markerAfterInterrupt = $bootstrap->marker();
check(($markerAfterInterrupt['boundary']['token'] ?? null) === $marker['boundary']['token'], 'прерывание не сдвинуло границу');
check(currentSequence($root) !== $sequenceAfterFirst, 'прерванный прогон успел опубликовать снимок');
check(verifyFull($root)['result'] === 'match', 'цель после прерывания цела');
check(revisions($root) === $revisionsAfterFirst + 1, 'прерванный прогон не оставил лишних ревизий');

// Промежуточные файлы от прерванной публикации не считаются ревизией.
$epochDir = $root . '/revisions/epoch-1';
mkdir($epochDir . '/.tmp-interrupted', 0700, true);
file_put_contents($epochDir . '/.tmp-interrupted/manifest.json', '{"broken":');
file_put_contents($root . '/current.json.tmp-interrupted', '{"broken":');

// 4. Продолжение после прерывания: запись, сделанная после обрыва, добирается догоном.
$source->append('knowledge', ['id' => 4, 'text' => 'после обрыва']);
$resumed = $bootstrap->run(fn(): array => $source->snapshot(), $writer, ['now' => 1700400300]);
check($resumed['status'] === 'complete' && $resumed['ok'] === true, 'повтор после прерывания завершил загрузку');
check($resumed['published'] === 1, 'продолжение опубликовало ровно одну ревизию догона');
check(revisions($root) === $revisionsAfterFirst + 2, 'промежуточные .tmp-* не стали ревизией');
check(currentSequence($root) === (string)((int)$sequenceAfterFirst + 2), 'продолжение продолжило нумерацию ревизий');
$resumedMarker = $bootstrap->marker();
check($resumedMarker['boundary']['sourceVersion'] === 'v5', 'граница после продолжения — текущая версия источника');
check($resumedMarker['boundary']['sequence'] === currentSequence($root), 'граница после продолжения указывает на текущую ревизию');
$resumedKnowledge = objectRows($root, 'knowledge');
check(is_array($resumedKnowledge) && count($resumedKnowledge) === 4, 'обе записи после прерывания попали в зеркало');
check(($resumedKnowledge[2]['text'] ?? null) === 'после снимка', 'запись до обрыва сохранена');
check(($resumedKnowledge[3]['text'] ?? null) === 'после обрыва', 'запись после обрыва добрана');
check(verifyFull($root)['result'] === 'match', 'цель после продолжения сверена');

// 5. Повтор после продолжения снова идемпотентен.
$final = $bootstrap->run(fn(): array => $source->snapshot(), $writer, ['now' => 1700400400]);
check($final['status'] === 'unchanged' && $final['published'] === 0, 'повтор после продолжения ничего не пишет');
check($final['markerWritten'] === false, 'повтор после продолжения не переписал границу');

// 6. Испорченный маркер не выдаётся за границу: загрузка пишет новый.
file_put_contents($root . '/bootstrap.json', '{bad json');
$afterCorrupt = $bootstrap->run(fn(): array => $source->snapshot(), $writer, ['now' => 1700400500]);
check($afterCorrupt['status'] === 'complete' && $afterCorrupt['markerWritten'] === true, 'испорченный маркер перезаписан');
check($bootstrap->marker()['boundary']['token'] === verifyFull($root)['hash'], 'новая граница совпала с текущей ревизией');

$serialized = json_encode($first, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check(!str_contains($serialized, $tmp), 'в отчёте бутстрапа нет абсолютных путей');
check(!str_contains($serialized, 'записано во время загрузки'), 'в отчёте бутстрапа нет значений payload');

fwrite(STDOUT, 'PASSES: ' . $first['passes'] . "\n");
fwrite(STDOUT, 'PUBLISHED: ' . $first['published'] . "\n");
fwrite(STDOUT, 'REVISIONS: ' . revisions($root) . "\n");

if ($failures > 0) {
    fwrite(STDERR, 'FAILED: ' . $failures . ' из ' . $checks . "\n");
    exit(1);
}
echo 'PASS: ' . $checks . "\n";
exit(0);
