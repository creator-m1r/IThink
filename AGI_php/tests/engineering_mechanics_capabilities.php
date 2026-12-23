<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;
use IThink\AgiPhp\Brain\Cerebellum\BeamModeSolver;
use IThink\AgiPhp\Brain\Cerebellum\BearingLifeSolver;
use IThink\AgiPhp\Brain\Cerebellum\BoltJointSolver;
use IThink\AgiPhp\Brain\Cerebellum\BucklingSolver;
use IThink\AgiPhp\Brain\Cerebellum\ContactStressSolver;
use IThink\AgiPhp\Brain\Cerebellum\FatigueSolver;
use IThink\AgiPhp\Brain\Cerebellum\GearSolver;
use IThink\AgiPhp\Brain\Cerebellum\IsolationSolver;
use IThink\AgiPhp\Brain\Cerebellum\KeyJointSolver;
use IThink\AgiPhp\Brain\Cerebellum\SectionPropertiesSolver;
use IThink\AgiPhp\Brain\Cerebellum\SpringSolver;
use IThink\AgiPhp\Brain\Cerebellum\ThermalStressSolver;
use IThink\AgiPhp\Brain\Cerebellum\WeldJointSolver;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function mechanicsCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function mechanicsClose(float $actual, float $expected, string $message, float $tol = 1e-9): void
{
    mechanicsCheck(abs($actual - $expected) <= $tol, $message . ': got ' . $actual . ', expected ' . $expected);
}

// ── Section properties ──────────────────────────────────────────────────────
$section = new SectionPropertiesSolver();
$rect = $section->solve(['shape' => 'rect', 'b' => 100, 'h' => 200]);
mechanicsCheck($rect['ok'] === true && $rect['error'] === null, 'Rectangular section must succeed.');
mechanicsClose($rect['area'], 20000.0, 'rect area');
mechanicsClose($rect['iy'], 100 * 200 ** 3 / 12, 'rect Iy');
mechanicsClose($rect['iz'], 200 * 100 ** 3 / 12, 'rect Iz');
mechanicsClose($rect['wy'], 100 * 200 ** 2 / 6, 'rect Wy');
mechanicsClose($rect['wz'], 200 * 100 ** 2 / 6, 'rect Wz');
mechanicsCheck($rect['iy_torsion'] === null, 'Rectangular torsion constant must be null.');

$circle = $section->solve(['shape' => 'circle', 'd' => 30]);
mechanicsCheck($circle['ok'] === true, 'Circular section must succeed.');
mechanicsClose($circle['area'], M_PI * 30 ** 2 / 4, 'circle area');
mechanicsClose($circle['iy'], M_PI * 30 ** 4 / 64, 'circle Iy');
mechanicsClose($circle['iz'], $circle['iy'], 'circle Iz');
mechanicsClose($circle['iy_torsion'], M_PI * 30 ** 4 / 32, 'circle polar moment');

$ring = $section->solve(['shape' => 'ring', 'd' => 60, 'di' => 40]);
mechanicsCheck($ring['ok'] === true, 'Ring section must succeed.');
$ringInertia = M_PI * (60 ** 4 - 40 ** 4) / 64;
mechanicsClose($ring['iy'], $ringInertia, 'ring Iy');
mechanicsClose($ring['iz'], $ringInertia, 'ring Iz');
mechanicsClose($ring['iy_torsion'], 2 * $ringInertia, 'ring polar moment');

$ibeam = $section->solve(['shape' => 'ibeam', 'h' => 200, 'b' => 100, 'tw' => 7, 'tf' => 11]);
mechanicsCheck($ibeam['ok'] === true, 'I-beam section must succeed.');
$ibeamArea = 2 * 100 * 11 + (200 - 22) * 7;
$ibeamIy = (100 * 200 ** 3 - 93 * 178 ** 3) / 12;
$ibeamIz = (2 * 11 * 100 ** 3 + 178 * 7 ** 3) / 12;
mechanicsClose($ibeam['area'], $ibeamArea, 'I-beam area');
mechanicsClose($ibeam['iy'], $ibeamIy, 'I-beam Iy');
mechanicsClose($ibeam['iz'], $ibeamIz, 'I-beam Iz');
mechanicsClose($ibeam['wy'], 2 * $ibeamIy / 200, 'I-beam Wy');
mechanicsClose($ibeam['wz'], 2 * $ibeamIz / 100, 'I-beam Wz');
mechanicsCheck($ibeam['iy_torsion'] === null, 'I-beam torsion constant must be null.');

