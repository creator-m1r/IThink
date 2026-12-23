<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../knowledge/world/RitaWorld.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaWord.php';

/**
 * Слои масштаба контекста (Rita/docs/39-COMPREHEND.md, раздел 13). Сущность — контейнер: пустой или наполненный
 * параметрами, свойствами, фактами со ссылками на другие сущности. Знание о ней раскладывается по слоям масштаба —
 * как человек видит мир глазом, в микроскоп, в телескоп:
 *
 *   atom    атомы и молекулы         меньше 10 нм     спектроскоп, электронный микроскоп
 *   micro   клетки, бактерии, вирусы 10 нм – 0,1 мм   микроскоп
 *   human   то, что видно глазом     0,1 мм – 10 км   глаз (слой по умолчанию)
 *   geo     материки, планета        10 км – 100 тыс. км   карта, спутник
 *   cosmic  звёзды, галактики        больше            телескоп
 *
 * Слой сущности — строка rita_scale_anchor у неё или у её рода (наследование по is_a), иначе — по размеру из rita_measure
 * (высота, длина, диаметр), иначе — человек. Слой контекста — у собеседника (рабочая память, scale): меняется просьбой
 * («посмотри под микроскопом», «в масштабе космоса», «приблизь») — слова rita_order scale.word по лемме ядра.
 *
 * Представление контейнера (view): общее — род, суть, связи и параметры в слое контекста и крупнее; мелкий слой скрыт и
 * назван, сколько там знания и каким «прибором» его увидеть; углублённое — всё, с пометкой слоя у каждой связи.
 */
