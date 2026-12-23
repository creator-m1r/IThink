<?php
declare(strict_types=1);

/**
 * Представления сущности (Rita/docs/51-ENTITY-MODEL.md, этапы 22 и 24, D-273r) — аналог мультимодальности: одна сущность
 * в нескольких видах. Реестр не пишется руками — собирается из таблиц, где представления уже есть:
 *   word — имя (rita_concept); frame — рамка смысла (rita_cross_frame); shape3d — изделие САПР с шаблоном операций ядра
 *   (rita_product, по слову имени); wireframe — каркас образа (rita_wireframe); contour — контур (rita_contour);
 *   pose — ядро образа (rita_shape_core); size — типичный размер (rita_typical_size).
 * Сверка строение ↔ 3D: детали шаблона изделия («box name=ножка …») против связей has_part понятия.
 */
final class RitaRepr
{
    private const TABLES = ['frame' => 'rita_cross_frame', 'wireframe' => 'rita_wireframe', 'contour' => 'rita_contour', 'pose' => 'rita_shape_core', 'size' => 'rita_typical_size'];

    public function __construct(private RitaMemory $mem, private RitaWorld $world) {}

    /** Виды представлений понятия: [вид => адрес]. */
    public function of(string $c): array
    {
        $con = $this->world->concept($c);
        if ($con === null) return [];
        $out = ['word' => "rita_concept:{$c}"];
        foreach (self::TABLES as $kind => $t) {
            try { if ($this->mem->value("SELECT 1 FROM {$t} WHERE concept = ? LIMIT 1", [$c]) !== null) $out[$kind] = "{$t}:{$c}"; } catch (Throwable) { }
        }
        if (($p = $this->product($c)) !== null) $out['shape3d'] = "rita_product:{$p['name']}";
        return $out;
    }

    /** Изделие САПР понятия: имя изделия — главное слово понятия или слово его списка слов. */
    public function product(string $c): ?array
    {
        $head = (string)($this->world->concept($c)['head'] ?? '');
        if ($head === '') return null;
        try { $rows = $this->mem->rows('SELECT name, words, template FROM rita_product'); } catch (Throwable) { return null; }
        foreach ($rows as $r) if ($r['name'] === $head || in_array($head, array_map('trim', explode(',', (string)$r['words'])), true)) return $r;
        return null;
    }

    /** Сверка строение ↔ 3D: детали шаблона как понятия против has_part. → {parts3d, rel, both, only3d, onlyRel} или null */
    public function checkParts(string $c): ?array
    {
        $p = $this->product($c);
        if ($p === null) return null;
        preg_match_all('/name=([\p{L}]+)/u', (string)$p['template'], $mm);
        $parts = [];
        foreach (array_unique($mm[1]) as $w) {
            $id = $this->world->findByName(mb_strtolower($w), []);
            if ($id !== null) $parts[$id] = $w;
        }
        $rel = array_column($this->world->relations($c, 'has_part'), 'obj');
        $both = array_values(array_intersect(array_keys($parts), $rel));
        return ['product' => $p['name'], 'parts3d' => array_keys($parts), 'rel' => $rel, 'both' => $both,
            'only3d' => array_values(array_diff(array_keys($parts), $rel)), 'onlyRel' => array_values(array_diff($rel, array_keys($parts)))];
    }

    /** Покрытие: понятий с не меньше чем двумя видами, по видам; сверка изделий. */
    public function coverage(): array
    {
        $kinds = []; $multi = 0; $checked = 0; $agree = 0;
        foreach (array_column($this->mem->rows("SELECT id FROM rita_concept WHERE id LIKE 'obj:%'"), 'id') as $c) {
            $r = $this->of((string)$c);
            foreach (array_keys($r) as $k) $kinds[$k] = ($kinds[$k] ?? 0) + 1;
            if (count($r) >= 2) $multi++;
            if (isset($r['shape3d']) && ($x = $this->checkParts((string)$c)) !== null && $x['parts3d'] !== []) { $checked++; if ($x['both'] !== []) $agree++; }
        }
        return ['multi' => $multi, 'kinds' => $kinds, 'products_checked' => $checked, 'products_agree' => $agree];
    }
}
