<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';

/**
 * Рита сама строит алгоритм из блоков (Rita/docs/47-GAMES.md, D-266t).
 *
 * Не веса и не токены: алгоритм — упорядоченный список правил «если <блоки-условия> → <блок-действие>», в конце —
 * «иначе». Блоки-условия Рита собирает сама из величин среды по библиотеке блоков (сравнить две величины одной меры,
 * знак величины, равенство названия), отбрасывает блоки, которые ничего не различают, выдвигает правила из опыта,
 * проверяет каждое парным испытанием и принимает, обобщает или убирает. Руководитель пишет только методику —
 * как перебирать варианты и как проверять (METHOD), — а не правила игры; правила, заданные руками, хранятся
 * отдельно (origin = hand) и считаются в мере раздельно.
 *
 * Среда подключается переходником RitaEnv: величины, действия, шаг, исход. Тот же сборщик учит теннис, а дальше —
 * любые системы, где есть наблюдение, действие и результат.
 */
interface RitaEnv
{
    public function name(): string;
    public function title(): string;
    /** @return list<string> блоки-действия */
    public function actions(): array;
    /** Новое положение по номеру (повторяемо). */
    public function reset(int $seed): array;
    /** Величины положения: имя → [значение, мера] (число) или [название, 'name']. Мера Рите не подсказывается. */
    public function sensors(array $s): array;
    /** Шаг: [новое положение, исход — 'success' | 'fail' | null, если попытка ещё идёт]. */
    public function step(array $s, string $action): array;
    /** Картинка положения для окна. */
    public function frame(array $s): array;
}

/** Повторяемый счётчик случайностей: у среды и у Риты свои, чтобы окно и обучение не мешали друг другу. */
final class RitaRng
{
    public function __construct(public int $s) { $this->s = ($s ^ 0x2545F491) & 0x7fffffff ?: 1; }
    public function next(): float { $this->s = ($this->s * 1103515245 + 12345) & 0x7fffffff; return $this->s / 0x80000000; }
    public function int(int $n): int { return min($n - 1, (int)($this->next() * $n)); }
}

/**
 * Библиотека блоков-условий: из величин среды — признаки с несколькими значениями. Что из этого различает положения,
 * Рита решает сама по наблюдениям (calibrate).
 */
final class RitaBlocks
{
    public const KINDS = [
        'сравнить' => 'две величины одной меры: меньше, около, больше',
        'знак' => 'одна величина: меньше нуля, около нуля, больше нуля',
        'равно' => 'название: какое',
        'значение' => 'целая величина с немногими значениями: какое число',
        'модуль' => 'величина без знака: |a| — новая величина, из которой тоже собираются блоки',
    ];

    /** @var list<array{name:string,kind:string,a:string,b:?string,tol:float}> */
    public array $features = [];
    /** @var list<array{name:string,why:string}> */
    public array $dropped = [];

    /**
     * Сначала посмотреть, в каких пределах меняются величины, затем из каждой пары одной меры и каждой величины
     * собрать блоки; блок, у которого почти всегда одно значение, не различает положений — отбросить.
     * @param list<array<string,array>> $samples наблюдения (sensors)
     */
    public function calibrate(array $samples, float $near, float $constant): void
    {
        // Модуль: у величины, которая бывает и меньше нуля, — её величина без знака (тоже величина для блоков).
        $neg = [];
        foreach ($samples as $obs) foreach ($obs as $k => [$v, $u]) if ($u !== 'name' && $v < 0) $neg[$k] = true;
        $this->abs = array_keys($neg);
        $samples = array_map(fn($o) => $this->widen($o), $samples);
        $min = $max = $unit = [];
        $ints = [];
        foreach ($samples as $obs) foreach ($obs as $k => [$v, $u]) {
            if ($u !== 'name') { $ints[$k] ??= []; if (count($ints[$k]) <= 15 && (float)(int)$v === (float)$v) $ints[$k][(string)(int)$v] = true; else $ints[$k][] = 'x'; }
            $unit[$k] = $u === 'name' ? 'name' : 'number';
            if ($u === 'name') continue;
            $min[$k] = min($min[$k] ?? $v, $v); $max[$k] = max($max[$k] ?? $v, $v);
        }
        $this->range = [];
        foreach ($min as $k => $v) $this->range[$k] = [$v, $max[$k]];
        $cand = [];
        $names = array_keys($unit);
        foreach ($names as $i => $a) {
            if ($unit[$a] === 'name') { $cand[] = ['name' => "равно({$a})", 'kind' => 'равно', 'a' => $a, 'b' => null, 'tol' => 0.0]; continue; }
            $cand[] = ['name' => "знак({$a})", 'kind' => 'знак', 'a' => $a, 'b' => null, 'tol' => $near * max(1e-9, $max[$a] - $min[$a])];
            if (!in_array('x', $ints[$a], true) && count($ints[$a]) <= 15) $cand[] = ['name' => "значение({$a})", 'kind' => 'значение', 'a' => $a, 'b' => null, 'tol' => 0.0];
            // Какие величины сравнимы, Рита не знает: сравнивает каждую пару, лишнее отбросит проверка ниже.
            foreach (array_slice($names, $i + 1) as $b) {
                if ($unit[$b] === 'name') continue;
                $span = max($max[$a], $max[$b]) - min($min[$a], $min[$b]);
                $cand[] = ['name' => "сравнить({$a},{$b})", 'kind' => 'сравнить', 'a' => $a, 'b' => $b, 'tol' => $near * max(1e-9, $span)];
            }
        }
        // Простое — первым: знак, значение, название, затем сравнение; блок из производной величины (модуля) — позже.
        $rank = static fn($f) => ['знак' => 0, 'равно' => 0, 'значение' => 1, 'сравнить' => 2][$f['kind']] + (str_contains($f['name'], '|') || str_contains($f['name'], '→') ? 1 : 0);
        usort($cand, static fn($x, $y) => $rank($x) <=> $rank($y));
        $this->features = $this->dropped = [];
        $sig = [];
        foreach ($cand as $f) {
            $count = []; $map = []; $trace = '';
            foreach ($samples as $obs) {
                $v = self::value($f, $obs); $count[$v] = ($count[$v] ?? 0) + 1;
                $trace .= ($map[$v] ??= count($map)) . ',';
            }
            arsort($count);
            $top = (int)reset($count); $share = $top / max(1, count($samples));
            $h = md5($trace);
            if ($share >= $constant) $this->dropped[] = ['name' => $f['name'], 'why' => sprintf('почти всегда «%s» (%d %%) — не различает', (string)key($count), (int)round($share * 100))];
            // Одинаковое — одно: блок, который делит положения так же, как уже взятый, — тот же блок под другим именем.
            elseif (isset($sig[$h])) $this->dropped[] = ['name' => $f['name'], 'why' => "делит положения так же, как {$sig[$h]}"];
            else { $this->features[] = $f; $sig[$h] = $f['name']; }
        }
    }

    /** Величины, у которых есть модуль. */
    public array $abs = [];
    /** Пределы величин по первому взгляду: имя → [min, max]. */
    public array $range = [];

    /**
     * Соразмерны ли две величины: пределы пересекаются, а наибольшие по модулю значения отличаются не больше чем вчетверо
     * (постоянная — если лежит в пределах другой). Не размах: цель, которая при первом взгляде почти не менялась,
     * соразмерна температуре. Своя же величина (её модуль, прогноз) — не другая величина. Мера Рите не подсказывается.
     */
    public function commensurate(string $a, string $b): bool
    {
        if (self::base($a) === self::base($b)) return false;
        [$a0, $a1] = $this->range[$a] ?? [null, null]; [$b0, $b1] = $this->range[$b] ?? [null, null];
        if ($a0 === null || $b0 === null) return false;
        if ($a1 < $b0 || $b1 < $a0) return false;
        // Знаки согласованы: величина без знака (всегда ≥ 0) — с такой же, а не с величиной, которая бывает меньше нуля.
        if (($a0 >= 0) !== ($b0 >= 0) && ($a1 - $a0 > 1e-9 && $b1 - $b0 > 1e-9) && (str_starts_with($a, '|') || str_starts_with($b, '|'))) return false;
        if ($a1 - $a0 < 1e-9 || $b1 - $b0 < 1e-9) return true;
        $ma = max(abs($a0), abs($a1)); $mb = max(abs($b0), abs($b1));
        return min($ma, $mb) > 1e-9 && max($ma, $mb) / min($ma, $mb) <= 4.0;
    }

    /** Исходная величина производной: «|a|», «a→12» → «a». */
    public static function base(string $k): string { return preg_replace('/^\|(.+)\|$/u', '$1', preg_replace('/→\d+$/u', '', $k) ?? $k) ?? $k; }

    /** Ноль внутри пределов величины: вести её к нулю имеет смысл. */
    public function crossesZero(string $a): bool { [$a0, $a1] = $this->range[$a] ?? [0.0, 0.0]; return $a0 < 0 && $a1 > 0; }

    /** Добавить к наблюдению производные величины (модули). */
    public function widen(array $obs): array
    {
        foreach ($this->abs as $k) if (isset($obs[$k])) $obs["|{$k}|"] = [abs($obs[$k][0]), $obs[$k][1]];
        // Прогноз: где окажется a через k шагов, если b — скорость её изменения (Δa ≈ c·b): a + k·c·b.
        foreach ($this->rates as [$a, $b, $c]) if (isset($obs[$a], $obs[$b])) foreach (self::AHEAD as $k) $obs["{$a}→{$k}"] = [$obs[$a][0] + $k * $c * $obs[$b][0], $obs[$a][1]];
        return $obs;
    }

    /** Сколько шагов вперёд прогнозировать. */
    public const AHEAD = [3, 8, 20];
    /** Найденные скорости изменения: [a, b, c] — Δa за шаг ≈ c·b. */
    public array $rates = [];

