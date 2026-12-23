<?php
declare(strict_types=1);

/**
 * Системы систем и организационные модели (Rita/docs/29-SYSTEMS.md) — надсущностный уровень мышления.
 *
 * Система = основа (здание, люди, материалы, части) + организационная модель: роли, поток шагов (кто что делает и что
 * передаёт дальше), цель и обмен. Модель отделима от основы: её переносят в другое место без кирпичей (такой же
 * ресторан в другой стране — те же роли и инструкции, здание и люди — местные), а на ту же основу накладывают другую
 * модель (те же стены и люди — уже суд). Модель есть у всего: у автомобиля (энергия → передача → колёса, руль
 * направляет), у организма, города, леса, ресторана, суда. Роли разных моделей сравниваются по универсальным функциям
 * (энергия, передача, управление, защита…): двигатель автомобиля и пищеварение организма — оба «энергия».
 *
 * Данные — Rita/kb/96-brain-systems.sql; здесь — порядок рассуждения.
 */
final class RitaSystem
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaTrace $trace) {}

    /** Модель понятия: самая точная применимая (rita_org_applies, род или имя в тексте). → [модель, понятие|null] */
    public function modelOf(?string $concept, string $text = ''): ?array
    {
        $low = mb_strtolower($text);
        foreach ($this->mem->rows('SELECT * FROM rita_org_applies ORDER BY ord, model') as $r) {
            $g = (string)$r['genus'];
            if (str_starts_with($g, 'name:')) { if ($low !== '' && str_contains($low, substr($g, 5))) return [(string)$r['model'], $concept]; continue; }
            if ($concept !== null && $this->world->isa($concept, $g)) { $this->trace->read("rita_org_applies:{$r['model']}|{$g}"); return [(string)$r['model'], $concept]; }
        }
        return null;
    }

    public function model(string $id): array { return $this->mem->row('SELECT * FROM rita_org_model WHERE id = ?', [$id]) ?? ['id' => $id, 'title_ru' => '', 'goal_ru' => '']; }

    /**
     * Модель в основе понятия: роли и какие части их заполняют, недостающие обязательные роли, поток, свойство целого,
     * надсистема и подсистемы.
     */
    public function view(string $model, ?string $concept): array
    {
        $roles = [];
        foreach ($this->mem->rows('SELECT * FROM rita_org_role WHERE model = ? ORDER BY ord', [$model]) as $r) $roles[(string)$r['role']] = $r + ['items' => []];
        $parts = $concept !== null ? array_column($this->world->relations($concept, 'has_part'), 'obj') : [];
        foreach ($parts as $p) if (($role = $this->roleOf($model, (string)$p)) !== null && isset($roles[$role])) $roles[$role]['items'][] = (string)$p;
        $hasMapping = (int)$this->mem->value('SELECT COUNT(*) FROM rita_org_part WHERE model = ?', [$model]) > 0;
        $missing = $hasMapping && $concept !== null ? array_values(array_map(fn($r) => (string)$r['title_ru'], array_filter($roles, fn($r) => (int)$r['required'] === 1 && $r['items'] === []))) : [];
        $steps = $this->mem->rows('SELECT * FROM rita_org_step WHERE model = ? ORDER BY n', [$model]);
        $this->trace->step('mind', 'mind.system@1', "{$model}" . ($concept ? " ← {$concept}" : '') . ': ' . count(array_filter($roles, fn($r) => $r['items'] !== [])) . ' ролей заполнено, не хватает ' . count($missing));
        return ['model' => $this->model($model), 'roles' => $roles, 'missing' => $missing, 'steps' => $steps,
            'whole' => $concept !== null ? $this->wholeActs($concept, $parts) : [], 'super' => $concept !== null ? $this->superChain($concept) : [],
            'sub' => array_values(array_filter($parts, fn($p) => $this->world->relations((string)$p, 'has_part') !== []))];
    }

    /** Роль части в модели: часть или её род в rita_org_part. */
    public function roleOf(string $model, string $part): ?string
    {
        foreach ($this->mem->rows('SELECT part, role FROM rita_org_part WHERE model = ?', [$model]) as $r) if ($this->world->isa($part, (string)$r['part'])) return (string)$r['role'];
        return null;
    }

    /** Свойство целого (эмерджентность): что умеет система и для чего она — и чего не умеет ни одна её часть. */
    private function wholeActs(string $concept, array $parts): array
    {
        // Только своё: унаследованное от рода («предприятие делает вещи») — не свойство именно этой системы.
        $mine = fn(string $rel) => array_column(array_filter($this->world->relations($concept, $rel), fn($r) => $r['from'] === $concept), 'obj');
        $own = array_merge($mine('can'), $mine('used_for'));
        $ofParts = [];
        foreach ($parts as $p) foreach (['can', 'used_for'] as $rel) foreach ($this->world->relations((string)$p, $rel) as $r) $ofParts[] = $r['obj'];
        return array_slice(array_values(array_unique(array_diff($own, $ofParts))), 0, 3);
    }

    /** Все целые, куда понятие входит частью (до трёх): колесо — в велосипед и автомобиль. */
    public function wholes(string $concept): array
    {
        return array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'has_part' AND obj = ? AND status IN ('kb', 'confirmed') ORDER BY n, subj LIMIT 3", [$concept]), 'subj');
    }

    /** Понятие основы модели: первый род, к которому она применяется (для «Макдональдса» — ресторан быстрого питания). */
    public function baseConcept(string $model): ?string
    {
        $g = $this->mem->value("SELECT genus FROM rita_org_applies WHERE model = ? AND genus NOT LIKE 'name:%' ORDER BY ord, genus LIMIT 1", [$model]);
        return $g === null ? null : (string)$g;
    }

    /** Надсистемы: во что входит понятие (часть чего), и во что входит то — до трёх уровней. */
    public function superChain(string $concept): array
    {
        $chain = []; $cur = $concept;
        for ($i = 0; $i < 3; $i++) {
            $whole = $this->mem->value("SELECT subj FROM rita_relation WHERE rel = 'has_part' AND obj = ? AND status IN ('kb', 'confirmed') ORDER BY n, subj LIMIT 1", [$cur])
                ?? $this->mem->value("SELECT obj FROM rita_relation WHERE rel = 'part_of' AND subj = ? ORDER BY n, obj LIMIT 1", [$cur]);
            if ($whole === null || in_array($whole, $chain, true) || $whole === $concept) break;
            $chain[] = (string)$whole; $cur = (string)$whole;
        }
        return $chain;
    }

    /** Сходство двух систем по универсальным функциям: функция → [роли и части у первой, у второй]. */
    public function analogy(array $va, array $vb): array
    {
        $by = fn(array $v) => array_reduce($v['roles'], function ($acc, $r) { $acc[$r['func']][] = $r; return $acc; }, []);
        $a = $by($va); $b = $by($vb);
        $out = [];
        foreach ($this->mem->rows('SELECT * FROM rita_sys_func ORDER BY ord') as $f) {
            $fa = $a[$f['func']] ?? []; $fb = $b[$f['func']] ?? [];
            if ($fa === [] || $fb === []) continue;
            $out[] = ['func' => (string)$f['title_ru'], 'a' => $fa, 'b' => $fb];
        }
        return $out;
    }

    /**
     * Перенос модели (такой же ресторан в другой стране): что переносится — роли, поток, инструкции, цель; что берут на
     * месте — основу: части-сооружения и исполнителей (люди), снабжение.
     */
    public function transfer(string $model, ?string $concept): array
    {
        $roles = $this->mem->rows('SELECT * FROM rita_org_role WHERE model = ? ORDER BY ord', [$model]);
        $local = $concept !== null ? array_column($this->world->relations($concept, 'has_part'), 'obj') : [];
        $people = array_values(array_filter($roles, fn($r) => ($r['performer'] ?? null) !== null)) !== [];
        return ['roles' => $roles, 'steps' => $this->mem->rows('SELECT * FROM rita_org_step WHERE model = ? ORDER BY n', [$model]), 'local' => $local, 'people' => $people];
    }

    /** Смена модели на той же основе (ресторан → суд): основа остаётся, роли и поток меняются. */
    public function repurpose(string $from, string $to, array $keep): array
    {
        $ra = array_column($this->mem->rows('SELECT title_ru FROM rita_org_role WHERE model = ? ORDER BY ord', [$from]), 'title_ru');
        $rb = array_column($this->mem->rows('SELECT title_ru FROM rita_org_role WHERE model = ? ORDER BY ord', [$to]), 'title_ru');
        return ['keep' => $keep, 'from' => $ra, 'to' => $rb, 'steps' => $this->mem->rows('SELECT * FROM rita_org_step WHERE model = ? ORDER BY n', [$to])];
    }

    /**
     * Учёба модели из рассказа (раздел 6 документа 29): «В пекарне пекарь замешивает тесто, потом формовщик лепит хлеб,
     * затем печник печёт его, а продавец продаёт хлеб. Управляющий руководит пекарем и продавцом.» — место (род модели),
     * роли (кто), поток (что делает, по порядку), функции ролей по глаголу (rita_order sys.func_verbs), подчинение
     * (sys.boss_verbs). Новый рассказ о том же месте заменяет прежний. → {model, place, roles, steps, reports} или null
     */
    public function learn(array $sit, string $text, RitaWord $word, string $status, string $src, ?string $lastModel = null): ?array
    {
        if ($sit['qmark'] === 'yes' || $sit['qword'] !== null) return null;
        $placeNp = null;
        foreach ($sit['nps'] as $n) if (in_array($n['prep'], ['в', 'на'], true) && $n['kind'] === 'word') { $placeNp = $n; break; }
        // «Управляющий руководит пекарем и продавцом» сразу после рассказа о пекарне — подчинение в той же модели.
        if ($placeNp === null && $lastModel !== null) return $this->learnReports($sit, $word, $lastModel, $src);
        if ($placeNp === null) return null;
        $low = mb_strtolower(trim($text));
        // Текст после слова места.
        $form = null;
        foreach ($sit['readings'] as $r) if (($r['lemma'] ?? null) === $placeNp['head']) { $form = mb_strtolower((string)$r['word']); break; }
        $at = $form !== null ? mb_strpos($low, $form) : false;
        // Место модели называют в начале рассказа; «Саша положил книгу на стол» — событие, а не устройство стола (E-53).
        if ($at === false || $at > 15) return null;
        $rest = mb_substr($low, $at + mb_strlen($form));
        $markers = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'steps.markers' AND version = 1"), 'key_name');
        usort($markers, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        foreach ($markers as $m) $rest = (string)preg_replace('/(^|[\s,])' . preg_quote($m, '/') . '(?=[\s,])/u', '$1|', $rest);
        $rest = (string)preg_replace('/[.;!]+/u', '|', $rest);
        $rest = (string)preg_replace('/,\s*а\s+|,|\s+а\s+/u', '|', $rest);
        $isNoun = function (string $w) use ($word): ?string { foreach ($word->analyze($w) as $a) if ($a['pos'] === 'NOUN' && str_starts_with((string)$a['gram'], 'nom')) return (string)$a['lemma']; return null; };
        $isVerb = function (string $w) use ($word): ?string { foreach ($word->analyze($w) as $a) if ($a['pos'] === 'VERB' && $a['gram'] !== 'inf' && !str_starts_with((string)$a['gram'], 'imper')) return (string)$a['lemma']; return null; };
        $bossVerbs = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'sys.boss_verbs' AND version = 1"), 'key_name');
        $steps = []; $reports = []; $prevRole = null;
        foreach (explode('|', $rest) as $seg) {
            // «пекарь замешивает тесто и формовщик лепит хлеб» — «и» между двумя «кто делает».
            foreach (preg_split('/\s+и\s+/u', trim($seg)) ?: [] as $piece) {
                $toks = preg_split('/\s+/u', trim($piece), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                $role = null; $verb = null; $vAt = null;
                foreach ($toks as $i => $t) {
                    if ($role === null && $verb === null && ($l = $isNoun($t)) !== null) { $role = $l; continue; }
                    if ($verb === null && ($v = $isVerb($t)) !== null) { $verb = $v; $vAt = $i; break; }
                }
                if ($verb === null) { if ($steps !== [] && $toks !== []) $steps[count($steps) - 1]['action'] .= ' и ' . implode(' ', $toks); continue; }
                $role ??= $prevRole;
                if ($role === null) continue;
                $prevRole = $role;
                $action = implode(' ', array_slice($toks, $vAt));
                // «принимает заказ за 30 секунд» — время шага, в действие не входит.
                $sec = null;
                if (preg_match('/\s*за\s+(\d+)\s+(секунд\S*|сек\S*|минут\S*|мин\S*)/u', $action, $tm)) {
                    $sec = (int)$tm[1] * (str_starts_with($tm[2], 'мин') ? 60 : 1);
                    $action = trim(str_replace($tm[0], '', $action));
                }
                if (in_array($verb, $bossVerbs, true)) {
                    // «управляющий руководит пекарем и продавцом» — подчинённые: роли рассказа в творительном.
                    foreach (array_slice($toks, $vAt + 1) as $t) foreach ($word->analyze($t) as $a) if ($a['pos'] === 'NOUN') { $reports[$a['lemma']] = $role; break; }
                    $steps[] = ['role' => $role, 'action' => $action, 'verb' => $verb, 'boss' => true];
                    continue;
                }
                $steps[] = ['role' => $role, 'action' => $action, 'verb' => $verb, 'boss' => false, 'sec' => $sec];
            }
        }
        $flow = array_values(array_filter($steps, fn($x) => !$x['boss']));
        if (count($flow) < 2) return null;
        // Место — понятие картины мира или новое; модель — org:<место>.
        $place = $this->world->findByName((string)$placeNp['head'], []) ?? 'new:' . $placeNp['head'];
        if ($this->world->concept($place) === null) {
            $this->world->newConcept($place, 'object', (string)$placeNp['head'], '', $word->lemma((string)$placeNp['head'])['gender'] ?? null, $status, $src);
            $word->learnSense((string)$placeNp['head'], $place, 'object', $status, $src);
        }
        $model = 'org:' . $placeNp['head'];
        foreach (['rita_org_model' => 'id', 'rita_org_applies' => 'model', 'rita_org_role' => 'model', 'rita_org_step' => 'model', 'rita_org_report' => 'model'] as $t => $col) {
            $this->mem->exec("DELETE FROM {$t} WHERE {$col} = ? AND source LIKE 'dialog:%'", [$model]);
        }
        $this->mem->exec('REPLACE INTO rita_org_model (id, title_ru, goal_ru, source) VALUES (?,?,?,?)', [$model, (string)$placeNp['head'], '', $src]);
        $this->mem->exec('REPLACE INTO rita_org_applies (model, genus, ord, source) VALUES (?,?,?,?)', [$model, $place, 0, $src]);
        $funcOf = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'sys.func_verbs' AND version = 1"), 'dir', 'key_name');
        $roles = [];
        foreach ($steps as $x) if (!isset($roles[$x['role']]) || $x['boss']) $roles[$x['role']] = $x['boss'] ? 'control' : ($funcOf[$x['verb']] ?? ($roles[$x['role']] ?? 'work'));
        $ord = 0;
        // Клиент — не работник: «покупатель», «посетитель», «пациент» (rita_order org.client_words) — исполнитель obj:client.
        $clients = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'org.client_words' AND version = 1"), 'key_name');
        foreach ($roles as $r => $f) $this->mem->exec('REPLACE INTO rita_org_role (model, role, func, ord, required, title_ru, performer, source) VALUES (?,?,?,?,1,?,?,?)', [$model, $r, $f, ++$ord, $r, in_array(explode(' ', (string)$r)[0], $clients, true) ? 'obj:client' : 'obj:human', $src]);
        $this->mem->exec("DELETE FROM rita_org_time WHERE model = ? AND source LIKE 'dialog:%'", [$model]);
        foreach ($flow as $i => $x) {
            $this->mem->exec('REPLACE INTO rita_org_step (model, n, role, action_ru, gives_ru, source) VALUES (?,?,?,?,?,?)', [$model, $i + 1, $x['role'], $x['action'], '', $src]);
            if (($x['sec'] ?? null) !== null) $this->mem->exec('REPLACE INTO rita_org_time (model, n, seconds, source) VALUES (?,?,?,?)', [$model, $i + 1, $x['sec'], $src]);
        }
        foreach ($reports as $r => $b) if (isset($roles[$r])) $this->mem->exec('REPLACE INTO rita_org_report (model, role, boss, source) VALUES (?,?,?,?)', [$model, $r, $b, $src]);
        $this->mem->touch();
        $this->trace->step('mind', 'mind.system.learn@1', "{$model}: " . count($roles) . ' ролей, ' . count($flow) . ' шагов, подчинение ' . count($reports));
        return ['model' => $model, 'place' => $place, 'roles' => array_keys($roles), 'steps' => $flow, 'reports' => $reports];
    }

    /** Подчинение из фразы «X руководит Y и Z» — к модели, о которой только что рассказали. */
    private function learnReports(array $sit, RitaWord $word, string $model, string $src): ?array
    {
        $bossVerbs = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'sys.boss_verbs' AND version = 1"), 'key_name');
        if (!in_array($sit['verb'], $bossVerbs, true)) return null;
        $boss = null; $subs = [];
        foreach ($sit['nps'] as $n) {
            if ($n['prep'] !== null || !in_array($n['kind'], ['word', 'unknown'], true)) continue;
            if ($boss === null && in_array('nom', (array)$n['cases'], true)) $boss = (string)$n['head'];
            elseif (in_array('ins', (array)$n['cases'], true)) $subs[] = (string)$n['head'];
        }
        $known = array_column($this->mem->rows('SELECT role FROM rita_org_role WHERE model = ?', [$model]), 'role');
        $subs = array_values(array_intersect($subs, $known));
        if ($boss === null || $subs === []) return null;
        $ord = (int)$this->mem->value('SELECT COALESCE(MAX(ord), 0) FROM rita_org_role WHERE model = ?', [$model]) + 1;
        $this->mem->exec('REPLACE INTO rita_org_role (model, role, func, ord, required, title_ru, performer, source) VALUES (?,?,?,?,1,?,?,?)', [$model, $boss, 'control', $ord, $boss, 'obj:human', $src]);
        foreach ($subs as $r) $this->mem->exec('REPLACE INTO rita_org_report (model, role, boss, source) VALUES (?,?,?,?)', [$model, $r, $boss, $src]);
        $this->mem->touch();
        return ['model' => $model, 'place' => null, 'roles' => [$boss], 'steps' => [], 'reports' => array_fill_keys($subs, $boss), 'boss_only' => true];
    }

    /**
     * Узкое место по устройству потока: роль с несколькими шагами (на ней сходится поток), последовательность шагов,
     * роль, которую опасно потерять без замены (вершина подчинения или единственное управление).
     */
    public function bottleneck(string $model): array
    {
        $steps = $this->mem->rows('SELECT * FROM rita_org_step WHERE model = ? ORDER BY n', [$model]);
        $title = array_column($this->mem->rows('SELECT role, title_ru FROM rita_org_role WHERE model = ?', [$model]), 'title_ru', 'role');
        $load = [];
        foreach ($steps as $s) $load[$s['role']][] = (string)$s['action_ru'];
        arsort($load);
        uasort($load, fn($a, $b) => count($b) <=> count($a));
        $top = array_key_first($load);
        $hot = $top !== null && count($load[$top]) > 1 ? ['role' => $title[$top] ?? $top, 'actions' => $load[$top]] : null;
        $bosses = [];
        foreach ($this->mem->rows('SELECT boss, COUNT(*) AS c FROM rita_org_report WHERE model = ? GROUP BY boss ORDER BY c DESC', [$model]) as $r) $bosses[] = ['role' => $title[$r['boss']] ?? $r['boss'], 'under' => (int)$r['c']];
        return ['hot' => $hot, 'serial' => count($steps), 'bosses' => $bosses];
    }

    /**
     * Узкое место по времени: шаги с секундами (rita_org_time) → время каждой роли за один заказ, самая занятая роль,
     * сколько заказов она пропускает за час (один исполнитель), весь путь заказа. → null — времени шагов нет
     */
    public function timing(string $model): ?array
    {
        $rows = $this->mem->rows('SELECT s.n, s.role, s.action_ru, t.seconds FROM rita_org_step s JOIN rita_org_time t ON t.model = s.model AND t.n = s.n WHERE s.model = ? ORDER BY s.n', [$model]);
        if ($rows === []) return null;
        $title = array_column($this->mem->rows('SELECT role, title_ru FROM rita_org_role WHERE model = ?', [$model]), 'title_ru', 'role');
        $byRole = [];
        foreach ($rows as $r) { $byRole[$r['role']]['sec'] = ($byRole[$r['role']]['sec'] ?? 0) + (int)$r['seconds']; $byRole[$r['role']]['steps'][] = [(string)$r['action_ru'], (int)$r['seconds']]; }
        uasort($byRole, fn($a, $b) => $b['sec'] <=> $a['sec']);
        $hot = array_key_first($byRole);
        return ['role' => $title[$hot] ?? $hot, 'seconds' => $byRole[$hot]['sec'], 'steps' => $byRole[$hot]['steps'],
            'per_hour' => intdiv(3600, max(1, $byRole[$hot]['sec'])), 'total' => array_sum(array_map(fn($r) => (int)$r['seconds'], $rows))];
    }

    /**
     * Синтез: что модели нужно от места (rita_org_need; своей нет — общая «*») и что из этого есть в основе места —
     * среди его частей (люди — у любого поселения). → {found: list<[нужда, понятие|'people']>, missing: list<нужда>}
     */
    public function synth(string $model, string $place): array
    {
        $needs = $this->mem->rows('SELECT * FROM rita_org_need WHERE model = ? ORDER BY ord', [$model]);
        if ($needs === []) $needs = $this->mem->rows("SELECT * FROM rita_org_need WHERE model = '*' ORDER BY ord");
        $parts = array_column($this->world->relations($place, 'has_part'), 'obj');
        $found = []; $missing = [];
        foreach ($needs as $n) {
            $hit = [];
            foreach (explode('|', (string)$n['genus']) as $g) {
                if ($g === 'people') { if ($this->world->isa($place, 'obj:settlement') || $this->world->isa($place, 'obj:country')) $hit[] = 'people'; continue; }
                foreach ($parts as $p) if ($this->world->isa((string)$p, $g) && !in_array($p, $hit, true)) $hit[] = (string)$p;
            }
            if ($hit === []) $missing[] = (string)$n['title_ru']; else $found[] = [(string)$n['title_ru'], array_slice($hit, 0, 2)];
        }
        $this->trace->step('mind', 'mind.system.synth@1', "{$model} в {$place}: есть " . count($found) . ', нет ' . count($missing));
        return ['found' => $found, 'missing' => $missing];
    }

    /** Модели уровнем ниже: [[модель, имя, повторяется]] (сеть — рестораны; город — рестораны, суд). */
    public function inner(string $model): array
    {
        return array_map(fn($r) => [(string)$r['sub'], (string)$r['title_ru'], (int)$r['many'] === 1],
            $this->mem->rows('SELECT c.sub, c.many, m.title_ru FROM rita_org_contains c JOIN rita_org_model m ON m.id = c.sub WHERE c.model = ? ORDER BY c.sub', [$model]));
    }

    /** Модели уровнем выше: [[модель, имя, применяется ли к роду места]]. */
    public function outer(string $model): array
    {
        return array_map(fn($r) => [(string)$r['model'], (string)$r['title_ru'], (int)$r['placed'] > 0],
            $this->mem->rows('SELECT c.model, m.title_ru, (SELECT COUNT(*) FROM rita_org_applies a WHERE a.model = c.model) AS placed FROM rita_org_contains c JOIN rita_org_model m ON m.id = c.model WHERE c.sub = ? ORDER BY c.model', [$model]));
    }

    /** Что система выше даёт системе ниже (down) или получает от неё (up). */
    public function links(string $model, string $sub, string $dir): array
    {
        return array_column($this->mem->rows('SELECT what_ru FROM rita_org_link WHERE model = ? AND sub = ? AND dir = ? ORDER BY ord', [$model, $sub, $dir]), 'what_ru');
    }

    /** Содержит ли модель другую (на один уровень). */
    public function contains(string $model, string $sub): bool { return (bool)$this->mem->value('SELECT 1 FROM rita_org_contains WHERE model = ? AND sub = ?', [$model, $sub]); }

    /** Запомнить связь уровней из рассказа («сеть даёт ресторанам продукты»): добавить к уже записанному. */
    public function learnLink(string $model, string $sub, string $dir, array $what, string $src): void
    {
        $ord = (int)$this->mem->value('SELECT COALESCE(MAX(ord), 0) FROM rita_org_link WHERE model = ? AND sub = ? AND dir = ?', [$model, $sub, $dir]);
        $have = $this->links($model, $sub, $dir);
        foreach ($what as $w) if (!in_array($w, $have, true)) $this->mem->exec('REPLACE INTO rita_org_link (model, sub, dir, ord, what_ru, source) VALUES (?,?,?,?,?,?)', [$model, $sub, $dir, ++$ord, $w, $src]);
        $this->mem->touch();
    }

    /**
     * Слой совместного назначения: ситуации, где обе вещи работают вместе (вещь или её род). → [{scene, frame, acts}]
     */
    public function together(string $a, string $b): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT * FROM rita_together ORDER BY id') as $sc) {
            $parts = array_column($this->mem->rows('SELECT concept FROM rita_together_part WHERE scene = ?', [$sc['id']]), 'concept');
            $has = fn(string $x) => array_filter($parts, fn($p) => $this->world->isa($x, (string)$p)) !== [];
            if (!$has($a) || !$has($b)) continue;
            $acts = array_column($this->mem->rows('SELECT act_ru FROM rita_together_act WHERE scene = ? ORDER BY ord', [$sc['id']]), 'act_ru');
            $this->trace->read("rita_together:{$sc['id']}");
            $out[] = ['scene' => (string)$sc['id'], 'frame' => (string)$sc['frame_ru'], 'acts' => $acts];
        }
        return $out;
    }

    /**
     * Ситуация совместного назначения из рассказа: «За партой ученик сидит на стуле и пишет ручкой в тетради» — вещи
     * (неодушевлённые группы с предлогом или в творительном) и их роли по предлогу и падежу (rita_order together.roles),
     * занятия — глаголы, кроме глаголов положения. Нужно не меньше двух вещей. → {scene, parts: [[понятие, роль]], acts} или null
     */
    public function learnTogether(array $sit, string $text, RitaWord $word, string $status, string $src): ?array
    {
        if ($sit['qmark'] === 'yes' || $sit['qword'] !== null) return null;
        $roles = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'together.roles' AND version = 1 ORDER BY n"), 'dir', 'key_name');
        $pose = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'together.pose_verbs' AND version = 1"), 'key_name');
        $all = [];
        foreach ($sit['nps'] as $n) { $all[] = $n; foreach ($n['attrs'] ?? [] as $a) $all[] = $a; }
        $parts = [];
        foreach ($all as $n) {
            if ($n['kind'] !== 'word' || !is_string($n['head'] ?? null)) continue;
            $lem = $word->lemma((string)$n['head']);
            $anim = (int)($lem['anim'] ?? (($this->mem->row('SELECT anim FROM rita_lex WHERE lemma = ? LIMIT 1', [(string)$n['head']]) ?? [])['anim'] ?? 0));
            if ($anim === 1) continue;   // люди и животные — не вещи ситуации
            $role = null;
            foreach ((array)$n['cases'] as $c) if (isset($roles[($n['prep'] ?? '') . '|' . $c])) { $role = $roles[($n['prep'] ?? '') . '|' . $c]; break; }
            if ($role === null) continue;
            $c = is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null ? (string)$n['concept']
                : ($this->world->findByName((string)$n['head'], []) ?? ($this->world->allByHead((string)$n['head'])[0] ?? null));
            if ($c === null) {
                $c = 'new:' . $n['head'];
                $this->world->newConcept($c, 'object', (string)$n['head'], '', $lem['gender'] ?? null, $status, $src);
                $word->learnSense((string)$n['head'], $c, 'object', $status, $src);
            }
            if (!in_array($c, array_column($parts, 0), true)) $parts[] = [$c, $role, (string)$n['head'], (array)$n['cases'], $n['prep'] ?? null];
        }
        if (count($parts) < 2) return null;
        $acts = [];
        foreach ($sit['verbs'] as $v) if (!in_array($v['lemma'], $pose, true) && !in_array($v['lemma'], $acts, true)) $acts[] = (string)$v['lemma'];
        // Орудие («чем») — значение слова по роли: «пишет ручкой» — ручка, которой пишут, а не мебельная.
        if ($acts !== []) foreach ($parts as $i => $p) if ($p[4] === null && in_array('ins', $p[3], true)) {
            $parts[$i][0] = $this->senseByRole($p[2], $acts[0], $word, true, $status, $src) ?? $p[0];
        }
        $scene = 'tog:' . substr(md5(implode('|', array_column($parts, 0))), 0, 10);
        $frame = rtrim(mb_strtolower(trim($text)), ' .!');
        $this->mem->exec('REPLACE INTO rita_together (id, frame_ru, source) VALUES (?,?,?)', [$scene, $frame, $src]);
        $this->mem->exec("DELETE FROM rita_together_part WHERE scene = ? AND source LIKE 'dialog:%'", [$scene]);
        $this->mem->exec("DELETE FROM rita_together_act WHERE scene = ? AND source LIKE 'dialog:%'", [$scene]);
        foreach ($parts as $p) $this->mem->exec('REPLACE INTO rita_together_part (scene, concept, role_ru, source) VALUES (?,?,?,?)', [$scene, $p[0], $p[1], $src]);
        foreach ($acts as $i => $a) $this->mem->exec('REPLACE INTO rita_together_act (scene, ord, act_ru, source) VALUES (?,?,?,?)', [$scene, $i + 1, $a, $src]);
        $this->mem->touch();
        $this->trace->step('mind', 'mind.together.learn@1', "{$scene}: " . count($parts) . ' вещей, занятия ' . implode(', ', $acts));
        return ['scene' => $scene, 'parts' => $parts, 'acts' => $acts];
    }

    /**
     * Значение слова по роли орудия в ситуации: «пишет ручкой» — из значений «ручки» то, что служит действию «писать».
     * Подходящего нет и разрешено учиться — новое значение «ручка, которой пишут» (new:<слово>__<глагол>) со связью
     * used_for. → понятие или null
     */
    public function senseByRole(string $head, string $verb, RitaWord $word, bool $learn = false, string $status = 'given', string $src = '', string $rel = 'used_for', bool $onlyAmbiguous = false): ?string
    {
        $acts = $this->world->actionsOfVerb($verb);
        $cands = array_values(array_unique(array_merge(array_map(fn($x) => (string)$x['concept'], array_filter($word->senses($head), fn($x) => ($x['class'] ?? '') === 'object')), $this->world->allByHead($head))));
        // Не орудие: довод нужен только многозначному слову и только среди значений без уточнений.
        if ($onlyAmbiguous) {
            $cands = array_values(array_filter($cands, fn($c) => ($k = $this->world->concept($c)) !== null && (string)($k['mods'] ?? '') === '' && (string)($k['tail'] ?? '') === ''));
            if (count($cands) < 2) return null;
        }
        // Не орудие, а то, над чем действуют («режет рыбу»): ещё и «с ним делают» (undergoes) — еду режут.
        $rels = $rel === 'used_for' && $onlyAmbiguous ? ['used_for', 'undergoes'] : [$rel];
        foreach ($cands as $c) {
            if ($this->world->concept($c) === null) continue;
            foreach ($rels as $rl) foreach ($this->world->relations($c, $rl) as $r) if (in_array($r['obj'], $acts, true)) { $this->trace->read("rita_relation:{$c}|{$rl}|{$r['obj']}"); return $c; }
        }
        // Род действия: «жарить» — способ «готовить еду»; общий корень «действие» доводом не служит.
        $up = [];
        foreach ($acts as $a) foreach ($this->world->relations($a, 'is_a') as $r) if ($r['obj'] !== 'act:action' && !in_array($r['obj'], $acts, true)) $up[] = (string)$r['obj'];
        if ($up !== []) foreach ($cands as $c) {
            if ($this->world->concept($c) === null) continue;
            foreach ($rels as $rl) foreach ($this->world->relations($c, $rl) as $r) if (in_array($r['obj'], $up, true)) { $this->trace->read("rita_relation:{$c}|{$rl}|{$r['obj']}"); return $c; }
        }
        if (!$learn || $cands === [] && $word->lemma($head) === null && $word->analyze($head) === []) return null;
        $id = 'new:' . $head . '__' . $verb;
        if ($this->world->concept($id) === null) {
            $this->world->newConcept($id, 'object', $head, '', $word->lemma($head)['gender'] ?? null, $status, $src);
            $word->learnSense($head, $id, 'object', $status, $src);
            $act = $acts[0] ?? null;
            if ($act === null) { $act = 'new:' . $verb; if ($this->world->concept($act) === null) $this->world->newConcept($act, 'action', $verb, '', null, $status, $src); }
            $this->world->learn($id, 'used_for', $act, $status, $src);
            // Орудие действия — инструмент (гипотеза по роли): «чем пишут?» найдёт и его.
            if ($this->world->concept('obj:tool') !== null) $this->world->learn($id, 'is_a', 'obj:tool', 'hypothesis', $src);
            $this->trace->step('mind', 'mind.sense.role@1', "«{$head}» — орудие «{$verb}»: новое значение {$id}");
        }
        return $id;
    }

    /**
     * Значение многозначного слова по признаку (слой признаков, D-185l): «шерстяная ткань» — ткань из шерсти, а не
     * живая; «жареная рыба» — рыба, которую жарят; «шершавый язык» — орган (признак вещи), «английский язык» — понятие.
     * Доводы по порядку: производное прилагательное (основа — существительное: связь значения с ним; глагол: значение
     * служит действию), затем сфера признака (rita_order feature.sphere_adj) против сферы значения (feature.sphere_root).
     * → понятие или null (довода нет — значение не меняется)
     */
    public function senseByFeature(string $head, array $mods, RitaWord $word): ?string
    {
        $cands = array_values(array_unique(array_merge(array_map(fn($x) => (string)$x['concept'], array_filter($word->senses($head), fn($x) => ($x['class'] ?? '') === 'object')), $this->world->allByHead($head))));
        $cands = array_values(array_filter($cands, fn($c) => ($k = $this->world->concept($c)) !== null && (string)($k['mods'] ?? '') === '' && (string)($k['tail'] ?? '') === ''));
        if (count($cands) < 2) return null;
        $order = fn(string $tbl) => $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n", [$tbl]);
        foreach ($mods as $adj) {
            $adj = (string)$adj;
            if (($base = $this->adjBase($adj, $word, $order('feature.adj_rule'))) !== null) {
                [$pos, $b] = $base;
                // Действительное причастие («плавающая») — вещь сама делает: умеет; страдательное («жареная») — с ней делают.
                $active = (bool)preg_match('/(щий|вший)$/u', $adj);
                if ($pos === 'VERB' && ($c = $this->senseByRole($head, $b, $word, false, 'given', '', $active ? 'can' : 'used_for', true)) !== null) {
                    $this->trace->step('mind', 'mind.sense.feature@1', "«{$adj} {$head}» — от «{$b}»: {$c}");
                    return $c;
                }
                if ($pos === 'NOUN') {
                    $nc = array_values(array_unique(array_merge(array_map(fn($x) => (string)$x['concept'], array_filter($word->senses($b), fn($x) => ($x['class'] ?? '') === 'object')), $this->world->allByHead($b))));
                    if ($nc !== []) foreach ($cands as $c) {
                        $hit = array_intersect($nc, array_keys($this->world->ancestors($c))) !== [];
                        foreach (['made_from', 'made_of', 'has_part', 'part_of', 'lives_in', 'eats', 'used_for'] as $rel) {
                            if ($hit) break;
                            $hit = array_intersect($nc, array_column($this->world->relations($c, $rel), 'obj')) !== [];
                        }
                        if ($hit) { $this->trace->step('mind', 'mind.sense.feature@1', "«{$adj} {$head}» — от «{$b}»: {$c}"); return $c; }
                    }
                }
            }
            $sphere = null;
            foreach ($order('feature.sphere_adj') as $r) if ($r['key_name'] === $adj) { $sphere = (string)$r['dir']; break; }
            if ($sphere === null) continue;
            $roots = $order('feature.sphere_root');
            $fit = array_values(array_filter($cands, fn($c) => in_array($sphere, $this->spheresOf($c, $roots), true)));
            // Подошли несколько — то, где признак в самой узкой сфере: «сложное предложение» — речи, а не рынка
            // (у рыночного — ещё и общество).
            if (count($fit) > 1) {
                $n = array_map(fn($c) => count($this->spheresOf($c, $roots)), $fit);
                $min = array_keys($n, min($n));
                if (count($min) === 1) $fit = [$fit[$min[0]]];
            }
            if (count($fit) === 1) { $this->trace->step('mind', 'mind.sense.feature@1', "«{$adj}» — признак сферы {$sphere}: {$fit[0]}"); return $fit[0]; }
        }
        return null;
    }

    /** Основа производного прилагательного: «шерстяной» → [NOUN, шерсть]; «жареный» → [VERB, жарить]. Основа — из словаря. */
    private function adjBase(string $adj, RitaWord $word, array $rules): ?array
    {
        foreach ($rules as $r) {
            $suf = (string)$r['key_name'];
            if (!str_ends_with($adj, $suf) || mb_strlen($adj) - mb_strlen($suf) < 2) continue;
            [$pos, $ends] = explode(':', (string)$r['dir'], 2);
            $stem = mb_substr($adj, 0, mb_strlen($adj) - mb_strlen($suf));
            foreach (explode('|', $ends) as $end) {
                $b = $stem . $end;
                foreach ($word->analyze($b) as $a) if ($a['lemma'] === $b && $a['pos'] === $pos) return [$pos, $b];
            }
        }
        return null;
    }

    /** Сферы понятия — все корни картины мира на пути вверх по роду и части: язык-орган — живое и вещь природы. */
    private function spheresOf(string $c, array $roots): array
    {
        $map = array_column($roots, 'dir', 'key_name');
        $out = [];
        $seen = [$c => true];
        $queue = [$c];
        for ($i = 0; $queue !== [] && $i < 80; $i++) {
            $cur = array_shift($queue);
            if (isset($map[$cur])) $out[(string)$map[$cur]] = true;
            foreach ($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel IN ('is_a', 'part_of') ORDER BY rel, n", [$cur]) as $r) {
                if (!isset($seen[$r['obj']])) { $seen[$r['obj']] = true; $queue[] = (string)$r['obj']; }
            }
        }
        return array_keys($out);
    }

    /** Подчинение: начальник роли и подчинённые начальника. */
    public function bossOf(string $model, string $role): ?string { $b = $this->mem->value('SELECT boss FROM rita_org_report WHERE model = ? AND role = ?', [$model, $role]); return $b === null ? null : (string)$b; }
    public function subordinates(string $model, string $boss): array { return array_column($this->mem->rows('SELECT role FROM rita_org_report WHERE model = ? AND boss = ? ORDER BY role', [$model, $boss]), 'role'); }

    /** Роль модели по слову: «кассир», «сборщиками» → роль, чьё имя начинается этим словом. → [модель, роль] или null */
    public function roleByWord(array $lemmas, ?string $model = null): ?array
    {
        $rows = $model !== null ? $this->mem->rows('SELECT model, role, title_ru FROM rita_org_role WHERE model = ? ORDER BY ord', [$model]) : $this->mem->rows('SELECT model, role, title_ru FROM rita_org_role ORDER BY ord');
        // Роль, чьё первое слово названо; из нескольких («сборщик …») — та, у которой совпало больше слов названия
        // («сборщика котлеты» — сборщик котлеты, а не низа булочки).
        $best = null;
        foreach ($rows as $r) {
            $w = explode(' ', mb_strtolower((string)$r['title_ru']));
            if (!in_array($w[0], $lemmas, true)) continue;
            $score = count(array_intersect(array_slice($w, 1), $lemmas));
            if ($best === null || $score > $best[0]) $best = [$score, [(string)$r['model'], (string)$r['role']]];
        }
        if ($best !== null) return $best[1];
        return $model !== null ? $this->roleByWord($lemmas) : null;
    }

    /** Поток словами: «кассир принимает заказ → сборщик котлеты кладёт котлету → …». */
    public function flowText(string $model, array $steps): string
    {
        $title = array_column($this->mem->rows('SELECT role, title_ru FROM rita_org_role WHERE model = ?', [$model]), 'title_ru', 'role');
        return implode(' → ', array_map(fn($s) => ($title[$s['role']] ?? $s['role']) . ' ' . $s['action_ru'], $steps));
    }
}
