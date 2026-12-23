<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaThinkPlanCatalog.php';

/**
 * Построитель плана мысли rita-plan/1 из вида задачи и найденных пробелов разбора (Rita/ai-engineer/37 §1; задача
 * f10-1-2).
 *
 * Заготовка f10-1-1 берёт шаблон вида задачи целиком. Здесь план собирается по обстоятельствам:
 *   — пробелы разбора (коды условий вида 's1.gap') включают условные шаги шаблона (search, read) и, если шаблон
 *     сам условий не несёт, добавляют шаги расширения из данных rita_plan_gap;
 *   — глубина плана — по сложности задачи и цене ошибки (числа данных plan.depth); от глубины зависит, берём ли
 *     необязательные шаги (ask_model);
 *   — простой вопрос (вид задачи из данных plan.depth simple_kinds, малая глубина, пробелов нет) — один шаг.
 *
 * В PHP только порядок: все слова, шаги и нормы — строки rita_plan_step_kind, rita_plan_template, rita_plan_gap и
 * rita_order. Русских слов и норм здесь нет; нарушение сборки — кодом, само слово шага приходит из данных.
 */
final class RitaThinkPlanBuild
{
    private RitaThinkPlanCatalog $catalog;

    public function __construct(?RitaThinkPlanCatalog $catalog = null, ?RitaMemory $mem = null)
    {
        $this->catalog = $catalog ?? new RitaThinkPlanCatalog($mem ?? throw new InvalidArgumentException('plan.memory_required'));
    }

    /**
     * Собрать план rita-plan/1 по виду задачи, цели и обстоятельствам разбора.
     *
     * options: gaps (коды найденных пробелов, напр. 's1.gap'), complexity и error_cost ('low'|'medium'|'high'),
     * optional (брать ли необязательные шаги), seconds/requests/steps (бюджет), depth (глубина вручную).
     */
    public function build(string $taskKind, string $goal, array $opts = []): array
    {
        $gaps = self::codes((array)($opts['gaps'] ?? []));
        $complexity = self::level((string)($opts['complexity'] ?? 'medium'));
        $errorCost = self::level((string)($opts['error_cost'] ?? 'medium'));
        $depthTarget = isset($opts['depth']) ? max(0, (int)$opts['depth']) : $this->catalog->depthFor($complexity, $errorCost);
        $includeOptional = array_key_exists('optional', $opts)
            ? (bool)$opts['optional']
            : $depthTarget >= $this->catalog->optionalMin();

        $tpl = $this->catalog->template($taskKind);
        if ($tpl === []) throw new InvalidArgumentException('plan.template_unknown: ' . $taskKind);

        $hasCondition = false;
        foreach ($tpl as $r) if ($r['if'] !== '') { $hasCondition = true; break; }

        $kept = [];
        $seen = [];
        foreach ($tpl as $r) {
            if ($r['if'] !== '' && !in_array($r['if'], $gaps, true)) continue;
            if ($r['optional'] && !$includeOptional) continue;
            if (isset($seen[$r['kind']])) continue;
            $seen[$r['kind']] = true;
            $kept[] = $r;
        }

        $expanded = 0;
        if (!$hasCondition && $gaps !== []) $expanded = $this->expandByGaps($kept, $gaps, $seen);

        $simple = false;
        if ($gaps === [] && $depthTarget <= 1 && in_array($taskKind, $this->catalog->simpleKinds(), true) && count($kept) > 1) {
            $kept = [$kept[count($kept) - 1]];
            $simple = true;
        }

        $steps = $this->chain($kept);
        $budget = $this->catalog->defaultBudget();
        foreach (['seconds', 'requests', 'steps'] as $k) if (isset($opts[$k])) $budget[$k] = max(0, (int)$opts[$k]);

        return [
            'schema' => 'rita-plan/1', 'goal' => trim($goal), 'task_kind' => $taskKind,
            'steps' => $steps, 'budget' => $budget, 'depth' => count($steps),
            'replan_on' => $this->catalog->replanCodes(), 'source' => 'plan.build',
            'build' => ['complexity' => $complexity, 'error_cost' => $errorCost, 'depth_target' => $depthTarget,
                'gaps' => $gaps, 'optional' => $includeOptional, 'expanded' => $expanded, 'simple' => $simple],
        ];
    }

    /**
     * Расширить план шагами по найденным пробелам разбора, если шаблон сам условий не несёт: добавить недостающие
     * виды шагов из rita_plan_gap перед терминальным шагом и связать их в цепочку. → сколько шагов добавлено.
     */
    private function expandByGaps(array &$kept, array $gaps, array &$seen): int
    {
        $extra = [];
        foreach ($gaps as $code) {
            foreach ($this->catalog->gapSteps(self::gapKind($code)) as $g) {
                if (isset($seen[$g['kind']])) continue;
                $seen[$g['kind']] = true;
                $g['if'] = $code;
                $extra[] = $g;
            }
        }
        if ($extra === []) return 0;

        $terminal = array_pop($kept);
        $prev = $kept === [] ? '' : (string)$kept[count($kept) - 1]['step_key'];
        foreach ($extra as $i => $g) {
            $g['needs'] = $i === 0 ? ($prev === '' ? [] : [$prev]) : [(string)$extra[$i - 1]['step_key']];
            $kept[] = $g;
        }
        if ($terminal !== null) {
            $terminal['needs'] = [(string)$extra[count($extra) - 1]['step_key']];
            $kept[] = $terminal;
        }
        return count($extra);
    }

    /**
     * Собрать строки шагов: id из шаблона, needs — только из оставшихся шагов (ссылки на выброшенные негодны),
     * терминальный шаг остаётся последним по порядку шаблона. → строки rita-plan/1.
     */
    private function chain(array $kept): array
    {
        $keys = [];
        foreach ($kept as $r) $keys[(string)$r['step_key']] = true;
        $out = [];
        $seen = [];
        foreach ($kept as $r) {
            $id = (string)$r['step_key'];
            if ($id === '' || isset($seen[$id])) continue;
            $seen[$id] = true;
            $needs = [];
            foreach ((array)($r['needs'] ?? []) as $n) {
                $n = (string)$n;
                if ($n !== '' && isset($keys[$n]) && !in_array($n, $needs, true)) $needs[] = $n;
            }
            $out[] = ['id' => $id, 'kind' => (string)$r['kind'], 'what' => (string)$r['what'],
                'uses' => (string)$r['uses'], 'needs' => $needs, 'if' => (string)($r['if'] ?? ''),
                'optional' => (bool)($r['optional'] ?? false), 'status' => 'pending'];
        }
        return $out;
    }

    /** Вид пробела по коду условия: 's1.gap' → 'gap', 's3.found' → 'found'; без точки — код целиком. */
    private static function gapKind(string $code): string
    {
        $pos = strrpos($code, '.');
        return $pos === false ? $code : substr($code, $pos + 1);
    }

    /** Коды пробелов: непустые уникальные строки в порядке появления. */
    private static function codes(array $in): array
    {
        $out = [];
        foreach ($in as $x) { $x = trim((string)$x); if ($x !== '' && !in_array($x, $out, true)) $out[] = $x; }
        return $out;
    }

    /** Уровень сложности или цены ошибки: low|medium|high, иначе medium. */
    private static function level(string $x): string
    {
        return in_array($x, ['low', 'medium', 'high'], true) ? $x : 'medium';
    }
}
