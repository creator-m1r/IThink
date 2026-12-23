<?php
declare(strict_types=1);

/**
 * Доступ модуля гипотез к общей картине мира — только чтение (Rita/docs/68-HYPOTHESIS-MODULE.md, раздел 9, слово владельца
 * 05.11.2026: «модуль не должен иметь возможность менять структуру весов, убеждений, связей основной системы»).
 *
 * Две защиты, обе проверяются тестом rita-hypothesis:
 *   1) отдельное соединение SQLite с флагом SQLITE_OPEN_READONLY — запись невозможна на уровне драйвера;
 *      (база в памяти или DSN без файла — тогда остаётся только вторая защита, и это видно в mode());
 *   2) фильтр запросов: проходят только SELECT / WITH / PRAGMA table_info; любой другой — исключение.
 * Модуль получает этот объект вместо RitaMemory и не видит ни exec, ни pdo.
 */
final class RitaHypRead
{
    private PDO $pdo;
    private string $mode;
    private ?array $graph = null;

    public function __construct(RitaMemory $mem, ?string $sqlitePath = null)
    {
        if ($sqlitePath !== null && $sqlitePath !== ':memory:' && is_file($sqlitePath)) {
            $this->pdo = new PDO('sqlite:' . $sqlitePath, null, null, [(class_exists('Pdo\\Sqlite') ? constant('Pdo\\Sqlite::ATTR_OPEN_FLAGS') : constant('PDO::SQLITE_ATTR_OPEN_FLAGS')) => (class_exists('Pdo\\Sqlite') ? constant('Pdo\\Sqlite::OPEN_READONLY') : constant('PDO::SQLITE_OPEN_READONLY'))]);
            $this->mode = 'driver_readonly+filter';
        } else {
            $this->pdo = $mem->pdo;
            $this->mode = 'filter';
        }
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    public function mode(): string { return $this->mode; }

    public function rows(string $sql, array $args = []): array
    {
        if (!preg_match('/^\s*(SELECT|WITH|PRAGMA\s+table_info)\b/i', $sql) || preg_match('/;\s*\S/', $sql))
            throw new RuntimeException('hypothesis.read_only: ' . substr($sql, 0, 60));
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $s->fetchAll();
    }

    public function value(string $sql, array $args = []): mixed
    {
        $r = $this->rows($sql, $args);
        return $r === [] ? null : array_values($r[0])[0];
    }

    /**
     * Граф связей картины мира в памяти процесса (только чтение, строки kb/confirmed): out[s][rel][] = o, in[o][rel][] = s.
     * Из него модуль делает срез-копию сеанса; сам граф не меняется.
     */
    public function graph(): array
    {
        if ($this->graph !== null) return $this->graph;
        $out = []; $in = []; $n = 0;
        foreach ($this->rows("SELECT subj, rel, obj FROM rita_relation WHERE status IN ('kb', 'confirmed') ORDER BY subj, rel, obj") as $r) {
            $out[$r['subj']][$r['rel']][] = $r['obj'];
            $in[$r['obj']][$r['rel']][] = $r['subj'];
            $n++;
        }
        return $this->graph = ['out' => $out, 'in' => $in, 'edges' => $n];
    }

    /** Открытые сомнения на связи «s rel o» (поле subject базы сомнений) — для проверки противоречия. */
    public function doubtedEdges(): array
    {
        $set = [];
        try {
            foreach ($this->rows("SELECT subject FROM rita_doubt WHERE status <> 'decided'") as $r)
                if (preg_match('/^(\S+:\S+)\s+(\w+)\s+(\S+:\S+)/u', (string)$r['subject'], $m)) $set["{$m[1]}|{$m[2]}|{$m[3]}"] = true;
        } catch (Throwable) {}
        return $set;
    }
}
