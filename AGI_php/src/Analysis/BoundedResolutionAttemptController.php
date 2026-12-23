<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Throwable;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-85 — bounded, resumable exact-reference resolution attempts.
 *
 * One invocation performs at most one owner read. Waiting is represented as
 * next_attempt_not_before; this service never sleeps or creates hidden timers.
 * Each attempt has an immutable intent written before the remote read and an
 * immutable outcome written after it. An intent without an outcome is
 * ambiguous and is never silently replayed.
 */
final class BoundedResolutionAttemptController
{
    public const SERVICE_ID = 'AL-AR04-272-85';
    public const INTENT_TYPE = 'owner_resolution_attempt_intent';
    public const OUTCOME_TYPE = 'owner_resolution_attempt_outcome';
    public const MEMORY_NAMESPACE = 'analysis/owner_resolution_attempts';
    public const SCHEMA_VERSION = '1.0.0';

    private const RETRYABLE_CODES = [
        'OWNER_UNREACHABLE',
        'TIMEOUT',
        'TEMPORARILY_UNAVAILABLE',
        'HTTP_429',
        'HTTP_5XX',
        'CONNECTION_RESET',
    ];

    private const MAX_ATTEMPTS = 5;
    private const MAX_BASE_DELAY_SECONDS = 300;
    private const MAX_DELAY_SECONDS = 3600;
    private const MAX_TOTAL_WINDOW_SECONDS = 86400;

    public function __construct(
        private readonly MemoryRepository $memory,
        private readonly ExactObjectRevisionReader $reader
    ) {
    }

