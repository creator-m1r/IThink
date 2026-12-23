<?php
declare(strict_types=1);

/**
 * Серверный порт правил перечня алгоритмов: реестр доверенных PHP/JS исходников,
 * отличие кода от SQL-данных и пользовательского опыта, идентификаторы, корневой хеш
 * и проверка зависимостей. Это структурная проверка manifest, а не чтение файлов,
 * не подтверждение авторства и не резервная копия. Проверено только `php -l`.
 */
final class RitaMirrorAlgorithms
{
    public const REGISTRY_SCHEMA = 'rita-algorithms-registry/1';
    public const MANIFEST_SCHEMA = 'rita-algorithms/1';
    public const SCOPE = 'algorithms';
    public const DATA_KINDS = ['knowledge', 'experience', 'snapshot', 'config', 'log', 'secret', 'other'];
    public const LANGUAGES = ['php', 'js', 'other'];
    public const STATUSES = ['complete', 'partial', 'failed'];

    private static function fail(string $message): void
    {
        throw new InvalidArgumentException($message);
    }

    private static function token($value): bool
    {
        return is_string($value) && preg_match('/\A[A-Za-z0-9._-]{1,128}\z/D', $value) === 1
            && $value !== '.' && $value !== '..';
    }

    private static function decimal($value): bool
    {
        return is_string($value) && preg_match('/\A(0|[1-9][0-9]{0,19})\z/D', $value) === 1;
    }

    private static function digest($value): bool
    {
        return is_string($value) && preg_match('/\Asha256:[0-9a-f]{64}\z/D', $value) === 1;
    }

    public static function isSafePath($value): bool
    {
        if (!is_string($value) || $value === '' || strlen($value) > 512) return false;
        if ($value[0] === '/' || str_contains($value, '\\') || str_contains($value, "\0")) return false;
        $segments = explode('/', $value);
        if (count($segments) > 12) return false;
        foreach ($segments as $segment) {
            if (preg_match('/\A[A-Za-z0-9._@+-]{1,128}\z/D', $segment) !== 1) return false;
            if ($segment === '.' || $segment === '..') return false;
        }
        return true;
    }

    private static function looksLikeData(string $path): bool
    {
        return preg_match('/\.(sql|sqlite|sqlite3|db|json|jsonl|csv|txt|png|jpg|pdf)\z/i', $path) === 1
            || preg_match('#(^|/)(data|temp_data|kb|kb-code|docs)/#', $path) === 1;
    }

    public static function languageOf(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($extension === 'php') return 'php';
        if (in_array($extension, ['mjs', 'cjs', 'js', 'jsx', 'ts'], true)) return 'js';
        return 'other';
    }

    /** Идентификатор выводится из пути: `Rita/brain/core/A.php` → `server.rita.core.A`. */
    public static function idForPath(string $path): string
    {
        // Новые корни Rita/ сохраняют прежние логические id манифеста (server.rita.…, assets.js.rita.…).
        $path = preg_replace('#^Rita/brain/#', 'server/rita/', $path) ?? $path;
        $path = preg_replace('#^Rita/js/#', 'assets/js/rita/', $path) ?? $path;
        $path = preg_replace('#^Rita/mirror/#', 'rita/mirror/', $path) ?? $path;
        $path = preg_replace('#^Rita/tools/#', 'rita/tools/', $path) ?? $path;
        $withoutExtension = preg_replace('/\.[^.\/]+$/', '', $path) ?? $path;
        $raw = str_replace('/', '.', $withoutExtension);
        $raw = preg_replace('/[^A-Za-z0-9._-]+/', '-', $raw) ?? $raw;
        $raw = trim(preg_replace('/-+/', '-', $raw) ?? $raw, '-');
        $id = substr($raw, 0, 128);
        return self::token($id) ? $id : 'artifact-' . substr(hash('sha256', $path), 0, 24);
    }

    private static function normalizeRoot(array $root): array
    {
        foreach (array_keys($root) as $key) {
            if (!in_array($key, ['id', 'path', 'language', 'extensions'], true)) self::fail('Лишние поля в источнике реестра');
        }
        if (!self::isSafePath($root['path'] ?? null) || self::looksLikeData(($root['path'] ?? '') . '/x')) {
            self::fail('Источник похож на данные, а не на алгоритмы');
        }
        if (!in_array($root['language'] ?? null, self::LANGUAGES, true)) self::fail('Неизвестный язык источника');
        $extensions = $root['extensions'] ?? (($root['language'] === 'php') ? ['.php'] : ['.mjs', '.js', '.cjs']);
        if (!is_array($extensions) || $extensions === []) self::fail('Нужен непустой список расширений');
        foreach ($extensions as $extension) {
            if (!is_string($extension) || preg_match('/\A\.[a-z0-9]+\z/i', $extension) !== 1) self::fail('Недопустимое расширение');
        }
        return [
            'id' => $root['id'] ?? self::idForPath($root['path']),
            'path' => $root['path'],
            'language' => $root['language'],
            'extensions' => array_values($extensions),
        ];
    }

