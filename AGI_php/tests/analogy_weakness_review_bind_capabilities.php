<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\FrontalLobe\HypothesisMetaReviewer;
use IThink\AgiPhp\Brain\FrontalLobe\WeaknessRemedyAnalyzer;
use IThink\AgiPhp\Brain\ParietalLobe\PrototypeSlotAligner;
use IThink\AgiPhp\Brain\ParietalLobe\PrototypeSlotBinder;
use IThink\AgiPhp\Brain\ParietalLobe\StructuralAnalogyEngine;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function analogyCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$analogyEngine = new StructuralAnalogyEngine();
$analogySnapshot = [
    'version' => 'snap-1',
    'entities' => [
        ['id' => 'src:car', 'title' => 'Car'],
        ['id' => 'src:engine', 'title' => 'Engine'],
        ['id' => 'src:wheel', 'title' => 'Wheel'],
        ['id' => 'tgt:vehicle', 'title' => 'Vehicle'],
        ['id' => 'tgt:motor', 'title' => 'Motor'],
        ['id' => 'tgt:wheel2', 'title' => 'Wheel2'],
    ],
    'links' => [
        ['from_id' => 'src:car', 'to_id' => 'src:engine', 'rel' => 'has_part'],
        ['from_id' => 'src:car', 'to_id' => 'src:wheel', 'rel' => 'has_part'],
        ['from_id' => 'src:car', 'to_id' => 'src:wheel', 'rel' => 'drives'],
        ['from_id' => 'src:car', 'to_id' => 'src:road', 'rel' => 'used_on'],
        ['from_id' => 'tgt:vehicle', 'to_id' => 'tgt:motor', 'rel' => 'has_part'],
        ['from_id' => 'tgt:vehicle', 'to_id' => 'tgt:wheel2', 'rel' => 'has_part'],
    ],
];
$analogyInput = ['source' => 'src:car', 'target' => 'tgt:vehicle', 'snapshot' => $analogySnapshot];
$beforeAnalogyInput = $analogyInput;
$fixedClock = static fn (): float => 10.0;
$analogy = $analogyEngine->analyze($analogyInput, $fixedClock);
analogyCheck($analogyInput === $beforeAnalogyInput, 'Structural analogy must not mutate its input.');
analogyCheck($analogy['format'] === StructuralAnalogyEngine::FORMAT, 'Analogy format must be versioned.');
analogyCheck($analogy['status'] === 'ANALOGY_HYPOTHESIS_ONLY', 'Analogy must remain hypothesis-only.');
analogyCheck($analogy['mapping'] === [
    ['source' => 'src:car', 'target' => 'tgt:vehicle'],
    ['source' => 'src:engine', 'target' => 'tgt:motor'],
    ['source' => 'src:wheel', 'target' => 'tgt:wheel2'],
], 'Analogy must map stable sorted neighbours.');
analogyCheck(count($analogy['matched']) === 2, 'Analogy must record both matched edges.');
analogyCheck($analogy['matched'][0]['source_edge'] === 'src:car:has_part:src:engine' && $analogy['matched'][0]['target_edge'] === 'tgt:vehicle:has_part:tgt:motor', 'Matched edge pair must preserve source/target ids.');
analogyCheck(count($analogy['transfers']) === 1, 'Missing target relation to a mapped neighbour must create one transfer hypothesis.');
analogyCheck($analogy['transfers'][0]['id'] === 't1' && $analogy['transfers'][0]['proposition'] === ['subject' => 'tgt:vehicle', 'predicate' => 'drives', 'object' => 'tgt:wheel2'], 'Transfer proposition must use mapped target nodes.');
analogyCheck($analogy['transfers'][0]['status'] === 'hypothesis' && $analogy['transfers'][0]['based_on'] === ['src:car:drives:src:wheel', 'mapping:src:car:tgt:vehicle'], 'Transfer must cite source edge and mapping basis.');
analogyCheck($analogy['question_kind'] === 'verify_transfers' && str_contains((string) $analogy['question'], 'drives -> tgt:wheel2'), 'Transfer must produce a verification question.');
analogyCheck($analogy['used']['nodes'] === 3 && $analogy['used']['edges'] === 2 && $analogy['used']['elapsed_ms'] === 0, 'Analogy usage statistics must be reported.');
analogyCheck($analogyEngine->analyze($analogyInput, $fixedClock) === $analogy, 'Analogy must be deterministic for a fixed clock.');

