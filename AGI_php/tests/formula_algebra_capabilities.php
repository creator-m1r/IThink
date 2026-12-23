<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\FormulaAlgebra;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function formulaCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function formulaEqual(mixed $actual, mixed $expected): bool
{
    if ((is_int($actual) || is_float($actual)) && (is_int($expected) || is_float($expected))) {
        return abs((float) $actual - (float) $expected) < 1e-9;
    }
    if (is_array($actual) && is_array($expected)) {
        if (array_keys($actual) !== array_keys($expected)) {
            return false;
        }
        foreach ($actual as $key => $value) {
            if (!formulaEqual($value, $expected[$key])) {
                return false;
            }
        }
        return true;
    }
    return $actual === $expected;
}

function formulaSame(mixed $actual, mixed $expected, string $message): void
{
    if (!formulaEqual($actual, $expected)) {
        throw new RuntimeException(
            $message . ': got ' . var_export($actual, true) . ', expected ' . var_export($expected, true)
        );
    }
}

function formulaClose(float $actual, float $expected, float $tolerance, string $message): void
{
    if (abs($actual - $expected) > $tolerance) {
        throw new RuntimeException($message . ': got ' . $actual . ', expected ' . $expected);
    }
}

/**
 * @param callable():mixed $callable
 */
function formulaThrows(callable $callable, string $message, ?string $needle = null): void
{
    try {
        $callable();
    } catch (InvalidArgumentException $error) {
        if ($needle !== null && !str_contains($error->getMessage(), $needle)) {
            throw new RuntimeException(
                $message . ': unexpected message ' . $error->getMessage() . ', expected it to contain ' . $needle
            );
        }
        return;
    }
    throw new RuntimeException($message . ': expected InvalidArgumentException.');
}

// ── Parsing ─────────────────────────────────────────────────────────────────
$swap = ['o', '/', ['s', 's'], ['s', 't']];
formulaSame(FormulaAlgebra::parse('s / t'), $swap, 'Simple division parse.');
formulaSame(FormulaAlgebra::parse('s/t'), $swap, 'Division parse without spaces.');
formulaSame(FormulaAlgebra::parse('1,5*x'), ['o', '*', ['n', 1.5], ['s', 'x']], 'Comma decimal parse.');
formulaSame(FormulaAlgebra::parse('1.5*x'), ['o', '*', ['n', 1.5], ['s', 'x']], 'Dot decimal parse.');
formulaSame(FormulaAlgebra::parse('-x'), ['m', ['s', 'x']], 'Unary minus parse.');
formulaSame(FormulaAlgebra::parse('--x'), ['m', ['m', ['s', 'x']]], 'Nested unary minus parse.');
formulaSame(
    FormulaAlgebra::parse('2·x² − 3×y³'),
    [
        'o', '-',
        ['o', '*', ['n', 2.0], ['o', '^', ['s', 'x'], ['n', 2.0]]],
        ['o', '*', ['n', 3.0], ['o', '^', ['s', 'y'], ['n', 3.0]]],
    ],
    'Unicode operators and superscripts normalise.'
);
formulaSame(
    FormulaAlgebra::parse('x^2^3'),
    ['o', '^', ['s', 'x'], ['o', '^', ['n', 2.0], ['n', 3.0]]],
    'Power is right-associative.'
);
formulaSame(
    FormulaAlgebra::parse('2*-x'),
    ['o', '*', ['n', 2.0], ['m', ['s', 'x']]],
    'Unary minus binds inside multiplication.'
);
formulaSame(
    FormulaAlgebra::parse('sqrt(x + 1)'),
    ['f', 'sqrt', ['o', '+', ['s', 'x'], ['n', 1.0]]],
    'Square root function parse.'
);
formulaSame(
    FormulaAlgebra::parse('sin(x)'),
    ['f', 'sin', ['s', 'x']],
    'Sine function parse.'
);
formulaSame(
    FormulaAlgebra::parse('abs(-3)'),
    ['f', 'abs', ['m', ['n', 3.0]]],
    'Absolute value function parse.'
);
formulaThrows(static fn() => FormulaAlgebra::parse(''), 'Empty formula parse.', 'Formula is truncated.');
formulaThrows(static fn() => FormulaAlgebra::parse('x+'), 'Trailing plus parse.', 'Formula is truncated.');
formulaThrows(static fn() => FormulaAlgebra::parse('(x+1'), 'Unclosed parenthesis parse.', 'Missing closing parenthesis.');
formulaThrows(static fn() => FormulaAlgebra::parse('sqrt(x'), 'Unclosed function parse.', 'Missing closing parenthesis.');
formulaThrows(static fn() => FormulaAlgebra::parse('x 2'), 'Trailing token parse.', 'Unparsed formula:');
formulaThrows(static fn() => FormulaAlgebra::parse('x = 1'), 'Equality is not part of the formula parser.', 'Unparsed formula:');

