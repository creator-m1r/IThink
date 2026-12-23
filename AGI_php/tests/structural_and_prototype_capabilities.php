<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\FrontalLobe\CounterfactualPartRemoval;
use IThink\AgiPhp\Brain\FrontalLobe\MechanismChainReasoner;
use IThink\AgiPhp\Brain\FrontalLobe\PrototypeReadinessGate;
use IThink\AgiPhp\Brain\FrontalLobe\SuperpositionCollapseEngine;
use IThink\AgiPhp\Brain\ParietalLobe\PartDecompositionEngine;
use IThink\AgiPhp\Brain\ParietalLobe\PrototypeSlotAligner;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function structuralCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$decomposer = new PartDecompositionEngine();
$decompositionInput = [
    'topic' => 'whole:table',
    'relations' => [
        ['concept' => 'whole:table', 'rel' => 'has_part', 'object' => 'part:leg', 'qty' => 4],
        ['concept' => 'whole:table', 'rel' => 'has_part', 'object' => 'part:top'],
        ['concept' => 'whole:table', 'rel' => 'has_part', 'object' => 'part:dowel'],
        ['concept' => 'whole:table', 'rel' => 'made_of', 'object' => 'mat:wood'],
        ['concept' => 'part:leg', 'rel' => 'has_part', 'object' => 'part:bolt', 'qty' => 2],
        ['concept' => 'part:bolt', 'rel' => 'made_of', 'object' => 'mat:steel'],
        ['concept' => 'part:top', 'rel' => 'made_from', 'object' => 'mat:glass'],
        ['concept' => 'mat:steel', 'rel' => 'made_from', 'object' => 'atom:iron'],
        ['concept' => 'mat:steel', 'rel' => 'made_from', 'object' => 'atom:carbon'],
    ],
    'isa' => [
        'kind:particle' => ['kind:indivisible'],
        'atom:iron' => ['kind:particle'],
        'atom:carbon' => ['kind:particle'],
    ],
    'leaf_kinds' => ['kind:particle'],
    'max_steps' => 20,
];
$beforeDecompositionInput = $decompositionInput;
$decomposition = $decomposer->decompose($decompositionInput);
structuralCheck($decompositionInput === $beforeDecompositionInput, 'Decomposition must not mutate its input.');
structuralCheck($decomposition['format'] === PartDecompositionEngine::FORMAT, 'Decomposition format must be versioned.');
structuralCheck($decomposition['step_count'] === 6, 'Decomposition must produce six explicit steps.');
structuralCheck($decomposition['cut'] === false, 'Decomposition within budget must not be cut.');
structuralCheck($decomposition['steps'][0]['whole'] === 'whole:table' && $decomposition['steps'][0]['rel'] === 'has_part', 'Own parts must be the first decomposition step.');
structuralCheck($decomposition['steps'][0]['qty']['part:leg'] === 4 && $decomposition['steps'][0]['qty']['part:top'] === null, 'Part quantities must be preserved per object.');
structuralCheck($decomposition['steps'][3]['whole'] === 'part:dowel' && $decomposition['steps'][3]['rel'] === 'made_of' && $decomposition['steps'][3]['items'] === ['mat:wood'], 'Context material must propagate to part without own relations.');
structuralCheck($decomposition['steps'][4]['whole'] === 'part:bolt' && $decomposition['steps'][4]['rel'] === 'made_of', 'Own material must be used before inherited context material.');
structuralCheck($decomposition['unknown'] === ['mat:glass', 'mat:wood'], 'Unknown leaves must be reported separately.');
structuralCheck($decomposition['indivisible'] === ['atom:iron', 'atom:carbon'], 'Indivisible leaves must be detected from leaf kinds and explicit inheritance.');
structuralCheck($decomposition['world_lookup_performed'] === false && $decomposition['truth_verified'] === false, 'Decomposition must not query a world or claim truth.');
$decompositionAgain = $decomposer->decompose($decompositionInput);
structuralCheck($decompositionAgain === $decomposition, 'Decomposition must be deterministic.');

$bounded = $decomposer->decompose(array_merge($decompositionInput, ['max_steps' => 2]));
structuralCheck($bounded['cut'] === true && count($bounded['steps']) === 2 && $bounded['status'] === 'BOUNDED_PARTIAL', 'Explicit step budget must cut decomposition without silent truncation.');

