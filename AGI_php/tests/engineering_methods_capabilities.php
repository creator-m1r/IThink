<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\EngineeringMethodDeterminizer;
use IThink\AgiPhp\Brain\Cerebellum\EngineeringMethodLibrary;
use IThink\AgiPhp\Brain\Cerebellum\QuantityExtractor;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function methodCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$units = [
    ['form' => 'м', 'base' => 'м', 'num' => 1, 'den' => 1],
    ['form' => 'мм', 'base' => 'м', 'num' => 1, 'den' => 1000],
    ['form' => 'км', 'base' => 'м', 'num' => 1000, 'den' => 1],
    ['form' => 'см', 'base' => 'м', 'num' => 1, 'den' => 100],
    ['form' => 'кг', 'base' => 'кг', 'num' => 1, 'den' => 1],
    ['form' => 'г', 'base' => 'кг', 'num' => 1, 'den' => 1000],
    ['form' => 'т', 'base' => 'кг', 'num' => 1000, 'den' => 1],
    ['form' => 'с', 'base' => 'с', 'num' => 1, 'den' => 1],
    ['form' => 'мин', 'base' => 'с', 'num' => 60, 'den' => 1],
    ['form' => 'ч', 'base' => 'с', 'num' => 3600, 'den' => 1],
    ['form' => 'Н', 'base' => 'Н', 'num' => 1, 'den' => 1],
    ['form' => 'кН', 'base' => 'Н', 'num' => 1000, 'den' => 1],
    ['form' => 'Н·м', 'base' => 'Н·м', 'num' => 1, 'den' => 1],
    ['form' => 'Па', 'base' => 'Па', 'num' => 1, 'den' => 1],
    ['form' => 'кПа', 'base' => 'Па', 'num' => 1000, 'den' => 1],
    ['form' => 'МПа', 'base' => 'Па', 'num' => 1000000, 'den' => 1],
    ['form' => 'ГПа', 'base' => 'Па', 'num' => 1000000000, 'den' => 1],
    ['form' => 'Вт', 'base' => 'Вт', 'num' => 1, 'den' => 1],
    ['form' => 'кВт', 'base' => 'Вт', 'num' => 1000, 'den' => 1],
    ['form' => 'В', 'base' => 'В', 'num' => 1, 'den' => 1],
    ['form' => 'А', 'base' => 'А', 'num' => 1, 'den' => 1],
    ['form' => 'Ом', 'base' => 'Ом', 'num' => 1, 'den' => 1],
    ['form' => 'об/мин', 'base' => 'об/мин', 'num' => 1, 'den' => 1],
    ['form' => 'м/с', 'base' => 'м/с', 'num' => 1, 'den' => 1],
    ['form' => 'м/с²', 'base' => 'м/с²', 'num' => 1, 'den' => 1],
    ['form' => 'м²', 'base' => 'м²', 'num' => 1, 'den' => 1],
    ['form' => 'м³', 'base' => 'м³', 'num' => 1, 'den' => 1],
    ['form' => 'кг/м³', 'base' => 'кг/м³', 'num' => 1, 'den' => 1],
    ['form' => '°C', 'base' => '°C', 'num' => 1, 'den' => 1],
    ['form' => 'л', 'base' => 'м³', 'num' => 1, 'den' => 1000],
    ['form' => 'Дж', 'base' => 'Дж', 'num' => 1, 'den' => 1],
    ['form' => 'кДж', 'base' => 'Дж', 'num' => 1000, 'den' => 1],
    ['form' => 'Дж/(кг·°C)', 'base' => 'Дж/(кг·°C)', 'num' => 1, 'den' => 1],
    ['form' => 'Н/м', 'base' => 'Н/м', 'num' => 1, 'den' => 1],
];
$aliases = [
    ['form' => 'kW', 'same' => 'кВт'],
    ['form' => 'mm', 'same' => 'мм'],
    ['form' => 'MPa', 'same' => 'МПа'],
    ['form' => 'Н*м', 'same' => 'Н·м'],
    ['form' => 'm3', 'same' => 'м³'],
];

// ── Quantity extraction ─────────────────────────────────────────────────────
$extractor = new QuantityExtractor($units, $aliases);
$text = 'Крутящий момент 200 Н·м, мощность 3 кВт, расход 10 м³/ч, от 20 до 100 °C и 3 kW.';
$textBefore = $text;
$extracted = $extractor->extract($text);
methodCheck($text === $textBefore, 'Quantity extraction must not mutate the input text.');
methodCheck(count($extracted) === 6, 'All six quantities must be extracted in order: ' . count($extracted));
methodCheck($extracted[0]['value'] === 200.0 && $extracted[0]['unit'] === 'Н·м' && $extracted[0]['dim'] === ['Н·м' => 1], 'Exact torque unit must resolve with factor 1.');
methodCheck($extracted[1]['value'] === 3.0 && $extracted[1]['unit'] === 'кВт' && $extracted[1]['si'] === 3000.0, 'Kilowatt must convert to 3000 watts.');
methodCheck($extracted[2]['unit'] === 'м³/ч' && abs($extracted[2]['si'] - 10.0 / 3600.0) < 1e-12 && $extracted[2]['dim'] === ['м³' => 1, 'с' => -1], 'Compound volumetric flow must divide multipliers and subtract dimensions.');
methodCheck($extracted[3]['value'] === 20.0 && $extracted[3]['unit'] === '' && $extracted[3]['dim'] === [], 'Number before an unparseable word keeps an empty unit.');
methodCheck($extracted[4]['value'] === 100.0 && $extracted[4]['unit'] === '°C' && $extracted[4]['dim'] === ['°C' => 1], 'Temperature quantity must parse its explicit unit.');
methodCheck($extracted[5]['value'] === 3.0 && $extracted[5]['unit'] === 'kW' && $extracted[5]['si'] === 3000.0, 'Alias kW must resolve to kW row.');
methodCheck(str_contains($extracted[0]['before'], 'крутящий момент'), 'Before-window must preserve lowercase preceding words.');

