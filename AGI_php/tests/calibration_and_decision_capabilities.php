<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\SelfReliabilityCalibrator;
use IThink\AgiPhp\Brain\FrontalLobe\DecisionAuthorityEvaluator;
use IThink\AgiPhp\Brain\FrontalLobe\EpistemicCalibrationEngine;
use IThink\AgiPhp\Brain\FrontalLobe\PrototypeMutationOperator;
use IThink\AgiPhp\Brain\FrontalLobe\SuperpositionCollapseEngine;
use IThink\AgiPhp\Brain\ParietalLobe\PrototypeSlotAligner;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function calibrationCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$mutator = new PrototypeMutationOperator();
$mutationSlots = [
    ['spec' => ['key' => 'rel:material:mat:steel', 'range' => 'mat:material'], 'kind' => 'relation', 'rel' => 'material'],
    ['spec' => ['key' => 'rel:shape', 'range' => 'resh:shape'], 'kind' => 'relation', 'rel' => 'shape'],
    ['spec' => ['key' => 'param:mass', 'range' => ''], 'kind' => 'measure', 'rel' => 'param:mass'],
];
$baseMutationContext = [
    'slots' => $mutationSlots,
    'slot_kinds' => ['material' => 'material', 'shape' => 'shape'],
    'isa' => [
        'mat:steel' => ['mat:material'],
        'mat:iron' => ['mat:material'],
        'mat:wood' => ['mat:material'],
    ],
    'opposite_of' => [],
    'disjoint_pairs' => [],
    'siblings' => ['mat:steel' => ['mat:iron', 'mat:wood']],
    'genus' => [],
    'children' => [],
];
$replaceRecipe = [
    'values' => ['rel:material:mat:steel' => 'mat:steel', 'rel:shape' => 'res:square'],
    'conflicts' => [[
        'a' => ['slot' => 'rel:material:mat:steel', 'value' => 'mat:steel'],
        'b' => ['slot' => 'rel:shape', 'value' => 'res:square'],
    ]],
    'needs_mutation' => true,
];
$replaceInput = $baseMutationContext + [
    'recipe' => $replaceRecipe,
    'operators' => [['id' => 'op-replace', 'action' => 'replace_neighbor', 'kind' => 'material', 'title' => 'replace neighbor']],
];
$beforeReplaceInput = $replaceInput;
$replaceResult = $mutator->mutate($replaceInput);
calibrationCheck($replaceInput === $beforeReplaceInput, 'Mutation must not mutate its input.');
calibrationCheck($replaceResult['format'] === PrototypeMutationOperator::FORMAT, 'Mutation format must be versioned.');
calibrationCheck($replaceResult['applied'] === true && $replaceResult['resolved'] === 1, 'Matching operator must resolve the conflict.');
calibrationCheck($replaceResult['mutations'][0]['kind'] === 'neighbor', 'Replace neighbor mutation kind must be reported.');
calibrationCheck($replaceResult['mutations'][0]['op'] === 'op-replace' && $replaceResult['mutations'][0]['action'] === 'replace_neighbor', 'Mutation must retain operator id and action.');
calibrationCheck($replaceResult['mutations'][0]['slot'] === 'rel:material:mat:steel' && $replaceResult['mutations'][0]['to_slot'] === 'rel:material:mat:iron', 'Neighbor replacement must rename set-valued slot key.');
calibrationCheck($replaceResult['mutations'][0]['reason'] === 'opposed_to:res:square', 'Neighbor replacement must record reason.');
calibrationCheck($replaceResult['recipe']['values'] === ['rel:shape' => 'res:square', 'rel:material:mat:iron' => 'mat:iron'], 'Recipe values must reflect replacement.');
calibrationCheck($replaceResult['recipe']['conflicts'] === [] && $replaceResult['recipe']['needs_mutation'] === false, 'Resolved conflict must leave recipe clean.');
calibrationCheck($mutator->mutate($replaceInput) === $replaceResult, 'Mutation must be deterministic.');

