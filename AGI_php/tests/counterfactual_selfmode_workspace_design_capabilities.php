<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\ExperimentDesignEngine;
use IThink\AgiPhp\Brain\Cerebellum\SelfReliabilityCalibrator;
use IThink\AgiPhp\Brain\FrontalLobe\CounterfactualExperimentEngine;
use IThink\AgiPhp\Brain\FrontalLobe\GlobalWorkspaceAttention;
use IThink\AgiPhp\Brain\FrontalLobe\SelfModelEngine;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function designCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

// ── Counterfactual experiments ──────────────────────────────────────────────
$counterfactual = new CounterfactualExperimentEngine();
$dynamicsBase = [
    'environments' => [
        'env:earth' => ['parent' => null, 'params' => [['sym' => 'g', 'num' => 10, 'den' => 1]]],
        'env:moon' => ['parent' => null, 'params' => [['sym' => 'g', 'num' => 2, 'den' => 1]]],
    ],
    'env_names' => ['env:earth' => 'earth', 'env:moon' => 'moon'],
    'processes' => ['proc:fall', 'proc:stop'],
    'process_names' => ['proc:fall' => 'fall', 'proc:stop' => 'stop'],
    'process_rules' => [
        'proc:fall' => [
            ['sym' => 'object.v', 'expr' => 'object.v + exec.g * dt'],
            ['sym' => 'object.h', 'expr' => 'object.h + object.v * dt'],
        ],
    ],
    'process_triggers' => [
        'proc:fall' => [
            ['role' => 'object', 'state' => 'ground', 'cond' => 'object.h >= 7 and exec.g > 5', 'say' => 'height {object.h}', 'next' => 'proc:stop', 'stop' => true],
        ],
    ],
];
$fallScene = [
    'id' => 'scene:fall', 'env' => 'env:earth', 'process' => 'proc:fall',
    'roles' => ['object' => 'concept:ball'], 'set' => [], 'dt' => 0.5, 't_end' => 2,
];
$sweepInput = $dynamicsBase + ['operation' => 'sweep', 'scene' => $fallScene, 'envs' => ['env:earth', 'env:moon']];
$sweepBefore = $sweepInput;
$sweep = $counterfactual->analyze($sweepInput);
designCheck($sweepInput === $sweepBefore, 'Counterfactual sweep must not mutate input.');
designCheck($sweep['format'] === CounterfactualExperimentEngine::FORMAT && $sweep['dynamics_persisted'] === false, 'Counterfactual report must be versioned and non-persisted.');
$sweepResult = $sweep['result'];
designCheck($sweepResult['scene'] === 'proc:fall' && count($sweepResult['runs']) === 2 && $sweepResult['diverges'] === true, 'Sweep must compare two environments and detect divergence.');
designCheck($sweepResult['runs']['env:earth']['state'] === ['object' => 'ground'] && $sweepResult['runs']['env:earth']['t_last'] === 1.0, 'Earth run must trigger at one second.');
designCheck($sweepResult['runs']['env:moon']['state'] === [] && $sweepResult['runs']['env:moon']['t_last'] === 2.0, 'Moon run must not trigger and finish at t_end.');
designCheck($sweepResult['runs']['env:earth']['fired'] === ['height 7,5'], 'Earth fired transition text must be preserved.');
$moonChange = $sweepResult['changes']['env:moon'] ?? null;
designCheck($moonChange !== null && $moonChange['state'] === ['object'] && $moonChange['fired'] === ['a' => ['height 7,5'], 'b' => []], 'Change report must include state and fired differences.');
designCheck(isset($moonChange['t_last'], $moonChange['values']['object.v'], $moonChange['values']['object.h'], $moonChange['values']['exec.g']), 'Change report must include time and relative value differences.');
$singleEnv = $counterfactual->analyze(['operation' => 'sweep', 'scene' => $fallScene, 'envs' => ['env:earth']] + $dynamicsBase)['result'];
designCheck($singleEnv['diverges'] === null && $singleEnv['changes'] === [], 'Single environment must yield diverges null and no changes.');
$duplicateEnv = $counterfactual->analyze(['operation' => 'sweep', 'scene' => $fallScene, 'envs' => ['env:earth', 'env:earth']] + $dynamicsBase)['result'];
designCheck(count($duplicateEnv['runs']) === 1 && $duplicateEnv['diverges'] === null, 'Duplicate environments must collapse before comparison.');
$unknownEnv = false;
try {
    $counterfactual->analyze(['operation' => 'sweep', 'scene' => $fallScene, 'envs' => ['env:mars']] + $dynamicsBase);
} catch (InvalidArgumentException) {
    $unknownEnv = true;
}
designCheck($unknownEnv, 'Unknown environment must be rejected.');
$unknownProcess = false;
try {
    $counterfactual->analyze(['operation' => 'sweep', 'scene' => ['process' => 'proc:unknown'] + $fallScene, 'envs' => ['env:earth']] + $dynamicsBase);
} catch (InvalidArgumentException) {
    $unknownProcess = true;
}
designCheck($unknownProcess, 'Unknown process must be rejected.');
$noEnvs = false;
try {
    $counterfactual->analyze(['operation' => 'sweep', 'scene' => $fallScene, 'envs' => []] + $dynamicsBase);
} catch (InvalidArgumentException) {
    $noEnvs = true;
}
designCheck($noEnvs, 'Empty environments list must be rejected.');

$thresholdData = [
    'environments' => ['env:base' => ['parent' => null, 'params' => [['sym' => 'g', 'num' => 10, 'den' => 1]]]],
    'processes' => ['proc:lin'],
    'process_names' => ['proc:lin' => 'linear'],
    'process_rules' => ['proc:lin' => [['sym' => 'object.x', 'expr' => 'object.x + exec.g * dt']]],
    'process_triggers' => ['proc:lin' => [
        ['role' => 'object', 'state' => 'reached', 'cond' => 'object.x >= threshold', 'say' => 'reached {object.x}', 'next' => '', 'stop' => true],
    ]],
];
$thresholdScene = [
    'id' => 'scene:threshold', 'env' => 'env:base', 'process' => 'proc:lin',
    'roles' => ['object' => 'concept:ball'], 'set' => ['threshold' => 7], 'dt' => 0.5, 't_end' => 2,
];
$scan = $counterfactual->analyze([
    'operation' => 'threshold_scan', 'scene' => $thresholdScene, 'set_key' => 'threshold',
    'lo' => 2, 'hi' => 10, 'steps' => 5,
] + $thresholdData);
designCheck($scan['result']['key'] === 'threshold' && count($scan['result']['points']) === 5, 'Threshold scan must evaluate requested points.');
designCheck(array_column($scan['result']['points'], 'value') === [2.0, 4.0, 6.0, 8.0, 10.0], 'Threshold scan values must be evenly spaced.');
designCheck(abs((float) $scan['result']['changed_at'] - 6.0) < 1e-9, 'Threshold scan must find first changed outcome.');
$badSteps = false;
try {
    $counterfactual->analyze(['operation' => 'threshold_scan', 'scene' => $thresholdScene, 'set_key' => 'threshold', 'lo' => 2, 'hi' => 10, 'steps' => 13] + $thresholdData);
} catch (InvalidArgumentException) {
    $badSteps = true;
}
designCheck($badSteps, 'Threshold scan steps outside 2..12 must be rejected.');

