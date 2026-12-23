<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.9 — renders a bounded, auditable report from a verifier result.
 *
 * This class does not inspect or re-verify the original evidence bundle. It
 * preserves the verifier's verdict and provenance, explains known checks,
 * and makes missing/unsupported claims visible. It never upgrades a verdict.
 */
final class ReproducibilityReportBuilder
{
    public const VERSION = 'AL-186-PHP-0.1.0';
    private const SOURCE_SCHEMA = 'ithink.reproducibility-evidence-report';

    /** @var array<string,string> */
    private const CHECK_DESCRIPTIONS = [
        'original_record_valid' => 'The original execution record passed structural validation.',
        'replay_record_valid' => 'The replay execution record passed structural validation.',
        'original_manifest_valid' => 'The original environment manifest passed structural validation.',
        'replay_manifest_valid' => 'The replay environment manifest passed structural validation.',
        'workflow_valid' => 'The frozen workflow definition passed structural validation.',
        'workflow_definition_digest_valid' => 'The canonical workflow definition digest matches its declared digest.',
        'replay_plan_valid' => 'The sealed replay plan passed structural validation.',
        'record_links_valid' => 'Run, experiment, workflow and environment references are mutually consistent.',
        'manifest_digests_valid' => 'The environment manifest digests match the execution records.',
        'artifact_bytes_verified' => 'All artifact bytes supplied to the verifier passed the declared integrity checks.',
        'al182_history_valid' => 'The supplied AL-182 event export is internally consistent with its supplied head hash.',
        'plan_event_references_valid' => 'Replay plan event references resolve into the supplied event history.',
        'record_event_references_valid' => 'Execution record event references resolve into the supplied event history.',
        'original_record_head_matches_event_refs' => 'The original record head hash matches its terminal referenced event.',
        'replay_record_head_matches_event_refs' => 'The replay record head hash matches its terminal referenced event.',
        'plan_preregistered_before_replay' => 'The plan registration event precedes the replay in the supplied event history.',
        'plan_created_after_original' => 'The declared plan creation time follows the original run completion.',
        'environment_assessment_available' => 'An environment-independence assessment was produced; its conclusion remains a separate dimension.',
        'environment_requirements_satisfied' => 'Observed environment dimensions satisfy the ReplayPlan environment requirements or their explicit unknown allowances.',
        'required_matches_passed' => 'All declared required-match comparisons passed.',
        'acceptance_criteria_evaluated' => 'All preregistered acceptance criteria produced determinate results.',
        'acceptance_criteria_passed' => 'Every preregistered acceptance criterion passed its pinned decision rule.',
    ];

