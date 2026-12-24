<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\DependencyInventoryConsistencyAuditor;
use IThink\AgiPhp\Memory\DependencyInventoryProviderCoordinator;

function al654Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-654: ' . $message);
}

$domains = DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS;
$makeCollection = static function (array $selectedDomains, int $revision = 77): array {
    $receipts = [];
    foreach ($selectedDomains as $domain) {
        $digest = hash('sha256', 'fixture:' . $domain . ':' . $revision);
        $receipts[] = [
            'domain' => $domain,
            'snapshot_id' => 'snapshot:' . $digest,
            'source_revision_no' => $revision,
            'coverage_complete' => false,
            'enumeration_complete' => true,
            'evidence_ref' => 'manifest:' . $digest,
            'receipt_sha256' => $digest,
            'snapshot_consistency' => 'fixture_single_read',
            'checkpoint_revision_binding' => 'coordinator_asserted_not_cross_store_atomic',
            'mutation_performed' => false,
        ];
    }
    return [
        'format' => 'working-state-dependency-provider-collection/1',
        'source_revision_no' => $revision,
        'receipts' => $receipts,
        'registered_domains' => $selectedDomains,
        'missing_domains' => array_values(array_diff(DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS, $selectedDomains)),
        'findings' => [],
        'collection_complete' => false,
        'mutation_performed' => false,
        'restore_performed' => false,
    ];
};

