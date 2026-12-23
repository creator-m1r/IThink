<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaPoly.php';

/**
 * Проверка утверждений (Rita/docs/73-MATH-FORMAL.md). Исход — один из трёх:
 *   proved   доказано: равенство нормальных форм, перебор всех остатков, индукция, полный разбор случаев;
 *   refuted  опровергнуто контрпримером — точным, проверяемым подстановкой;
 *   open     ни то ни другое. Сколько бы примеров ни подошло, «open» не становится «proved».
 * Утверждение — данные, не текст; речь о нём строит RitaFormal, ход — коды шагов с числами (слова — в данных).
 *   ['kind'=>'identity','lhs'=>..,'rhs'=>..]
 *   ['kind'=>'sum','term'=>..,'var'=>'k','upper'=>'n','closed'=>..,'from'=>1]
 *   ['kind'=>'forall','vars'=>['n'],'expr'=>..,'pred'=>'prime|even|odd|div:K|pos|nonneg','domain'=>'nat|int']
 *   ['kind'=>'ineq','lhs'=>..,'op'=>'<|>|<=|>=','rhs'=>..,'domain'=>'real|nat']
 * @return array{verdict:string,method:string,steps:list<array>,counter:?array}
 */
final class RitaConjecture
{
    private const SEARCH = 2000;

    public function check(array $c): array
    {
        try {
            return match ($c['kind'] ?? '') {
                'identity' => $this->identity((string)$c['lhs'], (string)$c['rhs']),
                'sum' => $this->sum($c),
                'forall' => $this->forall($c),
                'prime_forall' => $this->primeForall($c),
                'ineq' => $this->ineq($c),
                default => self::out('open', 'unknown_kind', []),
            };
        } catch (DivisionByZeroError) { return self::out('open', 'division_by_zero', []); }
        catch (InvalidArgumentException) { return self::out('open', 'unparsed', []); }
    }

    private static function out(string $v, string $m, array $steps, ?array $counter = null): array { return ['verdict' => $v, 'method' => $m, 'steps' => $steps, 'counter' => $counter]; }

    private function identity(string $l, string $r): array
    {
        $a = RitaExpr::parse($l); $b = RitaExpr::parse($r);
        $ra = RitaExpr::rat($a); $rb = RitaExpr::rat($b);
        $steps = [['normal', RitaExpr::show($ra), RitaExpr::show($rb)]];
        if (RitaExpr::same($ra, $rb)) return self::out('proved', 'normal_form', $steps);
        // Нормальные формы различны. Для многочленов это уже опровержение, контрпример ищется точно.
        $vars = array_values(array_unique([...RitaExpr::vars($a), ...RitaExpr::vars($b)]));
        $atoms = array_filter([...$ra['n']->vars(), ...$rb['n']->vars(), ...$ra['d']->vars(), ...$rb['d']->vars()], fn($v) => str_contains($v, '('));
        if ($vars === []) return $atoms === [] ? self::out('refuted', 'numbers', $steps, ['values' => [], 'left' => RitaExpr::show($ra), 'right' => RitaExpr::show($rb)]) : $this->numeric($a, $b, [], $steps);
        if ($atoms === []) {
            foreach (self::points($vars) as $p) {
                $va = self::value($ra, $p); $vb = self::value($rb, $p);
                if ($va !== null && $vb !== null && RitaQ::cmp($va, $vb) !== 0) return self::out('refuted', 'exact_point', $steps, ['values' => array_map([RitaQ::class, 'text'], $p), 'left' => RitaQ::text($va), 'right' => RitaQ::text($vb)]);
            }
            return self::out('open', 'no_counterexample', $steps);
        }
        return $this->numeric($a, $b, $vars, $steps);
    }

    /** Функции: контрпример — по числам с запасом точности; совпадение чисел ничего не доказывает. */
    private function numeric(array $a, array $b, array $vars, array $steps): array
    {
        $grid = [0.3, 0.7, 1.1, 1.9, 2.3, 0.45];
        foreach ($grid as $i => $x) {
            $v = []; foreach ($vars as $j => $n) $v[$n] = $grid[($i + $j) % count($grid)];
            $l = RitaExpr::float($a, $v); $r = RitaExpr::float($b, $v);
            if (is_finite($l) && is_finite($r) && abs($l - $r) > 1e-6 * max(1.0, abs($l), abs($r)))
                return self::out('refuted', 'numeric_point', $steps, ['values' => array_map(fn($f) => (string)$f, $v), 'left' => sprintf('%.6f', $l), 'right' => sprintf('%.6f', $r)]);
        }
        return self::out('open', 'no_counterexample', [...$steps, ['checked', count($grid)]]);
    }

