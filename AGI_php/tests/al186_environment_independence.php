<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\EnvironmentIndependenceAssessor;
use IThink\AgiPhp\EnvironmentManifestBuilder;

function al186IndependenceCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-186 INDEPENDENCE FAIL: ' . $message);
    }
}

$builder = new EnvironmentManifestBuilder();
$left = $builder->capture('ENV-INDEPENDENCE-A');
$right = $builder->capture('ENV-INDEPENDENCE-B');

$observe = static function (array &$manifest, string $path, mixed $value): void {
    $parts = explode('.', $path);
    $last = array_pop($parts);
    $cursor =& $manifest;
    foreach ($parts as $part) {
        $cursor =& $cursor[$part];
    }
    $cursor[$last] = [
        'value' => $value,
        'status' => 'OBSERVED',
        'source' => 'fixture:independence-test',
        'observed_at' => '2026-12-22T12:00:00Z',
    ];
};

$observe($left, 'host.machine_id', 'machine-A');
$observe($right, 'host.machine_id', 'machine-B');
foreach (['hostname', 'hardware_uuid', 'serial_number'] as $identityField) {
    $observe($left, 'host.' . $identityField, 'left-' . $identityField);
    $observe($right, 'host.' . $identityField, 'right-' . $identityField);
}

$observe($left, 'compute.cpu_model', 'CPU-X');
$observe($right, 'compute.cpu_model', 'CPU-X');
$observe($left, 'compute.cpu_architecture', 'x86_64');
$observe($right, 'compute.cpu_architecture', 'x86_64');
$observe($left, 'compute.logical_cpu_count', 8);
$observe($right, 'compute.logical_cpu_count', 8);
$observe($left, 'compute.memory_total_bytes', 17179869184);
$observe($right, 'compute.memory_total_bytes', 17179869184);

$left['dependencies'] = [[
    'kind' => 'composer-lock',
    'status' => 'OBSERVED',
    'sha256' => hash('sha256', 'composer-lock-v1'),
]];
$right['dependencies'] = $left['dependencies'];
$left['libraries'] = [
    ['name' => 'json', 'version' => null, 'status' => 'OBSERVED'],
    ['name' => 'mbstring', 'version' => '8.3.0', 'status' => 'OBSERVED'],
];
$right['libraries'] = $left['libraries'];
$left['external_services'] = [['id' => 'service:database'], ['id' => 'service:object-store']];
$right['external_services'] = [['id' => 'service:database']];
$left['capture_tool']['source_sha256'] = hash('sha256', 'capture-tool-v1');
$right['capture_tool']['source_sha256'] = hash('sha256', 'capture-tool-v1');

$assessor = new EnvironmentIndependenceAssessor();
$assessment = $assessor->assess($left, $right, [
    'requirements' => [
        ['dimension' => 'host_identity', 'required_assessment' => 'INDEPENDENT'],
        ['dimension' => 'container_stack', 'required_assessment' => 'UNKNOWN', 'allow_unknown' => true],
    ],
]);

al186IndependenceCheck($assessment['status'] === 'AL186_INDEPENDENCE_ASSESSED', 'two valid manifests are assessed');
al186IndependenceCheck($assessment['issues'] === [], 'valid manifests produce no structural assessment issue');
al186IndependenceCheck($assessment['dimensions']['host_identity']['status'] === 'DISTINCT', 'different observed host identifiers are distinct');
al186IndependenceCheck($assessment['dimensions']['host_hardware_profile']['status'] === 'SHARED', 'matching hardware profile is reported as shared configuration');
al186IndependenceCheck(in_array($assessment['dimensions']['operating_system_stack']['status'], ['SHARED', 'PARTIALLY_KNOWN'], true), 'matching operating-system observations are reported as shared');
al186IndependenceCheck($assessment['dimensions']['runtime_stack']['status'] === 'PARTIALLY_KNOWN', 'matching runtime observations are reported as shared');
al186IndependenceCheck($assessment['dimensions']['dependency_lockfiles']['status'] === 'SHARED', 'matching lockfile digest is reported as shared dependency definition');
al186IndependenceCheck($assessment['dimensions']['loaded_libraries']['status'] === 'SHARED', 'matching library inventory is reported as shared');
al186IndependenceCheck($assessment['dimensions']['external_services']['status'] === 'PARTIALLY_SHARED', 'intersection of service dependencies is explicit');
al186IndependenceCheck($assessment['dimensions']['container_stack']['status'] === 'UNKNOWN', 'unknown container metadata remains unknown');
al186IndependenceCheck($assessment['dimensions']['resource_limits']['status'] === 'PARTIALLY_KNOWN', 'unknown resource limits prevent a complete comparison');
al186IndependenceCheck($assessment['overall_independence_score'] === null, 'no scalar independence score is fabricated');
al186IndependenceCheck($assessment['claims']['host_identity_authenticated'] === false, 'observed machine IDs are not authenticated');
al186IndependenceCheck($assessment['claims']['physical_host_independence_proven'] === false, 'distinct declarations do not prove physical host independence');
al186IndependenceCheck($assessment['claims']['reproduction_established'] === false, 'independence assessment alone does not establish reproduction');
al186IndependenceCheck(count($assessment['common_cause_edges']) >= 5, 'shared dimensions produce explicit common-cause edges');
al186IndependenceCheck($assessment['requirements']['items'][0]['status'] === 'MATCHED_UNAUTHENTICATED_OBSERVATION', 'INDEPENDENT requirement maps to distinct observed host identifiers');
al186IndependenceCheck($assessment['requirements']['items'][2]['status'] === 'EXPLICITLY_ALLOWED_UNKNOWN', 'unknown requirement is accepted only with explicit allowance');

