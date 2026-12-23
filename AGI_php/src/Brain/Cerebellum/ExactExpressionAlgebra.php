<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use DivisionByZeroError;
use InvalidArgumentException;

/**
 * Exact symbolic expression parser and rational normal form.
 *
 * Tree nodes: ['n', rational] ['v', name] ['+', a, b] ['-', a, b]
 * ['*', a, b] ['/', a, b] ['^', a, b] ['neg', a] ['f', name, a].
 * Expressions over polynomial and function atoms are converted to a
 * fraction of two multivariate polynomials (numerator/denominator).
 * Equality is proved by cross multiplication with the trigonometric
 * reduction sin(u)^2 -> 1 - cos(u)^2. No numeric approximation is used
 * for proofs; float() only searches for counterexamples.
 */
final class ExactExpressionAlgebra
{
    public const FORMAT = 'ithink-symbolic-algebra/1';

    private const FUNCS = ['sin', 'cos', 'tan', 'tg', 'cot', 'ctg', 'sec', 'csc', 'ln', 'log', 'exp', 'sqrt', 'abs'];
    private array $tk = [];
    private int $i = 0;

    /**
     * Pure operation wrapper used by the internal runtime.
     *
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public static function analyze(array $input): array
    {
        $allowed = [
            'operation', 'expr', 'lhs', 'rhs', 'assignment',
            'value', 'op', 'a', 'b',
        ];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown symbolic algebra field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'rational_form';
        if (!is_string($operation) || !in_array($operation, [
            'normalize', 'parse', 'rational_form', 'show', 'same', 'exact', 'float', 'vars',
            'rational', 'rational_op', 'rational_compare', 'rational_float',
        ], true)) {
            throw new InvalidArgumentException(
                'operation must be normalize, parse, rational_form, show, same, exact, float, vars, rational, rational_op, rational_compare or rational_float.'
            );
        }

        $result = match ($operation) {
            'normalize' => self::normal(self::requireString($input, 'expr')),
            'parse' => self::exportTree(self::parse(self::requireString($input, 'expr'))),
            'rational_form', 'show' => self::show(
                self::rat(self::parse(self::requireString($input, 'expr')))
            ),
            'same' => self::same(
                self::rat(self::parse(self::requireString($input, 'lhs'))),
                self::rat(self::parse(self::requireString($input, 'rhs')))
            ),
            'exact' => self::exactValue(
                self::requireString($input, 'expr'),
                self::rationalVars($input, 'assignment')
            ),
            'float' => self::floatValue(
                self::requireString($input, 'expr'),
                self::floatVars($input, 'assignment')
            ),
            'vars' => self::vars(self::parse(self::requireString($input, 'expr'))),
            'rational' => GmpRational::export(
                GmpRational::parseValue($input['value'] ?? null, 'value')
            ),
            'rational_op' => self::rationalOperation($input),
            'rational_compare' => self::rationalCompare($input),
            'rational_float' => GmpRational::float(
                GmpRational::parseValue($input['value'] ?? null, 'value')
            ),
        };

        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    private static function requireString(array $input, string $key): string
    {
        if (!array_key_exists($key, $input) || !is_string($input[$key])) {
            throw new InvalidArgumentException($key . ' must be a string.');
        }
        return $input[$key];
    }

    private static function rationalVars(array $input, string $key): array
    {
        if (!array_key_exists($key, $input) || !is_array($input[$key])) {
            throw new InvalidArgumentException($key . ' must be a map of variable to rational.');
        }
        $out = [];
        foreach ($input[$key] as $name => $value) {
            if (!is_string($name) || $name === '') {
                throw new InvalidArgumentException($key . ' keys must be non-empty variable names.');
            }
            $out[$name] = GmpRational::parseValue($value, $key . '.' . $name);
        }
        return $out;
    }

    private static function floatVars(array $input, string $key): array
    {
        if (!array_key_exists($key, $input) || !is_array($input[$key])) {
            throw new InvalidArgumentException($key . ' must be a map of variable to number.');
        }
        $out = [];
        foreach ($input[$key] as $name => $value) {
            if (!is_string($name) || $name === '' || (!is_int($value) && !is_float($value))) {
                throw new InvalidArgumentException($key . ' must map variable names to numbers.');
            }
            $out[$name] = (float) $value;
        }
        return $out;
    }

    private static function exactValue(string $source, array $vars): ?string
    {
        $value = self::exact(self::parse($source), $vars);
        return $value === null ? null : GmpRational::text($value);
    }

    private static function floatValue(string $source, array $vars): float
    {
        return self::float(self::parse($source), $vars);
    }

    private static function rationalOperation(array $input): array
    {
        $op = $input['op'] ?? null;
        if (!is_string($op) || !in_array($op, ['+', '-', '*', '/', '^', 'neg'], true)) {
            throw new InvalidArgumentException('op must be +, -, *, /, ^ or neg.');
        }
        $a = GmpRational::parseValue($input['a'] ?? null, 'a');
        if ($op === 'neg') {
            return ['value' => GmpRational::export(GmpRational::neg($a))];
        }
        $b = GmpRational::parseValue($input['b'] ?? null, 'b');
        $value = match ($op) {
            '+' => GmpRational::add($a, $b),
            '-' => GmpRational::sub($a, $b),
            '*' => GmpRational::mul($a, $b),
            '/' => GmpRational::div($a, $b),
            '^' => (static function (array $a, array $b): array {
                if (!GmpRational::int($b)) {
                    throw new InvalidArgumentException('power exponent must be an integer.');
                }
                return GmpRational::pow($a, (int) gmp_strval($b[0]));
            })($a, $b),
        };
        return ['value' => GmpRational::export($value)];
    }

    private static function rationalCompare(array $input): int
    {
        return GmpRational::cmp(
            GmpRational::parseValue($input['a'] ?? null, 'a'),
            GmpRational::parseValue($input['b'] ?? null, 'b')
        );
    }

    private static function exportTree(array $e): array
    {
        if (($e[0] ?? null) === 'n') {
            return ['n', GmpRational::export($e[1])];
        }
        $out = [];
        foreach ($e as $part) {
            $out[] = is_array($part) ? self::exportTree($part) : $part;
        }
        return $out;
    }

    public static function normal(string $s): string
    {
        $s = strtr($s, [
            '²' => '^2', '³' => '^3', '−' => '-', '–' => '-',
            '·' => '*', '×' => '*', '÷' => '/', '∙' => '*',
        ]);
        $s = (string) preg_replace(
            [
                '/(?<!\p{Cyrillic})[\x{0445}\x{0425}](?!\p{Cyrillic})/u',
                '/(?<!\p{Cyrillic})[\x{0443}\x{0423}](?!\p{Cyrillic})/u',
            ],
            ['x', 'y'],
            $s
        );
        return trim($s);
    }

    public static function parse(string $s): array
    {
        $p = new self();
        $p->tk = self::tokens(self::normal($s));
        if ($p->tk === []) {
            throw new InvalidArgumentException('empty');
        }
        $e = $p->sum();
        if ($p->i < count($p->tk)) {
            throw new InvalidArgumentException('tail');
        }
        return $e;
    }

    private static function tokens(string $s): array
    {
        if (!preg_match_all('/\s*(\d+(?:[.,]\d+)?|[A-Za-z][A-Za-z_]*\d*|[-+*\/^()])/u', $s, $m, PREG_OFFSET_CAPTURE)) {
            return [];
        }
        $len = 0;
        foreach ($m[0] as $x) {
            $len += strlen($x[0]);
        }
        if ($len !== strlen(rtrim($s))) {
            throw new InvalidArgumentException('alphabet');
        }
        $out = [];
        $all = $m[1];
        foreach ($all as $i => [$t, $at]) {
            // Joined letters are a product: 2ab = 2·a·b; function names stay whole.
            if (ctype_alpha($t) && strlen($t) > 1 && !in_array(strtolower($t), self::FUNCS, true)) {
                $next = $all[$i + 1][0] ?? '';
                if (
                    strlen($t) > 3
                    || count(array_unique(str_split($t))) !== strlen($t)
                    || $next === '('
                ) {
                    throw new InvalidArgumentException('word');
                }
                foreach (str_split($t) as $c) {
                    $out[] = $c;
                }
                continue;
            }
            $out[] = $t;
        }
        return $out;
    }

    private function peek(): ?string
    {
        return $this->tk[$this->i] ?? null;
    }

    private function sum(): array
    {
        $a = $this->prod();
        while (($t = $this->peek()) === '+' || $t === '-') {
            $this->i++;
            $a = [$t, $a, $this->prod()];
        }
        return $a;
    }

    private function prod(): array
    {
        $a = $this->unary();
        while (true) {
            $t = $this->peek();
            if ($t === '*' || $t === '/') {
                $this->i++;
                $a = [$t, $a, $this->unary()];
                continue;
            }
            // Implicit multiplication: 2x, n(n+1), (a+b)(a-b).
            if ($t !== null && ($t === '(' || preg_match('/^[\dA-Za-z]/', $t))) {
                $a = ['*', $a, $this->power()];
                continue;
            }
            return $a;
        }
    }

    private function unary(): array
    {
        if ($this->peek() === '-') {
            $this->i++;
            return ['neg', $this->unary()];
        }
        if ($this->peek() === '+') {
            $this->i++;
            return $this->unary();
        }
        return $this->power();
    }

    private function power(): array
    {
        $a = $this->atom();
        if ($this->peek() === '^') {
            $this->i++;
            return ['^', $a, $this->unary()];
        }
        return $a;
    }

    private function atom(): array
    {
        $t = $this->peek();
        if ($t === null) {
            throw new InvalidArgumentException('end');
        }
        $this->i++;
        if ($t === '(') {
            $e = $this->sum();
            if ($this->peek() !== ')') {
                throw new InvalidArgumentException('paren');
            }
            $this->i++;
            return $e;
        }
        if (preg_match('/^\d/', $t)) {
            return ['n', GmpRational::dec($t)];
        }
        if (ctype_alpha($t[0])) {
            $low = strtolower($t);
            if (in_array($low, self::FUNCS, true)) {
                // sin^2(x) is a power of the function.
                $pw = null;
                if ($this->peek() === '^') {
                    $this->i++;
                    $pw = $this->atom();
                }
                $arg = $this->peek() === '(' ? $this->atom() : $this->power();
                $f = ['f', ['tg' => 'tan', 'ctg' => 'cot'][$low] ?? $low, $arg];
                return $pw === null ? $f : ['^', $f, $pw];
            }
            if (preg_match('/^[A-Za-z]\d*$/', $t)) {
                return ['v', $t];
            }
        }
        throw new InvalidArgumentException('token');
    }

    /** Fractional-rational form. @return array{n:SymbolicPolynomial,d:SymbolicPolynomial} */
    public static function rat(array $e): array
    {
        $one = SymbolicPolynomial::num(GmpRational::of(1));
        switch ($e[0]) {
            case 'n':
                return ['n' => SymbolicPolynomial::num($e[1]), 'd' => $one];
            case 'v':
                return ['n' => SymbolicPolynomial::atom($e[1]), 'd' => $one];
            case 'neg':
                $a = self::rat($e[1]);
                return [
                    'n' => SymbolicPolynomial::num(GmpRational::of(0))->sub($a['n']),
                    'd' => $a['d'],
                ];
            case '+':
            case '-':
                $a = self::rat($e[1]);
                $b = self::rat($e[2]);
                $l = $a['n']->mul($b['d']);
                $r = $b['n']->mul($a['d']);
                return self::slim([
                    'n' => $e[0] === '+' ? $l->add($r) : $l->sub($r),
                    'd' => $a['d']->mul($b['d']),
                ]);
            case '*':
                $a = self::rat($e[1]);
                $b = self::rat($e[2]);
                return self::slim([
                    'n' => $a['n']->mul($b['n']),
                    'd' => $a['d']->mul($b['d']),
                ]);
            case '/':
                $a = self::rat($e[1]);
                $b = self::rat($e[2]);
                if ($b['n']->isZero()) {
                    throw new DivisionByZeroError();
                }
                return self::slim([
                    'n' => $a['n']->mul($b['d']),
                    'd' => $a['d']->mul($b['n']),
                ]);
            case '^':
                $k = self::rat($e[2]);
                $c = $k['d']->constant() !== null ? $k['n']->constant() : null;
                if ($c === null || !GmpRational::int($c) || gmp_cmp(gmp_abs($c[0]), 4096) > 0) {
                    return [
                        'n' => SymbolicPolynomial::atom(
                            'pow(' . self::show(self::rat($e[1])) . ',' . self::show($k) . ')'
                        ),
                        'd' => $one,
                    ];
                }
                $a = self::rat($e[1]);
                $p = (int) gmp_strval($c[0]);
                if ($p >= 0) {
                    return ['n' => self::fastPow($a['n'], $p), 'd' => self::fastPow($a['d'], $p)];
                }
                if ($a['n']->isZero()) {
                    throw new DivisionByZeroError();
                }
                return ['n' => self::fastPow($a['d'], -$p), 'd' => self::fastPow($a['n'], -$p)];
            case 'f':
                if (($x = self::angle($e[1], $e[2])) !== null) {
                    return self::rat($x);
                }
                $arg = self::show(self::rat($e[2]));
                $s = SymbolicPolynomial::atom('sin(' . $arg . ')');
                $c = SymbolicPolynomial::atom('cos(' . $arg . ')');
                if ($e[1] === 'tan') {
                    return ['n' => $s, 'd' => $c];
                }
                if ($e[1] === 'cot') {
                    return ['n' => $c, 'd' => $s];
                }
                if ($e[1] === 'sec') {
                    return ['n' => $one, 'd' => $c];
                }
                if ($e[1] === 'csc') {
                    return ['n' => $one, 'd' => $s];
                }
                return ['n' => SymbolicPolynomial::atom($e[1] . '(' . $arg . ')'), 'd' => $one];
        }
        throw new InvalidArgumentException('node');
    }