$full = $makeCollection($domains);
$audit = DependencyInventoryConsistencyAuditor::audit($full, 77);
al654Check($audit['status'] === 'CONSISTENT_BUT_INCOMPLETE', 'six declared providers with honest incomplete coverage are not called complete');
al654Check($audit['structurally_valid'] === true, 'well-formed receipts pass structural audit');
al654Check($audit['registered_receipt_count'] === 6, 'all six receipt domains counted');
al654Check($audit['required_domain_count'] === 6, 'required domain count comes from coordinator contract');
al654Check($audit['enumeration_and_coverage_complete'] === false, 'coverage false prevents completeness');
al654Check($audit['recovery_readiness'] === 'NOT_ESTABLISHED_BY_INVENTORY_AUDIT', 'inventory audit never grants recovery readiness');
al654Check($audit['cross_domain_atomicity'] === 'NOT_ESTABLISHED', 'cross-store atomicity remains unproven');
al654Check($audit['execution_authorized'] === false && $audit['restore_authorized'] === false, 'audit grants no execution or restore authority');
al654Check($audit['automatic_replay'] === 'FORBIDDEN', 'automatic replay remains forbidden');
al654Check($audit['mutation_performed'] === false, 'audit is read-only');
al654Check(preg_match('/\A[a-f0-9]{64}\z/', $audit['audit_sha256']) === 1, 'audit receipt has canonical digest');
$repeat = DependencyInventoryConsistencyAuditor::audit($full, 77);
al654Check($repeat['audit_sha256'] === $audit['audit_sha256'], 'same input yields deterministic audit digest');
$missing = $makeCollection(array_slice($domains, 1));
$missingAudit = DependencyInventoryConsistencyAuditor::audit($missing, 77);
al654Check($missingAudit['structurally_valid'] === true, 'missing domain is incompleteness, not malformed evidence');
al654Check($missingAudit['status'] === 'CONSISTENT_BUT_INCOMPLETE', 'missing required domain blocks completeness');
al654Check(count(array_filter($missingAudit['incompleteness_findings'], static fn($f) => ($f['code'] ?? '') === 'REQUIRED_DOMAIN_RECEIPT_MISSING')) === 1, 'missing domain reported explicitly');
$registeredWithoutReceipt = $makeCollection($domains);
array_pop($registeredWithoutReceipt['receipts']);
$registeredWithoutReceiptAudit = DependencyInventoryConsistencyAuditor::audit($registeredWithoutReceipt, 77);
al654Check($registeredWithoutReceiptAudit['structurally_valid'] === true, 'registered provider without a receipt is an operational incompleteness, not a malformed missing-domain declaration');
al654Check(in_array('REGISTERED_PROVIDER_DID_NOT_RETURN_RECEIPT', array_column($registeredWithoutReceiptAudit['incompleteness_findings'], 'code'), true), 'registered provider execution failure is reported separately from not-installed provider');
$revisionMismatch = $makeCollection($domains);
$revisionMismatch['receipts'][0]['source_revision_no'] = 76;
$revisionAudit = DependencyInventoryConsistencyAuditor::audit($revisionMismatch, 77);
al654Check($revisionAudit['structurally_valid'] === false, 'receipt revision mismatch is structural failure');
al654Check(in_array('RECEIPT_SOURCE_REVISION_MISMATCH', array_column($revisionAudit['structural_findings'], 'code'), true), 'revision mismatch finding retained');
$digestMismatch = $makeCollection($domains);
$digestMismatch['receipts'][0]['evidence_ref'] = 'manifest:' . str_repeat('0',64);
$digestAudit = DependencyInventoryConsistencyAuditor::audit($digestMismatch, 77);
al654Check($digestAudit['structurally_valid'] === false, 'evidence digest mismatch rejected');
al654Check(in_array('RECEIPT_EVIDENCE_DIGEST_BINDING_MISMATCH', array_column($digestAudit['structural_findings'], 'code'), true), 'evidence digest mismatch identified');
$snapshotMismatch = $makeCollection($domains);
$snapshotMismatch['receipts'][0]['snapshot_id'] = 'snapshot:' . str_repeat('f',64);
$snapshotAudit = DependencyInventoryConsistencyAuditor::audit($snapshotMismatch, 77);
al654Check(in_array('RECEIPT_SNAPSHOT_DIGEST_BINDING_MISMATCH', array_column($snapshotAudit['structural_findings'], 'code'), true), 'snapshot digest mismatch identified');
$duplicate = $makeCollection($domains);
$duplicate['receipts'][] = $duplicate['receipts'][0];
$duplicateAudit = DependencyInventoryConsistencyAuditor::audit($duplicate, 77);
al654Check($duplicateAudit['structurally_valid'] === false, 'duplicate receipt domain rejected');
al654Check(in_array('RECEIPT_DOMAIN_DUPLICATE', array_column($duplicateAudit['structural_findings'], 'code'), true), 'duplicate receipt finding explicit');
$mutation = $makeCollection($domains);
$mutation['receipts'][0]['mutation_performed'] = true;
$mutationAudit = DependencyInventoryConsistencyAuditor::audit($mutation, 77);
al654Check($mutationAudit['structurally_valid'] === false, 'provider mutation flag rejected');
$unresolved = $makeCollection($domains);
$unresolved['receipts'][0]['unresolved_records'] = [['id'=>'unresolved-1']];
$unresolvedAudit = DependencyInventoryConsistencyAuditor::audit($unresolved, 77);
al654Check($unresolvedAudit['status'] === 'CONSISTENT_BUT_INCOMPLETE', 'unresolved records block complete coverage');
al654Check(in_array('DOMAIN_HAS_UNRESOLVED_FINDINGS', array_column($unresolvedAudit['incompleteness_findings'], 'code'), true), 'unresolved records surfaced');
$enumeration = $makeCollection($domains);
$enumeration['receipts'][0]['enumeration_complete'] = false;
$enumerationAudit = DependencyInventoryConsistencyAuditor::audit($enumeration, 77);
al654Check(in_array('DOMAIN_ENUMERATION_INCOMPLETE', array_column($enumerationAudit['incompleteness_findings'], 'code'), true), 'partial enumeration surfaced');
$badClaim = $makeCollection($domains);
$badClaim['collection_complete'] = true;
$badClaimAudit = DependencyInventoryConsistencyAuditor::audit($badClaim, 77);
al654Check($badClaimAudit['structurally_valid'] === false, 'unsupported coordinator complete claim is rejected');
$badFlags = $makeCollection($domains);
$badFlags['restore_performed'] = true;
$badFlagsAudit = DependencyInventoryConsistencyAuditor::audit($badFlags, 77);
al654Check($badFlagsAudit['structurally_valid'] === false, 'restore side effect is forbidden in inventory audit');
$badFormat = $makeCollection($domains);
$badFormat['format'] = 'unknown';
al654Check(DependencyInventoryConsistencyAuditor::audit($badFormat, 77)['structurally_valid'] === false, 'unknown collection format rejected');
$invalidRevision = false;
try { DependencyInventoryConsistencyAuditor::audit($full, 0); } catch (InvalidArgumentException) { $invalidRevision = true; }
al654Check($invalidRevision, 'non-positive expected revision rejected');

echo "AL-654 Dependency inventory consistency auditor: PASS (32 assertions)\n";
