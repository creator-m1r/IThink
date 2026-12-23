<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMirrorAccess.php';
require_once __DIR__ . '/RitaMirrorCipher.php';
require_once __DIR__ . '/RitaMirrorJournal.php';
require_once __DIR__ . '/RitaMirrorMask.php';

/**
 * Безопасный экспорт и аудит копии памяти Риты.
 *
 * `catalogue()` отдаёт описание цели человеку или агенту: источник, ревизию, перечень
 * объектов (id, размер, hash), журнал и состояние доступа. Значений payload, шифротекста,
 * ключей, токенов и абсолютных путей в экспорте нет — только служебные метаданные.
 *
 * `audit()` читает объекты текущей ревизии и называет чувствительные поля, не показывая
 * их значений. Итог: `clean` — чувствительных полей нет, `masked` — все скрыты,
 * `leaks` — есть открытые значения (например, старая копия, записанная в обход
 * `RitaMirrorMask`). Аудит ничего не переписывает: он показывает состояние, а не лечит.
 */
final class RitaMirrorExport
{
    public const SCHEMA = 'rita-mirror-export/1';

    private ?RitaMirrorCipher $cipher;
    private ?string $token;

    public function __construct(
        private string $root,
        ?RitaMirrorCipher $cipher = null,
        ?string $token = null,
    ) {
        if (trim($root) === '') throw new InvalidArgumentException('Не указан каталог цели.');
        $this->cipher = $cipher ?? RitaMirrorCipher::fromEnv();
        $this->token = $token ?? (RitaMirrorAccess::required($root) ? RitaMirrorAccess::tokenFromEnv() : null);
    }

    /** @return array<string,mixed> */
    public function catalogue(?int $now = null): array
    {
        $now ??= time();
        $out = [
            'schemaVersion' => self::SCHEMA,
            'at' => $now,
            'status' => 'unavailable',
            'reasonCode' => null,
            'source' => null,
            'revision' => null,
            'objects' => [],
            'journal' => ['present' => false, 'count' => 0, 'entries' => []],
            'access' => ['protected' => false, 'authorized' => false],
            'masking' => null,
            'payloadIncluded' => false,
        ];
        if (!is_dir($this->root)) {
            $out['reasonCode'] = 'root-unavailable';
            return $out;
        }
        $out['access'] = $this->access();
        $out['journal'] = $this->journal();
        $current = $this->readJson($this->root . '/current.json');
        if ($current === null) {
            $out['reasonCode'] = 'no-snapshot';
            return $out;
        }
        $epoch = (string)($current['epoch'] ?? '');
        $sequence = (string)($current['sequence'] ?? '');
        if (!$this->validSegment($epoch) || preg_match('/^[1-9][0-9]{0,19}$/', $sequence) !== 1) {
            $out['reasonCode'] = 'revision-invalid';
            return $out;
        }
        $manifest = $this->readJson($this->root . '/revisions/' . $epoch . '/' . $sequence . '/manifest.json');
        if ($manifest === null
            || !in_array($manifest['schemaVersion'] ?? null, ['rita-mirror/1', 'rita-mirror-set/1'], true)
            || ($manifest['revision']['epoch'] ?? null) !== $epoch
            || (string)($manifest['revision']['sequence'] ?? '') !== $sequence
            || !is_array($manifest['objects'] ?? null)) {
            $out['reasonCode'] = 'manifest-unreadable';
            return $out;
        }
        $encryption = null;
        if (is_array($manifest['encryption'] ?? null)) {
            $encryption = [
                'algorithm' => is_string($manifest['encryption']['algorithm'] ?? null) ? (string)$manifest['encryption']['algorithm'] : null,
                'keyId' => is_string($manifest['encryption']['keyId'] ?? null) ? (string)$manifest['encryption']['keyId'] : null,
            ];
        }
        $objects = [];
        foreach ($manifest['objects'] as $object) {
            $id = is_array($object) ? (string)($object['id'] ?? '') : '';
            if (!$this->validObjectId($id)) continue;
            $row = [
                'id' => $id,
                'size' => is_scalar($object['size'] ?? null) ? (string)$object['size'] : null,
                'hash' => is_string($object['hash'] ?? null) ? (string)$object['hash'] : null,
                'encrypted' => is_array($object['encryption'] ?? null),
            ];
            if ($row['encrypted'] && is_string($object['encryption']['algorithm'] ?? null)) {
                $row['encryption'] = (string)$object['encryption']['algorithm'];
            }
            $objects[] = $row;
        }
        $masking = null;
        if (is_array($manifest['masking'] ?? null)) {
            $sensitive = [];
            foreach (is_array($manifest['masking']['sensitiveFields'] ?? null) ? $manifest['masking']['sensitiveFields'] : [] as $field) {
                if (is_string($field)) $sensitive[] = $field;
            }
            sort($sensitive, SORT_STRING);
            $masking = [
                'policy' => is_string($manifest['masking']['policy'] ?? null) ? (string)$manifest['masking']['policy'] : null,
                'sensitiveFields' => $sensitive,
                'maskedValues' => is_int($manifest['masking']['maskedValues'] ?? null) ? (int)$manifest['masking']['maskedValues'] : 0,
            ];
        }
        $out['status'] = 'ok';
        $out['source'] = [
            'id' => is_string($manifest['source']['id'] ?? null) ? (string)$manifest['source']['id'] : null,
            'scope' => is_string($manifest['source']['scope'] ?? null) ? (string)$manifest['source']['scope'] : null,
            'version' => is_string($manifest['source']['version'] ?? null) ? (string)$manifest['source']['version'] : null,
        ];
        $out['revision'] = [
            'epoch' => $epoch,
            'sequence' => $sequence,
            'timestamp' => is_string($manifest['timestamp'] ?? null) ? (string)$manifest['timestamp'] : null,
            'hash' => is_string($manifest['hash'] ?? null) ? (string)$manifest['hash'] : null,
            'objectCount' => count($objects),
            'encryption' => $encryption,
        ];
        $out['objects'] = $objects;
        $out['masking'] = $masking;
        return $out;
    }