$caseInsensitive = $extractor->extract('200 н·м');
methodCheck($caseInsensitive[0]['unit'] === 'н·м' && $caseInsensitive[0]['dim'] === ['Н·м' => 1], 'Unambiguous case-insensitive unit must resolve.');
$unknownUnit = $extractor->extract('7 футболок');
methodCheck($unknownUnit[0]['unit'] === '' && $unknownUnit[0]['si'] === 7.0 && $unknownUnit[0]['dim'] === [], 'Unknown unit must stay raw without dimensions.');
$ambiguousUnits = new QuantityExtractor([
    ['form' => 'Км', 'base' => 'м', 'num' => 1000, 'den' => 1],
    ['form' => 'км', 'base' => 'м', 'num' => 1, 'den' => 1],
]);
$ambiguousHit = $ambiguousUnits->extract('5 км');
methodCheck($ambiguousHit[0]['unit'] === '' && $ambiguousHit[0]['si'] === 5.0, 'Ambiguous lowercase unit must not be guessed.');

$unitOf = $extractor->unitOf('м³/ч');
methodCheck($unitOf !== null && $unitOf['dim'] === ['м³' => 1, 'с' => -1] && abs($unitOf['f'] - 1.0 / 3600.0) < 1e-15, 'unitOf must compose ratio units recursively.');
$unitOfNull = $extractor->unitOf('футболки');
methodCheck($unitOfNull === null, 'Unknown unit must return null.');
methodCheck(QuantityExtractor::sameDim(['м' => 1, 'с' => -1, 'кг' => 0], ['с' => -1, 'м' => 1]), 'sameDim must ignore zero powers and key order.');
methodCheck(!QuantityExtractor::sameDim(['м' => 1], ['м' => 2]), 'sameDim must reject different powers.');

$extractReport = $extractor->analyze(['operation' => 'extract', 'text' => '5 кВт']);
methodCheck($extractReport['format'] === QuantityExtractor::FORMAT && $extractReport['operation'] === 'extract' && $extractReport['sql_used'] === false, 'Quantity report must be versioned without SQL.');
methodCheck($extractReport['result'][0]['si'] === 5000.0, 'Analyze wrapper must delegate to extract.');
$sameDimReport = $extractor->analyze(['operation' => 'same_dim', 'a' => ['м' => 1], 'b' => ['м' => 1]]);
methodCheck($sameDimReport['result'] === true, 'Analyze wrapper must delegate to sameDim.');

$badUnitRow = false;
try {
    new QuantityExtractor([['form' => '', 'base' => 'м']]);
} catch (InvalidArgumentException) {
    $badUnitRow = true;
}
methodCheck($badUnitRow, 'Empty unit form must be rejected.');
$badAliasRow = false;
try {
    new QuantityExtractor([], [['same' => 'м']]);
} catch (InvalidArgumentException) {
    $badAliasRow = true;
}
methodCheck($badAliasRow, 'Alias without form must be rejected.');
$badOperation = false;
try {
    $extractor->analyze(['operation' => 'other']);
} catch (InvalidArgumentException) {
    $badOperation = true;
}
methodCheck($badOperation, 'Unknown quantity operation must be rejected.');
$badField = false;
try {
    $extractor->analyze(['operation' => 'extract', 'text' => '1 м', 'extra' => true]);
} catch (InvalidArgumentException) {
    $badField = true;
}
methodCheck($badField, 'Unknown quantity field must be rejected.');
$badDimensions = false;
try {
    $extractor->analyze(['operation' => 'same_dim', 'a' => ['м'], 'b' => ['м' => 1]]);
} catch (InvalidArgumentException) {
    $badDimensions = true;
}
methodCheck($badDimensions, 'List dimension must be rejected.');

