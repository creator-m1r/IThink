<?php
declare(strict_types=1);

/**
 * Шифрование копий зеркала памяти Риты на носителе.
 *
 * Ключ не хранится в цели, журнале и manifest: он приходит из окружения
 * (`MIR_RITA_MIRROR_KEY`) или из закрытого файла (`MIR_RITA_MIRROR_KEY_FILE`,
 * права не шире 0600). В manifest попадает только алгоритм и отпечаток ключа
 * (`keyId`, необратимый hash), по которому видно, что копия зашифрована другим
 * ключом, но нельзя восстановить сам ключ.
 *
 * Объект хранится в конверте `RMC1`: версия, nonce, тег аутентификации и
 * шифротекст AES-256-GCM. Manifest по-прежнему описывает открытый размер и hash,
 * поэтому корневой hash и журнал не меняются, а порча шифротекста видна. Это
 * защита копии на носителе, а не замена резервному копированию и не
 * доказательство независимости носителей.
 *
 *   $cipher = RitaMirrorCipher::fromEnv();   // null — шифрование не включено
 *   $stored = $cipher->encrypt($payload);
 *   $payload = $cipher->decrypt($stored);
 */
final class RitaMirrorCipher
{
    public const SCHEMA = 'rita-mirror-cipher/1';
    public const ALGORITHM = 'aes-256-gcm';
    public const MAGIC = 'RMC1';
    public const NONCE_BYTES = 12;
    public const TAG_BYTES = 16;
    public const KEY_BYTES = 32;
    public const AAD = 'rita-mirror/1';

    private function __construct(private string $key)
    {
        if (!function_exists('openssl_encrypt') || !function_exists('openssl_decrypt')) {
            throw new RuntimeException('Модуль OpenSSL недоступен: шифрование копий невозможно.');
        }
        if (strlen($key) !== self::KEY_BYTES) throw new InvalidArgumentException('Ключ зеркала должен быть длиной 32 байта.');
    }

    /**
     * Ключ из окружения. Если ключ не задан, шифрование выключено (null).
     * Некорректный ключ или файл с широкими правами — ошибка, а не тихое
     * отключение шифрования.
     */
    public static function fromEnv(): ?self
    {
        $raw = getenv('MIR_RITA_MIRROR_KEY');
        if (is_string($raw) && trim($raw) !== '') {
            return new self(self::decodeKey(trim($raw)));
        }
        $file = getenv('MIR_RITA_MIRROR_KEY_FILE');
        if (is_string($file) && trim($file) !== '') {
            $path = trim($file);
            if (!is_file($path)) throw new RuntimeException('Файл ключа зеркала недоступен.');
            $perms = @fileperms($path);
            if ($perms === false) throw new RuntimeException('Не удалось проверить права файла ключа.');
            if (($perms & 0077) !== 0) throw new RuntimeException('Файл ключа зеркала доступен другим пользователям.');
            $bytes = @file_get_contents($path);
            if ($bytes === false) throw new RuntimeException('Не удалось прочитать файл ключа зеркала.');
            return new self(self::decodeKey(trim($bytes)));
        }
        return null;
    }

    /** Необратимый отпечаток ключа; им manifest показывает смену ключа, не раскрывая его. */
    public function keyId(): string
    {
        return 'sha256:' . hash_hmac('sha256', 'rita-mirror-key-id', $this->key);
    }

    public function algorithm(): string { return self::ALGORITHM; }

    /** Зашифровать объект в самодостаточный конверт RMC1. */
    public function encrypt(string $plain): string
    {
        $nonce = random_bytes(self::NONCE_BYTES);
        $tag = '';
        $ciphertext = openssl_encrypt($plain, self::ALGORITHM, $this->key, OPENSSL_RAW_DATA, $nonce, $tag, self::AAD, self::TAG_BYTES);
        if ($ciphertext === false || strlen($tag) !== self::TAG_BYTES) throw new RuntimeException('Не удалось зашифровать объект зеркала.');
        return self::MAGIC . $nonce . $tag . $ciphertext;
    }

    /** Расшифровать конверт RMC1. Неверный ключ и порча дают одинаковый отказ без подробностей. */
    public function decrypt(string $stored): string
    {
        if (!self::isEnvelope($stored)) throw new RuntimeException('Объект зеркала не является шифрованным конвертом.');
        $nonce = substr($stored, 4, self::NONCE_BYTES);
        $tag = substr($stored, 4 + self::NONCE_BYTES, self::TAG_BYTES);
        $ciphertext = substr($stored, 4 + self::NONCE_BYTES + self::TAG_BYTES);
        $plain = openssl_decrypt($ciphertext, self::ALGORITHM, $this->key, OPENSSL_RAW_DATA, $nonce, $tag, self::AAD);
        if ($plain === false) throw new RuntimeException('Ключ не подходит или объект зеркала повреждён.');
        return $plain;
    }

    public static function isEnvelope(string $stored): bool
    {
        return strlen($stored) >= 4 + self::NONCE_BYTES + self::TAG_BYTES
            && str_starts_with($stored, self::MAGIC);
    }

    private static function decodeKey(string $value): string
    {
        if (str_starts_with($value, 'base64:')) {
            $decoded = base64_decode(substr($value, 7), true);
            if ($decoded === false) throw new InvalidArgumentException('Ключ зеркала задан неверной base64-строкой.');
            return self::requireLength($decoded);
        }
        if (str_starts_with($value, 'hex:')) {
            $decoded = hex2bin(substr($value, 4));
            if ($decoded === false) throw new InvalidArgumentException('Ключ зеркала задан неверной hex-строкой.');
            return self::requireLength($decoded);
        }
        return self::requireLength($value);
    }

    private static function requireLength(string $key): string
    {
        if (strlen($key) !== self::KEY_BYTES) throw new InvalidArgumentException('Ключ зеркала должен быть длиной 32 байта.');
        return $key;
    }
}
