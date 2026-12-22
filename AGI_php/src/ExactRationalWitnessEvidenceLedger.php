<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.44 — archive integration and append-only witness evidence ledger.
 *
 * The ledger composes AL-186.26 and AL-186.43. It stores source, witness,
 * verification and certificate as distinct archive artifacts, then records
 * typed provenance relations in immutable hash-linked events. Replay evidence
 * is embedded as a content-addressed event artifact so the base archive
 * artifact collection and all prior events remain unchanged.
 *
 * Hash integrity is not authenticity, trusted time, WORM storage or truth.
 */
final class ExactRationalWitnessEvidenceLedger
{
    public const VERSION = 'AL-186.44-PHP-0.1.0';
    private const SCHEMA_ID = 'ithink.exact-rational-witness-evidence-ledger';
    private const RELATIONS = ['DERIVED_FROM', 'VERIFIED_BY', 'REPLAYED_FROM'];

    private ImmutableResearchExperimentArchive $archive;
    private ExactRationalWitnessReproducibilityCertificate $certificates;

    public function __construct(
        ?ImmutableResearchExperimentArchive $archive = null,
        ?ExactRationalWitnessReproducibilityCertificate $certificates = null
    ) {
        $this->archive = $archive ?? new ImmutableResearchExperimentArchive();
        $this->certificates = $certificates ?? new ExactRationalWitnessReproducibilityCertificate();
    }