$runA = ['state' => ['r' => 'a'], 'fired' => ['x'], 't_last' => 1.0, 'final' => ['v' => 1.0, 'w' => null]];
$runB = ['state' => ['r' => 'b'], 'fired' => ['y'], 't_last' => 1.5, 'final' => ['v' => 1.0, 'w' => 2.0]];
$diff = $counterfactual->analyze(['operation' => 'compare', 'a' => $runA, 'b' => $runB])['result'];
designCheck($diff === ['state' => ['r'], 'fired' => ['a' => ['x'], 'b' => ['y']], 't_last' => [1.0, 1.5]], 'Compare must omit negligible values and null-paired values.');
designCheck($counterfactual->analyze(['operation' => 'compare', 'a' => $runA, 'b' => $runA])['result'] === [], 'Identical runs must have empty differences.');

$causal = [
    ['cause' => 'ev:a', 'effect' => 'ev:b', 'n' => 1],
    ['cause' => 'ev:a', 'effect' => 'ev:c', 'n' => 2],
    ['cause' => 'ev:b', 'effect' => 'ev:d', 'n' => 3],
    ['cause' => 'ev:c', 'effect' => 'ev:d', 'n' => 4],
    ['cause' => 'ev:e', 'effect' => 'ev:d', 'n' => 5],
    ['cause' => 'ev:a', 'effect' => 'ev:f', 'n' => 6],
];
$ripple = $counterfactual->analyze(['operation' => 'ripple', 'causal' => $causal, 'events' => ['ev:a'], 'depth' => 2, 'width' => 2])['result'];
designCheck($ripple === [
    ['ev' => 'ev:b', 'from' => 'ev:a', 'depth' => 1],
    ['ev' => 'ev:c', 'from' => 'ev:a', 'depth' => 1],
    ['ev' => 'ev:d', 'from' => 'ev:b', 'depth' => 2],
], 'Ripple must respect width and depth with deterministic order.');
$rippleWide = $counterfactual->analyze(['operation' => 'ripple', 'causal' => $causal, 'events' => ['ev:a'], 'depth' => 1, 'width' => 3])['result'];
designCheck(array_column($rippleWide, 'ev') === ['ev:b', 'ev:c', 'ev:f'], 'Ripple width must limit effects per node.');
$knockout = $counterfactual->analyze(['operation' => 'knockout', 'causal' => $causal, 'removed' => ['ev:a'], 'depth' => 3])['result'];
designCheck($knockout['removed'] === ['ev:a'], 'Knockout must echo removed nodes.');
designCheck(array_column($knockout['lost'], 'ev') === ['ev:b', 'ev:c', 'ev:f'] && $knockout['lost'][0]['depth'] === 1, 'Knockout must cascade lost consequences.');
designCheck($knockout['weak'] === [['ev' => 'ev:d', 'from' => 'ev:b', 'others' => ['ev:e']]], 'Knockout must report weakened consequences with remaining causes.');
$knockoutAll = $counterfactual->analyze(['operation' => 'knockout', 'causal' => $causal, 'removed' => ['ev:a', 'ev:e'], 'depth' => 3])['result'];
designCheck(in_array('ev:d', array_column($knockoutAll['lost'], 'ev'), true) && $knockoutAll['weak'] === [], 'Knocking out all causes must cascade to consequence.');
$badCausalOperation = false;
try {
    $counterfactual->analyze(['operation' => 'other']);
} catch (InvalidArgumentException) {
    $badCausalOperation = true;
}
designCheck($badCausalOperation, 'Unknown counterfactual operation must be rejected.');

