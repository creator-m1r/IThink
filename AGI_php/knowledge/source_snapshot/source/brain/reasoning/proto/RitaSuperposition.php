<?php
declare(strict_types=1);

/**
 * Суперпозиция классов и её свёртка под ситуацию (Rita/docs/79-GENERATIVE-PROTOTYPING.md, раздел 4, ступени 4–5;
 * Rita/ai-engineer/09-ALGORITHMS-AND-MATH-CORE.md, раздел 2; Rita/ai-engineer/14-IMPL-SYNTHESIS-AND-SUPERPOSITION.md,
 * раздел 1). Суперпозиция — объект, который является всеми родителями сразу: у каждого слота лежат все кандидаты от всех
 * родителей с долей alpha_r. Пока ситуации нет, выбирать не из чего; пришла ситуация — её признаки отсекают кандидатов, и
 * объект сворачивается в прототипы (рецепты: какой слот от какого родителя).
 *
 * Свёртка — три шага, порядок — код, числа и слова — данные:
 *   1. унарная фильтрация ситуацией: запреты (forbid), привязки слотов (pins), границы величин (bounds), требования
 *      среды (environment) — снимают кандидатов по одному, без учёта соседей;
 *   2. дуговая совместность AC-3: очередь пар смежных слотов, связанных портом или правилом (conflicts | requires);
 *      кандидат остаётся, только если у него есть совместимый сосед. Пустой обязательный слот — несовместимость ветви;
 *   3. перебор свёрток детерминированным A*: штраф слота (1 − доля родителя) плюс штраф переходных узлов; поиск идёт
 *      по первому наилучшему с фиксированным лексикографическим тай-брейком, поэтому один вход даёт один выход. Число
 *      узлов ограничено бюджетом (rita_proto_weight), превышение — запись, а не зависание.
 *
 * Противоположности (opposite_of, disjoint) между слотами помечает выравнивание; свёртка их не разрешает, а выносит в
 * рецепт как needs_mutation — разрешение противоречия делает оператор мутации (rita_proto_op, ступень 6).
 * Предметных слов в коде нет: значения, роды и связи — строки картины мира.
 */
final class RitaSuperposition
{
    public const SCHEMA = 'rita-superposition/1';

    /** @var array<string,float> нормы свёртки из rita_proto_weight: adapter, nodes */
    private array $weights;

    private function __construct(
        private RitaWorld $world,
        private RitaMemory $mem,
        private RitaTrace $trace,
        private array $parents,
        private array $alphas,
        private array $align,
        array $weights,
    ) {
        $this->weights = $weights + ['adapter' => 0.5, 'nodes' => 2000.0];
    }

    /**
     * Сложить суперпозицию m родителей: выровнять слоты (RitaSlotAligner) и запомнить доли alpha_r. Если передан
     * RitaSlotBinder, свободные и спорные слоты тут же получают значение из картины мира по роду и признакам задачи
     * (ступень 5, спецификация 79), иначе остаются несвёрнутыми до отдельного вызова.
     * @param list<RitaWorldClass> $parents классы-родители из любых ветвей
     * @param array<string, float> $alphas доля родителя по адресу класса; пусто — равные доли
     * @param array<string,mixed> $bindSpec признаки задачи для связывания (forbid, require, pins, environment)
     */
    public static function combine(array $parents, array $alphas, RitaSlotAligner $aligner, ?RitaSlotBinder $binder = null, array $bindSpec = []): self
    {
        $parents = array_values(array_filter($parents, static fn($p): bool => $p instanceof RitaWorldClass));
        if ($parents === []) throw new InvalidArgumentException('proto.combine: at least one parent required');
        $align = $aligner->align($parents, $alphas);
        if ($binder !== null) $align = $binder->bind($align, $bindSpec);
        $first = $parents[0];
        return new self($first->world(), $first->mem(), $first->trace(), $parents, $align['alphas'], $align, self::weights($first->mem()));
    }

    /** @return list<string> адреса родителей в порядке долей */
    public function parents(): array { return $this->align['parents']; }

    /** @return array<string,float> нормализованные доли alpha_r */
    public function alphas(): array { return $this->alphas; }

    /** @return list<array<string,mixed>> выровненные слоты (развёрнутые записи RitaSlotAligner) */
    public function slots(): array { return $this->align['slots']; }

    /** @return array<string,int> счёт слотов по категориям */
    public function stats(): array { return $this->align['stats']; }

    /** Эволюционная дистанция первых двух родителей; null — ветви не сходятся. */
    public function distance(): ?int { return $this->align['distance']; }

