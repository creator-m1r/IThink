<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\ToleranceChainSolver;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function tolCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function tolClose(float $actual, float $expected, string $message, float $tol = 1e-9): void
{
    tolCheck(abs($actual - $expected) <= $tol, $message . ': got ' . $actual . ', expected ' . $expected);
}

$sampleLinks = [
    ['nominal' => 50, 'es' => 0.1, 'ei' => 0, 'sign' => 1],
    ['nominal' => 20, 'es' => 0, 'ei' => -0.05, 'sign' => -1],
    ['nominal' => 20, 'es' => 0, 'ei' => -0.05, 'sign' => -1],
];
$sampleChain = ['links' => $sampleLinks, 'gap_min' => 9.9, 'gap_max' => 10.2];

$solver = new ToleranceChainSolver();

// ── Direct chain solve, minimum-maximum method ─────────────────────────────
$out = $solver->solve($sampleChain);
tolCheck($out['ok'] === true && $out['error'] === null, 'Sample chain must succeed.');
tolClose($out['nominal'], 10.0, 'Closing nominal 50 - 20 - 20.');
tolClose($out['es'], 0.2, 'Upper deviation.');
tolClose($out['ei'], 0.0, 'Lower deviation.');
tolClose($out['tolerance'], 0.2, 'Minimum-maximum tolerance 0.1 + 0.05 + 0.05.');
tolClose($out['min_abs'], 10.0, 'Minimum absolute gap.');
tolClose($out['max_abs'], 10.2, 'Maximum absolute gap.');
tolClose($out['gap_min'], 9.9, 'gap_min must be preserved.');
tolClose($out['gap_max'], 10.2, 'gap_max must be preserved.');
tolCheck($out['pass'] === true, 'Chain inside gap limits must pass.');
tolCheck($out['mode'] === ToleranceChainSolver::MODE_MIN_MAX, 'Default mode must be min_max.');
tolCheck($out['risk'] === null && $out['sigma'] === null && $out['prob_reject'] === null, 'Min-max mode must not report probabilistic fields.');

$outside = $solver->solve(array_replace($sampleChain, ['gap_max' => 10.1]));
tolCheck($outside['ok'] === true && $outside['pass'] === false, 'Gap outside the upper limit must fail.');

// ── Probabilistic method (GOST 16320) ──────────────────────────────────────
$prob = $solver->solve(array_replace($sampleChain, ['mode' => 'probabilistic']));
tolCheck($prob['ok'] === true && $prob['error'] === null, 'Probabilistic chain must succeed.');
tolCheck($prob['mode'] === ToleranceChainSolver::MODE_PROBABILISTIC, 'Probabilistic mode must be reported.');
tolCheck($prob['risk'] === 3.0, 'Default risk coefficient must be 3.');
tolClose($prob['nominal'], 10.0, 'Nominal must be identical in probabilistic mode.');
$sigma = sqrt(0.1 ** 2 / 9 + 0.05 ** 2 / 9 + 0.05 ** 2 / 9);
tolClose($prob['sigma'], $sigma, 'sigma_delta = sqrt(sum T_i^2/9).', 1e-9);
tolClose($prob['tolerance'], 3 * $sigma, 'T_delta = t * sigma_delta.', 1e-9);
tolClose($prob['es'], 0.1 + 1.5 * $sigma, 'es = E_c + T_delta/2.', 1e-9);
tolClose($prob['ei'], 0.1 - 1.5 * $sigma, 'ei = E_c - T_delta/2.', 1e-9);
tolClose($prob['prob_reject'], 0.0027, 'Tail beyond three sigma must be about 0.27%.', 1e-5);