// ── Human-readable notation ─────────────────────────────────────────────────
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('s / t')), 's / t', 'Division display.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('2*(a+b)')), '2 · (a + b)', 'Parenthesised sum display.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('2*x')), '2x', 'Number followed by letter has no dot.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('2*pi')), '2π', 'Pi constant display.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('2*rho')), '2ρ', 'Rho constant display.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('2*x*y')), '2x · y', 'Only a single symbol is attached.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('r^2')), 'r²', 'Square superscript display.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('r^3')), 'r³', 'Cube superscript display.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('r^4')), 'r^4', 'Other powers keep caret notation.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('r^0.5')), '√r', 'Half power becomes square root.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('sqrt(S/pi)')), '√(S / π)', 'Composite square root uses parentheses.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('sqrt(S)')), '√S', 'Simple symbol square root.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('sqrt(2)')), '√2', 'Number square root.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('sin(x)')), 'sin(x)', 'Function display.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('-x')), '−x', 'Unary minus display uses typographic minus.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('-(x+1)')), '−(x + 1)', 'Unary minus wraps a sum.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('x-(y+z)')), 'x − (y + z)', 'Right subtraction operand is parenthesised.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('(x+y)+z')), 'x + y + z', 'Equal precedence on the left is not parenthesised.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('x/y/z')), 'x / y / z', 'Left-associative division display.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('x/(y/z)')), 'x / (y / z)', 'Right division operand keeps parentheses.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('1.23456789')), '1,234568', 'Display rounds to six decimals with comma.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('x^2'), ['x' => '5 см']), '(5 см)²', 'Named unit base is parenthesised before square.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('x^2'), ['x' => 's₁']), 's₁²', 'Named symbol without spaces is not parenthesised.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('2*x'), ['x' => 'a']), '2 · a', 'Named symbol keeps explicit multiplication dot.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('x + y'), ['x' => 'a', 'y' => 'b']), 'a + b', 'Both symbols can be substituted.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('x+y'), [], 1, true), '(x + y)', 'Outer and right association flags add parentheses.');
formulaSame(FormulaAlgebra::show(FormulaAlgebra::parse('x+y'), [], 0, true), 'x + y', 'Right flag alone does not add parentheses.');

// ── ASCII serialisation and evaluation ─────────────────────────────────────
formulaSame(FormulaAlgebra::ascii(FormulaAlgebra::parse('s/t')), '(s)/(t)', 'ASCII division.');
formulaSame(FormulaAlgebra::ascii(FormulaAlgebra::parse('-x')), '(0-x)', 'ASCII unary minus.');
formulaSame(FormulaAlgebra::ascii(FormulaAlgebra::parse('x^0.5')), 'sqrt(x)', 'ASCII half power uses sqrt.');
formulaSame(FormulaAlgebra::ascii(FormulaAlgebra::parse('2^0.5')), '(2)^(0.5)', 'Numeric half power keeps exponent.');
formulaSame(FormulaAlgebra::ascii(FormulaAlgebra::parse('sqrt(a^2+b^2)')), 'sqrt(((a)^(2))+((b)^(2)))', 'ASCII nested expression.');
formulaSame(FormulaAlgebra::ascii(FormulaAlgebra::parse('1.23456789')), '1.23456789', 'ASCII number keeps twelve decimal places.');
formulaSame(FormulaAlgebra::ascii(FormulaAlgebra::parse('1/0.5')), '(1)/(0.5)', 'ASCII decimal denominator.');
formulaSame(FormulaAlgebra::value(FormulaAlgebra::parse('s/t'), ['s' => 180, 't' => 72]), 2.5, 'Evaluate division.');
formulaSame(FormulaAlgebra::value(FormulaAlgebra::parse('sqrt(a^2+b^2)'), ['a' => 3, 'b' => 4]), 5.0, 'Evaluate square root.');
formulaSame(FormulaAlgebra::value(FormulaAlgebra::parse('-x'), ['x' => 3]), -3.0, 'Evaluate unary minus.');
formulaClose(FormulaAlgebra::value(FormulaAlgebra::parse('pi*r^2'), ['r' => 2]), 4 * M_PI, 1e-12, 'Evaluate pi expression.');
formulaThrows(static fn() => FormulaAlgebra::value(FormulaAlgebra::parse('x+1'), []), 'Missing variable evaluation.', 'Missing parameter');
formulaThrows(static fn() => FormulaAlgebra::value(FormulaAlgebra::parse('1/0'), []), 'Division by zero evaluation.', 'Division by zero');
formulaThrows(static fn() => FormulaAlgebra::value(FormulaAlgebra::parse('sqrt(-1)'), []), 'Square root of negative value.', 'infinite or undefined');

