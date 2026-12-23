<?php
declare(strict_types=1);

/**
 * Слой достоверности знаний (D-587m): у каждой строки каждой таблицы знаний — уровень уверенности, откуда она и почему.
 * Одно место для всех таблиц: колонки добавляются сами (при создании таблицы в развёртывании и командой migrate),
 * уровень ставится по слою, откуда строка пришла, а не правкой сотен мест записи.
 *
 * Уровни (данные — таблица rita_trust_level):
 *   -1 опровергнуто — не удаляется: отрицательный пример, чтобы не выучить заново;
 *    0 не проверено — записала сама (самообучение, разговор) или источник под сомнением; уходит на проверку;
 *    1 подтверждено самопроверкой — согласуется с другими знаниями, вторым источником или выводом;
 *    2 из надёжного источника — исходные базы kb/lex (собраны и проверены при переносе);
 *    3 проверено старшим ИИ или человеком.
 * Колонки: trust_level (уровень; NULL — ещё не размечено, считается 0), trust_src (способ, которым знание получено),
 * trust_note (почему такой уровень: противоречие, второй источник, партия проверки).
 *
 * Что пишет сама Рита во время работы, получает NULL и при разметке — 0: «записала сама» по умолчанию, без исключений.
 */
final class RitaTrust
{
    public const COLS = ['trust_level' => 'INTEGER', 'trust_src' => 'TEXT', 'trust_note' => 'TEXT'];

    public const LEVELS = [
        -1 => ['опровергнуто', 'неверно по проверке; хранится как отрицательный пример и заново не выучивается'],
        0 => ['не проверено', 'записала сама (самообучение, разговор) или источник под сомнением; отправляется на проверку'],
        1 => ['подтверждено самопроверкой', 'согласуется с другими знаниями: второй источник, вывод из рода, независимые пути'],
        2 => ['из надёжного источника', 'исходные базы знаний и словаря, собранные при переносе'],
        3 => ['проверено', 'проверено старшим ИИ или человеком'],
    ];

    /** Не знания: служебное, журналы, разговоры, кэши, свои таблицы слоя, теневые таблицы полнотекстового поиска. */
    private const SKIP = '/^(sqlite_|rita_meta$|rita_episode|rita_mind_|rita_talk_|rita_task_queue|rita_trust_|rita_review|rita_learn_log|rita_decision_log|rita_conscious_session|rita_board)|_(log|trace|session|sessions|cache|queue|journal|run|runs|data|idx|content|docsize|config|segments|segdir|stat)$/';

    public static function isKnowledge(string $table): bool
    {
        return preg_match(self::SKIP, $table) !== 1;
    }

    /** Таблицы знаний этой базы (обычные таблицы, без виртуальных). */
    public static function tables(PDO $pdo): array
    {
        if (self::driver($pdo) === 'sqlite') {
            $rows = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table' AND sql NOT LIKE 'CREATE VIRTUAL%' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
        } else {
            $rows = $pdo->query('SHOW FULL TABLES WHERE Table_type = \'BASE TABLE\'')->fetchAll(PDO::FETCH_COLUMN);
        }
        return array_values(array_filter(array_map('strval', $rows), [self::class, 'isKnowledge']));
    }

    public static function columns(PDO $pdo, string $table): array
    {
        if (self::driver($pdo) === 'sqlite') return array_column($pdo->query("PRAGMA table_info({$table})")->fetchAll(PDO::FETCH_ASSOC), 'name');
        return array_column($pdo->query("SHOW COLUMNS FROM {$table}")->fetchAll(PDO::FETCH_ASSOC), 'Field');
    }

    /** Добавить недостающие колонки слоя одной таблице (ошибка — в журнал, работа не останавливается). */
    public static function ensureTable(PDO $pdo, string $table): void
    {
        if (!self::isKnowledge($table)) return;
        try {
            $have = self::columns($pdo, $table);
            if ($have === []) return;
            foreach (self::COLS as $c => $type) if (!in_array($c, $have, true)) $pdo->exec("ALTER TABLE {$table} ADD COLUMN {$c} {$type}");
        } catch (Throwable $e) {
            error_log("Rita: слой достоверности для {$table} не добавлен: " . $e->getMessage());
        }
    }

