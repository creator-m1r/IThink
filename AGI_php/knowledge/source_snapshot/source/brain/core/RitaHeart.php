<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaCore.php';
require_once __DIR__ . '/../reasoning/RitaPersonMap.php';
require_once __DIR__ . '/../ports/RitaPorts.php';
require_once __DIR__ . '/conscious/RitaGlobalWorkspace.php';
require_once __DIR__ . '/conscious/RitaSelfCalibration.php';
require_once __DIR__ . '/conscious/RitaImpasseResolver.php';
require_once __DIR__ . '/conscious/RitaDecisionAuthority.php';
require_once __DIR__ . '/conscious/RitaMetaProject.php';
require_once __DIR__ . '/conscious/RitaCounterfactual.php';
require_once __DIR__ . '/conscious/RitaAnalogyEngine.php';
require_once __DIR__ . '/conscious/RitaLabDirector.php';

/**
 * Сердце Риты — такт и действие слоя сознания (35-CONSCIOUSNESS, раздел 17). Как сердце приводит в движение тело,
 * так этот модуль бьётся и приводит в действие остальные слои; что делать, решает ядро (RitaCore).
 *
 *   beat(session)  — один удар: захватить сеанс, спросить ядро, выполнить выбранное ограниченной порцией,
 *                    отдать сырой итог ядру на оценку, атомарно сохранить круг и задать пульс
 *   pulse          — четыре режима (IMMEDIATE, LAB, CONSOLIDATE, REST): работа человека — сразу, опыт лаборатории —
 *                    короткая пауза, тишина с внутренней работой — рост, пустой сеанс — покой с замедлением
 *   runReady       — одно пробуждение исполнителя: удары всех готовых сеансов; ошибка одного не останавливает других
 *   heartbeat      — исполнитель на связи (виден в панели)
 *
 * Каждый удар — не больше EVALS вычислений формулы; курсор незавершённой работы сохраняется в той же транзакции,
 * поэтому долгий перебор идёт много ударов, переживает перезапуск и не задерживает ответы человеку.
 */
final class RitaHeart
{
    public const EVALS = 400;
    public const REST = 5;
    /** Четыре режима пульса (25-CONSCIOUSNESS-V2, раздел 2): коды, не слова. */
    public const PULSE_IMMEDIATE = 'IMMEDIATE';
    public const PULSE_LAB = 'LAB';
    public const PULSE_CONSOLIDATE = 'CONSOLIDATE';
    public const PULSE_REST = 'REST';
    private const KEEP_CYCLES = 500;
    private const MAX_CANDIDATES = 1000;
    private const WORKER_TTL = 30;
    private const REVIEW_INTERVAL = 300;
    private const SOLVE_SAMPLES = 4001;
    private const TABLE_POINTS = 401;
    private const GRID_LIMIT = 20000;

    public readonly RitaCore $core;

    /** Сознание 2.0: сцена внимания, калибровка и подцели — на сеанс удара (создаются лениво). */
    private ?RitaGlobalWorkspace $ws = null;
    private ?RitaSelfCalibration $cal = null;
    private ?RitaImpasseResolver $imp = null;
    private ?RitaMetaProject $meta = null;
    private ?RitaCounterfactual $cf = null;
    private ?RitaAnalogyEngine $analogy = null;
    private ?string $v2Session = null;
    private ?array $v2Guard = null;
    private ?array $pulseW = null;
    private ?RitaPorts $ports = null;

    /**
     * @param (callable(): int)|null $clock
     * @param (callable(string, string): array)|null $think шаг «мышление»: текст и внутренний разговор → ответ RitaThink
     */
    public function __construct(private RitaMemory $mem, private $clock = null, private $think = null)
    {
        $this->core = new RitaCore($mem, $clock);
    }

