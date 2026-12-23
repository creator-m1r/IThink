<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\FrontalLobe\DecisionRevisionPlanner;
use IThink\AgiPhp\Brain\FrontalLobe\TaskPlanParser;
use IThink\AgiPhp\Brain\LimbicSystem\MotiveResolver;
use IThink\AgiPhp\Brain\TemporalLobe\ClaimConsistencyAnalyzer;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function planningCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$vocab = [
    'word' => [
        'purpose' => ['to-be-able'],
        'first' => ['first'],
        'next' => ['then'],
        'last' => ['finally'],
        'else' => ['otherwise'],
        'if' => ['if'],
        'while' => ['while'],
        'repeat' => ['repeat'],
        'times' => ['times'],
        'then' => ['do'],
        'or' => ['or'],
        'conj' => ['and'],
    ],
    'label' => [
        'empty' => 'Task is empty.',
        'goal' => 'Goal',
        'check' => 'Check',
        'no' => 'No',
        'yes' => 'Yes',
        'loop_times' => 'Repeat {n} times',
        'loop_while' => 'While {c}',
        'by_act' => 'action',
        'by_kernel' => 'kernel {k}',
        'q_else' => 'What if {c} is false?',
        'q_short' => 'Step "{s}" is too short.',
        'q_long' => 'Plan is too large (max {max}).',
        'q_unknown' => 'How to do "{s}"?',
    ],
    'kernel' => ['inspect' => 'cmd:inspect', 'fix' => 'cmd:fix'],
];

$parser = new TaskPlanParser();
$emptyPlan = $parser::plan('   ', $vocab);
planningCheck($emptyPlan['format'] === TaskPlanParser::FORMAT && $emptyPlan['shape'] === 'empty' && $emptyPlan['questions'] === ['Task is empty.'], 'Empty task must produce empty plan and explicit question.');
$purposePlan = $parser::plan('to-be-able inspect part', $vocab);
planningCheck($purposePlan['shape'] === 'purpose' && $purposePlan['steps'] === [] && $purposePlan['signals'] === 0, 'Purpose phrase must not be parsed as plan.');

$orderedText = 'Task: inspect part then fix part finally report done';
$orderedPlan = $parser::plan($orderedText, $vocab);
planningCheck($orderedPlan['shape'] === 'linear' && $orderedPlan['signals'] === 3, 'Goal and ordering markers must produce linear signalled plan.');
planningCheck(array_column($orderedPlan['steps'], 'kind') === ['goal', 'action', 'action', 'action'], 'Goal must precede ordered actions.');
planningCheck($orderedPlan['steps'][0]['text'] === 'Task' && $orderedPlan['steps'][1]['text'] === 'Inspect part', 'Step sentences must capitalize first letter.');
planningCheck($orderedPlan['steps'][1]['after'] === [] && $orderedPlan['steps'][2]['after'] === [2] && $orderedPlan['steps'][3]['after'] === [3], 'Ordered steps must chain dependencies.');
planningCheck(TaskPlanParser::signalled($orderedPlan) === true, 'Ordered multi-step plan must be signalled.');

