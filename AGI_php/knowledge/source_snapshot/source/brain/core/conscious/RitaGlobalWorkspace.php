<?php
declare(strict_types=1);

/**
 * Глобальное рабочее пространство сеанса (Rita/docs/82-CONSCIOUS-V2.md, D-424m; 35-CONSCIOUSNESS, раздел 3).
 *
 * Активная сцена сознания: ограниченное число коалиций (цель человека, тупик, противоречие, находка, риск
 * допущения, собственный пробел). Вес каждой коалиции считается по данным rita_order conscious.attention и
 * затухает, если она не двигалась несколько кругов. Выбор фокуса детерминирован: вес, затем вид, затем адрес.
 *
 * Класс только ведёт сцену: он не решает задач, не пишет в картину мира и не порождает реплик в чат.
 */
final class RitaGlobalWorkspace
{
    public const KINDS = ['goal_active', 'impasse_alert', 'contradiction', 'insight', 'assumption_risk', 'self_gap'];

    /** @var array<string,float>|null */
    private ?array $w = null;

    /** @param (callable(): int)|null $clock */
    public function __construct(private RitaMemory $mem, private string $session, private $clock = null)
    {
        // Часы — вызываемое или null; иначе ошибка вызова всплыла бы в середине круга, а не здесь.
        if ($clock !== null && !is_callable($clock)) throw new InvalidArgumentException('clock must be callable');
    }

    private function now(): int { return $this->clock !== null ? (int)($this->clock)() : time(); }

