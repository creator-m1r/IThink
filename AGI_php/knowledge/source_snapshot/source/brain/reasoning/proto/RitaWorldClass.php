<?php
declare(strict_types=1);

/**
 * Класс картины мира для движка суперпозиции (Rita/docs/79-GENERATIVE-PROTOTYPING.md, раздел 4, ступени 1–2;
 * Rita/ai-engineer/11-CODEBASE-BLUEPRINT-40K.md, файл 18). Предметных классов в коде нет: объект создаётся из строк
 * картины мира и разворачивает свои слоты вверх по is_a.
 *
 * Что делает:
 *   1. развёртка — собирает слоты класса и его родов по видам из rita_proto_slot_kind, с учётом наследования и
 *      исключений (polarity '-'), которые уже отслеживает RitaWorld::relations;
 *   2. части — has_part даёт значения-части; у каждой части считается функциональная сигнатура
 *      FuncRole(p) = (used_for, ближайший содержательный род), по ней части далёких родителей ложатся в один слот;
 *   3. доли и факты — собирает записи-факты (связь или величина) с происхождением и статусом знания, готовые для
 *      выравнивания (RitaSlotAligner) и суперпозиции;
 *   4. ветви — эволюционная дистанция до другого класса и ближайший общий предок по графу is_a.
 *
 * Поле-связь опознаётся строкой rita_class_slot (range_ids, unit) для рода значения; поле-величина читается из
 * rita_measure. Никаких предметных слов в коде не хранится: виды слотов и сигнатура роли — данные.
 */
final class RitaWorldClass
{
    /** Виды слотов: связь → строка rita_proto_slot_kind. */
    private array $kindRows = [];
    private bool $kindsLoaded = false;
    /** Общие корни фундамента (rita_order rel.generic_roots): род из их числа слишком общий, чтобы быть сигнатурой. */
    private ?array $genericRoots = null;
    /** Карточки полей класса: rel → range_ids ближайшего поля (род значения слота). */
    private ?array $slotRanges = null;
    private ?array $partsCache = null;
    /** @var array<string, array<string, mixed>> */
    private array $funcCache = [];
    private ?array $factsCache = null;
    private ?array $depthsCache = null;

    private function __construct(
        private RitaMemory $mem,
        private RitaWorld $world,
        private RitaTrace $trace,
        private string $id,
        private array $concept,
    ) {}

    /** Класс мира по адресу понятия; null — понятия нет в картине мира (родителем быть не может, 79 раздел 6). */
    public static function of(RitaMemory $mem, RitaWorld $world, RitaTrace $trace, string $id): ?self
    {
        $c = $world->concept($id);
        return $c === null ? null : new self($mem, $world, $trace, $id, $c);
    }

    public function id(): string { return $this->id; }

    /** Хранилище класса: движок суперпозиции читает по нему нормы свёртки (rita_proto_weight). */
    public function mem(): RitaMemory { return $this->mem; }

    /** Картина мира: по ней движок проверяет противоположности и роды значений. */
    public function world(): RitaWorld { return $this->world; }

    /** След мысли: движок пишет туда шаг свёртки. */
    public function trace(): RitaTrace { return $this->trace; }

    public function head(): string { return (string)($this->concept['head'] ?? $this->id); }

    /** @return array<string, mixed> строка rita_concept */
    public function concept(): array { return $this->concept; }

    /** Ветвь вверх по is_a без повторов: [род, род рода, …]. */
    public function ancestors(): array { return $this->world->genera($this->id); }

    public function isa(string $other): bool { return $this->world->isa($this->id, $other); }

    /** Виды слотов движка: rel → строка rita_proto_slot_kind, по порядку ord. */
    public function slotKinds(): array
    {
        if ($this->kindsLoaded) return $this->kindRows;
        foreach ($this->mem->rows('SELECT * FROM rita_proto_slot_kind ORDER BY ord, rel') as $r) {
            $this->kindRows[(string)$r['rel']] = $r;
        }
        $this->kindsLoaded = true;
        return $this->kindRows;
    }

    public function slotKind(string $rel): ?array { return $this->slotKinds()[$rel] ?? null; }

    /**
     * Части класса с происхождением: has_part идёт через RitaWorld, поэтому исключения (lacks, polarity '-') и
     * перенос от рода уже учтены. → list<{id,qty,status,proof}>
     */
    public function parts(): array
    {
        if ($this->partsCache !== null) return $this->partsCache;
        $out = [];
        foreach ($this->world->relations($this->id, 'has_part') as $r) {
            $out[] = ['id' => (string)$r['obj'], 'qty' => $r['qty'], 'status' => (string)$r['status'], 'proof' => $r['proof']];
        }
        return $this->partsCache = $out;
    }

    /**
     * Функциональная сигнатура части (79, раздел 4, ступень 3; том 14, раздел 2):
     * FuncRole(p) = (used_for ⊆ acts, ближайший содержательный род). Обе части с одним назначением («ножка» и
     * «стойка») получают один ключ и ложатся в один выровненный слот как конкурирующие кандидаты.
     * → {uses: list<string>, genus: ?string, key: string, proof: list<string>}
     */
    public function funcRole(string $part): array
    {
        if (isset($this->funcCache[$part])) return $this->funcCache[$part];
        $rows = $this->world->relations($part, 'used_for');
        $uses = array_values(array_unique(array_map(static fn(array $r): string => (string)$r['obj'], $rows)));
        sort($uses);
        $proof = [];
        foreach ($rows as $r) foreach ($r['proof'] as $p) $proof[] = (string)$p;
        $genus = $this->world->genera($part)[0] ?? null;
        $roots = $this->genericRoots();
        $specific = $genus !== null && !isset($roots[$genus]) && $genus !== 'obj:part' ? $genus : null;
        if ($uses !== []) $key = 'uses:' . implode('+', $uses);
        elseif ($specific !== null) $key = 'genus:' . $specific;
        else $key = 'id:' . $part;
        return $this->funcCache[$part] = ['uses' => $uses, 'genus' => $genus, 'key' => $key, 'proof' => array_values(array_unique($proof))];
    }