    private static function value(array $r, array $p): ?array
    {
        $d = $r['d']->at($p);
        if ($d === null || RitaQ::zero($d)) return null;
        $n = $r['n']->at($p);
        return $n === null ? null : RitaQ::div($n, $d);
    }

    /** Точки поиска: сетка малых целых и дробей. */
    private static function points(array $vars): iterable
    {
        $base = [RitaQ::of(1), RitaQ::of(2), RitaQ::of(3), RitaQ::of(-1), RitaQ::of(0), RitaQ::of(1, 2), RitaQ::of(5), RitaQ::of(-2), RitaQ::of(7)];
        $n = count($base);
        for ($i = 0; $i < 400; $i++) {
            $p = []; $k = $i;
            foreach ($vars as $j => $v) { $p[$v] = $base[($k + $j * 3) % $n]; $k = intdiv($k, $n) + $j + 1; }
            yield $p;
        }
    }

    /** Индукция: Σ term(k), k = from..n равна closed(n). База — подстановкой, шаг — тождеством closed(n) − closed(n−1) = term(n). */
    private function sum(array $c): array
    {
        $k = (string)($c['var'] ?? 'k'); $n = (string)($c['upper'] ?? 'n'); $from = (int)($c['from'] ?? 1);
        $term = RitaExpr::rat(RitaExpr::parse((string)$c['term']));
        $g = RitaExpr::rat(RitaExpr::parse((string)$c['closed']));
        $at = fn(array $r, string $v, RitaPoly $by) => ['n' => $r['n']->subst($v, $by), 'd' => $r['d']->subst($v, $by)];
        $q = fn(int $i) => RitaPoly::num(RitaQ::of($i));
        $base = self::value($at($g, $n, $q($from)), []);
        $first = self::value($at($term, $k, $q($from)), []);
        if ($base === null || $first === null) return self::out('open', 'unparsed', []);
        $steps = [['base', $from, RitaQ::text($first), RitaQ::text($base)]];
        if (RitaQ::cmp($base, $first) !== 0) return self::out('refuted', 'induction_base', $steps, ['values' => [$n => (string)$from], 'left' => RitaQ::text($first), 'right' => RitaQ::text($base)]);
        $prev = $at($g, $n, RitaPoly::atom($n)->sub($q(1)));
        $diff = ['n' => $g['n']->mul($prev['d'])->sub($prev['n']->mul($g['d'])), 'd' => $g['d']->mul($prev['d'])];
        $tn = $at($term, $k, RitaPoly::atom($n));
        $steps[] = ['step', RitaExpr::show($diff), RitaExpr::show($tn)];
        if (RitaExpr::same($diff, $tn)) return self::out('proved', 'induction', $steps);
        // Шаг не сошёлся: ищется первое n, где сумма расходится с формулой.
        $s = RitaQ::of(0);
        for ($i = $from; $i < $from + 200; $i++) {
            $t = self::value($at($term, $k, $q($i)), []); $v = self::value($at($g, $n, $q($i)), []);
            if ($t === null || $v === null) break;
            $s = RitaQ::add($s, $t);
            if (RitaQ::cmp($s, $v) !== 0) return self::out('refuted', 'partial_sum', $steps, ['values' => [$n => (string)$i], 'left' => RitaQ::text($s), 'right' => RitaQ::text($v)]);
        }
        return self::out('open', 'no_counterexample', $steps);
    }

