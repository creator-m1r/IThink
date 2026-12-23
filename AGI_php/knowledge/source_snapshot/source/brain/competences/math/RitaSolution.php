<?php
declare(strict_types=1);

require_once __DIR__ . '/../../reasoning/RitaProblem.php';
require_once __DIR__ . '/RitaAlgebra.php';
require_once __DIR__ . '/../../language/speech/RitaSolutionPhrases.php';

/**
 * Развёрнутое решение (Rita/docs/37-SOLUTION.md): любое решённое и проверенное решение Риты разворачивается в ход
 * решения rita-solution/1 — подробно, с описанием каждого шага и ходом мысли, чтобы его мог проверить инженер или
 * учёный и по нему мог учиться школьник. Встроенная часть системы, а не отдельный режим.
 *
 *   quantities — задача о величинах: Дано, Найти, перевод единиц, все способы решения шагами (закон, правило, вывод
 *              формулы словами, подстановка), проверка, ответ, почему так, ход мысли по этапам, схема связей величин
 *   equation   — уравнение с одной переменной: все применимые способы (перенос и деление; дискриминант; теорема Виета;
 *              разложение на множители; выделение полного квадрата; численный способ), проверка подстановкой
 *
 * Развёрнутое решение собирается из того, что ядро уже проверило: здесь нет расчётов, которых не было в решении, кроме пересчёта
 * значений каждого способа по его цепочке.
 */
final class RitaSolution
{
    private ?RitaSolutionPhrases $ph = null;

    public function __construct(private RitaProblem $r) {}

    /** Фразы развёрнутого решения из Rita/kb/99-lang-solution.sql: код — порядок, слова — строки SQL. */
    private function ph(): RitaSolutionPhrases { return $this->ph ??= new RitaSolutionPhrases($this->r->mem()); }

    // ── Задача о величинах ──────────────────────────────────────────────────────────────────────────────────────

    public function quantities(array $plan, array $results, ?string $answer = null): array
    {
        $r = $this->r; $p = $plan[0]['problem']; $tid = $p['target']['id'];
        $by = []; foreach ($results as $res) $by[$res['op'] ?? ''][] = $res;
        $verify = null; foreach ($plan as $s) if ($s['op'] === 'verify') $verify = $s;
        $main = array_values(array_map(static fn($s) => $s['link'], array_filter($plan, static fn($s) => $s['op'] === 'law')));
        $chains = [$main, ...($verify['variants'] ?? [])];
        $methods = [];
        foreach ($chains as $k => $chain) {
            try { $values = $r->evaluate($p, $chain); } catch (InvalidArgumentException) { continue; }
            $laws = array_values(array_unique(array_filter(array_map(fn($l) => $l['how'] === 'law' ? (string)$r->law($l['law'])['name_ru'] : null, $chain))));
            $methods[] = ['title' => 'Способ ' . ($k + 1) . ($laws !== [] ? ': ' . implode(', ', $laws) : ''),
                'steps' => array_map(fn($l) => $this->stepView($p, $l, $values), $chain),
                'result' => $r->symbol($p, $tid) . ' = ' . $r->say($p, $p['target']['concept'], $values[$tid], $p['target']['form'])];
        }
        $check = $by['verify'][0] ?? null; $explore = $by['explore'][0] ?? null;
        $why = [];
        foreach ($main as $l) if ($l['how'] === 'law' && ($w = $r->why($l['law'])) !== null && !isset($why[$l['law']])) $why[$l['law']] = ['law' => (string)$r->law($l['law'])['name_ru']] + $w;
        return ['format' => 'rita-solution/1', 'kind' => 'quantities', 'task' => $p['text'],
            'given' => array_map(fn($g) => ['symbol' => $r->symbol($p, $g['id']), 'title' => $r->title($p, $g['id']), 'value' => $r->say($p, $g['concept'], $g['value'], $g['form']), 'src' => $g['src']], $p['given']),
            'changes' => array_map(static fn($c) => $c['src'], $p['changes']),
            'find' => ['symbol' => $r->symbol($p, $tid), 'title' => $r->title($p, $tid)],
            'units' => $this->units($p),
            'methods' => $methods,
            'algorithm' => $this->algorithm($p, $main),
            'flow' => $methods !== [] ? $this->flow($p, $main, $r->evaluate($p, $main), $check, count($methods)) : null,
            'checks' => $check !== null ? self::checks($check) : [],
            'answer' => $answer,
            'why' => array_values($why),
            'context' => $r->context($p),
            'explore' => $explore['summary'] ?? null,
            'assumed' => $this->assumed($p),
            'trace' => $this->trace($plan, $results, count($methods)),
            'graph' => $this->graph($p, $main)];
    }

    /**
     * Как решить самому — алгоритм словами: тот же путь без чисел, шаг за шагом. Каждый шаг — действие, формула в
     * буквах и подсказка, откуда она. С ним такая же задача решается на бумаге без Риты (замысел МИР: давать не только
     * ответ, а возможность понять и сделать самому). Блок-схема (flow) — то же графически.
     */
    private function algorithm(array $p, array $chain): array
    {
        $r = $this->r; $ph = $this->ph();
        $out = [['do' => $ph->say('alg.given.do'), 'formula' => 'Дано: ' . implode(', ', array_map(fn($g) => $r->symbol($p, $g['id']), $p['given'])) . '. Найти: ' . $r->symbol($p, $p['target']['id']) . '.',
            'hint' => $ph->say('alg.given.hint') . ((int)$p['phases'] > 1 ? $ph->say('alg.given.hint_phase') : '')]];
        $out[] = ['do' => $ph->say('alg.units.do'), 'formula' => null, 'hint' => $ph->say('alg.units.hint')];
        foreach ($chain as $l) {
            $sym = $r->symbol($p, $l['out']); $title = $r->title($p, $l['out'], 'acc');
            switch ($l['how']) {
                case 'law':
                    $d = $r->derive($l['law'], $l['symbol']);
                    $names = ['pi' => 'π']; foreach ($l['map'] as $s => $id) $names[$s] = $r->symbol($p, $id);
                    $out[] = ['do' => $ph->say('alg.find.do', ['title' => $title]), 'formula' => $d['numeric'] ? $d['formula'] : "{$sym} = " . RitaAlgebra::show($d['tree'], $names),
                        'hint' => $ph->say('alg.find.hint', ['law' => $r->law($l['law'])['name_ru'], 'rule' => $d['law']]) . ($d['steps'] !== [] ? $ph->say('alg.find.hint_steps', ['steps' => implode(' → ', array_map(static fn($x) => $x['eq'], $d['steps']))]) : '')];
                    break;
                case 'change':
                    $c = $p['changes'][$l['change']]; $from = $r->symbol($p, $l['inputs'][0]);
                    $up = $c['op'] === 'mul' ? $c['by'] > 1 : $c['by'] > 0; $pm = $up ? '+' : '−';
                    $pct = $c['op'] === 'mul' && abs($c['by'] - round($c['by'])) > 1e-9 && abs(1 / $c['by'] - round(1 / $c['by'])) > 1e-9;
                    $out[] = ['do' => $ph->say('alg.cond.do', ['title' => $title, 'src' => $c['src']]),
                        'formula' => $c['op'] === 'mul' ? ($pct ? "{$sym} = {$from} · (1 {$pm} p/100)" : ($up ? "{$sym} = {$from} · k" : "{$sym} = {$from} / k")) : "{$sym} = {$from} {$pm} Δ",
                        'hint' => $c['op'] === 'mul'
                            ? ($pct ? $ph->say($up ? 'alg.cond.pct_up' : 'alg.cond.pct_down') : $ph->say($up ? 'alg.cond.k_up' : 'alg.cond.k_down'))
                            : $ph->say($up ? 'alg.cond.add' : 'alg.cond.sub')];
                    break;
                case 'carry':
                    $out[] = ['do' => $ph->say('alg.carry.do', ['title' => $title]), 'formula' => "{$sym} = " . $r->symbol($p, $l['inputs'][0]), 'hint' => $ph->say('alg.carry.hint')];
                    break;
                case 'sum':
                    $out[] = ['do' => $ph->say('alg.find.do', ['title' => $title]), 'formula' => "{$sym} = " . implode(' + ', array_map(fn($i) => $r->symbol($p, $i), $l['inputs'])), 'hint' => $ph->say('alg.sum.hint')];
                    break;
            }
        }
        $out[] = ['do' => $ph->say('alg.subst.do'), 'formula' => null, 'hint' => $ph->say('alg.subst.hint')];
        $out[] = ['do' => $ph->say('alg.check.do'), 'formula' => null, 'hint' => $ph->say('alg.check.hint')];
        $out[] = ['do' => $ph->say('alg.answer.do'), 'formula' => null, 'hint' => $ph->say('alg.answer.hint')];
        return $out;
    }

