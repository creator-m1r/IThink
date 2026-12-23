<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\ExpressionEvaluator;
use IThink\AgiPhp\Brain\FrontalLobe\DynamicsSceneSimulator;
use IThink\AgiPhp\Brain\FrontalLobe\PurposeRoleMatcher;
use IThink\AgiPhp\Brain\TemporalLobe\KnowledgeInferenceEngine;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function expressionCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$evaluator = new ExpressionEvaluator();
expressionCheck(abs(ExpressionEvaluator::evaluate('2 + 3 * 4') - 14.0) < 1e-12, 'Multiplication must have precedence over addition.');
expressionCheck(abs(ExpressionEvaluator::evaluate('(2 + 3) * 4') - 20.0) < 1e-12, 'Parentheses must override precedence.');
expressionCheck(abs(ExpressionEvaluator::evaluate('2 ^ 3 ^ 2') - 512.0) < 1e-12, 'Power must be right-associative.');
expressionCheck(abs(ExpressionEvaluator::evaluate('a * b + min(1, 2)', ['a' => 2.5, 'b' => 4])) - 11.0 < 1e-12, 'Variables and min function must evaluate.');
expressionCheck(abs(ExpressionEvaluator::evaluate('pi') - M_PI) < 1e-12, 'Pi constant must evaluate.');
expressionCheck(ExpressionEvaluator::evaluate('round(2.5)') === 3.0 && ExpressionEvaluator::evaluate('round(-2.5)') === -2.0, 'Round must follow floor(x+0.5) semantics.');
expressionCheck(ExpressionEvaluator::evaluate('floor(2.9)') === 2.0 && ExpressionEvaluator::evaluate('ceil(2.1)') === 3.0 && ExpressionEvaluator::evaluate('abs(-3)') === 3.0, 'Floor, ceil and abs must evaluate.');
expressionCheck(abs(ExpressionEvaluator::evaluate('sin(30)') - 0.5) < 1e-12 && abs(ExpressionEvaluator::evaluate('cos(60)') - 0.5) < 1e-12, 'Trigonometric functions must use degrees.');
expressionCheck(ExpressionEvaluator::evaluate('step(0)') === 0.0 && ExpressionEvaluator::evaluate('step(2)') === 1.0, 'Step function must test positivity.');
expressionCheck(ExpressionEvaluator::evaluate('ifz(0, 5)') === 5.0 && ExpressionEvaluator::evaluate('ifz(2, 5)') === 2.0, 'ifz must fall back only for non-positive input.');
expressionCheck(ExpressionEvaluator::evaluate('tab(0.5, 0, 0, 1, 10)') === 5.0, 'Table function must interpolate linearly.');
expressionCheck(ExpressionEvaluator::evaluate('tab(-1, 0, 0, 1, 10)') === 0.0 && ExpressionEvaluator::evaluate('tab(2, 0, 0, 1, 10)') === 10.0, 'Table function must clamp outside nodes.');
expressionCheck(ExpressionEvaluator::evaluate('x = 2 + 3') === 5.0, 'Assignment prefix must evaluate right side.');
expressionCheck(ExpressionEvaluator::evaluate('-2 ^ 2') === 4.0, 'Unary minus binds inside atom before power as in source grammar.');
$divZero = false;
try {
    ExpressionEvaluator::evaluate('1 / 0');
} catch (InvalidArgumentException) {
    $divZero = true;
}
expressionCheck($divZero, 'Division by zero must be rejected.');
$nonFinite = false;
try {
    ExpressionEvaluator::evaluate('sqrt(-1)');
} catch (InvalidArgumentException) {
    $nonFinite = true;
}
expressionCheck($nonFinite, 'Non-finite result must be rejected.');
$badSyntax = false;
try {
    ExpressionEvaluator::evaluate('2 +');
} catch (InvalidArgumentException) {
    $badSyntax = true;
}
expressionCheck($badSyntax, 'Incomplete formula must be rejected.');
$unknownFn = false;
try {
    ExpressionEvaluator::evaluate('foo(1)');
} catch (InvalidArgumentException) {
    $unknownFn = true;
}
expressionCheck($unknownFn, 'Unknown function must be rejected.');
$badArity = false;
try {
    ExpressionEvaluator::evaluate('ifz(1)');
} catch (InvalidArgumentException) {
    $badArity = true;
}
expressionCheck($badArity, 'Wrong function arity must be rejected.');
expressionCheck(ExpressionEvaluator::names('a + b * pi + max(a, c)') === ['a', 'b', 'c'], 'Name extraction must exclude functions and pi, preserving order.');
ExpressionEvaluator::validate('a + b * 2', ['a', 'b']);
$missingName = false;
try {
    ExpressionEvaluator::validate('a + c', ['a', 'b']);
} catch (InvalidArgumentException) {
    $missingName = true;
}
expressionCheck($missingName, 'Validation must reject undeclared variable.');
$exprReport = $evaluator->analyze(['operation' => 'evaluate', 'expr' => 'a + 1', 'vars' => ['a' => 4]]);
expressionCheck($exprReport['format'] === ExpressionEvaluator::FORMAT && $exprReport['result'] === 5.0 && $exprReport['eval_used'] === false, 'Expression report must expose exact result without eval.');

