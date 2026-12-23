<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../server/core/schema-loader.php';

/**
 * Миграция схемы реестра Риты (этап 58 админ-панели).
 *
 * Схема реестра живёт в Rita/kb/00-schema.sql. Общий загрузчик (server/database/migrations.php) применяет файл
 * целиком, но `CREATE TABLE IF NOT EXISTS` не добавляет колонки в уже существующую таблицу. Поэтому здесь —
 * безопасное обновление без потери данных:
 *
 *   - недостающие таблицы создаются из того же файла схемы;
 *   - в существующие таблицы добавляются только недостающие колонки (ALTER TABLE … ADD COLUMN), ничего не удаляется,
 *     не переименовывается и не пересоздаётся;
 *   - при добавлении колонки ограничение NOT NULL без DEFAULT снимается: старые строки не должны потеряться;
 *   - недостающие индексы создаются, существующие не трогаются;
 *   - выученный слой (rita_weight_learn, rita_lexeme_learn, rita_product_learn) не изменяется, его количество
 *     строк попадает в отчёт;
 *   - факт применения записывается в rita_schema_migration (hash схемы, источник, автор, время) и в
 *     rita_meta (registry_schema_hash, registry_schema_version).
 *
 * Повторная миграция идемпотентна: при совпадении hash схемы и версии она ничего не пишет и не создаёт вторую
 * запись журнала. Исполняемого кода из базы нет: читается только файл схемы, затем обычный DDL через PDO.
 */
final class RitaSchema
{
    /** Версия самой миграционной схемы реестра (не версия приложения). */
    public const VERSION = 1;
    public const META_VERSION = 'registry_schema_version';
    public const META_HASH = 'registry_schema_hash';

    /** Выученный слой: миграция его только читает (для отчёта), но никогда не удаляет и не пересоздаёт. */
    public const LEARNED = ['rita_weight_learn', 'rita_lexeme_learn', 'rita_product_learn'];

    private string $source;

    public function __construct(private PDO $pdo, private string $schemaFile)
    {
        $this->source = basename(dirname($schemaFile, 2)) . '/' . basename(dirname($schemaFile)) . '/' . basename($schemaFile);
    }

    public static function fromFile(PDO $pdo, string $schemaFile): self
    {
        return new self($pdo, $schemaFile);
    }

    /**
     * Применить недостающее из файла схемы. → отчёт о прогоне.
     *
     * @return array{
     *   format: string, version: int, hash: string, source: string, changed: bool,
     *   from: array{version: int, hash: ?string}, applied: array<int, array<string, string>>,
     *   warnings: array<int, array<string, string>>, skipped: int, learned: array<string, ?int>,
     *   journal: array{entries: int, lastAt: ?string, lastVersion: ?int}, at: string
     * }
     */
    public function migrate(string $author = 'system:migration'): array
    {
        $sql = $this->schema();
        $hash = hash('sha256', $sql);

        $fromVersion = (int)($this->meta(self::META_VERSION) ?? 0);
        $fromHash = $this->meta(self::META_HASH);
        $entriesBefore = $this->journalEntries();

        // Быстрый путь: схема уже в этой версии и с этим hash, журнал на месте. Ничего не пишем и не исполняем DDL.
        if ($fromHash === $hash && $fromVersion >= self::VERSION && $entriesBefore > 0) {
            return $this->report($hash, false, $fromVersion, $fromHash, [], [], 0);
        }

        $parsed = self::parseSchema($sql);
        $this->ensureJournal();
        $actions = [];
        $warnings = [];
        $skipped = 0;

        foreach ($parsed['tables'] as $table => $spec) {
            if (!$this->tableExists($table)) {
                $this->exec($spec['sql']);
                $actions[] = ['action' => 'create-table', 'table' => $table];
                continue;
            }
            $existing = $this->columnsOf($table);
            foreach ($spec['columns'] as $column => $definition) {
                if (isset($existing[strtolower($column)])) { $skipped++; continue; }
                $safe = self::safeDefinition($definition);
                $this->exec('ALTER TABLE `' . $table . '` ADD COLUMN `' . $column . '` ' . $safe);
                $actions[] = ['action' => 'add-column', 'table' => $table, 'column' => $column, 'definition' => $safe];
                if (preg_match('/\bPRIMARY\s+KEY\b/i', $definition) || preg_match('/\bUNIQUE\b/i', $definition)) {
                    $warnings[] = ['code' => 'constraint-not-added', 'table' => $table, 'column' => $column,
                        'message' => 'Ключ/уникальность новой колонки не навешивается на существующую таблицу: данные важнее.'];
                }
                if (preg_match('/\bNOT\s+NULL\b/i', $definition) && !preg_match('/\bDEFAULT\b/i', $definition)) {
                    $warnings[] = ['code' => 'column-nullable', 'table' => $table, 'column' => $column,
                        'message' => 'NOT NULL без DEFAULT в существующей таблице снят, чтобы не потерять старые строки.'];
                }
            }
        }

        foreach ($parsed['indexes'] as $index) {
            if ($this->indexExists($index['table'], $index['name'])) { $skipped++; continue; }
            try {
                $this->exec($index['sql']);
                $actions[] = ['action' => 'create-index', 'table' => $index['table'], 'index' => $index['name']];
            } catch (Throwable $e) {
                if (is_ignorable_schema_error($e, (string)$this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME))) continue;
                $warnings[] = ['code' => 'index-not-created', 'table' => $index['table'], 'index' => $index['name'],
                    'message' => $e->getMessage()];
            }
        }

