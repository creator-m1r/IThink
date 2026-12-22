<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use FilesystemIterator;
use Throwable;

/**
 * AL-185 — deterministic directory-based BagIt 1.0 + RO-Crate 1.2 package.
 *
 * The package is a portable evidence container, not proof of authenticity,
 * scientific validity, or independent reproducibility. It never executes a
 * workflow, resolves network locators, changes the source ledger, or signs a
 * package. The returned directory is an Attached RO-Crate inside a BagIt bag.
 */
final class ResearchObjectPackager
{
    public const VERSION = 'AL-185-PHP-0.1.0';
    private ArtifactStoreResolver $resolver;

    public function __construct(ArtifactStoreResolver $resolver)
    {
        $this->resolver = $resolver;
    }

    /**
     * @param array $events Ordered AL-182 events (objects or associative arrays).
     * @param array $ledgerIntegrity Successful AL-182 verifyIntegrity report.
     * @param array $lifecycleReport AL-183 projection for the same verified head.
     * @param array $artifactReport AL-184 report for the same verified head.
     * @return array Creation result. Incomplete evidence can be packaged as an
     *               explicitly INCOMPLETE research object; failed evidence is rejected.
     */
    public function build(
        array $events,
        array $ledgerIntegrity,
        array $lifecycleReport,
        array $artifactReport,
        string $targetParentDirectory,
        string $packageId,
        array $supplementalPayloads = []
    ): array {
        if (!$this->validPackageId($packageId)) {
            return $this->failure('PACKAGE_ID_INVALID');
        }
        $parent = realpath($targetParentDirectory);
        if ($parent === false || !is_dir($parent) || !is_writable($parent)) {
            return $this->failure('TARGET_PARENT_NOT_WRITABLE');
        }
        if (($ledgerIntegrity['status'] ?? null) !== 'AL182_INTEGRITY_VERIFIED_LOCAL') {
            return $this->failure('AL182_HEAD_NOT_VERIFIED');
        }
        $headHash = $ledgerIntegrity['head_hash'] ?? null;
        if (!is_string($headHash) || preg_match('/^[a-f0-9]{64}$/i', $headHash) !== 1) {
            return $this->failure('AL182_HEAD_HASH_INVALID');
        }
        $experimentId = $ledgerIntegrity['experiment_id'] ?? null;
        if (!is_string($experimentId) || trim($experimentId) === ''
            || ($lifecycleReport['experiment_id'] ?? null) !== $experimentId) {
            return $this->failure('EXPERIMENT_ID_SCOPE_MISMATCH');
        }
        if (!array_is_list($events) || $events === []
            || (isset($ledgerIntegrity['event_count']) && $ledgerIntegrity['event_count'] !== count($events))) {
            return $this->failure('EVENT_HISTORY_SHAPE_OR_COUNT_INVALID');
        }
        foreach ($events as $event) {
            $eventData = $this->toArray($event);
            if ($eventData === null || ($eventData['experiment_id'] ?? null) !== $experimentId) {
                return $this->failure('EVENT_EXPERIMENT_SCOPE_MISMATCH');
            }
        }
        $exportedChain = ExperimentEventLedger::verifyExportedHistory($events, $headHash, $experimentId);
        if ($exportedChain['status'] !== 'AL182_EXPORTED_HISTORY_VERIFIED') {
            return $this->failure('AL182_EXPORTED_HISTORY_INVALID', implode(',', $exportedChain['errors']));
        }
        if (($lifecycleReport['status'] ?? null) !== 'AL183_STATE_VALID'
            || !hash_equals(strtolower($headHash), strtolower((string) ($lifecycleReport['source_head_hash'] ?? '')))) {
            return $this->failure('AL183_PROJECTION_NOT_VALID_OR_NOT_PINNED_TO_HEAD');
        }
        if (!in_array($artifactReport['status'] ?? null, ['AL184_BYTE_INTEGRITY_VERIFIED', 'AL184_INCOMPLETE'], true)
            || !hash_equals(strtolower($headHash), strtolower((string) ($artifactReport['source_head_hash'] ?? '')))
            || ($artifactReport['source_event_count'] ?? null) !== count($events)) {
            return $this->failure('AL184_REPORT_NOT_ACCEPTABLE_OR_NOT_PINNED_TO_HEAD');
        }
        if (!is_array($artifactReport['artifact_reports'] ?? null)) {
            return $this->failure('AL184_ARTIFACT_REPORTS_MISSING');
        }
        if (isset($artifactReport['violations']) && $artifactReport['violations'] !== []) {
            return $this->failure('AL184_HAS_STRUCTURAL_VIOLATIONS');
        }

        $destination = $parent . DIRECTORY_SEPARATOR . $packageId;
        if (file_exists($destination) || is_link($destination)) {
            return $this->failure('PACKAGE_DESTINATION_ALREADY_EXISTS');
        }
        $stage = $parent . DIRECTORY_SEPARATOR . '.' . $packageId . '.stage.' . bin2hex(random_bytes(8));
        if (!mkdir($stage, 0700)) {
            return $this->failure('STAGING_DIRECTORY_CREATE_FAILED');
        }
        $this->activeStage = $stage;

        try {
            $dataDirectory = $stage . DIRECTORY_SEPARATOR . 'data';
            $artifactDirectory = $dataDirectory . DIRECTORY_SEPARATOR . 'artifacts';
            if (!mkdir($dataDirectory, 0700) || !mkdir($artifactDirectory, 0700)) {
                throw new \RuntimeException('PACKAGE_DATA_DIRECTORY_CREATE_FAILED');
            }

            $artifactRefs = $this->collectArtifactRefs($events);
            if ($artifactRefs['status'] !== 'OK') {
                throw new \RuntimeException($artifactRefs['status']);
            }

            $included = [];
            $omitted = [];
            foreach ($artifactRefs['items'] as $index => $item) {
                $id = $item['artifact_id'];
                $report = $artifactReport['artifact_reports'][$id] ?? null;
                if (!is_array($report)) {
                    $omitted[] = ['artifact_id' => $id, 'status' => 'AL184_REPORT_ENTRY_MISSING'];
                    continue;
                }
                if (($report['status'] ?? null) !== 'BYTE_INTEGRITY_VERIFIED') {
                    $omitted[] = ['artifact_id' => $id, 'status' => (string) ($report['status'] ?? 'STATUS_MISSING')];
                    continue;
                }
                $expectedHash = $item['ref']['sha256'] ?? null;
                $expectedLength = $item['ref']['byte_length'] ?? null;
                if (!is_string($expectedHash) || preg_match('/^[a-f0-9]{64}$/i', $expectedHash) !== 1
                    || !is_int($expectedLength) || $expectedLength < 0
                    || ($report['expected_sha256'] ?? null) !== $expectedHash
                    || ($report['expected_byte_length'] ?? null) !== $expectedLength
                    || ($report['locator'] ?? null) !== ($item['ref']['locator'] ?? null)
                    || ($report['media_type'] ?? null) !== ($item['ref']['media_type'] ?? null)
                    || ($report['role'] ?? null) !== ($item['ref']['role'] ?? null)
                    || !hash_equals(strtolower($expectedHash), strtolower((string) ($report['actual_sha256'] ?? '')))
                    || ($report['actual_byte_length'] ?? null) !== $expectedLength) {
                    throw new \RuntimeException('AL184_REPORT_AND_EVENT_ARTIFACT_REFERENCE_DISAGREE:' . $id);
                }

                $relative = sprintf('data/artifacts/artifact-%06d.bin', $index + 1);
                $target = $stage . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
                $copy = $this->copyAndVerify($item['ref'], $target);
                if ($copy['status'] !== 'COPIED_AND_VERIFIED') {
                    throw new \RuntimeException($copy['status'] . ':' . $id);
                }
                $included[] = [
                    'artifact_id' => $id,
                    'event_id' => $item['event_id'],
                    'event_sequence' => $item['event_sequence'],
                    'path' => $relative,
                    'sha256' => $copy['sha256'],
                    'sha512' => $copy['sha512'],
                    'byte_length' => $copy['byte_length'],
                    'media_type' => $item['ref']['media_type'] ?? 'application/octet-stream',
                    'role' => $item['ref']['role'] ?? 'UNSPECIFIED',
                    'source_artifact_ids' => $item['ref']['source_artifact_ids'] ?? [],
                ];
            }

            $allArtifactsIncluded = count($included) === count($artifactRefs['items']) && $omitted === [];
            $evidenceComplete = ($artifactReport['status'] ?? null) === 'AL184_BYTE_INTEGRITY_VERIFIED'
                && ($artifactReport['lineage']['status'] ?? null) === 'COMPLETE'
                && $allArtifactsIncluded
                && $artifactRefs['items'] !== [];
            $packageStatus = $evidenceComplete ? 'COMPLETE' : 'INCOMPLETE';

            $this->writeJson($dataDirectory . DIRECTORY_SEPARATOR . 'experiment-events.json', [
                'format' => 'ithink-al182-event-history-v1',
                'experiment_id' => $experimentId,
                'source_head_hash' => strtolower($headHash),
                'events' => $events,
            ]);
            $this->writeJson($dataDirectory . DIRECTORY_SEPARATOR . 'lifecycle-projection.json', $lifecycleReport);
            $this->writeJson($dataDirectory . DIRECTORY_SEPARATOR . 'artifact-evidence-report.json', $artifactReport);

            $supplementalSupportFiles = [];
            $supplementalMetadata = [];
            foreach ($supplementalPayloads as $relativePath => $payload) {
                if (!is_string($relativePath)
                    || preg_match('#^data/supplemental/[A-Za-z0-9][A-Za-z0-9._-]*\\.json$#', $relativePath) !== 1
                    || !is_array($payload)
                    || in_array($relativePath, $supplementalSupportFiles, true)) {
                    throw new \\RuntimeException('SUPPLEMENTAL_PAYLOAD_PATH_OR_SHAPE_INVALID');
                }
                $supplementalDirectory = $dataDirectory . DIRECTORY_SEPARATOR . 'supplemental';
                if (!is_dir($supplementalDirectory) && !mkdir($supplementalDirectory, 0700)) {
                    throw new \\RuntimeException('SUPPLEMENTAL_DIRECTORY_CREATE_FAILED');
                }
                $target = $stage . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
                $this->writeJson($target, $payload);
                $digest = hash_file('sha256', $target);
                if (!is_string($digest)) {
                    throw new \\RuntimeException('SUPPLEMENTAL_PAYLOAD_HASH_FAILED');
                }
                $supplementalSupportFiles[] = $relativePath;
                $supplementalMetadata[] = ['path' => $relativePath, 'sha256' => $digest];
            }

            $packageReport = [
                'algorithm' => self::VERSION,
                'package_id' => $packageId,
                'experiment_id' => $experimentId,
                'package_status' => $packageStatus,
                'container_format' => 'BagIt 1.0',
                'metadata_format' => 'RO-Crate 1.2',
                'source_head_hash' => strtolower($headHash),
                'source_event_count' => count($events),
                'source_checks' => [
                    'al182' => 'AL182_INTEGRITY_VERIFIED_LOCAL',
                    'al183' => 'AL183_STATE_VALID',
                    'al184' => $artifactReport['status'],
                    'al184_lineage' => $artifactReport['lineage']['status'] ?? 'NOT_REPORTED',
                ],
                'coverage' => [
                    'event_history' => 'INCLUDED_AND_HASH_CHAIN_VERIFIED',
                    'lifecycle_projection' => 'INCLUDED_AND_HEAD_PINNED',
                    'artifact_evidence_report' => 'INCLUDED_AND_HEAD_PINNED',
                    'registered_artifact_refs' => $artifactRefs['items'] === [] ? 'NO_ARTIFACT_REFS_REGISTERED' : ($allArtifactsIncluded ? 'ALL_VERIFIED_REFS_INCLUDED' : 'SOME_REFS_OMITTED'),
                    'protocol_and_hypothesis_documents' => 'REFERENCE_ONLY_UNLESS_REGISTERED_AS_ARTIFACTS',
                    'software_workflow_and_environment_dependencies' => 'REFERENCE_ONLY_UNLESS_REGISTERED_AS_ARTIFACTS',
                    'calibration_and_equipment_records' => 'REFERENCE_ONLY_UNLESS_REGISTERED_AS_ARTIFACTS',
                    'supplemental_payloads' => $supplementalMetadata === [] ? 'NONE' : 'INCLUDED_AND_BAGIT_HASHED',
                ],
                'supplemental_payloads' => $supplementalMetadata,
                'included_artifacts' => $included,
                'omitted_artifacts' => $omitted,
                'claims' => [
                    'bag_payload_fixity_verified' => false,
                    'source_event_history_integrity_verified' => true,
                    'experimental_lifecycle_sequence_valid' => true,
                    'artifact_byte_integrity_verified' => ($artifactReport['byte_integrity_status'] ?? null) === 'VERIFIED',
                    'scientific_validity_verified' => false,
                    'measurement_authenticity_verified' => false,
                    'independent_reproducibility_verified' => false,
                    'workflow_reexecuted' => false,
                    'package_authenticity_verified' => false,
                ],
                'limitations' => [
                    'The package records evidence and declared provenance; it does not prove that recorded actors, instruments or measurements are authentic.',
                    'A valid BagIt manifest verifies package file fixity only; it does not establish scientific validity.',
                    'Protocol/hypothesis documents and software, workflow, calibration or environment dependencies are not dereferenced automatically; they are embedded only when registered as AL-182 artifact refs.',
                    'No workflow, analysis, instrument action or network fetch is executed during packaging.',
                    'No digital signature, trusted timestamp, external checkpoint or privileged-administrator resistance is provided.',
                    'An INCOMPLETE package can be a valid BagIt container while the underlying research object remains incomplete.',
                ],
            ];
            $this->writeJson($dataDirectory . DIRECTORY_SEPARATOR . 'package-report.json', $packageReport);

            $roCrate = $this->buildRoCrate($packageId, $packageStatus, $included, [
                'data/experiment-events.json',
                'data/lifecycle-projection.json',
                'data/artifact-evidence-report.json',
                'data/package-report.json',
                ...$supplementalSupportFiles,
            ]);
            $this->writeJson($stage . DIRECTORY_SEPARATOR . 'ro-crate-metadata.json', $roCrate);

            $this->writeText($stage . DIRECTORY_SEPARATOR . 'bagit.txt',
                "BagIt-Version: 1.0\nTag-File-Character-Encoding: UTF-8\n");
            $this->writeText($stage . DIRECTORY_SEPARATOR . 'bag-info.txt',
                "External-Identifier: " . $packageId . "\n"
                . "Bag-Software-Agent: IThink " . self::VERSION . "\n"
                . "Source-Event-Head-SHA256: " . strtolower($headHash) . "\n");

            $payloadFiles = $this->listPayloadFiles($dataDirectory);
            if ($payloadFiles === []) {
                throw new \RuntimeException('EMPTY_PAYLOAD_NOT_SUPPORTED_BY_AL185_PROFILE');
            }
            $this->writeManifest($stage, $payloadFiles, 'sha256');
            $this->writeManifest($stage, $payloadFiles, 'sha512');
            $tagFiles = [
                'bagit.txt',
                'bag-info.txt',
                'manifest-sha256.txt',
                'manifest-sha512.txt',
                'ro-crate-metadata.json',
            ];
            $this->writeTagManifest($stage, $tagFiles);
            $verification = self::verifyPackage($stage);
            if ($verification['status'] !== 'AL185_PACKAGE_VALID') {
                throw new \RuntimeException('SELF_VALIDATION_FAILED:' . implode(',', $verification['errors']));
            }
            if (!rename($stage, $destination)) {
                throw new \RuntimeException('PACKAGE_ATOMIC_PUBLISH_FAILED');
            }

            return [
                'status' => $packageStatus === 'COMPLETE' ? 'AL185_PACKAGE_CREATED' : 'AL185_INCOMPLETE_PACKAGE_CREATED',
                'package_id' => $packageId,
                'package_path' => $destination,
                'package_status' => $packageStatus,
                'source_head_hash' => strtolower($headHash),
                'included_artifact_count' => count($included),
                'omitted_artifact_count' => count($omitted),
                'verification' => $verification,
            ];
        } catch (Throwable $error) {
            $this->activeStage = null;
            $this->removeTree($stage);
            return $this->failure('PACKAGE_BUILD_FAILED', $error->getMessage());
        }
    }

