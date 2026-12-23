<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\ExactExpressionAlgebra;
use IThink\AgiPhp\Brain\Cerebellum\ExactLinearAlgebraSolver;
use IThink\AgiPhp\Brain\Cerebellum\FormalConjectureSolver;
use IThink\AgiPhp\Brain\Cerebellum\GmpRational;
use IThink\AgiPhp\Brain\Cerebellum\PropositionalLogicSolver;
use IThink\AgiPhp\Brain\Cerebellum\SymbolicPolynomial;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function formalCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function formalEqual(mixed $actual, mixed $expected): bool
{
    if ((is_int($actual) || is_float($actual)) && (is_int($expected) || is_float($expected))) {
        return (float) $actual === (float) $expected;
    }
    if (is_array($actual) && is_array($expected)) {
        if (array_keys($actual) !== array_keys($expected)) {
            return false;
        }
        foreach ($actual as $key => $value) {
            if (!formalEqual($value, $expected[$key])) {
                return false;
            }
        }
        return true;
    }
    return $actual === $expected;
}

function formalSame(mixed $actual, mixed $expected, string $message): void
{
    if (!formalEqual($actual, $expected)) {
        throw new RuntimeException(
            $message . ': got ' . var_export($actual, true) . ', expected ' . var_export($expected, true)
        );
    }
}

/**
 * @param callable():mixed $callable
 */
function formalThrows(callable $callable, string $message): void
{
    try {
        $callable();
    } catch (InvalidArgumentException|DivisionByZeroError) {
        return;
    }
    throw new RuntimeException($message);
}

// ── Exact rational arithmetic (leading zero is decimal, not octal) ──────────
formalSame(GmpRational::text(GmpRational::of('017')), '17', 'Leading zero string must stay decimal.');
formalSame(GmpRational::text(GmpRational::of('0017')), '17', 'Multiple leading zeros stay decimal.');
formalSame(GmpRational::text(GmpRational::of(2, -4)), '-1/2', 'Negative denominator is normalised.');
formalSame(GmpRational::text(GmpRational::dec('0,25')), '1/4', 'Comma decimal is exact.');
formalSame(GmpRational::text(GmpRational::dec('2.5')), '5/2', 'Dot decimal is exact.');
formalSame(GmpRational::text(GmpRational::dec('.5')), '1/2', 'Leading decimal point is exact.');
formalSame(GmpRational::text(GmpRational::dec('-0.25')), '-1/4', 'Negative decimal is exact.');
formalSame(GmpRational::text(GmpRational::parseValue(' 3/4 ')), '3/4', 'Fraction boundary parsing.');
formalSame(GmpRational::text(GmpRational::parseValue(-2)), '-2', 'Integer boundary parsing.');
formalSame(GmpRational::export(GmpRational::dec('0.017'))['text'], '17/1000', 'Decimal export.');
formalSame(GmpRational::export(GmpRational::dec('0.017'))['num'], '17', 'Export numerator.');
formalSame(GmpRational::export(GmpRational::dec('0.017'))['den'], '1000', 'Export denominator.');

$a = GmpRational::of(1, 2);
$b = GmpRational::of(1, 3);
formalSame(GmpRational::text(GmpRational::add($a, $b)), '5/6', 'Rational addition.');
formalSame(GmpRational::text(GmpRational::sub($a, $b)), '1/6', 'Rational subtraction.');
formalSame(GmpRational::text(GmpRational::mul($a, $b)), '1/6', 'Rational multiplication.');
formalSame(GmpRational::text(GmpRational::div($a, $b)), '3/2', 'Rational division.');
formalSame(GmpRational::text(GmpRational::neg($a)), '-1/2', 'Rational negation.');
formalSame(GmpRational::zero(GmpRational::of(0)), true, 'Zero detection.');
formalSame(GmpRational::int(GmpRational::of(3)), true, 'Integer detection true.');
formalSame(GmpRational::int($a), false, 'Integer detection false.');
formalSame(GmpRational::cmp($a, $b), 1, 'Rational comparison greater.');
formalSame(GmpRational::cmp($b, $a), -1, 'Rational comparison less.');
formalSame(GmpRational::text(GmpRational::pow(GmpRational::of(2, 3), 2)), '4/9', 'Positive rational power.');
formalSame(GmpRational::text(GmpRational::pow($a, -2)), '4', 'Negative rational power.');
formalSame(GmpRational::float(GmpRational::of(1, 4)), 0.25, 'Rational to float.');
formalSame(GmpRational::float(GmpRational::of(gmp_pow(10, 301))), INF, 'Huge numerator maps to INF.');
formalThrows(static fn() => GmpRational::of(1, 0), 'Zero denominator must throw.');
formalThrows(static fn() => GmpRational::parseValue(0.5), 'Float boundary input must be rejected as inexact.');
formalThrows(static fn() => GmpRational::parseValue(''), 'Empty rational must be rejected.');
formalThrows(static fn() => GmpRational::parseValue('1/'), 'Incomplete fraction must be rejected.');

// ── Symbolic polynomial support ─────────────────────────────────────────────
$poly = SymbolicPolynomial::atom('x')->pow(2)->add(SymbolicPolynomial::atom('x'))->add(SymbolicPolynomial::num(GmpRational::of(1)));
formalSame($poly->text(), 'x^2 + x + 1', 'Polynomial text order.');
formalSame($poly->degree('x'), 2, 'Polynomial degree.');
formalSame($poly->vars(), ['x'], 'Polynomial variables.');
formalSame($poly->isZero(), false, 'Non-zero polynomial.');
formalSame($poly->constant(), null, 'Non-constant polynomial.');
formalSame(GmpRational::text(SymbolicPolynomial::num(GmpRational::of(0))->constant()), '0', 'Zero polynomial is constant zero.');
formalSame(GmpRational::text(SymbolicPolynomial::atom('z')->constant() ?? GmpRational::of(1)), '1', 'Nonconstant polynomial constant is null.');

