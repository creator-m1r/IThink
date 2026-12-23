<?php
declare(strict_types=1);

/**
 * Вывод и открытие правил (Rita/docs/07-THINKING.md, раздел 6а; D-227l).
 *
 *   run()      — прямой вывод по включённым правилам (rita_infer_rule: kb и learned) до неподвижной точки (не больше
 *                трёх кругов): каждое новое следствие — в rita_derived с правилом и доказательством. Посылки — только
 *                известное (kb, confirmed) и выведенное правилами человека; на гипотезу вывод не опирается (07, раздел 6).
 *   discover() — Рита сама ищет закономерности в своём графе: «r1(X,Y), r2(Y,Z) → r3(X,Z)» и «r1(X,Y) → r2(Y,X)».
 *                Для каждой — сколько раз тело верно (total) и сколько раз вместе с головой (support), точной дробью.
 *                Поддержка не меньше MIN_SUPPORT и точность не меньше 4/5 — learned; не меньше 3 и 3/5 — candidate.
 *   explain()  — откуда выведенное: правило и посылки.
 *
 * Знание о связи — в rita_relation; rita_derived пересчитывается целиком при каждом run(): вывод воспроизводим.
 */
final class RitaInfer
{
    public const MIN_SUPPORT = 5;
    /** Связи, по которым ищутся закономерности: вещественные отношения графа (род — отдельно, наследованием). */
    private const MINE = ['has_part', 'part_of', 'made_of', 'made_from', 'lives_in', 'eats', 'used_for', 'works_in', 'uses_tool', 'has_quality', 'gives', 'needs', 'serves'];

    /** @var array<string, list<array{0:string,1:string}>> известные факты по связи: rel → [[subj, obj]] */
    private array $facts = [];
    /** @var array<string, string> адрес источника каждого факта */
    private array $index = [];
    /** Проверенные родовые связи и их реальные адреса для доказательства. */
    private array $parents = [];

    public function __construct(private RitaMemory $mem, private RitaWorld $world) {}

    /** Разбор строки правила: «r(X,Y), r(Y,Z)» → [[rel, a, b], …]. */
    public static function atoms(string $s): array
    {
        if (!preg_match('/^\s*[a-z_]+\(\s*[A-Za-z0-9_:.-]+\s*,\s*[A-Za-z0-9_:.-]+\s*\)(?:\s*,\s*[a-z_]+\(\s*[A-Za-z0-9_:.-]+\s*,\s*[A-Za-z0-9_:.-]+\s*\))*\s*$/D', $s)) return [];
        preg_match_all('/([a-z_]+)\(\s*([A-Za-z0-9_:.-]+)\s*,\s*([A-Za-z0-9_:.-]+)\s*\)/', $s, $m, PREG_SET_ORDER);
        return array_map(fn($x) => [$x[1], $x[2], $x[3]], $m);
    }

    private static function isVar(string $t): bool { return (bool)preg_match('/^[A-Z]$/', $t); }

    /** Известное: kb и confirmed (на гипотезы и самоизученное без проверки вывод не опирается). */
    private function load(): void
    {
        $this->facts = []; $this->index = []; $this->parents = [];
        foreach ($this->mem->rows("SELECT subj, rel, obj FROM rita_relation WHERE status IN ('kb', 'confirmed') ORDER BY subj, rel, n, obj") as $r) {
            if ($r['rel'] === 'is_a') $this->parents[$r['subj']][] = [(string)$r['obj'], "rita_relation:{$r['subj']}|is_a|{$r['obj']}"];
            else $this->add((string)$r['subj'], (string)$r['rel'], (string)$r['obj']);
        }
    }

    /** Проверенные предки в ширину с путями; непроверенные роды не являются посылками вывода. */
    private function trustedAncestors(string $id): array
    {
        $paths = [$id => []]; $queue = [$id]; $budget = 200;
        while ($queue && $budget-- > 0) {
            $cur = array_shift($queue);
            foreach ($this->parents[$cur] ?? [] as [$g, $address]) {
                if (isset($paths[$g])) continue;
                $paths[$g] = [...$paths[$cur], $address];
                $queue[] = $g;
            }
        }
        return $paths;
    }

    private function add(string $s, string $r, string $o, bool $derived = false): bool
    {
        $k = "{$s}|{$r}|{$o}";
        if (isset($this->index[$k])) return false;
        $this->index[$k] = ($derived ? 'rita_derived:' : 'rita_relation:') . $k;
        $this->facts[$r][] = [$s, $o];
        return true;
    }

