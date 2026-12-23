<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\DimensionsSolver;
use IThink\AgiPhp\Brain\Cerebellum\FullDimensionsSolver;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function dimsCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function dimsEqual(mixed $actual, mixed $expected): bool
{
    if ((is_int($actual) || is_float($actual)) && (is_int($expected) || is_float($expected))) {
        return (float) $actual === (float) $expected;
    }
    if (is_array($actual) && is_array($expected)) {
        if (array_keys($actual) !== array_keys($expected)) {
            return false;
        }
        foreach ($actual as $key => $value) {
            if (!dimsEqual($value, $expected[$key])) {
                return false;
            }
        }
        return true;
    }
    return $actual === $expected;
}

function dimsSame(mixed $actual, mixed $expected, string $message): void
{
    if (!dimsEqual($actual, $expected)) {
        throw new RuntimeException($message . ': got ' . var_export($actual, true) . ', expected ' . var_export($expected, true));
    }
}

$units = [
    ['key_name' => 'Н', 'dir' => 'M1 L1 T-2'],
    ['key_name' => 'м/с', 'dir' => 'L1 T-1'],
    ['key_name' => 'Вт', 'dir' => 'M1 L2 T-3'],
    ['key_name' => 'кг/с', 'dir' => 'M1 T-1'],
    ['key_name' => 'м', 'dir' => 'L1'],
    ['key_name' => 'мм', 'dir' => 'L1'],
    ['key_name' => 'м2', 'dir' => 'L2'],
    ['key_name' => 'м3', 'dir' => 'L3'],
    ['key_name' => 'с', 'dir' => 'T1'],
    ['key_name' => 'ratio', 'dir' => ''],
    ['key_name' => 'Н·м', 'dir' => 'M1 L2 T-2'],
    ['key_name' => 'м2 с', 'dir' => 'L2 T1'],
];
$constRows = [['key_name' => '9.81', 'dir' => 'L1 T-2']];

// ── Basic dimensional analysis (source fixture sequence) ───────────────────
$dims = DimensionsSolver::fromRows($units, $constRows);
$statuses = [];
$statuses[] = $dims->check('F*v/1000', ['F' => 'Н', 'v' => 'м/с'], 'Вт')['status'];
$statuses[] = $dims->check('F/v', ['F' => 'Н', 'v' => 'м/с'], 'Вт')['status'];
$statuses[] = $dims->check('L+t', ['L' => 'м', 't' => 'с'], 'м')['status'];
$statuses[] = $dims->check('sqrt(L*L)+100', ['L' => 'мм'], 'м')['status'];
$statuses[] = $dims->check('0.3', [], 'м/с')['status'];
$statuses[] = $dims->check('q*9.81*h', ['q' => 'кг/с', 'h' => 'м'], 'Вт')['status'];
$dims->consts = true;
$statuses[] = $dims->check('q*9.81*h', ['q' => 'кг/с', 'h' => 'м'], 'Вт')['status'];
$statuses[] = $dims->check('q*9.81*h', ['q' => 'кг/с', 'h' => 'м'], 'Н')['status'];
dimsSame($statuses, ['ok', 'mismatch', 'inner', 'ok', 'ok', 'mismatch', 'ok', 'mismatch'], 'Basic source status sequence.');

$dims->consts = false;
$sumMismatch = $dims->check('L+t', ['L' => 'м', 't' => 'с'], 'м');
dimsSame($sumMismatch['status'], 'inner', 'Sum of length and time must be inner.');
dimsSame($sumMismatch['got'], ['L' => 1], 'Sum keeps the left dimension.');
dimsSame($sumMismatch['want'], ['L' => 1], 'Sum want dimension.');
dimsSame($sumMismatch['errors'], [['op' => '+', 'left' => 'L1', 'right' => 'T1']], 'Sum mismatch error record.');
dimsSame($sumMismatch['missing'], [], 'No missing names in sum mismatch.');

$mismatch = $dims->check('F/v', ['F' => 'Н', 'v' => 'м/с'], 'Вт');
dimsSame($mismatch['got'], ['M' => 1, 'T' => -1], 'Newton / (m/s) = kg/s.');
dimsSame($mismatch['want'], ['M' => 1, 'L' => 2, 'T' => -3], 'Watt dimension.');
dimsSame($mismatch['errors'], [], 'Result mismatch has no inner errors.');

$parseFailure = $dims->check('L +', ['L' => 'м'], 'м');
dimsSame($parseFailure['status'], 'unknown', 'Incomplete expression must be parse-unknown.');
dimsSame($parseFailure['errors'], ['parse'], 'Parse failure marker.');
dimsSame($parseFailure['missing'], [], 'Parse failure has no missing names.');
$emptyExpr = $dims->check('', [], 'м');
dimsSame($emptyExpr['status'], 'unknown', 'Empty expression must be unknown.');

