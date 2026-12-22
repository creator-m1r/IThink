<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\AcceptanceCriteriaEvaluator;
use IThink\AgiPhp\ReplayPlanValidator;
use IThink\AgiPhp\ReproductionComparator;

function al186AcceptanceCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-186 ACCEPTANCE FAIL: ' . $message);
    }
}

/** @return array<string,mixed> */
function al186AcceptanceFixture(
    string $operator,
    mixed $threshold,
    array $originalMeasurement,
    array $replayMeasurement,
    string $model = 'NONE',
    array $profileOverrides = []
): array {
    $profile = ReproductionComparator::sealProfile(array_merge([
        'comparator_id' => 'CMP-ACCEPT',
        'version' => '1.0.0',
        'algorithm' => 'NUMERIC_TOLERANCE',
        'unit' => 'm',
        'tolerance' => in_array($operator, ['ABS_DIFF_LTE', 'REL_DIFF_LTE'], true) ? $threshold : 0,
        'uncertainty_model' => $model,
    ], $profileOverrides));

    $originalBytes = json_encode(['measurement' => $originalMeasurement], JSON_THROW_ON_ERROR);
    $replayBytes = json_encode(['measurement' => $replayMeasurement], JSON_THROW_ON_ERROR);
    $originalId = 'ART-ORIGINAL-MEASUREMENT';
    $replayId = 'ART-REPLAY-MEASUREMENT';

    $record = static function (string $id, string $bytes): array {
        return ['outputs' => [[
            'artifact_id' => $id,
            'sha256' => hash('sha256', $bytes),
            'byte_length' => strlen($bytes),
            'role' => 'MEASUREMENT_DATA',
        ]]];
    };

    return [
        'plan' => ReplayPlanValidator::seal([
            'schema_id' => 'ithink.replay-plan',
            'schema_version' => '1.1.0',
            'acceptance_criteria' => [[
                'criterion_id' => 'AC-TEST-001',
                'metric' => 'measured_engineering_value',
                'operator' => $operator,
                'threshold' => $threshold,
                'unit' => 'm',
                'rationale' => 'Test criterion sealed before evaluation.',
                'comparator_id' => 'CMP-ACCEPT',
                'comparator_version' => '1.0.0',
                'comparator_sha256' => $profile['sha256'],
                'uncertainty_model' => $model,
                'measurement_binding' => [
                    'original' => ['artifact_id' => $originalId, 'json_pointer' => '/measurement'],
                    'replay' => ['artifact_id' => $replayId, 'json_pointer' => '/measurement'],
                ],
            ]],
            'comparator_profiles' => [$profile],
        ]),
        'original' => $record($originalId, $originalBytes),
        'replay' => $record($replayId, $replayBytes),
        'bytes' => [
            $originalId => $originalBytes,
            $replayId => $replayBytes,
        ],
    ];
}

function al186AcceptanceReseal(array &$fixture): void
{
    $fixture['plan'] = ReplayPlanValidator::seal(array_diff_key($fixture['plan'], ['plan_sha256' => true]));
}

$evaluator = new AcceptanceCriteriaEvaluator();
$baseOriginal = ['value' => 0.0002, 'unit' => 'm'];
$baseReplay = ['value' => 0.0002, 'unit' => 'm'];

