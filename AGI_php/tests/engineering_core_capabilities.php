<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\DenseMatrix;
use IThink\AgiPhp\Brain\Cerebellum\ElasticFoundationBeamSolver;
use IThink\AgiPhp\Brain\Cerebellum\ProfilePickerSolver;
use IThink\AgiPhp\Brain\Cerebellum\RobustSensitivitySweep;
use IThink\AgiPhp\Brain\Cerebellum\StressConcentrationSolver;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function coreCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function coreClose(float $actual, float $expected, string $message, float $tol = 1e-9): void
{
    coreCheck(abs($actual - $expected) <= $tol, $message . ': got ' . $actual . ', expected ' . $expected);
}

// ── Rolled-section profile picker ───────────────────────────────────────────
$profileRows = [
    [
        'id' => 'prof:30245_80x80x4', 'kind' => 'tube_rect', 'standard' => '30245', 'label_ru' => '80x80x4',
        'h_mm' => 80, 'b_mm' => 80, 's_mm' => 4, 'area_mm2' => 1216,
        'Iy_mm4' => 1, 'Iz_mm4' => 1, 'Wy_mm3' => 1, 'Wz_mm3' => 1, 'J_mm4' => 1, 'mass_kg_m' => 9.55, 'verified' => 1,
    ],
    [
        'id' => 'prof:30245_60x60x4', 'kind' => 'tube_rect', 'standard' => '30245', 'label_ru' => '60x60x4',
        'h_mm' => 60, 'b_mm' => 60, 's_mm' => 4, 'area_mm2' => 896,
        'Iy_mm4' => 0, 'Iz_mm4' => 0, 'Wy_mm3' => 0, 'Wz_mm3' => 0, 'J_mm4' => 0, 'mass_kg_m' => 7.03, 'verified' => 1,
    ],
    [
        'id' => 'prof:8239_100', 'kind' => 'ibeam', 'standard' => '8239', 'label_ru' => '10',
        'h_mm' => 100, 'b_mm' => 55, 's_mm' => 4.5, 'area_mm2' => 1200,
        'Iy_mm4' => 1.98e6, 'Iz_mm4' => 1.0, 'Wy_mm3' => 3.97e4, 'Wz_mm3' => 1.0, 'J_mm4' => 1.0, 'mass_kg_m' => 9.46, 'verified' => 1,
    ],
    [
        'id' => 'prof:30245_100x100x5', 'kind' => 'tube_rect', 'standard' => '30245', 'label_ru' => '100x100x5',
        'h_mm' => 100, 'b_mm' => 100, 's_mm' => 5, 'area_mm2' => 1900,
        'Iy_mm4' => 0, 'Iz_mm4' => 0, 'Wy_mm3' => 0, 'Wz_mm3' => 0, 'J_mm4' => 0, 'mass_kg_m' => 14.6, 'verified' => 1,
    ],
    [
        'id' => 'prof:hidden', 'kind' => 'tube_rect', 'h_mm' => 10, 'b_mm' => 10, 's_mm' => 1,
        'area_mm2' => 36, 'mass_kg_m' => 0.1, 'verified' => 0,
    ],
];
$picker = new ProfilePickerSolver($profileRows);
$pickedLight = $picker->pick(['kind' => 'tube_rect', 'min_Wy' => 15000.0]);
coreCheck(is_array($pickedLight) && $pickedLight['id'] === 'prof:30245_60x60x4', 'Lightest tube for min_Wy=15000 must be 60x60x4.');
coreClose($pickedLight['Wy'], 15689.955555555556, 'Derived Wy of 60x60x4', 1e-6);
coreClose($pickedLight['Iy'], 470698.6666666667, 'Derived Iy of 60x60x4', 1e-6);
$pickedHeavy = $picker->pick(['kind' => 'tube_rect', 'min_Wy' => 20000.0]);
coreCheck(is_array($pickedHeavy) && $pickedHeavy['id'] === 'prof:30245_80x80x4', 'Lightest tube for min_Wy=20000 must be 80x80x4.');
coreCheck($pickedHeavy['mass'] > $pickedLight['mass'], '80x80x4 must be heavier than 60x60x4.');
coreCheck($picker->pick(['kind' => 'tube_rect', 'min_Wy' => 1000000.0]) === null, 'No matching profile must return null.');
$filtered = $picker->filter(['kind' => 'tube_rect', 'min_Wy' => 15000.0, 'max_h' => 70.0]);
coreCheck(count($filtered) === 1 && $filtered[0]['id'] === 'prof:30245_60x60x4', 'Filter by max_h must keep only 60x60x4.');
$seriesById = [];
foreach ($picker->series() as $profile) {
    $seriesById[$profile['id']] = $profile;
}
coreCheck(count($seriesById) === 4 && !isset($seriesById['prof:hidden']), 'Unverified profiles must be excluded.');
$tubeSeries = $picker->series('tube_rect');
coreCheck(count($tubeSeries) === 3, 'Three verified tube_rect profiles must be present.');
for ($i = 1; $i < count($tubeSeries); $i++) {
    coreCheck($tubeSeries[$i]['mass'] >= $tubeSeries[$i - 1]['mass'], 'Series must be ordered by ascending mass.');
}
coreCheck(isset($seriesById['prof:8239_100']), 'I-beam row must be present.');
coreClose($seriesById['prof:8239_100']['Iy'], 1.98e6, 'Stored I-beam Iy must be preserved.');
coreClose($seriesById['prof:8239_100']['Wy'], 3.97e4, 'Stored I-beam Wy must be preserved.');
coreClose($seriesById['prof:30245_60x60x4']['rho'], 7.03 / (896 * 1000), 'Density must be mass/(A*1000).');
coreCheck(ProfilePickerSolver::normalize(['area_mm2' => 0, 'h_mm' => 100]) === null, 'Zero area must normalize to null.');
coreCheck(ProfilePickerSolver::normalize(['area_mm2' => 100, 'h_mm' => 0]) === null, 'Zero height must normalize to null.');
$pickerReport = $picker->analyze([
    'operation' => 'pick',
    'profiles' => $profileRows,
    'need' => ['kind' => 'tube_rect', 'min_Wy' => 20000.0],
]);
coreCheck($pickerReport['operation'] === 'pick' && $pickerReport['sql_used'] === false && $pickerReport['input_mutated'] === false, 'Profile picker analyze wrapper must be pure.');
coreCheck($pickerReport['result']['id'] === 'prof:30245_80x80x4', 'Profile picker analyze result must match direct call.');

