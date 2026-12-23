<?php
declare(strict_types=1);

/**
 * Серверный порт правил восстановления доверенной версии алгоритма.
 *
 * Восстановление допускается только из проверенной версионированной копии с полным
 * manifest `rita-algorithms/1` и только в подготовительную область после проверки
 * совместимости версии, среды и зависимостей. Активация выполняется существующим
 * доверенным механизмом развёртывания; если его нет, результат остаётся candidate.
 * Хеш подтверждает целостность, но не авторство, не истинность и не успех развёртывания.
 * Проверено только `php -l`.
 */
final class RitaMirrorAlgorithmRestore
{
    public const RESTORE_SCHEMA = 'rita-algorithm-restore/1';
    public const MANIFEST_SCHEMA = 'rita-algorithms/1';
    public const CANDIDATE_FILE = '_restore-candidate.json';
    public const MANIFEST_FILE = 'manifest.json';
    public const STATUSES = ['candidate', 'activated'];

    private static function decimal($value): bool
    {
        return is_string($value) && preg_match('/\A(0|[1-9][0-9]{0,19})\z/D', $value) === 1;
    }

    private static function token($value): bool
    {
        return is_string($value) && preg_match('/\A[A-Za-z0-9._-]{1,128}\z/D', $value) === 1
            && $value !== '.' && $value !== '..';
    }

    private static function isDigest($value): bool
    {
        return is_string($value) && preg_match('/\Asha256:[0-9a-f]{64}\z/D', $value) === 1;
    }

    private static function timestamp($value): bool
    {
        return is_string($value) && preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z\z/D', $value) === 1;
    }

    private static function normalizePath(string $value): string
    {
        $absolute = $value !== '' && $value[0] === '/';
        $out = [];
        foreach (explode('/', str_replace('\\', '/', $value)) as $segment) {
            if ($segment === '' || $segment === '.') continue;
            if ($segment === '..') {
                if ($out === []) return $absolute ? '/' : '..';
                array_pop($out);
                continue;
            }
            $out[] = $segment;
        }
        $joined = implode('/', $out);
        if ($absolute) return '/' . $joined;
        return $joined === '' ? '.' : $joined;
    }

    private static function inside(string $root, string $target): bool
    {
        return $target === $root || str_starts_with($target, rtrim($root, '/') . '/');
    }

    /** @return array{ok:bool,code:string,reason?:string,policy?:array<string,mixed>} */
    public static function normalizeCompatibility(array $raw): array
    {
        $allowed = ['manifestSchemas', 'minVersion', 'maxVersion', 'allowedVersions', 'nodeMajor', 'requireComplete'];
        foreach (array_keys($raw) as $key) {
            if (!in_array($key, $allowed, true)) {
                return ['ok' => false, 'code' => 'compatibility-invalid', 'reason' => 'Лишние поля совместимости'];
            }
        }
        $schemas = $raw['manifestSchemas'] ?? [self::MANIFEST_SCHEMA];
        if (!is_array($schemas) || $schemas === []) {
            return ['ok' => false, 'code' => 'compatibility-invalid', 'reason' => 'Нет схем manifest'];
        }
        foreach (['minVersion', 'maxVersion'] as $key) {
            if (isset($raw[$key]) && !self::token($raw[$key])) {
                return ['ok' => false, 'code' => 'compatibility-invalid', 'reason' => 'Недопустимая версия'];
            }
        }
        $allowedVersions = $raw['allowedVersions'] ?? [];
        if (!is_array($allowedVersions)) {
            return ['ok' => false, 'code' => 'compatibility-invalid', 'reason' => 'allowedVersions должен быть списком'];
        }
        foreach ($allowedVersions as $version) {
            if (!self::token($version)) {
                return ['ok' => false, 'code' => 'compatibility-invalid', 'reason' => 'Недопустимая версия в списке'];
            }
        }
        $nodeMajor = $raw['nodeMajor'] ?? null;
        if ($nodeMajor !== null && (!is_int($nodeMajor) || $nodeMajor <= 0)) {
            return ['ok' => false, 'code' => 'compatibility-invalid', 'reason' => 'nodeMajor должен быть положительным целым'];
        }
        $requireComplete = $raw['requireComplete'] ?? true;
        if (!is_bool($requireComplete)) {
            return ['ok' => false, 'code' => 'compatibility-invalid', 'reason' => 'requireComplete должен быть логическим'];
        }
        return ['ok' => true, 'code' => 'ok', 'policy' => [
            'manifestSchemas' => array_values($schemas),
            'minVersion' => $raw['minVersion'] ?? null,
            'maxVersion' => $raw['maxVersion'] ?? null,
            'allowedVersions' => array_values($allowedVersions),
            'nodeMajor' => $nodeMajor,
            'requireComplete' => $requireComplete,
        ]];
    }