$loopPlan = $parser::plan('repeat inspect part 3 times', $vocab);
planningCheck($loopPlan['shape'] === 'looping' && count($loopPlan['steps']) === 1 && $loopPlan['steps'][0]['loop'] === ['times' => 3] && $loopPlan['signals'] === 1, 'Numeric repetition must parse into loop step.');
planningCheck(TaskPlanParser::signalled($loopPlan) === true, 'Single loop step must be signalled.');
$whilePlan = $parser::plan('while broken, repeat fix part', $vocab);
planningCheck($whilePlan['steps'][0]['kind'] === 'loop' && $whilePlan['steps'][0]['loop'] === ['while' => 'Broken'] && $whilePlan['steps'][0]['text'] === 'Fix part', 'While loop must preserve condition and action.');
$branchPlan = $parser::plan('if alpha and beta, do fix part otherwise if gamma, do inspect part otherwise report done', $vocab);
planningCheck($branchPlan['shape'] === 'branching' && $branchPlan['signals'] === 0 && $branchPlan['questions'] === [], 'Condition chain must produce branching plan without plan signal.');
planningCheck(count($branchPlan['steps']) === 5, 'Condition chain must create five linked steps.');
planningCheck($branchPlan['steps'][0]['kind'] === 'condition' && $branchPlan['steps'][0]['logic'] === 'and' && $branchPlan['steps'][0]['parts'] === ['Alpha', 'beta'], 'Condition logic must split conjunction into parts.');
planningCheck($branchPlan['steps'][1]['branch'] === ['if' => 1, 'on' => true] && $branchPlan['steps'][2]['branch'] === ['if' => 1, 'on' => false], 'First branch must link true and false steps to condition.');
planningCheck($branchPlan['steps'][3]['branch'] === ['if' => 3, 'on' => true] && $branchPlan['steps'][2]['after'] === [1] && $branchPlan['steps'][4]['after'] === [3], 'Chained otherwise-if and final otherwise must link correctly.');
$openBranch = $parser::plan('if alpha, do fix part', $vocab);
planningCheck($openBranch['shape'] === 'branching' && count($openBranch['questions']) === 1 && str_contains($openBranch['questions'][0], 'Alpha'), 'Open condition without else must produce else question.');
planningCheck(TaskPlanParser::signalled($branchPlan) === false, 'Branch-only plan must not be signalled.');

$shortPlan = $parser::plan('fix; inspect part', $vocab);
planningCheck($shortPlan['shape'] === 'linear' && in_array('Step "Fix" is too short.', $shortPlan['questions'], true), 'Short single-word step must produce explicit question.');
$largeParts = [];
for ($i = 1; $i <= 21; $i++) {
    $largeParts[] = 'inspect part ' . $i;
}
$largePlan = $parser::plan(implode('; ', $largeParts), $vocab);
planningCheck($largePlan['shape'] === 'too_large' && count($largePlan['steps']) === 20 && str_contains($largePlan['questions'][0], 'max 20'), 'Too large plan must be capped and explicitly reported.');

$bindPlan = $parser::plan('inspect part; fix part', $vocab);
$boundPlan = TaskPlanParser::bind($bindPlan, $vocab, static function (string $text): array {
    return ['act' => $text === 'Fix part' ? 'act:fix' : null];
});
planningCheck($boundPlan['steps'][0]['status'] === 'kernel' && $boundPlan['steps'][0]['kernel'] === 'cmd:inspect' && $boundPlan['steps'][0]['act'] === null, 'Unmatched step with kernel stem must get kernel status.');
planningCheck($boundPlan['steps'][1]['status'] === 'act' && $boundPlan['steps'][1]['act'] === 'act:fix', 'Resolved act must receive act status.');
planningCheck($boundPlan['questions'] === [], 'Successfully matched steps must not add questions.');
$unknownBound = TaskPlanParser::bind($parser::plan('report done; fix part', $vocab), $vocab, static fn (string $text): array => ['act' => null]);
planningCheck($unknownBound['steps'][0]['status'] === 'unknown' && in_array('How to do "Report done"?', $unknownBound['questions'], true), 'Unknown step must produce explicit question.');
$rendered = TaskPlanParser::render($boundPlan, $vocab);
planningCheck($rendered === "1. Inspect part [kernel cmd:inspect]\n2. Fix part [action]", 'Rendered plan must use explicit labels and statuses.');
$badPlan = false;
try {
    TaskPlanParser::signalled(['steps' => 'bad', 'questions' => [], 'signals' => 0]);
} catch (InvalidArgumentException) {
    $badPlan = true;
}
planningCheck($badPlan, 'Malformed plan must be rejected.');
$badVocab = false;
try {
    TaskPlanParser::plan('inspect part', ['word' => ['first' => 'not-list'], 'label' => [], 'kernel' => []]);
} catch (InvalidArgumentException) {
    $badVocab = true;
}
planningCheck($badVocab, 'Malformed vocabulary must be rejected.');

