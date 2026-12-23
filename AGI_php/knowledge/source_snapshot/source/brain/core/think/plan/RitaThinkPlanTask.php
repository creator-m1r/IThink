<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/engineer/RitaChiefEngineer.php';
require_once dirname(__DIR__, 3) . '/decision/methods/RitaMethodLibrary.php';
require_once dirname(__DIR__, 3) . '/decision/methods/RitaMethodDeterminize.php';
require_once dirname(__DIR__, 3) . '/decision/RitaJudge.php';

/**
 * Универсальный слой задач — оркестратор плана (D-483m). Один путь для любой просьбы: «рассчитай вал», «спроектируй
 * редуктор», «как закрутить гайку», «как сварить суп», «как построить автомобиль».
 *
 *   1. Осмысление: намерение — по глаголу-просьбе (данные plan.task.intents: рассчитать → calc, спроектировать → design,
 *      приготовить/построить/закрутить → make…) или по незнанию «как сделать» (how_unknown → make);
 *      контекстная область — по картине мира (RitaThinkMedium::textDomains: суп → пищевая промышленность,
 *      автомобиль → транспорт/машиностроение).
 *   2. Классификация: вид плана — маршрут «намерение@ветка области» (данные plan.task.routes, ветка — начало пути
 *      области: technology, science, everyday; «*» — любая): calc@technology → engineering, make@* → procedure…
 *   3. План: шаблон вида плана (rita_plan_template) с глубиной по сложности и цене ошибки (RitaThinkPlanBuild;
 *      цена ошибки — по виду плана и по области, данные plan.task.error_cost).
 *   4. Укомплектование и исполнение: шаги общие для всех задач, исполнитель — ответвление по виду плана и ветке
 *      области (данные plan.task.exec: «вид.шаг@путь», «вид.шаг», «*.шаг@путь», «*.шаг»; «port:<имя>» — любой порт-решатель): spec (разбор задания в СИ), chief (главный инженер), world (картина мира),
 *      given (исходные величины), search, read, model (локальная модель), verify (сверка и ответ rita-answer/1),
 *      ask_human (вопросы задания), method (библиотека методов rita_method: выбор по предусловиям и цене, расчёт формулы,
 *      допущения, проверка; нет метода — главный инженер), pass. Неудача шага перестраивает план (rita_plan_gap fail: спросить модель → сверить).
 *   5. Ответ: ход мысли по шагам, область, понятое задание, результат и вопросы человеку.
 *   6. Вложенность: исполнитель subplan (шаг «Разложить») раскрывает каждый этап найденной последовательности в свой
 *      план того же вида — рекурсивно, до предела вложенности (plan.task.nest по глубине плана) и общего бюджета
 *      прогона (plan.task.budget: шаги, запросы); у этапа свои шаги, у них — свои.
 *   7. Общая доска результатов: итог каждого шага пишется по полному пути («s4», «s5/2/s3») и виден всем следующим
 *      шагам любого уровня — исходные величины задания, найденное и предложенное раньше уходят в вопросы модели
 *      вложенных этапов («учесть результат шага 4 в шаге 18»).
 * Новая область или новый вид задач — строки данных, а не код; в PHP только порядок и десять исполнителей.
 */
trait RitaThinkPlanTask
{
    /** Состояние прогона: намерение, область, вид плана, разбор, круг главного инженера, пробел, ответ. */
    private array $taskState = [];

    private ?array $taskWords = null;

    /** Общая доска результатов прогона: путь шага → итог; видна всем уровням вложенности. */
    private array $taskBoard = [];

    /** Путь текущего плана на доске («» — верхний, «s5/2» — второй этап шага s5) и уровень вложенности. */
    private string $taskPath = '';
    private int $taskNest = 0;

    /** Израсходовано всем прогоном (все уровни): шаги и внешние запросы. */
    private array $taskUsed = ['steps' => 0, 'requests' => 0];

