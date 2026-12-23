<?php
declare(strict_types=1);

/**
 * Журнал ревизий одной цели зеркала памяти Риты: дописываемый файл `journal.jsonl`.
 *
 * Каждая строка — опубликованная ревизия: эпоха, номер, время, hash и число объектов.
 * Значений payload, абсолютных путей и секретов здесь нет. Журнал подтверждает
 * последовательность ревизий относительно manifest, но не истинность фактов и не
 * независимость носителя.
 *
 * Запись — best-effort: сбой журнала не отменяет уже опубликованную ревизию, а
 * восстановление на момент времени умеет опираться на manifest существующих ревизий
 * (источник `manifest`, если журнал ещё не появился). Дубликат ревизии не дописывается.
 *
 *   RitaMirrorJournal::append($root, $entry) — дописать ревизию; false, если уже есть.
 *   (new RitaMirrorJournal($root))->timeline() — журнал и ревизии на диске вместе.
 */
final class RitaMirrorJournal
{
    public const SCHEMA = 'rita-mirror-journal/1';
    public const FILE = 'journal.jsonl';

    public function __construct(private string $root)
    {
        if (trim($root) === '') throw new InvalidArgumentException('Не указан каталог цели.');
    }

    public function root(): string { return $this->root; }

    public function file(): string { return rtrim($this->root, '/') . '/' . self::FILE; }

    public function present(): bool { return is_file($this->file()); }