    /**
     * Read-only preflight. It determines whether the next invocation would
     * contact the owner, wait, return a prior result, or stop for review.
     * It never reserves an attempt and must be followed by runNext() only
     * after the caller has passed owner admission controls.
     *
     * @param array{owner_id:string,object_type:string,stable_id:string,revision_id:int} $objectRef
     * @param array<string,int> $policy
     * @return array<string,mixed>
     */
    public function inspectNext(
        array $objectRef,
        string $expectedContentHash,
        string $resolutionRunId,
        string $actor,
        string $now,
        array $policy = []
    ): array {
        $this->assertObjectRef($objectRef);
        if (preg_match('/\\A[a-f0-9]{64}\\z/', $expectedContentHash) !== 1
            || preg_match('/\\A[a-zA-Z0-9._:-]{1,128}\\z/', $resolutionRunId) !== 1
            || trim($actor) === '' || strlen($actor) > 256) {
            throw new InvalidArgumentException('AL27285_PREFLIGHT_INPUT_INVALID');
        }
        $nowUtc = $this->parseTimestamp($now);
        $normalizedPolicy = $this->normalizePolicy($policy);
        $campaignBody = [
            'schema_version' => self::SCHEMA_VERSION,
            'object_ref' => $objectRef,
            'expected_content_hash' => $expectedContentHash,
            'resolution_run_id' => $resolutionRunId,
            'policy' => $normalizedPolicy,
        ];
        $campaignKey = hash('sha256', MemoryRepository::encodeCanonical($campaignBody));

        for ($attemptNo = 1; $attemptNo <= $normalizedPolicy['max_attempts']; $attemptNo++) {
            $intentId = $this->intentId($campaignKey, $attemptNo);
            $outcomeId = $this->outcomeId($intentId);
            $outcomeRecord = $this->readVerifiedRecord($outcomeId, self::OUTCOME_TYPE);
            if ($outcomeRecord !== null) {
                $outcome = $outcomeRecord['content'];
                if (($outcome['campaign_key'] ?? null) !== $campaignKey
                    || ($outcome['attempt_no'] ?? null) !== $attemptNo
                    || ($outcome['intent_id'] ?? null) !== $intentId
                    || ($outcome['object_ref'] ?? null) !== $objectRef
                    || ($outcome['expected_content_hash'] ?? null) !== $expectedContentHash) {
                    throw new InvalidArgumentException('AL27285_OUTCOME_IDENTITY_MISMATCH');
                }
                $decision = $outcome['decision'] ?? null;
                if ($decision === 'SUCCEEDED') return ['status' => 'ALREADY_SUCCEEDED', 'campaign_key' => $campaignKey];
                if ($decision === 'TERMINAL_FAILURE') return ['status' => 'ALREADY_TERMINAL', 'campaign_key' => $campaignKey];
                if ($decision !== 'RETRY_SCHEDULED') throw new InvalidArgumentException('AL27285_OUTCOME_DECISION_INVALID');
                if ($attemptNo >= $normalizedPolicy['max_attempts']) {
                    return ['status' => 'RETRY_BUDGET_EXHAUSTED', 'campaign_key' => $campaignKey];
                }
                $notBefore = $this->parseTimestamp((string) ($outcome['next_attempt_not_before'] ?? ''));
                if ($nowUtc < $notBefore) {
                    return [
                        'status' => 'WAITING_UNTIL',
                        'campaign_key' => $campaignKey,
                        'attempt_no' => $attemptNo,
                        'next_attempt_not_before' => $outcome['next_attempt_not_before'],
                        'attempt_executed' => false,
                    ];
                }
                continue;
            }

            $intentRecord = $this->readVerifiedRecord($intentId, self::INTENT_TYPE);
            if ($intentRecord !== null) {
                $intentContent = $intentRecord['content'];
                if (($intentContent['campaign_key'] ?? null) !== $campaignKey
                    || ($intentContent['attempt_no'] ?? null) !== $attemptNo
                    || ($intentContent['object_ref'] ?? null) !== $objectRef
                    || ($intentContent['expected_content_hash'] ?? null) !== $expectedContentHash) {
                    throw new InvalidArgumentException('AL27285_INTENT_IDENTITY_MISMATCH');
                }
                return [
                    'status' => 'ATTEMPT_OUTCOME_UNKNOWN',
                    'campaign_key' => $campaignKey,
                    'attempt_no' => $attemptNo,
                    'attempt_id' => $intentId,
                    'automatic_replay' => 'FORBIDDEN',
                    'recovery' => 'HUMAN_REVIEW_REQUIRED',
                ];
            }

            if ($attemptNo > 1) {
                $firstIntent = $this->readVerifiedRecord($this->intentId($campaignKey, 1), self::INTENT_TYPE);
                if ($firstIntent === null) throw new InvalidArgumentException('AL27285_FIRST_ATTEMPT_INTENT_MISSING');
                $startedAt = $this->parseTimestamp((string) ($firstIntent['content']['claimed_at'] ?? ''));
                $deadline = $startedAt->modify('+' . $normalizedPolicy['max_total_window_seconds'] . ' seconds');
                if ($nowUtc > $deadline) return ['status' => 'RETRY_WINDOW_EXPIRED', 'campaign_key' => $campaignKey];
            }

            return [
                'status' => 'READY_TO_ATTEMPT',
                'campaign_key' => $campaignKey,
                'attempt_no' => $attemptNo,
                'attempt_id' => $intentId,
                'request_id' => 'r-' . hash('sha256', $campaignKey . ':' . $attemptNo),
                'object_ref' => $objectRef,
                'expected_content_hash' => $expectedContentHash,
                'network_policy_revalidation' => 'REQUIRED_INSIDE_ADAPTER_EACH_CALL',
            ];
        }
        return ['status' => 'RETRY_BUDGET_EXHAUSTED', 'campaign_key' => $campaignKey];
    }