foreach ([
    [['shape' => 'triangle'], 'shape'],
    [['shape' => 'rect', 'b' => 0, 'h' => 200], 'b'],
    [['shape' => 'rect', 'b' => 100, 'h' => -1], 'h'],
    [['shape' => 'circle', 'd' => 0], 'd'],
    [['shape' => 'ring', 'd' => 60, 'di' => 0], 'di'],
    [['shape' => 'ring', 'd' => 60, 'di' => 60], 'ring'],
    [['shape' => 'ibeah', 'h' => 200, 'b' => 100, 'tw' => 7, 'tf' => 11], 'shape'],
    [['shape' => 'ibeam', 'h' => 200, 'b' => 100, 'tw' => 7, 'tf' => 100], 'flange'],
    [['shape' => 'ibeam', 'h' => 200, 'b' => 100, 'tw' => 120, 'tf' => 11], 'web'],
] as [$input, $error]) {
    $out = $section->solve($input);
    mechanicsCheck($out['ok'] === false && $out['error'] === $error, 'Section failure code must be ' . $error . '.');
}
$sectionAnalyze = $section->analyze(['shape' => 'rect', 'b' => 2, 'h' => 3]);
mechanicsCheck($sectionAnalyze['format'] === SectionPropertiesSolver::FORMAT && $sectionAnalyze['result']['area'] === 6.0 && $sectionAnalyze['sql_used'] === false && $sectionAnalyze['input_mutated'] === false, 'Section analyze wrapper must be versioned and pure.');

// ── Spring ──────────────────────────────────────────────────────────────────
$springInput = ['d' => 2, 'D' => 20, 'n' => 10, 'G' => 80000, 'F' => 100, 'limits' => ['shear' => 600]];
$spring = new SpringSolver();
$springOut = $spring->solve($springInput);
mechanicsCheck($springOut['ok'] === true && $springOut['error'] === null, 'Spring must solve.');
mechanicsClose($springOut['rate'], 2.0, 'spring rate');
mechanicsClose($springOut['deflection'], 50.0, 'spring deflection');
mechanicsClose($springOut['index'], 10.0, 'spring index');
$springStress = 8 * 100 * 20 / (M_PI * 2 ** 3) * (4 * 10 - 1) / (4 * 10 - 4);
mechanicsClose($springOut['stress'], $springStress, 'spring Wahl stress');
mechanicsClose($springOut['safety'], 600 / $springStress, 'spring safety');
foreach ([
    [['d' => 0], 'd'], [['d' => -2], 'd'], [['D' => 0], 'D'], [['D' => -20], 'D'],
    [['n' => 0], 'n'], [['G' => 0], 'G'], [['F' => 0], 'F'],
] as [$patch, $error]) {
    $out = $spring->solve(array_replace($springInput, $patch));
    mechanicsCheck($out['ok'] === false && $out['error'] === $error, 'Spring failure code must be ' . $error . '.');
}
$smallIndex = $spring->solve(array_replace($springInput, ['d' => 6, 'D' => 20]));
mechanicsCheck($smallIndex['ok'] === false && $smallIndex['error'] === 'index', 'Spring index below four must fail.');
$springNoLimit = $spring->solve(array_replace($springInput, ['limits' => []]));
mechanicsCheck($springNoLimit['ok'] === false && $springNoLimit['error'] === 'limit', 'Spring without shear limit must fail.');

// ── Bearing life ────────────────────────────────────────────────────────────
$bearingInput = ['C' => 30000, 'P' => 5000, 'n' => 1500];
$bearing = new BearingLifeSolver();
$ball = $bearing->solve($bearingInput + ['kind' => 'ball']);
mechanicsCheck($ball['ok'] === true && $ball['p'] === 3.0, 'Ball bearing must use exponent three.');
mechanicsClose($ball['l10'], 216.0, 'ball L10');
mechanicsClose($ball['l10h'], 2400.0, 'ball L10h');
$roller = $bearing->solve($bearingInput + ['kind' => 'roller']);
mechanicsCheck($roller['ok'] === true && $roller['p'] === 10 / 3, 'Roller bearing must use exponent ten thirds.');
mechanicsClose($roller['l10'], 6 ** (10 / 3), 'roller L10');
$adjusted = $bearing->solve($bearingInput + ['kind' => 'ball', 'a1' => 0.9, 'a23' => 0.8]);
mechanicsCheck($adjusted['ok'] === true, 'Adjusted bearing life must solve.');
mechanicsClose($adjusted['adjusted'], 0.72 * 216, 'adjusted bearing life');
foreach ([
    ['C', 0], ['C', -30000], ['P', 0], ['P', -5000], ['n', 0], ['n', -1500],
    ['kind', 'needle'], ['a1', 0], ['a23', -1],
] as [$field, $value]) {
    $input = $bearingInput + ['kind' => 'ball'];
    $input[$field] = $value;
    $out = $bearing->solve($input);
    mechanicsCheck($out['ok'] === false && $out['error'] === $field, 'Bearing failure code must be ' . $field . '.');
}