    /**
     * Какая величина — скорость изменения другой: Δa за шаг почти пропорциональна b (корреляция ≥ 0,95).
     * @param list<array{0:array,1:array}> $pairs соседние наблюдения [до, после]
     */
    public static function findRates(array $pairs): array
    {
        $out = [];
        if (count($pairs) < 50) return $out;
        $names = [];
        foreach ($pairs[0][0] as $k => [$v, $u]) if ($u !== 'name') $names[] = $k;
        foreach ($names as $a) foreach ($names as $b) {
            if ($a === $b) continue;
            $sx = $sy = $sxx = $syy = $sxy = 0.0; $n = 0;
            foreach ($pairs as [$p, $q]) { $x = (float)$p[$b][0]; $y = (float)$q[$a][0] - (float)$p[$a][0]; $sx += $x; $sy += $y; $sxx += $x * $x; $syy += $y * $y; $sxy += $x * $y; $n++; }
            $vx = $sxx - $sx * $sx / $n; $vy = $syy - $sy * $sy / $n;
            if ($vx < 1e-12 || $vy < 1e-12) continue;
            $r = ($sxy - $sx * $sy / $n) / sqrt($vx * $vy);
            if ($r >= 0.95) $out[] = [$a, $b, ($sxy - $sx * $sy / $n) / $vx];
        }
        return $out;
    }

    public static function value(array $f, array $obs): string
    {
        $a = $obs[$f['a']][0];
        if ($f['kind'] === 'равно') return (string)$a;
        if ($f['kind'] === 'значение') return (string)(int)$a;
        $d = $f['kind'] === 'знак' ? (float)$a : (float)$a - (float)$obs[$f['b']][0];
        return abs($d) <= $f['tol'] ? 'около' : ($d < 0 ? 'меньше' : 'больше');
    }

    /** Признаки положения: имя блока → значение. */
    public function read(array $obs): array
    {
        $out = [];
        $obs = $this->widen($obs);
        foreach ($this->features as $f) $out[$f['name']] = self::value($f, $obs);
        return $out;
    }

    /** Блок условия словами: «мяч.x меньше платформа.x». */
    public static function say(string $feature, string $value): string
    {
        if (preg_match('/^сравнить\((.+),(.+)\)$/u', $feature, $m)) return "{$m[1]} {$value} {$m[2]}";
        if (preg_match('/^знак\((.+)\)$/u', $feature, $m)) return "{$m[1]} {$value} нуля";
        if (preg_match('/^равно\((.+)\)$/u', $feature, $m)) return "{$m[1]} — {$value}";
        if (preg_match('/^значение\((.+)\)$/u', $feature, $m)) return "{$m[1]} = {$value}";
        return "{$feature} = {$value}";
    }
}

final class RitaAlgoLearn
{
    /**
     * Методика — правила, по которым Рита перебирает варианты и проверяет их. Общая для любой среды.
     *   1. Сначала посмотреть: пределы величин и блоки, которые различают положения (calibrate_steps, near). Смотреть
     *      с многих начальных положений и разными способами действий. Отбросить только блок, который не меняется
     *      совсем (constant): редкое значение — не значит неважное, в нём может решаться исход. Одинаковое — одно:
     *      блоки, которые на всём увиденном делят положения одинаково, — один блок (остаётся самый простой).
     *   2. Пробовать разными способами: половина попыток — наугад на каждом шаге, половина — одно действие подряд,
     *      пока положение то же (иначе действие не успеет ни на что повлиять); иногда наугад даже при правиле
     *      (explore_eps), иначе уточнять будет не на чем.
     *   3. Гипотеза — из опыта: в положении C действие A ведёт к успеху чаще, чем другие действия в том же C, и
     *      разница надёжна (min_support, min_lift, propose_z). Причина — ближе к исходу: в счёт идут последние
     *      horizon шагов перед исходом.
     *   4. Простое — при равной силе: каждый блок условия стоит block_cost надёжности (max_blocks — предел).
     *   5. Проверка — парное испытание на одних и тех же мячах: алгоритм с правилом против алгоритма без него
     *      (test_flights); прирост не меньше min_gain и надёжен (min_z). Повторить опыт: принять, только если
     *      правило подтвердилось и на других мячах; иначе отвергнуть с причиной.
     *   6. Порядок: правило с большим числом блоков — частный случай — стоит в списке выше общего.
     *   7. Обобщить: два правила с одним действием, различные одним блоком, — одно без этого блока; из двух блоков —
     *      один, если не хуже (general_tol). Простой алгоритм лучше сложного при том же результате.
     *   8. Убрать лишнее: каждую эпоху одно правило по кругу — без него не хуже? — снять.
     *   9. Отвергнутое — не повторять сразу: снова — когда изменился алгоритм (отказ был в другом окружении) или
     *      спустя retry_epochs эпох, и не больше max_tries раз.
     *  11. Заменить, а не только добавить: если правило ничего не прибавило к алгоритму, проверить, лучше ли оно
     *      правил с тем же действием, которые срабатывают в тех же положениях; лучше — вытеснить их.
     *  10. Мерить честно: в конце эпохи — на новых мячах, которых не было в опыте и испытаниях (eval_flights).
     *  12. Узнать свои руки (D-237l): ещё при первом взгляде — какую величину меняет каждое действие и в какую сторону
     *      (effect_z); такие величины — управляемые.
     *  13. Средство — цель: первыми проверить гипотезы «управляемую величину — к другой величине (или к нулю)» и
     *      «— от неё» (prior_tests за эпоху): одна такая гипотеза заменяет сотни мячей опыта; неверную отсеет проверка.
     *  14. Не доигрывать ясное: парное испытание останавливается рано, когда выигрыш уже несомненен или проигрыш ясен
     *      (early_from, early_every); сомнительное доигрывается до конца.
     *  15. Опыт других игр: какой вид гипотез (к цели, от цели) подтверждался в прежних играх, тот в новой — первым.
     *  17. Вместе: если успехов почти нет, одно правило не даст ни одного — обе стороны «к цели» проверить парой.
     *  18. Когда успехов нет совсем — мерить, насколько позже наступает неудача (продержалась дольше); направление
     *      (дольше лучше или короче лучше) — по опыту: короче лучше, только если успехи короче неудач.
     *  19. Сравнивать соразмерное: гипотезы «к другой величине» — только для величин с пересекающимися пределами и
     *      сопоставимым размахом (по первому взгляду).
     *  20. Думать наперёд: если одна величина — скорость изменения другой (Δa ≈ c·b), прогноз a + k·c·b — тоже величина
     *      для блоков и гипотез («где будет, если не вмешаться»).
     *  21. Дыра в правиле: пара покрывает «меньше» и «больше» блока, а «около» остаётся наугад — проверить «около» с
     *      действием каждой из сторон.
     *  22. Соседний вариант: правила на прогнозе — проверить с другим горизонтом прогноза (все правила этого прогноза
     *      сразу); заменить, только если лучше.
     *  23. Курс на лучшее (анализ данных): лучший по мере алгоритм запоминается (rita_algo_best); мера ниже лучшей больше
     *      чем на две стандартные ошибки — откат к лучшему; две эпохи без роста при мере ниже 90 % — смена курса: больше
     *      опыта и проб наугад, меньше опоры для гипотезы, больше «средство — цель», другой горизонт причины.
     *      Окно начинает с лучшего алгоритма.
     *  16. Симметрия: принято «a меньше b → действие, увеличивающее a» — сразу проверить зеркало «a больше b → действие,
     *      уменьшающее a». Из гипотез «средство — цель» первыми — те, которые опыт уже поддерживает (z прироста).
     */
    public const METHOD = [
        'calibrate_steps' => 3000, 'near' => 0.05, 'constant' => 0.995,
        'explore_flights' => 150, 'explore_eps' => 0.15, 'horizon' => 20,
        'min_support' => 300, 'min_lift' => 0.05, 'propose_z' => 3.0, 'block_cost' => 1.0, 'max_blocks' => 2,
        'max_tests' => 4, 'test_flights' => 120, 'min_gain' => 0.04, 'min_z' => 2.0,
        'max_general' => 2, 'general_tol' => 0.02,
        'retry_epochs' => 10, 'max_tries' => 3,
        'eval_flights' => 200, 'max_steps' => 600,
        'effect_z' => 5.0, 'prior_tests' => 2, 'early_from' => 30, 'early_every' => 10,
    ];

    public array $method;
    public RitaBlocks $blocks;
    /** @var list<array{id:int,cond:array<string,string>,key:string,action:string,blocks:int,origin:string}> принятые правила по порядку */
    public array $rules = [];
    public int $epoch = 0;
    public int $version = 0;
    private array $stats = [];
    private array $log = [];
    private array $tries = [];

    /** Методика для окна: меньше мячей на шаг, чтобы человек видел каждый — опыт, проверку и меру. */
    public const LIVE = ['calibrate_steps' => 600, 'explore_flights' => 30, 'min_support' => 150, 'max_tests' => 2, 'test_flights' => 20,
        'max_general' => 1, 'eval_flights' => 30];

    public int $balls = 0;
    /** Модель действий: действие → величина → +1 (увеличивает) | −1 (уменьшает); величины, которыми Рита управляет. */
    public array $effects = [];
    /** Мера последней эпохи и направление «длины попытки»: +1 — дольше лучше, −1 — короче. */
    private float $lastRate = 0.0;
    /** 23. Лучший алгоритм: {rate, n, epoch, version, rules}; меры по эпохам; сколько эпох подряд без роста. */
    public ?array $best = null;
    private array $history = [];
    private int $flat = 0;
    private int $course = 0;
    /** Опыт длины: условие → действие → [Σ оставшихся шагов, Σ квадратов, число]. */
    private array $survive = [];
    private int $longer = 1;

    public function __construct(public readonly RitaEnv $env, public readonly ?RitaMemory $mem = null, array $method = [], bool $live = false)
    {
        $this->method = array_replace(self::METHOD, $live ? self::LIVE : [], $method);
        $this->blocks = new RitaBlocks();
        if ($mem) { self::ensure($mem); $this->load(); }
        // Окно (live) показывает и первый взгляд; без окна — сразу.
        if (!$live || $this->epoch > 0) foreach ($this->calibrate() as $_) {}
    }