$missingVar = $dims->check('x + y', [], 'м');
dimsSame($missingVar['status'], 'unknown', 'Missing variables must be unknown.');
dimsSame($missingVar['missing'], ['x', 'y'], 'Missing variables must be reported.');
dimsSame($missingVar['got'], null, 'Missing variables yield null dimension.');
$missingPlusNumber = $dims->check('x + 1', [], 'м');
dimsSame($missingPlusNumber['status'], 'ok', 'Unknown variable adjusted to a bare number behaves as const by source rule.');
dimsSame($missingPlusNumber['const'], true, 'Unknown variable plus number reports const flag.');

$bare = $dims->check('0.3', [], 'ratio');
dimsSame($bare['status'], 'ok', 'Bare number matches a declared dimensionless unit.');
dimsSame($bare['const'], true, 'Bare number is reported as const.');
dimsSame($bare['got'], [], 'Bare number got equals want.');
$bareNoUnit = $dims->check('0.3', [], 'unknown_unit');
dimsSame($bareNoUnit['status'], 'no_unit', 'Bare number with unknown result unit is no_unit.');
dimsSame($bareNoUnit['want'], null, 'Unknown result unit has null dimension.');

$noResultUnit = $dims->check('L*L', ['L' => 'м'], '');
dimsSame($noResultUnit['status'], 'no_unit', 'Known expression without declared result unit is no_unit.');
$unknownUnitVar = $dims->check('x + x', ['x' => 'nope'], 'м');
dimsSame($unknownUnitVar['status'], 'unknown', 'Variable with unknown unit is unknown.');
dimsSame($unknownUnitVar['missing'], ['x'], 'Unknown unit variable is listed as missing.');

$trig = $dims->check('sin(L)', ['L' => 'м'], 'ratio');
dimsSame($trig['status'], 'inner', 'sin of a dimensioned argument is inner.');
dimsSame($trig['errors'], [['op' => 'sin', 'left' => 'L1', 'right' => '1']], 'sin error record.');
dimsSame($dims->check('sin(pi)', [], 'ratio')['status'], 'ok', 'sin(pi) is dimensionless.');
dimsSame($dims->check('cos(L/L)', ['L' => 'м'], 'ratio')['status'], 'ok', 'cos of a ratio is dimensionless.');
dimsSame($dims->check('sqrt(L*L)+100', ['L' => 'мм'], 'м')['status'], 'ok', 'sqrt halves the exponent.');
dimsSame($dims->check('(L*T)^2/T', ['L' => 'м', 'T' => 'с'], 'м2 с')['status'], 'ok', 'Power and division dimensions.');
dimsSame($dims->check('min(L,L)+max(L*2,L)', ['L' => 'м'], 'м')['status'], 'ok', 'min/max combine equal dimensions.');
dimsSame($dims->check('abs(-L)+round(L)+floor(L)+ceil(L)', ['L' => 'м'], 'м')['status'], 'ok', 'abs/round/floor/ceil preserve dimension.');
$unknownFunction = $dims->check('ifz(L, 1, 2)', ['L' => 'м'], 'м');
dimsSame($unknownFunction['status'], 'unknown', 'Basic analyzer treats other functions as unknown.');
dimsSame($dims->check('L^2', ['L' => 'м'], 'м2')['status'], 'ok', 'Power operator dimensions.');
dimsSame($dims->check('L**3', ['L' => 'м'], 'м3')['status'], 'ok', 'Double-star power dimensions.');

dimsSame(DimensionsSolver::parseDim('M1 L-3'), ['M' => 1.0, 'L' => -3.0], 'parseDim.');
dimsSame(DimensionsSolver::parseDim('m1 L2'), ['L' => 2.0], 'parseDim ignores unknown symbols.');
dimsSame(DimensionsSolver::parseDim(''), [], 'Empty dimension is dimensionless.');
dimsSame(DimensionsSolver::show(['L' => 1.0, 'M' => -2.0]), 'L1 M-2', 'show follows map order.');
dimsSame(DimensionsSolver::show(null), '?', 'show null.');
dimsSame(DimensionsSolver::show([]), '1', 'show dimensionless.');
dimsSame($dims->ofUnit('м'), ['L' => 1.0], 'ofUnit known.');
dimsSame($dims->ofUnit(' м '), ['L' => 1.0], 'ofUnit trims input.');
dimsSame($dims->ofUnit('missing'), null, 'ofUnit unknown.');
dimsSame($dims->unitsOf(['L' => 1]), ['м', 'мм'], 'unitsOf returns data-unit keys without duplicates of dimension.');
dimsSame($dims->unitsOf(['L' => 1, 'T' => 0]), ['м', 'мм'], 'unitsOf normalizes dimension.');
dimsSame($dims->unitsOf(['L' => 7]), [], 'unitsOf unmatched dimension.');
$arrayVars = $dims->check('a+b', ['a' => ['L' => 1], 'b' => 'м'], 'м');
dimsSame($arrayVars['status'], 'ok', 'Variable units accept inferred dimension maps.');

