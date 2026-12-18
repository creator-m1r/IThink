<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

use DateTimeImmutable;
use Throwable;

/**
 * Canonical payload codec and structural validator for trust-registry snapshots.
 *
 * This class does not authenticate a root signature, establish snapshot-chain
 * continuity, authorize a checkpoint-signing key, or mutate the supplied data.
 */
final class IdentityTrustRegistrySnapshotCodec
{
    public const FORMAT_VERSION = 1;
    public const PURPOSE_IDENTITY_CHECKPOINT_SIGNING = 'IDENTITY_CHECKPOINT_SIGNING';

    private const EVENT_TYPES = [
        'KEY_REGISTERED',
        'KEY_ACTIVATED',
        'KEY_SUSPENDED',
        'KEY_REACTIVATED',
        'KEY_REVOKED',
        'KEY_EXPIRED',
        'KEY_REPLACED',
        'KEY_COMPROMISE_DECLARED',
        'KEY_COMPROMISE_CLEARED',
    ];

    /**
     * Adds the payload digest to a payload that does not yet contain it.
     *
     * @param array<string,mixed> $payload
     * @return array<string,mixed>
     */
    public function sealPayload(array $payload): array
    {
        if (array_key_exists('registry_payload_sha256', $payload)) {
            return $this->failure('IDV-TR-001', 'sealPayload expects a payload without registry_payload_sha256.');
        }
        try {
            $payload['registry_payload_sha256'] = hash('sha256', $this->canonicalJson($payload));
        } catch (Throwable) {
            return $this->failure('IDV-TR-001', 'Trust-registry payload cannot be encoded as canonical JSON.');
        }
        $validation = $this->validatePayload($payload);
        if ($validation['status'] !== 'IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID') {
            return $validation;
        }
        return [
            'status' => 'IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID',
            'payload' => $payload,
            'payload_digest_verified' => true,
            'input_mutated' => false,
        ];
    }

    /**
     * Validates schema, key fingerprints, event references, and payload digest.
     *
     * @param array<string,mixed> $payload
     * @return array<string,mixed>
     */
    public function validatePayload(array $payload): array
    {
        $required = [
            'registry_format_version',
            'registry_id',
            'sequence',
            'previous_snapshot_sha256',
            'created_at',
            'policy_id',
            'keys',
            'events',
            'registry_payload_sha256',
        ];
        foreach ($required as $field) {
            if (!array_key_exists($field, $payload)) {
                return $this->failure('IDV-TR-001', 'Trust-registry payload is missing required field: ' . $field);
            }
        }

        if ($payload['registry_format_version'] !== self::FORMAT_VERSION) {
            return $this->failure('IDV-TR-002', 'Trust-registry format version is unsupported.');
        }
        if (!$this->validIdentifier($payload['registry_id'])
            || !$this->validIdentifier($payload['policy_id'])
            || !is_int($payload['sequence'])
            || $payload['sequence'] < 0
            || !($payload['previous_snapshot_sha256'] === null
                || (is_string($payload['previous_snapshot_sha256']) && $this->isSha256($payload['previous_snapshot_sha256'])))
            || ($payload['sequence'] === 0 && $payload['previous_snapshot_sha256'] !== null)
            || ($payload['sequence'] > 0 && $payload['previous_snapshot_sha256'] === null)
            || !is_string($payload['created_at'])
            || !$this->validTimestamp($payload['created_at'])
            || !is_array($payload['keys'])
            || !array_is_list($payload['keys'])
            || !is_array($payload['events'])
            || !array_is_list($payload['events'])
            || !is_string($payload['registry_payload_sha256'])
            || !$this->isSha256($payload['registry_payload_sha256'])) {
            return $this->failure('IDV-TR-001', 'Trust-registry payload fields are malformed or inconsistent.');
        }

        $keyIds = [];
        foreach ($payload['keys'] as $index => $key) {
            $validation = $this->validateKeyRecord($key, $payload['sequence'], $index);
            if ($validation !== null) {
                return $validation;
            }
            $keyId = $key['key_id'];
            if (isset($keyIds[$keyId])) {
                return $this->failure('IDV-TR-011', 'Duplicate key identifier: ' . $keyId);
            }
            $keyIds[$keyId] = true;
        }

        $eventIds = [];
        foreach ($payload['events'] as $index => $event) {
            $validation = $this->validateEventRecord($event, $payload['sequence'], $index);
            if ($validation !== null) {
                return $validation;
            }
            if (!isset($keyIds[$event['key_id']])) {
                return $this->failure('IDV-TR-012', 'Lifecycle event references an unknown key identifier: ' . $event['key_id']);
            }
            if (isset($eventIds[$event['event_id']])) {
                return $this->failure('IDV-TR-011', 'Duplicate lifecycle event identifier: ' . $event['event_id']);
            }
            $eventIds[$event['event_id']] = true;
        }

        $unsignedPayload = $payload;
        unset($unsignedPayload['registry_payload_sha256']);
        try {
            $expectedDigest = hash('sha256', $this->canonicalJson($unsignedPayload));
        } catch (Throwable) {
            return $this->failure('IDV-TR-001', 'Trust-registry payload cannot be encoded as canonical JSON.');
        }
        if (!hash_equals($expectedDigest, $payload['registry_payload_sha256'])) {
            return $this->failure('IDV-TR-003', 'Trust-registry payload SHA-256 digest is invalid.');
        }

        return [
            'status' => 'IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID',
            'registry_id' => $payload['registry_id'],
            'sequence' => $payload['sequence'],
            'key_count' => count($payload['keys']),
            'event_count' => count($payload['events']),
            'payload_digest_verified' => true,
            'root_signature_verified' => false,
            'snapshot_chain_verified' => false,
            'input_mutated' => false,
            'limitations' => [
                'This codec validates structure and digest only; it does not authenticate a root signature.',
                'This codec does not validate snapshot predecessor continuity or replay key lifecycle transitions.',
                'The created_at value is a publisher claim, not a trusted timestamp.',
            ],
        ];
    }

