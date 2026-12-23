<?php
declare(strict_types=1);

/**
 * Как работает система (Rita/docs/25-MIND.md, раздел 4.11): целое — элементы и связи между ними, и работа целого —
 * цепь передачи действия от элемента к элементу. «Как работает велосипед?» → человек крутит педали → педали тянут цепь →
 * цепь вращает заднее колесо → колесо катится → велосипед едет.
 *
 * Алгоритм без знания о велосипеде: события частей целого и самого целого (rita_event, участник — эта часть), плюс их
 * непосредственные внешние причины (человек, топливо, ток); причинные связи между ними (rita_causal) дают граф;
 * рассказывается самая длинная цепь в нём. Части — собственные части целого (у автомобиля — колёса и двигатель).
 */
final class RitaMechanism
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaTrace $trace) {}

    /** → list<string> события по порядку передачи действия; пусто — механизм не записан */
    public function run(string $whole): array
    {
        // Участники — само целое и его собственные части: общая «деталь» рода (устройство — из деталей) механизмом не является,
        // её события — поломки, а не работа.
        $members = array_merge([$whole], array_column(array_filter($this->world->relations($whole, 'has_part'), fn($r) => $r['from'] === $whole), 'obj'));
        $in = implode(',', array_fill(0, count($members), '?'));
        // Механизм — работа, а не происхождение: события появления и изготовления (lineage.*) в него не входят.
        $origin = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl IN ('lineage.verbs', 'lineage.make_verbs') AND version = 1"), 'key_name');
        $work = fn(string $e) => !in_array(explode('/', (string)($this->world->event($e)['verb'] ?? ''))[0], $origin, true);
        $set = array_values(array_filter(array_column($this->mem->rows("SELECT id FROM rita_event WHERE subj IN ({$in}) ORDER BY id", $members), 'id'), $work));
        if ($set === []) return [];
        // Внешний толчок: прямая причина события части, которая сама не часть (человек крутит педали, сгорает топливо).
        foreach ($set as $e) foreach ($this->world->causes((string)$e) as $c) if (!in_array($c, $set, true) && $work($c)) $set[] = $c;
        $next = [];
        foreach ($set as $e) foreach ($this->world->effects((string)$e) as $x) if (in_array($x, $set, true)) $next[(string)$e][] = $x;
        $hasCause = [];
        foreach ($next as $xs) foreach ($xs as $x) $hasCause[$x] = true;
        $best = [];
        foreach ($set as $e) {
            if (isset($hasCause[$e])) continue;
            // Длиннее — лучше; при равной длине — та, что проходит через больше разных частей системы.
            $path = $this->longest((string)$e, $next, [$e => true]);
            $key = [count($path), count(array_unique(array_filter(array_map(fn($x) => $this->world->subjOf($x), $path), fn($s) => in_array($s, $members, true))))];
            if (!isset($bestKey) || $key > $bestKey) { $best = $path; $bestKey = $key; }
        }
        if (count($best) < 2) return [];
        $this->trace->step('mind', 'mind.mechanism@1', "{$whole}: " . implode(' → ', $best));
        return $best;
    }

    /** Самая длинная цепь от события по следствиям внутри системы; циклы отсекаются. */
    private function longest(string $e, array $next, array $seen): array
    {
        $best = [$e];
        foreach ($next[$e] ?? [] as $x) {
            if (isset($seen[$x])) continue;
            $p = array_merge([$e], $this->longest($x, $next, $seen + [$x => true]));
            if (count($p) > count($best)) $best = $p;
        }
        return $best;
    }
}
