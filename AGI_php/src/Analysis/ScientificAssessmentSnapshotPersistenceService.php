<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use Throwable;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-81 — immutable, exact scientific assessment snapshot.
 *
 * Captures a completed or explicitly incomplete assessment, its exact DID
 * revisions, dependency-manifest provenance, algorithm artifacts and bounds.
 * It never re-runs an assessment or changes scientific truth.
 */
final class ScientificAssessmentSnapshotPersistenceService
{
    public const RECORD_TYPE = 'scientific_assessment_snapshot';
    public const MEMORY_NAMESPACE = 'analysis/assessment_snapshots';
    public const SCHEMA_VERSION = '1.0.0';
    public const MAX_SNAPSHOT_BYTES = 67108864;
    public const MAX_DOSSIERS = 20000;
    public const MAX_EDGES = 50000;
    public const MAX_PATHS = 20000;
    public const MAX_MANIFESTS = 50000;
    public const MAX_ALGORITHMS = 128;

    public function __construct(private readonly MemoryRepository $memory)
    {
    }

    /**
     * @param array<string,mixed> $assessment
     * @param array<string,mixed> $provenance
     * @return array<string,mixed>
     */
    public function persist(array $assessment, array $provenance, string $actor): array
    {
        if (trim($actor) === '') {
            throw new InvalidArgumentException('AL27281_ACTOR_REQUIRED');
        }
        $this->validateAssessment($assessment);
        $this->validateProvenance($assessment, $provenance);
        usort($provenance['algorithm_manifest'], static fn(array $a, array $b): int => $a['component_id'] <=> $b['component_id']);
        usort($provenance['dependency_manifests'], static fn(array $a, array $b): int => [$a['record_id'], $a['revision_id']] <=> [$b['record_id'], $b['revision_id']]);

        $assessmentJson = MemoryRepository::encodeCanonical($assessment);
        $assessmentDigest = hash('sha256', $assessmentJson);
        $snapshotBody = [
            'schema_version' => self::SCHEMA_VERSION,
            'assessment_digest' => $assessmentDigest,
            'assessment' => $assessment,
            'provenance' => $provenance,
            'interpretation' => [
                'scientific_validation' => 'NOT_PERFORMED',
                'claim_truth_changed' => false,
                'canonical_promotion' => 'NOT_PROMOTED',
                'reproduction_status' => 'NOT_EXECUTED',
            ],
        ];
        $snapshotJson = MemoryRepository::encodeCanonical($snapshotBody);
        if (strlen($snapshotJson) > self::MAX_SNAPSHOT_BYTES) {
            throw new InvalidArgumentException('AL27281_SNAPSHOT_RESOURCE_BUDGET_EXCEEDED');
        }
        $snapshotDigest = hash('sha256', $snapshotJson);
        $recordId = 'SAS-' . $snapshotDigest;
        $content = $snapshotBody + [
            'snapshot_id' => $recordId,
            'snapshot_sha256' => $snapshotDigest,
        ];
        $contentHash = hash('sha256', MemoryRepository::encodeCanonical($content));

        $existing = $this->memory->getRecord($recordId, 1);
        if ($existing !== null) {
            return $this->verifyExisting($existing, $recordId, $contentHash, $snapshotDigest);
        }

        try {
            $stored = $this->memory->storeRecord([
                'record_id' => $recordId,
                'namespace' => self::MEMORY_NAMESPACE,
                'record_type' => self::RECORD_TYPE,
                'logical_key' => $recordId,
                'title' => 'Scientific assessment snapshot ' . substr($snapshotDigest, 0, 16),
                'content' => $content,
                'status' => 'candidate',
                'created_by' => $actor,
                'change_reason' => 'immutable_scientific_assessment_snapshot',
            ]);
        } catch (Throwable $error) {
            $raced = $this->memory->getRecord($recordId, 1);
            if ($raced !== null) {
                return $this->verifyExisting($raced, $recordId, $contentHash, $snapshotDigest);
            }
            throw $error;
        }

        $readBack = $this->memory->getRecord($recordId, 1);
        if ($readBack === null) {
            return [
                'status' => 'ASSESSMENT_SNAPSHOT_COMMITTED_READBACK_MISSING',
                'record_id' => $recordId,
                'persistence' => 'COMMITTED_READBACK_UNVERIFIED',
            ];
        }
        $verified = $this->verifyExisting($readBack, $recordId, $contentHash, $snapshotDigest);
        if (($verified['status'] ?? null) !== 'ASSESSMENT_SNAPSHOT_PERSISTED') {
            return $verified;
        }
        return array_merge($verified, [
            'created' => true,
            'record_version' => (int) ($stored['version_no'] ?? 1),
        ]);
    }