// ── Symbol occurrence counting ──────────────────────────────────────────────
formulaSame(FormulaAlgebra::has(FormulaAlgebra::parse('2*x + x^2'), 'x'), 2, 'Repeated symbol count.');
formulaSame(FormulaAlgebra::has(FormulaAlgebra::parse('0*x'), 'x'), 1, 'Counting ignores algebraic cancellation.');
formulaSame(FormulaAlgebra::has(FormulaAlgebra::parse('0*x'), 'y'), 0, 'Absent symbol count.');
formulaSame(FormulaAlgebra::has(FormulaAlgebra::parse('sin(x+1)'), 'x'), 1, 'Symbol inside function count.');
formulaSame(FormulaAlgebra::has(FormulaAlgebra::parse('-x'), 'x'), 1, 'Symbol under unary minus count.');

// ── Isolation: documented source scenarios ──────────────────────────────────
$speed = FormulaAlgebra::isolate('v', 's/t', 't');
formulaSame(FormulaAlgebra::show($speed['formula']), 's / v', 'Isolated speed formula display.');
formulaSame(array_column($speed['steps'], 'say'), [
    'меняем части равенства местами, чтобы неизвестное было слева',
    'делитель равен делимому, делённому на частное',
], 'Isolated speed step messages.');
formulaSame($speed['steps'][0]['eq'], 's / t = v', 'Swap step equality.');
formulaSame($speed['steps'][1]['eq'], 't = s / v', 'Division step equality.');
formulaCheck(str_starts_with($speed['steps'][0]['eq_ml'], '<math><mrow>'), 'Swap step has MathML equality.');
formulaSame(FormulaAlgebra::value($speed['formula'], ['s' => 180, 'v' => 72]), 2.5, 'Isolated speed value.');

$perimeter = FormulaAlgebra::isolate('P', '2*(a+b)', 'a');
formulaSame(FormulaAlgebra::show($perimeter['formula']), 'P / 2 − b', 'Isolated perimeter side display.');
formulaSame(array_column($perimeter['steps'], 'say'), [
    'меняем части равенства местами, чтобы неизвестное было слева',
    'делим обе части на 2',
    'переносим b в правую часть с обратным знаком',
], 'Isolated perimeter step messages.');
formulaSame($perimeter['steps'][1]['eq'], 'a + b = P / 2', 'Multiplication step equality.');
formulaSame($perimeter['steps'][2]['eq'], 'a = P / 2 − b', 'Addition step equality.');
formulaSame(FormulaAlgebra::value($perimeter['formula'], ['P' => 20, 'b' => 4]), 6.0, 'Isolated perimeter value.');

$circle = FormulaAlgebra::isolate('S', 'pi*r^2', 'r');
formulaSame(FormulaAlgebra::show($circle['formula']), '√(S / π)', 'Isolated circle radius display.');
formulaSame(array_column($circle['steps'], 'say'), [
    'меняем части равенства местами, чтобы неизвестное было слева',
    'делим обе части на π',
    'извлекаем квадратный корень из обеих частей (берём положительный)',
], 'Isolated circle step messages.');
formulaSame($circle['steps'][1]['eq'], 'r² = S / π', 'Circle division step equality.');
formulaSame($circle['steps'][2]['eq'], 'r = √(S / π)', 'Circle root step equality.');
formulaClose(FormulaAlgebra::value($circle['formula'], ['S' => 314.159265358979]), 10.0, 1e-9, 'Isolated circle value.');

$energy = FormulaAlgebra::isolate('E', 'm*v^2/2', 'v');
formulaSame(FormulaAlgebra::show($energy['formula']), '√(E · 2 / m)', 'Isolated kinetic energy display.');
formulaSame(array_column($energy['steps'], 'say'), [
    'меняем части равенства местами, чтобы неизвестное было слева',
    'умножаем обе части на 2',
    'делим обе части на m',
    'извлекаем квадратный корень из обеих частей (берём положительный)',
], 'Isolated energy step messages.');
formulaSame($energy['steps'][3]['eq'], 'v = √(E · 2 / m)', 'Energy root step equality.');
formulaSame(FormulaAlgebra::value($energy['formula'], ['E' => 25, 'm' => 2]), 5.0, 'Isolated energy value.');

// ── Isolation: every operator branch ────────────────────────────────────────
$negated = FormulaAlgebra::isolate('-x', '5', 'x');
formulaSame(array_column($negated['steps'], 'say'), ['умножаем обе части на −1'], 'Unary minus isolation message.');
formulaSame($negated['steps'][0]['eq'], 'x = −5', 'Unary minus isolation equality.');
formulaSame(FormulaAlgebra::show($negated['formula']), '−5', 'Unary minus isolated formula.');
formulaSame(FormulaAlgebra::value($negated['formula'], []), -5.0, 'Unary minus isolated value.');

