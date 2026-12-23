<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Immutable, versioned intent contract for one Memory Core atomic operation.
 *
 * The contract hash proves byte-level integrity relative to this canonical
 * representation. It is not a digital signature and does not authenticate
 * the caller, approval ledger, origin record, or trusted time source.
 */
final class RecoveryReceiptManifestContract
{
    public const SCHEMA_ID = 'ITHINK_RECOVERY_RECEIPT_MANIFEST';
    public const SCHEMA_VERSION = '1.0.0';

    private const MAX_PARTICIPANTS = 1000;
    private const MAX_EVENTS = 1000;

    /**
     * Create a sealed contract from explicit claims.
     *
     * @param array<string,mixed> $claims
     * @return array<string,mixed>
     */
    public static function create(array $claims): array
    {
        self::requireExactKeys($claims, [
            'contract_id',
            'operation_id',
            'created_at',
            'origin',
            'human_approval',
            'expected_receipt',
            'participants',
            'expected_events',
        ], 'RECOVERY_MANIFEST_CLAIMS_SCHEMA_INVALID');

        $contract = [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'contract_id' => $claims['contract_id'],
            'operation_id' => $claims['operation_id'],
            'created_at' => $claims['created_at'],
            'origin' => $claims['origin'],
            'human_approval' => $claims['human_approval'],
            'expected_receipt' => $claims['expected_receipt'],
            'participants' => $claims['participants'],
            'expected_events' => $claims['expected_events'],
        ];

        self::validateBody($contract);
        $contract['contract_hash'] = self::hashBody($contract);
        return $contract;
    }

    /**
     * Validate the complete immutable envelope, including its canonical hash.
     *
     * @return array{valid:bool,contract_id:string,operation_id:string,contract_hash:string}
     */
    public static function validate(array $contract): array
    {
        self::requireExactKeys($contract, [
            'schema_id',
            'schema_version',
            'contract_id',
            'operation_id',
            'created_at',
            'origin',
            'human_approval',
            'expected_receipt',
            'participants',
            'expected_events',
            'contract_hash',
        ], 'RECOVERY_MANIFEST_ENVELOPE_SCHEMA_INVALID');

        self::validateBody($contract);
        self::requireHash($contract['contract_hash'], 'RECOVERY_MANIFEST_CONTRACT_HASH_INVALID');
        $calculated = self::hashBody($contract);
        if (!hash_equals($contract['contract_hash'], $calculated)) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_CONTRACT_HASH_MISMATCH');
        }