$motiveResolver = new MotiveResolver();
$motiveInput = [
    'subject' => 'animal:dog',
    'act' => 'eat',
    'isa' => [
        'animal:dog' => ['animal:canine'],
        'animal:canine' => ['animal:living'],
        'animal:cat' => ['animal:canine'],
        'worker:one' => ['worker:class'],
        'thing:car' => ['obj:nonliving'],
    ],
    'drives' => [
        'animal:dog' => [['act' => 'eat', 'kind' => 'motive', 'cause' => 'hunger', 'why' => 'needs energy']],
        'animal:canine' => [['act' => 'bark', 'kind' => 'motive', 'cause' => 'territory', 'why' => 'defends territory']],
    ],
    'drive_rules' => [
        'animal:canine' => [
            ['act' => '*', 'kind' => 'rule', 'cause' => 'generic canine', 'why' => 'class rule canine'],
            ['act' => 'bark', 'kind' => 'rule', 'cause' => 'specific bark', 'why' => 'specific rule'],
        ],
        'animal:living' => [['act' => '*', 'kind' => 'rule', 'cause' => 'survival', 'why' => 'living rule']],
        'worker:class' => [
            ['act' => '*', 'kind' => 'rule', 'cause' => 'generic worker', 'why' => 'class rule worker'],
            ['act' => 'join', 'kind' => 'rule', 'cause' => 'specific join', 'why' => 'specific rule'],
        ],
        'obj:matter' => [['act' => '*', 'kind' => 'rule', 'cause' => 'energy', 'why' => 'inert rule']],
    ],
    'analogies' => [
        ['subject' => 'analog:device', 'drives' => [['act' => 'move', 'kind' => 'motive', 'cause' => 'fuel', 'why' => 'analogy drive']]],
    ],
    'heads' => ['animal:canine' => 'Canine', 'worker:class' => 'Worker', 'analog:device' => 'Device'],
    'living_class' => 'animal:living',
    'matter_class' => 'obj:matter',
];
$beforeMotiveInput = $motiveInput;
$ownMotive = $motiveResolver->resolve($motiveInput);
planningCheck($motiveInput === $beforeMotiveInput, 'Motive resolution must not mutate its input.');
planningCheck($ownMotive['format'] === MotiveResolver::FORMAT && $ownMotive['status'] === 'MOTIVE_CANDIDATE_ONLY', 'Motive result must be versioned and candidate-only.');
planningCheck($ownMotive['layer'] === 'own' && $ownMotive['known'] === true && $ownMotive['result']['origin'] === 'own' && $ownMotive['result']['act'] === 'eat', 'Own drive must resolve without hypothesis.');
$genusMotive = $motiveResolver->resolve(array_merge($motiveInput, ['act' => 'bark']));
planningCheck($genusMotive['layer'] === 'genus' && $genusMotive['known'] === true && $genusMotive['result']['origin'] === 'genus:Canine' && $genusMotive['result']['cause'] === 'territory', 'Genus drive must resolve with genus origin.');
$ruleMotive = $motiveResolver->resolve(array_merge($motiveInput, ['subject' => 'worker:one', 'act' => 'join']));
planningCheck($ruleMotive['layer'] === 'class_rule' && $ruleMotive['known'] === false && $ruleMotive['result']['hypothesis'] === true && $ruleMotive['result']['cause'] === 'specific join', 'Class rule must prefer specific act over wildcard and mark hypothesis.');
planningCheck($ruleMotive['result']['origin'] === 'class_rule:Worker' && $ruleMotive['result']['act'] === 'join', 'Class rule origin must name head and requested act.');
$wildcardMotive = $motiveResolver->resolve(array_merge($motiveInput, ['subject' => 'worker:one', 'act' => 'swim']));
planningCheck($wildcardMotive['layer'] === 'class_rule' && $wildcardMotive['result']['cause'] === 'generic worker', 'Wildcard class rule must apply when no specific rule matches.');
$inertMotive = $motiveResolver->resolve(array_merge($motiveInput, ['subject' => 'thing:car', 'act' => 'roll']));
planningCheck($inertMotive['layer'] === 'inert_rule' && $inertMotive['result']['origin'] === 'inert_rule' && $inertMotive['known'] === false, 'Non-living subject must use inert-class rule as hypothesis.');
$analogyInput = array_merge($motiveInput, ['subject' => 'thing:car', 'act' => 'move']);
$analogyInput['drive_rules'] = [];
$analogyMotive = $motiveResolver->resolve($analogyInput);
planningCheck($analogyMotive['layer'] === 'analogy' && $analogyMotive['result']['origin'] === 'analogy:Device' && $analogyMotive['result']['act'] === 'move' && $analogyMotive['known'] === false, 'Analogy must supply a hypothesis drive when rules are absent.');
$unknownMotive = $motiveResolver->resolve(['subject' => 'thing:box', 'act' => 'open']);
planningCheck($unknownMotive['result'] === null && $unknownMotive['known'] === false && $unknownMotive['layer'] === null, 'Missing explicit drives must return no motive.');
$badMotive = false;
try {
    $motiveResolver->resolve(['subject' => 'x', 'drives' => ['x' => [['act' => 'a', 'kind' => 'k', 'cause' => 'c']]]]);
} catch (InvalidArgumentException) {
    $badMotive = true;
}
planningCheck($badMotive, 'Drive missing required why must be rejected.');