// ── Self-model ──────────────────────────────────────────────────────────────
$selfModel = new SelfModelEngine();
$calibrationState = [
    'task:transport' => ['first_pass' => 10],
    'task:repair' => ['blocked' => 5, 'human_fixed' => 2],
    'goal:plan' => ['first_pass' => 2],
    'task:tiny' => ['first_pass' => 1],
];
$calibrator = new SelfReliabilityCalibrator();
$transportReliability = $calibrator->rate(['first_pass' => 10]);
$repairReliability = $calibrator->rate(['blocked' => 5, 'human_fixed' => 2]);
$selfInput = ['operation' => 'summary', 'calibration_state' => $calibrationState, 'min_cases' => 1];
$selfBefore = $selfInput;
$summary = $selfModel->analyze($selfInput);
designCheck($selfInput === $selfBefore, 'Self-model must not mutate input.');
designCheck($summary['format'] === SelfModelEngine::FORMAT, 'Self-model report must be versioned.');
$summaryResult = $summary['result'];
designCheck($summaryResult['strong'] === ['key_name' => 'task:transport', 'reliability' => $transportReliability, 'n' => 10], 'Strong key must use task with sufficient cases.');
designCheck($summaryResult['weak'] === ['key_name' => 'task:repair', 'reliability' => $repairReliability, 'n' => 7], 'Weak key must use worst task with sufficient cases.');
designCheck($summaryResult['keys'] === 4 && $summaryResult['cases'] === 20 && $summaryResult['reliable'] === 2, 'Summary must count keys, cases and reliable tasks.');
$summaryMin = $selfModel->analyze(['operation' => 'summary', 'calibration_state' => $calibrationState, 'min_cases' => 3])['result'];
designCheck($summaryMin['keys'] === 2 && $summaryMin['cases'] === 17 && $summaryMin['reliable'] === 1, 'Minimum cases filter must apply before summary.');
$summaryEmpty = $selfModel->analyze(['operation' => 'summary', 'calibration_state' => $calibrationState, 'min_cases' => 100])['result'];
designCheck($summaryEmpty === ['strong' => null, 'weak' => null, 'keys' => 0, 'cases' => 0, 'reliable' => 0], 'High minimum cases must produce empty summary.');
designCheck($selfModel->analyze(['operation' => 'say_code', 'calibration_state' => $calibrationState])['result']['code'] === 'self.weak', 'Speech code must report weak/strong statement when experience exists.');
designCheck($selfModel->analyze(['operation' => 'say_code', 'calibration_state' => $calibrationState, 'min_cases' => 100])['result']['code'] === 'self.weak.none', 'Speech code must report none for empty model.');
$labels = ['transport' => 'Транспорт', 'repair' => 'Ремонт', 'plan' => 'План', 'tiny' => 'Малый'];
$vars = $selfModel->analyze(['operation' => 'vars', 'calibration_state' => $calibrationState, 'task_labels' => $labels])['result'];
designCheck($vars === [
    'strong' => 'Транспорт', 'strong_pct' => '94', 'strong_n' => '10',
    'weak' => 'Ремонт', 'weak_pct' => '19', 'weak_n' => '7',
    'keys' => '4', 'cases' => '20', 'reliable' => '2',
], 'Speech variables must map labels, integer percentages and string counts.');
$skills = [
    ['id' => 'sk:transport', 'port' => 'port.transport', 'task' => 'transport', 'note' => 'move', 'cue' => 'перевезти; груз|люди', 'n' => 1],
    ['id' => 'sk:repair', 'port' => 'port.repair', 'task' => 'repair', 'note' => 'fix', 'cue' => 'починить; предмет', 'n' => 2],
    ['id' => 'sk:absent', 'port' => 'port.absent', 'task' => 'plan', 'note' => 'missing', 'cue' => 'план', 'n' => 3],
];
$ports = ['port.transport' => true, 'port.repair' => 'available'];
$skillList = $selfModel->analyze(['operation' => 'skills', 'skills' => $skills, 'ports' => $ports])['result']['skills'];
designCheck($skillList === [
    ['id' => 'sk:transport', 'port' => 'port.transport', 'task' => 'transport', 'note' => 'move', 'cue' => 'перевезти; груз|люди'],
    ['id' => 'sk:repair', 'port' => 'port.repair', 'task' => 'repair', 'note' => 'fix', 'cue' => 'починить; предмет'],
], 'Skills must filter absent ports and sort by n then id.');
$skillMatched = $selfModel->analyze([
    'operation' => 'skill', 'skills' => $skills, 'ports' => $ports, 'calibration_state' => $calibrationState,
    'lemmas' => ['ПЕРЕВЕЗТИ', 'ГРУЗ'],
])['result'];
designCheck($skillMatched === [
    'id' => 'sk:transport', 'port' => 'port.transport', 'task' => 'transport', 'note' => 'move',
    'cue' => 'перевезти; груз|люди', 'n' => 10, 'reliability' => $transportReliability,
], 'Skill lookup must match all cue groups case-insensitively and attach experience.');
$skillNoMatch = $selfModel->analyze(['operation' => 'skill', 'skills' => $skills, 'ports' => $ports, 'calibration_state' => $calibrationState, 'lemmas' => ['план']])['result'];
designCheck($skillNoMatch === null, 'Skill with absent port must not match.');
$skillsWithUnknownTask = array_merge($skills, [
    ['id' => 'sk:unknown', 'port' => 'port.transport', 'task' => 'unknown', 'note' => 'no exp', 'cue' => 'считать', 'n' => 4],
]);
$skillNoExperience = $selfModel->analyze(['operation' => 'skill', 'skills' => $skillsWithUnknownTask, 'ports' => $ports, 'lemmas' => ['считать']])['result'];
designCheck($skillNoExperience['n'] === 0 && $skillNoExperience['reliability'] === null, 'Skill without calibration row must report zero cases and null reliability.');
$badSelfOperation = false;
try {
    $selfModel->analyze(['operation' => 'other']);
} catch (InvalidArgumentException) {
    $badSelfOperation = true;
}
designCheck($badSelfOperation, 'Unknown self-model operation must be rejected.');
$badSelfCalibration = false;
try {
    $selfModel->analyze(['operation' => 'summary', 'calibration_state' => ['task:x' => ['bad' => 1]]]);
} catch (InvalidArgumentException) {
    $badSelfCalibration = true;
}
designCheck($badSelfCalibration, 'Invalid calibration counters must be rejected.');

