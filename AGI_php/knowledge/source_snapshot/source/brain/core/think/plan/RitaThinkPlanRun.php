<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaThinkPlanCatalog.php';
require_once __DIR__ . '/RitaThinkPlanContract.php';

/**
 * Исполнитель плана мысли rita-plan/1 (Rita/ai-engineer/37 §1; задача f10-1-3).
 *
 * План — граф зависимостей: шаг готов, когда выполнены его `needs`. Готовые независимые шаги собираются в волну
 * (волна = шаги, которые можно исполнить вместе); внутри волны берутся подряд только виды с parallel_ok — шаг
 * ask_human или ответ идут один. Волна — единица исполнения и место, где будущий вызывающий может распараллелить
 * шаги (в PHP волна идёт одним проходом, но шаги в ней независимы).
 *
 * Бюджет времени, запросов и шагов (числа plan.budget или opts) — предел прогона: ресурс исчерпан — остаток плана
 * помечается skipped с причиной budget, прогон честно останавливается. Бюджет <= 0 означает «без предела».
 *
 * Условия `if` (коды вида 's1.gap'): шаг условный, если его шаг-производитель уже кончился, а код условия не
 * появился — шаг пропускается (причина cond); пока производитель идёт — ждём. Коды условий дают исходы шагов:
 * пробел (`gap`), находка (`found`), спор (`conflict`), неудача (`fail`).
 *
 * Перепланирование plan.replan: исход шага с кодом gap/conflict/fail включает шаги расширения rita_plan_gap
 * (недостающие виды), они вставляются перед терминальным шагом и связываются цепочкой; терминал получает их в needs.
 * Каждый исход перепланируется не больше раза, общий предел — plan.run max_replans. Ошибки шага не отменяют
 * зависимые: провал считаётся «решённым», план доходит до ответа, а честность исхода видна в его статусе.
 *
 * Слова шагов, виды, нормы — данные rita_plan_step_kind / rita_plan_template / rita_plan_gap / rita_order; здесь
 * только порядок. Исход шага — латинские коды, русских слов в коде нет.
 */
final class RitaThinkPlanRun
{
    private RitaThinkPlanCatalog $catalog;
    private RitaThinkPlanContract $contract;

    public function __construct(?RitaThinkPlanCatalog $catalog = null, ?RitaThinkPlanContract $contract = null, ?RitaMemory $mem = null)
    {
        $this->catalog = $catalog ?? new RitaThinkPlanCatalog($mem ?? throw new InvalidArgumentException('plan.memory_required'));
        $this->contract = $contract ?? new RitaThinkPlanContract($this->catalog);
    }

