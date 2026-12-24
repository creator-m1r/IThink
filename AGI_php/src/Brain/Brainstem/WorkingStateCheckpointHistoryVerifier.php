<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * Verifies append-only revisions of the canonical Unified Working State record.
 *
 * The verifier consumes exact immutable revisions supplied by Memory Core. It
 * does not restore state, select a recovery point, repair a link, or mutate data.
 */
final class WorkingStateCheckpointHistoryVerifier
{
    /**
     * @param list<array{version_no:int,content_hash:string,content:array<string,mixed>}> $revisions
     * @return array<string,mixed>
     */
    public function inspect(array $revisions, int $expectedCurrentVersion, bool $coverageComplete = true): array
    {
        $findings = [];
        if ($expectedCurrentVersion < 1) {
            return $this->report('INVALID_HISTORY_METADATA', [], [[
                'code' => 'EXPECTED_CURRENT_VERSION_INVALID', 'severity' => 'BLOCKING',
            ]], $coverageComplete, $expectedCurrentVersion);
        }

        $expectedVersion = null;
        $systemId = null;
        $previousSnapshotHash = null;
        $previousStateVersion = null;
        $previousCycle = null;
        $verified = [];

        foreach ($revisions as $index => $revision) {
            if (!is_array($revision)
                || !is_int($revision['version_no'] ?? null)
                || $revision['version_no'] < 1
                || !is_string($revision['content_hash'] ?? null)
                || preg_match('/^[a-f0-9]{64}$/D', $revision['content_hash']) !== 1
                || !is_array($revision['content'] ?? null)) {
                $findings[] = ['code' => 'REVISION_METADATA_INVALID', 'severity' => 'BLOCKING', 'revision_index' => $index];
                continue;
            }

            $versionNo = $revision['version_no'];
            if ($expectedVersion !== null && $versionNo !== $expectedVersion + 1) {
                $findings[] = [
                    'code' => $versionNo <= $expectedVersion ? 'REVISION_ORDER_OR_DUPLICATE' : 'REVISION_NUMBER_GAP',
                    'severity' => 'BLOCKING',
                    'expected_version_no' => $expectedVersion + 1,
                    'observed_version_no' => $versionNo,
                ];
            }
            if ($expectedVersion === null && $coverageComplete && $versionNo !== 1) {
                $findings[] = [
                    'code' => 'INITIAL_REVISION_MISSING',
                    'severity' => 'BLOCKING',
                    'expected_version_no' => 1,
                    'observed_version_no' => $versionNo,
                ];
            }
            $expectedVersion = $versionNo;

            $snapshot = $revision['content'];
            try {
                $recordHash = hash('sha256', MemoryRepository::encodeCanonical($snapshot));
            } catch (\Throwable) {
                $recordHash = '';
            }
            if (!hash_equals($revision['content_hash'], $recordHash)) {
                $findings[] = ['code' => 'REVISION_CONTENT_HASH_MISMATCH', 'severity' => 'BLOCKING', 'version_no' => $versionNo];
            }

            $snapshotHash = $snapshot['state_sha256'] ?? null;
            $payload = $snapshot;
            unset($payload['state_sha256']);
            $snapshotValid = ($snapshot['format'] ?? null) === UnifiedWorkingState::FORMAT
                && is_string($snapshot['system_id'] ?? null)
                && trim($snapshot['system_id']) !== ''
                && is_int($snapshot['state_version'] ?? null)
                && $snapshot['state_version'] >= 0
                && is_int($snapshot['cycle'] ?? null)
                && $snapshot['cycle'] >= 0
                && (is_null($snapshot['previous_state_sha256'] ?? null)
                    || (is_string($snapshot['previous_state_sha256'])
                        && preg_match('/^[a-f0-9]{64}$/D', $snapshot['previous_state_sha256']) === 1))
                && is_string($snapshotHash)
                && preg_match('/^[a-f0-9]{64}$/D', $snapshotHash) === 1
                && hash_equals($snapshotHash, UnifiedCanonical::sha256($payload));
            if (!$snapshotValid) {
                $findings[] = ['code' => 'CHECKPOINT_SNAPSHOT_INVALID_OR_HASH_MISMATCH', 'severity' => 'BLOCKING', 'version_no' => $versionNo];
                continue;
            }

            if ($systemId === null) {
                $systemId = $snapshot['system_id'];
            } elseif ($snapshot['system_id'] !== $systemId) {
                $findings[] = ['code' => 'CHECKPOINT_SYSTEM_ID_CHANGED', 'severity' => 'BLOCKING', 'version_no' => $versionNo];
            }

            if ($versionNo === 1 && $snapshot['previous_state_sha256'] !== null) {
                $findings[] = ['code' => 'GENESIS_PREVIOUS_HASH_NOT_NULL', 'severity' => 'BLOCKING', 'version_no' => $versionNo];
            } elseif ($previousSnapshotHash !== null
                && !hash_equals($previousSnapshotHash, (string) ($snapshot['previous_state_sha256'] ?? ''))) {
                $findings[] = [
                    'code' => 'PREVIOUS_CHECKPOINT_HASH_LINK_MISMATCH',
                    'severity' => 'BLOCKING',
                    'version_no' => $versionNo,
                    'expected_previous_state_sha256' => $previousSnapshotHash,
                    'observed_previous_state_sha256' => $snapshot['previous_state_sha256'] ?? null,
                ];
            }

            if ($previousStateVersion !== null && $snapshot['state_version'] < $previousStateVersion) {
                $findings[] = ['code' => 'STATE_VERSION_REGRESSION', 'severity' => 'BLOCKING', 'version_no' => $versionNo];
            }
            if ($previousCycle !== null && $snapshot['cycle'] < $previousCycle) {
                $findings[] = ['code' => 'CYCLE_NUMBER_REGRESSION', 'severity' => 'BLOCKING', 'version_no' => $versionNo];
            }
            if ($previousCycle !== null && $snapshot['cycle'] > $previousCycle
                && $snapshot['state_version'] <= $previousStateVersion) {
                $findings[] = ['code' => 'CYCLE_ADVANCED_WITHOUT_STATE_VERSION_ADVANCE', 'severity' => 'BLOCKING', 'version_no' => $versionNo];
            }

            $previousSnapshotHash = $snapshotHash;
            $previousStateVersion = $snapshot['state_version'];
            $previousCycle = $snapshot['cycle'];
            $verified[] = [
                'version_no' => $versionNo,
                'state_version' => $snapshot['state_version'],
                'cycle' => $snapshot['cycle'],
                'state_sha256' => $snapshotHash,
                'previous_state_sha256' => $snapshot['previous_state_sha256'],
            ];
        }

        if ($revisions === []) {
            $findings[] = ['code' => 'CHECKPOINT_HISTORY_EMPTY', 'severity' => 'BLOCKING'];
        } elseif ($expectedVersion !== $expectedCurrentVersion) {
            $findings[] = [
                'code' => 'LATEST_REVISION_VERSION_MISMATCH',
                'severity' => 'BLOCKING',
                'expected_current_version' => $expectedCurrentVersion,
                'observed_last_version' => $expectedVersion,
            ];
        }

        if (!$coverageComplete) {
            $findings[] = [
                'code' => 'HISTORY_PREFIX_NOT_INCLUDED',
                'severity' => 'REVIEW',
                'first_observed_version' => $revisions[0]['version_no'] ?? null,
                'expected_current_version' => $expectedCurrentVersion,
            ];
        }

        return $this->report(null, $verified, $findings, $coverageComplete, $expectedCurrentVersion, $systemId);
    }

