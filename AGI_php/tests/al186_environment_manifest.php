<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\EnvironmentManifestBuilder;
use IThink\AgiPhp\EnvironmentManifestValidator;

function al186ManifestCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-186 FAIL: ' . $message);
    }
}

$builder = new EnvironmentManifestBuilder();
$manifest = $builder->capture(
    'ENV-AL186-TEST-001',
    ['PATH', 'AL186_TEST_SECRET_TOKEN', 'AL186_MISSING_VARIABLE'],
    [['kind' => 'test-fixture', 'id' => 'FIXTURE-AL186-001']]
);
$validator = new EnvironmentManifestValidator();
$validation = $validator->validate($manifest);

al186ManifestCheck($validation['status'] === 'AL186_ENVIRONMENT_MANIFEST_VALID', 'builder output satisfies the manifest schema');
al186ManifestCheck($manifest['schema_id'] === 'ithink.environment-manifest', 'manifest has the IThink schema identifier');
al186ManifestCheck($manifest['capture_method'] === 'MIXED', 'automated observations and explicit unknowns are distinguished');
al186ManifestCheck($manifest['host']['machine_id']['status'] === 'UNKNOWN', 'machine identity is not collected by the portable default adapter');
al186ManifestCheck($manifest['host']['hostname']['status'] === 'UNKNOWN', 'hostname remains unknown by default for privacy and identity ambiguity');

al186ManifestCheck($manifest['runtime']['interpreter_version']['status'] === 'OBSERVED', 'PHP interpreter version is captured as observed');
al186ManifestCheck($manifest['compute']['gpu']['status'] === 'UNKNOWN', 'unsupported GPU inventory remains unknown');
al186ManifestCheck($manifest['container']['image_digest']['status'] === 'UNKNOWN', 'container digest is not guessed');
al186ManifestCheck($manifest['environment_variables'][1]['status'] === 'REDACTED', 'secret-like environment variable is never read');
al186ManifestCheck(!array_key_exists('value', $manifest['environment_variables'][1]), 'redacted environment variable has no plaintext value');
al186ManifestCheck($manifest['environment_variables'][2]['status'] === 'OMITTED', 'missing allowlisted variable is represented explicitly');
al186ManifestCheck($manifest['evidence_refs'][0]['id'] === 'FIXTURE-AL186-001', 'evidence references are preserved');

$invalidStatus = $manifest;
$invalidStatus['host']['architecture']['status'] = 'GUESSED';
$invalidResult = $validator->validate($invalidStatus);
al186ManifestCheck($invalidResult['status'] === 'AL186_ENVIRONMENT_MANIFEST_INVALID', 'unknown observation status is rejected');

$missingSource = $manifest;
unset($missingSource['runtime']['interpreter_version']['source']);
$missingSourceResult = $validator->validate($missingSource);
al186ManifestCheck(
    in_array('OBSERVATION_SOURCE_MISSING', array_column($missingSourceResult['issues'], 'code'), true),
    'observed values require a source'
);

$declaredIsNotObserved = $manifest;
$declaredIsNotObserved['compute']['cpu_model']['status'] = 'DECLARED';
$declaredIsNotObserved['compute']['cpu_model']['source'] = 'operator declaration';
$declaredIsNotObserved['compute']['cpu_model']['observed_at'] = gmdate(DATE_RFC3339);
$declaredResult = $validator->validate($declaredIsNotObserved);
al186ManifestCheck($declaredResult['status'] === 'AL186_ENVIRONMENT_MANIFEST_VALID', 'declared values remain valid but retain their weaker provenance status');

$secretLeak = $manifest;
$secretLeak['environment_variables'][] = [
    'name' => 'SERVICE_API_KEY',
    'status' => 'OBSERVED',
    'value' => 'must-not-be-recorded',
];
$secretResult = $validator->validate($secretLeak);
al186ManifestCheck(
    in_array('SENSITIVE_ENVIRONMENT_VARIABLE_FORBIDDEN', array_column($secretResult['issues'], 'code'), true),
    'secret-like environment variable names are rejected'
);

$badTimestamp = $manifest;
$badTimestamp['captured_at'] = 'not-a-timestamp';
$timestampResult = $validator->validate($badTimestamp);
al186ManifestCheck($timestampResult['status'] === 'AL186_ENVIRONMENT_MANIFEST_INVALID', 'invalid capture timestamp is rejected');

$unknownIsNotNull = $manifest;
$unknownIsNotNull['compute']['gpu'] = ['status' => 'UNKNOWN', 'value' => null, 'reason' => 'No adapter'];
$unknownResult = $validator->validate($unknownIsNotNull);
al186ManifestCheck($unknownResult['status'] === 'AL186_ENVIRONMENT_MANIFEST_VALID', 'UNKNOWN is a valid explicit epistemic state');

$unknownWithValue = $manifest;
$unknownWithValue['compute']['gpu'] = ['status' => 'UNKNOWN', 'value' => 'NVIDIA RTX', 'reason' => 'Contradictory fixture'];
$unknownWithValueResult = $validator->validate($unknownWithValue);
al186ManifestCheck(
    in_array('NON_OBSERVED_VALUE_MUST_BE_NULL', array_column($unknownWithValueResult['issues'], 'code'), true),
    'UNKNOWN cannot carry a guessed value'
);

try {
    $builder->capture('   ');
    al186ManifestCheck(false, 'empty environment ID must throw');
} catch (InvalidArgumentException) {
    al186ManifestCheck(true, 'empty environment ID is rejected');
}

echo "AL-186 environment manifest harness: 21 assertions authored.\n";
