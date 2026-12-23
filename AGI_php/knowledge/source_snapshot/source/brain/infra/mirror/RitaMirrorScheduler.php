<?php
declare(strict_types=1);

/**
 * Расписание репликации и сверки памяти Риты: ограничение частоты, backpressure и
 * ограниченные повторы. Очередь и политики хранятся в базе; задание не содержит payload и
 * секретов. Исполнитель берёт данные из настоящего источника.
 *
 *   tick($now)        — поставить назревшие задания, если нет отставания и переполнения.
 *   claim($worker)    — атомарно взять одно задание (queued → running).
 *   complete/fail     — результат; повтор использует ту же строку, не создаёт дубль.
 *   observeLag        — отставание реплики в секундах (неизвестное — null, не ноль).
 *
 * Если last success неизвестен, отставание неизвестно (null) и не выдаётся за ноль.
 */
final class RitaMirrorScheduler
{
    public const KINDS = ['replicate', 'verify'];

    private const DEFAULTS = [
        'replicate' => ['interval_seconds' => 300, 'max_lag_seconds' => 600, 'max_pending' => 2, 'max_attempts' => 3, 'enabled' => 1],
        'verify' => ['interval_seconds' => 900, 'max_lag_seconds' => 600, 'max_pending' => 1, 'max_attempts' => 3, 'enabled' => 1],
    ];
    private const LEASE_SECONDS = 900;
    private const BACKOFF_BASE = 30;
    private const LAG_TTL = 300;
    /** Режим сверки по умолчанию: большие наборы проверяются выборкой, малые — целиком. */
    private const SAMPLE_DEFAULTS = ['mode' => 'auto', 'sample_size' => 32, 'seed' => ''];

    /** @var array<string,bool> */
    private static array $schemaReady = [];

    public function __construct(private PDO $pdo)
    {
        $this->ensureSchema();
        $this->ensurePolicies();
        $this->ensureSamplePolicies();
    }

    /** Идемпотентно создать таблицы расписания (миграция делает то же до запуска). */
    public function ensureSchema(): void
    {
        $key = $this->schemaKey();
        if (self::$schemaReady[$key] ?? false) return;
        $file = dirname(__DIR__, 4) . '/database/rita-mirror/schedule.sql';
        if (!is_file($file)) throw new RuntimeException('Схема расписания зеркала не найдена.');
        $sql = (string)file_get_contents($file);
        if (function_exists('mir_apply_schema_sql')) {
            mir_apply_schema_sql($this->pdo, $sql, 'rita-mirror-schedule');
        } else {
            foreach (self::statements($sql) as $statement) $this->pdo->exec($statement);
        }
        self::$schemaReady[$key] = true;
    }

    private function schemaKey(): string
    {
        $driver = (string)$this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        try {
            if ($driver === 'sqlite') {
                foreach ($this->pdo->query('PRAGMA database_list')->fetchAll(PDO::FETCH_ASSOC) as $row) {
                    if (($row['name'] ?? '') !== 'main') continue;
                    $file = (string)($row['file'] ?? '');
                    return 'sqlite:' . ($file !== '' ? $file : 'memory:' . spl_object_id($this->pdo));
                }
            } else {
                return $driver . ':' . (string)$this->pdo->query('SELECT DATABASE()')->fetchColumn();
            }
        } catch (Throwable) {
        }
        return $driver . ':' . spl_object_id($this->pdo);
    }

    /** @return list<string> */
    private static function statements(string $sql): array
    {
        $sql = preg_replace('/^\s*--.*$/m', '', $sql) ?? $sql;
        return array_values(array_filter(array_map('trim', explode(';', $sql)), fn(string $s): bool => $s !== ''));
    }