// ── Thermal stress ──────────────────────────────────────────────────────────
$steel = ['L' => 1000, 'A' => 500, 'E' => 210000, 'alpha' => 1.2e-5, 'dT' => 50];
$thermal = new ThermalStressSolver();
$free = $thermal->solve($steel + ['fix' => 'free']);
mechanicsCheck($free['ok'] === true && $free['safety'] === null, 'Free thermal expansion must solve without safety.');
mechanicsClose($free['elongation'], 0.6, 'free elongation');
mechanicsClose($free['stress'], 0.0, 'free stress');
mechanicsClose($free['force'], 0.0, 'free force');
$both = $thermal->solve($steel + ['fix' => 'both', 'limit' => 160]);
mechanicsCheck($both['ok'] === true, 'Restrained thermal stress must solve.');
mechanicsClose($both['stress'], -126.0, 'restraint stress');
mechanicsClose($both['force'], -63000.0, 'restraint force');
mechanicsClose($both['safety'], 160 / 126, 'restraint safety');
$one = $thermal->solve($steel + ['fix' => 'one']);
mechanicsCheck($one['ok'] === true && $one['stress'] === 0.0 && $one['safety'] === null, 'Single fixation must allow free expansion.');
$zeroDelta = $thermal->solve(array_replace($steel, ['dT' => 0]) + ['fix' => 'both', 'limit' => 160]);
mechanicsCheck($zeroDelta['ok'] === true && $zeroDelta['stress'] === 0.0 && $zeroDelta['safety'] === null, 'Zero temperature change must yield null safety.');
foreach ([
    [['L' => 0], 'free', 'L'], [['L' => -1], 'free', 'L'], [['A' => 0], 'free', 'A'],
    [['E' => 0], 'free', 'E'], [['alpha' => -1e-5], 'free', 'alpha'], [[], 'roller', 'fix'],
    [['limit' => 0], 'both', 'limit'],
] as [$patch, $fix, $error]) {
    $out = $thermal->solve(array_replace(array_replace($steel, $patch), ['fix' => $fix]));
    mechanicsCheck($out['ok'] === false && $out['error'] === $error, 'Thermal failure code must be ' . $error . '.');
}

// ── Buckling ────────────────────────────────────────────────────────────────
$bucklingInput = ['L' => 1000, 'E' => 210000, 'I' => 200000, 'A' => 2000, 'N' => 50000, 'yield' => 400];
$buckling = new BucklingSolver();
$pinned = $buckling->solve($bucklingInput + ['end' => 'pinned']);
mechanicsCheck($pinned['ok'] === true && $pinned['yield_limited'] === false, 'Pinned bar must solve without yield limitation.');
$pcr = M_PI ** 2 * 210000 * 200000 / 1000 ** 2;
mechanicsClose($pinned['mu'], 1.0, 'pinned mu');
mechanicsClose($pinned['pcr'], $pcr, 'pinned Pcr');
mechanicsClose($pinned['slenderness'], 1000 / sqrt(200000 / 2000), 'pinned slenderness');
mechanicsClose($pinned['critical_stress'], $pcr / 2000, 'pinned critical stress');
mechanicsClose($pinned['safety'], $pcr / 50000, 'pinned safety');
$cantilever = $buckling->solve($bucklingInput + ['end' => 'fixed-free']);
mechanicsCheck($cantilever['ok'] === true, 'Cantilever bar must solve.');
mechanicsClose($cantilever['mu'], 2.0, 'cantilever mu');
mechanicsClose($cantilever['pcr'], $pinned['pcr'] / 4, 'cantilever Pcr');
mechanicsClose($cantilever['slenderness'], $pinned['slenderness'] * 2, 'cantilever slenderness');
$yielded = $buckling->solve(array_replace($bucklingInput, ['yield' => 100]) + ['end' => 'pinned']);
mechanicsCheck($yielded['ok'] === true && $yielded['yield_limited'] === true, 'Low yield must limit buckling safety.');
mechanicsClose($yielded['safety'], 100 / 50000, 'yield-limited safety');
foreach ([
    ['L', 0], ['E', 0], ['I', -1], ['A', 0], ['end', 'roller'], ['N', 0], ['N', -10],
] as [$field, $value]) {
    $input = $bucklingInput + ['end' => 'pinned'];
    $input[$field] = $value;
    $out = $buckling->solve($input);
    mechanicsCheck($out['ok'] === false && $out['error'] === $field, 'Buckling failure code must be ' . $field . '.');
}

// ── Fatigue ─────────────────────────────────────────────────────────────────
$fatigue = new FatigueSolver();
$fatigueInput = ['smax' => 200, 'smin' => -100, 's_1' => 300, 's_b' => 650, 'yield' => 450, 'ka' => 1.8, 'kd' => 0.85, 'ku' => 0.9];
$fatigueOut = $fatigue->solve($fatigueInput);
mechanicsCheck($fatigueOut['ok'] === true, 'Asymmetric fatigue cycle must solve.');
$amplitude = (200 + 100) / 2;
$mean = (200 - 100) / 2;
$effective = $amplitude * 1.8 / (0.85 * 0.9);
mechanicsClose($fatigueOut['amplitude'], $amplitude, 'fatigue amplitude');
mechanicsClose($fatigueOut['mean'], $mean, 'fatigue mean');
mechanicsClose($fatigueOut['effective_amplitude'], $effective, 'fatigue effective amplitude');
mechanicsClose($fatigueOut['goodman'], 1 / ($effective / 300 + $mean / 650), 'Goodman safety');
mechanicsClose($fatigueOut['soderberg'], 1 / ($effective / 300 + $mean / 450), 'Soderberg safety');
$sym = $fatigue->solve(['smax' => 300, 'smin' => -300, 's_1' => 300, 's_b' => 650, 'yield' => 450, 'ka' => 1.5, 'kd' => 0.9, 'ku' => 1]);
mechanicsCheck($sym['ok'] === true && $sym['mean'] === 0.0, 'Symmetric cycle mean must be zero.');
mechanicsClose($sym['goodman'], 300 / (300 * 1.5 / 0.9), 'symmetric Goodman safety');
foreach (['smax', 's_1', 's_b', 'yield', 'ka', 'kd', 'ku', 'kv'] as $field) {
    $input = ['smax' => 200, 'smin' => -100, 's_1' => 300, 's_b' => 650, 'yield' => 450];
    $input[$field] = $field === 'smax' ? -200 : 0;
    $out = $fatigue->solve($input);
    mechanicsCheck($out['ok'] === false && $out['error'] === ($field === 'smax' ? 'smax.smin' : $field), 'Fatigue failure code must match ' . $field . '.');
}