    /** Веса внимания: данные rita_order; значения по умолчанию — числа, не слова. */
    private function weights(): array
    {
        $gen = $this->mem->tableGen('rita_order');
        if (isset($this->w['__gen']) && $this->w['__gen'] === $gen) return $this->w;
        $w = ['human' => 3.0, 'urg' => 2.5, 'voi' => 1.5, 'nov' => 1.2, 'decay' => 0.8,
            'stale_settle' => 8.0, 'scene_size' => 7.0, 'keep_items' => 200.0, 'human_dominance' => 1.0,
            'stall_ticks' => 3.0, 'refractory' => 0.5, 'max_cost' => 8.0, 'keep_broadcasts' => 100.0,
            'subscribers' => 'eng.synth|eng.repair|solver.frame|learn|know', 'no_operator' => 'idle'];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'conscious.attention' AND version = 1 ORDER BY n") as $r) {
            $k = (string)$r['key_name'];
            if (!array_key_exists($k, $w) || !is_float($w[$k]) && !is_int($w[$k])) continue;
            $w[$k] = (float)$r['dir'];
        }
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'conscious.broadcast' AND version = 1 ORDER BY n") as $r) {
            $k = (string)$r['key_name'];
            if (array_key_exists($k, $w)) $w[$k] = in_array($k, ['subscribers', 'no_operator'], true) ? (string)$r['dir'] : (float)$r['dir'];
        }
        return $this->w = $w + ['__gen' => $gen];
    }

    private static function json(mixed $v): string
    {
        return (string)json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
    }

    private static function decode(?string $v): array
    {
        $d = $v === null || $v === '' ? null : json_decode($v, true);
        return is_array($d) ? $d : [];
    }

    /** Вес коалиции: прямой запрос человека, блокировка цели, польза шага, новизна минус затухание. */
    public function score(string $kind, float $humanPrio, array $payload, int $staleCycles): float
    {
        if (!in_array($kind, self::KINDS, true)) return 0.0;
        $w = $this->weights();
        $settle = max(1.0, $w['stale_settle']);
        $hp = max(0.0, min(1.0, $humanPrio));
        $s = $w['human'] * $hp
            + ($hp >= 1.0 ? $w['human'] * max(0.0, $w['human_dominance']) : 0.0)
            + $w['urg'] * (!empty($payload['blocks_goal']) ? 1.0 : 0.0)
            + $w['voi'] * max(0.0, min(1.0, (float)($payload['voi'] ?? 0.0)))
            + $w['nov'] * max(0.0, min(1.0, (float)($payload['novelty'] ?? 0.0)))
            - $w['decay'] * min(1.0, $staleCycles / $settle);
        // Рефрактерный период: застрявшая коалиция временно теряет вес, чтобы фокус ушёл на обходную ветвь.
        if ($staleCycles >= (int)$w['stall_ticks']) $s *= max(0.0, min(1.0, (float)$w['refractory']));
        return round(max(0.0, $s), 4);
    }

    /**
     * Поднять коалицию в сцену. Повторный вызов обновляет её, не создавая дубля и не теряя номер первого круга.
     * @param list<string> $proof адреса оснований (rita_* или rita_wm)
     */
    public function submit(string $kind, string $itemId, array $payload, array $proof = [], float $humanPrio = 0.0, int $cycle = 0): array
    {
        if (!in_array($kind, self::KINDS, true)) throw new InvalidArgumentException('unknown coalition kind');
        $id = mb_substr($itemId, 0, 80);
        if ($id === '') throw new InvalidArgumentException('empty coalition id');
        $item = $this->mem->row('SELECT * FROM rita_gw_item WHERE session_id = ? AND item_id = ?', [$this->session, $id]);
        $created = $item === null ? $cycle : (int)$item['created_cycle'];
        $stale = $item === null ? 0 : (int)$item['stale_cycles'];
        $sal = $this->score($kind, $humanPrio, $payload, $stale);
        $this->mem->exec('REPLACE INTO rita_gw_item (session_id, item_id, kind, salience, human_prio, stale_cycles, state, payload, proof, created_cycle, updated_cycle) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$this->session, $id, $kind, $sal, max(0.0, min(1.0, $humanPrio)), $stale, 'open', self::json($payload), self::json(array_values(array_map('strval', $proof))), $created, $cycle]);
        $this->prune();
        return ['item_id' => $id, 'kind' => $kind, 'salience' => $sal, 'state' => 'open'];
    }

    /** Круг сознания: неподвижные коалиции стареют и теряют вес; закрытые старше предела удаляются. */
    public function refresh(int $cycle): int
    {
        $moved = 0;
        foreach ($this->mem->rows("SELECT * FROM rita_gw_item WHERE session_id = ? AND state IN ('open', 'active') ORDER BY item_id", [$this->session]) as $it) {
            $payload = self::decode((string)$it['payload']);
            $stale = (int)$it['updated_cycle'] < $cycle ? (int)$it['stale_cycles'] + 1 : (int)$it['stale_cycles'];
            $sal = $this->score((string)$it['kind'], (float)$it['human_prio'], $payload, $stale);
            $this->mem->exec('UPDATE rita_gw_item SET stale_cycles = ?, salience = ? WHERE session_id = ? AND item_id = ?', [$stale, $sal, $this->session, (string)$it['item_id']]);
            $moved++;
        }
        return $moved;
    }

    /** Активная сцена: самые весомые коалиции; порядок детерминирован. */
    public function focus(int $limit = 0): array
    {
        $w = $this->weights();
        $n = $limit > 0 ? $limit : max(1, (int)$w['scene_size']);
        $rows = $this->mem->rows("SELECT * FROM rita_gw_item WHERE session_id = ? AND state IN ('open', 'active') ORDER BY salience DESC, stale_cycles ASC, kind ASC, item_id ASC LIMIT " . max(1, min(50, $n)), [$this->session]);
        return array_map(static fn(array $r) => ['item_id' => (string)$r['item_id'], 'kind' => (string)$r['kind'],
            'salience' => (float)$r['salience'], 'stale_cycles' => (int)$r['stale_cycles'],
            'human_prio' => (float)$r['human_prio'], 'state' => (string)$r['state'], 'payload' => self::decode((string)$r['payload']),
            'proof' => self::decode((string)$r['proof'])], $rows);
    }

    /** Коалиции одного вида (например, все риски допущения) — для проверки, не вытесненной из сцены. */
    public function items(string $kind, int $limit = 5): array
    {
        if (!in_array($kind, self::KINDS, true)) return [];
        $rows = $this->mem->rows("SELECT * FROM rita_gw_item WHERE session_id = ? AND kind = ? AND state IN ('open', 'active') ORDER BY salience DESC, item_id ASC LIMIT " . max(1, min(50, $limit)), [$this->session, $kind]);
        return array_map(static fn(array $r) => ['item_id' => (string)$r['item_id'], 'kind' => (string)$r['kind'],
            'salience' => (float)$r['salience'], 'stale_cycles' => (int)$r['stale_cycles'],
            'human_prio' => (float)$r['human_prio'], 'state' => (string)$r['state'], 'payload' => self::decode((string)$r['payload']),
            'proof' => self::decode((string)$r['proof'])], $rows);
    }

    /** Вес коалиции по её адресу; 0 — в сцене нет. */
    public function salience(string $itemId): float
    {
        $v = $this->mem->value("SELECT salience FROM rita_gw_item WHERE session_id = ? AND item_id = ? AND state IN ('open', 'active')", [$this->session, mb_substr($itemId, 0, 80)]);
        return $v === null ? 0.0 : (float)$v;
    }

    /** Из названных адресов — самый весомый в сцене (равенство решает порядок списка). */
    public function bestOf(array $itemIds): ?string
    {
        $best = null; $top = 0.0;
        foreach ($itemIds as $id) {
            $s = $this->salience((string)$id);
            if ($best === null || $s > $top) { $best = (string)$id; $top = $s; }
        }
        return $top > 0.0 ? $best : null;
    }

    /** Главная коалиция круга или null: сцена пуста. */
    public function main(): ?array
    {
        return $this->focus(1)[0] ?? null;
    }

    public function resolve(string $itemId): bool
    {
        return $this->mem->exec("UPDATE rita_gw_item SET state = 'resolved', salience = 0 WHERE session_id = ? AND item_id = ?", [$this->session, $itemId]) > 0;
    }

    public function defer(string $itemId): bool
    {
        return $this->mem->exec("UPDATE rita_gw_item SET state = 'deferred' WHERE session_id = ? AND item_id = ?", [$this->session, $itemId]) > 0;
    }

    /** Предел хранимых коалиций: закрытые сверх предела уходят первыми, открытые не удаляются. */
    private function prune(): void
    {
        $keep = max(20, (int)$this->weights()['keep_items']);
        $count = (int)$this->mem->value('SELECT COUNT(*) FROM rita_gw_item WHERE session_id = ?', [$this->session]);
        if ($count <= $keep) return;
        $extra = $count - $keep;
        $this->mem->exec("DELETE FROM rita_gw_item WHERE session_id = ? AND item_id IN (SELECT item_id FROM rita_gw_item WHERE session_id = ? AND state NOT IN ('open', 'active') ORDER BY updated_cycle ASC, item_id ASC LIMIT {$extra})", [$this->session, $this->session]);
    }

    /** Состояние для панели и отчёта. */
    public function snapshot(): array
    {
        return ['session' => $this->session, 'scene_size' => (int)$this->weights()['scene_size'], 'focus' => $this->focus(),
            'open' => (int)$this->mem->value("SELECT COUNT(*) FROM rita_gw_item WHERE session_id = ? AND state = 'open'", [$this->session]),
            'resolved' => (int)$this->mem->value("SELECT COUNT(*) FROM rita_gw_item WHERE session_id = ? AND state = 'resolved'", [$this->session]),
            'broadcasts' => (int)$this->mem->value('SELECT COUNT(*) FROM rita_gw_broadcast WHERE session_id = ?', [$this->session])];
    }

    // ── Аукцион внимания и широковещание (25-CONSCIOUSNESS-V2, раздел 1.2) ────────────────────────────────────

    /** Порты-подписчики широковещания: строка rita_order conscious.broadcast subscribers. → list<string> */
    public function subscribers(): array
    {
        $raw = (string)($this->weights()['subscribers'] ?? '');
        return array_values(array_filter(array_map('trim', preg_split('/[|,]+/', $raw) ?: []), static fn(string $s): bool => $s !== ''));
    }

    /** Строгий разбор заявок специалистов: только готовые операторы по известной коалиции с ценой в тактах. */
    private static function bids(array $bids): array
    {
        $out = [];
        foreach ($bids as $b) {
            if (!is_array($b) || ($b['ready'] ?? true) === false) continue;
            $id = mb_substr((string)($b['item_id'] ?? ''), 0, 80);
            $op = mb_substr((string)($b['operator'] ?? ''), 0, 60);
            if ($id === '' || $op === '') continue;
            $out[] = ['item_id' => $id, 'module' => mb_substr((string)($b['module'] ?? ''), 0, 40),
                'operator' => $op, 'cost' => max(0, (int)($b['cost'] ?? 0))];
        }
        return $out;
    }

    /**
     * Аукцион внимания круга: победившая коалиция широковещается подписанным портам, каждый отвечает, есть ли у него
     * готовый оператор продвижения и во сколько тактов он обойдётся. Выбирается самый дешёвый готовый оператор в
     * пределах conscious.broadcast max_cost; заявки сверх предела и чужие коалиции не участвуют.
     */
    public function auction(int $cycle, array $bids = [], ?RitaPorts $ports = null): array
    {
        $w = $this->weights();
        $winner = $this->focus(1)[0] ?? null;
        $pool = self::bids($bids);
        $heard = [];
        if ($ports !== null) {
            foreach ($this->subscribers() as $name) {
                try { $port = $ports->port($name); } catch (InvalidArgumentException $e) { $heard[] = ['port' => $name, 'status' => 'absent']; continue; }
                if (!method_exists($port, 'gwBid')) { $heard[] = ['port' => $name, 'status' => 'listening']; continue; }
                try { $b = $port->gwBid($winner); } catch (Throwable $e) { $heard[] = ['port' => $name, 'status' => 'error']; continue; }
                $pool = array_merge($pool, self::bids(is_array($b) ? [$b] : []));
                $heard[] = ['port' => $name, 'status' => is_array($b) ? 'bid' : 'no_bid'];
            }
        }
        $chosen = null;
        if ($winner !== null) {
            $max = max(0, (int)$w['max_cost']);
            $fit = array_values(array_filter($pool, static fn(array $b): bool => $b['item_id'] === (string)$winner['item_id'] && $b['cost'] <= $max));
            usort($fit, static fn(array $a, array $b): int => $a['cost'] <=> $b['cost'] ?: strcmp($a['module'], $b['module']) ?: strcmp($a['operator'], $b['operator']));
            $chosen = $fit[0] ?? null;
        }
        $result = ['cycle' => $cycle,
            'winner' => $winner === null ? null : ['item_id' => $winner['item_id'], 'kind' => $winner['kind'], 'salience' => $winner['salience']],
            'module' => $chosen['module'] ?? '', 'operator' => $chosen['operator'] ?? (string)$w['no_operator'],
            'cost' => $chosen['cost'] ?? 0, 'bids' => $pool, 'heard' => $heard];
        if ($winner !== null) $this->rememberBroadcast($result, $winner);
        return $result;
    }

    /** Разослать фокус круга: аукцион + доставка подписчикам, у которых есть приём широковещания. */
    public function broadcast(int $cycle, array $bids = [], ?RitaPorts $ports = null): ?array
    {
        $r = $this->auction($cycle, $bids, $ports);
        if ($r['winner'] === null) return null;
        $r['delivered'] = [];
        if ($ports !== null) {
            foreach ($r['heard'] as $h) {
                if (($h['status'] ?? '') !== 'listening') continue;
                try {
                    $port = $ports->port((string)$h['port']);
                    if (!method_exists($port, 'gwAccept')) continue;
                    $port->gwAccept($r);
                    $r['delivered'][] = (string)$h['port'];
                } catch (Throwable $e) {
                    $r['delivery_error'] = get_class($e);
                }
            }
        }
        return $r;
    }

    /** Последние журналы широковещания сеанса: что было в фокусе и какой оператор выбран. */
    public function lastBroadcast(int $limit = 10): array
    {
        $rows = $this->mem->rows('SELECT * FROM rita_gw_broadcast WHERE session_id = ? ORDER BY cycle_no DESC, item_id ASC LIMIT ' . max(1, min(100, $limit)), [$this->session]);
        return array_map(static fn(array $r): array => ['cycle' => (int)$r['cycle_no'], 'item_id' => (string)$r['item_id'],
            'kind' => (string)$r['kind'], 'salience' => (float)$r['salience'], 'module' => (string)$r['module'],
            'operator' => (string)$r['operator'], 'cost' => (int)$r['cost_ticks'],
            'bids' => self::decode((string)$r['bids']), 'heard' => self::decode((string)$r['heard'])], $rows);
    }

    private function rememberBroadcast(array $r, array $winner): void
    {
        $this->mem->exec('REPLACE INTO rita_gw_broadcast (session_id, cycle_no, item_id, kind, salience, module, operator, cost_ticks, bids, heard, payload, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$this->session, $r['cycle'], (string)$winner['item_id'], (string)$winner['kind'], (float)$winner['salience'],
             (string)$r['module'], (string)$r['operator'], (int)$r['cost'], self::json($r['bids']), self::json($r['heard']),
             self::json($winner['payload'] ?? []), $this->now()]);
        $keep = max(10, (int)$this->weights()['keep_broadcasts']);
        $this->mem->exec('DELETE FROM rita_gw_broadcast WHERE session_id = ? AND cycle_no <= ?', [$this->session, $r['cycle'] - $keep]);
    }
}
