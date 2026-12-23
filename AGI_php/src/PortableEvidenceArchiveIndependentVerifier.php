<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.45 — independent verifier for portable AL-186.26/AL-186.44 evidence.
 *
 * The verifier treats the imported archive as untrusted input. It validates
 * the archive and ledger, restores evidence into a read-only view, checks
 * cross-artifact bindings, independently verifies the rational witness, and
 * replays the certificate using the AL-186.43 engine.
 *
 * It does not authenticate the producer, establish trusted time, prove the
 * archive was never replaced before import, or establish scientific truth.
 */
final class PortableEvidenceArchiveIndependentVerifier
{
    public const VERSION = 'AL-186.45-PHP-0.1.0';

    private ImmutableResearchExperimentArchive $archiveVerifier;
    private ExactRationalWitnessEvidenceLedger $ledgerVerifier;
    private ExactRationalWitnessReproducibilityCertificate $certificateVerifier;

    public function __construct(
        ?ImmutableResearchExperimentArchive $archiveVerifier = null,
        ?ExactRationalWitnessEvidenceLedger $ledgerVerifier = null,
        ?ExactRationalWitnessReproducibilityCertificate $certificateVerifier = null
    ) {
        $this->archiveVerifier = $archiveVerifier ?? new ImmutableResearchExperimentArchive();
        $this->ledgerVerifier = $ledgerVerifier ?? new ExactRationalWitnessEvidenceLedger();
        $this->certificateVerifier = $certificateVerifier ?? new ExactRationalWitnessReproducibilityCertificate();
    }