    /**
     * Verify this AL-185 BagIt profile without consulting the source database.
     * It checks exact payload coverage, SHA-256/SHA-512 payload manifests,
     * tag-manifest coverage, BagIt declaration and minimum RO-Crate graph shape.
     */
    public static function verifyPackage(string $packageDirectory): array
    {
        $root = realpath($packageDirectory);
        if ($root === false || !is_dir($root)) {
            return self::verificationFailure('PACKAGE_DIRECTORY_NOT_FOUND');
        }
        $errors = [];
        try {
            $inventory = self::inventory($root);
            if ($inventory['errors'] !== []) {
                return self::verificationFailure(...$inventory['errors']);
            }
            $files = $inventory['files'];
            $expectedBagit = "BagIt-Version: 1.0\nTag-File-Character-Encoding: UTF-8\n";
            if (($files['bagit.txt'] ?? null) === null
                || file_get_contents($root . DIRECTORY_SEPARATOR . 'bagit.txt') !== $expectedBagit) {
                $errors[] = 'BAGIT_DECLARATION_INVALID';
            }
            if (!isset($files['data']) && !isset($files['data/experiment-events.json'])) {
                $errors[] = 'PAYLOAD_DIRECTORY_OR_EVENT_HISTORY_MISSING';
            }

            $payloadFiles = [];
            foreach (array_keys($files) as $relative) {
                if (str_starts_with($relative, 'data/')) {
                    $payloadFiles[] = $relative;
                }
            }
            sort($payloadFiles, SORT_STRING);
            foreach ([
                'data/experiment-events.json',
                'data/lifecycle-projection.json',
                'data/artifact-evidence-report.json',
                'data/package-report.json',
            ] as $requiredPayload) {
                if (!isset($files[$requiredPayload])) {
                    $errors[] = 'REQUIRED_EVIDENCE_PAYLOAD_MISSING:' . $requiredPayload;
                }
            }
            foreach (['sha256', 'sha512'] as $algorithm) {
                $manifestName = 'manifest-' . $algorithm . '.txt';
                if (!isset($files[$manifestName])) {
                    $errors[] = 'PAYLOAD_MANIFEST_MISSING:' . $algorithm;
                    continue;
                }
                $parsed = self::parseManifest((string) file_get_contents($root . DIRECTORY_SEPARATOR . $manifestName), 'data/');
                if ($parsed['errors'] !== []) {
                    foreach ($parsed['errors'] as $error) {
                        $errors[] = $manifestName . ':' . $error;
                    }
                    continue;
                }
                $listed = array_keys($parsed['entries']);
                sort($listed, SORT_STRING);
                if ($listed !== $payloadFiles) {
                    $errors[] = 'PAYLOAD_MANIFEST_COVERAGE_MISMATCH:' . $algorithm;
                }
                foreach ($parsed['entries'] as $relative => $expected) {
                    $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
                    if (!is_file($path)) {
                        $errors[] = 'PAYLOAD_FILE_MISSING:' . $relative;
                        continue;
                    }
                    $actual = hash_file($algorithm, $path);
                    if (!is_string($actual) || !hash_equals(strtolower($expected), strtolower($actual))) {
                        $errors[] = 'PAYLOAD_DIGEST_MISMATCH:' . $relative;
                    }
                }
            }

            $tagName = 'tagmanifest-sha256.txt';
            $requiredTags = ['bagit.txt', 'bag-info.txt', 'manifest-sha256.txt', 'manifest-sha512.txt', 'ro-crate-metadata.json'];
            if (!isset($files[$tagName])) {
                $errors[] = 'TAG_MANIFEST_MISSING';
            } else {
                $parsed = self::parseManifest((string) file_get_contents($root . DIRECTORY_SEPARATOR . $tagName), '');
                if ($parsed['errors'] !== []) {
                    foreach ($parsed['errors'] as $error) {
                        $errors[] = 'TAG_MANIFEST:' . $error;
                    }
                }
                $listed = array_keys($parsed['entries']);
                sort($listed, SORT_STRING);
                $expected = $requiredTags;
                sort($expected, SORT_STRING);
                if ($listed !== $expected) {
                    $errors[] = 'TAG_MANIFEST_COVERAGE_MISMATCH';
                }
                foreach ($parsed['entries'] as $relative => $digest) {
                    $path = $root . DIRECTORY_SEPARATOR . $relative;
                    if (!is_file($path)) {
                        $errors[] = 'TAG_FILE_MISSING:' . $relative;
                        continue;
                    }
                    $actual = hash_file('sha256', $path);
                    if (!is_string($actual) || !hash_equals(strtolower($digest), strtolower($actual))) {
                        $errors[] = 'TAG_DIGEST_MISMATCH:' . $relative;
                    }
                }
            }

            $cratePath = $root . DIRECTORY_SEPARATOR . 'ro-crate-metadata.json';
            if (!is_file($cratePath)) {
                $errors[] = 'RO_CRATE_METADATA_MISSING';
            } else {
                $crate = json_decode((string) file_get_contents($cratePath), true);
                if (!is_array($crate)
                    || ($crate['@context'] ?? null) !== 'https://w3id.org/ro/crate/1.2/context'
                    || !is_array($crate['@graph'] ?? null)
                    || !array_is_list($crate['@graph'])
                    || array_filter($crate['@graph'], static fn(mixed $entity): bool => !is_array($entity)) !== []) {
                    $errors[] = 'RO_CRATE_METADATA_SHAPE_INVALID';
                } else {
                    $ids = array_column($crate['@graph'], '@id');
                    if (!in_array('./', $ids, true) || !in_array('ro-crate-metadata.json', $ids, true)) {
                        $errors[] = 'RO_CRATE_ROOT_OR_DESCRIPTOR_MISSING';
                    } elseif (count($ids) !== count(array_unique($ids))) {
                        $errors[] = 'RO_CRATE_ENTITY_ID_DUPLICATE';
                    } else {
                        $rootEntity = null;
                        foreach ($crate['@graph'] as $entity) {
                            if (($entity['@id'] ?? null) === './') {
                                $rootEntity = $entity;
                                break;
                            }
                        }
                        $hasPartIds = [];
                        $hasParts = $rootEntity['hasPart'] ?? [];
                        if (!is_array($hasParts) || !array_is_list($hasParts)) {
                            $errors[] = 'RO_CRATE_HASPART_SHAPE_INVALID';
                            $hasParts = [];
                        }
                        foreach ($hasParts as $part) {
                            if (is_array($part) && is_string($part['@id'] ?? null)) {
                                $hasPartIds[] = $part['@id'];
                            } else {
                                $errors[] = 'RO_CRATE_HASPART_ENTRY_INVALID';
                            }
                        }
                        foreach ($payloadFiles as $payloadFile) {
                            if (!in_array($payloadFile, $hasPartIds, true) || !in_array($payloadFile, $ids, true)) {
                                $errors[] = 'RO_CRATE_PAYLOAD_ENTITY_MISSING:' . $payloadFile;
                            }
                        }
                        $sortedHasPartIds = array_values(array_unique($hasPartIds));
                        sort($sortedHasPartIds, SORT_STRING);
                        if ($sortedHasPartIds !== $payloadFiles) {
                            $errors[] = 'RO_CRATE_HASPART_COVERAGE_MISMATCH';
                        }
                    }
                }
            }

            $evidencePaths = [
                'data/experiment-events.json' => 'events',
                'data/lifecycle-projection.json' => 'lifecycle',
                'data/artifact-evidence-report.json' => 'artifacts',
                'data/package-report.json' => 'package',
            ];
            $decodedEvidence = [];
            foreach ($evidencePaths as $relative => $key) {
                if (!isset($files[$relative])) {
                    continue;
                }
                $decoded = $key === 'events'
                    ? json_decode((string) file_get_contents($files[$relative]))
                    : json_decode((string) file_get_contents($files[$relative]), true);
                if (($key === 'events' && !is_object($decoded))
                    || ($key !== 'events' && !is_array($decoded))) {
                    $errors[] = 'EVIDENCE_JSON_INVALID:' . $relative;
                } else {
                    $decodedEvidence[$key] = $decoded;
                }
            }
            if (count($decodedEvidence) === 4) {
                $eventEnvelope = is_object($decodedEvidence['events']) ? get_object_vars($decodedEvidence['events']) : $decodedEvidence['events'];
                $lifecycle = $decodedEvidence['lifecycle'];
                $artifactEvidence = $decodedEvidence['artifacts'];
                $package = $decodedEvidence['package'];
                $sourceHead = $package['source_head_hash'] ?? null;
                $experimentId = $package['experiment_id'] ?? null;
                $eventList = $eventEnvelope['events'] ?? null;
                if (!is_string($sourceHead) || preg_match('/^[a-f0-9]{64}$/i', $sourceHead) !== 1
                    || !is_string($experimentId) || !is_array($eventList) || !array_is_list($eventList)
                    || ($eventEnvelope['source_head_hash'] ?? null) !== $sourceHead
                    || ($eventEnvelope['experiment_id'] ?? null) !== $experimentId
                    || ($package['source_event_count'] ?? null) !== count($eventList)
                    || ($package['container_format'] ?? null) !== 'BagIt 1.0'
                    || ($package['metadata_format'] ?? null) !== 'RO-Crate 1.2') {
                    $errors[] = 'PACKAGE_EVENT_ENVELOPE_INVALID';
                }
                foreach ($eventList ?? [] as $event) {
                    $eventData = is_object($event) ? get_object_vars($event) : $event;
                    if (!is_array($eventData) || ($eventData['experiment_id'] ?? null) !== $experimentId) {
                        $errors[] = 'PACKAGE_EVENT_EXPERIMENT_SCOPE_MISMATCH';
                        break;
                    }
                }
                $exportedChain = is_array($eventList)
                    ? ExperimentEventLedger::verifyExportedHistory($eventList, (string) $sourceHead, (string) $experimentId)
                    : ['status' => 'AL182_EXPORTED_HISTORY_INVALID', 'errors' => ['EVENT_LIST_INVALID']];
                if ($exportedChain['status'] !== 'AL182_EXPORTED_HISTORY_VERIFIED') {
                    $errors[] = 'PACKAGE_EXPORTED_EVENT_CHAIN_INVALID';
                }
                if (($lifecycle['status'] ?? null) !== 'AL183_STATE_VALID'
                    || ($lifecycle['source_head_hash'] ?? null) !== $sourceHead
                    || ($lifecycle['experiment_id'] ?? null) !== $experimentId) {
                    $errors[] = 'PACKAGE_LIFECYCLE_HEAD_OR_SCOPE_MISMATCH';
                }
                if (!in_array($artifactEvidence['status'] ?? null, ['AL184_BYTE_INTEGRITY_VERIFIED', 'AL184_INCOMPLETE'], true)
                    || ($artifactEvidence['source_head_hash'] ?? null) !== $sourceHead
                    || ($artifactEvidence['source_event_count'] ?? null) !== count($eventList ?? [])) {
                    $errors[] = 'PACKAGE_ARTIFACT_REPORT_HEAD_MISMATCH';
                }
                if (($package['source_checks']['al182'] ?? null) !== 'AL182_INTEGRITY_VERIFIED_LOCAL'
                    || ($package['source_checks']['al183'] ?? null) !== 'AL183_STATE_VALID'
                    || ($package['source_checks']['al184'] ?? null) !== ($artifactEvidence['status'] ?? null)
                    || ($package['source_checks']['al184_lineage'] ?? null) !== ($artifactEvidence['lineage']['status'] ?? null)) {
                    $errors[] = 'PACKAGE_SOURCE_CHECK_SUMMARY_MISMATCH';
                }
                $coverage = $package['coverage'] ?? [];
                if (!is_array($coverage)
                    || !in_array($coverage['protocol_and_hypothesis_documents'] ?? null, ['REFERENCE_ONLY_UNLESS_REGISTERED_AS_ARTIFACTS'], true)
                    || !in_array($coverage['software_workflow_and_environment_dependencies'] ?? null, ['REFERENCE_ONLY_UNLESS_REGISTERED_AS_ARTIFACTS'], true)
                    || !in_array($coverage['calibration_and_equipment_records'] ?? null, ['REFERENCE_ONLY_UNLESS_REGISTERED_AS_ARTIFACTS'], true)) {
                    $errors[] = 'PACKAGE_COVERAGE_SCOPE_INVALID';
                }
                if (($artifactEvidence['violations'] ?? []) !== []) {
                    $errors[] = 'PACKAGE_AL184_STRUCTURAL_VIOLATIONS_PRESENT';
                }
                $artifactReportEntries = $artifactEvidence['artifact_reports'] ?? [];
                if (!is_array($artifactReportEntries)) {
                    $errors[] = 'PACKAGE_AL184_ARTIFACT_REPORT_MAP_INVALID';
                    $artifactReportEntries = [];
                }
                $referenceIds = [];
                foreach ($eventList ?? [] as $event) {
                    $eventData = is_object($event) ? get_object_vars($event) : $event;
                    if (!is_array($eventData)) {
                        continue;
                    }
                    $refs = $eventData['artifact_refs'] ?? [];
                    if (!is_array($refs) || ($refs !== [] && !array_is_list($refs))) {
                        $errors[] = 'PACKAGE_EVENT_ARTIFACT_REFS_INVALID';
                        continue;
                    }
                    foreach ($refs as $refValue) {
                        $ref = is_object($refValue) ? get_object_vars($refValue) : $refValue;
                        if (!is_array($ref) || !is_string($ref['artifact_id'] ?? null)
                            || isset($referenceIds[$ref['artifact_id']])) {
                            $errors[] = 'PACKAGE_ARTIFACT_REFERENCE_ID_INVALID_OR_DUPLICATE';
                            continue;
                        }
                        $referenceIds[$ref['artifact_id']] = $ref;
                    }
                }
                $included = $package['included_artifacts'] ?? [];
                $omitted = $package['omitted_artifacts'] ?? [];
                if (!is_array($included) || !array_is_list($included) || !is_array($omitted) || !array_is_list($omitted)
                    || count($included) + count($omitted) !== count($referenceIds)) {
                    $errors[] = 'PACKAGE_ARTIFACT_COVERAGE_MISMATCH';
                } else {
                    $coveredIds = [];
                    foreach ($included as $item) {
                        if (!is_array($item)) {
                            $errors[] = 'PACKAGE_INCLUDED_ARTIFACT_SHAPE_INVALID';
                            continue;
                        }
                        $id = $item['artifact_id'] ?? null;
                        $relative = $item['path'] ?? null;
                        if (!is_string($id) || !isset($referenceIds[$id]) || isset($coveredIds[$id])
                            || !is_string($relative) || !str_starts_with($relative, 'data/artifacts/')
                            || !isset($files[$relative])) {
                            $errors[] = 'PACKAGE_INCLUDED_ARTIFACT_INVALID';
                            continue;
                        }
                        $coveredIds[$id] = true;
                        $expectedRef = $referenceIds[$id];
                        $evidenceEntry = $artifactReportEntries[$id] ?? null;
                        if (!is_array($evidenceEntry) || ($evidenceEntry['status'] ?? null) !== 'BYTE_INTEGRITY_VERIFIED') {
                            $errors[] = 'PACKAGE_INCLUDED_ARTIFACT_NOT_VERIFIED_BY_AL184:' . $id;
                        }
                        if (!is_string($item['sha256'] ?? null) || !is_string($expectedRef['sha256'] ?? null)
                            || !hash_equals(strtolower($item['sha256']), strtolower($expectedRef['sha256']))
                            || ($item['byte_length'] ?? null) !== ($expectedRef['byte_length'] ?? null)
                            || ($item['media_type'] ?? null) !== ($expectedRef['media_type'] ?? null)
                            || ($item['role'] ?? null) !== ($expectedRef['role'] ?? null)
                            || !is_string($evidenceEntry['expected_sha256'] ?? null)
                            || !hash_equals(strtolower($evidenceEntry['expected_sha256']), strtolower($expectedRef['sha256']))
                            || ($evidenceEntry['expected_byte_length'] ?? null) !== ($expectedRef['byte_length'] ?? null)
                            || ($evidenceEntry['locator'] ?? null) !== ($expectedRef['locator'] ?? null)
                            || ($evidenceEntry['media_type'] ?? null) !== ($expectedRef['media_type'] ?? null)
                            || ($evidenceEntry['role'] ?? null) !== ($expectedRef['role'] ?? null)
                            || ($evidenceEntry['actual_sha256'] ?? null) !== ($item['sha256'] ?? null)
                            || ($evidenceEntry['actual_byte_length'] ?? null) !== ($item['byte_length'] ?? null)
                            || hash_file('sha256', $files[$relative]) !== ($item['sha256'] ?? null)
                            || filesize($files[$relative]) !== ($item['byte_length'] ?? null)) {
                            $errors[] = 'PACKAGE_INCLUDED_ARTIFACT_METADATA_MISMATCH:' . $id;
                        }
                    }
                    foreach ($omitted as $item) {
                        if (!is_array($item)) {
                            $errors[] = 'PACKAGE_OMITTED_ARTIFACT_SHAPE_INVALID';
                            continue;
                        }
                        $id = $item['artifact_id'] ?? null;
                        if (!is_string($id) || !isset($referenceIds[$id]) || isset($coveredIds[$id])) {
                            $errors[] = 'PACKAGE_OMITTED_ARTIFACT_INVALID';
                            continue;
                        }
                        $evidenceEntry = $artifactReportEntries[$id] ?? null;
                        if (is_array($evidenceEntry) && ($evidenceEntry['status'] ?? null) === 'BYTE_INTEGRITY_VERIFIED') {
                            $errors[] = 'PACKAGE_OMITTED_ARTIFACT_WAS_VERIFIED:' . $id;
                        }
                        $coveredIds[$id] = true;
                    }
                    if (count($coveredIds) !== count($referenceIds)) {
                        $errors[] = 'PACKAGE_ARTIFACT_ID_COVERAGE_MISMATCH';
                    }
                }
                $expectedArtifactCoverage = count($referenceIds) === 0
                    ? 'NO_ARTIFACT_REFS_REGISTERED'
                    : (is_array($included) && count($included) === count($referenceIds)
                        && is_array($omitted) && $omitted === []
                        ? 'ALL_VERIFIED_REFS_INCLUDED' : 'SOME_REFS_OMITTED');
                if (($coverage['registered_artifact_refs'] ?? null) !== $expectedArtifactCoverage) {
                    $errors[] = 'PACKAGE_ARTIFACT_COVERAGE_SUMMARY_MISMATCH';
                }
                $expectedPayloadPaths = [
                    'data/experiment-events.json',
                    'data/lifecycle-projection.json',
                    'data/artifact-evidence-report.json',
                    'data/package-report.json',
                ];
                foreach ($included as $item) {
                    if (is_array($item) && is_string($item['path'] ?? null)) {
                        $expectedPayloadPaths[] = $item['path'];
                    }
                }
                sort($expectedPayloadPaths, SORT_STRING);
                if ($expectedPayloadPaths !== $payloadFiles) {
                    $errors[] = 'PACKAGE_PAYLOAD_SET_DIFFERS_FROM_EVIDENCE_INVENTORY';
                }

                $packageStatus = $package['package_status'] ?? null;
                $shouldBeComplete = ($artifactEvidence['status'] ?? null) === 'AL184_BYTE_INTEGRITY_VERIFIED'
                    && ($artifactEvidence['lineage']['status'] ?? null) === 'COMPLETE'
                    && count($referenceIds) > 0
                    && is_array($included) && count($included) === count($referenceIds)
                    && is_array($omitted) && $omitted === [];
                if (($packageStatus === 'COMPLETE') !== $shouldBeComplete
                    || !in_array($packageStatus, ['COMPLETE', 'INCOMPLETE'], true)) {
                    $errors[] = 'PACKAGE_COMPLETENESS_STATUS_MISMATCH';
                }
                $claims = $package['claims'] ?? [];
                if (!is_array($claims)
                    || ($claims['source_event_history_integrity_verified'] ?? null) !== true
                    || ($claims['experimental_lifecycle_sequence_valid'] ?? null) !== true
                    || ($claims['artifact_byte_integrity_verified'] ?? null) !== (($artifactEvidence['byte_integrity_status'] ?? null) === 'VERIFIED')
                    || ($claims['scientific_validity_verified'] ?? null) !== false
                    || ($claims['measurement_authenticity_verified'] ?? null) !== false
                    || ($claims['independent_reproducibility_verified'] ?? null) !== false
                    || ($claims['workflow_reexecuted'] ?? null) !== false
                    || ($claims['package_authenticity_verified'] ?? null) !== false) {
                    $errors[] = 'PACKAGE_CLAIM_BOUNDARY_INVALID';
                }
            }

            $allowedRootFiles = array_fill_keys([
                'bagit.txt', 'bag-info.txt', 'manifest-sha256.txt', 'manifest-sha512.txt',
                'tagmanifest-sha256.txt', 'ro-crate-metadata.json',
            ], true);
            foreach (array_keys($files) as $relative) {
                if (!str_starts_with($relative, 'data/') && !isset($allowedRootFiles[$relative])) {
                    $errors[] = 'UNEXPECTED_PACKAGE_FILE:' . $relative;
                }
            }
            return [
                'status' => $errors === [] ? 'AL185_PACKAGE_VALID' : 'AL185_PACKAGE_INVALID',
                'payload_file_count' => count($payloadFiles),
                'tag_file_count' => count($requiredTags),
                'errors' => $errors,
                'claims' => [
                    'payload_fixity_verified' => $errors === [],
                    'package_authenticity_verified' => false,
                    'scientific_validity_verified' => false,
                    'independent_reproducibility_verified' => false,
                ],
            ];
        } catch (Throwable $error) {
            return self::verificationFailure('PACKAGE_VERIFICATION_EXCEPTION:' . $error->getMessage());
        }
    }

