<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

use DateTimeImmutable;
use Throwable;

/**
 * Deterministically replays lifecycle events from a root-authenticated,
 * append-only trust-registry snapshot chain.
 *
 * Operational state and compromise evidence are independent timelines.
 * The reducer is read-only and never repairs or rewrites signed events.
 */
final class IdentityTrustKeyLifecycleReplay
{
    public const POLICY_VERSION = '1.0.0';

    private const OPERATIONAL_EVENTS = [
        'KEY_REGISTERED',
        'KEY_ACTIVATED',
        'KEY_SUSPENDED',
        'KEY_REACTIVATED',
        'KEY_REVOKED',
        'KEY_EXPIRED',
        'KEY_REPLACED',
    ];

    public function __construct(
        private readonly IdentityTrustRegistrySnapshotChainValidator $chainValidator = new IdentityTrustRegistrySnapshotChainValidator()
    ) {
    }

    /**
     * @param array<int,array{payload:array<string,mixed>,envelope:array<string,mixed>}> $signedSnapshots
     * @param array<string,array<string,mixed>> $configuredRootAnchors
     * @return array<string,mixed>
     */
    public function replay(
        array $signedSnapshots,
        array $configuredRootAnchors,
        string $policyVersion = self::POLICY_VERSION,
        ?string $expectedGenesisSha256 = null
    ): array {
        if ($policyVersion !== self::POLICY_VERSION) {
            return $this->failure('IDV-LC-018', 'Unsupported lifecycle replay policy version: ' . $policyVersion);
        }

        $chainReport = $this->chainValidator->validateChain(
            $signedSnapshots,
            $configuredRootAnchors,
            $expectedGenesisSha256
        );
        if (($chainReport['status'] ?? null) !== 'IDENTITY_TRUST_REGISTRY_CHAIN_VERIFIED') {
            return [
                'status' => 'IDENTITY_TRUST_LIFECYCLE_REPLAY_REJECTED',
                'diagnostics' => [[
                    'diagnostic_code' => 'IDV-LC-019',
                    'severity' => 'ERROR',
                    'message' => 'Lifecycle replay requires a chain accepted by TR-03.',
                ]],
                'chain_report' => $chainReport,
                'input_mutated' => false,
            ];
        }

        $headPayload = $signedSnapshots[count($signedSnapshots) - 1]['payload'];
        $keys = [];
        foreach ($headPayload['keys'] as $key) {
            $keys[$key['key_id']] = [
                'identity' => $key,
                'operational_state' => 'UNREGISTERED',
                'registered' => false,
                'registration_event_id' => null,
                'last_operational_effective_at' => null,
                'last_recorded_at' => null,
                'last_suspension_event_id' => null,
                'unresolved_compromise_event_id' => null,
                'operational_transitions' => [],
                'compromise_history' => [],
                'compromise_uncertain' => false,
                'replacement_key_id' => null,
            ];
        }

        $eventIds = [];
        $eventById = [];
        $eventPosition = [];
        $globalLastRecordedAt = null;
        $eventCount = 0;
        $operationalTransitionCount = 0;
        $compromiseDeclarationCount = 0;
        $unresolvedCompromiseCount = 0;
        $indeterminate = false;
        $diagnostics = [];

        foreach ($signedSnapshots as $snapshot) {
            $sequence = $snapshot['payload']['sequence'];
            foreach ($snapshot['payload']['events'] as $event) {
                // TR-03 proves the prefix property; replay each event only once,
                // using the latest head payload as the complete event log.
                if (isset($eventIds[$event['event_id']])) {
                    continue;
                }
                $eventIds[$event['event_id']] = true;
                $eventById[$event['event_id']] = $event;
            }
        }

        // The latest authenticated snapshot contains the entire append-only event
        // prefix. Iterate it once, retaining its exact order and introduction seq.
        $eventById = [];
        foreach ($headPayload['events'] as $position => $event) {
            $eventById[$event['event_id']] = $event;
            $eventPosition[$event['event_id']] = $position;
        }

        foreach ($headPayload['events'] as $position => $event) {
            $eventCount++;
            $eventId = $event['event_id'];
            $keyId = $event['key_id'];
            $type = $event['event_type'];
            $introducedSequence = $event['introduced_in_sequence'];

            if (!isset($keys[$keyId])) {
                return $this->eventFailure('IDV-LC-002', 'Lifecycle event references an unknown key.', $event);
            }

            $recordedAt = $this->parseTimestamp($event['recorded_at']);
            if ($recordedAt === null) {
                return $this->eventFailure('IDV-LC-017', 'Event recorded_at timestamp is invalid.', $event);
            }
            if ($globalLastRecordedAt !== null && $recordedAt < $globalLastRecordedAt) {
                return $this->eventFailure('IDV-LC-006', 'Event recorded_at regresses in append order.', $event);
            }
            $globalLastRecordedAt = $recordedAt;

            $state =& $keys[$keyId];
            $effectiveAt = $this->parseTimestamp($event['effective_at']);
            if ($effectiveAt === null) {
                unset($state);
                return $this->eventFailure('IDV-LC-017', 'Event effective_at timestamp is invalid.', $event);
            }

            if (in_array($type, self::OPERATIONAL_EVENTS, true)) {
                if ($state['last_operational_effective_at'] !== null
                    && $effectiveAt < $state['last_operational_effective_at']) {
                    unset($state);
                    return $this->eventFailure('IDV-LC-007', 'Ordinary operational effective_at regresses for this key.', $event);
                }
            }

            $supersedes = $event['supersedes_event_id'];
            if ($supersedes !== null) {
                if (!isset($eventById[$supersedes]) || !isset($eventPosition[$supersedes]) || $eventPosition[$supersedes] >= $position) {
                    unset($state);
                    return $this->eventFailure('IDV-LC-008', 'Supersession reference is dangling or points forward.', $event);
                }
                $priorEvent = $eventById[$supersedes];
                if ($priorEvent['key_id'] !== $keyId || $priorEvent['event_id'] === $eventId) {
                    unset($state);
                    return $this->eventFailure('IDV-LC-009', 'Supersession reference belongs to another key or references itself.', $event);
                }
            }

            if ($type === 'KEY_REGISTERED') {
                if ($state['registered']) {
                    unset($state);
                    return $this->eventFailure('IDV-LC-004', 'Key has more than one registration event.', $event);
                }
                if ($state['identity']['introduced_in_sequence'] !== $introducedSequence) {
                    unset($state);
                    return $this->eventFailure('IDV-LC-004', 'Registration sequence differs from key identity introduction sequence.', $event);
                }
                if ($supersedes !== null) {
                    unset($state);
                    return $this->eventFailure('IDV-LC-008', 'Registration event cannot supersede another event.', $event);
                }
                $state['registered'] = true;
                $state['operational_state'] = 'REGISTERED';
                $state['registration_event_id'] = $eventId;
                $this->appendOperationalTransition($state, $event);
                $state['last_operational_effective_at'] = $effectiveAt;
                $operationalTransitionCount++;
                unset($state);
                continue;
            }

            if (!$state['registered']) {
                unset($state);
                return $this->eventFailure('IDV-LC-003', 'Key lifecycle event occurs before its registration event.', $event);
            }

            if ($type === 'KEY_COMPROMISE_DECLARED') {
                $eventData = $event['event_data'] ?? null;
                $validation = $this->validateCompromiseDeclaration($eventData, $event);
                if ($validation !== null) {
                    unset($state);
                    return $validation;
                }
                if ($state['unresolved_compromise_event_id'] !== null) {
                    if ($supersedes !== $state['unresolved_compromise_event_id']
                        || ($eventById[$supersedes]['event_type'] ?? null) !== 'KEY_COMPROMISE_DECLARED') {
                        unset($state);
                        return $this->eventFailure('IDV-LC-015', 'A new compromise declaration must explicitly supersede the unresolved declaration.', $event);
                    }
                } elseif ($supersedes !== null) {
                    unset($state);
                    return $this->eventFailure('IDV-LC-008', 'Compromise declaration supersedes an event when no unresolved declaration exists.', $event);
                }

                $state['unresolved_compromise_event_id'] = $eventId;
                $state['compromise_history'][] = [
                    'event_id' => $eventId,
                    'event_type' => $type,
                    'effective_at' => $event['effective_at'],
                    'recorded_at' => $event['recorded_at'],
                    'event_data' => $eventData,
                    'evidence_refs' => $event['evidence_refs'],
                    'introduced_in_sequence' => $introducedSequence,
                    'cleared_by_event_id' => null,
                ];
                $compromiseDeclarationCount++;
                if ($eventData['boundary_status'] === 'UNKNOWN'
                    || $eventData['compromise_classification'] !== 'CONFIRMED'
                    || $eventData['evidence_status'] !== 'VERIFIED') {
                    $state['compromise_uncertain'] = true;
                    $indeterminate = true;
                }
                unset($state);
                continue;
            }

            if ($type === 'KEY_COMPROMISE_CLEARED') {
                if ($state['unresolved_compromise_event_id'] === null
                    || $supersedes !== $state['unresolved_compromise_event_id']) {
                    unset($state);
                    return $this->eventFailure('IDV-LC-016', 'Compromise clearance must supersede the exact unresolved declaration.', $event);
                }
                $eventData = $event['event_data'] ?? null;
                if (!is_array($eventData)
                    || array_is_list($eventData)
                    || !is_string($eventData['clearance_basis'] ?? null)
                    || trim($eventData['clearance_basis']) === ''
                    || count($event['evidence_refs']) === 0) {
                    unset($state);
                    return $this->eventFailure('IDV-LC-001', 'Compromise clearance requires a non-empty event_data.clearance_basis.', $event);
                }
                $priorCompromiseEvent = $eventById[$supersedes] ?? null;
                if (!is_array($priorCompromiseEvent)
                    || $this->parseTimestamp($event['effective_at']) <= $this->parseTimestamp($priorCompromiseEvent['effective_at'])) {
                    unset($state);
                    return $this->eventFailure('IDV-LC-007', 'Compromise clearance must take effect after the referenced declaration.', $event);
                }
                foreach ($state['compromise_history'] as &$historyEntry) {
                    if ($historyEntry['event_id'] === $supersedes) {
                        $historyEntry['cleared_by_event_id'] = $eventId;
                        break;
                    }
                }
                unset($historyEntry);
                $state['compromise_history'][] = [
                    'event_id' => $eventId,
                    'event_type' => $type,
                    'effective_at' => $event['effective_at'],
                    'recorded_at' => $event['recorded_at'],
                    'event_data' => $eventData,
                    'evidence_refs' => $event['evidence_refs'],
                    'introduced_in_sequence' => $introducedSequence,
                    'cleared_compromise_event_id' => $supersedes,
                ];
                $state['unresolved_compromise_event_id'] = null;
                $state['compromise_uncertain'] = false;
                unset($state);
                continue;
            }

            $priorOperationalState = $state['operational_state'];
            $transition = $this->applyOperationalTransition($type, $event, $state, $keys, $eventById);
            if ($transition !== null) {
                unset($state);
                return $transition;
            }
            $this->appendOperationalTransition($state, $event, $priorOperationalState);
            $state['last_operational_effective_at'] = $effectiveAt;
            $state['last_recorded_at'] = $recordedAt;
            $operationalTransitionCount++;
            unset($state);
        }

        $keyReports = [];
        foreach ($keys as $keyId => $state) {
            if (!$state['registered']) {
                return $this->failure('IDV-LC-003', 'Key record has no registration event.', ['key_id' => $keyId]);
            }
            if ($state['unresolved_compromise_event_id'] !== null) {
                $unresolvedCompromiseCount++;
            }
            $keyReports[$keyId] = [
                'key_identity' => $state['identity'],
                'registration_event_id' => $state['registration_event_id'],
                'operational_state' => $state['operational_state'],
                'operational_transitions' => $state['operational_transitions'],
                'operational_intervals' => $this->buildOperationalIntervals($state['operational_transitions']),
                'compromise_history' => $state['compromise_history'],
                'unresolved_compromise_event_id' => $state['unresolved_compromise_event_id'],
                'compromise_uncertain' => $state['compromise_uncertain'],
                'replacement_key_id' => $state['replacement_key_id'],
            ];
        }
        ksort($keyReports, SORT_STRING);

        return [
            'status' => $indeterminate
                ? 'IDENTITY_TRUST_LIFECYCLE_REPLAY_INDETERMINATE'
                : 'IDENTITY_TRUST_LIFECYCLE_REPLAY_VERIFIED',
            'policy_version' => $policyVersion,
            'registry_id' => $chainReport['registry_id'],
            'policy_id' => $chainReport['policy_id'],
            'genesis_sha256' => $chainReport['genesis_sha256'],
            'head_sha256' => $chainReport['head_sha256'],
            'head_sequence' => $chainReport['head_sequence'],
            'snapshot_count' => $chainReport['snapshot_count'],
            'key_count' => count($keyReports),
            'event_count' => $eventCount,
            'operational_transition_count' => $operationalTransitionCount,
            'compromise_declaration_count' => $compromiseDeclarationCount,
            'unresolved_compromise_count' => $unresolvedCompromiseCount,
            'keys' => $keyReports,
            'chain_verified' => true,
            'lifecycle_semantics_verified' => true,
            'trusted_timestamps_verified' => false,
            'input_mutated' => false,
            'diagnostics' => $diagnostics,
            'limitations' => [
                'Event timestamps are authenticated publisher claims, not trusted timestamp assertions.',
                'Compromise boundaries are evidence claims and may remain unknown or indeterminate.',
                'This replay does not decide historical checkpoint-signature acceptance; TR-05 must apply the selected historical policy.',
                'Evidence references are preserved but their underlying documents are not authenticated by this reducer.',
            ],
        ];
    }

