<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\ContractShapeValidator;
use IThink\AgiPhp\Brain\FrontalLobe\AlgorithmChainEngine;
use IThink\AgiPhp\Brain\Hippocampus\MemoryConsentPolicy;
use IThink\AgiPhp\Brain\OccipitalLobe\ShapeCoreAverager;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function contractCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$validator = new ContractShapeValidator();
$shape = [
    'type' => 'object',
    'fields' => [
        'id' => ['type' => 'string'],
        'count' => ['type' => 'int'],
        'ratio' => ['type' => 'number', 'nullable' => true],
        'mode' => ['type' => 'enum', 'values' => ['a', 'b']],
        'flag' => ['type' => 'bool'],
        'yesno' => ['type' => 'yesno'],
        'frac' => ['type' => 'fraction'],
        'items' => [
            'type' => 'list',
            'items' => [
                'type' => 'object',
                'fields' => ['name' => ['type' => 'string'], 'opt' => ['type' => 'int']],
                'optional' => ['opt'],
            ],
        ],
    ],
    'optional' => ['ratio'],
];
$validValue = [
    'id' => 'x',
    'count' => 2,
    'mode' => 'a',
    'flag' => true,
    'yesno' => 'yes',
    'frac' => [1, 2],
    'items' => [['name' => 'n1'], ['name' => 'n2', 'opt' => 3]],
];
$validInput = ['shape' => $shape, 'value' => $validValue, 'name' => 'record'];
$beforeValid = $validInput;
$valid = $validator->validate($validInput);
contractCheck($validInput === $beforeValid, 'Contract validation must not mutate input.');
contractCheck($valid['format'] === ContractShapeValidator::FORMAT && $valid['valid'] === true && $valid['violations'] === [], 'Valid value must pass contract.');
$nullableValid = $validator->validate(['shape' => $shape, 'value' => array_merge($validValue, ['ratio' => null])]);
contractCheck($nullableValid['valid'] === true, 'Nullable field must accept null.');
$invalidValue = [
    'id' => 123,
    'count' => '2',
    'ratio' => 'bad',
    'mode' => 'c',
    'flag' => 'yes',
    'yesno' => 'maybe',
    'frac' => [1, '2'],
    'items' => [['name' => 1, 'opt' => 'x']],
];
$invalid = $validator->validate(['shape' => $shape, 'value' => $invalidValue]);
contractCheck($invalid['valid'] === false && $invalid['violation_count'] === 9, 'Every invalid field must produce a path violation.');
$violations = implode("\n", $invalid['violations']);
contractCheck(str_contains($violations, 'value.id: int, expected string'), 'Type violation must include path and actual type.');
contractCheck(str_contains($violations, 'value.ratio: string, expected number'), 'Number violation must be reported.');
contractCheck(str_contains($violations, 'value.mode: string, expected enum'), 'Enum violation must be reported.');
contractCheck(str_contains($violations, 'value.frac: array, expected fraction'), 'Fraction violation must require two integers.');
contractCheck(str_contains($violations, 'value.items[0].name: int, expected string'), 'Nested list item violation must include index path.');
$missingField = $validator->validate(['shape' => $shape, 'value' => array_merge($validValue, ['items' => [['opt' => 1]]])]);
contractCheck(!$missingField['valid'] && str_contains(implode("\n", $missingField['violations']), 'value.items[0].name: missing field'), 'Missing required nested field must be reported.');
$nullRoot = $validator->validate(['shape' => ['type' => 'string'], 'value' => null]);
contractCheck(!$nullRoot['valid'] && str_contains($nullRoot['violations'][0], 'null, expected string'), 'Non-nullable null must be rejected.');
$listRoot = $validator->validate(['shape' => $shape, 'value' => [1, 2, 3]]);
contractCheck(!$listRoot['valid'] && str_contains(implode("\n", $listRoot['violations']), 'expected object'), 'List value must fail object contract.');
$manyInvalid = [];
for ($i = 0; $i < 40; $i++) {
    $manyInvalid[] = ['name' => 1];
}
$capped = $validator->validate(['shape' => $shape, 'value' => array_merge($validValue, ['items' => $manyInvalid])]);
contractCheck($capped['violation_count'] === 21, 'Violation collection must stop shortly after limit 20.');
$badShape = false;
try {
    $validator->validate(['shape' => ['type' => 'unknown'], 'value' => 1]);
} catch (InvalidArgumentException) {
    $badShape = true;
}
contractCheck($badShape, 'Unknown shape type must be rejected.');
$missingValue = false;
try {
    $validator->validate(['shape' => ['type' => 'any']]);
} catch (InvalidArgumentException) {
    $missingValue = true;
}
contractCheck($missingValue, 'Contract validation without value must be rejected.');
$badOptional = false;
try {
    $validator->validate(['shape' => ['type' => 'object', 'fields' => ['a' => ['type' => 'int']], 'optional' => ['b']], 'value' => []]);
} catch (InvalidArgumentException) {
    $badOptional = true;
}
contractCheck($badOptional, 'Optional unknown field must be rejected.');

