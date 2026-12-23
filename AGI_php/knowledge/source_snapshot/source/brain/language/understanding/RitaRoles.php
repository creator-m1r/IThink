<?php
declare(strict_types=1);

/**
 * Роли вопроса (Rita/docs/28-THINKING-ROLES.md, раздел 2): вопрос — это действие, у которого один участник спрошен.
 *
 *   «Чем режут хлеб?»          действие резать, предмет — хлеб, спрошено орудие   → то, что служит резать: нож
 *   «Кто лечит людей?»         действие лечить людей, спрошен деятель             → тот, кто умеет: врач
 *   «Что делают из дерева?»    материал — дерево, спрошено изделие                → то, что сделано из дерева
 *
 * Какое слово вопроса спрашивает какую роль и в какой связи картины мира её искать — данные rita_role_ask. Действие —
 * понятие с главным словом глагола; у многозначного («лечить людей» и «лечить животных») — то, чьё зависимое совпадает
 * с предметом вопроса. Кандидаты ранжируются: роды из prefer («орудие — инструмент или прибор») и общая область с
 * предметом вопроса («хлеб» — кухня: нож, а не ленточная пила).
 */
final class RitaRoles
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaTrace $trace) {}

    /** → {role, verb, act, patient: ?понятие, material: ?понятие, items: list<понятие>, rel} или null */
    public function ask(array $sit): ?array
    {
        if ($sit['qmark'] !== 'yes' && $sit['qword'] === null) return null;
        $words = array_map(fn($r) => mb_strtolower((string)$r['word']), $sit['readings']);
        $modal = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'roles.modal' AND version = 1"), 'key_name');
        // Главный глагол: не модальный («что можно сделать» — сделать).
        $verb = null;
        foreach ($sit['verbs'] as $v) if (!in_array($v['lemma'], $modal, true)) { $verb = (string)$v['lemma']; break; }
        if ($verb === null) return null;
        $patient = null; $material = null; $plural = false; $patientWord = null;
        foreach ($sit['nps'] as $n) {
            $c = is_string($n['concept'] ?? null) ? (string)$n['concept'] : null;
            // Предмет без понятия в картине мира («доски») всё равно называется в ответе — словом.
            if (($c === null || $this->world->concept($c) === null) && $n['prep'] === null && $n['kind'] === 'word' && in_array('acc', (array)$n['cases'], true) && $patientWord === null) {
                $patientWord = (string)$n['head'];
                foreach ($sit['readings'] as $rd) if (($rd['lemma'] ?? null) === $n['head'] && $rd['gram'] !== []) { $plural = array_filter($rd['gram'], fn($g) => !str_ends_with((string)$g, '_pl')) === []; break; }
            }
            if ($c === null || $this->world->concept($c) === null) continue;
            // «Из дерева» — материал (древесина), а не растение: значение по связи (RitaExtract::senseFor).
            if ($n['prep'] === 'из') $material ??= RitaExtract::senseFor($this->mem, $this->world, 'made_of', (string)$n['head']) ?? $c;
            elseif ($n['prep'] === null && in_array('acc', (array)$n['cases'], true) && $patient === null) {
                $patient = $c;
                // Число — как спросили: «кто лечит людей» — «людей лечит врач».
                foreach ($sit['readings'] as $rd) if (($rd['lemma'] ?? null) === $n['head'] && $rd['gram'] !== []) { $plural = array_filter($rd['gram'], fn($g) => !str_ends_with((string)$g, '_pl')) === []; break; }
            }
        }
        foreach ($this->mem->rows('SELECT * FROM rita_role_ask ORDER BY ord') as $r) {
            if (!in_array($r['word'], $words, true)) continue;
            if ($r['prep'] === 'из' && $material === null) continue;
            if ($r['role'] === 'product') {
                $items = $this->subjectsOf(explode('|', (string)$r['rel']), $material, '', null);
                if ($items === []) continue;
                $this->trace->step('mind', 'mind.roles@1', "изделие из {$material}: " . implode(', ', $items));
                return ['role' => 'product', 'verb' => $verb, 'act' => null, 'patient' => null, 'plural' => false, 'material' => $material, 'items' => $items, 'rel' => (string)$r['rel']];
            }
            $act = $this->action($verb, $patient);
            $items = $act !== null ? $this->subjectsOf([(string)$r['rel']], $act, (string)$r['prefer'], $patient) : [];
            // Кто делает это именно с этим предметом: «кто ест зайцев?» — у кого в картине мира «питается зайцами»
            // (связь с предметом или его родом), а не всякий, кто умеет есть.
            if ($r['role'] === 'agent' && $patient !== null) {
                $direct = ['есть' => 'eats', 'съесть' => 'eats', 'питаться' => 'eats', 'охотиться' => 'eats'][$verb] ?? null;
                if ($direct !== null) {
                    // Все значения слова: «рыбу» — и рыба-еда, и рыба-животное, которой питается медведь.
                    $same = $this->world->allByHead((string)($this->world->concept($patient)['head'] ?? ''));
                    $targets = array_values(array_unique(array_merge([$patient], $same, array_keys($this->world->ancestors($patient)))));
                    $inT = implode(',', array_fill(0, count($targets), '?'));
                    $linked = array_values(array_unique(array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = ? AND obj IN ({$inT}) ORDER BY n, subj", array_merge([$direct], $targets)), 'subj')));
                    if ($linked !== []) $items = array_slice($linked, 0, 5);
                    // Животное, которым в картине мира никто не питается, — не «всякий, кто ест» («корова ест волков»).
                    elseif ($this->world->isa($patient, 'obj:animal')) {
                        $this->trace->step('mind', 'mind.roles@1', "никто не ест {$patient}");
                        return ['role' => 'agent_none', 'verb' => $verb, 'act' => $act, 'patient' => $patient, 'patient_word' => null, 'plural' => $plural, 'material' => null, 'items' => [], 'rel' => 'eats'];
                    }
                }
            }
            // Орудие, которого картина мира для действия не знает, — по родству слов: «чем пилят?» — пилой.
            if ($r['role'] === 'instrument') { $kin = $this->toolsByKin($verb); if ($kin !== []) $items = array_values(array_unique(array_merge($kin, $act === null ? [] : array_slice($items, 0, 1)))); }
            if ($items === []) continue;
            $this->trace->step('mind', 'mind.roles@1', "{$r['role']} действия " . ($act ?? $verb) . ($patient ? " над {$patient}" : '') . ': ' . implode(', ', $items));
            return ['role' => (string)$r['role'], 'verb' => $verb, 'act' => $act, 'patient' => $patient, 'patient_word' => $patient === null ? $patientWord : null, 'plural' => $plural, 'material' => null, 'items' => $items, 'rel' => (string)$r['rel']];
        }
        return null;
    }

    /**
     * Нужное (раздел 2.2 документа 28): цель с действием, «кому нужен», «что нужно такому-то». Двухшаговые цепочки:
     *   «Кому нужен молоток?»               молоток служит (used_for) действию → кто умеет (can) это действие;
     *   «Какие инструменты нужны строителю?» строитель умеет действия → что им служит, род — инструмент;
     *   «Что нужно, чтобы повесить полку?»  действие «повесить полку» → что ему служит.
     * → {kind: goal|for_whom|by_agent, …} или null
     */
    public function need(array $sit): ?array
    {
        if ($sit['qmark'] !== 'yes' && $sit['qword'] === null) return null;
        $lem = array_values(array_filter(array_map(fn($r) => $r['lemma'] ?? null, $sit['readings'])));
        $words = array_map(fn($r) => mb_strtolower((string)$r['word']), $sit['readings']);
        $needW = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'need.words' AND version = 1"), 'key_name');
        if (array_intersect($needW, array_merge($lem, $words)) === []) return null;
        $known = fn(array $n) => is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null ? (string)$n['concept'] : null;
        // Цель: «чтобы повесить полку» — инфинитив после «чтобы» и его дополнение.
        if (in_array('чтобы', $words, true)) {
            $verb = null;
            foreach ($sit['verbs'] as $v) if (in_array('inf', (array)$v['grams'], true)) { $verb = (string)$v['lemma']; break; }
            if ($verb === null) return null;
            $obj = null;
            foreach ($sit['nps'] as $n) if ($n['prep'] === null && in_array('acc', (array)$n['cases'], true)) { $obj = $n; break; }
            $act = self::goalAction($this->world, $verb, $obj);
            $items = $act !== null ? $this->subjectsOf(['used_for'], $act, '', null, 6) : [];
            $this->trace->step('mind', 'mind.need@1', "цель {$verb}" . ($obj ? " {$obj['head']}" : '') . ': ' . ($items ? implode(', ', $items) : 'не знаю'));
            return ['kind' => 'goal', 'verb' => $verb, 'obj' => $obj, 'act' => $act, 'items' => $items];
        }
        // «Кому нужен молоток?» — через действия, которым предмет служит, к тем, кто их умеет.
        if (in_array('кому', $words, true)) {
            foreach ($sit['nps'] as $n) {
                if (($x = $known($n)) === null || $n['prep'] !== null) continue;
                $acts = array_column($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'used_for'", [$x]), 'obj');
                $who = [];
                foreach ($acts as $a) foreach ($this->subjectsOf(['can'], (string)$a, 'obj:specialist|obj:human', null, 3) as $w) $who[$w] = ($who[$w] ?? 0) + 1;
                if ($who === []) return null;
                arsort($who);
                $items = array_slice(array_keys($who), 0, 3);
                $this->trace->step('mind', 'mind.need@1', "кому нужен {$x}: через " . implode(', ', $acts) . ' → ' . implode(', ', $items));
                return ['kind' => 'for_whom', 'theme' => $x, 'items' => $items, 'via' => $acts];
            }
            return null;
        }
        // «Какие инструменты нужны строителю?» — действия деятеля → что им служит (с родом из вопроса).
        $agent = null; $genus = null;
        foreach ($sit['nps'] as $n) {
            if (($x = $known($n)) === null || $n['prep'] !== null) continue;
            if ($agent === null && in_array('dat', (array)$n['cases'], true) && !in_array('nom', (array)$n['cases'], true)) $agent = $x;
            elseif ($genus === null && in_array('nom', (array)$n['cases'], true)) $genus = $x;
        }
        // Без названного рода («какие инструменты…») вывод через умения деятеля собирает всё, что им служит: «человеку
        // нужны статистика, данные, оценка», «собаке — секция забора» — отвечает прямая связь «нужно» (П-157, E-82).
        if ($agent === null || $genus === null) return null;
        $acts = array_column($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'can'", [$agent]), 'obj');
        $tools = [];
        foreach ($acts as $a) foreach ($this->subjectsOf(['used_for'], (string)$a, $genus ?? 'obj:tool|obj:device', null, 3) as $t) {
            if ($genus !== null && !$this->world->isa($t, $genus)) continue;
            $tools[$t] = ($tools[$t] ?? 0) + 1;
        }
        if ($tools === []) return null;
        arsort($tools);
        $items = array_slice(array_keys($tools), 0, 4);
        $this->trace->step('mind', 'mind.need@1', "что нужно {$agent}: действия " . implode(', ', $acts) . ' → ' . implode(', ', $items));
        return ['kind' => 'by_agent', 'agent' => $agent, 'items' => $items];
    }

    /**
     * «Как повесить полку?» — вопрос «как» с инфинитивом: порядок действий цели (шаги rita_essence вида step) и то, что
     * для неё нужно. → {verb, obj, act: ?id, steps: list<string>, items: list<id>} или null — это не вопрос о порядке
     */
    public function how(array $sit): ?array
    {
        if (($sit['qword'] ?? null) !== 'q:how') return null;
        $verb = null;
        foreach ($sit['verbs'] as $v) if (in_array('inf', (array)$v['grams'], true)) { $verb = (string)$v['lemma']; break; }
        if ($verb === null) return null;
        $obj = null;
        foreach ($sit['nps'] as $n) if ($n['prep'] === null && in_array('acc', (array)$n['cases'], true)) { $obj = $n; break; }
        // Сначала — выученное действие именно с этим дополнением («сварить кашу» — new:сварить_каша), а не общее «варить».
        $act = null;
        if ($obj !== null) {
            $oh = (string)(is_string($obj['concept'] ?? null) && ($c = $this->world->concept((string)$obj['concept'])) !== null ? $c['head'] : $obj['head']);
            foreach (['new:' . $verb . '_' . $oh, 'new:' . $verb . '_' . $obj['head']] as $id) if ($this->world->concept($id) !== null) { $act = $id; break; }
        }
        // Образ действия из вопроса — своё действие: «как думать молча?» — act:think_silently (mods — наречие, П-165).
        $manner = null;
        foreach ((array)($sit['manner'] ?? []) as $m) foreach (array_column($this->mem->rows('SELECT lemma FROM rita_sense WHERE concept = ?', [(string)$m]), 'lemma') as $l)
            foreach ($this->world->actionsByHead($verb) as $a) if (in_array((string)$l, preg_split('/\s+/u', (string)($this->world->concept($a)['mods'] ?? '')), true)) { $act ??= $a; $manner ??= (string)$l; }
        $act ??= self::goalAction($this->world, $verb, $obj);
        $steps = $act !== null ? array_column($this->mem->rows("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'step' ORDER BY n", [$act]), 'note_ru') : [];
        $items = $act !== null ? $this->subjectsOf(['used_for'], $act, '', null, 6) : [];
        $this->trace->step('mind', 'mind.how@1', "как {$verb}: " . ($steps === [] ? 'шагов не знаю' : count($steps) . ' шагов'));
        return ['verb' => $verb, 'obj' => $obj, 'act' => $act, 'steps' => $steps, 'items' => $items, 'manner' => $manner];
    }

    /** Действие цели: глагол с зависимым «полку» — понятие с таким хвостом, иначе голое действие глагола. */
    public static function goalAction(RitaWorld $world, string $verb, ?array $obj): ?string
    {
        // Свои действия глагола и действия глагола без приставки: «сварить суп» — и выученное «сварить кашу», и «варить».
        $acts = array_values(array_unique(array_merge($world->actionsByHead($verb), $world->actionsOfBase($verb))));
        $oh = $obj !== null ? (string)(is_string($obj['concept'] ?? null) && ($c = $world->concept((string)$obj['concept'])) !== null ? $c['head'] : $obj['head']) : '';
        foreach ($acts as $a) if ($oh !== '' && str_starts_with((string)($world->concept($a)['tail'] ?? ''), $oh . ':')) return $a;
        // Голое действие — без образа действия («думать», а не «думать молча»).
        foreach ($acts as $a) if ((string)($world->concept($a)['tail'] ?? '') === '' && (string)($world->concept($a)['mods'] ?? '') === '') return $a;
        foreach ($acts as $a) if ((string)($world->concept($a)['tail'] ?? '') === '') return $a;
        return $oh === '' ? ($acts[0] ?? null) : null;
    }

    /** Орудие по родству слов: «пилить» — пила, «сверлить» — сверло (основа глагола + окончание из rita_order). */
    private function toolsByKin(string $verb): array
    {
        $stem = preg_replace('/(ить|ать|ять|еть|уть|ыть|ти|ть)(ся)?$/u', '', $verb);
        if (mb_strlen((string)$stem) < 2) return [];
        $out = [];
        foreach ($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'roles.tool_endings' AND version = 1 ORDER BY n") as $r) {
            foreach ($this->world->byHead($stem . $r['key_name']) as $c) if ($this->world->isa($c, 'obj:tool') || $this->world->isa($c, 'obj:device')) $out[] = $c;
        }
        return array_values(array_unique($out));
    }

    /** Действие по глаголу: у нескольких — то, чьё зависимое (tail) совпадает с главным словом предмета. */
    private function action(string $verb, ?string $patient): ?string
    {
        $acts = $this->world->actionsOfVerb($verb);
        if ($acts === []) return null;
        $ph = $patient !== null ? (string)($this->world->concept($patient)['head'] ?? '') : '';
        if ($ph !== '') foreach ($acts as $a) if (str_starts_with((string)($this->world->concept($a)['tail'] ?? ''), $ph . ':')) return $a;
        return $acts[0];
    }

    /**
     * Понятия, у которых есть связь rel с $obj (для изделия — сделано из материала). Ранг: роды prefer (+2), общая
     * область с предметом (+1 за каждую), иначе порядок памяти. Не больше трёх (изделий — пяти).
     * @return list<string>
     */
    private function subjectsOf(array $rels, string $obj, string $prefer, ?string $patient, ?int $limit = null): array
    {
        $in = implode(',', array_fill(0, count($rels), '?'));
        $rows = $this->mem->rows("SELECT subj, n FROM rita_relation WHERE rel IN ({$in}) AND obj = ? ORDER BY n, subj", array_merge($rels, [$obj]));
        $pref = array_filter(explode('|', $prefer));
        $domOf = fn(string $c) => array_column($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ?', [$c]), 'domain');
        $pd = $patient !== null ? $domOf($patient) : [];
        $scored = [];
        foreach ($rows as $k => $r) {
            $s = (string)$r['subj'];
            $c = $this->world->concept($s);
            if ($c === null || $c['class'] !== 'object' || str_starts_with($s, 'self:')) continue;
            $score = 0;
            // Роды prefer — по старшинству: первый важнее («кто варит суп» — повар-специалист, а не ребёнок).
            $rank = 0;
            foreach ($pref as $i => $p) if ($this->world->isa($s, $p)) { $rank = count($pref) - $i; break; }
            $dom = $pd !== [] ? count(array_intersect($pd, $domOf($s))) : 0;
            // Дальше — известность: о чём в картине мира больше связей, то и привычнее (дверь раньше абака).
            $known = (int)$this->mem->value('SELECT COUNT(*) FROM rita_relation WHERE subj = ?', [$s]);
            $scored[$s] = [$rank, $dom, $known, -$k];
            $this->trace->read("rita_relation:{$s}|" . $rels[0] . "|{$obj}");
        }
        // Называются лучшие: самого старшего найденного рода и, если есть общая область с предметом, только из неё
        // («хлеб» — кухня: нож, а не пила и клин).
        if ($scored !== []) {
            $top = max(array_column($scored, 0));
            $scored = array_filter($scored, fn($v) => $v[0] === $top);
            $topDom = max(array_column($scored, 1));
            if ($topDom > 0) $scored = array_filter($scored, fn($v) => $v[1] === $topDom);
        }
        uasort($scored, fn($a, $b) => $b <=> $a);
        return array_slice(array_keys($scored), 0, $limit ?? ($rels[0] === 'made_of' || $rels[0] === 'made_from' ? 5 : 3));
    }
}
