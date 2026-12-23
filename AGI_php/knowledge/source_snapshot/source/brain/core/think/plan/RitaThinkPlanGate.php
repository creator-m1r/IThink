<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaThinkPlanCatalog.php';
require_once __DIR__ . '/RitaThinkPlanContract.php';
require_once __DIR__ . '/RitaThinkPlanBuild.php';
require_once __DIR__ . '/RitaThinkPlanRun.php';
require_once __DIR__ . '/RitaThinkPlanTrace.php';

/**
 * Часть цикла мысли: план rita-plan/1 из вида задачи (Rita/ai-engineer/37, раздел 1; задача f10-1-1).
 *
 * Настоящий вход — цикл RitaThink (порт think): виды шагов, шаблоны и нормы читаются из данных, заготовка плана
 * собирается по шаблону вида задачи и сразу проверяется контрактом. Исполнение плана (граф, параллельность,
 * бюджет, перепланирование) — f10-1-3, живой след человеку — f10-1-4. Здесь только чтение данных, сборка и
 * проверка; русские слова приходят из rita_plan_step_kind / rita_plan_template, в PHP остаются коды и порядок.
 */
trait RitaThinkPlanGate
{
    private function planCatalog(): RitaThinkPlanCatalog { return new RitaThinkPlanCatalog($this->mem); }

    /** Виды шагов плана: имя → описание из данных. */
    public function planKinds(): array { return $this->planCatalog()->kinds(); }

    /** Виды задач, для которых есть шаблон плана. */
    public function planTaskKinds(): array { return $this->planCatalog()->taskKinds(); }

    /** Шаблон плана вида задачи: шаги по порядку с видом, портом, зависимостями и условиями. */
    public function planTemplate(string $taskKind): array { return $this->planCatalog()->template($taskKind); }

    /**
     * Собрать заготовку плана по виду задачи и проверить её контрактом. → rita-plan/1.
     * След мысли: вид задачи, число шагов, глубина и бюджет. Ошибка данных или шаблона — исключение с кодом.
     */
    public function planSkeleton(string $taskKind, string $goal, array $opts = []): array
    {
        $catalog = $this->planCatalog();
        $plan = $catalog->compose($taskKind, $goal, $opts);
        $check = (new RitaThinkPlanContract($catalog))->check($plan);
        if (!$check['ok']) throw new InvalidArgumentException('plan.contract_invalid: ' . implode(',', $check['errors']));
        $this->trace->step('plan', 'plan.compose@1', 'task=' . $taskKind . ' steps=' . count($plan['steps'])
            . ' depth=' . (int)$plan['depth'] . ' budget=' . (int)$plan['budget']['seconds'] . '/' . (int)$plan['budget']['requests']
            . ' replan=' . implode('+', (array)$plan['replan_on']));
        return $plan;
    }

    /**
     * Построить план по виду задачи и найденным пробелам разбора (RitaThinkPlanBuild) и проверить контрактом. → rita-plan/1.
     * Глубина — по сложности задачи и цене ошибки, простой вопрос — один шаг (задача f10-1-2). След мысли: вид задачи,
     * глубина, число шагов, пробелы и признак свёртывания.
     */
    public function planBuild(string $taskKind, string $goal, array $opts = []): array
    {
        $catalog = $this->planCatalog();
        $plan = (new RitaThinkPlanBuild($catalog))->build($taskKind, $goal, $opts);
        $check = (new RitaThinkPlanContract($catalog))->check($plan);
        if (!$check['ok']) throw new InvalidArgumentException('plan.contract_invalid: ' . implode(',', $check['errors']));
        $b = (array)($plan['build'] ?? []);
        $this->trace->step('plan', 'plan.build@1', 'task=' . $taskKind . ' depth=' . (int)$plan['depth']
            . ' steps=' . count($plan['steps']) . ' gaps=' . count((array)($b['gaps'] ?? []))
            . ' expanded=' . (int)($b['expanded'] ?? 0) . ' simple=' . (($b['simple'] ?? false) ? '1' : '0')
            . ' complexity=' . (string)($b['complexity'] ?? '') . ' error=' . (string)($b['error_cost'] ?? ''));
        return $plan;
    }

    /** Проверить готовый план по контракту и отметить это в следе. → { ok, errors, steps, depth }. */
    public function planCheck(array $plan): array
    {
        $check = (new RitaThinkPlanContract($this->planCatalog()))->check($plan);
        $this->trace->step('plan', 'plan.check@1', 'ok=' . ($check['ok'] ? '1' : '0') . ' err=' . count($check['errors'])
            . ' steps=' . $check['steps'], [], $check['errors'] === [] ? null : implode(',', array_slice($check['errors'], 0, 8)));
        return $check;
    }

