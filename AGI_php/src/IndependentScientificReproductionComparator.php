<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use Throwable;

/**
 * AL-AR04-260 — scientific reproduction orchestration.
 *
 * It composes AL-259 execution-evidence verification with the existing AL-186
 * ReplayPlanValidator, ReproductionComparator, AcceptanceCriteriaEvaluator and
 * ReproducibilityEvidenceVerifier. It deliberately does not implement a
 * second comparator, tolerance engine, artifact resolver, event ledger or
 * authorization system.
 *
 * A successful verdict is bounded to one frozen ReplayPlan and one original /
 * replay pair. It never asserts hypothesis truth or general scientific validity.
 */
final class IndependentScientificReproductionComparator
{
    public const VERSION = 'AL-AR04-260-PHP-0.1.0';
    public const SCHEMA_ID = 'ithink.independent-scientific-reproduction-report';

    public function __construct(
        private readonly IndependentReplayExecutionVerifier $executionVerifier,
        private readonly ReproducibilityEvidenceVerifier $reproducibilityVerifier
    ) {
    }

    /** @param array<string,mixed> $input @return array<string,mixed> */
    public function compare(array $input): array
    {
        foreach (['execution_evidence', 'reproducibility_bundle'] as $field) {
            if (!array_key_exists($field, $input)) {
                return $this->result('INCONCLUSIVE', 'AL260_REQUIRED_FIELD_MISSING', [
                    'field' => $field,
                ]);
            }
        }
        if (!is_array($input['execution_evidence'])
            || !is_array($input['reproducibility_bundle'])) {
            return $this->result('INVALID_EVIDENCE', 'AL260_INPUT_SHAPE_INVALID');
        }

        try {
            // AL-259 is invoked here; a caller-supplied "verified" boolean/report
            // is never accepted as a substitute for the actual verification.
            $execution = $this->executionVerifier->verify($input['execution_evidence']);
        } catch (Throwable $error) {
            return $this->result('INCONCLUSIVE', 'AL260_EXECUTION_VERIFIER_UNAVAILABLE', [
                'exception_type' => $error::class,
            ]);
        }
        if (($execution['status'] ?? null) !== 'AL259_EXECUTION_EVIDENCE_VERIFIED'
            || ($execution['claims']['event_chain_verified'] ?? null) !== true
            || ($execution['claims']['external_checkpoint_verified'] ?? null) !== true
            || ($execution['claims']['approval_scope_and_bindings_verified'] ?? null) !== true
            || ($execution['claims']['target_evidence_verified'] ?? null) !== true
            || ($execution['claims']['isolation_evidence_verified'] ?? null) !== true
            || ($execution['claims']['artifact_evidence_verified'] ?? null) !== true
            || ($execution['claims']['scientific_reproduction_established'] ?? null) !== false
            || ($execution['claims']['knowledge_promoted'] ?? null) !== false) {
            return $this->result('INVALID_EVIDENCE', 'AL260_AL259_EXECUTION_EVIDENCE_NOT_VERIFIED', [
                'execution_verification' => $execution,
            ]);
        }

        $bundle = $input['reproducibility_bundle'];
        $required = [
            'original_record', 'replay_record', 'original_manifest', 'replay_manifest',
            'workflow', 'replay_plan', 'al182_events', 'al182_head_hash', 'artifact_bytes',
        ];
        foreach ($required as $field) {
            if (!array_key_exists($field, $bundle)) {
                return $this->result('INCONCLUSIVE', 'AL260_REPRODUCTION_EVIDENCE_FIELD_MISSING', [
                    'field' => $field,
                    'execution_verification' => $execution,
                ]);
            }
        }

        $original = $this->toArray($bundle['original_record']);
        $replay = $this->toArray($bundle['replay_record']);
        $plan = $this->toArray($bundle['replay_plan']);
        if ($original === null || $replay === null || $plan === null
            || !is_array($bundle['al182_events']) || !array_is_list($bundle['al182_events'])
            || !is_string($bundle['al182_head_hash'])
            || !is_array($bundle['artifact_bytes']) || array_is_list($bundle['artifact_bytes'])) {
            return $this->result('INVALID_EVIDENCE', 'AL260_REPRODUCTION_BUNDLE_SHAPE_INVALID', [
                'execution_verification' => $execution,
            ]);
        }

        $experimentId = $execution['experiment_id'] ?? null;
        if (!is_string($experimentId)
            || ($original['experiment_id'] ?? null) !== $experimentId
            || ($replay['experiment_id'] ?? null) !== $experimentId
            || ($plan['experiment_id'] ?? null) !== $experimentId) {
            return $this->result('INVALID_EVIDENCE', 'AL260_EXPERIMENT_BINDING_MISMATCH', [
                'execution_verification' => $execution,
            ]);
        }

        $events = array_map(fn($event) => $this->toArray($event), $bundle['al182_events']);
        if (in_array(null, $events, true)
            || count($events) !== ($execution['event_count'] ?? null)
            || !hash_equals((string) ($execution['event_head_hash'] ?? ''), $bundle['al182_head_hash'])) {
            return $this->result('INVALID_EVIDENCE', 'AL260_EVENT_HISTORY_BINDING_MISMATCH', [
                'expected_event_count' => $execution['event_count'] ?? null,
                'actual_event_count' => count($events),
                'expected_head_hash' => $execution['event_head_hash'] ?? null,
                'actual_head_hash' => $bundle['al182_head_hash'],
                'execution_verification' => $execution,
            ]);
        }

        $terminalHash = $execution['terminal_event_hash'] ?? null;
        $terminalMatches = array_values(array_filter(
            $events,
            static fn(array $event): bool => ($event['event_hash'] ?? null) === $terminalHash
        ));
        if (!is_string($terminalHash) || count($terminalMatches) !== 1) {
            return $this->result('INVALID_EVIDENCE', 'AL260_TERMINAL_EVENT_NOT_UNIQUELY_BOUND', [
                'execution_verification' => $execution,
            ]);
        }
        $replayRefs = is_array($replay['event_refs'] ?? null) ? $replay['event_refs'] : [];
        $terminalReferencedByReplayRecord = count(array_filter(
            $replayRefs,
            static fn($ref): bool => is_array($ref)
                && ($ref['event_hash'] ?? null) === $terminalHash
        )) === 1;
        if (!$terminalReferencedByReplayRecord) {
            return $this->result('INVALID_EVIDENCE', 'AL260_TERMINAL_EVENT_NOT_BOUND_TO_REPLAY_RECORD', [
                'execution_verification' => $execution,
            ]);
        }
        $terminal = $terminalMatches[0];
        $terminalPayload = $this->toArray($terminal['payload'] ?? null) ?? [];
        $terminalRun = $this->toArray($terminalPayload['al258_run'] ?? null) ?? [];
        if (($terminalRun['decision_id'] ?? null) !== ($execution['execution_id'] ?? null)
            || ($terminal['event_type'] ?? null) !== 'RUN_COMPLETED'
            || ($execution['backend_outcome'] ?? null) !== 'SUCCEEDED') {
            return $this->result('NOT_REPRODUCED', 'AL260_REPLAY_EXECUTION_DID_NOT_COMPLETE_SUCCESSFULLY', [
                'execution_verification' => $execution,
                'terminal_event_type' => $terminal['event_type'] ?? null,
                'backend_outcome' => $execution['backend_outcome'] ?? null,
            ]);
        }

        try {
            // AL-186 owns frozen plan validation, exact artifact-byte checks,
            // pinned comparator profiles, uncertainty and acceptance rules.
            $evidence = $this->reproducibilityVerifier->verify($bundle);
        } catch (Throwable $error) {
            return $this->result('INCONCLUSIVE', 'AL260_REPRODUCIBILITY_VERIFIER_UNAVAILABLE', [
                'exception_type' => $error::class,
                'execution_verification' => $execution,
            ]);
        }

        $verdict = $this->classify($evidence);
        return $this->result($verdict, null, [], [
            'execution_verification' => $execution,
            'reproducibility_evidence' => $evidence,
            'scope' => [
                'experiment_id' => $experimentId,
                'original_run_id' => $original['run_id'] ?? null,
                'replay_run_id' => $replay['run_id'] ?? null,
                'replay_plan_id' => $plan['plan_id'] ?? null,
                'replay_plan_revision' => $plan['revision'] ?? null,
                'replay_plan_sha256' => $plan['plan_sha256'] ?? null,
                'event_head_hash' => $execution['event_head_hash'],
                'terminal_event_hash' => $terminalHash,
            ],
        ]);
    }

