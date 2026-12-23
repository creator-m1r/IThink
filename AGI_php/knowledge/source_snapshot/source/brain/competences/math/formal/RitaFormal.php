<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';
require_once __DIR__ . '/RitaPoly.php';
require_once __DIR__ . '/RitaConjecture.php';
require_once __DIR__ . '/RitaProp.php';
require_once __DIR__ . '/RitaLinear.php';
require_once __DIR__ . '/../../chemistry/RitaChem.php';
require_once __DIR__ . '/../../physics/RitaPhysFrame.php';

/**
 * Формальная математика (Rita/docs/73-MATH-FORMAL.md): реплика → утверждение или задача над точными объектами → ответ с ходом.
 * Код — порядок разбора; все слова — данные: виды задач rita_math_formal, словари и речь rita_order mathformal.*.
 * Вид подходит по словам-признакам (группы через «;», альтернативы через «|», совпадение по началу слова) и только если в
 * реплике нашлись нужные объекты; иначе разбор уступает другим решателям — вернётся null.
 */
final class RitaFormal
{
    private array $rows = [];
    private ?RitaChem $chem = null;
    /** @var array<string,array<string,string>> */
    private array $dict = [];

    public function __construct(private RitaMemory $mem)
    {
        try { $this->rows = $mem->rows('SELECT * FROM rita_math_formal ORDER BY n'); } catch (Throwable) { $this->rows = []; }
        foreach ($mem->rows("SELECT tbl, key_name, dir FROM rita_order WHERE tbl LIKE 'mathformal.%' AND version = 1 ORDER BY n") as $r)
            $this->dict[substr((string)$r['tbl'], 11)][(string)$r['key_name']] = (string)$r['dir'];
    }