    /** Sum and multiple-angle formulas: sin(a+b), cos(a+b), sin(-a), sin(2u). */
    private static function angle(string $f, array $u): ?array
    {
        if ($f !== 'sin' && $f !== 'cos') {
            return null;
        }
        $sin = static fn($x) => ['f', 'sin', $x];
        $cos = static fn($x) => ['f', 'cos', $x];
        if ($u[0] === 'neg') {
            return $f === 'sin' ? ['neg', $sin($u[1])] : $cos($u[1]);
        }
        if ($u[0] === '-') {
            $u = ['+', $u[1], ['neg', $u[2]]];
        }
        if (
            $u[0] === '*'
            && $u[1][0] === 'n'
            && GmpRational::int($u[1][1])
            && gmp_cmp($u[1][1][0], 2) >= 0
            && gmp_cmp($u[1][1][0], 12) <= 0
        ) {
            $u = ['+', ['*', ['n', GmpRational::sub($u[1][1], GmpRational::of(1))], $u[2]], $u[2]];
        }
        if ($u[0] !== '+') {
            return null;
        }
        [$a, $b] = [$u[1], $u[2]];
        return $f === 'sin'
            ? ['+', ['*', $sin($a), $cos($b)], ['*', $cos($a), $sin($b)]]
            : ['-', ['*', $cos($a), $cos($b)], ['*', $sin($a), $sin($b)]];
    }

