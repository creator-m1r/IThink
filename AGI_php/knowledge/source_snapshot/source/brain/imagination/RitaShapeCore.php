<?php
declare(strict_types=1);

/**
 * Ядро образов (Rita/docs/30-IMAGINATION.md, раздел 10; D-233m): из множества увиденных контуров понятия — средние формы
 * по сторонам и позам. Каждый контур (64 точки, Rita/js/rita-shape.mjs) относится:
 *
 *   1. к стороне — по силуэту воображаемого каркаса понятия: какой вид (side, front, top) ближе (mind/RitaRecognize);
 *   2. к позе — ближайшая средняя форма этой стороны (разница форм плюс разница пропорций рамки, вес eye.pose aspect),
 *      если она ближе порога rita_order eye.pose split; иначе — новая поза
 *      (не больше eye.pose max на сторону, дальше — в ближайшую);
 *   3. средняя формы позы обновляется скользящим средним после выравнивания начала обхода; там же — средние признаки
 *      силуэта, рамка, последние палитра и текстура.
 *
 * Ядро не растёт с числом снимков: миллион кошек уточняет те же средние. Позы одной стороны — ключевые кадры анимации,
 * средние формы разных сторон — объём (визуальная оболочка в руках, Rita/js/rita-imagine-hull.mjs).
 */
final class RitaShapeCore
{
    public function __construct(private RitaMemory $mem, private RitaTrace $trace, private RitaRecognize $recognize) {}

    /**
     * Влить увиденный контур в ядро понятия. $o — объект глаза-учителя (shape, aspect, features, palette, texture).
     * → { view, pose, n, new } или null, если формы нет
     */
    public function learn(string $concept, array $o, string $source): ?array
    {
        $shape = self::shapeOf($o['shape'] ?? null);
        if ($shape === null) return null;
        $features = array_map('floatval', array_filter((array)($o['features'] ?? []), 'is_numeric'));
        $view = count($features) >= 8 ? $this->recognize->view($features, $concept) : 'side';
        $split = (float)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'eye.pose' AND version = 1 AND key_name = 'split'") ?? 0.07);
        $max = (int)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'eye.pose' AND version = 1 AND key_name = 'max'") ?? 6);
        // Форма нормирована по рамке — пропорции рамки (лежит вытянуто, сидит высоко) входят в расстояние отдельно.
        $wAspect = (float)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'eye.pose' AND version = 1 AND key_name = 'aspect'") ?? 0.1);
        $aspect = max(0.05, min(20, (float)($o['aspect'] ?? 1)));
        $best = null;
        $rows = $this->mem->rows('SELECT * FROM rita_shape_core WHERE concept = ? AND view = ? ORDER BY pose', [$concept, $view]);
        foreach ($rows as $r) {
            $m = self::shapeOf(json_decode((string)$r['shape'], true));
            if ($m === null) continue;
            [$d, $shift] = self::distance($m, $shape);
            $d += $wAspect * abs(log($aspect / max(0.05, (float)$r['aspect'])));
            if ($best === null || $d < $best['d']) $best = ['row' => $r, 'mean' => $m, 'd' => $d, 'shift' => $shift];
        }
        $palette = array_values(array_filter((array)($o['palette'] ?? []), fn($c) => is_string($c) && preg_match('/^#[0-9a-f]{6}$/', $c)));
        $texture = is_array($o['texture'] ?? null) && strlen((string)($o['texture']['rgba'] ?? '')) <= 40000 ? json_encode(['w' => (int)$o['texture']['w'], 'h' => (int)$o['texture']['h'], 'rgba' => (string)$o['texture']['rgba']]) : null;
        if ($best === null || ($best['d'] > $split && count($rows) < $max)) {
            $pose = (int)$this->mem->value('SELECT COALESCE(MAX(pose), 0) FROM rita_shape_core WHERE concept = ? AND view = ?', [$concept, $view]) + 1;
            $this->mem->exec('REPLACE INTO rita_shape_core (concept, view, pose, n, shape, aspect, features, palette, texture, source) VALUES (?,?,?,?,?,?,?,?,?,?)',
                [$concept, $view, $pose, 1, json_encode($shape), $aspect, json_encode($features), json_encode($palette), $texture, $source]);
            $this->trace->step('learn', 'mind.shape_core@1', "{$concept} {$view}: новая поза {$pose}", ["rita_shape_core:{$concept}|{$view}|{$pose}"]);
            return ['view' => $view, 'pose' => $pose, 'n' => 1, 'new' => true];
        }
        // Скользящее среднее: форма выравнивается по началу обхода средней, признаки и рамка — тоже средние.
        $r = $best['row'];
        $n = (int)$r['n'] + 1;
        $k = count($shape);
        $mean = [];
        foreach ($best['mean'] as $i => [$u, $v]) {
            [$su, $sv] = $shape[($i + $best['shift'] + $k) % $k];
            $mean[] = [round($u + ($su - $u) / $n, 4), round($v + ($sv - $v) / $n, 4)];
        }
        $old = json_decode((string)$r['features'], true) ?: [];
        foreach ($features as $f => $x) $old[$f] = round((float)($old[$f] ?? $x) + ($x - (float)($old[$f] ?? $x)) / $n, 4);
        $this->mem->exec('UPDATE rita_shape_core SET n = ?, shape = ?, aspect = ?, features = ?, palette = ?, texture = COALESCE(?, texture), source = ? WHERE concept = ? AND view = ? AND pose = ?',
            [$n, json_encode($mean), round((float)$r['aspect'] + ($aspect - (float)$r['aspect']) / $n, 4), json_encode($old), $palette !== [] ? json_encode($palette) : (string)$r['palette'], $texture, $source, $concept, $view, (int)$r['pose']]);
        $this->trace->step('learn', 'mind.shape_core@1', "{$concept} {$view}: поза {$r['pose']}, снимков {$n}", ["rita_shape_core:{$concept}|{$view}|{$r['pose']}"]);
        return ['view' => $view, 'pose' => (int)$r['pose'], 'n' => $n, 'new' => false];
    }