$rooted = FormulaAlgebra::isolate('sqrt(x)', '3', 'x');
formulaSame(array_column($rooted['steps'], 'say'), ['возводим обе части в квадрат'], 'Square root isolation message.');
formulaSame($rooted['steps'][0]['eq'], 'x = 3²', 'Square root isolation equality.');
formulaSame(FormulaAlgebra::value($rooted['formula'], []), 9.0, 'Square root isolated value.');

$addedRight = FormulaAlgebra::isolate('2 + x', '5', 'x');
formulaSame(array_column($addedRight['steps'], 'say'), ['переносим 2 в правую часть с обратным знаком'], 'Unknown right addition message.');
formulaSame($addedRight['steps'][0]['eq'], 'x = 5 − 2', 'Unknown right addition equality.');
formulaSame(FormulaAlgebra::value($addedRight['formula'], []), 3.0, 'Unknown right addition value.');

$addedLeft = FormulaAlgebra::isolate('x + 2', '5', 'x');
formulaSame($addedLeft['steps'][0]['eq'], 'x = 5 − 2', 'Unknown left addition equality.');
formulaSame(FormulaAlgebra::value($addedLeft['formula'], []), 3.0, 'Unknown left addition value.');

$subLeft = FormulaAlgebra::isolate('x - 2', '5', 'x');
formulaSame(array_column($subLeft['steps'], 'say'), ['переносим 2 в правую часть с обратным знаком'], 'Unknown left subtraction message.');
formulaSame($subLeft['steps'][0]['eq'], 'x = 5 + 2', 'Unknown left subtraction equality.');
formulaSame(FormulaAlgebra::value($subLeft['formula'], []), 7.0, 'Unknown left subtraction value.');

$subRight = FormulaAlgebra::isolate('10 - x', '3', 'x');
formulaSame(array_column($subRight['steps'], 'say'), [
    'переносим неизвестное влево, а правую часть — вправо: вычитаемое равно уменьшаемому минус разность',
], 'Unknown right subtraction message.');
formulaSame($subRight['steps'][0]['eq'], 'x = 10 − 3', 'Unknown right subtraction equality.');
formulaSame(FormulaAlgebra::value($subRight['formula'], []), 7.0, 'Unknown right subtraction value.');

$mulRight = FormulaAlgebra::isolate('3*x', '12', 'x');
formulaSame(array_column($mulRight['steps'], 'say'), ['делим обе части на 3'], 'Unknown right multiplication message.');
formulaSame($mulRight['steps'][0]['eq'], 'x = 12 / 3', 'Unknown right multiplication equality.');
formulaSame(FormulaAlgebra::value($mulRight['formula'], []), 4.0, 'Unknown right multiplication value.');

$mulLeft = FormulaAlgebra::isolate('x * 3', '12', 'x');
formulaSame(array_column($mulLeft['steps'], 'say'), ['делим обе части на 3'], 'Unknown left multiplication message.');
formulaSame($mulLeft['steps'][0]['eq'], 'x = 12 / 3', 'Unknown left multiplication equality.');
formulaSame(FormulaAlgebra::value($mulLeft['formula'], []), 4.0, 'Unknown left multiplication value.');

$divLeft = FormulaAlgebra::isolate('x / 4', '3', 'x');
formulaSame(array_column($divLeft['steps'], 'say'), ['умножаем обе части на 4'], 'Unknown numerator division message.');
formulaSame($divLeft['steps'][0]['eq'], 'x = 3 · 4', 'Unknown numerator division equality.');
formulaSame(FormulaAlgebra::value($divLeft['formula'], []), 12.0, 'Unknown numerator division value.');

$divRight = FormulaAlgebra::isolate('12 / x', '3', 'x');
formulaSame(array_column($divRight['steps'], 'say'), ['делитель равен делимому, делённому на частное'], 'Unknown denominator division message.');
formulaSame($divRight['steps'][0]['eq'], 'x = 12 / 3', 'Unknown denominator division equality.');
formulaSame(FormulaAlgebra::value($divRight['formula'], []), 4.0, 'Unknown denominator division value.');

$cube = FormulaAlgebra::isolate('x^3', '8', 'x');
formulaSame(array_column($cube['steps'], 'say'), ['извлекаем корень степени 3'], 'Cube root isolation message.');
formulaSame($cube['steps'][0]['eq'], 'x = 8^0,333333', 'Cube root isolation equality.');
formulaClose(FormulaAlgebra::value($cube['formula'], []), 2.0, 1e-6, 'Cube root isolated value.');

$shifted = FormulaAlgebra::isolate('(x + 1)^2', '9', 'x');
formulaSame(array_column($shifted['steps'], 'say'), [
    'извлекаем квадратный корень из обеих частей (берём положительный)',
    'переносим 1 в правую часть с обратным знаком',
], 'Square of sum isolation messages.');
formulaSame(FormulaAlgebra::show($shifted['formula']), '√9 − 1', 'Square of sum isolated formula.');
formulaSame(FormulaAlgebra::value($shifted['formula'], []), 2.0, 'Square of sum isolated value.');

