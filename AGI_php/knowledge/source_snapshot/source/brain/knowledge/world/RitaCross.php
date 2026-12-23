<?php
declare(strict_types=1);

/**
 * Перекрёстные связи (Rita/docs/50-CROSS-LINKS.md, D-271r): смыслы одного слова в разных слоях знания и одинаково
 * устроенные явления разных наук. Связи не задаются «слово к слову»:
 *   1. у понятия есть рамка смысла — роли rita_cross_role (что происходит, с чем, чем, что получается, где) со значениями:
 *      вид изменения из закрытого дерева rita_cross_term (chg:*), уровень организации (sc:*) и понятия картины мира; рамки — данные источника (Luna 5.6);
 *   2. Рита поднимает значения до классов: понятие — по родам до ближайшего класса уровня (rita_cross_class), вид
 *      изменения — до корня списка или как есть;
 *   3. правила rita_cross_rule (какие роли на каком уровне должны совпасть, одно ли слово, сколько слоёв) собирают группы:
 *      семья смыслов, аналогия, омонимы;
 *   4. группа получает идентификатор из поднятых значений, член группы — код: группа#слой:класс причины;
 *   5. вердикты проверки rita_cross_verdict снимают члена (rejected) или подтверждают его; доля отвергнутых — качество
 *      правила.
 * Группы и члены — вывод этого кода (rita_cross_group, rita_cross_member), пересчитываются, когда меняются данные.
 */
final class RitaCross
{
    private array $classes = [];
    private array $terms = [];
    private array $treeRole = [];
    private array $method = [];
    private array $layerOf = [];
    /** Вердиктов к группам, которых больше нет (после правки правил), — по последней проверке. */
    public int $stale = 0;

    public function __construct(private RitaMemory $mem, private RitaWorld $world) {}

    /** Пересчитать, если изменились рамки, вердикты, правила или картина мира. → true, если пересчитано */
    public function ensure(): bool
    {
        $fp = implode('|', array_map(fn($q) => (string)$this->mem->value($q), [
            'SELECT COUNT(*) FROM rita_cross_frame', 'SELECT COUNT(*) FROM rita_cross_verdict', 'SELECT COUNT(*) FROM rita_cross_rule', "SELECT COUNT(*) FROM rita_learn_step WHERE status = 'applied'",
            'SELECT COUNT(*) FROM rita_cross_class', 'SELECT COUNT(*) FROM rita_cross_term', 'SELECT COUNT(*) FROM rita_cross_link', 'SELECT COUNT(*) FROM rita_cross_role', 'SELECT COUNT(*) FROM rita_concept', 'SELECT COUNT(*) FROM rita_domain_member']));
        if ($this->mem->value("SELECT v FROM rita_meta WHERE k = 'cross:fp'") === $fp) return false;
        $this->build();
        $this->mem->exec('REPLACE INTO rita_meta (k, v) VALUES (?, ?)', ['cross:fp', $fp]);
        return true;
    }