    /** @return array<int,int>|null */
    private static function versionParts($value): ?array
    {
        if (!is_string($value) || preg_match('/\A\d+(\.\d+){0,3}\z/D', $value) !== 1) return null;
        $parts = array_map('intval', explode('.', $value));
        while (count($parts) < 4) $parts[] = 0;
        return $parts;
    }

    public static function compareVersions($left, $right): ?int
    {
        $a = self::versionParts($left);
        $b = self::versionParts($right);
        if ($a === null || $b === null) return null;
        for ($index = 0; $index < 4; $index++) {
            if ($a[$index] !== $b[$index]) return $a[$index] < $b[$index] ? -1 : 1;
        }
        return 0;
    }

    private static function majorOf($value): ?int
    {
        if (!is_string($value)) return null;
        return preg_match('/\Av?(\d+)(?:\.|$)/D', trim($value), $match) === 1 ? (int)$match[1] : null;
    }

    private static function validateManifest(array $manifest): array
    {
        if (($manifest['schemaVersion'] ?? null) !== self::MANIFEST_SCHEMA) {
            return ['ok' => false, 'code' => 'manifest-invalid', 'reason' => 'Неизвестная версия manifest'];
        }
        $source = $manifest['source'] ?? [];
        if (($source['scope'] ?? null) !== 'algorithms' || !self::token($source['id'] ?? null) || !self::token($source['version'] ?? null)) {
            return ['ok' => false, 'code' => 'manifest-invalid', 'reason' => 'Недопустимый источник'];
        }
        if (!in_array($manifest['status'] ?? null, ['complete', 'partial', 'failed'], true) || !self::isDigest($manifest['hash'] ?? null)) {
            return ['ok' => false, 'code' => 'manifest-invalid', 'reason' => 'Поля manifest не по договору'];
        }
        if (!is_array($manifest['artifacts'] ?? null) || $manifest['artifacts'] === []) {
            return ['ok' => false, 'code' => 'manifest-invalid', 'reason' => 'Пустой перечень'];
        }
        $revision = $manifest['revision'] ?? [];
        if (!self::token($revision['epoch'] ?? null) || !self::decimal($revision['sequence'] ?? null)) {
            return ['ok' => false, 'code' => 'manifest-invalid', 'reason' => 'Недопустимая ревизия'];
        }
        return ['ok' => true, 'code' => 'ok'];
    }

