<?php
declare(strict_types=1);

/**
 * Исполнитель операторов мутации (Rita/docs/79-GENERATIVE-PROTOTYPING.md, раздел 4, ступень 6;
 * Rita/ai-engineer/03-GENERATIVE-SYNTHESIS.md, раздел 3.4; Rita/ai-engineer/11-CODEBASE-BLUEPRINT-40K.md, файл 22).
 * Противоположности между слотами (`opposite_of`, `disjoint`) свёртка не разрешает выбором значения: она помечает
 * рецепт `needs_mutation`. Разрешает противоречие мутация — оператор над слотом: заменить значение соседом по роду,
 * сдвинуть величину, развести противоположное по разным узлам, слить функции в один носитель, инвертировать
 * расположение. Перечень приёмов — данные `rita_proto_op` (из ТРИЗ), порядок перебора — тоже данные.
 *
 * Код хранит только порядок: подобрать оператор по виду слота, исполнить действие, записать происхождение
 * (`mut:<action>`) и доказательство. Предметных слов в PHP нет: значения и роды приходят строками картины мира,
 * названия приёмов — столбцом title_ru.
 */
final class RitaProtoMutator
{
    public const SCHEMA = 'rita-proto-mutation/1';

    /** @var list<array<string,mixed>>|null кэш операторов (привязан к генерации таблицы rita_proto_op) */
    private ?array $opsCache = null;
    private string $gen = '';
    /** @var array<string,string>|null rel → вид слота */
    private ?array $kindByRel = null;

    public function __construct(private RitaWorld $world, private RitaMemory $mem, private RitaTrace $trace) {}

    public static function of(RitaMemory $mem, RitaWorld $world, RitaTrace $trace): self
    {
        return new self($world, $mem, $trace);
    }

    /** @return list<array<string,mixed>> операторы мутации по порядку ord (данные rita_proto_op) */
    public function operators(): array
    {
        $gen = $this->mem->tableGen('rita_proto_op');
        if ($this->opsCache !== null && $this->gen === $gen) return $this->opsCache;
        $ops = [];
        foreach ($this->mem->rows('SELECT * FROM rita_proto_op ORDER BY ord, id') as $r) {
            $r['lo'] = (float)$r['lo'];
            $r['hi'] = (float)$r['hi'];
            $ops[] = $r;
        }
        $this->gen = $gen;
        return $this->opsCache = $ops;
    }

    /**
     * Разрешить противоречия рецепта: для каждой пары противоположных значений подобрать первый подходящий по виду
     * слота оператор и исполнить его. Удачное действие меняет значения рецепта и снимает противоречие; неразрешённое
     * возвращается в `unhandled`, а рецепт остаётся с `needs_mutation`.
     * @param array<string,mixed> $recipe рецепт свёртки (values, conflicts, needs_mutation)
     * @param list<array<string,mixed>> $slots выровненные слоты (вид и род значения слота)
     * @return array<string,mixed> {schema, applied, resolved, mutations, unhandled, recipe}
     */
    public function resolve(array $recipe, array $slots = []): array
    {
        $values = array_map('strval', (array)($recipe['values'] ?? []));
        $conflicts = (array)($recipe['conflicts'] ?? []);
        $kinds = $this->kindsByKey($slots);
        $ranges = $this->rangesByKey($slots);
        $mutations = [];
        $unhandled = [];
        foreach ($conflicts as $conflict) {
            $a = (array)($conflict['a'] ?? []);
            $b = (array)($conflict['b'] ?? []);
            if ($a === [] || $b === []) continue;
            $done = false;
            foreach ($this->operators() as $op) {
                if (!$this->kindMatches((string)$op['kind'], $kinds, $a, $b)) continue;
                $res = $this->apply($op, $values, $a, $b, $ranges);
                if ($res === null) continue;
                $values = $res['values'];
                $mutations[] = $res['mutation'] + ['op' => (string)$op['id'], 'action' => (string)$op['action'], 'title' => (string)$op['title_ru']];
                $done = true;
                break;
            }
            if (!$done) $unhandled[] = $conflict;
        }
        $out = $recipe;
        $out['values'] = $values;
        $out['conflicts'] = $unhandled;
        $out['needs_mutation'] = $unhandled !== [];
        $this->trace->step('reasoning', 'reasoning.proto-mutate@1',
            'conflicts ' . count($conflicts) . ' resolved ' . count($mutations) . ' left ' . count($unhandled));
        return ['schema' => self::SCHEMA, 'applied' => $mutations !== [], 'resolved' => count($mutations),
            'mutations' => $mutations, 'unhandled' => $unhandled, 'recipe' => $out];
    }