// Isolation errors and loop bound.
formulaThrows(static fn() => FormulaAlgebra::isolate('x + x', '2', 'x'), 'Repeated unknown must be rejected.', 'must occur exactly once');
formulaThrows(static fn() => FormulaAlgebra::isolate('1', '2', 'x'), 'Absent unknown must be rejected.', 'must occur exactly once');
formulaThrows(static fn() => FormulaAlgebra::isolate('sin(x)', '0', 'x'), 'Unsupported function must be rejected.', 'Cannot invert sin.');
formulaThrows(static fn() => FormulaAlgebra::isolate('2^x', '8', 'x'), 'Unknown exponent base must be rejected.', 'Unknown in the exponent requires a logarithm.');
formulaThrows(static fn() => FormulaAlgebra::isolate('x^y', '8', 'x'), 'Symbolic exponent must be rejected.', 'Unknown in the exponent requires a logarithm.');

$twentyTerms = 'x' . str_repeat(' + 1', 20);
$twenty = FormulaAlgebra::isolate($twentyTerms, '0', 'x');
formulaSame(count($twenty['steps']), 20, 'Twenty isolation steps are executed.');
formulaSame(FormulaAlgebra::show($twenty['formula']), '0 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1 − 1', 'Twenty-step isolated right side.');
$twentyOneTerms = 'x' . str_repeat(' + 1', 21);
$twentyOne = FormulaAlgebra::isolate($twentyOneTerms, '0', 'x');
formulaSame(count($twentyOne['steps']), 20, 'Isolation stops at the twenty-step bound.');
formulaCheck(FormulaAlgebra::has($twentyOne['formula'], 'x') === 0, 'Bounded isolation still returns the produced right side.');

// ── MathML ──────────────────────────────────────────────────────────────────
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('s/t')),
    '<math><mrow><mfrac><mrow><mi>s</mi></mrow><mrow><mi>t</mi></mrow></mfrac></mrow></math>',
    'Division becomes MathML fraction.'
);
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('sqrt(x+1)')),
    '<math><mrow><msqrt><mi>x</mi><mo>+</mo><mn>1</mn></msqrt></mrow></math>',
    'Square root becomes MathML msqrt.'
);
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('x^2')),
    '<math><mrow><msup><mrow><mi>x</mi></mrow><mrow><mn>2</mn></mrow></msup></mrow></math>',
    'Power becomes MathML msup.'
);
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('x^0.5')),
    '<math><mrow><msqrt><mi>x</mi></msqrt></mrow></math>',
    'Half power becomes MathML square root.'
);
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('x^2'), ['x' => '5 см']),
    '<math><mrow><msup><mrow><mo>(</mo><mn>5</mn><mspace width="0.25em"/><mtext>см</mtext><mo>)</mo></mrow><mrow><mn>2</mn></mrow></msup></mrow></math>',
    'Unit base is parenthesised in MathML power.'
);
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('2*x')),
    '<math><mrow><mn>2</mn><mo>&#8290;</mo><mi>x</mi></mrow></math>',
    'Number-symbol product uses invisible times.'
);
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('2*(x+1)')),
    '<math><mrow><mn>2</mn><mo>&#8290;</mo><mo>(</mo><mi>x</mi><mo>+</mo><mn>1</mn><mo>)</mo></mrow></math>',
    'Number-sum product keeps parentheses in MathML.'
);
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('pi*r^2')),
    '<math><mrow><mi>π</mi><mo>·</mo><msup><mrow><mi>r</mi></mrow><mrow><mn>2</mn></mrow></msup></mrow></math>',
    'Named pi and product MathML.'
);
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('x-1')),
    '<math><mrow><mi>x</mi><mo>−</mo><mn>1</mn></mrow></math>',
    'Subtraction uses Unicode minus in MathML.'
);
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('-x')),
    '<math><mrow><mo>−</mo><mi>x</mi></mrow></math>',
    'Unary minus MathML.'
);
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('-(x+1)')),
    '<math><mrow><mo>−</mo><mo>(</mo><mi>x</mi><mo>+</mo><mn>1</mn><mo>)</mo></mrow></math>',
    'Unary minus over sum MathML.'
);
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('sin(x)')),
    '<math><mrow><mi>sin</mi><mo>(</mo><mi>x</mi><mo>)</mo></mrow></math>',
    'Function MathML.'
);
formulaSame(
    FormulaAlgebra::mathml(FormulaAlgebra::parse('1.5*x')),
    '<math><mrow><mn>1,5</mn><mo>&#8290;</mo><mi>x</mi></mrow></math>',
    'MathML numbers use displayed comma decimal.'
);