    /** Ближайший общий предок первых двух родителей; null — ветви не сходятся. */
    public function commonAncestor(): ?string { return $this->align['common_ancestor']; }

    /**
     * Свернуть суперпозицию под ситуацию: унарная фильтрация → AC-3 → детерминированный A* топ-K рецептов. Если
     * передан RitaProtoMutator, рецепты с неразрешёнными противоположностями (`needs_mutation`) тут же получают разбор
     * оператором мутации (ступень 6, rita_proto_op): замена соседом по роду, раздвоение, слияние, сдвиг величины.
     * @param array<string,mixed> $situationSpec признаки задачи (rita-spec/1): forbid, require, pins, bounds, environment
     * @param array|object|null $portRules правила стыковки: список дуг либо поставщик дуг (RitaPortGraph::arcs())
     * @param RitaProtoReadiness|null $readiness optional data gate before A*
     * @param array<string,mixed> $readinessContext data sources, saturation and unfound items
     * @return array<string,mixed> {schema, consistent, parents, alphas, distance, common_ancestor, slots, arcs, removed,
     *   inconsistent, prototypes, evaluated, bindings}
     */
    public function collapse(array $situationSpec, array|object|null $portRules = null, int $maxPrototypes = 6, ?RitaProtoMutator $mutator = null, ?RitaProtoReadiness $readiness = null, array $readinessContext = []): array
    {
        $byKey = [];
        foreach ($this->align['slots'] as $i => $s) $byKey[(string)$s['spec']['key']] = $i;
        $order = array_keys($byKey);
        sort($order);
        $domains = [];
        foreach ($order as $key) $domains[$key] = array_values($this->align['slots'][$byKey[$key]]['candidates']);

        $inconsistent = [];
        $this->applyUnary($situationSpec, $order, $domains, $inconsistent);
        $arcs = $this->buildArcs($portRules, $order);
        $ac3 = $this->enforce($arcs, $domains);
        foreach ($order as $key) {
            if ($domains[$key] === [] && $this->required($byKey[$key]))
                $inconsistent[] = ['slot' => $key, 'reason' => 'required_empty'];
        }
        $consistent = $inconsistent === [];
        $readinessReport = null;
        $reason = null;
        if ($readiness !== null) {
            $readinessReport = $readiness->check($this->parents, $readinessContext);
            if (($readinessReport['ready'] ?? false) !== true) {
                $consistent = false;
                $reason = 'readiness_gate';
                $inconsistent[] = ['slot' => '*', 'reason' => 'readiness_gate', 'failed' => $readinessReport['failed'] ?? []];
            }
        }

        $prototypes = [];
        $evaluated = 0;
        if ($consistent) {
            $active = array_values(array_filter($order, static fn(string $k): bool => $domains[$k] !== []));
            [$prototypes, $evaluated] = $this->search($active, $domains, max(1, $maxPrototypes), (int)$this->weights['nodes']);
        }
        if ($mutator !== null) {
            foreach ($prototypes as &$p) {
                if (($p['needs_mutation'] ?? false) === true) $p['mutation'] = $mutator->resolve($p, $this->align['slots']);
            }
            unset($p);
        }

        $this->trace->step('reasoning', 'reasoning.proto-collapse@1',
            'slots ' . count($order) . ' arcs ' . count($arcs) . ' removed ' . $ac3 . ' proto ' . count($prototypes));

        return [
            'schema' => self::SCHEMA,
            'consistent' => $consistent,
            'parents' => $this->align['parents'],
            'alphas' => $this->alphas,
            'distance' => $this->align['distance'],
            'common_ancestor' => $this->align['common_ancestor'],
            'bindings' => $this->align['bindings'] ?? [],
            'slots' => array_map(fn(string $k): array => [
                'key' => $k,
                'kind' => (string)$this->align['slots'][$byKey[$k]]['spec']['kind'],
                'category' => (string)$this->align['slots'][$byKey[$k]]['category'],
                'required' => $this->required($byKey[$k]),
                'domain' => count($domains[$k]),
                'values' => array_map(static fn(array $c): string => (string)$c['value'], $domains[$k]),
            ], $order),
            'arcs' => count($arcs),
            'removed' => $ac3,
            'inconsistent' => $inconsistent,
            'reason' => $reason,
            'readiness' => $readinessReport,
            'prototypes' => $prototypes,
            'evaluated' => $evaluated,
        ];
    }