    private static function normalizeFile(array $file): array
    {
        foreach (array_keys($file) as $key) {
            if (!in_array($key, ['path', 'language', 'version'], true)) self::fail('Лишние поля в файле реестра');
        }
        if (!self::isSafePath($file['path'] ?? null)) self::fail('Небезопасный путь файла');
        if (self::looksLikeData($file['path'])) self::fail('Файл содержит данные, а не алгоритм');
        $language = $file['language'] ?? self::languageOf($file['path']);
        if (!in_array($language, self::LANGUAGES, true) || $language === 'other') self::fail('Файл не является исходником PHP/JS');
        if (isset($file['version']) && !self::token($file['version'])) self::fail('Недопустимая версия файла');
        return ['path' => $file['path'], 'language' => $language, 'version' => $file['version'] ?? null];
    }

    private static function normalizeExcluded(array $item): array
    {
        foreach (['id', 'kind', 'path', 'reason'] as $key) {
            if (!array_key_exists($key, $item)) self::fail('Исключение должно содержать id, kind, path и reason');
        }
        if (!self::token($item['id'])) self::fail('Недопустимый идентификатор исключения');
        if (!in_array($item['kind'], self::DATA_KINDS, true)) self::fail('Исключение не может быть алгоритмом');
        if (!is_string($item['path']) || $item['path'] === '' || strlen($item['path']) > 200
            || str_contains($item['path'], "\0") || str_starts_with($item['path'], '/')
            || str_contains($item['path'], '..') || str_contains($item['path'], '\\')) {
            self::fail('Недопустимый путь исключения');
        }
        if (!is_string($item['reason']) || trim($item['reason']) === '' || mb_strlen($item['reason']) > 300) {
            self::fail('Нужна причина исключения');
        }
        return ['id' => $item['id'], 'kind' => $item['kind'], 'path' => $item['path'], 'reason' => $item['reason']];
    }

    /** @return array{version:string,roots:array,files:array,excluded:array} */
    public static function normalizeRegistry(array $raw): array
    {
        if (($raw['schemaVersion'] ?? null) !== self::REGISTRY_SCHEMA) self::fail('Неизвестная версия реестра алгоритмов');
        if (!self::token($raw['version'] ?? null)) self::fail('Недопустимая версия выпуска алгоритмов');
        $roots = $raw['roots'] ?? [];
        $files = $raw['files'] ?? [];
        if (!is_array($roots) || !is_array($files) || ($roots === [] && $files === [])) self::fail('Пустой реестр алгоритмов запрещён');
        $normalizedRoots = array_map(static fn(array $root): array => self::normalizeRoot($root), $roots);
        $normalizedFiles = array_map(static fn(array $file): array => self::normalizeFile($file), $files);
        $excluded = $raw['excluded'] ?? [];
        if (!is_array($excluded)) self::fail('excluded должен быть списком');
        $normalizedExcluded = array_map(static fn(array $item): array => self::normalizeExcluded($item), $excluded);
        $ids = array_map(static fn(array $item): string => $item['id'], $normalizedExcluded);
        if (count($ids) !== count(array_unique($ids))) self::fail('Повтор исключения в реестре');
        usort($normalizedExcluded, static fn(array $a, array $b): int => strcmp($a['id'], $b['id']));
        return [
            'version' => $raw['version'],
            'roots' => array_values($normalizedRoots),
            'files' => array_values($normalizedFiles),
            'excluded' => $normalizedExcluded,
        ];
    }

    public static function artifactLine(array $artifact): string
    {
        $dependencies = implode(',', $artifact['dependencies'] ?? []);
        $external = implode(',', array_map(
            static fn(array $item): string => $item['path'] . '=' . $item['hash'],
            $artifact['external'] ?? []
        ));
        $missing = implode(',', array_map(
            static fn(array $item): string => $item['code'] . ':' . $item['specifier'] . ':' . $item['path'],
            $artifact['missingDependencies'] ?? []
        ));
        return $artifact['id'] . ' ' . $artifact['version'] . ' ' . $artifact['size'] . ' '
            . ($artifact['hash'] ?? '-') . ' ' . $dependencies . ' ' . $external . ' ' . $missing . "\n";
    }

