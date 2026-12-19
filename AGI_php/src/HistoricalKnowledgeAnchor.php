<?php
declare(strict_types=1);

namespace IThink\\AgiPhp;

use InvalidArgumentException;
use RuntimeException;

/**
 * Builds and verifies portable integrity-anchor envelopes.
 *
 * This class deliberately does not sign anchors and never stores private keys.
 * An unsigned envelope is evidence of a locally computed digest only. It is
 * not proof of authorship, trusted time, external custody, or protection
 * against an administrator who can rewrite the database and recompute hashes.
 */
final class HistoricalKnowledgeAnchor
{
    public const FORMAT_VERSION = 'historical-knowledge-anchor-v1';
    public const CHAIN_FORMAT = 'sha256-chain-v1';
    public const UNSIGNED_STATUS = 'ANCHOR_UNSIGNED';

    /**
     * Create a deterministic, unsigned anchor payload for the current journal.
     *
     * createdAt and exportedBy are explicit audit metadata. They are included
     * in the payload and therefore in payload_hash; callers must not treat a
     * local clock as a trusted timestamp authority.
     *
     * @return array<string,mixed>
     */
    public static function createUnsigned(
        HistoricalKnowledgeRepository $repository,
        string $repositoryId,
        string $exportedBy,
        string $createdAt
    ): array {
        self::requireText($repositoryId, 'repositoryId');
        self::requireText($exportedBy, 'exportedBy');
        self::requireText($createdAt, 'createdAt');

        $integrity = $repository->integrityCheck();
        if (($integrity['status'] ?? null) !== 'INTEGRITY_OK'
            || !is_array($integrity['errors'] ?? null)
            || $integrity['errors'] !== []) {
            throw new RuntimeException(
                'Cannot create an anchor for a repository with integrity errors'
            );
        }

        if (($integrity['events_checked'] ?? null) !== ($integrity['events_checked'] ?? null)
            || !is_int($integrity['events_checked'] ?? null)
            || !is_string($integrity['chain_head_hash'] ?? null)
            || !preg_match('/^[a-f0-9]{64}$/', $integrity['chain_head_hash'])) {
            throw new RuntimeException('Repository integrity report is incomplete');
        }

        $snapshot = $repository->latestSnapshot();
        $snapshotSequence = $snapshot['snapshot_sequence'] ?? null;
        if ($snapshot['status'] === 'EMPTY') {
            if ($integrity['events_checked'] !== 0) {
                throw new RuntimeException('Empty snapshot conflicts with non-empty event chain');
            }
        } elseif ($snapshot['status'] === 'RESTORED') {
            if (!is_int($snapshotSequence) || $snapshotSequence < 1) {
                throw new RuntimeException('Latest snapshot sequence is invalid');
            }
        } else {
            throw new RuntimeException('Latest snapshot returned an unsupported status');
        }

        $payload = [
            'anchor_format_version' => self::FORMAT_VERSION,
            'repository_id' => $repositoryId,
            'chain_format' => self::CHAIN_FORMAT,
            'event_count' => $integrity['events_checked'],
            'head_sequence' => $snapshotSequence,
            'head_event_hash' => $integrity['chain_head_hash'],
            'snapshot_hash' => $snapshot['snapshot_hash'] ?? null,
            'created_at' => $createdAt,
            'exported_by' => $exportedBy,
            'signature_algorithm' => 'NONE',
            'key_id' => null,
            'signature' => null,
            'signature_status' => self::UNSIGNED_STATUS,
        ];

        $canonicalPayload = self::encodeCanonical($payload);

        return [
            'payload' => $payload,
            'payload_hash' => hash('sha256', $canonicalPayload),
            'envelope_status' => self::UNSIGNED_STATUS,
            'verification_scope' => [
                'payload_digest' => 'VERIFIABLE',
                'digital_signature' => 'NOT_PRESENT',
                'trusted_timestamp' => 'NOT_PRESENT',
                'external_custody' => 'NOT_CONFIRMED',
            ],
        ];
    }