    /**
     * Execute at most one attempt for one immutable resolution campaign.
     *
     * @param array{owner_id:string,object_type:string,stable_id:string,revision_id:int} $objectRef
     * @param array<string,int> $policy
     * @return array<string,mixed>
     */
    public function runNext(
        array $objectRef,
        string $expectedContentHash,
        string $resolutionRunId,
        string $actor,
        string $now,
        array $policy = [],
        ?callable $lifecycleObserver = null
    ): array {
        $this->assertObjectRef($objectRef);
        if (preg_match('/\A[a-f0-9]{64}\z/', $expectedContentHash) !== 1) {
            throw new InvalidArgumentException('AL27285_EXPECTED_CONTENT_HASH_INVALID');
        }
        if (preg_match('/\A[a-zA-Z0-9._:-]{1,128}\z/', $resolutionRunId) !== 1
            || trim($actor) === '' || strlen($actor) > 256) {
            throw new InvalidArgumentException('AL27285_RUN_ID_OR_ACTOR_INVALID');
        }
        $nowUtc = $this->parseTimestamp($now);
        $normalizedPolicy = $this->normalizePolicy($policy);

        $campaignBody = [
            'schema_version' => self::SCHEMA_VERSION,
            'object_ref' => $objectRef,
            'expected_content_hash' => $expectedContentHash,
            'resolution_run_id' => $resolutionRunId,
            'policy' => $normalizedPolicy,
        ];
        $campaignKey = hash('sha256', MemoryRepository::encodeCanonical($campaignBody));

        for ($attemptNo = 1; $attemptNo <= $normalizedPolicy['max_attempts']; $attemptNo++) {
            $intentId = $this->intentId($campaignKey, $attemptNo);
            $outcomeId = $this->outcomeId($intentId);
            $outcomeRecord = $this->readVerifiedRecord($outcomeId, self::OUTCOME_TYPE);

            if ($outcomeRecord !== null) {
                $outcome = $outcomeRecord['content'];
                if (($outcome['campaign_key'] ?? null) !== $campaignKey
                    || ($outcome['attempt_no'] ?? null) !== $attemptNo
                    || ($outcome['intent_id'] ?? null) !== $intentId
                    || ($outcome['object_ref'] ?? null) !== $objectRef
                    || ($outcome['expected_content_hash'] ?? null) !== $expectedContentHash) {
                    throw new InvalidArgumentException('AL27285_OUTCOME_IDENTITY_MISMATCH');
                }
                $decision = $outcome['decision'] ?? null;
                if ($decision === 'SUCCEEDED') {
                    return $this->result('RESOLUTION_SUCCEEDED', $campaignKey, $attemptNo, $outcome, null);
                }
                if ($decision === 'TERMINAL_FAILURE') {
                    return $this->result('RESOLUTION_STOPPED', $campaignKey, $attemptNo, $outcome, null);
                }
                if ($decision !== 'RETRY_SCHEDULED') {
                    throw new InvalidArgumentException('AL27285_OUTCOME_DECISION_INVALID');
                }
                if ($attemptNo >= $normalizedPolicy['max_attempts']) {
                    return $this->result('RETRY_BUDGET_EXHAUSTED', $campaignKey, $attemptNo, $outcome, null);
                }
                $notBefore = $this->parseTimestamp((string) ($outcome['next_attempt_not_before'] ?? ''));
                if ($nowUtc < $notBefore) {
                    return $this->result('WAITING_UNTIL', $campaignKey, $attemptNo, $outcome, null);
                }
                continue;
            }

            $intentRecord = $this->readVerifiedRecord($intentId, self::INTENT_TYPE);
            if ($intentRecord !== null) {
                $intentContent = $intentRecord['content'];
                if (($intentContent['campaign_key'] ?? null) !== $campaignKey
                    || ($intentContent['attempt_no'] ?? null) !== $attemptNo
                    || ($intentContent['object_ref'] ?? null) !== $objectRef
                    || ($intentContent['expected_content_hash'] ?? null) !== $expectedContentHash) {
                    throw new InvalidArgumentException('AL27285_INTENT_IDENTITY_MISMATCH');
                }
                // A worker may have died after intent commit and before outcome
                // commit. Replaying could conceal an unknown prior remote read.
                return [
                    'status' => 'ATTEMPT_OUTCOME_UNKNOWN',
                    'campaign_key' => $campaignKey,
                    'attempt_no' => $attemptNo,
                    'intent_id' => $intentId,
                    'outcome_id' => $outcomeId,
                    'recovery' => 'HUMAN_REVIEW_REQUIRED',
                    'automatic_replay' => 'FORBIDDEN',
                    'scientific_validation' => 'NOT_PERFORMED',
                    'claim_truth_changed' => false,
                    'canonical_promotion' => 'NOT_PROMOTED',
                ];
            }

            if ($attemptNo > 1) {
                $firstIntent = $this->readVerifiedRecord($this->intentId($campaignKey, 1), self::INTENT_TYPE);
                if ($firstIntent === null) {
                    throw new InvalidArgumentException('AL27285_FIRST_ATTEMPT_INTENT_MISSING');
                }
                $startedAt = $this->parseTimestamp((string) ($firstIntent['content']['claimed_at'] ?? ''));
                $campaignDeadline = $startedAt->modify('+' . $normalizedPolicy['max_total_window_seconds'] . ' seconds');
                if ($nowUtc > $campaignDeadline) {
                    return [
                        'status' => 'RETRY_WINDOW_EXPIRED',
                        'campaign_key' => $campaignKey,
                        'attempt_no' => $attemptNo,
                        'automatic_replay' => 'FORBIDDEN',
                        'diagnostic_code' => 'TOTAL_RETRY_WINDOW_EXPIRED',
                    ];
                }
            }

            $intent = [
                'schema_version' => self::SCHEMA_VERSION,
                'service_id' => self::SERVICE_ID,
                'campaign_key' => $campaignKey,
                'attempt_id' => $intentId,
                'attempt_no' => $attemptNo,
                'object_ref' => $objectRef,
                'expected_content_hash' => $expectedContentHash,
                'resolution_run_id' => $resolutionRunId,
                'policy' => $normalizedPolicy,
                'claimed_at' => $nowUtc->format('Y-m-d\TH:i:s\Z'),
                'initiated_by' => $actor,
                'latest_fallback' => 'FORBIDDEN',
                'network_policy_revalidation' => 'REQUIRED_INSIDE_ADAPTER_EACH_CALL',
            ];

            try {
                $this->memory->storeRecord([
                    'record_id' => $intentId,
                    'namespace' => self::MEMORY_NAMESPACE,
                    'record_type' => self::INTENT_TYPE,
                    'logical_key' => $campaignKey . ':' . $attemptNo,
                    'title' => 'Owner resolution attempt intent ' . substr($campaignKey, 0, 12) . '-' . $attemptNo,
                    'content' => $intent,
                    'status' => 'candidate',
                    'created_by' => $actor,
                    'created_at' => $intent['claimed_at'],
                    'change_reason' => 'immutable_owner_resolution_attempt_intent',
                ]);
            } catch (Throwable $error) {
                $raced = $this->readVerifiedRecord($intentId, self::INTENT_TYPE);
                if ($raced !== null) {
                    return [
                        'status' => 'ATTEMPT_CLAIMED_BY_OTHER_EXECUTOR',
                        'campaign_key' => $campaignKey,
                        'attempt_no' => $attemptNo,
                        'intent_id' => $intentId,
                        'automatic_replay' => 'FORBIDDEN',
                    ];
                }
                throw $error;
            }

            if ($lifecycleObserver !== null) {
                $lifecycleObserver('ATTEMPT_INTENT_COMMITTED', [
                    'attempt_intent_id' => $intentId,
                    'attempt_outcome_id' => $outcomeId,
                    'attempt_no' => $attemptNo,
                ]);
                $lifecycleObserver('REMOTE_CALL_STARTED', [
                    'attempt_intent_id' => $intentId,
                    'attempt_outcome_id' => $outcomeId,
                    'attempt_no' => $attemptNo,
                ]);
            }

            try {
                $read = $this->reader->readExact($objectRef);
            } catch (Throwable $error) {
                $read = [
                    'status' => 'EXACT_REVISION_READ_FAILED',
                    'diagnostics' => [['code' => 'ADAPTER_INVOCATION_EXCEPTION']],
                ];
            }

            [$decision, $diagnostic, $returnedHash] = $this->classify($read, $objectRef, $expectedContentHash);
            $delay = null;
            $nextAt = null;
            if ($decision === 'RETRY_SCHEDULED') {
                if ($attemptNo >= $normalizedPolicy['max_attempts']) {
                    $decision = 'TERMINAL_FAILURE';
                    $diagnostic = 'RETRY_BUDGET_EXHAUSTED';
                } else {
                    $delay = $this->deterministicDelay($campaignKey, $attemptNo, $normalizedPolicy);
                    $nextAt = $nowUtc->modify('+' . $delay . ' seconds')->format('Y-m-d\TH:i:s\Z');
                    $firstIntent = $this->readVerifiedRecord($this->intentId($campaignKey, 1), self::INTENT_TYPE);
                    if ($firstIntent === null) {
                        throw new InvalidArgumentException('AL27285_FIRST_ATTEMPT_INTENT_MISSING');
                    }
                    $startedAt = $this->parseTimestamp((string) ($firstIntent['content']['claimed_at'] ?? ''));
                    $deadline = $startedAt->modify('+' . $normalizedPolicy['max_total_window_seconds'] . ' seconds');
                    if ($this->parseTimestamp($nextAt) > $deadline) {
                        $decision = 'TERMINAL_FAILURE';
                        $diagnostic = 'TOTAL_RETRY_WINDOW_EXCEEDED';
                        $delay = null;
                        $nextAt = null;
                    }
                }
            }

            $outcome = [
                'schema_version' => self::SCHEMA_VERSION,
                'service_id' => self::SERVICE_ID,
                'campaign_key' => $campaignKey,
                'intent_id' => $intentId,
                'attempt_no' => $attemptNo,
                'object_ref' => $objectRef,
                'expected_content_hash' => $expectedContentHash,
                'returned_content_hash' => $returnedHash,
                'decision' => $decision,
                'diagnostic_code' => $diagnostic,
                'retryable' => $decision === 'RETRY_SCHEDULED',
                'delay_seconds' => $delay,
                'next_attempt_not_before' => $nextAt,
                'recorded_at' => $nowUtc->format('Y-m-d\TH:i:s\Z'),
                'latest_fallback' => 'FORBIDDEN',
                'network_policy_revalidation' => 'REQUIRED_ON_NEXT_ADAPTER_CALL',
                'owner_authenticity' => 'NOT_VERIFIED_BY_CONTROLLER',
                'scientific_validation' => 'NOT_PERFORMED',
                'claim_truth_changed' => false,
                'canonical_promotion' => 'NOT_PROMOTED',
                'execution_authorized' => false,
            ];

            $this->memory->storeRecord([
                'record_id' => $outcomeId,
                'namespace' => self::MEMORY_NAMESPACE,
                'record_type' => self::OUTCOME_TYPE,
                'logical_key' => $campaignKey . ':' . $attemptNo,
                'title' => 'Owner resolution attempt outcome ' . substr($campaignKey, 0, 12) . '-' . $attemptNo,
                'content' => $outcome,
                'status' => 'candidate',
                'created_by' => $actor,
                'created_at' => $outcome['recorded_at'],
                'change_reason' => 'immutable_owner_resolution_attempt_outcome',
            ]);

            if ($lifecycleObserver !== null) {
                $lifecycleObserver('ATTEMPT_OUTCOME_COMMITTED', [
                    'attempt_intent_id' => $intentId,
                    'attempt_outcome_id' => $outcomeId,
                    'attempt_no' => $attemptNo,
                    'diagnostic_code' => $diagnostic,
                ]);
            }

            $responseContent = $decision === 'SUCCEEDED' && is_array($read['content'] ?? null)
                ? $read['content'] : null;
            return $this->result(
                $decision === 'SUCCEEDED' ? 'RESOLUTION_SUCCEEDED'
                    : ($decision === 'RETRY_SCHEDULED' ? 'WAITING_UNTIL' : 'RESOLUTION_STOPPED'),
                $campaignKey,
                $attemptNo,
                $outcome,
                $responseContent,
                true
            );
        }

        return [
            'status' => 'RETRY_BUDGET_EXHAUSTED',
            'campaign_key' => $campaignKey,
            'automatic_replay' => 'FORBIDDEN',
            'scientific_validation' => 'NOT_PERFORMED',
        ];
    }

