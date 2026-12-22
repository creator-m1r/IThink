<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use Throwable;

/**
 * AL-184 — local artifact byte-integrity and declared lineage audit.
 *
 * A successful checksum comparison establishes byte equality with a recorded
 * digest only. It does not authenticate the recorder, prove measurement
 * authenticity, or establish scientific validity.
 */
final class ArtifactEvidenceVerifier
{
    public const VERSION = 'AL-184-PHP-0.1.0';

    private ArtifactStoreResolver $resolver;

    public function __construct(ArtifactStoreResolver $resolver)
    {
        $this->resolver = $resolver;
    }

    /**
     * Verify artifact references embedded in AL-182 event objects/arrays.
     *
     * Derived artifact references may include:
     *   source_artifact_ids: string[]
     *   derivation: {
     *     software_ref: {id:string, version:string},
     *     workflow_ref: {id:string, version:string},
     *     parameters_sha256: string,
     *     created_by_event_id: string
     *   }
     *
     * @param array $events Ordered AL-182 event objects or associative arrays.
     * @return array Deterministic report; no source event is modified.
     */
    public function verify(array $events, ?string $sourceHeadHash = null): array
    {
        $artifacts = [];
        $violations = [];
        $warnings = [];
        $eventIds = [];
        $artifactReferenceCount = 0;
        $eventCount = count($events);

        if ($sourceHeadHash !== null && preg_match('/^[a-f0-9]{64}$/i', $sourceHeadHash) !== 1) {
            return $this->failure('SOURCE_HEAD_HASH_INVALID');
        }
        if (!array_is_list($events)) {
            return $this->failure('EVENT_COLLECTION_NOT_LIST');
        }
        if ($events === []) {
            $violations[] = $this->issue('EMPTY_EVENT_HISTORY', 0, null, 'Artifact verification requires a non-empty verified event history.');
        }

        foreach ($events as $eventIndex => $event) {
            $eventData = $this->toArray($event);
            if ($eventData === null) {
                $violations[] = $this->issue('EVENT_SHAPE_INVALID', $eventIndex + 1, null, 'Event must be an object or associative array.');
                continue;
            }
            $eventId = $eventData['event_id'] ?? null;
            $eventSequence = is_int($eventData['sequence'] ?? null) && $eventData['sequence'] > 0
                ? $eventData['sequence'] : $eventIndex + 1;
            if (!$this->validIdentifier($eventId)) {
                $violations[] = $this->issue('EVENT_ID_MISSING', $eventSequence, null, 'Every artifact evidence event must carry its stable event_id.');
            }
            if (!$this->nonEmptyString($eventData['event_type'] ?? null)) {
                $violations[] = $this->issue('EVENT_TYPE_MISSING', $eventSequence, $eventId, 'Every artifact evidence event must carry its event_type.');
            }
            if ($this->nonEmptyString($eventId)) {
                if (isset($eventIds[$eventId])) {
                    $violations[] = $this->issue('EVENT_ID_DUPLICATE', $eventSequence, $eventId, 'Event ID occurs more than once in the supplied history.');
                }
                $eventIds[$eventId] = ($eventIds[$eventId] ?? 0) + 1;
            }
            $refs = $eventData['artifact_refs'] ?? [];
            if (!is_array($refs) || ($refs !== [] && !array_is_list($refs))) {
                $violations[] = $this->issue('ARTIFACT_REFERENCE_COLLECTION_INVALID', $eventSequence, $eventData['event_id'] ?? null, 'artifact_refs must be a list.');
                continue;
            }
            foreach ($refs as $refIndex => $refValue) {
                $artifactReferenceCount++;
                $ref = $this->toArray($refValue);
                if ($ref === null) {
                    $violations[] = $this->issue('ARTIFACT_REFERENCE_INVALID', $eventSequence, $eventData['event_id'] ?? null, 'Artifact reference must be an object or associative array.');
                    continue;
                }
                $id = $ref['artifact_id'] ?? null;
                if (!$this->validIdentifier($id)) {
                    $violations[] = $this->issue('ARTIFACT_ID_INVALID', $eventSequence, $eventData['event_id'] ?? null, 'Artifact reference requires a non-empty artifact_id.');
                    continue;
                }
                if (isset($artifacts[$id])) {
                    $violations[] = $this->issue('ARTIFACT_ID_DUPLICATE', $eventSequence, $eventData['event_id'] ?? null, 'Artifact ID occurs more than once in the supplied event history.', [$id]);
                    continue;
                }
                $artifacts[$id] = [
                    'ref' => $ref,
                    'event_id' => $eventData['event_id'] ?? null,
                    'event_type' => $eventData['event_type'] ?? null,
                    'payload' => $this->toArray($eventData['payload'] ?? null) ?? [],
                    'event_sequence' => $eventSequence,
                    'ref_index' => $refIndex,
                ];
            }
        }

        $artifactReports = [];
        foreach ($artifacts as $id => $record) {
            $ref = $record['ref'];
            $artifactReports[$id] = $this->verifyOne((string) $id, $ref, $record['event_sequence'], $record['event_id'], $violations);
        }

        $lineage = $this->verifyLineage($artifacts, $eventIds, $violations, $warnings);
        $hasFailure = false;
        foreach ($artifactReports as $report) {
            if (in_array($report['status'], ['SHA256_MISMATCH', 'BYTE_LENGTH_MISMATCH', 'FILE_CHANGED_DURING_READ', 'LOCATOR_PATH_INVALID', 'LOCATOR_ESCAPES_STORE_ROOT', 'LOCATOR_NOT_REGULAR_FILE'], true)) {
                $hasFailure = true;
            }
        }
        foreach ($violations as $violation) {
            if (in_array($violation['code'], ['ARTIFACT_SHA256_INVALID', 'ARTIFACT_BYTE_LENGTH_INVALID', 'ARTIFACT_MEDIA_TYPE_INVALID', 'ARTIFACT_LOCATOR_INVALID', 'ARTIFACT_ROLE_INVALID', 'ARTIFACT_ID_INVALID', 'ARTIFACT_ID_DUPLICATE', 'DERIVATION_METADATA_INVALID', 'LINEAGE_PARENT_SELF_REFERENCE', 'LINEAGE_PARENT_NOT_PRIOR_EVENT', 'LINEAGE_CYCLE_DETECTED', 'LINEAGE_GRAPH_INVALID', 'LINEAGE_PARENT_LIST_INVALID', 'RAW_ARTIFACT_HAS_PARENTS', 'EVENT_ID_DUPLICATE', 'EVENT_ID_MISSING', 'EVENT_TYPE_MISSING', 'EVENT_SHAPE_INVALID', 'ARTIFACT_REFERENCE_COLLECTION_INVALID', 'ARTIFACT_REFERENCE_INVALID', 'RAW_ARTIFACT_EVENT_TYPE_MISMATCH', 'DERIVED_ARTIFACT_EVENT_TYPE_MISMATCH', 'LINEAGE_ROLE_MISMATCH'], true)) {
                $hasFailure = true;
            }
        }

        $verifiedArtifactCount = count(array_filter($artifactReports, static fn(array $r): bool => $r['status'] === 'BYTE_INTEGRITY_VERIFIED'));
        $byteIntegrityFailureCodes = [
            'ARTIFACT_SHA256_INVALID', 'ARTIFACT_BYTE_LENGTH_INVALID', 'ARTIFACT_MEDIA_TYPE_INVALID',
            'ARTIFACT_LOCATOR_INVALID', 'ARTIFACT_ROLE_INVALID', 'ARTIFACT_ID_INVALID',
            'ARTIFACT_ID_DUPLICATE', 'ARTIFACT_REFERENCE_COLLECTION_INVALID', 'ARTIFACT_REFERENCE_INVALID',
        ];
        $byteIntegrityFailed = false;
        foreach ($violations as $violation) {
            if (in_array($violation['code'], $byteIntegrityFailureCodes, true)) {
                $byteIntegrityFailed = true;
            }
        }
        foreach ($artifactReports as $report) {
            if (in_array($report['status'], ['SHA256_MISMATCH', 'BYTE_LENGTH_MISMATCH', 'FILE_CHANGED_DURING_READ', 'LOCATOR_PATH_INVALID', 'LOCATOR_ESCAPES_STORE_ROOT', 'LOCATOR_NOT_REGULAR_FILE'], true)) {
                $byteIntegrityFailed = true;
            }
        }
        $byteIntegrityStatus = $artifactReferenceCount === 0
            ? 'NOT_ASSESSED'
            : ($byteIntegrityFailed ? 'FAILED'
                : ($verifiedArtifactCount === $artifactReferenceCount ? 'VERIFIED' : 'INCOMPLETE'));
        $lineageInvalidCodes = ['LINEAGE_PARENT_LIST_INVALID', 'RAW_ARTIFACT_HAS_PARENTS', 'LINEAGE_PARENT_SELF_REFERENCE', 'LINEAGE_PARENT_NOT_PRIOR_EVENT', 'LINEAGE_GRAPH_INVALID', 'LINEAGE_ROLE_MISMATCH', 'EVENT_ID_DUPLICATE', 'EVENT_ID_MISSING', 'EVENT_TYPE_MISSING', 'ARTIFACT_ID_DUPLICATE', 'ARTIFACT_ID_INVALID', 'ARTIFACT_ROLE_INVALID', 'ARTIFACT_REFERENCE_INVALID', 'ARTIFACT_REFERENCE_COLLECTION_INVALID', 'EVENT_SHAPE_INVALID', 'RAW_ARTIFACT_EVENT_TYPE_MISMATCH', 'DERIVED_ARTIFACT_EVENT_TYPE_MISMATCH'];
        $lineageInvalid = !$lineage['acyclic'];
        foreach ($violations as $violation) {
            if (in_array($violation['code'], $lineageInvalidCodes, true)) {
                $lineageInvalid = true;
            }
        }
        $lineage['status'] = $artifactReferenceCount === 0
            ? 'NOT_ASSESSED'
            : ($lineageInvalid ? 'INVALID' : ($lineage['incomplete_count'] > 0 ? 'INCOMPLETE' : 'COMPLETE'));

        $missingOrIncomplete = $artifactReports === [];
        if ($artifactReports === []) {
            $warnings[] = ['code' => 'NO_ARTIFACT_REFERENCES', 'message' => 'No artifact references were supplied; byte integrity cannot be assessed.'];
        }
        foreach ($artifactReports as $report) {
            if (!in_array($report['status'], ['BYTE_INTEGRITY_VERIFIED'], true)) {
                $missingOrIncomplete = true;
            }
        }
        if ($lineage['incomplete_count'] > 0) {
            $missingOrIncomplete = true;
        }

        $status = $hasFailure ? 'AL184_FAILED' : ($missingOrIncomplete || $violations !== [] ? 'AL184_INCOMPLETE' : 'AL184_BYTE_INTEGRITY_VERIFIED');

        return [
            'algorithm' => self::VERSION,
            'status' => $status,
            'source_event_count' => $eventCount,
            'source_head_hash' => $sourceHeadHash === null ? null : strtolower($sourceHeadHash),
            'artifact_reference_count' => $artifactReferenceCount,
            'artifact_count' => count($artifactReports),
            'verified_artifact_count' => $verifiedArtifactCount,
            'byte_integrity_status' => $byteIntegrityStatus,
            'artifact_reports' => $artifactReports,
            'lineage' => $lineage,
            'violations' => $violations,
            'warnings' => $warnings,
            'claims' => [
                'byte_integrity_verified' => $byteIntegrityStatus === 'VERIFIED',
                'recorder_authenticity_verified' => false,
                'measurement_authenticity_verified' => false,
                'scientific_validity_verified' => false,
                'independent_reproducibility_verified' => false,
            ],
        ];
    }

