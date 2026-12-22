<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\IndependentScientificClaimAssessment;
use IThink\AgiPhp\IndependentScientificReproductionComparator;
use IThink\AgiPhp\ReplayPlanValidator;
use IThink\AgiPhp\ScientificClaimAssessmentProvider;
use IThink\AgiPhp\ScientificReproductionReportVerifier;
use IThink\AgiPhp\ScientificAssessmentPlanVerifier;

function al261Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-261 TEST FAIL: ' . $message);
    }
}

final class AL261FixtureProvider implements ScientificClaimAssessmentProvider
{
    public array $statuses = [];
    public array $refs = ['E-1@1'];
    public bool $throw = false;
    public int $calls = 0;
    public string $providerId = 'AL261_FIXTURE_PROVIDER';
    public ?array $matrixReport = null;

    public function assessDimension(string $dimension, array $claim, array $context): array
    {
        $this->calls++;
        if ($this->throw) {
            throw new LogicException('fixture provider unavailable');
        }
        $status = $this->statuses[$dimension] ?? 'PASS';
        if ($dimension === 'causal_identification' && $claim['claim_type'] !== 'CAUSAL') {
            $status = 'NOT_APPLICABLE';
        }
        $result = [
            'provider_id' => $this->providerId,
            'provider_version' => '1.0.0',
            'status' => $status,
            'findings' => ['Fixture assessment for ' . $dimension],
            'evidence_refs' => $this->refs,
            'assumptions' => ['Fixture evidence package is complete.'],
            'limitations' => [],
        ];
        if ($status === 'NOT_APPLICABLE') {
            $result['not_applicable_reason'] = 'CLAIM_TYPE_NOT_CAUSAL';
        }
        if ($dimension === 'competing_explanations_and_falsifiers' && $this->matrixReport !== null) {
            $result['matrix_report'] = $this->matrixReport;
        }
        return $result;
    }
}

final class AL261FixtureReportVerifier implements ScientificReproductionReportVerifier
{
    public string $status = 'VERIFIED';
    public bool $throw = false;

    public function verifyReport(array $report, array $attestation): array
    {
        if ($this->throw) {
            throw new LogicException('fixture attestation verifier unavailable');
        }
        return [
            'status' => $this->status,
            'report_sha256' => $report['report_sha256'] ?? null,
            'provider_id' => 'AL261_FIXTURE_ATTESTOR',
            'provider_version' => '1.0.0',
        ];
    }
}

final class AL261FixturePlanVerifier implements ScientificAssessmentPlanVerifier
{
    public string $status = 'VERIFIED';
    public ?string $shaOverride = null;

    public function verifyPlan(array $plan, array $attestation): array
    {
        return [
            'status' => $this->status,
            'plan_sha256' => $this->shaOverride ?? ($plan['plan_sha256'] ?? null),
            'provider_id' => 'AL261_FIXTURE_PLAN_WITNESS',
            'provider_version' => '1.0.0',
        ];
    }
}

function al261Engine(
    ?AL261FixtureProvider $provider = null,
    ?AL261FixtureReportVerifier $attestor = null,
    ?AL261FixturePlanVerifier $planVerifier = null
): IndependentScientificClaimAssessment {
    return new IndependentScientificClaimAssessment(
        $provider ?? new AL261FixtureProvider(),
        $attestor ?? new AL261FixtureReportVerifier(),
        $planVerifier ?? new AL261FixturePlanVerifier()
    );
}

