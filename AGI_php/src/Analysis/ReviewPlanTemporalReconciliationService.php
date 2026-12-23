<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-80 — deterministic, read-only temporal comparison of historical
 * governed review plans with a newly prepared route-plan observation.
 *
 * A difference is evidence of changed representations, not proof of causation,
 * scientific invalidity, or authorization to revise or dispatch a plan.
 */
final class ReviewPlanTemporalReconciliationService
{
    public const SCHEMA_VERSION = '1.0.0';
    public const DEFAULT_MAX_COMPARISONS = 1000;
    public const MAX_COMPARISONS = 9999;
    public const MAX_OBLIGATIONS = 10000;
    public const MAX_REGISTRY_ENTRIES = 50000;
    public const DEFAULT_MAX_TOTAL_BYTES = 67108864;
    public const MAX_TOTAL_BYTES = 536870912;

    /**
     * @param array<string,mixed> $catalog
     * @param array<string,mixed> $currentRoutePlan
     * @return array<string,mixed>
     */
    public function reconcile(
        array $catalog,
        array $currentRoutePlan,
        int $maxComparisons = self::DEFAULT_MAX_COMPARISONS,
        int $maxTotalBytes = self::DEFAULT_MAX_TOTAL_BYTES
    ): array {
        if ($maxComparisons < 1 || $maxComparisons > self::MAX_COMPARISONS) {
            throw new InvalidArgumentException('AL27280_COMPARISON_LIMIT_INVALID');
        }
        if ($maxTotalBytes < 1 || $maxTotalBytes > self::MAX_TOTAL_BYTES) {
            throw new InvalidArgumentException('AL27280_BYTE_BUDGET_INVALID');
        }
        $this->assertRoutePlan($currentRoutePlan, 'AL27280_CURRENT_ROUTE_PLAN_INVALID');

        $revisions = $catalog['revisions'] ?? null;
        if (!is_array($revisions) || !array_is_list($revisions)) {
            throw new InvalidArgumentException('AL27280_CATALOG_REVISIONS_INVALID');
        }

        $currentPlanJson = MemoryRepository::encodeCanonical($currentRoutePlan);
        $currentPlanBytes = strlen($currentPlanJson);
        $currentPlanHash = hash('sha256', $currentPlanJson);
        $currentPolicy = $currentRoutePlan['routing_policy_snapshot'];
        $currentObligations = $this->indexObligations($currentRoutePlan['obligations']);

        $comparisons = [];
        $diagnostics = [];
        $processed = 0;
        $visited = 0;
        $skipped = 0;
        $bytesExamined = $currentPlanBytes;
        $truncated = count($revisions) > $maxComparisons
            || (($catalog['status'] ?? null) === 'REVIEW_PLAN_CATALOG_TRUNCATED')
            || $currentPlanBytes > $maxTotalBytes;
        if ($currentPlanBytes > $maxTotalBytes) {
            $diagnostics[] = [
                'code' => 'TEMPORAL_RECONCILIATION_BYTE_BUDGET_EXCEEDED',
                'current_route_plan_bytes' => $currentPlanBytes,
                'max_total_bytes' => $maxTotalBytes,
            ];
        }

        foreach ($revisions as $revision) {
            if ($visited >= $maxComparisons || $bytesExamined > $maxTotalBytes) {
                $truncated = true;
                break;
            }
            $visited++;
            if (!is_array($revision)
                || ($revision['verification'] ?? null) !== 'VERIFIED'
                || !is_array($revision['route_plan'] ?? null)
                || !is_array($revision['object_ref'] ?? null)
                || !is_string($revision['record_id'] ?? null)
                || !is_int($revision['revision_id'] ?? null)
                || $revision['revision_id'] < 1
                || count($revision['object_ref']) !== 4
                || ($revision['object_ref']['owner_id'] ?? null) !== 'memory_core'
                || ($revision['object_ref']['object_type'] ?? null) !== ReviewPlanPersistenceService::RECORD_TYPE
                || ($revision['object_ref']['stable_id'] ?? null) !== $revision['record_id']
                || ($revision['object_ref']['revision_id'] ?? null) !== $revision['revision_id']
                || !is_string($revision['content_hash'] ?? null)
                || preg_match('/\A[a-f0-9]{64}\z/', $revision['content_hash']) !== 1
                || !is_string($revision['plan_sha256'] ?? null)
                || preg_match('/\A[a-f0-9]{64}\z/', $revision['plan_sha256']) !== 1
                || !hash_equals($revision['plan_sha256'], hash('sha256', MemoryRepository::encodeCanonical($revision['route_plan'])))) {
                $skipped++;
                $diagnostics[] = [
                    'code' => 'HISTORICAL_ROUTE_REVISION_NOT_VERIFIED_OR_NOT_EXPOSED',
                    'record_id' => is_string($revision['record_id'] ?? null) ? $revision['record_id'] : null,
                    'revision_id' => is_int($revision['revision_id'] ?? null) ? $revision['revision_id'] : null,
                ];
                continue;
            }

            $historicalPlan = $revision['route_plan'];
            $historicalPlanBytes = strlen(MemoryRepository::encodeCanonical($historicalPlan));
            if ($bytesExamined + $historicalPlanBytes > $maxTotalBytes) {
                $truncated = true;
                $diagnostics[] = [
                    'code' => 'TEMPORAL_RECONCILIATION_BYTE_BUDGET_EXCEEDED',
                    'record_id' => $revision['record_id'] ?? null,
                    'revision_id' => $revision['revision_id'] ?? null,
                    'bytes_examined' => $bytesExamined,
                    'next_plan_bytes' => $historicalPlanBytes,
                    'max_total_bytes' => $maxTotalBytes,
                ];
                break;
            }
            $bytesExamined += $historicalPlanBytes;
            try {
                $this->assertRoutePlan($historicalPlan, 'AL27280_HISTORICAL_ROUTE_PLAN_INVALID');
                $historicalObligations = $this->indexObligations($historicalPlan['obligations']);
            } catch (InvalidArgumentException $error) {
                $skipped++;
                $diagnostics[] = [
                    'code' => 'HISTORICAL_ROUTE_PLAN_SCHEMA_INVALID',
                    'record_id' => $revision['record_id'] ?? null,
                    'revision_id' => $revision['revision_id'] ?? null,
                    'reason' => $error->getMessage(),
                ];
                continue;
            }

            $comparison = $this->comparePlans(
                $revision,
                $historicalPlan,
                $historicalObligations,
                $currentRoutePlan,
                $currentObligations,
                $currentPolicy,
                $currentPlanHash
            );
            $comparisons[] = $comparison;
            $processed++;
        }

        usort($comparisons, static fn(array $a, array $b): int =>
            [$a['historical_object_ref']['stable_id'], $a['historical_object_ref']['revision_id']]
            <=> [$b['historical_object_ref']['stable_id'], $b['historical_object_ref']['revision_id']]
        );
        usort($diagnostics, static fn(array $a, array $b): int => $a <=> $b);

        $changed = count(array_filter(
            $comparisons,
            static fn(array $item): bool => $item['status'] === 'CHANGES_DETECTED'
        ));
        $unchanged = count(array_filter(
            $comparisons,
            static fn(array $item): bool => $item['status'] === 'UNCHANGED'
        ));
        $catalogComplete = in_array(
            $catalog['status'] ?? null,
            ['REVIEW_PLAN_CATALOG_COMPLETE', 'REVIEW_PLAN_CATALOG_WITH_FINDINGS'],
            true
        ) && ($catalog['scope']['truncated'] ?? false) !== true;
        $complete = $catalogComplete && !$truncated && $skipped === 0;

        return [
            'schema_version' => self::SCHEMA_VERSION,
            'status' => !$complete
                ? 'TEMPORAL_RECONCILIATION_INCOMPLETE'
                : ($changed > 0
                    ? 'TEMPORAL_RECONCILIATION_COMPLETE_WITH_CHANGES'
                    : 'TEMPORAL_RECONCILIATION_COMPLETE_UNCHANGED'),
            'comparison_scope' => [
                'historical_catalog_status' => $catalog['status'] ?? 'UNKNOWN',
                'max_comparisons' => $maxComparisons,
                'max_total_bytes' => $maxTotalBytes,
                'bytes_examined' => $bytesExamined,
                'truncated' => $truncated,
                'catalog_complete' => $catalogComplete,
            ],
            'current_observation' => [
                'route_plan_sha256' => $currentPlanHash,
                'assessment_digest' => $currentRoutePlan['assessment_digest'],
                'routing_policy_digest' => $currentRoutePlan['routing_policy_digest'],
                'route_plan_status' => $currentRoutePlan['status'],
            ],
            'counts' => [
                'historical_revisions_examined' => $visited,
                'historical_revisions_compared' => $processed,
                'historical_revisions_skipped' => $skipped,
                'changed' => $changed,
                'unchanged' => $unchanged,
                'diagnostics' => count($diagnostics),
            ],
            'comparisons' => $comparisons,
            'diagnostics' => $diagnostics,
            'interpretation_boundary' => [
                'differences_are_causal_proof' => false,
                'scientific_validation' => 'NOT_PERFORMED',
                'claim_truth_changed' => false,
                'historical_plan_mutated' => false,
                'canonical_head_selected' => false,
                'review_dispatch' => 'NOT_DISPATCHED',
                'human_approval' => 'NOT_REQUESTED',
                'execution_authorized' => false,
                'canonical_promotion' => 'NOT_AUTHORIZED',
                'persistence' => 'NOT_ATTEMPTED',
            ],
        ];
    }

