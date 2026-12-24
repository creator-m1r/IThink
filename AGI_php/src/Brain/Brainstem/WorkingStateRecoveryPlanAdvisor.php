<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

/**
 * Produces an evidence-bound, non-authorizing assessment of possible
 * Working State rollback targets. It never restores or selects a target.
 */
final class WorkingStateRecoveryPlanAdvisor
{
    /**
     * @param array<string,mixed> $historyReport Exact output of the history verifier.
     * @param array<string,mixed> $policy
     * @return array<string,mixed>
     */
    public function assess(array $historyReport, string $expectedSystemId, array $policy = []): array
    {
        if (trim($expectedSystemId) === '') {
            throw new \InvalidArgumentException('RECOVERY_ASSESSMENT_SYSTEM_ID_INVALID');
        }
        $maxStateRollback = $policy['max_rollback_state_versions'] ?? 100;
        $maxCycleRollback = $policy['max_rollback_cycles'] ?? 10;
        $requireComplete = $policy['require_complete_history'] ?? true;
        if (!is_int($maxStateRollback) || $maxStateRollback < 0
            || !is_int($maxCycleRollback) || $maxCycleRollback < 0
            || !is_bool($requireComplete)) {
            throw new \InvalidArgumentException('RECOVERY_ASSESSMENT_POLICY_INVALID');
        }

        $findings = [];
        $reportStatus = $historyReport['status'] ?? null;
        $coverageComplete = ($historyReport['coverage_complete'] ?? false) === true;
        $systemId = $historyReport['system_id'] ?? null;
        $revisions = $historyReport['verified_revisions'] ?? [];

        if (!is_string($reportStatus) || !in_array($reportStatus, ['VERIFIED_COMPLETE', 'INCOMPLETE_HISTORY'], true)) {
            $findings[] = ['code' => 'HISTORY_NOT_VERIFIED', 'severity' => 'BLOCKING', 'observed_status' => $reportStatus];
        }
        if (!is_string($systemId) || !hash_equals($expectedSystemId, $systemId)) {
            $findings[] = ['code' => 'SYSTEM_ID_MISMATCH', 'severity' => 'BLOCKING'];
        }
        if (!is_array($revisions) || $revisions === []) {
            $findings[] = ['code' => 'NO_VERIFIED_CHECKPOINT_CANDIDATES', 'severity' => 'BLOCKING'];
            $revisions = [];
        }
        if ($requireComplete && !$coverageComplete) {
            $findings[] = ['code' => 'HISTORY_COVERAGE_INCOMPLETE', 'severity' => 'BLOCKING'];
        } elseif (!$coverageComplete) {
            $findings[] = ['code' => 'PARTIAL_HISTORY_REQUIRES_OWNER_REVIEW', 'severity' => 'REVIEW'];
        }

        $normalized = [];
        $lastVersion = null;
        $lastStateVersion = null;
        $lastCycle = null;
        foreach ($revisions as $index => $revision) {
            if (!is_array($revision)
                || !is_int($revision['version_no'] ?? null)
                || $revision['version_no'] < 1
                || !is_int($revision['state_version'] ?? null)
                || $revision['state_version'] < 0
                || !is_int($revision['cycle'] ?? null)
                || $revision['cycle'] < 0
                || !is_string($revision['state_sha256'] ?? null)
                || preg_match('/^[a-f0-9]{64}$/D', $revision['state_sha256']) !== 1) {
                $findings[] = ['code' => 'VERIFIED_REVISION_METADATA_INVALID', 'severity' => 'BLOCKING', 'revision_index' => $index];
                continue;
            }
            if ($lastVersion !== null && $revision['version_no'] !== $lastVersion + 1) {
                $findings[] = ['code' => 'VERIFIED_REVISION_SEQUENCE_INVALID', 'severity' => 'BLOCKING', 'revision_index' => $index];
            }
            if ($lastStateVersion !== null && $revision['state_version'] < $lastStateVersion) {
                $findings[] = ['code' => 'VERIFIED_STATE_VERSION_REGRESSION', 'severity' => 'BLOCKING', 'revision_index' => $index];
            }
            if ($lastCycle !== null && $revision['cycle'] < $lastCycle) {
                $findings[] = ['code' => 'VERIFIED_CYCLE_REGRESSION', 'severity' => 'BLOCKING', 'revision_index' => $index];
            }
            $normalized[] = $revision;
            $lastVersion = $revision['version_no'];
            $lastStateVersion = $revision['state_version'];
            $lastCycle = $revision['cycle'];
        }

        $blocking = count(array_filter($findings, static fn (array $finding): bool => $finding['severity'] === 'BLOCKING'));
        $current = $normalized === [] ? null : $normalized[array_key_last($normalized)];
        $candidates = [];
        if ($blocking === 0 && $current !== null) {
            foreach ($normalized as $revision) {
                if ($revision['version_no'] >= $current['version_no']) {
                    continue;
                }
                $stateDelta = $current['state_version'] - $revision['state_version'];
                $cycleDelta = $current['cycle'] - $revision['cycle'];
                $reasons = [];
                if ($stateDelta > $maxStateRollback) {
                    $reasons[] = 'STATE_ROLLBACK_LIMIT_EXCEEDED';
                }
                if ($cycleDelta > $maxCycleRollback) {
                    $reasons[] = 'CYCLE_ROLLBACK_LIMIT_EXCEEDED';
                }
                $eligible = $reasons === [];
                $candidates[] = [
                    'revision_no' => $revision['version_no'],
                    'state_version' => $revision['state_version'],
                    'cycle' => $revision['cycle'],
                    'state_sha256' => $revision['state_sha256'],
                    'rollback_state_versions' => $stateDelta,
                    'rollback_cycles' => $cycleDelta,
                    'eligible_for_owner_review' => $eligible,
                    'rejection_reasons' => $reasons,
                    'automatic_restore_permitted' => false,
                ];
            }
            usort($candidates, static fn (array $a, array $b): int => $b['revision_no'] <=> $a['revision_no']);
        }

        $eligibleCount = count(array_filter($candidates, static fn (array $candidate): bool => $candidate['eligible_for_owner_review']));
        $blocking = count(array_filter($findings, static fn (array $finding): bool => $finding['severity'] === 'BLOCKING'));
        $review = count(array_filter($findings, static fn (array $finding): bool => $finding['severity'] === 'REVIEW'));
        $status = $blocking > 0
            ? 'ASSESSMENT_BLOCKED'
            : ($eligibleCount === 0 ? 'NO_ELIGIBLE_RECOVERY_CANDIDATES' : ($review > 0 ? 'OWNER_REVIEW_REQUIRED' : 'CANDIDATES_READY_FOR_OWNER_REVIEW'));

        return [
            'format' => 'working-state-recovery-assessment/1',
            'status' => $status,
            'system_id' => $expectedSystemId,
            'source_history_status' => $reportStatus,
            'source_history_coverage_complete' => $coverageComplete,
            'source_history_report_sha256' => UnifiedCanonical::sha256($historyReport),
            'current_checkpoint' => $current === null ? null : [
                'revision_no' => $current['version_no'],
                'state_version' => $current['state_version'],
                'cycle' => $current['cycle'],
                'state_sha256' => $current['state_sha256'],
            ],
            'policy' => [
                'max_rollback_state_versions' => $maxStateRollback,
                'max_rollback_cycles' => $maxCycleRollback,
                'require_complete_history' => $requireComplete,
            ],
            'candidate_count' => count($candidates),
            'eligible_candidate_count' => $eligibleCount,
            'candidates_ranked_newest_first' => $candidates,
            'findings' => $findings,
            'recovery_point_selected' => false,
            'restore_performed' => false,
            'memory_mutation_performed' => false,
            'authorization_granted' => false,
            'owner_confirmation_required' => true,
        ];
    }
}
