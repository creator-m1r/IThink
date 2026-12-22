<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-256 — evaluates a target node for a sealed independent replay request.
 *
 * This is an admission assessment, not an executor or authorization service.
 * It re-verifies AL-255 source binding, validates the target environment,
 * reuses AL-186 independence assessment, and evaluates only explicit,
 * mechanically interpretable runner requirements. Unknown capability facts
 * remain unknown and block admission unless the sealed plan explicitly
 * permits the corresponding unknown independence assessment.
 *
 * No process, shell, network, package manager, filesystem mutation, SQL write,
 * event append, or approval signature is performed.
 */
final class ReplayNodeAdmissionGate
{
    public const VERSION = 'AL-256-PHP-0.1.0';
    public const SCHEMA_ID = 'ithink.replay-node-admission';
    public const SCHEMA_VERSION = '1.0.0';

    /**
     * Required keys: request, source_bundle, target_manifest.
     *
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function assess(array $input): array
    {
        foreach (['request', 'source_bundle', 'target_manifest'] as $field) {
            if (!array_key_exists($field, $input)) {
                return $this->failure('AL256_REQUIRED_FIELD_MISSING', ['field' => $field]);
            }
        }

        $request = $input['request'];
        $sourceBundle = $input['source_bundle'];
        $targetManifest = $input['target_manifest'];
        if (!is_array($request) || !is_array($sourceBundle) || !is_array($targetManifest)) {
            return $this->failure('AL256_INPUT_SHAPE_INVALID');
        }

        $requestVerification = (new IndependentReplayPreparation())->verifyRequest($request, $sourceBundle);
        if (($requestVerification['status'] ?? null) !== 'AL255_REPLAY_REQUEST_VERIFIED') {
            return $this->failure('AL256_SOURCE_REQUEST_NOT_VERIFIED', [
                'source_status' => $requestVerification['status'] ?? null,
                'source_verification' => $requestVerification,
            ]);
        }

        $targetValidation = (new EnvironmentManifestValidator())->validate($targetManifest);
        if (($targetValidation['status'] ?? null) !== 'AL186_ENVIRONMENT_MANIFEST_VALID') {
            return $this->failure('AL256_TARGET_MANIFEST_INVALID', [
                'target_validation' => $targetValidation,
            ]);
        }

        $plan = $sourceBundle['replay_plan'] ?? null;
        $originalManifest = $sourceBundle['original_manifest'] ?? null;
        $workflow = $sourceBundle['workflow'] ?? null;
        if (!is_array($plan) || !is_array($originalManifest) || !is_array($workflow)) {
            return $this->failure('AL256_SOURCE_CONTEXT_INCOMPLETE');
        }

        try {
            $independence = (new EnvironmentIndependenceAssessor())->assess(
                $originalManifest,
                $targetManifest,
                ['requirements' => $plan['environment_requirements'] ?? []]
            );

            $runnerCompatibility = $this->assessRunnerCompatibility(
                $workflow['runner'] ?? null,
                $targetManifest
            );
            $resourceCompatibility = $this->assessResourceCompatibility(
                $plan['execution_constraints']['resource_constraints'] ?? null,
                $targetManifest
            );
            $targetDigest = $this->digest($targetManifest);
        } catch (\Throwable $error) {
            return $this->failure('AL256_ASSESSMENT_OR_CANONICALIZATION_FAILED', [
                'exception_type' => get_class($error),
            ]);
        }

        $requirementStatus = $independence['requirements']['status'] ?? 'NOT_EVALUATED';
        $independenceGate = match ($requirementStatus) {
            'OBSERVATION_CRITERIA_MATCHED' => 'PASS_WITH_DECLARED_UNKNOWN_POLICY',
            'NOT_EVALUATED' => 'NOT_EVALUATED',
            'INVALID' => 'INVALID',
            default => 'FAIL',
        };

        $compatibilityStatuses = [
            $runnerCompatibility['status'],
            $resourceCompatibility['status'],
        ];
        $compatibility = in_array('INCOMPATIBLE', $compatibilityStatuses, true)
            ? 'INCOMPATIBLE'
            : (in_array('UNKNOWN', $compatibilityStatuses, true)
                || in_array('NOT_EVALUATED', $compatibilityStatuses, true)
                    ? 'UNKNOWN'
                    : 'COMPATIBLE');

        $issues = [];
        if (($independence['status'] ?? null) !== 'AL186_INDEPENDENCE_ASSESSED') {
            $issues[] = ['code' => 'INDEPENDENCE_ASSESSMENT_INCOMPLETE'];
        }
        if ($independenceGate !== 'PASS_WITH_DECLARED_UNKNOWN_POLICY') {
            $issues[] = ['code' => 'ENVIRONMENT_REQUIREMENTS_NOT_SATISFIED', 'status' => $independenceGate];
        }
        if ($compatibility !== 'COMPATIBLE') {
            $issues[] = ['code' => 'TARGET_COMPATIBILITY_NOT_ESTABLISHED', 'status' => $compatibility];
        }

        $admission = $issues === [] ? 'HUMAN_REVIEW_REQUIRED' : 'HOLD';
        $requestDigest = $request['request_sha256'] ?? null;
        $report = [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'gate_version' => self::VERSION,
            'status' => 'AL256_ADMISSION_ASSESSED',
            'request_sha256' => $requestDigest,
            'target_environment_id' => $targetManifest['environment_id'] ?? null,
            'target_manifest_sha256' => $targetDigest,
            'source_request_verification' => [
                'status' => $requestVerification['status'],
                'request_sha256' => $requestVerification['request_sha256'] ?? null,
            ],
            'target_manifest_validation' => [
                'status' => $targetValidation['status'],
                'issue_count' => $targetValidation['issue_count'],
            ],
            'compatibility' => [
                'status' => $compatibility,
                'runner' => $runnerCompatibility,
                'resources' => $resourceCompatibility,
            ],
            'independence' => $independence,
            'independence_gate' => $independenceGate,
            'execution_isolation' => [
                'status' => 'NOT_ASSESSED',
                'reason' => 'Target-side sandbox, filesystem, network and process controls require a separate trusted control-plane attestation.',
            ],
            'human_approval' => [
                'required' => true,
                'decision' => 'NOT_RECORDED',
                'authorization_granted' => false,
                'signature_verified' => false,
            ],
            'admission_status' => $admission,
            'issues' => $issues,
            'claims' => [
                'source_request_reverified' => true,
                'target_manifest_schema_validated' => true,
                'target_manifest_capture_authenticity_verified' => false,
                'runner_compatibility_established' => $compatibility === 'COMPATIBLE',
                'physical_host_independence_proven' => false,
                'target_identity_authenticated' => false,
                'execution_isolation_verified' => false,
                'human_authorization_granted' => false,
                'workflow_executed' => false,
                'reproduction_established' => false,
            ],
        ];

        if ($admission === 'HUMAN_REVIEW_REQUIRED') {
            $report['approval_request'] = [
                'schema_id' => 'ithink.replay-human-review-request',
                'schema_version' => '1.0.0',
                'request_sha256' => $requestDigest,
                'target_environment_id' => $targetManifest['environment_id'],
                'target_manifest_sha256' => $targetDigest,
                'allowed_decisions' => ['APPROVE', 'REJECT', 'REQUEST_MORE_EVIDENCE'],
                'execution_authorized' => false,
            ];
        }

        try {
            // Self-digest covers the complete report body before this field
            // is attached; it deliberately has no recursive self-reference.
            $report['report_sha256'] = hash('sha256', ReplayPlanValidator::canonicalJson($report));
        } catch (\Throwable $error) {
            return $this->failure('AL256_REPORT_CANONICALIZATION_FAILED', [
                'exception_type' => get_class($error),
            ]);
        }

        return $report;
    }

    private function assessRunnerCompatibility(mixed $runner, array $manifest): array
    {
        if (!is_array($runner) || !is_string($runner['id'] ?? null)
            || !is_string($runner['version'] ?? null)) {
            return ['status' => 'UNKNOWN', 'reason' => 'Frozen workflow runner identity is incomplete.'];
        }

        // Only this explicit runner contract is currently interpreted. Other
        // runner identifiers are not guessed from executable names or argv.
        if ($runner['id'] !== 'runner:php-cli') {
            return [
                'status' => 'NOT_EVALUATED',
                'reason' => 'No AL-256 compatibility adapter is registered for this runner identity.',
                'runner_id' => $runner['id'],
            ];
        }

        $language = $this->observedValue($manifest, 'runtime.language');
        $version = $this->observedValue($manifest, 'runtime.interpreter_version');
        $sapi = $this->observedValue($manifest, 'runtime.sapi');
        if (!$language['observed'] || !$version['observed'] || !$sapi['observed']) {
            return [
                'status' => 'UNKNOWN',
                'reason' => 'Target PHP language, interpreter version or SAPI is not OBSERVED.',
                'unobserved_fields' => array_values(array_filter([
                    !$language['observed'] ? 'runtime.language' : null,
                    !$version['observed'] ? 'runtime.interpreter_version' : null,
                    !$sapi['observed'] ? 'runtime.sapi' : null,
                ])),
            ];
        }

        $requiredVersion = $this->majorMinor($runner['version']);
        $targetVersion = $this->majorMinor((string) $version['value']);
        if ($language['value'] !== 'PHP' || strtolower((string) $sapi['value']) !== 'cli'
            || $requiredVersion === null || $targetVersion === null) {
            return [
                'status' => 'INCOMPATIBLE',
                'reason' => 'Target runtime does not satisfy the explicit PHP CLI runner contract.',
                'required_runner_version' => $runner['version'],
                'target_runtime_version' => $version['value'],
                'target_sapi' => $sapi['value'],
            ];
        }
        if ($requiredVersion !== $targetVersion) {
            return [
                'status' => 'INCOMPATIBLE',
                'reason' => 'Target PHP major/minor version differs from the frozen runner contract.',
                'required_major_minor' => $requiredVersion,
                'target_major_minor' => $targetVersion,
            ];
        }
        return [
            'status' => 'COMPATIBLE',
            'reason' => 'Observed target PHP CLI major/minor version matches the explicitly supported runner contract.',
            'runner_id' => $runner['id'],
            'runner_version' => $runner['version'],
            'target_runtime_version' => $version['value'],
            'target_sapi' => $sapi['value'],
        ];
    }

    private function assessResourceCompatibility(mixed $constraints, array $manifest): array
    {
        if (!is_array($constraints)) {
            return ['status' => 'UNKNOWN', 'reason' => 'ReplayPlan resource constraints are missing or malformed.'];
        }

        $checks = [];
        $unknown = [];
        $incompatible = [];
        $supported = ['max_memory_bytes' => 'resource_limits.process_memory_limit_bytes'];
        foreach (array_keys($constraints) as $constraintKey) {
            if (!isset($supported[$constraintKey])) {
                $unknown[] = 'unsupported_resource_constraint:' . (string) $constraintKey;
                $checks[] = [
                    'requirement' => (string) $constraintKey,
                    'status' => 'NOT_EVALUATED',
                    'reason' => 'No AL-256 evaluator is registered for this resource constraint.',
                ];
            }
        }
        foreach ($supported as $requiredKey => $path) {
            if (!array_key_exists($requiredKey, $constraints)) {
                continue;
            }
            if ($requiredKey === 'max_memory_bytes'
                && (!is_int($constraints[$requiredKey]) || $constraints[$requiredKey] < 1)) {
                $incompatible[] = $requiredKey;
                $checks[] = [
                    'requirement' => $requiredKey,
                    'status' => 'INVALID_REQUIREMENT',
                    'supplied_value' => $constraints[$requiredKey],
                ];
                continue;
            }
            $observed = $this->observedValue($manifest, $path);
            if (!$observed['observed'] || !is_int($observed['value'])) {
                $unknown[] = $path;
                $checks[] = [
                    'requirement' => $requiredKey,
                    'status' => 'UNKNOWN',
                    'target_field' => $path,
                ];
                continue;
            }
            $matches = $observed['value'] >= $constraints[$requiredKey];
            $checks[] = [
                'requirement' => $requiredKey,
                'required_value' => $constraints[$requiredKey],
                'observed_value' => $observed['value'],
                'status' => $matches ? 'COMPATIBLE' : 'INCOMPATIBLE',
                'target_field' => $path,
            ];
            if (!$matches) {
                $incompatible[] = $requiredKey;
            }
        }

        $status = $incompatible !== [] ? 'INCOMPATIBLE'
            : ($unknown !== [] ? 'UNKNOWN' : 'COMPATIBLE');
        return [
            'status' => $status,
            'checks' => $checks,
            'unknown_fields' => $unknown,
            'incompatible_requirements' => $incompatible,
            'reason' => $status === 'COMPATIBLE'
                ? 'All explicitly supported resource requirements match observed target limits.'
                : ($status === 'INCOMPATIBLE'
                    ? 'At least one observed target resource limit is below the frozen requirement.'
                    : 'One or more required target resource limits are not OBSERVED; available host totals are not substituted for process limits.'),
        ];
    }

    private function observedValue(array $manifest, string $path): array
    {
        $value = $manifest;
        foreach (explode('.', $path) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return ['observed' => false, 'value' => null];
            }
            $value = $value[$segment];
        }
        if (!is_array($value) || ($value['status'] ?? null) !== 'OBSERVED'
            || !array_key_exists('value', $value) || $value['value'] === null) {
            return ['observed' => false, 'value' => null];
        }
        return ['observed' => true, 'value' => $value['value']];
    }

    private function majorMinor(string $version): ?string
    {
        if (preg_match('/^(\d+)\.(\d+)/', trim($version), $matches) !== 1) {
            return null;
        }
        return $matches[1] . '.' . $matches[2];
    }

    private function digest(array $value): string
    {
        return hash('sha256', ReplayPlanValidator::canonicalJson($value));
    }

    private function failure(string $code, array $details = []): array
    {
        return [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'gate_version' => self::VERSION,
            'status' => 'AL256_ADMISSION_REJECTED',
            'error' => $code,
            'details' => $details,
            'claims' => [
                'workflow_executed' => false,
                'human_authorization_granted' => false,
                'reproduction_established' => false,
            ],
        ];
    }
}