    /**
     * @param array<string,mixed> $revision
     * @param array<string,mixed> $historicalPlan
     * @param array<string,array<string,mixed>> $historicalObligations
     * @param array<string,mixed> $currentPlan
     * @param array<string,array<string,mixed>> $currentObligations
     * @param array<string,mixed> $currentPolicy
     * @return array<string,mixed>
     */
    private function comparePlans(
        array $revision,
        array $historicalPlan,
        array $historicalObligations,
        array $currentPlan,
        array $currentObligations,
        array $currentPolicy,
        string $currentPlanHash
    ): array {
        $historicalPolicy = $historicalPlan['routing_policy_snapshot'];
        $dimensions = [];
        $details = [];

        if ($historicalPlan['assessment_digest'] !== $currentPlan['assessment_digest']) {
            $dimensions[] = 'ASSESSMENT_BASIS_DIGEST_CHANGED';
            $details['assessment'] = [
                'historical_digest' => $historicalPlan['assessment_digest'],
                'current_digest' => $currentPlan['assessment_digest'],
            ];
        }

        if ($historicalPlan['routing_policy_digest'] !== $currentPlan['routing_policy_digest']) {
            $dimensions[] = 'ROUTING_POLICY_DIGEST_CHANGED';
        }

        $ownerDiff = $this->compareRegistry(
            $historicalPolicy['owner_directory'],
            $currentPolicy['owner_directory']
        );
        $competencyDiff = $this->compareRegistry(
            $historicalPolicy['competency_registry'],
            $currentPolicy['competency_registry']
        );
        if ($ownerDiff['changed'] || $ownerDiff['added'] || $ownerDiff['removed']) {
            $dimensions[] = 'OWNER_DIRECTORY_CHANGED';
            $details['owner_directory'] = $ownerDiff;
        }
        if ($competencyDiff['changed'] || $competencyDiff['added'] || $competencyDiff['removed']) {
            $dimensions[] = 'COMPETENCY_REGISTRY_CHANGED';
            $details['competency_registry'] = $competencyDiff;
        }

        $unroutableDiff = $this->compareUnroutable(
            $historicalPlan['unroutable_dossiers'],
            $currentPlan['unroutable_dossiers']
        );
        if ($unroutableDiff['added'] !== [] || $unroutableDiff['removed'] !== [] || $unroutableDiff['changed'] !== []) {
            $dimensions[] = 'UNROUTABLE_DOSSIERS_CHANGED';
            $details['unroutable_dossiers'] = $unroutableDiff;
        }

        $obligationDiff = $this->compareObligations($historicalObligations, $currentObligations);
        if ($obligationDiff['added'] !== [] || $obligationDiff['removed'] !== []) {
            $dimensions[] = 'OBLIGATION_SET_CHANGED';
        }
        if ($obligationDiff['modified'] !== []) {
            $dimensions[] = 'OBLIGATION_DETAILS_CHANGED';
        }
        if ($obligationDiff['target_content_changed'] !== []) {
            $dimensions[] = 'TARGET_CONTENT_CHANGED';
        }
        if ($obligationDiff['assignment_changed'] !== []) {
            $dimensions[] = 'REVIEW_ASSIGNMENT_CHANGED';
        }
        if ($obligationDiff['impact_paths_changed'] !== []) {
            $dimensions[] = 'DEPENDENCY_PATHS_CHANGED';
        }
        if ($obligationDiff['status_changed'] !== []) {
            $dimensions[] = 'OBLIGATION_READINESS_CHANGED';
        }
        if ($obligationDiff['added'] !== [] || $obligationDiff['removed'] !== []
            || $obligationDiff['modified'] !== [] || $obligationDiff['target_content_changed'] !== []
            || $obligationDiff['assignment_changed'] !== [] || $obligationDiff['impact_paths_changed'] !== []
            || $obligationDiff['status_changed'] !== []) {
            $details['obligations'] = $obligationDiff;
        }

        if ($historicalPlan['status'] !== $currentPlan['status']) {
            $dimensions[] = 'ROUTE_PLAN_STATUS_CHANGED';
            $details['route_status'] = [
                'historical' => $historicalPlan['status'],
                'current' => $currentPlan['status'],
            ];
        }

        $dimensions = array_values(array_unique($dimensions));
        sort($dimensions, SORT_STRING);
        $historicalPlanHash = hash('sha256', MemoryRepository::encodeCanonical($historicalPlan));
        $identity = [
            'historical_object_ref' => $revision['object_ref'],
            'historical_content_hash' => $revision['content_hash'],
            'current_route_plan_sha256' => $currentPlanHash,
            'schema_version' => self::SCHEMA_VERSION,
        ];

        return [
            'reconciliation_id' => 'TRR-' . hash('sha256', MemoryRepository::encodeCanonical($identity)),
            'historical_object_ref' => $revision['object_ref'],
            'historical_record_id' => $revision['record_id'],
            'historical_revision_id' => $revision['revision_id'],
            'historical_content_hash' => $revision['content_hash'],
            'historical_plan_sha256' => $historicalPlanHash,
            'historical_created_at' => $revision['version_created_at'] ?? null,
            'historical_created_by' => $revision['version_created_by'] ?? null,
            'historical_change_reason' => $revision['change_reason'] ?? null,
            'current_route_plan_sha256' => $currentPlanHash,
            'dimensions_changed' => $dimensions,
            'status' => $dimensions === [] ? 'UNCHANGED' : 'CHANGES_DETECTED',
            'change_details' => $details,
            'interpretation' => 'OBSERVED_DIFFERENCE_ONLY_CAUSATION_NOT_ESTABLISHED',
            'follow_up' => $dimensions === [] ? 'NO_DIFFERENCE_DETECTED' : 'HUMAN_REVIEW_RECOMMENDED',
        ];
    }