// ── Beam mode ───────────────────────────────────────────────────────────────
$beamInput = ['L' => 1000, 'E' => 210000, 'I' => 200000, 'A' => 2000, 'rho' => 7.85e-6];
$beamMode = new BeamModeSolver();
$beamPinned = $beamMode->solve($beamInput + ['end' => 'pinned']);
mechanicsCheck($beamPinned['ok'] === true, 'Pinned beam mode must solve.');
$rayleigh = static fn (float $lambda, array $b): float => ($lambda ** 2 / (2 * M_PI * $b['L'] ** 2)) * sqrt((1000 * $b['E'] * $b['I']) / ($b['rho'] * $b['A']));
mechanicsClose($beamPinned['lambda'], M_PI, 'pinned lambda');
mechanicsClose($beamPinned['frequency'], $rayleigh(M_PI, $beamInput), 'pinned frequency');
mechanicsClose($beamPinned['omega'], 2 * M_PI * $beamPinned['frequency'], 'pinned angular frequency');
$beamCantilever = $beamMode->solve($beamInput + ['end' => 'fixed-free']);
mechanicsCheck($beamCantilever['ok'] === true, 'Cantilever beam mode must solve.');
mechanicsClose($beamCantilever['lambda'], 1.8751, 'cantilever lambda');
mechanicsClose($beamPinned['frequency'] / $beamCantilever['frequency'], (M_PI / 1.8751) ** 2, 'beam frequency ratio');
$beamFixed = $beamMode->solve($beamInput + ['end' => 'fixed-fixed']);
mechanicsCheck($beamFixed['ok'] === true, 'Fixed-fixed beam mode must solve.');
mechanicsClose($beamFixed['lambda'], 4.73, 'fixed-fixed lambda');
mechanicsClose($beamFixed['frequency'], $rayleigh(4.73, $beamInput), 'fixed-fixed frequency');
foreach ([['L', 0], ['E', -1], ['I', 0], ['A', 0], ['rho', 0], ['end', 'roller']] as [$field, $value]) {
    $input = $beamInput + ['end' => 'pinned'];
    $input[$field] = $value;
    $out = $beamMode->solve($input);
    mechanicsCheck($out['ok'] === false && $out['error'] === $field, 'Beam mode failure code must be ' . $field . '.');
}

// ── Weld joint ──────────────────────────────────────────────────────────────
$weldInput = ['leg' => 6, 'length' => 100, 'F' => 30000, 'M' => 0, 'planes' => 1, 'limits' => ['shear' => 180], 'count' => 1];
$weld = new WeldJointSolver();
$weldOut = $weld->solve($weldInput);
mechanicsCheck($weldOut['ok'] === true, 'Weld shear must solve.');
mechanicsClose($weldOut['throat'], 4.2, 'weld throat');
mechanicsClose($weldOut['shear_stress'], 30000 / 420, 'weld shear stress');
mechanicsClose($weldOut['bending_stress'], 0.0, 'weld zero bending stress');
mechanicsClose($weldOut['safety'], 180 / (30000 / 420), 'weld safety');
$weldBend = $weld->solve(array_replace($weldInput, ['M' => 300000]));
mechanicsCheck($weldBend['ok'] === true, 'Weld combined load must solve.');
$weldShear = 30000 / 420;
$weldBending = 300000 / 7000;
mechanicsClose($weldBend['bending_stress'], $weldBending, 'weld bending stress');
mechanicsClose($weldBend['total_stress'], sqrt($weldShear ** 2 + $weldBending ** 2), 'weld total stress');
$weldMoment = $weld->solve(array_replace($weldInput, ['F' => 0, 'M' => 300000]));
mechanicsCheck($weldMoment['ok'] === true && $weldMoment['shear_stress'] === 0.0, 'Weld moment-only must solve.');
mechanicsClose($weldMoment['safety'], 180 / $weldBending, 'weld moment-only safety');
foreach ([['leg', 0], ['length', 0], ['count', 0], ['planes', 3]] as [$field, $value]) {
    $out = $weld->solve(array_replace($weldInput, [$field => $value]));
    mechanicsCheck($out['ok'] === false && $out['error'] === $field, 'Weld failure code must be ' . $field . '.');
}
$weldNoLoad = $weld->solve(array_replace($weldInput, ['F' => 0, 'M' => 0]));
mechanicsCheck($weldNoLoad['ok'] === false && $weldNoLoad['error'] === 'load', 'Weld without load must fail with load.');
$weldNoLimit = $weld->solve(array_replace($weldInput, ['limits' => []]));
mechanicsCheck($weldNoLimit['ok'] === false && $weldNoLimit['error'] === 'limit', 'Weld without shear limit must fail.');