    /**
     * Дописать опубликованную ревизию. Журнал не содержит payload.
     *
     * @param array{epoch:string,sequence:string,timestamp:int,hash:string,objectCount:int,size?:int} $entry
     */
    public static function append(string $root, array $entry): bool
    {
        try {
            $normalized = self::normalize($entry);
            if ($normalized === null || !is_dir($root)) return false;
            $file = rtrim($root, '/') . '/' . self::FILE;
            $line = json_encode($normalized, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
            $handle = @fopen($file, 'c+b');
            if ($handle === false) return false;
            try {
                if (!flock($handle, LOCK_EX)) return false;
                $existing = (string)stream_get_contents($handle);
                foreach (preg_split('/\R/', $existing) ?: [] as $raw) {
                    $row = self::decodeLine($raw);
                    if ($row === null) continue;
                    if ($row['epoch'] === $normalized['epoch'] && $row['sequence'] === $normalized['sequence']) return false;
                }
                if (fseek($handle, 0, SEEK_END) !== 0) return false;
                $written = fwrite($handle, $line);
                fflush($handle);
                @chmod($file, 0600);
                return $written === strlen($line);
            } finally {
                flock($handle, LOCK_UN);
                fclose($handle);
            }
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Записи журнала без сверки с диском. Испорченные строки пропускаются и считаются.
     *
     * @return array{entries:list<array<string,mixed>>,invalidLines:int}
     */
    public function read(): array
    {
        $file = $this->file();
        if (!is_file($file)) return ['entries' => [], 'invalidLines' => 0];
        $bytes = @file_get_contents($file);
        if ($bytes === false) return ['entries' => [], 'invalidLines' => 0];
        $entries = [];
        $invalid = 0;
        foreach (preg_split('/\R/', $bytes) ?: [] as $raw) {
            $raw = trim($raw);
            if ($raw === '') continue;
            $row = self::decodeLine($raw);
            if ($row === null) { $invalid++; continue; }
            $entries[] = $row;
        }
        return ['entries' => $entries, 'invalidLines' => $invalid];
    }

    /**
     * Журнал плюс ревизии, найденные на диске. Ревизия, которой нет в журнале,
     * помечается источником `manifest`: так старые цели не становятся недоступными.
     * Расхождение журнала и manifest не разрешается автоматически — ревизия
     * помечается конфликтом и не участвует в выборе точки.
     *
     * @return array{schemaVersion:string,present:bool,count:int,entries:list<array<string,mixed>>,conflicts:list<array<string,mixed>>,invalidLines:int}
     */
    public function timeline(): array
    {
        $read = $this->read();
        $byKey = [];
        $conflicts = [];

        foreach ($read['entries'] as $entry) {
            $key = $entry['epoch'] . '/' . $entry['sequence'];
            if (!isset($byKey[$key])) {
                $entry['source'] = 'journal';
                $entry['conflict'] = false;
                $entry['available'] = false;
                $entry['manifestHash'] = null;
                $entry['manifestTimestamp'] = null;
                $entry['version'] = null;
                $byKey[$key] = $entry;
                continue;
            }
            $known = $byKey[$key];
            if ($known['hash'] === $entry['hash'] && $known['timestamp'] === $entry['timestamp'] && $known['objectCount'] === $entry['objectCount']) continue;
            $known['conflict'] = true;
            $byKey[$key] = $known;
            $conflicts[] = [
                'epoch' => $entry['epoch'],
                'sequence' => $entry['sequence'],
                'code' => 'journal-duplicate',
                'journalHashes' => array_values(array_unique([$known['hash'], $entry['hash']])),
            ];
        }

        foreach ($this->revisionsOnDisk() as $disk) {
            $key = $disk['epoch'] . '/' . $disk['sequence'];
            if (isset($byKey[$key])) {
                $entry = $byKey[$key];
                $entry['available'] = $disk['available'];
                $entry['manifestHash'] = $disk['hash'];
                $entry['manifestTimestamp'] = $disk['timestamp'];
                $entry['version'] = $disk['version'];
                if ($disk['hash'] === null) {
                    $entry['conflict'] = true;
                    $conflicts[] = [
                        'epoch' => (string)$disk['epoch'],
                        'sequence' => (string)$disk['sequence'],
                        'code' => 'manifest-unreadable',
                        'journalHashes' => [$entry['hash']],
                    ];
                } elseif ($entry['hash'] !== $disk['hash']
                    || $entry['objectCount'] !== $disk['objectCount']
                    || ($disk['timestamp'] !== null && $entry['timestamp'] !== $disk['timestamp'])) {
                    $entry['conflict'] = true;
                    $conflicts[] = [
                        'epoch' => $entry['epoch'],
                        'sequence' => $entry['sequence'],
                        'code' => 'journal-manifest-conflict',
                        'journalHashes' => [$entry['hash'], $disk['hash']],
                    ];
                }
                $byKey[$key] = $entry;
                continue;
            }
            $byKey[$key] = [
                'epoch' => (string)$disk['epoch'],
                'sequence' => (string)$disk['sequence'],
                'timestamp' => $disk['timestamp'],
                'hash' => $disk['hash'],
                'objectCount' => $disk['objectCount'],
                'size' => $disk['size'],
                'source' => 'manifest',
                'conflict' => false,
                'available' => $disk['available'],
                'manifestHash' => $disk['hash'],
                'manifestTimestamp' => $disk['timestamp'],
                'version' => $disk['version'],
            ];
        }

        $entries = array_values($byKey);
        usort($entries, static function (array $a, array $b): int {
            $at = (int)($a['timestamp'] ?? 0);
            $bt = (int)($b['timestamp'] ?? 0);
            if ($at !== $bt) return $at <=> $bt;
            $cmp = strcmp((string)$a['epoch'], (string)$b['epoch']);
            if ($cmp !== 0) return $cmp;
            return (int)$a['sequence'] <=> (int)$b['sequence'];
        });
        return [
            'schemaVersion' => self::SCHEMA,
            'present' => $this->present(),
            'count' => count($entries),
            'entries' => $entries,
            'conflicts' => $conflicts,
            'invalidLines' => $read['invalidLines'],
        ];
    }

    /**
     * Ревизии на диске из manifest. Нужны как запасной источник, если журнал появился
     * позже ревизий; конфликт с журналом решается показом, а не перезаписью.
     *
     * @return list<array{epoch:string,sequence:string,timestamp:?int,hash:?string,objectCount:int,size:int,version:?string,available:bool}>
     */
    private function revisionsOnDisk(): array
    {
        $out = [];
        $revisions = rtrim($this->root, '/') . '/revisions';
        if (!is_dir($revisions)) return $out;
        foreach (scandir($revisions) ?: [] as $epoch) {
            if (!self::validEpoch($epoch)) continue;
            $epochDir = $revisions . '/' . $epoch;
            if (!is_dir($epochDir) || is_link($epochDir)) continue;
            foreach (scandir($epochDir) ?: [] as $sequence) {
                if (preg_match('/^[1-9][0-9]{0,19}$/', $sequence) !== 1) continue;
                $base = $epochDir . '/' . $sequence;
                if (!is_dir($base) || is_link($base)) continue;
                $row = [
                    'epoch' => $epoch,
                    'sequence' => $sequence,
                    'timestamp' => null,
                    'hash' => null,
                    'objectCount' => 0,
                    'size' => 0,
                    'version' => null,
                    'available' => false,
                ];
                $bytes = @file_get_contents($base . '/manifest.json');
                $manifest = $bytes === false ? null : json_decode($bytes, true, 512);
                if (!is_array($manifest)) { $out[] = $row; continue; }
                if (!in_array($manifest['schemaVersion'] ?? null, ['rita-mirror/1', 'rita-mirror-set/1'], true)
                    || ($manifest['revision']['epoch'] ?? null) !== $epoch
                    || (string)($manifest['revision']['sequence'] ?? '') !== $sequence
                    || !is_array($manifest['objects'] ?? null)) {
                    $out[] = $row;
                    continue;
                }
                $row['timestamp'] = self::parseTimestamp((string)($manifest['timestamp'] ?? ''));
                $row['hash'] = is_string($manifest['hash'] ?? null) ? (string)$manifest['hash'] : null;
                $row['version'] = is_string($manifest['source']['version'] ?? null) ? (string)$manifest['source']['version'] : null;
                $row['objectCount'] = count($manifest['objects']);
                foreach ($manifest['objects'] as $object) {
                    $row['size'] += (int)($object['size'] ?? 0);
                }
                $row['available'] = $row['timestamp'] !== null
                    && $row['hash'] !== null
                    && preg_match('/^sha256:[a-f0-9]{64}$/', $row['hash']) === 1;
                $out[] = $row;
            }
        }
        return $out;
    }

    /** @param array<string,mixed> $entry */
    private static function normalize(array $entry): ?array
    {
        $epoch = (string)($entry['epoch'] ?? '');
        $sequence = (string)($entry['sequence'] ?? '');
        $timestamp = $entry['timestamp'] ?? null;
        $hash = (string)($entry['hash'] ?? '');
        $objectCount = $entry['objectCount'] ?? null;
        if (!self::validEpoch($epoch)) return null;
        if (preg_match('/^(0|[1-9][0-9]{0,19})$/', $sequence) !== 1) return null;
        if (!is_int($timestamp) && !(is_string($timestamp) && preg_match('/^[0-9]{1,20}$/', $timestamp) === 1)) return null;
        $timestamp = (int)$timestamp;
        if ($timestamp < 0) return null;
        if (preg_match('/^sha256:[a-f0-9]{64}$/', $hash) !== 1) return null;
        if (!is_int($objectCount) && !(is_string($objectCount) && preg_match('/^[0-9]{1,20}$/', $objectCount) === 1)) return null;
        $objectCount = (int)$objectCount;
        if ($objectCount < 1) return null;
        $out = [
            'schemaVersion' => self::SCHEMA,
            'epoch' => $epoch,
            'sequence' => $sequence,
            'timestamp' => $timestamp,
            'hash' => $hash,
            'objectCount' => $objectCount,
        ];
        if (isset($entry['size']) && (is_int($entry['size']) || (is_string($entry['size']) && preg_match('/^[0-9]{1,20}$/', $entry['size']) === 1))) {
            $out['size'] = max(0, (int)$entry['size']);
        }
        return $out;
    }

    /** @return array<string,mixed>|null */
    private static function decodeLine(string $raw): ?array
    {
        try {
            $row = json_decode($raw, true, 32, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            return null;
        }
        if (!is_array($row)) return null;
        if (isset($row['schemaVersion']) && (string)$row['schemaVersion'] !== self::SCHEMA) return null;
        return self::normalize($row);
    }

    private static function validEpoch(string $epoch): bool
    {
        return preg_match('/^[A-Za-z0-9._-]{1,128}$/', $epoch) === 1 && $epoch !== '.' && $epoch !== '..';
    }

    public static function parseTimestamp(string $timestamp): ?int
    {
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2})(?:\.\d+)?Z$/', $timestamp, $m) !== 1) return null;
        $value = gmmktime((int)$m[4], (int)$m[5], (int)$m[6], (int)$m[2], (int)$m[3], (int)$m[1]);
        return is_int($value) ? $value : null;
    }
}
