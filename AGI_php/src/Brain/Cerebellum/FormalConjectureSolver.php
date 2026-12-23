<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use DivisionByZeroError;
use InvalidArgumentException;

/**
 * Claim verification with three outcomes:
 *   proved   equality of normal forms, residue enumeration, induction,
 *            discriminant, complete square, truth table;
 *   refuted  verified counterexample by exact substitution; for functions
 *            by numeric values with a precision margin;
 *   open     neither. Any number of matching examples never turns open into proved.
 *
 * A claim is data, not text:
 *   ['kind'=>'identity','lhs'=>..,'rhs'=>..]
 *   ['kind'=>'sum','term'=>..,'var'=>'k','upper'=>'n','closed'=>..,'from'=>1]
 *   ['kind'=>'forall','vars'=>['n'],'expr'=>..,'pred'=>'prime|even|odd|div:K|pos|nonneg','domain'=>'nat|int']
 *   ['kind'=>'prime_forall','pred'=>..,'min'=>1]
 *   ['kind'=>'ineq','lhs'=>..,'op'=>'<|>|<=|>=','rhs'=>..,'domain'=>'real|nat|int']
 *
 * @return array{verdict:string,method:string,steps:list<array>,counter:?array}
 */
final class FormalConjectureSolver
{
    public const FORMAT = 'ithink-formal-conjecture/1';
    private const SEARCH = 2000;

    /**
     * Pure operation wrapper used by the internal runtime.
     *
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public static function analyze(array $input): array
    {
        $allowed = ['operation', 'claim', 'n'];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown formal conjecture field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'check';
        if (!is_string($operation) || !in_array($operation, ['check', 'primes'], true)) {
            throw new InvalidArgumentException('operation must be check or primes.');
        }
        $result = match ($operation) {
            'check' => self::checkClaim($input['claim'] ?? null),
            'primes' => self::primesValue($input['n'] ?? null),
        };
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    private static function checkClaim(mixed $claim): array
    {
        if (!is_array($claim)) {
            throw new InvalidArgumentException('claim must be an array.');
        }
        return (new self())->check($claim);
    }

    /** @return list<string> */
    private static function primesValue(mixed $n): array
    {
        if (!is_int($n) && !is_string($n)) {
            throw new InvalidArgumentException('n must be an integer or integer string.');
        }
        $text = trim((string) $n);
        if (!preg_match('/^[+-]?\d+$/', $text)) {
            throw new InvalidArgumentException('n must be an integer or integer string.');
        }
        return self::primes(gmp_init($text, 10));
    }

    public function check(array $c): array
    {
        try {
            return match ($c['kind'] ?? '') {
                'identity' => $this->identity((string) $c['lhs'], (string) $c['rhs']),
                'sum' => $this->sum($c),
                'forall' => $this->forall($c),
                'prime_forall' => $this->primeForall($c),
                'ineq' => $this->ineq($c),
                default => self::out('open', 'unknown_kind', []),
            };
        } catch (DivisionByZeroError) {
            return self::out('open', 'division_by_zero', []);
        } catch (InvalidArgumentException) {
            return self::out('open', 'unparsed', []);
        }
    }

    private static function out(string $v, string $m, array $steps, ?array $counter = null): array
    {
        return ['verdict' => $v, 'method' => $m, 'steps' => $steps, 'counter' => $counter];
    }