final class RitaScale
{
    public const DEFAULT = 'human';
    /** @var array<string, array{n: int, title: string, min: float, max: float, tool: string}> */
    private array $scales = [];
    /** @var array<string, string> понятие → слой */
    private array $anchors = [];
    private array $memo = [];

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private ?RitaWord $word = null)
    {
        try {
            foreach ($mem->rows('SELECT * FROM rita_scale ORDER BY n') as $r) $this->scales[(string)$r['id']] = ['n' => (int)$r['n'], 'title' => (string)$r['title_ru'], 'min' => (float)$r['min_m'], 'max' => (float)$r['max_m'], 'tool' => (string)$r['tool_ru']];
            foreach ($mem->rows('SELECT concept, scale FROM rita_scale_anchor') as $r) $this->anchors[(string)$r['concept']] = (string)$r['scale'];
        } catch (Throwable) { }
    }

    public function scales(): array { return $this->scales; }
    public function title(string $s): string { return $this->scales[$s]['title'] ?? $s; }
    public function tool(string $s): string { return $this->scales[$s]['tool'] ?? ''; }
    private function n(string $s): int { return $this->scales[$s]['n'] ?? ($this->scales[self::DEFAULT]['n'] ?? 3); }

    /** Слой сущности: своя метка, метка рода, размер из параметров, иначе человек. → [слой, основание] */
    public function of(string $concept): array
    {
        if (isset($this->memo[$concept])) return $this->memo[$concept];
        if (isset($this->anchors[$concept])) return $this->memo[$concept] = [$this->anchors[$concept], 'rita_scale_anchor:' . $concept];
        foreach ($this->world->genera($concept) as $g) if (isset($this->anchors[$g])) return $this->memo[$concept] = [$this->anchors[$g], 'rita_scale_anchor:' . $g . ' (род)'];
        // Размер из параметров: высота, длина, диаметр, радиус — в метрах.
        try {
            foreach ($this->mem->rows("SELECT param, num, den, unit FROM rita_measure WHERE concept = ? AND param IN ('height', 'length', 'diameter', 'radius', 'size', 'width')", [$concept]) as $m) {
                $f = ['нм' => 1e-9, 'мкм' => 1e-6, 'мм' => 1e-3, 'см' => 1e-2, 'м' => 1.0, 'км' => 1e3, 'а. е.' => 1.496e11, 'св. год' => 9.461e15][(string)$m['unit']] ?? null;
                if ($f === null || (int)$m['den'] === 0) continue;
                $size = (int)$m['num'] / (int)$m['den'] * $f;
                foreach ($this->scales as $id => $s) if ($size >= $s['min'] && $size < $s['max']) return $this->memo[$concept] = [$id, "rita_measure:{$concept}|{$m['param']}"];
            }
        } catch (Throwable) { }
        return $this->memo[$concept] = [self::DEFAULT, 'по умолчанию'];
    }

    /**
     * Смена слоя по словам реплики (леммы разбора): «микроскоп», «атом» — этот слой; «приблизь» — на слой мельче,
     * «отдали» — крупнее. → новый слой или null
     */
    public function shift(array $lemmas, string $current): ?string
    {
        $rows = [];
        try { $rows = $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'scale.word' AND version = 1 ORDER BY n"); } catch (Throwable) { }
        $byKey = []; foreach ($rows as $r) $byKey[(string)$r['key_name']] = (string)$r['dir'];
        foreach ($lemmas as $l) {
            $d = $byKey[(string)$l] ?? null;
            if ($d === null) continue;
            if ($d === 'finer' || $d === 'coarser') {
                $order = array_keys($this->scales); $i = array_search($current, $order, true);
                if ($i === false) continue;
                $j = $d === 'finer' ? $i - 1 : $i + 1;
                return $order[$j] ?? null;
            }
            if (isset($this->scales[$d])) return $d;
        }
        return null;
    }

    /**
     * Контейнер сущности в слое контекста. $deep — углублённое представление (все слои). →
     * { id, scale, scale_basis, genus, essence, here: [{rel, obj, scale}], finer: {слой: n}, coarser: [...], measures, hidden_hint }
     */
    public function view(string $concept, string $context = self::DEFAULT, bool $deep = false): array
    {
        [$own, $basis] = $this->of($concept);
        $here = []; $finer = []; $coarser = [];
        $rels = [];
        try { $rels = $this->mem->rows('SELECT rel, obj, qty, status FROM rita_relation WHERE subj = ? ORDER BY rel, n', [$concept]); } catch (Throwable) { }
        foreach ($rels as $r) {
            $obj = (string)$r['obj'];
            $os = $this->layerFor($concept, (string)$r['rel'], $obj, $context);
            $item = ['rel' => (string)$r['rel'], 'obj' => $obj, 'name' => $this->name($obj), 'scale' => $os, 'qty' => $r['qty']];
            if ($deep || $this->n($os) >= $this->n($context)) { $here[] = $item; if ($this->n($os) > $this->n($context)) $coarser[] = $item; }
            else $finer[$os] = ($finer[$os] ?? 0) + 1;
        }
        // Слои контейнера: свои строки сущности и строки родов, которые сущность не отменила своим «нет» (lacks).
        $ownRows = []; $lacks = [];
        foreach ($this->layerRows($concept) as $r) { $ownRows[$r['scale'] . '|' . $r['rel'] . '|' . $r['obj']] = true; if ($r['rel'] === 'lacks') $lacks[$r['obj']] = true; }
        $layers = [];
        foreach ([$concept, ...$this->world->genera($concept)] as $k => $src) foreach ($this->layerRows($src) as $r) {
            $key = $r['scale'] . '|' . $r['rel'] . '|' . $r['obj'];
            if ($k > 0 && (isset($ownRows[$key]) || isset($lacks[$r['obj']]))) continue;
            if (isset($layers[$key])) continue;
            $layers[$key] = ['rel' => $r['rel'], 'obj' => $r['obj'], 'name' => $this->name($r['obj']), 'scale' => $r['scale'], 'qty' => $r['qty'], 'from' => $k === 0 ? 'own' : $src, 'status' => $r['status']];
        }
        foreach ($layers as $item) {
            if ($item['rel'] === 'lacks' && $item['from'] !== 'own') continue;
            if ($deep || $this->n($item['scale']) >= $this->n($context)) $here[] = $item;
            else $finer[$item['scale']] = ($finer[$item['scale']] ?? 0) + 1;
        }
        $measures = [];
        try { foreach ($this->mem->rows('SELECT param, title_ru, num, den, unit FROM rita_measure WHERE concept = ?', [$concept]) as $m) $measures[] = ['param' => $m['param'], 'title' => $m['title_ru'], 'value' => (int)$m['den'] === 1 ? (string)$m['num'] : $m['num'] . '/' . $m['den'], 'unit' => $m['unit']]; } catch (Throwable) { }
        $hint = [];
        foreach ($finer as $s => $n) $hint[] = ['scale' => $s, 'title' => $this->title($s), 'tool' => $this->tool($s), 'facts' => $n];
        $g = $this->world->genus($concept);
        return ['id' => $concept, 'name' => $this->name($concept), 'scale' => $own, 'scale_title' => $this->title($own), 'scale_basis' => $basis, 'context' => $context, 'deep' => $deep,
            'genus' => $g, 'genus_name' => $g !== null ? $this->name($g) : null, 'essence' => $this->world->essence($concept), 'here' => $here, 'coarser' => $coarser,
            'measures' => $measures, 'hidden' => $hint];
    }

    /** Связи состава: часть — в слое не крупнее целого. */
    private const COMPOSITION = ['has_part', 'made_of', 'made_from', 'contains', 'consists_of'];

    /**
     * Слой факта «сущность — связь — значение». Правило состава: части вещества мельче самого вещества — «вода состоит
     * из водорода» в слое атомов, хотя водород в картине мира — вещество, видимое в мире человека. Иначе — слой значения.
     */
    public function layerFor(string $subj, string $rel, string $obj, string $fallback = self::DEFAULT): string
    {
        $os = $this->world->concept($obj) !== null ? $this->of($obj)[0] : $fallback;
        if (!in_array($rel, self::COMPOSITION, true)) return $os;
        [$ss] = $this->of($subj);
        $substance = $this->world->isa($subj, 'obj:substance') || $this->world->isa($subj, 'obj:matter');
        if ($substance && $this->world->concept($obj) !== null && ($this->world->isa($obj, 'obj:substance') || $this->world->isa($obj, 'obj:chemical_element') || $this->world->isa($obj, 'obj:matter'))) return 'atom';
        // Часть не крупнее целого: у предмета мира человека часть из космоса быть не может — берётся слой целого.
        return $this->n($os) > $this->n($ss) ? $ss : $os;
    }

    private array $layerMemo = [];

    private function layerRows(string $concept): array
    {
        if (isset($this->layerMemo[$concept])) return $this->layerMemo[$concept];
        try { return $this->layerMemo[$concept] = $this->mem->rows('SELECT scale, rel, obj, qty, status FROM rita_entity_layer WHERE concept = ? ORDER BY scale, rel, obj', [$concept]); }
        catch (Throwable) { return $this->layerMemo[$concept] = []; }
    }

    /**
     * Записать факт в слой контейнера сущности. Слой не указан — по слою значения (атом водорода в составе — атомы).
     * → слой, в который записано
     */
    public function put(string $concept, string $rel, string $obj, ?string $scale = null, ?string $qty = null, string $status = 'given', string $source = 'dialog'): string
    {
        $scale ??= $this->layerFor($concept, $rel, $obj);
        $this->mem->exec('REPLACE INTO rita_entity_layer (concept, scale, rel, obj, qty, status, source) VALUES (?,?,?,?,?,?,?)', [$concept, $scale, $rel, $obj, $qty, $status, $source]);
        unset($this->layerMemo[$concept]);
        return $scale;
    }

    private function name(string $c): string
    {
        $x = $this->world->concept($c);
        return $x !== null ? trim(($x['mods'] ? $x['mods'] . ' ' : '') . $x['head']) : $c;
    }
}