$matcher = new PurposeRoleMatcher();
$quantityLexicon = ['one' => [1, 1], 'several' => [2, 6], 'group' => [10, 60], 'many' => [20, 2000], 'sam' => [1, 1]];
$heads = [
    'thing:people' => 'people',
    'good:box' => 'box',
    'thing:vehicle' => 'vehicle',
    'thing:truck' => 'truck',
    'thing:bus' => 'bus',
    'thing:bike' => 'bike',
    'thing:taxi' => 'taxi',
    'act:transport' => 'transport people',
];
$requirements = $matcher->requirements(
    ['several', 'people', 'city', 'for'],
    ['thing:people'],
    [],
    $quantityLexicon,
    ['for'],
    ['sam'],
    $heads
);
expressionCheck($requirements === ['concepts' => ['thing:people'], 'range' => [2, 6], 'words' => ['city']], 'Requirements must derive range and condition words excluding stop and concept heads.');
$numberedRequirements = $matcher->requirements(
    ['sam', 'people'],
    ['thing:people'],
    [12],
    $quantityLexicon,
    [],
    ['sam'],
    $heads
);
expressionCheck($numberedRequirements['range'] === [12, 12] && $numberedRequirements['words'] === ['sam'], 'Explicit number must override quantity and retain declared condition quantity lemma.');
$fractionRequirements = $matcher->requirements(['people'], [], [[3, 2], [5, 1]], $quantityLexicon, [], [], $heads);
expressionCheck($fractionRequirements['range'] === [5, 5], 'Last positive number must set range; fractions must convert.');
expressionCheck(PurposeRoleMatcher::needOf([2, 6]) === 4 && PurposeRoleMatcher::needOf([5, 5]) === 5, 'Need must use midpoint or exact range value.');
$fullPlan = PurposeRoleMatcher::plan(12, 6);
expressionCheck($fullPlan['units'] === 2 && abs($fullPlan['util'] - 1.0) < 1e-12 && $fullPlan['pct'] === 100 && $fullPlan['verdict'] === 'efficient', 'Plan must compute units and utilization.');
expressionCheck(PurposeRoleMatcher::plan(12, 50)['verdict'] === 'empty', 'Low utilization must yield empty verdict.');
expressionCheck(PurposeRoleMatcher::plan(10, 20)['verdict'] === 'half', 'Medium utilization must yield half verdict.');
expressionCheck(PurposeRoleMatcher::plan(100, 1)['verdict'] === 'many_units', 'Many units with full utilization must yield many_units verdict.');
expressionCheck(PurposeRoleMatcher::say(['people', 1]) === '1' && PurposeRoleMatcher::say(['people', 6]) === 'up to 6' && PurposeRoleMatcher::say(['people', null]) === 'people', 'Say must format numeric caps and text.');

