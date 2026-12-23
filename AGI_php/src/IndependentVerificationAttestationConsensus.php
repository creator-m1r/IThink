<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.46 — signed independent-verification attestations and cautious
 * cross-instance comparison. Requires PHP ext-sodium.
 *
 * A valid signature proves control of a trusted private key for these bytes;
 * it does not prove that the signer ran the verifier, that the verifier is
 * correct, that clocks are honest, or that conclusions are scientifically true.
 */
final class IndependentVerificationAttestationConsensus
{
    public const VERSION = 'AL-186.46-PHP-0.1.0';
    private const DOMAIN = 'IThink/AL-186.46/ATTESTATION/v1';

    /** Generate an Ed25519 keypair. Private key material must be protected by the caller. */
    public function generateKeyPair(): array
    {
        $this->requireSodium();
        $pair = sodium_crypto_sign_keypair();
        $secret = sodium_crypto_sign_secretkey($pair);
        $public = sodium_crypto_sign_publickey($pair);
        return [
            'algorithm' => 'Ed25519',
            'public_key_base64' => base64_encode($public),
            'secret_key_base64' => base64_encode($secret),
            'key_id' => hash('sha256', $public),
            'private_key_storage_required' => true,
        ];
    }

    /**
     * Create an attestation over an AL-186.45 report.
     * createdAt is an asserted timestamp, not trusted time.
     * softwareFingerprint should identify a reproducible build/environment
     * descriptor; its truth is not established by this signature.
     */
    public function create(
        array $verificationReport,
        string $instanceId,
        string $secretKeyBase64,
        string $createdAt,
        string $softwareFingerprint
    ): array {
        $this->requireSodium();
        if (trim($instanceId) === '' || trim($createdAt) === '' || trim($softwareFingerprint) === '') {
            return $this->failure('ATTESTATION_METADATA_INVALID');
        }
        $status = $verificationReport['status'] ?? null;
        if (!in_array($status, ['INDEPENDENTLY_VERIFIED', 'VERIFIED_WITH_REPLAY_UNCERTAINTY'], true)) {
            return $this->failure('VERIFICATION_REPORT_NOT_ATTESTABLE');
        }
        $result = $verificationReport['result'] ?? null;
        if (!is_array($result) || !is_string($result['source_archive_sha256'] ?? null)
            || !preg_match('/^[a-f0-9]{64}$/', $result['source_archive_sha256'])) {
            return $this->failure('ARCHIVE_DIGEST_MISSING_OR_INVALID');
        }
        $secret = base64_decode($secretKeyBase64, true);
        if (!is_string($secret) || strlen($secret) !== SODIUM_CRYPTO_SIGN_SECRETKEYBYTES) {
            return $this->failure('SECRET_KEY_INVALID');
        }

        $public = sodium_crypto_sign_publickey_from_secretkey($secret);
        $reportBytes = $this->encode($verificationReport);
        $reportDigest = hash('sha256', $reportBytes);
        $keyId = hash('sha256', $public);
        $statement = [
            'schema_id' => 'ithink.independent-verification-attestation',
            'schema_version' => '1.0.0',
            'algorithm' => 'Ed25519',
            'domain' => self::DOMAIN,
            'instance_id' => $instanceId,
            'key_id' => $keyId,
            'created_at_asserted' => $createdAt,
            'verifier_version' => $verificationReport['verifier_version'] ?? null,
            'software_fingerprint' => $softwareFingerprint,
            'archive_id' => $result['portable_archive_id'] ?? null,
            'archive_sha256' => $result['source_archive_sha256'],
            'verification_report_sha256' => $reportDigest,
            'verification_status' => $status,
            'mathematical_witness_verification' => $result['mathematical_witness_verification'] ?? null,
            'replay_status' => $result['replay_status'] ?? null,
        ];
        $signature = sodium_crypto_sign_detached($this->encode($statement), $secret);
        sodium_memzero($secret);
        return [
            'status' => 'ATTESTATION_CREATED',
            'statement' => $statement,
            'signature_base64' => base64_encode($signature),
            'attestation_sha256' => hash('sha256', $this->encode($statement) . $signature),
            'claims' => [
                'trusted_key_identity' => false,
                'trusted_timestamp' => false,
                'execution_authenticity' => false,
                'scientific_truth' => false,
            ],
        ];
    }