$consent = new MemoryConsentPolicy();
contractCheck($consent->allows('full', 'anything') === ['allowed' => true, 'text_allowed' => true], 'Full consent must allow any record with text.');
contractCheck($consent->allows('none', 'block:intent') === ['allowed' => false, 'text_allowed' => false], 'None consent must deny everything.');
contractCheck($consent->allows('medium', 'block:intent') === ['allowed' => true, 'text_allowed' => false], 'Medium consent must allow medium kinds without text.');
contractCheck($consent->allows('medium', 'block:other') === ['allowed' => false, 'text_allowed' => false], 'Medium consent must deny unknown kinds.');
contractCheck($consent->allows('minimal', 'block:solve') === ['allowed' => true, 'text_allowed' => false], 'Minimal consent must allow minimal kinds.');
contractCheck($consent->allows('minimal', 'block:cause') === ['allowed' => false, 'text_allowed' => false], 'Minimal consent must deny medium-only kinds.');
$badLevel = false;
try {
    $consent->allows('secret', 'x');
} catch (InvalidArgumentException) {
    $badLevel = true;
}
contractCheck($badLevel, 'Unknown consent level must be rejected.');
$intentBody = ['kind' => 'ask', 'verb' => 'find', 'extra' => 'text'];
contractCheck($consent->reduce('full', 'block:intent', $intentBody) === $intentBody, 'Non-minimal level must not reduce body.');
contractCheck($consent->reduce('medium', 'block:intent', $intentBody) === $intentBody, 'Medium level must not apply minimal reduction.');
contractCheck($consent->reduce('minimal', 'block:intent', $intentBody) === ['kind' => 'ask', 'verb' => 'find'], 'Minimal reduction must keep only kind and verb for intent.');
contractCheck($consent->reduce('minimal', 'block:segments', [['kind' => 'a', 'text' => 'x'], ['kind' => 'b']]) === [['kind' => 'a'], ['kind' => 'b']], 'Minimal reduction must keep only segment kinds.');
contractCheck($consent->reduce('minimal', 'block:solve', ['solver' => 's1', 'ok' => true, 'note' => 'x']) === ['solver' => 's1', 'ok' => true], 'Minimal reduction must keep solver and ok.');
contractCheck($consent->reduce('minimal', 'block:cause', ['kind' => 'x']) === [], 'Minimal reduction must erase other kinds.');
contractCheck($consent->reduce('minimal', 'block:intent', 'text') === 'text', 'Non-array body must stay unchanged.');