    /**
     * @param array<string,mixed> $plan
     */
    private function assertRoutePlan(array $plan, string $errorCode): void
    {
        if (!in_array($plan['status'] ?? null, ['REVIEW_ROUTE_PLAN_COMPLETE', 'REVIEW_ROUTE_PLAN_INCOMPLETE'], true)
            || !is_string($plan['assessment_digest'] ?? null)
            || preg_match('/\A[a-f0-9]{64}\z/', $plan['assessment_digest']) !== 1
            || !is_string($plan['routing_policy_digest'] ?? null)
            || preg_match('/\A[a-f0-9]{64}\z/', $plan['routing_policy_digest']) !== 1
            || !is_array($plan['routing_policy_snapshot'] ?? null)
            || count($plan['routing_policy_snapshot']) !== 2
            || array_diff(array_keys($plan['routing_policy_snapshot']), ['owner_directory', 'competency_registry']) !== []
            || !is_array($plan['routing_policy_snapshot']['owner_directory'] ?? null)
            || !is_array($plan['routing_policy_snapshot']['competency_registry'] ?? null)
            || count($plan['routing_policy_snapshot']['owner_directory']) > self::MAX_REGISTRY_ENTRIES
            || count($plan['routing_policy_snapshot']['competency_registry']) > self::MAX_REGISTRY_ENTRIES
            || !hash_equals($plan['routing_policy_digest'], hash('sha256', MemoryRepository::encodeCanonical([
                'owner_directory' => $plan['routing_policy_snapshot']['owner_directory'],
                'competency_registry' => $plan['routing_policy_snapshot']['competency_registry'],
            ])))
            || !is_array($plan['obligations'] ?? null)
            || !array_is_list($plan['obligations'])
            || count($plan['obligations']) > self::MAX_OBLIGATIONS
            || !is_array($plan['unroutable_dossiers'] ?? null)
            || !array_is_list($plan['unroutable_dossiers'])) {
            throw new InvalidArgumentException($errorCode);
        }
        $unroutableSeen = [];
        foreach ($plan['unroutable_dossiers'] as $position => $unroutable) {
            if (!is_array($unroutable)
                || !is_array($unroutable['object_ref'] ?? null)
                || count($unroutable['object_ref']) !== 4
                || !is_string($unroutable['object_ref']['owner_id'] ?? null)
                || !is_string($unroutable['object_ref']['object_type'] ?? null)
                || !is_string($unroutable['object_ref']['stable_id'] ?? null)
                || !is_int($unroutable['object_ref']['revision_id'] ?? null)
                || $unroutable['object_ref']['revision_id'] < 1
                || !is_string($unroutable['content_hash'] ?? null)
                || preg_match('/\\A[a-f0-9]{64}\\z/', $unroutable['content_hash']) !== 1
                || !is_string($unroutable['reason'] ?? null)
                || trim($unroutable['reason']) === '') {
                throw new InvalidArgumentException($errorCode . ':UNROUTABLE_DOSSIER:' . $position);
            }
            $unroutableKey = ExactDependencyIndex::objectRefKey($unroutable['object_ref']);
            if (isset($unroutableSeen[$unroutableKey])) {
                throw new InvalidArgumentException($errorCode . ':UNROUTABLE_DOSSIER_DUPLICATE:' . $position);
            }
            $unroutableSeen[$unroutableKey] = true;
        }
        foreach ($plan['obligations'] as $position => $obligation) {
            if (!is_array($obligation)
                || !is_array($obligation['target_object_ref'] ?? null)
                || count($obligation['target_object_ref']) !== 4
                || !is_string($obligation['target_object_ref']['owner_id'] ?? null)
                || !is_string($obligation['target_object_ref']['object_type'] ?? null)
                || !is_string($obligation['target_object_ref']['stable_id'] ?? null)
                || !is_int($obligation['target_object_ref']['revision_id'] ?? null)
                || $obligation['target_object_ref']['revision_id'] < 1
                || ($obligation['target_object_ref_key'] ?? null) !== ExactDependencyIndex::objectRefKey($obligation['target_object_ref'])
                || !is_string($obligation['target_content_hash'] ?? null)
                || preg_match('/\\A[a-f0-9]{64}\\z/', $obligation['target_content_hash']) !== 1
                || ($obligation['assessment_digest'] ?? null) !== $plan['assessment_digest']
                || ($obligation['routing_policy_digest'] ?? null) !== $plan['routing_policy_digest']) {
                throw new InvalidArgumentException($errorCode . ':OBLIGATION:' . $position);
            }
        }
        foreach (array_merge(
            $plan['routing_policy_snapshot']['owner_directory'],
            $plan['routing_policy_snapshot']['competency_registry']
        ) as $entry) {
            if (!is_array($entry)) {
                throw new InvalidArgumentException($errorCode . ':REGISTRY_ENTRY_INVALID');
            }
        }
    }