// ── Exact expression algebra ────────────────────────────────────────────────
formalSame(ExactExpressionAlgebra::normal('2х² + 3у'), '2x^2 + 3y', 'Cyrillic variables and superscripts normalise.');
formalSame(ExactExpressionAlgebra::normal('a − b · c ÷ d'), 'a - b * c / d', 'Unicode operators normalise.');
formalSame(ExactExpressionAlgebra::vars(ExactExpressionAlgebra::parse('2ab + c')), ['a', 'b', 'c'], 'Implicit product variables.');
formalSame(ExactExpressionAlgebra::vars(ExactExpressionAlgebra::parse('sin(x)^2 + cos(x)^2')), ['x'], 'Function arguments list variables.');
formalSame(ExactExpressionAlgebra::show(ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('1/2 + 1/3'))), '5/6', 'Rational form combines fractions.');
formalSame(ExactExpressionAlgebra::show(ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('(a+b)^2'))), '2a·b+a^2+b^2', 'Expanded square normal form.');
formalSame(ExactExpressionAlgebra::same(
    ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('sin(x)^2 + cos(x)^2')),
    ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('1'))
), true, 'Trigonometric Pythagorean identity.');
formalSame(ExactExpressionAlgebra::same(
    ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('sin(2x)')),
    ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('2sin(x)cos(x)'))
), true, 'Double-angle identity.');
formalSame(ExactExpressionAlgebra::same(
    ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('sin(-x)')),
    ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('-sin(x)'))
), true, 'Odd sine identity.');
formalSame(ExactExpressionAlgebra::same(
    ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('cos(-x)')),
    ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('cos(x)'))
), true, 'Even cosine identity.');
formalSame(ExactExpressionAlgebra::same(
    ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('sec(a)^2')),
    ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('1+tan(a)^2'))
), true, 'Secant tangent identity.');
formalSame(ExactExpressionAlgebra::same(
    ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('tan(a)*cot(a)')),
    ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('1'))
), true, 'Tangent cotangent identity.');
formalSame(ExactExpressionAlgebra::show(ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('tan(x)'))), '(sin(x))/(cos(x))', 'Tangent normal form.');
formalSame(ExactExpressionAlgebra::show(ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('cot(x)'))), '(cos(x))/(sin(x))', 'Cotangent normal form.');
formalSame(ExactExpressionAlgebra::show(ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('sec(x)'))), '(1)/(cos(x))', 'Secant normal form.');
formalSame(ExactExpressionAlgebra::show(ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('csc(x)'))), '(1)/(sin(x))', 'Cosecant normal form.');
formalSame(GmpRational::text(ExactExpressionAlgebra::exact(
    ExactExpressionAlgebra::parse('x^2 + 1/2'),
    ['x' => GmpRational::of(3)]
)), '19/2', 'Exact substitution.');
formalSame(ExactExpressionAlgebra::exact(
    ExactExpressionAlgebra::parse('sqrt(4)'),
    []
), null, 'Function atoms have no exact substitution.');
formalSame(ExactExpressionAlgebra::float(
    ExactExpressionAlgebra::parse('x^2'),
    ['x' => 2.5]
), 6.25, 'Float substitution evaluates power.');
formalSame(ExactExpressionAlgebra::float(
    ExactExpressionAlgebra::parse('sin(0) + cos(0)'),
    []
), 1.0, 'Float substitution evaluates functions.');
formalThrows(static fn() => ExactExpressionAlgebra::parse('sum(k^2)'), 'Unknown function word must be rejected.');
formalThrows(static fn() => ExactExpressionAlgebra::parse('longword'), 'Long unknown word must be rejected.');
formalThrows(static fn() => ExactExpressionAlgebra::parse(''), 'Empty expression must be rejected.');
formalThrows(static fn() => ExactExpressionAlgebra::parse('x +'), 'Trailing operator must be rejected.');
formalThrows(static fn() => ExactExpressionAlgebra::parse('(x + 1'), 'Unclosed parenthesis must be rejected.');
formalThrows(static fn() => ExactExpressionAlgebra::parse('x @ 1'), 'Unsupported alphabet must be rejected.');
formalThrows(static fn() => ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('1/0')), 'Division by zero must throw.');
formalThrows(static fn() => ExactExpressionAlgebra::rat(ExactExpressionAlgebra::parse('0^-1')), 'Negative power of zero must throw.');
formalThrows(static fn() => ExactExpressionAlgebra::parse('x)'), 'Tail token must be rejected.');

formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'rational',
    'value' => '0.017',
])['result'], ['num' => '17', 'den' => '1000', 'text' => '17/1000'], 'Analyze rational export.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'rational_op',
    'op' => '+',
    'a' => '1/2',
    'b' => '1/3',
])['result']['value']['text'], '5/6', 'Analyze rational addition.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'rational_op',
    'op' => '^',
    'a' => '2',
    'b' => '3',
])['result']['value']['text'], '8', 'Analyze rational integer power.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'rational_op',
    'op' => 'neg',
    'a' => '2/5',
])['result']['value']['text'], '-2/5', 'Analyze rational negation.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'rational_compare',
    'a' => '1/2',
    'b' => '2/3',
])['result'], -1, 'Analyze rational compare.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'rational_float',
    'value' => '1/4',
])['result'], 0.25, 'Analyze rational float.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'parse',
    'expr' => '1',
])['result'], ['n', ['num' => '1', 'den' => '1', 'text' => '1']], 'Analyze parse exports tree.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'vars',
    'expr' => '2ab + c',
])['result'], ['a', 'b', 'c'], 'Analyze vars.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'same',
    'lhs' => 'sin(x)^2 + cos(x)^2',
    'rhs' => '1',
])['format'], ExactExpressionAlgebra::FORMAT, 'Analyze same format.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'same',
    'lhs' => 'sin(x)^2 + cos(x)^2',
    'rhs' => '1',
])['result'], true, 'Analyze same result.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'exact',
    'expr' => 'x^2 + 1/2',
    'assignment' => ['x' => '3'],
])['result'], '19/2', 'Analyze exact substitution.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'float',
    'expr' => 'x^2',
    'assignment' => ['x' => 2.5],
])['result'], 6.25, 'Analyze float substitution.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'rational_form',
    'expr' => '1/2 + 1/3',
])['result'], '5/6', 'Analyze rational_form.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'normalize',
    'expr' => '2х²',
])['result'], '2x^2', 'Analyze normalize.');
formalSame(ExactExpressionAlgebra::analyze([
    'operation' => 'show',
    'expr' => 'x/2 + x/2',
])['result'], 'x', 'Analyze show.');
$invalidAlgebra = [
    ['operation' => 'unknown'],
    ['extra' => 1],
    ['operation' => 'parse', 'expr' => 1],
    ['operation' => 'exact', 'expr' => 'x', 'assignment' => 'bad'],
    ['operation' => 'exact', 'expr' => 'x', 'assignment' => ['x' => 1.5]],
    ['operation' => 'float', 'expr' => 'x', 'assignment' => ['x' => '2']],
    ['operation' => 'rational', 'value' => 0.5],
    ['operation' => 'rational_op', 'op' => '**', 'a' => '1', 'b' => '2'],
    ['operation' => 'rational_op', 'op' => '^', 'a' => '2', 'b' => '1/2'],
    ['operation' => 'rational_compare', 'a' => '1'],
];
$invalidAlgebraCount = 0;
foreach ($invalidAlgebra as $badInput) {
    try {
        ExactExpressionAlgebra::analyze($badInput);
    } catch (InvalidArgumentException) {
        $invalidAlgebraCount++;
    }
}
formalSame($invalidAlgebraCount, count($invalidAlgebra), 'Analyze symbolic algebra invalid input count.');

// ── Propositional logic ─────────────────────────────────────────────────────
$tautology = PropositionalLogicSolver::table('A | !A');
formalSame($tautology['vars'], ['A'], 'Tautology variables.');
formalSame($tautology['class'], 'tautology', 'Excluded middle is tautology.');
formalSame($tautology['rows'], [[true, true], [false, true]], 'Tautology rows.');
formalSame(PropositionalLogicSolver::table('A & !A')['class'], 'contradiction', 'Contradiction class.');
formalSame(PropositionalLogicSolver::table('A & B')['class'], 'satisfiable', 'Satisfiable class.');
formalSame(PropositionalLogicSolver::table('A & B')['rows'], [
    [true, true, true],
    [true, false, false],
    [false, true, false],
    [false, false, false],
], 'Truth table row order.');
formalSame(PropositionalLogicSolver::table('¬A ∨ A')['class'], 'tautology', 'Unicode negation/disjunction.');
formalSame(PropositionalLogicSolver::table('A → A')['class'], 'tautology', 'Unicode implication.');
formalSame(PropositionalLogicSolver::table('A ↔ A')['class'], 'tautology', 'Unicode equivalence.');
formalSame(PropositionalLogicSolver::value(PropositionalLogicSolver::parse('A -> B'), ['A' => true, 'B' => false]), false, 'Implication value.');
formalSame(PropositionalLogicSolver::value(PropositionalLogicSolver::parse('A <-> B'), ['A' => true, 'B' => false]), false, 'Equivalence value.');
formalSame(PropositionalLogicSolver::value(PropositionalLogicSolver::parse('A & B'), ['A' => true, 'B' => true]), true, 'Conjunction value.');
formalSame(PropositionalLogicSolver::value(PropositionalLogicSolver::parse('A | B'), ['A' => false, 'B' => true]), true, 'Disjunction value.');
formalSame(PropositionalLogicSolver::vars(
    PropositionalLogicSolver::parse('A & B'),
    PropositionalLogicSolver::parse('C | A')
), ['A', 'B', 'C'], 'Combined variable list.');
$entailsYes = PropositionalLogicSolver::entails(['A', 'A -> B'], 'B');
formalSame($entailsYes['follows'], true, 'Modus ponens follows.');
formalSame($entailsYes['counter'], null, 'No countermodel for modus ponens.');
formalSame($entailsYes['rows'], 4, 'All rows checked when entailment holds.');
$entailsNo = PropositionalLogicSolver::entails(['B', 'A -> B'], 'A');
formalSame($entailsNo['follows'], false, 'Affirming consequent does not follow.');
formalSame($entailsNo['counter'], ['A' => false, 'B' => true], 'Countermodel is reported.');
formalSame($entailsNo['rows'], 3, 'Rows checked until first countermodel.');
formalThrows(
    static fn() => PropositionalLogicSolver::table(implode('|', range('A', 'M'))),
    'More than 12 variables must be rejected.'
);
formalThrows(static fn() => PropositionalLogicSolver::parse(''), 'Empty formula must be rejected.');
formalThrows(static fn() => PropositionalLogicSolver::parse('A + B'), 'Unsupported formula alphabet must be rejected.');
formalThrows(static fn() => PropositionalLogicSolver::parse('A)'), 'Trailing formula token must be rejected.');
formalThrows(static fn() => PropositionalLogicSolver::parse('(A'), 'Unclosed formula parenthesis must be rejected.');
formalThrows(static fn() => PropositionalLogicSolver::parse('!'), 'Dangling negation must be rejected.');
formalThrows(static fn() => PropositionalLogicSolver::parse('&'), 'Unexpected connective must be rejected.');