    /**
     * Exact revision read. A missing or changed revision is never replaced by head.
     * @param array<string,mixed> $objectRef
     * @return array<string,mixed>
     */
    public function readExact(array $objectRef, string $expectedContentHash): array
    {
        if (!$this->validObjectRef($objectRef)
            || $objectRef['owner_id'] !== 'memory_core'
            || $objectRef['object_type'] !== self::RECORD_TYPE
            || !is_string($expectedContentHash)
            || preg_match('/\A[a-f0-9]{64}\z/', $expectedContentHash) !== 1) {
            throw new InvalidArgumentException('AL27281_EXACT_REFERENCE_INVALID');
        }
        $record = $this->memory->getRecord($objectRef['stable_id'], $objectRef['revision_id']);
        if ($record === null
            || ($record['record_type'] ?? null) !== self::RECORD_TYPE
            || ($record['namespace_key'] ?? null) !== self::MEMORY_NAMESPACE
            || (int) ($record['version_no'] ?? 0) !== $objectRef['revision_id']) {
            return ['status' => 'ASSESSMENT_SNAPSHOT_EXACT_REVISION_NOT_FOUND'];
        }
        $actualHash = hash('sha256', MemoryRepository::encodeCanonical($record['content'] ?? []));
        if (!hash_equals($expectedContentHash, $actualHash)
            || !hash_equals((string) ($record['content_hash'] ?? ''), $actualHash)) {
            return [
                'status' => 'ASSESSMENT_SNAPSHOT_EXACT_REVISION_HASH_MISMATCH',
                'actual_content_hash' => $actualHash,
            ];
        }
        $content = $record['content'];
        if (($content['schema_version'] ?? null) !== self::SCHEMA_VERSION
            || ($content['snapshot_id'] ?? null) !== $objectRef['stable_id']
            || !is_string($content['snapshot_sha256'] ?? null)
            || ($content['snapshot_id'] ?? null) !== 'SAS-' . $content['snapshot_sha256']
            || !is_array($content['assessment'] ?? null)
            || !is_array($content['provenance'] ?? null)
            || !is_string($content['assessment_digest'] ?? null)
            || !hash_equals($content['assessment_digest'], hash('sha256', MemoryRepository::encodeCanonical($content['assessment'])))
            || !hash_equals($content['snapshot_sha256'], hash('sha256', MemoryRepository::encodeCanonical([
                'schema_version' => $content['schema_version'],
                'assessment_digest' => $content['assessment_digest'],
                'assessment' => $content['assessment'],
                'provenance' => $content['provenance'],
                'interpretation' => $content['interpretation'] ?? null,
            ])))
            || ($content['interpretation'] ?? null) !== [
                'scientific_validation' => 'NOT_PERFORMED',
                'claim_truth_changed' => false,
                'canonical_promotion' => 'NOT_PROMOTED',
                'reproduction_status' => 'NOT_EXECUTED',
            ]) {
            return ['status' => 'ASSESSMENT_SNAPSHOT_SCHEMA_OR_DIGEST_INVALID'];
        }
        try {
            $this->validateAssessment($content['assessment']);
            $this->validateProvenance($content['assessment'], $content['provenance']);
        } catch (InvalidArgumentException) {
            return ['status' => 'ASSESSMENT_SNAPSHOT_PAYLOAD_INVALID'];
        }
        return [
            'status' => 'ASSESSMENT_SNAPSHOT_EXACT_REVISION_VERIFIED',
            'object_ref' => $objectRef,
            'content_hash' => $actualHash,
            'snapshot_sha256' => $content['snapshot_sha256'],
            'assessment_digest' => $content['assessment_digest'],
            'assessment' => $content['assessment'],
            'provenance' => $content['provenance'],
            'version_created_at' => $record['version_created_at'] ?? null,
            'version_created_by' => $record['version_created_by'] ?? null,
            'change_reason' => $record['change_reason'] ?? null,
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
            'reproduction_status' => 'NOT_EXECUTED',
        ];
    }