    /** Ядро понятия для воображения: по каждой стороне — позы от самой частой. @return list<array<string, mixed>> */
    public function of(string $concept, int $poses = 4): array
    {
        $out = [];
        $per = [];
        foreach ($this->mem->rows('SELECT * FROM rita_shape_core WHERE concept = ? ORDER BY view, n DESC, pose', [$concept]) as $r) {
            if (($per[$r['view']] = ($per[$r['view']] ?? 0) + 1) > $poses) continue;
            $this->trace->read("rita_shape_core:{$concept}|{$r['view']}|{$r['pose']}");
            $out[] = ['view' => (string)$r['view'], 'pose' => (int)$r['pose'], 'n' => (int)$r['n'], 'shape' => json_decode((string)$r['shape'], true),
                'aspect' => (float)$r['aspect'], 'palette' => json_decode((string)$r['palette'], true) ?: [], 'texture' => $r['texture'] === null ? null : json_decode((string)$r['texture'], true)];
        }
        return $out;
    }

    /** Форма из 64 точек в долях 0…1 или null. */
    private static function shapeOf(mixed $s): ?array
    {
        if (!is_array($s) || count($s) < 16 || count($s) > 256) return null;
        $out = [];
        foreach ($s as $p) {
            if (!is_array($p) || count($p) !== 2 || !is_numeric($p[0]) || !is_numeric($p[1])) return null;
            $out[] = [max(0.0, min(1.0, (float)$p[0])), max(0.0, min(1.0, (float)$p[1]))];
        }
        return $out;
    }

    /** Расстояние форм — среднее расстояние точек при лучшем сдвиге начала (±n/8), как shapeDistance в Rita/js/rita-shape.mjs. → [d, shift] */
    public static function distance(array $a, array $b): array
    {
        $n = count($a);
        if (count($b) !== $n) return [INF, 0];
        $w = max(1, (int)round($n / 8));
        $best = [INF, 0];
        for ($s = -$w; $s <= $w; $s++) {
            $d = 0.0;
            for ($i = 0; $i < $n; $i++) { $q = $b[($i + $s + $n) % $n]; $d += hypot($a[$i][0] - $q[0], $a[$i][1] - $q[1]); }
            if ($d / $n < $best[0]) $best = [$d / $n, $s];
        }
        return $best;
    }
}