    /**
     * Шаг 1. Унарная фильтрация ситуацией — без соседей. Запреты и привязки снимают кандидатов по значению и роду;
     * границы отсекают величины; требование среды снимает противоположное и привязывает слот, где значение единственно.
     * @param array<string,mixed> $spec
     * @param list<string> $order
     * @param array<string,list<array<string,mixed>>> $domains по ссылке
     * @param list<array<string,mixed>> $inconsistent по ссылке
     */
    private function applyUnary(array $spec, array $order, array &$domains, array &$inconsistent): void
    {
        $env = (array)($spec['environment'] ?? []);
        $forbid = array_merge((array)($spec['forbid'] ?? []), (array)($env['forbid'] ?? []));
        $require = array_merge((array)($spec['require'] ?? []), (array)($env['require'] ?? []));
        if ($forbid !== []) {
            foreach ($order as $key) $domains[$key] = array_values(array_filter($domains[$key],
                function (array $c) use ($forbid): bool {
                    foreach ($forbid as $f) if ($this->matches((string)$c['value'], (string)$f)) return false;
                    return true;
                }));
        }
        foreach ((array)($spec['pins'] ?? []) as $key => $value) {
            $key = (string)$key;
            if (!isset($domains[$key])) continue;
            $domains[$key] = array_values(array_filter($domains[$key],
                fn(array $c): bool => $this->matches((string)$c['value'], (string)$value)));
        }
        foreach ((array)($spec['bounds'] ?? []) as $b) {
            if (!is_array($b)) continue;
            $param = (string)($b['param'] ?? $b['concept'] ?? '');
            if ($param === '') continue;
            $slot = str_starts_with($param, 'param:') ? $param : 'param:' . $param;
            if (!isset($domains[$slot])) continue;
            $op = (string)($b['op'] ?? '==');
            $val = (float)($b['val_si'] ?? 0.0);
            $domains[$slot] = array_values(array_filter($domains[$slot],
                fn(array $c): bool => $this->boundOk((string)$c['value'], $op, $val)));
        }
        foreach ($require as $r) {
            $r = (string)$r;
            $slots = [];
            foreach ($order as $key) {
                $has = false;
                foreach ($domains[$key] as $c) {
                    $v = (string)$c['value'];
                    if ($this->matches($v, $r)) $has = true;
                    elseif ($this->opposed($v, $r)) $domains[$key] = array_values(array_filter($domains[$key],
                        static fn(array $x): bool => (string)$x['value'] !== $v));
                }
                if ($has) $slots[] = $key;
            }
            if ($slots === []) { $inconsistent[] = ['slot' => '*', 'reason' => 'require_missing', 'value' => $r]; continue; }
            // Значение требуется, а лежит ровно в одном слоте — слот привязан к нему.
            if (count($slots) === 1) $domains[$slots[0]] = array_values(array_filter($domains[$slots[0]],
                fn(array $c): bool => $this->matches((string)$c['value'], $r)));
        }
    }

    /**
     * Шаг 2а. Дуги AC-3: явные правила стыковки (порт / rita_rule_link). Дуги конфликта симметричны — добавляются в обе
     * стороны; дуги требования направлены. Ссылки на несуществующие слоты отбрасываются.
     * @param list<string> $order
     * @return list<array{a:string,b:string,relation:string,pairs:list<array{0:string,1:string}>}>
     */
    private function buildArcs(array|object|null $portRules, array $order): array
    {
        $raw = [];
        if (is_object($portRules)) {
            if (method_exists($portRules, 'arcs')) $raw = (array)$portRules->arcs();
            elseif (method_exists($portRules, 'constraints')) $raw = (array)$portRules->constraints();
        } elseif (is_array($portRules)) {
            $raw = $portRules;
        }
        $known = array_fill_keys($order, true);
        $arcs = [];
        foreach ($raw as $r) {
            if (!is_array($r)) continue;
            $a = (string)($r['a'] ?? $r['from'] ?? '');
            $b = (string)($r['b'] ?? $r['to'] ?? '');
            if ($a === $b || !isset($known[$a], $known[$b])) continue;
            $rel = (string)($r['relation'] ?? $r['rel'] ?? 'conflicts');
            if ($rel !== 'requires') $rel = 'conflicts';
            $pairs = [];
            foreach ((array)($r['pairs'] ?? []) as $p) if (is_array($p) && count($p) >= 2) $pairs[] = [(string)$p[0], (string)$p[1]];
            $arcs[] = ['a' => $a, 'b' => $b, 'relation' => $rel, 'pairs' => $pairs];
            if ($rel === 'conflicts') {
                $rev = [];
                foreach ($pairs as [$pa, $pb]) $rev[] = [$pb, $pa];
                $arcs[] = ['a' => $b, 'b' => $a, 'relation' => 'conflicts', 'pairs' => $rev];
            }
        }
        return $arcs;
    }

