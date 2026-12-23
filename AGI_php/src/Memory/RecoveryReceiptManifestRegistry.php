<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use DateTimeImmutable;
use IThink\AgiPhp\ExperimentEventLedger;
use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

/**
 * AL-272-98 — immutable registration of a sealed recovery manifest.
 *
 * Registration is an append-only AL-182 event. The full contract is embedded
 * in that event, so the hash is independently reproducible and no mutable
 * "latest manifest" pointer is needed. Registration is not execution approval.
 */
final class RecoveryReceiptManifestRegistry
{
    public const EVENT_TYPE = 'RECOVERY_MANIFEST_REGISTERED';
    public const STATUS_REGISTERED = 'AL27298_MANIFEST_REGISTERED';
    public const STATUS_ALREADY_REGISTERED = 'AL27298_MANIFEST_ALREADY_REGISTERED';

    /**
     * Verify provenance and append the exact sealed contract to the same AL-182
     * stream that contains its approval event. The caller supplies a dedicated
     * SQLite connection; this method rejects an active transaction and leaves
     * no implicit execution authorization.
     *
     * @return array<string,mixed>
     */
    public static function register(
        PDO $pdo,
        string $databaseIdentity,
        array $contract,
        string $pinnedTrustAnchorPublicKeyBase64,
        string $actorId,
        string $reason,
        string $registeredAt
    ): array {
        self::validateRegistrationInput($pdo, $actorId, $reason, $registeredAt);
        $validated = RecoveryReceiptManifestContract::validate($contract);
        $ledgerId = $contract['human_approval']['ledger_id'];

        $provenance = RecoveryReceiptManifestProvenanceVerifier::verify(
            $pdo,
            $databaseIdentity,
            $contract,
            $pinnedTrustAnchorPublicKeyBase64
        );
        if (($provenance['status'] ?? null)
            !== 'PROVENANCE_CRYPTOGRAPHIC_BINDINGS_VERIFIED_SCOPE_REVOCATION_AND_TRUSTED_TIME_PENDING'
            || ($provenance['contract_hash'] ?? null) !== $validated['contract_hash']
            || ($provenance['contract_id'] ?? null) !== $validated['contract_id']
            || ($provenance['execution_authorized'] ?? null) !== false) {
            throw new RuntimeException('AL27298_PROVENANCE_RESULT_NOT_ACCEPTABLE');
        }

        // AL-272-97 intentionally leaves the read connection query-only.
        // Re-enable writes only after its read transaction has committed.
        if ((int) $pdo->query('PRAGMA query_only')->fetchColumn() !== 1) {
            throw new RuntimeException('AL27298_PROVENANCE_QUERY_ONLY_POSTCONDITION_MISSING');
        }
        $pdo->exec('PRAGMA query_only = OFF');
        if ((int) $pdo->query('PRAGMA query_only')->fetchColumn() !== 0) {
            throw new RuntimeException('AL27298_WRITE_MODE_NOT_RESTORED');
        }

        $ledger = new ExperimentEventLedger($pdo);
        $integrity = $ledger->verifyIntegrity($ledgerId);
        if (($integrity['status'] ?? null) !== 'AL182_INTEGRITY_VERIFIED_LOCAL'
            || !is_string($integrity['head_hash'] ?? null)) {
            throw new RuntimeException('AL27298_LEDGER_INTEGRITY_NOT_VERIFIED');
        }
        $history = self::loadAllRegistrations($pdo);
        $eventId = self::eventId($validated['contract_id']);
        $existing = self::findRegistration($history, $validated['contract_id'], $validated['operation_id']);
        if ($existing !== null) {
            if (($existing['event_id'] ?? null) !== $eventId
                || ($existing['payload']['contract_hash'] ?? null) !== $validated['contract_hash']
                || ExperimentEventLedger::canonicalJson($existing['payload']['contract'] ?? []) !== ExperimentEventLedger::canonicalJson($contract)) {
                throw new RuntimeException('AL27298_CONTRACT_ID_OR_OPERATION_ID_ALREADY_BOUND');
            }
            return [
                'status' => self::STATUS_ALREADY_REGISTERED,
                'ledger_id' => $ledgerId,
                'event_id' => $eventId,
                'event_hash' => $existing['event_hash'],
                'sequence' => $existing['sequence'],
                'contract_id' => $validated['contract_id'],
                'contract_hash' => $validated['contract_hash'],
                'operation_id' => $validated['operation_id'],
                'execution_authorized' => false,
                'automatic_replay' => 'FORBIDDEN',
                'release_authority' => 'NONE',
            ];
        }

        $payload = [
            'schema_id' => 'ITHINK_RECOVERY_MANIFEST_REGISTRATION',
            'schema_version' => '1.0.0',
            'contract_id' => $validated['contract_id'],
            'contract_hash' => $validated['contract_hash'],
            'operation_id' => $validated['operation_id'],
            'contract' => $contract,
            'provenance_summary' => [
                'origin_content_hash' => $provenance['origin']['content_hash'],
                'approval_event_id' => $provenance['human_approval']['event_id'],
                'approval_event_hash' => $provenance['human_approval']['event_hash'],
                'approval_record_sha256' => $provenance['human_approval']['approval_record_sha256'],
                'certificate_revocation_status' => $provenance['human_approval']['certificate_revocation_status'],
                'trusted_time_status' => $provenance['human_approval']['trusted_time_status'],
                'scope_reexecution' => $provenance['human_approval']['approval_scope_reexecution'],
            ],
            'execution_authorized' => false,
            'automatic_replay' => 'FORBIDDEN',
            'release_authority' => 'NONE',
        ];

        $append = $ledger->appendEvent(
            $ledgerId,
            $integrity['head_hash'],
            $eventId,
            self::EVENT_TYPE,
            $registeredAt,
            $registeredAt,
            $actorId,
            $reason,
            $payload
        );
        if (($append['status'] ?? null) !== 'AL182_EVENT_APPENDED') {
            throw new RuntimeException('AL27298_REGISTRATION_APPEND_REJECTED:' . (string) ($append['status'] ?? 'UNKNOWN'));
        }

        $event = $append['event'];
        return [
            'status' => self::STATUS_REGISTERED,
            'ledger_id' => $ledgerId,
            'event_id' => $event['event_id'],
            'event_hash' => $event['event_hash'],
            'sequence' => $event['sequence'],
            'contract_id' => $validated['contract_id'],
            'contract_hash' => $validated['contract_hash'],
            'operation_id' => $validated['operation_id'],
            'provenance_verified_before_registration' => true,
            'execution_authorized' => false,
            'automatic_replay' => 'FORBIDDEN',
            'release_authority' => 'NONE',
        ];
    }