    /**
     * Совместимость manifest с целью восстановления.
     * @param array<string,mixed> $manifest
     * @param array<string,mixed> $compatibility
     * @param array<string,mixed> $environment
     * @return array{ok:bool,code:string,reason?:string,checks:array<int,array<string,mixed>>}
     */
    public static function checkCompatibility(array $manifest, array $compatibility = [], array $environment = [], ?string $expectedManifestHash = null): array
    {
        $normalized = self::normalizeCompatibility($compatibility);
        if (!$normalized['ok']) {
            return ['ok' => false, 'code' => $normalized['code'], 'reason' => $normalized['reason'], 'checks' => []];
        }
        $structural = self::validateManifest($manifest);
        if (!$structural['ok']) {
            return ['ok' => false, 'code' => $structural['code'], 'reason' => $structural['reason'], 'checks' => []];
        }
        $policy = $normalized['policy'];
        $checks = [];
        $problems = [];

        $schemaOk = in_array($manifest['schemaVersion'], $policy['manifestSchemas'], true);
        $checks[] = ['name' => 'schema', 'ok' => $schemaOk, 'code' => $schemaOk ? 'ok' : 'incompatible-schema'];
        if (!$schemaOk) $problems[] = ['name' => 'schema', 'code' => 'incompatible-schema'];

        $complete = $manifest['status'] === 'complete';
        foreach ($manifest['artifacts'] as $artifact) {
            if (($artifact['status'] ?? null) !== 'present' || ($artifact['missingDependencies'] ?? []) !== []) $complete = false;
        }
        $completeOk = $policy['requireComplete'] ? $complete : true;
        $checks[] = ['name' => 'complete', 'ok' => $completeOk, 'code' => $completeOk ? 'ok' : 'incompatible-manifest'];
        if (!$completeOk) $problems[] = ['name' => 'complete', 'code' => 'incompatible-manifest'];

        $version = $manifest['source']['version'];
        $versionOk = true;
        if ($policy['allowedVersions'] !== []) {
            $versionOk = in_array($version, $policy['allowedVersions'], true);
        } else {
            if ($policy['minVersion'] !== null) {
                $compared = self::compareVersions($version, $policy['minVersion']);
                if ($compared === null || $compared < 0) $versionOk = false;
            }
            if ($versionOk && $policy['maxVersion'] !== null) {
                $compared = self::compareVersions($version, $policy['maxVersion']);
                if ($compared === null || $compared > 0) $versionOk = false;
            }
        }
        $checks[] = ['name' => 'version', 'ok' => $versionOk, 'code' => $versionOk ? 'ok' : 'incompatible-version', 'version' => $version];
        if (!$versionOk) $problems[] = ['name' => 'version', 'code' => 'incompatible-version'];

        $runtimeCheck = ['name' => 'runtime', 'ok' => true, 'code' => 'runtime-unknown'];
        if ($policy['nodeMajor'] !== null) {
            $target = self::majorOf($environment['node'] ?? null);
            $declared = self::majorOf($manifest['runtime']['node'] ?? null);
            if ($target === null) {
                $runtimeCheck = ['name' => 'runtime', 'ok' => false, 'code' => 'runtime-unavailable'];
            } elseif ($target !== $policy['nodeMajor'] || ($declared !== null && $declared !== $policy['nodeMajor'])) {
                $runtimeCheck = ['name' => 'runtime', 'ok' => false, 'code' => 'incompatible-runtime'];
            } else {
                $runtimeCheck = ['name' => 'runtime', 'ok' => true, 'code' => 'ok'];
            }
        }
        $checks[] = $runtimeCheck;
        if (!$runtimeCheck['ok']) $problems[] = ['name' => 'runtime', 'code' => $runtimeCheck['code']];

        $pinCheck = ['name' => 'pin', 'ok' => true, 'code' => 'ok'];
        if ($expectedManifestHash !== null) {
            if (!self::isDigest($expectedManifestHash) || $expectedManifestHash !== $manifest['hash']) {
                $pinCheck = ['name' => 'pin', 'ok' => false, 'code' => 'manifest-hash-mismatch'];
            }
        }
        $checks[] = $pinCheck;
        if (!$pinCheck['ok']) $problems[] = ['name' => 'pin', 'code' => $pinCheck['code']];

        return [
            'ok' => $problems === [],
            'code' => $problems === [] ? 'ok' : $problems[0]['code'],
            'checks' => $checks,
        ];
    }

    private static function builtin($name): bool
    {
        $builtins = ['assert', 'buffer', 'child_process', 'crypto', 'events', 'fs', 'http', 'https', 'module', 'os', 'path', 'stream', 'url', 'util', 'zlib'];
        return in_array($name, $builtins, true) || str_starts_with($name, 'node:');
    }

    /**
     * Доступность зависимостей: артефакты, внешние файлы (хеши) и пакеты.
     * @param array<string,mixed> $manifest
     * @param array<string,string> $payloads id → байты
     * @param array<string,string> $externalHashes путь → sha256 фактических байтов ('' при отсутствии)
     * @param array<int,string> $availablePackages
     * @return array{ok:bool,code:string,reason?:string,issues:array<int,array<string,mixed>>}
     */
    public static function checkDependencies(array $manifest, array $payloads, array $externalHashes = [], array $availablePackages = []): array
    {
        $issues = [];
        $known = [];
        foreach ($manifest['artifacts'] as $artifact) $known[$artifact['id']] = true;
        foreach ($manifest['artifacts'] as $artifact) {
            $bytes = $payloads[$artifact['id']] ?? null;
            if (!is_string($bytes)) {
                $issues[] = ['id' => $artifact['id'], 'code' => 'artifact-missing'];
                continue;
            }
            if (strlen($bytes) !== (int)$artifact['size'] || 'sha256:' . hash('sha256', $bytes) !== $artifact['hash']) {
                $issues[] = ['id' => $artifact['id'], 'code' => 'artifact-hash-mismatch'];
            }
            foreach ($artifact['dependencies'] ?? [] as $dependency) {
                if (!isset($known[$dependency]) || !is_string($payloads[$dependency] ?? null)) {
                    $issues[] = ['id' => $artifact['id'], 'code' => 'dependency-unavailable', 'dependency' => $dependency];
                }
            }
            foreach ($artifact['missingDependencies'] ?? [] as $missing) {
                $issues[] = ['id' => $artifact['id'], 'code' => 'dependency-unavailable', 'dependency' => $missing['specifier'] ?? null];
            }
            foreach ($artifact['external'] ?? [] as $external) {
                $hash = $externalHashes[$external['path']] ?? '';
                if ($hash === '') {
                    $issues[] = ['id' => $artifact['id'], 'code' => 'dependency-unavailable', 'path' => $external['path']];
                } elseif ($hash !== $external['hash']) {
                    $issues[] = ['id' => $artifact['id'], 'code' => 'dependency-changed', 'path' => $external['path']];
                }
            }
        }
        foreach ($manifest['packages'] ?? [] as $package) {
            if (!self::builtin($package) && !in_array($package, $availablePackages, true)) {
                $issues[] = ['code' => 'package-unavailable', 'package' => $package];
            }
        }
        return [
            'ok' => $issues === [],
            'code' => $issues === [] ? 'ok' : $issues[0]['code'],
            'issues' => $issues,
        ];
    }