$lexicon = [
    ['phrase' => 'remember everything', 'action' => 'full'],
    ['phrase' => 'do not remember anything', 'action' => 'none'],
    ['phrase' => 'remember', 'action' => 'full'],
    ['phrase' => 'forget me', 'action' => 'forget'],
    ['phrase' => 'what do you remember', 'action' => 'ask'],
    ['phrase' => 'keep basics', 'action' => 'medium'],
    ['phrase' => 'ignore this request', 'action' => 'not-an-action'],
];
$answers = [['phrase' => 'two', 'action' => 'minimal']];
contractCheck($consent->parse('Please DO NOT remember ANYTHING!', false, $lexicon) === ['do' => 'set', 'level' => 'none'], 'Longest phrase must win over shorter containment.');
contractCheck($consent->parse('remember this', false, $lexicon) === ['do' => 'set', 'level' => 'full'], 'Level phrase must map to set action.');
contractCheck($consent->parse('forget me please', false, $lexicon) === ['do' => 'forget'], 'Forget phrase must map to forget.');
contractCheck($consent->parse('what do you remember?', false, $lexicon) === ['do' => 'ask'], 'Ask phrase must map to ask.');
contractCheck($consent->parse('keep basics', false, $lexicon) === ['do' => 'set', 'level' => 'medium'], 'Medium phrase must set medium.');
contractCheck($consent->parse('2', true, $lexicon) === ['do' => 'set', 'level' => 'medium'], 'Pending digit must map to level by order.');
contractCheck($consent->parse('2', false, $lexicon) === null, 'Digit without pending question must not be consent.');
contractCheck($consent->parse('two', true, $lexicon, $answers) === ['do' => 'set', 'level' => 'minimal'], 'Pending answers lexicon must be appended.');
contractCheck($consent->parse('two', false, $lexicon, $answers) === null, 'Answers lexicon must not apply when not pending.');
contractCheck($consent->parse('ignore this request', false, $lexicon) === null, 'Unknown action row must be skipped.');
contractCheck($consent->parse('', false, $lexicon) === null, 'Empty text must not parse to consent.');
contractCheck($consent->parse(str_repeat('x', 81), false, $lexicon) === null, 'Too long text must not parse to consent.');
$badLexicon = false;
try {
    $consent->parse('hello', false, [['phrase' => 'hello']]);
} catch (InvalidArgumentException) {
    $badLexicon = true;
}
contractCheck($badLexicon, 'Lexicon row without action must be rejected.');

$shapeMaker = static function (float $radius, float $cx, float $cy): array {
    $points = [];
    for ($i = 0; $i < 16; $i++) {
        $angle = 2 * M_PI * $i / 16;
        $points[] = [$cx + $radius * cos($angle), $cy + $radius * sin($angle)];
    }
    return $points;
};
$shapeA = $shapeMaker(0.4, 0.5, 0.5);
$shapeAShifted = array_merge(array_slice($shapeA, 14), array_slice($shapeA, 0, 14));
$shapePerturbed = $shapeA;
$shapePerturbed[0] = [$shapePerturbed[0][0] + 0.001, $shapePerturbed[0][1]];
$shapeDistant = $shapeMaker(0.05, 0.15, 0.15);
$distanceSame = ShapeCoreAverager::distance($shapeA, $shapeA);
contractCheck(abs($distanceSame[0]) < 1e-12 && $distanceSame[1] === 0, 'Identical shapes must have zero distance and zero shift.');
$distanceShift = ShapeCoreAverager::distance($shapeA, $shapeAShifted);
contractCheck(abs($distanceShift[0]) < 1e-12 && $distanceShift[1] === 2, 'Rotated point start must be aligned by shift search.');
$distanceMismatch = ShapeCoreAverager::distance($shapeA, array_slice($shapeA, 0, 10));
contractCheck($distanceMismatch[0] === INF && $distanceMismatch[1] === 0, 'Different point counts must return infinite distance.');
contractCheck(ShapeCoreAverager::shapeOf([[2, -1], [0.5, 0.5]]) === null, 'Too few shape points must be rejected by shapeOf.');

