<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Integration\MirWeb;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Detects conflicts and evidence-coverage gaps without reconstructing history.
 *
 * The caller must supply explicit entity/property references and explicit
 * half-open time intervals. Missing coverage is reported as an evidence gap,
 * never as proof that no event occurred.
 */
final class TemporalGapConflictAnalyzer
{
    private const FORMAT = 'ithink-temporal-gap-conflict-analysis/1';

    /**
     * @param list<array<string,mixed>> $events Temporal event envelopes.
     * @param list<array<string,mixed>> $assertions Reviewed property assertions.
     * @param list<array<string,mixed>> $coverageWindows Explicitly requested coverage windows.
     * @param list<array<string,mixed>> $coverageEvidence Observed coverage intervals.
     * @return array<string,mixed>
     */
    public function analyze(
        array $events,
        array $assertions,
        array $coverageWindows,
        array $coverageEvidence
    ): array {
        if ($events === []) {
            throw new InvalidArgumentException('TEMPORAL_ANALYSIS_REQUIRES_EVENTS.');
        }

        $eventIds = [];
        $evidenceByEvent = [];
        foreach ($events as $event) {
            if (!is_array($event)
                || ($event['format'] ?? null) !== 'ithink-temporal-event-candidate/1'
                || !isset($event['event_id'])
                || !is_string($event['event_id'])
                || trim($event['event_id']) === '') {
                throw new InvalidArgumentException('TEMPORAL_ANALYSIS_EVENT_INVALID.');
            }
            $eventId = $event['event_id'];
            if (isset($eventIds[$eventId])) {
                throw new InvalidArgumentException('TEMPORAL_ANALYSIS_EVENT_DUPLICATE: ' . $eventId);
            }
            $eventIds[$eventId] = true;
            $evidenceByEvent[$eventId] = [];
            $eventEvidence = $event['evidence'] ?? [];
            if (!is_array($eventEvidence)) {
                throw new InvalidArgumentException('TEMPORAL_ANALYSIS_EVENT_EVIDENCE_INVALID: ' . $eventId);
            }
            foreach ($eventEvidence as $item) {
                if (!is_array($item) || !isset($item['evidence_id']) || !is_string($item['evidence_id']) || trim($item['evidence_id']) === '') {
                    throw new InvalidArgumentException('TEMPORAL_ANALYSIS_EVENT_EVIDENCE_INVALID: ' . $eventId);
                }
                $evidenceByEvent[$eventId][$item['evidence_id']] = true;
            }
        }

        $normalizedAssertions = [];
        foreach ($assertions as $assertion) {
            if (!is_array($assertion)) {
                throw new InvalidArgumentException('TEMPORAL_ASSERTION_INVALID.');
            }
            foreach (['assertion_id', 'event_id', 'entity_ref', 'property_ref', 'value_fingerprint', 'valid_from', 'valid_to', 'evidence_ids', 'review_status'] as $field) {
                if (!array_key_exists($field, $assertion)) {
                    throw new InvalidArgumentException('TEMPORAL_ASSERTION_MISSING_FIELD: ' . $field);
                }
            }
            foreach (['assertion_id', 'event_id', 'entity_ref', 'property_ref', 'value_fingerprint'] as $field) {
                if (!is_string($assertion[$field]) || trim($assertion[$field]) === '') {
                    throw new InvalidArgumentException('TEMPORAL_ASSERTION_FIELD_INVALID: ' . $field);
                }
            }
            if (!isset($eventIds[$assertion['event_id']])) {
                throw new InvalidArgumentException('TEMPORAL_ASSERTION_UNKNOWN_EVENT: ' . $assertion['assertion_id']);
            }
            if ($assertion['review_status'] !== 'REVIEWED') {
                throw new InvalidArgumentException('TEMPORAL_ASSERTION_NOT_REVIEWED: ' . $assertion['assertion_id']);
            }
            $this->validateEvidenceList($assertion['evidence_ids'], $evidenceByEvent[$assertion['event_id']], 'TEMPORAL_ASSERTION');
            $from = $this->parseTime($assertion['valid_from'], 'ASSERTION_VALID_FROM');
            $to = $this->parseTime($assertion['valid_to'], 'ASSERTION_VALID_TO');
            if ($to <= $from) {
                throw new InvalidArgumentException('TEMPORAL_ASSERTION_INTERVAL_NOT_POSITIVE: ' . $assertion['assertion_id']);
            }
            $normalizedAssertions[] = [
                'assertion_id' => $assertion['assertion_id'],
                'event_id' => $assertion['event_id'],
                'entity_ref' => $assertion['entity_ref'],
                'property_ref' => $assertion['property_ref'],
                'value_fingerprint' => strtolower($assertion['value_fingerprint']),
                'valid_from' => $from->getTimestamp(),
                'valid_to' => $to->getTimestamp(),
                'evidence_ids' => array_values($assertion['evidence_ids']),
            ];
        }

        $assertionIds = [];
        foreach ($normalizedAssertions as $assertion) {
            if (isset($assertionIds[$assertion['assertion_id']])) {
                throw new InvalidArgumentException('TEMPORAL_ASSERTION_ID_DUPLICATE: ' . $assertion['assertion_id']);
            }
            $assertionIds[$assertion['assertion_id']] = true;
        }

        $conflicts = [];
        $assertionCount = count($normalizedAssertions);
        for ($i = 0; $i < $assertionCount; $i++) {
            for ($j = $i + 1; $j < $assertionCount; $j++) {
                $left = $normalizedAssertions[$i];
                $right = $normalizedAssertions[$j];
                if ($left['entity_ref'] !== $right['entity_ref']
                    || $left['property_ref'] !== $right['property_ref']
                    || $left['value_fingerprint'] === $right['value_fingerprint']) {
                    continue;
                }
                $overlapStart = max($left['valid_from'], $right['valid_from']);
                $overlapEnd = min($left['valid_to'], $right['valid_to']);
                if ($overlapStart >= $overlapEnd) {
                    continue;
                }
                $conflicts[] = [
                    'conflict_id' => hash('sha256', $left['assertion_id'] . "\0" . $right['assertion_id']),
                    'entity_ref' => $left['entity_ref'],
                    'property_ref' => $left['property_ref'],
                    'assertion_ids' => [$left['assertion_id'], $right['assertion_id']],
                    'event_ids' => [$left['event_id'], $right['event_id']],
                    'overlap' => [
                        'from' => gmdate('Y-m-d\TH:i:s\Z', $overlapStart),
                        'to' => gmdate('Y-m-d\TH:i:s\Z', $overlapEnd),
                        'interval_semantics' => '[FROM, TO)',
                    ],
                    'value_fingerprints' => [$left['value_fingerprint'], $right['value_fingerprint']],
                    'status' => 'CONFLICT_REQUIRES_REVIEW',
                ];
            }
        }

        $normalizedWindows = [];
        foreach ($coverageWindows as $window) {
            $normalizedWindows[] = $this->normalizeIntervalRecord($window, $eventIds, $evidenceByEvent, false, 'WINDOW');
        }
        $normalizedCoverage = [];
        foreach ($coverageEvidence as $coverage) {
            $normalizedCoverage[] = $this->normalizeIntervalRecord($coverage, $eventIds, $evidenceByEvent, true, 'COVERAGE');
        }

        $gaps = [];
        foreach ($normalizedWindows as $window) {
            $matching = [];
            foreach ($normalizedCoverage as $coverage) {
                if ($coverage['entity_ref'] !== $window['entity_ref'] || $coverage['property_ref'] !== $window['property_ref']) {
                    continue;
                }
                $start = max($window['from'], $coverage['from']);
                $end = min($window['to'], $coverage['to']);
                if ($start < $end) {
                    $matching[] = ['from' => $start, 'to' => $end];
                }
            }
            usort($matching, static fn (array $a, array $b): int => [$a['from'], $a['to']] <=> [$b['from'], $b['to']]);
            $cursor = $window['from'];
            foreach ($matching as $interval) {
                if ($interval['from'] > $cursor) {
                    $gaps[] = $this->gapRecord($window, $cursor, $interval['from']);
                }
                $cursor = max($cursor, $interval['to']);
                if ($cursor >= $window['to']) {
                    break;
                }
            }
            if ($cursor < $window['to']) {
                $gaps[] = $this->gapRecord($window, $cursor, $window['to']);
            }
        }

        usort($conflicts, static fn (array $a, array $b): int => strcmp($a['conflict_id'], $b['conflict_id']));
        usort($gaps, static fn (array $a, array $b): int => [$a['window_id'], $a['from']] <=> [$b['window_id'], $b['from']]);

        return [
            'format' => self::FORMAT,
            'analysis_status' => $conflicts !== [] && $gaps !== [] ? 'CONFLICTS_AND_GAPS_FOUND'
                : ($conflicts !== [] ? 'CONFLICTS_FOUND' : ($gaps !== [] ? 'GAPS_FOUND' : 'NO_CONFLICT_OR_GAP_DETECTED')),
            'conflicts' => $conflicts,
            'gaps' => $gaps,
            'assertions_examined' => count($normalizedAssertions),
            'coverage_windows_examined' => count($normalizedWindows),
            'coverage_intervals_examined' => count($normalizedCoverage),
            'entity_identity_resolution' => 'NOT_PERFORMED',
            'event_ordering' => 'NOT_PERFORMED',
            'state_reconstruction' => 'NOT_PERFORMED',
            'absence_interpretation' => 'NO_COVERAGE_IS_NOT_PROOF_OF_NO_EVENT',
            'input_mutation' => false,
        ];
    }

