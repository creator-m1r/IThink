<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/learning/RitaAlgoLearn.php';

/**
 * Ещё четыре незнакомые среды (Rita/docs/47-GAMES.md, раздел 5; D-237l): другое устройство, чем теннис и посадка, —
 * чтобы проверять, что методика Риты обобщается, а не подогнана. Рита получает только величины, действия и исход.
 *
 *   регулятор  — величина с инерцией: довести до цели и удержать (нагрев, охлаждение, ничего)
 *   уклонение  — камень падает сверху: не оказаться под ним в момент удара (влево, стоять, вправо)
 *   поиск      — поле 15×15: дойти до цели за отведённые шаги (вверх, вниз, влево, вправо)
 *   балансир   — стержень на тележке: не дать упасть (влево, вправо)
 *
 * Картинка — общая разметка `shapes` (прямоугольники и круги), окно рисует её без знания игры.
 */

/** Регулятор: температура с инерцией; цель — в полосе ±0,6 и почти без движения 25 шагов подряд. */
final class RitaThermo implements RitaEnv
{
    public function name(): string { return 'thermo'; }
    public function title(): string { return 'регулятор'; }
    public function actions(): array { return ['нагрев', 'охлаждение', 'ничего']; }

    public function reset(int $seed): array
    {
        $r = new RitaRng($seed);
        return ['T' => 5 + $r->next() * 40, 'v' => ($r->next() - 0.5) * 0.4, 'goal' => 15 + $r->next() * 20, 'in' => 0, 't' => 0, 'u' => 0];
    }

    public function sensors(array $s): array
    {
        return ['температура' => [$s['T'], 'T'], 'скорость' => [$s['v'], 'v'], 'цель' => [$s['goal'], 'T']];
    }

    public function step(array $s, string $action): array
    {
        $s['t']++;
        $s['u'] = match ($action) { 'нагрев' => 1, 'охлаждение' => -1, default => 0 };
        $s['v'] = $s['v'] * 0.9 + 0.06 * $s['u'];
        $s['T'] += $s['v'];
        $s['in'] = abs($s['T'] - $s['goal']) <= 0.6 && abs($s['v']) < 0.08 ? $s['in'] + 1 : 0;
        if ($s['in'] >= 25) return [$s, 'success'];
        if ($s['T'] < 0 || $s['T'] > 50 || $s['t'] >= 400) return [$s, 'fail'];
        return [$s, null];
    }

    public function frame(array $s): array
    {
        $y = static fn(float $T) => round(50 - $T, 2);
        return ['kind' => 'shapes', 'w' => 12.0, 'h' => 50.0, 'items' => [
            ['t' => 'rect', 'x' => 4, 'y' => 0, 'w' => 4, 'h' => 50, 'c' => 'line'],
            ['t' => 'rect', 'x' => 4, 'y' => $y($s['T']), 'w' => 4, 'h' => max(0.0, $s['T']), 'c' => $s['u'] > 0 ? 'bad' : ($s['u'] < 0 ? 'ok' : 'pad')],
            ['t' => 'rect', 'x' => 2, 'y' => $y($s['goal'] + 0.6), 'w' => 8, 'h' => 1.2, 'c' => 'ball'],
        ]];
    }
}

/** Уклонение: камень падает с разной скоростью; удар по игроку — неудача, мимо — успех. */
final class RitaDodge implements RitaEnv
{
    public const W = 20.0;

    public function name(): string { return 'dodge'; }
    public function title(): string { return 'уклонение'; }
    public function actions(): array { return ['влево', 'стоять', 'вправо']; }

    public function reset(int $seed): array
    {
        $r = new RitaRng($seed);
        $me = 2 + $r->next() * 16;
        // Камень чаще всего — над игроком или рядом: иначе уклоняться не от чего.
        return ['me' => $me, 'x' => max(0.5, min(self::W - 0.5, $me + ($r->next() - 0.5) * 2)), 'y' => 0.0, 'vy' => 0.5 + $r->next() * 0.5, 't' => 0];
    }

    public function sensors(array $s): array
    {
        return ['камень.x' => [$s['x'], 'x'], 'камень.y' => [$s['y'], 'y'], 'игрок.x' => [$s['me'], 'x'], 'земля' => [20.0, 'y'],
            'край.левый' => [0.0, 'x'], 'край.правый' => [self::W, 'x']];
    }

    public function step(array $s, string $action): array
    {
        $s['t']++;
        $s['me'] = max(0.5, min(self::W - 0.5, $s['me'] + match ($action) { 'влево' => -0.5, 'вправо' => 0.5, default => 0.0 }));
        $s['y'] += $s['vy'];
        if ($s['y'] < 20.0) return [$s, null];
        return [$s, abs($s['x'] - $s['me']) < 2.0 ? 'fail' : 'success'];
    }