    /**
     * Собрать группы по правилам. $rules — подставленный набор правил (песочница шага исправления), $write = false — не
     * записывать группы. → {groups, members, by_kind, rules: {id: {members, judged, rejected, suspect}}, needs, list}
     */
    public function build(?array $rules = null, bool $write = true): array
    {
        $this->load();
        $frames = [];
        foreach ($this->mem->rows('SELECT concept, role, value FROM rita_cross_frame ORDER BY concept, role, value') as $f)
            if ($this->world->concept((string)$f['concept']) !== null) $frames[(string)$f['concept']][(string)$f['role']][] = (string)$f['value'];
        // Своё не подтверждает себя: вердикт той же дорожки, что писала рамку понятия (world:cross/<дорожка>/…), не в счёт.
        $lane = fn(string $src) => implode('/', array_slice(explode('/', $src), 0, 2));
        $frameLane = [];
        foreach ($this->mem->rows('SELECT DISTINCT concept, source FROM rita_cross_frame') as $f) $frameLane[(string)$f['concept']][$lane((string)$f['source'])] = true;
        $verdicts = [];
        foreach ($this->mem->rows('SELECT grp, concept, verdict, why, source FROM rita_cross_verdict') as $v)
            if (!isset($frameLane[(string)$v['concept']][$lane((string)$v['source'])])) $verdicts[$v['grp'] . '|' . $v['concept']][] = $v;
        $groups = []; $members = [];
        $inFamily = [];
        foreach ($rules ?? $this->rules() as $rule) {
            $spec = array_values(array_filter(array_map(fn($x) => explode(':', trim($x)), explode(',', (string)$rule['roles'])), fn($x) => $x[0] !== ''));
            $buckets = [];
            $differ = array_values(array_filter(array_map(fn($x) => explode(':', trim($x)), explode(',', (string)($rule['differ'] ?? ''))), fn($x) => $x[0] !== ''));
            if ($spec === []) {
                // Без общих ролей (омонимы): всё слово целиком — понятия с рамкой, не взятые прежними правилами слова.
                foreach (array_keys($frames) as $c) if (!isset($inFamily[$c])) { $gid = $rule['kind'] . ':' . $this->head($c); $buckets[$gid]['key'] = ''; $buckets[$gid]['cs'][] = $c; }
            } else foreach ($frames as $c => $f) {
                if ((int)$rule['same_head'] && isset($inFamily[$c])) continue;
                foreach ($this->keys($f, $spec) as $k) {
                    $gid = $rule['kind'] . ':' . ((int)$rule['same_head'] ? $this->head($c) . ':' : '') . $k;
                    $buckets[$gid]['key'] = $k; $buckets[$gid]['cs'][] = $c;
                }
            }
            foreach ($buckets as $gid => $b) {
                $cs = array_values(array_unique($b['cs']));
                $layers = array_unique(array_map(fn($c) => $this->layer($c), $cs));
                if (count($cs) < 2 || count($layers) < (int)$rule['min_layers']) continue;
                if (!(int)$rule['same_head'] && count(array_unique(array_map(fn($c) => $this->head($c), $cs))) < 2) continue;
                if ($rule['kind'] === 'analogy' && count($cs) > (int)($this->method['analogy_max'] ?? 40)) continue;
                // Вид и род — не два смысла слова («звуковая волна» — вид «волны»): из пары, где одно — вид другого, вид не берётся.
                if ((int)$rule['same_head']) {
                    $cs = array_values(array_filter($cs, fn($c) => array_filter($cs, fn($o) => $o !== $c && $this->world->isa($c, $o)) === []));
                    if (count($cs) < 2) continue;
                }
                // Связь «назван по» (rita_cross_link) — доказательство производного смысла: остаются члены, связанные с другим членом.
                if ((int)($rule['linked'] ?? 0)) {
                    $cs = array_values(array_filter($cs, fn($c) => array_filter($cs, fn($o) => $o !== $c && $this->mem->value('SELECT 1 FROM rita_cross_link WHERE (concept = ? AND origin = ?) OR (concept = ? AND origin = ?)', [$c, $o, $o, $c]) !== null) !== []));
                    if (count($cs) < 2) continue;
                }
                // Различие — условие «смыслов слова без общего ядра»: по каждой роли differ все члены попарно разные.
                foreach ($differ as $d) {
                    $vals = array_map(fn($c) => implode('+', $this->keys($frames[$c], [$d])), $cs);
                    if (in_array('', $vals, true) || count(array_unique($vals)) < count($vals)) continue 2;
                }
                $groups[$gid] = ['id' => $gid, 'kind' => (string)$rule['kind'], 'rule' => (string)$rule['id'], 'head' => (int)$rule['same_head'] ? $this->head($cs[0]) : '',
                    'core' => $this->core((string)$b['key'], $spec), 'size' => count($cs), 'layers' => count($layers)];
                // Проверяющий назвал общий смысл «смыслов слова» — группа становится семьёй с этим ядром (вердикт — знание, не только фильтр).
                $promoted = false;
                if ($rule['kind'] === 'senses' && ($mark = (string)($this->method['core_from_verdict'] ?? '')) !== '') {
                    $cores = [];
                    foreach ($cs as $c) foreach ($verdicts[$gid . '|' . $c] ?? [] as $v)
                        if ($v['verdict'] === 'wrong' && preg_match('/' . preg_quote($mark, '/') . '\s*[—-]\s*([^.;,]+)/u', (string)$v['why'], $mm)) $cores[] = trim($mm[1]);
                    if ($cores !== [] && count($cores) >= count($cs) / 2) {
                        $promoted = true;
                        $groups[$gid]['kind'] = 'family';
                        $groups[$gid]['core'] = mb_substr(array_count_values($cores) === [] ? $cores[0] : (string)array_key_first(array_count_values($cores)), 0, 200);
                    }
                }
                foreach ($cs as $c) {
                    if ((int)$rule['same_head']) $inFamily[$c] = true;
                    $agent = isset($frames[$c]['agent']) ? $this->lift($frames[$c]['agent'][0], 2) : '—';
                    $v = $verdicts[$gid . '|' . $c] ?? [];
                    $bad = array_values(array_filter($v, fn($x) => $x['verdict'] === 'wrong'));
                    $status = $promoted ? 'confirmed' : ($bad !== [] ? 'rejected' : ($v !== [] ? 'confirmed' : 'candidate'));
                    $members[] = ['grp' => $gid, 'concept' => $c, 'code' => $gid . '#' . $this->layer($c) . ':' . $agent, 'layer' => $this->layer($c), 'status' => $status,
                        'why' => $bad !== [] ? (string)$bad[0]['why'] : null, 'rule' => $promoted ? 'senses→family' : (string)$rule['id']];
                }
            }
        }
        if ($write) $this->mem->exec('DELETE FROM rita_cross_member');
        if ($write) $this->mem->exec('DELETE FROM rita_cross_group');
        if ($write) foreach ($groups as $g) $this->mem->exec('INSERT INTO rita_cross_group (id, kind, rule, head, core, size, layers) VALUES (?,?,?,?,?,?,?)',
            [$g['id'], $g['kind'], $g['rule'], $g['head'], mb_substr($g['core'], 0, 200), $g['size'], $g['layers']]);
        if ($write) foreach ($members as $m) $this->mem->exec('INSERT INTO rita_cross_member (grp, concept, code, layer, status, why) VALUES (?,?,?,?,?,?)',
            [$m['grp'], $m['concept'], mb_substr($m['code'], 0, 255), $m['layer'], $m['status'], $m['why']]);
        // Качество правил: доля отвергнутых проверкой среди проверенных членов.
        $ruleStat = [];
        foreach ($members as $m) {
            $r = &$ruleStat[$m['rule']];
            $r ??= ['members' => 0, 'judged' => 0, 'rejected' => 0];
            $r['members']++;
            if ($m['status'] !== 'candidate') $r['judged']++;
            if ($m['status'] === 'rejected') $r['rejected']++;
            unset($r);
        }
        // Не хватает слоёв: проверяющий отверг члена, у которого совпали все роли правила, — правилу не хватает различения
        // (нужна роль или уровень); проверяющий назвал общий смысл, которого нет в рамках, — рамкам не хватает роли.
        $needs = [];
        foreach ($members as $m) {
            if ($m['status'] === 'rejected' && $m['rule'] !== 'senses') $needs["правилу {$m['rule']} не хватает различения (роль или уровень класса)"][] = $m['concept'];
            if ($m['rule'] === 'senses→family') $needs['рамкам не хватает роли общего смысла (ядро назвал проверяющий)'][] = $m['concept'];
        }
        foreach ($ruleStat as &$r) $r['suspect'] = $r['judged'] > 0 && $r['rejected'] / $r['judged'] > (float)($this->method['rule_bad_share'] ?? 0.34);
        unset($r);
        return ['frames' => count($frames), 'groups' => count($groups), 'members' => count($members),
            'by_kind' => array_count_values(array_column($groups, 'kind')), 'rules' => $ruleStat, 'list' => $members, 'kinds' => array_column($groups, 'kind', 'id'), 'needs' => array_map(fn($x) => array_values(array_unique($x)), $needs)];
    }

