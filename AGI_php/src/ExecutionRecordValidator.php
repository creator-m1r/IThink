<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186 — validates an immutable record of one actual execution attempt.
 *
 * This validator checks internal structure and declared evidence links only.
 * It cannot prove that a process really ran, that a host report is truthful,
 * or that output artifacts are scientifically valid.
 */
final class ExecutionRecordValidator
{
    public const VERSION = 'AL-186-PHP-0.1.0';

    private const RUN_ROLES = ['ORIGINAL', 'REPLAY'];
    private const RUN_STATUSES = ['SUCCEEDED', 'FAILED', 'ABORTED', 'PARTIAL'];
    private const TERMINATION_REASONS = ['COMPLETED', 'FAILED', 'TIMEOUT', 'INTERRUPTED', 'OOM', 'SIGNAL', 'CANCELLED'];
    private const STEP_STATUSES = ['SUCCEEDED', 'FAILED', 'SKIPPED', 'ABORTED', 'TIMED_OUT'];

    /** @param array<string,mixed> $record
     *  @return array<string,mixed>
     */
    public function validate(array $record): array
    {
        $issues = [];
        foreach ([
            'schema_id', 'schema_version', 'record_id', 'record_sha256',
            'run_id', 'experiment_id', 'attempt_number', 'run_role',
            'parent_run_id', 'workflow_id', 'workflow_revision',
            'workflow_sha256', 'environment_id', 'environment_manifest_sha256',
            'started_at', 'ended_at', 'duration_monotonic_ns',
            'clock_source', 'clock_uncertainty_ns', 'runner', 'run_status',
            'termination', 'inputs', 'resolved_parameters', 'step_records',
            'outputs', 'log_artifacts', 'resource_observations',
            'warnings', 'deviations', 'missing_observations', 'event_refs',
            'al182_head_hash', 'package_id',
        ] as $field) {
            if (!array_key_exists($field, $record)) {
                $issues[] = $this->issue('REQUIRED_FIELD_MISSING', $field);
            }
        }

        if (($record['schema_id'] ?? null) !== 'ithink.execution-record') {
            $issues[] = $this->issue('SCHEMA_ID_UNSUPPORTED', 'schema_id');
        }
        if (($record['schema_version'] ?? null) !== '1.0.0') {
            $issues[] = $this->issue('SCHEMA_VERSION_UNSUPPORTED', 'schema_version');
        }
        foreach (['record_id', 'run_id', 'experiment_id', 'workflow_id', 'workflow_revision', 'environment_id', 'clock_source'] as $field) {
            if (!$this->nonEmpty($record[$field] ?? null)) {
                $issues[] = $this->issue('IDENTIFIER_INVALID', $field);
            }
        }

        $this->validateRecordDigest($record, $issues);

        if (!is_int($record['attempt_number'] ?? null) || $record['attempt_number'] < 1) {
            $issues[] = $this->issue('ATTEMPT_NUMBER_INVALID', 'attempt_number');
        }
        if (!in_array($record['run_role'] ?? null, self::RUN_ROLES, true)) {
            $issues[] = $this->issue('RUN_ROLE_INVALID', 'run_role');
        }
        if (($record['run_role'] ?? null) === 'ORIGINAL') {
            if (($record['attempt_number'] ?? null) !== 1) {
                $issues[] = $this->issue('ORIGINAL_ATTEMPT_MUST_BE_ONE', 'attempt_number');
            }
            if (($record['parent_run_id'] ?? null) !== null) {
                $issues[] = $this->issue('ORIGINAL_PARENT_MUST_BE_NULL', 'parent_run_id');
            }
        } elseif (($record['run_role'] ?? null) === 'REPLAY') {
            if (!$this->nonEmpty($record['parent_run_id'] ?? null)) {
                $issues[] = $this->issue('REPLAY_PARENT_REQUIRED', 'parent_run_id');
            }
            if (($record['parent_run_id'] ?? null) === ($record['run_id'] ?? null)) {
                $issues[] = $this->issue('RUN_CANNOT_BE_OWN_PARENT', 'parent_run_id');
            }
        }

        foreach (['workflow_sha256', 'environment_manifest_sha256', 'al182_head_hash'] as $field) {
            if (!$this->isSha256($record[$field] ?? null)) {
                $issues[] = $this->issue('DIGEST_INVALID', $field);
            }
        }

        $started = $this->parseTimestamp($record['started_at'] ?? null);
        $ended = $this->parseTimestamp($record['ended_at'] ?? null);
        if ($started === null) {
            $issues[] = $this->issue('START_TIMESTAMP_INVALID', 'started_at');
        }
        if ($ended === null) {
            $issues[] = $this->issue('END_TIMESTAMP_INVALID', 'ended_at');
        }
        if ($started !== null && $ended !== null && $ended < $started) {
            $issues[] = $this->issue('END_BEFORE_START', 'ended_at');
        }
        if (!is_int($record['duration_monotonic_ns'] ?? null) || $record['duration_monotonic_ns'] < 0) {
            $issues[] = $this->issue('MONOTONIC_DURATION_INVALID', 'duration_monotonic_ns');
        }
        if (($record['clock_uncertainty_ns'] ?? null) !== null
            && (!is_int($record['clock_uncertainty_ns']) || $record['clock_uncertainty_ns'] < 0)) {
            $issues[] = $this->issue('CLOCK_UNCERTAINTY_INVALID', 'clock_uncertainty_ns');
        }

        $runner = $record['runner'] ?? null;
        if (!is_array($runner) || !$this->nonEmpty($runner['id'] ?? null)
            || !$this->nonEmpty($runner['version'] ?? null)) {
            $issues[] = $this->issue('RUNNER_IDENTITY_INCOMPLETE', 'runner');
        }

        if (!in_array($record['run_status'] ?? null, self::RUN_STATUSES, true)) {
            $issues[] = $this->issue('RUN_STATUS_INVALID', 'run_status');
        }
        $this->validateTermination($record['termination'] ?? null, $record['run_status'] ?? null, $issues);

        foreach (['inputs', 'outputs', 'log_artifacts'] as $field) {
            $this->validateArtifactList($record[$field] ?? null, $field, $issues);
        }
        foreach (['resolved_parameters', 'resource_observations'] as $field) {
            if (!is_array($record[$field] ?? null)) {
                $issues[] = $this->issue('FIELD_MUST_BE_OBJECT', $field);
            }
        }
        foreach (['warnings', 'deviations', 'missing_observations', 'event_refs'] as $field) {
            if (!is_array($record[$field] ?? null) || !array_is_list($record[$field])) {
                $issues[] = $this->issue('FIELD_MUST_BE_LIST', $field);
            }
        }

        $this->validateSteps($record['step_records'] ?? null, $issues);
        if (($record['run_status'] ?? null) === 'SUCCEEDED' && is_array($record['step_records'] ?? null)) {
            foreach ($record['step_records'] as $index => $step) {
                if (is_array($step) && in_array($step['status'] ?? null, ['FAILED', 'ABORTED', 'TIMED_OUT'], true)) {
                    $issues[] = $this->issue('SUCCESS_RUN_CONTAINS_FAILED_STEP', 'step_records[' . $index . '].status');
                }
            }
        }
        $this->validateEventRefs($record['event_refs'] ?? null, $issues);

        if (($record['package_id'] ?? null) !== null && !$this->nonEmpty($record['package_id'])) {
            $issues[] = $this->issue('PACKAGE_ID_INVALID', 'package_id');
        }

        return [
            'status' => $issues === [] ? 'AL186_EXECUTION_RECORD_VALID' : 'AL186_EXECUTION_RECORD_INVALID',
            'validator_version' => self::VERSION,
            'issue_count' => count($issues),
            'issues' => $issues,
            'claims' => [
                'record_schema_validated' => $issues === [],
                'execution_authenticity_verified' => false,
                'runner_identity_authenticated' => false,
                'artifact_bytes_verified' => false,
                'al182_event_chain_verified' => false,
                'reproduction_established' => false,
                'scientific_validity_verified' => false,
            ],
        ];
    }

