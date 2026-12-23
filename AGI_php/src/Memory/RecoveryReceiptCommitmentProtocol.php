<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;

/**
 * AL-272-99 — acyclic commitment protocol between intent, Receipt content,
 * final manifest, and the later AL-182 registration event.
 *
 * The Receipt's hashed content must not contain the final contract hash or
 * registration event hash: both depend (directly or indirectly) on the
 * Receipt content hash. The Receipt instead commits to a pre-receipt intent
 * hash and deterministic registration event ID. The final contract hash and
 * registration event hash are carried as separately verifiable proof fields.
 */
final class RecoveryReceiptCommitmentProtocol
{
    public const SCHEMA_ID = 'ITHINK_RECOVERY_RECEIPT_COMMITMENT';
    public const SCHEMA_VERSION = '1.0.0';

    /**
     * Build the pre-receipt commitment from all contract claims except the
     * not-yet-known expected_receipt.content_hash and final contract_hash.
     *
     * @return array<string,mixed>
     */
    public static function createIntentCommitment(array $claims): array
    {
        $expected = [
            'contract_id', 'operation_id', 'created_at', 'origin',
            'human_approval', 'expected_receipt', 'participants', 'expected_events',
        ];
        self::requireExactKeys($claims, $expected, 'AL27299_INTENT_CLAIMS_SCHEMA_INVALID');
        if (!is_string($claims['contract_id']) || preg_match('/\A[a-f0-9]{32}\z/', $claims['contract_id']) !== 1) {
            throw new InvalidArgumentException('AL27299_CONTRACT_ID_INVALID');
        }
        if (!is_array($claims['expected_receipt'])) {
            throw new InvalidArgumentException('AL27299_EXPECTED_RECEIPT_INVALID');
        }
        self::requireExactKeys(
            $claims['expected_receipt'],
            ['record_id', 'version_no'],
            'AL27299_EXPECTED_RECEIPT_PRECOMMIT_SCHEMA_INVALID'
        );
        if (!is_string($claims['expected_receipt']['record_id'])
            || trim($claims['expected_receipt']['record_id']) === ''
            || !is_int($claims['expected_receipt']['version_no'])
            || $claims['expected_receipt']['version_no'] < 1) {
            throw new InvalidArgumentException('AL27299_EXPECTED_RECEIPT_PRECOMMIT_INVALID');
        }

        $core = [
            'schema_id' => RecoveryReceiptManifestContract::SCHEMA_ID,
            'schema_version' => RecoveryReceiptManifestContract::SCHEMA_VERSION,
            ...$claims,
        ];
        $intentHash = hash('sha256', MemoryRepository::encodeCanonical($core));
        return [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'contract_id' => $claims['contract_id'],
            'operation_id' => $claims['operation_id'],
            'intent_hash' => $intentHash,
            'registration_event_id' => self::registrationEventId($claims['contract_id']),
            'core' => $core,
        ];
    }

    /**
     * Reconstruct the pre-receipt commitment from the final sealed contract.
     * This proves that the Receipt's intent_hash commits to every final
     * contract field except the later Receipt content hash and final seal.
     *
     * @return array<string,mixed>
     */
    public static function rebuildIntentCommitment(array $contract): array
    {
        RecoveryReceiptManifestContract::validate($contract);
        $core = $contract;
        unset($core['contract_hash']);
        unset($core['expected_receipt']['content_hash']);
        $claims = $core;
        unset($claims['schema_id'], $claims['schema_version']);
        return self::createIntentCommitment($claims);
    }

    /**
     * Add the non-circular commitment to Receipt content before its SHA-256
     * is calculated. Caller content cannot pre-populate or override the field.
     *
     * @return array<string,mixed>
     */
    public static function bindReceiptContent(array $receiptContent, array $intentCommitment): array
    {
        self::validateIntentCommitment($intentCommitment);
        if (array_key_exists('receipt_binding', $receiptContent)) {
            throw new InvalidArgumentException('AL27299_RECEIPT_BINDING_RESERVED_FIELD');
        }
        $receiptContent['receipt_binding'] = [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'contract_id' => $intentCommitment['contract_id'],
            'intent_hash' => $intentCommitment['intent_hash'],
            'registration_event_id' => $intentCommitment['registration_event_id'],
        ];
        return $receiptContent;
    }

    /** @return array{content:array<string,mixed>,content_hash:string} */
    public static function sealReceiptContent(array $receiptContent, array $intentCommitment): array
    {
        $bound = self::bindReceiptContent($receiptContent, $intentCommitment);
        return [
            'content' => $bound,
            'content_hash' => hash('sha256', MemoryRepository::encodeCanonical($bound)),
        ];
    }