    private static function fastPow(SymbolicPolynomial $p, int $k): SymbolicPolynomial
    {
        $c = $p->constant();
        if ($c !== null) {
            return SymbolicPolynomial::num(GmpRational::pow($c, $k));
        }
        return $p->pow($k);
    }

    /** Numeric denominator is moved into coefficients. */
    private static function slim(array $r): array
    {
        $c = $r['d']->constant();
        if ($c !== null && !GmpRational::zero($c)) {
            return [
                'n' => $r['n']->mul(SymbolicPolynomial::num(GmpRational::div(GmpRational::of(1), $c))),
                'd' => SymbolicPolynomial::num(GmpRational::of(1)),
            ];
        }
        return $r;
    }

    public static function show(array $r): string
    {
        $c = $r['d']->constant();
        if ($c !== null && GmpRational::cmp($c, GmpRational::of(1)) === 0) {
            return str_replace(' ', '', $r['n']->text());
        }
        return '(' . str_replace(' ', '', $r['n']->text()) . ')/('
            . str_replace(' ', '', $r['d']->text()) . ')';
    }

    /** Are two forms identically equal: cross product with trigonometric reduction. */
    public static function same(array $a, array $b): bool
    {
        return $a['n']->mul($b['d'])->sub($b['n']->mul($a['d']))->trigReduced()->isZero();
    }

