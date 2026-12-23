<?php
declare(strict_types=1);

/**
 * Выравнивание слотов родителей из произвольных ветвей (Rita/docs/79-GENERATIVE-PROTOTYPING.md, раздел 4, ступень 3;
 * Rita/ai-engineer/11-CODEBASE-BLUEPRINT-40K.md, файл 19; том 14, раздел 2). Сравнивать слоты по точному совпадению
 * obj нельзя: у далёких родителей одинаковые по смыслу части названы по-разному («ножка» и «стойка»), и движок свалил
 * бы обе опоры в один гибрид. Поэтому слоты частей сводятся по функциональной сигнатуре FuncRole.
 *
 * Категории слота (79, раздел 4):
 *   common        — слот есть у всех родителей;
 *   complementary — слот есть у одного, у другого нет; недостающее закрывает свободный кандидат 'none';
 *   conflicting   — единственный слот (материал, величина) заполнен разными значениями: спор решает доля родителя;
 *   incompatible  — значения родителей несоединимы (opposite_of, disjoint): нужен оператор мутации (rita_proto_op).
 *
 * Выравнивание детерминировано: тот же вход — тот же порядок слотов и кандидатов; доли alpha_r нормализуются.
 */
final class RitaSlotAligner
{
    public function __construct(private RitaWorld $world, private RitaTrace $trace) {}

    /**
     * @param list<RitaWorldClass> $parents классы-родители из любых ветвей
     * @param array<string, float> $alphas доли родителей по адресу класса; пусто — равные доли
     * @return array{parents: list<string>, alphas: array<string,float>, distance: ?int, common_ancestor: ?string,
     *   distances: array<string,int|null>, slots: list<array<string,mixed>>, stats: array<string,int>}
     */
    public function align(array $parents, array $alphas = []): array
    {
        $parents = array_values(array_filter($parents, static fn($p): bool => $p instanceof RitaWorldClass));
        $m = count($parents);
        $alphas = $this->normalize($parents, $alphas);
        $fields = [];
        foreach ($parents as $p) {
            $pid = $p->id();
            foreach ($p->facts() as $f) {
                $fields[$f['field']] ??= ['kind' => $f['kind'], 'rel' => $f['rel'], 'set_valued' => $f['set_valued'], 'func_role' => $f['func_role'], 'byParent' => []];
                $fields[$f['field']]['byParent'][$pid][] = $f;
            }
        }
        $slots = [];
        foreach ($fields as $field => $meta) {
            foreach ($this->buildSlots((string)$field, $meta, $alphas, $m) as $slot) $slots[] = $slot;
        }
        $this->markConflicts($slots);
        $stats = ['common' => 0, 'complementary' => 0, 'conflicting' => 0, 'incompatible' => 0];
        foreach ($slots as $s) $stats[$s['category']]++;
        usort($slots, static fn(array $a, array $b): int => strcmp($a['spec']->key, $b['spec']->key));
        $distance = null; $ancestor = null; $distances = [];
        // Наружу — простые записи (единый вид движка): спецификация слота и кандидаты разворачиваются в массив.
        $slots = array_map(static function (array $s): array {
            $s['spec'] = $s['spec']->toArray();
            $s['candidates'] = array_map(static fn(RitaSlotCandidate $c): array => $c->toArray(), $s['candidates']);
            return $s;
        }, $slots);
        for ($i = 0; $i < $m; $i++) {
            for ($j = $i + 1; $j < $m; $j++) {
                $d = $parents[$i]->distanceTo($parents[$j]);
                $distances[$parents[$i]->id() . '|' . $parents[$j]->id()] = $d;
                if ($i === 0 && $j === 1) { $distance = $d; $ancestor = $parents[0]->commonAncestor($parents[1]); }
            }
        }
        $this->trace->step('reasoning', 'reasoning.proto-align@1', 'parents ' . $m . ' slots ' . count($slots) . ' conflicts ' . $stats['incompatible']);
        return [
            'parents' => array_map(static fn(RitaWorldClass $p): string => $p->id(), $parents),
            'alphas' => $alphas,
            'distance' => $distance,
            'common_ancestor' => $ancestor,
            'distances' => $distances,
            'slots' => $slots,
            'stats' => $stats,
        ];
    }