    /** @param array<string,mixed> $payload */
    public function canonicalJson(array $payload): string
    {
        return json_encode(
            $this->canonicalize($payload),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }

    /** @param mixed $value
     * @return mixed
     */
    private function canonicalize($value)
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map(fn($item) => $this->canonicalize($item), $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $item) {
            $value[$key] = $this->canonicalize($item);
        }
        return $value;
    }

    /** @param mixed $key
     * @return array<string,mixed>|null
     */
    private function validateKeyRecord($key, int $sequence, int $index): ?array
    {
        $required = ['key_id', 'algorithm', 'public_key_base64', 'public_key_sha256', 'purpose', 'introduced_in_sequence'];
        if (!is_array($key) || array_is_list($key)) {
            return $this->failure('IDV-TR-010', 'Key record at index ' . $index . ' must be an object-like record.');
        }
        foreach ($required as $field) {
            if (!array_key_exists($field, $key)) {
                return $this->failure('IDV-TR-010', 'Key record at index ' . $index . ' is missing field: ' . $field);
            }
        }
        if (!$this->validIdentifier($key['key_id'])
            || $key['algorithm'] !== 'Ed25519'
            || !is_string($key['public_key_base64'])
            || !is_string($key['public_key_sha256'])
            || !$this->isSha256($key['public_key_sha256'])
            || $key['purpose'] !== self::PURPOSE_IDENTITY_CHECKPOINT_SIGNING
            || !is_int($key['introduced_in_sequence'])
            || $key['introduced_in_sequence'] < 0
            || $key['introduced_in_sequence'] > $sequence) {
            return $this->failure('IDV-TR-010', 'Key record at index ' . $index . ' contains malformed or unsupported fields.');
        }
        $publicKey = base64_decode($key['public_key_base64'], true);
        if (!is_string($publicKey) || strlen($publicKey) !== 32) {
            return $this->failure('IDV-TR-010', 'Ed25519 public key at index ' . $index . ' must decode to exactly 32 bytes.');
        }
        if (!hash_equals(hash('sha256', $publicKey), $key['public_key_sha256'])) {
            return $this->failure('IDV-TR-010', 'Public-key fingerprint does not match decoded key bytes at index ' . $index . '.');
        }
        return null;
    }

    /** @param mixed $event
     * @return array<string,mixed>|null
     */
    private function validateEventRecord($event, int $sequence, int $index): ?array
    {
        $required = [
            'event_id', 'key_id', 'event_type', 'effective_at', 'recorded_at',
            'reason_code', 'evidence_refs', 'supersedes_event_id', 'introduced_in_sequence',
        ];
        if (!is_array($event) || array_is_list($event)) {
            return $this->failure('IDV-TR-012', 'Lifecycle event at index ' . $index . ' must be an object-like record.');
        }
        foreach ($required as $field) {
            if (!array_key_exists($field, $event)) {
                return $this->failure('IDV-TR-012', 'Lifecycle event at index ' . $index . ' is missing field: ' . $field);
            }
        }
        if (!$this->validIdentifier($event['event_id'])
            || !$this->validIdentifier($event['key_id'])
            || !is_string($event['event_type'])
            || !in_array($event['event_type'], self::EVENT_TYPES, true)
            || !is_string($event['effective_at'])
            || !$this->validTimestamp($event['effective_at'])
            || !is_string($event['recorded_at'])
            || !$this->validTimestamp($event['recorded_at'])
            || !$this->validIdentifier($event['reason_code'])
            || !is_array($event['evidence_refs'])
            || !array_is_list($event['evidence_refs'])
            || !($event['supersedes_event_id'] === null || $this->validIdentifier($event['supersedes_event_id']))
            || !is_int($event['introduced_in_sequence'])
            || $event['introduced_in_sequence'] < 0
            || $event['introduced_in_sequence'] > $sequence) {
            return $this->failure('IDV-TR-012', 'Lifecycle event at index ' . $index . ' contains malformed or unsupported fields.');
        }
        foreach ($event['evidence_refs'] as $reference) {
            if (!is_string($reference) || trim($reference) === '') {
                return $this->failure('IDV-TR-012', 'Lifecycle event evidence references must be non-empty strings.');
            }
        }
        return null;
    }

    private function validIdentifier($value): bool
    {
        return is_string($value)
            && strlen($value) <= 128
            && preg_match('/^[A-Za-z0-9][A-Za-z0-9._:-]*$/D', $value) === 1;
    }

    private function validTimestamp(string $value): bool
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/D', $value) !== 1) {
            return false;
        }
        try {
            new DateTimeImmutable($value);
            $errors = DateTimeImmutable::getLastErrors();
            return $errors === false
                || (($errors['warning_count'] ?? 0) === 0 && ($errors['error_count'] ?? 0) === 0);
        } catch (Throwable) {
            return false;
        }
    }

    private function isSha256(string $value): bool
    {
        return preg_match('/^[a-f0-9]{64}$/D', $value) === 1;
    }

    private function failure(string $code, string $message): array
    {
        return [
            'status' => 'IDENTITY_TRUST_REGISTRY_PAYLOAD_REJECTED',
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
            'payload_digest_verified' => false,
            'root_signature_verified' => false,
            'snapshot_chain_verified' => false,
            'input_mutated' => false,
        ];
    }
}