    private function verifyOne(string $id, array $ref, int $eventSequence, mixed $eventId, array &$violations): array
    {
        $sha256 = $ref['sha256'] ?? null;
        $byteLength = $ref['byte_length'] ?? null;
        $mediaType = $ref['media_type'] ?? null;
        $locator = $ref['locator'] ?? null;
        $role = $ref['role'] ?? null;
        if (!$this->nonEmptyString($role)) {
            $violations[] = $this->issue('ARTIFACT_ROLE_INVALID', $eventSequence, $eventId, 'Artifact role must be a non-empty trimmed string.', [$id]);
            return $this->artifactReport($id, 'METADATA_INVALID', $ref);
        }
        if (!is_string($sha256) || preg_match('/^[a-f0-9]{64}$/i', $sha256) !== 1) {
            $violations[] = $this->issue('ARTIFACT_SHA256_INVALID', $eventSequence, $eventId, 'Expected SHA-256 must contain exactly 64 hexadecimal characters.', [$id]);
            return $this->artifactReport($id, 'METADATA_INVALID', $ref);
        }
        if (!is_int($byteLength) || $byteLength < 0) {
            $violations[] = $this->issue('ARTIFACT_BYTE_LENGTH_INVALID', $eventSequence, $eventId, 'Expected byte_length must be a non-negative integer.', [$id]);
            return $this->artifactReport($id, 'METADATA_INVALID', $ref);
        }
        if (!is_string($mediaType) || preg_match('~^[A-Za-z0-9!#$&^_.+-]+/[A-Za-z0-9!#$&^_.+-]+$~', $mediaType) !== 1) {
            $violations[] = $this->issue('ARTIFACT_MEDIA_TYPE_INVALID', $eventSequence, $eventId, 'media_type must be a syntactically valid type/subtype token pair.', [$id]);
            return $this->artifactReport($id, 'METADATA_INVALID', $ref);
        }
        if (!$this->nonEmptyString($locator)) {
            $violations[] = $this->issue('ARTIFACT_LOCATOR_INVALID', $eventSequence, $eventId, 'Artifact locator is missing or invalid.', [$id]);
            return $this->artifactReport($id, 'METADATA_INVALID', $ref);
        }

        $resolved = $this->resolver->resolve($locator);
        if ($resolved['status'] !== 'RESOLVED' || !is_string($resolved['path'])) {
            return $this->artifactReport($id, $resolved['status'], $ref);
        }

        $handle = @fopen($resolved['path'], 'rb');
        if ($handle === false) {
            return $this->artifactReport($id, 'FILE_READ_FAILED', $ref);
        }
        try {
            $before = fstat($handle);
            if (!is_array($before)) {
                return $this->artifactReport($id, 'FILE_READ_FAILED', $ref);
            }
            $context = hash_init('sha256');
            $bytesRead = hash_update_stream($context, $handle);
            $actualHash = hash_final($context);
            $after = fstat($handle);
            if (!is_array($after) || $bytesRead === false) {
                return $this->artifactReport($id, 'FILE_READ_FAILED', $ref);
            }
            if ($before['dev'] !== $after['dev'] || $before['ino'] !== $after['ino']
                || $before['size'] !== $after['size'] || $before['mtime'] !== $after['mtime'] || $before['ctime'] !== $after['ctime']
                || $bytesRead !== $after['size']) {
                return $this->artifactReport($id, 'FILE_CHANGED_DURING_READ', $ref);
            }
            if ($bytesRead !== $byteLength) {
                return $this->artifactReport($id, 'BYTE_LENGTH_MISMATCH', $ref, $actualHash, $bytesRead);
            }
            if (!hash_equals(strtolower($sha256), $actualHash)) {
                return $this->artifactReport($id, 'SHA256_MISMATCH', $ref, $actualHash, $bytesRead);
            }
            return $this->artifactReport($id, 'BYTE_INTEGRITY_VERIFIED', $ref, $actualHash, $bytesRead);
        } catch (Throwable) {
            return $this->artifactReport($id, 'FILE_READ_FAILED', $ref);
        } finally {
            fclose($handle);
        }
    }