    /** Подстановки, при которых верно тело правила. → list<array{0: array<string,string>, 1: list<string>}> (связки, доказательство) */
    private function match(array $body, array $bind = [], array $proof = []): array
    {
        if ($body === []) return [[$bind, $proof]];
        [$rel, $a, $b] = array_shift($body);
        $ga = self::isVar($a) ? ($bind[$a] ?? null) : $a; $gb = self::isVar($b) ? ($bind[$b] ?? null) : $b;
        $out = [];
        if ($rel === 'is_a') {
            // Род — с родами по цепочке. Подлежащее должно быть известно; род-переменная перебирает роды понятия вверх.
            if ($ga === null) return [];
            $paths = $this->trustedAncestors($ga);
            if ($gb !== null) return isset($paths[$gb]) ? $this->match($body, $bind, [...$proof, ...$paths[$gb]]) : [];
            unset($paths[$ga]);
            foreach ($paths as $g => $path) {
                if ($g === 'obj:world') continue;
                foreach ($this->match($body, [...$bind, $b => $g], [...$proof, ...$path]) as $x) $out[] = $x;
            }
            return $out;
        }
        foreach ($this->facts[$rel] ?? [] as [$s, $o]) {
            if (($ga !== null && $s !== $ga) || ($gb !== null && $o !== $gb)) continue;
            $nb = $bind;
            if (self::isVar($a)) $nb[$a] = $s;
            if (self::isVar($b)) { if (isset($nb[$b]) && $nb[$b] !== $o) continue; $nb[$b] = $o; }
            foreach ($this->match($body, $nb, [...$proof, $this->index["{$s}|{$rel}|{$o}"]]) as $x) $out[] = $x;
            if (count($out) > 20000) break;
        }
        return $out;
    }

