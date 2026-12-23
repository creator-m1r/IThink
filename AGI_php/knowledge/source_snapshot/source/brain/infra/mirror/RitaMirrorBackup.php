<?php
declare(strict_types=1);

/**
 * Серверный порт правил многоуровневых резервных копий: независимость носителя,
 * оценка места и политика хранения. Это проверка решений, а не хранилище байтов,
 * не подтверждение истинности данных и не живая реплика. Проверено только `php -l`.
 */
final class RitaMirrorBackup
{
    public const LEVELS = ['recent', 'daily', 'weekly', 'monthly'];
    public const INDEPENDENCE = ['same-device', 'separate-device', 'unknown'];

    private static function fail(string $message): void
    {
        throw new InvalidArgumentException($message);
    }

    private static function token($value): bool
    {
        return is_string($value) && preg_match('/\A[A-Za-z0-9._-]{1,64}\z/D', $value) === 1 && $value !== '.' && $value !== '..';
    }

    private static function timestamp($value): bool
    {
        return is_string($value) && preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z\z/D', $value) === 1
            && (new DateTimeImmutable($value))->format('Y-m-d\TH:i:s.v\Z') === $value;
    }

    /**
     * Уровень независимости показывается честно: без даты и основания проверки — только unknown.
     * Секреты и пути пользователя в основание не попадают (проверяет вызывающий по политике).
     * @return array{independence:string,checkedAt:?string,basis:?string}
     */
    public static function independence(array $options): array
    {
        $independence = $options['independence'] ?? 'unknown';
        if (!in_array($independence, self::INDEPENDENCE, true)) self::fail('Неизвестный уровень независимости');
        if ($independence === 'unknown') {
            return ['independence' => 'unknown', 'checkedAt' => null, 'basis' => null];
        }
        $checkedAt = $options['checkedAt'] ?? null;
        $basis = $options['basis'] ?? null;
        if (!self::timestamp($checkedAt)) self::fail('Для проверенной независимости нужна дата проверки');
        if (!is_string($basis) || mb_strlen(trim($basis)) < 3 || mb_strlen($basis) > 500) {
            self::fail('Для проверенной независимости нужно основание');
        }
        return ['independence' => $independence, 'checkedAt' => $checkedAt, 'basis' => trim($basis)];
    }

    public static function describeIndependence(string $independence): string
    {
        if ($independence === 'separate-device') return 'Отдельный физический носитель (заявлено и проверено)';
        if ($independence === 'same-device') return 'Тот же носитель — не защита от отказа диска';
        return 'Неизвестно: независимость носителя не проверена';
    }

    /** @param int[] $sizes */
    public static function estimateBytes(array $sizes): int
    {
        $payload = 0;
        foreach ($sizes as $size) {
            if (!is_int($size) || $size < 0) self::fail('Недопустимый размер объекта');
            $payload += $size;
        }
        return $payload + count($sizes) * 256 + 4096;
    }

    /** @return array{ok:bool,checked:bool,code?:string,required:int,available:?int,missing?:int} */
    public static function checkSpace(int $required, ?int $available): array
    {
        if ($required < 0) self::fail('Недопустимая оценка требуемого места');
        if ($available === null) return ['ok' => true, 'checked' => false, 'required' => $required, 'available' => null];
        if ($available < 0) self::fail('Недопустимая оценка свободного места');
        if ($available < $required) {
            return ['ok' => false, 'checked' => true, 'code' => 'insufficient-space', 'required' => $required,
                'available' => $available, 'missing' => $required - $available];
        }
        return ['ok' => true, 'checked' => true, 'required' => $required, 'available' => $available];
    }