$purposeOf = [
    'thing:truck' => ['act:transport' => ['capacity' => [null, 40], 'object' => ['people, cargo', null], 'role:condition' => ['city roads', null]]],
    'thing:bus' => ['act:transport' => ['capacity' => [null, 60], 'object' => ['people', null]]],
    'thing:bike' => ['act:transport' => ['capacity' => [null, 1], 'object' => ['people', null]]],
    'thing:taxi' => ['act:transport' => ['capacity' => [null, 4], 'object' => ['people', null], 'comfort' => ['high', null]]],
];
$isa = ['thing:truck' => ['thing:vehicle'], 'thing:bus' => ['thing:vehicle'], 'thing:bike' => ['thing:vehicle'], 'thing:taxi' => ['thing:vehicle']];
$purposeData = ['purpose_of' => $purposeOf, 'heads' => $heads, 'isa' => $isa];
$req = ['concepts' => ['thing:people'], 'range' => [12, 12], 'words' => ['city']];
$truckFit = $matcher->fit('thing:truck', $req, $purposeData);
expressionCheck($truckFit['score'] === 3.9 && $truckFit['act'] === 'act:transport' && $truckFit['missing'] === [], 'Truck fit must combine capacity plan, target concept and condition word.');
expressionCheck($truckFit['why']['capacity'] === ['units' => 1, 'util' => 0.3, 'pct' => 30, 'verdict' => 'half'], 'Capacity role explanation must include plan.');
expressionCheck($truckFit['why']['object'] === 'people, cargo' && $truckFit['why']['role:condition'] === 'city roads', 'Target and condition explanations must retain role values.');
$busFit = $matcher->fit('thing:bus', $req, $purposeData);
expressionCheck($busFit['score'] === 2.6 && isset($busFit['missing']['capacity']) && $busFit['missing']['capacity']['verdict'] === 'empty', 'Low utilization must mark capacity missing.');
$emptyFit = $matcher->fit('thing:unknown', $req, $purposeData);
expressionCheck($emptyFit === ['score' => 0.0, 'act' => null, 'why' => [], 'missing' => []], 'Unknown entity without purpose must yield neutral fit.');
$ranked = $matcher->choose('thing:vehicle', $req, $purposeData);
expressionCheck(array_column($ranked, 'id') === ['thing:truck', 'thing:taxi', 'thing:bike', 'thing:bus'], 'Choose must rank species by fit score descending.');

$compare = $matcher->compare('thing:truck', 'thing:taxi', $purposeData, ['capacity' => 'Capacity', 'object' => 'Object', 'role:condition' => 'Condition', 'comfort' => 'Comfort']);
expressionCheck(count($compare) === 2, 'Compare must report differing roles present in both same-action purposes.');
expressionCheck($compare[0] === ['role' => 'capacity', 'title' => 'Capacity', 'a' => 'up to 40', 'b' => 'up to 4', 'act' => 'act:transport'], 'Compare must format numeric role values in title order.');
expressionCheck($compare[1] === ['role' => 'object', 'title' => 'Object', 'a' => 'people, cargo', 'b' => 'people', 'act' => 'act:transport'], 'Compare must include differing shared object role.');