    /**
     * @param list<array<string,mixed>> $obligations
     * @return array<string,array<string,mixed>>
     */
    private function indexObligations(array $obligations): array
    {
        $indexed = [];
        foreach ($obligations as $position => $obligation) {
            if (!is_array($obligation)
                || !is_string($obligation['target_object_ref_key'] ?? null)
                || trim($obligation['target_object_ref_key']) === ''
                || !is_string($obligation['requirement_id'] ?? null)
                || trim($obligation['requirement_id']) === ''
                || !is_string($obligation['obligation_id'] ?? null)
                || preg_match('/\A[a-f0-9]{64}\z/', $obligation['obligation_id']) !== 1) {
                throw new InvalidArgumentException('AL27280_OBLIGATION_INVALID:' . $position);
            }
            $key = $obligation['target_object_ref_key'] . "\0" . $obligation['requirement_id'];
            if (isset($indexed[$key])) {
                throw new InvalidArgumentException('AL27280_DUPLICATE_OBLIGATION_KEY:' . $position);
            }
            $indexed[$key] = $obligation;
        }
        ksort($indexed, SORT_STRING);
        return $indexed;
    }

    /**
     * @param array<string,mixed> $historical
     * @param array<string,mixed> $current
     * @return array<string,mixed>
     */
    private function compareObligations(array $historical, array $current): array
    {
        $oldKeys = array_keys($historical);
        $newKeys = array_keys($current);
        $added = array_values(array_diff($newKeys, $oldKeys));
        $removed = array_values(array_diff($oldKeys, $newKeys));
        sort($added, SORT_STRING);
        sort($removed, SORT_STRING);
        $modified = [];
        $targetChanged = [];
        $assignmentChanged = [];
        $pathsChanged = [];
        $statusChanged = [];

        foreach (array_intersect($oldKeys, $newKeys) as $key) {
            $old = $historical[$key];
            $new = $current[$key];
            if (($old['target_content_hash'] ?? null) !== ($new['target_content_hash'] ?? null)) {
                $targetChanged[] = $key;
            }
            if (($old['canonical_owner'] ?? null) !== ($new['canonical_owner'] ?? null)
                || ($old['competencies'] ?? null) !== ($new['competencies'] ?? null)
                || ($old['unresolved_competencies'] ?? null) !== ($new['unresolved_competencies'] ?? null)) {
                $assignmentChanged[] = $key;
            }
            if (($old['impact_path_ids'] ?? []) !== ($new['impact_path_ids'] ?? [])) {
                $pathsChanged[] = $key;
            }
            if (($old['status'] ?? null) !== ($new['status'] ?? null)) {
                $statusChanged[] = $key;
            }
            $oldComparable = $old;
            $newComparable = $new;
            foreach (['obligation_id', 'assessment_digest', 'routing_policy_digest'] as $field) {
                unset($oldComparable[$field], $newComparable[$field]);
            }
            if (MemoryRepository::encodeCanonical($oldComparable)
                !== MemoryRepository::encodeCanonical($newComparable)) {
                $modified[] = $key;
            }
        }

        sort($modified, SORT_STRING);
        sort($targetChanged, SORT_STRING);
        sort($assignmentChanged, SORT_STRING);
        sort($pathsChanged, SORT_STRING);
        sort($statusChanged, SORT_STRING);

        return [
            'added' => $added,
            'removed' => $removed,
            'modified' => $modified,
            'target_content_changed' => $targetChanged,
            'assignment_changed' => $assignmentChanged,
            'impact_paths_changed' => $pathsChanged,
            'status_changed' => $statusChanged,
        ];
    }