    /** Свои таблицы слоя: уровни (справка), партии проверки, точность способов учёбы (калибровка). */
    public static function ensureMeta(PDO $pdo): void
    {
        $pdo->exec('CREATE TABLE IF NOT EXISTS rita_trust_level (level INTEGER PRIMARY KEY, name TEXT NOT NULL, meaning TEXT NOT NULL)');
        $st = $pdo->prepare('REPLACE INTO rita_trust_level (level, name, meaning) VALUES (?, ?, ?)');
        foreach (self::LEVELS as $l => [$n, $m]) $st->execute([$l, $n, $m]);
        $pdo->exec('CREATE TABLE IF NOT EXISTS rita_trust_batch (id TEXT PRIMARY KEY, created TEXT NOT NULL, file TEXT NOT NULL, ids TEXT NOT NULL, status TEXT NOT NULL, result TEXT)');
        $pdo->exec('CREATE TABLE IF NOT EXISTS rita_trust_method (src TEXT PRIMARY KEY, checked INTEGER NOT NULL DEFAULT 0, wrong INTEGER NOT NULL DEFAULT 0, fixed INTEGER NOT NULL DEFAULT 0, self_ok INTEGER NOT NULL DEFAULT 0, self_wrong INTEGER NOT NULL DEFAULT 0, at TEXT)');
        $pdo->exec('CREATE TABLE IF NOT EXISTS rita_trust_wd (q TEXT NOT NULL, p TEXT NOT NULL, val TEXT NOT NULL, trust INTEGER NOT NULL, note TEXT NOT NULL, at TEXT NOT NULL, PRIMARY KEY (q, p, val))');
    }

    /** Колонки слоя во всех таблицах знаний и свои таблицы. */
    public static function ensure(PDO $pdo): int
    {
        self::ensureMeta($pdo);
        $n = 0;
        foreach (self::tables($pdo) as $t) { self::ensureTable($pdo, $t); $n++; }
        return $n;
    }

    /** Неразмеченные строки (trust_level IS NULL) всех таблиц знаний → уровень; способ — из колонки source, если она есть. */
    public static function mark(PDO $pdo, int $level, string $src, ?array $only = null): int
    {
        $n = 0;
        foreach ($only ?? self::tables($pdo) as $t) {
            try {
                $cols = self::columns($pdo, $t);
                if (!in_array('trust_level', $cols, true)) continue;
                $from = in_array('source', $cols, true) ? "COALESCE(NULLIF(source, ''), ?)" : '?';
                $st = $pdo->prepare("UPDATE {$t} SET trust_level = ?, trust_src = COALESCE(trust_src, {$from}) WHERE trust_level IS NULL");
                $st->execute([$level, $src]);
                $n += $st->rowCount();
            } catch (Throwable $e) {
                error_log("Rita: разметка {$t} не удалась: " . $e->getMessage());
            }
        }
        return $n;
    }

    /**
     * После развёртывания: выведенное правилами из исходных знаний — 1 (подтверждено выводом), всё оставшееся
     * неразмеченным (выученное машин, старые выгрузки без слоя) — 0.
     */
    public static function afterDeploy(PDO $pdo): void
    {
        self::ensureMeta($pdo);
        self::mark($pdo, 1, 'rule', array_values(array_filter(self::tables($pdo), static fn($t) => $t === 'rita_derived')));
        self::mark($pdo, 0, 'memory');
    }

    /** Записанное Ритой во время работы (trust_level NULL) → 0 «записала сама». */
    public static function normalize(PDO $pdo, ?array $only = null): int
    {
        return self::mark($pdo, 0, 'runtime', $only);
    }

    /** Сводка: строк по уровням в каждой таблице (только таблицы с неразмеченными или непроверенными — подробно). */
    public static function stats(PDO $pdo): array
    {
        $out = [];
        foreach (self::tables($pdo) as $t) {
            if (!in_array('trust_level', self::columns($pdo, $t), true)) continue;
            foreach ($pdo->query("SELECT COALESCE(trust_level, 'null') AS l, COUNT(*) AS n FROM {$t} GROUP BY trust_level")->fetchAll(PDO::FETCH_ASSOC) as $r) $out[$t][(string)$r['l']] = (int)$r['n'];
        }
        return $out;
    }

    private static function driver(PDO $pdo): string
    {
        return (string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    }
}