$averager = new ShapeCoreAverager();
$emptyCoreState = ['cores' => []];
$learnInput = [
    'operation' => 'learn',
    'state' => $emptyCoreState,
    'concept' => 'cat',
    'view' => 'side',
    'object' => [
        'shape' => $shapeA,
        'features' => ['aspect' => 1.0, 'extent' => 0.5, 'circularity' => 0.8, 'convexity' => 0.9, 'elongation' => 1.0, 'symmetry' => 0.7, 'holes' => 0, 'corners' => 2],
        'aspect' => 1.0,
        'palette' => ['#ffffff', 'bad-color'],
        'texture' => ['w' => 2, 'h' => 2, 'rgba' => 'abcd'],
    ],
    'source' => 'img1',
];
$beforeLearn = $learnInput;
$learnedFirst = $averager->analyze($learnInput);
contractCheck($learnInput === $beforeLearn, 'Shape core learn must not mutate input.');
contractCheck($learnedFirst['format'] === ShapeCoreAverager::FORMAT && $learnedFirst['input_mutated'] === false, 'Shape core result must be versioned.');
$firstResult = $learnedFirst['result']['result'];
contractCheck($firstResult === ['view' => 'side', 'pose' => 1, 'n' => 1, 'new' => true], 'First observation must create new pose.');
contractCheck(count($learnedFirst['result']['state']['cores']) === 1, 'State must contain one core.');
$firstCore = $learnedFirst['result']['state']['cores'][0];
contractCheck($firstCore['palette'] === ['#ffffff'] && $firstCore['texture'] === ['w' => 2, 'h' => 2, 'rgba' => 'abcd'], 'Palette must be filtered and texture stored.');

$learnSecond = $averager->analyze([
    'operation' => 'learn',
    'state' => $learnedFirst['result']['state'],
    'concept' => 'cat',
    'view' => 'side',
    'object' => [
        'shape' => $shapePerturbed,
        'features' => ['aspect' => 1.0, 'extent' => 0.5, 'circularity' => 0.8, 'convexity' => 0.9, 'elongation' => 1.0, 'symmetry' => 0.9, 'holes' => 0, 'corners' => 2],
        'aspect' => 1.0,
        'palette' => [],
        'texture' => null,
    ],
    'source' => 'img2',
]);
$secondResult = $learnSecond['result']['result'];
contractCheck($secondResult === ['view' => 'side', 'pose' => 1, 'n' => 2, 'new' => false], 'Close observation must update same pose by sliding average.');
$updatedCore = $learnSecond['result']['state']['cores'][0];
contractCheck($updatedCore['features']['symmetry'] === 0.8 && $updatedCore['palette'] === ['#ffffff'] && $updatedCore['texture'] === ['w' => 2, 'h' => 2, 'rgba' => 'abcd'], 'Sliding average must update features and preserve palette/texture when absent.');
contractCheck($updatedCore['shape'][0] === [round($shapeA[0][0] + ($shapePerturbed[0][0] - $shapeA[0][0]) / 2, 4), round($shapeA[0][1] + ($shapePerturbed[0][1] - $shapeA[0][1]) / 2, 4)], 'Sliding average must average aligned points.');