// ── Method library selection and execution ──────────────────────────────────
$shaftMethods = [
    [
        'id' => 'shaft_torsion', 'title_ru' => 'Расчёт вала на кручение', 'kinds' => 'engineering|design', 'branch' => '*',
        'goal' => 'диаметр+вал', 'avoid' => 'изгиб', 'inputs' => 'T=Н·м=момент,крутящ',
        'params' => 'tau=25000000=МПа=допускаемое касательное напряжение (сталь 45, 20–30 МПа)', 'cond' => '',
        'formula' => '(16*T/(pi*tau))^(1/3)', 'formula_ru' => 'd = ∛(16·T / (π·[τ]))', 'out_sym' => 'd', 'out_unit' => 'мм',
        'out_factor' => 1000, 'check_rule' => 'range=0.002..2', 'cost' => 1, 'status' => 'verified',
    ],
    [
        'id' => 'shaft_power', 'title_ru' => 'Диаметр вала по мощности и частоте вращения', 'kinds' => 'engineering|design', 'branch' => '*',
        'goal' => 'диаметр+вал', 'avoid' => 'изгиб', 'inputs' => 'P=Вт=мощн|n=об/мин=частот,оборот',
        'params' => 'tau=25000000=МПа=допускаемое касательное напряжение (сталь 45, 20–30 МПа)', 'cond' => '',
        'formula' => '(16*(P*60/(2*pi*n))/(pi*tau))^(1/3)', 'formula_ru' => 'T = P/ω, ω = 2πn/60; d = ∛(16·T / (π·[τ]))',
        'out_sym' => 'd', 'out_unit' => 'мм', 'out_factor' => 1000, 'check_rule' => 'range=0.002..2', 'cost' => 2, 'status' => 'verified',
    ],
];
$config = ['assume_cost' => 2, 'near' => 40, 'digits' => 3];
$library = new EngineeringMethodLibrary($shaftMethods, $config, $units, $aliases);
$libraryMethods = $library->methods();
methodCheck(array_column($libraryMethods, 'id') === ['shaft_torsion', 'shaft_power'], 'Methods must be ordered by cost then id.');

$selectInputText = 'Найти диаметр вала при крутящем моменте 200 Н·м';
$selection = $library->select('engineering', 'technology', $selectInputText);
methodCheck($selection['considered'] === 2 && $selection['full'] !== null && $selection['partial'] === null, 'Complete shaft torsion method must be selected.');
$choice = $selection['full'];
methodCheck($choice['method']['id'] === 'shaft_torsion', 'Lower-cost shaft method must win.');
methodCheck(count($choice['inputs']) === 1 && $choice['inputs'][0]['sym'] === 'T' && $choice['inputs'][0]['si'] === 200.0, 'Torque input must bind by dimension.');
methodCheck($choice['params'][0]['sym'] === 'tau' && $choice['params'][0]['value'] === 25000000.0 && $choice['params'][0]['note'] !== '', 'Default assumption must be reported explicitly.');
methodCheck($choice['cost'] === 3 && $choice['need'] === [], 'Cost must include assumptions and need must be empty.');

$calculated = $library->run($choice);
methodCheck($calculated['ok'] === true && abs($calculated['value_si'] - 0.03441) < 0.0001, 'Shaft torsion must evaluate in base units.');
methodCheck($calculated['value'] === 34.4 && $calculated['unit'] === 'мм', 'Display value must be converted and rounded to three significant digits.');
methodCheck($calculated['check_ok'] === true && $calculated['check'] === '0.002..2', 'Range check must pass for the shaft diameter.');

$partialSelection = $library->select('engineering', 'technology', 'Найти диаметр вала');
methodCheck($partialSelection['full'] === null && $partialSelection['partial'] !== null, 'Missing input must yield a partial choice.');
methodCheck($partialSelection['partial']['method']['id'] === 'shaft_torsion' && $partialSelection['partial']['need'][0]['sym'] === 'T', 'Partial choice must list missing symbol.');
methodCheck($partialSelection['partial']['need'][0]['unit'] === 'Н·м', 'Partial need must carry expected unit.');
$avoided = $library->select('engineering', 'technology', 'Найти диаметр вала при изгибе, момент 200 Н·м');
methodCheck($avoided['considered'] === 0 && $avoided['full'] === null && $avoided['partial'] === null, 'Avoid words must exclude methods.');

