<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

use Throwable;

/**
 * Canonicalizes and verifies integrity digests for deterministic lifecycle
 * replay and historical state-query reports.
 *
 * A digest is not a digital signature, trusted timestamp, or independent
 * retention mechanism. This class never signs and never accesses private keys.
 */
final class IdentityTrustLifecycleReportCanonicalizer
{
    public const FORMAT_VERSION = 1;

    private const REPLAY_STATUSES = [
        'IDENTITY_TRUST_LIFECYCLE_REPLAY_VERIFIED',
        'IDENTITY_TRUST_LIFECYCLE_REPLAY_INDETERMINATE',
    ];

    private const QUERY_STATUSES = [
        'IDENTITY_TRUST_KEY_STATE_AT_RESOLVED',
        'IDENTITY_TRUST_KEY_STATE_AT_INDETERMINATE',
    ];

    public function __construct(
        private readonly IdentityTrustRegistrySnapshotCodec $codec = new IdentityTrustRegistrySnapshotCodec()
    ) {
    }

    /**
     * Adds deterministic report metadata and a SHA-256 integrity digest.
     *
     * @param array<string,mixed> $report
     * @return array<string,mixed>
     */
    public function seal(array $report): array
    {
        if (array_key_exists('report_format_version', $report)
            || array_key_exists('report_kind', $report)
            || array_key_exists('report_sha256', $report)) {
            return $this->failure('IDV-LR-001', 'Input report must not contain canonical envelope fields.');
        }

        $kind = $this->classify($report);
        if ($kind === null) {
            return $this->failure('IDV-LR-002', 'Only structurally complete lifecycle replay or historical state-query reports carrying the required producer-declared provenance fields can be sealed; source chain and replay semantics are not revalidated here.');
        }

        foreach ([
            'report_authenticity_verified' => false,
            'source_chain_reverified' => false,
            'trusted_timestamp_verified' => false,
            'independent_retention_verified' => false,
        ] as $field => $requiredValue) {
            if (array_key_exists($field, $report) && $report[$field] !== $requiredValue) {
                return $this->failure('IDV-LR-002', 'Input report contains a prohibited positive trust claim: ' . $field);
            }
        }

        $payload = $report;
        $payload['report_format_version'] = self::FORMAT_VERSION;
        $payload['report_kind'] = $kind;
        $payload['report_signature_status'] = 'NOT_SIGNED';
        $payload['report_authenticity_verified'] = false;
        $payload['source_chain_reverified'] = false;
        $payload['trusted_timestamp_verified'] = false;
        $payload['independent_retention_verified'] = false;

        try {
            $digest = hash('sha256', $this->codec->canonicalJson($payload));
        } catch (Throwable) {
            return $this->failure('IDV-LR-001', 'Report cannot be encoded as canonical JSON.');
        }

        $sealed = $payload;
        $sealed['report_sha256'] = $digest;

        return [
            'status' => 'IDENTITY_TRUST_LIFECYCLE_REPORT_SEALED',
            'report_kind' => $kind,
            'report_sha256' => $digest,
            'sealed_report' => $sealed,
            'digest_algorithm' => 'SHA-256',
            'canonicalization' => 'UTF-8 JSON; recursively sorted object keys; list order preserved; unescaped Unicode and slashes.',
            'signature_status' => 'NOT_SIGNED',
            'trusted_timestamp_verified' => false,
            'independent_retention_required' => true,
            'input_mutated' => false,
            'limitations' => [
                'The digest detects changes only when compared with an independently retained trusted digest.',
                'A SHA-256 digest does not authenticate the report author or its source registry.',
                'The canonicalizer does not rerun TR-03 chain validation or TR-04 lifecycle replay; producer-declared validation fields remain claims.',
                'No digital signature, trusted timestamp, or independent storage operation is performed.',
            ],
        ];
    }

