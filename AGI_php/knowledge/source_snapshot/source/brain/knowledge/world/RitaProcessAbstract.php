<?php
declare(strict_types=1);

/**
 * Процессы как система систем и высокая абстракция (Rita/docs/60-PROCESS-ABSTRACTION.md, D-295r).
 *
 * Дерево процессов: конкретный процесс (proc:rope_rupture) → его род (rita_process_link is_a) → абстрактная схема
 * (proc:a_failure → proc:a_threshold → proc:a_change). Мосты в картину мира: понятие дерева (concept), событие причинной
 * цепи (event), закон (law), стадия целого (part_of), причины (causes, enables, prevents). Динамика сущности —
 * переходы её состояний (rita_state_trans) с наследованием по родам.
 *
 * Абстракция двумя путями, которые сверяются (нестыковка — сомнение, а не молчание):
 *   объявленная — связи is_a и отображение величин на схему (rita_process_map) от Luna;
 *   выведенная — по устройству процесса (signature): переход «величина > величина-предел» — порог, «≤ 0» — убыль,
 *   правило «x = x + … · dt» — накопление, «q − r·q·dt» — затухание. Правила подписи — данные (rita_order abstract.sig).
 * Аналогия (теория отображения структур, Gentner 1983): у двух процессов — ближайшая общая схема и выравнивание величин
 * через неё: «натяжение троса ↔ температура льда (q), разрывная нагрузка ↔ температура плавления (q_limit)».
 */
final class RitaProcessAbstract
{
    private array $cache = [];

    public function __construct(private RitaMemory $mem, private ?RitaWorld $world = null) {}

    private function memo(string $key, callable $f): mixed
    {
        $g = $this->mem->tableGen('rita_process_link') . '|' . $this->mem->tableGen('rita_process');
        if (($this->cache['@'] ?? null) !== $g) $this->cache = ['@' => $g];
        return $this->cache[$key] ??= $f();
    }

    public function process(string $id): ?array
    {
        return $this->memo("p:{$id}", fn() => $this->mem->row('SELECT * FROM rita_process WHERE id = ?', [$id]));
    }

    public function name(string $id): string { return (string)($this->process($id)['name_ru'] ?? $id); }

    public function isSchema(string $id): bool { return ($this->process($id)['kind'] ?? '') === 'schema'; }

    /** Связи процесса: [rel => [target…]]. */
    public function links(string $id): array
    {
        return $this->memo("l:{$id}", function () use ($id) {
            $out = [];
            foreach ($this->mem->rows('SELECT rel, target FROM rita_process_link WHERE process = ? ORDER BY rel, target', [$id]) as $r) $out[(string)$r['rel']][] = (string)$r['target'];
            return $out;
        });
    }

    /** Обратные связи: кто ссылается на процесс данным видом связи (виды is_a — подвиды, causes — причины). */
    public function incoming(string $id, string $rel): array
    {
        return $this->memo("in:{$rel}:{$id}", fn() => array_column($this->mem->rows('SELECT process FROM rita_process_link WHERE rel = ? AND target = ? ORDER BY process', [$rel, $id]), 'process'));
    }

    /** Все роды процесса по is_a, ближние первыми (поиск в ширину, без повторов). */
    public function ancestors(string $id): array
    {
        return $this->memo("a:{$id}", function () use ($id) {
            $out = []; $q = [$id]; $seen = [$id => true];
            while ($q !== [] && count($out) < 60) {
                $p = array_shift($q);
                foreach ($this->links($p)['is_a'] ?? [] as $t) if (!isset($seen[$t])) { $seen[$t] = true; $out[] = $t; $q[] = $t; }
            }
            return $out;
        });
    }

    /** Глубина каждого рода (сколько шагов is_a вверх). */
    private function depths(string $id): array
    {
        $d = [$id => 0]; $q = [$id];
        while ($q !== []) { $p = array_shift($q); foreach ($this->links($p)['is_a'] ?? [] as $t) if (!isset($d[$t])) { $d[$t] = $d[$p] + 1; $q[] = $t; } }
        return $d;
    }

    /** Абстрактные схемы процесса (proc:a_*), ближние первыми. */
    public function schemas(string $id): array
    {
        return array_values(array_filter($this->ancestors($id), fn($p) => $this->isSchema($p)));
    }

    /** Все конкретные процессы под схемой или родом (вниз по is_a). */
    public function descendants(string $id): array
    {
        $out = []; $q = [$id]; $seen = [$id => true];
        while ($q !== [] && count($out) < 500) {
            $p = array_shift($q);
            foreach ($this->incoming($p, 'is_a') as $c) if (!isset($seen[$c])) { $seen[$c] = true; $out[] = $c; $q[] = $c; }
        }
        return $out;
    }