    /**
     * Правила групп: rita_cross_rule и поверх — правки, которые предложил шаг исправления и применил руководитель
     * (rita_learn_step, область cross.rule, статус applied): роли, различие, число слоёв.
     */
    public function rules(): array
    {
        $rules = $this->mem->rows('SELECT * FROM rita_cross_rule ORDER BY n');
        try { $patches = $this->mem->rows("SELECT target, patch FROM rita_learn_step WHERE area = 'cross.rule' AND status = 'applied' ORDER BY id"); }
        catch (Throwable) { $patches = []; }
        foreach ($patches as $p) foreach ($rules as &$r) if ($r['id'] === $p['target']) $r = array_merge($r, (array)json_decode((string)$p['patch'], true));
        unset($r);
        return $rules;
    }

    /** Группы понятия с соседями (без отвергнутых). → [{id, kind, core, members: [{concept, layer, code}]}] */
    public function of(string $concept): array
    {
        $this->ensure();
        $out = [];
        foreach ($this->mem->rows("SELECT g.* FROM rita_cross_member m JOIN rita_cross_group g ON g.id = m.grp WHERE m.concept = ? AND m.status <> 'rejected' ORDER BY g.kind = 'homonym', g.kind, g.id", [$concept]) as $g) {
            $mates = $this->mem->rows("SELECT concept, layer, code FROM rita_cross_member WHERE grp = ? AND concept <> ? AND status <> 'rejected' ORDER BY layer, concept", [$g['id'], $concept]);
            if ($mates !== []) $out[] = ['id' => (string)$g['id'], 'kind' => (string)$g['kind'], 'core' => (string)$g['core'], 'members' => $mates];
        }
        return $out;
    }

