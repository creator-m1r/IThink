<?php
declare(strict_types=1);

/**
 * Серверный порт правил зеркала доверенных артефактов алгоритмов.
 *
 * Проверяет размещение, происхождение байтов и целостность набора объектов.
 * Байты берутся только из доверенного репозитория и только для артефактов
 * опубликованного manifest; код из строк базы не исполняется. Активация требует
 * явного подтверждения, автора и причины. Хеш подтверждает целостность, но не
 * авторство и не истинность. Проверено только `php -l`.
 */
final class RitaMirrorArtifacts
{
    public const MIRROR_SCHEMA = 'rita-artifact-mirror/1';
    public const ACTIVATION_SCHEMA = 'rita-artifact-activation/1';
    public const META_OBJECT_ID = 'meta.algorithms-manifest';
    public const SOURCE_SCOPE = 'algorithms';
    public const TRUSTED_ORIGINS = ['repository'];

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

    /** Исполняемый исходник, а не данные и не произвольный файл пользователя. */
    public static function isCodePath($value): bool
    {
        if (!is_string($value) || preg_match('/\.(php|mjs|cjs|js|jsx|ts)\z/i', $value) !== 1) return false;
        if (preg_match('/\.(sql|sqlite|sqlite3|db|json|jsonl|csv|txt|png|jpg|pdf)\z/i', $value) === 1) return false;
        return preg_match('#(^|/)(data|temp_data|kb|kb-code|docs)/#', $value) !== 1;
    }

    /** @return array{ok:bool,code:string,origin?:string} */
    public static function trustedOrigin($origin): array
    {
        if (!is_string($origin) || $origin === '') {
            return ['ok' => false, 'code' => 'origin-required'];
        }
        if (in_array($origin, self::TRUSTED_ORIGINS, true)) {
            return ['ok' => true, 'code' => 'ok', 'origin' => $origin];
        }
        return ['ok' => false, 'code' => 'untrusted-origin'];
    }

