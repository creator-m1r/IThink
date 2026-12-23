<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\ExactFractionCalculator;
use IThink\AgiPhp\Brain\FrontalLobe\CreativeTransformPlanner;
use IThink\AgiPhp\Brain\OccipitalLobe\SilhouetteRecognizer;
use IThink\AgiPhp\Brain\OccipitalLobe\VisualSceneInterpreter;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function perceptionCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$silhouette = new SilhouetteRecognizer();
$object = [
    'aspect' => 2.0,
    'extent' => 0.5,
    'circularity' => 0.4,
    'convexity' => 0.8,
    'elongation' => 2.0,
    'symmetry' => 0.7,
    'holes' => 0,
    'corners' => 2,
];
$templates = [
    ['concept' => 'cat', 'view' => 'side', 'aspect' => 200, 'extent' => 50, 'circularity' => 40, 'convexity' => 80, 'elongation' => 200, 'symmetry' => 70, 'holes' => 0, 'corners' => 2],
    ['concept' => 'cat', 'view' => 'front', 'aspect' => 150, 'extent' => 100, 'circularity' => 60, 'convexity' => 70, 'elongation' => 150, 'symmetry' => 50, 'holes' => 0, 'corners' => 2],
    ['concept' => 'dog', 'view' => 'side', 'aspect' => 180, 'extent' => 60, 'circularity' => 30, 'convexity' => 85, 'elongation' => 180, 'symmetry' => 60, 'holes' => 0, 'corners' => 2],
];
$contours = [
    ['concept' => 'bird', 'n' => 3, 'source' => 'cam1', 'features' => [
        'aspect' => 2.0, 'extent' => 0.5, 'circularity' => 0.4, 'convexity' => 0.8,
        'elongation' => 2.0, 'symmetry' => 0.7, 'holes' => 0, 'corners' => 2,
    ]],
];
$matchInput = [
    'operation' => 'match',
    'object' => $object,
    'concept' => 'cat',
    'templates' => $templates,
    'contours' => $contours,
    'weights' => [],
    'views' => ['side', 'front'],
    'frames' => [],
];
$beforeMatchInput = $matchInput;
$catMatch = $silhouette->analyze($matchInput);
perceptionCheck($matchInput === $beforeMatchInput, 'Silhouette match must not mutate input.');
perceptionCheck($catMatch['format'] === SilhouetteRecognizer::FORMAT && $catMatch['status'] === 'SILHOUETTE_MATCH_CANDIDATE_ONLY', 'Silhouette result must be versioned and candidate-only.');
$catResult = $catMatch['result']['match'];
perceptionCheck($catResult !== null && $catResult['concept'] === 'cat' && $catResult['from'] === 'cat' && $catResult['view'] === 'side', 'Exact template must win match.');
perceptionCheck(abs($catResult['distance']) < 1e-9 && $catResult['score'] === 100 && $catResult['within_like_limit'] === true, 'Exact silhouette match must score 100.');
perceptionCheck($catResult['address'] === 'wireframe:cat|side', 'Template match must carry wireframe address.');
perceptionCheck($silhouette->analyze($matchInput) === $catMatch, 'Silhouette match must be deterministic.');

$birdMatch = $silhouette->analyze(array_merge($matchInput, ['concept' => 'bird']));
$birdResult = $birdMatch['result']['match'];
perceptionCheck($birdResult !== null && $birdResult['view'] === 'seen' && $birdResult['seen'] === 3 && $birdResult['score'] === 100, 'Observed contour must match with equal features.');
perceptionCheck($birdResult['address'] === 'contour:bird|3', 'Contour match must carry contour address.');
$excludedMatch = $silhouette->analyze(array_merge($matchInput, ['concept' => 'bird', 'exclude_source' => 'cam1']));
perceptionCheck($excludedMatch['result']['match'] === null, 'Excluded contour source must not be used.');
$bestMatch = $silhouette->analyze(array_merge($matchInput, ['operation' => 'best', 'except' => 'cat']));
$bestResult = $bestMatch['result']['match'];
perceptionCheck($bestResult !== null && $bestResult['concept'] === 'bird' && $bestResult['score'] === 100, 'Best match must exclude given concept and choose remaining nearest.');
$viewResult = $silhouette->analyze(array_merge($matchInput, ['operation' => 'view', 'views' => ['front', 'side']]));
perceptionCheck($viewResult['result']['view'] === 'side', 'View must choose nearest allowed view regardless of order.');