$pass = al186AcceptanceFixture('LTE', 0.001, $baseOriginal, $baseReplay);
$passReport = $evaluator->evaluate($pass['plan'], $pass['original'], $pass['replay'], $pass['bytes']);
al186AcceptanceCheck($passReport['status'] === 'ALL_PASSED', 'all passing criteria produce ALL_PASSED');
al186AcceptanceCheck($passReport['passed_count'] === 1, 'passing criterion count is exact');
al186AcceptanceCheck($passReport['results'][0]['status'] === 'PASS', 'LTE threshold accepts a value below the limit');
al186AcceptanceCheck($passReport['results'][0]['details']['replay']['source']['sha256'] === hash('sha256', $pass['bytes']['ART-REPLAY-MEASUREMENT']), 'report pins the replay measurement to exact artifact bytes');
al186AcceptanceCheck($passReport['claims']['measurements_extracted_from_verified_output_bytes'] === true, 'positive evaluation records artifact-bound extraction');
al186AcceptanceCheck($passReport['claims']['scientific_validity_verified'] === false, 'passing criteria never claims scientific validity');
$badPlanDigest = $pass;
$badPlanDigest['plan']['plan_sha256'] = str_repeat('f', 64);
al186AcceptanceCheck($evaluator->evaluate($badPlanDigest['plan'], $badPlanDigest['original'], $badPlanDigest['replay'], $badPlanDigest['bytes'])['status'] === 'NOT_EVALUATED', 'mutated or missing ReplayPlan digest prevents threshold evaluation');

$sameMeasurementArtifact = $pass;
$sameMeasurementArtifact['plan']['acceptance_criteria'][0]['measurement_binding']['replay']['artifact_id'] = 'ART-ORIGINAL-MEASUREMENT';
al186AcceptanceReseal($sameMeasurementArtifact);
al186AcceptanceCheck($evaluator->evaluate($sameMeasurementArtifact['plan'], $sameMeasurementArtifact['original'], $sameMeasurementArtifact['replay'], $sameMeasurementArtifact['bytes'])['status'] === 'NOT_EVALUATED', 'evaluator rejects one artifact instance reused for both runs');


$fail = al186AcceptanceFixture('LTE', 0.001, $baseOriginal, ['value' => 0.002, 'unit' => 'm']);
$failReport = $evaluator->evaluate($fail['plan'], $fail['original'], $fail['replay'], $fail['bytes']);
al186AcceptanceCheck($failReport['status'] === 'HAS_FAILURES', 'one failed criterion produces HAS_FAILURES');
al186AcceptanceCheck($failReport['failed_count'] === 1, 'failed criterion count is exact');
al186AcceptanceCheck($failReport['results'][0]['status'] === 'FAIL', 'LTE threshold rejects a value above the limit');

$uncertain = al186AcceptanceFixture(
    'LTE',
    1.0,
    ['value' => 0.8, 'unit' => 'm', 'standard_uncertainty' => 0.1],
    ['value' => 1.0, 'unit' => 'm', 'standard_uncertainty' => 0.2],
    'INDEPENDENT_STANDARD_UNCERTAINTY',
    ['coverage_factor' => 2.0, 'tolerance' => 0.0]
);
$uncertainReport = $evaluator->evaluate($uncertain['plan'], $uncertain['original'], $uncertain['replay'], $uncertain['bytes']);
al186AcceptanceCheck($uncertainReport['status'] === 'INDETERMINATE', 'uncertainty interval crossing the threshold is indeterminate');
al186AcceptanceCheck($uncertainReport['results'][0]['status'] === 'INDETERMINATE', 'indeterminate result is preserved per criterion');
al186AcceptanceCheck($uncertainReport['results'][0]['details']['uncertainty']['coverage_factor'] === 2.0, 'coverage factor is retained in provenance');

$gte = al186AcceptanceFixture('GTE', 2.0, ['value' => 2.1, 'unit' => 'm'], ['value' => 2.2, 'unit' => 'm']);
$gteReport = $evaluator->evaluate($gte['plan'], $gte['original'], $gte['replay'], $gte['bytes']);
al186AcceptanceCheck($gteReport['results'][0]['status'] === 'PASS', 'GTE accepts a value above the minimum');

$absolute = al186AcceptanceFixture('ABS_DIFF_LTE', 0.2, ['value' => 10.0, 'unit' => 'm'], ['value' => 10.1, 'unit' => 'm']);
$absoluteReport = $evaluator->evaluate($absolute['plan'], $absolute['original'], $absolute['replay'], $absolute['bytes']);
al186AcceptanceCheck($absoluteReport['results'][0]['status'] === 'PASS', 'absolute difference is compared with the preregistered limit');
al186AcceptanceCheck($absoluteReport['results'][0]['details']['decision']['absolute_difference_interval'][0] <= $absoluteReport['results'][0]['details']['decision']['absolute_difference_interval'][1], 'absolute difference interval bounds are ordered');
al186AcceptanceCheck($absoluteReport['results'][0]['details']['decision']['absolute_difference_interval'][1] < 0.2, 'absolute difference upper bound remains within the declared threshold');