$noCommonInput = [
    'source' => 'a',
    'target' => 'b',
    'snapshot' => [
        'tables' => [
            'entity' => [['id' => 'a', 'label' => 'A'], ['id' => 'b', 'label' => 'B'], ['id' => 'x', 'label' => 'X']],
            'link' => [['from_id' => 'a', 'to_id' => 'x', 'rel' => 'rel']],
        ],
    ],
];
$noCommon = $analogyEngine->analyze($noCommonInput, $fixedClock);
analogyCheck($noCommon['matched'] === [] && $noCommon['transfers'] === [] && $noCommon['question_kind'] === 'no_common_links', 'No matched edges must produce a focus question.');
analogyCheck($noCommon['limits'] === ['nodes' => 100, 'transfers' => 20], 'Default analogy limits must be explicit.');
$slowCalls = 0;
$slowClock = static function () use (&$slowCalls): float {
    $slowCalls++;
    return $slowCalls === 1 ? 0.0 : 3.0;
};
$timeBounded = $analogyEngine->analyze($analogyInput, $slowClock);
analogyCheck($timeBounded['time_budget_exceeded'] === true && count($timeBounded['mapping']) === 1 && $timeBounded['matched'] === [], 'Wall-clock budget must stop mapping traversal explicitly.');
$badAnalogy = false;
try {
    $analogyEngine->analyze(['source' => 'src:car', 'target' => 'src:car', 'snapshot' => $analogySnapshot], $fixedClock);
} catch (InvalidArgumentException) {
    $badAnalogy = true;
}
analogyCheck($badAnalogy, 'Identical analogy endpoints must be rejected.');
$missingAnalogy = false;
try {
    $analogyEngine->analyze(['source' => 'missing', 'target' => 'tgt:vehicle', 'snapshot' => $analogySnapshot], $fixedClock);
} catch (InvalidArgumentException) {
    $missingAnalogy = true;
}
analogyCheck($missingAnalogy, 'Missing analogy entity must be rejected.');
$unknownAnalogyField = false;
try {
    $analogyEngine->analyze(['source' => 'src:car', 'target' => 'tgt:vehicle', 'snapshot' => $analogySnapshot, 'extra' => 1], $fixedClock);
} catch (InvalidArgumentException) {
    $unknownAnalogyField = true;
}
analogyCheck($unknownAnalogyField, 'Unknown analogy field must be rejected.');