    /**
     * Блок-схема алгоритма решения (ГОСТ 19.701: начало и конец, ввод и вывод, действие, проверка с ветвями «да» и
     * «нет»): тот же путь в буквах, а у каждого блока — подробности с числами, законом и выводом формулы. По схеме
     * такую задачу можно решить на бумаге без Риты — замысел МИР: давать не только ответ, а возможность понять.
     */
    private function flow(array $p, array $chain, array $values, ?array $check, int $methods): array
    {
        $r = $this->r; $f = new RitaFlow();
        $f->add('start', 'Начало');
        $f->add('io', 'Ввод: ' . implode(', ', array_map(fn($g) => $r->symbol($p, $g['id']), $p['given'])) . ($p['changes'] !== [] ? ', изменения' : ''),
            [...array_map(fn($g) => $r->symbol($p, $g['id']) . ' = ' . $r->say($p, $g['concept'], $g['value'], $g['form']) . ' — ' . $r->title($p, $g['id']) . ' («' . $g['src'] . '»)', $p['given']),
                ...array_map(static fn($c) => 'изменение: «' . $c['src'] . '»', $p['changes']), 'найти: ' . $r->symbol($p, $p['target']['id']) . ' — ' . $r->title($p, $p['target']['id'])]);
        $units = $this->units($p);
        if ($units !== []) $f->add('process', 'Перевести величины в одни единицы', ['величины одной размерности считают в одинаковых единицах', ...$units]);
        foreach ($chain as $l) {
            $st = $this->stepView($p, $l, $values);
            $sym = $r->symbol($p, $l['out']);
            $detail = [$st['title'] . '.'];
            if (isset($st['law'])) {
                $detail[] = "закон «{$st['law']}»: {$st['rule']} — {$st['general']}";
                foreach ($st['derive'] as $d) $detail[] = "{$d['say']}: {$d['eq']}";
                if (($w = $r->why($l['law'])) !== null) $detail[] = "почему так: {$w['cause']}";
            } elseif (isset($st['how'])) $detail[] = $st['how'];
            $detail[] = 'с числами: ' . $st['substitution'];
            $f->add('process', $st['formula'], $detail);
        }
        $checks = $check !== null ? self::checks($check) : [];
        if ($methods > 1) $checks[] = "способов решения: {$methods} — все пересчитаны и сверены";
        $f->decision('Подстановка в законы и единицы сходятся?', $checks,
            [['io', 'Вывод: ' . $r->symbol($p, $p['target']['id']) . ' = ' . $r->say($p, $p['target']['concept'], $values[$p['target']['id']], $p['target']['form']), ['ответ записывается полным предложением, отвечая на вопрос задачи']]],
            [['process', 'Искать ошибку: условие, единицы, другой способ', ['если равенства не выполняются или единицы не совпадают — ошибка в условии, в переводе единиц или в выражении неизвестного'], 'end']]);
        $f->add('end', 'Конец');
        return $f->done();
    }

    /** Один шаг способа: что ищем, по какому закону, как выражаем, что подставляем. */
    private function stepView(array $p, array $l, array $v): array
    {
        $r = $this->r;
        $out = $l['out']; $sym = $r->symbol($p, $out); $title = $r->title($p, $out);
        $val = $r->say($p, explode('@', $out)[0], $v[$out]);
        $say = fn(string $id) => $r->say($p, explode('@', $id)[0], $v[$id]);
        switch ($l['how']) {
            case 'change':
                $c = $p['changes'][$l['change']]; $from = $l['inputs'][0];
                $op = $c['op'] === 'mul' ? ' · ' . RitaCore::fmt($c['by']) : ($c['by'] >= 0 ? ' + ' : ' − ') . $r->say($p, $c['concept'], abs($c['by']));
                $tree = $c['op'] === 'mul' ? ['o', '*', ['s', 'F'], ['n', (float)$c['by']]] : ['o', $c['by'] >= 0 ? '+' : '-', ['s', 'F'], ['s', 'D']];
                $delta = $c['op'] === 'mul' ? [] : ['D' => $r->say($p, $c['concept'], abs($c['by']))];
                return ['title' => "Находим {$title} {$sym}", 'how' => "по условию «{$c['src']}»" . ($c['op'] === 'mul' && abs($c['by'] - round($c['by'])) > 1e-9 ? ': изменение на процент — это умножение на ' . RitaCore::fmt($c['by']) : ''),
                    'formula' => "{$sym} = " . $r->symbol($p, $from) . $op, 'substitution' => "{$sym} = " . $say($from) . $op . " = {$val}", 'result' => "{$sym} = {$val}",
                    'formula_ml' => RitaAlgebra::equation([['v', $sym], $tree], ['F' => $r->symbol($p, $from)] + $delta),
                    'substitution_ml' => RitaAlgebra::equation([['v', $sym], $tree, ['v', $val]], ['F' => $say($from)] + $delta),
                    'plain' => $c['op'] === 'mul' && $c['by'] > 1 && abs($c['by'] - round($c['by'])) > 1e-9 ? 'Было 100 %, прибавили ' . RitaCore::fmt(($c['by'] - 1) * 100) . ' % — стало ' . RitaCore::fmt($c['by'] * 100) . ' %, то есть в ' . RitaCore::fmt($c['by']) . ' раза больше.' : null];
            case 'carry':
                return ['title' => "{$title} {$sym}", 'how' => 'величина не менялась — она та же, что на соседнем этапе', 'formula' => "{$sym} = " . $r->symbol($p, $l['inputs'][0]), 'substitution' => "{$sym} = {$val}", 'result' => "{$sym} = {$val}"];
            case 'sum':
                return ['title' => "Находим {$title} {$sym}", 'how' => 'общая величина складывается из этапов',
                    'formula' => "{$sym} = " . implode(' + ', array_map(fn($i) => $r->symbol($p, $i), $l['inputs'])),
                    'substitution' => "{$sym} = " . implode(' + ', array_map($say, $l['inputs'])) . " = {$val}", 'result' => "{$sym} = {$val}"];
        }
        $law = $r->law($l['law']); $d = $r->derive($l['law'], $l['symbol']);
        $names = ['pi' => 'π']; $values = ['pi' => 'π'];
        foreach ($l['map'] as $s => $id) { $names[$s] = $r->symbol($p, $id); $values[$s] = $say($id); }
        $formula = $d['numeric'] ? $d['formula'] : $sym . ' = ' . RitaAlgebra::show($d['tree'], $names);
        $subst = $d['numeric'] ? "подбором: {$sym} = {$val}" : "{$sym} = " . RitaAlgebra::show($d['tree'], $values) . " = {$val}";
        [$lhs, $rhs] = array_map('trim', explode('=', (string)$law['expr'], 2));
        // Размерность для учёного: те же действия над единицами СИ дают единицу искомой величины.
        $units = ['pi' => '1'];
        foreach ($l['map'] as $s => $id) { $u = $r->siUnit(explode('@', $id)[0]); $units[$s] = str_contains($u, '/') ? "({$u})" : ($u === '' ? '1' : $u); }
        $outUnit = $r->siUnit(explode('@', $out)[0]);
        $why = $r->why($l['law']);
        return ['title' => "Находим {$title} {$sym}", 'law' => (string)$law['name_ru'], 'rule' => (string)$law['note_ru'], 'general' => $d['law'],
            'derive' => $d['steps'], 'formula' => $formula, 'substitution' => $subst, 'result' => "{$sym} = {$val}",
            'general_ml' => RitaAlgebra::equation([RitaAlgebra::parse($lhs), RitaAlgebra::parse($rhs)]),
            'formula_ml' => $d['numeric'] ? null : RitaAlgebra::equation([['v', $sym], $d['tree']], $names),
            'substitution_ml' => $d['numeric'] ? null : RitaAlgebra::equation([['v', $sym], $d['tree'], ['v', $val]], $values),
            'plain' => $why !== null ? 'Почему так: ' . $why['cause'] . '.' : null,
            'dims' => $d['numeric'] ? null : '[' . $sym . '] = ' . RitaAlgebra::show($d['tree'], $units) . ' = ' . ($outUnit !== '' ? $outUnit : 'безразмерная') . ' — размерность сходится'];
    }

    /** Перевод единиц: данное в другой единице, чем остальные той же размерности, переводится в единицу решения. */
    private function units(array $p): array
    {
        $r = $this->r; $out = [];
        foreach ($p['given'] as $g) {
            $u = $r->unitFor($p, $g['concept']);
            $given = $r->say($p, $g['concept'], $g['value'], $g['form']); $to = $r->say($p, $g['concept'], $g['value'], $u['form'] !== '' ? $u['form'] : null);
            if ($given !== $to) $out[] = "{$given} = {$to}";
        }
        return $out;
    }

    private static function checks(array $check): array
    {
        $c = $check['checks'] ?? [];
        $out = [($c['dims'] ?? false) ? 'Размерность сходится: если взять другие единицы, ответ меняется ровно как искомая величина.' : 'Размерность не сходится.',
            ($c['substitution'] ?? false) ? 'Подстановка: найденные значения удовлетворяют каждому закону решения.' : 'Подстановка не сходится.'];
        if (($c['alt'] ?? null) === true) $out[] = 'Другой способ решения дал то же значение.';
        if (($c['alt'] ?? null) === false) $out[] = 'Другой способ дал другое значение — где-то ошибка в условии или в решении.';
        if (($c['clash'] ?? 0) > 0) $out[] = 'Данные условия противоречат друг другу — ответ по выбранному пути, это гипотеза.';
        return $out;
    }

    private function assumed(array $p): array
    {
        $out = [];
        foreach ($p['assumed'] as $a) {
            if (str_starts_with($a, 'role:')) { [$src, $c] = explode('=', substr($a, 5), 2); $out[] = "число «{$src}» без названия понято как " . $this->r->name($c); }
            elseif (str_starts_with($a, 'target:')) $out[] = 'вопрос назвал только единицу — искомое понято как ' . $this->r->name(substr($a, 7));
            elseif (str_starts_with($a, 'skipped:')) $out[] = 'число «' . substr($a, 8) . '» не понадобилось или не понято';
        }
        if (isset($p['target']['options']) && !array_filter($p['assumed'], static fn($a) => str_starts_with($a, 'target:'))) $out[] = 'вопрос назвал только единицу — искомое понято как ' . $this->r->name($p['target']['concept']);
        return array_values(array_unique($out));
    }