$tieMethods = [
    [
        'id' => 'a_high', 'kinds' => '*', 'branch' => '*', 'goal' => 'мощн', 'avoid' => '', 'inputs' => 'P=Вт=мощн',
        'params' => '', 'cond' => '', 'formula' => 'P', 'out_unit' => 'Вт', 'out_factor' => 1, 'check_rule' => '', 'cost' => 5, 'status' => 'verified',
    ],
    [
        'id' => 'b_low', 'kinds' => '*', 'branch' => '*', 'goal' => 'мощн', 'avoid' => '', 'inputs' => 'P=Вт=мощн',
        'params' => '', 'cond' => '', 'formula' => 'P', 'out_unit' => 'Вт', 'out_factor' => 1, 'check_rule' => '', 'cost' => 3, 'status' => 'verified',
    ],
    [
        'id' => 'c_assume', 'kinds' => '*', 'branch' => '*', 'goal' => 'мощн', 'avoid' => '', 'inputs' => 'P=Вт=мощн',
        'params' => 'k=1.2==запас', 'cond' => '', 'formula' => 'P*k', 'out_unit' => 'Вт', 'out_factor' => 1, 'check_rule' => '', 'cost' => 2, 'status' => 'verified',
    ],
    [
        'id' => 'd_retired', 'kinds' => '*', 'branch' => '*', 'goal' => 'мощн', 'avoid' => '', 'inputs' => '',
        'params' => '', 'cond' => '', 'formula' => '1', 'out_unit' => '', 'out_factor' => 1, 'check_rule' => '', 'cost' => 1, 'status' => 'retired',
    ],
    [
        'id' => 'e_more', 'kinds' => '*', 'branch' => '*', 'goal' => 'мощн', 'avoid' => '', 'inputs' => 'P=Вт=мощн|U=В=напряж',
        'params' => '', 'cond' => '', 'formula' => 'P/U', 'out_unit' => 'А', 'out_factor' => 1, 'check_rule' => '', 'cost' => 3, 'status' => 'verified',
    ],
];
$tieLibrary = new EngineeringMethodLibrary($tieMethods, $config, $units, $aliases);
methodCheck(array_column($tieLibrary->methods(), 'id') === ['c_assume', 'b_low', 'e_more', 'a_high'], 'Retired method must be excluded and costs ordered.');
$tieSelection = $tieLibrary->select('engineering', 'technology', 'Мощность 10 кВт при напряжении 380 В');
methodCheck($tieSelection['full'] !== null && $tieSelection['full']['method']['id'] === 'e_more', 'Equal cost must prefer the method with more bound inputs.');
methodCheck(abs($tieSelection['full']['cost'] - 3.0) < 1e-9, 'Tie winner cost must be reported.');

$threePhase = [
    [
        'id' => 'motor_current_3ph', 'kinds' => 'engineering|design', 'branch' => '*', 'goal' => 'ток', 'avoid' => '',
        'inputs' => 'P=Вт=мощн|U=В=напряж', 'params' => 'cosphi=0.85==коэффициент мощности|eta=0.88==КПД двигателя',
        'cond' => 'U>=300', 'formula' => 'P/(3^(1/2)*U*cosphi*eta)', 'out_unit' => 'А', 'out_factor' => 1,
        'check_rule' => 'range=0.001..100000', 'cost' => 1, 'status' => 'verified',
    ],
    [
        'id' => 'current_1ph', 'kinds' => 'engineering|design', 'branch' => '*', 'goal' => 'ток', 'avoid' => '',
        'inputs' => 'P=Вт=мощн|U=В=напряж', 'params' => 'cosphi=0.95==коэффициент мощности', 'cond' => 'U<300',
        'formula' => 'P/(U*cosphi)', 'out_unit' => 'А', 'out_factor' => 1, 'check_rule' => 'range=0.001..100000', 'cost' => 1, 'status' => 'verified',
    ],
];
$threePhaseLibrary = new EngineeringMethodLibrary($threePhase, $config, $units, $aliases);
$threePhaseChoice = $threePhaseLibrary->select('engineering', 'technology', 'Ток двигателя, мощность 10 кВт, напряжение 380 В');
methodCheck($threePhaseChoice['full'] !== null && $threePhaseChoice['full']['method']['id'] === 'motor_current_3ph', 'Precondition U>=300 must select three-phase method.');
$threePhaseRun = $threePhaseLibrary->run($threePhaseChoice['full']);
methodCheck($threePhaseRun['ok'] === true && abs($threePhaseRun['value_si'] - 20.31) < 0.02 && $threePhaseRun['unit'] === 'А', 'Three-phase current must calculate from explicit assumptions.');
$singlePhaseChoice = $threePhaseLibrary->select('engineering', 'technology', 'Ток двигателя, мощность 10 кВт, напряжение 220 В');
methodCheck($singlePhaseChoice['full'] !== null && $singlePhaseChoice['full']['method']['id'] === 'current_1ph', 'Precondition U<300 must select single-phase method.');
$singlePhaseRun = $threePhaseLibrary->run($singlePhaseChoice['full']);
methodCheck($singlePhaseRun['ok'] === true && $singlePhaseRun['value'] === 47.8 && $singlePhaseRun['unit'] === 'А', 'Single-phase current must round to three significant digits.');

$badChoiceRun = $library->run(['method' => ['formula' => '1 / 0'], 'vars' => [], 'params' => []]);
methodCheck($badChoiceRun['ok'] === false && isset($badChoiceRun['error']), 'Calculation error must return explicit failure without throwing.');
methodCheck(EngineeringMethodLibrary::round(0.0) === 0.0 && EngineeringMethodLibrary::round(0.0123456) === 0.0123 && EngineeringMethodLibrary::round(1234.0, 2) === 1234.0, 'Significant rounding must handle zero, fractions and large values.');
$libraryQuantities = $library->quantities('5 кВт и 2 Н·м');
methodCheck(count($libraryQuantities) === 2 && $libraryQuantities[0]['si'] === 5000.0, 'Library quantities must delegate to the extractor.');
$libraryRound = $library->analyze(['operation' => 'round', 'value' => 34.41, 'digits' => 3]);
methodCheck($libraryRound['result'] === 34.4 && $libraryRound['format'] === EngineeringMethodLibrary::FORMAT && $libraryRound['sql_used'] === false, 'Library report must expose versioned round operation.');