    /**
     * Create an archive containing five distinct evidence objects and a
     * registration event linking them. The caller supplies the fresh
     * independent-verifier report used by AL-186.43.
     */
    public function create(
        array $experiment,
        array $sourceInput,
        array $certificate,
        array $verificationReport,
        array $executionContext = []
    ): array {
        try {
            $certificateCheck = $this->certificates->verify($sourceInput, $certificate);
            if (($certificateCheck['status'] ?? null) !== 'VERIFIED') {
                return $this->report('REJECTED', [
                    $this->issue('CERTIFICATE_NOT_VERIFIED', 'certificate', $certificateCheck['status'] ?? 'UNKNOWN')
                ], null);
            }

            $sourceJson = $this->encode($sourceInput);
            $verificationJson = $this->encode($verificationReport);
            $verificationDigest = hash('sha256', $verificationJson);
            $expectedVerificationDigest = $certificate['provenance']['verification_report_sha256'] ?? null;
            if (!is_string($expectedVerificationDigest) || !hash_equals($expectedVerificationDigest, $verificationDigest)) {
                return $this->report('REJECTED', [
                    $this->issue('VERIFICATION_REPORT_BINDING_MISMATCH', 'verification_report')
                ], null);
            }

            $certificateJson = $this->encode($certificate);
            $witness = $certificate['witness'] ?? null;
            if (!is_array($witness)) {
                return $this->report('REJECTED', [$this->issue('CERTIFICATE_WITNESS_MISSING', 'certificate.witness')], null);
            }
            $witnessJson = $this->encode($witness);
            $matrixJson = $this->encode($sourceInput['matrix'] ?? null);

            $ids = [
                'source' => 'source-' . substr(hash('sha256', $sourceJson), 0, 20),
                'matrix' => 'matrix-' . substr(hash('sha256', $matrixJson), 0, 20),
                'witness' => 'witness-' . substr(hash('sha256', $witnessJson), 0, 20),
                'verification' => 'verification-' . substr($verificationDigest, 0, 20),
                'certificate' => (string)($certificate['certificate_id'] ?? ''),
            ];
            foreach ($ids as $key => $id) {
                if ($id === '' || trim($id) === '') {
                    return $this->report('INVALID_INPUT', [$this->issue('ARTIFACT_ID_INVALID', 'artifact_ids.' . $key)], null);
                }
            }

            $artifacts = [
                ['artifact_id' => $ids['source'], 'role' => 'ORIGINAL_SOURCE_INPUT', 'media_type' => 'application/json', 'payload' => $sourceJson],
                ['artifact_id' => $ids['matrix'], 'role' => 'EXACT_SOURCE_MATRIX', 'media_type' => 'application/json', 'payload' => $matrixJson],
                ['artifact_id' => $ids['witness'], 'role' => 'EXACT_RATIONAL_WITNESS', 'media_type' => 'application/json', 'payload' => $witnessJson],
                ['artifact_id' => $ids['verification'], 'role' => 'INDEPENDENT_VERIFICATION_REPORT', 'media_type' => 'application/json', 'payload' => $verificationJson],
                ['artifact_id' => $ids['certificate'], 'role' => 'REPRODUCIBILITY_CERTIFICATE', 'media_type' => 'application/json', 'payload' => $certificateJson],
            ];

            $archiveReport = $this->archive->create(
                $experiment,
                $artifacts,
                ['ledger_version' => self::VERSION, 'execution_context' => $executionContext]
            );
            if (($archiveReport['status'] ?? null) !== 'ARCHIVE_CREATED' || !is_array($archiveReport['result'] ?? null)) {
                return $this->report('ARCHIVE_CREATION_FAILED', $archiveReport['issues'] ?? [], ['archive_report' => $archiveReport]);
            }

            $relations = [
                $this->relation($ids['matrix'], $ids['source'], 'DERIVED_FROM'),
                $this->relation($ids['witness'], $ids['matrix'], 'DERIVED_FROM'),
                $this->relation($ids['certificate'], $ids['source'], 'DERIVED_FROM'),
                $this->relation($ids['certificate'], $ids['witness'], 'DERIVED_FROM'),
                $this->relation($ids['certificate'], $ids['verification'], 'VERIFIED_BY'),
            ];
            $event = $this->archive->appendEvent(
                $archiveReport['result'],
                'WITNESS_EVIDENCE_REGISTERED',
                [
                    'ledger_schema_id' => self::SCHEMA_ID,
                    'certificate_id' => $ids['certificate'],
                    'artifact_ids' => array_values($ids),
                    'relations' => $relations,
                    'mathematical_status' => 'INDEPENDENTLY_VERIFIED_NEGATIVE_QUADRATIC_WITNESS',
                    'execution_authenticity' => 'UNCONFIRMED',
                ],
                'witness-registration-' . substr(hash('sha256', $ids['certificate']), 0, 20)
            );
            if (($event['status'] ?? null) !== 'EVENT_APPENDED' || !is_array($event['result'] ?? null)) {
                return $this->report('ARCHIVE_EVENT_FAILED', $event['issues'] ?? [], ['archive_report' => $event]);
            }
            return $this->report('LEDGER_CREATED', [], [
                'archive' => $event['result'],
                'artifact_ids' => $ids,
                'relations' => $relations,
                'certificate_verification' => $certificateCheck,
            ]);
        } catch (\Throwable $e) {
            return $this->report('UNKNOWN', [$this->issue('LEDGER_CREATION_FAILED', 'ledger', $e->getMessage())], null);
        }
    }

