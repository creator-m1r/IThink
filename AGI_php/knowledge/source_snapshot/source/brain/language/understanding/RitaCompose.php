<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../knowledge/world/RitaWorld.php';
require_once __DIR__ . '/RitaScale.php';

/**
 * Исследование состава (Rita/docs/39-COMPREHEND.md, раздел 14): база «в объёме». Обычная картина мира плоская —
 * «сущность → её части». Для исследования, новых материалов и изделий нужна обратная проекция: от составляющей —
 * ко всему, что её содержит, на любой глубине состава и в любом слое масштаба:
 *
 *   ось 1 — сущность (вода, метан, сталь);
 *   ось 2 — составляющая (водород, углерод, железо) — прямо или через промежуточные (сталь → железо; вода → водород);
 *   ось 3 — глубина состава и слой масштаба (молекулы, атомы).
 *
 * Индекс rita_compose_index строится по запросу исследования (не в потоке разговора) из связей состава картины мира
 * (rita_relation: has_part, made_of, made_from, contains) и слоёв контейнеров (rita_entity_layer); пересобирается, когда
 * меняется ревизия памяти. Вопросы исследования:
 *
 *   containing(X)   что содержит X — сгруппировано по роду;
 *   compare(A, B)   общее и разное по глубинам и слоям; где составы расходятся и где встречаются;
 *   similar(A)      сущности с самым похожим составом и чем отличаются.
 */
final class RitaCompose
{
    public const RELS = ['has_part', 'made_of', 'made_from', 'contains', 'consists_of'];
    public const DEPTH = 6;

    private ?RitaScale $scale = null;

    public function __construct(private RitaMemory $mem, private RitaWorld $world) {}

    private function scale(): RitaScale { return $this->scale ??= new RitaScale($this->mem, $this->world); }

    /** Прямой состав сущности: связи картины мира и строки слоёв контейнера. → list<{part, rel, qty, layer}> */
    public function parts(string $id): array
    {
        $out = []; $seen = [];
        $in = implode(',', array_fill(0, count(self::RELS), '?'));
        foreach ($this->mem->rows("SELECT rel, obj, qty FROM rita_relation WHERE subj = ? AND rel IN ({$in}) AND status <> 'rejected'", [$id, ...self::RELS]) as $r) {
            $k = (string)$r['obj']; if (isset($seen[$k])) continue; $seen[$k] = true;
            $out[] = ['part' => $k, 'rel' => (string)$r['rel'], 'qty' => $r['qty'], 'layer' => $this->scale()->layerFor($id, (string)$r['rel'], $k)];
        }
        try {
            foreach ($this->mem->rows("SELECT rel, obj, qty, scale FROM rita_entity_layer WHERE concept = ? AND rel IN ({$in})", [$id, ...self::RELS]) as $r) {
                $k = (string)$r['obj']; if (isset($seen[$k])) continue; $seen[$k] = true;
                $out[] = ['part' => $k, 'rel' => (string)$r['rel'], 'qty' => $r['qty'], 'layer' => (string)$r['scale']];
            }
        } catch (Throwable) { }
        return $out;
    }

    /**
     * Весь состав до глубины DEPTH: составляющая → наименьшая глубина, путь, слой. Петли (A из B, B из A) обрываются.
     * → array<составляющая, {depth, path, layer}>
     */
    public function closure(string $id): array
    {
        $out = []; $queue = [[$id, 0, [$id]]];
        while ($queue !== []) {
            [$cur, $d, $path] = array_shift($queue);
            if ($d >= self::DEPTH) continue;
            foreach ($this->parts($cur) as $p) {
                $k = $p['part'];
                if (in_array($k, $path, true) || isset($out[$k])) continue;
                $out[$k] = ['depth' => $d + 1, 'path' => [...$path, $k], 'layer' => $p['layer'], 'rel' => $p['rel'], 'qty' => $d === 0 ? $p['qty'] : null];
                $queue[] = [$k, $d + 1, [...$path, $k]];
            }
        }
        return $out;
    }

    /** Построить индекс (если ревизия изменилась): все сущности с составом × их составляющие. → строк в индексе */
    public function build(bool $force = false): int
    {
        $rev = $this->mem->revision();
        try {
            if (!$force && $this->mem->value('SELECT v FROM rita_meta WHERE k = ?', ['compose_index_rev']) === $rev) return (int)$this->mem->value('SELECT COUNT(*) FROM rita_compose_index');
        } catch (Throwable) { return 0; }
        $in = implode(',', array_fill(0, count(self::RELS), '?'));
        $subjects = array_column($this->mem->rows("SELECT DISTINCT subj FROM rita_relation WHERE rel IN ({$in})", self::RELS), 'subj');
        try { $subjects = array_values(array_unique([...$subjects, ...array_column($this->mem->rows("SELECT DISTINCT concept FROM rita_entity_layer WHERE rel IN ({$in})", self::RELS), 'concept')])); } catch (Throwable) { }
        $pdo = $this->mem->pdo; $own = !$pdo->inTransaction();
        if ($own) $pdo->beginTransaction();
        try {
            $pdo->exec('DELETE FROM rita_compose_index');
            $st = $pdo->prepare('INSERT INTO rita_compose_index (component, entity, depth, layer, path) VALUES (?,?,?,?,?)');
            $n = 0;
            foreach ($subjects as $s) foreach ($this->closure((string)$s) as $c => $x) { $st->execute([$c, (string)$s, $x['depth'], $x['layer'], implode('>', $x['path'])]); $n++; }
            $this->mem->exec('REPLACE INTO rita_meta (k, v) VALUES (?, ?)', ['compose_index_rev', $rev]);
            if ($own) $pdo->commit();
            return $n;
        } catch (Throwable $e) { if ($own && $pdo->inTransaction()) $pdo->rollBack(); throw $e; }
    }

