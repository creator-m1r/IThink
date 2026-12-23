<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../perception/RitaPerceive.php';
require_once __DIR__ . '/../../competences/math/RitaMathMind.php';

/**
 * Коннекторы представлений (Rita/docs/39-COMPREHEND.md, раздел 3): одна сущность — много представлений в слоях.
 *
 *   сущность op:plus ── ru «плюс», «прибавить» ── en «plus» ── sym «+» ── glyph «+»
 *   сущность op:pow2 ── ru «в квадрате» ── en «squared» ── sym «^2» ── glyph «²»
 *
 * Слой — способ записи смысла: язык (ru, en), символьная запись формулы (sym), графическая запись для человека (glyph).
 * Перевод текста из слоя в слой идёт через сущность: форма слоя → сущность → форма другого слоя; числа — сущности
 * num:<значение> (цифрами или словами), неизвестное уравнения — var:x. Строки коннекторов — rita_connector
 * (Rita/kb/99-brain-comprehend.sql); в коде — только порядок сопоставления (длинная форма раньше короткой).
 */
final class RitaConnect
{
    /** @var array<string, array<string, list<string>>> слой → сущность → формы (первая — основная) */
    private array $forms = [];
    /** @var array<string, list<array{words: list<string>, concept: string}>> слой → формы словами, длинные раньше */
    private array $phrases = [];

    /** @var array<string, list<array{words: list<string>, concept: string}>> слой → первое слово → фразы (тот же порядок, что в $phrases) */
    private array $byFirst = [];
    /** @var array<string, string> «слой␟слова» → сущность (первая в порядке $phrases) — для find */
    private array $exact = [];
    /** @var list<string> слои в прежнем порядке (по первой строке в ORDER BY concept, layer, n) */
    private array $layerOrder = [];
    /** @var array<string, true> большие слои, которые читаются по первому слову, а не целиком */
    private array $lazy = [];
    /** Разобранные коннекторы памяти: поколение таблицы и разобранное — общие для всех экземпляров (D-673m). */
    private static array $cache = [];

    /** Слой больше этого числа строк и весь в ASCII без краевых пробелов — читается по первому слову (lower() SQLite = fold). */
    private const LAZY_MIN = 500;

    public function __construct(private RitaMemory $mem)
    {
        // Коннекторов ~13 тыс., почти все — слой en. Малые слои разбираются целиком и один раз на поколение таблицы;
        // большой слой — только фразы с первым словом из текста (точечный запрос по индексу), а не все строки на каждый
        // процесс (D-673m). Порядок выбора тот же: слои — в прежнем порядке, фразы слоя — длинные раньше.
        $key = spl_object_id($mem);
        $gen = $mem->tableGen('rita_connector');
        if (isset(self::$cache[$key]) && self::$cache[$key]['gen'] === $gen) { $this->restore(self::$cache[$key]); return; }
        try {
            $sqlite = $mem->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
            $odd = $sqlite ? "SUM(form GLOB '*[^ -~]*' OR form <> trim(form) OR instr(form, char(9)) > 0)" : 'COUNT(*)';
            foreach ($mem->rows("SELECT layer, COUNT(*) AS n, {$odd} AS odd, MIN(concept) AS mc FROM rita_connector GROUP BY layer ORDER BY mc, layer") as $r) {
                $this->layerOrder[] = (string)$r['layer'];
                if ($sqlite && (int)$r['n'] > self::LAZY_MIN && (int)$r['odd'] === 0) $this->lazy[(string)$r['layer']] = true;
            }
            // Индекс для чтения по первому слову — один раз; CREATE через exec сдвигает поколение всех таблиц, поэтому
            // только если его ещё нет.
            if ($this->lazy !== [] && $mem->value("SELECT 1 FROM sqlite_master WHERE type = 'index' AND name = 'rita_connector_lower'") === null) {
                $mem->exec('CREATE INDEX IF NOT EXISTS rita_connector_lower ON rita_connector (layer, lower(form))');
                $gen = $mem->tableGen('rita_connector');
            }
            $eager = array_values(array_diff($this->layerOrder, array_keys($this->lazy)));
            $rows = $eager === [] ? [] : $mem->rows('SELECT concept, layer, form FROM rita_connector WHERE layer IN (' . implode(',', array_fill(0, count($eager), '?')) . ') ORDER BY concept, layer, n', $eager);
        } catch (Throwable) { $rows = []; }
        foreach ($rows as $r) {
            $this->forms[(string)$r['layer']][(string)$r['concept']][] = (string)$r['form'];
            $this->phrases[(string)$r['layer']][] = ['words' => preg_split('/\s+/u', self::fold((string)$r['form'])) ?: [], 'concept' => (string)$r['concept']];
        }
        foreach ($this->phrases as &$list) usort($list, fn($a, $b) => count($b['words']) <=> count($a['words']));
        unset($list);
        // Указатель по первому слову: фраза может совпасть, только если её первое слово — слово текста; порядок внутри
        // слоя прежний (длинные раньше), поэтому выбор concepts() тот же, что при полном переборе.
        foreach ($this->phrases as $layer => $list) foreach ($list as $p) {
            $this->byFirst[$layer][(string)($p['words'][0] ?? '')][] = $p;
            $this->exact[$layer . "\x1f" . implode("\x1f", $p['words'])] ??= $p['concept'];
        }
        $this->save($gen);
    }