    private function copyAndVerify(array $ref, string $target): array
    {
        $resolved = $this->resolver->resolve((string) ($ref['locator'] ?? ''));
        if (($resolved['status'] ?? null) !== 'RESOLVED' || !is_string($resolved['path'] ?? null)) {
            return ['status' => 'SOURCE_LOCATOR_NOT_RESOLVED'];
        }
        $input = @fopen($resolved['path'], 'rb');
        if ($input === false) {
            return ['status' => 'SOURCE_OPEN_FAILED'];
        }
        $output = @fopen($target, 'xb');
        if ($output === false) {
            fclose($input);
            return ['status' => 'PACKAGE_FILE_CREATE_FAILED'];
        }
        try {
            $before = fstat($input);
            if (!is_array($before)) {
                return ['status' => 'SOURCE_STAT_FAILED'];
            }
            $sha256 = hash_init('sha256');
            $sha512 = hash_init('sha512');
            $total = 0;
            while (!feof($input)) {
                $chunk = fread($input, 1048576);
                if ($chunk === false) {
                    return ['status' => 'SOURCE_READ_FAILED'];
                }
                if ($chunk === '') {
                    if (!feof($input)) {
                        return ['status' => 'SOURCE_READ_STALLED'];
                    }
                    break;
                }
                hash_update($sha256, $chunk);
                hash_update($sha512, $chunk);
                $length = strlen($chunk);
                $offset = 0;
                while ($offset < $length) {
                    $written = fwrite($output, substr($chunk, $offset));
                    if ($written === false || $written === 0) {
                        return ['status' => 'PACKAGE_WRITE_FAILED'];
                    }
                    $offset += $written;
                }
                $total += $length;
            }
            if (!fflush($output)) {
                return ['status' => 'PACKAGE_FLUSH_FAILED'];
            }
            $after = fstat($input);
            if (!is_array($after) || $before['dev'] !== $after['dev'] || $before['ino'] !== $after['ino']
                || $before['size'] !== $after['size'] || $before['mtime'] !== $after['mtime']
                || $before['ctime'] !== $after['ctime'] || $total !== $after['size']) {
                return ['status' => 'SOURCE_CHANGED_DURING_PACKAGE_COPY'];
            }
            $actual256 = hash_final($sha256);
            $actual512 = hash_final($sha512);
            if ($total !== ($ref['byte_length'] ?? null)
                || !is_string($ref['sha256'] ?? null)
                || !hash_equals(strtolower($ref['sha256']), $actual256)) {
                return ['status' => 'SOURCE_BYTES_NO_LONGER_MATCH_AL184'];
            }
            chmod($target, 0440);
            return [
                'status' => 'COPIED_AND_VERIFIED',
                'sha256' => $actual256,
                'sha512' => $actual512,
                'byte_length' => $total,
            ];
        } finally {
            fclose($input);
            fclose($output);
        }
    }

