<?php
declare(strict_types=1);

/**
 * Сцена смысла → 3D (21-AUTONOMY-LAB, раздел 9; 12-SCENE-PROTOCOL): размеры, форма по сущности и расстановка по
 * отношениям места. Результат — сценарий rita-scenario/1 (шаги build на RCL) и документ МИР 4D (.cad.json с
 * операциями createBox / createCylinder), который открывается с построением на глазах.
 *
 * Размер берётся по порядку: названный собеседником (given) → типичный из rita_typical_size для понятия или его рода
 * (assumed, называется в ответе) → общий запасной из той же таблицы (obj:thing). Форма — из той же строки: box, table
 * (столешница на ножках), chair (сиденье, спинка, ножки), cylinder. Единицы — миллиметры, ось Z вверх.
 */
final class RitaSceneBuild
{
    /** @var list<array<string, mixed>> */
    private array $ops = [];
    /** @var list<array<string, mixed>> */
    private array $steps = [];
    /** @var array<string, array{x0: float, y0: float, z0: float, x1: float, y1: float, z1: float}> */
    private array $box = [];

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaTrace $trace) {}

    /**
     * Размеры сущности в мм: [length, width, height, shape, assumed — какие измерения взяты по умолчанию].
     * @return array{0: float, 1: float, 2: float, 3: string, 4: list<string>, 5: ?string}
     */
    public function size(array $ent): array
    {
        $typ = $this->typical((string)$ent['concept'], (string)$ent['head']);
        $given = $ent['dims'] ?? [];
        $out = ['length' => null, 'width' => null, 'height' => null];
        foreach (['length', 'width', 'height'] as $i => $k) {
            if (isset($given['list'][$i])) $out[$k] = self::mm($given['list'][$i]);
            if (isset($given['named'][$k])) $out[$k] = self::mm($given['named'][$k]);
        }
        $assumed = [];
        foreach ($out as $k => $v) if ($v === null) { $out[$k] = (float)$typ[$k]; $assumed[] = $k; }
        return [$out['length'], $out['width'], $out['height'], (string)$typ['shape'], $assumed, $typ['concept'] ?? null];
    }

    /** Типичный размер понятия: своя строка, строка рода, строка по главному слову, запасная obj:thing. */
    public function typical(string $concept, string $head): array
    {
        $chain = [$concept];
        if (str_starts_with($concept, 'lex:') || str_starts_with($concept, 'word:')) {
            $named = $this->world->findByName($head, []);
            if ($named !== null) $chain = [$named];
        }
        if ($this->world->concept($chain[0]) !== null) $chain = array_merge($chain, $this->world->genera($chain[0]));
        $chain[] = 'word:' . $head;
        $chain[] = 'obj:thing';
        foreach ($chain as $c) {
            $r = $this->mem->row('SELECT * FROM rita_typical_size WHERE concept = ?', [$c]);
            if ($r !== null) { $this->trace->read("rita_typical_size:{$c}"); return $r; }
        }
        return ['concept' => null, 'length' => 300, 'width' => 300, 'height' => 300, 'shape' => 'box'];
    }

    /**
     * Построить сцену. → { ops, steps, names } — операции МИР 4D, шаги сценария, имена построенных сущностей.
     * @param array<string, array<string, mixed>> $ents
     * @param list<array<string, mixed>> $links
     */
    public function build(array $ents, array $links, callable $name): array
    {
        $this->ops = []; $this->steps = []; $this->box = [];
        $placedOn = [];   // сколько уже поставлено на/в/под место — раскладка рядом
        $sizes = [];
        foreach ($ents as $id => $e) $sizes[$id] = $this->size($e);
        $isA = []; foreach ($links as $l) $isA[$l['a']] = $l;
        // Сначала опоры и вместилища (ни на чём не стоят) — в ряд по X; потом остальное по отношениям, в порядке связей.
        $x = 0.0;
        foreach ($ents as $id => $e) {
            if (isset($isA[$id])) continue;
            [$L, $W, $H, $shape] = $sizes[$id];
            $container = (bool)array_filter($links, fn($l) => $l['b'] === $id && $l['rel'] === 'in');
            $this->place($id, $name($id), $shape, $L, $W, $H, $x, 0.0, $container ? -20.0 : 0.0, (int)(($e['count'][0] ?? 1)), $container);
            $x += $L + 600;
        }
        $guard = 0;
        while (count($this->box) < count($ents) && $guard++ < 20) {
            foreach ($links as $l) {
                if (isset($this->box[$l['a']]) || !isset($this->box[$l['b']])) continue;
                [$L, $W, $H, $shape] = $sizes[$l['a']];
                $b = $this->box[$l['b']];
                $k = $placedOn[$l['b'] . $l['rel']] = ($placedOn[$l['b'] . $l['rel']] ?? 0) + 1;
                $n = (int)(($ents[$l['a']]['count'][0] ?? 1));
                $span = $n * $L + ($n - 1) * 150;
                $cx = ($b['x0'] + $b['x1']) / 2; $cy = ($b['y0'] + $b['y1']) / 2;
                [$px, $py, $pz] = match ($l['rel']) {
                    'on' => [$cx - $span / 2 + ($k - 1) * ($L + 100), $cy - $W / 2, $b['z1']],
                    'under' => [$cx - $span / 2, $cy - $W / 2, 0.0],
                    'above' => [$cx - $span / 2, $cy - $W / 2, $b['z1'] + 200],
                    'in' => [$b['x0'] + 300 + ($k - 1) * ($span + 300), $b['y0'] + 300, 0.0],
                    'behind' => [$cx - $span / 2, $b['y1'] + 200, $b['z0']],
                    'front' => [$cx - $span / 2, $b['y0'] - $W - 200, $b['z0']],
                    default => [$b['x1'] + 200 + ($k - 1) * ($span + 200), $cy - $W / 2, $b['z0']],
                };
                $this->place($l['a'], $name($l['a']), $shape, $L, $W, $H, $px, $py, $pz, $n, false);
            }
        }
        return ['ops' => $this->ops, 'steps' => $this->steps];
    }

    /** Поставить сущность (n копий в ряд по X) с формой по сущности; габарит — для расстановки следующих. */
    private function place(string $id, string $label, string $shape, float $L, float $W, float $H, float $x, float $y, float $z, int $n, bool $container): void
    {
        $x1 = $x;
        for ($i = 0; $i < max(1, $n); $i++) {
            $ox = $x + $i * ($L + 150);
            $tag = $n > 1 ? "{$id}_" . ($i + 1) : $id;
            $nm = $n > 1 ? "{$label} " . ($i + 1) : $label;
            if ($container) {
                // Вместилище (комната): пол — плита, внутрь ставится содержимое.
                $this->boxOp("{$tag}_floor", "{$nm} · пол", $ox, $y, $z, $L, $W, 20);
            } elseif ($shape === 'table') {
                $t = min(30.0, $H / 10); $leg = max(30.0, min(60.0, min($L, $W) / 12));
                $this->boxOp("{$tag}_top", "{$nm} · столешница", $ox, $y, $z + $H - $t, $L, $W, $t);
                foreach ([[0, 0], [1, 0], [0, 1], [1, 1]] as $j => [$a, $b]) {
                    $this->boxOp("{$tag}_leg" . ($j + 1), "{$nm} · ножка " . ($j + 1), $ox + $a * ($L - $leg), $y + $b * ($W - $leg), $z, $leg, $leg, $H - $t);
                }
            } elseif ($shape === 'chair') {
                $seatZ = round($H * 0.5); $t = 30.0; $leg = 35.0;
                $this->boxOp("{$tag}_seat", "{$nm} · сиденье", $ox, $y, $z + $seatZ - $t, $L, $W, $t);
                $this->boxOp("{$tag}_back", "{$nm} · спинка", $ox, $y + $W - 30, $z + $seatZ, $L, 30, $H - $seatZ);
                foreach ([[0, 0], [1, 0], [0, 1], [1, 1]] as $j => [$a, $b]) {
                    $this->boxOp("{$tag}_leg" . ($j + 1), "{$nm} · ножка " . ($j + 1), $ox + $a * ($L - $leg), $y + $b * ($W - $leg), $z, $leg, $leg, $seatZ - $t);
                }
            } elseif ($shape === 'cylinder') {
                $r = min($L, $W) / 2;
                $this->ops[] = ['id' => $tag, 'operation' => 'createCylinder', 'parameters' => ['name' => $nm,
                    'center' => [round($ox + $L / 2, 1), round($y + $W / 2, 1), round($z, 1)], 'axis' => [0, 0, 1], 'radius' => round($r, 1), 'height' => round($H, 1)]];
                $this->steps[] = ['do' => 'build', 'rcl' => sprintf('cylinder name=%s d=%s h=%s at=%s,%s,%s', $tag, round(2 * $r, 1), round($H, 1), round($ox + $L / 2, 1), round($y + $W / 2, 1), round($z, 1)), 'note' => $nm];
            } else {
                $this->boxOp($tag, $nm, $ox, $y, $z, $L, $W, $H);
            }
            $x1 = $ox + $L;
        }
        $this->box[$id] = ['x0' => $x, 'y0' => $y, 'z0' => $container ? 0.0 : $z, 'x1' => $x1, 'y1' => $y + $W, 'z1' => $container ? 0.0 : $z + $H];
    }

    private function boxOp(string $id, string $name, float $x, float $y, float $z, float $L, float $W, float $H): void
    {
        $r = fn(float $v) => round($v, 1);
        $this->ops[] = ['id' => $id, 'operation' => 'createBox', 'parameters' => ['name' => $name,
            'x0' => $r($x), 'y0' => $r($y), 'z0' => $r($z), 'x1' => $r($x + $L), 'y1' => $r($y + $W), 'z1' => $r($z + $H)]];
        $this->steps[] = ['do' => 'build', 'rcl' => sprintf('box name=%s size=%s,%s,%s at=%s,%s,%s', $id, $r($L), $r($W), $r($H), $r($x), $r($y), $r($z)), 'note' => $name];
    }

    /** Дробь мм [числитель, знаменатель] → число мм (до десятых — только для геометрии, не для мышления). */
    public static function mm(array $f): float { return round($f[0] / max(1, $f[1]), 1); }
}