    private function identity(string $l, string $r): array
    {
        $a = ExactExpressionAlgebra::parse($l);
        $b = ExactExpressionAlgebra::parse($r);
        $ra = ExactExpressionAlgebra::rat($a);
        $rb = ExactExpressionAlgebra::rat($b);
        $steps = [['normal', ExactExpressionAlgebra::show($ra), ExactExpressionAlgebra::show($rb)]];
        if (ExactExpressionAlgebra::same($ra, $rb)) {
            return self::out('proved', 'normal_form', $steps);
        }
        // Normal forms differ. For polynomials this is already refutation; a counterexample is searched exactly.
        $vars = array_values(array_unique([
            ...ExactExpressionAlgebra::vars($a),
            ...ExactExpressionAlgebra::vars($b),
        ]));
        $atoms = array_filter(
            [
                ...$ra['n']->vars(),
                ...$rb['n']->vars(),
                ...$ra['d']->vars(),
                ...$rb['d']->vars(),
            ],
            static fn($v) => str_contains($v, '(')
        );
        if ($vars === []) {
            return $atoms === []
                ? self::out('refuted', 'numbers', $steps, [
                    'values' => [],
                    'left' => ExactExpressionAlgebra::show($ra),
                    'right' => ExactExpressionAlgebra::show($rb),
                ])
                : $this->numeric($a, $b, [], $steps);
        }
        if ($atoms === []) {
            foreach (self::points($vars) as $p) {
                $va = self::value($ra, $p);
                $vb = self::value($rb, $p);
                if ($va !== null && $vb !== null && GmpRational::cmp($va, $vb) !== 0) {
                    return self::out('refuted', 'exact_point', $steps, [
                        'values' => array_map([GmpRational::class, 'text'], $p),
                        'left' => GmpRational::text($va),
                        'right' => GmpRational::text($vb),
                    ]);
                }
            }
            return self::out('open', 'no_counterexample', $steps);
        }
        return $this->numeric($a, $b, $vars, $steps);
    }

    /** Functions: counterexample by numbers with precision margin; matching numbers prove nothing. */
    private function numeric(array $a, array $b, array $vars, array $steps): array
    {
        $grid = [0.3, 0.7, 1.1, 1.9, 2.3, 0.45];
        foreach ($grid as $i => $x) {
            $v = [];
            foreach ($vars as $j => $n) {
                $v[$n] = $grid[($i + $j) % count($grid)];
            }
            $l = ExactExpressionAlgebra::float($a, $v);
            $r = ExactExpressionAlgebra::float($b, $v);
            if (is_finite($l) && is_finite($r) && abs($l - $r) > 1e-6 * max(1.0, abs($l), abs($r))) {
                return self::out('refuted', 'numeric_point', $steps, [
                    'values' => array_map(static fn($f) => (string) $f, $v),
                    'left' => sprintf('%.6f', $l),
                    'right' => sprintf('%.6f', $r),
                ]);
            }
        }
        return self::out('open', 'no_counterexample', [...$steps, ['checked', count($grid)]]);
    }

    private static function value(array $r, array $p): ?array
    {
        $d = $r['d']->at($p);
        if ($d === null || GmpRational::zero($d)) {
            return null;
        }
        $n = $r['n']->at($p);
        return $n === null ? null : GmpRational::div($n, $d);
    }

    /** Search points: grid of small integers and fractions. */
    private static function points(array $vars): iterable
    {
        $base = [
            GmpRational::of(1), GmpRational::of(2), GmpRational::of(3),
            GmpRational::of(-1), GmpRational::of(0), GmpRational::of(1, 2),
            GmpRational::of(5), GmpRational::of(-2), GmpRational::of(7),
        ];
        $n = count($base);
        for ($i = 0; $i < 400; $i++) {
            $p = [];
            $k = $i;
            foreach ($vars as $j => $v) {
                $p[$v] = $base[($k + $j * 3) % $n];
                $k = intdiv($k, $n) + $j + 1;
            }
            yield $p;
        }
    }