$synthPurpose = ['purpose_of' => [
    'sp:base' => ['act:ride' => ['capacity' => [null, 60], 'object' => ['people', null], 'comfort' => ['luxury ride', null]]],
    'sp:alt' => ['act:ride' => ['capacity' => [null, 40], 'object' => ['people', null]]],
], 'heads' => ['act:ride' => 'ride people', 'thing:people' => 'people', 'sp:genus' => 'species', 'sp:base' => 'base', 'sp:alt' => 'alt'], 'isa' => ['sp:base' => ['sp:genus'], 'sp:alt' => ['sp:genus']]];
$synthReq = ['concepts' => ['thing:people'], 'range' => [12, 12], 'words' => ['luxury']];
$synthRanked = $matcher->choose('sp:genus', $synthReq, $synthPurpose);
expressionCheck(array_column($synthRanked, 'id') === ['sp:base', 'sp:alt'], 'Synthesis dataset must rank base above alternative.');
$synth = $matcher->synthesize('sp:genus', $synthReq, $synthPurpose);
expressionCheck($synth['base'] === 'sp:base' && $synth['note'] === 'hypothesis_borrow' && count($synth['borrow']) === 1 && $synth['borrow'][0]['role'] === 'capacity' && $synth['borrow'][0]['from'] === 'sp:alt', 'Synthesis must borrow missing role from best species that satisfies it.');
$fitsFully = $matcher->synthesize('sp:genus', ['concepts' => [], 'range' => [12, 12], 'words' => []], $synthPurpose);
expressionCheck($fitsFully['note'] === 'hypothesis_borrow' || $fitsFully['note'] === 'fits_fully' || $fitsFully['note'] === 'roles_missing', 'Synthesis must return explicit note code.');
$purposeInvalid = false;
try {
    $matcher->evaluate(['operation' => 'fit', 'id' => 'thing:truck', 'requirements' => $req, 'purpose_of' => ['x' => ['act' => ['r' => ['bad']]]], 'heads' => [], 'isa' => []]);
} catch (InvalidArgumentException) {
    $purposeInvalid = true;
}
expressionCheck($purposeInvalid, 'Malformed purpose role value must be rejected.');
$purposeReport = $matcher->evaluate(['operation' => 'plan', 'need' => 12, 'capacity' => 6]);
expressionCheck($purposeReport['format'] === PurposeRoleMatcher::FORMAT && $purposeReport['result']['units'] === 2, 'Purpose report must expose plan result.');

$inference = new KnowledgeInferenceEngine();
$inferInput = [
    'operation' => 'infer',
    'derived_source' => 'infer',
    'rules' => [
        ['id' => 'r:span', 'cond' => 'has=born,died', 'make' => 'calc=span;attr=lifespan'],
        ['id' => 'r:century', 'cond' => 'has=born', 'make' => 'calc=century;attr=century'],
        ['id' => 'r:domain', 'cond' => 'link=discovered|created', 'make' => 'calc=domain;attr=field'],
        ['id' => 'r:unknown', 'cond' => 'has=born', 'make' => 'calc=unknown;attr=nothing'],
    ],
    'props' => [
        ['entity' => 'e1', 'attr' => 'born', 'source' => 's1', 'y_from' => -287],
        ['entity' => 'e1', 'attr' => 'died', 'source' => 's1', 'y_from' => 212],
        ['entity' => 'e2', 'attr' => 'born', 'source' => 's1', 'y_from' => 1900],
        ['entity' => 'e2', 'attr' => 'died', 'source' => 's1', 'y_from' => 1950],
        ['entity' => 'e3', 'attr' => 'born', 'source' => 's1', 'y_from' => 2000],
        ['entity' => 'e3', 'attr' => 'died', 'source' => 's1', 'y_from' => 1990],
        ['entity' => 'e1', 'attr' => 'born', 'source' => 'infer', 'y_from' => 1],
    ],
    'links' => [
        ['a' => 'e2', 'rel' => 'discovered', 'b' => 'disc:math'],
        ['a' => 'e2', 'rel' => 'created', 'b' => 'disc:phys'],
    ],
    'sorts' => [
        ['item' => 'disc:math', 'axis' => 'domain', 'value' => 'math'],
        ['item' => 'disc:phys', 'axis' => 'domain', 'value' => 'physics'],
        ['item' => 'disc:phys', 'axis' => 'other', 'value' => 'ignored'],
    ],
    'conflicts' => [['kind' => 'prop', 'subject' => 'e2', 'attr' => 'died']],
];
$beforeInfer = $inferInput;
$inferred = $inference->analyze($inferInput);
expressionCheck($inferInput === $beforeInfer, 'Knowledge inference must not mutate input.');
$derived = $inferred['result']['derived'];
expressionCheck($inferred['result']['rules_applied'] === 4 && $inferred['result']['derived_count'] === 6, 'Inference must derive expected number of facts across rules.');
$derivedByKey = [];
foreach ($derived as $row) {
    $derivedByKey[$row['entity'] . '|' . $row['attr'] . '|' . $row['value']] = $row;
}
$e1Span = $derivedByKey['e1|lifespan|498'] ?? null;
expressionCheck($e1Span !== null && $e1Span['y_from'] === -287 && $e1Span['y_to'] === 212 && $e1Span['rule'] === 'r:span' && $e1Span['source'] === 'infer' && $e1Span['fact'] === -1, 'Span must account for no year zero and preserve provenance.');
$e1Century = $derivedByKey['e1|century|-3'] ?? null;
expressionCheck($e1Century !== null && $e1Century['y_from'] === -300 && $e1Century['y_to'] === -201, 'Negative year century must produce exact span.');
$e2Century = $derivedByKey['e2|century|19'] ?? null;
expressionCheck($e2Century !== null && $e2Century['y_from'] === 1801 && $e2Century['y_to'] === 1900, 'Positive year century must produce exact span.');
expressionCheck(!isset($derivedByKey['e2|lifespan|50']), 'Disputed attribute must block lifespan inference.');
expressionCheck(isset($derivedByKey['e3|century|20']) && !isset($derivedByKey['e3|lifespan|-10']), 'Invalid lifespan must not derive while century derives.');
expressionCheck(isset($derivedByKey['e2|field|math']) && isset($derivedByKey['e2|field|physics']), 'Domain rule must derive sorted domain values.');
expressionCheck(!isset($derivedByKey['e1|nothing|']) && !isset($derivedByKey['e1|century|1']), 'Derived source rows and unknown calculations must not feed inference.');
expressionCheck($inference->analyze($inferInput) === $inferred, 'Knowledge inference must be deterministic.');

