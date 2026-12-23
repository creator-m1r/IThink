<?php
declare(strict_types=1);

/**
 * Вектор сущности (Rita/docs/51-ENTITY-MODEL.md, этапы 4–5, D-273r) — аналог эмбеддинга LLM: разреженный набор
 * названных осей (rita_vector_axis): роды, классы, рамка смысла по ролям, связи, слой знания. Индекс rita_vector — вывод
 * кода из строк памяти, пересчитывается, когда меняется память.
 * Сходство: по каждой оси — доля общих значений, взвешенных значимостью (IDF: log(N / df); значение у большей доли понятий,
 * чем df_max, не различает и не участвует), затем взвешенное среднее по осям, где значения есть хоть у одного:
 *   sim(a, b) = Σ_ось w · J_idf(a, b) / Σ_ось w.
 */
final class RitaVector
{
    private array $axes = [];
    private array $method = [];
    private ?RitaCross $cross = null;
    private ?RitaAspect $aspect = null;

    public function __construct(private RitaMemory $mem, private RitaWorld $world)
    {
        $this->axes = $this->mem->rows('SELECT * FROM rita_vector_axis ORDER BY n');
        $this->method = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'vector.method' AND version = 1"), 'dir', 'key_name');
    }

    /** Вектор понятия: ось → значения (собирается из строк памяти). */
    public function vector(string $c): array
    {
        $this->cross ??= new RitaCross($this->mem, $this->world);
        $v = [];
        foreach ($this->axes as $a) {
            $vals = match ((string)$a['kind']) {
                'genus' => $this->world->genera($c),
                'class' => [$this->cross->classOf($c, (int)$a['arg'])],
                'frame' => (function () use ($a, $c) { [$role, $lvl] = array_pad(explode(':', (string)$a['arg']), 2, '1'); return $this->cross->frameValues($c, $role, (int)$lvl); })(),
                'rel' => array_column($this->world->relations($c, (string)$a['arg']), 'obj'),
                'layer' => [$this->cross->layer($c)],
                'aspect' => array_keys(($this->aspect ??= new RitaAspect($this->mem, $this->world))->of($c)),
                default => [],
            };
            $vals = array_values(array_unique(array_filter(array_map('strval', $vals), fn($x) => $x !== '' && $x !== $c)));
            if ($vals !== []) $v[(string)$a['id']] = $vals;
        }
        return $v;
    }

    /**
     * Пересчитать индекс, если изменилась память (D-292r: время не растёт с объёмом картины мира). Общая часть (оси, правила
     * сторон и классов, сама база знаний) изменилась — полный пересчёт; иначе — только понятия с новой подписью (имя, связи,
     * рамки, области, стороны; подпись считает SQL) и их виды (род наследуется вниз). Выученный в разговоре факт пересчитывает
     * вектор одного понятия, а не всех. → true, если что-то пересчитано
     */
    private static array $checked = [];
    private static array $mem2idx = [];

    public function ensure(): bool
    {
        // В этом процессе таблицы, из которых собран вектор, не менялись с прошлой проверки — индекс верен.
        $stamp = implode('|', array_map(fn($x) => $this->mem->tableGen($x), ['rita_concept', 'rita_relation', 'rita_cross_frame', 'rita_domain_member', 'rita_aspect', 'rita_vector_axis', 'rita_vector', 'rita_meta']));
        $key = spl_object_id($this->mem);
        if ((self::$checked[$key][0] ?? null) === $stamp && (self::$checked[$key][1] ?? null) === $this->mem && (int)$this->mem->value('SELECT COUNT(*) FROM rita_vector_sig') > 0) return false;
        // Между процессами (D-673m): триггеры на колонках подписи отмечают запись в исходные таблицы (vector:dirty) любым
        // путём — exec, прямой pdo, развёртывание, другой процесс. Отметки нет, общая часть та же — подписи те же, и
        // запрос подписей по всем понятиям не нужен.
        if ($this->clean()) {
            self::$checked[$key] = [$stamp, $this->mem];
            return false;
        }
        // Пересчёт спрашивает одни и те же роды, правила и сути для тысяч понятий — чтения запоминаются на время пересчёта.
        $r = $this->mem->memo(fn() => $this->ensureNow());
        $this->markClean();
        if (count(self::$checked) > 4) self::$checked = [];
        self::$checked[$key] = [implode('|', array_map(fn($x) => $this->mem->tableGen($x), ['rita_concept', 'rita_relation', 'rita_cross_frame', 'rita_domain_member', 'rita_aspect', 'rita_vector_axis', 'rita_vector', 'rita_meta'])), $this->mem];
        return $r;
    }