$libraryBadChoice = false;
try {
    $library->run(['vars' => [], 'params' => []]);
} catch (InvalidArgumentException) {
    $libraryBadChoice = true;
}
methodCheck($libraryBadChoice, 'Run without method map must be rejected.');
$libraryBadOperation = false;
try {
    $library->analyze(['operation' => 'unknown']);
} catch (InvalidArgumentException) {
    $libraryBadOperation = true;
}
methodCheck($libraryBadOperation, 'Unknown method library operation must be rejected.');
$libraryBadField = false;
try {
    $library->analyze(['operation' => 'methods', 'extra' => 1]);
} catch (InvalidArgumentException) {
    $libraryBadField = true;
}
methodCheck($libraryBadField, 'Unknown method library field must be rejected.');

// ── Method determinization ──────────────────────────────────────────────────
$quantityWords = [
    ['stem' => 'диаметр', 'unit' => 'м', 'shown' => 'мм', 'factor' => 1000],
    ['stem' => 'радиус', 'unit' => 'м', 'shown' => 'мм', 'factor' => 1000],
    ['stem' => 'толщин', 'unit' => 'м', 'shown' => 'мм', 'factor' => 1000],
    ['stem' => 'длин', 'unit' => 'м', 'shown' => 'мм', 'factor' => 1000],
    ['stem' => 'высот', 'unit' => 'м', 'shown' => 'м', 'factor' => 1],
    ['stem' => 'ширин', 'unit' => 'м', 'shown' => 'мм', 'factor' => 1000],
    ['stem' => 'прогиб', 'unit' => 'м', 'shown' => 'мм', 'factor' => 1000],
    ['stem' => 'напор', 'unit' => 'м', 'shown' => 'м', 'factor' => 1],
    ['stem' => 'крутящ', 'unit' => 'Н·м', 'shown' => 'Н·м', 'factor' => 1],
    ['stem' => 'момент', 'unit' => 'Н·м', 'shown' => 'Н·м', 'factor' => 1],
    ['stem' => 'мощн', 'unit' => 'Вт', 'shown' => 'кВт', 'factor' => 0.001],
    ['stem' => 'сил', 'unit' => 'Н', 'shown' => 'кН', 'factor' => 0.001],
    ['stem' => 'усили', 'unit' => 'Н', 'shown' => 'кН', 'factor' => 0.001],
    ['stem' => 'нагруз', 'unit' => 'Н', 'shown' => 'кН', 'factor' => 0.001],
    ['stem' => 'давлен', 'unit' => 'Па', 'shown' => 'МПа', 'factor' => 0.000001],
    ['stem' => 'напряжен', 'unit' => 'Па', 'shown' => 'МПа', 'factor' => 0.000001],
    ['stem' => 'модуль', 'unit' => 'Па', 'shown' => 'ГПа', 'factor' => 0.000000001],
    ['stem' => 'скорост', 'unit' => 'м/с', 'shown' => 'м/с', 'factor' => 1],
    ['stem' => 'частот', 'unit' => 'об/мин', 'shown' => 'об/мин', 'factor' => 1],
    ['stem' => 'врем', 'unit' => 'с', 'shown' => 'с', 'factor' => 1],
    ['stem' => 'масс', 'unit' => 'кг', 'shown' => 'кг', 'factor' => 1],
    ['stem' => 'плотност', 'unit' => 'кг/м³', 'shown' => 'кг/м³', 'factor' => 1],
    ['stem' => 'энерги', 'unit' => 'Дж', 'shown' => 'кДж', 'factor' => 0.001],
    ['stem' => 'теплот', 'unit' => 'Дж', 'shown' => 'кДж', 'factor' => 0.001],
    ['stem' => 'работ', 'unit' => 'Дж', 'shown' => 'кДж', 'factor' => 0.001],
    ['stem' => 'ток', 'unit' => 'А', 'shown' => 'А', 'factor' => 1],
    ['stem' => 'сопротивлен', 'unit' => 'Ом', 'shown' => 'Ом', 'factor' => 1],
    ['stem' => 'площад', 'unit' => 'м²', 'shown' => 'см²', 'factor' => 10000],
    ['stem' => 'объём', 'unit' => 'м³', 'shown' => 'л', 'factor' => 1000],
    ['stem' => 'расход', 'unit' => 'м³/с', 'shown' => 'м³/ч', 'factor' => 3600],
    ['stem' => 'подач', 'unit' => 'м³/с', 'shown' => 'м³/ч', 'factor' => 3600],
    ['stem' => 'температур', 'unit' => '°C', 'shown' => '°C', 'factor' => 1],
];
$symbolHints = [
    'T' => 'Н·м', 'M' => 'Н·м', 'Mk' => 'Н·м', 'P' => 'Вт', 'N' => 'Вт', 'F' => 'Н', 'n' => 'об/мин', 'Q' => 'м³/с',
    'H' => 'м', 'U' => 'В', 'I' => 'А', 'R' => 'Ом', 'm' => 'кг', 'v' => 'м/с', 'p' => 'Па', 't' => 'с',
    'd' => 'м', 'D' => 'м', 'L' => 'м', 'l' => 'м', 's' => 'м', 'h' => 'м', 'b' => 'м', 'A' => 'м²', 'V' => 'м³', 'E' => 'Па',
];
$constants = [
    ['id' => 'tau_steel', 'syms' => 'tau|tauk|taudop', 'words' => 'касательн|кручен|срез', 'value' => 25000000, 'unit' => 'МПа', 'note_ru' => 'допускаемое касательное напряжение (сталь 45, 20–30 МПа)'],
    ['id' => 'sigma_steel', 'syms' => 'sigma|sigmadop|sigmap', 'words' => 'растяж|допуска|допусти|напряжен', 'value' => 120000000, 'unit' => 'МПа', 'note_ru' => 'допускаемое нормальное напряжение (сталь 45, 100–160 МПа)'],
    ['id' => 'g', 'syms' => 'g', 'words' => 'ускорен+свободн', 'value' => 9.81, 'unit' => 'м/с²', 'note_ru' => 'ускорение свободного падения'],
    ['id' => 'rho_water', 'syms' => 'rho', 'words' => 'плотност', 'value' => 1000, 'unit' => 'кг/м³', 'note_ru' => 'плотность воды'],
    ['id' => 'c_water', 'syms' => 'c', 'words' => 'теплоёмк|теплоемк', 'value' => 4190, 'unit' => 'Дж/(кг·°C)', 'note_ru' => 'удельная теплоёмкость воды'],
    ['id' => 'e_steel', 'syms' => 'E', 'words' => 'упругост|модуль', 'value' => 210000000000, 'unit' => 'ГПа', 'note_ru' => 'модуль упругости стали'],
    ['id' => 'eta', 'syms' => 'eta', 'words' => 'кпд|коэффициент полезного', 'value' => 0.85, 'unit' => '', 'note_ru' => 'КПД (типичный для механического привода)'],
    ['id' => 'k_safety', 'syms' => 'k|ks|n_t', 'words' => 'запас', 'value' => 1.5, 'unit' => '', 'note_ru' => 'коэффициент запаса прочности'],
];
$unitDims = [
    'м' => 'm=1', 'кг' => 'kg=1', 'с' => 's=1', 'А' => 'A=1', 'К' => 'K=1', '°C' => 'K=1',
    'м²' => 'm=2', 'м³' => 'm=3', 'м/с' => 'm=1,s=-1', 'м/с²' => 'm=1,s=-2', 'кг/м³' => 'kg=1,m=-3',
    'Н' => 'kg=1,m=1,s=-2', 'Па' => 'kg=1,m=-1,s=-2', 'Дж' => 'kg=1,m=2,s=-2', 'Вт' => 'kg=1,m=2,s=-3',
    'Н·м' => 'kg=1,m=2,s=-2', 'В' => 'kg=1,m=2,s=-3,A=-1', 'Ом' => 'kg=1,m=2,s=-3,A=-2', 'об/мин' => 's=-1', 'Гц' => 's=-1',
    'рад/с' => 's=-1', 'Дж/(кг·°C)' => 'm=2,s=-2,K=-1', 'Н/м' => 'kg=1,s=-2', 'л' => 'm=3',
];
$determinizerConfig = [
    'greek' => 'τ=tau|σ=sigma|ρ=rho|η=eta|ω=omega|φ=phi|μ=mu|α=alpha|β=beta|γ=gamma|λ=lambda|ε=eps|ν=nu|θ=theta|Δ=delta|δ=delta',
    'where' => 'где',
    'repaired' => 'показатель исправлен по размерности',
    'dims_bad' => 'размерность формулы не сходится с искомой величиной — формула отклонена',
    'units_ok' => 'размерность проверена',
];
$determinizer = new EngineeringMethodDeterminizer($quantityWords, $symbolHints, $constants, $unitDims, $determinizerConfig, $units, $aliases);