$ownPrecedence = $decomposer->decompose([
    'topic' => 'part:x',
    'relations' => [
        ['concept' => 'part:x', 'rel' => 'has_part', 'object' => 'part:generic', 'own' => false],
        ['concept' => 'part:x', 'rel' => 'made_of', 'object' => 'mat:steel'],
    ],
]);
structuralCheck($ownPrecedence['steps'][0]['rel'] === 'made_of' && $ownPrecedence['steps'][0]['items'] === ['mat:steel'], 'Own material must take precedence over inherited parts.');
structuralCheck($ownPrecedence['unknown'] === ['mat:steel'], 'Simple material without relations becomes an explicit unknown leaf.');

$badDecomposition = false;
try {
    $decomposer->decompose(['topic' => 'part:x', 'relations' => [['concept' => 'part:x', 'rel' => 'unknown_rel', 'object' => 'part:y']]]);
} catch (InvalidArgumentException) {
    $badDecomposition = true;
}
structuralCheck($badDecomposition, 'Unsupported decomposition relation must be rejected.');

$mechanism = new MechanismChainReasoner();
$mechanismInput = [
    'whole' => 'system:bike',
    'parts' => ['part:pedal', 'part:chain', 'part:wheel'],
    'origin_verbs' => ['lineage'],
    'events' => [
        ['event_id' => 'e1', 'subject' => 'agent:rider', 'verb' => 'act/turn'],
        ['event_id' => 'e2', 'subject' => 'part:pedal', 'verb' => 'act/turn'],
        ['event_id' => 'e3', 'subject' => 'part:chain', 'verb' => 'act/pull'],
        ['event_id' => 'e4', 'subject' => 'part:wheel', 'verb' => 'act/rotate'],
        ['event_id' => 'e5', 'subject' => 'system:bike', 'verb' => 'move/roll'],
        ['event_id' => 'e6', 'subject' => 'part:wheel', 'verb' => 'lineage/make'],
        ['event_id' => 'e7', 'subject' => 'part:pedal', 'verb' => 'damage/break'],
    ],
    'causal_edges' => [
        ['cause' => 'e1', 'effect' => 'e2'],
        ['cause' => 'e2', 'effect' => 'e3'],
        ['cause' => 'e3', 'effect' => 'e4'],
        ['cause' => 'e4', 'effect' => 'e5'],
    ],
];
$beforeMechanismInput = $mechanismInput;
$mechanismResult = $mechanism->analyze($mechanismInput);
structuralCheck($mechanismInput === $beforeMechanismInput, 'Mechanism analysis must not mutate its input.');
structuralCheck($mechanismResult['format'] === MechanismChainReasoner::FORMAT, 'Mechanism format must be versioned.');
structuralCheck($mechanismResult['status'] === 'MECHANISM_CHAIN_CANDIDATE_ONLY', 'Mechanism chain must be candidate-only.');
$chainIds = array_column($mechanismResult['chain'], 'event_id');
structuralCheck($chainIds === ['e1', 'e2', 'e3', 'e4', 'e5'], 'Mechanism must select the longest causal chain including its external trigger.');
structuralCheck($mechanismResult['external_triggers'] === ['e1'], 'Direct external cause must be reported as a trigger.');
structuralCheck($mechanismResult['excluded_origin_event_ids'] === ['e6'], 'Origin verb event must be excluded from work mechanism.');
structuralCheck($mechanismResult['distinct_members_involved'] === 4, 'Distinct participating member count must be reported.');
structuralCheck($mechanism->analyze($mechanismInput) === $mechanismResult, 'Mechanism analysis must be deterministic.');

$cycleMechanism = $mechanism->analyze([
    'whole' => 'whole:w',
    'parts' => ['part:p'],
    'events' => [
        ['event_id' => 'r', 'subject' => 'whole:w', 'verb' => 'act/start'],
        ['event_id' => 'a', 'subject' => 'part:p', 'verb' => 'act/a'],
        ['event_id' => 'b', 'subject' => 'whole:w', 'verb' => 'act/b'],
    ],
    'causal_edges' => [
        ['cause' => 'r', 'effect' => 'a'],
        ['cause' => 'a', 'effect' => 'b'],
        ['cause' => 'b', 'effect' => 'a'],
    ],
]);
structuralCheck(array_column($cycleMechanism['chain'], 'event_id') === ['r', 'a', 'b'], 'Cycle must be cut per path without hanging or repeating events.');