    /**
     * Append a replay result as a digest-bound event artifact. Existing
     * certificate/source/witness bytes and all earlier events are preserved.
     */
    public function appendReplay(array $archive, array $replayReport, string $eventId): array
    {
        $ledgerCheck = $this->verify($archive);
        if (($ledgerCheck['status'] ?? null) !== 'LEDGER_VALID') {
            return $this->report('REJECTED', [$this->issue('SOURCE_LEDGER_INVALID', 'archive')], ['verification' => $ledgerCheck]);
        }
        if (trim($eventId) === '') {
            return $this->report('INVALID_INPUT', [$this->issue('EVENT_ID_INVALID', 'event_id')], null);
        }
        $status = $replayReport['status'] ?? null;
        $allowed = ['EXACT_REPLAY_MATCH', 'VALID_WITNESS_DIFFERENT', 'REPLAY_NO_WITNESS', 'REPLAY_UNKNOWN', 'REJECTED'];
        if (!is_string($status) || !in_array($status, $allowed, true)) {
            return $this->report('INVALID_INPUT', [$this->issue('REPLAY_STATUS_UNSUPPORTED', 'replay_report.status')], null);
        }
        try {
            $payloadBytes = $this->encode($replayReport);
        } catch (\\Throwable $e) {
            return $this->report('UNKNOWN', [$this->issue('REPLAY_REPORT_SERIALIZATION_FAILED', 'replay_report', $e->getMessage())], null);
        }
        $artifact = [
            'artifact_id' => 'replay-' . substr(hash('sha256', $eventId . $payloadBytes), 0, 24),
            'role' => 'REPLAY_RESULT',
            'media_type' => 'application/json',
            'payload' => $payloadBytes,
            'byte_length' => strlen($payloadBytes),
            'sha256' => hash('sha256', $payloadBytes),
        ];
        $registration = $this->registration($archive);
        if ($registration === null) {
            return $this->report('REJECTED', [$this->issue('WITNESS_REGISTRATION_EVENT_MISSING', 'events')], null);
        }
        $certificateId = $registration['certificate_id'];
        $witnessId = $this->findArtifactIdByRole($archive, 'EXACT_RATIONAL_WITNESS');
        if ($witnessId === null) {
            return $this->report('REJECTED', [$this->issue('ORIGINAL_WITNESS_ARTIFACT_MISSING', 'artifacts')], null);
        }
        $relations = [$this->relation($artifact['artifact_id'], $certificateId, 'REPLAYED_FROM'),
                     $this->relation($artifact['artifact_id'], $witnessId, 'REPLAYED_FROM')];
        $event = $this->archive->appendEvent($archive, 'WITNESS_REPLAY_RECORDED', [
            'ledger_schema_id' => self::SCHEMA_ID,
            'replay_artifact' => $artifact,
            'relations' => $relations,
            'replay_status' => $status,
            'original_certificate_id' => $certificateId,
            'original_witness_id' => $witnessId,
            'original_evidence_mutated' => false,
        ], $eventId);
        if (($event['status'] ?? null) !== 'EVENT_APPENDED') {
            return $this->report('ARCHIVE_EVENT_FAILED', $event['issues'] ?? [], ['archive_report' => $event]);
        }
        return $this->report('REPLAY_APPENDED', [], [
            'archive' => $event['result'],
            'replay_artifact' => $artifact,
            'relations' => $relations,
            'original_evidence_mutated' => false,
        ]);
    }