    /**
     * Verifies the self-contained digest of a previously sealed report.
     *
     * @param array<string,mixed> $sealedReport
     * @return array<string,mixed>
     */
    public function verify(array $sealedReport): array
    {
        $digest = $sealedReport['report_sha256'] ?? null;
        if (($sealedReport['report_format_version'] ?? null) !== self::FORMAT_VERSION
            || !is_string($digest)
            || preg_match('/^[a-f0-9]{64}$/D', $digest) !== 1) {
            return $this->failure('IDV-LR-001', 'Sealed report envelope is malformed or uses an unsupported format version.');
        }

        if (($sealedReport['report_signature_status'] ?? null) !== 'NOT_SIGNED'
            || ($sealedReport['report_authenticity_verified'] ?? null) !== false
            || ($sealedReport['source_chain_reverified'] ?? null) !== false
            || ($sealedReport['trusted_timestamp_verified'] ?? null) !== false
            || ($sealedReport['independent_retention_verified'] ?? null) !== false) {
            return $this->failure('IDV-LR-002', 'Sealed report must preserve explicit unsigned, unauthenticated, untrusted-time, and non-retained status markers.');
        }

        $kind = $this->classifySealed($sealedReport);
        if ($kind === null || ($sealedReport['report_kind'] ?? null) !== $kind) {
            return $this->failure('IDV-LR-002', 'Sealed report kind does not match its report status or required provenance fields.');
        }

        $payload = $sealedReport;
        unset($payload['report_sha256']);
        try {
            $expected = hash('sha256', $this->codec->canonicalJson($payload));
        } catch (Throwable) {
            return $this->failure('IDV-LR-001', 'Sealed report cannot be encoded as canonical JSON.');
        }

        if (!hash_equals($expected, $digest)) {
            return $this->failure('IDV-LR-003', 'Sealed report SHA-256 digest does not match its canonical payload.');
        }

        return [
            'status' => 'IDENTITY_TRUST_LIFECYCLE_REPORT_DIGEST_VERIFIED',
            'report_kind' => $kind,
            'report_sha256' => $digest,
            'digest_algorithm' => 'SHA-256',
            'canonical_payload_integrity_verified' => true,
            'report_authenticity_verified' => false,
            'source_chain_reverified' => false,
            'trusted_timestamp_verified' => false,
            'independent_retention_verified' => false,
            'input_mutated' => false,
            'limitations' => [
                'Digest verification proves only that the supplied payload matches the supplied digest.',
                'The canonicalizer does not rerun TR-03 chain validation or TR-04 lifecycle replay; producer-declared validation fields remain claims.',
                'Authenticity requires an independently trusted signature or equivalent authenticated channel.',
                'Historical integrity requires comparing this digest with a separately retained trusted checkpoint.',
            ],
        ];
    }

    /** @param array<string,mixed> $report */
    private function classify(array $report): ?string
    {
        $status = $report['status'] ?? null;
        if (in_array($status, self::REPLAY_STATUSES, true)
            && is_string($report['registry_id'] ?? null)
            && is_string($report['policy_id'] ?? null)
            && $this->isSha256($report['genesis_sha256'] ?? null)
            && $this->isSha256($report['head_sha256'] ?? null)
            && is_int($report['head_sequence'] ?? null)
            && is_array($report['keys'] ?? null)
            && ($report['chain_verified'] ?? false) === true
            && ($report['lifecycle_semantics_verified'] ?? false) === true) {
            return 'LIFECYCLE_REPLAY';
        }

        if (in_array($status, self::QUERY_STATUSES, true)
            && is_string($report['registry_id'] ?? null)
            && is_string($report['policy_id'] ?? null)
            && $this->isSha256($report['genesis_sha256'] ?? null)
            && $this->isSha256($report['selected_snapshot_sha256'] ?? null)
            && is_int($report['selected_snapshot_sequence'] ?? null)
            && is_string($report['key_id'] ?? null)
            && is_string($report['claimed_time'] ?? null)
            && ($report['claimed_time_is_trusted'] ?? true) === false
            && is_string($report['operational_state'] ?? null)
            && ($report['chain_verified'] ?? false) === true) {
            return 'HISTORICAL_KEY_STATE_QUERY';
        }

        return null;
    }

    /** @param array<string,mixed> $report */
    private function classifySealed(array $report): ?string
    {
        $kind = $report['report_kind'] ?? null;
        $payload = $report;
        unset($payload['report_format_version'], $payload['report_kind'], $payload['report_sha256']);
        $classified = $this->classify($payload);
        return $classified === $kind ? $classified : null;
    }

    private function isSha256($value): bool
    {
        return is_string($value) && preg_match('/^[a-f0-9]{64}$/D', $value) === 1;
    }

    /** @param array<string,mixed> $extra */
    private function failure(string $code, string $message, array $extra = []): array
    {
        return array_merge([
            'status' => 'IDENTITY_TRUST_LIFECYCLE_REPORT_REJECTED',
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
            'canonical_payload_integrity_verified' => false,
            'report_authenticity_verified' => false,
            'input_mutated' => false,
        ], $extra);
    }
}