formalSame(PropositionalLogicSolver::analyze([
    'operation' => 'parse',
    'expr' => '!A',
])['result'], ['!', ['v', 'A']], 'Analyze parse tree.');
formalSame(PropositionalLogicSolver::analyze([
    'operation' => 'value',
    'formula' => 'A & B',
    'assignment' => ['A' => true, 'B' => false],
])['result'], false, 'Analyze formula alias value.');
formalSame(PropositionalLogicSolver::analyze([
    'operation' => 'vars',
    'formulas' => ['A & B', 'C'],
])['result'], ['A', 'B', 'C'], 'Analyze vars.');
formalSame(PropositionalLogicSolver::analyze([
    'operation' => 'table',
    'expr' => 'A | !A',
])['result']['class'], 'tautology', 'Analyze table.');
formalSame(PropositionalLogicSolver::analyze([
    'operation' => 'entails',
    'premises' => ['A', 'A -> B'],
    'conclusion' => 'B',
])['result']['follows'], true, 'Analyze entails.');
$invalidLogic = [
    ['operation' => 'unknown'],
    ['extra' => 1],
    ['operation' => 'parse', 'expr' => 1],
    ['operation' => 'value', 'expr' => 'A', 'assignment' => ['A' => 1]],
    ['operation' => 'vars', 'formulas' => []],
    ['operation' => 'vars', 'formulas' => ['A', 1]],
    ['operation' => 'entails', 'premises' => 'A', 'conclusion' => 'A'],
    ['operation' => 'entails', 'premises' => ['A', 1], 'conclusion' => 'A'],
    ['operation' => 'entails', 'premises' => ['A'], 'conclusion' => 1],
];
$invalidLogicCount = 0;
foreach ($invalidLogic as $badInput) {
    try {
        PropositionalLogicSolver::analyze($badInput);
    } catch (InvalidArgumentException) {
        $invalidLogicCount++;
    }
}
formalSame($invalidLogicCount, count($invalidLogic), 'Analyze propositional logic invalid input count.');

// ── Exact linear algebra ────────────────────────────────────────────────────
$q = static fn(string|int $value): array => GmpRational::parseValue($value);
$m = static fn(array $rows): array => array_map(
    static fn(array $row): array => array_map(static fn($value): array => $q($value), $row),
    $rows
);
$v = static fn(array $values): array => array_map(static fn($value): array => $q($value), $values);

formalSame(GmpRational::text(ExactLinearAlgebraSolver::det($m([[1, 2], [3, 4]]))), '-2', '2x2 determinant.');
formalSame(GmpRational::text(ExactLinearAlgebraSolver::det($m([['2', '1/2'], ['1/3', '3/4']]))), '4/3', 'Rational determinant.');
formalSame(GmpRational::text(ExactLinearAlgebraSolver::det($m([[1, 2], [2, 4]]))), '0', 'Singular determinant.');
formalThrows(static fn() => ExactLinearAlgebraSolver::det($m([[1, 2]])), 'Non-square determinant must throw.');
formalSame(
    ExactLinearAlgebraSolver::text(ExactLinearAlgebraSolver::mul($m([[1, 2], [3, 4]]), $m([[0, 1], [1, 0]]))),
    '[[2, 1], [4, 3]]',
    'Matrix product.'
);
formalSame(
    ExactLinearAlgebraSolver::text(ExactLinearAlgebraSolver::add($m([[1, 2], [3, 4]]), $m([[4, 3], [2, 1]]))),
    '[[5, 5], [5, 5]]',
    'Matrix sum.'
);
formalSame(
    ExactLinearAlgebraSolver::text(ExactLinearAlgebraSolver::add($m([[5, 4], [3, 2]]), $m([[1, 2], [3, 4]]), -1)),
    '[[4, 2], [0, -2]]',
    'Matrix subtraction.'
);
formalSame(
    ExactLinearAlgebraSolver::text(ExactLinearAlgebraSolver::transpose($m([[1, 2, 3], [4, 5, 6]]))),
    '[[1, 4], [2, 5], [3, 6]]',
    'Matrix transpose.'
);
formalThrows(static fn() => ExactLinearAlgebraSolver::mul($m([[1, 2]]), $m([[1, 2]])), 'Mismatched product sizes throw.');
formalThrows(static fn() => ExactLinearAlgebraSolver::add($m([[1, 2]]), $m([[1], [2]])), 'Mismatched sum sizes throw.');
formalSame(ExactLinearAlgebraSolver::rank($m([[1, 2], [2, 4]])), 1, 'Rank of dependent matrix.');
formalSame(ExactLinearAlgebraSolver::rank($m([[1, 2], [3, 4], [5, 6]])), 2, 'Rank of 3x2 matrix.');
formalSame(ExactLinearAlgebraSolver::inverse($m([[1, 2], [2, 4]])), null, 'Singular inverse is null.');
formalSame(
    ExactLinearAlgebraSolver::text(ExactLinearAlgebraSolver::inverse($m([[1, 2], [3, 4]]))),
    '[[-2, 1], [3/2, -1/2]]',
    'Gauss-Jordan inverse.'
);
formalSame(GmpRational::text(ExactLinearAlgebraSolver::dot($v([1, 2, 3]), $v([4, 5, 6]))), '32', 'Vector dot product.');
formalSame(
    ExactLinearAlgebraSolver::text(ExactLinearAlgebraSolver::cross($v([1, 0, 0]), $v([0, 1, 0]))),
    '[0, 0, 1]',
    'Vector cross product.'
);
formalThrows(static fn() => ExactLinearAlgebraSolver::dot($v([1, 2]), $v([1])), 'Dot mismatched sizes throw.');
formalThrows(static fn() => ExactLinearAlgebraSolver::cross($v([1, 2]), $v([1, 2, 3])), 'Cross mismatched sizes throw.');
formalSame(ExactLinearAlgebraSolver::text($v([1, 2])), '[1, 2]', 'Vector text.');