    /** Exact value of a tree for exact variable values; integer power only; otherwise null. */
    public static function exact(array $e, array $v): ?array
    {
        switch ($e[0]) {
            case 'n':
                return $e[1];
            case 'v':
                return $v[$e[1]] ?? null;
            case 'neg':
                $a = self::exact($e[1], $v);
                return $a === null ? null : GmpRational::neg($a);
            case '+':
            case '-':
            case '*':
            case '/':
                $a = self::exact($e[1], $v);
                $b = self::exact($e[2], $v);
                if ($a === null || $b === null || ($e[0] === '/' && GmpRational::zero($b))) {
                    return null;
                }
                return match ($e[0]) {
                    '+' => GmpRational::add($a, $b),
                    '-' => GmpRational::sub($a, $b),
                    '*' => GmpRational::mul($a, $b),
                    '/' => GmpRational::div($a, $b),
                };
            case '^':
                $a = self::exact($e[1], $v);
                $b = self::exact($e[2], $v);
                if (
                    $a === null
                    || $b === null
                    || !GmpRational::int($b)
                    || gmp_cmp(gmp_abs($b[0]), 100000) > 0
                ) {
                    return null;
                }
                $k = (int) gmp_strval($b[0]);
                if ($k < 0 && GmpRational::zero($a)) {
                    return null;
                }
                return GmpRational::pow($a, $k);
        }
        return null;
    }