// ── Key joint ───────────────────────────────────────────────────────────────
$keyInput = ['d' => 40, 'b' => 12, 'h' => 8, 'l' => 50, 'T' => 200000, 'limits' => ['bearing' => 300, 'shear' => 90]];
$key = new KeyJointSolver();
$keyOut = $key->solve($keyInput);
mechanicsCheck($keyOut['ok'] === true, 'Key joint must solve.');
mechanicsClose($keyOut['force'], 10000.0, 'key force');
mechanicsClose($keyOut['bearing_stress'], 50.0, 'key bearing stress');
mechanicsClose($keyOut['shear_stress'], 10000 / 600, 'key shear stress');
mechanicsClose($keyOut['safety'], 90 / (10000 / 600), 'key shear safety');
mechanicsCheck($keyOut['governing'] === 'shear', 'Key shear must govern at supplied limits.');
$keyBearing = $key->solve(array_replace($keyInput, ['limits' => ['bearing' => 150, 'shear' => 90]]));
mechanicsCheck($keyBearing['ok'] === true && $keyBearing['governing'] === 'bearing', 'Key bearing must govern at low bearing limit.');
mechanicsClose($keyBearing['safety'], 150 / 50, 'key bearing safety');
foreach (['d', 'b', 'h', 'l', 'T'] as $field) {
    $out = $key->solve(array_replace($keyInput, [$field => 0]));
    mechanicsCheck($out['ok'] === false && $out['error'] === $field, 'Key failure code must be ' . $field . '.');
}
$keyTall = $key->solve(array_replace($keyInput, ['h' => 40]));
mechanicsCheck($keyTall['ok'] === false && $keyTall['error'] === 'height', 'Key height equal to shaft must fail.');
$keyNoBearing = $key->solve(array_replace($keyInput, ['limits' => ['shear' => 90]]));
mechanicsCheck($keyNoBearing['ok'] === false && $keyNoBearing['error'] === 'limit', 'Key without bearing limit must fail.');
$keyNoShear = $key->solve(array_replace($keyInput, ['limits' => ['bearing' => 300]]));
mechanicsCheck($keyNoShear['ok'] === false && $keyNoShear['error'] === 'limit', 'Key without shear limit must fail.');

// ── Isolation ───────────────────────────────────────────────────────────────
$isolation = new IsolationSolver();
$isolationOut = $isolation->solve(['m' => 100, 'k' => 200, 'c' => 0, 'f' => 5, 'F' => 100]);
mechanicsCheck($isolationOut['ok'] === true, 'Isolation must solve.');
$wn = sqrt((200 * 1000) / 100);
$ratio = (2 * M_PI * 5) / $wn;
$expectedT = 1 / abs(1 - $ratio ** 2);
mechanicsClose($isolationOut['fn'], $wn / (2 * M_PI), 'isolation natural frequency');
mechanicsClose($isolationOut['zeta'], 0.0, 'isolation zero damping');
mechanicsClose($isolationOut['ratio'], $ratio, 'isolation frequency ratio');
mechanicsClose($isolationOut['transmissibility'], $expectedT, 'isolation transmissibility');
mechanicsClose($isolationOut['force'], 100 * $expectedT, 'isolation transmitted force');
$fromRpm = $isolation->solve(['m' => 100, 'k' => 200, 'c' => 0, 'rpm' => 300, 'F' => 100]);
mechanicsCheck($fromRpm['ok'] === true, 'Isolation from rpm must solve.');
mechanicsClose($fromRpm['ratio'], $isolationOut['ratio'], 'isolation rpm ratio');
$fn = $wn / (2 * M_PI);
$undamped = $isolation->solve(['m' => 100, 'k' => 200, 'c' => 0, 'f' => $fn, 'F' => 100]);
mechanicsCheck($undamped['ok'] === false && $undamped['error'] === 'resonance' && $undamped['transmissibility'] === null, 'Undamped resonance must fail explicitly.');
$damped = $isolation->solve(['m' => 100, 'k' => 200, 'c' => 10, 'f' => $fn, 'F' => 100]);
mechanicsCheck($damped['ok'] === true && $damped['zeta'] > 0 && is_finite($damped['force']), 'Damped resonance must produce finite response.');
foreach ([
    [['m' => 0], 'm'], [['m' => -1], 'm'], [['k' => 0], 'k'], [['k' => -5], 'k'], [['c' => -1], 'c'],
    [['f' => null, 'rpm' => null], 'f'], [['f' => 0, 'rpm' => null], 'f'], [['f' => null, 'rpm' => 0], 'rpm'],
    [['f' => null, 'rpm' => -60], 'rpm'],
] as [$patch, $error]) {
    $input = array_replace(['m' => 100, 'k' => 200, 'c' => 0, 'f' => 5, 'F' => 100], $patch);
    $out = $isolation->solve($input);
    mechanicsCheck($out['ok'] === false && $out['error'] === $error, 'Isolation failure code must be ' . $error . '.');
}