$splitRecipe = [
    'values' => ['rel:a' => 'va', 'rel:b' => 'vb'],
    'conflicts' => [['a' => ['slot' => 'rel:a', 'value' => 'va'], 'b' => ['slot' => 'rel:b', 'value' => 'vb']]],
];
$splitResult = $mutator->mutate($baseMutationContext + [
    'recipe' => $splitRecipe,
    'operators' => [['id' => 'op-split', 'action' => 'split', 'kind' => 'any', 'title' => 'split nodes']],
]);
calibrationCheck($splitResult['applied'] === true && $splitResult['mutations'][0]['kind'] === 'split', 'Split operator must separate values into two nodes.');
calibrationCheck($splitResult['recipe']['values'] === ['rel:a|node:1' => 'va', 'rel:b|node:2' => 'vb'], 'Split must rename both node keys.');

$mergeResult = $mutator->mutate($baseMutationContext + [
    'recipe' => $splitRecipe,
    'operators' => [['id' => 'op-merge', 'action' => 'merge', 'kind' => 'any', 'title' => 'merge carrier']],
]);
calibrationCheck($mergeResult['applied'] === true && $mergeResult['recipe']['values'] === ['rel:a' => 'va'], 'Merge must keep the first carrier and remove the second slot.');

$invertResult = $mutator->mutate($baseMutationContext + [
    'recipe' => $splitRecipe,
    'operators' => [['id' => 'op-invert', 'action' => 'invert', 'kind' => 'any', 'title' => 'invert roles']],
]);
calibrationCheck($invertResult['applied'] === true && $invertResult['recipe']['values'] === ['rel:a' => 'vb', 'rel:b' => 'va'], 'Invert must swap values between slots.');

$shiftRecipe = [
    'values' => ['param:mass' => '12', 'rel:shape' => 'res:square'],
    'conflicts' => [['a' => ['slot' => 'param:mass', 'value' => '12'], 'b' => ['slot' => 'rel:shape', 'value' => 'res:square']]],
];
$shiftResult = $mutator->mutate($baseMutationContext + [
    'recipe' => $shiftRecipe,
    'operators' => [['id' => 'op-shift', 'action' => 'shift', 'kind' => 'measure', 'lo' => 1, 'hi' => 10, 'title' => 'shift bounds']],
]);
calibrationCheck($shiftResult['applied'] === true && $shiftResult['recipe']['values']['param:mass'] === '10', 'Shift must move numeric value to the nearest explicit bound.');
calibrationCheck($shiftResult['mutations'][0]['reason'] === 'bounds:1..10', 'Shift must report applied bounds reason.');

$unhandledResult = $mutator->mutate($baseMutationContext + ['recipe' => $replaceRecipe, 'operators' => []]);
calibrationCheck($unhandledResult['applied'] === false && $unhandledResult['resolved'] === 0 && count($unhandledResult['unhandled']) === 1, 'Absent matching operator must leave conflict unhandled.');
calibrationCheck($unhandledResult['recipe']['needs_mutation'] === true, 'Unhandled conflict must keep needs_mutation=true.');
$badOperator = false;
try {
    $mutator->mutate($baseMutationContext + ['recipe' => $replaceRecipe, 'operators' => [['id' => 'x', 'action' => 'unknown_action']]]);
} catch (InvalidArgumentException) {
    $badOperator = true;
}
calibrationCheck($badOperator, 'Unknown mutation action must be rejected.');

