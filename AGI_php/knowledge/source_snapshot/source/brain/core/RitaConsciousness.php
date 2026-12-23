<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaHeart.php';

/**
 * Слой сознания (35-CONSCIOUSNESS): активный сеанс владельца — запуск, пауза, остановка, состояние по запросу,
 * задачи человека. Сам слой не бьётся и не решает: такт и действие — сердце (RitaHeart), принятие решений — ядро
 * (RitaCore). Сознание создаёт их, проверяет владельца и отдаёт человеку ход работы. Реплик в чат не создаёт.
 */
final class RitaConsciousness
{
    public readonly RitaHeart $heart;
    public readonly RitaCore $core;

    /**
     * @param (callable(): int)|null $clock
     * @param (callable(string, string): array)|null $think шаг «мышление» задачи: текст и внутренний разговор → ответ RitaThink
     */
    public function __construct(private RitaMemory $mem, private $clock = null, $think = null)
    {
        $this->heart = new RitaHeart($mem, $clock, $think);
        $this->core = $this->heart->core;
    }

    private function now(): int { return $this->clock !== null ? (int)($this->clock)() : time(); }
    private static function json(array $value): string { return (string)json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR); }

    /** Последнее основание RitaThink в рабочей памяти сеанса; это наблюдение, не новое знание. */
    private function focus(string $id): ?array
    {
        $row = $this->mem->row("SELECT turn, body FROM rita_wm WHERE session = ? AND kind = 'basis' AND id = 'basis' ORDER BY turn DESC LIMIT 1", [$id]);
        if ($row === null) return null;
        $basis = json_decode((string)$row['body'], true);
        if (!is_array($basis)) return ['turn' => (int)$row['turn'], 'status' => 'unknown', 'reason' => 'invalid_basis'];
        $claims = [];
        foreach ((array)($basis['claims'] ?? []) as $claim) {
            if (!is_array($claim)) continue;
            $claims[] = ['kind' => (string)($claim['kind'] ?? ''), 'status' => (string)($claim['status'] ?? 'unknown'),
                'proof' => array_values(array_filter((array)($claim['proof'] ?? []), 'is_string'))];
        }
        $question = (string)($basis['q'] ?? '');
        $latestTurn = (int)$this->mem->value('SELECT COALESCE(MAX(turn), 0) FROM rita_episode WHERE session = ?', [$id]);
        return ['turn' => (int)($basis['turn'] ?? $row['turn']), 'question_ref' => "rita_wm:{$id}|basis#" . (int)($basis['turn'] ?? $row['turn']),
            'question_digest' => hash('sha256', $question), 'question_digest_scope' => 'basis_prefix_300',
            'latest_episode_turn' => $latestTurn, 'current' => (int)($basis['turn'] ?? $row['turn']) === $latestTurn,
            'query' => (string)($basis['query'] ?? ''), 'move' => (string)($basis['move'] ?? ''),
            'topic' => $basis['topic'] ?? null, 'open' => array_values(array_filter((array)($basis['open'] ?? []), 'is_string')),
            'rivals' => array_values(array_filter((array)($basis['rivals'] ?? []), 'is_string')), 'claims' => $claims,
            'statuses' => array_values(array_filter((array)($basis['statuses'] ?? []), 'is_string')),
            'source' => "rita_wm:{$id}|basis#" . (int)($basis['turn'] ?? $row['turn'])];
    }

    private static function validate(string $id, string $owner): void
    {
        if (!preg_match('/^[A-Za-z0-9_-]{1,40}$/D', $id)) throw new InvalidArgumentException('Недопустимый сеанс.');
        if ($owner === '' || mb_strlen($owner) > 160) throw new InvalidArgumentException('Нужен владелец сеанса.');
    }

    private function owned(string $id, string $owner): array
    {
        self::validate($id, $owner);
        $row = $this->mem->row('SELECT * FROM rita_conscious_session WHERE id = ? AND owner_id = ?', [$id, $owner]);
        if ($row === null) throw new InvalidArgumentException('Сеанс сознания не найден.');
        return $row;
    }

    /** Явный запуск; повтор для работающего сеанса не сбрасывает очередь или счётчик. */
    public function start(string $id, string $owner): array
    {
        self::validate($id, $owner);
        $row = $this->mem->row('SELECT id, owner_id, state FROM rita_conscious_session WHERE id = ?', [$id]);
        if ($row === null) {
            // Прежние анонимные разговоры не имеют проверяемого владельца и не должны переходить новому владельцу.
            if ($this->mem->row('SELECT turn FROM rita_episode WHERE session = ? LIMIT 1', [$id]) !== null
                || $this->mem->row('SELECT id FROM rita_wm WHERE session = ? LIMIT 1', [$id]) !== null) {
                throw new InvalidArgumentException('Для сознания нужен новый разговор.');
            }
            try {
                $this->mem->exec('INSERT INTO rita_conscious_session (id, owner_id, state, updated_at) VALUES (?, ?, ?, ?)', [$id, $owner, 'running', $this->now()]);
            } catch (PDOException $e) {
                // Конкурентный запуск: принимается только запись того же владельца.
                $row = $this->mem->row('SELECT id, owner_id, state FROM rita_conscious_session WHERE id = ?', [$id]);
                if ($row === null) throw $e;
            }
        }
        if ($row !== null) {
            if ($row['owner_id'] !== $owner) throw new InvalidArgumentException('Сеанс сознания недоступен.');
            if ($row['state'] === 'paused') throw new InvalidArgumentException('Сеанс на паузе; используйте продолжение.');
            if ($row['state'] === 'stopped') {
                $n = $this->mem->exec("UPDATE rita_conscious_session SET state = 'running', next_tick = 0, updated_at = ? WHERE id = ? AND owner_id = ? AND state = 'stopped'", [$this->now(), $id, $owner]);
                if ($n !== 1) throw new InvalidArgumentException('Состояние сеанса изменилось; повторите запрос.');
            }
        }
        $this->heart->noteHuman($id);
        return $this->status($id, $owner);
    }

    public function command(string $id, string $owner, string $command): array
    {
        $row = $this->owned($id, $owner);
        $this->heart->noteHuman($id);
        $next = match ($command) {
            'pause' => 'paused', 'resume' => 'running', 'stop' => 'stopped',
            default => throw new InvalidArgumentException('Неизвестная команда сознания.'),
        };
        $state = (string)$row['state'];
        if ($state === $next) return $this->status($id, $owner);
        if (($command === 'pause' && $state !== 'running') || ($command === 'resume' && $state !== 'paused')) {
            throw new InvalidArgumentException('Команда недоступна в текущем состоянии сеанса.');
        }
        $changed = $this->mem->exec('UPDATE rita_conscious_session SET state = ?, updated_at = ?, next_tick = ? WHERE id = ? AND owner_id = ? AND state = ?',
            [$next, $this->now(), $command === 'resume' ? 0 : $this->now(), $id, $owner, $state]);
        if ($changed !== 1) throw new InvalidArgumentException('Состояние сеанса изменилось; повторите запрос.');
        return $this->status($id, $owner);
    }

    /** Доступное по запросу состояние: без текста разговоров и без выдачи чужих сеансов. */
    public function status(string $id, string $owner): array
    {
        $s = $this->owned($id, $owner);
        $cycles = $this->mem->rows('SELECT cycle_no, kind, outcome, branch_addr, evidence, created_at FROM rita_conscious_cycle WHERE session_id = ? ORDER BY cycle_no DESC LIMIT 10', [$id]);
        $candidates = $this->mem->rows("SELECT kind, target, state, evidence, created_cycle FROM rita_conscious_candidate WHERE session_id = ? AND state <> 'dismissed' ORDER BY created_cycle DESC, kind, target LIMIT 20", [$id]);
        $reviews = $this->mem->rows('SELECT review_id, state, result, created_at, finished_cycle FROM rita_conscious_review WHERE session_id = ? ORDER BY created_at DESC, review_id LIMIT 10', [$id]);
        foreach ($cycles as &$c) { $c['cycle_no'] = (int)$c['cycle_no']; $c['created_at'] = (int)$c['created_at']; $c['evidence'] = json_decode((string)$c['evidence'], true); }
        unset($c);
        foreach ($candidates as &$c) { $c['created_cycle'] = (int)$c['created_cycle']; $c['evidence'] = json_decode((string)$c['evidence'], true); }
        unset($c);
        foreach ($reviews as &$review) { $review['created_at'] = (int)$review['created_at']; $review['finished_cycle'] = $review['finished_cycle'] === null ? null : (int)$review['finished_cycle']; $review['result'] = $review['result'] === null ? null : json_decode((string)$review['result'], true); }
        unset($review);
        $goals = $this->core->list($id);
        return ['format' => 'rita-consciousness/1', 'session' => $id, 'state' => $s['state'], 'cycles' => (int)$s['cycle_no'],
            'goal_count' => (int)$this->mem->value("SELECT COUNT(*) FROM rita_conscious_goal WHERE session_id = ? AND state = 'active'", [$id]), 'goals' => $goals,
            'next_tick' => (int)$s['next_tick'], 'worker_online' => $this->heart->workerOnline(),
            'candidate_count' => (int)$this->mem->value("SELECT COUNT(*) FROM rita_conscious_candidate WHERE session_id = ? AND state <> 'dismissed'", [$id]),
            'last_result' => $s['last_result'] === null ? null : json_decode((string)$s['last_result'], true), 'focus' => $this->focus($id), 'recent_cycles' => $cycles, 'candidates' => $candidates, 'reviews' => $reviews,
            'pulse' => $this->heart->pulseState($id),
            'conscious2' => $this->v2Status($id)];
    }

    /**
     * Взвесить самостоятельное проектное решение (D-424m, Rita/docs/82-CONSCIOUS-V2.md): уровень полномочий A0…A4,
     * действие (стоп, спросить, опыт, действовать), ожидаемая потеря и запись в журнал с условием пересмотра.
     * @param array{point?: string, project?: string, safety?: bool, touches_external?: bool, reversibility?: string,
     *   norm?: string, outcomes?: list<array{p: float, loss: float}>, chosen?: mixed, rejected?: list<mixed>,
     *   grounds?: list<string>, assumptions?: list<string>, invalidation?: list<array{param: string, op: string, value: mixed}>} $decision
     */
    public function weighDecision(string $id, string $owner, array $decision): array
    {
        $this->owned($id, $owner);
        $this->heart->noteHuman($id);
        $authority = new RitaDecisionAuthority($this->mem, $id, $this->clock);
        $choice = $authority->choose($decision);
        $seq = $authority->record($decision, $choice, (array)($decision['grounds'] ?? []), (array)($decision['assumptions'] ?? []),
            (array)($decision['invalidation'] ?? []), (string)($decision['project'] ?? ''));
        return ['seq' => $seq] + $choice;
    }

    /** Понимание инженерного задания (порт eng.spec): область, название и величины. Сеанс не нужен. */
    public function understandSpec(string $text): array
    {
        return (array)(new RitaPorts($this->mem))->port('eng.spec')->call(['text' => $text]);
    }

    /** Сознание 2.0 для панели: активная сцена, открытые подцели, калибровка и последние решения. */
    private function v2Status(string $id): array
    {
        try {
            $ws = new RitaGlobalWorkspace($this->mem, $id, $this->clock);
            $imp = new RitaImpasseResolver($this->mem, $this->clock);
            $cal = new RitaSelfCalibration($this->mem, $this->clock);
            $da = new RitaDecisionAuthority($this->mem, $id, $this->clock);
            $meta = new RitaMetaProject($this->mem, $id, $this->clock);
            $lab = new RitaLabDirector($this->mem, $this->clock);
            return ['focus' => array_map(static fn(array $f) => ['kind' => $f['kind'], 'ref' => $f['item_id'], 'weight' => $f['salience']], $ws->focus()),
                'open_subgoals' => $imp->open($id, 10), 'recipes' => $imp->recipes(10), 'reliability' => $cal->all(10), 'decisions' => $da->recent(5),
                'experiments' => $lab->recent($id, 10), 'watch' => $meta->open(10),
                'broadcasts' => $ws->lastBroadcast(5),
                'self_model' => (new RitaSelfModel($this->mem, $this->clock))->summary()];
        } catch (Throwable $e) {
            return ['error' => get_class($e)];
        }
    }

    /** Поставить сравнение представленных отчётов; их происхождение не подтверждается этим действием. */
    public function submitComparison(string $id, string $owner, array $baseline, array $candidate): array
    {
        $this->owned($id, $owner);
        $this->heart->noteHuman($id);
        if (strlen(self::json([$baseline, $candidate])) > 240000) throw new InvalidArgumentException('Отчёты слишком большие.');
        $quality = (new RitaPorts($this->mem))->port('quality');
        $a = self::json($quality->prepare($baseline)); $b = self::json($quality->prepare($candidate));
        if (strlen($a) > 60000 || strlen($b) > 60000) throw new InvalidArgumentException('Отчёт слишком большой.');
        $reviewId = substr(hash('sha256', $a . "\0" . $b), 0, 32);
        if ($this->mem->pdo->inTransaction()) throw new LogicException('Постановке сравнения нужна собственная транзакция.');
        $this->mem->pdo->beginTransaction();
        try {
            // Первая запись блокирует сеанс до проверки лимитов и исключает двойную постановку разными запросами.
            $this->mem->exec('UPDATE rita_conscious_session SET updated_at = ? WHERE id = ? AND owner_id = ?', [$this->now(), $id, $owner]);
            $session = $this->owned($id, $owner);
            if ($session['state'] === 'stopped') throw new InvalidArgumentException('Сеанс остановлен.');
            $existing = $this->mem->row('SELECT state FROM rita_conscious_review WHERE session_id = ? AND review_id = ?', [$id, $reviewId]);
            if ($existing === null) {
                $total = (int)$this->mem->value('SELECT COUNT(*) FROM rita_conscious_review WHERE session_id = ?', [$id]);
                $pending = (int)$this->mem->value("SELECT COUNT(*) FROM rita_conscious_review WHERE session_id = ? AND state = 'pending'", [$id]);
                if ($total >= 200 || $pending >= 10) throw new InvalidArgumentException('Достигнут предел сравнений сеанса.');
                $this->mem->exec('INSERT INTO rita_conscious_review (session_id, review_id, state, baseline, candidate, created_at) VALUES (?, ?, ?, ?, ?, ?)',
                    [$id, $reviewId, 'pending', $a, $b, $this->now()]);
                $this->mem->exec("UPDATE rita_conscious_session SET next_tick = 0 WHERE id = ? AND owner_id = ? AND state = 'running'", [$id, $owner]);
            }
            $this->mem->pdo->commit();
        } catch (Throwable $e) {
            if ($this->mem->pdo->inTransaction()) $this->mem->pdo->rollBack();
            throw $e;
        }
        return ['review_id' => $reviewId, 'status' => $this->status($id, $owner)];
    }

    /** Задача человека: план шагов сразу, исполнение — кругами сознания без дальнейшего участия человека. */
    public function addGoal(string $id, string $owner, string $text): array
    {
        $row = $this->owned($id, $owner);
        if ($row['state'] === 'stopped') throw new InvalidArgumentException('Сеанс остановлен; запустите его, чтобы поставить задачу.');
        $this->heart->noteHuman($id);
        $goal = $this->core->accept($id, $text);
        $this->mem->exec("UPDATE rita_conscious_session SET next_tick = 0 WHERE id = ? AND owner_id = ? AND state = 'running'", [$id, $owner]);
        return ['goal' => $goal, 'status' => $this->status($id, $owner)];
    }

    public function cancelGoal(string $id, string $owner, int $goal): array
    {
        $this->owned($id, $owner);
        $this->heart->noteHuman($id);
        $this->core->cancel($id, $goal);
        return $this->status($id, $owner);
    }

    /** Ответ на вопрос человека о его задачах. */
    public function goalReport(string $id, string $owner): string
    {
        $this->owned($id, $owner);
        $this->heart->noteHuman($id);
        return $this->core->report($id);
    }

    /** Человек убирает рассмотренный пункт; запись остаётся в локальной истории. */
    public function dismiss(string $id, string $owner, string $kind, string $target): array
    {
        $this->owned($id, $owner);
        $this->heart->noteHuman($id);
        if (!in_array($kind, ['episode', 'knowledge_gap'], true) || $target === '' || mb_strlen($target) > 160) throw new InvalidArgumentException('Недопустимый кандидат.');
        $row = $this->mem->row('SELECT state FROM rita_conscious_candidate WHERE session_id = ? AND kind = ? AND target = ?', [$id, $kind, $target]);
        if ($row === null) throw new InvalidArgumentException('Кандидат не найден.');
        if ($row['state'] !== 'dismissed') {
            $this->mem->exec("UPDATE rita_conscious_candidate SET state = 'dismissed' WHERE session_id = ? AND kind = ? AND target = ?", [$id, $kind, $target]);
            $this->mem->exec("UPDATE rita_conscious_session SET next_tick = 0 WHERE id = ? AND owner_id = ? AND state = 'running'", [$id, $owner]);
        }
        return $this->status($id, $owner);
    }

    public function heartbeat(string $worker): void { $this->heart->heartbeat($worker); }

    public function retireWorker(string $worker): void { $this->heart->retireWorker($worker); }

    /** Одно пробуждение исполнителя — удары сердца всех готовых сеансов. */
    public function runReady(): int { return $this->heart->runReady(); }

    /** Один удар сердца своего сеанса; null — ещё рано, пауза или остановка. Чужой сеанс — ошибка. */
    public function tick(string $id, string $owner): ?array
    {
        self::validate($id, $owner);
        $r = $this->heart->beat($id, $owner);
        if ($r === null) $this->owned($id, $owner);
        return $r;
    }
}