// ── Tokens and equations ────────────────────────────────────────────────────
formulaSame(FormulaAlgebra::token('s₁'), '<msub><mi>s</mi><mn>1</mn></msub>', 'Subscript digit token.');
formulaSame(FormulaAlgebra::token('x₂'), '<msub><mi>x</mi><mn>2</mn></msub>', 'Subscript two token.');
formulaSame(FormulaAlgebra::token('vср'), '<msub><mi>v</mi><mn>ср</mn></msub>', 'Average subscript token.');
formulaSame(FormulaAlgebra::token('Fобщ'), '<msub><mi>F</mi><mn>общ</mn></msub>', 'Total subscript token.');
formulaSame(
    FormulaAlgebra::token('180 км'),
    '<mn>180</mn><mspace width="0.25em"/><mtext>км</mtext>',
    'Number-with-unit token.'
);
formulaSame(
    FormulaAlgebra::token('2,5 км'),
    '<mn>2,5</mn><mspace width="0.25em"/><mtext>км</mtext>',
    'Decimal number-with-unit token.'
);
formulaSame(FormulaAlgebra::token('−5'), '<mn>−5</mn>', 'Negative number token.');
formulaSame(FormulaAlgebra::token('(-5)'), '<mo>(</mo><mn>-5</mn><mo>)</mo>', 'Parenthesised negative number token.');
formulaSame(FormulaAlgebra::token('π'), '<mi>π</mi>', 'Symbol token.');
formulaSame(FormulaAlgebra::token('a<b&c'), '<mi>a&lt;b&amp;c</mi>', 'Token XML escaping.');
formulaSame(FormulaAlgebra::token('x"y'), '<mi>x&quot;y</mi>', 'Token quote escaping.');
formulaSame(
    FormulaAlgebra::equation([
        FormulaAlgebra::parse('s'),
        FormulaAlgebra::parse('t'),
        ['v', '180 км'],
    ]),
    '<math><mrow><mi>s</mi><mo>=</mo><mi>t</mi><mo>=</mo><mn>180</mn><mspace width="0.25em"/><mtext>км</mtext></mrow></math>',
    'Equation joins trees and value tokens.'
);
formulaSame(
    FormulaAlgebra::equation([
        FormulaAlgebra::parse('a'),
        ['ml', '<mn>1</mn>'],
        FormulaAlgebra::parse('b'),
    ]),
    '<math><mrow><mi>a</mi><mo>=</mo><mn>1</mn><mo>=</mo><mi>b</mi></mrow></math>',
    'Equation preserves pre-rendered MathML parts.'
);
formulaSame(
    FormulaAlgebra::equation([
        FormulaAlgebra::parse('a'),
        FormulaAlgebra::parse('b'),
    ], ['a' => 's₁']),
    '<math><mrow><msub><mi>s</mi><mn>1</mn></msub><mo>=</mo><mi>b</mi></mrow></math>',
    'Equation applies names to tree parts.'
);

// ── Degree-two polynomial recognition ───────────────────────────────────────
formulaSame(FormulaAlgebra::polynomial('x^2 - 5*x + 6', 'x'), [1.0, -5.0, 6.0], 'Quadratic coefficients.');
formulaSame(FormulaAlgebra::polynomial('2*x + 3', 'x'), [0.0, 2.0, 3.0], 'Linear coefficients.');
formulaSame(FormulaAlgebra::polynomial('7', 'x'), [0.0, 0.0, 7.0], 'Constant polynomial coefficients.');
formulaSame(FormulaAlgebra::polynomial('x^2/2 - 3', 'x'), [0.5, 0.0, -3.0], 'Fractional quadratic coefficient.');
formulaSame(FormulaAlgebra::polynomial('(x+1)*(x-1)', 'x'), [1.0, 0.0, -1.0], 'Factored quadratic recognised.');
formulaSame(FormulaAlgebra::polynomial('x^3 - x', 'x'), null, 'Cubic is not a degree-two polynomial.');
formulaSame(FormulaAlgebra::polynomial('sqrt(x)', 'x'), null, 'Non-polynomial radical returns null.');
formulaSame(FormulaAlgebra::polynomial('y + 1', 'x'), null, 'Missing variable returns null.');
formulaSame(FormulaAlgebra::polynomial('1/x', 'x'), null, 'Singular evaluation returns null.');
formulaSame(
    FormulaAlgebra::polynomial('a*x^2 + b', 'x', ['a' => 2, 'b' => 3]),
    [2.0, 0.0, 3.0],
    'Fixed parameters are substituted.'
);
formulaSame(
    FormulaAlgebra::polynomial('x', 'x', ['x' => 99]),
    [0.0, 1.0, 0.0],
    'Variable value overrides a same-named fixed parameter.'
);