// ── Global workspace ────────────────────────────────────────────────────────
$workspace = new GlobalWorkspaceAttention();
$wsInput = ['operation' => 'score', 'session' => 's1', 'kind' => 'goal_active', 'human_prio' => 1.0, 'payload' => ['blocks_goal' => true, 'voi' => 1.0, 'novelty' => 1.0], 'stale_cycles' => 0];
$wsBefore = $wsInput;
$scoreReport = $workspace->analyze($wsInput);
designCheck($wsInput === $wsBefore, 'Global workspace must not mutate input.');
designCheck($scoreReport['format'] === GlobalWorkspaceAttention::FORMAT && $scoreReport['result']['score'] === 11.2, 'Goal score must combine human, urgency, value and novelty.');
designCheck($workspace->analyze(['operation' => 'score', 'session' => 's1', 'kind' => 'unknown'])['result']['score'] === 0.0, 'Unknown coalition kind must score zero.');
designCheck($workspace->analyze(['operation' => 'subscribers', 'session' => 's1'])['result']['subscribers'] === ['analysis', 'planning', 'learning'], 'Default subscribers must parse pipe list.');
$customSubs = $workspace->analyze(['operation' => 'subscribers', 'session' => 's1', 'config' => ['subscribers' => 'a,b | c']]);
designCheck($customSubs['result']['subscribers'] === ['a', 'b', 'c'], 'Subscribers must split pipe and comma separators.');
$state = null;
$submit = function (array $input) use ($workspace, &$state): array {
    $input['session'] = 's1';
    if ($state !== null) {
        $input['state'] = $state;
    }
    $report = $workspace->analyze($input);
    $state = $report['state'];
    return $report['result'];
};
$goal = $submit(['operation' => 'submit', 'kind' => 'goal_active', 'item_id' => 'goal:build', 'payload' => ['blocks_goal' => true, 'voi' => 1.0, 'novelty' => 1.0], 'proof' => ['p1'], 'human_prio' => 1.0, 'cycle' => 1]);
designCheck($goal === ['item_id' => 'goal:build', 'kind' => 'goal_active', 'salience' => 11.2, 'state' => 'open'], 'Submit must return salience and open state.');
$risk = $submit(['operation' => 'submit', 'kind' => 'assumption_risk', 'item_id' => 'risk:oil', 'payload' => ['voi' => 0.5, 'novelty' => 0.2], 'proof' => ['p2'], 'human_prio' => 0.0, 'cycle' => 1]);
designCheck($risk['salience'] === 0.99, 'Risk score must use value, novelty and zero urgency.');
$submit(['operation' => 'submit', 'kind' => 'self_gap', 'item_id' => 'gap:data', 'payload' => [], 'proof' => [], 'human_prio' => 0.2, 'cycle' => 1]);
$submit(['operation' => 'submit', 'kind' => 'insight', 'item_id' => 'insight:new', 'payload' => ['novelty' => 1.0], 'proof' => [], 'human_prio' => 0.0, 'cycle' => 1]);
$submit(['operation' => 'submit', 'kind' => 'contradiction', 'item_id' => 'contra:two', 'payload' => [], 'proof' => [], 'human_prio' => 0.0, 'cycle' => 1]);
$focus = $workspace->analyze(['operation' => 'focus', 'session' => 's1', 'state' => $state])['result']['focus'];
designCheck(array_column($focus, 'item_id') === ['goal:build', 'insight:new', 'risk:oil', 'gap:data', 'contra:two'], 'Focus must order by salience, staleness, kind and id.');
$items = $workspace->analyze(['operation' => 'items', 'session' => 's1', 'kind' => 'assumption_risk', 'state' => $state])['result']['items'];
designCheck(count($items) === 1 && $items[0]['item_id'] === 'risk:oil', 'Items must filter by coalition kind.');
designCheck($workspace->analyze(['operation' => 'items', 'session' => 's1', 'kind' => 'unknown', 'state' => $state])['result']['items'] === [], 'Unknown item kind must return empty list.');
designCheck($workspace->analyze(['operation' => 'salience', 'session' => 's1', 'item_id' => 'goal:build', 'state' => $state])['result']['salience'] === 11.2, 'Salience lookup must return stored value.');
designCheck($workspace->analyze(['operation' => 'salience', 'session' => 's1', 'item_id' => 'missing', 'state' => $state])['result']['salience'] === 0.0, 'Missing salience must be zero.');
designCheck($workspace->analyze(['operation' => 'best_of', 'session' => 's1', 'item_ids' => ['gap:data', 'insight:new', 'missing'], 'state' => $state])['result']['best'] === 'insight:new', 'Best-of must choose highest salience.');
designCheck($workspace->analyze(['operation' => 'best_of', 'session' => 's1', 'item_ids' => ['contra:two', 'missing'], 'state' => $state])['result']['best'] === null, 'Best-of with only zero salience must return null.');
$main = $workspace->analyze(['operation' => 'main', 'session' => 's1', 'state' => $state])['result']['main'];
designCheck($main['item_id'] === 'goal:build', 'Main coalition must be top of focus.');
$repeat = $submit(['operation' => 'submit', 'kind' => 'goal_active', 'item_id' => 'goal:build', 'payload' => ['blocks_goal' => true, 'voi' => 1.0, 'novelty' => 1.0], 'proof' => ['p1', 'p3'], 'human_prio' => 1.0, 'cycle' => 2]);
designCheck($repeat['salience'] === 11.2 && $state['items']['goal:build']['created_cycle'] === 1 && $state['items']['goal:build']['updated_cycle'] === 2 && $state['items']['goal:build']['proof'] === ['p1', 'p3'], 'Repeat submit must update without duplicating and preserve created cycle.');
designCheck(count($state['items']) === 5, 'Repeat submit must not create duplicate item.');
$refresh1 = $workspace->analyze(['operation' => 'refresh', 'session' => 's1', 'cycle' => 3, 'state' => $state]);
$state = $refresh1['state'];
designCheck($refresh1['result']['moved'] === 5 && $state['items']['goal:build']['stale_cycles'] === 1 && $state['items']['goal:build']['salience'] === 11.1, 'Refresh must age items by one and reduce salience.');
$state = $workspace->analyze(['operation' => 'refresh', 'session' => 's1', 'cycle' => 4, 'state' => $state])['state'];
$state = $workspace->analyze(['operation' => 'refresh', 'session' => 's1', 'cycle' => 5, 'state' => $state])['state'];
designCheck($state['items']['goal:build']['stale_cycles'] === 3 && $state['items']['goal:build']['salience'] === 5.45, 'Stale threshold must apply refractory multiplier.');
$resolved = $workspace->analyze(['operation' => 'resolve', 'session' => 's1', 'item_id' => 'gap:data', 'state' => $state]);
$state = $resolved['state'];
designCheck($resolved['result']['changed'] === true && $state['items']['gap:data']['state'] === 'resolved' && $state['items']['gap:data']['salience'] === 0.0, 'Resolve must mark item resolved with zero salience.');
designCheck($workspace->analyze(['operation' => 'resolve', 'session' => 's1', 'item_id' => 'missing', 'state' => $state])['result']['changed'] === false, 'Resolve of missing item must return false.');
$deferred = $workspace->analyze(['operation' => 'defer', 'session' => 's1', 'item_id' => 'contra:two', 'state' => $state]);
$state = $deferred['state'];
designCheck($deferred['result']['changed'] === true && $state['items']['contra:two']['state'] === 'deferred', 'Defer must mark item deferred.');
$focusAfter = $workspace->analyze(['operation' => 'focus', 'session' => 's1', 'state' => $state])['result']['focus'];
designCheck(array_column($focusAfter, 'item_id') === ['goal:build', 'insight:new', 'risk:oil'], 'Resolved and deferred items must leave focus.');
$snapshot = $workspace->analyze(['operation' => 'snapshot', 'session' => 's1', 'state' => $state])['result'];
designCheck($snapshot['open'] === 3 && $snapshot['resolved'] === 1 && $snapshot['broadcasts'] === 0 && count($snapshot['focus']) === 3, 'Snapshot must count states and focus.');
$bids = [
    ['item_id' => 'goal:build', 'module' => 'm2', 'operator' => 'opB', 'cost' => 3],
    ['item_id' => 'goal:build', 'module' => 'm1', 'operator' => 'opA', 'cost' => 2],
    ['item_id' => 'goal:build', 'module' => 'm0', 'operator' => 'opC', 'cost' => 2],
    ['item_id' => 'goal:build', 'module' => 'm3', 'operator' => 'opX', 'cost' => 9],
    ['item_id' => 'goal:build', 'module' => 'm4', 'operator' => 'opNo', 'cost' => 1, 'ready' => false],
    ['item_id' => 'other', 'module' => 'm5', 'operator' => 'opY', 'cost' => 1],
];
$auctionReport = $workspace->analyze(['operation' => 'auction', 'session' => 's1', 'cycle' => 6, 'bids' => $bids, 'at' => 100, 'state' => $state]);
$state = $auctionReport['state'];
$auction = $auctionReport['result'];
designCheck($auction['winner'] === ['item_id' => 'goal:build', 'kind' => 'goal_active', 'salience' => 5.45], 'Auction winner must be current focus leader.');
designCheck($auction['module'] === 'm0' && $auction['operator'] === 'opC' && $auction['cost'] === 2, 'Auction must choose cheapest ready bid within max cost with deterministic ties.');
designCheck(count($auction['bids']) === 5 && $auction['heard'] === [], 'Auction bids must normalize and skip not-ready or empty entries.');
$broadcast = $workspace->analyze(['operation' => 'broadcast', 'session' => 's1', 'cycle' => 7, 'bids' => [['item_id' => 'goal:build', 'operator' => 'opExpensive', 'cost' => 9]], 'at' => 101, 'state' => $state]);
$state = $broadcast['state'];
designCheck($broadcast['result']['broadcast']['operator'] === 'idle' && $broadcast['result']['broadcast']['cost'] === 0 && $broadcast['result']['broadcast']['delivered'] === [], 'Broadcast without affordable bid must use idle operator and empty delivery.');
$last = $workspace->analyze(['operation' => 'last_broadcast', 'session' => 's1', 'state' => $state])['result']['broadcasts'];
designCheck(count($last) === 2 && $last[0]['cycle'] === 7 && $last[1]['cycle'] === 6 && $last[1]['operator'] === 'opC', 'Broadcast history must be newest first.');
$emptyBroadcast = $workspace->analyze(['operation' => 'broadcast', 'session' => 's-empty', 'cycle' => 1, 'bids' => [], 'at' => 1])['result'];
designCheck($emptyBroadcast['broadcast'] === null, 'Broadcast of empty scene must return null.');
$customWorkspace = $workspace->analyze(['operation' => 'submit', 'session' => 's2', 'kind' => 'insight', 'item_id' => 'i1', 'payload' => [], 'cycle' => 1, 'config' => ['human' => 1.0]]);
designCheck($customWorkspace['state']['config']['human'] === 1.0, 'Workspace config override must be stored in state.');
$sessionMismatch = false;
try {
    $workspace->analyze(['operation' => 'snapshot', 'session' => 's2', 'state' => $state]);
} catch (InvalidArgumentException) {
    $sessionMismatch = true;
}
designCheck($sessionMismatch, 'State from another session must be rejected.');
$badCoalition = false;
try {
    $workspace->analyze(['operation' => 'submit', 'session' => 's1', 'kind' => 'unknown', 'item_id' => 'x']);
} catch (InvalidArgumentException) {
    $badCoalition = true;
}
designCheck($badCoalition, 'Unknown coalition kind submit must be rejected.');
$badWorkspaceOperation = false;
try {
    $workspace->analyze(['operation' => 'other', 'session' => 's1']);
} catch (InvalidArgumentException) {
    $badWorkspaceOperation = true;
}
designCheck($badWorkspaceOperation, 'Unknown workspace operation must be rejected.');
$pruneState = ['session' => 's3', 'items' => [], 'broadcasts' => []];
for ($i = 0; $i < 21; $i++) {
    $pruneState['items']['i' . $i] = [
        'kind' => 'insight', 'salience' => (float) (21 - $i), 'human_prio' => 0.0, 'stale_cycles' => 0,
        'state' => $i === 0 ? 'resolved' : 'open', 'payload' => [], 'proof' => [],
        'created_cycle' => 1, 'updated_cycle' => $i,
    ];
}
$pruned = $workspace->analyze(['operation' => 'submit', 'session' => 's3', 'kind' => 'insight', 'item_id' => 'new', 'payload' => [], 'cycle' => 2, 'state' => $pruneState, 'config' => ['keep_items' => 20]]);
designCheck(!isset($pruned['state']['items']['i0']) && isset($pruned['state']['items']['i1']) && count($pruned['state']['items']) === 21, 'Prune must remove oldest closed item above keep limit.');