    /**
     * Verify a signature against an explicitly supplied trust registry.
     * Registry entry: [key_id => ['public_key_base64'=>..., 'instance_id'=>..., 'revoked'=>bool]].
     * The registry itself must be obtained through an independently trusted channel.
     */
    public function verifyAttestation(array $attestation, array $trustedKeys): array
    {
        $this->requireSodium();
        $statement = $attestation['statement'] ?? null;
        if (!is_array($statement) || ($statement['domain'] ?? null) !== self::DOMAIN
            || ($statement['algorithm'] ?? null) !== 'Ed25519') {
            return $this->failure('ATTESTATION_STATEMENT_INVALID');
        }
        $keyId = $statement['key_id'] ?? null;
        $entry = is_string($keyId) ? ($trustedKeys[$keyId] ?? null) : null;
        if (!is_array($entry)) return $this->failure('SIGNING_KEY_NOT_TRUSTED');
        if (($entry['revoked'] ?? false) === true) return $this->failure('SIGNING_KEY_REVOKED');
        if (($entry['instance_id'] ?? null) !== ($statement['instance_id'] ?? null)) {
            return $this->failure('TRUSTED_INSTANCE_ID_MISMATCH');
        }
        $public = base64_decode((string)($entry['public_key_base64'] ?? ''), true);
        $signature = base64_decode((string)($attestation['signature_base64'] ?? ''), true);
        if (!is_string($public) || strlen($public) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES
            || hash('sha256', $public) !== $keyId) return $this->failure('TRUSTED_PUBLIC_KEY_INVALID');
        if (!is_string($signature) || strlen($signature) !== SODIUM_CRYPTO_SIGN_BYTES) {
            return $this->failure('SIGNATURE_ENCODING_INVALID');
        }
        try {
            $valid = sodium_crypto_sign_verify_detached($signature, $this->encode($statement), $public);
        } catch (\Throwable) {
            $valid = false;
        }
        if (!$valid) return $this->failure('SIGNATURE_INVALID');
        $digest = hash('sha256', $this->encode($statement) . $signature);
        if (!is_string($attestation['attestation_sha256'] ?? null)
            || !hash_equals($digest, $attestation['attestation_sha256'])) {
            return $this->failure('ATTESTATION_DIGEST_MISMATCH');
        }
        return [
            'status' => 'SIGNATURE_VALID',
            'instance_id' => $statement['instance_id'],
            'key_id' => $keyId,
            'archive_sha256' => $statement['archive_sha256'] ?? null,
            'verification_report_sha256' => $statement['verification_report_sha256'] ?? null,
            'verification_status' => $statement['verification_status'] ?? null,
            'software_fingerprint' => $statement['software_fingerprint'] ?? null,
            'created_at_asserted' => $statement['created_at_asserted'] ?? null,
            'trusted_key_matched' => true,
            'trusted_timestamp_proven' => false,
            'execution_authenticity_proven' => false,
            'scientific_truth_established' => false,
        ];
    }