// Basic analyze wrapper purity and validation.
$sampleUnitRows = $units;
$basicAnalyze = $dims->analyze([
    'operation' => 'check',
    'units' => $sampleUnitRows,
    'constants' => $constRows,
    'expr' => 'q*9.81*h',
    'var_units' => ['q' => 'кг/с', 'h' => 'м'],
    'result_unit' => 'Вт',
]);
dimsSame($basicAnalyze['format'], DimensionsSolver::FORMAT, 'Basic analyze format.');
dimsSame($basicAnalyze['operation'], 'check', 'Basic analyze operation.');
dimsSame($basicAnalyze['sql_used'], false, 'Basic analyze sql flag.');
dimsSame($basicAnalyze['input_mutated'], false, 'Basic analyze input flag.');
dimsSame($basicAnalyze['result']['status'], 'mismatch', 'Hidden constant disabled by default in analyze.');
$basicAnalyzeConst = $dims->analyze([
    'operation' => 'check',
    'units' => $sampleUnitRows,
    'constants' => $constRows,
    'consts_enabled' => true,
    'expr' => 'q*9.81*h',
    'var_units' => ['q' => 'кг/с', 'h' => 'м'],
    'result_unit' => 'Вт',
]);
dimsSame($basicAnalyzeConst['result']['status'], 'ok', 'consts_enabled enables hidden constants.');
dimsSame($dims->analyze(['operation' => 'parse_dim', 'dim' => 'L1 T-1'])['result'], ['L' => 1.0, 'T' => -1.0], 'Analyze parse_dim.');
dimsSame($dims->analyze(['operation' => 'show', 'dim' => ['M' => 1.0]])['result'], 'M1', 'Analyze show.');
dimsSame($dims->analyze(['operation' => 'units_of', 'units' => $sampleUnitRows, 'dim' => ['L' => 1]])['result'], ['м', 'мм'], 'Analyze units_of.');
dimsSame($dims->analyze(['operation' => 'of_unit', 'units' => $sampleUnitRows, 'unit' => 'Вт'])['result'], ['M' => 1, 'L' => 2, 'T' => -3], 'Analyze of_unit.');
$invalidBasic = 0;
foreach ([
    ['operation' => 'unknown'],
    ['operation' => 'check', 'expr' => 1, 'var_units' => []],
    ['operation' => 'check', 'expr' => 'L', 'var_units' => 'bad'],
    ['operation' => 'show', 'dim' => 'bad'],
    ['operation' => 'of_unit', 'unit' => 1],
    ['extra' => 1],
] as $badInput) {
    try {
        $dims->analyze($badInput);
    } catch (InvalidArgumentException) {
        $invalidBasic++;
    }
}
dimsSame($invalidBasic, 6, 'Basic analyze invalid input count.');

// ── Full dimensional analysis ───────────────────────────────────────────────
$full = FullDimensionsSolver::fromRows($units, $constRows);
$fullStatuses = [];
$fullStatuses[] = $full->check('F*v/1000', ['F' => 'Н', 'v' => 'м/с'], 'Вт')['status'];
$fullStatuses[] = $full->check('F/v', ['F' => 'Н', 'v' => 'м/с'], 'Вт')['status'];
$fullStatuses[] = $full->check('L+t', ['L' => 'м', 't' => 'с'], 'м')['status'];
$fullStatuses[] = $full->check('sqrt(L*L)+100', ['L' => 'мм'], 'м')['status'];
$fullStatuses[] = $full->check('0.3', [], 'м/с')['status'];
$fullStatuses[] = $full->check('q*9.81*h', ['q' => 'кг/с', 'h' => 'м'], 'Вт')['status'];
$full->consts = true;
$fullStatuses[] = $full->check('q*9.81*h', ['q' => 'кг/с', 'h' => 'м'], 'Вт')['status'];
$fullStatuses[] = $full->check('q*9.81*h', ['q' => 'кг/с', 'h' => 'м'], 'Н')['status'];
dimsSame($fullStatuses, ['ok', 'mismatch', 'inner', 'ok', 'ok', 'mismatch', 'ok', 'mismatch'], 'Full source status sequence.');

$full->consts = false;
$fullCheck = $full->check('F*v/1000', ['F' => 'Н', 'v' => 'м/с'], 'Вт');
foreach (['status', 'got', 'want', 'errors', 'missing', 'const', 'coefficient', 'inferred', 'empirical'] as $key) {
    dimsCheck(array_key_exists($key, $fullCheck), 'Full check must expose key ' . $key);
}
dimsSame($fullCheck['status'], 'ok', 'Full check basic formula.');
dimsSame($fullCheck['const'], false, 'Full check const flag.');
dimsSame($fullCheck['coefficient'], null, 'No coefficient on match.');
dimsSame($fullCheck['errors'], [], 'No errors on match.');

