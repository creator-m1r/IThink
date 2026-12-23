<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/infra/RitaMemory.php';

/**
 * Каталог плана мысли rita-plan/1 (Rita/ai-engineer/37, раздел 1; задача f10-1-1).
 *
 * Виды шагов и шаблоны планов по виду задачи — строки данных rita_plan_step_kind и rita_plan_template; нормы
 * перепланирования и бюджета — rita_order (plan.replan, plan.budget). Здесь только чтение данных и сборка
 * заготовки плана: в PHP нет ни одного русского правила и ни одной готовой фразы. Кэш привязан к tableGen, чтобы
 * выученная правка таблиц была видна в следующей реплике.
 */
final class RitaThinkPlanCatalog
{
    /** @var array<string, mixed> */
    private array $cache = [];
    private string $gen = '';

    public function __construct(private RitaMemory $mem) {}

    private function gen(): void
    {
        $g = $this->mem->tableGen('rita_plan_step_kind') . '|' . $this->mem->tableGen('rita_plan_template')
            . '|' . $this->mem->tableGen('rita_plan_gap') . '|' . $this->mem->tableGen('rita_order');
        if ($g !== $this->gen) { $this->gen = $g; $this->cache = []; }
    }

    /** Виды шагов: имя вида → описание шага по данным, в порядке ord. */
    public function kinds(): array
    {
        $this->gen();
        if (isset($this->cache['kinds'])) return $this->cache['kinds'];
        $out = [];
        foreach ($this->mem->rows('SELECT kind, ord, port, title_ru, about_ru, parallel_ok, cost, terminal, source FROM rita_plan_step_kind ORDER BY ord, kind') as $r) {
            $out[(string)$r['kind']] = [
                'kind' => (string)$r['kind'], 'ord' => (int)$r['ord'], 'port' => (string)$r['port'],
                'title' => (string)$r['title_ru'], 'about' => (string)$r['about_ru'],
                'parallel' => (int)$r['parallel_ok'] === 1, 'cost' => (int)$r['cost'],
                'terminal' => (int)$r['terminal'] === 1, 'source' => (string)$r['source'],
            ];
        }
        return $this->cache['kinds'] = $out;
    }

    public function kind(string $kind): ?array { return $this->kinds()[$kind] ?? null; }

    /** Виды задач, для которых есть шаблон плана: по алфавиту, чтобы порядок не зависел от строк базы. */
    public function taskKinds(): array
    {
        $this->gen();
        if (isset($this->cache['task_kinds'])) return $this->cache['task_kinds'];
        $out = array_map('strval', array_column($this->mem->rows('SELECT DISTINCT task_kind FROM rita_plan_template ORDER BY task_kind'), 'task_kind'));
        return $this->cache['task_kinds'] = $out;
    }

    /** Шаблон вида задачи: шаги по step_no с видом, портом, зависимостями, условием и признаком необязательности. */
    public function template(string $taskKind): array
    {
        $this->gen();
        if (!isset($this->cache['templates'])) $this->cache['templates'] = [];
        if (isset($this->cache['templates'][$taskKind])) return $this->cache['templates'][$taskKind];
        $out = [];
        foreach ($this->mem->rows('SELECT task_kind, step_no, step_key, kind, what_ru, uses, needs_csv, if_gap, optional, source FROM rita_plan_template WHERE task_kind = ? ORDER BY step_no', [$taskKind]) as $r) {
            $out[] = [
                'task_kind' => (string)$r['task_kind'], 'step_no' => (int)$r['step_no'], 'step_key' => (string)$r['step_key'],
                'kind' => (string)$r['kind'], 'what' => (string)$r['what_ru'], 'uses' => (string)$r['uses'],
                'needs' => self::listOf((string)$r['needs_csv']), 'if' => (string)$r['if_gap'],
                'optional' => (int)$r['optional'] === 1, 'source' => (string)$r['source'],
            ];
        }
        return $this->cache['templates'][$taskKind] = $out;
    }