$consistency = new ClaimConsistencyAnalyzer();
planningCheck(ClaimConsistencyAnalyzer::century(1643) === 17 && ClaimConsistencyAnalyzer::centurySpan(1643) === [1601, 1700], 'Positive century must map to year span.');
planningCheck(ClaimConsistencyAnalyzer::century(-287) === -3 && ClaimConsistencyAnalyzer::centurySpan(-287) === [-300, -201], 'Negative century must map without zero year assumptions.');
$centuryReport = $consistency->analyze(['operation' => 'century', 'year' => 1643]);
planningCheck($centuryReport['century'] === 17 && $centuryReport['span'] === [1601, 1700], 'Century operation must return explicit report.');

$reconcileInput = [
    'operation' => 'reconcile',
    'single_attributes' => ['born', 'city'],
    'exclude_sources' => ['infer'],
    'props' => [
        ['entity' => 'p1', 'attr' => 'born', 'value' => 1900, 'source' => 's2'],
        ['entity' => 'p1', 'attr' => 'born', 'value' => 1901, 'source' => 's1'],
        ['entity' => 'p1', 'attr' => 'born', 'value' => 1900, 'source' => 's3'],
        ['entity' => 'p1', 'attr' => 'born', 'value' => 1902, 'source' => 'infer'],
        ['entity' => 'p2', 'attr' => 'city', 'value' => 'X', 'source' => 's1'],
        ['entity' => 'p2', 'attr' => 'city', 'value' => 'X', 'source' => 's2'],
        ['entity' => 'p3', 'attr' => 'other', 'value' => 'a', 'source' => 's1'],
        ['entity' => 'p3', 'attr' => 'other', 'value' => 'b', 'source' => 's2'],
    ],
    'statements' => [
        ['id' => 'st1', 'source' => 's1', 'subj' => 'bob', 'act' => 'born', 'obj' => '1900', 'neg' => 0],
        ['id' => 'st2', 'source' => 's2', 'subj' => 'bob', 'act' => 'born', 'obj' => '1900', 'neg' => 0],
        ['id' => 'st3', 'source' => 's3', 'subj' => 'bob', 'act' => 'born', 'obj' => '1900', 'neg' => 1],
        ['id' => 'st0', 'source' => 's1', 'subj' => '', 'act' => 'x', 'obj' => 'y', 'neg' => 0],
    ],
];
$beforeReconcileInput = $reconcileInput;
$reconciled = $consistency->analyze($reconcileInput);
planningCheck($reconcileInput === $beforeReconcileInput, 'Reconciliation must not mutate its input.');
planningCheck($reconciled['format'] === ClaimConsistencyAnalyzer::FORMAT && $reconciled['operation'] === 'reconcile', 'Reconcile report must be versioned.');
planningCheck($reconciled['conflict_count'] === 3 && $reconciled['agree_count'] === 1, 'Reconcile must count one property conflict, two negation conflicts and one agreement.');
planningCheck($reconciled['props_considered'] === 5 && $reconciled['statements_considered'] === 3, 'Reconcile must report considered counts after explicit filtering.');
$propConflict = $reconciled['conflicts'][0];
planningCheck($propConflict === [
    'id' => 'kx:p1:born:1',
    'kind' => 'prop',
    'subject' => 'p1',
    'attr' => 'born',
    'a_value' => '1901',
    'a_source' => 's1',
    'b_value' => '1900',
    'b_source' => 's2',
    'rule' => 'conflict.single',
], 'Property conflict must preserve both values and sources in deterministic order.');
$negConflict = $reconciled['conflicts'][1];
planningCheck($negConflict['kind'] === 'statement' && $negConflict['id'] === 'kx:st1:st3' && $negConflict['a_value'] === '0' && $negConflict['b_value'] === '1' && $negConflict['rule'] === 'conflict.neg', 'Statement negation conflict must preserve both sides.');
planningCheck($reconciled['agrees'][0] === ['a' => 'st1', 'b' => 'st2', 'rel' => 'agrees', 'rule' => 'agree.statement'], 'Agreement between different sources must be reported.');

