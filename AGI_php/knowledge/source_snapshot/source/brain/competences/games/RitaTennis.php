<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/learning/RitaAlgoLearn.php';

/**
 * Простейший теннис (Rita/docs/47-GAMES.md): поле, мяч отскакивает от стен и потолка, внизу платформа, которую
 * двигают влево и вправо. Мяч долетел до платформы над ней — отбит (success), мимо — пропущен (fail), и подаётся
 * новый. Состояние — числа (JSON): положение и скорость мяча, положение платформы; случайность — своя, в состоянии.
 */
final class RitaTennis implements RitaEnv
{
    public const W = 40.0;
    public const H = 30.0;
    public const HALF = 3.0;      // полуширина платформы
    public const SPEED = 1.0;     // шаг платформы
    public const PY = 29.0;       // линия платформы

    public function name(): string { return 'tennis'; }
    public function title(): string { return 'теннис'; }
    public function actions(): array { return ['влево', 'стоять', 'вправо']; }

    public function reset(int $seed): array
    {
        $r = new RitaRng($seed);
        $s = ['px' => self::W / 2 + ($r->next() - 0.5) * self::W * 0.6, 'hits' => 0, 'misses' => 0, 't' => 0];
        return $this->serve($s, $r);
    }

    private function serve(array $s, RitaRng $r): array
    {
        $s['x'] = 2 + $r->next() * (self::W - 4);
        $s['y'] = 2 + $r->next() * self::H * 0.6;
        $s['vx'] = ($r->next() * 2 - 1) * 0.85;
        $s['vy'] = (0.45 + 0.35 * $r->next()) * ($r->next() < 0.3 ? -1 : 1);
        $s['r'] = $r->s;
        return $s;
    }

    public function sensors(array $s): array
    {
        return [
            'мяч.x' => [$s['x'], 'x'], 'мяч.y' => [$s['y'], 'y'], 'мяч.vx' => [$s['vx'], 'vx'], 'мяч.vy' => [$s['vy'], 'vy'],
            'платформа.x' => [$s['px'], 'x'], 'платформа.y' => [self::PY, 'y'],
            'стена.левая' => [0.0, 'x'], 'стена.правая' => [self::W, 'x'], 'потолок' => [0.0, 'y'],
        ];
    }

    public function step(array $s, string $action): array
    {
        $s['t']++;
        $s['px'] += match ($action) { 'влево' => -self::SPEED, 'вправо' => self::SPEED, default => 0.0 };
        $s['px'] = max(self::HALF, min(self::W - self::HALF, $s['px']));
        $s['x'] += $s['vx']; $s['y'] += $s['vy'];
        if ($s['x'] < 0) { $s['x'] = -$s['x']; $s['vx'] = -$s['vx']; }
        if ($s['x'] > self::W) { $s['x'] = 2 * self::W - $s['x']; $s['vx'] = -$s['vx']; }
        if ($s['y'] < 0) { $s['y'] = -$s['y']; $s['vy'] = -$s['vy']; }
        if ($s['y'] < self::PY) return [$s, null];
        $r = new RitaRng(0); $r->s = $s['r'];
        if (abs($s['x'] - $s['px']) <= self::HALF + 0.5) {
            $s['y'] = 2 * self::PY - $s['y'];
            $s['vy'] = -abs($s['vy']);
            $s['vx'] = max(-0.9, min(0.9, $s['vx'] + ($s['x'] - $s['px']) / self::HALF * 0.25 + ($r->next() - 0.5) * 0.1));
            $s['r'] = $r->s;
            $s['hits']++;
            return [$s, 'success'];
        }
        $s['misses']++;
        return [$this->serve($s, $r), 'fail'];
    }

    public function frame(array $s): array
    {
        return ['w' => self::W, 'h' => self::H, 'half' => self::HALF, 'py' => self::PY, 'x' => round($s['x'], 2), 'y' => round($s['y'], 2),
            'px' => round($s['px'], 2), 'hits' => $s['hits'], 'misses' => $s['misses']];
    }
}
