<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;

/**
 * Deterministic, read-only reconciliation of one atomic Memory Core write.
 *
 * The caller supplies one consistent database snapshot. This class never
 * opens a connection, performs writes, retries, repairs, authorizes release,
 * or invokes an external adapter.
 */
final class RecoveryReceiptReconciler
{
    private const STATUSES = [
        'COMMIT_CONFIRMED',
        'COMMIT_NOT_OBSERVED',
        'COMMIT_PARTIAL_OR_CORRUPT',
        'COMMIT_UNKNOWN',
    ];

    /**
     * Snapshot schema:
     * {
     *   snapshot_id, database_identity, consistent,
     *   expected_receipt:{record_id,version_no,content_hash},
     *   receipt:null|{record_id,version_no,content_hash,content},
     *   participants:[{record_id,before_version,after_version,current_version,
     *                  exact_version:null|{version_no,content_hash,content}}],
     *   expected_events:[{event_type,entity_type,entity_id,actor_id,reason,payload}],
     *   observed_events:[{event_id,event_type,entity_type,entity_id,actor_id,
     *                     reason,payload,payload_hash}]
     * }
     *
     * Every event descriptor is matched by its complete immutable identity
     * and canonical payload hash. Event IDs are checked for uniqueness but
     * are not predicted: the repository generates them during the write.
     *
     * @return array{status:string,snapshot_id:?string,database_identity:?string,receipt_state:string,
     *   participant_state:string,event_state:string,reasons:list<string>,
     *   verified_participants:list<array{record_id:string,version_no:int,content_hash:string,current_version:int,head_advanced_after_commit:bool}>,
     *   verified_event_count:int,automatic_replay:string,release_authority:string}
     */
    public static function reconcile(array $snapshot): array
    {
        $result = self::baseResult(
            is_string($snapshot['snapshot_id'] ?? null) ? $snapshot['snapshot_id'] : null
        );

        try {
            self::requireExactKeys($snapshot, [
                'snapshot_id', 'database_identity', 'consistent',
                'expected_receipt', 'receipt', 'participants',
                'expected_events', 'observed_events',
            ], 'SNAPSHOT_SCHEMA_INVALID');

            self::requireText($snapshot['snapshot_id'], 'SNAPSHOT_ID_INVALID');
            self::requireText($snapshot['database_identity'], 'DATABASE_IDENTITY_INVALID');
            $result['database_identity'] = $snapshot['database_identity'];
            if ($snapshot['consistent'] !== true) {
                return self::unknown($result, 'DATABASE_SNAPSHOT_NOT_PROVEN_CONSISTENT');
            }

            $expectedReceipt = $snapshot['expected_receipt'];
            self::requireExactKeys($expectedReceipt, ['record_id', 'version_no', 'content_hash'], 'EXPECTED_RECEIPT_SCHEMA_INVALID');
            self::requireText($expectedReceipt['record_id'], 'EXPECTED_RECEIPT_ID_INVALID');
            self::requirePositiveInt($expectedReceipt['version_no'], 'EXPECTED_RECEIPT_VERSION_INVALID');
            self::requireHash($expectedReceipt['content_hash'], 'EXPECTED_RECEIPT_HASH_INVALID');

            if (!is_array($snapshot['participants']) || $snapshot['participants'] === []) {
                return self::unknown($result, 'PARTICIPANT_MANIFEST_MISSING');
            }
            if (!is_array($snapshot['expected_events']) || $snapshot['expected_events'] === []) {
                return self::unknown($result, 'EXPECTED_EVENT_MANIFEST_MISSING');
            }
            if (!is_array($snapshot['observed_events'])) {
                return self::unknown($result, 'OBSERVED_EVENT_SET_INVALID');
            }

            $participantIds = [];
            $participantsAtBefore = true;
            $participantsAtAfter = true;
            $hasLaterParticipantHead = false;
            $verifiedParticipants = [];

            foreach ($snapshot['participants'] as $participant) {
                if (!is_array($participant)) {
                    return self::unknown($result, 'PARTICIPANT_ENTRY_INVALID');
                }
                self::requireExactKeys($participant, [
                    'record_id', 'before_version', 'after_version', 'current_version', 'exact_version',
                ], 'PARTICIPANT_SCHEMA_INVALID');
                self::requireText($participant['record_id'], 'PARTICIPANT_ID_INVALID');
                self::requirePositiveInt($participant['before_version'], 'PARTICIPANT_BEFORE_VERSION_INVALID');
                self::requirePositiveInt($participant['after_version'], 'PARTICIPANT_AFTER_VERSION_INVALID');
                self::requirePositiveInt($participant['current_version'], 'PARTICIPANT_CURRENT_VERSION_INVALID');

                $id = $participant['record_id'];
                if (isset($participantIds[$id])) {
                    return self::corrupt($result, 'PARTICIPANT_ID_DUPLICATED');
                }
                $participantIds[$id] = true;
                if ($participant['after_version'] !== $participant['before_version'] + 1) {
                    return self::unknown($result, 'PARTICIPANT_VERSION_TRANSITION_INVALID');
                }

                $exact = $participant['exact_version'];
                if ($exact === null) {
                    $participantsAtAfter = false;
                    if ($participant['current_version'] !== $participant['before_version']) {
                        $participantsAtBefore = false;
                    }
                    continue;
                }
                if (!is_array($exact)) {
                    return self::unknown($result, 'PARTICIPANT_EXACT_VERSION_INVALID');
                }
                self::requireExactKeys($exact, ['version_no', 'content_hash', 'content'], 'PARTICIPANT_EXACT_VERSION_SCHEMA_INVALID');
                self::requirePositiveInt($exact['version_no'], 'PARTICIPANT_EXACT_VERSION_NUMBER_INVALID');
                self::requireHash($exact['content_hash'], 'PARTICIPANT_EXACT_VERSION_HASH_INVALID');
                if (!is_array($exact['content'])) {
                    return self::unknown($result, 'PARTICIPANT_EXACT_VERSION_CONTENT_INVALID');
                }
                if ($exact['version_no'] !== $participant['after_version']) {
                    $participantsAtAfter = false;
                    $participantsAtBefore = false;
                    continue;
                }
                $calculated = self::hashPayload($exact['content']);
                if (!hash_equals($exact['content_hash'], $calculated)) {
                    return self::corrupt($result, 'PARTICIPANT_CONTENT_HASH_MISMATCH:' . $id);
                }
                if ($participant['current_version'] < $participant['after_version']) {
                    return self::corrupt($result, 'PARTICIPANT_CURRENT_VERSION_BEHIND_EXACT_REVISION:' . $id);
                }
                if ($participant['current_version'] > $participant['after_version']) {
                    $hasLaterParticipantHead = true;
                }
                $participantsAtBefore = false;
                $verifiedParticipants[] = [
                    'record_id' => $id,
                    'version_no' => $exact['version_no'],
                    'content_hash' => $exact['content_hash'],
                    'current_version' => $participant['current_version'],
                    'head_advanced_after_commit' => $participant['current_version'] > $participant['after_version'],
                ];
            }

            $eventResult = self::verifyEvents($snapshot['expected_events'], $snapshot['observed_events']);
            if ($eventResult['status'] === 'CORRUPT') {
                return self::corrupt($result, $eventResult['reason']);
            }
            if ($eventResult['status'] === 'INVALID') {
                return self::unknown($result, $eventResult['reason']);
            }
            $result['verified_event_count'] = $eventResult['matched'];
            $allEventsMatched = $eventResult['matched'] === count($snapshot['expected_events']);
            $noEventsObserved = $snapshot['observed_events'] === [];

            $receipt = $snapshot['receipt'];
            if ($receipt === null) {
                $result['receipt_state'] = 'ABSENT';
                if ($participantsAtBefore && $noEventsObserved) {
                    $result['status'] = 'COMMIT_NOT_OBSERVED';
                    $result['participant_state'] = 'ALL_AT_PRE_TRANSACTION_VERSION';
                    $result['event_state'] = 'NO_EXPECTED_EVENTS_OBSERVED';
                    $result['reasons'][] = 'RECEIPT_ABSENT_AND_ALL_EXPECTED_LOCAL_EFFECTS_ABSENT_IN_CONSISTENT_SNAPSHOT';
                    return self::seal($result);
                }
                return self::corrupt($result, 'RECEIPT_ABSENT_BUT_TRANSACTION_EFFECTS_OBSERVED');
            }

            if (!is_array($receipt)) {
                return self::corrupt($result, 'RECEIPT_SNAPSHOT_INVALID');
            }
            self::requireExactKeys($receipt, ['record_id', 'version_no', 'content_hash', 'content'], 'RECEIPT_SCHEMA_INVALID');
            self::requireText($receipt['record_id'], 'RECEIPT_ID_INVALID');
            self::requirePositiveInt($receipt['version_no'], 'RECEIPT_VERSION_INVALID');
            self::requireHash($receipt['content_hash'], 'RECEIPT_HASH_INVALID');
            if (!is_array($receipt['content'])) {
                return self::corrupt($result, 'RECEIPT_CONTENT_INVALID');
            }
            if ($receipt['record_id'] !== $expectedReceipt['record_id']
                || $receipt['version_no'] !== $expectedReceipt['version_no']) {
                return self::corrupt($result, 'RECEIPT_IDENTITY_MISMATCH');
            }
            if (!hash_equals($expectedReceipt['content_hash'], $receipt['content_hash'])) {
                return self::corrupt($result, 'RECEIPT_EXPECTED_HASH_MISMATCH');
            }
            if (!hash_equals($receipt['content_hash'], self::hashPayload($receipt['content']))) {
                return self::corrupt($result, 'RECEIPT_CONTENT_HASH_MISMATCH');
            }
            $result['receipt_state'] = 'EXACT_IDENTITY_AND_HASH_VERIFIED';

            if (!$participantsAtAfter || count($verifiedParticipants) !== count($snapshot['participants'])) {
                return self::corrupt($result, 'RECEIPT_PRESENT_BUT_PARTICIPANT_SET_INCOMPLETE');
            }
            $result['participant_state'] = $hasLaterParticipantHead
                ? 'ALL_EXACT_REVISIONS_HASH_VERIFIED_WITH_LATER_HEAD_ADVANCEMENT'
                : 'ALL_EXACT_REVISIONS_HASH_VERIFIED';

            if (!$allEventsMatched) {
                return self::corrupt($result, 'RECEIPT_PRESENT_BUT_EXPECTED_EVENT_SET_INCOMPLETE_OR_AMBIGUOUS');
            }
            $result['event_state'] = 'ALL_EXPECTED_EVENTS_HASH_VERIFIED';
            $result['verified_participants'] = $verifiedParticipants;
            $result['status'] = 'COMMIT_CONFIRMED';
            $result['reasons'][] = $hasLaterParticipantHead
                ? 'ORIGINAL_COMMIT_EXACT_REVISIONS_VERIFIED; CURRENT_HEADS_INCLUDE_LATER_REVISIONS'
                : 'RECEIPT_PARTICIPANTS_AND_EVENT_MANIFEST_MATCH_IN_CONSISTENT_SNAPSHOT';
            return self::seal($result);
        } catch (InvalidArgumentException $error) {
            return self::unknown($result, $error->getMessage());
        } catch (\Throwable) {
            return self::unknown($result, 'UNEXPECTED_RECONCILIATION_INPUT_FAILURE');
        }
    }

