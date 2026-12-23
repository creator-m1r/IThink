<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\ReplayPlanValidator;
use IThink\AgiPhp\ReproducibilityReportBuilder;

function al186ReportCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-186 REPORT FAIL: ' . $message);
    }
}

$builder = new ReproducibilityReportBuilder();
$source = [
    'schema_id' => 'ithink.reproducibility-evidence-report',
    'schema_version' => '1.0.0',
    'verifier_version' => 'AL-186-PHP-0.1.0',
    'status' => 'REPRODUCIBILITY_EVIDENCE_INCOMPLETE',
    'assessment' => 'NOT_ESTABLISHED',
    'issue_count' => 1,
    'issues' => [[
        'code' => 'ARTIFACT_BYTE_INTEGRITY_MISMATCH',
        'path' => 'artifact_bytes/ART-001',
        'details' => ['expected_sha256' => str_repeat('a', 64)],
    ]],
    'warnings' => [[
        'code' => 'ACCEPTANCE_CRITERIA_NOT_EVALUATED',
        'path' => 'replay_plan.acceptance_criteria',
        'details' => [],
    ]],
    'checks' => [
        'original_record_valid' => true,
        'replay_record_valid' => true,
        'artifact_bytes_verified' => false,
        'al182_history_valid' => true,
        'plan_preregistered_before_replay' => null,
    ],
    'artifact_verification' => ['status' => 'MISMATCH', 'verified_count' => 2],
    'event_history' => ['status' => 'VERIFIED', 'event_count' => 5],
    'environment_independence' => ['classification' => 'UNKNOWN'],
    'required_match_comparisons' => ['status' => 'NOT_EVALUATED', 'criteria' => []],
    'acceptance_criteria' => ['status' => 'NOT_EVALUATED', 'criterion_count' => 2, 'reason' => 'No evaluator binding.'],
    'claims' => [
        'reproduction_established' => false,
        'scientific_validity_verified' => false,
        'event_exporter_authenticated' => false,
    ],
    'limitations' => ['A test report cannot authenticate the exporter.'],
];

$report = $builder->build($source);
al186ReportCheck($report['schema_id'] === 'ithink.reproducibility-report', 'report schema identifier is stable');
al186ReportCheck($report['schema_version'] === '1.0.0', 'report schema version is explicit');
al186ReportCheck($report['builder_version'] === ReproducibilityReportBuilder::VERSION, 'builder version is recorded');
al186ReportCheck($report['verdict'] === 'INCOMPLETE_EVIDENCE', 'incomplete verifier result remains incomplete');
al186ReportCheck($report['claims']['reproduction_established'] === false, 'incomplete report cannot claim reproduction');
al186ReportCheck($report['source_claims']['reproduction_established'] === false, 'original verifier claim is retained separately');
al186ReportCheck($report['summary']['issue_count'] === 1, 'issue count is summarized');
al186ReportCheck($report['summary']['warning_count'] === 1, 'warning count is summarized');
al186ReportCheck($report['summary']['failed_check_count'] === 1, 'failed checks are counted');
al186ReportCheck($report['summary']['unknown_check_count'] > 0, 'unreported checks remain unknown');
al186ReportCheck($report['summary']['reproduction_established'] === false, 'summary never upgrades the claim');
al186ReportCheck($report['checks'][0]['state'] === 'PASS', 'true source check maps to PASS');
$artifactCheck = array_values(array_filter($report['checks'], static fn(array $item): bool => $item['check_id'] === 'artifact_bytes_verified'))[0];
al186ReportCheck($artifactCheck['state'] === 'FAIL', 'false source check maps to FAIL');
$planCheck = array_values(array_filter($report['checks'], static fn(array $item): bool => $item['check_id'] === 'plan_preregistered_before_replay'))[0];
al186ReportCheck($planCheck['state'] === 'UNKNOWN', 'null source check maps to UNKNOWN');
al186ReportCheck($report['issues'][0]['code'] === 'ARTIFACT_BYTE_INTEGRITY_MISMATCH', 'issue code is preserved');
al186ReportCheck($report['issues'][0]['path'] === 'artifact_bytes/ART-001', 'issue path is preserved');
al186ReportCheck($report['evidence_sections']['event_history']['event_count'] === 5, 'event-history evidence section is preserved');
al186ReportCheck($report['evidence_sections']['acceptance_criteria']['status'] === 'NOT_EVALUATED', 'acceptance uncertainty remains explicit');
al186ReportCheck(in_array('A test report cannot authenticate the exporter.', $report['limitations'], true), 'source limitations are retained');
al186ReportCheck(count($report['recommended_actions']) > 0, 'non-established report contains next actions');
$sourceDigest = hash('sha256', ReplayPlanValidator::canonicalJson($source));
al186ReportCheck($report['source']['sha256'] === $sourceDigest, 'source verifier report is digest-pinned');
$reportDigest = $report['report_sha256'];
$reportForDigest = $report;
unset($reportForDigest['report_sha256']);
al186ReportCheck(hash_equals($reportDigest, hash('sha256', ReplayPlanValidator::canonicalJson($reportForDigest))), 'report self-digest verifies after removing its digest field');