$frameTemplates = [
    ['concept' => 'quadruped', 'view' => 'side', 'aspect' => 200, 'extent' => 50, 'circularity' => 40, 'convexity' => 80, 'elongation' => 200, 'symmetry' => 70, 'holes' => 0, 'corners' => 2],
];
$frameMatch = $silhouette->analyze([
    'operation' => 'match',
    'object' => $object,
    'concept' => 'cat',
    'templates' => $frameTemplates,
    'frames' => ['cat' => 'quadruped', 'tiger' => 'quadruped'],
]);
perceptionCheck($frameMatch['result']['match']['from'] === 'quadruped' && $frameMatch['result']['match']['address'] === 'wireframe:quadruped|side', 'Frame mapping must resolve concept to shared frame.');
$frameExcludedBest = $silhouette->analyze([
    'operation' => 'best',
    'object' => $object,
    'except' => 'tiger',
    'templates' => $frameTemplates,
    'frames' => ['cat' => 'quadruped', 'tiger' => 'quadruped'],
]);
perceptionCheck($frameExcludedBest['result']['match'] === null, 'Excluding one concept must exclude its whole shared frame.');
$holeObject = $object;
$holeObject['holes'] = 1;
$holeMatch = $silhouette->analyze(array_merge($matchInput, ['object' => $holeObject]));
perceptionCheck($holeMatch['result']['match']['score'] < 100 && $holeMatch['result']['match']['score'] > 0, 'Hole mismatch must lower score.');
$customWeights = $silhouette->analyze(array_merge($matchInput, ['object' => $holeObject, 'weights' => ['holes' => 5]]));
perceptionCheck($customWeights['result']['match']['score'] < $holeMatch['result']['match']['score'], 'Explicit weight must change weighted distance.');
$badSilhouette = false;
try {
    $silhouette->analyze(array_merge($matchInput, ['extra' => 1]));
} catch (InvalidArgumentException) {
    $badSilhouette = true;
}
perceptionCheck($badSilhouette, 'Unknown silhouette field must be rejected.');
$badTemplate = false;
try {
    $silhouette->analyze(array_merge($matchInput, ['templates' => [['concept' => 'cat', 'aspect' => 100]]]));
} catch (InvalidArgumentException) {
    $badTemplate = true;
}
perceptionCheck($badTemplate, 'Template without view must be rejected.');
$badObject = false;
try {
    $silhouette->analyze(array_merge($matchInput, ['object' => ['holes' => -1]]));
} catch (InvalidArgumentException) {
    $badObject = true;
}
perceptionCheck($badObject, 'Negative hole count must be rejected.');

