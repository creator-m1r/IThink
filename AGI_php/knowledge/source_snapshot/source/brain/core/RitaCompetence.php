<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';

/**
 * Компетенции (Rita/docs/48-COMPETENCES.md, D-267v): профессиональный навык — своя область памяти, свои алгоритмы и
 * структуры данных. Реестр — таблица rita_competence общей SQL-ветки; данные навыка — Rita/brain/competences/<навык>/kb/*.sql,
 * разворачиваются отдельно (deploy) и только в таблицы своей области (префиксы area): картина программирования не
 * смешивается с картиной мира и с картиной проектирования оборудования.
 */
final class RitaCompetence
{
    private static array $ready = [];

    /** Строка реестра с областью навыка. Реестра нет (память без общей ветки) — разворачивается файл реестра. */
    public static function get(RitaMemory $mem, string $id): array
    {
        self::registry($mem);
        return $mem->row('SELECT c.*, a.area, a.dir, a.words, a.reuse FROM rita_competence c JOIN rita_competence_area a ON a.id = c.id WHERE c.id = ?', [$id])
            ?? throw new InvalidArgumentException("Нет компетенции {$id}");
    }

    /** Все компетенции: id, название, статус, область, папка. */
    public static function all(RitaMemory $mem): array
    {
        self::registry($mem);
        return $mem->rows('SELECT c.id, c.title_ru, c.status, a.area, a.dir FROM rita_competence c LEFT JOIN rita_competence_area a ON a.id = c.id ORDER BY c.id');
    }

    /**
     * К каким навыкам относится просьба: по основам слов (words) — число совпавших основ; только активные навыки.
     * → list<{id, score}>, лучшие сначала.
     */
    public static function route(RitaMemory $mem, string $text): array
    {
        self::registry($mem);
        $low = mb_strtolower($text);
        $out = [];
        foreach ($mem->rows("SELECT c.id, a.words FROM rita_competence c JOIN rita_competence_area a ON a.id = c.id WHERE c.status = 'active'") as $c) {
            $n = 0;
            foreach (preg_split('/\s+/u', trim((string)$c['words'])) ?: [] as $w) if ($w !== '' && str_contains($low, $w)) $n++;
            if ($n > 0) $out[] = ['id' => $c['id'], 'score' => $n];
        }
        usort($out, static fn($a, $b) => $b['score'] <=> $a['score']);
        return $out;
    }

    /**
     * Развернуть область навыка: наследие (reuse) и kb/*.sql навыка, по хешу каждого файла (ключи comp:<id>:<файл>).
     * Таблица чужой области в файле навыка — ошибка: области не смешиваются. → { loaded, files, statements }
     */
    public static function deploy(RitaMemory $mem, string $id, bool $force = false): array
    {
        if (!$force && isset(self::$ready[spl_object_id($mem) . $id])) return ['loaded' => false, 'files' => 0, 'statements' => 0];
        $c = self::get($mem, $id);
        $root = dirname(__DIR__, 3);
        $files = [];
        foreach (preg_split('/\s+/', trim((string)($c['reuse'] ?? ''))) ?: [] as $f) if ($f !== '') $files[] = $root . '/' . $f;
        $own = glob($root . '/' . $c['dir'] . '/kb/*.sql') ?: [];
        sort($own);
        $files = array_merge($files, $own);
        $prefixes = array_values(array_filter(array_map('trim', explode(',', (string)$c['area']))));
        $mem->exec('CREATE TABLE IF NOT EXISTS rita_meta (k VARCHAR(40) PRIMARY KEY, v TEXT NOT NULL)');
        $n = 0; $loaded = 0; $changed = false;
        $mem->pdo->beginTransaction();
        try {
            foreach ($files as $path) {
                if (!is_file($path)) throw new RuntimeException("Компетенция {$id}: нет файла {$path}");
                $hash = sha1_file($path);
                $key = 'comp:' . substr(sha1($id . ':' . substr($path, strlen($root) + 1)), 0, 30);
                // Изменился файл — исполняются он и все файлы после него: поздний файл уточняет строки раннего.
                if (!$force && !$changed && $mem->value('SELECT v FROM rita_meta WHERE k = ?', [$key]) === $hash) continue;
                $changed = true;
                $sql = (string)file_get_contents($path);
                foreach (self::foreignTables($sql, $prefixes) as $t) throw new RuntimeException("Компетенция {$id}: таблица {$t} вне области {$c['area']} ({$path})");
                foreach (RitaMemory::statements($sql) as $st) { $mem->pdo->exec($st); $n++; }
                $mem->exec('REPLACE INTO rita_meta (k, v) VALUES (?, ?)', [$key, $hash]);
                $loaded++;
            }
            $mem->pdo->commit();
        } catch (Throwable $e) {
            $mem->pdo->rollBack();
            throw $e;
        }
        self::$ready[spl_object_id($mem) . $id] = true;
        return ['loaded' => $loaded > 0, 'files' => $loaded, 'statements' => $n];
    }

    /** Таблицы, которых касается SQL навыка, но которые не начинаются с префиксов его области. */
    public static function foreignTables(string $sql, array $prefixes): array
    {
        $m = [1 => []]; $bad = [];
        foreach (RitaMemory::statements($sql) as $st) {
            if (preg_match('/^(?:CREATE\s+TABLE(?:\s+IF\s+NOT\s+EXISTS)?|CREATE\s+(?:UNIQUE\s+)?INDEX\s+(?:IF\s+NOT\s+EXISTS\s+)?\w+\s+ON|REPLACE\s+INTO|INSERT\s+(?:OR\s+\w+\s+)?INTO|UPDATE|DELETE\s+FROM|DROP\s+TABLE(?:\s+IF\s+EXISTS)?)\s+([a-z_0-9]+)/i', $st, $x)) $m[1][] = $x[1];
            elseif (preg_match('/^(?:ALTER\s+TABLE)\s+([a-z_0-9]+)/i', $st, $x)) $m[1][] = $x[1];
        }
        foreach (array_unique($m[1]) as $t) {
            $ok = false;
            foreach ($prefixes as $p) if (str_starts_with(strtolower($t), $p)) $ok = true;
            if (!$ok) $bad[] = $t;
        }
        return $bad;
    }

    private static function registry(RitaMemory $mem): void
    {
        try {
            if ((int)$mem->value('SELECT COUNT(*) FROM rita_competence_area') > 0) return;
        } catch (PDOException) {
            // таблицы реестра ещё нет — та же база MySQL или SQLite без общей ветки
        }
        foreach (RitaMemory::statements((string)file_get_contents(dirname(__DIR__, 2) . '/kb/99-brain-competence.sql')) as $st) $mem->pdo->exec($st);
    }
}
