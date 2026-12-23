<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaSpecCheck.php';

/**
 * Понимание инженерного задания по данным областей (Rita/docs/83-ENG-SPEC.md, D-431m; порт eng.spec).
 * Тот же порядок, что в Rita/js/rita-designer.mjs: слово области → величины по образцам cue → единица после числа →
 * свободное число по словам названия величины.
 *
 * Слова, образцы, единицы и служебные буквы — строки SQL (rita_design_domain.words, rita_design_var.cue/title/unit,
 * rita_si_unit, rita_unit_alias, rita_order word.fold/word.vowel/unit.of). В PHP только порядок.
 */
final class RitaSpec
{
    /** @var array<string,string>|null */
    private ?array $fold = null;
    private ?string $vowels = null;
    private ?string $of = null;
    private ?string $gen = null;
    /** @var array<string,array{op:string,pair:int}>|null слово границы → знак и признак пары */
    private ?array $bounds = null;

    public function __construct(private RitaMemory $mem) {}

    /** Служебные буквы и слова — данные; кэш по поколению таблицы. */
    private function data(): void
    {
        $gen = $this->mem->tableGen('rita_order');
        if ($this->gen === $gen) return;
        $this->gen = $gen;
        $this->fold = [];
        $this->vowels = '';
        $this->of = '';
        $this->bounds = [];
        try {
            foreach ($this->mem->rows('SELECT word, op, pair FROM rita_spec_bound ORDER BY word') as $b)
                $this->bounds[(string)$b['word']] = ['op' => (string)$b['op'], 'pair' => (int)$b['pair']];
        } catch (Throwable) { $this->bounds = []; }
        foreach ($this->mem->rows("SELECT tbl, key_name, dir FROM rita_order WHERE version = 1 AND tbl IN ('word.fold', 'word.vowel', 'unit.of') ORDER BY tbl, n") as $r) {
            if ((string)$r['tbl'] === 'word.fold') $this->fold[(string)$r['key_name']] = (string)$r['dir'];
            elseif ((string)$r['tbl'] === 'word.vowel') $this->vowels .= (string)$r['dir'];
            else $this->of = (string)$r['dir'];
        }
    }

    private function norm(string $s): string
    {
        $this->data();
        return strtr(mb_strtolower($s), $this->fold ?? []);
    }

    /** Основа слова области: конечная гласная длинного слова отбрасывается. */
    private function stemWord(string $w): string
    {
        $this->data();
        $last = mb_substr($w, -1);
        return mb_strlen($w) >= 5 && $last !== '' && mb_strpos((string)$this->vowels, $last) !== false ? mb_substr($w, 0, -1) : $w;
    }

    /** Основа слова из названия: слова от пяти букв, обрезанные на две. */
    private function titleStems(string $title): array
    {
        $out = [];
        foreach (preg_split('/[^\p{Cyrillic}\p{Latin}]+/u', $this->norm($title), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $w)
            if (mb_strlen($w) >= 5) $out[] = mb_substr($w, 0, max(4, mb_strlen($w) - 2));
        return $out;
    }

    /** Окончание в образце — любые буквы: «давлен[иея]*» ловит «давлением». */
    private function looseCue(string $cue): string
    {
        return (string)preg_replace('/\[\p{Cyrillic}+\]\*/u', '[\p{Cyrillic}]*', $this->norm($cue));
    }

    /** Деление записи единицы: последний «/» или служебное слово из данных. */
    private function unitSplit(string $name): array
    {
        $this->data();
        $of = trim((string)$this->of);
        $pattern = '/\/(?=[^\/]*$)/u';
        if ($of !== '') $pattern = '/\s+' . preg_quote($of, '/') . '\s+|\/(?=[^\/]*$)/u';
        return preg_split($pattern, $name) ?: [];
    }

    /** Однозначная запись единицы по нижнему регистру: «н·м» → «Н·м»; несколько хозяев или нет — null. */
    private function unitCased(string $name): ?string
    {
        if ($this->casedUnits === null) {
            $this->casedUnits = []; $dup = [];
            foreach ($this->mem->rows('SELECT form FROM rita_si_unit') as $r) {
                $f = (string)$r['form']; $k = mb_strtolower($f);
                if (isset($this->casedUnits[$k]) && $this->casedUnits[$k] !== $f) $dup[$k] = true;
                $this->casedUnits[$k] = $f;
            }
            foreach (array_keys($dup) as $k) unset($this->casedUnits[$k]);
        }
        return $this->casedUnits[mb_strtolower($name)] ?? null;
    }

    private ?array $casedUnits = null;

    /** Запись единицы → {dim: {основа: степень}, f: множитель}; null — не разобрана. */
    private function unitOf(string $src, bool $base = false, int $depth = 0): ?array
    {
        $u = trim($src);
        if ($u === '' || $depth > 4) return null;
        $alias = $this->mem->value('SELECT same FROM rita_unit_alias WHERE form = ?', [$u]);
        $name = $alias === null || $alias === '' ? $u : (string)$alias;
        $row = $this->mem->row('SELECT base, num, den FROM rita_si_unit WHERE form = ?', [$name]);
        // Текст задания приходит в нижнем регистре («н·м»): запись без учёта регистра — только однозначная
        // (у «нм» два хозяина — нанометр и ньютон-метр без точки, такую не угадываем) (D-483m).
        if ($row === null && $alias === null && ($cased = $this->unitCased($name)) !== null && $cased !== $name) return $this->unitOf($cased, $base, $depth + 1);
        $atoms = $base || $row !== null;
        $parts = $this->unitSplit($name);
        if ($row !== null && (string)$row['base'] !== $name) {
            $b = $this->unitOf((string)$row['base'], true, $depth + 1);
            return $b === null ? null : ['dim' => $b['dim'], 'f' => $b['f'] * ((int)$row['num'] / max(1, (int)$row['den']))];
        }
        if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') {
            $a = $this->unitOf($parts[0], $atoms, $depth + 1); $b = $this->unitOf($parts[1], $atoms, $depth + 1);
            return $a === null || $b === null ? null : self::mul($a, $b, -1);
        }
        if (preg_match('/[·*]/u', $name)) {
            $acc = ['dim' => [], 'f' => 1.0];
            foreach (preg_split('/[·*]/u', $name) ?: [] as $p) {
                $x = $this->unitOf($p, $atoms, $depth + 1);
                if ($x === null) return null;
                $acc = self::mul($acc, $x);
            }
            return $acc;
        }
        if ($row === null && preg_match('/^(.+?)([²³23])$/u', $name, $m)) {
            $b = $this->unitOf($m[1], $base, $depth + 1);
            if ($b === null) return null;
            $n = in_array($m[2], ['²', '2'], true) ? 2 : 3;
            return ['dim' => array_map(static fn($e) => $e * $n, $b['dim']), 'f' => $b['f'] ** $n];
        }
        if ($row !== null || $base) return ['dim' => [$name => 1], 'f' => $row === null ? 1.0 : (int)$row['num'] / max(1, (int)$row['den'])];
        return null;
    }