$interpreter = new VisualSceneInterpreter();
$sceneInput = [
    'scene' => [
        'objects' => [
            [
                'id' => 'obj-1', 'aspect' => 1.0, 'extent' => 0.78, 'circularity' => 0.95, 'convexity' => 0.9,
                'elongation' => 1.0, 'corners' => 0, 'holes' => 0, 'symmetry' => 0.95, 'share' => 25,
                'color' => ['h' => 0, 's' => 100, 'v' => 100], 'size' => ['w' => 100, 'h' => 80, 'unit' => 'mm'],
            ],
            [
                'id' => 'obj-2', 'aspect' => 1.0, 'extent' => 0.5, 'circularity' => 0.8, 'convexity' => 0.95,
                'elongation' => 1.0, 'corners' => 4, 'holes' => 0, 'symmetry' => 0.95, 'share' => 10,
                'color' => ['h' => 0, 's' => 0, 'v' => 50], 'size' => ['w' => 50, 'h' => 50, 'unit' => 'px'],
            ],
            [
                'id' => 'obj-3', 'aspect' => 1.2, 'extent' => 0.3, 'circularity' => 0.5, 'convexity' => 0.8,
                'elongation' => 1.2, 'corners' => 3, 'holes' => 1, 'symmetry' => 0.5, 'share' => 5,
                'color' => ['h' => 200, 's' => 100, 'v' => 80], 'size' => ['w' => 20, 'h' => 20, 'unit' => 'px'],
            ],
        ],
        'relations' => [
            ['a' => 'obj-1', 'rel' => 'near', 'b' => 'obj-2'],
            ['a' => 'obj-1', 'rel' => 'near', 'b' => 'missing'],
        ],
        'scale' => ['mmPerPx' => 0.5],
    ],
    'shape_rules' => [
        ['value' => 'circle', 'when' => ['circularity' => ['op' => '>=', 'value' => 90], 'corners' => 0]],
        ['value' => 'square', 'when' => ['corners' => 4, 'symmetry' => ['op' => '>=', 'value' => 90]]],
        ['value' => 'rectangle', 'when' => ['corners' => 4]],
    ],
    'color_rules' => [
        ['value' => 'red', 'when' => ['h' => ['op' => 'in', 'value' => [0, 10, 350]], 's' => ['op' => '>=', 'value' => 50]]],
        ['value' => 'gray', 'when' => ['s' => ['op' => '<=', 'value' => 10]]],
    ],
    'size_rules' => [
        ['value' => 'large', 'when' => ['share' => ['op' => '>=', 'value' => 20]]],
        ['value' => 'small', 'when' => ['share' => ['op' => '<', 'value' => 20]]],
    ],
    'defaults' => ['shape' => 'unknown', 'color' => 'none', 'size' => 'none'],
    'typical_sizes' => [
        ['concept' => 'obj:book', 'length' => 200, 'width' => 150, 'height' => 30],
        ['concept' => 'obj:box', 'length' => 110, 'width' => 85, 'height' => 70],
        ['concept' => 'obj:card', 'length' => 90, 'width' => 60, 'height' => 5],
    ],
    'excluded_size_concepts' => [],
];
$beforeSceneInput = $sceneInput;
$scene = $interpreter->analyze($sceneInput);
perceptionCheck($sceneInput === $beforeSceneInput, 'Visual scene interpretation must not mutate input.');
perceptionCheck($scene['format'] === VisualSceneInterpreter::FORMAT && $scene['status'] === 'VISUAL_INTERPRETATION_CANDIDATE_ONLY', 'Visual scene result must be versioned and candidate-only.');
perceptionCheck(count($scene['objects']) === 3 && count($scene['relations']) === 1 && $scene['scale'] === true, 'Scene must keep valid objects/relations and report scale.');
$first = $scene['objects'][0];
perceptionCheck($first['shape'] === 'circle' && $first['color'] === 'red' && $first['size_word'] === 'large', 'First object must match ordered shape/color/size rules.');
perceptionCheck($first['like'] === 'obj:box', 'Millimetre size must match nearest typical size by log error.');
$second = $scene['objects'][1];
perceptionCheck($second['shape'] === 'square' && $second['color'] === 'gray' && $second['size_word'] === 'small' && $second['like'] === null, 'Square gray object must classify and px size must not compute like.');
$third = $scene['objects'][2];
perceptionCheck($third['shape'] === 'unknown' && $third['color'] === null && $third['size_word'] === 'small', 'Unmatched color must become null and unmatched shape must use default.');
$excludedScene = $interpreter->analyze(array_merge($sceneInput, ['excluded_size_concepts' => ['obj:box']]));
perceptionCheck($excludedScene['objects'][0]['like'] === 'obj:card', 'Excluded typical size concept must be skipped.');
$knownScene = $interpreter->analyze(array_merge($sceneInput, ['known_concepts' => ['obj:book', 'obj:card']]));
perceptionCheck($knownScene['objects'][0]['like'] === 'obj:card', 'Known concept list must restrict typical size candidates.');
$noScaleScene = $interpreter->analyze(array_merge($sceneInput, ['scene' => ['objects' => [], 'relations' => []]]));
perceptionCheck($noScaleScene['scale'] === false && $noScaleScene['objects'] === [], 'Scene without scale must report scale false.');
$badRule = false;
try {
    $interpreter->analyze(array_merge($sceneInput, ['shape_rules' => [['value' => 'x', 'when' => ['unknown_feature' => 1]]]]));
} catch (InvalidArgumentException) {
    $badRule = true;
}
perceptionCheck($badRule, 'Rule referencing unknown feature must be rejected.');
$badSize = false;
try {
    $interpreter->analyze(array_merge($sceneInput, ['typical_sizes' => [['concept' => 'obj:x', 'length' => -1, 'width' => 1, 'height' => 1]]]));
} catch (InvalidArgumentException) {
    $badSize = true;
}
perceptionCheck($badSize, 'Negative typical size dimension must be rejected.');