$learnThird = $averager->analyze([
    'operation' => 'learn',
    'state' => $learnSecond['result']['state'],
    'concept' => 'cat',
    'view' => 'side',
    'object' => ['shape' => $shapeDistant, 'features' => array_fill_keys(['aspect', 'extent', 'circularity', 'convexity', 'elongation', 'symmetry', 'holes', 'corners'], 0.5), 'aspect' => 1.0],
    'source' => 'img3',
]);
contractCheck($learnThird['result']['result'] === ['view' => 'side', 'pose' => 2, 'n' => 1, 'new' => true] && count($learnThird['result']['state']['cores']) === 2, 'Distant shape below max poses must create new pose.');
$learnCapped = $averager->analyze([
    'operation' => 'learn',
    'state' => $learnThird['result']['state'],
    'concept' => 'cat',
    'view' => 'side',
    'object' => ['shape' => $shapeMaker(0.02, 0.8, 0.8), 'aspect' => 5.0],
    'source' => 'img4',
    'config' => ['max' => 2, 'split' => 0.001],
]);
contractCheck($learnCapped['result']['result']['new'] === false && count($learnCapped['result']['state']['cores']) === 2, 'At max poses far observation must update nearest pose instead of creating new.');
$learnFront = $averager->analyze([
    'operation' => 'learn',
    'state' => $learnThird['result']['state'],
    'concept' => 'cat',
    'view' => 'front',
    'object' => ['shape' => $shapeA, 'aspect' => 1.0],
    'source' => 'img5',
]);
contractCheck($learnFront['result']['result'] === ['view' => 'front', 'pose' => 1, 'n' => 1, 'new' => true] && count($learnFront['result']['state']['cores']) === 3, 'Other view must have separate pose numbering.');
$noShape = $averager->analyze(['operation' => 'learn', 'state' => $emptyCoreState, 'concept' => 'cat', 'object' => ['shape' => [[0, 0]]], 'source' => 'bad']);
contractCheck($noShape['result']['result'] === null && $noShape['result']['state'] === $emptyCoreState, 'Invalid shape must return null without changing state.');
$coresState = $learnFront['result']['state'];
$coresReport = $averager->analyze(['operation' => 'cores', 'state' => $coresState, 'concept' => 'cat', 'poses' => 1]);
contractCheck(count($coresReport['result']['cores']) === 2, 'Cores must be limited per view by poses count.');
contractCheck(array_column($coresReport['result']['cores'], 'view') === ['front', 'side'], 'Cores must be ordered by view.');
contractCheck($coresReport['result']['cores'][1]['n'] === 2 && $coresReport['result']['cores'][1]['pose'] === 1, 'Top side pose must be selected by observation count.');
$zeroCores = $averager->analyze(['operation' => 'cores', 'state' => $coresState, 'concept' => 'cat', 'poses' => 0]);
contractCheck($zeroCores['result']['cores'] === [], 'Zero poses limit must return no cores.');
$distanceReport = $averager->analyze(['operation' => 'distance', 'shape_a' => $shapeA, 'shape_b' => $shapeAShifted]);
contractCheck(abs($distanceReport['result'][0]) < 1e-12 && $distanceReport['result'][1] === 2, 'Distance operation must expose aligned shape distance.');
$badCore = false;
try {
    $averager->analyze(['operation' => 'cores', 'state' => ['cores' => [['concept' => 'x']]], 'concept' => 'x']);
} catch (InvalidArgumentException) {
    $badCore = true;
}
contractCheck($badCore, 'Malformed core state must be rejected.');
$badCoreConfig = false;
try {
    $averager->analyze(array_merge($learnInput, ['config' => ['max' => 0]]));
} catch (InvalidArgumentException) {
    $badCoreConfig = true;
}
contractCheck($badCoreConfig, 'Non-positive max poses must be rejected.');

$algorithms = [
    ['id' => 'double', 'version' => '1', 'environment' => 'php', 'dependencies' => []],
    ['id' => 'add', 'version' => '1', 'environment' => 'php', 'dependencies' => [['id' => 'double', 'version' => '1']]],
    ['id' => 'sealed', 'version' => '1', 'environment' => 'js'],
    ['id' => 'orphan', 'version' => '1', 'dependencies' => [['id' => 'missing', 'version' => '9']]],
];
$registry = AlgorithmChainEngine::registry($algorithms);
contractCheck($registry['format'] === AlgorithmChainEngine::REGISTRY_FORMAT, 'Chain registry format must be versioned.');
contractCheck(count($registry['nodes']) === 4, 'Registry must include chain node and PHP algorithms only.');
contractCheck(count($registry['edges']) === 4 && count($registry['missingDependencies']) === 1, 'Registry must separate present edges and missing dependencies.');
contractCheck($registry['cycles'] === [], 'Acyclic registry must report no cycles.');
$cyclicRegistry = AlgorithmChainEngine::registry([
    ['id' => 'x', 'version' => '1', 'dependencies' => [['id' => 'y', 'version' => '1']]],
    ['id' => 'y', 'version' => '1', 'dependencies' => [['id' => 'x', 'version' => '1']]],
]);
contractCheck(count($cyclicRegistry['cycles']) === 1 && count($cyclicRegistry['cycles'][0]) === 2, 'Cycle registry must report directed cycle component.');

