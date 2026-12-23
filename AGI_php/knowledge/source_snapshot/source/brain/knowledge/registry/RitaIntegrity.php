<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaDrift.php';
require_once __DIR__ . '/../../infra/RitaSecrets.php';
require_once __DIR__ . '/../../infra/RitaErrors.php';

/**
 * Плановые проверки целостности реестра доверенных артефактов Риты (этап 44 админ-панели).
 *
 * Проверка запускается только вызывающим — человеком через API, cron или внешним планировщиком. Сервер не
 * поднимает фоновый процесс и не держит таймер: «расписание» здесь — запись, когда проверку пора выполнить, а
 * решение выполнить принимает вызывающий (`POST /integrity/due`). Каждый прогон записывается со сверкой всех
 * файлов реестра выбранного состояния и статусами:
 *
 *   match   — запись совпадает с настоящим файлом (и обработчик есть в живой инвентаризации);
 *   drift   — файл есть, но hash/путь расходятся с записью;
 *   missing — файла нет, он не читается или обработчик исчез.
 *
 * Идемпотентность: повтор с тем же `runKey` возвращает записанный прогон; повтор без ключа при неизменившемся
 * состоянии реестра тоже возвращает последний прогон, а не пишет дубль. Изменился файл или запись — новый прогон.
 * Hash прогона (fingerprint) считается по сверенным записям и фактическим hash; автор и источник — из запроса.
 */
final class RitaIntegrity
{
    public const SCOPES = ['active', 'draft', 'retired', 'all'];
    public const STATUSES = ['match', 'drift', 'missing'];
    public const TRIGGERS = ['manual', 'schedule'];

    private RitaDrift $drift;

    public function __construct(private PDO $pdo, string $root)
    {
        $this->drift = new RitaDrift($pdo, $root);
    }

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

