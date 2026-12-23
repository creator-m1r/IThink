<?php
declare(strict_types=1);

// Проверки серверного порта зеркала артефактов. Запуск PHP исполнителю недоступен:
// выполнен только `php -l`; настоящий прогон — на стенде руководителя.

require __DIR__ . '/../brain/infra/mirror/RitaMirrorArtifacts.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

check(RitaMirrorArtifacts::isSafePath('code/a.mjs'), 'безопасный путь принят');
check(!RitaMirrorArtifacts::isSafePath('../outside.mjs'), 'выход за корень запрещён');
check(!RitaMirrorArtifacts::isSafePath('/absolute/a.mjs'), 'абсолютный путь запрещён');
check(RitaMirrorArtifacts::isCodePath('Rita/brain/api/RitaEngine.php'), 'PHP-исходник допустим');
check(!RitaMirrorArtifacts::isCodePath('Rita/kb/00-schema.sql'), 'SQL-данные не алгоритм');
check(!RitaMirrorArtifacts::isCodePath('data/a.mjs'), 'каталог данных не алгоритм');

check(RitaMirrorArtifacts::trustedOrigin('repository')['ok'] === true, 'репозиторий — доверенное происхождение');
check(RitaMirrorArtifacts::trustedOrigin('database')['code'] === 'untrusted-origin', 'код из базы запрещён');
check(RitaMirrorArtifacts::trustedOrigin('user')['ok'] === false, 'пользовательский файл запрещён');

check(RitaMirrorArtifacts::resolveDestination('/srv/policy', '/srv/policy/mirror')['ok'] === true, 'путь внутри основания');
check(RitaMirrorArtifacts::resolveDestination('/srv/policy', '/srv/other')['code'] === 'destination-outside-policy', 'вне основания запрещено');
check(RitaMirrorArtifacts::resolveDestination('/srv/policy', '/srv/policy')['code'] === 'destination-is-policy-root', 'основание не равно цели');

check(RitaMirrorArtifacts::validatePlacement([
    'repository' => '/srv/repo',
    'mirrorRoot' => '/srv/repo/mirror',
    'destinationRoot' => '/srv',
])['code'] === 'destination-inside-source', 'зеркало внутри репозитория запрещено');

check(RitaMirrorArtifacts::normalizeActivation([])['code'] === 'confirmation-required', 'без подтверждения нельзя');
check(RitaMirrorArtifacts::normalizeActivation(['confirm' => true])['code'] === 'actor-required', 'автор обязателен');
check(RitaMirrorArtifacts::normalizeActivation(['confirm' => true, 'actorId' => 'team'])['code'] === 'reason-required', 'причина обязательна');
check(RitaMirrorArtifacts::normalizeActivation(['confirm' => true, 'actorId' => 'team', 'reason' => 'release'])['ok'] === true, 'явная активация допустима');

$bytes = "export const b = 1;\n";
$artifact = [
    'id' => 'code.b', 'path' => 'code/b.mjs', 'language' => 'js', 'version' => '1.0.0',
    'size' => (string) strlen($bytes), 'hash' => 'sha256:' . hash('sha256', $bytes),
    'dependencies' => [], 'external' => [], 'missingDependencies' => [], 'status' => 'present',
];
$manifest = [
    'schemaVersion' => 'rita-algorithms/1',
    'source' => ['id' => 'rita-algorithms', 'scope' => 'algorithms', 'version' => '1.0.0'],
    'revision' => ['epoch' => 'algorithms-1.0.0', 'sequence' => '1'],
    'timestamp' => '2026-10-28T12:00:00.000Z',
    'hash' => 'sha256:' . str_repeat('0', 64),
    'artifacts' => [$artifact],
    'excluded' => [],
    'packages' => [],
    'runtime' => ['node' => null],
    'status' => 'complete',
];
$metaBytes = json_encode($manifest, JSON_UNESCAPED_SLASHES);
$backupManifest = [
    'objects' => [
        ['id' => 'code.b', 'size' => (string) strlen($bytes), 'hash' => 'sha256:' . hash('sha256', $bytes)],
        ['id' => RitaMirrorArtifacts::META_OBJECT_ID, 'size' => (string) strlen($metaBytes), 'hash' => 'sha256:' . hash('sha256', $metaBytes)],
    ],
];
$payloads = ['code.b' => $bytes, RitaMirrorArtifacts::META_OBJECT_ID => $metaBytes];
check(RitaMirrorArtifacts::inspectMirror($backupManifest, $payloads)['ok'] === true, 'целое зеркало принято');

$damaged = $payloads;
$damaged['code.b'] = "export const b = 2;\n";
$result = RitaMirrorArtifacts::inspectMirror($backupManifest, $damaged);
check($result['ok'] === false && $result['code'] === 'artifact-hash-mismatch', 'подмена байтов обнаружена');

$withExtra = $payloads;
$withExtra['code.extra'] = 'x';
$extraManifest = $backupManifest;
$extraManifest['objects'][] = ['id' => 'code.extra', 'size' => '1', 'hash' => 'sha256:' . hash('sha256', 'x')];
$result = RitaMirrorArtifacts::inspectMirror($extraManifest, $withExtra);
check($result['ok'] === false && $result['code'] === 'unexpected-object', 'лишний объект обнаружен');

check(RitaMirrorArtifacts::isActivationMarker([
    'schemaVersion' => 'rita-artifact-activation/1',
    'manifestHash' => 'sha256:' . str_repeat('a', 64),
    'executed' => false,
]), 'отметка активации без исполнения');

fwrite(STDOUT, "OK\n");