formalSame(ExactLinearAlgebraSolver::analyze([
    'operation' => 'det',
    'a' => [[1, 2], [3, 4]],
])['result'], '-2', 'Analyze determinant.');
formalSame(ExactLinearAlgebraSolver::analyze([
    'operation' => 'mul',
    'a' => [[1, 2], [3, 4]],
    'b' => [[0, 1], [1, 0]],
])['result'], '[[2, 1], [4, 3]]', 'Analyze matrix product.');
formalSame(ExactLinearAlgebraSolver::analyze([
    'operation' => 'add',
    'a' => [[1, 2], [3, 4]],
    'b' => [[1, 2], [3, 4]],
    'sign' => -1,
])['result'], '[[0, 0], [0, 0]]', 'Analyze matrix subtraction.');
formalSame(ExactLinearAlgebraSolver::analyze([
    'operation' => 'inverse',
    'a' => [[1, 2], [2, 4]],
])['result'], null, 'Analyze singular inverse.');
formalSame(ExactLinearAlgebraSolver::analyze([
    'operation' => 'rank',
    'a' => [[1, 2], [2, 4]],
])['result'], 1, 'Analyze rank.');
formalSame(ExactLinearAlgebraSolver::analyze([
    'operation' => 'dot',
    'a' => [1, 2, 3],
    'b' => [4, 5, 6],
])['result'], '32', 'Analyze dot.');
formalSame(ExactLinearAlgebraSolver::analyze([
    'operation' => 'cross',
    'a' => [1, 0, 0],
    'b' => [0, 1, 0],
])['result'], '[0, 0, 1]', 'Analyze cross.');
formalSame(ExactLinearAlgebraSolver::analyze([
    'operation' => 'text',
    'a' => [1, 2],
])['result'], '[1, 2]', 'Analyze text vector.');
formalSame(ExactLinearAlgebraSolver::analyze([
    'operation' => 'transpose',
    'a' => [[1, 2, 3], [4, 5, 6]],
])['result'], '[[1, 4], [2, 5], [3, 6]]', 'Analyze transpose.');
$invalidLinear = [
    ['operation' => 'unknown'],
    ['extra' => 1],
    ['operation' => 'det', 'a' => 'bad'],
    ['operation' => 'det', 'a' => []],
    ['operation' => 'det', 'a' => [1, 2]],
    ['operation' => 'dot', 'a' => [], 'b' => [1]],
    ['operation' => 'dot', 'a' => [0.5], 'b' => [1]],
    ['operation' => 'dot', 'a' => [1], 'b' => [1, 2]],
    ['operation' => 'add', 'a' => [[1]], 'b' => [[1]], 'sign' => 0],
    ['operation' => 'det', 'a' => [[1, 2]]],
];
$invalidLinearCount = 0;
foreach ($invalidLinear as $badInput) {
    try {
        ExactLinearAlgebraSolver::analyze($badInput);
    } catch (InvalidArgumentException) {
        $invalidLinearCount++;
    }
}
formalSame($invalidLinearCount, count($invalidLinear), 'Analyze exact linear algebra invalid input count.');

// ── Formal claim verification: proved / refuted / open ─────────────────────
$solver = new FormalConjectureSolver();

$identity = $solver->check(['kind' => 'identity', 'lhs' => '(a+b)^2', 'rhs' => 'a^2 + 2ab + b^2']);
formalSame($identity['verdict'], 'proved', 'Square identity proved.');
formalSame($identity['method'], 'normal_form', 'Square identity method.');
formalSame($identity['steps'][0][0], 'normal', 'Identity records normal forms.');
formalSame($identity['counter'], null, 'Proved identity has no counterexample.');

$wrongIdentity = $solver->check(['kind' => 'identity', 'lhs' => '(a+b)^2', 'rhs' => 'a^2 + b^2']);
formalSame($wrongIdentity['verdict'], 'refuted', 'Wrong identity refuted.');
formalSame($wrongIdentity['method'], 'exact_point', 'Wrong polynomial identity refuted by exact point.');
formalSame($wrongIdentity['counter'], [
    'values' => ['a' => '1', 'b' => '1/2'],
    'left' => '9/4',
    'right' => '5/4',
], 'Wrong identity counterexample exact values.');