function al261Fixture(): array
{
    $al260 = [
        'schema_id' => IndependentScientificReproductionComparator::SCHEMA_ID,
        'schema_version' => '1.0.0',
        'comparator_version' => IndependentScientificReproductionComparator::VERSION,
        'verdict' => 'REPRODUCED',
        'error' => null,
        'details' => [],
        'evidence' => [
            'scope' => [
                'experiment_id' => 'EXP-261-FIXTURE',
                'original_run_id' => 'RUN-ORIGINAL',
                'replay_run_id' => 'RUN-REPLAY',
                'replay_plan_id' => 'PLAN-1',
                'replay_plan_revision' => '1',
                'replay_plan_sha256' => str_repeat('a', 64),
            ],
        ],
        'claims' => [
            'scientific_validity_verified' => false,
            'hypothesis_truth_established' => false,
            'knowledge_promoted' => false,
            'authorization_granted' => false,
        ],
    ];
    $al260['report_sha256'] = hash('sha256', ReplayPlanValidator::canonicalJson($al260));

    return [
        'claim' => [
            'claim_id' => 'CLAIM-261-1',
            'version' => '1.0.0',
            'statement' => 'The declared process produces the stated output under the declared conditions.',
            'claim_type' => 'DESCRIPTIVE',
            'scope' => ['system' => 'fixture', 'conditions' => ['mode' => 'test']],
            'operational_definitions' => ['output' => 'versioned measurement procedure M-1'],
            'predictions' => ['P-1'],
            'falsifiers' => ['F-1'],
        ],
        'al260_report' => $al260,
        'al260_attestation' => [
            'attestation_id' => 'ATTEST-AL260-1',
            'signature_ref' => 'witness://fixture/ATTEST-AL260-1',
        ],
        'evidence_bundle' => [
            'evidence_items' => [[
                'evidence_id' => 'E-1',
                'version' => '1',
                'evidence_kind' => 'PRIMARY_MEASUREMENT',
                'provenance_ref' => 'artifact://fixture/E-1',
                'source_independence_group' => 'LAB-A-DATASET-1',
                'evidence_status' => 'VERIFIED',
            ]],
        ],
        'assessment_context' => [
            'assessment_id' => 'ASSESS-261-1',
            'assessment_version' => '1.0.0',
            'review_mode' => 'EXPLORATORY',
            'assessment_plan' => [],
        ],
    ];
}

$provider = new AL261FixtureProvider();
$engine = al261Engine($provider);
$input = al261Fixture();

$r = $engine->assess(['al260_report' => $input['al260_report'], 'evidence_bundle' => $input['evidence_bundle'], 'assessment_context' => $input['assessment_context']]);
al261Check($r['verdict'] === 'INCONCLUSIVE', 'missing claim is inconclusive');

$bad = $input;
$bad['claim']['claim_type'] = 'TRUTH';
al261Check((al261Engine(new AL261FixtureProvider()))->assess($bad)['verdict'] === 'INVALID_EVIDENCE', 'unknown claim type rejected');

$bad = $input;
unset($bad['claim']['operational_definitions']);
al261Check((al261Engine(new AL261FixtureProvider()))->assess($bad)['verdict'] === 'INVALID_EVIDENCE', 'operational definitions required');

$bad = $input;
$bad['al260_report']['schema_id'] = 'forged';
al261Check((al261Engine(new AL261FixtureProvider()))->assess($bad)['verdict'] === 'INVALID_EVIDENCE', 'unknown AL-260 schema rejected');

$bad = $input;
$bad['al260_report']['report_sha256'] = str_repeat('0', 64);
al261Check((al261Engine(new AL261FixtureProvider()))->assess($bad)['error'] === 'AL261_AL260_REPORT_DIGEST_MISMATCH', 'tampered AL-260 report rejected');

$bad = $input;
$bad['al260_report']['claims']['hypothesis_truth_established'] = true;
$bad['al260_report']['report_sha256'] = hash('sha256', ReplayPlanValidator::canonicalJson(array_diff_key($bad['al260_report'], ['report_sha256' => true])));
al261Check((al261Engine(new AL261FixtureProvider()))->assess($bad)['error'] === 'AL261_AL260_EPISTEMIC_BOUNDARY_INVALID', 'AL-260 epistemic boundary enforced');

$bad = $input;
$bad['evidence_bundle']['evidence_items'] = [];
al261Check((al261Engine(new AL261FixtureProvider()))->assess($bad)['error'] === 'AL261_EVIDENCE_ITEMS_REQUIRED', 'empty evidence bundle rejected');

$bad = $input;
$bad['evidence_bundle']['evidence_items'][] = $bad['evidence_bundle']['evidence_items'][0];
al261Check((al261Engine(new AL261FixtureProvider()))->assess($bad)['error'] === 'AL261_DUPLICATE_EVIDENCE_VERSION', 'duplicate evidence version rejected');