$relative = al186AcceptanceFixture('REL_DIFF_LTE', 0.1, ['value' => 10.0, 'unit' => 'm'], ['value' => 10.5, 'unit' => 'm']);
$relativeReport = $evaluator->evaluate($relative['plan'], $relative['original'], $relative['replay'], $relative['bytes']);
al186AcceptanceCheck($relativeReport['results'][0]['status'] === 'PASS', 'relative difference is evaluated against the original measurement');
$zeroDenominator = al186AcceptanceFixture('REL_DIFF_LTE', 0.1, ['value' => 0.0, 'unit' => 'm'], ['value' => 0.1, 'unit' => 'm']);
$zeroDenominatorReport = $evaluator->evaluate($zeroDenominator['plan'], $zeroDenominator['original'], $zeroDenominator['replay'], $zeroDenominator['bytes']);
al186AcceptanceCheck($zeroDenominatorReport['results'][0]['status'] === 'INDETERMINATE', 'relative difference is indeterminate when the original denominator is zero');

$equal = al186AcceptanceFixture('EQ', 2.0, ['value' => 2.0, 'unit' => 'm'], ['value' => 2.0, 'unit' => 'm']);
al186AcceptanceCheck($evaluator->evaluate($equal['plan'], $equal['original'], $equal['replay'], $equal['bytes'])['status'] === 'ALL_PASSED', 'EQ supports exact numeric equality');
$notEqual = al186AcceptanceFixture('NEQ', 2.0, ['value' => 2.0, 'unit' => 'm'], ['value' => 3.0, 'unit' => 'm']);
al186AcceptanceCheck($evaluator->evaluate($notEqual['plan'], $notEqual['original'], $notEqual['replay'], $notEqual['bytes'])['status'] === 'ALL_PASSED', 'NEQ supports exact numeric inequality');
$inSet = al186AcceptanceFixture('IN_SET', [1, 3], ['value' => 1.0, 'unit' => 'm'], ['value' => 3.0, 'unit' => 'm']);
al186AcceptanceCheck($evaluator->evaluate($inSet['plan'], $inSet['original'], $inSet['replay'], $inSet['bytes'])['status'] === 'ALL_PASSED', 'IN_SET accepts an explicitly listed numeric value');

