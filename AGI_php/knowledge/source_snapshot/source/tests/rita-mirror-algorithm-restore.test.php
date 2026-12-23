<?php
declare(strict_types=1);
require_once __DIR__ . '/../brain/infra/mirror/RitaMirrorAlgorithmRestore.php';

function check(bool $value, string $message): void {
    if (!$value) throw new RuntimeException($message);
}

$a = "import { b } from './b.mjs';\n";
$b = "export const b = 1;\n";
$artifacts = [
    [
        'id' => 'code.a', 'path' => 'code/a.mjs', 'language' => 'js', 'version' => '1.0.0',
        'size' => (string)strlen($a), 'hash' => 'sha256:' . hash('sha256', $a),
        'dependencies' => ['code.b'], 'external' => [], 'missingDependencies' => [], 'status' => 'present',
    ],
    [
        'id' => 'code.b', 'path' => 'code/b.mjs', 'language' => 'js', 'version' => '1.0.0',
        'size' => (string)strlen($b), 'hash' => 'sha256:' . hash('sha256', $b),
        'dependencies' => [], 'external' => [], 'missingDependencies' => [], 'status' => 'present',
    ],
];
$lines = '';
foreach ($artifacts as $artifact) {
    $lines .= $artifact['id'] . ' ' . $artifact['version'] . ' ' . $artifact['size'] . ' ' . $artifact['hash']
        . ' ' . implode(',', $artifact['dependencies']) . '  ' . "\n";
}
$manifest = [
    'schemaVersion' => 'rita-algorithms/1',
    'source' => ['id' => 'rita-algorithms', 'scope' => 'algorithms', 'version' => '1.0.0'],
    'revision' => ['epoch' => 'algorithms-1.0.0', 'sequence' => '1'],
    'timestamp' => '2026-10-29T10:00:00.000Z',
    'hash' => 'sha256:' . hash('sha256', $lines),
    'artifacts' => $artifacts,
    'excluded' => [],
    'packages' => ['node:crypto'],
    'runtime' => ['node' => null],
    'status' => 'complete',
];
$payloads = ['code.a' => $a, 'code.b' => $b];

$ok = RitaMirrorAlgorithmRestore::checkCompatibility($manifest, ['minVersion' => '1.0.0'], ['node' => 'v22.4.0']);
check($ok['ok'] === true, 'Совместимая версия отклонена: ' . json_encode($ok, JSON_UNESCAPED_UNICODE));
$old = RitaMirrorAlgorithmRestore::checkCompatibility($manifest, ['minVersion' => '2.0.0']);
check($old['ok'] === false && $old['code'] === 'incompatible-version', 'Несовместимая версия не отклонена');
$runtime = RitaMirrorAlgorithmRestore::checkCompatibility($manifest, ['nodeMajor' => 22], ['node' => 'v20.9.0']);
check($runtime['ok'] === false && $runtime['code'] === 'incompatible-runtime', 'Несовместимая среда не отклонена');
$pinned = RitaMirrorAlgorithmRestore::checkCompatibility($manifest, [], [], 'sha256:' . str_repeat('0', 64));
check($pinned['ok'] === false && $pinned['code'] === 'manifest-hash-mismatch', 'Подмена manifest не отклонена');

$dependencies = RitaMirrorAlgorithmRestore::checkDependencies($manifest, $payloads);
check($dependencies['ok'] === true, 'Доступные зависимости отклонены');
$missing = RitaMirrorAlgorithmRestore::checkDependencies($manifest, ['code.a' => $a]);
check($missing['ok'] === false && $missing['code'] === 'dependency-unavailable', 'Отсутствующая зависимость не отклонена');

$staging = RitaMirrorAlgorithmRestore::validateStagingLocation('/srv/staging', '/srv/staging/v1', '/srv/repo', '/srv/mirror');
check($staging['ok'] === true, 'Допустимая staging отклонена');
check(RitaMirrorAlgorithmRestore::validateStagingLocation('/srv/staging', '/srv/other', '/srv/repo', null)['code'] === 'staging-outside-policy', 'Путь вне основания не отклонён');
check(RitaMirrorAlgorithmRestore::validateStagingLocation('/srv/staging', '/srv/staging', '/srv/repo', null)['code'] === 'staging-is-policy-root', 'Основание принято за staging');
check(RitaMirrorAlgorithmRestore::validateStagingLocation('/srv/repo', '/srv/repo/staging', '/srv/repo', null)['code'] === 'staging-inside-source', 'Staging внутри репозитория не отклонён');

$restoreId = RitaMirrorAlgorithmRestore::makeRestoreId($manifest['hash'], '/srv/staging/v1');
check(preg_match('/\Ar-[0-9a-f]{32}\z/D', $restoreId) === 1, 'Неверный идентификатор восстановления');
$marker = RitaMirrorAlgorithmRestore::buildMarker([
    'restoreId' => $restoreId,
    'status' => 'candidate',
    'backupId' => 'b-1234',
    'tier' => 'algorithms',
    'manifest' => $manifest,
    'manifestHash' => $manifest['hash'],
    'manifestBytesHash' => 'sha256:' . hash('sha256', json_encode($manifest)),
    'stagingDir' => '/srv/staging/v1',
    'actorId' => 'owner',
    'reason' => 'Проверка восстановления',
    'createdAt' => '2026-10-29T10:00:00.000Z',
    'activatedAt' => null,
    'mechanism' => 'none',
    'executed' => false,
    'manualStep' => 'Развернуть вручную',
]);
check(RitaMirrorAlgorithmRestore::validateMarker($marker)['ok'] === true, 'Отметка не прошла проверку');
check(RitaMirrorAlgorithmRestore::validateMarker(array_merge($marker, ['stagingDir' => '/srv/staging/other']))['code'] === 'marker-mismatch', 'Подмена пути не отклонена');
check(RitaMirrorAlgorithmRestore::validateMarker(array_merge(
    $marker,
    ['status' => 'activated', 'activatedAt' => '2026-10-29T10:01:00.000Z', 'activation' => ['mechanism' => 'none', 'executed' => false, 'manualStep' => 'Развернуть вручную']],
))['ok'] === false, 'Активация без исполнения не отклонена');

$plan = RitaMirrorAlgorithmRestore::plan(
    ['manifestHash' => $manifest['hash']],
    $ok,
    $dependencies,
    [
        'stagingRoot' => '/srv/staging',
        'stagingDir' => '/srv/staging/v1',
        'repository' => '/srv/repo',
        'mirrorRoot' => '/srv/mirror',
        'exists' => false,
        'entries' => [],
    ],
    'none',
);
check($plan['ok'] === true && $plan['code'] === 'ok', 'План допустимого восстановления отклонён');
check($plan['candidate'] === true && $plan['mechanism'] === 'none', 'Без механизма план должен остаться candidate');
$blocked = RitaMirrorAlgorithmRestore::plan(
    ['manifestHash' => $manifest['hash']],
    $old,
    $dependencies,
    ['stagingRoot' => '/srv/staging', 'stagingDir' => '/srv/staging/v1', 'exists' => false, 'entries' => []],
);
check($blocked['ok'] === false && $blocked['code'] === 'incompatible-version', 'План несовместимой версии не отклонён');

echo "Восстановление версии алгоритма (PHP): pass\n";