    /** @param array<string,mixed> $record */
    private function validateRecordDigest(array $record, array &$issues): void
    {
        $claimed = $record['record_sha256'] ?? null;
        if (!$this->isSha256($claimed)) {
            $issues[] = $this->issue('RECORD_DIGEST_INVALID', 'record_sha256');
            return;
        }
        $copy = $record;
        unset($copy['record_sha256']);
        $actual = hash('sha256', self::canonicalJson($copy));
        if (!hash_equals($claimed, $actual)) {
            $issues[] = $this->issue('RECORD_DIGEST_MISMATCH', 'record_sha256');
        }
    }

    private function validateTermination(mixed $termination, mixed $runStatus, array &$issues): void
    {
        if (!is_array($termination)) {
            $issues[] = $this->issue('TERMINATION_INVALID', 'termination');
            return;
        }
        $reason = $termination['reason'] ?? null;
        if (!in_array($reason, self::TERMINATION_REASONS, true)) {
            $issues[] = $this->issue('TERMINATION_REASON_INVALID', 'termination.reason');
        }
        if (!array_key_exists('exit_code', $termination)
            || ($termination['exit_code'] !== null && !is_int($termination['exit_code']))) {
            $issues[] = $this->issue('EXIT_CODE_INVALID', 'termination.exit_code');
        }
        if (isset($termination['signal']) && (!is_int($termination['signal']) || $termination['signal'] < 1)) {
            $issues[] = $this->issue('SIGNAL_INVALID', 'termination.signal');
        }
        if ($reason === 'COMPLETED' && ($termination['exit_code'] ?? null) !== 0) {
            $issues[] = $this->issue('COMPLETED_REQUIRES_ZERO_EXIT_CODE', 'termination.exit_code');
        }
        if (in_array($reason, ['TIMEOUT', 'INTERRUPTED', 'OOM', 'SIGNAL', 'CANCELLED'], true)
            && ($termination['exit_code'] ?? null) === 0) {
            $issues[] = $this->issue('ABNORMAL_TERMINATION_CANNOT_HAVE_ZERO_EXIT', 'termination.exit_code');
        }
        if ($reason === 'SIGNAL' && !isset($termination['signal'])) {
            $issues[] = $this->issue('SIGNAL_NUMBER_REQUIRED', 'termination.signal');
        }
        if ($reason !== 'SIGNAL' && isset($termination['signal'])) {
            $issues[] = $this->issue('UNEXPECTED_SIGNAL_NUMBER', 'termination.signal');
        }
        if ($runStatus === 'SUCCEEDED' && $reason !== 'COMPLETED') {
            $issues[] = $this->issue('SUCCESS_STATUS_TERMINATION_MISMATCH', 'run_status');
        }
        if ($runStatus === 'SUCCEEDED' && ($termination['exit_code'] ?? null) !== 0) {
            $issues[] = $this->issue('SUCCESS_STATUS_EXIT_CODE_MISMATCH', 'termination.exit_code');
        }
        if ($runStatus === 'FAILED' && in_array($reason, ['COMPLETED', 'CANCELLED'], true)) {
            $issues[] = $this->issue('FAILED_STATUS_TERMINATION_MISMATCH', 'run_status');
        }
        if ($runStatus === 'ABORTED' && !in_array($reason, ['INTERRUPTED', 'TIMEOUT', 'OOM', 'SIGNAL', 'CANCELLED'], true)) {
            $issues[] = $this->issue('ABORTED_STATUS_TERMINATION_MISMATCH', 'run_status');
        }
    }