$tieMechanism = $mechanism->analyze([
    'whole' => 'whole:w',
    'parts' => ['part:p'],
    'events' => [
        ['event_id' => 'r1', 'subject' => 'part:p', 'verb' => 'act/a'],
        ['event_id' => 'x1', 'subject' => 'part:p', 'verb' => 'act/b'],
        ['event_id' => 'r2', 'subject' => 'part:p', 'verb' => 'act/c'],
        ['event_id' => 'x2', 'subject' => 'whole:w', 'verb' => 'act/d'],
    ],
    'causal_edges' => [
        ['cause' => 'r1', 'effect' => 'x1'],
        ['cause' => 'r2', 'effect' => 'x2'],
    ],
]);
structuralCheck(array_column($tieMechanism['chain'], 'event_id') === ['r2', 'x2'], 'Equal-length chains must prefer the chain through more distinct members.');

$badMechanism = false;
try {
    $mechanism->analyze([
        'whole' => 'whole:w',
        'events' => [['event_id' => 'a', 'subject' => 'whole:w', 'verb' => 'act']],
        'causal_edges' => [['cause' => 'a', 'effect' => 'missing']],
    ]);
} catch (InvalidArgumentException) {
    $badMechanism = true;
}
structuralCheck($badMechanism, 'Causal edge to an undeclared event must be rejected.');

$counterfactual = new CounterfactualPartRemoval();
$counterfactualBase = [
    'whole' => 'furniture:chair',
    'part' => 'part:backrest',
    'parts_of' => [
        'furniture:chair' => ['part:seat', 'part:backrest', 'part:leg'],
        'furniture:stool' => ['part:seat', 'part:leg'],
    ],
    'essential_parts' => [
        'furniture:chair' => [
            ['part' => 'part:seat', 'note' => 'seat essential'],
            ['part' => 'part:backrest', 'note' => 'backrest essential'],
        ],
        'furniture:stool' => [['part' => 'part:seat', 'note' => 'seat essential']],
    ],
    'essential_notes' => [
        'furniture:chair' => 'chair essential note',
        'furniture:stool' => 'stool essential note',
        'part:leg' => 'leg essential note',
    ],
    'genus' => ['furniture:chair' => 'furniture:seat'],
    'siblings' => ['furniture:chair' => ['furniture:stool']],
    'functions' => ['part:leg' => ['fn:support'], 'part:seat' => ['fn:seat']],
    'isa' => ['part:leg' => ['part:base'], 'part:wood-leg' => ['part:leg']],
];
$beforeCounterfactual = $counterfactualBase;
$brokenResult = $counterfactual->analyze($counterfactualBase);
structuralCheck($counterfactualBase === $beforeCounterfactual, 'Counterfactual analysis must not mutate its input.');
structuralCheck($brokenResult['part_of'] === true && $brokenResult['matched_part'] === 'part:backrest', 'Removing an explicit part must match it.');
structuralCheck($brokenResult['broken'] === true && $brokenResult['broken_note'] === 'backrest essential', 'Removing an essential part must break the declared essential trait.');
structuralCheck($brokenResult['to'] === 'furniture:stool' && $brokenResult['to_note'] === 'stool essential note', 'Residual whole must match the sibling whose essential parts remain and that does not need the removed part.');
structuralCheck($brokenResult['remain'] === ['part:seat', 'part:leg'], 'Remaining parts must exclude the matched part.');
structuralCheck($brokenResult['status'] === 'COUNTERFACTUAL_CANDIDATE_ONLY' && $brokenResult['fact_promotion'] === false, 'Counterfactual result must remain candidate-only.');