    private function planTaskGate(array $claims, array $sit, array $facts, array $opts = []): ?array
    {
        if (!$this->frame()->on('plan_task')) return null;
        $raw = trim($this->rawText);
        if ($raw === '' || mb_strlen($raw) > 400) return null;
        $intent = $this->taskIntent($raw, $claims);
        if ($intent === null) return null;
        $medium = new RitaThinkMedium($this->mem, $this->word);
        $domains = $medium->textDomains($raw);
        $domain = (string)($domains[0] ?? '');
        $path = $domain !== '' ? $medium->domainPath($domain) : '';
        $kind = $this->taskRoute($intent, $path);
        if ($kind === null || $this->planTemplate($kind) === []) return null;
        $s = ['intent' => $intent, 'domain' => $domain, 'path' => $path, 'kind' => $kind, 'raw' => $raw, 'spec' => null, 'chief' => null,
            'gap' => '', 'answer' => null, 'subject' => '', 'questions' => [], 'model' => 0, 'found' => 0, 'children' => [], 'depth' => 0, 'method' => null];
        $this->taskState = $s;
        $this->taskBoard = []; $this->taskPath = ''; $this->taskNest = 0; $this->taskUsed = ['steps' => 0, 'requests' => 0];
        // Сложность: инженерный разбор — по числу величин и вопросов; иначе средняя. Цена ошибки — область сильнее вида.
        $spec = $this->taskNeeds('spec') ? $this->taskSpec($raw) : null;
        $targets = count((array)($spec['spec']['targets'] ?? []));
        $complexity = $spec === null ? 'medium' : ($targets >= 2 || count((array)($spec['questions'] ?? [])) > 0 ? 'high' : 'medium');
        $cost = $this->taskMap('error_cost');
        // Цена ошибки: область (id), затем ветка пути от узкой к общей, затем вид плана.
        $errorCost = (string)($cost[$domain] ?? '');
        $pp = $path === '' ? [] : explode('/', $path);
        for ($i = count($pp); $errorCost === '' && $i > 0; $i--) $errorCost = (string)($cost[implode('/', array_slice($pp, 0, $i))] ?? '');
        if ($errorCost === '') $errorCost = (string)($cost[$kind] ?? 'medium');
        try {
            // Шлюз срабатывает, когда своего ответа нет: пробел первого шага известен заранее (данные gap_kinds) — условные
            // шаги поиска и модели входят в план сразу, и «Разложить» стоит после них, а не раньше.
            $gaps = in_array($kind, $this->taskList('gap_kinds'), true) ? ['s1.gap'] : [];
            $plan = $this->planBuild($kind, mb_substr($raw, 0, 200), ['complexity' => $complexity, 'error_cost' => $errorCost, 'gaps' => $gaps] + $this->taskNoCap());
            $this->taskState['depth'] = (int)($plan['depth'] ?? 0);
            $out = $this->planStream($plan, ['runner' => fn(array $step, array $ctx): array => $this->taskStepBoard($step)]);
        } catch (Throwable $e) {
            $this->trace->step('plan', 'plan.task@1', 'fail=' . mb_substr($e->getMessage(), 0, 120));
            return null;
        }
        $run = (array)($out['run'] ?? []);
        // Ничего не найдено, не предложено и не понято задание — прежний честный ответ (приглашение научить по шагам)
        // лучше пустого плана.
        if (!is_array($this->taskState['answer']) && $this->taskState['children'] === [] && ((array)($this->taskState['spec']['spec']['targets'] ?? [])) === []
            && !is_array($this->taskState['method'])) {
            $this->trace->step('plan', 'plan.task@1', 'empty kind=' . $kind . ' domain=' . ($domain ?: '-'));
            return null;
        }
        // Общий судья слоя решений (D-486m): результат оценивается всеми применимыми методами, решается, как с ним быть.
        $this->taskState['judge'] = $this->taskJudge($errorCost);
        $text = $this->taskReply((string)($out['text'] ?? ''), $medium);
        if ($text === '') return null;
        $this->trace->step('plan', 'plan.task@1', 'intent=' . $intent . ' domain=' . ($domain ?: '-') . ' kind=' . $kind . ' depth=' . (int)($plan['depth'] ?? 0)
            . ' steps=' . count((array)($plan['steps'] ?? [])) . ' replans=' . count((array)($run['replans'] ?? []))
            . ' chief=' . (string)($this->taskState['chief']['state'] ?? '-') . ' model=' . (int)$this->taskState['model'] . ' found=' . (int)$this->taskState['found']
            . ' board=' . count($this->taskBoard) . ' nest=' . $this->taskMaxNest() . ' used=' . $this->taskUsed['steps'] . '/' . $this->taskUsed['requests']);
        $answer = is_array($this->taskState['answer']) ? $this->taskState['answer'] : ['schema' => 'rita-answer/1', 'blocks' => []];
        $answer['plan'] = $plan;
        $answer['thought'] = $out['thought'] ?? null;
        $this->lastSeek = ['schema' => 'rita-answer/1', 'gap_id' => (string)$this->taskState['gap'], 'subject' => (string)$this->taskState['subject'],
            'plan' => $plan, 'answer' => $answer, 'trace' => (array)($out['trace'] ?? []), 'task' => ['intent' => $intent, 'domain' => $domain, 'kind' => $kind, 'judge' => $this->taskState['judge'] ?? null,
                'board' => $this->taskBoard, 'children' => $this->taskState['children']]];
        return [[
            'kind' => 'mind_text', 'roles' => ['theme' => (string)$this->taskState['subject']],
            'values' => ['text' => $text, 'plan_task' => $kind], 'rel' => null, 'polarity' => '+', 'quant' => '',
            'status' => 'known', 'proof' => $this->taskState['gap'] !== '' ? ['rita_research_gap:' . $this->taskState['gap']] : ['rita_plan:' . $kind],
        ]];
    }

    /**
     * Намерение реплики: незнание «как сделать» (вид утверждения из plan.task.unknown) или глагол-просьба из
     * plan.task.intents среди первых слов. Готовый ответ Риты не перехватывается, кроме намерений из plan.task.force
     * (инженерные просьбы — их другие ходы не решают).
     */
    private function taskIntent(string $raw, array $claims): ?string
    {
        $silent = $this->taskList('silent');
        $known = false; $kinds = [];
        foreach ($claims as $c) {
            if (!is_array($c) || in_array((string)($c['kind'] ?? ''), $silent, true)) continue;
            $kinds[] = (string)($c['kind'] ?? '');
            if (in_array((string)($c['status'] ?? ''), ['known', 'computed', 'given', 'derived'], true)) $known = true;
        }
        if (!$known) foreach ($this->taskMap('unknown') as $claimKind => $intent) if (in_array($claimKind, $kinds, true)) return $intent;
        // Есть метод библиотеки, который полностью применим к величинам реплики («сколько греть 3 л воды чайником 2 кВт») —
        // это задача на расчёт, даже без глагола-просьбы.
        if (!$known && (new RitaMethodLibrary($this->mem))->select($this->taskWord('method_kind', 'engineering'), '', $raw)['full'] !== null)
            return $this->taskWord('method_intent', 'calc');
        preg_match_all('/[\p{L}]+/u', mb_strtolower($raw), $m);
        $intents = $this->taskMap('intents');
        $force = $this->taskList('force');
        foreach (array_slice($m[0], 0, 3) as $w) {
            foreach ($this->word->analyze($w) as $a) {
                if ((string)($a['pos'] ?? '') !== 'VERB') continue;
                $i = $intents[(string)$a['lemma']] ?? null;
                if ($i !== null && (!$known || in_array($i, $force, true))) return $i;
            }
        }
        return null;
    }

    /** Вид плана по маршруту «намерение@ветка»: сначала самая длинная ветка пути области, затем «*». */
    private function taskRoute(string $intent, string $path): ?string
    {
        $routes = $this->taskMap('routes');
        $parts = $path === '' ? [] : explode('/', $path);
        for ($i = count($parts); $i > 0; $i--) {
            $k = $intent . '@' . implode('/', array_slice($parts, 0, $i));
            if (isset($routes[$k])) return $routes[$k];
        }
        return $routes[$intent . '@*'] ?? null;
    }