$togetherInput = [
    'operation' => 'together',
    'a' => 'p1',
    'b' => 'p2',
    'props' => [
        ['entity' => 'p1', 'attr' => 'born', 'y_from' => 1900, 'source' => 's1'],
        ['entity' => 'p1', 'attr' => 'died', 'y_from' => 1980, 'source' => 's1'],
        ['entity' => 'p2', 'attr' => 'born', 'y_from' => 1950, 'source' => 's1'],
        ['entity' => 'p2', 'attr' => 'died', 'y_from' => null, 'source' => 's1'],
        ['entity' => 'p3', 'attr' => 'died', 'y_from' => 1890, 'source' => 's1'],
        ['entity' => 'p4', 'attr' => 'born', 'y_from' => 1970, 'source' => 's1'],
        ['entity' => 'p4', 'attr' => 'died', 'y_from' => 1960, 'source' => 's1'],
        ['entity' => 'p5', 'attr' => 'born', 'y_from' => 1900, 'source' => 's1'],
        ['entity' => 'p5', 'attr' => 'born', 'y_from' => 1901, 'source' => 's2'],
        ['entity' => 'p5', 'attr' => 'died', 'y_from' => 1950, 'source' => 's1'],
        ['entity' => 'p6', 'attr' => 'born', 'y_from' => 1960, 'source' => 's1'],
        ['entity' => 'p6', 'attr' => 'died', 'y_from' => 2000, 'source' => 's1'],
    ],
];
$togetherYes = $consistency->analyze($togetherInput);
planningCheck($togetherYes['answer'] === 'yes' && $togetherYes['a'] === [1900, 1980] && $togetherYes['b'] === [1950, null], 'Birth inside complete lifespan must answer yes.');
planningCheck($togetherYes['missing'] === [['p2', 'died']] && $togetherYes['disputed'] === [] && $togetherYes['invalid'] === [], 'Together must report missing year without inventing it.');
$togetherNo = $consistency->analyze(array_merge($togetherInput, ['a' => 'p2', 'b' => 'p3']));
planningCheck($togetherNo['answer'] === 'no', 'One born after the other died must answer no.');
$togetherInvalid = $consistency->analyze(array_merge($togetherInput, ['a' => 'p1', 'b' => 'p4']));
planningCheck($togetherInvalid['invalid'] === ['p4'] && $togetherInvalid['answer'] === 'unknown', 'Born-after-died entity must make answer unknown and list invalid.');
$togetherDisputed = $consistency->analyze(array_merge($togetherInput, [
    'a' => 'p5',
    'b' => 'p6',
    'conflicts' => [['kind' => 'prop', 'subject' => 'p5', 'attr' => 'born']],
]));
planningCheck($togetherDisputed['answer'] === 'no' && $togetherDisputed['a'] === [null, 1950] && $togetherDisputed['disputed'] === [['p5', 'born']] && in_array(['p5', 'born'], $togetherDisputed['missing'], true), 'Disputed attribute must be removed and reported.');
$badTogether = false;
try {
    $consistency->analyze(['operation' => 'together', 'a' => 'x', 'b' => 'y', 'props' => [['entity' => 'x', 'attr' => 'born', 'y_from' => '1900', 'source' => 's']]]);
} catch (InvalidArgumentException) {
    $badTogether = true;
}
planningCheck($badTogether, 'Non-integer year must be rejected.');