    /**
     * Исполнить план. runner(step, ctx) → исход шага:
     *   { state: done|failed|skipped, gap?: bool, found?: bool, conflict?: bool, signal?: string,
     *     requests?: int, seconds?: int, note?: string }.
     * → { ok, terminal, steps, waves, parallel_max, executed, conditions, replans, budget, log, plan_check }.
     * Плохой план по контракту — { ok:false, error:'plan.contract_invalid', errors }.
     */
    public function run(array $plan, callable $runner, array $opts = []): array
    {
        $check = $this->contract->check($plan);
        if (!$check['ok']) {
            return ['ok' => false, 'error' => 'plan.contract_invalid', 'errors' => $check['errors'], 'terminal' => null,
                'steps' => [], 'waves' => [], 'parallel_max' => 0, 'executed' => 0, 'conditions' => [], 'replans' => [],
                'budget' => ['limit' => [], 'used' => ['steps' => 0, 'seconds' => 0, 'requests' => 0], 'exhausted' => []],
                'log' => [], 'plan_check' => $check];
        }

        $kinds = $this->catalog->kinds();
        $limits = $this->catalog->runLimits();
        $budget = $this->budgetOf($plan, $opts);
        $allow = [];
        foreach ((array)($plan['replan_on'] ?? []) as $c) if (is_string($c) && $c !== '') $allow[$c] = true;
        if ($allow === []) foreach ($this->catalog->replanCodes() as $c) $allow[$c] = true;

        $handled = [];
        foreach ((array)$plan['steps'] as $s) {
            $if = (string)($s['if'] ?? '');
            if ($if === '') continue;
            $pos = strrpos($if, '.');
            $code = $pos === false ? $if : substr($if, $pos + 1);
            if ($code !== '') $handled[$code] = true;
        }

        $steps = [];
        foreach ((array)$plan['steps'] as $s) $steps[(string)$s['id']] = $s;
        $order = array_keys($steps);

        $status = [];
        foreach ($order as $id) $status[$id] = 'pending';
        $results = []; $conditions = []; $replans = []; $replanned = []; $waves = []; $log = [];
        $used = ['steps' => 0, 'seconds' => 0, 'requests' => 0];
        $exhausted = [];
        $ctx = ['goal' => (string)($plan['goal'] ?? ''), 'task_kind' => (string)($plan['task_kind'] ?? '')];

        while (true) {
            if (count($waves) >= $limits['max_waves']) { $exhausted['waves'] = true; break; }

            $ready = [];
            $changed = false;
            foreach ($order as $id) {
                if ($status[$id] !== 'pending') continue;
                if (!$this->needsReady($steps[$id], $status)) continue;
                $c = $this->conditionReady($steps[$id], $status, $conditions);
                if ($c === 'blocked') { $status[$id] = 'skipped'; $log[] = self::entry($id, $steps[$id], 'skipped', [], 'cond'); $changed = true; continue; }
                if ($c === 'wait') continue;
                $ready[] = $id;
            }

            if ($ready === []) {
                if (!$changed) {
                    foreach ($order as $id) if ($status[$id] === 'pending') { $status[$id] = 'skipped'; $log[] = self::entry($id, $steps[$id], 'skipped', [], 'blocked'); }
                    break;
                }
                continue;
            }

            $stop = '';
            if ($budget['steps'] > 0 && $used['steps'] >= $budget['steps']) $stop = 'steps';
            elseif ($budget['seconds'] > 0 && $used['seconds'] >= $budget['seconds']) $stop = 'seconds';
            elseif ($budget['requests'] > 0 && $used['requests'] >= $budget['requests']) $stop = 'requests';
            if ($stop !== '') {
                $exhausted[$stop] = true;
                foreach ($order as $id) if ($status[$id] === 'pending') { $status[$id] = 'skipped'; $log[] = self::entry($id, $steps[$id], 'skipped', [], 'budget'); }
                break;
            }

            $wave = $this->pickWave($ready, $steps, $kinds);
            foreach ($wave as $id) {
                $step = $steps[$id];
                $out = $this->call($runner, $step, $ctx);
                $used['steps']++;
                $used['seconds'] += (int)($out['seconds'] ?? 0);
                $used['requests'] += (int)($out['requests'] ?? 0);
                $state = (string)($out['state'] ?? 'done');
                if (!in_array($state, ['done', 'failed', 'skipped'], true)) $state = 'done';
                $status[$id] = $state;
                $signals = self::signals($out, $state);
                foreach ($signals as $sig) $conditions[$id . '.' . $sig] = true;
                $note = (string)($out['note'] ?? '');
                $results[$id] = ['state' => $state, 'signals' => $signals, 'note' => $note];
                $log[] = self::entry($id, $step, $state, $signals, $note);

                foreach ($signals as $sig) {
                    if (!isset($allow[$sig])) continue;
                    if (isset($handled[$sig])) continue;
                    if (($kinds[(string)$step['kind']]['terminal'] ?? false)) continue;
                    $key = $id . '|' . $sig;
                    if (isset($replanned[$key])) continue;
                    $replanned[$key] = true;
                    if (count($replans) >= $limits['max_replans']) { $exhausted['replans'] = true; break; }
                    $replans[] = $this->replan($id, $sig, $steps, $order, $status, $kinds, count($replans) + 1);
                }
            }
            $waves[] = $wave;
        }

        $final = [];
        foreach ($order as $id) $final[] = ['id' => $id, 'kind' => (string)$steps[$id]['kind'], 'status' => $status[$id],
            'signals' => (array)($results[$id]['signals'] ?? []), 'note' => (string)($results[$id]['note'] ?? '')];
        $terminal = null;
        foreach ($order as $id) if (($kinds[(string)$steps[$id]['kind']]['terminal'] ?? false)) { $terminal = $id; break; }
        $ok = $terminal !== null && $status[$terminal] === 'done';

        $fp = $plan; $fp['steps'] = [];
        foreach ($order as $id) $fp['steps'][] = $steps[$id];

        $conds = array_keys($conditions); sort($conds);
        return ['ok' => $ok, 'terminal' => $terminal, 'steps' => $final, 'waves' => $waves,
            'parallel_max' => $waves === [] ? 0 : max(array_map('count', $waves)), 'executed' => $used['steps'],
            'conditions' => $conds, 'replans' => $replans,
            'budget' => ['limit' => $budget, 'used' => $used, 'exhausted' => array_keys($exhausted)],
            'log' => $log, 'plan_check' => $this->contract->check($fp)];
    }

    /** Волна из готовых шагов: подряд только виды с parallel_ok; первый неразделяемый шаг закрывает волну. */
    private function pickWave(array $ready, array $steps, array $kinds): array
    {
        $wave = []; $par = false;
        foreach ($ready as $id) {
            $isPar = (bool)($kinds[(string)$steps[$id]['kind']]['parallel'] ?? false);
            if ($wave === []) { $wave[] = $id; $par = $isPar; continue; }
            if ($par && $isPar) { $wave[] = $id; continue; }
            break;
        }
        return $wave;
    }