$lawInput = [
    'operation' => 'match_laws',
    'rules' => ['by=name' => 'rule:name', 'by=terms' => 'rule:terms', 'by=author' => 'rule:author'],
    'laws' => [
        ['id' => 'law:gravity', 'name' => 'law of gravity', 'note' => 'Newton gravity'],
        ['id' => 'law:energy', 'name' => 'law of energy', 'note' => 'Joule energy'],
        ['id' => 'law:one', 'name' => 'alpha beta', 'note' => 'study alpha'],
        ['id' => 'law:two', 'name' => 'alpha gamma', 'note' => 'study alpha'],
    ],
    'ideas' => [
        ['id' => 'idea:radium', 'label' => 'Radium', 'scope' => 'concept'],
        ['id' => 'idea:g1', 'label' => 'Law of Gravity'],
        ['id' => 'idea:e1', 'label' => 'Energy law', 'genus_labels' => ['physics']],
        ['id' => 'idea:amb', 'label' => 'Alpha study', 'authors' => ['Beta']],
        ['id' => 'idea:new', 'label' => 'Unknown topic'],
    ],
];
$beforeLaw = $lawInput;
$lawResult = $inference->analyze($lawInput);
expressionCheck($lawInput === $beforeLaw, 'Law matching must not mutate input.');
expressionCheck($lawResult['result']['known_count'] === 3 && count($lawResult['result']['links']) === 3, 'Law matching must recognize name, terms and author-assisted ideas.');
$linksByIdea = [];
foreach ($lawResult['result']['links'] as $link) {
    $linksByIdea[$link['a']] = $link;
}
expressionCheck($linksByIdea['idea:g1'] === ['a' => 'idea:g1', 'rel' => 'same_as', 'b' => 'law:gravity', 'rule' => 'rule:name', 'source' => 'infer'], 'Exact normalized name must link by name rule.');
expressionCheck($linksByIdea['idea:e1']['b'] === 'law:energy' && $linksByIdea['idea:e1']['rule'] === 'rule:terms', 'Terms rule must match unique law.');
expressionCheck($linksByIdea['idea:amb']['b'] === 'law:one' && $linksByIdea['idea:amb']['rule'] === 'rule:author', 'Ambiguous terms must use author rule to choose law.');
$sortsByIdea = [];
foreach ($lawResult['result']['sorts'] as $sort) {
    $sortsByIdea[$sort['item']] = $sort;
}
expressionCheck($sortsByIdea['idea:radium']['value'] === 'known' && $sortsByIdea['idea:radium']['rule'] === 'world.concept' && !isset($linksByIdea['idea:radium']), 'Concept-scope idea must be known without law link.');
expressionCheck($sortsByIdea['idea:new']['value'] === 'new' && $sortsByIdea['idea:new']['basis'] === '' && $sortsByIdea['idea:new']['rule'] === 'law.none', 'Unmatched idea must be marked new.');
$badInfer = false;
try {
    $inference->analyze(['operation' => 'infer', 'rules' => [['id' => 'r', 'cond' => 'has=born', 'make' => 'calc=span']], 'props' => []]);
} catch (InvalidArgumentException) {
    $badInfer = true;
}
expressionCheck($badInfer, 'Inference rule without make attr must be rejected.');
$badLaw = false;
try {
    $inference->analyze(['operation' => 'match_laws', 'rules' => [], 'laws' => [['id' => 'x']], 'ideas' => []]);
} catch (InvalidArgumentException) {
    $badLaw = true;
}
expressionCheck($badLaw, 'Law without name must be rejected.');