// ── Stress concentration and fatigue safety ─────────────────────────────────
$curveNodes = [
    ['Ksigma', 'shoulder_r_over_d', [[0.02, 2.35], [0.05, 1.85], [0.10, 1.45]]],
    ['Ktau', 'shoulder_r_over_d', [[0.02, 1.85], [0.05, 1.50], [0.10, 1.25]]],
    ['Ksigma', 'keyway_depth_over_d', [[0.00, 1.60], [0.10, 1.85], [0.20, 2.10]]],
    ['Ktau', 'keyway_depth_over_d', [[0.00, 1.35], [0.10, 1.55], [0.20, 1.75]]],
    ['EpsilonSigma', 'diameter_mm', [[10, 0.92], [30, 0.82], [60, 0.72]]],
    ['EpsilonTau', 'diameter_mm', [[10, 0.95], [30, 0.87], [60, 0.79]]],
    ['BetaSurface', 'roughness_ra_um', [[0.4, 0.95], [1.6, 0.90], [6.3, 0.80], [12.5, 0.72]]],
];
$curveRows = [];
foreach ($curveNodes as [$factorKind, $feature, $points]) {
    foreach ($points as [$x, $value]) {
        $curveRows[] = [
            'factor_kind' => $factorKind, 'feature' => $feature, 'x' => $x, 'value' => $value, 'verified' => 1,
        ];
    }
}
$stress = new StressConcentrationSolver(
    $curveRows,
    [['id' => 'mat:45', 'sigma_endur' => 305e6, 'tau_endur' => 176e6, 'category' => 'steel', 'verified' => 1]],
    [['material_category' => 'steel', 'psi_sigma' => 0.1, 'psi_tau' => 0.05, 'verified' => 1]],
    [['material_id' => 'mat:45', 'load_kind' => 'bending', 'safety_factor' => 1.5, 'verified' => 1]]
);
coreClose($stress->interpolate('Ksigma', 'shoulder_r_over_d', 0.075), 1.65, 'Interpolated K_sigma at r/d=0.075.');
coreClose($stress->interpolate('Ktau', 'shoulder_r_over_d', 0.075), 1.375, 'Interpolated K_tau at r/d=0.075.');
coreCheck($stress->interpolate('Ksigma', 'shoulder_r_over_d', 0.15) === null, 'Curve beyond nodes must return null.');
coreCheck($stress->interpolate('Ksigma', 'shoulder_r_over_d', NAN) === null, 'NaN argument must return null.');
coreCheck($stress->featureOf('shoulder') === 'shoulder_r_over_d', 'Shoulder feature must map to r/d.');
coreCheck($stress->featureOf('fit') === 'interference_over_d', 'Fit feature must map to interference/d.');
coreCheck($stress->featureOf('none') === null, 'Smooth shaft has no curve feature.');
coreClose($stress->argumentOf('shoulder', ['r' => 3], 30), 0.1, 'Shoulder argument r/d.');
coreClose($stress->argumentOf('keyway', ['depth' => 3], 30), 0.1, 'Keyway argument depth/d.');
coreCheck(is_nan($stress->argumentOf('shoulder', ['r' => 3], 0)), 'Non-positive diameter must produce NAN argument.');

