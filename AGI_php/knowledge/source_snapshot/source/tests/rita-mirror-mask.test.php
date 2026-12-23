<?php
declare(strict_types=1);

/**
 * Функциональная проверка маскирования персональных и секретных данных в зеркале Риты:
 * чувствительные значения скрыты, служебные поля и знания видны, manifest/журнал/экспорт
 * не содержат лишнего, а аудит показывает утечку в старой копии, не печатая значения.
 * Запускается из Rita/tests/rita-mirror-mask.test.mjs.
 */
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorMask.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSetTarget.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorSampledVerify.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorJournal.php';
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorExport.php';

$tmp = sys_get_temp_dir() . '/mir-mirror-mask-' . bin2hex(random_bytes(6));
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
function fullVerify(string $root): array
{
    return (new RitaMirrorSampledVerify())->verify($root, ['mode' => 'full']);
}
function makeTarget(string $root): RitaMirrorSetTarget
{
    return new RitaMirrorSetTarget($root, 'test-source', 'knowledge', 'epoch-a');
}

$marker = RitaMirrorMask::MARKER;
$raw = [
    'user' => 'user-42',
    'mail' => 'anna@example.org',
    'tel' => '+7 900 111-22-33',
    'request' => 'сделай стол 1200x800',
    'comment' => 'личное мнение клиента',
    'note' => 'заметка с адресом',
    'picture' => 'data:image/png;base64,AAAA',
    'token' => 'tok-live-abc-123',
    'password' => 'hunter2',
    'suffixToken' => 'suffix-token-value',
    'key' => 'raw-key-value',
];

$snapshot = [
    'format' => 'rita-kb/1',
    'version' => 'v-42',
    'tables' => [
        'feedback' => [[
            'id' => 'fb-1',
            'user_id' => $raw['user'],
            'email' => $raw['mail'],
            'phone' => $raw['tel'],
            'kind' => 'rating',
            'score' => 4,
            'status' => 'new',
            'at' => '2026-10-29T10:00:00Z',
            'request' => $raw['request'],
            'comment' => $raw['comment'],
            'text' => $raw['note'],
            'image' => $raw['picture'],
        ]],
        'example' => [['id' => 'ex-1', 'text' => 'бр осн 200x150x12', 'expect' => 'box', 'src' => 'kb']],
        'talk_reply' => [['id' => 'tr-1', 'act' => 'greet', 'text' => 'Привет! Чем помочь?', 'ord' => 1]],
        'product' => [['name' => 'стол', 'kind' => 'table', 'size' => '800']],
    ],
    'secrets' => [
        'api_token' => $raw['token'],
        'password' => $raw['password'],
        'access-token' => $raw['suffixToken'],
        'key' => $raw['key'],
        'service' => 'ok',
        'id' => 'svc-1',
        'hash' => 'sha256:abc',
    ],
    'learned' => [['feature' => 'f1', 'target' => 't1', 'delta' => 1]],
    'lexemes' => [['form' => 'брус', 'concept' => 'box', 'w' => 1.0, 'mode' => 'x', 'lang' => 'ru']],
];

