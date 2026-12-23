<?php
declare(strict_types=1);

// Проверки серверного порта восстановления памяти. Запуск PHP исполнителю недоступен:
// выполнен только `php -l`; настоящий прогон — на стенде руководителя.

require __DIR__ . '/../brain/infra/mirror/RitaMirrorRestore.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

function craft(array $descriptor, array $payloads): string
{
    $json = json_encode($descriptor, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
    $body = RitaMirrorRestore::ARCHIVE_MAGIC . strlen($json) . "\n" . $json;
    foreach ($descriptor['manifest']['objects'] as $object) {
        $body .= (string)($payloads[$object['id']] ?? '');
    }
    return $body . RitaMirrorRestore::ARCHIVE_FOOTER . ' ' . strlen($body) . ' ' . RitaMirrorRestore::digest($body) . "\n";
}

$iso = '2026-10-28T12:00:00.000Z';
$payload = 'abc';
$objectHash = 'sha256:ba7816bf8f01cfea414140de5dae2223b00361a396177a9cb410ff61f20015ad';
$rootHash = RitaMirrorRestore::digest("sample 3 {$objectHash}\n");
$manifest = [
    'schemaVersion' => 'rita-mirror/1',
    'source' => ['id' => 'test-source', 'scope' => 'knowledge', 'version' => 'v1'],
    'revision' => ['epoch' => 'epoch-1', 'sequence' => '42'],
    'timestamp' => $iso,
    'hash' => $rootHash,
    'objects' => [['id' => 'sample', 'size' => '3', 'hash' => $objectHash]],
    'status' => 'complete',
];
$schema = [
    'schemaVersion' => 'rita-memory-schema/1',
    'objects' => [['id' => 'sample', 'path' => 'sample.txt', 'format' => 'text']],
];

$archive = RitaMirrorRestore::encodeArchive($manifest, $schema, ['sample' => $payload]);
$decoded = RitaMirrorRestore::decodeArchive($archive);
check($decoded['ok'] === true, 'архив разбирается');
check($decoded['archiveHash'] === RitaMirrorRestore::digest($archive), 'хеш архива считается по точным байтам');
check($decoded['manifest']['hash'] === $rootHash, 'корневой хеш совпадает с ручным расчётом');
check($decoded['records'] === 1, 'записи посчитаны по схеме');

foreach ([strlen($archive) - 1, strlen($archive) - 24, intdiv(strlen($archive), 2), 8] as $keep) {
    $truncated = RitaMirrorRestore::decodeArchive(substr($archive, 0, $keep));
    check($truncated['ok'] === false, "усечение до {$keep} байт отклонено");
    check($truncated['code'] === 'archive-truncated', 'код усечения');
}

$flipped = $archive;
$position = strpos($flipped, 'abc');
check($position !== false, 'байты объекта найдены');
$flipped[$position] = 'x';
check(RitaMirrorRestore::decodeArchive($flipped)['code'] === 'archive-hash-mismatch', 'подмена байта видна по хешу тела');

$badSchema = [
    'schemaVersion' => 'rita-memory-schema/1',
    'objects' => [[
        'id' => 'sample', 'path' => 'sample.jsonl', 'format' => 'jsonl',
        'fields' => [['name' => 'key', 'type' => 'string'], ['name' => 'missing', 'type' => 'string']],
    ]],
];
$badPayload = '{"key":"x"}';
$badObjectHash = 'sha256:' . hash('sha256', $badPayload);
$badManifest = $manifest;
$badManifest['objects'] = [['id' => 'sample', 'size' => (string)strlen($badPayload), 'hash' => $badObjectHash]];
$badManifest['hash'] = RitaMirrorRestore::digest("sample " . strlen($badPayload) . " {$badObjectHash}\n");
$crafted = craft(
    ['schemaVersion' => RitaMirrorRestore::ARCHIVE_SCHEMA, 'manifest' => $badManifest, 'schema' => $badSchema],
    ['sample' => $badPayload],
);
$schemaCheck = RitaMirrorRestore::decodeArchive($crafted);
check($schemaCheck['ok'] === false, 'неподходящая схема отклонена');
check($schemaCheck['code'] === 'schema-mismatch', 'код несовпадения схемы');

try {
    RitaMirrorRestore::normalizeSchema([
        'schemaVersion' => 'rita-memory-schema/1',
        'objects' => [['id' => 'sample', 'path' => '../evil', 'format' => 'text']],
    ]);
    check(false, 'небезопасный путь должен отклоняться');
} catch (InvalidArgumentException $error) {
    check(str_contains($error->getMessage(), 'Небезопасный'), 'сообщение о небезопасном пути');
}

$permissionsOk = RitaMirrorRestore::judgePermissions(
    ['exists' => false], ['exists' => true, 'mode' => 0700], 501, 'darwin',
);
check($permissionsOk['ok'] === true, 'свободная цель проходит проверку прав');
$permissionsBad = RitaMirrorRestore::judgePermissions(
    ['exists' => true, 'isDirectory' => true, 'mode' => 0777, 'uid' => 501], null, 501, 'darwin',
);
check($permissionsBad['code'] === 'world-writable-target', 'цель, доступная всем, отклоняется');
$permissionsUid = RitaMirrorRestore::judgePermissions(
    ['exists' => true, 'isDirectory' => true, 'mode' => 0700, 'uid' => 1], null, 501, 'darwin',
);
check($permissionsUid['code'] === 'target-owner-mismatch', 'чужая цель отклоняется');

$emptyTarget = ['exists' => false, 'isDirectory' => false, 'isSymlink' => false, 'entries' => [], 'marker' => null, 'verified' => false];
$plan = RitaMirrorRestore::plan($decoded, '/tmp/memory-target', $emptyTarget, $permissionsOk, [], false);
check($plan['ok'] === true, 'план для свободной цели проходит');
check($plan['code'] === 'ok', 'код плана');
check(array_column($plan['checks'], 'name') === ['archive', 'hash', 'schema', 'target', 'permissions'], 'состав проверок');

$notEmpty = ['exists' => true, 'isDirectory' => true, 'isSymlink' => false, 'entries' => ['old.txt'], 'marker' => null, 'verified' => false];
$refused = RitaMirrorRestore::plan($decoded, '/tmp/memory-target', $notEmpty, $permissionsOk, [], false);
check($refused['ok'] === false && $refused['code'] === 'target-not-empty', 'непустая цель без замены отклонена');
$allowed = RitaMirrorRestore::plan($decoded, '/tmp/memory-target', $notEmpty, $permissionsOk, [], true);
check($allowed['ok'] === true, 'непустая цель с явной заменой допустима');
check(in_array(['step' => 'keep-previous', 'from' => '/tmp/memory-target', 'to' => '/tmp/memory-target.replaced-<время>'], $allowed['actions'], true), 'прежняя цель сохраняется');

$restoreId = RitaMirrorRestore::makeRestoreId($decoded['archiveHash'], $decoded['manifestHash'], '/tmp/memory-target');
$marker = [
    'schemaVersion' => RitaMirrorRestore::MARKER_SCHEMA,
    'restoreId' => $restoreId,
    'archiveHash' => $decoded['archiveHash'],
    'manifestHash' => $decoded['manifestHash'],
    'manifestRootHash' => $decoded['manifest']['hash'],
    'source' => $manifest['source'],
    'revision' => $manifest['revision'],
    'target' => '/tmp/memory-target',
    'actorId' => 'owner-1',
    'reason' => 'Проверка повтора',
    'restoredAt' => $iso,
    'previous' => null,
];
check(RitaMirrorRestore::validateMarker($marker)['ok'] === true, 'отметка восстановления по договору');
check(RitaMirrorRestore::validateMarker(array_merge($marker, ['restoreId' => 'r-' . str_repeat('0', 32)]))['code'] === 'marker-mismatch', 'чужая отметка отклонена');

$repeatState = ['exists' => true, 'isDirectory' => true, 'isSymlink' => false, 'entries' => ['manifest.json'], 'marker' => $marker, 'verified' => true];
$repeat = RitaMirrorRestore::plan($decoded, '/tmp/memory-target', $repeatState, $permissionsOk, [], false);
check($repeat['ok'] === true && $repeat['code'] === 'already-restored' && $repeat['repeated'] === true, 'безопасный повтор распознан');
check($repeat['actions'] === [['step' => 'verify', 'target' => '/tmp/memory-target']], 'повтор ничего не раскладывает');

$modified = RitaMirrorRestore::plan($decoded, '/tmp/memory-target', array_merge($repeatState, ['verified' => false]), $permissionsOk, [], false);
check($modified['ok'] === false && $modified['code'] === 'target-modified', 'изменённая цель не выдаётся за восстановленную');

$inside = RitaMirrorRestore::plan($decoded, '/tmp/memory-target', $emptyTarget, $permissionsOk, ['targetInsideWorkspace' => true], false);
check($inside['code'] === 'target-inside-workspace', 'цель внутри рабочей области отклонена');

fwrite(STDOUT, "OK: серверные правила восстановления памяти\n");
