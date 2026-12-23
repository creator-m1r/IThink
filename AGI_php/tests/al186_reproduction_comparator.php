<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\ReproductionComparator;

function al186ComparatorCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-186 COMPARATOR FAIL: ' . $message);
    }
}

$comparator = new ReproductionComparator();
$profile = static fn(string $id, string $algorithm, array $extra = []): array =>
    ReproductionComparator::sealProfile(array_merge([
        'comparator_id' => $id,
        'version' => '1.0.0',
        'algorithm' => $algorithm,
    ], $extra));

$exact = $profile('CMP-EXACT', 'EXACT_BYTES');
$exactMatch = $comparator->compare($exact, "alpha\0beta", "alpha\0beta");
al186ComparatorCheck($exactMatch['status'] === 'MATCH', 'exact byte comparator matches identical binary strings');
al186ComparatorCheck($exactMatch['comparison']['left_byte_length'] === 10, 'exact comparator preserves binary byte length');
al186ComparatorCheck($exactMatch['claims']['artifact_origin_authenticated'] === false, 'byte equality does not authenticate artifact origin');

$exactMismatch = $comparator->compare($exact, 'alpha', 'Alpha');
al186ComparatorCheck($exactMismatch['status'] === 'MISMATCH', 'exact byte comparator is case-sensitive');
$exactInvalid = $comparator->compare($exact, ['bytes' => 'alpha'], 'alpha');
al186ComparatorCheck($exactInvalid['status'] === 'INVALID_INPUT', 'exact byte comparator rejects non-string inputs');

$sha = $profile('CMP-SHA256', 'SHA256');
al186ComparatorCheck($comparator->compare($sha, 'same bytes', 'same bytes')['status'] === 'MATCH', 'SHA-256 comparator matches equal byte streams');
al186ComparatorCheck($comparator->compare($sha, 'left', 'right')['status'] === 'MISMATCH', 'SHA-256 comparator detects different byte streams');

$json = $profile('CMP-JSON', 'CANONICAL_JSON');
$jsonMatch = $comparator->compare($json, '{"b":2,"a":1}', '{"a":1,"b":2}');
al186ComparatorCheck($jsonMatch['status'] === 'MATCH', 'canonical JSON comparator sorts object keys');
al186ComparatorCheck(
    count(array_filter($jsonMatch['limitations'], static fn(string $item): bool => str_contains($item, 'duplicate object keys'))) === 1,
    'canonical JSON limitations explicitly disclose duplicate-key parser semantics'
);

$jsonArrayMismatch = $comparator->compare($json, '{"values":[1,2]}', '{"values":[2,1]}');
al186ComparatorCheck($jsonArrayMismatch['status'] === 'MISMATCH', 'canonical JSON comparator preserves array order');
$jsonInvalid = $comparator->compare($json, '{"a":', '{"a":1}');
al186ComparatorCheck($jsonInvalid['status'] === 'INVALID_INPUT', 'invalid JSON is not silently normalized');

$tamperedProfile = $exact;
$tamperedProfile['algorithm'] = 'SHA256';
al186ComparatorCheck(
    in_array('PROFILE_DIGEST_MISMATCH', array_column($comparator->compare($tamperedProfile, 'a', 'a')['issues'], 'code'), true),
    'profile mutation after sealing is detected'
);
$badProfile = $exact;
$badProfile['sha256'] = 'not-a-digest';
al186ComparatorCheck($comparator->compare($badProfile, 'a', 'a')['status'] === 'INVALID_PROFILE', 'malformed profile digest is rejected');
al186ComparatorCheck($exactMatch['claims']['comparator_profile_digest_verified'] === true, 'valid comparator profile digest is verified');

$numeric = $profile('CMP-NUMERIC', 'NUMERIC_TOLERANCE', [
    'unit' => 'mm',
    'tolerance' => 0.01,
    'uncertainty_model' => 'NONE',
]);
$numericMatch = $comparator->compare($numeric, ['value' => 10.001, 'unit' => 'mm'], ['value' => 10.002, 'unit' => 'mm']);
al186ComparatorCheck($numericMatch['status'] === 'MATCH', 'numeric delta inside absolute tolerance matches');
$unexpectedUncertainty = $comparator->compare(
    $numeric,
    ['value' => 1.0, 'unit' => 'mm', 'standard_uncertainty' => 0.1],
    ['value' => 1.0, 'unit' => 'mm']
);
al186ComparatorCheck($unexpectedUncertainty['status'] === 'INVALID_INPUT', 'uncertainty data cannot be silently ignored under NONE model');