$complete = $source;
$complete['status'] = 'REPRODUCIBILITY_EVIDENCE_COMPLETE';
$complete['assessment'] = 'REPRODUCED_WITHIN_DECLARED_REQUIRED_MATCHES';
$complete['issues'] = [];
$complete['warnings'] = [];
$complete['claims']['reproduction_established'] = true;
$complete['checks'] = [
    'original_record_valid' => true,
    'replay_record_valid' => true,
    'original_manifest_valid' => true,
    'replay_manifest_valid' => true,
    'workflow_valid' => true,
    'workflow_definition_digest_valid' => true,
    'replay_plan_valid' => true,
    'record_links_valid' => true,
    'manifest_digests_valid' => true,
    'artifact_bytes_verified' => true,
    'al182_history_valid' => true,
    'plan_event_references_valid' => true,
    'record_event_references_valid' => true,
    'original_record_head_matches_event_refs' => true,
    'replay_record_head_matches_event_refs' => true,
    'plan_preregistered_before_replay' => true,
    'plan_created_after_original' => true,
    'environment_assessment_available' => true,
    'environment_requirements_satisfied' => true,
    'acceptance_criteria_evaluated' => true,
    'acceptance_criteria_passed' => true,
];
$complete['artifact_verification'] = ['status' => 'VERIFIED'];
$complete['required_match_comparisons'] = ['status' => 'ALL_MATCHED'];
$complete['acceptance_criteria'] = [
    'status' => 'ALL_PASSED',
    'criterion_count' => 1,
    'passed_count' => 1,
    'failed_count' => 0,
    'indeterminate_count' => 0,
    'not_evaluated_count' => 0,
    'results' => [[
        'criterion_id' => 'AC-REPORT-001',
        'status' => 'PASS',
        'details' => [
            'original' => [
                'value' => 0.1,
                'unit' => 'm',
                'standard_uncertainty' => null,
                'source' => ['artifact_id' => 'ART-REPORT-ORIGINAL', 'sha256' => str_repeat('a', 64), 'byte_length' => 12, 'json_pointer' => '/measurement'],
            ],
            'replay' => [
                'value' => 0.1,
                'unit' => 'm',
                'standard_uncertainty' => null,
                'source' => ['artifact_id' => 'ART-REPORT-REPLAY', 'sha256' => str_repeat('b', 64), 'byte_length' => 12, 'json_pointer' => '/measurement'],
            ],
        ],
    ]],
];
$completeReport = $builder->build($complete);
al186ReportCheck($completeReport['verdict'] === 'REPRODUCED_WITHIN_DECLARED_SCOPE', 'complete verifier verdict is represented only within declared scope');
al186ReportCheck($completeReport['claims']['reproduction_established'] === true, 'positive source claim is preserved when source verdict is complete');
al186ReportCheck($completeReport['claims']['scientific_validity_verified'] === false, 'scientific validity is never inferred');
$contradictoryAcceptance = $complete;
$contradictoryAcceptance['acceptance_criteria']['results'][0]['status'] = 'FAIL';
$contradictoryAcceptanceReport = $builder->build($contradictoryAcceptance);
al186ReportCheck($contradictoryAcceptanceReport['verdict'] === 'NOT_ESTABLISHED', 'ALL_PASSED label cannot override an individual failed criterion result');
$aliasedMeasurementEvidence = $complete;
$aliasedMeasurementEvidence['acceptance_criteria']['results'][0]['details']['replay']['source']['artifact_id'] = 'ART-REPORT-ORIGINAL';
$aliasedMeasurementEvidenceReport = $builder->build($aliasedMeasurementEvidence);
al186ReportCheck($aliasedMeasurementEvidenceReport['verdict'] === 'NOT_ESTABLISHED', 'positive report requires distinct original and replay artifact provenance');