    /** @return array{ok:bool,code:string,stagingDir?:string} */
    public static function validateStagingLocation(string $stagingRoot, string $stagingDir, ?string $repository = null, ?string $mirrorRoot = null): array
    {
        if ($stagingRoot === '') return ['ok' => false, 'code' => 'staging-policy-required'];
        if ($stagingDir === '') return ['ok' => false, 'code' => 'staging-required'];
        $root = self::normalizePath($stagingRoot);
        $target = self::normalizePath($stagingDir);
        if ($target === $root) return ['ok' => false, 'code' => 'staging-is-policy-root'];
        if (!self::inside($root, $target)) return ['ok' => false, 'code' => 'staging-outside-policy'];
        if ($repository !== null && $repository !== '') {
            $repo = self::normalizePath($repository);
            if (self::inside($repo, $target) || self::inside($target, $repo)) {
                return ['ok' => false, 'code' => 'staging-inside-source'];
            }
        }
        if ($mirrorRoot !== null && $mirrorRoot !== '') {
            $mirror = self::normalizePath($mirrorRoot);
            if (self::inside($mirror, $target) || self::inside($target, $mirror)) {
                return ['ok' => false, 'code' => 'staging-overlaps-mirror'];
            }
        }
        return ['ok' => true, 'code' => 'ok', 'stagingDir' => $target];
    }

    public static function makeRestoreId(string $manifestHash, string $stagingDir): string
    {
        return 'r-' . substr(hash('sha256', $manifestHash . "\0" . self::normalizePath($stagingDir)), 0, 32);
    }

    /** @return array<string,mixed> */
    public static function buildMarker(array $options): array
    {
        $required = ['restoreId', 'status', 'backupId', 'tier', 'manifest', 'manifestHash', 'manifestBytesHash', 'stagingDir',
            'actorId', 'reason', 'createdAt', 'activatedAt', 'mechanism', 'executed', 'manualStep'];
        foreach ($required as $key) {
            if (!array_key_exists($key, $options)) throw new RuntimeException('Нет поля отметки: ' . $key);
        }
        $manifest = $options['manifest'];
        $status = $options['status'];
        if (!in_array($status, self::STATUSES, true)) throw new RuntimeException('Недопустимое состояние');
        if (!self::isDigest($options['manifestHash'])) throw new RuntimeException('Недопустимый хеш manifest');
        if (!self::isDigest($options['manifestBytesHash'])) throw new RuntimeException('Недопустимый хеш байтов manifest');
        if (!self::timestamp($options['createdAt'])) throw new RuntimeException('Недопустимое время');
        $actor = is_string($options['actorId']) ? trim($options['actorId']) : '';
        $reason = is_string($options['reason']) ? trim($options['reason']) : '';
        if ($actor === '') throw new RuntimeException('Нужен автор');
        if ($reason === '') throw new RuntimeException('Нужна причина');
        $bytes = 0;
        foreach ($manifest['artifacts'] as $artifact) $bytes += (int)$artifact['size'];
        return [
            'schemaVersion' => self::RESTORE_SCHEMA,
            'restoreId' => $options['restoreId'],
            'status' => $status,
            'backupId' => $options['backupId'],
            'tier' => $options['tier'],
            'manifestHash' => $options['manifestHash'],
            'manifestBytesHash' => $options['manifestBytesHash'],
            'version' => $manifest['source']['version'],
            'revision' => ['epoch' => $manifest['revision']['epoch'], 'sequence' => $manifest['revision']['sequence']],
            'source' => [
                'id' => $manifest['source']['id'],
                'scope' => $manifest['source']['scope'],
                'version' => $manifest['source']['version'],
            ],
            'stagingDir' => self::normalizePath($options['stagingDir']),
            'artifactCount' => count($manifest['artifacts']),
            'bytes' => $bytes,
            'actorId' => $actor,
            'reason' => $reason,
            'createdAt' => $options['createdAt'],
            'activatedAt' => $options['activatedAt'],
            'activation' => [
                'mechanism' => $options['mechanism'],
                'executed' => $options['executed'] === true,
                'manualStep' => $options['manualStep'],
            ],
            'integrityNote' => 'Хеш подтверждает целостность версии, но не достоверность и не успешное развёртывание',
        ];
    }