$chain = [
    ['event_id' => 'm1', 'subject' => 'furniture:chair', 'verb' => 'act/start'],
    ['event_id' => 'm2', 'subject' => 'part:leg', 'verb' => 'act/support'],
    ['event_id' => 'm3', 'subject' => 'part:seat', 'verb' => 'act/hold'],
    ['event_id' => 'm4', 'subject' => 'part:leg', 'verb' => 'act/finish'],
];
$legResult = $counterfactual->analyze(array_merge($counterfactualBase, [
    'part' => 'part:leg',
    'mechanism_chain' => $chain,
]));
structuralCheck($legResult['broken'] === false, 'Removing a non-essential part must keep essence intact.');
structuralCheck($legResult['lost'] === ['fn:support'], 'Purposes supplied only by the removed part must be reported as lost.');
structuralCheck($legResult['breaks'] === ['event_id' => 'm3', 'subject' => 'part:seat', 'verb' => 'act/hold'], 'Mechanism chain break must be the first later event with another subject.');
structuralCheck($legResult['part_note'] === 'leg essential note', 'Removed part essential note must be preserved when a mechanism is supplied.');

$subtypeResult = $counterfactual->analyze(array_merge($counterfactualBase, ['part' => 'part:wood-leg']));
structuralCheck($subtypeResult['part_of'] === true && $subtypeResult['matched_part'] === 'part:leg', 'Subtype request must map to the stored matched part.');
structuralCheck($subtypeResult['remain'] === ['part:seat', 'part:backrest'], 'Matched subtype must remove the stored part from the remainder.');

$absentResult = $counterfactual->analyze(array_merge($counterfactualBase, ['part' => 'part:wheel']));
structuralCheck($absentResult['part_of'] === false && $absentResult['matched_part'] === null && $absentResult['broken'] === false, 'Non-part must be reported as not part of the whole.');

$readiness = new PrototypeReadinessGate();
$readyInput = [
    'parents' => [
        [
            'id' => 'parent:a',
            'facts' => [
                ['field' => 'material', 'status' => 'confirmed'],
                ['field' => 'shape', 'status' => 'verified'],
            ],
            'slots' => ['material', 'shape'],
        ],
        [
            'id' => 'parent:b',
            'facts' => [
                ['field' => 'material', 'status' => 'known'],
                ['field' => 'shape', 'status' => 'confirmed'],
            ],
            'slots' => ['material', 'shape'],
        ],
    ],
    'context' => [
        'required_slots' => ['material', 'shape'],
        'source_kinds' => ['src-a', 'src-b', 'src-c', 'src-d', 'src-a'],
        'new_share' => 0.05,
        'unfound' => [],
    ],
];
$beforeReadyInput = $readyInput;
$ready = $readiness->check($readyInput);
structuralCheck($readyInput === $beforeReadyInput, 'Readiness gate must not mutate its input.');
structuralCheck($ready['format'] === PrototypeReadinessGate::FORMAT, 'Readiness format must be versioned.');
structuralCheck($ready['ready'] === true && $ready['failed'] === [], 'Complete explicit readiness dossier must be ready.');
structuralCheck($ready['evidence']['confirmed'] === 4 && $ready['evidence']['known'] === 4 && $ready['evidence']['share'] === 1.0, 'Evidence share must count confirmed statuses over all facts.');
structuralCheck($ready['source_kinds'] === ['src-a', 'src-b', 'src-c', 'src-d'], 'Source kinds must be unique and ordered.');
structuralCheck($ready['execution_authorized'] === false && $ready['truth_verified'] === false, 'Readiness gate must not authorize truth or execution.');

$notReady = $readiness->check([
    'parents' => [
        ['id' => 'p1', 'facts' => [['field' => 'material', 'status' => 'hypothesis']], 'slots' => ['material', 'missing_slot']],
        ['id' => 'p2', 'facts' => [['field' => 'material', 'status' => 'candidate']], 'slots' => ['material']],
    ],
    'context' => ['source_kinds' => ['only-one'], 'new_share' => 0.5],
]);
structuralCheck($notReady['ready'] === false, 'Incomplete dossier must not be ready.');
structuralCheck($notReady['failed'] === ['slots', 'evidence', 'saturation', 'sources', 'unfound_list'], 'Every failed readiness check must be listed explicitly.');
structuralCheck($notReady['parents'][0]['missing'] === ['missing_slot'], 'Missing parent slot must be reported.');

