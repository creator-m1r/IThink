<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use Throwable;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-78 — immutable persistence and exact read-back of governed review plans.
 *
 * The route plan and the complete owner/competency registry snapshots are stored
 * together as one versioned Memory Core record. No route is dispatched here.
 */
final class ReviewPlanPersistenceService
{
    public const RECORD_TYPE = 'governed_review_route_plan';
    public const MEMORY_NAMESPACE = 'analysis/review_routes';
    public const SCHEMA_VERSION = '1.0.0';
    public const MAX_PLAN_BYTES = 8388608;
    public const MAX_OBLIGATIONS = 10000;
    public const MAX_OWNER_ENTRIES = 10000;
    public const MAX_COMPETENCY_ENTRIES = 50000;

    public function __construct(private readonly MemoryRepository $memory)
    {
    }

    /** @param array<string,mixed> $plan @return array<string,mixed> */
    public function persist(array $plan, string $actor): array
    {
        if (trim($actor) === '') {
            throw new InvalidArgumentException('AL27278_ACTOR_REQUIRED');
        }
        $this->validatePlan($plan);
        $canonicalPlan = MemoryRepository::encodeCanonical($plan);
        $planHash = hash('sha256', $canonicalPlan);
        $recordId = 'RRP-' . $planHash;
        $content = [
            'schema_version' => self::SCHEMA_VERSION,
            'plan_id' => $recordId,
            'plan_sha256' => $planHash,
            'assessment_digest' => $plan['assessment_digest'],
            'routing_policy_digest' => $plan['routing_policy_digest'],
            'routing_policy_snapshot' => $plan['routing_policy_snapshot'],
            'route_plan' => $plan,
        ];
        $contentJson = MemoryRepository::encodeCanonical($content);
        if (strlen($contentJson) > self::MAX_PLAN_BYTES) {
            throw new InvalidArgumentException('AL27278_PLAN_RESOURCE_BUDGET_EXCEEDED');
        }
        $contentHash = hash('sha256', $contentJson);

        $existing = $this->memory->getRecord($recordId, 1);
        if ($existing !== null) {
            return $this->verifyExisting($existing, $recordId, $contentHash, $planHash);
        }

        try {
            $stored = $this->memory->storeRecord([
                'record_id' => $recordId,
                'namespace' => self::MEMORY_NAMESPACE,
                'record_type' => self::RECORD_TYPE,
                'logical_key' => $recordId,
                'title' => 'Governed review plan ' . substr($planHash, 0, 16),
                'content' => $content,
                'status' => 'candidate',
                'created_by' => $actor,
                'change_reason' => 'immutable_governed_review_plan_snapshot',
            ]);
        } catch (Throwable $error) {
            // A concurrent writer may have committed the deterministic identity.
            // Read-back decides whether this was an idempotent duplicate or a conflict.
            $raced = $this->memory->getRecord($recordId, 1);
            if ($raced !== null) {
                return $this->verifyExisting($raced, $recordId, $contentHash, $planHash);
            }
            throw $error;
        }

        $readBack = $this->memory->getRecord($recordId, 1);
        if ($readBack === null) {
            return [
                'status' => 'REVIEW_PLAN_COMMITTED_READBACK_MISSING',
                'record_id' => $recordId,
                'persistence' => 'COMMITTED_READBACK_UNVERIFIED',
                'scientific_validation' => 'NOT_PERFORMED',
                'claim_truth_changed' => false,
                'dispatch_status' => 'NOT_DISPATCHED',
            ];
        }
        $verified = $this->verifyExisting($readBack, $recordId, $contentHash, $planHash);
        if (($verified['status'] ?? null) !== 'REVIEW_PLAN_PERSISTED') {
            return $verified;
        }
        return array_merge($verified, [
            'status' => 'REVIEW_PLAN_PERSISTED',
            'persistence' => 'COMMITTED_AND_READBACK_VERIFIED',
            'created' => true,
            'record_version' => (int) $stored['version_no'],
        ]);
    }