    /** @return array{ok:bool,code:string,reason?:string} */
    public static function validateMarker(array $marker): array
    {
        if (($marker['schemaVersion'] ?? null) !== self::RESTORE_SCHEMA) return ['ok' => false, 'code' => 'marker-invalid'];
        if (!in_array($marker['status'] ?? null, self::STATUSES, true)) return ['ok' => false, 'code' => 'marker-invalid'];
        if (!self::isDigest($marker['manifestHash'] ?? null) || !self::isDigest($marker['manifestBytesHash'] ?? null)) {
            return ['ok' => false, 'code' => 'marker-invalid'];
        }
        if (!is_string($marker['stagingDir'] ?? null) || !self::timestamp($marker['createdAt'] ?? null)) {
            return ['ok' => false, 'code' => 'marker-invalid'];
        }
        if (($marker['status'] ?? '') === 'activated' &&
            (!self::timestamp($marker['activatedAt'] ?? null) || ($marker['activation']['executed'] ?? null) !== true)) {
            return ['ok' => false, 'code' => 'marker-invalid'];
        }
        $expected = self::makeRestoreId($marker['manifestHash'], $marker['stagingDir']);
        if ($expected !== ($marker['restoreId'] ?? null)) return ['ok' => false, 'code' => 'marker-mismatch'];
        return ['ok' => true, 'code' => 'ok'];
    }

    /**
     * План без записи: manifest, совместимость, зависимости, staging и механизм активации.
     * @param array<string,mixed> $copy
     * @param array<string,mixed> $staging
     * @return array{ok:bool,code:string,restoreId?:string,checks?:array<int,array<string,mixed>>}
     */
    public static function plan(array $copy, array $compatibility, array $dependencies, array $staging, string $mechanism = 'none'): array
    {
        $manifestHash = $copy['manifestHash'] ?? null;
        $stagingDir = $staging['stagingDir'] ?? '';
        if (!self::isDigest($manifestHash)) return ['ok' => false, 'code' => 'mirror-unavailable'];
        $location = self::validateStagingLocation($staging['stagingRoot'] ?? '', $stagingDir, $staging['repository'] ?? null, $staging['mirrorRoot'] ?? null);
        if (!$location['ok']) return ['ok' => false, 'code' => $location['code']];
        $restoreId = self::makeRestoreId($manifestHash, $location['stagingDir']);
        $checks = [
            ['name' => 'manifest', 'ok' => true, 'code' => 'ok'],
            ['name' => 'compatibility', 'ok' => $compatibility['ok'] ?? false, 'code' => $compatibility['code'] ?? 'incompatible-version'],
            ['name' => 'dependencies', 'ok' => $dependencies['ok'] ?? false, 'code' => $dependencies['code'] ?? 'dependency-unavailable'],
        ];
        $exists = ($staging['exists'] ?? false) === true;
        $entries = is_array($staging['entries'] ?? null) ? count($staging['entries']) : 0;
        $stagingCheck = ['name' => 'staging', 'ok' => true, 'code' => 'ok'];
        if (($staging['isSymlink'] ?? false) === true) {
            $stagingCheck = ['name' => 'staging', 'ok' => false, 'code' => 'staging-symlink'];
        } elseif ($exists && $entries > 0 && ($staging['markerRestoreId'] ?? null) !== $restoreId) {
            $stagingCheck = ['name' => 'staging', 'ok' => false, 'code' => 'staging-not-empty'];
        } elseif (($staging['markerRestoreId'] ?? null) === $restoreId && ($staging['verified'] ?? false) === true) {
            $stagingCheck = ['name' => 'staging', 'ok' => true, 'code' => 'already-staged'];
        }
        $checks[] = $stagingCheck;
        $failed = null;
        foreach ($checks as $check) {
            if ($check['ok'] !== true) { $failed = $check; break; }
        }
        $repeated = $stagingCheck['code'] === 'already-staged';
        return [
            'ok' => $failed === null,
            'code' => $failed['code'] ?? ($repeated ? 'already-staged' : 'ok'),
            'restoreId' => $restoreId,
            'repeated' => $repeated,
            'mechanism' => $mechanism,
            'candidate' => $mechanism === 'none',
            'checks' => $checks,
        ];
    }
}
