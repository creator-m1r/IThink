<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';
require_once __DIR__ . '/../infra/RitaTrace.php';
require_once __DIR__ . '/../knowledge/rules/RitaBranch.php';
require_once dirname(__DIR__) . '/knowledge/rules/RitaExpression.php';
require_once __DIR__ . '/../reasoning/RitaProblem.php';
require_once __DIR__ . '/../ports/RitaPorts.php';

/**
 * Ядро Риты — принятие решений слоя сознания (35-CONSCIOUSNESS, раздел 17). Сердце (RitaHeart) задаёт такт и
 * выполняет работу; ядро решает, какую и как, и оценивает сделанное:
 *
 *   plan, isTask        — разложить задачу человека на шаги: вид шага — таблица consciousness.plan по основам слов,
 *                         формула, диапазоны, шаг и значения — из текста, недостающее — допущением с пометкой
 *   accept, cancel      — повестка: принять задачу в работу или снять её
 *   decide              — что делать в этом ударе: таблица consciousness.next (задача, опыт, пробел, понятие, покой)
 *   adapt               — уточнить шаг по итогам предыдущих (график — вокруг корней, перебор — по графику)
 *   judge, conclude     — проверить сырой итог шага (подстановка, граница, статус знания) и решить судьбу задачи
 *   report, list        — ответ человеку о задачах по его вопросу
 *   research…           — исследовательская задача (36-RESEARCH): модель условия, путь по сети законов, проверка
 *                         размерностью, подстановкой и вторым путём, чувствительность, ответ из вопроса с пониманием
 *                         области; проверенный путь — рецепт, подтверждённый трижды — используется без поиска
 *
 * Ядро не выполняет долгих расчётов и не ведёт расписание: это работа сердца.
 */
final class RitaCore
{
    private const MAX_ACTIVE = 20;
    private const KEEP_DONE = 50;
    private ?RitaPorts $ports = null;

    /** @param (callable(): int)|null $clock */
    public function __construct(private RitaMemory $mem, private $clock = null) {}

    private function math(array $in): mixed { return ($this->ports ??= new RitaPorts($this->mem))->port('math')->call($in); }