    /**
     * Прямой вывод. → ['rules' => n, 'derived' => n, 'hypothesis' => n, 'by_rule' => [id => n]]
     */
    public function run(int $rounds = 3): array
    {
        // Посылки и новая таблица вывода относятся к одному снимку. Внешнюю транзакцию не завершаем.
        $pdo = $this->mem->pdo;
        $outer = $pdo->inTransaction();
        if ($outer) $pdo->exec('SAVEPOINT rita_infer_run'); else $pdo->beginTransaction();
        try {
            $result = $this->calculate($rounds);
            if ($outer) $pdo->exec('RELEASE SAVEPOINT rita_infer_run'); else $pdo->commit();
            return $result;
        } catch (Throwable $e) {
            if ($outer) {
                $pdo->exec('ROLLBACK TO SAVEPOINT rita_infer_run');
                $pdo->exec('RELEASE SAVEPOINT rita_infer_run');
            } elseif ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }

    private function calculate(int $rounds): array
    {
        $this->load();
        $rules = $this->mem->rows("SELECT id, body, head, status FROM rita_infer_rule WHERE status IN ('kb', 'learned') ORDER BY status, id");
        $this->mem->exec('DELETE FROM rita_derived');
        // Самые общие корни (материал, изделие, живое — rita_order rel.generic_roots) в следствии бессодержательны:
        // «боёк сделан из материала».
        $roots = array_flip(array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'rel.generic_roots' AND version = 1"), 'key_name'));
        $roots['obj:material'] = true; $roots['obj:world'] = true;
        $made = []; $by = [];
        for ($round = 0; $round < $rounds; $round++) {
            $new = 0;
            foreach ($rules as $r) {
                $heads = self::atoms((string)$r['head']); $body = self::atoms((string)$r['body']);
                if (count($heads) !== 1 || $body === []) continue;
                $head = $heads[0];
                $status = $r['status'] === 'kb' ? 'derived' : 'hypothesis';
                foreach ($this->match($body) as [$bind, $proof]) {
                    [$hr, $ha, $hb] = $head;
                    $s = self::isVar($ha) ? ($bind[$ha] ?? null) : $ha; $o = self::isVar($hb) ? ($bind[$hb] ?? null) : $hb;
                    if ($s === null || $o === null || $s === $o || isset($roots[$o]) || isset($roots[$s])) continue;
                    if ($hr === 'is_a' ? isset($this->trustedAncestors($s)[$o]) : isset($this->index["{$s}|{$hr}|{$o}"])) continue;   // уже достоверно известно
                    if ($hr !== 'is_a' && $hr !== 'serves' && !$this->world->linkTypeOk($s, $hr, $o)) continue;
                    $k = "{$s}|{$hr}|{$o}";
                    if (isset($made[$k])) {
                        // Гипотеза могла появиться раньше многошагового доказательства в следующем круге.
                        if ($made[$k][3] !== 'hypothesis' || $status !== 'derived') continue;
                        $oldRule = $made[$k][4];
                        if (--$by[$oldRule] === 0) unset($by[$oldRule]);
                    }
                    $ruleRevision = 'rule_revision:' . RitaWorld::inferRuleRevision((string)$r['body'], (string)$r['head']);
                    $made[$k] = [$s, $hr, $o, $status, (string)$r['id'], implode(';', [...$proof, $ruleRevision])];
                    $by[$r['id']] = ($by[$r['id']] ?? 0) + 1;
                    // На выведенное правилом человека опираются следующие круги; на гипотезу — нет.
                    if ($status === 'derived') {
                        if ($hr === 'is_a') $this->parents[$s][] = [$o, "rita_derived:{$s}|is_a|{$o}"];
                        else $this->add($s, $hr, $o, true);
                        $new++;
                    }
                }
            }
            if ($new === 0) break;
        }
        foreach ($made as $x) $this->mem->exec('INSERT INTO rita_derived (subj, rel, obj, status, rule, proof) VALUES (?, ?, ?, ?, ?, ?)', $x);
        $cnt = array_count_values(array_column($made, 3));
        return ['rules' => count($rules), 'derived' => $cnt['derived'] ?? 0, 'hypothesis' => $cnt['hypothesis'] ?? 0, 'by_rule' => $by];
    }

    /**
     * Открытие правил по своему графу. Шаблоны: обратная связь «r1(X,Y) → r2(Y,X)» и цепочка «r1(X,Y), r2(Y,Z) →
     * r3(X,Z)». Правило с той же головой и телом, что у правила человека, не дублируется. → список найденного
     */
    public function discover(): array
    {
        $this->load();
        $known = [];
        foreach ($this->mem->rows('SELECT body, head FROM rita_infer_rule') as $r) $known[self::norm((string)$r['body'], (string)$r['head'])] = true;
        $by = []; foreach (self::MINE as $r) foreach ($this->facts[$r] ?? [] as [$s, $o]) { $by[$r]['s'][$s][] = $o; $by[$r]['o'][$o][] = $s; }
        $has = fn(string $r, string $s, string $o) => isset($this->index["{$s}|{$r}|{$o}"]);
        $found = [];
        // Обратная связь: r1(X,Y) → r2(Y,X).
        foreach (self::MINE as $r1) foreach (self::MINE as $r2) {
            $total = 0; $sup = 0;
            foreach ($this->facts[$r1] ?? [] as [$s, $o]) { $total++; if ($has($r2, $o, $s)) $sup++; }
            $found[] = ["{$r1}(X,Y)", "{$r2}(Y,X)", $sup, $total];
        }
        // Цепочка: r1(X,Y), r2(Y,Z) → r3(X,Z).
        foreach (self::MINE as $r1) foreach (self::MINE as $r2) {
            $pairs = [];
            foreach ($this->facts[$r1] ?? [] as [$x, $y]) foreach ($by[$r2]['s'][$y] ?? [] as $z) if ($x !== $z) $pairs["{$x}|{$z}"] = [$x, $z];
            if (count($pairs) < self::MIN_SUPPORT) continue;
            foreach (self::MINE as $r3) {
                $sup = 0;
                foreach ($pairs as [$x, $z]) if ($has($r3, $x, $z)) $sup++;
                $found[] = ["{$r1}(X,Y), {$r2}(Y,Z)", "{$r3}(X,Z)", $sup, count($pairs)];
            }
        }
        $out = [];
        foreach ($found as [$body, $head, $sup, $total]) {
            if ($total === 0 || isset($known[self::norm($body, $head)])) continue;
            // Точность — дробью: sup/total ≥ 4/5 — выучено, ≥ 3/5 — кандидат.
            $status = $sup >= self::MIN_SUPPORT && 5 * $sup >= 4 * $total ? 'learned' : ($sup >= 3 && 5 * $sup >= 3 * $total ? 'candidate' : null);
            if ($status === null) continue;
            $id = 'auto:' . substr(sha1($body . '->' . $head), 0, 12);
            $this->mem->exec('REPLACE INTO rita_infer_rule (id, body, head, status, support, total, note_ru, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$id, $body, $head, $status, $sup, $total, "найдено Ритой: верно в {$sup} из {$total}", 'self']);
            $out[] = ['id' => $id, 'rule' => "{$body} -> {$head}", 'status' => $status, 'support' => $sup, 'total' => $total];
        }
        usort($out, fn($a, $b) => $b['support'] <=> $a['support']);
        return $out;
    }

    /** Ключ правила без имён переменных: одно и то же правило, записанное другими буквами, не дублируется. */
    private static function norm(string $body, string $head): string
    {
        $map = []; $n = 0;
        return preg_replace_callback('/\b([A-Z])\b/', function ($m) use (&$map, &$n) { return $map[$m[1]] ??= 'V' . $n++; }, preg_replace('/\s+/', '', $body) . '->' . preg_replace('/\s+/', '', $head));
    }

    /** Откуда выведено. → {rule, note, status, proof: list<string>} или null */
    public function explain(string $subj, string $rel, string $obj): ?array
    {
        $d = $this->mem->row('SELECT d.status, d.rule, d.proof, r.body, r.head, r.status AS rule_status, r.note_ru FROM rita_derived d LEFT JOIN rita_infer_rule r ON r.id = d.rule WHERE d.subj = ? AND d.rel = ? AND d.obj = ?', [$subj, $rel, $obj]);
        if ($d === null) return null;
        $all = array_values(array_filter(explode(';', (string)$d['proof']), fn($p) => $p !== ''));
        $revisions = array_values(array_filter($all, fn($p) => str_starts_with($p, 'rule_revision:')));
        $revision = count($revisions) === 1 ? substr($revisions[0], strlen('rule_revision:')) : null;
        $ruleState = $d['body'] === null || $d['head'] === null ? 'missing' : (!in_array($d['rule_status'], ['kb', 'learned'], true) ? 'disabled' : ($revision === null ? 'legacy' :
            ($revision === RitaWorld::inferRuleRevision((string)$d['body'], (string)$d['head']) ? 'current' : 'changed')));
        return ['rule' => "{$d['body']} -> {$d['head']}", 'note' => $d['note_ru'], 'status' => $d['status'],
            'proof' => array_values(array_filter($all, fn($p) => !str_starts_with($p, 'rule_revision:'))), 'rule_revision' => $revision, 'rule_state' => $ruleState];
    }

    /** Дерево посылок до исходных связей. Отсутствие, цикл и предел глубины явно отмечаются. */
    public function explainTree(string $subj, string $rel, string $obj, int $maxDepth = 32): ?array
    {
        $address = "rita_derived:{$subj}|{$rel}|{$obj}";
        if ($this->explain($subj, $rel, $obj) === null) return null;
        $budget = 1000;
        return $this->proofNode($address, max(0, min($maxDepth, 64)), [], $budget);
    }

    private function proofNode(string $address, int $depth, array $path, int &$budget): array
    {
        $node = ['address' => $address];
        if ($budget-- <= 0) return $node + ['state' => 'budget_limit'];
        if (isset($path[$address])) return $node + ['state' => 'cycle'];
        if (!preg_match('/^(rita_relation|rita_derived):([^|]+)\|([^|]+)\|([^|]+)$/D', $address, $m)) return $node + ['state' => 'invalid'];
        [, $table, $s, $rel, $o] = $m;
        if ($table === 'rita_relation') {
            $row = $this->mem->row('SELECT status, source FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$s, $rel, $o]);
            return $row === null ? $node + ['state' => 'missing'] : $node + ['state' => 'fact', 'status' => $row['status'], 'source' => $row['source']];
        }
        $explanation = $this->explain($s, $rel, $o);
        if ($explanation === null) return $node + ['state' => 'missing'];
        if ($depth === 0) return $node + ['state' => 'depth_limit', 'status' => $explanation['status']];
        $path[$address] = true;
        $premises = [];
        foreach ($explanation['proof'] as $p) {
            if ($p === '') continue;
            $premises[] = $this->proofNode($p, $depth - 1, $path, $budget);
            if ($budget < 0) break;
        }
        return $node + ['state' => 'derived', 'status' => $explanation['status'], 'rule' => $explanation['rule'],
            'rule_revision' => $explanation['rule_revision'], 'rule_state' => $explanation['rule_state'], 'premises' => $premises];
    }
}