// ── Experiment design ───────────────────────────────────────────────────────
$design = new ExperimentDesignEngine();
$factors = ['x' => [0, 10], 'y' => [-2, 4]];
$designInput = ['operation' => 'corners', 'factors' => $factors];
$designBefore = $designInput;
$corners = $design->analyze($designInput);
designCheck($designInput === $designBefore, 'Experiment design must not mutate input.');
designCheck($corners['format'] === ExperimentDesignEngine::FORMAT && $corners['experiments_executed'] === false, 'Design report must be versioned and non-executing.');
designCheck($corners['result']['plan'] === [
    ['values' => ['x' => 0.0, 'y' => -2.0]],
    ['values' => ['x' => 10.0, 'y' => -2.0]],
    ['values' => ['x' => 0.0, 'y' => 4.0]],
    ['values' => ['x' => 10.0, 'y' => 4.0]],
], 'Corners must enumerate hypercube in mask order.');
$lhs = $design->analyze(['operation' => 'lhs', 'factors' => $factors, 'runs' => 4])['result']['plan'];
designCheck(count($lhs) === 4 && $lhs[0]['values'] === ['x' => 1.25, 'y' => 0.25] && $lhs[1]['values'] === ['x' => 8.75, 'y' => -1.25], 'Latin hypercube must use deterministic coprime permutation.');
designCheck($lhs[2]['values'] === ['x' => 6.25, 'y' => 3.25] && $lhs[3]['values'] === ['x' => 3.75, 'y' => 1.75], 'Latin hypercube rows must fill all strata.');
$lhsClamped = $design->analyze(['operation' => 'lhs', 'factors' => $factors, 'runs' => 0])['result']['plan'];
designCheck(count($lhsClamped) === 1 && $lhsClamped[0]['values'] === ['x' => 5.0, 'y' => 1.0], 'Zero runs must clamp to one midpoint sample.');
$runs = [
    ['values' => ['x' => 1], 'metrics' => ['cost' => 10, 'mass' => 5]],
    ['values' => ['x' => 2], 'metrics' => ['cost' => 8, 'mass' => 7]],
    ['values' => ['x' => 3], 'metrics' => ['cost' => 12, 'mass' => 3]],
];
$evaluated = $design->analyze(['operation' => 'evaluate', 'runs' => $runs, 'maximize' => ['cost' => -1, 'mass' => 1]])['result'];
designCheck($evaluated['best']['values']['x'] === 2 && $evaluated['pareto'] === [$runs[1]], 'Pareto evaluation must keep only non-dominated best run.');
designCheck($design->analyze(['operation' => 'evaluate', 'runs' => [], 'maximize' => ['mass' => 1]])['result'] === ['best' => null, 'pareto' => []], 'Empty run list must return null best.');
$unknownMetric = false;
try {
    $design->analyze(['operation' => 'evaluate', 'runs' => $runs, 'maximize' => ['unknown' => 1]]);
} catch (InvalidArgumentException) {
    $unknownMetric = true;
}
designCheck($unknownMetric, 'Unknown metric must be rejected.');

