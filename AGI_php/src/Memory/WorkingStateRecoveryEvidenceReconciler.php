<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;
use IThink\AgiPhp\Brain\Brainstem\UnifiedWorkingState;

/**
 * AL-655 — reconcile recovery evidence against one exact Working State checkpoint.
 *
 * This component evaluates evidence alignment only. It never selects a recovery
 * point, restores state, replays a trace, executes a tool, or grants authority.
 */
final class WorkingStateRecoveryEvidenceReconciler
{
    private const REQUIRED_DOMAINS = [
        'long_term_memory', 'procedure_registry', 'goal_registry',
        'causal_trace_store', 'knowledge_store', 'external_effect_ledger',
    ];

    /**
     * @param array<string,mixed> $checkpoint Immutable Working State snapshot
     * @param array<string,mixed> $historyReport Checkpoint history verification report
     * @param array<string,mixed> $inventory WorkingStateDependencyInventoryBuilder output
     * @param array<string,mixed> $inventoryAudit AL-654 audit receipt
     * @return array<string,mixed> Deterministic evidence reconciliation report
     */
    public static function reconcile(
        array $checkpoint,
        array $historyReport,
        array $inventory,
        array $inventoryAudit,
        int $expectedRevisionNo
    ): array {
        if ($expectedRevisionNo < 1) {
            throw new InvalidArgumentException('RECOVERY_EVIDENCE_REVISION_INVALID');
        }
        $blocking = [];
        $limitations = [];
        $checkpointHash = $checkpoint['state_sha256'] ?? null;
        $checkpointValid = ($checkpoint['format'] ?? null) === UnifiedWorkingState::FORMAT
            && is_string($checkpoint['system_id'] ?? null) && trim($checkpoint['system_id']) !== ''
            && is_int($checkpoint['state_version'] ?? null) && $checkpoint['state_version'] >= 0
            && is_int($checkpoint['cycle'] ?? null) && $checkpoint['cycle'] >= 0
            && is_string($checkpointHash) && preg_match('/\A[a-f0-9]{64}\z/', $checkpointHash) === 1;
        if ($checkpointValid) {
            $payload = $checkpoint;
            unset($payload['state_sha256']);
            $checkpointValid = hash_equals($checkpointHash, UnifiedCanonical::sha256($payload));
        }
        if (!$checkpointValid) {
            $blocking[] = ['code' => 'CHECKPOINT_INVALID_OR_HASH_MISMATCH'];
        }

        $revisionMatches = ($inventoryAudit['expected_revision_no'] ?? null) === $expectedRevisionNo
            && ($inventoryAudit['expected_revision_no'] ?? null) === ($inventory['current_checkpoint_revision_no'] ?? null);
        if (!$revisionMatches) {
            $blocking[] = ['code' => 'CHECKPOINT_REVISION_BINDING_MISMATCH'];
        }
        if (is_string($checkpointHash)
            && !hash_equals($checkpointHash, (string) ($inventory['current_checkpoint_state_sha256'] ?? ''))) {
            $blocking[] = ['code' => 'INVENTORY_CHECKPOINT_HASH_MISMATCH'];
        }
        if (is_string($checkpointHash)
            && !hash_equals(UnifiedCanonical::sha256($checkpoint), (string) ($inventory['source_checkpoint_sha256'] ?? ''))) {
            $blocking[] = ['code' => 'INVENTORY_SOURCE_CHECKPOINT_MISMATCH'];
        }
        if (($inventory['format'] ?? null) !== 'working-state-dependency-inventory/1') {
            $blocking[] = ['code' => 'DEPENDENCY_INVENTORY_FORMAT_INVALID'];
        }

        if (($inventoryAudit['format'] ?? null) !== 'dependency-inventory-consistency-audit/1'
            || ($inventoryAudit['structurally_valid'] ?? null) !== true
            || ($inventoryAudit['mutation_performed'] ?? null) !== false) {
            $blocking[] = ['code' => 'INVENTORY_AUDIT_NOT_STRUCTURALLY_VALID'];
        }
        if (($inventoryAudit['status'] ?? null) !== 'COMPLETE') {
            $limitations[] = ['code' => 'DOMAIN_INVENTORY_NOT_COMPLETE', 'status' => $inventoryAudit['status'] ?? 'UNKNOWN'];
        }
        if (($inventory['coverage_complete'] ?? null) !== true) {
            $limitations[] = ['code' => 'DEPENDENCY_INVENTORY_COVERAGE_INCOMPLETE'];
        }
        if (($inventory['mutation_performed'] ?? null) !== false
            || ($inventory['restore_performed'] ?? null) !== false
            || ($inventory['authorization_granted'] ?? null) !== false) {
            $blocking[] = ['code' => 'DEPENDENCY_INVENTORY_SIDE_EFFECT_OR_AUTHORITY_FLAG_INVALID'];
        }
        if (($inventory['unresolved_working_state_records'] ?? null) !== []) {
            $limitations[] = ['code' => 'UNRESOLVED_WORKING_STATE_DEPENDENCIES'];
        }
        if (($inventory['findings'] ?? null) !== []) {
            $limitations[] = ['code' => 'DEPENDENCY_INVENTORY_HAS_FINDINGS'];
        }

        $covered = $inventory['covered_domains'] ?? null;
        if (!is_array($covered) || !array_is_list($covered)) {
            $blocking[] = ['code' => 'INVENTORY_DOMAIN_COVERAGE_LIST_INVALID'];
            $covered = [];
        }
        foreach (self::REQUIRED_DOMAINS as $domain) {
            if (count(array_filter($covered, static fn ($value): bool => $value === $domain)) !== 1) {
                $limitations[] = ['code' => 'REQUIRED_DOMAIN_NOT_COVERED_EXACTLY_ONCE', 'domain' => $domain];
            }
        }

        $historyValid = ($historyReport['format'] ?? null) === 'working-state-checkpoint-history-report/1'
            && ($historyReport['status'] ?? null) === 'VERIFIED_COMPLETE'
            && ($historyReport['coverage_complete'] ?? null) === true
            && ($historyReport['expected_current_version'] ?? null) === ($checkpoint['state_version'] ?? null)
            && ($historyReport['system_id'] ?? null) === ($checkpoint['system_id'] ?? null)
            && ($historyReport['mutation_performed'] ?? null) === false
            && ($historyReport['restore_performed'] ?? null) === false
            && ($historyReport['authorization_granted'] ?? null) === false;
        if (!$historyValid) {
            $limitations[] = ['code' => 'CHECKPOINT_HISTORY_NOT_VERIFIED_FOR_EXACT_STATE'];
        }

        usort($blocking, static fn (array $a, array $b): int => [$a['code'], $a['domain'] ?? ''] <=> [$b['code'], $b['domain'] ?? '']);
        usort($limitations, static fn (array $a, array $b): int => [$a['code'], $a['domain'] ?? ''] <=> [$b['code'], $b['domain'] ?? '']);
        $body = [
            'format' => 'working-state-recovery-evidence-reconciliation/1',
            'status' => $blocking !== [] ? 'EVIDENCE_STRUCTURALLY_INVALID'
                : ($limitations !== [] ? 'EVIDENCE_INCOMPLETE' : 'EVIDENCE_ALIGNED_REVIEW_REQUIRED'),
            'expected_revision_no' => $expectedRevisionNo,
            'checkpoint_system_id' => $checkpoint['system_id'] ?? null,
            'checkpoint_state_version' => $checkpoint['state_version'] ?? null,
            'checkpoint_cycle' => $checkpoint['cycle'] ?? null,
            'checkpoint_state_sha256' => is_string($checkpointHash) ? $checkpointHash : null,
            'checkpoint_history_verified' => $historyValid,
            'inventory_audit_sha256' => $inventoryAudit['audit_sha256'] ?? null,
            'dependency_inventory_sha256' => UnifiedCanonical::sha256($inventory),
            'required_domains' => self::REQUIRED_DOMAINS,
            'covered_domains' => array_values(array_unique($covered)),
            'blocking_findings' => $blocking,
            'limitations' => $limitations,
            'recovery_readiness' => 'NOT_GRANTED_BY_EVIDENCE_RECONCILIATION',
            'recovery_point_selected' => false,
            'restore_authorized' => false,
            'execution_authorized' => false,
            'automatic_replay' => 'FORBIDDEN',
            'mutation_performed' => false,
        ];
        $body['reconciliation_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($body));
        return $body;
    }
}