$ruleOverride = $readiness->check(array_merge($readyInput, ['rules' => ['required_source_kinds' => 5]]));
structuralCheck($ruleOverride['ready'] === false && $ruleOverride['failed'] === ['sources'], 'Explicit rule overrides must be applied.');
$badRule = false;
try {
    $readiness->check(array_merge($readyInput, ['rules' => ['unknown_rule' => 1]]));
} catch (InvalidArgumentException) {
    $badRule = true;
}
structuralCheck($badRule, 'Unknown readiness rule must be rejected.');

$aligner = new PrototypeSlotAligner();
$alignerInput = [
    'parents' => [
        [
            'id' => 'class:a',
            'facts' => [
                ['field' => 'material', 'rel' => 'material', 'kind' => 'relation', 'value' => 'mat:steel', 'range' => 'mat:material', 'proof' => ['fact:a:material']],
                ['field' => 'has_part', 'rel' => 'has_part', 'value' => 'part:leg-a', 'role' => 'uses:support', 'set_valued' => true, 'func_role' => true, 'proof' => ['fact:a:leg']],
                ['field' => 'param:mass', 'rel' => 'param:mass', 'kind' => 'measure', 'value' => '5', 'unit' => 'kg', 'proof' => ['fact:a:mass']],
                ['field' => 'color', 'rel' => 'color', 'value' => 'col:red', 'proof' => ['fact:a:color']],
            ],
        ],
        [
            'id' => 'class:b',
            'facts' => [
                ['field' => 'material', 'rel' => 'material', 'kind' => 'relation', 'value' => 'mat:wood', 'range' => 'mat:material', 'proof' => ['fact:b:material']],
                ['field' => 'has_part', 'rel' => 'has_part', 'value' => 'part:leg-b', 'role' => 'uses:support', 'set_valued' => true, 'func_role' => true, 'proof' => ['fact:b:leg']],
                ['field' => 'param:mass', 'rel' => 'param:mass', 'kind' => 'measure', 'value' => '4', 'unit' => 'kg', 'proof' => ['fact:b:mass']],
            ],
        ],
    ],
    'alphas' => ['class:a' => 2, 'class:b' => 1],
    'isa' => ['class:a' => ['class:base'], 'class:b' => ['class:base']],
    'opposite_of' => [['from' => 'mat:steel', 'to' => 'mat:wood', 'proof' => ['opp:steel-wood']]],
];
$beforeAlignerInput = $alignerInput;
$alignment = $aligner->align($alignerInput);
structuralCheck($alignerInput === $beforeAlignerInput, 'Slot alignment must not mutate its input.');
structuralCheck($alignment['format'] === PrototypeSlotAligner::FORMAT, 'Alignment format must be versioned.');
structuralCheck(abs($alignment['alphas']['class:a'] - 2 / 3) < 1e-9 && abs($alignment['alphas']['class:b'] - 1 / 3) < 1e-9, 'Parent shares must normalize to one.');
structuralCheck($alignment['distance'] === 2 && $alignment['common_ancestor'] === 'class:base', 'Evolutionary distance and common ancestor must follow explicit isa edges.');
structuralCheck($alignment['stats'] === ['common' => 1, 'complementary' => 1, 'conflicting' => 1, 'incompatible' => 1], 'Slot categories must be counted exactly.');
$slotsByKey = [];
foreach ($alignment['slots'] as $slot) {
    $slotsByKey[$slot['spec']['key']] = $slot;
}
structuralCheck(array_keys($slotsByKey) === ['param:mass', 'rel:color', 'rel:has_part:role:uses:support', 'rel:material'], 'Aligned slots must be sorted by slot key.');
structuralCheck($slotsByKey['rel:material']['category'] === 'incompatible' && $slotsByKey['rel:material']['conflicts'][0]['proof'] === ['opp:steel-wood'], 'Explicit opposite relations must mark the slot incompatible with proof.');
structuralCheck($slotsByKey['rel:has_part:role:uses:support']['category'] === 'common' && count($slotsByKey['rel:has_part:role:uses:support']['candidates']) === 2, 'Parts with the same functional role must align into one common slot.');
$freeCandidate = null;
foreach ($slotsByKey['rel:color']['candidates'] as $candidate) {
    if (($candidate['meta']['free'] ?? false) === true) {
        $freeCandidate = $candidate;
    }
}
structuralCheck($slotsByKey['rel:color']['category'] === 'complementary' && $freeCandidate !== null, 'Complementary slot must carry an explicit free none candidate.');
structuralCheck($freeCandidate['value'] === 'none' && abs($freeCandidate['share_weight'] - 1 / 3) < 1e-9 && $freeCandidate['meta']['missing'] === ['class:b'], 'Free candidate must receive the missing parent share.');
structuralCheck($aligner->align($alignerInput) === $alignment, 'Slot alignment must be deterministic.');