$shoulderCoef = $stress->coefficients(['kind' => 'shoulder', 'r' => 3], 30, null, 1.6);
coreCheck($shoulderCoef['ok'] === true && $shoulderCoef['error'] === null, 'Shoulder coefficients must succeed.');
coreClose($shoulderCoef['K_sigma'], 1.45, 'Shoulder K_sigma.');
coreClose($shoulderCoef['K_tau'], 1.25, 'Shoulder K_tau.');
coreClose($shoulderCoef['epsilon_sigma'], 0.82, 'Shoulder epsilon_sigma.');
coreClose($shoulderCoef['epsilon_tau'], 0.87, 'Shoulder epsilon_tau.');
coreClose($shoulderCoef['beta'], 0.90, 'Shoulder surface factor from roughness.');
coreClose($shoulderCoef['x'], 0.1, 'Shoulder x.');

$keywayCoef = $stress->coefficients(['kind' => 'keyway', 'depth' => 3], 30, 1.0);
coreCheck($keywayCoef['ok'] === true, 'Keyway coefficients must succeed.');
coreClose($keywayCoef['K_sigma'], 1.85, 'Keyway K_sigma.');
coreClose($keywayCoef['K_tau'], 1.55, 'Keyway K_tau.');
coreClose($keywayCoef['beta'], 1.0, 'Explicit beta must be preserved.');

$coefFailures = [
    [['site' => ['kind' => 'shoulder', 'r' => 3], 'd' => 0], 'fatigue.diameter'],
    [['site' => ['kind' => 'groove'], 'd' => 30], 'fatigue.kind'],
    [['site' => ['kind' => 'shoulder', 'r' => 4.5], 'd' => 30], 'fatigue.k_sigma'],
    [['site' => ['kind' => 'none'], 'd' => 8], 'fatigue.epsilon_sigma'],
    [['site' => ['kind' => 'shoulder', 'r' => 3], 'd' => 30, 'beta' => 0.0], 'fatigue.beta'],
];
foreach ($coefFailures as [$patch, $error]) {
    $args = $patch + ['site' => ['kind' => 'shoulder', 'r' => 3], 'd' => 30, 'beta' => null, 'roughness_ra' => null];
    $out = $stress->coefficients($args['site'], (float) $args['d'], $args['beta'], $args['roughness_ra']);
    coreCheck($out['ok'] === false && $out['error'] === $error, 'Coefficient failure code must be ' . $error . '.');
}

$d = 30.0;
$bendingMoment = 1000.0 * 200.0 / 4.0;
$sectionModulus = M_PI * $d ** 3 / 32.0;
$polarModulus = M_PI * $d ** 3 / 16.0;
$sigmaA = $bendingMoment / $sectionModulus;
$tauA = 100000.0 / $polarModulus;
$safetyOut = $stress->safety($sigmaA, 0.0, $tauA, 0.0, 305.0, 176.0, $shoulderCoef, 0.1, 0.05);
$denS = $shoulderCoef['K_sigma'] / ($shoulderCoef['epsilon_sigma'] * $shoulderCoef['beta']) * $sigmaA;
$denT = $shoulderCoef['K_tau'] / ($shoulderCoef['epsilon_tau'] * $shoulderCoef['beta']) * $tauA;
$expectedNS = 305.0 / $denS;
$expectedNT = 176.0 / $denT;
$expectedN = $expectedNS * $expectedNT / sqrt($expectedNS ** 2 + $expectedNT ** 2);
coreClose($safetyOut['n_sigma'], $expectedNS, 'n_sigma by GOST 25.504.');
coreClose($safetyOut['n_tau'], $expectedNT, 'n_tau by GOST 25.504.');
coreClose($safetyOut['safety'], $expectedN, 'Combined safety factor.');
$onlyBending = $stress->safety($sigmaA, 0.0, 0.0, 0.0, 305.0, 176.0, $shoulderCoef, 0.1, 0.05);
coreCheck($onlyBending['n_sigma'] !== null && $onlyBending['n_tau'] === null && $onlyBending['safety'] === $onlyBending['n_sigma'], 'Bending-only case must return only n_sigma.');
$noLoad = $stress->safety(0.0, 0.0, 0.0, 0.0, 305.0, 176.0, $shoulderCoef, 0.1, 0.05);
coreCheck($noLoad['n_sigma'] === null && $noLoad['n_tau'] === null && $noLoad['safety'] === null, 'Zero loads must not invent infinite safety.');
$meanStress = $stress->safety($sigmaA, $sigmaA, $tauA, $tauA, 305.0, 176.0, $shoulderCoef, 0.1, 0.05);
$denSMean = $shoulderCoef['K_sigma'] / ($shoulderCoef['epsilon_sigma'] * $shoulderCoef['beta']) * $sigmaA + 0.1 * $sigmaA;
$denTMean = $shoulderCoef['K_tau'] / ($shoulderCoef['epsilon_tau'] * $shoulderCoef['beta']) * $tauA + 0.05 * $tauA;
coreClose($meanStress['n_sigma'], 305.0 / $denSMean, 'Mean stress contributes with psi_sigma.');
coreClose($meanStress['n_tau'], 176.0 / $denTMean, 'Mean stress contributes with psi_tau.');