$dynamics = new DynamicsSceneSimulator();
$dynamicsBase = [
    'scene' => [
        'id' => 'scene:fall',
        'env' => 'env:surface',
        'process' => 'proc:fall',
        'roles' => ['object' => 'concept:ball'],
        'set' => [],
        'dt' => 0.5,
        't_end' => 2,
    ],
    'environments' => ['env:surface' => ['parent' => null, 'params' => [['sym' => 'g', 'num' => 10, 'den' => 1]]]],
    'env_names' => ['env:surface' => 'surface'],
    'process_names' => ['proc:fall' => 'fall', 'proc:stop' => 'stopped'],
    'process_rules' => [
        'proc:fall' => [
            ['sym' => 'object.v', 'expr' => 'object.v + exec.g * dt'],
            ['sym' => 'object.h', 'expr' => 'object.h + object.v * dt'],
        ],
    ],
    'process_triggers' => [
        'proc:fall' => [
            ['role' => 'object', 'state' => 'ground', 'cond' => 'object.h >= 7 and exec.g > 5', 'say' => 'height {object.h} at t={t}', 'next' => 'proc:stop', 'stop' => true],
        ],
    ],
];
$beforeDynamics = $dynamicsBase;
$fall = $dynamics->analyze($dynamicsBase);
expressionCheck($dynamicsBase === $beforeDynamics, 'Dynamics simulation must not mutate input.');
$fallResult = $fall['result'];
expressionCheck($fallResult['format'] === DynamicsSceneSimulator::FORMAT && $fallResult['status'] === 'DYNAMICS_SCENE_CANDIDATE_ONLY' && $fallResult['persisted'] === false, 'Dynamics result must be versioned and non-persisted.');
expressionCheck($fallResult['values']['exec.g'] === 10.0 && $fallResult['values']['object.v'] === 10.0 && $fallResult['values']['object.h'] === 7.5, 'Dynamics rules must integrate with dt steps.');
expressionCheck($fallResult['state'] === ['object' => 'ground'] && $fallResult['missing'] === [], 'Trigger must set state without missing values.');
$states = array_values(array_filter($fallResult['events'], static fn (array $e): bool => $e['kind'] === 'state'));
$processes = array_values(array_filter($fallResult['events'], static fn (array $e): bool => $e['kind'] === 'process'));
expressionCheck(count($states) === 1 && $states[0]['t'] === 1.0 && $states[0]['text'] === 'height 7,5 at t=1', 'Trigger text must substitute formatted values.');
expressionCheck(count($processes) === 1 && $processes[0]['text'] === 'stopped', 'Trigger next process must be recorded before stop.');
expressionCheck(count($fallResult['track']) === 2 && $fallResult['track'][0] === ['t' => 1.0, 'sym' => 'object.h', 'v' => 7.5], 'Track must record integer-second and final positions.');
$narrated = $dynamics->analyze(['operation' => 'narrate', 'result' => $fallResult]);
expressionCheck(str_contains($narrated['result']['text'], 't = 1: height 7,5 at t=1') && str_contains($narrated['result']['text'], 'stopped'), 'Narration must include events with time and text.');
expressionCheck($dynamics->analyze($dynamicsBase) === $fall, 'Dynamics simulation must be deterministic.');