    /** Ход мысли: что Рита делала на каждом этапе и почему — по записям постановки, поиска пути и проверки. */
    private function trace(array $plan, array $results, int $methods): array
    {
        $r = $this->r; $p = $plan[0]['problem']; $t = []; $ph = $this->ph();
        $t[] = ['stage' => $ph->say('trace.stage.read'), 'text' => $ph->say('trace.read.text', ['q' => $p['question']]) . ($p['condition'] !== '' ? $ph->say('trace.read.cond', ['cond' => $p['condition']]) : '') . '.'];
        foreach ($p['given'] as $g) {
            $why = (string)($g['why'] ?? 'dims');
            $reason = str_starts_with($why, 'word:') ? $ph->say('trace.reason.word', ['w' => substr($why, 5)]) : (str_starts_with($why, 'count:') ? $ph->say('trace.reason.count', ['w' => substr($why, 6)]) : $ph->say('trace.reason.dims'));
            $t[] = ['stage' => $ph->say('trace.stage.numbers'), 'text' => $ph->say('trace.numbers.text', ['src' => $g['src'], 'title' => $r->title($p, $g['id']), 'sym' => $r->symbol($p, $g['id']), 'si' => $r->si($g['concept'], $g['value']), 'reason' => $reason])];
        }
        if ((int)$p['phases'] > 1) $t[] = ['stage' => $ph->say('trace.stage.phases'), 'text' => $ph->say('trace.phases.text', ['n' => $p['phases']])];
        foreach ($p['changes'] as $c) $t[] = ['stage' => $ph->say('trace.stage.phases'), 'text' => $ph->say('trace.change.text', ['src' => $c['src'], 'name' => $r->name($c['concept']), 'to' => $c['to'], 'from' => $c['from'], 'how' => $c['op'] === 'mul' ? $ph->say('trace.change.mul', ['k' => RitaCore::fmt($c['by'])]) : $ph->say('trace.change.add')])];
        $tw = (string)($p['target']['why'] ?? '');
        $t[] = ['stage' => $ph->say('trace.stage.target'), 'text' => 'Ищем ' . $r->title($p, $p['target']['id'], 'acc') . ' ' . $r->symbol($p, $p['target']['id']) . ': '
            . (str_starts_with($tw, 'ask:') ? $ph->say('trace.target.ask', ['q' => substr($tw, 4)]) : ($tw === 'unit' ? $ph->say('trace.target.unit') : $ph->say('trace.target.word')))
            . ($p['target']['phase'] === 'all' ? $ph->say('trace.target.all') : '') . '.'];
        foreach ($this->assumed($p) as $a) $t[] = ['stage' => $ph->say('trace.stage.assumed'), 'text' => self::cap($a) . '.'];
        foreach ((array)($plan[0]['rounds'] ?? []) as $k => $ids) {
            $t[] = ['stage' => $ph->say('trace.stage.path'), 'text' => $ph->say('trace.round.text', ['n' => $k + 1, 'items' => implode(', ', array_map(fn($i) => $r->title($p, $i) . ' ' . $r->symbol($p, $i), $ids))])];
        }
        $chain = array_values(array_filter($plan, static fn($s) => $s['op'] === 'law'));
        $t[] = ['stage' => $ph->say('trace.stage.path'), 'text' => $ph->say('trace.chain.text', ['chain' => implode(' → ', array_map(fn($s) => $r->symbol($p, $s['link']['out']), $chain)), 'count' => count($chain)])
            . ($plan[0]['recipe'] !== null ? $ph->say('trace.chain.recipe', ['n' => $plan[0]['recipe']]) : '') . $ph->say('trace.chain.methods', ['n' => $methods])];
        foreach ($results as $res) if (($res['op'] ?? '') === 'verify') $t[] = ['stage' => $ph->say('trace.stage.check'), 'text' => $res['summary']];
        foreach ($results as $res) if (($res['op'] ?? '') === 'explore') $t[] = ['stage' => $ph->say('trace.stage.explore'), 'text' => $res['summary']];
        return $t;
    }

    /** Схема: величины — узлы (данные, найденные, искомое), законы — связи; слой — сколько шагов от данных. */
    private function graph(array $p, array $chain): array
    {
        $r = $this->r; $values = $r->evaluate($p, $chain); $nodes = []; $edges = []; $depth = [];
        foreach ($p['given'] as $g) { $depth[$g['id']] = 0; $nodes[$g['id']] = ['id' => $g['id'], 'symbol' => $r->symbol($p, $g['id']), 'title' => $r->title($p, $g['id']), 'value' => $r->say($p, $g['concept'], $g['value'], $g['form']), 'kind' => 'given', 'layer' => 0]; }
        foreach ($chain as $l) {
            $layer = 1 + max(array_map(static fn($i) => $depth[$i] ?? 0, $l['inputs']));
            $depth[$l['out']] = $layer;
            $nodes[$l['out']] = ['id' => $l['out'], 'symbol' => $r->symbol($p, $l['out']), 'title' => $r->title($p, $l['out']), 'value' => $r->say($p, explode('@', $l['out'])[0], $values[$l['out']]),
                'kind' => $l['out'] === $p['target']['id'] ? 'target' : 'derived', 'layer' => $layer];
            $label = match ($l['how']) { 'law' => (string)$r->law($l['law'])['name_ru'], 'change' => 'изменение', 'carry' => 'та же', 'sum' => 'сумма', default => $l['how'] };
            foreach ($l['inputs'] as $in) $edges[] = ['from' => $in, 'to' => $l['out'], 'label' => $label];
        }
        // Данные, которые решению не понадобились, остаются на схеме — видно, что не использовано.
        return ['nodes' => array_values($nodes), 'edges' => $edges];
    }