    /** @param array<string,mixed> $assessment */
    private function validateAssessment(array $assessment): void
    {
        if (!in_array($assessment['status'] ?? null, [
            'DEPENDENCY_IMPACT_ASSESSMENT_COMPLETE',
            'DEPENDENCY_IMPACT_ASSESSMENT_INCOMPLETE',
        ], true)
            || !is_array($assessment['graph'] ?? null)
            || !is_array($assessment['graph']['nodes'] ?? null)
            || !array_is_list($assessment['graph']['nodes'])
            || !is_array($assessment['graph']['edges'] ?? null)
            || !array_is_list($assessment['graph']['edges'])
            || !is_array($assessment['graph']['paths'] ?? null)
            || !array_is_list($assessment['graph']['paths'])
            || !is_array($assessment['verified_dossiers'] ?? null)
            || !array_is_list($assessment['verified_dossiers'])
            || !is_array($assessment['unresolved_dossiers'] ?? null)
            || !array_is_list($assessment['unresolved_dossiers'])
            || !is_array($assessment['diagnostics'] ?? null)
            || !array_is_list($assessment['diagnostics'])
            || !is_array($assessment['counts'] ?? null)
            || ($assessment['scientific_validation'] ?? null) !== 'NOT_PERFORMED'
            || ($assessment['claim_truth_changed'] ?? null) !== false
            || ($assessment['canonical_promotion'] ?? null) !== 'NOT_PROMOTED'
            || ($assessment['owner_review_routing'] ?? null) !== 'NOT_PERFORMED'
            || ($assessment['persistence'] ?? null) !== 'NOT_ATTEMPTED') {
            throw new InvalidArgumentException('AL27281_ASSESSMENT_ENVELOPE_INVALID');
        }
        $graph = $assessment['graph'];
        if (!in_array($graph['status'] ?? null, ['TRAVERSAL_COMPLETE','TRAVERSAL_INCOMPLETE','TRAVERSAL_WITH_GRAPH_FINDINGS'], true)
            || !is_array($graph['counts'] ?? null)
            || !is_array($graph['diagnostics'] ?? null) || !array_is_list($graph['diagnostics'])
            || !is_array($graph['cycle_report'] ?? null)
            || count($graph['nodes']) > self::MAX_DOSSIERS
            || count($graph['edges']) > self::MAX_EDGES
            || count($graph['paths']) > self::MAX_PATHS
            || count($assessment['verified_dossiers']) + count($assessment['unresolved_dossiers']) !== count($graph['nodes'])
            || ($graph['counts']['nodes'] ?? null) !== count($graph['nodes'])
            || ($graph['counts']['edges'] ?? null) !== count($graph['edges'])
            || ($graph['counts']['paths'] ?? null) !== count($graph['paths'])
            || ($assessment['counts']['discovered_dossiers'] ?? null) !== count($graph['nodes'])
            || ($assessment['counts']['verified_dossiers'] ?? null) !== count($assessment['verified_dossiers'])
            || ($assessment['counts']['unresolved_dossiers'] ?? null) !== count($assessment['unresolved_dossiers'])
            || ($assessment['counts']['dependency_edges'] ?? null) !== count($graph['edges'])
            || ($assessment['counts']['dependency_paths'] ?? null) !== count($graph['paths'])) {
            throw new InvalidArgumentException('AL27281_ASSESSMENT_RESOURCE_OR_CARDINALITY_INVALID');
        }
        $shouldBeComplete = $graph['status'] === 'TRAVERSAL_COMPLETE' && $assessment['unresolved_dossiers'] === [];
        if (($assessment['status'] === 'DEPENDENCY_IMPACT_ASSESSMENT_COMPLETE') !== $shouldBeComplete) {
            throw new InvalidArgumentException('AL27281_ASSESSMENT_COMPLETENESS_STATUS_MISMATCH');
        }
        $nodes = [];
        foreach ($graph['nodes'] as $node) {
            if (!is_array($node) || !is_array($node['object_ref'] ?? null)
                || !$this->validDossierRef($node['object_ref'])
                || !is_bool($node['seed'] ?? null)
                || !is_int($node['depth'] ?? null) || $node['depth'] < 0
                || (isset($node['content_hash']) && $node['content_hash'] !== null
                    && (!is_string($node['content_hash']) || preg_match('/\A[a-f0-9]{64}\z/', $node['content_hash']) !== 1))) {
                throw new InvalidArgumentException('AL27281_GRAPH_NODE_INVALID');
            }
            $key = ExactDependencyIndex::objectRefKey($node['object_ref']);
            if (isset($nodes[$key])) throw new InvalidArgumentException('AL27281_GRAPH_NODE_DUPLICATE');
            $nodes[$key] = $node;
        }
        $classified = [];
        foreach ([['items' => $assessment['verified_dossiers'], 'verified' => true], ['items' => $assessment['unresolved_dossiers'], 'verified' => false]] as $group) {
            foreach ($group['items'] as $item) {
                if (!is_array($item) || !is_array($item['object_ref'] ?? null) || !$this->validDossierRef($item['object_ref'])) {
                    throw new InvalidArgumentException('AL27281_DOSSIER_CLASSIFICATION_INVALID');
                }
                $key = ExactDependencyIndex::objectRefKey($item['object_ref']);
                if (!isset($nodes[$key]) || isset($classified[$key])) {
                    throw new InvalidArgumentException('AL27281_DOSSIER_CLASSIFICATION_IDENTITY_INVALID');
                }
                if ($group['verified']) {
                    if (($item['status'] ?? null) !== 'EXACT_REVISION_VERIFIED'
                        || !is_string($item['content_hash'] ?? null)
                        || preg_match('/\A[a-f0-9]{64}\z/', $item['content_hash']) !== 1
                        || ($nodes[$key]['content_hash'] ?? null) !== $item['content_hash']
                        || ($item['verification']['identity'] ?? null) !== 'VERIFIED'
                        || ($item['verification']['revision_substitution'] ?? null) !== 'NOT_PERFORMED') {
                        throw new InvalidArgumentException('AL27281_VERIFIED_DOSSIER_INVALID');
                    }
                } elseif (($item['status'] ?? null) !== 'EXACT_REVISION_UNRESOLVED') {
                    throw new InvalidArgumentException('AL27281_UNRESOLVED_DOSSIER_INVALID');
                }
                $classified[$key] = true;
            }
        }
        if (count($classified) !== count($nodes)) {
            throw new InvalidArgumentException('AL27281_GRAPH_NODE_CLASSIFICATION_INCOMPLETE');
        }
        $edgeIds = [];
        $edgeById = [];
        foreach ($graph['edges'] as $edge) {
            if (!is_array($edge)
                || !is_array($edge['from_object_ref'] ?? null)
                || !is_array($edge['to_object_ref'] ?? null)
                || !$this->validDossierRef($edge['from_object_ref'])
                || !$this->validDossierRef($edge['to_object_ref'])
                || !isset($nodes[ExactDependencyIndex::objectRefKey($edge['from_object_ref'])])
                || !isset($nodes[ExactDependencyIndex::objectRefKey($edge['to_object_ref'])])
                || !is_string($edge['edge_id'] ?? null)
                || preg_match('/\A[a-f0-9]{64}\z/', $edge['edge_id']) !== 1
                || !is_string($edge['manifest_record_id'] ?? null)
                || trim($edge['manifest_record_id']) === ''
                || !is_int($edge['manifest_revision'] ?? null)
                || $edge['manifest_revision'] < 1
                || !is_string($edge['manifest_content_hash'] ?? null)
                || preg_match('/\A[a-f0-9]{64}\z/', $edge['manifest_content_hash']) !== 1
                || isset($edgeIds[$edge['edge_id']])) {
                throw new InvalidArgumentException('AL27281_GRAPH_EDGE_INVALID');
            }
            $edgeIds[$edge['edge_id']] = true;
            $edgeById[$edge['edge_id']] = $edge;
        }
        foreach ($graph['paths'] as $path) {
            if (!is_array($path) || !is_array($path['seed_object_ref'] ?? null)
                || !is_array($path['dependent_object_ref'] ?? null)
                || !$this->validDossierRef($path['seed_object_ref'])
                || !$this->validDossierRef($path['dependent_object_ref'])
                || !isset($nodes[ExactDependencyIndex::objectRefKey($path['seed_object_ref'])])
                || !isset($nodes[ExactDependencyIndex::objectRefKey($path['dependent_object_ref'])])
                || !is_array($path['edge_ids'] ?? null) || !array_is_list($path['edge_ids'])) {
                throw new InvalidArgumentException('AL27281_GRAPH_PATH_INVALID');
            }
            if ($path['edge_ids'] === []) {
                throw new InvalidArgumentException('AL27281_GRAPH_PATH_EMPTY');
            }
            $expectedFrom = ExactDependencyIndex::objectRefKey($path['seed_object_ref']);
            foreach ($path['edge_ids'] as $edgeId) {
                if (!is_string($edgeId) || !isset($edgeById[$edgeId])) {
                    throw new InvalidArgumentException('AL27281_GRAPH_PATH_EDGE_ID_INVALID');
                }
                $edge = $edgeById[$edgeId];
                if (ExactDependencyIndex::objectRefKey($edge['from_object_ref']) !== $expectedFrom) {
                    throw new InvalidArgumentException('AL27281_GRAPH_PATH_DISCONNECTED');
                }
                $expectedFrom = ExactDependencyIndex::objectRefKey($edge['to_object_ref']);
            }
            if ($expectedFrom !== ExactDependencyIndex::objectRefKey($path['dependent_object_ref'])) {
                throw new InvalidArgumentException('AL27281_GRAPH_PATH_ENDPOINT_MISMATCH');
            }
        }
    }

