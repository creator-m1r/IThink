<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186 — validates a frozen workflow description without executing it.
 *
 * The validator treats argv as data. It never invokes a process, resolves a
 * command through PATH, downloads dependencies, or evaluates shell content.
 */
final class WorkflowDefinitionValidator
{
    public const VERSION = 'AL-186-PHP-0.1.0';

    /** @param array<string,mixed> $workflow
     *  @return array<string,mixed>
     */
    public function validate(array $workflow): array
    {
        $issues = [];
        foreach ([
            'schema_id', 'schema_version', 'workflow_id', 'revision',
            'definition_sha256', 'runner', 'steps', 'inputs', 'outputs',
            'parameters', 'network_policy', 'side_effects', 'safety',
        ] as $field) {
            if (!array_key_exists($field, $workflow)) {
                $issues[] = $this->issue('REQUIRED_FIELD_MISSING', $field);
            }
        }

        if (($workflow['schema_id'] ?? null) !== 'ithink.workflow-definition') {
            $issues[] = $this->issue('SCHEMA_ID_UNSUPPORTED', 'schema_id');
        }
        if (($workflow['schema_version'] ?? null) !== '1.0.0') {
            $issues[] = $this->issue('SCHEMA_VERSION_UNSUPPORTED', 'schema_version');
        }
        foreach (['workflow_id', 'revision'] as $field) {
            if (!$this->nonEmpty($workflow[$field] ?? null)) {
                $issues[] = $this->issue('IDENTIFIER_INVALID', $field);
            }
        }
        if (!$this->isSha256($workflow['definition_sha256'] ?? null)) {
            $issues[] = $this->issue('DEFINITION_DIGEST_INVALID', 'definition_sha256');
        }

        $runner = $workflow['runner'] ?? null;
        if (!is_array($runner) || !$this->nonEmpty($runner['id'] ?? null)
            || !$this->nonEmpty($runner['version'] ?? null)) {
            $issues[] = $this->issue('RUNNER_IDENTITY_INCOMPLETE', 'runner');
        }

        $steps = $workflow['steps'] ?? null;
        if (!is_array($steps) || !array_is_list($steps) || $steps === []) {
            $issues[] = $this->issue('STEPS_MUST_BE_NON_EMPTY_LIST', 'steps');
            $steps = [];
        }
        $seenIds = [];
        foreach ($steps as $index => $step) {
            $path = 'steps[' . $index . ']';
            if (!is_array($step)) {
                $issues[] = $this->issue('STEP_INVALID', $path);
                continue;
            }
            $id = $step['step_id'] ?? null;
            if (!$this->nonEmpty($id)) {
                $issues[] = $this->issue('STEP_ID_INVALID', $path . '.step_id');
            } elseif (isset($seenIds[$id])) {
                $issues[] = $this->issue('STEP_ID_DUPLICATE', $path . '.step_id');
            } else {
                $seenIds[$id] = true;
            }
            if (isset($step['order']) && $step['order'] !== $index + 1) {
                $issues[] = $this->issue('STEP_ORDER_NOT_CONTIGUOUS', $path . '.order');
            }
            $argv = $step['argv'] ?? null;
            if (!is_array($argv) || !array_is_list($argv) || $argv === []) {
                $issues[] = $this->issue('ARGV_MUST_BE_NON_EMPTY_LIST', $path . '.argv');
            } else {
                if (!is_string($argv[0] ?? null) || trim($argv[0]) === '') {
                    $issues[] = $this->issue('EXECUTABLE_ARGUMENT_MISSING', $path . '.argv[0]');
                }
                foreach ($argv as $argIndex => $arg) {
                    if (!is_string($arg) || str_contains($arg, "\0")) {
                        $issues[] = $this->issue('ARGV_ELEMENT_INVALID', $path . '.argv[' . $argIndex . ']');
                    }
                }
            }
            if (!$this->nonEmpty($step['working_directory'] ?? null)) {
                $issues[] = $this->issue('WORKING_DIRECTORY_MISSING', $path . '.working_directory');
            }
            if (isset($step['timeout_seconds'])
                && (!is_int($step['timeout_seconds']) || $step['timeout_seconds'] < 1)) {
                $issues[] = $this->issue('TIMEOUT_INVALID', $path . '.timeout_seconds');
            }
            if (isset($step['retry'])
                && (!is_array($step['retry'])
                    || !isset($step['retry']['max_attempts'])
                    || !is_int($step['retry']['max_attempts'])
                    || $step['retry']['max_attempts'] < 0)) {
                $issues[] = $this->issue('RETRY_POLICY_INVALID', $path . '.retry');
            }
            if (array_key_exists('shell', $step) && !is_array($step['shell'])) {
                $issues[] = $this->issue('SHELL_POLICY_INVALID', $path . '.shell');
            } elseif (($step['shell']['enabled'] ?? false) === true) {
                if (!$this->nonEmpty($step['shell']['executable'] ?? null)
                    || !$this->nonEmpty($step['shell']['version'] ?? null)
                    || !$this->nonEmpty($step['shell']['script'] ?? null)) {
                    $issues[] = $this->issue('SHELL_IDENTITY_OR_SCRIPT_INCOMPLETE', $path . '.shell');
                }
            } elseif (array_key_exists('shell_script', $step)) {
                $issues[] = $this->issue('UNDECLARED_SHELL_SCRIPT_FORBIDDEN', $path . '.shell_script');
            }
            foreach (['inputs', 'outputs'] as $field) {
                if (isset($step[$field]) && (!is_array($step[$field]) || !array_is_list($step[$field]))) {
                    $issues[] = $this->issue('STEP_IO_MUST_BE_LIST', $path . '.' . $field);
                }
            }
        }

        foreach (['inputs', 'outputs', 'side_effects'] as $field) {
            if (!is_array($workflow[$field] ?? null) || !array_is_list($workflow[$field])) {
                $issues[] = $this->issue('FIELD_MUST_BE_LIST', $field);
            }
        }
        foreach (['parameters', 'network_policy', 'safety'] as $field) {
            if (!is_array($workflow[$field] ?? null)) {
                $issues[] = $this->issue('FIELD_MUST_BE_OBJECT', $field);
            }
        }
        if (is_array($workflow['network_policy'] ?? null)
            && !in_array($workflow['network_policy']['mode'] ?? null, ['DISABLED', 'ALLOWLIST', 'UNRESTRICTED'], true)) {
            $issues[] = $this->issue('NETWORK_POLICY_MODE_INVALID', 'network_policy.mode');
        }
        if (is_array($workflow['safety'] ?? null)
            && !array_key_exists('approval_required', $workflow['safety'])) {
            $issues[] = $this->issue('SAFETY_APPROVAL_POLICY_MISSING', 'safety.approval_required');
        }

        return [
            'status' => $issues === [] ? 'AL186_WORKFLOW_DEFINITION_VALID' : 'AL186_WORKFLOW_DEFINITION_INVALID',
            'validator_version' => self::VERSION,
            'issue_count' => count($issues),
            'issues' => $issues,
            'claims' => [
                'workflow_schema_validated' => $issues === [],
                'workflow_executed' => false,
                'workflow_safety_certified' => false,
                'dependency_completeness_verified' => false,
            ],
        ];
    }

    private function nonEmpty(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

    private function isSha256(mixed $value): bool
    {
        return is_string($value) && preg_match('/^[a-f0-9]{64}$/i', $value) === 1;
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }
}
