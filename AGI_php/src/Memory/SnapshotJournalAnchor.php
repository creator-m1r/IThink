<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;

/**
 * AL-665 — externally retainable journal checkpoint.
 *
 * The class creates and verifies checkpoint envelopes. It does not itself
 * persist, sign, timestamp independently, or externally anchor them.
 */
final class SnapshotJournalAnchor
{
    public const FORMAT = 'snapshot-journal-anchor/1';

    /**
     * Create an anchor only from a complete, internally valid journal.
     * The returned envelope must be stored outside the journal's mutable
     * retention domain to provide an independent truncation checkpoint.
     *
     * @param list<array<string,mixed>> $events
     */
    public static function create(
        array $events,
        string $operationId,
        int $expectedRevisionNo,
        string $anchoredAtUtc,
        string $anchorAuthority
    ): array {
        if (!self::validUtc($anchoredAtUtc) || trim($anchorAuthority) === '' || $anchorAuthority === '') {
            throw new InvalidArgumentException('SNAPSHOT_ANCHOR_INPUT_INVALID');
        }
        $audit = SnapshotChangeJournal::audit($events, $operationId, $expectedRevisionNo);
        if ($audit['status'] !== 'JOURNAL_CHAIN_AND_LIFECYCLES_VALID' || $events === []) {
            throw new InvalidArgumentException('SNAPSHOT_ANCHOR_SOURCE_JOURNAL_INVALID');
        }
        $body = [
            'format' => self::FORMAT,
            'journal_format' => SnapshotChangeJournal::FORMAT,
            'operation_id' => $operationId,
            'source_revision_no' => $expectedRevisionNo,
            'event_count' => count($events),
            'terminal_sequence_no' => $events[array_key_last($events)]['sequence_no'],
            'terminal_event_sha256' => $audit['last_event_sha256'],
            'anchored_at_utc' => $anchoredAtUtc,
            'anchor_authority' => $anchorAuthority,
            'domain_states' => $audit['domain_states'],
        ];
        $body['anchor_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($body));
        return $body;
    }

    /**
     * Compare a retained journal with its separately retained anchor.
     * A valid hash envelope alone is not enough: the complete journal must
     * independently pass AL-664 and terminate at the exact anchored count/hash.
     *
     * @param array<string,mixed> $anchor
     * @param list<array<string,mixed>> $retainedEvents
     */
    public static function verify(array $anchor, array $retainedEvents): array
    {
        $findings = [];
        $claimedAnchorHash = $anchor['anchor_sha256'] ?? null;
        $anchorBody = $anchor;
        unset($anchorBody['anchor_sha256']);
        $computedAnchorHash = hash('sha256', MemoryRepository::encodeCanonical($anchorBody));
        if (($anchor['format'] ?? null) !== self::FORMAT
            || ($anchor['journal_format'] ?? null) !== SnapshotChangeJournal::FORMAT
            || !is_string($claimedAnchorHash)
            || preg_match('/\A[a-f0-9]{64}\z/', $claimedAnchorHash) !== 1
            || !hash_equals($computedAnchorHash, $claimedAnchorHash)) {
            $findings[] = 'ANCHOR_ENVELOPE_INVALID';
        }
        $operationId = $anchor['operation_id'] ?? null;
        $revision = $anchor['source_revision_no'] ?? null;
        if (!is_string($operationId) || $operationId === '' || !is_int($revision) || $revision < 1
            || !is_int($anchor['event_count'] ?? null) || ($anchor['event_count'] ?? 0) < 1
            || !is_int($anchor['terminal_sequence_no'] ?? null)
            || !is_string($anchor['terminal_event_sha256'] ?? null)
            || preg_match('/\A[a-f0-9]{64}\z/', $anchor['terminal_event_sha256']) !== 1
            || !is_string($anchor['anchored_at_utc'] ?? null) || !self::validUtc($anchor['anchored_at_utc'])
            || !is_string($anchor['anchor_authority'] ?? null) || trim($anchor['anchor_authority']) === '') {
            $findings[] = 'ANCHOR_FIELDS_INVALID';
        }

        $journalAudit = null;
        if (is_string($operationId) && is_int($revision) && $revision > 0) {
            $journalAudit = SnapshotChangeJournal::audit($retainedEvents, $operationId, $revision);
            if ($journalAudit['status'] !== 'JOURNAL_CHAIN_AND_LIFECYCLES_VALID') {
                $findings[] = 'RETAINED_JOURNAL_INVALID';
            }
            if (count($retainedEvents) !== ($anchor['event_count'] ?? null)) {
                $findings[] = 'RETAINED_EVENT_COUNT_MISMATCH';
            }
            $terminal = $retainedEvents === [] ? null : $retainedEvents[array_key_last($retainedEvents)];
            if (!is_array($terminal)
                || ($terminal['sequence_no'] ?? null) !== ($anchor['terminal_sequence_no'] ?? null)
                || ($terminal['event_sha256'] ?? null) !== ($anchor['terminal_event_sha256'] ?? null)
                || ($journalAudit['last_event_sha256'] ?? null) !== ($anchor['terminal_event_sha256'] ?? null)) {
                $findings[] = 'RETAINED_TERMINAL_CHECKPOINT_MISMATCH';
            }
            if (($journalAudit['domain_states'] ?? null) !== ($anchor['domain_states'] ?? null)) {
                $findings[] = 'RETAINED_DOMAIN_STATE_MISMATCH';
            }
        } else {
            $findings[] = 'ANCHOR_BINDING_UNAVAILABLE';
        }

        $valid = $findings === [];
        $report = [
            'format' => 'snapshot-journal-anchor-audit/1',
            'status' => $valid ? 'ANCHOR_MATCHES_COMPLETE_JOURNAL' : 'ANCHOR_OR_RETAINED_JOURNAL_MISMATCH',
            'findings' => $findings,
            'anchor_sha256' => is_string($claimedAnchorHash) ? $claimedAnchorHash : null,
            'retained_event_count' => count($retainedEvents),
            'journal_audit_sha256' => $journalAudit['audit_sha256'] ?? null,
            'external_anchor_storage_verified' => false,
            'anchor_authority_authenticated' => false,
            'trusted_timestamp_established' => false,
            'source_truth_established' => false,
        ];
        $report['report_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($report));
        return $report;
    }

    private static function validUtc(string $value): bool
    {
        if (preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d{1,6})?Z\z/', $value) !== 1) return false;
        try {
            $date = new \DateTimeImmutable($value);
            return $date->format('Y-m-d\TH:i:s\Z') === substr($value, 0, 20)
                || $date->format('Y-m-d\TH:i:s\Z') === substr($value, 0, 19) . 'Z';
        } catch (\Throwable) {
            return false;
        }
    }
}