    private function validateArtifactList(mixed $artifacts, string $field, array &$issues): void
    {
        if (!is_array($artifacts) || !array_is_list($artifacts)) {
            $issues[] = $this->issue('ARTIFACT_FIELD_MUST_BE_LIST', $field);
            return;
        }
        $seen = [];
        foreach ($artifacts as $index => $artifact) {
            $path = $field . '[' . $index . ']';
            if (!is_array($artifact)) {
                $issues[] = $this->issue('ARTIFACT_REFERENCE_INVALID', $path);
                continue;
            }
            foreach (['artifact_id', 'sha256', 'byte_length', 'role'] as $key) {
                if (!array_key_exists($key, $artifact)) {
                    $issues[] = $this->issue('ARTIFACT_REFERENCE_FIELD_MISSING', $path . '.' . $key);
                }
            }
            $id = $artifact['artifact_id'] ?? null;
            if (!$this->nonEmpty($id)) {
                $issues[] = $this->issue('ARTIFACT_ID_INVALID', $path . '.artifact_id');
            } elseif (isset($seen[$id])) {
                $issues[] = $this->issue('ARTIFACT_ID_DUPLICATE', $path . '.artifact_id');
            } else {
                $seen[$id] = true;
            }
            if (!$this->isSha256($artifact['sha256'] ?? null)) {
                $issues[] = $this->issue('ARTIFACT_SHA256_INVALID', $path . '.sha256');
            }
            if (isset($artifact['sha512']) && !$this->isSha512($artifact['sha512'])) {
                $issues[] = $this->issue('ARTIFACT_SHA512_INVALID', $path . '.sha512');
            }
            if (!is_int($artifact['byte_length'] ?? null) || $artifact['byte_length'] < 0) {
                $issues[] = $this->issue('ARTIFACT_BYTE_LENGTH_INVALID', $path . '.byte_length');
            }
            if (!$this->nonEmpty($artifact['role'] ?? null)) {
                $issues[] = $this->issue('ARTIFACT_ROLE_INVALID', $path . '.role');
            }
        }
    }