    private function forall(array $c): array
    {
        $vars = array_values((array)$c['vars']); $pred = (string)$c['pred']; $dom = (string)($c['domain'] ?? 'nat');
        // Незнакомое условие — не нарушение, а непонятое: отказ, а не опровержение.
        if (!preg_match('/^(prime|even|odd|pos|nonneg|div:[1-9]\d*)$/', $pred)) return self::out('open', 'unparsed', []);
        $tree = RitaExpr::parse((string)$c['expr']);
        if (array_diff(RitaExpr::vars($tree), $vars) !== []) return self::out('open', 'unparsed', []);
        $r = RitaExpr::rat($tree);
        $den = $r['d']->constant();
        // Степень с переменной в показателе — атом: перебора остатков нет, только точный поиск контрпримера.
        $atoms = array_filter($r['n']->vars(), fn($v) => str_contains($v, '('));
        if ($den === null || $atoms !== []) return $this->search($tree, $vars, $pred, $dom, []);
        $mod = $pred === 'even' || $pred === 'odd' ? 2 : (str_starts_with($pred, 'div:') ? (int)substr($pred, 4) : 0);
        if ($mod > 0) return $this->residues($r['n'], $vars, $pred, $mod, $dom);
        if ($pred === 'pos' || $pred === 'nonneg') { $o = $this->sign($r['n'], $vars, $pred, $dom); if ($o !== null) return $o; }
        return $this->search($tree, $vars, $pred, $dom, []);
    }

    /** Утверждение о всех простых числах (с необязательной нижней границей p > min). */
    private function primeForall(array $c): array
    {
        $pred = (string)($c['pred'] ?? ''); $min = (int)($c['min'] ?? 1);
        if (!preg_match('/^(prime|even|odd|pos|nonneg|div:[1-9]\d*)$/', $pred)) return self::out('open', 'unparsed', []);
        $checked = 0;
        for ($p = max(2, $min + 1); $p <= 4000; $p++) {
            if (gmp_prob_prime(gmp_init($p, 10), 20) === 0) continue;
            $q = RitaQ::of($p);
            $checked++;
            if (!self::holds($q, $pred)) {
                return self::out('refuted', 'search', [], ['values' => ['p' => (string)$p], 'left' => (string)$p, 'right' => $pred, 'factors' => $pred === 'prime' ? self::factors($q) : null]);
            }
        }
        // Всякое простое p > 2 не делится на 2 (иначе составное) и положительно.
        if (in_array($pred, ['pos', 'nonneg', 'prime'], true)) return self::out('proved', 'numbers', []);
        if ($pred === 'odd' && $min >= 2) return self::out('proved', 'residues', [['residues', 2, 1, 2]]);
        return self::out('open', 'no_counterexample', [['checked', $checked]]);
    }

    /**
     * Делимость для всех целых: значение многочлена с целыми коэффициентами зависит только от остатков переменных.
     * Дробные коэффициенты с общим знаменателем D: берутся остатки по mod·D. Перебор всех остатков — доказательство.
     */
    private function residues(RitaPoly $p, array $vars, string $pred, int $mod, string $dom): array
    {
        $lcm = gmp_init(1);
        foreach ($p->t as $x) $lcm = gmp_lcm($lcm, $x['c'][1]);
        $m = $mod * (int)gmp_strval($lcm);
        if ($m > 5000 || $m ** count($vars) > 400000) return $this->search(RitaExpr::parse(str_replace(['·', '−', ' '], ['*', '-', ''], $p->text())), $vars, $pred, $dom, []);
        $total = 0; $want = $pred === 'odd' ? 1 : 0; $points = [[]];
        foreach ($vars as $v) { $next = []; foreach ($points as $pt) for ($i = 0; $i < $m; $i++) $next[] = $pt + [$v => $i]; $points = $next; }
        foreach ($points as $pt) {
            $val = $p->at(array_map(fn($i) => RitaQ::of($i), $pt));
            if ($val === null) return self::out('open', 'unparsed', []);
            $total++;
            if (!RitaQ::int($val) || (int)gmp_strval(gmp_mod($val[0], $mod)) !== $want) {
                // Контрпример из области: у натуральных остаток 0 — это число m, а не ноль.
                $show = $dom === 'nat' ? array_map(fn($i) => $i === 0 ? $m : $i, $pt) : $pt;
                $real = $p->at(array_map(fn($i) => RitaQ::of($i), $show));
                return self::out('refuted', 'residue', [], ['values' => array_map('strval', $show), 'left' => RitaQ::text($real ?? $val), 'right' => $pred]);
            }
        }
        return self::out('proved', 'residues', [['residues', $m, $total, $mod]]);
    }

