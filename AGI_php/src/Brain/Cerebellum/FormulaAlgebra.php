<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Algebraic expression tree translation, step-by-step isolation, human
 * notation, MathML and degree-two polynomial recognition.
 *
 * A formula tree is one of:
 *   ['n', number]
 *   ['s', name]
 *   ['o', '+'|'-'|'*'|'/'|'^', left, right]
 *   ['m', node]
 *   ['f', 'sqrt'|'sin'|'cos'|'abs', node]
 *
 * The class evaluates expressions exclusively through ExpressionEvaluator:
 * no eval, PHP function calls or silent NaN/INF are used. All inputs are
 * explicit; no SQL, PDO or file access is performed.
 */
final class FormulaAlgebra
{
    public const FORMAT = 'ithink-formula-algebra/1';

    private const PREC = ['+' => 1, '-' => 1, '*' => 2, '/' => 2, '^' => 3];
    private const FUNCTIONS = ['sqrt', 'sin', 'cos', 'abs'];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public static function analyze(array $input): array
    {
        $allowed = [
            'operation', 'expr', 'left', 'right', 'unknown', 'ast', 'names',
            'outer', 'right_assoc', 'symbol', 'vars', 'parts', 'token',
            'variable', 'fixed',
        ];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown formula algebra field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'parse';
        if (!is_string($operation) || !in_array($operation, [
            'parse', 'show', 'ascii', 'has', 'value', 'isolate', 'mathml',
            'equation', 'token', 'polynomial',
        ], true)) {
            throw new InvalidArgumentException(
                'operation must be parse, show, ascii, has, value, isolate, mathml, equation, token or polynomial.'
            );
        }

        $result = match ($operation) {
            'parse' => self::parse(self::requireString($input, 'expr')),
            'show' => self::show(
                self::requireAstInput($input, 'ast'),
                self::namesInput($input),
                self::outerInput($input),
                self::rightAssocInput($input)
            ),
            'ascii' => self::ascii(self::requireAstInput($input, 'ast')),
            'has' => self::has(
                self::requireAstInput($input, 'ast'),
                self::requireString($input, 'symbol')
            ),
            'value' => self::value(
                self::requireAstInput($input, 'ast'),
                self::numericMapInput($input, 'vars', true)
            ),
            'isolate' => self::isolate(
                self::requireString($input, 'left'),
                self::requireString($input, 'right'),
                self::requireString($input, 'unknown')
            ),
            'mathml' => self::mathml(
                self::requireAstInput($input, 'ast'),
                self::namesInput($input)
            ),
            'equation' => self::equation(
                self::partsInput($input),
                self::namesInput($input)
            ),
            'token' => self::token(self::requireString($input, 'token')),
            'polynomial' => self::polynomial(
                self::requireString($input, 'expr'),
                self::requireString($input, 'variable'),
                self::numericMapInput($input, 'fixed', false)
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

    /**
     * Parse an algebraic formula into a tree.
     *
     * Unicode dots, minus signs and superscripts are normalised first. The
     * token stream accepts numbers with dot or comma decimals, identifiers
     * and the operators + - * / ^ ( ).
     *
     * @return array<int,mixed>
     */
    public static function parse(string $source): array
    {
        $source = str_replace(['·', '×', '−', '²', '³'], ['*', '*', '-', '^2', '^3'], $source);
        preg_match_all('/\d+(?:[.,]\d+)?|[A-Za-z_]\w*|[-+*\/^()]/', $source, $matches);
        $tokens = $matches[0];
        $index = 0;
        $ast = self::sum($tokens, $index);
        if ($index !== count($tokens)) {
            throw new InvalidArgumentException('Unparsed formula: ' . $source);
        }
        return $ast;
    }

    /**
     * @param list<string> $tokens
     * @return array<int,mixed>
     */
    private static function sum(array $tokens, int &$index): array
    {
        $left = self::product($tokens, $index);
        while (in_array($tokens[$index] ?? null, ['+', '-'], true)) {
            $operator = $tokens[$index++];
            $left = ['o', $operator, $left, self::product($tokens, $index)];
        }
        return $left;
    }

    /**
     * @param list<string> $tokens
     * @return array<int,mixed>
     */
    private static function product(array $tokens, int &$index): array
    {
        $left = self::unary($tokens, $index);
        while (in_array($tokens[$index] ?? null, ['*', '/'], true)) {
            $operator = $tokens[$index++];
            $left = ['o', $operator, $left, self::unary($tokens, $index)];
        }
        return $left;
    }

    /**
     * @param list<string> $tokens
     * @return array<int,mixed>
     */
    private static function unary(array $tokens, int &$index): array
    {
        if (($tokens[$index] ?? null) === '-') {
            $index++;
            return ['m', self::unary($tokens, $index)];
        }
        return self::power($tokens, $index);
    }

    /**
     * @param list<string> $tokens
     * @return array<int,mixed>
     */
    private static function power(array $tokens, int &$index): array
    {
        $base = self::atom($tokens, $index);
        if (($tokens[$index] ?? null) === '^') {
            $index++;
            return ['o', '^', $base, self::unary($tokens, $index)];
        }
        return $base;
    }

    /**
     * @param list<string> $tokens
     * @return array<int,mixed>
     */
    private static function atom(array $tokens, int &$index): array
    {
        $token = $tokens[$index++] ?? throw new InvalidArgumentException('Formula is truncated.');
        if ($token === '(') {
            $node = self::sum($tokens, $index);
            if (($tokens[$index++] ?? null) !== ')') {
                throw new InvalidArgumentException('Missing closing parenthesis.');
            }
            return $node;
        }
        if (preg_match('/^\d/', $token) === 1) {
            return ['n', (float) str_replace(',', '.', $token)];
        }
        if (($tokens[$index] ?? null) === '(' && in_array($token, self::FUNCTIONS, true)) {
            $index++;
            $argument = self::sum($tokens, $index);
            if (($tokens[$index++] ?? null) !== ')') {
                throw new InvalidArgumentException('Missing closing parenthesis.');
            }
            return ['f', $token, $argument];
        }
        return ['s', $token];
    }

    /**
     * Human-readable notation with optional name substitutes and Unicode
     * multiplication, minus, superscript and square-root forms.
     *
     * @param array<int,mixed> $ast
     * @param array<string,string> $names
     */
    public static function show(array $ast, array $names = [], int $outer = 0, bool $right = false): string
    {
        switch ($ast[0]) {
            case 'n':
                return self::num((float) $ast[1]);
            case 's':
                return $names[$ast[1]] ?? ($ast[1] === 'pi' ? 'π' : ($ast[1] === 'rho' ? 'ρ' : (string) $ast[1]));
            case 'm':
                $inner = '−' . self::show($ast[1], $names, 3);
                return $outer > 1 ? "({$inner})" : $inner;
            case 'f':
                $inner = self::show($ast[2], $names);
                if ($ast[1] === 'sqrt') {
                    return '√' . (
                        in_array($ast[2][0], ['s', 'n'], true) && !isset($names[$ast[2][1] ?? ''])
                            ? $inner
                            : "({$inner})"
                    );
                }
                return "{$ast[1]}({$inner})";
        }
        [, $operator, $left, $rightNode] = $ast;
        $precedence = self::PREC[$operator];
        if ($operator === '^' && $rightNode[0] === 'n' && in_array($rightNode[1], [2.0, 3.0], true)) {
            $base = self::show($left, $names, 4);
            if ($left[0] === 's' && isset($names[$left[1]]) && preg_match('/\s/u', (string) $names[$left[1]]) === 1) {
                $base = "({$base})";
            }
            return $base . ($rightNode[1] === 2.0 ? '²' : '³');
        }
        if ($operator === '^' && $rightNode[0] === 'n' && $rightNode[1] === 0.5) {
            return '√' . (
                in_array($left[0], ['s', 'n'], true)
                    ? self::show($left, $names)
                    : '(' . self::show($left, $names) . ')'
            );
        }
        $sign = ['+' => ' + ', '-' => ' − ', '*' => ' · ', '/' => ' / ', '^' => '^'][$operator];
        if ($operator === '*' && $left[0] === 'n'
            && (
                ($rightNode[0] === 's' && !isset($names[$rightNode[1]]))
                || (
                    $rightNode[0] === 'o' && $rightNode[1] === '^'
                    && $rightNode[2][0] === 's' && !isset($names[$rightNode[2][1]])
                )
            )
        ) {
            $sign = '';
        }
        $text = self::show($left, $names, $precedence)
            . $sign
            . self::show($rightNode, $names, $precedence, true);
        return $precedence < $outer
            || ($precedence === $outer && $right
                && in_array($operator, ['-', '/', '+', '*'], true) && $outer !== 0)
            ? "({$text})"
            : $text;
    }

    /**
     * Serialize a tree into the arithmetic expression grammar accepted by
     * ExpressionEvaluator.
     *
     * @param array<int,mixed> $ast
     */
    public static function ascii(array $ast): string
    {
        return match ($ast[0]) {
            'n' => self::numAscii((float) $ast[1]),
            's' => (string) $ast[1],
            'm' => '(0-' . self::ascii($ast[1]) . ')',
            'f' => "{$ast[1]}(" . self::ascii($ast[2]) . ')',
            'o' => $ast[1] === '^' && $ast[2][0] !== 'n'
                && $ast[3][0] === 'n' && $ast[3][1] === 0.5
                ? 'sqrt(' . self::ascii($ast[2]) . ')'
                : '(' . self::ascii($ast[2]) . ')' . $ast[1] . '(' . self::ascii($ast[3]) . ')',
            default => throw new InvalidArgumentException('Unknown formula tree node.'),
        };
    }

    private static function num(float $value): string
    {
        $text = rtrim(rtrim(number_format($value, 6, '.', ''), '0'), '.');
        return str_replace('.', ',', $text === '-0' ? '0' : $text);
    }

    private static function numAscii(float $value): string
    {
        $text = rtrim(rtrim(sprintf('%.12F', $value), '0'), '.');
        return $text === '' ? '0' : $text;
    }

    /**
     * Count how many times a symbol occurs in a tree.
     *
     * @param array<int,mixed> $ast
     */
    public static function has(array $ast, string $symbol): int
    {
        return match ($ast[0]) {
            'n' => 0,
            's' => $ast[1] === $symbol ? 1 : 0,
            'm' => self::has($ast[1], $symbol),
            'f' => self::has($ast[2], $symbol),
            'o' => self::has($ast[2], $symbol) + self::has($ast[3], $symbol),
            default => throw new InvalidArgumentException('Unknown formula tree node.'),
        };
    }

    /**
     * Evaluate a tree through the safe expression evaluator.
     *
     * @param array<int,mixed> $ast
     * @param array<string,int|float> $variables
     */
    public static function value(array $ast, array $variables): float
    {
        return ExpressionEvaluator::evaluate(self::ascii($ast), $variables);
    }

    /**
     * Express an unknown that occurs exactly once in an equality. Every step
     * records a natural-language action plus the resulting equality and its
     * MathML. At most 20 transformations are applied, matching the source
     * bound.
     *
     * @return array{formula: array<int,mixed>, steps: list<array<string,mixed>>}
     */
    public static function isolate(string $left, string $right, string $unknown): array
    {
        $lhs = self::parse($left);
        $rhs = self::parse($right);
        if (self::has($lhs, $unknown) + self::has($rhs, $unknown) !== 1) {
            throw new InvalidArgumentException("{$unknown} must occur exactly once in the equality.");
        }
        $steps = [];
        if (self::has($lhs, $unknown) === 0) {
            [$lhs, $rhs] = [$rhs, $lhs];
            $steps[] = [
                'say' => 'меняем части равенства местами, чтобы неизвестное было слева',
                'eq' => self::show($lhs) . ' = ' . self::show($rhs),
                'eq_ml' => self::equation([$lhs, $rhs]),
            ];
        }
        for ($k = 0; $k < 20 && $lhs[0] !== 's'; $k++) {
            $say = '';
            switch ($lhs[0]) {
                case 'm':
                    $rhs = ['m', $rhs];
                    $lhs = $lhs[1];
                    $say = 'умножаем обе части на −1';
                    break;
                case 'f':
                    if ($lhs[1] !== 'sqrt') {
                        throw new InvalidArgumentException("Cannot invert {$lhs[1]}.");
                    }
                    $rhs = ['o', '^', $rhs, ['n', 2.0]];
                    $lhs = $lhs[2];
                    $say = 'возводим обе части в квадрат';
                    break;
                case 'o':
                    [, $operator, $a, $b] = $lhs;
                    $inA = self::has($a, $unknown) === 1;
                    $other = $inA ? $b : $a;
                    $otherText = self::show($other);
                    switch ($operator) {
                        case '+':
                            $rhs = ['o', '-', $rhs, $other];
                            $lhs = $inA ? $a : $b;
                            $say = "переносим {$otherText} в правую часть с обратным знаком";
                            break;
                        case '-':
                            if ($inA) {
                                $rhs = ['o', '+', $rhs, $b];
                                $lhs = $a;
                                $say = "переносим {$otherText} в правую часть с обратным знаком";
                            } else {
                                $rhs = ['o', '-', $a, $rhs];
                                $lhs = $b;
                                $say = 'переносим неизвестное влево, а правую часть — вправо: вычитаемое равно уменьшаемому минус разность';
                            }
                            break;
                        case '*':
                            $rhs = ['o', '/', $rhs, $other];
                            $lhs = $inA ? $a : $b;
                            $say = "делим обе части на {$otherText}";
                            break;
                        case '/':
                            if ($inA) {
                                $rhs = ['o', '*', $rhs, $b];
                                $lhs = $a;
                                $say = "умножаем обе части на {$otherText}";
                            } else {
                                $rhs = ['o', '/', $a, $rhs];
                                $lhs = $b;
                                $say = 'делитель равен делимому, делённому на частное';
                            }
                            break;
                        case '^':
                            if (!$inA || $b[0] !== 'n') {
                                throw new InvalidArgumentException('Unknown in the exponent requires a logarithm.');
                            }
                            $rhs = $b[1] === 2.0
                                ? ['f', 'sqrt', $rhs]
                                : ['o', '^', $rhs, ['n', 1 / $b[1]]];
                            $lhs = $a;
                            $say = $b[1] === 2.0
                                ? 'извлекаем квадратный корень из обеих частей (берём положительный)'
                                : 'извлекаем корень степени ' . self::num((float) $b[1]);
                            break;
                    }
                    break;
            }
            $steps[] = [
                'say' => $say,
                'eq' => self::show($lhs) . ' = ' . self::show($rhs),
                'eq_ml' => self::equation([$lhs, $rhs]),
            ];
        }
        return ['formula' => $rhs, 'steps' => $steps];
    }

    /**
     * Render a tree as MathML with stacked fractions, roots, powers and
     * subscripted tokens.
     *
     * @param array<int,mixed> $ast
     * @param array<string,string> $names
     */
    public static function mathml(array $ast, array $names = []): string
    {
        return '<math><mrow>' . self::ml($ast, $names, 0) . '</mrow></math>';
    }

    /**
     * Join tree parts, pre-rendered MathML parts and token values into one
     * MathML equality.
     *
     * @param list<array<int,mixed>|array{0:'ml'|'v',1:string}> $parts
     * @param array<string,string> $names
     */
    public static function equation(array $parts, array $names = []): string
    {
        $out = [];
        foreach ($parts as $part) {
            $out[] = match ($part[0]) {
                'ml' => $part[1],
                'v' => self::token((string) $part[1]),
                default => self::ml($part, $names, 0),
            };
        }
        return '<math><mrow>' . implode('<mo>=</mo>', $out) . '</mrow></math>';
    }

    /**
     * Render one symbol, number with unit, parenthesised token or stage
     * subscript as MathML. Text is XML-escaped.
     */
    public static function token(string $token): string
    {
        $escape = static fn(string $x): string => htmlspecialchars($x, ENT_QUOTES | ENT_XML1, 'UTF-8');
        if (preg_match('/^\((.+)\)$/u', $token, $match) === 1) {
            return '<mo>(</mo>' . self::token($match[1]) . '<mo>)</mo>';
        }
        if (preg_match('/^([−-]?\d[\d\s]*(?:,\d+)?)(?:\s+(.+))?$/u', $token, $match) === 1) {
            return '<mn>' . $escape(trim($match[1])) . '</mn>'
                . (isset($match[2])
                    ? '<mspace width="0.25em"/><mtext>' . $escape($match[2]) . '</mtext>'
                    : '');
        }
        if (preg_match('/^([^\s₀-₉]+?)([₀-₉]+|ср|общ)$/u', $token, $match) === 1) {
            return '<msub><mi>' . $escape($match[1]) . '</mi><mn>'
                . $escape(strtr($match[2], [
                    '₀' => '0', '₁' => '1', '₂' => '2', '₃' => '3', '₄' => '4',
                    '₅' => '5', '₆' => '6', '₇' => '7', '₈' => '8', '₉' => '9',
                ]))
                . '</mn></msub>';
        }
        return '<mi>' . $escape($token) . '</mi>';
    }

    /**
     * @param array<int,mixed> $ast
     * @param array<string,string> $names
     */
    private static function ml(array $ast, array $names, int $outer): string
    {
        $paren = static fn(string $x): string => '<mo>(</mo>' . $x . '<mo>)</mo>';
        switch ($ast[0]) {
            case 'n':
                return '<mn>' . self::num((float) $ast[1]) . '</mn>';
            case 's':
                return self::token(
                    $names[$ast[1]] ?? ($ast[1] === 'pi' ? 'π' : ($ast[1] === 'rho' ? 'ρ' : (string) $ast[1]))
                );
            case 'm':
                $inner = '<mo>−</mo>' . self::ml($ast[1], $names, 3);
                return $outer > 1 ? $paren($inner) : $inner;
            case 'f':
                return $ast[1] === 'sqrt'
                    ? '<msqrt>' . self::ml($ast[2], $names, 0) . '</msqrt>'
                    : '<mi>' . $ast[1] . '</mi>' . $paren(self::ml($ast[2], $names, 0));
        }
        [, $operator, $left, $rightNode] = $ast;
        if ($operator === '/') {
            return '<mfrac><mrow>' . self::ml($left, $names, 0)
                . '</mrow><mrow>' . self::ml($rightNode, $names, 0) . '</mrow></mfrac>';
        }
        if ($operator === '^') {
            if ($rightNode[0] === 'n' && $rightNode[1] === 0.5) {
                return '<msqrt>' . self::ml($left, $names, 0) . '</msqrt>';
            }
            $base = self::ml($left, $names, 4);
            if ($left[0] === 's' && isset($names[$left[1]])
                && preg_match('/\s/u', (string) $names[$left[1]]) === 1
            ) {
                $base = $paren($base);
            }
            return '<msup><mrow>' . $base . '</mrow><mrow>'
                . self::ml($rightNode, $names, 0) . '</mrow></msup>';
        }
        $precedence = self::PREC[$operator];
        $sign = match ($operator) {
            '+' => '<mo>+</mo>',
            '-' => '<mo>−</mo>',
            '*' => (
                $left[0] === 'n'
                && $rightNode[0] !== 'n'
                && !($rightNode[0] === 's' && isset($names[$rightNode[1]]))
            ) ? '<mo>&#8290;</mo>' : '<mo>·</mo>',
        };
        $text = self::ml($left, $names, $precedence)
            . $sign
            . self::ml($rightNode, $names, $operator === '-' || $operator === '*' ? $precedence + 1 : $precedence);
        return $precedence < $outer ? $paren($text) : $text;
    }

    /**
     * Recognize a polynomial of degree at most two in one variable.
     *
     * Values at 0, 1 and -1 determine coefficients [a, b, c] for
     * a*x^2 + b*x + c; values at 2, -3 and 0.5 verify the hypothesis. Returns
     * null when evaluation fails or any verification point deviates by more
     * than 1e-7 * max(1, |value|). Coefficients are rounded to 1e-9 only when
     * already within 1e-12 of that rounded value.
     *
     * @param array<string,int|float> $fixed
     * @return list<int|float>|null
     */
    public static function polynomial(string $expr, string $variable, array $fixed = []): ?array
    {
        $evaluate = static function (float $t) use ($expr, $variable, $fixed): ?float {
            try {
                return ExpressionEvaluator::evaluate($expr, [$variable => $t] + $fixed);
            } catch (InvalidArgumentException) {
                return null;
            }
        };
        $f0 = $evaluate(0.0);
        $f1 = $evaluate(1.0);
        $fm = $evaluate(-1.0);
        if ($f0 === null || $f1 === null || $fm === null) {
            return null;
        }
        $c = $f0;
        $a = ($f1 + $fm) / 2 - $c;
        $b = ($f1 - $fm) / 2;
        foreach ([2.0, -3.0, 0.5] as $t) {
            $value = $evaluate($t);
            if ($value === null
                || abs($value - ($a * $t * $t + $b * $t + $c)) > 1e-7 * max(1.0, abs($value))
            ) {
                return null;
            }
        }
        $round = static fn(float $value): int|float => abs($value - round($value, 9)) < 1e-12
            ? round($value, 9)
            : $value;
        return [$round($a), $round($b), $round($c)];
    }

    /** @param array<string,mixed> $input */
    private static function requireString(array $input, string $key): string
    {
        if (!array_key_exists($key, $input) || !is_string($input[$key])) {
            throw new InvalidArgumentException($key . ' must be a string.');
        }
        return $input[$key];
    }

    /**
     * @param array<string,mixed> $input
     * @return array<int,mixed>
     */
    private static function requireAstInput(array $input, string $key): array
    {
        if (!array_key_exists($key, $input)) {
            throw new InvalidArgumentException($key . ' is required.');
        }
        return self::validatedAst($input[$key], $key);
    }

    /**
     * @return array<int,mixed>
     */
    private static function validatedAst(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value) || $value === []) {
            throw new InvalidArgumentException($field . ' must be a formula tree list.');
        }
        $kind = $value[0] ?? null;
        if (!is_string($kind)) {
            throw new InvalidArgumentException($field . ' node type must be a string.');
        }
        switch ($kind) {
            case 'n':
                if (count($value) !== 2 || (!is_int($value[1]) && !is_float($value[1]))
                    || !is_finite((float) $value[1])
                ) {
                    throw new InvalidArgumentException($field . ' number node must contain a finite number.');
                }
                return ['n', (float) $value[1]];
            case 's':
                if (count($value) !== 2 || !is_string($value[1]) || $value[1] === '') {
                    throw new InvalidArgumentException($field . ' symbol node must contain a non-empty string.');
                }
                return ['s', $value[1]];
            case 'o':
                if (count($value) !== 4 || !is_string($value[1])
                    || !in_array($value[1], ['+', '-', '*', '/', '^'], true)
                ) {
                    throw new InvalidArgumentException($field . ' operator node must contain a supported operator.');
                }
                return [
                    'o',
                    $value[1],
                    self::validatedAst($value[2], $field . '.left'),
                    self::validatedAst($value[3], $field . '.right'),
                ];
            case 'm':
                if (count($value) !== 2) {
                    throw new InvalidArgumentException($field . ' unary minus node must contain one child.');
                }
                return ['m', self::validatedAst($value[1], $field . '.child')];
            case 'f':
                if (count($value) !== 3 || !is_string($value[1])
                    || !in_array($value[1], self::FUNCTIONS, true)
                ) {
                    throw new InvalidArgumentException($field . ' function node must use a supported function.');
                }
                return ['f', $value[1], self::validatedAst($value[2], $field . '.argument')];
            default:
                throw new InvalidArgumentException($field . ' has unknown node type: ' . $kind . '.');
        }
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,string>
     */
    private static function namesInput(array $input): array
    {
        if (!array_key_exists('names', $input)) {
            return [];
        }
        $names = $input['names'];
        if (!is_array($names) || array_is_list($names) && $names !== []) {
            throw new InvalidArgumentException('names must be a map of symbol to label.');
        }
        $out = [];
        foreach ($names as $key => $value) {
            if (!is_string($key) || $key === '' || !is_string($value)) {
                throw new InvalidArgumentException('names must map non-empty symbols to strings.');
            }
            $out[$key] = $value;
        }
        return $out;
    }

    /** @param array<string,mixed> $input */
    private static function outerInput(array $input): int
    {
        if (!array_key_exists('outer', $input)) {
            return 0;
        }
        if (!is_int($input['outer']) || $input['outer'] < 0) {
            throw new InvalidArgumentException('outer must be a non-negative integer.');
        }
        return $input['outer'];
    }

    /** @param array<string,mixed> $input */
    private static function rightAssocInput(array $input): bool
    {
        if (!array_key_exists('right_assoc', $input)) {
            return false;
        }
        if (!is_bool($input['right_assoc'])) {
            throw new InvalidArgumentException('right_assoc must be a bool.');
        }
        return $input['right_assoc'];
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,int|float>
     */
    private static function numericMapInput(array $input, string $key, bool $required): array
    {
        if (!array_key_exists($key, $input)) {
            if ($required) {
                throw new InvalidArgumentException($key . ' is required.');
            }
            return [];
        }
        $values = $input[$key];
        if (!is_array($values) || (array_is_list($values) && $values !== [])) {
            throw new InvalidArgumentException($key . ' must be a map of name to number.');
        }
        $out = [];
        foreach ($values as $name => $value) {
            if (!is_string($name) || $name === '' || (!is_int($value) && !is_float($value))
                || !is_finite((float) $value)
            ) {
                throw new InvalidArgumentException($key . ' must map non-empty names to finite numbers.');
            }
            $out[$name] = $value;
        }
        return $out;
    }

    /**
     * @param array<string,mixed> $input
     * @return list<array<int,mixed>>
     */
    private static function partsInput(array $input): array
    {
        if (!array_key_exists('parts', $input) || !is_array($input['parts'])
            || !array_is_list($input['parts'])
        ) {
            throw new InvalidArgumentException('parts must be a list of equation parts.');
        }
        $parts = [];
        foreach ($input['parts'] as $index => $part) {
            if (!is_array($part) || !array_is_list($part) || $part === []
                || !is_string($part[0] ?? null)
            ) {
                throw new InvalidArgumentException('parts[' . $index . '] must be an equation part list.');
            }
            if ($part[0] === 'ml' || $part[0] === 'v') {
                if (count($part) !== 2 || !is_string($part[1])) {
                    throw new InvalidArgumentException(
                        'parts[' . $index . '] ' . $part[0] . ' part must contain a string.'
                    );
                }
                $parts[] = [$part[0], $part[1]];
                continue;
            }
            $parts[] = self::validatedAst($part, 'parts[' . $index . ']');
        }
        return $parts;
    }
}