    /**
     * Исполнитель шага: общий шаг один для всех задач, специализация — ответвление по ветке области и виду плана
     * (данные plan.task.exec). Порядок поиска — от узкого к общему: «вид.шаг@путь области» по ветке от самой длинной,
     * «вид.шаг», «*.шаг@путь области», «*.шаг». Пример: «engineering.compute@technology/mechanical_engineering:port:solver.shaft»
     * — ответвление расчёта для машиностроения; без него — общий «*.compute».
     */
    private function taskExecutor(string $stepKind): string
    {
        $exec = $this->taskMap('exec');
        $parts = $this->taskState['path'] === '' ? [] : explode('/', (string)$this->taskState['path']);
        foreach ([$this->taskState['kind'], '*'] as $k) {
            for ($i = count($parts); $i > 0; $i--) {
                $key = $k . '.' . $stepKind . '@' . implode('/', array_slice($parts, 0, $i));
                if (isset($exec[$key])) return (string)$exec[$key];
            }
            if (isset($exec[$k . '.' . $stepKind])) return (string)$exec[$k . '.' . $stepKind];
        }
        return 'pass';
    }

    /** Нужен ли прогону исполнитель (для оценки сложности до плана). */
    private function taskNeeds(string $executor): bool
    {
        foreach ($this->planTemplate($this->taskState['kind']) as $st) if ($this->taskExecutor((string)($st['kind'] ?? '')) === $executor) return true;
        return false;
    }

    /**
     * Шаг с учётом общего бюджета прогона и записью итога на доску по полному пути. Бюджет исчерпан всеми уровнями —
     * шаг пропускается честно (budget), а не исполняется.
     */
    private function taskStepBoard(array $step): array
    {
        $b = $this->taskMap('budget');
        // Норм шагов и глубины нет (слово владельца): 0 в данных — без предела; предел, если его задать, ограничивает
        // только вложенные планы, верхний уровень доводится до ответа всегда.
        $capS = (int)($b['steps'] ?? 0); $capR = (int)($b['requests'] ?? 0);
        if ($this->taskNest > 0 && (($capS > 0 && $this->taskUsed['steps'] >= $capS) || ($capR > 0 && $this->taskUsed['requests'] >= $capR)))
            return ['state' => 'skipped', 'note' => 'task.budget'];
        $this->taskUsed['steps']++;
        $out = $this->taskStep($step);
        $this->taskUsed['requests'] += (int)($out['requests'] ?? 0);
        $key = ($this->taskPath === '' ? '' : $this->taskPath . '/') . (string)($step['id'] ?? '?');
        $this->taskBoard[$key] = ['kind' => (string)($step['kind'] ?? ''), 'exec' => $this->taskExecutor((string)($step['kind'] ?? '')),
            'state' => (string)($out['state'] ?? 'done'), 'note' => (string)($out['note'] ?? ''), 'text' => (string)($out['text'] ?? ''), 'nest' => $this->taskNest];
        return $out;
    }