    /** Знак: квадратный трёхчлен — по дискриминанту; натуральные — по неотрицательным коэффициентам. */
    private function sign(RitaPoly $p, array $vars, string $pred, string $dom): ?array
    {
        if (count($vars) !== 1) return null;
        $v = $vars[0];
        $co = [];
        foreach ($p->t as $x) $co[$x['m'][$v] ?? 0] = $x['c'];
        // Натуральные — с единицы: многочлен с неотрицательными коэффициентами и хотя бы одним положительным больше нуля.
        if ($dom === 'nat' && $co !== [] && min(array_map(fn($c) => gmp_sign($c[0]), $co)) >= 0) return self::out('proved', 'nonneg_coeffs', [['coeffs', $p->text()]]);
        if ($p->degree($v) === 2) {
            $a = $co[2]; $b = $co[1] ?? RitaQ::of(0); $c0 = $co[0] ?? RitaQ::of(0);
            $d = RitaQ::sub(RitaQ::mul($b, $b), RitaQ::mul(RitaQ::of(4), RitaQ::mul($a, $c0)));
            $ok = gmp_sign($a[0]) > 0 && (gmp_sign($d[0]) < 0 || ($pred === 'nonneg' && RitaQ::zero($d)));
            if ($ok) return self::out('proved', 'discriminant', [['disc', RitaQ::text($d)]]);
        }
        return null;
    }

    /** Поиск контрпримера: перебор чисел области. Не нашлось — open, а не proved. */
    private function search(array $tree, array $vars, string $pred, string $dom, array $steps): array
    {
        $start = $dom === 'nat' ? 1 : -self::SEARCH / 2;
        $count = 0;
        $limit = count($vars) === 1 ? self::SEARCH : 60;
        $lo = count($vars) === 1 ? (int)$start : ($dom === 'nat' ? 1 : -30);
        $pts = [[]];
        foreach ($vars as $v) { $next = []; foreach ($pts as $pt) for ($i = $lo; $i < $lo + $limit; $i++) $next[] = $pt + [$v => $i]; $pts = $next; if (count($pts) > 20000) break; }
        // От нуля наружу: контрпример — самый простой.
        usort($pts, fn($a, $b) => array_sum(array_map('abs', $a)) <=> array_sum(array_map('abs', $b)));
        foreach ($pts as $pt) {
            $val = RitaExpr::exact($tree, array_map(fn($i) => RitaQ::of($i), $pt));
            if ($val === null) continue;
            $count++;
            if (!self::holds($val, $pred)) return self::out('refuted', 'search', $steps, ['values' => array_map('strval', $pt), 'left' => RitaQ::text($val), 'right' => $pred, 'factors' => $pred === 'prime' ? self::factors($val) : null]);
        }
        return self::out('open', 'no_counterexample', [...$steps, ['checked', $count]]);
    }

    private static function holds(array $v, string $pred): bool
    {
        if ($pred === 'pos') return gmp_sign($v[0]) > 0;
        if ($pred === 'nonneg') return gmp_sign($v[0]) >= 0;
        if (!RitaQ::int($v)) return false;
        if ($pred === 'prime') return gmp_cmp($v[0], 2) >= 0 && gmp_prob_prime($v[0], 40) > 0;
        if ($pred === 'even') return gmp_sign(gmp_mod($v[0], 2)) === 0;
        if ($pred === 'odd') return gmp_sign(gmp_mod($v[0], 2)) !== 0;
        if (str_starts_with($pred, 'div:')) return gmp_sign(gmp_mod($v[0], (int)substr($pred, 4))) === 0;
        return false;
    }

    private static function factors(array $v): ?string
    {
        if (!RitaQ::int($v) || gmp_cmp(gmp_abs($v[0]), 2) < 0) return null;
        return implode('·', self::primes($v[0]));
    }