$spec = [
    'steps' => [
        ['id' => 's2', 'algorithm' => 'add', 'args' => ['left' => ['$step' => 's1', 'path' => ['value']], 'right' => ['$step' => 's1', 'path' => ['value']]], 'dependsOn' => []],
        ['id' => 's1', 'algorithm' => 'double', 'args' => ['n' => 2], 'dependsOn' => []],
    ],
    'limits' => ['maxDepth' => 4, 'maxSteps' => 4, 'maxMillis' => 1000],
];
$fixedClock = static fn (): float => 0.0;
$engine = new AlgorithmChainEngine($algorithms, $fixedClock, static function (string $algorithm, array $args): array {
    if ($algorithm === 'double') {
        return ['value' => $args['n'] * 2];
    }
    if ($algorithm === 'add') {
        return ['value' => $args['left'] + $args['right']];
    }
    throw new InvalidArgumentException('unknown test algorithm');
});
$validation = $engine->validate($spec);
contractCheck($validation['valid'] === true && $validation['step_count'] === 2 && $validation['max_depth'] === 2, 'Validation must topologically order steps and compute depth.');
contractCheck(array_column($validation['steps'], 'id') === ['s1', 's2'], 'Dependencies from $step references must drive topological order.');
contractCheck($validation['steps'][1]['dependsOn'] === ['s1'], 'Referenced step must be added to dependsOn.');
contractCheck(strlen($validation['chain']) === 64 && $validation['execution_performed'] === false, 'Validation must produce SHA-256 fingerprint without execution.');
$reorderedSpec = $spec;
$reorderedSpec['steps'][0]['args'] = ['right' => ['$step' => 's1', 'path' => ['value']], 'left' => ['$step' => 's1', 'path' => ['value']]];
contractCheck($engine->validate($reorderedSpec)['chain'] === $validation['chain'], 'Fingerprint must be canonical over argument key order.');

$run = $engine->run($spec);
contractCheck($run['format'] === AlgorithmChainEngine::RUN_FORMAT && $run['partial'] === false && $run['stop'] === 'complete' && $run['next'] === null && $run['resume'] === null, 'Complete run must finish without partial state.');
contractCheck($run['results'] === ['s1' => ['value' => 4], 's2' => ['value' => 8]], 'Step results must resolve references and paths.');
contractCheck($run['used'] === ['steps' => 2, 'maxDepth' => 2, 'elapsedMs' => 0], 'Run must report used steps, depth and time.');
contractCheck(array_column($run['steps'], 'status') === ['done', 'done'] && $run['steps'][0]['result'] === ['value' => 4], 'Run must show per-step status and result.');
$runAgain = $engine->run($spec);
contractCheck($runAgain === $run, 'Chain run must be deterministic for fixed clock and definitions.');

$stepLimited = $engine->run(array_merge($spec, ['limits' => ['maxDepth' => 4, 'maxSteps' => 1, 'maxMillis' => 1000]]));
contractCheck($stepLimited['partial'] === true && $stepLimited['stop'] === 'step_limit' && $stepLimited['next'] === 's2', 'Step limit must stop before second step with explicit next.');
contractCheck($stepLimited['reason']['code'] === 'step_limit' && $stepLimited['reason']['used'] === 1 && $stepLimited['reason']['limit'] === 1, 'Step limit reason must carry counts.');
contractCheck($stepLimited['results'] === ['s1' => ['value' => 4]] && $stepLimited['used']['steps'] === 1, 'Partial run must preserve executed results and count.');
contractCheck($stepLimited['resume']['format'] === AlgorithmChainEngine::RESUME_FORMAT && $stepLimited['resume']['chain'] === $validation['chain'], 'Partial run must return hash-bound resume snapshot.');
$invokeCount = 0;
$resumeEngine = new AlgorithmChainEngine($algorithms, $fixedClock, static function (string $algorithm, array $args) use (&$invokeCount): array {
    $invokeCount++;
    return $algorithm === 'double' ? ['value' => $args['n'] * 2] : ['value' => $args['left'] + $args['right']];
});
$resumed = $resumeEngine->run(array_merge($spec, ['limits' => ['maxDepth' => 4, 'maxSteps' => 2, 'maxMillis' => 1000]]), $stepLimited['resume']);
contractCheck($resumed['partial'] === false && $resumed['stop'] === 'complete' && $invokeCount === 1, 'Resume must skip completed steps and invoke only pending step.');
contractCheck(array_column($resumed['steps'], 'status') === ['resumed', 'done'] && $resumed['used']['steps'] === 2, 'Resume must mark skipped steps as resumed and retain cumulative steps.');
$tamperedResume = $stepLimited['resume'];
$tamperedResume['chain'] = str_repeat('0', 64);
$badResume = false;
try {
    $engine->run($spec, $tamperedResume);
} catch (InvalidArgumentException) {
    $badResume = true;
}
contractCheck($badResume, 'Resume snapshot for another chain must be rejected.');
$nonPrefixResume = $stepLimited['resume'];
$nonPrefixResume['done'] = ['s2' => ['value' => 8]];
$nonPrefixResume['used'] = ['steps' => 1, 'elapsedMs' => 0];
$badPrefix = false;
try {
    $engine->run($spec, $nonPrefixResume);
} catch (InvalidArgumentException) {
    $badPrefix = true;
}
contractCheck($badPrefix, 'Non-prefix resume snapshot must be rejected.');
$badResumeSteps = $stepLimited['resume'];
$badResumeSteps['used']['steps'] = 5;
$badResumeCount = false;
try {
    $engine->run($spec, $badResumeSteps);
} catch (InvalidArgumentException) {
    $badResumeCount = true;
}
contractCheck($badResumeCount, 'Resume step count mismatch must be rejected.');