    /** Что содержит составляющую — по роду сущностей. → { component, total, groups: [{genus, name, items: [{id, name, depth, layer, path}]}] } */
    public function containing(string $component, int $limit = 200): array
    {
        $this->build();
        $rows = $this->mem->rows('SELECT entity, depth, layer, path FROM rita_compose_index WHERE component = ? ORDER BY depth, entity LIMIT ' . max(1, $limit), [$component]);
        $groups = [];
        foreach ($rows as $r) {
            $g = $this->world->genus((string)$r['entity']) ?? '—';
            $groups[$g]['genus'] = $g; $groups[$g]['name'] = $g === '—' ? '—' : $this->name($g);
            $groups[$g]['items'][] = ['id' => (string)$r['entity'], 'name' => $this->name((string)$r['entity']), 'depth' => (int)$r['depth'], 'layer' => (string)$r['layer'],
                'path' => array_map(fn($x) => $this->name($x), explode('>', (string)$r['path']))];
        }
        usort($groups, fn($a, $b) => count($b['items']) <=> count($a['items']));
        return ['component' => $component, 'name' => $this->name($component), 'total' => count($rows), 'groups' => array_values($groups)];
    }

    /**
     * Сравнить составы: общее и разное по глубинам; где расходятся (наименьшая глубина с различием) и где встречаются
     * (общие составляющие и глубина, на которой они у каждой).
     */
    public function compare(string $a, string $b): array
    {
        $ca = $this->closure($a); $cb = $this->closure($b);
        $common = array_intersect_key($ca, $cb);
        $onlyA = array_diff_key($ca, $cb); $onlyB = array_diff_key($cb, $ca);
        $byDepth = [];
        foreach ([[$ca, 'a'], [$cb, 'b']] as [$c, $side]) foreach ($c as $k => $x) $byDepth[$x['depth']][$side][] = $k;
        ksort($byDepth);
        $diverge = null;
        foreach ($byDepth as $d => $sides) { $sa = $sides['a'] ?? []; $sb = $sides['b'] ?? []; sort($sa); sort($sb); if ($sa !== $sb) { $diverge = $d; break; } }
        $meet = [];
        foreach ($common as $k => $x) $meet[] = ['id' => $k, 'name' => $this->name($k), 'depth_a' => $x['depth'], 'depth_b' => $cb[$k]['depth'], 'layer' => $x['layer']];
        usort($meet, fn($x, $y) => [$x['depth_a'] + $x['depth_b']] <=> [$y['depth_a'] + $y['depth_b']]);
        $names = fn(array $set) => array_values(array_map(fn($k) => ['id' => $k, 'name' => $this->name($k), 'depth' => $set[$k]['depth'], 'layer' => $set[$k]['layer']], array_keys($set)));
        $union = count($ca + $cb);
        return ['a' => ['id' => $a, 'name' => $this->name($a), 'parts' => count($ca)], 'b' => ['id' => $b, 'name' => $this->name($b), 'parts' => count($cb)],
            'common' => $meet, 'only_a' => $names($onlyA), 'only_b' => $names($onlyB), 'similarity' => $union > 0 ? round(count($common) / $union, 3) : 0.0,
            'diverge_depth' => $diverge, 'same_genus' => $this->world->genus($a) !== null && $this->world->genus($a) === $this->world->genus($b)];
    }

    /** Сущности с самым похожим составом. → list<{id, name, similarity, common: [...], differ: [...]}> */
    public function similar(string $id, int $k = 5): array
    {
        $this->build();
        $mine = $this->closure($id);
        if ($mine === []) return [];
        $in = implode(',', array_fill(0, count($mine), '?'));
        $cands = array_column($this->mem->rows("SELECT entity, COUNT(*) n FROM rita_compose_index WHERE component IN ({$in}) AND entity <> ? GROUP BY entity ORDER BY n DESC LIMIT 40", [...array_keys($mine), $id]), 'entity');
        $out = []; $names = [$this->name($id) => true];
        foreach ($cands as $c) {
            // Варианты того же понятия (то же имя) и его собственные виды — не «похожие», а оно само.
            $nm = $this->name((string)$c);
            if (isset($names[$nm]) || $this->world->isa((string)$c, $id) || $this->world->isa($id, (string)$c)) continue;
            $names[$nm] = true;
            $cmp = $this->compare($id, (string)$c);
            $out[] = ['id' => (string)$c, 'name' => $this->name((string)$c), 'similarity' => $cmp['similarity'], 'common' => array_column($cmp['common'], 'name'),
                'differ' => array_column($cmp['only_b'], 'name'), 'diverge_depth' => $cmp['diverge_depth']];
        }
        usort($out, fn($x, $y) => $y['similarity'] <=> $x['similarity']);
        return array_slice($out, 0, $k);
    }

    public function name(string $c): string
    {
        $x = $this->world->concept($c);
        return $x !== null ? trim(($x['mods'] ? $x['mods'] . ' ' : '') . $x['head']) : $c;
    }
}
