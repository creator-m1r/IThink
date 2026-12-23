<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-254 — binds AL-252 transfer evaluation to existing AL-185/AL-186 evidence.
 *
 * It produces a supplemental payload for the existing AL-185 BagIt/RO-Crate
 * packager. It is not a second research-object packager and does not copy
 * artifact bytes already owned by AL-185.
 */
final class TransferEvaluationEvidenceBinder
{
    public const VERSION = 'AL-254-PHP-0.2.0';
    public const SCHEMA_ID = 'ithink.transfer-evaluation-evidence';
    public const SCHEMA_VERSION = '1.0.0';
    public const SUPPLEMENT_PATH = 'data/supplemental/transfer-evaluation-evidence.json';

    public function __construct(
        private readonly TransferEvaluationReplay $transferReplay = new TransferEvaluationReplay(),
        private readonly ReproducibilityEvidenceVerifier $reproducibilityVerifier = new ReproducibilityEvidenceVerifier()
    ) {
    }

    /**
     * @param array $events Exact AL-182 exported history.
     * @param array $al186Bundle Existing AL-186 evidence bundle, including artifact_bytes.
     * @return array AL-185 supplemental payload and bounded evidence statuses.
     */
    public function buildSupplement(array $events, string $expectedHeadHash, array $al186Bundle): array
    {
        $integrity = ExperimentEventLedger::verifyExportedHistory($events, $expectedHeadHash);
        if (($integrity['status'] ?? null) !== 'AL182_EXPORTED_HISTORY_VERIFIED') {
            return $this->failure('AL254_AL182_HISTORY_INVALID', ['integrity' => $integrity]);
        }
        if (!is_array($al186Bundle['al182_events'] ?? null)
            || !is_string($al186Bundle['al182_head_hash'] ?? null)
            || !hash_equals(strtolower($expectedHeadHash), strtolower($al186Bundle['al182_head_hash']))
            || ExperimentEventLedger::canonicalJson($al186Bundle['al182_events']) !== ExperimentEventLedger::canonicalJson($events)) {
            return $this->failure('AL254_AL186_HISTORY_NOT_SAME_SOURCE');
        }
        if (!is_array($al186Bundle['artifact_bytes'] ?? null) || array_is_list($al186Bundle['artifact_bytes'])) {
            return $this->failure('AL254_AL186_ARTIFACT_BYTES_MAP_INVALID');
        }

        $transfer = $this->transferReplay->replay($events, $expectedHeadHash);
        if (!in_array($transfer['status'] ?? null, ['AL252_REPLAY_COMPLETE', 'AL252_REPLAY_INCOMPLETE'], true)
            || !is_array($transfer['report'] ?? null)) {
            return $this->failure('AL254_AL252_REPLAY_REJECTED', ['transfer' => $transfer]);
        }

        $reproducibility = $this->reproducibilityVerifier->verify($al186Bundle);
        if (!is_array($reproducibility) || !is_string($reproducibility['status'] ?? null)) {
            return $this->failure('AL254_AL186_VERIFIER_RESULT_INVALID');
        }

        $bundleForPackage = $al186Bundle;
        unset($bundleForPackage['al182_events'], $bundleForPackage['al182_head_hash'], $bundleForPackage['artifact_bytes']);
        $artifactIds = array_keys($al186Bundle['artifact_bytes']);
        sort($artifactIds, SORT_STRING);

        $supplement = [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'binder_version' => self::VERSION,
            'source' => [
                'experiment_id' => $integrity['experiment_id'],
                'event_count' => $integrity['event_count'],
                'head_hash' => strtolower($expectedHeadHash),
            ],
            'transfer_evaluation' => [
                'engine_version' => TransferEvaluationReplay::VERSION,
                'status' => $transfer['status'],
                'report' => $transfer['report'],
            ],
            'reproducibility_evidence' => [
                'verifier_version' => ReproducibilityEvidenceVerifier::VERSION,
                'status' => $reproducibility['status'],
                'report' => $reproducibility,
                'bundle_without_repeated_source_and_artifact_bytes' => $bundleForPackage,
                'artifact_ids_resolved_from_al185_payload' => $artifactIds,
            ],
            'claims' => [
                'al182_source_chain_verified' => true,
                'al252_transfer_report_recomputed' => true,
                'al186_bundle_checked_by_existing_verifier' => true,
                'al185_package_created' => false,
                'al186_reproduction_established' => ($reproducibility['claims']['reproduction_established'] ?? false) === true,
                'scientific_validity_established' => false,
                'source_authenticity_established' => false,
                'knowledge_promoted' => false,
            ],
        ];
        $supplement['content_sha256'] = hash('sha256', ExperimentEventLedger::canonicalJson($supplement));

        $complete = $transfer['status'] === 'AL252_REPLAY_COMPLETE'
            && $reproducibility['status'] === 'REPRODUCIBILITY_EVIDENCE_COMPLETE'
            && ($reproducibility['claims']['reproduction_established'] ?? false) === true;

        return [
            'status' => $complete ? 'AL254_EVIDENCE_BINDING_COMPLETE' : 'AL254_EVIDENCE_BINDING_INCOMPLETE',
            'supplemental_payloads' => [self::SUPPLEMENT_PATH => $supplement],
            'supplement' => $supplement,
            'transfer_status' => $transfer['status'],
            'reproducibility_status' => $reproducibility['status'],
            'writes_performed' => false,
            'knowledge_promoted' => false,
        ];
    }

