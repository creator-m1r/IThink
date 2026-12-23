<?php
declare(strict_types=1);

/**
 * Согласование живой памяти и SQL-ветки (11-MEMORY): выученное и опыт из MySQL/SQLite выгружаются в
 * Rita/memory/*.sql — канонический вид: строки по первичному ключу, по одному REPLACE INTO на строку. Папку Rita
 * переносят на другую машину целиком; при запуске RitaMemory::deploy разворачивает kb/ и memory/ — знания и опыт
 * те же, без ручного экспорта и импорта. Две выгрузки одной ревизии побайтно равны.
 *
 * Личная память собеседника (rita_personal) в ветку не выгружается.
 */
final class RitaSync
{
    /** Файл → [таблица, условие отбора, порядок]. */
    public const LAYERS = [
        '10-learned-language.sql' => [
            ['rita_lemma_cand', '1 = 1', 'lemma'],
            ['rita_sense', "status <> 'kb' AND NOT (status IN ('given', 'hypothesis') AND source LIKE 'dialog:%')", 'lemma, n'],
        ],
        '20-learned-world.sql' => [
            // Общая память — только перенесённое супервизором (П-246, L-150): статус confirmed ставит только RitaSelf::approve.
            ['rita_concept', "status = 'confirmed'", 'id'],
            ['rita_relation', "status = 'confirmed'", 'subj, rel, obj'],
        ],
        // Временная память машины (П-246, L-150): всё собранное без супервизора — сказанное в разговоре, догадки (В-5,
        // E-69), вычитанное из книг, принятое от учителя. Файл развёртывается только на своей машине
        // (RitaMemory::MACHINE_ONLY), другим машинам не передаётся и в GitHub не уходит (LOCAL_ONLY).
        '25-session.sql' => [
            ['rita_sense', "status IN ('given', 'hypothesis') AND source LIKE 'dialog:%'", 'lemma, n'],
            ['rita_concept', "status NOT IN ('kb', 'confirmed')", 'id'],
            ['rita_relation', "status NOT IN ('kb', 'confirmed')", 'subj, rel, obj'],
            ['rita_essence', "source LIKE 'dialog:%' OR source LIKE 'self:%' OR source LIKE 'teacher:%' OR source LIKE 'alice:%'", 'concept, n'],
            // База знаний из прочитанного (RitaKnow, D-393p): всё разложенное декодером — временная память до супервизора.
            ['rita_know_source', "status <> 'confirmed'", 'id'],
            ['rita_know_entity', "status <> 'confirmed'", 'id'],
            ['rita_know_name', '1 = 1', 'entity, name'],
            ['rita_know_prop', "status <> 'confirmed'", 'entity, attr, value, source'],
            ['rita_know_context', '1 = 1', 'id'],
            ['rita_know_event', "status <> 'confirmed'", 'id'],
            ['rita_know_role', '1 = 1', 'event, role, n'],
            ['rita_know_statement', "status <> 'confirmed'", 'id'],
            ['rita_know_link', "status <> 'confirmed'", 'a, rel, b, source'],
            ['rita_know_sort', '1 = 1', 'item, axis, value, source'],
            ['rita_know_unsorted', '1 = 1', 'source, n, why'],
        ],
        // Понятое из текста (27-UNDERSTANDING): рассказы при понятиях, откуда каждое знание (цитата, схема, источник) и
        // очередь нового на размещение. Личное собеседника (адреса personal:*) остаётся только в живой базе.
        '30-learned-text.sql' => [
            ['rita_essence', "source LIKE 'approved:%'", 'concept, n'],
            ['rita_learn_proof', "addr NOT LIKE 'personal:%'", 'addr, src'],
            ['rita_learn', '1 = 1', 'kind, text'],
            // Понятые конструкции задач: устройство без чисел и имён и алгоритм решения (RitaComprehend, D-250r).
            ['rita_construct', '1 = 1', 'sig'],
            // Организационные модели, выученные из рассказа («в пекарне пекарь замешивает тесто…»).
            ['rita_org_model', "source LIKE 'dialog:%'", 'id'],
            ['rita_org_applies', "source LIKE 'dialog:%'", 'model, genus'],
            ['rita_org_role', "source LIKE 'dialog:%'", 'model, role'],
            ['rita_org_step', "source LIKE 'dialog:%'", 'model, n'],
            ['rita_org_report', "source LIKE 'dialog:%'", 'model, role'],
            ['rita_org_link', "source LIKE 'dialog:%'", 'model, sub, dir, ord'],
            ['rita_together', "source LIKE 'dialog:%'", 'id'],
            ['rita_event', "source LIKE 'dialog:%'", 'id'],
            ['rita_causal', "source LIKE 'dialog:%'", 'cause, effect'],
            ['rita_together_part', "source LIKE 'dialog:%'", 'scene, concept'],
            ['rita_together_act', "source LIKE 'dialog:%'", 'scene, ord'],
        ],
        // Самообучение (RitaSelfLearn, 43-SELF-LEARNING): правила, выведенные Ритой из книг, знания, разобранные ими, и
        // журнал прогонов — чтобы следующая машина продолжала с того же места, а не учила Риту заново.
        '60-self-learn.sql' => [
            ['rita_learn_rule', '1 = 1', 'id'],
            ['rita_learn_knowledge', '1 = 1', 'id'],
            ['rita_learn_run', '1 = 1', 'id'],
        ],
        '50-experience.sql' => [
            // Опыт вне назначения (scope out, harm) остаётся только в живой базе: человек просматривает и чистит.
            ['rita_episode', "scope = 'in'", 'session, turn'],
        ],
    ];