$weaknessAnalyzer = new WeaknessRemedyAnalyzer();
$weaknessInput = [
    'topic' => 'obj:table',
    'material_class' => 'obj:material',
    'relations' => [
        ['concept' => 'obj:table', 'rel' => 'has_part', 'object' => 'part:leg', 'from' => 'obj:table'],
        ['concept' => 'obj:table', 'rel' => 'made_of', 'object' => 'mat:wood', 'from' => 'obj:table'],
        ['concept' => 'part:leg', 'rel' => 'made_of', 'object' => 'mat:wood', 'from' => 'part:leg'],
        ['concept' => 'part:leg', 'rel' => 'made_from', 'object' => 'mat:steel', 'from' => 'part:leg'],
    ],
    'isa' => [
        'obj:table' => ['obj:furniture'],
        'obj:furniture' => ['obj:artifact'],
        'mat:wood' => ['mat:metal', 'obj:material'],
        'mat:steel' => ['obj:material'],
        'mat:titanium' => ['obj:material'],
    ],
    'weaknesses' => [
        ['concept' => 'obj:table', 'part' => 'part:leg', 'failure' => 'break', 'cause' => 'event:overload', 'note' => 'leg can break'],
        ['concept' => 'obj:table', 'part' => 'part:leg', 'failure' => 'break', 'cause' => 'duplicate', 'note' => 'duplicate'],
        ['concept' => 'obj:furniture', 'failure' => 'break', 'note' => 'furniture breaks'],
        ['concept' => 'mat:wood', 'failure' => 'rot', 'note' => 'wood rots'],
    ],
    'remedies' => [
        ['failure' => 'break', 'target' => '*', 'action' => 'generic fix'],
        ['failure' => 'break', 'target' => 'part:leg', 'action' => 'replace leg'],
        ['failure' => 'break', 'target' => 'mat:steel', 'action' => 'steel brace'],
        ['failure' => 'break', 'target' => 'obj:furniture', 'action' => 'furniture fix'],
    ],
    'weakness_params' => ['break' => 'strength', 'rot' => 'strength'],
    'measures' => [
        ['concept' => 'mat:wood', 'param' => 'strength_bending', 'num' => 40, 'den' => 1, 'unit' => 'MPa', 'title' => 'wood strength'],
        ['concept' => 'mat:steel', 'param' => 'strength_bending', 'num' => 250, 'den' => 1, 'unit' => 'MPa', 'title' => 'steel strength'],
        ['concept' => 'mat:titanium', 'param' => 'strength_bending', 'num' => 120, 'den' => 1, 'unit' => 'MPa', 'title' => 'titanium strength'],
        ['concept' => 'mat:wood', 'param' => 'strength_other', 'num' => 900, 'den' => 1, 'unit' => 'MPa', 'title' => 'other wood strength'],
    ],
];
$beforeWeaknessInput = $weaknessInput;
$weakness = $weaknessAnalyzer->analyze($weaknessInput);
analogyCheck($weaknessInput === $beforeWeaknessInput, 'Weakness analysis must not mutate its input.');
analogyCheck($weakness['format'] === WeaknessRemedyAnalyzer::FORMAT && $weakness['status'] === 'WEAKNESS_CANDIDATE_ONLY', 'Weakness result must be versioned and candidate-only.');
analogyCheck($weakness['count'] === 3, 'Weakness analysis must deduplicate by part/failure/owner and follow explicit sources.');
$byAddr = [];
foreach ($weakness['weaknesses'] as $item) {
    $byAddr[$item['addr']] = $item;
}
$legWeakness = $byAddr['weakness:obj:table#1'];
analogyCheck($legWeakness['where'] === 'part:leg' && $legWeakness['owner'] === 'obj:table' && $legWeakness['part'] === 'part:leg', 'Weakness must resolve part and owner.');
analogyCheck($legWeakness['genus'] === false && $legWeakness['cause'] === 'event:overload' && $legWeakness['note'] === 'leg can break', 'Weakness must preserve cause, note and genus flag.');
analogyCheck(array_column($legWeakness['remedies'], 'action') === ['generic fix', 'replace leg', 'steel brace'], 'Remedies must match wildcard, exact part and made_from material in input order.');
analogyCheck($legWeakness['alt'] === ['mat' => 'mat:wood', 'alt' => 'mat:steel', 'title' => 'wood strength', 'unit' => 'MPa', 'v_mat' => [40, 1], 'v_alt' => [250, 1]], 'Stronger material must be chosen by rational comparison in the same unit.');
$furnitureWeakness = $byAddr['weakness:obj:furniture#1'];
analogyCheck($furnitureWeakness['owner'] === 'obj:furniture' && $furnitureWeakness['genus'] === true && $furnitureWeakness['where'] === 'obj:furniture', 'Genus weakness must be marked and inherit source order.');
analogyCheck(array_column($furnitureWeakness['remedies'], 'action') === ['generic fix', 'furniture fix'], 'Genus remedy must match exact genus remedy.');
$woodWeakness = $byAddr['weakness:mat:wood#1'];
analogyCheck($woodWeakness['alt'] === ['mat' => 'mat:wood', 'alt' => 'mat:steel', 'title' => 'wood strength', 'unit' => 'MPa', 'v_mat' => [40, 1], 'v_alt' => [250, 1]], 'Material-class fallback must find mine material and the strongest other material by rational comparison.');
$weaknessAgain = $weaknessAnalyzer->analyze($weaknessInput);
analogyCheck($weaknessAgain === $weakness, 'Weakness analysis must be deterministic.');
$badWeakness = false;
try {
    $weaknessAnalyzer->analyze(array_merge($weaknessInput, ['measures' => [['concept' => 'x', 'param' => 'p', 'num' => 1, 'den' => 0, 'unit' => 'u']]]));
} catch (InvalidArgumentException) {
    $badWeakness = true;
}
analogyCheck($badWeakness, 'Zero measure denominator must be rejected.');