$modelText = <<<'MODEL'
Формула: $d = \sqrt[3]{\frac{16 \cdot T}{\pi \cdot [\tau]}}$, где T — крутящий момент, [τ] — допускаемое напряжение.
MODEL;
$taskText = 'Найти диаметр вала при крутящем моменте 200 Н·м';
$determinized = $determinizer->run($modelText, $taskText);
methodCheck($determinized['ok'] === true, 'Shaft formula from model text must determinize: ' . json_encode($determinized, JSON_UNESCAPED_UNICODE));
methodCheck($determinized['lhs'] === 'd' && $determinized['dims_ok'] === true && $determinized['repaired'] === false, 'Determinized formula must report lhs and dimension check.');
methodCheck(count($determinized['inputs']) === 1 && $determinized['inputs'][0]['sym'] === 'T' && $determinized['inputs'][0]['si'] === 200.0, 'Torque must bind to the task quantity.');
methodCheck(count($determinized['params']) === 1 && $determinized['params'][0]['sym'] === 'tau' && $determinized['params'][0]['value'] === 25000000.0, 'Unbound torque strength must come from checked constants.');
methodCheck($determinized['unit'] === 'мм' && $determinized['value'] === 34.4 && abs($determinized['value_si'] - 0.03441) < 0.0001, 'Determinized result must convert to display units.');
methodCheck(str_contains($determinized['formula_ru'], '∛') && str_contains($determinized['formula_ru'], 'π') && str_contains($determinized['formula_ru'], '·'), 'Human formula must use root, pi and middle-dot notation.');
methodCheck(!str_contains($determinized['expr'], '\\') && !str_contains($determinized['expr'], 'τ') && str_contains($determinized['expr'], 'tau'), 'Evaluator expression must contain normalized names only.');

