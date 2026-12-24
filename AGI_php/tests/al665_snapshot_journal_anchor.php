<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\SnapshotChangeJournal;
use IThink\AgiPhp\Memory\SnapshotJournalAnchor;
use IThink\AgiPhp\Memory\DependencyInventoryProviderCoordinator;

function al665Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-665: ' . $message);
}
$journal = new SnapshotChangeJournal();
foreach (DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS as $domain) {
    $journal->append('op-665', $domain, 'FENCE_ACQUIRED', 92, '2026-12-24T13:00:00Z');
    $journal->append('op-665', $domain, 'READ_STARTED', 92, '2026-12-24T13:00:01Z');
    $journal->append('op-665', $domain, 'READ_COMPLETED', 92, '2026-12-24T13:00:02Z');
    $journal->append('op-665', $domain, 'FENCE_VERIFIED', 92, '2026-12-24T13:00:03Z');
    $journal->append('op-665', $domain, 'FENCE_RELEASED', 92, '2026-12-24T13:00:04Z');
}
$events = $journal->events();
$anchor = SnapshotJournalAnchor::create($events, 'op-665', 92, '2026-12-24T13:01:00Z', 'external-retention-service');
al665Check($anchor['event_count'] === 30, 'anchor records complete journal event count');
al665Check($anchor['terminal_sequence_no'] === 30, 'anchor records terminal sequence');
al665Check($anchor['terminal_event_sha256'] === $events[29]['event_sha256'], 'anchor binds terminal event digest');
al665Check(SnapshotJournalAnchor::verify($anchor, $events)['status'] === 'ANCHOR_MATCHES_COMPLETE_JOURNAL', 'untampered journal matches anchor');

$deletedPrefix = array_slice($events, 1);
$prefixReport = SnapshotJournalAnchor::verify($anchor, $deletedPrefix);
al665Check(in_array('RETAINED_JOURNAL_INVALID', $prefixReport['findings'], true), 'prefix deletion breaks genesis chain');
al665Check(in_array('RETAINED_EVENT_COUNT_MISMATCH', $prefixReport['findings'], true), 'prefix deletion changes event count');

$truncated = array_slice($events, 0, -1);
$truncatedReport = SnapshotJournalAnchor::verify($anchor, $truncated);
al665Check(in_array('RETAINED_EVENT_COUNT_MISMATCH', $truncatedReport['findings'], true), 'tail truncation detected by anchored count');
al665Check(in_array('RETAINED_TERMINAL_CHECKPOINT_MISMATCH', $truncatedReport['findings'], true), 'tail truncation detected by terminal digest');

$altered = $events;
$altered[8]['metadata']['altered'] = true;
$alteredReport = SnapshotJournalAnchor::verify($anchor, $altered);
al665Check(in_array('RETAINED_JOURNAL_INVALID', $alteredReport['findings'], true), 'event mutation invalidates retained journal');

$wrongAnchor = $anchor;
$wrongAnchor['terminal_event_sha256'] = str_repeat('a', 64);
$wrongAnchorReport = SnapshotJournalAnchor::verify($wrongAnchor, $events);
al665Check(in_array('ANCHOR_ENVELOPE_INVALID', $wrongAnchorReport['findings'], true), 'anchor envelope mutation detected');
al665Check(in_array('RETAINED_TERMINAL_CHECKPOINT_MISMATCH', $wrongAnchorReport['findings'], true), 'anchor terminal digest mismatch detected');

$wrongRevision = $anchor;
$wrongRevision['source_revision_no'] = 93;
$wrongRevisionReport = SnapshotJournalAnchor::verify($wrongRevision, $events);
al665Check(in_array('ANCHOR_ENVELOPE_INVALID', $wrongRevisionReport['findings'], true), 'revision change invalidates anchor envelope');
al665Check(in_array('RETAINED_JOURNAL_INVALID', $wrongRevisionReport['findings'], true), 'revision mismatch invalidates retained journal binding');

$untrusted = SnapshotJournalAnchor::verify($anchor, $events);
al665Check($untrusted['external_anchor_storage_verified'] === false, 'local verification does not claim external storage');
al665Check($untrusted['anchor_authority_authenticated'] === false, 'authority name is not an authenticated signature');
al665Check($untrusted['trusted_timestamp_established'] === false, 'declared timestamp is not trusted time');
al665Check($untrusted['source_truth_established'] === false, 'anchor does not establish source truth');

$emptyRejected = false;
try { SnapshotJournalAnchor::create([], 'op-empty', 92, '2026-12-24T13:01:00Z', 'external'); }
catch (InvalidArgumentException) { $emptyRejected = true; }
al665Check($emptyRejected, 'empty journal cannot be anchored');

$badClockRejected = false;
try { SnapshotJournalAnchor::create($events, 'op-665', 92, '2026-02-31T13:01:00Z', 'external'); }
catch (InvalidArgumentException) { $badClockRejected = true; }
al665Check($badClockRejected, 'impossible anchoring date rejected');

echo "AL-665 snapshot journal anchor: PASS (18 assertions)\n";