$depthLimited = $engine->run(array_merge($spec, ['limits' => ['maxDepth' => 1, 'maxSteps' => 4, 'maxMillis' => 1000]]));
contractCheck($depthLimited['stop'] === 'depth_limit' && $depthLimited['next'] === 's2' && $depthLimited['reason']['depth'] === 2 && $depthLimited['reason']['limit'] === 1, 'Depth limit must stop before deeper step with explicit depth.');
$cancelled = $engine->run($spec, null, true);
contractCheck($cancelled['stop'] === 'cancelled' && $cancelled['next'] === 's1' && $cancelled['used']['steps'] === 0 && $cancelled['results'] === [], 'Cancellation before first step must return cancelled partial with next step.');
$clockCalls = 0;
$clockValues = [0.0, 0.0, 0.01];
$timeEngine = new AlgorithmChainEngine($algorithms, static function () use (&$clockCalls, $clockValues): float {
    $value = $clockValues[$clockCalls] ?? 0.01;
    $clockCalls++;
    return $value;
}, static function (string $algorithm, array $args): array {
    return $algorithm === 'double' ? ['value' => $args['n'] * 2] : ['value' => $args['left'] + $args['right']];
});
$timeLimited = $timeEngine->run(array_merge($spec, ['limits' => ['maxDepth' => 4, 'maxSteps' => 4, 'maxMillis' => 5]]));
contractCheck($timeLimited['stop'] === 'time_limit' && $timeLimited['next'] === 's2' && $timeLimited['used']['steps'] === 1, 'Time limit after step must stop before next step.');
contractCheck($timeLimited['reason']['usedMs'] === 10 && $timeLimited['reason']['limitMs'] === 5, 'Time limit reason must report elapsed and limit.');
$errorEngine = new AlgorithmChainEngine($algorithms, $fixedClock, static function (string $algorithm, array $args): array {
    if ($algorithm === 'double') {
        return ['value' => 4];
    }
    throw new InvalidArgumentException('boom');
});
$stepError = false;
try {
    $errorEngine->run($spec);
} catch (InvalidArgumentException $exception) {
    $stepError = str_contains($exception->getMessage(), 'Step s2: boom');
}
contractCheck($stepError, 'Invocation error must be wrapped with step id.');