    /** @return array{status:string,matched:int,candidate_count?:int,reason:string} */
    private static function verifyEvents(array $expected, array $observed): array
    {
        $seenIds = [];
        foreach ($observed as $event) {
            if (!is_array($event)) {
                return ['status' => 'INVALID', 'matched' => 0, 'reason' => 'OBSERVED_EVENT_ENTRY_INVALID'];
            }
            self::requireExactKeys($event, [
                'event_id', 'event_type', 'entity_type', 'entity_id',
                'actor_id', 'reason', 'payload', 'payload_hash',
            ], 'OBSERVED_EVENT_SCHEMA_INVALID');
            foreach (['event_id', 'event_type', 'entity_type', 'entity_id', 'actor_id', 'reason'] as $field) {
                self::requireText($event[$field], 'OBSERVED_EVENT_' . strtoupper($field) . '_INVALID');
            }
            self::requireHash($event['payload_hash'], 'OBSERVED_EVENT_HASH_INVALID');
            if (!is_array($event['payload'])) {
                return ['status' => 'INVALID', 'matched' => 0, 'reason' => 'OBSERVED_EVENT_PAYLOAD_INVALID'];
            }
            if (isset($seenIds[$event['event_id']])) {
                return ['status' => 'CORRUPT', 'matched' => 0, 'candidate_count' => 0, 'reason' => 'OBSERVED_EVENT_ID_DUPLICATED'];
            }
            $seenIds[$event['event_id']] = true;
            if (!hash_equals($event['payload_hash'], self::hashPayload($event['payload']))) {
                return ['status' => 'CORRUPT', 'matched' => 0, 'candidate_count' => 0, 'reason' => 'OBSERVED_EVENT_PAYLOAD_HASH_MISMATCH'];
            }
        }

        $matched = 0;
        $candidateCount = 0;
        $used = [];
        foreach ($expected as $descriptor) {
            if (!is_array($descriptor)) {
                return ['status' => 'INVALID', 'matched' => $matched, 'candidate_count' => 0, 'reason' => 'EXPECTED_EVENT_ENTRY_INVALID'];
            }
            self::requireExactKeys($descriptor, [
                'event_type', 'entity_type', 'entity_id', 'actor_id', 'reason', 'payload',
            ], 'EXPECTED_EVENT_SCHEMA_INVALID');
            foreach (['event_type', 'entity_type', 'entity_id', 'actor_id', 'reason'] as $field) {
                self::requireText($descriptor[$field], 'EXPECTED_EVENT_' . strtoupper($field) . '_INVALID');
            }
            if (!is_array($descriptor['payload'])) {
                return ['status' => 'INVALID', 'matched' => $matched, 'reason' => 'EXPECTED_EVENT_PAYLOAD_INVALID'];
            }
            $expectedHash = self::hashPayload($descriptor['payload']);
            $matches = [];
            foreach ($observed as $index => $event) {
                if ($event['event_type'] === $descriptor['event_type']
                    && $event['entity_type'] === $descriptor['entity_type']
                    && $event['entity_id'] === $descriptor['entity_id']
                    && $event['actor_id'] === $descriptor['actor_id']
                    && $event['reason'] === $descriptor['reason']
                    && hash_equals($expectedHash, $event['payload_hash'])) {
                    $matches[] = $index;
                }
            }
            $candidateCount += count($matches);
            if (count($matches) !== 1 || isset($used[$matches[0] ?? -1])) {
                continue;
            }
            $used[$matches[0]] = true;
            $matched++;
        }

        return ['status' => 'OK', 'matched' => $matched, 'candidate_count' => $candidateCount, 'reason' => ''];
    }