    /** Verify base archive, ledger registration, embedded replay artifacts and relation endpoints. */
    public function verify(array $archive): array
    {
        $base = $this->archive->verify($archive);
        if (($base['status'] ?? null) !== 'ARCHIVE_VALID') {
            return $this->report('LEDGER_INVALID', [$this->issue('BASE_ARCHIVE_INVALID', 'archive')], ['archive_verification' => $base]);
        }
        $artifactIds = [];
        foreach (($archive['artifacts'] ?? []) as $artifact) {
            if (is_array($artifact) && is_string($artifact['artifact_id'] ?? null)) $artifactIds[$artifact['artifact_id']] = true;
        }
        $replayIds = [];
        $registrationCount = 0;
        $issues = [];
        foreach (($archive['events'] ?? []) as $index => $event) {
            if (!is_array($event) || !is_array($event['payload'] ?? null)) continue;
            $payload = $event['payload'];
            if (($payload['ledger_schema_id'] ?? null) !== self::SCHEMA_ID) continue;
            if (($event['event_type'] ?? null) === 'WITNESS_EVIDENCE_REGISTERED') {
                $registrationCount++;
                $ids = $payload['artifact_ids'] ?? null;
                if (!is_array($ids) || !array_is_list($ids) || count($ids) !== 5 || count(array_unique($ids, SORT_REGULAR)) !== 5) {
                    $issues[] = $this->issue('REGISTRATION_ARTIFACT_SET_INVALID', 'events.' . $index . '.payload.artifact_ids');
                } else {
                    foreach ($ids as $id) if (!is_string($id) || !isset($artifactIds[$id])) {
                        $issues[] = $this->issue('REGISTRATION_ARTIFACT_MISSING', 'events.' . $index . '.payload.artifact_ids');
                    }
                    $roles = [];
                    foreach (($archive['artifacts'] ?? []) as $registeredArtifact) {
                        if (in_array($registeredArtifact['artifact_id'] ?? null, $ids, true)) $roles[] = $registeredArtifact['role'] ?? null;
                    }
                    sort($roles);
                    $expectedRoles = ['EXACT_RATIONAL_WITNESS', 'EXACT_SOURCE_MATRIX', 'INDEPENDENT_VERIFICATION_REPORT', 'ORIGINAL_SOURCE_INPUT', 'REPRODUCIBILITY_CERTIFICATE'];
                    sort($expectedRoles);
                    if ($roles !== $expectedRoles) $issues[] = $this->issue('REGISTRATION_ARTIFACT_ROLES_INVALID', 'events.' . $index . '.payload.artifact_ids');
                    if (!is_string($payload['certificate_id'] ?? null) || !in_array($payload['certificate_id'], $ids, true)) {
                        $issues[] = $this->issue('REGISTRATION_CERTIFICATE_REFERENCE_INVALID', 'events.' . $index . '.payload.certificate_id');
                    }
                }
                $this->verifyRelations($payload['relations'] ?? null, $artifactIds, $issues, 'events.' . $index . '.payload.relations');
                $relations = $payload['relations'] ?? [];
                $relationTypes = is_array($relations) ? array_column($relations, 'type') : [];
                sort($relationTypes);
                $expectedRelationTypes = ['DERIVED_FROM', 'DERIVED_FROM', 'DERIVED_FROM', 'DERIVED_FROM', 'VERIFIED_BY'];
                sort($expectedRelationTypes);
                if ($relationTypes !== $expectedRelationTypes) {
                    $issues[] = $this->issue('REGISTRATION_RELATION_SET_INVALID', 'events.' . $index . '.payload.relations');
                }
            } elseif (($event['event_type'] ?? null) === 'WITNESS_REPLAY_RECORDED') {
                $artifact = $payload['replay_artifact'] ?? null;
                if (!is_array($artifact) || !is_string($artifact['artifact_id'] ?? null) || !is_string($artifact['payload'] ?? null)) {
                    $issues[] = $this->issue('REPLAY_ARTIFACT_INVALID', 'events.' . $index . '.payload.replay_artifact');
                    continue;
                }
                $id = $artifact['artifact_id'];
                if (isset($artifactIds[$id]) || isset($replayIds[$id])) $issues[] = $this->issue('REPLAY_ARTIFACT_ID_DUPLICATE', 'events.' . $index . '.payload.replay_artifact.artifact_id');
                $replayIds[$id] = true;
                if (!is_string($artifact['sha256'] ?? null) || !hash_equals(hash('sha256', $artifact['payload']), $artifact['sha256'])) {
                    $issues[] = $this->issue('REPLAY_ARTIFACT_HASH_MISMATCH', 'events.' . $index . '.payload.replay_artifact.sha256');
                }
                if (($artifact['byte_length'] ?? null) !== strlen($artifact['payload'])) {
                    $issues[] = $this->issue('REPLAY_ARTIFACT_LENGTH_MISMATCH', 'events.' . $index . '.payload.replay_artifact.byte_length');
                }
                $decoded = json_decode($artifact['payload'], true);
                $allowedReplayStatuses = ['EXACT_REPLAY_MATCH', 'VALID_WITNESS_DIFFERENT', 'REPLAY_NO_WITNESS', 'REPLAY_UNKNOWN', 'REJECTED'];
                if (!is_array($decoded) || ($decoded['status'] ?? null) !== ($payload['replay_status'] ?? null)
                    || !in_array($payload['replay_status'] ?? null, $allowedReplayStatuses, true)) {
                    $issues[] = $this->issue('REPLAY_ARTIFACT_CONTENT_MISMATCH', 'events.' . $index . '.payload.replay_artifact.payload');
                }
                $this->verifyRelations($payload['relations'] ?? null, $artifactIds + $replayIds, $issues, 'events.' . $index . '.payload.relations');
                $registration = $this->registration($archive);
                $expectedCertificateId = $registration['certificate_id'] ?? null;
                $expectedWitnessId = $this->findArtifactIdByRole($archive, 'EXACT_RATIONAL_WITNESS');
                if (($artifact['role'] ?? null) !== 'REPLAY_RESULT' || ($artifact['media_type'] ?? null) !== 'application/json') {
                    $issues[] = $this->issue('REPLAY_ARTIFACT_METADATA_INVALID', 'events.' . $index . '.payload.replay_artifact');
                }
                if (($payload['original_certificate_id'] ?? null) !== $expectedCertificateId
                    || ($payload['original_witness_id'] ?? null) !== $expectedWitnessId) {
                    $issues[] = $this->issue('REPLAY_ORIGIN_REFERENCE_INVALID', 'events.' . $index . '.payload');
                }
                $replayRelations = $payload['relations'] ?? [];
                $replayTargets = [];
                if (is_array($replayRelations)) {
                    foreach ($replayRelations as $relation) {
                        if (is_array($relation) && ($relation['type'] ?? null) === 'REPLAYED_FROM') {
                            $replayTargets[] = $relation['object_artifact_id'] ?? null;
                        }
                    }
                }
                if (!in_array($expectedCertificateId, $replayTargets, true)
                    || !in_array($expectedWitnessId, $replayTargets, true) || count($replayTargets) !== 2) {
                    $issues[] = $this->issue('REPLAY_RELATION_TARGETS_INVALID', 'events.' . $index . '.payload.relations');
                }
                if (($payload['original_evidence_mutated'] ?? null) !== false) {
                    $issues[] = $this->issue('ORIGINAL_EVIDENCE_MUTATION_CLAIM_INVALID', 'events.' . $index . '.payload.original_evidence_mutated');
                }
            } else {
                $issues[] = $this->issue('LEDGER_EVENT_TYPE_UNSUPPORTED', 'events.' . $index . '.event_type');
            }
        }
        if ($registrationCount !== 1) $issues[] = $this->issue('REGISTRATION_EVENT_COUNT_INVALID', 'events');
        return $this->report($issues === [] ? 'LEDGER_VALID' : 'LEDGER_INVALID', $issues, [
            'archive_verification' => $base,
            'registration_event_count' => $registrationCount,
            'replay_event_count' => count($replayIds),
            'base_artifact_count' => count($artifactIds),
            'embedded_replay_artifact_count' => count($replayIds),
            'integrity_verified' => $issues === [],
            'producer_authenticity_proven' => false,
            'trusted_timestamp_proven' => false,
            'worm_storage_proven' => false,
            'execution_authenticity_proven' => false,
            'scientific_truth_established' => false,
            'analysis_authorized' => false,
        ]);
    }