    /** Эволюционная дистанция двух классов через общего предка (шаги по is_a); null — ветви не сходятся. */
    public function distance(RitaWorldClass $a, RitaWorldClass $b): ?int { return $a->distanceTo($b); }

    /**
     * Слоты одного поля. Наборное поле даёт слот на значение (или на функциональную роль части); единственное —
     * один слот, где значения родителей спорят.
     * @param array{kind:string,rel:string,set_valued:bool,func_role:bool,byParent:array<string,list<array<string,mixed>>>} $meta
     * @param array<string,float> $alphas
     * @return list<array<string,mixed>>
     */
    private function buildSlots(string $field, array $meta, array $alphas, int $m): array
    {
        $byParent = $meta['byParent'];
        $present = array_keys($byParent);
        $slots = [];
        if ($meta['func_role'] || $meta['set_valued']) {
            $groups = [];
            foreach ($byParent as $pid => $facts) {
                foreach ($facts as $f) {
                    $key = $meta['func_role'] ? (string)$f['role'] : (string)$f['value'];
                    $groups[$key][$pid][] = $f;
                }
            }
            foreach ($groups as $valueKey => $byP) {
                $here = array_keys($byP);
                $category = count($here) >= $m ? 'common' : 'complementary';
                $key = $meta['func_role'] ? 'rel:' . $meta['rel'] . ':role:' . $valueKey : 'rel:' . $meta['rel'] . ':' . $valueKey;
                $slots[] = $this->makeSlot($key, $field, $meta, $byP, $here, $category, $alphas, $m, $meta['func_role'] ? $valueKey : null);
            }
            return $slots;
        }
        // Единственное поле: материал основы, главный привод, величина.
        $distinct = [];
        foreach ($byParent as $facts) $distinct[$facts[0]['value']] = true;
        $category = count($present) < $m ? 'complementary' : (count($distinct) > 1 ? 'conflicting' : 'common');
        $key = $meta['kind'] === 'measure' ? $field : 'rel:' . $meta['rel'];
        $slots[] = $this->makeSlot($key, $field, $meta, $byParent, $present, $category, $alphas, $m, null);
        return $slots;
    }

    /**
     * @param array<string, list<array<string,mixed>>> $byParent факты слота по родителям
     * @param list<string> $present родители, у которых слот есть
     * @param array<string,float> $alphas
     * @return array<string,mixed>
     */
    private function makeSlot(string $key, string $field, array $meta, array $byParent, array $present, string $category, array $alphas, int $m, ?string $funcRole): array
    {
        $candidates = [];
        $range = '';
        foreach ($byParent as $pid => $facts) {
            foreach ($facts as $f) {
                if ($range === '' && ($f['range'] ?? '') !== '') $range = (string)$f['range'];
                $candidates[] = new RitaSlotCandidate(
                    (string)$f['value'], (string)$pid, (float)($alphas[$pid] ?? 0.0),
                    array_values((array)$f['proof']),
                    ['role' => $f['role'], 'qty' => $f['qty'], 'status' => $f['status'], 'free' => false],
                );
            }
        }
        if ($category === 'complementary') {
            $missing = [];
            foreach (array_keys($alphas) as $pid) if (!in_array($pid, $present, true)) $missing[] = (string)$pid;
            $weight = 0.0;
            foreach ($missing as $pid) $weight += (float)($alphas[$pid] ?? 0.0);
            $candidates[] = new RitaSlotCandidate('none', '', $weight, ['free:none'], ['free' => true, 'missing' => $missing]);
        }
        $unit = '';
        foreach ($byParent as $facts) if (($facts[0]['unit'] ?? '') !== '') { $unit = (string)$facts[0]['unit']; break; }
        return [
            'field' => $field,
            'rel' => $meta['rel'],
            'kind' => $meta['kind'],
            'category' => $category,
            'func_role' => $funcRole,
            'present' => $present,
            'candidates' => $candidates,
            'conflicts' => [],
            'spec' => new RitaSlotSpec($key, $meta['kind'] === 'measure' ? 'measure' : 'relation', $range, $unit, $category === 'common' || $category === 'conflicting', !$meta['set_valued'] || $meta['kind'] === 'measure'),
        ];
    }

