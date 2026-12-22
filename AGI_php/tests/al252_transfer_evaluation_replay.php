<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\ExperimentEventLedger;
use IThink\AgiPhp\TransferEvaluationReplay;

function al252Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-252 FAIL: ' . $message);
    }
}

/** Build a valid detached AL-182 chain; no database or external side effect. */
function al252Fixture(array $outcomeOverride = [], array $specOverride = []): array
{
    $protocol = ['id' => 'P-252', 'version' => '1'];
    $hypothesis = ['id' => 'H-252', 'version' => '1'];
    $spec = array_merge([
        'schema_id' => TransferEvaluationReplay::SCHEMA_ID,
        'schema_version' => TransferEvaluationReplay::SCHEMA_VERSION,
        'evaluation_id' => 'EVAL-252-01',
        'estimator_ref' => ['id' => 'ESTIMATOR-A', 'version' => '1.0'],
        'source_domain_ref' => ['id' => 'DOMAIN-SOURCE', 'version' => '1'],
        'target_domain_ref' => ['id' => 'DOMAIN-TARGET', 'version' => '1'],
        'baseline_ref' => ['id' => 'TARGET-ONLY', 'version' => '1'],
        'estimand' => 'BINARY_TRANSFER_SUCCESS_AND_PAIRED_METRIC_GAIN',
        'outcome_definition' => 'Target task meets the preregistered acceptance criterion.',
        'predicted_success_probability' => 0.8,
        'metric_direction' => 'HIGHER_IS_BETTER',
        'null_effect_tolerance' => 0.01,
    ], $specOverride);
    $outcome = array_merge([
        'evaluation_id' => 'EVAL-252-01',
        'outcome_status' => 'OBSERVED',
        'target_success' => true,
        'target_metric' => 0.9,
        'baseline_metric' => 0.7,
    ], $outcomeOverride);

    $artifactBytes = 'AL252 synthetic input';
    $artifact = [
        'artifact_id' => 'ART-252-01',
        'sha256' => hash('sha256', $artifactBytes),
        'media_type' => 'text/plain',
        'byte_length' => strlen($artifactBytes),
        'locator' => 'artifact-store://experiment/ART-252-01',
        'role' => 'RAW_INSTRUMENT_OUTPUT',
    ];

    $rows = [
        ['EV-252-01', 'EXPERIMENT_REGISTERED', [
            'hypothesis_ref' => $hypothesis, 'protocol_ref' => $protocol,
        ], []],
        ['EV-252-02', 'PROTOCOL_FROZEN', [
            'protocol_ref' => $protocol,
            'protocol_digest' => hash('sha256', 'AL252 frozen protocol'),
            'al250_transfer_evaluation' => $spec,
        ], []],
        ['EV-252-03', 'AUTHORIZATION_RECORDED', [
            'authorization_id' => 'AUTH-252-01', 'decision' => 'APPROVED',
            'run_id' => 'RUN-252-01', 'protocol_ref' => $protocol,
            'scope' => 'Synthetic AL-252 fixture only',
            'valid_from' => '2026-12-22T09:00:00Z', 'valid_until' => null,
        ], []],
        ['EV-252-04', 'RUN_STARTED', [
            'run_id' => 'RUN-252-01', 'authorization_id' => 'AUTH-252-01',
        ], []],
        ['EV-252-05', 'RAW_ARTIFACT_REGISTERED', [
            'run_id' => 'RUN-252-01',
        ], [$artifact]],
        ['EV-252-06', 'RUN_COMPLETED', [
            'run_id' => 'RUN-252-01',
        ], []],
        ['EV-252-07', 'ANALYSIS_EXECUTED', [
            'run_id' => 'RUN-252-01', 'analysis_id' => 'ANALYSIS-252-01',
            'analysis_version' => '1.0', 'input_artifact_ids' => ['ART-252-01'],
        ], []],
        ['EV-252-08', 'RESULT_CLASSIFIED', [
            'run_id' => 'RUN-252-01',
            'analysis_event_id' => 'EV-252-07',
            'classification' => ($outcome['outcome_status'] === 'OBSERVED' ? 'SUPPORTS' : 'NOT_OBSERVED'),
            'uncertainty' => 'Synthetic fixture; no scientific inference.',
            'limitations' => ['synthetic test data'],
            'al250_transfer_outcome' => $outcome,
        ], []],
    ];

    $events = [];
    $previous = ExperimentEventLedger::GENESIS_HASH;
    foreach ($rows as $index => [$eventId, $eventType, $payload, $artifactRefs]) {
        $sequence = $index + 1;
        $timestamp = sprintf('2026-12-22T10:%02d:00Z', $sequence);
        $event = [
            'format_version' => 1,
            'event_id' => $eventId,
            'experiment_id' => 'EXP-252-01',
            'sequence' => $sequence,
            'event_type' => $eventType,
            'occurred_at' => $timestamp,
            'recorded_at' => $timestamp,
            'actor_id' => 'test:al252',
            'reason' => 'Synthetic deterministic replay fixture.',
            'payload' => (object) $payload,
            'artifact_refs' => $artifactRefs,
            'previous_event_hash' => $previous,
        ];
        $event['event_hash'] = hash('sha256', ExperimentEventLedger::canonicalJson($event));
        $previous = $event['event_hash'];
        $events[] = $event;
    }

    return ['events' => $events, 'head_hash' => $previous];
}

