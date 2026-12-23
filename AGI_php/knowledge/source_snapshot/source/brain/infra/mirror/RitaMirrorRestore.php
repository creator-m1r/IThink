<?php
declare(strict_types=1);

/**
 * Серверный порт правил восстановления памяти: неделимый архив, проверка схемы,
 * прав и хешей до переключения, план и повтор. Это проверка решений, а не файловая
 * раскладка и не подтверждение достоверности фактов. Проверено только `php -l`.
 */
final class RitaMirrorRestore
{
    public const ARCHIVE_SCHEMA = 'rita-memory-archive/1';
    public const ARCHIVE_MAGIC = "RITA-MEMORY-ARCHIVE/1\n";
    public const ARCHIVE_FOOTER = 'RITA-ARCHIVE-END/1';
    public const SCHEMA_SCHEMA = 'rita-memory-schema/1';
    public const MARKER_SCHEMA = 'rita-restore-marker/1';
    public const FORMATS = ['jsonl', 'json', 'text'];
    public const FIELD_TYPES = ['string', 'number', 'boolean'];
    public const RESERVED_PATHS = ['manifest.json', 'schema.json', '_restore.json'];
    public const DIR_MODE = 0700;
    public const FILE_MODE = 0600;
    public const INTEGRITY_NOTE = 'Хеш подтверждает целостность архива, но не достоверность записанных фактов';

    private static function fail(string $message): void
    {
        throw new InvalidArgumentException($message);
    }

    private static function token($value): bool
    {
        return is_string($value) && preg_match('/\A[A-Za-z0-9._-]{1,128}\z/D', $value) === 1
            && $value !== '.' && $value !== '..';
    }

    private static function timestamp($value): bool
    {
        return is_string($value) && preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z\z/D', $value) === 1
            && (new DateTimeImmutable($value))->format('Y-m-d\TH:i:s.v\Z') === $value;
    }

    public static function digest(string $bytes): string
    {
        return 'sha256:' . hash('sha256', $bytes);
    }

    private static function isDigest($value): bool
    {
        return is_string($value) && preg_match('/\Asha256:[0-9a-f]{64}\z/D', $value) === 1;
    }

    private static function decimal($value): bool
    {
        return (is_string($value) || is_int($value)) && preg_match('/\A(0|[1-9][0-9]{0,19})\z/D', (string)$value) === 1;
    }

    private static function safePath($value): bool
    {
        if (!is_string($value) || $value === '' || strlen($value) > 512) return false;
        if ($value[0] === '/' || str_contains($value, '\\') || str_contains($value, "\0")) return false;
        $segments = explode('/', $value);
        if (count($segments) > 8) return false;
        foreach ($segments as $segment) {
            if (preg_match('/\A[A-Za-z0-9._-]{1,128}\z/D', $segment) !== 1 || $segment === '.' || $segment === '..') {
                return false;
            }
        }
        return true;
    }

