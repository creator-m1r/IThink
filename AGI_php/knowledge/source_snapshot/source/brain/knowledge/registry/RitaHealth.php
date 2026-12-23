<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaSecrets.php';

/**
 * Готовность реестра алгоритмов и настроек Риты (этап 57 админ-панели).
 *
 * Проверка отвечает на два вопроса, от которых зависит отказоустойчивость:
 *   storage       — доступно ли хранилище реестра (база отвечает, таблицы версий и связей читаются);
 *   activeVersion — целы ли активные версии: hash нужного вида, допустимые вид и номер, нет повторов
 *                   действующей версии одного алгоритма и незакрытых критичных связей в никуда.
 *
 * Три состояния:
 *   healthy     — хранилище отвечает, активные версии целы;
 *   degraded    — хранилище отвечает, но активная версия отсутствует или нарушена целостность;
 *   unavailable — хранилище не отвечает или схема реестра не читается.
 *
 * При недоступном хранилище ответ никогда не бывает healthy: checks.storage.ok = false, ready = false.
 * Проверка только читает таблицы, ничего не исполняет из базы и не пишет: это безопасный опрос для
 * балансировщика, оркестратора или внешнего сторожа.
 *
 *   check() — { format, status, healthy, ready, at, checks { storage, activeVersion }, counts }
 */
final class RitaHealth
{
    public const FORMAT = 'rita-registry-health/1';
    public const STATUSES = ['healthy', 'degraded', 'unavailable'];
    private const KINDS = ['algorithm', 'setting'];

    public function __construct(private PDO $pdo) {}

    private function all(string $sql, array $args = []): array
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $s->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Итог проверки: status — единственный источник правды, healthy и ready выводятся из него. */
    private static function result(string $status, string $at, array $storage, array $active, array $counts): array
    {
        return RitaSecrets::mask([
            'format' => self::FORMAT,
            'status' => $status,
            'healthy' => $status === 'healthy',
            'ready' => $status !== 'unavailable',
            'at' => $at,
            'checks' => ['storage' => $storage, 'activeVersion' => $active],
            'counts' => $counts,
        ]);
    }

    private static function issue(string $code, array $row, array $extra = []): array
    {
        return [
            'code' => $code,
            'id' => (string)($row['id'] ?? ''),
            'kind' => (string)($row['kind'] ?? ''),
            'name' => (string)($row['name'] ?? ''),
            'label' => (string)($row['label'] ?? ''),
        ] + $extra;
    }

    /** Одна активная версия: hash, вид, имя, номер и время должны быть допустимы. */
    private static function rowIssues(array $row): array
    {
        $issues = [];
        if (!preg_match('/^[A-Fa-f0-9]{8,64}$/', (string)($row['hash'] ?? ''))) $issues[] = 'hash-invalid';
        if (!in_array((string)($row['kind'] ?? ''), self::KINDS, true)) $issues[] = 'kind-invalid';
        if (trim((string)($row['name'] ?? '')) === '') $issues[] = 'name-missing';
        if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9._+-]{0,39}$/', (string)($row['label'] ?? ''))) $issues[] = 'label-invalid';
        $at = strtotime((string)($row['at'] ?? ''));
        if ($at === false) $issues[] = 'at-invalid';
        $updated = strtotime((string)($row['updated_at'] ?? ''));
        if ($updated === false) $issues[] = 'updated-at-invalid';
        elseif ($at !== false && $updated < $at) $issues[] = 'updated-at-before-at';
        return $issues;
    }

    /**
     * Проверка готовности. Хранилище — первым: при сбое базы или отсутствии таблиц реестра сразу unavailable,
     * без попыток объявить остальное здоровым.
     */
    public function check(): array
    {
        $at = gmdate('c');
        try {
            $this->pdo->query('SELECT 1')->fetchColumn();
            $driver = (string)$this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
            $rows = $this->all(
                'SELECT id, kind, name, label, state, hash, at, updated_at FROM rita_version WHERE state = :s ORDER BY kind, name, label, id',
                ['s' => 'active']
            );
            $missing = $this->all(
                "SELECT l.from_id, l.to_id, l.kind, l.critical, l.state FROM rita_version_link l
                 JOIN rita_version f ON f.id = l.from_id
                 LEFT JOIN rita_version t ON t.id = l.to_id
                 WHERE f.state = 'active' AND t.id IS NULL AND l.critical = 1 AND l.state = 'open'
                 ORDER BY l.from_id, l.to_id, l.id"
            );
        } catch (Throwable) {
            return self::result('unavailable', $at,
                ['ok' => false, 'error' => 'unavailable'],
                ['ok' => false, 'error' => 'storage-unavailable', 'active' => 0, 'valid' => 0, 'issues' => []],
                ['active' => 0, 'valid' => 0, 'issues' => 0]);
        }

        $issues = [];
        $valid = 0;
        $seen = [];
        foreach ($rows as $row) {
            $codes = self::rowIssues($row);
            $key = (string)($row['kind'] ?? '') . "\x1f" . (string)($row['name'] ?? '');
            if (isset($seen[$key])) $codes[] = 'duplicate-active';
            else $seen[$key] = true;
            foreach ($codes as $code) $issues[] = self::issue($code, $row);
            if ($codes === []) $valid++;
        }
        foreach ($missing as $link) {
            $issues[] = [
                'code' => 'critical-link-missing',
                'id' => (string)$link['from_id'],
                'kind' => 'link',
                'name' => (string)$link['from_id'] . ' → ' . (string)$link['to_id'],
                'label' => (string)$link['state'],
            ];
        }
        // Пустой реестр без действующей версии — не поломка хранилища, но и не готовность: алгоритму нечего
        // исполнять. Это degraded, а не healthy.
        if ($rows === []) $issues[] = ['code' => 'no-active-version', 'id' => '', 'kind' => '', 'name' => '', 'label' => ''];

        $status = $issues === [] ? 'healthy' : 'degraded';
        return self::result($status, $at,
            ['ok' => true, 'driver' => $driver],
            ['ok' => $issues === [], 'active' => count($rows), 'valid' => $valid, 'issues' => $issues],
            ['active' => count($rows), 'valid' => $valid, 'issues' => count($issues)]);
    }
}
