<?php
declare(strict_types=1);

/**
 * Мышление над увиденным (Rita/docs/26-VISION.md): сцена rita-vision-scene/1 от зрения на устройстве (Rita/js/rita-see.mjs)
 * → понятия. Зрение даёт числа, мышление решает, что это:
 *
 *   форма   — таблица ветвлений see.shape над признаками объекта (круглость, заполненность рамки, вытянутость, углы,
 *             отверстия, выпуклость — целыми, ×100): круг, кольцо, квадрат, прямоугольник, треугольник, овал, полоса…;
 *   цвет    — таблица see.color над h, s, v: красный, синий, белый, серый…;
 *   величина — таблица see.size над долей кадра: большой, маленький;
 *   на что похож — если известен масштаб, размер в мм сравнивается с обычными размерами предметов картины мира
 *             (rita_typical_size): две большие стороны в полтора раза друг от друга — «по размеру похоже на книгу».
 *
 * Все названия и пороги — данные (Rita/kb/92-brain-vision.sql); в коде только порядок и сравнение.
 */
final class RitaSee
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaBranch $branch, private RitaTrace $trace) {}

    /**
     * → { objects: list<{id, shape, color, size_word, w, h, unit, share, like: ?string}>, relations: list<{a, rel, b}>, scale: bool }
     */
    public function understand(array $scene): array
    {
        $objs = [];
        foreach (array_slice((array)($scene['objects'] ?? []), 0, 40) as $o) {
            if (!is_array($o) || !isset($o['id'])) continue;
            $f = [
                'aspect' => (int)round(100 * (float)($o['aspect'] ?? 1)), 'extent' => (int)round(100 * (float)($o['extent'] ?? 0)),
                'circularity' => (int)round(100 * (float)($o['circularity'] ?? 0)), 'convexity' => (int)round(100 * (float)($o['convexity'] ?? 0)),
                'elongation' => (int)round(100 * (float)($o['elongation'] ?? 1)), 'corners' => (int)($o['corners'] ?? 0),
                'holes' => (int)($o['holes'] ?? 0), 'symmetry' => (int)round(100 * (float)($o['symmetry'] ?? 0)),
                'share' => (int)round((float)($o['share'] ?? 0)),
                'h' => (int)($o['color']['h'] ?? 0), 's' => (int)($o['color']['s'] ?? 0), 'v' => (int)($o['color']['v'] ?? 0),
            ];
            $shape = $this->branch->decide('see.shape', $f)['value'];
            $color = $this->branch->decide('see.color', $f)['value'];
            $sizeWord = $this->branch->decide('see.size', $f)['value'];
            $unit = (string)($o['size']['unit'] ?? 'px');
            $w = (int)($o['size']['w'] ?? 0); $h = (int)($o['size']['h'] ?? 0);
            $objs[] = ['id' => (string)$o['id'], 'shape' => $shape, 'color' => $color === 'none' ? null : $color, 'size_word' => $sizeWord === 'none' ? null : $sizeWord,
                'w' => $w, 'h' => $h, 'unit' => $unit, 'share' => $f['share'], 'like' => $unit === 'mm' ? $this->like($w, $h) : null];
        }
        $ids = array_column($objs, 'id');
        $rels = array_values(array_filter((array)($scene['relations'] ?? []), fn($r) => is_array($r) && in_array($r['a'] ?? null, $ids, true) && in_array($r['b'] ?? null, $ids, true)));
        $this->trace->step('mind', 'mind.see@1', count($objs) . ' объектов: ' . implode(', ', array_map(fn($o) => $o['shape'] . ($o['color'] ? '/' . $o['color'] : ''), $objs)));
        return ['objects' => $objs, 'relations' => $rels, 'scale' => ($scene['scale']['mmPerPx'] ?? null) !== null];
    }

    /** На какой предмет похож по размеру: две стороны объекта против двух больших сторон обычного размера (±50 %). */
    private function like(int $w, int $h): ?string
    {
        if ($w <= 0 || $h <= 0) return null;
        $a = max($w, $h); $b = min($w, $h);
        $best = null; $bestErr = null;
        foreach ($this->mem->rows("SELECT * FROM rita_typical_size WHERE concept LIKE 'obj:%' ORDER BY concept") as $t) {
            $d = [(int)$t['length'], (int)$t['width'], (int)$t['height']];
            rsort($d);
            if ($d[1] <= 0) continue;
            // Отношение сторон: внутри полутора раз в обе стороны; ошибка — сумма модулей логарифмов.
            $ra = $a / $d[0]; $rb = $b / $d[1];
            if ($ra < 2 / 3 || $ra > 1.5 || $rb < 2 / 3 || $rb > 1.5) continue;
            $err = abs(log($ra)) + abs(log($rb));
            if ($this->world->concept((string)$t['concept']) === null || in_array($t['concept'], ['obj:thing', 'obj:furniture'], true)) continue;
            if ($bestErr === null || $err < $bestErr) { $best = (string)$t['concept']; $bestErr = $err; }
        }
        if ($best !== null) $this->trace->read("rita_typical_size:{$best}");
        return $best;
    }
}
