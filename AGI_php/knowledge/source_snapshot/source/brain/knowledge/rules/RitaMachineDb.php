<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMachine.php';
require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../infra/RitaTrace.php';

/**
 * Память мозга для минимальной машины (Rita/docs/03-MACHINE.md, раздел 2.2): строки таблиц rita_* через RitaMemory —
 * тот же SQL на MySQL и SQLite. Ключ строки — значения первичного ключа через «/»: rita_lemma:стол,
 * rita_ending:noun_m/gen_pl. Каждая прочитанная строка отмечается в следе мысли (RitaTrace::read).
 *
 * Только чтение: запись через машину в общую память — следующий шаг (рабочая память rita_wm, кандидаты). Таблицы —
 * только с приставкой rita_ и не из личных: разговоры, следы, опыт людей программам машины не видны.
 * Целые столбцы MySQL приходят строками — приводятся к целым по типу столбца; дробные значения — строкой.
 */
final class RitaMachineDb implements RitaMachineStore
{
    /** Личные и служебные таблицы, которые программам машины читать нельзя. */
    public const PRIVATE = ['rita_wm', 'rita_episode', 'rita_trace', 'rita_feedback', 'rita_feedback_reflection', 'rita_photo',
        'rita_task', 'rita_task_node', 'rita_mind_log', 'rita_person', 'rita_secret', 'rita_change'];

    /** @var array<string, list<string>> */
    private array $keys = [];

    /** @var array<string, list<array>> программы памяти по ревизии SQL-ветки — грузятся один раз на процесс */
    private static array $library = [];

    /**
     * Вызов программы машины из мышления: активная версия из памяти, память — только на чтение, адрес программы и
     * прочитанные ячейки — в след. $pick — $input это признаки мышления: программе передаются только её входы по
     * именам. → { status, outputs (массив), steps, error, prog } или null, если такой программы в памяти нет (тогда
     * вызывающий берёт свой прежний путь).
     */
    public static function call(RitaMemory $mem, ?RitaTrace $trace, string $prog, array $input, int $maxSteps = 100000, bool $pick = false): ?array
    {
        $key = spl_object_id($mem) . ':' . (string)$mem->value('SELECT v FROM rita_meta WHERE k = ?', ['brain_kb_hash']);
        try {
            self::$library[$key] ??= RitaMachine::programsFrom($mem);
        } catch (PDOException) {
            return null;                                         // память без таблиц машины (старая развёртка)
        }
        $programs = self::$library[$key];
        [$id, $ver] = array_pad(explode('@', $prog, 2), 2, null);
        $found = null;
        foreach ($programs as $p) {
            if ($p['id'] !== $id || ($ver !== null && (string)$p['version'] !== $ver)) continue;
            if ($found === null || $p['version'] > $found['version']) $found = $p;
        }
        if ($found === null) return null;
        $pid = $found['id'] . '@' . $found['version'];
        $trace?->read("rita_mprog:{$pid}");
        if ($pick) {
            $only = [];
            foreach ($found['inputs'] as $d) if (array_key_exists($d['name'], $input)) $only[$d['name']] = $input[$d['name']];
            $input = $only;
        }
        $r = (new RitaMachine($programs, new self($mem, $trace)))->run($pid, $input, ['maxSteps' => $maxSteps]);
        return ['status' => $r['status'], 'outputs' => (array)$r['outputs'], 'steps' => $r['steps'], 'error' => $r['error'], 'prog' => $pid];
    }

    public function __construct(private RitaMemory $mem, private ?RitaTrace $trace = null) {}

    public function has(string $table, string $key): bool
    {
        return $this->row($table, $key) !== null;
    }

    public function row(string $table, string $key): ?array
    {
        $pk = $this->primary($table);
        $parts = count($pk) === 1 ? [$key] : explode('/', $key, count($pk));
        if (count($parts) !== count($pk)) return null;
        $where = implode(' AND ', array_map(static fn($c) => "{$c} = ?", $pk));
        $st = $this->mem->pdo->prepare("SELECT * FROM {$table} WHERE {$where}");
        $st->execute($parts);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if ($row === false) return null;
        $this->trace?->read("{$table}:{$key}");
        return $this->normalize($st, $row);
    }

    public function scan(string $table, string $field, string $prefix, int $limit): array
    {
        $pk = $this->primary($table);
        if (!preg_match('/^[a-z_][a-z0-9_]*$/', $field)) throw new RitaMachineFault('E_ADDR', "поле «{$field}» — не имя столбца.");
        $like = strtr($prefix, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        try {
            $rows = $this->mem->rows('SELECT ' . implode(', ', $pk) . ", {$field} AS rita_scan_value FROM {$table} WHERE {$field} LIKE ? ESCAPE '!'", [$like]);
        } catch (PDOException) {
            throw new RitaMachineFault('E_ADDR', "в таблице {$table} нет поля «{$field}».");
        }
        $keys = [];
        foreach ($rows as $r) {
            $v = $r['rita_scan_value'];
            if (!is_string($v) || !str_starts_with($v, $prefix)) continue;      // LIKE на MySQL не различает регистр
            $keys[] = implode('/', array_map(static fn($c) => (string)$r[$c], $pk));
        }
        usort($keys, static fn($a, $b) => strcmp($a, $b));
        return array_slice($keys, 0, $limit);
    }

    public function store(string $table, string $key, string $field, int|string|null $value): void
    {
        throw new RitaMachineFault('E_ADDR', 'запись программ машины в общую память ещё не включена.');
    }

    /** Столбцы первичного ключа таблицы по порядку (SQLite — PRAGMA, MySQL — SHOW KEYS). */
    private function primary(string $table): array
    {
        if (isset($this->keys[$table])) return $this->keys[$table];
        if (!preg_match('/^rita_[a-z0-9_]{1,55}$/', $table) || in_array($table, self::PRIVATE, true) || str_starts_with($table, 'rita_conscious_')) {
            throw new RitaMachineFault('E_ADDR', "таблица {$table} программам машины недоступна.");
        }
        $pk = [];
        try {
            if ($this->mem->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
                foreach ($this->mem->rows("SHOW KEYS FROM {$table} WHERE Key_name = 'PRIMARY'") as $r) $pk[(int)$r['Seq_in_index']] = $r['Column_name'];
            } else {
                foreach ($this->mem->rows("PRAGMA table_info({$table})") as $r) if ((int)$r['pk'] > 0) $pk[(int)$r['pk']] = $r['name'];
            }
        } catch (PDOException) {
            $pk = [];
        }
        if ($pk === []) throw new RitaMachineFault('E_ADDR', "нет таблицы {$table} с первичным ключом.");
        ksort($pk);
        return $this->keys[$table] = array_values($pk);
    }

    /** Значения строки → целое, строка или null (как у массива-памяти). */
    private function normalize(PDOStatement $st, array $row): array
    {
        $out = [];
        $i = 0;
        foreach ($row as $col => $v) {
            $meta = $st->getColumnMeta($i++) ?: [];
            $type = strtolower((string)($meta['native_type'] ?? ''));
            if (is_string($v) && in_array($type, ['tiny', 'short', 'long', 'longlong', 'int24', 'integer'], true) && preg_match('/^-?[0-9]{1,16}$/', $v)) $v = (int)$v;
            if (is_float($v)) $v = (string)$v;
            if (is_bool($v)) $v = $v ? 1 : 0;
            $out[(string)$col] = $v;
        }
        return $out;
    }
}