    /** @param array<string,mixed> $read @param array<string,mixed> $ref @return array{string,?string,?string} */
    private function classify(array $read, array $ref, string $expectedHash): array
    {
        if (($read['status'] ?? null) === 'EXACT_REVISION_READ') {
            if (($read['record_id'] ?? null) !== $ref['stable_id']
                || ($read['record_type'] ?? null) !== $ref['object_type']
                || ($read['version_no'] ?? null) !== $ref['revision_id']
                || !is_string($read['content_hash'] ?? null)
                || preg_match('/\A[a-f0-9]{64}\z/', $read['content_hash']) !== 1
                || !is_array($read['content'] ?? null)
                || array_is_list($read['content'])) {
                return ['TERMINAL_FAILURE', 'EXACT_IDENTITY_OR_ENVELOPE_MISMATCH', null];
            }
            try {
                $canonical = MemoryRepository::encodeCanonical($read['content']);
            } catch (Throwable) {
                return ['TERMINAL_FAILURE', 'CANONICAL_CONTENT_ENCODING_FAILED', null];
            }
            if (strlen($canonical) > OwnerResolutionAdapterRegistry::MAX_RESPONSE_BYTES) {
                return ['TERMINAL_FAILURE', 'OWNER_ADAPTER_RESPONSE_BUDGET_EXCEEDED', null];
            }
            $actual = hash('sha256', $canonical);
            if (!hash_equals($actual, $read['content_hash'])) {
                return ['TERMINAL_FAILURE', 'ADAPTER_CONTENT_HASH_MISMATCH', $actual];
            }
            if (!hash_equals($expectedHash, $actual)) {
                return ['TERMINAL_FAILURE', 'PINNED_CONTENT_HASH_MISMATCH', $actual];
            }
            return ['SUCCEEDED', null, $actual];
        }

        $code = $read['diagnostics'][0]['code'] ?? null;
        if (!is_string($code) || preg_match('/\A[A-Z0-9_]{3,96}\z/', $code) !== 1) {
            $code = 'OWNER_ADAPTER_RESPONSE_INVALID';
        }
        if (in_array($code, self::RETRYABLE_CODES, true)) {
            return ['RETRY_SCHEDULED', $code, null];
        }
        return ['TERMINAL_FAILURE', $code, null];
    }