    /** Разложение на простые, для чисел до примерно 10^14; больше — null внутри. @return list<string> */
    public static function primes(\GMP $n): array
    {
        $o = []; $n = gmp_abs($n); $p = gmp_init(2);
        for ($i = 0; $i < 3000000 && gmp_cmp($p * $p, $n) <= 0; $i++) {
            while (gmp_sign(gmp_mod($n, $p)) === 0) { $o[] = gmp_strval($p); $n = gmp_div_q($n, $p); }
            $p = gmp_cmp($p, 2) === 0 ? gmp_init(3) : $p + 2;
        }
        if (gmp_cmp($n, 1) > 0) $o[] = gmp_strval($n);
        return $o;
    }

    private function ineq(array $c): array
    {
        $op = (string)$c['op']; $dom = (string)($c['domain'] ?? 'real');
        $l = RitaExpr::parse((string)$c['lhs']); $r = RitaExpr::parse((string)$c['rhs']);
        // lhs op rhs → (большее − меньшее) больше нуля или не меньше.
        $big = in_array($op, ['>', '>='], true) ? [$l, $r] : [$r, $l];
        $diff = RitaExpr::rat(['-', $big[0], $big[1]]);
        $strict = in_array($op, ['<', '>'], true);
        $pred = $strict ? 'pos' : 'nonneg';
        $vars = array_values(array_unique([...RitaExpr::vars($l), ...RitaExpr::vars($r)]));
        if ($vars === [] ) { $v = self::value($diff, []); return $v !== null && self::holds($v, $pred) ? self::out('proved', 'numbers', []) : self::out('refuted', 'numbers', [], ['values' => [], 'left' => RitaExpr::show(RitaExpr::rat($l)), 'right' => RitaExpr::show(RitaExpr::rat($r))]); }
        if ($diff['d']->constant() !== null) {
            $s = $this->sign($diff['n'], $vars, $pred, $dom);
            if ($s !== null) return $s;
            $sq = $this->squares($diff['n'], $vars, $pred);
            if ($sq !== null) return $sq;
        }
        foreach (self::points($vars) as $p) {
            if ($dom === 'nat' && array_filter($p, fn($q) => gmp_sign($q[0]) <= 0 || !RitaQ::int($q))) continue;
            if ($dom === 'int' && array_filter($p, fn($q) => !RitaQ::int($q))) continue;
            $v = self::value($diff, $p);
            if ($v !== null && !self::holds($v, $pred)) return self::out('refuted', 'exact_point', [], ['values' => array_map([RitaQ::class, 'text'], $p), 'left' => RitaQ::text($v), 'right' => $pred]);
        }
        return self::out('open', 'no_counterexample', [['checked', 400]]);
    }

    /** Квадратичная форма двух переменных: αa² + βab + γb² ≥ 0 при α > 0 и 4αγ ≥ β²; частный случай — полный квадрат. */
    private function squares(RitaPoly $p, array $vars, string $pred): ?array
    {
        if ($pred !== 'nonneg' || count($vars) !== 2) return null;
        [$a, $b] = $vars;
        $co = ['a' => RitaQ::of(0), 'b' => RitaQ::of(0), 'c' => RitaQ::of(0)]; $form = true;
        foreach ($p->t as $x) {
            $ea = $x['m'][$a] ?? 0; $eb = $x['m'][$b] ?? 0;
            if ($ea + $eb !== 2 || count($x['m']) !== ($ea > 0 ? 1 : 0) + ($eb > 0 ? 1 : 0)) { $form = false; break; }
            $co[$ea === 2 ? 'a' : ($eb === 2 ? 'c' : 'b')] = $x['c'];
        }
        foreach ([1, -1] as $s) {
            $sq = RitaPoly::atom($a)->add(RitaPoly::atom($b), $s)->pow(2);
            $rest = $p->sub($sq);
            if ($rest->isZero()) return self::out('proved', 'square', [['square', '(' . $a . ($s > 0 ? '+' : '-') . $b . ')^2']]);
        }
        if ($form && gmp_sign($co['a'][0]) > 0 && RitaQ::cmp(RitaQ::mul(RitaQ::of(4), RitaQ::mul($co['a'], $co['c'])), RitaQ::mul($co['b'], $co['b'])) >= 0)
            return self::out('proved', 'discriminant', [['disc', RitaQ::text(RitaQ::sub(RitaQ::mul($co['b'], $co['b']), RitaQ::mul(RitaQ::of(4), RitaQ::mul($co['a'], $co['c']))))]]);
        return null;
    }
}