    /**
     * Аудит текущей ревизии: только имена полей и счётчики, без значений.
     *
     * @return array{schemaVersion:string,status:string,reasonCode:?string,epoch:?string,sequence:?string,objectsChecked:int,fields:list<string>,objectsWithFields:list<string>,sensitiveValues:int,maskedValues:int,payloadIncluded:false}
     */
    public function audit(): array
    {
        $out = [
            'schemaVersion' => RitaMirrorMask::SCHEMA,
            'status' => 'unavailable',
            'reasonCode' => null,
            'epoch' => null,
            'sequence' => null,
            'objectsChecked' => 0,
            'fields' => [],
            'objectsWithFields' => [],
            'sensitiveValues' => 0,
            'maskedValues' => 0,
            'payloadIncluded' => false,
        ];
        $access = $this->access();
        if ($access['protected'] && !$access['authorized']) {
            $out['reasonCode'] = 'access-denied';
            return $out;
        }
        $current = $this->readJson($this->root . '/current.json');
        if ($current === null) {
            $out['reasonCode'] = 'no-snapshot';
            return $out;
        }
        $epoch = (string)($current['epoch'] ?? '');
        $sequence = (string)($current['sequence'] ?? '');
        if (!$this->validSegment($epoch) || preg_match('/^[1-9][0-9]{0,19}$/', $sequence) !== 1) {
            $out['reasonCode'] = 'revision-invalid';
            return $out;
        }
        $base = $this->root . '/revisions/' . $epoch . '/' . $sequence;
        $manifest = $this->readJson($base . '/manifest.json');
        if ($manifest === null || !is_array($manifest['objects'] ?? null)) {
            $out['reasonCode'] = 'manifest-unreadable';
            return $out;
        }
        $fields = [];
        $objectsWithFields = [];
        $sensitive = 0;
        $masked = 0;
        $checked = 0;
        foreach ($manifest['objects'] as $object) {
            $id = is_array($object) ? (string)($object['id'] ?? '') : '';
            if (!$this->validObjectId($id)) continue;
            $bytes = @file_get_contents($base . '/objects/' . $id);
            if ($bytes === false) continue;
            if (RitaMirrorCipher::isEnvelope($bytes)) {
                if ($this->cipher === null) {
                    $out['reasonCode'] = 'key-required';
                    return $out;
                }
                try {
                    $bytes = $this->cipher->decrypt($bytes);
                } catch (Throwable) {
                    $out['reasonCode'] = 'key-mismatch';
                    return $out;
                }
            }
            try {
                $value = json_decode($bytes, true, 512, JSON_THROW_ON_ERROR);
            } catch (Throwable) {
                continue;
            }
            $checked++;
            $inspected = RitaMirrorMask::inspect([$id => $value]);
            $fields = array_merge($fields, $inspected['fields']);
            $objectsWithFields = array_merge($objectsWithFields, $inspected['objects']);
            $sensitive += $inspected['sensitiveValues'];
            $masked += $inspected['maskedValues'];
        }
        $fields = array_values(array_unique($fields));
        sort($fields, SORT_STRING);
        $objectsWithFields = array_values(array_unique($objectsWithFields));
        sort($objectsWithFields, SORT_STRING);
        $out['epoch'] = $epoch;
        $out['sequence'] = $sequence;
        $out['objectsChecked'] = $checked;
        $out['fields'] = $fields;
        $out['objectsWithFields'] = $objectsWithFields;
        $out['sensitiveValues'] = $sensitive;
        $out['maskedValues'] = $masked;
        $out['status'] = $sensitive === 0 ? 'clean' : ($masked >= $sensitive ? 'masked' : 'leaks');
        return $out;
    }

