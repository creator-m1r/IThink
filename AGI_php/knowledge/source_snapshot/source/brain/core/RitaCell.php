<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';

/**
 * Режим редактирования (Rita/docs/15-TRACE.md, раздел 6): ошибку ищут в конкретной ячейке памяти, исправляют и
 * перезапускают те же ответы.
 *
 *   resolve($address)          — адрес из следа (rita_relation:obj:table|has_part|obj:leg) → таблица, ключ и строка
 *   readers($address)          — сохранённые ответы, чей след прочитал эту ячейку: сеанс, реплика, вход, ответ
 *   edit($address, $set, …)    — правка полей строки с записью в журнал rita_change (до и после, автор, причина)
 *   undo($rev, …)              — отмена правки — новая запись журнала с обратными значениями; история не стирается
 *   replay($session, $turn)    — повтор реплик сеанса с первой по эту на текущей памяти внутри транзакции с откатом:
 *                                старый и новый ответ рядом, в память повтор ничего не пишет
 *   sources($address)          — файлы SQL-ветки, где записана строка: живая правка переживёт развёртывание, только
 *                                если перенести её туда
 *
 * Адрес — «таблица:ключ», части составного ключа разделены «|», «#» или «@» в порядке первичного ключа
 * (rita_branch:think.query@1#460, rita_sense:стол#1). Править можно только строки знаний rita_*: личная память,
 * разговоры, следы и сам журнал закрыты; поля первичного ключа не меняются — это уже другая строка.
 */
final class RitaCell
{
    public const PRIVATE = ['rita_wm', 'rita_episode', 'rita_trace', 'rita_personal', 'rita_feedback', 'rita_feedback_reflection',
        'rita_photo', 'rita_task', 'rita_task_node', 'rita_mind_log', 'rita_person', 'rita_secret', 'rita_change', 'rita_meta'];

    /** @var array<string, array{pk: list<string>, cols: list<string>}> */
    private array $tables = [];

    public function __construct(private RitaMemory $mem)
    {
        self::ensure($mem);
    }