    /**
     * Rebuild AL-186 artifact_bytes from the already verified AL-185 package.
     * The supplied source events must be the exact package event history.
     */
    public function verifySupplement(
        array $supplement,
        array $events,
        string $expectedHeadHash,
        array $artifactBytesFromAl185
    ): array {
        $claimedDigest = $supplement['content_sha256'] ?? null;
        if (!is_string($claimedDigest) || preg_match('/^[a-f0-9]{64}$/', $claimedDigest) !== 1) {
            return $this->failure('AL254_SUPPLEMENT_DIGEST_INVALID');
        }
        $withoutDigest = $supplement;
        unset($withoutDigest['content_sha256']);
        $actualDigest = hash('sha256', ExperimentEventLedger::canonicalJson($withoutDigest));
        if (!hash_equals($claimedDigest, $actualDigest)) {
            return $this->failure('AL254_SUPPLEMENT_DIGEST_MISMATCH');
        }
        if (($supplement['schema_id'] ?? null) !== self::SCHEMA_ID
            || ($supplement['schema_version'] ?? null) !== self::SCHEMA_VERSION
            || ($supplement['binder_version'] ?? null) !== self::VERSION) {
            return $this->failure('AL254_SUPPLEMENT_SCHEMA_UNSUPPORTED');
        }

        $integrity = ExperimentEventLedger::verifyExportedHistory($events, $expectedHeadHash);
        $source = $supplement['source'] ?? null;
        if (($integrity['status'] ?? null) !== 'AL182_EXPORTED_HISTORY_VERIFIED'
            || !is_array($source)
            || ($source['experiment_id'] ?? null) !== ($integrity['experiment_id'] ?? null)
            || ($source['event_count'] ?? null) !== ($integrity['event_count'] ?? null)
            || !is_string($source['head_hash'] ?? null)
            || !hash_equals(strtolower($expectedHeadHash), strtolower($source['head_hash']))) {
            return $this->failure('AL254_SUPPLEMENT_SOURCE_MISMATCH');
        }

        $transfer = $this->transferReplay->replay($events, $expectedHeadHash);
        $storedTransfer = $supplement['transfer_evaluation'] ?? null;
        if (!is_array($storedTransfer)
            || ($storedTransfer['engine_version'] ?? null) !== TransferEvaluationReplay::VERSION
            || ($storedTransfer['status'] ?? null) !== ($transfer['status'] ?? null)
            || !is_array($storedTransfer['report'] ?? null)
            || !is_array($transfer['report'] ?? null)
            || ExperimentEventLedger::canonicalJson($storedTransfer['report']) !== ExperimentEventLedger::canonicalJson($transfer['report'])) {
            return $this->failure('AL254_TRANSFER_REPORT_MISMATCH');
        }

        $repro = $supplement['reproducibility_evidence'] ?? null;
        $storedBundle = is_array($repro) ? ($repro['bundle_without_repeated_source_and_artifact_bytes'] ?? null) : null;
        if (!is_array($repro) || !is_array($storedBundle)
            || ($repro['verifier_version'] ?? null) !== ReproducibilityEvidenceVerifier::VERSION
            || !is_array($artifactBytesFromAl185) || array_is_list($artifactBytesFromAl185)) {
            return $this->failure('AL254_AL186_BUNDLE_INVALID');
        }
        $bundle = $storedBundle;
        $bundle['al182_events'] = $events;
        $bundle['al182_head_hash'] = $expectedHeadHash;
        $bundle['artifact_bytes'] = $artifactBytesFromAl185;
        $rechecked = $this->reproducibilityVerifier->verify($bundle);
        if (!is_array($repro['report'] ?? null)
            || ExperimentEventLedger::canonicalJson($repro['report']) !== ExperimentEventLedger::canonicalJson($rechecked)) {
            return $this->failure('AL254_AL186_REPORT_MISMATCH', ['rechecked_status' => $rechecked['status'] ?? null]);
        }
        $expectedArtifactIds = array_keys($artifactBytesFromAl185);
        sort($expectedArtifactIds, SORT_STRING);
        $storedArtifactIds = $repro['artifact_ids_resolved_from_al185_payload'] ?? null;
        if (!is_array($storedArtifactIds) || $storedArtifactIds !== $expectedArtifactIds) {
            return $this->failure('AL254_AL186_ARTIFACT_CLOSURE_MISMATCH');
        }

        return [
            'status' => 'AL254_SUPPLEMENT_VERIFIED',
            'transfer_status' => $transfer['status'],
            'reproducibility_status' => $rechecked['status'],
            'transfer_report_sha256' => $transfer['report']['report_sha256'],
            'al186_reproduction_established' => ($rechecked['claims']['reproduction_established'] ?? false) === true,
            'scientific_validity_established' => false,
            'writes_performed' => false,
            'knowledge_promoted' => false,
        ];
    }

