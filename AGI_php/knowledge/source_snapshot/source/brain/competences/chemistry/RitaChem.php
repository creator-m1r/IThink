<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../math/formal/RitaPoly.php';

/**
 * Химия (Rita/docs/74-CHEMISTRY.md): алгоритмы над таблицами rita_chem_* (Rita/kb/99-brain-chem.sql). Код не содержит слов и веществ.
 *   формула        разбор со скобками и гидратами → атомы; молярная масса, массовая доля;
 *   уравнивание    нуль-пространство матрицы атомов над точными дробями, наименьшие целые коэффициенты;
 *   окисление      правила: простое вещество 0, кислород −2, водород +1, щелочные +1, остальное — из суммы;
 *   электроны      порядок Маделунга, исключения — данные;
 *   количество     масса ↔ моль ↔ объём газа; стехиометрия по уравненной реакции из таблицы.
 */
final class RitaChem
{
    /** @var array<string,array> символ → строка */
    private array $el = [];
    /** @var list<array> */
    private array $comp = [];
    private array $react = [];
    private array $say = [];
    private array $names = [];

    public function __construct(private RitaMemory $mem)
    {
        try {
            foreach ($mem->rows('SELECT * FROM rita_chem_element ORDER BY z') as $r) $this->el[(string)$r['sym']] = $r;
            $this->comp = $mem->rows('SELECT * FROM rita_chem_compound');
            $this->react = $mem->rows('SELECT * FROM rita_chem_reaction ORDER BY n');
            foreach ($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'chem.say' AND version = 1") as $r) $this->say[(string)$r['key_name']] = (string)$r['dir'];
        } catch (Throwable) { $this->el = []; }
        // Формы имён: элементы и вещества. Длинное раньше короткого: «водород» не должен найтись как «вод…».
        foreach ($this->el as $s => $r) foreach (explode('|', (string)$r['forms']) as $f) if ($f !== '') $this->names[] = [$f, 'el', $s];
        foreach ($this->comp as $c) foreach (explode('|', (string)$c['forms']) as $f) if ($f !== '') $this->names[] = [$f, 'comp', (string)$c['formula']];
        foreach ($this->names as &$n) $n[0] = str_replace("\u{451}", "\u{435}", $n[0]);
        unset($n);
        usort($this->names, fn($a, $b) => mb_strlen($b[0]) <=> mb_strlen($a[0]));
    }
    public function ready(): bool { return $this->el !== []; }
    private function t(string $k, array $v = []): string { $s = $this->say[$k] ?? $k; foreach ($v as $a => $b) $s = str_replace('{' . $a . '}', (string)$b, $s); return $s; }
    private static function num(float $x, int $d = 2): string { $s = rtrim(rtrim(sprintf("%.{$d}f", $x), '0'), '.'); return str_replace('.', ',', $s === '' || $s === '-0' ? '0' : $s); }

    // ---- Формула ---------------------------------------------------------------------------------------------
    /** @return array<string,int> символ → число атомов; null — не формула. */
    public function atoms(string $f): ?array
    {
        $f = strtr($f, ['₂' => '2', '₃' => '3', '₄' => '4', '₅' => '5', '₆' => '6', '₇' => '7', '₈' => '8', '₉' => '9', '₁' => '1', '₀' => '0']);
        $out = [];
        foreach (preg_split('/[·*]/u', $f) as $part) {
            $mul = 1;
            if (preg_match('/^(\d+)(.*)$/', $part, $m)) { $mul = (int)$m[1]; $part = $m[2]; }
            $i = 0;
            $a = $this->group($part, $i);
            if ($a === null || $i !== strlen($part)) return null;
            foreach ($a as $s => $n) $out[$s] = ($out[$s] ?? 0) + $n * $mul;
        }
        return $out === [] ? null : $out;
    }
    private function group(string $s, int &$i): ?array
    {
        $out = [];
        while ($i < strlen($s)) {
            $c = $s[$i];
            if ($c === ')') return $out;
            if ($c === '(') {
                $i++;
                $in = $this->group($s, $i);
                if ($in === null || ($s[$i] ?? '') !== ')') return null;
                $i++;
                $k = self::count($s, $i);
                foreach ($in as $e => $n) $out[$e] = ($out[$e] ?? 0) + $n * $k;
                continue;
            }
            if (!preg_match('/\G[A-Z][a-z]?/', $s, $m, 0, $i) || !isset($this->el[$m[0]])) return null;
            $i += strlen($m[0]);
            $k = self::count($s, $i);
            $out[$m[0]] = ($out[$m[0]] ?? 0) + $k;
        }
        return $out;
    }
    private static function count(string $s, int &$i): int
    {
        if (!preg_match('/\G\d+/', $s, $m, 0, $i)) return 1;
        $i += strlen($m[0]);
        return (int)$m[0];
    }
    public function molar(array $atoms): float { $s = 0.0; foreach ($atoms as $e => $n) $s += (float)$this->el[$e]['mass'] * $n; return $s; }

    /** Вещества реплики по порядку: написанные формулы и названные словами. Возвращает формулы; элемент — символом. */
    public function substances(string $text, string $low): array
    {
        $found = [];
        preg_match_all('/(?<![\p{L}\d])(?:\d*[A-Z][A-Za-z0-9()·₀-₉]*)/u', $text, $m, PREG_OFFSET_CAPTURE);
        foreach ($m[0] as [$w, $at]) if ($this->atoms($w) !== null) $found[$at] = $w;
        $mask = $low;
        foreach ($this->names as [$f, $kind, $id]) {
            $off = 0;
            while (preg_match('/(?<![\p{L}])' . preg_quote($f, '/') . '(?![\p{L}])/u', $mask, $mm, PREG_OFFSET_CAPTURE, $off)) {
                $found[$mm[0][1]] = $id;
                $mask = substr_replace($mask, str_repeat('#', strlen($f)), $mm[0][1], strlen($f));
                $off = $mm[0][1] + strlen($f);
            }
        }
        ksort($found);
        return array_values($found);
    }
    private function title(string $f): string
    {
        foreach ($this->comp as $c) if ($c['formula'] === $f) return (string)$c['title'] . ' ' . $f;
        return isset($this->el[$f]) ? $this->el[$f]['name'] . ' ' . $f : $f;
    }

    // ---- Числа условия ---------------------------------------------------------------------------------------
    /** Число перед единицей по её шаблону из данных. */
    private function amount(string $low, string $key): ?float
    {
        $pat = $this->say['unit.' . $key] ?? '';
        if ($pat === '' || !preg_match('/(\d+(?:[.,]\d+)?)\s*(?:' . $pat . ')/u', $low, $m)) return null;
        return (float)str_replace(',', '.', $m[1]);
    }

    // ---- Виды задач ------------------------------------------------------------------------------------------
    public function run(string $op, string $text, string $low): ?array
    {
        if (!$this->ready()) return null;
        $m = 'do' . ucfirst($op);
        return method_exists($this, $m) ? $this->$m($text, $low) : null;
    }
    private function doMolar(string $t, string $l): ?array
    {
        $s = $this->substances($t, $l);
        if ($s === []) return null;
        $a = $this->atoms($s[0]);
        if ($a === null) return null;
        $parts = [];
        foreach ($a as $e => $n) $parts[] = ($n > 1 ? "{$n}·" : '') . self::num((float)$this->el[$e]['mass'], 3);
        return [$this->t('molar', ['f' => $this->title($s[0]), 'r' => self::num($this->molar($a))]), [implode(' + ', $parts)]];
    }
    private function doFraction(string $t, string $l): ?array
    {
        $s = $this->substances($t, $l);
        if (count($s) < 2) return null;
        // Элемент и вещество: порядок в реплике любой.
        [$e, $f] = isset($this->el[$s[0]]) && !isset($this->el[$s[1]]) ? [$s[0], $s[1]] : [$s[1], $s[0]];
        $a = $this->atoms($f);
        if ($a === null || !isset($a[$e])) return null;
        $w = (float)$this->el[$e]['mass'] * $a[$e] / $this->molar($a) * 100;
        return [$this->t('fraction', ['e' => $this->el[$e]['name'], 'f' => $this->title($f), 'r' => self::num($w)]), []];
    }
    private function doMoles(string $t, string $l): ?array
    {
        $s = $this->substances($t, $l);
        $g = $this->amount($l, 'g');
        if ($s === [] || $g === null || ($a = $this->atoms($s[0])) === null) return null;
        $M = $this->molar($a);
        return [$this->t('moles', ['r' => self::num($g / $M, 3), 'f' => $this->title($s[0])]), [$this->t('moles.how', ['g' => self::num($g), 'M' => self::num($M)])]];
    }
    private function doMass(string $t, string $l): ?array
    {
        $s = $this->substances($t, $l);
        $n = $this->amount($l, 'mol');
        if ($s === [] || $n === null || ($a = $this->atoms($s[0])) === null) return null;
        $M = $this->molar($a);
        return [$this->t('mass', ['r' => self::num($n * $M), 'f' => $this->title($s[0])]), [$this->t('mass.how', ['n' => self::num($n), 'M' => self::num($M)])]];
    }

    /** Уравнивание: нуль-пространство матрицы «элемент × вещество» над дробями. */
    public function balance(array $left, array $right): ?array
    {
        $all = [...$left, ...$right];
        $parsed = array_map(fn($f) => $this->atoms($f), $all);
        if (in_array(null, $parsed, true)) return null;
        $els = [];
        foreach ($parsed as $a) foreach ($a as $e => $_) $els[$e] = true;
        $rows = [];
        foreach (array_keys($els) as $e) {
            $r = [];
            foreach ($parsed as $i => $a) $r[] = RitaQ::of(($i < count($left) ? 1 : -1) * ($a[$e] ?? 0));
            $rows[] = $r;
        }
        $n = count($all); $piv = []; $row = 0;
        for ($c = 0; $c < $n && $row < count($rows); $c++) {
            $p = null;
            for ($i = $row; $i < count($rows); $i++) if (!RitaQ::zero($rows[$i][$c])) { $p = $i; break; }
            if ($p === null) continue;
            [$rows[$p], $rows[$row]] = [$rows[$row], $rows[$p]];
            $inv = RitaQ::div(RitaQ::of(1), $rows[$row][$c]);
            foreach ($rows[$row] as $k => $x) $rows[$row][$k] = RitaQ::mul($x, $inv);
            for ($i = 0; $i < count($rows); $i++) if ($i !== $row && !RitaQ::zero($rows[$i][$c])) {
                $f = $rows[$i][$c];
                foreach ($rows[$row] as $k => $x) $rows[$i][$k] = RitaQ::sub($rows[$i][$k], RitaQ::mul($f, $x));
            }
            $piv[$c] = $row++;
        }
        $free = array_values(array_diff(range(0, $n - 1), array_keys($piv)));
        if (count($free) !== 1) return null;
        $v = array_fill(0, $n, RitaQ::of(0));
        $v[$free[0]] = RitaQ::of(1);
        foreach ($piv as $c => $r) $v[$c] = RitaQ::neg($rows[$r][$free[0]]);
        $l = gmp_init(1);
        foreach ($v as $x) $l = gmp_lcm($l, $x[1]);
        $ints = array_map(fn($x) => gmp_div_q($x[0] * $l, $x[1]), $v);
        $g = gmp_init(0);
        foreach ($ints as $x) $g = gmp_gcd($g, $x);
        if (gmp_sign($g) === 0) return null;
        $ints = array_map(fn($x) => (int)gmp_strval(gmp_div_q($x, $g)), $ints);
        foreach ($ints as $x) if ($x <= 0) return null;
        return $ints;
    }
    private static function side(array $f, array $k): string
    {
        $o = [];
        foreach ($f as $i => $x) $o[] = ($k[$i] > 1 ? $k[$i] : '') . $x;
        return implode(' + ', $o);
    }
    private function doBalance(string $t, string $l): ?array
    {
        if (!preg_match('/([A-Z(][^=→]*?)\s*(?:=|→|->)\s*([A-Z(].*?)\s*\.?\s*$/u', trim($t), $m)) return null;
        $a = array_map('trim', explode('+', $m[1])); $b = array_map('trim', explode('+', $m[2]));
        $a[0] = preg_replace('/^.*\s/u', '', $a[0]);
        $k = $this->balance($a, $b);
        if ($k === null) return [$this->t('balance.no'), []];
        $eq = self::side($a, array_slice($k, 0, count($a))) . ' = ' . self::side($b, array_slice($k, count($a)));
        return [$this->t('balance', ['r' => $eq]), [$this->t('balance.how')]];
    }

    /** Степени окисления по правилам; неизвестная — из условия «сумма равна нулю». */
    public function oxidation(array $a): array
    {
        if (count($a) === 1) return [array_key_first($a) => 0];
        $known = []; $rest = [];
        foreach ($a as $e => $n) {
            $o = $this->el[$e];
            if ($e === 'F') $known[$e] = -1;
            elseif ((int)$o['grp'] === 1 && $e !== 'H') $known[$e] = 1;
            elseif ((int)$o['grp'] === 2) $known[$e] = 2;
            elseif ($e === 'Al') $known[$e] = 3;
            elseif ($e === 'O') $known[$e] = -2;
            elseif ($e === 'H') $known[$e] = 1;
            else $rest[] = $e;
        }
        // Галоген в бинарном соединении с менее отрицательным элементом: −1; сера и другие неметаллы с водородом и металлом — из суммы.
        if (count($rest) === 2) { foreach ($rest as $i => $e) if ((int)$this->el[$e]['grp'] === 17) { $known[$e] = -1; unset($rest[$i]); } $rest = array_values($rest); }
        if (count($rest) === 1) {
            $s = 0; foreach ($known as $e => $v) $s += $v * $a[$e];
            $known[$rest[0]] = -$s / $a[$rest[0]];
        }
        return $known;
    }
    private function doOxidation(string $t, string $l): ?array
    {
        $s = $this->substances($t, $l);
        if (count($s) < 1) return null;
        $f = null; $e = null;
        foreach ($s as $x) { if (isset($this->el[$x]) && $e === null) $e = $x; elseif (count($this->atoms($x) ?? []) >= 1 && $f === null) $f = $x; }
        if ($f === null) return null;
        $a = $this->atoms($f);
        $ox = $this->oxidation($a);
        if ($e === null || !isset($ox[$e])) {
            if (count($ox) !== count($a)) return null;
            $parts = [];
            foreach ($ox as $k => $v) $parts[] = $k . ': ' . self::sign($v);
            return [$this->t('ox.all', ['f' => $f, 'r' => implode(', ', $parts)]), []];
        }
        return [$this->t('ox', ['e' => $this->el[$e]['name'], 'f' => $f, 'r' => self::sign($ox[$e])]), [$this->t('ox.how')]];
    }
    private static function sign(int|float $v): string { $s = is_float($v) && floor($v) != $v ? self::num(abs($v)) : (string)(int)abs($v); return ($v > 0 ? '+' : ($v < 0 ? '−' : '')) . $s; }

    /** Заполнение по Маделунгу: n + l, затем n; исключения — готовая запись в данных. */
    public function config(int $z): string
    {
        $o = [];
        for ($n = 1; $n <= 8; $n++) for ($l = 0; $l < $n && $l < 4; $l++) $o[] = [$n, $l];
        usort($o, fn($a, $b) => [$a[0] + $a[1], $a[0]] <=> [$b[0] + $b[1], $b[0]]);
        $left = $z; $s = [];
        foreach ($o as [$n, $l]) {
            if ($left <= 0) break;
            $k = min($left, 4 * $l + 2);
            $s[] = $n . 'spdf'[$l] . $k;
            $left -= $k;
        }
        return implode(' ', $s);
    }
    private function element(string $t, string $l): ?array
    {
        foreach ($this->substances($t, $l) as $x) if (isset($this->el[$x])) return $this->el[$x];
        return null;
    }
    private function doConfig(string $t, string $l): ?array
    {
        $e = $this->element($t, $l);
        if ($e === null) return null;
        $c = (string)$e['config'] !== '' ? (string)$e['config'] : $this->config((int)$e['z']);
        return [$this->t('config', ['e' => $e['name'], 'r' => $c]), []];
    }
    private function doParticles(string $t, string $l): ?array
    {
        $e = $this->element($t, $l);
        if ($e === null) return null;
        $z = (int)$e['z'];
        return [$this->t('particles', ['e' => $e['name'], 'z' => $z, 'n' => (int)round((float)$e['mass']) - $z]), []];
    }
    private function doNumber(string $t, string $l): ?array { $e = $this->element($t, $l); return $e === null ? null : [$this->t('number', ['e' => $e['name'], 'z' => $e['z'], 'p' => $e['period'], 'g' => $e['grp']]), []]; }
    private function doSymbol(string $t, string $l): ?array { $e = $this->element($t, $l); return $e === null ? null : [$this->t('symbol', ['e' => $e['name'], 's' => $e['sym'], 'l' => $e['latin']]), []]; }
    private function doAtomicMass(string $t, string $l): ?array { $e = $this->element($t, $l); return $e === null ? null : [$this->t('amass', ['e' => $e['name'], 'r' => self::num((float)$e['mass'], 3)]), []]; }
    private function doValence(string $t, string $l): ?array
    {
        $e = $this->element($t, $l);
        return $e === null || (string)$e['valence'] === '' ? null : [$this->t('valence', ['e' => $e['name'], 'r' => $e['valence']]), []];
    }
    private function doClass(string $t, string $l): ?array
    {
        $s = $this->substances($t, $l);
        if ($s === []) return null;
        $f = $s[0];
        foreach ($this->comp as $c) if ($c['formula'] === $f) return [$this->t('class', ['f' => $this->title($f), 'r' => $this->t('kind.' . $c['kind'])]), []];
        $a = $this->atoms($f);
        if ($a === null) return null;
        if (count($a) === 1) return [$this->t('class', ['f' => $f, 'r' => $this->t('kind.simple')]), []];
        $metal = array_filter(array_keys($a), fn($e) => (int)$this->el[$e]['metal'] === 1);
        $k = isset($a['H']) && $metal === [] ? 'acid' : (isset($a['O'], $a['H']) && $metal !== [] ? 'base' : (isset($a['O']) && count($a) === 2 ? 'oxide' : ($metal !== [] ? 'salt' : 'other')));
        return [$this->t('class', ['f' => $f, 'r' => $this->t('kind.' . $k)]), []];
    }
    private function doPh(string $t, string $l): ?array
    {
        if (!preg_match('/(\d+(?:[.,]\d+)?(?:\s*[·*]\s*10\^?-?\d+)?)\s*(?:' . ($this->say['unit.mol'] ?? '') . ')/u', $l, $m)) return null;
        $s = str_replace([',', ' ', '·', '*'], ['.', '', 'e', 'e'], $m[1]);
        $s = preg_replace('/e10\^?/', 'e', $s);
        $c = (float)$s;
        if ($c <= 0) return null;
        return [$this->t('ph', ['r' => self::num(-log10($c))]), [$this->t('ph.how')]];
    }
    private function doSolution(string $t, string $l): ?array
    {
        $g = $this->amount($l, 'g');
        if ($g === null || !preg_match('/(\d+(?:[.,]\d+)?)\s*(?:' . ($this->say['unit.pct'] ?? '%') . ')/u', $l, $m)) return null;
        $w = (float)str_replace(',', '.', $m[1]);
        return [$this->t('solution', ['r' => self::num($g * $w / 100), 'w' => self::num($g - $g * $w / 100)]), []];
    }
    private function doGasVolume(string $t, string $l): ?array
    {
        $n = $this->amount($l, 'mol') ?? 1.0;
        return [$this->t('gas', ['n' => self::num($n), 'r' => self::num($n * 22.4)]), [$this->t('gas.how')]];
    }
    private function reaction(array $sub, string $l): ?array
    {
        foreach ($this->react as $r) {
            $need = array_filter(explode(' ', (string)$r['left'] . ' ' . (string)$r['right']));
            $words = array_filter(explode('|', (string)$r['words']));
            $wordOk = $words === [];
            foreach ($words as $w) if (str_contains($l, $w)) $wordOk = true;
            if ($wordOk && count(array_intersect($sub, $need)) >= min(2, count(array_unique($sub)))) return $r;
        }
        return null;
    }
    /** Стехиометрия: дана масса одного вещества, спрошена масса другого; реакция — из таблицы, коэффициенты — уравниванием. */
    private function doStoich(string $t, string $l): ?array
    {
        $sub = $this->substances($t, $l);
        $g = $this->amount($l, 'g');
        $mol = $g === null ? $this->amount($l, 'mol') : null;
        if (count($sub) < 2 || ($g === null && $mol === null)) return null;
        // Данное — вещество сразу за числом с единицей; искомое — первое из остальных. Порядок слов в задаче любой.
        $unit = $this->say[$g !== null ? 'unit.g' : 'unit.mol'] ?? '';
        $at = preg_match('/\d+(?:[.,]\d+)?\s*(?:' . $unit . ')/u', $l, $mm, PREG_OFFSET_CAPTURE) ? $mm[0][1] + strlen($mm[0][0]) : 0;
        $after = $this->substances(substr($t, $at), substr($l, $at));
        $given = $after[0] ?? $sub[1];
        $want = current(array_filter($sub, fn($x) => $x !== $given));
        if ($want === false) return null;
        $map = fn($x) => (['O' => 'O2', 'H' => 'H2', 'N' => 'N2', 'Cl' => 'Cl2'][$x] ?? $x);
        $want = $map($want); $given = $map($given);
        $r = $this->reaction([$want, $given], $l);
        if ($r === null) return null;
        $a = explode(' ', (string)$r['left']); $b = explode(' ', (string)$r['right']);
        $k = $this->balance($a, $b);
        if ($k === null) return null;
        $all = [...$a, ...$b];
        $iw = array_search($want, $all, true); $ig = array_search($given, $all, true);
        if ($iw === false || $ig === false) return null;
        $mw = $this->molar($this->atoms($want)); $mg = $this->molar($this->atoms($given));
        $g ??= $mol * $mg;
        $res = $g / $mg * $k[$iw] / $k[$ig] * $mw;
        $eq = self::side($a, array_slice($k, 0, count($a))) . ' = ' . self::side($b, array_slice($k, count($a)));
        if (preg_match('/' . ($this->say['word.volume'] ?? '@') . '/u', $l)) return [$this->t('stoich.vol', ['f' => $this->title($want), 'r' => self::num($res / $mw * 22.4)]), [$this->t('stoich.how', ['eq' => $eq, 'n' => self::num($g / $mg, 3), 'g' => $this->title($given)])]];
        return [$this->t('stoich', ['f' => $this->title($want), 'r' => self::num($res)]), [$this->t('stoich.how', ['eq' => $eq, 'n' => self::num($g / $mg, 3), 'g' => $this->title($given)])]];
    }
    private function doByNumber(string $t, string $l): ?array
    {
        if (!preg_match('/\d+/', $l, $m)) return null;
        foreach ($this->el as $e) if ((int)$e['z'] === (int)$m[0]) return [$this->t('byz', ['z' => $e['z'], 'e' => $e['name'], 's' => $e['sym']]), []];
        return null;
    }
    private function doFormulaOf(string $t, string $l): ?array
    {
        $s = $this->substances($t, $l);
        return $s === [] ? null : [$this->t('formula', ['f' => $this->title($s[0])]), []];
    }
    private function doNameOf(string $t, string $l): ?array
    {
        foreach ($this->substances($t, $l) as $f) foreach ($this->comp as $c) if ($c['formula'] === $f) return [$this->t('name', ['f' => $f, 'r' => $c['title']]), []];
        return null;
    }
    /** Тип связи по составу: металл и неметалл — ионная; одинаковые неметаллы — неполярная; разные — полярная; металл — металлическая. */
    private function doBond(string $t, string $l): ?array
    {
        $s = $this->substances($t, $l);
        if ($s === [] || ($a = $this->atoms($s[0])) === null) return null;
        $met = array_filter(array_keys($a), fn($e) => (int)$this->el[$e]['metal'] === 1);
        $k = count($met) === count($a) ? 'metallic' : ($met !== [] ? 'ionic' : (count($a) === 1 ? 'covalent' : 'polar'));
        return [$this->t('bond', ['f' => $this->title($s[0]), 'r' => $this->t('bond.' . $k)]), []];
    }
    /** Тип реакции по числу веществ и наличию простых: соединение, разложение, замещение, обмен. */
    private function doReactionType(string $t, string $l): ?array
    {
        if (!preg_match('/([A-Z0-9(][^=→?]*?)\s*(?:=|→|->)\s*([A-Z0-9(][^?]*)/u', $t, $m)) return null;
        $clean = fn(string $s) => array_map(fn($x) => preg_replace('/^\d+/', '', trim($x)), explode('+', $s));
        $a = $clean($m[1]); $b = $clean($m[2]);
        foreach ([...$a, ...$b] as $f) if ($this->atoms($f) === null) return null;
        $simple = fn(array $x) => count(array_filter($x, fn($f) => count($this->atoms($f)) === 1));
        $k = count($b) === 1 ? 'join' : (count($a) === 1 ? 'split' : ($simple($a) === 1 && $simple($b) === 1 ? 'replace' : 'exchange'));
        return [$this->t('rtype', ['r' => $this->t('rtype.' . $k)]), []];
    }
    private function doAvogadro(string $t, string $l): ?array
    {
        $n = $this->amount($l, 'mol');
        if ($n === null) {
            $s = $this->substances($t, $l); $g = $this->amount($l, 'g');
            if ($s === [] || $g === null || ($a = $this->atoms($s[0])) === null) return null;
            $n = $g / $this->molar($a);
        }
        $v = $n * 6.02214076e23; $e = (int)floor(log10($v));
        return [$this->t('avogadro', ['r' => self::num($v / 10 ** $e, 3) . '·10^' . $e]), [$this->t('avogadro.how', ['n' => self::num($n, 3)])]];
    }
    private function doConcentration(string $t, string $l): ?array
    {
        $n = $this->amount($l, 'mol'); $v = $this->amount($l, 'litre');
        return $n === null || $v === null || $v <= 0.0 ? null : [$this->t('conc', ['r' => self::num($n / $v, 3)]), []];
    }
    private function doOuter(string $t, string $l): ?array
    {
        $e = $this->element($t, $l);
        if ($e === null) return null;
        $g = (int)$e['grp'];
        if ($g > 2 && $g < 13) return null;
        return [$this->t('outer', ['e' => $e['name'], 'r' => $e['sym'] === 'He' ? 2 : ($g <= 2 ? $g : $g - 10)]), []];
    }
    private function doNegativity(string $t, string $l): ?array
    {
        $e = $this->element($t, $l);
        $v = $e === null ? null : ($this->say['en.' . $e['sym']] ?? null);
        return $v === null ? null : [$this->t('en', ['e' => $e['name'], 'r' => $v]), []];
    }
    private function doRelDensity(string $t, string $l): ?array
    {
        $s = $this->substances($t, $l);
        if (count($s) < 2) return null;
        $map = fn($x) => (['O' => 'O2', 'H' => 'H2', 'N' => 'N2', 'Cl' => 'Cl2'][$x] ?? $x);
        $a = $this->atoms($map($s[0])); $b = $this->atoms($map($s[1]));
        return $a === null || $b === null ? null : [$this->t('reldens', ['r' => self::num($this->molar($a) / $this->molar($b))]), []];
    }
    /** Что выделяется или образуется: реакция из таблицы. */
    private function doProduct(string $t, string $l): ?array
    {
        $r = $this->reaction($this->substances($t, $l), $l);
        return $r === null ? null : [(string)$r['note'], [$this->eqOf($r)]];
    }
    private function eqOf(array $r): string
    {
        $a = explode(' ', (string)$r['left']); $b = explode(' ', (string)$r['right']);
        $k = $this->balance($a, $b);
        return $k === null ? '' : self::side($a, array_slice($k, 0, count($a))) . ' = ' . self::side($b, array_slice($k, count($a)));
    }
    /** Ряд активности: реагирует ли металл с водой или с кислотой. */
    private function doActivity(string $t, string $l): ?array
    {
        $e = $this->element($t, $l);
        if ($e === null || (string)$e['activity'] === '') return null;
        $a = (int)$e['activity'];
        $kind = $this->t('word.acid') !== 'word.acid' && str_contains($l, $this->t('word.acid')) ? 'acid' : 'water';
        $yes = $kind === 'acid' ? $a < 100 : $a <= 40;
        return [$this->t('active.' . $kind . '.' . ($yes ? 'yes' : 'no'), ['e' => $e['name']]), []];
    }
}