$uniform = $solver->solve([
    'links' => [
        ['nominal' => 10, 'es' => 0.1, 'ei' => -0.1, 'sign' => 1, 'distribution' => 'uniform'],
        ['nominal' => 5, 'es' => 0.05, 'ei' => -0.05, 'sign' => 1, 'k' => 0.5],
    ],
    'mode' => 'probabilistic',
    'risk' => 2.0,
    'scatter' => ['uniform' => 1.5],
]);
tolCheck($uniform['ok'] === true, 'Explicit scatter and risk must be accepted.');
tolCheck($uniform['risk'] === 2.0, 'Explicit risk coefficient must be used.');
$uniformSigma = sqrt(1.5 ** 2 * 0.2 ** 2 + 0.5 ** 2 * 0.1 ** 2) / 3.0;
tolClose($uniform['sigma'], $uniformSigma, 'Custom scatter coefficients must override defaults.', 1e-9);
tolClose($uniform['tolerance'], 2.0 * $uniformSigma, 'Custom risk must scale tolerance.', 1e-9);

$badDistribution = $solver->solve([
    'links' => [['nominal' => 1, 'es' => 0.1, 'ei' => 0, 'distribution' => 'weibull']],
    'mode' => 'probabilistic',
]);
tolCheck($badDistribution['ok'] === false && $badDistribution['error'] === 'link 0: distribution', 'Unknown scatter distribution must fail with link code.');

// ── No limits, empty chain, negative tolerance, second-argument gaps ───────
$noLimits = $solver->solve(['links' => $sampleLinks]);
tolCheck($noLimits['ok'] === true && $noLimits['pass'] === null, 'Absent limits must give pass=null.');
tolCheck($noLimits['gap_min'] === null && $noLimits['gap_max'] === null, 'Absent limits must be null.');

$empty = $solver->solve(['links' => []]);
tolCheck($empty['ok'] === false && is_string($empty['error']) && $empty['error'] !== '', 'Empty chain must fail with a named reason.');
tolCheck($empty['error'] === 'empty chain', 'Empty chain failure code.');

$negative = $solver->solve(['links' => [['nominal' => 10, 'es' => -0.1, 'ei' => 0, 'sign' => 1]]]);
tolCheck($negative['ok'] === false && is_string($negative['error']) && $negative['error'] !== '', 'Negative tolerance must fail with a named reason.');
tolCheck($negative['error'] === 'negative tolerance', 'Negative tolerance failure code.');

$secondArg = $solver->solve($sampleLinks, ['gap_min' => 9.9, 'gap_max' => 10.2]);
tolCheck($secondArg['ok'] === true && $secondArg['pass'] === true, 'Limits passed as second argument must work.');

$badMode = $solver->solve(array_replace($sampleChain, ['mode' => 'magic']));
tolCheck($badMode['ok'] === false && $badMode['error'] === 'mode', 'Unknown mode must fail with code mode.');
$badBounds = $solver->solve(array_replace($sampleChain, ['gap_min' => 10.5, 'gap_max' => 10.0]));
tolCheck($badBounds['ok'] === false && $badBounds['error'] === 'gap_min is greater than gap_max', 'Inverted bounds must fail.');
$badSign = $solver->solve(['links' => [['nominal' => 1, 'es' => 0.1, 'ei' => 0, 'sign' => 2]]]);
tolCheck($badSign['ok'] === false && $badSign['error'] === 'link 0: sign must be +1 or -1', 'Invalid sign must fail.');
$badNominal = $solver->solve(['links' => [['nominal' => 'x', 'es' => 0.1, 'ei' => 0]]]);
tolCheck($badNominal['ok'] === false && $badNominal['error'] === 'link 0: nominal is not a number', 'Non-numeric nominal must fail.');
$badDeviation = $solver->solve(['links' => [['nominal' => 1, 'es' => 'x', 'ei' => 0]]]);
tolCheck($badDeviation['ok'] === false && $badDeviation['error'] === 'link 0: deviation is not a number', 'Non-numeric deviation must fail.');
$notObject = $solver->solve(['links' => ['bad']]);
tolCheck($notObject['ok'] === false && $notObject['error'] === 'link 0: not an object', 'Non-array link must fail.');