    /**
     * Reconstructs a key's state using an authenticated registry snapshot
     * selected by its exact sequence and a publisher-claimed effective time.
     *
     * The selected sequence is a knowledge boundary; claimedTime is not trusted
     * time. The method authenticates the full chain, selects the requested
     * snapshot prefix, then independently replays that prefix.
     *
     * @param array<int,array{payload:array<string,mixed>,envelope:array<string,mixed>}> $signedSnapshots
     * @param array<string,array<string,mixed>> $configuredRootAnchors
     * @return array<string,mixed>
     */
    public function stateAt(
        array $signedSnapshots,
        array $configuredRootAnchors,
        string $keyId,
        string $claimedTime,
        int $registrySequence,
        string $policyVersion = self::POLICY_VERSION,
        ?string $expectedGenesisSha256 = null
    ): array {
        $claimedInstant = $this->parseTimestamp($claimedTime);
        if ($claimedInstant === null) {
            return $this->failure('IDV-LC-017', 'Historical query claimed_time is invalid or lacks an explicit timezone.');
        }
        if ($registrySequence < 0 || trim($keyId) === '') {
            return $this->failure('IDV-LC-020', 'Historical query requires a non-negative registry sequence and non-empty key identifier.');
        }

        $fullChain = $this->chainValidator->validateChain(
            $signedSnapshots,
            $configuredRootAnchors,
            $expectedGenesisSha256
        );
        if (($fullChain['status'] ?? null) !== 'IDENTITY_TRUST_REGISTRY_CHAIN_VERIFIED') {
            return [
                'status' => 'IDENTITY_TRUST_KEY_STATE_AT_REJECTED',
                'diagnostics' => [[
                    'diagnostic_code' => 'IDV-LC-019',
                    'severity' => 'ERROR',
                    'message' => 'Historical query requires a root-authenticated TR-03 snapshot chain.',
                ]],
                'chain_report' => $fullChain,
                'input_mutated' => false,
            ];
        }

        $selectedIndex = null;
        foreach ($signedSnapshots as $index => $snapshot) {
            if (($snapshot['payload']['sequence'] ?? null) === $registrySequence) {
                $selectedIndex = $index;
                break;
            }
        }
        if ($selectedIndex === null) {
            return $this->failure('IDV-LC-020', 'Requested registry_sequence does not identify a snapshot in the authenticated chain.', [
                'requested_registry_sequence' => $registrySequence,
                'available_head_sequence' => $fullChain['head_sequence'] ?? null,
            ]);
        }

        $prefix = array_slice($signedSnapshots, 0, $selectedIndex + 1);
        $replay = $this->replay(
            $prefix,
            $configuredRootAnchors,
            $policyVersion,
            $expectedGenesisSha256
        );
        if (!in_array($replay['status'] ?? null, [
            'IDENTITY_TRUST_LIFECYCLE_REPLAY_VERIFIED',
            'IDENTITY_TRUST_LIFECYCLE_REPLAY_INDETERMINATE',
        ], true)) {
            return [
                'status' => 'IDENTITY_TRUST_KEY_STATE_AT_REJECTED',
                'diagnostics' => $replay['diagnostics'] ?? [],
                'replay_report' => $replay,
                'input_mutated' => false,
            ];
        }

        if (!isset($replay['keys'][$keyId])) {
            return $this->failure('IDV-LC-002', 'Key is not present in the selected registry snapshot.', [
                'key_id' => $keyId,
                'requested_registry_sequence' => $registrySequence,
            ]);
        }

        $key = $replay['keys'][$keyId];
        $selectedInterval = null;
        foreach ($key['operational_intervals'] as $interval) {
            $startsBeforeOrAt = $interval['start_effective_at'] === null
                || $claimedInstant >= $this->parseTimestamp($interval['start_effective_at']);
            $endsAfter = $interval['end_effective_at'] === null
                || $claimedInstant < $this->parseTimestamp($interval['end_effective_at']);
            if ($startsBeforeOrAt && $endsAfter) {
                $selectedInterval = $interval;
                break;
            }
        }
        if ($selectedInterval === null) {
            return $this->failure('IDV-LC-020', 'No operational interval covers the claimed instant under the selected registry prefix.', [
                'key_id' => $keyId,
                'claimed_time' => $claimedTime,
                'requested_registry_sequence' => $registrySequence,
            ]);
        }

        $knownCompromiseEvents = [];
        $knownCompromiseDeclarations = [];
        $compromiseHistoryEventIdsAtClaimedTime = [];
        $compromiseHistorySequencesAtClaimedTime = [];
        $unresolvedCompromiseEventId = null;
        $unresolvedDeclaration = null;
        foreach ($key['compromise_history'] as $historyEvent) {
            if ($historyEvent['introduced_in_sequence'] > $registrySequence) {
                continue;
            }
            if ($historyEvent['event_type'] === 'KEY_COMPROMISE_DECLARED') {
                $knownCompromiseEvents[] = $historyEvent['event_id'];
                $knownCompromiseDeclarations[] = [
                    'event_id' => $historyEvent['event_id'],
                    'introduced_in_sequence' => $historyEvent['introduced_in_sequence'],
                    'claimed_effective_at' => $historyEvent['effective_at'],
                ];
                if ($this->parseTimestamp($historyEvent['effective_at']) <= $claimedInstant) {
                    $compromiseHistoryEventIdsAtClaimedTime[] = $historyEvent['event_id'];
                    $compromiseHistorySequencesAtClaimedTime[] = $historyEvent['introduced_in_sequence'];
                    $unresolvedCompromiseEventId = $historyEvent['event_id'];
                    $unresolvedDeclaration = $historyEvent;
                }
            } elseif ($historyEvent['event_type'] === 'KEY_COMPROMISE_CLEARED'
                && $this->parseTimestamp($historyEvent['effective_at']) <= $claimedInstant) {
                $compromiseHistoryEventIdsAtClaimedTime[] = $historyEvent['event_id'];
                $compromiseHistorySequencesAtClaimedTime[] = $historyEvent['introduced_in_sequence'];
                if ($unresolvedCompromiseEventId !== null
                    && ($historyEvent['cleared_compromise_event_id'] ?? null) === $unresolvedCompromiseEventId) {
                    $unresolvedCompromiseEventId = null;
                    $unresolvedDeclaration = null;
                }
            }
        }

        $compromiseAssessment = 'NO_KNOWN_COMPROMISE_AT_CLAIMED_TIME';
        $compromiseBoundary = null;
        $retroactivityPolicy = null;
        $compromiseSourceEventIds = [];
        if ($unresolvedDeclaration !== null) {
            $data = $unresolvedDeclaration['event_data'];
            $compromiseBoundary = $data['boundary_status'];
            $retroactivityPolicy = $data['retroactivity_policy'];
            $compromiseSourceEventIds[] = $unresolvedDeclaration['event_id'];
            $earliest = $data['earliest_known_compromise_at'];
            $latest = $data['latest_known_compromise_at'];

            if ($compromiseBoundary === 'KNOWN') {
                $compromiseAssessment = $claimedInstant >= $this->parseTimestamp($earliest)
                    ? 'COMPROMISE_APPLIES_FROM_KNOWN_BOUNDARY'
                    : 'NO_KNOWN_COMPROMISE_AT_CLAIMED_TIME';
            } elseif ($compromiseBoundary === 'BOUNDED') {
                if ($claimedInstant < $this->parseTimestamp($earliest)) {
                    $compromiseAssessment = 'NO_KNOWN_COMPROMISE_AT_CLAIMED_TIME';
                } elseif ($claimedInstant >= $this->parseTimestamp($latest)) {
                    $compromiseAssessment = 'COMPROMISE_APPLIES_AFTER_LATEST_BOUNDARY';
                } elseif ($retroactivityPolicy === 'REJECT_FROM_EARLIEST_BOUNDARY') {
                    $compromiseAssessment = 'COMPROMISE_REJECTED_FROM_EARLIEST_POSSIBLE_BOUNDARY';
                } else {
                    $compromiseAssessment = 'INDETERMINATE_WITHIN_COMPROMISE_BOUNDARY';
                }
            } elseif ($retroactivityPolicy === 'REJECT_ALL_HISTORY') {
                $compromiseAssessment = 'COMPROMISE_REJECTED_FOR_ALL_UNPROVEN_HISTORY';
            } else {
                $compromiseAssessment = 'INDETERMINATE_ALL_UNPROVEN_HISTORY';
            }
        }

        $queryIndeterminate = str_starts_with($compromiseAssessment, 'INDETERMINATE');
        return [
            'status' => $queryIndeterminate
                ? 'IDENTITY_TRUST_KEY_STATE_AT_INDETERMINATE'
                : 'IDENTITY_TRUST_KEY_STATE_AT_RESOLVED',
            'registry_id' => $replay['registry_id'],
            'policy_id' => $replay['policy_id'],
            'policy_version' => $policyVersion,
            'selected_snapshot_sequence' => $registrySequence,
            'selected_snapshot_sha256' => $replay['head_sha256'],
            'genesis_sha256' => $replay['genesis_sha256'],
            'snapshot_count' => $replay['snapshot_count'],
            'key_id' => $keyId,
            'claimed_time' => $claimedTime,
            'claimed_time_is_trusted' => false,
            'operational_state' => $selectedInterval['state'],
            'operational_interval' => $selectedInterval,
            'operational_source_event_ids' => $selectedInterval['source_event_ids'],
            'known_compromise_declaration_event_ids' => $knownCompromiseEvents,
            'known_compromise_declarations' => $knownCompromiseDeclarations,
            'compromise_history_event_ids_at_claimed_time' => $compromiseHistoryEventIdsAtClaimedTime,
            'compromise_history_source_snapshot_sequences_at_claimed_time' => $compromiseHistorySequencesAtClaimedTime,
            'unresolved_compromise_event_id_at_claimed_time' => $unresolvedCompromiseEventId,
            'compromise_boundary_status' => $compromiseBoundary,
            'compromise_retroactivity_policy' => $retroactivityPolicy,
            'compromise_assessment' => $compromiseAssessment,
            'compromise_source_event_ids' => $compromiseSourceEventIds,
            'knowledge_boundary' => [
                'registry_sequence' => $registrySequence,
                'events_introduced_after_sequence_excluded' => true,
                'publisher_recorded_at_is_not_trusted_time' => true,
            ],
            'chain_verified' => true,
            'input_mutated' => false,
            'limitations' => [
                'The selected registry sequence establishes what the authenticated registry contained, not when a human or external system first knew it.',
                'claimed_time is compared with authenticated publisher claims of effective_at; no trusted timestamp authority is consulted.',
                'The compromise assessment is a policy projection, not a final decision about any particular checkpoint signature.',
            ],
            'diagnostics' => [],
        ];
    }