$endurance = $stress->endurance('mat:45');
coreCheck(is_array($endurance) && $endurance['category'] === 'steel', 'Material endurance row must be found.');
coreClose($endurance['sigma_1'], 305.0, 'sigma_-1 MPa conversion.');
coreClose($endurance['tau_1'], 176.0, 'tau_-1 MPa conversion.');
coreCheck($stress->endurance('missing') === null && $stress->endurance('') === null, 'Missing material must return null.');
$asymmetry = $stress->asymmetry('steel');
coreClose($asymmetry['psi_sigma'], 0.1, 'psi_sigma lookup.');
coreClose($asymmetry['psi_tau'], 0.05, 'psi_tau lookup.');
coreCheck($stress->asymmetry('missing') === ['psi_sigma' => 0.0, 'psi_tau' => 0.0], 'Missing asymmetry row must return zeroes.');
coreClose($stress->requiredSafety('mat:45', 'bending'), 1.5, 'Required safety lookup.');
coreCheck($stress->requiredSafety('mat:45', 'torsion') === null && $stress->requiredSafety('missing') === null, 'Missing allowable row must return null.');

$stressReport = $stress->analyze([
    'operation' => 'coefficients',
    'curves' => $curveRows,
    'materials' => [['id' => 'mat:45', 'sigma_endur' => 305e6, 'tau_endur' => 176e6, 'category' => 'steel', 'verified' => 1]],
    'asymmetry' => [['material_category' => 'steel', 'psi_sigma' => 0.1, 'psi_tau' => 0.05, 'verified' => 1]],
    'allowable' => [['material_id' => 'mat:45', 'load_kind' => 'bending', 'safety_factor' => 1.5, 'verified' => 1]],
    'site' => ['kind' => 'shoulder', 'r' => 3],
    'd' => 30,
    'roughness_ra' => 1.6,
]);
coreCheck($stressReport['format'] === StressConcentrationSolver::FORMAT && $stressReport['operation'] === 'coefficients', 'Stress analyze wrapper metadata.');
coreCheck($stressReport['sql_used'] === false && $stressReport['input_mutated'] === false && $stressReport['result']['ok'] === true, 'Stress analyze wrapper must be pure and succeed.');
coreClose($stressReport['result']['K_sigma'], 1.45, 'Stress analyze wrapper result.');

// ── Beam on elastic foundation ──────────────────────────────────────────────
$beam = new ElasticFoundationBeamSolver();
$E = 210000.0;
$I = 1e7;
$kFoundation = 0.01;
$P = 1000.0;
$beta = ($kFoundation / (4.0 * $E * $I)) ** 0.25;
$length = 100.0 / $beta;
$steps = 1001;
$infinite = $beam->solve([
    'L' => $length, 'E' => $E, 'I' => $I, 'k' => $kFoundation,
    'steps' => $steps, 'end' => 'pinned', 'loads' => [['x' => $length / 2.0, 'P' => $P]],
]);
coreCheck($infinite['ok'] === true && $infinite['error'] === null, 'Infinite beam must solve.');
coreCheck(count($infinite['y']) === $steps, 'Beam must return one deflection per step.');
$middle = (int) round(($steps - 1) / 2);
$expectedY = ($P * $beta) / (2.0 * $kFoundation);
$expectedM = $P / (4.0 * $beta);
coreCheck(abs($infinite['y'][$middle] - $expectedY) <= $expectedY * 0.02, 'Center deflection must match closed form within 2%.');
coreCheck(abs($infinite['max_moment'] - $expectedM) <= $expectedM * 0.02, 'Maximum moment must match closed form within 2%.');
coreCheck(abs($infinite['max_deflection'] - $expectedY) <= $expectedY * 0.02, 'Maximum deflection must match closed form within 2%.');
coreCheck(count($infinite['reactions']) === 2, 'Pinned beam must report two reactions.');