$unitMismatch = al186AcceptanceFixture('LTE', 1.0, $baseOriginal, ['value' => 0.5, 'unit' => 'cm']);
al186AcceptanceCheck($evaluator->evaluate($unitMismatch['plan'], $unitMismatch['original'], $unitMismatch['replay'], $unitMismatch['bytes'])['status'] === 'NOT_EVALUATED', 'unit mismatch is not silently converted');
$missingArtifact = $pass;
unset($missingArtifact['bytes']['ART-REPLAY-MEASUREMENT']);
al186AcceptanceCheck($evaluator->evaluate($missingArtifact['plan'], $missingArtifact['original'], $missingArtifact['replay'], $missingArtifact['bytes'])['status'] === 'NOT_EVALUATED', 'missing artifact bytes prevent evaluation');
$tampered = $pass;
$tampered['bytes']['ART-REPLAY-MEASUREMENT'] .= 'tamper';
al186AcceptanceCheck($evaluator->evaluate($tampered['plan'], $tampered['original'], $tampered['replay'], $tampered['bytes'])['status'] === 'NOT_EVALUATED', 'artifact digest mismatch prevents evaluation');
$invalidJson = $pass;
$invalidJson['bytes']['ART-REPLAY-MEASUREMENT'] = '{invalid';
$invalidJson['replay']['outputs'][0]['sha256'] = hash('sha256', '{invalid');
$invalidJson['replay']['outputs'][0]['byte_length'] = strlen('{invalid');
al186AcceptanceCheck($evaluator->evaluate($invalidJson['plan'], $invalidJson['original'], $invalidJson['replay'], $invalidJson['bytes'])['status'] === 'NOT_EVALUATED', 'invalid JSON artifact is rejected');
$missingPointer = $pass;
$missingPointer['plan']['acceptance_criteria'][0]['measurement_binding']['replay']['json_pointer'] = '/missing';
al186AcceptanceReseal($missingPointer);
al186AcceptanceCheck($evaluator->evaluate($missingPointer['plan'], $missingPointer['original'], $missingPointer['replay'], $missingPointer['bytes'])['status'] === 'NOT_EVALUATED', 'unresolved JSON Pointer remains unevaluated');
$missingUncertainty = al186AcceptanceFixture(
    'LTE',
    1.0,
    ['value' => 0.8, 'unit' => 'm'],
    ['value' => 0.9, 'unit' => 'm', 'standard_uncertainty' => 0.1],
    'INDEPENDENT_STANDARD_UNCERTAINTY',
    ['coverage_factor' => 2.0, 'tolerance' => 1.0]
);
al186AcceptanceCheck($evaluator->evaluate($missingUncertainty['plan'], $missingUncertainty['original'], $missingUncertainty['replay'], $missingUncertainty['bytes'])['status'] === 'NOT_EVALUATED', 'uncertainty model requires uncertainty values for both runs');
$badProfileDigest = $pass;
$badProfileDigest['plan']['comparator_profiles'][0]['sha256'] = str_repeat('f', 64);
al186AcceptanceReseal($badProfileDigest);
al186AcceptanceCheck($evaluator->evaluate($badProfileDigest['plan'], $badProfileDigest['original'], $badProfileDigest['replay'], $badProfileDigest['bytes'])['status'] === 'NOT_EVALUATED', 'comparator profile digest is independently verified');
$badBinding = $pass;
unset($badBinding['plan']['acceptance_criteria'][0]['measurement_binding']);
al186AcceptanceReseal($badBinding);
al186AcceptanceCheck($evaluator->evaluate($badBinding['plan'], $badBinding['original'], $badBinding['replay'], $badBinding['bytes'])['status'] === 'NOT_EVALUATED', 'missing binding never falls back to caller-supplied values');
$missingOutputReference = $pass;
$missingOutputReference['replay']['outputs'] = [];
al186AcceptanceCheck($evaluator->evaluate($missingOutputReference['plan'], $missingOutputReference['original'], $missingOutputReference['replay'], $missingOutputReference['bytes'])['status'] === 'NOT_EVALUATED', 'measurement artifact must be declared in that run output record');
$badThresholdPin = $absolute;
$badThresholdPin['plan']['acceptance_criteria'][0]['threshold'] = 0.3;
al186AcceptanceReseal($badThresholdPin);
al186AcceptanceCheck($evaluator->evaluate($badThresholdPin['plan'], $badThresholdPin['original'], $badThresholdPin['replay'], $badThresholdPin['bytes'])['status'] === 'NOT_EVALUATED', 'numeric threshold must match the pinned comparator profile');
$uncertaintyContradiction = al186AcceptanceFixture('LTE', 1.0, $baseOriginal, $baseReplay);
$uncertaintyContradiction['bytes']['ART-REPLAY-MEASUREMENT'] = str_replace('0.0002', '0.0002', $uncertaintyContradiction['bytes']['ART-REPLAY-MEASUREMENT']);
$uncertaintyContradiction['plan']['acceptance_criteria'][0]['uncertainty_model'] = 'INDEPENDENT_STANDARD_UNCERTAINTY';
al186AcceptanceReseal($uncertaintyContradiction);
al186AcceptanceCheck($evaluator->evaluate($uncertaintyContradiction['plan'], $uncertaintyContradiction['original'], $uncertaintyContradiction['replay'], $uncertaintyContradiction['bytes'])['status'] === 'NOT_EVALUATED', 'criterion uncertainty model must match the comparator profile');

