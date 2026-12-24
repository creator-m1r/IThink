<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\DependencyInventoryConsistencyAuditor;
use IThink\AgiPhp\Memory\DependencyInventoryTemporalConsistencyAuditor;
use IThink\AgiPhp\Memory\DependencyInventoryProviderCoordinator;

function al662Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-662: ' . $message);
}
function al662Fixture(bool $withIntervals = false, bool $disjoint = false): array
{
    $domains = DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS;
    $receipts = [];
    foreach ($domains as $i => $domain) {
        $digest = hash('sha256', 'AL662:' . $domain);
        $receipt = [
            'domain' => $domain,
            'snapshot_id' => $domain . ':snapshot:' . $digest,
            'source_revision_no' => 77,
            'evidence_ref' => $domain . ':evidence:' . $digest,
            'receipt_sha256' => $digest,
            'enumeration_complete' => true,
            'coverage_complete' => true,
            'findings' => [],
            'unresolved_records' => [],
            'snapshot_consistency' => 'domain-local-read-boundary',
            'checkpoint_revision_binding' => 'coordinator_asserted_not_cross_store_atomic',
            'mutation_performed' => false,
        ];
        if ($withIntervals) {
            if ($disjoint) {
                $base = strtotime('2026-01-01T00:00:00Z') + ((100 + ($i * 20)) * 60);
                $receipt['observation_started_at_utc'] = gmdate('Y-m-d\\TH:i:s\\Z', $base);
                $receipt['observation_completed_at_utc'] = gmdate('Y-m-d\\TH:i:s\\Z', $base + 10);
            } else {
                $receipt['observation_started_at_utc'] = '2026-01-01T00:00:00.000000Z';
                $receipt['observation_completed_at_utc'] = '2026-01-01T00:10:00.000000Z';
            }
        }
        $receipts[] = $receipt;
    }
    return [
        'format' => 'working-state-dependency-provider-collection/1',
        'source_revision_no' => 77,
        'receipts' => $receipts,
        'registered_domains' => $domains,
        'missing_domains' => [],
        'findings' => [],
        'collection_complete' => true,
        'mutation_performed' => false,
        'restore_performed' => false,
    ];
}
$collection = al662Fixture();
$audit = DependencyInventoryConsistencyAuditor::audit($collection, 77);
$report = DependencyInventoryTemporalConsistencyAuditor::audit($collection, $audit, 77);
al662Check($audit['status'] === 'COMPLETE', 'fixture passes the existing structural/provenance audit');
al662Check($report['status'] === 'CROSS_DOMAIN_TEMPORAL_CONSISTENCY_NOT_ESTABLISHED', 'same declared checkpoint does not prove common observation time');
al662Check($report['declared_revision_alignment'] === 'ALL_RECEIPTS_MATCH_COORDINATOR_CHECKPOINT', 'revision alignment is reported separately');
al662Check($report['observation_intervals_complete'] === false, 'missing observation intervals are not fabricated');
al662Check($report['observation_interval_relation'] === 'NOT_COMPUTABLE', 'missing times prevent interval comparison');
al662Check($report['cross_domain_snapshot_coherence'] === 'NOT_PROVEN', 'domain snapshots are not promoted to one snapshot');
al662Check($report['timestamp_provenance'] === 'PROVIDER_ASSERTED_NOT_INDEPENDENTLY_AUTHENTICATED', 'timestamp trust boundary is explicit');
al662Check($report['restore_authorized'] === false && $report['automatic_replay'] === 'FORBIDDEN', 'temporal audit grants no recovery authority');

