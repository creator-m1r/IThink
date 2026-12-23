<?php
declare(strict_types=1);

// Мышление над всей картиной мира: 128 МБ PHP по умолчанию стало мало после роста базы (L-113, L-114) — не меньше 1 ГБ.
if ((int)ini_get('memory_limit') > 0 && (int)ini_get('memory_limit') < 1024 && str_ends_with((string)ini_get('memory_limit'), 'M')) ini_set('memory_limit', '1G');

/**
 * Память Риты (11-MEMORY, 19-DATABASE): доступ к ячейкам MySQL или SQLite через PDO и развёртывание SQL-ветки.
 *
 * Мозг не знает, на какой базе работает: тот же SQL исполняют MySQL на сервере и SQLite на устройстве. Развёртывание
 * применяет все Rita/kb/*.sql по порядку имён, когда меняется их хеш; выученное (кандидаты, связи из разговора,
 * личная память) при этом остаётся — данные знаний пишутся REPLACE INTO по первичным ключам.
 */
final class RitaMemory
{
    /** Файлы выученного, которые развёртываются только на своей машине (RitaSync, В-5): сказанное в разговоре. */
    public const MACHINE_ONLY = ['25-session.sql'];

    private ?string $rev = null;
    /** Записано выученное, которое ещё не выгружено в файл SQL (автовыгрузка, syncMode). */
    private bool $dirty = false;
    private bool $armed = false;
    private bool $exporting = false;
    /** База временная (в памяти или в каталоге временных файлов, как у тестов): выученное в общую память не выгружается. */
    private bool $ephemeral = false;
    /** Память чата с людьми без обучения (D-611m): выученное в разговоре не выгружается и не попадает в постоянную память. */
    private bool $chatCopy = false;
    private string $file = '';
    private float $lastExport = 0.0;

    public function __construct(public readonly PDO $pdo) {}

    /** SQLite-файл (по умолчанию Rita/var/brain.sqlite) или DSN из RITA_DB_DSN / RITA_DB_USER / RITA_DB_PASS. */
    public static function open(?string $sqlitePath = null): self
    {
        $dsn = getenv('RITA_DB_DSN') ?: null;
        if ($sqlitePath === null && $dsn !== null) {
            $pdo = new PDO($dsn, getenv('RITA_DB_USER') ?: null, getenv('RITA_DB_PASS') ?: null);
        } else {
            $path = $sqlitePath ?? dirname(__DIR__, 2) . '/var/brain.sqlite';
            if ($path !== ':memory:' && !is_dir(dirname($path))) mkdir(dirname($path), 0775, true);
            $pdo = new PDO('sqlite:' . $path);
            $pdo->exec('PRAGMA journal_mode = WAL');
            // В режиме WAL синхронизация NORMAL надёжна (при сбое питания теряется лишь последняя запись, база цела), а
            // сбросов на диск меньше: лаборатория пишет непрерывно в нескольких местах — бережём SSD.
            $pdo->exec('PRAGMA synchronous = NORMAL');
            $pdo->exec('PRAGMA temp_store = MEMORY');
            $pdo->setAttribute(PDO::ATTR_TIMEOUT, 15);   // несколько собеседников лаборатории пишут в одну базу
        }
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $m = new self($pdo);
        $m->file = isset($path) && $path !== ':memory:' ? (string)$path : '';
        // Временная база: в памяти или во временном каталоге (тесты, проверки). Производственная — Rita/var или DSN.
        $tmp = rtrim(realpath(sys_get_temp_dir()) ?: sys_get_temp_dir(), '/') . '/';
        $m->ephemeral = $sqlitePath === ':memory:' || ($sqlitePath !== null && str_starts_with((realpath(dirname($sqlitePath)) ?: $sqlitePath) . '/', $tmp));
        return $m;
    }

