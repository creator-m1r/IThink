<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

use Throwable;

/**
 * Builds deterministic, content-addressed retention packages from sealed
 * lifecycle reports. This class never performs network or storage operations.
 */
final class IdentityTrustLifecycleRetentionPackageBuilder
{
    public const FORMAT_VERSION = 1;

    public function __construct(
        private readonly IdentityTrustLifecycleReportCanonicalizer $canonicalizer = new IdentityTrustLifecycleReportCanonicalizer(),
        private readonly IdentityTrustRegistrySnapshotCodec $codec = new IdentityTrustRegistrySnapshotCodec()
    ) {
    }

    /**
     * @param array<string,mixed> $sealedReport
     * @return array<string,mixed>
     */
    public function build(array $sealedReport, string $retentionPolicyId): array
    {
        if (!$this->validIdentifier($retentionPolicyId)) {
            return $this->failure('IDV-RET-001', 'Retention policy identifier is malformed.');
        }

        $reportCheck = $this->canonicalizer->verify($sealedReport);
        if (($reportCheck['status'] ?? null) !== 'IDENTITY_TRUST_LIFECYCLE_REPORT_DIGEST_VERIFIED') {
            return $this->failure('IDV-RET-002', 'Only a digest-verified sealed lifecycle report can enter a retention package.', [
                'report_verification' => $reportCheck,
            ]);
        }

        try {
            $reportObjectSha256 = hash('sha256', $this->codec->canonicalJson($sealedReport));
            $manifest = [
                'retention_package_format_version' => self::FORMAT_VERSION,
                'package_type' => 'ITHINK_IDENTITY_TRUST_LIFECYCLE_REPORT',
                'retention_policy_id' => $retentionPolicyId,
                'report_kind' => $reportCheck['report_kind'],
                'report_sha256' => $reportCheck['report_sha256'],
                'report_object_sha256' => $reportObjectSha256,
                'report_object_encoding' => 'CANONICAL_JSON_UTF8',
                'digest_algorithm' => 'SHA-256',
                'created_at' => null,
                'created_at_is_trusted' => false,
            ];
            $manifestSha256 = hash('sha256', $this->codec->canonicalJson($manifest));
        } catch (Throwable) {
            return $this->failure('IDV-RET-001', 'Retention manifest cannot be encoded as canonical JSON.');
        }

        $manifest['manifest_sha256'] = $manifestSha256;
        return [
            'status' => 'IDENTITY_TRUST_RETENTION_PACKAGE_BUILT',
            'package' => [
                'manifest' => $manifest,
                'report' => $sealedReport,
            ],
            'manifest_sha256' => $manifestSha256,
            'report_sha256' => $reportCheck['report_sha256'],
            'report_object_sha256' => $reportObjectSha256,
            'retention_policy_id' => $retentionPolicyId,
            'storage_operation_performed' => false,
            'external_retention_verified' => false,
            'input_mutated' => false,
            'limitations' => [
                'The package is a deterministic transfer object; no external storage operation is performed.',
                'The manifest digest is not a digital signature or trusted timestamp.',
                'The report digest verifies internal consistency only; source-chain and replay claims are not revalidated by this builder.',
                'Independent retention requires a separately authenticated storage receipt and independently retained evidence.',
            ],
        ];
    }

    /**
     * Verifies package structure, manifest digest, report object digest, and
     * the sealed report digest. It does not contact or authenticate a store.
     *
     * @param array<string,mixed> $package
     * @return array<string,mixed>
     */
    public function verify(array $package): array
    {
        $manifest = $package['manifest'] ?? null;
        $report = $package['report'] ?? null;
        if (!is_array($manifest) || !is_array($report)
            || ($manifest['retention_package_format_version'] ?? null) !== self::FORMAT_VERSION
            || ($manifest['package_type'] ?? null) !== 'ITHINK_IDENTITY_TRUST_LIFECYCLE_REPORT'
            || !is_string($manifest['retention_policy_id'] ?? null)
            || !$this->validIdentifier($manifest['retention_policy_id'])
            || ($manifest['digest_algorithm'] ?? null) !== 'SHA-256'
            || ($manifest['report_object_encoding'] ?? null) !== 'CANONICAL_JSON_UTF8'
            || ($manifest['created_at'] ?? null) !== null
            || ($manifest['created_at_is_trusted'] ?? null) !== false
            || !is_string($manifest['report_kind'] ?? null)
            || !$this->isSha256($manifest['report_sha256'] ?? null)
            || !$this->isSha256($manifest['report_object_sha256'] ?? null)
            || !$this->isSha256($manifest['manifest_sha256'] ?? null)) {
            return $this->failure('IDV-RET-001', 'Retention package manifest or object structure is malformed.');
        }

        $reportCheck = $this->canonicalizer->verify($report);
        if (($reportCheck['status'] ?? null) !== 'IDENTITY_TRUST_LIFECYCLE_REPORT_DIGEST_VERIFIED'
            || ($reportCheck['report_sha256'] ?? null) !== $manifest['report_sha256']
            || ($reportCheck['report_kind'] ?? null) !== $manifest['report_kind']) {
            return $this->failure('IDV-RET-002', 'Retention package report does not match the manifest report identity.', [
                'report_verification' => $reportCheck,
            ]);
        }

        $unsignedManifest = $manifest;
        unset($unsignedManifest['manifest_sha256']);
        try {
            $expectedManifestDigest = hash('sha256', $this->codec->canonicalJson($unsignedManifest));
            $expectedObjectDigest = hash('sha256', $this->codec->canonicalJson($report));
        } catch (Throwable) {
            return $this->failure('IDV-RET-001', 'Retention package cannot be encoded as canonical JSON.');
        }

        if (!hash_equals($expectedManifestDigest, $manifest['manifest_sha256'])
            || !hash_equals($expectedObjectDigest, $manifest['report_object_sha256'])) {
            return $this->failure('IDV-RET-003', 'Retention package manifest or report object digest mismatch.');
        }

        return [
            'status' => 'IDENTITY_TRUST_RETENTION_PACKAGE_VERIFIED',
            'manifest_sha256' => $manifest['manifest_sha256'],
            'report_sha256' => $manifest['report_sha256'],
            'report_object_sha256' => $manifest['report_object_sha256'],
            'retention_policy_id' => $manifest['retention_policy_id'],
            'package_integrity_verified' => true,
            'external_storage_verified' => false,
            'trusted_timestamp_verified' => false,
            'input_mutated' => false,
            'limitations' => [
                'Package verification proves only internal content and digest consistency.',
                'It does not prove that an external provider received, retained, or can retrieve the package.',
                'It does not authenticate the provider or the provider signing key.',
            ],
        ];
    }

    private function validIdentifier(string $value): bool
    {
        return strlen($value) <= 128
            && preg_match('/^[A-Za-z0-9][A-Za-z0-9._:-]*$/D', $value) === 1;
    }

    private function isSha256($value): bool
    {
        return is_string($value) && preg_match('/^[a-f0-9]{64}$/D', $value) === 1;
    }

    /** @param array<string,mixed> $extra
     * @return array<string,mixed>
     */
    private function failure(string $code, string $message, array $extra = []): array
    {
        return array_merge([
            'status' => 'IDENTITY_TRUST_RETENTION_PACKAGE_REJECTED',
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
            'package_integrity_verified' => false,
            'external_storage_verified' => false,
            'input_mutated' => false,
        ], $extra);
    }
}
