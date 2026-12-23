<?php
declare(strict_types=1);

/**
 * Разложение до неделимого (Rita/docs/20-PHP-BRAIN.md, раздел 6.11): из чего состоит понятие, из чего — его части, и
 * так вниз по уровням, пока делить нечего. Молоток → боёк и рукоятка → сталь и дерево → железо, углерод, клетки →
 * атомы → ядро и электроны → протоны и нейтроны → кварки.
 *
 * Шаг вниз у каждого понятия — первое непустое из: свои части (has_part), свой состав (made_from), части от рода (у воды
 * — молекулы, как у всякого вещества), материал (made_of — первый). Целое с частями о материале не говорит: материал
 * скажут сами части. Уже разобранное второй раз не разбирается. Лист — понятие, у которого вниз ничего нет: если он
 * вид неделимого (rita_order decompose.leaf), дальше делить нечего; иначе Рита честно говорит, что дальше пока не знает.
 * Глубина и число шагов — бюджет глубины размышлений (RitaDepth: decomp).
 */
final class RitaDecompose
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaTrace $trace) {}

    /**
     * → { steps: list<{whole, rel, items, qty}>, leaves: list<string>, indivisible: list<string>, unknown: list<string>, cut: bool }
     */
    public function run(string $topic, int $maxSteps): array
    {
        $leafKinds = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'decompose.leaf' AND version = 1 ORDER BY n"), 'key_name');
        $steps = []; $leaves = []; $seen = [$topic => true];
        $queue = [[$topic, null]]; $near = [];
        $cut = false;
        // Цель разложения — неделимое: понятия того же рода, что и неделимое (род вида decompose.leaf — частица), идут
        // раньше остальных — атом, ядро, протон разбираются прежде частей клетки, и бюджет доходит до кварков (L-3, E-85).
        $leafGenera = array_values(array_filter(array_map(fn($k) => $this->world->genus((string)$k), $leafKinds)));
        $toLeaf = function (string $c) use ($leafGenera): bool { foreach ($leafGenera as $g) if ($this->world->isa($c, (string)$g)) return true; return false; };
        while ($queue !== [] || $near !== []) {
            [$c, $ctx] = $near !== [] ? array_shift($near) : array_shift($queue);
            [$rel, $items, $qty] = $this->down($c, $ctx);
            if ($items === []) { if ($c !== $topic) $leaves[] = $c; continue; }
            if (count($steps) >= $maxSteps) { $cut = true; break; }
            $steps[] = ['whole' => $c, 'rel' => $rel, 'items' => $items, 'qty' => $qty];
            if ($rel === 'made_of_any') continue;
            // Материал целого переходит к его частям, если у части своего нет: ножки стола — из дерева стола.
            $mine = array_values(array_filter($this->world->relations($c, 'made_of'), fn($r) => $r['from'] === $c))[0]['obj'] ?? $ctx;
            foreach ($items as $i) if (!isset($seen[$i])) {
                $seen[$i] = true;
                if ($toLeaf($i)) $near[] = [$i, $rel === 'has_part' ? $mine : null]; else $queue[] = [$i, $rel === 'has_part' ? $mine : null];
            }
        }
        $indivisible = []; $unknown = [];
        foreach (array_unique($leaves) as $l) {
            $isLeaf = false;
            foreach ($leafKinds as $k) if ($this->world->isa($l, (string)$k)) { $isLeaf = true; break; }
            if ($isLeaf) $indivisible[] = $l; else $unknown[] = $l;
        }
        $this->trace->step('mind', 'mind.decompose@1', count($steps) . ' уровней разбора, неделимое: ' . count($indivisible) . ($cut ? ', бюджет исчерпан' : ''));
        return ['steps' => $steps, 'leaves' => array_values(array_unique($leaves)), 'indivisible' => $indivisible, 'unknown' => $unknown, 'cut' => $cut];
    }

    /**
     * Один шаг вниз: [связь, понятия, число частей по понятию]. $ctx — материал целого, если это его часть.
     * Порядок: свои части → свой состав → свой материал → материал целого → части от рода (вода — молекулы, как всякое
     * вещество) → состав и материал от рода. Своё раньше унаследованного: сталь — из железа и углерода, а не «из
     * молекул» вещества вообще; ножка стола — из дерева стола, а не «из материала» изделия вообще.
     */
    private function down(string $c, ?string $ctx = null): array
    {
        $own = fn(array $rows) => array_values(array_filter($rows, fn($r) => $r['from'] === $c));
        $all = $this->world->relations($c, 'has_part', true);
        if (($p = $own($all)) !== []) return ['has_part', array_column($p, 'obj'), array_column($p, 'qty', 'obj')];
        $fromAll = $this->world->relations($c, 'made_from', true);
        if (($f = $own($fromAll)) !== []) return ['made_from', array_column($f, 'obj'), []];
        $matAll = $this->world->relations($c, 'made_of', true);
        if (($m = $own($matAll)) !== []) return ['made_of', [$m[0]['obj']], []];
        if ($ctx !== null && $ctx !== $c) return ['made_of', [$ctx], []];
        if ($all !== []) return ['has_part', array_column($all, 'obj'), array_column($all, 'qty', 'obj')];
        if ($fromAll !== []) return ['made_from', array_column($fromAll, 'obj'), []];
        // Материал только от далёкого рода («изделие — из материала») — честно: какой именно, неизвестно; глубже не идём.
        if ($matAll !== []) return ['made_of_any', [$matAll[0]['obj']], []];
        return ['', [], []];
    }
}