    /** Reconstruct the evidence view without changing the source archive. */
    public function restore(array $archive): array
    {
        $verified = $this->verify($archive);
        if (($verified['status'] ?? null) !== 'LEDGER_VALID') {
            return $this->report('RESTORE_REJECTED', [$this->issue('LEDGER_NOT_VALID', 'archive')], ['verification' => $verified]);
        }
        $objects = [];
        foreach ($archive['artifacts'] as $artifact) {
            $objects[$artifact['artifact_id']] = [
                'role' => $artifact['role'],
                'media_type' => $artifact['media_type'],
                'payload' => $artifact['payload'],
                'sha256' => $artifact['sha256'],
                'origin' => 'ARCHIVE_ARTIFACT',
            ];
        }
        $relations = [];
        $timeline = [];
        foreach ($archive['events'] as $event) {
            $payload = $event['payload'] ?? [];
            if (($payload['ledger_schema_id'] ?? null) !== self::SCHEMA_ID) continue;
            foreach (($payload['relations'] ?? []) as $relation) $relations[] = $relation;
            if (($event['event_type'] ?? null) === 'WITNESS_REPLAY_RECORDED') {
                $artifact = $payload['replay_artifact'];
                $objects[$artifact['artifact_id']] = [
                    'role' => $artifact['role'],
                    'media_type' => $artifact['media_type'],
                    'payload' => $artifact['payload'],
                    'sha256' => $artifact['sha256'],
                    'origin' => 'HASH_LINKED_EVENT',
                ];
            }
            $timeline[] = [
                'event_id' => $event['event_id'],
                'sequence' => $event['sequence'],
                'event_type' => $event['event_type'],
                'event_sha256' => $event['event_sha256'],
            ];
        }
        return $this->report('RESTORED', [], [
            'objects' => $objects,
            'relations' => $relations,
            'timeline' => $timeline,
            'source_archive_sha256' => $archive['archive_sha256'],
            'source_archive_mutated' => false,
        ]);
    }

