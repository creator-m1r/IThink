<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaThinkPlanCatalog.php';
require_once __DIR__ . '/RitaThinkPlanRun.php';

/**
 * Живой след хода мысли для человека (Rita/ai-engineer/37 §1, 36 §4; задача f10-1-4).
 *
 * План rita-plan/1 — не только порядок работы, но и то, что человек видит: пока Рита идёт по шагам, в `/rita` и МИР 4D
 * идёт поток событий («проверяю свои знания… нашла пробел: данных нет — ищу в источниках… сверила с нормами… собираю
 * ответ»), а в ответе rita-answer/1 лежит свёрнутый блок `thought` (раскрывается по желанию). Этот модуль переводит
 * план и результат его прогона RitaThinkPlanRun в человеческие фразы: шаг × исход → фраза из данных rita_plan_say,
 * вступление/разделитель/предел показа/заголовок — rita_order plan.trace. В PHP только порядок и подстановки; русских
 * слов нет — все они строки данных.
 *
 * Живой поток: stream(plan, runner, emit) исполняет план, а на каждый шаг зовёт emit(событие) — начат и закончен;
 * события видит страница `/rita` и окно МИР 4D. Разбор результата: trace() даёт список шагов с фразой по исходу
 * (пробел, находка, спор, неудача, пропуск, бюджет), thought() — свёрнутый блок answer.thought (шаги — фразы следа),
 * text() — одну строку следа для голоса. Без прогона (run = null) след показывает план как задуман («что Рита делает»).
 *
 * Кэш чтений привязан к tableGen: правка слов в базе видна в следующей реплике без перезапуска.
 */
final class RitaThinkPlanTrace
{
    /** Запасные слова, если данные ещё не развёрнуты (ASCII): исход → фраза; подстановки {step}, {what}, {n}. */
    private const SAY_FALLBACK = [
        'start' => '{step}: {what}', 'done' => '{step}',
        'gap' => '{step}: gap', 'found' => '{step}: found', 'conflict' => '{step}: conflict',
        'fail' => '{step}: fail', 'skipped' => '{step}: skipped', 'budget' => '{step}: budget',
        'cond' => '{step}: cond', 'blocked' => '{step}: blocked', 'replan' => 'replan: {what}',
    ];

    /** @var array<string, string>|null вид|исход → фраза; прочитано один раз на ревизию данных */
    private ?array $say = null;
    /** @var array<string, string>|null слова следа plan.trace */
    private ?array $words = null;
    private string $gen = '';
    private RitaThinkPlanCatalog $catalog;

    public function __construct(private RitaMemory $mem, ?RitaThinkPlanCatalog $catalog = null)
    {
        $this->catalog = $catalog ?? new RitaThinkPlanCatalog($mem);
    }

    /** Слова следа план-трассы: вступление, разделитель, предел показа, заголовок, запасная цель, виды событий. */
    public function words(): array
    {
        $this->gen();
        return $this->words ?? [];
    }

    /** Виды событий живого потока: начало и конец шага (коды из данных). */
    public function events(): array
    {
        $w = $this->words();
        return ['start' => (string)($w['event_start'] ?? 'step.start'), 'done' => (string)($w['event_done'] ?? 'step.done')];
    }

    /**
     * Человеческая фраза шага по виду и исходу. Подстановки: {step} — название вида, {what} — что за шаг,
     * {goal} — цель плана, {n} — номер. Неизвестный исход/вид — общее слово исхода, иначе название вида.
     */
    public function phrase(array $step, string $outcome, array $vars = []): string
    {
        $kind = (string)($step['kind'] ?? '');
        $say = $this->say();
        $tpl = $say[$kind . '|' . $outcome] ?? $say['*|' . $outcome] ?? self::SAY_FALLBACK[$outcome] ?? $say['*|done'] ?? '';
        $title = (string)($this->catalog->kinds()[$kind]['title'] ?? $kind);
        $fill = [
            'step' => $title, 'title' => $title,
            'what' => (string)($step['what'] ?? ($vars['what'] ?? '')),
            'goal' => (string)($vars['goal'] ?? ''),
            'n' => (string)($vars['n'] ?? ''),
        ];
        foreach ($vars as $k => $v) if (!array_key_exists($k, $fill)) $fill[$k] = (string)$v;
        return trim(self::fill($tpl, $fill));
    }