// 1. Политика: чувствительное скрывается, служебное и знания остаются.
$masked = RitaMirrorMask::maskSnapshot($snapshot);
$maskedJson = json_encode($masked['snapshot'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
foreach ($raw as $label => $value) {
    check(!str_contains($maskedJson, $value), 'после маскирования нет значения: ' . $label);
}
$feedback = $masked['snapshot']['tables']['feedback'][0];
check($feedback['user_id'] === $marker && $feedback['email'] === $marker && $feedback['phone'] === $marker, 'персональные идентификаторы скрыты маркером');
check($feedback['request'] === $marker && $feedback['comment'] === $marker && $feedback['text'] === $marker, 'свободный текст персональной таблицы скрыт');
check($feedback['image'] === $marker, 'снимок в персональной таблице скрыт');
check($feedback['id'] === 'fb-1' && $feedback['kind'] === 'rating' && $feedback['score'] === 4 && $feedback['status'] === 'new' && $feedback['at'] === '2026-10-29T10:00:00Z', 'служебные поля персональной таблицы видны');
check($masked['snapshot']['tables']['example'][0]['text'] === 'бр осн 200x150x12', 'текст примера базы знаний не скрыт');
check($masked['snapshot']['tables']['talk_reply'][0]['text'] === 'Привет! Чем помочь?', 'текст ответа Риты не скрыт');
check($masked['snapshot']['tables']['product'][0]['name'] === 'стол', 'название изделия видно');
check($masked['snapshot']['secrets']['api_token'] === $marker && $masked['snapshot']['secrets']['password'] === $marker, 'секреты скрыты в любом объекте');
check($masked['snapshot']['secrets']['access-token'] === $marker, 'секрет по суффиксу -token скрыт');
check($masked['snapshot']['secrets']['key'] === $marker, 'поле key скрыто');
check($masked['snapshot']['secrets']['service'] === 'ok' && $masked['snapshot']['secrets']['id'] === 'svc-1' && $masked['snapshot']['secrets']['hash'] === 'sha256:abc', 'служебные поля секретного объекта видны');
check($masked['sensitiveValues'] === 11 && $masked['maskedValues'] === 11, 'все одиннадцать чувствительных значений скрыты');
$reportJson = json_encode($masked, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
foreach ($raw as $label => $value) {
    check(!str_contains($reportJson, $value), 'в отчёте маскирования нет значения: ' . $label);
}
check(in_array('table.feedback.user_id', $masked['fields'], true), 'отчёт называет поле user_id');
check(in_array('table.feedback.image', $masked['fields'], true), 'отчёт называет поле image');
check(in_array('secrets.api_token', $masked['fields'], true), 'отчёт называет поле api_token');
check(!in_array('table.example.text', $masked['fields'], true), 'служебный текст примера не объявлен чувствительным');

// 2. Настоящий путь: раскладка снимка скрывает данные до записи ревизии.
$target = $tmp . '/masked';
$objects = RitaMirrorSetTarget::fromSnapshot($snapshot);
$written = makeTarget($target)->replicate($objects, 1700000100, 'v-42');
check($written['status'] === 'complete', 'ревизия с маскированием записана');
$feedbackFile = (string)file_get_contents($target . '/revisions/epoch-a/1/objects/table.feedback');
check(str_contains($feedbackFile, $marker), 'в объекте стоит маркер');
foreach ($raw as $label => $value) {
    check(!str_contains($feedbackFile, $value), 'в объекте нет открытого значения: ' . $label);
}
$feedbackDisk = json_decode($feedbackFile, true);
check($feedbackDisk[0]['score'] === 4 && $feedbackDisk[0]['status'] === 'new', 'служебные значения в объекте видны');
$exampleFile = (string)file_get_contents($target . '/revisions/epoch-a/1/objects/table.example');
check(str_contains($exampleFile, 'бр осн 200x150x12'), 'знания примеров сохранены в объекте');
$manifestBytes = (string)file_get_contents($target . '/revisions/epoch-a/1/manifest.json');
$manifest = json_decode($manifestBytes, true);
check(($manifest['masking']['policy'] ?? null) === RitaMirrorMask::SCHEMA, 'manifest сообщает политику маскирования');
check(in_array('table.feedback.user_id', $manifest['masking']['sensitiveFields'] ?? [], true), 'manifest называет скрытое поле');
check(($manifest['masking']['maskedValues'] ?? 0) === 11, 'manifest считает скрытые значения');
foreach ($raw as $label => $value) {
    check(!str_contains($manifestBytes, $value), 'в manifest нет открытого значения: ' . $label);
}
$journalBytes = (string)file_get_contents($target . '/journal.jsonl');
foreach ($raw as $label => $value) {
    check(!str_contains($journalBytes, $value), 'в журнале нет открытого значения: ' . $label);
}
$verified = fullVerify($target);
check($verified['result'] === 'match', 'маскированная ревизия сверяется');

// 3. Экспорт: только метаданные, без payload, значений и путей.
$catalogue = (new RitaMirrorExport($target))->catalogue(1700000200);
$catalogueJson = json_encode($catalogue, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check($catalogue['status'] === 'ok' && $catalogue['payloadIncluded'] === false, 'экспорт метаданных без payload');
check($catalogue['revision']['sequence'] === '1' && $catalogue['revision']['objectCount'] === 9, 'экспорт показывает ревизию и число объектов');
check($catalogue['masking']['policy'] === RitaMirrorMask::SCHEMA && in_array('table.feedback.user_id', $catalogue['masking']['sensitiveFields'], true), 'экспорт показывает политику и имена скрытых полей');
check(!str_contains($catalogueJson, $tmp), 'в экспорте нет абсолютных путей');
foreach ($raw as $label => $value) {
    check(!str_contains($catalogueJson, $value), 'в экспорте нет открытого значения: ' . $label);
}
check(!str_contains($catalogueJson, 'бр осн 200x150x12'), 'в экспорте нет payload вовсе');
$exportObject = $catalogue['objects'][0];
check(array_keys($exportObject) === ['id', 'size', 'hash', 'encrypted'], 'объект в экспорте — только id, размер, hash и признак шифрования');
check($catalogue['journal']['count'] === 1 && !str_contains($catalogueJson, '"value"'), 'журнал в экспорте без значений payload');
check($catalogue['access'] === ['protected' => false, 'authorized' => true], 'экспорт показывает состояние доступа без токена');

// 4. Аудит маскированной копии: имена полей без значений.
$audit = (new RitaMirrorExport($target))->audit();
$auditJson = json_encode($audit, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check($audit['status'] === 'masked', 'аудит маскированной копии: masked');
check($audit['fields'] === $masked['fields'], 'аудит перечисляет те же чувствительные поля');
check($audit['maskedValues'] === 11 && $audit['sensitiveValues'] === 11, 'аудит видит, что все значения скрыты');
check($audit['objectsChecked'] === 9, 'аудит проверил все объекты ревизии');
foreach ($raw as $label => $value) {
    check(!str_contains($auditJson, $value), 'в аудите нет открытого значения: ' . $label);
}

// 5. Старая копия в обход маскирования: аудит показывает утечку, но не печатает значения.
$legacy = $tmp . '/legacy';
$legacyObjects = RitaMirrorSetTarget::fromSnapshot($snapshot, false);
makeTarget($legacy)->replicate($legacyObjects, 1700000300, 'v-42');
$legacyAudit = (new RitaMirrorExport($legacy))->audit();
$legacyJson = json_encode($legacyAudit, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
check($legacyAudit['status'] === 'leaks', 'аудит старой копии: leaks');
check($legacyAudit['sensitiveValues'] === 11 && $legacyAudit['maskedValues'] === 0, 'аудит старой копии видит открытые значения');
check(in_array('table.feedback.email', $legacyAudit['fields'], true), 'аудит старой копии называет поле email');
foreach ($raw as $label => $value) {
    check(!str_contains($legacyJson, $value), 'в аудите утечки нет открытого значения: ' . $label);
}
check(!str_contains($legacyJson, $tmp), 'в аудите нет абсолютных путей');
$legacyCatalogue = json_encode((new RitaMirrorExport($legacy))->catalogue(1700000400), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
foreach ($raw as $label => $value) {
    check(!str_contains($legacyCatalogue, $value), 'даже у старой копии экспорт не отдаёт значение: ' . $label);
}

// 6. Пустые значения не считаются утечкой, а служебный ключ не маскируется.
$nulls = RitaMirrorMask::inspect(['table.feedback' => [['id' => 'fb-2', 'user_id' => null, 'text' => null, 'score' => 5]]]);
check($nulls['clean'] === true && $nulls['sensitiveValues'] === 0, 'пустые чувствительные поля не считаются утечкой');
$kept = RitaMirrorMask::maskSnapshot(['secrets' => ['service' => 'ok', 'hash' => 'sha256:abc']]);
check($kept['snapshot']['secrets']['service'] === 'ok' && $kept['snapshot']['secrets']['hash'] === 'sha256:abc', 'служебные поля не маскируются');

echo 'PASS: ' . $checks . "\n";
if ($failures > 0) exit(1);