    public static function ensure(RitaMemory $m): void
    {
        $id = $m->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite' ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT AUTO_INCREMENT PRIMARY KEY';
        $m->pdo->exec("CREATE TABLE IF NOT EXISTS rita_algo_rule (id {$id}, env VARCHAR(40) NOT NULL, cond TEXT NOT NULL, action VARCHAR(80) NOT NULL,
            blocks INT NOT NULL, origin VARCHAR(10) NOT NULL DEFAULT 'self', status VARCHAR(20) NOT NULL, kind VARCHAR(20) NOT NULL DEFAULT 'rule',
            base REAL, with_rule REAL, n INT, why TEXT, parent TEXT, epoch INT NOT NULL, decided INT, at VARCHAR(25) NOT NULL)");
        $m->pdo->exec('CREATE TABLE IF NOT EXISTS rita_algo_epoch (env VARCHAR(40) NOT NULL, epoch INT NOT NULL, hit INT NOT NULL, n INT NOT NULL, rate REAL NOT NULL,
            coverage REAL NOT NULL, rules INT NOT NULL, self_rules INT NOT NULL, hand_rules INT NOT NULL, tested INT NOT NULL, accepted INT NOT NULL,
            rejected INT NOT NULL, version INT NOT NULL, balls INT NOT NULL DEFAULT 0, at VARCHAR(25) NOT NULL, PRIMARY KEY (env, epoch))');
        try { $m->pdo->query('SELECT prio FROM rita_algo_rule LIMIT 0'); } catch (PDOException) { $m->pdo->exec('ALTER TABLE rita_algo_rule ADD COLUMN prio INT NOT NULL DEFAULT 0'); }
        try { $m->pdo->query('SELECT balls FROM rita_algo_epoch LIMIT 0'); } catch (PDOException) { $m->pdo->exec('ALTER TABLE rita_algo_epoch ADD COLUMN balls INT NOT NULL DEFAULT 0'); }
        $m->pdo->exec("CREATE TABLE IF NOT EXISTS rita_algo_log (id {$id}, env VARCHAR(40) NOT NULL, epoch INT NOT NULL, at VARCHAR(25) NOT NULL, text TEXT NOT NULL)");
        $m->pdo->exec('CREATE TABLE IF NOT EXISTS rita_algo_version (env VARCHAR(40) NOT NULL, version INT NOT NULL, epoch INT NOT NULL, algo TEXT NOT NULL,
            text TEXT NOT NULL, at VARCHAR(25) NOT NULL, PRIMARY KEY (env, version))');
        $m->pdo->exec('CREATE TABLE IF NOT EXISTS rita_algo_block (env VARCHAR(40) NOT NULL, name VARCHAR(160) NOT NULL, kept INT NOT NULL, why TEXT,
            PRIMARY KEY (env, name))');
        // Опыт между играми: вид гипотезы (approach — к цели, avoid — от цели) → сколько проверено и принято.
        $m->pdo->exec('CREATE TABLE IF NOT EXISTS rita_algo_meta (kind VARCHAR(40) PRIMARY KEY, tried INT NOT NULL, accepted INT NOT NULL)');
        // 23. Лучший алгоритм среды: мера, на скольких попытках, эпоха, версия, правила (JSON).
        $m->pdo->exec('CREATE TABLE IF NOT EXISTS rita_algo_best (env VARCHAR(40) PRIMARY KEY, rate REAL NOT NULL, n INT NOT NULL, epoch INT NOT NULL,
            version INT NOT NULL, rules TEXT NOT NULL, at VARCHAR(25) NOT NULL)');
    }

    public static function forget(RitaMemory $m, string $env): void
    {
        self::ensure($m);
        foreach (['rita_algo_rule', 'rita_algo_epoch', 'rita_algo_log', 'rita_algo_version', 'rita_algo_block', 'rita_algo_best'] as $t) $m->pdo->prepare("DELETE FROM {$t} WHERE env = ?")->execute([$env]);
    }

    private function load(): void
    {
        $q = $this->mem->pdo->prepare("SELECT id, cond, action, blocks, origin, prio FROM rita_algo_rule WHERE env = ? AND status = 'confirmed' ORDER BY id");
        $q->execute([$this->env->name()]);
        foreach ($q as $r) $this->rules[] = self::rule((int)$r['id'], self::parse($r['cond']), $r['action'], $r['origin'], (int)$r['prio']);
        $this->order();
        $q = $this->mem->pdo->prepare("SELECT cond, action, COUNT(*) c, MAX(epoch) e FROM rita_algo_rule WHERE env = ? AND status = 'rejected' GROUP BY cond, action");
        $q->execute([$this->env->name()]);
        foreach ($q as $r) $this->tries[$r['cond'] . '→' . $r['action']] = ['n' => (int)$r['c'], 'epoch' => (int)$r['e']];
        $q = $this->mem->pdo->prepare('SELECT MAX(epoch) e, MAX(balls) b FROM rita_algo_epoch WHERE env = ?'); $q->execute([$this->env->name()]);
        $row = $q->fetch();
        $this->epoch = (int)$row['e']; $this->balls = (int)$row['b'];
        $q = $this->mem->pdo->prepare('SELECT MAX(version) v FROM rita_algo_version WHERE env = ?'); $q->execute([$this->env->name()]);
        $this->version = (int)$q->fetchColumn();
        $q = $this->mem->pdo->prepare('SELECT rate, n, epoch, version, rules FROM rita_algo_best WHERE env = ?'); $q->execute([$this->env->name()]);
        if ($b = $q->fetch()) {
            $this->best = ['rate' => (float)$b['rate'], 'n' => (int)$b['n'], 'epoch' => (int)$b['epoch'], 'version' => (int)$b['version'], 'rules' => json_decode($b['rules'], true) ?: []];
            // Старт с лучшего: если последняя мера хуже лучшей, окно продолжает с лучшего алгоритма.
            $q = $this->mem->pdo->prepare('SELECT rate FROM rita_algo_epoch WHERE env = ? ORDER BY epoch DESC LIMIT 1'); $q->execute([$this->env->name()]);
            $last = $q->fetchColumn();
            if ($last !== false && (float)$last < $this->best['rate'] && $this->best['rules'] !== []) { $this->rules = $this->best['rules']; $this->order(); }
        }
    }

    /** 1. Сначала посмотреть: действовать наугад и записывать величины — в каких пределах они меняются. */
    private function calibrate(): Generator
    {
        $samples = [];
        $acts = $this->env->actions();
        $rng = new RitaRng(17);
        $n = (int)$this->method['calibrate_steps'];
        $try = 0; $s = $this->env->reset(1000); $t = 0; $a = $acts[0]; $hold = 0;
        $pairs = [];
        for ($i = 0; $i < $n; $i++) {
            $samples[] = $before = $this->env->sensors($s);
            // Разные способы: в чётной попытке — новое действие каждый шаг, в нечётной — одно действие несколько шагов подряд.
            if ($try % 2 === 0 || --$hold <= 0) { $a = $acts[$rng->int(count($acts))]; $hold = 1 + $rng->int(20); }
            [$s, $ev] = $this->env->step($s, $a);
            // Соседние наблюдения шага (кроме шага с исходом — там скачок): для своих рук и скоростей изменения.
            if ($ev === null) $pairs[] = [$before, $this->env->sensors($s), $a];
            yield ['state' => $s, 'action' => $a, 'rule' => false, 'event' => $ev, 'phase' => sprintf('смотрю: действую по-разному и запоминаю величины (%d из %d шагов)', $i + 1, $n)];
            // Короткие попытки с разных начальных положений.
            if ($ev !== null || ++$t >= 150) { if ($ev !== null) $this->balls++; $s = $this->env->reset(1000 + ++$try); $t = 0; }
        }
        // 20. Думать наперёд: какая величина — скорость изменения другой; из них — прогнозы (новые величины для блоков).
        $this->blocks->rates = RitaBlocks::findRates($pairs);
        $this->blocks->calibrate($samples, (float)$this->method['near'], (float)$this->method['constant']);
        // 12. Свои руки — и на прогнозах: на сколько изменилась каждая величина за шаг при этом действии.
        $delta = [];
        foreach ($pairs as [$p, $q, $a]) {
            $p = $this->blocks->widen($p); $q = $this->blocks->widen($q);
            foreach ($q as $k => [$v, $u]) if ($u !== 'name' && isset($p[$k])) {
                $d = (float)$v - (float)$p[$k][0];
                $acc = &$delta[$k][$a]; $acc = [($acc[0] ?? 0) + $d, ($acc[1] ?? 0) + $d * $d, ($acc[2] ?? 0) + 1]; unset($acc);
            }
        }
        $this->effects = self::effects($delta, (float)$this->method['effect_z']);
    }

    /**
     * Модель действий: величина управляемая, если при одном действии она меняется иначе, чем при остальных, и надёжно
     * (z ≥ порога). → действие → величина → знак разницы.
     */
    public static function effects(array $delta, float $zmin): array
    {
        $out = [];
        foreach ($delta as $k => $byA) {
            foreach ($byA as $a => [$s1, $s2, $n]) {
                $o1 = $o2 = $on = 0;
                foreach ($byA as $b => [$t1, $t2, $m]) if ($b !== $a) { $o1 += $t1; $o2 += $t2; $on += $m; }
                if ($n < 20 || $on < 20) continue;
                $ma = $s1 / $n; $mo = $o1 / $on;
                $va = max(0.0, $s2 / $n - $ma * $ma); $vo = max(0.0, $o2 / $on - $mo * $mo);
                $se = sqrt($va / $n + $vo / $on);
                $diff = $ma - $mo;
                if (abs($diff) < 1e-9) continue;
                if ($se < 1e-12 || abs($diff) / $se >= $zmin) $out[(string)$a][$k] = $diff > 0 ? 1 : -1;
            }
        }
        return $out;
    }

    /** Модель действий словами: «влево уменьшает платформа.x». */
    public function effectsText(): string
    {
        $p = [];
        foreach ($this->effects as $a => $byK) foreach ($byK as $k => $sg) $p[] = "«{$a}» " . ($sg > 0 ? 'увеличивает' : 'уменьшает') . " {$k}";
        return $p === [] ? 'ни одно действие заметно не меняет величины' : implode('; ', $p);
    }