    /** @param array<string,mixed> $assessment @param array<string,mixed> $provenance */
    private function validateProvenance(array $assessment, array $provenance): void
    {
        if (($provenance['schema_version'] ?? null) !== '1.0.0'
            || !is_array($provenance['algorithm_manifest'] ?? null)
            || !array_is_list($provenance['algorithm_manifest'])
            || count($provenance['algorithm_manifest']) < 1
            || count($provenance['algorithm_manifest']) > self::MAX_ALGORITHMS
            || !is_array($provenance['dependency_manifests'] ?? null)
            || !array_is_list($provenance['dependency_manifests'])
            || count($provenance['dependency_manifests']) > self::MAX_MANIFESTS
            || !is_array($provenance['parameters'] ?? null)
            || !is_string($provenance['initiating_actor'] ?? null)
            || trim($provenance['initiating_actor']) === '') {
            throw new InvalidArgumentException('AL27281_PROVENANCE_ENVELOPE_INVALID');
        }
        $algorithmIds = [];
        foreach ($provenance['algorithm_manifest'] as $algorithm) {
            if (!is_array($algorithm)
                || !is_string($algorithm['component_id'] ?? null) || trim($algorithm['component_id']) === ''
                || isset($algorithmIds[$algorithm['component_id']])
                || !is_string($algorithm['version'] ?? null) || trim($algorithm['version']) === ''
                || !is_string($algorithm['repository'] ?? null)
                || preg_match('/\A[A-Za-z0-9_.-]+\/[A-Za-z0-9_.-]+\z/', $algorithm['repository']) !== 1
                || !is_string($algorithm['commit_sha'] ?? null)
                || preg_match('/\A[a-f0-9]{40,64}\z/', $algorithm['commit_sha']) !== 1
                || !is_string($algorithm['path'] ?? null)
                || trim($algorithm['path']) === ''
                || str_starts_with($algorithm['path'], '/')
                || str_contains($algorithm['path'], '\\')
                || preg_match('/(?:^|\/)\.\.(?:\/|$)/', $algorithm['path']) === 1
                || !is_string($algorithm['source_sha256'] ?? null)
                || preg_match('/\A[a-f0-9]{64}\z/', $algorithm['source_sha256']) !== 1) {
                throw new InvalidArgumentException('AL27281_ALGORITHM_ARTIFACT_INVALID');
            }
            $algorithmIds[$algorithm['component_id']] = true;
        }
        $manifestIds = [];
        foreach ($provenance['dependency_manifests'] as $manifest) {
            if (!is_array($manifest)
                || !is_string($manifest['record_id'] ?? null) || trim($manifest['record_id']) === ''
                || !is_int($manifest['revision_id'] ?? null) || $manifest['revision_id'] < 1
                || !is_string($manifest['content_hash'] ?? null)
                || preg_match('/\A[a-f0-9]{64}\z/', $manifest['content_hash']) !== 1
                || !is_array($manifest['object_ref'] ?? null)
                || !$this->validObjectRef($manifest['object_ref'])
                || $manifest['object_ref']['stable_id'] !== $manifest['record_id']
                || $manifest['object_ref']['revision_id'] !== $manifest['revision_id']) {
                throw new InvalidArgumentException('AL27281_DEPENDENCY_MANIFEST_REFERENCE_INVALID');
            }
            $manifestKey = $manifest['record_id'] . ':' . $manifest['revision_id'];
            if (isset($manifestIds[$manifestKey])) throw new InvalidArgumentException('AL27281_DEPENDENCY_MANIFEST_DUPLICATE');
            $manifestIds[$manifestKey] = true;
        }
        $edgeManifestIds = [];
        foreach ($assessment['graph']['edges'] as $edge) {
            $key = $edge['manifest_record_id'] . ':' . $edge['manifest_revision'];
            $edgeManifestIds[$key] = true;
            if (!isset($manifestIds[$key])) {
                throw new InvalidArgumentException('AL27281_DEPENDENCY_MANIFEST_PROVENANCE_INCOMPLETE');
            }
            $provided = null;
            foreach ($provenance['dependency_manifests'] as $manifest) {
                if ($manifest['record_id'] . ':' . $manifest['revision_id'] === $key) {
                    $provided = $manifest;
                    break;
                }
            }
            if ($provided === null
                || !hash_equals($provided['content_hash'], $edge['manifest_content_hash'])) {
                throw new InvalidArgumentException('AL27281_DEPENDENCY_MANIFEST_HASH_MISMATCH');
            }
        }
        if (count($edgeManifestIds) !== count($manifestIds)) {
            throw new InvalidArgumentException('AL27281_UNUSED_DEPENDENCY_MANIFEST_PROVENANCE');
        }
    }