    /** Отчёт проверяющему: группы слоя (или все) с членами, их сутью и кодом. */
    public function report(string $layer = '', string $kind = '', bool $unjudged = false): string
    {
        $this->ensure();
        $lines = [];
        foreach ($this->mem->rows('SELECT * FROM rita_cross_group ORDER BY kind, id') as $g) {
            if ($kind !== '' && $g['kind'] !== $kind) continue;
            $ms = $this->mem->rows('SELECT * FROM rita_cross_member WHERE grp = ? ORDER BY layer, concept', [$g['id']]);
            if ($unjudged && array_filter($ms, fn($m) => $m['status'] === 'candidate') === []) continue;
            if (array_filter($ms, fn($m) => $this->inLayer((string)$m['concept'], $layer)) === []) continue;
            $lines[] = "ГРУППА {$g['id']} — {$g['kind']}" . ($g['core'] !== '' ? ", ядро: {$g['core']}" : '') . ", членов {$g['size']}, слоёв {$g['layers']}";
            foreach ($ms as $m) {
                $ess = (string)($this->mem->value("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'essential' ORDER BY n LIMIT 1", [$m['concept']]) ?? '—');
                $lines[] = "  {$m['concept']} [{$m['layer']}] {$m['status']}: " . mb_substr($ess, 0, 160);
            }
        }
        return implode("\n", $lines);
    }

    /**
     * Что источнику описать рамками в слое: многозначные слова (одно имя — несколько понятий, хоть одно в слое) и
     * процессы и явления слоя без рамки. → [{concept, head, layer, why, essence}]
     */
    public function candidates(string $layer = '', int $limit = 300): array
    {
        $this->load();
        $framed = array_flip(array_column($this->mem->rows('SELECT DISTINCT concept FROM rita_cross_frame'), 'concept'));
        $out = [];
        $byHead = [];
        foreach ($this->mem->rows("SELECT id, head FROM rita_concept WHERE id LIKE 'obj:%' AND mods = '' AND tail = ''") as $c) $byHead[(string)$c['head']][] = (string)$c['id'];
        foreach ($byHead as $head => $ids) {
            if (count($ids) < 2) continue;
            foreach ($ids as $id) if (!isset($framed[$id]) && $this->inLayer($id, $layer)) $out[] = ['concept' => $id, 'head' => $head, 'layer' => $this->layer($id), 'why' => 'многозначное слово'];
        }
        foreach ($this->mem->rows("SELECT DISTINCT subj FROM rita_relation WHERE rel = 'is_a' AND obj IN ('obj:process', 'obj:natural_phenomenon')") as $r) {
            $id = (string)$r['subj'];
            if (isset($framed[$id]) || !$this->inLayer($id, $layer) || $this->world->concept($id) === null) continue;
            $out[] = ['concept' => $id, 'head' => (string)$this->world->concept($id)['head'], 'layer' => $this->layer($id), 'why' => 'процесс или явление'];
        }
        $out = array_slice(array_values(array_unique($out, SORT_REGULAR)), 0, $limit);
        foreach ($out as &$o) $o['essence'] = (string)($this->mem->value("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'essential' ORDER BY n LIMIT 1", [$o['concept']]) ?? '');
        return $out;
    }