    public function frame(array $s): array
    {
        return ['kind' => 'shapes', 'w' => self::W, 'h' => 21.0, 'items' => [
            ['t' => 'rect', 'x' => 0, 'y' => 20.5, 'w' => self::W, 'h' => 0.5, 'c' => 'line'],
            ['t' => 'rect', 'x' => $s['me'] - 1, 'y' => 19.3, 'w' => 2, 'h' => 1.2, 'c' => 'pad'],
            ['t' => 'circle', 'x' => $s['x'], 'y' => min(20.0, $s['y']), 'r' => 0.8, 'c' => 'ball'],
        ]];
    }
}

/** Поиск: дойти до цели на поле 15×15 не больше чем за 40 шагов. */
final class RitaSeek implements RitaEnv
{
    public const N = 15;

    public function name(): string { return 'seek'; }
    public function title(): string { return 'поиск'; }
    public function actions(): array { return ['вверх', 'вниз', 'влево', 'вправо']; }

    public function reset(int $seed): array
    {
        $r = new RitaRng($seed);
        $s = ['x' => $r->int(self::N), 'y' => $r->int(self::N), 'gx' => $r->int(self::N), 'gy' => $r->int(self::N), 't' => 0];
        if ($s['x'] === $s['gx'] && $s['y'] === $s['gy']) $s['gx'] = ($s['gx'] + 7) % self::N;
        return $s;
    }

    public function sensors(array $s): array
    {
        return ['я.x' => [(float)$s['x'], 'x'], 'я.y' => [(float)$s['y'], 'y'], 'цель.x' => [(float)$s['gx'], 'x'], 'цель.y' => [(float)$s['gy'], 'y']];
    }

    public function step(array $s, string $action): array
    {
        $s['t']++;
        [$dx, $dy] = match ($action) { 'вверх' => [0, -1], 'вниз' => [0, 1], 'влево' => [-1, 0], default => [1, 0] };
        $s['x'] = max(0, min(self::N - 1, $s['x'] + $dx)); $s['y'] = max(0, min(self::N - 1, $s['y'] + $dy));
        if ($s['x'] === $s['gx'] && $s['y'] === $s['gy']) return [$s, 'success'];
        return [$s, $s['t'] >= 40 ? 'fail' : null];
    }

    public function frame(array $s): array
    {
        return ['kind' => 'shapes', 'w' => (float)self::N, 'h' => (float)self::N, 'items' => [
            ['t' => 'rect', 'x' => $s['gx'], 'y' => $s['gy'], 'w' => 1, 'h' => 1, 'c' => 'ok'],
            ['t' => 'circle', 'x' => $s['x'] + 0.5, 'y' => $s['y'] + 0.5, 'r' => 0.4, 'c' => 'pad'],
        ]];
    }
}

/** Балансир: стержень на тележке, толчок влево или вправо; продержаться 200 шагов. */
final class RitaBalance implements RitaEnv
{
    public function name(): string { return 'balance'; }
    public function title(): string { return 'балансир'; }
    public function actions(): array { return ['влево', 'вправо']; }

    public function reset(int $seed): array
    {
        $r = new RitaRng($seed);
        return ['a' => ($r->next() - 0.5) * 0.2, 'w' => ($r->next() - 0.5) * 0.1, 'x' => ($r->next() - 0.5) * 2, 'v' => 0.0, 't' => 0];
    }

    public function sensors(array $s): array
    {
        return ['наклон' => [$s['a'], 'a'], 'вращение' => [$s['w'], 'w'], 'тележка.x' => [$s['x'], 'x'], 'тележка.скорость' => [$s['v'], 'v']];
    }

    public function step(array $s, string $action): array
    {
        $s['t']++;
        $f = $action === 'вправо' ? 1.0 : -1.0;
        // Тележка ускоряется в сторону толчка, стержень — в обратную; тяжесть роняет его в сторону наклона.
        $s['v'] = $s['v'] * 0.98 + 0.04 * $f;
        $s['x'] += $s['v'];
        $s['w'] += 0.012 * sin($s['a']) * 9.8 / 1.0 * 0.5 - 0.03 * $f;
        $s['a'] += $s['w'] * 0.5;
        if (abs($s['a']) > 0.5 || abs($s['x']) > 12) return [$s, 'fail'];
        return [$s, $s['t'] >= 200 ? 'success' : null];
    }

    public function frame(array $s): array
    {
        $cx = $s['x'] + 13;
        return ['kind' => 'shapes', 'w' => 26.0, 'h' => 14.0, 'items' => [
            ['t' => 'rect', 'x' => 0, 'y' => 12.6, 'w' => 26, 'h' => 0.3, 'c' => 'line'],
            ['t' => 'rect', 'x' => $cx - 1.2, 'y' => 11.6, 'w' => 2.4, 'h' => 1.0, 'c' => 'pad'],
            ['t' => 'line', 'x' => $cx, 'y' => 11.6, 'x2' => $cx + 8 * sin($s['a']), 'y2' => 11.6 - 8 * cos($s['a']), 'c' => 'ball'],
        ]];
    }
}