    /**
     * Verify only the canonical payload digest and unsigned-envelope contract.
     *
     * This method intentionally does not claim signature verification.
     *
     * @param array<string,mixed> $envelope
     * @return array{status:string,errors:array<int,string>,signature_status:string,may_be_deployed:false}
     */
    public static function verifyUnsignedEnvelope(array $envelope): array
    {
        $errors = [];
        $payload = $envelope['payload'] ?? null;
        $storedHash = $envelope['payload_hash'] ?? null;

        if (!is_array($payload)) {
            $errors[] = 'anchor_payload_missing_or_invalid';
        }
        if (!is_string($storedHash) || !preg_match('/^[a-f0-9]{64}$/', $storedHash)) {
            $errors[] = 'anchor_payload_hash_invalid';
        }

        if ($errors === []) {
            try {
                $actualHash = hash('sha256', self::encodeCanonical($payload));
                if (!hash_equals($storedHash, $actualHash)) {
                    $errors[] = 'anchor_payload_hash_mismatch';
                }
            } catch (\\Throwable $error) {
                $errors[] = 'anchor_payload_encoding_error:' . $error->getMessage();
            }

            if (($payload['anchor_format_version'] ?? null) !== self::FORMAT_VERSION) {
                $errors[] = 'anchor_format_version_unknown';
            }
            if (($payload['chain_format'] ?? null) !== self::CHAIN_FORMAT) {
                $errors[] = 'anchor_chain_format_unknown';
            }
            if (($payload['signature_algorithm'] ?? null) !== 'NONE'
                || ($payload['signature'] ?? null) !== null
                || ($payload['key_id'] ?? null) !== null
                || ($payload['signature_status'] ?? null) !== self::UNSIGNED_STATUS
                || ($envelope['envelope_status'] ?? null) !== self::UNSIGNED_STATUS) {
                $errors[] = 'anchor_unsigned_contract_mismatch';
            }
            foreach (['repository_id', 'created_at', 'exported_by'] as $field) {
                if (!is_string($payload[$field] ?? null) || trim($payload[$field]) === '') {
                    $errors[] = 'anchor_required_field_invalid:' . $field;
                }
            }
            if (!is_int($payload['event_count'] ?? null) || $payload['event_count'] < 0) {
                $errors[] = 'anchor_event_count_invalid';
            }
            $headSequence = $payload['head_sequence'] ?? null;
            if ($headSequence !== null && (!is_int($headSequence) || $headSequence < 1)) {
                $errors[] = 'anchor_head_sequence_invalid';
            }
            if (!is_string($payload['head_event_hash'] ?? null)
                || !preg_match('/^[a-f0-9]{64}$/', $payload['head_event_hash'])) {
                $errors[] = 'anchor_head_event_hash_invalid';
            }
            if ($payload['event_count'] === 0 && $headSequence !== null) {
                $errors[] = 'empty_anchor_must_not_have_head_sequence';
            }
            if ($payload['event_count'] > 0 && $headSequence === null) {
                $errors[] = 'non_empty_anchor_requires_head_sequence';
            }
            $snapshotHash = $payload['snapshot_hash'] ?? null;
            if ($snapshotHash !== null
                && (!is_string($snapshotHash) || !preg_match('/^[a-f0-9]{64}$/', $snapshotHash))) {
                $errors[] = 'anchor_snapshot_hash_invalid';
            }
        }

        return [
            'status' => $errors === [] ? 'UNSIGNED_ENVELOPE_VALID' : 'UNSIGNED_ENVELOPE_INVALID',
            'errors' => $errors,
            'signature_status' => 'NOT_VERIFIED_NO_SIGNATURE',
            'may_be_deployed' => false,
        ];
    }

    /**
     * Canonical JSON: associative keys are recursively sorted; list order is
     * preserved. This format is local to the anchor contract and versioned.
     */
    public static function encodeCanonical(array $value): string
    {
        return json_encode(
            self::normalizeCanonical($value),
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION
        );
    }

    private static function normalizeCanonical(mixed $value): mixed
    {
        if (is_object($value) || is_resource($value)) {
            throw new InvalidArgumentException('Anchor canonical JSON accepts arrays and scalar values only');
        }
        if (!is_array($value)) {
            return $value;
        }
        if (self::isList($value)) {
            $normalized = [];
            foreach ($value as $child) {
                $normalized[] = self::normalizeCanonical($child);
            }
            return $normalized;
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $child) {
            $value[$key] = self::normalizeCanonical($child);
        }
        return $value;
    }

    private static function isList(array $value): bool
    {
        $expected = 0;
        foreach ($value as $key => $_) {
            if ($key !== $expected) {
                return false;
            }
            $expected++;
        }
        return true;
    }

    private static function requireText(string $value, string $field): void
    {
        if (trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be a non-empty string');
        }
    }
}