$dichotomy = $design->analyze(['operation' => 'dichotomy', 'factor' => ['x' => [0, 10]], 'feasible' => [[4, 10]], 'probes' => 5])['result'];
designCheck($dichotomy['name'] === 'x' && $dichotomy['verdict'] === 'confirmed' && $dichotomy['found'] === 5.0 && $dichotomy['probes'] === 5, 'Dichotomy must find first feasible point within probe budget.');
designCheck(array_column(array_column($dichotomy['points'], 'values'), 'x') === [10.0, 0.0, 5.0, 2.5, 3.75], 'Dichotomy must probe upper, lower and adaptive midpoints.');
$dichotomyInfeasible = $design->analyze(['operation' => 'dichotomy', 'factor' => ['x' => [0, 10]], 'feasible' => [[11, 12]]])['result'];
designCheck($dichotomyInfeasible['found'] === null && $dichotomyInfeasible['verdict'] === 'infeasible' && $dichotomyInfeasible['probes'] === 1, 'Infeasible upper bound must stop immediately.');
$dichotomyConfirmedLow = $design->analyze(['operation' => 'dichotomy', 'factor' => ['x' => [0, 10]], 'feasible' => [[0, 10]]])['result'];
designCheck($dichotomyConfirmedLow['found'] === 0.0 && $dichotomyConfirmedLow['verdict'] === 'confirmed' && $dichotomyConfirmedLow['probes'] === 2, 'Feasible lower bound must confirm immediately.');
$badDichotomy = false;
try {
    $design->analyze(['operation' => 'dichotomy', 'factor' => ['x' => [0, 10], 'y' => [0, 1]], 'feasible' => [[1, 2]]]);
} catch (InvalidArgumentException) {
    $badDichotomy = true;
}
designCheck($badDichotomy, 'Dichotomy with multiple factors must be rejected.');

$box = $design->analyze(['operation' => 'box_behnken', 'factors' => $factors, 'centers' => 2])['result']['plan'];
designCheck(count($box) === 6, 'Two-factor Box-Behnken must produce four edges and two centers.');
designCheck($box[0]['values'] === ['x' => 0.0, 'y' => -2.0] && $box[3]['values'] === ['x' => 10.0, 'y' => 4.0] && $box[4]['values'] === ['x' => 5.0, 'y' => 1.0], 'Box-Behnken must place factors at coded levels and center.');
$box3 = $design->analyze(['operation' => 'box_behnken', 'factors' => ['a' => [0, 1], 'b' => [0, 1], 'c' => [0, 1]], 'centers' => 3])['result']['plan'];
designCheck(count($box3) === 15, 'Three-factor Box-Behnken must produce twelve edges and three centers.');
$boxOne = false;
try {
    $design->analyze(['operation' => 'box_behnken', 'factors' => ['x' => [0, 1], 'y' => [0, 1], 'z' => [0, 1], 'w' => [0, 1]]]);
} catch (InvalidArgumentException) {
    $boxOne = true;
}
designCheck($boxOne, 'Box-Behnken with four factors must be rejected.');

$surfaceFactors = ['x' => [-1, 1], 'z' => [-1, 1]];
$surfaceRuns = [
    ['values' => ['x' => -1, 'z' => -1], 'metrics' => ['y' => 0.5]],
    ['values' => ['x' => -1, 'z' => 1], 'metrics' => ['y' => -2.5]],
    ['values' => ['x' => 1, 'z' => -1], 'metrics' => ['y' => 5.5]],
    ['values' => ['x' => 1, 'z' => 1], 'metrics' => ['y' => 4.5]],
    ['values' => ['x' => 0, 'z' => 0], 'metrics' => ['y' => 2.0]],
];
$fit = $design->analyze(['operation' => 'fit_quadratic', 'runs' => $surfaceRuns, 'metric' => 'y', 'factors' => $surfaceFactors])['result']['model'];
designCheck($fit['labels'] === ['b0', 'b_x', 'b_z', 'b_x:z'], 'Quadratic model labels must follow constant, linear, interaction order.');
designCheck(abs($fit['coeff']['b0'] - 2.0) < 1e-8 && abs($fit['coeff']['b_x'] - 3.0) < 1e-8 && abs($fit['coeff']['b_z'] + 1.0) < 1e-8 && abs($fit['coeff']['b_x:z'] - 0.5) < 1e-8, 'Quadratic fit must recover known response coefficients.');
$prediction = $design->analyze(['operation' => 'predict_quadratic', 'model' => $fit, 'values' => ['x' => 0.5, 'z' => -0.5]])['result']['prediction'];
designCheck(abs($prediction - 3.875) < 1e-8, 'Quadratic prediction must use coded values.');
designCheck($design->analyze(['operation' => 'fit_quadratic', 'runs' => array_slice($surfaceRuns, 0, 2), 'metric' => 'y', 'factors' => $surfaceFactors])['result']['model'] === null, 'Too few runs for quadratic model must return null.');
$singularRuns = array_fill(0, 4, ['values' => ['x' => 0, 'z' => 0], 'metrics' => ['y' => 1]]);
designCheck($design->analyze(['operation' => 'fit_quadratic', 'runs' => $singularRuns, 'metric' => 'y', 'factors' => $surfaceFactors])['result']['model'] === null, 'Singular design matrix must return null.');
$missingPredictFactor = false;
try {
    $design->analyze(['operation' => 'predict_quadratic', 'model' => $fit, 'values' => ['x' => 0.5]]);
} catch (InvalidArgumentException) {
    $missingPredictFactor = true;
}
designCheck($missingPredictFactor, 'Prediction without a model factor must be rejected.');

