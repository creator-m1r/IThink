<?php
declare(strict_types=1);

/**
 * Надсмысл проекта (Rita/docs/82-CONSCIOUS-V2.md, D-425m; Rita/ai-engineer/24-MIND-UPGRADE-ARCHITECTURE.md, раздел 6).
 *
 * Смотрит на весь ход работы сеанса, а не на одну связь: застревание (круги без продвижения), зацикливание ремонта
 * (одна подцель набирает попытки), болтанка (один предмет, разные виды тупика; и цикл выбранных значений в журнале
 * решений), глубина допущений (длинная цепочка решений на допущениях без опоры на требование человека), застой
 * допущений и завал открытых подцелей. Находка — строка rita_project_watch; она не удаляется, а закрывается, когда условие исчезло.
 *
 * Класс только читает следы сеанса и пишет свои находки; ход выбирает ядро, картину мира он не меняет.
 */
final class RitaMetaProject
{
    private ?array $t = null;

    public function __construct(private RitaMemory $mem, private string $session, private $clock = null)
    {
        if ($clock !== null && !is_callable($clock)) throw new InvalidArgumentException('clock must be callable');
    }

    private function now(): int { return $this->clock !== null ? (int)($this->clock)() : time(); }

    private function thresholds(): array
    {
        $gen = $this->mem->tableGen('rita_order');
        if (isset($this->t['__gen']) && $this->t['__gen'] === $gen) return $this->t;
        $t = ['window' => 6.0, 'stagnation_min' => 4.0, 'loop_attempts' => 3.0, 'stale_assumption' => 8.0,
            'backlog_subgoals' => 3.0, 'keep_findings' => 100.0,
            'osc_window' => 8.0, 'osc_period' => 4.0, 'chain_window' => 24.0, 'chain_depth' => 3.0,
            'human_ground' => 'rita-spec|spec:|hard:|human:|rita_spec'];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'meta.project' AND version = 1 ORDER BY n") as $r) {
            $k = (string)$r['key_name'];
            if (!array_key_exists($k, $t)) continue;
            $t[$k] = $k === 'human_ground' ? (string)$r['dir'] : (float)$r['dir'];
        }
        return $this->t = $t + ['__gen' => $gen];
    }

    private static function json(mixed $v): string
    {
        return (string)json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
    }

    /**
     * Круг наблюдения над проектом. → {findings: list<открытые находки>, new_ids: list<string>, resolved_ids: list<string>}
     */
    public function observe(int $cycle): array
    {
        $t = $this->thresholds();
        $found = [];

        // 1. Застревание: у сеанса есть активная задача, а продвижения в последних кругах нет.
        $activeGoal = (int)$this->mem->value("SELECT COUNT(*) FROM rita_conscious_goal WHERE session_id = ? AND state = 'active'", [$this->session]);
        $tail = $this->mem->rows('SELECT outcome, kind FROM rita_conscious_cycle WHERE session_id = ? ORDER BY cycle_no DESC LIMIT ' . max(1, (int)$t['window']), [$this->session]);
        $good = ['progress', 'step_done', 'goal_done', 'reflected'];
        $advanced = array_filter($tail, static fn(array $r) => in_array((string)$r['outcome'], $good, true) || (string)$r['kind'] === 'advance_goal');
        if ($activeGoal > 0 && count($tail) >= max(1, (int)$t['stagnation_min']) && $advanced === []) {
            $found[] = ['id' => 'stagnation:project', 'kind' => 'stagnation', 'subject' => 'goal', 'severity' => 'high',
                'payload' => ['cycles' => count($tail), 'window' => (int)$t['window'], 'active_goals' => $activeGoal]];
        }

        // 2. Зацикливание и болтанка ремонта: сумма попыток подцели и разные виды тупика на одном предмете.
        foreach ($this->mem->rows("SELECT subject_ref, SUM(attempts) AS attempts, COUNT(*) AS n, GROUP_CONCAT(DISTINCT impasse_kind) AS kinds
            FROM rita_subgoal WHERE session_id = ? AND state = 'open' GROUP BY subject_ref", [$this->session]) as $s) {
            $subject = (string)$s['subject_ref'];
            $kinds = array_values(array_filter(explode(',', (string)($s['kinds'] ?? ''))));
            if ((int)$s['attempts'] >= max(1, (int)$t['loop_attempts'])) {
                $found[] = ['id' => 'loop:' . $subject, 'kind' => 'repair_loop', 'subject' => $subject, 'severity' => 'high',
                    'payload' => ['attempts' => (int)$s['attempts'], 'subgoals' => (int)$s['n'], 'kinds' => $kinds]];
            }
            if (count($kinds) > 1) {
                $found[] = ['id' => 'oscillation:' . $subject, 'kind' => 'oscillation', 'subject' => $subject, 'severity' => 'high',
                    'payload' => ['kinds' => $kinds]];
            }
        }

        // 3. Застой допущений: рискованное допущение висит в сцене и не проверяется.
        foreach ($this->mem->rows("SELECT item_id, stale_cycles, payload FROM rita_gw_item WHERE session_id = ? AND kind = 'assumption_risk' AND state IN ('open', 'active')", [$this->session]) as $g) {
            if ((int)$g['stale_cycles'] >= max(1, (int)$t['stale_assumption'])) {
                $found[] = ['id' => 'stale:' . (string)$g['item_id'], 'kind' => 'stale_assumption', 'subject' => (string)$g['item_id'],
                    'severity' => 'medium', 'payload' => ['stale_cycles' => (int)$g['stale_cycles']]];
            }
        }

        // 4. Завал: слишком много открытых подцелей одновременно.
        $open = (int)$this->mem->value("SELECT COUNT(*) FROM rita_subgoal WHERE session_id = ? AND state = 'open'", [$this->session]);
        if ($open >= max(1, (int)$t['backlog_subgoals'])) {
            $found[] = ['id' => 'backlog:project', 'kind' => 'subgoal_backlog', 'subject' => 'subgoals', 'severity' => 'medium',
                'payload' => ['open' => $open]];
        }

        // 5. Болтанка ремонта по журналу решений: у одного вопроса выбранное значение ходит туда-обратно циклом длины 2…4.
        foreach ($this->oscillationFindings((int)$t['osc_window'], (int)$t['osc_period']) as $f) $found[] = $f;

        // 6. Глубина допущений: длинная цепочка решений, опирающихся друг на друга допущениями, без твёрдого требования человека.
        foreach ($this->assumptionFindings((int)$t['chain_depth'], (int)$t['chain_window']) as $f) $found[] = $f;

        // Запись находок: новые и изменившиеся обновляются, исчезнувшие закрываются, старые сверх предела уходят.
        // Какие находки уже были открыты — до записи: иначе «новая» не отличалась бы от прежней.
        $before = array_map(static fn(array $r) => (string)$r['id'], $this->mem->rows("SELECT id FROM rita_project_watch WHERE session_id = ? AND state = 'open'", [$this->session]));
        $ids = [];
        foreach ($found as $f) {
            $ids[] = $f['id'];
            $this->mem->exec('REPLACE INTO rita_project_watch (session_id, id, kind, subject, severity, payload, state, created_cycle, updated_cycle) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$this->session, $f['id'], $f['kind'], mb_substr((string)$f['subject'], 0, 160), $f['severity'], self::json($f['payload']), 'open',
                    (int)$this->mem->value('SELECT COALESCE(created_cycle, ?) FROM rita_project_watch WHERE session_id = ? AND id = ?', [$cycle, $this->session, $f['id']]) ?: $cycle, $cycle]);
        }
        $resolved = [];
        foreach ($before as $id) {
            if (in_array($id, $ids, true)) continue;
            $this->mem->exec("UPDATE rita_project_watch SET state = 'resolved', updated_cycle = ? WHERE session_id = ? AND id = ?", [$cycle, $this->session, $id]);
            $resolved[] = $id;
        }
        $keep = max(20, (int)$this->thresholds()['keep_findings']);
        $total = (int)$this->mem->value('SELECT COUNT(*) FROM rita_project_watch WHERE session_id = ?', [$this->session]);
        if ($total > $keep) {
            $extra = $total - $keep;
            $this->mem->exec("DELETE FROM rita_project_watch WHERE session_id = ? AND id IN (SELECT id FROM rita_project_watch WHERE session_id = ? AND state = 'resolved' ORDER BY updated_cycle ASC, id ASC LIMIT {$extra})", [$this->session, $this->session]);
        }
        return ['findings' => $found, 'new_ids' => array_values(array_diff($ids, $before)), 'resolved_ids' => $resolved];
    }

    /**
     * Болтанка ремонта по журналу решений: у одного вопроса выбранное значение повторяется циклом длины 2…4 дважды подряд.
     * → list<находка oscillation>
     */
    private function oscillationFindings(int $window, int $maxPeriod): array
    {
        $rows = $this->mem->rows("SELECT decision_point, chosen FROM rita_decision_log
            WHERE session_id = ? AND superseded_by = 0 ORDER BY seq DESC LIMIT 200", [$this->session]);
        $byPoint = [];
        foreach ($rows as $r) {
            $p = trim((string)$r['decision_point']);
            if ($p === '') continue;
            if (count($byPoint[$p] ?? []) < $window) $byPoint[$p][] = (string)$r['chosen'];
        }
        $out = [];
        foreach ($byPoint as $point => $newestFirst) {
            $period = self::cyclePeriod(array_reverse($newestFirst), max(2, $maxPeriod));
            if ($period === null) continue;
            $out[] = ['id' => 'oscillation:point:' . mb_substr((string)$point, 0, 90), 'kind' => 'oscillation',
                'subject' => mb_substr((string)$point, 0, 160), 'severity' => 'high',
                'payload' => ['point' => mb_substr((string)$point, 0, 160), 'period' => $period, 'values' => array_reverse($newestFirst)]];
        }
        return $out;
    }

    /** Наименьший период 2…maxPeriod, повторённый в конце ряда не меньше двух раз, при не меньше двух разных значениях в периоде. */
    private static function cyclePeriod(array $vals, int $maxPeriod): ?int
    {
        $n = count($vals);
        for ($p = 2; $p <= min($maxPeriod, intdiv($n, 2)); $p++) {
            $same = true;
            for ($i = $n - $p; $i < $n; $i++) if ($vals[$i] !== $vals[$i - $p]) { $same = false; break; }
            if (!$same) continue;
            if (count(array_unique(array_slice($vals, $n - $p))) < 2) continue;
            return $p;
        }
        return null;
    }

    /**
     * Глубина допущений: цепочка решений, опирающихся друг на друга (grounds `decision:<seq>`) и несущих допущения
     * `assumed`, длиннее `chain_depth` звеньев и без единой опоры на твёрдое требование человека (префикс human_ground).
     * → list<находка unverified_chain_depth>
     */
    private function assumptionFindings(int $chainDepth, int $limit): array
    {
        $rows = $this->mem->rows("SELECT seq, decision_point, grounds, assumptions FROM rita_decision_log
            WHERE session_id = ? AND superseded_by = 0 ORDER BY seq DESC LIMIT " . max(2, $limit), [$this->session]);
        $prefixes = array_values(array_filter(explode('|', (string)$this->thresholds()['human_ground'])));
        $deps = []; $solid = []; $uses = []; $point = [];
        foreach (array_reverse($rows) as $r) {
            $seq = (int)$r['seq'];
            $point[$seq] = (string)$r['decision_point'];
            $used = json_decode((string)$r['assumptions'], true) ?: [];
            $uses[$seq] = is_array($used) && $used !== [];
            $deps[$seq] = []; $solid[$seq] = false;
            foreach ((array)(json_decode((string)$r['grounds'], true) ?: []) as $addr) {
                $addr = (string)$addr;
                if (preg_match('/^decision:(\d+)$/', $addr, $m)) { $dep = (int)$m[1]; if ($dep !== $seq) $deps[$seq][] = $dep; continue; }
                foreach ($prefixes as $pfx) if ($pfx !== '' && str_starts_with($addr, $pfx)) { $solid[$seq] = true; break; }
            }
        }
        $depth = []; $anchor = []; $carry = [];
        $calc = function (int $s, int $guard) use (&$calc, &$depth, &$anchor, &$carry, $deps, $solid, $uses): array {
            if (isset($depth[$s])) return [$depth[$s], $anchor[$s], $carry[$s]];
            if ($guard > 32) return [1, $solid[$s] ?? false, $uses[$s] ?? false];
            $d = 1; $a = $solid[$s] ?? false; $c = $uses[$s] ?? false;
            foreach ($deps[$s] ?? [] as $dep) {
                if (!array_key_exists($dep, $deps)) continue;
                [$dd, $aa, $cc] = $calc($dep, $guard + 1);
                if ($dd + 1 > $d) $d = $dd + 1;
                $a = $a || $aa; $c = $c || $cc;
            }
            $depth[$s] = $d; $anchor[$s] = $a; $carry[$s] = $c;
            return [$d, $a, $c];
        };
        $cand = [];
        foreach (array_keys($deps) as $s) {
            $calc($s, 0);
            if ($depth[$s] > $chainDepth && !$anchor[$s] && $carry[$s]) $cand[$s] = $depth[$s];
        }
        $out = [];
        foreach ($cand as $s => $d) {
            $maximal = true;
            foreach (array_keys($cand) as $o) if ($o !== $s && in_array($s, $deps[$o] ?? [], true)) { $maximal = false; break; }
            if (!$maximal) continue;
            $out[] = ['id' => 'chain:' . $s, 'kind' => 'unverified_chain_depth', 'subject' => mb_substr((string)$point[$s], 0, 160),
                'severity' => 'high', 'payload' => ['depth' => $d, 'seq' => $s, 'chain_depth' => $chainDepth]];
        }
        return $out;
    }

    /** Открытые находки: для панели и следа круга. */
    public function open(int $limit = 10): array
    {
        return array_map(static fn(array $r) => ['id' => (string)$r['id'], 'kind' => (string)$r['kind'], 'subject' => (string)$r['subject'],
            'severity' => (string)$r['severity'], 'payload' => json_decode((string)$r['payload'], true) ?: []],
            $this->mem->rows("SELECT * FROM rita_project_watch WHERE session_id = ? AND state = 'open' ORDER BY severity DESC, updated_cycle DESC, id LIMIT " . max(1, min(100, $limit)), [$this->session]));
    }
}