    /**
     * Verify a portable archive without modifying it.
     *
     * expectedSourceInput is optional. When supplied, it binds the imported
     * source artifact to an independently obtained copy of the input.
     */
    public function verify(array $portableArchive, ?array $expectedSourceInput = null): array
    {
        $originalArchiveDigest = $portableArchive['archive_sha256'] ?? null;
        $archiveCheck = $this->archiveVerifier->verify($portableArchive);
        if (($archiveCheck['status'] ?? null) !== 'ARCHIVE_VALID') {
            return $this->report('REJECTED', [
                $this->issue('BASE_ARCHIVE_VERIFICATION_FAILED', 'archive', $archiveCheck['issues'] ?? [])
            ], [
                'archive_verification' => $archiveCheck,
                'source_archive_mutated' => false,
                'analysis_authorized' => false,
            ]);
        }

        $ledgerCheck = $this->ledgerVerifier->verify($portableArchive);
        if (($ledgerCheck['status'] ?? null) !== 'LEDGER_VALID') {
            return $this->report('REJECTED', [
                $this->issue('EVIDENCE_LEDGER_VERIFICATION_FAILED', 'archive', $ledgerCheck['issues'] ?? [])
            ], [
                'archive_verification' => $archiveCheck,
                'ledger_verification' => $ledgerCheck,
                'source_archive_mutated' => false,
            ]);
        }

        $restored = $this->ledgerVerifier->restore($portableArchive);
        if (($restored['status'] ?? null) !== 'RESTORED') {
            return $this->report('REJECTED', [
                $this->issue('EVIDENCE_RESTORATION_FAILED', 'archive', $restored['issues'] ?? [])
            ], ['restoration' => $restored, 'source_archive_mutated' => false]);
        }

        $roles = [];
        $requiredRoles = [
            'ORIGINAL_SOURCE_INPUT',
            'EXACT_SOURCE_MATRIX',
            'EXACT_RATIONAL_WITNESS',
            'INDEPENDENT_VERIFICATION_REPORT',
            'REPRODUCIBILITY_CERTIFICATE',
        ];
        foreach (($restored['result']['objects'] ?? []) as $artifactId => $object) {
            $role = $object['role'] ?? null;
            if (!is_string($role) || trim($role) === '') {
                return $this->report('REJECTED', [$this->issue('ARTIFACT_ROLE_INVALID', 'artifacts.' . $artifactId)], null);
            }
            // Multiple replay events legitimately create multiple REPLAY_RESULT
            // objects. Uniqueness is required only for the five base evidence roles.
            if (!in_array($role, $requiredRoles, true)) continue;
            if (isset($roles[$role])) {
                return $this->report('REJECTED', [$this->issue('ARTIFACT_ROLE_DUPLICATE', 'artifacts.' . $artifactId)], null);
            }
            $roles[$role] = ['artifact_id' => $artifactId, 'object' => $object];
        }
        foreach ($requiredRoles as $role) {
            if (!isset($roles[$role])) {
                return $this->report('REJECTED', [$this->issue('REQUIRED_ARTIFACT_ROLE_MISSING', 'artifacts.' . $role)], null);
            }
        }

        $decoded = [];
        foreach ($requiredRoles as $role) {
            $payload = $roles[$role]['object']['payload'] ?? null;
            if (!is_string($payload)) {
                return $this->report('REJECTED', [$this->issue('ARTIFACT_PAYLOAD_MISSING', 'artifacts.' . $role)], null);
            }
            $value = json_decode($payload, true);
            if (!is_array($value) || json_last_error() !== JSON_ERROR_NONE) {
                return $this->report('REJECTED', [$this->issue('ARTIFACT_JSON_INVALID', 'artifacts.' . $role)], null);
            }
            $decoded[$role] = $value;
        }

        $sourceInput = $decoded['ORIGINAL_SOURCE_INPUT'];
        $matrix = $decoded['EXACT_SOURCE_MATRIX'];
        $witness = $decoded['EXACT_RATIONAL_WITNESS'];
        $verificationReport = $decoded['INDEPENDENT_VERIFICATION_REPORT'];
        $certificate = $decoded['REPRODUCIBILITY_CERTIFICATE'];

        if (!array_key_exists('matrix', $sourceInput) || !$this->same($sourceInput['matrix'], $matrix)) {
            return $this->report('REJECTED', [$this->issue('SOURCE_MATRIX_BINDING_MISMATCH', 'artifacts.EXACT_SOURCE_MATRIX')], null);
        }
        if (!$this->same($certificate['witness'] ?? null, $witness)) {
            return $this->report('REJECTED', [$this->issue('CERTIFICATE_WITNESS_BINDING_MISMATCH', 'artifacts.EXACT_RATIONAL_WITNESS')], null);
        }

        $certificateId = $certificate['certificate_id'] ?? null;
        if (!is_string($certificateId) || $certificateId !== ($roles['REPRODUCIBILITY_CERTIFICATE']['artifact_id'] ?? null)) {
            return $this->report('REJECTED', [$this->issue('CERTIFICATE_ARTIFACT_ID_MISMATCH', 'artifacts.REPRODUCIBILITY_CERTIFICATE')], null);
        }

        $verificationDigest = hash('sha256', $this->encode($verificationReport));
        $boundVerificationDigest = $certificate['provenance']['verification_report_sha256'] ?? null;
        if (!is_string($boundVerificationDigest) || !hash_equals($boundVerificationDigest, $verificationDigest)) {
            return $this->report('REJECTED', [$this->issue('VERIFICATION_REPORT_BINDING_MISMATCH', 'artifacts.INDEPENDENT_VERIFICATION_REPORT')], null);
        }

        $certificateCheck = $this->certificateVerifier->verify($sourceInput, $certificate);
        if (($certificateCheck['status'] ?? null) !== 'VERIFIED') {
            return $this->report('REJECTED', [
                $this->issue('INDEPENDENT_MATHEMATICAL_VERIFICATION_FAILED', 'certificate', $certificateCheck)
            ], ['certificate_verification' => $certificateCheck]);
        }

        $externalSourceStatus = 'NOT_SUPPLIED';
        if ($expectedSourceInput !== null) {
            $externalSourceStatus = $this->same($expectedSourceInput, $sourceInput) ? 'MATCH' : 'MISMATCH';
            if ($externalSourceStatus === 'MISMATCH') {
                return $this->report('REJECTED', [$this->issue('EXTERNAL_SOURCE_INPUT_MISMATCH', 'expected_source_input')], [
                    'external_source_input_status' => $externalSourceStatus,
                    'certificate_verification' => $certificateCheck,
                ]);
            }
        }

        $replay = $this->certificateVerifier->replay($sourceInput, $certificate);
        $replayStatus = $replay['status'] ?? 'REPLAY_UNKNOWN';
        $replayAllowed = [
            'EXACT_REPLAY_MATCH',
            'VALID_WITNESS_DIFFERENT',
            'REPLAY_NO_WITNESS',
            'REPLAY_UNKNOWN',
            'REJECTED',
            'REPLAY_FAILED',
            'REPLAY_VERIFICATION_FAILED',
        ];
        if (!in_array($replayStatus, $replayAllowed, true)) $replayStatus = 'REPLAY_UNKNOWN';

        $archiveDigestAfter = $portableArchive['archive_sha256'] ?? null;
        $archiveUnchanged = $originalArchiveDigest === $archiveDigestAfter;
        if (!$archiveUnchanged) {
            return $this->report('REJECTED', [$this->issue('SOURCE_ARCHIVE_MUTATION_DETECTED', 'archive.archive_sha256')], null);
        }

        $overall = in_array($replayStatus, ['EXACT_REPLAY_MATCH', 'VALID_WITNESS_DIFFERENT', 'REPLAY_NO_WITNESS'], true)
            ? 'INDEPENDENTLY_VERIFIED'
            : 'VERIFIED_WITH_REPLAY_UNCERTAINTY';

        $result = [
            'portable_archive_id' => $portableArchive['archive_id'] ?? null,
            'source_archive_sha256' => $originalArchiveDigest,
            'archive_integrity' => 'VALID',
            'evidence_ledger_integrity' => 'VALID',
            'artifact_bindings' => 'VALID',
            'certificate_integrity' => 'VALID',
            'mathematical_witness_verification' => 'VERIFIED',
            'exact_quadratic_form_value' => $certificateCheck['exact_quadratic_form_value'] ?? null,
            'external_source_input_status' => $externalSourceStatus,
            'replay_status' => $replayStatus,
            'replay_report' => $replay,
            'artifact_count' => count($restored['result']['objects'] ?? []),
            'provenance_relation_count' => count($restored['result']['relations'] ?? []),
            'event_count' => count($restored['result']['timeline'] ?? []),
            'independent_verification_result' => $overall,
            'source_archive_mutated' => false,
            'producer_authenticity_proven' => false,
            'trusted_timestamp_proven' => false,
            'storage_tamper_proof' => false,
            'execution_authenticity_proven' => false,
            'scientific_truth_established' => false,
            'analysis_authorized' => false,
            'human_review_required' => true,
        ];
        $result['verification_report_sha256'] = hash('sha256', $this->encode($result));

        return $this->report($overall, [], $result);
    }