    /**
     * Builds half-open claimed-time intervals from the append-ordered
     * operational transition history. The first interval represents the
     * pre-registration UNREGISTERED state and has no asserted start boundary.
     *
     * @param array<int,array<string,mixed>> $transitions
     * @return array<int,array<string,mixed>>
     */
    private function buildOperationalIntervals(array $transitions): array
    {
        $intervals = [];
        $priorState = 'UNREGISTERED';
        $priorEventId = null;
        $priorEffectiveAt = null;
        $priorSequence = null;

        foreach ($transitions as $transition) {
            $intervals[] = [
                'state' => $priorState,
                'start_effective_at' => $priorEffectiveAt,
                'end_effective_at' => $transition['effective_at'],
                'source_event_ids' => $priorEventId === null ? [] : [$priorEventId],
                'source_snapshot_sequences' => $priorSequence === null ? [] : [$priorSequence],
                'interval_semantics' => '[start, end) using publisher-claimed effective_at',
            ];
            $priorState = $transition['resulting_state'];
            $priorEventId = $transition['event_id'];
            $priorEffectiveAt = $transition['effective_at'];
            $priorSequence = $transition['introduced_in_sequence'];
        }

        $intervals[] = [
            'state' => $priorState,
            'start_effective_at' => $priorEffectiveAt,
            'end_effective_at' => null,
            'source_event_ids' => $priorEventId === null ? [] : [$priorEventId],
            'source_snapshot_sequences' => $priorSequence === null ? [] : [$priorSequence],
            'interval_semantics' => '[start, end) using publisher-claimed effective_at',
        ];

        return $intervals;
    }

