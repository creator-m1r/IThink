<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\AL231CompetingHypothesisAssessmentAdapter;
use IThink\AgiPhp\AlgorithmBackedScientificClaimAssessmentProvider;
use IThink\AgiPhp\ScientificAssessmentAdapterRegistry;

function al263Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-263 TEST FAIL: ' . $message);
    }
}

$claim = [
    'claim_id' => 'CLAIM-A',
    'version' => '3',
    'statement' => 'The defined intervention changes the measured outcome within the declared scope.',
    'claim_type' => 'CAUSAL',
    'scope' => ['population' => 'P-1', 'setting' => 'S-1'],
    'operational_definitions' => ['intervention' => 'I-1', 'outcome' => 'O-1'],
    'predictions' => ['PRED-1'],
    'falsifiers' => ['FALS-1'],
];
$alternative = [
    'id' => 'CLAIM-B',
    'version' => '1',
    'statement' => 'The observed change is explained by a concurrent environmental factor.',
    'scope' => $claim['scope'],
    'predictions' => ['PRED-B'],
    'falsifiers' => ['FALS-B'],
];
$bundle = [
    'evidence_items' => [[
        'evidence_id' => 'EVID-1',
        'version' => '7',
        'evidence_kind' => 'MEASUREMENT',
        'provenance_ref' => 'PROV-1',
        'source_independence_group' => 'STUDY-1',
        'evidence_status' => 'VERIFIED',
    ]],
];
$input = [
    'focal_claim_hypothesis_id' => 'CLAIM-A',
    'hypotheses' => [[
        'id' => 'CLAIM-A',
        'version' => '3',
        'statement' => $claim['statement'],
        'scope' => $claim['scope'],
        'predictions' => $claim['predictions'],
        'falsifiers' => $claim['falsifiers'],
    ], $alternative],
    'evidence' => [[
        'evidence_ref' => 'EVID-1@7',
        'description' => 'Pre-registered outcome measurement from study one.',
        'observation_state' => 'OBSERVED',
    ]],
    'relations' => [
        [
            'id' => 'REL-1', 'hypothesis_id' => 'CLAIM-A', 'evidence_ref' => 'EVID-1@7',
            'relation' => 'CONSISTENT', 'diagnosticity' => 'MEDIUM',
            'rationale' => 'The measured direction matches the preregistered prediction.',
            'coder_id' => 'REVIEWER-1',
        ],
        [
            'id' => 'REL-2', 'hypothesis_id' => 'CLAIM-B', 'evidence_ref' => 'EVID-1@7',
            'relation' => 'INCONSISTENT', 'diagnosticity' => 'LOW',
            'rationale' => 'The observation does not match the alternative prediction.',
            'coder_id' => 'REVIEWER-1',
        ],
    ],
];
$adapter = new AL231CompetingHypothesisAssessmentAdapter();
$context = ['al231_input' => $input, 'evidence_bundle' => $bundle];
$result = $adapter->assess($claim, $context);

al263Check($adapter->algorithmId() === 'AL-AR04-231', 'adapter pins existing AL-231 identity');
al263Check($adapter->algorithmVersion() === '1.0.0', 'adapter pins AL-231 version');
al263Check($adapter->requiredContextKeys() === ['al231_input', 'evidence_bundle'], 'adapter declares exact required inputs');
al263Check($result['status'] === 'CONCERN', 'complete coded matrix is never reported as scientific PASS');
al263Check($result['evidence_refs'] === ['EVID-1@7'], 'evidence version reference is preserved exactly');
al263Check(($result['matrix_report']['analysis_contract'] ?? null) === 'AL-AR04-231', 'complete immutable AL-231 report is exposed for persistence');
al263Check(($result['matrix_report']['decision'] ?? null) === 'NO_HYPOTHESIS_SELECTED', 'persistable report preserves no-winner decision');
al263Check(count($result['findings']) >= 9, 'result exposes matrix status, counts and non-selection');
al263Check(in_array('No hypothesis selected; no ranking or probability generated.', $result['findings'], true), 'adapter preserves no-winner boundary');
al263Check(str_contains(implode(' ', $result['limitations']), 'complete matrix as confirmation'), 'adapter states that completeness is not confirmation');

$incomplete = $input;
array_pop($incomplete['relations']);
$incompleteResult = $adapter->assess($claim, ['al231_input' => $incomplete, 'evidence_bundle' => $bundle]);
al263Check($incompleteResult['status'] === 'INDETERMINATE', 'missing hypothesis-evidence cell remains indeterminate');

$disagreement = $input;
$disagreement['relations'][] = [
    'id' => 'REL-3', 'hypothesis_id' => 'CLAIM-A', 'evidence_ref' => 'EVID-1@7',
    'relation' => 'INCONSISTENT', 'diagnosticity' => 'LOW',
    'rationale' => 'Independent coder disagrees.',
    'coder_id' => 'REVIEWER-2',
];
$disagreementResult = $adapter->assess($claim, ['al231_input' => $disagreement, 'evidence_bundle' => $bundle]);
al263Check($disagreementResult['status'] === 'INDETERMINATE', 'coder disagreement remains indeterminate');

$unknownRef = $input;
$unknownRef['relations'][0]['evidence_ref'] = 'EVID-1@6';
$rejected = false;
try {
    $adapter->assess($claim, ['al231_input' => $unknownRef, 'evidence_bundle' => $bundle]);
} catch (InvalidArgumentException) {
    $rejected = true;
}
al263Check($rejected, 'relation cannot reference an unregistered evidence version');

$focalMismatch = $claim;
$focalMismatch['statement'] = 'Changed statement';
$rejected = false;
try {
    $adapter->assess($focalMismatch, $context);
} catch (InvalidArgumentException) {
    $rejected = true;
}
al263Check($rejected, 'focal hypothesis must exactly match claim version and statement');

$unverifiedBundle = $bundle;
$unverifiedBundle['evidence_items'][0]['evidence_status'] = 'UNVERIFIED';
$unverifiedResult = $adapter->assess($claim, ['al231_input' => $input, 'evidence_bundle' => $unverifiedBundle]);
al263Check($unverifiedResult['status'] === 'CONCERN', 'unverified evidence remains visibly non-confirmatory');
al263Check($unverifiedResult['evidence_refs'] === ['EVID-1@7'], 'unverified evidence is not silently discarded');


$registry = new ScientificAssessmentAdapterRegistry([
    'competing_explanations_and_falsifiers' => $adapter,
]);
$provider = new AlgorithmBackedScientificClaimAssessmentProvider($registry);
$delegated = $provider->assessDimension('competing_explanations_and_falsifiers', $claim, $context);
al263Check($delegated['status'] === 'CONCERN', 'AL-262 registry delegates the AL-231 adapter for the correct dimension');
al263Check($delegated['provider_id'] === 'AL-AR04-231', 'AL-262 provider binds exact AL-231 algorithm identity');
al263Check($delegated['evidence_refs'] === ['EVID-1@7'], 'AL-262 provider preserves AL-231 evidence references');

echo "AL-263 AL-231 adapter harness: 19 assertions authored; NOT RUN.\\n";
