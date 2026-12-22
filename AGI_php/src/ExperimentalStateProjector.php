<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use DateTimeImmutable;
use Throwable;

/**
 * AL-183 — deterministic replay and lifecycle validation for AL-182 events.
 *
 * This component projects a reported event sequence. It never authorizes or
 * executes an experiment, mutates source events, or promotes a hypothesis.
 */
final class ExperimentalStateProjector
{
    public const VERSION = 'AL-183-PHP-0.1.1';
    public const EVENT_FORMAT_VERSION = 1;

    private const EVENT_TYPES = [
        'EXPERIMENT_REGISTERED', 'PROTOCOL_FROZEN', 'AUTHORIZATION_RECORDED',
        'RUN_STARTED', 'ACTION_RECORDED', 'DEVIATION_RECORDED', 'DEVIATION_ASSESSMENT_RECORDED',
        'OBSERVATION_CAPTURED', 'MEASUREMENT_CAPTURED', 'RAW_ARTIFACT_REGISTERED',
        'ANALYSIS_EXECUTED', 'RESULT_CLASSIFIED', 'RUN_ABORTED', 'RUN_COMPLETED',
        'HYPOTHESIS_REVIEW_REQUESTED', 'HYPOTHESIS_VERSION_SUPERSEDED',
        'DEPENDENCY_RECHECK_REQUESTED', 'CORRECTION_APPENDED', 'REPLICATION_LINKED',
        'DATA_WITHDRAWAL_RECORDED', 'REVIEW_DECISION_RECORDED',
    ];

    private const ACQUISITION_TYPES = [
        'ACTION_RECORDED', 'DEVIATION_RECORDED', 'OBSERVATION_CAPTURED',
        'MEASUREMENT_CAPTURED', 'RAW_ARTIFACT_REGISTERED',
    ];

    private const CLASSIFICATIONS = [
        'SUPPORTS', 'CONTRADICTS', 'INCONCLUSIVE', 'CONFOUNDED',
        'OUT_OF_SCOPE', 'MEASUREMENT_FAILURE', 'NOT_OBSERVED', 'NEUTRAL',
    ];

    private const REVIEW_DECISIONS = [
        'RETAIN_AS_HYPOTHESIS', 'REVISE', 'REJECT', 'INSUFFICIENT_EVIDENCE',
    ];