$collapseEngine = new SuperpositionCollapseEngine();
$collapseInput = [
    'alignment' => $alignment,
    'situation' => [
        'forbid' => ['mat:steel'],
        'bounds' => [['param' => 'mass', 'op' => '>=', 'val_si' => 4.5]],
    ],
    'arcs' => [
        [
            'a' => 'rel:material',
            'b' => 'rel:has_part:role:uses:support',
            'relation' => 'conflicts',
            'pairs' => [['mat:wood', 'part:leg-a']],
        ],
    ],
    'options' => ['max_prototypes' => 6, 'max_nodes' => 2000, 'adapter_weight' => 0.5],
];
$beforeCollapseInput = $collapseInput;
$collapse = $collapseEngine->collapse($collapseInput);
structuralCheck($collapseInput === $beforeCollapseInput, 'Superposition collapse must not mutate its input.');
structuralCheck($collapse['format'] === SuperpositionCollapseEngine::FORMAT, 'Collapse format must be versioned.');
structuralCheck($collapse['consistent'] === true, 'Filtered superposition with non-empty required slots must stay consistent.');
structuralCheck($collapse['removed'] === 1, 'AC-3 conflict arc must remove the unsupported candidate exactly once.');
$collapseSlots = [];
foreach ($collapse['slots'] as $slot) {
    $collapseSlots[$slot['key']] = $slot;
}
structuralCheck($collapseSlots['rel:material']['values'] === ['mat:wood'], 'Forbidden candidate must be removed by unary filtering.');
structuralCheck($collapseSlots['param:mass']['values'] === ['5'], 'Numeric bound must remove out-of-bound values.');
structuralCheck($collapseSlots['rel:has_part:role:uses:support']['values'] === ['part:leg-b'], 'Conflict arc must leave the supported part candidate.');
structuralCheck(count($collapse['prototypes']) === 2, 'Search must return both bounded prototype recipes.');
structuralCheck((float) $collapse['prototypes'][0]['cost'] < (float) $collapse['prototypes'][1]['cost'], 'Prototypes must be ordered by ascending cost.');
structuralCheck($collapse['prototypes'][0]['values']['rel:color'] === 'col:red' && $collapse['prototypes'][1]['values']['rel:color'] === 'none', 'Free candidate must be explored as a separate ranked prototype.');
structuralCheck($collapse['prototypes'][0]['rank'] === 1 && $collapse['prototypes'][1]['rank'] === 2, 'Ranks must be assigned deterministically.');
structuralCheck($collapse['prototypes'][0]['deviation'] === 0.0 && abs($collapse['prototypes'][1]['deviation'] - 1 / 3) < 1e-6, 'Prototype deviation from parent shares must be reported.');
structuralCheck($collapse['winner_selected'] === false && $collapse['fact_promotion_performed'] === false, 'Collapse must not select a winner or promote facts.');
structuralCheck($collapseEngine->collapse($collapseInput) === $collapse, 'Superposition collapse must be deterministic.');

$emptyRequired = $collapseEngine->collapse([
    'alignment' => $alignment,
    'situation' => ['forbid' => ['mat:steel', 'mat:wood']],
]);
structuralCheck($emptyRequired['consistent'] === false && $emptyRequired['inconsistent'][0]['slot'] === 'rel:material' && $emptyRequired['inconsistent'][0]['reason'] === 'required_empty', 'Empty required domain must be reported as inconsistent.');
structuralCheck($emptyRequired['prototypes'] === [], 'Inconsistent superposition must not run prototype search.');