// ── Bolt joint ──────────────────────────────────────────────────────────────
$boltInput = ['d' => 12, 'area' => 84.3, 'planes' => 2, 't' => 10, 'F' => 50000, 'kind' => 'shear', 'limits' => ['shear' => 150, 'bearing' => 360, 'tension' => 160], 'count' => 2];
$bolt = new BoltJointSolver();
$boltOut = $bolt->solve($boltInput);
mechanicsCheck($boltOut['ok'] === true, 'Bolt shear must solve.');
$boltShear = 50000 / (84.3 * 2 * 2);
$boltBearing = 50000 / (12 * 10 * 2);
mechanicsClose($boltOut['shear_stress'], $boltShear, 'bolt shear stress');
mechanicsClose($boltOut['bearing_stress'], $boltBearing, 'bolt bearing stress');
mechanicsCheck($boltOut['tension_stress'] === null, 'Bolt shear must leave tension stress null.');
mechanicsClose($boltOut['safety'], 150 / $boltShear, 'bolt shear safety');
mechanicsCheck($boltOut['governing'] === 'shear', 'Bolt shear must govern.');
$boltBearingGov = $bolt->solve(array_replace($boltInput, ['limits' => ['shear' => 150, 'bearing' => 200, 'tension' => 160]]));
mechanicsCheck($boltBearingGov['ok'] === true && $boltBearingGov['governing'] === 'bearing', 'Low bearing limit must govern.');
mechanicsClose($boltBearingGov['safety'], 200 / $boltBearing, 'bolt bearing safety');
$boltTension = $bolt->solve(array_replace($boltInput, ['kind' => 'tension', 'F' => 20000]));
mechanicsCheck($boltTension['ok'] === true, 'Bolt tension must solve.');
mechanicsCheck($boltTension['shear_stress'] === null && $boltTension['bearing_stress'] === null, 'Bolt tension must leave shear and bearing null.');
mechanicsClose($boltTension['tension_stress'], 20000 / (84.3 * 2), 'bolt tension stress');
mechanicsCheck($boltTension['governing'] === 'tension', 'Bolt tension must govern.');
foreach ([
    [['d' => 0], 'd'], [['area' => -1], 'area'], [['t' => 0], 't'], [['count' => 0], 'count'],
    [['planes' => 3], 'planes'], [['kind' => 'bending'], 'kind'], [['F' => 0], 'F'],
    [['limits' => ['bearing' => 360, 'tension' => 160]], 'limit'],
    [['limits' => ['shear' => 150, 'tension' => 160]], 'limit'],
] as [$patch, $error]) {
    $out = $bolt->solve(array_replace($boltInput, $patch));
    mechanicsCheck($out['ok'] === false && $out['error'] === $error, 'Bolt failure code must be ' . $error . '.');
}
$boltNoTension = $bolt->solve(array_replace($boltInput, ['kind' => 'tension', 'limits' => ['shear' => 150, 'bearing' => 360]]));
mechanicsCheck($boltNoTension['ok'] === false && $boltNoTension['error'] === 'limit', 'Bolt tension without tension limit must fail.');

// ── Gear ────────────────────────────────────────────────────────────────────
$gearInput = ['m' => 2, 'z1' => 20, 'z2' => 40, 'b' => 20, 'T1' => 20000, 'E' => 210000, 'nu' => 0.3, 'limits' => ['contact' => 600, 'bending' => 300]];
$gear = new GearSolver();
$gearOut = $gear->solve($gearInput);
mechanicsCheck($gearOut['ok'] === true, 'Gear must solve.');
mechanicsClose($gearOut['d1'], 40.0, 'gear d1');
mechanicsClose($gearOut['d2'], 80.0, 'gear d2');
mechanicsClose($gearOut['ratio'], 2.0, 'gear ratio');
mechanicsClose($gearOut['center'], 60.0, 'gear center distance');
mechanicsClose($gearOut['force'], 1000.0, 'gear tangential force');
$zh = sqrt(1 / (2 * M_PI * (1 - 0.3 ** 2)));
$gearContact = $zh * sqrt(1000 * 3 / (20 * 40 * 2) * 210000);
$gearBending = 1000 / (20 * 2 * 0.35);
mechanicsClose($gearOut['contact_stress'], $gearContact, 'gear contact stress');
mechanicsClose($gearOut['bending_stress'], $gearBending, 'gear bending stress');
mechanicsClose($gearOut['safety'], 600 / $gearContact, 'gear contact safety');
mechanicsCheck($gearOut['governing'] === 'contact', 'Gear contact must govern at supplied limits.');
$gearBendingGov = $gear->solve(array_replace($gearInput, ['limits' => ['contact' => 600, 'bending' => 100]]));
mechanicsCheck($gearBendingGov['ok'] === true && $gearBendingGov['governing'] === 'bending', 'Low bending limit must govern.');
mechanicsClose($gearBendingGov['safety'], 100 / $gearBending, 'gear bending safety');
$gearForm = $gear->solve(array_replace($gearInput, ['Y' => 0.4]));
mechanicsCheck($gearForm['ok'] === true, 'Gear with explicit form factor must solve.');
mechanicsClose($gearForm['bending_stress'], 1000 / (20 * 2 * 0.4), 'gear explicit form factor stress');
foreach ([
    [['m' => 0], 'm'], [['m' => -2], 'm'], [['b' => 0], 'b'], [['b' => -20], 'b'],
    [['T1' => 0], 'T'], [['T1' => -20000], 'T'], [['E' => 0], 'E'], [['nu' => 1], 'nu'],
    [['nu' => -1], 'nu'], [['Y' => 0], 'Y'], [['z1' => 7, 'z2' => 40], 'z'],
    [['z1' => 20, 'z2' => 7], 'z'], [['z1' => 0, 'z2' => 40], 'z'], [['z1' => 20, 'z2' => 0], 'z'],
    [['limits' => ['bending' => 300]], 'limit'], [['limits' => ['contact' => 600]], 'limit'],
] as [$patch, $error]) {
    $out = $gear->solve(array_replace($gearInput, $patch));
    mechanicsCheck($out['ok'] === false && $out['error'] === $error, 'Gear failure code must be ' . $error . '.');
}

