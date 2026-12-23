<?php
declare(strict_types=1);

/**
 * Процесс из параллельных слоёв смысла (Rita/docs/59-DYNAMICS.md, раздел 6, D-294r). Смысл текста — не порядок слов, а
 * система систем: каждый слой даёт свой фрагмент, из фрагментов собирается процесс.
 *
 *   system   — место каждой сущности в дереве картины мира: цепочка родов до мира, область, целое (часть чего);
 *              сущности сцены сгруппированы по системам (область → род-корень) — «система систем»;
 *   entity   — сущности (RitaTextEntities: понятие, как найдено, указания связаны);
 *   property — признаки-свойства сущностей (ось и полюс, связь, действие);
 *   action   — действия: что, кто, кого, чем; время глагола (прошлое, настоящее, будущее), порядок;
 *   space    — где и куда: предлог и падеж → отношение (rita_scene_rel: на — on, в — in, к — to);
 *   time     — порядок событий (потом, затем, когда), условие («если» — сцена-предположение);
 *   env      — среда исполнения (слово текста → exec:*, иначе поверхность Земли);
 *   process  — процесс мира по глаголу и ролям (rita_process_verb, классы ролей), его прогон (RitaDynamics) — outcome.
 *
 * Слова сохраняются (span), но память сцены — фрагменты по слоям: rita_pscene, rita_pscene_part.
 */
final class RitaProcessScene
{
    private RitaTextEntities $te;
    private RitaWorld $world;

    public function __construct(private RitaMemory $mem, ?RitaWorld $world = null, ?RitaWord $word = null)
    {
        $this->te = new RitaTextEntities($mem, $world, $word);
        $this->world = $this->te->world();
    }

    /** Место сущности в системе систем: роды до мира, область (с родительскими), целое по part_of. */
    public function systemPath(string $id): array
    {
        if ($this->world->concept($id) === null) return ['genera' => [], 'domain' => [], 'whole' => []];
        $dom = [];
        $d = (string)($this->mem->value('SELECT domain FROM rita_domain_member WHERE concept = ? ORDER BY LENGTH(domain) DESC LIMIT 1', [$id]) ?? '');
        foreach ($this->world->genera($id) as $g) if ($d === '' && ($x = $this->mem->value('SELECT domain FROM rita_domain_member WHERE concept = ? ORDER BY LENGTH(domain) DESC LIMIT 1', [$g])) !== null) $d = (string)$x;
        for ($i = 0; $d !== '' && $i < 8; $i++) { $dom[] = $d; $d = (string)($this->mem->value('SELECT parent FROM rita_domain WHERE id = ?', [$d]) ?? ''); }
        $whole = [];
        for ($x = $id, $i = 0; $i < 5 && ($w = $this->world->relations($x, 'part_of')[0]['obj'] ?? null) !== null && !in_array($w, $whole, true); $i++) { $whole[] = (string)$w; $x = (string)$w; }
        return ['genera' => $this->world->genera($id), 'domain' => array_reverse($dom), 'whole' => $whole];
    }