$alignerForMutation = new PrototypeSlotAligner();
$mutationAlignment = $alignerForMutation->align([
    'parents' => [
        ['id' => 'parent:m1', 'facts' => [
            ['field' => 'material', 'rel' => 'material', 'value' => 'mat:steel', 'range' => 'mat:material'],
            ['field' => 'shape', 'rel' => 'shape', 'value' => 'res:square'],
        ]],
        ['id' => 'parent:m2', 'facts' => [
            ['field' => 'material', 'rel' => 'material', 'value' => 'mat:wood', 'range' => 'mat:material'],
            ['field' => 'shape', 'rel' => 'shape', 'value' => 'res:round'],
        ]],
    ],
]);
$collapseInput = [
    'alignment' => $mutationAlignment,
    'situation' => ['forbid' => ['mat:wood', 'res:round']],
    'oppositions' => [['a' => 'mat:steel', 'b' => 'res:square']],
    'mutation' => [
        'operators' => [['id' => 'op-replace', 'action' => 'replace_neighbor', 'kind' => 'any', 'title' => 'replace neighbor']],
        'siblings' => ['mat:steel' => ['mat:iron']],
        'isa' => ['mat:iron' => ['mat:material']],
        'opposite_of' => [],
        'disjoint_pairs' => [],
        'genus' => [],
        'children' => [],
        'slot_kinds' => [],
    ],
];
$collapseEngine = new SuperpositionCollapseEngine();
$collapseWithMutation = $collapseEngine->collapse($collapseInput);
calibrationCheck($collapseWithMutation['consistent'] === true && count($collapseWithMutation['prototypes']) === 1, 'Collapse with single constrained recipe must be consistent.');
calibrationCheck($collapseWithMutation['prototypes'][0]['needs_mutation'] === true, 'Opposed selected values must be flagged before mutation.');
calibrationCheck(isset($collapseWithMutation['prototypes'][0]['mutation']), 'Configured collapse must attach mutation resolution to flagged prototype.');
calibrationCheck($collapseWithMutation['prototypes'][0]['mutation']['applied'] === true, 'Explicit mutation must resolve the flagged prototype.');
calibrationCheck($collapseWithMutation['prototypes'][0]['mutation']['recipe']['needs_mutation'] === false, 'Mutation result recipe must clear resolved conflict.');
calibrationCheck($collapseWithMutation['mutation_configured'] === true && $collapseWithMutation['mutation_applied'] === true, 'Collapse must report mutation configuration and application.');
$collapseNoMutation = $collapseEngine->collapse([
    'alignment' => $mutationAlignment,
    'situation' => ['forbid' => ['mat:wood', 'res:round']],
    'oppositions' => [['a' => 'mat:steel', 'b' => 'res:square']],
]);
calibrationCheck($collapseNoMutation['mutation_configured'] === false && $collapseNoMutation['mutation_applied'] === false, 'Collapse without mutation config must not apply mutation.');
calibrationCheck(!isset($collapseNoMutation['prototypes'][0]['mutation']), 'Unconfigured collapse must leave prototype without mutation field.');

$epistemic = new EpistemicCalibrationEngine();
$evidence = [
    ['family' => 'reference', 'strength' => 1.0, 'weight' => 1.0],
    ['family' => 'reference', 'strength' => 0.0, 'weight' => 1.0],
    ['family' => 'analytic', 'strength' => 1.0, 'weight' => 0.8],
    ['family' => 'reference', 'strength' => 1.0, 'weight' => 0.0],
];
$truth = $epistemic->truth($evidence);
calibrationCheck($truth['s'] === 0.7222, 'Strength must average within a family and weight across families.');
calibrationCheck($truth['c'] === 0.6429 && $truth['n'] === 1.8, 'Confidence must derive from distinct family weight.');
calibrationCheck($truth['label'] === 'contested', 'Calibrated label must reflect strong/confident thresholds.');
calibrationCheck(array_keys($truth['families']) === ['analytic', 'reference'], 'Families must be sorted by name.');
calibrationCheck($truth['families']['reference']['s'] === 0.5 && $truth['families']['reference']['count'] === 2, 'Repeated family evidence must average into one voice.');
$familyMapped = $epistemic->truth([['source' => 'world:math/probe', 'sign' => 1]], ['world:math/' => 'math', 'world:' => 'world']);
calibrationCheck(isset($familyMapped['families']['math']), 'Longest explicit source-family prefix must win.');
calibrationCheck($epistemic->familyOf('probe:item:1') === 'item', 'Fallback source family must strip known prefixes.');