    /** Колонки подписи понятия (ensureNow): их изменение, вставка или удаление строки — повод пересчитать. */
    private const DIRTY_ON = ['rita_concept' => 'class, head, mods, tail', 'rita_relation' => 'subj, rel, obj, status',
        'rita_cross_frame' => 'concept, role, value', 'rita_domain_member' => 'domain, concept', 'rita_aspect' => 'concept'];

    private function globalSig(): string
    {
        return implode('|', array_map(fn($q) => (string)$this->mem->value($q), ["SELECT v FROM rita_meta WHERE k = 'brain_kb_hash'", 'SELECT COUNT(*) FROM rita_vector_axis',
            'SELECT COUNT(*) FROM rita_aspect_rule WHERE on_ = 1', 'SELECT COUNT(*) FROM rita_cross_class', 'SELECT COUNT(*) FROM rita_cross_rule']));
    }

    /** Индекс верен без пересчёта: триггеры на месте, отметки записи нет, общая часть не менялась, подписи есть. */
    private function clean(): bool
    {
        try {
            if ($this->mem->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') return false;
            if ((int)$this->mem->value("SELECT COUNT(*) FROM sqlite_master WHERE type = 'trigger' AND name LIKE 'rita_vector_dirty_%'") !== count(self::DIRTY_ON) * 3) return false;
            if ($this->mem->value("SELECT v FROM rita_meta WHERE k = 'vector:dirty'") !== null) return false;
            if ((int)$this->mem->value('SELECT COUNT(*) FROM rita_vector_sig') === 0) return false;
            return $this->mem->value("SELECT v FROM rita_meta WHERE k = 'vector:global'") === $this->globalSig();
        } catch (Throwable) { return false; }
    }

    /** После проверки: поставить недостающие триггеры и снять отметку записи (через pdo — поколения таблиц не сдвигаются). */
    private function markClean(): void
    {
        try {
            $pdo = $this->mem->pdo;
            if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') return;
            $mark = "INSERT OR REPLACE INTO rita_meta (k, v) VALUES ('vector:dirty', '1');";
            $when = "WHEN NOT EXISTS (SELECT 1 FROM rita_meta WHERE k = 'vector:dirty')";   // пишется только первая запись
            foreach (self::DIRTY_ON as $t => $cols) {
                $short = substr($t, 5);
                $pdo->exec("CREATE TRIGGER IF NOT EXISTS rita_vector_dirty_{$short}_i AFTER INSERT ON {$t} {$when} BEGIN {$mark} END");
                $pdo->exec("CREATE TRIGGER IF NOT EXISTS rita_vector_dirty_{$short}_d AFTER DELETE ON {$t} {$when} BEGIN {$mark} END");
                $pdo->exec("CREATE TRIGGER IF NOT EXISTS rita_vector_dirty_{$short}_u AFTER UPDATE OF {$cols} ON {$t} {$when} BEGIN {$mark} END");
            }
            $pdo->exec("DELETE FROM rita_meta WHERE k = 'vector:dirty'");
        } catch (Throwable) {}
    }

    private function ensureNow(): bool
    {
        $global = $this->globalSig();
        $full = $this->mem->value("SELECT v FROM rita_meta WHERE k = 'vector:global'") !== $global || (int)$this->mem->value('SELECT COUNT(*) FROM rita_vector') === 0;
        $sigs = [];
        foreach ($this->mem->rows("SELECT c.id, IFNULL(c.class, '') || '|' || IFNULL(c.head, '') || '|' || IFNULL(c.mods, '') || '|' || IFNULL(c.tail, '') || '|' ||
                (SELECT COUNT(*) || ':' || TOTAL(LENGTH(r.rel) + LENGTH(r.obj) + LENGTH(r.status)) FROM rita_relation r WHERE r.subj = c.id) || '|' ||
                (SELECT COUNT(*) || ':' || TOTAL(LENGTH(f.role) + LENGTH(f.value)) FROM rita_cross_frame f WHERE f.concept = c.id) || '|' ||
                (SELECT COUNT(*) || ':' || TOTAL(LENGTH(d.domain)) FROM rita_domain_member d WHERE d.concept = c.id) || '|' ||
                (SELECT COUNT(*) FROM rita_aspect a WHERE a.concept = c.id) AS sig
            FROM rita_concept c WHERE c.id LIKE 'obj:%'") as $r) $sigs[(string)$r['id']] = substr(md5((string)$r['sig']), 0, 16);
        $old = $full ? [] : array_column($this->mem->rows('SELECT concept, sig FROM rita_vector_sig'), 'sig', 'concept');
        $changed = $full ? array_keys($sigs) : array_keys(array_diff_assoc($sigs, $old));
        $gone = $full ? [] : array_keys(array_diff_key($old, $sigs));
        if ($changed === [] && $gone === []) return false;
        // Виды изменившихся: их роды, рамки и наследуемые связи идут сверху.
        if (!$full && $changed !== []) {
            $down = [];
            foreach ($this->mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'is_a'") as $r) $down[(string)$r['obj']][] = (string)$r['subj'];
            $queue = $changed; $seen = array_flip($changed);
            while ($queue !== [] && count($seen) < 20000) { $x = array_pop($queue); foreach ($down[$x] ?? [] as $s) if (!isset($seen[$s])) { $seen[$s] = true; $queue[] = $s; } }
            $changed = array_values(array_filter(array_keys($seen), fn($c) => isset($sigs[$c])));
        }
        $pdo = $this->mem->pdo;
        $own = !$pdo->inTransaction();
        if ($own) $pdo->beginTransaction();
        try {
            if ($full) { $this->mem->exec('DELETE FROM rita_vector'); $this->mem->exec('DELETE FROM rita_vector_sig'); }
            foreach (array_merge($gone, $full ? [] : $changed) as $c) $this->mem->exec('DELETE FROM rita_vector WHERE concept = ?', [$c]);
            foreach ($gone as $c) $this->mem->exec('DELETE FROM rita_vector_sig WHERE concept = ?', [$c]);
            foreach ($changed as $c) {
                foreach ($this->vector((string)$c) as $axis => $vals) foreach ($vals as $val) $this->mem->exec('REPLACE INTO rita_vector (concept, axis, value) VALUES (?,?,?)', [$c, $axis, mb_substr($val, 0, 60)]);
                $this->mem->exec('REPLACE INTO rita_vector_sig (concept, sig) VALUES (?, ?)', [$c, $sigs[$c]]);
            }
            $this->mem->exec('REPLACE INTO rita_meta (k, v) VALUES (?, ?)', ['vector:global', $global]);
            if ($own) $pdo->commit();
        } catch (Throwable $e) { if ($own && $pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        $this->byConcept = null;
        return true;
    }

    /** Индекс в памяти: понятие → ось → значения, ось → значение → понятия (читается один раз). */
    private ?array $byConcept = null;
    private array $byValue = [];

    /** Веса осей можно подставить (обучение весов, этап 11). */
    public function setWeights(array $w): void { foreach ($this->axes as &$a) if (isset($w[$a['id']])) $a['weight'] = (float)$w[$a['id']]; unset($a); }

    public function weights(): array { return array_column($this->axes, 'weight', 'id'); }

    private function index(): void
    {
        if ($this->byConcept !== null) return;
        $this->ensure();
        // Индекс в памяти — общий для процесса, пока таблица векторов не менялась (D-292r).
        $key = spl_object_id($this->mem);
        $stamp = $this->mem->tableGen('rita_vector') . '|' . (string)$this->mem->value('SELECT COUNT(*) FROM rita_vector');
        $hit = self::$mem2idx[$key] ?? null;
        if ($hit !== null && $hit[0] === $stamp && $hit[1] === $this->mem) { [, , $this->byConcept, $this->byValue] = $hit; return; }
        $this->byConcept = []; $this->byValue = [];
        foreach ($this->mem->rows('SELECT concept, axis, value FROM rita_vector') as $r) {
            $this->byConcept[$r['concept']][$r['axis']][] = (string)$r['value'];
            $this->byValue[$r['axis']][$r['value']][] = (string)$r['concept'];
        }
        if (count(self::$mem2idx) > 4) self::$mem2idx = [];
        self::$mem2idx[$key] = [$stamp, $this->mem, $this->byConcept, $this->byValue];
    }

    /** Сходство двух понятий (0…1) — та же мера, что в similar (Т5: внимание к понятиям реплики). */
    public function sim(string $a, string $b): float
    {
        if ($a === $b) return 1.0;
        // Индекс уже в памяти (similar) — из него; иначе точечно (D-673m): два вектора и частоты их значений, а не все
        // 130 тыс. строк на каждый процесс. Порядок значений — по rowid, как при полной загрузке: суммы те же до бита.
        $lazy = $this->byConcept === null;
        if ($lazy) $this->lazyPrepare();
        $n = $lazy ? $this->lazyN : max(1, count($this->byConcept));
        $dfMax = (float)($this->method['df_max'] ?? 0.2);
        $x = $lazy ? $this->lazyVector($a) : ($this->byConcept[$a] ?? []);
        $y = $lazy ? $this->lazyVector($b) : ($this->byConcept[$b] ?? []);
        if ($x === [] || $y === []) return 0.0;
        $w = array_column($this->axes, 'weight', 'id');
        $num = 0.0; $den = 0.0;
        foreach (array_keys($x + $y) as $axis) {
            $p = $x[$axis] ?? []; $q = $y[$axis] ?? [];
            $u = 0.0; $i = 0.0;
            foreach (array_unique(array_merge($p, $q)) as $val) {
                $d = $lazy ? $this->lazyDf((string)$axis, (string)$val) : count($this->byValue[$axis][$val] ?? []);
                $idf = $d === 0 || $d / $n > $dfMax ? 0.0 : log($n / $d);
                $u += $idf;
                if ($idf > 0 && in_array($val, $p, true) && in_array($val, $q, true)) $i += $idf;
            }
            if ($u <= 0) continue;
            $num += (float)($w[$axis] ?? 1) * ($i / $u);
            $den += (float)($w[$axis] ?? 1);
        }
        return $den > 0 ? $num / $den : 0.0;
    }

    /** Ленивый путь sim: индекс актуален (ensure), число понятий — один запрос; кэши — общие для процесса по поколению таблицы. */
    private int $lazyN = 1;
    private static array $lazy = [];

    private function lazyPrepare(): void
    {
        $this->ensure();
        $key = spl_object_id($this->mem);
        $stamp = $this->mem->tableGen('rita_vector');
        if ((self::$lazy[$key]['stamp'] ?? null) !== $stamp || (self::$lazy[$key]['mem'] ?? null) !== $this->mem) {
            if (count(self::$lazy) > 4) self::$lazy = [];
            self::$lazy[$key] = ['stamp' => $stamp, 'mem' => $this->mem, 'n' => max(1, (int)$this->mem->value('SELECT COUNT(DISTINCT concept) FROM rita_vector')), 'vec' => [], 'df' => []];
        }
        $this->lazyN = self::$lazy[$key]['n'];
    }

    private function lazyVector(string $c): array
    {
        $key = spl_object_id($this->mem);
        if (!isset(self::$lazy[$key]['vec'][$c])) {
            $v = [];
            foreach ($this->mem->rows('SELECT axis, value FROM rita_vector WHERE concept = ? ORDER BY rowid', [$c]) as $r) $v[$r['axis']][] = (string)$r['value'];
            self::$lazy[$key]['vec'][$c] = $v;
        }
        return self::$lazy[$key]['vec'][$c];
    }

    private function lazyDf(string $axis, string $val): int
    {
        $key = spl_object_id($this->mem);
        $k = $axis . "\x1f" . $val;
        return self::$lazy[$key]['df'][$k] ??= (int)$this->mem->value('SELECT COUNT(*) FROM rita_vector WHERE axis = ? AND value = ?', [$axis, $val]);
    }

    /** Самые похожие понятия; $skipAxes — оси, которые не смотреть (скрытая роль, RitaMask). → [{concept, sim, axes}] */
    public function similar(string $c, int $top = 0, array $skipAxes = []): array
    {
        $this->index();
        $top = $top > 0 ? $top : (int)($this->method['top'] ?? 10);
        $n = max(1, count($this->byConcept));
        $dfMax = (float)($this->method['df_max'] ?? 0.2);
        $skip = array_flip($skipAxes);
        $mine = array_diff_key($this->byConcept[$c] ?? [], $skip);
        if ($mine === []) return [];
        $idf = function (string $axis, string $val) use ($n, $dfMax): float {
            $d = count($this->byValue[$axis][$val] ?? []);
            return $d === 0 || $d / $n > $dfMax ? 0.0 : log($n / $d);
        };
        $cand = [];
        foreach ($mine as $axis => $vals) foreach ($vals as $val) if ($idf($axis, $val) > 0) foreach ($this->byValue[$axis][$val] as $o) if ($o !== $c) $cand[$o] = true;
        $w = array_column($this->axes, 'weight', 'id');
        $out = [];
        foreach (array_keys($cand) as $o) {
            $theirs = array_diff_key($this->byConcept[$o] ?? [], $skip);
            $num = 0.0; $den = 0.0; $shared = [];
            foreach (array_keys($mine + $theirs) as $axis) {
                $a = $mine[$axis] ?? []; $b = $theirs[$axis] ?? [];
                $u = 0.0; $i = 0.0;
                foreach (array_unique(array_merge($a, $b)) as $val) {
                    $x = $idf((string)$axis, (string)$val);
                    $u += $x;
                    if ($x > 0 && in_array($val, $a, true) && in_array($val, $b, true)) { $i += $x; $shared[$axis][] = $val; }
                }
                if ($u <= 0) continue;
                $num += (float)($w[$axis] ?? 1) * ($i / $u);
                $den += (float)($w[$axis] ?? 1);
            }
            if ($den > 0 && $num > 0) $out[] = ['concept' => (string)$o, 'sim' => round($num / $den, 4), 'axes' => $shared];
        }
        usort($out, fn($x, $y) => [$y['sim'], $x['concept']] <=> [$x['sim'], $y['concept']]);
        return array_slice($out, 0, $top);
    }
}