        // Запись журнала — только когда что-то изменилось или сменился hash/версия схемы. Повтор не плодит строки.
        if ($actions !== [] || $fromHash !== $hash || $fromVersion < self::VERSION || $entriesBefore === 0) {
            $this->setMeta(self::META_HASH, $hash);
            $this->setMeta(self::META_VERSION, (string)self::VERSION);
            $this->writeJournal($hash, $actions, $warnings, $author);
        }

        return $this->report($hash, $actions !== [], $fromVersion, $fromHash, $actions, $warnings, $skipped);
    }

    /**
     * Состояние миграции без изменений базы: версия, hash, есть ли ожидающая работа, таблицы и выученный слой.
     *
     * @return array<string, mixed>
     */
    public function status(): array
    {
        $sql = $this->schema();
        $hash = hash('sha256', $sql);
        $parsed = self::parseSchema($sql);
        $metaVersion = (int)($this->meta(self::META_VERSION) ?? 0);
        $metaHash = $this->meta(self::META_HASH);
        $present = 0;
        $missing = [];
        foreach (array_keys($parsed['tables']) as $table) {
            if ($this->tableExists($table)) $present++;
            else $missing[] = $table;
        }
        $entries = $this->journalEntries();
        $journal = $this->journalLast();
        return [
            'format' => 'rita-schema-status/1',
            'version' => $metaVersion,
            'targetVersion' => self::VERSION,
            'hash' => $hash,
            'appliedHash' => $metaHash,
            'pending' => $metaHash !== $hash || $metaVersion < self::VERSION || $entries === 0,
            'source' => $this->source,
            'tables' => ['total' => count($parsed['tables']), 'present' => $present, 'missing' => $missing],
            'learned' => $this->learnedCounts(),
            'journal' => ['entries' => $entries, 'lastAt' => $journal['at'] ?? null, 'lastVersion' => isset($journal['version']) ? (int)$journal['version'] : null],
            'at' => gmdate('c'),
        ];
    }

    /** @return array<string, mixed> */
    private function report(string $hash, bool $changed, int $fromVersion, ?string $fromHash, array $actions, array $warnings, int $skipped): array
    {
        $journal = $this->journalLast();
        return [
            'format' => 'rita-schema-migration/1',
            'version' => self::VERSION,
            'hash' => $hash,
            'source' => $this->source,
            'changed' => $changed,
            'from' => ['version' => $fromVersion, 'hash' => $fromHash],
            'applied' => $actions,
            'warnings' => $warnings,
            'skipped' => $skipped,
            'learned' => $this->learnedCounts(),
            'journal' => ['entries' => $this->journalEntries(), 'lastAt' => $journal['at'] ?? null,
                'lastVersion' => isset($journal['version']) ? (int)$journal['version'] : null],
            'at' => gmdate('c'),
        ];
    }

    /** @return array{tables: array<string, array{sql: string, columns: array<string, string>}>, indexes: array<int, array{name: string, table: string, sql: string}>} */
    public static function parseSchema(string $sql): array
    {
        $tables = [];
        $indexes = [];
        foreach (core_schema_statements($sql) as $statement) {
            if (preg_match('/^\s*CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?[`"]?([A-Za-z_]\w*)/i', $statement, $m)) {
                $open = strpos($statement, '(');
                $close = $open === false ? false : self::matchingParen($statement, $open);
                if ($open === false || $close === false) continue;
                $body = substr($statement, $open + 1, $close - $open - 1);
                $columns = [];
                foreach (self::splitTop($body) as $part) {
                    if ($part === '' || preg_match('/^(PRIMARY|UNIQUE|KEY|INDEX|CONSTRAINT|FOREIGN|CHECK)\b/i', $part)) continue;
                    if (preg_match('/^[`"]?([A-Za-z_]\w*)[`"]?\s+(.+)$/s', $part, $cm)) {
                        $columns[$cm[1]] = trim((string)preg_replace('/\s+/', ' ', $cm[2]));
                    }
                }
                $tables[$m[1]] = ['sql' => $statement, 'columns' => $columns];
                continue;
            }
            if (preg_match('/^\s*CREATE\s+(?:UNIQUE\s+)?INDEX\s+(?:IF\s+NOT\s+EXISTS\s+)?[`"]?([A-Za-z_]\w*)[`"]?\s+ON\s+[`"]?([A-Za-z_]\w*)/i', $statement, $m)) {
                $indexes[] = ['name' => $m[1], 'table' => $m[2], 'sql' => $statement];
            }
        }
        return ['tables' => $tables, 'indexes' => $indexes];
    }

    /** Колонка при добавлении: без PRIMARY KEY/UNIQUE; NOT NULL без DEFAULT снимается ради сохранности старых строк. */
    public static function safeDefinition(string $definition): string
    {
        $definition = trim((string)preg_replace('/\s+/', ' ', $definition));
        $hasDefault = (bool)preg_match('/\bDEFAULT\b/i', $definition);
        $definition = (string)preg_replace('/\s+PRIMARY\s+KEY\b/i', '', $definition);
        $definition = (string)preg_replace('/\s+UNIQUE\b/i', '', $definition);
        if (!$hasDefault) $definition = (string)preg_replace('/\s+NOT\s+NULL\b/i', '', $definition);
        return trim($definition);
    }

    private function schema(): string
    {
        if (!is_file($this->schemaFile)) {
            throw new RuntimeException('Схема реестра не найдена: ' . $this->schemaFile, 500);
        }
        return (string)file_get_contents($this->schemaFile);
    }

    private function exec(string $sql): void
    {
        $statement = ensure_statement_valid($this->pdo, $sql);
        if (preg_match('/^\s*SELECT\b/i', $statement)) {
            $this->pdo->query($statement)->fetchAll();
            return;
        }
        $this->pdo->exec($statement);
    }

    private function tableExists(string $table): bool
    {
        try {
            $st = $this->pdo->query('SELECT 1 FROM `' . $table . '` WHERE 1 = 0');
            if ($st instanceof PDOStatement) $st->fetchAll();
            return true;
        } catch (Throwable) {
            return false;
        }
    }

    /** @return array<string, true> имена колонок в нижнем регистре */
    private function columnsOf(string $table): array
    {
        $driver = (string)$this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        $columns = [];
        try {
            if ($driver === 'sqlite') {
                foreach ($this->pdo->query('PRAGMA table_info(`' . $table . '`)') ?: [] as $row) {
                    $columns[strtolower((string)$row['name'])] = true;
                }
            } else {
                $st = $this->pdo->prepare('SELECT LOWER(column_name) FROM information_schema.columns WHERE table_schema = DATABASE() AND LOWER(table_name) = ?');
                $st->execute([strtolower($table)]);
                foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $name) $columns[strtolower((string)$name)] = true;
            }
        } catch (Throwable) {
            $columns = [];
        }
        if ($columns === []) {
            try {
                $st = $this->pdo->query('SELECT * FROM `' . $table . '` WHERE 1 = 0');
                if ($st instanceof PDOStatement) {
                    for ($i = 0, $n = $st->columnCount(); $i < $n; $i++) {
                        $meta = $st->getColumnMeta($i);
                        if (is_array($meta) && isset($meta['name'])) $columns[strtolower((string)$meta['name'])] = true;
                    }
                }
            } catch (Throwable) {
                return [];
            }
        }
        return $columns;
    }

    private function indexExists(string $table, string $index): bool
    {
        $driver = (string)$this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        try {
            if ($driver === 'sqlite') {
                foreach ($this->pdo->query('PRAGMA index_list(`' . $table . '`)') ?: [] as $row) {
                    if (strtolower((string)($row['name'] ?? '')) === strtolower($index)) return true;
                }
                return false;
            }
            $st = $this->pdo->prepare('SELECT 1 FROM information_schema.statistics WHERE table_schema = DATABASE() AND LOWER(table_name) = ? AND LOWER(index_name) = ? LIMIT 1');
            $st->execute([strtolower($table), strtolower($index)]);
            return (bool)$st->fetchColumn();
        } catch (Throwable) {
            return false;
        }
    }

    /** @return array<string, ?int> количество строк выученного слоя (null — таблицы ещё нет) */
    private function learnedCounts(): array
    {
        $out = [];
        foreach (self::LEARNED as $table) {
            if (!$this->tableExists($table)) { $out[$table] = null; continue; }
            try { $out[$table] = (int)$this->pdo->query('SELECT COUNT(*) FROM `' . $table . '`')->fetchColumn(); }
            catch (Throwable) { $out[$table] = null; }
        }
        return $out;
    }

    private function ensureJournal(): void
    {
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS rita_schema_migration ('
            . 'id VARCHAR(60) PRIMARY KEY, version INTEGER NOT NULL, name VARCHAR(80) NOT NULL, '
            . 'hash VARCHAR(64) NOT NULL, source VARCHAR(300) NOT NULL, author VARCHAR(160) NOT NULL, '
            . 'at VARCHAR(40) NOT NULL, detail TEXT)');
    }

    private function writeJournal(string $hash, array $actions, array $warnings, string $author): void
    {
        $id = 'mig-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4));
        $st = $this->pdo->prepare('INSERT INTO rita_schema_migration (id, version, name, hash, source, author, at, detail) '
            . 'VALUES (:id, :version, :name, :hash, :source, :author, :at, :detail)');
        $st->execute([
            'id' => $id,
            'version' => self::VERSION,
            'name' => 'registry-schema',
            'hash' => $hash,
            'source' => $this->source,
            'author' => $author !== '' ? $author : 'system:migration',
            'at' => gmdate('c'),
            'detail' => (string)json_encode(['applied' => $actions, 'warnings' => $warnings],
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }

    private function journalEntries(): int
    {
        try { return (int)$this->pdo->query('SELECT COUNT(*) FROM rita_schema_migration')->fetchColumn(); }
        catch (Throwable) { return 0; }
    }

    /** @return array<string, mixed>|null */
    private function journalLast(): ?array
    {
        try {
            $row = $this->pdo->query('SELECT version, hash, source, author, at FROM rita_schema_migration ORDER BY at DESC, id DESC LIMIT 1')->fetch(PDO::FETCH_ASSOC);
            return is_array($row) ? $row : null;
        } catch (Throwable) {
            return null;
        }
    }

    private function meta(string $key): ?string
    {
        try {
            $st = $this->pdo->prepare('SELECT v FROM rita_meta WHERE k = :k');
            $st->execute(['k' => $key]);
            $value = $st->fetchColumn();
            return $value === false ? null : (string)$value;
        } catch (Throwable) {
            return null;
        }
    }

    private function setMeta(string $key, string $value): void
    {
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS rita_meta (k VARCHAR(40) PRIMARY KEY, v TEXT)');
        $this->pdo->prepare('REPLACE INTO rita_meta (k, v) VALUES (:k, :v)')->execute(['k' => $key, 'v' => $value]);
    }

    private static function matchingParen(string $sql, int $open): int|false
    {
        $depth = 0;
        $quote = null;
        for ($i = $open, $n = strlen($sql); $i < $n; $i++) {
            $ch = $sql[$i];
            if ($quote !== null) {
                if ($ch === $quote) {
                    if (($sql[$i + 1] ?? '') === $quote) { $i++; continue; }
                    $quote = null;
                }
                continue;
            }
            if ($ch === "'" || $ch === '"' || $ch === '`') { $quote = $ch; continue; }
            if ($ch === '(') { $depth++; continue; }
            if ($ch === ')') {
                $depth--;
                if ($depth === 0) return $i;
            }
        }
        return false;
    }

    /** @return string[] определения верхнего уровня внутри CREATE TABLE */
    private static function splitTop(string $body): array
    {
        $out = [];
        $current = '';
        $depth = 0;
        $quote = null;
        for ($i = 0, $n = strlen($body); $i < $n; $i++) {
            $ch = $body[$i];
            if ($quote !== null) {
                $current .= $ch;
                if ($ch === $quote) {
                    if (($body[$i + 1] ?? '') === $quote) { $current .= $body[++$i]; continue; }
                    $quote = null;
                }
                continue;
            }
            if ($ch === "'" || $ch === '"' || $ch === '`') { $quote = $ch; $current .= $ch; continue; }
            if ($ch === '(') { $depth++; $current .= $ch; continue; }
            if ($ch === ')') { $depth--; $current .= $ch; continue; }
            if ($ch === ',' && $depth === 0) { $out[] = trim($current); $current = ''; continue; }
            $current .= $ch;
        }
        if (trim($current) !== '') $out[] = trim($current);
        return $out;
    }
}