    private function save(string $gen): void
    {
        if (count(self::$cache) > 4) self::$cache = [];
        self::$cache[spl_object_id($this->mem)] = ['gen' => $gen, 'forms' => $this->forms, 'phrases' => $this->phrases, 'byFirst' => $this->byFirst,
            'exact' => $this->exact, 'order' => $this->layerOrder, 'lazy' => $this->lazy];
    }

    private function restore(array $c): void
    {
        [$this->forms, $this->phrases, $this->byFirst, $this->exact, $this->layerOrder, $this->lazy] = [$c['forms'], $c['phrases'], $c['byFirst'], $c['exact'], $c['order'], $c['lazy']];
    }

    /** Фразы большого слоя с этим первым словом — по запросу, в порядке полного разбора; запоминаются для процесса. */
    private function lazyFirst(string $layer, string $first): array
    {
        if (isset($this->byFirst[$layer][$first])) return $this->byFirst[$layer][$first];
        $list = [];
        try {
            foreach ($this->mem->rows('SELECT concept, form FROM rita_connector WHERE layer = ? AND (lower(form) = ? OR (lower(form) >= ? AND lower(form) < ?)) ORDER BY concept, layer, n',
                    [$layer, $first, $first . ' ', $first . '!']) as $r) {
                $words = preg_split('/\s+/u', self::fold((string)$r['form'])) ?: [];
                if ((string)($words[0] ?? '') === $first) $list[] = ['words' => $words, 'concept' => (string)$r['concept']];
            }
        } catch (Throwable) {}
        usort($list, fn($a, $b) => count($b['words']) <=> count($a['words']));
        $this->byFirst[$layer][$first] = $list;
        $key = spl_object_id($this->mem);
        if (isset(self::$cache[$key])) self::$cache[$key]['byFirst'][$layer][$first] = $list;
        return $list;
    }

    /** Формы сущности в слое (первая — основная); большой слой — по запросу. */
    private function formsOf(string $layer, string $concept): array
    {
        if (!isset($this->lazy[$layer])) return $this->forms[$layer][$concept] ?? [];
        if (!isset($this->forms[$layer]) || !array_key_exists($concept, $this->forms[$layer])) {
            try { $f = array_map('strval', array_column($this->mem->rows('SELECT form FROM rita_connector WHERE concept = ? AND layer = ? ORDER BY n', [$concept, $layer]), 'form')); }
            catch (Throwable) { $f = []; }
            $this->forms[$layer][$concept] = $f;
        }
        return $this->forms[$layer][$concept];
    }

    public static function fold(string $s): string { return str_replace('ё', 'е', mb_strtolower(trim($s))); }

    /** Слои, в которых записана сущность. */
    public function layers(string $concept): array
    {
        $out = [];
        foreach ($this->layerOrder as $layer) if (($f = $this->formsOf($layer, $concept)) !== []) $out[$layer] = $f;
        return $out;
    }

    /** Основная форма сущности в слое. */
    public function form(string $concept, string $layer): ?string
    {
        if (preg_match('/^num:(.+)$/', $concept, $m)) return $layer === 'glyph' ? str_replace('.', ',', $m[1]) : $m[1];
        return $this->formsOf($layer, $concept)[0] ?? null;
    }