    public function build(string $text, ?string $env = null, array $set = [], bool $conditional = false): array
    {
        $read = $this->te->read($text);
        $parts = []; $ents = []; $events = [];
        $add = function (string $layer, string $ref, array $data) use (&$parts) { $parts[] = ['layer' => $layer, 'ref' => $ref, 'data' => $data]; };
        // Слой «время»: маркеры порядка и условия — по словам текста.
        $timeWords = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'scene.time' AND version = 1"), 'dir', 'key_name');
        $spaceRel = [];
        foreach ($this->mem->rows('SELECT prep, gram, rel, title_ru FROM rita_scene_rel') as $r) $spaceRel[$r['prep'] . '|' . $r['gram']] = [(string)$r['rel'], (string)$r['title_ru']];
        $order = 0; $cond = $conditional;
        foreach ($read['sentences'] as $si => $s) {
            $words = preg_split('/[^\p{L}-]+/u', mb_strtolower((string)$s['text']), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $mark = null;
            foreach ($words as $w) if (isset($timeWords[$w])) { $mark ??= $timeWords[$w]; if ($timeWords[$w] === 'cond') $cond = true; }
            // Среда исполнения: слово текста (с предлогом, если нужен) → exec:*.
            foreach ($s['entities'] ?? [] as $e) {
                $lem = mb_strtolower((string)$e['head']);
                $x = $this->mem->value("SELECT env FROM rita_exec_word WHERE word = ? AND (prep = '' OR prep = ?) ORDER BY LENGTH(prep) DESC LIMIT 1", [$lem, (string)($e['prep'] ?? '')]);
                if ($x !== null && $env === null) $env = (string)$x;
            }
            $prevId = null;
            foreach ($s['entities'] ?? [] as $e) {
                $id = (string)($e['ref'] ?? $e['id'] ?? ('word:' . $e['head']));
                if (in_array($e['how'], ['idiom', 'number'], true)) continue;
                // Единица измерения («кг», «тонны») — величина при числе, а не сущность сцены.
                if ($this->mem->value('SELECT 1 FROM rita_si_unit WHERE form = ?', [mb_strtolower((string)$e['head'])]) !== null) continue;
                if (!isset($ents[$id])) {
                    $ents[$id] = ['id' => $id, 'head' => $e['head'], 'how' => $e['how'], 'system' => $this->systemPath($id), 'props' => []];
                    $add('entity', $id, ['head' => $e['head'], 'how' => $e['how'], 'sentence' => $si]);
                }
                foreach ($e['props'] as $p) if ($p['kind'] !== 'unknown') { $ents[$id]['props'][] = $p; $add('property', $id, $p); }
                // Пространство: предлог и падеж → отношение к месту.
                if (($e['prep'] ?? null) !== null) foreach ((array)$e['cases'] as $c) if (isset($spaceRel[$e['prep'] . '|' . $c])) {
                    $add('space', $id, ['prep' => $e['prep'], 'rel' => $spaceRel[$e['prep'] . '|' . $c][0], 'title' => $spaceRel[$e['prep'] . '|' . $c][1], 'sentence' => $si, 'prev' => $prevId]);
                    break;
                }
                if (!in_array($e['how'], ['pointer', 'idiom', 'number'], true)) $prevId = $id;
            }
            foreach ($s['frames'] ?? [] as $f) {
                $act = null;
                foreach ($s['actions'] ?? [] as $a) if ($a['lemma'] === $f['action']) { $act = $a; break; }
                $g = (array)($act['grams'] ?? []);
                $tense = array_filter($g, fn($x) => str_starts_with((string)$x, 'past')) !== [] ? 'past' : ($cond || $mark === 'future' ? 'future' : (array_filter($g, fn($x) => in_array($x, ['inf', 'imper_sg', 'imper_pl'], true)) !== [] ? 'task' : 'present'));
                $order += $mark === 'with' ? 0 : 1;
                // Инструмент: группа в творительном без предлога при глаголе («тянет тросом»).
                $tool = null;
                foreach ($s['entities'] ?? [] as $e) if (($e['prep'] ?? null) === null && in_array('ins', (array)$e['cases'], true) && !in_array($e['how'], ['pointer', 'idiom', 'number'], true)) { $tool = (string)($e['id'] ?? ('word:' . $e['head'])); break; }
                $ev = ['action' => $f['action'], 'kind' => $f['kind'], 'id' => $f['id'], 'subj' => $f['subj'], 'obj' => $f['obj'], 'obl' => $f['obl'], 'tool' => $tool, 'tense' => $tense, 'order' => $order, 'sentence' => $si, 'span' => $s['text']];
                $events[] = $ev;
                $add('action', (string)($f['id'] ?? $f['action']), $ev);
                $add('time', (string)$f['action'], ['order' => $order, 'tense' => $tense, 'mark' => $mark]);
            }
        }
        $env ??= 'exec:earth_surface';
        $add('env', $env, ['name' => (string)($this->mem->value('SELECT name_ru FROM rita_exec_env WHERE id = ?', [$env]) ?? $env)]);
        // Система систем: сущности по области и по корневому роду.
        $systems = [];
        foreach ($ents as $id => $e) {
            $top = $e['system']['domain'][1] ?? ($e['system']['domain'][0] ?? 'dom:world');
            $root = end($e['system']['genera']) ?: '';
            $systems[$top][$root ?: 'без рода'][] = $id;
        }
        foreach ($systems as $dom => $byRoot) $add('system', $dom, ['roots' => $byRoot]);
        // Состояние сущности из текста → её величина: «машина застряла» — сопротивление застрявшей (rita_state_param).
        $stateVals = [];
        foreach ($events as $ev) if ($ev['subj'] !== null) foreach ($this->mem->rows('SELECT sym, num, den, note_ru FROM rita_state_param WHERE state = ?', [$ev['action']]) as $sp) {
            $stateVals[(string)$ev['subj']][(string)$sp['sym']] = (int)$sp['num'] / max(1, (int)$sp['den']);
            $add('property', (string)$ev['subj'], ['kind' => 'state', 'state' => $ev['action'], 'sym' => $sp['sym'], 'value' => (int)$sp['num'] / max(1, (int)$sp['den']), 'note' => $sp['note_ru']]);
        }
        foreach ($ents as $id => $e) foreach ($e['props'] as $p) foreach ($this->mem->rows('SELECT sym, num, den FROM rita_state_param WHERE state = ?', [(string)$p['word']]) as $sp) $stateVals[$id][(string)$sp['sym']] = (int)$sp['num'] / max(1, (int)$sp['den']);
        // Процессы мира: глагол → процесс, роли по классам; прогон динамики.
        $dyn = new RitaDynamics($this->mem, $this->world);
        $outcomes = [];
        foreach ($events as $ev) {
            foreach (array_column($this->mem->rows('SELECT process FROM rita_process_verb WHERE verb = ?', [$ev['action']]), 'process') as $proc) {
                $roleClass = array_column($this->mem->rows('SELECT role, class FROM rita_process_role WHERE process = ?', [$proc]), 'class', 'role');
                $cand = ['agent' => $ev['subj'], 'object' => $ev['obj'][0] ?? null, 'tool' => $ev['tool']];
                // Непереходный глагол («камень упал»): подлежащее — само тело процесса, если у процесса нет деятеля.
                if (!isset($roleClass['agent']) && $cand['object'] === null) $cand['object'] = $ev['subj'];
                $roles = [];
                foreach ($roleClass as $role => $class) {
                    $c = $cand[$role] ?? null;
                    if ($c === null || !str_contains((string)$c, ':')) continue;
                    // Строгий режим (Т5): роль процесса выбирает смысл слова — «тягач тянет машину»: машина — автомобиль
                    // (транспорт), а не механизм вообще. Другие смыслы того же слова — значения rita_sense и виды по имени.
                    if ($this->world->concept((string)$c) !== null && $class !== 'obj:thing' && !$this->world->isa((string)$c, (string)$class)) $c = $this->senseForClass((string)$c, (string)$class) ?? $c;
                    if ($this->world->concept((string)$c) === null || $class === 'obj:thing' || $this->world->isa((string)$c, (string)$class)) $roles[$role] = (string)$c;
                }
                $sceneSet = $set;
                // Величины процесса из текста (rita_process_input): число с единицей рядом со словом-подсказкой.
                foreach ($this->inputs($proc, (string)$ev['span']) as $sym => [$v, $txt]) {
                    $sceneSet[$sym] ??= $v;
                    $add('property', $sym, ['kind' => 'input', 'text' => $txt, 'value' => $v]);
                }
                // Величины состояния сущности — по её роли; сущность могла быть названа иначе («машина» — до выбора смысла).
                foreach ($roles as $role => $c) foreach ($stateVals as $sid => $vs) if ($sid === $c || (string)($this->world->concept($sid)['head'] ?? '') === (string)($this->world->concept($c)['head'] ?? '#') || $this->sameWord($sid, $c)) foreach ($vs as $sym => $v) $sceneSet[$role . '.' . $sym] ??= $v;
                $res = $dyn->run(['process' => $proc, 'env' => $env, 'roles' => $roles, 'set' => $sceneSet, 't_end' => 60, 'dt' => 0.1]);
                $outcomes[] = ['process' => $proc, 'roles' => $roles, 'events' => $res['events'], 'state' => $res['state'], 'missing' => $res['missing'], 'track' => $res['track'] ?? [], 'h0' => $sceneSet['object.h'] ?? null, 'values' => $res['values'] ?? [], 'set' => $sceneSet];
                $add('process', $proc, ['roles' => $roles, 'missing' => $res['missing']]);
                foreach ($res['events'] as $e) if ($e['kind'] !== 'start') $add('outcome', $proc, $e);
            }
        }
        // Дерево систем сцены: пути сущностей (области от мира и роды от корня до сущности) слиты в одно дерево.
        $tree = $this->systemTree($ents, array_merge(...array_map(fn($o) => array_values($o['roles']), $outcomes)) ?: []);
        $add('system', 'tree', $tree);
        // Объёмная сцена: координаты сущностей по отношениям места и расстановке ролей, траектории — по ходу процессов.
        $space = $this->layout($ents, $parts, $events, $outcomes);
        foreach ($space as $sid => $sp) $add('space', $sid, $sp);
        $id = 'pscene:' . substr(md5($text . '|' . $env), 0, 12);
        $this->remember($id, $text, $env, $parts);
        return ['id' => $id, 'tree' => $tree, 'space' => $space, 'env' => $env, 'conditional' => $cond, 'entities' => array_values($ents), 'events' => $events, 'systems' => $systems, 'processes' => $outcomes, 'parts' => $parts];
    }

    /**
     * Дерево систем сцены (система систем): у каждой сущности путь — области от мира вниз, затем роды от корня к ней самой;
     * пути сливаются. Узел — {id, kids}. Цепочки с одним ребёнком при рассказе сжимаются.
     */
    public function systemTree(array $ents, array $roleIds = []): array
    {
        $root = ['id' => 'dom:world', 'kids' => []];
        // Сущности ролей процессов, выбранные ролью смыслом («автомобиль»), — в дерево, если разбор их не назвал.
        foreach ($roleIds as $rid) if (!isset($ents[$rid]) && $this->world->concept((string)$rid) !== null) $ents[$rid] = ['system' => $this->systemPath((string)$rid)];
        foreach ($ents as $id => $e) {
            if (str_starts_with((string)$id, 'ptr:')) continue;
            // Одна сущность под двумя смыслами («машина» — механизм; роль процесса выбрала автомобиль) — один узел.
            foreach ($roleIds as $rid) if ($rid !== (string)$id && $this->sameWord((string)$id, (string)$rid)) continue 2;
            // Основа дерева — родовая иерархия картины мира (is_a есть у всех понятий); области — пометка узла, а не ветка:
            // кошка и мышь сходятся в «животном», даже если область записана только у одной.
            $gen = array_reverse(array_values(array_filter($e['system']['genera'], fn($g) => !in_array($g, ['obj:world', 'obj:thing', 'obj:concept'], true))));
            $path = array_merge($gen, [(string)$id]);
            $node = &$root;
            foreach ($path as $p) {
                if (!isset($node['kids'][$p])) $node['kids'][$p] = ['id' => $p, 'kids' => []];
                $node = &$node['kids'][$p];
            }
            $node['own'] = true;   // сущность самой сцены (а не род в пути)
            unset($node);
        }
        return $root;
    }

    /** Строки дерева: «мир → техника → транспорт → (эвакуатор, автомобиль)»; цепочки без ветвления сжаты. */
    public function treeLines(array $node, callable $name, string $prefix = ''): array
    {
        // Сущность сцены — в «кавычках» (видна и посреди цепочки родов: эвакуатор — вид «автомобиля» сцены).
        $nm = fn(array $n) => !empty($n['own']) ? '«' . $name($n['id']) . '»' : $name($n['id']);
        $chain = [$prefix === '' ? 'мир' : $prefix];
        while (count($node['kids']) === 1) { $node = reset($node['kids']); $chain[] = $nm($node); }
        $head = implode(' → ', $chain);
        if ($node['kids'] === []) return [$head];
        $leafs = array_filter($node['kids'], fn($k) => $k['kids'] === []);
        $out = [];
        if (count($leafs) === count($node['kids'])) return [$head . ' → (' . implode(', ', array_map($nm, $leafs)) . ')'];
        foreach ($node['kids'] as $k) foreach ($this->treeLines($k, $name, $head . ' → ' . $nm($k)) as $l) $out[] = $l;
        return $out;
    }

    /**
     * Координаты сущностей сцены (x вперёд, y влево, z вверх, метры). Опора отношения места («на обочине») — своя точка, тело
     * над ней по смещению rita_space_offset; роли процесса — по rita_process_place относительно тела; движение процесса
     * (роль.x — к деятелю, роль.h — высота) — траектория. → [id => {start, end, path}]
     */
    public function layout(array $ents, array $parts, array $events, array $outcomes): array
    {
        $off = []; foreach ($this->mem->rows('SELECT rel, dx, dy, dz FROM rita_space_offset') as $r) $off[(string)$r['rel']] = [(float)$r['dx'], (float)$r['dy'], (float)$r['dz']];
        $pos = []; $next = 0.0;
        $place = function (string $id) use (&$pos, &$next) { if (!isset($pos[$id])) { $pos[$id] = [$next, 0.0, 0.0]; $next += 20.0; } return $pos[$id]; };
        // Опоры отношений места: «машина застряла на обочине» — машина на обочине.
        foreach ($parts as $p) if ($p['layer'] === 'space' && isset($p['data']['rel'], $off[$p['data']['rel']])) {
            $anchor = $place((string)$p['ref']);
            foreach ($events as $e) if ($e['sentence'] === $p['data']['sentence'] && $e['subj'] !== null && (string)$e['subj'] !== (string)$p['ref']) {
                $o = $off[$p['data']['rel']];
                // Место стоит сразу после дополнения («тянет машину на обочине») — это место дополнения; иначе — подлежащего.
                $who = ($p['data']['prev'] ?? null) !== null && in_array($p['data']['prev'], array_map('strval', $e['obj']), true) ? (string)$p['data']['prev'] : (string)$e['subj'];
                $pos[$who] ??= [$anchor[0] + $o[0], $anchor[1] + $o[1], $anchor[2] + $o[2]];
            }
        }
        $out = [];
        foreach ($outcomes as $pc) {
            $obj = $pc['roles']['object'] ?? null;
            if ($obj === null) continue;
            // Та же сущность, понятая до выбора смысла ролью («машина» на обочине → автомобиль процесса), — та же точка.
            foreach (array_keys($pos) as $pid) if (!isset($pos[(string)$obj]) && $this->sameWord((string)$pid, (string)$obj)) $pos[(string)$obj] = $pos[$pid];
            $base = $place((string)$obj);
            $axes = [];
            foreach ($this->mem->rows('SELECT role, dx, dy, dz, axis FROM rita_process_place WHERE process = ?', [$pc['process']]) as $pp) {
                $rid = $pc['roles'][(string)$pp['role']] ?? null;
                if ($rid === null) continue;
                if ((string)$pp['role'] !== 'object') $pos[$rid] ??= [$base[0] + (float)$pp['dx'], $base[1] + (float)$pp['dy'], $base[2] + (float)$pp['dz']];
                if ((string)$pp['axis'] !== '') $axes[(string)$pp['role'] . '.' . (string)$pp['axis']] = $rid;
            }
            // Высота падения — начальная z тела.
            foreach ($pc['track'] ?? [] as $tr) if (isset($axes[$tr['sym']]) && str_ends_with($tr['sym'], '.h')) { $pos[$axes[$tr['sym']]][2] = max($pos[$axes[$tr['sym']]][2], 0.0); }
            foreach ($axes as $sym => $rid) {
                $start = $pos[$rid];
                $path = [];
                foreach ($pc['track'] ?? [] as $tr) if ($tr['sym'] === $sym) $path[] = ['t' => $tr['t'], 'p' => str_ends_with($sym, '.x') ? [round($start[0] + $tr['v'], 2), $start[1], $start[2]] : [$start[0], $start[1], round(max(0.0, $tr['v']), 2)]];
                if (str_ends_with($sym, '.h') && $path !== []) $start = [$start[0], $start[1], (float)($pc['h0'] ?? $path[0]['p'][2])];
                $out[$rid] = ['start' => $start, 'end' => $path !== [] ? end($path)['p'] : $start, 'path' => $path];
            }
        }
        foreach ($pos as $id => $p) $out[$id] ??= ['start' => $p, 'end' => $p, 'path' => []];
        return $out;
    }

    /** Числа с единицами из текста для процесса: [sym => [значение в СИ, «20 м»]]. */
    private function inputs(string $proc, string $span): array
    {
        $out = [];
        preg_match_all('/(\\d+(?:[.,]\\d+)?)\\s*([\\p{L}]+)/u', $span, $mm, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        foreach ($this->mem->rows('SELECT sym, base, cue, by_g FROM rita_process_input WHERE process = ?', [$proc]) as $in) foreach ($mm as $m) {
            $u = $this->mem->row('SELECT base, num, den FROM rita_si_unit WHERE form = ?', [mb_strtolower($m[2][0])]);
            if ($u === null || (string)$u['base'] !== (string)$in['base'] || isset($out[(string)$in['sym']])) continue;
            $before = mb_strtolower(substr($span, max(0, $m[0][1] - 60), min(60, $m[0][1])));
            if ((string)$in['cue'] !== '' && !str_contains($before, (string)$in['cue'])) continue;
            $v = (float)str_replace(',', '.', $m[1][0]) * (int)$u['num'] / max(1, (int)$u['den']);
            if ((int)$in['by_g'] === 1) $v *= 9.81;
            $out[(string)$in['sym']] = [$v, $m[0][0]];
        }
        return $out;
    }

    /** Одно и то же слово текста, понятое разными смыслами («машина» — механизм и автомобиль). */
    private function sameWord(string $a, string $b): bool
    {
        $h = fn(string $x) => $this->world->concept($x) !== null ? (string)$this->world->concept($x)['head'] : preg_replace('/^[a-z]+:/', '', $x);
        $ha = $h($a); $hb = $h($b);
        if ($ha === $hb) return true;
        foreach ($this->mem->rows('SELECT concept FROM rita_sense WHERE lemma = ?', [$ha]) as $r) if ((string)$r['concept'] === $b) return true;
        return false;
    }

    /** Смысл того же слова, подходящий под класс роли: значения слова (rita_sense) и понятия с тем же именем. */
    private function senseForClass(string $id, string $class): ?string
    {
        $head = (string)($this->world->concept($id)['head'] ?? '');
        $cands = array_merge(array_column($this->mem->rows('SELECT concept FROM rita_sense WHERE lemma = ? ORDER BY n', [$head]), 'concept'), $this->world->findAllByName($head, []), $this->world->kindsByHead($head));
        foreach ($cands as $c) if ($this->world->concept((string)$c) !== null && $this->world->isa((string)$c, $class)) return (string)$c;
        return null;
    }

    private function remember(string $id, string $text, string $env, array $parts): void
    {
        try {
            $this->mem->exec('REPLACE INTO rita_pscene (id, text_ru, env, at) VALUES (?, ?, ?, ?)', [$id, $text, $env, date('c')]);
            $this->mem->exec('DELETE FROM rita_pscene_part WHERE scene = ?', [$id]);
            foreach ($parts as $n => $p) $this->mem->exec('REPLACE INTO rita_pscene_part (scene, n, layer, ref, data) VALUES (?,?,?,?,?)', [$id, $n + 1, $p['layer'], mb_substr($p['ref'], 0, 80), json_encode($p['data'], JSON_UNESCAPED_UNICODE)]);
        } catch (Throwable) { /* память сцены не обязательна для ответа */ }
    }

    /** Рассказ сцены: сначала исход процесса, затем расчёт (выведенные величины) и как понята сцена (среда, системы, действия). */
    public function narrate(array $sc): string
    {
        $name = fn(string $id) => $this->world->concept($id) !== null ? (string)$this->world->concept($id)['head'] . (($m = (string)$this->world->concept($id)['mods']) !== '' ? " ({$m})" : '') : preg_replace('/^(name|word|ptr|kinds):/', '', $id);
        $out = [];
        foreach ($sc['processes'] as $p) {
            foreach ($p['events'] as $e) if (in_array($e['kind'], ['state', 'stop', 'missing'], true)) $out[] = ($e['t'] > 0 ? 'Через ' . RitaDynamics::fmt((float)$e['t']) . ' с ' : '') . $e['text'] . '.';
            $calc = [];
            foreach ($p['events'] as $e) if ($e['kind'] === 'derived') $calc[] = trim((string)preg_replace('/\s*\(.*$/u', '', (string)$e['text']));
            if ($calc !== []) $out[] = 'Расчёт: ' . implode('; ', $calc) . '.';
        }
        $envName = (string)($this->mem->value('SELECT name_ru FROM rita_exec_env WHERE id = ?', [$sc['env']]) ?? $sc['env']);
        $acts = array_map(fn($e) => ($e['subj'] !== null ? $name((string)$e['subj']) . ' — ' : '') . $e['action'] . ($e['obj'] !== [] ? ' — ' . implode(', ', array_map(fn($o) => $name((string)$o), $e['obj'])) : '')
            . ($e['tool'] ? ' (чем: ' . $name((string)$e['tool']) . ')' : '') . ' [' . ['past' => 'было', 'present' => 'идёт', 'future' => 'будет', 'task' => 'задача'][$e['tense']] . ']', $sc['events']);
        $sys = [];
        foreach ($sc['systems'] as $dom => $byRoot) {
            $dn = (string)($this->mem->value('SELECT path FROM rita_domain WHERE id = ?', [$dom]) ?? $dom);
            $sys[] = ($dn !== '' ? $dn : 'мир') . ': ' . implode(', ', array_map($name, array_merge(...array_values($byRoot))));
        }
        $moves = [];
        foreach ($sc['space'] ?? [] as $sid => $sp) if ($sp['path'] !== [] && $sp['start'] !== $sp['end']) {
            $d = sqrt(array_sum(array_map(fn($a, $b) => ($a - $b) ** 2, $sp['start'], $sp['end'])));
            $moves[] = $name((string)$sid) . ': (' . implode('; ', array_map(fn($v) => RitaDynamics::fmt((float)$v), $sp['start'])) . ') → (' . implode('; ', array_map(fn($v) => RitaDynamics::fmt((float)$v), $sp['end'])) . '), путь ' . RitaDynamics::fmt($d) . ' м';
        }
        if ($moves !== []) $out[] = 'В пространстве (x вперёд, y влево, z вверх, м): ' . implode('; ', $moves) . '.';
        $dname = function (string $id) use ($name): string {
            if (str_starts_with($id, 'dom:')) { $c = (string)($this->mem->value('SELECT concept FROM rita_domain WHERE id = ?', [$id]) ?? ''); return $c !== '' && $this->world->concept($c) !== null ? $name($c) : substr($id, 4); }
            return $name($id);
        };
        $out[] = 'Как поняла: среда — ' . $envName . ($sc['conditional'] ? ', предположение' : '') . '; ' . implode('; ', $acts) . '.';
        if (isset($sc['tree'])) $out[] = 'Системы: ' . implode('; ', $this->treeLines($sc['tree'], $dname)) . '.';
        return implode("\n", $out);
    }

}