    private function ensurePolicies(): void
    {
        $now = time();
        foreach (self::KINDS as $kind) {
            $s = $this->pdo->prepare('SELECT COUNT(*) FROM rita_mirror_schedule_policy WHERE kind = :k');
            $s->execute(['k' => $kind]);
            if ((int)$s->fetchColumn() > 0) continue;
            try {
                $this->pdo->prepare('INSERT INTO rita_mirror_schedule_policy (kind, interval_seconds, max_lag_seconds, max_pending, max_attempts, enabled, updated_at)
                    VALUES (:k, :i, :l, :p, :a, :e, :u)')->execute([
                    'k' => $kind, 'i' => self::DEFAULTS[$kind]['interval_seconds'], 'l' => self::DEFAULTS[$kind]['max_lag_seconds'],
                    'p' => self::DEFAULTS[$kind]['max_pending'], 'a' => self::DEFAULTS[$kind]['max_attempts'],
                    'e' => self::DEFAULTS[$kind]['enabled'], 'u' => $now,
                ]);
            } catch (PDOException) {
            }
        }
    }

    public static function id(string $prefix): string
    {
        return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(5));
    }

    private function ensureSamplePolicies(): void
    {
        $now = time();
        foreach (self::KINDS as $kind) {
            $s = $this->pdo->prepare('SELECT COUNT(*) FROM rita_mirror_sample_policy WHERE kind = :k');
            $s->execute(['k' => $kind]);
            if ((int)$s->fetchColumn() > 0) continue;
            try {
                $this->pdo->prepare('INSERT INTO rita_mirror_sample_policy (kind, mode, sample_size, seed, updated_at)
                    VALUES (:k, :m, :s, :seed, :u)')->execute([
                    'k' => $kind, 'm' => self::SAMPLE_DEFAULTS['mode'], 's' => self::SAMPLE_DEFAULTS['sample_size'],
                    'seed' => self::SAMPLE_DEFAULTS['seed'], 'u' => $now,
                ]);
            } catch (PDOException) {
            }
        }
    }

    /**
     * Политика сверки с выборкой: mode auto|full|sample, размер выборки, seed.
     * Пустой seed означает hash ревизии — выборка воспроизводима и меняется вместе с набором.
     *
     * @return array{kind:string,mode:string,sample_size:int,seed:string,updated_at:int}
     */
    public function samplingPolicy(string $kind = 'verify'): array
    {
        if (!in_array($kind, self::KINDS, true)) throw new InvalidArgumentException('Неизвестный вид задания расписания.');
        $s = $this->pdo->prepare('SELECT * FROM rita_mirror_sample_policy WHERE kind = :k');
        $s->execute(['k' => $kind]);
        $r = $s->fetch(PDO::FETCH_ASSOC) ?: self::SAMPLE_DEFAULTS + ['kind' => $kind, 'updated_at' => 0];
        $mode = in_array((string)($r['mode'] ?? ''), ['auto', 'full', 'sample'], true) ? (string)$r['mode'] : self::SAMPLE_DEFAULTS['mode'];
        return [
            'kind' => $kind,
            'mode' => $mode,
            'sample_size' => max(1, (int)($r['sample_size'] ?? self::SAMPLE_DEFAULTS['sample_size'])),
            'seed' => (string)($r['seed'] ?? ''),
            'updated_at' => (int)($r['updated_at'] ?? 0),
        ];
    }

    /** Изменить политику сверки с выборкой. Принимает mode, sample_size, seed. */
    public function configureSampling(string $kind, array $in, ?int $now = null): array
    {
        $p = $this->samplingPolicy($kind);
        foreach ($in as $key => $value) {
            if (!array_key_exists($key, self::SAMPLE_DEFAULTS)) throw new InvalidArgumentException('Неизвестный параметр выборки: ' . (string)$key);
            $p[$key] = match ($key) {
                'mode' => in_array((string)$value, ['auto', 'full', 'sample'], true) ? (string)$value : throw new InvalidArgumentException('Режим: auto, full или sample.'),
                'sample_size' => max(1, (int)$value),
                'seed' => mb_substr(trim((string)$value), 0, 128),
            };
        }
        $p['updated_at'] = $now ?? time();
        $this->pdo->prepare('REPLACE INTO rita_mirror_sample_policy (kind, mode, sample_size, seed, updated_at)
            VALUES (:k, :m, :s, :seed, :u)')->execute([
            'k' => $kind, 'm' => $p['mode'], 's' => $p['sample_size'], 'seed' => $p['seed'], 'u' => $p['updated_at'],
        ]);
        return $this->samplingPolicy($kind);
    }

    /** Опции для RitaMirrorSampledVerify, собранные из политики. */
    public function verifyOptions(?string $kind = 'verify'): array
    {
        $p = $this->samplingPolicy($kind ?? 'verify');
        return ['mode' => $p['mode'], 'sampleSize' => $p['sample_size'], 'seed' => $p['seed']];
    }

    /** @return array{kind:string,interval_seconds:int,max_lag_seconds:int,max_pending:int,max_attempts:int,enabled:bool,updated_at:int} */
    public function policy(string $kind): array
    {
        if (!in_array($kind, self::KINDS, true)) throw new InvalidArgumentException('Неизвестный вид задания расписания.');
        $s = $this->pdo->prepare('SELECT * FROM rita_mirror_schedule_policy WHERE kind = :k');
        $s->execute(['k' => $kind]);
        $r = $s->fetch(PDO::FETCH_ASSOC) ?: self::DEFAULTS[$kind] + ['kind' => $kind, 'updated_at' => 0];
        return [
            'kind' => $kind,
            'interval_seconds' => max(1, (int)$r['interval_seconds']),
            'max_lag_seconds' => max(0, (int)$r['max_lag_seconds']),
            'max_pending' => max(1, (int)$r['max_pending']),
            'max_attempts' => max(1, (int)$r['max_attempts']),
            'enabled' => (bool)(int)$r['enabled'],
            'updated_at' => (int)$r['updated_at'],
        ];
    }

    /** @return array<string,array> */
    public function policies(): array
    {
        $out = [];
        foreach (self::KINDS as $kind) $out[$kind] = $this->policy($kind);
        return $out;
    }

    /**
     * Изменить политику вида. Принимает interval_seconds, max_lag_seconds, max_pending,
     * max_attempts, enabled; остальные ключи отклоняются.
     */
    public function configure(string $kind, array $in, ?int $now = null): array
    {
        $p = $this->policy($kind);
        foreach ($in as $key => $value) {
            if (!array_key_exists($key, self::DEFAULTS[$kind])) throw new InvalidArgumentException('Неизвестный параметр политики: ' . (string)$key);
            $p[$key] = match ($key) {
                'enabled' => is_bool($value) ? (int)$value : (int)in_array(strtolower((string)$value), ['1', 'true', 'yes', 'on'], true),
                'interval_seconds', 'max_attempts' => max(1, (int)$value),
                'max_lag_seconds' => max(0, (int)$value),
                'max_pending' => max(1, (int)$value),
            };
        }
        $p['updated_at'] = $now ?? time();
        $this->pdo->prepare('REPLACE INTO rita_mirror_schedule_policy (kind, interval_seconds, max_lag_seconds, max_pending, max_attempts, enabled, updated_at)
            VALUES (:k, :i, :l, :p, :a, :e, :u)')->execute([
            'k' => $kind, 'i' => $p['interval_seconds'], 'l' => $p['max_lag_seconds'], 'p' => $p['max_pending'],
            'a' => $p['max_attempts'], 'e' => (int)$p['enabled'], 'u' => $p['updated_at'],
        ]);
        return $this->policy($kind);
    }

    private function state(string $key): ?string
    {
        $s = $this->pdo->prepare('SELECT v FROM rita_mirror_schedule_state WHERE k = :k');
        $s->execute(['k' => $key]);
        $v = $s->fetchColumn();
        return $v === false ? null : (string)$v;
    }

    private function setState(string $key, string $value): void
    {
        $this->pdo->prepare('REPLACE INTO rita_mirror_schedule_state (k, v) VALUES (:k, :v)')->execute(['k' => $key, 'v' => $value]);
    }

    /**
     * Записать наблюдение отставания. null означает «неизвестно» и не превращается в ноль.
     * Наблюдение действует LAG_TTL секунд, затем отставание считается по последнему успеху.
     */
    public function observeLag(?int $seconds, ?int $now = null, string $kind = 'replicate', bool $log = true): void
    {
        $now ??= time();
        if ($seconds !== null) $seconds = max(0, $seconds);
        $this->setState('lag_seconds', $seconds === null ? '' : (string)$seconds);
        $this->setState('lag_at', (string)$now);
        $this->setState('lag_kind', $kind);
        if (!$log) return;
        $this->pdo->prepare('INSERT INTO rita_mirror_schedule_observation (id, kind, observed_at, lag_seconds, state, reason_code)
            VALUES (:id, :k, :at, :lag, :s, :r)')->execute([
            'id' => self::id('obs'), 'k' => $kind, 'at' => $now, 'lag' => $seconds,
            's' => $seconds === null ? 'unknown' : 'observed', 'r' => null,
        ]);
    }

    /** Отставание в секундах или null, если оно неизвестно. */
    public function lagSeconds(?int $now = null): ?int
    {
        $now ??= time();
        $raw = $this->state('lag_seconds');
        $at = $this->state('lag_at');
        if ($raw !== null && $raw !== '' && $at !== null && $now - (int)$at <= self::LAG_TTL) return max(0, (int)$raw);
        $last = $this->state('last_success:replicate');
        if ($last !== null && $last !== '') return max(0, $now - (int)$last);
        return null;
    }

    public function pendingCount(?string $kind = null, ?int $now = null): int
    {
        $sql = "SELECT COUNT(*) FROM rita_mirror_schedule_job WHERE status IN ('queued', 'running')";
        $args = [];
        if ($kind !== null) { $sql .= ' AND kind = :k'; $args['k'] = $kind; }
        if ($now !== null) { $sql .= " AND (status = 'running' OR run_after <= :now)"; $args['now'] = $now; }
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return (int)$s->fetchColumn();
    }

    private function latestCreated(string $kind): ?int
    {
        $s = $this->pdo->prepare('SELECT MAX(created_at) FROM rita_mirror_schedule_job WHERE kind = :k');
        $s->execute(['k' => $kind]);
        $v = $s->fetchColumn();
        return $v === false || $v === null ? null : (int)$v;
    }

    private function job(string $id): ?array
    {
        $s = $this->pdo->prepare('SELECT * FROM rita_mirror_schedule_job WHERE id = :id');
        $s->execute(['id' => $id]);
        $r = $s->fetch(PDO::FETCH_ASSOC);
        return $r ? self::jobRow($r) : null;
    }

    private static function jobRow(array $r): array
    {
        return [
            'id' => (string)$r['id'], 'kind' => (string)$r['kind'], 'slot' => (int)$r['slot'],
            'status' => (string)$r['status'], 'attempts' => (int)$r['attempts'], 'maxAttempts' => (int)$r['max_attempts'],
            'runAfter' => (int)$r['run_after'], 'createdAt' => (int)$r['created_at'], 'updatedAt' => (int)$r['updated_at'],
            'startedAt' => $r['started_at'] === null ? null : (int)$r['started_at'],
            'finishedAt' => $r['finished_at'] === null ? null : (int)$r['finished_at'],
            'errorCode' => $r['error_code'] === null ? null : (string)$r['error_code'],
            'result' => $r['result_json'] === null ? null : json_decode((string)$r['result_json'], true),
        ];
    }

    /** Поставить назревшие задания. Возвращает, что поставлено и что отложено и почему. */
    public function tick(?int $now = null, ?int $lag = null): array
    {
        $now ??= time();
        if ($lag !== null) $this->observeLag($lag, $now);
        $reaped = $this->reapStale($now);
        $lagSeconds = $this->lagSeconds($now);
        $enqueued = [];
        $skipped = [];
        foreach (self::KINDS as $kind) {
            $p = $this->policy($kind);
            if (!$p['enabled']) { $skipped[] = ['kind' => $kind, 'reason' => 'disabled']; continue; }
            $last = $this->latestCreated($kind);
            if ($last !== null && $now - $last < $p['interval_seconds']) {
                $skipped[] = ['kind' => $kind, 'reason' => 'not-due'];
                continue;
            }
            if ($this->pendingCount($kind) >= $p['max_pending']) {
                $skipped[] = ['kind' => $kind, 'reason' => 'backlog'];
                continue;
            }
            if ($kind !== 'replicate' && $lagSeconds !== null && $lagSeconds > $p['max_lag_seconds']) {
                $skipped[] = ['kind' => $kind, 'reason' => 'lag'];
                continue;
            }
            $job = $this->enqueue($kind, $now, $p);
            if ($job['created']) $enqueued[] = $job['job'];
            else $skipped[] = ['kind' => $kind, 'reason' => 'duplicate'];
        }
        return [
            'at' => $now,
            'lagSeconds' => $lagSeconds,
            'lagKnown' => $lagSeconds !== null,
            'enqueued' => $enqueued,
            'skipped' => $skipped,
            'reaped' => $reaped,
            'pending' => array_combine(self::KINDS, array_map(fn(string $k): int => $this->pendingCount($k, $now), self::KINDS)),
        ];
    }

    private function enqueue(string $kind, int $now, array $p): array
    {
        $slot = intdiv($now, $p['interval_seconds']);
        $key = $kind . ':' . $slot;
        $s = $this->pdo->prepare('SELECT * FROM rita_mirror_schedule_job WHERE idempotency_key = :key');
        $s->execute(['key' => $key]);
        $existing = $s->fetch(PDO::FETCH_ASSOC);
        if ($existing) return ['created' => false, 'job' => self::jobRow($existing)];
        $id = self::id('mr');
        try {
            $this->pdo->prepare('INSERT INTO rita_mirror_schedule_job
                (id, kind, slot, idempotency_key, status, attempts, max_attempts, run_after, created_at, updated_at, locked_by)
                VALUES (:id, :kind, :slot, :key, :status, 0, :max, :at, :at2, :at3, NULL)')->execute([
                'id' => $id, 'kind' => $kind, 'slot' => $slot, 'key' => $key, 'status' => 'queued',
                'max' => $p['max_attempts'], 'at' => $now, 'at2' => $now, 'at3' => $now,
            ]);
        } catch (PDOException $e) {
            $s->execute(['key' => $key]);
            $existing = $s->fetch(PDO::FETCH_ASSOC);
            if ($existing) return ['created' => false, 'job' => self::jobRow($existing)];
            throw $e;
        }
        return ['created' => true, 'job' => $this->job($id)];
    }

    /** Взять одно задание; attempts увеличивается при взятии, а не при повторе. */
    public function claim(string $worker, ?int $now = null): ?array
    {
        $worker = mb_substr(trim($worker), 0, 80);
        if ($worker === '') throw new InvalidArgumentException('Нужен исполнитель.');
        $now ??= time();
        $this->reapStale($now);
        $s = $this->pdo->prepare("SELECT id FROM rita_mirror_schedule_job WHERE status = 'queued' AND run_after <= :now ORDER BY CASE WHEN kind = 'replicate' THEN 0 ELSE 1 END, run_after, created_at LIMIT 10");
        $s->execute(['now' => $now]);
        foreach ($s->fetchAll(PDO::FETCH_COLUMN) as $candidate) {
            $u = $this->pdo->prepare("UPDATE rita_mirror_schedule_job SET status = 'running', attempts = attempts + 1, started_at = :now, updated_at = :now2, locked_by = :w WHERE id = :id AND status = 'queued'");
            $u->execute(['now' => $now, 'now2' => $now, 'w' => $worker, 'id' => $candidate]);
            if ($u->rowCount() === 1) return $this->job((string)$candidate);
        }
        return null;
    }

    public function complete(string $id, array $result, ?int $now = null): array
    {
        $now ??= time();
        $job = $this->job($id);
        if ($job === null) throw new InvalidArgumentException('Нет такого задания расписания.');
        $this->pdo->prepare("UPDATE rita_mirror_schedule_job SET status = 'done', finished_at = :now, updated_at = :now2, error_code = NULL, result_json = :r, locked_by = NULL WHERE id = :id")
            ->execute(['now' => $now, 'now2' => $now, 'r' => json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'id' => $id]);
        $ok = match ($job['kind']) {
            'verify' => ($result['result'] ?? null) === 'match',
            'replicate' => in_array($result['status'] ?? null, ['complete', 'unchanged'], true),
            default => false,
        };
        if ($job['kind'] === 'verify') {
            $this->setState('last_verify_at', (string)$now);
            $this->setState('last_verify_result', self::token($result['result'] ?? null, 'unknown'));
            $this->setState('last_verify_reason', self::token($result['reasonCode'] ?? null, ''));
            if ($ok) $this->setState('last_verify_ok_at', (string)$now);
        }
        if ($ok) {
            $this->setState('last_success:' . $job['kind'], (string)$now);
            if ($job['kind'] === 'replicate') {
                // Успех — это нулевая задержка только в этот момент. Внешнее наблюдение снимаем,
                // чтобы через минуту lag рос от времени последнего успеха, а не замирал нулём.
                $this->setState('lag_seconds', '');
                $this->setState('lag_at', '');
                $this->setState('lag_kind', '');
            }
        }
        return $this->job($id);
    }

    private static function token(mixed $value, string $fallback): string
    {
        $text = is_scalar($value) ? (string)$value : '';
        $text = preg_replace('/[^A-Za-z0-9_.:-]+/', '_', $text) ?? '';
        $text = trim($text, '_');
        return $text === '' ? $fallback : substr($text, 0, 64);
    }

    /**
     * Состояние последней сверки. result: match | mismatch | unavailable | unknown | error | never.
     * attemptedAt/attemptedAgeSeconds — последняя попытка (включая ошибку), succeededAt — последний match.
     *
     * @return array{attemptedAt:?int,attemptedAgeSeconds:?int,result:string,reasonCode:?string,succeededAt:?int,succeededAgeSeconds:?int}
     */
    public function verification(?int $now = null): array
    {
        $now ??= time();
        $attempted = $this->state('last_verify_at');
        $attemptedAt = $attempted === null || $attempted === '' ? null : (int)$attempted;
        $succeeded = $this->state('last_verify_ok_at');
        $succeededAt = $succeeded === null || $succeeded === '' ? null : (int)$succeeded;
        $reason = $this->state('last_verify_reason');
        return [
            'attemptedAt' => $attemptedAt,
            'attemptedAgeSeconds' => $attemptedAt === null ? null : max(0, $now - $attemptedAt),
            'result' => $this->state('last_verify_result') ?: 'never',
            'reasonCode' => $reason === null || $reason === '' ? null : $reason,
            'succeededAt' => $succeededAt,
            'succeededAgeSeconds' => $succeededAt === null ? null : max(0, $now - $succeededAt),
        ];
    }

    /** Повтор — та же строка; после max_attempts задание окончательно failed. */
    public function fail(string $id, string $code, ?int $now = null): array
    {
        $now ??= time();
        $job = $this->job($id);
        if ($job === null) throw new InvalidArgumentException('Нет такого задания расписания.');
        $code = substr(preg_replace('/[^A-Za-z0-9_.:-]+/', '_', $code) ?? 'ERROR', 0, 64);
        if ($job['kind'] === 'verify') {
            $this->setState('last_verify_at', (string)$now);
            $this->setState('last_verify_result', 'error');
            $this->setState('last_verify_reason', $code);
        }
        $attempts = $job['attempts'];
        if ($attempts < $job['maxAttempts']) {
            $delay = min(3600, self::BACKOFF_BASE * (2 ** max(0, $attempts - 1)));
            $this->pdo->prepare("UPDATE rita_mirror_schedule_job SET status = 'queued', run_after = :ra, updated_at = :now, started_at = NULL, error_code = :c, locked_by = NULL WHERE id = :id")
                ->execute(['ra' => $now + $delay, 'now' => $now, 'c' => $code, 'id' => $id]);
            return $this->job($id);
        }
        $this->pdo->prepare("UPDATE rita_mirror_schedule_job SET status = 'failed', finished_at = :now, updated_at = :now2, error_code = :c, locked_by = NULL WHERE id = :id")
            ->execute(['now' => $now, 'now2' => $now, 'c' => $code, 'id' => $id]);
        return $this->job($id);
    }

    /** Просроченные running не повторяются бесконечно: тот же fail с ограничением попыток. */
    private function reapStale(int $now): int
    {
        $s = $this->pdo->prepare("SELECT id FROM rita_mirror_schedule_job WHERE status = 'running' AND started_at IS NOT NULL AND started_at < :limit");
        $s->execute(['limit' => $now - self::LEASE_SECONDS]);
        $n = 0;
        foreach ($s->fetchAll(PDO::FETCH_COLUMN) as $id) { $this->fail((string)$id, 'LEASE_EXPIRED', $now); $n++; }
        return $n;
    }

    /** Взять и выполнить одно задание через обработчик. */
    public function runDue(callable $runner, string $worker, ?int $now = null): ?array
    {
        $now ??= time();
        $job = $this->claim($worker, $now);
        if ($job === null) return null;
        try {
            $result = $runner($job, $now);
            if (!is_array($result)) $result = ['status' => 'unknown'];
            return ['job' => $this->complete($job['id'], $result, $now), 'result' => $result];
        } catch (Throwable $e) {
            return ['job' => $this->fail($job['id'], 'JOB_ERROR', $now), 'error' => get_class($e)];
        }
    }

    public function status(?int $now = null): array
    {
        $now ??= time();
        $jobs = [];
        foreach (self::KINDS as $kind) {
            $s = $this->pdo->prepare('SELECT status, COUNT(*) AS n FROM rita_mirror_schedule_job WHERE kind = :k GROUP BY status');
            $s->execute(['k' => $kind]);
            $by = [];
            foreach ($s->fetchAll(PDO::FETCH_ASSOC) as $r) $by[(string)$r['status']] = (int)$r['n'];
            $last = $this->pdo->prepare('SELECT * FROM rita_mirror_schedule_job WHERE kind = :k ORDER BY created_at DESC LIMIT 1');
            $last->execute(['k' => $kind]);
            $row = $last->fetch(PDO::FETCH_ASSOC);
            $jobs[$kind] = ['byStatus' => $by, 'pending' => $this->pendingCount($kind, $now), 'last' => $row ? self::jobRow($row) : null];
        }
        $lag = $this->lagSeconds($now);
        return [
            'at' => $now,
            'lagSeconds' => $lag,
            'lagKnown' => $lag !== null,
            'policies' => $this->policies(),
            'sampling' => ['verify' => $this->samplingPolicy('verify')],
            'jobs' => $jobs,
            'lastSuccessReplicate' => ($v = $this->state('last_success:replicate')) === null ? null : (int)$v,
            'lastSuccessVerify' => ($v = $this->state('last_success:verify')) === null ? null : (int)$v,
        ];
    }
}