    private function now(): int { return $this->clock !== null ? (int)($this->clock)() : time(); }
    private static function json(mixed $v): string { return (string)json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR); }
    private static function decode(?string $v): mixed { return $v === null || $v === '' ? null : json_decode($v, true, 512, JSON_THROW_ON_ERROR); }

    // ── План ────────────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Разложить задачу на шаги. → { steps: [...] }. Вычислительный шаг без формулы — ошибка с вопросом:
     * цель не создаётся, а не зависает в ожидании.
     */
    public function plan(string $text): array
    {
        $text = trim($text);
        if ($text === '' || mb_strlen($text) > 2000) throw new InvalidArgumentException('Задача: от 1 до 2000 знаков.');
        $branch = new RitaBranch($this->mem, new RitaTrace());
        // Вид задачи — таблица consciousness.kind: система, неравенство, проценты, условие о величинах с вопросом
        // (исследование), иначе шаги по формуле. Новый вид — строка таблицы и разбор в RitaKinds.
        $system = $this->math(['op' => 'kinds.parse_system', 'text' => $text]); $ineq = $system === null ? $this->math(['op' => 'kinds.parse_inequality', 'text' => $text]) : null;
        $percent = $this->math(['op' => 'kinds.parse_percent', 'text' => $text]);
        $problem = $system === null && $ineq === null && $percent === null ? $this->problems()->model($text) : null;
        $kind = $branch->decide('consciousness.kind', ['system' => $system !== null ? 'yes' : null, 'inequality' => $ineq !== null ? 'yes' : null,
            'percent' => $percent !== null ? 'yes' : null, 'problem' => $problem !== null ? 'yes' : null]);
        $one = static fn(string $op, string $title, array $data) => ['steps' => [['op' => $op, 'text' => $text, 'title' => $title, 'data' => $data, 'assumed' => [], 'branch' => $kind['address']]]];
        switch ($kind['value']) {
            case 'research': return ['steps' => $this->researchPlan($problem)];
            case 'system': return $one('system', 'Система уравнений', $system);
            case 'inequality':
                // Выше второй степени — корни левой части точным решателем (38-EQUATIONS): у многочлена все, с точной записью.
                if ($ineq['poly'] === null) {
                    $r = $this->math(['op' => 'equation.solve', 'text' => preg_replace('/\b' . $ineq['var'] . '\b/', 'x', $ineq['f']) . ' = 0']);
                    if ($r === null || !$r['ok'] || $r['any'] || ($r['form'] ?? '') !== 'poly') throw new InvalidArgumentException('Пока решаю неравенства с многочленом; это неравенство — другого вида.');
                    $ineq['roots'] = array_map(static fn($q) => (float)$q['approx'], $r['roots']);
                    $ineq['roots_text'] = array_map(static fn($q) => (string)$q['text'], $r['roots']);
                }
                return $one('inequality', 'Неравенство', $ineq);
            case 'percent': return $one('percent', 'Задача на проценты', $percent);
        }
        $global = self::settings($text);
        $steps = []; $expr = null; $fn = null;
        $clauses = self::clauses($text); $sets = []; $formulas = [];
        foreach ($clauses as $k => $clause) { $sets[$k] = self::settings($clause); $formulas[$k] = self::expression($sets[$k]['rest']); }
        foreach ($clauses as $k => $clause) {
            if ($formulas[$k] !== null) [$expr, $fn] = $formulas[$k];
            // Формулы ещё не было — берётся первая из следующих частей («подбери a, … функция y = …»).
            elseif ($expr === null) foreach (array_slice($formulas, $k + 1) as $later) if ($later !== null) { [$expr, $fn] = $later; break; }
            $own = $sets[$k];
            $choice = $branch->decide('consciousness.plan', ['stem' => self::stems($clause)]);
            $op = $choice['value'];
            if ($op === 'none') {
                // Часть без действия уточняет следующие шаги (формула, диапазон, шаг) или, если это вопрос, идёт в мышление.
                if ($formulas[$k] === null && $own['ranges'] === [] && $own['step'] === null && $own['fixed'] === [] && preg_match('/\p{L}{2,}.*\s\p{L}{2,}/u', $clause)) {
                    $steps[] = ['op' => 'think', 'text' => $clause, 'branch' => $choice['address']];
                }
                continue;
            }
            if ($expr === null) throw new InvalidArgumentException('Для шага «' . $clause . '» нужна формула: например, «x^2 - 5x + 6 = 0» или «y = (x - 3)^2 + 1».');
            $ranges = $own['ranges'] + $global['ranges'];
            $step = $own['step'] ?? $global['step'];
            $fixed = $own['fixed'] + $global['fixed'];
            $names = array_values(array_diff(RitaExpression::names($expr), array_keys($fixed), $fn !== null ? [$fn] : []));
            $s = ['op' => $op, 'text' => $clause, 'expr' => $expr, 'fixed' => $fixed, 'step' => $step, 'branch' => $choice['address'], 'assumed' => []];
            if (in_array($op, ['minimize', 'maximize', 'optimize'], true)) {
                if ($names === []) throw new InvalidArgumentException('Для поиска лучшего значения в формуле нужен изменяемый параметр.');
                if (count($names) > 3) throw new InvalidArgumentException('Перебираю не больше трёх параметров сразу; задайте значения остальных: «при a = 2».');
                $s['vars'] = $names;
            } else {
                if (count($names) > 1) {
                    $ranged = array_values(array_intersect($names, array_keys($ranges)));
                    if (count($ranged) !== 1) throw new InvalidArgumentException('В формуле несколько неизвестных (' . implode(', ', $names) . '); задайте значения остальных: «при a = 2».');
                    throw new InvalidArgumentException('Не заданы значения: ' . implode(', ', array_diff($names, $ranged)) . '; добавьте «при … = …».');
                }
                if ($names === [] && $op === 'solve') throw new InvalidArgumentException('В уравнении нет неизвестного.');
                $s['vars'] = $names;
            }
            foreach ($s['vars'] as $v) {
                // Диапазон без имени («от 0 до 6») относится к единственному изменяемому.
                if (isset($ranges[$v])) $s['ranges'][$v] = $ranges[$v];
                elseif (count($s['vars']) === 1 && isset($ranges[''])) $s['ranges'][$v] = $ranges[''];
                else { $s['ranges'][$v] = $op === 'solve' ? [-100.0, 100.0] : [-10.0, 10.0]; $s['assumed'][] = "range:{$v}"; }
            }
            $s['ranges'] ??= [];
            $steps[] = $s;
        }
        // «Подбери …, чтобы … было наибольшим»: нейтральный перебор поглощается соседним с направлением;
        // одинокий — наименьшее значение с пометкой допущения.
        foreach ($steps as $k => $st) {
            if ($st['op'] !== 'optimize') continue;
            foreach ([$k - 1, $k + 1] as $j) {
                if (isset($steps[$j]) && in_array($steps[$j]['op'], ['minimize', 'maximize'], true) && $steps[$j]['expr'] === $st['expr']) {
                    $steps[$j]['ranges'] = $st['ranges'] + $steps[$j]['ranges'];
                    $steps[$j]['assumed'] = array_values(array_filter($steps[$j]['assumed'], static fn($a) => !str_starts_with($a, 'range:') || !isset($st['ranges'][substr($a, 6)]) || in_array($a, $st['assumed'], true)));
                    unset($steps[$k]); continue 2;
                }
            }
            $steps[$k]['op'] = 'minimize'; $steps[$k]['assumed'][] = 'direction:min';
        }
        $steps = array_values($steps);
        if ($steps === []) $steps[] = ['op' => 'think', 'text' => $text, 'branch' => null];
        if (count($steps) > 12) throw new InvalidArgumentException('В одной задаче — не больше 12 шагов.');
        return ['steps' => $steps];
    }

    /** Задача для сознания, а не разговорная реплика: есть вычисление и либо несколько шагов, либо перебор. */
    public function isTask(string $text): bool
    {
        // Условие о величинах с вопросом — задача, даже если данных не хватает: ответом будет вопрос о недостающем.
        if ($this->problems()->model($text) !== null || $this->math(['op' => 'kinds.parse_system', 'text' => $text]) !== null || $this->math(['op' => 'kinds.parse_inequality', 'text' => $text]) !== null || $this->math(['op' => 'kinds.parse_percent', 'text' => $text]) !== null) return true;
        try { $steps = $this->plan($text)['steps']; } catch (InvalidArgumentException) { return false; }
        $compute = array_filter($steps, static fn($s) => $s['op'] !== 'think');
        if ($compute === []) return false;
        return count($steps) > 1 || array_filter($compute, static fn($s) => in_array($s['op'], ['minimize', 'maximize'], true)) !== [];
    }

    /** Части задачи: по «;», «, », «затем», «потом», «после этого», « и ». */
    private static function clauses(string $text): array
    {
        $parts = preg_split('/\s*;\s*|\.\s+|,\s+|\s+(?:а\s+|и\s+)?(?:затем|потом|после\s+этого)\s+|\s+и\s+(?=\p{L})/iu', $text) ?: [];
        $out = [];
        foreach (array_map('trim', $parts) as $p) {
            if ($p === '') continue;
            // Придаточное и уточнение («чтобы …», «при …», «шаг …») — часть предыдущего действия, а не новое.
            if ($out !== [] && preg_match('/^(?:чтобы|так\s+чтобы|при|где|если|когда|с\s+шагом|шаг)\b/iu', $p)) $out[count($out) - 1] .= ', ' . $p;
            else $out[] = $p;
        }
        return $out;
    }

    /** Основы слов для таблицы ветвлений: начала каждого русского слова от трёх до семи букв. */
    public static function stems(string $text): array
    {
        preg_match_all('/[а-яё]+/u', mb_strtolower($text), $m);
        $out = [];
        foreach ($m[0] as $w) for ($n = 3, $len = mb_strlen($w); $n <= min(7, $len); $n++) $out[mb_substr($w, 0, $n)] = true;
        return array_keys($out);
    }

    private static function number(string $s): float { return (float)str_replace([',', '−'], ['.', '-'], $s); }

    /** Диапазоны «x от 0 до 6», «[0; 6]», шаг «шаг 0,5», значения «при a = 2»; rest — текст без них. */
    private static function settings(string $text): array
    {
        $num = '[-−]?\d+(?:[.,]\d+)?';
        $ranges = []; $step = null; $fixed = [];
        $text = preg_replace_callback("/(?:\\b([A-Za-z]\\w*)\\s*(?:∈|in)?\\s*)?\\[\\s*($num)\\s*;\\s*($num)\\s*\\]/u", static function ($m) use (&$ranges) {
            $ranges[$m[1] ?? ''] = [self::number($m[2]), self::number($m[3])]; return ' ';
        }, $text) ?? $text;
        $text = preg_replace_callback("/(?:\\b([A-Za-z]\\w*)\\s+)?(?:(?:меняется|изменяется|меняя|в\\s+диапазоне|на\\s+отрезке|в\\s+пределах)\\s+)?от\\s+($num)\\s+до\\s+($num)/u", static function ($m) use (&$ranges) {
            $ranges[$m[1] !== '' ? $m[1] : ''] = [self::number($m[2]), self::number($m[3])]; return ' ';
        }, $text) ?? $text;
        $text = preg_replace_callback("/шаг(?:ом)?\\s*($num)/u", static function ($m) use (&$step) { $step = abs(self::number($m[1])); return ' '; }, $text) ?? $text;
        $text = preg_replace_callback("/(^|[^A-Za-z0-9_.+\\-*\\/^()\\s=])(\\s*)([A-Za-z]\\w*)\\s*=\\s*($num)(?=\\s*$|\\s*[^\\d.\\s+\\-*\\/^(A-Za-z0-9_])/u", static function ($m) use (&$fixed) {
            $fixed[$m[3]] = self::number($m[4]); return $m[1] . $m[2];
        }, $text) ?? $text;
        foreach ($ranges as $k => [$a, $b]) {
            if (!is_finite($a) || !is_finite($b) || $a === $b) throw new InvalidArgumentException('Диапазон должен иметь разные концы.');
            if ($a > $b) $ranges[$k] = [$b, $a];
        }
        if ($step !== null && (!is_finite($step) || $step <= 0)) throw new InvalidArgumentException('Шаг должен быть больше нуля.');
        return ['ranges' => $ranges, 'step' => $step, 'fixed' => $fixed, 'rest' => $text];
    }

    /** Формула части: самый длинный проверяемый отрезок латиницы, чисел и знаков. → [выражение f, имя функции] */
    private static function expression(string $text): ?array
    {
        preg_match_all('/[A-Za-z0-9_.,+\-−*\/^()=\s²³]+/u', $text, $m);
        $best = null;
        foreach ($m[0] as $run) {
            $run = trim($run, " \t\n,.");
            if (!preg_match('/[A-Za-z]/', $run) || !preg_match('/[-+*\/^=()²³]/u', $run)) continue;
            if ($best === null || strlen($run) > strlen($best)) $best = $run;
        }
        if ($best === null) return null;
        $e = str_replace(['−', '²', '³'], ['-', '^2', '^3'], $best);
        $e = preg_replace('/(\d),(\d)/', '$1.$2', $e) ?? $e;
        $fn = null;
        if (substr_count($e, '=') > 1) throw new InvalidArgumentException('Неверное равенство: ' . $best);
        if (str_contains($e, '=')) {
            [$l, $r] = array_map('trim', explode('=', $e, 2));
            // «y = …» и «f(x) = …» — определение функции; иначе уравнение, f = левая − правая.
            if (preg_match('/^([A-Za-z]\w*)(?:\(\s*[A-Za-z]\w*\s*\))?$/', $l, $lm) && !in_array($lm[1], RitaExpression::names($r), true)) {
                $fn = $lm[1]; $e = $r;
            } else $e = $r === '0' ? $l : '(' . self::implicit($l) . ')-(' . self::implicit($r) . ')';
        }
        $e = self::implicit($e);
        // Унарный минус перед степенью: −x^2 = −(x^2), как в математике.
        $e = preg_replace('/(^|\()\s*-/', '${1}0-', $e) ?? $e;
        RitaExpression::validate($e, RitaExpression::names($e));
        return [$e, $fn];
    }

    public static function implicit(string $e): string
    {
        $e = preg_replace('/(\d)\s*([A-Za-z(])/', '$1*$2', $e) ?? $e;
        return preg_replace('/\)\s*([A-Za-z0-9(])/', ')*$1', $e) ?? $e;
    }

    // ── Повестка ────────────────────────────────────────────────────────────────────────────────────────────────

    /** Принять задачу в работу: план сразу, исполнение — ударами сердца. */
    public function accept(string $session, string $text): array
    {
        $plan = $this->plan($text);
        if ((int)$this->mem->value("SELECT COUNT(*) FROM rita_conscious_goal WHERE session_id = ? AND state = 'active'", [$session]) >= self::MAX_ACTIVE) {
            throw new InvalidArgumentException('Уже ' . self::MAX_ACTIVE . ' задач в работе; дождитесь итога или отмените одну.');
        }
        $no = (int)$this->mem->value('SELECT COALESCE(MAX(goal_no), 0) FROM rita_conscious_goal WHERE session_id = ?', [$session]) + 1;
        $now = $this->now();
        $this->mem->exec('INSERT INTO rita_conscious_goal (session_id, goal_no, goal_text, state, plan, step_no, work_state, results, evals, think_session, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 0, NULL, ?, 0, ?, ?, ?)',
            [$session, $no, trim($text), 'active', self::json($plan['steps']), '[]', 'cg' . bin2hex(random_bytes(12)), $now, $now]);
        $done = $this->mem->rows("SELECT goal_no FROM rita_conscious_goal WHERE session_id = ? AND state <> 'active' ORDER BY goal_no DESC", [$session]);
        foreach (array_slice($done, self::KEEP_DONE) as $d) $this->mem->exec('DELETE FROM rita_conscious_goal WHERE session_id = ? AND goal_no = ?', [$session, $d['goal_no']]);
        return $this->view($this->row($session, $no));
    }

    public function cancel(string $session, int $no): void
    {
        $n = $this->mem->exec("UPDATE rita_conscious_goal SET state = 'cancelled', updated_at = ? WHERE session_id = ? AND goal_no = ? AND state = 'active'", [$this->now(), $session, $no]);
        if ($n !== 1 && $this->mem->value('SELECT 1 FROM rita_conscious_goal WHERE session_id = ? AND goal_no = ?', [$session, $no]) === null) {
            throw new InvalidArgumentException('Задача не найдена.');
        }
    }

    public function nextGoal(string $session): ?array
    {
        return $this->mem->row("SELECT * FROM rita_conscious_goal WHERE session_id = ? AND state = 'active' ORDER BY goal_no LIMIT 1", [$session]);
    }

    private function row(string $session, int $no): array
    {
        return $this->mem->row('SELECT * FROM rita_conscious_goal WHERE session_id = ? AND goal_no = ?', [$session, $no]) ?? throw new InvalidArgumentException('Задача не найдена.');
    }

    /** Задачи сеанса для состояния: последние сначала. */
    public function list(string $session, int $limit = 10): array
    {
        return array_map(fn($r) => $this->view($r), $this->mem->rows('SELECT * FROM rita_conscious_goal WHERE session_id = ? ORDER BY goal_no DESC LIMIT ' . max(1, min(50, $limit)), [$session]));
    }

    private function view(array $r): array
    {
        $plan = self::decode((string)$r['plan']); $results = self::decode((string)$r['results']);
        $steps = [];
        foreach ($plan as $i => $s) {
            $res = $results[$i] ?? null;
            $steps[] = ['op' => $s['op'], 'text' => $s['text'], 'expr' => $s['expr'] ?? null,
                'state' => $res !== null ? $res['state'] : ($i === (int)$r['step_no'] && $r['state'] === 'active' ? 'running' : 'pending'),
                'result' => $res === null ? null : array_diff_key($res, ['solution' => 1])];
        }
        return ['goal' => (int)$r['goal_no'], 'text' => (string)$r['goal_text'], 'state' => (string)$r['state'], 'step' => (int)$r['step_no'],
            'evals' => (int)$r['evals'], 'answer' => $r['answer'] === null ? null : (string)$r['answer'], 'steps' => $steps,
            'created_at' => (int)$r['created_at'], 'updated_at' => (int)$r['updated_at'],
            // Готовое решение всегда можно развернуть: ход решения и ход мысли (37-SOLUTION).
            'solution' => $r['state'] === 'active' ? null : $this->math(['op' => 'solution.for_plan', 'text' => (string)$r['goal_text'], 'plan' => $plan, 'results' => $results, 'answer' => $r['answer'] === null ? null : (string)$r['answer']])];
    }

    /** Короткий ответ человеку о задачах сеанса — только когда он сам спросил. */
    public function report(string $session): string
    {
        $goals = $this->list($session, 3);
        if ($goals === []) return 'Задач в работе нет.';
        $lines = [];
        foreach ($goals as $g) {
            $state = match ($g['state']) { 'active' => 'в работе, шаг ' . ($g['step'] + 1) . ' из ' . count($g['steps']), 'done' => 'готово',
                'failed' => 'не получилось', 'cancelled' => 'отменена', default => $g['state'] };
            $lines[] = "Задача №{$g['goal']} — {$state}." . ($g['answer'] !== null ? ' ' . $g['answer'] : '');
        }
        return implode("\n", $lines);
    }

    // ── Решения по ходу работы ─────────────────────────────────────────────────────────────────────────────────

    /** Допущенный диапазон уточняется результатом предыдущего шага: график — вокруг найденных корней, перебор — по графику. */
    public function adapt(array $s, array $results): array
    {
        if (!isset($s['vars']) || count($s['vars']) !== 1) return $s;
        $v = $s['vars'][0];
        if (!in_array("range:{$v}", $s['assumed'], true)) return $s;
        $prev = null;
        foreach (array_reverse($results) as $r) if (($r['state'] ?? '') === 'done') { $prev = $r; break; }
        if ($prev === null) return $s;
        if (($prev['op'] ?? '') === 'solve' && ($prev['roots'] ?? []) !== []) {
            $lo = min($prev['roots']); $hi = max($prev['roots']); $pad = max(2.0, ($hi - $lo) / 2);
            $s['ranges'][$v] = [$lo - $pad, $hi + $pad];
        } elseif (isset($prev['ranges'][$v])) $s['ranges'][$v] = $prev['ranges'][$v];
        else return $s;
        $s['assumed'] = array_values(array_diff($s['assumed'], ["range:{$v}"]));
        $s['assumed'][] = "range:{$v}:from_previous";
        return $s;
    }

    // ── Исследование ────────────────────────────────────────────────────────────────────────────────────────────

    private ?RitaProblem $problems = null;

    public function problems(): RitaProblem { return $this->problems ??= new RitaProblem($this->mem); }

    /** Подпись задачи для рецепта: какие величины даны на каких этапах, какие изменения, что ищется. */
    public static function signature(array $p): string
    {
        $g = array_column($p['given'], 'id'); sort($g);
        $c = array_map(static fn($x) => "{$x['concept']}:{$x['op']}:{$x['from']}>{$x['to']}", $p['changes']);
        return substr(sha1(implode('|', $g) . '#' . implode('|', $c) . '#' . $p['target']['id']), 0, 32);
    }

    /**
     * План исследования: постановка → звенья пути по законам → проверка → исследование чувствительности → ответ.
     * Нет пути — задача не создаётся, человек получает вопрос о недостающем. Подтверждённый рецепт — путь из опыта.
     */
    private function researchPlan(array $p): array
    {
        $r = $this->problems();
        [$settled, $path] = $r->settle($p);
        $sig = self::signature($settled);
        $recipe = $this->mem->row("SELECT * FROM rita_conscious_recipe WHERE signature = ? AND state = 'confirmed'", [$sig]);
        if ($recipe !== null) $path = ['found' => true, 'chain' => self::decode((string)$recipe['chain'])];
        $p = $settled;
        if (!$path['found']) {
            $what = $r->title($p, $p['target']['id']);
            throw new InvalidArgumentException($path['missing'] !== []
                ? 'Чтобы найти ' . $r->title($p, $p['target']['id'], 'acc') . ', не хватает: ' . $r->missingText($p, $path['missing']) . '. Добавь это в условие.'
                : 'Не нашла законов, связывающих данные с искомым (' . $what . '). Каких сведений не хватает?');
        }
        $chain = $path['chain'];
        // Все способы решения: основной и обходы его звеньев; каждый будет пересчитан и сверен.
        $variants = array_slice($r->variants($p, $chain), 1);
        $alt = $variants[0] ?? null;
        $steps = [['op' => 'model', 'text' => 'Постановка задачи', 'problem' => $p, 'signature' => $sig, 'recipe' => $recipe !== null ? (int)$recipe['verified'] : null, 'rounds' => $path['rounds'] ?? [], 'assumed' => $p['assumed'], 'branch' => null]];
        foreach ($chain as $link) $steps[] = ['op' => 'law', 'text' => $r->title($p, $link['out']), 'link' => $link, 'assumed' => [], 'branch' => null];
        $steps[] = ['op' => 'verify', 'text' => 'Проверка', 'alt' => $alt, 'variants' => $variants, 'assumed' => [], 'branch' => null];
        $steps[] = ['op' => 'explore', 'text' => 'Исследование: от чего зависит ответ', 'assumed' => [], 'branch' => null];
        $steps[] = ['op' => 'answer', 'text' => 'Ответ', 'assumed' => [], 'branch' => null];
        return $steps;
    }

    /** Значения уже найденных звеньев задачи (СИ): данные и итоги шагов-законов. */
    public static function values(array $plan, array $results): array
    {
        $v = []; foreach ($plan[0]['problem']['given'] as $g) $v[$g['id']] = $g['value'];
        foreach ($results as $res) if (($res['op'] ?? '') === 'law' && isset($res['id'])) $v[$res['id']] = $res['si'];
        return $v;
    }

    /** Проверенный путь — в рецепты; три проверки без расхождений — рецепт подтверждён и используется без поиска. */
    private function learn(array $plan, array $results): void
    {
        $verify = null; foreach ($results as $res) if (($res['op'] ?? '') === 'verify') $verify = $res;
        if ($verify === null || ($verify['checks']['ok'] ?? false) !== true) return;
        $sig = (string)$plan[0]['signature'];
        $chain = array_values(array_map(static fn($s) => $s['link'], array_filter($plan, static fn($s) => $s['op'] === 'law')));
        $row = $this->mem->row('SELECT * FROM rita_conscious_recipe WHERE signature = ?', [$sig]);
        $now = $this->now();
        if ($row === null) {
            $this->mem->exec('INSERT INTO rita_conscious_recipe (signature, chain, target, verified, state, created_at, updated_at) VALUES (?, ?, ?, 1, ?, ?, ?)',
                [$sig, self::json($chain), $plan[0]['problem']['target']['id'], 'candidate', $now, $now]);
        } elseif (self::decode((string)$row['chain']) == $chain) {
            $n = (int)$row['verified'] + 1;
            $this->mem->exec('UPDATE rita_conscious_recipe SET verified = ?, state = ?, updated_at = ? WHERE signature = ?', [$n, $n >= 3 ? 'confirmed' : (string)$row['state'], $now, $sig]);
        }
    }

    private function judgeResearch(array $s, array $raw): array
    {
        $r = $this->problems();
        $plan = $raw['plan']; $p = $plan[0]['problem']; $results = $raw['results'];
        switch ($s['op']) {
            case 'model':
                $laws = []; foreach ($plan as $st) if ($st['op'] === 'law' && $st['link']['how'] === 'law') $laws[] = (string)$r->law($st['link']['law'])['name_ru'];
                $roles = array_values(array_filter($p['assumed'], static fn($a) => str_starts_with($a, 'role:')));
                $targetGuess = array_values(array_filter($p['assumed'], static fn($a) => str_starts_with($a, 'target:')));
                $named = array_map(fn($a) => '«' . explode('=', substr($a, 5))[0] . '» — ' . $r->name(explode('=', $a)[1]), $roles);
                $summary = 'Задача: найти ' . $r->title($p, $p['target']['id'], 'acc') . '. Дано: ' . $r->givenText($p) . '. '
                    . ($s['recipe'] !== null ? 'Путь из опыта: этот вид задачи решён и проверен ' . $s['recipe'] . ' раз(а). ' : '')
                    . 'Путь: ' . (count($plan) - 4) . ' шаг(а)' . ($laws !== [] ? ' — ' . implode(', ', array_values(array_unique($laws))) : '') . '.'
                    . ($roles !== [] ? ' Допущение: числа без названия поняты так: ' . implode(', ', $named) . '.' : '')
                    . ($targetGuess !== [] || isset($p['target']['options']) ? ' Допущение: вопрос назвал только единицу — искомое понято как ' . $r->name($p['target']['concept']) . '.' : '');
                return ['state' => 'done', 'status' => 'given', 'summary' => $summary];
            case 'law':
                $v = self::values($plan, $results) + [$s['link']['out'] => $raw['value']];
                return ['state' => 'done', 'status' => 'computed', 'id' => $s['link']['out'], 'si' => $raw['value'], 'summary' => $r->stepText($p, $s['link'], $v)];
            case 'verify':
                $tid = $p['target']['id']; $value = $raw['main'][$tid];
                $dims = abs($raw['ratio'] - 1) < 1e-9; $subst = $raw['residual'] < 1e-9;
                $vals = $raw['variant_values'] ?? ($raw['alt'] === null ? [] : [$raw['alt']]);
                $altOk = $vals === [] ? null : array_reduce($vals, static fn($ok, $x) => $ok && $x !== null && abs($x - $value) <= 1e-9 * max(1.0, abs($value)), true);
                $positive = $value > 0;
                // Избыточные данные сверены: расхождение — противоречие в условии, ответ становится гипотезой.
                $clash = array_values(array_filter($raw['consistency'], static fn($c) => abs($c['derived'] - $c['given']) > 1e-6 * max(1.0, abs($c['given']))));
                $ok = $dims && $subst && $altOk !== false && $positive;
                $parts = [$dims ? 'размерность сходится' : 'размерность НЕ сходится', $subst ? 'подстановка во все законы сходится' : 'подстановка не сходится'];
                if ($altOk !== null) $parts[] = $altOk ? (count($vals) === 1 ? 'второй, независимый путь дал то же' : 'все ' . (count($vals) + 1) . ' способа решения дали то же') : 'другой способ дал другое: ' . implode(', ', array_map(fn($x) => $x === null ? 'не вычислено' : $r->say($p, $p['target']['concept'], $x), $vals));
                if (!$positive) $parts[] = 'значение не положительное — у этой величины так не бывает';
                if ($raw['consistency'] !== [] && $clash === []) $parts[] = 'избыточные данные согласованы';
                foreach (array_slice($clash, 0, 1) as $c) $parts[] = 'данные противоречат друг другу: ' . $r->title($p, $c['id']) . ' по остальным данным ' . $r->say($p, explode('@', $c['id'])[0], $c['derived']) . ', а дано ' . $r->say($p, explode('@', $c['id'])[0], $c['given']);
                $status = !$ok ? 'unknown' : ($clash !== [] ? 'hypothesis' : ($altOk ? 'derived' : 'computed'));
                return ['state' => $ok ? 'done' : 'failed', 'status' => $status, 'checks' => ['ok' => $ok && $clash === [], 'dims' => $dims, 'substitution' => $subst, 'alt' => $altOk, 'positive' => $positive, 'clash' => count($clash)],
                    'summary' => ($ok ? 'Проверка: ' : 'Проверка не пройдена: ') . implode('; ', $parts) . '.'];
            case 'explore':
                $rows = $raw['sens']; usort($rows, static fn($a, $b) => abs($b['e']) <=> abs($a['e']));
                $named = array_map(fn($x) => $r->title($p, $x['id']) . ' → ' . ($x['d'] >= 0 ? '+' : '−') . self::fmt(round(abs($x['d']), 2)) . ' %', array_slice($rows, 0, 3));
                $strong = $rows[0] ?? null;
                $summary = $strong === null || abs($strong['e']) < 1e-9 ? 'Исследование: ответ не зависит от данных — проверь условие.'
                    : 'Исследование: если данное увеличить на 10 %, ответ изменится так: ' . implode('; ', $named) . '.';
                return ['state' => 'done', 'status' => 'computed', 'sensitivity' => $rows, 'summary' => $summary];
            case 'answer':
                $v = self::values($plan, $results); $tid = $p['target']['id'];
                // Ответ-фраза — единицы словами (E-103); формулы решения — знаками.
                $main = $r->phrase($p, $r->say($p, $p['target']['concept'], $v[$tid], $p['target']['form'], true));
                $extra = [];
                // Промежуточные величины — то, что объясняет ответ: «скорость стала 72 км/ч».
                foreach ($plan as $st) if ($st['op'] === 'law' && $st['link']['out'] !== $tid && in_array($st['link']['how'], ['law', 'change', 'sum'], true)) {
                    $extra[] = $r->title($p, $st['link']['out']) . ' — ' . $r->say($p, explode('@', $st['link']['out'])[0], $v[$st['link']['out']], null, true);
                }
                $text = $main . ($extra !== [] ? ' По пути: ' . implode(', ', $extra) . '.' : '');
                $lastLaw = null; foreach ($plan as $st) if ($st['op'] === 'law' && $st['link']['how'] === 'law') $lastLaw = $st['link']['law'];
                if ($lastLaw !== null && ($why = $r->why($lastLaw)) !== null) $text .= ' Почему так: ' . $why['cause'] . '; отсюда следует, что ' . $why['effect'] . '.';
                if (($ctx = $r->context($p)) !== null) $text .= ' ' . $ctx;
                foreach ($results as $res) if (($res['op'] ?? '') === 'verify') $text .= ' ' . match ($res['status']) {
                    'derived' => 'Ответ проверен двумя независимыми путями.',
                    'hypothesis' => 'Осторожно: данные условия противоречат друг другу, ответ — по выбранному пути, это гипотеза.',
                    default => 'Ответ проверен размерностью и подстановкой.' };
                foreach ($results as $res) if (($res['op'] ?? '') === 'explore' && ($res['sensitivity'][0] ?? null) !== null) $text .= ' Сильнее всего он зависит от величины «' . $r->title($p, $res['sensitivity'][0]['id']) . '».';
                return ['state' => 'done', 'status' => 'computed', 'value' => $v[$tid], 'summary' => $text, 'short' => $main, 'solution' => $this->math(['op' => 'solution.quantities', 'reasoner' => $r, 'plan' => $plan, 'results' => $results, 'main' => $main])];
        }
        throw new LogicException('Неизвестный шаг исследования ' . $s['op']);
    }

    // ── Выбор следующего действия ───────────────────────────────────────────────────────────────────────────────

    /**
     * Что делать в этом ударе сердца: таблица consciousness.next по состоянию сеанса.
     * → { kind, address, goal?, episode?, review?, comparison?, concept? } — выбранное действие и данные для него.
     * Задача человека раньше самопроверки; самопроверка раньше покоя.
     */
    public function decide(array $session, int $now): array
    {
        $id = (string)$session['id'];
        $goal = $this->nextGoal($id);
        $episode = $this->mem->row("SELECT turn, query, move FROM rita_episode WHERE session = ? AND turn > ? AND scope = 'in' ORDER BY turn LIMIT 1", [$id, (int)$session['episode_turn']]);
        $review = null; $comparison = null; $concept = null;
        if ($episode === null) {
            // Сравнение по запросу человека важнее фоновой перепроверки пробелов.
            $comparison = $this->mem->row("SELECT review_id, baseline, candidate FROM rita_conscious_review WHERE session_id = ? AND state = 'pending' ORDER BY created_at, review_id LIMIT 1", [$id]);
            if ($comparison === null) {
                $review = $this->mem->row("SELECT target, evidence FROM rita_conscious_candidate WHERE session_id = ? AND kind = 'knowledge_gap' AND state = 'candidate' AND next_review <= ? ORDER BY next_review, target LIMIT 1", [$id, $now]);
                if ($review === null) $concept = $this->mem->row("SELECT id, head FROM rita_concept WHERE id > ? AND status IN ('kb', 'confirmed') ORDER BY id LIMIT 1", [(string)$session['concept_cursor']]);
            }
        }
        $choice = (new RitaBranch($this->mem, new RitaTrace()))->decide('consciousness.next', ['goal' => $goal !== null ? 'yes' : null, 'episode' => $episode !== null ? 'yes' : null,
            'review' => $review !== null ? 'yes' : null, 'comparison' => $comparison !== null ? 'yes' : null, 'concept' => $concept !== null ? 'yes' : null]);
        return ['kind' => $choice['value'], 'address' => $choice['address']] + array_filter(compact('goal', 'episode', 'review', 'comparison', 'concept'), static fn($v) => $v !== null);
    }

    /** Реплика сеанса не решена: обратный разбор речи нашёл дефект, вопрос не понят или ход — уточнение. */
    public function episodeUnresolved(array $episode, bool $speechDefect): bool
    {
        return $speechDefect || preg_match('/unknown|not_understood|missing|partial/i', (string)$episode['query']) === 1 || in_array($episode['move'], ['partial', 'ask'], true);
    }

    /** Пробел понятия: ни одной подтверждённой связи, кроме рода. */
    public function isGap(int $confirmedRelations): bool { return $confirmedRelations === 0; }

    /** Сведения пробела изменились — нужна оценка; это ещё не доказанное улучшение. */
    public function gapChanged(array $evidence, int $current): bool { return $current > (int)$evidence['confirmed_relations']; }

    // ── Оценка итога шага ───────────────────────────────────────────────────────────────────────────────────────

    /**
     * Сердце принесло сырой итог шага — ядро проверяет его и решает, что принять: статус знания, замечания, сводка.
     * → { state: done|failed, status, summary, …данные }.
     */
    public function judge(array $s, array $raw): array
    {
        if (isset($raw['error'])) return ['state' => 'failed', 'status' => 'unknown', 'summary' => 'Шаг не выполнен: ' . $raw['error']];
        if (in_array($s['op'], ['model', 'law', 'verify', 'explore', 'answer'], true)) return $this->judgeResearch($s, $raw);
        if (in_array($s['op'], ['system', 'inequality', 'percent'], true)) return $this->judgeKind($s, $raw);
        return match ($s['op']) {
            'solve' => $this->judgeRoots($s, $raw),
            'table' => $this->judgeTable($s, $raw),
            'minimize', 'maximize' => $this->judgeBest($s, $raw),
            'think' => $this->judgeThink($raw),
            default => throw new LogicException('Неизвестный шаг ' . $s['op']),
        };
    }

    /** Итог мышления не сильнее его утверждений: ход answer сам по себе не подтверждает их. */
    private function judgeThink(array $raw): array
    {
        $claims = is_array($raw['claims'] ?? null) ? $raw['claims'] : [];
        $proof = []; $sources = []; $status = 'known';
        $allowed = ['known', 'derived', 'computed', 'given', 'assumed', 'hypothesis', 'unknown'];
        foreach ($claims as $claim) {
            if (!is_array($claim)) $claim = [];
            $sourceStatus = is_string($claim['status'] ?? null) ? RitaWorld::norm($claim['status']) : 'unknown';
            if (!in_array($sourceStatus, $allowed, true)) $sourceStatus = 'unknown';
            $addresses = is_array($claim['proof'] ?? null) ? array_values(array_filter($claim['proof'], 'is_string')) : [];
            if (array_key_exists('proof', $claim) && (!is_array($claim['proof']) || count($addresses) !== count($claim['proof']))) $sourceStatus = 'unknown';
            $status = RitaWorld::worst($status, $sourceStatus);
            $proof = [...$proof, ...$addresses];
            $sources[] = ['kind' => is_string($claim['kind'] ?? null) ? $claim['kind'] : '', 'status' => $sourceStatus, 'proof' => $addresses];
        }
        $reply = trim((string)($raw['reply'] ?? ''));
        if (($raw['move'] ?? null) !== 'answer' || $claims === [] || $reply === '' || !is_array($raw['defects'] ?? []) || ($raw['defects'] ?? []) !== []) $status = 'unknown';
        return ['state' => 'done', 'status' => $status, 'query' => $raw['query'] ?? null, 'summary' => $reply !== '' ? $reply : 'Ответа нет.',
            'proof' => array_values(array_unique($proof)), 'claims' => $sources, 'revision' => is_string($raw['revision'] ?? null) ? $raw['revision'] : null];
    }

    /**
     * Система, неравенство, проценты: сердце посчитало — ядро проверяет подстановкой (система — в каждое уравнение,
     * неравенство — знак в точке каждого промежутка, проценты — обратным действием) и строит развёрнутое решение.
     */
    private function judgeKind(array $s, array $raw): array
    {
        $d = $s['data'];
        switch ($s['op']) {
            case 'system':
                if ($raw['status'] !== 'one') {
                    $summary = $raw['status'] === 'none' ? 'Система несовместна: решений нет — после исключения получилось неверное равенство.' : 'У системы бесконечно много решений: уравнения зависимы.';
                    return ['state' => 'done', 'status' => 'derived', 'summary' => $summary, 'solution' => $this->math(['op' => 'solution.system', 'reasoner' => $this->problems(), 'text' => $s['text'], 'data' => $d, 'raw' => $raw, 'summary' => $summary])];
                }
                $ok = true;
                foreach ($d['A'] as $i => $row) { $lhs = 0.0; foreach ($row as $j => $a) $lhs += $a * $raw['x'][$j]; if (abs($lhs - $d['b'][$i]) > 1e-9 * max(1.0, abs($d['b'][$i]))) $ok = false; }
                $summary = implode(', ', array_map(fn($v, $x) => "{$v} = " . self::fmt($x), $d['vars'], $raw['x'])) . ($ok ? ' — проверено подстановкой в каждое уравнение.' : ' — подстановка не сходится.');
                return ['state' => $ok ? 'done' : 'failed', 'status' => $ok ? 'computed' : 'unknown', 'x' => $raw['x'], 'summary' => $summary, 'solution' => $this->math(['op' => 'solution.system', 'reasoner' => $this->problems(), 'text' => $s['text'], 'data' => $d, 'raw' => $raw, 'summary' => $summary])];
            case 'inequality':
                $iv = self::intervals($d, $raw['roots']);
                $summary = $d['var'] . ' ∈ ' . $iv['text'];
                return ['state' => 'done', 'status' => 'computed', 'intervals' => $iv, 'summary' => $summary . ' — знак проверен в точке каждого промежутка.', 'solution' => $this->math(['op' => 'solution.inequality', 'reasoner' => $this->problems(), 'text' => $s['text'], 'data' => $d, 'roots' => $raw['roots'], 'intervals' => $iv])];
            case 'percent':
                $v = $raw['value'];
                $back = match ($d['kind']) { 'of' => $v / $d['n'] * 100 - $d['p'], 'share' => $d['n'] * $v / 100 - $d['a'], 'whole' => $v * $d['p'] / 100 - $d['a'],
                    'change' => $v * (1 + ($d['up'] ? 1 : -1) * $d['p'] / 100) - $d['a'] };
                $ok = abs($back) < 1e-9 * max(1.0, abs($v));
                $summary = ['of' => 'Ответ: ' . self::fmt($v) . '.', 'share' => 'Ответ: ' . self::fmt($v) . ' %.', 'whole' => 'Число равно ' . self::fmt($v) . '.', 'change' => 'Исходное значение — ' . self::fmt($v) . '.'][$d['kind']];
                return ['state' => $ok ? 'done' : 'failed', 'status' => $ok ? 'computed' : 'unknown', 'value' => $v, 'summary' => $summary . ($ok ? ' Проверено обратным действием.' : ''), 'solution' => $this->math(['op' => 'solution.percent', 'reasoner' => $this->problems(), 'text' => $s['text'], 'data' => $d, 'value' => $v, 'summary' => $summary])];
        }
        throw new LogicException('Неизвестный вид ' . $s['op']);
    }

    /** Промежутки, где неравенство верно: знак f в точке каждого промежутка между корнями и сами корни для ≤, ≥. */
    public static function intervals(array $d, array $roots): array
    {
        $f = static fn(float $x) => RitaExpression::evaluate($d['f'], [$d['var'] => $x]);
        $holds = static fn(float $v) => match ($d['op']) { '<' => $v < -1e-12, '>' => $v > 1e-12, '≤' => $v <= 1e-12, '≥' => $v >= -1e-12 };
        $points = $roots === [] ? [0.0] : array_merge([$roots[0] - 1], array_map(static fn($a, $b) => ($a + $b) / 2, array_slice($roots, 0, -1), array_slice($roots, 1)), [end($roots) + 1]);
        $bounds = array_merge([-INF], $roots, [INF]);
        $parts = []; $signs = [];
        foreach ($points as $k => $x) {
            $v = $f($x); $signs[] = ['at' => $x, 'sign' => $v > 0 ? '+' : ($v < 0 ? '−' : '0'), 'from' => $bounds[$k], 'to' => $bounds[$k + 1]];
            if ($holds($v)) $parts[] = [$bounds[$k], $bounds[$k + 1]];
        }
        $strict = in_array($d['op'], ['<', '>'], true);
        // Нестрогое: корни входят; одиночный корень между невыполненными промежутками — отдельная точка.
        $text = []; $merged = [];
        foreach ($parts as [$a, $b]) { if ($merged !== [] && end($merged)[1] === $a && !$strict) { $merged[count($merged) - 1][1] = $b; continue; } $merged[] = [$a, $b]; }
        foreach ($merged as [$a, $b]) $text[] = ($a === -INF ? '(−∞' : ($strict ? '(' : '[') . self::fmt($a)) . '; ' . ($b === INF ? '+∞)' : self::fmt($b) . ($strict ? ')' : ']'));
        if (!$strict) foreach ($roots as $r) { $in = false; foreach ($merged as [$a, $b]) if ($r >= $a && $r <= $b) $in = true; if (!$in) $text[] = '{' . self::fmt($r) . '}'; }
        // Бесконечность в JSON не сохраняется: граница «∞» хранится как null.
        $fin = static fn($v) => is_float($v) && is_infinite($v) ? null : $v;
        return ['text' => $text === [] ? '∅ (решений нет)' : implode(' ∪ ', $text), 'parts' => array_map(static fn($p) => array_map($fin, $p), $merged),
            'signs' => array_map(static fn($x) => ['at' => $x['at'], 'sign' => $x['sign'], 'from' => $fin($x['from']), 'to' => $fin($x['to'])], $signs), 'strict' => $strict];
    }

    /** Корень принимается только после подстановки; смена знака через разрыв (1/x) — не корень. */
    private function judgeRoots(array $s, array $raw): array
    {
        $x = $s['vars'][0]; [$a, $b] = $s['ranges'][$x]; $h = (float)$raw['h'];
        $checked = [];
        foreach ($raw['roots'] as $r) {
            $v = self::f($s, [$x => $r]);
            $scale = max(1.0, abs((float)self::f($s, [$x => $r + $h])), abs((float)self::f($s, [$x => $r - $h])));
            if ($v !== null && abs($v) <= 1e-6 * $scale) $checked[] = self::clean($r);
        }
        $checked = array_values(array_unique(array_map(static fn($r) => round($r, 9), $checked), SORT_REGULAR));
        sort($checked);
        $where = in_array("range:{$x}", $s['assumed'], true) ? ' (искала на отрезке от ' . self::fmt($a) . ' до ' . self::fmt($b) . ' — допущение)' : '';
        // Табличный решатель нашёл все корни на всей прямой — отрезок не нужен; запись корня точная («(1 + √5)/2 ≈ 1,618»).
        $exact = [];
        if (isset($raw['exact'])) {
            $where = '';
            foreach ($raw['roots'] as $k => $r) $exact[(string)round($r, 9)] = $raw['exact'][$k];
        }
        $show = function (float $r) use ($exact): string {
            $t = $exact[(string)round($r, 9)] ?? null;
            return $t === null || str_replace(['-', '.'], ['−', ','], $t) === str_replace(['-', '.'], ['−', ','], self::fmt($r)) ? self::fmt($r) : "{$t} ≈ " . self::fmt($r);
        };
        $none = isset($raw['exact']) ? 'Действительных корней нет.' : "Корней на отрезке нет{$where}.";
        $summary = $checked === [] ? $none : (count($checked) === 1 ? "Корень: {$x} = " . $show($checked[0]) : 'Корни: ' . implode('; ', array_map(fn($r) => "{$x} = " . $show($r), $checked))) . ($checked === [] ? '' : ", проверено подстановкой{$where}.");
        return ['state' => 'done', 'status' => 'computed', 'roots' => $checked, 'summary' => $summary, 'rejected' => count($raw['roots']) - count($checked),
            // Развёрнутое решение уравнения: все применимые способы с шагами, сверенные с проверенными корнями.
            'solution' => $this->math(['op' => 'solution.equation', 'reasoner' => $this->problems(), 'text' => (string)($s['text'] ?? $s['expr']), 'expr' => (string)$s['expr'], 'var' => $x, 'fixed' => $s['fixed'], 'checked' => $checked])];
    }

    private function judgeTable(array $s, array $raw): array
    {
        if (array_key_exists('value', $raw)) {
            $v = $raw['value'];
            return ['state' => $v === null ? 'failed' : 'done', 'status' => $v === null ? 'unknown' : 'computed', 'value' => $v,
                'summary' => $v === null ? 'Значение не определено.' : 'Значение: ' . self::fmt($v) . '.'];
        }
        $x = $s['vars'][0]; $points = $raw['points'];
        $ok = array_values(array_filter($points, static fn($p) => $p[1] !== null));
        if ($ok === []) return ['state' => 'failed', 'status' => 'unknown', 'summary' => 'На отрезке формула нигде не определена.'];
        $ys = array_column($ok, 1);
        $lo = $ok[array_search(min($ys), $ys, true)]; $hi = $ok[array_search(max($ys), $ys, true)];
        $gaps = count($points) - count($ok);
        $summary = 'График ' . $s['expr'] . ': ' . count($points) . " точек, {$x} от " . self::fmt($points[0][0]) . ' до ' . self::fmt(end($points)[0])
            . ', наименьшее в таблице ' . self::fmt($lo[1]) . " при {$x} = " . self::fmt($lo[0]) . ', наибольшее ' . self::fmt($hi[1]) . " при {$x} = " . self::fmt($hi[0])
            . ($gaps > 0 ? ", {$gaps} точек вне области определения" : '') . ($raw['capped'] ? ', шаг увеличен до ' . self::fmt((float)$raw['h']) . ' (не больше ' . count($points) . ' точек)' : '') . '.';
        return ['state' => 'done', 'status' => 'computed', 'var' => $x, 'points' => $points, 'summary' => $summary];
    }

    /** Лучшее на границе диапазона — не окончательный ответ (hypothesis): за границей может быть лучше. */
    private function judgeBest(array $s, array $raw): array
    {
        if ($raw['best'] === null) return ['state' => 'failed', 'status' => 'unknown', 'summary' => 'В диапазоне формула нигде не определена.'];
        $max = $s['op'] === 'maximize'; $vars = $s['vars']; $best = $raw['best'];
        $value = self::f($s, $best);
        if ($value === null) return ['state' => 'failed', 'status' => 'unknown', 'summary' => 'Лучшая точка не прошла проверку подстановкой.'];
        $edge = [];
        foreach ($vars as $v) { [$a, $b] = $s['ranges'][$v]; $cell = (float)$raw['cells'][$v]; if ($best[$v] - $a < $cell / 2 || $b - $best[$v] < $cell / 2) $edge[] = $v; }
        $at = implode(', ', array_map(static fn($v) => "{$v} = " . self::fmt($best[$v]), $vars));
        $notes = [];
        foreach ($vars as $v) if (in_array("range:{$v}", $s['assumed'], true)) $notes[] = "{$v} перебирала от " . self::fmt($s['ranges'][$v][0]) . ' до ' . self::fmt($s['ranges'][$v][1]) . ' — допущение';
        if ($edge !== []) $notes[] = 'лучшее на границе диапазона по ' . implode(', ', $edge) . ' — за границей может быть ещё лучше';
        if (in_array('direction:min', $s['assumed'], true)) $notes[] = 'лучшим считаю наименьшее значение — допущение';
        $summary = ($max ? 'Наибольшее' : 'Наименьшее') . ' значение ' . self::fmt($value) . " при {$at} (перебор {$raw['total']} точек, уточнено и проверено)" . ($notes !== [] ? '; ' . implode('; ', $notes) : '') . '.';
        return ['state' => 'done', 'status' => $edge === [] ? 'computed' : 'hypothesis', 'value' => self::clean($value), 'at' => $best, 'grid_points' => $raw['total'],
            'skipped' => $raw['skipped'], 'edge' => $edge, 'summary' => $summary];
    }

    /**
     * Решение о задаче после шага: дальше, готово или провал. → { state, step_no, outcome, answer }.
     * outcome: step_done — следующий шаг; goal_done; goal_failed — шаг не удался, дальнейшие на нём строятся.
     */
    public function conclude(array $plan, array $results, int $i): array
    {
        $res = $results[$i];
        if ($res['state'] === 'failed') return ['state' => 'failed', 'step_no' => $i + 1, 'outcome' => 'goal_failed', 'answer' => self::answer($results)];
        if ($i + 1 >= count($plan)) {
            // Исследование: ответ — последний шаг, а проверенный путь — опыт на будущее.
            if ($plan[$i]['op'] === 'answer') { $this->learn($plan, $results); return ['state' => 'done', 'step_no' => $i + 1, 'outcome' => 'goal_done', 'answer' => $res['summary']]; }
            return ['state' => 'done', 'step_no' => $i + 1, 'outcome' => 'goal_done', 'answer' => self::answer($results)];
        }
        return ['state' => 'active', 'step_no' => $i + 1, 'outcome' => 'step_done', 'answer' => null];
    }

    private static function answer(array $results): string { return implode(' ', array_map(static fn($r) => $r['summary'], $results)); }

    /** Сохранить итог порции, выбранный ядром: курсор шага или принятый итог и новое состояние задачи. */
    public function record(array $g, ?array $work, array $results, array $verdict, int $evals): void
    {
        $this->mem->exec('UPDATE rita_conscious_goal SET state = ?, step_no = ?, work_state = ?, results = ?, answer = ?, evals = evals + ?, updated_at = ? WHERE session_id = ? AND goal_no = ? AND state = ?',
            [$verdict['state'], $verdict['step_no'], $work === null ? null : self::json($work), self::json($results), $verdict['answer'], $evals, $this->now(),
                $g['session_id'], $g['goal_no'], 'active']);
    }

    /** Значение формулы; деление на ноль и неопределённость — пропуск точки, а не ошибка задачи. */
    public static function f(array $s, array $vars): ?float
    {
        try { return RitaExpression::evaluate($s['expr'], $vars + $s['fixed']); }
        catch (InvalidArgumentException $e) {
            if (str_starts_with($e->getMessage(), 'Нет параметра') || str_starts_with($e->getMessage(), 'Неизвестная функция')) throw $e;
            return null;
        }
    }

    /** Убрать шум последних разрядов: 2.0000000000004 → 2. */
    public static function clean(float $v): float
    {
        $r = round($v, 9);
        return abs($r - round($r)) < 1e-9 ? (float)round($r) : $r;
    }

    public static function fmt(float $v): string
    {
        if (abs($v) < 1e-12) return '0';
        $d = max(0, 6 - (int)floor(log10(abs($v))) - 1);
        $s = number_format($v, min(9, $d), '.', '');
        // Нули отбрасываются только после запятой: 3600000 остаётся 3600000.
        if (str_contains($s, '.')) $s = rtrim(rtrim($s, '0'), '.');
        return str_replace(['.', '-'], [',', '−'], $s);
    }
}
