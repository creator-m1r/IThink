<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Integration\MirWeb;

use InvalidArgumentException;

/**
 * Resolves only explicitly reviewed precedence claims into a partial order.
 *
 * Timestamps, source ordinals and array positions are never used as implicit
 * ordering rules. The resolver is pure: it does not mutate event envelopes.
 */
final class TemporalOrderingResolver
{
    private const FORMAT = 'ithink-temporal-order-resolution/1';

    /**
     * @param list<array<string,mixed>> $events
     * @param list<array<string,mixed>> $claims
     * @return array<string,mixed>
     */
    public function resolve(array $events, array $claims): array
    {
        if ($events === []) {
            throw new InvalidArgumentException('TEMPORAL_ORDER_REQUIRES_EVENTS.');
        }

        $eventIds = [];
        $availableEvidenceIds = [];
        foreach ($events as $event) {
            if (!is_array($event)
                || ($event['format'] ?? null) !== 'ithink-temporal-event-candidate/1'
                || !isset($event['event_id'])
                || !is_string($event['event_id'])
                || trim($event['event_id']) === '') {
                throw new InvalidArgumentException('TEMPORAL_EVENT_ENVELOPE_INVALID.');
            }
            $id = $event['event_id'];
            if (isset($eventIds[$id])) {
                throw new InvalidArgumentException('TEMPORAL_EVENT_ID_DUPLICATE: ' . $id);
            }
            $eventIds[$id] = true;
            $eventEvidence = $event['evidence'] ?? [];
            if (!is_array($eventEvidence)) {
                throw new InvalidArgumentException('TEMPORAL_EVENT_EVIDENCE_INVALID: ' . $id);
            }
            foreach ($eventEvidence as $evidence) {
                if (!is_array($evidence) || !isset($evidence['evidence_id']) || !is_string($evidence['evidence_id']) || trim($evidence['evidence_id']) === '') {
                    throw new InvalidArgumentException('TEMPORAL_EVENT_EVIDENCE_INVALID: ' . $id);
                }
                $availableEvidenceIds[$evidence['evidence_id']] = true;
            }
        }

        $adjacency = [];
        $indegree = [];
        $predecessors = [];
        $successors = [];
        foreach (array_keys($eventIds) as $id) {
            $adjacency[$id] = [];
            $indegree[$id] = 0;
            $predecessors[$id] = [];
            $successors[$id] = [];
        }

        $claimIds = [];
        $acceptedClaims = [];
        foreach ($claims as $claim) {
            if (!is_array($claim)) {
                throw new InvalidArgumentException('TEMPORAL_ORDER_CLAIM_INVALID.');
            }
            foreach (['claim_id', 'before_event_id', 'after_event_id', 'basis', 'review_status', 'evidence_ids'] as $field) {
                if (!array_key_exists($field, $claim)) {
                    throw new InvalidArgumentException('TEMPORAL_ORDER_CLAIM_MISSING_FIELD: ' . $field);
                }
            }
            foreach (['claim_id', 'before_event_id', 'after_event_id', 'basis'] as $field) {
                if (!is_string($claim[$field]) || trim($claim[$field]) === '') {
                    throw new InvalidArgumentException('TEMPORAL_ORDER_CLAIM_FIELD_INVALID: ' . $field);
                }
            }
            $claimId = $claim['claim_id'];
            if (isset($claimIds[$claimId])) {
                throw new InvalidArgumentException('TEMPORAL_ORDER_CLAIM_ID_DUPLICATE: ' . $claimId);
            }
            $claimIds[$claimId] = true;
            $before = $claim['before_event_id'];
            $after = $claim['after_event_id'];
            if (!isset($eventIds[$before]) || !isset($eventIds[$after])) {
                throw new InvalidArgumentException('TEMPORAL_ORDER_CLAIM_UNKNOWN_EVENT: ' . $claimId);
            }
            if ($before === $after) {
                throw new InvalidArgumentException('TEMPORAL_ORDER_SELF_EDGE: ' . $claimId);
            }
            if ($claim['review_status'] !== 'REVIEWED') {
                throw new InvalidArgumentException('TEMPORAL_ORDER_CLAIM_NOT_REVIEWED: ' . $claimId);
            }
            if (!is_array($claim['evidence_ids']) || $claim['evidence_ids'] === []) {
                throw new InvalidArgumentException('TEMPORAL_ORDER_CLAIM_EVIDENCE_REQUIRED: ' . $claimId);
            }
            $evidenceSeen = [];
            foreach ($claim['evidence_ids'] as $evidenceId) {
                if (!is_string($evidenceId) || trim($evidenceId) === '' || isset($evidenceSeen[$evidenceId])) {
                    throw new InvalidArgumentException('TEMPORAL_ORDER_CLAIM_EVIDENCE_INVALID: ' . $claimId);
                }
                if (!isset($availableEvidenceIds[$evidenceId])) {
                    throw new InvalidArgumentException('TEMPORAL_ORDER_CLAIM_EVIDENCE_UNKNOWN: ' . $claimId);
                }
                $evidenceSeen[$evidenceId] = true;
            }

            $acceptedClaims[] = [
                'claim_id' => $claimId,
                'before_event_id' => $before,
                'after_event_id' => $after,
                'basis' => $claim['basis'],
                'evidence_ids' => array_values($claim['evidence_ids']),
                'review_status' => 'REVIEWED',
            ];

            if (!isset($adjacency[$before][$after])) {
                $adjacency[$before][$after] = true;
                $indegree[$after]++;
                $successors[$before][] = $after;
                $predecessors[$after][] = $before;
            }
        }

        $layers = [];
        $remaining = $indegree;
        $hasAmbiguousLayer = false;
        $ready = [];
        foreach ($remaining as $id => $degree) {
            if ($degree === 0) {
                $ready[] = $id;
            }
        }

        while ($ready !== []) {
            sort($ready, SORT_STRING);
            if (count($ready) > 1) {
                $hasAmbiguousLayer = true;
            }
            $layers[] = $ready;
            $nextReady = [];
            foreach ($ready as $id) {
                foreach (array_keys($adjacency[$id]) as $next) {
                    $remaining[$next]--;
                    if ($remaining[$next] === 0) {
                        $nextReady[] = $next;
                    }
                }
            }
            $ready = $nextReady;
        }

        $blockedEventIds = [];
        foreach ($remaining as $id => $degree) {
            if ($degree > 0) {
                $blockedEventIds[] = $id;
            }
        }
        sort($blockedEventIds, SORT_STRING);

        $cycleEventIds = [];
        if ($blockedEventIds !== []) {
            $colors = array_fill_keys(array_keys($eventIds), 0);
            foreach (array_keys($eventIds) as $root) {
                if ($colors[$root] !== 0) {
                    continue;
                }
                $path = [];
                $pathPositions = [];
                $frames = [[
                    'event_id' => $root,
                    'neighbors' => array_keys($adjacency[$root]),
                    'next_neighbor' => 0,
                ]];
                $colors[$root] = 1;
                $pathPositions[$root] = 0;
                $path[] = $root;

                while ($frames !== []) {
                    $frameIndex = count($frames) - 1;
                    $eventId = $frames[$frameIndex]['event_id'];
                    $neighborIndex = $frames[$frameIndex]['next_neighbor'];
                    $neighbors = $frames[$frameIndex]['neighbors'];

                    if ($neighborIndex >= count($neighbors)) {
                        $colors[$eventId] = 2;
                        unset($pathPositions[$eventId]);
                        array_pop($frames);
                        array_pop($path);
                        continue;
                    }

                    $next = $neighbors[$neighborIndex];
                    $frames[$frameIndex]['next_neighbor']++;
                    if ($colors[$next] === 0) {
                        $colors[$next] = 1;
                        $pathPositions[$next] = count($path);
                        $path[] = $next;
                        $frames[] = [
                            'event_id' => $next,
                            'neighbors' => array_keys($adjacency[$next]),
                            'next_neighbor' => 0,
                        ];
                    } elseif ($colors[$next] === 1) {
                        $cycleStart = $pathPositions[$next];
                        for ($i = $cycleStart; $i < count($path); $i++) {
                            $cycleEventIds[$path[$i]] = true;
                        }
                    }
                }
            }
            $cycleEventIds = array_keys($cycleEventIds);
            sort($cycleEventIds, SORT_STRING);
            $status = 'ORDER_CONFLICT_CYCLE';
            $layers = [];
        } elseif ($hasAmbiguousLayer) {
            $status = 'ORDER_PARTIAL_AMBIGUOUS';
        } else {
            $status = 'ORDER_TOTAL';
        }

        usort($acceptedClaims, static fn (array $left, array $right): int => strcmp($left['claim_id'], $right['claim_id']));

        foreach ($predecessors as &$ids) {
            sort($ids, SORT_STRING);
        }
        unset($ids);
        foreach ($successors as &$ids) {
            sort($ids, SORT_STRING);
        }
        unset($ids);

        $eventResults = [];
        foreach (array_keys($eventIds) as $id) {
            $eventResults[$id] = [
                'event_id' => $id,
                'predecessor_event_ids' => $predecessors[$id],
                'successor_event_ids' => $successors[$id],
                'ordering_status' => $status === 'ORDER_CONFLICT_CYCLE'
                    ? 'ORDER_CONFLICT'
                    : (($predecessors[$id] === [] && $successors[$id] === [] && count($eventIds) > 1)
                        ? 'UNORDERED'
                        : 'ORDER_RELATIONS_RECORDED'),
            ];
        }
        ksort($eventResults, SORT_STRING);

        return [
            'format' => self::FORMAT,
            'resolution_status' => $status,
            'event_count' => count($eventIds),
            'accepted_claim_count' => count($acceptedClaims),
            'accepted_claims' => $acceptedClaims,
            'topological_layers' => $layers,
            'event_relations' => $eventResults,
            'cycle_event_ids' => $cycleEventIds,
            'blocked_event_ids' => $blockedEventIds,
            'ordering_basis' => 'EXPLICIT_REVIEWED_CLAIMS_ONLY',
            'timestamp_inference' => 'PROHIBITED',
            'source_ordinal_inference' => 'PROHIBITED',
            'state_reconstruction' => 'NOT_PERFORMED',
            'input_mutation' => false,
        ];
    }
}