    /** @param array<string,int> $policy @return array<string,int> */
    private function normalizePolicy(array $policy): array
    {
        $defaults = [
            'max_attempts' => 3,
            'base_delay_seconds' => 5,
            'max_delay_seconds' => 300,
            'max_total_window_seconds' => 3600,
        ];
        if (array_diff(array_keys($policy), array_keys($defaults)) !== []) {
            throw new InvalidArgumentException('AL27285_POLICY_UNKNOWN_FIELDS');
        }
        $normalized = $defaults;
        foreach ($policy as $key => $value) {
            if (!is_int($value)) {
                throw new InvalidArgumentException('AL27285_POLICY_VALUE_INVALID');
            }
            $normalized[$key] = $value;
        }
        if ($normalized['max_attempts'] < 1 || $normalized['max_attempts'] > self::MAX_ATTEMPTS
            || $normalized['base_delay_seconds'] < 1 || $normalized['base_delay_seconds'] > self::MAX_BASE_DELAY_SECONDS
            || $normalized['max_delay_seconds'] < $normalized['base_delay_seconds']
            || $normalized['max_delay_seconds'] > self::MAX_DELAY_SECONDS
            || $normalized['max_total_window_seconds'] < 1
            || $normalized['max_total_window_seconds'] > self::MAX_TOTAL_WINDOW_SECONDS) {
            throw new InvalidArgumentException('AL27285_POLICY_BOUNDS_INVALID');
        }
        return $normalized;
    }