    /** @param array<string,mixed> $ref */
    private function validDossierRef(array $ref): bool
    {
        return count($ref) === 4
            && array_diff(array_keys($ref), ['owner_id','object_type','stable_id','revision_id']) === []
            && array_diff(['owner_id','object_type','stable_id','revision_id'], array_keys($ref)) === []
            && is_string($ref['owner_id'] ?? null) && trim($ref['owner_id']) !== ''
            && ($ref['object_type'] ?? null) === 'derived_insight_dossier'
            && is_string($ref['stable_id'] ?? null) && trim($ref['stable_id']) !== ''
            && is_int($ref['revision_id'] ?? null) && $ref['revision_id'] > 0;
    }

    /** @param array<string,mixed> $ref */
    private function validObjectRef(array $ref): bool
    {
        return count($ref) === 4
            && array_diff(array_keys($ref), ['owner_id','object_type','stable_id','revision_id']) === []
            && array_diff(['owner_id','object_type','stable_id','revision_id'], array_keys($ref)) === []
            && is_string($ref['owner_id'] ?? null) && trim($ref['owner_id']) !== ''
            && is_string($ref['object_type'] ?? null) && trim($ref['object_type']) !== ''
            && is_string($ref['stable_id'] ?? null) && trim($ref['stable_id']) !== ''
            && is_int($ref['revision_id'] ?? null) && $ref['revision_id'] > 0;
    }