    private function collectArtifactRefs(array $events): array
    {
        $items = [];
        $seen = [];
        foreach ($events as $index => $eventValue) {
            $event = $this->toArray($eventValue);
            if ($event === null) {
                return ['status' => 'EVENT_SHAPE_INVALID', 'items' => []];
            }
            $refs = $event['artifact_refs'] ?? [];
            if (!is_array($refs) || ($refs !== [] && !array_is_list($refs))) {
                return ['status' => 'ARTIFACT_REFERENCE_LIST_INVALID', 'items' => []];
            }
            foreach ($refs as $refValue) {
                $ref = $this->toArray($refValue);
                if ($ref === null || !is_string($ref['artifact_id'] ?? null) || trim($ref['artifact_id']) === '') {
                    return ['status' => 'ARTIFACT_REFERENCE_INVALID', 'items' => []];
                }
                $id = $ref['artifact_id'];
                if (isset($seen[$id])) {
                    return ['status' => 'DUPLICATE_ARTIFACT_ID', 'items' => []];
                }
                $seen[$id] = true;
                $items[] = [
                    'artifact_id' => $id,
                    'event_id' => $event['event_id'] ?? null,
                    'event_sequence' => $event['sequence'] ?? ($index + 1),
                    'ref' => $ref,
                ];
            }
        }
        return ['status' => 'OK', 'items' => $items];
    }