        return [
            'valid' => true,
            'contract_id' => $contract['contract_id'],
            'operation_id' => $contract['operation_id'],
            'contract_hash' => $contract['contract_hash'],
        ];
    }

    /**
     * Convert a validated contract into the strict input expected by
     * RecoveryReceiptSnapshotReader::read(). Expected content hashes remain
     * part of the sealed contract and are checked by verifyObservedEvidence().
     *
     * @return array<string,mixed>
     */
    public static function toReaderManifest(array $contract): array
    {
        self::validate($contract);
        $participants = [];
        foreach ($contract['participants'] as $participant) {
            $participants[] = [
                'record_id' => $participant['record_id'],
                'before_version' => $participant['before_version'],
                'after_version' => $participant['after_version'],
            ];
        }

        return [
            'expected_receipt' => $contract['expected_receipt'],
            'participants' => $participants,
            'expected_events' => $contract['expected_events'],
        ];
    }

    /**
     * Compare the exact historical after-revisions and event descriptors in
     * a snapshot with the hashes sealed in this contract. This is a separate
     * check from AL-272-94 reconciliation and must run before accepting its
     * result as contract-bound.
     *
     * @param array<string,mixed> $snapshot
     * @return array{valid:bool,contract_id:string,contract_hash:string,verified_participant_count:int,verified_event_count:int}
     */
    public static function verifyObservedEvidence(array $contract, array $snapshot): array
    {
        self::validate($contract);
        if (($snapshot['consistent'] ?? null) !== true
            || !is_string($snapshot['snapshot_id'] ?? null) || trim($snapshot['snapshot_id']) === ''
            || !is_string($snapshot['database_identity'] ?? null) || trim($snapshot['database_identity']) === '') {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_SNAPSHOT_IDENTITY_OR_CONSISTENCY_INVALID');
        }
        if (($snapshot['expected_receipt'] ?? null) !== $contract['expected_receipt']) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_SNAPSHOT_RECEIPT_DESCRIPTOR_MISMATCH');
        }
        if (!is_array($snapshot['participants'] ?? null)
            || count($snapshot['participants']) !== count($contract['participants'])) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_SNAPSHOT_PARTICIPANT_SET_MISMATCH');
        }
        if (!is_array($snapshot['expected_events'] ?? null)
            || MemoryRepository::encodeCanonical($snapshot['expected_events'])
                !== MemoryRepository::encodeCanonical($contract['expected_events'])) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_SNAPSHOT_EVENT_MANIFEST_MISMATCH');
        }

        $observedById = [];
        foreach ($snapshot['participants'] as $observed) {
            if (!is_array($observed) || !is_string($observed['record_id'] ?? null)) {
                throw new InvalidArgumentException('RECOVERY_MANIFEST_SNAPSHOT_PARTICIPANT_INVALID');
            }
            if (isset($observedById[$observed['record_id']])) {
                throw new InvalidArgumentException('RECOVERY_MANIFEST_SNAPSHOT_PARTICIPANT_DUPLICATED');
            }
            $observedById[$observed['record_id']] = $observed;
        }

        foreach ($contract['participants'] as $expected) {
            $observed = $observedById[$expected['record_id']] ?? null;
            if (!is_array($observed)
                || ($observed['before_version'] ?? null) !== $expected['before_version']
                || ($observed['after_version'] ?? null) !== $expected['after_version']) {
                throw new InvalidArgumentException('RECOVERY_MANIFEST_SNAPSHOT_PARTICIPANT_DESCRIPTOR_MISMATCH:' . $expected['record_id']);
            }
            $exact = $observed['exact_version'] ?? null;
            if (!is_array($exact)
                || ($exact['version_no'] ?? null) !== $expected['after_version']
                || !is_string($exact['content_hash'] ?? null)
                || !hash_equals($expected['expected_content_hash'], $exact['content_hash'])) {
                throw new InvalidArgumentException('RECOVERY_MANIFEST_EXPECTED_PARTICIPANT_HASH_MISMATCH:' . $expected['record_id']);
            }
            if (!is_array($exact['content'] ?? null)
                || !hash_equals(
                    $expected['expected_content_hash'],
                    hash('sha256', MemoryRepository::encodeCanonical($exact['content']))
                )) {
                throw new InvalidArgumentException('RECOVERY_MANIFEST_OBSERVED_PARTICIPANT_CONTENT_MISMATCH:' . $expected['record_id']);
            }
        }

        return [
            'valid' => true,
            'contract_id' => $contract['contract_id'],
            'contract_hash' => $contract['contract_hash'],
            'verified_participant_count' => count($contract['participants']),
            'verified_event_count' => count($contract['expected_events']),
        ];
    }

    /**
     * Receipt content must persist this exact binding. The receipt writer and
     * reconciler must compare it; merely calculating this structure does not
     * prove that a stored receipt contains it.
     *
     * @return array<string,mixed>
     */
    public static function receiptBinding(array $contract): array
    {
        self::validate($contract);
        return [
            'manifest_schema_id' => $contract['schema_id'],
            'manifest_schema_version' => $contract['schema_version'],
            'manifest_contract_id' => $contract['contract_id'],
            'manifest_contract_hash' => $contract['contract_hash'],
            'operation_id' => $contract['operation_id'],
            'origin_record_id' => $contract['origin']['record_id'],
            'origin_version_no' => $contract['origin']['version_no'],
            'origin_content_hash' => $contract['origin']['content_hash'],
            'human_approval_ledger_id' => $contract['human_approval']['ledger_id'],
            'human_approval_event_id' => $contract['human_approval']['event_id'],
            'human_approval_event_hash' => $contract['human_approval']['event_hash'],
            'human_approval_record_hash' => $contract['human_approval']['approval_record_hash'],
            'human_approval_decision_id' => $contract['human_approval']['decision_id'],
        ];
    }

    private static function validateBody(array $contract): void
    {
        if (($contract['schema_id'] ?? null) !== self::SCHEMA_ID
            || ($contract['schema_version'] ?? null) !== self::SCHEMA_VERSION) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_SCHEMA_VERSION_UNSUPPORTED');
        }
        self::requireHexId($contract['contract_id'] ?? null, 'RECOVERY_MANIFEST_CONTRACT_ID_INVALID');
        self::requireText($contract['operation_id'] ?? null, 'RECOVERY_MANIFEST_OPERATION_ID_INVALID');
        self::requireUtcTimestamp($contract['created_at'] ?? null, 'RECOVERY_MANIFEST_CREATED_AT_INVALID');

        $origin = $contract['origin'] ?? null;
        if (!is_array($origin)) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_ORIGIN_INVALID');
        }
        self::requireExactKeys($origin, ['record_id', 'version_no', 'content_hash'], 'RECOVERY_MANIFEST_ORIGIN_SCHEMA_INVALID');
        self::requireText($origin['record_id'], 'RECOVERY_MANIFEST_ORIGIN_ID_INVALID');
        self::requirePositiveInt($origin['version_no'], 'RECOVERY_MANIFEST_ORIGIN_VERSION_INVALID');
        self::requireHash($origin['content_hash'], 'RECOVERY_MANIFEST_ORIGIN_HASH_INVALID');

        $approval = $contract['human_approval'] ?? null;
        if (!is_array($approval)) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_HUMAN_APPROVAL_INVALID');
        }
        self::requireExactKeys($approval, [
            'ledger_id',
            'event_id',
            'event_hash',
            'decision_id',
            'decision',
            'approval_status',
            'subject_id',
            'approval_record_hash',
            'execution_authorized',
        ], 'RECOVERY_MANIFEST_HUMAN_APPROVAL_SCHEMA_INVALID');
        foreach (['ledger_id', 'event_id', 'subject_id'] as $field) {
            self::requireText($approval[$field], 'RECOVERY_MANIFEST_APPROVAL_' . strtoupper($field) . '_INVALID');
        }
        self::requireHexId($approval['decision_id'], 'RECOVERY_MANIFEST_APPROVAL_DECISION_ID_INVALID');
        self::requireHash($approval['event_hash'], 'RECOVERY_MANIFEST_APPROVAL_EVENT_HASH_INVALID');
        self::requireHash($approval['approval_record_hash'], 'RECOVERY_MANIFEST_APPROVAL_RECORD_HASH_INVALID');
        if ($approval['decision'] !== 'APPROVE'
            || $approval['approval_status'] !== 'APPROVED_REVOCATION_UNCHECKED'
            || $approval['execution_authorized'] !== false) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_HUMAN_APPROVAL_NOT_ACCEPTABLE');
        }

        $receipt = $contract['expected_receipt'] ?? null;
        if (!is_array($receipt)) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_RECEIPT_INVALID');
        }
        self::requireExactKeys($receipt, ['record_id', 'version_no', 'content_hash'], 'RECOVERY_MANIFEST_RECEIPT_SCHEMA_INVALID');
        self::requireText($receipt['record_id'], 'RECOVERY_MANIFEST_RECEIPT_ID_INVALID');
        self::requirePositiveInt($receipt['version_no'], 'RECOVERY_MANIFEST_RECEIPT_VERSION_INVALID');
        self::requireHash($receipt['content_hash'], 'RECOVERY_MANIFEST_RECEIPT_HASH_INVALID');

        $participants = $contract['participants'] ?? null;
        if (!is_array($participants) || $participants === [] || count($participants) > self::MAX_PARTICIPANTS) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_PARTICIPANTS_INVALID');
        }
        if ($receipt['record_id'] === $origin['record_id']) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_ORIGIN_RECEIPT_IDENTITY_OVERLAP');
        }
        $ids = [
            $receipt['record_id'] => 'receipt',
            $origin['record_id'] => 'origin',
        ];
        foreach ($participants as $participant) {
            if (!is_array($participant)) {
                throw new InvalidArgumentException('RECOVERY_MANIFEST_PARTICIPANT_INVALID');
            }
            self::requireExactKeys($participant, [
                'record_id', 'before_version', 'after_version', 'expected_content_hash',
            ], 'RECOVERY_MANIFEST_PARTICIPANT_SCHEMA_INVALID');
            self::requireText($participant['record_id'], 'RECOVERY_MANIFEST_PARTICIPANT_ID_INVALID');
            self::requirePositiveInt($participant['before_version'], 'RECOVERY_MANIFEST_PARTICIPANT_BEFORE_INVALID');
            self::requirePositiveInt($participant['after_version'], 'RECOVERY_MANIFEST_PARTICIPANT_AFTER_INVALID');
            self::requireHash($participant['expected_content_hash'], 'RECOVERY_MANIFEST_PARTICIPANT_HASH_INVALID');
            if ($participant['after_version'] !== $participant['before_version'] + 1) {
                throw new InvalidArgumentException('RECOVERY_MANIFEST_PARTICIPANT_TRANSITION_INVALID');
            }
            if (isset($ids[$participant['record_id']])) {
                throw new InvalidArgumentException('RECOVERY_MANIFEST_RECORD_IDENTITY_OVERLAP:' . $ids[$participant['record_id']]);
            }
            $ids[$participant['record_id']] = 'participant';
        }

        $events = $contract['expected_events'] ?? null;
        if (!is_array($events) || $events === [] || count($events) > self::MAX_EVENTS) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_EVENTS_INVALID');
        }
        $eventIdentities = [];
        foreach ($events as $event) {
            if (!is_array($event)) {
                throw new InvalidArgumentException('RECOVERY_MANIFEST_EVENT_INVALID');
            }
            self::requireExactKeys($event, [
                'event_type', 'entity_type', 'entity_id', 'actor_id', 'reason', 'payload',
            ], 'RECOVERY_MANIFEST_EVENT_SCHEMA_INVALID');
            foreach (['event_type', 'entity_type', 'entity_id', 'actor_id', 'reason'] as $field) {
                self::requireText($event[$field], 'RECOVERY_MANIFEST_EVENT_' . strtoupper($field) . '_INVALID');
            }
            if (!is_array($event['payload'])) {
                throw new InvalidArgumentException('RECOVERY_MANIFEST_EVENT_PAYLOAD_INVALID');
            }
            $identity = hash('sha256', MemoryRepository::encodeCanonical([
                'event_type' => $event['event_type'],
                'entity_type' => $event['entity_type'],
                'entity_id' => $event['entity_id'],
                'actor_id' => $event['actor_id'],
                'reason' => $event['reason'],
                'payload' => $event['payload'],
            ]));
            if (isset($eventIdentities[$identity])) {
                throw new InvalidArgumentException('RECOVERY_MANIFEST_EVENT_IDENTITY_DUPLICATED');
            }
            $eventIdentities[$identity] = true;
        }
    }

    private static function hashBody(array $contract): string
    {
        unset($contract['contract_hash']);
        $canonical = MemoryRepository::encodeCanonical($contract);
        if (strlen($canonical) > 10485760) {
            throw new InvalidArgumentException('RECOVERY_MANIFEST_CANONICAL_SIZE_LIMIT_EXCEEDED');
        }
        return hash('sha256', $canonical);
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

    private static function requireHexId(mixed $value, string $error): void
    {
        if (!is_string($value) || preg_match('/\A[a-f0-9]{32}\z/', $value) !== 1) {
            throw new InvalidArgumentException($error);
        }
    }

    private static function requireUtcTimestamp(mixed $value, string $error): void
    {
        if (!is_string($value) || preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z\z/', $value) !== 1) {
            throw new InvalidArgumentException($error);
        }
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i:s\Z', $value);
        $errors = DateTimeImmutable::getLastErrors();
        if ($parsed === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $parsed->format('Y-m-d\TH:i:s\Z') !== $value) {
            throw new InvalidArgumentException($error);
        }
    }
}