$declaredLeft = $left;
$declaredRight = $right;
foreach (['machine_id', 'hostname', 'hardware_uuid', 'serial_number'] as $identityField) {
    $declaredLeft['host'][$identityField] = [
        'value' => 'left-' . $identityField,
        'status' => 'DECLARED',
        'source' => 'operator statement',
        'observed_at' => '2026-12-22T12:00:00Z',
    ];
    $declaredRight['host'][$identityField] = [
        'value' => 'right-' . $identityField,
        'status' => 'DECLARED',
        'source' => 'operator statement',
        'observed_at' => '2026-12-22T12:00:00Z',
    ];
}
$declaredAssessment = $assessor->assess($declaredLeft, $declaredRight);
al186IndependenceCheck($declaredAssessment['dimensions']['host_identity']['status'] === 'UNKNOWN', 'declared host identifiers are not treated as observed identity');
$sameMachine = $right;
$sameMachine['host']['machine_id'] = $left['host']['machine_id'];
$sameMachineAssessment = $assessor->assess($left, $sameMachine);
al186IndependenceCheck($sameMachineAssessment['dimensions']['host_identity']['status'] === 'PARTIALLY_SHARED', 'one matching observed host identifier flags possible shared identity even when other identifiers differ');
al186IndependenceCheck(
    count(array_filter($sameMachineAssessment['common_cause_edges'], static fn(array $edge): bool => $edge['dimension'] === 'host_identity')) === 1,
    'matching host identity produces an explicit common-cause edge'
);

al186IndependenceCheck(in_array('host.machine_id', $declaredAssessment['dimensions']['host_identity']['unobserved_paths'], true), 'declared-only path is listed as unobserved');

$changedLibraries = $right;
$changedLibraries['libraries'][1]['version'] = '8.4.0';
al186IndependenceCheck(
    $assessor->assess($left, $changedLibraries)['dimensions']['loaded_libraries']['status'] === 'DISTINCT',
    'different loaded library version is visible'
);

$changedDependencies = $right;
$changedDependencies['dependencies'][0]['sha256'] = hash('sha256', 'composer-lock-v2');
al186IndependenceCheck(
    $assessor->assess($left, $changedDependencies)['dimensions']['dependency_lockfiles']['status'] === 'DISTINCT',
    'different lockfile digest is visible'
);
$emptyServices = $right;
$emptyServices['external_services'] = [];
al186IndependenceCheck(
    $assessor->assess($left, $emptyServices)['dimensions']['external_services']['status'] === 'UNKNOWN',
    'empty service inventory is not mistaken for proof of no shared service'
);

$unknownLibraryVersion = $right;
$unknownLibraryVersion['libraries'][1]['version'] = null;
al186IndependenceCheck(
    $assessor->assess($left, $unknownLibraryVersion)['dimensions']['loaded_libraries']['status'] === 'UNKNOWN',
    'missing library version is not treated as an observed equal value'
);

$unknownCaptureDigest = $right;
$unknownCaptureDigest['capture_tool']['source_sha256'] = null;
al186IndependenceCheck(
    $assessor->assess($left, $unknownCaptureDigest)['dimensions']['capture_implementation']['status'] === 'PARTIALLY_KNOWN',
    'capture tool declaration without source digest is not treated as verified shared implementation'
);


$invalidManifest = $right;
$invalidManifest['schema_version'] = '999';
$invalidAssessment = $assessor->assess($left, $invalidManifest);
al186IndependenceCheck($invalidAssessment['status'] === 'AL186_INDEPENDENCE_ASSESSMENT_INCOMPLETE', 'invalid manifest prevents complete assessment');
al186IndependenceCheck($invalidAssessment['claims']['manifest_schemas_validated'] === false, 'invalid manifest is not marked validated');

$malformedRequirement = $assessor->assess($left, $right, ['requirements' => 'not-a-list']);
al186IndependenceCheck($malformedRequirement['requirements']['status'] === 'NOT_EVALUATED', 'malformed requirements are not interpreted as satisfied');
$noRequirements = $assessor->assess($left, $right);
al186IndependenceCheck($noRequirements['requirements']['status'] === 'NOT_EVALUATED', 'absence of declared requirements is not reported as a successful assessment');
$unknownDimensionRequirement = $assessor->assess($left, $right, [
    'requirements' => [['dimension' => 'physical_host_magic', 'required_assessment' => 'INDEPENDENT', 'allow_unknown' => true]],
]);
al186IndependenceCheck($unknownDimensionRequirement['requirements']['status'] === 'INVALID', 'unknown requirement dimension cannot be hidden by allow_unknown');

$unknownAssessmentLabel = $assessor->assess($left, $right, [
    'requirements' => [['dimension' => 'host_identity', 'required_assessment' => 'TOTALLY_INDEPENDENT']],
]);
al186IndependenceCheck($unknownAssessmentLabel['requirements']['status'] === 'INVALID', 'unknown assessment label is rejected');



echo "AL-186 environment independence harness: 33 assertions authored.\n";