    /**
     * @param list<array<string,mixed>> $historical
     * @param list<array<string,mixed>> $current
     * @return array<string,list<string>>
     */
    private function compareUnroutable(array $historical, array $current): array
    {
        $old = [];
        $new = [];
        foreach ($historical as $item) {
            $key = ExactDependencyIndex::objectRefKey($item['object_ref']);
            $old[$key] = [
                'content_hash' => $item['content_hash'],
                'reason' => $item['reason'],
                'declared_canonical_owner_id' => $item['declared_canonical_owner_id'] ?? null,
            ];
        }
        foreach ($current as $item) {
            $key = ExactDependencyIndex::objectRefKey($item['object_ref']);
            $new[$key] = [
                'content_hash' => $item['content_hash'],
                'reason' => $item['reason'],
                'declared_canonical_owner_id' => $item['declared_canonical_owner_id'] ?? null,
            ];
        }
        ksort($old, SORT_STRING);
        ksort($new, SORT_STRING);
        $oldKeys = array_keys($old);
        $newKeys = array_keys($new);
        $added = array_values(array_diff($newKeys, $oldKeys));
        $removed = array_values(array_diff($oldKeys, $newKeys));
        $changed = [];
        foreach (array_intersect($oldKeys, $newKeys) as $key) {
            if (MemoryRepository::encodeCanonical($old[$key]) !== MemoryRepository::encodeCanonical($new[$key])) {
                $changed[] = $key;
            }
        }
        sort($added, SORT_STRING);
        sort($removed, SORT_STRING);
        sort($changed, SORT_STRING);
        return ['added' => $added, 'removed' => $removed, 'changed' => $changed];
    }

