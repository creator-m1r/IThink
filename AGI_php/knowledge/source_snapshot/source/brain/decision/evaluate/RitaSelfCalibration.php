<?php
declare(strict_types=1);

/**
 * Калибровка надёжности по опыту (Rita/docs/82-CONSCIOUS-V2.md, D-424m; 56-COGNITIVE-ARCHITECTURES, метапознание).
 *
 * Считает по каждому классу задач (goal, область, порт) честные счётчики практики: решено с первого раза,
 * продвинулось, решено после ремонта, ушло в отказ, исправлено человеком, подтверждено опытом. Надёжность —
 * взвешенная доля успеха со стартовым значением до накопления опыта. Значение отвечает на вопрос «можно ли здесь
 * действовать самостоятельно», а не «как звучит ответ».
 *
 * Класс только читает и пишет свои счётчики; картину мира не меняет.
 */
final class RitaSelfCalibration
{
    public const EVENTS = ['first_pass', 'progress', 'repaired', 'blocked', 'human_fixed', 'lab_confirmed'];
    private const COLUMN = ['first_pass' => 'first_pass', 'progress' => 'progress', 'repaired' => 'repaired',
        'blocked' => 'blocked', 'human_fixed' => 'human_fixed', 'lab_confirmed' => 'lab_confirmed'];

    private ?array $w = null;

    public function __construct(private RitaMemory $mem, private $clock = null)
    {
        if ($clock !== null && !is_callable($clock)) throw new InvalidArgumentException('clock must be callable');
    }

    private function now(): int { return $this->clock !== null ? (int)($this->clock)() : time(); }

    private function weights(): array
    {
        $gen = $this->mem->tableGen('rita_order');
        if (isset($this->w['__gen']) && $this->w['__gen'] === $gen) return $this->w;
        $w = ['w_first' => 1.0, 'w_progress' => 0.35, 'w_repaired' => 0.8, 'w_lab' => 1.0, 'w_human' => 0.2, 'prior' => 0.75, 'prior_weight' => 3.0];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'conscious.calibration' AND version = 1 ORDER BY n") as $r) {
            $k = (string)$r['key_name'];
            if (array_key_exists($k, $w)) $w[$k] = (float)$r['dir'];
        }
        return $this->w = $w + ['__gen' => $gen];
    }

    /** Записать исход в счётчик класса. Неизвестный исход — ошибка вызывающего, а не тихий пропуск. */
    public function bump(string $key, string $event): void
    {
        $key = mb_substr(trim($key), 0, 60);
        if ($key === '' || !isset(self::COLUMN[$event])) throw new InvalidArgumentException('unknown calibration event');
        // Составная запись строки целиком: REPLACE работает и в SQLite, и в MySQL (ON CONFLICT — только SQLite).
        $row = $this->mem->row('SELECT * FROM rita_self_calibration WHERE key_name = ?', [$key]);
        $c = [];
        foreach (self::COLUMN as $ev => $col) $c[$col] = $row === null ? 0 : (int)$row[$col];
        $c[self::COLUMN[$event]]++;
        $this->mem->exec('REPLACE INTO rita_self_calibration (key_name, first_pass, progress, repaired, blocked, human_fixed, lab_confirmed, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$key, $c['first_pass'], $c['progress'], $c['repaired'], $c['blocked'], $c['human_fixed'], $c['lab_confirmed'], $this->now()]);
    }

    /** @return array{key_name: string, reliability: float, n: int, counters: array<string,int>} */
    public function stats(string $key): array
    {
        $row = $this->mem->row('SELECT * FROM rita_self_calibration WHERE key_name = ?', [$key]);
        $counters = [];
        foreach (self::COLUMN as $ev => $col) $counters[$ev] = $row === null ? 0 : (int)$row[$col];
        return ['key_name' => $key, 'reliability' => $this->rate($counters), 'n' => array_sum($counters), 'counters' => $counters];
    }

    public function reliability(string $key): float
    {
        return $this->stats($key)['reliability'];
    }

    /** Надёжность по счётчикам: взвешенная доля успеха; отказ и правка человеком входят в знаменатель без успеха. */
    public function rate(array $c): float
    {
        $w = $this->weights();
        $good = $w['prior'] * max(0.0, $w['prior_weight'])
            + $w['w_first'] * ($c['first_pass'] ?? 0)
            + $w['w_progress'] * ($c['progress'] ?? 0)
            + $w['w_repaired'] * ($c['repaired'] ?? 0)
            + $w['w_lab'] * ($c['lab_confirmed'] ?? 0);
        $bad = $w['w_human'] * ($c['human_fixed'] ?? 0);
        $total = max(0.0, $w['prior_weight']) + ($c['first_pass'] ?? 0) + ($c['progress'] ?? 0) + ($c['repaired'] ?? 0)
            + ($c['lab_confirmed'] ?? 0) + ($c['blocked'] ?? 0) + ($c['human_fixed'] ?? 0);
        if ($total <= 0.0) return max(0.0, min(1.0, $w['prior']));
        return round(max(0.0, min(1.0, ($good - $bad) / $total)), 4);
    }

    /** Все классы с опытом, от надёжных к слабым. */
    public function all(int $limit = 20): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT * FROM rita_self_calibration ORDER BY key_name') as $r) {
            $c = [];
            foreach (self::COLUMN as $ev => $col) $c[$ev] = (int)$r[$col];
            $out[] = ['key_name' => (string)$r['key_name'], 'reliability' => $this->rate($c), 'n' => array_sum($c), 'counters' => $c];
        }
        usort($out, static fn(array $a, array $b) => $b['reliability'] <=> $a['reliability'] ?: $a['key_name'] <=> $b['key_name']);
        return array_slice($out, 0, max(1, min(200, $limit)));
    }
}