$fractions = new ExactFractionCalculator();
perceptionCheck(ExactFractionCalculator::fraction('2,5') === [5, 2], 'Comma decimal must parse to reduced fraction.');
perceptionCheck(ExactFractionCalculator::fraction('-2.5') === [-5, 2], 'Negative decimal must preserve sign.');
perceptionCheck(ExactFractionCalculator::fraction('3') === [3, 1], 'Integer must parse as fraction with denominator one.');
perceptionCheck(ExactFractionCalculator::fraction('0,25') === [1, 4], 'Decimal must reduce.');
perceptionCheck(ExactFractionCalculator::reduce(6, 8) === [3, 4] && ExactFractionCalculator::reduce(6, -8) === [-3, 4], 'Reduction must normalize denominator sign.');
perceptionCheck(ExactFractionCalculator::reduce(0, 5) === [0, 1], 'Zero numerator must reduce to zero over one.');
perceptionCheck(ExactFractionCalculator::gcd(12, 18) === 6 && ExactFractionCalculator::gcd(0, 0) === 1, 'GCD must handle standard and zero cases.');
perceptionCheck(ExactFractionCalculator::op('+', [1, 2], [1, 3]) === [5, 6], 'Fraction addition must be exact.');
perceptionCheck(ExactFractionCalculator::op('-', [1, 2], [1, 3]) === [1, 6], 'Fraction subtraction must be exact.');
perceptionCheck(ExactFractionCalculator::op('*', [2, 3], [3, 4]) === [1, 2], 'Fraction multiplication must reduce.');
perceptionCheck(ExactFractionCalculator::op('/', [2, 3], [4, 5]) === [5, 6], 'Fraction division must be exact.');
perceptionCheck(ExactFractionCalculator::op(':', [2, 3], [4, 5]) === [5, 6], 'Colon must be a division alias.');
perceptionCheck(ExactFractionCalculator::op('^', [2, 3], [3, 1]) === [8, 27] && ExactFractionCalculator::op('^', [2, 1], [0, 1]) === [1, 1], 'Integer powers must be exact.');
$divZeroReduce = false;
try {
    ExactFractionCalculator::reduce(1, 0);
} catch (DivisionByZeroError) {
    $divZeroReduce = true;
}
perceptionCheck($divZeroReduce, 'Zero denominator must raise division by zero.');
$powerRange = false;
try {
    ExactFractionCalculator::op('^', [2, 1], [65, 1]);
} catch (RangeException) {
    $powerRange = true;
}
perceptionCheck($powerRange, 'Power above bound must raise range error.');
$divZeroOp = false;
try {
    ExactFractionCalculator::op('/', [1, 2], [0, 1]);
} catch (DivisionByZeroError) {
    $divZeroOp = true;
}
perceptionCheck($divZeroOp, 'Division by zero fraction must raise division by zero.');
$evalSimple = ExactFractionCalculator::evaluate([
    ['t' => 'num', 'num' => [1, 2]],
    ['t' => 'op', 'text' => '+'],
    ['t' => 'num', 'num' => [1, 3]],
]);
perceptionCheck($evalSimple === [5, 6], 'Expression evaluator must add fractions.');
$evalPrecedence = ExactFractionCalculator::evaluate([
    ['t' => 'num', 'num' => [1, 1]],
    ['t' => 'op', 'text' => '+'],
    ['t' => 'num', 'num' => [2, 1]],
    ['t' => 'op', 'text' => '*'],
    ['t' => 'num', 'num' => [3, 1]],
]);
perceptionCheck($evalPrecedence === [7, 1], 'Expression evaluator must honor precedence.');
$evalParens = ExactFractionCalculator::evaluate([
    ['t' => 'num', 'num' => [2, 1]],
    ['t' => 'op', 'text' => '*'],
    ['t' => 'op', 'text' => '('],
    ['t' => 'num', 'num' => [3, 1]],
    ['t' => 'op', 'text' => '+'],
    ['t' => 'num', 'num' => [4, 1]],
    ['t' => 'op', 'text' => ')'],
]);
perceptionCheck($evalParens === [14, 1], 'Expression evaluator must support parentheses.');
$evalDash = ExactFractionCalculator::evaluate([
    ['t' => 'num', 'num' => [5, 1]],
    ['t' => 'dash', 'text' => '—'],
    ['t' => 'num', 'num' => [2, 1]],
]);
perceptionCheck($evalDash === [3, 1], 'Dash after number must act as subtraction.');
perceptionCheck(ExactFractionCalculator::evaluate([['t' => 'num', 'num' => [1, 2]]]) === null, 'Too short token stream must evaluate to null.');
perceptionCheck(ExactFractionCalculator::evaluate([
    ['t' => 'num', 'num' => [1, 1]],
    ['t' => 'op', 'text' => '/'],
    ['t' => 'num', 'num' => [0, 1]],
]) === null, 'Invalid division in expression must evaluate to null.');
perceptionCheck(ExactFractionCalculator::text([1, 2]) === '0,5', 'Terminating fraction must format as decimal comma.');
perceptionCheck(ExactFractionCalculator::text([7, 2]) === '3,5' && ExactFractionCalculator::text([3, 4]) === '0,75', 'Decimal formatting must pad both sides correctly.');
perceptionCheck(ExactFractionCalculator::text([-1, 2]) === '-0,5', 'Negative decimal formatting must keep sign.');
perceptionCheck(ExactFractionCalculator::text([1, 3]) === '1/3', 'Non-terminating fraction must stay as fraction.');
perceptionCheck(ExactFractionCalculator::text([5, 1]) === '5' && ExactFractionCalculator::text([0, 1]) === '0', 'Integer fractions must format without denominator.');
$fractionReport = $fractions->analyze(['operation' => 'fraction', 'value' => '1,25']);
perceptionCheck($fractionReport['format'] === ExactFractionCalculator::FORMAT && $fractionReport['result'] === [5, 4] && $fractionReport['float_used'] === false, 'Procedure analysis must expose exact fraction report.');
$badFraction = false;
try {
    $fractions->analyze(['operation' => 'fraction', 'value' => 'abc']);
} catch (InvalidArgumentException) {
    $badFraction = true;
}
perceptionCheck($badFraction, 'Invalid decimal string must be rejected.');