$fullParse = $full->check('L +', ['L' => 'м'], 'м');
dimsSame($fullParse['status'], 'unknown', 'Full parse failure status.');
dimsSame($fullParse['errors'], ['parse'], 'Full parse failure marker.');
dimsSame($fullParse['inferred'], [], 'Full parse failure inferred.');
dimsSame($fullParse['empirical'], [], 'Full parse failure empirical.');
$fullEmpty = $full->check('', [], 'м');
dimsSame($fullEmpty['status'], 'unknown', 'Full empty expression unknown.');

// Full function coverage.
dimsSame($full->check('sin(L)', ['L' => 'м'], 'ratio')['status'], 'inner', 'Full sin dimension error.');
dimsSame($full->check('asin(ratio_arg)', ['ratio_arg' => 'ratio'], 'ratio')['status'], 'ok', 'asin dimensionless.');
dimsSame($full->check('atan2(L,L)', ['L' => 'м'], 'ratio')['status'], 'ok', 'atan2 equal arguments.');
dimsSame($full->check('atan2(L,T)', ['L' => 'м', 'T' => 'с'], 'ratio')['status'], 'inner', 'atan2 mismatched arguments.');
dimsSame($full->check('hypot(L,L*2)', ['L' => 'м'], 'м')['status'], 'ok', 'hypot equal dimensions.');
dimsSame($full->check('cbrt(L^3)', ['L' => 'м'], 'м')['status'], 'ok', 'cbrt divides exponent by three.');
dimsSame($full->check('pow(L,2)', ['L' => 'м'], 'м2')['status'], 'ok', 'pow with numeric exponent.');
dimsSame($full->check('pow(L,L)', ['L' => 'м'], 'м')['status'], 'inner', 'pow with dimensioned exponent is inner.');
dimsSame($full->check('sign(L)', ['L' => 'м'], 'ratio')['status'], 'ok', 'sign is dimensionless.');
dimsSame($full->check('step(L-1)', ['L' => 'м'], 'ratio')['status'], 'ok', 'step is dimensionless.');
dimsSame($full->check('ifz(L, L*2, ratio)', ['L' => 'м', 'ratio' => 'ratio'], 'м')['status'], 'ok', 'ifz dimensions come from its first two arguments.');
dimsSame($full->check('ifz(ratio, L, L)', ['L' => 'м', 'ratio' => 'ratio'], 'м')['status'], 'inner', 'ifz mismatched first two arguments.');
dimsSame($full->check('tab(t, t, L, t*2, L*2)', ['t' => 'с', 'L' => 'м'], 'м')['status'], 'ok', 'tab nodes and values share dimensions.');
dimsSame($full->check('min(L,T)', ['L' => 'м', 'T' => 'с'], 'м')['status'], 'inner', 'min mismatched arguments.');
dimsSame($full->check('max(L,L)', ['L' => 'м'], 'м')['status'], 'ok', 'max equal.');
dimsSame($full->check('abs(-L)', ['L' => 'м'], 'м')['status'], 'ok', 'abs preserves dimension.');
dimsSame($full->check('round(L)+floor(L)+ceil(L)', ['L' => 'м'], 'м')['status'], 'ok', 'rounding preserves dimension.');
dimsSame($full->check('exp(ratio_arg)', ['ratio_arg' => 'ratio'], 'ratio')['status'], 'ok', 'exp dimensionless.');
dimsSame($full->check('ln(L)', ['L' => 'м'], 'ratio')['status'], 'inner', 'ln dimensioned.');
dimsSame($full->check('log10(ratio_arg)', ['ratio_arg' => 'ratio'], 'ratio')['status'], 'ok', 'log10 dimensionless.');
dimsSame($full->check('hypot()', [], 'м')['status'], 'unknown', 'Empty hypot has unknown dimension.');
dimsSame($full->check('min()', [], 'м')['status'], 'unknown', 'Empty min has unknown dimension.');
dimsSame($full->check('tab(t,t,L)', ['t' => 'с', 'L' => 'м'], 'м')['status'], 'ok', 'tab with three arguments.');
dimsSame($full->check('tab(t,t)', ['t' => 'с'], 'ratio')['status'], 'unknown', 'tab with fewer than three arguments.');
dimsSame($full->check('unknownFunc(L)', ['L' => 'м'], 'м')['status'], 'unknown', 'Unknown function is reported missing.');
dimsSame($full->check('unknownFunc(L)', ['L' => 'м'], 'м')['missing'], ['unknownfunc'], 'Unknown function is listed as missing.');

