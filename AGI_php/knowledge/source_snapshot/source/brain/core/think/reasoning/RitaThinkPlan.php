<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: Задачи и процессы: план шагов, что с предметом делают, последствия действия, варианты.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkPlan
{
    /**
     * Вопрос о том, что с вещью делают (связь undergoes): «что жарят?», «что можно резать?» — вещи, над которыми
     * совершают действие (и его виды: «что готовят?» — и то, что жарят); «что делают с рыбой?» — действия над вещью
     * (из значений слова — то, о котором это известно). → {kind: what|with, …} или null
     */
    private function undergoAsk(array $sit): ?array
    {
        if (($w = $this->placeWho($sit)) !== null) return $w;
        if (($sit['qword'] ?? null) !== 'q:what') return null;
        $words = array_filter($sit['nps'], fn($n) => $n['kind'] === 'word' && is_string($n['head'] ?? null) && !in_array($n['head'], ['что', 'это'], true));
        if ($sit['verb'] === 'делать') {
            // «Что делают в школе?» — место: для чего оно, кто там работает и что делает, порядок работы заведения.
            $at = array_values(array_filter($words, fn($n) => in_array($n['prep'], ['в', 'на'], true) && in_array('prep', (array)$n['cases'], true)));
            if (count($at) === 1 && count($words) === 1 && is_string($at[0]['concept'] ?? null) && $this->world->concept((string)$at[0]['concept']) !== null) return $this->placeActs((string)$at[0]['concept'], (string)$at[0]['head']);
            // Заведение по имени: «в Макдональдсе» — имени нет в картине мира, но модель применяется по имени.
            $named = array_values(array_filter($sit['nps'], fn($n) => in_array($n['prep'], ['в', 'на'], true) && in_array($n['kind'], ['name', 'unknown'], true)));
            if (count($named) === 1 && $words === [] && (new RitaSystem($this->mem, $this->world, new RitaTrace()))->modelOf(null, implode(' ', array_column($sit['readings'], 'word'))) !== null) {
                return $this->placeActs(null, implode(' ', array_column($sit['readings'], 'word')), $named[0]['prep'] . ' ' . $named[0]['head']);
            }
            $with = array_values(array_filter($words, fn($n) => $n['prep'] === 'с' && in_array('ins', (array)$n['cases'], true)));
            if (count($with) !== 1 || count($words) !== 1) return null;
            $head = (string)$with[0]['head'];
            // Имя с признаками называет понятие точно («орфографическая ошибка»): другие понятия с тем же главным словом
            // («вычислительная ошибка») — не кандидаты (Т6, D-291r); перебор по главному слову — только у голого слова.
            $wmods = array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, (array)($with[0]['mods'] ?? []))));
            $named = $wmods !== [] ? $this->world->findByName($head, $wmods) : null;
            $cands = $named !== null ? [] : array_values(array_unique(array_merge(array_map(fn($x) => (string)$x['concept'], array_filter($this->word->senses($head), fn($x) => ($x['class'] ?? '') === 'object')), $this->world->allByHead($head))));
            $best = $named ?? (is_string($with[0]['concept'] ?? null) && $this->world->concept((string)$with[0]['concept']) !== null ? (string)$with[0]['concept'] : null);
            $bestN = $best === null ? 0 : count($this->world->relations($best, 'undergoes'));
            foreach ($cands as $c) if ($this->world->concept($c) !== null && ($n = count($this->world->relations($c, 'undergoes'))) > $bestN) { $best = $c; $bestN = $n; }
            // Намерение в контексте (RitaIntent): «в экологии лес считают» — если связей undergoes нет ни у кого.
            $intent = new RitaIntent($this->mem);
            if ($bestN === 0) foreach (array_unique(array_filter([$best, ...$cands])) as $c) if ($intent->of((string)$c) !== []) { $best = (string)$c; break; }
            if ($best === null) return null;
            $rels = $this->world->relations($best, 'undergoes');
            return ['kind' => 'with', 'concept' => $best, 'acts' => array_slice(array_values(array_unique(array_column($rels, 'obj'))), 0, 6), 'ctx' => $intent->byWhere($best),
                'proof' => array_merge(...array_map(fn($r) => $r['proof'], $rels ?: [['proof' => []]]))];
        }
        // «Что жарят?» (3 л. мн.) или «что можно резать?» (инфинитив при «можно»).
        $verb = null;
        if ($sit['verb'] !== null && ($sit['verb_gram'] ?? '') === '3p') $verb = (string)$sit['verb'];
        elseif ($sit['verb'] === null && in_array('можно', array_column($sit['readings'], 'lemma'), true)) {
            foreach ($sit['verbs'] as $v) if (in_array('inf', (array)$v['grams'], true)) { $verb = (string)$v['lemma']; break; }
        }
        if ($verb === null || $words !== []) return null;
        $acts = $this->world->actionsOfVerb($verb);
        // Глагол словаря без действия в картине мира — «пока не знаю, что поливают», а не «не поняла».
        if ($acts === []) return array_filter($this->word->analyze($verb), fn($a) => $a['pos'] === 'VERB') !== [] ? ['kind' => 'what', 'verb' => $verb, 'items' => [], 'proof' => []] : null;
        $in = implode(',', array_fill(0, count($acts), '?'));
        $acts = array_values(array_unique(array_merge($acts, array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj IN ({$in})", $acts), 'subj'))));
        $in = implode(',', array_fill(0, count($acts), '?'));
        $rows = $this->mem->rows("SELECT subj, obj, status FROM rita_relation WHERE rel = 'undergoes' AND obj IN ({$in}) ORDER BY n, subj", $acts);
        $told = array_column(array_filter($rows, fn($r) => $r['status'] === 'given'), 'subj');
        $items = array_values(array_unique(array_filter(array_column($rows, 'subj'), fn($c) => $this->world->concept($c) !== null)));
        // Вид, чей род уже в перечне, не повторяется: «режут еду и материал», а не «еду, материал, апельсин, перец…» (L-107).
        // Сказанное в разговоре («повар жарит рыбу») остаётся: оно важно собеседнику.
        $items = array_values(array_filter($items, fn($c) => in_array($c, $told, true) || array_filter($items, fn($g) => $g !== $c && $this->world->isa($c, $g)) === []));
        $items = array_slice($items, 0, 6);
        return ['kind' => 'what', 'verb' => $verb, 'items' => $items, 'proof' => array_map(fn($r) => "rita_relation:{$r['subj']}|undergoes|{$r['obj']}", $rows)];
    }

    /**
     * Задача → цель → средства. Состояние или желание (rita_order problem.goal: «сломаться» → починить, «холодно» →
     * согреться; «хочу есть» — цель сама) даёт цель-действие; средства — из картины мира: специалисты, которые это
     * умеют, вещи-изделия, которые для этого служат (сначала самые специальные), места (назначение места или цель его
     * клиентов) и основные средства из данных. «Что делать?» без задачи — последняя задача разговора.
     */
    private function problemAsk(array $sit): ?array
    {
        $low = array_map(fn($r) => mb_strtolower((string)($r['word'] ?? '')), $sit['readings']);
        $lem = array_values(array_filter(array_merge(array_column($sit['readings'], 'lemma'), $low)));
        $words = array_values(array_filter($sit['nps'], fn($n) => $n['kind'] === 'word' && is_string($n['head'] ?? null) && !in_array($n['head'], ['что', 'я', 'мне', 'меня', 'это'], true) && !str_starts_with((string)($n['concept'] ?? ''), 'ptr:') && !str_starts_with((string)($n['concept'] ?? ''), 'person:')));
        $p = null;
        // Решение из рассказа: «Если холодно, надо надеть свитер» — состояние → действие (solved_by), вещь (needs).
        if (($told = $this->learnSolutionTold($sit)) !== null) return $told;
        // Задача — утверждение о себе или о вещи («у меня сломался стул», «мне холодно»); вопрос «почему кошка грязная?» — нет.
        $statement = $sit['qword'] === null && $sit['qmark'] !== 'yes';
        if ($statement) foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'problem.goal' AND version = 1 ORDER BY n") as $r) if (in_array($r['key_name'], $lem, true)) {
            $kv = [];
            foreach (explode(';', (string)$r['dir']) as $x) { [$k, $v] = array_pad(explode('=', $x, 2), 2, ''); $kv[trim($k)] = trim($v); }
            $p = ['goal' => $kv['goal'] ?? '', 'say' => $kv['say'] ?? '', 'obj' => null, 'means' => array_values(array_filter(explode(',', $kv['means'] ?? ''))), 'service' => $kv['service'] ?? '', 'state' => (string)$r['key_name']];
            if (($kv['obj'] ?? '') === 'yes' && $words !== [] && is_string($words[0]['concept'] ?? null) && $this->world->concept((string)$words[0]['concept']) !== null) $p['obj'] = (string)$words[0]['concept'];
            if (($kv['obj'] ?? '') === 'yes' && $p['obj'] === null) $p = null;
            if ($p !== null) break;
        }
        // Желание: «хочу есть», «хочу пить» — цель — сам инфинитив.
        if ($p === null && $statement && in_array('хотеть', $lem, true)) foreach ($sit['verbs'] as $v) if (in_array('inf', (array)$v['grams'], true) && ($a = $this->world->actionsOfVerb((string)$v['lemma'])) !== []) {
            $p = ['goal' => (string)$a[0], 'say' => (string)$v['lemma'], 'obj' => null, 'means' => [], 'service' => ''];
            foreach ($this->mem->rows("SELECT dir FROM rita_order WHERE tbl = 'problem.goal' AND version = 1") as $r) if (str_contains((string)$r['dir'], 'goal=' . $a[0] . ';')) { foreach (explode(';', (string)$r['dir']) as $x) { [$k, $vv] = array_pad(explode('=', $x, 2), 2, ''); if (trim($k) === 'means') $p['means'] = array_values(array_filter(explode(',', $vv))); if (trim($k) === 'say') $p['say'] = trim($vv); } break; }
            break;
        }
        $session = $this->curSession;
        // «Что делать?» — после задачи в разговоре.
        if ($p === null && in_array('делать', array_column($sit['verbs'], 'lemma'), true) && $sit['qword'] === 'q:what' && $words === []) $p = json_decode((string)($this->wmGet($session, 'problem') ?? ''), true) ?: null;
        // Выученные решения состояния: «холодно» — state:холодно solved_by «надеть свитер».
        $told = [];
        if ($statement || $p !== null) foreach (array_unique(array_merge($lem, isset($p['state']) ? [$p['state']] : [])) as $l) {
            if ($this->world->concept('state:' . $l) === null) continue;
            foreach ($this->world->relations('state:' . $l, 'solved_by') as $r) $told[] = $this->actPhrase((string)$r['obj']);
            if ($told !== []) { $p ??= ['goal' => '', 'say' => '', 'obj' => null, 'means' => [], 'service' => '']; $p['state'] = $l; break; }
        }
        if ($p !== null) $p['told'] = $told;
        if ($p === null || (($p['goal'] === '' || $this->world->concept($p['goal']) === null) && $told === [])) return null;
        $this->wmSet($session, 'problem', 'focus', 0, json_encode($p, JSON_UNESCAPED_UNICODE));
        $acts = array_values(array_filter([$p['goal'], $p['service']], fn($a) => $a !== '' && $this->world->concept($a) !== null));
        if ($acts === []) $acts = ['act:action'];
        $in = implode(',', array_fill(0, count($acts), '?'));
        $proof = array_map(fn($a) => "rita_order:problem.goal|{$a}", $acts);
        $people = array_values(array_unique(array_filter(array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'can' AND obj IN ({$in}) ORDER BY n, subj", $acts), 'subj'), fn($c) => $this->world->isa((string)$c, 'obj:specialist'))));
        // Специалист — к вещи: умеет ещё что-то из того, что с ней делают (портной шьёт одежду — стул ему не к месту).
        if ($p['obj'] !== null && in_array($p['goal'], ['act:repair', 'act:make_things', 'act:work'], true)) {
            $und = array_column($this->world->relations($p['obj'], 'undergoes'), 'obj');
            $und = array_diff($und, $acts, ['act:make_things', 'act:repair', 'act:work']);   // общее — не довод
            $people = array_values(array_filter($people, fn($c) => count(array_intersect(array_column($this->world->relations((string)$c, 'can'), 'obj'), $und)) > 0));
        }
        // Место — куда ходят: место, здание, помещение; учреждение — если в нём работают или в него приходят.
        $isPlace = fn(string $c) => array_filter(['obj:place', 'obj:building', 'obj:premises'], fn($g) => $this->world->isa($c, $g)) !== []
            || ($this->world->isa($c, 'obj:group_people') && $this->mem->value("SELECT 1 FROM rita_relation WHERE obj = ? AND rel IN ('visits', 'works_in') LIMIT 1", [$c]) !== null);
        $users = array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'used_for' AND obj IN ({$in})", $acts), 'subj');
        $places = array_values(array_unique(array_merge(array_filter($users, $isPlace), array_column($this->mem->rows("SELECT v.obj FROM rita_relation c JOIN rita_relation v ON v.subj = c.subj AND v.rel = 'visits' WHERE c.rel = 'comes_for' AND c.obj IN ({$in})", $acts), 'obj'))));
        $tools = array_values(array_filter(array_unique($users), fn($c) => !$isPlace((string)$c) && $this->world->isa((string)$c, 'obj:artifact')));
        usort($tools, fn($a, $b) => count($this->world->relations((string)$a, 'used_for')) <=> count($this->world->relations((string)$b, 'used_for')));
        $base = array_values(array_filter($p['means'], fn($c) => $this->world->concept($c) !== null));
        // Основных средств из данных хватает — граф не добавляет случайного («кондиционер, чтобы согреться»).
        $means = array_values(array_unique(count($base) >= 2 || ($base !== [] && $p['obj'] === null) ? $base : array_merge($base, array_slice($tools, 0, 3))));
        $text = [];
        $nm = fn(string $c, string $case = 'nom') => $this->speak->phrase($c, $case);
        $cap = fn(string $t) => mb_strtoupper(mb_substr($t, 0, 1)) . mb_substr($t, 1);
        // Своё решение из рассказа — первым: «Ты советовал: надеть свитер».
        foreach ($p['told'] ?? [] as $t) { $text[] = 'Ты советовал: ' . $t . '.'; }
        if (($p['goal'] ?? '') === '' ) return $text === [] ? null : ['text' => $text, 'proof' => $proof, 'problem' => $p];
        if ($p['obj'] !== null) {
            $text[] = $cap($nm($p['obj'], 'acc')) . ' можно ' . $p['say'] . '.';
            if ($people !== []) $text[] = 'Это умеет ' . self::orList(array_map($nm, array_slice($people, 0, 2))) . '.';
            if ($means !== []) $text[] = 'Понадобится: ' . self::andList(array_map($nm, array_slice($means, 0, 3))) . '.';
        } else {
            if ($means !== []) $text[] = 'Чтобы ' . $p['say'] . ', ' . (count($means) > 1 ? 'помогут ' : 'поможет ') . self::andList(array_map($nm, array_slice($means, 0, 3))) . '.';
            if ($places !== []) $text[] = ($means === [] ? 'Чтобы ' . $p['say'] . ', можно' : 'Можно') . ' пойти ' . self::orList(array_map(fn($c) => $this->word->placePrep((string)$this->world->concept($c)['head']) . ' ' . $nm($c, 'acc'), array_slice($places, 0, 2))) . '.';
            if ($people !== []) $text[] = 'Поможет ' . self::orList(array_map($nm, array_slice($people, 0, 2))) . '.';
        }
        if ($text === []) $text[] = 'Чтобы ' . $p['say'] . ', пока не знаю, что поможет. Расскажи — я запомню.';
        return ['text' => $text, 'proof' => $proof, 'problem' => $p];
    }

    /**
     * План сложной задачи: RitaPlanner разбирает текст на шаги (порядок, условия, циклы), каждый шаг сопоставляется с
     * действием картины мира (граф: глагол шага → действие) и с командой ядра (plan.kernel). Нет признака плана → null.
     */
    private function planTask(string $session, string $text): ?array
    {
        $vocab = RitaPlanner::vocab($this->mem);
        $plan = RitaPlanner::plan($text, $vocab);
        if (!RitaPlanner::signalled($plan)) return null;
        // План — инструкция (повелительное наклонение или инфинитив: «сначала проверь…», «затем вырезать»). Рассказ в
        // изъявительном («пекарь замешивает тесто, потом печник печёт хлеб») — знание о мире, его запоминает разбор.
        if ($this->narrativeSteps(array_column($plan['steps'], 'text'))) return null;
        // Вычисления — дело решателя (solveText, как в thinkMessage): цепочка «Реши…, а потом найди…» не план.
        foreach (array_merge([$text], array_column($plan['steps'], 'text')) as $t) if ($this->solveText($t) !== null) return null;
        // Расчёт по методу библиотеки («Подбери двигатель: сила тяги 2000 Н, скорость 1,5 м/с») — тоже не план-инструкция:
        // его решает слой задач (D-484m).
        if ((new RitaMethodLibrary($this->mem))->select('engineering', '', $text)['full'] !== null) return null;
        $plan = RitaPlanner::bind($plan, $vocab, fn(string $step): array => ['act' => $this->planAct($step)]);
        $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]) + 1;
        return ['reply' => RitaPlanner::render($plan, $vocab), 'act' => 'plan', 'competence' => 'plan', 'query' => 'plan', 'move' => 'answer',
            'claims' => [], 'plan' => array_map(fn($s) => ['kind' => 'plan_' . $s['kind'], 'text' => $s['text'], 'status' => $s['status']], $plan['steps']),
            'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '',
            'parts' => count($plan['steps']), 'input_kind' => 'plan', 'depth' => 'normal', 'imagine' => null,
            'planner' => ['shape' => $plan['shape'], 'steps' => $plan['steps'], 'questions' => $plan['questions']]];
    }

    /** Шаги — рассказ: у большинства шагов глагол только в личной форме изъявительного (3 лицо или прошедшее). */
    private function narrativeSteps(array $steps): bool
    {
        $told = 0; $all = 0;
        foreach ($steps as $s) {
            foreach (preg_split('/[^\p{L}-]+/u', mb_strtolower((string)$s), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $w) {
                $grams = array_column(array_filter($this->word->analyze($w), fn($a) => ($a['pos'] ?? '') === 'VERB'), 'gram');
                if ($grams === []) continue;
                $all++;
                if (array_filter($grams, fn($g) => in_array($g, ['inf', 'imper_sg', 'imper_pl', '1s', '1p'], true)) === [] && array_filter($grams, fn($g) => (bool)preg_match('/^(3s|3p|past_)/', (string)$g)) !== []) $told++;
                break;
            }
        }
        return $all > 0 && $told * 2 > $all;
    }

    /** Действие графа для шага: глагол в первых словах шага → инфинитив → действие картины мира. Нет — null. */
    private function planAct(string $step): ?string
    {
        foreach (array_slice(preg_split('/[^\p{L}]+/u', mb_strtolower($step), -1, PREG_SPLIT_NO_EMPTY) ?: [], 0, 3) as $w) {
            foreach ($this->word->analyze($w) as $a) {
                if (($a['pos'] ?? '') !== 'VERB') continue;
                $acts = $this->world->actionsOfVerb((string)$a['lemma']);
                if ($acts !== []) return (string)$acts[0];
            }
        }
        return null;
    }

    /**
     * План для цели без рассказанных шагов: шаблон цели (rita_order plan.template: шаги с местами {obj}, {parts},
     * {means}, {use}) заполняется из картины мира — части вещи, средства (основные из problem.goal и вещи-изделия для
     * действия), назначение вещи. Нет шаблона, но есть средства — «приготовить средства, потом действие». → {steps, proof}
     */
    private function planFor(array $h, array $sit = []): ?array
    {
        $verb = (string)$h['verb'];
        $acts = $h['act'] !== null ? [(string)$h['act']] : $this->world->actionsOfVerb($verb);
        // «Согреться» — действие «согреть» (без «-ся»).
        if ($acts === [] && preg_match('/(ся|сь)$/u', $verb)) $acts = $this->world->actionsOfVerb(mb_substr($verb, 0, -2));
        if ($acts === []) return null;
        $act = (string)$acts[0];
        // Действие с хвостом («построить дом») — его голое действие для шаблона и средств.
        foreach ($acts as $a) if ((string)($this->world->concept($a)['tail'] ?? '') === '') { $act = (string)$a; break; }
        $obj = is_array($h['obj'] ?? null) && is_string($h['obj']['concept'] ?? null) && $this->world->concept((string)$h['obj']['concept']) !== null ? (string)$h['obj']['concept'] : null;
        $tpl = null;
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.template' AND version = 1") as $r) if ($r['key_name'] === $act) { $tpl = (string)$r['dir']; break; }
        $means = [];
        foreach ($this->mem->rows("SELECT dir FROM rita_order WHERE tbl = 'problem.goal' AND version = 1") as $r) if (str_contains((string)$r['dir'], 'goal=' . $act . ';')) {
            foreach (explode(';', (string)$r['dir']) as $x) { [$k, $v] = array_pad(explode('=', $x, 2), 2, ''); if (trim($k) === 'means') $means = array_values(array_filter(explode(',', $v), fn($c) => $this->world->concept($c) !== null)); }
            break;
        }
        $tools = array_values(array_unique(array_filter(array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'used_for' AND obj = ?", [$act]), 'subj'), fn($c) => $this->world->isa((string)$c, 'obj:artifact') && !$this->world->isa((string)$c, 'obj:place'))));
        usort($tools, fn($a, $b) => count($this->world->relations((string)$a, 'used_for')) <=> count($this->world->relations((string)$b, 'used_for')));
        // К основным средствам — только инструменты из графа (отвёртка, молоток), не машины («стиральная машина»).
        $fromData = $means !== [];
        $means = array_slice(array_values(array_unique(array_merge($means, array_filter($tools, fn($c) => $this->world->isa((string)$c, 'obj:tool'))))), 0, 3);
        $num = 'sg';
        // Число — по формам винительного: «руки» (род. ед. или вин. мн.) — здесь вин. мн.
        if (is_array($h['obj'] ?? null)) foreach ($sit['readings'] ?? [] as $rd) if (($rd['lemma'] ?? null) === $h['obj']['head'] && ($acc = array_filter((array)($rd['gram'] ?? []), fn($g) => str_starts_with((string)$g, 'acc_'))) !== []) { $num = array_filter($acc, fn($g) => !str_ends_with((string)$g, '_pl')) === [] ? 'pl' : 'sg'; break; }
        $parts = $obj !== null ? array_slice(array_values(array_unique(array_column($this->world->relations($obj, 'has_part'), 'obj'))), 0, 3) : [];
        $use = $obj !== null ? array_values(array_filter(array_column($this->world->relations($obj, 'used_for'), 'obj'), fn($a) => ($this->world->concept($a)['class'] ?? '') === 'action')) : [];
        $nm = fn(string $c, string $case = 'nom', string $num = 'sg') => $this->speak->phrase($c, $case, $num);
        $fill = [
            '{obj_acc}' => $obj !== null ? $nm($obj, 'acc', $num) : ($h['obj']['head'] ?? ''),
            '{obj}' => $obj !== null ? $nm($obj, 'nom', $num) : ($h['obj']['head'] ?? ''),
            '{means_nom}' => $means !== [] ? self::andList(array_map(fn($m) => $nm((string)$m), $means)) : '',
            // Строение вещи для плана «сделать»: материал и все части.
            '{material}' => $obj !== null && ($mat = array_values(array_unique(array_column($this->world->relations($obj, 'made_of'), 'obj')))) !== [] ? self::orList(array_map(fn($m) => $nm((string)$m, 'acc'), array_slice($mat, 0, 2))) : '',
            '{parts_all}' => $parts !== [] ? self::andList(array_map(fn($p) => $nm((string)$p, 'acc', $this->world->relations($obj, 'has_part') !== [] && (int)(array_column($this->world->relations($obj, 'has_part'), 'qty', 'obj')[$p] ?? 1) > 1 ? 'pl' : 'sg'), $parts)) : '',
            '{parts}' => $parts !== [] ? self::orList(array_map(fn($p) => $nm((string)$p), $parts)) : '',
            '{means}' => $means !== [] ? self::andList(array_map(fn($m) => $nm((string)$m, 'acc'), $means)) : '',
            '{use}' => $use !== [] ? ($this->word->inflect((string)$this->world->concept($use[0])['head'], 'inf') ?? (string)$this->world->concept($use[0])['head']) : '',
        ];
        $steps = [];
        if ($tpl !== null) {
            foreach (explode('|', $tpl) as $st) {
                // Шаг с местом, которое нечем заполнить, — пропустить; «{parts}» — хвост после двоеточия.
                $miss = false;
                foreach ($fill as $k => $v) if (str_contains($st, $k) && trim($v) === '') { $miss = true; break; }
                if ($miss) { $st = preg_replace('/[:—]\s*[^:—]*\{[a-z_]+\}.*$/u', '', $st); if (preg_match('/\{[a-z_]+\}/u', $st)) continue; }
                $steps[] = trim(strtr($st, $fill));
            }
        } elseif ($fromData) {
            $steps = ['приготовить ' . $fill['{means}'], trim($verb . ' ' . $fill['{obj_acc}'])];
        }
        $steps = array_values(array_filter($steps));
        if (count($steps) < 2) return null;
        return ['steps' => $steps, 'num' => $num, 'proof' => array_merge(["rita_order:plan.template|{$act}"], array_map(fn($m) => "rita_relation:{$m}|used_for|{$act}", $means))];
    }

    /** Действие словами: голова и зависимые с формой («надеть» + «свитер:acc_sg» → «надеть свитер»). */
    private function actPhrase(string $act): string
    {
        $c = $this->world->concept($act);
        if ($c === null) return $act;
        $tail = implode(' ', array_map(function ($t) { if (!str_contains($t, ':')) return $t; [$l, $g] = explode(':', $t, 2); return $this->word->inflect($l, $g) ?? $l; }, array_filter(explode(' ', (string)$c['tail']))));
        return trim((string)$c['head'] . ' ' . $tail);
    }

    /**
     * Учёба решения: «Если холодно, надо надеть свитер», «Когда темно, нужно включить свет» — состояние (первое
     * значимое слово условия) → действие с дополнением (solved_by), вещь — нужна (needs). → ответ «Запомнила: …» или null
     */
    private function learnSolutionTold(array $sit): ?array
    {
        $rd = $sit['readings'];
        $low = array_map(fn($r) => mb_strtolower((string)($r['word'] ?? '')), $rd);
        // «Когда темно, нужно…» — «когда» здесь союз условия, а не вопрос.
        if ($sit['qmark'] === 'yes' || ($sit['qword'] !== null && !($sit['qword'] === 'q:when' && ($low[0] ?? '') === 'когда'))) return null;
        $if = null; $modal = null;
        foreach ($low as $i => $w) { if ($if === null && in_array($w, ['если', 'когда'], true)) $if = $i; if ($if !== null && in_array($w, ['надо', 'нужно', 'следует', 'стоит', 'лучше'], true)) { $modal = $i; break; } }
        if ($if === null || $modal === null || $modal - $if < 2) return null;
        $state = null;
        for ($i = $if + 1; $i < $modal; $i++) if (in_array($rd[$i]['pos'] ?? '', ['ADV', 'ADJ', 'VERB', 'NOUN'], true) && !in_array($low[$i], ['мне', 'тебе', 'очень'], true)) { $state = (string)$rd[$i]['lemma']; if (($rd[$i]['pos'] ?? '') !== 'NOUN') break; }
        $inf = null; $infAt = null;
        for ($i = $modal + 1; $i < count($rd); $i++) if (($rd[$i]['pos'] ?? '') === 'VERB') { $inf = (string)$rd[$i]['lemma']; $infAt = $i; break; }
        if ($state === null || $inf === null) return null;
        $obj = null; $objGram = null;
        for ($i = $infAt + 1; $i < count($rd); $i++) if (($rd[$i]['pos'] ?? '') === 'NOUN') { $obj = (string)$rd[$i]['lemma']; $objGram = ((array)$rd[$i]['gram'])[0] ?? 'acc_sg'; break; }
        $src = "dialog:{$this->curSession}:solution";
        $sid = 'state:' . $state;
        if ($this->world->concept($sid) === null) $this->world->newConcept($sid, 'abstract', $state, '', null, 'given', $src);
        $aid = 'new:' . $inf . ($obj !== null ? '_' . $obj : '');
        if ($this->world->concept($aid) === null) $this->world->newConcept($aid, 'action', $inf, '', null, 'given', $src, $obj !== null ? $obj . ':' . (str_starts_with((string)$objGram, 'acc') ? $objGram : 'acc_sg') : '');
        $this->world->learn($sid, 'solved_by', $aid, 'given', $src);
        if ($obj !== null) {
            $oc = $this->world->findByName($obj, []) ?? 'new:' . $obj;
            if ($this->world->concept($oc) === null) { $this->world->newConcept($oc, 'object', $obj, '', $this->word->lemma($obj)['gender'] ?? null, 'given', $src); $this->word->learnSense($obj, $oc, 'object', 'given', $src); }
            $this->world->learn($sid, 'needs', $oc, 'given', $src);
        }
        $this->trace->step('mind', 'mind.solution.learn@1', "{$sid} solved_by {$aid}");
        $cond = trim(implode(' ', array_slice(array_map(fn($r) => mb_strtolower((string)$r['word']), $rd), $if, $modal - $if)), ' ,');
        return ['text' => ['Запомнила: ' . $cond . ', ' . $low[$modal] . ' ' . $this->actPhrase($aid) . '.'], 'proof' => ["rita_relation:{$sid}|solved_by|{$aid}"], 'problem' => null];
    }

    /**
     * Процесс от действия: «что будет, если нагреть лёд?» — семейство действия (rita_order process.family: глаголы,
     * подлежащие-причины вроде солнца и зимы, ключ объяснения «нагрев»); события вещи (или её рода), у которых есть
     * причина этого семейства, и следующее звено цепочки; объяснение — из причин понятия (rita_cause).
     */
    private function processAsk(array $sit): ?array
    {
        // «Что будет, если…?» и короткое «А если охладить воду?».
        $lowW = array_map(fn($r) => mb_strtolower((string)($r['word'] ?? '')), $sit['readings']);
        if (!in_array('если', $lowW, true) || !($sit['qword'] === 'q:what' || ($sit['qword'] === null && $sit['qmark'] === 'yes' && in_array($lowW[0] ?? '', ['а', 'если'], true)))) return null;
        $inf = null;
        foreach ($sit['verbs'] as $v) if (in_array('inf', (array)$v['grams'], true)) { $inf = (string)$v['lemma']; break; }
        // «Если я надену свитер» — глагол условия в личной форме: первый после «если», не «быть».
        if ($inf === null) foreach ($sit['verbs'] as $v) if (!in_array($v['lemma'], ['быть', 'случиться', 'произойти'], true)) { $inf = (string)$v['lemma']; break; }
        if ($inf === null) return null;
        $fam = null; $famSubj = []; $famVerbs = []; $subjVerbs = []; $note = '';
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'process.family' AND version = 1 ORDER BY n") as $r) {
            $parts = [];
            foreach (explode(';', (string)$r['dir']) as $kv) { [$k, $v] = array_pad(explode('=', $kv, 2), 2, ''); $parts[trim($k)] = array_values(array_filter(array_map('trim', explode(',', $v)))); }
            if (in_array($inf, $parts['verbs'] ?? [], true)) { $fam = (string)$r['key_name']; $famVerbs = $parts['verbs']; $famSubj = $parts['subj'] ?? []; $subjVerbs = $parts['subjverbs'] ?? []; $note = $parts['note'][0] ?? ''; break; }
        }
        if ($fam === null) return $this->actionConsequence($sit, $inf);
        $obj = null;
        foreach ($sit['nps'] as $n) if ($n['prep'] === null && $n['kind'] === 'word' && in_array('acc', (array)$n['cases'], true) && is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null) { $obj = (string)$n['concept']; break; }
        if ($obj === null) return null;
        // Сама вещь и её ближайший род: дальние роды («деталь» → металл) дают чужое («столешница ржавеет»).
        $subjs = array_merge([$obj], array_column($this->world->relations($obj, 'is_a'), 'obj'));
        // Род — только узкий (до сорока видов): у «детали» (сто сорок видов) события о металлических деталях.
        $subjs = array_values(array_unique(array_filter($subjs, fn($c) => $c === $obj || (int)$this->mem->value("SELECT COUNT(*) FROM rita_relation WHERE rel = 'is_a' AND obj = ?", [$c]) <= 40)));
        $in = implode(',', array_fill(0, count($subjs), '?'));
        // Причина семейства: глагол семейства или подлежащее-причина (с глаголом контакта, если он задан: «вода
        // попадает», а не «вода испаряется»).
        $isFam = function (array $c) use ($famVerbs, $famSubj, $subjVerbs): bool {
            foreach (explode('/', (string)$c['verb']) as $v) if (in_array($v, $famVerbs, true)) return true;
            if (!in_array((string)$c['subj'], $famSubj, true)) return false;
            return $subjVerbs === [] || array_intersect(explode('/', (string)$c['verb']), $subjVerbs) !== [];
        };
        $items = []; $proof = [];
        foreach ($this->mem->rows("SELECT * FROM rita_event WHERE subj IN ({$in})", $subjs) as $e) {
            if (array_intersect(explode('/', (string)$e['verb']), $famVerbs) !== []) continue;   // «лёд нагревается» — само действие
            // «Вода появляется при горении» — это вещь возникает, а не меняется от действия над ней.
            if (array_intersect(explode('/', (string)$e['verb']), ['появляться', 'появиться', 'образовываться', 'образоваться', 'возникать', 'возникнуть']) !== []) continue;
            foreach ($this->mem->rows('SELECT e.* FROM rita_causal c JOIN rita_event e ON e.id = c.cause WHERE c.effect = ?', [(string)$e['id']]) as $c) if ($isFam($c)) {
                $items[(string)$e['id']] = $e; $proof[] = "rita_causal:{$c['id']}|{$e['id']}"; break;
            }
        }
        $whoOf = function (array $e) use ($obj): string {
            $subj = (string)$e['subj'];
            return $subj === $obj || $this->world->isa($obj, $subj) ? $this->speak->phrase($obj, 'nom') : (str_starts_with($subj, 'word:') ? substr($subj, 5) : $this->speak->phrase($subj, 'nom', (string)$e['num']));
        };
        $pred = function (array $e): string {
            $tail = implode(' ', array_map(function ($t) { if (!str_contains($t, ':')) return $t; [$l, $g] = explode(':', $t, 2); return $this->word->inflect($l, $g) ?? $l; }, array_filter(explode(' ', (string)$e['tail']))));
            return trim(explode('/', (string)$e['verb'])[0] . ' ' . $tail);
        };
        // Одно подлежащее — одно предложение: «лёд начнёт таять и становиться тонким».
        $say = function (array $evs) use ($whoOf, $pred): array {
            $by = [];
            foreach ($evs as $e) { $w = $whoOf($e); $v0 = explode('/', (string)$e['verb'])[0]; if (isset($by[$w]['v'][$v0])) continue; $by[$w]['v'][$v0] = true; $by[$w]['num'] = $e['num']; $by[$w]['p'][] = $pred($e); }
            $out = [];
            foreach ($by as $w => $g) $out[] = $w . ' ' . ($this->word->inflect('начать', $g['num'] === 'pl' ? '3p' : '3s') ?? 'начнёт') . ' ' . self::andList(array_values(array_unique($g['p'])));
            return $out;
        };
        $text = [];
        $first = array_slice(array_values($items), 0, 3);
        if ($first !== []) {
            $t = implode(', а ', $say($first));
            $text[] = mb_strtoupper(mb_substr($t, 0, 1)) . mb_substr($t, 1) . '.';
            // Дальше — сначала то, что происходит с самой вещью и тем, что из неё вышло («лёд появляется»), потом прочее.
            $next = [];
            foreach ($first as $e) foreach ($this->mem->rows('SELECT e.* FROM rita_causal c JOIN rita_event e ON e.id = c.effect WHERE c.cause = ? ORDER BY c.n', [(string)$e['id']]) as $x) { $next[(string)$x['id']] = $x; $proof[] = "rita_causal:{$e['id']}|{$x['id']}"; }
            $near = fn(array $x) => in_array((string)$x['subj'], $subjs, true) || str_contains((string)$x['tail'], (string)($this->world->concept($obj)['head'] ?? '#')) ? 0 : (str_contains((string)$x['id'], '_') && preg_match('/^ev:[a-z]+\d/', (string)$x['id']) ? 2 : 1);
            $seenV = array_map(fn($e) => explode('/', (string)$e['verb'])[0], $first);
            $next = array_values(array_filter($next, fn($x) => !(in_array((string)$x['subj'], $subjs, true) && in_array(explode('/', (string)$x['verb'])[0], $seenV, true))));
            usort($next, fn($a, $b) => $near($a) <=> $near($b));
            if ($next !== []) $text[] = 'Дальше: ' . implode('; ', array_slice($say(array_slice($next, 0, 2)), 0, 2)) . '.';
        }
        // Объяснение — причина понятия, где сказано о нагреве или охлаждении.
        if ($note !== '') foreach ($this->mem->rows('SELECT * FROM rita_cause WHERE concept IN (' . $in . ') ORDER BY n', $subjs) as $c) if (str_contains(mb_strtolower((string)$c['note_ru']), $note)) {
            if ($first === []) { $k = explode(' ', trim((string)$c['keys']))[0]; $text[] = mb_strtoupper(mb_substr($this->speak->phrase($obj, 'nom'), 0, 1)) . mb_substr($this->speak->phrase($obj, 'nom'), 1) . ' ' . ($this->word->inflect('начать', '3s') ?? 'начнёт') . ' ' . $k . '.'; $items[] = $c; }
            $text[] = 'Почему: ' . (string)$c['note_ru'] . '.';
            $proof[] = "rita_cause:{$c['concept']}#{$c['n']}";
            break;
        }
        if ($text === []) $text[] = 'Пока не знаю, что будет, если ' . $inf . ' ' . $this->speak->phrase($obj, 'acc') . '.';
        return ['items' => array_values($items), 'text' => $text, 'proof' => $proof];
    }

    /**
     * Последствие своего действия: «что будет, если я надену свитер?» — выученное решение (state solved_by действие:
     * «так ты советовал, когда холодно») и назначение вещи с результатом действия (rita_order act.result: греть —
     * «станет теплее»). → {items, text, proof} или null
     */
    private function actionConsequence(array $sit, string $inf): ?array
    {
        $obj = null; $objHead = null;
        foreach ($sit['nps'] as $n) if ($n['prep'] === null && in_array($n['kind'], ['word', 'unknown'], true) && in_array('acc', (array)$n['cases'], true) && is_string($n['head'] ?? null)) { $objHead = (string)$n['head']; $obj = is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null ? (string)$n['concept'] : $this->world->findByName($objHead, []); break; }
        $text = []; $proof = [];
        // Выученное решение: действие «надеть свитер» решает состояние «холодно».
        foreach ($this->mem->rows("SELECT r.subj, c.head, c.tail FROM rita_relation r JOIN rita_concept c ON c.id = r.obj WHERE r.rel = 'solved_by'") as $r) {
            if ((string)$r['head'] !== $inf || ($objHead !== null && !str_starts_with((string)$r['tail'], $objHead . ':'))) continue;
            $text[] = 'Это поможет, когда ' . substr((string)$r['subj'], 6) . ': так ты советовал.';
            $proof[] = "rita_relation:{$r['subj']}|solved_by";
        }
        // Назначение вещи и результат: свитер (одежда) — греть — станет теплее.
        if ($obj !== null) {
            $res = array_column($this->mem->rows("SELECT key_name, note_ru FROM rita_order WHERE tbl = 'act.result' AND version = 1"), 'note_ru', 'key_name');
            foreach ($this->world->relations($obj, 'used_for') as $r) if (isset($res[$r['obj']])) {
                $text[] = mb_strtoupper(mb_substr($this->speak->phrase($obj, 'nom'), 0, 1)) . mb_substr($this->speak->phrase($obj, 'nom'), 1) . ' ' . ($this->word->inflect('служить', '3s') ?? 'служит') . ', чтобы ' . ($this->word->inflect((string)$this->world->concept($r['obj'])['head'], 'inf') ?? '') . ': ' . $res[$r['obj']] . '.';
                $proof = array_merge($proof, $r['proof']);
                break;
            }
        }
        if ($text === []) return null;
        return ['items' => [1], 'text' => $text, 'proof' => $proof];
    }

    /**
     * Выбор из вариантов по цели: «что лучше для резки хлеба: нож или пила?», «чем лучше забивать гвозди: молотком или
     * камнем?». Цель — действие: отглагольное существительное после «для» (по строению: «резка» — резать) или
     * инфинитив; варианты — слова по обе стороны «или». Балл: служит самому действию (3) или его роду (2), умеет его (1),
     * служит ещё и тому, что делают с предметом действия (1: нож — и для еды, а хлеб — еда).
     */
    private function optionsAsk(array $sit): ?array
    {
        if ($sit['qword'] === null && $sit['qmark'] !== 'yes') return null;
        $rd = $sit['readings'];
        $at = null;
        foreach ($rd as $i => $r) if (mb_strtolower((string)($r['word'] ?? '')) === 'или') { $at = $i; break; }
        if ($at === null) return null;
        $nounAt = function (int $from, int $step) use ($rd): ?string { for ($i = $from; $i >= 0 && $i < count($rd); $i += $step) { if (($rd[$i]['pos'] ?? '') === 'NOUN') return (string)$rd[$i]['lemma']; if (in_array($rd[$i]['pos'] ?? '', ['VERB', 'PREP'], true)) return null; } return null; };
        $a = $nounAt($at - 1, -1); $b = $nounAt($at + 1, 1);
        if ($a === null || $b === null || $a === $b) return null;
        $conc = function (string $lemma) use ($sit): ?string {
            foreach ($sit['nps'] as $n) if (($n['head'] ?? null) === $lemma && is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null) return (string)$n['concept'];
            return $this->world->findByName($lemma, []) ?? $this->world->anyByHead($lemma) ?? ($this->word->analyze($lemma) !== [] ? 'lex:' . $lemma : null);
        };
        $ca = $conc($a); $cb = $conc($b);
        if ($ca === null || $cb === null || (str_starts_with($ca, 'lex:') && str_starts_with($cb, 'lex:'))) return null;
        // Цель: «для резки хлеба» — существительное-действие по строению; иначе инфинитив («чем лучше забивать»).
        $goalVerb = null; $patient = null;
        foreach ($sit['nps'] as $k => $n) if ($n['prep'] === 'для' && is_string($n['head'] ?? null)) {
            $d = (new RitaDerive($this->mem, $this->word))->explain((string)$n['head']);
            if ($d !== null && $d['kind'] === 'process') $goalVerb = (string)$d['base'];
            // «Для резки» — действие и на «-ка» (только здесь, после «для»: в общем разборе «полка» стала бы «полить»).
            if ($goalVerb === null && str_ends_with((string)$n['head'], 'ка')) foreach (['ать', 'ить'] as $e) {
                $v = mb_substr((string)$n['head'], 0, -2) . $e;
                if (array_filter($this->word->analyze($v), fn($x) => $x['pos'] === 'VERB' && $x['lemma'] === $v) !== [] && $this->world->actionsOfVerb($v) !== []) { $goalVerb = $v; break; }
            }
            $next = $sit['nps'][$k + 1] ?? null;
            if ($next !== null && $next['prep'] === null && in_array('gen', (array)$next['cases'], true) && is_string($next['concept'] ?? null)) $patient = (string)$next['concept'];
            break;
        }
        if ($goalVerb === null) foreach ($sit['verbs'] as $v) if (in_array('inf', (array)$v['grams'], true) && !in_array($v['lemma'], ['выбрать', 'взять'], true)) { $goalVerb = (string)$v['lemma']; break; }
        if ($goalVerb === null) return null;
        if ($patient === null) foreach ($sit['nps'] as $n) if ($n['prep'] === null && in_array('acc', (array)$n['cases'], true) && is_string($n['concept'] ?? null) && !in_array($n['head'], [$a, $b], true) && $this->world->concept((string)$n['concept']) !== null) { $patient = (string)$n['concept']; break; }
        $acts = $this->world->actionsOfVerb($goalVerb);
        if ($acts === []) return null;
        $up = [];
        foreach ($acts as $x) foreach ($this->world->relations($x, 'is_a') as $r) if ($r['obj'] !== 'act:action') $up[] = (string)$r['obj'];
        $pUnd = $patient !== null ? array_column($this->world->relations($patient, 'undergoes'), 'obj') : [];
        $scores = []; $why = []; $phit = []; $proof = [];
        foreach ([$ca, $cb] as $c) {
            $uses = str_starts_with($c, 'lex:') ? [] : array_column($this->world->relations($c, 'used_for'), 'obj');
            $sc = 0; $why[$c] = [];
            if (($hit = array_values(array_intersect($uses, $acts))) !== []) { $sc += 3; $why[$c] = $hit; }
            elseif (($hit = array_values(array_intersect($uses, $up))) !== []) { $sc += 2; $why[$c] = $hit; }
            if (!str_starts_with($c, 'lex:') && array_intersect(array_column($this->world->relations($c, 'can'), 'obj'), $acts) !== []) $sc += 1;
            $extra = array_values(array_diff(array_intersect($uses, $pUnd), $acts));
            if ($sc > 0 && $extra !== []) { $sc += 1; $phit[$c] = true; $why[$c] = array_merge($why[$c], $extra); }
            $scores[$c] = $sc;
            $proof = array_merge($proof, array_map(fn($x) => "rita_relation:{$c}|used_for|{$x}", $why[$c]));
        }
        preg_match('/(для\s[^:,?]+)/u', mb_strtolower($this->rawText), $gm);
        // Цель инфинитивом — «чтобы забивать гвозди».
        $gt = trim($gm[1] ?? '');
        // Цель как сказана: от инфинитива до двоеточия («забивать гвозди»).
        if ($gt === '' && preg_match('/(?:^|\s)(' . preg_quote(mb_strtolower((string)(array_values(array_filter($sit['readings'], fn($r) => ($r['lemma'] ?? null) === $goalVerb))[0]['word'] ?? $goalVerb)), '/') . '[^:,?]*)/u', mb_strtolower($this->rawText), $vm)) $gt = 'чтобы ' . trim($vm[1]) . ',';
        if ($gt === '') $gt = 'чтобы ' . $goalVerb . ',';
        return ['scores' => $scores, 'why' => $why, 'goal' => $acts, 'goal_text' => $gt, 'patient' => $patient, 'patient_hit' => $phit, 'proof' => $proof];
    }
}