$cycleSpec = ['steps' => [
    ['id' => 'a', 'algorithm' => 'double', 'args' => ['n' => 1], 'dependsOn' => ['b']],
    ['id' => 'b', 'algorithm' => 'double', 'args' => ['n' => 2], 'dependsOn' => ['a']],
]];
$cycleRejected = false;
try {
    $engine->validate($cycleSpec);
} catch (InvalidArgumentException $exception) {
    $cycleRejected = str_contains($exception->getMessage(), 'Chain cycle');
}
contractCheck($cycleRejected, 'Cyclic chain must be rejected.');
$unknownAlgorithm = false;
try {
    $engine->validate(['steps' => [['id' => 's1', 'algorithm' => 'sealed', 'args' => []]]]);
} catch (InvalidArgumentException) {
    $unknownAlgorithm = true;
}
contractCheck($unknownAlgorithm, 'Non-PHP or unregistered algorithm must be rejected.');
$selfReference = false;
try {
    $engine->validate(['steps' => [['id' => 's1', 'algorithm' => 'double', 'args' => ['n' => ['$step' => 's1']]]]]);
} catch (InvalidArgumentException) {
    $selfReference = true;
}
contractCheck($selfReference, 'Self step reference must be rejected.');
$missingReference = false;
try {
    $engine->validate(['steps' => [['id' => 's1', 'algorithm' => 'double', 'args' => ['n' => ['$step' => 'missing']]]]]);
} catch (InvalidArgumentException) {
    $missingReference = true;
}
contractCheck($missingReference, 'Unknown step reference must be rejected.');
$badReferenceKeys = false;
try {
    $engine->validate(['steps' => [['id' => 's1', 'algorithm' => 'double', 'args' => ['n' => ['$step' => 's1', 'extra' => 1]]]]]);
} catch (InvalidArgumentException) {
    $badReferenceKeys = true;
}
contractCheck($badReferenceKeys, 'Reference with extra keys must be rejected.');
$missingPath = false;
try {
    $engine->run(['steps' => [
        ['id' => 's1', 'algorithm' => 'double', 'args' => ['n' => 2]],
        ['id' => 's2', 'algorithm' => 'add', 'args' => ['left' => ['$step' => 's1', 'path' => ['nope']], 'right' => 1]],
    ]]);
} catch (InvalidArgumentException $exception) {
    $missingPath = str_contains($exception->getMessage(), 'has no path nope');
}
contractCheck($missingPath, 'Missing reference path must fail at resolution time.');
$badLimits = false;
try {
    $engine->validate(array_merge($spec, ['limits' => ['maxSteps' => 1000]]));
} catch (InvalidArgumentException) {
    $badLimits = true;
}
contractCheck($badLimits, 'Limit above maximum must be rejected.');
$badStepId = false;
try {
    $engine->validate(['steps' => [['id' => 'bad id!', 'algorithm' => 'double', 'args' => []]]]);
} catch (InvalidArgumentException) {
    $badStepId = true;
}
contractCheck($badStepId, 'Invalid step id must be rejected.');

$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'cerebellum.contract_validate',
    'memory.consent_policy',
    'occipital.shape_core',
    'frontal.algorithm_chain',
] as $procedureId) {
    contractCheck(in_array($procedureId, $ids, true), 'New procedure must be registered: ' . $procedureId);
}

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'contract-consent-shapecore-chain-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run contract, consent, shape core and algorithm chain procedures through the single runtime'],
    'procedures' => [
        ['procedure_id' => 'cerebellum.contract_validate', 'input' => ['shape' => $shape, 'value' => $validValue]],
        ['procedure_id' => 'memory.consent_policy', 'input' => ['operation' => 'allows', 'level' => 'medium', 'kind' => 'block:intent']],
        ['procedure_id' => 'occipital.shape_core', 'input' => $learnInput],
        ['procedure_id' => 'frontal.algorithm_chain', 'input' => ['operation' => 'validate', 'algorithms' => $algorithms, 'spec' => $spec]],
    ],
]);
contractCheck(count($cycle['procedures']) === 4, 'New runtime cycle must report all four procedures.');
foreach ($cycle['procedures'] as $report) {
    contractCheck($report['status'] === 'COMPLETED', 'New procedure must complete: ' . $report['procedure_id']);
}
contractCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'New cycle must preserve non-promotion and no external action.');
contractCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure contract, consent, shape core and chain procedures must not fabricate memory proposals.');

echo "PASS: contract, consent, shape core and algorithm chain capability fixtures.\n";