    /**
     * Исполнить план rita-plan/1 (задача f10-1-3): граф зависимостей, параллельные шаги волной, бюджет времени и запросов,
     * перепланирование по gap/conflict/fail. Опц. `runner` в opts — свой исполнитель шага (для проверок); без него шаг
     * идёт в порт из `uses` через RitaPorts, а неизвестный порт возвращает честный код no.port. След мысли plan.run@1.
     * → результат RitaThinkPlanRun (ok, steps, waves, conditions, replans, budget, log).
     */
    public function planRun(array $plan, array $opts = []): array
    {
        $catalog = $this->planCatalog();
        $runner = $opts['runner'] ?? null;
        if (!is_callable($runner)) $runner = $this->planStepRunner();
        $res = (new RitaThinkPlanRun($catalog, new RitaThinkPlanContract($catalog)))->run($plan, $runner, $opts);
        $used = (array)($res['budget']['used'] ?? []);
        $limit = (array)($res['budget']['limit'] ?? []);
        $this->trace->step('plan', 'plan.run@1', 'ok=' . (!empty($res['ok']) ? '1' : '0')
            . ' steps=' . count((array)($res['steps'] ?? [])) . ' waves=' . count((array)($res['waves'] ?? []))
            . ' replans=' . count((array)($res['replans'] ?? []))
            . ' used=' . (int)($used['steps'] ?? 0) . '/' . (int)($limit['steps'] ?? 0)
            . ' err=' . (string)($res['error'] ?? ''));
        return $res;
    }

    /** След мысли последней реплики: шаги плана и проверок (для тестов исполнителя, задача f10-1-3). */
    public function planTrace(): array { return $this->trace->steps(); }

    /**
     * Живой след хода мысли по плану (задача f10-1-4): список шагов с человеческой фразой по исходу. Без прогона —
     * план как задуман (фраза начала шага); с результатом planRun — по исходам (пробел, находка, спор, неудача,
     * пропуск). Слова — данные rita_plan_say и plan.trace. → list<шаг следа>.
     */
    public function planTraceLive(array $plan, ?array $run = null): array
    {
        $rows = $this->planTracer()->trace($plan, $run);
        $this->trace->step('plan', 'plan.trace@1', 'steps=' . count((array)($plan['steps'] ?? []))
            . ' shown=' . count($rows) . ' run=' . ($run === null ? '0' : '1'));
        return $rows;
    }

    /**
     * Свёрнутый блок thought ответа rita-answer/1 по плану (задача f10-1-4): шаги — человеческие фразы следа,
     * признак collapsed, заголовок из данных. → { kind, collapsed, title, steps, trace }.
     */
    public function planThought(array $plan, ?array $run = null): array
    {
        $block = $this->planTracer()->thought($plan, $run);
        $this->trace->step('plan', 'plan.thought@1', 'steps=' . count((array)($block['steps'] ?? []))
            . ' collapsed=' . (!empty($block['collapsed']) ? '1' : '0'));
        return $block;
    }

    /**
     * Живой поток шагов плана для `/rita` и МИР 4D (задача f10-1-4): исполнить план и на каждый шаг позвать
     * emit(событие) — начат и закончен. Опц. `runner` — свой исполнитель шага; без него шаг идёт в порт из `uses`.
     * → { run, trace, thought, text, events }.
     */
    public function planStream(array $plan, array $opts = []): array
    {
        $runner = $opts['runner'] ?? null;
        if (!is_callable($runner)) $runner = $this->planStepRunner();
        $emit = $opts['emit'] ?? null;
        if (!is_callable($emit)) $emit = static function (array $e): void {};
        unset($opts['runner'], $opts['emit']);
        $out = $this->planTracer()->stream($plan, $runner, $emit, $opts);
        $run = (array)($out['run'] ?? []);
        $this->trace->step('plan', 'plan.stream@1', 'ok=' . (!empty($run['ok']) ? '1' : '0')
            . ' steps=' . count((array)($out['trace'] ?? [])) . ' events=' . count((array)($out['events'] ?? [])));
        return $out;
    }

    private function planTracer(): RitaThinkPlanTrace { return new RitaThinkPlanTrace($this->mem, $this->planCatalog()); }

    /** Исполнитель шага по умолчанию: порт из `uses` через RitaPorts; неизвестный порт или ошибка — исход failed. */
    private function planStepRunner(): callable
    {
        return function (array $step, array $ctx): array {
            $uses = (string)($step['uses'] ?? '');
            if ($uses === '') return ['state' => 'skipped', 'note' => 'no.port'];
            if (!isset(RitaPorts::MAP[$uses])) return ['state' => 'failed', 'signal' => 'fail', 'note' => 'no.port'];
            try { $out = $this->portCall($uses, ['step' => $step, 'goal' => (string)($ctx['goal'] ?? '')]); }
            catch (Throwable $e) { return ['state' => 'failed', 'signal' => 'fail', 'note' => 'port.error']; }
            return is_array($out) ? $out : ['state' => 'done'];
        };
    }

    /** Проверка самих данных плана: виды шагов, шаблоны и нормы базы. → { ok, errors, kinds, templates }. */
    public function planDataCheck(): array { return $this->planCatalog()->validate(); }
}