// Derivatives and differentials.
dimsSame($full->check('deriv(x^2, x)', ['x' => 'м'], 'м')['status'], 'ok', 'First derivative divides by x dimension.');
dimsSame($full->check('d(x^3, x)', ['x' => 'м'], 'м2')['status'], 'ok', 'd alias derivative.');
dimsSame($full->check('partial(x^2, x)', ['x' => 'м'], 'м')['status'], 'ok', 'partial alias derivative.');
dimsSame($full->check('dd(x^3, x, 2)', ['x' => 'м'], 'м')['status'], 'ok', 'Second derivative divides by x^2.');
dimsSame($full->check('deriv(x, x)', ['x' => 'м'], 'ratio')['status'], 'ok', 'Derivative of x by x is dimensionless.');
dimsSame($full->check('deriv(x, L)', ['x' => 'м', 'L' => 'с'], 'м/с')['status'], 'ok', 'Derivative by another dimension.');
dimsSame($full->check('deriv(x)', ['x' => 'м'], 'м')['status'], 'unknown', 'deriv with one argument unknown.');
dimsSame($full->check('dd(x)', ['x' => 'м'], 'м')['status'], 'unknown', 'dd with one argument unknown.');

// Backward inference and hidden constants in full check.
$inferred = $full->check('tube_od - 2*tube_wall', ['tube_od' => 'м'], 'м');
dimsSame($inferred['status'], 'ok', 'Inferred wall thickness balances the expression.');
dimsSame($full->check('tube_od - 2*tube_wall', ['tube_od' => 'м'], 'с')['status'], 'mismatch', 'Inference cannot change a mismatched target.');
$backward = $full->check('a + b', ['a' => 'м'], 'м');
dimsSame($backward['status'], 'ok', 'Unknown addend takes the known dimension.');
$backwardMultiplier = $full->check('a * k', ['a' => 'м', 'k' => 'ratio'], 'м');
dimsSame($backwardMultiplier['status'], 'ok', 'Unknown dimensionless coefficient is allowed.');
$powInference = $full->check('area^0.5 + L', ['area' => 'м2'], 'м');
dimsSame($powInference['status'], 'ok', 'Power with numeric exponent computes dimension.');
$full->consts = true;
$hidden = $full->check('q*9.81*h', ['q' => 'кг/с', 'h' => 'м'], 'Вт');
dimsSame($hidden['status'], 'ok', 'Full hidden constant fit.');
dimsSame(array_key_exists('9.81', $hidden['empirical']), true, 'Hidden constant is reported in empirical.');
dimsSame($hidden['empirical']['9.81'], ['L' => 1, 'T' => -2], 'Hidden constant dimension report.');
$full->consts = false;
$hiddenOff = $full->check('q*9.81*h', ['q' => 'кг/с', 'h' => 'м'], 'Вт');
dimsSame($hiddenOff['status'], 'mismatch', 'Hidden constant off gives mismatch.');

// Empirical coefficient proposal and applied coefficient row.
$empFull = FullDimensionsSolver::fromRows($units, $constRows, [['key_name' => '49.5', 'dir' => 'M1 L2 T-2']]);
$proposal = $full->check('49.5 * ratio', ['ratio' => 'ratio'], 'Н·м');
dimsSame($proposal['status'], 'mismatch', 'Unregistered empirical literal remains mismatch.');
dimsSame($proposal['coefficient'], ['M' => 1, 'L' => 2, 'T' => -2], 'Coefficient proposal carries the missing torque dimension.');
$empOk = $empFull->check('49.5 * ratio', ['ratio' => 'ratio'], 'Н·м');
dimsSame($empOk['status'], 'ok', 'Registered empirical coefficient fixes the dimension.');
dimsSame($empOk['empirical']['49.5'], ['M' => 1, 'L' => 2, 'T' => -2], 'Empirical report names the coefficient.');
$noLiteral = $full->check('ratio * ratio', ['ratio' => 'ratio'], 'Н·м');
dimsSame($noLiteral['coefficient'], null, 'Dimension mismatch without numeric literal has no coefficient proposal.');

// parseDim/show/unitsOf/ofUnit/exprVars.
dimsSame(FullDimensionsSolver::parseDim('M1 L-3'), ['M' => 1.0, 'L' => -3.0], 'Full parseDim.');
dimsSame(FullDimensionsSolver::parseDim('Z9 L2'), ['L' => 2.0], 'Full parseDim ignores non-base symbols.');
dimsSame(FullDimensionsSolver::show(['L' => 1.0, 'M' => -2.0]), 'M-2 L1', 'Full show follows base order.');
dimsSame(FullDimensionsSolver::show(null), '?', 'Full show null.');
dimsSame(FullDimensionsSolver::show([]), '1', 'Full show dimensionless.');
dimsSame($full->ofUnit(''), null, 'Full ofUnit empty is unknown.');
dimsSame($full->ofUnit('ratio'), [], 'Full ofUnit dimensionless row.');
dimsSame($full->unitsOf(['L' => 1]), ['м', 'мм'], 'Full unitsOf.');
dimsSame($full->exprVars('F*v/1000 + min(L, pi) + sqrt(L)'), ['F', 'v', 'L'], 'exprVars excludes functions and pi.');
dimsSame($full->exprVars('deriv(x^2, x)'), ['x'], 'exprVars excludes derivative function name.');