    private function buildRoCrate(string $packageId, string $packageStatus, array $artifacts, array $supportFiles): array
    {
        $hasPart = [];
        $graph = [
            [
                '@id' => 'ro-crate-metadata.json',
                '@type' => 'CreativeWork',
                'about' => ['@id' => './'],
                'conformsTo' => ['@id' => 'https://w3id.org/ro/crate/1.2'],
            ],
            [
                '@id' => './',
                '@type' => 'Dataset',
                'name' => 'IThink research object ' . $packageId,
                'description' => 'Research evidence package; evidence status: ' . $packageStatus . '. This status does not assert scientific validity.',
                'identifier' => $packageId,
                'mentions' => ['@id' => 'https://github.com/creator-m1r/IThink'],
                'hasPart' => [],
            ],
            [
                '@id' => 'https://github.com/creator-m1r/IThink',
                '@type' => 'SoftwareApplication',
                'name' => 'IThink',
                'softwareVersion' => self::VERSION,
            ],
        ];
        foreach ($supportFiles as $path) {
            $hasPart[] = ['@id' => $path];
            $absolute = $this->currentStagePath($path);
            $graph[] = [
                '@id' => $path,
                '@type' => 'File',
                'name' => basename($path),
                'encodingFormat' => 'application/json',
                'contentSize' => filesize($absolute),
                'sha256' => hash_file('sha256', $absolute),
            ];
        }
        $artifactPathById = [];
        foreach ($artifacts as $artifact) {
            $artifactPathById[$artifact['artifact_id']] = $artifact['path'];
        }
        foreach ($artifacts as $artifact) {
            $path = $artifact['path'];
            $hasPart[] = ['@id' => $path];
            $entity = [
                '@id' => $path,
                '@type' => 'File',
                'name' => $artifact['artifact_id'],
                'identifier' => $artifact['artifact_id'],
                'description' => 'IThink artifact role: ' . $artifact['role'],
                'encodingFormat' => $artifact['media_type'],
                'contentSize' => $artifact['byte_length'],
                'sha256' => $artifact['sha256'],
                'isPartOf' => ['@id' => './'],
            ];
            $parents = [];
            foreach ($artifact['source_artifact_ids'] as $parentId) {
                if (isset($artifactPathById[$parentId])) {
                    $parents[] = ['@id' => $artifactPathById[$parentId]];
                }
            }
            if ($parents !== []) {
                $entity['isBasedOn'] = $parents;
            }
            $graph[] = $entity;
        }
        $graph[1]['hasPart'] = $hasPart;
        return [
            '@context' => 'https://w3id.org/ro/crate/1.2/context',
            '@graph' => $graph,
        ];
    }