// ── Assembly chain extraction ──────────────────────────────────────────────
$housingShaft = [
    'parts' => [
        ['id' => 'housing', 'features' => [
            'left' => ['axis' => 'x', 'at' => 0],
            'right' => ['axis' => 'x', 'at' => 100, 'es' => 0.1, 'ei' => -0.1],
        ]],
        ['id' => 'shaft', 'features' => [
            'shoulder' => ['axis' => 'x', 'at' => 0, 'es' => 0.05, 'ei' => -0.05],
            'end' => ['axis' => 'x', 'at' => 99.5],
        ]],
    ],
    'mates' => [
        ['id' => 'm1', 'kind' => 'coincident', 'bodyA' => 'housing', 'a' => 'left', 'bodyB' => 'shaft', 'b' => 'shoulder'],
        ['id' => 'm2', 'kind' => 'coincident', 'bodyA' => 'housing', 'a' => 'right', 'bodyB' => 'shaft', 'b' => 'end'],
    ],
];
$extract = $solver->extract($housingShaft);
tolCheck($extract['ok'] === true && $extract['error'] === null, 'Housing/shaft assembly extraction must succeed.');
tolCheck($extract['axes'] === ['x'], 'Only axis x must be present.');
tolCheck(count($extract['chains']) === 1, 'Housing/shaft assembly must produce one chain.');
$chain = $extract['chains'][0];
tolCheck($chain['axis'] === 'x', 'Chain axis must be x.');
tolClose($chain['nominal'], 0.5, 'Closing nominal.');
tolClose($chain['es'], 0.15, 'Upper deviation.');
tolClose($chain['ei'], -0.15, 'Lower deviation.');
tolClose($chain['tolerance'], 0.3, 'Minimum-maximum tolerance 0.2 + 0.1.');
tolClose($chain['min_abs'], 0.35, 'Minimum gap.');
tolClose($chain['max_abs'], 0.65, 'Maximum gap.');
tolCheck($chain['link_count'] === 4, 'Two part sizes plus two mates must yield four links.');
tolCheck($chain['pass'] === null, 'No limits means pass=null.');
tolCheck(in_array('housing', $chain['parts'], true) && in_array('shaft', $chain['parts'], true), 'Both parts must be recorded.');
$housingLink = null;
$shaftLink = null;
foreach ($chain['links'] as $link) {
    if ($link['kind'] === 'part' && $link['part'] === 'housing') $housingLink = $link;
    if ($link['kind'] === 'part' && $link['part'] === 'shaft') $shaftLink = $link;
}
tolCheck(is_array($housingLink) && is_array($shaftLink), 'Part links must be present.');
tolCheck($housingLink['sign'] === 1, 'Housing must be an increasing link.');
tolCheck($shaftLink['sign'] === -1, 'Shaft must be a decreasing link.');
tolClose($housingLink['nominal'], 100.0, 'Housing size.');
tolClose($shaftLink['nominal'], 99.5, 'Shaft size.');

$assemblyPass = $solver->solveAssembly($housingShaft, ['target_gap_min' => 0.35, 'target_gap_max' => 0.65]);
tolCheck($assemblyPass['ok'] === true && $assemblyPass['chains'][0]['pass'] === true, 'Assembly within limits must pass.');
tolCheck($assemblyPass['passed'] === 1 && $assemblyPass['failed'] === 0, 'Pass counters.');
tolClose($assemblyPass['gap_min'], 0.35, 'Assembly gap_min.');
tolClose($assemblyPass['gap_max'], 0.65, 'Assembly gap_max.');
$assemblyLow = $solver->solveAssembly($housingShaft, ['target_gap_min' => 0.4, 'target_gap_max' => 0.65]);
tolCheck($assemblyLow['chains'][0]['pass'] === false, 'Minimum gap 0.35 < 0.4 must fail.');
$assemblyHigh = $solver->solveAssembly($housingShaft, ['target_gap_min' => 0.35, 'target_gap_max' => 0.6]);
tolCheck($assemblyHigh['chains'][0]['pass'] === false && $assemblyHigh['failed'] === 1, 'Maximum gap 0.65 > 0.6 must fail.');