    private static function mul(array $a, array $b, int $sign = 1): array
    {
        $dim = $a['dim'];
        foreach ($b['dim'] as $k => $v) { $dim[$k] = ($dim[$k] ?? 0) + $sign * $v; if ($dim[$k] === 0) unset($dim[$k]); }
        return ['dim' => $dim, 'f' => $a['f'] * ($b['f'] ** $sign)];
    }

    private static function sameDim(array $a, array $b): bool
    {
        if (count($a['dim']) !== count($b['dim'])) return false;
        foreach ($a['dim'] as $k => $v) if (($b['dim'][$k] ?? null) !== $v) return false;
        return true;
    }

    /** Единица сразу после числа: «т/ч», «кВт», «м3», «метров» — длинное первым. */
    private function unitAfter(string $text, int $at): ?array
    {
        $this->data();
        $of = trim((string)$this->of);
        $tail = $of === '' ? '' : '(?:\s+' . preg_quote($of, '/') . '\s+[\p{Cyrillic}\p{Latin}]+)?';
        if (!preg_match('/^\s*([\p{Cyrillic}\p{Latin}]+[²³23]?(?:[\/·*][\p{Cyrillic}\p{Latin}]+[²³23]?)*' . $tail . ')/u', substr($text, $at), $m)) return null;
        $words = $m[1];
        $cands = [$words];
        if ($of !== '') $cands[] = (string)preg_replace('/\s+' . preg_quote($of, '/') . '\s+[\p{Cyrillic}\p{Latin}]+$/u', '', $words);
        foreach ($cands as $cand) {
            $u = $this->unitOf($cand);
            if ($u !== null && $u['dim'] !== []) { $u['raw'] = $cand; return $u; }
        }
        return null;
    }

    /** Запись величины человеку: число как он назвал и его единица (запятая → точка). */
    private function rawText(float $value, ?array $said): string
    {
        $s = $value === (float)(int)$value ? (string)(int)$value : (string)$value;
        $u = (string)($said['raw'] ?? '');
        return $u === '' ? $s : $s . ' ' . $u;
    }