    /**
     * Память для чата с людьми (D-611m). Обучение в чате выключено по умолчанию (слово владельца, 20.11.2026): разговор
     * идёт на отдельной копии постоянной памяти Rita/var/chat/brain-chat.sqlite — копия снимается один раз (VACUUM INTO),
     * файлы знаний Rita/kb применяются к ней как обычно, а выученное в разговоре остаётся в копии: не выгружается в
     * Rita/memory и не попадает в Rita/var/brain.sqlite. RITA_CHAT_LEARN=on — прежний путь (чат учит постоянную память).
     */
    public static function openChat(): self
    {
        if (getenv('RITA_CHAT_LEARN') === 'on' || getenv('RITA_DB_DSN')) return self::open();
        $var = dirname(__DIR__, 2) . '/var';
        $copy = $var . '/chat/brain-chat.sqlite';
        // Копия обновляется, когда её нет, когда постоянная память новее и раз в сутки (RITA_CHAT_RESET_HOURS): сказанное
        // одним собеседником не копится в копии надолго. Замена атомарная: новая копия — во временный файл, затем rename.
        $base = $var . '/brain.sqlite';
        $hours = (float)(getenv('RITA_CHAT_RESET_HOURS') ?: 24);
        $stale = !is_file($copy) || (is_file($base) && filemtime($base) > filemtime($copy)) || time() - filemtime($copy) > $hours * 3600;
        if ($stale && is_file($base)) {
            if (!is_dir(dirname($copy))) mkdir(dirname($copy), 0775, true);
            $tmp = $copy . '.new-' . getmypid();
            @unlink($tmp);
            $src = new PDO('sqlite:' . $base);
            $src->exec('VACUUM INTO ' . $src->quote($tmp));
            foreach (['-wal', '-shm'] as $x) @unlink($copy . $x);
            rename($tmp, $copy);
        }
        $m = self::open($copy);
        $m->chatCopy = true;
        putenv('RITA_DB=' . $copy);   // модули мышления и порты (ritaPort) пишут в ту же копию, не в постоянную память
        return $m;
    }

    /** Память чата без обучения: выгрузка выученного выключена. */
    public function isChatCopy(): bool { return $this->chatCopy; }

    /** Файл SQLite этой памяти (пусто — база в оперативной памяти или по DSN): для модулей мышления и инструментов. */
    public function file(): string { return $this->file; }

    /** Выгрузка в общую память: явный RITA_AUTOSYNC решает сам; без него — только для не временных баз (syncMode). */
    private function autosyncOn(): bool
    {
        if ($this->chatCopy) return false;
        $flag = getenv('RITA_AUTOSYNC');
        if ($flag !== false && $flag !== '') return self::syncMode() === 'repo';
        return !$this->ephemeral && self::syncMode() === 'repo';
    }