$engine = new TransferEvaluationReplay();
$fixture = al252Fixture();
$report = $engine->replay($fixture['events'], $fixture['head_hash']);
al252Check($report['status'] === 'AL252_REPLAY_COMPLETE', 'valid AL-182/AL-183/AL-250 chain produces a replay report');
al252Check(abs($report['report']['metrics']['brier_score_single_observation'] - 0.04) < 1e-12, 'single-case Brier loss is calculated deterministically');
al252Check(abs($report['report']['metrics']['direction_adjusted_transfer_gain'] - 0.2) < 1e-12, 'higher-is-better paired gain is calculated');
al252Check($report['report']['metrics']['transfer_class'] === 'POSITIVE', 'positive transfer is distinguished');
al252Check($report['report']['claims']['estimator_calibration_established'] === false, 'one observation is not misrepresented as calibration');
al252Check($report['writes_performed'] === false && $report['knowledge_promoted'] === false, 'replay is read-only and cannot promote knowledge');

$repeat = $engine->replay($fixture['events'], $fixture['head_hash']);
al252Check($repeat['report']['report_sha256'] === $report['report']['report_sha256'], 'same events produce the same report digest');

$tampered = $fixture['events'];
$tampered[1]['payload']->al250_transfer_evaluation['predicted_success_probability'] = 0.1;
$tamperedReport = $engine->replay($tampered, $fixture['head_hash']);
al252Check($tamperedReport['status'] === 'AL252_SOURCE_CHAIN_INVALID', 'tampered prediction is rejected before projection');

$censoredFixture = al252Fixture([
    'outcome_status' => 'CENSORED',
    'reason' => 'Target observation window has not elapsed.',
]);
$censoredReport = $engine->replay($censoredFixture['events'], $censoredFixture['head_hash']);
al252Check($censoredReport['status'] === 'AL252_REPLAY_INCOMPLETE', 'censored outcome remains incomplete');
al252Check($censoredReport['report']['metrics'] === null, 'censored outcome is never coerced to numeric zero');

$badProbabilityFixture = al252Fixture([], ['predicted_success_probability' => 1.2]);
$badProbability = $engine->replay($badProbabilityFixture['events'], $badProbabilityFixture['head_hash']);
al252Check($badProbability['status'] === 'AL252_EVALUATION_SPEC_INVALID', 'probability outside [0,1] is rejected');

$badLifecycle = $fixture['events'];
$badLifecycle[3]['payload']->authorization_id = 'MISSING-AUTH';
$previous = ExperimentEventLedger::GENESIS_HASH;
foreach ($badLifecycle as $index => &$event) {
    $event['previous_event_hash'] = $previous;
    unset($event['event_hash']);
    $event['event_hash'] = hash('sha256', ExperimentEventLedger::canonicalJson($event));
    $previous = $event['event_hash'];
}
unset($event);
$badLifecycleReport = $engine->replay($badLifecycle, $previous);
al252Check($badLifecycleReport['status'] === 'AL252_EXPERIMENT_LIFECYCLE_INVALID', 'valid hash chain cannot bypass AL-183 lifecycle prerequisites');


$headMismatch = $engine->replay($fixture['events'], str_repeat('a', 64));
al252Check($headMismatch['status'] === 'AL252_SOURCE_CHAIN_INVALID', 'wrong expected head hash is rejected');

$lowerBetterFixture = al252Fixture([], [
    'metric_direction' => 'LOWER_IS_BETTER',
    'null_effect_tolerance' => 0.01,
]);
$lowerBetterFixture['events'][7]['payload']->al250_transfer_outcome['target_metric'] = 0.4;
$lowerBetterFixture['events'][7]['payload']->al250_transfer_outcome['baseline_metric'] = 0.7;
$previous = ExperimentEventLedger::GENESIS_HASH;
foreach ($lowerBetterFixture['events'] as $index => &$event) {
    $event['previous_event_hash'] = $previous;
    unset($event['event_hash']);
    $event['event_hash'] = hash('sha256', ExperimentEventLedger::canonicalJson($event));
    $previous = $event['event_hash'];
}
unset($event);
$lowerBetterFixture['head_hash'] = $previous;
$lowerBetter = $engine->replay($lowerBetterFixture['events'], $previous);
al252Check($lowerBetter['status'] === 'AL252_REPLAY_COMPLETE', 'lower-is-better metric direction is supported');
al252Check(abs($lowerBetter['report']['metrics']['direction_adjusted_transfer_gain'] - 0.3) < 1e-12, 'lower-is-better gain reverses raw difference');