$trigIdentity = $solver->check(['kind' => 'identity', 'lhs' => 'sin(x)^2 + cos(x)^2', 'rhs' => '1']);
formalSame($trigIdentity['verdict'], 'proved', 'Pythagorean trig identity proved.');
formalSame($trigIdentity['method'], 'normal_form', 'Trig identity method.');
$doubleAngle = $solver->check(['kind' => 'identity', 'lhs' => 'sin(2x)', 'rhs' => '2sin(x)cos(x)']);
formalSame($doubleAngle['verdict'], 'proved', 'Double-angle identity proved.');
$numbersFalse = $solver->check(['kind' => 'identity', 'lhs' => '2 + 2', 'rhs' => '5']);
formalSame($numbersFalse['verdict'], 'refuted', 'Numeric falsehood refuted.');
formalSame($numbersFalse['method'], 'numbers', 'Numeric refutation method.');
formalSame($numbersFalse['counter']['left'], '4', 'Numeric counter left value.');
formalSame($numbersFalse['counter']['right'], '5', 'Numeric counter right value.');
$decimalOne = $solver->check(['kind' => 'identity', 'lhs' => '0.25+0.75', 'rhs' => '1']);
formalSame($decimalOne['verdict'], 'proved', 'Decimal sum identity proved.');
$decimalTwo = $solver->check(['kind' => 'identity', 'lhs' => '0.017*1000', 'rhs' => '17']);
formalSame($decimalTwo['verdict'], 'proved', 'Leading-zero decimal scaling proved.');
$decimalThree = $solver->check(['kind' => 'identity', 'lhs' => '0.08*100', 'rhs' => '8']);
formalSame($decimalThree['verdict'], 'proved', 'Leading-zero hundred scaling proved.');

$sumOne = $solver->check([
    'kind' => 'sum', 'term' => 'k', 'var' => 'k', 'upper' => 'n',
    'closed' => 'n*(n+1)/2', 'from' => 1,
]);
formalSame($sumOne['verdict'], 'proved', 'Arithmetic progression sum proved.');
formalSame($sumOne['method'], 'induction', 'Sum proved by induction.');
formalSame($sumOne['steps'][0], ['base', 1, '1', '1'], 'Induction base step.');
formalSame($sumOne['steps'][1][0], 'step', 'Induction step recorded.');
$sumSquares = $solver->check([
    'kind' => 'sum', 'term' => 'k^2', 'var' => 'k', 'upper' => 'n',
    'closed' => 'n*(n+1)*(2*n+1)/6', 'from' => 1,
]);
formalSame($sumSquares['verdict'], 'proved', 'Sum of squares proved.');
$sumBadBase = $solver->check([
    'kind' => 'sum', 'term' => 'k', 'var' => 'k', 'upper' => 'n',
    'closed' => 'n*(n+2)/2', 'from' => 1,
]);
formalSame($sumBadBase['verdict'], 'refuted', 'Wrong sum formula refuted at base.');
formalSame($sumBadBase['method'], 'induction_base', 'Wrong base method.');
formalSame($sumBadBase['counter']['left'], '1', 'Wrong base left.');
formalSame($sumBadBase['counter']['right'], '3/2', 'Wrong base right.');

$evenSum = $solver->check([
    'kind' => 'forall', 'vars' => ['n'], 'expr' => 'n^2+n',
    'pred' => 'even', 'domain' => 'nat',
]);
formalSame($evenSum['verdict'], 'proved', 'Even parity proved by residues.');
formalSame($evenSum['method'], 'residues', 'Parity method.');
formalSame($evenSum['steps'], [['residues', 2, 2, 2]], 'Parity residues step.');
$divSix = $solver->check([
    'kind' => 'forall', 'vars' => ['n'], 'expr' => 'n^3 - n',
    'pred' => 'div:6', 'domain' => 'nat',
]);
formalSame($divSix['verdict'], 'proved', 'Divisibility by 6 proved by residues.');
formalSame($divSix['method'], 'residues', 'Divisibility method.');
$oddProduct = $solver->check([
    'kind' => 'forall', 'vars' => ['n', 'm'], 'expr' => '(2n+1)*(2m+1)',
    'pred' => 'odd', 'domain' => 'nat',
]);
formalSame($oddProduct['verdict'], 'proved', 'Product of odd numbers is odd.');
$oddLinear = $solver->check([
    'kind' => 'forall', 'vars' => ['n'], 'expr' => '6n+1',
    'pred' => 'odd', 'domain' => 'nat',
]);
formalSame($oddLinear['verdict'], 'proved', '6n+1 is odd for naturals.');
$prime41 = $solver->check([
    'kind' => 'forall', 'vars' => ['n'], 'expr' => 'n^2+n+41',
    'pred' => 'prime', 'domain' => 'nat',
]);
formalSame($prime41['verdict'], 'refuted', 'Polynomial prime claim refuted at n=40.');
formalSame($prime41['method'], 'search', 'Prime claim search method.');
formalSame($prime41['counter']['values'], ['n' => '40'], 'Prime counter value.');
formalSame($prime41['counter']['left'], '1681', 'Prime counter expression value.');
formalSame($prime41['counter']['factors'], '41·41', 'Prime counter factorisation.');
$primePower = $solver->check([
    'kind' => 'forall', 'vars' => ['n'], 'expr' => '2^n+1',
    'pred' => 'prime', 'domain' => 'nat',
]);
formalSame($primePower['verdict'], 'refuted', '2^n+1 prime claim refuted.');
formalSame($primePower['counter']['values'], ['n' => '3'], '2^n+1 counter value.');
formalSame($primePower['counter']['left'], '9', '2^n+1 counter expression value.');