    /** @return array{protected:bool,authorized:bool} */
    private function access(): array
    {
        $status = RitaMirrorAccess::status($this->root, $this->token);
        return ['protected' => (bool)$status['protected'], 'authorized' => (bool)$status['authorized']];
    }

    /** @return array{present:bool,count:int,entries:list<array<string,mixed>>} */
    private function journal(): array
    {
        $timeline = (new RitaMirrorJournal($this->root))->timeline();
        $entries = [];
        foreach ($timeline['entries'] as $entry) {
            $entries[] = [
                'epoch' => (string)($entry['epoch'] ?? ''),
                'sequence' => (string)($entry['sequence'] ?? ''),
                'timestamp' => is_int($entry['timestamp'] ?? null) ? $entry['timestamp'] : null,
                'hash' => is_string($entry['hash'] ?? null) ? $entry['hash'] : null,
                'objectCount' => is_int($entry['objectCount'] ?? null) ? $entry['objectCount'] : 0,
                'size' => is_int($entry['size'] ?? null) ? $entry['size'] : null,
                'source' => is_string($entry['source'] ?? null) ? $entry['source'] : null,
                'available' => (bool)($entry['available'] ?? false),
                'conflict' => (bool)($entry['conflict'] ?? false),
            ];
        }
        return ['present' => (bool)$timeline['present'], 'count' => count($entries), 'entries' => $entries];
    }

    /** @return array<string,mixed>|null */
    private function readJson(string $file): ?array
    {
        if (!is_file($file)) return null;
        $bytes = @file_get_contents($file);
        if ($bytes === false) return null;
        try {
            $row = json_decode($bytes, true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            return null;
        }
        return is_array($row) ? $row : null;
    }

    private function validSegment(string $value): bool
    {
        return preg_match('/^[A-Za-z0-9._-]{1,128}$/', $value) === 1 && $value !== '.' && $value !== '..';
    }

    private function validObjectId(string $id): bool
    {
        return $this->validSegment($id);
    }
}