$transformPlanner = new CreativeTransformPlanner();
$transformInput = [
    'base' => 'obj:table',
    'donor' => 'part:shelf',
    'relations' => [
        ['concept' => 'obj:table', 'rel' => 'has_part', 'object' => 'part:top', 'from' => 'obj:table'],
        ['concept' => 'obj:table', 'rel' => 'used_for', 'object' => 'task:hold', 'from' => 'obj:table'],
        ['concept' => 'obj:table', 'rel' => 'can', 'object' => 'cap:support', 'from' => 'obj:table'],
        ['concept' => 'part:shelf', 'rel' => 'has_part', 'object' => 'part:bracket', 'from' => 'part:shelf'],
        ['concept' => 'part:shelf', 'rel' => 'used_for', 'object' => 'task:store', 'from' => 'part:shelf'],
        ['concept' => 'part:shelf', 'rel' => 'can', 'object' => 'cap:hold-items', 'from' => 'part:shelf'],
        ['concept' => 'part:shelf', 'rel' => 'has_part', 'object' => 'part:generic', 'from' => 'obj:furniture'],
        ['concept' => 'part:shelf', 'rel' => 'used_for', 'object' => 'task:generic', 'from' => 'obj:furniture'],
    ],
    'isa' => ['part:shelf' => ['obj:furniture']],
    'essence' => [
        ['concept' => 'obj:table', 'kind' => 'essential', 'note' => 'table serves as furniture'],
        ['concept' => 'part:shelf', 'kind' => 'essential', 'rel' => 'has_part', 'obj' => 'part:bracket'],
        ['concept' => 'part:shelf', 'kind' => 'essential', 'rel' => 'used_for', 'obj' => 'task:store'],
    ],
];
$beforeTransformInput = $transformInput;
$transform = $transformPlanner->analyze($transformInput);
perceptionCheck($transformInput === $beforeTransformInput, 'Creative transform must not mutate input.');
perceptionCheck($transform['format'] === CreativeTransformPlanner::FORMAT && $transform['status'] === 'CREATIVE_TRANSFORM_CANDIDATE_ONLY', 'Transform must be versioned and candidate-only.');
perceptionCheck($transform['ok'] === true && $transform['parts'] === ['part:bracket'] && $transform['uses'] === ['task:store'] && $transform['can'] === ['cap:hold-items'], 'Only donor own features absent from base must transfer.');
perceptionCheck($transform['both'] === true && $transform['kept'] === 'table serves as furniture' && $transform['self_part'] === false, 'Satisfied donor essence must mark two-essence combination and keep base essence.');
$selfPartTransform = $transformPlanner->analyze(array_merge($transformInput, [
    'donor' => 'part:hook',
    'relations' => [
        ['concept' => 'obj:table', 'rel' => 'has_part', 'object' => 'part:top', 'from' => 'obj:table'],
        ['concept' => 'part:hook', 'rel' => 'used_for', 'object' => 'task:hang', 'from' => 'part:hook'],
        ['concept' => 'part:hook', 'rel' => 'can', 'object' => 'cap:attach', 'from' => 'part:hook'],
    ],
    'essence' => [],
]));
perceptionCheck($selfPartTransform['ok'] === true && $selfPartTransform['parts'] === [] && $selfPartTransform['self_part'] === true && $selfPartTransform['uses'] === ['task:hang'], 'Donor without own parts must become a self part of base.');
$nothingTransform = $transformPlanner->analyze(array_merge($transformInput, [
    'donor' => 'part:blank',
    'relations' => [
        ['concept' => 'obj:table', 'rel' => 'has_part', 'object' => 'part:top', 'from' => 'obj:table'],
        ['concept' => 'part:blank', 'rel' => 'has_part', 'object' => 'part:inherited', 'from' => 'obj:furniture'],
    ],
    'essence' => [],
]));
perceptionCheck($nothingTransform['ok'] === false && $nothingTransform['reason'] === 'nothing', 'Donor with no own transferable features must be rejected as nothing.');
$sameTransform = $transformPlanner->analyze(array_merge($transformInput, ['donor' => 'obj:table']));
perceptionCheck($sameTransform['ok'] === false && $sameTransform['reason'] === 'same', 'Same base and donor must be rejected.');
$oppositeTransform = $transformPlanner->analyze(array_merge($transformInput, [
    'donor' => 'part:enemy-variant',
    'relations' => [
        ['concept' => 'obj:table', 'rel' => 'opposite_of', 'object' => 'part:enemy', 'from' => 'obj:table'],
        ['concept' => 'part:enemy-variant', 'rel' => 'can', 'object' => 'cap:harm', 'from' => 'part:enemy-variant'],
    ],
    'isa' => ['part:enemy-variant' => ['part:enemy']],
    'essence' => [],
]));
perceptionCheck($oppositeTransform['ok'] === false && $oppositeTransform['reason'] === 'opposite', 'Donor reaching opposite concept by isa must be rejected.');
$bothFalseTransform = $transformPlanner->analyze(array_merge($transformInput, [
    'essence' => [
        ['concept' => 'obj:table', 'kind' => 'essential', 'note' => 'table serves as furniture'],
        ['concept' => 'part:shelf', 'kind' => 'essential', 'rel' => 'has_part', 'obj' => 'part:never-transferred'],
    ],
]));
perceptionCheck($bothFalseTransform['ok'] === true && $bothFalseTransform['both'] === false, 'Unsatisfied donor essence must leave both=false.');
$badTransform = false;
try {
    $transformPlanner->analyze(array_merge($transformInput, ['relations' => [['concept' => 'x']]]));
} catch (InvalidArgumentException) {
    $badTransform = true;
}
perceptionCheck($badTransform, 'Malformed transform relation must be rejected.');