    /** Нормы плана из rita_order: ключ → значение, в порядке n. */
    public function order(string $tbl): array
    {
        $this->gen();
        $key = 'order:' . $tbl;
        if (isset($this->cache[$key])) return $this->cache[$key];
        $out = [];
        foreach ($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]) as $r)
            $out[(string)$r['key_name']] = (string)$r['dir'];
        return $this->cache[$key] = $out;
    }

    /** Причины перепланирования: коды данных plan.replan. */
    public function replanCodes(): array { return array_keys($this->order('plan.replan')); }

    /** Бюджет плана по умолчанию: числа данных plan.budget. */
    public function defaultBudget(): array
    {
        $o = $this->order('plan.budget');
        return ['seconds' => (int)($o['seconds'] ?? 0), 'requests' => (int)($o['requests'] ?? 0), 'steps' => (int)($o['steps'] ?? 0)];
    }

    /** Глубина плана по сложности задачи и цене ошибки: числа данных plan.depth (задача f10-1-2). */
    public function depthFor(string $complexity, string $errorCost): int
    {
        $o = $this->order('plan.depth');
        return (int)($o[$complexity . '.' . $errorCost] ?? $o['default'] ?? 3);
    }

    /** С какой глубины берём необязательные шаги плана: порог из данных plan.depth. */
    public function optionalMin(): int
    {
        $o = $this->order('plan.depth');
        return (int)($o['optional_min'] ?? 4);
    }

    /** Виды задач, которые при малой глубине свёртываются в один шаг: список данных plan.depth. */
    public function simpleKinds(): array
    {
        $o = $this->order('plan.depth');
        return self::listOf((string)($o['simple_kinds'] ?? ''));
    }

    /** Пределы исполнения плана: числа данных plan.run (защита от бесконечного перепланирования и волн; задача f10-1-3). */
    public function runLimits(): array
    {
        $o = $this->order('plan.run');
        return ['max_replans' => (int)($o['max_replans'] ?? 4), 'max_waves' => (int)($o['max_waves'] ?? 16)];
    }

    /** Шаги расширения по пробелу разбора: вид пробела → шаги по step_no (задача f10-1-2). */
    public function gapSteps(string $gapKind): array
    {
        $this->gen();
        $key = 'gap_steps:' . $gapKind;
        if (isset($this->cache[$key])) return $this->cache[$key];
        $out = [];
        foreach ($this->mem->rows('SELECT gap_kind, step_no, kind, what_ru, uses, source FROM rita_plan_gap WHERE gap_kind = ? ORDER BY step_no', [$gapKind]) as $r) {
            $out[] = [
                'step_key' => (string)$r['kind'], 'kind' => (string)$r['kind'], 'what' => (string)$r['what_ru'],
                'uses' => (string)$r['uses'], 'needs' => [], 'if' => '', 'optional' => false,
                'gap_kind' => (string)$r['gap_kind'], 'step_no' => (int)$r['step_no'], 'source' => (string)$r['source'],
            ];
        }
        return $this->cache[$key] = $out;
    }

    /**
     * Собрать заготовку rita-plan/1 из шаблона вида задачи. Это ещё не исполнение плана (f10-1-3): шаги получают
     * id, зависимость needs, условие if, признак optional, статус pending; бюджет и причины перепланирования — данные.
     */
    public function compose(string $taskKind, string $goal, array $opts = []): array
    {
        $tpl = $this->template($taskKind);
        if ($tpl === []) throw new InvalidArgumentException('plan.template_unknown: ' . $taskKind);
        $steps = [];
        foreach ($tpl as $r) {
            $steps[] = [
                'id' => $r['step_key'], 'kind' => $r['kind'], 'what' => $r['what'], 'uses' => $r['uses'],
                'needs' => $r['needs'], 'if' => $r['if'], 'optional' => $r['optional'], 'status' => 'pending',
            ];
        }
        $budget = $this->defaultBudget();
        foreach (['seconds', 'requests', 'steps'] as $k) if (isset($opts[$k])) $budget[$k] = (int)$opts[$k];
        $depth = isset($opts['depth']) ? (int)$opts['depth'] : count($steps);
        return [
            'schema' => 'rita-plan/1', 'goal' => trim($goal), 'task_kind' => $taskKind,
            'steps' => $steps, 'budget' => $budget, 'depth' => $depth,
            'replan_on' => $this->replanCodes(), 'source' => 'kb:rita_plan_template',
        ];
    }

    /** Проверка самих данных: шаблоны ссылаются на известные виды, зависимости — на более ранние шаги, конец — ответ. */
    public function validate(): array
    {
        $errors = [];
        $kinds = $this->kinds();
        if ($kinds === []) $errors[] = 'kinds.empty';
        $terminals = 0;
        foreach ($kinds as $k => $v) if ($v['terminal']) $terminals++;
        if ($terminals === 0) $errors[] = 'kinds.no_terminal';
        foreach ($this->taskKinds() as $tk) {
            $tpl = $this->template($tk);
            if ($tpl === []) { $errors[] = 'template.' . $tk . '.empty'; continue; }
            $seen = [];
            foreach ($tpl as $r) {
                if (!isset($kinds[$r['kind']])) $errors[] = 'template.' . $tk . '.' . $r['step_key'] . '.unknown_kind';
                foreach ($r['needs'] as $n) if (!isset($seen[$n])) $errors[] = 'template.' . $tk . '.' . $r['step_key'] . '.needs_forward:' . $n;
                $seen[$r['step_key']] = true;
            }
            $last = $tpl[count($tpl) - 1];
            if (!($kinds[$last['kind']]['terminal'] ?? false)) $errors[] = 'template.' . $tk . '.no_terminal_step';
        }
        if ($this->replanCodes() === []) $errors[] = 'replan.empty';
        return ['ok' => $errors === [], 'errors' => $errors, 'kinds' => count($kinds), 'templates' => count($this->taskKinds())];
    }

    private static function listOf(string $csv): array
    {
        $out = [];
        foreach (explode(',', $csv) as $x) { $x = trim($x); if ($x !== '' && !in_array($x, $out, true)) $out[] = $x; }
        return $out;
    }
}
