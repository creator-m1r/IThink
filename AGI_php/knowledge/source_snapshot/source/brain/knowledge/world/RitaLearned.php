<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';

/**
 * Ворота записи выученного в картину мира (D-300r). Базовые знания пишет только загрузчик (RitaMemory, RitaSync) из
 * Rita/kb; всё, что Рита узнаёт сама — в разговоре, из книг, у учителя, из догадок, — идёт только через эти ворота:
 *
 *   RitaLearned::of($mem, 'told')->write('REPLACE INTO rita_relation (…) VALUES (…)', [...]);
 *
 * Основание (basis) — откуда знание: told (сказал человек), self (самообучение, книги), stage (песочница учителя),
 * hypothesis (своя догадка — снять), human (перенёс супервизор).
 *
 * Куда попадает запись (П-246, L-150): в живую базу машины. Всё, кроме статуса confirmed, — временная память: Рита
 * пользуется этим сразу, но выгрузка кладёт такое только в файл своей машины (RitaSync, 25-session.sql). В общую
 * память переносит только супервизор — владелец или Claude (SUPERVISORS) — через RitaSelf::approve.
 *
 * Правила ворот (нарушение — исключение, запись не идёт):
 *   1. таблица — из картины мира (WORLD), иначе ворота не нужны;
 *   2. статус и источник базы знаний ('kb', 'world:…') не пишутся — это право загрузчика;
 *   3. статус 'confirmed' — только по основанию human (знание не повышает само себя, закон лишь готовит к переносу);
 *   4. DELETE и UPDATE — только с защитой базовых строк: условие status <> 'kb', source <> 'kb', status = '…' или своё
 *      выученное (kind = 'told' | 'step');
 *   5. каждая запись — строка журнала rita_learned_log (когда, основание, что, сколько строк): аудит выученного.
 */
final class RitaLearned
{
    public const WORLD = ['rita_concept', 'rita_relation', 'rita_essence', 'rita_domain_member', 'rita_event', 'rita_causal'];
    public const BASIS = ['told', 'self', 'stage', 'hypothesis', 'human'];
    /** Кто вправе переносить в постоянную память (П-246): учитель-модель и автоматика сюда не входят (L-148). */
    public const SUPERVISORS = ['owner', 'claude'];
    private const RAISE = ['human'];
    private const GUARDS = ["status <> 'kb'", "source <> 'kb'", "status = '", "kind = 'told'", "kind = 'step'"];

    private function __construct(private RitaMemory $mem, private string $basis) {}

    public static function of(RitaMemory $mem, string $basis): self
    {
        if (!in_array($basis, self::BASIS, true)) throw new InvalidArgumentException("RitaLearned: неизвестное основание {$basis}");
        return new self($mem, $basis);
    }

    public static function supervisor(string $by): bool { return in_array($by, self::SUPERVISORS, true); }

    /** Записать выученное. → число затронутых строк */
    public function write(string $sql, array $args = []): int
    {
        if (!preg_match('/^\s*(INSERT(?:\s+OR\s+\w+)?\s+INTO|REPLACE\s+INTO|UPDATE|DELETE\s+FROM)\s+(rita_[a-z_]+)/i', $sql, $m))
            throw new InvalidArgumentException('RitaLearned: не запись в таблицу');
        $op = strtoupper(strtok($m[1], ' ')); $table = strtolower($m[2]);
        if (!in_array($table, self::WORLD, true)) throw new InvalidArgumentException("RitaLearned: {$table} — не картина мира");
        // Защиты (<> 'kb') — не запись kb: вырезаем их, прежде чем искать запрещённые значения.
        $bare = str_replace(self::GUARDS, '', $sql);
        foreach ($args as $a) if (is_string($a) && ($a === 'kb' || str_starts_with($a, 'world:')))
            throw new InvalidArgumentException("RitaLearned: «{$a}» — статус или источник базы знаний, его пишет только загрузчик");
        if (str_contains($bare, "'kb'")) throw new InvalidArgumentException("RitaLearned: 'kb' в записи выученного");
        $raises = str_contains($bare, "'confirmed'") || in_array('confirmed', $args, true);
        if ($raises && !in_array($this->basis, self::RAISE, true))
            throw new InvalidArgumentException("RitaLearned: статус confirmed по основанию {$this->basis} — только human");
        if (($op === 'DELETE' || $op === 'UPDATE') && array_filter(self::GUARDS, fn($g) => str_contains($sql, $g)) === [])
            throw new InvalidArgumentException("RitaLearned: {$op} {$table} без защиты базовых строк");
        $n = $this->mem->exec($sql, $args);
        $this->mem->exec('INSERT INTO rita_learned_log (at, basis, op, tbl, args, n) VALUES (?, ?, ?, ?, ?, ?)',
            [date('c'), $this->basis, $op, $table, mb_substr(json_encode($args, JSON_UNESCAPED_UNICODE), 0, 400), $n]);
        return $n;
    }
}