$metaReviewer = new HypothesisMetaReviewer();
$groundedInput = [
    'subject' => 's:1',
    'relation' => 'has_part',
    'hypothesis' => [
        'value' => 'o:1',
        'evidence' => ['rule:body1=>r1', 'rule:body2=>r2', 'other:ignored'],
        'origin' => ['rule' => 0.5, 'base' => 0.2],
        'score' => 0.9,
        'state' => 'HYPOTHESIS',
        'checks' => ['self' => true],
    ],
    'alternatives' => [['score' => 0.8]],
    'rules' => [
        'body1' => [3, 4, 0.6],
        'body2' => ['support' => 4, 'made' => 5, 'conf' => 0.5],
    ],
    'chains' => [
        'body1' => [['n0', 'r', 'n1', 'r', 'n2']],
        'body2' => [['n0', 'r', 'n2', 'r', 'n3']],
    ],
    'slice_fans' => ['n1' => 10, 'n2' => 5],
    'global_fan' => ['o:1' => 10],
    'kinds' => ['k1', 'k2', 'k3'],
];
$beforeGrounded = $groundedInput;
$groundedReview = $metaReviewer->review($groundedInput);
analogyCheck($groundedInput === $beforeGrounded, 'Hypothesis meta review must not mutate its input.');
analogyCheck($groundedReview['format'] === HypothesisMetaReviewer::FORMAT, 'Meta review format must be versioned.');
analogyCheck($groundedReview['verdict'] === 'grounded' && $groundedReview['flaws'] === [] && $groundedReview['notes'] === [], 'Grounded hypothesis must have no flaws or notes.');
analogyCheck(count($groundedReview['cause']) === 3, 'Cause must contain two path rules and the base predictor.');
analogyCheck($groundedReview['cause'][0]['kind'] === 'path_rule' && $groundedReview['cause'][0]['conf'] === 0.6 && $groundedReview['cause'][0]['support'] === 3.0 && $groundedReview['cause'][0]['made'] === 4.0, 'Path rule cause must preserve rule statistics.');
analogyCheck($groundedReview['cause'][2] === ['kind' => 'base', 'score' => 0.2], 'Base cause must be appended with its score.');
analogyCheck($groundedReview['consequence'] === ['kinds' => 3, 'kinds_sample' => ['k1', 'k2', 'k3'], 'inverse' => 'o:1 part_of s:1'], 'Consequence must include inverse relation candidate.');
analogyCheck(count($groundedReview['algorithm']) === 6 && $groundedReview['algorithm'][3]['score'] === 0.9 && $groundedReview['algorithm'][5]['verdict'] === 'grounded', 'Algorithm steps must record fuse and verdict inputs.');
analogyCheck($groundedReview['journal_written'] === false && $groundedReview['fact_promotion'] === false, 'Meta review must not write journal or promote facts.');
analogyCheck($metaReviewer->review($groundedInput) === $groundedReview, 'Meta review must be deterministic.');

$suspectReview = $metaReviewer->review([
    'subject' => 's:2',
    'relation' => 'part_of',
    'hypothesis' => [
        'value' => 'o:2',
        'evidence' => ['rule:b=>'],
        'origin' => ['rule' => 1.0, 'base' => 1.0],
        'score' => 1.0,
    ],
    'alternatives' => [['score' => 0.99]],
    'rules' => ['b' => [1, 2, 0.1]],
    'chains' => ['b' => [['a', 'r', 'hub', 'r', 'z']]],
    'slice_fans' => ['hub' => 999],
]);
analogyCheck($suspectReview['verdict'] === 'suspect', 'Hypothesis with low confidence, single chain and thin margin must be suspect.');
analogyCheck($suspectReview['flaws'] === ['low_conf', 'single_chain', 'thin_margin'], 'Suspect flaws must be listed in deterministic order.');
analogyCheck($suspectReview['notes'] === ['hub_path'], 'Hub path must remain a non-fatal note.');
analogyCheck($suspectReview['consequence']['inverse'] === 'o:2 has_part s:2', 'Part-of inverse consequence must be reported.');

$weakReview = $metaReviewer->review([
    'subject' => 's:3',
    'relation' => 'other_rel',
    'hypothesis' => [
        'value' => 'o:3',
        'evidence' => ['rule:b=>'],
        'origin' => ['rule' => 1.0],
        'score' => 0.5,
    ],
    'rules' => ['b' => [5, 6, 0.5]],
    'chains' => ['b' => [['a', 'r', 'b'], ['a', 'r', 'c']]],
    'global_fan' => ['o:3' => 200],
]);
analogyCheck($weakReview['verdict'] === 'weak' && $weakReview['flaws'] === [] && $weakReview['notes'] === ['generic_value'], 'Without base grounding and flaws hypothesis must be weak with generic note.');
analogyCheck($weakReview['consequence']['inverse'] === null, 'Unrelated inverse consequence must be null.');
$badReview = false;
try {
    $metaReviewer->review(['subject' => 's', 'relation' => 'r', 'hypothesis' => ['value' => 'v', 'evidence' => [], 'origin' => [], 'score' => 'high']]);
} catch (InvalidArgumentException) {
    $badReview = true;
}
analogyCheck($badReview, 'Non-numeric hypothesis score must be rejected.');

