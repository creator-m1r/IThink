<?php
declare(strict_types=1);

/**
 * Заполнение свободных и спорных слотов картиной мира (Rita/docs/79-GENERATIVE-PROTOTYPING.md, раздел 4, ступень 5;
 * Rita/ai-engineer/14-IMPL-SYNTHESIS-AND-SUPERPOSITION.md, раздел 1; Rita/ai-engineer/11-CODEBASE-BLUEPRINT-40K.md,
 * файл 21). Суперпозиция честно оставляет нерешённый слот свободным (кандидат none): пока задачи нет, выбирать не из
 * чего. Пришла ситуация — её признаки отсекают кандидатов, а свободные и спорные слоты получают значение из картины
 * мира: кандидаты по роду значения (rita_class_slot.range_ids), отбор по признакам задачи (forbid / require / pins) и
 * по функциональной роли части — а не случайная подстановка.
 *
 * Значения берутся только на чтение: связи (rita_relation) и величины (rita_measure). Русских слов в коде нет:
 * предметные имена приходят строками картины мира, а вид слота и род значения — из карточек класса.
 */
final class RitaSlotBinder
{
    /** Кэш функциональных ролей значений: значение → ключ роли. @var array<string,string> */
    private array $roleCache = [];

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaTrace $trace) {}

    /**
     * Заполнить свободные (дополняющие) и спорные слоты кандидатами из картины мира.
     * @param array<string,mixed> $align результат RitaSlotAligner::align (развёрнутые записи)
     * @param array<string,mixed> $situationSpec признаки задачи (rita-spec/1): forbid, require, pins, environment
     * @param int $limit наибольшее число связанных значений на слот
     * @return array<string,mixed> align + связанные кандидаты в слотах + bindings (счёт по ключу слота)
     */
    public function bind(array $align, array $situationSpec = [], int $limit = 4): array
    {
        $forbid = array_merge((array)($situationSpec['forbid'] ?? []), (array)(($situationSpec['environment'] ?? [])['forbid'] ?? []));
        $require = array_merge((array)($situationSpec['require'] ?? []), (array)(($situationSpec['environment'] ?? [])['require'] ?? []));
        $pins = array_values(array_map('strval', (array)($situationSpec['pins'] ?? [])));
        $slots = [];
        $bindings = [];
        foreach ((array)($align['slots'] ?? []) as $slot) {
            $res = $this->bindSlot((array)$slot, $forbid, $require, $pins, $limit);
            $slots[] = $res['slot'];
            if ($res['added'] !== []) $bindings[(string)($res['slot']['spec']['key'] ?? '')] = count($res['added']);
        }
        $align['slots'] = $slots;
        $align['bindings'] = $bindings;
        $this->trace->step('reasoning', 'reasoning.proto-bind@1', 'slots ' . count($slots) . ' bound ' . count($bindings));
        return $align;
    }

    /**
     * Связать один слот: собрать кандидатов по роду значения, снять запрещённые и противоположные, отобрать по
     * признакам задачи. Дополняющий слот при удаче теряет свободный кандидат none (слот заполнен), спорный — только
     * приобретает альтернативы.
     * @param array<string,mixed> $slot
     * @param list<string> $forbid
     * @param list<string> $require
     * @param list<string> $pins
     * @return array{slot:array<string,mixed>,added:list<string>}
     */
    private function bindSlot(array $slot, array $forbid, array $require, array $pins, int $limit): array
    {
        $category = (string)($slot['category'] ?? '');
        if (!in_array($category, ['complementary', 'conflicting'], true)) return ['slot' => $slot, 'added' => []];
        $present = [];
        $hasFree = false;
        $freeWeight = 0.0;
        foreach ((array)($slot['candidates'] ?? []) as $c) {
            if (($c['meta']['free'] ?? false) === true) { $hasFree = true; $freeWeight = (float)$c['share_weight']; continue; }
            $present[(string)$c['value']] = true;
        }
        $funcRole = (string)($slot['func_role'] ?? '');
        $cands = [];
        foreach ($this->pool($slot) as $p) {
            $value = (string)$p['value'];
            if ($value === '' || isset($present[$value])) continue;
            if ($this->forbidden($value, $forbid)) continue;
            if ($funcRole !== '' && $this->roleOf($value) !== $funcRole) continue;
            if ($this->opposedToAny($value, $require) || $this->opposedToAny($value, $pins)) continue;
            $p['score'] = $this->score($value, $p, $require, $pins);
            $cands[] = $p;
        }
        usort($cands, static fn(array $a, array $b): int => $b['score'] <=> $a['score'] ?: strcmp((string)$a['value'], (string)$b['value']));
        $cands = array_slice($cands, 0, max(0, $limit));
        if ($cands === []) return ['slot' => $slot, 'added' => []];
        $weight = $freeWeight > 0.0 ? $freeWeight : $this->minShare($slot);
        $added = [];
        foreach ($cands as $c) {
            $slot['candidates'][] = [
                'value' => (string)$c['value'],
                'origin_parent' => 'kb:bind',
                'share_weight' => $weight,
                'proof' => array_values((array)$c['proof']),
                'meta' => ['bound' => true, 'free' => false, 'status' => (string)$c['status'], 'unit' => (string)$c['unit'], 'score' => $c['score']],
            ];
            $added[] = (string)$c['value'];
        }
        if ($hasFree) $slot['candidates'] = array_values(array_filter((array)$slot['candidates'], static fn(array $c): bool => ($c['meta']['free'] ?? false) !== true));
        return ['slot' => $slot, 'added' => $added];
    }

    /**
     * Пул кандидатов слота: по роду значения из карточки класса. Для связи — значения, которыми поле пользуется в
     * картине мира, и виды самого рода; для величины — числа rita_measure по имени параметра.
     * @param array<string,mixed> $slot
     * @return list<array{value:string,unit:string,status:string,proof:list<string>,use:int}>
     */
    private function pool(array $slot): array
    {
        $kind = (string)($slot['kind'] ?? 'relation');
        $ranges = $this->ranges((string)($slot['spec']['range'] ?? ''));
        $pool = [];
        if ($kind === 'measure') {
            $param = $this->paramOf((string)($slot['spec']['key'] ?? ''));
            if ($param === '') return [];
            foreach ($this->mem->rows('SELECT concept, num, den, unit, status FROM rita_measure WHERE param = ? ORDER BY concept', [$param]) as $r) {
                $concept = (string)$r['concept'];
                if ($ranges !== [] && !$this->inRanges($concept, $ranges)) continue;
                $value = $this->measureValue($r);
                $pool[$value] ??= ['value' => $value, 'unit' => (string)$r['unit'], 'status' => (string)$r['status'],
                    'proof' => ['rita_measure:' . $concept . '|' . $param], 'use' => 0];
                $pool[$value]['use']++;
            }
            return array_values($pool);
        }
        $rel = (string)($slot['rel'] ?? '');
        if ($rel === '') return [];
        foreach ($this->mem->rows('SELECT obj, COUNT(*) AS n FROM rita_relation WHERE rel = ? GROUP BY obj ORDER BY obj', [$rel]) as $r) {
            $value = (string)$r['obj'];
            if ($ranges !== [] && !$this->inRanges($value, $ranges)) continue;
            $pool[$value] = ['value' => $value, 'unit' => '', 'status' => 'known',
                'proof' => ['rita_relation:*|' . $rel . '|' . $value], 'use' => (int)$r['n']];
        }
        foreach ($ranges as $range) {
            foreach ($this->descendants($range, 3) as $value) {
                if (isset($pool[$value])) continue;
                $pool[$value] = ['value' => $value, 'unit' => '', 'status' => 'known',
                    'proof' => ['rita_relation:' . $value . '|is_a|' . $range], 'use' => 0];
            }
        }
        return array_values($pool);
    }

    /**
     * Оценка кандидата: использование в картине мира (до трёх) и совпадение с требованием или привязкой задачи.
     * @param array{value:string,unit:string,status:string,proof:list<string>,use:int} $p
     * @param list<string> $require
     * @param list<string> $pins
     */
    private function score(string $value, array $p, array $require, array $pins): float
    {
        $score = 1.0 + min(3, (int)$p['use']);
        if ($this->matchesAny($value, $require)) $score += 4.0;
        foreach ($pins as $pin) if ($this->matches($value, $pin)) $score += 4.0;
        return $score;
    }

    /** @param array<string,mixed> $slot наименьшая доля среди заполненных кандидатов (вес связанному значению) */
    private function minShare(array $slot): float
    {
        $min = null;
        foreach ((array)($slot['candidates'] ?? []) as $c) {
            if (($c['meta']['free'] ?? false) === true) continue;
            $w = (float)$c['share_weight'];
            if ($min === null || $w < $min) $min = $w;
        }
        return $min ?? 0.0;
    }

    /** @return list<string> роды значения из карточки класса (range_ids через запятую) */
    private function ranges(string $rangeIds): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $rangeIds)), static fn(string $r): bool => $r !== ''));
    }

    /** Вид значения или само значение лежит в одном из родов. @param list<string> $ranges */
    private function inRanges(string $value, array $ranges): bool
    {
        foreach ($ranges as $r) if ($value === $r || $this->world->isa($value, $r)) return true;
        return false;
    }

    /** Запрет задачи: само значение или его род. @param list<string> $forbid */
    private function forbidden(string $value, array $forbid): bool
    {
        foreach ($forbid as $f) if ($f !== '' && ($value === $f || $this->world->isa($value, $f))) return true;
        return false;
    }

    /** @param list<string> $list */
    private function opposedToAny(string $value, array $list): bool
    {
        foreach ($list as $x) if ($x !== '' && $x !== $value && $this->opposed($value, $x)) return true;
        return false;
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

    /** Значение покрывает понятие: равенство или путь по is_a. @param list<string> $list */
    private function matchesAny(string $value, array $list): bool
    {
        foreach ($list as $c) if ($this->matches($value, $c)) return true;
        return false;
    }

    private function matches(string $value, string $concept): bool
    {
        if ($value === '' || $concept === '') return false;
        return $value === $concept || $this->world->isa($value, $concept);
    }

    /** Функциональная роль значения (как RitaWorldClass::funcRole): назначение, иначе содержательный род, иначе сам род. */
    private function roleOf(string $value): string
    {
        if (isset($this->roleCache[$value])) return $this->roleCache[$value];
        $class = RitaWorldClass::of($this->mem, $this->world, $this->trace, $value);
        $key = $class === null ? 'id:' . $value : (string)$class->funcRole($value)['key'];
        return $this->roleCache[$value] = $key;
    }

    /** Виды рода вглубь (дети is_a) в бюджете глубины. @return list<string> */
    private function descendants(string $root, int $depth): array
    {
        $out = [];
        $seen = [$root => true];
        $level = [$root];
        for ($d = 0; $d < $depth && $level !== []; $d++) {
            $next = [];
            foreach ($level as $x) {
                foreach ($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ? AND polarity <> '-' ORDER BY n, subj", [$x]) as $r) {
                    $subj = (string)$r['subj'];
                    if (isset($seen[$subj])) continue;
                    $seen[$subj] = true;
                    $out[] = $subj;
                    $next[] = $subj;
                }
            }
            $level = $next;
        }
        return $out;
    }

    private function paramOf(string $key): string
    {
        return str_starts_with($key, 'param:') ? substr($key, 6) : '';
    }

    /** @param array<string,mixed> $r строка rita_measure → значение как в RitaWorld::fieldValues (целое или с запятой) */
    private function measureValue(array $r): string
    {
        $num = (int)$r['num'];
        $den = (int)($r['den'] ?? 1);
        if ($den === 1 || $den === 0) return (string)$num;
        return str_replace('.', ',', (string)round($num / $den, 3));
    }
}