    private function all(string $sql, array $args = []): array
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $s->fetchAll(PDO::FETCH_ASSOC);
    }

    private function log(string $action, string $subject, array $detail, string $author): void
    {
        $this->pdo->prepare('INSERT INTO rita_manifest_log (id, at, action, subject, detail, author) VALUES (:id, :at, :a, :s, :d, :u)')
            ->execute(['id' => self::id('mlog'), 'at' => gmdate('c'), 'a' => $action, 's' => mb_substr($subject, 0, 60),
                'd' => json_encode($detail, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'u' => $author]);
    }

    private static function scope(mixed $v): string
    {
        $scope = self::text($v ?? 'active', 16);
        if (!in_array($scope, self::SCOPES, true)) self::bad('scope: active | draft | retired | all');
        return $scope;
    }

    private static function flag(mixed $v, bool $default): bool
    {
        if ($v === null || $v === '') return $default;
        if (is_bool($v)) return $v;
        return in_array($v, [1, '1', 'true', 'yes', 'on'], true);
    }

    private static function iso(mixed $v, string $fallback): string
    {
        $text = self::text($v, 40);
        if ($text === '') return $fallback;
        $ts = strtotime($text);
        if ($ts === false) self::bad('nextDueAt: дата и время в формате ISO 8601');
        return gmdate('c', $ts);
    }

    /** Статус одной записи по причинам drift: отсутствие важнее расхождения. */
    private static function itemStatus(array $analysis): string
    {
        $codes = array_map(static fn(array $r): string => (string)$r['code'], $analysis['reasons']);
        if (array_intersect($codes, ['file-missing', 'file-unreadable', 'handler-missing']) !== []) return 'missing';
        if ($codes !== []) return 'drift';
        return 'match';
    }

    /** Слепок прогона: записи реестра, зафиксированные и фактические hash, статусы и причины. */
    private static function fingerprint(array $items, array $statuses): string
    {
        $shape = [];
        foreach ($items as $i => $item) {
            $shape[] = [
                'id' => $item['id'], 'kind' => $item['kind'], 'name' => $item['name'], 'version' => $item['version'],
                'file' => $item['file'], 'state' => $item['state'], 'hash' => $item['hash'],
                'actualHash' => $item['actual']['hash'] ?? null, 'status' => $statuses[$i],
                'reasons' => array_map(static fn(array $r): string => (string)$r['code'], $item['reasons']),
            ];
        }
        return hash('sha256', json_encode($shape, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private static function overall(array $counts): string
    {
        if ($counts['missing'] > 0) return 'missing';
        if ($counts['drift'] > 0) return 'drift';
        return 'match';
    }

    private static function runView(array $r, ?array $items = null): array
    {
        $view = [
            'id' => $r['id'], 'at' => $r['at'], 'trigger' => $r['trigger_kind'], 'scope' => $r['scope'],
            'runKey' => $r['run_key'], 'fingerprint' => $r['fingerprint'], 'status' => $r['status'],
            'counts' => ['checked' => (int)$r['checked'], 'match' => (int)$r['matched'],
                'drift' => (int)$r['drifted'], 'missing' => (int)$r['missing']],
            'source' => $r['source'], 'author' => $r['author'], 'scheduleId' => $r['schedule_id'],
        ];
        if ($items !== null) $view['items'] = $items;
        return RitaSecrets::mask($view);
    }

    private static function itemView(array $r): array
    {
        return RitaSecrets::mask([
            'manifestId' => $r['manifest_id'], 'kind' => $r['kind'], 'name' => $r['name'], 'version' => $r['version'],
            'file' => $r['file'], 'recordedHash' => $r['recorded_hash'], 'actualHash' => $r['actual_hash'],
            'status' => $r['status'], 'reasons' => $r['reasons'] !== null ? json_decode((string)$r['reasons'], true) : [],
        ]);
    }

    private function runWithItems(array $run): array
    {
        $items = $this->all('SELECT * FROM rita_integrity_item WHERE run_id = :r ORDER BY kind, name, id', ['r' => $run['id']]);
        return self::runView($run, array_map([self::class, 'itemView'], $items));
    }

    /** Прогон проверки: { scope?, runKey?, source? }. Записывает результат и статусы каждой записи. */
    public function check(array $in, string $author, string $trigger = 'manual', ?string $scheduleId = null): array
    {
        if (!in_array($trigger, self::TRIGGERS, true)) self::bad('trigger: manual | schedule');
        $scope = self::scope($in['scope'] ?? 'active');
        $runKey = self::text($in['runKey'] ?? '', 120);
        if ($runKey !== '' && !preg_match('/^[A-Za-z0-9._:+-]{1,120}$/', $runKey)) {
            self::bad('runKey: буквы, цифры, точка, двоеточие, плюс, дефис или подчёркивание');
        }
        $source = self::text($in['source'] ?? '', 300);
        if ($source === '') $source = $scheduleId !== null ? 'schedule' : 'admin-api';

        if ($runKey !== '') {
            $existing = $this->row('SELECT * FROM rita_integrity_run WHERE run_key = :k', ['k' => $runKey]);
            if ($existing !== null) return ['ok' => true, 'reused' => true, 'run' => $this->runWithItems($existing)];
        }

        $items = $this->drift->scan($scope);
        $statuses = array_map([self::class, 'itemStatus'], $items);
        $counts = ['checked' => count($items), 'match' => 0, 'drift' => 0, 'missing' => 0];
        foreach ($statuses as $status) $counts[$status]++;
        $status = self::overall($counts);
        $fingerprint = self::fingerprint($items, $statuses);

        if ($runKey === '') {
            $latest = $this->row('SELECT * FROM rita_integrity_run WHERE scope = :s ORDER BY seq DESC LIMIT 1', ['s' => $scope]);
            if ($latest !== null && hash_equals((string)$latest['fingerprint'], $fingerprint)) {
                return ['ok' => true, 'reused' => true, 'run' => $this->runWithItems($latest)];
            }
        }

        $at = gmdate('c');
        $run = ['id' => self::id('ichk'), 'seq' => 0, 'at' => $at, 'trigger_kind' => $trigger, 'scope' => $scope,
            'run_key' => $runKey === '' ? null : $runKey, 'fingerprint' => $fingerprint, 'status' => $status,
            'checked' => $counts['checked'], 'matched' => $counts['match'], 'drifted' => $counts['drift'],
            'missing' => $counts['missing'], 'source' => $source, 'author' => $author, 'schedule_id' => $scheduleId];

        $own = !$this->pdo->inTransaction();
        if ($own) $this->pdo->beginTransaction();
        try {
            $run['seq'] = (int)($this->row('SELECT COALESCE(MAX(seq), 0) AS m FROM rita_integrity_run')['m'] ?? 0) + 1;
            $this->pdo->prepare('INSERT INTO rita_integrity_run (id, seq, at, trigger_kind, scope, run_key, fingerprint, status,
                checked, matched, drifted, missing, source, author, schedule_id)
                VALUES (:id, :seq, :at, :trigger, :scope, :runKey, :fingerprint, :status, :checked, :matched, :drifted,
                    :missing, :source, :author, :scheduleId)')->execute([
                'id' => $run['id'], 'seq' => $run['seq'], 'at' => $run['at'], 'trigger' => $run['trigger_kind'],
                'scope' => $run['scope'], 'runKey' => $run['run_key'], 'fingerprint' => $run['fingerprint'],
                'status' => $run['status'], 'checked' => $run['checked'], 'matched' => $run['matched'],
                'drifted' => $run['drifted'], 'missing' => $run['missing'], 'source' => $run['source'],
                'author' => $run['author'], 'scheduleId' => $run['schedule_id'],
            ]);
            $insert = $this->pdo->prepare('INSERT INTO rita_integrity_item (id, run_id, manifest_id, kind, name, version, file,
                recorded_hash, actual_hash, status, reasons, at)
                VALUES (:id, :run, :manifest, :kind, :name, :version, :file, :recorded, :actual, :status, :reasons, :at)');
            foreach ($items as $i => $item) {
                $insert->execute(['id' => self::id('iitm'), 'run' => $run['id'], 'manifest' => $item['id'],
                    'kind' => $item['kind'], 'name' => $item['name'], 'version' => $item['version'], 'file' => $item['file'],
                    'recorded' => $item['hash'], 'actual' => $item['actual']['hash'] ?? null, 'status' => $statuses[$i],
                    'reasons' => json_encode($item['reasons'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'at' => $at]);
            }
            $this->log('check', $run['id'], ['scope' => $scope, 'trigger' => $trigger, 'runKey' => $run['run_key'],
                'fingerprint' => $fingerprint, 'status' => $status, 'counts' => $counts, 'source' => $source,
                'scheduleId' => $scheduleId], $author);
            if ($own) $this->pdo->commit();
        } catch (Throwable $e) {
            if ($own && $this->pdo->inTransaction()) $this->pdo->rollBack();
            if ($runKey !== '') {
                $existing = $this->row('SELECT * FROM rita_integrity_run WHERE run_key = :k', ['k' => $runKey]);
                if ($existing !== null) return ['ok' => true, 'reused' => true, 'run' => $this->runWithItems($existing)];
            }
            throw $e;
        }
        return ['ok' => true, 'reused' => false, 'run' => $this->runWithItems($run)];
    }

    public function listRuns(int $limit = 100, ?string $scope = null): array
    {
        $limit = max(1, min(500, $limit));
        $where = []; $args = [];
        if ($scope !== null && $scope !== '') {
            $where[] = 'scope = :scope'; $args['scope'] = self::scope($scope);
        }
        $sql = 'SELECT * FROM rita_integrity_run' . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . " ORDER BY seq DESC LIMIT {$limit}";
        $runs = array_map(static fn(array $r): array => self::runView($r), $this->all($sql, $args));
        return ['format' => 'rita-integrity/1', 'readOnly' => true, 'runs' => $runs];
    }

    public function oneRun(string $id): array
    {
        $run = $this->row('SELECT * FROM rita_integrity_run WHERE id = :id', ['id' => $id]);
        if ($run === null) throw RitaErrors::problem('NOT_FOUND', 'Такого прогона проверки нет.');
        return $this->runWithItems($run);
    }

    private static function scheduleView(array $r): array
    {
        return RitaSecrets::mask([
            'id' => $r['id'], 'name' => $r['name'], 'scope' => $r['scope'],
            'intervalMinutes' => (int)$r['interval_minutes'], 'enabled' => (bool)$r['enabled'],
            'nextDueAt' => $r['next_due_at'], 'lastRunAt' => $r['last_run_at'], 'lastRunId' => $r['last_run_id'],
            'author' => $r['author'], 'at' => $r['at'], 'updatedAt' => $r['updated_at'],
        ]);
    }

    public function listSchedules(): array
    {
        $now = gmdate('c');
        $items = array_map(static function (array $r) use ($now): array {
            $view = self::scheduleView($r);
            $view['due'] = $view['enabled'] && strcmp((string)$r['next_due_at'], $now) <= 0;
            return $view;
        }, $this->all('SELECT * FROM rita_integrity_schedule ORDER BY name, id'));
        return ['format' => 'rita-integrity-schedules/1', 'now' => $now, 'schedules' => $items];
    }

    private function scheduleRow(string $id): array
    {
        $row = $this->row('SELECT * FROM rita_integrity_schedule WHERE id = :id', ['id' => $id]);
        if ($row === null) throw RitaErrors::problem('NOT_FOUND', 'Такого расписания нет.');
        return $row;
    }

    private static function interval(mixed $v): int
    {
        $minutes = (int)($v ?? 0);
        if ($minutes < 5 || $minutes > 525600) self::bad('intervalMinutes: от 5 до 525600 минут');
        return $minutes;
    }

    /** Расписание проверки { name, intervalMinutes, scope?, enabled?, nextDueAt? }. Само по себе не запускается. */
    public function createSchedule(array $in, string $author): array
    {
        $name = self::text($in['name'] ?? '', 160);
        if (!preg_match('/^[A-Za-zА-Яа-яЁё0-9][A-Za-zА-Яа-яЁё0-9 ._\/:-]{0,159}$/u', $name)) {
            self::bad('name: имя расписания буквами, цифрами, точкой, дефисом или подчёркиванием');
        }
        $interval = self::interval($in['intervalMinutes'] ?? null);
        $scope = self::scope($in['scope'] ?? 'active');
        $enabled = self::flag($in['enabled'] ?? null, true);
        $now = gmdate('c');
        $nextDue = self::iso($in['nextDueAt'] ?? null, $now);
        if ($this->row('SELECT id FROM rita_integrity_schedule WHERE name = :n', ['n' => $name]) !== null) {
            throw RitaErrors::problem('SCHEDULE_EXISTS', 'Расписание с таким именем уже есть.');
        }
        $row = ['id' => self::id('isch'), 'name' => $name, 'scope' => $scope, 'interval_minutes' => $interval,
            'enabled' => $enabled ? 1 : 0, 'next_due_at' => $nextDue, 'last_run_at' => null, 'last_run_id' => null,
            'author' => $author, 'at' => $now, 'updated_at' => $now];
        $this->pdo->prepare('INSERT INTO rita_integrity_schedule (id, name, scope, interval_minutes, enabled, next_due_at,
            last_run_at, last_run_id, author, at, updated_at)
            VALUES (:id, :name, :scope, :interval_minutes, :enabled, :next_due_at, :last_run_at, :last_run_id, :author, :at, :updated_at)')
            ->execute($row);
        $this->log('schedule-create', $row['id'], ['name' => $name, 'scope' => $scope, 'intervalMinutes' => $interval,
            'enabled' => $enabled, 'nextDueAt' => $nextDue], $author);
        return ['ok' => true, 'schedule' => self::scheduleView($row)];
    }

    /** Изменить расписание { intervalMinutes?, scope?, enabled?, nextDueAt? }. */
    public function updateSchedule(string $id, array $in, string $author): array
    {
        $row = $this->scheduleRow($id);
        $before = ['scope' => (string)$row['scope'], 'intervalMinutes' => (int)$row['interval_minutes'],
            'enabled' => (bool)$row['enabled'], 'nextDueAt' => (string)$row['next_due_at']];
        $interval = array_key_exists('intervalMinutes', $in) ? self::interval($in['intervalMinutes']) : (int)$row['interval_minutes'];
        $scope = array_key_exists('scope', $in) ? self::scope($in['scope']) : (string)$row['scope'];
        $enabled = array_key_exists('enabled', $in) ? self::flag($in['enabled'], (bool)$row['enabled']) : (bool)$row['enabled'];
        $now = gmdate('c');
        $fallback = $before['intervalMinutes'] !== $interval
            ? gmdate('c', strtotime($now . ' UTC') + $interval * 60)
            : $before['nextDueAt'];
        $nextDue = self::iso($in['nextDueAt'] ?? null, $fallback);
        $this->pdo->prepare('UPDATE rita_integrity_schedule SET scope = :s, interval_minutes = :i, enabled = :e,
            next_due_at = :n, updated_at = :u WHERE id = :id')
            ->execute(['s' => $scope, 'i' => $interval, 'e' => $enabled ? 1 : 0, 'n' => $nextDue, 'u' => $now, 'id' => $id]);
        $row = array_merge($row, ['scope' => $scope, 'interval_minutes' => $interval, 'enabled' => $enabled ? 1 : 0,
            'next_due_at' => $nextDue, 'updated_at' => $now]);
        $this->log('schedule-update', $id, ['from' => $before, 'scope' => $scope,
            'intervalMinutes' => $interval, 'enabled' => $enabled, 'nextDueAt' => $nextDue], $author);
        return ['ok' => true, 'schedule' => self::scheduleView($row)];
    }

    /** Выполнить все расписания, у которых наступил срок (вызывает cron или человек; фонового процесса нет). */
    public function due(?string $now, string $author): array
    {
        $now = self::iso($now, gmdate('c'));
        $due = $this->all('SELECT * FROM rita_integrity_schedule WHERE enabled = 1 AND next_due_at <= :n ORDER BY next_due_at, id',
            ['n' => $now]);
        $runs = []; $triggered = [];
        foreach ($due as $schedule) {
            $runKey = 'sched:' . $schedule['id'] . ':' . $schedule['next_due_at'];
            $run = $this->check(['scope' => $schedule['scope'], 'runKey' => $runKey, 'source' => 'schedule:' . $schedule['name']],
                $author, 'schedule', (string)$schedule['id']);
            $runs[] = $run;
            $triggered[] = self::scheduleView($schedule);
            $next = self::advance((string)$schedule['next_due_at'], (int)$schedule['interval_minutes'], $now);
            $this->pdo->prepare('UPDATE rita_integrity_schedule SET last_run_at = :l, last_run_id = :r, next_due_at = :n,
                updated_at = :u WHERE id = :id')
                ->execute(['l' => $now, 'r' => $run['run']['id'], 'n' => $next, 'u' => gmdate('c'), 'id' => $schedule['id']]);
            $this->log('schedule-run', (string)$schedule['id'], ['runId' => $run['run']['id'], 'runKey' => $runKey,
                'reused' => $run['reused'], 'nextDueAt' => $next, 'scope' => $schedule['scope'], 'schedule' => $schedule['name']],
                $author);
        }
        return ['format' => 'rita-integrity-due/1', 'now' => $now,
            'counts' => ['due' => count($triggered), 'created' => count(array_filter($runs, static fn(array $r): bool => !$r['reused'])),
                'reused' => count(array_filter($runs, static fn(array $r): bool => $r['reused']))],
            'schedules' => $triggered, 'runs' => $runs];
    }

    private static function advance(string $from, int $minutes, string $now): string
    {
        $step = max(1, $minutes) * 60;
        $ts = strtotime($from);
        $nowTs = strtotime($now);
        if ($ts === false || $nowTs === false) return gmdate('c', ($nowTs === false ? time() : $nowTs) + $step);
        while ($ts <= $nowTs) $ts += $step;
        return gmdate('c', $ts);
    }
}