$missingDynamics = $dynamics->analyze(array_merge($dynamicsBase, [
    'scene' => array_merge($dynamicsBase['scene'], ['process' => 'proc:missing', 'id' => 'scene:missing']),
    'process_rules' => ['proc:missing' => [['sym' => 'object.x', 'expr' => 'object.x + other.y * dt']]],
    'process_triggers' => [],
]));
expressionCheck($missingDynamics['result']['missing'] === ['other.y'] && $missingDynamics['result']['values']['object.x'] === 0.0, 'Missing value must be reported explicitly and stop rule evaluation.');
$missingEvents = array_values(array_filter($missingDynamics['result']['events'], static fn (array $e): bool => $e['kind'] === 'missing'));
expressionCheck(count($missingEvents) === 1 && $missingEvents[0]['text'] === 'missing values: other.y', 'Missing event must list missing names.');
$noEvents = $dynamics->analyze(array_merge($dynamicsBase, [
    'scene' => array_merge($dynamicsBase['scene'], ['process' => 'proc:none', 'id' => 'scene:none']),
    'process_names' => [],
    'process_rules' => [],
    'process_triggers' => [],
]));
$stopEvents = array_values(array_filter($noEvents['result']['events'], static fn (array $e): bool => $e['kind'] === 'stop'));
expressionCheck(count($stopEvents) === 1 && $noEvents['result']['state'] === [], 'Scene without triggers must report explicit stop event.');

$derivedDynamics = $dynamics->analyze(array_merge($dynamicsBase, [
    'scene' => array_merge($dynamicsBase['scene'], ['process' => 'proc:derive', 'id' => 'scene:derive', 'roles' => ['object' => 'concept:box'], 't_end' => 0.5, 'dt' => 0.5]),
    'isa' => ['concept:box' => ['concept:item']],
    'made_of' => ['concept:box' => ['mat:steel']],
    'parameter_symbols' => [
        'weight' => [['param' => 'mass', 'mult' => 1]],
        'strength' => [['param' => 'strength', 'mult' => 1]],
    ],
    'measures' => [
        ['concept' => 'concept:item', 'param' => 'mass', 'num' => 7, 'den' => 1],
        ['concept' => 'mat:steel', 'param' => 'strength', 'num' => 100, 'den' => 1],
    ],
    'process_rules' => ['proc:derive' => [
        ['sym' => 'object.result', 'expr' => 'object.traction + 1'],
        ['sym' => 'object.force', 'expr' => 'object.strength + 1'],
    ]],
    'process_triggers' => [],
    'param_rules' => ['traction' => [['class' => '*', 'expr' => 'self.weight * 2', 'note' => 'double weight']]],
]));
$derivedResult = $derivedDynamics['result'];
expressionCheck($derivedResult['values']['object.weight'] === 7.0 && $derivedResult['values']['object.traction'] === 14.0 && $derivedResult['values']['object.result'] === 15.0, 'Entity values and param rules must derive missing parameters.');
expressionCheck($derivedResult['values']['object.strength'] === 100.0 && $derivedResult['values']['object.force'] === 101.0, 'Material measure must resolve through made_of.');
expressionCheck($derivedResult['derived'] === ['object.traction' => 'double weight'], 'Derived parameter note must be recorded.');
$derivedEvents = array_values(array_filter($derivedResult['events'], static fn (array $e): bool => $e['kind'] === 'derived'));
expressionCheck(count($derivedEvents) === 1 && str_contains($derivedEvents[0]['text'], 'object.traction = 14'), 'Derived event must report parameter and value.');