    /**
     * Средство — цель: гипотезы из модели действий. Для блока «a сравнить b» с управляемой a: a меньше b → действие,
     * увеличивающее a (к b — approach), и уменьшающее (от b — avoid); для «знак(a)» — к нулю и от нуля.
     * @return list<array{cond:array,key:string,action:string,kind:string}>
     */
    private function priors(): array
    {
        $out = [];
        $move = function (string $k, int $want): ?string {
            foreach ($this->effects as $a => $byK) if (($byK[$k] ?? 0) === $want) return (string)$a;
            return null;
        };
        foreach ($this->blocks->features as $f) {
            if ($f['kind'] === 'сравнить') {
                // Сравнивать соразмерное: «температура меньше скорость» — не путь к цели.
                if (!$this->blocks->commensurate($f['a'], $f['b'])) continue;
                foreach ([[$f['a'], 1], [$f['b'], -1]] as [$k, $side]) {
                    // side 1: управляемая слева (a), «меньше» — значит ей надо расти, чтобы дойти до b; справа — наоборот.
                    if (str_starts_with($k, '|')) continue;
                    foreach (['меньше' => 1, 'больше' => -1] as $val => $dir) {
                        foreach (['approach' => 1, 'avoid' => -1] as $kind => $sg) {
                            $a = $move($k, $dir * $side * $sg);
                            if ($a !== null) $out[] = ['cond' => [$f['name'] => $val], 'key' => self::key([$f['name'] => $val]), 'action' => $a, 'kind' => $kind, 'on' => $k];
                        }
                    }
                }
            } elseif ($f['kind'] === 'знак' && !str_starts_with($f['a'], '|') && $this->blocks->crossesZero($f['a'])) {
                foreach (['меньше' => 1, 'больше' => -1] as $val => $dir) foreach (['approach' => 1, 'avoid' => -1] as $kind => $sg) {
                    $a = $move($f['a'], $dir * $sg);
                    if ($a !== null) $out[] = ['cond' => [$f['name'] => $val], 'key' => self::key([$f['name'] => $val]), 'action' => $a, 'kind' => $kind, 'on' => $f['a']];
                }
            }
        }
        // 16. Зеркала принятых правил: тот же блок с обратным значением и действие обратного действия на ту же величину.
        $flip = ['меньше' => 'больше', 'больше' => 'меньше'];
        // Из правила в несколько блоков — зеркало по блоку сравнения той величины, которую меняет действие.
        foreach ($this->rules as $r) {
            if ($r['origin'] !== 'self') continue;
            foreach ($this->effects[$r['action']] ?? [] as $k => $sg) foreach ($r['cond'] as $f => $v) {
                if (!isset($flip[$v]) || ($r['blocks'] > 1 && !preg_match('/^сравнить\((.+),(.+)\)$/u', $f, $fm)) || ($r['blocks'] > 1 && $fm[1] !== $k && $fm[2] !== $k)) continue;
                $a = $move($k, -$sg);
                if ($a !== null) $out[] = ['cond' => [$f => $flip[$v]], 'key' => self::key([$f => $flip[$v]]), 'action' => $a, 'kind' => 'mirror', 'on' => $k];
            }
        }
        // 21. Дыра: «меньше» и «больше» блока покрыты правилами — «около» с действием каждой стороны.
        $have = [];
        foreach ($this->rules as $r) if ($r['blocks'] === 1) $have[array_key_first($r['cond'])][$r['cond'][array_key_first($r['cond'])]] = $r['action'];
        foreach ($have as $f => $vals) if (isset($vals['меньше'], $vals['больше']) && !isset($vals['около']))
            foreach (array_unique([$vals['меньше'], $vals['больше']]) as $a) $out[] = ['cond' => [$f => 'около'], 'key' => self::key([$f => 'около']), 'action' => $a, 'kind' => 'gap', 'on' => $f];
        // Порядок: зеркала; затем то, что опыт уже поддерживает (z прироста действия в положении); затем вид, который чаще
        // подтверждался в прежних играх («к цели» раньше «от цели» без опыта); сравнение двух величин — раньше знака.
        $rate = ['approach' => 0.6, 'avoid' => 0.4, 'mirror' => 1.0, 'pair' => 0.5, 'gap' => 0.5];
        if ($this->mem) foreach ($this->mem->pdo->query('SELECT kind, tried, accepted FROM rita_algo_meta') as $r) $rate[$r['kind']] = ((int)$r['accepted'] + 1) / ((int)$r['tried'] + 2);
        foreach ($out as &$c) {
            $byA = $this->stats[$c['key']] ?? []; $z = 0.0;
            if (isset($byA[$c['action']])) {
                [$h, $n] = $byA[$c['action']]; $hit = $all = 0; foreach ($byA as [$hh, $cc]) { $hit += $hh; $all += $cc; }
                $ho = $hit - $h; $co = $all - $n;
                if ($n > 0 && $co > 0) { $p = $hit / $all; $z = ($h / $n - $ho / $co) / sqrt(max(1e-9, $p * (1 - $p) * (1 / $n + 1 / $co))); }
            }
            // Успехов почти нет — опыт длины: дольше ли длилась попытка после этого действия в этом положении.
            if ($this->lastRate < 0.05 && isset($this->survive[$c['key']][$c['action']])) {
                $byS = $this->survive[$c['key']]; [$s1, $s2, $n] = $byS[$c['action']]; $o1 = $o2 = $on = 0;
                foreach ($byS as $b => [$t1, $t2, $mm]) if ($b !== $c['action']) { $o1 += $t1; $o2 += $t2; $on += $mm; }
                if ($n > 10 && $on > 10) { $ma = $s1 / $n; $mo = $o1 / $on; $se = sqrt(max(1e-9, ($s2 / $n - $ma * $ma) / $n + ($o2 / $on - $mo * $mo) / $on)); $z = max($z, $this->longer * ($ma - $mo) / $se); }
            }
            $c['score'] = ($c['kind'] === 'mirror' ? 100 : ($c['kind'] === 'gap' ? 50 : 0)) + max(-5.0, min(10.0, $z)) + 2 * $rate[$c['kind']] + (str_starts_with(array_key_first($c['cond']), 'сравнить') ? 0.2 : 0);
        }
        unset($c);
        usort($out, static fn($x, $y) => $y['score'] <=> $x['score']);
        return $out;
    }

    private function meta(string $kind, bool $accepted): void
    {
        if (!$this->mem) return;
        $q = $this->mem->pdo->prepare('SELECT tried, accepted FROM rita_algo_meta WHERE kind = ?'); $q->execute([$kind]);
        $r = $q->fetch() ?: ['tried' => 0, 'accepted' => 0];
        $this->mem->pdo->prepare('REPLACE INTO rita_algo_meta (kind, tried, accepted) VALUES (?, ?, ?)')->execute([$kind, (int)$r['tried'] + 1, (int)$r['accepted'] + ($accepted ? 1 : 0)]);
    }

    // ---- алгоритм: список правил и его исполнение -----------------------------------------------------------------

    public static function key(array $cond): string
    {
        ksort($cond, SORT_STRING);
        $p = [];
        foreach ($cond as $f => $v) $p[] = "{$f}={$v}";
        return implode('&', $p);
    }

    public static function parse(string $key): array
    {
        $c = [];
        if ($key === '') return $c;
        foreach (explode('&', $key) as $p) { [$f, $v] = explode('=', $p, 2); $c[$f] = $v; }
        return $c;
    }

    private static function rule(int $id, array $cond, string $action, string $origin = 'self', ?int $prio = null): array
    {
        // Новое правило (без приоритета) — выше прежних того же числа блоков: так оно и проверяется, так и остаётся.
        return ['id' => $id, 'cond' => $cond, 'key' => self::key($cond), 'action' => $action, 'blocks' => count($cond), 'origin' => $origin, 'prio' => $prio ?? PHP_INT_MAX];
    }

    /** Частное — выше общего; при равенстве — раньше принятое. */
    /** Приоритеты по нынешнему порядку: проверенный порядок сохраняется и в памяти. */
    private function settle(): void
    {
        $this->order();
        $n = count($this->rules);
        foreach ($this->rules as $i => &$r) { $r['prio'] = $n - $i; $this->mem?->pdo->prepare('UPDATE rita_algo_rule SET prio = ? WHERE id = ?')->execute([$r['prio'], $r['id']]); }
        unset($r);
    }

    private function order(?array &$rules = null): void
    {
        if ($rules === null) { $this->order($this->rules); return; }
        // Частное — выше; при равенстве — принятое позже (больший приоритет), как оно было проверено; затем раньше записанное.
        usort($rules, static fn($a, $b) => [$b['blocks'], $b['prio'] ?? 0, $a['id']] <=> [$a['blocks'], $a['prio'] ?? 0, $b['id']]);
    }

    private static function matches(array $cond, array $fv): bool
    {
        foreach ($cond as $f => $v) if (($fv[$f] ?? null) !== $v) return false;
        return true;
    }

    /** Исполнить алгоритм: первое подходящее правило → его действие; ни одно не подошло — null («не знаю»). */
    public static function decide(array $rules, array $fv): ?string
    {
        foreach ($rules as $r) if (self::matches($r['cond'], $fv)) return $r['action'];
        return null;
    }

    /** Ход Риты в положении: по алгоритму, а где он молчит — наугад. */
    public function act(array $state, RitaRng $rng): array
    {
        $fv = $this->blocks->read($this->env->sensors($state));
        $a = self::decide($this->rules, $fv);
        $acts = $this->env->actions();
        return [$a ?? $acts[$rng->int(count($acts))], $a !== null];
    }

    /**
     * Одна попытка (мяч): от положения seed до исхода. Каждый шаг уступает кадр (окно показывает ровно те мячи, на
     * которых Рита учится). $see получает признаки и действие шага. → [успех, шагов, шагов по алгоритму]
     */
    private function flight(array $rules, int $seed, float $eps = 0.0, ?callable $see = null, string $phase = ''): Generator
    {
        $cover = [0, 0];
        $rng = new RitaRng($seed * 7 + 3);
        $acts = $this->env->actions();
        $s = $this->env->reset($seed);
        $was = null; $tried = null;
        for ($t = 0; $t < $this->method['max_steps']; $t++) {
            $fv = $this->blocks->read($this->env->sensors($s));
            $a = ($eps > 0 && $rng->next() < $eps) ? null : self::decide($rules, $fv);
            $cover[0]++; $byRule = $a !== null; if ($byRule) $cover[1]++;
            if ($a === null) {
                // Пробовать по-разному: в каждой второй попытке опыта — то же действие, пока положение то же.
                if ($see === null || $seed % 2 === 1 || $fv !== $was || $tried === null) $tried = $acts[$rng->int(count($acts))];
                $a = $tried;
            }
            $was = $fv;
            if ($see) $see($fv, $a);
            [$s, $ev] = $this->env->step($s, $a);
            yield ['state' => $s, 'action' => $a, 'rule' => $byRule, 'event' => $ev, 'phase' => $phase];
            if ($ev !== null) { $this->balls++; return [$ev === 'success', $cover[0], $cover[1]]; }
        }
        $this->balls++;
        return [false, $cover[0], $cover[1]];
    }

    /** Длина попытки в последнем парном испытании: средняя разница (в лучшую сторону), её надёжность, длина без правила. */
    private array $lenStat = ['n' => 0, 'mean' => 0.0, 'z' => 0.0, 'base' => 0.0];

