<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaSecrets.php';

/**
 * Снимок реестра для отдельного зеркала (этап 56 админ-панели).
 *
 * Снимок — детерминированный JSON: алгоритмы и настройки (rita_version) сгруппированы по виду и имени, внутри —
 * все их версии с номером, состоянием, hash и временем. Ничего не генерируется случайно и не зависит от времени
 * выгрузки, поэтому при неизменном реестре файл байт в байт одинаков, а его hash — надёжное обнаружение изменения.
 *
 *   build()               — { format, schemaVersion, source, snapshotVersion, counts, algorithms, hash }
 *   etag($hash)           — сильный ETag "sha256-<hash>" для If-None-Match
 *   notModified($header)  — совпал ли If-None-Match с текущим ETag
 *
 * В снимок не копируются свободные поля source, note и author: именно там оказываются токены, пароли и абсолютные
 * пути сервера. Остаются только id, вид, имя, номер версии, состояние, hash и время; на всякий случай записи
 * дополнительно проходят через RitaSecrets::mask. Hash считается по уже очищенному содержимому.
 *
 * Из базы ничего не исполняется: это чтение таблицы реестра и сборка массива PHP.
 */
final class RitaSnapshot
{
    public const FORMAT = 'rita-registry-snapshot/1';
    public const SCHEMA_VERSION = 1;
    public const SOURCE = 'registry';
    private const ETAG_PREFIX = 'sha256-';

    public function __construct(private PDO $pdo) {}

    private function all(string $sql, array $args = []): array
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $s->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Единственный источник содержимого: стабильные поля без свободного текста. */
    private static function versionRecord(array $r): array
    {
        return RitaSecrets::mask([
            'id' => (string)$r['id'],
            'label' => (string)$r['label'],
            'state' => (string)$r['state'],
            'hash' => (string)$r['hash'],
            'at' => (string)$r['at'],
            'updatedAt' => (string)($r['updated_at'] ?? $r['at'] ?? ''),
        ]);
    }

    private static function digest(array $payload): string
    {
        return hash('sha256', (string)json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private static function labelOrder(array $a, array $b): int
    {
        $byLabel = strnatcmp($a['label'], $b['label']);
        return $byLabel !== 0 ? $byLabel : strcmp($a['id'], $b['id']);
    }

    /** Снимок реестра для зеркала. Только чтение; одинаковые данные дают одинаковый документ и hash. */
    public function build(): array
    {
        $rows = $this->all('SELECT id, kind, name, label, state, hash, at, updated_at FROM rita_version');
        $groups = [];
        foreach ($rows as $row) {
            $kind = (string)$row['kind'];
            // Имя — тоже свободный текст: маскируем, чтобы случайный токен в имени не попал в зеркало.
            $name = (string)RitaSecrets::mask((string)$row['name']);
            $key = $kind . "\x1f" . $name;
            if (!isset($groups[$key])) $groups[$key] = ['kind' => $kind, 'name' => $name, 'versions' => []];
            $groups[$key]['versions'][] = self::versionRecord($row);
        }

        $algorithms = [];
        $versions = 0;
        $active = 0;
        foreach ($groups as $group) {
            usort($group['versions'], [self::class, 'labelOrder']);
            $group['hash'] = self::digest([
                'kind' => $group['kind'],
                'name' => $group['name'],
                'versions' => $group['versions'],
            ]);
            foreach ($group['versions'] as $version) {
                $versions++;
                if ($version['state'] === 'active') $active++;
            }
            $algorithms[] = $group;
        }
        usort($algorithms, static fn(array $a, array $b): int =>
            strcmp($a['kind'], $b['kind']) ?: strcmp($a['name'], $b['name']));

        $hash = self::digest(['schemaVersion' => self::SCHEMA_VERSION, 'algorithms' => $algorithms]);
        return [
            'format' => self::FORMAT,
            'schemaVersion' => self::SCHEMA_VERSION,
            'source' => self::SOURCE,
            'snapshotVersion' => substr($hash, 0, 12),
            'counts' => ['algorithms' => count($algorithms), 'versions' => $versions, 'active' => $active],
            'algorithms' => $algorithms,
            'hash' => $hash,
        ];
    }

    public static function etag(string $hash): string
    {
        return '"' . self::ETAG_PREFIX . $hash . '"';
    }

    /** If-None-Match: список тегов, weak-теги W/ и «*» — по правилам HTTP, сравнение точное. */
    public static function notModified(?string $ifNoneMatch, string $etag): bool
    {
        if ($ifNoneMatch === null) return false;
        $value = trim($ifNoneMatch);
        if ($value === '') return false;
        if ($value === '*') return true;
        foreach (explode(',', $value) as $tag) {
            $tag = trim($tag);
            if (str_starts_with($tag, 'W/')) $tag = substr($tag, 2);
            if ($tag === $etag) return true;
        }
        return false;
    }
}
