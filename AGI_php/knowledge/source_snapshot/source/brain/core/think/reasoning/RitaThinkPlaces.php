<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../knowledge/world/RitaLearned.php';

/**
 * Часть цикла мышления RitaThink: Места и цели: кто где бывает, зачем ходят, роли учреждения.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkPlaces
{
    /**
     * Обратный вопрос о месте: «кто живёт в лесу?», «что растёт в лесу?», «кто работает в больнице?» — по глаголу
     * (rita_order place.who_verbs: жить → lives, расти → grows, работать → works) подлежащие связи lives_in / works_in
     * к месту и его видам, и живые части места (у леса — деревья). «Кто» — без растений, «что растёт» — только растения.
     */
    private function placeWho(array $sit): ?array
    {
        if (!in_array($sit['qword'] ?? null, ['q:who', 'q:what', 'q:what_for', 'q:where_to'], true) || !is_string($sit['verb'] ?? null)) return null;
        $kind = null;
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'place.who_verbs' AND version = 1") as $r) if ($r['key_name'] === $sit['verb']) $kind = (string)$r['dir'];
        if ($kind === null || ($sit['qword'] === 'q:what_for') !== ($kind === 'visits' && $sit['qword'] === 'q:what_for')) return null;
        if ($sit['qword'] === 'q:where_to' && $kind !== 'visits') return null;
        if ($sit['qword'] === 'q:what_for') return $this->visitGoal($sit);
        if ($sit['qword'] === 'q:where_to') return $kind === 'visits' ? $this->placeByGoal($sit) : null;
        $words = array_values(array_filter($sit['nps'], fn($n) => in_array($n['kind'], ['word', 'name', 'unknown'], true) && is_string($n['head'] ?? null) && !in_array($n['head'], ['кто', 'что'], true)));
        if (count($words) !== 1 || !in_array($words[0]['prep'], ['в', 'на'], true)) return null;
        $place = is_string($words[0]['concept'] ?? null) && $this->world->concept((string)$words[0]['concept']) !== null ? (string)$words[0]['concept'] : null;
        $named = null;
        // Места нет в картине мира — работники из организационной модели («в пекарне», «в Макдональдсе»).
        if ($place === null) {
            $text = implode(' ', array_column($sit['readings'], 'word'));
            // Заведение по имени — понятие, к которому применяется его модель: «Макдональдс» — ресторан быстрого питания.
            if (($m = (new RitaSystem($this->mem, $this->world, new RitaTrace()))->modelOf(null, (string)$words[0]['head'] . ' ' . $text)) !== null) {
                $g = $this->mem->value("SELECT genus FROM rita_org_applies WHERE model = ? AND genus NOT LIKE 'name:%' ORDER BY ord LIMIT 1", [(string)$m[0]]);
                if ($g !== null && $this->world->concept((string)$g) !== null && $kind === 'visits') { $place = (string)$g; $named = $words[0]['prep'] . ' ' . $words[0]['head']; }
            }
        }
        if ($place === null) {
            $roles = in_array($kind, ['works', 'visits'], true) ? $this->modelRoles(null, (string)$words[0]['head'] . ' ' . $text, $kind === 'visits' ? 'obj:client' : 'obj:human') : [];
            if ($roles === []) return null;
            return ['kind' => 'dwellers', 'concept' => null, 'verb' => (string)$sit['verb'], 'where' => $words[0]['prep'] . ' ' . $words[0]['head'], 'items' => [], 'names' => array_slice($roles, 0, 8), 'more' => count($roles) > 8, 'proof' => []];
        }
        $places = array_merge([$place], array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ?", [$place]), 'subj'));
        // Клиенты рода — клиенты и вида: кто ходит в ресторан, ходит и в ресторан быстрого питания.
        if ($kind === 'visits') $places = array_merge($places, array_keys($this->world->ancestors($place)));
        $in = implode(',', array_fill(0, count($places), '?'));
        $rel = match ($kind) { 'works' => 'works_in', 'visits' => 'visits', default => 'lives_in' };
        $items = array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = ? AND obj IN ({$in}) ORDER BY n, subj", array_merge([$rel], $places)), 'subj');
        // Живые части — только свои (от рода пришло бы общее «животное»).
        if (!in_array($kind, ['works', 'visits'], true)) foreach ($this->world->relations($place, 'has_part') as $r) if ($r['from'] === $place && $this->world->isa((string)$r['obj'], 'obj:living')) $items[] = (string)$r['obj'];
        $plant = fn(string $c) => $this->world->isa($c, 'obj:plant');
        $items = array_values(array_unique(array_filter($items, fn($c) => $this->world->concept($c) !== null
            && ($kind === 'grows' ? $plant($c) : (in_array($kind, ['works', 'visits'], true) || !$plant($c) || $sit['qword'] === 'q:what')))));
        // Общее при частном — лишнее: «дерево», когда названы берёза и дуб.
        $items = array_values(array_filter($items, function ($c) use ($items) { foreach ($items as $o) if ($o !== $c && $this->world->isa($o, $c)) return false; return true; }));
        $proof = array_map(fn($c) => "rita_relation:{$c}|{$rel}|{$place}", $items);
        $names = array_map(fn($c) => $this->speak->phrase($c, 'nom'), $items);
        if ($names === [] && in_array($kind, ['works', 'visits'], true)) $names = $this->modelRoles($place, (string)$words[0]['head'], $kind === 'visits' ? 'obj:client' : 'obj:human');
        // «Приходят» — куда (вин.): «в суд», «в больницу»; «живут», «работают» — где (местный); имя — как сказано.
        return ['kind' => 'dwellers', 'concept' => $place, 'verb' => (string)$sit['verb'], 'where' => $named ?? $this->word->placePrep((string)$words[0]['head']) . ' ' . $this->speak->phrase($place, $kind === 'visits' ? 'acc' : 'loc'),
            'items' => $items, 'names' => array_slice($names, 0, 8), 'more' => count($names) > 8, 'proof' => $proof];
    }

    /**
     * Зачем приходят в место: цель клиентов (comes_for: пациент — лечиться), иначе своё назначение места (школа —
     * учиться), иначе цель организационной модели учреждения.
     */
    private function visitGoal(array $sit): ?array
    {
        $at = array_values(array_filter($sit['nps'], fn($n) => in_array($n['prep'], ['в', 'на'], true) && is_string($n['head'] ?? null)));
        if (count($at) !== 1) return null;
        $np = $at[0];
        $place = is_string($np['concept'] ?? null) && $this->world->concept((string)$np['concept']) !== null ? (string)$np['concept'] : null;
        $text = implode(' ', array_column($sit['readings'], 'word'));
        $m = (new RitaSystem($this->mem, $this->world, new RitaTrace()))->modelOf($place, (string)$np['head'] . ' ' . $text);
        $where = $place !== null && $np['kind'] === 'word' ? $this->word->placePrep((string)$np['head']) . ' ' . $this->speak->phrase($place, 'acc') : $np['prep'] . ' ' . $np['head'];
        if ($place === null && $m !== null) $place = ($g = $this->mem->value("SELECT genus FROM rita_org_applies WHERE model = ? AND genus NOT LIKE 'name:%' ORDER BY ord LIMIT 1", [(string)$m[0]])) !== null && $this->world->concept((string)$g) !== null ? (string)$g : null;
        $acts = []; $proof = []; $told = [];
        // Ради чего ходят именно сюда (visited_for, в том числе из рассказа): «в лес — за грибами».
        if ($place !== null) foreach ($this->world->relations($place, 'visited_for') as $r) { $told[] = [(string)$r['obj'], $r['qty']]; $proof = array_merge($proof, $r['proof']); }
        if ($place !== null && $told === []) {
            $places = array_merge([$place], array_keys($this->world->ancestors($place)));
            $in = implode(',', array_fill(0, count($places), '?'));
            foreach ($this->mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'visits' AND obj IN ({$in}) ORDER BY n, subj", $places) as $v) {
                foreach ($this->world->relations((string)$v['subj'], 'comes_for') as $r) { $acts[] = (string)$r['obj']; $proof[] = "rita_relation:{$v['subj']}|visits|{$v['obj']}"; $proof = array_merge($proof, $r['proof']); }
            }
            if ($acts === []) foreach ($this->world->relations($place, 'used_for') as $r) if ($r['from'] === $place && ($this->world->concept($r['obj'])['class'] ?? '') === 'action') { $acts[] = (string)$r['obj']; $proof = array_merge($proof, $r['proof']); }
        }
        // Цель — только у учреждения (роли занимают люди): у леса модель «экосистема» — не повод туда ходить.
        if ($m !== null && $this->mem->value('SELECT 1 FROM rita_org_part WHERE model = ? LIMIT 1', [(string)$m[0]]) !== null) $m = null;
        $goal = $acts === [] && $m !== null ? trim((string)(new RitaSystem($this->mem, $this->world, new RitaTrace()))->model((string)$m[0])['goal_ru']) : '';
        return ['kind' => 'visit_goal', 'where' => $where, 'verb' => (string)$sit['verb'], 'acts' => array_values(array_unique($acts)), 'told' => $told, 'goal' => $goal, 'proof' => $proof];
    }

    /**
     * Учёба из рассказа: «X приходит / ходит / приезжает в Y за Z» или «…, чтобы Z» — X бывает в Y (visits), в Y ходят
     * ради Z (visited_for места: вещь — «за хлебом», действие — «чтобы смотреть»). → утверждение для ответа или null
     */
    private function learnVisitTold(array $sit, string $src): ?array
    {
        if (!is_string($sit['verb'] ?? null)) return null;
        $kind = null;
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'place.who_verbs' AND version = 1") as $r) if ($r['key_name'] === $sit['verb']) $kind = (string)$r['dir'];
        if ($kind !== 'visits' || $sit['qword'] !== null || $sit['qmark'] === 'yes') return null;
        $np = fn(callable $f) => array_values(array_filter($sit['nps'], fn($n) => is_string($n['head'] ?? null) && $n['kind'] !== 'name' && $f($n)))[0] ?? null;
        $subj = $np(fn($n) => $n['prep'] === null && in_array('nom', (array)$n['cases'], true));
        $at = $np(fn($n) => in_array($n['prep'], ['в', 'на'], true) && in_array('acc', (array)$n['cases'], true));
        $for = $np(fn($n) => $n['prep'] === 'за' && in_array('ins', (array)$n['cases'], true));
        $inf = null;
        if (in_array('чтобы', array_map(fn($r) => mb_strtolower((string)($r['word'] ?? '')), $sit['readings']), true)) {
            foreach ($sit['verbs'] as $v) if (in_array('inf', (array)$v['grams'], true)) { $inf = (string)$v['lemma']; break; }
        }
        if ($at === null || ($for === null && $inf === null)) return null;
        $conc = function (array $n) use ($src): string {
            $c = is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null ? (string)$n['concept'] : null;
            if ($c !== null) return $c;
            $h = (string)$n['head'];
            $c = $this->world->findByName($h, []) ?? 'new:' . $h;
            if ($this->world->concept($c) === null) { $this->world->newConcept($c, 'object', $h, '', $this->word->lemma($h)['gender'] ?? null, 'given', $src); $this->word->learnSense($h, $c, 'object', 'given', $src); }
            return $c;
        };
        $place = $conc($at);
        if ($subj !== null) { $who = $conc($subj); if ($who !== $place) $this->world->learn($who, 'visits', $place, 'given', $src); }
        $goal = null; $qty = null;
        if ($for !== null) {
            $goal = $conc($for);
            $qty = array_filter($sit['readings'], fn($r) => ($r['lemma'] ?? null) === $for['head'] && in_array('ins_pl', (array)$r['gram'], true) && !in_array('ins_sg', (array)$r['gram'], true)) !== [] ? 2 : null;
        } else {
            $goal = $this->world->actionsOfVerb($inf)[0] ?? 'new:' . $inf;
            if ($this->world->concept($goal) === null) { $this->world->newConcept($goal, 'action', $inf, '', null, 'given', $src); $this->word->learnSense($inf, $goal, 'action', 'given', $src); }
        }
        $this->world->learn($place, 'visited_for', $goal, 'given', $src, $qty);
        $this->trace->step('mind', 'mind.visit.learn@1', "{$place} visited_for {$goal}");
        $where = $this->word->placePrep((string)$this->world->concept($place)['head']) . ' ' . $this->speak->phrase($place, 'acc');
        $where = mb_strtoupper(mb_substr($where, 0, 1)) . mb_substr($where, 1);
        return ['kind' => 'learned_visit', 'roles' => [], 'values' => ['text' => $this->visitText($where, $this->word->inflect((string)$sit['verb'], '3p') ?? (string)$sit['verb'], [[$goal, $qty]])],
            'status' => 'given', 'proof' => ["rita_relation:{$place}|visited_for|{$goal}"]];
    }

    /**
     * Куда ходят ради цели: «куда ходят за хлебом?» — места, куда ходят за этим (visited_for), куда ходят клиенты с
     * этой целью (comes_for → visits), места, которые для этого служат (used_for; только место или учреждение).
     */
    private function placeByGoal(array $sit): ?array
    {
        $for = array_values(array_filter($sit['nps'], fn($n) => $n['prep'] === 'за' && in_array('ins', (array)$n['cases'], true) && is_string($n['head'] ?? null)))[0] ?? null;
        $inf = null;
        foreach ($sit['verbs'] as $v) if (in_array('inf', (array)$v['grams'], true)) { $inf = (string)$v['lemma']; break; }
        if ($for === null && $inf === null) return null;
        $goals = [];
        if ($for !== null) {
            $h = (string)$for['head'];
            $goals = array_values(array_unique(array_merge(is_string($for['concept'] ?? null) ? [(string)$for['concept']] : [], array_map(fn($x) => (string)$x['concept'], $this->word->senses($h)), $this->world->allByHead($h))));
        } else {
            $goals = $this->world->actionsOfVerb($inf);
            if ($goals !== []) { $in = implode(',', array_fill(0, count($goals), '?')); $goals = array_values(array_unique(array_merge($goals, array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj IN ({$in})", $goals), 'subj')))); }
        }
        $places = []; $proof = [];
        if ($goals !== []) {
            $in = implode(',', array_fill(0, count($goals), '?'));
            foreach ($this->mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'visited_for' AND obj IN ({$in}) ORDER BY n, subj", $goals) as $r) { $places[] = (string)$r['subj']; $proof[] = "rita_relation:{$r['subj']}|visited_for|{$r['obj']}"; }
            foreach ($this->mem->rows("SELECT v.obj AS place, c.subj AS who FROM rita_relation c JOIN rita_relation v ON v.subj = c.subj AND v.rel = 'visits' WHERE c.rel = 'comes_for' AND c.obj IN ({$in}) ORDER BY v.n, v.obj", $goals) as $r) { $places[] = (string)$r['place']; $proof[] = "rita_relation:{$r['who']}|visits|{$r['place']}"; }
            $isPlace = fn(string $c) => array_filter(['obj:place', 'obj:building', 'obj:premises', 'obj:group_people'], fn($g) => $this->world->isa($c, $g)) !== [] || $this->mem->value("SELECT 1 FROM rita_relation WHERE obj = ? AND rel IN ('visits', 'works_in') LIMIT 1", [$c]) !== null;
            foreach ($this->mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'used_for' AND obj IN ({$in}) ORDER BY n, subj", $goals) as $r) if ($isPlace((string)$r['subj'])) { $places[] = (string)$r['subj']; $proof[] = "rita_relation:{$r['subj']}|used_for|{$r['obj']}"; }
        }
        $places = array_values(array_unique(array_filter($places, fn($c) => $this->world->concept($c) !== null)));
        // Вид места при его роде — лишний: «в городскую библиотеку или в библиотеку» → «в библиотеку».
        $places = array_slice(array_values(array_filter($places, fn($c) => array_filter($places, fn($g) => $g !== $c && $this->world->isa($c, $g)) === [])), 0, 4);
        $goalText = $for !== null ? 'за ' . $this->speak->phrase((string)($goals[0] ?? 'lex:' . $for['head']), 'ins', array_filter($sit['readings'], fn($r) => ($r['lemma'] ?? null) === $for['head'] && in_array('ins_pl', (array)$r['gram'], true) && !in_array('ins_sg', (array)$r['gram'], true)) !== [] ? 'pl' : 'sg')
            : 'чтобы ' . $inf . ',';
        return ['kind' => 'place_by_goal', 'places' => $places, 'goal' => $goalText, 'verb' => (string)$sit['verb'], 'proof' => $proof];
    }

    /**
     * Учёба причины и следствия: «Если нагреть масло, оно начнёт дымиться» — причина: кто-то нагревает масло; «Когда
     * хлеб долго лежит, он черствеет» — причина: хлеб лежит; следствие — то, что делает вещь (местоимение — та же
     * вещь; «начнёт + инф.» — инфинитив). События и связь — rita_event и rita_causal с пометкой разговора.
     */
    private function learnProcessTold(string $text, string $src): ?array
    {
        $t = trim($text);
        if (!preg_match('/^(если|когда)\s+([^,]+),\s*(.+?)[.!]?$/ui', $t, $m) || str_contains($t, '?')) return null;
        $parse = fn(string $x) => $this->sentence->understand((new RitaPerceive())->units($x));
        $c = $parse($m[2]); $e = $parse($m[3]);
        $modal = ['надо', 'нужно', 'следует', 'стоит', 'лучше'];
        if (array_intersect(array_map(fn($r) => mb_strtolower((string)($r['word'] ?? '')), $e['readings']), $modal) !== []) return null;   // это совет, а не следствие
        $v1 = $c['verbs'][0]['lemma'] ?? null;
        if ($v1 === null) return null;
        $np = fn(array $sit, string $case) => array_values(array_filter($sit['nps'], fn($n) => $n['prep'] === null && in_array($n['kind'], ['word', 'unknown'], true) && in_array($case, (array)$n['cases'], true) && !str_starts_with((string)($n['concept'] ?? ''), 'ptr:')))[0] ?? null;
        $inf1 = in_array('inf', (array)($c['verbs'][0]['grams'] ?? []), true);
        $x = $inf1 ? $np($c, 'acc') : $np($c, 'nom');
        if ($x === null) return null;
        $conc = function (array $n) use ($src): string {
            $cc = is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null ? (string)$n['concept'] : null;
            if ($cc !== null) return $cc;
            $h = (string)$n['head'];
            $cc = $this->world->findByName($h, []) ?? 'new:' . $h;
            if ($this->world->concept($cc) === null) { $this->world->newConcept($cc, 'object', $h, '', $this->word->lemma($h)['gender'] ?? null, 'given', $src); $this->word->learnSense($h, $cc, 'object', 'given', $src); }
            return $cc;
        };
        $xc = $conc($x);
        // Следствие: «начнёт дымиться» — инфинитив; иначе первый глагол; подлежащее — местоимение или та же вещь.
        $v2 = null;
        foreach ($e['verbs'] as $v) if (in_array('inf', (array)$v['grams'], true)) { $v2 = (string)$v['lemma']; break; }
        if ($v2 === null || !in_array('начать', array_column($e['verbs'], 'lemma'), true)) $v2 = $e['verbs'][0]['lemma'] ?? null;
        if ($v2 === null || $v2 === 'начать') return null;
        $es = $np($e, 'nom');
        $ec = $es !== null ? $conc($es) : $xc;
        $adv = implode(' ', array_map(fn($r) => mb_strtolower((string)$r['word']), array_filter($c['readings'], fn($r) => ($r['pos'] ?? '') === 'ADV' && !in_array(mb_strtolower((string)$r['word']), ['если', 'когда'], true))));
        $cause = 'ev:d_' . substr(md5($src . '|' . $v1 . '|' . $xc), 0, 10);
        $effect = 'ev:d_' . substr(md5($src . '|' . $v2 . '|' . $ec), 0, 10);
        RitaLearned::of($this->mem, 'told')->write('REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES (?,?,?,?,?,0,NULL,?)',
            [$cause, $inf1 ? 'word:кто-то' : $xc, 'sg', $v1, $inf1 ? (string)$x['head'] . ':acc_sg' : $adv, $src]);
        RitaLearned::of($this->mem, 'told')->write('REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES (?,?,?,?,?,0,NULL,?)', [$effect, $ec, 'sg', $v2, '', $src]);
        RitaLearned::of($this->mem, 'told')->write('REPLACE INTO rita_causal (cause, effect, n, source) VALUES (?,?,1,?)', [$cause, $effect, $src]);
        $this->mem->touch();
        $this->trace->step('mind', 'mind.process.learn@1', "{$cause} → {$effect}");
        return ['kind' => 'learned_visit', 'roles' => [], 'values' => ['text' => mb_strtoupper(mb_substr($m[1], 0, 1)) . mb_substr($m[1], 1) . ' ' . trim($m[2]) . ', ' . trim($m[3], ' .!')],
            'status' => 'given', 'proof' => ["rita_causal:{$cause}|{$effect}"]];
    }

    /** «в лес ходят за грибами», «в музей приезжают, чтобы смотреть»: вещи — «за» + твор., действия — «чтобы» + инф. */
    private function visitText(string $where, string $vform, array $goals): string
    {
        $objs = []; $acts = [];
        foreach ($goals as [$g, $qty]) {
            if (($this->world->concept($g)['class'] ?? '') === 'action') $acts[] = $this->word->inflect((string)$this->world->concept($g)['head'], 'inf') ?? (string)$this->world->concept($g)['head'];
            else $objs[] = $this->speak->phrase($g, 'ins', ($qty ?? 1) > 1 ? 'pl' : 'sg');
        }
        $out = $where . ' ' . $vform;
        if ($objs !== []) $out .= ' за ' . self::andList(array_values(array_unique($objs)));
        if ($acts !== []) $out .= ($objs !== [] ? ' и' : ',') . ' чтобы ' . self::andList(array_values(array_unique($acts)));
        return $out;
    }

    /** Роли учреждения (модель без частей-вещей на ролях) — имена по порядку: «кассир», «сборщик котлеты»… */
    private function modelRoles(?string $place, string $text, string $performer = 'obj:human'): array
    {
        $m = (new RitaSystem($this->mem, $this->world, new RitaTrace()))->modelOf($place, $text);
        if ($m === null || $this->mem->value('SELECT 1 FROM rita_org_part WHERE model = ? LIMIT 1', [(string)$m[0]]) !== null) return [];
        // Работают люди: роли с исполнителем-человеком («закон», «поставка продуктов» — не работники; клиенты —
        // obj:client: «стороны дела», «покупатель» — приходят, а не работают).
        return array_values(array_unique(array_column($this->mem->rows("SELECT title_ru FROM rita_org_role WHERE model = ? AND performer = ? ORDER BY ord", [(string)$m[0], $performer]), 'title_ru')));
    }

    /**
     * Что делают в месте: для чего оно (used_for), кто в нём работает (works_in) и его самое своё умение (то, что умеют
     * меньше всего других), порядок работы заведения (организационная модель).
     */
    private function placeActs(?string $place, string $head, ?string $where = null): array
    {
        $proof = [];
        $acts = [];
        // Своё назначение места; нет своего — от рода, кроме общих («делать вещи», «работать»).
        $uses = $place === null ? [] : array_values(array_filter($this->world->relations($place, 'used_for'), fn($r) => ($this->world->concept($r['obj'])['class'] ?? '') === 'action'));
        $own = array_values(array_filter($uses, fn($r) => $r['from'] === $place));
        foreach ($own ?: array_filter($uses, fn($r) => !in_array($r['obj'], ['act:make_things', 'act:work'], true)) as $r) { $acts[] = (string)$r['obj']; $proof = array_merge($proof, $r['proof']); }
        $workers = [];
        foreach ($place === null ? [] : $this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'works_in' AND obj = ? ORDER BY n, subj", [$place]) as $w) {
            // Своё умение работника: по строению имени («учитель» — от «учить»), иначе то, для чего служит место
            // («врач» в больнице — лечит), иначе самое редкое у других.
            $cans = array_column($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'can' ORDER BY n, obj", [$w['subj']]), 'obj');
            $base = (new RitaDerive($this->mem, $this->word))->explain((string)($this->world->concept((string)$w['subj'])['head'] ?? ''));
            $best = null;
            if ($base !== null && $base['kind'] === 'agent') foreach ($cans as $c) if (in_array($c, $this->world->actionsOfVerb((string)$base['base']), true)) { $best = [0, (string)$c]; break; }
            if ($best === null) foreach ($cans as $c) if (in_array($c, $acts, true)) { $best = [0, (string)$c]; break; }
            if ($best === null) foreach ($cans as $c) {
                $n = (int)$this->mem->value("SELECT COUNT(*) FROM rita_relation WHERE rel = 'can' AND obj = ?", [$c]);
                if ($best === null || $n < $best[0]) $best = [$n, (string)$c];
            }
            if ($best !== null) { $workers[] = [(string)$w['subj'], $best[1]]; $proof[] = "rita_relation:{$w['subj']}|works_in|{$place}"; $proof[] = "rita_relation:{$w['subj']}|can|{$best[1]}"; }
        }
        $sys = new RitaSystem($this->mem, $this->world, $this->trace);
        $flow = null;
        // Порядок работы — только у учреждения, где роли занимают люди (у модели нет частей-вещей на ролях).
        if (($m = $sys->modelOf($place, $head)) !== null && $this->mem->value('SELECT 1 FROM rita_org_part WHERE model = ? LIMIT 1', [(string)$m[0]]) === null && ($steps = $this->mem->rows('SELECT role, action_ru FROM rita_org_step WHERE model = ? ORDER BY n', [(string)$m[0]])) !== []) {
            $flow = $sys->flowText((string)$m[0], $steps);
            $proof[] = "rita_org_model:{$m[0]}";
        }
        $where ??= $this->word->placePrep($head) . ' ' . $this->speak->phrase((string)$place, 'loc');
        return ['kind' => 'place', 'concept' => $place, 'where' => $where, 'acts' => array_slice(array_values(array_unique($acts)), 0, 4), 'workers' => array_slice($workers, 0, 3), 'flow' => $flow, 'proof' => $proof];
    }
}
