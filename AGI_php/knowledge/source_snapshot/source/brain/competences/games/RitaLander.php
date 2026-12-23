<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/learning/RitaAlgoLearn.php';

/**
 * Посадка (Rita/docs/47-GAMES.md): аппарат падает под тяжестью, газ толкает вверх. Коснуться земли медленнее
 * предельной скорости — сел (success), быстрее — разбился (fail). Среда другого устройства, чем теннис: одно измерение,
 * ускорение вместо скорости, два действия. Нужна, чтобы проверить, что методика Риты строит алгоритм в незнакомой
 * задаче без правок.
 */
final class RitaLander implements RitaEnv
{
    public const G = 0.05;
    public const THRUST = 0.12;
    public const LIMIT = -0.6;    // предельная скорость касания
    public const TOP = 60.0;

    public function name(): string { return 'lander'; }
    public function title(): string { return 'посадка'; }
    public function actions(): array { return ['газ', 'ничего']; }

    public function reset(int $seed): array
    {
        $r = new RitaRng($seed);
        return ['h' => 25 + $r->next() * 30, 'v' => -$r->next() * 1.2, 'x' => 5 + $r->next() * 30, 't' => 0, 'thrust' => false];
    }

    public function sensors(array $s): array
    {
        return ['аппарат.высота' => [$s['h'], 'h'], 'аппарат.скорость' => [$s['v'], 'v'], 'земля' => [0.0, 'h'], 'предел' => [self::LIMIT, 'v']];
    }

    public function step(array $s, string $action): array
    {
        $s['t']++;
        $s['thrust'] = $action === 'газ';
        $s['v'] += -self::G + ($s['thrust'] ? self::THRUST : 0.0);
        $s['v'] = min($s['v'], 1.0);
        $s['h'] += $s['v'];
        if ($s['h'] > self::TOP) { $s['h'] = self::TOP; $s['v'] = 0.0; }
        if ($s['h'] > 0) return [$s, null];
        $ev = $s['v'] >= self::LIMIT ? 'success' : 'fail';
        $s['h'] = 0.0;
        return [$s, $ev];
    }

    public function frame(array $s): array
    {
        return ['kind' => 'lander', 'w' => 40.0, 'h' => self::TOP, 'x' => round($s['x'], 2), 'y' => round(self::TOP - $s['h'], 2), 'v' => round($s['v'], 2), 'thrust' => $s['thrust']];
    }
}