    /**
     * @param array<string,mixed> $eventData
     * @param array<string,mixed> $event
     * @return array<string,mixed>|null
     */
    private function validateCompromiseDeclaration($eventData, array $event): ?array
    {
        if (!is_array($eventData) || array_is_list($eventData)) {
            return $this->eventFailure('IDV-LC-013', 'Compromise declaration requires an event_data object.', $event);
        }
        $classification = $eventData['compromise_classification'] ?? null;
        $boundary = $eventData['boundary_status'] ?? null;
        $earliest = $eventData['earliest_known_compromise_at'] ?? null;
        $latest = $eventData['latest_known_compromise_at'] ?? null;
        $retroactivity = $eventData['retroactivity_policy'] ?? null;
        $evidenceStatus = $eventData['evidence_status'] ?? null;
        $reviewer = $eventData['reviewer_id'] ?? null;

        if (!in_array($classification, ['CONFIRMED', 'SUSPECTED', 'POTENTIAL'], true)
            || !in_array($boundary, ['KNOWN', 'BOUNDED', 'UNKNOWN'], true)
            || !in_array($retroactivity, [
                'REJECT_FROM_EARLIEST_BOUNDARY',
                'INDETERMINATE_WITHIN_BOUND',
                'INDETERMINATE_ALL_UNPROVEN_HISTORY',
                'REJECT_ALL_HISTORY',
            ], true)
            || !in_array($evidenceStatus, ['VERIFIED', 'UNVERIFIED', 'CONFLICTING'], true)
            || !is_string($reviewer)
            || trim($reviewer) === ''
            || count($event['evidence_refs']) === 0) {
            return $this->eventFailure('IDV-LC-013', 'Compromise declaration metadata or evidence is incomplete.', $event);
        }

        if ($boundary === 'KNOWN') {
            if (!is_string($earliest) || $latest !== null
                || $this->parseTimestamp($earliest) === null
                || $retroactivity !== 'REJECT_FROM_EARLIEST_BOUNDARY') {
                return $this->eventFailure('IDV-LC-014', 'KNOWN compromise boundary requires one valid earliest timestamp and REJECT_FROM_EARLIEST_BOUNDARY.', $event);
            }
        } elseif ($boundary === 'BOUNDED') {
            if (!is_string($earliest) || !is_string($latest)
                || $this->parseTimestamp($earliest) === null
                || $this->parseTimestamp($latest) === null
                || $this->parseTimestamp($earliest) > $this->parseTimestamp($latest)
                || !in_array($retroactivity, ['INDETERMINATE_WITHIN_BOUND', 'REJECT_FROM_EARLIEST_BOUNDARY'], true)) {
                return $this->eventFailure('IDV-LC-014', 'BOUNDED compromise boundary requires valid ordered earliest/latest timestamps and an explicit compatible policy.', $event);
            }
        } else {
            if ($earliest !== null || $latest !== null
                || !in_array($retroactivity, ['INDETERMINATE_ALL_UNPROVEN_HISTORY', 'REJECT_ALL_HISTORY'], true)) {
                return $this->eventFailure('IDV-LC-014', 'UNKNOWN compromise boundary must not invent timestamps and requires a conservative explicit policy.', $event);
            }
        }
        return null;
    }