    public function project(array $events, ?string $sourceHeadHash = null): array
    {
        $violations = [];
        $warnings = [];
        $seenEvents = [];
        $experimentId = null;
        $hypothesisRef = null;
        $protocolRef = null;
        $frozenProtocol = null;
        $authorizations = [];
        $runs = [];
        $artifacts = [];
        $analyses = [];
        $results = [];
        $reviewRequests = [];
        $closedReviews = [];
        $corrections = [];
        $previousOccurredAt = null;
        $previousRecordedAt = null;
        $lastSequence = 0;

        if ($sourceHeadHash !== null && preg_match('/^[a-f0-9]{64}$/i', $sourceHeadHash) !== 1) {
            return $this->emptyFailure('SOURCE_HEAD_HASH_INVALID');
        }
        if ($events === []) {
            return $this->emptyFailure('EMPTY_EVENT_HISTORY');
        }
        if (!array_is_list($events)) {
            return $this->emptyFailure('EVENT_COLLECTION_NOT_LIST');
        }

        foreach ($events as $index => $event) {
            $sequence = $index + 1;
            if (!is_object($event)) {
                $violations[] = $this->violation('EVENT_NOT_OBJECT', $sequence, null, null, 'Event must be an object.');
                continue;
            }

            $eventId = is_string($event->event_id ?? null) ? $event->event_id : null;
            $eventType = is_string($event->event_type ?? null) ? $event->event_type : null;
            $eventSequence = $event->sequence ?? null;
            $currentExperimentId = is_string($event->experiment_id ?? null) ? $event->experiment_id : null;
            $payload = is_object($event->payload ?? null) ? $this->objectToArray($event->payload) : null;

            if (!is_int($eventSequence) || $eventSequence !== $sequence) {
                $violations[] = $this->violation('NON_CONTIGUOUS_SEQUENCE', $sequence, $eventId, $eventType, 'Event sequence must equal its one-based position in the supplied history.');
                continue;
            }
            $lastSequence = $eventSequence;

            if (($event->format_version ?? null) !== self::EVENT_FORMAT_VERSION) {
                $violations[] = $this->violation('EVENT_FORMAT_VERSION_UNSUPPORTED', $sequence, $eventId, $eventType, 'Event format_version is not supported by this projector.');
                if ($eventId !== null) {
                    $seenEvents[$eventId] = $sequence;
                }
                continue;
            }

            if ($eventId === null || trim($eventId) === '') {
                $violations[] = $this->violation('EVENT_ID_INVALID', $sequence, null, $eventType, 'event_id must be a non-empty string.');
                continue;
            }
            if (isset($seenEvents[$eventId])) {
                $violations[] = $this->violation('DUPLICATE_EVENT_ID', $sequence, $eventId, $eventType, 'event_id already occurred in this history.', [$seenEvents[$eventId]]);
                continue;
            }
            if ($eventType === null || !in_array($eventType, self::EVENT_TYPES, true)) {
                $violations[] = $this->violation('UNKNOWN_EVENT_TYPE', $sequence, $eventId, $eventType, 'Event type is not supported by this AL-183 version.');
                $seenEvents[$eventId] = $sequence;
                continue;
            }
            if ($currentExperimentId === null || trim($currentExperimentId) === '') {
                $violations[] = $this->violation('EXPERIMENT_ID_INVALID', $sequence, $eventId, $eventType, 'experiment_id must be a non-empty string.');
                $seenEvents[$eventId] = $sequence;
                continue;
            }
            if ($experimentId === null) {
                $experimentId = $currentExperimentId;
            } elseif ($experimentId !== $currentExperimentId) {
                $violations[] = $this->violation('MIXED_EXPERIMENT_IDS', $sequence, $eventId, $eventType, 'All events in one projection must belong to one experiment.');
                $seenEvents[$eventId] = $sequence;
                continue;
            }
            if (!is_array($payload)) {
                $violations[] = $this->violation('EVENT_PAYLOAD_INVALID', $sequence, $eventId, $eventType, 'Event payload must be an object.');
                $seenEvents[$eventId] = $sequence;
                continue;
            }

            $occurredAt = is_string($event->occurred_at ?? null) ? $event->occurred_at : '';
            $recordedAt = is_string($event->recorded_at ?? null) ? $event->recorded_at : '';
            if (!$this->validTimestamp($occurredAt) || !$this->validTimestamp($recordedAt)) {
                $violations[] = $this->violation('EVENT_TIMESTAMP_INVALID', $sequence, $eventId, $eventType, 'occurred_at and recorded_at must be ISO-8601 timestamps with timezone.');
                $seenEvents[$eventId] = $sequence;
                continue;
            }
            if ($previousOccurredAt !== null && $this->timestampLessThan($occurredAt, $previousOccurredAt)) {
                $warnings[] = [
                    'code' => 'TIMESTAMP_ORDER_CONFLICT',
                    'sequence' => $sequence,
                    'message' => 'occurred_at is earlier than the previous event timestamp; sequence remains the replay order.',
                ];
            }
            $previousOccurredAt = $occurredAt;
            if ($previousRecordedAt !== null && $this->timestampLessThan($recordedAt, $previousRecordedAt)) {
                $warnings[] = [
                    'code' => 'RECORDED_AT_ORDER_CONFLICT',
                    'sequence' => $sequence,
                    'message' => 'recorded_at is earlier than the previous registration timestamp; sequence remains the replay order.',
                ];
            }
            $previousRecordedAt = $recordedAt;

            $valid = true;
            $related = [];
            $message = '';

            if ($sequence === 1 && $eventType !== 'EXPERIMENT_REGISTERED') {
                $valid = false;
                $message = 'The first event must be EXPERIMENT_REGISTERED.';
                $code = 'REGISTRATION_NOT_FIRST';
            } elseif ($sequence > 1 && $eventType === 'EXPERIMENT_REGISTERED') {
                $valid = false;
                $message = 'EXPERIMENT_REGISTERED may occur only once at sequence 1.';
                $code = 'DUPLICATE_EXPERIMENT_REGISTRATION';
            } else {
                $code = 'STATE_TRANSITION_INVALID';
            }

            if ($valid) {
                switch ($eventType) {
                    case 'EXPERIMENT_REGISTERED':
                        $candidateHypothesisRef = $payload['hypothesis_ref'] ?? null;
                        $candidateProtocolRef = $payload['protocol_ref'] ?? null;
                        if ($sequence !== 1 || !$this->validVersionedRef($candidateHypothesisRef) || !$this->validVersionedRef($candidateProtocolRef)) {
                            $valid = false;
                            $code = 'REGISTRATION_PAYLOAD_INVALID';
                            $message = 'Registration requires sequence 1 and versioned hypothesis_ref and protocol_ref.';
                        } else {
                            $hypothesisRef = $candidateHypothesisRef;
                            $protocolRef = $candidateProtocolRef;
                        }
                        break;

                    case 'PROTOCOL_FROZEN':
                        $candidate = $payload['protocol_ref'] ?? null;
                        $digest = $payload['protocol_digest'] ?? null;
                        if ($sequence === 1 || $frozenProtocol !== null || !$this->sameVersionedRef($candidate, $protocolRef)
                            || !is_string($digest) || preg_match('/^[a-f0-9]{64}$/i', $digest) !== 1) {
                            $valid = false;
                            $code = 'PROTOCOL_FREEZE_INVALID';
                            $message = 'Protocol freeze must occur once and pin the registered protocol version and SHA-256 digest.';
                        } else {
                            $frozenProtocol = ['ref' => $candidate, 'digest' => strtolower($digest), 'event_id' => $eventId];
                        }
                        break;

                    case 'AUTHORIZATION_RECORDED':
                        $authorizationId = $payload['authorization_id'] ?? null;
                        $decision = $payload['decision'] ?? null;
                        $runId = $payload['run_id'] ?? null;
                        $authProtocol = $payload['protocol_ref'] ?? null;
                        $scope = $payload['scope'] ?? null;
                        $validFrom = $payload['valid_from'] ?? null;
                        $validUntil = $payload['valid_until'] ?? null;
                        if ($frozenProtocol === null || !$this->nonEmptyString($authorizationId)
                            || isset($authorizations[$authorizationId])
                            || !in_array($decision, ['APPROVED', 'DENIED'], true)
                            || !$this->nonEmptyString($runId)
                            || !$this->sameVersionedRef($authProtocol, $protocolRef)
                            || !$this->nonEmptyString($scope)
                            || !$this->validTimestamp($validFrom)
                            || ($validUntil !== null && !$this->validTimestamp($validUntil))
                            || ($validUntil !== null && $this->timestampLessThan($validUntil, $validFrom))) {
                            $valid = false;
                            $code = 'AUTHORIZATION_RECORD_INVALID';
                            $message = 'Authorization requires frozen protocol, unique ID, decision, scoped run, matching protocol version and valid time window.';
                        } else {
                            $authorizations[$authorizationId] = [
                                'decision' => $decision, 'run_id' => $runId,
                                'protocol_ref' => $authProtocol, 'valid_from' => $validFrom,
                                'valid_until' => $validUntil, 'event_id' => $eventId,
                            ];
                        }
                        break;

                    case 'RUN_STARTED':
                        $runId = $payload['run_id'] ?? null;
                        $authorizationId = $payload['authorization_id'] ?? null;
                        $authorization = is_string($authorizationId) ? ($authorizations[$authorizationId] ?? null) : null;
                        if ($frozenProtocol === null || !$this->nonEmptyString($runId) || isset($runs[$runId])
                            || !is_array($authorization) || $authorization['decision'] !== 'APPROVED'
                            || $authorization['run_id'] !== $runId
                            || !$this->sameVersionedRef($authorization['protocol_ref'], $protocolRef)
                            || $this->timestampLessThan($occurredAt, $authorization['valid_from'])
                            || ($authorization['valid_until'] !== null && $this->timestampLessThan($authorization['valid_until'], $occurredAt))) {
                            $valid = false;
                            $code = 'RUN_START_PREREQUISITE_FAILED';
                            $message = 'Run requires a frozen protocol and a prior APPROVED, matching, currently valid authorization for this run_id.';
                            if (is_array($authorization)) {
                                $related[] = $authorization['event_id'];
                            }
                        } else {
                            $runs[$runId] = [
                                'status' => 'RUNNING', 'start_event_id' => $eventId,
                                'authorization_id' => $authorizationId,
                                'event_ids' => [$eventId], 'artifact_ids' => [],
                                'deviation_pending' => false, 'deviation_ids' => [], 'deviation_statuses' => [],
                                'invalidated_by_deviation' => false, 'analysis_event_id' => null,
                                'result_event_id' => null,
                            ];
                        }
                        break;

                    case 'ACTION_RECORDED':
                    case 'DEVIATION_RECORDED':
                    case 'OBSERVATION_CAPTURED':
                    case 'MEASUREMENT_CAPTURED':
                    case 'RAW_ARTIFACT_REGISTERED':
                        $runId = $payload['run_id'] ?? null;
                        if (!$this->nonEmptyString($runId) || !isset($runs[$runId]) || $runs[$runId]['status'] !== 'RUNNING') {
                            $valid = false;
                            $code = 'ACQUISITION_OUTSIDE_ACTIVE_RUN';
                            $message = 'Acquisition and deviation events require an active run with matching run_id.';
                        } else {
                            $newArtifactRecords = [];
                            if ($eventType === 'RAW_ARTIFACT_REGISTERED') {
                                $refs = $this->objectListToArrays($event->artifact_refs ?? null);
                                if ($refs === []) {
                                    $valid = false;
                                    $code = 'RAW_ARTIFACT_REFERENCE_MISSING';
                                    $message = 'RAW_ARTIFACT_REGISTERED requires at least one artifact reference.';
                                } else {
                                    foreach ($refs as $ref) {
                                        $artifactId = $ref['artifact_id'] ?? null;
                                        if (!$this->nonEmptyString($artifactId) || isset($artifacts[$artifactId]) || isset($newArtifactRecords[$artifactId])) {
                                            $valid = false;
                                            $code = 'ARTIFACT_ID_INVALID_OR_DUPLICATE';
                                            $message = 'Artifact IDs must be non-empty and unique in the experiment.';
                                            break;
                                        }
                                        $newArtifactRecords[$artifactId] = ['run_id' => $runId, 'event_id' => $eventId, 'role' => $ref['role'] ?? null];
                                    }
                                }
                            }
                            if ($valid) {
                                $runs[$runId]['event_ids'][] = $eventId;
                                if ($eventType === 'DEVIATION_RECORDED') {
                                    $runs[$runId]['deviation_pending'] = true;
                                    $runs[$runId]['deviation_ids'][] = $eventId;
                                    $runs[$runId]['deviation_statuses'][$eventId] = 'PENDING';
                                }
                                foreach ($newArtifactRecords as $artifactId => $record) {
                                    $artifacts[$artifactId] = $record;
                                    $runs[$runId]['artifact_ids'][] = $artifactId;
                                }
                            }
                        }
                        break;

                    case 'DEVIATION_ASSESSMENT_RECORDED':
                        $runId = $payload['run_id'] ?? null;
                        $deviationEventId = $payload['deviation_event_id'] ?? null;
                        $assessmentStatus = $payload['assessment_status'] ?? null;
                        $allowedAssessments = ['ASSESSED_NO_MATERIAL_IMPACT', 'ASSESSED_WITH_LIMITATION', 'INVALIDATES_RUN', 'UNRESOLVED'];
                        if (!$this->nonEmptyString($runId) || !isset($runs[$runId]) || $runs[$runId]['status'] !== 'RUNNING'
                            || !is_string($deviationEventId) || !in_array($deviationEventId, $runs[$runId]['deviation_ids'], true)
                            || isset($runs[$runId]['deviation_statuses'][$deviationEventId]) && !in_array($runs[$runId]['deviation_statuses'][$deviationEventId], ['PENDING', 'UNRESOLVED'], true)
                            || !in_array($assessmentStatus, $allowedAssessments, true)
                            || !$this->nonEmptyString($payload['rationale'] ?? null)
                            || !$this->nonEmptyString($payload['reviewer_id'] ?? null)) {
                            $valid = false;
                            $code = 'DEVIATION_ASSESSMENT_INVALID';
                            $message = 'Deviation assessment must reference one pending deviation in the same active run and include a supported status, rationale and reviewer.';
                        } else {
                            $runs[$runId]['deviation_statuses'][$deviationEventId] = $assessmentStatus;
                            $runs[$runId]['invalidated_by_deviation'] = $runs[$runId]['invalidated_by_deviation'] || $assessmentStatus === 'INVALIDATES_RUN';
                            $runs[$runId]['deviation_pending'] = in_array('PENDING', $runs[$runId]['deviation_statuses'], true)
                                || in_array('UNRESOLVED', $runs[$runId]['deviation_statuses'], true);
                            $runs[$runId]['event_ids'][] = $eventId;
                            $related[] = $deviationEventId;
                        }
                        break;

                    case 'RUN_COMPLETED':
                    case 'RUN_ABORTED':
                        $runId = $payload['run_id'] ?? null;
                        if (!$this->nonEmptyString($runId) || !isset($runs[$runId]) || $runs[$runId]['status'] !== 'RUNNING') {
                            $valid = false;
                            $code = 'RUN_TERMINAL_TRANSITION_INVALID';
                            $message = 'A run can be terminated exactly once and only from RUNNING.';
                        } elseif ($eventType === 'RUN_COMPLETED' && $runs[$runId]['deviation_pending']) {
                            $valid = false;
                            $code = 'RUN_COMPLETION_BLOCKED_BY_UNASSESSED_DEVIATION';
                            $message = 'A run cannot be marked completed while any deviation remains pending or unresolved.';
                        } elseif ($eventType === 'RUN_COMPLETED' && $runs[$runId]['invalidated_by_deviation']) {
                            $valid = false;
                            $code = 'RUN_COMPLETION_BLOCKED_BY_INVALIDATING_DEVIATION';
                            $message = 'A run invalidated by a deviation cannot be marked completed; it must be aborted or reviewed under a separate procedure.';
                        } elseif ($eventType === 'RUN_ABORTED' && !$this->nonEmptyString($payload['abort_reason'] ?? null)) {
                            $valid = false;
                            $code = 'ABORT_REASON_MISSING';
                            $message = 'RUN_ABORTED requires a non-empty abort_reason.';
                        } else {
                            $runs[$runId]['status'] = $eventType === 'RUN_COMPLETED' ? 'COMPLETED' : 'ABORTED';
                            $runs[$runId]['terminal_event_id'] = $eventId;
                            $runs[$runId]['event_ids'][] = $eventId;
                        }
                        break;

                    case 'ANALYSIS_EXECUTED':
                        $runId = $payload['run_id'] ?? null;
                        $analysisId = $payload['analysis_id'] ?? null;
                        $analysisVersion = $payload['analysis_version'] ?? null;
                        $inputIds = $payload['input_artifact_ids'] ?? null;
                        if (!$this->nonEmptyString($runId) || !isset($runs[$runId]) || $runs[$runId]['status'] !== 'COMPLETED'
                            || !$this->nonEmptyString($analysisId) || !$this->nonEmptyString($analysisVersion)
                            || !$this->validUniqueStringList($inputIds, true)) {
                            $valid = false;
                            $code = 'ANALYSIS_PREREQUISITE_INVALID';
                            $message = 'Analysis requires a completed run, analysis identity/version and a non-empty unique input artifact list.';
                        } else {
                            foreach ($inputIds as $artifactId) {
                                if (!is_string($artifactId) || !isset($artifacts[$artifactId]) || $artifacts[$artifactId]['run_id'] !== $runId) {
                                    $valid = false;
                                    $code = 'ANALYSIS_ARTIFACT_SCOPE_INVALID';
                                    $message = 'Every analysis input artifact must belong to the same run.';
                                    break;
                                }
                            }
                            if ($valid && $runs[$runId]['analysis_event_id'] !== null) {
                                $valid = false;
                                $code = 'DUPLICATE_RUN_ANALYSIS';
                                $message = 'L1 permits one primary analysis event per run.';
                            }
                            if ($valid) {
                                $analyses[$eventId] = ['run_id' => $runId, 'analysis_id' => $analysisId, 'input_artifact_ids' => $inputIds];
                                $runs[$runId]['analysis_event_id'] = $eventId;
                            }
                        }
                        break;

                    case 'RESULT_CLASSIFIED':
                        $runId = $payload['run_id'] ?? null;
                        $analysisEventId = $payload['analysis_event_id'] ?? null;
                        $classification = $payload['classification'] ?? null;
                        if (!$this->nonEmptyString($runId) || !isset($runs[$runId]) || !is_string($analysisEventId)
                            || !isset($analyses[$analysisEventId]) || $analyses[$analysisEventId]['run_id'] !== $runId
                            || !in_array($classification, self::CLASSIFICATIONS, true)
                            || !$this->nonEmptyString($payload['uncertainty'] ?? null)
                            || !$this->validStringList($payload['limitations'] ?? null, true)
                            || $runs[$runId]['result_event_id'] !== null) {
                            $valid = false;
                            $code = 'RESULT_CLASSIFICATION_INVALID';
                            $message = 'Result requires one prior analysis for the same run, a supported classification, uncertainty and limitations array.';
                        } else {
                            $results[$eventId] = ['run_id' => $runId, 'classification' => $classification];
                            $runs[$runId]['result_event_id'] = $eventId;
                        }
                        break;

                    case 'HYPOTHESIS_REVIEW_REQUESTED':
                        $requestId = $payload['review_request_id'] ?? null;
                        $resultIds = $payload['result_event_ids'] ?? null;
                        if (!$this->nonEmptyString($requestId) || isset($reviewRequests[$requestId])
                            || !$this->sameVersionedRef($payload['hypothesis_ref'] ?? null, $hypothesisRef)
                            || !$this->validUniqueStringList($resultIds, true)) {
                            $valid = false;
                            $code = 'REVIEW_REQUEST_INVALID';
                            $message = 'Review request requires a unique ID, matching hypothesis version and non-empty result references.';
                        } else {
                            foreach ($resultIds as $resultId) {
                                if (!is_string($resultId) || !isset($results[$resultId])) {
                                    $valid = false;
                                    $code = 'REVIEW_RESULT_REFERENCE_INVALID';
                                    $message = 'Every review result reference must identify a prior classified result.';
                                    break;
                                }
                            }
                            if ($valid) {
                                $reviewRequests[$requestId] = ['event_id' => $eventId, 'result_event_ids' => $resultIds];
                            }
                        }
                        break;

                    case 'REVIEW_DECISION_RECORDED':
                        $requestId = $payload['review_request_id'] ?? null;
                        if (!$this->nonEmptyString($requestId) || !isset($reviewRequests[$requestId])
                            || isset($closedReviews[$requestId])
                            || !in_array($payload['decision'] ?? null, self::REVIEW_DECISIONS, true)
                            || !$this->nonEmptyString($payload['rationale'] ?? null)
                            || !$this->nonEmptyString($payload['reviewer_id'] ?? null)) {
                            $valid = false;
                            $code = 'REVIEW_DECISION_INVALID';
                            $message = 'Review decision requires one open request, supported decision, rationale and reviewer.';
                        } else {
                            $closedReviews[$requestId] = $eventId;
                        }
                        break;

                    case 'DEPENDENCY_RECHECK_REQUESTED':
                        $requestId = $payload['review_request_id'] ?? null;
                        if (!$this->nonEmptyString($requestId) || !isset($closedReviews[$requestId])
                            || !$this->sameVersionedRef($payload['root_hypothesis_ref'] ?? null, $hypothesisRef)
                            || !$this->nonEmptyString($payload['reason'] ?? null)) {
                            $valid = false;
                            $code = 'DEPENDENCY_RECHECK_PREREQUISITE_FAILED';
                            $message = 'Dependency recheck requires a closed review and the matching root hypothesis reference.';
                        }
                        break;

                    case 'CORRECTION_APPENDED':
                        $targetId = $payload['corrects_event_id'] ?? null;
                        $fields = $payload['corrected_fields'] ?? null;
                        if (!$this->nonEmptyString($targetId) || !isset($seenEvents[$targetId])
                            || !$this->validUniqueStringList($fields, true)
                            || !$this->nonEmptyString($payload['correction_reason'] ?? null)) {
                            $valid = false;
                            $code = 'CORRECTION_REFERENCE_INVALID';
                            $message = 'Correction must reference an earlier event and declare corrected fields and reason.';
                        } else {
                            $corrections[$eventId] = $targetId;
                            $related[] = $targetId;
                        }
                        break;

                    case 'HYPOTHESIS_VERSION_SUPERSEDED':
                    case 'REPLICATION_LINKED':
                    case 'DATA_WITHDRAWAL_RECORDED':
                        // Recognized by L1; detailed payload semantics belong to later specialized components.
                        break;
                }
            }

            if (!$valid) {
                $violations[] = $this->violation($code, $sequence, $eventId, $eventType, $message, $related);
            }
            $seenEvents[$eventId] = $sequence;
        }

        if ($events[0] ?? null) {
            $first = $events[0];
            if (is_object($first) && ($first->event_type ?? null) !== 'EXPERIMENT_REGISTERED') {
                // Already reported above; retain a defensive check for malformed first entries.
            }
        }

        $activeRunIds = [];
        $completedRunIds = [];
        $abortedRunIds = [];
        $pendingDeviationRunIds = [];
        foreach ($runs as $runId => $run) {
            if ($run['status'] === 'RUNNING') {
                $activeRunIds[] = $runId;
            } elseif ($run['status'] === 'COMPLETED') {
                $completedRunIds[] = $runId;
            } elseif ($run['status'] === 'ABORTED') {
                $abortedRunIds[] = $runId;
            }
            if ($run['deviation_pending']) {
                $pendingDeviationRunIds[] = $runId;
            }
        }

        $openReviewIds = array_values(array_diff(array_keys($reviewRequests), array_keys($closedReviews)));
        $approvedCount = count(array_filter($authorizations, static fn(array $a): bool => $a['decision'] === 'APPROVED'));
        $state = $this->deriveState(
            $violations, $frozenProtocol !== null, $runs, $openReviewIds,
            $approvedCount, count($completedRunIds), count($abortedRunIds), count($closedReviews)
        );

        return [
            'status' => $violations === [] ? 'AL183_STATE_VALID' : 'AL183_SEQUENCE_INVALID',
            'version' => self::VERSION,
            'experiment_id' => $experimentId,
            'state' => $state,
            'protocol_frozen' => $frozenProtocol !== null,
            'approved_authorization_count' => $approvedCount,
            'run_states' => array_map(static fn(array $run): string => $run['status'], $runs),
            'active_run_ids' => $activeRunIds,
            'completed_run_ids' => $completedRunIds,
            'aborted_run_ids' => $abortedRunIds,
            'analysis_count' => count($analyses),
            'result_count' => count($results),
            'open_review_request_ids' => $openReviewIds,
            'closed_review_request_ids' => array_keys($closedReviews),
            'pending_deviation_run_ids' => $pendingDeviationRunIds,
            'invalidated_run_ids' => array_values(array_keys(array_filter($runs, static fn(array $run): bool => $run['invalidated_by_deviation']))),
            'corrections' => $corrections,
            'violations' => $violations,
            'warnings' => $warnings,
            'source_event_count' => count($events),
            'source_last_sequence' => $lastSequence,
            'source_head_hash' => $sourceHeadHash === null ? null : strtolower($sourceHeadHash),
            'authorization_granted' => false,
            'experiment_executed' => false,
            'hypothesis_promoted' => false,
        ];
    }