    /**
     * Verify the existing AL-185 BagIt/RO-Crate package and independently
     * re-run AL-252/AL-186 using only files inside that package.
     */
    public function verifyResearchObjectPackage(string $packageDirectory): array
    {
        $packageVerification = ResearchObjectPackager::verifyPackage($packageDirectory);
        if (($packageVerification['status'] ?? null) !== 'AL185_PACKAGE_VALID') {
            return $this->failure('AL254_AL185_PACKAGE_INVALID', ['package_verification' => $packageVerification]);
        }
        $root = realpath($packageDirectory);
        if ($root === false) {
            return $this->failure('AL254_AL185_PACKAGE_PATH_INVALID');
        }

        $readJson = static function (string $relative) use ($root): ?array {
            $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
            if (is_link($path) || !is_file($path)) {
                return null;
            }
            $decoded = json_decode((string) file_get_contents($path), true);
            return is_array($decoded) ? $decoded : null;
        };
        $eventEnvelope = $readJson('data/experiment-events.json');
        $supplement = $readJson(self::SUPPLEMENT_PATH);
        $packageReport = $readJson('data/package-report.json');
        if (!is_array($eventEnvelope) || !is_array($eventEnvelope['events'] ?? null)
            || !is_array($supplement) || !is_array($packageReport)) {
            return $this->failure('AL254_AL185_REQUIRED_PAYLOAD_MISSING');
        }

        $headHash = $eventEnvelope['source_head_hash'] ?? null;
        if (!is_string($headHash)
            || ($packageReport['source_head_hash'] ?? null) !== $headHash
            || ($packageReport['experiment_id'] ?? null) !== ($eventEnvelope['experiment_id'] ?? null)) {
            return $this->failure('AL254_AL185_SOURCE_BINDING_MISMATCH');
        }

        $supplementalEntries = $packageReport['supplemental_payloads'] ?? null;
        $supplementRegistered = false;
        if (is_array($supplementalEntries)) {
            foreach ($supplementalEntries as $entry) {
                if (is_array($entry) && ($entry['path'] ?? null) === self::SUPPLEMENT_PATH) {
                    $supplementPath = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, self::SUPPLEMENT_PATH);
                    $actualSupplementDigest = is_file($supplementPath) ? hash_file('sha256', $supplementPath) : false;
                    $supplementRegistered = is_string($actualSupplementDigest)
                        && is_string($entry['sha256'] ?? null)
                        && hash_equals($entry['sha256'], $actualSupplementDigest);
                    break;
                }
            }
        }
        if (!$supplementRegistered) {
            return $this->failure('AL254_SUPPLEMENT_NOT_REGISTERED_OR_DIGEST_MISMATCHED_IN_AL185_REPORT');
        }

