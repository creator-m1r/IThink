<?php
declare(strict_types=1);

/**
 * Маскирование персональных и секретных данных в копиях памяти Риты.
 *
 * Зеркало повторяет знания и опыт, но не обязано хранить лишние персональные данные.
 * Перед раскладкой снимка на объекты `RitaMirrorSetTarget::fromSnapshot()` заменяет
 * значения чувствительных полей на маркер, поэтому в ревизию, manifest, журнал и
 * экспорт не попадают открытые значения. Служебные поля (id, kind, score, status,
 * время, имена изделий и примеров) остаются как есть: по ним знания и связи
 * сохраняются, а чувствительное значение не восстанавливается.
 *
 * Политика различает два вида полей:
 *  - секреты и идентификаторы (`password`, `token`, `user_id`, `email`…) скрываются
 *    в любом объекте;
 *  - свободный текст и изображения (`text`, `image`, `request`…) — только в
 *    персональных объектах (`table.feedback`, `table.photo`, `table.task`…), иначе
 *    погибла бы сама база знаний: `rita_example.text` и `rita_talk_reply.text`
 *    служебные.
 *
 * Маркер постоянный, без hash значения: иначе по словарю можно было бы подобрать
 * почту или телефон. Изменение скрытого значения не создаёт новую ревизию — это
 * осознанно: зеркало хранит знания, а не историю персональных данных.
 *
 *   maskSnapshot($snapshot) — снимок с маркерами; отчёт перечисляет только имена полей.
 *   inspect($objects)       — аудит: какие чувствительные поля есть и сколько уже скрыто.
 */
final class RitaMirrorMask
{
    public const SCHEMA = 'rita-mirror-mask/1';
    public const MARKER = '[скрыто]';

    /** Секреты: скрываются в любом объекте, потому что в базе знаний таких столбцов нет. */
    private const SECRET_KEYS = [
        'key', 'password', 'passwd', 'pwd', 'passphrase', 'secret', 'token',
        'access_token', 'refresh_token', 'api_key', 'apikey', 'secret_key',
        'private_key', 'session', 'session_id', 'cookie', 'authorization',
        'credentials', 'credential', 'signature',
    ];

    /** Идентификаторы личности: скрываются в любом объекте. */
    private const IDENTIFIER_KEYS = [
        'user_id', 'owner_id', 'uid', 'email', 'e_mail', 'phone', 'telephone',
        'mobile', 'address', 'passport', 'birthday', 'birth_date', 'ip', 'user_agent',
    ];

    /** Свободный текст и изображения: скрываются только в персональных объектах. */
    private const PERSONAL_TEXT_KEYS = [
        'request', 'comment', 'correction', 'text', 'message', 'note', 'notes',
        'image', 'avatar', 'url', 'link', 'name', 'summary', 'params', 'result',
        'entities', 'label',
    ];

    /** Персональные объекты и таблицы снимка. */
    private const PERSONAL_OBJECTS = [
        'feedback', 'photo', 'photos', 'task', 'tasks', 'question', 'questions',
        'note', 'notes',
    ];

    /** @return array{schemaVersion:string,marker:string,secretKeys:list<string>,identifierKeys:list<string>,personalObjects:list<string>,personalTextKeys:list<string>} */
    public static function policy(): array
    {
        return [
            'schemaVersion' => self::SCHEMA,
            'marker' => self::MARKER,
            'secretKeys' => self::SECRET_KEYS,
            'identifierKeys' => self::IDENTIFIER_KEYS,
            'personalObjects' => self::PERSONAL_OBJECTS,
            'personalTextKeys' => self::PERSONAL_TEXT_KEYS,
        ];
    }

    public static function isPersonalObject(string $id): bool
    {
        $id = strtolower(trim($id));
        if (str_starts_with($id, 'personal.')) return true;
        if (str_starts_with($id, 'table.')) $id = substr($id, 6);
        return in_array($id, self::PERSONAL_OBJECTS, true);
    }

    public static function isSecretKey(string $key): bool
    {
        $key = self::normalizeKey($key);
        if (in_array($key, self::SECRET_KEYS, true)) return true;
        foreach (['_token', '_secret', '_password', '_passwd', '_api_key', '_private_key', '_credential', '_credentials'] as $suffix) {
            if (str_ends_with($key, $suffix)) return true;
        }
        return false;
    }

    public static function isIdentifierKey(string $key): bool
    {
        return in_array(self::normalizeKey($key), self::IDENTIFIER_KEYS, true);
    }

    public static function isPersonalTextKey(string $key): bool
    {
        return in_array(self::normalizeKey($key), self::PERSONAL_TEXT_KEYS, true);
    }

    private static function normalizeKey(string $key): string
    {
        return strtolower(str_replace(['-', ' ', '.'], '_', trim($key)));
    }