$bad = $input;
unset($bad['evidence_bundle']['evidence_items'][0]['source_independence_group']);
al261Check((al261Engine(new AL261FixtureProvider()))->assess($bad)['error'] === 'AL261_SOURCE_INDEPENDENCE_GROUP_REQUIRED', 'source independence group required');

$bad = $input;
$bad['evidence_bundle']['evidence_items'][0]['evidence_status'] = 'MAYBE';
al261Check((al261Engine(new AL261FixtureProvider()))->assess($bad)['error'] === 'AL261_EVIDENCE_STATUS_INVALID', 'unknown evidence status rejected');

$bad = $input;
$bad['assessment_context']['review_mode'] = 'CONFIRMATORY';
$bad['assessment_context']['assessment_plan'] = ['frozen_before_result_review' => false, 'plan_sha256' => str_repeat('a', 64)];
al261Check((al261Engine(new AL261FixtureProvider()))->assess($bad)['error'] === 'AL261_CONFIRMATORY_PLAN_NOT_FROZEN', 'confirmatory assessment requires frozen plan');

$bad = $input;
unset($bad['al260_attestation']);
al261Check(al261Engine()->assess($bad)['verdict'] === 'INCONCLUSIVE', 'independent AL-260 attestation is mandatory');

$attestor = new AL261FixtureReportVerifier();
$attestor->status = 'UNAVAILABLE';
al261Check(al261Engine(new AL261FixtureProvider(), $attestor)->assess($input)['verdict'] === 'INCONCLUSIVE', 'unavailable external attestation fails closed');

$bad = $input;
$bad['assessment_context']['review_mode'] = 'CONFIRMATORY';
$bad['assessment_context']['assessment_plan'] = [
    'frozen_before_result_review' => true,
    'preregistered_at' => '2026-12-01T10:00:00Z',
    'result_review_started_at' => '2026-12-02T10:00:00Z',
];
$bad['assessment_context']['assessment_plan']['plan_sha256'] = hash(
    'sha256',
    ReplayPlanValidator::canonicalJson($bad['assessment_context']['assessment_plan'])
);
al261Check(al261Engine()->assess($bad)['error'] === 'AL261_CONFIRMATORY_PLAN_ATTESTATION_MISSING', 'confirmatory plan requires independent witness');

$plan = $bad['assessment_context']['assessment_plan'];
$bad['assessment_context']['assessment_plan_attestation'] = [
    'attestation_id' => 'PLAN-WITNESS-1',
    'signature_ref' => 'witness://fixture/PLAN-WITNESS-1',
];
$planVerifier = new AL261FixturePlanVerifier();
$planVerifier->shaOverride = str_repeat('f', 64);
al261Check(al261Engine(new AL261FixtureProvider(), new AL261FixtureReportVerifier(), $planVerifier)->assess($bad)['verdict'] === 'INVALID_EVIDENCE', 'confirmatory witness must bind exact plan digest');

al261Check(al261Engine()->assess($bad)['verdict'] === 'SUPPORTED_WITHIN_DECLARED_SCOPE', 'valid independently witnessed confirmatory plan is assessable');

$p = new AL261FixtureProvider();
$p->refs = ['MISSING@1'];
$r = (al261Engine($p))->assess($input);
al261Check($r['verdict'] === 'INCONCLUSIVE', 'provider cannot cite unknown evidence');

$unverified = $input;
$unverified['evidence_bundle']['evidence_items'][0]['evidence_status'] = 'UNVERIFIED';
$r = (al261Engine(new AL261FixtureProvider()))->assess($unverified);
al261Check($r['verdict'] === 'INCONCLUSIVE', 'unverified evidence cannot support PASS');

$p = new AL261FixtureProvider();
$p->throw = true;
$r = (al261Engine($p))->assess($input);
al261Check($r['verdict'] === 'INCONCLUSIVE', 'provider exception fails closed');