$revisionOverlap = $epistemic->revise(
    ['s' => 0.9, 'c' => 0.8, 'n' => 4.0, 'families' => ['fa' => ['s' => 0.9]]],
    ['s' => 0.2, 'c' => 0.4, 'n' => 0.67, 'families' => ['fa' => ['s' => 0.1], 'fb' => ['s' => 0.2]]]
);
calibrationCheck($revisionOverlap['overlap'] === true && $revisionOverlap['c'] === 0.8 && $revisionOverlap['s'] === 0.9, 'Overlapping families must keep the more confident assessment.');
calibrationCheck(isset($revisionOverlap['families']['fb']), 'Overlap revision must retain disjoint family metadata.');
$revisionDisjoint = $epistemic->revise(
    ['s' => 0.8, 'c' => 0.5, 'n' => 1.0, 'families' => ['fa' => ['s' => 0.8]]],
    ['s' => 0.4, 'c' => 0.5, 'n' => 1.0, 'families' => ['fb' => ['s' => 0.4]]]
);
calibrationCheck($revisionDisjoint['overlap'] === false && $revisionDisjoint['s'] === 0.6 && $revisionDisjoint['c'] === 0.6667 && $revisionDisjoint['n'] === 2.0, 'Disjoint families must add effective evidence counts.');

$chain = $epistemic->chain([
    ['id' => 'link-1', 's' => 1.0, 'c' => 0.9],
    ['id' => 'link-2', 's' => 0.5, 'c' => 0.8],
]);
calibrationCheck($chain['s'] === 0.5 && $chain['c'] === 0.648 && $chain['weakest'] === 'link-2' && $chain['length'] === 2, 'Chain must multiply strength/confidence with decay and report weakest link.');
calibrationCheck($epistemic->chain([])['label'] === 'unknown' && $epistemic->chain([])['length'] === 0, 'Empty chain must be unknown.');
calibrationCheck($epistemic->label(0.9, 0.7) === 'established' && $epistemic->label(0.1, 0.7) === 'refuted', 'High confidence labels must separate established and refuted.');
calibrationCheck($epistemic->label(0.9, 0.4) === 'plausible' && $epistemic->label(0.1, 0.4) === 'doubtful', 'Low confidence labels must separate plausible and doubtful.');
calibrationCheck($epistemic->label(0.5, 0.4) === 'open' && $epistemic->label(0.5, 0.0) === 'unknown', 'Middle and zero confidence labels must be open and unknown.');
calibrationCheck($epistemic->interval(['min' => 10, 'max' => 5]) === [5.0, 7.5, 10.0], 'Interval must swap reversed bounds and compute midpoint.');
calibrationCheck($epistemic->interval(['value' => 100, 'status' => 'derived']) === [95.0, 100.0, 105.0], 'Interval must derive spread from status relative error.');
calibrationCheck($epistemic->interval(['value' => 100, 'rel' => 0.1]) === [90.0, 100.0, 110.0], 'Explicit relative interval must override status spread.');
$propagated = $epistemic->propagate(
    static fn (array $p): float => $p['x'] * $p['y'],
    [
        'x' => ['value' => 2, 'rel' => 0.1],
        'y' => ['value' => 3, 'rel' => 0.1],
    ]
);
calibrationCheck($propagated['value'] === 6.0 && $propagated['min'] === 4.86 && $propagated['max'] === 7.26, 'Propagation must evaluate interval corners.');
calibrationCheck($propagated['rel'] === 0.2 && $propagated['conservative'] === 7.26 && $propagated['dominant'] === 'x', 'Propagation must report relative spread, conservative bound and dominant input.');
calibrationCheck($propagated['exact'] === false && $propagated['shown'] === '4,9–7,3', 'Wide relative spread must render a two-significant-digit interval.');
$propagatedMin = $epistemic->propagate(static fn (array $p): float => $p['x'] + $p['y'], ['x' => ['value' => 2, 'rel' => 0.1], 'y' => ['value' => 3, 'rel' => 0.1]], 'min');
calibrationCheck($propagatedMin['conservative'] === 4.5, 'Prefer min must select lower conservative bound.');
$exact = $epistemic->honest(5.0, 5.0, 5.0);
calibrationCheck($exact['exact'] === true && $exact['shown'] === '5', 'Zero spread must produce exact formatting.');
$falsePrecision = $epistemic->falsePrecision('4,1837 кВт, 5500 и 12,3', 0.1);
calibrationCheck(count($falsePrecision) === 2, 'False precision guard must flag only over-precise numbers.');
calibrationCheck($falsePrecision[0]['number'] === '4,1837' && $falsePrecision[0]['digits'] === 5 && $falsePrecision[0]['allowed'] === 2, 'False precision report must include digits and allowed precision.');
calibrationCheck($epistemic->falsePrecision('123.456', 0.0) === [], 'Zero relative error must disable false precision guard.');
$tight = (new EpistemicCalibrationEngine(['digits_max' => 3]))->honest(1.2345, 1.234, 1.235);
calibrationCheck($tight['digits'] <= 3 && $tight['exact'] === false, 'Explicit digits_max parameter must bound honest precision.');
$badOperationParam = false;
try {
    new EpistemicCalibrationEngine(['k' => 'one']);
} catch (InvalidArgumentException) {
    $badOperationParam = true;
}
calibrationCheck($badOperationParam, 'Non-numeric calibration parameter must be rejected.');

