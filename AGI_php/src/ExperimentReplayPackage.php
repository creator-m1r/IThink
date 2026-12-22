<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-254 — portable, self-contained package for independent AL-252 replay.
 *
 * Provenance and environment envelopes are preserved as opaque, hash-bound
 * inputs. This codec does not claim that their domain-specific AL-185/AL-186
 * validation has occurred. Artifact bytes are embedded and checked against
 * every AL-182 artifact reference.
 */
final class ExperimentReplayPackage
{
    public const VERSION = 'AL-254-PHP-0.1.0';
    public const SCHEMA_ID = 'ithink.experiment-replay-package';
    public const SCHEMA_VERSION = '1.0.0';

    public function __construct(
        private readonly TransferEvaluationReplay $replayEngine = new TransferEvaluationReplay()
    ) {
    }

    /**
     * @param array $events Ordered AL-182 detached event history.
     * @param array<string,string> $artifactBytes Artifact ID => exact raw bytes.
     * @param array $provenanceManifest Opaque, versioned AL-185 provenance envelope.
     * @param array $environmentManifest Opaque, versioned AL-186 environment envelope.
     */
    public function build(
        array $events,
        string $expectedHeadHash,
        array $artifactBytes,
        array $provenanceManifest,
        array $environmentManifest
    ): array {
        $integrity = ExperimentEventLedger::verifyExportedHistory($events, $expectedHeadHash);
        if (($integrity['status'] ?? null) !== 'AL182_EXPORTED_HISTORY_VERIFIED') {
            return $this->failure('AL254_SOURCE_HISTORY_INVALID', ['integrity' => $integrity]);
        }

        $provenance = $this->sealEnvelope($provenanceManifest, 'PROVENANCE');
        if (isset($provenance['error'])) {
            return $this->failure('AL254_PROVENANCE_ENVELOPE_INVALID', $provenance);
        }
        $environment = $this->sealEnvelope($environmentManifest, 'ENVIRONMENT');
        if (isset($environment['error'])) {
            return $this->failure('AL254_ENVIRONMENT_ENVELOPE_INVALID', $environment);
        }

        $artifactResult = $this->embedReferencedArtifacts($events, $artifactBytes);
        if (($artifactResult['status'] ?? null) !== 'AL254_ARTIFACTS_COMPLETE') {
            return $this->failure('AL254_ARTIFACT_SET_INCOMPLETE', $artifactResult);
        }

        $replay = $this->replayEngine->replay($events, $expectedHeadHash);
        if (!in_array($replay['status'] ?? null, ['AL252_REPLAY_COMPLETE', 'AL252_REPLAY_INCOMPLETE'], true)
            || !is_array($replay['report'] ?? null)) {
            return $this->failure('AL254_TRANSFER_REPLAY_REJECTED', ['replay' => $replay]);
        }

        $package = [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'package_codec_version' => self::VERSION,
            'experiment_id' => $integrity['experiment_id'],
            'source' => [
                'event_count' => $integrity['event_count'],
                'head_hash' => strtolower($expectedHeadHash),
                'events' => $events,
            ],
            'artifacts' => $artifactResult['artifacts'],
            'provenance' => $provenance,
            'environment' => $environment,
            'replay' => [
                'engine_version' => TransferEvaluationReplay::VERSION,
                'status' => $replay['status'],
                'report' => $replay['report'],
            ],
            'claims' => [
                'source_chain_verified_at_build' => true,
                'artifact_payloads_embedded_and_hash_checked' => true,
                'provenance_envelope_domain_validated' => false,
                'environment_envelope_domain_validated' => false,
                'scientific_validity_established' => false,
                'source_authenticity_established' => false,
                'knowledge_promoted' => false,
            ],
        ];
        $package['package_id'] = hash('sha256', self::canonicalPackageJson($package));
        $package['package_sha256'] = hash('sha256', self::canonicalPackageJson($package));

        return [
            'status' => 'AL254_PACKAGE_BUILT',
            'package' => $package,
            'writes_performed' => false,
            'execution_performed' => false,
            'knowledge_promoted' => false,
        ];
    }