    private function verifyLineage(array $artifacts, array $eventIds, array &$violations, array &$warnings): array
    {
        $edges = [];
        $incompleteNodes = [];
        $incomplete = 0;
        foreach ($artifacts as $id => $record) {
            $ref = $record['ref'];
            $role = $ref['role'] ?? null;
            $parents = $ref['source_artifact_ids'] ?? [];
            if (!is_array($parents) || ($parents !== [] && !array_is_list($parents))
                || count($parents) !== count(array_unique(array_filter($parents, 'is_string')))) {
                $violations[] = $this->issue('LINEAGE_PARENT_LIST_INVALID', $record['event_sequence'], $record['event_id'], 'source_artifact_ids must be a list of unique string IDs.', [$id]);
                continue;
            }
            if (is_string($role) && str_starts_with($role, 'RAW_') && $record['event_type'] !== 'RAW_ARTIFACT_REGISTERED') {
                $violations[] = $this->issue('RAW_ARTIFACT_EVENT_TYPE_MISMATCH', $record['event_sequence'], $record['event_id'], 'Raw artifact roles must be registered by RAW_ARTIFACT_REGISTERED.', [$id]);
            }
            if ($record['event_type'] === 'RAW_ARTIFACT_REGISTERED') {
                $capture = $this->toArray($record['payload']['capture_context'] ?? null);
                if ($capture === null
                    || !$this->validVersionedRef($capture['equipment_ref'] ?? null)
                    || !$this->validVersionedRef($capture['calibration_ref'] ?? null)
                    || !$this->validVersionedRef($capture['acquisition_software_ref'] ?? null)
                    || !$this->nonEmptyString($capture['capture_method'] ?? null)
                    || !$this->nonEmptyString($capture['operator_id'] ?? null)) {
                    $incomplete++;
                    $incompleteNodes[$id] = true;
                    $warnings[] = [
                        'code' => 'RAW_CAPTURE_CONTEXT_INCOMPLETE',
                        'sequence' => $record['event_sequence'],
                        'event_id' => $record['event_id'],
                        'message' => 'Raw acquisition should identify versioned equipment, calibration and acquisition software, plus capture method and operator.',
                        'related_artifact_ids' => [$id],
                    ];
                }
                if ($parents !== []) {
                    $violations[] = $this->issue('RAW_ARTIFACT_HAS_PARENTS', $record['event_sequence'], $record['event_id'], 'Raw instrument output must not declare upstream derived artifacts.', [$id]);
                }
            }
            $isDerivedRole = is_string($role) && str_starts_with($role, 'DERIVED_');
            if ($isDerivedRole && $record['event_type'] === 'RAW_ARTIFACT_REGISTERED') {
                $violations[] = $this->issue('DERIVED_ARTIFACT_EVENT_TYPE_MISMATCH', $record['event_sequence'], $record['event_id'], 'Derived artifacts cannot be registered as raw instrument output.', [$id]);
            }
            if ($parents !== [] && !$isDerivedRole) {
                $violations[] = $this->issue('LINEAGE_ROLE_MISMATCH', $record['event_sequence'], $record['event_id'], 'Artifacts with source_artifact_ids must use a DERIVED_ role.', [$id]);
            }
            if ($isDerivedRole) {
                $derivation = $this->toArray($ref['derivation'] ?? null);
                if ($parents === [] || $derivation === null
                    || !$this->validVersionedRef($derivation['software_ref'] ?? null)
                    || !$this->validVersionedRef($derivation['workflow_ref'] ?? null)
                    || !$this->validSha256($derivation['parameters_sha256'] ?? null)
                    || !$this->validIdentifier($derivation['created_by_event_id'] ?? null)
                    || $derivation['created_by_event_id'] !== $record['event_id']
                    || ($eventIds[$derivation['created_by_event_id']] ?? 0) !== 1) {
                    $incomplete++;
                    $incompleteNodes[$id] = true;
                    $violations[] = $this->issue('DERIVATION_METADATA_INCOMPLETE', $record['event_sequence'], $record['event_id'], 'Derived artifacts require source_artifact_ids, versioned software/workflow references, parameters_sha256 and created_by_event_id.', [$id]);
                    continue;
                }
                $edges[$id] = $parents;
                foreach ($parents as $parentId) {
                    if (!$this->validIdentifier($parentId) || !isset($artifacts[$parentId])) {
                        $incomplete++;
                        $incompleteNodes[$id] = true;
                        $violations[] = $this->issue('LINEAGE_PARENT_MISSING', $record['event_sequence'], $record['event_id'], 'Every declared parent artifact must be present in the supplied evidence history.', [$id, is_string($parentId) ? $parentId : 'INVALID_PARENT_ID']);
                    } elseif ($parentId === $id) {
                        $violations[] = $this->issue('LINEAGE_PARENT_SELF_REFERENCE', $record['event_sequence'], $record['event_id'], 'Artifact cannot be its own parent.', [$id]);
                    } elseif ($artifacts[$parentId]['event_sequence'] >= $record['event_sequence']) {
                        $violations[] = $this->issue('LINEAGE_PARENT_NOT_PRIOR_EVENT', $record['event_sequence'], $record['event_id'], 'A derived artifact parent must be registered before the derived output event.', [$id, $parentId]);
                    }
                }
            }
        }

        // Reuse the repository's typed AL-195-A41 LineageGraph rather than
        // maintaining a second independent graph/cycle implementation.
        $nodes = [];
        foreach ($artifacts as $id => $_record) {
            $nodes[] = [
                'id' => 'artifact:' . $id,
                'kind' => 'artifact',
                'lineageComplete' => !isset($incompleteNodes[$id]),
            ];
        }
        $graphEdges = [];
        foreach ($edges as $child => $parents) {
            foreach ($parents as $parent) {
                if (is_string($parent) && isset($artifacts[$parent])) {
                    $graphEdges[] = [
                        'from' => 'artifact:' . $parent,
                        'to' => 'artifact:' . $child,
                        'type' => 'DERIVED_FROM',
                    ];
                }
            }
        }

        $cycleCount = 0;
        $lineageReports = [];
        try {
            $graph = new LineageGraph($nodes, $graphEdges);
            foreach (array_keys($artifacts) as $id) {
                $lineageReports[$id] = $graph->ancestorReport('artifact:' . $id);
            }
            $acyclic = true;
        } catch (\InvalidArgumentException $exception) {
            $cycleCount = 1;
            $acyclic = false;
            $violations[] = $this->issue('LINEAGE_GRAPH_INVALID', 0, null, $exception->getMessage());
        }

        if ($incomplete > 0) {
            $warnings[] = ['code' => 'LINEAGE_INCOMPLETE', 'message' => 'One or more declared derivation parents or metadata records are missing.'];
        }
        return [
            'node_count' => count($artifacts),
            'edge_count' => array_sum(array_map('count', $edges)),
            'incomplete_count' => $incomplete,
            'cycle_count' => $cycleCount,
            'acyclic' => $acyclic,
            'edges' => $edges,
            'lineage_reports' => $lineageReports,
        ];
    }