    /** Файлы, которые остаются на машине и в GitHub не уходят: разговоры людей и временная память (Rita/memory/.gitignore). */
    public const LOCAL_ONLY = ['25-session.sql', '50-experience.sql'];

    /** Общий режим: папка этой машины внутри Rita/memory, рядом — папки других машин (обмен через GitHub). */
    private bool $shared = false;

    /** @param ?bool $shared явно: папка — машины внутри общей памяти (автовыгрузка RitaMemory, D-242p); null — по среде */
    public function __construct(private RitaMemory $mem, private ?string $dir = null, ?bool $shared = null)
    {
        if ($this->dir === null && !getenv('RITA_MEMORY_DIR')) {
            $this->dir = RitaMemory::memoryRoot() . '/' . RitaMemory::machine();
            $this->shared = true;
        }
        if ($shared !== null) $this->shared = $shared;
        $this->dir ??= (getenv('RITA_MEMORY_DIR') ?: dirname(__DIR__, 2) . '/memory');
    }

    public function dir(): string { return $this->dir; }

    /**
     * Выгрузить слои. → { files: {имя: строк}, revision, machine? }
     *
     * В общем режиме (Rita/memory/<машина>, Rita/memory/README.md) строка, которая слово в слово уже есть в папке
     * другой машины, не выгружается: знание, полученное от другой машины, к ней и относится. Рядом с файлами —
     * MANIFEST.json: машина, ревизия, строки и sha256 каждого файла; времени в нём нет, поэтому без новых знаний он
     * не меняется.
     */
    public function export(): array
    {
        // Чат с людьми без обучения (D-611m): выученное в разговоре не выгружается.
        if ($this->mem->isChatCopy()) return ['files' => [], 'revision' => $this->mem->revision(), 'chat_copy' => true];
        if (!is_dir($this->dir)) mkdir($this->dir, 0775, true);
        $others = $this->shared ? $this->othersLines() : [];
        $out = [];
        foreach (self::LAYERS as $file => $tables) {
            $sql = "-- Рита: выгрузка живой памяти (RitaSync). Не править вручную: правка — в базе, затем выгрузка.\n";
            $count = 0;
            foreach ($tables as [$table, $where, $order]) {
                $rows = $this->mem->rows("SELECT * FROM {$table} WHERE {$where} ORDER BY {$order}");
                $lines = [];
                foreach ($rows as $r) {
                    // Знак и общность связи пишутся в выгрузку, только когда отличаются от умолчания: выгрузки машин
                    // со старой и новой схемой остаются побайтно равными (D-391p).
                    if ($table === 'rita_relation') foreach (['polarity' => '+', 'quant' => '', 'cond' => '', 'basis' => ''] as $col => $def) if (array_key_exists($col, $r) && (string)$r[$col] === $def) unset($r[$col]);
                    $cols = implode(', ', array_keys($r));
                    $vals = implode(', ', array_map([self::class, 'lit'], array_values($r)));
                    $line = "REPLACE INTO {$table} ({$cols}) VALUES ({$vals});";
                    if (!isset($others[$line])) $lines[] = $line;
                }
                $sql .= "\n-- {$table}: " . count($lines) . "\n" . ($lines ? implode("\n", $lines) . "\n" : '');
                $count += count($lines);
            }
            $this->write($file, $sql);
            $out[$file] = $count;
        }
        // Правки режима редактирования (RitaCell): журнал и действующие UPDATE ложатся поверх kb/ при каждом развёртывании.
        if ($this->hasChanges()) {
            require_once __DIR__ . '/../core/RitaCell.php';
            $kept = [];
            $n = 0;
            foreach (explode("\n", (new RitaCell($this->mem))->exportSql()) as $line) {
                $statement = preg_replace('/;\s+--.*$/', ';', $line);
                if ((str_starts_with($line, 'REPLACE INTO ') || str_starts_with($line, 'UPDATE ')) && isset($others[$statement])) continue;
                if (str_starts_with($line, 'REPLACE INTO ') || str_starts_with($line, 'UPDATE ')) $n++;
                $kept[] = $line;
            }
            $this->write('40-edits.sql', implode("\n", $kept));
            $out['40-edits.sql'] = $n;
        }
        $r = ['files' => $out, 'revision' => $this->mem->revision()];
        if ($this->shared) {
            $r['machine'] = basename($this->dir);
            $this->manifest($out, $r['revision']);
        }
        return $r;
    }