    /** Парное испытание: два алгоритма на одних и тех же мячах. → [успехов у первого, у второго, мячей, z] */
    private function compare(array $base, array $cand, int $seed0, int $n, string $what, bool $early = false): Generator
    {
        $hb = $hc = 0; $d1 = $d2 = $lb = 0.0;
        $z = static function (int $hb, int $hc, int $k): float { $p = ($hb + $hc) / (2 * $k); return (($hc - $hb) / $k) / sqrt(max(1e-9, $p * (1 - $p) * 2 / $k)); };
        for ($i = 0; $i < $n; $i++) {
            $rb = yield from $this->flight($base, $seed0 + $i, 0.0, null, sprintf('%s: мяч %d из %d — без него (было %d : %d)', $what, $i + 1, $n, $hb, $hc));
            $rc = yield from $this->flight($cand, $seed0 + $i, 0.0, null, sprintf('%s: тот же мяч %d из %d — с ним (было %d : %d)', $what, $i + 1, $n, $hb, $hc));
            $hb += (int)$rb[0]; $hc += (int)$rc[0];
            // 18. Длина попытки на той же попытке: разница «с ним − без него» (в сторону, которая лучше).
            $d = $this->longer * ($rc[1] - $rb[1]); $d1 += $d; $d2 += $d * $d; $lb += $rb[1];
            $this->lenStat = ['n' => $i + 1, 'mean' => $d1 / ($i + 1), 'z' => $i > 1 ? ($d1 / ($i + 1)) / max(1e-9, sqrt(max(0.0, $d2 / ($i + 1) - ($d1 / ($i + 1)) ** 2) / ($i + 1))) : 0.0, 'base' => $lb / ($i + 1)];
            // 14. Не доигрывать ясное: выигрыш вдвое больше нужного и с запасом надёжности — или ясный проигрыш.
            $k = $i + 1;
            if ($early && $k >= $this->method['early_from'] && $k % $this->method['early_every'] === 0 && $k < $n) {
                $zk = $z($hb, $hc, $k); $gain = ($hc - $hb) / $k;
                $noHits = $hb + $hc === 0;   // успехов нет — решает длина попытки, рано не бросать при росте длины
                if (!$noHits && (($gain >= 2 * $this->method['min_gain'] && $zk >= $this->method['min_z'] + 1.0) || $zk <= -1.0 || ($gain <= 0 && $k >= 2 * $this->method['early_from']))) return [$hb, $hc, $k, $zk];
                if ($noHits && $this->lenStat['z'] <= 0 && $k >= 2 * $this->method['early_from']) return [$hb, $hc, $k, $zk];
            }
        }
        return [$hb, $hc, $n, $z($hb, $hc, $n)];
    }

    // ---- эпоха: опыт → гипотезы → проверка → обобщение → мера ------------------------------------------------------

    private function say(string $text): void { $this->log[] = $text; }

    /** Эпоха обучения шагами (Generator уступает после каждого мяча — окно не замирает). Возвращает итог эпохи. */
    public function epochSteps(): Generator
    {
        $m = $this->method;
        if ($this->blocks->features === [] && $this->blocks->dropped === []) yield from $this->calibrate();
        if ($this->epoch === 0 && $this->rules === []) {
            // Эпоха 0 — мера до обучения: алгоритма нет, все действия наугад.
            $this->log = [];
            [$h0, $c0] = yield from $this->measure(0);
            $this->say(sprintf('Мера до обучения (эпоха 0): алгоритма нет, на %d мячах наугад отбито %d (%d %%).', $m['eval_flights'], $h0, (int)round($h0 / $m['eval_flights'] * 100)));
            $this->save(['env' => $this->env->name(), 'epoch' => 0, 'hit' => $h0, 'n' => (int)$m['eval_flights'], 'rate' => $h0 / $m['eval_flights'], 'coverage' => $c0,
                'rules' => 0, 'self' => 0, 'hand' => 0, 'tested' => 0, 'accepted' => 0, 'rejected' => 0, 'version' => 0, 'changed' => false, 'balls' => $this->balls]);
        }
        $e = ++$this->epoch;
        $this->log = [];
        $tested = $accepted = $rejected = 0;
        $changed = false;
        $title = $this->env->title();
        if ($e === 1 || $this->rules === []) $this->sayBlocks();

        // 2. Опыт: играть по алгоритму, где он молчит — наугад.
        $trail = []; $lens = [[], []];
        $see = function (array $fv, string $a) use (&$trail): void { $trail[] = [$fv, $a]; };
        $hits = 0;
        for ($i = 0; $i < $m['explore_flights']; $i++) {
            $trail = [];
            [$ok, $len] = yield from $this->flight($this->rules, $e * 1000003 + $i, (float)$m['explore_eps'], $see,
                sprintf('эпоха %d, опыт: мяч %d из %d — по алгоритму, где он молчит — пробую наугад', $e, $i + 1, $m['explore_flights']));
            $hits += (int)$ok; $lens[$ok ? 1 : 0][] = $len;
            // 18. Опыт длины: сколько шагов попытка ещё длилась после положения и действия (для гипотез без успехов).
            $L = count($trail);
            foreach ($trail as $t => [$fv, $a]) foreach ($this->keys($fv) as $k) {
                $rem = $L - $t; $acc = &$this->survive[$k][$a]; $acc = [($acc[0] ?? 0) + $rem, ($acc[1] ?? 0) + $rem * $rem, ($acc[2] ?? 0) + 1]; unset($acc);
            }
            foreach (array_slice($trail, -(int)$m['horizon']) as [$fv, $a]) foreach ($this->keys($fv) as $k) {
                $this->stats[$k][$a][0] = ($this->stats[$k][$a][0] ?? 0) + ($ok ? 1 : 0);
                $this->stats[$k][$a][1] = ($this->stats[$k][$a][1] ?? 0) + 1;
            }
        }
        $this->say(sprintf('Эпоха %d. Играю %d мячей по алгоритму (правил: %d), где он молчит — наугад: отбито %d.', $e, $m['explore_flights'], count($this->rules), $hits));
        // 18. Направление длины попытки: успехи короче неудач — короче лучше; иначе (или успехов нет) — дольше лучше.
        if (count($lens[1]) >= 5 && count($lens[0]) >= 5) $this->longer = array_sum($lens[1]) / count($lens[1]) < array_sum($lens[0]) / count($lens[0]) ? -1 : 1;

        // 3–5. Гипотезы из опыта, простые первыми, и их проверка.
        foreach ($this->propose() as $h => $c) {
            $tested++;
            $text = $this->text($c['cond'], $c['action']);
            $seed = $e * 10007 + $h * 1009;
            // Вариант 1 — добавить правило.
            $cand = $this->rules;
            $cand[] = self::rule(-1, $c['cond'], $c['action']);
            if (isset($c['also'])) { $cand[] = self::rule(-2, $c['also']['cond'], $c['also']['action']); $text .= '» вместе с «' . $this->text($c['also']['cond'], $c['also']['action']); }
            $this->order($cand);
            $t1 = yield from $this->trial($cand, 50000000 + $seed, "проверяю гипотезу «{$text}»");
            $why = isset($c['prior'])
                ? sprintf('%s: «%s» %s %s, а это %s; добавить: %s', ['mirror' => 'зеркало принятого правила', 'gap' => 'дыра в правиле'][$c['prior']] ?? 'средство — цель', $c['action'],
                    ($this->effects[$c['action']][$c['on']] ?? 0) > 0 ? 'увеличивает' : 'уменьшает', $c['on'],
                    ['approach' => 'приближает к другой величине', 'avoid' => 'удаляет от неё', 'mirror' => 'то же правило с другой стороны', 'pair' => 'к другой величине с обеих сторон сразу', 'gap' => 'закрывает «около», где правила нет'][$c['prior']], $t1['why'])
                : sprintf('в опыте: в этом положении %d шагов, при «%s» успех в %d %% против %d %% при других действиях; добавить: %s',
                    $c['n'], $c['action'], (int)round($c['rate'] * 100), (int)round($c['base'] * 100), $t1['why']);
            $replace = [];
            $t = $t1;
            if (!$t1['ok'] && !isset($c['also'])) {
                // Вариант 2 — заменить: новое правило вытесняет правила с тем же действием, которые срабатывают в тех же положениях.
                $replace = array_values(array_map(static fn($r) => $r['id'], array_filter($this->rules,
                    fn($r) => $r['origin'] === 'self' && $r['action'] === $c['action'] && self::compatible($r['cond'], $c['cond']))));
                if ($replace) {
                    $cand = array_values(array_filter($this->rules, static fn($r) => !in_array($r['id'], $replace, true)));
                    $cand[] = self::rule(-1, $c['cond'], $c['action']);
                    $this->order($cand);
                    $t = yield from $this->trial($cand, 55000000 + $seed, "проверяю «{$text}» вместо #" . implode(', #', $replace));
                    $why .= sprintf('; заменить #%s: %s', implode(', #', $replace), $t['why']);
                }
            }
            if (isset($c['prior'])) $this->meta($c['prior'], $t['ok']);
            if ($t['ok']) {
                $id = $this->store($c['cond'], $c['action'], 'confirmed', 'rule', $t['base'], $t['with'], $t['n'], 'принято: ' . $why, $replace ? implode(',', $replace) : null);
                foreach ($replace as $old) $this->retire($old, "вытеснено правилом #{$id}");
                $id2 = isset($c['also']) ? $this->store($c['also']['cond'], $c['also']['action'], 'confirmed', 'rule', $t['base'], $t['with'], $t['n'], 'принято парой с #' . $id . ': ' . $why) : null;
                $this->rules = $cand;
                foreach ($this->rules as &$r) { if ($r['id'] === -1) $r['id'] = $id; if ($r['id'] === -2) $r['id'] = $id2; }
                unset($r);
                $this->settle();
                $accepted++; $changed = true;
                $this->say("Гипотеза «{$text}» — {$why}. Принимаю" . ($replace ? ' вместо #' . implode(', #', $replace) : '') . '.');
            } else {
                $this->store($c['cond'], $c['action'], 'rejected', 'rule', $t1['base'], $t1['with'], $t1['n'], 'отвергнуто: ' . $why);
                $tr = &$this->tries[$c['pk'] ?? ($c['key'] . '→' . $c['action'])]; $tr = ['n' => ($tr['n'] ?? 0) + 1, 'epoch' => $e, 'version' => $this->version]; unset($tr);
                $rejected++;
                $this->say("Гипотеза «{$text}» — {$why}. Отвергаю: {$t['verdict']}.");
            }
        }
        if ($tested === 0) $this->say('Новых гипотез нет: опыт не показывает положения, где другое действие лучше.');

        // 22. Соседний вариант: правила на прогнозе — с другим горизонтом, все правила этого прогноза сразу; лучше — заменить.
        foreach ($this->variants() as $v) {
            $tested++;
            $cand = array_values(array_filter($this->rules, static fn($r) => !in_array($r['id'], $v['replace'], true)));
            foreach ($v['rules'] as $k => [$cond, $act]) $cand[] = self::rule(-10 - $k, $cond, $act);
            $this->order($cand);
            $text = "{$v['from']} → {$v['to']}";
            $t = yield from $this->trial($cand, 80000000 + $e * 10007, "проверяю вариант прогноза «{$text}»");
            $this->tries['variant:' . $v['to']] = ['n' => ($this->tries['variant:' . $v['to']]['n'] ?? 0) + 1, 'epoch' => $e, 'version' => $this->version];
            if ($t['ok']) {
                $ids = [];
                foreach ($v['rules'] as [$cond, $act]) $ids[] = $this->store($cond, $act, 'confirmed', 'rule', $t['base'], $t['with'], $t['n'], "вариант прогноза {$text}: {$t['why']}", implode(',', $v['replace']));
                foreach ($v['replace'] as $old) $this->retire($old, "заменено вариантом прогноза {$text}");
                $this->rules = $cand;
                foreach ($this->rules as &$r) if ($r['id'] <= -10) $r['id'] = $ids[-10 - $r['id']];
                unset($r);
                $this->settle(); $accepted++; $changed = true;
                $this->say("Соседний вариант: прогноз {$text} — {$t['why']}. Заменяю: лучше.");
            } else {
                $rejected++;
                $this->say("Соседний вариант: прогноз {$text} — {$t['why']}. Оставляю прежний: {$t['verdict']}.");
            }
        }

        // 7. Обобщение: меньше правил при том же результате.
        $general = 0;
        foreach ($this->generalize() as $g) {
            if ($general >= $m['max_general']) break;
            $general++;
            $cand = array_values(array_filter($this->rules, static fn($r) => !in_array($r['id'], $g['replace'], true)));
            $cand[] = self::rule(-1, $g['cond'], $g['action']);
            $this->order($cand);
            $text = $this->text($g['cond'], $g['action']);
            [$hb, $hc, $n, $z] = yield from $this->compare($this->rules, $cand, 70000000 + $e * 10007 + $general * 1009, (int)$m['test_flights'] * 2, "проверяю обобщение «{$text}»");
            $why = sprintf('%s; на %d парах мячей: обобщённый алгоритм %d, прежний %d', $g['why'], $n, $hc, $hb);
            if (($hc - $hb) / $n >= -$m['general_tol']) {
                $id = $this->store($g['cond'], $g['action'], 'confirmed', 'general', $hb / $n, $hc / $n, $n, 'обобщено: ' . $why, implode(',', $g['replace']));
                foreach ($g['replace'] as $old) $this->retire($old, "обобщено правилом #{$id}");
                $this->rules = $cand;
                foreach ($this->rules as &$r) if ($r['id'] === -1) $r['id'] = $id;
                unset($r);
                $this->settle();
                $changed = true;
                $this->say("Обобщаю: «{$text}» вместо #" . implode(', #', $g['replace']) . " — {$why}. Принимаю: проще и не хуже.");
            } else {
                $this->store($g['cond'], $g['action'], 'rejected', 'general', $hb / $n, $hc / $n, $n, 'обобщение отвергнуто: ' . $why, implode(',', $g['replace']));
                $t = &$this->tries[self::key($g['cond']) . '→' . $g['action']]; $t = ['n' => ($t['n'] ?? 0) + 1, 'epoch' => $e]; unset($t);
                $this->say("Обобщение «{$text}» — {$why}. Отвергаю: хуже.");
            }
        }

        // 8. Лишнее: одно правило за эпоху по кругу — без него не хуже?
        $self = array_values(array_filter($this->rules, static fn($r) => $r['origin'] === 'self'));
        if (count($self) > 1 || ($self !== [] && $tested === 0)) {
            $r = $self[$e % count($self)];
            $cand = array_values(array_filter($this->rules, static fn($x) => $x['id'] !== $r['id']));
            $text = $this->text($r['cond'], $r['action']);
            [$hc, $hb, $n] = yield from $this->compare($cand, $this->rules, 90000000 + $e * 10007, (int)$m['test_flights'] * 2, "перепроверяю, нужно ли «{$text}»");
            if ($hc >= $hb) {
                $this->retire($r['id'], sprintf('лишнее: без него на %d парах мячей %d, с ним %d', $n, $hc, $hb));
                $this->rules = $cand; $changed = true;
                $this->say(sprintf('Перепроверяю «%s»: без него %d, с ним %d из %d — правило лишнее, снимаю.', $text, $hc, $hb, $n));
            } else {
                $this->say(sprintf('Перепроверяю «%s»: с ним %d, без него %d из %d — нужно, оставляю.', $text, $hb, $hc, $n));
            }
        }

        // 10. Мера на новых мячах.
        [$evalHits, $coverage] = yield from $this->measure($e);
        $rate = $evalHits / $m['eval_flights'];
        $this->lastRate = $rate;
        if ($this->course($e, $rate, (int)$m['eval_flights'])) $changed = true;
        $selfN = count(array_filter($this->rules, static fn($r) => $r['origin'] === 'self'));
        $handN = count($this->rules) - $selfN;
        if ($changed) $this->version++;
        $this->say(sprintf('Мера эпохи %d: на %d новых мячах отбито %d (%d %%); алгоритм решает сам в %d %% шагов; правил %d — выведено мной %d, задано руками %d; всего сыграно мячей: %d.',
            $e, $m['eval_flights'], $evalHits, (int)round($rate * 100), (int)round($coverage * 100), count($this->rules), $selfN, $handN, $this->balls));
        $sum = ['env' => $this->env->name(), 'epoch' => $e, 'hit' => $evalHits, 'n' => (int)$m['eval_flights'], 'rate' => $rate, 'coverage' => $coverage,
            'rules' => count($this->rules), 'self' => $selfN, 'hand' => $handN, 'tested' => $tested, 'accepted' => $accepted, 'rejected' => $rejected,
            'version' => $this->version, 'changed' => $changed, 'idle' => !$changed && $tested === 0, 'balls' => $this->balls];
        $this->save($sum);
        return $sum;
    }

