<?php
declare(strict_types=1);

/** Канонизация и проверка целостности без подтверждения авторства и прав. */
final class RitaMirrorCanonical
{
    private static function fail(string $message): void
    {
        throw new InvalidArgumentException($message);
    }

    private static function utf8(string $value): void
    {
        if (preg_match('//u', $value) !== 1) self::fail('Invalid UTF-8');
    }

    /** Каноническое мультимножество записей с полями и строками UTF-8. */
    public static function records(array $records): string
    {
        if (!array_is_list($records)) self::fail('Records must be a list');
        $rows = [];
        foreach ($records as $record) {
            if (!is_array($record)) self::fail('Record must be an array');
            $fields = [];
            foreach ($record as $name => $value) {
                if (!is_string($name)) self::fail('Field name must be a string');
                self::utf8($name);
                if ($value === null) $encoded = 'n';
                elseif (is_bool($value)) $encoded = $value ? 'b1' : 'b0';
                elseif (is_int($value)) $encoded = 'i' . (string)$value . ';';
                elseif (is_string($value)) {
                    self::utf8($value);
                    $encoded = 's' . strlen($value) . ':' . $value;
                } else self::fail('Unsupported value type');
                $fields[$name] = strlen($name) . ':' . $name . $encoded;
            }
            ksort($fields, SORT_STRING);
            $rows[] = 'r' . count($fields) . ':' . implode('', $fields);
        }
        sort($rows, SORT_STRING);
        return "rita-records/1\n" . count($rows) . ':' . implode('', $rows);
    }

    public static function sha256(string $bytes): string
    {
        return 'sha256:' . hash('sha256', $bytes);
    }

    /** Хеш точных сохранённых байтов manifest. */
    public static function manifestHash(string $bytes): string
    {
        return self::sha256($bytes);
    }

    public static function verifyManifestHash(string $bytes, string $expected): void
    {
        if (!self::digest($expected) || !hash_equals($expected, self::manifestHash($bytes))) self::fail('Manifest hash mismatch');
    }

    private static function keys($value, array $expected): void
    {
        if (!is_array($value)) self::fail('Expected object');
        $keys = array_keys($value);
        sort($keys, SORT_STRING);
        sort($expected, SORT_STRING);
        if ($keys !== $expected) self::fail('Unexpected object fields');
    }

    private static function matches($value, string $pattern): bool
    {
        return is_string($value) && preg_match($pattern, $value) === 1;
    }

    private static function token($value): bool
    {
        return self::matches($value, '/\A[A-Za-z0-9._-]{1,128}\z/D') && $value !== '.' && $value !== '..';
    }

    private static function decimal($value): bool
    {
        return self::matches($value, '/\A(?:0|[1-9][0-9]{0,19})\z/D');
    }

    private static function digest($value): bool
    {
        return self::matches($value, '/\Asha256:[0-9a-f]{64}\z/D');
    }

    /** Проверка схемы, корня и точных байтов объектов. */
    public static function validateManifest(array $manifest, array $payloads): void
    {
        self::keys($manifest, ['schemaVersion', 'source', 'revision', 'timestamp', 'hash', 'objects', 'status']);
        if ($manifest['schemaVersion'] !== 'rita-mirror/1') self::fail('Invalid schema version');
        self::keys($manifest['source'], ['id', 'scope', 'version']);
        $source = $manifest['source'];
        if (!self::token($source['id']) || !self::token($source['version']) ||
            !in_array($source['scope'], ['server-memory', 'desktop-memory', 'context-memory', 'knowledge', 'algorithms'], true)) self::fail('Invalid source');
        self::keys($manifest['revision'], ['epoch', 'sequence']);
        if (!self::token($manifest['revision']['epoch']) || !self::decimal($manifest['revision']['sequence'])) self::fail('Invalid revision');
        $time = $manifest['timestamp'];
        if (!self::matches($time, '/\A([0-9]{4})-([0-9]{2})-([0-9]{2})T([0-9]{2}):([0-9]{2}):([0-9]{2})\.[0-9]{3}Z\z/D') ||
            !preg_match('/\A([0-9]{4})-([0-9]{2})-([0-9]{2})T([0-9]{2}):([0-9]{2}):([0-9]{2})/', $time, $parts) ||
            !checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1]) || (int)$parts[4] > 23 || (int)$parts[5] > 59 || (int)$parts[6] > 59) self::fail('Invalid timestamp');
        if (!self::digest($manifest['hash']) || !in_array($manifest['status'], ['complete', 'partial', 'failed'], true)) self::fail('Invalid manifest');
        $objects = $manifest['objects'];
        if (!is_array($objects) || !array_is_list($objects) || count($objects) === 0) self::fail('Invalid objects');
        if (count($payloads) !== count($objects)) self::fail('Payload set mismatch');
        $lines = '';
        $previous = null;
        foreach ($objects as $object) {
            self::keys($object, ['id', 'size', 'hash']);
            $id = $object['id'];
            if (!self::token($id) || !self::decimal($object['size']) || !self::digest($object['hash']) ||
                ($previous !== null && strcmp($previous, $id) >= 0)) self::fail('Invalid object');
            $previous = $id;
            if (!array_key_exists($id, $payloads) || !is_string($payloads[$id]) ||
                (string)strlen($payloads[$id]) !== $object['size'] ||
                !hash_equals($object['hash'], self::sha256($payloads[$id]))) self::fail('Payload mismatch');
            $lines .= $id . ' ' . $object['size'] . ' ' . $object['hash'] . "\n";
        }
        if (!hash_equals($manifest['hash'], self::sha256($lines))) self::fail('Root hash mismatch');
    }
}