$emptyPlan = ReplayPlanValidator::seal([
    'schema_id' => 'ithink.replay-plan',
    'schema_version' => '1.1.0',
    'acceptance_criteria' => [],
    'comparator_profiles' => [],
]);
$empty = $evaluator->evaluate($emptyPlan, [], [], []);
al186AcceptanceCheck($empty['status'] === 'NOT_EVALUATED', 'empty criteria set cannot pass vacuously');
$multi = $pass;
$failedCriterion = $pass['plan']['acceptance_criteria'][0];
$failedCriterion['criterion_id'] = 'AC-TEST-FAIL';
$failedCriterion['threshold'] = 0.0001;
$multi['plan']['acceptance_criteria'][] = $failedCriterion;
al186AcceptanceReseal($multi);
$multiReport = $evaluator->evaluate($multi['plan'], $multi['original'], $multi['replay'], $multi['bytes']);
al186AcceptanceCheck($multiReport['status'] === 'HAS_FAILURES', 'aggregate result fails if any declared criterion fails');
al186AcceptanceCheck($multiReport['passed_count'] === 1 && $multiReport['failed_count'] === 1, 'aggregate counts preserve mixed criterion outcomes');

$multiWithUncertainty = $multi;
$uncertainCriterion = $uncertain['plan']['acceptance_criteria'][0];
$uncertainCriterion['criterion_id'] = 'AC-TEST-UNCERTAIN';
$uncertainCriterion['comparator_id'] = 'CMP-ACCEPT-UNCERTAIN';
$uncertainCriterion['measurement_binding']['original']['artifact_id'] = 'ART-ORIGINAL-UNCERTAIN';
$uncertainCriterion['measurement_binding']['replay']['artifact_id'] = 'ART-REPLAY-UNCERTAIN';
$uncertainProfile = $uncertain['plan']['comparator_profiles'][0];
$uncertainProfile['comparator_id'] = 'CMP-ACCEPT-UNCERTAIN';
$uncertainProfile = ReproductionComparator::sealProfile(array_diff_key($uncertainProfile, ['sha256' => true]));
$uncertainCriterion['comparator_sha256'] = $uncertainProfile['sha256'];
$multiWithUncertainty['plan']['acceptance_criteria'][] = $uncertainCriterion;
$multiWithUncertainty['plan']['comparator_profiles'][] = $uncertainProfile;
$uncertainOriginalOutput = $uncertain['original']['outputs'][0];
$uncertainOriginalOutput['artifact_id'] = 'ART-ORIGINAL-UNCERTAIN';
$uncertainReplayOutput = $uncertain['replay']['outputs'][0];
$uncertainReplayOutput['artifact_id'] = 'ART-REPLAY-UNCERTAIN';
$multiWithUncertainty['original']['outputs'][] = $uncertainOriginalOutput;
$multiWithUncertainty['replay']['outputs'][] = $uncertainReplayOutput;
$multiWithUncertainty['bytes']['ART-ORIGINAL-UNCERTAIN'] = $uncertain['bytes']['ART-ORIGINAL-MEASUREMENT'];
$multiWithUncertainty['bytes']['ART-REPLAY-UNCERTAIN'] = $uncertain['bytes']['ART-REPLAY-MEASUREMENT'];
al186AcceptanceReseal($multiWithUncertainty);
$multiWithUncertaintyReport = $evaluator->evaluate($multiWithUncertainty['plan'], $multiWithUncertainty['original'], $multiWithUncertainty['replay'], $multiWithUncertainty['bytes']);
al186AcceptanceCheck($multiWithUncertaintyReport['status'] === 'INDETERMINATE', 'aggregate does not hide an indeterminate criterion behind a separate failure');
al186AcceptanceCheck($multiWithUncertaintyReport['indeterminate_count'] === 1, 'mixed aggregate preserves indeterminate count');

echo "AL-186 acceptance criteria harness: 39 assertions authored.\n";