    /** Проверка варианта алгоритма: парное испытание и повтор на других мячах. */
    private function trial(array $cand, int $seed, string $what): Generator
    {
        $m = $this->method;
        [$hb, $hc, $n, $z] = yield from $this->compare($this->rules, $cand, $seed, (int)$m['test_flights'], $what, true);
        $why = sprintf('на %d парах мячей с ним %d, без него %d (прирост %+d %%, надёжность %.1f)', $n, $hc, $hb, (int)round(($hc - $hb) / $n * 100), $z);
        $ok = ($hc - $hb) / $n >= $m['min_gain'] && $z >= $m['min_z'];
        $verdict = ($hc - $hb) / $n < $m['min_gain'] ? 'прироста нет' : 'прирост ненадёжен';
        // 18. Успехов нет ни с правилом, ни без — решает длина попытки: заметно дольше (или короче) и надёжно.
        $byLen = static fn(array $L) => $L['z'] >= $m['min_z'] + 0.5 && $L['mean'] >= 0.1 * max(1.0, $L['base']);
        $lenMode = $hb + $hc === 0;
        if ($lenMode) {
            $L = $this->lenStat; $ok = $byLen($L);
            $why .= sprintf('; успехов нет — длина попытки: %s на %.1f шага (надёжность %.1f)', $this->longer > 0 ? 'дольше' : 'короче', $L['mean'], $L['z']);
            $verdict = $ok ? '' : 'попытка не стала заметно ' . ($this->longer > 0 ? 'дольше' : 'короче');
        }
        if ($ok) {
            // Повторить опыт на других мячах: случайная удача не проходит дважды.
            [$hb2, $hc2, $n2, $z2] = yield from $this->compare($this->rules, $cand, $seed + 5000000, (int)$m['test_flights'], "{$what} — повтор на других мячах", true);
            $why .= sprintf(', повтор: %d против %d', $hc2, $hb2);
            $again = $lenMode && $hb2 + $hc2 === 0 ? $byLen($this->lenStat) : !(($hc2 - $hb2) / $n2 < $m['min_gain'] || $z2 < $m['min_z'] / 2);
            if (!$again) { $ok = false; $verdict = 'не повторилось'; }
            $hb += $hb2; $hc += $hc2; $n += $n2;
        }
        return ['ok' => $ok, 'base' => $hb / $n, 'with' => $hc / $n, 'n' => $n, 'why' => $why, 'verdict' => $verdict];
    }

    /** Два условия могут сработать в одном положении: нет блока, где у них разные значения. */
    private static function compatible(array $a, array $b): bool
    {
        foreach ($a as $f => $v) if (isset($b[$f]) && $b[$f] !== $v) return false;
        return true;
    }

    /** Мера: новые мячи эпохи, алгоритм без проб наугад при правиле. → [отбито, доля шагов, где решал алгоритм] */
    private function measure(int $e): Generator
    {
        $hits = 0; $cover = [0, 0]; $n = (int)$this->method['eval_flights'];
        for ($i = 0; $i < $n; $i++) {
            [$ok, $all, $by] = yield from $this->flight($this->rules, 900000000 + $e * 10007 + $i, 0.0, null,
                sprintf('мера эпохи %d: новый мяч %d из %d, только по алгоритму (отбито %d)', $e, $i + 1, $n, $hits));
            $hits += (int)$ok; $cover[0] += $all; $cover[1] += $by;
        }
        return [$hits, $cover[0] ? $cover[1] / $cover[0] : 0.0];
    }

    /** Игра без учёбы — когда проверять нечего: окно продолжает показывать, как Рита играет своим алгоритмом. */
    public function play(int $seed): Generator
    {
        return yield from $this->flight($this->rules, $seed, 0.0, null, sprintf('играю по алгоритму версии %d; новых гипотез нет — следующая эпоха через несколько минут', $this->version));
    }

    public function epoch(): array
    {
        $g = $this->epochSteps();
        foreach ($g as $_) {}
        return $g->getReturn();
    }

