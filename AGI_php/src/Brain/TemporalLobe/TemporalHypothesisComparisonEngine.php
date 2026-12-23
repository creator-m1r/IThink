<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\TemporalLobe;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Compares explicitly selected state hypotheses without ranking or promotion.
 *
 * Every hypothesis is re-bound to the caller-supplied reviewed assertions and
 * event evidence catalogue. Evidence classes are read only from explicit
 * metadata; missing classifications remain unknown.
 */
final class TemporalHypothesisComparisonEngine
{
    private const FORMAT = 'ithink-temporal-hypothesis-comparisons/1';
    private const HYPOTHESES_FORMAT = 'ithink-temporal-state-hypotheses/1';

    /**
     * @param array<string,mixed> $hypothesisSet
     * @param list<array<string,mixed>> $assertions
     * @param list<array<string,mixed>> $events
     * @param list<array<string,mixed>> $pairs Explicit hypothesis_id pairs.
     * @param list<string> $requiredEvidenceClasses Explicit policy requirements.
     * @return array<string,mixed>
     */
    public function compare(
        array $hypothesisSet,
        array $assertions,
        array $events,
        array $pairs,
        array $requiredEvidenceClasses = [],
        int $maxComparisons = 512,
        int $maxEvents = 10000,
        int $maxAssertions = 10000,
        int $maxHypotheses = 10000,
        int $maxEvidenceReferences = 50000,
        int $maxAssertionDisagreements = 10000
    ): array {
        if (($hypothesisSet['format'] ?? null) !== self::HYPOTHESES_FORMAT
            || !isset($hypothesisSet['hypotheses'])
            || !is_array($hypothesisSet['hypotheses'])) {
            throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_SET_INVALID.');
        }
        if ($maxComparisons < 1 || $maxComparisons > 10000
            || $maxEvents < 1 || $maxEvents > 10000
            || $maxAssertions < 1 || $maxAssertions > 10000
            || $maxHypotheses < 1 || $maxHypotheses > 10000
            || $maxEvidenceReferences < 1 || $maxEvidenceReferences > 50000
            || $maxAssertionDisagreements < 1 || $maxAssertionDisagreements > 100000) {
            throw new InvalidArgumentException('TEMPORAL_COMPARISON_LIMIT_OUT_OF_RANGE.');
        }
        if (count($events) > $maxEvents || count($assertions) > $maxAssertions
            || count($hypothesisSet['hypotheses']) > $maxHypotheses) {
            throw new InvalidArgumentException('TEMPORAL_COMPARISON_INPUT_LIMIT_EXCEEDED: no partial result was produced.');
        }
        if ($pairs === []) {
            throw new InvalidArgumentException('TEMPORAL_COMPARISON_EXPLICIT_PAIRS_REQUIRED.');
        }

        $evidenceByEvent = [];
        $globalEvidenceClasses = [];
        $evidenceReferenceCount = 0;
        foreach ($events as $event) {
            if (!is_array($event)
                || ($event['format'] ?? null) !== 'ithink-temporal-event-candidate/1'
                || ($event['execution_status'] ?? null) !== 'NOT_EXECUTABLE'
                || ($event['replay_status'] ?? null) !== 'PROHIBITED'
                || !isset($event['event_id'])
                || !is_string($event['event_id'])
                || trim($event['event_id']) === ''
                || isset($evidenceByEvent[$event['event_id']])) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_EVENT_INVALID_OR_DUPLICATE.');
            }
            $eventId = $event['event_id'];
            $evidenceByEvent[$eventId] = [];
            if (!isset($event['evidence']) || !is_array($event['evidence'])) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_EVENT_EVIDENCE_INVALID: ' . $eventId);
            }
            foreach ($event['evidence'] as $item) {
                if (!is_array($item) || !isset($item['evidence_id'])
                    || !is_string($item['evidence_id']) || trim($item['evidence_id']) === '') {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_EVIDENCE_RECORD_INVALID: ' . $eventId);
                }
                $id = $item['evidence_id'];
                $evidenceReferenceCount++;
                if ($evidenceReferenceCount > $maxEvidenceReferences) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_EVIDENCE_LIMIT_EXCEEDED.');
                }
                if (isset($evidenceByEvent[$eventId][$id])) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_EVIDENCE_DUPLICATE: ' . $id);
                }
                $class = $item['evidence_classification'] ?? $item['evidence_kind'] ?? null;
                if ($class !== null && !in_array($class, ['DIRECT', 'INDIRECT', 'ASSUMPTION'], true)) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_EVIDENCE_CLASS_INVALID: ' . $id);
                }
                if (array_key_exists($id, $globalEvidenceClasses) && $globalEvidenceClasses[$id] !== $class) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_EVIDENCE_METADATA_CONFLICT: ' . $id);
                }
                $globalEvidenceClasses[$id] = $class;
                $evidenceByEvent[$eventId][$id] = [
                    'classification' => $class,
                    'event_id' => $eventId,
                ];
            }
        }

        $assertionById = [];
        foreach ($assertions as $assertion) {
            if (!is_array($assertion)) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_ASSERTION_INVALID.');
            }
            foreach (['assertion_id', 'event_id', 'entity_ref', 'property_ref', 'value_fingerprint',
                'valid_from', 'valid_to', 'evidence_ids', 'review_status'] as $field) {
                if (!isset($assertion[$field])) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_ASSERTION_FIELD_MISSING: ' . $field);
                }
            }
            $id = $assertion['assertion_id'];
            if (!is_string($id) || trim($id) === '' || isset($assertionById[$id])) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_ASSERTION_ID_INVALID_OR_DUPLICATE.');
            }
            foreach (['event_id', 'entity_ref', 'property_ref', 'value_fingerprint'] as $field) {
                if (!is_string($assertion[$field]) || trim($assertion[$field]) === '') {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_ASSERTION_FIELD_INVALID: ' . $field);
                }
            }
            if ($assertion['review_status'] !== 'REVIEWED'
                || !isset($evidenceByEvent[$assertion['event_id']])) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_ASSERTION_NOT_REVIEWED_OR_EVENT_UNKNOWN: ' . $id);
            }
            $from = $this->parseTime($assertion['valid_from'], 'ASSERTION_FROM')->getTimestamp();
            $to = $this->parseTime($assertion['valid_to'], 'ASSERTION_TO')->getTimestamp();
            if ($to <= $from) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_ASSERTION_INTERVAL_INVALID: ' . $id);
            }
            if (!is_array($assertion['evidence_ids']) || $assertion['evidence_ids'] === []) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_ASSERTION_EVIDENCE_REQUIRED: ' . $id);
            }
            $seen = [];
            foreach ($assertion['evidence_ids'] as $evidenceId) {
                if (!is_string($evidenceId) || !isset($evidenceByEvent[$assertion['event_id']][$evidenceId])
                    || isset($seen[$evidenceId])) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_ASSERTION_EVIDENCE_INVALID: ' . $id);
                }
                $seen[$evidenceId] = true;
            }
            $assertionById[$id] = [
                'assertion_id' => $id,
                'event_id' => $assertion['event_id'],
                'entity_ref' => $assertion['entity_ref'],
                'property_ref' => $assertion['property_ref'],
                'value_fingerprint' => strtolower($assertion['value_fingerprint']),
                'from' => $from,
                'to' => $to,
                'evidence_ids' => array_values($assertion['evidence_ids']),
            ];
        }

        $hypothesisById = [];
        foreach ($hypothesisSet['hypotheses'] as $hypothesis) {
            if (!is_array($hypothesis)) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_INVALID.');
            }
            foreach (['hypothesis_id', 'scope_id', 'entity_ref', 'property_ref',
                'valid_interval', 'state_value_fingerprint', 'supporting_assertion_ids'] as $field) {
                if (!isset($hypothesis[$field])) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_FIELD_MISSING: ' . $field);
                }
            }
            $id = $hypothesis['hypothesis_id'];
            if (!is_string($id) || trim($id) === '' || isset($hypothesisById[$id])) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_ID_INVALID_OR_DUPLICATE.');
            }
            foreach (['scope_id', 'entity_ref', 'property_ref', 'state_value_fingerprint'] as $field) {
                if (!is_string($hypothesis[$field]) || trim($hypothesis[$field]) === '') {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_FIELD_INVALID: ' . $field);
                }
            }
            $interval = $hypothesis['valid_interval'];
            if (!is_array($interval) || !isset($interval['from'], $interval['to'])
                || ($interval['semantics'] ?? '[FROM, TO)') !== '[FROM, TO)') {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_INTERVAL_INVALID: ' . $id);
            }
            $from = $this->parseTime($interval['from'], 'HYPOTHESIS_FROM')->getTimestamp();
            $to = $this->parseTime($interval['to'], 'HYPOTHESIS_TO')->getTimestamp();
            if ($to <= $from || !is_array($hypothesis['supporting_assertion_ids'])
                || $hypothesis['supporting_assertion_ids'] === []) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_SUPPORT_INVALID: ' . $id);
            }
            $supportIds = $hypothesis['supporting_assertion_ids'];
            $seenSupport = [];
            $evidenceIds = [];
            $eventIds = [];
            foreach ($supportIds as $assertionId) {
                if (!is_string($assertionId) || !isset($assertionById[$assertionId])
                    || isset($seenSupport[$assertionId])) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_SOURCE_ASSERTION_INVALID: ' . $id);
                }
                $seenSupport[$assertionId] = true;
                $source = $assertionById[$assertionId];
                if ($source['entity_ref'] !== $hypothesis['entity_ref']
                    || $source['property_ref'] !== $hypothesis['property_ref']
                    || $source['value_fingerprint'] !== strtolower((string) $hypothesis['state_value_fingerprint'])
                    || $source['from'] > $from || $source['to'] < $to) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_SOURCE_MISMATCH: ' . $id);
                }
                $eventIds[] = $source['event_id'];
                foreach ($source['evidence_ids'] as $evidenceId) {
                    $evidenceIds[] = $evidenceId;
                }
            }
            $evidenceIds = $this->sortedUnique($evidenceIds);
            $eventIds = $this->sortedUnique($eventIds);
            if (array_key_exists('evidence_ids', $hypothesis)) {
                if (!is_array($hypothesis['evidence_ids'])) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_EVIDENCE_INVALID: ' . $id);
                }
                foreach ($hypothesis['evidence_ids'] as $evidenceId) {
                    if (!is_string($evidenceId) || trim($evidenceId) === '') {
                        throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_EVIDENCE_INVALID: ' . $id);
                    }
                }
                if ($this->sortedUnique($hypothesis['evidence_ids']) !== $evidenceIds) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_EVIDENCE_MISMATCH: ' . $id);
                }
            }
            if (array_key_exists('supporting_event_ids', $hypothesis)) {
                if (!is_array($hypothesis['supporting_event_ids'])) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_EVENT_INVALID: ' . $id);
                }
                foreach ($hypothesis['supporting_event_ids'] as $eventId) {
                    if (!is_string($eventId) || trim($eventId) === '') {
                        throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_EVENT_INVALID: ' . $id);
                    }
                }
                if ($this->sortedUnique($hypothesis['supporting_event_ids']) !== $eventIds) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_HYPOTHESIS_EVENT_MISMATCH: ' . $id);
                }
            }
            $hypothesisById[$id] = [
                'hypothesis_id' => $id,
                'snapshot_sha256' => $this->canonicalSnapshotHash($hypothesis),
                'scope_id' => $hypothesis['scope_id'],
                'entity_ref' => $hypothesis['entity_ref'],
                'property_ref' => $hypothesis['property_ref'],
                'from' => $from,
                'to' => $to,
                'value_fingerprint' => strtolower((string) $hypothesis['state_value_fingerprint']),
                'assertion_ids' => $this->sortedUnique($supportIds),
                'evidence_ids' => $evidenceIds,
                'event_ids' => $eventIds,
            ];
        }

        $required = [];
        foreach ($requiredEvidenceClasses as $class) {
            if (!is_string($class) || !in_array($class, ['DIRECT', 'INDIRECT', 'ASSUMPTION'], true)
                || isset($required[$class])) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_REQUIRED_EVIDENCE_CLASS_INVALID.');
            }
            $required[$class] = true;
        }
        $requiredClasses = array_keys($required);
        sort($requiredClasses, SORT_STRING);

        if (count($pairs) > $maxComparisons) {
            throw new InvalidArgumentException('TEMPORAL_COMPARISON_LIMIT_EXCEEDED: no pairs were truncated.');
        }
        $pairKeys = [];
        $comparisons = [];
        foreach ($pairs as $pair) {
            if (!is_array($pair) || !isset($pair['left_hypothesis_id'], $pair['right_hypothesis_id'])
                || !is_string($pair['left_hypothesis_id']) || !is_string($pair['right_hypothesis_id'])
                || $pair['left_hypothesis_id'] === $pair['right_hypothesis_id']
                || !isset($hypothesisById[$pair['left_hypothesis_id']], $hypothesisById[$pair['right_hypothesis_id']])) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_PAIR_INVALID.');
            }
            $leftId = $pair['left_hypothesis_id'];
            $rightId = $pair['right_hypothesis_id'];
            if (strcmp($leftId, $rightId) > 0) {
                [$leftId, $rightId] = [$rightId, $leftId];
            }
            $pairKey = $leftId < $rightId ? $leftId . "\0" . $rightId : $rightId . "\0" . $leftId;
            if (isset($pairKeys[$pairKey])) {
                throw new InvalidArgumentException('TEMPORAL_COMPARISON_PAIR_DUPLICATE.');
            }
            $pairKeys[$pairKey] = true;
            $left = $hypothesisById[$leftId];
            $right = $hypothesisById[$rightId];
            $comparable = $left['scope_id'] === $right['scope_id']
                && $left['entity_ref'] === $right['entity_ref']
                && $left['property_ref'] === $right['property_ref']
                && $left['from'] === $right['from'] && $left['to'] === $right['to'];

            if (!$comparable) {
                $comparisons[] = $this->comparisonRecord($left, $right, 'NOT_COMPARABLE', [], [], [], [], []);
                continue;
            }

            $commonEvidence = array_values(array_intersect($left['evidence_ids'], $right['evidence_ids']));
            sort($commonEvidence, SORT_STRING);
            $leftOnly = array_values(array_diff($left['evidence_ids'], $commonEvidence));
            $rightOnly = array_values(array_diff($right['evidence_ids'], $commonEvidence));
            sort($leftOnly, SORT_STRING);
            sort($rightOnly, SORT_STRING);

            $disagreements = [];
            if ($left['value_fingerprint'] !== $right['value_fingerprint']) {
                $disagreementCount = count($left['assertion_ids']) * count($right['assertion_ids']);
                if ($disagreementCount > $maxAssertionDisagreements) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_ASSERTION_DISAGREEMENT_LIMIT_EXCEEDED.');
                }
                foreach ($left['assertion_ids'] as $leftAssertionId) {
                    foreach ($right['assertion_ids'] as $rightAssertionId) {
                        $disagreements[] = [
                            'left_assertion_id' => $leftAssertionId,
                            'right_assertion_id' => $rightAssertionId,
                            'classification' => 'ASSERTION_VALUE_DISAGREEMENT',
                        ];
                    }
                }
            }

            $evidenceClassifications = [];
            foreach (array_unique(array_merge($left['evidence_ids'], $right['evidence_ids'])) as $evidenceId) {
                $class = $globalEvidenceClasses[$evidenceId] ?? null;
                $evidenceClassifications[$evidenceId] = $class ?? 'EVIDENCE_CLASSIFICATION_UNKNOWN';
            }
            ksort($evidenceClassifications, SORT_STRING);
            $missingClasses = [];
            foreach (['left' => $left, 'right' => $right] as $side => $hypothesis) {
                $present = [];
                foreach ($hypothesis['evidence_ids'] as $evidenceId) {
                    $class = $evidenceClassifications[$evidenceId] ?? 'EVIDENCE_CLASSIFICATION_UNKNOWN';
                    if (in_array($class, ['DIRECT', 'INDIRECT', 'ASSUMPTION'], true)) {
                        $present[$class] = true;
                    }
                }
                $missingClasses[$side] = array_values(array_diff($requiredClasses, array_keys($present)));
            }
            $classification = $left['value_fingerprint'] === $right['value_fingerprint']
                ? 'SAME_VALUE_FINGERPRINT' : 'VALUE_DISAGREEMENT_REQUIRES_REVIEW';
            $comparisons[] = $this->comparisonRecord(
                $left,
                $right,
                $classification,
                $commonEvidence,
                $leftOnly,
                $rightOnly,
                $disagreements,
                $evidenceClassifications,
                $missingClasses
            );
        }

        usort($comparisons, static fn (array $a, array $b): int => strcmp($a['comparison_id'], $b['comparison_id']));
        return [
            'format' => self::FORMAT,
            'comparison_status' => 'COMPARISONS_COMPLETED_WITHOUT_WINNER_SELECTION',
            'comparison_count' => count($comparisons),
            'comparisons' => $comparisons,
            'required_evidence_classes' => $requiredClasses,
            'truth_determination' => 'NOT_PERFORMED',
            'hypothesis_ranking' => 'PROHIBITED',
            'winner_selection' => 'PROHIBITED',
            'majority_vote' => 'PROHIBITED',
            'automatic_fact_promotion' => false,
            'source_hypothesis_mutation' => false,
            'history_persistence' => 'AVAILABLE_VIA_SEPARATE_REPOSITORY_NOT_AUTOMATIC',
        ];
    }

    private function comparisonRecord(
        array $left,
        array $right,
        string $status,
        array $commonEvidence,
        array $leftOnly,
        array $rightOnly,
        array $disagreements,
        array $classifications,
        array $missingClasses = []
    ): array {
        $identity = [
            'left_hypothesis_id' => $left['hypothesis_id'],
            'right_hypothesis_id' => $right['hypothesis_id'],
            'left_hypothesis_snapshot_sha256' => $left['snapshot_sha256'],
            'right_hypothesis_snapshot_sha256' => $right['snapshot_sha256'],
            'status' => $status,
            'common_evidence_ids' => $commonEvidence,
            'left_only_evidence_ids' => $leftOnly,
            'right_only_evidence_ids' => $rightOnly,
            'assertion_disagreements' => $disagreements,
            'evidence_classifications' => $classifications,
            'missing_required_classes' => $missingClasses,
        ];
        $canonical = json_encode($identity, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        return ['comparison_id' => 'ithink-hypothesis-comparison-' . substr(hash('sha256', $canonical), 0, 40)] + $identity
            + [
                'absence_of_evidence' => 'NOT_EVIDENCE_OF_ABSENCE',
                'evaluation_history' => 'NOT_PERSISTED',
            ];
    }

    private function canonicalSnapshotHash(array $snapshot): string
    {
        $normalize = function (mixed $value) use (&$normalize): mixed {
            if (!is_array($value)) {
                if (is_object($value) || is_resource($value)) {
                    throw new InvalidArgumentException('TEMPORAL_COMPARISON_SNAPSHOT_NOT_JSON_COMPATIBLE.');
                }
                return $value;
            }
            if (array_is_list($value)) {
                return array_map($normalize, $value);
            }
            ksort($value, SORT_STRING);
            foreach ($value as $key => $item) {
                $value[$key] = $normalize($item);
            }
            return $value;
        };
        $json = json_encode(
            $normalize($snapshot),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION
        );
        return hash('sha256', $json);
    }

    private function parseTime(mixed $value, string $field): DateTimeImmutable
    {
        if (!is_string($value)
            || preg_match('~^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:Z|[+-]\d{2}:\d{2})$~D', $value) !== 1) {
            throw new InvalidArgumentException($field . '_MUST_BE_OFFSET_AWARE_ISO8601_SECOND_PRECISION.');
        }
        try {
            $date = new DateTimeImmutable($value);
        } catch (\Exception $error) {
            throw new InvalidArgumentException($field . '_INVALID.', 0, $error);
        }
        $errors = DateTimeImmutable::getLastErrors();
        if ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
            throw new InvalidArgumentException($field . '_INVALID_CALENDAR_VALUE.');
        }
        return $date;
    }

    private function sortedUnique(array $values): array
    {
        $values = array_values(array_unique($values));
        sort($values, SORT_STRING);
        return $values;
    }
}