$negativeFixture = al252Fixture();
$negativeFixture['events'][7]['payload']->al250_transfer_outcome['target_metric'] = 0.4;
$negativeFixture['events'][7]['payload']->al250_transfer_outcome['baseline_metric'] = 0.7;
$previous = ExperimentEventLedger::GENESIS_HASH;
foreach ($negativeFixture['events'] as $index => &$event) {
    $event['previous_event_hash'] = $previous;
    unset($event['event_hash']);
    $event['event_hash'] = hash('sha256', ExperimentEventLedger::canonicalJson($event));
    $previous = $event['event_hash'];
}
unset($event);
$negative = $engine->replay($negativeFixture['events'], $previous);
al252Check($negative['report']['metrics']['transfer_class'] === 'NEGATIVE', 'negative transfer is not collapsed into null');

$nullFixture = al252Fixture();
$nullFixture['events'][7]['payload']->al250_transfer_outcome['target_metric'] = 0.705;
$nullFixture['events'][7]['payload']->al250_transfer_outcome['baseline_metric'] = 0.7;
$previous = ExperimentEventLedger::GENESIS_HASH;
foreach ($nullFixture['events'] as $index => &$event) {
    $event['previous_event_hash'] = $previous;
    unset($event['event_hash']);
    $event['event_hash'] = hash('sha256', ExperimentEventLedger::canonicalJson($event));
    $previous = $event['event_hash'];
}
unset($event);
$nullTransfer = $engine->replay($nullFixture['events'], $previous);
al252Check($nullTransfer['report']['metrics']['transfer_class'] === 'NULL_WITHIN_DECLARED_TOLERANCE', 'preregistered null tolerance is applied symmetrically');

$badOutcomeFixture = al252Fixture(['target_success' => 1]);
$badOutcome = $engine->replay($badOutcomeFixture['events'], $badOutcomeFixture['head_hash']);
al252Check($badOutcome['status'] === 'AL252_OUTCOME_INVALID', 'non-boolean binary outcome is rejected');

$badVersionFixture = al252Fixture([], ['schema_version' => '9.9.9']);
$badVersion = $engine->replay($badVersionFixture['events'], $badVersionFixture['head_hash']);
al252Check($badVersion['status'] === 'AL252_EVALUATION_SPEC_INVALID', 'unknown AL-250 payload version is rejected');

$runMismatch = al252Fixture();
$runMismatch['events'][7]['payload']->run_id = 'RUN-OTHER';
$previous = ExperimentEventLedger::GENESIS_HASH;
foreach ($runMismatch['events'] as $index => &$event) {
    $event['previous_event_hash'] = $previous;
    unset($event['event_hash']);
    $event['event_hash'] = hash('sha256', ExperimentEventLedger::canonicalJson($event));
    $previous = $event['event_hash'];
}
unset($event);
$runMismatchReport = $engine->replay($runMismatch['events'], $previous);
al252Check($runMismatchReport['status'] === 'AL252_EXPERIMENT_LIFECYCLE_INVALID', 'cross-run result reference is rejected by AL-183');

$missingOutcomeReason = al252Fixture([
    'outcome_status' => 'CENSORED',
    'reason' => '',
]);
$missingReasonReport = $engine->replay($missingOutcomeReason['events'], $missingOutcomeReason['head_hash']);
al252Check($missingReasonReport['status'] === 'AL252_OUTCOME_INVALID', 'censored outcome requires an explicit reason');