    private function validateEvidenceList(mixed $items, array $available, string $prefix): void
    {
        if (!is_array($items) || $items === []) {
            throw new InvalidArgumentException($prefix . '_EVIDENCE_REQUIRED.');
        }
        $seen = [];
        foreach ($items as $id) {
            if (!is_string($id) || trim($id) === '' || isset($seen[$id]) || !isset($available[$id])) {
                throw new InvalidArgumentException($prefix . '_EVIDENCE_INVALID_OR_UNKNOWN.');
            }
            $seen[$id] = true;
        }
    }

    private function normalizeIntervalRecord(mixed $record, array $eventIds, array $evidenceByEvent, bool $requireEvidence, string $kind): array
    {
        if (!is_array($record)) {
            throw new InvalidArgumentException('TEMPORAL_' . $kind . '_RECORD_INVALID.');
        }
        foreach (['window_id', 'entity_ref', 'property_ref', 'from', 'to'] as $field) {
            if (!isset($record[$field]) || !is_string($record[$field]) || trim($record[$field]) === '') {
                throw new InvalidArgumentException('TEMPORAL_' . $kind . '_FIELD_INVALID: ' . $field);
            }
        }
        $from = $this->parseTime($record['from'], strtoupper($kind) . '_FROM');
        $to = $this->parseTime($record['to'], strtoupper($kind) . '_TO');
        if ($to <= $from) {
            throw new InvalidArgumentException('TEMPORAL_' . $kind . '_INTERVAL_NOT_POSITIVE.');
        }
        if ($requireEvidence) {
            if (!isset($record['event_id']) || !is_string($record['event_id']) || !isset($eventIds[$record['event_id']])) {
                throw new InvalidArgumentException('TEMPORAL_COVERAGE_EVENT_UNKNOWN.');
            }
            $this->validateEvidenceList($record['evidence_ids'] ?? null, $evidenceByEvent[$record['event_id']], 'TEMPORAL_COVERAGE');
        }
        return [
            'window_id' => $record['window_id'],
            'entity_ref' => $record['entity_ref'],
            'property_ref' => $record['property_ref'],
            'from' => $from->getTimestamp(),
            'to' => $to->getTimestamp(),
        ];
    }