    /**
     * Compare already-verified attestations for one archive.
     * This is a divergence report, not a majority-vote truth oracle.
     */
    public function compare(array $attestations, array $trustedKeys): array
    {
        $accepted = [];
        $rejected = [];
        foreach ($attestations as $index => $attestation) {
            if (!is_array($attestation)) {
                $rejected[] = ['index' => $index, 'reason' => 'ATTESTATION_INVALID'];
                continue;
            }
            // Never trust caller-supplied "SIGNATURE_VALID" flags: verify every
            // original signed object inside the comparison boundary.
            $checked = $this->verifyAttestation($attestation, $trustedKeys);
            if (($checked['status'] ?? null) !== 'SIGNATURE_VALID') {
                $rejected[] = ['index' => $index, 'reason' => $checked['issue']['code'] ?? 'ATTESTATION_REJECTED'];
                continue;
            }
            $accepted[] = $checked;
        }
        if ($accepted === []) {
            return [
                'status' => 'NO_VERIFIED_ATTESTATIONS',
                'accepted_count' => 0,
                'rejected' => $rejected,
                'consensus' => null,
                'truth_established' => false,
                'analysis_authorized' => false,
            ];
        }

        $archives = [];
        foreach ($accepted as $item) $archives[$item['archive_sha256'] ?? 'MISSING'][] = $item;
        if (count($archives) !== 1 || isset($archives['MISSING'])) {
            return [
                'status' => 'ARCHIVE_SCOPE_CONFLICT',
                'accepted_count' => count($accepted),
                'archive_groups' => $this->summarizeGroups($archives),
                'rejected' => $rejected,
                'truth_established' => false,
                'analysis_authorized' => false,
            ];
        }

        $outcomes = [];
        $instances = [];
        $keys = [];
        $software = [];
        foreach ($accepted as $item) {
            $outcome = $this->encode([
                'verification_status' => $item['verification_status'] ?? null,
                'mathematical_witness_verification' => $item['mathematical_witness_verification'] ?? null,
                'replay_status' => $item['replay_status'] ?? null,
            ]);
            $outcomes[$outcome][] = $item['instance_id'] ?? 'UNKNOWN';
            $instances[$item['instance_id'] ?? 'UNKNOWN'] = true;
            $keys[$item['key_id'] ?? 'UNKNOWN'] = true;
            $software[$item['software_fingerprint'] ?? 'UNKNOWN'] = true;
        }
        $independentInstances = count($instances);
        $distinctKeys = count($keys);
        $distinctSoftware = count($software);
        $outcomeCount = count($outcomes);
        $status = $outcomeCount === 1 ? 'OUTCOMES_AGREE' : 'OUTCOME_DIVERGENCE';
        return [
            'status' => $status,
            'archive_sha256' => array_key_first($archives),
            'accepted_count' => count($accepted),
            'rejected' => $rejected,
            'distinct_instance_count' => $independentInstances,
            'distinct_signing_key_count' => $distinctKeys,
            'distinct_software_fingerprint_count' => $distinctSoftware,
            'outcome_groups' => $outcomes,
            'correlation_warning' => ($distinctSoftware < 2 || $distinctKeys < 2 || $independentInstances < 2),
            'independence_assessment' => 'NOT_ESTABLISHED_BY_SIGNATURES_OR_VOTE',
            'consensus' => $status,
            'majority_vote_used' => false,
            'truth_established' => false,
            'execution_authenticity_proven' => false,
            'analysis_authorized' => false,
            'human_review_required' => true,
        ];
    }

    private function summarizeGroups(array $groups): array
    {
        $out = [];
        foreach ($groups as $digest => $items) $out[$digest] = count($items);
        return $out;
    }

    private function requireSodium(): void
    {
        if (!extension_loaded('sodium')) throw new \RuntimeException('PHP ext-sodium is required');
    }

    private function encode(mixed $value): string
    {
        return json_encode($this->canonicalize($value),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
    }

    private function canonicalize(mixed $value): mixed
    {
        if (!is_array($value)) return $value;
        if (array_is_list($value)) return array_map(fn($v) => $this->canonicalize($v), $value);
        $keys = array_keys($value);
        usort($keys, fn($a, $b) => strcmp((string)$a, (string)$b));
        $result = [];
        foreach ($keys as $key) $result[$key] = $this->canonicalize($value[$key]);
        return $result;
    }

    private function failure(string $code): array
    {
        return [
            'status' => 'REJECTED',
            'issue' => ['code' => $code],
            'trusted_key_identity_proven' => false,
            'trusted_timestamp_proven' => false,
            'execution_authenticity_proven' => false,
            'scientific_truth_established' => false,
            'analysis_authorized' => false,
            'human_review_required' => true,
        ];
    }
}