    /**
     * Resolve and verify the exact registered contract before an executor may
     * consume it. This method returns the embedded immutable contract, never a
     * reconstructed or "latest" contract.
     *
     * @return array<string,mixed>
     */
    public static function assertRegistered(
        PDO $pdo,
        string $ledgerId,
        string $contractId,
        string $expectedContractHash,
        string $expectedOperationId
    ): array {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite'
            || $pdo->inTransaction()
            || trim($ledgerId) === ''
            || preg_match('/\A[a-f0-9]{32}\z/', $contractId) !== 1
            || preg_match('/\A[a-f0-9]{64}\z/', $expectedContractHash) !== 1
            || trim($expectedOperationId) === '') {
            throw new InvalidArgumentException('AL27298_RESOLUTION_INPUT_INVALID');
        }
        $ledger = new ExperimentEventLedger($pdo);
        $integrity = $ledger->verifyIntegrity($ledgerId);
        if (($integrity['status'] ?? null) !== 'AL182_INTEGRITY_VERIFIED_LOCAL') {
            throw new RuntimeException('AL27298_LEDGER_INTEGRITY_NOT_VERIFIED');
        }
        $history = $ledger->loadEvents($ledgerId);
        if (($history['status'] ?? null) !== 'AL182_EVENTS_LOADED') {
            throw new RuntimeException('AL27298_LEDGER_HISTORY_UNAVAILABLE');
        }