    /** Ключи условий положения: пустое («иначе»), по одному блоку, по два… до max_blocks. */
    private function keys(array $fv): array
    {
        $f = array_keys($fv);
        sort($f, SORT_STRING);
        $out = [''];
        $n = count($f);
        for ($i = 0; $i < $n; $i++) {
            $out[] = "{$f[$i]}={$fv[$f[$i]]}";
            if ($this->method['max_blocks'] >= 2) for ($j = $i + 1; $j < $n; $j++) $out[] = "{$f[$i]}={$fv[$f[$i]]}&{$f[$j]}={$fv[$f[$j]]}";
        }
        return $out;
    }

    /** Гипотезы: где действие заметно лучше среднего; только самые простые из оставшихся; не больше max_tests. */
    private function propose(): array
    {
        $m = $this->method;
        $list = [];
        foreach ($this->stats as $key => $byA) {
            $hit = $all = 0;
            foreach ($byA as [$h, $c]) { $hit += $h; $all += $c; }
            if ($all < $m['min_support']) continue;
            $cond = self::parse($key);
            foreach ($byA as $a => [$h, $c]) {
                // Действие против остальных действий в том же положении.
                $ho = $hit - $h; $co = $all - $c;
                if ($c < $m['min_support'] / 3 || $co < $m['min_support'] / 3) continue;
                $diff = $h / $c - $ho / $co;
                $p = $hit / $all;
                $z = $diff / sqrt(max(1e-9, $p * (1 - $p) * (1 / $c + 1 / $co)));
                if ($diff < $m['min_lift'] || $z < $m['propose_z'] || !$this->fresh($cond, (string)$a)) continue;
                $list[] = ['cond' => $cond, 'key' => $key, 'action' => (string)$a, 'rate' => $h / $c, 'base' => $ho / $co, 'n' => $all, 'z' => $z,
                    'score' => $z - $m['block_cost'] * count($cond)];
            }
        }
        usort($list, static fn($a, $b) => $b['score'] <=> $a['score']);
        // Одно положение — одна гипотеза за эпоху. Средство — цель — первыми (не больше prior_tests).
        $seen = []; $out = []; $np = 0;
        foreach ($this->priors() as $c) {
            if ($np >= $m['prior_tests'] || isset($seen[$c['key']]) || !$this->fresh($c['cond'], $c['action'])) continue;
            $seen[$c['key']] = true; $np++;
            $out[] = $c + ['rate' => 0.0, 'base' => 0.0, 'n' => 0, 'z' => 0.0, 'score' => 0.0, 'prior' => $c['kind']];
        }
        foreach ($list as $c) { if (count($out) >= $m['max_tests'] + $np) break; if (isset($seen[$c['key']])) continue; $seen[$c['key']] = true; $out[] = $c; }
        // 17. Успехов почти нет — обе стороны «к цели» парой (одна пара за эпоху).
        if ($this->lastRate < 0.2) {
            $flip = ['меньше' => 'больше', 'больше' => 'меньше'];
            foreach ($this->priors() as $c) {
                if ($c['kind'] !== 'approach') continue;
                $f = array_key_first($c['cond']); $v = $c['cond'][$f];
                if (!isset($flip[$v])) continue;
                $two = null;
                foreach ($this->priors() as $d) if ($d['kind'] === 'approach' && ($d['cond'][$f] ?? null) === $flip[$v] && count($d['cond']) === 1) { $two = $d; break; }
                if ($two === null || !$this->fresh($c['cond'], $c['action']) || !$this->fresh($two['cond'], $two['action'])) continue;
                $pk = 'pair:' . $c['key'] . '→' . $c['action'] . '+' . $two['key'] . '→' . $two['action'];
                if (isset($this->tries[$pk]) && $this->tries[$pk]['n'] >= $m['max_tries']) continue;
                $out[] = $c + ['rate' => 0.0, 'base' => 0.0, 'n' => 0, 'z' => 0.0, 'score' => 0.0, 'prior' => 'pair', 'also' => $two, 'pk' => $pk];
                break;
            }
        }
        return $out;
    }

    /**
     * 23. Курс на лучшее: запомнить лучший алгоритм, откатиться при надёжном ухудшении, при застое сменить способ поиска.
     * → true, если алгоритм заменён лучшим (откат).
     */
    private function course(int $e, float $rate, int $n): bool
    {
        $this->history[] = $rate;
        $b = $this->best;
        if ($b === null || $rate > $b['rate']) {
            $this->best = ['rate' => $rate, 'n' => $n, 'epoch' => $e, 'version' => $this->version, 'rules' => $this->rules];
            $this->mem?->pdo->prepare('REPLACE INTO rita_algo_best (env, rate, n, epoch, version, rules, at) VALUES (?, ?, ?, ?, ?, ?, ?)')
                ->execute([$this->env->name(), $rate, $n, $e, $this->version, json_encode($this->rules, JSON_UNESCAPED_UNICODE), date('c')]);
            if ($b !== null) $this->say(sprintf('Курс: мера %d %% — лучше прежней лучшей (%d %%, эпоха %d). Запоминаю этот алгоритм как лучший.', (int)round($rate * 100), (int)round($b['rate'] * 100), $b['epoch']));
            $this->flat = 0;
            return false;
        }
        // Надёжно хуже: разница больше двух стандартных ошибок двух мер.
        $se = sqrt($b['rate'] * (1 - $b['rate']) / max(1, $b['n']) + $rate * (1 - $rate) / max(1, $n));
        $rolled = false;
        $now = array_map(static fn($r) => $r['id'], $this->rules); $keep = array_map(static fn($r) => $r['id'], $b['rules']);
        // Тот же алгоритм — разница мер только шум попыток: откатывать не к чему.
        if ($b['rate'] - $rate > 2 * max($se, 1e-9) && $b['rules'] !== [] && $now !== $keep) {
            foreach (array_diff($now, $keep) as $id) $this->mem?->pdo->prepare("UPDATE rita_algo_rule SET status = 'retired', why = why || ' | снято откатом к лучшему' WHERE id = ?")->execute([$id]);
            foreach (array_diff($keep, $now) as $id) $this->mem?->pdo->prepare("UPDATE rita_algo_rule SET status = 'confirmed', why = why || ' | возвращено откатом к лучшему' WHERE id = ?")->execute([$id]);
            $this->rules = $b['rules']; $this->order();
            $this->say(sprintf('Курс: мера %d %% надёжно хуже лучшей (%d %%, эпоха %d; разница больше двух ошибок меры) — возвращаю лучший алгоритм.', (int)round($rate * 100), (int)round($b['rate'] * 100), $b['epoch']));
            $rolled = true;
        }
        // Застой: две эпохи без новой лучшей при мере ниже 90 % — сменить способ поиска (по кругу).
        if (++$this->flat >= 2 && $b['rate'] < 0.9) {
            $this->flat = 0; $this->course++;
            $m = &$this->method;
            $m['explore_flights'] = (int)min(400, round($m['explore_flights'] * 1.5));
            $m['prior_tests'] = min(4, $m['prior_tests'] + 1);
            $m['explore_eps'] = min(0.35, $m['explore_eps'] + 0.1);
            $m['min_support'] = max(100, (int)round($m['min_support'] * 0.7));
            $m['horizon'] = [20, 40, 10][$this->course % 3];
            unset($m);
            $this->say(sprintf('Курс: две эпохи без роста (лучшее — %d %%). Меняю способ поиска: опыта больше (%d мячей), проб наугад при правиле %d %%, гипотезе хватит %d шагов опоры, «средство — цель» до %d за эпоху, причину ищу за %d шагов до исхода.',
                (int)round($b['rate'] * 100), $this->method['explore_flights'], (int)round($this->method['explore_eps'] * 100), $this->method['min_support'], $this->method['prior_tests'], $this->method['horizon']));
        }
        return $rolled;
    }

    /** 22. Варианты горизонта прогноза для правил, которые на нём стоят (одна проверка за эпоху). */
    private function variants(): array
    {
        $byF = [];
        foreach ($this->rules as $r) foreach (array_keys($r['cond']) as $f) if (preg_match('/^(.*?)(\S+?)→(\d+)(.*)$/u', $f)) foreach ([...RitaBlocks::AHEAD] as $_) $byF[$f][$r['id']] = $r;
        foreach ($byF as $f => $rules) {
            preg_match_all('/→(\d+)/u', $f, $mm);
            foreach (RitaBlocks::AHEAD as $k) {
                $to = preg_replace('/→\d+/u', "→{$k}", $f, 1);
                if ($to === $f || !in_array($to, array_map(static fn($x) => $x['name'], $this->blocks->features), true)) continue;
                $tr = $this->tries['variant:' . $to] ?? null;
                if ($tr && ($tr['n'] >= $this->method['max_tries'] || ($tr['version'] ?? -1) === $this->version)) continue;
                $new = [];
                foreach ($rules as $r) { $c = $r['cond']; $v = $c[$f]; unset($c[$f]); $c[$to] = $v; $new[] = [$c, $r['action']]; }
                return [['from' => $f, 'to' => $to, 'replace' => array_keys($rules), 'rules' => $new]];
            }
        }
        return [];
    }

    /** Гипотеза новая: нет такого правила, общее правило уже не делает того же, отвергнутое — не сразу снова. */
    private function fresh(array $cond, string $action): bool
    {
        $key = self::key($cond);
        $t = $this->tries[$key . '→' . $action] ?? null;
        // Отвергнутое пересмотреть, когда изменился алгоритм (отказ был в другом окружении), или спустя retry_epochs.
        if ($t && ($t['n'] >= $this->method['max_tries'] || ($this->epoch - $t['epoch'] < $this->method['retry_epochs'] && ($t['version'] ?? -1) === $this->version))) return false;
        foreach ($this->rules as $r) {
            if ($r['key'] === $key) return false;
            $sub = array_intersect_assoc($r['cond'], $cond) === $r['cond'];
            if ($sub && $r['action'] === $action) return false;   // общее правило уже делает это
        }
        return true;
    }

