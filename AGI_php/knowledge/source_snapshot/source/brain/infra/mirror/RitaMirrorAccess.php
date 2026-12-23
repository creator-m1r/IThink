<?php
declare(strict_types=1);

/**
 * Права доступа к копиям зеркала памяти Риты.
 *
 * Политика цели лежит в `access.json` рядом с `current.json` и содержит только
 * соль и HMAC-отпечаток токена — сам токен не записывается ни в один файл.
 * Токен приходит из окружения (`MIR_RITA_MIRROR_TOKEN`) или из закрытого файла
 * (`MIR_RITA_MIRROR_TOKEN_FILE`, права не шире 0600).
 *
 * Пока политики нет, цель открыта: это сохраняет совместимость с уже
 * существующими копиями этапов 21–28. После `provision` чтение объектов,
 * сверка, восстановление, ротация и запись новой ревизии требуют токен.
 *
 *   RitaMirrorAccess::provision($root, $token);        // включить защиту
 *   RitaMirrorAccess::authorize($root, $token);        // true/false
 *   RitaMirrorAccess::assertAuthorized($root, $token); // исключение при отказе
 *   RitaMirrorAccess::status($root, $token);           // protected/authorized без секретов
 */
final class RitaMirrorAccessDenied extends RuntimeException
{
}

final class RitaMirrorAccess
{
    public const SCHEMA = 'rita-mirror-access/1';
    public const FILE = 'access.json';
    public const ALGORITHM = 'hmac-sha256';
    public const MIN_TOKEN_LENGTH = 16;

    public static function file(string $root): string
    {
        return rtrim($root, '/') . '/' . self::FILE;
    }

    public static function required(string $root): bool
    {
        return is_file(self::file($root));
    }

    /**
     * Включить защиту цели токеном. Токен достаточно длинный, чтобы его нельзя
     * было подобрать; в файл попадают только соль и HMAC.
     *
     * @return array{schemaVersion:string,algorithm:string,protected:bool,createdAt:string}
     */
    public static function provision(string $root, string $token): array
    {
        $token = trim($token);
        if (strlen($token) < self::MIN_TOKEN_LENGTH) {
            throw new InvalidArgumentException('Токен доступа зеркала слишком короткий.');
        }
        if (!is_dir($root) && !@mkdir($root, 0700, true) && !is_dir($root)) {
            throw new RuntimeException('Не удалось создать каталог цели.');
        }
        $salt = random_bytes(16);
        $row = [
            'schemaVersion' => self::SCHEMA,
            'algorithm' => self::ALGORITHM,
            'salt' => bin2hex($salt),
            'hash' => hash_hmac('sha256', $token, $salt),
            'createdAt' => gmdate('Y-m-d\TH:i:s') . '.000Z',
        ];
        self::write(self::file($root), $row);
        return [
            'schemaVersion' => self::SCHEMA,
            'algorithm' => self::ALGORITHM,
            'protected' => true,
            'createdAt' => $row['createdAt'],
        ];
    }

    /** Без политики цель открыта; с политикой нужен совпадающий токен. */
    public static function authorize(string $root, ?string $token): bool
    {
        $file = self::file($root);
        if (!is_file($file)) return true;
        $policy = self::read($file);
        if ($policy === null) return false;
        if ($token === null || trim($token) === '') return false;
        $salt = hex2bin($policy['salt']);
        if ($salt === false) return false;
        return hash_equals($policy['hash'], hash_hmac('sha256', trim($token), $salt));
    }

    public static function assertAuthorized(string $root, ?string $token): void
    {
        if (!self::authorize($root, $token)) throw new RitaMirrorAccessDenied('Доступ к копиям зеркала запрещён.');
    }

    /**
     * Токен из окружения или закрытого файла. Пустая строка означает «не задан»;
     * файл с широкими правами — отказ, а не тихое чтение секрета.
     */
    public static function tokenFromEnv(): ?string
    {
        $raw = getenv('MIR_RITA_MIRROR_TOKEN');
        if (is_string($raw) && trim($raw) !== '') return trim($raw);
        $file = getenv('MIR_RITA_MIRROR_TOKEN_FILE');
        if (!is_string($file) || trim($file) === '') return null;
        $path = trim($file);
        if (!is_file($path)) throw new RuntimeException('Файл токена зеркала недоступен.');
        $perms = @fileperms($path);
        if ($perms === false) throw new RuntimeException('Не удалось проверить права файла токена.');
        if (($perms & 0077) !== 0) throw new RuntimeException('Файл токена зеркала доступен другим пользователям.');
        $bytes = @file_get_contents($path);
        if ($bytes === false) throw new RuntimeException('Не удалось прочитать файл токена зеркала.');
        $token = trim($bytes);
        return $token === '' ? null : $token;
    }

    /** Состояние защиты без соли, отпечатка и токена. */
    public static function status(string $root, ?string $token): array
    {
        return [
            'schemaVersion' => self::SCHEMA,
            'protected' => self::required($root),
            'authorized' => self::authorize($root, $token),
        ];
    }

    /** @return array{hash:string,salt:string}|null */
    private static function read(string $file): ?array
    {
        $bytes = @file_get_contents($file);
        if ($bytes === false) return null;
        $row = json_decode($bytes, true);
        if (!is_array($row)
            || ($row['schemaVersion'] ?? null) !== self::SCHEMA
            || ($row['algorithm'] ?? null) !== self::ALGORITHM
            || !is_string($row['salt'] ?? null)
            || preg_match('/^[a-f0-9]{32}$/', $row['salt']) !== 1
            || !is_string($row['hash'] ?? null)
            || preg_match('/^[a-f0-9]{64}$/', $row['hash']) !== 1) {
            return null;
        }
        return ['salt' => $row['salt'], 'hash' => $row['hash']];
    }

    /** @param array<string,mixed> $row */
    private static function write(string $file, array $row): void
    {
        $bytes = json_encode($row, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
        $tmp = $file . '.tmp-' . bin2hex(random_bytes(6));
        if (@file_put_contents($tmp, $bytes) !== strlen($bytes)) {
            @unlink($tmp);
            throw new RuntimeException('Не удалось записать политику доступа.');
        }
        @chmod($tmp, 0600);
        if (!@rename($tmp, $file)) {
            @unlink($tmp);
            throw new RuntimeException('Не удалось опубликовать политику доступа.');
        }
        @chmod($file, 0600);
    }
}