$aligner = new PrototypeSlotAligner();
$bindAlignment = $aligner->align([
    'parents' => [
        ['id' => 'parent:a', 'facts' => [
            ['field' => 'material', 'rel' => 'material', 'value' => 'mat:steel', 'range' => 'mat:material', 'proof' => ['p:a:mat']],
            ['field' => 'color', 'rel' => 'color', 'value' => 'col:red', 'range' => 'col:color', 'proof' => ['p:a:color']],
            ['field' => 'shape', 'rel' => 'shape', 'value' => 'shape:round', 'range' => 'shape:shape', 'proof' => ['p:a:shape']],
            ['field' => 'has_part', 'rel' => 'has_part', 'value' => 'part:leg-a', 'role' => 'uses:support', 'set_valued' => true, 'func_role' => true, 'proof' => ['p:a:leg']],
            ['field' => 'attachment', 'rel' => 'attachment', 'value' => 'part:mount-a', 'role' => 'uses:mount', 'set_valued' => true, 'func_role' => true, 'proof' => ['p:a:mount']],
        ]],
        ['id' => 'parent:b', 'facts' => [
            ['field' => 'material', 'rel' => 'material', 'value' => 'mat:wood', 'range' => 'mat:material', 'proof' => ['p:b:mat']],
            ['field' => 'has_part', 'rel' => 'has_part', 'value' => 'part:leg-b', 'role' => 'uses:support', 'set_valued' => true, 'func_role' => true, 'proof' => ['p:b:leg']],
        ]],
    ],
    'isa' => [
        'mat:wood' => ['mat:material'],
        'mat:steel' => ['mat:material'],
        'mat:titanium' => ['mat:material'],
        'mat:glass' => ['mat:material'],
        'mat:forbidden' => ['mat:material'],
    ],
]);
$bindInput = [
    'alignment' => $bindAlignment,
    'situation' => [
        'forbid' => ['mat:forbidden', 'shape:forbidden', 'col:blue'],
        'require' => ['mat:titanium'],
        'pins' => ['slot:ignored' => 'col:green'],
        'environment' => ['forbid' => ['part:unused']],
    ],
    'candidate_pools' => [
        'rel:material' => [
            ['value' => 'mat:titanium', 'use' => 2, 'proof' => ['pool:titanium']],
            ['value' => 'mat:glass', 'use' => 5, 'proof' => ['pool:glass']],
            ['value' => 'mat:forbidden', 'use' => 10, 'proof' => ['pool:forbidden']],
            ['value' => 'mat:steel', 'use' => 10, 'proof' => ['pool:present']],
        ],
        'rel:color' => [
            ['value' => 'col:blue', 'use' => 10, 'proof' => ['pool:blue']],
            ['value' => 'col:green', 'use' => 0, 'proof' => ['pool:green']],
            ['value' => 'col:red', 'use' => 10, 'proof' => ['pool:present']],
        ],
        'rel:shape' => [
            ['value' => 'shape:square', 'use' => 0, 'proof' => ['pool:square']],
            ['value' => 'shape:forbidden', 'use' => 10, 'proof' => ['pool:forbidden']],
        ],
        'rel:attachment:role:uses:mount' => [
            ['value' => 'part:mount-b', 'role' => 'uses:mount', 'use' => 1, 'proof' => ['pool:mount']],
            ['value' => 'part:decor-b', 'role' => 'uses:decor', 'use' => 5, 'proof' => ['pool:decor']],
        ],
    ],
    'isa' => [
        'mat:wood' => ['mat:material'],
        'mat:steel' => ['mat:material'],
        'mat:titanium' => ['mat:material'],
        'mat:glass' => ['mat:material'],
        'mat:forbidden' => ['mat:material'],
    ],
    'oppositions' => [['a' => 'col:red', 'b' => 'col:blue']],
];
$beforeBindInput = $bindInput;
$binder = new PrototypeSlotBinder();
$bound = $binder->bind($bindInput);
analogyCheck($bindInput === $beforeBindInput, 'Prototype slot binding must not mutate its input.');
analogyCheck($bound['format'] === PrototypeSlotAligner::FORMAT, 'Bound alignment must keep aligner format for collapse.');
analogyCheck($bound['bindings'] === ['rel:attachment:role:uses:mount' => 1, 'rel:color' => 1, 'rel:material' => 2, 'rel:shape' => 1], 'Binding counts must reflect added candidates per slot in slot order.');
$boundSlots = [];
foreach ($bound['slots'] as $slot) {
    $boundSlots[$slot['spec']['key']] = $slot;
}
$materialCandidates = $boundSlots['rel:material']['candidates'];
analogyCheck(array_column($materialCandidates, 'value') === ['mat:steel', 'mat:wood', 'mat:titanium', 'mat:glass'], 'Bound material candidates must be ordered by score then value after present values.');
analogyCheck($materialCandidates[2]['origin_parent'] === 'bound' && $materialCandidates[2]['share_weight'] === 0.5 && $materialCandidates[2]['meta']['bound'] === true && $materialCandidates[2]['meta']['score'] === 7.0, 'Required matching candidate must receive score and minimum share weight.');
analogyCheck($materialCandidates[3]['meta']['score'] === 4.0, 'Pool usage must be capped at three in candidate score.');
$colorCandidates = $boundSlots['rel:color']['candidates'];
analogyCheck(array_column($colorCandidates, 'value') === ['col:red', 'col:green'], 'Forbidden and present candidates must not be bound; free candidate must be removed after successful binding.');
analogyCheck($colorCandidates[1]['share_weight'] === 0.5 && $colorCandidates[1]['meta']['score'] === 5.0, 'Pinned candidate must receive free weight and pin score bonus.');
$attachmentCandidates = $boundSlots['rel:attachment:role:uses:mount']['candidates'];
analogyCheck(array_column($attachmentCandidates, 'value') === ['part:mount-a', 'part:mount-b'], 'Functional role filter must admit only matching role candidate.');
analogyCheck($binder->bind($bindInput) === $bound, 'Prototype slot binding must be deterministic.');
$limitedInput = $bindInput;
$limitedInput['limit'] = 1;
$limited = $binder->bind($limitedInput);
$limitedMaterial = null;
foreach ($limited['slots'] as $slot) {
    if ($slot['spec']['key'] === 'rel:material') {
        $limitedMaterial = $slot;
    }
}
analogyCheck($limited['bindings']['rel:material'] === 1 && array_column($limitedMaterial['candidates'], 'value') === ['mat:steel', 'mat:wood', 'mat:titanium'], 'Explicit limit must cap added candidates to best score.');
$badBinder = false;
try {
    $binder->bind(array_merge($bindInput, ['alignment' => ['format' => 'wrong']]));
} catch (InvalidArgumentException) {
    $badBinder = true;
}
analogyCheck($badBinder, 'Wrong alignment format must be rejected by binder.');
$badBinderPool = false;
try {
    $binder->bind(array_merge($bindInput, ['candidate_pools' => ['rel:material' => [['value' => ['bad']]]]]));
} catch (InvalidArgumentException) {
    $badBinderPool = true;
}
analogyCheck($badBinderPool, 'Non-scalar pool value must be rejected.');