    /**
     * Живой след плана: шаги по порядку с человеческой фразой по исходу. run — результат RitaThinkPlanRun (может быть
     * null: тогда след показывает план как задуман, фраза начала шага). → list<{id, kind, title, what, outcome, status,
     * note, phrase, needs, optional}>.
     */
    public function trace(array $plan, ?array $run = null): array
    {
        $goal = (string)($plan['goal'] ?? ($this->words()['goal_default'] ?? ''));
        $steps = [];
        foreach ((array)($plan['steps'] ?? []) as $s) if (is_array($s) && (string)($s['id'] ?? '') !== '') $steps[(string)$s['id']] = $s;

        $rows = [];
        if (is_array($run) && (array)($run['steps'] ?? []) !== []) {
            // Причины пропуска (budget/cond/blocked) лежат в журнале прогона, а не в шагах: берём их оттуда.
            $notes = [];
            foreach ((array)($run['log'] ?? []) as $e)
                if (is_array($e) && (string)($e['id'] ?? '') !== '') $notes[(string)$e['id']] = (string)($e['note'] ?? '');
            foreach ((array)$run['steps'] as $r) {
                if (!is_array($r)) continue;
                $id = (string)($r['id'] ?? '');
                $base = $steps[$id] ?? ['id' => $id, 'kind' => (string)($r['kind'] ?? '')];
                $note = $notes[$id] ?? (string)($r['note'] ?? '');
                $merged = $r; $merged['note'] = $note;
                $outcome = self::outcomeOf($merged);
                $rows[] = $this->entry($base, $outcome, $id, (string)($r['status'] ?? ''), $note, $goal);
            }
        } else {
            foreach ($steps as $id => $s) $rows[] = $this->entry($s, 'start', $id, 'pending', '', $goal);
        }
        return $rows;
    }

    /**
     * Свёрнутый блок thought ответа rita-answer/1 (36 §4): шаги — человеческие фразы следа (не больше предела показа
     * из данных), признак collapsed, заголовок из данных. → {kind:'thought', collapsed, title, steps}.
     */
    public function thought(array $plan, ?array $run = null): array
    {
        $entries = $this->trace($plan, $run);
        $max = max(1, (int)($this->words()['max_show'] ?? 9));
        $steps = [];
        foreach (array_slice($entries, 0, $max) as $e) if ((string)$e['phrase'] !== '') $steps[] = (string)$e['phrase'];
        return ['kind' => 'thought', 'collapsed' => true,
            'title' => (string)($this->words()['collapsed_title'] ?? ''),
            'steps' => $steps, 'trace' => $entries];
    }

    /** Одна строка живого следа для голоса и простого текста: вступление и фразы через разделитель из данных. */
    public function text(array $plan, ?array $run = null): string
    {
        $entries = $this->trace($plan, $run);
        $max = max(1, (int)($this->words()['max_show'] ?? 9));
        $sep = (string)($this->words()['sep'] ?? ' ');
        $lines = [];
        foreach (array_slice($entries, 0, $max) as $e) if ((string)$e['phrase'] !== '') $lines[] = (string)$e['phrase'];
        $lead = self::fill((string)($this->words()['lead'] ?? '{goal}'), ['goal' => (string)($plan['goal'] ?? '')]);
        return trim($lead === '' || $lines === [] ? implode($sep, $lines) : $lead . ' ' . implode($sep, $lines));
    }

