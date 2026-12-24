<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

use InvalidArgumentException;
use JsonException;

/**
 * AL-560.29 vertical slice: deterministic checkpoint integrity and resume admission.
 *
 * This component assesses whether a captured working-state checkpoint may be
 * restored. It does not execute procedures, replay pending operations, refresh
 * credentials, authorize external effects, or persist the checkpoint.
 */
final class CycleCheckpointProtocol
{
    private const RESUMABLE = [
        'INTERRUPTED',
        'SUSPENDED',
        'WAITING_FOR_INPUT',
        'BLOCKED',
        'DEGRADED',
    ];

    /** @param array<string,mixed> $payload */
    public function digestPayload(array $payload): string
    {
        $canonical = self::canonicalize($payload);
        try {
            $encoded = json_encode(
                $canonical,
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            );
        } catch (JsonException $exception) {
            throw new InvalidArgumentException('AL560_CHECKPOINT_PAYLOAD_NOT_CANONICALIZABLE', 0, $exception);
        }
        return hash('sha256', $encoded);
    }

    /**
     * @param array<string,mixed> $checkpoint
     * @return array{status:string,reason_codes:list<string>,may_restore_working_state:bool,may_replay_pending_operations:bool,may_perform_external_effects:bool}
     */
    public function assessResume(array $checkpoint, array $request): array
    {
        $reject = static function (string $status, string $reason): array {
            return [
                'status' => $status,
                'reason_codes' => [$reason],
                'may_restore_working_state' => false,
                'may_replay_pending_operations' => false,
                'may_perform_external_effects' => false,
            ];
        };

        foreach ([
            'system_identity', 'cycle_id', 'checkpoint_id', 'stage',
            'lifecycle_state', 'state_version', 'sequence',
            'policy_versions', 'payload', 'payload_digest', 'checkpoint_digest',
            'previous_checkpoint_digest', 'pending_operation_ids', 'provenance_refs',
        ] as $field) {
            if (!array_key_exists($field, $checkpoint)) {
                return $reject('INVALID_CHECKPOINT', 'CHECKPOINT_FIELD_MISSING:' . $field);
            }
        }

        foreach (['system_identity', 'cycle_id', 'checkpoint_id', 'stage', 'lifecycle_state'] as $field) {
            if (!is_string($checkpoint[$field]) || trim($checkpoint[$field]) === '') {
                return $reject('INVALID_CHECKPOINT', 'CHECKPOINT_FIELD_INVALID:' . $field);
            }
        }
        if (!is_int($checkpoint['state_version']) || $checkpoint['state_version'] < 1 ||
            !is_int($checkpoint['sequence']) || $checkpoint['sequence'] < 1) {
            return $reject('INVALID_CHECKPOINT', 'CHECKPOINT_VERSION_OR_SEQUENCE_INVALID');
        }
        if (!is_array($checkpoint['policy_versions']) || !is_array($checkpoint['payload']) ||
            !is_array($checkpoint['pending_operation_ids']) ||
            !array_is_list($checkpoint['pending_operation_ids']) ||
            !is_array($checkpoint['provenance_refs']) ||
            !array_is_list($checkpoint['provenance_refs']) ||
            $checkpoint['provenance_refs'] === []) {
            return $reject('INVALID_CHECKPOINT', 'CHECKPOINT_COLLECTION_INVALID');
        }
        if ($checkpoint['policy_versions'] === [] ||
            !self::allNonEmptyStrings($checkpoint['policy_versions'], false) ||
            !self::allNonEmptyStrings($checkpoint['pending_operation_ids'], true) ||
            !self::allNonEmptyStrings($checkpoint['provenance_refs'], true)) {
            return $reject('INVALID_CHECKPOINT', 'CHECKPOINT_REFERENCE_COLLECTION_INVALID');
        }
        foreach (['payload_digest', 'checkpoint_digest'] as $field) {
            if (!is_string($checkpoint[$field]) || !preg_match('/\A[a-f0-9]{64}\z/D', $checkpoint[$field])) {
                return $reject('INVALID_CHECKPOINT', 'CHECKPOINT_DIGEST_INVALID:' . $field);
            }
        }
        if ($checkpoint['previous_checkpoint_digest'] !== '' &&
            (!is_string($checkpoint['previous_checkpoint_digest']) ||
             !preg_match('/\A[a-f0-9]{64}\z/D', $checkpoint['previous_checkpoint_digest']))) {
            return $reject('INVALID_CHECKPOINT', 'CHECKPOINT_PREVIOUS_DIGEST_INVALID');
        }
        if (!hash_equals($checkpoint['payload_digest'], $this->digestPayload($checkpoint['payload']))) {
            return $reject('INVALID_CHECKPOINT', 'CHECKPOINT_PAYLOAD_DIGEST_MISMATCH');
        }
        if (($request['integrity_verified'] ?? false) !== true ||
            ($request['verified_checkpoint_digest'] ?? null) !== $checkpoint['checkpoint_digest']) {
            return $reject('INVALID_CHECKPOINT', 'CHECKPOINT_INTEGRITY_NOT_VERIFIED');
        }
        if (($request['system_identity'] ?? null) !== $checkpoint['system_identity']) {
            return $reject('IDENTITY_MISMATCH', 'COGNITIVE_IDENTITY_MISMATCH');
        }
        if (($request['cycle_id'] ?? null) !== $checkpoint['cycle_id']) {
            return $reject('CYCLE_MISMATCH', 'CYCLE_ID_MISMATCH');
        }
        if (($request['expected_state_version'] ?? null) !== $checkpoint['state_version']) {
            return $reject('STATE_VERSION_CONFLICT', 'WORKING_STATE_VERSION_CONFLICT');
        }
        if (!in_array($checkpoint['lifecycle_state'], self::RESUMABLE, true)) {
            return $reject('TERMINAL_CHECKPOINT', 'CHECKPOINT_LIFECYCLE_NOT_RESUMABLE');
        }
        if (!is_array($request['current_policy_versions'] ?? null) ||
            self::canonicalize($request['current_policy_versions']) !== self::canonicalize($checkpoint['policy_versions'])) {
            return $reject('POLICY_REVALIDATION_REQUIRED', 'POLICY_VERSION_CHANGED');
        }
        if ($checkpoint['pending_operation_ids'] !== []) {
            return $reject('PENDING_OPERATION_RECONCILIATION_REQUIRED', 'PENDING_OPERATIONS_REQUIRE_RECONCILIATION');
        }
        if (($request['authorization_context_fresh'] ?? false) !== true) {
            return $reject('AUTHORIZATION_REFRESH_REQUIRED', 'AUTHORIZATION_CONTEXT_MUST_BE_REFRESHED');
        }

        return [
            'status' => 'ADMISSIBLE',
            'reason_codes' => ['CHECKPOINT_RESUME_ADMISSIBLE'],
            'may_restore_working_state' => true,
            'may_replay_pending_operations' => false,
            'may_perform_external_effects' => false,
        ];
    }

    /**
     * @param array<mixed> $values
     */
    private static function allNonEmptyStrings(array $values, bool $list): bool
    {
        if ($list && !array_is_list($values)) {
            return false;
        }
        foreach ($values as $key => $value) {
            if ((!$list && (!is_string($key) || trim($key) === '')) ||
                !is_string($value) || trim($value) === '') {
                return false;
            }
        }
        return true;
    }

    private static function canonicalize(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map([self::class, 'canonicalize'], $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $child) {
            $value[$key] = self::canonicalize($child);
        }
        return $value;
    }
}