$meshConfirmed = $design->analyze(['operation' => 'mesh_convergence', 'coarse' => ['metrics' => ['p99' => 100.0]], 'fine' => ['metrics' => ['p99' => 105.0]], 'tol' => 0.08])['result'];
designCheck($meshConfirmed['verdict'] === 'confirmed' && $meshConfirmed['converged'] === true && abs($meshConfirmed['conserve'] - 1.05) < 1e-12, 'Mesh convergence must confirm within tolerance and keep conservative factor.');
$meshSensitive = $design->analyze(['operation' => 'mesh_convergence', 'coarse' => ['static' => ['maxStressMPa' => 100.0]], 'fine' => ['maxStressMPa' => 80.0]])['result'];
designCheck($meshSensitive['verdict'] === 'mesh_sensitive' && $meshSensitive['converged'] === false && $meshSensitive['conserve'] === 1.0, 'Mesh convergence must flag sensitivity and never lower conservation factor.');
$refined = $design->analyze(['operation' => 'refine_mesh', 'spec' => ['element_mm' => 3.0, 'loads' => [1]], 'factor' => 1.5]);
designCheck($refined['result']['spec'] === ['element_mm' => 2.0, 'loads' => [1]], 'Mesh refinement must divide element size preserving other fields.');
$badMeshFactor = false;
try {
    $design->analyze(['operation' => 'refine_mesh', 'spec' => ['element_mm' => 3.0], 'factor' => 1.0]);
} catch (InvalidArgumentException) {
    $badMeshFactor = true;
}
designCheck($badMeshFactor, 'Mesh refinement factor must exceed one.');

$angles = $design->analyze(['operation' => 'kinematics_angles', 'from_deg' => 0, 'to_deg' => 360, 'step_deg' => 5, 'inclusive' => true])['result']['grid'];
designCheck($angles['closed'] === true && $angles['count'] === 73 && $angles['angles'][0] === 0.0 && $angles['angles'][72] === 360.0, 'Inclusive full turn must include both endpoints.');
$anglesOpen = $design->analyze(['operation' => 'kinematics_angles', 'from_deg' => 0, 'to_deg' => 360, 'step_deg' => 5, 'inclusive' => false])['result']['grid'];
designCheck($anglesOpen['closed'] === true && $anglesOpen['count'] === 72 && $anglesOpen['angles'][71] === 355.0, 'Non-inclusive full turn must drop duplicate endpoint.');
$anglesPartial = $design->analyze(['operation' => 'kinematics_angles', 'from_deg' => 0, 'to_deg' => 180, 'step_deg' => 90, 'inclusive' => false])['result']['grid'];
designCheck($anglesPartial['closed'] === false && $anglesPartial['count'] === 3 && $anglesPartial['angles'] === [0.0, 90.0, 180.0], 'Non-closed range must keep endpoints.');
$tooManyAngles = false;
try {
    $design->analyze(['operation' => 'kinematics_angles', 'from_deg' => 0, 'to_deg' => 360, 'step_deg' => 0.1]);
} catch (InvalidArgumentException) {
    $tooManyAngles = true;
}
designCheck($tooManyAngles, 'Angle grid beyond 720 points must be rejected.');

$verdictRows = [
    ['deg' => 0, 'muDeg' => 20.0, 'gapMm' => 1.0],
    ['deg' => 30, 'muDeg' => 3.0, 'gapMm' => 0.5],
    ['deg' => 60, 'muDeg' => 15.0, 'gapMm' => -0.2],
];
$verdict = $design->analyze(['operation' => 'kinematics_verdict', 'rows' => $verdictRows, 'min_transmission_deg' => 5.0, 'min_gap' => 0.0])['result'];
designCheck($verdict['verdict'] === 'dead_point' && $verdict['counts'] === ['angles' => 3, 'ok' => 3, 'locked' => 0, 'dead_points' => 1, 'collisions' => 1], 'Kinematics verdict must prioritize dead point over collision.');
designCheck($verdict['dead_points'] === [['deg' => 30.0, 'muDeg' => 3.0]] && $verdict['collisions'] === [['deg' => 60.0, 'gapMm' => -0.2]], 'Kinematics verdict must list offending points.');
designCheck($verdict['min_mu_deg'] === 3.0 && $verdict['min_gap_mm'] === -0.2 && $verdict['full_turn'] === false, 'Kinematics verdict must report minima and full-turn flag.');
$jammed = $design->analyze(['operation' => 'kinematics_verdict', 'rows' => array_merge($verdictRows, [['deg' => 90, 'ok' => false]]), 'min_transmission_deg' => 5.0, 'min_gap' => 0.0])['result'];
designCheck($jammed['verdict'] === 'jamming' && $jammed['locked'] === [90.0] && $jammed['counts']['locked'] === 1, 'Jamming must take priority in kinematics verdict.');
$confirmedTurn = $design->analyze(['operation' => 'kinematics_verdict', 'rows' => [
    ['deg' => 0, 'muDeg' => 20.0, 'gapMm' => 1.0], ['deg' => 360, 'muDeg' => 20.0, 'gapMm' => 1.0],
]])['result'];
designCheck($confirmedTurn['verdict'] === 'confirmed' && $confirmedTurn['full_turn'] === true, 'Clean full turn must be confirmed as full_turn.');