    /** Ближайшие общие роды двух процессов: наименьшая сумма глубин; схема-корень a_change — только если иного нет. */
    public function common(string $a, string $b): array
    {
        $da = $this->depths($a); $db = $this->depths($b);
        $both = array_intersect_key($da, $db);
        if ($both === []) return [];
        $score = [];
        foreach ($both as $p => $_) $score[$p] = $da[$p] + $db[$p];
        asort($score);
        $best = reset($score);
        // Не повторять общий род, который лежит выше другого найденного общего.
        $top = array_keys(array_filter($score, fn($s) => $s === $best));
        foreach (array_keys($score) as $p) if (!in_array($p, $top, true) && array_intersect($top, $this->descendants($p)) === []) $top[] = $p;
        return $top;
    }

    /**
     * Сжатие сцены в абстракцию долговременной памяти (прямой путь: текст → сущности → слои → абстракция). Слова уходят;
     * остаются процесс, схемы, исход, роли и отношение величины к пределу. Тот же процесс с тем же исходом — ещё один
     * пример: класс роли обобщается до ближайшего общего рода всех примеров (тягач, трактор → машина).
     * @param array $sc результат RitaProcessScene::build
     * @return list<string> адреса записей abs:*
     */
    public function compress(array $sc, string $text = ''): array
    {
        $ids = [];
        foreach ($sc['processes'] ?? [] as $pc) {
            // Неполный опыт (не хватило величин) — не знание: в долговременную память не идёт.
            if (($pc['roles'] ?? []) === [] || ($pc['missing'] ?? []) !== []) continue;
            $proc = (string)$pc['process'];
            $outcome = '';
            foreach ($pc['state'] ?? [] as $role => $st) { $outcome = "{$role}:{$st}"; break; }
            $id = 'abs:' . substr($proc, 5) . ($outcome !== '' ? ':' . substr(md5($outcome), 0, 6) : '');
            $old = $this->mem->row('SELECT * FROM rita_abstract_mem WHERE id = ?', [$id]);
            $roles = $old !== null ? (json_decode((string)$old['roles'], true) ?: []) : [];
            foreach ($pc['roles'] as $role => $c) $roles[$role] = isset($roles[$role]) ? $this->lift((string)$roles[$role], (string)$c) : (string)$c;
            $ex = $old !== null ? (json_decode((string)$old['examples'], true) ?: []) : [];
            $ex[] = ['text' => mb_substr($text, 0, 200), 'env' => (string)($sc['env'] ?? ''), 'roles' => $pc['roles'], 'set' => $pc['set'] ?? []];
            $ex = array_slice($ex, -5);
            $this->mem->exec('REPLACE INTO rita_abstract_mem (id, process, schemas, outcome, roles, ratio, seen, examples, at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $id, $proc, implode(',', $this->schemas($proc)), $outcome, json_encode($roles, JSON_UNESCAPED_UNICODE), $this->ratio($pc),
                (int)($old['seen'] ?? 0) + 1, json_encode($ex, JSON_UNESCAPED_UNICODE), date('c')]);
            $ids[] = $id;
        }
        return $ids;
    }

    /** Ближайший общий род двух понятий (обобщение роли); общего нет — вещь. */
    private function lift(string $a, string $b): string
    {
        if ($a === $b || $this->world === null) return $a;
        if ($this->world->isa($b, $a)) return $a;
        if ($this->world->isa($a, $b)) return $b;
        foreach ($this->world->genera($a) as $g) if ($this->world->isa($b, $g)) return $g;
        return 'obj:thing';
    }

    /** Отношение величины к пределу в момент перехода — через отображение на схему порога (q / q_limit). */
    private function ratio(array $pc): ?float
    {
        $vals = $pc['values'] ?? [];
        foreach ($this->schemas((string)$pc['process']) as $s) {
            $m = $this->mapping((string)$pc['process'], $s);
            if (isset($m['object.q'], $m['object.q_limit'], $vals[$m['object.q']], $vals[$m['object.q_limit']]) && (float)$vals[$m['object.q_limit']] != 0.0)
                return round((float)$vals[$m['object.q']] / (float)$vals[$m['object.q_limit']], 4);
        }
        return null;
    }

    /** Запись долговременной памяти абстракций. */
    public function recall(string $id): ?array
    {
        $r = $this->mem->row('SELECT * FROM rita_abstract_mem WHERE id = ?', [$id]);
        if ($r === null) return null;
        $r['roles'] = json_decode((string)$r['roles'], true) ?: [];
        $r['examples'] = json_decode((string)$r['examples'], true) ?: [];
        $r['schemas'] = array_values(array_filter(explode(',', (string)$r['schemas'])));
        return $r;
    }

    /** Все абстракции памяти, частые первыми. */
    public function memory(int $limit = 20): array
    {
        return array_map(fn($r) => $this->recall((string)$r['id']), $this->mem->rows('SELECT id FROM rita_abstract_mem ORDER BY seen DESC, at DESC LIMIT ' . max(1, $limit)));
    }

    /** Отображение величин процесса на схему: [asym => csym]; нет своего — от ближайшего рода, у которого есть. */
    public function mapping(string $proc, string $schema): array
    {
        foreach ([$proc, ...$this->ancestors($proc)] as $p) {
            if ($p === $schema) return [];
            $rows = $this->mem->rows('SELECT asym, csym FROM rita_process_map WHERE process = ? AND schema_id = ?', [$p, $schema]);
            if ($rows !== []) return array_column($rows, 'csym', 'asym');
        }
        return [];
    }

    /** Название величины процесса: роль (её название) и параметр (rita_param_sym), иначе — как есть. */
    public function symTitle(string $proc, string $sym): string
    {
        [$role, $q] = array_pad(explode('.', $sym, 2), 2, '');
        $rt = (string)($this->mem->value('SELECT title_ru FROM rita_process_role WHERE process = ? AND role = ?', [$proc, $role]) ?? $role);
        $qt = $this->mem->value('SELECT title_ru FROM rita_param_sym WHERE sym = ? LIMIT 1', [$q]);
        return $qt !== null ? "{$qt} ({$rt})" : "{$q} ({$rt})";
    }

    /**
     * Аналогия двух процессов: общая схема и выравнивание величин через неё.
     * → [{schema, name, pairs: [{asym, a, b}]}]
     */
    public function analogy(string $a, string $b): array
    {
        $out = [];
        foreach ($this->common($a, $b) as $s) {
            $ma = $this->mapping($a, $s); $mb = $this->mapping($b, $s);
            $pairs = [];
            foreach ($ma as $asym => $ca) if (isset($mb[$asym])) $pairs[] = ['asym' => $asym, 'a' => $ca, 'b' => $mb[$asym]];
            $out[] = ['schema' => $s, 'name' => $this->name($s), 'note' => (string)($this->process($s)['note_ru'] ?? ''), 'pairs' => $pairs];
        }
        return $out;
    }

    /**
     * Выведенная абстракция — по устройству процесса. Правила подписи — rita_order abstract.sig: key_name — вид
     * признака (trigger_gt_param, trigger_le_zero, rule_self_add, rule_self_decay), dir — схема.
     */
    public function signature(string $proc): array
    {
        $role = fn(string $s) => explode('.', $s, 2)[0];
        $defined = array_column($this->mem->rows('SELECT sym FROM rita_process_rule WHERE process = ?', [$proc]), 'sym');
        $marks = [];
        foreach ($this->mem->rows('SELECT cond FROM rita_process_trigger WHERE process = ?', [$proc]) as $t) {
            $c = trim((string)$t['cond']);
            if (preg_match('/^([a-z]+\.[A-Za-z_0-9]+)\s*(>=|>)\s*([a-z]+\.[A-Za-z_0-9]+)$/', $c, $m) && !in_array($m[3], $defined, true)) $marks['trigger_gt_param'] = true;
            if (preg_match('/^[a-z]+\.[A-Za-z_0-9]+\s*(<=|<)\s*0$/', $c)) $marks['trigger_le_zero'] = true;
        }
        foreach ($this->mem->rows('SELECT sym, expr FROM rita_process_rule WHERE process = ?', [$proc]) as $r) {
            $s = preg_quote((string)$r['sym'], '/');
            $e = str_replace(' ', '', (string)$r['expr']);
            if (preg_match("/^(max\(0,)?{$s}-[^+]*\*{$s}\*dt\)?$/", $e)) $marks['rule_self_decay'] = true;
            elseif (preg_match("/^{$s}\+.*\*dt$/", $e)) $marks['rule_self_add'] = true;
        }
        $out = [];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'abstract.sig' AND version = 1 ORDER BY n") as $r)
            if (isset($marks[$r['key_name']])) $out[] = (string)$r['dir'];
        return array_values(array_unique($out));
    }

    /**
     * Сверка объявленной и выведенной абстракции по всем процессам (кроме схем): выведенная схема, которой нет среди
     * родов процесса, — нестыковка (недостающая связь is_a или неверное правило подписи).
     * → [{process, inferred, declared}]
     */
    public function audit(string $like = '%'): array
    {
        $out = [];
        foreach ($this->mem->rows("SELECT id FROM rita_process WHERE kind <> 'schema' AND source LIKE ? ORDER BY id", [$like]) as $p) {
            $id = (string)$p['id'];
            $anc = $this->ancestors($id);
            $miss = array_values(array_filter($this->signature($id), fn($s) => !in_array($s, $anc, true) && array_intersect($this->descendants($s), $anc) === [] && !in_array($s, array_merge(...array_map(fn($x) => $this->ancestors($x), $anc ?: [$id])), true)));
            if ($miss !== [] || $anc === []) $out[] = ['process' => $id, 'inferred' => $miss, 'declared' => $this->schemas($id)];
        }
        return $out;
    }

    /** Процессы, которые называет понятие дерева: обратная связь concept (и роды понятия). */
    public function byConcept(string $concept): array
    {
        return $this->incoming($concept, 'concept');
    }

    /**
     * Динамика сущности: переходы её состояний (с родов — наследование) и процессы, в которых она может играть роль
     * (класс роли — она сама или её род), и процессы, которые она претерпевает (undergoes → понятие → процесс).
     * → {states: [{from, to, process, cond_ru, cond, reversible, via}], roles: [{process, role, title}], undergoes: [proc]}
     */
    public function entityDynamics(string $concept): array
    {
        $ids = [$concept, ...($this->world?->genera($concept) ?? [])];
        $states = []; $seen = [];
        foreach ($ids as $c) foreach ($this->mem->rows('SELECT * FROM rita_state_trans WHERE class = ? ORDER BY from_state, to_state', [$c]) as $s) {
            $k = $s['from_state'] . '>' . $s['to_state'];
            if (isset($seen[$k])) continue;
            $seen[$k] = true;
            $states[] = ['from' => (string)$s['from_state'], 'to' => (string)$s['to_state'], 'process' => (string)$s['process'], 'cond_ru' => (string)$s['cond_ru'], 'cond' => (string)$s['cond'], 'reversible' => (int)$s['reversible'], 'via' => $c];
        }
        $roles = [];
        $ph = implode(',', array_fill(0, count($ids), '?'));
        foreach ($this->mem->rows("SELECT r.process, r.role, r.title_ru FROM rita_process_role r JOIN rita_process p ON p.id = r.process WHERE p.kind <> 'schema' AND r.class IN ({$ph}) AND r.class <> 'obj:thing' ORDER BY r.process", $ids) as $r)
            $roles[] = ['process' => (string)$r['process'], 'role' => (string)$r['role'], 'title' => (string)$r['title_ru']];
        $und = [];
        if ($this->world !== null) foreach ($ids as $c) foreach ($this->world->relations($c, 'undergoes') as $r) foreach ($this->byConcept((string)$r['obj']) as $p) $und[$p] = true;
        return ['states' => $states, 'roles' => $roles, 'undergoes' => array_keys($und)];
    }

    /** Цепочка причин вперёд от процесса (causes, enables) — до глубины. */
    public function consequences(string $proc, int $depth = 4): array
    {
        $out = []; $q = [[$proc, 0]]; $seen = [$proc => true];
        while ($q !== []) {
            [$p, $d] = array_shift($q);
            if ($d >= $depth) continue;
            foreach (['causes', 'enables', 'prevents'] as $rel) foreach ($this->links($p)[$rel] ?? [] as $t) {
                $out[] = ['from' => $p, 'rel' => $rel, 'to' => $t, 'depth' => $d + 1];
                if (!isset($seen[$t])) { $seen[$t] = true; $q[] = [$t, $d + 1]; }
            }
        }
        return $out;
    }

    /** Процесс по названию из текста: совпадение основ слов названия (без окончаний) — лучший по доле совпавших. */
    public function find(string $text): ?string
    {
        $stem = fn(string $w) => mb_substr($w, 0, max(4, mb_strlen($w) - 2));
        $words = preg_split('/[^\p{L}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if ($words === []) return null;
        $best = null; $bs = 0.0;
        foreach ($this->memo('names', fn() => $this->mem->rows('SELECT id, name_ru FROM rita_process ORDER BY id')) as $p) {
            $nw = preg_split('/[^\p{L}]+/u', mb_strtolower((string)$p['name_ru']), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            if ($nw === []) continue;
            $hit = 0;
            foreach ($nw as $n) foreach ($words as $w) if (mb_substr($w, 0, 4) === mb_substr($n, 0, 4) && (str_starts_with($w, $stem($n)) || str_starts_with($n, $stem($w)))) { $hit++; break; }
            $score = $hit / count($nw) + ($hit === count($nw) ? 0.5 : 0) + $hit * 0.01;
            if ($hit > 0 && $score > $bs) { $bs = $score; $best = (string)$p['id']; }
        }
        return $bs >= 1.0 ? $best : null;
    }
}