$cantilever = $beam->solve([
    'L' => 1000.0, 'E' => $E, 'I' => $I, 'k' => 1e-9,
    'steps' => 1001, 'end' => 'cantilever', 'loads' => [['x' => 1000.0, 'P' => 1000.0]],
]);
coreCheck($cantilever['ok'] === true, 'Cantilever beam must solve.');
$expectedTip = 1000.0 * 1000.0 ** 3 / (3.0 * $E * $I);
coreCheck(abs($cantilever['y'][1000] - $expectedTip) <= $expectedTip * 0.05, 'Cantilever tip deflection must match closed form within 5%.');
coreCheck(abs($cantilever['max_deflection'] - $expectedTip) <= $expectedTip * 0.05, 'Cantilever max deflection must match closed form within 5%.');
coreCheck(count($cantilever['reactions']) === 1 && isset($cantilever['reactions'][0]['M']), 'Cantilever must report a reaction with moment.');

$beamBase = ['L' => 1000.0, 'E' => $E, 'I' => $I, 'k' => 0.01, 'steps' => 101, 'end' => 'pinned', 'loads' => []];
foreach (['L' => 0, 'E' => 0, 'I' => -1, 'k' => 0, 'steps' => 4, 'end' => 'roller'] as $field => $value) {
    $out = $beam->solve(array_replace($beamBase, [$field => $value]));
    coreCheck($out['ok'] === false && $out['error'] === $field, 'Beam failure code must be ' . $field . '.');
}
$outside = $beam->solve(array_replace($beamBase, ['loads' => [['x' => 1001.0, 'P' => 100.0]]]));
coreCheck($outside['ok'] === false && $outside['error'] === 'load', 'Load outside beam must fail with load code.');
$beamReport = $beam->analyze(array_replace($beamBase, ['steps' => 51]));
coreCheck($beamReport['format'] === ElasticFoundationBeamSolver::FORMAT && $beamReport['operation'] === 'solve', 'Beam analyze metadata.');
coreCheck($beamReport['sql_used'] === false && $beamReport['input_mutated'] === false && $beamReport['result']['ok'] === true, 'Beam analyze wrapper must be pure.');

