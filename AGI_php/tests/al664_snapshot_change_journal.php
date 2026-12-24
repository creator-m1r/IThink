<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\SnapshotChangeJournal;
use IThink\AgiPhp\Memory\DependencyInventoryProviderCoordinator;

function al664Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-664: ' . $message);
}
function al664CompleteJournal(string $operationId = 'op-664', int $revision = 91): array
{
    $journal = new SnapshotChangeJournal();
    foreach (DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS as $domain) {
        $journal->append($operationId, $domain, 'FENCE_ACQUIRED', $revision, '2026-12-24T12:00:00Z');
        $journal->append($operationId, $domain, 'READ_STARTED', $revision, '2026-12-24T12:00:01Z');
        $journal->append($operationId, $domain, 'READ_COMPLETED', $revision, '2026-12-24T12:00:02Z');
        $journal->append($operationId, $domain, 'FENCE_VERIFIED', $revision, '2026-12-24T12:00:03Z');
        $journal->append($operationId, $domain, 'FENCE_RELEASED', $revision, '2026-12-24T12:00:04Z');
    }
    return $journal->events();
}
$events = al664CompleteJournal();
$valid = SnapshotChangeJournal::audit($events, 'op-664', 91);
al664Check($valid['status'] === 'JOURNAL_CHAIN_AND_LIFECYCLES_VALID', 'valid complete journal accepted');
al664Check($valid['event_count'] === 30, 'all six domain lifecycles are represented');
al664Check($valid['authenticity_established'] === false, 'hash chain is not mistaken for signer authenticity');
al664Check($valid['source_truth_established'] === false, 'self-reported events do not prove source truth');
al664Check($valid['durable_append_only_storage_established'] === false, 'in-memory builder does not claim durable storage');

$brokenHash = $events;
$brokenHash[4]['event_type'] = 'CHANGE_DETECTED';
$hashAudit = SnapshotChangeJournal::audit($brokenHash, 'op-664', 91);
al664Check(in_array('JOURNAL_EVENT_HASH_INVALID', array_column($hashAudit['findings'], 'code'), true), 'modified event invalidates its digest');
al664Check(in_array('JOURNAL_PREVIOUS_HASH_MISMATCH', array_column($hashAudit['findings'], 'code'), true), 'modified event breaks following chain link');

$wrongOperation = $events;
$wrongOperation[0]['operation_id'] = 'other-operation';
$wrongAudit = SnapshotChangeJournal::audit($wrongOperation, 'op-664', 91);
al664Check(in_array('JOURNAL_OPERATION_ID_MISMATCH', array_column($wrongAudit['findings'], 'code'), true), 'operation identity is bound');

$wrongRevision = $events;
$wrongRevision[0]['source_revision_no'] = 92;
$revisionAudit = SnapshotChangeJournal::audit($wrongRevision, 'op-664', 91);
al664Check(in_array('JOURNAL_SOURCE_REVISION_MISMATCH', array_column($revisionAudit['findings'], 'code'), true), 'source revision is bound');

$gap = $events;
$gap[3]['sequence_no'] = 8;
$gapAudit = SnapshotChangeJournal::audit($gap, 'op-664', 91);
al664Check(in_array('JOURNAL_SEQUENCE_GAP_OR_REORDER', array_column($gapAudit['findings'], 'code'), true), 'sequence gaps are detected');

$truncated = array_slice($events, 0, -1);
$truncatedAudit = SnapshotChangeJournal::audit($truncated, 'op-664', 91);
al664Check(in_array('JOURNAL_DOMAIN_NOT_TERMINALLY_RELEASED', array_column($truncatedAudit['findings'], 'code'), true), 'truncated lifecycle is incomplete');

$failure = new SnapshotChangeJournal();
foreach (DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS as $domain) {
    $failure->append('op-fail', $domain, 'FENCE_ACQUIRED', 91, '2026-12-24T12:00:00Z');
    $failure->append('op-fail', $domain, 'OPERATION_FAILED', 91, '2026-12-24T12:00:01Z');
    $failure->append('op-fail', $domain, 'FENCE_RELEASED', 91, '2026-12-24T12:00:02Z');
}
$failureAudit = SnapshotChangeJournal::audit($failure->events(), 'op-fail', 91);
al664Check($failureAudit['status'] === 'JOURNAL_CHAIN_AND_LIFECYCLES_VALID', 'failed operation can be correctly and completely journaled');

$invalidTransition = new SnapshotChangeJournal();
$invalidTransition->append('op-bad', DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS[0], 'READ_STARTED', 91, '2026-12-24T12:00:00Z');
$transitionAudit = SnapshotChangeJournal::audit($invalidTransition->events(), 'op-bad', 91, [DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS[0]]);
al664Check(in_array('JOURNAL_LIFECYCLE_TRANSITION_INVALID', array_column($transitionAudit['findings'], 'code'), true), 'read cannot begin before fence acquisition');

$invalidDateRejected = false;
try {
    (new SnapshotChangeJournal())->append('op-date', DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS[0],
        'FENCE_ACQUIRED', 91, '2026-02-31T12:00:00Z');
} catch (InvalidArgumentException) { $invalidDateRejected = true; }
al664Check($invalidDateRejected, 'impossible calendar date rejected');

$badDomainRejected = false;
try {
    (new SnapshotChangeJournal())->append('op-domain', 'invented-domain', 'FENCE_ACQUIRED', 91, '2026-12-24T12:00:00Z');
} catch (InvalidArgumentException) { $badDomainRejected = true; }
al664Check($badDomainRejected, 'unknown domain rejected');

$failureRelease = new SnapshotChangeJournal();
$domain = DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS[0];
$failureRelease->append('op-release', $domain, 'FENCE_ACQUIRED', 91, '2026-12-24T12:00:00Z');
$failureRelease->append('op-release', $domain, 'TOKEN_EXPIRED', 91, '2026-12-24T12:00:01Z');
$failureRelease->append('op-release', $domain, 'FENCE_RELEASED', 91, '2026-12-24T12:00:02Z');
$releaseAudit = SnapshotChangeJournal::audit($failureRelease->events(), 'op-release', 91, [$domain]);
al664Check($releaseAudit['status'] === 'JOURNAL_CHAIN_AND_LIFECYCLES_VALID', 'expired token must still be released');

echo "AL-664 snapshot change journal: PASS (16 assertions)\n";