    /** Исполнить шаг плана исполнителем из данных. → исход шага для RitaThinkPlanRun. */
    private function taskStep(array $step): array
    {
        $s = &$this->taskState;
        $executor = $this->taskExecutor((string)($step['kind'] ?? ''));
        // Универсальный переходник к любому порту-решателю: «port:<имя>» — ответвление шага без нового кода; порт
        // получает текст задачи и разбор задания, ответ кладётся на доску.
        if (str_starts_with($executor, 'port:')) {
            $port = substr($executor, 5);
            if (!isset(RitaPorts::MAP[$port])) return ['state' => 'failed', 'signal' => 'fail', 'note' => 'no.port ' . $port];
            try { $r = $this->portCall($port, ['text' => $s['raw']] + (is_array($s['spec']['spec'] ?? null) ? ['spec' => $s['spec']['spec']] : [])); }
            catch (Throwable) { return ['state' => 'failed', 'signal' => 'fail', 'note' => 'port.error ' . $port]; }
            return $r !== null && $r !== [] ? ['state' => 'done', 'found' => true, 'note' => 'port ' . $port] : ['state' => 'failed', 'signal' => 'fail', 'note' => 'port.empty ' . $port];
        }
        switch ($executor) {
            case 'method':
                $lib = new RitaMethodLibrary($this->mem);
                $sel = $lib->select((string)$s['kind'], (string)$s['path'], (string)$s['raw']);
                if ($sel['full'] === null && (string)$s['kind'] !== 'engineering') $sel = $lib->select('engineering', (string)$s['path'], (string)$s['raw']);
                if ($sel['full'] !== null) {
                    $res = $lib->run($sel['full']);
                    $s['method'] = ['choice' => $sel['full'], 'result' => $res];
                    if (empty($res['ok'])) return ['state' => 'failed', 'signal' => 'fail', 'note' => 'method.error ' . (string)$sel['full']['method']['id']];
                    return ['state' => 'done', 'found' => true, 'note' => 'method ' . (string)$sel['full']['method']['id'],
                        'text' => (string)$res['value'] . ' ' . (string)$res['unit']];
                }
                if ($sel['partial'] !== null) {
                    // Метод известен, но не хватает входов: спросить человека и попробовать другой путь (модель).
                    $s['method'] = ['choice' => $sel['partial'], 'result' => null];
                    foreach ($sel['partial']['need'] as $nd) $s['method_q'][] = $this->taskFill('method_need_q', ['what' => (string)(explode(',', (string)$nd['words'])[0] ?? $nd['sym']), 'unit' => (string)$nd['unit']]);
                    return ['state' => 'failed', 'signal' => 'fail', 'note' => 'method.need ' . (string)$sel['partial']['method']['id']];
                }
                // Метода нет — главный инженер (синтез схем и решатели).
                return $this->taskStepChief();
            case 'subplan':
                return $this->taskSubplans((string)($step['id'] ?? 'sx'));
            case 'spec':
                $spec = $this->taskSpec($s['raw']);
                $targets = (array)($spec['spec']['targets'] ?? []);
                $s['questions'] = array_values(array_filter(array_map(static fn($q) => is_array($q) ? (string)($q['text'] ?? '') : '', (array)($spec['questions'] ?? []))));
                return ['state' => 'done', 'found' => $targets !== [], 'gap' => $targets === [] || $s['questions'] !== [], 'note' => 'spec targets=' . count($targets)];
            case 'world':
                $this->taskEnsureGap();
                $c = $s['subject'] !== '' ? $this->world->findByName($s['subject'], []) : null;
                return $c !== null && $this->world->essence((string)$c) !== [] ? ['state' => 'done', 'found' => true, 'gap' => true, 'note' => 'world ' . $c] : ['state' => 'done', 'gap' => true, 'note' => 'world.none'];
            case 'given':
                return ((array)($s['spec']['spec']['targets'] ?? [])) !== [] ? ['state' => 'done', 'note' => 'given'] : ['state' => 'done', 'gap' => true, 'note' => 'no.given'];
            case 'chief':
                return $this->taskStepChief();
            case 'chief_inline':
                if ($s['chief'] === null) {
                    try { $s['chief'] = (new RitaChiefEngineer($this->mem))->run(['text' => $s['raw']] + (is_array($s['spec']['spec'] ?? null) ? ['spec' => $s['spec']['spec']] : [])); }
                    catch (Throwable) { $s['chief'] = ['state' => 'error']; }
                }
                $ok = is_array($s['chief']['chosen'] ?? null) || count((array)($s['chief']['pareto'] ?? [])) > 0;
                return $ok ? ['state' => 'done', 'found' => true, 'note' => 'chief.ok'] : ['state' => 'failed', 'signal' => 'fail', 'note' => 'chief.' . (string)($s['chief']['state'] ?? 'none')];
            case 'search':
                if (strtolower((string)getenv('RITA_NET')) !== 'on') return ['state' => 'failed', 'signal' => 'fail', 'note' => 'net.off'];
                $this->taskEnsureGap();
                $terms = $this->seekTerms($s['raw']);
                $n = $terms === [] ? 0 : $this->seekRun($s['gap'], $terms[0], $terms);
                $s['found'] += $n;
                return $n > 0 ? ['state' => 'done', 'found' => true, 'requests' => 1] : ['state' => 'failed', 'signal' => 'fail', 'requests' => 1, 'note' => 'search.empty'];
            case 'read':
                return $s['found'] > 0 ? ['state' => 'done', 'found' => true] : ['state' => 'skipped', 'note' => 'read.none'];
            case 'model':
                if ($s['model'] > 0) return ['state' => 'done', 'found' => true, 'note' => 'model.again'];
                $this->taskEnsureGap();
                $n = $this->seekModel($s['gap'], $s['subject'] !== '' ? $s['subject'] : $s['raw'], $this->taskModelQuestion(), true);
                $s['model'] += $n;
                if ($n > 0) {
                    // Ответ модели сразу сводится, чтобы «Разложить» и вложенные этапы видели его на доске.
                    try { $s['answer'] = (new RitaThinkSeekAnswer($this->mem))->build($s['gap'], $this->seekMainKinds()); } catch (Throwable) {}
                    // Детерминирование (f11-1-2): в инженерной задаче метод из ответа модели → формула → величины задачи и
                    // константы → проверка размерности → расчёт; своего метода не было — теперь есть проверенный.
                    if (!is_array($s['method']['result'] ?? null) && in_array((string)$s['kind'], $this->taskList('determinize_kinds'), true)) $this->taskDeterminize();
                }
                return $n > 0 ? ['state' => 'done', 'found' => true, 'requests' => 1, 'text' => $this->taskMainText()] : ['state' => 'failed', 'signal' => 'fail', 'requests' => 1, 'note' => 'model.none'];
            case 'verify':
                // Расчёт по методу сверяется своей проверкой (диапазон метода); выход за неё — спор, план перестраивается.
                if (is_array($s['method']['result'] ?? null) && !empty($s['method']['result']['ok']))
                    return !empty($s['method']['result']['check_ok']) ? ['state' => 'done', 'found' => true, 'note' => 'method.check'] : ['state' => 'done', 'conflict' => true, 'note' => 'method.check_failed'];
                if ($s['gap'] === '' || ($s['found'] + $s['model']) === 0) return ['state' => 'skipped', 'note' => 'verify.none'];
                try { $s['answer'] = (new RitaThinkSeekAnswer($this->mem))->build($s['gap'], $this->seekMainKinds()); }
                catch (Throwable) { return ['state' => 'failed', 'signal' => 'fail', 'note' => 'verify.error']; }
                return is_array($s['answer']['main'] ?? null) ? ['state' => 'done', 'found' => true] : ['state' => 'done', 'gap' => true];
            case 'ask_human':
                return $s['questions'] !== [] ? ['state' => 'done', 'gap' => true, 'note' => 'questions=' . count($s['questions'])] : ['state' => 'skipped'];
            default:
                return ['state' => 'done'];
        }
    }

    /** Вход общего судьи из доски прогона: метод (откуда, проверки, допущения), найденное, текст модели. */
    private function taskJudge(string $errorCost): array
    {
        $s = $this->taskState;
        $in = ['kind' => (string)$s['kind'], 'domain' => (string)$s['domain'], 'path' => (string)$s['path'], 'error_cost' => $errorCost, 'text' => (string)$s['raw']];
        $mm = $s['method'] ?? null;
        if (is_array($mm['result'] ?? null) && !empty($mm['result']['ok'])) {
            $fromModel = (string)($mm['choice']['method']['id'] ?? '') === 'determinized';
            $in['method'] = ['source' => $fromModel ? 'model' : 'library',
                'dims_ok' => $fromModel, 'repaired' => $fromModel && str_contains((string)($mm['choice']['method']['formula_ru'] ?? ''), (new RitaMethodDeterminize($this->mem))->word('repaired', '§')),
                'assumptions' => array_map(static fn($p) => (string)$p['note'], (array)($mm['choice']['params'] ?? []))];
            // Диапазон проверяется только у метода библиотеки: у формулы из предложения модели своего диапазона нет.
            if (!$fromModel) $in['method']['check_ok'] = !empty($mm['result']['check_ok']);
        } elseif (($s['determinize']['reason'] ?? '') === 'dims') {
            $in['method'] = ['source' => 'model', 'rejected' => true, 'assumptions' => []];
        }
        $a = $s['answer'] ?? null;
        if (is_array($a) && is_array($a['main'] ?? null) && in_array((string)($a['provenance'] ?? ''), ['found', 'verified'], true)) $in['research'] = ['s' => (float)($a['s'] ?? 0.5), 'c' => (float)($a['c'] ?? 0)];
        if ((int)$s['model'] > 0) { $in['model_text'] = $this->taskMainText(); if (!isset($in['method'])) $in['method'] = ['source' => 'model', 'assumptions' => []]; }
        try { return (new RitaJudge($this->mem, RitaVerifyClaim::make($this->mem, $this->world, $this->word)))->judge($in); }
        catch (Throwable $e) { $this->trace->step('plan', 'plan.judge@1', 'fail=' . mb_substr($e->getMessage(), 0, 100)); return []; }
    }