$twoChains = [
    'parts' => [
        ['id' => 'A', 'features' => ['a0' => ['axis' => 'x', 'at' => 0], 'a1' => ['axis' => 'x', 'at' => 100, 'es' => 0.1, 'ei' => -0.1]]],
        ['id' => 'B', 'features' => ['b0' => ['axis' => 'x', 'at' => 0], 'b1' => ['axis' => 'x', 'at' => 99.5, 'es' => 0.05, 'ei' => -0.05]]],
        ['id' => 'C', 'features' => ['c0' => ['axis' => 'x', 'at' => 0], 'c1' => ['axis' => 'x', 'at' => 50]]],
        ['id' => 'D', 'features' => ['d0' => ['axis' => 'x', 'at' => 0], 'd1' => ['axis' => 'x', 'at' => 49]]],
    ],
    'mates' => [
        ['kind' => 'coincident', 'bodyA' => 'A', 'a' => 'a0', 'bodyB' => 'B', 'b' => 'b0'],
        ['kind' => 'coincident', 'bodyA' => 'A', 'a' => 'a1', 'bodyB' => 'B', 'b' => 'b1'],
        ['kind' => 'coincident', 'bodyA' => 'C', 'a' => 'c0', 'bodyB' => 'D', 'b' => 'd0'],
        ['kind' => 'coincident', 'bodyA' => 'C', 'a' => 'c1', 'bodyB' => 'D', 'b' => 'd1'],
    ],
];
$twoOut = $solver->extract($twoChains);
tolCheck($twoOut['ok'] === true && count($twoOut['chains']) === 2, 'Two independent chains must both be extracted.');
tolClose($twoOut['chains'][0]['nominal'], 0.5, 'Chain A-B nominal.');
tolClose($twoOut['chains'][0]['tolerance'], 0.3, 'Chain A-B tolerance.');
tolClose($twoOut['chains'][1]['nominal'], 1.0, 'Chain C-D nominal.');
tolClose($twoOut['chains'][1]['tolerance'], 0.0, 'Chain C-D tolerance.');

$axisY = [
    'parts' => [
        ['id' => 'P', 'features' => ['p0' => ['axis' => 'y', 'at' => 0], 'p1' => ['axis' => 'y', 'at' => 30, 'es' => 0.2, 'ei' => -0.2]]],
        ['id' => 'Q', 'features' => ['q0' => ['axis' => 'y', 'at' => 0], 'q1' => ['axis' => 'y', 'at' => 29]]],
    ],
    'mates' => [
        ['kind' => 'coincident', 'bodyA' => 'P', 'a' => 'p0', 'bodyB' => 'Q', 'b' => 'q0'],
        ['kind' => 'coincident', 'bodyA' => 'P', 'a' => 'p1', 'bodyB' => 'Q', 'b' => 'q1'],
    ],
];
$yOut = $solver->extract($axisY);
tolCheck($yOut['ok'] === true && $yOut['axes'] === ['y'] && count($yOut['chains']) === 1, 'Axis y chain extraction.');
tolClose($yOut['chains'][0]['nominal'], 1.0, 'Axis y gap nominal.');
tolClose($yOut['chains'][0]['es'], 0.2, 'Axis y upper deviation.');
tolClose($yOut['chains'][0]['ei'], -0.2, 'Axis y lower deviation.');

$distance = [
    'parts' => [
        ['id' => 'H', 'features' => ['l' => ['axis' => 'x', 'at' => 0], 'r' => ['axis' => 'x', 'at' => 100]]],
        ['id' => 'S', 'features' => ['sh' => ['axis' => 'x', 'at' => 0], 'en' => ['axis' => 'x', 'at' => 98]]],
    ],
    'mates' => [
        ['kind' => 'coincident', 'bodyA' => 'H', 'a' => 'l', 'bodyB' => 'S', 'b' => 'sh'],
        ['kind' => 'distance', 'bodyA' => 'H', 'a' => 'r', 'bodyB' => 'S', 'b' => 'en', 'offset' => 0.5],
    ],
];
$distanceOut = $solver->extract($distance);
tolCheck($distanceOut['ok'] === true && count($distanceOut['chains']) === 1, 'Distance offset chain extraction.');
tolClose($distanceOut['chains'][0]['nominal'], 2.5, '100 - 98 + 0.5.');
tolClose($distanceOut['chains'][0]['tolerance'], 0.0, 'No deviations in distance chain.');