$primeForall = $solver->check(['kind' => 'prime_forall', 'pred' => 'prime', 'min' => 1]);
formalSame($primeForall['verdict'], 'proved', 'Every prime is prime.');
formalSame($primeForall['method'], 'numbers', 'Prime forall numeric method.');
$primeOdd = $solver->check(['kind' => 'prime_forall', 'pred' => 'odd', 'min' => 2]);
formalSame($primeOdd['verdict'], 'proved', 'Every prime p > 2 is odd.');
formalSame($primeOdd['method'], 'residues', 'Prime odd residues method.');
$primeOddLow = $solver->check(['kind' => 'prime_forall', 'pred' => 'odd', 'min' => 1]);
formalSame($primeOddLow['verdict'], 'refuted', 'Prime 2 refutes odd when lower bound includes 2.');
formalSame($primeOddLow['counter']['values']['p'], '2', 'Prime odd counter is 2.');
$primeEven = $solver->check(['kind' => 'prime_forall', 'pred' => 'even', 'min' => 1]);
formalSame($primeEven['verdict'], 'refuted', 'Prime even claim refuted at 2.');

$squareIneq = $solver->check([
    'kind' => 'ineq', 'lhs' => 'a^2 + b^2', 'op' => '>=', 'rhs' => '2ab', 'domain' => 'real',
]);
formalSame($squareIneq['verdict'], 'proved', 'Complete square inequality proved.');
formalSame($squareIneq['method'], 'square', 'Complete square method.');
formalSame($squareIneq['steps'], [['square', '(a-b)^2']], 'Complete square step.');
$quadIneq = $solver->check([
    'kind' => 'ineq', 'lhs' => 'a^2+b^2', 'op' => '>=', 'rhs' => 'a*b', 'domain' => 'real',
]);
formalSame($quadIneq['verdict'], 'proved', 'Quadratic form inequality proved.');
formalSame($quadIneq['method'], 'discriminant', 'Quadratic form discriminant method.');
$quadIneqTwo = $solver->check([
    'kind' => 'ineq', 'lhs' => 'a^2 + 1', 'op' => '>', 'rhs' => '0', 'domain' => 'real',
]);
formalSame($quadIneqTwo['verdict'], 'proved', 'Positive quadratic trinomial proved.');
formalSame($quadIneqTwo['method'], 'discriminant', 'Positive trinomial method.');
$quadZero = $solver->check([
    'kind' => 'ineq', 'lhs' => 'a^2', 'op' => '>=', 'rhs' => '0', 'domain' => 'real',
]);
formalSame($quadZero['verdict'], 'proved', 'Zero discriminant non-strict inequality proved.');
$natIneq = $solver->check([
    'kind' => 'ineq', 'lhs' => 'k*(k+1)', 'op' => '>', 'rhs' => 'k^2', 'domain' => 'nat',
]);
formalSame($natIneq['verdict'], 'proved', 'Natural nonnegative coefficients inequality proved.');
formalSame($natIneq['method'], 'nonneg_coeffs', 'Nonnegative coefficients method.');
$falseIneq = $solver->check([
    'kind' => 'ineq', 'lhs' => 'a^2', 'op' => '<', 'rhs' => '0', 'domain' => 'real',
]);
formalSame($falseIneq['verdict'], 'refuted', 'Square less than zero refuted.');
formalSame($falseIneq['method'], 'exact_point', 'False inequality exact point method.');
$numbersTrue = $solver->check(['kind' => 'ineq', 'lhs' => '2', 'op' => '<', 'rhs' => '3']);
formalSame($numbersTrue['verdict'], 'proved', 'Constant true inequality proved.');
formalSame($numbersTrue['method'], 'numbers', 'Constant inequality method.');
$numbersFalse = $solver->check(['kind' => 'ineq', 'lhs' => '5', 'op' => '<', 'rhs' => '3']);
formalSame($numbersFalse['verdict'], 'refuted', 'Constant false inequality refuted.');
formalSame($numbersFalse['method'], 'numbers', 'Constant false inequality method.');

// Unparsed is open, never refuted.
foreach ([
    ['kind' => 'identity', 'lhs' => 'sum(k^2 from 1 to n)', 'rhs' => 'n*(n+1)*(2*n+1)/6'],
    ['kind' => 'identity', 'lhs' => 'n^2-n+41', 'rhs' => 'prime'],
    ['kind' => 'forall', 'vars' => ['n'], 'expr' => 'n^2+1', 'pred' => 'not div:n', 'domain' => 'nat'],
    ['kind' => 'forall', 'vars' => ['n'], 'expr' => 'k*(k+1)', 'pred' => 'even', 'domain' => 'nat'],
] as $openClaim) {
    $openResult = $solver->check($openClaim);
    formalSame($openResult['verdict'], 'open', 'Unparsed claim must remain open: ' . json_encode($openClaim));
    formalSame($openResult['method'], 'unparsed', 'Unparsed method recorded.');
}
formalSame($solver->check(['kind' => 'unknown']), [
    'verdict' => 'open',
    'method' => 'unknown_kind',
    'steps' => [],
    'counter' => null,
], 'Unknown claim kind is open.');
formalSame($solver->check(['kind' => 'identity', 'lhs' => '1/0', 'rhs' => '0']), [
    'verdict' => 'open',
    'method' => 'division_by_zero',
    'steps' => [],
    'counter' => null,
], 'Division by zero claim is open.');
formalSame($solver->check([
    'kind' => 'forall', 'vars' => ['n'], 'expr' => 'n^2+1', 'pred' => 'not div:n', 'domain' => 'nat',
])['verdict'], 'open', 'Unknown predicate stays open.');
formalSame($solver->check([
    'kind' => 'prime_forall', 'pred' => 'not-a-predicate', 'min' => 1,
])['verdict'], 'open', 'Unknown prime predicate stays open.');