    /** Number from a tree only for counterexample search; it is not a proof. */
    public static function float(array $e, array $v): float
    {
        switch ($e[0]) {
            case 'n':
                return GmpRational::float($e[1]);
            case 'v':
                return $v[$e[1]] ?? throw new InvalidArgumentException($e[1]);
            case 'neg':
                return -self::float($e[1], $v);
            case '+':
                return self::float($e[1], $v) + self::float($e[2], $v);
            case '-':
                return self::float($e[1], $v) - self::float($e[2], $v);
            case '*':
                return self::float($e[1], $v) * self::float($e[2], $v);
            case '/':
                return self::float($e[1], $v) / self::float($e[2], $v);
            case '^':
                return self::float($e[1], $v) ** self::float($e[2], $v);
            case 'f':
                $x = self::float($e[2], $v);
                return match ($e[1]) {
                    'sin' => sin($x),
                    'cos' => cos($x),
                    'tan' => tan($x),
                    'cot' => 1 / tan($x),
                    'sec' => 1 / cos($x),
                    'csc' => 1 / sin($x),
                    'ln', 'log' => log($x),
                    'exp' => exp($x),
                    'sqrt' => sqrt($x),
                    'abs' => abs($x),
                    default => NAN,
                };
        }
        return NAN;
    }

    /** @return list<string> variables of a tree. */
    public static function vars(array $e): array
    {
        if ($e[0] === 'v') {
            return [$e[1]];
        }
        $o = [];
        foreach (array_slice($e, 1) as $x) {
            if (is_array($x) && isset($x[0]) && is_string($x[0])) {
                $o = [...$o, ...self::vars($x)];
            }
        }
        $o = array_values(array_unique($o));
        sort($o);
        return $o;
    }
}