    private function write(string $file, string $sql): void
    {
        $path = $this->dir . '/' . $file;
        if (!is_file($path) || file_get_contents($path) !== $sql) file_put_contents($path, $sql);
    }

    /** Строки выгрузок других машин (REPLACE INTO и UPDATE, без примечаний) — чтобы не выгружать полученное от них. */
    private function othersLines(): array
    {
        $set = [];
        foreach (glob(dirname($this->dir) . '/*', GLOB_ONLYDIR) ?: [] as $d) {
            if (realpath($d) === realpath($this->dir)) continue;
            foreach (glob($d . '/*.sql') ?: [] as $f) {
                foreach (file($f, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
                    if (str_starts_with($line, 'REPLACE INTO ') || str_starts_with($line, 'UPDATE ')) $set[(string)preg_replace('/;\s+--.*$/', ';', $line)] = true;
                }
            }
        }
        return $set;
    }

    /** Паспорт папки машины: что в ней и сколько; experience — только локально (Rita/memory/.gitignore). */
    private function manifest(array $counts, string $revision): void
    {
        $files = [];
        foreach ($counts as $file => $rows) {
            if (in_array($file, self::LOCAL_ONLY, true)) continue;
            $path = $this->dir . '/' . $file;
            if (is_file($path)) $files[$file] = ['rows' => $rows, 'sha256' => hash_file('sha256', $path)];
        }
        ksort($files);
        $json = json_encode(['format' => 'rita-memory/1', 'machine' => basename($this->dir), 'revision' => $revision, 'files' => $files],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n";
        $this->write('MANIFEST.json', $json);
    }

    private function hasChanges(): bool
    {
        try { return (int)$this->mem->value('SELECT COUNT(*) FROM rita_change') > 0; } catch (PDOException) { return false; }
    }

    private static function lit(mixed $v): string
    {
        if ($v === null) return 'NULL';
        if (is_int($v) || (is_string($v) && preg_match('/^-?\d{1,18}$/', $v))) return (string)$v;
        return "'" . str_replace("'", "''", (string)$v) . "'";
    }
}