// ── Whole-domain audit ─────────────────────────────────────────────────────
$auditUnits = [
    ['key_name' => 'м', 'dir' => 'L1'],
    ['key_name' => 'мм', 'dir' => 'L1'],
    ['key_name' => 'с', 'dir' => 'T1'],
    ['key_name' => 'кг', 'dir' => 'M1'],
    ['key_name' => 'кг/с', 'dir' => 'M1 T-1'],
    ['key_name' => 'Н', 'dir' => 'M1 L1 T-2'],
    ['key_name' => 'Вт', 'dir' => 'M1 L2 T-3'],
    ['key_name' => 'м/с', 'dir' => 'L1 T-1'],
    ['key_name' => 'ratio', 'dir' => ''],
    ['key_name' => 'Н·м', 'dir' => 'M1 L2 T-2'],
];
$auditConsts = [['key_name' => '9.81', 'dir' => 'L1 T-2']];
$empRows = [['key_name' => '9550', 'dir' => 'M1 L2 T-2']];
$domains = [
    'parent' => [
        'title' => 'parent',
        'vars' => [
            ['var' => 'L', 'unit' => 'м'],
            ['var' => 'F', 'unit' => 'Н'],
            ['var' => 'v', 'unit' => 'м/с'],
            ['var' => 't', 'unit' => 'с'],
            ['var' => 'w', 'unit' => 'Вт'],
            ['var' => 'x', 'unit' => 'м'],
            ['var' => 'torque', 'unit' => 'Н·м'],
            ['var' => 'ratio', 'unit' => 'ratio'],
            ['var' => 'free', 'unit' => ''],
        ],
        'calcs' => [
            ['id' => 'c1', 'var' => 'w', 'expr' => 'F*v/1000'],
            ['id' => 'c2', 'var' => 'x', 'expr' => 'L+t'],
            ['id' => 'c3', 'var' => 'torque', 'expr' => '49.5*ratio'],
            ['id' => 'c4', 'var' => 'constOnly', 'expr' => '0.3'],
            ['id' => 'c5', 'var' => 'inferredVar', 'expr' => 'L*2'],
            ['id' => 'c6', 'var' => 'childSize', 'expr' => 'area*L'],
            ['id' => 'c7', 'var' => 'freeScaled', 'expr' => 'free*2'],
            ['id' => 'c8', 'var' => 'ruleValue', 'expr' => 'L*2', 'code' => 'R1'],
            ['id' => 'c9', 'var' => 'unknownValue', 'expr' => 'mystery(L)'],
            ['id' => 'c10', 'var' => 'empValue', 'expr' => '9550*ratio'],
        ],
        'rules' => ['R1' => 'м'],
        'children' => [
            ['child' => 'child', 'prefix' => 'area', 'map' => 'u=L; t2=t'],
        ],
    ],
    'child' => [
        'title' => 'child',
        'vars' => [['var' => 'u', 'unit' => '']],
        'calcs' => [
            ['id' => 'ch1', 'var' => 'a', 'expr' => 'u*u'],
            ['id' => 'ch2', 'var' => 'b', 'expr' => 'a*u'],
        ],
        'rules' => [],
        'children' => [],
    ],
];
$audit = (new FullDimensionsSolver($auditUnits, $auditConsts, $empRows))->auditAll($domains);
dimsSame($audit['domains'], 2, 'Audit domain count.');
dimsSame($audit['total'], 12, 'Audit total expression count.');
dimsSame($audit['covered'], 11, 'Audit covered expression count.');
dimsSame($audit['checked'], 10, 'Audit checked expression count.');
dimsSame($audit['ok'], 9, 'Audit ok expression count.');
dimsSame($audit['coverage'], 11 / 12, 'Audit coverage ratio.');
dimsSame($audit['statuses'], ['ok' => 8, 'mismatch' => 1, 'inner' => 1, 'unknown' => 1, 'no_unit' => 0, 'const' => 1], 'Audit status counters.');
dimsSame(count($audit['errors']), 2, 'Audit mismatch and inner errors.');
$errorById = [];
foreach ($audit['errors'] as $error) {
    $errorById[$error['id']] = $error;
}
dimsSame($errorById['c2']['status'], 'inner', 'L+t is inner.');
dimsSame($errorById['c2']['errors'], [['op' => '+', 'left' => 'L1', 'right' => 'T1']], 'L+t error record.');
dimsSame($errorById['c3']['status'], 'mismatch', 'Empirical mismatch is reported.');
dimsSame($errorById['c3']['coefficient'], 'M1 L2 T-2', 'Empirical mismatch proposes coefficient dimension.');
dimsSame($audit['uncovered'], [[
    'domain' => 'parent',
    'id' => 'c9',
    'var' => 'unknownValue',
    'expr' => 'mystery(L)',
    'missing' => ['mystery'],
]], 'Uncovered unknown-function row.');
$assumedPairs = array_map(static fn($a) => $a['domain'] . '.' . $a['var'], $audit['assumed']);
dimsCheck(in_array('parent.mystery', $assumedPairs, true), 'Unknown function name is normalized as free scale.');
dimsCheck(in_array('parent.free', $assumedPairs, true), 'Free external input is normalized.');
dimsSame($audit['report']['parent']['total'], 10, 'Parent total.');
dimsSame($audit['report']['parent']['covered'], 9, 'Parent covered.');
dimsSame($audit['report']['parent']['checked'], 8, 'Parent checked.');
dimsSame($audit['report']['parent']['ok'], 7, 'Parent ok.');
dimsSame($audit['report']['child']['total'], 2, 'Child total.');
dimsSame($audit['report']['child']['units'], [
    'u' => ['L' => 1],
    't2' => ['T' => 1],
    'a' => ['L' => 2],
    'b' => ['L' => 3],
], 'Child dimensions receive parent input and are inferred.');
dimsSame($audit['report']['parent']['units']['area_u'], ['L' => 1], 'Child input mapped from parent.');
dimsSame($audit['report']['parent']['units']['area_a'], ['L' => 2], 'Child result carried by prefix.');
dimsSame($audit['report']['parent']['units']['area_b'], ['L' => 3], 'Second child result carried by prefix.');
dimsSame($audit['report']['parent']['units']['inferredVar'], ['L' => 1], 'Backward inference stores computed dimension.');
dimsSame($audit['report']['parent']['units']['childSize'], ['L' => 1], 'Parent expression consumes prefixed child result.');
dimsSame($audit['report']['parent']['units']['ruleValue'], ['L' => 1], 'Rule unit fills calculated variable.');
dimsSame($audit['report']['parent']['units']['empValue'], ['M' => 1, 'L' => 2, 'T' => -2], 'Empirical coefficient supplies torque.');
dimsSame($audit['report']['parent']['units']['freeScaled'], [], 'Free scale propagation stays dimensionless.');
dimsCheck($audit['passes'] >= 2, 'Audit requires at least two propagation passes.');