$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'parietal.structural_analogy',
    'frontal.weakness_remedies',
    'frontal.hypothesis_meta_review',
    'parietal.prototype_slot_bind',
] as $procedureId) {
    analogyCheck(in_array($procedureId, $ids, true), 'New procedure must be registered: ' . $procedureId);
}

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'analogy-weakness-bind-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run analogy, weakness, meta-review and slot binding through the single runtime'],
    'procedures' => [
        ['procedure_id' => 'parietal.structural_analogy', 'input' => $analogyInput],
        ['procedure_id' => 'frontal.weakness_remedies', 'input' => $weaknessInput],
        ['procedure_id' => 'frontal.hypothesis_meta_review', 'input' => $groundedInput],
        ['procedure_id' => 'parietal.prototype_slot_bind', 'input' => $bindInput],
    ],
]);
analogyCheck(count($cycle['procedures']) === 4, 'New runtime cycle must report all four procedures.');
foreach ($cycle['procedures'] as $report) {
    analogyCheck($report['status'] === 'COMPLETED', 'New procedure must complete: ' . $report['procedure_id']);
}
analogyCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'New runtime cycle must preserve non-promotion and no external action.');
analogyCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure analogy, weakness, review and binding procedures must not fabricate memory proposals.');

echo "PASS: analogy, weakness, meta-review and slot binding capability fixtures.\n";
