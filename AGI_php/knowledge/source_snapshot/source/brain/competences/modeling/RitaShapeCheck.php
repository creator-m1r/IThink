<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';

/**
 * Мерило простой 3D-модели (D-489m): числа, по которым учитель видит «хорошо или плохо» без глаз.
 * Оси: ground — нижняя точка на земле; floating — каждая часть связана с землёй через касания; overlap — части не
 * пронизывают друг друга больше чем на долю объёма; norms — размеры в нормах настоящего предмета (rita_shape_norm);
 * parts — нет частей нулевого размера. Счёт — доля пройденных осей. Слова проблем — данные plan.shape.
 */
final class RitaShapeCheck
{
    private const EPS = 0.01;
    private const OVERLAP = 0.3;
    private ?array $words = null;

    public function __construct(private RitaMemory $mem) {}

    /** Проверить модель сборщика → счёт, оси (true/false) и понятные проблемы. */
    public function check(array $model): array
    {
        $parts = (array)($model['parts'] ?? []);
        $boxes = array_map(fn($p) => $this->bbox($p), $parts);
        $axes = []; $problems = [];

        $bad = array_filter($parts, static fn($p) => min(array_map('floatval', (array)$p['size'])) <= 0);
        $axes['parts'] = !$bad;
        foreach ($bad as $p) $problems[] = $this->word('parts') . ': ' . $p['part'];

        $minY = $boxes ? min(array_column(array_column($boxes, 'lo'), 1)) : 0.0;
        $axes['ground'] = abs($minY) < self::EPS;
        if (!$axes['ground']) $problems[] = $this->word('ground') . ' ' . round($minY, 3);

        // Связность с землёй: обход от частей, касающихся земли, по касаниям коробок границ.
        $n = count($boxes); $seen = [];
        $queue = array_keys(array_filter($boxes, static fn($b) => $b['lo'][1] < self::EPS));
        foreach ($queue as $i) $seen[$i] = true;
        while ($queue) {
            $i = array_shift($queue);
            for ($j = 0; $j < $n; $j++) if (!isset($seen[$j]) && $this->touch($boxes[$i], $boxes[$j])) { $seen[$j] = true; $queue[] = $j; }
        }
        $axes['floating'] = count($seen) === $n;
        for ($j = 0; $j < $n; $j++) if (!isset($seen[$j])) $problems[] = $this->word('floating') . ': ' . $parts[$j]['part'];

        $axes['overlap'] = true;
        for ($i = 0; $i < $n; $i++) for ($j = $i + 1; $j < $n; $j++) {
            $v = $this->interVolume($boxes[$i], $boxes[$j]);
            $small = min($this->volume($boxes[$i]), $this->volume($boxes[$j]));
            if ($small > 0 && $v / $small > self::OVERLAP) { $axes['overlap'] = false; $problems[] = $this->word('overlap') . ': ' . $parts[$i]['part'] . ' + ' . $parts[$j]['part'] . ' ' . round(100 * $v / $small) . '%'; }
        }

        $dims = $this->dims($boxes);
        $values = $dims + array_map('floatval', (array)($model['params'] ?? []));
        $axes['norms'] = true;
        foreach ($this->mem->rows('SELECT what, lo, hi FROM rita_shape_norm WHERE concept = ?', [(string)($model['object'] ?? '')]) as $r) {
            if (!array_key_exists((string)$r['what'], $values)) continue;
            $x = (float)$values[(string)$r['what']];
            if ($x < (float)$r['lo'] - 1e-9 || $x > (float)$r['hi'] + 1e-9) { $axes['norms'] = false; $problems[] = $this->word('norms') . ': ' . $r['what'] . ' = ' . round($x, 3) . ' (' . $r['lo'] . '…' . $r['hi'] . ')'; }
        }
        $score = $axes ? round(count(array_filter($axes)) / count($axes), 2) : 0.0;
        return ['score' => $score, 'axes' => $axes, 'dims' => $dims, 'problems' => $problems];
    }

    /** Коробка границ части с учётом поворота (полуразмеры через модули матрицы поворота). */
    private function bbox(array $p): array
    {
        [$x, $y, $z] = array_map('floatval', (array)$p['pos']);
        $h = array_map(static fn($s) => abs((float)$s) / 2, (array)$p['size']);
        [$a, $b, $c] = array_map(static fn($d) => deg2rad((float)$d), (array)($p['rot'] ?? [0, 0, 0]) + [0, 0, 0]);
        $R = $this->rot($a, $b, $c);
        $e = [];
        for ($i = 0; $i < 3; $i++) $e[$i] = abs($R[$i][0]) * $h[0] + abs($R[$i][1]) * $h[1] + abs($R[$i][2]) * $h[2];
        return ['lo' => [$x - $e[0], $y - $e[1], $z - $e[2]], 'hi' => [$x + $e[0], $y + $e[1], $z + $e[2]]];
    }

    /** Матрица поворота XYZ (как Euler XYZ в three.js). */
    private function rot(float $a, float $b, float $c): array
    {
        [$ca, $sa, $cb, $sb, $cc, $sc] = [cos($a), sin($a), cos($b), sin($b), cos($c), sin($c)];
        return [[$cb * $cc, -$cb * $sc, $sb],
            [$ca * $sc + $sa * $sb * $cc, $ca * $cc - $sa * $sb * $sc, -$sa * $cb],
            [$sa * $sc - $ca * $sb * $cc, $sa * $cc + $ca * $sb * $sc, $ca * $cb]];
    }

    /** Касаются ли коробки (зазор не больше допуска по всем осям). */
    private function touch(array $p, array $q): bool
    {
        for ($k = 0; $k < 3; $k++) if ($p['lo'][$k] > $q['hi'][$k] + self::EPS || $q['lo'][$k] > $p['hi'][$k] + self::EPS) return false;
        return true;
    }

    private function interVolume(array $p, array $q): float
    {
        $v = 1.0;
        for ($k = 0; $k < 3; $k++) $v *= max(0.0, min($p['hi'][$k], $q['hi'][$k]) - max($p['lo'][$k], $q['lo'][$k]));
        return $v;
    }

    private function volume(array $b): float { return ($b['hi'][0] - $b['lo'][0]) * ($b['hi'][1] - $b['lo'][1]) * ($b['hi'][2] - $b['lo'][2]); }

    /** Габариты модели: высота, ширина (X), глубина (Z). */
    private function dims(array $boxes): array
    {
        if (!$boxes) return ['height' => 0.0, 'width' => 0.0, 'depth' => 0.0];
        $lo = [INF, INF, INF]; $hi = [-INF, -INF, -INF];
        foreach ($boxes as $b) for ($k = 0; $k < 3; $k++) { $lo[$k] = min($lo[$k], $b['lo'][$k]); $hi[$k] = max($hi[$k], $b['hi'][$k]); }
        return ['height' => round($hi[1] - $lo[1], 3), 'width' => round($hi[0] - $lo[0], 3), 'depth' => round($hi[2] - $lo[2], 3)];
    }

    /** Слово мерила из данных plan.shape. */
    public function word(string $key): string
    {
        if ($this->words === null) {
            $this->words = [];
            try { foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.shape' AND version = 1") as $r) $this->words[(string)$r['key_name']] = (string)$r['dir']; }
            catch (Throwable) {}
        }
        return $this->words[$key] ?? $key;
    }
}