    private function now(): int { return $this->clock !== null ? (int)($this->clock)() : time(); }
    private function math(array $in): mixed { return ($this->ports ??= new RitaPorts($this->mem))->port('math')->call($in); }
    private static function json(mixed $v): string { return (string)json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR); }
    private static function decode(?string $v): mixed { return $v === null || $v === '' ? null : json_decode($v, true, 512, JSON_THROW_ON_ERROR); }

    /** Один атомарный такт внешнего исполнителя; долгую работу не смешивает с расписанием сознания. */
    public function engineeringBeat(callable $operation): mixed
    {
        return $operation();
    }

    // ── Исполнитель ─────────────────────────────────────────────────────────────────────────────────────────────

    public function heartbeat(string $worker): void
    {
        if (!preg_match('/^[A-Za-z0-9_-]{1,80}$/D', $worker)) throw new InvalidArgumentException('Недопустимый исполнитель.');
        $this->mem->exec('REPLACE INTO rita_conscious_worker (id, heartbeat) VALUES (?, ?)', [$worker, $this->now()]);
        $this->mem->exec('DELETE FROM rita_conscious_worker WHERE heartbeat < ?', [$this->now() - self::WORKER_TTL * 4]);
    }

    public function retireWorker(string $worker): void
    {
        $this->mem->exec('DELETE FROM rita_conscious_worker WHERE id = ?', [$worker]);
    }

    public function workerOnline(): bool
    {
        return (int)$this->mem->value('SELECT COUNT(*) FROM rita_conscious_worker WHERE heartbeat >= ?', [$this->now() - self::WORKER_TTL]) > 0;
    }

    /** Одно пробуждение исполнителя: удары не больше 20 готовых сеансов. → число состоявшихся ударов. */
    public function runReady(): int
    {
        $rows = $this->mem->rows("SELECT id, owner_id FROM rita_conscious_session WHERE state = 'running' AND next_tick <= ? ORDER BY next_tick, id LIMIT 20", [$this->now()]);
        $n = 0;
        foreach ($rows as $r) {
            try {
                if ($this->beat((string)$r['id'], (string)$r['owner_id']) !== null) $n++;
            } catch (Throwable $e) {
                // Ошибка одного сеанса не блокирует остальные; попытка не стала кругом, повтор — после паузы.
                $now = $this->now();
                $this->mem->exec("UPDATE rita_conscious_session SET last_result = ?, next_tick = ?, updated_at = ? WHERE id = ? AND owner_id = ? AND state = 'running'",
                    [self::json(['outcome' => 'failed', 'reason' => 'cycle_failed', 'error_type' => get_class($e)]), $now + 30, $now, $r['id'], $r['owner_id']]);
            }
        }
        return $n;
    }

    // ── Удар ────────────────────────────────────────────────────────────────────────────────────────────────────

    /** Один удар сердца — один круг; конкурентные исполнители не могут зафиксировать один номер дважды. */
    public function beat(string $id, string $owner): ?array
    {
        if ($this->mem->pdo->inTransaction()) throw new LogicException('Кругу нужна собственная транзакция.');
        $this->mem->pdo->beginTransaction();
        try {
            $now = $this->now();
            // Сначала захват записи, затем чтение: два SQLite-исполнителя не конкурируют повышением read-lock в write-lock.
            $changed = $this->mem->exec("UPDATE rita_conscious_session SET cycle_no = cycle_no + 1, next_tick = ?, updated_at = ? WHERE id = ? AND owner_id = ? AND state = 'running' AND next_tick <= ?",
                [$now + self::REST, $now, $id, $owner, $now]);
            if ($changed !== 1) { $this->mem->pdo->rollBack(); return null; }
            $s = $this->mem->row('SELECT * FROM rita_conscious_session WHERE id = ? AND owner_id = ?', [$id, $owner]);
            $cycle = (int)$s['cycle_no'];

            $choice = $this->core->decide($s, $now);
            $kind = $choice['kind']; $check = 'insufficient_evidence'; $pulse = $now + self::REST;
            $cursorTurn = (int)$s['episode_turn']; $cursorConcept = (string)$s['concept_cursor'];
            if ($kind === 'advance_goal' && isset($choice['goal'])) {
                // Можно сделать ещё — делается сразу: частый пульс, пока у задач есть работа.
                [$outcome, $evidence] = $this->pump($choice['goal']);
                $check = 'not_applicable'; $pulse = $now;
            } elseif ($kind === 'review_episode' && isset($choice['episode'])) {
                $cursorTurn = (int)$choice['episode']['turn'];
                [$outcome, $evidence] = $this->reviewEpisode($id, $choice['episode'], $cycle);
            } elseif ($kind === 'review_gap' && isset($choice['review'])) {
                [$outcome, $evidence] = $this->reviewGap($id, $choice['review'], $now);
            } elseif ($kind === 'compare_reports' && isset($choice['comparison'])) {
                [$outcome, $evidence] = $this->compareReports($id, $choice['comparison'], $cycle);
            } elseif ($kind === 'inspect_concept' && isset($choice['concept'])) {
                $cursorConcept = (string)$choice['concept']['id'];
                [$outcome, $evidence] = $this->inspectConcept($id, $choice['concept'], $cycle);
            } elseif ($kind === 'idle') {
                // Покой. После полного обхода начать новый: изменения памяти станут видны в следующих кругах.
                $outcome = 'no_change'; $evidence = []; $cursorConcept = '';
                // Свободное время — рефлексия только своего сеанса (RitaPersonMap).
                $pm = new RitaPersonMap($this->mem);
                if ($pm->pendingFor($id) && $pm->ready($id)[0]) { $pm->reflect($id); $evidence[] = 'person_map:' . $id; }
                if ($evidence !== []) $outcome = 'reflected';
            } else throw new LogicException('Строка сознания не соответствует входу.');

            if ($outcome === 'capacity') {
                // Не терять замеченный пробел: после освобождения места повторить ту же запись.
                $cursorTurn = (int)$s['episode_turn']; $cursorConcept = (string)$s['concept_cursor']; $pulse = $now + self::REVIEW_INTERVAL;
            }

            // Сознание 2.0 (D-424m): сцена внимания, калибровка исхода и подцель тупика. Добавка, а не замена хода:
            // ход уже выбран ядром, сцена лишь объясняет, что важнее сейчас, и не теряет отказ.
            $v2 = $this->v2On() ? $this->v2Observe($id, $cycle, $kind, $outcome, $choice, $evidence) : null;

            // Пульс следующего удара (25-CONSCIOUSNESS-V2, раздел 2): режим выбирается по загрузке сеанса и тишине
            // человека. Скорость — данные conscious.pulse; здесь только порядок выбора.
            $pm = $this->choosePulse($id, $kind, $v2, $outcome === 'capacity');
            $pulse = $now + (int)$pm['gap'];

            $result = ['format' => 'rita-consciousness-cycle/1', 'session' => $id, 'cycle' => $cycle, 'kind' => $kind,
                'outcome' => $outcome, 'review' => $check, 'branch' => $choice['address'], 'evidence' => $evidence,
                'pulse' => $pm]
                + ($v2 !== null ? ['conscious2' => $v2] : []);
            $this->mem->exec('INSERT INTO rita_conscious_cycle (session_id, cycle_no, kind, outcome, branch_addr, evidence, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$id, $cycle, $kind, $outcome, $choice['address'], self::json($evidence), $now]);
            $this->mem->exec('UPDATE rita_conscious_session SET episode_turn = ?, concept_cursor = ?, last_result = ?, next_tick = ? WHERE id = ? AND owner_id = ?',
                [$cursorTurn, $cursorConcept, self::json($result), $pulse, $id, $owner]);
            if ($cycle > self::KEEP_CYCLES) $this->mem->exec('DELETE FROM rita_conscious_cycle WHERE session_id = ? AND cycle_no <= ?', [$id, $cycle - self::KEEP_CYCLES]);
            $this->mem->pdo->commit();
            return $result;
        } catch (Throwable $e) {
            if ($this->mem->pdo->inTransaction()) $this->mem->pdo->rollBack();
            throw $e;
        }
    }

    // ── Работа над задачей ──────────────────────────────────────────────────────────────────────────────────────

    /**
     * Порция текущего шага задачи. Готов сырой итог — ядро проверяет его и решает судьбу задачи.
     * → [outcome, evidence]; outcome: progress | step_done | goal_done | goal_failed.
     */
    private function pump(array $g): array
    {
        $session = (string)$g['session_id']; $no = (int)$g['goal_no'];
        $plan = self::decode((string)$g['plan']); $results = self::decode((string)$g['results']);
        $i = (int)$g['step_no'];
        $work = self::decode($g['work_state'] === null ? null : (string)$g['work_state']) ?? ['phase' => 'start'];
        [$s, $work, $raw, $evals] = $this->execute($plan, $results, $i, $work, (string)$g['think_session']);
        $evidence = ['address' => "rita_conscious_goal:{$session}|{$no}", 'goal' => $no, 'step' => $i + 1, 'of' => count($plan), 'op' => $s['op'],
            'evals' => $evals, 'branch' => $s['branch'] ?? null];
        if ($raw === null) {
            $this->core->record($g, $work, $results, ['state' => 'active', 'step_no' => $i, 'answer' => null], $evals);
            return ['progress', $evidence + ['phase' => $work['phase'] ?? null]];
        }
        $res = $this->core->judge($s, $raw) + ['op' => $s['op'], 'assumed' => $s['assumed'] ?? []];
        if (isset($s['ranges'])) $res['ranges'] = $s['ranges'];
        $results[$i] = $res;
        $verdict = $this->core->conclude($plan, $results, $i);
        $this->core->record($g, null, $results, $verdict, $evals);
        return [$verdict['outcome'], $evidence + ['summary' => $res['summary'], 'status' => $res['status']]];
    }

    /** Порция шага: тот же код и для ударов сердца, и для решения сразу. → [шаг, курсор, сырой итог или null, вычисления] */
    private function execute(array $plan, array $results, int $i, array $work, string $thinkSession): array
    {
        $s = $this->core->adapt($plan[$i], $results);
        $evals = 0;
        try {
            [$work, $raw, $evals] = match ($s['op']) {
                'solve' => $this->solve($s, $work),
                'table' => $this->table($s, $work),
                'minimize', 'maximize' => $this->optimize($s, $work),
                'think' => $this->think($s, ['think_session' => $thinkSession]),
                'model', 'law', 'verify', 'explore', 'answer' => $this->research($s, $plan, $results),
                // Новые виды (37-SOLUTION, раздел 11): счёт — здесь, проверка и решение — у ядра.
                'system' => [null, $this->math(['op' => 'kinds.system', 'a' => $s['data']['A'], 'b' => $s['data']['b']]), count($s['data']['A']) ** 3],
                'inequality' => [null, ['roots' => $s['data']['poly'] !== null ? $this->math(['op' => 'kinds.poly_roots', 'poly' => $s['data']['poly']]) : $s['data']['roots']], 3],
                'percent' => [null, $this->math(['op' => 'kinds.percent', 'data' => $s['data']]), 1],
                default => throw new LogicException('Неизвестный шаг ' . $s['op']),
            };
        } catch (InvalidArgumentException $e) {
            $work = null; $raw = ['error' => $e->getMessage()];
        }
        return [$s, $work, $raw, $evals];
    }

    /**
     * Решить сразу (страница решения, 37-SOLUTION): план проходит в памяти теми же порциями и оценками ядра, без записи
     * задачи и ударов по расписанию. Бюджет — $limit вычислений. → { state, steps: [{op, text, result}], answer, solution }
     */
    public function run(array $plan, int $limit = 200000): array
    {
        $results = []; $evals = 0; $session = 'cl' . bin2hex(random_bytes(12));
        $state = 'active'; $answer = null;
        for ($i = 0; $i < count($plan) && $state === 'active';) {
            $work = ['phase' => 'start'];
            do {
                [$s, $work, $raw, $n] = $this->execute($plan, $results, $i, $work, $session);
                $evals += $n;
                if ($evals > $limit) throw new InvalidArgumentException('Задача слишком большая для решения сразу — поставь её сознанию, оно решит в фоне.');
            } while ($raw === null);
            $res = $this->core->judge($s, $raw) + ['op' => $s['op'], 'assumed' => $s['assumed'] ?? []];
            if (isset($s['ranges'])) $res['ranges'] = $s['ranges'];
            $results[$i] = $res;
            $verdict = $this->core->conclude($plan, $results, $i);
            $state = $verdict['state']; $answer = $verdict['answer']; $i = $verdict['step_no'];
        }
        $solution = $this->math(['op' => 'solution.for_plan', 'text' => (string)($plan[0]['problem']['text'] ?? $plan[0]['text'] ?? ''), 'plan' => $plan, 'results' => $results, 'answer' => $answer]);
        return ['state' => $state, 'answer' => $answer, 'evals' => $evals, 'solution' => $solution,
            'steps' => array_map(static fn($k) => ['op' => $plan[$k]['op'], 'text' => $plan[$k]['text'], 'result' => array_diff_key($results[$k] ?? [], ['solution' => 1])], array_keys($plan))];
    }

    private static function f(array $s, array $vars): ?float { return RitaCore::f($s, $vars); }

    /** Корни-кандидаты: просмотр отрезка порциями, деление пополам в смене знака, касание — минимум модуля. */
    private function solve(array $s, array $w): array
    {
        // Сначала точно — табличным решателем уравнений (Rita/docs/38-EQUATIONS.md): у многочлена все корни (кратные и
        // за отрезком тоже), точная запись (дробь, p + q√m). Не его вид (sin, параметры) — поиск смены знака на отрезке.
        if ($w['phase'] === 'start' && $s['fixed'] === [] && ($exact = $this->exact($s)) !== null) return [null, $exact, 1];
        $x = $s['vars'][0]; [$a, $b] = $s['ranges'][$x];
        $n = $s['step'] !== null ? min(self::SOLVE_SAMPLES, (int)floor(($b - $a) / $s['step']) + 1) : self::SOLVE_SAMPLES;
        $h = ($b - $a) / max(1, $n - 1);
        if ($w['phase'] === 'start') $w = ['phase' => 'scan', 'i' => 0, 'prev' => null, 'prev2' => null, 'brackets' => []];
        $evals = 0;
        while ($w['phase'] === 'scan' && $evals < self::EVALS) {
            $xi = $a + $w['i'] * $h; $fi = self::f($s, [$x => $xi]); $evals++;
            if ($fi !== null && $fi == 0.0) $w['brackets'][] = [$xi, $xi];
            elseif ($fi !== null && $w['prev'] !== null && $w['prev'][1] != 0.0 && ($fi > 0) !== ($w['prev'][1] > 0)) $w['brackets'][] = [$w['prev'][0], $xi];
            elseif ($fi !== null && $w['prev'] !== null && $w['prev2'] !== null && abs($w['prev'][1]) < abs($fi) && abs($w['prev'][1]) < abs($w['prev2'][1])
                && ($w['prev'][1] > 0) === ($fi > 0)) $w['brackets'][] = [$w['prev2'][0], $xi, 'touch'];
            if ($fi !== null) { $w['prev2'] = $w['prev']; $w['prev'] = [$xi, $fi]; }
            if (++$w['i'] >= $n) $w['phase'] = 'refine';
            if (count($w['brackets']) > 50) throw new InvalidArgumentException('Слишком много корней на отрезке; сузьте диапазон.');
        }
        if ($w['phase'] !== 'refine') return [$w, null, $evals];
        $roots = []; $tol = 1e-9 * max(1.0, abs($a), abs($b));
        foreach ($w['brackets'] as $br) {
            [$lo, $hi] = $br;
            if (($br[2] ?? null) === 'touch') {
                // Касание без смены знака: кандидат, только если |f| почти ноль; окончательно решает ядро.
                $r = self::golden(fn($t) => ($v = self::f($s, [$x => $t])) === null ? INF : abs($v), $lo, $hi, $evals);
                if (abs((float)self::f($s, [$x => $r])) < 1e-7) $roots[] = $r;
                continue;
            }
            $flo = self::f($s, [$x => $lo]);
            for ($k = 0; $k < 100 && $hi - $lo > $tol * 1e-3; $k++) {
                $mid = ($lo + $hi) / 2; $fm = self::f($s, [$x => $mid]); $evals++;
                if ($fm === null) break;
                if ($fm == 0.0) { $lo = $hi = $mid; break; }
                if (($fm > 0) === ($flo > 0)) { $lo = $mid; $flo = $fm; } else $hi = $mid;
            }
            $roots[] = ($lo + $hi) / 2;
        }
        return [null, ['roots' => $roots, 'h' => $h], $evals];
    }

    /** Корни табличным решателем: {roots, h, exact: тексты, algo, steps} или null — решает поиск на отрезке. */
    private function exact(array $s): ?array
    {
        $v = (string)$s['vars'][0];
        // Только многочлены и их родня от одной буквы; функции (sin, exp, ln) — не его вид.
        if (!preg_match('/^[A-Za-z]$/', $v) || preg_match('/[A-Za-z]{2,}/', $s['expr'])) return null;
        try {
            $r = $this->math(['op' => 'equation.solve', 'text' => preg_replace('/\b' . $v . '\b/', 'x', $s['expr']) . ' = 0']);
        } catch (Throwable) { return null; }
        if ($r === null || !$r['ok'] || $r['any']) return null;
        return ['roots' => array_map(static fn($q) => (float)$q['approx'], $r['roots']), 'h' => 1e-6,
            'exact' => array_map(static fn($q) => (string)$q['text'], $r['roots']), 'algo' => $r['algo'], 'steps' => $r['steps']];
    }

    /** Точки таблицы и графика; разрыв — пропуск точки. */
    private function table(array $s, array $w): array
    {
        if ($s['vars'] === []) return [null, ['value' => self::f($s, [])], 1];
        $x = $s['vars'][0]; [$a, $b] = $s['ranges'][$x];
        $n = $s['step'] !== null ? (int)floor(($b - $a) / $s['step'] + 1e-9) + 1 : 101;
        $capped = $n > self::TABLE_POINTS; $n = min($n, self::TABLE_POINTS);
        $h = $s['step'] !== null && !$capped ? $s['step'] : ($b - $a) / max(1, $n - 1);
        if ($w['phase'] === 'start') $w = ['phase' => 'scan', 'i' => 0, 'points' => []];
        $evals = 0;
        while ($w['i'] < $n && $evals < self::EVALS) {
            $xi = RitaCore::clean($a + $w['i'] * $h); $w['points'][] = [$xi, self::f($s, [$x => $xi])]; $w['i']++; $evals++;
        }
        if ($w['i'] < $n) return [$w, null, $evals];
        return [null, ['points' => $w['points'], 'capped' => $capped, 'h' => $h], $evals];
    }

    /** Перебор параметров по сетке порциями, затем покоординатное уточнение вокруг лучшей точки. */
    private function optimize(array $s, array $w): array
    {
        $max = $s['op'] === 'maximize'; $vars = $s['vars'];
        $sizes = []; $cells = [];
        foreach ($vars as $v) {
            [$a, $b] = $s['ranges'][$v];
            $sizes[$v] = $s['step'] !== null ? (int)floor(($b - $a) / $s['step'] + 1e-9) + 1 : (count($vars) === 1 ? 401 : (count($vars) === 2 ? 101 : 21));
            $cells[$v] = ($b - $a) / max(1, $sizes[$v] - 1);
        }
        $total = array_product($sizes);
        if ($total > self::GRID_LIMIT) throw new InvalidArgumentException('Сетка перебора ' . $total . ' точек — больше ' . self::GRID_LIMIT . '; увеличьте шаг или сузьте диапазон.');
        $point = function (int $k) use ($vars, $sizes, $cells, $s): array {
            $p = [];
            foreach ($vars as $v) { $i = $k % $sizes[$v]; $k = intdiv($k, $sizes[$v]); $p[$v] = RitaCore::clean($s['ranges'][$v][0] + $i * $cells[$v]); }
            return $p;
        };
        $score = fn(array $p): ?float => ($y = self::f($s, $p)) === null ? null : ($max ? -$y : $y);
        if ($w['phase'] === 'start') $w = ['phase' => 'grid', 'k' => 0, 'best' => null, 'best_k' => null, 'skipped' => 0];
        $evals = 0;
        while ($w['phase'] === 'grid' && $evals < self::EVALS) {
            $p = $point($w['k']); $y = $score($p); $evals++;
            if ($y === null) $w['skipped']++;
            elseif ($w['best'] === null || $y < $w['best']) { $w['best'] = $y; $w['best_k'] = $w['k']; }
            if (++$w['k'] >= $total) $w['phase'] = 'refine';
        }
        if ($w['phase'] !== 'refine') return [$w, null, $evals];
        $raw = ['best' => null, 'total' => $total, 'skipped' => $w['skipped'], 'cells' => $cells];
        if ($w['best'] === null) return [null, $raw, $evals];
        // Уточнение золотым сечением в соседних клетках сетки; принимается только не худшая точка.
        $best = $point((int)$w['best_k']); $bestY = (float)$w['best'];
        for ($round = 0; $round < 3; $round++) {
            foreach ($vars as $v) {
                [$a, $b] = $s['ranges'][$v];
                $lo = max($a, $best[$v] - $cells[$v]); $hi = min($b, $best[$v] + $cells[$v]);
                $t = self::golden(function ($t) use ($best, $v, $score) { $p = $best; $p[$v] = $t; return $score($p) ?? INF; }, $lo, $hi, $evals);
                $cand = $best; $cand[$v] = RitaCore::clean($t); $y = $score($cand); $evals++;
                if ($y !== null && $y < $bestY) { $best = $cand; $bestY = $y; }
            }
        }
        // Шум последних разрядов золотого сечения: округлённая точка принимается, только если она не хуже.
        foreach ($vars as $v) {
            $cand = $best; $cand[$v] = RitaCore::clean(round($best[$v], 6)); $y = $score($cand); $evals++;
            if ($y !== null && $y <= $bestY + 1e-12 * max(1.0, abs($bestY))) { $best = $cand; $bestY = min($bestY, $y); }
        }
        return [null, ['best' => $best] + $raw, $evals];
    }

    /**
     * Исследование (36-RESEARCH): звено пути по закону; проверка — та же цепочка в пробной системе единиц, невязка
     * законов, второй путь; чувствительность — каждое данное на 10 % больше. Оценивает итог ядро.
     */
    private function research(array $s, array $plan, array $results): array
    {
        $r = $this->core->problems(); $p = $plan[0]['problem']; $ctx = ['plan' => $plan, 'results' => $results];
        $chain = array_values(array_map(static fn($x) => $x['link'], array_filter($plan, static fn($x) => $x['op'] === 'law')));
        $tid = $p['target']['id'];
        switch ($s['op']) {
            case 'law': return [null, $ctx + ['value' => $r->step($p, $s['link'], RitaCore::values($plan, $results))], 1];
            case 'verify':
                $main = $r->evaluate($p, $chain);
                $probe = $r->evaluate($p, $chain, $r->probeValues($p), true);
                $ratio = $probe[$tid] * $r->probe($r->quantity($p['target']['concept'])['dimv']) / $main[$tid];
                $alt = $s['alt'] !== null ? $r->evaluate($p, $s['alt'])[$tid] : null;
                // Каждый способ решения пересчитывается своей цепочкой — ядро сверит их с основным.
                $variantValues = [];
                foreach ($s['variants'] ?? [] as $chainV) { try { $variantValues[] = $r->evaluate($p, $chainV)[$tid]; } catch (InvalidArgumentException) { $variantValues[] = null; } }
                return [null, $ctx + ['main' => $main, 'ratio' => $ratio, 'residual' => $r->residual($chain, $main), 'alt' => $alt, 'variant_values' => $variantValues, 'consistency' => $r->consistency($p)], count($chain) * 3 + count($p['given'])];
            case 'explore':
                $base = $r->evaluate($p, $chain)[$tid]; $sens = [];
                foreach ($p['given'] as $g) {
                    $v = []; foreach ($p['given'] as $x) $v[$x['id']] = $x['value'];
                    $v[$g['id']] *= 1.1;
                    $d = ($r->evaluate($p, $chain, $v)[$tid] / $base - 1) * 100;
                    $sens[] = ['id' => $g['id'], 'd' => RitaCore::clean($d), 'e' => RitaCore::clean($d / 10)];
                }
                return [null, $ctx + ['sens' => $sens], count($p['given']) * count($chain)];
            default: return [null, $ctx, 0];
        }
    }

    /** Обычная цепочка мышления: вход → алгоритмы → выход, во внутреннем разговоре задачи. */
    private function think(array $s, array $g): array
    {
        if ($this->think === null) throw new InvalidArgumentException('Мышление недоступно этому исполнителю.');
        // Внутренний разговор со случайным именем: его не продолжить снаружи и он не смешивается с опытом сеанса.
        $r = ($this->think)((string)$s['text'], (string)$g['think_session']);
        return [null, ['reply' => $r['reply'] ?? '', 'move' => $r['move'] ?? null, 'query' => $r['query'] ?? null,
            'claims' => $r['claims'] ?? [], 'defects' => $r['defects'] ?? [], 'revision' => $r['revision'] ?? null], 0];
    }

    private static function golden(callable $f, float $lo, float $hi, int &$evals): float
    {
        $g = (sqrt(5) - 1) / 2; $c = $hi - $g * ($hi - $lo); $d = $lo + $g * ($hi - $lo); $fc = $f($c); $fd = $f($d); $evals += 2;
        for ($k = 0; $k < 80 && $hi - $lo > 1e-12 * max(1.0, abs($lo)); $k++) {
            if ($fc < $fd) { $hi = $d; $d = $c; $fd = $fc; $c = $hi - $g * ($hi - $lo); $fc = $f($c); }
            else { $lo = $c; $c = $d; $fc = $fd; $d = $lo + $g * ($hi - $lo); $fd = $f($d); }
            $evals++;
        }
        return ($lo + $hi) / 2;
    }

    // ── Самообучение в покое ────────────────────────────────────────────────────────────────────────────────────

    /** Сопоставление чужих отчётов — расчёт по их данным, а не подтверждение улучшения или активация. */
    private function compareReports(string $id, array $row, int $cycle): array
    {
        try {
            $base = self::decode((string)$row['baseline']); $candidate = self::decode((string)$row['candidate']);
            if (!is_array($base) || !is_array($candidate)) throw new InvalidArgumentException('Отчёты сравнения повреждены.');
            $result = (new RitaPorts($this->mem))->port('quality')->compareStored($base, $candidate);
            $state = 'done'; $outcome = 'compared';
        } catch (InvalidArgumentException|JsonException $e) {
            $result = ['format' => 'rita-quality-comparison/1', 'verdict' => 'insufficient_evidence', 'reason' => 'invalid_report',
                'source' => 'submitted_reports', 'verified' => false, 'activation_allowed' => false];
            $state = 'failed'; $outcome = 'comparison_failed';
        }
        $changed = $this->mem->exec('UPDATE rita_conscious_review SET state = ?, result = ?, finished_cycle = ? WHERE session_id = ? AND review_id = ? AND state = ?',
            [$state, self::json($result), $cycle, $id, $row['review_id'], 'pending']);
        if ($changed !== 1) throw new LogicException('Состояние сравнения изменилось.');
        return [$outcome, ['address' => "rita_conscious_review:{$id}|{$row['review_id']}", 'verdict' => $result['verdict'],
            'verified' => false, 'activation_allowed' => false]];
    }

    private function reviewEpisode(string $id, array $episode, int $cycle): array
    {
        $turn = (int)$episode['turn'];
        $evidence = ['address' => "rita_episode:{$id}|{$turn}", 'query' => (string)$episode['query'], 'move' => (string)$episode['move']];
        $bases = $this->mem->rows("SELECT id, body FROM rita_wm WHERE session = ? AND kind = 'basis' AND id IN ('basis', 'basis-1', 'basis-2')", [$id]);
        foreach ($bases as $basis) {
            $decoded = json_decode((string)$basis['body'], true);
            if (is_array($decoded) && (int)($decoded['turn'] ?? 0) === $turn) {
                $question = (string)($decoded['q'] ?? '');
                $slot = (string)$basis['id'];
                $evidence['focus'] = ['source' => "rita_wm:{$id}|{$slot}#{$turn}", 'question_ref' => "rita_wm:{$id}|{$slot}#{$turn}",
                    'question_digest' => hash('sha256', $question), 'question_digest_scope' => 'basis_prefix_300', 'query' => (string)($decoded['query'] ?? ''),
                    'move' => (string)($decoded['move'] ?? ''),
                    'open' => array_values(array_filter((array)($decoded['open'] ?? []), 'is_string')),
                    'statuses' => array_values(array_filter((array)($decoded['statuses'] ?? []), 'is_string')),
                    'claims' => array_values(array_map(static fn($c) => is_array($c) ? ['kind' => (string)($c['kind'] ?? ''),
                        'status' => (string)($c['status'] ?? 'unknown'), 'proof' => array_values(array_filter((array)($c['proof'] ?? []), 'is_string'))] : [], (array)($decoded['claims'] ?? [])))];
                break;
            }
        }
        $speech = $this->mem->row("SELECT n, note FROM rita_trace WHERE session = ? AND turn = ? AND algo = 'speak.realize@1' ORDER BY n LIMIT 1", [$id, $turn]);
        $defect = $speech !== null && str_starts_with((string)$speech['note'], 'обратный разбор: ') && (string)$speech['note'] !== 'обратный разбор: всё узнано';
        if ($speech !== null) $evidence['speech_trace'] = "rita_trace:{$id}|{$turn}|{$speech['n']}";
        $evidence['speech_defect'] = $defect;
        return [$this->core->episodeUnresolved($episode, $defect) ? $this->candidate($id, 'episode', (string)$turn, $evidence, $cycle) : 'examined', $evidence];
    }

    private function reviewGap(string $id, array $review, int $now): array
    {
        $target = (string)$review['target'];
        $count = $this->relations($target);
        $evidence = json_decode((string)$review['evidence'], true, 512, JSON_THROW_ON_ERROR);
        $evidence['current_confirmed_relations'] = $count;
        $outcome = $this->core->gapChanged($evidence, $count) ? 'evidence_changed' : 'examined';
        if ($outcome === 'evidence_changed') {
            $rows = $this->mem->rows("SELECT rel, obj FROM rita_relation WHERE subj = ? AND rel <> 'is_a' AND status IN ('kb', 'confirmed') ORDER BY rel, obj LIMIT 10", [$target]);
            $evidence['relation_addresses'] = array_map(static fn($r) => "rita_relation:{$target}|{$r['rel']}|{$r['obj']}", $rows);
        }
        $this->mem->exec('UPDATE rita_conscious_candidate SET state = ?, evidence = ?, next_review = ? WHERE session_id = ? AND kind = ? AND target = ?',
            [$outcome === 'evidence_changed' ? 'changed' : 'candidate', self::json($evidence), $now + self::REVIEW_INTERVAL, $id, 'knowledge_gap', $target]);
        return [$outcome, $evidence];
    }

    private function inspectConcept(string $id, array $concept, int $cycle): array
    {
        $cid = (string)$concept['id']; $count = $this->relations($cid);
        $evidence = ['address' => 'rita_concept:' . $cid, 'head' => (string)$concept['head'], 'confirmed_relations' => $count];
        return [$this->core->isGap($count) ? $this->candidate($id, 'knowledge_gap', $cid, $evidence, $cycle) : 'examined', $evidence];
    }

    private function relations(string $subj): int
    {
        return (int)$this->mem->value("SELECT COUNT(*) FROM rita_relation WHERE subj = ? AND rel <> 'is_a' AND status IN ('kb', 'confirmed')", [$subj]);
    }

    private function candidate(string $session, string $kind, string $target, array $evidence, int $cycle): string
    {
        if ($this->mem->value('SELECT 1 FROM rita_conscious_candidate WHERE session_id = ? AND kind = ? AND target = ?', [$session, $kind, $target]) !== null) return 'examined';
        if ((int)$this->mem->value("SELECT COUNT(*) FROM rita_conscious_candidate WHERE session_id = ? AND state <> 'dismissed'", [$session]) >= self::MAX_CANDIDATES) return 'capacity';
        $this->mem->exec('INSERT INTO rita_conscious_candidate (session_id, kind, target, state, evidence, created_cycle, next_review) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$session, $kind, $target, 'candidate', self::json($evidence), $cycle, $this->now() + self::REVIEW_INTERVAL]);
        return 'candidate';
    }

    // ── Сознание 2.0 (D-424m, Rita/docs/82-CONSCIOUS-V2.md) ────────────────────────────────────────────────────

    /**
     * Выбор подцели по вниманию: если коалиции «impasse:<предмет>» есть в сцене, берётся самая весомая; иначе
     * сохраняется прежний порядок (по числу попыток). → список, у которого первая — выбранная.
     */
    private function subgoalByAttention(RitaGlobalWorkspace $ws, array $subgoals): array
    {
        $ids = [];
        foreach ($subgoals as $s) $ids[] = 'impasse:' . (string)$s['subject_ref'];
        $best = $ws->bestOf($ids);
        if ($best === null) return $subgoals;
        $subject = substr($best, strlen('impasse:'));
        $first = null; $rest = [];
        foreach ($subgoals as $s) {
            if ($first === null && (string)$s['subject_ref'] === $subject) { $first = $s; continue; }
            $rest[] = $s;
        }
        return $first === null ? $subgoals : array_merge([$first], $rest);
    }

    /** Выключатель слоя: строка rita_order guard conscious2; по умолчанию включён. */
    private function v2On(): bool
    {
        $gen = $this->mem->tableGen('rita_order');
        if ($this->v2Guard !== null && $this->v2Guard['gen'] === $gen) return $this->v2Guard['on'];
        $dir = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'guard' AND version = 1 AND key_name = 'conscious2'");
        $on = $dir === null ? true : (string)$dir === 'on';
        $this->v2Guard = ['gen' => $gen, 'on' => $on];
        return $on;
    }

    // ── Пульс: четыре режима (25-CONSCIOUSNESS-V2, раздел 2; D-426m) ──────────────────────────────────────────

    /** Человек коснулся сеанса: тишина отсчитывается заново, ступени замедления сбрасываются. */
    public function noteHuman(string $session): void
    {
        $st = $this->pulseState($session);
        $now = $this->now();
        $this->mem->exec('REPLACE INTO rita_pulse_state (session_id, mode, gap, rest_level, human_at, updated_at) VALUES (?, ?, ?, ?, ?, ?)',
            [$session, $st['mode'], $st['gap'], 0, $now, $now]);
    }

    /** Состояние пульса сеанса: режим, пауза, ступень замедления и время последнего касания человеком. */
    public function pulseState(string $session): array
    {
        $row = $this->mem->row('SELECT mode, gap, rest_level, human_at, updated_at FROM rita_pulse_state WHERE session_id = ?', [$session]);
        return $row === null
            ? ['mode' => self::PULSE_REST, 'gap' => 0, 'rest_level' => 0, 'human_at' => 0, 'updated_at' => 0]
            : ['mode' => (string)$row['mode'], 'gap' => (int)$row['gap'], 'rest_level' => (int)$row['rest_level'],
                'human_at' => (int)$row['human_at'], 'updated_at' => (int)$row['updated_at']];
    }

    /** Скорости пульса — строки rita_order conscious.pulse; кэш привязан к поколению таблицы. */
    private function pulseWeights(): array
    {
        $gen = $this->mem->tableGen('rita_order');
        if (isset($this->pulseW['__gen']) && $this->pulseW['__gen'] === $gen) return $this->pulseW;
        $w = ['immediate_gap' => 0.0, 'lab_gap' => 1.0, 'consolidate_min' => 15.0, 'consolidate_max' => 60.0,
            'rest_min' => 30.0, 'rest_max' => 300.0, 'rest_growth' => 2.0, 'human_idle' => 120.0,
            'capacity_gap' => 300.0, 'keep_level' => 4.0];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'conscious.pulse' AND version = 1 ORDER BY n") as $r) {
            $k = (string)$r['key_name'];
            if (array_key_exists($k, $w)) $w[$k] = (float)$r['dir'];
        }
        return $this->pulseW = $w + ['__gen' => $gen];
    }

    /**
     * Режим следующего удара. Порядок: исчерпано место → работа человека → опыт лаборатории → тишина и внутренний
     * рост → покой с экспоненциальным замедлением. Паузы берутся из данных, уровни растут только на покое и росте.
     * → {mode, gap, rest_level, reason}
     */
    private function choosePulse(string $session, string $kind, ?array $v2, bool $capacity): array
    {
        $w = $this->pulseWeights();
        $st = $this->pulseState($session);
        $now = $this->now();
        $humanAgo = $st['human_at'] > 0 ? max(0, $now - $st['human_at']) : PHP_INT_MAX;
        $level = max(0, (int)$st['rest_level']);
        $cap = max(0, (int)$w['keep_level']);
        $goalActive = (int)$this->mem->value("SELECT COUNT(*) FROM rita_conscious_goal WHERE session_id = ? AND state = 'active'", [$session]);
        $labPending = (int)$this->mem->value("SELECT COUNT(*) FROM rita_lab_plan WHERE session_id = ? AND verdict = 'pending'", [$session]);
        $labSeen = is_array($v2) && is_array($v2['lab'] ?? null) && $v2['lab'] !== [];
        $internal = (int)$this->mem->value("SELECT COUNT(*) FROM rita_subgoal WHERE session_id = ? AND state = 'open'", [$session])
            + (int)$this->mem->value("SELECT COUNT(*) FROM rita_project_watch WHERE session_id = ? AND state = 'open'", [$session])
            + (int)$this->mem->value("SELECT COUNT(*) FROM rita_conscious_review WHERE session_id = ? AND state = 'pending'", [$session])
            + (int)$this->mem->value("SELECT COUNT(*) FROM rita_conscious_candidate WHERE session_id = ? AND state = 'candidate'", [$session]);

        if ($capacity) {
            $mode = self::PULSE_REST; $gap = max(0, (int)$w['capacity_gap']); $reason = 'capacity'; $level = 0;
        } elseif ($kind === 'advance_goal') {
            // Задача человека в работе: следующая порция сразу, даже если последний шаг только что завершился.
            $mode = self::PULSE_IMMEDIATE; $gap = max(0, (int)$w['immediate_gap']); $reason = 'goal_active'; $level = 0;
        } elseif ($labPending > 0 || $labSeen) {
            $mode = self::PULSE_LAB; $gap = max(0, (int)$w['lab_gap']); $reason = 'lab_pending'; $level = 0;
        } elseif ($goalActive > 0) {
            $mode = self::PULSE_IMMEDIATE; $gap = max(0, (int)$w['immediate_gap']); $reason = 'goal_active'; $level = 0;
        } elseif ($humanAgo < max(0, (int)$w['human_idle'])) {
            // Человек рядом: сеанс отвечает быстро и не уходит во внутренний рост.
            $mode = self::PULSE_REST; $gap = max(0, self::REST); $reason = 'human_present'; $level = 0;
        } elseif ($internal > 0) {
            $delta = max(1.0, $w['rest_growth']);
            $gap = (int)min($w['consolidate_max'], max($w['consolidate_min'], $w['consolidate_min'] * ($delta ** $level)));
            $mode = self::PULSE_CONSOLIDATE; $reason = 'consolidate'; $level = min($cap, $level + 1);
        } else {
            $delta = max(1.0, $w['rest_growth']);
            $gap = (int)min($w['rest_max'], max($w['rest_min'], $w['rest_min'] * ($delta ** $level)));
            $mode = self::PULSE_REST; $reason = 'rest'; $level = min($cap, $level + 1);
        }
        $this->mem->exec('REPLACE INTO rita_pulse_state (session_id, mode, gap, rest_level, human_at, updated_at) VALUES (?, ?, ?, ?, ?, ?)',
            [$session, $mode, $gap, $level, $st['human_at'], $now]);
        return ['mode' => $mode, 'gap' => $gap, 'rest_level' => $level, 'reason' => $reason];
    }

    private function v2(string $session): array
    {
        if ($this->v2Session !== $session || $this->ws === null) {
            $this->ws = new RitaGlobalWorkspace($this->mem, $session, $this->clock);
            $this->cal = new RitaSelfCalibration($this->mem, $this->clock);
            $this->imp = new RitaImpasseResolver($this->mem, $this->clock);
            $this->meta = new RitaMetaProject($this->mem, $session, $this->clock);
            $this->cf = new RitaCounterfactual($this->mem, new RitaWorld($this->mem, new RitaTrace()));
            $this->analogy = new RitaAnalogyEngine($this->mem, new RitaWorld($this->mem, new RitaTrace()));
            $this->v2Session = $session;
        }
        return [$this->ws, $this->cal, $this->imp, $this->meta];
    }

    /**
     * Наблюдение круга: обновить сцену, калибровку и подцель. Ошибка слоя не отменяет круг — она называется кодом.
     * → {focus, raised, resolved, reliability} или {error}
     */
    private function v2Observe(string $id, int $cycle, string $kind, string $outcome, array $choice, array $evidence): array
    {
        try {
            [$ws, $cal, $imp, $meta] = $this->v2($id);
            $ws->refresh($cycle);
            $raised = null; $resolved = 0;
            $goal = is_array($choice['goal'] ?? null) ? $choice['goal'] : null;
            $goalText = $goal === null ? '' : trim((string)($goal['goal_text'] ?? ''));
            if ($kind === 'advance_goal' && $goalText !== '') {
                $subject = mb_substr($goalText, 0, 160);
                // Класс задачи — по виду первого шага плана: «реши», «построй график», «найди лучшее», «исследуй».
                $steps = json_decode((string)($goal['plan'] ?? '[]'), true);
                $ops = is_array($steps) ? array_values(array_unique(array_filter(array_map(static fn($x) => is_array($x) ? (string)($x['op'] ?? '') : '', $steps)))) : [];
                $taskKey = $ops === [] ? '' : 'task:' . $ops[0];
                $event = $outcome === 'goal_done' ? 'first_pass' : ($outcome === 'goal_failed' ? 'blocked' : 'progress');
                $cal->bump('goal', $event);
                if ($taskKey !== '') $cal->bump($taskKey, $event);
                if ($outcome === 'goal_done') {
                    $resolved = $imp->resolve($id, $goalText, ['outcome' => $outcome]);
                } elseif ($outcome === 'goal_failed') {
                    $raised = $imp->raise($id, 'execution_failure', $goalText, $evidence);
                }
                $ws->submit('goal_active', 'goal:' . $subject, ['cycle' => $cycle, 'blocks_goal' => true, 'voi' => 0.5],
                    ['rita_conscious_goal:' . $id . '|' . (int)($goal['goal_no'] ?? 0)], 1.0, $cycle);
                if ($outcome === 'goal_done') $ws->resolve('goal:' . $subject);
            }
            if ($raised !== null) {
                $ws->submit('impasse_alert', 'impasse:' . $raised['subject_ref'],
                    ['cycle' => $cycle, 'blocks_goal' => true, 'novelty' => 0.8], [$raised['id']], 0.9, $cycle);
                $imp->remember($id, $raised['subject_ref'], $raised['strategy'], [$raised['id']]);
            }
            // Свободный круг без активной задачи не теряется: одна попытка по открытой подцели, исчерпанная —
            // кандидат в пробел знаний. Пока задача в работе, подцель ждёт: сначала слово человека.
            $step = null;
            $hasGoal = (int)$this->mem->value("SELECT COUNT(*) FROM rita_conscious_goal WHERE session_id = ? AND state = 'active'", [$id]) > 0;
            $hint = null;
            if (!$hasGoal && ($queue = $imp->open($id, 8)) !== []) {
                // Сцена выбирает шаг: первой двигается подцель, чья коалиция весомее; иначе — самая нагруженная.
                $queue = $this->subgoalByAttention($ws, $queue);
                $step = $imp->attempt($queue[0]['id']);
                if (($step['state'] ?? '') === 'infeasible') $imp->escalate($id, $step);
                // Тупик «нет правила»: искать структурный аналог в другой отрасли и оставить кандидата во временной памяти.
                if (($step['strategy'] ?? '') === 'analogy_or_seek' && ($proc = $this->analogy->processOfText((string)$step['subject_ref'])) !== null) {
                    $analogues = $this->analogy->analogues($proc, 3);
                    if ($analogues !== []) {
                        $this->analogy->remember($id, (string)$step['subject_ref'], $proc, $analogues);
                        $hint = ['process' => $proc, 'candidates' => array_map(static fn(array $a) => ['process' => $a['process'], 'name' => $a['name'], 'domain' => $a['domain'], 'score' => $a['score']], $analogues)];
                    }
                }
            }
            // Надсмысл проекта: застревание, зацикливание, застой допущений, завал подцелей — в сцену и в след круга.
            $watch = $meta->observe($cycle);
            foreach ($watch['findings'] as $f) {
                $coalition = in_array($f['kind'], ['repair_loop', 'oscillation'], true) ? 'contradiction' : 'self_gap';
                $ws->submit($coalition, 'watch:' . $f['id'], ['cycle' => $cycle, 'blocks_goal' => true, 'novelty' => 0.7], [$f['id']], 0.8, $cycle);
            }
            foreach ($watch['resolved_ids'] as $wid) $ws->resolve('watch:' . $wid);
            // Рискованное допущение проверяется мысленным опытом: та же сцена в разных средах. Различия нет —
            // допущение снимается; различия есть — коалиция откладывается с результатом, чтобы не гонять опыт каждый круг.
            $lab = [];
            foreach ($ws->items('assumption_risk', 3) as $item) {
                $scene = $item['payload']['scene'] ?? null;
                $envs = $item['payload']['envs'] ?? null;
                if (!is_array($scene) || !is_array($envs) || $envs === []) continue;
                try {
                    $sweep = $this->cf->sweep($scene, array_values(array_map('strval', $envs)));
                } catch (Throwable $e) {
                    $lab[] = ['item' => $item['item_id'], 'error' => get_class($e)];
                    $ws->defer($item['item_id']);
                    continue;
                }
                $lab[] = ['item' => $item['item_id'], 'diverges' => $sweep['diverges'], 'runs' => count($sweep['runs'])];
                if ($sweep['diverges'] === false) $ws->resolve($item['item_id']); else $ws->defer($item['item_id']);
            }
            $focus = $ws->focus();
            // Аукцион внимания (25-CONSCIOUSNESS-V2, 1.2): фокус широковещается портам, специалисты отвечают
            // оператором продвижения и его ценой в тактах; без готового оператора честно остаётся код покоя.
            $gw = null;
            try {
                $gw = $ws->broadcast($cycle, $this->gwBids($id, $focus, $imp, $meta, $this->analogy), $this->ports ??= new RitaPorts($this->mem));
            } catch (Throwable $e) {
                $gw = ['error' => get_class($e)];
            }
            return ['focus' => array_map(static fn(array $f) => ['kind' => $f['kind'], 'ref' => $f['item_id'], 'weight' => $f['salience']], $focus),
                'raised' => $raised === null ? null : ['id' => $raised['id'], 'strategy' => $raised['strategy']],
                'resolved' => $resolved, 'reliability' => $cal->reliability('goal'),
                'subgoal_step' => $step === null ? null : ['id' => $step['id'], 'attempts' => $step['attempts'], 'state' => $step['state']],
                'watch' => array_map(static fn(array $w) => ['id' => $w['id'], 'kind' => $w['kind'], 'severity' => $w['severity']], $watch['findings']),
                'lab' => $lab, 'analogy' => $hint,
                'broadcast' => $gw === null ? null : ['item' => $gw['winner']['item_id'] ?? null, 'kind' => $gw['winner']['kind'] ?? null,
                    'module' => $gw['module'] ?? '', 'operator' => $gw['operator'] ?? '', 'cost' => $gw['cost'] ?? 0,
                    'delivered' => $gw['delivered'] ?? [], 'error' => $gw['error'] ?? null]];
        } catch (Throwable $e) {
            return ['error' => get_class($e)];
        }
    }

    /**
     * Заявки специалистов на продвижение главной коалиции: кто и за сколько тактов может её двинуть. Цены и пределы —
     * данные (rita_order conscious.broadcast); здесь только честная проверка готовности модуля.
     */
    private function gwBids(string $session, array $focus, RitaImpasseResolver $imp, RitaMetaProject $meta, ?RitaAnalogyEngine $analogy): array
    {
        if ($focus === []) return [];
        $top = $focus[0];
        $item = (string)$top['item_id'];
        $kind = (string)$top['kind'];
        $payload = is_array($top['payload'] ?? null) ? $top['payload'] : [];
        return match ($kind) {
            'goal_active' => [['item_id' => $item, 'module' => 'core', 'operator' => 'advance_goal', 'cost' => 1]],
            'impasse_alert' => $imp->open($session, 1) === [] ? []
                : [['item_id' => $item, 'module' => 'impasse', 'operator' => 'advance_subgoal', 'cost' => 1]],
            'contradiction', 'self_gap' => $meta->open(1) === [] ? []
                : [['item_id' => $item, 'module' => 'meta', 'operator' => 'diagnose', 'cost' => 1]],
            'assumption_risk' => ($envs = is_array($payload['envs'] ?? null) ? $payload['envs'] : []) === [] ? []
                : [['item_id' => $item, 'module' => 'lab', 'operator' => 'sweep_env', 'cost' => max(1, count($envs))]],
            'insight' => $analogy === null || $analogy->processOfText((string)($payload['subject'] ?? $item)) === null ? []
                : [['item_id' => $item, 'module' => 'analogy', 'operator' => 'project_schema', 'cost' => 2]],
            default => [],
        };
    }
}
