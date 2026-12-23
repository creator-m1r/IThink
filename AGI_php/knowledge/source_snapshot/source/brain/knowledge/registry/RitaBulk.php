<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaVersions.php';
require_once __DIR__ . '/../../infra/RitaSecrets.php';
require_once __DIR__ . '/../../infra/RitaErrors.php';

/** Внутренний отказ элемента: пачка откатывается целиком, наружу выходит отчёт. */
final class RitaBulkReject extends RuntimeException
{
    public function __construct(public readonly int $index, public readonly array $item)
    {
        parent::__construct((string)($item['reason'] ?? 'Элемент пачки отклонён.'));
    }
}

/**
 * Массовые операции над реестром версий Риты (этап 45 админ-панели): проверить, подтвердить и применить
 * изменение состояния сразу нескольких кандидатов — одной транзакцией и с отчётом по каждому.
 *
 *   versions({ mode, action, items }, author)
 *     mode: validate — только проверка (ничего не пишет), apply — применение;
 *     action: activate | retire | rollback — то же, что одиночное изменение версии (RitaVersions::change);
 *     items: [{ id, expectedHash? }] — expectedHash подтверждает показанную человеку версию записи.
 *
 * Правило пачки: частичного применения нет. Если хотя бы один элемент невалиден, отсутствует, устарел
 * (VERSION_CONFLICT), повторён в пачке или заблокирован критичной зависимостью, вся пачка откатывается — уже
 * записанные элементы возвращаются в прежнее состояние, а отчёт помечает их `rolled-back`. Отчёт по каждому
 * элементу: status (ok | invalid | conflict | blocked | not-found | rolled-back | skipped), код, причина,
 * версия и список блокировок. Изменения пишутся в журнал rita_version_log через RitaVersions::change, а
 * отклонённая пачка — отдельной строкой `bulk-rejected` после отката.
 *
 * Автор берётся только из RequestContext; тело запроса его не задаёт. Содержимое версий не исполняется.
 */
final class RitaBulk
{
    public const ACTIONS = ['activate', 'retire', 'rollback'];
    public const MODES = ['validate', 'apply'];
    public const MAX_ITEMS = 200;

    private const ID_PATTERN = '/^[A-Za-z0-9_-]{6,60}$/';
    private const SAVEPOINT = 'rita_bulk';

    public function __construct(private PDO $pdo) {}