$tree = [
    'parts' => [
        ['id' => 'A', 'features' => ['a0' => ['axis' => 'x', 'at' => 0], 'a1' => ['axis' => 'x', 'at' => 100]]],
        ['id' => 'B', 'features' => ['b0' => ['axis' => 'x', 'at' => 0], 'b1' => ['axis' => 'x', 'at' => 30]]],
    ],
    'mates' => [
        ['kind' => 'coincident', 'bodyA' => 'A', 'a' => 'a1', 'bodyB' => 'B', 'b' => 'b0'],
    ],
];
$treeOut = $solver->extract($tree);
tolCheck($treeOut['ok'] === true && count($treeOut['chains']) === 0, 'A tree without cycles must produce no chains and still succeed.');

$solvedFromExtract = $solver->solve(['links' => $chain['links']]);
tolCheck($solvedFromExtract['ok'] === true, 'Extracted chain links must solve directly.');
tolClose($solvedFromExtract['nominal'], $chain['nominal'], 'Solved nominal must equal extracted nominal.');

$crossAxis = [
    'parts' => [
        ['id' => 'A', 'features' => ['a0' => ['axis' => 'x', 'at' => 0], 'a1' => ['axis' => 'x', 'at' => 10]]],
        ['id' => 'B', 'features' => ['b0' => ['axis' => 'y', 'at' => 0], 'b1' => ['axis' => 'y', 'at' => 10]]],
    ],
    'mates' => [
        ['kind' => 'coincident', 'bodyA' => 'A', 'a' => 'a0', 'bodyB' => 'B', 'b' => 'b0'],
        ['kind' => 'coincident', 'bodyA' => 'A', 'a' => 'a1', 'bodyB' => 'B', 'b' => 'b1'],
    ],
];
$crossOut = $solver->extract($crossAxis);
tolCheck($crossOut['ok'] === true && $crossOut['axes'] === ['x', 'y'] && count($crossOut['chains']) === 0, 'Cross-axis mates must not link chains.');

// ── Extraction failure codes ───────────────────────────────────────────────
$extractFailures = [
    [[], 'input'],
    [['parts' => []], 'input'],
    [['parts' => [['id' => '']]], 'part.0.id'],
    [['parts' => [['id' => 'A', 'features' => []]]], 'part.A.features'],
    [['parts' => [['id' => 'A', 'features' => ['f' => ['at' => 0]]]]], 'part.A.feature.f.axis'],
    [['parts' => [['id' => 'A', 'features' => ['f' => ['axis' => 'x']]]]], 'part.A.feature.f.at'],
    [['parts' => [['id' => 'A', 'features' => ['f' => ['axis' => 'x', 'at' => 0, 'es' => -0.1, 'ei' => 0]]]]], 'part.A.feature.f.tolerance'],
    [['parts' => [['id' => 'A', 'features' => ['f' => ['axis' => 'x', 'at' => 0]]]], 'mates' => [['kind' => 'coincident', 'bodyA' => 'A', 'a' => 'nope', 'bodyB' => 'A', 'b' => 'f']]], 'mate.0.a'],
    [['parts' => [['id' => 'A', 'features' => ['f' => ['axis' => 'x', 'at' => 0]]]], 'mates' => [['kind' => 'coincident', 'bodyA' => 'A', 'a' => 'f', 'bodyB' => 'A', 'b' => 'nope']]], 'mate.0.b'],
];
foreach ($extractFailures as [$input, $code]) {
    $failOut = $solver->extract($input);
    tolCheck($failOut['ok'] === false && $failOut['error'] === $code, 'Extraction failure code must be ' . $code . '.');
    tolCheck(preg_match('/[а-яё]/iu', $failOut['error']) !== 1, 'Failure reason must be a code without Cyrillic: ' . $failOut['error']);
}