$reliability = new SelfReliabilityCalibrator();
$emptyState = [];
$afterFirst = $reliability->record($emptyState, 'task:cad', 'first_pass');
calibrationCheck($emptyState === [], 'Reliability record must not mutate input state.');
calibrationCheck($afterFirst['task:cad']['first_pass'] === 1 && count($afterFirst['task:cad']) === 6, 'Record must increment one counter and keep all six counters.');
$statsFirst = $reliability->stats('task:cad', $afterFirst);
calibrationCheck($statsFirst['reliability'] === 0.8125 && $statsFirst['n'] === 1, 'Reliability must include weighted prior and counter.');
$afterBlocked = $reliability->record($afterFirst, 'task:cad', 'blocked');
calibrationCheck($reliability->stats('task:cad', $afterFirst)['reliability'] === 0.8125, 'Previous state must remain unchanged after second record.');
calibrationCheck($reliability->stats('task:cad', $afterBlocked)['reliability'] === 0.65 && $reliability->stats('task:cad', $afterBlocked)['n'] === 2, 'Blocked outcome must stay in denominator without success.');
$emptyStats = $reliability->stats('task:unknown', []);
calibrationCheck($emptyStats['reliability'] === 0.75 && $emptyStats['n'] === 0, 'Unknown task class must return prior reliability with zero observations.');
$longKeyState = $reliability->record([], str_repeat('k', 70), 'progress');
calibrationCheck(strlen(array_key_first($longKeyState)) === 60, 'Record key must be truncated to sixty characters.');
$noPriorRate = $reliability->rate(['first_pass' => 1], ['prior_weight' => 0]);
calibrationCheck($noPriorRate === 1.0, 'Zero prior weight must yield pure observed success rate.');
$humanRate = $reliability->rate(['first_pass' => 1, 'human_fixed' => 1], ['prior_weight' => 0]);
calibrationCheck($humanRate === 0.4, 'Human-fixed outcome must reduce reliability without adding success.');
$orderedState = $reliability->record($reliability->record([], 'task:b', 'first_pass'), 'task:a', 'first_pass');
$allStats = $reliability->all($orderedState, [], 10);
calibrationCheck(array_column($allStats, 'key_name') === ['task:a', 'task:b'], 'Equal reliability must sort by key name.');
calibrationCheck(count($reliability->all($orderedState, [], 1)) === 1, 'All must apply explicit limit.');
$badEvent = false;
try {
    $reliability->record([], 'task:x', 'unknown_event');
} catch (InvalidArgumentException) {
    $badEvent = true;
}
calibrationCheck($badEvent, 'Unknown reliability event must be rejected.');
$badWeight = false;
try {
    $reliability->rate([], ['unknown_weight' => 1]);
} catch (InvalidArgumentException) {
    $badWeight = true;
}
calibrationCheck($badWeight, 'Unknown reliability weight must be rejected.');
$badPrior = false;
try {
    $reliability->rate([], ['prior' => 1.5]);
} catch (InvalidArgumentException) {
    $badPrior = true;
}
calibrationCheck($badPrior, 'Prior outside 0..1 must be rejected.');