    /** Журнал правок: одна строка — одно поле одной строки памяти. */
    public const DDL = 'CREATE TABLE IF NOT EXISTS rita_change (
  rev      VARCHAR(40) NOT NULL,
  n        INTEGER NOT NULL,
  address  VARCHAR(250) NOT NULL,
  field    VARCHAR(60) NOT NULL,
  before_v TEXT,
  after_v  TEXT,
  author   VARCHAR(80) NOT NULL,
  reason   VARCHAR(250) NOT NULL,
  at       VARCHAR(40) NOT NULL,
  undo_of  VARCHAR(40),
  PRIMARY KEY (rev, n)
)';

    public static function ensure(RitaMemory $mem): void
    {
        $mem->pdo->exec(self::DDL);
    }

    /**
     * Правки для SQL-ветки (Rita/memory/40-edits.sql, выгружает RitaSync): журнал целиком и UPDATE для действующих
     * правок — последняя запись поля не отмена и сама не отменена. Файл ложится после kb/ при каждом развёртывании,
     * поэтому правка переживает перезагрузку SQL-ветки и переезжает на другую машину. Отменённая правка UPDATE не
     * даёт: иначе старое значение перебивало бы будущее исправление самого файла kb.
     */
    public function exportSql(): string
    {
        $lit = static fn(mixed $v): string => $v === null ? 'NULL' : (is_int($v) ? (string)$v : "'" . str_replace("'", "''", (string)$v) . "'");
        $rows = $this->mem->rows('SELECT * FROM rita_change ORDER BY rev, n');
        $sql = "-- Рита: правки режима редактирования (RitaCell, Rita/docs/15-TRACE.md, раздел 6). Выгружает RitaSync — не править вручную.

";
        $sql .= self::DDL . ";

-- rita_change: " . count($rows) . "
";
        $cols = ['rev', 'n', 'address', 'field', 'before_v', 'after_v', 'author', 'reason', 'at', 'undo_of'];
        foreach ($rows as $r) {
            $sql .= 'REPLACE INTO rita_change (' . implode(', ', $cols) . ') VALUES (' . implode(', ', array_map(static fn($c) => $lit(is_int($r[$c]) ? $r[$c] : ($c === 'n' ? (int)$r[$c] : $r[$c])), $cols)) . ");
";
        }
        $undone = [];
        foreach ($rows as $r) if ($r['undo_of'] !== null) $undone[(string)$r['undo_of']] = true;
        $last = [];
        foreach ($rows as $r) $last[$r['address'] . "\0" . $r['field']] = $r;      // по порядку rev — последняя запись поля
        $updates = [];
        foreach ($last as $r) {
            if ($r['undo_of'] !== null || isset($undone[(string)$r['rev']])) continue;
            try { $cell = $this->resolve((string)$r['address']); } catch (InvalidArgumentException) { continue; }
            $v = $r['after_v'] === null ? null : json_decode((string)$r['after_v'], true);
            $where = implode(' AND ', array_map(static fn($c, $x) => "{$c} = " . $lit($x), array_keys($cell['key']), array_values($cell['key'])));
            $updates[] = "UPDATE {$cell['table']} SET {$r['field']} = " . $lit($v) . " WHERE {$where};  -- {$r['rev']}";
        }
        $sql .= "
-- действующие правки: " . count($updates) . "
" . implode("
", $updates) . ($updates ? "
" : '');
        return $sql;
    }

    /** → { address, table, pk, key, row } ; ячейки нет или адрес не однозначен — InvalidArgumentException. */
    public function resolve(string $address): array
    {
        if (!preg_match('/^(rita_[a-z0-9_]{1,55}):(.+)$/su', $address, $m)) throw new InvalidArgumentException("«{$address}» — не адрес ячейки: «таблица:ключ».");
        $table = $m[1];
        if (in_array($table, self::PRIVATE, true) || str_starts_with($table, 'rita_conscious_')) throw new InvalidArgumentException("таблица {$table} — личная или служебная, её не правят.");
        $t = $this->table($table);
        $parts = preg_split('/[|#@]/u', $m[2]);
        if (count($parts) !== count($t['pk'])) throw new InvalidArgumentException("у {$table} ключ из " . count($t['pk']) . ' частей (' . implode(', ', $t['pk']) . '), в адресе ' . count($parts) . '.');
        $key = array_combine($t['pk'], $parts);
        $where = implode(' AND ', array_map(static fn($c) => "{$c} = ?", $t['pk']));
        $row = $this->mem->row("SELECT * FROM {$table} WHERE {$where}", array_values($key));
        if ($row === null) throw new InvalidArgumentException("ячейки {$address} в памяти нет.");
        return ['address' => $address, 'table' => $table, 'pk' => $t['pk'], 'key' => $key, 'row' => $row,
            'fields' => array_values(array_diff($t['cols'], $t['pk']))];
    }

    /** Журнал правок: свежие сверху; у правки — отменена ли она. → [{ rev, address, at, author, reason, undo_of, undone, fields: [{ field, before, after }] }] */
    public function log(?string $address = null, int $limit = 50): array
    {
        $rows = $address === null
            ? $this->mem->rows('SELECT * FROM rita_change ORDER BY rev DESC, n LIMIT ' . max(1, min($limit, 500)) * 8)
            : $this->mem->rows('SELECT * FROM rita_change WHERE address = ? ORDER BY rev DESC, n', [$address]);
        $undone = [];
        foreach ($this->mem->rows('SELECT DISTINCT undo_of FROM rita_change WHERE undo_of IS NOT NULL') as $u) $undone[(string)$u['undo_of']] = true;
        $out = [];
        foreach ($rows as $r) {
            $rev = (string)$r['rev'];
            $out[$rev] ??= ['rev' => $rev, 'address' => $r['address'], 'at' => $r['at'], 'author' => $r['author'], 'reason' => $r['reason'],
                'undo_of' => $r['undo_of'], 'undone' => isset($undone[$rev]), 'fields' => []];
            $out[$rev]['fields'][] = ['field' => $r['field'],
                'before' => $r['before_v'] === null ? null : json_decode((string)$r['before_v'], true),
                'after' => $r['after_v'] === null ? null : json_decode((string)$r['after_v'], true)];
        }
        return array_slice(array_values($out), 0, max(1, min($limit, 500)));
    }

    /** Ответы, чей сохранённый след прочитал ячейку. → [{ session, turn, stage, algo, input, reply }] */
    public function readers(string $address, int $limit = 50): array
    {
        // Тот же вид, в каком RitaTrace::save пишет прочитанное: JSON со строками без экранирования Юникода.
        $like = '%' . strtr(json_encode($address, JSON_UNESCAPED_UNICODE), ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $rows = $this->mem->rows("SELECT t.session, t.turn, t.stage, t.algo, e.input, e.reply FROM rita_trace t
            LEFT JOIN rita_episode e ON e.session = t.session AND e.turn = t.turn
            WHERE t.reads LIKE ? ESCAPE '!' ORDER BY t.session, t.turn, t.n LIMIT " . max(1, min($limit, 500)), [$like]);
        $out = [];
        foreach ($rows as $r) {
            // LIKE — грубый отбор; точное совпадение адреса — по разобранному списку прочитанного.
            $k = $r['session'] . '#' . $r['turn'];
            $out[$k] ??= ['session' => $r['session'], 'turn' => (int)$r['turn'], 'stages' => [], 'input' => $r['input'], 'reply' => $r['reply']];
            $out[$k]['stages'][] = $r['stage'] . ' ' . $r['algo'];
        }
        return array_values($out);
    }

    /**
     * Правка полей строки. $set — поле → значение (целое, строка или null). → { rev, address, before, after }
     */
    public function edit(string $address, array $set, string $author, string $reason): array
    {
        if ($set === []) throw new InvalidArgumentException('что исправить: поле=значение.');
        if (trim($reason) === '') throw new InvalidArgumentException('причина правки обязательна: по ней правку найдут в журнале.');
        $cell = $this->resolve($address);
        $t = $this->table($cell['table']);
        foreach ($set as $f => $v) {
            if (!in_array($f, $t['cols'], true)) throw new InvalidArgumentException("у {$cell['table']} нет поля «{$f}».");
            if (in_array($f, $cell['pk'], true)) throw new InvalidArgumentException("«{$f}» — часть ключа: правка ключа — это другая строка.");
            if (!(is_int($v) || is_string($v) || $v === null)) throw new InvalidArgumentException("«{$f}»: значение — целое, строка или null.");
        }
        $rev = self::rev();
        $this->apply($cell, $set, $rev, $author, $reason, null);
        return ['rev' => $rev, 'address' => $address, 'before' => array_intersect_key($cell['row'], $set), 'after' => $set];
    }

    /** Отменить правку журнала: обратные значения — новой записью. → { rev, undone, address, after } */
    public function undo(string $rev, string $author): array
    {
        $rows = $this->mem->rows('SELECT * FROM rita_change WHERE rev = ? ORDER BY n', [$rev]);
        if ($rows === []) throw new InvalidArgumentException("правки {$rev} в журнале нет.");
        if ($this->mem->value('SELECT rev FROM rita_change WHERE undo_of = ? LIMIT 1', [$rev]) !== null) throw new InvalidArgumentException("правка {$rev} уже отменена.");
        $cell = $this->resolve((string)$rows[0]['address']);
        $set = [];
        foreach ($rows as $r) $set[(string)$r['field']] = $r['before_v'] === null ? null : json_decode((string)$r['before_v'], true);
        $new = self::rev();
        $this->apply($cell, $set, $new, $author, "отмена {$rev}", $rev);
        return ['rev' => $new, 'undone' => $rev, 'address' => $cell['address'], 'after' => $set];
    }

    /**
     * Повтор реплик сеанса 1…turn на текущей памяти. Транзакция откатывается: ни эпизодов, ни выученного повтор не
     * оставляет. Время собеседника — $now, потому что эпизод его не хранит. → { session, turn, input, before, after, same }
     */
    public function replay(string $session, int $turn, string $now = '14:00'): array
    {
        require_once __DIR__ . '/think/RitaThink.php';
        $episodes = $this->mem->rows('SELECT turn, input, reply FROM rita_episode WHERE session = ? AND turn <= ? ORDER BY turn', [$session, $turn]);
        if ($episodes === [] || (int)end($episodes)['turn'] !== $turn) throw new InvalidArgumentException("эпизода {$session}#{$turn} в памяти нет.");
        $pdo = $this->mem->pdo;
        $pdo->beginTransaction();
        try {
            $this->mem->touch();
            $think = new RitaThink($this->mem, new RitaSync($this->mem));
            $replaySession = 'replay-' . substr(sha1($session), 0, 12);
            $last = null;
            foreach ($episodes as $e) {
                if ((string)$e['input'] === '') continue;                      // реплика-событие без текста
                $last = $think->think($replaySession, (string)$e['input'], ['now' => $now]);
            }
        } finally {
            $pdo->rollBack();
            $this->mem->touch();
        }
        $before = (string)end($episodes)['reply'];
        $after = (string)($last['reply'] ?? '');
        return ['session' => $session, 'turn' => $turn, 'input' => (string)end($episodes)['input'], 'before' => $before, 'after' => $after,
            'same' => $before === $after, 'trace' => $last['trace_text'] ?? null];
    }

    /** Файлы SQL-ветки, где в одной строке встречаются все значения ключа ячейки (подсказка, куда перенести правку). */
    public function sources(string $address, ?string $kbDir = null): array
    {
        $cell = $this->resolve($address);
        $dir = $kbDir ?? dirname(__DIR__, 2) . '/kb';
        $needles = array_map(static fn($v) => "'" . str_replace("'", "''", (string)$v) . "'", array_values($cell['key']));
        $out = [];
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
        $files = [];
        foreach ($it as $f) if ($f->isFile() && str_ends_with($f->getFilename(), '.sql')) $files[] = $f->getPathname();
        sort($files);
        $root = dirname($dir, 2) . '/';
        foreach ($files as $file) {
            foreach (file($file) ?: [] as $i => $line) {
                $all = true;
                foreach ($needles as $nd) if (!str_contains($line, $nd)) { $all = false; break; }
                if ($all) $out[] = (str_starts_with($file, $root) ? substr($file, strlen($root)) : $file) . ':' . ($i + 1);
            }
        }
        return $out;
    }

    // ── внутреннее ──────────────────────────────────────────────────────────────────────────────────

    private function apply(array $cell, array $set, string $rev, string $author, string $reason, ?string $undoOf): void
    {
        $pdo = $this->mem->pdo;
        $own = !$pdo->inTransaction();
        if ($own) $pdo->beginTransaction();
        try {
            $where = implode(' AND ', array_map(static fn($c) => "{$c} = ?", $cell['pk']));
            $assign = implode(', ', array_map(static fn($f) => "{$f} = ?", array_keys($set)));
            $this->mem->exec("UPDATE {$cell['table']} SET {$assign} WHERE {$where}", array_merge(array_values($set), array_values($cell['key'])));
            $n = 0;
            $at = gmdate('Y-m-d\TH:i:s\Z');
            foreach ($set as $f => $v) {
                $this->mem->exec('INSERT INTO rita_change (rev, n, address, field, before_v, after_v, author, reason, at, undo_of) VALUES (?,?,?,?,?,?,?,?,?,?)',
                    [$rev, ++$n, $cell['address'], $f, self::enc($cell['row'][$f] ?? null), self::enc($v), mb_substr($author, 0, 80), mb_substr($reason, 0, 250), $at, $undoOf]);
            }
            if ($own) $pdo->commit();
        } catch (Throwable $e) {
            if ($own && $pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        $this->mem->touch();
    }

    /** Значение для журнала: null — пусто, остальное — JSON (целое остаётся целым, строка — строкой). */
    private static function enc(mixed $v): ?string
    {
        if ($v === null) return null;
        if (is_string($v) && preg_match('/^-?[0-9]{1,16}$/', $v)) $v = (int)$v;     // MySQL отдаёт целые строками
        return json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private static function rev(): string
    {
        // Время до микросекунд — номера правок растут по порядку, даже если правка и отмена пришли в одну секунду.
        return 'c_' . (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format('YmdHisu') . '_' . bin2hex(random_bytes(2));
    }

    /** Первичный ключ и столбцы таблицы (SQLite — PRAGMA, MySQL — SHOW COLUMNS). */
    private function table(string $table): array
    {
        if (isset($this->tables[$table])) return $this->tables[$table];
        $pk = []; $cols = [];
        try {
            if ($this->mem->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
                foreach ($this->mem->rows("SHOW COLUMNS FROM {$table}") as $r) { $cols[] = $r['Field']; if ($r['Key'] === 'PRI') $pk[] = $r['Field']; }
                $order = [];
                foreach ($this->mem->rows("SHOW KEYS FROM {$table} WHERE Key_name = 'PRIMARY'") as $r) $order[(int)$r['Seq_in_index']] = $r['Column_name'];
                ksort($order);
                $pk = array_values($order) ?: $pk;
            } else {
                $order = [];
                foreach ($this->mem->rows("PRAGMA table_info({$table})") as $r) { $cols[] = $r['name']; if ((int)$r['pk'] > 0) $order[(int)$r['pk']] = $r['name']; }
                ksort($order);
                $pk = array_values($order);
            }
        } catch (PDOException) {
            $pk = [];
        }
        if ($pk === []) throw new InvalidArgumentException("нет таблицы {$table} с первичным ключом.");
        return $this->tables[$table] = ['pk' => $pk, 'cols' => $cols];
    }
}
