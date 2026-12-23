<?php
declare(strict_types=1);

/**
 * Декодер смысла в базу знаний (Rita/docs/78-KNOWLEDGE-SORT.md, D-393p). Слово владельца: предложение — сжатая
 * абстракция; развернуть её в сущности и связи и разложить по местам — кто, что произошло и когда, что стало известно,
 * как к этому пришли, к какой области и к какому смыслу это относится.
 *
 * Вход — факты базы смысла (RitaGist::read: деятель, действие, объекты, место, цель) и разбор предложений. Ступени:
 *   1. время предложения — запись времени → годы общей шкалы (RitaTime);
 *   2. поправка ролей — слова записи времени не участники; слитые имена разделяются; имя при слове-звании («царь
 *      Гиерон») — имя этого участника; главное слово, потерянное перед зависимым («закон … силы»), возвращается;
 *   3. сущности — вид (лицо, место, идея…), охват (названная, участник источника, понятие), имена;
 *   4. вид каждого факта — событие, свойство (связка) или утверждение (общее знание, содержание понимания);
 *   5. события — роли, время, режим (было, задумано, увидено); свойства и связи из событий;
 *   6. путь к знанию — цепочки соседних событий одного участника (увидел → понял → открыл);
 *   7. шкала времени — порядок событий, время без даты из лет жизни; контексты (где, когда, о ком);
 *   8. сортировка — смысл (биография, наблюдение, открытие, знание) и предметная область.
 * Правила всех ступеней — строки rita_know_rule и rita_order (Rita/kb/99-know.sql); здесь только порядок работы.
 * Весов нет: правило подошло или нет; у каждой строки знания записано правило, которое её создало. Всё записанное —
 * временная память (status = session, П-246): в постоянную переносит супервизор.
 */
final class RitaKnow
{
    private const TABLES = ['rita_know_event', 'rita_know_role', 'rita_know_statement', 'rita_know_link', 'rita_know_sort', 'rita_know_context', 'rita_know_unsorted', 'rita_know_prop', 'rita_know_name'];
    private const WHERE = ['place', 'dir', 'from', 'path'];

