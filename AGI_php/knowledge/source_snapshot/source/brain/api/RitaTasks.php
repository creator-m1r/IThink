<?php
declare(strict_types=1);

/**
 * Задачи автономной работы Риты на сервере (D-33, docs/ai-cad/autonomous/16-RITA.md, «Автономная работа»): человек
 * ставит задачу на сайте голосом или текстом, Рита работает сама, всё — деревом хода в базе. Сервер ничего не строит:
 * задачи исполняют исполнители — страница (приложение или сайт) и Rita/tools/worker.mjs (Node, часами) — тем же ядром
 * JavaScript (Rita/js/rita-auto.mjs), которое пишет узлы сюда. Тот же смысл у оболочки приложения
 * (ai-cad-desktop/shell/rita-tasks.mjs, /__rita/tasks): один клиент createHttpTaskStore для обоих.
 *
 *   create(uid, in)            — новая задача { text, limits, project } → в очереди
 *   list(uid, status, limit)   — задачи человека (администратор с all — все)
 *   get(uid, id, admin, nodes) — задача и дерево хода (nodes: all, notes — только заметки, none)
 *   update(uid, id, in)        — пауза / продолжение / остановка (status), состояние и итог от исполнителя
 *   addNodes(uid, id, nodes)   — узлы дерева от исполнителя
 *   claim(uid, executor, all)  — исполнителю: своя начатая задача (после перезапуска) или первая в очереди
 */
final class RitaTasks
{
    private const STATUSES = ['queued', 'running', 'paused', 'waiting', 'done', 'failed', 'stopped'];
    private const KINDS = ['intake', 'variant', 'idea', 'question', 'result', 'note'];
    private const MAX_NODES = 5000;

    public function __construct(private PDO $pdo) {}

    private static function bad(string $msg, int $status = 422): never { throw new MirProblem($status, $status === 404 ? 'NOT_FOUND' : 'VALIDATION_ERROR', $msg); }
    private static function json(mixed $v): ?string { return $v === null ? null : json_encode($v, JSON_UNESCAPED_UNICODE); }
    private static function now(): string { return gmdate('Y-m-d\TH:i:s\Z'); }

    private static function task(array $r): array
    {
        $j = fn($v) => $v === null || $v === '' ? null : json_decode((string)$v, true);
        return ['id' => $r['id'], 'text' => $r['text'], 'status' => $r['status'], 'limits' => $j($r['limits_json']), 'state' => $j($r['state_json']),
            'best' => $j($r['best_json']), 'result' => $j($r['result_json']), 'at' => $r['at'], 'updatedAt' => $r['updated_at'], 'where' => $r['place'],
            'owner' => $r['owner_id'], 'project' => $r['project'], 'executor' => $r['executor']];
    }

    private function row(string $id): ?array
    {
        $s = $this->pdo->prepare('SELECT * FROM rita_task WHERE id = :id');
        $s->execute(['id' => $id]);
        $r = $s->fetch(PDO::FETCH_ASSOC);
        return $r ?: null;
    }

    /** Задача человека (администратор — любая). */
    private function mine(string $uid, string $id, bool $admin = false): array
    {
        $r = $this->row($id);
        if (!$r || (!$admin && $r['owner_id'] !== $uid)) self::bad('Нет такой задачи.', 404);
        return $r;
    }

