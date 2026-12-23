<?php
declare(strict_types=1);

/**
 * Чтение базы знаний из прочитанного (Rita/docs/78-KNOWLEDGE-SORT.md, D-393p): то, что разложил декодер RitaKnow.
 * Вопросы к базе — по смыслу, а не по словам: кто это (карточка сущности), что с ним было (шкала времени), что он
 * узнал и как к этому пришёл (путь к знанию), что известно в области (полка области).
 * Только чтение; слова — из данных (rita_know_term), годы — словами шкалы времени (RitaTime).
 */
final class RitaKnowBase
{
    private ?array $terms = null;

    /** @param ?callable(string, string, string, array): string $phrase понятие, падеж, число, признаки → слова (слой русского языка) */
    public function __construct(private RitaMemory $mem, private RitaTime $time, private $phrase = null) {}

    /** Название вида, связи, свойства, смысла из словаря сортировки. */
    public function term(string $grp, string $id): string
    {
        if ($this->terms === null) foreach ($this->mem->rows('SELECT grp, id, name_ru FROM rita_know_term') as $r) $this->terms[$r['grp']][$r['id']] = (string)$r['name_ru'];
        return $this->terms[$grp][$id] ?? $id;
    }

    /** Сущность по имени, званию или форме слова; несколько — сначала названные. → идентификатор или null */
    public function find(string $name): ?string
    {
        $n = trim(str_replace(mb_chr(0x451), mb_chr(0x435), mb_strtolower($name)));
        $id = $this->mem->value("SELECT n.entity FROM rita_know_name n JOIN rita_know_entity e ON e.id = n.entity WHERE n.name = ? ORDER BY CASE e.scope WHEN 'named' THEN 0 WHEN 'instance' THEN 1 ELSE 2 END, n.entity LIMIT 1", [$n]);
        if ($id !== null && $id !== false) return (string)$id;
        $id = $this->mem->value('SELECT id FROM rita_know_entity WHERE LOWER(label) = ? OR id = ? LIMIT 1', [$n, $name]);
        return $id !== null && $id !== false ? (string)$id : null;
    }

    public function entity(string $id): ?array { return $this->mem->row('SELECT * FROM rita_know_entity WHERE id = ?', [$id]); }

    public function label(string $id): string { return (string)($this->mem->value('SELECT label FROM rita_know_entity WHERE id = ?', [$id]) ?: $id); }

    /** Год или промежуток лет словами шкалы времени. */
    public function when(?int $from, ?int $to): string
    {
        if ($from === null) return '';
        return $to === null || $to === $from ? $this->time->say($from) : $this->time->say($from) . ' — ' . $this->time->say($to);
    }

    /**
     * Карточка сущности: всё, что о ней разложено. → {entity, names, props: [{attr, value, label, when}], events,
     * found: [идеи: {id, label, states: [утверждения]}], path: [события пути к знанию], sort}
     */
    public function card(string $id): ?array
    {
        $e = $this->entity($id);
        if ($e === null) return null;
        $props = [];
        foreach ($this->mem->rows('SELECT p.*, t.n AS tn FROM rita_know_prop p LEFT JOIN rita_know_term t ON t.grp = ? AND t.id = p.attr WHERE p.entity = ? ORDER BY tn, p.value', ['attr', $id]) as $p) {
            $v = (string)$p['value'];
            $props[] = ['attr' => (string)$p['attr'], 'value' => $v, 'label' => $p['y_from'] !== null ? $this->when((int)$p['y_from'], $p['y_to'] === null ? null : (int)$p['y_to']) : ($p['ref'] !== '' ? $this->label((string)$p['ref']) : $this->label($v)),
                'rule' => (string)$p['rule'], 'source' => (string)$p['source']];
        }
        $found = [];
        foreach ($this->mem->rows("SELECT DISTINCT b, rel FROM rita_know_link WHERE a = ? AND rel IN ('discovered', 'created') ORDER BY b", [$id]) as $l) {
            $found[] = ['id' => (string)$l['b'], 'rel' => (string)$l['rel'], 'label' => $this->label((string)$l['b']),
                'states' => $this->mem->rows("SELECT s.id, s.kind, s.text FROM rita_know_link l JOIN rita_know_statement s ON s.id = l.b WHERE l.a = ? AND l.rel = 'states' ORDER BY s.n", [$l['b']]),
                'path' => $this->path((string)$l['b'])];
        }
        return ['entity' => $e, 'names' => $this->mem->rows('SELECT name, part FROM rita_know_name WHERE entity = ? ORDER BY part, name', [$id]), 'props' => $props, 'events' => $this->timeline(null, $id), 'found' => $found,
            'held' => $this->mem->rows('SELECT id, kind, text FROM rita_know_statement WHERE holder = ? ORDER BY source, n', [$id]),
            'sort' => $this->mem->rows('SELECT axis, value, basis, rule FROM rita_know_sort WHERE item = ? ORDER BY axis, value', [$id])];
    }

