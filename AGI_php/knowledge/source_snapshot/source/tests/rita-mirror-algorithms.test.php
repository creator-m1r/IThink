<?php
declare(strict_types=1);

// Проверки серверного порта перечня алгоритмов. Запуск PHP исполнителю недоступен:
// выполнен только `php -l`; настоящий прогон — на стенде руководителя.

require __DIR__ . '/../brain/infra/mirror/RitaMirrorAlgorithms.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

function throws(callable $callback, string $message): void
{
    try {
        $callback();
    } catch (InvalidArgumentException $error) {
        return;
    }
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

check(RitaMirrorAlgorithms::idForPath('Rita/brain/api/RitaEngine.php') === 'server.rita.api.RitaEngine', 'идентификатор по пути');
check(RitaMirrorAlgorithms::languageOf('Rita/js/rita-sort.mjs') === 'js', 'язык JS');
check(RitaMirrorAlgorithms::languageOf('Rita/brain/learning/RitaMind.php') === 'php', 'язык PHP');

$registry = [
    'schemaVersion' => 'rita-algorithms-registry/1',
    'version' => '1.0.0',
    'roots' => [['id' => 'code', 'path' => 'code', 'language' => 'js', 'extensions' => ['.mjs']]],
    'files' => [],
    'excluded' => [
        ['id' => 'kb-sql', 'kind' => 'knowledge', 'path' => 'rita/kb', 'reason' => 'SQL-данные, не алгоритм'],
        ['id' => 'experience', 'kind' => 'experience', 'path' => 'profile:journal.sqlite', 'reason' => 'Пользовательский опыт'],
    ],
];
$normalized = RitaMirrorAlgorithms::normalizeRegistry($registry);
check(count($normalized['excluded']) === 2, 'исключения сохранены');
check($normalized['excluded'][0]['kind'] === 'experience', 'исключения отсортированы и отделены от кода');

throws(static fn() => RitaMirrorAlgorithms::normalizeRegistry(array_merge($registry, [
    'roots' => [['path' => 'rita/kb', 'language' => 'js']],
])), 'SQL-каталог не может быть алгоритмом');
throws(static fn() => RitaMirrorAlgorithms::normalizeRegistry(array_merge($registry, [
    'files' => [['path' => 'code/schema.sql']],
])), 'SQL-файл не может быть алгоритмом');
throws(static fn() => RitaMirrorAlgorithms::normalizeRegistry(array_merge($registry, [
    'excluded' => [['id' => 'bad', 'kind' => 'algorithm', 'path' => 'code', 'reason' => 'нет']],
])), 'исключение не может быть алгоритмом');

$bytesA = 'export const a = 1;' . "\n";
$bytesB = 'export const b = 2;' . "\n";
$artifacts = [
    [
        'id' => 'code.a', 'path' => 'code/a.mjs', 'language' => 'js', 'version' => '1.0.0',
        'size' => (string) strlen($bytesA),
        'hash' => 'sha256:' . hash('sha256', $bytesA),
        'dependencies' => ['code.b'], 'external' => [], 'missingDependencies' => [], 'status' => 'present',
    ],
    [
        'id' => 'code.b', 'path' => 'code/b.mjs', 'language' => 'js', 'version' => '1.0.0',
        'size' => (string) strlen($bytesB),
        'hash' => 'sha256:' . hash('sha256', $bytesB),
        'dependencies' => [], 'external' => [], 'missingDependencies' => [], 'status' => 'present',
    ],
];
$lineA = 'code.a 1.0.0 ' . strlen($bytesA) . ' sha256:' . hash('sha256', $bytesA) . ' code.b  ' . "\n";
$lineB = 'code.b 1.0.0 ' . strlen($bytesB) . ' sha256:' . hash('sha256', $bytesB) . '   ' . "\n";
check(RitaMirrorAlgorithms::rootHash($artifacts) === 'sha256:' . hash('sha256', $lineA . $lineB), 'корневой хеш по строкам');
check(RitaMirrorAlgorithms::dependencies($artifacts)['ok'] === true, 'зависимость описана');

$manifest = [
    'schemaVersion' => 'rita-algorithms/1',
    'source' => ['id' => 'rita-algorithms', 'scope' => 'algorithms', 'version' => '1.0.0'],
    'revision' => ['epoch' => 'algorithms-1.0.0', 'sequence' => '1'],
    'timestamp' => '2026-10-28T12:00:00.000Z',
    'hash' => RitaMirrorAlgorithms::rootHash($artifacts),
    'artifacts' => $artifacts,
    'excluded' => $normalized['excluded'],
    'packages' => [],
    'runtime' => ['node' => null],
    'status' => 'complete',
];
check(RitaMirrorAlgorithms::validateManifest($manifest)['ok'] === true, 'manifest принят');

$missing = $artifacts;
$missing[0]['dependencies'] = ['code.absent'];
$broken = array_merge($manifest, ['artifacts' => $missing]);
check(RitaMirrorAlgorithms::dependencies($missing)['missing'][0]['code'] === 'dependency-missing', 'зависимость без артефакта видна');
check(RitaMirrorAlgorithms::validateManifest($broken)['code'] === 'dependency-missing', 'полный manifest не скрывает зависимость');

$stale = $artifacts;
$stale[0]['hash'] = 'sha256:' . hash('sha256', 'other');
check(RitaMirrorAlgorithms::validateManifest(array_merge($manifest, ['artifacts' => $stale]))['code'] === 'manifest-hash-mismatch', 'подмена хеша отклоняется');

fwrite(STDOUT, "OK: серверные правила перечня алгоритмов\n");