    /** Verify a package without a database or access to the originating host. */
    public function verify(array $package): array
    {
        if (($package['schema_id'] ?? null) !== self::SCHEMA_ID
            || ($package['schema_version'] ?? null) !== self::SCHEMA_VERSION
            || ($package['package_codec_version'] ?? null) !== self::VERSION) {
            return $this->failure('AL254_PACKAGE_SCHEMA_UNSUPPORTED');
        }
        $claimedPackageHash = $package['package_sha256'] ?? null;
        $claimedPackageId = $package['package_id'] ?? null;
        if (!is_string($claimedPackageHash) || !is_string($claimedPackageId)
            || preg_match('/^[a-f0-9]{64}$/', $claimedPackageHash) !== 1
            || preg_match('/^[a-f0-9]{64}$/', $claimedPackageId) !== 1) {
            return $this->failure('AL254_PACKAGE_DIGEST_MISSING_OR_INVALID');
        }

        $withoutDigests = $package;
        unset($withoutDigests['package_id'], $withoutDigests['package_sha256']);
        $calculatedId = hash('sha256', self::canonicalPackageJson($withoutDigests));
        $withId = $withoutDigests;
        $withId['package_id'] = $claimedPackageId;
        $calculatedPackageHash = hash('sha256', self::canonicalPackageJson($withId));
        if (!hash_equals($claimedPackageId, $calculatedId)
            || !hash_equals($claimedPackageHash, $calculatedPackageHash)) {
            return $this->failure('AL254_PACKAGE_DIGEST_MISMATCH');
        }

        $source = $package['source'] ?? null;
        if (!is_array($source) || !is_array($source['events'] ?? null)
            || !is_string($source['head_hash'] ?? null)
            || !is_int($source['event_count'] ?? null)
            || $source['event_count'] !== count($source['events'])) {
            return $this->failure('AL254_SOURCE_SECTION_INVALID');
        }
        $integrity = ExperimentEventLedger::verifyExportedHistory(
            $source['events'],
            $source['head_hash'],
            is_string($package['experiment_id'] ?? null) ? $package['experiment_id'] : null
        );
        if (($integrity['status'] ?? null) !== 'AL182_EXPORTED_HISTORY_VERIFIED') {
            return $this->failure('AL254_SOURCE_HISTORY_INVALID', ['integrity' => $integrity]);
        }

        foreach (['provenance' => 'PROVENANCE', 'environment' => 'ENVIRONMENT'] as $field => $kind) {
            $envelope = $package[$field] ?? null;
            if (!is_array($envelope) || ($envelope['envelope_type'] ?? null) !== $kind
                || !is_array($envelope['content'] ?? null)
                || !is_string($envelope['content_sha256'] ?? null)) {
                return $this->failure('AL254_' . $kind . '_ENVELOPE_INVALID');
            }
            $sealed = $this->sealEnvelope($envelope['content'], $kind);
            if (isset($sealed['error']) || !hash_equals($envelope['content_sha256'], $sealed['content_sha256'])) {
                return $this->failure('AL254_' . $kind . '_ENVELOPE_DIGEST_MISMATCH');
            }
        }

        $artifactCheck = $this->verifyEmbeddedArtifacts($source['events'], $package['artifacts'] ?? null);
        if (($artifactCheck['status'] ?? null) !== 'AL254_ARTIFACTS_VERIFIED') {
            return $this->failure('AL254_ARTIFACT_VERIFICATION_FAILED', $artifactCheck);
        }

        $replay = $this->replayEngine->replay($source['events'], $source['head_hash']);
        $storedReplay = $package['replay'] ?? null;
        if (!is_array($storedReplay) || ($storedReplay['engine_version'] ?? null) !== TransferEvaluationReplay::VERSION
            || ($storedReplay['status'] ?? null) !== ($replay['status'] ?? null)
            || !is_array($storedReplay['report'] ?? null)
            || !is_array($replay['report'] ?? null)
            || self::canonicalPackageJson($storedReplay['report']) !== self::canonicalPackageJson($replay['report'])) {
            return $this->failure('AL254_REPLAY_REPORT_MISMATCH', ['replay_status' => $replay['status'] ?? null]);
        }

        return [
            'status' => 'AL254_PACKAGE_VERIFIED',
            'experiment_id' => $package['experiment_id'],
            'event_count' => $integrity['event_count'],
            'head_hash' => $integrity['head_hash'],
            'artifact_count' => $artifactCheck['artifact_count'],
            'replay_report_sha256' => $replay['report']['report_sha256'],
            'provenance_envelope_hash' => $package['provenance']['content_sha256'],
            'environment_envelope_hash' => $package['environment']['content_sha256'],
            'provenance_domain_validated' => false,
            'environment_domain_validated' => false,
            'scientific_validity_established' => false,
            'writes_performed' => false,
            'knowledge_promoted' => false,
        ];
    }

    private function sealEnvelope(array $content, string $kind): array
    {
        if (!isset($content['schema_id'], $content['schema_version'])
            || !is_string($content['schema_id']) || trim($content['schema_id']) === ''
            || (!is_string($content['schema_version']) && !is_int($content['schema_version']))) {
            return ['error' => $kind . '_SCHEMA_ID_OR_VERSION_MISSING'];
        }
        try {
            $json = self::canonicalPackageJson($content);
        } catch (\Throwable) {
            return ['error' => $kind . '_JSON_INVALID'];
        }
        return [
            'envelope_type' => $kind,
            'content' => $content,
            'content_sha256' => hash('sha256', $json),
        ];
    }