    /** События на шкале времени: одного источника или одной сущности (деятель или участник), по порядку. */
    public function timeline(?string $source = null, ?string $entity = null): array
    {
        $where = '1 = 1'; $args = [];
        if ($source !== null) { $where .= ' AND v.source = ?'; $args[] = $source; }
        if ($entity !== null) { $where .= ' AND (v.agent = ? OR v.id IN (SELECT event FROM rita_know_role WHERE entity = ?))'; array_push($args, $entity, $entity); }
        $rows = $this->mem->rows("SELECT v.* FROM rita_know_event v WHERE {$where} ORDER BY v.source, v.ord", $args);
        // Несколько источников — общая шкала: по году, внутри года — по порядку источника.
        if ($source === null) usort($rows, fn($a, $b) => [$a['y_from'] ?? PHP_INT_MAX, $a['source'], (int)$a['ord']] <=> [$b['y_from'] ?? PHP_INT_MAX, $b['source'], (int)$b['ord']]);
        foreach ($rows as &$r) $r['when'] = $this->when($r['y_from'] === null ? null : (int)$r['y_from'], $r['y_to'] === null ? null : (int)$r['y_to']);
        return $rows;
    }

    /** Путь к знанию: события, которые привели к открытию идеи, от первого к последнему, и что в каждом было понято. */
    public function path(string $idea): array
    {
        $end = $this->mem->value("SELECT r.event FROM rita_know_role r JOIN rita_know_event v ON v.id = r.event WHERE r.entity = ? AND r.role = 'patient' AND v.class IN ('discovery', 'creation') ORDER BY v.ord LIMIT 1", [$idea]);
        if ($end === null || $end === false) return [];
        $chain = [(string)$end]; $seen = [(string)$end => true];
        for ($cur = (string)$end, $i = 0; $i < 20; $i++) {
            $prev = $this->mem->value("SELECT a FROM rita_know_link WHERE b = ? AND rel = 'led_to' ORDER BY a LIMIT 1", [$cur]);
            if ($prev === null || $prev === false || isset($seen[(string)$prev])) break;
            $chain[] = $cur = (string)$prev; $seen[$cur] = true;
        }
        $out = [];
        foreach (array_reverse($chain) as $ev) {
            $v = $this->mem->row('SELECT * FROM rita_know_event WHERE id = ?', [$ev]);
            if ($v === null) continue;
            $v['content'] = array_merge(
                $this->mem->rows("SELECT s.text, 'statement' AS what FROM rita_know_link l JOIN rita_know_statement s ON s.id = l.b WHERE l.a = ? AND l.rel = 'content'", [$ev]),
                $this->mem->rows("SELECT v.text, 'event' AS what FROM rita_know_link l JOIN rita_know_event v ON v.id = l.b WHERE l.a = ? AND l.rel = 'content'", [$ev]));
            $out[] = $v;
        }
        return $out;
    }

    /** Полка области: что разложено в область и её подобласти. → [{item, what, text, facet}] */
    public function shelf(string $domain): array
    {
        $out = [];
        foreach ($this->mem->rows("SELECT DISTINCT item, value FROM rita_know_sort WHERE axis = 'domain' AND (value = ? OR value LIKE ?) ORDER BY item", [$domain, $domain . '.%']) as $s) {
            $item = (string)$s['item'];
            [$what, $text] = match (true) {
                str_starts_with($item, 'kv:') => ['event', (string)$this->mem->value('SELECT text FROM rita_know_event WHERE id = ?', [$item])],
                str_starts_with($item, 'ks:') => ['statement', (string)$this->mem->value('SELECT text FROM rita_know_statement WHERE id = ?', [$item])],
                $this->mem->value('SELECT 1 FROM rita_know_source WHERE id = ?', [$item]) !== null => ['source', (string)$this->mem->value('SELECT title FROM rita_know_source WHERE id = ?', [$item])],
                default => ['entity', $this->label($item)],
            };
            $out[] = ['item' => $item, 'what' => $what, 'text' => $text, 'domain' => (string)$s['value'],
                'facet' => (string)($this->mem->value("SELECT value FROM rita_know_sort WHERE item = ? AND axis = 'facet' LIMIT 1", [$item]) ?: '')];
        }
        return $out;
    }