$al186IncompleteBundle = [
    'original_record' => [],
    'replay_record' => [],
    'original_manifest' => [],
    'replay_manifest' => [],
    'workflow' => [],
    'replay_plan' => [],
    'al182_events' => $fixture['events'],
    'al182_head_hash' => $fixture['head_hash'],
    'artifact_bytes' => ['UNUSED-AL186-FIXTURE' => 'fixture-bytes'],
];
$binder = new \IThink\AgiPhp\TransferEvaluationEvidenceBinder();
$boundEvidence = $binder->buildSupplement($fixture['events'], $fixture['head_hash'], $al186IncompleteBundle);
al252Check($boundEvidence['status'] === 'AL254_EVIDENCE_BINDING_INCOMPLETE', 'AL-254 preserves incomplete AL-186 evidence without promoting it');
al252Check(isset($boundEvidence['supplemental_payloads'][\IThink\AgiPhp\TransferEvaluationEvidenceBinder::SUPPLEMENT_PATH]), 'AL-254 emits a supplemental payload for the existing AL-185 package');
$verifiedSupplement = $binder->verifySupplement(
    $boundEvidence['supplement'],
    $fixture['events'],
    $fixture['head_hash'],
    $al186IncompleteBundle['artifact_bytes']
);
al252Check($verifiedSupplement['status'] === 'AL254_SUPPLEMENT_VERIFIED', 'AL-254 independently recomputes AL-252 and AL-186 evidence reports');
al252Check($verifiedSupplement['al186_reproduction_established'] === false, 'invalid/incomplete AL-186 evidence never becomes a reproduction claim');

$modifiedSupplement = $boundEvidence['supplement'];
$modifiedSupplement['transfer_evaluation']['report']['estimand'] = 'ALTERED';
$modifiedSupplementCheck = $binder->verifySupplement(
    $modifiedSupplement,
    $fixture['events'],
    $fixture['head_hash'],
    $al186IncompleteBundle['artifact_bytes']
);
al252Check($modifiedSupplementCheck['status'] === 'AL254_SUPPLEMENT_DIGEST_MISMATCH', 'supplement tampering is rejected');


$packageRoot = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ithink-al254-' . bin2hex(random_bytes(6));
$artifactRoot = $packageRoot . DIRECTORY_SEPARATOR . 'artifact-store';
$packageDirectory = $packageRoot . DIRECTORY_SEPARATOR . 'packages';
mkdir($artifactRoot . DIRECTORY_SEPARATOR . 'experiment', 0770, true);
mkdir($packageDirectory, 0770, true);
file_put_contents($artifactRoot . DIRECTORY_SEPARATOR . 'experiment' . DIRECTORY_SEPARATOR . 'ART-252-01', 'AL252 synthetic input');

$al186PackageBundle = $al186IncompleteBundle;
$al186PackageBundle['artifact_bytes'] = ['ART-252-01' => 'AL252 synthetic input'];
$packageBoundEvidence = $binder->buildSupplement($fixture['events'], $fixture['head_hash'], $al186PackageBundle);
al252Check($packageBoundEvidence['status'] === 'AL254_EVIDENCE_BINDING_INCOMPLETE', 'AL-254 creates a bounded supplement when AL-186 evidence is incomplete');

$al183Projection = (new \\IThink\\AgiPhp\\ExperimentalStateProjector())->project($fixture['events'], $fixture['head_hash']);
$al184ArtifactReport = (new \\IThink\\AgiPhp\\ArtifactEvidenceVerifier(
    new \\IThink\\AgiPhp\\ArtifactStoreResolver($artifactRoot)
))->verify($fixture['events'], $fixture['head_hash']);
$localLedgerHead = [
    'status' => 'AL182_INTEGRITY_VERIFIED_LOCAL',
    'experiment_id' => 'EXP-252-01',
    'event_count' => count($fixture['events']),
    'head_hash' => $fixture['head_hash'],
];
$al185Packager = new \\IThink\\AgiPhp\\ResearchObjectPackager(
    new \\IThink\\AgiPhp\\ArtifactStoreResolver($artifactRoot)
);
$portableResearchObject = $al185Packager->build(
    $fixture['events'],
    $localLedgerHead,
    $al183Projection,
    $al184ArtifactReport,
    $packageDirectory,
    'EXP-252-AL254',
    $packageBoundEvidence['supplemental_payloads']
);
al252Check(in_array($portableResearchObject['status'], ['AL185_PACKAGE_CREATED', 'AL185_INCOMPLETE_PACKAGE_CREATED'], true), 'AL-185 builds the existing BagIt/RO-Crate with AL-254 supplemental evidence');
$portableVerification = $binder->verifyResearchObjectPackage($portableResearchObject['package_path']);
al252Check($portableVerification['status'] === 'AL254_RESEARCH_OBJECT_VERIFIED', 'AL-254 replays transfer and AL-186 evidence from the portable AL-185 package without source database');
$removePackageTree = static function (string $path) use (&$removePackageTree): void {
    if (is_link($path) || is_file($path)) {
        @unlink($path);
        return;
    }
    if (!is_dir($path)) {
        return;
    }
    foreach (scandir($path) ?: [] as $entry) {
        if ($entry !== '.' && $entry !== '..') {
            $removePackageTree($path . DIRECTORY_SEPARATOR . $entry);
        }
    }
    @rmdir($path);
};
$removePackageTree($packageRoot);

echo "PASS: AL-252 transfer evaluation replay checks\n";