$chainDynamics = $dynamics->analyze(array_merge($dynamicsBase, [
    'scene' => ['id' => 'scene:chain', 'env' => 'env:surface', 'process' => 'proc:a', 'roles' => ['object' => 'concept:ball'], 'set' => [], 'dt' => 0.5, 't_end' => 1],
    'process_names' => ['proc:a' => 'phase A', 'proc:b' => 'phase B'],
    'process_rules' => [
        'proc:a' => [['sym' => 'object.x', 'expr' => 'object.x + 1']],
        'proc:b' => [['sym' => 'object.y', 'expr' => 'object.y + 5']],
    ],
    'process_triggers' => [
        'proc:a' => [['role' => 'object', 'state' => 'phase1', 'cond' => 'object.x >= 100 or object.x >= 1', 'say' => 'one', 'next' => 'proc:b', 'stop' => false]],
        'proc:b' => [['role' => 'object', 'state' => 'phase2', 'cond' => 'object.y >= 5', 'say' => 'two', 'next' => '', 'stop' => true]],
    ],
]));
expressionCheck($chainDynamics['result']['state'] === ['object' => 'phase2'] && $chainDynamics['result']['values']['object.x'] === 1.0 && $chainDynamics['result']['values']['object.y'] === 5.0, 'Trigger chain must switch process and continue at next time step.');
$chainEvents = array_column($chainDynamics['result']['events'], 'kind');
expressionCheck($chainEvents === ['start', 'state', 'process', 'state'], 'Process chain must record state, next process and final state in order.');
$badDynamics = false;
try {
    $dynamics->analyze(array_merge($dynamicsBase, ['scene' => array_merge($dynamicsBase['scene'], ['dt' => 0])]));
} catch (InvalidArgumentException) {
    $badDynamics = true;
}
expressionCheck($badDynamics, 'Non-positive dt must be rejected.');
$badTrigger = false;
try {
    $dynamics->analyze(array_merge($dynamicsBase, ['process_triggers' => ['proc:fall' => [['role' => 'object']]]]));
} catch (InvalidArgumentException) {
    $badTrigger = true;
}
expressionCheck($badTrigger, 'Trigger without required fields must be rejected.');
$badDynamicsField = false;
try {
    $dynamics->analyze(array_merge($dynamicsBase, ['extra' => 1]));
} catch (InvalidArgumentException) {
    $badDynamicsField = true;
}
expressionCheck($badDynamicsField, 'Unknown dynamics field must be rejected.');

$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'cerebellum.expression_eval',
    'frontal.purpose_roles',
    'temporal.knowledge_infer',
    'frontal.dynamics_scene',
] as $procedureId) {
    expressionCheck(in_array($procedureId, $ids, true), 'New procedure must be registered: ' . $procedureId);
}

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'expression-purpose-inference-dynamics-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run expression, purpose, inference and dynamics procedures through the single runtime'],
    'procedures' => [
        ['procedure_id' => 'cerebellum.expression_eval', 'input' => ['operation' => 'evaluate', 'expr' => '2 + 3 * 4']],
        ['procedure_id' => 'frontal.purpose_roles', 'input' => ['operation' => 'plan', 'need' => 12, 'capacity' => 6]],
        ['procedure_id' => 'temporal.knowledge_infer', 'input' => $inferInput],
        ['procedure_id' => 'frontal.dynamics_scene', 'input' => $dynamicsBase],
    ],
]);
expressionCheck(count($cycle['procedures']) === 4, 'New runtime cycle must report all four procedures.');
foreach ($cycle['procedures'] as $report) {
    expressionCheck($report['status'] === 'COMPLETED', 'New procedure must complete: ' . $report['procedure_id']);
}
expressionCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'New cycle must preserve non-promotion and no external action.');
expressionCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure expression, purpose, inference and dynamics procedures must not fabricate memory proposals.');

echo "PASS: expression, purpose, inference and dynamics capability fixtures.\n";