    /**
     * Живой поток: исполнить план runner'ом, зовя emit(событие) на каждый шаг — начат (status running) и закончен
     * (исход шага). События — форма для `/rita` и МИР 4D: {type, id, kind, title, outcome, status, phrase, what}.
     * → {run, trace, thought, text, events}.
     */
    public function stream(array $plan, callable $runner, callable $emit, array $opts = []): array
    {
        $goal = (string)($plan['goal'] ?? ($this->words()['goal_default'] ?? ''));
        $ev = $this->events();
        $events = [];
        $push = function (array $e) use ($emit, &$events): void { $events[] = $e; try { $emit($e); } catch (Throwable) { } };
        $start = function (array $step) use ($push, $ev, $goal): void {
            $push(['type' => $ev['start'], 'id' => (string)($step['id'] ?? ''), 'kind' => (string)($step['kind'] ?? ''),
                'title' => (string)($this->catalog->kinds()[(string)($step['kind'] ?? '')]['title'] ?? ''),
                'status' => 'running', 'outcome' => 'start', 'what' => (string)($step['what'] ?? ''),
                'phrase' => $this->phrase($step, 'start', ['goal' => $goal])]);
        };
        $done = function (array $step, array $out) use ($push, $ev, $goal): void {
            $outcome = self::outcomeOf($out + ['status' => (string)($out['state'] ?? 'done')]);
            $push(['type' => $ev['done'], 'id' => (string)($step['id'] ?? ''), 'kind' => (string)($step['kind'] ?? ''),
                'title' => (string)($this->catalog->kinds()[(string)($step['kind'] ?? '')]['title'] ?? ''),
                'status' => (string)($out['state'] ?? 'done'), 'outcome' => $outcome, 'what' => (string)($step['what'] ?? ''),
                'phrase' => $this->phrase($step, $outcome, ['goal' => $goal])]);
        };
        $wrapped = function (array $step, array $ctx) use ($runner, $start, $done): array {
            $start($step);
            $out = $runner($step, $ctx);
            if (!is_array($out)) $out = ['state' => 'done'];
            $done($step, $out);
            return $out;
        };
        $run = (new RitaThinkPlanRun($this->catalog))->run($plan, $wrapped, $opts);
        return ['run' => $run, 'trace' => $this->trace($plan, $run), 'thought' => $this->thought($plan, $run),
            'text' => $this->text($plan, $run), 'events' => $events];
    }

    /** Запись следа одного шага. */
    private function entry(array $step, string $outcome, string $id, string $status, string $note, string $goal): array
    {
        $kind = (string)($step['kind'] ?? '');
        return ['id' => $id, 'kind' => $kind, 'title' => (string)($this->catalog->kinds()[$kind]['title'] ?? $kind),
            'what' => (string)($step['what'] ?? ''), 'outcome' => $outcome, 'status' => $status,
            'note' => $note, 'phrase' => $this->phrase($step, $outcome, ['goal' => $goal]),
            'needs' => array_values((array)($step['needs'] ?? [])), 'optional' => (bool)($step['optional'] ?? false)];
    }

    /** Исход шага по результату прогона: пропуск/неудача/пробел/спор/находка/выполнено. */
    private static function outcomeOf(array $r): string
    {
        $status = (string)($r['status'] ?? ($r['state'] ?? 'done'));
        $note = (string)($r['note'] ?? '');
        if ($status === 'skipped') return in_array($note, ['budget', 'cond', 'blocked'], true) ? $note : 'skipped';
        if ($status === 'failed') return 'fail';
        $sig = array_map('strval', (array)($r['signals'] ?? []));
        foreach (['gap', 'conflict', 'found'] as $k) if (in_array($k, $sig, true) || !empty($r[$k])) return $k;
        return 'done';
    }

    /** Фразы следа: вид|исход → слово, плюс общий '*|исход'. Читается один раз на ревизию данных. */
    private function say(): array
    {
        $this->gen();
        return $this->say ?? [];
    }

    /** Прочитать данные, если ревизия таблиц сменилась. */
    private function gen(): void
    {
        $g = $this->mem->tableGen('rita_plan_say') . '|' . $this->mem->tableGen('rita_order')
            . '|' . $this->mem->tableGen('rita_plan_step_kind');
        if ($g === $this->gen) return;
        $this->gen = $g;
        $say = [];
        try {
            foreach ($this->mem->rows('SELECT kind, outcome, say FROM rita_plan_say ORDER BY n') as $r) {
                $k = (string)$r['kind']; $o = (string)$r['outcome'];
                if ($k === '' || $o === '') continue;
                $say[$k . '|' . $o] = (string)$r['say'];
            }
        } catch (Throwable) { $say = []; }
        $this->say = $say;
        $words = [];
        try {
            foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.trace' AND version = 1 ORDER BY n") as $r)
                $words[(string)$r['key_name']] = (string)$r['dir'];
        } catch (Throwable) { $words = []; }
        $this->words = $words;
    }

    /** Подстановка {ключ} в шаблон-слово из данных. */
    private static function fill(string $tpl, array $vars): string
    {
        $search = []; $replace = [];
        foreach ($vars as $k => $v) { $search[] = '{' . $k . '}'; $replace[] = (string)$v; }
        return str_replace($search, $replace, $tpl);
    }
}