$authority = new DecisionAuthorityEvaluator();
$authorityRules = [
    ['id' => 'r-safety', 'level' => 'A0', 'safety' => true, 'touches_external' => false, 'reversibility' => 'any', 'norm' => 'any', 'note' => 'safety stop'],
    ['id' => 'r-external', 'level' => 'A1', 'safety' => false, 'touches_external' => true, 'reversibility' => 'any', 'norm' => 'any', 'note' => 'ask human'],
    ['id' => 'r-low', 'level' => 'A2', 'safety' => false, 'touches_external' => false, 'reversibility' => 'low', 'norm' => 'strict_law', 'note' => 'verify low reversibility'],
    ['id' => 'r-tradeoff', 'level' => 'A3', 'safety' => false, 'touches_external' => false, 'reversibility' => 'high', 'norm' => 'tradeoff', 'note' => 'tradeoff choice'],
    ['id' => 'r-auto', 'level' => 'A4', 'safety' => false, 'touches_external' => false, 'reversibility' => 'high', 'norm' => 'strict_law', 'note' => 'follows from strict law'],
];
$classificationA0 = $authority->classify(['safety' => true, 'touches_external' => true, 'reversibility' => 'low', 'norm' => 'strict_law'], $authorityRules);
calibrationCheck($classificationA0['level'] === 'A0' && $classificationA0['rule'] === 'r-safety', 'Safety flag must classify to A0 first.');
$classificationA1 = $authority->classify(['touches_external' => true, 'reversibility' => 'high', 'norm' => 'any'], $authorityRules);
calibrationCheck($classificationA1['level'] === 'A1' && $classificationA1['rule'] === 'r-external', 'External boundary must classify to A1.');
$classificationA2 = $authority->classify(['reversibility' => 'low', 'norm' => 'strict_law'], $authorityRules);
calibrationCheck($classificationA2['level'] === 'A2' && $classificationA2['rule'] === 'r-low', 'Low reversibility strict-law decision must classify to A2.');
$classificationA3 = $authority->classify(['reversibility' => 'high', 'norm' => 'tradeoff'], $authorityRules);
calibrationCheck($classificationA3['level'] === 'A3' && $classificationA3['rule'] === 'r-tradeoff', 'Tradeoff decision must classify to A3.');
$classificationA4 = $authority->classify(['reversibility' => 'high', 'norm' => 'strict_law'], $authorityRules);
calibrationCheck($classificationA4['level'] === 'A4' && $classificationA4['rule'] === 'r-auto', 'High-reversibility strict-law decision must classify to A4.');
$classificationFallback = $authority->classify(['reversibility' => 'medium', 'norm' => 'tradeoff'], $authorityRules);
calibrationCheck($classificationFallback['level'] === 'A3' && $classificationFallback['rule'] === 'fallback', 'Unmatched rule must use explicit A3 fallback.');
$fallbackNoRules = $authority->classify(['safety' => false, 'touches_external' => true], []);
calibrationCheck($fallbackNoRules['level'] === 'A1' && $fallbackNoRules['rule'] === 'fallback', 'Empty rules must use fallback mapping.');
calibrationCheck($authority->risk([['p' => 0.5, 'loss' => 10], ['p' => 0.5, 'loss' => 0]]) === 5.0, 'Risk must compute expected loss above best outcome.');
calibrationCheck($authority->risk([['p' => 1, 'loss' => 4], ['p' => 1, 'loss' => 0]]) === 2.0, 'Risk must normalize outcome probabilities.');
calibrationCheck($authority->risk([]) === 0.0, 'Empty outcomes must have zero risk.');
$highRiskOutcomes = [['p' => 0.5, 'loss' => 4], ['p' => 0.5, 'loss' => 0]];
$evi = $authority->eviLab($highRiskOutcomes);
calibrationCheck($evi['evi'] === 1.7 && $evi['cost'] === 0.5 && $evi['net'] === 1.2 && $evi['worthwhile'] === true, 'Default lab probe value must use explicit thresholds.');
$eviTooCostly = $authority->eviLab($highRiskOutcomes, ['cost' => 5]);
calibrationCheck($eviTooCostly['worthwhile'] === false && $eviTooCostly['net'] === -3.3, 'Probe above expected value must not be worthwhile.');