    private function validateSteps(mixed $steps, array &$issues): void
    {
        if (!is_array($steps) || !array_is_list($steps) || $steps === []) {
            $issues[] = $this->issue('STEP_RECORDS_MUST_BE_NON_EMPTY_LIST', 'step_records');
            return;
        }
        $seen = [];
        foreach ($steps as $index => $step) {
            $path = 'step_records[' . $index . ']';
            if (!is_array($step)) {
                $issues[] = $this->issue('STEP_RECORD_INVALID', $path);
                continue;
            }
            $id = $step['step_id'] ?? null;
            if (!$this->nonEmpty($id)) {
                $issues[] = $this->issue('STEP_ID_INVALID', $path . '.step_id');
            } elseif (isset($seen[$id])) {
                $issues[] = $this->issue('STEP_ID_DUPLICATE', $path . '.step_id');
            } else {
                $seen[$id] = true;
            }
            if (($step['order'] ?? null) !== $index + 1) {
                $issues[] = $this->issue('STEP_ORDER_INVALID', $path . '.order');
            }
            if (!in_array($step['status'] ?? null, self::STEP_STATUSES, true)) {
                $issues[] = $this->issue('STEP_STATUS_INVALID', $path . '.status');
            }
            if (!is_array($step['argv'] ?? null) || !array_is_list($step['argv']) || $step['argv'] === []) {
                $issues[] = $this->issue('STEP_ARGV_INVALID', $path . '.argv');
            } else {
                foreach ($step['argv'] as $argIndex => $arg) {
                    if (!is_string($arg) || str_contains($arg, "\0")) {
                        $issues[] = $this->issue('STEP_ARGV_ELEMENT_INVALID', $path . '.argv[' . $argIndex . ']');
                    }
                }
            }
            if (!array_key_exists('exit_code', $step)
                || ($step['exit_code'] !== null && !is_int($step['exit_code']))) {
                $issues[] = $this->issue('STEP_EXIT_CODE_INVALID', $path . '.exit_code');
            }
            if (isset($step['started_at']) && $this->parseTimestamp($step['started_at']) === null) {
                $issues[] = $this->issue('STEP_START_TIMESTAMP_INVALID', $path . '.started_at');
            }
            $stepStart = isset($step['started_at']) ? $this->parseTimestamp($step['started_at']) : null;
            $stepEnd = isset($step['ended_at']) ? $this->parseTimestamp($step['ended_at']) : null;
            if (isset($step['ended_at']) && $stepEnd === null) {
                $issues[] = $this->issue('STEP_END_TIMESTAMP_INVALID', $path . '.ended_at');
            }
            if ($stepStart !== null && $stepEnd !== null && $stepEnd < $stepStart) {
                $issues[] = $this->issue('STEP_END_BEFORE_START', $path . '.ended_at');
            }
        }
    }

    private function validateEventRefs(mixed $refs, array &$issues): void
    {
        if (!is_array($refs) || !array_is_list($refs) || $refs === []) {
            $issues[] = $this->issue('EVENT_REFERENCES_MUST_BE_NON_EMPTY_LIST', 'event_refs');
            return;
        }
        $seen = [];
        foreach ($refs as $index => $ref) {
            $path = 'event_refs[' . $index . ']';
            if (!is_array($ref) || !$this->nonEmpty($ref['event_id'] ?? null)
                || !$this->isSha256($ref['event_hash'] ?? null)) {
                $issues[] = $this->issue('EVENT_REFERENCE_INVALID', $path);
                continue;
            }
            if (isset($seen[$ref['event_id']])) {
                $issues[] = $this->issue('EVENT_REFERENCE_DUPLICATE', $path . '.event_id');
            }
            $seen[$ref['event_id']] = true;
        }
    }

    private function parseTimestamp(mixed $value): ?\DateTimeImmutable
    {
        if (!is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $value) !== 1) {
            return null;
        }
        try {
            return new \DateTimeImmutable($value);
        } catch (\Throwable) {
            return null;
        }
    }

    private function nonEmpty(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

    private function isSha256(mixed $value): bool
    {
        return is_string($value) && preg_match('/^[a-f0-9]{64}$/i', $value) === 1;
    }

    private function isSha512(mixed $value): bool
    {
        return is_string($value) && preg_match('/^[a-f0-9]{128}$/i', $value) === 1;
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }

    /** Deterministic JSON used only to verify the record's declared digest. */
    public static function canonicalJson(mixed $value): string
    {
        $normalized = self::sortRecursively($value);
        $json = json_encode($normalized, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
        return $json;
    }

    private static function sortRecursively(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map([self::class, 'sortRecursively'], $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $entry) {
            $value[$key] = self::sortRecursively($entry);
        }
        return $value;
    }

    /** @param array<string,mixed> $record */
    public static function seal(array $record): array
    {
        unset($record['record_sha256']);
        $record['record_sha256'] = hash('sha256', self::canonicalJson($record));
        return $record;
    }
}