    private function same(mixed $left, mixed $right): bool
    {
        return $this->encode($left) === $this->encode($right);
    }

    private function encode(mixed $value): string
    {
        return json_encode($this->canonicalize($value),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
    }

    private function canonicalize(mixed $value): mixed
    {
        if (!is_array($value)) return $value;
        if (array_is_list($value)) return array_map(fn($item) => $this->canonicalize($item), $value);
        $keys = array_keys($value);
        usort($keys, fn($a, $b) => strcmp((string)$a, (string)$b));
        $result = [];
        foreach ($keys as $key) $result[$key] = $this->canonicalize($value[$key]);
        return $result;
    }

    private function issue(string $code, string $path, mixed $detail = null): array
    {
        $issue = ['code' => $code, 'path' => $path];
        if ($detail !== null) $issue['detail'] = $detail;
        return $issue;
    }

    private function report(string $status, array $issues, ?array $result): array
    {
        return [
            'schema_id' => 'ithink.portable-evidence-archive-independent-verification-report',
            'schema_version' => '1.0.0',
            'verifier_version' => self::VERSION,
            'status' => $status,
            'issue_count' => count($issues),
            'issues' => $issues,
            'result' => $result,
            'assurance' => [
                'archive_and_artifact_integrity_checked' => true,
                'independent_mathematical_verification_attempted' => true,
                'replay_attempted_when_certificate_valid' => true,
                'source_archive_mutated' => false,
                'producer_authenticity_proven' => false,
                'trusted_timestamp_proven' => false,
                'storage_tamper_proof' => false,
                'execution_authenticity_proven' => false,
                'scientific_truth_established' => false,
                'analysis_authorized' => false,
                'human_review_required' => true,
            ],
        ];
    }
}
