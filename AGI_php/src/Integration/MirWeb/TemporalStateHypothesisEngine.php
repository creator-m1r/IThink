<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Integration\MirWeb;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Builds bounded, evidence-backed alternatives from explicit reviewed
 * assertions. It does not infer transitions or select a winning hypothesis.
 */
final class TemporalStateHypothesisEngine
{
    private const FORMAT = 'ithink-temporal-state-hypotheses/1';

    /**
     * @param list<array<string,mixed>> $events
     * @param array<string,mixed> $orderingResolution
     * @param list<array<string,mixed>> $assertions
     * @param list<array<string,mixed>> $scopes
     * @return array<string,mixed>
     */
    public function generate(
        array $events,
        array $orderingResolution,
        array $assertions,
        array $scopes,
        int $maxHypotheses = 256
    ): array {
        if ($events === [] || $scopes === []) {
            throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_REQUIRES_EVENTS_AND_SCOPES.');
        }
        if ($maxHypotheses < 1 || $maxHypotheses > 10000) {
            throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_LIMIT_OUT_OF_RANGE.');
        }
        $eventEvidence = [];
        foreach ($events as $event) {
            if (!is_array($event)
                || ($event['format'] ?? null) !== 'ithink-temporal-event-candidate/1'
                || !isset($event['event_id'])
                || !is_string($event['event_id'])
                || trim($event['event_id']) === '') {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_EVENT_INVALID.');
            }
            $id = $event['event_id'];
            if (isset($eventEvidence[$id])) {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_EVENT_DUPLICATE: ' . $id);
            }
            $eventEvidence[$id] = [];
            $evidence = $event['evidence'] ?? null;
            if (!is_array($evidence)) {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_EVENT_EVIDENCE_INVALID: ' . $id);
            }
            foreach ($evidence as $item) {
                if (!is_array($item) || !isset($item['evidence_id']) || !is_string($item['evidence_id']) || trim($item['evidence_id']) === '') {
                    throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_EVENT_EVIDENCE_INVALID: ' . $id);
                }
                $eventEvidence[$id][$item['evidence_id']] = true;
            }
        }
        $this->validateOrderingResolution($orderingResolution, array_keys($eventEvidence));

        $normalized = [];
        $assertionIds = [];
        foreach ($assertions as $assertion) {
            if (!is_array($assertion)) {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_ASSERTION_INVALID.');
            }
            foreach (['assertion_id', 'event_id', 'entity_ref', 'property_ref', 'value_fingerprint', 'valid_from', 'valid_to', 'evidence_ids', 'review_status'] as $field) {
                if (!isset($assertion[$field])) {
                    throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_ASSERTION_FIELD_MISSING: ' . $field);
                }
            }
            foreach (['assertion_id', 'event_id', 'entity_ref', 'property_ref', 'value_fingerprint'] as $field) {
                if (!is_string($assertion[$field]) || trim($assertion[$field]) === '') {
                    throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_ASSERTION_FIELD_INVALID: ' . $field);
                }
            }
            $id = $assertion['assertion_id'];
            if (isset($assertionIds[$id])) {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_ASSERTION_DUPLICATE: ' . $id);
            }
            $assertionIds[$id] = true;
            $eventId = $assertion['event_id'];
            if (!isset($eventEvidence[$eventId])) {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_ASSERTION_UNKNOWN_EVENT: ' . $id);
            }
            if ($assertion['review_status'] !== 'REVIEWED') {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_ASSERTION_NOT_REVIEWED: ' . $id);
            }
            $this->validateEvidence($assertion['evidence_ids'], $eventEvidence[$eventId], $id);
            $from = $this->parseTime($assertion['valid_from'], 'ASSERTION_FROM');
            $to = $this->parseTime($assertion['valid_to'], 'ASSERTION_TO');
            if ($to <= $from) {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_ASSERTION_INTERVAL_INVALID: ' . $id);
            }
            $normalized[] = [
                'assertion_id' => $id,
                'event_id' => $eventId,
                'entity_ref' => $assertion['entity_ref'],
                'property_ref' => $assertion['property_ref'],
                'value_fingerprint' => strtolower($assertion['value_fingerprint']),
                'from' => $from->getTimestamp(),
                'to' => $to->getTimestamp(),
                'evidence_ids' => array_values($assertion['evidence_ids']),
            ];
        }

        $scopeIds = [];
        $hypotheses = [];
        $unknownScopes = [];
        foreach ($scopes as $scope) {
            if (!is_array($scope)) {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_SCOPE_INVALID.');
            }
            foreach (['scope_id', 'entity_ref', 'property_ref', 'from', 'to'] as $field) {
                if (!isset($scope[$field]) || !is_string($scope[$field]) || trim($scope[$field]) === '') {
                    throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_SCOPE_FIELD_INVALID: ' . $field);
                }
            }
            $scopeId = $scope['scope_id'];
            if (isset($scopeIds[$scopeId])) {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_SCOPE_DUPLICATE: ' . $scopeId);
            }
            $scopeIds[$scopeId] = true;
            $from = $this->parseTime($scope['from'], 'SCOPE_FROM')->getTimestamp();
            $to = $this->parseTime($scope['to'], 'SCOPE_TO')->getTimestamp();
            if ($to <= $from) {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_SCOPE_INTERVAL_INVALID: ' . $scopeId);
            }

            $byValue = [];
            $partialAssertionIds = [];
            foreach ($normalized as $assertion) {
                if ($assertion['entity_ref'] !== $scope['entity_ref']
                    || $assertion['property_ref'] !== $scope['property_ref']) {
                    continue;
                }
                if ($assertion['from'] <= $from && $assertion['to'] >= $to) {
                    $value = $assertion['value_fingerprint'];
                    $byValue[$value][] = $assertion;
                } elseif ($assertion['from'] < $to && $assertion['to'] > $from) {
                    $partialAssertionIds[] = $assertion['assertion_id'];
                }
            }

            if ($byValue === []) {
                $unknownScopes[] = [
                    'scope_id' => $scopeId,
                    'entity_ref' => $scope['entity_ref'],
                    'property_ref' => $scope['property_ref'],
                    'status' => $partialAssertionIds === [] ? 'UNKNOWN_NO_ASSERTION_COVERS_SCOPE' : 'UNKNOWN_PARTIAL_ASSERTION_COVERAGE',
                    'partial_assertion_ids' => $this->sortedUnique($partialAssertionIds),
                    'interpretation' => 'INSUFFICIENT_EVIDENCE_NOT_A_NEGATIVE_FACT',
                ];
                continue;
            }

            ksort($byValue, SORT_STRING);
            $alternativeCount = count($byValue);
            foreach ($byValue as $valueFingerprint => $supporting) {
                $assertionRefs = [];
                $eventRefs = [];
                $evidenceRefs = [];
                foreach ($supporting as $item) {
                    $assertionRefs[] = $item['assertion_id'];
                    $eventRefs[] = $item['event_id'];
                    foreach ($item['evidence_ids'] as $evidenceId) {
                        $evidenceRefs[] = $evidenceId;
                    }
                }
                $assertionRefs = $this->sortedUnique($assertionRefs);
                $eventRefs = $this->sortedUnique($eventRefs);
                $evidenceRefs = $this->sortedUnique($evidenceRefs);
                $hypothesisId = hash('sha256', json_encode([
                    'scope_id' => $scopeId,
                    'entity_ref' => $scope['entity_ref'],
                    'property_ref' => $scope['property_ref'],
                    'from' => $from,
                    'to' => $to,
                    'value_fingerprint' => $valueFingerprint,
                    'assertion_ids' => $assertionRefs,
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
                if (count($hypotheses) >= $maxHypotheses) {
                    throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_LIMIT_EXCEEDED: no hypotheses were truncated.');
                }
                $hypotheses[] = [
                    'hypothesis_id' => 'ithink-state-hypothesis-' . substr($hypothesisId, 0, 40),
                    'scope_id' => $scopeId,
                    'entity_ref' => $scope['entity_ref'],
                    'property_ref' => $scope['property_ref'],
                    'valid_interval' => [
                        'from' => gmdate('Y-m-d\TH:i:s\Z', $from),
                        'to' => gmdate('Y-m-d\TH:i:s\Z', $to),
                        'semantics' => '[FROM, TO)',
                    ],
                    'state_value_fingerprint' => $valueFingerprint,
                    'supporting_assertion_ids' => $assertionRefs,
                    'supporting_event_ids' => $eventRefs,
                    'evidence_ids' => $evidenceRefs,
                    'status' => $alternativeCount > 1 ? 'ALTERNATIVE_UNRESOLVED' : 'ASSERTED_STATE_CANDIDATE',
                    'truth_status' => 'NOT_ESTABLISHED_BY_HYPOTHESIS_GENERATION',
                    'selection_status' => 'NOT_SELECTED',
                ];
            }
        }

        if (count($hypotheses) > $maxHypotheses) {
            throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_LIMIT_EXCEEDED: no hypotheses were truncated.');
        }
        usort($hypotheses, static fn (array $a, array $b): int => strcmp($a['hypothesis_id'], $b['hypothesis_id']));
        usort($unknownScopes, static fn (array $a, array $b): int => strcmp($a['scope_id'], $b['scope_id']));

        return [
            'format' => self::FORMAT,
            'generation_status' => $hypotheses === [] ? 'NO_ASSERTED_STATE_CANDIDATE' : 'CANDIDATES_GENERATED',
            'hypothesis_count' => count($hypotheses),
            'hypotheses' => $hypotheses,
            'unknown_scopes' => $unknownScopes,
            'ordering_resolution_status' => $orderingResolution['resolution_status'],
            'ordering_used_to_select_hypothesis' => false,
            'transition_inference' => 'PROHIBITED',
            'state_reconstruction' => 'NOT_PERFORMED',
            'majority_vote' => 'PROHIBITED',
            'automatic_hypothesis_selection' => false,
            'automatic_fact_promotion' => false,
            'input_mutation' => false,
        ];
    }

    private function validateOrderingResolution(array $resolution, array $eventIds): void
    {
        if (($resolution['format'] ?? null) !== 'ithink-temporal-order-resolution/1'
            || !isset($resolution['resolution_status'], $resolution['event_count'], $resolution['event_relations'])
            || !is_string($resolution['resolution_status'])
            || !is_int($resolution['event_count'])
            || $resolution['event_count'] !== count($eventIds)
            || !is_array($resolution['event_relations'])) {
            throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_ORDER_RESOLUTION_INVALID.');
        }
        if (!in_array($resolution['resolution_status'], ['ORDER_TOTAL', 'ORDER_PARTIAL_AMBIGUOUS'], true)) {
            throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_ORDER_RESOLUTION_NOT_USABLE.');
        }
        $expectedIds = $eventIds;
        $actualIds = array_keys($resolution['event_relations']);
        sort($expectedIds, SORT_STRING);
        sort($actualIds, SORT_STRING);
        if ($expectedIds !== $actualIds) {
            throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_ORDER_EVENT_SET_MISMATCH.');
        }
        foreach ($resolution['event_relations'] as $eventId => $relation) {
            if (!is_array($relation) || ($relation['event_id'] ?? null) !== $eventId) {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_ORDER_RELATION_INVALID.');
            }
        }
    }

    private function validateEvidence(mixed $items, array $available, string $assertionId): void
    {
        if (!is_array($items) || $items === []) {
            throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_EVIDENCE_REQUIRED: ' . $assertionId);
        }
        $seen = [];
        foreach ($items as $item) {
            if (!is_string($item) || trim($item) === '' || isset($seen[$item]) || !isset($available[$item])) {
                throw new InvalidArgumentException('TEMPORAL_HYPOTHESIS_EVIDENCE_INVALID: ' . $assertionId);
            }
            $seen[$item] = true;
        }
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