    /**
     * Несоединимые значения родителей (opposite_of, disjoint) переводят слот в «несовместимый» и попадают в
     * conflicts: их разрешает только оператор мутации, а не выбор значения. Проход по полю, а не по слоту, — чтобы
     * противоположные значения, разошедшиеся по разным слотам, всё равно были замечены.
     * @param list<array<string,mixed>> $slots по ссылке
     */
    private function markConflicts(array &$slots): void
    {
        $byField = [];
        foreach ($slots as $i => $s) $byField[$s['field']][] = $i;
        foreach ($byField as $indices) {
            $cands = [];
            foreach ($indices as $i) {
                foreach ($slots[$i]['candidates'] as $c) {
                    if ($c->isFree()) continue;
                    $cands[] = ['slot' => $i, 'value' => $c->value, 'parent' => $c->originParent, 'proof' => $c->proof];
                }
            }
            $n = count($cands);
            for ($a = 0; $a < $n; $a++) {
                for ($b = $a + 1; $b < $n; $b++) {
                    if ($cands[$a]['parent'] === $cands[$b]['parent']) continue;
                    if ($cands[$a]['value'] === $cands[$b]['value']) continue;
                    $proof = $this->oppose($cands[$a]['value'], $cands[$b]['value']);
                    if ($proof === null) continue;
                    $conflict = ['a' => $cands[$a]['value'], 'b' => $cands[$b]['value'], 'parents' => [$cands[$a]['parent'], $cands[$b]['parent']], 'proof' => $proof];
                    $slots[$cands[$a]['slot']]['conflicts'][] = $conflict;
                    if ($cands[$b]['slot'] !== $cands[$a]['slot']) $slots[$cands[$b]['slot']]['conflicts'][] = $conflict;
                }
            }
        }
        foreach ($slots as $i => $s) if ($s['conflicts'] !== []) $slots[$i]['category'] = 'incompatible';
    }

    /** Несовместимы ли два значения (в любом порядке) с доказательством; null — совместимы или не проверено. */
    private function oppose(string $a, string $b): ?array
    {
        foreach ([[$a, $b], [$b, $a]] as [$x, $y]) {
            foreach ($this->world->relations($x, 'opposite_of') as $r) {
                $o = (string)$r['obj'];
                if ($o === $y || $this->world->isa($y, $o)) return array_values((array)$r['proof']);
            }
        }
        $d = $this->world->disjointEvidence($a, $b);
        return $d === null ? null : array_values((array)($d['proof'] ?? []));
    }

    /**
     * Доли родителей: приведены к единице; нули и пропуски распределяются по явным долям, при полном пропуске — поровну.
     * @param list<RitaWorldClass> $parents
     * @param array<string, float> $alphas
     * @return array<string, float>
     */
    private function normalize(array $parents, array $alphas): array
    {
        $out = []; $sum = 0.0;
        foreach ($parents as $p) {
            $w = max(0.0, (float)($alphas[$p->id()] ?? 0.0));
            $out[$p->id()] = $w; $sum += $w;
        }
        if ($parents === []) return [];
        if ($sum <= 0.0) {
            $eq = 1.0 / count($parents);
            foreach ($out as $id => $_) $out[$id] = $eq;
            return $out;
        }
        foreach ($out as $id => $w) $out[$id] = $w / $sum;
        return $out;
    }
}