    /** @param array<string,mixed> $record @return array<string,mixed> */
    private function verifyExisting(array $record, string $recordId, string $expectedContentHash, string $snapshotDigest): array
    {
        $actualHash = hash('sha256', MemoryRepository::encodeCanonical($record['content'] ?? []));
        if (($record['record_id'] ?? null) !== $recordId
            || ($record['record_type'] ?? null) !== self::RECORD_TYPE
            || ($record['namespace_key'] ?? null) !== self::MEMORY_NAMESPACE
            || (int) ($record['version_no'] ?? 0) !== 1
            || (int) ($record['current_version'] ?? 0) !== 1
            || !hash_equals($expectedContentHash, $actualHash)
            || !hash_equals((string) ($record['content_hash'] ?? ''), $actualHash)
            || ($record['content']['snapshot_sha256'] ?? null) !== $snapshotDigest) {
            return [
                'status' => 'ASSESSMENT_SNAPSHOT_IDENTITY_CONFLICT',
                'record_id' => $recordId,
                'persistence' => 'NOT_VERIFIED',
            ];
        }
        return [
            'status' => 'ASSESSMENT_SNAPSHOT_PERSISTED',
            'record_id' => $recordId,
            'record_version' => 1,
            'content_hash' => $actualHash,
            'object_ref' => [
                'owner_id' => 'memory_core',
                'object_type' => self::RECORD_TYPE,
                'stable_id' => $recordId,
                'revision_id' => 1,
            ],
            'persistence' => 'COMMITTED_AND_READBACK_VERIFIED',
            'created' => false,
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
            'reproduction_status' => 'NOT_EXECUTED',
        ];
    }
}