    private static function cap(string $s): string { return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1); }

    /** Развёрнутое решение задачи по плану и итогам: особый вид одного шага или ход по шагам с ним внутри. */
    public static function forPlan(string $text, array $plan, array $results, ?string $answer): ?array
    {
        $solution = null; foreach ($results as $res) if (isset($res['solution'])) $solution = $res['solution'];
        $own = count(array_filter($plan, static fn($s) => !in_array($s['op'], ['model', 'law', 'verify', 'explore', 'answer'], true)));
        if ($solution === null && $results === []) return null;
        if ($solution === null || $own > 1) $solution = self::steps($text, $plan, $results, $answer) + ($solution !== null ? ['inner' => $solution] : []);
        return $solution;
    }

    // ── Любое решение ───────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Ход решения любой задачи по её плану и итогам — когда особого развёрнутого вида нет (график, перебор,
     * мышление): каждый шаг с тем, что сделано, и проверенным итогом.
     */
    public static function steps(string $text, array $plan, array $results, ?string $answer): array
    {
        $ops = ['solve' => 'Решаем уравнение', 'table' => 'Строим таблицу значений и график', 'minimize' => 'Ищем наименьшее значение перебором',
            'maximize' => 'Ищем наибольшее значение перебором', 'think' => 'Обдумываем вопрос обычной цепочкой мышления'];
        $steps = [];
        foreach ($plan as $k => $s) {
            $res = $results[$k] ?? null;
            $steps[] = ['title' => ($ops[$s['op']] ?? $s['op']) . ($s['text'] !== '' ? ': «' . $s['text'] . '»' : ''), 'how' => isset($s['expr']) ? 'формула ' . RitaAlgebra::show(RitaAlgebra::parse((string)$s['expr'])) : null,
                'formula' => $res['summary'] ?? 'не выполнен', 'result' => isset($res['status']) ? 'статус знания: ' . $res['status'] : ''];
        }
        $trace = [['stage' => 'Разбор', 'text' => 'Задача разделена на ' . count($plan) . ' шаг(а) по словам действий (таблица consciousness.plan).']];
        foreach ($plan as $s) if (!empty($s['assumed'])) $trace[] = ['stage' => 'Допущение', 'text' => $s['text'] . ': ' . implode(', ', $s['assumed'])];
        return ['format' => 'rita-solution/1', 'kind' => 'steps', 'task' => $text, 'given' => [], 'changes' => [], 'find' => null, 'units' => [],
            'methods' => [['title' => 'Ход решения', 'steps' => $steps, 'result' => $answer ?? '']],
            'algorithm' => array_values(array_map(static fn($s) => match ($s['op']) {
                'solve' => ['do' => 'Реши уравнение', 'formula' => isset($s['expr']) ? RitaAlgebra::show(RitaAlgebra::parse((string)$s['expr'])) . ' = 0' : null, 'hint' => 'перенеси всё в одну часть, найди корни формулой или по смене знака, проверь подстановкой'],
                'table' => ['do' => 'Составь таблицу и построй график', 'formula' => isset($s['expr']) ? 'y = ' . RitaAlgebra::show(RitaAlgebra::parse((string)$s['expr'])) : null, 'hint' => 'выбери шаг, вычисли значение в каждой точке, отметь точки и соедини'],
                'minimize', 'maximize' => ['do' => 'Найди ' . ($s['op'] === 'minimize' ? 'наименьшее' : 'наибольшее') . ' значение', 'formula' => isset($s['expr']) ? RitaAlgebra::show(RitaAlgebra::parse((string)$s['expr'])) : null, 'hint' => 'перебери значения с шагом, затем уточни около лучшего более мелким шагом; проверь края диапазона'],
                default => ['do' => 'Ответь на вопрос', 'formula' => null, 'hint' => '«' . $s['text'] . '»'],
            }, $plan)),
            'flow' => self::stepsFlow($text, $plan, $results, $answer), 'checks' => [], 'answer' => $answer, 'why' => [], 'context' => null,
            'explore' => null, 'assumed' => [], 'trace' => $trace, 'graph' => null];
    }

    // ── Уравнение ───────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Развёрнутое решение уравнения «левая = правая» по переменной: все применимые способы и проверка. $roots — корни, найденные и
     * проверенные решателем сердца (для численного способа и сверки).
     */
    public function equation(string $text, string $expr, string $x, array $fixed, array $roots): array
    {
        $poly = RitaAlgebra::polynomial($expr, $x, $fixed);
        $methods = []; $f = static fn(float $v) => RitaCore::fmt($v);
        $show = fn(float $a, float $b, float $c) => self::poly($a, $b, $c, $x) . ' = 0';
        $ph = $this->ph();
        if ($poly !== null && $poly[0] == 0.0 && $poly[1] != 0.0) {
            [, $b, $c] = $poly; $root = -$c / $b;
            $methods[] = ['title' => 'Способ 1: перенос и деление', 'steps' => [
                ['title' => 'Приводим к виду b·x + c = 0', 'formula' => $show(0, $b, $c)],
                ['title' => 'Переносим свободный член в правую часть с обратным знаком', 'formula' => self::poly(0, $b, 0, $x) . ' = ' . $f(-$c)],
                ['title' => "Делим обе части на {$f($b)}", 'formula' => "{$x} = " . $f(-$c) . ' / ' . $f($b) . ' = ' . $f($root)]],
                'result' => "{$x} = " . $f($root)];
        } elseif ($poly !== null && $poly[0] != 0.0) {
            [$a, $b, $c] = $poly; $D = $b * $b - 4 * $a * $c;
            $steps = [['title' => 'Приводим к виду a·x² + b·x + c = 0', 'formula' => $show($a, $b, $c) . "; a = {$f($a)}, b = {$f($b)}, c = {$f($c)}"],
                ['title' => 'Дискриминант D = b² − 4ac', 'formula' => 'D = ' . self::par($b) . '² − 4 · ' . self::par($a) . ' · ' . self::par($c) . ' = ' . $f($D),
                    'formula_ml' => self::ml('D = B^2 - 4*A*C', ['B' => self::par($b), 'A' => self::par($a), 'C' => self::par($c)], $f($D))]];
            if ($D < 0) $steps[] = ['title' => 'D < 0 — действительных корней нет', 'formula' => 'корней нет'];
            elseif ($D == 0.0) $steps[] = ['title' => 'D = 0 — один корень x = −b / 2a', 'formula' => "{$x} = " . $f(-$b) . ' / ' . $f(2 * $a) . ' = ' . $f(-$b / (2 * $a))];
            else {
                $steps[] = ['title' => 'D > 0 — два корня x = (−b ± √D) / 2a', 'formula' => "{$x}₁ = (" . $f(-$b) . ' + √' . $f($D) . ') / ' . $f(2 * $a) . ' = ' . $f((-$b + sqrt($D)) / (2 * $a))
                    . "; {$x}₂ = (" . $f(-$b) . ' − √' . $f($D) . ') / ' . $f(2 * $a) . ' = ' . $f((-$b - sqrt($D)) / (2 * $a)),
                    'formula_ml' => self::ml('X = (B + sqrt(D))/(T)', ['X' => "{$x}₁", 'B' => $f(-$b), 'D' => $f($D), 'T' => $f(2 * $a)], $f((-$b + sqrt($D)) / (2 * $a)))];
                $steps[] = ['title' => 'Второй корень — со знаком «минус» перед корнем', 'formula' => "{$x}₂ = (" . $f(-$b) . ' − √' . $f($D) . ') / ' . $f(2 * $a) . ' = ' . $f((-$b - sqrt($D)) / (2 * $a)),
                    'formula_ml' => self::ml('X = (B - sqrt(D))/(T)', ['X' => "{$x}₂", 'B' => $f(-$b), 'D' => $f($D), 'T' => $f(2 * $a)], $f((-$b - sqrt($D)) / (2 * $a)))];
            }
            $rs = $D < 0 ? [] : array_values(array_unique([(-$b + sqrt($D)) / (2 * $a), (-$b - sqrt($D)) / (2 * $a)]));
            sort($rs);
            $res = $rs === [] ? 'корней нет' : implode('; ', array_map(fn($v) => "{$x} = " . $f($v), $rs));
            $methods[] = ['title' => 'Способ 1: через дискриминант', 'steps' => $steps, 'result' => $res];
            $int = $rs !== [] && array_reduce($rs, static fn($ok, $v) => $ok && abs($v - round($v)) < 1e-9, true);
            if ($int && abs($a - 1) < 1e-12) {
                $r1 = $rs[0]; $r2 = $rs[count($rs) - 1];
                $methods[] = ['title' => 'Способ 2: по теореме Виета', 'steps' => [
                    ['title' => 'Для x² + p·x + q = 0: сумма корней равна −p, произведение равно q', 'formula' => "{$x}₁ + {$x}₂ = " . $f(-$b) . "; {$x}₁ · {$x}₂ = " . $f($c)],
                    ['title' => 'Подбираем целые числа с таким произведением и суммой', 'formula' => $f($r1) . ' + ' . self::par($r2) . ' = ' . $f($r1 + $r2) . '; ' . $f($r1) . ' · ' . self::par($r2) . ' = ' . $f($r1 * $r2)]],
                    'result' => $res];
            }
            if ($rs !== [] && array_reduce($rs, static fn($ok, $v) => $ok && abs($v * 6 - round($v * 6)) < 1e-9, true)) {
                $fac = $f($a) === '1' ? '' : $f($a) . ' · ';
                $methods[] = ['title' => 'Способ ' . (count($methods) + 1) . ': разложение на множители', 'steps' => [
                    ['title' => 'Раскладываем левую часть: a·(x − x₁)·(x − x₂)', 'formula' => $fac . implode(' · ', array_map(fn($v) => '(' . $x . ($v >= 0 ? ' − ' : ' + ') . $f(abs($v)) . ')', count($rs) === 1 ? [$rs[0], $rs[0]] : $rs)) . ' = 0'],
                    ['title' => 'Произведение равно нулю, когда хотя бы один множитель равен нулю', 'formula' => implode(' или ', array_map(fn($v) => "{$x} = " . $f($v), $rs))]],
                    'result' => $res];
            }
            $h = -$b / (2 * $a); $k = $c - $b * $b / (4 * $a);
            $methods[] = ['title' => 'Способ ' . (count($methods) + 1) . ': выделение полного квадрата', 'steps' => [
                ['title' => 'Делим на a и дополняем до квадрата суммы', 'formula' => ($f($a) === '1' ? '' : $f($a) . ' · ') . '(' . $x . ($h >= 0 ? ' − ' : ' + ') . $f(abs($h)) . ')² ' . ($k >= 0 ? '+ ' : '− ') . $f(abs($k)) . ' = 0'],
                ['title' => 'Переносим и извлекаем корень', 'formula' => '(' . $x . ($h >= 0 ? ' − ' : ' + ') . $f(abs($h)) . ')² = ' . $f(-$k / $a) . ($D >= 0 ? '; ' . $x . ' = ' . $f($h) . ' ± ' . $f(sqrt(max(0, -$k / $a))) : '; квадрат не бывает отрицательным — корней нет')]],
                'result' => $res];
        }
        // Численный способ — всегда: он годится и для уравнений, которые не решаются формулой.
        $methods[] = ['title' => 'Способ ' . (count($methods) + 1) . ': численно — смена знака и деление отрезка пополам', 'steps' => [
            ['title' => 'Считаем левую часть минус правую в точках отрезка и ищем, где меняется знак', 'formula' => "f({$x}) = " . RitaAlgebra::show(RitaAlgebra::parse($expr))],
            ['title' => 'Делим отрезок со сменой знака пополам, пока он не станет меньше миллиардной доли', 'formula' => $roots === [] ? 'смены знака нет' : implode('; ', array_map(fn($v) => "{$x} ≈ " . $f($v), $roots))]],
            'result' => $roots === [] ? 'корней на отрезке нет' : implode('; ', array_map(fn($v) => "{$x} = " . $f($v), $roots))];
        $checks = array_map(function ($v) use ($expr, $x, $fixed, $f) {
            $val = RitaExpression::evaluate($expr, [$x => $v] + $fixed);
            return "подставляем {$x} = " . $f($v) . ': левая часть минус правая = ' . $f(abs($val) < 1e-9 ? 0.0 : $val);
        }, $roots);
        return ['format' => 'rita-solution/1', 'kind' => 'equation', 'task' => $text, 'given' => [['symbol' => '', 'title' => 'уравнение', 'value' => RitaAlgebra::show(RitaAlgebra::parse($expr)) . ' = 0', 'src' => $text]], 'changes' => [],
            'find' => ['symbol' => $x, 'title' => 'корни уравнения'], 'units' => [], 'methods' => $methods, 'checks' => $checks,
            'algorithm' => $poly !== null && $poly[0] != 0.0 ? [
                    ['do' => $ph->say('eq.alg.std.do'), 'formula' => 'a·x² + b·x + c = 0', 'hint' => $ph->say('eq.alg.std.hint')],
                    ['do' => $ph->say('eq.alg.disc.do'), 'formula' => 'D = b² − 4ac', 'hint' => $ph->say('eq.alg.disc.hint')],
                    ['do' => $ph->say('eq.alg.roots.do'), 'formula' => 'x = (−b ± √D) / 2a', 'hint' => $ph->say('eq.alg.roots.hint')],
                    ['do' => $ph->say('eq.alg.vieta.do'), 'formula' => 'x₁ + x₂ = −b / a;  x₁ · x₂ = c / a', 'hint' => $ph->say('eq.alg.vieta.hint')],
                    ['do' => $ph->say('alg.check.do'), 'formula' => null, 'hint' => $ph->say('eq.alg.check.hint')]]
                : ($poly !== null ? [
                    ['do' => $ph->say('eq.alg.move.do'), 'formula' => 'b·x = −c', 'hint' => $ph->say('eq.alg.move.hint')],
                    ['do' => $ph->say('eq.alg.divide.do'), 'formula' => 'x = −c / b', 'hint' => $ph->say('eq.alg.divide.hint')],
                    ['do' => $ph->say('alg.check.do'), 'formula' => null, 'hint' => $ph->say('eq.alg.checklin.hint')]]
                : [['do' => $ph->say('eq.alg.onepart.do'), 'formula' => 'f(x) = 0', 'hint' => $ph->say('eq.alg.onepart.hint')],
                    ['do' => $ph->say('eq.alg.sign.do'), 'formula' => null, 'hint' => $ph->say('eq.alg.sign.hint')],
                    ['do' => $ph->say('eq.alg.bisect.do'), 'formula' => null, 'hint' => $ph->say('eq.alg.bisect.hint')],
                    ['do' => $ph->say('alg.check.do'), 'formula' => null, 'hint' => $ph->say('eq.alg.numcheck.hint')]]),
            'flow' => self::equationFlow($expr, $x, $poly, $roots),
            'answer' => $roots === [] ? $ph->say('eq.answer.none') : (count($roots) === 1 ? $ph->say('eq.answer.one') : $ph->say('eq.answer.many')) . ' ' . implode('; ', array_map(fn($v) => "{$x} = " . $f($v), $roots)) . '.',
            'why' => [], 'context' => null, 'explore' => null, 'assumed' => [],
            'trace' => [['stage' => $ph->say('trace.stage.read'), 'text' => $ph->say('eq.trace.read', ['x' => $x])],
                ['stage' => $ph->say('trace.stage.eqview'), 'text' => $poly === null ? $ph->say('eq.trace.none') : ($poly[0] == 0.0 ? $ph->say('eq.trace.linear') : $ph->say('eq.trace.quad', ['a' => $f($poly[0]), 'b' => $f($poly[1]), 'c' => $f($poly[2])]))],
                ['stage' => $ph->say('trace.stage.ways'), 'text' => $ph->say('eq.trace.ways', ['n' => count($methods)])]],
            'graph' => null];
    }

    /** Блок-схема решения по шагам плана: действие на каждый шаг, подробности — его итог. */
    private static function stepsFlow(string $text, array $plan, array $results, ?string $answer): array
    {
        $say = ['solve' => 'Решить уравнение: перенести всё в одну часть, найти корни, проверить подстановкой', 'table' => 'Составить таблицу значений и построить график',
            'minimize' => 'Перебрать значения, найти наименьшее, уточнить около него', 'maximize' => 'Перебрать значения, найти наибольшее, уточнить около него', 'think' => 'Обдумать вопрос'];
        $f = new RitaFlow(); $f->add('start', 'Начало'); $f->add('io', 'Ввод: задача', [$text]);
        foreach ($plan as $k => $s) $f->add('process', $say[$s['op']] ?? $s['op'], array_values(array_filter(['часть задачи: «' . $s['text'] . '»', isset($s['expr']) ? 'формула: ' . RitaAlgebra::show(RitaAlgebra::parse((string)$s['expr'])) : null, $results[$k]['summary'] ?? null])));
        $f->add('io', 'Вывод: ответ', [$answer ?? '']); $f->add('end', 'Конец');
        return $f->done();
    }

    /** Блок-схема уравнения: приведение, дискриминант и ветви по его знаку, проверка подстановкой. */
    private static function equationFlow(string $expr, string $x, ?array $poly, array $roots): array
    {
        $fmt = static fn(float $v) => RitaCore::fmt($v);
        $f = new RitaFlow(); $f->add('start', 'Начало'); $f->add('io', 'Ввод: уравнение', [RitaAlgebra::show(RitaAlgebra::parse($expr)) . ' = 0']);
        if ($poly !== null && $poly[0] != 0.0) {
            [$a, $b, $c] = $poly; $D = $b * $b - 4 * $a * $c;
            $f->add('process', 'Привести к a·x² + b·x + c = 0', ["a = {$fmt($a)}, b = {$fmt($b)}, c = {$fmt($c)}", 'все слагаемые переносятся в левую часть с обратным знаком']);
            $f->add('process', 'D = b² − 4ac', ['дискриминант показывает, сколько корней: его знак разделяет случаи', "D = {$fmt($D)}"]);
            $f->decision('D < 0?', ["D = {$fmt($D)}"],
                [['io', 'Вывод: корней нет', ['квадрат числа не бывает отрицательным'], 'end']],
                [['decision2', 'D = 0?', ["D = {$fmt($D)}"],
                    [['process', 'x = −b / 2a', ['один корень (два совпавших)']]],
                    [['process', 'x₁,₂ = (−b ± √D) / 2a', ['два корня: ' . implode('; ', array_map(fn($v) => "{$x} = " . $fmt($v), $roots))]]]]]);
            $f->add('process', 'Проверка подстановкой', array_map(fn($v) => "{$x} = " . $fmt($v) . ' обращает уравнение в верное равенство', $roots));
        } elseif ($poly !== null) {
            $f->add('process', 'Перенести: b·x = −c', ['слагаемые с неизвестным — влево, числа — вправо, меняя знак']);
            $f->add('process', 'Разделить: x = −c / b', ['обе части делятся на коэффициент при неизвестном', 'x = ' . implode('; ', array_map($fmt, $roots))]);
            $f->add('process', 'Проверка подстановкой', ['найденное число обращает уравнение в верное равенство']);
        } else {
            $f->add('process', 'f(x) = левая − правая часть', ['формулы корней нет — корни ищутся по смене знака']);
            $f->decision('Знак f меняется на отрезке?', ['значения f считаются в точках отрезка'],
                [['process', 'Делить отрезок пополам, пока он не станет мал', ['оставляется половина, где знак меняется']]],
                [['io', 'Вывод: корней на отрезке нет', [], 'end']]);
        }
        $f->add('io', 'Вывод: ' . ($roots === [] ? 'корней нет' : implode('; ', array_map(fn($v) => "{$x} = " . $fmt($v), $roots))), []);
        $f->add('end', 'Конец');
        return $f->done();
    }

    // ── Система, неравенство, проценты (37-SOLUTION, раздел 11) ─────────────────────────────────────────────────

    private static function base(string $kind, string $text, array $given, array $find, array $methods, array $algorithm, array $flow, array $checks, string $answer, array $trace): array
    {
        return ['format' => 'rita-solution/1', 'kind' => $kind, 'task' => $text, 'given' => $given, 'changes' => [], 'find' => $find, 'units' => [],
            'methods' => $methods, 'algorithm' => $algorithm, 'flow' => $flow, 'checks' => $checks, 'answer' => $answer, 'why' => [], 'context' => null,
            'explore' => null, 'assumed' => [], 'trace' => $trace, 'graph' => null];
    }

    /** Формула этажами из записи «x = a/b» с подстановкой имён; $result — значение после ещё одного «=». */
    private static function ml(string $ascii, array $names = [], ?string $result = null): ?string
    {
        try {
            [$l, $r] = array_map('trim', explode('=', $ascii, 2));
            return RitaAlgebra::equation([RitaAlgebra::parse($l), RitaAlgebra::parse($r), ...($result !== null ? [['v', $result]] : [])], $names);
        } catch (InvalidArgumentException) { return null; }
    }

    /** Определитель 2×2 и 3×3 (для формул Крамера) с записью разложения. */
    private static function det(array $M): float
    {
        if (count($M) === 2) return $M[0][0] * $M[1][1] - $M[0][1] * $M[1][0];
        return $M[0][0] * ($M[1][1] * $M[2][2] - $M[1][2] * $M[2][1]) - $M[0][1] * ($M[1][0] * $M[2][2] - $M[1][2] * $M[2][0]) + $M[0][2] * ($M[1][0] * $M[2][1] - $M[1][1] * $M[2][0]);
    }

    public function system(string $text, array $d, array $raw, string $summary): array
    {
        $f = static fn(float $v) => RitaCore::fmt($v); $V = $d['vars']; $n = count($V); $ph = $this->ph();
        $lines = static fn(array $A, array $b) => implode(';  ', array_map(fn($row, $k) => RitaKinds::linear($row, $b[$k], $V), $A, array_keys($A)));
        $steps = [['title' => 'Записываем систему в виде a·x + b·y … = c', 'formula' => $lines($d['A'], $d['b'])]];
        foreach ($raw['steps'] as $st) $steps[] = ['title' => self::cap($st['say']), 'formula' => $lines($st['A'], $st['b'])];
        $answer = $raw['status'] === 'one' ? implode(', ', array_map(fn($v, $x) => "{$v} = " . $f($x), $V, $raw['x'])) : ($raw['status'] === 'none' ? 'решений нет' : 'бесконечно много решений');
        if ($raw['status'] === 'one') {
            $U = end($raw['steps']) ?: ['A' => $d['A'], 'b' => $d['b']];
            for ($i = $n - 1; $i >= 0; $i--) {
                $known = []; for ($j = $i + 1; $j < $n; $j++) if ($U['A'][$i][$j] != 0.0) $known[] = $f($U['A'][$i][$j]) . ' · ' . $f($raw['x'][$j]);
                $steps[] = ['title' => 'Обратный ход: из уравнения ' . ($i + 1) . ' находим ' . $V[$i], 'formula' => "{$V[$i]} = (" . $f($U['b'][$i]) . ($known !== [] ? ' − ' . implode(' − ', $known) : '') . ') / ' . $f($U['A'][$i][$i]) . ' = ' . $f($raw['x'][$i])];
            }
        } else $steps[] = ['title' => $raw['status'] === 'none' ? 'Получилось неверное равенство 0 = c — решений нет' : 'Получилось 0 = 0 — уравнения зависимы, решений бесконечно много', 'formula' => $answer];
        $methods = [['title' => 'Способ 1: сложение — исключение неизвестных (метод Гаусса)', 'steps' => $steps, 'result' => $answer]];
        if ($raw['status'] === 'one' && $n === 2) {
            // Подстановка: выражаем неизвестное с коэффициентом ±1, если есть, иначе любое ненулевое.
            $pick = null;
            foreach ([1.0, null] as $want) foreach ($d['A'] as $i => $row) foreach ($row as $j => $a) if ($pick === null && $a != 0.0 && ($want === null || abs($a) == 1.0)) $pick = [$i, $j];
            [$i, $j] = $pick; $o = 1 - $j; $k = 1 - $i; $a = $d['A'][$i][$j]; $c = $d['A'][$i][$o]; $bb = $d['b'][$i];
            $expr = "{$V[$j]} = (" . $f($bb) . ' − ' . $f($c) . $V[$o] . ') / ' . $f($a);
            $coef = $d['A'][$k][$o] - $d['A'][$k][$j] * $c / $a; $rhs = $d['b'][$k] - $d['A'][$k][$j] * $bb / $a;
            $methods[] = ['title' => 'Способ 2: подстановка', 'steps' => [
                ['title' => 'Из уравнения ' . ($i + 1) . " выражаем {$V[$j]}", 'formula' => $expr],
                ['title' => 'Подставляем во второе уравнение — остаётся одно неизвестное', 'formula' => RitaKinds::linear([$o === 0 ? $coef : 0.0, $o === 1 ? $coef : 0.0], $rhs, $V)],
                ['title' => "Находим {$V[$o]}", 'formula' => "{$V[$o]} = " . $f($rhs) . ' / ' . $f($coef) . ' = ' . $f($raw['x'][$o])],
                ['title' => "Возвращаемся к выражению для {$V[$j]}", 'formula' => "{$V[$j]} = (" . $f($bb) . ' − ' . $f($c) . ' · ' . $f($raw['x'][$o]) . ') / ' . $f($a) . ' = ' . $f($raw['x'][$j])]],
                'result' => $answer];
        }
        if ($raw['status'] === 'one') {
            $D = self::det($d['A']); $cr = [['title' => 'Главный определитель Δ из коэффициентов при неизвестных', 'formula' => 'Δ = ' . ($n === 2 ? $f($d['A'][0][0]) . ' · ' . self::par($d['A'][1][1]) . ' − ' . self::par($d['A'][0][1]) . ' · ' . self::par($d['A'][1][0]) . ' = ' : '') . $f($D),
                'formula_ml' => $n === 2 ? self::ml('D = a*d - b*c', ['D' => 'Δ', 'a' => $f($d['A'][0][0]), 'd' => self::par($d['A'][1][1]), 'b' => self::par($d['A'][0][1]), 'c' => self::par($d['A'][1][0])], $f($D)) : null]];
            foreach ($V as $j => $v) {
                $M = $d['A']; foreach ($M as $i => $row) $M[$i][$j] = $d['b'][$i];
                $Dj = self::det($M);
                $cr[] = ['title' => "Определитель Δ{$v}: столбец при {$v} заменяем правыми частями", 'formula' => "Δ{$v} = " . $f($Dj) . "; {$v} = Δ{$v} / Δ = " . $f($Dj) . ' / ' . $f($D) . ' = ' . $f($raw['x'][$j]),
                    'formula_ml' => self::ml("{$v} = p/q", ['p' => $f($Dj), 'q' => $f($D)], $f($raw['x'][$j]))];
            }
            $methods[] = ['title' => 'Способ ' . (count($methods) + 1) . ': формулы Крамера (определители)', 'steps' => $cr, 'result' => $answer];
        }
        $checks = $raw['status'] === 'one' ? array_map(function ($row, $k) use ($d, $raw, $f, $V) {
            $sum = 0.0; $parts = []; foreach ($row as $j => $a) { if ($a == 0.0) continue; $sum += $a * $raw['x'][$j]; $parts[] = ($parts === [] ? $f($a) : self::par($a)) . ' · ' . self::par($raw['x'][$j]); }
            return 'уравнение ' . ($k + 1) . ': ' . implode(' + ', $parts) . ' = ' . $f($sum) . ($sum == $d['b'][$k] || abs($sum - $d['b'][$k]) < 1e-9 ? ' — верно' : ' — не сходится');
        }, $d['A'], array_keys($d['A'])) : [];
        $fl = new RitaFlow(); $fl->add('start', 'Начало'); $fl->add('io', 'Ввод: ' . $n . ' уравнения с ' . implode(', ', $V), $d['equations']);
        $fl->add('process', 'Исключать неизвестные сложением уравнений', array_map(static fn($st) => $st['say'], $raw['steps']));
        $fl->decision('Получилось 0 = c, где c ≠ 0?', [], [['io', 'Вывод: решений нет', ['противоречие — система несовместна'], 'end']],
            [['decision2', 'Получилось 0 = 0?', [], [['io', 'Вывод: бесконечно много решений', ['уравнения зависимы'], 'end']],
                [['process', 'Обратный ход: найти неизвестные с последнего уравнения', []], ['process', 'Проверка подстановкой в каждое уравнение', $checks]]]]);
        $fl->add('io', 'Вывод: ' . $answer, []); $fl->add('end', 'Конец');
        return self::base('system', $text, array_map(static fn($e) => ['symbol' => '', 'title' => 'уравнение', 'value' => $e, 'src' => $e], $d['equations']),
            ['symbol' => implode(', ', $V), 'title' => 'неизвестные системы'], $methods,
            [['do' => $ph->say('sys.alg.order.do'), 'formula' => 'a·x + b·y = c', 'hint' => $ph->say('sys.alg.order.hint')],
                ['do' => $ph->say('sys.alg.exclude.do'), 'formula' => null, 'hint' => $ph->say('sys.alg.exclude.hint')],
                ['do' => $ph->say('sys.alg.solve.do'), 'formula' => null, 'hint' => $ph->say('sys.alg.solve.hint')],
                ['do' => $ph->say('sys.alg.rest.do'), 'formula' => null, 'hint' => $ph->say('sys.alg.rest.hint')],
                ['do' => $ph->say('sys.alg.check.do'), 'formula' => null, 'hint' => $ph->say('sys.alg.check.hint')]],
            $fl->done(), $checks, 'Ответ: ' . $answer . '.',
            [['stage' => $ph->say('trace.stage.read'), 'text' => $ph->say('sys.trace.read', ['n' => $n, 'vars' => implode(', ', $V)])],
                ['stage' => $ph->say('trace.stage.view'), 'text' => $ph->say('sys.trace.view')],
                ['stage' => $ph->say('trace.stage.ways'), 'text' => $ph->say('sys.trace.ways', ['n' => count($methods)]) . ($n === 3 ? $ph->say('sys.trace.ways3') : '') . '.'],
                ['stage' => $ph->say('trace.stage.check'), 'text' => $summary]]);
    }

    public function inequality(string $text, array $d, array $roots, array $iv): array
    {
        if ($d['poly'] === null) return $this->inequalityAny($text, $d, $roots, $iv);
        $f = static fn(float $v) => RitaCore::fmt($v); [$a, $b, $c] = $d['poly']; $x = $d['var']; $op = $d['op']; $ph = $this->ph();
        $flip = ['<' => '>', '>' => '<', '≤' => '≥', '≥' => '≤'];
        $answer = "{$x} ∈ {$iv['text']}";
        $methods = []; $fl = new RitaFlow(); $fl->add('start', 'Начало'); $fl->add('io', 'Ввод: неравенство', [$d['shown']]);
        if ($a == 0.0) {
            $op2 = $b < 0 ? $flip[$op] : $op;
            $methods[] = ['title' => 'Способ 1: перенос и деление', 'steps' => [
                ['title' => 'Переносим числа вправо с обратным знаком', 'formula' => self::poly(0, $b, 0, $x) . " {$op} " . $f(-$c)],
                ['title' => $b < 0 ? 'Делим на отрицательное число ' . $f($b) . ' — знак неравенства меняется на противоположный' : 'Делим на положительное число ' . $f($b) . ' — знак сохраняется',
                    'formula' => "{$x} {$op2} " . $f(-$c / $b)],
                ['title' => 'Записываем ответ промежутком', 'formula' => $answer]], 'result' => $answer];
            $fl->add('process', 'Перенести: b·x ' . $op . ' −c', []);
            $fl->decision('b < 0?', ['b = ' . $f($b)], [['process', 'Разделить на b и сменить знак неравенства', ['при делении на отрицательное число знак меняется']]], [['process', 'Разделить на b, знак сохраняется', []]]);
            $algo = [['do' => $ph->say('ineq.alg.move.do'), 'formula' => 'b·x ' . $op . ' −c', 'hint' => $ph->say('ineq.alg.move.hint')],
                ['do' => $ph->say('ineq.alg.divide.do'), 'formula' => null, 'hint' => $ph->say('ineq.alg.divide.hint')],
                ['do' => $ph->say('ineq.alg.write.do'), 'formula' => null, 'hint' => $ph->say('ineq.alg.write.hint')]];
        } else {
            $D = $b * $b - 4 * $a * $c;
            $signs = implode(';  ', array_map(static fn($s) => ($s['from'] === null ? '(−∞' : '(' . RitaCore::fmt($s['from'])) . '; ' . ($s['to'] === null ? '+∞)' : RitaCore::fmt($s['to']) . ')') . ': ' . $s['sign'], $iv['signs']));
            $rootsText = $roots === [] ? $ph->say('ineq.roots.none_d', ['d' => $f($D)]) : implode('; ', array_map(fn($r) => "{$x} = " . $f($r), $roots));
            $methods[] = ['title' => 'Способ 1: метод интервалов', 'steps' => [
                ['title' => 'Приводим к виду a·x² + b·x + c ' . $op . ' 0', 'formula' => self::poly($a, $b, $c, $x) . " {$op} 0"],
                ['title' => 'Находим корни левой части: D = b² − 4ac', 'formula' => 'D = ' . $f($D) . '; ' . $rootsText],
                ['title' => 'Корни делят числовую прямую на промежутки; знак берём в точке каждого', 'formula' => $signs],
                ['title' => 'Выбираем промежутки со знаком «' . (in_array($op, ['<', '≤'], true) ? '−' : '+') . '»' . (in_array($op, ['≤', '≥'], true) ? ' и сами корни' : ''), 'formula' => $answer]], 'result' => $answer];
            $methods[] = ['title' => 'Способ 2: по графику параболы', 'steps' => [
                ['title' => 'График y = a·x² + b·x + c — парабола, ветви ' . ($a > 0 ? 'вверх (a > 0)' : 'вниз (a < 0)'), 'formula' => 'y = ' . self::poly($a, $b, $c, $x)],
                ['title' => 'Точки пересечения с осью x — корни', 'formula' => $rootsText],
                ['title' => 'Неравенство «' . $op . '» — где парабола ' . (in_array($op, ['<', '≤'], true) ? 'ниже' : 'выше') . ' оси' . (in_array($op, ['≤', '≥'], true) ? ' или на ней' : ''), 'formula' => $answer]], 'result' => $answer];
            $fl->add('process', 'Привести к a·x² + b·x + c ' . $op . ' 0', [self::poly($a, $b, $c, $x) . " {$op} 0"]);
            $fl->add('process', 'Найти корни: D = b² − 4ac', [$rootsText]);
            $fl->add('process', 'Отметить корни на прямой, найти знак на каждом промежутке', [$signs]);
            $fl->add('process', 'Выбрать промежутки, где знак подходит', ['«<» — минус, «>» — плюс; нестрогое — с корнями']);
            $algo = [['do' => $ph->say('ineq.alg.left.do'), 'formula' => 'a·x² + b·x + c ' . $op . ' 0', 'hint' => $ph->say('ineq.alg.left.hint')],
                ['do' => $ph->say('ineq.alg.roots.do'), 'formula' => 'D = b² − 4ac', 'hint' => $ph->say('ineq.alg.roots.hint')],
                ['do' => $ph->say('ineq.alg.signs.do'), 'formula' => null, 'hint' => $ph->say('ineq.alg.signs.hint')],
                ['do' => $ph->say('ineq.alg.pick.do'), 'formula' => null, 'hint' => $ph->say('ineq.alg.pick.hint')]];
        }
        $fl->add('io', 'Вывод: ' . $answer, []); $fl->add('end', 'Конец');
        $checks = array_map(static fn($s) => 'в точке ' . RitaCore::fmt($s['at']) . ' левая часть ' . ($s['sign'] === '+' ? 'положительна' : ($s['sign'] === '−' ? 'отрицательна' : 'равна нулю')), $iv['signs']);
        return self::base('inequality', $text, [['symbol' => '', 'title' => 'неравенство', 'value' => $d['shown'], 'src' => $d['shown']]], ['symbol' => $x, 'title' => 'все значения, при которых неравенство верно'],
            $methods, $algo, $fl->done(), $checks, 'Ответ: ' . $answer . '.',
            [['stage' => $ph->say('trace.stage.read'), 'text' => $ph->say('ineq.trace.read', ['shown' => $d['shown'], 'x' => $x, 'op' => $op])],
                ['stage' => $ph->say('trace.stage.view'), 'text' => $a == 0.0 ? $ph->say('ineq.trace.linear') : $ph->say('ineq.trace.quad')],
                ['stage' => $ph->say('trace.stage.check'), 'text' => $ph->say('ineq.trace.check')]]);
    }

    /** Неравенство с многочленом выше второй степени: метод интервалов по корням точного решателя (38-EQUATIONS). */
    private function inequalityAny(string $text, array $d, array $roots, array $iv): array
    {
        $x = $d['var']; $op = $d['op']; $ph = $this->ph();
        $answer = "{$x} ∈ {$iv['text']}";
        $texts = $d['roots_text'] ?? [];
        $rootsText = $roots === [] ? $ph->say('ineq.roots.none')
            : implode('; ', array_map(static fn($r, $k) => "{$x} = " . (isset($texts[$k]) && str_replace(['-', '.'], ['−', ','], $texts[$k]) !== str_replace(['-', '.'], ['−', ','], RitaCore::fmt($r)) ? $texts[$k] . ' ≈ ' . RitaCore::fmt($r) : RitaCore::fmt($r)), $roots, array_keys($roots)));
        $signs = implode(';  ', array_map(static fn($s) => ($s['from'] === null ? '(−∞' : '(' . RitaCore::fmt($s['from'])) . '; ' . ($s['to'] === null ? '+∞)' : RitaCore::fmt($s['to']) . ')') . ': ' . $s['sign'], $iv['signs']));
        $methods = [['title' => 'Способ 1: метод интервалов', 'steps' => [
            ['title' => 'Переносим всё в левую часть: f(' . $x . ') ' . $op . ' 0', 'formula' => $d['shown']],
            ['title' => 'Находим корни левой части — границы промежутков', 'formula' => $rootsText],
            ['title' => 'Корни делят числовую прямую на промежутки; знак берём в точке каждого', 'formula' => $signs],
            ['title' => 'Выбираем промежутки со знаком «' . (in_array($op, ['<', '≤'], true) ? '−' : '+') . '»' . (in_array($op, ['≤', '≥'], true) ? ' и сами корни' : ''), 'formula' => $answer]], 'result' => $answer]];
        $fl = new RitaFlow(); $fl->add('start', 'Начало'); $fl->add('io', 'Ввод: неравенство', [$d['shown']]);
        $fl->add('process', 'Перенести всё влево: f(' . $x . ') ' . $op . ' 0', []);
        $fl->add('process', 'Найти корни f(' . $x . ') = 0', [$rootsText]);
        $fl->add('process', 'Найти знак на каждом промежутке', [$signs]);
        $fl->add('process', 'Выбрать промежутки, где знак подходит', ['«<» — минус, «>» — плюс; нестрогое — с корнями']);
        $fl->add('io', 'Вывод: ' . $answer, []); $fl->add('end', 'Конец');
        $algo = [['do' => $ph->say('ineq.alg.left.do'), 'formula' => 'f(' . $x . ') ' . $op . ' 0', 'hint' => $ph->say('ineq.alg.left.hint')],
            ['do' => $ph->say('ineq.alg.allroots.do'), 'formula' => null, 'hint' => $ph->say('ineq.alg.allroots.hint')],
            ['do' => $ph->say('ineq.alg.signs.do'), 'formula' => null, 'hint' => $ph->say('ineq.alg.signs2.hint')],
            ['do' => $ph->say('ineq.alg.pick.do'), 'formula' => null, 'hint' => $ph->say('ineq.alg.pick.hint')]];
        $checks = array_map(static fn($s) => 'в точке ' . RitaCore::fmt($s['at']) . ' левая часть ' . ($s['sign'] === '+' ? 'положительна' : ($s['sign'] === '−' ? 'отрицательна' : 'равна нулю')), $iv['signs']);
        return self::base('inequality', $text, [['symbol' => '', 'title' => 'неравенство', 'value' => $d['shown'], 'src' => $d['shown']]], ['symbol' => $x, 'title' => 'все значения, при которых неравенство верно'],
            $methods, $algo, $fl->done(), $checks, 'Ответ: ' . $answer . '.',
            [['stage' => $ph->say('trace.stage.read'), 'text' => $ph->say('ineq.trace.read', ['shown' => $d['shown'], 'x' => $x, 'op' => $op])],
                ['stage' => $ph->say('trace.stage.view'), 'text' => $ph->say('ineq.trace.any')],
                ['stage' => $ph->say('trace.stage.check'), 'text' => $ph->say('ineq.trace.check')]]);
    }

    public function percent(string $text, array $q, float $v, string $summary): array
    {
        $f = static fn(float $x) => RitaCore::fmt($x); $ph = $this->ph();
        $m = []; $given = []; $find = ['symbol' => 'x', 'title' => ''];
        switch ($q['kind']) {
            case 'of':
                $given = [['symbol' => 'N', 'title' => 'число', 'value' => $f($q['n']), 'src' => ''], ['symbol' => 'p', 'title' => 'процент', 'value' => $f($q['p']) . ' %', 'src' => '']]; $find['title'] = $f($q['p']) . ' % от числа';
                $m[] = ['title' => 'Способ 1: через дробь', 'steps' => [['title' => 'Процент — сотая часть: p % = p / 100', 'formula' => $f($q['p']) . ' % = ' . $f($q['p'] / 100)], ['title' => 'Умножаем число на эту дробь', 'formula' => 'x = ' . $f($q['n']) . ' · ' . $f($q['p'] / 100) . ' = ' . $f($v), 'formula_ml' => self::ml('x = N*p/100', ['N' => $f($q['n']), 'p' => $f($q['p'])], $f($v))]], 'result' => 'x = ' . $f($v)];
                $m[] = ['title' => 'Способ 2: через пропорцию', 'steps' => [['title' => 'Число — это 100 %, искомое — p %', 'formula' => $f($q['n']) . ' — 100 %;  x — ' . $f($q['p']) . ' %'], ['title' => 'Перемножаем крест-накрест', 'formula' => 'x = ' . $f($q['n']) . ' · ' . $f($q['p']) . ' / 100 = ' . $f($v)]], 'result' => 'x = ' . $f($v)];
                $m[] = ['title' => 'Способ 3: через 1 %', 'steps' => [['title' => 'Находим 1 % — делим число на 100', 'formula' => '1 % = ' . $f($q['n']) . ' / 100 = ' . $f($q['n'] / 100)], ['title' => 'Умножаем на число процентов', 'formula' => $f($q['p']) . ' % = ' . $f($q['n'] / 100) . ' · ' . $f($q['p']) . ' = ' . $f($v)]], 'result' => 'x = ' . $f($v)];
                break;
            case 'share':
                $given = [['symbol' => 'a', 'title' => 'часть', 'value' => $f($q['a']), 'src' => ''], ['symbol' => 'N', 'title' => 'целое', 'value' => $f($q['n']), 'src' => '']]; $find['title'] = 'сколько процентов составляет часть от целого';
                $m[] = ['title' => 'Способ 1: через деление', 'steps' => [['title' => 'Делим часть на целое и умножаем на 100 %', 'formula' => 'x = ' . $f($q['a']) . ' / ' . $f($q['n']) . ' · 100 % = ' . $f($v) . ' %', 'formula_ml' => self::ml('x = a/N*100', ['a' => $f($q['a']), 'N' => $f($q['n'])], $f($v) . ' %')]], 'result' => 'x = ' . $f($v) . ' %'];
                $m[] = ['title' => 'Способ 2: через пропорцию', 'steps' => [['title' => 'Целое — 100 %, часть — x %', 'formula' => $f($q['n']) . ' — 100 %;  ' . $f($q['a']) . ' — x %'], ['title' => 'Перемножаем крест-накрест', 'formula' => 'x = ' . $f($q['a']) . ' · 100 / ' . $f($q['n']) . ' = ' . $f($v)]], 'result' => 'x = ' . $f($v) . ' %'];
                break;
            case 'whole':
                $given = [['symbol' => 'a', 'title' => 'часть', 'value' => $f($q['a']), 'src' => ''], ['symbol' => 'p', 'title' => 'процент', 'value' => $f($q['p']) . ' %', 'src' => '']]; $find['title'] = 'число, у которого p % равны части';
                $m[] = ['title' => 'Способ 1: через дробь', 'steps' => [['title' => 'p % числа — это число, умноженное на p / 100; делим часть на эту дробь', 'formula' => 'x = ' . $f($q['a']) . ' / ' . $f($q['p'] / 100) . ' = ' . $f($v), 'formula_ml' => self::ml('x = a/(p/100)', ['a' => $f($q['a']), 'p' => $f($q['p'])], $f($v))]], 'result' => 'x = ' . $f($v)];
                $m[] = ['title' => 'Способ 2: через пропорцию', 'steps' => [['title' => 'Искомое — 100 %, часть — p %', 'formula' => 'x — 100 %;  ' . $f($q['a']) . ' — ' . $f($q['p']) . ' %'], ['title' => 'Перемножаем крест-накрест', 'formula' => 'x = ' . $f($q['a']) . ' · 100 / ' . $f($q['p']) . ' = ' . $f($v)]], 'result' => 'x = ' . $f($v)];
                $m[] = ['title' => 'Способ 3: через 1 %', 'steps' => [['title' => 'Находим 1 % — делим часть на число процентов', 'formula' => '1 % = ' . $f($q['a']) . ' / ' . $f($q['p']) . ' = ' . $f($q['a'] / $q['p'])], ['title' => 'Всё число — 100 %', 'formula' => 'x = ' . $f($q['a'] / $q['p']) . ' · 100 = ' . $f($v)]], 'result' => 'x = ' . $f($v)];
                break;
            case 'change':
                $k = 1 + ($q['up'] ? 1 : -1) * $q['p'] / 100; $pm = $q['up'] ? '+' : '−';
                $given = [['symbol' => 'a', 'title' => 'значение после изменения', 'value' => $f($q['a']), 'src' => ''], ['symbol' => 'p', 'title' => ($q['up'] ? 'увеличение' : 'уменьшение'), 'value' => $f($q['p']) . ' %', 'src' => '']]; $find['title'] = 'значение до изменения';
                $m[] = ['title' => 'Способ 1: через множитель', 'steps' => [['title' => 'После ' . ($q['up'] ? 'увеличения' : 'уменьшения') . " на p % число умножилось на (1 {$pm} p/100)", 'formula' => "x · (1 {$pm} " . $f($q['p']) . ' / 100) = ' . $f($q['a']) . ';  x · ' . $f($k) . ' = ' . $f($q['a'])],
                    ['title' => 'Делим на множитель', 'formula' => 'x = ' . $f($q['a']) . ' / ' . $f($k) . ' = ' . $f($v), 'formula_ml' => self::ml('x = a/k', ['a' => $f($q['a']), 'k' => $f($k)], $f($v))]], 'result' => 'x = ' . $f($v)];
                $m[] = ['title' => 'Способ 2: через пропорцию', 'steps' => [['title' => 'Исходное — 100 %, полученное — ' . $f(100 * $k) . ' %', 'formula' => 'x — 100 %;  ' . $f($q['a']) . ' — ' . $f(100 * $k) . ' %'], ['title' => 'Перемножаем крест-накрест', 'formula' => 'x = ' . $f($q['a']) . ' · 100 / ' . $f(100 * $k) . ' = ' . $f($v)]], 'result' => 'x = ' . $f($v)];
                $m[0]['steps'][] = ['title' => $ph->say($q['up'] ? 'pct.error.up' : 'pct.error.down', ['p' => $f($q['p'])]), 'formula' => ($q['up'] ? $f($q['a']) . ' − ' : $f($q['a']) . ' + ') . $f($q['p']) . ' % = ' . $f($q['a'] * (1 + ($q['up'] ? -1 : 1) * $q['p'] / 100)) . ' ≠ ' . $f($v)];
                break;
        }
        $fl = new RitaFlow(); $fl->add('start', 'Начало'); $fl->add('io', 'Ввод: ' . implode(', ', array_map(static fn($g) => $g['symbol'] . ' = ' . $g['value'], $given)), []);
        $fl->add('process', 'Записать p % как дробь p / 100 или составить пропорцию «100 % — …»', []);
        foreach ($m[0]['steps'] as $st) if (!str_starts_with($st['title'], 'Частая ошибка')) $fl->add('process', $st['formula'], [$st['title']]);
        $fl->add('process', 'Проверка обратным действием', []); $fl->add('io', 'Вывод: x = ' . $f($v) . ($q['kind'] === 'share' ? ' %' : ''), []); $fl->add('end', 'Конец');
        $back = match ($q['kind']) { 'of' => $f($v) . ' / ' . $f($q['n']) . ' · 100 % = ' . $f($q['p']) . ' %', 'share' => $f($q['n']) . ' · ' . $f($v) . ' / 100 = ' . $f($q['a']),
            'whole' => $f($v) . ' · ' . $f($q['p']) . ' / 100 = ' . $f($q['a']), 'change' => $f($v) . ' · ' . RitaCore::fmt(1 + ($q['up'] ? 1 : -1) * $q['p'] / 100) . ' = ' . $f($q['a']) };
        return self::base('percent', $text, $given, $find, $m,
            [['do' => $ph->say('pct.alg.remember.do'), 'formula' => 'p % = p / 100', 'hint' => $ph->say('pct.alg.remember.hint')],
                ['do' => $ph->say('pct.alg.whole.do'), 'formula' => null, 'hint' => $ph->say('pct.alg.whole.hint')],
                ['do' => $ph->say('pct.alg.prop.do'), 'formula' => 'целое — 100 %;  часть — p %', 'hint' => $ph->say('pct.alg.prop.hint')],
                ['do' => $ph->say('pct.alg.back.do'), 'formula' => null, 'hint' => $ph->say('pct.alg.back.hint')]],
            $fl->done(), [$ph->say('pct.back.check', ['expr' => $back])], $summary,
            [['stage' => $ph->say('trace.stage.read'), 'text' => $ph->say('pct.trace.read', ['kind' => $ph->say('pct.kind.' . $q['kind'])])],
                ['stage' => $ph->say('trace.stage.ways'), 'text' => $ph->say('pct.trace.ways', ['n' => count($m)])]]);
    }

    private static function par(float $v): string { $s = RitaCore::fmt($v); return $v < 0 ? "({$s})" : $s; }

    private static function poly(float $a, float $b, float $c, string $x): string
    {
        $parts = [];
        foreach ([[$a, "{$x}²"], [$b, $x], [$c, '']] as [$k, $t]) {
            if ($k == 0.0) continue;
            $abs = abs($k); $num = $t !== '' && $abs == 1.0 ? '' : RitaCore::fmt($abs);
            $parts[] = ($parts === [] ? ($k < 0 ? '−' : '') : ($k < 0 ? ' − ' : ' + ')) . $num . $t;
        }
        return $parts === [] ? '0' : implode('', $parts);
    }
}