    private static function fold(string $s): string { return str_replace("\u{451}", "\u{435}", mb_strtolower($s)); }
    private function say(string $k, array $v = []): string
    {
        $t = $this->dict['say'][$k] ?? $k;
        foreach ($v as $a => $b) $t = str_replace('{' . $a . '}', (string)$b, $t);
        return $t;
    }
    private static function has(string $text, string $needs): bool
    {
        if ($needs === '') return true;
        foreach (explode(';', $needs) as $g) {
            $ok = false;
            foreach (explode('|', $g) as $w) if ($w !== '' && preg_match('/(?<![\p{L}])' . preg_quote($w, '/') . '/u', $text)) { $ok = true; break; }
            if (!$ok) return false;
        }
        return true;
    }
    /** Подходит ли слово словаря: длинная основа раньше короткой. */
    private function find(string $dict, string $text): ?string
    {
        $keys = array_keys($this->dict[$dict] ?? []);
        usort($keys, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        foreach ($keys as $k) if (preg_match('/(?<![\p{L}])' . preg_quote((string)$k, '/') . '/u', $text)) return $this->dict[$dict][$k];
        return null;
    }

    /**
     * $late: запасной проход. Виды с пометкой late отвечают, только если прежние решатели, у которых есть подробный ход,
     * не справились; остальные виды идут первым проходом.
     */
    public function solve(string $text, bool $late = false): ?array
    {
        if ($this->rows === []) return null;
        $low = self::fold($text);
        foreach ($this->rows as $r) {
            if ((bool)(int)$r['late'] !== $late) continue;
            if (!self::has($low, (string)$r['needs'])) continue;
            $op = (string)$r['op'];
            $m = 'op' . str_replace(' ', '', ucwords(str_replace('.', ' ', $op)));
            $chem = str_starts_with($op, 'chem.');
            if (!$chem && !method_exists($this, $m)) continue;
            try { $o = $chem ? ($this->chem ??= new RitaChem($this->mem))->run(substr($op, 5), $text, $low) : $this->$m($text, $low, $r); }
            catch (InvalidArgumentException | DivisionByZeroError) { continue; }
            if ($o === null) continue;
            return ['ok' => true, 'kind' => 'formal.' . $op, 'algo' => 'formal.' . $op, 'value' => null, 'approx' => null, 'answer' => $o[0], 'steps' => $o[1] ?? [], 'missing' => [], 'cause' => '', 'effect' => '', 'verdict' => $o[2] ?? null];
        }
        return null;
    }

    // ---- Справочное: законы и постоянные ---------------------------------------------------------------------
    private function opLawState(string $t, string $l, array $r): ?array
    {
        foreach ($this->mem->rows('SELECT needs, statement FROM rita_sci_statement ORDER BY n') as $s) if (self::has($l, (string)$s['needs'])) return [(string)$s['statement'], []];
        return null;
    }
    private function opLawWhat(string $t, string $l, array $r): ?array { return $this->opLawState($t, $l, $r); }
    private function opSciConst(string $t, string $l, array $r): ?array
    {
        foreach ($this->mem->rows('SELECT needs, title, shown FROM rita_sci_const ORDER BY n') as $s) if (self::has($l, (string)$s['needs']) && !preg_match('/\d/', $t))
            return [$this->say('const', ['t' => mb_strtoupper(mb_substr((string)$s['title'], 0, 1)) . mb_substr((string)$s['title'], 1), 'v' => $s['shown']]), []];
        return null;
    }
    /** «Как связаны X и Y?»: мост между понятиями, в любом порядке названий. */
    private function opSciLink(string $t, string $l, array $r): ?array
    {
        foreach ($this->mem->rows('SELECT a_stem, b_stem, note FROM rita_sci_link ORDER BY n') as $s) if (self::has($l, (string)$s['a_stem']) && self::has($l, (string)$s['b_stem'])) return [(string)$s['note'], []];
        return null;
    }
    /** «Какие единицы у энтальпии?»: связь measured_in понятия, названного в реплике. */
    private function opSciUnit(string $t, string $l, array $x): ?array
    {
        $best = null; $units = [];
        foreach ($this->mem->rows("SELECT r.subj, r.obj, c.head, c.mods, u.head AS unit FROM rita_relation r JOIN rita_concept c ON c.id = r.subj JOIN rita_concept u ON u.id = r.obj WHERE r.rel = 'measured_in'") as $r) {
            $h = self::fold((string)$r['head']);
            $stem = mb_substr($h, 0, max(4, mb_strlen($h) - 2));
            if (!preg_match('/(?<![\p{L}])' . preg_quote($stem, '/') . '/u', $l)) continue;
            if ((string)$r['mods'] !== '' && !str_contains($l, mb_substr(self::fold((string)$r['mods']), 0, 5))) continue;
            if ($best === null || mb_strlen($h) > mb_strlen($best[1])) { $best = [(string)$r['subj'], $h]; $units = []; }
            if ($best[0] === (string)$r['subj']) $units[] = (string)$r['unit'];
        }
        return $best === null ? null : [$this->say('unit', ['x' => $best[1], 'u' => implode(', ', array_unique($units))]), []];
    }
    private function opPhysFrame(string $t, string $l, array $r): ?array { return (new RitaPhysFrame($this->mem))->solve($t, $l, false); }
    private function opPhysLate(string $t, string $l, array $r): ?array { return (new RitaPhysFrame($this->mem))->solve($t, $l, true); }

    // ---- Числа и объекты реплики -----------------------------------------------------------------------------
    /** @return list<array> дроби условия по порядку */
    private static function nums(string $t): array
    {
        preg_match_all('/(?<![\w.,])-?\d+(?:[.,]\d+)?(?:\/\d+)?/u', $t, $m);
        return array_map(function ($x) { $p = explode('/', $x); $q = RitaQ::dec($p[0]); return isset($p[1]) ? RitaQ::div($q, RitaQ::of($p[1])) : $q; }, $m[0]);
    }
    private static function list(string $s): array
    {
        return array_map(fn($x) => RitaQ::dec(trim($x)), preg_split('/[,;\s]+/', trim($s), -1, PREG_SPLIT_NO_EMPTY));
    }
    /** @return list<array> матрицы вида [[1,2],[3,4]] */
    private static function matrices(string $t): array
    {
        preg_match_all('/\[\s*(\[[^\[\]]*\](?:\s*,?\s*\[[^\[\]]*\])*)\s*\]/u', $t, $m);
        $o = [];
        foreach ($m[1] as $body) {
            preg_match_all('/\[([^\[\]]*)\]/u', $body, $r);
            $rows = array_map([self::class, 'list'], $r[1]);
            if (count(array_unique(array_map('count', $rows))) !== 1) throw new InvalidArgumentException('ragged');
            $o[] = $rows;
        }
        return $o;
    }
    /** @return list<array> векторы вида (1,2,3) */
    private static function vectors(string $t): array
    {
        preg_match_all('/\(\s*(-?[\d.]+(?:\s*[,;]\s*-?[\d.]+)+)\s*\)/u', $t, $m);
        return array_map([self::class, 'list'], $m[1]);
    }
    /** Самая длинная формула из латиницы, цифр и знаков. */
    private static function formula(string $t): ?string
    {
        $t = RitaExpr::normal($t);
        preg_match_all('/[0-9a-zA-Z+\-*\/^()=<>≤≥.…\s,]+/u', $t, $m);
        $best = null;
        foreach ($m[0] as $x) {
            $x = trim($x, " \t\n,.");
            if ($x === '' || !preg_match('/[=<>≤≥+\-*\/^]|^[a-zA-Z]/u', $x)) continue;
            if ($best === null || strlen($x) > strlen($best)) $best = $x;
        }
        return $best;
    }

    // ---- Утверждения ------------------------------------------------------------------------------------------
    /** Реплика → утверждение для RitaConjecture; null — утверждения нет. */
    public function claim(string $text, string $low): ?array
    {
        if (($c = $this->firstN($text, $low)) !== null) return $c;
        if (($c = $this->parity($low)) !== null) return $c;
        if (($c = $this->quantClass($low)) !== null) return $c;
        $f = self::formula($text);
        if ($f === null) return null;
        $domain = $this->find('domain', $low);
        if (preg_match('/^(.*?)(<=|>=|≤|≥|<|>)(.*)$/u', $f, $m) && !str_contains($f, '='.'=')) {
            $op = strtr($m[2], ['≤' => '<=', '≥' => '>=']);
            return ['kind' => 'ineq', 'lhs' => trim($m[1]), 'op' => $op, 'rhs' => trim($m[3]), 'domain' => $domain ?? 'real'];
        }
        if (str_contains($f, '=')) {
            [$l, $r] = array_map('trim', explode('=', $f, 2));
            if (str_contains($l, '...') || str_contains($l, '…')) return self::series($l, $r);
            return ['kind' => 'identity', 'lhs' => $l, 'rhs' => $r];
        }
        $pred = $this->find('pred', $low);
        if ($pred === null) return null;
        if ($pred === 'div') {
            if (!preg_match('/(\d+)\D*$/u', $low, $k) || (int)$k[1] < 1) return null;
            $f = preg_replace('/\s*' . preg_quote($k[1], '/') . '\s*$/', '', $f);
            $pred = 'div:' . $k[1];
        }
        preg_match_all('/[a-zA-Z]/', preg_replace('/sin|cos|tan|ln|log|exp|sqrt/', '', $f), $v);
        $vars = array_values(array_unique($v[0]));
        return $vars === [] ? null : ['kind' => 'forall', 'vars' => $vars, 'expr' => $f, 'pred' => $pred, 'domain' => $domain ?? 'nat'];
    }
    /** «1+2+...+n = g(n)»: общий член — последнее слагаемое с заменой верхней границы. */
    private static function series(string $l, string $closed): ?array
    {
        $parts = preg_split('/\+\s*(?:\.\.\.|…)\s*\+?|(?:\.\.\.|…)\s*\+/u', $l);
        if (count($parts) !== 2) return null;
        $last = trim($parts[1]);
        if (!preg_match('/[a-zA-Z]/', $last, $u)) return null;
        $term = preg_replace('/\b' . $u[0] . '\b|(?<=\d)' . $u[0] . '(?![a-zA-Z])/', '(k)', $last);
        $first = trim(explode('+', trim($parts[0]))[0]);
        $at = fn(int $i) => RitaExpr::exact(RitaExpr::parse($term), ['k' => RitaQ::of($i)]);
        $want = RitaExpr::exact(RitaExpr::parse($first), []);
        $from = 1;
        if ($want !== null) foreach ([1, 0, 2] as $s) if (($v = $at($s)) !== null && RitaQ::cmp($v, $want) === 0) { $from = $s; break; }
        return ['kind' => 'sum', 'term' => $term, 'var' => 'k', 'upper' => $u[0], 'closed' => $closed, 'from' => $from];
    }
    /** «Сумма первых n нечётных чисел равна n^2»: общий член по слову, формула — из реплики. */
    private function firstN(string $text, string $low): ?array
    {
        $first = $this->dict['word']['first'] ?? '';
        if ($first === '' || !preg_match('/(?<![\p{L}])' . $first . '\p{L}*\s+([a-z])\s+(\p{L}+)/u', $low, $m)) return null;
        $term = $this->find('seriesterm', $m[2]);
        $f = self::formula(preg_replace('/^.*?' . $first . '\p{L}*\s+[a-zA-Z]\s+\p{L}+/us', '', $text));
        if ($term === null || $f === null) return null;
        return ['kind' => 'sum', 'term' => $term, 'var' => 'k', 'upper' => $m[1], 'closed' => trim($f, ' =')];
    }
    /** «Сумма двух чётных чисел чётна» или «сумма двух нечётных чисел делится на 2»: числа через 2m и 2m+1, перебор остатков. */
    private function parity(string $low): ?array
    {
        $op = $this->find('parityop', $low);
        if ($op === null || preg_match('/[a-z]/', $low)) return null;
        $keys = array_keys($this->dict['parity'] ?? []);
        usort($keys, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        $alt = implode('|', array_map(fn($k) => preg_quote((string)$k, '/'), $keys));
        if ($alt === '' || !preg_match_all('/(?<![\p{L}])(' . $alt . ')/u', $low, $m, PREG_OFFSET_CAPTURE)) return null;
        $seq = array_map(fn($w) => $this->dict['parity'][$w[0]], $m[1]);
        $want = null;
        if (count($seq) >= 2) {
            // Если после всех слов чётности стоит предикат делимости («произведение чётного и нечётного делится на 2»), он — цель.
            $lastEnd = $m[1][count($m[1]) - 1][1] + strlen($m[1][count($m[1]) - 1][0]);
            $tail = substr($low, $lastEnd);
            if ($this->find('pred', $tail) === 'div' && preg_match('/(\d+)\D*$/u', $tail, $dk) && (int)$dk[1] >= 1) {
                $want = 'div:' . $dk[1];
            } else {
                $want = array_pop($seq);
            }
        } elseif (count($seq) === 1) {
            $tail = substr($low, $m[1][0][1] + strlen($m[1][0][0]));
            if ($this->find('pred', $tail) === 'div' && preg_match('/(\d+)\D*$/u', $tail, $dk) && (int)$dk[1] >= 1) {
                $want = 'div:' . $dk[1];
            } else return null;
        } else return null;
        $a = $seq[0]; $b = $seq[1] ?? $seq[0];
        $form = fn(string $p, string $v) => $p === 'even' ? "2{$v}" : "(2{$v}+1)";
        return ['kind' => 'forall', 'vars' => ['m', 'k'], 'expr' => $form($a, 'm') . $op . $form($b, 'k'), 'pred' => $want, 'domain' => 'int'];
    }
    /** «Любое простое число нечётно», «всякое чётное число делится на 4»: квантор + свойство-посылка → свойство-следствие. */
    private function quantClass(string $low): ?array
    {
        if ($this->find('quant', $low) === null || preg_match('/[a-z=<>]/', $low)) return null;
        $keys = array_keys($this->dict['pred'] ?? []);
        usort($keys, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        $alt = implode('|', array_map(fn($k) => preg_quote((string)$k, '/'), $keys));
        if ($alt === '' || !preg_match_all('/(?<![\p{L}])(' . $alt . ')\p{L}*/u', $low, $m, PREG_OFFSET_CAPTURE) || count($m[1]) !== 2) return null;
        $readPred = function (int $idx) use ($m, $low): ?string {
            $p = $this->dict['pred'][$m[1][$idx][0]] ?? null;
            if ($p !== 'div') return $p;
            $from = $m[0][$idx][1] + strlen($m[0][$idx][0]);
            $to = isset($m[0][$idx + 1]) ? $m[0][$idx + 1][1] - $from : strlen($low) - $from;
            return preg_match('/(\d+)/u', substr($low, $from, $to), $dk) && (int)$dk[1] >= 1 ? 'div:' . $dk[1] : null;
        };
        $prem = $readPred(0); $goal = $readPred(1);
        if ($prem === null || $goal === null) return null;
        if ($prem === 'even') return ['kind' => 'forall', 'vars' => ['n'], 'expr' => '2*n', 'pred' => $goal, 'domain' => 'nat'];
        if ($prem === 'odd') return ['kind' => 'forall', 'vars' => ['n'], 'expr' => '2*n+1', 'pred' => $goal, 'domain' => 'int'];
        if (str_starts_with($prem, 'div:')) return ['kind' => 'forall', 'vars' => ['n'], 'expr' => substr($prem, 4) . '*n', 'pred' => $goal, 'domain' => 'nat'];
        if ($prem === 'prime') {
            $gt = $this->dict['word']['gt'] ?? '';
            $min = $gt !== '' && preg_match('/(?<![\p{L}])' . preg_quote($gt, '/') . '\s+(\d+)/u', $low, $gm) ? (int)$gm[1] : 1;
            return ['kind' => 'prime_forall', 'min' => $min, 'pred' => $goal];
        }
        return null;
    }
    /** Утверждение → речь. Общий вход и для реплик, и для гипотез. */
    public function verdict(array $c, array $o): array
    {
        $steps = [];
        foreach ($o['steps'] as $s) { $k = 'step.' . array_shift($s); $v = []; foreach ($s as $i => $x) $v[(string)$i] = $x; $steps[] = $this->say($k, $v); }
        $ce = $o['counter'];
        $vals = $ce === null ? '' : implode(', ', array_map(fn($k, $v) => "{$k} = {$v}", array_keys($ce['values']), $ce['values']));
        $pred = $ce === null ? '' : $this->say('pred.' . preg_replace('/:.*$/', '', (string)$ce['right']));
        $key = $o['verdict'] . '.' . $o['method'];
        $text = isset($this->dict['say'][$key]) ? $key : $o['verdict'];
        return [$this->say($text, ['values' => $vals, 'left' => $ce['left'] ?? '', 'right' => $ce['right'] ?? '', 'pred' => $pred, 'factors' => $ce['factors'] ?? '']), $steps, $o['verdict']];
    }
    private function opClaim(string $text, string $low, array $r): ?array
    {
        $c = $this->claim($text, $low);
        if ($c === null) return null;
        $o = (new RitaConjecture())->check($c);
        return in_array($o['method'], ['unparsed', 'unknown_kind'], true) ? null : $this->verdict($c, $o);
    }

    // ---- Алгебра выражений -------------------------------------------------------------------------------------
    /** Выражение из реплики: самая длинная формула без знака сравнения. */
    private static function expr(string $t): ?array
    {
        $f = self::formula($t);
        if ($f === null || preg_match('/[=<>]/', $f) || !preg_match('/[a-zA-Z]/', $f)) return null;
        return RitaExpr::rat(RitaExpr::parse($f));
    }
    private function opPolyExpand(string $t, string $l, array $r): ?array
    {
        $e = self::expr($t);
        return $e === null ? null : [$this->say('poly', ['r' => str_replace(' ', ' ', RitaExpr::show($e))]), []];
    }
    /** Сокращение дроби: числитель делится на знаменатель, если у них один общий линейный множитель; проверка — тождеством. */
    private function opPolySimplify(string $t, string $l, array $r): ?array
    {
        $e = self::expr($t);
        if ($e === null) return null;
        $vars = [...$e['n']->vars(), ...$e['d']->vars()];
        $v = $vars[0] ?? 'x';
        if ($e['d']->constant() === null && count(array_unique($vars)) === 1) {
            foreach (self::roots($e['d'], $v) as $x) {
                $q = self::divide($e['n'], $x, $v); $d = self::divide($e['d'], $x, $v);
                if ($q !== null && $d !== null) $e = ['n' => $q, 'd' => $d];
            }
        }
        return [$this->say('poly', ['r' => RitaExpr::show($e)]), []];
    }
    /** Рациональные корни многочлена с целыми коэффициентами. @return list<array> */
    private static function roots(RitaPoly $p, string $v): array
    {
        $c = [];
        foreach ($p->t as $x) $c[$x['m'][$v] ?? 0] = $x['c'];
        $l = gmp_init(1);
        foreach ($c as $q) $l = gmp_lcm($l, $q[1]);
        $deg = max(array_keys($c));
        $lead = gmp_abs($c[$deg][0] * gmp_div_q($l, $c[$deg][1]));
        $low = min(array_keys($c));
        $free = gmp_abs($c[$low][0] * gmp_div_q($l, $c[$low][1]));
        if (gmp_cmp($free, 100000) > 0 || gmp_cmp($lead, 10000) > 0) return [];
        $out = $low > 0 ? [RitaQ::of(0)] : [];
        for ($a = 1, $A = (int)gmp_strval($free); $a <= $A; $a++) if ($A % $a === 0) for ($b = 1, $B = (int)gmp_strval($lead); $b <= $B; $b++) if ($B % $b === 0) foreach ([1, -1] as $s) {
            $q = RitaQ::of($s * $a, $b);
            $val = $p->at([$v => $q]);
            if ($val !== null && RitaQ::zero($val) && !in_array(RitaQ::text($q), array_map([RitaQ::class, 'text'], $out), true)) $out[] = $q;
        }
        return $out;
    }
    /** Деление на (v − x) схемой Горнера; null — не делится. */
    private static function divide(RitaPoly $p, array $x, string $v): ?RitaPoly
    {
        $deg = $p->degree($v); $c = [];
        foreach ($p->t as $m) $c[$m['m'][$v] ?? 0] = $m['c'];
        $r = new RitaPoly(); $acc = RitaQ::of(0);
        for ($i = $deg; $i >= 0; $i--) {
            $acc = RitaQ::add(RitaQ::mul($acc, $x), $c[$i] ?? RitaQ::of(0));
            if ($i > 0) $r = $r->add(RitaPoly::num($acc)->mul($i > 1 ? RitaPoly::atom($v)->pow($i - 1) : RitaPoly::num(RitaQ::of(1))));
        }
        return RitaQ::zero($acc) ? $r : null;
    }
    private function opPolyFactor(string $t, string $l, array $r): ?array
    {
        $e = self::expr($t);
        if ($e === null || count($e['n']->vars()) !== 1) return null;
        $v = $e['n']->vars()[0]; $p = $e['n']; $parts = [];
        foreach (self::roots($p, $v) as $x) {
            while (($q = self::divide($p, $x, $v)) !== null) {
                $parts[] = '(' . $v . (gmp_sign($x[0]) < 0 ? ' + ' . RitaQ::text(RitaQ::neg($x)) : ($x[0] == 0 ? '' : ' − ' . RitaQ::text($x))) . ')';
                $p = $q;
                if ($p->constant() !== null) break;
            }
        }
        if ($parts === []) return null;
        $k = $p->constant();
        $rest = $k !== null ? (RitaQ::cmp($k, RitaQ::of(1)) === 0 ? '' : RitaQ::text($k)) : '(' . $p->text() . ')';
        return [$this->say('poly', ['r' => $rest . implode('', $parts)]), []];
    }
    private function opVectorLen(string $t, string $l, array $r): ?array
    {
        $v = self::vectors($t);
        if (count($v) !== 1) return null;
        return [$this->say('vector.len', ['r' => self::rootText(RitaLinear::dot($v[0], $v[0]))]), []];
    }
    private static function rootText(array $q): string
    {
        $s = sqrt(RitaQ::float($q));
        $n = (int)round($s);
        return RitaQ::cmp(RitaQ::of($n * $n), $q) === 0 ? (string)$n : str_replace('.', ',', rtrim(rtrim(sprintf('%.4f', $s), '0'), '.'));
    }
    private function opVectorAngle(string $t, string $l, array $r): ?array
    {
        $v = self::vectors($t);
        if (count($v) < 2) return null;
        $c = RitaQ::float(RitaLinear::dot($v[0], $v[1])) / sqrt(RitaQ::float(RitaLinear::dot($v[0], $v[0])) * RitaQ::float(RitaLinear::dot($v[1], $v[1])));
        return [$this->say('vector.angle', ['r' => str_replace('.', ',', rtrim(rtrim(sprintf('%.2f', rad2deg(acos(max(-1.0, min(1.0, $c))))), '0'), '.'))]), []];
    }
    private function opPointDist(string $t, string $l, array $r): ?array
    {
        $v = self::vectors($t);
        if (count($v) < 2 || count($v[0]) !== count($v[1])) return null;
        $d = array_map(fn($a, $b) => RitaQ::sub($a, $b), $v[0], $v[1]);
        return [$this->say('dist', ['r' => self::rootText(RitaLinear::dot($d, $d))]), []];
    }
    private function opSolid(string $t, string $l, array $x): ?array
    {
        $n = self::nums($t);
        if ($n === []) return null;
        $f = fn(array $q) => RitaQ::float($q);
        $kind = $this->find('solid', $l);
        $r = $this->find('diam', $l) !== null ? RitaQ::div($n[0], RitaQ::of(2)) : $n[0];
        if ($kind === 'ball') { $k = RitaQ::mul(RitaQ::of(4, 3), RitaQ::pow($r, 3)); }
        elseif ($kind === 'cylinder' && isset($n[1])) { $k = RitaQ::mul(RitaQ::mul($r, $r), $n[1]); }
        elseif ($kind === 'cone' && isset($n[1])) { $k = RitaQ::mul(RitaQ::mul(RitaQ::mul($r, $r), $n[1]), RitaQ::of(1, 3)); }
        elseif ($kind === 'cube') return [$this->say('solid.plain', ['r' => RitaQ::text(RitaQ::pow($n[0], 3))]), []];
        else return null;
        return [$this->say('solid', ['k' => RitaQ::text($k), 'r' => str_replace('.', ',', sprintf('%.2f', $f($k) * M_PI))]), []];
    }
    private function opFractionCut(string $t, string $l, array $x): ?array
    {
        if (!preg_match('/(\d+)\s*\/\s*(\d+)/', $t, $m) || (int)$m[2] === 0) return null;
        return [$this->say('fraction', ['r' => RitaQ::text(RitaQ::of($m[1], $m[2]))]), []];
    }
    private function opPolygonDiag(string $t, string $l, array $x): ?array
    {
        $n = $this->find('polygon', $l);
        if ($n === null && preg_match('/(\d+)/', $l, $m)) $n = $m[1];
        return $n === null || (int)$n < 3 ? null : [$this->say('polygon.diag', ['r' => intdiv((int)$n * ((int)$n - 3), 2)]), []];
    }
    /** Площади плоских фигур: вид и формула — данные, числа берутся по порядку. */
    private function opArea(string $t, string $l, array $x): ?array
    {
        $f = $this->find('areaform', $l);
        if ($f === null) return null;
        [$cnt, $form] = explode('|', $f);
        $n = self::nums($t);
        if (count($n) !== (int)$cnt) return null;
        $v = [];
        foreach ($n as $i => $q) $v['a' . ($i + 1)] = $q;
        $r = RitaExpr::exact(RitaExpr::parse($form), $v);
        return $r === null ? null : [$this->say('area', ['r' => RitaQ::text($r)]), []];
    }
    private function opPolygonAngles(string $t, string $l, array $x): ?array
    {
        $n = $this->find('polygon', $l);
        if ($n === null && preg_match('/(\d+)/', $l, $m)) $n = $m[1];
        if ($n === null || (int)$n < 3) return null;
        return [$this->say('polygon', ['r' => ((int)$n - 2) * 180]), []];
    }
    private function opBase(string $t, string $l, array $x): ?array
    {
        if (!preg_match('/\d+/', $l, $m)) return null;
        $to = $this->find('baseto', $l);
        if ($to === null) return null;
        [$from, $into] = array_map('intval', explode('>', $to));
        if (!preg_match('/^[0-' . ($from - 1) . ']+$/', $m[0])) return null;
        return [$this->say('base', ['a' => $m[0], 'f' => $from, 'r' => gmp_strval(gmp_init($m[0], $from), $into), 'b' => $into]), []];
    }
    private function opRootN(string $t, string $l, array $x): ?array
    {
        $n = self::nums($t);
        $k = $this->find('rootdeg', $l);
        if ($k === null || count($n) !== 1) return null;
        $v = RitaQ::float($n[0]) ** (1 / (int)$k);
        $i = (int)round($v);
        return [$this->say('rootn', ['r' => RitaQ::cmp(RitaQ::pow(RitaQ::of($i), (int)$k), $n[0]) === 0 ? (string)$i : str_replace('.', ',', sprintf('%.4f', $v))]), []];
    }

    // ---- Логика -----------------------------------------------------------------------------------------------
    /** Слова связок → знаки; переменные — одиночные латинские буквы, остальное отбрасывается. */
    private function logic(string $s): string
    {
        preg_match_all('/¬|∧|∨|→|↔|⇒|⇔|<->|->|[!&|()]|[\p{L}]+/u', self::fold($s), $m);
        $o = [];
        foreach ($m[0] as $t) {
            if (preg_match('/^[a-z]\d?$/', $t)) $o[] = strtoupper($t);
            elseif (!preg_match('/^\p{L}/u', $t)) $o[] = $t;
            elseif (isset($this->dict['logic'][$t])) $o[] = $this->dict['logic'][$t];
            else foreach ($this->dict['logic'] ?? [] as $k => $sym) if (mb_strlen((string)$k) > 3 && str_starts_with($t, (string)$k)) { $o[] = $sym; break; }
        }
        return implode(' ', $o);
    }
    private function opLogicEntail(string $text, string $low, array $r): ?array
    {
        $parts = preg_split('/(?<![\p{L}])' . ($this->dict['word']['from'] ?? '') . '(?![\p{L}])/u', $low, 2);
        if (count($parts) !== 2) return null;
        $goal = $this->logic($parts[0]);
        $and = $this->dict['word']['and'] ?? '';
        $ps = array_values(array_filter(array_map(fn($x) => $this->logic($x), preg_split('/,|(?<![\p{L}])' . $and . '(?![\p{L}])/u', $parts[1]))));
        if ($goal === '' || $ps === []) return null;
        $e = RitaProp::entails($ps, $goal);
        if ($e['follows']) return [$this->say('entail.yes'), [$this->say('entail.how', ['rows' => $e['rows']])], 'proved'];
        return [$this->say('entail.no', ['model' => self::model($e['counter'])]), [], 'refuted'];
    }
    private static function model(array $v): string { return implode(', ', array_map(fn($k, $x) => $k . ' = ' . ($x ? '1' : '0'), array_keys($v), $v)); }
    private function opLogicClass(string $text, string $low, array $r): ?array
    {
        $f = $this->logic($low);
        if ($f === '' || !preg_match('/[A-Z]/', $f)) return null;
        $t = RitaProp::table($f);
        return [$this->say('logic.' . $t['class'], ['f' => $f]), [$this->say('logic.rows', ['n' => count($t['rows'])])], $t['class'] === 'tautology' ? 'proved' : null];
    }
    private function opLogicTable(string $text, string $low, array $r): ?array
    {
        $f = $this->logic($low);
        if ($f === '' || !preg_match('/[A-Z]/', $f)) return null;
        $t = RitaProp::table($f);
        $lines = array_map(fn($row) => implode(' ', array_map(fn($x) => $x ? '1' : '0', $row)), $t['rows']);
        return [$this->say('logic.table', ['head' => implode(' ', $t['vars']), 'rows' => implode('; ', $lines)]), [], null];
    }

    // ---- Матрицы, векторы, множества, комплексные -------------------------------------------------------------
    private function opMatrixDet(string $t, string $l, array $r): ?array { $m = self::matrices($t); return $m === [] ? null : [$this->say('matrix.det', ['r' => RitaQ::text(RitaLinear::det($m[0]))]), []]; }
    private function opMatrixMul(string $t, string $l, array $r): ?array { $m = self::matrices($t); return count($m) < 2 ? null : [$this->say('matrix.mul', ['r' => RitaLinear::text(RitaLinear::mul($m[0], $m[1]))]), []]; }
    private function opMatrixAdd(string $t, string $l, array $r): ?array { $m = self::matrices($t); return count($m) < 2 ? null : [$this->say('matrix.add', ['r' => RitaLinear::text(RitaLinear::add($m[0], $m[1]))]), []]; }
    private function opMatrixInv(string $t, string $l, array $r): ?array
    {
        $m = self::matrices($t);
        if ($m === []) return null;
        $i = RitaLinear::inverse($m[0]);
        return [$i === null ? $this->say('matrix.singular') : $this->say('matrix.inv', ['r' => RitaLinear::text($i)]), []];
    }
    private function opMatrixRank(string $t, string $l, array $r): ?array { $m = self::matrices($t); return $m === [] ? null : [$this->say('matrix.rank', ['r' => RitaLinear::rank($m[0])]), []]; }
    private function opMatrixT(string $t, string $l, array $r): ?array { $m = self::matrices($t); return $m === [] ? null : [$this->say('matrix.t', ['r' => RitaLinear::text(RitaLinear::transpose($m[0]))]), []]; }
    private function opVectorDot(string $t, string $l, array $r): ?array { $v = self::vectors($t); return count($v) < 2 ? null : [$this->say('vector.dot', ['r' => RitaQ::text(RitaLinear::dot($v[0], $v[1]))]), []]; }
    private function opVectorCross(string $t, string $l, array $r): ?array { $v = self::vectors($t); return count($v) < 2 ? null : [$this->say('vector.cross', ['r' => RitaLinear::text(RitaLinear::cross($v[0], $v[1]))]), []]; }
    private function sets(string $t): array
    {
        preg_match_all('/\{([^{}]*)\}/u', $t, $m);
        return array_map(fn($b) => array_values(array_unique(array_map('trim', preg_split('/[,;]/', $b, -1, PREG_SPLIT_NO_EMPTY)))), $m[1]);
    }
    private function setOp(string $t, string $key, callable $f): ?array
    {
        $s = $this->sets($t);
        if (count($s) < 2) return null;
        $r = array_values($f($s[0], $s[1]));
        natsort($r);
        return [$this->say($key, ['r' => '{' . implode(', ', $r) . '}']), []];
    }
    private function opSetInter(string $t, string $l, array $r): ?array { return $this->setOp($t, 'set.inter', 'array_intersect'); }
    private function opSetUnion(string $t, string $l, array $r): ?array { return $this->setOp($t, 'set.union', fn($a, $b) => array_unique([...$a, ...$b])); }
    private function opSetDiff(string $t, string $l, array $r): ?array { return $this->setOp($t, 'set.diff', 'array_diff'); }
    /** Комплексное выражение: многочлен от i, i² = −1; деление — умножением на сопряжённое. */
    private function opComplex(string $t, string $l, array $x): ?array
    {
        if (!preg_match('/[\d\s(]i(?![a-z])/', $t)) return null;
        $f = self::formula($t);
        if ($f === null || !preg_match('/^[\d\s+\-*\/^().i]+$/', $f)) return null;
        $v = self::cval(RitaExpr::parse($f));
        $re = RitaQ::text($v[0]); $im = RitaQ::text($v[1]);
        $s = RitaQ::zero($v[1]) ? $re : (RitaQ::zero($v[0]) ? $im . 'i' : $re . (gmp_sign($v[1][0]) < 0 ? ' − ' . RitaQ::text(RitaQ::neg($v[1])) : ' + ' . $im) . 'i');
        return [$this->say('complex', ['r' => $s]), []];
    }
    private static function cval(array $e): array
    {
        $z = RitaQ::of(0);
        switch ($e[0]) {
            case 'n': return [$e[1], $z];
            case 'v': if ($e[1] !== 'i') throw new InvalidArgumentException('var'); return [$z, RitaQ::of(1)];
            case 'neg': $a = self::cval($e[1]); return [RitaQ::neg($a[0]), RitaQ::neg($a[1])];
            case '+': case '-': $a = self::cval($e[1]); $b = self::cval($e[2]); return $e[0] === '+' ? [RitaQ::add($a[0], $b[0]), RitaQ::add($a[1], $b[1])] : [RitaQ::sub($a[0], $b[0]), RitaQ::sub($a[1], $b[1])];
            case '*': $a = self::cval($e[1]); $b = self::cval($e[2]); return self::cmul($a, $b);
            case '/':
                $a = self::cval($e[1]); $b = self::cval($e[2]);
                $n = RitaQ::add(RitaQ::mul($b[0], $b[0]), RitaQ::mul($b[1], $b[1]));
                $p = self::cmul($a, [$b[0], RitaQ::neg($b[1])]);
                return [RitaQ::div($p[0], $n), RitaQ::div($p[1], $n)];
            case '^':
                $a = self::cval($e[1]); $k = self::cval($e[2]);
                if (!RitaQ::zero($k[1]) || !RitaQ::int($k[0]) || gmp_sign($k[0][0]) < 0 || gmp_cmp($k[0][0], 1000) > 0) throw new InvalidArgumentException('pow');
                $r = [RitaQ::of(1), $z];
                for ($i = 0, $n = (int)gmp_strval($k[0][0]); $i < $n; $i++) $r = self::cmul($r, $a);
                return $r;
        }
        throw new InvalidArgumentException('node');
    }
    private static function cmul(array $a, array $b): array { return [RitaQ::sub(RitaQ::mul($a[0], $b[0]), RitaQ::mul($a[1], $b[1])), RitaQ::add(RitaQ::mul($a[0], $b[1]), RitaQ::mul($a[1], $b[0]))]; }

    // ---- Числа ------------------------------------------------------------------------------------------------
    private static function ints(string $t): array { return array_values(array_filter(self::nums($t), [RitaQ::class, 'int'])); }
    private function opGcd(string $t, string $l, array $r): ?array { $n = self::ints($t); if (count($n) < 2) return null; $g = $n[0][0]; foreach ($n as $x) $g = gmp_gcd($g, $x[0]); return [$this->say('gcd', ['r' => gmp_strval($g)]), []]; }
    private function opLcm(string $t, string $l, array $r): ?array { $n = self::ints($t); if (count($n) < 2) return null; $g = $n[0][0]; foreach ($n as $x) $g = gmp_lcm($g, $x[0]); return [$this->say('lcm', ['r' => gmp_strval($g)]), []]; }
    private function opMod(string $t, string $l, array $r): ?array
    {
        $n = self::ints($t);
        if (count($n) < 2 || gmp_sign($n[1][0]) === 0) return null;
        return [$this->say('mod', ['r' => gmp_strval(gmp_mod($n[0][0], gmp_abs($n[1][0]))), 'q' => gmp_strval(gmp_div_q($n[0][0], $n[1][0], GMP_ROUND_MINUSINF))]), []];
    }
    private function opPrime(string $t, string $l, array $r): ?array
    {
        $n = self::ints($t);
        if (count($n) !== 1) return null;
        $v = $n[0][0];
        if (gmp_cmp($v, 2) < 0) return [$this->say('prime.neither', ['n' => gmp_strval($v)]), []];
        if (gmp_prob_prime($v, 40) === 2 || (gmp_prob_prime($v, 40) === 1 && gmp_cmp($v, gmp_pow(10, 14)) < 0)) return [$this->say('prime.yes', ['n' => gmp_strval($v)]), []];
        if (gmp_prob_prime($v, 40) === 1) return [$this->say('prime.maybe', ['n' => gmp_strval($v)]), []];
        return [$this->say('prime.no', ['n' => gmp_strval($v), 'f' => implode('·', RitaConjecture::primes($v))]), []];
    }
    private function opFactor(string $t, string $l, array $r): ?array { $n = self::ints($t); return count($n) !== 1 ? null : [$this->say('factor', ['n' => gmp_strval($n[0][0]), 'f' => implode('·', RitaConjecture::primes($n[0][0]))]), []]; }
    private function opPow(string $t, string $l, array $r): ?array
    {
        $n = self::nums($t);
        if (count($n) !== 2 || !RitaQ::int($n[1]) || gmp_cmp(gmp_abs($n[1][0]), 100000) > 0) return null;
        return [$this->say('pow', ['a' => RitaQ::text($n[0]), 'b' => RitaQ::text($n[1]), 'r' => RitaQ::text(RitaQ::pow($n[0], (int)gmp_strval($n[1][0])))]), []];
    }
    /** Числовое выражение со степенью: точное значение любой длины. */
    private function opExactExpr(string $t, string $l, array $r): ?array
    {
        $f = self::formula($t);
        if ($f === null || !str_contains($f, '^') || preg_match('/[a-zA-Z=]/', $f)) return null;
        $v = RitaExpr::exact(RitaExpr::parse($f), []);
        return $v === null ? null : [$this->say('expr', ['f' => $f, 'r' => RitaQ::text($v)]), []];
    }
    private function opLogValue(string $t, string $l, array $r): ?array
    {
        $n = self::nums($t);
        if (count($n) !== 2 || gmp_sign($n[0][0]) <= 0 || gmp_sign($n[1][0]) <= 0 || RitaQ::cmp($n[1], RitaQ::of(1)) === 0) return null;
        [$x, $b] = $n;
        $f = log(RitaQ::float($x)) / log(RitaQ::float($b));
        for ($q = 1; $q <= 12; $q++) {
            $p = (int)round($f * $q);
            if (abs($f * $q - $p) < 1e-9 && RitaQ::cmp(RitaQ::pow($b, $p), RitaQ::pow($x, $q)) === 0)
                return [$this->say('log', ['x' => RitaQ::text($x), 'b' => RitaQ::text($b), 'r' => RitaQ::text(RitaQ::of($p, $q))]), []];
        }
        return [$this->say('log.approx', ['x' => RitaQ::text($x), 'b' => RitaQ::text($b), 'r' => str_replace('.', ',', sprintf('%.6f', $f))]), []];
    }
    private function opTrigValue(string $t, string $l, array $r): ?array
    {
        $fn = $this->find('trig', $l);
        $n = self::ints($t);
        if ($fn === null || count($n) !== 1) return null;
        $d = (int)gmp_strval(gmp_mod($n[0][0], 360));
        $s = in_array($fn, ['sin', 'cos'], true) ? 1 : 1;
        // Приведение к первой четверти: знак и острый угол.
        $a = $d % 180; if ($a > 90) $a = 180 - $a;
        $sign = match ($fn) { 'sin' => $d > 180 ? -1 : 1, 'cos' => $d > 90 && $d < 270 ? -1 : 1, default => ($d > 90 && $d < 180) || $d > 270 ? -1 : 1 };
        $v = $this->dict['trigtab']["{$fn}:{$a}"] ?? null;
        if ($v === null) return [$this->say('trig.approx', ['f' => $this->say('fn.' . $fn), 'd' => $d, 'r' => str_replace('.', ',', sprintf('%.6f', match ($fn) { 'sin' => sin(deg2rad($d)), 'cos' => cos(deg2rad($d)), default => tan(deg2rad($d)) }))]), []];
        if ($v === '-') return [$this->say('trig.none', ['f' => $this->say('fn.' . $fn), 'd' => $d]), []];
        $pre = $sign < 0 && $v !== '0' ? '−' : '';
        return [$this->say('trig', ['f' => $this->say('fn.' . $fn), 'd' => $n[0][0], 'r' => $pre . $v]), []];
    }
    private function opStats(string $t, string $l, array $r): ?array
    {
        $n = self::nums($t);
        if (count($n) < 2) return null;
        usort($n, [RitaQ::class, 'cmp']);
        $s = RitaQ::of(0); foreach ($n as $x) $s = RitaQ::add($s, $x);
        $c = count($n); $h = intdiv($c, 2);
        $med = $c % 2 ? $n[$h] : RitaQ::div(RitaQ::add($n[$h - 1], $n[$h]), RitaQ::of(2));
        return [$this->say('stats', ['mean' => RitaQ::text(RitaQ::div($s, RitaQ::of($c))), 'median' => RitaQ::text($med)]), []];
    }
    private function opCircle(string $t, string $l, array $x): ?array
    {
        $n = self::nums($t);
        if (count($n) !== 1) return null;
        $r = $this->find('diam', $l) !== null ? RitaQ::div($n[0], RitaQ::of(2)) : $n[0];
        $area = $this->find('area', $l) !== null;
        $k = $area ? RitaQ::mul($r, $r) : RitaQ::mul(RitaQ::of(2), $r);
        return [$this->say($area ? 'circle.area' : 'circle.len', ['k' => RitaQ::text($k), 'r' => str_replace('.', ',', sprintf('%.2f', RitaQ::float($k) * M_PI))]), []];
    }
    private function opSeriesSum(string $t, string $l, array $x): ?array
    {
        $n = self::nums($t);
        if (count($n) < 3) return null;
        $d = RitaQ::sub($n[1], $n[0]); $arith = true; $geo = !RitaQ::zero($n[0]);
        $q = $geo ? RitaQ::div($n[1], $n[0]) : RitaQ::of(0);
        for ($i = 1; $i < count($n); $i++) {
            if (RitaQ::cmp(RitaQ::sub($n[$i], $n[$i - 1]), $d) !== 0) $arith = false;
            if ($geo && (RitaQ::zero($n[$i - 1]) || RitaQ::cmp(RitaQ::div($n[$i], $n[$i - 1]), $q) !== 0)) $geo = false;
        }
        if (!$arith && !$geo) return null;
        $s = RitaQ::of(0); foreach ($n as $v) $s = RitaQ::add($s, $v);
        return [$this->say($arith ? 'series.arith' : 'series.geo', ['r' => RitaQ::text($s), 'd' => RitaQ::text($arith ? $d : $q), 'n' => count($n)]), []];
    }
}
