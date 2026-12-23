<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use IThink\AgiPhp\ExperimentEventLedger;
use IThink\AgiPhp\HumanApprovalRecord;
use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

/**
 * Read-only provenance resolver for one sealed Recovery Receipt Manifest.
 *
 * It verifies an exact immutable Memory Core origin revision and the exact
 * AL-257 decision event in the AL-182 hash-chained ledger. A valid signature
 * and local hash-chain inclusion do not authenticate certificate revocation,
 * trusted time, or a full re-execution of the original AL-255/AL-256 scope.
 */
final class RecoveryReceiptManifestProvenanceVerifier
{
    /**
     * @return array<string,mixed>
     */
    public static function verify(
        PDO $pdo,
        string $databaseIdentity,
        array $contract,
        string $pinnedTrustAnchorPublicKeyBase64
    ): array {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('RECOVERY_PROVENANCE_REQUIRES_SQLITE');
        }
        if (trim($databaseIdentity) === '') {
            throw new InvalidArgumentException('RECOVERY_PROVENANCE_DATABASE_IDENTITY_REQUIRED');
        }
        if ($pdo->inTransaction()) {
            throw new RuntimeException('RECOVERY_PROVENANCE_EXTERNAL_TRANSACTION_FORBIDDEN');
        }

        RecoveryReceiptManifestContract::validate($contract);

        // These constructors only configure their existing PDO-backed readers.
        // No mutating method is invoked by this verifier.
        $memory = new MemoryRepository($pdo);
        $ledger = new ExperimentEventLedger($pdo);
        $approvalVerifier = new HumanApprovalRecord($ledger, $pinnedTrustAnchorPublicKeyBase64);

        $queryOnly = (int) $pdo->query('PRAGMA query_only')->fetchColumn();
        if ($queryOnly !== 0) {
            throw new RuntimeException('RECOVERY_PROVENANCE_CONNECTION_QUERY_ONLY_STATE_UNEXPECTED');
        }
        $pdo->exec('PRAGMA query_only = ON');
        if ((int) $pdo->query('PRAGMA query_only')->fetchColumn() !== 1) {
            throw new RuntimeException('RECOVERY_PROVENANCE_QUERY_ONLY_NOT_ENFORCED');
        }

        $pdo->beginTransaction();
        try {
            $originDescriptor = $contract['origin'];
            $origin = $memory->getRecord(
                $originDescriptor['record_id'],
                $originDescriptor['version_no']
            );
            if (!is_array($origin)) {
                throw new RuntimeException('RECOVERY_PROVENANCE_ORIGIN_REVISION_NOT_FOUND');
            }
            if (($origin['record_id'] ?? null) !== $originDescriptor['record_id']
                || ($origin['version_no'] ?? null) !== $originDescriptor['version_no']
                || !is_array($origin['content'] ?? null)
                || !is_string($origin['content_hash'] ?? null)) {
                throw new RuntimeException('RECOVERY_PROVENANCE_ORIGIN_REVISION_SHAPE_INVALID');
            }
            $originHash = hash(
                'sha256',
                MemoryRepository::encodeCanonical($origin['content'])
            );
            if (!hash_equals($originDescriptor['content_hash'], $originHash)
                || !hash_equals($originDescriptor['content_hash'], $origin['content_hash'])) {
                throw new RuntimeException('RECOVERY_PROVENANCE_ORIGIN_CONTENT_HASH_MISMATCH');
            }

            // In AL-182, ledger_id is the experiment_id that owns the append-only
            // event stream. Verification runs inside this same SQLite snapshot.
            $approvalDescriptor = $contract['human_approval'];
            $approval = $approvalVerifier->verifyRecordedDecision(
                $approvalDescriptor['ledger_id'],
                $approvalDescriptor['event_id'],
                $approvalDescriptor['approval_record_hash']
            );
            if (($approval['status'] ?? null) !== 'AL257_RECORDED_DECISION_CRYPTOGRAPHICALLY_VERIFIED') {
                throw new RuntimeException(
                    'RECOVERY_PROVENANCE_HUMAN_APPROVAL_NOT_VERIFIED:' . (string) ($approval['error'] ?? 'UNKNOWN')
                );
            }
            $expectedApprovalFields = [
                'event_hash' => $approvalDescriptor['event_hash'],
                'approval_record_sha256' => $approvalDescriptor['approval_record_hash'],
                'decision_id' => $approvalDescriptor['decision_id'],
                'decision' => $approvalDescriptor['decision'],
                'approval_status' => $approvalDescriptor['approval_status'],
                'subject_id' => $approvalDescriptor['subject_id'],
            ];
            foreach ($expectedApprovalFields as $field => $expected) {
                if (($approval[$field] ?? null) !== $expected) {
                    throw new RuntimeException('RECOVERY_PROVENANCE_APPROVAL_BINDING_MISMATCH:' . $field);
                }
            }
            if (($approval['execution_authorized'] ?? null) !== false) {
                throw new RuntimeException('RECOVERY_PROVENANCE_APPROVAL_MUST_NOT_AUTHORIZE_EXECUTION');
            }

            if (!$pdo->commit()) {
                throw new RuntimeException('RECOVERY_PROVENANCE_READ_TRANSACTION_COMMIT_FAILED');
            }

            return [
                'status' => 'PROVENANCE_CRYPTOGRAPHIC_BINDINGS_VERIFIED_SCOPE_REVOCATION_AND_TRUSTED_TIME_PENDING',
                'database_identity' => $databaseIdentity,
                'contract_id' => $contract['contract_id'],
                'contract_hash' => $contract['contract_hash'],
                'operation_id' => $contract['operation_id'],
                'origin' => [
                    'record_id' => $originDescriptor['record_id'],
                    'version_no' => $originDescriptor['version_no'],
                    'content_hash' => $originHash,
                    'exact_revision_verified' => true,
                ],
                'human_approval' => [
                    'ledger_id' => $approvalDescriptor['ledger_id'],
                    'event_id' => $approval['event_id'],
                    'event_hash' => $approval['event_hash'],
                    'approval_record_sha256' => $approval['approval_record_sha256'],
                    'decision_id' => $approval['decision_id'],
                    'decision' => $approval['decision'],
                    'subject_id' => $approval['subject_id'],
                    'certificate_signature_verified' => true,
                    'decision_signature_verified' => true,
                    'decision_time_window_verified_against_certificate' => true,
                    'event_ledger_integrity_verified_local' => true,
                    'approval_record_hash_verified' => true,
                    'approval_scope_reexecution' => $approval['scope_reexecution'],
                    'certificate_revocation_status' => $approval['certificate_revocation_status'],
                    'trusted_time_status' => $approval['trusted_time_status'],
                ],
                'contract_integrity_verified' => true,
                'snapshot_transaction_committed' => true,
                'execution_authorized' => false,
                'automatic_replay' => 'FORBIDDEN',
                'release_authority' => 'NONE',
            ];
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }
    }
}