    /**
     * @param array<string,mixed> $event
     * @param array<string,mixed> $state
     * @param array<string,array<string,mixed>> $keys
     * @param array<string,array<string,mixed>> $eventById
     * @return array<string,mixed>|null
     */
    private function applyOperationalTransition(
        string $type,
        array $event,
        array &$state,
        array &$keys,
        array $eventById
    ): ?array {
        $current = $state['operational_state'];
        $supersedes = $event['supersedes_event_id'];

        if (in_array($current, ['REVOKED', 'EXPIRED', 'REPLACED'], true)) {
            return $this->eventFailure('IDV-LC-010', 'Terminal key state cannot receive another operational transition.', $event);
        }

        if ($type === 'KEY_ACTIVATED') {
            if ($current !== 'REGISTERED' || $supersedes !== null) {
                return $this->eventFailure('IDV-LC-005', 'KEY_ACTIVATED requires REGISTERED state and no supersession reference.', $event);
            }
            $state['operational_state'] = 'ACTIVE';
            return null;
        }
        if ($type === 'KEY_SUSPENDED') {
            if ($current !== 'ACTIVE' || $supersedes !== null) {
                return $this->eventFailure('IDV-LC-005', 'KEY_SUSPENDED requires ACTIVE state and no supersession reference.', $event);
            }
            $state['operational_state'] = 'SUSPENDED';
            $state['last_suspension_event_id'] = $event['event_id'];
            return null;
        }
        if ($type === 'KEY_REACTIVATED') {
            if ($current !== 'SUSPENDED'
                || $state['last_suspension_event_id'] === null
                || $supersedes !== $state['last_suspension_event_id']) {
                return $this->eventFailure('IDV-LC-008', 'KEY_REACTIVATED must supersede the exact latest suspension event.', $event);
            }
            $priorSuspension = $eventById[$supersedes];
            if ($this->parseTimestamp($event['effective_at']) <= $this->parseTimestamp($priorSuspension['effective_at'])) {
                return $this->eventFailure('IDV-LC-007', 'Reactivation must take effect after the referenced suspension.', $event);
            }
            $state['operational_state'] = 'ACTIVE';
            $state['last_suspension_event_id'] = null;
            return null;
        }
        if ($type === 'KEY_REVOKED') {
            if (!in_array($current, ['REGISTERED', 'ACTIVE', 'SUSPENDED'], true) || $supersedes !== null) {
                return $this->eventFailure('IDV-LC-005', 'KEY_REVOKED requires a non-terminal registered key and no supersession reference.', $event);
            }
            $state['operational_state'] = 'REVOKED';
            return null;
        }
        if ($type === 'KEY_EXPIRED') {
            if (!in_array($current, ['ACTIVE', 'SUSPENDED'], true) || $supersedes !== null) {
                return $this->eventFailure('IDV-LC-005', 'KEY_EXPIRED requires ACTIVE or SUSPENDED state and no supersession reference.', $event);
            }
            $state['operational_state'] = 'EXPIRED';
            return null;
        }
        if ($type === 'KEY_REPLACED') {
            $eventData = $event['event_data'] ?? null;
            if (!in_array($current, ['ACTIVE', 'SUSPENDED'], true)
                || !is_array($eventData)
                || array_is_list($eventData)
                || !is_string($eventData['replacement_key_id'] ?? null)
                || trim($eventData['replacement_key_id']) === ''
                || !in_array($eventData['replacement_reason'] ?? null, [
                    'KEY_ROTATION', 'KEY_COMPROMISE', 'ALGORITHM_MIGRATION',
                    'POLICY_CHANGE', 'OPERATIONAL_REPLACEMENT', 'OTHER_APPROVED',
                ], true)) {
                return $this->eventFailure('IDV-LC-011', 'KEY_REPLACED requires ACTIVE or SUSPENDED state and valid replacement event_data.', $event);
            }
            $replacementId = $eventData['replacement_key_id'];
            if ($replacementId === $event['key_id'] || !isset($keys[$replacementId]) || !$keys[$replacementId]['registered']) {
                return $this->eventFailure('IDV-LC-012', 'Replacement key must be different and registered earlier in append order.', $event);
            }
            if (isset($keys[$replacementId]['identity']['replaces_key_id'])
                && $keys[$replacementId]['identity']['replaces_key_id'] !== $event['key_id']) {
                return $this->eventFailure('IDV-LC-011', 'Replacement key record points to a different predecessor key.', $event);
            }
            if ($supersedes !== null) {
                return $this->eventFailure('IDV-LC-008', 'KEY_REPLACED does not accept a generic supersession reference.', $event);
            }
            $state['operational_state'] = 'REPLACED';
            $state['replacement_key_id'] = $replacementId;
            return null;
        }

        return $this->eventFailure('IDV-LC-001', 'Unsupported event type reached operational reducer.', $event);
    }