    /** Проверка рамок: понятие и значения существуют, роль из списка, значения деревьев — из rita_cross_term. → [ошибка] */
    public function check(string $sourcePrefix = ''): array
    {
        $this->load();
        $roles = array_flip(array_column($this->mem->rows('SELECT id FROM rita_cross_role'), 'id'));
        $err = [];
        $hasChange = [];
        foreach ($this->mem->rows('SELECT * FROM rita_cross_frame ORDER BY concept, role') as $f) {
            if ($sourcePrefix !== '' && !str_starts_with((string)$f['source'], $sourcePrefix)) continue;
            $where = "{$f['concept']} {$f['role']} {$f['value']} ({$f['source']})";
            if ($this->world->concept((string)$f['concept']) === null) $err[] = "нет понятия: {$where}";
            if (!isset($roles[$f['role']])) $err[] = "роль не из списка rita_cross_role: {$where}";
            if ($f['role'] === 'change') $hasChange[$f['concept']] = true;
            if ($this->treeRole[$f['role']] ?? false) {
                if (($this->terms[$f['value']]['role'] ?? null) !== $f['role']) $err[] = "значение роли {$f['role']} не из её дерева rita_cross_term: {$where}";
            } elseif (isset($this->terms[$f['value']])) $err[] = "вид изменения — только в роли change: {$where}";
            elseif ($this->world->concept((string)$f['value']) === null) $err[] = "нет понятия-значения: {$where}";
        }
        // Вердикты: группа и член существуют (группы пересчитаны), вердикт — ok или wrong, у wrong — причина.
        $this->ensure();
        foreach ($this->mem->rows('SELECT * FROM rita_cross_verdict ORDER BY grp, concept') as $v) {
            if ($sourcePrefix !== '' && !str_starts_with((string)$v['source'], $sourcePrefix)) continue;
            $where = "{$v['grp']} {$v['concept']} ({$v['source']})";
            if (!in_array($v['verdict'], ['ok', 'wrong'], true)) $err[] = "вердикт не ok и не wrong: {$where}";
            if ($v['verdict'] === 'wrong' && trim((string)$v['why']) === '') $err[] = "у вердикта wrong нет причины: {$where}";
            // Группы, которой больше нет (правила изменились), — вердикт устарел, не ошибка; член не той группы — ошибка.
            if ($this->mem->value('SELECT 1 FROM rita_cross_group WHERE id = ?', [$v['grp']]) === null) { $this->stale++; continue; }
            // Член выпал из группы по правке правил (понятие с рамкой есть) — вердикт устарел; понятия без рамки — ошибка.
            if ($this->mem->value('SELECT 1 FROM rita_cross_member WHERE grp = ? AND concept = ?', [$v['grp'], $v['concept']]) === null) {
                if ($this->mem->value('SELECT 1 FROM rita_cross_frame WHERE concept = ?', [$v['concept']]) !== null) { $this->stale++; continue; }
                $err[] = "нет такого члена группы (смотри --report): {$where}";
            }
        }
        foreach ($this->mem->rows('SELECT DISTINCT concept, source FROM rita_cross_frame') as $f)
            if (($sourcePrefix === '' || str_starts_with((string)$f['source'], $sourcePrefix)) && !isset($hasChange[$f['concept']])) $err[] = "у рамки нет роли change: {$f['concept']} ({$f['source']})";
        return array_values(array_unique($err));
    }

    /** Поднятые значения роли рамки понятия (для вектора сущности, RitaVector): роль-дерево — по уровню дерева, понятия — до класса. */
    public function frameValues(string $concept, string $role, int $level): array
    {
        $this->load();
        $vals = array_column($this->mem->rows('SELECT DISTINCT value FROM rita_cross_frame WHERE concept = ? AND role = ?', [$concept, $role]), 'value');
        return array_values(array_unique(array_map(fn($v) => ($this->treeRole[$role] ?? false) ? $this->termAt((string)$v, $level) : $this->lift((string)$v, $level), $vals)));
    }