    private function artifactReport(string $id, string $status, array $ref, ?string $actualHash = null, ?int $actualBytes = null): array
    {
        return [
            'artifact_id' => $id,
            'status' => $status,
            'expected_sha256' => $ref['sha256'] ?? null,
            'actual_sha256' => $actualHash,
            'expected_byte_length' => $ref['byte_length'] ?? null,
            'actual_byte_length' => $actualBytes,
            'media_type' => $ref['media_type'] ?? null,
            'locator' => $ref['locator'] ?? null,
            'role' => $ref['role'] ?? null,
        ];
    }

    private function issue(string $code, int $sequence, mixed $eventId, string $message, array $related = []): array
    {
        return ['code' => $code, 'sequence' => $sequence, 'event_id' => $eventId, 'message' => $message, 'related_artifact_ids' => $related];
    }

    private function toArray(mixed $value): ?array
    {
        if (is_array($value)) {
            return $value;
        }
        if (is_object($value)) {
            return get_object_vars($value);
        }
        return null;
    }

    private function validVersionedRef(mixed $value): bool
    {
        $ref = $this->toArray($value);
        return $ref !== null && $this->validIdentifier($ref['id'] ?? null)
            && (is_string($ref['version'] ?? null) || is_int($ref['version'] ?? null))
            && trim((string) $ref['version']) !== ''
            && (string) $ref['version'] === trim((string) $ref['version']);
    }