$equations = $determinizer->equations($modelText);
methodCheck(count($equations) === 1 && $equations[0]['lhs'] === 'd' && str_contains($equations[0]['src'], 'sqrt'), 'Equations must preserve source text and lhs.');
$meanings = $determinizer->meanings($modelText);
methodCheck($meanings['T'] === 'крутящий момент' && $meanings['tau'] === 'допускаемое напряжение.' && !array_key_exists('d', $meanings), 'Meanings must parse symbols after where word.');

$normalized = $determinizer->normalize('$x = \frac{16 \cdot M}{\pi \cdot [\tau]}$');
methodCheck(str_contains($normalized, '16*M') && str_contains($normalized, 'pi') && str_contains($normalized, 'tau'), 'Normalizer must expand LaTeX, dots, brackets and implicit multiplication.');
methodCheck(str_contains($determinizer->normalize('\sqrt{x^2}'), '^(1/2)'), 'Square root must normalize to a half power.');
methodCheck(str_contains($determinizer->normalize('∛(V)'), '^(1/3)'), 'Cube root must normalize to a third power.');
methodCheck(str_contains($determinizer->normalize('16M'), '16*M'), 'Adjacent number and symbol must get explicit multiplication.');
methodCheck(str_contains($determinizer->normalize('\pi[\tau]'), 'pi*tau'), 'Adjacent greek symbols must get explicit multiplication.');
methodCheck($determinizer->pretty('T', 'P*60/(2*pi*n)') === 'T = P·60 / (2·π·n)', 'Pretty formula must render multiplication and division.');

$chainModel = <<<'MODEL'
a = F / m
t = v / a
где F — сила, m — масса, a — ускорение, v — скорость, t — время
MODEL;
$chainTask = 'Найти время разгона, если сила 100 Н, масса 50 кг, скорость 10 м/с';
$chained = $determinizer->run($chainModel, $chainTask);
methodCheck($chained['ok'] === true && $chained['lhs'] === 't', 'Chained formula answer must solve the target symbol: ' . json_encode($chained, JSON_UNESCAPED_UNICODE));
methodCheck(str_contains($chained['expr'], '(F/m)'), 'Chained symbol must be substituted into rhs.');
methodCheck($chained['value_si'] === 5.0 && $chained['unit'] === 'с', 'Chain calculation must bind F, m and v by dimension.');
$mappedTypes = array_column($chained['inputs'], 'sym');
sort($mappedTypes);
methodCheck($mappedTypes === ['F', 'm', 'v'], 'All chained inputs must be reported.');

$noFormula = $determinizer->run('Просто текст без формулы.', 'Найти диаметр');
methodCheck($noFormula['ok'] === false && $noFormula['reason'] === 'no_formula', 'Text without equality must fail with no_formula.');
$noBinding = $determinizer->run($modelText, 'Найти диаметр вала');
methodCheck($noBinding['ok'] === false && $noBinding['reason'] === 'no_binding' && $noBinding['need'][0]['sym'] === 'T', 'Missing task quantity must return explicit need.');
$evalFailure = $determinizer->run('$d = T / 0$', 'Найти диаметр, момент 10 Н·м');
methodCheck($evalFailure['ok'] === false && $evalFailure['reason'] === 'eval', 'Division by zero must be reported as eval failure.');
$dimsFailure = $determinizer->run('$d = T$', 'Найти диаметр, момент 10 Н·м');
methodCheck($dimsFailure['ok'] === false && $dimsFailure['reason'] === 'dims' && isset($dimsFailure['got'], $dimsFailure['want']), 'Dimension mismatch must be rejected with got and want.');

$repairModel = '$d = \sqrt{V}$, где V — объём';
$repairTask = 'Найти диаметр вала, объём 0.001 м³';
$repaired = $determinizer->run($repairModel, $repairTask);
methodCheck($repaired['ok'] === true && $repaired['repaired'] === true, 'Root degree must be repaired by dimension: ' . json_encode($repaired, JSON_UNESCAPED_UNICODE));
methodCheck(abs($repaired['value_si'] - 0.1) < 1e-9 && $repaired['unit'] === 'мм' && $repaired['value'] === 100.0, 'Repaired cube root of 0.001 m³ must equal 0.1 m.');
methodCheck(str_contains($repaired['formula_ru'], '∛'), 'Repaired formula must be displayed with cube root.');