    /* ───────── Речь: ответы из базы знаний (П-315, D-394p); слова — rita_mind_say know.* ───────── */

    public function say(string $key, array $vars = []): string
    {
        $t = (string)($this->mem->value('SELECT say FROM rita_mind_say WHERE key_name = ? AND n = 1', ['know.' . $key]) ?? '');
        // Значение со своей точкой («до н. э.», готовое предложение) — без второй точки шаблона.
        return (string)preg_replace('/(?<!\.)\.\.(?!\.)/u', '.', strtr($t, array_combine(array_map(fn($k) => '{' . $k . '}', array_keys($vars)), array_values($vars)) ?: []));
    }

    private function up(string $s): string { return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1); }

    /** Понятие с признаками словами: «греческий учёный»; слоя языка нет или слово вне словаря — признаки и название рядом. */
    private function words(string $code, array $mods = []): string
    {
        if ($this->phrase !== null && preg_match('/^[a-z]+:[a-z0-9_]+$/', $code)) { try { return ($this->phrase)($code, 'nom', 'sg', $mods); } catch (Throwable) { } }
        return trim(implode(' ', $mods) . ' ' . $this->label($code));
    }

    private function propsOf(string $id): array
    {
        $o = [];
        // Порядок — по времени чтения источника: первым названо то, что прочитано раньше.
        foreach ($this->mem->rows("SELECT p.attr, p.value, p.ref, p.y_from FROM rita_know_prop p LEFT JOIN rita_know_source s ON s.id = p.source WHERE p.entity = ? AND p.source <> 'infer' ORDER BY s.at, p.source, p.fact, p.value", [$id]) as $p) $o[(string)$p['attr']][] = $p;
        return $o;
    }

    /** Кто это или что это: «Архимед — греческий учёный.» */
    public function tellIs(string $id): string
    {
        $p = $this->propsOf($id); $name = $this->label($id);
        $traits = array_values(array_unique(array_column($p['trait'] ?? [], 'value')));
        // Все названные роды: «греческий учёный, математик»; признаки — при первом.
        $kinds = array_values(array_unique(array_column($p['is_a'] ?? $p['title'] ?? [], 'value')));
        $what = implode(', ', array_map(fn($k, $i) => $this->words((string)$k, $i === 0 ? $traits : []), $kinds, array_keys($kinds)));
        // Название идеи уже содержит её род («закон выталкивающей силы — закон» не говорится).
        if ($what === '' || str_starts_with(mb_strtolower($name), mb_strtolower($what))) return '';
        return $this->say('is', ['name' => $this->up($name), 'what' => $what]);
    }

    /** Одно свойство: born | born_in | died. */
    public function tellProp(string $id, string $attr): string
    {
        $all = $this->propsOf($id)[$attr] ?? [];
        if ($all === []) return '';
        $val = fn(array $p) => $p['y_from'] !== null ? $this->when((int)$p['y_from'], null) : ($p['ref'] !== '' ? $this->label((string)$p['ref']) : (string)$p['value']);
        $vals = array_values(array_unique(array_map($val, $all)));
        $text = $this->say($attr, [$all[0]['y_from'] !== null ? 'when' : 'place' => $vals[0]]);
        // Источники расходятся — названы оба значения, выбор не делается.
        return count($vals) > 1 ? $this->say('other', ['text' => $text, 'other' => implode(', ', array_slice($vals, 1))]) : $text;
    }

    /** Слово «год» при числе: 1 год, 3 года, 75 лет. */
    private function years(int $n): string
    {
        $n100 = $n % 100; $n10 = $n % 10;
        return $this->say($n100 >= 11 && $n100 <= 14 ? 'year5' : ($n10 === 1 ? 'year1' : ($n10 >= 2 && $n10 <= 4 ? 'year2' : 'year5')));
    }

    /** Целое → римское число. */
    private function roman(int $n): string
    {
        $o = '';
        foreach (['M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1] as $r => $v) while ($n >= $v) { $o .= $r; $n -= $v; }
        return $o;
    }

    /** Выведенное свойство сущности (источник infer). */
    private function inferred(string $id, string $attr): array
    {
        return $this->mem->rows("SELECT value, ref, y_from, y_to, rule FROM rita_know_prop WHERE entity = ? AND attr = ? AND source = 'infer' ORDER BY value", [$id, $attr]);
    }

    /** Почему вывода нет: источники расходятся или свойство не названо. */
    private function whyNot(string $id, array $attrs): string
    {
        foreach ($attrs as $a) if ($this->mem->value("SELECT 1 FROM rita_know_conflict WHERE subject = ? AND attr = ?", [$id, $a]) !== null) return $this->say('disputed', ['what' => $this->term('attr', $a), 'name' => $this->label($id)]);
        foreach ($attrs as $a) if ($this->mem->value("SELECT 1 FROM rita_know_prop WHERE entity = ? AND attr = ? AND source <> 'infer'", [$id, $a]) === null) return $this->say('no_year', ['what' => $this->term('attr', $a), 'name' => $this->label($id)]);
        return '';
    }

    /** Сколько лет прожил — вывод из годов рождения и смерти; нет годов — сказано, какого. */
    public function tellLived(string $id, bool $short = false): string
    {
        $p = $this->inferred($id, 'lived')[0] ?? null;
        if ($p === null) return $short ? '' : $this->whyNot($id, ['born', 'died']);
        $n = (int)$p['value'];
        return $short ? $this->say('card_lived', ['n' => $n, 'years' => $this->years($n)])
            : $this->say('lived', ['name' => $this->label($id), 'from' => $this->when((int)$p['y_from'], null), 'to' => $this->when((int)$p['y_to'], null), 'n' => $n, 'years' => $this->years($n)]);
    }

    /** Век рождения — вывод из года рождения. */
    public function tellCentury(string $id): string
    {
        $p = $this->inferred($id, 'century')[0] ?? null;
        if ($p === null) return $this->whyNot($id, ['born']);
        $c = (int)$p['value'];
        return $this->say('century', ['name' => $this->label($id), 'century' => $this->say($c < 0 ? 'century_bc' : 'century_ad', ['n' => $this->roman(abs($c))])]);
    }

    /** Название области словами: понятие области в картине мира. */
    private function domainName(string $dom): string
    {
        $c = (string)($this->mem->value('SELECT concept FROM rita_domain WHERE id = ?', [$dom]) ?: '');
        return $c !== '' ? $this->words($c) : $dom;
    }

    /** Область знаний лица — вывод из области его открытий. */
    public function tellField(string $id, bool $short = false): string
    {
        $out = [];
        foreach ($this->inferred($id, 'field') as $p)
            $out[] = $short ? $this->say('field', ['domain' => $this->domainName((string)$p['value'])]) : $this->say('field_why', ['name' => $this->label($id), 'domain' => $this->domainName((string)$p['value']), 'idea' => $this->label((string)$p['ref'])]);
        return implode(' ', $out);
    }

    /** Годы жизни словами: «287 год до н. э. — 212 год до н. э.» или только год рождения. */
    private function life(array $l): string
    {
        if ($l[0] !== null && $l[1] !== null) return $this->say('life', ['from' => $this->when($l[0], null), 'to' => $this->when($l[1], null)]);
        return $l[0] !== null ? $this->say('life_from', ['from' => $this->when($l[0], null)]) : '';
    }

    /** Современники ли двое: итог рассуждения RitaKnowInfer::together словами. */
    public function tellTogether(string $a, string $b, array $r): string
    {
        $v = ['a' => $this->label($a), 'b' => $this->label($b), 'wa' => $this->life($r['a']), 'wb' => $this->life($r['b'])];
        if ($r['answer'] === 'unknown') {
            if (($id = $r['invalid'][0] ?? null) !== null) return $this->say('life_invalid', ['name' => $this->label((string)$id), 'life' => $this->life($id === $a ? $r['a'] : $r['b'])]);
            if (($r['disputed'] ?? []) !== []) {
                [$id, $attr] = $r['disputed'][0];
                return $this->say('disputed', ['what' => $this->term('attr', (string)$attr), 'name' => $this->label((string)$id)]);
            }
            $m = $r['missing'][0] ?? null;
            return $m === null ? '' : $this->say('together_unknown', $v + ['what' => $this->term('attr', (string)$m[1]) . ' (' . $this->label((string)$m[0]) . ')']);
        }
        return $this->say('together_' . $r['answer'], $v);
    }

    /** О ком прочитано: названные лица. */
    public function tellPeople(): string
    {
        $l = array_column($this->mem->rows("SELECT label FROM rita_know_entity WHERE kind = 'person' AND scope = 'named' ORDER BY label"), 'label');
        return $l === [] ? '' : $this->say('people', ['list' => implode(', ', $l)]);
    }

    /** Какие идеи известны из прочитанного, с авторами. */
    public function tellIdeas(): string
    {
        $out = [];
        foreach ($this->mem->rows("SELECT DISTINCT e.id, e.label FROM rita_know_entity e JOIN rita_know_link l ON l.b = e.id AND l.rel IN ('discovered', 'created') ORDER BY e.label") as $e) {
            $who = array_column($this->mem->rows("SELECT DISTINCT n.label FROM rita_know_link l JOIN rita_know_entity n ON n.id = l.a WHERE l.b = ? AND l.rel IN ('discovered', 'created') ORDER BY n.label", [$e['id']]), 'label');
            $out[] = $who === [] ? (string)$e['label'] : $this->say('by', ['idea' => (string)$e['label'], 'who' => implode(', ', $who)]);
        }
        return $out === [] ? '' : $this->say('ideas', ['list' => implode('; ', $out)]);
    }

    /** Что гласит идея: «Закон выталкивающей силы гласит: тело вытесняет воду.» */
    public function tellStates(string $idea): string
    {
        $out = [];
        foreach ($this->mem->rows("SELECT DISTINCT s.text, s.subj FROM rita_know_link l JOIN rita_know_statement s ON s.id = l.b WHERE l.a = ? AND l.rel = 'states' ORDER BY s.source, s.n", [$idea]) as $s)
            $out[] = $this->say('states', ['idea' => $this->up($this->label($idea)), 'text' => str_starts_with((string)$s['subj'], 'ke:') ? (string)$s['text'] : mb_strtolower(mb_substr((string)$s['text'], 0, 1)) . mb_substr((string)$s['text'], 1)]);
        return implode(' ', $out);
    }

    /** Известный закон картины мира за идеей: название, формула, формулировка; идея новая — сказано, что новая. */
    public function tellLaw(string $idea, bool $orNew = false): string
    {
        $l = $this->mem->row("SELECT w.name_ru, w.expr, w.note_ru FROM rita_know_link k JOIN rita_law w ON w.id = k.b WHERE k.a = ? AND k.rel = 'same_as' ORDER BY w.id LIMIT 1", [$idea]);
        if ($l === null) return $orNew && $this->mem->value("SELECT 1 FROM rita_know_sort WHERE item = ? AND axis = 'world' AND value = 'new'", [$idea]) !== null ? $this->say('law_new', ['idea' => $this->up($this->label($idea))]) : '';
        // Формулировка — до сведений об источнике (после точки с запятой).
        return $this->say('law', ['law' => (string)$l['name_ru'], 'expr' => (string)$l['expr'], 'note' => trim(explode(';', (string)$l['note_ru'])[0])]);
    }

    /** Что о лице известно в картине мира помимо прочитанного: шаги истории, где названа его фамилия. */
    public function tellWorld(string $id, int $limit = 2): string
    {
        $w = preg_split('/\s+/u', $this->label($id)) ?: [];
        $key = (string)end($w);
        if (mb_strlen($key) < 5) return '';
        $out = [];
        foreach ($this->mem->rows('SELECT note_ru FROM rita_history WHERE note_ru LIKE ? ORDER BY year IS NULL, year, domain, n LIMIT ' . $limit, ['%' . $key . '%']) as $h) $out[] = $this->say('world', ['text' => $this->up(rtrim((string)$h['note_ru'], '.')) . '.']);
        return implode(' ', $out);
    }

    /** Кто открыл или создал: «Автор — Архимед.» */
    public function tellWho(string $idea): string
    {
        $who = array_column($this->mem->rows("SELECT DISTINCT a FROM rita_know_link WHERE b = ? AND rel IN ('discovered', 'created') ORDER BY a", [$idea]), 'a');
        return $who === [] ? '' : $this->say('author', ['who' => implode(', ', array_map(fn($w) => $this->label((string)$w), $who))]);
    }

    /** Что открыл или создал, и что это гласит. */
    public function tellFound(string $id): string
    {
        $out = [];
        foreach ($this->mem->rows("SELECT DISTINCT b, rel FROM rita_know_link WHERE a = ? AND rel IN ('discovered', 'created') ORDER BY b", [$id]) as $l) {
            $out[] = $this->say($l['rel'] === 'created' ? 'made' : 'found', ['idea' => $this->label((string)$l['b'])]);
            if (($st = $this->tellStates((string)$l['b'])) !== '') $out[] = $st;
            if (($lw = $this->tellLaw((string)$l['b'])) !== '') $out[] = $lw;
        }
        return implode(' ', $out);
    }

    /** Путь к знанию словами: события по порядку, у наблюдения и понимания — что именно. */
    public function tellPath(string $id): string
    {
        $e = $this->entity($id);
        $ideas = $e !== null && $e['kind'] === 'idea' ? [$id] : array_column($this->mem->rows("SELECT DISTINCT b FROM rita_know_link WHERE a = ? AND rel IN ('discovered', 'created') ORDER BY b", [$id]), 'b');
        $out = [];
        foreach ($ideas as $idea) {
            $path = $this->path((string)$idea);
            if (count($path) < 2) continue;
            $out[] = $this->say('path', ['idea' => $this->label((string)$idea)]);
            foreach ($path as $v) {
                $c = (string)($v['content'][0]['text'] ?? '');
                $out[] = $c === '' ? (string)$v['text'] : $this->say('content', ['event' => rtrim((string)$v['text'], '.'), 'content' => mb_strtolower(mb_substr($c, 0, 1)) . mb_substr($c, 1)]);
            }
        }
        return implode(' ', $out);
    }

    /** Карточка словами: кто это, годы и места, открытия и их суть; у идеи — суть и автор. */
    public function tellCard(string $id): string
    {
        $e = $this->entity($id);
        if ($e === null) return '';
        $parts = $e['kind'] === 'idea' ? [$this->tellIs($id), $this->tellStates($id), $this->tellWho($id), $this->tellLaw($id, true)]
            : [$this->tellIs($id), $this->tellProp($id, 'born'), $this->tellProp($id, 'born_in'), $this->tellProp($id, 'died'), $this->tellLived($id, true), $this->tellField($id, true), $this->tellFound($id), $this->tellWorld($id)];
        return implode(' ', array_filter($parts, fn($x) => $x !== ''));
    }

    /** Самый ранний год сущности: год рождения, иначе первое датированное по тексту событие. */
    public function firstYear(string $id): ?int
    {
        $y = $this->mem->value("SELECT y_from FROM rita_know_prop WHERE entity = ? AND attr = 'born' AND y_from IS NOT NULL LIMIT 1", [$id])
            ?? $this->mem->value("SELECT MIN(y_from) FROM rita_know_event WHERE time_by = 'text' AND (agent = ? OR id IN (SELECT event FROM rita_know_role WHERE entity = ?))", [$id, $id]);
        return $y === null || $y === false ? null : (int)$y;
    }

    /** Кто или что раньше на общей шкале времени. */
    public function tellBefore(string $a, string $b): string
    {
        foreach ([$a, $b] as $id) {
            if ($this->mem->value("SELECT 1 FROM rita_know_conflict WHERE kind = 'prop' AND subject = ? AND attr = 'born'", [$id]) !== null)
                return $this->say('disputed', ['what' => $this->term('attr', 'born'), 'name' => $this->label($id)]);
        }
        $years = [];
        foreach ([$a, $b] as $id) {
            $year = $this->mem->value("SELECT y_from FROM rita_know_prop WHERE entity = ? AND attr = 'born' AND y_from IS NOT NULL LIMIT 1", [$id]);
            if ($year === null || $year === false) return $this->say('before_unknown', ['name' => $this->label($id)]);
            $years[] = (int)$year;
        }
        [$ya, $yb] = $years;
        if ($ya === $yb) return $this->say('same', ['a' => $this->up($this->label($a)), 'b' => $this->label($b), 'wa' => $this->when($ya, null)]);
        if ($ya > $yb) { [$a, $b, $ya, $yb] = [$b, $a, $yb, $ya]; }
        return $this->say('earlier', ['a' => $this->up($this->label($a)), 'b' => $this->label($b), 'wa' => $this->when($ya, null), 'wb' => $this->when($yb, null)]);
    }

    /** Области, в которых что-то разложено, с числом единиц. */
    public function domains(): array
    {
        return $this->mem->rows("SELECT value AS domain, COUNT(DISTINCT item) AS items FROM rita_know_sort WHERE axis = 'domain' GROUP BY value ORDER BY items DESC, value");
    }
}