$planner = new DecisionRevisionPlanner();
$flat = $planner->flatten([
    'loads' => ['F' => 5],
    'meta' => ['tags' => ['a', 'b'], 'n' => 2],
    'title' => 'demo',
]);
planningCheck($flat === [
    'loads.F' => 5,
    'F' => 5,
    'meta.tags' => '["a","b"]',
    'tags' => '["a","b"]',
    'meta.n' => 2,
    'n' => 2,
    'title' => 'demo',
], 'Flatten must preserve dotted paths, short aliases and JSON for lists.');
$revisionInput = [
    'before' => ['loads' => ['F' => 5], 'material' => 'steel'],
    'after' => ['loads' => ['F' => 12], 'material' => 'steel'],
    'project' => 'proj-a',
    'decisions' => [
        ['seq' => 1, 'point' => 'choose motor', 'project' => 'proj-a', 'assumptions' => ['depends on loads.F'], 'invalidation' => [['param' => 'loads.F', 'op' => '>', 'value' => 10]], 'grounds' => []],
        ['seq' => 2, 'point' => 'pick bolt', 'project' => 'proj-a', 'assumptions' => ['uses material grade'], 'grounds' => ['decision:1']],
        ['seq' => 3, 'point' => 'old choice', 'project' => 'proj-a', 'superseded_by' => 4],
        ['seq' => 4, 'point' => 'other project', 'project' => 'proj-b', 'invalidation' => [['param' => 'loads.F', 'op' => '>', 'value' => 0]]],
        ['seq' => 5, 'point' => 'assumption change', 'project' => 'proj-a', 'assumptions' => ['loads.F must stay below limit'], 'grounds' => []],
        ['seq' => 6, 'point' => 'false prefix', 'project' => 'proj-a', 'assumptions' => ['loads.Foo value'], 'grounds' => []],
    ],
];
$beforeRevisionInput = $revisionInput;
$revisionPlan = $planner->analyzePatch($revisionInput);
planningCheck($revisionInput === $beforeRevisionInput, 'Decision revision planning must not mutate its input.');
planningCheck($revisionPlan['format'] === DecisionRevisionPlanner::FORMAT && $revisionPlan['status'] === 'REVIEW_PLAN_CANDIDATE_ONLY', 'Revision plan must be versioned and candidate-only.');
planningCheck($revisionPlan['changed'] === ['loads.F', 'F'] && $revisionPlan['changed_count'] === 2, 'Changed numeric paths and their short aliases must be listed.');
planningCheck($revisionPlan['active_decision_count'] === 4 && $revisionPlan['revision_count'] === 3, 'Project filter and superseded flag must limit active decisions and revisions.');
$revisionsBySeq = [];
foreach ($revisionPlan['revisions'] as $revision) {
    $revisionsBySeq[$revision['seq']] = $revision;
}
planningCheck(array_keys($revisionsBySeq) === [1, 2, 5], 'Revision plan must include invalidation, cascade and assumption hits only.');
planningCheck($revisionsBySeq[1]['reasons'] === ['invalidation', 'assumption:loads.F'], 'Decision 1 must record invalidation and assumption reasons.');
planningCheck($revisionsBySeq[2]['reasons'] === ['depends:1'], 'Decision 2 must be pulled in by dependency cascade.');
planningCheck($revisionsBySeq[5]['reasons'] === ['assumption:loads.F'], 'Decision 5 must be pulled in by parameter mention.');
planningCheck(!isset($revisionsBySeq[6]), 'Superstring assumption must not trigger parameter mention.');
planningCheck($revisionsBySeq[1]['changed'] === ['loads.F', 'F'], 'Every revision must carry changed parameters.');
planningCheck($revisionPlan['decision_mutation_performed'] === false && $revisionPlan['journal_written'] === false, 'Revision plan must not mutate decisions or write journal.');
$allProjects = $planner->analyzePatch(array_merge($revisionInput, ['project' => '']));
planningCheck($allProjects['active_decision_count'] === 5 && isset(array_column($allProjects['revisions'], 'seq', 'seq')[4]), 'Empty project filter must include all active projects.');
$noChange = $planner->analyzePatch(array_merge($revisionInput, ['after' => $revisionInput['before']]));
planningCheck($noChange['changed'] === [] && $noChange['revisions'] === [] && $noChange['revision_count'] === 0, 'Unchanged specification must produce no revisions.');
$badRevision = false;
try {
    $planner->analyzePatch(array_merge($revisionInput, ['decisions' => [['seq' => 1], ['seq' => 1]]]));
} catch (InvalidArgumentException) {
    $badRevision = true;
}
planningCheck($badRevision, 'Duplicate decision seq must be rejected.');
$badCondition = false;
try {
    $planner->analyzePatch(array_merge($revisionInput, ['decisions' => [['seq' => 1, 'invalidation' => [['param' => 'x', 'op' => '~', 'value' => 1]]]]]));
} catch (InvalidArgumentException) {
    $badCondition = true;
}
planningCheck($badCondition, 'Unsupported revision condition operator must be rejected.');