// Duplicate part id and malformed feature name also fail with named codes.
$duplicate = $solver->extract(['parts' => [
    ['id' => 'A', 'features' => ['f' => ['axis' => 'x', 'at' => 0]]],
    ['id' => 'A', 'features' => ['g' => ['axis' => 'x', 'at' => 1]]],
]]);
tolCheck($duplicate['ok'] === false && $duplicate['error'] === 'part.1.duplicate', 'Duplicate part id must fail.');
$badFeatureName = $solver->extract(['parts' => [['id' => 'A', 'features' => ['' => ['axis' => 'x', 'at' => 0]]]]]);
tolCheck($badFeatureName['ok'] === false && $badFeatureName['error'] === 'part.A.feature', 'Empty feature name must fail.');
$badFeatureValue = $solver->extract(['parts' => [['id' => 'A', 'features' => ['f' => 'x']]]]);
tolCheck($badFeatureValue['ok'] === false && $badFeatureValue['error'] === 'part.A.feature.f', 'Non-array feature must fail.');

// ── Probabilistic assembly and fit selection ───────────────────────────────
$probAssembly = $solver->solveAssembly($housingShaft, ['mode' => 'probabilistic']);
tolCheck($probAssembly['mode'] === 'probabilistic' && $probAssembly['chains'][0]['mode'] === 'probabilistic', 'Probabilistic assembly mode must be reported.');
tolClose($probAssembly['chains'][0]['prob_reject'], 0.0027, 'Chain tail probability at t=3.', 1e-5);
tolClose($probAssembly['prob_reject'], 0.0027, 'Assembly tail probability at t=3.', 1e-5);

$fitCatalog = [
    ['designation' => 'H7/g6', 'hole_class' => 'H7', 'shaft_class' => 'g6', 'application' => 'free_rotation', 'clearance_min_um' => 18, 'clearance_max_um' => 68],
    ['designation' => 'H7/k6', 'hole_class' => 'H7', 'shaft_class' => 'k6', 'application' => 'transition_centering', 'clearance_min_um' => -18, 'clearance_max_um' => 25],
    ['designation' => 'H7/p6', 'hole_class' => 'H7', 'shaft_class' => 'p6', 'application' => 'interference', 'clearance_min_um' => -51, 'clearance_max_um' => -2],
    ['designation' => 'H8/f7', 'hole_class' => 'H8', 'shaft_class' => 'f7', 'application' => 'running', 'clearance_min_um' => 25, 'clearance_max_um' => 95],
];
$free = $solver->selectFits(['application' => 'free_rotation', 'limit' => 1], $fitCatalog);
tolCheck($free['ok'] === true && $free['error'] === null, 'Fit selection for free rotation must succeed.');
tolCheck($free['fits'][0]['designation'] === 'H7/g6', 'Free rotation must select H7/g6.');
tolCheck($free['fits'][0]['shaft_class'] === 'g6', 'Shaft class case must be preserved.');
tolCheck($free['fits'][0]['hole'] === 'H7' && $free['fits'][0]['shaft'] === 'g6', 'Drawing aliases hole/shaft must be present.');
tolCheck($free['count'] === 1, 'Application filter must find one fit.');

$interference = $solver->selectFits(['kind' => 'interference'], $fitCatalog);
tolCheck($interference['ok'] === true && count($interference['fits']) === 1, 'Interference filter must find one fit.');
tolCheck($interference['fits'][0]['clearance_max_um'] <= 0, 'Interference fit must have clearance_max <= 0.');
$transition = $solver->selectFits(['kind' => 'transition'], $fitCatalog);
tolCheck($transition['ok'] === true && $transition['fits'][0]['designation'] === 'H7/k6', 'Transition filter must select H7/k6.');
$clearance = $solver->selectFits(['kind' => 'clearance'], $fitCatalog);
tolCheck($clearance['ok'] === true && $clearance['count'] === 2, 'Clearance filter must find two fits.');