    /** Строка оценки судьи и что делать по его решению. */
    private function taskJudgeText(array $j): string
    {
        if ($j === [] || ($j['checks'] ?? []) === []) return '';
        $J = new RitaJudge($this->mem);
        $names = []; $marks = [];
        foreach (explode('|', $J->word('check_name')) as $p) { [$k, $v] = array_pad(explode('=', $p, 2), 2, ''); $names[$k] = $v; }
        foreach (explode('|', $J->word('mark')) as $p) { [$k, $v] = array_pad(explode('=', $p, 2), 2, ''); $marks[$k] = $v; }
        $seen = []; $items = [];
        foreach ($j['checks'] as $c) {
            $key = $c['id'] . '|' . $c['sign'];
            if (isset($seen[$key])) continue;
            $seen[$key] = true;
            $items[] = ($names[$c['id']] ?? $c['id']) . ' ' . ($marks[$c['sign']] ?? '');
        }
        $line = str_replace(['{pct}', '{checks}'], [(string)$j['pct'], implode($J->word('check_sep', ', '), $items)], $J->word('line'));
        $acts = [];
        foreach (explode('|', $J->word('action')) as $p) { [$k, $v] = array_pad(explode('=', $p, 2), 2, ''); $acts[$k] = $v; }
        $act = (string)($acts[(string)($j['action'] ?? 'act')] ?? '');
        $this->trace->step('plan', 'plan.judge@1', 's=' . $j['s'] . ' c=' . $j['c'] . ' level=' . $j['level'] . ' action=' . $j['action'] . ' checks=' . count($j['checks']));
        return trim($line . ' ' . $act);
    }

    /** Метод из ответа модели → проверяемый расчёт (RitaMethodDeterminize); итог — на доску как расчёт по методу. */
    private function taskDeterminize(): void
    {
        $s = &$this->taskState;
        $text = $this->taskMainText();
        if ($text === '') return;
        $D = new RitaMethodDeterminize($this->mem);
        $r = $D->run($text, (string)$s['raw']);
        $s['determinize'] = ['ok' => !empty($r['ok']), 'reason' => (string)($r['reason'] ?? ''), 'formula' => (string)($r['formula_src'] ?? '')];
        if (empty($r['ok'])) return;
        $note = trim(($r['repaired'] ? $D->word('repaired', '') : '') . (($r['dims_ok'] ?? false) ? ($r['repaired'] ? '; ' : '') . $D->word('units_ok', '') : ''));
        $s['method'] = ['choice' => ['method' => ['title_ru' => $D->word('title', ''), 'formula_ru' => (string)($r['formula_ru'] ?? $r['formula_src']) . ($note !== '' ? ' (' . $note . ')' : ''),
            'out_sym' => (string)(explode(' = ', (string)($r['formula_ru'] ?? ''))[0] ?: $r['lhs']), 'id' => 'determinized'], 'inputs' => $r['inputs'], 'params' => $r['params'], 'need' => []],
            'result' => ['ok' => true, 'value' => $r['value'], 'unit' => (string)$r['unit'], 'check_ok' => true, 'expr' => (string)$r['expr']]];
        $this->trace->step('plan', 'plan.determinize@1', 'lhs=' . $r['lhs'] . ' expr=' . mb_substr((string)$r['expr'], 0, 80) . ' repaired=' . ($r['repaired'] ? '1' : '0') . ' value=' . $r['value'] . ' ' . $r['unit']);
    }

    /** Круг главного инженера (синтез схем, решатели) — исполнитель «рассчитать», когда метода в библиотеке нет. */
    private function taskStepChief(): array
    {
        $s = &$this->taskState;
        if ($s['chief'] === null) {
            try { $s['chief'] = (new RitaChiefEngineer($this->mem))->run(['text' => $s['raw']] + (is_array($s['spec']['spec'] ?? null) ? ['spec' => $s['spec']['spec']] : [])); }
            catch (Throwable) { $s['chief'] = ['state' => 'error']; }
        }
        $ok = is_array($s['chief']['chosen'] ?? null) || count((array)($s['chief']['pareto'] ?? [])) > 0;
        return $ok ? ['state' => 'done', 'found' => true, 'note' => 'chief.ok'] : ['state' => 'failed', 'signal' => 'fail', 'note' => 'chief.' . (string)($s['chief']['state'] ?? 'none')];
    }

    /**
     * Вопрос модели: реплика (или этап) с видом плана и областью (данные model_ask) и тем, что уже известно с доски —
     * исходные величины задания и этап-родитель вложенного плана (контекст ранних шагов для поздних).
     */
    private function taskModelQuestion(): string
    {
        $s = $this->taskState;
        $tpl = $this->taskWord('model_ask.' . ($this->taskNest > 0 ? 'sub' : $s['kind']), $this->taskWord('model_ask', '{question}'));
        $known = [];
        foreach ((array)($s['spec']['spec']['targets'] ?? []) as $t) $known[] = trim($this->taskConceptName((string)($t['concept'] ?? '')) . ' ' . (string)($t['raw'] ?? ''));
        if (($s['parent'] ?? '') !== '') $known[] = (string)$s['parent'];
        $q = trim(str_replace(['{question}', '{domain}', '{parent}'], [$s['raw'], (string)($this->taskDomainName(new RitaThinkMedium($this->mem, $this->word)) ?: ''), (string)($s['parent'] ?? '')], $tpl));
        $k = array_values(array_filter($known));
        return $k === [] ? $q : trim($q . ' ' . $this->taskFill('model_known', ['known' => implode('; ', $k)]));
    }

    /** Текст главного утверждения ответа (предложение модели или найденное) — для доски и разложения. */
    private function taskMainText(): string
    {
        $m = $this->taskState['answer']['main'] ?? null;
        return is_array($m) ? trim((string)($m['value'] ?? $m['text'] ?? '')) : '';
    }