    /** Слово границы перед числом: «до 8», «не более 8» → знак; null — число точное. */
    private function boundBefore(string $low, int $at): ?array
    {
        $this->data();
        if (($this->bounds ?? []) === []) return null;
        $words = array_keys($this->bounds);
        usort($words, static fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        $alt = implode('|', array_map(static fn($w) => preg_quote((string)$w, '/'), $words));
        $head = substr($low, max(0, $at - 40), min(40, $at));
        if (!preg_match('/(?:^|[^\p{L}])(' . $alt . ')\s*$/u', $head, $m)) return null;
        return ['word' => $m[1], 'op' => $this->bounds[$m[1]]['op'], 'pair' => $this->bounds[$m[1]]['pair']];
    }

    /** Верхний предел пары «до B» сразу после числа: → {value, at, word} или null. */
    private function pairUpper(string $low, int $from): ?array
    {
        $this->data();
        $words = [];
        foreach (($this->bounds ?? []) as $w => $b) if ($b['pair'] === 0 && $b['op'] === '<=') $words[] = (string)$w;
        if ($words === []) return null;
        usort($words, static fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        $alt = implode('|', array_map(static fn($w) => preg_quote((string)$w, '/'), $words));
        $tail = substr($low, $from, 40);
        if (!preg_match('/^[^\d]{0,12}?(?:^|[^\p{L}])(' . $alt . ')\s*(\d+(?:[.,]\d+)?)/u', $tail, $m, PREG_OFFSET_CAPTURE)) return null;
        return ['word' => $m[1][0], 'value' => (float)str_replace(',', '.', $m[2][0]), 'at' => $from + $m[2][1]];
    }

    /** Число в названной единице: совпала размерность — перевод, иная — null, не названа — как есть. */
    private function inUnit(float $value, ?array $said, string $varUnit): ?float
    {
        if ($said === null) return $value;
        $want = $this->unitOf($varUnit);
        if ($want === null) return $value;
        return self::sameDim($said, $want) ? $value * $said['f'] / $want['f'] : null;
    }

    /**
     * Реплика → {domain, title, given} или null, если область не узнана.
     * @return array{domain: string, title: string, given: array<string, float|string>}|null
     */
    public function understand(string $text): ?array
    {
        $this->data();
        $low = $this->norm($text);
        $domains = $this->mem->rows('SELECT domain, kind, title, words FROM rita_design_domain ORDER BY domain');
        if ($domains === []) return null;
        $wordsOf = []; $df = [];
        foreach ($domains as $d) {
            $ws = [];
            foreach (array_filter(array_map('trim', explode(',', (string)$d['words'])), static fn($w) => $w !== '') as $w) $ws[] = $this->stemWord($this->norm($w));
            foreach ($this->titleStems((string)$d['title']) as $w) $ws[] = $w;
            $ws = array_values(array_unique(array_filter($ws)));
            $wordsOf[(string)$d['domain']] = $ws;
            foreach ($ws as $w) $df[$w] = ($df[$w] ?? 0) + 1;
        }
        $best = null; $top = 0.0; $first = PHP_INT_MAX; $size = PHP_INT_MAX;
        foreach ($domains as $d) {
            $id = (string)$d['domain']; $ws = $wordsOf[$id];
            $hit = array_values(array_filter($ws, fn($w) => mb_strpos($low, $w) !== false));
            if ($hit === []) continue;
            $score = 0.0;
            foreach ($hit as $w) $score += ($w === ($ws[0] ?? '') ? 1.5 : 1.0) / max(1, $df[$w]);
            $pos = PHP_INT_MAX;
            foreach ($hit as $w) $pos = min($pos, (int)mb_strpos($low, $w));
            $tie = abs($score - $top) <= 1e-9;
            if ($score > $top + 1e-9 || ($tie && ($pos < $first || ($pos === $first && count($ws) < $size)))) {
                $best = $d; $top = $score; $first = $pos; $size = count($ws);
            }
        }
        if ($best === null) return null;
        $domain = (string)$best['domain'];
        $given = []; $bounds = []; $used = []; $raws = [];
        $num = '(\d+(?:[.,]\d+)?)';
        $vars = array_values(array_filter($this->mem->rows('SELECT * FROM rita_design_var WHERE domain = ? ORDER BY var', [$domain]), static fn(array $r) => (string)$r['kind'] !== 'calc'));
        $hits = [];
        foreach ($vars as $v) {
            $cue = (string)($v['cue'] ?? '');
            if ($cue === '') continue;
            $options = array_values(array_filter(array_map('trim', explode('|', (string)$v['options'])), static fn($o) => $o !== ''));
            if ((string)$v['kind'] === 'choice' && !str_contains($cue, '{n}')) {
                foreach (explode('|', $cue) as $pair) {
                    $parts = array_values(array_filter(array_map('trim', explode(':', $pair)), static fn($x) => $x !== ''));
                    $opt = null;
                    foreach ($parts as $p) if (in_array($p, $options, true)) { $opt = $p; break; }
                    if ($opt === null) continue;
                    $word = null;
                    foreach ($parts as $p) if ($p !== $opt) { $word = $p; break; }
                    if ($word === null) continue;
                    if (preg_match('~' . str_replace('~', '\~', $this->looseCue($word)) . '~u', $low) && !array_key_exists((string)$v['var'], $given)) $given[(string)$v['var']] = $opt;
                }
                continue;
            }
            $re = '~' . str_replace(['~', '{n}'], ['\~', $num], $this->looseCue($cue)) . '~u';
            if (!preg_match_all($re, $low, $m, PREG_OFFSET_CAPTURE)) continue;
            foreach ($m[0] as $i => $whole) {
                $raw = null; $at = null;
                for ($g = 1; $g < count($m); $g++) if (isset($m[$g][$i]) && $m[$g][$i][1] >= 0) { $raw = $m[$g][$i][0]; $at = $m[$g][$i][1]; break; }
                if ($raw === null || $at === null) continue;
                $hits[] = ['v' => $v, 'len' => strlen($whole[0]), 'raw' => $raw, 'at' => $at, 'options' => $options];
            }
        }
        usort($hits, static fn(array $a, array $b) => $b['len'] <=> $a['len']);
        foreach ($hits as $h) {
            $var = (string)$h['v']['var'];
            if (isset($used[$h['at']]) || array_key_exists($var, $given)) continue;
            $value = (float)str_replace(',', '.', (string)$h['raw']);
            if ((string)$h['v']['kind'] === 'choice') {
                foreach ($h['options'] as $o) if ((float)$o === $value) { $given[$var] = $o; $used[$h['at']] = true; break; }
                continue;
            }
            $end = (int)$h['at'] + strlen((string)$h['raw']);
            $limit = $this->boundBefore($low, (int)$h['at']);
            // Пара «от A до B»: единица может стоять только после B — тогда она общая для обоих чисел.
            $up = ($limit !== null && ($limit['pair'] ?? 0) === 1) ? $this->pairUpper($low, $end) : null;
            $said = $this->unitAfter($low, $end);
            if ($said === null && $up !== null) $said = $this->unitAfter($low, $up['at'] + strlen((string)$up['value']));
            $converted = $this->inUnit($value, $said, (string)$h['v']['unit']);
            if ($converted === null) continue;
            $rawSaid = $said ?? ['raw' => (string)$h['v']['unit']];
            if ($limit !== null) {
                $bounds[] = ['var' => $var, 'op' => $limit['op'], 'value' => $converted, 'word' => $limit['word'], 'raw' => $this->rawText($value, $rawSaid)];
                $used[(int)$h['at']] = true;
                if ($up !== null) {
                    $upperSaid = $this->unitAfter($low, $up['at'] + strlen((string)$up['value'])) ?? $said;
                    $upper = $this->inUnit($up['value'], $upperSaid, (string)$h['v']['unit']);
                    if ($upper !== null) { $bounds[] = ['var' => $var, 'op' => '<=', 'value' => $upper, 'word' => $up['word'], 'raw' => $this->rawText($up['value'], $upperSaid ?? ['raw' => (string)$h['v']['unit']])]; $used[$up['at']] = true; }
                }
                continue;
            }
            $given[$var] = $converted; $raws[$var] = $this->rawText($value, $rawSaid); $used[(int)$h['at']] = true;
        }
        // Число без своего образца: величина по словам названия перед числом, иначе — по единице, если она одна.
        if (preg_match_all('/' . $num . '/u', $low, $nums, PREG_OFFSET_CAPTURE)) {
            foreach ($nums[0] as $m) {
                $start = $m[1]; $at = $start + strlen($m[0]);
                if (isset($used[$start])) continue;
                $said = $this->unitAfter($low, $at);
                $free = [];
                foreach ($vars as $v) {
                    if ((string)$v['kind'] === 'choice' || array_key_exists((string)$v['var'], $given)) continue;
                    if ($said !== null) { $vu = $this->unitOf((string)$v['unit']); if ($vu === null || !self::sameDim($vu, $said)) continue; }
                    $free[] = $v;
                }
                $chunks = preg_split('/[,;:]/u', substr($low, 0, $m[1]));
                $before = $chunks === false || $chunks === [] ? '' : (string)end($chunks);
                $named = []; $topS = 0;
                foreach ($free as $v) {
                    $s = 0;
                    foreach ($this->titleStems((string)$v['title']) as $w) if (mb_strpos($before, $w) !== false) $s++;
                    if ($s > $topS) { $topS = $s; $named = [$v]; } elseif ($s === $topS && $s > 0) $named[] = $v;
                }
                $pick = count($named) === 1 ? $named[0] : ($said !== null && count($free) === 1 ? $free[0] : null);
                if ($pick === null) continue;
                $limit0 = $this->boundBefore($low, $start);
                if ($said === null && $limit0 !== null && ($limit0['pair'] ?? 0) === 1 && ($up0 = $this->pairUpper($low, $at)) !== null)
                    $said = $this->unitAfter($low, $up0['at'] + strlen((string)$up0['value']));
                $converted = $this->inUnit((float)str_replace(',', '.', $m[0]), $said, (string)$pick['unit']);
                if ($converted === null) continue;
                $rawSaid = $said ?? ['raw' => (string)$pick['unit']];
                $limit = $this->boundBefore($low, $start);
                if ($limit !== null) {
                    $up = ($limit['pair'] ?? 0) === 1 ? $this->pairUpper($low, $at) : null;
                    $bounds[] = ['var' => (string)$pick['var'], 'op' => $limit['op'], 'value' => $converted, 'word' => $limit['word'], 'raw' => $this->rawText((float)str_replace(',', '.', $m[0]), $rawSaid)];
                    $used[$start] = true;
                    if ($up !== null) {
                        $upperSaid = $this->unitAfter($low, $up['at'] + strlen((string)$up['value'])) ?? $said;
                        $upper = $this->inUnit($up['value'], $upperSaid, (string)$pick['unit']);
                        if ($upper !== null) { $bounds[] = ['var' => (string)$pick['var'], 'op' => '<=', 'value' => $upper, 'word' => $up['word'], 'raw' => $this->rawText($up['value'], $upperSaid ?? ['raw' => (string)$pick['unit']])]; $used[$up['at']] = true; }
                    }
                    continue;
                }
                $given[(string)$pick['var']] = $converted; $raws[(string)$pick['var']] = $this->rawText((float)str_replace(',', '.', $m[0]), $rawSaid); $used[$start] = true;
            }
        }
        return ['domain' => $domain, 'title' => (string)$best['title'], 'given' => $given, 'bounds' => $bounds, 'raws' => $raws];
    }

    /** @var array{gen:string,cue:list<array{slot:string,lemmas:list<string>,concept:string,op:string,unit:string}>,env:array<string,list<array{code:string,op:string,val:string,standard:string}>>,parent:array<string,string>}|null */
    private ?array $spec = null;
    /** @var list<string> что объяснено в последнем разборе (понятия и среды) */
    private array $explained = [];

    /** Данные движка задания: обороты rita_spec_cue и требования rita_env_requirement; кэш по поколению таблиц. */
    private function specData(): void
    {
        $gen = $this->mem->tableGen('rita_spec_cue') . '|' . $this->mem->tableGen('rita_env_requirement');
        if ($this->spec !== null && $this->spec['gen'] === $gen) return;
        $cue = [];
        try {
            foreach ($this->mem->rows('SELECT slot_kind, pattern_lemmas, concept, op, unit_default FROM rita_spec_cue ORDER BY id') as $r) {
                $lemmas = array_values(array_filter(array_map('trim', explode('|', (string)$r['pattern_lemmas'])), static fn($w) => $w !== ''));
                $cue[] = ['slot' => (string)$r['slot_kind'], 'lemmas' => $lemmas, 'concept' => (string)$r['concept'], 'op' => (string)$r['op'], 'unit' => (string)$r['unit_default']];
            }
        } catch (Throwable) { $cue = []; }
        $env = [];
        try {
            foreach ($this->mem->rows('SELECT env_id, req_code, op, val_str, standard FROM rita_env_requirement ORDER BY env_id, req_code') as $r)
                $env[(string)$r['env_id']][] = ['code' => (string)$r['req_code'], 'op' => (string)$r['op'], 'val' => (string)$r['val_str'], 'standard' => (string)$r['standard']];
        } catch (Throwable) { $env = []; }
        // Родство сред: требования исполнения наследуются от родительской среды (морская — от поверхности Земли).
        $parent = [];
        try {
            foreach ($this->mem->rows('SELECT id, parent FROM rita_exec_env') as $r)
                if ((string)$r['parent'] !== '') $parent[(string)$r['id']] = (string)$r['parent'];
        } catch (Throwable) { $parent = []; }
        $this->spec = ['gen' => $gen, 'cue' => $cue, 'env' => $env, 'parent' => $parent];
    }

    /**
     * Требования среды с наследованием от родительских: свои требования перекрывают родительские по коду.
     * @return list<array{code:string,op:string,val:string,standard:string}>
     */
    private function envReqs(string $envId): array
    {
        $this->specData();
        $out = []; $seen = []; $cur = $envId; $depth = 0;
        while ($cur !== '' && $depth++ < 8) {
            foreach ($this->spec['env'][$cur] ?? [] as $r) {
                $code = (string)$r['code'];
                if (isset($seen[$code])) continue;
                $seen[$code] = true; $out[] = $r;
            }
            $cur = (string)($this->spec['parent'][$cur] ?? '');
        }
        return $out;
    }

    /** Среда исполнения по оборотам rita_spec_cue: побеждает самый длинный совпавший оборот. */
    private function envOf(string $low): ?string
    {
        $this->specData();
        $best = null; $len = 0;
        foreach ($this->spec['cue'] as $c) {
            if ($c['slot'] !== 'env') continue;
            foreach ($c['lemmas'] as $w) {
                $s = $this->stemWord($this->norm((string)$w));
                if ($s !== '' && mb_strpos($low, $s) !== false && mb_strlen($s) > $len) { $best = (string)$c['concept']; $len = mb_strlen($s); }
            }
        }
        return $best;
    }

    /** Рабочее вещество реплики: самое длинное совпавшее слово оборота slot=substance (объём данных, не код). */
    private function substanceOf(string $low): ?string
    {
        $this->specData();
        $best = null; $len = 0;
        foreach ($this->spec['cue'] as $c) {
            if ($c['slot'] !== 'substance') continue;
            foreach ($c['lemmas'] as $w) {
                $s = $this->stemWord($this->norm((string)$w));
                if ($s !== '' && mb_strlen($s) > $len && mb_strpos($low, $s) !== false) { $best = (string)$c['concept']; $len = mb_strlen($s); }
            }
        }
        return $best;
    }

    /**
     * Свойства вещества из rita_measure: параметр → {val, unit, source}. Значение — точная дробь num/den.
     * @return array<string, array{val:float,unit:string,source:string}>
     */
    private function substanceProps(string $concept): array
    {
        $out = [];
        try {
            foreach ($this->mem->rows('SELECT param, num, den, unit FROM rita_measure WHERE concept = ? ORDER BY param', [$concept]) as $m) {
                $den = (int)$m['den']; if ($den === 0) $den = 1;
                $param = (string)$m['param'];
                $out[$param] = ['val' => (int)$m['num'] / $den, 'unit' => (string)$m['unit'],
                    'source' => 'rita_measure:' . $concept . '|' . $param];
            }
        } catch (Throwable) {}
        return $out;
    }

    /** Понятие слота по названию величины: оборот из rita_spec_cue, иначе obj:<var>. */
    private function conceptOf(string $var, string $title): string
    {
        $this->specData();
        $t = $this->norm($title);
        foreach ($this->spec['cue'] as $c) {
            if (!in_array($c['slot'], ['target', 'bound', 'criterion', 'duty'], true)) continue;
            foreach ($c['lemmas'] as $w) {
                $s = $this->stemWord($this->norm((string)$w));
                if ($s !== '' && mb_strpos($t, $s) !== false) return (string)$c['concept'];
            }
        }
        return 'obj:' . $var;
    }

    /** Величина в единицах СИ: множитель из rita_si_unit; единица неизвестна — как есть. */
    private function toSi(float $value, string $unit): float
    {
        if ($unit === '') return $value;
        // Единица объявлена в rita_si_unit своей же основой (об/мин, Н·м) — уже в единицах СИ, не дробим на части.
        $row = $this->mem->row('SELECT base FROM rita_si_unit WHERE form = ?', [$unit]);
        if ($row !== null && (string)$row['base'] === $unit) return $value;
        $u = $this->unitOf($unit);
        return $u === null ? $value : $value * (float)$u['f'];
    }

    /** Как величина записана человеку: число и единица, иначе строка варианта. */
    private function rawOf(mixed $value, string $unit): string
    {
        if (!is_numeric($value)) return (string)$value;
        $n = (float)$value;
        $s = $n === (float)(int)$n ? (string)(int)$n : (string)$n;
        return $unit === '' ? $s : $s . ' ' . $unit;
    }

    /**
     * Реплика (и незакрытое ТЗ сеанса) → конверт порта eng.spec: {spec: rita-spec/1, conflicts, questions, explained}.
     * Слова, обороты, среды и требования — данные; в PHP только порядок.
     */
    public function parse(string $text, ?array $sessionSpec = null): array
    {
        $spec = $this->buildSpec($text);
        if (is_array($sessionSpec) && (string)($sessionSpec['schema'] ?? '') === 'rita-spec/1') $spec = $this->mergeSpec($sessionSpec, $spec);
        // Проверка совместности до проектирования: противоречия и минимальный умный опрос (f2-2-4).
        $check = (new RitaSpecCheck($this->mem))->audit($spec);
        $spec['conflicts'] = $check['conflicts'];
        $spec['questions'] = $check['questions'];
        return ['spec' => $spec, 'conflicts' => $spec['conflicts'], 'questions' => $spec['questions'], 'explained' => $this->explained];
    }

    /**
     * Величины по оборотам rita_spec_cue: оборот → число → единица. Знак берётся из слова границы перед числом,
     * иначе из строки оборота. Всё переводится в единицу СИ оборота (unit_default).
     * @return array{targets:list<array<string,mixed>>,bounds:list<array<string,mixed>>}
     */
    private function cueQuantities(string $low, string $orig): array
    {
        $this->specData();
        $targets = []; $bounds = [];
        foreach ($this->spec['cue'] as $c) {
            if (!in_array($c['slot'], ['target', 'bound', 'criterion', 'duty'], true)) continue;
            $unitDefault = (string)$c['unit'];
            $want = $unitDefault === '' ? null : $this->unitOf($unitDefault);
            foreach ($c['lemmas'] as $w) {
                $stem = $this->stemWord($this->norm((string)$w));
                if ($stem === '') continue;
                $pos = strpos($low, $stem);
                if ($pos === false) continue;
                $off = $pos + strlen($stem);
                if (!preg_match('/^[^\d]{0,20}?(\d+(?:[.,]\d+)?)/u', substr($low, $off, 40), $m, PREG_OFFSET_CAPTURE)) continue;
                $numStr = $m[1][0]; $numAt = $off + $m[1][1];
                $value = (float)str_replace(',', '.', $numStr);
                $said = $this->unitAfter($orig, $numAt + strlen($numStr));
                $si = $value;
                if ($said !== null) $si = $want !== null && self::sameDim($said, $want) ? $value * $said['f'] / $want['f'] : $value * $said['f'];
                $raw = $this->rawText($value, $said);
                $limit = $this->boundBefore($low, $numAt);
                $op = $limit !== null ? (string)$limit['op'] : (string)$c['op'];
                $item = ['concept' => (string)$c['concept'], 'val_si' => $si, 'raw' => $raw, 'unit' => $unitDefault];
                if ($op === '==') { $targets[] = $item; break; }
                $bounds[] = $item + ['op' => $op, 'hard' => true];
                if ($limit !== null && ($limit['pair'] ?? 0) === 1 && ($up = $this->pairUpper($low, $numAt + strlen($numStr))) !== null) {
                    $upSaid = $this->unitAfter($orig, $up['at'] + strlen((string)$up['value'])) ?? $said;
                    $upSi = $up['value'];
                    if ($upSaid !== null) $upSi = $want !== null && self::sameDim($upSaid, $want) ? $up['value'] * $upSaid['f'] / $want['f'] : $up['value'] * $upSaid['f'];
                    $bounds[] = ['concept' => (string)$c['concept'], 'val_si' => $upSi, 'raw' => $this->rawText($up['value'], $upSaid), 'unit' => $unitDefault, 'op' => '<=', 'hard' => true];
                }
                break;
            }
        }
        return ['targets' => $targets, 'bounds' => $bounds];
    }

    /** Собрать rita-spec/1 из реплики: цель, целевые величины, границы, среда, объяснённое. */
    private function buildSpec(string $text): array
    {
        $this->data(); $this->specData();
        $this->explained = [];
        $low = $this->norm($text);
        $u = $this->understand($text) ?? [];
        $domain = isset($u['domain']) ? (string)$u['domain'] : null;
        $title = isset($u['title']) ? (string)$u['title'] : null;
        $vars = [];
        if ($domain !== null) foreach ($this->mem->rows('SELECT var, title, unit, kind FROM rita_design_var WHERE domain = ? ORDER BY var', [$domain]) as $v)
            $vars[(string)$v['var']] = ['title' => (string)$v['title'], 'unit' => (string)$v['unit'], 'kind' => (string)$v['kind']];
        $targets = [];
        foreach ((array)($u['given'] ?? []) as $var => $val) {
            $var = (string)$var; $unit = (string)($vars[$var]['unit'] ?? ''); $choice = ($vars[$var]['kind'] ?? '') === 'choice';
            $concept = $this->conceptOf($var, (string)($vars[$var]['title'] ?? $var));
            $targets[] = ['concept' => $concept, 'sym' => $var, 'val_si' => (!$choice && is_numeric($val)) ? $this->toSi((float)$val, $unit) : null,
                'unit' => $unit, 'raw' => (string)($u['raws'][$var] ?? $this->rawOf($val, $unit)), 'status' => $choice ? 'choice' : (is_numeric($val) ? 'given' : 'text')];
            $this->explained[] = $concept;
        }
        $bounds = [];
        foreach ((array)($u['bounds'] ?? []) as $b) {
            $var = (string)($b['var'] ?? ''); $unit = (string)($vars[$var]['unit'] ?? '');
            $concept = $this->conceptOf($var, (string)($vars[$var]['title'] ?? $var));
            $bounds[] = ['concept' => $concept, 'sym' => $var, 'op' => (string)($b['op'] ?? '<='), 'val_si' => $this->toSi((float)($b['value'] ?? 0), $unit),
                'raw' => (string)($b['raw'] ?? $this->rawOf($b['value'] ?? 0, $unit)), 'hard' => true];
            $this->explained[] = $concept;
        }
        // Величины, названные оборотом без переменной области (подача, напор, ресурс): добавляются по понятию.
        $cq = $this->cueQuantities($low, $text);
        $seenT = [];
        foreach ($targets as $t) $seenT[(string)$t['concept']] = true;
        foreach ($cq['targets'] as $t) {
            if (isset($seenT[(string)$t['concept']])) continue;
            $targets[] = ['concept' => (string)$t['concept'], 'sym' => (string)$t['concept'], 'val_si' => $t['val_si'],
                'unit' => (string)$t['unit'], 'raw' => (string)$t['raw'], 'status' => 'given'];
            $seenT[(string)$t['concept']] = true;
            $this->explained[] = (string)$t['concept'];
        }
        $seenB = [];
        foreach ($bounds as $b) $seenB[(string)$b['concept'] . '|' . (string)$b['op']] = true;
        foreach ($cq['bounds'] as $b) {
            $k = (string)$b['concept'] . '|' . (string)$b['op'];
            if (isset($seenB[$k])) continue;
            $bounds[] = ['concept' => (string)$b['concept'], 'sym' => (string)$b['concept'], 'op' => (string)$b['op'],
                'val_si' => $b['val_si'], 'raw' => (string)$b['raw'], 'hard' => true];
            $seenB[$k] = true;
            $this->explained[] = (string)$b['concept'];
        }
        // Рабочее вещество реплики: свойства из rita_measure; пищевое вещество тянет свои требования из rita_env_requirement.
        $substance = $this->substanceOf($low);
        $subProps = []; $subReqs = []; $subEnvId = null;
        if ($substance !== null) {
            $subProps = $this->substanceProps($substance);
            $this->explained[] = $substance;
            if (isset($subProps['food_grade']) && (float)$subProps['food_grade']['val'] > 0) {
                $subReqs = $this->envReqs('subst:food_grade');
                $subEnvId = 'subst:food_grade';
                $this->explained[] = 'subst:food_grade';
            }
        }
        // Среда исполнения: свои требования с наследованием от родительских плюс требования вещества (без дублей по коду).
        $envId = $this->envOf($low);
        $reqs = $envId !== null ? $this->envReqs($envId) : [];
        $seenR = [];
        foreach ($reqs as $r) $seenR[(string)$r['code']] = true;
        foreach ($subReqs as $r) { if (!isset($seenR[(string)$r['code']])) { $seenR[(string)$r['code']] = true; $reqs[] = $r; } }
        $env = null;
        $envKey = $envId ?? $subEnvId;
        if ($envKey !== null) { $env = ['id' => $envKey, 'derived_reqs' => $reqs]; if ($envId !== null) $this->explained[] = $envId; }
        $goalObj = $targets[0]['concept'] ?? ($bounds[0]['concept'] ?? ($domain !== null ? 'obj:' . $domain : null));
        $this->explained = array_values(array_unique($this->explained));
        return ['schema' => 'rita-spec/1', 'domain_match' => $domain, 'title' => $title,
            'goal' => ['act' => null, 'obj' => $goalObj, 'dir' => null], 'targets' => $targets, 'bounds' => $bounds,
            'substance' => $substance, 'substance_props' => $subProps,
            'environment' => $env, 'assumed' => [], 'conflicts' => [], 'questions' => []];
    }

    /** Дополнение незакрытого ТЗ сеанса: новая реплика переопределяет слоты по имени величины и знаку. */
    private function mergeSpec(array $old, array $new): array
    {
        $oldDomain = $old['domain_match'] ?? null;
        $newDomain = $new['domain_match'] ?? null;
        // Смена области — новое задание: прежние величины другой области не переносятся.
        $carry = $newDomain === null || $oldDomain === null || $newDomain === $oldDomain;
        if ($newDomain === null) {
            $new['domain_match'] = $oldDomain;
            $new['title'] = $old['title'] ?? null;
        }
        $t = [];
        if ($carry) foreach ((array)($old['targets'] ?? []) as $x) $t[(string)($x['sym'] ?? '')] = $x;
        foreach ((array)($new['targets'] ?? []) as $x) $t[(string)($x['sym'] ?? '')] = $x;
        $new['targets'] = array_values($t);
        $b = [];
        if ($carry) foreach ((array)($old['bounds'] ?? []) as $x) $b[(string)($x['sym'] ?? '') . '|' . (string)($x['op'] ?? '')] = $x;
        foreach ((array)($new['bounds'] ?? []) as $x) $b[(string)($x['sym'] ?? '') . '|' . (string)($x['op'] ?? '')] = $x;
        $new['bounds'] = array_values($b);
        if (($new['environment'] ?? null) === null && $carry) $new['environment'] = $old['environment'] ?? null;
        // Вещество прежней реплики переносится, если новая его не назвала: свойства и требования остаются при задании.
        if (((array)($new['substance_props'] ?? [])) === [] && $carry) {
            $new['substance'] = $old['substance'] ?? null;
            $new['substance_props'] = $old['substance_props'] ?? [];
        }
        if (($new['targets'][0]['concept'] ?? null) !== null) $new['goal']['obj'] = $new['targets'][0]['concept'];
        elseif (($new['goal']['obj'] ?? null) === null && $carry) $new['goal'] = $old['goal'] ?? $new['goal'];
        $new['assumed'] = array_values(array_merge($carry ? (array)($old['assumed'] ?? []) : [], (array)($new['assumed'] ?? [])));
        $new['conflicts'] = array_values(array_merge($carry ? (array)($old['conflicts'] ?? []) : [], (array)($new['conflicts'] ?? [])));
        $new['questions'] = array_values(array_merge($carry ? (array)($old['questions'] ?? []) : [], (array)($new['questions'] ?? [])));
        return $new;
    }
}