// ── Contact stress ──────────────────────────────────────────────────────────
$contact = new ContactStressSolver();
$contactBase = ['E1' => 210000, 'E2' => 210000, 'nu1' => 0.3, 'nu2' => 0.3, 'limit' => 1000];
$sphereSphere = $contact->solve($contactBase + ['kind' => 'sphere-sphere', 'F' => 1000, 'R1' => 10, 'R2' => 10]);
mechanicsCheck($sphereSphere['ok'] === true && $sphereSphere['b'] === null, 'Sphere-sphere contact must solve.');
$eStar = 1 / ((1 - 0.3 ** 2) / 210000 + (1 - 0.3 ** 2) / 210000);
$radius = 1 / (1 / 10 + 1 / 10);
$a = (3 * 1000 * $radius / (4 * $eStar)) ** (1 / 3);
$p0 = 3 * 1000 / (2 * M_PI * $a ** 2);
mechanicsClose($sphereSphere['a'], $a, 'sphere-sphere contact patch');
mechanicsClose($sphereSphere['p0'], $p0, 'sphere-sphere pressure');
mechanicsClose($sphereSphere['approach'], $a ** 2 / $radius, 'sphere-sphere approach');
mechanicsClose($sphereSphere['safety'], 1000 / $p0, 'sphere-sphere safety');
$spherePlane = $contact->solve($contactBase + ['kind' => 'sphere-plane', 'F' => 1000, 'R1' => 10]);
mechanicsCheck($spherePlane['ok'] === true, 'Sphere-plane contact must solve without R2.');
$aPlane = (3 * 1000 * 10 / (4 * $eStar)) ** (1 / 3);
mechanicsClose($spherePlane['a'], $aPlane, 'sphere-plane contact patch');
mechanicsClose($spherePlane['approach'], $aPlane ** 2 / 10, 'sphere-plane approach');
$cylinder = $contact->solve($contactBase + ['kind' => 'cylinder-cylinder', 'F' => 5000, 'R1' => 20, 'R2' => 20, 'L' => 50]);
mechanicsCheck($cylinder['ok'] === true && $cylinder['a'] === null && $cylinder['approach'] === null, 'Cylinder-cylinder contact must solve with undefined approach.');
$b = sqrt(4 * 5000 * 10 / (M_PI * 50 * $eStar));
$pCylinder = 2 * 5000 / (M_PI * $b * 50);
mechanicsClose($cylinder['b'], $b, 'cylinder contact half-width');
mechanicsClose($cylinder['p0'], $pCylinder, 'cylinder pressure');
mechanicsClose($cylinder['safety'], 1000 / $pCylinder, 'cylinder safety');
$sphereBase = $contactBase + ['kind' => 'sphere-sphere', 'F' => 1000, 'R1' => 10, 'R2' => 10];
foreach ([
    ['F', 0], ['F', -1000], ['E1', 0], ['E2', -1], ['R1', 0], ['R2', -10],
    ['nu1', 0.5], ['nu1', -1], ['nu2', 0.6], ['nu2', -1.2], ['limit', 0],
] as [$field, $value]) {
    $input = $sphereBase;
    $input[$field] = $value;
    $out = $contact->solve($input);
    mechanicsCheck($out['ok'] === false && $out['error'] === $field, 'Contact failure code must be ' . $field . '.');
}
$badKind = $contact->solve(array_replace($sphereBase, ['kind' => 'cone-cone']));
mechanicsCheck($badKind['ok'] === false && $badKind['error'] === 'kind', 'Unknown contact kind must fail.');
$noLength = $contact->solve(['E1' => 210000, 'E2' => 210000, 'nu1' => 0.3, 'nu2' => 0.3, 'limit' => 1000, 'kind' => 'cylinder-cylinder', 'F' => 5000, 'R1' => 20, 'R2' => 20]);
mechanicsCheck($noLength['ok'] === false && $noLength['error'] === 'L', 'Cylinder contact without length must fail.');

