<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

/**
 * AL-666 — signature, key identity, freshness and chain-head verifier.
 *
 * Ed25519 signs the domain-separated anchor digest. The caller supplies the
 * independently trusted keyring and expected prior head; neither is inferred
 * from the signed object. No persistence or key enrollment is performed here.
 */
final class SnapshotJournalAnchorTrustVerifier
{
    public const FORMAT = 'snapshot-journal-signed-anchor/1';
    public const ALGORITHM = 'Ed25519';
    private const DOMAIN_SEPARATOR = "ITHINK:SNAPSHOT-JOURNAL-ANCHOR:1\0";

    /**
     * @param array<string,mixed> $signedAnchor
     * @param array<string,string> $trustedPublicKeys key_id => base64 raw Ed25519 public key
     * @param array{sequence_no:int,anchor_sha256:string}|null $trustedHead
     */
    public static function verify(
        array $signedAnchor,
        array $trustedPublicKeys,
        ?array $trustedHead
    ): array {
        $findings = [];
        $keyId = $signedAnchor['signing_key_id'] ?? null;
        $algorithm = $signedAnchor['signature_algorithm'] ?? null;
        $signatureB64 = $signedAnchor['signature_base64'] ?? null;
        $anchorHash = $signedAnchor['anchor_sha256'] ?? null;
        $sequence = $signedAnchor['anchor_sequence_no'] ?? null;
        $previousHash = $signedAnchor['previous_anchor_sha256'] ?? null;

        if (($signedAnchor['signed_format'] ?? null) !== self::FORMAT
            || $algorithm !== self::ALGORITHM
            || !is_string($keyId) || trim($keyId) === ''
            || !is_string($signatureB64)
            || !is_string($anchorHash) || preg_match('/\A[a-f0-9]{64}\z/', $anchorHash) !== 1
            || !is_int($sequence) || $sequence < 1
            || !is_string($previousHash) || preg_match('/\A[a-f0-9]{64}\z/', $previousHash) !== 1) {
            $findings[] = 'SIGNED_ANCHOR_FIELDS_INVALID';
        }

        $keyTrusted = is_string($keyId) && array_key_exists($keyId, $trustedPublicKeys);
        if (!$keyTrusted) {
            $findings[] = 'SIGNING_KEY_NOT_IN_TRUSTED_KEYRING';
        }
        $signatureValid = false;
        if ($keyTrusted && is_string($trustedPublicKeys[$keyId])
            && is_string($signatureB64) && is_string($anchorHash)
            && preg_match('/\A[a-f0-9]{64}\z/', $anchorHash) === 1
            && is_int($sequence) && $sequence > 0
            && is_string($previousHash) && preg_match('/\A[a-f0-9]{64}\z/', $previousHash) === 1
            && function_exists('sodium_crypto_sign_verify_detached')) {
            $publicKey = base64_decode($trustedPublicKeys[$keyId], true);
            $signature = base64_decode($signatureB64, true);
            if (is_string($publicKey) && strlen($publicKey) === SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES
                && is_string($signature) && strlen($signature) === SODIUM_CRYPTO_SIGN_BYTES) {
                $message = self::signingMessage($keyId, $anchorHash, $sequence, $previousHash);
                $signatureValid = sodium_crypto_sign_verify_detached($signature, $message, $publicKey);
            }
        }
        if (!function_exists('sodium_crypto_sign_verify_detached')) {
            $findings[] = 'ED25519_VERIFIER_UNAVAILABLE';
        } elseif (!$signatureValid) {
            $findings[] = 'SIGNATURE_INVALID';
        }

        $anchorBody = $signedAnchor;
        unset($anchorBody['anchor_sha256'], $anchorBody['signed_format'],
            $anchorBody['signature_algorithm'], $anchorBody['signing_key_id'],
            $anchorBody['signature_base64'], $anchorBody['anchor_sequence_no'],
            $anchorBody['previous_anchor_sha256']);
        $computedAnchorHash = hash('sha256', MemoryRepository::encodeCanonical($anchorBody));
        if (is_string($anchorHash) && !hash_equals($computedAnchorHash, $anchorHash)) {
            $findings[] = 'ANCHOR_PAYLOAD_DIGEST_MISMATCH';
        }

        $freshnessVerified = false;
        if ($trustedHead === null) {
            if ($sequence !== 1 || $previousHash !== SnapshotChangeJournal::GENESIS_HASH) {
                $findings[] = 'INITIAL_ANCHOR_HEAD_MISMATCH';
            } else {
                $freshnessVerified = true;
            }
        } else {
            if (!is_int($trustedHead['sequence_no'] ?? null)
                || !is_string($trustedHead['anchor_sha256'] ?? null)
                || preg_match('/\A[a-f0-9]{64}\z/', $trustedHead['anchor_sha256']) !== 1) {
                $findings[] = 'TRUSTED_HEAD_INVALID';
            } elseif ($sequence !== $trustedHead['sequence_no'] + 1
                || $previousHash !== $trustedHead['anchor_sha256']) {
                $findings[] = 'STALE_REPLAY_OR_CHAIN_FORK';
            } else {
                $freshnessVerified = true;
            }
        }

        $valid = $findings === [];
        $report = [
            'format' => 'snapshot-journal-anchor-trust-audit/1',
            'status' => $valid ? 'SIGNATURE_AND_FRESHNESS_VERIFIED' : 'ANCHOR_TRUST_NOT_ESTABLISHED',
            'findings' => $findings,
            'signing_key_id' => is_string($keyId) ? $keyId : null,
            'signature_algorithm' => $algorithm,
            'signature_valid' => $signatureValid,
            'key_id_present_in_trusted_keyring' => $keyTrusted,
            'freshness_verified_against_supplied_head' => $freshnessVerified,
            'external_storage_verified' => false,
            'key_ownership_identity_verified' => false,
            'trusted_timestamp_established' => false,
        ];
        $report['report_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($report));
        return $report;
    }

    /**
     * Build the exact domain-separated message that a signing adapter must sign.
     * This helper never creates or stores a private key.
     */
    public static function signingMessage(string $keyId, string $anchorSha256, int $sequenceNo, string $previousAnchorSha256): string
    {
        if (trim($keyId) === '' || preg_match('/\A[a-f0-9]{64}\z/', $anchorSha256) !== 1
            || $sequenceNo < 1 || preg_match('/\A[a-f0-9]{64}\z/', $previousAnchorSha256) !== 1) {
            throw new \InvalidArgumentException('SNAPSHOT_ANCHOR_SIGNING_INPUT_INVALID');
        }
        return self::DOMAIN_SEPARATOR . self::ALGORITHM . "\0" . $keyId . "\0" . $sequenceNo . "\0" . $previousAnchorSha256 . "\0" . $anchorSha256;
    }
}