$domainResult = (new FullDimensionsSolver($auditUnits, $auditConsts, $empRows))->auditDomain('parent', $domains['parent']);
dimsSame($domainResult['total'], 10, 'auditDomain total.');
dimsSame($domainResult['ok'], 7, 'auditDomain ok.');
dimsSame($domainResult['coverage'], 0.9, 'auditDomain global coverage.');
dimsSame(count($domainResult['errors']), 2, 'auditDomain errors.');
dimsCheck(isset($domainResult['assumed']), 'auditDomain exposes assumed.');

// Full analyze wrapper purity and validation.
$fullAnalyze = (new FullDimensionsSolver([]))->analyze([
    'operation' => 'check',
    'units' => $auditUnits,
    'constants' => $auditConsts,
    'consts_enabled' => true,
    'expr' => 'q*9.81*h',
    'var_units' => ['q' => 'кг/с', 'h' => 'м'],
    'result_unit' => 'Вт',
]);
dimsSame($fullAnalyze['format'], FullDimensionsSolver::FORMAT, 'Full analyze format.');
dimsSame($fullAnalyze['operation'], 'check', 'Full analyze operation.');
dimsSame($fullAnalyze['sql_used'], false, 'Full analyze sql flag.');
dimsSame($fullAnalyze['input_mutated'], false, 'Full analyze input flag.');
dimsSame($fullAnalyze['result']['status'], 'ok', 'Full analyze hidden constant works from fresh analyzer.');
dimsSame($fullAnalyze['result']['empirical']['9.81'], ['L' => 1, 'T' => -2], 'Full analyze empirical report.');
$auditAnalyze = (new FullDimensionsSolver([]))->analyze([
    'operation' => 'audit_all',
    'units' => $auditUnits,
    'constants' => $auditConsts,
    'empirical' => $empRows,
    'domains' => $domains,
]);
dimsSame($auditAnalyze['result']['total'], 12, 'Analyze audit_all total.');
dimsSame($auditAnalyze['result']['statuses']['mismatch'], 1, 'Analyze audit_all mismatch count.');
$domainAnalyze = (new FullDimensionsSolver([]))->analyze([
    'operation' => 'audit_domain',
    'units' => $auditUnits,
    'constants' => $auditConsts,
    'empirical' => $empRows,
    'name' => 'child',
    'spec' => $domains['child'],
]);
dimsSame($domainAnalyze['result']['total'], 2, 'Analyze audit_domain total.');
dimsSame($domainAnalyze['result']['ok'], 2, 'Analyze audit_domain ok.');
dimsSame((new FullDimensionsSolver([]))->analyze(['operation' => 'parse_dim', 'units' => $auditUnits, 'dim' => 'L1 T-1'])['result'], ['L' => 1.0, 'T' => -1.0], 'Analyze parse_dim full.');
dimsSame((new FullDimensionsSolver([]))->analyze(['operation' => 'show', 'units' => $auditUnits, 'dim' => ['L' => 1.0]])['result'], 'L1', 'Analyze show full.');
dimsSame((new FullDimensionsSolver([]))->analyze(['operation' => 'units_of', 'units' => $auditUnits, 'dim' => ['L' => 1]])['result'], ['м', 'мм'], 'Analyze units_of full.');
dimsSame((new FullDimensionsSolver([]))->analyze(['operation' => 'of_unit', 'units' => $auditUnits, 'unit' => 'Вт'])['result'], ['M' => 1, 'L' => 2, 'T' => -3], 'Analyze of_unit full.');
dimsSame((new FullDimensionsSolver([]))->analyze(['operation' => 'expr_vars', 'units' => $auditUnits, 'expr' => 'sqrt(L)+pi'])['result'], ['L'], 'Analyze expr_vars full.');
$invalidFull = 0;
foreach ([
    ['operation' => 'unknown'],
    ['operation' => 'check', 'expr' => [], 'var_units' => []],
    ['operation' => 'audit_all', 'domains' => 'bad'],
    ['operation' => 'audit_domain', 'name' => 'x', 'spec' => 'bad'],
    ['operation' => 'parse_dim', 'dim' => 1],
    ['operation' => 'show', 'dim' => 'bad'],
    ['operation' => 'units_of', 'dim' => 'bad'],
    ['operation' => 'expr_vars', 'expr' => 1],
    ['operation' => 'check', 'units' => 'bad'],
    ['operation' => 'check', 'consts_enabled' => 'yes'],
    ['extra' => 1],
] as $badInput) {
    try {
        (new FullDimensionsSolver([]))->analyze($badInput);
    } catch (InvalidArgumentException) {
        $invalidFull++;
    }
}
dimsSame($invalidFull, 11, 'Full analyze invalid input count.');