$unsupportedClaims = $complete;
$unsupportedClaims['claims']['independent_physical_host_authenticated'] = true;
$unsupportedClaims['claims']['event_exporter_authenticated'] = true;
$unsupportedClaims['claims']['execution_authenticity_verified'] = true;
$unsupportedClaims['claims']['scientific_validity_verified'] = true;
$unsupportedClaims['claims']['universal_reproducibility_proven'] = true;
$unsupportedClaimsReport = $builder->build($unsupportedClaims);
al186ReportCheck($unsupportedClaimsReport['claims']['independent_physical_host_authenticated'] === false, 'report builder never carries unsupported physical-host authentication claim');
al186ReportCheck($unsupportedClaimsReport['claims']['event_exporter_authenticated'] === false, 'report builder never carries unsupported event-exporter authentication claim');
al186ReportCheck($unsupportedClaimsReport['claims']['execution_authenticity_verified'] === false, 'report builder never carries unsupported execution authenticity claim');
al186ReportCheck($unsupportedClaimsReport['claims']['scientific_validity_verified'] === false, 'report builder never carries unsupported scientific validity claim');
al186ReportCheck($unsupportedClaimsReport['claims']['universal_reproducibility_proven'] === false, 'report builder never carries universal reproducibility claim');
$environmentFailed = $complete;
$environmentFailed['assessment'] = 'ENVIRONMENT_REQUIREMENTS_NOT_MET';
$environmentFailed['claims']['reproduction_established'] = false;
$environmentFailed['checks']['environment_requirements_satisfied'] = false;
$environmentFailedReport = $builder->build($environmentFailed);
al186ReportCheck($environmentFailedReport['verdict'] === 'ENVIRONMENT_REQUIREMENTS_NOT_MET', 'environment requirement failure is distinct from invalid evidence');


$unevaluatedAcceptance = $complete;
$unevaluatedAcceptance['acceptance_criteria'] = ['status' => 'NOT_EVALUATED', 'criterion_count' => 1];
$unevaluatedAcceptanceReport = $builder->build($unevaluatedAcceptance);
al186ReportCheck($unevaluatedAcceptanceReport['verdict'] === 'NOT_ESTABLISHED', 'un-evaluated acceptance criteria block a positive verdict');

$conflictingCheck = $complete;
$conflictingCheck['checks']['artifact_bytes_verified'] = false;
$conflictingCheckReport = $builder->build($conflictingCheck);
al186ReportCheck($conflictingCheckReport['verdict'] === 'NOT_ESTABLISHED', 'positive source status conflicts with failed required check and is not promoted');
al186ReportCheck($conflictingCheckReport['claims']['reproduction_established'] === false, 'conflicting source report cannot produce positive reproduction claim');
$malformedComplete = $complete;
$malformedComplete['acceptance_criteria'] = 'not-an-object';
$malformedCompleteReport = $builder->build($malformedComplete);
al186ReportCheck($malformedCompleteReport['verdict'] === 'NOT_ESTABLISHED', 'malformed nested acceptance section blocks a positive verdict without crashing');



$inconsistent = $complete;
$inconsistent['claims']['reproduction_established'] = false;
$inconsistentReport = $builder->build($inconsistent);
al186ReportCheck($inconsistentReport['verdict'] === 'NOT_ESTABLISHED', 'complete status without source reproduction claim is downgraded to not established');
al186ReportCheck($inconsistentReport['claims']['reproduction_established'] === false, 'inconsistent source claim cannot leak into rendered claim');
$failedAcceptance = $complete;
$failedAcceptance['assessment'] = 'ACCEPTANCE_CRITERIA_FAILED';
$failedAcceptance['acceptance_criteria'] = [
    'status' => 'HAS_FAILURES',
    'criterion_count' => 1,
    'passed_count' => 0,
    'failed_count' => 1,
    'indeterminate_count' => 0,
    'not_evaluated_count' => 0,
    'results' => [[
        'criterion_id' => 'AC-REPORT-001',
        'status' => 'FAIL',
        'details' => $complete['acceptance_criteria']['results'][0]['details'],
    ]],
];
$failedAcceptance['claims']['reproduction_established'] = false;
$failedAcceptance['checks']['acceptance_criteria_passed'] = false;
$failedAcceptanceReport = $builder->build($failedAcceptance);
al186ReportCheck($failedAcceptanceReport['verdict'] === 'ACCEPTANCE_CRITERIA_FAILED', 'complete evidence with failed acceptance is not mislabeled as invalid or reproduced');
al186ReportCheck($failedAcceptanceReport['claims']['reproduction_established'] === false, 'failed acceptance cannot establish reproduction');


$invalid = $builder->build(['schema_id' => 'wrong']);
al186ReportCheck($invalid['verdict'] === 'REPORT_BUILD_FAILED', 'unsupported source schema fails closed');
al186ReportCheck($invalid['claims']['reproduction_established'] === false, 'invalid source schema cannot claim reproduction');
$badUtf8 = $source;
$badUtf8['extra'] = "\xB1\x31";
$badUtf8Report = $builder->build($badUtf8);
al186ReportCheck($badUtf8Report['verdict'] === 'REPORT_BUILD_FAILED', 'non-canonicalizable source fails closed');

$malformedFinding = $source;
$malformedFinding['issues'] = ['not-an-object'];
$malformedFindingReport = $builder->build($malformedFinding);
al186ReportCheck($malformedFindingReport['verdict'] === 'REPORT_BUILD_FAILED', 'malformed finding collection fails closed');

echo "AL-186 reproducibility report harness: 45 assertions authored.\n";