    /**
     * Снимок с маркерами вместо чувствительных значений. Отчёт не содержит значений,
     * только имена полей: его можно писать в журнал и показывать человеку.
     *
     * @return array{snapshot:array<string,mixed>,fields:list<string>,sensitiveValues:int,maskedValues:int,objects:list<string>}
     */
    public static function maskSnapshot(array $snapshot): array
    {
        $out = $snapshot;
        $fields = [];
        $objects = [];
        $sensitive = 0;
        $masked = 0;

        if (isset($snapshot['tables']) && is_array($snapshot['tables'])) {
            $tables = [];
            foreach ($snapshot['tables'] as $name => $rows) {
                $id = 'table.' . (string)$name;
                $result = self::walk($rows, self::isPersonalObject($id), $id, '', true);
                $tables[$name] = $result['value'];
                $fields = array_merge($fields, $result['fields']);
                $sensitive += $result['sensitive'];
                $masked += $result['masked'];
                if ($result['fields'] !== []) $objects[] = $id;
            }
            $out['tables'] = $tables;
        }

        foreach ($snapshot as $key => $value) {
            if ($key === 'tables') continue;
            $id = (string)$key;
            $result = self::walk($value, self::isPersonalObject($id), $id, '', true);
            $out[$key] = $result['value'];
            $fields = array_merge($fields, $result['fields']);
            $sensitive += $result['sensitive'];
            $masked += $result['masked'];
            if ($result['fields'] !== []) $objects[] = $id;
        }

        $fields = array_values(array_unique($fields));
        sort($fields, SORT_STRING);
        $objects = array_values(array_unique($objects));
        sort($objects, SORT_STRING);
        return [
            'snapshot' => $out,
            'fields' => $fields,
            'sensitiveValues' => $sensitive,
            'maskedValues' => $masked,
            'objects' => $objects,
        ];
    }

    /**
     * Аудит готового набора объектов: имена чувствительных полей и сколько из них уже
     * скрыто. Значения не возвращаются и не сравниваются между ревизиями.
     *
     * @param array<string,mixed> $objects
     * @return array{schemaVersion:string,fields:list<string>,objects:list<string>,sensitiveValues:int,maskedValues:int,clean:bool}
     */
    public static function inspect(array $objects): array
    {
        $fields = [];
        $objectsWithFields = [];
        $sensitive = 0;
        $masked = 0;
        foreach ($objects as $id => $value) {
            $objectId = (string)$id;
            $result = self::walk($value, self::isPersonalObject($objectId), $objectId, '', false);
            $fields = array_merge($fields, $result['fields']);
            $sensitive += $result['sensitive'];
            $masked += $result['masked'];
            if ($result['fields'] !== []) $objectsWithFields[] = $objectId;
        }
        $fields = array_values(array_unique($fields));
        sort($fields, SORT_STRING);
        $objectsWithFields = array_values(array_unique($objectsWithFields));
        sort($objectsWithFields, SORT_STRING);
        return [
            'schemaVersion' => self::SCHEMA,
            'fields' => $fields,
            'objects' => $objectsWithFields,
            'sensitiveValues' => $sensitive,
            'maskedValues' => $masked,
            'clean' => $sensitive === 0,
        ];
    }

    /**
     * @return array{value:mixed,fields:list<string>,sensitive:int,masked:int}
     */
    private static function walk(mixed $value, bool $personal, string $objectId, string $path, bool $mask): array
    {
        if (!is_array($value)) {
            return ['value' => $value, 'fields' => [], 'sensitive' => 0, 'masked' => 0];
        }
        $list = array_is_list($value);
        $out = [];
        $fields = [];
        $sensitive = 0;
        $masked = 0;
        foreach ($value as $key => $item) {
            if ($list) {
                $child = $path;
                $out[$key] = null;
                $row = self::walk($item, $personal, $objectId, $child, $mask);
                $out[$key] = $row['value'];
            } else {
                $name = (string)$key;
                $child = $path === '' ? $name : $path . '.' . $name;
                if (self::sensitiveField($name, $personal)) {
                    $fields[] = $objectId . '.' . $child;
                    if ($item !== null) {
                        $sensitive++;
                        if ($mask || $item === self::MARKER) $masked++;
                    }
                    $out[$key] = $mask && $item !== null ? self::MARKER : $item;
                    continue;
                }
                $out[$key] = null;
                $row = self::walk($item, $personal, $objectId, $child, $mask);
                $out[$key] = $row['value'];
            }
            $fields = array_merge($fields, $row['fields']);
            $sensitive += $row['sensitive'];
            $masked += $row['masked'];
        }
        return ['value' => $out, 'fields' => $fields, 'sensitive' => $sensitive, 'masked' => $masked];
    }

    private static function sensitiveField(string $key, bool $personal): bool
    {
        if (self::isSecretKey($key) || self::isIdentifierKey($key)) return true;
        return $personal && self::isPersonalTextKey($key);
    }
}
