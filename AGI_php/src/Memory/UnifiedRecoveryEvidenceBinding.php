<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use PDO;
use RuntimeException;

/**
 * AL-273-00 — joins exact AL-182 registration, AL-272-99 Receipt commitment,
 * AL-272-95 one-snapshot reading, AL-272-96 evidence checks, and AL-272-94
 * deterministic reconciliation.
 *
 * The orchestrator owns the trust boundary: callers supply connection handles
 * and exact expected identities, never a caller-constructed registration or
 * snapshot object. The ledger and Memory Core snapshot use separate PDO
 * connections because the snapshot reader permanently enables query_only.
 */
final class UnifiedRecoveryEvidenceBinding
{
    public const SCHEMA_ID = 'ITHINK_UNIFIED_RECOVERY_EVIDENCE_BINDING';
    public const SCHEMA_VERSION = '1.0.0';

    /**
     * Resolve the exact registered contract from AL-182, read one consistent
     * Memory Core snapshot, then reconcile and bind the Receipt to that exact
     * registered intent. No writes, retries, repair, release, or execution.
     *
     * @return array<string,mixed>
     */
    public static function reconcile(
        PDO $ledgerPdo,
        PDO $snapshotPdo,
        string $ledgerId,
        string $contractId,
        string $contractHash,
        string $operationId,
        string $databaseIdentity
    ): array {
        self::validateConnections($ledgerPdo, $snapshotPdo, $ledgerId, $databaseIdentity);

        $registration = RecoveryReceiptManifestRegistry::assertRegistered(
            $ledgerPdo,
            $ledgerId,
            $contractId,
            $contractHash,
            $operationId
        );
        $contract = $registration['contract'];
        $intent = self::verifyRegisteredIntent($registration);

        $manifest = RecoveryReceiptManifestContract::toReaderManifest($contract);
        try {
            $snapshot = RecoveryReceiptSnapshotReader::read($snapshotPdo, $databaseIdentity, $manifest);
        } catch (\\Throwable) {
            // A failed read is not evidence that the operation did or did not
            // commit. Preserve uncertainty rather than leaking SQL details or
            // upgrading an unavailable snapshot into a negative observation.
            $reconciliation = [
                'status' => 'COMMIT_UNKNOWN',
                'snapshot_id' => null,
                'database_identity' => $databaseIdentity,
                'receipt_state' => 'UNAVAILABLE',
                'participant_state' => 'UNAVAILABLE',
                'event_state' => 'UNAVAILABLE',
                'reasons' => ['RECOVERY_SNAPSHOT_READ_FAILED'],
                'verified_participants' => [],
                'verified_event_count' => 0,
                'automatic_replay' => 'FORBIDDEN',
                'release_authority' => 'NONE',
            ];
            return [
                'schema_id' => self::SCHEMA_ID,
                'schema_version' => self::SCHEMA_VERSION,
                'status' => 'COMMIT_UNKNOWN',
                'orchestration_status' => 'AL27300_UNIFIED_EVIDENCE_RECONCILED',
                'evidence_binding_status' => 'SNAPSHOT_READ_FAILED',
                'registration' => [
                    'ledger_id' => $registration['ledger_id'],
                    'event_id' => $registration['registration_event_id'],
                    'event_hash' => $registration['registration_event_hash'],
                    'sequence' => $registration['registration_sequence'],
                    'contract_id' => $registration['contract_id'],
                    'contract_hash' => $registration['contract_hash'],
                    'operation_id' => $registration['operation_id'],
                    'intent_hash' => $intent['intent_hash'],
                ],
                'snapshot_id' => null,
                'database_identity' => $databaseIdentity,
                'reconciliation' => $reconciliation,
                'contract_evidence' => null,
                'receipt_evidence' => null,
                'execution_authorized' => false,
                'automatic_replay' => 'FORBIDDEN',
                'release_authority' => 'NONE',
                'writes_performed' => false,
            ];
        }
        $reconciliation = RecoveryReceiptReconciler::reconcile($snapshot);

        $bindingStatus = 'RECONCILIATION_NOT_CONFIRMED';
        $receiptEvidence = null;
        $contractEvidence = null;

        if (($reconciliation['status'] ?? null) === 'COMMIT_CONFIRMED') {
            $contractEvidence = RecoveryReceiptManifestContract::verifyObservedEvidence($contract, $snapshot);
            $receiptEvidence = RecoveryReceiptCommitmentProtocol::verifyReceiptContent(
                $snapshot['receipt']['content'],
                $contract['expected_receipt']['content_hash'],
                $intent
            );
            $bindingStatus = 'REGISTERED_INTENT_RECEIPT_AND_SNAPSHOT_BOUND';
        } elseif (($reconciliation['status'] ?? null) === 'COMMIT_NOT_OBSERVED') {
            $bindingStatus = 'REGISTERED_INTENT_VERIFIED_COMMIT_NOT_OBSERVED';
        }

        return [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'status' => $reconciliation['status'],
            'orchestration_status' => 'AL27300_UNIFIED_EVIDENCE_RECONCILED',
            'evidence_binding_status' => $bindingStatus,
            'registration' => [
                'ledger_id' => $registration['ledger_id'],
                'event_id' => $registration['registration_event_id'],
                'event_hash' => $registration['registration_event_hash'],
                'sequence' => $registration['registration_sequence'],
                'contract_id' => $registration['contract_id'],
                'contract_hash' => $registration['contract_hash'],
                'operation_id' => $registration['operation_id'],
                'intent_hash' => $intent['intent_hash'],
            ],
            'snapshot_id' => $snapshot['snapshot_id'],
            'database_identity' => $snapshot['database_identity'],
            'reconciliation' => $reconciliation,
            'contract_evidence' => $contractEvidence,
            'receipt_evidence' => $receiptEvidence,
            'execution_authorized' => false,
            'automatic_replay' => 'FORBIDDEN',
            'release_authority' => 'NONE',
            'writes_performed' => false,
        ];
    }

