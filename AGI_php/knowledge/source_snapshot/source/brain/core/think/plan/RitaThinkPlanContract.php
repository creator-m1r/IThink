<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaThinkPlanCatalog.php';

/**
 * Проверка плана мысли rita-plan/1 по контракту Rita/contracts/rita-plan.json (задача f10-1-1).
 *
 * Проверяется только порядок и форма: схема, цель, вид задачи, виды шагов из данных, зависимости needs без ссылок
 * вперёд и без циклов, ответ последним шагом, бюджет и причины перепланирования из данных. Никаких русских слов
 * и норм в коде нет — причины нарушений кодами, слова плана приходят из rita_plan_template.
 */
final class RitaThinkPlanContract
{
    private RitaThinkPlanCatalog $catalog;

    public function __construct(?RitaThinkPlanCatalog $catalog = null, ?RitaMemory $mem = null)
    {
        $this->catalog = $catalog ?? new RitaThinkPlanCatalog($mem ?? throw new InvalidArgumentException('plan.memory_required'));
    }

    /**
     * Проверить план. → { ok, errors: list<код>, steps, depth }.
     * Коды нарушений: schema, goal, task_kind, steps.empty, step.id, step.duplicate, step.kind, step.needs,
     * step.cycle, step.self, terminal.last, budget, replan.
     */
    public function check(array $plan): array
    {
        $errors = [];
        if (($plan['schema'] ?? null) !== 'rita-plan/1') $errors[] = 'schema';
        if (!is_string($plan['goal'] ?? null) || trim((string)$plan['goal']) === '') $errors[] = 'goal';

        $taskKind = $plan['task_kind'] ?? null;
        $taskKinds = $this->catalog->taskKinds();
        if (!is_string($taskKind) || !in_array($taskKind, $taskKinds, true)) $errors[] = 'task_kind';

        $steps = $plan['steps'] ?? null;
        if (!is_array($steps) || $steps === []) { $errors[] = 'steps.empty'; $steps = []; }
        $kinds = $this->catalog->kinds();
        $ids = [];
        $norm = [];
        foreach ($steps as $i => $step) {
            if (!is_array($step)) { $errors[] = 'step.id'; continue; }
            $id = $step['id'] ?? null;
            if (!is_string($id) || $id === '') { $errors[] = 'step.id'; continue; }
            if (isset($ids[$id])) $errors[] = 'step.duplicate:' . $id;
            $ids[$id] = $i;
            $kind = $step['kind'] ?? null;
            if (!is_string($kind) || !isset($kinds[$kind])) $errors[] = 'step.kind:' . $id;
            $needs = $step['needs'] ?? [];
            if (!is_array($needs)) { $errors[] = 'step.needs:' . $id; $needs = []; }
            $norm[$id] = [];
            foreach ($needs as $n) {
                if (!is_string($n) || $n === '') { $errors[] = 'step.needs:' . $id; continue; }
                if ($n === $id) { $errors[] = 'step.self:' . $id; continue; }
                $norm[$id][] = $n;
            }
            if (isset($step['optional']) && !is_bool($step['optional'])) $errors[] = 'step.optional:' . $id;
            if (isset($step['if']) && !is_string($step['if'])) $errors[] = 'step.if:' . $id;
        }
        foreach ($norm as $id => $needs) foreach ($needs as $n) if (!isset($ids[$n])) $errors[] = 'step.needs:' . $id . ':' . $n;
        foreach ($this->cycles($norm) as $id) $errors[] = 'step.cycle:' . $id;

        if ($steps !== []) {
            $last = $steps[count($steps) - 1];
            $lk = is_array($last) ? ($last['kind'] ?? null) : null;
            if (!is_string($lk) || !($kinds[$lk]['terminal'] ?? false)) $errors[] = 'terminal.last';
        }

        $budget = $plan['budget'] ?? null;
        if ($budget !== null) {
            if (!is_array($budget)) $errors[] = 'budget';
            else foreach (['seconds', 'requests', 'steps'] as $k)
                if (isset($budget[$k]) && (!is_int($budget[$k]) || $budget[$k] < 0)) $errors[] = 'budget:' . $k;
        }

        if (isset($plan['depth']) && (!is_int($plan['depth']) || $plan['depth'] < 0)) $errors[] = 'depth';

        $replan = $plan['replan_on'] ?? null;
        if ($replan !== null) {
            $allowed = $this->catalog->replanCodes();
            if (!is_array($replan)) $errors[] = 'replan';
            else foreach ($replan as $c) if (!is_string($c) || !in_array($c, $allowed, true)) $errors[] = 'replan:' . (string)$c;
        }

        $errors = array_values(array_unique($errors));
        return ['ok' => $errors === [], 'errors' => $errors, 'steps' => count($steps), 'depth' => (int)($plan['depth'] ?? count($steps))];
    }

    /** Шаги, входящие в цикл зависимостей (для плана это нарушение: исполнитель не сможет начать). */
    private function cycles(array $norm): array
    {
        $state = []; $cycle = [];
        $visit = function (string $id) use (&$visit, &$state, &$cycle, $norm): void {
            if (($state[$id] ?? 0) === 2) return;
            if (($state[$id] ?? 0) === 1) { $cycle[] = $id; return; }
            $state[$id] = 1;
            foreach ($norm[$id] ?? [] as $n) if (isset($norm[$n])) $visit($n);
            $state[$id] = 2;
        };
        foreach (array_keys($norm) as $id) $visit((string)$id);
        return array_values(array_unique($cycle));
    }
}