    /** @param array<int,array> $artifacts */
    public static function rootHash(array $artifacts): string
    {
        usort($artifacts, static fn(array $a, array $b): int => strcmp($a['id'], $b['id']));
        $body = '';
        foreach ($artifacts as $artifact) $body .= self::artifactLine($artifact);
        return 'sha256:' . hash('sha256', $body);
    }

    /** @return array{ok:bool,missing:array} */
    public static function dependencies(array $artifacts): array
    {
        $ids = array_map(static fn(array $item): string => $item['id'], $artifacts);
        $missing = [];
        foreach ($artifacts as $artifact) {
            foreach ($artifact['dependencies'] ?? [] as $dependency) {
                if (!in_array($dependency, $ids, true)) {
                    $missing[] = ['id' => $artifact['id'], 'dependency' => $dependency, 'code' => 'dependency-missing'];
                }
            }
            foreach ($artifact['missingDependencies'] ?? [] as $item) {
                $missing[] = ['id' => $artifact['id'], 'dependency' => $item['specifier'], 'code' => $item['code']];
            }
        }
        return ['ok' => $missing === [], 'missing' => $missing];
    }

    /** @return array{ok:bool,code:string,reason?:string} */
    public static function validateManifest(array $manifest): array
    {
        if (($manifest['schemaVersion'] ?? null) !== self::MANIFEST_SCHEMA) {
            return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Неизвестная версия manifest'];
        }
        if (!in_array($manifest['status'] ?? null, self::STATUSES, true)) {
            return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Неизвестный статус'];
        }
        $source = $manifest['source'] ?? [];
        if (($source['scope'] ?? null) !== self::SCOPE || !self::token($source['id'] ?? null) || !self::token($source['version'] ?? null)) {
            return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Недопустимый источник'];
        }
        if (!self::digest($manifest['hash'] ?? null)) {
            return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Недопустимый корневой хеш'];
        }
        $artifacts = $manifest['artifacts'] ?? null;
        if (!is_array($artifacts) || $artifacts === []) {
            return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Пустой перечень алгоритмов'];
        }
        $previous = null;
        $seen = [];
        foreach ($artifacts as $artifact) {
            if (!self::token($artifact['id'] ?? null) || !self::isSafePath($artifact['path'] ?? null)) {
                return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Недопустимый артефакт'];
            }
            if (isset($seen[$artifact['id']])) {
                return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Повтор артефакта'];
            }
            $seen[$artifact['id']] = true;
            if ($previous !== null && strcmp($artifact['id'], $previous) < 0) {
                return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Артефакты не отсортированы'];
            }
            $previous = $artifact['id'];
            if (self::looksLikeData($artifact['path'])) {
                return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Артефакт похож на данные'];
            }
            if (!in_array($artifact['language'] ?? null, self::LANGUAGES, true) || !self::token($artifact['version'] ?? null)
                || !self::decimal($artifact['size'] ?? null) || !in_array($artifact['status'] ?? null, ['present', 'missing'], true)) {
                return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Поля артефакта не по договору'];
            }
            if ($artifact['status'] === 'present' && !self::digest($artifact['hash'] ?? null)) {
                return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Нет хеша присутствующего артефакта'];
            }
            if ($artifact['status'] === 'missing' && ($artifact['hash'] ?? null) !== null) {
                return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'У отсутствующего артефакта не должно быть хеша'];
            }
        }
        $dependencies = self::dependencies($artifacts);
        if (!$dependencies['ok'] && ($manifest['status'] ?? '') === 'complete') {
            return ['ok' => false, 'code' => 'dependency-missing', 'reason' => 'Полный manifest скрывает отсутствующую зависимость'];
        }
        if (self::rootHash($artifacts) !== $manifest['hash']) {
            return ['ok' => false, 'code' => 'manifest-hash-mismatch', 'reason' => 'Корневой хеш не совпадает'];
        }
        return ['ok' => true, 'code' => 'ok'];
    }

    /** @return array{algorithms:array,data:array} */
    public static function describeRegistry(array $raw): array
    {
        $registry = self::normalizeRegistry($raw);
        return [
            'algorithms' => array_merge($registry['roots'], $registry['files']),
            'data' => $registry['excluded'],
        ];
    }
}