    private function currentStagePath(string $relative): string
    {
        // Resolve a payload path only inside the active private staging directory.
        if ($this->activeStage === null) {
            throw new \LogicException('PACKAGE_STAGE_NOT_ACTIVE');
        }
        return $this->activeStage . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    }

    private ?string $activeStage = null;

    private function writeManifest(string $root, array $payloadFiles, string $algorithm): void
    {
        $lines = [];
        foreach ($payloadFiles as $relative) {
            $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
            $digest = hash_file($algorithm, $path);
            if (!is_string($digest)) {
                throw new \RuntimeException('PAYLOAD_HASH_FAILED:' . $relative);
            }
            $lines[] = $digest . '  ' . $relative;
        }
        $this->writeText($root . DIRECTORY_SEPARATOR . 'manifest-' . $algorithm . '.txt', implode("\n", $lines) . "\n");
    }

    private function writeTagManifest(string $root, array $tagFiles): void
    {
        sort($tagFiles, SORT_STRING);
        $lines = [];
        foreach ($tagFiles as $relative) {
            $digest = hash_file('sha256', $root . DIRECTORY_SEPARATOR . $relative);
            if (!is_string($digest)) {
                throw new \RuntimeException('TAG_HASH_FAILED:' . $relative);
            }
            $lines[] = $digest . '  ' . $relative;
        }
        $this->writeText($root . DIRECTORY_SEPARATOR . 'tagmanifest-sha256.txt', implode("\n", $lines) . "\n");
    }