// ── analyze facade ──────────────────────────────────────────────────────────
$parseInput = ['operation' => 'parse', 'expr' => 'x + 1'];
$parseInputBefore = $parseInput;
$parseReport = FormulaAlgebra::analyze($parseInput);
formulaSame($parseReport['format'], 'ithink-formula-algebra/1', 'Analyze format.');
formulaSame($parseReport['operation'], 'parse', 'Analyze operation echo.');
formulaSame($parseReport['sql_used'], false, 'Analyze SQL purity flag.');
formulaSame($parseReport['input_mutated'], false, 'Analyze mutation purity flag.');
formulaSame($parseReport['result'], ['o', '+', ['s', 'x'], ['n', 1.0]], 'Analyze parse result.');
formulaSame($parseInput, $parseInputBefore, 'Analyze must not mutate its input.');
formulaSame(
    FormulaAlgebra::analyze(['expr' => 'x'])['operation'],
    'parse',
    'Default analyze operation is parse.'
);
formulaSame(
    FormulaAlgebra::analyze([
        'operation' => 'show',
        'ast' => FormulaAlgebra::parse('x + 1'),
        'names' => ['x' => 'a'],
        'outer' => 0,
        'right_assoc' => false,
    ])['result'],
    'a + 1',
    'Analyze show with names.'
);
formulaSame(
    FormulaAlgebra::analyze([
        'operation' => 'show',
        'ast' => FormulaAlgebra::parse('x + y'),
        'outer' => 1,
        'right_assoc' => true,
    ])['result'],
    '(x + y)',
    'Analyze show outer/right flags.'
);
formulaSame(
    FormulaAlgebra::analyze([
        'operation' => 'ascii',
        'ast' => FormulaAlgebra::parse('x^2'),
    ])['result'],
    '(x)^(2)',
    'Analyze ASCII.'
);
formulaSame(
    FormulaAlgebra::analyze([
        'operation' => 'has',
        'ast' => FormulaAlgebra::parse('x*x'),
        'symbol' => 'x',
    ])['result'],
    2,
    'Analyze occurrence count.'
);
formulaSame(
    FormulaAlgebra::analyze([
        'operation' => 'value',
        'ast' => FormulaAlgebra::parse('x + 1'),
        'vars' => ['x' => 2],
    ])['result'],
    3.0,
    'Analyze value.'
);
$isolateReport = FormulaAlgebra::analyze([
    'operation' => 'isolate',
    'left' => 'v',
    'right' => 's/t',
    'unknown' => 't',
]);
formulaSame(FormulaAlgebra::show($isolateReport['result']['formula']), 's / v', 'Analyze isolate formula.');
formulaSame(
    FormulaAlgebra::analyze([
        'operation' => 'mathml',
        'ast' => FormulaAlgebra::parse('x/2'),
    ])['result'],
    '<math><mrow><mfrac><mrow><mi>x</mi></mrow><mrow><mn>2</mn></mrow></mfrac></mrow></math>',
    'Analyze MathML.'
);
formulaSame(
    FormulaAlgebra::analyze([
        'operation' => 'equation',
        'parts' => [FormulaAlgebra::parse('x'), ['v', '2']],
    ])['result'],
    '<math><mrow><mi>x</mi><mo>=</mo><mn>2</mn></mrow></math>',
    'Analyze equation.'
);
formulaSame(
    FormulaAlgebra::analyze(['operation' => 'token', 'token' => 'x₁'])['result'],
    '<msub><mi>x</mi><mn>1</mn></msub>',
    'Analyze token.'
);
formulaSame(
    FormulaAlgebra::analyze([
        'operation' => 'polynomial',
        'expr' => 'x^2 - 5*x + 6',
        'variable' => 'x',
        'fixed' => [],
    ])['result'],
    [1.0, -5.0, 6.0],
    'Analyze polynomial.'
);