    private function deriveState(array $violations, bool $protocolFrozen, array $runs, array $openReviews, int $approved, int $completed, int $aborted, int $closedReviewCount): string
    {
        if ($violations !== []) {
            return 'INVALID_SEQUENCE';
        }
        if ($openReviews !== []) {
            return 'REVIEW_PENDING';
        }
        foreach ($runs as $run) {
            if ($run['status'] === 'RUNNING') {
                return ($completed + $aborted) > 0 ? 'PARTIALLY_COMPLETED' : 'IN_PROGRESS';
            }
        }
        if ($completed > 0) {
            return $closedReviewCount > 0 ? 'REVIEWED' : 'COMPLETED';
        }
        if ($aborted > 0) {
            return 'ABORTED_ONLY';
        }
        if ($approved > 0) {
            return 'APPROVAL_EVIDENCE_RECORDED';
        }
        if ($protocolFrozen) {
            return 'PROTOCOL_FROZEN';
        }
        return 'REGISTERED';
    }

    private function emptyFailure(string $code): array
    {
        return [
            'status' => 'AL183_SEQUENCE_INVALID',
            'version' => self::VERSION,
            'experiment_id' => null,
            'state' => 'INVALID_SEQUENCE',
            'protocol_frozen' => false,
            'approved_authorization_count' => 0,
            'run_states' => [],
            'active_run_ids' => [],
            'completed_run_ids' => [],
            'aborted_run_ids' => [],
            'analysis_count' => 0,
            'result_count' => 0,
            'open_review_request_ids' => [],
            'closed_review_request_ids' => [],
            'pending_deviation_run_ids' => [],
            'invalidated_run_ids' => [],
            'corrections' => [],
            'violations' => [$this->violation($code, 0, null, null, 'No events were supplied.')],
            'warnings' => [],
            'source_event_count' => 0,
            'source_last_sequence' => 0,
            'source_head_hash' => null,
            'authorization_granted' => false,
            'experiment_executed' => false,
            'hypothesis_promoted' => false,
        ];
    }