    /**
     * Развернуть SQL-ветку: слои по порядку — большой словарь Rita/lex, начальные знания Rita/kb, выгрузка
     * выученного Rita/memory. У каждого файла свой хеш в rita_meta; изменился файл — исполняются он и все файлы
     * после него (поздний файл может уточнять строки раннего). Поэтому новый опыт в memory/ не заставляет заново
     * загружать словарь. → { loaded, hash, statements, files }
     */
    public function deploy(?string $kbDir = null, ?string $memoryDir = null, ?string $lexDir = null): array
    {
        $root = dirname(__DIR__, 2);
        $this->bumpGen();   // развёртывание меняет всё: кэши данных в процессе — заново (D-292r)
        $files = [];
        // Пустая строка — как «не задано» (D-494m): иначе glob('/*.sql') читал бы SQL от корня диска, вплоть до /tmp.
        if ($memoryDir === null || trim($memoryDir) === '') $memoryDir = getenv('RITA_MEMORY_DIR') ?: self::memoryRoot();
        $layers = ['lex' => $lexDir ?? $root . '/lex', 'kb' => $kbDir ?? $root . '/kb', 'memory' => $memoryDir];
        // Лаборатория держит свою память в Rita/var/lab/memory, но выученное всех машин — в Rita/memory: в режиме сквозной записи
        // она подхватывает и его (знание любого исполнителя после git pull), своя общая папка при этом идёт последней.
        if (self::syncMode() === 'repo' && realpath($memoryDir) !== realpath(self::memoryRoot()) && is_dir(self::memoryRoot())) $layers = ['lex' => $layers['lex'], 'kb' => $layers['kb'], 'memory' => self::memoryRoot()] + ['own' => $memoryDir];
        foreach ($layers as $layer => $dir) {
            $list = glob($dir . '/*.sql') ?: [];
            sort($list);
            foreach ($list as $f) $files[] = ['key' => "file:{$layer}/" . basename($f), 'path' => $f];
            // Выученное разных машин (Rita/memory/<машина>/*.sql, Rita/memory/README.md): папки других машин по имени,
            // своя — последней: на своей машине её знание главнее, расхождения ищет php Rita/tools/memory-check.php.
            if ($layer === 'memory') {
                $own = self::machine();
                $dirs = array_values(array_filter(glob($dir . '/*', GLOB_ONLYDIR) ?: [], static fn($d) => preg_match('/^[a-z0-9][a-z0-9-]{0,39}$/', basename($d))));
                usort($dirs, static fn($a, $b) => [basename($a) === $own, basename($a)] <=> [basename($b) === $own, basename($b)]);
                foreach ($dirs as $d) {
                    $sub = glob($d . '/*.sql') ?: [];
                    // Сказанное в разговоре другой машины — не знание мира (В-5, E-69): её файл сеансов не грузится.
                    if (basename($d) !== $own) $sub = array_values(array_filter($sub, static fn($f) => !in_array(basename($f), self::MACHINE_ONLY, true)));
                    sort($sub);
                    foreach ($sub as $f) {
                        $rel = basename($d) . '/' . basename($f);
                        $files[] = ['key' => strlen("file:memory/{$rel}") <= 40 ? "file:memory/{$rel}" : 'file:m:' . substr(sha1($rel), 0, 33), 'path' => $f];
                    }
                }
            }
            // Дерево областей мира: kb/world/<область>/<ветвь>/*.sql — после файлов слоя, по пути.
            if ($layer === 'kb' && is_dir($dir . '/world')) {
                $tree = [];
                foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir . '/world', FilesystemIterator::SKIP_DOTS)) as $f) {
                    if ($f->getExtension() === 'sql') $tree[] = substr($f->getPathname(), strlen($dir) + 1);
                }
                sort($tree);
                // Ключ rita_meta — не длиннее 40 знаков (VARCHAR(40) в MySQL): длинный путь — по его хешу.
                foreach ($tree as $rel) $files[] = ['key' => strlen("file:kb/{$rel}") <= 40 ? "file:kb/{$rel}" : 'file:w:' . substr(sha1($rel), 0, 33), 'path' => $dir . '/' . $rel];
            }
        }
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS rita_meta (k VARCHAR(40) PRIMARY KEY, v TEXT NOT NULL)');
        // Быстрая проверка на каждом запросе сервера: имена, размеры и даты файлов; хеши содержимого (21 МБ словаря)
        // считаются, только если что-то из этого изменилось.
        $quick = sha1(implode("\n", array_map(fn($f) => $f['key'] . ':' . filesize($f['path']) . ':' . filemtime($f['path']), $files)));
        if ($this->value('SELECT v FROM rita_meta WHERE k = ?', ['brain_quick']) === $quick) return ['loaded' => false, 'hash' => null, 'statements' => 0, 'files' => 0];
        foreach ($files as &$f) $f['hash'] = sha1_file($f['path']);
        unset($f);
        $hash = sha1(implode("\n", array_map(fn($f) => $f['key'] . ':' . $f['hash'], $files)));
        if ($this->value('SELECT v FROM rita_meta WHERE k = ?', ['brain_kb_hash']) === $hash) {
            $this->exec('REPLACE INTO rita_meta (k, v) VALUES (?, ?)', ['brain_quick', $quick]);
            return ['loaded' => false, 'hash' => $hash, 'statements' => 0, 'files' => 0];
        }
        $from = count($files);
        foreach ($files as $i => $f) {
            if ($this->value('SELECT v FROM rita_meta WHERE k = ?', [$f['key']]) !== $f['hash']) { $from = $i; break; }
        }
        $n = 0;
        $this->pdo->beginTransaction();
        try {
            // Слой достоверности (D-587m): колонки — при создании таблицы; исходные базы (lex, kb) до первого файла
            // выученного — уровень 2; выведенное правилами — 1; выученное машин и прочее неразмеченное — 0.
            require_once __DIR__ . '/RitaTrust.php';
            $kbMarked = false;
            foreach (array_slice($files, $from) as $f) {
                if (!$kbMarked && (str_starts_with($f['key'], 'file:memory/') || str_starts_with($f['key'], 'file:m:'))) { RitaTrust::mark($this->pdo, 2, 'kb'); $kbMarked = true; }
                foreach (self::statements((string)file_get_contents($f['path'])) as $st) { $this->pdo->exec($st); $n++; if (preg_match('/^\s*CREATE TABLE IF NOT EXISTS/im', $st)) $this->catchUpColumns($st); if (preg_match('/^\s*CREATE TABLE (?:IF NOT EXISTS )?([a-z_0-9]+)/i', (string)preg_replace('/^\s*--[^\n]*\n/m', '', $st), $tm)) RitaTrust::ensureTable($this->pdo, $tm[1]); }
                $this->exec('REPLACE INTO rita_meta (k, v) VALUES (?, ?)', [$f['key'], $f['hash']]);
            }
            // Выведенное правилами (обратная связь part_of ⇄ has_part и др.) пересчитывается при каждой загрузке знаний:
            // без этого живой путь ответа не видит обратных связей (L-43, rita_derived пуст, пока не запущен rita-infer).
            if (!$kbMarked) RitaTrust::mark($this->pdo, 2, 'kb');
            $this->deriveRules();
            RitaTrust::afterDeploy($this->pdo);
            $this->exec('REPLACE INTO rita_meta (k, v) VALUES (?, ?)', ['brain_kb_hash', $hash]);
            $this->exec('REPLACE INTO rita_meta (k, v) VALUES (?, ?)', ['brain_quick', $quick]);
            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
        $this->rev = null;
        return ['loaded' => true, 'hash' => $hash, 'statements' => $n, 'files' => count($files) - $from];
    }

    /**
     * Догоняющая схема (L-82, D-295r): таблица уже была (память развёрнута раньше), а в файле знаний у неё новые колонки —
     * `CREATE TABLE IF NOT EXISTS` их не добавит. Недостающие колонки добавляются `ALTER TABLE … ADD COLUMN` с тем же
     * типом и значением по умолчанию (NOT NULL без DEFAULT — без NOT NULL: старые строки иначе не пройдут).
     */
    private function catchUpColumns(string $st): void
    {
        if (!preg_match('/CREATE TABLE IF NOT EXISTS\s+([a-z_0-9]+)\s*\((.*)\)\s*;?\s*$/is', (string)preg_replace('/^\s*--[^\n]*\n/m', '', $st), $m)) return;
        [$table, $body] = [$m[1], $m[2]];
        $defs = []; $depth = 0; $cur = '';
        foreach (preg_split('//u', (string)preg_replace('/--[^\n]*/', '', $body), -1, PREG_SPLIT_NO_EMPTY) as $ch) {
            if ($ch === '(') $depth++;
            if ($ch === ')') $depth--;
            if ($ch === ',' && $depth === 0) { $defs[] = trim($cur); $cur = ''; continue; }
            $cur .= $ch;
        }
        if (trim($cur) !== '') $defs[] = trim($cur);
        $driver = $this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        $have = $driver === 'sqlite' ? array_column($this->rows("PRAGMA table_info({$table})"), 'name') : array_column($this->rows("SHOW COLUMNS FROM {$table}"), 'Field');
        if ($have === []) return;
        foreach ($defs as $d) {
            if (!preg_match('/^([a-z_][a-z_0-9]*)\s+(.+)$/is', $d, $c) || preg_match('/^(PRIMARY|UNIQUE|KEY|INDEX|CONSTRAINT|FOREIGN|CHECK)\b/i', $d)) continue;
            if (in_array($c[1], $have, true)) continue;
            $type = (string)preg_replace('/\bPRIMARY\s+KEY\b|\bAUTOINCREMENT\b/i', '', $c[2]);
            if (stripos($type, 'DEFAULT') === false) $type = (string)preg_replace('/\bNOT\s+NULL\b/i', '', $type);
            $this->pdo->exec("ALTER TABLE {$table} ADD COLUMN {$c[1]} " . trim($type));
        }
    }

    /**
     * Пересчёт rita_derived по правилам (RitaInfer::run) внутри загрузки. Ошибка вывода не останавливает работу:
     * записывается в журнал ошибок, загрузка знаний продолжается (правило владельца: карантин, не остановка).
     */
    private function deriveRules(): void
    {
        try {
            require_once __DIR__ . '/RitaTrace.php';
            require_once __DIR__ . '/../knowledge/world/RitaWorld.php';
            require_once __DIR__ . '/../knowledge/rules/RitaInfer.php';
            (new RitaInfer($this, new RitaWorld($this, new RitaTrace())))->run();
        } catch (Throwable $e) {
            error_log('Rita: пересчёт выведенного правилами не удался: ' . $e->getMessage());
        }
    }

    /**
     * Имя этой машины для её папки выученного Rita/memory/<машина>: RITA_MACHINE, иначе файл Rita/var/machine, иначе —
     * имя узла и четыре случайные цифры, записанные в Rita/var/machine один раз. Латиница, цифры и дефис, до 40 знаков.
     */
    /** Корень общей памяти машин: RITA_MEMORY_ROOT или Rita/memory (Rita/memory/README.md). */
    public static function memoryRoot(): string
    {
        return rtrim((string)(getenv('RITA_MEMORY_ROOT') ?: dirname(__DIR__, 2) . '/memory'), '/');
    }

    public static function machine(): string
    {
        $ok = static fn($v) => is_string($v) && preg_match('/^[a-z0-9][a-z0-9-]{0,39}$/', $v);
        $env = getenv('RITA_MACHINE');
        if ($ok($env)) return $env;
        $file = dirname(__DIR__, 2) . '/var/machine';
        $saved = is_file($file) ? trim((string)file_get_contents($file)) : '';
        if ($ok($saved)) return $saved;
        // Рабочая папка git (worktree) — та же физическая машина, что и основная: имя берётся из основной папки репозитория,
        // иначе у каждого worktree была бы своя «машина» и выученное расползалось бы по чужим папкам.
        if (!is_file($file)) {
            $common = trim((string)@shell_exec('git -C ' . escapeshellarg(dirname(__DIR__, 3)) . ' rev-parse --git-common-dir 2>/dev/null'));
            $main = $common !== '' ? realpath((str_starts_with($common, '/') ? $common : dirname(__DIR__, 3) . '/' . $common) . '/..') : false;
            $theirs = $main !== false && $main !== realpath(dirname(__DIR__, 3)) ? $main . '/Rita/var/machine' : null;
            $other = $theirs !== null && is_file($theirs) ? trim((string)file_get_contents($theirs)) : '';
            if ($ok($other)) {
                if (!is_dir(dirname($file))) @mkdir(dirname($file), 0775, true);
                @file_put_contents($file, $other . "\n");
                return $other;
            }
        }
        $host = trim((string)preg_replace('/[^a-z0-9]+/', '-', strtolower((string)gethostname())), '-');
        $id = substr($host !== '' ? $host : 'machine', 0, 30) . '-' . bin2hex(random_bytes(2));
        if (!is_dir(dirname($file))) @mkdir(dirname($file), 0775, true);
        @file_put_contents($file, $id . "\n");
        return $id;
    }

    /** Ревизия памяти: хеш SQL-ветки и число выученных строк. Мышление одной реплики идёт на одной ревизии. */
    public function revision(): string
    {
        if ($this->rev !== null) return $this->rev;
        $kb = (string)$this->value('SELECT v FROM rita_meta WHERE k = ?', ['brain_kb_hash']);
        $learned = (int)$this->value("SELECT COUNT(*) FROM rita_relation WHERE status <> 'kb'")
            + (int)$this->value('SELECT COUNT(*) FROM rita_lemma_cand');
        // Правки режима редактирования (RitaCell, журнал rita_change) тоже меняют ревизию: одна ревизия — один ответ.
        try { $edits = (string)$this->value('SELECT COUNT(*) FROM rita_change') . '/' . (string)($this->value('SELECT MAX(rev) FROM rita_change') ?? ''); }
        catch (PDOException) { $edits = ''; }
        if ($edits === '0/') $edits = '';
        return $this->rev = 'm_' . substr(sha1($kb . ':' . $learned . ($edits !== '' ? ':' . $edits : '')), 0, 12);
    }

    public function touch(): void { $this->rev = null; }

    /** @return list<array<string, mixed>> */
    /**
     * Профиль запросов (Rita/tools/sql-profile.php): при включённом сборе — время и число вызовов по тексту запроса.
     * Мышление не должно зависеть от объёма данных: запрос, проходящий таблицу целиком, виден здесь (D-292r).
     */
    public static ?array $profile = null;

    private function prof(string $sql, float $t0): void
    {
        $k = preg_replace('/\s+/', ' ', $sql);
        self::$profile[$k][0] = (self::$profile[$k][0] ?? 0) + 1;
        self::$profile[$k][1] = (self::$profile[$k][1] ?? 0.0) + (microtime(true) - $t0);
    }

    /** Подготовленные запросы по тексту (D-674m): prepare на каждый вызов заметен, особенно в нативной сборке. */
    private array $stmts = [];
    /** Окно запоминания результатов чтения (memo): ключ — запрос, аргументы и поколения его таблиц. */
    private ?array $memo = null;

    private function stmt(string $sql): PDOStatement
    {
        if (isset($this->stmts[$sql])) return $this->stmts[$sql];
        if (count($this->stmts) > 2000) $this->stmts = [];
        return $this->stmts[$sql] = $this->pdo->prepare($sql);
    }

    /**
     * Запоминать результаты чтения на время $fn (D-674m): полный пересчёт векторов спрашивает одни и те же роды тысячи раз.
     * Запись через exec сдвигает поколение таблицы, и запомненное по ней не используется — результат тот же, что без окна.
     */
    public function memo(callable $fn): mixed
    {
        if ($this->memo !== null) return $fn();
        $this->memo = [];
        try { return $fn(); } finally { $this->memo = null; }
    }

    /** Таблицы запроса (FROM, JOIN) — разбираются один раз на текст запроса. */
    private array $sqlTables = [];
    private array $execKind = [];

    private function memoKey(string $kind, string $sql, array $args): string
    {
        if (!isset($this->sqlTables[$sql])) {
            if (count($this->sqlTables) > 5000) $this->sqlTables = [];
            preg_match_all('/\b(?:FROM|JOIN)\s+[`"]?(\w+)/i', $sql, $m);
            $this->sqlTables[$sql] = array_values(array_unique($m[1]));
        }
        $k = $kind . "\x1f" . $sql . "\x1f";
        foreach ($args as $n => $a) $k .= $n . ':' . gettype($a)[0] . (string)$a . "\x1e";
        foreach ($this->sqlTables[$sql] as $t) $k .= "\x1f" . $this->epoch . ':' . ($this->gens[$t] ?? 0);
        return $k;
    }

    public function rows(string $sql, array $args = []): array
    {
        if ($this->memo !== null) {
            $k = $this->memoKey('r', $sql, $args);
            if (array_key_exists($k, $this->memo)) return $this->memo[$k];
        }
        $t0 = self::$profile !== null ? microtime(true) : 0.0;
        $s = $this->stmt($sql);
        $s->execute($args);
        $r = $s->fetchAll();
        $s->closeCursor();
        if (self::$profile !== null) $this->prof($sql, $t0);
        if ($this->memo !== null) $this->memo[$k] = $r;
        return $r;
    }

    public function row(string $sql, array $args = []): ?array
    {
        $r = $this->rows($sql, $args);
        return $r[0] ?? null;
    }

    public function value(string $sql, array $args = []): mixed
    {
        try {
            if ($this->memo !== null) {
                $k = $this->memoKey('v', $sql, $args);
                if (array_key_exists($k, $this->memo)) return $this->memo[$k];
            }
            $t0 = self::$profile !== null ? microtime(true) : 0.0;
            $s = $this->stmt($sql);
            $s->execute($args);
            $v = $s->fetchColumn();
            $s->closeCursor();
            if (self::$profile !== null) $this->prof($sql, $t0);
            $v = $v === false ? null : $v;
            if ($this->memo !== null) $this->memo[$k] = $v;
            return $v;
        } catch (Throwable) { return null; }
    }

    /** → число затронутых строк */
    /**
     * Поколение таблицы (D-292r): растёт при каждой записи в неё через exec и при развёртывании базы. Кэш данных в процессе
     * (понятия, события мира) действителен, пока поколение то же, — картина мира не перечитывается на каждую реплику.
     */
    private array $gens = [];
    private int $epoch = 0;

    public function tableGen(string $table): string { return $this->epoch . ':' . ($this->gens[$table] ?? 0); }

    public function bumpGen(?string $table = null): void { if ($table === null) $this->epoch++; else $this->gens[$table] = ($this->gens[$table] ?? 0) + 1; }

    public function exec(string $sql, array $args = []): int
    {
        // Вид записи по тексту запроса — один раз на текст (D-674m: пересчёт векторов пишет 130 тыс. строк одним запросом).
        if (count($this->execKind) > 5000) $this->execKind = [];
        $what = $this->execKind[$sql] ??= (preg_match('/^\s*(?:(?:INSERT|REPLACE)\s+(?:OR\s+\w+\s+)?INTO|UPDATE|DELETE\s+FROM)\s+[`"]?(\w+)/i', $sql, $gm) ? $gm[1]
            : (preg_match('/^\s*(?:DROP|ALTER|CREATE)\b/i', $sql) ? '*' : ''));
        if ($what === '*') $this->bumpGen(); elseif ($what !== '') $this->bumpGen($what);
        // Подготовленный запрос — только для записи строк; схема (CREATE, DROP, ALTER) готовится каждый раз.
        $s = $what === '*' ? $this->pdo->prepare($sql) : $this->stmt($sql);
        $s->execute($args);
        $n = $s->rowCount();
        if ($what !== '*') $s->closeCursor();
        if (!$this->exporting && $this->autosyncOn() && $this->writesLearned($sql)) $this->learnedChanged();
        return $n;
    }

    // ---------------------------------------------------------------------------------------------------------
    // Сквозная запись: база (MySQL или SQLite) ⇄ файлы SQL общей памяти (Rita/memory/README.md, D-242p)

    /**
     * Режим автовыгрузки выученного в файл SQL своей машины (Rita/memory/<машина>/): `repo` — каждая запись выученного
     * через RitaMemory::exec попадает и в базу, и в файл; `off` — выключена.
     * RITA_AUTOSYNC=0 — выкл., 1 — вкл. Не задано: вкл., если папка памяти — общая (RITA_MEMORY_DIR не задан) или лежит в
     * Rita/var/ (лаборатория); выкл. для чужих папок вроде временных каталогов тестов — они не должны писать в репозиторий.
     */
    public static function syncMode(): string
    {
        $flag = getenv('RITA_AUTOSYNC');
        if ($flag !== false && $flag !== '') return in_array($flag, ['0', 'off', 'no'], true) ? 'off' : 'repo';
        $dir = getenv('RITA_MEMORY_DIR');
        if ($dir === false || $dir === '') return 'repo';
        $var = realpath(dirname(__DIR__, 2) . '/var');
        $real = realpath($dir) ?: realpath(dirname($dir)) ?: $dir;
        return $var !== false && str_starts_with((string)$real, $var . DIRECTORY_SEPARATOR) ? 'repo' : 'off';
    }

    /** Меняет ли оператор таблицу выученного (список — RitaSync::LAYERS и журнал правок). */
    private function writesLearned(string $sql): bool
    {
        static $tables = null;
        if ($tables === null) {
            require_once __DIR__ . '/RitaSync.php';
            $tables = ['rita_change' => true];
            foreach (RitaSync::LAYERS as $list) foreach ($list as [$t]) $tables[$t] = true;
        }
        if (!preg_match('/^\s*(?:INSERT(?:\s+OR\s+\w+)?\s+INTO|REPLACE\s+INTO|UPDATE|DELETE\s+FROM)\s+`?(\w+)`?/i', $sql, $m)) return false;
        return isset($tables[strtolower($m[1])]);
    }

    /** Выученное изменилось: выгрузить сейчас, если прошло достаточно времени, и в любом случае — при завершении процесса. */
    private function learnedChanged(): void
    {
        $this->dirty = true;
        if (!$this->armed) {
            $this->armed = true;
            register_shutdown_function(fn() => $this->flushLearned(true));
        }
        $every = (float)(getenv('RITA_SYNC_EVERY') ?: 20);
        if (microtime(true) - $this->lastExport >= $every) $this->flushLearned(false);
    }

    /**
     * Выгрузить выученное в файлы SQL своей машины. Долгий процесс (лаборатория, сервер) выгружает не чаще раза в
     * RITA_SYNC_EVERY секунд (по умолчанию 20), короткий — при завершении. Ошибка выгрузки не ломает основную работу.
     */
    public function flushLearned(bool $final = false): bool
    {
        if ($this->chatCopy || !$this->dirty || $this->exporting) return false;
        $this->exporting = true;
        try {
            require_once __DIR__ . '/RitaSync.php';
            // Выгрузка — всегда в общую папку машины Rita/memory/<машина> (общий режим: без повторов чужого, с паспортом).
            // Записанное во время работы — «записала сама» (уровень 0), чтобы в выгрузку ушло с меткой (D-587m).
            require_once __DIR__ . '/RitaTrust.php';
            require_once __DIR__ . '/RitaSync.php';
            RitaTrust::normalize($this->pdo, array_values(array_unique(array_merge(...array_map(static fn($ts) => array_column($ts, 0), array_values(RitaSync::LAYERS))))));
            (new RitaSync($this, self::memoryRoot() . '/' . self::machine(), true))->export();
            $this->dirty = false;
            $this->lastExport = microtime(true);
            return true;
        } catch (Throwable $e) {
            if ($final) fwrite(STDERR, 'Автовыгрузка выученного не удалась: ' . $e->getMessage() . "\n");
            return false;
        } finally { $this->exporting = false; }
    }

    /** Операторы SQL с учётом строк в кавычках: «;» и «--» внутри строки — данные. */
    public static function statements(string $sql): array
    {
        $out = []; $cur = ''; $q = false; $n = strlen($sql);
        for ($i = 0; $i < $n; $i++) {
            $c = $sql[$i];
            if ($q) { $cur .= $c; if ($c === "'") { if (($sql[$i + 1] ?? '') === "'") { $cur .= "'"; $i++; } else $q = false; } continue; }
            if ($c === "'") { $q = true; $cur .= $c; continue; }
            if ($c === '-' && ($sql[$i + 1] ?? '') === '-') { while ($i < $n && $sql[$i] !== "\n") $i++; $cur .= "\n"; continue; }
            if ($c === ';') { if (trim($cur) !== '') $out[] = trim($cur); $cur = ''; continue; }
            $cur .= $c;
        }
        if (trim($cur) !== '') $out[] = trim($cur);
        return $out;
    }
}