    /**
     * Текст слоя → последовательность сущностей. Числа (цифрами и словами) — num:<значение>; слово без коннектора —
     * word:<слово>. Языковые слои пробуются все, если $layer = null.
     * @return list<array{concept: string, src: string}>
     */
    public function concepts(string $text, ?string $layer = null): array
    {
        $layers = $layer !== null ? [$layer] : array_values(array_filter($this->layerOrder, fn($l) => !in_array($l, ['ru_verb', 'ru_swap'], true)));
        $toks = RitaMathMind::tokens($text);
        // Слова текста нормализуются один раз (прежде — заново при каждом сравнении с каждой фразой).
        $folded = array_map(fn($t) => ($t['t'] ?? '') === 'word' ? self::fold((string)$t['low']) : null, $toks);
        $out = [];
        for ($i = 0; $i < count($toks); $i++) {
            $t = $toks[$i];
            if ($t['t'] === 'num') { $out[] = ['concept' => 'num:' . self::numText($t['v']), 'src' => (string)$t['src']]; continue; }
            if ($t['t'] === 'var') { $out[] = ['concept' => 'var:x', 'src' => (string)$t['src']]; continue; }
            if (in_array($t['t'], ['op', 'eq', 'lp', 'rp', 'pct'], true)) {
                // Знак со следующим числом — одна запись слоя: «^2» — вторая степень.
                if (($toks[$i + 1]['t'] ?? '') === 'num' && ($c2 = $this->find('sym', [(string)$t['v'] . $toks[$i + 1]['src']])) !== null) { $out[] = ['concept' => $c2, 'src' => $t['src'] . $toks[$i + 1]['src']]; $i++; continue; }
                $c = $this->find('sym', [(string)$t['v']]);
                $out[] = ['concept' => $c ?? 'sym:' . $t['v'], 'src' => (string)$t['src']];
                continue;
            }
            if ($t['t'] !== 'word') { $out[] = ['concept' => 'mark:' . $t['v'], 'src' => (string)$t['src']]; continue; }
            $best = null;
            $first = $folded[$i];
            foreach ($layers as $l) foreach (isset($this->lazy[$l]) ? $this->lazyFirst($l, $first) : ($this->byFirst[$l][$first] ?? []) as $p) {
                $n = count($p['words']);
                if ($best !== null && $n <= $best[1]) continue;
                $ok = true;
                for ($k = 1; $k < $n; $k++) if (($toks[$i + $k]['t'] ?? '') !== 'word' || $folded[$i + $k] !== $p['words'][$k]) { $ok = false; break; }
                if ($ok) $best = [$p['concept'], $n];
            }
            if ($best !== null) {
                $out[] = ['concept' => $best[0], 'src' => implode(' ', array_map(fn($x) => $x['src'], array_slice($toks, $i, $best[1])))];
                $i += $best[1] - 1;
                continue;
            }
            $out[] = ['concept' => 'word:' . self::fold((string)$t['low']), 'src' => (string)$t['src']];
        }
        return $out;
    }

    private function find(string $layer, array $words): ?string
    {
        $w = array_map([self::class, 'fold'], $words);
        if (isset($this->lazy[$layer])) { foreach ($this->lazyFirst($layer, (string)($w[0] ?? '')) as $p) if ($p['words'] === $w) return $p['concept']; return null; }
        return $this->exact[$layer . "\x1f" . implode("\x1f", $w)] ?? null;
    }

    /** Перевод текста в другой слой через сущности; слово без коннектора остаётся как было (или пропускается при $strict). */
    public function transform(string $text, string $to, ?string $from = null, bool $strict = false): string
    {
        $parts = [];
        foreach ($this->concepts($text, $from) as $c) {
            $f = $this->form($c['concept'], $to);
            if ($f === null) { if (!$strict && !str_starts_with($c['concept'], 'mark:')) $parts[] = $c['src']; continue; }
            $parts[] = $f;
        }
        return self::join($parts, $to);
    }