    /** Ближайший класс уровня по родам (публично — для вектора сущности). */
    public function classOf(string $concept, int $level): string { $this->load(); return $this->lift($concept, $level); }

    /** Понятие в слое: $layer — пусто (все) или список начал слоёв через запятую («society,culture,science.mathematics»). */
    private function inLayer(string $c, string $layer): bool
    {
        if ($layer === '') return true;
        foreach (explode(',', $layer) as $p) if (($p = trim($p)) !== '' && str_starts_with($this->layer($c), $p)) return true;
        return false;
    }

    /** Слой знания понятия: две верхние ступени его самой глубокой области (science.geology), иначе world. */
    public function layer(string $c): string
    {
        if (isset($this->layerOf[$c])) return $this->layerOf[$c];
        $this->load();
        $d = (string)($this->mem->value('SELECT domain FROM rita_domain_member WHERE concept = ? ORDER BY LENGTH(domain) DESC, domain LIMIT 1', [$c]) ?? '');
        return $this->layerOf[$c] = $d === '' ? 'world' : implode('.', array_slice(explode('.', substr($d, 4)), 0, max(1, (int)($this->method['layer_depth'] ?? 2))));
    }

    // ── Подъём значений ────────────────────────────────────────────────────────────────────────────────────────

    private function load(): void
    {
        if ($this->terms !== []) return;
        foreach ($this->mem->rows('SELECT concept, level FROM rita_cross_class') as $r) $this->classes[(int)$r['level']][(string)$r['concept']] = true;
        foreach ($this->mem->rows('SELECT id, role, parent, title_ru FROM rita_cross_term') as $r) $this->terms[(string)$r['id']] = $r;
        foreach ($this->mem->rows('SELECT id, tree FROM rita_cross_role') as $r) $this->treeRole[(string)$r['id']] = (int)$r['tree'] === 1;
        $this->method = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'cross.method' AND version = 1"), 'dir', 'key_name');
    }

    /** Ключи понятия по правилу: произведение поднятых значений ролей правила (у роли может быть несколько значений). */
    private function keys(array $frame, array $spec): array
    {
        $keys = [''];
        foreach ($spec as [$role, $level]) {
            if (!isset($frame[$role])) return [];
            $vals = array_values(array_unique(array_map(fn($v) => ($this->treeRole[$role] ?? false) ? $this->termAt($v, (int)$level) : $this->lift($v, (int)$level), $frame[$role])));
            $next = [];
            foreach ($keys as $k) foreach ($vals as $v) $next[] = ($k === '' ? '' : $k . '/') . $v;
            $keys = $next;
        }
        return $keys;
    }

    /** Понятие → ближайший класс уровня по родам (само понятие, если класса нет). */
    private function lift(string $v, int $level): string
    {
        foreach (array_merge([$v], $this->world->genera($v)) as $g) if (isset($this->classes[$level][$g])) return $g;
        return $v;
    }

    /** Значение из закрытого дерева: уровень 0 — корень, 1 — как есть, n — n-я ступень от корня (не глубже значения). */
    private function termAt(string $v, int $level): string
    {
        $path = [$v];
        for ($i = 0; $i < 12 && ($this->terms[$path[0]]['parent'] ?? '') !== ''; $i++) array_unshift($path, (string)$this->terms[$path[0]]['parent']);
        return $level === 1 ? $v : ($level === 0 ? $path[0] : $path[min($level - 1, count($path) - 1)]);
    }

    private function head(string $c): string { return (string)($this->world->concept($c)['head'] ?? $c); }

    /** Ядро группы словами: вид изменения и классы ролей правила («унос вещества: металл»). */
    private function core(string $key, array $spec): string
    {
        $parts = $key === '' ? [] : explode('/', $key);
        $out = [];
        foreach ($spec as $i => [$role]) {
            $v = $parts[$i] ?? '';
            if ($this->treeRole[$role] ?? false) $out[] = (string)($this->terms[$v]['title_ru'] ?? $v);
            elseif (($c = $this->world->concept($v)) !== null) $out[] = (string)$c['head'];   // главное слово: признаки в базе — леммы, без согласования
        }
        return implode(': ', array_filter($out));
    }
}