    private function classify(array $evidence): string
    {
        // AL-186 currently places a determinate required-match MISMATCH in its
        // issues list. Preserve that as a scientific failure, not malformed
        // evidence, only when every other structural check is positive.
        $comparison = is_array($evidence['required_match_comparisons'] ?? null)
            ? $evidence['required_match_comparisons'] : [];
        $reports = is_array($comparison['reports'] ?? null) ? $comparison['reports'] : [];
        $issues = is_array($evidence['issues'] ?? null) ? $evidence['issues'] : [];
        $onlyDeterminateMatchFailures = $issues !== [];
        foreach ($issues as $issue) {
            $onlyDeterminateMatchFailures = $onlyDeterminateMatchFailures
                && is_array($issue)
                && ($issue['code'] ?? null) === 'REQUIRED_MATCH_NOT_SATISFIED';
        }
        $allComparisonResultsDeterminate = $reports !== [];
        $matched = 0;
        $mismatched = 0;
        foreach ($reports as $item) {
            $status = is_array($item) ? ($item['status'] ?? null) : null;
            $allComparisonResultsDeterminate = $allComparisonResultsDeterminate
                && in_array($status, ['MATCH', 'MISMATCH'], true)
                && (is_array($item['issues'] ?? null) ? $item['issues'] : []) === [];
            $matched += $status === 'MATCH' ? 1 : 0;
            $mismatched += $status === 'MISMATCH' ? 1 : 0;
        }
        $structuralChecks = [
            'original_record_valid', 'replay_record_valid',
            'original_manifest_valid', 'replay_manifest_valid',
            'workflow_valid', 'workflow_definition_digest_valid',
            'replay_plan_valid', 'record_links_valid', 'manifest_digests_valid',
            'artifact_bytes_verified', 'al182_history_valid',
            'plan_event_references_valid', 'record_event_references_valid',
            'original_record_head_matches_event_refs', 'replay_record_head_matches_event_refs',
            'plan_preregistered_before_replay', 'plan_created_after_original',
            'environment_assessment_available', 'environment_requirements_satisfied',
        ];
        $allOtherStructureValid = true;
        foreach ($structuralChecks as $check) {
            $allOtherStructureValid = $allOtherStructureValid
                && (($evidence['checks'][$check] ?? false) === true);
        }
        if ($onlyDeterminateMatchFailures && $allComparisonResultsDeterminate && $allOtherStructureValid) {
            return $matched > 0 ? 'PARTIAL' : 'NOT_REPRODUCED';
        }
        if (($evidence['status'] ?? null) === 'REPRODUCIBILITY_EVIDENCE_INVALID') {
            return 'INVALID_EVIDENCE';
        }
        if (($evidence['status'] ?? null) !== 'REPRODUCIBILITY_EVIDENCE_COMPLETE') {
            return 'INCONCLUSIVE';
        }
        if (($evidence['assessment'] ?? null) === 'REPRODUCED_WITHIN_DECLARED_REQUIRED_MATCHES'
            && ($evidence['claims']['reproduction_established'] ?? null) === true
            && ($evidence['claims']['scientific_validity_verified'] ?? null) === false
            && ($evidence['claims']['universal_reproducibility_proven'] ?? null) === false) {
            return 'REPRODUCED';
        }

        $acceptance = $evidence['acceptance_criteria'] ?? [];
        $results = is_array($acceptance['results'] ?? null) ? $acceptance['results'] : [];
        $passed = 0;
        $failed = 0;
        $indeterminate = 0;
        foreach ($results as $item) {
            $status = is_array($item) ? ($item['status'] ?? null) : null;
            if ($status === 'PASS') {
                $passed++;
            } elseif ($status === 'FAIL') {
                $failed++;
            } else {
                $indeterminate++;
            }
        }
        if ($passed > 0 && $failed > 0 && $indeterminate === 0) {
            return 'PARTIAL';
        }
        if ($failed > 0 && $passed === 0 && $indeterminate === 0) {
            return 'NOT_REPRODUCED';
        }
        if (($evidence['assessment'] ?? null) === 'ACCEPTANCE_CRITERIA_FAILED'
            && $failed > 0 && $indeterminate === 0) {
            return $passed > 0 ? 'PARTIAL' : 'NOT_REPRODUCED';
        }
        return 'INCONCLUSIVE';
    }