    /**
     * Шаг 2б. AC-3: пока очередь дуг не пуста, сузить домен начала дуги до значений, у которых есть совместимый сосед в
     * домене конца. Сужение домена возвращает в очередь дуги, ведущие в него. Возвращает число снятых кандидатов.
     * @param list<array{a:string,b:string,relation:string,pairs:list<array{0:string,1:string}>}> $arcs
     * @param array<string,list<array<string,mixed>>> $domains по ссылке
     */
    private function enforce(array $arcs, array &$domains): int
    {
        $queue = $arcs;
        $removed = 0;
        $guard = 20000;
        while ($queue !== [] && $guard-- > 0) {
            $arc = array_shift($queue);
            $before = count($domains[$arc['a']]);
            if ($before === 0) continue;
            $kept = [];
            foreach ($domains[$arc['a']] as $c) if ($this->supported((string)$c['value'], $domains[$arc['b']], $arc)) $kept[] = $c;
            if (count($kept) === $before) continue;
            $removed += $before - count($kept);
            $domains[$arc['a']] = $kept;
            foreach ($arcs as $other) if ($other['b'] === $arc['a'] && $other['a'] !== $arc['b']) $queue[] = $other;
        }
        return $removed;
    }

    /** Есть ли у значения va поддержка в домене db по дуге: для требования — совпадающий сосед, для конфликта — неспорящий. */
    private function supported(string $va, array $db, array $arc): bool
    {
        if ($arc['relation'] === 'requires') {
            $req = [];
            foreach ($arc['pairs'] as [$pa, $pb]) if ($this->matches($va, $pa)) $req[] = $pb;
            if ($req === [] && $arc['pairs'] !== []) return true;
            if ($req === [] && $arc['pairs'] === []) return $db !== [];
            foreach ($db as $c) foreach ($req as $pb) if ($this->matches((string)$c['value'], $pb)) return true;
            return false;
        }
        if ($arc['pairs'] === []) return false;
        foreach ($db as $c) {
            $conflict = false;
            foreach ($arc['pairs'] as [$pa, $pb]) if ($this->matches($va, $pa) && $this->matches((string)$c['value'], $pb)) { $conflict = true; break; }
            if (!$conflict) return true;
        }
        return false;
    }

    /**
     * Шаг 3. Детерминированный A*: разворачивает слоты в фиксированном порядке, ветвясь по кандидатам домена. Оценка
     * узла f = g (штраф выбранных слотов) + h (сумма наименьших штрафов оставшихся слотов — допустимая эвристика).
     * Тай-брейк — лексикографический ключ выбранных значений, поэтому результат один и тот же при том же входе.
     * @param list<string> $active слоты с непустым доменом
     * @param array<string,list<array<string,mixed>>> $domains
     * @return array{0:list<array<string,mixed>>,1:int} рецепты и число развёрнутых узлов
     */
    private function search(array $active, array $domains, int $maxPrototypes, int $budget): array
    {
        $n = count($active);
        $min = [];
        $suffix = array_fill(0, $n + 1, 0.0);
        for ($i = $n - 1; $i >= 0; $i--) {
            $m = INF;
            foreach ($domains[$active[$i]] as $c) $m = min($m, $this->slotCost($c));
            $min[$active[$i]] = $m === INF ? 0.0 : $m;
            $suffix[$i] = $suffix[$i + 1] + $min[$active[$i]];
        }
        $frontier = [['i' => 0, 'assign' => [], 'g' => 0.0, 'f' => $suffix[0], 'key' => '']];
        $prototypes = [];
        $evaluated = 0;
        while ($frontier !== [] && count($prototypes) < $maxPrototypes && $evaluated < $budget) {
            usort($frontier, static fn(array $x, array $y): int => $x['f'] <=> $y['f'] ?: strcmp($x['key'], $y['key']));
            $node = array_shift($frontier);
            $evaluated++;
            $i = $node['i'];
            if ($i >= $n) { $prototypes[] = $this->recipe($node['assign']); continue; }
            $key = $active[$i];
            foreach ($domains[$key] as $c) {
                $g = $node['g'] + $this->slotCost($c);
                $assign = $node['assign'];
                $assign[$key] = $c;
                $frontier[] = ['i' => $i + 1, 'assign' => $assign, 'g' => $g, 'f' => $g + $suffix[$i + 1],
                    'key' => $node['key'] . '|' . (string)$c['value']];
            }
        }
        usort($prototypes, static fn(array $x, array $y): int => $x['cost'] <=> $y['cost'] ?: strcmp($x['key'], $y['key']));
        $rank = 0;
        foreach ($prototypes as &$p) $p['rank'] = ++$rank;
        unset($p);
        return [$prototypes, $evaluated];
    }