$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'frontal.task_plan',
    'limbic.motive_resolve',
    'temporal.claim_consistency',
    'frontal.decision_revision_plan',
] as $procedureId) {
    planningCheck(in_array($procedureId, $ids, true), 'New procedure must be registered: ' . $procedureId);
}

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'planning-motive-consistency-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run planning, motive, consistency and revision procedures through the single runtime'],
    'procedures' => [
        ['procedure_id' => 'frontal.task_plan', 'input' => ['operation' => 'plan', 'task' => $orderedText, 'vocab' => $vocab]],
        ['procedure_id' => 'limbic.motive_resolve', 'input' => $motiveInput],
        ['procedure_id' => 'temporal.claim_consistency', 'input' => $reconcileInput],
        ['procedure_id' => 'frontal.decision_revision_plan', 'input' => $revisionInput],
    ],
]);
planningCheck(count($cycle['procedures']) === 4, 'New runtime cycle must report all four procedures.');
foreach ($cycle['procedures'] as $report) {
    planningCheck($report['status'] === 'COMPLETED', 'New procedure must complete: ' . $report['procedure_id']);
}
planningCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'New cycle must preserve non-promotion and no external action.');
planningCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure planning, motive, consistency and revision procedures must not fabricate memory proposals.');

echo "PASS: planning, motive, consistency and revision capability fixtures.\n";