// ── Dense matrix core ───────────────────────────────────────────────────────
$matrixK = DenseMatrix::fromRows([[4, 1, 0], [1, 3, 1], [0, 1, 2]]);
$rhs = [1.0, 2.0, 3.0];
$solved = DenseMatrix::solveSymmetric($matrixK, $rhs);
coreCheck($solved['ok'] === true && $solved['bad'] === null, 'Cholesky must solve SPD 3x3 system.');
for ($i = 0; $i < 3; $i++) {
    $residual = -$rhs[$i];
    for ($j = 0; $j < 3; $j++) {
        $residual += $matrixK->get($i, $j) * $solved['x'][$j];
    }
    coreCheck(abs($residual) <= 1e-10, 'Cholesky residual row ' . $i . ' must vanish.');
}
$mechanism = DenseMatrix::fromRows([[1.0, 1.0], [1.0, 1.0]]);
$mechanismCholesky = $mechanism->cholesky();
coreCheck($mechanismCholesky['ok'] === false && is_int($mechanismCholesky['bad']) && $mechanismCholesky['bad'] >= 0 && $mechanismCholesky['bad'] < 2, 'Degenerate matrix must name bad DOF.');
$kSpring = 1000.0;
$mass = 2.0;
$freqK = DenseMatrix::fromRows([[2.0 * $kSpring, -$kSpring], [-$kSpring, 2.0 * $kSpring]]);
$freqM = DenseMatrix::diagonal([$mass, $mass]);
$frequency = DenseMatrix::firstFrequency($freqK, $freqM);
coreCheck($frequency['ok'] === true && $frequency['converged'] === true && $frequency['bad'] === null, 'First frequency must converge.');
coreClose($frequency['eigenvalue'], $kSpring / $mass, 'First eigenvalue of 2-DOF chain.');
coreClose($frequency['frequency'], sqrt($kSpring / $mass) / (2.0 * M_PI), 'First frequency in Hz.');
$rayleighK = DenseMatrix::fromRows([[4.0, 1.0], [1.0, 4.0]]);
$rayleighM = DenseMatrix::diagonal([1.0, 1.0]);
$eigenQuotient = DenseMatrix::rayleighQuotient($rayleighK, $rayleighM, [1.0, -1.0]);
$trialQuotient = DenseMatrix::rayleighQuotient($rayleighK, $rayleighM, [1.0, 0.0]);
$smallest = DenseMatrix::firstFrequency($rayleighK, $rayleighM)['eigenvalue'];
coreClose($eigenQuotient, 3.0, 'Rayleigh quotient on eigenvector.');
coreCheck($trialQuotient >= $smallest - 1e-12, 'Trial Rayleigh quotient must bound smallest eigenvalue from above.');
coreCheck(DenseMatrix::rayleighQuotient($rayleighK, DenseMatrix::zeros(2), [1.0, 0.0]) === false, 'Zero mass denominator must return false.');
$degenerateFrequency = DenseMatrix::firstFrequency($mechanism, DenseMatrix::diagonal([1.0, 1.0]));
coreCheck($degenerateFrequency['ok'] === false && is_int($degenerateFrequency['bad']), 'Degenerate stiffness must fail frequency calculation with bad DOF.');
$qrMatrix = DenseMatrix::fromRows([[1, 2], [3, 4]]);
$qr = $qrMatrix->qr();
$qrSolved = DenseMatrix::qrSolve($qrMatrix, [5.0, 6.0]);
coreClose($qrSolved[0], -4.0, 'QR least-squares x0.');
coreClose($qrSolved[1], 4.5, 'QR least-squares x1.');
for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        $qtq = 0.0;
        $qrProduct = 0.0;
        for ($t = 0; $t < 2; $t++) {
            $qtq += $qr['Q']->get($t, $i) * $qr['Q']->get($t, $j);
            $qrProduct += $qr['Q']->get($i, $t) * $qr['R']->get($t, $j);
        }
        coreClose($qtq, $i === $j ? 1.0 : 0.0, 'Q^T Q entry.', 1e-12);
        coreClose($qrProduct, $qrMatrix->get($i, $j), 'Q R reconstruction.', 1e-12);
    }
}
$matrixReport = DenseMatrix::analyze([
    'operation' => 'solve_symmetric',
    'matrix' => [[4, 1, 0], [1, 3, 1], [0, 1, 2]],
    'rhs' => [1, 2, 3],
]);
coreCheck($matrixReport['format'] === DenseMatrix::FORMAT && $matrixReport['operation'] === 'solve_symmetric', 'Dense matrix analyze metadata.');
coreCheck($matrixReport['sql_used'] === false && $matrixReport['input_mutated'] === false && $matrixReport['result']['ok'] === true, 'Dense matrix analyze must be pure and solve.');
$matrixCholesky = DenseMatrix::analyze(['operation' => 'cholesky', 'matrix' => [[1, 1], [1, 1]]]);
coreCheck($matrixCholesky['result']['ok'] === false && $matrixCholesky['result']['L'] === null && is_int($matrixCholesky['result']['bad']), 'Dense matrix analyze cholesky must report mechanism.');
$matrixQr = DenseMatrix::analyze(['operation' => 'qr', 'matrix' => [[1, 2], [3, 4]]]);
coreCheck(isset($matrixQr['result']['Q'], $matrixQr['result']['R']), 'Dense matrix analyze QR must return rows.');
$matrixSub = DenseMatrix::analyze(['operation' => 'subarray', 'matrix' => [[1, 2], [3, 4]], 'indices' => [1, 0]]);
coreCheck($matrixSub['result'] === [[4.0, 3.0], [2.0, 1.0]], 'Dense matrix subarray by explicit indices.');
$matrixFreq = DenseMatrix::analyze([
    'operation' => 'first_frequency',
    'matrix' => [[2000, -1000], [-1000, 2000]],
    'mass' => [[2, 0], [0, 2]],
]);
coreCheck($matrixFreq['result']['ok'] === true && $matrixFreq['result']['converged'] === true, 'Dense matrix analyze first_frequency must converge.');