$decisionA2 = [
    'reversibility' => 'low',
    'norm' => 'strict_law',
    'outcomes' => $highRiskOutcomes,
    'uncertainty' => 'physical',
];
$choiceA2Physical = $authority->choose($decisionA2, $authorityRules);
calibrationCheck($choiceA2Physical['level'] === 'A2' && $choiceA2Physical['action'] === 'experiment' && $choiceA2Physical['resolves_by'] === 'lab', 'A2 physical uncertainty must recommend an experiment.');
$choiceA2Human = $authority->choose(array_merge($decisionA2, ['uncertainty' => 'goal']), $authorityRules, [], ['goal' => 'human']);
calibrationCheck($choiceA2Human['action'] === 'ask' && $choiceA2Human['resolves_by'] === 'human', 'A2 high-risk goal uncertainty must ask a human.');
$choiceA2HumanLow = $authority->choose(['reversibility' => 'low', 'norm' => 'strict_law', 'outcomes' => [['p' => 1, 'loss' => 1], ['p' => 0, 'loss' => 0]], 'uncertainty' => 'goal'], $authorityRules, [], ['goal' => 'human']);
calibrationCheck($choiceA2HumanLow['action'] === 'act', 'A2 low-risk human-owned uncertainty may act.');
$decisionA3 = [
    'reversibility' => 'high',
    'norm' => 'tradeoff',
    'outcomes' => $highRiskOutcomes,
    'uncertainty' => 'physical',
];
$choiceA3Experiment = $authority->choose($decisionA3, $authorityRules);
calibrationCheck($choiceA3Experiment['action'] === 'experiment' && $choiceA3Experiment['worthwhile'] === true, 'A3 high-risk worthwhile probe must recommend an experiment.');
$choiceA3NoProbe = $authority->choose($decisionA3 + ['probe' => ['cost' => 5]], $authorityRules);
calibrationCheck($choiceA3NoProbe['action'] === 'act' && $choiceA3NoProbe['worthwhile'] === false, 'A3 high-risk probe not worth its cost must act.');
$choiceA3Human = $authority->choose(['reversibility' => 'high', 'norm' => 'tradeoff', 'outcomes' => $highRiskOutcomes, 'uncertainty' => 'goal'], $authorityRules, [], ['goal' => 'human']);
calibrationCheck($choiceA3Human['action'] === 'ask', 'A3 high-risk human-owned uncertainty must ask.');
$choiceA3LowRisk = $authority->choose(['reversibility' => 'high', 'norm' => 'tradeoff', 'outcomes' => [['p' => 1, 'loss' => 1], ['p' => 0, 'loss' => 0]], 'uncertainty' => 'physical'], $authorityRules);
calibrationCheck($choiceA3LowRisk['action'] === 'act', 'A3 low-risk decision may act.');
calibrationCheck($authority->choose(['safety' => true] + $decisionA2, $authorityRules)['action'] === 'block', 'A0 decision must block.');
calibrationCheck($authority->choose(['touches_external' => true] + $decisionA3, $authorityRules)['action'] === 'ask', 'A1 decision must ask.');
calibrationCheck($authority->choose(['reversibility' => 'high', 'norm' => 'strict_law', 'outcomes' => $highRiskOutcomes], $authorityRules)['action'] === 'act', 'A4 decision must act.');