    private function listPayloadFiles(string $dataDirectory): array
    {
        $files = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dataDirectory, FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $file) {
            if ($file->isLink() || !$file->isFile()) {
                throw new \RuntimeException('UNSAFE_OR_NONREGULAR_PAYLOAD_ENTRY');
            }
            $absolute = $file->getPathname();
            $relative = 'data/' . str_replace(DIRECTORY_SEPARATOR, '/', substr($absolute, strlen(dirname($dataDirectory)) + 1));
            $files[] = $relative;
        }
        sort($files, SORT_STRING);
        return $files;
    }

    private static function inventory(string $root): array
    {
        $files = [];
        $errors = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );
        foreach ($iterator as $entry) {
            if ($entry->isLink()) {
                $errors[] = 'SYMLINK_IN_PACKAGE:' . $entry->getPathname();
                continue;
            }
            $relative = substr($entry->getPathname(), strlen($root) + 1);
            $relative = str_replace(DIRECTORY_SEPARATOR, '/', $relative);
            if ($entry->isDir()) {
                if ($relative !== 'data' && !str_starts_with($relative, 'data/')) {
                    $errors[] = 'UNEXPECTED_PACKAGE_DIRECTORY:' . $relative;
                }
                continue;
            }
            if (!$entry->isFile()) {
                $errors[] = 'NONREGULAR_PACKAGE_ENTRY:' . $relative;
                continue;
            }
            $files[$relative] = $entry->getPathname();
        }
        return ['files' => $files, 'errors' => $errors];
    }

    private static function parseManifest(string $content, string $requiredPrefix): array
    {
        $entries = [];
        $errors = [];
        $lines = preg_split('/\r\n|\n|\r/', $content);
        foreach ($lines ?: [] as $line) {
            if ($line === '') {
                continue;
            }
            if (preg_match('/^([a-f0-9]{64}|[a-f0-9]{128})  ([A-Za-z0-9._\/-]+)$/i', $line, $match) !== 1) {
                $errors[] = 'MANIFEST_LINE_INVALID';
                continue;
            }
            $path = $match[2];
            if ($requiredPrefix !== '' && !str_starts_with($path, $requiredPrefix)) {
                $errors[] = 'MANIFEST_PATH_OUTSIDE_PREFIX';
                continue;
            }
            if (str_contains($path, '//') || str_starts_with($path, '/') || str_contains('/' . $path . '/', '/../')) {
                $errors[] = 'MANIFEST_PATH_UNSAFE';
                continue;
            }
            if (isset($entries[$path])) {
                $errors[] = 'MANIFEST_PATH_DUPLICATE';
                continue;
            }
            $entries[$path] = $match[1];
        }
        return ['entries' => $entries, 'errors' => $errors];
    }

    private function writeJson(string $path, mixed $value): void
    {
        $normalized = $this->sortJsonKeys($value);
        $json = json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
        $this->writeText($path, $json . "\n");
    }

    private function sortJsonKeys(mixed $value): mixed
    {
        if (is_object($value)) {
            $properties = get_object_vars($value);
            ksort($properties, SORT_STRING);
            $result = new \stdClass();
            foreach ($properties as $key => $item) {
                $result->{$key} = $this->sortJsonKeys($item);
            }
            return $result;
        }
        if (is_array($value)) {
            if (array_is_list($value)) {
                return array_map(fn(mixed $item): mixed => $this->sortJsonKeys($item), $value);
            }
            ksort($value, SORT_STRING);
            foreach ($value as $key => $item) {
                $value[$key] = $this->sortJsonKeys($item);
            }
        }
        return $value;
    }

    private function writeText(string $path, string $content): void
    {
        if (file_put_contents($path, $content, LOCK_EX) === false) {
            throw new \RuntimeException('PACKAGE_FILE_WRITE_FAILED:' . basename($path));
        }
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

    private function firstExperimentId(array $events): ?string
    {
        foreach ($events as $event) {
            $data = $this->toArray($event);
            if (is_string($data['experiment_id'] ?? null)) {
                return $data['experiment_id'];
            }
        }
        return null;
    }

    private function validPackageId(string $value): bool
    {
        return preg_match('/^[A-Za-z0-9][A-Za-z0-9._-]{0,127}$/', $value) === 1;
    }

    private function removeTree(string $path): void
    {
        if (!is_dir($path) || is_link($path)) {
            return;
        }
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($iterator as $entry) {
            if ($entry->isDir() && !$entry->isLink()) {
                @rmdir($entry->getPathname());
            } else {
                @unlink($entry->getPathname());
            }
        }
        @rmdir($path);
    }

    private function failure(string $code, ?string $detail = null): array
    {
        return ['status' => 'AL185_FAILED', 'error' => $code, 'detail' => $detail];
    }

    private static function verificationFailure(string ...$errors): array
    {
        return [
            'status' => 'AL185_PACKAGE_INVALID',
            'payload_file_count' => 0,
            'tag_file_count' => 0,
            'errors' => $errors,
            'claims' => [
                'payload_fixity_verified' => false,
                'package_authenticity_verified' => false,
                'scientific_validity_verified' => false,
                'independent_reproducibility_verified' => false,
            ],
        ];
    }
}