formalSame(FormalConjectureSolver::primes(gmp_init(360, 10)), ['2', '2', '2', '3', '3', '5'], 'Prime factorisation of 360.');
formalSame(FormalConjectureSolver::primes(gmp_init(-360, 10)), ['2', '2', '2', '3', '3', '5'], 'Prime factorisation uses absolute value.');
formalSame(FormalConjectureSolver::primes(gmp_init(97, 10)), ['97'], 'Prime factorisation of 97.');
formalSame(FormalConjectureSolver::primes(gmp_init(1, 10)), [], 'Prime factorisation of 1 is empty.');
formalSame(FormalConjectureSolver::analyze([
    'operation' => 'primes',
    'n' => '360',
])['result'], ['2', '2', '2', '3', '3', '5'], 'Analyze prime factorisation.');
formalSame(FormalConjectureSolver::analyze([
    'operation' => 'check',
    'claim' => ['kind' => 'sum', 'term' => 'k', 'var' => 'k', 'upper' => 'n', 'closed' => 'n*(n+1)/2', 'from' => 1],
])['result']['verdict'], 'proved', 'Analyze conjecture check.');
formalThrows(static fn() => FormalConjectureSolver::analyze(['operation' => 'unknown']), 'Analyze unknown conjecture operation throws.');
formalThrows(static fn() => FormalConjectureSolver::analyze(['operation' => 'check', 'claim' => 'x']), 'Analyze non-array claim throws.');
formalThrows(static fn() => FormalConjectureSolver::analyze(['operation' => 'primes', 'n' => 'abc']), 'Analyze invalid primes n throws.');
formalThrows(static fn() => FormalConjectureSolver::analyze(['operation' => 'primes', 'n' => 1.5]), 'Analyze float primes n throws.');
formalThrows(static fn() => FormalConjectureSolver::analyze(['extra' => 1]), 'Analyze unknown field throws.');

// ── Runtime registration and cycle ─────────────────────────────────────────
$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'cerebellum.propositional_logic',
    'cerebellum.symbolic_algebra',
    'cerebellum.exact_linear_algebra',
    'cerebellum.formal_conjecture',
] as $procedureId) {
    formalCheck(in_array($procedureId, $ids, true), 'Formal mathematics procedure must be registered: ' . $procedureId);
}
formalSame(count($ids), 91, 'Catalog must contain 91 procedures.');

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'formal-mathematics-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run formal mathematics procedures through one runtime'],
    'procedures' => [
        [
            'procedure_id' => 'cerebellum.propositional_logic',
            'input' => ['operation' => 'table', 'expr' => 'A | !A'],
        ],
        [
            'procedure_id' => 'cerebellum.symbolic_algebra',
            'input' => ['operation' => 'same', 'lhs' => 'sin(x)^2 + cos(x)^2', 'rhs' => '1'],
        ],
        [
            'procedure_id' => 'cerebellum.exact_linear_algebra',
            'input' => ['operation' => 'det', 'a' => [[1, 2], [3, 4]]],
        ],
        [
            'procedure_id' => 'cerebellum.formal_conjecture',
            'input' => [
                'operation' => 'check',
                'claim' => ['kind' => 'identity', 'lhs' => '(a+b)^2', 'rhs' => 'a^2 + 2ab + b^2'],
            ],
        ],
    ],
]);
formalSame(count($cycle['procedures']), 4, 'Runtime cycle reports all four formal mathematics calls.');
foreach ($cycle['procedures'] as $report) {
    formalSame($report['status'], 'COMPLETED', 'Formal mathematics procedure must complete: ' . $report['procedure_id']);
}
$logicPayload = $cycle['procedures'][0]['output']['propositional_logic'] ?? null;
formalCheck(is_array($logicPayload) && $logicPayload['sql_used'] === false && $logicPayload['input_mutated'] === false, 'Runtime logic payload purity flags.');
formalSame($logicPayload['result']['class'], 'tautology', 'Runtime logic result.');
$algebraPayload = $cycle['procedures'][1]['output']['symbolic_algebra'] ?? null;
formalCheck(is_array($algebraPayload) && $algebraPayload['sql_used'] === false && $algebraPayload['input_mutated'] === false, 'Runtime algebra payload purity flags.');
formalSame($algebraPayload['result'], true, 'Runtime algebra result.');
$linearPayload = $cycle['procedures'][2]['output']['exact_linear_algebra'] ?? null;
formalCheck(is_array($linearPayload) && $linearPayload['sql_used'] === false && $linearPayload['input_mutated'] === false, 'Runtime linear payload purity flags.');
formalSame($linearPayload['result'], '-2', 'Runtime linear result.');
$conjecturePayload = $cycle['procedures'][3]['output']['formal_conjecture'] ?? null;
formalCheck(is_array($conjecturePayload) && $conjecturePayload['sql_used'] === false && $conjecturePayload['input_mutated'] === false, 'Runtime conjecture payload purity flags.');
formalSame($conjecturePayload['result']['verdict'], 'proved', 'Runtime conjecture result.');
formalSame($cycle['automatic_fact_promotion'], false, 'Cycle must preserve non-promotion.');
formalSame($cycle['external_action_authorized'], false, 'Cycle must preserve no external action.');
formalSame($cycle['memory_commit_totals']['proposals_total'], 0, 'Pure formal procedures must not fabricate memory proposals.');

echo "PASS: formal mathematics capability fixtures.\n";