// ── Robustness sweep ────────────────────────────────────────────────────────
$sweep = new RobustSensitivitySweep();
$robustModel = static fn (float $limit): array => [
    'variables' => [
        ['name' => 'P', 'value' => 1000, 'kind' => 'load'],
        ['name' => 'L', 'value' => 500],
        ['name' => 'W', 'value' => 50000],
    ],
    'constraints' => [['name' => 'stress', 'expression' => 'P*L/W - ' . $limit]],
];
$sweepOut = $sweep->sweep($robustModel(20));
coreCheck($sweepOut['ok'] === true && $sweepOut['error'] === null, 'Robust sweep must succeed.');
coreCheck(array_column($sweepOut['variables'], 'name') === ['P', 'L', 'W'], 'Variables order must be preserved.');
coreClose($sweepOut['constraints'][0]['g'], -10.0, 'Condition value P*L/W - 20.');
coreCheck($sweepOut['constraints'][0]['passed'] === true, 'Condition must pass.');
coreClose($sweepOut['jacobian'][0][0], 500 / 50000, 'Jacobian dg/dP.', 1e-9);
coreClose($sweepOut['jacobian'][0][1], 1000 / 50000, 'Jacobian dg/dL.', 1e-9);
coreClose($sweepOut['jacobian'][0][2], -1000 * 500 / 50000 ** 2, 'Jacobian dg/dW.', 1e-9);
$elasticityByVar = [];
foreach ($sweepOut['gradients'] as $gradient) {
    $elasticityByVar[$gradient['variable']] = $gradient['elasticity'];
}
coreClose($elasticityByVar['P'], -1.0, 'Elasticity of P.', 1e-8);
coreClose($elasticityByVar['L'], -1.0, 'Elasticity of L.', 1e-8);
coreClose($elasticityByVar['W'], 1.0, 'Elasticity of W.', 1e-8);
coreClose($sweepOut['gradients'][0]['share'], 1.0 / 3.0, 'Influence share is 1/3.', 1e-6);
coreClose($sweepOut['overload']['factor'], 0.2, 'Default overload factor.');
coreCheck($sweepOut['loads'] === ['P'], 'Load variable must be detected from kind.');
coreCheck($sweepOut['overload']['up']['passed'] === true, 'Upward overload at +20% must remain satisfied.');
coreClose($sweepOut['overload']['up']['min_margin'], 8.0, 'Margin at 1.2*P must be 8.');
coreClose($sweepOut['overload']['reserve'], 1.0, 'Reserve must be 1.0.', 1e-6);
coreCheck($sweepOut['robustness']['status'] === 'robust', 'Model must be robust.');
$fragileOut = $sweep->sweep($robustModel(10.5));
coreCheck($fragileOut['robustness']['status'] === 'fragile', 'Model must be fragile.');
coreCheck($fragileOut['overload']['up']['passed'] === false, 'Upward overload must fail for fragile model.');
coreClose($fragileOut['robustness']['reserve'], 0.05, 'Fragile reserve must be 0.05.', 1e-6);
$violatedOut = $sweep->sweep($robustModel(8));
coreCheck($violatedOut['robustness']['status'] === 'violated', 'Model must be violated.');
coreCheck($violatedOut['constraints'][0]['passed'] === false, 'Violated condition must report failure.');
$overloadOut = $sweep->overload($robustModel(20));
coreCheck($overloadOut['ok'] === true && $overloadOut['overload']['factor'] === 0.2 && $overloadOut['robustness']['status'] === 'robust', 'Overload-only view must match sweep.');
coreCheck(RobustSensitivitySweep::number(0.0) === '0', 'Zero number formatting.');
coreCheck(RobustSensitivitySweep::number(-0.0000000000001) === '0', 'Tiny number must format as zero.');
coreCheck(RobustSensitivitySweep::number(2.0) === '2', 'Integer-valued float must format without decimals.');
coreCheck(RobustSensitivitySweep::number(1.234567890123) === '1.234567890123', 'Decimal number must preserve digits.');
$sweepErrors = [
    [['constraints' => [['name' => 'g', 'expression' => 'P']]], 'variables'],
    [['variables' => [['name' => 'P', 'value' => 1], ['name' => 'P', 'value' => 2]], 'constraints' => [['name' => 'g', 'expression' => 'P']]], 'variable.duplicate'],
    [['variables' => [['name' => 'P', 'value' => 1]], 'constraints' => [['name' => 'g', 'expression' => 'P'], ['name' => 'g', 'expression' => 'P']]], 'constraint.duplicate'],
    [['variables' => [['name' => 'P', 'value' => 1]], 'constraints' => [['name' => 'stress', 'expression' => 'P + Q']]], 'constraint.stress.variable'],
    [['variables' => [['name' => 'P', 'value' => 1]], 'constraints' => [['name' => 'stress', 'expression' => 'P +']]], 'constraint.stress.expression'],
    [['variables' => [['name' => 'P', 'value' => 1]], 'constraints' => [['name' => 'stress', 'expression' => 'sqrt(P - 1)']]], 'constraint.stress.evaluate'],
];
foreach ($sweepErrors as [$model, $error]) {
    $out = $sweep->sweep($model);
    coreCheck($out['ok'] === false && $out['error'] === $error, 'Sweep failure code must be ' . $error . '.');
}
$sweepReport = $sweep->analyze(['operation' => 'sweep', 'model' => $robustModel(20)]);
coreCheck($sweepReport['format'] === RobustSensitivitySweep::FORMAT && $sweepReport['operation'] === 'sweep', 'Sweep analyze metadata.');
coreCheck($sweepReport['sql_used'] === false && $sweepReport['input_mutated'] === false && $sweepReport['result']['ok'] === true, 'Sweep analyze must be pure and succeed.');
$numberReport = $sweep->analyze(['operation' => 'number', 'value' => 2.5]);
coreCheck($numberReport['result'] === '2.5', 'Sweep analyze number operation.');