    /** @param array<string,mixed> $state @param array<string,mixed> $event */
    private function appendOperationalTransition(array &$state, array $event, ?string $priorState = null): void
    {
        $state['operational_transitions'][] = [
            'event_id' => $event['event_id'],
            'event_type' => $event['event_type'],
            'prior_state' => $priorState ?? 'UNREGISTERED',
            'effective_at' => $event['effective_at'],
            'recorded_at' => $event['recorded_at'],
            'introduced_in_sequence' => $event['introduced_in_sequence'],
            'evidence_refs' => $event['evidence_refs'],
            'resulting_state' => $state['operational_state'],
        ];
    }

    private function priorStateFor(string $eventType): string
    {
        return match ($eventType) {
            'KEY_ACTIVATED' => 'REGISTERED',
            'KEY_SUSPENDED' => 'ACTIVE',
            'KEY_REACTIVATED' => 'SUSPENDED',
            'KEY_REVOKED' => 'REGISTERED|ACTIVE|SUSPENDED',
            'KEY_EXPIRED' => 'ACTIVE|SUSPENDED',
            'KEY_REPLACED' => 'ACTIVE|SUSPENDED',
            default => 'UNKNOWN',
        };
    }

    private function parseTimestamp(string $value): ?DateTimeImmutable
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/D', $value) !== 1) {
            return null;
        }
        try {
            $date = new DateTimeImmutable($value);
            $errors = DateTimeImmutable::getLastErrors();
            if ($errors !== false
                && (($errors['warning_count'] ?? 0) > 0 || ($errors['error_count'] ?? 0) > 0)) {
                return null;
            }
            return $date;
        } catch (Throwable) {
            return null;
        }
    }

    /** @param array<string,mixed> $event */
    private function eventFailure(string $code, string $message, array $event): array
    {
        return $this->failure($code, $message, [
            'event_id' => $event['event_id'] ?? null,
            'key_id' => $event['key_id'] ?? null,
            'snapshot_sequence' => $event['introduced_in_sequence'] ?? null,
        ]);
    }

    /** @param array<string,mixed> $extra */
    private function failure(string $code, string $message, array $extra = []): array
    {
        return array_merge([
            'status' => 'IDENTITY_TRUST_LIFECYCLE_REPLAY_REJECTED',
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
            'chain_verified' => false,
            'lifecycle_semantics_verified' => false,
            'input_mutated' => false,
        ], $extra);
    }
}
