<?php
declare(strict_types=1);

/**
 * Сверка увиденного с воображаемым — зрение без обучения (Rita/docs/30-IMAGINATION.md, раздел 8; D-231m). Объект кадра
 * (признаки силуэта от Rita/js/rita-see.mjs) сравнивается с подписями силуэтов образов (rita_wireframe_sign — те же
 * признаки силуэта каркаса, посчитанные тем же кодом): «на снимке кошка?» — похож ли силуэт на мой образ кошки и не
 * похож ли он больше на другой образ.
 *
 * Расстояние — взвешенная сумма разниц признаков (вытянутость и число углов — по логарифму отношения, доли — по
 * разнице, отверстия — есть или нет); веса — данные (rita_order see.sign), совпадение — exp(−расстояние) в процентах,
 * порог «похоже» — rita_order see.sign.limit. Образ понятия — его каркас или каркас ближайшего рода (как в воображении).
 */
final class RitaRecognize
{
    /** @var array<string, float> */
    private array $weights = [];
    /** Источник, чьи контуры не в счёт: снимок не проверяют контуром, выученным с него же. */
    private ?string $exclude = null;

    public function exclude(?string $source): self { $this->exclude = $source; return $this; }

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaTrace $trace, private RitaImagine $imagine)
    {
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'see.sign' AND version = 1 ORDER BY n") as $r) $this->weights[(string)$r['key_name']] = (float)$r['dir'];
    }

    /** Пороги, %: like — «похоже»; margin — насколько другой образ должен подходить лучше, чтобы назвать его. */
    public function limit(string $key = 'like'): int
    {
        return (int)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'see.sign.limit' AND version = 1 AND key_name = ?", [$key]) ?? 60);
    }

    /**
     * Насколько объект кадра похож на образ понятия: лучший из видов. → { concept, from, view, score } или null, если у
     * понятия нет образа.
     */
    public function match(array $obj, string $concept): ?array
    {
        $fr = $this->imagine->frame($concept);
        if ($fr === null) return null;
        $best = null;
        foreach ($this->mem->rows('SELECT * FROM rita_wireframe_sign WHERE concept = ? ORDER BY view', [$fr['from']]) as $s) {
            $d = $this->distance($obj, $s);
            if ($best === null || $d < $best['d']) $best = ['concept' => $concept, 'from' => (string)$fr['from'], 'view' => (string)$s['view'], 'd' => $d];
        }
        // Увиденное в реальности (глаз-учитель, D-232m): признаки запомненных силуэтов этого понятия — тоже образ.
        foreach ($this->seen($concept) as $s) {
            $d = $this->distance($obj, $s);
            if ($d < $best['d']) $best = ['concept' => $concept, 'from' => (string)$fr['from'], 'view' => 'seen', 'd' => $d, 'seen' => $s['n']];
        }
        if ($best === null) return null;
        $best['addr'] = $best['view'] === 'seen' ? "rita_contour:{$concept}|{$best['seen']}" : "rita_wireframe_sign:{$best['from']}|{$best['view']}";
        $this->trace->read($best['addr']);
        return $best + ['score' => (int)round(100 * exp(-$best['d']))];
    }

    /**
     * На какой образ объект похож больше всего (среди всех каркасов памяти). except — понятие, чей каркас не в счёт: второй
     * лучший ищется среди других форм (у животного, млекопитающего и пресмыкающегося каркас один — «четвероногое»).
     * → match или null
     */
    public function best(array $obj, ?string $except = null): ?array
    {
        $best = null;
        $skip = $except === null ? null : ($this->imagine->frame($except)['frame'] ?? null);
        foreach ($this->mem->rows('SELECT concept, view, aspect, extent, circularity, convexity, elongation, holes, corners, symmetry FROM rita_wireframe_sign ORDER BY concept, view') as $s) {
            if ($except !== null && ($s['concept'] === $except || ($skip !== null && ($this->imagine->frame((string)$s['concept'])['frame'] ?? null) === $skip))) continue;
            $d = $this->distance($obj, $s);
            if ($best === null || $d < $best['d']) $best = ['concept' => (string)$s['concept'], 'from' => (string)$s['concept'], 'view' => (string)$s['view'], 'd' => $d];
        }
        // Увиденные контуры всех понятий — тоже образы для узнавания.
        foreach ($this->mem->rows('SELECT concept, n, features, source FROM rita_contour WHERE features IS NOT NULL ORDER BY concept, n') as $r) {
            if ($this->exclude !== null && $r['source'] === $this->exclude) continue;
            $c = (string)$r['concept'];
            if ($except !== null && ($c === $except || ($skip !== null && ($this->imagine->frame($c)['frame'] ?? null) === $skip))) continue;
            $s = $this->signOf((string)$r['features']);
            if ($s === null) continue;
            $d = $this->distance($obj, $s);
            if ($best === null || $d < $best['d']) $best = ['concept' => $c, 'from' => $c, 'view' => 'seen', 'd' => $d, 'seen' => (int)$r['n']];
        }
        if ($best === null) return null;
        $best['addr'] = $best['view'] === 'seen' ? "rita_contour:{$best['concept']}|{$best['seen']}" : "rita_wireframe_sign:{$best['concept']}|{$best['view']}";
        $this->trace->read($best['addr']);
        return $best + ['score' => (int)round(100 * exp(-$best['d']))];
    }

    /**
     * С какой стороны увиден силуэт: вид каркаса понятия, ближайший по признакам, — среди видов, с которых обычно снимают
     * (rita_order eye.views: сбоку, спереди; сверху снимки редки, а компактный силуэт с ним путается).
     */
    public function view(array $obj, string $concept): string
    {
        $fr = $this->imagine->frame($concept);
        $views = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'eye.views' AND version = 1 ORDER BY n"), 'key_name') ?: ['side', 'front'];
        $best = [$views[0], INF];
        if ($fr !== null) foreach ($this->mem->rows('SELECT * FROM rita_wireframe_sign WHERE concept = ? ORDER BY view', [$fr['from']]) as $s) {
            if (!in_array($s['view'], $views, true)) continue;
            $d = $this->distance($obj, $s);
            if ($d < $best[1]) $best = [(string)$s['view'], $d];
        }
        return $best[0];
    }

    /** Признаки увиденных силуэтов понятия — в виде подписи (доли ×100). @return list<array<string, mixed>> */
    private function seen(string $concept): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT n, features, source FROM rita_contour WHERE concept = ? AND features IS NOT NULL ORDER BY n', [$concept]) as $r) {
            if ($this->exclude !== null && $r['source'] === $this->exclude) continue;
            if (($s = $this->signOf((string)$r['features'])) !== null) $out[] = $s + ['n' => (int)$r['n']];
        }
        return $out;
    }

    private function signOf(string $json): ?array
    {
        $f = json_decode($json, true);
        if (!is_array($f) || count($f) < 8) return null;
        $s = [];
        foreach (['aspect', 'extent', 'circularity', 'convexity', 'elongation', 'symmetry'] as $k) $s[$k] = 100 * (float)($f[$k] ?? 0);
        $s['holes'] = (int)($f['holes'] ?? 0); $s['corners'] = (int)($f['corners'] ?? 0);
        return $s;
    }

    /** Признаки объекта кадра (доли) против подписи (доли ×100). */
    private function distance(array $o, array $s): float
    {
        $w = fn(string $k) => $this->weights[$k] ?? 1.0;
        $lg = fn(float $a, float $b) => abs(log(max($a, 0.01) / max($b, 0.01)));
        return $w('aspect') * $lg((float)($o['aspect'] ?? 1), $s['aspect'] / 100)
            + $w('elongation') * $lg((float)($o['elongation'] ?? 1), $s['elongation'] / 100)
            + $w('extent') * abs((float)($o['extent'] ?? 0) - $s['extent'] / 100)
            + $w('circularity') * abs((float)($o['circularity'] ?? 0) - $s['circularity'] / 100)
            + $w('convexity') * abs((float)($o['convexity'] ?? 0) - $s['convexity'] / 100)
            + $w('symmetry') * abs((float)($o['symmetry'] ?? 0) - $s['symmetry'] / 100)
            + $w('holes') * (((int)($o['holes'] ?? 0) > 0) !== ((int)$s['holes'] > 0) ? 1 : 0)
            + $w('corners') * $lg(1 + (float)($o['corners'] ?? 0), 1 + (float)$s['corners']);
    }
}