    /**
     * Verify the Receipt content commitment and its canonical content hash.
     * This does not verify the AL-182 chain; that is a separate proof check.
     *
     * @return array{valid:bool,content_hash:string,intent_hash:string}
     */
    public static function verifyReceiptContent(
        array $receiptContent,
        string $expectedReceiptContentHash,
        array $intentCommitment
    ): array {
        self::validateIntentCommitment($intentCommitment);
        if (preg_match('/\A[a-f0-9]{64}\z/', $expectedReceiptContentHash) !== 1) {
            throw new InvalidArgumentException('AL27299_RECEIPT_HASH_INVALID');
        }
        $expectedBinding = [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'contract_id' => $intentCommitment['contract_id'],
            'intent_hash' => $intentCommitment['intent_hash'],
            'registration_event_id' => $intentCommitment['registration_event_id'],
        ];
        if (($receiptContent['receipt_binding'] ?? null) !== $expectedBinding) {
            throw new InvalidArgumentException('AL27299_RECEIPT_INTENT_BINDING_MISMATCH');
        }
        $actual = hash('sha256', MemoryRepository::encodeCanonical($receiptContent));
        if (!hash_equals($expectedReceiptContentHash, $actual)) {
            throw new InvalidArgumentException('AL27299_RECEIPT_CONTENT_HASH_MISMATCH');
        }
        return ['valid' => true, 'content_hash' => $actual, 'intent_hash' => $intentCommitment['intent_hash']];
    }

    /**
     * Check the external registration proof fields against the final contract.
     * AL-182 chain inclusion and event hash recomputation must be verified by
     * ExperimentEventLedger before this structural binding is trusted.
     *
     * @return array{valid:bool,contract_id:string,contract_hash:string,registration_event_id:string,registration_event_hash:string}
     */
    public static function verifyRegistrationProof(array $proof, array $contract): array
    {
        RecoveryReceiptManifestContract::validate($contract);
        self::requireExactKeys($proof, [
            'ledger_id', 'registration_event_id', 'registration_event_hash',
            'contract_id', 'contract_hash', 'operation_id',
        ], 'AL27299_REGISTRATION_PROOF_SCHEMA_INVALID');
        $expectedEventId = self::registrationEventId($contract['contract_id']);
        if (($proof['contract_id'] ?? null) !== $contract['contract_id']
            || ($proof['contract_hash'] ?? null) !== $contract['contract_hash']
            || ($proof['operation_id'] ?? null) !== $contract['operation_id']
            || ($proof['registration_event_id'] ?? null) !== $expectedEventId
            || !is_string($proof['ledger_id'] ?? null) || trim($proof['ledger_id']) === ''
            || ($proof['ledger_id'] ?? null) !== ($contract['human_approval']['ledger_id'] ?? null)
            || !is_string($proof['registration_event_hash'] ?? null)
            || preg_match('/\A[a-f0-9]{64}\z/', $proof['registration_event_hash']) !== 1) {
            throw new InvalidArgumentException('AL27299_REGISTRATION_PROOF_BINDING_MISMATCH');
        }
        return [
            'valid' => true,
            'contract_id' => $contract['contract_id'],
            'contract_hash' => $contract['contract_hash'],
            'registration_event_id' => $expectedEventId,
            'registration_event_hash' => $proof['registration_event_hash'],
        ];
    }

    public static function registrationEventId(string $contractId): string
    {
        if (preg_match('/\A[a-f0-9]{32}\z/', $contractId) !== 1) {
            throw new InvalidArgumentException('AL27299_CONTRACT_ID_INVALID');
        }
        return 'RECOVERY-MANIFEST-' . $contractId;
    }

    private static function validateIntentCommitment(array $value): void
    {
        self::requireExactKeys($value, [
            'schema_id', 'schema_version', 'contract_id', 'operation_id',
            'intent_hash', 'registration_event_id', 'core',
        ], 'AL27299_INTENT_COMMITMENT_SCHEMA_INVALID');
        if (($value['schema_id'] ?? null) !== self::SCHEMA_ID
            || ($value['schema_version'] ?? null) !== self::SCHEMA_VERSION
            || !is_string($value['contract_id'] ?? null)
            || !is_string($value['operation_id'] ?? null)
            || trim($value['operation_id']) === ''
            || !is_string($value['intent_hash'] ?? null)
            || preg_match('/\A[a-f0-9]{64}\z/', $value['intent_hash']) !== 1
            || ($value['registration_event_id'] ?? null) !== self::registrationEventId($value['contract_id'])
            || !is_array($value['core'] ?? null)) {
            throw new InvalidArgumentException('AL27299_INTENT_COMMITMENT_INVALID');
        }
        $claims = $value['core'];
        unset($claims['schema_id'], $claims['schema_version']);
        $rebuilt = self::createIntentCommitment($claims);
        if (MemoryRepository::encodeCanonical($rebuilt) !== MemoryRepository::encodeCanonical($value)) {
            throw new InvalidArgumentException('AL27299_INTENT_COMMITMENT_INVALID');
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