$near = $solver->selectFits(['target_clearance_um' => 50], $fitCatalog);
tolCheck($near['ok'] === true && $near['fits'][0]['designation'] === 'H7/g6', 'Nominal 43 um is closest to target 50 um.');
$nearMm = $solver->selectFits(['target_clearance' => 0.05, 'limit' => 1], $fitCatalog);
tolCheck($nearMm['ok'] === true && $nearMm['fits'][0]['designation'] === 'H7/g6', 'target_clearance in mm must be converted to micrometres.');
$byClass = $solver->selectFits(['hole_class' => 'h7', 'shaft_class' => 'g6'], $fitCatalog);
tolCheck($byClass['ok'] === true && count($byClass['fits']) === 1, 'Class filters must be case-insensitive.');

$noneMatch = $solver->selectFits(['application' => 'nope'], $fitCatalog);
tolCheck($noneMatch['ok'] === true && $noneMatch['fits'] === [] && $noneMatch['count'] === 0, 'Unknown application must succeed with no fits.');

$dirtyCatalog = [
    'not-a-row',
    ['designation' => '', 'clearance_min_um' => 0, 'clearance_max_um' => 1],
    ['designation' => 'bad/range', 'clearance_min_um' => 5, 'clearance_max_um' => 1],
    ['designation' => 'H7/g6', 'hole_class' => 'H7', 'shaft_class' => 'g6', 'application' => 'free_rotation', 'clearance_min_um' => 18, 'clearance_max_um' => 68],
];
$dirty = $solver->selectFits(['application' => 'free_rotation'], $dirtyCatalog);
tolCheck($dirty['ok'] === true && count($dirty['fits']) === 1, 'Malformed catalog rows must be skipped.');
tolCheck($dirty['warnings'] === ['fit.0', 'fit.1.designation', 'fit.2.clearance'], 'Malformed catalog warnings must be deterministic.');

$asmWithFits = $housingShaft;
$asmWithFits['fits'] = $fitCatalog;
$asmWithFits['mates'][0]['application'] = 'transition_centering';
$fitsAssembly = $solver->solveAssembly($asmWithFits, ['mode' => 'probabilistic']);
tolCheck($fitsAssembly['ok'] === true && $fitsAssembly['fits'][0]['designation'] === 'H7/k6', 'Assembly mate application must select H7/k6 from catalog.');
tolCheck($fitsAssembly['fits'][0]['requested'] === 'transition_centering', 'Selected fit must record the requested application.');
$explicitRequests = $solver->solveAssembly($asmWithFits, ['fits' => $fitCatalog, 'fit_requests' => [['application' => 'free_rotation', 'limit' => 1]]]);
tolCheck($explicitRequests['fits'][0]['designation'] === 'H7/g6', 'Explicit fit_requests must override mate applications.');

// ── Pure analyze wrapper ───────────────────────────────────────────────────
$solveReport = $solver->analyze(['operation' => 'solve', 'chain' => $sampleChain]);
tolCheck($solveReport['format'] === ToleranceChainSolver::FORMAT && $solveReport['operation'] === 'solve', 'Analyze solve metadata.');
tolCheck($solveReport['sql_used'] === false && $solveReport['input_mutated'] === false, 'Analyze solve must be pure.');
tolCheck($solveReport['result']['ok'] === true && $solveReport['result']['nominal'] === 10.0, 'Analyze solve result must match direct call.');
$extractReport = $solver->analyze(['operation' => 'extract', 'assembly' => $housingShaft]);
tolCheck($extractReport['operation'] === 'extract' && $extractReport['result']['chains'][0]['nominal'] === 0.5, 'Analyze extract result.');
$assemblyReport = $solver->analyze(['operation' => 'solve_assembly', 'assembly' => $housingShaft, 'options' => ['target_gap_min' => 0.35, 'target_gap_max' => 0.65]]);
tolCheck($assemblyReport['operation'] === 'solve_assembly' && $assemblyReport['result']['passed'] === 1, 'Analyze solve_assembly result.');
$selectReport = $solver->analyze(['operation' => 'select_fits', 'need' => ['application' => 'free_rotation'], 'catalog' => $fitCatalog]);
tolCheck($selectReport['operation'] === 'select_fits' && $selectReport['result']['fits'][0]['designation'] === 'H7/g6', 'Analyze select_fits result.');
$defaultReport = $solver->analyze(['chain' => $sampleChain]);
tolCheck($defaultReport['operation'] === 'solve', 'Default analyze operation must be solve.');

