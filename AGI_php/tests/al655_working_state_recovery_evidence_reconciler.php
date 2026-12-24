<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;
use IThink\AgiPhp\Brain\Brainstem\UnifiedWorkingState;
use IThink\AgiPhp\Memory\DependencyInventoryProviderCoordinator;
use IThink\AgiPhp\Memory\WorkingStateRecoveryEvidenceReconciler;

function al655Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-655: ' . $message);
}

$checkpoint = [
    'format' => UnifiedWorkingState::FORMAT, 'system_id' => 'ithink-test-system',
    'state_version' => 12, 'cycle' => 19, 'previous_state_sha256' => null,
    'procedure_results' => [], 'knowledge_candidates' => [], 'trace' => [],
    'open_questions' => [], 'conflicts' => [], 'memory_refs' => [],
];
$checkpoint['state_sha256'] = UnifiedCanonical::sha256($checkpoint);
$domains = DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS;
$inventory = [
    'format' => 'working-state-dependency-inventory/1',
    'system_id' => $checkpoint['system_id'], 'coverage_complete' => true,
    'current_checkpoint_revision_no' => 77, 'current_checkpoint_state_version' => 12,
    'current_checkpoint_cycle' => 19, 'current_checkpoint_state_sha256' => $checkpoint['state_sha256'],
    'source_checkpoint_sha256' => UnifiedCanonical::sha256($checkpoint),
    'nodes' => [], 'edges' => [], 'node_count' => 0, 'edge_count' => 0,
    'domain_receipts' => [], 'required_domains' => $domains, 'covered_domains' => $domains,
    'unresolved_working_state_records' => [], 'findings' => [],
    'mutation_performed' => false, 'restore_performed' => false, 'authorization_granted' => false,
];
$history = [
    'format' => 'working-state-checkpoint-history-report/1', 'status' => 'VERIFIED_COMPLETE',
    'system_id' => $checkpoint['system_id'], 'expected_current_version' => 12,
    'coverage_complete' => true, 'mutation_performed' => false, 'restore_performed' => false,
    'authorization_granted' => false,
];
$audit = [
    'format' => 'dependency-inventory-consistency-audit/1', 'status' => 'COMPLETE',
    'expected_revision_no' => 77, 'structurally_valid' => true, 'mutation_performed' => false,
    'audit_sha256' => str_repeat('a', 64),
];
$report = WorkingStateRecoveryEvidenceReconciler::reconcile($checkpoint, $history, $inventory, $audit, 77);
al655Check($report['status'] === 'EVIDENCE_ALIGNED_REVIEW_REQUIRED', 'fully aligned fixture requires review and is not auto-authorized');
al655Check($report['recovery_point_selected'] === false && $report['restore_authorized'] === false, 'no recovery point or restore authority');
al655Check($report['execution_authorized'] === false && $report['automatic_replay'] === 'FORBIDDEN', 'execution and replay remain forbidden');
al655Check($report['mutation_performed'] === false, 'reconciliation is read-only');
al655Check(preg_match('/\A[a-f0-9]{64}\z/', $report['reconciliation_sha256']) === 1, 'report has deterministic digest');
$repeat = WorkingStateRecoveryEvidenceReconciler::reconcile($checkpoint, $history, $inventory, $audit, 77);
al655Check($repeat['reconciliation_sha256'] === $report['reconciliation_sha256'], 'same inputs yield same digest');
$badCheckpoint = $checkpoint;
$badCheckpoint['cycle']++;
$bad = WorkingStateRecoveryEvidenceReconciler::reconcile($badCheckpoint, $history, $inventory, $audit, 77);
al655Check($bad['status'] === 'EVIDENCE_STRUCTURALLY_INVALID', 'tampered checkpoint rejected');
al655Check(in_array('CHECKPOINT_INVALID_OR_HASH_MISMATCH', array_column($bad['blocking_findings'], 'code'), true), 'checkpoint hash mismatch explicit');
$badRevision = WorkingStateRecoveryEvidenceReconciler::reconcile($checkpoint, $history, $inventory, $audit, 78);
al655Check(in_array('CHECKPOINT_REVISION_BINDING_MISMATCH', array_column($badRevision['blocking_findings'], 'code'), true), 'revision mismatch blocks alignment');
$badInventory = $inventory;
$badInventory['current_checkpoint_state_sha256'] = str_repeat('0', 64);
$badHash = WorkingStateRecoveryEvidenceReconciler::reconcile($checkpoint, $history, $badInventory, $audit, 77);
al655Check(in_array('INVENTORY_CHECKPOINT_HASH_MISMATCH', array_column($badHash['blocking_findings'], 'code'), true), 'inventory cannot silently bind another checkpoint');
$partialInventory = $inventory;
$partialInventory['coverage_complete'] = false;
$partial = WorkingStateRecoveryEvidenceReconciler::reconcile($checkpoint, $history, $partialInventory, $audit, 77);
al655Check($partial['status'] === 'EVIDENCE_INCOMPLETE', 'partial inventory remains incomplete');
$missingDomain = $inventory;
$missingDomain['covered_domains'] = array_slice($domains, 1);
$missing = WorkingStateRecoveryEvidenceReconciler::reconcile($checkpoint, $history, $missingDomain, $audit, 77);
al655Check(in_array('REQUIRED_DOMAIN_NOT_COVERED_EXACTLY_ONCE', array_column($missing['limitations'], 'code'), true), 'missing domain is surfaced');
$duplicateDomain = $inventory;
$duplicateDomain['covered_domains'][] = $domains[0];
$duplicate = WorkingStateRecoveryEvidenceReconciler::reconcile($checkpoint, $history, $duplicateDomain, $audit, 77);
al655Check(in_array('REQUIRED_DOMAIN_NOT_COVERED_EXACTLY_ONCE', array_column($duplicate['limitations'], 'code'), true), 'duplicate domain is not accepted');
$historyMissing = $history;
$historyMissing['status'] = 'INCOMPLETE_HISTORY';
$historyReport = WorkingStateRecoveryEvidenceReconciler::reconcile($checkpoint, $historyMissing, $inventory, $audit, 77);
al655Check($historyReport['status'] === 'EVIDENCE_INCOMPLETE', 'incomplete checkpoint history blocks evidence alignment');
$wrongSystem = $history;
$wrongSystem['system_id'] = 'other-system';
$wrongSystemReport = WorkingStateRecoveryEvidenceReconciler::reconcile($checkpoint, $wrongSystem, $inventory, $audit, 77);
al655Check(in_array('CHECKPOINT_HISTORY_NOT_VERIFIED_FOR_EXACT_STATE', array_column($wrongSystemReport['limitations'], 'code'), true), 'history from another system is not accepted');
$badAudit = $audit;
$badAudit['structurally_valid'] = false;
$badAuditReport = WorkingStateRecoveryEvidenceReconciler::reconcile($checkpoint, $history, $inventory, $badAudit, 77);
al655Check(in_array('INVENTORY_AUDIT_NOT_STRUCTURALLY_VALID', array_column($badAuditReport['blocking_findings'], 'code'), true), 'invalid AL-654 audit blocks reconciliation');
$findings = $inventory;
$findings['findings'] = [['code' => 'provider-warning']];
$findingsReport = WorkingStateRecoveryEvidenceReconciler::reconcile($checkpoint, $history, $findings, $audit, 77);
al655Check(in_array('DEPENDENCY_INVENTORY_HAS_FINDINGS', array_column($findingsReport['limitations'], 'code'), true), 'inventory findings are not suppressed');
$badInput = false;
try { WorkingStateRecoveryEvidenceReconciler::reconcile($checkpoint, $history, $inventory, $audit, 0); }
catch (InvalidArgumentException) { $badInput = true; }
al655Check($badInput, 'non-positive revision rejected');

echo "AL-655 Working State recovery evidence reconciler: PASS (18 assertions)\n";