// ── Runtime registration and cycle ──────────────────────────────────────────
$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
$procedureIds = [
    'cerebellum.profile_picker',
    'cerebellum.stress_concentration',
    'cerebellum.elastic_foundation_beam',
    'cerebellum.dense_matrix',
    'cerebellum.robustness_sweep',
];
foreach ($procedureIds as $procedureId) {
    coreCheck(in_array($procedureId, $ids, true), 'Engineering core procedure must be registered: ' . $procedureId);
}

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'engineering-core-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$procedureFixtures = [
    'cerebellum.profile_picker' => [
        'operation' => 'pick',
        'profiles' => $profileRows,
        'need' => ['kind' => 'tube_rect', 'min_Wy' => 20000.0],
    ],
    'cerebellum.stress_concentration' => [
        'operation' => 'coefficients',
        'curves' => $curveRows,
        'materials' => [['id' => 'mat:45', 'sigma_endur' => 305e6, 'tau_endur' => 176e6, 'category' => 'steel', 'verified' => 1]],
        'asymmetry' => [['material_category' => 'steel', 'psi_sigma' => 0.1, 'psi_tau' => 0.05, 'verified' => 1]],
        'allowable' => [['material_id' => 'mat:45', 'load_kind' => 'bending', 'safety_factor' => 1.5, 'verified' => 1]],
        'site' => ['kind' => 'shoulder', 'r' => 3],
        'd' => 30,
        'roughness_ra' => 1.6,
    ],
    'cerebellum.elastic_foundation_beam' => array_replace($beamBase, ['steps' => 51]),
    'cerebellum.dense_matrix' => [
        'operation' => 'solve_symmetric',
        'matrix' => [[4, 1, 0], [1, 3, 1], [0, 1, 2]],
        'rhs' => [1, 2, 3],
    ],
    'cerebellum.robustness_sweep' => ['operation' => 'sweep', 'model' => $robustModel(20)],
];
$calls = [];
foreach ($procedureFixtures as $procedureId => $input) {
    $calls[] = ['procedure_id' => $procedureId, 'input' => $input];
}
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run engineering core solver procedures through one runtime'],
    'procedures' => $calls,
]);
coreCheck(count($cycle['procedures']) === 5, 'Runtime cycle must report all five engineering core procedures.');
$responseKeys = [
    'cerebellum.profile_picker' => 'profile_picker',
    'cerebellum.stress_concentration' => 'stress_concentration',
    'cerebellum.elastic_foundation_beam' => 'elastic_foundation_beam',
    'cerebellum.dense_matrix' => 'dense_matrix',
    'cerebellum.robustness_sweep' => 'robustness_sweep',
];
foreach ($cycle['procedures'] as $report) {
    coreCheck($report['status'] === 'COMPLETED', 'Engineering core procedure must complete: ' . $report['procedure_id']);
    $key = $responseKeys[$report['procedure_id']];
    $payload = $report['output'][$key] ?? null;
    if ($report['procedure_id'] === 'cerebellum.elastic_foundation_beam') {
        coreCheck(is_array($payload) && ($payload['ok'] ?? false) === true, 'Runtime beam result must succeed.');
        continue;
    }
    coreCheck(is_array($payload) && ($payload['sql_used'] ?? null) === false && ($payload['input_mutated'] ?? null) === false, 'Runtime payload must preserve purity flags for ' . $report['procedure_id']);
    $result = $payload['result'] ?? null;
    if ($report['procedure_id'] === 'cerebellum.profile_picker') {
        coreCheck(is_array($result) && ($result['id'] ?? null) === 'prof:30245_80x80x4', 'Runtime profile picker result must select 80x80x4.');
    } elseif ($report['procedure_id'] === 'cerebellum.dense_matrix') {
        coreCheck(is_array($result) && ($result['ok'] ?? false) === true, 'Runtime dense matrix solve must succeed.');
    } else {
        coreCheck(is_array($result) && ($result['ok'] ?? false) === true, 'Runtime engineering core result must succeed for ' . $report['procedure_id']);
    }
}
coreCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'Cycle must preserve non-promotion and no external action.');
coreCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure engineering core procedures must not fabricate memory proposals.');

echo "PASS: engineering core solver capability fixtures.\n";