    /** Штраф слота: 1 − доля родителя выбранного кандидата (сумма по слотам — отклонение долей от alpha), плюс переходный узел. */
    private function slotCost(array $c): float
    {
        $cost = 1.0 - (float)($c['share_weight'] ?? 0.0);
        if (($c['meta']['adapter'] ?? false) === true) $cost += (float)$this->weights['adapter'];
        return $cost;
    }

    /**
     * Рецепт свёртки: значения по слотам, фактические доли родителей, отклонение от alpha, свободные слоты,
     * переходные узлы, неразрешённые противоположности (их снимает мутация) и доказательство-адреса строк.
     * @param array<string,array<string,mixed>> $assign
     */
    private function recipe(array $assign): array
    {
        $values = [];
        $proof = [];
        $free = 0;
        $adapters = 0;
        $cost = 0.0;
        $shares = array_fill_keys(array_keys($this->alphas), 0.0);
        foreach ($assign as $key => $c) {
            $values[(string)$key] = (string)$c['value'];
            $cost += $this->slotCost($c);
            if (($c['meta']['free'] ?? false) === true) $free++;
            if (($c['meta']['adapter'] ?? false) === true) $adapters++;
            $op = (string)($c['origin_parent'] ?? '');
            if ($op !== '' && isset($shares[$op])) $shares[$op] += (float)$c['share_weight'];
            foreach ((array)($c['proof'] ?? []) as $p) $proof[] = (string)$p;
        }
        $total = array_sum($shares);
        if ($total > 0.0) foreach ($shares as $k => $v) $shares[$k] = $v / $total;
        $dev = 0.0;
        foreach ($this->alphas as $k => $a) $dev += abs(($shares[$k] ?? 0.0) - (float)$a);
        $conflicts = $this->recipeConflicts($assign);
        ksort($values);
        return [
            'rank' => 0,
            'key' => implode('|', array_values($values)),
            'cost' => round($cost, 6),
            'deviation' => round($dev, 6),
            'values' => $values,
            'parents_share' => array_map(static fn(float $v): float => round($v, 6), $shares),
            'free' => $free,
            'adapters' => $adapters,
            'needs_mutation' => $conflicts !== [],
            'conflicts' => $conflicts,
            'proof' => array_values(array_unique($proof)),
        ];
    }

    /** Пары выбранных значений, которые нельзя держать вместе (opposite_of / disjoint) — их разрешает оператор мутации. */
    private function recipeConflicts(array $assign): array
    {
        $vals = [];
        foreach ($assign as $key => $c) {
            if (($c['meta']['free'] ?? false) === true) continue;
            $vals[] = ['slot' => (string)$key, 'value' => (string)$c['value']];
        }
        $out = [];
        $n = count($vals);
        for ($i = 0; $i < $n; $i++) for ($j = $i + 1; $j < $n; $j++) {
            if ($this->opposed($vals[$i]['value'], $vals[$j]['value']))
                $out[] = ['a' => $vals[$i], 'b' => $vals[$j]];
        }
        return $out;
    }

    /** Значение (или его род) покрывается понятием: равенство либо путь по is_a. */
    private function matches(string $value, string $concept): bool
    {
        if ($value === '' || $concept === '') return false;
        if ($value === $concept) return true;
        return $this->world->isa($value, $concept);
    }

    /** Несовместимы ли два значения (в любом порядке): противоположность или доказанная несовместимость родов. */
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

    /** Удовлетворяет ли числовое значение величинного слота границе ситуации. */
    private function boundOk(string $value, string $op, float $val): bool
    {
        if (!is_numeric($value)) return true;
        $v = (float)$value;
        return match ($op) {
            '<=' => $v <= $val,
            '>=' => $v >= $val,
            '==', 'in' => abs($v - $val) < 1e-9,
            default => true,
        };
    }

    /** Обязателен ли слот: общий или спорный. Дополняющий и несовместимый — не обязателен. */
    private function required(int $index): bool
    {
        return (bool)($this->align['slots'][$index]['spec']['required'] ?? false);
    }

    /** @return array<string,float> нормы свёртки из rita_proto_weight */
    private static function weights(RitaMemory $mem): array
    {
        $w = [];
        foreach ($mem->rows('SELECT key_name, num FROM rita_proto_weight') as $r) $w[(string)$r['key_name']] = (float)$r['num'];
        return $w;
    }
}