    private function embedReferencedArtifacts(array $events, array $artifactBytes): array
    {
        $references = [];
        foreach ($events as $eventValue) {
            $event = is_object($eventValue) ? get_object_vars($eventValue) : $eventValue;
            if (!is_array($event)) {
                return ['status' => 'AL254_ARTIFACT_REFERENCE_INVALID'];
            }
            foreach (($event['artifact_refs'] ?? []) as $refValue) {
                $ref = is_object($refValue) ? get_object_vars($refValue) : $refValue;
                if (!is_array($ref) || !is_string($ref['artifact_id'] ?? null)) {
                    return ['status' => 'AL254_ARTIFACT_REFERENCE_INVALID'];
                }
                $id = $ref['artifact_id'];
                if (isset($references[$id])
                    && self::canonicalPackageJson($references[$id]) !== self::canonicalPackageJson($ref)) {
                    return ['status' => 'AL254_ARTIFACT_ID_COLLISION', 'artifact_id' => $id];
                }
                $references[$id] = $ref;
            }
        }

        foreach ($artifactBytes as $providedId => $_bytes) {
            if (!is_string($providedId) || !isset($references[$providedId])) {
                return ['status' => 'AL254_UNREFERENCED_ARTIFACT_BYTES', 'artifact_id' => $providedId];
            }
        }

        $embedded = [];
        foreach ($references as $id => $ref) {
            if (!array_key_exists($id, $artifactBytes) || !is_string($artifactBytes[$id])) {
                return ['status' => 'AL254_ARTIFACT_BYTES_MISSING', 'artifact_id' => $id];
            }
            $bytes = $artifactBytes[$id];
            if (strlen($bytes) !== $ref['byte_length']
                || !hash_equals(strtolower($ref['sha256']), hash('sha256', $bytes))) {
                return ['status' => 'AL254_ARTIFACT_BYTES_MISMATCH', 'artifact_id' => $id];
            }
            $embedded[] = [
                'artifact_id' => $id,
                'sha256' => strtolower($ref['sha256']),
                'byte_length' => strlen($bytes),
                'media_type' => $ref['media_type'],
                'role' => $ref['role'],
                'content_base64' => base64_encode($bytes),
            ];
        }
        usort($embedded, static fn(array $a, array $b): int => strcmp($a['artifact_id'], $b['artifact_id']));
        return ['status' => 'AL254_ARTIFACTS_COMPLETE', 'artifacts' => $embedded];
    }

    private function verifyEmbeddedArtifacts(array $events, mixed $artifacts): array
    {
        if (!is_array($artifacts) || !array_is_list($artifacts)) {
            return ['status' => 'AL254_ARTIFACT_LIST_INVALID'];
        }
        $required = [];
        foreach ($events as $eventValue) {
            $event = is_object($eventValue) ? get_object_vars($eventValue) : $eventValue;
            foreach (($event['artifact_refs'] ?? []) as $refValue) {
                $ref = is_object($refValue) ? get_object_vars($refValue) : $refValue;
                $required[$ref['artifact_id']] = $ref;
            }
        }
        $seen = [];
        foreach ($artifacts as $artifact) {
            if (!is_array($artifact) || !is_string($artifact['artifact_id'] ?? null)
                || isset($seen[$artifact['artifact_id']])) {
                return ['status' => 'AL254_ARTIFACT_ENTRY_INVALID'];
            }
            $id = $artifact['artifact_id'];
            $seen[$id] = true;
            if (!isset($required[$id]) || !is_string($artifact['content_base64'] ?? null)) {
                return ['status' => 'AL254_ARTIFACT_UNREFERENCED_OR_CONTENT_MISSING', 'artifact_id' => $id];
            }
            $bytes = base64_decode($artifact['content_base64'], true);
            $ref = $required[$id];
            if (!is_string($bytes) || strlen($bytes) !== $ref['byte_length']
                || !hash_equals(strtolower($ref['sha256']), hash('sha256', $bytes))
                || ($artifact['sha256'] ?? null) !== strtolower($ref['sha256'])
                || ($artifact['byte_length'] ?? null) !== strlen($bytes)
                || ($artifact['media_type'] ?? null) !== $ref['media_type']
                || ($artifact['role'] ?? null) !== $ref['role']) {
                return ['status' => 'AL254_ARTIFACT_CONTENT_MISMATCH', 'artifact_id' => $id];
            }
        }
        if (count($seen) !== count($required)) {
            return ['status' => 'AL254_ARTIFACT_SET_INCOMPLETE', 'required' => count($required), 'found' => count($seen)];
        }
        return ['status' => 'AL254_ARTIFACTS_VERIFIED', 'artifact_count' => count($seen)];
    }

    private static function canonicalPackageJson(array $value): string
    {
        return ExperimentEventLedger::canonicalJson($value);
    }

    private function failure(string $status, array $details = []): array
    {
        return [
            'status' => $status,
            'details' => $details,
            'writes_performed' => false,
            'execution_performed' => false,
            'knowledge_promoted' => false,
        ];
    }
}