    /**
     * Validate the identity bridge supplied by the registry and rebuild the
     * exact AL-272-99 intent commitment. This method does not authenticate a
     * caller-provided registration; production callers must use reconcile(),
     * which obtains this structure directly from assertRegistered().
     *
     * @return array<string,mixed>
     */
    public static function verifyRegisteredIntent(array $registration): array
    {
        self::requireExactKeys($registration, [
            'status', 'ledger_id', 'registration_event_id', 'registration_event_hash',
            'registration_sequence', 'contract_id', 'contract_hash', 'operation_id',
            'contract', 'execution_authorized', 'automatic_replay', 'release_authority',
        ], 'AL27300_REGISTRATION_RESULT_SCHEMA_INVALID');

        if (($registration['status'] ?? null) !== 'AL27298_REGISTERED_CONTRACT_VERIFIED'
            || ($registration['execution_authorized'] ?? null) !== false
            || ($registration['automatic_replay'] ?? null) !== 'FORBIDDEN'
            || ($registration['release_authority'] ?? null) !== 'NONE'
            || !is_string($registration['ledger_id'] ?? null)
            || trim($registration['ledger_id']) === ''
            || !is_string($registration['registration_event_id'] ?? null)
            || !is_string($registration['registration_event_hash'] ?? null)
            || preg_match('/\A[a-f0-9]{64}\z/', $registration['registration_event_hash']) !== 1
            || !is_int($registration['registration_sequence'] ?? null)
            || $registration['registration_sequence'] < 1
            || !is_array($registration['contract'] ?? null)) {
            throw new InvalidArgumentException('AL27300_REGISTRATION_RESULT_INVALID');
        }

        $contract = $registration['contract'];
        $validated = RecoveryReceiptManifestContract::validate($contract);
        if ($validated['contract_id'] !== $registration['contract_id']
            || $validated['contract_hash'] !== $registration['contract_hash']
            || $validated['operation_id'] !== $registration['operation_id']
            || $registration['ledger_id'] !== ($contract['human_approval']['ledger_id'] ?? null)) {
            throw new InvalidArgumentException('AL27300_REGISTRATION_CONTRACT_IDENTITY_MISMATCH');
        }

        $proof = RecoveryReceiptCommitmentProtocol::verifyRegistrationProof([
            'ledger_id' => $registration['ledger_id'],
            'registration_event_id' => $registration['registration_event_id'],
            'registration_event_hash' => $registration['registration_event_hash'],
            'contract_id' => $registration['contract_id'],
            'contract_hash' => $registration['contract_hash'],
            'operation_id' => $registration['operation_id'],
        ], $contract);

        if ($registration['registration_event_id'] !== $proof['registration_event_id']) {
            throw new InvalidArgumentException('AL27300_REGISTRATION_EVENT_ID_MISMATCH');
        }

        return RecoveryReceiptCommitmentProtocol::rebuildIntentCommitment($contract);
    }