    private ?array $rules = null;
    private array $orders = [];
    /** Состояние одного прогона. */
    private string $work = '';
    private array $ents = [];     // ссылка факта → идентификатор сущности
    private array $alias = [];    // ссылка факта → ссылка названного участника («царь» → «Гиерон»)
    private array $roleset = [];  // ссылка → роли, в которых встречалась
    private array $labels = [];   // ссылка → название (составная идея)
    private array $forced = [];   // ссылка → вид, заданный правилом события
    private array $idea = [];     // ссылка → {head, of, mods}: составная идея
    private array $named = [];    // главное слово → ссылка-имя: части составного имени, имя, прочитанное понятием

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaGist $gist, private RitaTime $time) {}

    /**
     * После чтения текста в базу смысла — разложить его по базе знаний, если слой включён (guard:know). Ошибка
     * сортировки чтение не останавливает: источник записывается в неразложенное целиком и ждёт разбора.
     */
    public static function after(RitaMemory $mem, RitaWorld $world, RitaGist $gist, array $read, string $title = '', string $kind = 'text', ?callable $then = null): ?array
    {
        if ((string)$mem->value("SELECT dir FROM rita_order WHERE tbl = 'guard' AND key_name = 'know' AND version = 1") !== 'on') return null;
        // $then — следующая ступень после раскладки (вывод и сверка — зона рассуждения, её зовёт ядро).
        try { $r = (new self($mem, $world, $gist, new RitaTime($mem)))->sort($read, $title, $kind); if ($then !== null) $then($r); return $r; }
        catch (Throwable $e) {
            try { $mem->exec('REPLACE INTO rita_know_unsorted (source, n, why, text) VALUES (?, ?, ?, ?)', [(string)($read['work'] ?? ''), -1, 'error', mb_substr($e->getMessage(), 0, 300)]); } catch (Throwable) { }
            return null;
        }
    }

    /* ───────── Правила ───────── */

    /** Правила ступени: [{id, cond: {ключ: [значения]}, make: {ключ: значение}}] по порядку. */
    private function rules(string $stage): array
    {
        if ($this->rules === null) {
            $this->rules = [];
            $pairs = function (string $s): array {
                $o = [];
                foreach (array_filter(array_map('trim', explode(';', $s)), fn($p) => $p !== '') as $p) { [$k, $v] = array_pad(explode('=', $p, 2), 2, ''); $o[trim($k)] = trim($v); }
                return $o;
            };
            foreach ($this->mem->rows('SELECT * FROM rita_know_rule WHERE active = 1 ORDER BY stage, n') as $r)
                $this->rules[(string)$r['stage']][] = ['id' => (string)$r['id'], 'cond' => array_map(fn($v) => explode('|', $v), $pairs((string)$r['cond'])), 'make' => $pairs((string)$r['make'])];
        }
        return $this->rules[$stage] ?? [];
    }

    /** Подошло ли условие: у предмета по каждому ключу условия есть хотя бы одно из значений. */
    private function fits(array $cond, array $subject): bool
    {
        foreach ($cond as $k => $vals) if (array_intersect($vals, (array)($subject[$k] ?? [])) === []) return false;
        return true;
    }

    /** Первое подошедшее правило ступени. */
    private function first(string $stage, array $subject): ?array
    {
        foreach ($this->rules($stage) as $r) if ($this->fits($r['cond'], $subject)) return $r;
        return null;
    }

    /** Все подошедшие правила ступени. */
    private function all(string $stage, array $subject): array
    {
        return array_values(array_filter($this->rules($stage), fn($r) => $this->fits($r['cond'], $subject)));
    }

    private function order(string $tbl): array
    {
        return $this->orders[$tbl] ??= array_column($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]), 'dir', 'key_name');
    }

    /* ───────── Сортировка одного источника ───────── */

    /**
     * Разложить прочитанное по базе знаний. $read — итог RitaGist::read (work, hero, facts с номером предложения k,
     * parsed — разбор предложений). → сводка: {source, entities, events, statements, props, links, unsorted, domain}.
     */
    public function sort(array $read, string $title = '', string $kind = 'text'): array
    {
        $this->work = $work = (string)$read['work'];
        $this->ents = $this->alias = $this->roleset = $this->labels = $this->forced = $this->idea = $this->named = [];
        // Время первого чтения источника — с долями секунды: по нему идёт порядок «что прочитано раньше»; повторная
        // раскладка того же источника время не меняет.
        $firstAt = (string)($this->mem->value('SELECT at FROM rita_know_source WHERE id = ?', [$work]) ?: date('Y-m-d\\TH:i:s') . sprintf('.%06d', (int)(fmod(microtime(true), 1) * 1e6)));
        foreach (self::TABLES as $t) $this->mem->exec("DELETE FROM {$t} WHERE source = ?", [$work]);
        $this->mem->exec('DELETE FROM rita_know_entity WHERE source = ? AND scope = ?', [$work, 'instance']);
        $parsed = (array)($read['parsed'] ?? []);
        $facts = [];
        foreach ((array)$read['facts'] as $f) $facts[(int)$f['n']] = $f;
        ksort($facts);

        // 1. Время предложений (все записи времени по порядку в предложении: «родился в 1629 году и умер в 1695 году»).
        $times = [];
        foreach ($parsed as $k => $s) if (($ts = $this->timesIn((string)($s['text'] ?? ''))) !== []) $times[$k] = $ts;

        // 2. Поправка ролей.
        $facts = $this->repair($facts, $parsed, $times);
        foreach ($facts as $f) {
            if ($f['agent'] !== '') $this->roleset[$f['agent']]['agent'] = true;
            foreach ($f['patient'] as $p) $this->roleset[$p]['patient'] = true;
            foreach ($f['place'] as $p) $this->roleset[(string)$p['ref']][(string)($p['role'] ?? 'place')] = true;
        }

        // 4. Вид факта: событие, свойство или утверждение.
        $content = array_keys($this->order('know.content'));
        $holders = [];
        foreach ($this->rules('stmt') as $r) foreach ($r['cond']['inside'] ?? [] as $c) $holders[$c] = true;
        $class = []; $ruleOf = []; $holder = []; $stmt = [];
        foreach ($facts as $n => $f) {
            $r = $this->eventRule($f);
            $class[$n] = (string)($r['make']['class'] ?? 'action'); $ruleOf[$n] = (string)($r['id'] ?? '');
            if (isset($r['make']['patient_kind'])) foreach ($f['patient'] as $p) $this->forced[$p] = $r['make']['patient_kind'];
        }
        foreach ($facts as $n => $f) {
            // Содержание: предыдущий факт того же предложения — наблюдение, понимание или речь без объекта, между ними союз содержания.
            $prev = $facts[$n - 1] ?? null;
            if ($prev !== null && $prev['k'] === $f['k'] && isset($holders[$class[$n - 1]]) && $prev['patient'] === [] && !isset($holder[$n - 1])
                && preg_match('/,\s*(' . implode('|', array_map('preg_quote', $content)) . ')\s/u', mb_strtolower((string)($parsed[$f['k']]['text'] ?? '')))) $holder[$n] = $n - 1;
            $tense = str_starts_with((string)$f['gram'], 'past') ? 'past' : ($f['gram'] === 'inf' ? 'inf' : 'pres');
            if ($class[$n] === 'being') continue;
            $who = $f['agent'] !== '' && $this->kindOf($f['agent'])[0] === 'person' ? 'person' : 'other';
            $r = $this->first('stmt', ['tense' => [$tense], 'inside' => isset($holder[$n]) ? [$class[$holder[$n]]] : [], 'agent' => [$who], 'under' => []]);
            if ($r !== null && $f['agent'] !== '') $stmt[$n] = $r;
        }

        $this->writeBack($read, $facts, $class, $times);

        // 5. События, свойства, утверждения.
        $rows = array_column($this->gist->facts($work), null, 'n');
        $events = []; $summary = ['source' => $work, 'entities' => 0, 'events' => 0, 'statements' => 0, 'props' => 0, 'links' => 0, 'unsorted' => 0];
        $stmtId = fn(int $n) => "ks:{$work}:{$n}"; $evId = fn(int $n) => "kv:{$work}:{$n}";
        foreach ($facts as $n => $f) {
            $text = isset($rows[$n]) ? $this->gist->factText($this->patched($rows[$n], $f), $rows) : '';
            if ($f['agent'] === '' && $f['patient'] === [] && $f['place'] === []) { $this->unsorted($n, 'empty', $text); continue; }
            if (isset($stmt[$n])) {
                $h = $holder[$n] ?? null;
                $obj = $f['patient'][0] ?? (string)($f['place'][0]['ref'] ?? '');
                $this->mem->exec('REPLACE INTO rita_know_statement (id, source, n, kind, subj, act, obj, neg, holder, origin, text, rule) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [$stmtId($n), $work, $n, $stmt[$n]['make']['kind'], $this->concept($f['agent']), (string)$f['act'], $obj === '' ? '' : $this->concept($obj), (int)$f['neg'],
                     $h !== null && $facts[$h]['agent'] !== '' ? $this->entity($facts[$h]['agent']) : '', $h !== null ? $evId($h) : '', $text, $stmt[$n]['id']]);
                if ($h !== null) $this->link($evId($h), 'content', $stmtId($n), $stmt[$n]['id']);
                continue;
            }
            $agent = $f['agent'] !== '' ? $this->entity($f['agent']) : '';
            if ($class[$n] === 'being') {
                $comp = '';
                foreach ($f['place'] as $p) if (($p['prep'] ?? null) === null && !in_array($p['role'] ?? '', self::WHERE, true)) { $comp = (string)$p['ref']; break; }
                if ($comp === '') $comp = (string)($f['patient'][0] ?? '');
                $mods = $comp !== '' ? (array)($f['detail']['mods'][$comp] ?? []) : (array)($f['detail']['pred'] ?? []);
                if ($agent === '' || ($comp === '' && $mods === [])) { $this->unsorted($n, 'being_empty', $text); continue; }
                foreach ($this->all('prop', ['class' => ['being']]) as $r) {
                    $vals = match ($r['make']['value'] ?? '') { 'comp' => $comp !== '' ? [$this->concept($comp)] : [], 'mod' => $mods, default => [] };
                    foreach ($vals as $v) $this->prop($agent, $r['make']['attr'], (string)$v, '', null, null, $n, $r['id']);
                }
                $this->sortItem($agent, 'facet', (string)($this->first('facet', ['class' => ['being'], 'stmt' => []])['make']['facet'] ?? ''), '', 'facet');
                continue;
            }
            $t = is_array($f['time'] ?? null) ? $f['time'] : null;
            $mode = isset($holder[$n]) ? 'seen' : ($f['goal_of'] !== null ? 'intent' : 'fact');
            $roles = [];
            foreach ($f['patient'] as $p) $roles[] = ['patient', $this->entity($p), ''];
            foreach ($f['place'] as $p) $roles[] = [(string)($p['role'] ?? 'place'), $this->entity((string)$p['ref']), (string)($p['prep'] ?? '')];
            $cnt = [];
            foreach ($roles as [$role, $e, $prep]) $this->mem->exec('REPLACE INTO rita_know_role (event, role, n, entity, prep, source) VALUES (?, ?, ?, ?, ?, ?)', [$evId($n), $role, $cnt[$role] = ($cnt[$role] ?? 0) + 1, $e, $prep, $work]);
            $events[$n] = ['id' => $evId($n), 'n' => $n, 'ep' => (int)$f['ep'], 'class' => $class[$n], 'act' => (string)$f['act'], 'agent' => $agent, 'mode' => $mode, 'neg' => (int)$f['neg'], 'text' => $text,
                'rule' => $ruleOf[$n], 'time' => $t, 'by' => $t !== null ? 'text' : '', 'roles' => $roles, 'codes' => array_merge($f['patient'], array_column($f['place'], 'ref'))];
            if (isset($holder[$n])) $this->link($evId($holder[$n]), 'content', $evId($n), 'content.seen');
            if ($f['goal_of'] !== null && isset($facts[(int)$f['goal_of']])) $this->link($evId((int)$f['goal_of']), 'goal', $evId($n), 'goal.of');
            // Свойства и связи из события.
            $roleEnt = fn(string $role) => $role === 'agent' ? $agent : (string)(array_values(array_filter($roles, fn($x) => $x[0] === $role))[0][1] ?? '');
            foreach ($this->all('prop', ['class' => [$class[$n]]]) as $r) {
                $of = $roleEnt($r['make']['of'] ?? 'agent');
                if ($of === '') continue;
                if (!empty($r['make']['time']) && $t !== null) $this->prop($of, $r['make']['attr'], (string)$t['from'], '', $t['from'], $t['to'], $n, $r['id']);
                if (($r['make']['value'] ?? '') === 'place') foreach ($roles as [$role, $e]) if (in_array($role, self::WHERE, true)) { $this->prop($of, $r['make']['attr'], $this->label($e), $e, null, null, $n, $r['id']); break; }
            }
            foreach ($this->all('link', ['class' => [$class[$n]]]) as $r) {
                [$a, $b] = [$roleEnt($r['make']['a'] ?? 'agent'), $roleEnt($r['make']['b'] ?? 'patient')];
                if ($a !== '' && $b !== '') $this->link($a, $r['make']['rel'], $b, $r['id']);
            }
        }

        foreach ((array)($read['links'] ?? []) as $link) {
            $from = $evId((int)($link['from'] ?? -1));
            $to = $evId((int)($link['to'] ?? -1));
            if (isset($events[(int)($link['from'] ?? -1)], $events[(int)($link['to'] ?? -1)])) {
                $this->link($from, (string)($link['rel'] ?? 'related'), $to, (string)($link['proof'] ?? 'gist.link'));
            }
        }

        // 6. Путь к знанию: соседние события одного участника (деятель или тот, кому поручено).
        $real = array_filter($events, fn($e) => $e['mode'] === 'fact');
        foreach ($real as $n => $e) {
            if ($e['agent'] === '') continue;
            $prev = null;
            foreach ($real as $m => $p) { if ($m >= $n) break; if ($p['agent'] === $e['agent'] || in_array(['recipient', $e['agent'], ''], array_map(fn($x) => [$x[0], $x[1], ''], $p['roles']), true)) $prev = $p; }
            if ($prev === null) continue;
            if ($prev['agent'] === $e['agent']) $this->link($prev['id'], 'next', $e['id'], 'next.agent');
            foreach ($this->all('chain', ['from' => [$prev['class']], 'to' => [$e['class']]]) as $r) {
                $this->link($prev['id'], $r['make']['rel'], $e['id'], $r['id']);
                // Понятое и есть содержание открытия: идея гласит утверждение.
                if (($r['make']['bind'] ?? '') === 'states') {
                    $ideaEnt = (string)(array_values(array_filter($e['roles'], fn($x) => $x[0] === 'patient'))[0][1] ?? '');
                    foreach ($this->mem->rows("SELECT b FROM rita_know_link WHERE source = ? AND a = ? AND rel = 'content' AND b LIKE 'ks:%'", [$work, $prev['id']]) as $c) {
                        if ($ideaEnt === '') continue;
                        $this->link($ideaEnt, 'states', (string)$c['b'], $r['id']);
                        $law = $this->first('stmt', ['tense' => [], 'inside' => [], 'agent' => [], 'under' => [(string)($this->mem->value('SELECT code FROM rita_know_entity WHERE id = ?', [$ideaEnt]) ?: '')]]);
                        if ($law !== null) $this->mem->exec('UPDATE rita_know_statement SET kind = ?, rule = ? WHERE id = ?', [$law['make']['kind'], $law['id'], (string)$c['b']]);
                    }
                }
            }
        }

        // Утверждение прямо перед открытием того же участника — содержание открытия, даже если «понял» не сказано
        // или не прочитано («изучал движение планет и понял, что планеты движутся по эллипсам» → закон).
        foreach ($this->rules('chain') as $r) {
            if (($r['cond']['from'][0] ?? '') !== 'statement') continue;
            $prevN = -1;
            foreach ($real as $n => $e) {
                $ideaEnt = (string)(array_values(array_filter($e['roles'], fn($x) => $x[0] === 'patient'))[0][1] ?? '');
                if (in_array($e['class'], $r['cond']['to'] ?? [], true) && $ideaEnt !== '' && $this->mem->value("SELECT 1 FROM rita_know_link WHERE source = ? AND a = ? AND rel = 'states'", [$work, $ideaEnt]) === null) {
                    foreach ($this->mem->rows("SELECT id, holder FROM rita_know_statement WHERE source = ? AND n > ? AND n < ? AND (holder = '' OR holder = ?) ORDER BY n", [$work, $prevN, $n, $e['agent']]) as $st) {
                        $this->link($ideaEnt, 'states', (string)$st['id'], $r['id']);
                        $law = $this->first('stmt', ['tense' => [], 'inside' => [], 'agent' => [], 'under' => [(string)($this->mem->value('SELECT code FROM rita_know_entity WHERE id = ?', [$ideaEnt]) ?: '')]]);
                        $this->mem->exec('UPDATE rita_know_statement SET holder = ?, kind = ?, rule = ? WHERE id = ?', [$e['agent'], $law['make']['kind'] ?? 'claim', $r['id'], (string)$st['id']]);
                    }
                }
                $prevN = $n;
            }
        }

        // 7. Шкала времени: время без даты — из лет жизни деятеля; порядок; контексты.
        foreach ($events as $n => &$e) {
            if ($e['time'] !== null || $e['agent'] === '' || $e['mode'] !== 'fact') continue;
            foreach ($this->rules('time') as $r) {
                $have = array_column($this->mem->rows('SELECT attr, y_from FROM rita_know_prop WHERE entity = ? AND y_from IS NOT NULL', [$e['agent']]), 'y_from', 'attr');
                $need = explode(',', (string)($r['cond']['has'][0] ?? ''));
                if (array_diff($need, array_keys($have)) !== []) continue;
                $ys = array_map(fn($a) => (int)$have[$a], $need);
                $e['time'] = ['from' => min($ys), 'to' => max($ys), 'when' => '']; $e['by'] = (string)$r['make']['by'];
                break;
            }
        }
        unset($e);
        $carry = null; $keys = [];
        foreach ($events as $n => $e) { if ($e['time'] !== null && $e['by'] === 'text') $carry = (int)$e['time']['from']; $keys[$n] = [$e['time'] !== null ? (int)$e['time']['from'] : $carry, $n]; }
        $firstYear = null;
        foreach ($keys as $k) if ($k[0] !== null) { $firstYear = $k[0]; break; }
        foreach ($keys as &$k) $k[0] ??= $firstYear ?? 0;
        unset($k);
        uasort($keys, fn($a, $b) => $a <=> $b);
        $ord = array_flip(array_keys($keys));
        $ctx = null; $cn = 0;
        foreach ($events as $n => $e) {
            $place = (string)(array_values(array_filter($e['roles'], fn($x) => $x[0] === 'place'))[0][1] ?? '');
            $own = $e['by'] === 'text' ? $e['time'] : null;
            $key = [$e['ep'], $place, $own['from'] ?? null];
            if ($ctx === null || $ctx['key'] !== $key) {
                $ctx = ['key' => $key, 'id' => "kc:{$work}:" . $cn];
                $this->mem->exec('REPLACE INTO rita_know_context (id, source, n, ep, place, y_from, y_to, when_ru, about) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', [$ctx['id'], $work, $cn++, $e['ep'], $place, $own['from'] ?? null, $own['to'] ?? null, (string)($own['when'] ?? ''), $e['agent']]);
            }
            $this->mem->exec('REPLACE INTO rita_know_event (id, source, n, context, class, act, agent, y_from, y_to, when_ru, time_by, ord, mode, neg, text, rule) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$e['id'], $work, $n, $ctx['id'], $e['class'], $e['act'], $e['agent'], $e['time']['from'] ?? null, $e['time']['to'] ?? null, (string)($e['time']['when'] ?? ''), $e['by'], $ord[$n], $e['mode'], $e['neg'], $e['text'], $e['rule']]);
        }

        // 8. Сортировка по смыслу и предметной области.
        $domain = $this->sortAll($events);
        $hero = (string)($read['hero'] ?? '');
        $count = fn(string $t) => (int)$this->mem->value("SELECT COUNT(*) FROM {$t} WHERE source = ?", [$work]);
        $summary = ['source' => $work, 'entities' => count(array_unique($this->ents)), 'events' => count($events), 'statements' => $count('rita_know_statement'), 'props' => $count('rita_know_prop'),
            'links' => $count('rita_know_link'), 'unsorted' => $count('rita_know_unsorted'), 'domain' => $domain, 'hero' => $hero !== '' ? $this->entity($hero) : ''];
        $this->mem->exec('REPLACE INTO rita_know_source (id, title, kind, author, hero, domain, facts, sorted, at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$work, $title, $kind, '', $summary['hero'], $domain, count($facts), count($facts) - $summary['unsorted'], $firstAt]);
        return $summary;
    }

    /** Правило вида события по коду действия и глаголу. */
    private function eventRule(array $f): ?array
    {
        return $this->first('event', ['act' => array_unique([(string)$f['act'], 'verb:' . (string)($f['lemma'] ?? '')])]);
    }

    /* ───────── Ступень 1: время ───────── */

    /** Все непересекающиеся записи времени в предложении по порядку появления → list<{from, to, when, raw}>. */
    private function timesIn(string $text): array
    {
        $low = mb_strtolower($text);
        $hits = [];
        foreach ($this->order('know.time_find') as $pattern) {
            if (!preg_match_all('/(?<![\p{L}\p{N}])' . $pattern . '/iu', $low, $mm, PREG_OFFSET_CAPTURE)) continue;
            foreach ($mm[0] as [$rawMatch, $off]) {
                $end = $off + strlen($rawMatch);
                $overlap = false;
                foreach ($hits as $h) if ($off < $h['end'] && $end > $h['off']) { $overlap = true; break; }
                if ($overlap) continue;
                $when = trim($rawMatch);
                foreach ($this->order('know.time_norm') as $from => $to) $when = (string)preg_replace('/' . $from . '/iu', $to, $when);
                if (($p = $this->time->parse($when)) !== null) $hits[] = ['off' => $off, 'end' => $end, 't' => ['from' => (int)$p['from'], 'to' => (int)$p['to'], 'when' => $when, 'raw' => trim($rawMatch)]];
            }
        }
        usort($hits, fn($a, $b) => $a['off'] <=> $b['off']);
        return array_column($hits, 't');
    }

    /* ───────── Ступень 2: поправка ролей ───────── */

    private function repair(array $facts, array $parsed, array $times): array
    {
        $timeWords = $this->order('know.time_word');
        $single = [];
        foreach ($facts as $f) foreach ([$f['agent'], ...$f['patient'], ...array_column($f['place'], 'ref')] as $c) if (str_starts_with((string)$c, 'name:') && !str_contains((string)$c, ' ')) $single[(string)$c] = true;
        $timed = [];
        $cap = fn(?array $w) => $w !== null && preg_match('/^\p{Lu}\p{Ll}/u', (string)$w['word']) === 1;
        $title = fn(string $l) => mb_convert_case($l, MB_CASE_TITLE);
        // Составное имя: два слова с большой буквы подряд в одном падеже, одно из них — имя («Исаак Ньютон»).
        foreach ($parsed as $s) {
            $words = array_values((array)($s['words'] ?? []));
            $isName = [];
            foreach ((array)($s['entities'] ?? []) as $e) if (($e['how'] ?? '') === 'name') foreach (explode(' ', mb_strtolower((string)$e['head'])) as $x) $isName[$x] = true;
            foreach ($words as $i => $a) {
                $b = $words[$i + 1] ?? null;
                if ($b === null || !$cap($a) || !$cap($b) || (int)$b['i'] !== (int)$a['i'] + 1) continue;
                [$la, $lb] = [mb_strtolower((string)($a['lemma'] ?: $a['word'])), mb_strtolower((string)($b['lemma'] ?: $b['word']))];
                if (!isset($isName[$la]) && !isset($isName[$lb])) continue;
                // Первое слово предложения с большой буквы — не имя, если не прочитано именем («Так Архимед», «Царь Гиерон»).
                // (слово вне словаря в начале предложения — имя: «Галилео Галилей»).
                if ((int)$a['i'] === 0 && !isset($isName[$la]) && (string)($a['lemma'] ?? '') !== '') continue;
                [$ca, $cb] = [(array)($a['feats']['case'] ?? []), (array)($b['feats']['case'] ?? [])];
                // Фамилия по окончанию (правило ступени surname) после имени в именительном падеже — именительный,
                // что бы ни прочитал словарь («Павлов» — не «Павлов» от «Павел»).
                $surname = in_array('nom', $ca, true) && $this->first('surname', ['end' => array_map(fn($k) => mb_substr(mb_strtolower((string)$b['word']), -$k), [2, 3, 4])]) !== null;
                if (!$surname && $ca !== [] && $cb !== [] && array_intersect($ca, $cb) === []) continue;
                // Имя до сказуемого и без предлога — подлежащее: оно записано в начальной форме, берётся как написано
                // (имя вне словаря разбор может прочитать косвенным падежом: «Галилей»).
                $verbAt = null;
                foreach ($words as $x) if (($x['pos'] ?? '') === 'VERB') { $verbAt = (int)$x['i']; break; }
                $subject = $surname || ($verbAt !== null && (int)$a['i'] < $verbAt && (($words[$i - 1]['pos'] ?? '') !== 'PREP'));
                $full = 'name:' . ($subject ? $a['word'] . ' ' . $b['word'] : $title($la) . ' ' . $title($lb));
                // Ключи: каждая часть (лемма и как написано) и всё имя леммами — так его мог прочитать кодер («Иван Павел»).
                foreach ([$la, $lb, mb_strtolower((string)$a['word']), mb_strtolower((string)$b['word']), $la . ' ' . $lb] as $key) $this->named[$key] = $full;
            }
        }
        // Имя, прочитанное понятием («Ньютон» — единица силы): слово с большой буквы не в начале предложения при
        // действии, которое совершает только лицо (правило ступени person).
        foreach ($facts as $f) {
            $c = (string)$f['agent'];
            if ($c === '' || str_starts_with($c, 'name:') || isset($this->named[$this->headOf($c)])) continue;
            $w = $this->wordAt(array_values((array)($parsed[(int)$f['k']]['words'] ?? [])), $this->headOf($c));
            if ($cap($w) && (int)$w['i'] > 0 && $this->first('person', ['class' => [(string)($this->eventRule($f)['make']['class'] ?? '')]]) !== null) $this->named[$this->headOf($c)] = 'name:' . $title($this->headOf($c));
        }
        $lastNamed = null;
        foreach ($facts as $n => &$f) {
            $k = (int)$f['k']; $s = (array)($parsed[$k] ?? []);
            $words = array_values((array)($s['words'] ?? []));
            $f['time'] = null;
            // Ссылка → имя: часть составного имени; понятие — только там, где слово написано с большой буквы.
            $canon = function (string $c) use ($words, $cap): string {
                $to = $this->named[$this->headOf($c)] ?? null;
                if ($c === '' || $to === null || $c === $to) return $c;
                // Слова в предложении нет — участник назван указанием («он»): это то же лицо.
                $w = $this->wordAt($words, $this->headOf($c));
                return str_starts_with($c, 'name:') || $w === null || $cap($w) ? $to : $c;
            };
            $f['agent'] = $canon((string)$f['agent']);
            $f['patient'] = array_values(array_unique(array_map(fn($p) => $canon((string)$p), $f['patient'])));
            foreach ($f['place'] as &$pl) $pl['ref'] = $canon((string)$pl['ref']);
            unset($pl);
            // Место с большой буквы, прочитанное понятием не-местом («в Германии» — химический элемент), при событии,
            // где место — имя собственное (правило ступени place): это имя места, как написано.
            if ($this->first('place', ['class' => [(string)($this->eventRule($f)['make']['class'] ?? '')]]) !== null) {
                foreach ($f['place'] as &$pl) {
                    $c = (string)$pl['ref'];
                    if (($pl['prep'] ?? null) === null || !in_array($pl['role'] ?? 'place', self::WHERE, true) || str_starts_with($c, 'name:') || $this->world->concept($c) === null) continue;
                    $w = $this->wordAt($words, $this->headOf($c));
                    if ($cap($w) && (int)$w['i'] > 0 && $this->kindOf($c)[0] !== 'place') { $pl['ref'] = 'name:' . $w['word']; $pl['role'] = 'place'; }
                }
                unset($pl);
            }
            // Названное лицо стоит перед сказуемым, а деятелем прочитано слово после него: деятель — лицо, слово — объект.
            if ($f['agent'] !== '' && !str_starts_with($f['agent'], 'name:') && isset($f['wi']) && ($aw = $this->wordAt($words, $this->headOf($f['agent']))) !== null && (int)$aw['i'] > (int)$f['wi']) {
                foreach ($words as $w) {
                    $to = $this->named[mb_strtolower((string)($w['lemma'] ?: $w['word']))] ?? null;
                    if ($to === null || !$cap($w) || (int)$w['i'] >= (int)$f['wi'] || in_array($to, $f['patient'], true)) continue;
                    array_unshift($f['patient'], $f['agent']); $f['agent'] = $to; $f['how'] = 'named';
                    break;
                }
            }
            // Деятель пуст или не лицо при действии лица, а названное лицо прочитано объектом перед сказуемым: деятель — оно.
            $needsPerson = $this->first('person', ['class' => [(string)($this->eventRule($f)['make']['class'] ?? '')]]) !== null;
            if (isset($f['wi']) && ($f['agent'] === '' || ($needsPerson && !str_starts_with($f['agent'], 'name:') && $this->kindOf($f['agent'])[0] !== 'person'))) {
                foreach ($f['patient'] as $i => $p) {
                    if (!str_starts_with((string)$p, 'name:') || ($w = $this->wordAt($words, $this->headOf((string)$p))) === null || (int)$w['i'] >= (int)$f['wi']) continue;
                    $f['agent'] = (string)$p; unset($f['patient'][$i]); $f['how'] = 'named';
                    break;
                }
                $f['patient'] = array_values($f['patient']);
            }
            // Деятель так и не назван: это деятель предыдущего факта, если он — названное лицо («Он был учёным»).
            if ($f['agent'] === '' && $lastNamed !== null) { $f['agent'] = $lastNamed; $f['how'] = 'prev'; }
            if (str_starts_with((string)$f['agent'], 'name:')) $lastNamed = (string)$f['agent'];
            // Деятель не бывает своим же объектом (деятель восстановлен по вниманию, а имя прочитано объектом).
            $f['patient'] = array_values(array_filter($f['patient'], fn($p) => $p !== $f['agent']));
            // Слова записи времени — не участники события; каждому факту с записью времени достаётся своя дата по порядку.
            if (isset($times[$k])) {
                $isTime = fn(string $c) => isset($timeWords[$this->headOf($c)]);
                $before = count($f['patient']) + count($f['place']);
                $f['patient'] = array_values(array_filter($f['patient'], fn($p) => !$isTime((string)$p)));
                $f['place'] = array_values(array_filter($f['place'], fn($p) => ($p['role'] ?? '') !== 'time' && !$isTime((string)$p['ref'])));
                if ($before !== count($f['patient']) + count($f['place'])) {
                    $idx = $timed[$k] ?? 0;
                    if (isset($times[$k][$idx])) { $f['time'] = $times[$k][$idx]; $timed[$k] = $idx + 1; }
                }
            }
            // Слитые имена («Гиерон Архимеду» прочитано одним именем): часть — уже известное отдельное имя.
            foreach ($f['patient'] as $i => $p) {
                $parts = str_starts_with((string)$p, 'name:') ? explode(' ', substr((string)$p, 5)) : [];
                if (count($parts) < 2 || in_array($p, $this->named, true) || array_filter($parts, fn($x) => isset($single['name:' . $x])) === []) continue;
                unset($f['patient'][$i]);
                foreach ($parts as $x) {
                    $w = $this->wordAt($words, $x);
                    $agentAt = $f['agent'] !== '' ? $this->wordAt($words, $this->headOf($f['agent'])) : null;
                    if ($w !== null && $agentAt !== null && $w['i'] === $agentAt['i'] + 1 && !str_starts_with($f['agent'], 'name:')) { $this->alias[$f['agent']] = 'name:' . $x; continue; }
                    if ($w !== null && in_array('dat', (array)($w['feats']['case'] ?? []), true)) $f['place'][] = ['ref' => 'name:' . $x, 'prep' => null, 'case' => 'dat', 'role' => 'recipient'];
                    else $f['patient'][] = 'name:' . $x;
                }
                $f['patient'] = array_values($f['patient']);
            }
            // Имя сразу после слова-деятеля («царь Гиерон») — имя этого участника.
            if ($f['agent'] !== '' && !str_starts_with($f['agent'], 'name:') && !isset($this->alias[$f['agent']]) && ($at = $this->wordAt($words, $this->headOf($f['agent']))) !== null) {
                foreach ((array)($s['entities'] ?? []) as $e) {
                    if (($e['how'] ?? '') !== 'name' || str_contains((string)$e['head'], ' ')) continue;
                    $w = $this->wordAt($words, (string)$e['head']);
                    if ($w !== null && $w['i'] === $at['i'] + 1 && !in_array('name:' . $e['head'], $f['patient'], true)) $this->alias[$f['agent']] = 'name:' . $e['head'];
                }
            }
            // Главное слово перед зависимым объектом («открыл закон выталкивающей силы»: объект — закон, а не сила).
            foreach ($f['patient'] as $i => $p) {
                $e = $this->parsedEnt($s, (string)$p);
                if ($e === null || !in_array('gen', (array)($e['cases'] ?? []), true)) continue;
                foreach ((array)($s['entities'] ?? []) as $h) {
                    if ((int)($h['i'] ?? -9) !== (int)$e['i'] - 1 || ($h['prep'] ?? null) !== null || !in_array('acc', (array)($h['cases'] ?? []), true) || ($h['how'] ?? '') === 'name') continue;
                    $hc = (string)($h['id'] ?? ('word:' . $h['head']));
                    if ($hc === $f['agent'] || !isset($f['patient'][$i])) continue;
                    // Главное слово уже прочитано объектом рядом — два объекта сливаются в один.
                    if (($j = array_search($hc, $f['patient'], true)) !== false) unset($f['patient'][$j]);
                    $ref = 'idea:' . $hc . '>' . $p;
                    $this->idea[$ref] = ['head' => $hc, 'of' => (string)$p, 'mods' => (array)($f['detail']['mods'][$p] ?? []), 'of2' => (array)($f['detail']['of'][$p] ?? [])];
                    $f['patient'][$i] = $ref;
                }
            }
            $f['patient'] = array_values($f['patient']);
            // Объект-идея с признаком («периодический закон») — отдельная названная идея, а не понятие «закон» вообще.
            if (isset($this->eventRule($f)['make']['patient_kind'])) foreach ($f['patient'] as $i => $p) {
                $mods = (array)($f['detail']['mods'][$p] ?? []);
                if (isset($this->idea[$p]) || str_starts_with((string)$p, 'name:')) continue;
                // Идея, названная именем («закон Паскаля»): слово с большой буквы сразу после родового — часть названия.
                $at = $this->wordAt($words, $this->headOf((string)$p)); $next = null;
                if ($at !== null) foreach ($words as $w) if ((int)$w['i'] === (int)$at['i'] + 1) $next = $w;
                if ($mods === [] && $cap($next)) {
                    $ref = 'idea:' . $p . '>' . $next['word'];
                    $this->idea[$ref] = ['head' => (string)$p, 'of' => '', 'mods' => [], 'tail' => (string)$next['word']];
                    $f['patient'][$i] = $ref;
                    continue;
                }
                if ($mods === []) continue;
                $ref = 'idea:' . $p . '>' . implode(',', $mods);
                $this->idea[$ref] = ['head' => (string)$p, 'of' => '', 'mods' => $mods];
                $f['patient'][$i] = $ref;
            }
        }
        unset($f);
        // Время предложения без слов времени в ролях — у первого факта предложения.
        foreach ($facts as $n => &$f) if (isset($times[$f['k']][0]) && !isset($timed[$f['k']])) { $f['time'] = $times[$f['k']][0]; $timed[$f['k']] = 1; }
        unset($f);
        // Поручение: действие-цель делает тот, кому поручено, а не тот, кто поручил.
        foreach ($facts as &$f) {
            if (($f['how'] ?? '') !== 'control' || $f['goal_of'] === null || !isset($facts[(int)$f['goal_of']])) continue;
            foreach ($facts[(int)$f['goal_of']]['place'] as $p) if (($p['role'] ?? '') === 'recipient') { $f['agent'] = (string)$p['ref']; break; }
        }
        unset($f);
        return $facts;
    }

    /**
     * Поправленные роли возвращаются в базу смысла: пересказ и ответы по ролям идут из тех же фактов, и поправка
     * декодера (деятель — названное лицо, объект — закон целиком, запись времени — время, а не участник) должна быть
     * видна и в них. Меняются только строки фактов, которые поправлены; вектор факта пересчитывается.
     */
    private function writeBack(array $read, array $facts, array $class, array $times): void
    {
        $orig = [];
        foreach ((array)$read['facts'] as $f) $orig[(int)$f['n']] = $f;
        $back = [];
        foreach ($facts as $n => $f) {
            $g = $orig[$n]; $detail = (array)($g['detail'] ?? []);
            $g['agent'] = (string)($this->alias[$f['agent']] ?? $f['agent']);
            $g['patient'] = [];
            foreach ($f['patient'] as $p) {
                if (!isset($this->idea[$p])) { $g['patient'][] = $p; continue; }
                $i = $this->idea[$p]; $g['patient'][] = $i['head'];
                if ($i['of'] !== '') $detail['of'][$i['head']] = [$i['of'], false]; else $detail['mods'][$i['head']] = $i['mods'];
            }
            $g['place'] = $f['place'];
            // Запись времени остаётся при факте целиком, словами текста («в 287 году до нашей эры»).
            foreach ((array)$orig[$n]['place'] as $p) {
                if (($p['role'] ?? '') !== 'time' || !is_array($f['time'] ?? null) || !isset($f['time']['raw'])) continue;
                $g['place'][] = $p; $detail['num'][(string)$p['ref']] = explode(' ', (string)$f['time']['raw']);
            }
            // Именная часть сказуемого при связке — творительный падеж («был учёным»); признак уже записан при ней.
            if (($class[$n] ?? '') === 'being') foreach ($g['place'] as &$p) if (($p['prep'] ?? null) === null && !in_array($p['role'] ?? '', self::WHERE, true) && isset($detail['mods'][(string)$p['ref']])) { $p['role'] = 'instrument'; $p['case'] = 'ins'; unset($detail['pred']); }
            unset($p);
            $g['detail'] = $detail;
            $back[$n] = $g;
        }
        foreach ($back as $n => $g) {
            $o = $orig[$n];
            if ([$g['agent'], $g['patient'], $g['place'], $g['detail']] === [(string)$o['agent'], $o['patient'], $o['place'], (array)($o['detail'] ?? [])]) continue;
            $this->mem->exec('UPDATE rita_gist_fact SET agent = ?, patient = ?, place = ?, detail = ?, vec = ? WHERE work = ? AND n = ?', [$g['agent'], json_encode($g['patient'], JSON_UNESCAPED_UNICODE), json_encode($g['place'], JSON_UNESCAPED_UNICODE),
                json_encode($g['detail'], JSON_UNESCAPED_UNICODE), json_encode($this->gist->vector($g, $back), JSON_UNESCAPED_UNICODE), $this->work, $n]);
        }
        // Составные имена в списке сущностей и герое («Исаак» → «Исаак Ньютон», «Христиана» → «Христиан Гюйгенс»).
        foreach ($this->mem->rows("SELECT ref, sal FROM rita_gist_ent WHERE work = ? AND ref LIKE 'name:%'", [$this->work]) as $er) {
            $oldRef = (string)$er['ref'];
            $newRef = $this->named[$this->headOf($oldRef)] ?? $oldRef;
            if ($newRef === $oldRef) continue;
            if ($this->mem->value('SELECT 1 FROM rita_gist_ent WHERE work = ? AND ref = ?', [$this->work, $newRef]) !== null) {
                $this->mem->exec('UPDATE rita_gist_ent SET sal = sal + ? WHERE work = ? AND ref = ?', [(float)$er['sal'], $this->work, $newRef]);
                $this->mem->exec('DELETE FROM rita_gist_ent WHERE work = ? AND ref = ?', [$this->work, $oldRef]);
            } else {
                $this->mem->exec('UPDATE rita_gist_ent SET ref = ? WHERE work = ? AND ref = ?', [$newRef, $this->work, $oldRef]);
            }
        }
        $hero = (string)($read['hero'] ?? '');
        $to = str_starts_with($hero, 'name:') ? ($this->named[$this->headOf($hero)] ?? $hero) : $hero;
        if ($to !== $hero) $this->mem->exec('UPDATE rita_gist_work SET hero = ? WHERE work = ?', [$to, $this->work]);
    }

    /** Строка факта базы смысла с поправленными ролями — для декодирования в слова. */
    private function patched(array $row, array $f): array
    {
        $row['agent'] = isset($this->alias[$f['agent']]) ? $this->alias[$f['agent']] : $f['agent'];
        $detail = (array)($row['detail'] ?? []);
        $row['patient'] = [];
        foreach ($f['patient'] as $p) {
            if (isset($this->idea[$p])) { $i = $this->idea[$p]; $row['patient'][] = $i['head']; if ($i['of'] !== '') $detail['of'][$i['head']] = [$i['of'], false]; }
            else $row['patient'][] = $p;
        }
        $row['place'] = $f['place']; $row['detail'] = $detail;
        return $row;
    }

    /** Главное слово ссылки в нижнем регистре: понятие — его слово, имя и слово — как есть. */
    private function headOf(string $c): string
    {
        $k = $this->world->concept($c);
        return mb_strtolower($k !== null ? (string)$k['head'] : (string)preg_replace('/^[a-z]+:/', '', $c));
    }

    /** Слово предложения по лемме или началу формы («Архимеду» — «Архимед»). */
    private function wordAt(array $words, string $head): ?array
    {
        $h = mb_strtolower($head);
        if ($h === '') return null;
        foreach ($words as $w) if (mb_strtolower((string)$w['lemma']) === $h || str_starts_with(mb_strtolower((string)$w['word']), $h)) return $w;
        // Составное имя — по первому слову.
        if (str_contains($h, ' ')) return $this->wordAt($words, explode(' ', $h)[0]);
        return null;
    }

    /** Сущность разбора предложения по ссылке факта. */
    private function parsedEnt(array $s, string $c): ?array
    {
        foreach ((array)($s['entities'] ?? []) as $e) {
            if (($e['how'] ?? '') === 'name' ? $c === 'name:' . $e['head'] : ((string)($e['id'] ?? '') === $c || $this->headOf($c) === mb_strtolower((string)$e['head']))) return $e;
        }
        return null;
    }

    /* ───────── Ступень 3: сущности ───────── */

    /** Вид ссылки по правилам ступени kind. → [вид, правило] */
    private function kindOf(string $c): array
    {
        $c = $this->alias[$c] ?? $c;
        if (isset($this->forced[$c])) return [$this->forced[$c], 'event.patient_kind'];
        $code = isset($this->idea[$c]) ? $this->idea[$c]['head'] : $c;
        $roles = array_keys($this->roleset[$c] ?? []);
        $r = $this->first('kind', ['prefix' => [explode(':', $c)[0]], 'isa' => $this->world->concept($code) !== null ? [$code, ...$this->world->genera($code)] : [],
            'role' => $roles, 'noagent' => in_array('agent', $roles, true) ? [] : ['1']]);
        return [(string)($r['make']['kind'] ?? 'notion'), (string)($r['id'] ?? '')];
    }

    /** Понятие как таковое (для утверждений): сущность охвата concept. */
    private function concept(string $c): string
    {
        if (str_starts_with($c, 'name:') || isset($this->idea[$c]) || isset($this->alias[$c])) return $this->entity($c);
        [$kind, $rule] = $this->kindOf($c);
        $this->put($c, $kind, 'concept', $this->world->concept($c) !== null ? $c : '', $this->gist->name($c), $rule);
        return $c;
    }

    /** Сущность по ссылке факта: названная — одна на все источники; безымянное лицо — участник источника; иначе понятие. */
    private function entity(string $c): string
    {
        if ($c === '') return '';
        if (isset($this->ents[$c])) return $this->ents[$c];
        if (str_starts_with($c, 'name:') && ($to = $this->named[$this->headOf($c)] ?? $c) !== $c) return $this->ents[$c] = $this->entity($to);
        $work = $this->work;
        $src = $c;
        $titleOf = null;
        if (isset($this->alias[$c])) { $titleOf = $c; $c = $this->alias[$c]; }
        [$kind, $rule] = $this->kindOf($c);
        if (str_starts_with($c, 'name:')) {
            $raw = substr($c, 5); $label = $raw;
            // Начальная форма имени места по правилам ступени name.
            if ($kind === 'place') {
                foreach ($this->rules('name') as $r) {
                    $end = (string)($r['cond']['end'][0] ?? '');
                    if ($end !== '' && str_ends_with($raw, $end)) { $label = mb_substr($raw, 0, mb_strlen($raw) - mb_strlen($end)) . $r['make']['end']; break; }
                }
            }
            $norm = $this->gist->norm($label);
            $id = (string)($this->mem->value("SELECT entity FROM rita_know_name WHERE name = ? AND part IN ('name', 'form') AND entity LIKE 'ke:%' ORDER BY entity LIMIT 1", [$norm]) ?: 'ke:' . str_replace(' ', '_', $norm));
            $this->put($id, $kind, 'named', '', $label, $rule);
            $this->name($id, $norm, 'name');
            if (str_contains($norm, ' ')) foreach (explode(' ', $norm) as $x) $this->name($id, $x, 'part');
            if ($this->gist->norm($raw) !== $norm) $this->name($id, $this->gist->norm($raw), 'form');
            if ($titleOf !== null) { $this->put($titleOf, $kind, 'concept', $this->world->concept($titleOf) !== null ? $titleOf : '', $this->gist->name($titleOf), 'appos.title'); $this->prop($id, 'title', $titleOf, '', null, null, -1, 'appos.title'); $this->name($id, $this->headOf($titleOf), 'title'); }
        } elseif (isset($this->idea[$c])) {
            $i = $this->idea[$c];
            $label = $i['of'] === '' ? trim($this->gist->name($i['head'], 'nom', false, $i['mods']) . ' ' . ($i['tail'] ?? '')) : trim($this->gist->name($i['head']) . ' ' . $this->gist->name($i['of'], 'gen', false, $i['mods']));
            // Зависимое при зависимом: «закон движения планет».
            if (!empty($i['of2'][0])) $label .= ' ' . $this->gist->name((string)$i['of2'][0], 'gen', !empty($i['of2'][1]));
            $norm = $this->gist->norm($label);
            $id = 'ke:' . str_replace(' ', '_', $norm);
            $this->put($id, $kind, 'named', $this->world->concept($i['head']) !== null ? $i['head'] : '', $label, $rule);
            $this->name($id, $norm, 'name');
            $this->prop($id, 'is_a', $this->concept($i['head']), '', null, null, -1, 'idea.head');
            if ($i['of'] !== '') $this->prop($id, 'about', $this->concept($i['of']), '', null, null, -1, 'idea.of');
            if (!empty($i['of2'][0])) $this->prop($id, 'about', $this->concept((string)$i['of2'][0]), '', null, null, -1, 'idea.of');
            else foreach ($i['mods'] as $mod) $this->prop($id, 'trait', (string)$mod, '', null, null, -1, 'idea.mod');
        } else {
            $inst = $this->first('scope', ['kind' => [$kind]]);
            $id = $inst !== null ? "ki:{$work}:{$c}" : $c;
            $label = $this->gist->name($c);
            $this->put($id, $kind, $inst !== null ? 'instance' : 'concept', $this->world->concept($c) !== null ? $c : '', $label, $rule);
            if ($inst !== null) { $this->name($id, $this->gist->norm($label), 'title'); $this->prop($id, 'is_a', $c, '', null, null, -1, (string)$inst['id']); }
        }
        return $this->ents[$src] = $this->ents[$c] = $id;
    }

    /** Строка сущности: существующая не затирается, только уточняется вид, заданный правилом события. */
    private function put(string $id, string $kind, string $scope, string $code, string $label, string $rule): void
    {
        $old = $this->mem->row('SELECT kind, rule FROM rita_know_entity WHERE id = ?', [$id]);
        if ($old === null) $this->mem->exec('REPLACE INTO rita_know_entity (id, kind, scope, code, label, rule, source) VALUES (?, ?, ?, ?, ?, ?, ?)', [$id, $kind, $scope, $code, $label, $rule, $this->work]);
        elseif ($rule === 'event.patient_kind' && $old['kind'] !== $kind) $this->mem->exec('UPDATE rita_know_entity SET kind = ?, rule = ? WHERE id = ?', [$kind, $rule, $id]);
    }

    private function name(string $id, string $name, string $part): void
    {
        if ($name !== '' && $this->mem->value('SELECT 1 FROM rita_know_name WHERE entity = ? AND name = ?', [$id, $name]) === null) $this->mem->exec('REPLACE INTO rita_know_name (entity, name, part, source) VALUES (?, ?, ?, ?)', [$id, $name, $part, $this->work]);
    }

    private function prop(string $id, string $attr, string $value, string $ref, ?int $from, ?int $to, int $fact, string $rule): void
    {
        if ($value !== '') $this->mem->exec('REPLACE INTO rita_know_prop (entity, attr, value, ref, y_from, y_to, fact, rule, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', [$id, $attr, $value, $ref, $from, $to, $fact, $rule, $this->work]);
    }

    private function link(string $a, string $rel, string $b, string $rule): void
    {
        $this->mem->exec('REPLACE INTO rita_know_link (a, rel, b, rule, source) VALUES (?, ?, ?, ?, ?)', [$a, $rel, $b, $rule, $this->work]);
    }

    private function unsorted(int $n, string $why, string $text): void
    {
        $this->mem->exec('REPLACE INTO rita_know_unsorted (source, n, why, text) VALUES (?, ?, ?, ?)', [$this->work, $n, $why, $text]);
    }

    private function label(string $id): string { return (string)($this->mem->value('SELECT label FROM rita_know_entity WHERE id = ?', [$id]) ?: $id); }

    /* ───────── Ступень 8: смысл и предметная область ───────── */

    private function sortItem(string $item, string $axis, string $value, string $basis, string $rule): void
    {
        if ($item !== '' && $value !== '') $this->mem->exec('REPLACE INTO rita_know_sort (item, axis, value, basis, rule, source) VALUES (?, ?, ?, ?, ?, ?)', [$item, $axis, $value, mb_substr($basis, 0, 200), $rule, $this->work]);
    }

    /** Области понятия: свои, иначе ближайшего рода, у которого они есть. */
    private function domainsOf(string $code): array
    {
        if ($code === '' || $this->world->concept($code) === null) return [];
        foreach ([$code, ...$this->world->genera($code, 4)] as $c) {
            $d = array_column($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ? ORDER BY domain', [$c]), 'domain');
            if ($d !== []) return $d;
        }
        return [];
    }

    /** Понятие картины мира за сущностью, событием или утверждением. */
    private function codeOf(string $id): string { return (string)($this->mem->value('SELECT code FROM rita_know_entity WHERE id = ?', [$id]) ?: ''); }

    /** Смысл и область каждой единицы и источника. → область источника */
    private function sortAll(array $events): string
    {
        $work = $this->work;
        // Свидетели области по ярусам: idea — понятия открытой идеи («закон», «сила»); knowledge — понятия и действия
        // утверждений. Обстановка событий (ванна, дерево) области не называет.
        $wit = ['idea' => [], 'knowledge' => []];
        $stmts = $this->mem->rows('SELECT * FROM rita_know_statement WHERE source = ? ORDER BY n', [$work]);
        foreach ($stmts as $s) {
            foreach ([$s['subj'], $s['obj']] as $c) if (($code = $this->codeOf((string)$c)) !== '') $wit['knowledge'][$code] = true;
            if ($this->world->concept((string)$s['act']) !== null) $wit['knowledge'][(string)$s['act']] = true;
        }
        $ideas = $this->mem->rows("SELECT e.id, e.code FROM rita_know_entity e WHERE e.kind = 'idea' AND e.id IN (SELECT b FROM rita_know_link WHERE source = ? UNION SELECT a FROM rita_know_link WHERE source = ?)", [$work, $work]);
        foreach ($ideas as $i) {
            if ($i['code'] !== '') $wit['idea'][(string)$i['code']] = true;
            foreach ($this->mem->rows("SELECT value FROM rita_know_prop WHERE entity = ? AND attr = 'about'", [$i['id']]) as $p) if (($code = $this->codeOf((string)$p['value'])) !== '') $wit['idea'][$code] = true;
        }
        // Область источника: ярусы идут по порядку (rita_order know.domain_from). В ярусе побеждает область с наибольшим
        // числом понятий-свидетелей; равные области идут в следующий ярус, и он выбирает только между ними. Одно понятие
        // входит во многие области (вода — в одиннадцать), поэтому слово самой идеи весит больше слов утверждения.
        $cands = null; $basis = [];
        foreach (array_keys($this->order('know.domain_from')) as $from) {
            $tally = [];
            foreach (array_keys($wit[$from] ?? []) as $code) foreach ($this->domainsOf($code) as $d) if ($cands === null || in_array($d, $cands, true)) $tally[$d][] = $code;
            if ($tally === []) continue;
            $max = max(array_map('count', $tally));
            $cands = array_keys(array_filter($tally, fn($c) => count($c) === $max));
            sort($cands);
            foreach ($cands as $d) $basis[$d] = array_merge($basis[$d] ?? [], $tally[$d]);
            if (count($cands) === 1) break;
        }
        $rank = $cands ?? [];
        $top = $rank[0] ?? '';
        // После всех ярусов областей несколько — область не названа: записаны все равные, выбор не делается.
        if (count($rank) > 1) {
            foreach ($rank as $d) $this->sortItem($work, 'domain?', $d, implode(', ', $basis[$d] ?? []), 'domain.tie');
            $top = '';
        }
        $facet = fn(array $subject) => (string)($this->first('facet', $subject)['make']['facet'] ?? '');
        $byFacet = function (string $fc): ?array { foreach ($this->rules('domain') as $r) if ($this->fits($r['cond'], ['facet' => [$fc]])) return $r; return null; };
        foreach ($stmts as $s) {
            $this->sortItem((string)$s['id'], 'facet', $facet(['class' => [], 'stmt' => [(string)$s['kind']]]), '', 'facet');
            if ($top !== '') $this->sortItem((string)$s['id'], 'domain', $top, implode(', ', $basis[$top] ?? []), 'domain.knowledge');
        }
        foreach ($ideas as $i) {
            $this->sortItem((string)$i['id'], 'facet', $facet(['class' => [], 'stmt' => ['law']]), '', 'facet');
            if ($top !== '') $this->sortItem((string)$i['id'], 'domain', $top, implode(', ', $basis[$top] ?? []), 'domain.knowledge');
        }
        foreach ($events as $e) {
            $fc = $facet(['class' => [$e['class']], 'stmt' => []]);
            $this->sortItem($e['id'], 'facet', $fc, '', 'facet');
            // Событие: область по смыслу (биография — история), иначе область знания источника — событие идёт в его контексте.
            if (($r = $byFacet($fc)) !== null) $this->sortItem($e['id'], 'domain', $r['make']['domain'], $fc, $r['id']);
            elseif ($top !== '') $this->sortItem($e['id'], 'domain', $top, implode(', ', $basis[$top] ?? []), 'domain.context');
        }
        if ($top === '' && $rank === []) {
            // Понятия области не назвали: область по смыслу большинства событий.
            $fcs = array_count_values(array_column($this->mem->rows("SELECT value FROM rita_know_sort WHERE source = ? AND axis = 'facet' AND item LIKE 'kv:%'", [$work]), 'value'));
            arsort($fcs);
            foreach (array_keys($fcs) as $fc) if (($r = $byFacet((string)$fc)) !== null) { $top = $r['make']['domain']; break; }
        }
        if ($top !== '') $this->sortItem($work, 'domain', $top, implode(', ', $basis[$top] ?? []), 'domain.source');
        return $top;
    }
}