    /** @param array<string,mixed> $evidenceReport
     *  @return array<string,mixed>
     */
    public function build(array $evidenceReport): array
    {
        $issues = [];
        if (($evidenceReport['schema_id'] ?? null) !== self::SOURCE_SCHEMA) {
            $issues[] = $this->issue('SOURCE_REPORT_SCHEMA_UNSUPPORTED', 'schema_id');
        }
        if (($evidenceReport['schema_version'] ?? null) !== '1.0.0') {
            $issues[] = $this->issue('SOURCE_REPORT_VERSION_UNSUPPORTED', 'schema_version');
        }
        if (!is_string($evidenceReport['status'] ?? null)) {
            $issues[] = $this->issue('SOURCE_REPORT_STATUS_MISSING', 'status');
        }
        if (!is_array($evidenceReport['checks'] ?? null)) {
            $issues[] = $this->issue('SOURCE_REPORT_CHECKS_INVALID', 'checks');
        }
        if (!is_array($evidenceReport['issues'] ?? null) || !array_is_list($evidenceReport['issues'])) {
            $issues[] = $this->issue('SOURCE_REPORT_ISSUES_INVALID', 'issues');
        }
        if (!is_array($evidenceReport['warnings'] ?? null) || !array_is_list($evidenceReport['warnings'])) {
            $issues[] = $this->issue('SOURCE_REPORT_WARNINGS_INVALID', 'warnings');
        }
        if ($issues !== []) {
            return $this->invalidReport($issues);
        }

        try {
            $sourceDigest = hash('sha256', ReplayPlanValidator::canonicalJson($evidenceReport));
        } catch (\Throwable) {
            return $this->invalidReport([$this->issue('SOURCE_REPORT_CANONICALIZATION_FAILED', null)]);
        }

        $checks = $evidenceReport['checks'];
        $checkFindings = [];
        foreach (self::CHECK_DESCRIPTIONS as $name => $description) {
            $value = $checks[$name] ?? null;
            $state = is_bool($value) ? ($value ? 'PASS' : 'FAIL') : 'UNKNOWN';
            $checkFindings[] = [
                'check_id' => $name,
                'state' => $state,
                'description' => $description,
                'source_value_present' => is_bool($value),
            ];
        }

        $sourceIssues = $this->normalizeFindings($evidenceReport['issues']);
        $sourceWarnings = $this->normalizeFindings($evidenceReport['warnings']);
        $failedChecks = array_values(array_filter($checkFindings, static fn(array $item): bool => $item['state'] === 'FAIL'));
        $unknownChecks = array_values(array_filter($checkFindings, static fn(array $item): bool => $item['state'] === 'UNKNOWN'));

        $sourceStatus = $evidenceReport['status'];
        $assessment = is_string($evidenceReport['assessment'] ?? null)
            ? $evidenceReport['assessment']
            : 'NOT_ESTABLISHED';
        $sourceClaims = is_array($evidenceReport['claims'] ?? null) ? $evidenceReport['claims'] : [];
        $verdict = $this->mapVerdict($sourceStatus, $assessment);
        if ($verdict === 'REPRODUCED_WITHIN_DECLARED_SCOPE'
            && !$this->sourcePositiveVerdictIsConsistent($evidenceReport)) {
            $verdict = 'NOT_ESTABLISHED';
            $sourceWarnings[] = [
                'finding_id' => 'SOURCE-FINDING-VERDICT-CONFLICT',
                'code' => 'SOURCE_VERDICT_EVIDENCE_CONFLICT',
                'path' => 'status',
                'details' => ['reason' => 'Positive status conflicts with one or more required source-report fields.'],
            ];
        }
        $acceptance = is_array($evidenceReport['acceptance_criteria'] ?? null)
            ? $evidenceReport['acceptance_criteria']
            : ['status' => 'UNKNOWN', 'criterion_count' => null, 'reason' => 'The verifier did not provide acceptance-criteria results.'];

        $limitations = is_array($evidenceReport['limitations'] ?? null)
            ? array_values(array_filter($evidenceReport['limitations'], 'is_string'))
            : [];
        $limitations[] = 'This report is a presentation of the supplied verifier result; it does not independently re-run evidence verification.';
        $limitations[] = 'A digest proves byte identity relative to the supplied object, not author identity, trusted time, exporter authenticity, or physical execution.';
        $limitations[] = 'Reproducibility does not establish scientific validity or universal reproducibility.';

        $nextActions = $this->nextActions($verdict, $failedChecks, $unknownChecks, $sourceWarnings, $acceptance);
        $claims = $sourceClaims;
        foreach ([
            'independent_physical_host_authenticated',
            'event_exporter_authenticated',
            'execution_authenticity_verified',
            'scientific_validity_verified',
            'universal_reproducibility_proven',
        ] as $neverInferredClaim) {
            // These claims are outside the evidence report's proof boundary.
            // A source report cannot promote them through this presentation layer.
            $claims[$neverInferredClaim] = false;
        }

        $claims['reproduction_established'] = $verdict === 'REPRODUCED_WITHIN_DECLARED_SCOPE';
        $report = [
            'schema_id' => 'ithink.reproducibility-report',
            'schema_version' => '1.0.0',
            'builder_version' => self::VERSION,
            'source' => [
                'schema_id' => self::SOURCE_SCHEMA,
                'schema_version' => $evidenceReport['schema_version'],
                'verifier_version' => $evidenceReport['verifier_version'] ?? null,
                'status' => $sourceStatus,
                'assessment' => $assessment,
                'sha256' => $sourceDigest,
            ],
            'verdict' => $verdict,
            'summary' => [
                'headline' => $this->headline($verdict),
                'explanation' => $this->explanation($verdict, count($sourceIssues), count($sourceWarnings), count($failedChecks), count($unknownChecks)),
                'issue_count' => count($sourceIssues),
                'warning_count' => count($sourceWarnings),
                'failed_check_count' => count($failedChecks),
                'unknown_check_count' => count($unknownChecks),
                'reproduction_established' => ($claims['reproduction_established'] ?? false) === true,
            ],
            'checks' => $checkFindings,
            'issues' => $sourceIssues,
            'warnings' => $sourceWarnings,
            'evidence_sections' => [
                'artifact_verification' => $this->preserveObject($evidenceReport['artifact_verification'] ?? null),
                'event_history' => $this->preserveObject($evidenceReport['event_history'] ?? null),
                'environment_independence' => $this->preserveObject($evidenceReport['environment_independence'] ?? null),
                'required_match_comparisons' => $this->preserveObject($evidenceReport['required_match_comparisons'] ?? null),
                'acceptance_criteria' => $acceptance,
            ],
            'source_claims' => $sourceClaims,
            'claims' => $claims,
            'limitations' => array_values(array_unique($limitations)),
            'recommended_actions' => $nextActions,
        ];

        try {
            $report['report_sha256'] = hash('sha256', ReplayPlanValidator::canonicalJson($report));
        } catch (\Throwable) {
            return $this->invalidReport([$this->issue('REPORT_CANONICALIZATION_FAILED', null)]);
        }
        return $report;
    }