/**
 * Блок-схема rita-flow/1: блоки (start, end, io, process, decision) и связи с подписями «да», «нет». Ветвь «да»
 * проверки идёт дальше вниз, ветвь «нет» — вправо; ветви сходятся на следующем блоке после проверки.
 */
final class RitaFlow
{
    private array $blocks = [];
    private array $edges = [];
    /** @var list<array{string, ?string}> концы, которые соединяются со следующим блоком: [id, подпись] */
    private array $open = [];
    /** @var list<array{string, ?string}> концы ветвей, которые завершают алгоритм: соединяются с блоком «Конец» */
    private array $toEnd = [];

    public function add(string $type, string $text, array $detail = [], int $col = 0): string
    {
        $id = 'b' . count($this->blocks);
        $this->blocks[] = ['id' => $id, 'type' => $type, 'text' => $text, 'detail' => array_values(array_filter($detail, static fn($d) => $d !== '')), 'col' => $col];
        foreach ([...$this->open, ...($type === 'end' ? $this->toEnd : [])] as [$from, $label]) $this->edges[] = ['from' => $from, 'to' => $id, 'label' => $label];
        if ($type === 'end') $this->toEnd = [];
        $this->open = $type === 'end' ? [] : [[$id, null]];
        return $id;
    }

    /** Проверка: ветвь «да» — вниз, «нет» — вправо; каждая ветвь — список блоков [тип, текст, подробности] или вложенная проверка. */
    public function decision(string $text, array $detail, array $yes, array $no, int $col = 0): void
    {
        $d = $this->add('decision', $text, $detail, $col);
        $this->open = [[$d, 'да']];
        $ends = $this->branch($yes, $col);
        $this->open = [[$d, 'нет']];
        $ends = [...$ends, ...$this->branch($no, $col + 1)];
        $this->open = $ends;
    }

    private function branch(array $items, int $col): array
    {
        foreach ($items as $it) {
            if ($it[0] === 'decision2') { $this->decision($it[1], $it[2], $it[3], $it[4], $col); continue; }
            $this->add($it[0], $it[1], $it[2] ?? [], $col);
            // Ветвь, которая завершает алгоритм («корней нет»), идёт прямо к концу, мимо следующих блоков.
            if (($it[3] ?? null) === 'end') { $this->toEnd = [...$this->toEnd, ...$this->open]; $this->open = []; }
        }
        return $this->open;
    }

    public function done(): array { return ['format' => 'rita-flow/1', 'blocks' => $this->blocks, 'edges' => $this->edges]; }
}