$symbolFallback = $determinizer->run('$x = P$', 'Мощность 2 кВт, найти x'. "\n" . 'где P — мощность');
methodCheck($symbolFallback['ok'] === true && $symbolFallback['value_si'] === 2000.0 && $symbolFallback['inputs'][0]['sym'] === 'P', 'Unbound symbol may resolve through symbol hints and task words.');

$prettyReport = $determinizer->analyze(['operation' => 'pretty', 'lhs' => 'd', 'expr' => '(x)^(1/3)']);
methodCheck($prettyReport['result'] === 'd = ∛(x)' && $prettyReport['format'] === EngineeringMethodDeterminizer::FORMAT && $prettyReport['sql_used'] === false, 'Determinizer report must expose versioned pretty operation.');
$roundReport = $determinizer->analyze(['operation' => 'round', 'value' => 0.0123456]);
methodCheck($roundReport['result'] === 0.0123, 'Determinizer round must use three significant digits by default.');
$normalizeReport = $determinizer->analyze(['operation' => 'normalize', 'text' => '\frac{a}{b}']);
methodCheck($normalizeReport['result'] === '((a)/(b))', 'Normalize report must return expression.');
$equationsReport = $determinizer->analyze(['operation' => 'equations', 'text' => 'x = 2 * y']);
methodCheck(count($equationsReport['result']) === 1 && $equationsReport['result'][0]['lhs'] === 'x', 'Equations report must return parsed formulas.');
$meaningsReport = $determinizer->analyze(['operation' => 'meanings', 'text' => 'где a — сила тока']);
methodCheck($meaningsReport['result'] === ['a' => 'сила тока'], 'Meanings report must parse explanations.');
$overrideReport = $determinizer->analyze([
    'operation' => 'round', 'value' => 1.23456, 'digits' => 2,
    'symbol_hints' => ['P' => 'Вт'],
]);
methodCheck($overrideReport['result'] === 1.2, 'Determinizer data overrides must be accepted.');

$badDeterminizerOperation = false;
try {
    $determinizer->analyze(['operation' => 'unknown']);
} catch (InvalidArgumentException) {
    $badDeterminizerOperation = true;
}
methodCheck($badDeterminizerOperation, 'Unknown determinizer operation must be rejected.');
$badDeterminizerField = false;
try {
    $determinizer->analyze(['operation' => 'round', 'value' => 1, 'extra' => true]);
} catch (InvalidArgumentException) {
    $badDeterminizerField = true;
}
methodCheck($badDeterminizerField, 'Unknown determinizer field must be rejected.');
$missingModelText = false;
try {
    $determinizer->analyze(['operation' => 'run', 'model_text' => '$x = 1$']);
} catch (InvalidArgumentException) {
    $missingModelText = true;
}
methodCheck($missingModelText, 'Run must require task_text.');
$badMap = false;
try {
    new EngineeringMethodDeterminizer([], ['P' => 123]);
} catch (InvalidArgumentException) {
    $badMap = true;
}
methodCheck($badMap, 'Non-string map value must be rejected.');

// ── Runtime registration and cycle ──────────────────────────────────────────
$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'cerebellum.quantity_extract',
    'cerebellum.method_library',
    'cerebellum.method_determinize',
] as $procedureId) {
    methodCheck(in_array($procedureId, $ids, true), 'New procedure must be registered: ' . $procedureId);
}
$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'engineering-methods-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run quantity, method library and determinizer procedures through one runtime'],
    'procedures' => [
        [
            'procedure_id' => 'cerebellum.quantity_extract',
            'input' => ['operation' => 'extract', 'units' => $units, 'aliases' => $aliases, 'text' => '200 Н·м и 3 кВт'],
        ],
        [
            'procedure_id' => 'cerebellum.method_library',
            'input' => [
                'operation' => 'select', 'methods' => $shaftMethods, 'config' => $config,
                'units' => $units, 'aliases' => $aliases,
                'kind' => 'engineering', 'path' => 'technology', 'text' => $selectInputText,
            ],
        ],
        [
            'procedure_id' => 'cerebellum.method_determinize',
            'input' => [
                'operation' => 'run', 'model_text' => $modelText, 'task_text' => $taskText,
                'quantity_words' => $quantityWords, 'symbol_hints' => $symbolHints, 'constants' => $constants,
                'unit_dims' => $unitDims, 'config' => $determinizerConfig, 'units' => $units, 'aliases' => $aliases,
            ],
        ],
    ],
]);
methodCheck(count($cycle['procedures']) === 3, 'Runtime cycle must report all three procedures.');
foreach ($cycle['procedures'] as $report) {
    methodCheck($report['status'] === 'COMPLETED', 'New procedure must complete: ' . $report['procedure_id']);
}
methodCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'Cycle must preserve non-promotion and no external action.');
methodCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure new procedures must not fabricate memory proposals.');

echo "PASS: quantity extraction, method library and method determinization capability fixtures.\n";