$recordFactors = ['x' => [0, 10]];
$recordRuns = [['values' => ['x' => 5], 'metrics' => ['s' => 1]]];
$recorded = $design->analyze([
    'operation' => 'record', 'session' => 's1', 'bench' => 'static', 'hypothesis' => 'h1',
    'factors' => $recordFactors, 'runs' => $recordRuns, 'verdict' => 'pending', 'surrogate' => '', 'now' => 1000,
]);
$planId = $recorded['result']['plan_id'];
$expectedPlanId = 'lp:' . substr(sha1("s1\0static\0" . json_encode($recordFactors, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION) . "\0" . count($recordRuns) . "\0" . 1000), 0, 16);
designCheck($planId === $expectedPlanId && str_starts_with($planId, 'lp:'), 'Record must derive deterministic plan id from content and time.');
$designState = $recorded['state'];
$recorded2 = $design->analyze([
    'operation' => 'record', 'session' => 's2', 'bench' => 'dynamics', 'hypothesis' => 'h2',
    'factors' => ['y' => [-1, 1]], 'runs' => [], 'verdict' => 'confirmed', 'surrogate' => 'law', 'now' => 2000, 'state' => $designState,
]);
$designState = $recorded2['state'];
designCheck(count($designState['plans']) === 2, 'Record must store plans in explicit state.');
$planRow = $design->analyze(['operation' => 'plan', 'plan_id' => $planId, 'state' => $designState])['result']['plan'];
designCheck($planRow === [
    'plan_id' => $planId, 'session' => 's1', 'bench' => 'static', 'hypothesis' => 'h1',
    'factors' => $recordFactors, 'runs' => $recordRuns, 'verdict' => 'pending', 'surrogate' => '',
], 'Plan lookup must return stored plan fields.');
$kinematicsRecorded = $design->analyze([
    'operation' => 'record_kinematics', 'session' => 's1', 'hypothesis' => 'h3',
    'plan' => ['angles' => [0.0, 5.0, 10.0]], 'rows' => [['deg' => 0, 'muDeg' => 20.0, 'gapMm' => 1.0]],
    'verdict' => 'confirmed', 'surrogate' => '', 'now' => 1500, 'state' => $designState,
]);
$designState = $kinematicsRecorded['state'];
$kinPlan = $design->analyze(['operation' => 'plan', 'plan_id' => $kinematicsRecorded['result']['plan_id'], 'state' => $designState])['result']['plan'];
designCheck($kinPlan['bench'] === 'kinematics' && $kinPlan['factors'] === ['phi' => [0.0, 10.0]] && count($kinPlan['runs']) === 1, 'Kinematics record must store angle bounds and rows.');
$finished = $design->analyze([
    'operation' => 'finish', 'plan_id' => $planId, 'verdict' => 'mesh_sensitive', 'surrogate' => 'law2',
    'runs' => [['values' => ['x' => 5], 'metrics' => ['s' => 2]]], 'state' => $designState,
]);
$designState = $finished['state'];
designCheck($finished['result']['updated'] === true, 'Finish must update existing plan.');
$finishedPlan = $design->analyze(['operation' => 'plan', 'plan_id' => $planId, 'state' => $designState])['result']['plan'];
designCheck($finishedPlan['verdict'] === 'mesh_sensitive' && $finishedPlan['surrogate'] === 'law2' && $finishedPlan['runs'][0]['metrics']['s'] === 2, 'Finished plan must expose updated verdict, surrogate and runs.');
designCheck($design->analyze(['operation' => 'finish', 'plan_id' => 'lp:missing', 'verdict' => 'confirmed', 'runs' => [], 'state' => $designState])['result']['updated'] === false, 'Finish of missing plan must report not updated.');
$recent = $design->analyze(['operation' => 'recent', 'session' => 's1', 'limit' => 5, 'state' => $designState])['result']['recent'];
designCheck(count($recent) === 2 && $recent[0]['bench'] === 'kinematics' && $recent[1]['plan_id'] === $planId && $recent[0]['runs'] === 1, 'Recent must list newest session plans first.');
$recentOne = $design->analyze(['operation' => 'recent', 'session' => 's1', 'limit' => 1, 'state' => $designState])['result']['recent'];
designCheck(count($recentOne) === 1 && $recentOne[0]['bench'] === 'kinematics', 'Recent limit must cap returned plans.');
$badVerdict = false;
try {
    $design->analyze(['operation' => 'finish', 'plan_id' => $planId, 'verdict' => 'unknown', 'runs' => [], 'state' => $designState]);
} catch (InvalidArgumentException) {
    $badVerdict = true;
}
designCheck($badVerdict, 'Unknown finish verdict must be rejected.');
$badFactors = false;
try {
    $design->analyze(['operation' => 'corners', 'factors' => ['x' => [10, 0]]]);
} catch (InvalidArgumentException) {
    $badFactors = true;
}
designCheck($badFactors, 'Factor with lo > hi must be rejected.');
$tooManyFactors = false;
try {
    $design->analyze(['operation' => 'corners', 'factors' => ['a' => [0, 1], 'b' => [0, 1], 'c' => [0, 1], 'd' => [0, 1], 'e' => [0, 1]]]);
} catch (InvalidArgumentException) {
    $tooManyFactors = true;
}
designCheck($tooManyFactors, 'More than four factors must be rejected.');

// ── Runtime registration and unified cycle ──────────────────────────────────
$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
foreach ([
    'frontal.counterfactual_experiment',
    'frontal.self_model',
    'frontal.global_workspace',
    'cerebellum.experiment_design',
] as $procedureId) {
    designCheck(in_array($procedureId, $ids, true), 'New procedure must be registered: ' . $procedureId);
}
$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'counterfactual-selfmodel-workspace-design-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run counterfactual, self-model, workspace and design procedures through one runtime'],
    'procedures' => [
        ['procedure_id' => 'frontal.counterfactual_experiment', 'input' => ['operation' => 'ripple', 'causal' => $causal, 'events' => ['ev:a'], 'depth' => 1, 'width' => 2]],
        ['procedure_id' => 'frontal.self_model', 'input' => ['operation' => 'summary', 'calibration_state' => $calibrationState]],
        ['procedure_id' => 'frontal.global_workspace', 'input' => ['operation' => 'snapshot', 'session' => 's1', 'state' => $state]],
        ['procedure_id' => 'cerebellum.experiment_design', 'input' => ['operation' => 'corners', 'factors' => $factors]],
    ],
]);
designCheck(count($cycle['procedures']) === 4, 'Runtime cycle must report all four procedures.');
foreach ($cycle['procedures'] as $report) {
    designCheck($report['status'] === 'COMPLETED', 'New procedure must complete: ' . $report['procedure_id']);
}
designCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'New cycle must preserve non-promotion and no external action.');
designCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure new procedures must not fabricate memory proposals.');

echo "PASS: counterfactual, self-model, global workspace and experiment design capability fixtures.\n";