    /** @return array{schemaVersion:string,objects:array} */
    public static function normalizeSchema(array $schema): array
    {
        if (array_keys($schema) !== ['schemaVersion', 'objects'] && array_keys($schema) !== ['objects', 'schemaVersion']) {
            self::fail('Схема должна содержать schemaVersion и objects');
        }
        if (($schema['schemaVersion'] ?? null) !== self::SCHEMA_SCHEMA) self::fail('Неизвестная версия схемы памяти');
        $raw = $schema['objects'] ?? null;
        if (!is_array($raw) || count($raw) === 0) self::fail('Пустая схема памяти запрещена');
        $objects = [];
        foreach ($raw as $item) {
            if (!is_array($item)) self::fail('Описание объекта схемы должно быть массивом');
            foreach (array_keys($item) as $key) {
                if (!in_array($key, ['id', 'path', 'format', 'required', 'fields'], true)) self::fail('Лишние поля в описании объекта схемы');
            }
            $id = $item['id'] ?? null;
            $path = $item['path'] ?? null;
            $format = $item['format'] ?? null;
            if (!self::token($id)) self::fail('Недопустимый идентификатор объекта схемы');
            if (!self::safePath($path)) self::fail('Небезопасный путь объекта ' . $id);
            if (in_array($path, self::RESERVED_PATHS, true)) self::fail('Путь ' . $path . ' занят служебным файлом');
            if (!in_array($format, self::FORMATS, true)) self::fail('Неизвестный формат объекта ' . $id);
            $required = $item['required'] ?? true;
            if (!is_bool($required)) self::fail('Признак required должен быть логическим');
            $fields = $item['fields'] ?? [];
            if (!is_array($fields)) self::fail('Поля схемы должны быть списком');
            if (($format === 'jsonl' || $format === 'json') && count($fields) === 0) self::fail('Для формата ' . $format . ' нужны обязательные поля');
            if ($format === 'text' && count($fields) !== 0) self::fail('Текстовый объект не описывает поля');
            $normalizedFields = [];
            foreach ($fields as $field) {
                if (!is_array($field) || array_keys($field) !== ['name', 'type']) self::fail('Поле схемы должно содержать только name и type');
                if (!is_string($field['name']) || preg_match('/\A[A-Za-z0-9._-]{1,64}\z/D', $field['name']) !== 1) self::fail('Недопустимое имя поля');
                if (!in_array($field['type'], self::FIELD_TYPES, true)) self::fail('Недопустимый тип поля ' . $field['name']);
                $normalizedFields[] = ['name' => $field['name'], 'type' => $field['type']];
            }
            $names = array_column($normalizedFields, 'name');
            if (count(array_unique($names)) !== count($names)) self::fail('Повтор поля в объекте ' . $id);
            $objects[] = ['id' => $id, 'path' => $path, 'format' => $format, 'required' => $required, 'fields' => $normalizedFields];
        }
        usort($objects, static fn(array $a, array $b): int => strcmp($a['id'], $b['id']));
        $ids = array_column($objects, 'id');
        if (count(array_unique($ids)) !== count($ids)) self::fail('Повтор объекта в схеме');
        $paths = array_column($objects, 'path');
        if (count(array_unique($paths)) !== count($paths)) self::fail('Повтор пути в схеме');
        foreach ($paths as $left) {
            foreach ($paths as $right) {
                if ($left !== $right && str_starts_with($right, $left . '/')) self::fail('Путь ' . $left . ' пересекается с ' . $right);
            }
        }
        return ['schemaVersion' => self::SCHEMA_SCHEMA, 'objects' => $objects];
    }

    /** @return array{ok:bool,code:string,object?:string} */
    public static function checkSchemaAgainstManifest(array $schema, array $manifest): array
    {
        $declared = [];
        foreach ($schema['objects'] as $object) $declared[$object['id']] = $object;
        $present = [];
        foreach ($manifest['objects'] as $object) $present[$object['id']] = true;
        foreach ($schema['objects'] as $object) {
            if ($object['required'] && !array_key_exists($object['id'], $present)) {
                return ['ok' => false, 'code' => 'schema-object-missing', 'object' => $object['id']];
            }
        }
        foreach (array_keys($present) as $id) {
            if (!array_key_exists($id, $declared)) return ['ok' => false, 'code' => 'unmapped-object', 'object' => $id];
        }
        return ['ok' => true, 'code' => 'ok'];
    }

    /** @return array{ok:bool,code:string,records:int} */
    public static function checkPayloadSchema(array $schema, array $payloads): array
    {
        $records = 0;
        foreach ($schema['objects'] as $object) {
            if (!array_key_exists($object['id'], $payloads)) {
                if ($object['required']) return ['ok' => false, 'code' => 'schema-object-missing', 'records' => $records];
                continue;
            }
            $text = (string)$payloads[$object['id']];
            if ($object['format'] === 'text') { $records++; continue; }
            if ($object['format'] === 'jsonl') {
                $lines = array_values(array_filter(explode("\n", $text), static fn(string $line): bool => trim($line) !== ''));
                foreach ($lines as $index => $line) {
                    $record = json_decode($line, true);
                    if (!is_array($record) || json_last_error() !== JSON_ERROR_NONE) {
                        return ['ok' => false, 'code' => 'schema-parse', 'records' => $records];
                    }
                    if (!self::checkRecord($object, $record)) return ['ok' => false, 'code' => 'schema-mismatch', 'records' => $records];
                    $records++;
                }
                continue;
            }
            $parsed = json_decode($text, true);
            if (json_last_error() !== JSON_ERROR_NONE) return ['ok' => false, 'code' => 'schema-parse', 'records' => $records];
            $list = array_is_list($parsed) ? $parsed : [$parsed];
            foreach ($list as $record) {
                if (!is_array($record) || !self::checkRecord($object, $record)) {
                    return ['ok' => false, 'code' => 'schema-mismatch', 'records' => $records];
                }
                $records++;
            }
        }
        return ['ok' => true, 'code' => 'ok', 'records' => $records];
    }