    /** @return array<string,mixed> */
    private function invalidReport(array $issues): array
    {
        $report = [
            'schema_id' => 'ithink.reproducibility-report',
            'schema_version' => '1.0.0',
            'builder_version' => self::VERSION,
            'verdict' => 'REPORT_BUILD_FAILED',
            'summary' => [
                'headline' => 'A report could not be built safely.',
                'explanation' => 'The supplied verifier result did not satisfy the report input contract.',
                'issue_count' => count($issues),
                'warning_count' => 0,
                'failed_check_count' => 0,
                'unknown_check_count' => 0,
                'reproduction_established' => false,
            ],
            'issues' => $issues,
            'claims' => ['reproduction_established' => false],
            'limitations' => ['No conclusion about reproducibility can be drawn from an invalid source report.'],
            'recommended_actions' => ['Repair or regenerate the verifier report before interpreting its contents.'],
        ];
        try {
            $report['report_sha256'] = hash('sha256', ReplayPlanValidator::canonicalJson($report));
        } catch (\Throwable) {
            // The fixed fallback is deliberately returned without a digest.
        }
        return $report;
    }

    private function sourcePositiveVerdictIsConsistent(array $source): bool
    {
        $claims = is_array($source['claims'] ?? null) ? $source['claims'] : [];
        $comparisons = is_array($source['required_match_comparisons'] ?? null) ? $source['required_match_comparisons'] : [];
        $acceptance = is_array($source['acceptance_criteria'] ?? null) ? $source['acceptance_criteria'] : [];
        $artifacts = is_array($source['artifact_verification'] ?? null) ? $source['artifact_verification'] : [];
        $checks = is_array($source['checks'] ?? null) ? $source['checks'] : [];
        $acceptanceResults = is_array($acceptance['results'] ?? null) ? $acceptance['results'] : [];
        $acceptanceResultsConsistent = is_array($acceptance['results'] ?? null)
            && array_is_list($acceptanceResults)
            && is_int($acceptance['criterion_count'] ?? null)
            && $acceptance['criterion_count'] > 0
            && count($acceptanceResults) === $acceptance['criterion_count']
            && ($acceptance['passed_count'] ?? null) === $acceptance['criterion_count']
            && ($acceptance['failed_count'] ?? null) === 0
            && ($acceptance['indeterminate_count'] ?? null) === 0
            && ($acceptance['not_evaluated_count'] ?? null) === 0;
        foreach ($acceptanceResults as $criterionResult) {
            $details = is_array($criterionResult) && is_array($criterionResult['details'] ?? null)
                ? $criterionResult['details']
                : [];
            $originalMeasurement = $details['original'] ?? null;
            $replayMeasurement = $details['replay'] ?? null;
            $acceptanceResultsConsistent = $acceptanceResultsConsistent
                && is_array($criterionResult)
                && ($criterionResult['status'] ?? null) === 'PASS'
                && $this->measurementEvidenceIsConsistent($originalMeasurement)
                && $this->measurementEvidenceIsConsistent($replayMeasurement);
            if ($acceptanceResultsConsistent) {
                $originalArtifact = $originalMeasurement['source']['artifact_id'];
                $replayArtifact = $replayMeasurement['source']['artifact_id'];
                $acceptanceResultsConsistent = $originalArtifact !== $replayArtifact
                    && $originalMeasurement['unit'] === $replayMeasurement['unit'];
            }
        }
        if (($claims['reproduction_established'] ?? false) !== true
            || ($source['issues'] ?? null) !== []
            || ($comparisons['status'] ?? null) !== 'ALL_MATCHED'
            || ($acceptance['status'] ?? null) !== 'ALL_PASSED'
            || !$acceptanceResultsConsistent
            || ($artifacts['status'] ?? null) !== 'VERIFIED') {
            return false;
        }
        $requiredChecks = [
            'original_record_valid',
            'replay_record_valid',
            'original_manifest_valid',
            'replay_manifest_valid',
            'workflow_valid',
            'workflow_definition_digest_valid',
            'replay_plan_valid',
            'record_links_valid',
            'manifest_digests_valid',
            'artifact_bytes_verified',
            'al182_history_valid',
            'plan_event_references_valid',
            'record_event_references_valid',
            'original_record_head_matches_event_refs',
            'replay_record_head_matches_event_refs',
            'plan_preregistered_before_replay',
            'plan_created_after_original',
            'environment_assessment_available',
            'environment_requirements_satisfied',
            'acceptance_criteria_evaluated',
            'acceptance_criteria_passed',
        ];
        foreach ($requiredChecks as $name) {
            if (($checks[$name] ?? null) !== true) {
                return false;
            }
        }
        return true;
    }