    private static function normalizePath(string $value): string
    {
        $absolute = $value !== '' && $value[0] === '/';
        $segments = explode('/', str_replace('\\', '/', $value));
        $out = [];
        foreach ($segments as $segment) {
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

    /** @return array{ok:bool,code:string,path?:string,base?:string} */
    public static function resolveDestination(string $base, string $requested): array
    {
        if ($base === '') return ['ok' => false, 'code' => 'policy-required'];
        if ($requested === '') return ['ok' => false, 'code' => 'destination-required'];
        $root = self::normalizePath($base);
        $target = self::normalizePath($requested);
        if ($target === $root) return ['ok' => false, 'code' => 'destination-is-policy-root'];
        if (!self::inside($root, $target)) return ['ok' => false, 'code' => 'destination-outside-policy'];
        return ['ok' => true, 'code' => 'ok', 'path' => $target, 'base' => $root];
    }

    /** @param array<string,string|null> $paths */
    public static function validatePlacement(array $paths): array
    {
        $repository = $paths['repository'] ?? '';
        $mirror = $paths['mirrorRoot'] ?? '';
        $destination = $paths['destinationRoot'] ?? '';
        if ($repository === '' || $mirror === '' || $destination === '') {
            return ['ok' => false, 'code' => 'placement-required'];
        }
        $check = self::resolveDestination($destination, $mirror);
        if (!$check['ok']) return $check;
        $repo = self::normalizePath($repository);
        $mirrorPath = self::normalizePath($mirror);
        if (self::inside($repo, $mirrorPath) || self::inside($mirrorPath, $repo)) {
            return ['ok' => false, 'code' => 'destination-inside-source'];
        }
        $algorithmStore = $paths['algorithmsStoreDir'] ?? null;
        if ($algorithmStore !== null && $algorithmStore !== '') {
            $algorithms = self::normalizePath($algorithmStore);
            if (self::inside($algorithms, $mirrorPath) || self::inside($mirrorPath, $algorithms)) {
                return ['ok' => false, 'code' => 'destination-inside-algorithm-store'];
            }
        }
        $activation = $paths['activationRoot'] ?? null;
        if ($activation !== null && $activation !== '') {
            $activationCheck = self::resolveDestination($destination, $activation);
            if (!$activationCheck['ok']) return $activationCheck;
            $activationPath = self::normalizePath($activation);
            if (self::inside($mirrorPath, $activationPath) || self::inside($activationPath, $mirrorPath)) {
                return ['ok' => false, 'code' => 'activation-overlaps-mirror'];
            }
            if (self::inside($repo, $activationPath) || self::inside($activationPath, $repo)) {
                return ['ok' => false, 'code' => 'activation-inside-source'];
            }
        }
        return ['ok' => true, 'code' => 'ok'];
    }

    /** @param array<string,mixed> $options */
    public static function normalizeActivation(array $options): array
    {
        if (($options['confirm'] ?? false) !== true) {
            return ['ok' => false, 'code' => 'confirmation-required'];
        }
        $actor = is_string($options['actorId'] ?? null) ? trim($options['actorId']) : '';
        if ($actor === '') return ['ok' => false, 'code' => 'actor-required'];
        $reason = is_string($options['reason'] ?? null) ? trim($options['reason']) : '';
        $length = function_exists('mb_strlen') ? mb_strlen($reason) : strlen($reason);
        if ($length < 3) return ['ok' => false, 'code' => 'reason-required'];
        return ['ok' => true, 'code' => 'ok', 'actorId' => $actor, 'reason' => $reason];
    }

    /**
     * Разбор набора объектов зеркала: manifest внутри копии, артефакты и лишние объекты.
     * @param array<string,mixed> $backupManifest
     * @param array<string,string> $payloads id → байты
     * @return array{ok:bool,code:string,issues:array<int,array<string,mixed>>}
     */
    public static function inspectMirror(array $backupManifest, array $payloads): array
    {
        $objects = $backupManifest['objects'] ?? null;
        if (!is_array($objects) || $objects === []) {
            return ['ok' => false, 'code' => 'mirror-manifest-corrupt', 'issues' => [['code' => 'mirror-manifest-corrupt']]];
        }
        $byId = [];
        foreach ($objects as $object) {
            if (!is_array($object) || !is_string($object['id'] ?? null)) {
                return ['ok' => false, 'code' => 'mirror-manifest-corrupt', 'issues' => [['code' => 'mirror-manifest-corrupt']]];
            }
            $byId[$object['id']] = $object;
        }
        if (!isset($byId[self::META_OBJECT_ID])) {
            return ['ok' => false, 'code' => 'meta-missing', 'issues' => [['code' => 'meta-missing']]];
        }
        $meta = $byId[self::META_OBJECT_ID];
        $metaBytes = $payloads[self::META_OBJECT_ID] ?? null;
        if (!is_string($metaBytes)) {
            return ['ok' => false, 'code' => 'meta-missing', 'issues' => [['code' => 'meta-missing']]];
        }
        $metaHash = 'sha256:' . hash('sha256', $metaBytes);
        if ((string) strlen($metaBytes) !== (string) ($meta['size'] ?? '') || !self::digest($meta['hash'] ?? null)
            || !hash_equals($meta['hash'], $metaHash)) {
            return ['ok' => false, 'code' => 'meta-corrupt', 'issues' => [['code' => 'meta-corrupt']]];
        }
        $manifest = json_decode($metaBytes, true);
        if (!is_array($manifest) || ($manifest['schemaVersion'] ?? null) !== 'rita-algorithms/1'
            || ($manifest['source']['scope'] ?? null) !== self::SOURCE_SCOPE
            || ($manifest['status'] ?? null) !== 'complete') {
            return ['ok' => false, 'code' => 'meta-invalid', 'issues' => [['code' => 'meta-invalid']]];
        }
        $issues = [];
        $artifactIds = [];
        foreach ($manifest['artifacts'] ?? [] as $artifact) {
            $id = $artifact['id'] ?? null;
            if (!is_string($id) || !self::isSafePath($artifact['path'] ?? null) || !self::isCodePath($artifact['path'] ?? null)) {
                $issues[] = ['code' => 'artifact-not-code', 'id' => is_string($id) ? $id : null];
                continue;
            }
            $artifactIds[$id] = true;
            if (!isset($byId[$id]) || !isset($payloads[$id])) {
                $issues[] = ['code' => 'artifact-missing', 'id' => $id];
                continue;
            }
            $bytes = $payloads[$id];
            if ((string) strlen($bytes) !== (string) ($artifact['size'] ?? '')) {
                $issues[] = ['code' => 'artifact-size-mismatch', 'id' => $id];
                continue;
            }
            if (!self::digest($artifact['hash'] ?? null) || !hash_equals($artifact['hash'], 'sha256:' . hash('sha256', $bytes))) {
                $issues[] = ['code' => 'artifact-hash-mismatch', 'id' => $id];
            }
        }
        foreach (array_keys($byId) as $id) {
            if ($id === self::META_OBJECT_ID) continue;
            if (!isset($artifactIds[$id])) $issues[] = ['code' => 'unexpected-object', 'id' => $id];
        }
        return [
            'ok' => $issues === [],
            'code' => $issues === [] ? 'ok' : (string) $issues[0]['code'],
            'issues' => $issues,
        ];
    }

    /** @param array<string,mixed> $marker */
    public static function isActivationMarker($marker): bool
    {
        return is_array($marker) && ($marker['schemaVersion'] ?? null) === self::ACTIVATION_SCHEMA
            && is_string($marker['manifestHash'] ?? null) && ($marker['executed'] ?? null) === false;
    }
}