$requireMissing = $collapseEngine->collapse([
    'alignment' => $alignment,
    'situation' => ['require' => ['missing:value']],
]);
structuralCheck($requireMissing['consistent'] === false && $requireMissing['inconsistent'][0]['reason'] === 'require_missing', 'Absent required value must be reported explicitly.');

$mutationCollapse = $collapseEngine->collapse([
    'alignment' => $alignment,
    'situation' => [
        'forbid' => ['mat:steel'],
        'bounds' => [['param' => 'mass', 'op' => '>=', 'val_si' => 4.5]],
    ],
    'oppositions' => [['a' => 'col:red', 'b' => 'mat:wood']],
]);
$flagged = false;
$clean = false;
foreach ($mutationCollapse['prototypes'] as $prototype) {
    if ($prototype['values']['rel:color'] === 'col:red' && $prototype['values']['rel:material'] === 'mat:wood') {
        $flagged = $prototype['needs_mutation'] === true && $prototype['conflicts'] !== [];
    }
    if ($prototype['values']['rel:color'] === 'none') {
        $clean = $prototype['needs_mutation'] === false;
    }
}
structuralCheck($flagged && $clean, 'Opposed selected values must be flagged as needs_mutation without applying mutation.');

$requiresArc = $collapseEngine->collapse([
    'alignment' => $alignment,
    'situation' => [
        'forbid' => ['mat:steel'],
        'bounds' => [['param' => 'mass', 'op' => '>=', 'val_si' => 4.5]],
    ],
    'arcs' => [
        [
            'a' => 'rel:has_part:role:uses:support',
            'b' => 'rel:material',
            'relation' => 'requires',
            'pairs' => [['part:leg-a', 'mat:gold']],
        ],
    ],
]);
structuralCheck($requiresArc['removed'] === 1 && $requiresArc['consistent'] === true, 'Directed requires arc must remove an unsupported value while keeping unconstrained values.');

$readinessBlocked = $collapseEngine->collapse([
    'alignment' => $alignment,
    'situation' => [],
    'readiness' => [
        'parents' => [
            ['id' => 'class:a', 'facts' => [['field' => 'material', 'status' => 'candidate']], 'slots' => ['material']],
        ],
        'context' => ['source_kinds' => ['one'], 'new_share' => 0.5],
    ],
]);
structuralCheck($readinessBlocked['consistent'] === false && $readinessBlocked['reason'] === 'readiness_gate', 'Readiness gate failure must block prototype search.');
structuralCheck($readinessBlocked['readiness']['ready'] === false && $readinessBlocked['prototypes'] === [], 'Blocked readiness must not produce prototypes.');

$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'parietal.decompose_concept',
    'frontal.mechanism_chain',
    'frontal.counterfactual_removal',
    'frontal.proto_readiness',
    'parietal.prototype_slot_align',
    'frontal.superposition_collapse',
] as $procedureId) {
    structuralCheck(in_array($procedureId, $ids, true), 'New procedure must be registered: ' . $procedureId);
}

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'structural-prototype-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run structural and prototype internal capabilities through the single runtime'],
    'procedures' => [
        ['procedure_id' => 'parietal.decompose_concept', 'input' => $decompositionInput],
        ['procedure_id' => 'frontal.mechanism_chain', 'input' => $mechanismInput],
        ['procedure_id' => 'frontal.counterfactual_removal', 'input' => $counterfactualBase],
        ['procedure_id' => 'frontal.proto_readiness', 'input' => $readyInput],
        ['procedure_id' => 'parietal.prototype_slot_align', 'input' => $alignerInput],
        ['procedure_id' => 'frontal.superposition_collapse', 'input' => $collapseInput],
    ],
]);
structuralCheck(count($cycle['procedures']) === 6, 'Structural runtime cycle must report all six procedures.');
foreach ($cycle['procedures'] as $report) {
    structuralCheck($report['status'] === 'COMPLETED', 'Structural procedure must complete: ' . $report['procedure_id']);
}
structuralCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'Structural runtime must preserve non-promotion and no external action.');
structuralCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure structural and prototype procedures must not fabricate memory proposals.');

echo "PASS: structural and prototype capabilities fixtures.\n";