    private function validSha256(mixed $value): bool
    {
        return is_string($value) && preg_match('/^[a-f0-9]{64}$/i', $value) === 1;
    }

    private function validIdentifier(mixed $value): bool
    {
        return $this->nonEmptyString($value) && strlen($value) <= 200 && !str_contains($value, "\\0");
    }

    private function nonEmptyString(mixed $value): bool
    {
        return is_string($value) && $value !== '' && trim($value) === $value;
    }

    private function failure(string $code): array
    {
        return [
            'algorithm' => self::VERSION,
            'status' => 'AL184_FAILED',
            'source_event_count' => 0,
            'source_head_hash' => null,
            'artifact_reference_count' => 0,
            'artifact_count' => 0,
            'verified_artifact_count' => 0,
            'byte_integrity_status' => 'NOT_ASSESSED',
            'artifact_reports' => [],
            'lineage' => ['status' => 'NOT_ASSESSED', 'node_count' => 0, 'edge_count' => 0, 'incomplete_count' => 0, 'cycle_count' => 0, 'acyclic' => true, 'edges' => [], 'lineage_reports' => []],
            'violations' => [['code' => $code, 'sequence' => null, 'event_id' => null, 'message' => $code, 'related_artifact_ids' => []]],
            'warnings' => [],
            'claims' => [
                'byte_integrity_verified' => false,
                'recorder_authenticity_verified' => false,
                'measurement_authenticity_verified' => false,
                'scientific_validity_verified' => false,
                'independent_reproducibility_verified' => false,
            ],
        ];
    }
}