    /**
     * @param array<string,mixed> $historical
     * @param array<string,mixed> $current
     * @return array<string,mixed>
     */
    private function compareRegistry(array $historical, array $current): array
    {
        $oldHashes = [];
        $newHashes = [];
        foreach ($historical as $key => $entry) {
            $oldHashes[(string) $key] = hash('sha256', MemoryRepository::encodeCanonical($entry));
        }
        foreach ($current as $key => $entry) {
            $newHashes[(string) $key] = hash('sha256', MemoryRepository::encodeCanonical($entry));
        }
        ksort($oldHashes, SORT_STRING);
        ksort($newHashes, SORT_STRING);
        $oldKeys = array_keys($oldHashes);
        $newKeys = array_keys($newHashes);
        $added = array_values(array_diff($newKeys, $oldKeys));
        $removed = array_values(array_diff($oldKeys, $newKeys));
        $changed = [];
        foreach (array_intersect($oldKeys, $newKeys) as $key) {
            if (!hash_equals($oldHashes[$key], $newHashes[$key])) {
                $changed[] = $key;
            }
        }
        sort($added, SORT_STRING);
        sort($removed, SORT_STRING);
        sort($changed, SORT_STRING);
        return [
            'added' => $added,
            'removed' => $removed,
            'changed' => $changed,
        ];
    }
}