    /** Зависимости шага разрешены: все needs уже не pending и не running (провал и пропуск считаются решёнными). */
    private function needsReady(array $step, array $status): bool
    {
        foreach ((array)($step['needs'] ?? []) as $n) {
            $st = $status[(string)$n] ?? null;
            if ($st === null || $st === 'pending' || $st === 'running') return false;
        }
        return true;
    }

    /** Условие шага: 'open' — пускать; 'wait' — производитель ещё идёт; 'blocked' — код не появился, шаг пропускается. */
    private function conditionReady(array $step, array $status, array $conditions): string
    {
        $if = (string)($step['if'] ?? '');
        if ($if === '') return 'open';
        if (isset($conditions[$if])) return 'open';
        $pos = strrpos($if, '.');
        $prov = $pos === false ? $if : substr($if, 0, $pos);
        $st = $status[$prov] ?? null;
        if ($st === null || $st === 'pending' || $st === 'running') return 'wait';
        return 'blocked';
    }

    /** Исходы шага: неудача → fail; флаги gap/found/conflict и код signal (латинские коды условий). */
    private static function signals(array $out, string $state): array
    {
        $s = [];
        if ($state === 'failed') $s[] = 'fail';
        foreach (['gap', 'found', 'conflict'] as $k) if (!empty($out[$k])) $s[] = $k;
        $sig = (string)($out['signal'] ?? '');
        if ($sig !== '' && !in_array($sig, $s, true)) $s[] = $sig;
        return $s;
    }

    /** Вызвать шаг: ошибка исполнителя не роняет прогон — исход failed с кодом runner.error. */
    private function call(callable $runner, array $step, array $ctx): array
    {
        try { $out = $runner($step, $ctx); }
        catch (Throwable $e) { return ['state' => 'failed', 'signal' => 'fail', 'note' => 'runner.error']; }
        return is_array($out) ? $out : ['state' => 'done'];
    }

    /**
     * Перепланирование по исходу шага: недостающие виды шагов расширения rita_plan_gap(signal) вставляются перед
     * терминальным шагом и связываются цепочкой от шага $at; терминал получает последний вставленный в needs.
     * → { at, on, added, kinds } (added пуст, если такого расширения в данных нет).
     */
    private function replan(string $at, string $signal, array &$steps, array &$order, array &$status, array $kinds, int $seq): array
    {
        $present = [];
        foreach ($steps as $s) $present[(string)$s['kind']] = true;
        $add = [];
        foreach ($this->catalog->gapSteps($signal) as $r) {
            $k = (string)$r['kind'];
            if ($k === '' || isset($present[$k])) continue;
            $present[$k] = true;
            $add[] = $r;
        }
        $added = [];
        if ($add !== []) {
            $tIdx = count($order);
            foreach ($order as $i => $id) if (($kinds[(string)$steps[$id]['kind']]['terminal'] ?? false)) { $tIdx = $i; break; }
            $prev = $at;
            $newIds = [];
            foreach ($add as $k => $r) {
                $id = 'r' . $seq . '_' . ($k + 1);
                while (isset($steps[$id])) $id .= 'x';
                $steps[$id] = ['id' => $id, 'kind' => (string)$r['kind'], 'what' => (string)$r['what'], 'uses' => (string)$r['uses'],
                    'needs' => [$prev], 'if' => '', 'optional' => false, 'status' => 'pending'];
                $status[$id] = 'pending';
                $newIds[] = $id; $added[] = $id; $prev = $id;
            }
            array_splice($order, $tIdx, 0, $newIds);
            $tPos = $tIdx + count($newIds);
            if ($tPos < count($order)) {
                $tId = $order[$tPos];
                $tNeeds = (array)($steps[$tId]['needs'] ?? []);
                if (!in_array($prev, $tNeeds, true)) $tNeeds[] = $prev;
                $steps[$tId]['needs'] = array_values($tNeeds);
            }
        }
        return ['at' => $at, 'on' => $signal, 'added' => $added, 'kinds' => array_map(fn($r) => (string)$r['kind'], $add)];
    }

    /** Бюджет прогона: opts важнее плана, план важнее данных; <= 0 — без предела. */
    private function budgetOf(array $plan, array $opts): array
    {
        $d = $this->catalog->defaultBudget();
        $b = (array)($plan['budget'] ?? []);
        $out = [];
        foreach (['seconds', 'requests', 'steps'] as $k) {
            if (isset($opts[$k])) $out[$k] = max(0, (int)$opts[$k]);
            elseif (isset($b[$k])) $out[$k] = max(0, (int)$b[$k]);
            else $out[$k] = (int)$d[$k];
        }
        return $out;
    }

    private static function entry(string $id, array $step, string $status, array $signals, string $note): array
    {
        return ['id' => $id, 'kind' => (string)($step['kind'] ?? ''), 'status' => $status,
            'signals' => array_values($signals), 'note' => $note];
    }
}