    public function create(string $uid, array $in): array
    {
        $text = trim((string)($in['text'] ?? ''));
        if ($text === '') self::bad('Пустая задача.');
        $id = is_string($in['id'] ?? null) && preg_match('/^[A-Za-z0-9_-]{6,60}$/', $in['id']) && !$this->row($in['id']) ? $in['id'] : 'task-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4));
        $limits = is_array($in['limits'] ?? null) ? array_intersect_key($in['limits'], array_flip(['minutes', 'variants', 'patience', 'ideas'])) : [];
        $now = self::now();
        $this->pdo->prepare('INSERT INTO rita_task (id, owner_id, text, status, limits_json, state_json, best_json, result_json, at, updated_at, place, project, executor, executor_token)
            VALUES (:id, :o, :t, :s, :l, NULL, NULL, NULL, :at, :u, :p, :pr, NULL, NULL)')
            ->execute(['id' => $id, 'o' => $uid, 't' => mb_substr($text, 0, 4000), 's' => 'queued', 'l' => self::json($limits), 'at' => $now, 'u' => $now,
                'p' => 'server', 'pr' => is_string($in['project'] ?? null) ? mb_substr($in['project'], 0, 80) : null]);
        return ['task' => self::task($this->row($id))];
    }

    public function list(string $uid, ?string $status, int $limit, bool $all = false): array
    {
        $limit = max(1, min(200, $limit));
        $where = []; $args = [];
        if (!$all) { $where[] = 'owner_id = :o'; $args['o'] = $uid; }
        if ($status !== null && $status !== '') { if (!in_array($status, self::STATUSES, true)) self::bad('Неизвестный статус.'); $where[] = 'status = :s'; $args['s'] = $status; }
        $s = $this->pdo->prepare('SELECT * FROM rita_task' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY at DESC LIMIT {$limit}");
        $s->execute($args);
        return ['tasks' => array_map(fn($r) => self::task($r), $s->fetchAll(PDO::FETCH_ASSOC))];
    }

    /** nodes: all — дерево, notes — только заметки (исполнителю между вариантами), none — без узлов. */
    public function get(string $uid, string $id, bool $admin = false, string $nodes = 'all'): array
    {
        $t = $this->mine($uid, $id, $admin);
        if ($nodes === 'none') return ['task' => self::task($t), 'nodes' => []];
        $s = $this->pdo->prepare('SELECT * FROM rita_task_node WHERE task_id = :t' . ($nodes === 'notes' ? " AND kind = 'note'" : '') . ' ORDER BY seq');
        $s->execute(['t' => $id]);
        $nodes = array_map(fn($r) => ['id' => $r['id'], 'parent' => $r['parent_id'], 'at' => $r['at'], 'kind' => $r['kind'], 'title' => $r['title'],
            'status' => $r['status'], 'score' => $r['score'] === null ? null : (float)$r['score'], 'data' => $r['data_json'] === null ? null : json_decode((string)$r['data_json'], true)],
            $s->fetchAll(PDO::FETCH_ASSOC));
        return ['task' => self::task($t), 'nodes' => $nodes];
    }

    /** Человек: status (paused, queued — продолжить, stopped), limits; исполнитель: ещё state, best, result, executor. */
    public function update(string $uid, string $id, array $in, bool $admin = false): array
    {
        $row = $this->mine($uid, $id, $admin);
        $workerFields = array_intersect(['state', 'best', 'result', 'executor'], array_keys($in));
        if ($workerFields) {
            $token = is_string($in['executorToken'] ?? null) ? $in['executorToken'] : '';
            if ($token === '' || !is_string($row['executor_token'] ?? null) || !hash_equals($row['executor_token'], $token)) self::bad('Нет полномочий исполнителя.', 403);
            if (array_key_exists('executor', $in) && $in['executor'] !== null && $in['executor'] !== $row['executor']) self::bad('Нельзя сменить исполнителя.', 403);
        }
        $set = ['updated_at = :u']; $args = ['id' => $id, 'u' => self::now()];
        if (array_key_exists('status', $in)) {
            if (!in_array($in['status'], self::STATUSES, true)) self::bad('Неизвестный статус.');
            $set[] = 'status = :s'; $args['s'] = $in['status'];
        }
        foreach (['limits' => 'limits_json', 'state' => 'state_json', 'best' => 'best_json', 'result' => 'result_json'] as $k => $col) {
            if (!array_key_exists($k, $in)) continue;
            $v = self::json($in[$k]);
            if ($v !== null && strlen($v) > 4_000_000) self::bad("Слишком большое {$k}.");
            $set[] = "{$col} = :{$k}"; $args[$k] = $v;
        }
        if (array_key_exists('executor', $in)) { $set[] = 'executor = :e'; $args['e'] = $in['executor'] === null ? null : mb_substr((string)$in['executor'], 0, 80); }
        $this->pdo->prepare('UPDATE rita_task SET ' . implode(', ', $set) . ' WHERE id = :id')->execute($args);
        return ['task' => self::task($this->row($id))];
    }

    public function addNodes(string $uid, string $id, array $nodes, bool $admin = false, ?string $executorToken = null): array
    {
        $row = $this->mine($uid, $id, $admin);
        if (array_filter($nodes, static fn($node) => !is_array($node) || ($node['kind'] ?? null) !== 'note')) {
            $token = $executorToken ?? '';
            if ($token === '' || !is_string($row['executor_token'] ?? null) || !hash_equals($row['executor_token'], $token)) self::bad('Нет полномочий исполнителя.', 403);
        }
        $count = (int)$this->pdo->query('SELECT COUNT(*) FROM rita_task_node WHERE task_id = ' . $this->pdo->quote($id))->fetchColumn();
        if ($count + count($nodes) > self::MAX_NODES) self::bad('В дереве задачи слишком много узлов.');
        $ins = $this->pdo->prepare('INSERT INTO rita_task_node (id, task_id, parent_id, seq, at, kind, title, status, score, data_json) VALUES (:id, :t, :p, :q, :at, :k, :ti, :s, :sc, :d)');
        $started = !$this->pdo->inTransaction();
        if ($started) $this->pdo->beginTransaction();
        try {
            foreach ($nodes as $i => $n) {
                if (!is_array($n) || !preg_match('/^[A-Za-z0-9_-]{1,80}$/', (string)($n['id'] ?? ''))) self::bad('Узел без id.');
                if (!in_array($n['kind'] ?? '', self::KINDS, true)) self::bad('Неизвестный вид узла.');
                $data = self::json($n['data'] ?? null);
                if ($data !== null && strlen($data) > 200_000) self::bad('Слишком большой узел.');
                $ins->execute(['id' => $n['id'], 't' => $id, 'p' => is_string($n['parent'] ?? null) ? mb_substr($n['parent'], 0, 80) : null, 'q' => $count + $i + 1,
                    'at' => is_string($n['at'] ?? null) ? mb_substr($n['at'], 0, 40) : self::now(), 'k' => $n['kind'], 'ti' => mb_substr((string)($n['title'] ?? ''), 0, 500),
                    's' => mb_substr((string)($n['status'] ?? 'done'), 0, 12), 'sc' => is_numeric($n['score'] ?? null) ? (float)$n['score'] : null, 'd' => $data]);
            }
            $this->pdo->prepare('UPDATE rita_task SET updated_at = :u WHERE id = :id')->execute(['u' => self::now(), 'id' => $id]);
            if ($started) $this->pdo->commit();
        } catch (Throwable $e) {
            if ($started && $this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
        return ['ok' => true, 'count' => $count + count($nodes)];
    }

    /** Исполнителю: своя начатая задача или первая в очереди (свои задачи; администратор с all — любые). */
    public function claim(string $uid, string $executor, bool $all = false): ?array
    {
        $executor = mb_substr(trim($executor), 0, 80);
        if ($executor === '') self::bad('Нужен executor.');
        $own = $all ? '' : ' AND owner_id = :o';
        $args = $all ? [] : ['o' => $uid];
        $s = $this->pdo->prepare("SELECT * FROM rita_task WHERE status = 'running' AND executor = :e{$own} ORDER BY at LIMIT 1");
        $s->execute(['e' => $executor] + $args);
        $r = $s->fetch(PDO::FETCH_ASSOC);
        if (!$r) {
            $s = $this->pdo->prepare("SELECT * FROM rita_task WHERE status = 'queued'{$own} ORDER BY at LIMIT 1");
            $s->execute($args);
            $r = $s->fetch(PDO::FETCH_ASSOC);
            if (!$r) return null;
            $token = bin2hex(random_bytes(32));
            // Взять — только если её не взял другой исполнитель между выборкой и записью.
            $u = $this->pdo->prepare("UPDATE rita_task SET status = 'running', executor = :e, executor_token = :token, updated_at = :u WHERE id = :id AND status = 'queued'");
            $u->execute(['e' => $executor, 'token' => $token, 'u' => self::now(), 'id' => $r['id']]);
            if ($u->rowCount() !== 1) return null;
            $r['executor_token'] = $token;
        } elseif (!is_string($r['executor_token'] ?? null) || $r['executor_token'] === '') {
            $token = bin2hex(random_bytes(32));
            $this->pdo->prepare('UPDATE rita_task SET executor_token = :token, updated_at = :u WHERE id = :id AND status = :status AND executor = :e')
                ->execute(['token' => $token, 'u' => self::now(), 'id' => $r['id'], 'status' => 'running', 'e' => $executor]);
            $r['executor_token'] = $token;
        }
        return ['task' => self::task($this->row($r['id'])), 'executorToken' => $r['executor_token']];
    }
}
