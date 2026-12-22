<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\AlgorithmBackedScientificClaimAssessmentProvider;
use IThink\AgiPhp\ScientificAssessmentAdapterRegistry;
use IThink\AgiPhp\ScientificAssessmentAlgorithmAdapter;

function al262Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-262 TEST FAIL: ' . $message);
    }
}

final class AL262FixtureAdapter implements ScientificAssessmentAlgorithmAdapter
{
    public string $id = 'AL053_MEASUREMENT_ADAPTER';
    public string $version = '2.1.0';
    public array $required = ['measurement_bundle'];
    public array $result = [
        'status' => 'PASS',
        'findings' => ['Measurement assessment delegated.'],
        'evidence_refs' => ['E-1@1'],
        'assumptions' => ['Calibration certificate resolves.'],
        'limitations' => [],
    ];
    public bool $throw = false;

    public function algorithmId(): string { return $this->id; }
    public function algorithmVersion(): string { return $this->version; }
    public function requiredContextKeys(): array { return $this->required; }
    public function assess(array $claim, array $context): array
    {
        if ($this->throw) {
            throw new LogicException('fixture failure');
        }
        return $this->result;
    }
}

$adapter = new AL262FixtureAdapter();
$registry = new ScientificAssessmentAdapterRegistry([
    'measurement_validity_and_uncertainty' => $adapter,
]);
$provider = new AlgorithmBackedScientificClaimAssessmentProvider($registry);

al262Check($registry->resolve('measurement_validity_and_uncertainty') === $adapter, 'registered adapter resolves by exact dimension');
al262Check($registry->resolve('causal_identification') === null, 'unregistered dimension remains unbound');
al262Check(count($registry->missingDimensions()) === 9, 'missing dimension list is explicit');
al262Check($registry->manifest()['measurement_validity_and_uncertainty']['algorithm_id'] === 'AL053_MEASUREMENT_ADAPTER', 'manifest pins algorithm identity');
al262Check($registry->manifest()['measurement_validity_and_uncertainty']['algorithm_version'] === '2.1.0', 'manifest pins algorithm version');
al262Check($provider->assessDimension('causal_identification', [], [])['status'] === 'INDETERMINATE', 'missing adapter never fabricates a result');
al262Check($provider->assessDimension('measurement_validity_and_uncertainty', [], [])['status'] === 'INDETERMINATE', 'missing required input fails closed');

$context = ['measurement_bundle' => ['id' => 'M-1']];
$result = $provider->assessDimension('measurement_validity_and_uncertainty', [], $context);
al262Check($result['status'] === 'PASS', 'valid delegated status is preserved');
al262Check($result['provider_id'] === 'AL053_MEASUREMENT_ADAPTER', 'provider identity comes from registered adapter');
al262Check($result['provider_version'] === '2.1.0', 'provider version comes from registered adapter');
al262Check($result['evidence_refs'] === ['E-1@1'], 'evidence references are preserved exactly');
al262Check($result['findings'] === ['Measurement assessment delegated.'], 'findings are preserved exactly');
al262Check($result['assumptions'] === ['Calibration certificate resolves.'], 'assumptions are preserved exactly');
al262Check($result['limitations'] === [], 'limitations are preserved exactly');

$adapter->result['status'] = 'FAIL';
al262Check($provider->assessDimension('measurement_validity_and_uncertainty', [], $context)['status'] === 'FAIL', 'negative result is not suppressed');
$adapter->result['status'] = 'UNSUPPORTED';
al262Check($provider->assessDimension('measurement_validity_and_uncertainty', [], $context)['status'] === 'INDETERMINATE', 'unknown status is rejected');

$adapter->result = [
    'status' => 'PASS',
    'findings' => [],
    'evidence_refs' => [],
    'assumptions' => [],
    'limitations' => [],
    'provider_id' => 'SPOOFED',
];
al262Check($provider->assessDimension('measurement_validity_and_uncertainty', [], $context)['status'] === 'INDETERMINATE', 'spoofed adapter identity is rejected');


$adapter->result = [
    'status' => 'PASS',
    'findings' => [],
    'evidence_refs' => [],
    'assumptions' => [],
    'limitations' => [],
    'provider_id' => null,
];
al262Check($provider->assessDimension('measurement_validity_and_uncertainty', [], $context)['status'] === 'INDETERMINATE', 'null provider identity field is rejected');

$adapter->result = [
    'status' => 'PASS',
    'findings' => [],
    'evidence_refs' => 'E-1@1',
    'assumptions' => [],
    'limitations' => [],
];
al262Check($provider->assessDimension('measurement_validity_and_uncertainty', [], $context)['status'] === 'INDETERMINATE', 'malformed evidence references are rejected');

$adapter->throw = true;
al262Check($provider->assessDimension('measurement_validity_and_uncertainty', [], $context)['status'] === 'INDETERMINATE', 'adapter exception becomes indeterminate');
$adapter->throw = false;

$rejected = false;
try {
    new ScientificAssessmentAdapterRegistry(['unknown_dimension' => $adapter]);
} catch (InvalidArgumentException) {
    $rejected = true;
}
al262Check($rejected, 'unknown dimension binding is rejected');

$rejected = false;
try {
    new ScientificAssessmentAdapterRegistry(['measurement_validity_and_uncertainty' => new stdClass()]);
} catch (InvalidArgumentException) {
    $rejected = true;
}
al262Check($rejected, 'adapter must implement explicit interface');

$adapter->id = '';
$rejected = false;
try {
    new ScientificAssessmentAdapterRegistry(['measurement_validity_and_uncertainty' => $adapter]);
} catch (InvalidArgumentException) {
    $rejected = true;
}
al262Check($rejected, 'empty algorithm identity is rejected');

$adapter->id = 'AL053_MEASUREMENT_ADAPTER';
$adapter->version = '';
$rejected = false;
try {
    new ScientificAssessmentAdapterRegistry(['measurement_validity_and_uncertainty' => $adapter]);
} catch (InvalidArgumentException) {
    $rejected = true;
}
al262Check($rejected, 'empty algorithm version is rejected');

echo "AL-262 adapter registry harness: 22 assertions authored; NOT RUN.\n";