    private function taskMaxNest(): int
    {
        $n = 0;
        foreach ($this->taskBoard as $r) $n = max($n, (int)($r['nest'] ?? 0));
        return $n;
    }

    /**
     * «Разложить» (subplan): этапы найденной последовательности (нумерованные пункты, иначе предложения) → по каждому
     * вложенный план того же вида со своей доской-веткой «путь/этап». Предел вложенности — по глубине плана
     * (plan.task.nest: «глубина:уровни»), этапов — max_children; общий бюджет прогона общий для всех уровней.
     */
    private function taskSubplans(string $stepId): array
    {
        $parent = $this->taskState;
        $limits = $this->taskMap('nest');
        // Раскрытие останавливается по смыслу, а не по счётчику: этап элементарен (одно действие), разложение повторяет
        // этап, подэтапов меньше двух. Предохранитель глубины (nest_guard) — только от зацикливания при ошибке.
        $guard = (int)$this->taskWord('nest_guard', '8');
        if ($this->taskNest >= $guard) { $this->trace->step('plan', 'plan.task@1', 'nest.guard=' . $guard . ' path=' . $this->taskPath); return ['state' => 'skipped', 'note' => 'nest.guard']; }
        if ($this->taskNest > 0 && $this->taskElementary((string)$parent['raw'], (string)($parent['parent'] ?? ''))) return ['state' => 'skipped', 'note' => 'nest.elementary'];
        $stages = $this->taskStages($this->taskMainText());
        $stages = array_values(array_filter($stages, fn($x) => !$this->taskSame($x, (string)$parent['raw'])));
        if (count($stages) < 2) return ['state' => 'skipped', 'note' => 'nest.no_stages'];
        $cap = (int)$this->taskWord('max_children', '0');
        if ($cap > 0) $stages = array_slice($stages, 0, $cap);
        $savePath = $this->taskPath; $saveNest = $this->taskNest;
        $children = [];
        foreach ($stages as $i => $stage) {
            $this->taskPath = ($savePath === '' ? '' : $savePath . '/') . $stepId . '/' . ($i + 1);
            $this->taskNest = $saveNest + 1;
            $this->taskState = ['intent' => $parent['intent'], 'domain' => $parent['domain'], 'path' => $parent['path'], 'kind' => $parent['kind'],
                'raw' => $stage, 'spec' => $parent['spec'], 'chief' => null, 'gap' => '', 'answer' => null, 'subject' => $parent['subject'],
                'questions' => [], 'model' => 0, 'found' => 0, 'children' => [], 'depth' => max(1, (int)$parent['depth'] - 1),
                'parent' => mb_substr((string)$parent['raw'], 0, 160)];
            try {
                $plan = $this->planBuild($parent['kind'], mb_substr($stage, 0, 200), $this->taskNoCap() + ['depth' => $this->taskState['depth'],
                    'gaps' => in_array($parent['kind'], $this->taskList('gap_kinds'), true) ? ['s1.gap'] : []]);
                $this->planRun($plan, ['runner' => fn(array $st, array $ctx): array => $this->taskStepBoard($st)]);
            } catch (Throwable) {}
            $children[] = ['stage' => $stage, 'text' => $this->taskMainText(), 'children' => $this->taskState['children'], 'path' => $this->taskPath];
        }
        $this->taskState = $parent; $this->taskPath = $savePath; $this->taskNest = $saveNest;
        $this->taskState['children'] = $children;
        return ['state' => 'done', 'found' => true, 'note' => 'stages=' . count($children)];
    }

    /**
     * Этап элементарен — одно конкретное действие: коротко (данные elementary_words) и начинается с глагола, у которого в
     * картине мира есть действие, — раскрывать его дальше незачем.
     */
    private function taskElementary(string $stage, string $goal = ''): bool
    {
        preg_match_all('/[\p{L}]+/u', mb_strtolower($stage), $m);
        if (count($m[0]) === 0) return true;
        if (count($m[0]) <= (int)$this->taskWord('elementary_words', '6'))
            foreach ($this->word->analyze($m[0][0]) as $a) if ((string)($a['pos'] ?? '') === 'VERB' && $this->world->actionsOfVerb((string)$a['lemma']) !== []) return true;
        // Судья по смыслу — строгий вопрос «ДА/НЕТ» локальной модели (её сильная сторона, E-196m): одно ли это простое
        // действие для этой задачи. Модель недоступна — этап считается составным (раскрытие продолжается).
        $q = $this->taskFill('elementary_ask', ['stage' => $stage, 'goal' => $goal]);
        if ($q === '') return false;
        // Вопрос судье — «нужно ли разбивать?»: раскрывается только этап, про который сказано «да».
        $split = $this->taskYesNo($q);
        $this->taskUsed['requests']++;
        return $split === false;
    }