    private static function id(string $prefix): string { return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4)); }
    private static function text(mixed $v, int $max): string { return mb_substr(trim((string)($v ?? '')), 0, $max); }
    private static function bad(string $msg): never { throw RitaErrors::problem('VALIDATION_ERROR', $msg); }

    private function row(string $sql, array $args = []): ?array
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        $r = $s->fetch(PDO::FETCH_ASSOC);
        return $r === false ? null : $r;
    }

    private function log(string $action, string $subject, array $detail, string $author): void
    {
        $this->pdo->prepare('INSERT INTO rita_version_log (id, at, action, subject, detail, author) VALUES (:id, :at, :a, :s, :d, :u)')
            ->execute(['id' => self::id('vlog'), 'at' => gmdate('c'), 'a' => $action, 's' => mb_substr($subject, 0, 60),
                'd' => json_encode($detail, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'u' => $author]);
    }

    private static function isList(array $a): bool
    {
        $i = 0;
        foreach ($a as $k => $_) { if ($k !== $i) return false; $i++; }
        return true;
    }

    private static function versionView(array $r): array
    {
        return [
            'id' => $r['id'], 'kind' => $r['kind'], 'name' => $r['name'], 'label' => $r['label'],
            'state' => $r['state'], 'hash' => $r['hash'], 'source' => $r['source'], 'author' => $r['author'],
        ];
    }

    /** Отметка об отказе элемента: короткая причина для человека и машиночитаемый код. */
    private static function fail(array $item, string $status, string $code, string $reason): array
    {
        $item['status'] = $status;
        $item['code'] = $code;
        $item['reason'] = $reason;
        $item['applied'] = false;
        return $item;
    }

    /**
     * Проверка одного элемента без записи: структурная корректность, повтор в пачке, наличие версии, совпадение
     * подтверждённого hash и отсутствие блокирующих критичных зависимостей.
     */
    private function classify(int $index, mixed $raw, string $action, array &$seen): array
    {
        $item = [
            'index' => $index, 'id' => null, 'action' => $action, 'status' => 'ok', 'code' => null, 'reason' => null,
            'expectedHash' => null, 'applied' => false, 'version' => null, 'blocking' => [],
        ];
        if (!is_array($raw)) return self::fail($item, 'invalid', 'ITEM_INVALID', 'Элемент должен быть объектом { id, expectedHash? }.');
        $id = self::text($raw['id'] ?? '', 60);
        $item['id'] = $id !== '' ? $id : null;
        if ($id === '' || !preg_match(self::ID_PATTERN, $id)) {
            return self::fail($item, 'invalid', 'ITEM_INVALID', 'id: идентификатор версии вида ver-…');
        }
        if (isset($seen[$id])) return self::fail($item, 'conflict', 'DUPLICATE_ITEM', 'Версия указана в пачке дважды.');
        $seen[$id] = true;
        if (array_key_exists('expectedHash', $raw) && $raw['expectedHash'] !== null && $raw['expectedHash'] !== '') {
            $hash = self::text($raw['expectedHash'], 64);
            if (!preg_match('/^[a-f0-9]{64}$/', $hash)) {
                return self::fail($item, 'invalid', 'EXPECTED_HASH_INVALID', 'expectedHash: 64 шестнадцатеричных знака sha256');
            }
            $item['expectedHash'] = $hash;
        }
        $row = $this->row('SELECT * FROM rita_version WHERE id = :id', ['id' => $id]);
        if ($row === null) return self::fail($item, 'not-found', 'NOT_FOUND', 'Версии нет в реестре.');
        $item['version'] = self::versionView($row);
        if ($item['expectedHash'] !== null && !hash_equals((string)$row['hash'], (string)$item['expectedHash'])) {
            return self::fail($item, 'conflict', 'VERSION_CONFLICT', 'Версия изменилась с момента подтверждения: hash не совпадает.');
        }
        $impact = (new RitaVersions($this->pdo))->impact($id);
        if (!$impact['canChange']) {
            $item['status'] = 'blocked';
            $item['code'] = 'VERSION_IMPACT_BLOCKED';
            $item['reason'] = 'Версию нельзя изменить: незакрытая критичная зависимость.';
            $item['blocking'] = array_map(static fn(array $b): array => [
                'reason' => $b['reason'], 'link' => $b['link'], 'from' => $b['from'], 'to' => $b['to'],
            ], $impact['blocking']);
            $item['impact'] = ['canChange' => false, 'counts' => $impact['counts']];
        }
        return $item;
    }

    private function classifyAll(array $items, string $action): array
    {
        $seen = [];
        $out = [];
        foreach ($items as $i => $raw) $out[] = $this->classify($i, $raw, $action, $seen);
        return $out;
    }

    private static function result(string $mode, string $action, ?string $batchId, array $items, bool $applied, bool $rolledBack): array
    {
        $counts = ['items' => count($items), 'ok' => 0, 'invalid' => 0, 'conflict' => 0, 'blocked' => 0,
            'not-found' => 0, 'rolled-back' => 0, 'skipped' => 0, 'applied' => 0];
        foreach ($items as $item) {
            $status = (string)$item['status'];
            $counts[$status] = ($counts[$status] ?? 0) + 1;
            if (!empty($item['applied'])) $counts['applied']++;
        }
        $valid = $counts['items'] > 0 && $counts['ok'] === $counts['items'];
        return RitaSecrets::mask([
            'format' => 'rita-bulk/1', 'mode' => $mode, 'action' => $action, 'source' => 'registry',
            'readOnly' => $mode === 'validate', 'valid' => $valid, 'applied' => $applied,
            'rolledBack' => $rolledBack, 'batchId' => $batchId, 'counts' => $counts, 'items' => $items,
        ]);
    }

    private function rollback(bool $own): void
    {
        if ($own) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            return;
        }
        $this->pdo->exec('ROLLBACK TO SAVEPOINT ' . self::SAVEPOINT);
        $this->pdo->exec('RELEASE SAVEPOINT ' . self::SAVEPOINT);
    }

    /**
     * Массовая проверка или применение. Возвращает отчёт; при отказе применяющей пачки бросает 409
     * BULK_REJECTED с полным отчётом в details.report — ни один элемент не остаётся изменённым.
     */
    public function versions(array $in, string $author): array
    {
        $mode = self::text($in['mode'] ?? 'validate', 16);
        if (!in_array($mode, self::MODES, true)) self::bad('mode: validate | apply');
        $action = self::text($in['action'] ?? '', 16);
        if (!in_array($action, self::ACTIONS, true)) self::bad('action: activate | retire | rollback');
        $items = $in['items'] ?? null;
        if (!is_array($items) || !self::isList($items)) self::bad('items: список версий [{ id, expectedHash? }]');
        if (count($items) < 1 || count($items) > self::MAX_ITEMS) self::bad('items: от 1 до ' . self::MAX_ITEMS . ' версий');

        if ($mode === 'validate') {
            $report = $this->classifyAll($items, $action);
            return self::result($mode, $action, null, $report, false, false);
        }
        return $this->apply($items, $action, $author);
    }

    private function apply(array $items, string $action, string $author): array
    {
        $batchId = self::id('blk');
        $versions = new RitaVersions($this->pdo);
        $seen = [];
        $report = [];
        $applied = [];
        $attempted = [];

        $own = !$this->pdo->inTransaction();
        if ($own) $this->pdo->beginTransaction();
        else $this->pdo->exec('SAVEPOINT ' . self::SAVEPOINT);
        try {
            foreach ($items as $i => $raw) {
                $item = $this->classify($i, $raw, $action, $seen);
                if ($item['status'] !== 'ok') throw new RitaBulkReject($i, $item);
                try {
                    // Подтверждаем ту версию, которую classify прочитал в этой же транзакции: если между проверкой
                    // и записью её изменил другой администратор, change вернёт VERSION_CONFLICT, а пачка откатится.
                    $res = $versions->change((string)$item['id'], ['action' => $action], $author,
                        (string)($item['version']['hash'] ?? ''));
                } catch (MirProblem $e) {
                    $status = match (true) {
                        $e->problemCode === 'VERSION_CONFLICT' => 'conflict',
                        $e->status === 409 => 'blocked',
                        default => 'invalid',
                    };
                    throw new RitaBulkReject($i, self::fail($item, $status, $e->problemCode, $e->getMessage()));
                }
                $item['applied'] = true;
                $item['version'] = [
                    'id' => $res['version']['id'], 'kind' => $res['version']['kind'], 'name' => $res['version']['name'],
                    'label' => $res['version']['label'], 'state' => $res['version']['state'], 'hash' => $res['version']['hash'],
                    'source' => $res['version']['source'], 'author' => $res['version']['author'],
                ];
                $item['impact'] = ['canChange' => true, 'counts' => $res['impact']['counts']];
                $report[$i] = $item;
                $applied[] = $i;
                $attempted[$i] = $item['version'];
            }
        } catch (RitaBulkReject $reject) {
            $this->rollback($own);
            $final = $this->classifyAll($items, $action);
            foreach ($applied as $i) {
                $final[$i] = array_merge($final[$i], [
                    'status' => 'rolled-back', 'code' => 'BATCH_ROLLED_BACK', 'applied' => false,
                    'reason' => 'Изменение отменено вместе со всей пачкой.',
                    'attemptedVersion' => $attempted[$i] ?? null,
                ]);
            }
            foreach ($final as $i => $item) {
                if ($i !== $reject->index && $item['status'] === 'ok') {
                    $final[$i] = self::fail($item, 'skipped', 'BATCH_REJECTED', 'Не применено: пачка отклонена целиком.');
                }
            }
            $final[$reject->index] = array_merge($reject->item, ['applied' => false]);
            $report = self::result('apply', $action, $batchId, array_values($final), false, $applied !== []);
            $this->log('bulk-rejected', $batchId, [
                'action' => $action, 'counts' => $report['counts'], 'applied' => count($applied),
                'items' => array_map(static fn(array $i): array => ['id' => $i['id'], 'status' => $i['status'], 'code' => $i['code']], $final),
            ], $author);
            throw RitaErrors::problem('BULK_REJECTED',
                'Пачка версий отклонена целиком: ни одно изменение не применено.',
                ['report' => $report]);
        } catch (Throwable $e) {
            $this->rollback($own);
            throw $e;
        }

        $report = self::result('apply', $action, $batchId, array_values($report), true, false);
        $this->log('bulk-apply', $batchId, [
            'action' => $action, 'counts' => $report['counts'], 'applied' => count($applied),
            'items' => array_map(static fn(array $i): array => ['id' => $i['id'], 'status' => $i['status']], $report['items']),
        ], $author);
        if ($own) $this->pdo->commit();
        else $this->pdo->exec('RELEASE SAVEPOINT ' . self::SAVEPOINT);
        return $report;
    }
}