    private function registration(array $archive): ?array
    {
        foreach (($archive['events'] ?? []) as $event) {
            if (($event['event_type'] ?? null) === 'WITNESS_EVIDENCE_REGISTERED'
                && ($event['payload']['ledger_schema_id'] ?? null) === self::SCHEMA_ID
                && is_string($event['payload']['certificate_id'] ?? null)) return $event['payload'];
        }
        return null;
    }

    private function findArtifactIdByRole(array $archive, string $role): ?string
    {
        foreach (($archive['artifacts'] ?? []) as $artifact) {
            if (($artifact['role'] ?? null) === $role && is_string($artifact['artifact_id'] ?? null)) return $artifact['artifact_id'];
        }
        return null;
    }

    private function verifyRelations(mixed $relations, array $knownIds, array &$issues, string $path): void
    {
        if (!is_array($relations) || !array_is_list($relations)) {
            $issues[] = $this->issue('RELATIONS_INVALID', $path);
            return;
        }
        foreach ($relations as $i => $relation) {
            $p = $path . '.' . $i;
            if (!is_array($relation) || !in_array($relation['type'] ?? null, self::RELATIONS, true)) {
                $issues[] = $this->issue('RELATION_TYPE_INVALID', $p);
                continue;
            }
            foreach (['subject_artifact_id', 'object_artifact_id'] as $field) {
                $id = $relation[$field] ?? null;
                if (!is_string($id) || !isset($knownIds[$id])) $issues[] = $this->issue('RELATION_ENDPOINT_MISSING', $p . '.' . $field);
            }
        }
    }

    private function relation(string $subject, string $object, string $type): array
    {
        return ['subject_artifact_id' => $subject, 'object_artifact_id' => $object, 'type' => $type];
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

    private function issue(string $code, string $path, ?string $detail = null): array
    {
        $issue = ['code' => $code, 'path' => $path];
        if ($detail !== null) $issue['detail'] = $detail;
        return $issue;
    }

    private function report(string $status, array $issues, ?array $result): array
    {
        return [
            'schema_id' => 'ithink.exact-rational-witness-evidence-ledger-report',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'status' => $status,
            'issue_count' => count($issues),
            'issues' => $issues,
            'result' => $result,
            'claims' => [
                'archive_integrity_only' => true,
                'producer_authenticity_proven' => false,
                'trusted_timestamp_proven' => false,
                'worm_storage_proven' => false,
                'execution_authenticity_proven' => false,
                'scientific_truth_established' => false,
                'analysis_authorized' => false,
                'human_review_required' => true,
            ],
        ];
    }
}