$authorityInput = [
    'rules' => $authorityRules,
    'decision' => $decisionA3,
];
$beforeAuthorityInput = $authorityInput;
$evaluation = $authority->evaluate($authorityInput);
calibrationCheck($authorityInput === $beforeAuthorityInput, 'Decision authority evaluate must not mutate input.');
calibrationCheck($evaluation['format'] === DecisionAuthorityEvaluator::FORMAT, 'Decision authority format must be versioned.');
calibrationCheck($evaluation['choice']['level'] === 'A3' && $evaluation['choice']['action'] === 'experiment', 'Evaluation must expose recommended candidate action.');
calibrationCheck($evaluation['risk'] === 2.0 && $evaluation['evi_lab']['evi'] === 1.7, 'Evaluation must include risk and probe value.');
calibrationCheck($evaluation['action_executed'] === false && $evaluation['external_action_authorized'] === false, 'Evaluation must never execute or authorize action.');
calibrationCheck($authority->evaluate($authorityInput) === $evaluation, 'Decision authority evaluation must be deterministic.');
$revisitConditions = [
    ['param' => 'load', 'op' => '>', 'value' => 5],
    ['param' => 'mode', 'op' => '==', 'value' => 'safe'],
];
calibrationCheck($authority->revisit($revisitConditions, ['load' => 6, 'mode' => 'other']) === true, 'Numeric invalidation condition must trigger.');
calibrationCheck($authority->revisit($revisitConditions, ['load' => 5, 'mode' => 'other']) === false, 'Unmet invalidation conditions must not trigger.');
calibrationCheck($authority->revisit($revisitConditions, ['load' => 1, 'mode' => 'safe']) === true, 'String equality invalidation condition must trigger.');
calibrationCheck($authority->revisit($revisitConditions, ['mode' => 'safe2']) === false, 'Missing parameter must be skipped without triggering.');
$badCondition = false;
try {
    $authority->revisit([['param' => 'x', 'op' => '~', 'value' => 1]], ['x' => 1]);
} catch (InvalidArgumentException) {
    $badCondition = true;
}
calibrationCheck($badCondition, 'Unsupported invalidation operator must be rejected.');
$badRule = false;
try {
    $authority->classify([], [['id' => 'x', 'level' => 'A9', 'safety' => false, 'touches_external' => false, 'reversibility' => 'any', 'norm' => 'any']]);
} catch (InvalidArgumentException) {
    $badRule = true;
}
calibrationCheck($badRule, 'Invalid authority level must be rejected.');

$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'frontal.proto_mutate',
    'frontal.epistemic_calibrate',
    'cerebellum.self_reliability',
    'frontal.decision_authority',
] as $procedureId) {
    calibrationCheck(in_array($procedureId, $ids, true), 'New procedure must be registered: ' . $procedureId);
}

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'calibration-decision-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run calibration and decision internal capabilities through the single runtime'],
    'procedures' => [
        ['procedure_id' => 'frontal.proto_mutate', 'input' => $replaceInput],
        ['procedure_id' => 'frontal.epistemic_calibrate', 'input' => ['operation' => 'truth', 'evidence' => $evidence]],
        ['procedure_id' => 'cerebellum.self_reliability', 'input' => ['operation' => 'record', 'state' => $afterFirst, 'key' => 'task:cad', 'event' => 'repaired']],
        ['procedure_id' => 'frontal.decision_authority', 'input' => $authorityInput],
    ],
]);
calibrationCheck(count($cycle['procedures']) === 4, 'Calibration runtime cycle must report all four procedures.');
foreach ($cycle['procedures'] as $report) {
    calibrationCheck($report['status'] === 'COMPLETED', 'Calibration procedure must complete: ' . $report['procedure_id']);
}
calibrationCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'Calibration runtime must preserve non-promotion and no external action.');
calibrationCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure calibration and decision procedures must not fabricate memory proposals.');

echo "PASS: calibration and decision capabilities fixtures.\n";