        $matches = [];
        foreach ($history['events'] as $value) {
            $event = self::toArray($value);
            if (($event['event_type'] ?? null) === self::EVENT_TYPE
                && ($event['payload']['contract_id'] ?? null) === $contractId) {
                $matches[] = $event;
            }
        }
        if (count($matches) !== 1) {
            throw new RuntimeException('AL27298_REGISTERED_CONTRACT_NOT_UNIQUE');
        }
        $event = $matches[0];
        $payload = $event['payload'] ?? [];
        if (($payload['schema_id'] ?? null) !== 'ITHINK_RECOVERY_MANIFEST_REGISTRATION'
            || ($payload['schema_version'] ?? null) !== '1.0.0'
            || ($payload['contract_hash'] ?? null) !== $expectedContractHash
            || ($payload['operation_id'] ?? null) !== $expectedOperationId
            || ($event['event_id'] ?? null) !== self::eventId($contractId)
            || ($payload['execution_authorized'] ?? null) !== false
            || ($payload['automatic_replay'] ?? null) !== 'FORBIDDEN'
            || ($payload['release_authority'] ?? null) !== 'NONE'
            || !is_array($payload['provenance_summary'] ?? null)
            || !is_array($payload['contract'] ?? null)) {
            throw new RuntimeException('AL27298_REGISTERED_CONTRACT_BINDING_MISMATCH');
        }
        $contract = $payload['contract'];
        $validated = RecoveryReceiptManifestContract::validate($contract);
        $provenance = $payload['provenance_summary'];
        if ($validated['contract_id'] !== $contractId
            || $validated['contract_hash'] !== $expectedContractHash
            || $validated['operation_id'] !== $expectedOperationId
            || ($contract['human_approval']['ledger_id'] ?? null) !== $ledgerId
            || ($provenance['origin_content_hash'] ?? null) !== ($contract['origin']['content_hash'] ?? null)
            || ($provenance['approval_event_id'] ?? null) !== ($contract['human_approval']['event_id'] ?? null)
            || ($provenance['approval_event_hash'] ?? null) !== ($contract['human_approval']['event_hash'] ?? null)
            || ($provenance['approval_record_sha256'] ?? null) !== ($contract['human_approval']['approval_record_hash'] ?? null)) {
            throw new RuntimeException('AL27298_EMBEDDED_CONTRACT_IDENTITY_MISMATCH');
        }
        return [
            'status' => 'AL27298_REGISTERED_CONTRACT_VERIFIED',
            'ledger_id' => $ledgerId,
            'registration_event_id' => $event['event_id'],
            'registration_event_hash' => $event['event_hash'],
            'registration_sequence' => $event['sequence'],
            'contract_id' => $contractId,
            'contract_hash' => $expectedContractHash,
            'operation_id' => $expectedOperationId,
            'contract' => $contract,
            'execution_authorized' => false,
            'automatic_replay' => 'FORBIDDEN',
            'release_authority' => 'NONE',
        ];
    }

    private static function eventId(string $contractId): string
    {
        return 'RECOVERY-MANIFEST-' . $contractId;
    }


    /**
     * Read every registration event in this SQLite database, not only the
     * approval's experiment stream. This makes operation_id uniqueness
     * database-wide while the deterministic event_id makes contract_id
     * globally unique through AL-182's UNIQUE(event_id) constraint.
     *
     * @return list<array<string,mixed>>
     */
    private static function loadAllRegistrations(PDO $pdo): array
    {
        $ledger = new ExperimentEventLedger($pdo);
        $heads = $pdo->query(
            'SELECT experiment_id FROM memory_experiment_event_heads ORDER BY experiment_id'
        );
        $events = [];
        while (($head = $heads->fetch(PDO::FETCH_ASSOC)) !== false) {
            $experimentId = (string) $head['experiment_id'];
            $integrity = $ledger->verifyIntegrity($experimentId);
            if (($integrity['status'] ?? null) !== 'AL182_INTEGRITY_VERIFIED_LOCAL') {
                throw new RuntimeException('AL27298_GLOBAL_LEDGER_INTEGRITY_NOT_VERIFIED:' . $experimentId);
            }
            $history = $ledger->loadEvents($experimentId);
            if (($history['status'] ?? null) !== 'AL182_EVENTS_LOADED') {
                throw new RuntimeException('AL27298_GLOBAL_LEDGER_HISTORY_UNAVAILABLE:' . $experimentId);
            }
            foreach ($history['events'] as $value) {
                $event = self::toArray($value);
                if (($event['event_type'] ?? null) === self::EVENT_TYPE) {
                    $events[] = $event;
                }
            }
        }
        return $events;
    }

    private static function findRegistration(array $events, string $contractId, string $operationId): ?array
    {
        $found = null;
        foreach ($events as $value) {
            $event = self::toArray($value);
            if (($event['event_type'] ?? null) !== self::EVENT_TYPE) {
                continue;
            }
            $payload = $event['payload'] ?? [];
            $sameContract = ($payload['contract_id'] ?? null) === $contractId;
            $sameOperation = ($payload['operation_id'] ?? null) === $operationId;
            if ($sameContract || $sameOperation) {
                if ($found !== null) {
                    throw new RuntimeException('AL27298_DUPLICATE_CONTRACT_OR_OPERATION_REGISTRATION');
                }
                $found = $event;
            }
        }
        return $found;
    }

    private static function validateRegistrationInput(
        PDO $pdo,
        string $actorId,
        string $reason,
        string $registeredAt
    ): void {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite'
            || $pdo->inTransaction()
            || trim($actorId) === ''
            || trim($reason) === ''
            || preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})\z/', $registeredAt) !== 1) {
            throw new InvalidArgumentException('AL27298_REGISTRATION_INPUT_INVALID');
        }
        try {
            new DateTimeImmutable($registeredAt);
        } catch (Throwable) {
            throw new InvalidArgumentException('AL27298_REGISTRATION_TIMESTAMP_INVALID');
        }
        if ((int) $pdo->query('PRAGMA query_only')->fetchColumn() !== 0) {
            throw new RuntimeException('AL27298_WRITER_CONNECTION_MUST_START_WRITABLE');
        }
    }

    private static function toArray(mixed $value): array
    {
        if (is_object($value)) {
            $value = get_object_vars($value);
        }
        if (!is_array($value)) {
            return [];
        }
        foreach ($value as $key => $child) {
            if (is_object($child) || is_array($child)) {
                $value[$key] = self::toArray($child);
            }
        }
        return $value;
    }
}