$p = new AL261FixtureProvider();
$p->statuses['measurement_validity_and_uncertainty'] = 'CONCERN';
$r = (al261Engine($p))->assess($input);
al261Check($r['verdict'] === 'SUPPORTED_WITH_LIMITATIONS', 'concern produces bounded support');

$p = new AL261FixtureProvider();
$p->statuses['sampling_and_selection'] = 'FAIL';
$r = (al261Engine($p))->assess($input);
al261Check($r['verdict'] === 'INSUFFICIENT_SUPPORT', 'failed critical dimension blocks support');

$causal = $input;
$causal['claim']['claim_type'] = 'CAUSAL';
$p = new AL261FixtureProvider();
$r = (al261Engine($p))->assess($causal);
al261Check($r['verdict'] === 'INCONCLUSIVE', 'causal claim cannot mark causal identification not applicable');

$r = $engine->assess($input);
$dimensions = $r['evidence']['dimension_assessments'];
$causalDimension = array_values(array_filter($dimensions, static fn(array $item): bool => $item['dimension'] === 'causal_identification'))[0];
al261Check($causalDimension['status'] === 'NOT_APPLICABLE', 'non-causal claim can explicitly scope out causal identification');

al261Check($r['claims']['claim_truth_established'] === false, 'claim truth is never established');
al261Check($r['claims']['knowledge_promoted'] === false, 'knowledge is never promoted');
al261Check($r['claims']['authorization_granted'] === false, 'authorization is never granted');
al261Check($r['claims']['execution_performed'] === false, 'assessment does not execute experiments');

$digest = $r['report_sha256'];
$copy = $r;
unset($copy['report_sha256']);
al261Check(is_string($digest) && hash_equals($digest, hash('sha256', ReplayPlanValidator::canonicalJson($copy))), 'report digest is canonical and verifiable');

al261Check($provider->calls === 10, 'exactly ten assessment dimensions were delegated');
$matrixArtifact = [
    'analysis_contract' => 'AL-AR04-231',
    'analysis_version' => '1.0.0',
    'matrix_version' => 'AL231-ARTIFACT-1',
    'execution_authorized' => false,
    'decision' => 'NO_HYPOTHESIS_SELECTED',
    'ranking' => null,
    'probabilities' => null,
    'hypotheses' => [['id' => 'H-A'], ['id' => 'H-B']],
    'evidence' => [['id' => 'E-1@1']],
    'matrix' => [['evidence' => ['id' => 'E-1@1'], 'cells' => []]],
];
$artifactProvider = new AL261FixtureProvider();
$artifactProvider->providerId = 'AL-AR04-231';
$artifactProvider->statuses['competing_explanations_and_falsifiers'] = 'CONCERN';
$artifactProvider->matrixReport = $matrixArtifact;
$artifactReport = al261Engine($artifactProvider)->assess($input);
$artifactDimension = array_values(array_filter(
    $artifactReport['evidence']['dimension_assessments'],
    static fn (array $item): bool => $item['dimension'] === 'competing_explanations_and_falsifiers'
))[0];
al261Check(($artifactDimension['algorithm_artifacts']['al231_matrix_report'] ?? null) === $matrixArtifact, 'validated AL-231 report survives AL-261 normalization');

$invalidArtifactProvider = new AL261FixtureProvider();
$invalidArtifactProvider->providerId = 'AL-AR04-231';
$invalidArtifactProvider->matrixReport = $matrixArtifact;
$invalidArtifactProvider->matrixReport['decision'] = 'CLAIM_CONFIRMED';
$invalidArtifactReport = al261Engine($invalidArtifactProvider)->assess($input);
$invalidArtifactDimension = array_values(array_filter(
    $invalidArtifactReport['evidence']['dimension_assessments'],
    static fn (array $item): bool => $item['dimension'] === 'competing_explanations_and_falsifiers'
))[0];
al261Check($invalidArtifactDimension['status'] === 'INDETERMINATE'
    && $invalidArtifactDimension['algorithm_artifacts'] === [],
    'invalid AL-231 report artifact is rejected and assessment downgraded');


echo "AL-261 preflight harness: 31 assertions authored; NOT RUN.\n";