    /**
     * Pure snapshot-side verifier. It checks the Receipt binding, exact
     * contract participant/event evidence, and receipt content hash. It does
     * not establish AL-182 registration authenticity; see verifyRegisteredIntent.
     *
     * @return array<string,mixed>
     */
    public static function verifyCommittedSnapshot(
        array $contract,
        array $intentCommitment,
        array $snapshot
    ): array {
        RecoveryReceiptManifestContract::validate($contract);
        $rebuiltIntent = RecoveryReceiptCommitmentProtocol::rebuildIntentCommitment($contract);
        if (($intentCommitment['intent_hash'] ?? null) !== $rebuiltIntent['intent_hash']
            || ($intentCommitment['registration_event_id'] ?? null) !== $rebuiltIntent['registration_event_id']) {
            throw new InvalidArgumentException('AL27300_INTENT_CONTRACT_MISMATCH');
        }
        if (($snapshot['consistent'] ?? null) !== true
            || !is_string($snapshot['snapshot_id'] ?? null)
            || trim($snapshot['snapshot_id']) === ''
            || !is_string($snapshot['database_identity'] ?? null)
            || trim($snapshot['database_identity']) === ''
            || !is_array($snapshot['receipt'] ?? null)) {
            throw new InvalidArgumentException('AL27300_COMMITTED_SNAPSHOT_INVALID');
        }

        $contractEvidence = RecoveryReceiptManifestContract::verifyObservedEvidence($contract, $snapshot);
        $receipt = $snapshot['receipt'];
        if (($receipt['record_id'] ?? null) !== $contract['expected_receipt']['record_id']
            || ($receipt['version_no'] ?? null) !== $contract['expected_receipt']['version_no']
            || ($receipt['content_hash'] ?? null) !== $contract['expected_receipt']['content_hash']
            || !is_array($receipt['content'] ?? null)) {
            throw new InvalidArgumentException('AL27300_RECEIPT_IDENTITY_OR_HASH_MISMATCH');
        }

        $receiptEvidence = RecoveryReceiptCommitmentProtocol::verifyReceiptContent(
            $receipt['content'],
            $contract['expected_receipt']['content_hash'],
            $intentCommitment
        );

        return [
            'valid' => true,
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'contract_id' => $contract['contract_id'],
            'contract_hash' => $contract['contract_hash'],
            'intent_hash' => $intentCommitment['intent_hash'],
            'snapshot_id' => $snapshot['snapshot_id'],
            'database_identity' => $snapshot['database_identity'],
            'verified_participant_count' => $contractEvidence['verified_participant_count'],
            'verified_event_count' => $contractEvidence['verified_event_count'],
            'receipt_content_hash' => $receiptEvidence['content_hash'],
        ];
    }

    private static function validateConnections(
        PDO $ledgerPdo,
        PDO $snapshotPdo,
        string $ledgerId,
        string $databaseIdentity
    ): void {
        if ($ledgerPdo === $snapshotPdo) {
            throw new InvalidArgumentException('AL27300_DISTINCT_CONNECTIONS_REQUIRED');
        }
        foreach ([$ledgerPdo, $snapshotPdo] as $pdo) {
            if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite' || $pdo->inTransaction()) {
                throw new InvalidArgumentException('AL27300_SQLITE_IDLE_CONNECTION_REQUIRED');
            }
        }
        if (trim($ledgerId) === '' || trim($databaseIdentity) === '') {
            throw new InvalidArgumentException('AL27300_DATABASE_IDENTITY_REQUIRED');
        }
        // AL-182 verification is read-only and may use a query_only ledger connection.
        if ((int) $snapshotPdo->query('PRAGMA query_only')->fetchColumn() !== 0) {
            throw new RuntimeException('AL27300_SNAPSHOT_CONNECTION_MUST_START_WRITABLE');
        }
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
}