    /** @return array{levels:array,minVerified:int} */
    public static function policy(array $policy): array
    {
        $raw = $policy['levels'] ?? [];
        if (!is_array($raw) || count($raw) === 0) $raw = [
            ['name' => 'recent', 'keep' => 6], ['name' => 'daily', 'keep' => 7], ['name' => 'weekly', 'keep' => 4],
        ];
        $levels = [];
        foreach ($raw as $level) {
            $name = is_array($level) ? ($level['name'] ?? '') : '';
            if (!in_array($name, self::LEVELS, true)) self::fail('Неизвестный уровень хранения');
            $keep = is_array($level) ? ($level['keep'] ?? null) : null;
            if (!is_int($keep) || $keep < 0 || $keep > 100000) self::fail('Недопустимое число копий уровня');
            $levels[] = ['name' => $name, 'keep' => $keep];
        }
        $minVerified = $policy['minVerified'] ?? 1;
        if (!is_int($minVerified) || $minVerified < 1) self::fail('minVerified не меньше единицы');
        return ['levels' => $levels, 'minVerified' => $minVerified];
    }

    private static function bucketKey(string $level, string $iso): string
    {
        $date = new DateTimeImmutable($iso);
        $date = $date->setTimezone(new DateTimeZone('UTC'));
        if ($level === 'daily') return $date->format('Y-m-d');
        if ($level === 'weekly') return $date->format('o-\WW');
        return $date->format('Y-m');
    }

    /**
     * План хранения: уровни, закреплённые копии, последняя проверенная и minVerified.
     * Непроверенные копии не удаляются автоматически; последняя хорошая копия защищена.
     * @return array{remove:array,keep:array,newestVerified:?string,verifiedCount:int}
     */
    public static function planRetention(array $records, array $rawPolicy): array
    {
        $policy = self::policy($rawPolicy);
        usort($records, static function ($a, $b): int {
            $cmp = strcmp((string)($b['createdAt'] ?? ''), (string)($a['createdAt'] ?? ''));
            return $cmp !== 0 ? $cmp : strcmp((string)($b['id'] ?? ''), (string)($a['id'] ?? ''));
        });
        $keep = [];
        foreach ($policy['levels'] as $level) {
            if ($level['keep'] === 0) continue;
            $chosen = [];
            if ($level['name'] === 'recent') {
                $chosen = array_slice($records, 0, $level['keep']);
            } else {
                $buckets = [];
                foreach ($records as $record) {
                    $key = self::bucketKey($level['name'], (string)($record['createdAt'] ?? ''));
                    if (!array_key_exists($key, $buckets)) $buckets[$key] = $record;
                }
                $chosen = array_slice(array_values($buckets), 0, $level['keep']);
            }
            foreach ($chosen as $record) {
                $id = (string)($record['id'] ?? '');
                if ($id !== '' && !array_key_exists($id, $keep)) $keep[$id] = 'level:' . $level['name'];
            }
        }

        $verified = array_values(array_filter($records, static fn($r): bool => ($r['verified'] ?? false) === true));
        foreach ($records as $record) {
            if (($record['pinned'] ?? false) === true) $keep[(string)$record['id']] ??= 'pinned';
        }
        if (count($verified) > 0) $keep[(string)$verified[0]['id']] ??= 'newest-verified';

        $keptVerified = 0;
        foreach ($verified as $record) {
            if (array_key_exists((string)$record['id'], $keep)) $keptVerified++;
        }
        foreach ($verified as $record) {
            if ($keptVerified >= $policy['minVerified']) break;
            $id = (string)$record['id'];
            if (!array_key_exists($id, $keep)) { $keep[$id] = 'min-verified'; $keptVerified++; }
        }

        $remove = [];
        $kept = [];
        foreach ($records as $record) {
            $id = (string)($record['id'] ?? '');
            if ($id === '') self::fail('У копии нет идентификатора');
            if (($record['verified'] ?? false) === true && !array_key_exists($id, $keep) && ($record['pinned'] ?? false) !== true) {
                $remove[] = ['id' => $id, 'reason' => 'beyond-retention'];
            } else {
                $kept[] = ['id' => $id, 'reason' => $keep[$id] ?? (($record['verified'] ?? false) === true ? 'retained' : 'unverified-kept')];
            }
        }
        return [
            'remove' => $remove,
            'keep' => $kept,
            'newestVerified' => count($verified) > 0 ? (string)$verified[0]['id'] : null,
            'verifiedCount' => count($verified),
        ];
    }
}