foreach ([
    [new SpringSolver(), $springInput],
    [new BearingLifeSolver(), $bearingInput + ['kind' => 'ball']],
    [new ThermalStressSolver(), $steel + ['fix' => 'free']],
    [new BucklingSolver(), $bucklingInput + ['end' => 'pinned']],
    [new FatigueSolver(), $fatigueInput],
    [new BeamModeSolver(), $beamInput + ['end' => 'pinned']],
    [new WeldJointSolver(), $weldInput],
    [new KeyJointSolver(), $keyInput],
    [new IsolationSolver(), ['m' => 100, 'k' => 200, 'c' => 0, 'f' => 5, 'F' => 100]],
    [new BoltJointSolver(), $boltInput],
    [new GearSolver(), $gearInput],
    [new ContactStressSolver(), $sphereBase],
] as [$solver, $fixture]) {
    $report = $solver->analyze($fixture);
    mechanicsCheck($report['operation'] === 'solve' && $report['sql_used'] === false && $report['input_mutated'] === false && $report['result']['ok'] === true, 'Every solver analyze wrapper must return a pure successful report.');
}

// ── Runtime registration and cycle ──────────────────────────────────────────
$registry = InternalProcedureCatalog::createRegistry();
$ids = array_column($registry->descriptors(), 'id');
$procedureIds = [
    'cerebellum.section_properties',
    'cerebellum.spring_solver',
    'cerebellum.bearing_life',
    'cerebellum.thermal_stress',
    'cerebellum.buckling_solver',
    'cerebellum.fatigue_solver',
    'cerebellum.beam_mode',
    'cerebellum.weld_joint',
    'cerebellum.key_joint',
    'cerebellum.isolation_solver',
    'cerebellum.bolt_joint',
    'cerebellum.gear_solver',
    'cerebellum.contact_stress',
];
foreach ($procedureIds as $procedureId) {
    mechanicsCheck(in_array($procedureId, $ids, true), 'Mechanics procedure must be registered: ' . $procedureId);
}
$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$runtime = new UnifiedMindRuntime([
    'system_id' => 'engineering-mechanics-system',
    'memoryRepository' => new MemoryRepository($pdo),
]);
$procedureFixtures = [
    'cerebellum.section_properties' => ['shape' => 'rect', 'b' => 100, 'h' => 200],
    'cerebellum.spring_solver' => $springInput,
    'cerebellum.bearing_life' => $bearingInput + ['kind' => 'ball'],
    'cerebellum.thermal_stress' => $steel + ['fix' => 'both', 'limit' => 160],
    'cerebellum.buckling_solver' => $bucklingInput + ['end' => 'pinned'],
    'cerebellum.fatigue_solver' => $fatigueInput,
    'cerebellum.beam_mode' => $beamInput + ['end' => 'pinned'],
    'cerebellum.weld_joint' => $weldInput,
    'cerebellum.key_joint' => $keyInput,
    'cerebellum.isolation_solver' => ['m' => 100, 'k' => 200, 'c' => 0, 'f' => 5, 'F' => 100],
    'cerebellum.bolt_joint' => $boltInput,
    'cerebellum.gear_solver' => $gearInput,
    'cerebellum.contact_stress' => $sphereBase,
];
$calls = [];
foreach ($procedureFixtures as $procedureId => $input) {
    $calls[] = ['procedure_id' => $procedureId, 'input' => $input];
}
$cycle = $runtime->runCycle([
    'goal' => ['question' => 'Run engineering mechanics solver procedures through one runtime'],
    'procedures' => $calls,
]);
mechanicsCheck(count($cycle['procedures']) === 13, 'Runtime cycle must report all thirteen mechanics procedures.');
foreach ($cycle['procedures'] as $report) {
    mechanicsCheck($report['status'] === 'COMPLETED', 'Mechanics procedure must complete: ' . $report['procedure_id']);
    $key = match ($report['procedure_id']) {
        'cerebellum.section_properties' => 'section_properties',
        'cerebellum.spring_solver' => 'spring_solver',
        'cerebellum.bearing_life' => 'bearing_life',
        'cerebellum.thermal_stress' => 'thermal_stress',
        'cerebellum.buckling_solver' => 'buckling_solver',
        'cerebellum.fatigue_solver' => 'fatigue_solver',
        'cerebellum.beam_mode' => 'beam_mode',
        'cerebellum.weld_joint' => 'weld_joint',
        'cerebellum.key_joint' => 'key_joint',
        'cerebellum.isolation_solver' => 'isolation_solver',
        'cerebellum.bolt_joint' => 'bolt_joint',
        'cerebellum.gear_solver' => 'gear_solver',
        'cerebellum.contact_stress' => 'contact_stress',
    };
    mechanicsCheck(($report['output'][$key]['ok'] ?? false) === true, 'Runtime output must contain successful solver result for ' . $report['procedure_id']);
}
mechanicsCheck($cycle['automatic_fact_promotion'] === false && $cycle['external_action_authorized'] === false, 'Cycle must preserve non-promotion and no external action.');
mechanicsCheck($cycle['memory_commit_totals']['proposals_total'] === 0, 'Pure mechanics procedures must not fabricate memory proposals.');

echo "PASS: engineering mechanics solver capability fixtures.\n";