$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'occipital.silhouette_recognize',
    'occipital.interpret_scene',
    'cerebellum.exact_fraction',
    'frontal.creative_transform',
] as $procedureId) {
    perceptionCheck(in_array($procedureId, $ids, true), 'New procedure must be registered: ' . $procedureId);
}

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'perception-fraction-transform-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run perception, exact fraction and creative transform procedures through the single runtime'],
    'procedures' => [
        ['procedure_id' => 'occipital.silhouette_recognize', 'input' => $matchInput],
        ['procedure_id' => 'occipital.interpret_scene', 'input' => $sceneInput],
        ['procedure_id' => 'cerebellum.exact_fraction', 'input' => ['operation' => 'fraction', 'value' => '2,5']],
        ['procedure_id' => 'frontal.creative_transform', 'input' => $transformInput],
    ],
]);
perceptionCheck(count($cycle['procedures']) === 4, 'New runtime cycle must report all four procedures.');
foreach ($cycle['procedures'] as $report) {
    perceptionCheck($report['status'] === 'COMPLETED', 'New procedure must complete: ' . $report['procedure_id']);
}
perceptionCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'New cycle must preserve non-promotion and no external action.');
perceptionCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure perception, fraction and transform procedures must not fabricate memory proposals.');

echo "PASS: perception, exact fraction and creative transform capability fixtures.\n";