    /**
     * Read a pinned plan revision without resolving to the current head.
     *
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
            throw new InvalidArgumentException('AL27278_EXACT_PLAN_REFERENCE_INVALID');
        }
        $record = $this->memory->getRecord($objectRef['stable_id'], $objectRef['revision_id']);
        if ($record === null
            || ($record['record_type'] ?? null) !== self::RECORD_TYPE
            || ($record['namespace_key'] ?? null) !== self::MEMORY_NAMESPACE
            || (int) ($record['version_no'] ?? 0) !== $objectRef['revision_id']) {
            return ['status' => 'REVIEW_PLAN_EXACT_REVISION_NOT_FOUND'];
        }
        $canonical = MemoryRepository::encodeCanonical($record['content']);
        $actualHash = hash('sha256', $canonical);
        if (!hash_equals($expectedContentHash, $actualHash)
            || !hash_equals((string) ($record['content_hash'] ?? ''), $actualHash)) {
            return [
                'status' => 'REVIEW_PLAN_EXACT_REVISION_HASH_MISMATCH',
                'actual_content_hash' => $actualHash,
            ];
        }
        $content = $record['content'];
        if (($content['schema_version'] ?? null) !== self::SCHEMA_VERSION
            || ($content['plan_id'] ?? null) !== $objectRef['stable_id']
            || ($content['plan_id'] ?? null) !== 'RRP-' . ($content['plan_sha256'] ?? '')
            || !is_array($content['route_plan'] ?? null)
            || !is_array($content['routing_policy_snapshot'] ?? null)
            || !is_string($content['plan_sha256'] ?? null)
            || !hash_equals($content['plan_sha256'], hash('sha256', MemoryRepository::encodeCanonical($content['route_plan'])))
            || !is_string($content['routing_policy_digest'] ?? null)
            || !hash_equals($content['routing_policy_digest'], hash('sha256', MemoryRepository::encodeCanonical([
                'owner_directory' => $content['routing_policy_snapshot']['owner_directory'] ?? null,
                'competency_registry' => $content['routing_policy_snapshot']['competency_registry'] ?? null,
            ])))
            || ($content['route_plan']['routing_policy_digest'] ?? null) !== $content['routing_policy_digest']
            || ($content['route_plan']['assessment_digest'] ?? null) !== ($content['assessment_digest'] ?? null)
            || ($content['route_plan']['routing_policy_snapshot'] ?? null) !== $content['routing_policy_snapshot']) {
            return ['status' => 'REVIEW_PLAN_EXACT_REVISION_SCHEMA_OR_DIGEST_INVALID'];
        }
        try {
            $this->validatePlan($content['route_plan']);
        } catch (InvalidArgumentException) {
            return ['status' => 'REVIEW_PLAN_EXACT_REVISION_PLAN_INVALID'];
        }
        return [
            'status' => 'REVIEW_PLAN_EXACT_REVISION_VERIFIED',
            'object_ref' => $objectRef,
            'content_hash' => $actualHash,
            'plan_sha256' => $content['plan_sha256'],
            'assessment_digest' => $content['assessment_digest'],
            'routing_policy_digest' => $content['routing_policy_digest'],
            'routing_policy_snapshot' => $content['routing_policy_snapshot'],
            'route_plan' => $content['route_plan'],
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
            'dispatch_status' => 'NOT_DISPATCHED',
        ];
    }

    /** @param array<string,mixed> $plan */
    private function validatePlan(array $plan): void
    {
        foreach (['REVIEW_ROUTE_PLAN_COMPLETE', 'REVIEW_ROUTE_PLAN_INCOMPLETE'] as $allowed) {
            if (($plan['status'] ?? null) === $allowed) {
                $statusValid = true;
                break;
            }
        }
        if (!($statusValid ?? false)
            || !is_string($plan['assessment_digest'] ?? null)
            || preg_match('/\A[a-f0-9]{64}\z/', $plan['assessment_digest']) !== 1
            || !is_string($plan['routing_policy_digest'] ?? null)
            || preg_match('/\A[a-f0-9]{64}\z/', $plan['routing_policy_digest']) !== 1
            || !is_array($plan['routing_policy_snapshot'] ?? null)
            || count($plan['routing_policy_snapshot']) !== 2
            || !is_array($plan['routing_policy_snapshot']['owner_directory'] ?? null)
            || !is_array($plan['routing_policy_snapshot']['competency_registry'] ?? null)
            || !is_array($plan['obligations'] ?? null)
            || !array_is_list($plan['obligations'])
            || count($plan['obligations']) > self::MAX_OBLIGATIONS
            || count($plan['routing_policy_snapshot']['owner_directory'] ?? []) > self::MAX_OWNER_ENTRIES
            || count($plan['routing_policy_snapshot']['competency_registry'] ?? []) > self::MAX_COMPETENCY_ENTRIES
            || ($plan['scientific_validation'] ?? null) !== 'NOT_PERFORMED'
            || ($plan['claim_truth_changed'] ?? null) !== false
            || ($plan['dispatch_status'] ?? null) !== 'NOT_DISPATCHED'
            || ($plan['approval_status'] ?? null) !== 'NOT_REQUESTED'
            || ($plan['execution_authorized'] ?? null) !== false
            || ($plan['canonical_promotion'] ?? null) !== 'NOT_AUTHORIZED') {
            throw new InvalidArgumentException('AL27278_REVIEW_PLAN_ENVELOPE_INVALID');
        }
        $snapshotDigest = hash('sha256', MemoryRepository::encodeCanonical([
            'owner_directory' => $plan['routing_policy_snapshot']['owner_directory'],
            'competency_registry' => $plan['routing_policy_snapshot']['competency_registry'],
        ]));
        $snapshotBytes = strlen(MemoryRepository::encodeCanonical($plan['routing_policy_snapshot']));
        if ($snapshotBytes > self::MAX_PLAN_BYTES
            || !hash_equals($plan['routing_policy_digest'], $snapshotDigest)) {
            throw new InvalidArgumentException('AL27278_ROUTING_POLICY_SNAPSHOT_DIGEST_MISMATCH');
        }
    }

