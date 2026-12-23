<?php
declare(strict_types=1);

/**
 * Глубина размышлений — настройка, как выбор глубины у больших моделей (Rita/docs/20-PHP-BRAIN.md, раздел 6.10).
 *
 *   fast   — ответить быстро: ближнее кольцо, короткие цепочки, две-три линии мысли;
 *   normal — по умолчанию;
 *   deep   — подумать: дальние кольца, длинные цепочки, все линии;
 *   max    — исследовать: обход всей памяти без бюджета, цепочки до истоков, разложение до неделимого.
 *
 * Бюджеты уровня — данные (rita_order mind.depth: key_name — уровень, dir — «ring=2,nodes=300,…»), их правят без кода.
 * Значение 0 — без ограничения. Неизвестный уровень — normal.
 */
final class RitaDepth
{
    public const LEVELS = ['fast', 'normal', 'deep', 'max'];

    /** @var array<string, int> */
    private array $b = [];

    public function __construct(RitaMemory $mem, public readonly string $level = 'normal')
    {
        $lvl = in_array($level, self::LEVELS, true) ? $level : 'normal';
        $row = $mem->row("SELECT dir FROM rita_order WHERE tbl = 'mind.depth' AND version = 1 AND key_name = ?", [$lvl]);
        foreach (explode(',', (string)($row['dir'] ?? '')) as $kv) {
            [$k, $v] = array_pad(explode('=', trim($kv), 2), 2, null);
            if ($k !== '' && $v !== null) $this->b[$k] = (int)$v;
        }
    }

    /** Бюджет по имени: ring, nodes, chain, decomp, lines. 0 в данных — без ограничения (большое число). */
    public function get(string $key, int $default): int
    {
        $v = $this->b[$key] ?? $default;
        return $v <= 0 ? PHP_INT_MAX >> 1 : $v;
    }
}