// ── Runtime registration and cycle ─────────────────────────────────────────
$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
dimsCheck(in_array('cerebellum.dimensions_check', $ids, true), 'Basic dimensions procedure must be registered.');
dimsCheck(in_array('cerebellum.dimensions_audit', $ids, true), 'Full dimensions procedure must be registered.');
dimsSame(count($ids), 91, 'Catalog must contain 91 procedures.');

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'dimensions-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run dimensional solvers through one runtime'],
    'procedures' => [
        [
            'procedure_id' => 'cerebellum.dimensions_check',
            'input' => [
                'operation' => 'check',
                'units' => $auditUnits,
                'expr' => 'F*v/1000',
                'var_units' => ['F' => 'Н', 'v' => 'м/с'],
                'result_unit' => 'Вт',
            ],
        ],
        [
            'procedure_id' => 'cerebellum.dimensions_audit',
            'input' => [
                'operation' => 'audit_all',
                'units' => $auditUnits,
                'constants' => $auditConsts,
                'empirical' => $empRows,
                'domains' => $domains,
            ],
        ],
    ],
]);
dimsSame(count($cycle['procedures']), 2, 'Runtime cycle reports both dimension calls.');
foreach ($cycle['procedures'] as $report) {
    dimsSame($report['status'], 'COMPLETED', 'Dimension procedure must complete: ' . $report['procedure_id']);
}
$basicPayload = $cycle['procedures'][0]['output']['dimensions_check'] ?? null;
dimsCheck(is_array($basicPayload) && $basicPayload['sql_used'] === false && $basicPayload['input_mutated'] === false, 'Runtime basic payload purity flags.');
dimsSame($basicPayload['result']['status'], 'ok', 'Runtime basic status.');
$auditPayload = $cycle['procedures'][1]['output']['dimensions_audit'] ?? null;
dimsCheck(is_array($auditPayload) && $auditPayload['sql_used'] === false && $auditPayload['input_mutated'] === false, 'Runtime full payload purity flags.');
dimsSame($auditPayload['result']['total'], 12, 'Runtime audit total.');
dimsSame($auditPayload['result']['statuses']['inner'], 1, 'Runtime audit inner status.');
dimsSame($cycle['automatic_fact_promotion'], false, 'Cycle must preserve non-promotion.');
dimsSame($cycle['external_action_authorized'], false, 'Cycle must preserve no external action.');
dimsSame($cycle['memory_commit_totals']['proposals_total'], 0, 'Pure dimension procedures must not fabricate memory proposals.');

echo "PASS: dimensions capability fixtures.\n";