    /** Слоты-величины класса и родов: ключ param:<имя> → {value, unit, range, status, proof}. */
    public function measureFacts(): array
    {
        $out = [];
        foreach ($this->world->slots($this->id) as $slot) {
            $param = (string)($slot['param'] ?? '');
            if ($param === '') continue;
            foreach ($this->world->fieldValues($this->id, $slot) as $v) {
                if (!isset($v['value'])) continue;
                $out[] = [
                    'field' => 'param:' . $param, 'rel' => 'param:' . $param, 'kind' => 'measure',
                    'value' => (string)$v['value'], 'role' => null, 'unit' => (string)($slot['unit'] ?? ''),
                    'range' => (string)($slot['range_ids'] ?? ''), 'qty' => null,
                    'status' => (string)($slot['_status'] ?? 'known'), 'proof' => array_values((array)($slot['_proof'] ?? [])),
                    'set_valued' => false, 'func_role' => false,
                ];
            }
        }
        return $out;
    }

    /**
     * Факты класса для выравнивания: связи по видам слотов и величины. Одна запись — один кандидат слота.
     * → list<{field,rel,kind,value,role,unit,range,qty,status,proof,set_valued,func_role}>
     */
    public function facts(): array
    {
        if ($this->factsCache !== null) return $this->factsCache;
        $out = [];
        foreach ($this->slotKinds() as $rel => $k) {
            $rows = $this->world->relations($this->id, (string)$rel);
            if ($rows === []) continue;
            $funcRole = (int)$k['func_role'] === 1;
            $setValued = (int)$k['set_valued'] === 1;
            $range = $this->slotRange((string)$rel);
            foreach ($rows as $r) {
                $value = (string)$r['obj'];
                $out[] = [
                    'field' => (string)$rel, 'rel' => (string)$rel, 'kind' => (string)$k['kind'], 'value' => $value,
                    'role' => $funcRole ? $this->funcRole($value)['key'] : null, 'unit' => '', 'range' => $range,
                    'qty' => $r['qty'], 'status' => (string)$r['status'], 'proof' => $r['proof'],
                    'set_valued' => $setValued, 'func_role' => $funcRole,
                ];
            }
        }
        foreach ($this->measureFacts() as $f) $out[] = $f;
        return $this->factsCache = $out;
    }

    /** Род значения поля-связи из ближайшей карточки класса (rita_class_slot range_ids); пусто — род не задан. */
    public function slotRange(string $rel): string
    {
        if ($this->slotRanges === null) {
            $this->slotRanges = [];
            foreach ($this->world->slots($this->id) as $slot) {
                $r = (string)($slot['rel'] ?? '');
                if ($r === '' || isset($this->slotRanges[$r])) continue;
                $this->slotRanges[$r] = (string)($slot['range_ids'] ?? '');
            }
        }
        return $this->slotRanges[$rel] ?? '';
    }

    /** Расстояния по is_a от класса до каждого предка (включая самого класса на нуле). */
    public function ancestorDepths(): array
    {
        if ($this->depthsCache !== null) return $this->depthsCache;
        $depth = [$this->id => 0];
        $queue = [$this->id];
        $budget = 4096;
        while ($queue !== [] && $budget-- > 0) {
            $cur = array_shift($queue);
            foreach ($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'is_a' AND polarity <> '-' ORDER BY n, obj", [$cur]) as $r) {
                $g = (string)$r['obj'];
                $d = $depth[$cur] + 1;
                if (!isset($depth[$g]) || $depth[$g] > $d) { $depth[$g] = $d; $queue[] = $g; }
            }
        }
        return $this->depthsCache = $depth;
    }

    /** Ближайший общий предок двух классов (нижний в дереве, затем меньший по адресу): null — ветви не сходятся. */
    public function commonAncestor(self $other): ?string
    {
        $a = $this->ancestorDepths();
        $b = $other->ancestorDepths();
        $best = null; $bestDepth = null;
        foreach ($a as $anc => $da) {
            if (!isset($b[$anc])) continue;
            // Глубина внутри своей ветви: ближайший предок — тот, чей наибольший путь наименьший.
            $d = max($da, $b[$anc]);
            if ($best === null || $d < $bestDepth || ($d === $bestDepth && (string)$anc < $best)) {
                $best = (string)$anc; $bestDepth = $d;
            }
        }
        return $best;
    }

    /** Эволюционная дистанция ветвей: число шагов от одного класса к другому через общий предок; null — нет предка. */
    public function distanceTo(self $other): ?int
    {
        $anc = $this->commonAncestor($other);
        if ($anc === null) return null;
        return $this->ancestorDepths()[$anc] + $other->ancestorDepths()[$anc];
    }

    /** @return array<string, true> общие корни фундамента (ключи для isset) */
    private function genericRoots(): array
    {
        if ($this->genericRoots === null) {
            $list = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'rel.generic_roots' AND version = 1"), 'key_name');
            $this->genericRoots = array_fill_keys(array_map('strval', $list), true);
        }
        return $this->genericRoots;
    }
}