    /** @param list<array<string,mixed>> $verified @param list<array<string,mixed>> $findings */
    private function report(
        ?string $forcedStatus,
        array $verified,
        array $findings,
        bool $coverageComplete,
        int $expectedCurrentVersion,
        ?string $systemId = null
    ): array {
        $blocking = count(array_filter($findings, static fn (array $finding): bool => $finding['severity'] === 'BLOCKING'));
        $review = count(array_filter($findings, static fn (array $finding): bool => $finding['severity'] === 'REVIEW'));
        usort($findings, static fn (array $a, array $b): int =>
            [$a['code'], $a['version_no'] ?? -1, $a['revision_index'] ?? -1]
            <=> [$b['code'], $b['version_no'] ?? -1, $b['revision_index'] ?? -1]
        );
        $status = $forcedStatus ?? ($blocking > 0
            ? 'HISTORY_DISCREPANCY'
            : (!$coverageComplete ? 'INCOMPLETE_HISTORY' : ($review > 0 ? 'OWNER_REVIEW_REQUIRED' : 'VERIFIED_COMPLETE')));
        return [
            'format' => 'working-state-checkpoint-history-report/1',
            'status' => $status,
            'system_id' => $systemId,
            'expected_current_version' => $expectedCurrentVersion,
            'verified_revision_count' => count($verified),
            'coverage_complete' => $coverageComplete,
            'verified_revisions' => $verified,
            'findings' => $findings,
            'mutation_performed' => false,
            'restore_performed' => false,
            'recovery_point_selected' => false,
            'authorization_granted' => false,
        ];
    }
}
