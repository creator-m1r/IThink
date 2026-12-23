<?php
declare(strict_types=1);

/**
 * Слабые места и усиление (Rita/docs/24-WORLD-DOMAINS.md, раздел 4; Rita/docs/25-MIND.md, раздел 4.8): «Где слабое
 * место стола?», «Как укрепить молоток?».
 *
 *   1. слабые места понятия — свои, его рода, затем его частей и материалов (у стола — ножки, у его дерева — гниение):
 *      понятие разбирается на шаг вниз, и каждая часть и материал приносят свои слабости (rita_weakness);
 *   2. для каждого — вид отказа, событие-причина и средства (rita_remedy) по виду отказа: подходят средства для самой
 *      части, её рода, её состава или для любой ('*');
 *   3. если отказ меряется параметром (rita_order weakness.param: излом — предел прочности) — в картине мира ищется
 *      материал сильнее того, из которого сделана часть: по rita_measure, с теми же единицами, самый сильный.
 *
 * Сколько слабых мест рассказать подробно — бюджет глубины (lines); остальные называются одним перечнем.
 */
final class RitaWeakness
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaTrace $trace) {}

    /** @return list<array{where: string, part: string, failure: string, cause: string, note: string, remedies: list<array>, alt: ?array, addr: string}> */
    public function run(string $topic): array
    {
        $out = []; $seen = [];
        foreach ($this->sources($topic) as $c) {
            foreach ($this->mem->rows('SELECT * FROM rita_weakness WHERE concept = ? ORDER BY n', [$c]) as $w) {
                $key = $w['part'] . '|' . $w['failure'] . '|' . $c;
                if (isset($seen[$key])) continue;
                $seen[$key] = true;
                $where = $w['part'] !== '' ? (string)$w['part'] : $c;
                $this->trace->read("rita_weakness:{$c}#{$w['n']}");
                $out[] = ['where' => $where, 'owner' => $c, 'genus' => $c !== $topic && $this->world->isa($topic, $c), 'part' => (string)$w['part'], 'failure' => (string)$w['failure'], 'cause' => (string)$w['cause_ev'],
                    'note' => (string)$w['note_ru'], 'remedies' => $this->remedies((string)$w['failure'], $where), 'alt' => $this->stronger((string)$w['failure'], $where),
                    'addr' => "rita_weakness:{$c}#{$w['n']}"];
            }
        }
        $this->trace->step('mind', 'mind.weakness@1', count($out) . ' слабых мест: ' . implode(', ', array_map(fn($x) => $x['where'] . '/' . $x['failure'], $out)));
        return $out;
    }

    /** Где искать слабости: само понятие, его роды (не выше двух), его части и материалы. */
    private function sources(string $topic): array
    {
        // Своё и ближние роды — раньше частей; общие слабости дальних родов (износ любого изделия) — в конце.
        $gen = $this->world->genera($topic);
        $list = array_merge([$topic], array_slice($gen, 0, 2));
        foreach (['has_part', 'made_of', 'made_from'] as $rel) foreach ($this->world->relations($topic, $rel) as $r) {
            if ($r['from'] !== $topic && $rel !== 'has_part') continue;   // материал «вообще» от рода — не материал этого предмета
            $list[] = $r['obj'];
            if ($rel === 'has_part') foreach (array_slice($this->world->relations($r['obj'], 'made_of'), 0, 1) as $m) if ($m['from'] === $r['obj']) $list[] = $m['obj'];
        }
        return array_values(array_unique(array_merge($list, array_slice($gen, 2))));
    }

    /** Средства от отказа для этой части или материала: само, его род, его состав или любое ('*'). */
    private function remedies(string $failure, string $where): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT * FROM rita_remedy WHERE failure = ? ORDER BY n', [$failure]) as $r) {
            $t = (string)$r['target'];
            $fits = $t === '*' || $t === $where || $this->world->isa($where, $t) || in_array($t, array_column($this->world->relations($where, 'made_from'), 'obj'), true);
            if (!$fits) continue;
            $this->trace->read("rita_remedy:{$failure}#{$r['n']}");
            $out[] = $r;
        }
        return $out;
    }

    /**
     * Материал сильнее: параметр отказа (weakness.param) у материала части и у других материалов картины мира.
     * → { mat, alt, param, title, unit, v_mat: [num, den], v_alt: [num, den] } или null
     */
    private function stronger(string $failure, string $where): ?array
    {
        $param = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'weakness.param' AND version = 1 AND key_name = ?", [$failure]);
        if ($param === null) return null;
        $mat = $this->world->relations($where, 'made_of')[0]['obj'] ?? ($this->world->isa($where, 'obj:material') ? $where : null);
        if ($mat === null) return null;
        $mine = $this->mem->row('SELECT * FROM rita_measure WHERE concept = ? AND (param = ? OR param LIKE ?) ORDER BY param', [$mat, $param, $param . '_%']);
        if ($mine === null) return null;
        $best = null;
        foreach ($this->mem->rows('SELECT * FROM rita_measure WHERE (param = ? OR param LIKE ?) AND concept <> ? AND unit = ? ORDER BY concept, param', [$param, $param . '_%', $mat, $mine['unit']]) as $m) {
            if (!$this->world->isa((string)$m['concept'], 'obj:material')) continue;
            // Дроби сравниваются без деления: a/b > c/d ⇔ a·d > c·b.
            $gtMine = (int)$m['num'] * (int)$mine['den'] > (int)$mine['num'] * (int)$m['den'];
            $gtBest = $best === null || (int)$m['num'] * (int)$best['den'] > (int)$best['num'] * (int)$m['den'];
            if ($gtMine && $gtBest) $best = $m;
        }
        if ($best === null) return null;
        $this->trace->read("rita_measure:{$mat}|{$mine['param']}");
        $this->trace->read("rita_measure:{$best['concept']}|{$best['param']}");
        return ['mat' => $mat, 'alt' => (string)$best['concept'], 'title' => (string)$mine['title_ru'], 'unit' => (string)$mine['unit'],
            'v_mat' => [(int)$mine['num'], (int)$mine['den']], 'v_alt' => [(int)$best['num'], (int)$best['den']]];
    }
}