    /** @param array<string,int> $policy */
    private function deterministicDelay(string $campaignKey, int $attemptNo, array $policy): int
    {
        $exponent = min(20, max(0, $attemptNo - 1));
        $cap = min($policy['max_delay_seconds'], $policy['base_delay_seconds'] * (2 ** $exponent));
        $floor = max(1, (int) floor($cap / 2));
        $span = $cap - $floor + 1;
        $seed = hexdec(substr(hash('sha256', $campaignKey . ':' . $attemptNo), 0, 7));
        return $floor + ((int) $seed % $span);
    }

    /** @return array<string,mixed>|null */
    private function readVerifiedRecord(string $recordId, string $recordType): ?array
    {
        $record = $this->memory->getRecord($recordId, 1);
        if ($record === null) return null;
        if (($record['record_type'] ?? null) !== $recordType
            || ($record['namespace_key'] ?? null) !== self::MEMORY_NAMESPACE
            || (int) ($record['version_no'] ?? 0) !== 1
            || (int) ($record['current_version'] ?? 0) !== 1
            || !is_array($record['content'] ?? null)) {
            throw new InvalidArgumentException('AL27285_IMMUTABLE_RECORD_IDENTITY_INVALID');
        }
        $hash = hash('sha256', MemoryRepository::encodeCanonical($record['content']));
        if (!is_string($record['content_hash'] ?? null) || !hash_equals($record['content_hash'], $hash)) {
            throw new InvalidArgumentException('AL27285_IMMUTABLE_RECORD_HASH_MISMATCH');
        }
        return $record;
    }