// Analyze input boundary validation.
formulaThrows(static fn() => FormulaAlgebra::analyze(['extra' => 1]), 'Unknown field is rejected.', 'Unknown formula algebra field');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'unknown']), 'Unknown operation is rejected.', 'operation must be');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'parse']), 'Missing expr is rejected.', 'expr must be a string');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'parse', 'expr' => 5]), 'Non-string expr is rejected.', 'expr must be a string');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show']), 'Missing ast is rejected.', 'ast is required');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => []]), 'Empty ast is rejected.', 'formula tree list');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => ['bad']]), 'Unknown node is rejected.', 'unknown node type');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => [7]]), 'Non-string node kind is rejected.', 'node type must be a string');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => ['n', 'x']]), 'Non-numeric number node is rejected.', 'finite number');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => ['n', INF]]), 'Infinite number node is rejected.', 'finite number');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => ['s', '']]), 'Empty symbol node is rejected.', 'non-empty string');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => ['o', '%', ['n', 1], ['n', 2]]]), 'Unsupported operator is rejected.', 'supported operator');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => ['f', 'tan', ['s', 'x']]]), 'Unsupported function node is rejected.', 'supported function');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => ['m']]), 'Wrong unary arity is rejected.', 'one child');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => ['n', 1], 'names' => ['a']]), 'List-shaped names are rejected.', 'names must be a map');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => ['n', 1], 'names' => ['a' => 5]]), 'Non-string name value is rejected.', 'map non-empty symbols to strings');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => ['n', 1], 'outer' => -1]), 'Negative outer is rejected.', 'outer must be a non-negative integer');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'show', 'ast' => ['n', 1], 'right_assoc' => 'yes']), 'Non-bool right flag is rejected.', 'right_assoc must be a bool');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'has', 'ast' => ['n', 1]]), 'Missing symbol is rejected.', 'symbol must be a string');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'value', 'ast' => ['n', 1]]), 'Missing vars is rejected.', 'vars is required');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'value', 'ast' => ['s', 'x'], 'vars' => [1]]), 'List-shaped vars are rejected.', 'vars must be a map');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'value', 'ast' => ['s', 'x'], 'vars' => ['x' => '2']]), 'String numeric var is rejected.', 'finite numbers');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'value', 'ast' => ['s', 'x'], 'vars' => ['x' => INF]]), 'Infinite numeric var is rejected.', 'finite numbers');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'isolate', 'left' => 'x', 'right' => '1']), 'Missing unknown is rejected.', 'unknown must be a string');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'equation']), 'Missing parts is rejected.', 'parts must be a list');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'equation', 'parts' => 'x']), 'Non-list parts is rejected.', 'parts must be a list');
formulaSame(
    FormulaAlgebra::analyze(['operation' => 'equation', 'parts' => []])['result'],
    '<math><mrow></mrow></math>',
    'Empty equation follows the source equation method.'
);
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'equation', 'parts' => [['ml', 1]]]), 'Non-string ml part is rejected.', 'must contain a string');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'equation', 'parts' => [['v']]]), 'Malformed value part is rejected.', 'must contain a string');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'token']), 'Missing token is rejected.', 'token must be a string');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'polynomial', 'expr' => 'x']), 'Missing polynomial variable is rejected.', 'variable must be a string');
formulaThrows(static fn() => FormulaAlgebra::analyze(['operation' => 'polynomial', 'expr' => 'x', 'variable' => 'x', 'fixed' => [1]]), 'List-shaped fixed map is rejected.', 'fixed must be a map');

// ── Runtime registration and invocation ─────────────────────────────────────
$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
formulaCheck(
    in_array('cerebellum.formula_algebra', $ids, true),
    'Formula algebra procedure must be registered.'
);
formulaCheck(
    in_array('cerebellum.expression_eval', $ids, true),
    'Expression evaluator procedure must remain registered for reuse.'
);
formulaSame(count($ids), 91, 'Catalog must contain 91 procedures.');

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'formula-algebra-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Translate and isolate a formula through one runtime'],
    'procedures' => [
        [
            'procedure_id' => 'cerebellum.formula_algebra',
            'input' => [
                'operation' => 'isolate',
                'left' => 'v',
                'right' => 's/t',
                'unknown' => 't',
            ],
        ],
        [
            'procedure_id' => 'cerebellum.formula_algebra',
            'input' => [
                'operation' => 'polynomial',
                'expr' => 'x^2 - 5*x + 6',
                'variable' => 'x',
            ],
        ],
    ],
]);
formulaSame(count($cycle['procedures']), 2, 'Runtime cycle reports both formula algebra calls.');
foreach ($cycle['procedures'] as $report) {
    formulaSame($report['status'], 'COMPLETED', 'Formula algebra procedure must complete.');
}
$isolatePayload = $cycle['procedures'][0]['output']['formula_algebra'] ?? null;
formulaCheck(
    is_array($isolatePayload)
    && $isolatePayload['sql_used'] === false
    && $isolatePayload['input_mutated'] === false,
    'Runtime isolate payload purity flags.'
);
formulaSame($isolatePayload['result']['formula'], ['o', '/', ['s', 's'], ['s', 'v']], 'Runtime isolated formula tree.');
$polynomialPayload = $cycle['procedures'][1]['output']['formula_algebra'] ?? null;
formulaCheck(
    is_array($polynomialPayload)
    && $polynomialPayload['sql_used'] === false
    && $polynomialPayload['input_mutated'] === false,
    'Runtime polynomial payload purity flags.'
);
formulaSame($polynomialPayload['result'], [1.0, -5.0, 6.0], 'Runtime polynomial result.');
formulaSame($cycle['automatic_fact_promotion'], false, 'Cycle must preserve non-promotion.');
formulaSame($cycle['external_action_authorized'], false, 'Cycle must preserve no external action.');
formulaSame($cycle['memory_commit_totals']['proposals_total'], 0, 'Pure formula procedures must not fabricate memory proposals.');

echo "PASS: formula algebra capability fixtures.\n";