    /**
     * Исполнить один оператор над значениями рецепта. null — оператор к этой паре не применим (нет соседа, нет числа).
     * @param array<string,mixed> $op
     * @param array<string,string> $values
     * @param array<string,mixed> $a
     * @param array<string,mixed> $b
     * @param array<string,string> $ranges род значения по ключу слота
     * @return array{values:array<string,string>,mutation:array<string,mixed>}|null
     */
    public function apply(array $op, array $values, array $a, array $b, array $ranges = []): ?array
    {
        return match ((string)$op['action']) {
            'replace_neighbor' => $this->replaceNeighbor($values, $a, $b, $ranges),
            'split' => $this->splitNode($values, $a, $b),
            'merge' => $this->mergeCarrier($values, $a, $b),
            'invert' => $this->invertMotion($values, $a, $b),
            'shift' => $this->shiftValue($op, $values, $a, $b),
            default => null,
        };
    }

    /**
     * Замена значения соседом по роду, при котором противоположность снимается: сначала пробуем заменить второе
     * значение пары, затем первое; сосед берётся по ближайшему роду и должен лежать в роде слота.
     * @param array<string,string> $values
     * @param array<string,mixed> $a
     * @param array<string,mixed> $b
     * @param array<string,string> $ranges
     * @return array{values:array<string,string>,mutation:array<string,mixed>}|null
     */
    private function replaceNeighbor(array $values, array $a, array $b, array $ranges): ?array
    {
        foreach ([[$b, $a], [$a, $b]] as [$from, $to]) {
            $slot = (string)$from['slot'];
            $old = (string)$from['value'];
            $other = (string)$to['value'];
            $range = (string)($ranges[$slot] ?? '');
            foreach ($this->neighbors($old) as $candidate) {
                if ($candidate === '' || $candidate === $old || $candidate === $other) continue;
                if ($this->opposed($candidate, $other)) continue;
                if ($range !== '' && !$this->inRange($candidate, $range)) continue;
                $newKey = $this->renameValue($slot, $old, $candidate);
                unset($values[$slot]);
                $values[$newKey] = $candidate;
                return ['values' => $values, 'mutation' => ['kind' => 'neighbor', 'slot' => $slot, 'to_slot' => $newKey,
                    'from' => $old, 'to' => $candidate, 'reason' => 'opposed_to:' . $other]];
            }
        }
        return null;
    }

    /**
     * Раздвоение узла: противоположные значения разносятся по двум отдельным узлам, ни одно не теряется.
     * @param array<string,string> $values
     * @return array{values:array<string,string>,mutation:array<string,mixed>}|null
     */
    private function splitNode(array $values, array $a, array $b): ?array
    {
        $sa = (string)$a['slot'];
        $sb = (string)$b['slot'];
        $va = (string)$a['value'];
        $vb = (string)$b['value'];
        if ($sa === $sb || !isset($values[$sa], $values[$sb])) return null;
        $keyA = $sa . '|node:1';
        $keyB = $sb . '|node:2';
        unset($values[$sa], $values[$sb]);
        $values[$keyA] = $va;
        $values[$keyB] = $vb;
        return ['values' => $values, 'mutation' => ['kind' => 'split', 'slot' => $sa, 'to_slot' => $keyA . '+' . $keyB,
            'from' => $va . '+' . $vb, 'to' => $va . '+' . $vb, 'reason' => 'separated_nodes']];
    }

    /**
     * Слияние в один носитель: значения противоположных слотов сводятся в первый, второй слот уходит.
     * @param array<string,string> $values
     * @return array{values:array<string,string>,mutation:array<string,mixed>}|null
     */
    private function mergeCarrier(array $values, array $a, array $b): ?array
    {
        $sa = (string)$a['slot'];
        $sb = (string)$b['slot'];
        if ($sa === $sb || !isset($values[$sa], $values[$sb])) return null;
        unset($values[$sb]);
        return ['values' => $values, 'mutation' => ['kind' => 'merge', 'slot' => $sa, 'to_slot' => $sa,
            'from' => (string)$a['value'] . '+' . (string)$b['value'], 'to' => (string)$a['value'], 'reason' => 'single_carrier']];
    }

    /**
     * Инверсия расположения: значения двух слотов меняются местами (движется дополнение, а не сам узел).
     * @param array<string,string> $values
     * @return array{values:array<string,string>,mutation:array<string,mixed>}|null
     */
    private function invertMotion(array $values, array $a, array $b): ?array
    {
        $sa = (string)$a['slot'];
        $sb = (string)$b['slot'];
        if ($sa === $sb || !isset($values[$sa], $values[$sb])) return null;
        [$values[$sa], $values[$sb]] = [$values[$sb], $values[$sa]];
        return ['values' => $values, 'mutation' => ['kind' => 'invert', 'slot' => $sa, 'to_slot' => $sb,
            'from' => (string)$a['value'] . '@' . $sa, 'to' => (string)$b['value'] . '@' . $sa, 'reason' => 'swapped_roles']];
    }