    private function measurementEvidenceIsConsistent(mixed $measurement): bool
    {
        if (!is_array($measurement)
            || (!is_int($measurement['value'] ?? null) && !is_float($measurement['value'] ?? null))
            || !is_finite((float) ($measurement['value'] ?? NAN))
            || !is_string($measurement['unit'] ?? null)
            || trim($measurement['unit']) === '') {
            return false;
        }
        $source = $measurement['source'] ?? null;
        if (!is_array($source)
            || !is_string($source['artifact_id'] ?? null)
            || trim($source['artifact_id']) === ''
            || !is_string($source['sha256'] ?? null)
            || preg_match('/^[a-f0-9]{64}$/', $source['sha256']) !== 1
            || !is_int($source['byte_length'] ?? null)
            || $source['byte_length'] < 0
            || !is_string($source['json_pointer'] ?? null)
            || preg_match('/^(?:\\/(?:[^~]|~[01])*)+$/u', $source['json_pointer']) !== 1) {
            return false;
        }
        $uncertainty = $measurement['standard_uncertainty'] ?? null;
        return $uncertainty === null
            || ((is_int($uncertainty) || is_float($uncertainty))
                && is_finite((float) $uncertainty) && $uncertainty >= 0);
    }

    private function mapVerdict(string $status, string $assessment): string
    {
        if ($status === 'REPRODUCIBILITY_EVIDENCE_COMPLETE'
            && $assessment === 'REPRODUCED_WITHIN_DECLARED_REQUIRED_MATCHES') {
            return 'REPRODUCED_WITHIN_DECLARED_SCOPE';
        }
        if ($status === 'REPRODUCIBILITY_EVIDENCE_INVALID') {
            return 'INVALID_EVIDENCE';
        }
        if ($status === 'REPRODUCIBILITY_EVIDENCE_INCOMPLETE') {
            return 'INCOMPLETE_EVIDENCE';
        }
        if ($status === 'REPRODUCIBILITY_EVIDENCE_COMPLETE' && $assessment === 'ACCEPTANCE_CRITERIA_FAILED') {
            return 'ACCEPTANCE_CRITERIA_FAILED';
        }
        if ($status === 'REPRODUCIBILITY_EVIDENCE_COMPLETE' && $assessment === 'ENVIRONMENT_REQUIREMENTS_NOT_MET') {
            return 'ENVIRONMENT_REQUIREMENTS_NOT_MET';
        }
        return 'NOT_ESTABLISHED';
    }

    private function headline(string $verdict): string
    {
        return match ($verdict) {
            'REPRODUCED_WITHIN_DECLARED_SCOPE' => 'The declared replay checks passed within the stated scope.',
            'INVALID_EVIDENCE' => 'The supplied evidence contains validation failures.',
            'INCOMPLETE_EVIDENCE' => 'The evidence package is incomplete or does not establish reproduction.',
            'ACCEPTANCE_CRITERIA_FAILED' => 'The evidence is complete, but one or more preregistered acceptance criteria failed.',
            'ENVIRONMENT_REQUIREMENTS_NOT_MET' => 'The evidence is complete, but the observed environment does not satisfy the preregistered environment requirements.',
            default => 'Reproduction has not been established.',
        };
    }