    private function gapRecord(array $window, int $from, int $to): array
    {
        return [
            'gap_id' => hash('sha256', $window['window_id'] . "\0" . $from . "\0" . $to),
            'window_id' => $window['window_id'],
            'entity_ref' => $window['entity_ref'],
            'property_ref' => $window['property_ref'],
            'from' => gmdate('Y-m-d\TH:i:s\Z', $from),
            'to' => gmdate('Y-m-d\TH:i:s\Z', $to),
            'status' => 'EVIDENCE_COVERAGE_GAP',
            'interpretation' => 'UNKNOWN_NOT_PROOF_OF_NO_EVENT',
        ];
    }

    private function parseTime(mixed $value, string $field): DateTimeImmutable
    {
        if (!is_string($value)
            || preg_match('~^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$~D', $value) !== 1) {
            throw new InvalidArgumentException($field . '_MUST_BE_OFFSET_AWARE_ISO8601.');
        }
        try {
            $date = new DateTimeImmutable($value);
            $errors = DateTimeImmutable::getLastErrors();
            if ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
                throw new InvalidArgumentException($field . '_INVALID_CALENDAR_VALUE.');
            }
            return $date;
        } catch (\Exception $error) {
            throw new InvalidArgumentException($field . '_INVALID.', 0, $error);
        }
    }
}