    /**
     * Формула из речи на любом языке: «x в квадрате минус 9 равно нулю», «two plus three» → «x^2 - 9 = 0», «2 + 3».
     * Берётся самый длинный связный кусок из чисел, неизвестного и действий; в нём должно быть действие или равенство.
     * → { sym, glyph, eq: bool, var: bool } или null
     */
    public function formula(string $text): ?array
    {
        $cs = $this->prefixOps($this->concepts($text));
        $isPart = fn(array $c) => str_starts_with($c['concept'], 'num:') || str_starts_with($c['concept'], 'var:') || str_starts_with($c['concept'], 'op:');
        $runs = []; $cur = [];
        foreach ($cs as $c) {
            if ($isPart($c)) { $cur[] = $c; continue; }
            if ($cur !== []) { $runs[] = $cur; $cur = []; }
        }
        if ($cur !== []) $runs[] = $cur;
        usort($runs, fn($a, $b) => count($b) <=> count($a));
        $run = $runs[0] ?? [];
        $ops = array_filter($run, fn($c) => str_starts_with($c['concept'], 'op:'));
        $nums = array_filter($run, fn($c) => str_starts_with($c['concept'], 'num:') || str_starts_with($c['concept'], 'var:'));
        if ($ops === [] || $nums === []) return null;
        // Действие с «на» в слое речи («умножить на») уже съедено коннектором; одиночное действие в конце — обрыв.
        while ($run !== [] && str_starts_with(end($run)['concept'], 'op:') && !in_array(end($run)['concept'], ['op:pow2', 'op:pow3', 'op:percent', 'op:rp'], true)) array_pop($run);
        if ($run === []) return null;
        $sym = self::join(array_map(fn($c) => (string)$this->form($c['concept'], 'sym'), $run), 'sym');
        $glyph = self::join(array_map(fn($c) => (string)$this->form($c['concept'], 'glyph'), $run), 'glyph');
        $concepts = array_column($run, 'concept');
        // Речь: хоть одно действие, равенство или число записано словом, а не знаком.
        $spoken = array_filter($run, fn($c) => preg_match('/\p{L}{2,}/u', (string)$c['src']) === 1) !== [];
        return ['sym' => $sym, 'glyph' => $glyph, 'eq' => in_array('op:eq', $concepts, true), 'var' => in_array('var:x', $concepts, true), 'concepts' => $concepts, 'spoken' => $spoken];
    }

    /**
     * Действие перед числами («раздели 36 на 4», «умножь 7 на 8», «вычти 3 из 10», «прибавь 2 к 5»): глагол-действие слоя
     * ru_verb (повелительное), число, предлог, число → число, действие, число. Предлог порядка (rita_connector слой
     * ru_swap: «из», «к») меняет операнды местами: «вычти 3 из 10» — 10 − 3.
     */
    private function prefixOps(array $cs): array
    {
        $verb = []; foreach ($this->phrases['ru_verb'] ?? [] as $p) $verb[implode(' ', $p['words'])] = $p['concept'];
        if ($verb === []) return $cs;
        $swap = []; foreach ($this->phrases['ru_swap'] ?? [] as $p) $swap[implode(' ', $p['words'])] = true;
        $out = [];
        for ($i = 0; $i < count($cs); $i++) {
            $c = $cs[$i];
            $w = str_starts_with($c['concept'], 'word:') ? substr($c['concept'], 5) : null;
            $a = $cs[$i + 1] ?? null; $pr = $cs[$i + 2] ?? null; $b = $cs[$i + 3] ?? null;
            if ($w !== null && isset($verb[$w]) && $a !== null && $b !== null && str_starts_with($a['concept'], 'num:') && str_starts_with($b['concept'], 'num:') && str_starts_with((string)$pr['concept'], 'word:')) {
                $op = ['concept' => $verb[$w], 'src' => $c['src']];
                $sw = isset($swap[substr((string)$pr['concept'], 5)]);
                array_push($out, ...($sw ? [$b, $op, $a] : [$a, $op, $b]));
                $i += 3;
                continue;
            }
            $out[] = $c;
        }
        return $out;
    }

    /** Графическая запись символьной: «x^2 - 9 = 0» → «x² − 9 = 0». */
    public function glyph(string $sym): string { return $this->transform($sym, 'glyph', 'sym'); }

    private static function join(array $parts, string $layer): string
    {
        $s = '';
        foreach ($parts as $p) {
            if ($p === '') continue;
            $tight = $s !== '' && (preg_match('/^(\^|²|³|%|\))/u', $p) || preg_match('/(\(|√)$/u', $s) || (preg_match('/\d$/u', $s) && preg_match('/^[a-zх]/u', $p)));
            $s .= ($s === '' || $tight ? '' : ' ') . $p;
        }
        return $s;
    }

    private static function numText(array $v): string
    {
        if ($v[1] === 1) return (string)$v[0];
        $d = $v[0] / $v[1];
        return abs($d * 1e6 - round($d * 1e6)) < 1e-6 ? rtrim(rtrim(number_format($d, 6, '.', ''), '0'), '.') : "{$v[0]}/{$v[1]}";
    }
}