$analyzeInvalid = 0;
foreach ([
    [['operation' => 'unknown'], 'operation'],
    [['operation' => 'solve', 'extra' => 1], 'unknown field'],
    [['operation' => 'solve', 'chain' => 'bad'], 'chain type'],
    [['operation' => 'solve', 'gaps' => 'bad'], 'gaps type'],
    [['operation' => 'extract', 'assembly' => 'bad'], 'assembly type'],
    [['operation' => 'extract', 'options' => 'bad'], 'options type'],
    [['operation' => 'select_fits', 'need' => 'bad'], 'need type'],
    [['operation' => 'select_fits', 'catalog' => 'bad'], 'catalog type'],
] as [$invalidInput]) {
    try {
        $solver->analyze($invalidInput);
    } catch (InvalidArgumentException) {
        $analyzeInvalid++;
    }
}
tolCheck($analyzeInvalid === 8, 'Invalid analyze inputs must be rejected with InvalidArgumentException.');

// ── Runtime registration and cycle ─────────────────────────────────────────
$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
tolCheck(in_array('cerebellum.tolerance_chain', $ids, true), 'Tolerance chain procedure must be registered.');

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'tolerance-chain-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run tolerance chain solver procedure through one runtime'],
    'procedures' => [
        ['procedure_id' => 'cerebellum.tolerance_chain', 'input' => ['operation' => 'solve', 'chain' => $sampleChain]],
        ['procedure_id' => 'cerebellum.tolerance_chain', 'input' => ['operation' => 'solve_assembly', 'assembly' => $housingShaft, 'options' => ['target_gap_min' => 0.35, 'target_gap_max' => 0.65]]],
        ['procedure_id' => 'cerebellum.tolerance_chain', 'input' => ['operation' => 'select_fits', 'need' => ['application' => 'free_rotation'], 'catalog' => $fitCatalog]],
    ],
]);
tolCheck(count($cycle['procedures']) === 3, 'Runtime cycle must report all three tolerance chain calls.');
foreach ($cycle['procedures'] as $report) {
    tolCheck($report['status'] === 'COMPLETED', 'Tolerance chain procedure must complete: ' . $report['procedure_id']);
    $payload = $report['output']['tolerance_chain'] ?? null;
    tolCheck(is_array($payload) && ($payload['sql_used'] ?? null) === false && ($payload['input_mutated'] ?? null) === false, 'Runtime payload must preserve purity flags.');
    tolCheck(is_array($payload['result'] ?? null) && ($payload['result']['ok'] ?? false) === true, 'Runtime result must succeed.');
}
tolCheck($cycle['procedures'][0]['output']['tolerance_chain']['result']['nominal'] === 10.0, 'Runtime solve nominal must be 10.');
tolCheck($cycle['procedures'][1]['output']['tolerance_chain']['result']['passed'] === 1, 'Runtime assembly result must pass one chain.');
tolCheck($cycle['procedures'][2]['output']['tolerance_chain']['result']['fits'][0]['designation'] === 'H7/g6', 'Runtime fit selection must return H7/g6.');
tolCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'Cycle must preserve non-promotion and no external action.');
tolCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure tolerance chain procedures must not fabricate memory proposals.');

echo "PASS: tolerance chain capability fixtures.\n";