    private static function hashPayload(array $payload): string
    {
        return hash('sha256', MemoryRepository::encodeCanonical($payload));
    }

    private static function requireExactKeys(array $value, array $expected, string $error): void
    {
        $actual = array_keys($value);
        sort($actual, SORT_STRING);
        sort($expected, SORT_STRING);
        if ($actual !== $expected) {
            throw new InvalidArgumentException($error);
        }
    }

    private static function requireText(mixed $value, string $error): void
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($error);
        }
    }

    private static function requirePositiveInt(mixed $value, string $error): void
    {
        if (!is_int($value) || $value < 1) {
            throw new InvalidArgumentException($error);
        }
    }

    private static function requireHash(mixed $value, string $error): void
    {
        if (!is_string($value) || preg_match('/\A[a-f0-9]{64}\z/', $value) !== 1) {
            throw new InvalidArgumentException($error);
        }
    }

    private static function baseResult(?string $snapshotId): array
    {
        return [
            'status' => 'COMMIT_UNKNOWN',
            'snapshot_id' => $snapshotId,
            'database_identity' => null,
            'receipt_state' => 'UNASSESSED',
            'participant_state' => 'UNASSESSED',
            'event_state' => 'UNASSESSED',
            'reasons' => [],
            'verified_participants' => [],
            'verified_event_count' => 0,
            'automatic_replay' => 'FORBIDDEN',
            'release_authority' => 'NONE',
        ];
    }

    private static function unknown(array $result, string $reason): array
    {
        $result['status'] = 'COMMIT_UNKNOWN';
        $result['reasons'][] = $reason;
        return self::seal($result);
    }

    private static function corrupt(array $result, string $reason): array
    {
        $result['status'] = 'COMMIT_PARTIAL_OR_CORRUPT';
        $result['reasons'][] = $reason;
        return self::seal($result);
    }

    private static function seal(array $result): array
    {
        if (!in_array($result['status'], self::STATUSES, true)) {
            $result['status'] = 'COMMIT_UNKNOWN';
        }
        $result['automatic_replay'] = 'FORBIDDEN';
        $result['release_authority'] = 'NONE';
        return $result;
    }
}