    /** Строгий вопрос «да/нет» живой локальной модели (протокол Ollama); ответы — данные judge_yes/judge_no. → true/false, null — модель недоступна. */
    private function taskYesNo(string $question): ?bool
    {
        $live = strtolower((string)getenv('RITA_NET')) === 'on' || strtolower((string)getenv('RITA_MODEL')) === 'on';
        if (!$live) return null;
        $host = rtrim(trim((string)getenv('OLLAMA_HOST')) ?: 'http://127.0.0.1:11434', '/');
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'timeout' => 60, 'ignore_errors' => true, 'header' => "Content-Type: application/json\r\n",
            'content' => json_encode(['model' => $this->taskWord('judge_model', 'alice'), 'stream' => false, 'options' => ['temperature' => 0, 'num_predict' => 20],
                'format' => ['type' => 'object', 'required' => ['answer'], 'properties' => ['answer' => ['type' => 'string', 'enum' => [$this->taskWord('judge_yes', 'yes'), $this->taskWord('judge_no', 'no')]]]],
                'messages' => [['role' => 'system', 'content' => $this->taskWord('judge_system', '')], ['role' => 'user', 'content' => $question]]], JSON_UNESCAPED_UNICODE)]]);
        $raw = @file_get_contents($host . '/api/chat', false, $ctx);
        if (!is_string($raw)) return null;
        $j = json_decode($raw, true);
        $c = json_decode((string)($j['message']['content'] ?? ''), true);
        $a = is_array($c) ? (string)($c['answer'] ?? '') : (string)($j['message']['content'] ?? '');
        return $a === '' ? null : str_contains($a, $this->taskWord('judge_yes', 'yes'));
    }

    /** Этап повторяет родителя: совпадают значимые слова (основы) на 80 % и больше. */
    private function taskSame(string $a, string $b): bool
    {
        $w = static function (string $x): array {
            preg_match_all('/[\p{L}]{4,}/u', mb_strtolower($x), $m);
            return array_values(array_unique(array_map(static fn($t) => mb_substr($t, 0, 5), $m[0])));
        };
        $x = $w($a); $y = $w($b);
        if ($x === [] || $y === []) return false;
        return count(array_intersect($x, $y)) / max(count($x), 1) >= 0.8;
    }

    /** Этапы текста: нумерованные пункты «1. …», иначе строки, иначе предложения. */
    private function taskStages(string $text): array
    {
        $text = trim($text);
        if ($text === '') return [];
        $parts = preg_split('/(?:^|\s)\d{1,2}[.)]\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        if (count($parts) < 2) $parts = preg_split('/\n+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        if (count($parts) < 2) $parts = preg_split('/(?<=[.!?])\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        $out = [];
        foreach ($parts as $p) { $p = trim($p, " \t\n;:-—"); if (mb_strlen($p) >= 4 && mb_strlen($p) <= 300) $out[] = $p; }
        return $out;
    }

    /** Нумерованная лестница этапов вложенных планов: «1. этап — суть; 1.1 …». */
    private function taskLadder(array $children, string $prefix = ''): array
    {
        $lines = [];
        foreach ($children as $i => $c) {
            $no = $prefix . ($i + 1);
            $lines[] = $no . '. ' . rtrim((string)$c['stage'], '.') . '.';
            if (!empty($c['children'])) { $lines = array_merge($lines, $this->taskLadder((array)$c['children'], $no . '.')); continue; }
            // Листовой этап: его собственные шаги из ответа вложенного плана — следующей ступенью лестницы.
            foreach ($this->taskStages((string)($c['text'] ?? '')) as $j => $leaf) if (!$this->taskSame($leaf, (string)$c['stage'])) $lines[] = $no . '.' . ($j + 1) . '. ' . rtrim($leaf, '.') . '.';
        }
        return $lines;
    }

    /** Разбор инженерного задания (порт eng.spec) один раз за прогон. */
    private function taskSpec(string $raw): ?array
    {
        if (is_array($this->taskState['spec'] ?? null)) return $this->taskState['spec'];
        try { $spec = $this->portCall('eng.spec', ['text' => $raw]); } catch (Throwable) { $spec = null; }
        $this->taskState['spec'] = is_array($spec) ? $spec : null;
        return $this->taskState['spec'];
    }

    /** Пробел исследования задачи (для поиска и модели) — один на прогон; тема — первое слово разбора. */
    private function taskEnsureGap(): void
    {
        if ($this->taskState['gap'] !== '') return;
        $terms = $this->seekTerms($this->taskState['raw']);
        $this->taskState['subject'] = (string)($terms[0] ?? '');
        try {
            $gap = $this->portCall('research', ['action' => 'intake', 'payload' => ['subject' => $this->taskState['subject'] !== '' ? $this->taskState['subject'] : mb_substr($this->taskState['raw'], 0, 80),
                'context' => mb_substr($this->taskState['raw'], 0, 400), 'created_from' => ['kind' => 'think', 'ref' => 'rita_think']]]);
            $this->taskState['gap'] = is_array($gap) ? (string)($gap['id'] ?? '') : '';
        } catch (Throwable) { $this->taskState['gap'] = ''; }
    }

    private function taskDomainName(RitaThinkMedium $medium): string
    {
        $d = (string)($this->taskState['domain'] ?? '');
        if ($d === '') return '';
        $c = $medium->domainConcept($d);
        if ($c === null) return '';
        try { return $this->speak->phrase($c, 'nom'); } catch (Throwable) { return ''; }
    }

    /** Ответ: ход мысли по шагам, область, понятое задание, результат расчёта или предложение, вопросы человеку. */
    private function taskReply(string $traceText, RitaThinkMedium $medium): string
    {
        $s = $this->taskState;
        $parts = [];
        $dn = $this->taskDomainName($medium);
        if ($dn !== '') $parts[] = $this->taskFill('domain_lead', ['domain' => $dn, 'kind' => $this->taskWord('kind_name.' . $s['kind'], $s['kind'])]);
        if ($traceText !== '') $parts[] = rtrim($traceText, '.') . '.';
        $targets = (array)($s['spec']['spec']['targets'] ?? []);
        // Расчёт по методу сам называет «Дано» — строка понятого задания тогда лишняя.
        $methodOk = is_array($s['method']['result'] ?? null) && !empty($s['method']['result']['ok']);
        if ($targets !== [] && !$methodOk) {
            $given = implode(', ', array_map(fn($t) => trim($this->taskConceptName((string)($t['concept'] ?? '')) . ' ' . (string)($t['raw'] ?? '')), $targets));
            $title = trim((string)($s['spec']['spec']['title'] ?? ''));
            $parts[] = $this->taskFill($title === '' ? 'spec_lead_bare' : 'spec_lead', ['title' => $title, 'given' => $given]);
        }
        $methodDone = is_array($s['method']['result'] ?? null) && !empty($s['method']['result']['ok']);
        // Частичный метод («подходит, но не хватает…») называется, только если задача не решена иначе — по методу из
        // ответа модели или самим ответом; тогда же спрашиваются его недостающие входы.
        $solvedOther = $methodDone || (is_array($s['answer']) && is_array($s['answer']['main'] ?? null));
        if (is_array($s['method']) && ($methodDone || !$solvedOther)) $parts[] = $this->taskMethodText($s['method']);
        if (!$solvedOther) $s['questions'] = array_values(array_unique(array_merge($s['questions'], (array)($s['method_q'] ?? []))));
        if (($s['determinize']['reason'] ?? '') === 'dims') $parts[] = $this->taskFill('determinize_bad', ['formula' => (string)$s['determinize']['formula']]);
        if (is_array($s['chief']) && !$methodDone) {
            $ok = is_array($s['chief']['chosen'] ?? null) || count((array)($s['chief']['pareto'] ?? [])) > 0;
            $why = (string)($this->taskMap('chief_why')[(string)($s['chief']['state'] ?? '')] ?? $this->taskWord('chief_why_default', ''));
            $parts[] = $ok ? $this->taskFill('chief_ok', ['n' => (string)count((array)($s['chief']['pareto'] ?? []))]) : $this->taskFill('chief_no', ['why' => $why]);
        }
        if (is_array($s['answer']) && is_array($s['answer']['main'] ?? null)) {
            $found = $this->seekSpeech($s['answer'], []);
            if ($found !== '') $parts[] = mb_strtoupper(mb_substr($found, 0, 1)) . mb_substr($found, 1);
        } elseif (!$methodDone && ($s['chief'] === null || !is_array($s['chief']['chosen'] ?? null))) {
            $parts[] = $this->taskWord('nothing', '');
        }
        if ($s['children'] !== []) $parts[] = $this->taskFill('ladder_lead', []) . "\n" . implode("\n", $this->taskLadder($s['children']));
        if (is_array($s['judge'] ?? null) && ($jt = $this->taskJudgeText($s['judge'])) !== '') $parts[] = $jt;
        if ($s['questions'] !== []) $parts[] = $this->taskFill('ask', ['questions' => implode(' ', array_slice($s['questions'], 0, 3))]);
        $text = trim(implode(' ', array_filter($parts, static fn($p) => trim((string)$p) !== '')));
        return $text === '' ? '' : mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1);
    }

    /** Как сказать расчёт по методу: метод и формула, что дано, допущения, результат и проверка; или чего не хватает. */
    private function taskMethodText(array $mm): string
    {
        $c = $mm['choice']; $m = $c['method']; $r = $mm['result'];
        // Без разделителя тысяч: «1 000» стиль речи прочёл бы как «один 000».
        $num = static fn($v) => rtrim(rtrim(number_format((float)$v, 6, ',', ''), '0'), ',');
        if (!is_array($r)) {
            $need = implode(', ', array_map(fn($n) => $this->taskFill('need_item', ['what' => (string)(explode(',', (string)$n['words'])[0] ?? $n['sym']), 'unit' => (string)$n['unit']]), $c['need']));
            return $this->taskFill('method_need', ['title' => (string)$m['title_ru'], 'formula' => (string)$m['formula_ru'], 'need' => $need]);
        }
        if (empty($r['ok'])) return $this->taskFill('method_error', ['title' => (string)$m['title_ru']]);
        $given = implode(', ', array_map(fn($i) => $i['sym'] . ' = ' . $num($i['value']) . ($i['unit'] !== '' ? ' ' . $i['unit'] : ''), $c['inputs']));
        // Допущение хранится в основных единицах; показывается в своей единице (множитель — из таблицы единиц).
        $q = new RitaQuantity($this->mem);
        $shownP = static function (array $p) use ($q): float { $u = $p['unit'] !== '' ? $q->unitOf((string)$p['unit']) : null; return (float)$p['value'] / (is_array($u) && $u['f'] > 0 ? (float)$u['f'] : 1.0); };
        $assumed = $c['params'] === [] ? '' : ' ' . $this->taskFill('method_assumed', ['list' => implode('; ', array_map(fn($p) => $p['note'] . ' ' . $p['sym'] . ' = ' . $num($shownP($p)) . ($p['unit'] !== '' ? ' ' . $p['unit'] : ''), $c['params']))]);
        $out = (string)$m['out_sym'] . ' ≈ ' . $num($r['value']) . ($r['unit'] !== '' ? ' ' . $r['unit'] : '');
        $text = $this->taskFill('method_ok', ['title' => (string)$m['title_ru'], 'formula' => (string)$m['formula_ru'], 'given' => $given, 'assumed' => $assumed, 'out' => $out]);
        if (empty($r['check_ok'])) $text .= ' ' . $this->taskWord('method_check_bad', '');
        return trim($text);
    }

    private function taskConceptName(string $id): string
    {
        if ($id === '' || !str_contains($id, ':')) return '';
        try { $p = $this->speak->phrase($id, 'nom'); } catch (Throwable) { return ''; }
        // Понятие без имени для речи (фраза — сам код) — не называть, остаётся величина.
        return str_contains($p, ':') ? '' : $p;
    }

    /** Бюджет одного плана: из данных plan.task.budget (0 — без предела), а не общие нормы plan.budget. */
    private function taskNoCap(): array
    {
        $b = $this->taskMap('budget');
        return ['steps' => (int)($b['steps'] ?? 0), 'requests' => (int)($b['requests'] ?? 0), 'seconds' => (int)($b['seconds'] ?? 0)];
    }

    /** Слово данных plan.task. */
    private function taskWord(string $key, string $fallback): string
    {
        if ($this->taskWords === null) {
            $this->taskWords = [];
            foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.task' AND version = 1 ORDER BY n") as $r) $this->taskWords[(string)$r['key_name']] = (string)$r['dir'];
        }
        return $this->taskWords[$key] ?? $fallback;
    }

    private function taskList(string $key): array
    {
        return array_values(array_filter(array_map('trim', explode('|', $this->taskWord($key, ''))), static fn($x) => $x !== ''));
    }

    /** Пары «ключ=значение» через черту → словарь (в ключах и значениях бывает двоеточие: «dom:…», «port:…»). */
    private function taskMap(string $key): array
    {
        $out = [];
        foreach ($this->taskList($key) as $pair) {
            $i = strpos($pair, '=');
            if ($i === false) continue;
            $k = trim(substr($pair, 0, $i)); $v = trim(substr($pair, $i + 1));
            if ($k !== '' && $v !== '') $out[$k] = $v;
        }
        return $out;
    }

    private function taskFill(string $key, array $vars): string
    {
        $tpl = $this->taskWord($key, '');
        foreach ($vars as $k => $v) $tpl = str_replace('{' . $k . '}', (string)$v, $tpl);
        return trim($tpl);
    }
}