    /** Варианты обобщения принятых правил. */
    private function generalize(): array
    {
        $out = [];
        $self = array_values(array_filter($this->rules, static fn($r) => $r['origin'] === 'self' && $r['blocks'] >= 1));
        $n = count($self);
        for ($i = 0; $i < $n; $i++) for ($j = $i + 1; $j < $n; $j++) {
            [$a, $b] = [$self[$i], $self[$j]];
            if ($a['action'] !== $b['action'] || $a['blocks'] !== $b['blocks'] || array_keys($a['cond']) != array_keys($b['cond'])) continue;
            $diff = array_keys(array_diff_assoc($a['cond'], $b['cond']));
            if (count($diff) !== 1) continue;
            $cond = $a['cond']; unset($cond[$diff[0]]);
            if (!$this->freshGeneral($cond, $a['action'])) continue;
            $out[] = ['cond' => $cond, 'action' => $a['action'], 'replace' => [$a['id'], $b['id']],
                'why' => sprintf('#%d и #%d ведут к одному действию и различаются только блоком «%s»', $a['id'], $b['id'], $diff[0])];
        }
        foreach ($self as $r) {
            if ($r['blocks'] < 2) continue;
            foreach (array_keys($r['cond']) as $drop) {
                $cond = $r['cond']; unset($cond[$drop]);
                if (!$this->freshGeneral($cond, $r['action'])) continue;
                $out[] = ['cond' => $cond, 'action' => $r['action'], 'replace' => [$r['id']], 'why' => sprintf('у #%d, может быть, лишний блок «%s»', $r['id'], $drop)];
            }
        }
        return $out;
    }

    private function freshGeneral(array $cond, string $action): bool
    {
        $key = self::key($cond);
        foreach ($this->rules as $r) if ($r['key'] === $key) return false;
        $t = $this->tries[$key . '→' . $action] ?? null;
        return !($t && ($t['n'] >= $this->method['max_tries'] || $this->epoch - $t['epoch'] < $this->method['retry_epochs']));
    }

    // ---- память и рассказ ------------------------------------------------------------------------------------------

    public function text(array $cond, string $action): string
    {
        if ($cond === []) return "иначе → {$action}";
        $p = [];
        foreach ($cond as $f => $v) $p[] = RitaBlocks::say($f, $v);
        return 'если ' . implode(' и ', $p) . " → {$action}";
    }

    /** Кадр для окна. */
    public function view(array $f): array { return $this->env->frame($f['state']); }

    /** Алгоритм словами, по шагам. */
    public function algorithmText(): string
    {
        $self = count(array_filter($this->rules, static fn($r) => $r['origin'] === 'self'));
        $lines = [sprintf('Алгоритм «%s», версия %d (правил %d: выведено Ритой %d, задано руками %d)', $this->env->title(), $this->version, count($this->rules), $self, count($this->rules) - $self)];
        $i = 0; $else = null;
        foreach ($this->rules as $r) {
            if ($r['cond'] === []) { $else = $r; continue; }
            $lines[] = sprintf('%d. %s%s   [#%d]', ++$i, $i > 1 ? 'иначе ' : '', $this->text($r['cond'], $r['action']), $r['id']);
        }
        $lines[] = $else ? sprintf('%d. иначе → %s   [#%d]', ++$i, $else['action'], $else['id']) : sprintf('%d. иначе → не знаю (пробую наугад)', ++$i);
        return implode("\n", $lines);
    }

    /** Алгоритм данными: блоки и правила — для переноса в другую систему. */
    public function algorithm(): array
    {
        $used = [];
        foreach ($this->rules as $r) foreach (array_keys($r['cond']) as $f) $used[$f] = true;
        $blocks = array_values(array_filter($this->blocks->features, static fn($f) => isset($used[$f['name']])));
        return ['format' => 'rita-algo/1', 'env' => $this->env->name(), 'version' => $this->version, 'blocks' => $blocks,
            'rules' => array_map(static fn($r) => ['id' => $r['id'], 'when' => $r['cond'], 'do' => $r['action'], 'origin' => $r['origin']], $this->rules),
            'else' => 'наугад'];
    }

    private function sayBlocks(): void
    {
        $kept = array_map(static fn($f) => $f['name'], $this->blocks->features);
        $this->say('Смотрю на величины игры и собираю блоки-условия. Различают положения: ' . implode('; ', $kept) . '.');
        if ($this->blocks->dropped) $this->say('Отбрасываю: ' . implode('; ', array_map(static fn($d) => "{$d['name']} — {$d['why']}", $this->blocks->dropped)) . '.');
        $this->say('Мои руки: ' . $this->effectsText() . '.');
        if ($this->blocks->rates) $this->say('Думаю наперёд: ' . implode('; ', array_map(static fn($r) => "{$r[1]} — скорость изменения {$r[0]}", $this->blocks->rates)) . ' — строю прогнозы.');
        if (!$this->mem) return;
        $q = $this->mem->pdo->prepare('REPLACE INTO rita_algo_block (env, name, kept, why) VALUES (?, ?, ?, ?)');
        foreach ($kept as $k) $q->execute([$this->env->name(), $k, 1, 'различает положения']);
        foreach ($this->blocks->dropped as $d) $q->execute([$this->env->name(), $d['name'], 0, $d['why']]);
    }

    private int $tmpId = 0;

    private function store(array $cond, string $action, string $status, string $kind, float $base, float $with, int $n, string $why, ?string $parent = null): int
    {
        if (!$this->mem) return ++$this->tmpId;
        $this->mem->pdo->prepare('INSERT INTO rita_algo_rule (env, cond, action, blocks, origin, status, kind, base, with_rule, n, why, parent, epoch, decided, at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$this->env->name(), self::key($cond), $action, count($cond), 'self', $status, $kind, $base, $with, $n, $why, $parent, $this->epoch, $this->epoch, date('c')]);
        return (int)$this->mem->pdo->lastInsertId();
    }

    private function retire(int $id, string $why): void
    {
        $this->rules = array_values(array_filter($this->rules, static fn($r) => $r['id'] !== $id));
        $this->mem?->pdo->prepare("UPDATE rita_algo_rule SET status = 'retired', why = why || ' | снято: ' || ?, decided = ? WHERE id = ?")->execute([$why, $this->epoch, $id]);
    }

    private function save(array $sum): void
    {
        if (!$this->mem) return;
        $pdo = $this->mem->pdo;
        $pdo->beginTransaction();
        $pdo->prepare('REPLACE INTO rita_algo_epoch (env, epoch, hit, n, rate, coverage, rules, self_rules, hand_rules, tested, accepted, rejected, version, balls, at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$sum['env'], $sum['epoch'], $sum['hit'], $sum['n'], $sum['rate'], $sum['coverage'], $sum['rules'], $sum['self'], $sum['hand'],
                $sum['tested'], $sum['accepted'], $sum['rejected'], $sum['version'], $sum['balls'], date('c')]);
        $q = $pdo->prepare('INSERT INTO rita_algo_log (env, epoch, at, text) VALUES (?, ?, ?, ?)');
        foreach ($this->log as $t) $q->execute([$sum['env'], $sum['epoch'], date('c'), $t]);
        if ($sum['changed']) $pdo->prepare('REPLACE INTO rita_algo_version (env, version, epoch, algo, text, at) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$sum['env'], $this->version, $sum['epoch'], json_encode($this->algorithm(), JSON_UNESCAPED_UNICODE), $this->algorithmText(), date('c')]);
        $pdo->commit();
    }

    /** Журнал последней эпохи (в памяти). */
    public function lastLog(): array { return $this->log; }

    /** Отчёт из памяти: эпохи, правила по статусам, журнал. */
    public static function report(RitaMemory $m, string $env, int $logTail = 40): array
    {
        self::ensure($m);
        $q = $m->pdo->prepare('SELECT epoch, hit, n, rate, coverage, rules, self_rules, hand_rules, tested, accepted, rejected, version, balls FROM rita_algo_epoch WHERE env = ? ORDER BY epoch');
        $q->execute([$env]); $epochs = $q->fetchAll();
        $q = $m->pdo->prepare('SELECT id, cond, action, blocks, origin, status, kind, base, with_rule, n, why, epoch FROM rita_algo_rule WHERE env = ? ORDER BY id');
        $q->execute([$env]); $rules = $q->fetchAll();
        $q = $m->pdo->prepare('SELECT epoch, text FROM rita_algo_log WHERE env = ? ORDER BY id DESC LIMIT ' . max(1, $logTail));
        $q->execute([$env]); $log = array_reverse($q->fetchAll());
        $q = $m->pdo->prepare('SELECT version, epoch, text FROM rita_algo_version WHERE env = ? ORDER BY version DESC LIMIT 1');
        $q->execute([$env]); $ver = $q->fetch() ?: null;
        $count = [];
        foreach ($rules as $r) { $k = $r['status'] . ':' . $r['origin']; $count[$k] = ($count[$k] ?? 0) + 1; }
        return ['env' => $env, 'epochs' => $epochs, 'rules' => $rules, 'count' => $count, 'algorithm' => $ver, 'log' => $log,
            'self_confirmed' => $count['confirmed:self'] ?? 0, 'hand_confirmed' => $count['confirmed:hand'] ?? 0];
    }
}

/**
 * Слепая проверка: та же среда, но у величин и действий случайные имена («в3», «д1»). Если Рита учится так же, значит,
 * слова «мяч» и «влево» ей ничего не подсказывают — она выводит правила только из чисел и исходов.
 */
final class RitaBlindEnv implements RitaEnv
{
    private array $sensorName = [];
    private array $act = [];

    public function __construct(private RitaEnv $env, int $seed = 7)
    {
        $r = new RitaRng($seed);
        $names = array_keys($env->sensors($env->reset(1)));
        $shuffle = static function (array $a) use ($r): array { for ($i = count($a) - 1; $i > 0; $i--) { $j = $r->int($i + 1); [$a[$i], $a[$j]] = [$a[$j], $a[$i]]; } return $a; };
        foreach ($shuffle($names) as $i => $n) $this->sensorName[$n] = 'в' . ($i + 1);
        foreach ($shuffle($env->actions()) as $i => $a) $this->act['д' . ($i + 1)] = $a;
    }

    public function name(): string { return $this->env->name() . '-blind'; }
    public function title(): string { return $this->env->title() . ' вслепую'; }
    public function actions(): array { $a = array_keys($this->act); sort($a); return $a; }
    public function reset(int $seed): array { return $this->env->reset($seed); }
    public function sensors(array $s): array
    {
        $out = [];
        foreach ($this->env->sensors($s) as $n => [$v, $u]) $out[$this->sensorName[$n]] = [$v, $u === 'name' ? 'name' : 'число'];
        ksort($out);
        return $out;
    }
    public function step(array $s, string $action): array { return $this->env->step($s, $this->act[$action]); }
    public function frame(array $s): array { return $this->env->frame($s); }
    /** Что значили имена (для отчёта человеку, Рите не показывается). */
    public function legend(): array { return ['величины' => array_flip($this->sensorName), 'действия' => $this->act]; }
}