    /** Induction: Σ term(k), k = from..n equals closed(n). Base by substitution, step by identity. */
    private function sum(array $c): array
    {
        $k = (string) ($c['var'] ?? 'k');
        $n = (string) ($c['upper'] ?? 'n');
        $from = (int) ($c['from'] ?? 1);
        $term = ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse((string) $c['term']));
        $g = ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse((string) $c['closed']));
        $at = static fn(array $r, string $v, SymbolicPolynomial $by) => [
            'n' => $r['n']->subst($v, $by),
            'd' => $r['d']->subst($v, $by),
        ];
        $q = static fn(int $i) => SymbolicPolynomial::num(GmpRational::of($i));
        $base = self::value($at($g, $n, $q($from)), []);
        $first = self::value($at($term, $k, $q($from)), []);
        if ($base === null || $first === null) {
            return self::out('open', 'unparsed', []);
        }
        $steps = [['base', $from, GmpRational::text($first), GmpRational::text($base)]];
        if (GmpRational::cmp($base, $first) !== 0) {
            return self::out('refuted', 'induction_base', $steps, [
                'values' => [$n => (string) $from],
                'left' => GmpRational::text($first),
                'right' => GmpRational::text($base),
            ]);
        }
        $prev = $at($g, $n, SymbolicPolynomial::atom($n)->sub($q(1)));
        $diff = [
            'n' => $g['n']->mul($prev['d'])->sub($prev['n']->mul($g['d'])),
            'd' => $g['d']->mul($prev['d']),
        ];
        $tn = $at($term, $k, SymbolicPolynomial::atom($n));
        $steps[] = ['step', ExactExpressionAlgebra::show($diff), ExactExpressionAlgebra::show($tn)];
        if (ExactExpressionAlgebra::same($diff, $tn)) {
            return self::out('proved', 'induction', $steps);
        }
        // Step did not match: find the first n where the sum diverges from the formula.
        $s = GmpRational::of(0);
        for ($i = $from; $i < $from + 200; $i++) {
            $t = self::value($at($term, $k, $q($i)), []);
            $v = self::value($at($g, $n, $q($i)), []);
            if ($t === null || $v === null) {
                break;
            }
            $s = GmpRational::add($s, $t);
            if (GmpRational::cmp($s, $v) !== 0) {
                return self::out('refuted', 'partial_sum', $steps, [
                    'values' => [$n => (string) $i],
                    'left' => GmpRational::text($s),
                    'right' => GmpRational::text($v),
                ]);
            }
        }
        return self::out('open', 'no_counterexample', $steps);
    }

    private function forall(array $c): array
    {
        $vars = array_values((array) $c['vars']);
        $pred = (string) $c['pred'];
        $dom = (string) ($c['domain'] ?? 'nat');
        // Unknown condition is not a violation but an unknown: refusal, not refutation.
        if (!preg_match('/^(prime|even|odd|pos|nonneg|div:[1-9]\d*)$/', $pred)) {
            return self::out('open', 'unparsed', []);
        }
        $tree = ExactExpressionAlgebra::parse((string) $c['expr']);
        if (array_diff(ExactExpressionAlgebra::vars($tree), $vars) !== []) {
            return self::out('open', 'unparsed', []);
        }
        $r = ExactExpressionAlgebra::rat($tree);
        $den = $r['d']->constant();
        // Degree with variable exponent is an atom: no residue enumeration, only exact counterexample search.
        $atoms = array_filter($r['n']->vars(), static fn($v) => str_contains($v, '('));
        if ($den === null || $atoms !== []) {
            return $this->search($tree, $vars, $pred, $dom, []);
        }
        $mod = $pred === 'even' || $pred === 'odd'
            ? 2
            : (str_starts_with($pred, 'div:') ? (int) substr($pred, 4) : 0);
        if ($mod > 0) {
            return $this->residues($r['n'], $vars, $pred, $mod, $dom);
        }
        if ($pred === 'pos' || $pred === 'nonneg') {
            $o = $this->sign($r['n'], $vars, $pred, $dom);
            if ($o !== null) {
                return $o;
            }
        }
        return $this->search($tree, $vars, $pred, $dom, []);
    }

    /** Claim about all primes (optional lower bound p > min). */
    private function primeForall(array $c): array
    {
        $pred = (string) ($c['pred'] ?? '');
        $min = (int) ($c['min'] ?? 1);
        if (!preg_match('/^(prime|even|odd|pos|nonneg|div:[1-9]\d*)$/', $pred)) {
            return self::out('open', 'unparsed', []);
        }
        $checked = 0;
        for ($p = max(2, $min + 1); $p <= 4000; $p++) {
            if (gmp_prob_prime(gmp_init($p, 10), 20) === 0) {
                continue;
            }
            $q = GmpRational::of($p);
            $checked++;
            if (!self::holds($q, $pred)) {
                return self::out('refuted', 'search', [], [
                    'values' => ['p' => (string) $p],
                    'left' => (string) $p,
                    'right' => $pred,
                    'factors' => $pred === 'prime' ? self::factors($q) : null,
                ]);
            }
        }
        // Every prime p > 2 is not divisible by 2 (otherwise composite) and is positive.
        if (in_array($pred, ['pos', 'nonneg', 'prime'], true)) {
            return self::out('proved', 'numbers', []);
        }
        if ($pred === 'odd' && $min >= 2) {
            return self::out('proved', 'residues', [['residues', 2, 1, 2]]);
        }
        return self::out('open', 'no_counterexample', [['checked', $checked]]);
    }

    /**
     * Divisibility for all integers: a polynomial with integer coefficients
     * depends only on variable residues. Fractional coefficients with common
     * denominator D use residues modulo mod·D. Full residue enumeration is a proof.
     */
    private function residues(SymbolicPolynomial $p, array $vars, string $pred, int $mod, string $dom): array
    {
        $lcm = gmp_init(1);
        foreach ($p->t as $x) {
            $lcm = gmp_lcm($lcm, $x['c'][1]);
        }
        $m = $mod * (int) gmp_strval($lcm);
        if ($m > 5000 || $m ** count($vars) > 400000) {
            return $this->search(
                ExactExpressionAlgebra::parse(str_replace(['·', '−', ' '], ['*', '-', ''], $p->text())),
                $vars,
                $pred,
                $dom,
                []
            );
        }
        $total = 0;
        $want = $pred === 'odd' ? 1 : 0;
        $points = [[]];
        foreach ($vars as $v) {
            $next = [];
            foreach ($points as $pt) {
                for ($i = 0; $i < $m; $i++) {
                    $next[] = $pt + [$v => $i];
                }
            }
            $points = $next;
        }
        foreach ($points as $pt) {
            $val = $p->at(array_map(static fn($i) => GmpRational::of($i), $pt));
            if ($val === null) {
                return self::out('open', 'unparsed', []);
            }
            $total++;
            if (!GmpRational::int($val) || (int) gmp_strval(gmp_mod($val[0], $mod)) !== $want) {
                // Counterexample from the domain: for naturals residue 0 is m, not zero.
                $show = $dom === 'nat'
                    ? array_map(static fn($i) => $i === 0 ? $m : $i, $pt)
                    : $pt;
                $real = $p->at(array_map(static fn($i) => GmpRational::of($i), $show));
                return self::out('refuted', 'residue', [], [
                    'values' => array_map('strval', $show),
                    'left' => GmpRational::text($real ?? $val),
                    'right' => $pred,
                ]);
            }
        }
        return self::out('proved', 'residues', [['residues', $m, $total, $mod]]);
    }

    /** Sign: quadratic trinomial by discriminant; naturals by nonnegative coefficients. */
    private function sign(SymbolicPolynomial $p, array $vars, string $pred, string $dom): ?array
    {
        if (count($vars) !== 1) {
            return null;
        }
        $v = $vars[0];
        $co = [];
        foreach ($p->t as $x) {
            $co[$x['m'][$v] ?? 0] = $x['c'];
        }
        // Naturals start at one: a polynomial with nonnegative coefficients and at least one positive is greater than zero.
        if ($dom === 'nat' && $co !== [] && min(array_map(static fn($c) => gmp_sign($c[0]), $co)) >= 0) {
            return self::out('proved', 'nonneg_coeffs', [['coeffs', $p->text()]]);
        }
        if ($p->degree($v) === 2) {
            $a = $co[2];
            $b = $co[1] ?? GmpRational::of(0);
            $c0 = $co[0] ?? GmpRational::of(0);
            $d = GmpRational::sub(
                GmpRational::mul($b, $b),
                GmpRational::mul(GmpRational::of(4), GmpRational::mul($a, $c0))
            );
            $ok = gmp_sign($a[0]) > 0
                && (gmp_sign($d[0]) < 0 || ($pred === 'nonneg' && GmpRational::zero($d)));
            if ($ok) {
                return self::out('proved', 'discriminant', [['disc', GmpRational::text($d)]]);
            }
        }
        return null;
    }

    /** Counterexample search: enumeration of domain numbers. Not found means open, not proved. */
    private function search(array $tree, array $vars, string $pred, string $dom, array $steps): array
    {
        $start = $dom === 'nat' ? 1 : -self::SEARCH / 2;
        $count = 0;
        $limit = count($vars) === 1 ? self::SEARCH : 60;
        $lo = count($vars) === 1 ? (int) $start : ($dom === 'nat' ? 1 : -30);
        $pts = [[]];
        foreach ($vars as $v) {
            $next = [];
            foreach ($pts as $pt) {
                for ($i = $lo; $i < $lo + $limit; $i++) {
                    $next[] = $pt + [$v => $i];
                }
            }
            $pts = $next;
            if (count($pts) > 20000) {
                break;
            }
        }
        // From zero outward: the counterexample is the simplest.
        usort($pts, static fn($a, $b) => array_sum(array_map('abs', $a)) <=> array_sum(array_map('abs', $b)));
        foreach ($pts as $pt) {
            $val = ExactExpressionAlgebra::exact(
                $tree,
                array_map(static fn($i) => GmpRational::of($i), $pt)
            );
            if ($val === null) {
                continue;
            }
            $count++;
            if (!self::holds($val, $pred)) {
                return self::out('refuted', 'search', $steps, [
                    'values' => array_map('strval', $pt),
                    'left' => GmpRational::text($val),
                    'right' => $pred,
                    'factors' => $pred === 'prime' ? self::factors($val) : null,
                ]);
            }
        }
        return self::out('open', 'no_counterexample', [...$steps, ['checked', $count]]);
    }

    private static function holds(array $v, string $pred): bool
    {
        if ($pred === 'pos') {
            return gmp_sign($v[0]) > 0;
        }
        if ($pred === 'nonneg') {
            return gmp_sign($v[0]) >= 0;
        }
        if (!GmpRational::int($v)) {
            return false;
        }
        if ($pred === 'prime') {
            return gmp_cmp($v[0], 2) >= 0 && gmp_prob_prime($v[0], 40) > 0;
        }
        if ($pred === 'even') {
            return gmp_sign(gmp_mod($v[0], 2)) === 0;
        }
        if ($pred === 'odd') {
            return gmp_sign(gmp_mod($v[0], 2)) !== 0;
        }
        if (str_starts_with($pred, 'div:')) {
            return gmp_sign(gmp_mod($v[0], (int) substr($pred, 4))) === 0;
        }
        return false;
    }

    private static function factors(array $v): ?string
    {
        if (!GmpRational::int($v) || gmp_cmp(gmp_abs($v[0]), 2) < 0) {
            return null;
        }
        return implode('·', self::primes($v[0]));
    }

    /** Prime factorisation for numbers up to about 10^14; inside returns null. @return list<string> */
    public static function primes(\GMP $n): array
    {
        $o = [];
        $n = gmp_abs($n);
        $p = gmp_init(2);
        for ($i = 0; $i < 3000000 && gmp_cmp($p * $p, $n) <= 0; $i++) {
            while (gmp_sign(gmp_mod($n, $p)) === 0) {
                $o[] = gmp_strval($p);
                $n = gmp_div_q($n, $p);
            }
            $p = gmp_cmp($p, 2) === 0 ? gmp_init(3) : $p + 2;
        }
        if (gmp_cmp($n, 1) > 0) {
            $o[] = gmp_strval($n);
        }
        return $o;
    }

    private function ineq(array $c): array
    {
        $op = (string) $c['op'];
        $dom = (string) ($c['domain'] ?? 'real');
        $l = ExactExpressionAlgebra::parse((string) $c['lhs']);
        $r = ExactExpressionAlgebra::parse((string) $c['rhs']);
        // lhs op rhs -> (larger - smaller) is greater than zero or not less.
        $big = in_array($op, ['>', '>='], true) ? [$l, $r] : [$r, $l];
        $diff = ExactExpressionAlgebra::rat(['-', $big[0], $big[1]]);
        $strict = in_array($op, ['<', '>'], true);
        $pred = $strict ? 'pos' : 'nonneg';
        $vars = array_values(array_unique([
            ...ExactExpressionAlgebra::vars($l),
            ...ExactExpressionAlgebra::vars($r),
        ]));
        if ($vars === []) {
            $v = self::value($diff, []);
            return $v !== null && self::holds($v, $pred)
                ? self::out('proved', 'numbers', [])
                : self::out('refuted', 'numbers', [], [
                    'values' => [],
                    'left' => ExactExpressionAlgebra::show(ExactExpressionAlgebra::rat($l)),
                    'right' => ExactExpressionAlgebra::show(ExactExpressionAlgebra::rat($r)),
                ]);
        }
        if ($diff['d']->constant() !== null) {
            $s = $this->sign($diff['n'], $vars, $pred, $dom);
            if ($s !== null) {
                return $s;
            }
            $sq = $this->squares($diff['n'], $vars, $pred);
            if ($sq !== null) {
                return $sq;
            }
        }
        foreach (self::points($vars) as $p) {
            if ($dom === 'nat' && array_filter($p, static fn($q) => gmp_sign($q[0]) <= 0 || !GmpRational::int($q))) {
                continue;
            }
            if ($dom === 'int' && array_filter($p, static fn($q) => !GmpRational::int($q))) {
                continue;
            }
            $v = self::value($diff, $p);
            if ($v !== null && !self::holds($v, $pred)) {
                return self::out('refuted', 'exact_point', [], [
                    'values' => array_map([GmpRational::class, 'text'], $p),
                    'left' => GmpRational::text($v),
                    'right' => $pred,
                ]);
            }
        }
        return self::out('open', 'no_counterexample', [['checked', 400]]);
    }

    /** Quadratic form of two variables: αa² + βab + γb² ≥ 0 given α > 0 and 4αγ ≥ β²; special case full square. */
    private function squares(SymbolicPolynomial $p, array $vars, string $pred): ?array
    {
        if ($pred !== 'nonneg' || count($vars) !== 2) {
            return null;
        }
        [$a, $b] = $vars;
        $co = [
            'a' => GmpRational::of(0),
            'b' => GmpRational::of(0),
            'c' => GmpRational::of(0),
        ];
        $form = true;
        foreach ($p->t as $x) {
            $ea = $x['m'][$a] ?? 0;
            $eb = $x['m'][$b] ?? 0;
            if (
                $ea + $eb !== 2
                || count($x['m']) !== ($ea > 0 ? 1 : 0) + ($eb > 0 ? 1 : 0)
            ) {
                $form = false;
                break;
            }
            $co[$ea === 2 ? 'a' : ($eb === 2 ? 'c' : 'b')] = $x['c'];
        }
        foreach ([1, -1] as $s) {
            $sq = SymbolicPolynomial::atom($a)
                ->add(SymbolicPolynomial::atom($b), $s)
                ->pow(2);
            $rest = $p->sub($sq);
            if ($rest->isZero()) {
                return self::out('proved', 'square', [['square', '(' . $a . ($s > 0 ? '+' : '-') . $b . ')^2']]);
            }
        }
        if (
            $form
            && gmp_sign($co['a'][0]) > 0
            && GmpRational::cmp(
                GmpRational::mul(GmpRational::of(4), GmpRational::mul($co['a'], $co['c'])),
                GmpRational::mul($co['b'], $co['b'])
            ) >= 0
        ) {
            return self::out('proved', 'discriminant', [[
                'disc',
                GmpRational::text(GmpRational::sub(
                    GmpRational::mul($co['b'], $co['b']),
                    GmpRational::mul(GmpRational::of(4), GmpRational::mul($co['a'], $co['c']))
                )),
            ]]);
        }
        return null;
    }
}