    private function result(
        string $verdict,
        ?string $error,
        array $details,
        array $evidence = []
    ): array {
        $executionVerification = $evidence['execution_verification']
            ?? $details['execution_verification']
            ?? null;
        $report = [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => '1.0.0',
            'comparator_version' => self::VERSION,
            'verdict' => $verdict,
            'error' => $error,
            'details' => $details,
            'evidence' => $evidence,
            'claims' => [
                'execution_evidence_verified' => ($executionVerification['status'] ?? null) === 'AL259_EXECUTION_EVIDENCE_VERIFIED',
                'reproduction_established_within_declared_scope' => $verdict === 'REPRODUCED',
                'scientific_validity_verified' => false,
                'hypothesis_truth_established' => false,
                'universal_reproducibility_proven' => false,
                'knowledge_promoted' => false,
                'authorization_granted' => false,
                'execution_performed_by_comparator' => false,
            ],
        ];
        try {
            $report['report_sha256'] = hash('sha256', ReplayPlanValidator::canonicalJson($report));
        } catch (Throwable) {
            // No digest is emitted if canonicalization itself fails.
        }
        return $report;
    }

    private function toArray(mixed $value): ?array
    {
        if (is_object($value)) {
            $value = get_object_vars($value);
        }
        return is_array($value) ? $value : null;
    }
}