        $repro = $supplement['reproducibility_evidence'] ?? null;
        $artifactIds = is_array($repro) ? ($repro['artifact_ids_resolved_from_al185_payload'] ?? null) : null;
        $includedArtifacts = $packageReport['included_artifacts'] ?? null;
        if (!is_array($artifactIds) || !array_is_list($artifactIds) || !is_array($includedArtifacts)) {
            return $this->failure('AL254_AL185_ARTIFACT_INDEX_INVALID');
        }
        $pathByArtifactId = [];
        foreach ($includedArtifacts as $entry) {
            if (is_array($entry) && is_string($entry['artifact_id'] ?? null)
                && is_string($entry['path'] ?? null)) {
                $pathByArtifactId[$entry['artifact_id']] = $entry['path'];
            }
        }

        $artifactBytes = [];
        foreach ($artifactIds as $artifactId) {
            if (!is_string($artifactId) || !isset($pathByArtifactId[$artifactId])) {
                return $this->failure('AL254_AL186_ARTIFACT_NOT_INCLUDED_IN_AL185', ['artifact_id' => $artifactId]);
            }
            $relative = $pathByArtifactId[$artifactId];
            if (!str_starts_with($relative, 'data/artifacts/')
                || str_contains($relative, '..') || str_contains($relative, '\\')) {
                return $this->failure('AL254_AL185_ARTIFACT_PATH_UNSAFE', ['artifact_id' => $artifactId]);
            }
            $absolute = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
            $real = realpath($absolute);
            if ($real === false || !str_starts_with($real, $root . DIRECTORY_SEPARATOR)
                || is_link($absolute) || !is_file($real)) {
                return $this->failure('AL254_AL185_ARTIFACT_FILE_INVALID', ['artifact_id' => $artifactId]);
            }
            $bytes = file_get_contents($real);
            if (!is_string($bytes)) {
                return $this->failure('AL254_AL185_ARTIFACT_READ_FAILED', ['artifact_id' => $artifactId]);
            }
            $artifactBytes[$artifactId] = $bytes;
        }
        ksort($artifactBytes, SORT_STRING);

        $verified = $this->verifySupplement(
            $supplement,
            $eventEnvelope['events'],
            $headHash,
            $artifactBytes
        );
        if (($verified['status'] ?? null) !== 'AL254_SUPPLEMENT_VERIFIED') {
            return $this->failure('AL254_SUPPLEMENT_REPLAY_FAILED', ['supplement_verification' => $verified]);
        }

        return [
            'status' => 'AL254_PORTABLE_PACKAGE_VERIFIED',
            'package_verification' => $packageVerification,
            'supplement_verification' => $verified,
            'experiment_id' => $eventEnvelope['experiment_id'] ?? null,
            'al185_package_status' => $packageReport['package_status'] ?? 'UNKNOWN',
            'source_head_hash' => $headHash,
            'artifact_count' => count($artifactBytes),
            'scientific_validity_established' => false,
            'package_authenticity_established' => false,
            'writes_performed' => false,
            'knowledge_promoted' => false,
        ];
    }

    private function failure(string $status, array $details = []): array
    {
        return [
            'status' => $status,
            'details' => $details,
            'writes_performed' => false,
            'knowledge_promoted' => false,
        ];
    }
}