$overlapCollection = al662Fixture(true, false);
$overlapAudit = DependencyInventoryConsistencyAuditor::audit($overlapCollection, 77);
$overlap = DependencyInventoryTemporalConsistencyAuditor::audit($overlapCollection, $overlapAudit, 77);
al662Check($overlap['observation_interval_relation'] === 'ALL_DECLARED_INTERVALS_OVERLAP', 'overlapping declared intervals are detected');
al662Check($overlap['cross_domain_atomicity'] === 'NOT_ESTABLISHED', 'overlapping intervals do not establish atomicity');
al662Check(in_array('TEMPORAL_AUDIT_INTERVAL_OVERLAP_DOES_NOT_PROVE_SHARED_SNAPSHOT', array_column($overlap['limitations'], 'code'), true), 'overlap caveat remains explicit');

$disjointCollection = al662Fixture(true, true);
$disjointAudit = DependencyInventoryConsistencyAuditor::audit($disjointCollection, 77);
$disjoint = DependencyInventoryTemporalConsistencyAuditor::audit($disjointCollection, $disjointAudit, 77);
al662Check($disjoint['status'] === 'DOMAIN_OBSERVATIONS_TEMPORALLY_DISJOINT', 'disjoint observation intervals are surfaced');
al662Check($disjoint['observation_interval_relation'] === 'DECLARED_INTERVALS_DISJOINT', 'disjoint interval relation is exact');

$mismatchCollection = al662Fixture();
$mismatchCollection['receipts'][0]['source_revision_no'] = 76;
$mismatchAudit = DependencyInventoryConsistencyAuditor::audit($mismatchCollection, 77);
$mismatch = DependencyInventoryTemporalConsistencyAuditor::audit($mismatchCollection, $mismatchAudit, 77);
al662Check($mismatch['status'] === 'TEMPORAL_EVIDENCE_INPUT_INVALID', 'domain revision mismatch blocks temporal evidence');
al662Check(in_array('TEMPORAL_AUDIT_DOMAIN_REVISION_MISMATCH', array_column($mismatch['blocking_findings'], 'code'), true), 'mismatched domain is identified');

$tamperedAudit = $audit;
$tamperedAudit['status'] = 'COMPLETE_BUT_TAMPERED';
$tampered = DependencyInventoryTemporalConsistencyAuditor::audit($collection, $tamperedAudit, 77);
al662Check($tampered['status'] === 'TEMPORAL_EVIDENCE_INPUT_INVALID', 'tampered upstream audit fingerprint is rejected');

$tamperedCollection = $collection;
$tamperedCollection['receipts'][0]['snapshot_consistency'] = 'invented';
$bindingMismatch = DependencyInventoryTemporalConsistencyAuditor::audit($tamperedCollection, $audit, 77);
al662Check($bindingMismatch['status'] === 'TEMPORAL_EVIDENCE_INPUT_INVALID', 'audit bound to another collection is rejected');

$invalidTimeCollection = al662Fixture(true, false);
$invalidTimeCollection['receipts'][0]['observation_started_at_utc'] = '2026-02-30T00:00:00Z';
$invalidTimeAudit = DependencyInventoryConsistencyAuditor::audit($invalidTimeCollection, 77);
$invalidTime = DependencyInventoryTemporalConsistencyAuditor::audit($invalidTimeCollection, $invalidTimeAudit, 77);
al662Check($invalidTime['status'] === 'TEMPORAL_EVIDENCE_INPUT_INVALID', 'invalid calendar date is rejected');
al662Check(in_array('TEMPORAL_AUDIT_OBSERVATION_INTERVAL_INVALID', array_column($invalidTime['blocking_findings'], 'code'), true), 'invalid timestamp has a typed finding');

$partialTimeCollection = al662Fixture(true, false);
unset($partialTimeCollection['receipts'][0]['observation_completed_at_utc']);
$partialTimeAudit = DependencyInventoryConsistencyAuditor::audit($partialTimeCollection, 77);
$partialTime = DependencyInventoryTemporalConsistencyAuditor::audit($partialTimeCollection, $partialTimeAudit, 77);
al662Check($partialTime['status'] === 'TEMPORAL_EVIDENCE_INPUT_INVALID', 'half-present interval is not accepted');

echo "AL-662 dependency inventory temporal consistency: PASS (20 assertions)\n";