    private function intentId(string $campaignKey, int $attemptNo): string
    {
        return 'ORAI-' . hash('sha256', $campaignKey . ':' . $attemptNo);
    }

    private function outcomeId(string $intentId): string
    {
        return 'ORAO-' . hash('sha256', $intentId);
    }

    /** @param array<string,mixed> $ref */
    private function assertObjectRef(array $ref): void
    {
        if (count($ref) !== 4
            || array_diff(array_keys($ref), ['owner_id','object_type','stable_id','revision_id']) !== []
            || array_diff(['owner_id','object_type','stable_id','revision_id'], array_keys($ref)) !== []
            || !is_string($ref['owner_id'] ?? null)
            || preg_match('/\A[a-z][a-z0-9._-]{1,63}\z/', $ref['owner_id']) !== 1
            || !is_string($ref['object_type'] ?? null) || trim($ref['object_type']) === '' || strlen($ref['object_type']) > 128
            || !is_string($ref['stable_id'] ?? null) || trim($ref['stable_id']) === '' || strlen($ref['stable_id']) > 512
            || !is_int($ref['revision_id'] ?? null) || $ref['revision_id'] < 1) {
            throw new InvalidArgumentException('AL27285_EXACT_OBJECT_REF_INVALID');
        }
    }

    private function parseTimestamp(string $value): DateTimeImmutable
    {
        if (preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z\z/', $value) !== 1) {
            throw new InvalidArgumentException('AL27285_TIMESTAMP_INVALID');
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i:s\Z', $value, new DateTimeZone('UTC'));
        $errors = DateTimeImmutable::getLastErrors();
        if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            throw new InvalidArgumentException('AL27285_TIMESTAMP_INVALID');
        }
        return $date;
    }

    /** @param array<string,mixed> $outcome @return array<string,mixed> */
    private function result(
        string $status,
        string $campaignKey,
        int $attemptNo,
        array $outcome,
        ?array $content,
        bool $attemptExecuted = false
    ): array
    {
        return [
            'status' => $status,
            'campaign_key' => $campaignKey,
            'attempt_no' => $attemptNo,
            'attempt_executed' => $attemptExecuted,
            'attempt_id' => $outcome['intent_id'] ?? null,
            'outcome_id' => $this->outcomeId((string) ($outcome['intent_id'] ?? '')),
            'diagnostic_code' => $outcome['diagnostic_code'] ?? null,
            'next_attempt_not_before' => $outcome['next_attempt_not_before'] ?? null,
            'delay_seconds' => $outcome['delay_seconds'] ?? null,
            'content_hash' => $outcome['returned_content_hash'] ?? null,
            'content' => $content,
            'latest_fallback' => 'FORBIDDEN',
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorized' => false,
        ];
    }
}