$numericMismatch = $comparator->compare($numeric, ['value' => 10.0, 'unit' => 'mm'], ['value' => 10.1, 'unit' => 'mm']);
al186ComparatorCheck($numericMismatch['status'] === 'MISMATCH', 'numeric delta outside absolute tolerance mismatches');
$numericUnitMismatch = $comparator->compare($numeric, ['value' => 1.0, 'unit' => 'cm'], ['value' => 10.0, 'unit' => 'mm']);
al186ComparatorCheck($numericUnitMismatch['status'] === 'INVALID_INPUT', 'implicit unit conversion is not performed');
$negativeTolerance = $profile('CMP-BAD-TOL', 'NUMERIC_TOLERANCE', [
    'unit' => 'mm',
    'tolerance' => -1,
    'uncertainty_model' => 'NONE',
]);
al186ComparatorCheck($comparator->compare($negativeTolerance, ['value' => 1, 'unit' => 'mm'], ['value' => 1, 'unit' => 'mm'])['status'] === 'INVALID_PROFILE', 'negative tolerance is rejected');
$nonFinite = $comparator->compare($numeric, ['value' => INF, 'unit' => 'mm'], ['value' => 1, 'unit' => 'mm']);
al186ComparatorCheck($nonFinite['status'] === 'INVALID_INPUT', 'non-finite numeric values are rejected');

$uncertain = $profile('CMP-UNCERTAIN', 'NUMERIC_TOLERANCE', [
    'unit' => 'mm',
    'tolerance' => 0.1,
    'uncertainty_model' => 'INDEPENDENT_STANDARD_UNCERTAINTY',
    'coverage_factor' => 2.0,
]);
$uncertaintyMatch = $comparator->compare(
    $uncertain,
    ['value' => 1.0, 'unit' => 'mm', 'standard_uncertainty' => 0.01],
    ['value' => 1.02, 'unit' => 'mm', 'standard_uncertainty' => 0.01]
);
al186ComparatorCheck($uncertaintyMatch['status'] === 'MATCH', 'upper uncertainty bound inside tolerance matches');
$uncertaintyIndeterminate = $comparator->compare(
    $uncertain,
    ['value' => 1.0, 'unit' => 'mm', 'standard_uncertainty' => 0.03],
    ['value' => 1.08, 'unit' => 'mm', 'standard_uncertainty' => 0.03]
);
al186ComparatorCheck($uncertaintyIndeterminate['status'] === 'INDETERMINATE', 'uncertainty interval overlapping tolerance is indeterminate');
$uncertaintyMismatch = $comparator->compare(
    $uncertain,
    ['value' => 1.0, 'unit' => 'mm', 'standard_uncertainty' => 0.01],
    ['value' => 1.2, 'unit' => 'mm', 'standard_uncertainty' => 0.01]
);
al186ComparatorCheck($uncertaintyMismatch['status'] === 'MISMATCH', 'lower uncertainty bound outside tolerance mismatches');
$missingUncertainty = $comparator->compare(
    $uncertain,
    ['value' => 1.0, 'unit' => 'mm'],
    ['value' => 1.01, 'unit' => 'mm', 'standard_uncertainty' => 0.01]
);
al186ComparatorCheck($missingUncertainty['status'] === 'INVALID_INPUT', 'missing standard uncertainty is not assumed to be zero');

$correlated = $profile('CMP-CORRELATED', 'NUMERIC_TOLERANCE', [
    'unit' => 'mm',
    'tolerance' => 0.01,
    'uncertainty_model' => 'CORRELATED_STANDARD_UNCERTAINTY',
    'coverage_factor' => 2.0,
    'correlation_coefficient' => 1.0,
]);
$correlatedResult = $comparator->compare(
    $correlated,
    ['value' => 1.0, 'unit' => 'mm', 'standard_uncertainty' => 0.1],
    ['value' => 1.0, 'unit' => 'mm', 'standard_uncertainty' => 0.1]
);
al186ComparatorCheck($correlatedResult['status'] === 'MATCH', 'fully correlated equal uncertainty contributions cancel in the declared model');
al186ComparatorCheck($correlatedResult['comparison']['combined_standard_uncertainty'] === 0.0, 'correlation coefficient is applied to combined uncertainty');
$badCorrelation = $correlated;
$badCorrelation['correlation_coefficient'] = 1.5;
$badCorrelation = ReproductionComparator::sealProfile($badCorrelation);
al186ComparatorCheck($comparator->compare($badCorrelation, ['value' => 1, 'unit' => 'mm', 'standard_uncertainty' => 0], ['value' => 1, 'unit' => 'mm', 'standard_uncertainty' => 0])['status'] === 'INVALID_PROFILE', 'correlation coefficient outside [-1,1] is rejected');

$unknownModel = $profile('CMP-UNKNOWN-UNC', 'NUMERIC_TOLERANCE', [
    'unit' => 'mm',
    'tolerance' => 0.1,
    'uncertainty_model' => 'MAGIC',
]);
al186ComparatorCheck($comparator->compare($unknownModel, ['value' => 1, 'unit' => 'mm'], ['value' => 1, 'unit' => 'mm'])['status'] === 'INVALID_PROFILE', 'unknown uncertainty model is rejected');
al186ComparatorCheck($numericMatch['claims']['reproduction_established'] === false, 'comparator result alone does not establish reproduction');

echo "AL-186 reproduction comparator harness: 29 assertions authored.\n";