    private function explanation(string $verdict, int $issues, int $warnings, int $failed, int $unknown): string
    {
        return match ($verdict) {
            'REPRODUCED_WITHIN_DECLARED_SCOPE' => 'The verifier reported a bounded reproduction result for the declared run pair and required-match set. This is not a claim of scientific validity or universal reproducibility.',
            'INVALID_EVIDENCE' => "The verifier reported {$issues} issue(s), {$failed} failed check(s), and {$warnings} warning(s). Resolve the reported failures before relying on the result.",
            'INCOMPLETE_EVIDENCE' => "The verifier did not establish reproduction. The report contains {$unknown} unknown check(s), {$issues} issue(s), and {$warnings} warning(s). Missing evidence must remain unknown rather than being treated as a pass.",
            'ACCEPTANCE_CRITERIA_FAILED' => "The evidence package is structurally complete, but one or more preregistered acceptance criteria failed. Preserve the failed result; do not change the sealed threshold after observing the measurement.",
            'ENVIRONMENT_REQUIREMENTS_NOT_MET' => "The evidence package is structurally complete, but at least one declared environment requirement was not met. A different observed runtime or host identifier must not be presented as authenticated physical independence.",
            default => "The verifier did not establish reproduction. There are {$failed} failed check(s), {$unknown} unknown check(s), {$issues} issue(s), and {$warnings} warning(s).",
        };
    }

    private function normalizeFindings(array $findings): array
    {
        $normalized = [];
        foreach ($findings as $index => $finding) {
            if (!is_array($finding)) {
                $normalized[] = [
                    'finding_id' => 'SOURCE-FINDING-' . (string) $index,
                    'code' => 'MALFORMED_SOURCE_FINDING',
                    'path' => null,
                    'details' => ['raw_type' => get_debug_type($finding)],
                ];
                continue;
            }
            $normalized[] = [
                'finding_id' => is_string($finding['id'] ?? null) ? $finding['id'] : 'SOURCE-FINDING-' . (string) $index,
                'code' => is_string($finding['code'] ?? null) ? $finding['code'] : 'UNSPECIFIED_SOURCE_FINDING',
                'path' => is_string($finding['path'] ?? null) ? $finding['path'] : null,
                'details' => is_array($finding['details'] ?? null) ? $finding['details'] : [],
            ];
        }
        return $normalized;
    }

    private function preserveObject(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }
        if (is_object($value)) {
            return get_object_vars($value);
        }
        return ['status' => 'NOT_PROVIDED'];
    }

    private function nextActions(string $verdict, array $failedChecks, array $unknownChecks, array $warnings, array $acceptance): array
    {
        $actions = [];
        if ($verdict === 'INVALID_EVIDENCE') {
            $actions[] = 'Resolve every verifier issue and failed check, then rebuild the evidence bundle and verify it again.';
        } elseif ($verdict !== 'REPRODUCED_WITHIN_DECLARED_SCOPE') {
            $actions[] = 'Collect missing evidence and rerun the verifier; do not convert UNKNOWN or NOT_EVALUATED states into passes.';
        }
        if ($failedChecks !== []) {
            $actions[] = 'Inspect the failed check identifiers and their source issue paths; preserve the failed attempt as evidence.';
        }
        if ($unknownChecks !== []) {
            $actions[] = 'Supply provenance-backed values for unknown checks or explicitly document why the dimension is unavailable.';
        }
        if (($acceptance['status'] ?? null) === 'NOT_EVALUATED' || ($acceptance['status'] ?? null) === 'UNKNOWN') {
            $actions[] = 'Implement and bind a domain-specific acceptance-criteria evaluator before making acceptance claims.';
        }
        if ($verdict === 'ENVIRONMENT_REQUIREMENTS_NOT_MET') {
            $actions[] = 'Preserve the environment assessment and identify which declared dimensions were not met. Do not relabel UNKNOWN or PARTIALLY_KNOWN observations as independent.';
        }
        if (($acceptance['status'] ?? null) === 'HAS_FAILURES') {
            $actions[] = 'Preserve the failed measurements and sealed plan. Investigate the cause; if the protocol must change, create a new plan revision rather than editing the observed threshold.';
        }
        if (($acceptance['status'] ?? null) === 'INDETERMINATE') {
            $actions[] = 'Resolve the uncertainty overlap with better-supported measurements or a preregistered uncertainty model; do not round an indeterminate result into PASS.';
        }
        if ($warnings !== []) {
            $actions[] = 'Review warnings individually; warnings are not silently promoted to successful checks.';
        }
        if ($actions === []) {
            $actions[] = 'Retain the source verifier report and this digest-linked rendering as an immutable evidence pair.';
        }
        return array_values(array_unique($actions));
    }

    private function issue(string $code, ?string $path): array
    {
        return ['code' => $code, 'path' => $path, 'details' => []];
    }
}