    /**
     * Сдвиг величины к границе известного диапазона (или к его середине, если значение уже внутри).
     * @param array<string,mixed> $op
     * @param array<string,string> $values
     * @return array{values:array<string,string>,mutation:array<string,mixed>}|null
     */
    private function shiftValue(array $op, array $values, array $a, array $b): ?array
    {
        $lo = (float)$op['lo'];
        $hi = (float)$op['hi'];
        if ($hi <= $lo) return null;
        foreach ([[$a], [$b]] as $pair) {
            $slot = (string)$pair[0]['slot'];
            $raw = $values[$slot] ?? (string)$pair[0]['value'];
            if (!is_numeric(str_replace(',', '.', $raw))) continue;
            $num = (float)str_replace(',', '.', $raw);
            $target = $num < $lo ? $lo : ($num > $hi ? $hi : ($lo + $hi) / 2.0);
            if (abs($target - $num) < 1e-9) return null;
            $values[$slot] = $this->number($target);
            return ['values' => $values, 'mutation' => ['kind' => 'shift', 'slot' => $slot, 'to_slot' => $slot,
                'from' => $raw, 'to' => $values[$slot], 'reason' => 'bounds:' . $this->number($lo) . '..' . $this->number($hi)]];
        }
        return null;
    }

    /**
     * Соседи значения по роду: синонимы того же рода, сам род и более частные виды — запас для замены.
     * @return list<string>
     */
    private function neighbors(string $value): array
    {
        $out = [];
        foreach ($this->world->siblings($value, 8) as $s) $out[] = (string)$s;
        $genus = $this->world->genus($value);
        if ($genus !== null) $out[] = $genus;
        foreach ($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ? AND polarity <> '-' ORDER BY n, subj", [$value]) as $r) {
            $out[] = (string)$r['subj'];
        }
        return array_values(array_unique($out));
    }

    /** Противоположность или доказанная несовместимость родов (в обе стороны). */
    private function opposed(string $a, string $b): bool
    {
        if ($a === '' || $b === '' || $a === $b) return false;
        foreach ([[$a, $b], [$b, $a]] as [$x, $y]) {
            foreach ($this->world->relations($x, 'opposite_of') as $r) {
                $o = (string)$r['obj'];
                if ($o === $y || $this->world->isa($y, $o)) return true;
            }
        }
        return $this->world->disjointEvidence($a, $b) !== null;
    }

    /** Значение лежит в одном из родов слота (range_ids через запятую). */
    private function inRange(string $value, string $rangeIds): bool
    {
        foreach (array_filter(array_map('trim', explode(',', $rangeIds)), static fn(string $r): bool => $r !== '') as $r) {
            if ($value === $r || $this->world->isa($value, $r)) return true;
        }
        return false;
    }

    /** Переименовать ключ слота, если он оканчивается значением (наборное поле rel:<rel>:<value>). */
    private function renameValue(string $key, string $old, string $new): string
    {
        $suffix = ':' . $old;
        if ($old !== '' && str_ends_with($key, $suffix)) return substr($key, 0, -strlen($suffix)) . ':' . $new;
        return $key;
    }

    private function number(float $v): string
    {
        if (abs($v - round($v)) < 1e-9) return (string)(int)round($v);
        return rtrim(rtrim((string)round($v, 3), '0'), '.');
    }

    /** @param list<array<string,mixed>> $slots @return array<string,string> ключ слота → вид слота движка */
    private function kindsByKey(array $slots): array
    {
        $byRel = $this->slotKindByRel();
        $out = [];
        foreach ($slots as $s) {
            $key = (string)($s['spec']['key'] ?? '');
            if ($key === '') continue;
            $out[$key] = (string)($s['kind'] ?? 'relation') === 'measure' ? 'measure' : ($byRel[(string)($s['rel'] ?? '')] ?? 'any');
        }
        return $out;
    }

    /** @param list<array<string,mixed>> $slots @return array<string,string> ключ слота → род значения */
    private function rangesByKey(array $slots): array
    {
        $out = [];
        foreach ($slots as $s) {
            $key = (string)($s['spec']['key'] ?? '');
            if ($key !== '') $out[$key] = (string)($s['spec']['range'] ?? '');
        }
        return $out;
    }

    /**
     * Подходит ли оператор паре: вид any — всем, иначе должен совпасть с видом одного из спорных слотов.
     * @param array<string,string> $kinds
     * @param array<string,mixed> $a
     * @param array<string,mixed> $b
     */
    private function kindMatches(string $opKind, array $kinds, array $a, array $b): bool
    {
        if ($opKind === 'any' || $opKind === '') return true;
        return $opKind === $this->slotKind((string)($a['slot'] ?? ''), $kinds)
            || $opKind === $this->slotKind((string)($b['slot'] ?? ''), $kinds);
    }

    /** @param array<string,string> $kinds */
    private function slotKind(string $key, array $kinds): string
    {
        if (isset($kinds[$key])) return $kinds[$key];
        if (str_starts_with($key, 'param:')) return 'measure';
        if (preg_match('/^rel:([a-z_]+)/', $key, $m) === 1) return $this->slotKindByRel()[$m[1]] ?? 'any';
        return 'any';
    }

    /** @return array<string,string> */
    private function slotKindByRel(): array
    {
        if ($this->kindByRel === null) {
            $this->kindByRel = [];
            foreach ($this->mem->rows('SELECT rel, kind FROM rita_proto_slot_kind') as $r) $this->kindByRel[(string)$r['rel']] = (string)$r['kind'];
        }
        return $this->kindByRel;
    }
}