    private static function checkRecord(array $object, array $record): bool
    {
        foreach ($object['fields'] as $field) {
            if (!array_key_exists($field['name'], $record)) return false;
            $value = $record[$field['name']];
            $type = is_int($value) || is_float($value) ? 'number' : (is_bool($value) ? 'boolean' : gettype($value));
            if ($type !== $field['type']) return false;
        }
        return true;
    }

    /** @return array{ok:bool,code:string,reason:string} */
    public static function checkManifest(array $manifest, array $payloads): array
    {
        $fields = ['schemaVersion', 'source', 'revision', 'timestamp', 'hash', 'objects', 'status'];
        $keys = array_keys($manifest);
        sort($keys);
        $expected = $fields;
        sort($expected);
        if ($keys !== $expected) return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Состав полей manifest не по договору'];
        if (($manifest['schemaVersion'] ?? null) !== 'rita-mirror/1') return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Неизвестная версия manifest'];
        if (!is_array($manifest['objects']) || count($manifest['objects']) === 0) return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Пустой состав'];
        $lines = '';
        $previous = null;
        foreach ($manifest['objects'] as $object) {
            if (!is_array($object) || !self::token($object['id'] ?? null) || !self::decimal($object['size'] ?? null) || !self::isDigest($object['hash'] ?? null)) {
                return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Недопустимое описание объекта'];
            }
            if ($previous !== null && !($previous < $object['id'])) return ['ok' => false, 'code' => 'invalid-manifest', 'reason' => 'Объекты не упорядочены'];
            $previous = $object['id'];
            if (!array_key_exists($object['id'], $payloads)) return ['ok' => false, 'code' => 'payload-missing', 'reason' => 'Нет объекта ' . $object['id']];
            $bytes = (string)$payloads[$object['id']];
            if ((string)strlen($bytes) !== (string)$object['size']) return ['ok' => false, 'code' => 'payload-size-mismatch', 'reason' => 'Размер не совпадает'];
            if (self::digest($bytes) !== $object['hash']) return ['ok' => false, 'code' => 'payload-hash-mismatch', 'reason' => 'Хеш объекта не совпадает'];
            $lines .= $object['id'] . ' ' . $object['size'] . ' ' . $object['hash'] . "\n";
        }
        if (self::digest($lines) !== ($manifest['hash'] ?? null)) return ['ok' => false, 'code' => 'manifest-hash-mismatch', 'reason' => 'Корневой хеш не совпадает'];
        return ['ok' => true, 'code' => 'ok', 'reason' => 'Manifest и содержимое совпадают'];
    }