    /** @param array<string,mixed> $record @return array<string,mixed> */
    private function verifyExisting(array $record, string $recordId, string $expectedHash, string $planHash): array
    {
        $actual = hash('sha256', MemoryRepository::encodeCanonical($record['content'] ?? []));
        if (($record['record_id'] ?? null) !== $recordId
            || ($record['record_type'] ?? null) !== self::RECORD_TYPE
            || ($record['namespace_key'] ?? null) !== self::MEMORY_NAMESPACE
            || (int) ($record['version_no'] ?? 0) !== 1
            || (int) ($record['current_version'] ?? 0) !== 1
            || !hash_equals($expectedHash, $actual)
            || !hash_equals((string) ($record['content_hash'] ?? ''), $actual)
            || ($record['content']['plan_sha256'] ?? null) !== $planHash) {
            return [
                'status' => 'REVIEW_PLAN_IDENTITY_CONFLICT',
                'record_id' => $recordId,
                'persistence' => 'NOT_VERIFIED',
                'scientific_validation' => 'NOT_PERFORMED',
                'claim_truth_changed' => false,
                'dispatch_status' => 'NOT_DISPATCHED',
            ];
        }
        return [
            'status' => 'REVIEW_PLAN_PERSISTED',
            'record_id' => $recordId,
            'record_version' => 1,
            'content_hash' => $actual,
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
            'dispatch_status' => 'NOT_DISPATCHED',
        ];
    }

    /** @param array<string,mixed> $ref */
    private function validObjectRef(array $ref): bool
    {
        $keys = ['owner_id', 'object_type', 'stable_id', 'revision_id'];
        return count($ref) === 4
            && array_diff(array_keys($ref), $keys) === []
            && array_diff($keys, array_keys($ref)) === []
            && is_string($ref['owner_id'] ?? null) && trim($ref['owner_id']) !== ''
            && is_string($ref['object_type'] ?? null) && trim($ref['object_type']) !== ''
            && is_string($ref['stable_id'] ?? null) && trim($ref['stable_id']) !== ''
            && is_int($ref['revision_id'] ?? null) && $ref['revision_id'] > 0;
    }
}