    private function violation(string $code, int $sequence, ?string $eventId, ?string $eventType, string $message, array $related = []): array
    {
        return [
            'code' => $code, 'sequence' => $sequence, 'event_id' => $eventId,
            'event_type' => $eventType, 'message' => $message,
            'related_event_ids' => array_values($related),
        ];
    }

    private function objectToArray(mixed $value): ?array
    {
        if (is_array($value)) {
            return $value;
        }
        if (!is_object($value)) {
            return null;
        }
        return json_decode(json_encode($value, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
    }

    private function objectListToArrays(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }
        $items = [];
        foreach ($value as $item) {
            $converted = $this->objectToArray($item);
            if ($converted !== null) {
                $items[] = $converted;
            }
        }
        return $items;
    }

    private function validVersionedRef(mixed $value): bool
    {
        $ref = $this->objectToArray($value);
        return is_array($ref) && $this->nonEmptyString($ref['id'] ?? null)
            && (is_string($ref['version'] ?? null) || is_int($ref['version'] ?? null))
            && trim((string) $ref['version']) !== '';
    }

    private function sameVersionedRef(mixed $left, mixed $right): bool
    {
        $a = $this->objectToArray($left);
        $b = $this->objectToArray($right);
        return is_array($a) && is_array($b)
            && ($a['id'] ?? null) === ($b['id'] ?? null)
            && (string) ($a['version'] ?? '') === (string) ($b['version'] ?? '');
    }

    private function nonEmptyString(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '' && $value === trim($value);
    }

    private function validUniqueStringList(mixed $value, bool $mustBeNonEmpty): bool
    {
        if (!is_array($value) || !array_is_list($value) || ($mustBeNonEmpty && $value === [])) {
            return false;
        }
        $seen = [];
        foreach ($value as $item) {
            if (!$this->nonEmptyString($item) || isset($seen[$item])) {
                return false;
            }
            $seen[$item] = true;
        }
        return true;
    }

    private function validStringList(mixed $value, bool $allowEmpty): bool
    {
        if (!is_array($value) || !array_is_list($value) || (!$allowEmpty && $value === [])) {
            return false;
        }
        foreach ($value as $item) {
            if (!$this->nonEmptyString($item)) {
                return false;
            }
        }
        return true;
    }

    private function validTimestamp(mixed $value): bool
    {
        if (!is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $value) !== 1) {
            return false;
        }
        try {
            new DateTimeImmutable($value);
            return true;
        } catch (Throwable) {
            return false;
        }
    }

    private function timestampLessThan(string $left, string $right): bool
    {
        try {
            return (new DateTimeImmutable($left)) < (new DateTimeImmutable($right));
        } catch (Throwable) {
            return false;
        }
    }
}
