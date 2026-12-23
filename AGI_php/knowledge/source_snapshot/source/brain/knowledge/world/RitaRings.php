<?php
declare(strict_types=1);

/**
 * Кольца близости (06-WORLD-GRAPH, раздел 10) — внимание без весов: что в картине мира рядом с понятиями реплики.
 *
 *   кольцо 0 — сами понятия; кольцо 1 — связанные с ними одной связью из списка обхода; кольцо 2 — ещё одной.
 *
 * Список связей обхода и их порядок — данные (rita_order rings.walk), обход в обе стороны: «дружбе нужно доверие» —
 * и от доверия видна дружба. Связи читаются одним запросом и держатся индексом на время реплики, поэтому обход —
 * только сравнения в памяти: на слабом устройстве он стоит доли миллисекунды. Порядок внутри кольца — порядок связи в
 * списке, затем n связи, затем адрес: тот же вход — тот же обход.
 */
final class RitaRings
{
    /** @var array<string, list<array{rel: string, to: string, n: int, back: bool}>> */
    private array $adj = [];
    /** @var array<string, int> место типа связи в списке обхода */
    private array $relOrd = [];

    public function __construct(private RitaMemory $mem, private RitaTrace $trace, private int $budget = 300)
    {
        foreach ($mem->rows("SELECT n, key_name FROM rita_order WHERE tbl = 'rings.walk' AND version = 1 ORDER BY n") as $r) $this->relOrd[(string)$r['key_name']] = (int)$r['n'];
        if ($this->relOrd === []) return;
        $this->trace->read('rita_order:rings.walk');
    }

    /**
     * Связи узла (D-673m): по запросу, а не вся таблица связей на каждый new RitaRings — обход тратит до бюджета узлов.
     * Порядок тот же, что у прежней общей выборки ORDER BY subj, rel, n, obj: строки узла (он subj или obj) по этому
     * порядку, у петли — прямая связь раньше обратной.
     */
    private function edges(string $c): array
    {
        if (isset($this->adj[$c])) return $this->adj[$c];
        $in = implode(',', array_fill(0, count($this->relOrd), '?'));
        $out = [];
        foreach ($this->mem->rows("SELECT subj, rel, obj, n FROM rita_relation WHERE (subj = ? OR obj = ?) AND rel IN ({$in}) AND status IN ('kb', 'confirmed', 'given') ORDER BY subj, rel, n, obj",
                array_merge([$c, $c], array_keys($this->relOrd))) as $r) {
            if ((string)$r['subj'] === $c) $out[] = ['rel' => (string)$r['rel'], 'to' => (string)$r['obj'], 'n' => (int)$r['n'], 'back' => false];
            if ((string)$r['obj'] === $c) $out[] = ['rel' => (string)$r['rel'], 'to' => (string)$r['subj'], 'n' => (int)$r['n'], 'back' => true];
        }
        return $this->adj[$c] = $out;
    }

    /**
     * Обход от понятий (бюджет узлов — глубина размышлений, RitaDepth: nodes): каждое найденное — кольцо, связь, которой пришли, и от кого.
     * @param list<string> $seeds
     * @return array<string, array{ring: int, rel: ?string, from: ?string, back: bool}>
     */
    public function around(array $seeds, int $maxRing = 2, ?int $budget = null): array
    {
        $budget ??= $this->budget;
        $out = [];
        $frontier = [];
        foreach ($seeds as $s) if (!isset($out[$s])) { $out[$s] = ['ring' => 0, 'rel' => null, 'from' => null, 'back' => false]; $frontier[] = $s; }
        for ($ring = 1; $ring <= $maxRing && $frontier !== []; $ring++) {
            $next = [];
            foreach ($frontier as $c) {
                $edges = $this->relOrd === [] ? [] : $this->edges((string)$c);
                usort($edges, fn($a, $b) => [$this->relOrd[$a['rel']], $a['back'], $a['n'], $a['to']] <=> [$this->relOrd[$b['rel']], $b['back'], $b['n'], $b['to']]);
                foreach ($edges as $e) {
                    if (isset($out[$e['to']])) continue;
                    if (count($out) >= $budget) break 3;
                    $out[$e['to']] = ['ring' => $ring, 'rel' => $e['rel'], 'from' => $c, 'back' => $e['back']];
                    $next[] = $e['to'];
                }
            }
            $frontier = $next;
        }
        return $out;
    }

    /** Свои связи понятия данного типа (без наследования) — из индекса, без запроса. @return list<string> */
    public function out(string $c, string $rel): array
    {
        $r = [];
        foreach ($this->relOrd === [] ? [] : $this->edges((string)$c) as $e) if (!$e['back'] && $e['rel'] === $rel) $r[] = $e['to'];
        return $r;
    }

    /**
     * Ближайшее понятие, которое отвечает условию, — с путём от понятия: [найденное, [понятие, …, найденное]] или null.
     * @param callable(string): bool $want
     */
    public function nearest(string $from, callable $want, int $maxRing = 2): ?array
    {
        $ring = $this->around([$from], $maxRing);
        $best = null;
        foreach ($ring as $c => $info) if ($info['ring'] > 0 && $want($c) && ($best === null || $info['ring'] < $ring[$best]['ring'])) $best = $c;
        if ($best === null) return null;
        $path = [$best];
        for ($c = $best; $ring[$c]['from'] !== null; $c = $ring[$c]['from']) array_unshift($path, $ring[$c]['from']);
        return [$best, $path];
    }

    /**
     * Аналогия: понятие из колец 1–2 с наибольшим числом общих целей связей (нужно одно и то же, даёт одно и то же).
     * → [понятие, общие цели] или null.
     * @param list<string> $rels связи, по которым сравнивать
     * @param list<string> $skip
     */
    public function analogy(string $c, array $rels, array $skip = []): ?array
    {
        $mine = [];
        foreach ($rels as $rel) foreach ($this->out($c, $rel) as $o) $mine[$rel . '|' . $o] = $o;
        if ($mine === []) return null;
        $best = null; $bestShared = [];
        foreach ($this->around([$c]) as $d => $info) {
            if ($info['ring'] === 0 || in_array($d, $skip, true) || !str_starts_with($d, 'obj:')) continue;
            $shared = [];
            foreach ($rels as $rel) foreach ($this->out($d, $rel) as $o) if (isset($mine[$rel . '|' . $o]) && $o !== $c) $shared[$o] = $o;
            if (count($shared) > count($bestShared)) { $best = $d; $bestShared = $shared; }
        }
        return $best === null ? null : [$best, array_values($bestShared)];
    }
}