    public static function encodeArchive(array $manifest, array $schema, array $payloads): string
    {
        $check = self::checkManifest($manifest, $payloads);
        if (!$check['ok']) self::fail('Manifest и байты не сходятся: ' . $check['code']);
        $normalized = self::normalizeSchema($schema);
        $mapped = self::checkSchemaAgainstManifest($normalized, $manifest);
        if (!$mapped['ok']) self::fail('Объекты не описаны схемой');
        $payloadCheck = self::checkPayloadSchema($normalized, $payloads);
        if (!$payloadCheck['ok']) self::fail('Записи не соответствуют схеме: ' . $payloadCheck['code']);
        $descriptor = json_encode(['schemaVersion' => self::ARCHIVE_SCHEMA, 'manifest' => $manifest, 'schema' => $normalized], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $descriptor .= "\n";
        $body = self::ARCHIVE_MAGIC . strlen($descriptor) . "\n" . $descriptor;
        foreach ($manifest['objects'] as $object) $body .= (string)$payloads[$object['id']];
        return $body . self::ARCHIVE_FOOTER . ' ' . strlen($body) . ' ' . self::digest($body) . "\n";
    }

    /** @return array{ok:bool,code:string,reason?:string,archiveHash?:string,manifestHash?:string,manifest?:array,schema?:array,payloads?:array,records?:int,size?:int} */
    public static function decodeArchive(string $bytes): array
    {
        $fail = static fn(string $code, string $reason): array => ['ok' => false, 'code' => $code, 'reason' => $reason];
        if ($bytes === '') return $fail('archive-truncated', 'Архив пуст');
        $magicLength = strlen(self::ARCHIVE_MAGIC);
        if (strlen($bytes) < $magicLength + 2) return $fail('archive-truncated', 'Архив оборван до шапки');
        if (substr($bytes, 0, $magicLength) !== self::ARCHIVE_MAGIC) return $fail('archive-magic', 'Неизвестный формат архива памяти');
        if (substr($bytes, -1) !== "\n") return $fail('archive-truncated', 'Нет завершающей строки: архив оборван');
        $end = strlen($bytes) - 1;
        $hashStart = $end - 71;
        if ($hashStart < $magicLength) return $fail('archive-truncated', 'Служебная строка конца архива не найдена');
        $footerHash = substr($bytes, $hashStart, 71);
        if (!self::isDigest($footerHash)) return $fail('archive-truncated', 'Служебная строка конца архива повреждена');
        if (substr($bytes, $hashStart - 1, 1) !== ' ') return $fail('archive-truncated', 'Служебная строка конца архива повреждена');
        $digitStart = $hashStart - 1;
        while ($digitStart > 0 && preg_match('/[0-9]/', substr($bytes, $digitStart - 1, 1)) === 1) $digitStart--;
        if ($digitStart === $hashStart - 1) return $fail('archive-truncated', 'В служебной строке нет длины тела');
        $bodyLengthText = substr($bytes, $digitStart, $hashStart - 1 - $digitStart);
        if (!self::decimal($bodyLengthText)) return $fail('archive-truncated', 'Недопустимая длина тела архива');
        if (substr($bytes, $digitStart - 1, 1) !== ' ') return $fail('archive-truncated', 'Служебная строка конца архива повреждена');
        $footerStart = $digitStart - 1 - strlen(self::ARCHIVE_FOOTER);
        if ($footerStart < $magicLength) return $fail('archive-truncated', 'Служебная строка конца архива не найдена');
        if (substr($bytes, $footerStart, strlen(self::ARCHIVE_FOOTER)) !== self::ARCHIVE_FOOTER) {
            return $fail('archive-truncated', 'Служебная строка конца архива не найдена');
        }
        $body = substr($bytes, 0, $footerStart);
        $bodyLength = (int)$bodyLengthText;
        if (strlen($body) < $bodyLength) return $fail('archive-truncated', 'Архив оборван: ' . strlen($body) . ' из ' . $bodyLength . ' байт');
        if (strlen($body) > $bodyLength) return $fail('archive-length-mismatch', 'Длина тела архива больше заявленной');
        if (self::digest($body) !== $footerHash) return $fail('archive-hash-mismatch', 'Хеш тела архива не совпадает со служебной строкой');

        $lengthBreak = strpos($body, "\n", $magicLength);
        if ($lengthBreak === false) return $fail('archive-truncated', 'Нет длины описания архива');
        $descriptorLengthText = substr($body, $magicLength, $lengthBreak - $magicLength);
        if (!self::decimal($descriptorLengthText) || (int)$descriptorLengthText <= 0) return $fail('archive-layout-invalid', 'Недопустимая длина описания архива');
        $descriptorStart = $lengthBreak + 1;
        $descriptorEnd = $descriptorStart + (int)$descriptorLengthText;
        if ($descriptorEnd > strlen($body)) return $fail('archive-truncated', 'Описание архива оборвано');
        $descriptor = json_decode(substr($body, $descriptorStart, (int)$descriptorLengthText), true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($descriptor)) return $fail('archive-descriptor-corrupt', 'Описание архива не разбирается как JSON');
        if (($descriptor['schemaVersion'] ?? null) !== self::ARCHIVE_SCHEMA || !array_key_exists('manifest', $descriptor) || !array_key_exists('schema', $descriptor)) {
            return $fail('archive-descriptor-invalid', 'Описание архива не по договору');
        }
        $manifest = $descriptor['manifest'];
        if (!is_array($manifest) || !is_array($manifest['objects'] ?? null)) return $fail('archive-descriptor-invalid', 'В архиве нет manifest');
        $payloads = [];
        $offset = $descriptorEnd;
        $total = 0;
        foreach ($manifest['objects'] as $object) {
            if (!self::decimal($object['size'] ?? null)) return $fail('archive-descriptor-invalid', 'Недопустимый размер объекта');
            $size = (int)$object['size'];
            $payloads[$object['id']] = substr($body, $offset, $size);
            $offset += $size;
            $total += $size;
        }
        if ($descriptorEnd + $total !== strlen($body)) return $fail('archive-layout-invalid', 'Сумма размеров объектов не совпадает с телом архива');
        $manifestCheck = self::checkManifest($manifest, $payloads);
        if (!$manifestCheck['ok']) return $fail($manifestCheck['code'], $manifestCheck['reason']);
        try {
            $schema = self::normalizeSchema($descriptor['schema']);
        } catch (InvalidArgumentException $error) {
            return $fail('schema-invalid', $error->getMessage());
        }
        $mapped = self::checkSchemaAgainstManifest($schema, $manifest);
        if (!$mapped['ok']) return $fail($mapped['code'], 'Объекты не описаны схемой');
        $payloadCheck = self::checkPayloadSchema($schema, $payloads);
        if (!$payloadCheck['ok']) return $fail($payloadCheck['code'], 'Записи не соответствуют схеме');
        $manifestBytes = json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (!is_string($manifestBytes)) return $fail('archive-descriptor-invalid', 'Manifest не кодируется');
        return [
            'ok' => true,
            'code' => 'ok',
            'archiveHash' => self::digest($bytes),
            'manifestHash' => self::digest($manifestBytes),
            'manifest' => $manifest,
            'schema' => $schema,
            'payloads' => $payloads,
            'records' => $payloadCheck['records'],
            'size' => strlen($bytes),
        ];
    }

    public static function makeRestoreId(string $archiveHash, string $manifestHash, string $target): string
    {
        if (!self::isDigest($archiveHash) || !self::isDigest($manifestHash) || $target === '') {
            self::fail('Для идентификатора восстановления нужны хеши архива и manifest и путь цели');
        }
        return 'r-' . substr(hash('sha256', $archiveHash . "\0" . $manifestHash . "\0" . $target), 0, 32);
    }

    /** @return array{ok:bool,checked:bool,ownerChecked:bool,code:string,reason:string,problems:array} */
    public static function judgePermissions(array $target, ?array $parent, ?int $expectedUid, string $platform): array
    {
        if (!in_array($platform, ['darwin', 'linux', 'freebsd', 'openbsd'], true)) {
            return ['ok' => true, 'checked' => false, 'ownerChecked' => false, 'code' => 'permissions-unknown',
                'reason' => 'Права файлов не проверяются на этой платформе', 'problems' => []];
        }
        $problems = [];
        if (($target['exists'] ?? false) === true) {
            if (($target['isSymlink'] ?? false) === true) {
                $problems[] = ['code' => 'target-symlink', 'reason' => 'Цель — символическая ссылка'];
            } elseif (($target['isDirectory'] ?? false) !== true) {
                $problems[] = ['code' => 'target-not-directory', 'reason' => 'Цель не каталог'];
            } else {
                $mode = (int)($target['mode'] ?? 0);
                if (($mode & 0002) !== 0) $problems[] = ['code' => 'world-writable-target', 'reason' => 'Цель доступна на запись всем'];
                if (($mode & 0200) === 0) $problems[] = ['code' => 'target-not-writable', 'reason' => 'Нет права владельца на запись в цель'];
                if ($expectedUid !== null && (int)($target['uid'] ?? -1) !== $expectedUid) {
                    $problems[] = ['code' => 'target-owner-mismatch', 'reason' => 'Цель принадлежит другому пользователю'];
                }
            }
        }
        if ($parent !== null && ($parent['exists'] ?? false) === true && ((int)($parent['mode'] ?? 0) & 0200) === 0) {
            $problems[] = ['code' => 'parent-not-writable', 'reason' => 'Нет права владельца на запись в родительский каталог'];
        }
        $ownerChecked = $expectedUid !== null && ($target['exists'] ?? false) === true;
        return [
            'ok' => count($problems) === 0,
            'checked' => true,
            'ownerChecked' => $ownerChecked,
            'code' => $problems[0]['code'] ?? 'ok',
            'reason' => $problems[0]['reason'] ?? 'Права цели позволяют восстановление',
            'problems' => $problems,
        ];
    }

    /** @return array{ok:bool,code:string,reason:string,restoreId:string,checks:array,actions:array,repeated:bool} */
    public static function plan(array $archive, string $target, array $targetState, array $permissions, array $relations, bool $replace): array
    {
        if (($archive['ok'] ?? false) !== true) self::fail('План строится только для проверенного архива');
        $restoreId = self::makeRestoreId($archive['archiveHash'], $archive['manifestHash'], $target);
        $checks = [
            ['name' => 'archive', 'ok' => true, 'code' => 'ok', 'size' => $archive['size'], 'archiveHash' => $archive['archiveHash']],
            ['name' => 'hash', 'ok' => true, 'code' => 'ok', 'manifestHash' => $archive['manifestHash'], 'objects' => count($archive['manifest']['objects'])],
            ['name' => 'schema', 'ok' => true, 'code' => 'ok', 'objects' => count($archive['schema']['objects']), 'records' => $archive['records']],
        ];
        $entries = $targetState['entries'] ?? [];
        $targetCheck = ['name' => 'target', 'ok' => true, 'code' => 'ok', 'exists' => ($targetState['exists'] ?? false) === true, 'entries' => count($entries)];
        $repeated = false;
        foreach ([
            ['targetIsArchive', 'target-is-archive'],
            ['archiveInsideTarget', 'archive-inside-target'],
            ['targetInsideWorkspace', 'target-inside-workspace'],
        ] as [$key, $code]) {
            if (($relations[$key] ?? false) === true) { $targetCheck = array_merge($targetCheck, ['ok' => false, 'code' => $code]); break; }
        }
        if ($targetCheck['ok'] && ($targetState['isSymlink'] ?? false) === true) {
            $targetCheck = array_merge($targetCheck, ['ok' => false, 'code' => 'target-symlink']);
        }
        if ($targetCheck['ok'] && ($targetState['exists'] ?? false) === true && ($targetState['isDirectory'] ?? false) !== true) {
            $targetCheck = array_merge($targetCheck, ['ok' => false, 'code' => 'target-not-directory']);
        }
        $marker = $targetState['marker'] ?? null;
        if ($targetCheck['ok'] && is_array($marker) && ($marker['restoreId'] ?? null) === $restoreId) {
            if (($targetState['verified'] ?? false) === true) {
                $targetCheck = array_merge($targetCheck, ['code' => 'already-restored']);
                $repeated = true;
            } elseif ($replace) {
                $targetCheck = array_merge($targetCheck, ['code' => 'target-modified']);
            } else {
                $targetCheck = array_merge($targetCheck, ['ok' => false, 'code' => 'target-modified']);
            }
        }
        if ($targetCheck['ok'] && !$repeated && ($targetState['exists'] ?? false) === true && count($entries) > 0 && !$replace) {
            $targetCheck = array_merge($targetCheck, ['ok' => false, 'code' => 'target-not-empty', 'replaceRequired' => true]);
        }
        $checks[] = $targetCheck;
        $checks[] = [
            'name' => 'permissions',
            'ok' => ($permissions['ok'] ?? false) !== false,
            'checked' => ($permissions['checked'] ?? false) === true,
            'ownerChecked' => ($permissions['ownerChecked'] ?? false) === true,
            'code' => $permissions['code'] ?? 'ok',
            'reason' => $permissions['reason'] ?? null,
            'problems' => $permissions['problems'] ?? [],
        ];
        $failed = null;
        foreach ($checks as $check) {
            if ($check['ok'] !== true) { $failed = $check; break; }
        }
        $staging = $target . '.restore-' . substr($restoreId, 2, 8);
        $actions = $repeated ? [['step' => 'verify', 'target' => $target]] : [['step' => 'stage', 'dir' => $staging]];
        if (!$repeated && ($targetState['exists'] ?? false) === true && count($entries) > 0) {
            $actions[] = ['step' => 'keep-previous', 'from' => $target, 'to' => $target . '.replaced-<время>'];
        }
        if (!$repeated) {
            $actions[] = ['step' => 'switch', 'from' => $staging, 'to' => $target];
            $actions[] = ['step' => 'verify', 'target' => $target];
        }
        return [
            'ok' => $failed === null,
            'code' => $failed !== null ? $failed['code'] : ($repeated ? 'already-restored' : 'ok'),
            'reason' => $failed['reason'] ?? ($repeated ? 'Цель уже соответствует архиву' : 'Проверки пройдены до переключения'),
            'restoreId' => $restoreId,
            'archiveHash' => $archive['archiveHash'],
            'manifestHash' => $archive['manifestHash'],
            'target' => $target,
            'repeated' => $repeated,
            'replaceRequired' => ($targetCheck['replaceRequired'] ?? false) === true,
            'checks' => $checks,
            'actions' => $actions,
            'integrityNote' => self::INTEGRITY_NOTE,
        ];
    }

    /** @return array{ok:bool,code:string,reason?:string} */
    public static function validateMarker(array $marker): array
    {
        $fields = ['schemaVersion', 'restoreId', 'archiveHash', 'manifestHash', 'manifestRootHash',
            'source', 'revision', 'target', 'actorId', 'reason', 'restoredAt', 'previous'];
        $keys = array_keys($marker);
        sort($keys);
        sort($fields);
        if ($keys !== $fields) return ['ok' => false, 'code' => 'marker-invalid', 'reason' => 'Отметка восстановления не по договору'];
        if (($marker['schemaVersion'] ?? null) !== self::MARKER_SCHEMA) return ['ok' => false, 'code' => 'marker-invalid', 'reason' => 'Неизвестная версия отметки'];
        if (preg_match('/\Ar-[0-9a-f]{32}\z/D', (string)($marker['restoreId'] ?? '')) !== 1) return ['ok' => false, 'code' => 'marker-invalid', 'reason' => 'Недопустимый идентификатор восстановления'];
        foreach (['archiveHash', 'manifestHash', 'manifestRootHash'] as $field) {
            if (!self::isDigest($marker[$field] ?? null)) return ['ok' => false, 'code' => 'marker-invalid', 'reason' => 'Недопустимые хеши в отметке'];
        }
        if (!self::timestamp($marker['restoredAt'] ?? null)) return ['ok' => false, 'code' => 'marker-invalid', 'reason' => 'Недопустимое время восстановления'];
        if (!is_string($marker['target'] ?? null) || $marker['target'] === '') return ['ok' => false, 'code' => 'marker-invalid', 'reason' => 'В отметке нет цели'];
        if (self::makeRestoreId($marker['archiveHash'], $marker['manifestHash'], $marker['target']) !== $marker['restoreId']) {
            return ['ok' => false, 'code' => 'marker-mismatch', 'reason' => 'Отметка не совпадает со своими хешами и целью'];
        }
        return ['ok' => true, 'code' => 'ok'];
    }
}
