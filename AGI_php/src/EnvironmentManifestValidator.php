<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186 — validates the structure and provenance labels of an environment
 * manifest. Validation checks declarations; it does not authenticate the
 * capture tool, host, operator, or truth of observed values.
 */
final class EnvironmentManifestValidator
{
    public const VERSION = 'AL-186-PHP-0.1.0';

    private const CAPTURE_METHODS = ['AUTOMATED', 'DECLARED', 'MIXED'];
    private const FIELD_STATUSES = [
        'OBSERVED', 'DECLARED', 'INFERRED', 'UNKNOWN', 'NOT_APPLICABLE', 'REDACTED',
    ];

    /** @param array<string,mixed> $manifest
     *  @return array<string,mixed>
     */
    public function validate(array $manifest): array
    {
        $issues = [];
        $requiredTopLevel = [
            'schema_id', 'schema_version', 'environment_id', 'captured_at',
            'capture_method', 'capture_tool', 'host', 'compute', 'runtime',
            'drivers', 'libraries', 'dependencies', 'container',
            'environment_variables', 'resource_limits', 'external_services',
            'unknowns', 'evidence_refs',
        ];

        foreach ($requiredTopLevel as $field) {
            if (!array_key_exists($field, $manifest)) {
                $issues[] = $this->issue('REQUIRED_FIELD_MISSING', $field);
            }
        }

        if (($manifest['schema_id'] ?? null) !== 'ithink.environment-manifest') {
            $issues[] = $this->issue('SCHEMA_ID_UNSUPPORTED', 'schema_id');
        }
        if (($manifest['schema_version'] ?? null) !== '1.0.0') {
            $issues[] = $this->issue('SCHEMA_VERSION_UNSUPPORTED', 'schema_version');
        }
        if (!$this->nonEmpty($manifest['environment_id'] ?? null)) {
            $issues[] = $this->issue('ENVIRONMENT_ID_INVALID', 'environment_id');
        }
        if (!$this->validTimestamp($manifest['captured_at'] ?? null)) {
            $issues[] = $this->issue('CAPTURE_TIMESTAMP_INVALID', 'captured_at');
        }
        if (!in_array($manifest['capture_method'] ?? null, self::CAPTURE_METHODS, true)) {
            $issues[] = $this->issue('CAPTURE_METHOD_INVALID', 'capture_method');
        }

        $tool = $manifest['capture_tool'] ?? null;
        if (!is_array($tool)) {
            $issues[] = $this->issue('CAPTURE_TOOL_INVALID', 'capture_tool');
        } else {
            foreach (['id', 'version'] as $field) {
                if (!$this->nonEmpty($tool[$field] ?? null)) {
                    $issues[] = $this->issue('CAPTURE_TOOL_FIELD_INVALID', 'capture_tool.' . $field);
                }
            }
            if (isset($tool['source_sha256']) && !$this->isSha256($tool['source_sha256'])) {
                $issues[] = $this->issue('CAPTURE_TOOL_DIGEST_INVALID', 'capture_tool.source_sha256');
            }
        }

        foreach (['host', 'compute', 'runtime', 'drivers', 'container', 'resource_limits'] as $section) {
            $value = $manifest[$section] ?? null;
            if (!is_array($value)) {
                $issues[] = $this->issue('SECTION_INVALID', $section);
                continue;
            }
            $this->validateObservationTree($value, $section, $issues);
        }

        foreach (['libraries', 'dependencies', 'environment_variables', 'external_services', 'unknowns', 'evidence_refs'] as $list) {
            if (!is_array($manifest[$list] ?? null) || !array_is_list($manifest[$list])) {
                $issues[] = $this->issue('LIST_FIELD_INVALID', $list);
            }
        }

        $this->validateEnvironmentVariables($manifest['environment_variables'] ?? null, $issues);
        $this->validateUnknowns($manifest['unknowns'] ?? null, $issues);
        $this->validateEvidenceRefs($manifest['evidence_refs'] ?? null, $issues);

        return [
            'status' => $issues === [] ? 'AL186_ENVIRONMENT_MANIFEST_VALID' : 'AL186_ENVIRONMENT_MANIFEST_INVALID',
            'validator_version' => self::VERSION,
            'issue_count' => count($issues),
            'issues' => $issues,
            'claims' => [
                'schema_validated' => $issues === [],
                'capture_authenticity_verified' => false,
                'host_identity_authenticated' => false,
                'environment_completeness_verified' => false,
                'scientific_validity_verified' => false,
            ],
        ];
    }

    /** @param mixed $value */
    private function validateObservationTree(mixed $value, string $path, array &$issues): void
    {
        if (!is_array($value)) {
            $issues[] = $this->issue('OBSERVATION_SECTION_INVALID', $path);
            return;
        }
        foreach ($value as $key => $entry) {
            $entryPath = $path . '.' . (string) $key;
            if (!is_array($entry) || !array_key_exists('status', $entry)) {
                $issues[] = $this->issue('OBSERVATION_ENVELOPE_INVALID', $entryPath);
                continue;
            }
            if (!in_array($entry['status'], self::FIELD_STATUSES, true)) {
                $issues[] = $this->issue('OBSERVATION_STATUS_INVALID', $entryPath . '.status');
            }
            if (!array_key_exists('value', $entry)) {
                $issues[] = $this->issue('OBSERVATION_VALUE_MISSING', $entryPath . '.value');
            }
            if (in_array($entry['status'] ?? null, ['UNKNOWN', 'NOT_APPLICABLE', 'REDACTED'], true)
                && $entry['value'] !== null) {
                $issues[] = $this->issue('NON_OBSERVED_VALUE_MUST_BE_NULL', $entryPath . '.value');
            }
            if (in_array($entry['status'] ?? null, ['OBSERVED', 'DECLARED', 'INFERRED'], true)) {
                if (!$this->nonEmpty($entry['source'] ?? null)) {
                    $issues[] = $this->issue('OBSERVATION_SOURCE_MISSING', $entryPath . '.source');
                }
                if (!$this->validTimestamp($entry['observed_at'] ?? null)) {
                    $issues[] = $this->issue('OBSERVATION_TIMESTAMP_INVALID', $entryPath . '.observed_at');
                }
            }
            if (isset($entry['evidence_artifact_id']) && !$this->nonEmpty($entry['evidence_artifact_id'])) {
                $issues[] = $this->issue('EVIDENCE_ARTIFACT_ID_INVALID', $entryPath . '.evidence_artifact_id');
            }
        }
    }

    private function validateEnvironmentVariables(mixed $variables, array &$issues): void
    {
        if (!is_array($variables) || !array_is_list($variables)) {
            return;
        }
        foreach ($variables as $index => $entry) {
            $path = 'environment_variables[' . $index . ']';
            if (!is_array($entry) || !$this->nonEmpty($entry['name'] ?? null)) {
                $issues[] = $this->issue('ENVIRONMENT_VARIABLE_ENTRY_INVALID', $path);
                continue;
            }
            $name = (string) $entry['name'];
            if (preg_match('/(TOKEN|PASSWORD|PASSWD|SECRET|PRIVATE|CREDENTIAL|AUTH|API[_-]?KEY)/i', $name) === 1) {
                $issues[] = $this->issue('SENSITIVE_ENVIRONMENT_VARIABLE_FORBIDDEN', $path . '.name');
            }
            if (!in_array($entry['status'] ?? null, ['OBSERVED', 'REDACTED', 'OMITTED'], true)) {
                $issues[] = $this->issue('ENVIRONMENT_VARIABLE_STATUS_INVALID', $path . '.status');
            }
            if (($entry['status'] ?? null) === 'REDACTED' && array_key_exists('value', $entry)) {
                $issues[] = $this->issue('REDACTED_VALUE_MUST_NOT_BE_PRESENT', $path . '.value');
            }
            if (($entry['status'] ?? null) === 'OBSERVED' && !array_key_exists('value', $entry)) {
                $issues[] = $this->issue('OBSERVED_ENVIRONMENT_VALUE_MISSING', $path . '.value');
            }
        }
    }

    private function validateUnknowns(mixed $unknowns, array &$issues): void
    {
        if (!is_array($unknowns) || !array_is_list($unknowns)) {
            return;
        }
        foreach ($unknowns as $index => $entry) {
            if (!is_array($entry) || !$this->nonEmpty($entry['field'] ?? null)
                || !$this->nonEmpty($entry['reason'] ?? null)) {
                $issues[] = $this->issue('UNKNOWN_ENTRY_INVALID', 'unknowns[' . $index . ']');
            }
        }
    }

    private function validateEvidenceRefs(mixed $refs, array &$issues): void
    {
        if (!is_array($refs) || !array_is_list($refs)) {
            return;
        }
        foreach ($refs as $index => $ref) {
            if (!is_array($ref) || !$this->nonEmpty($ref['kind'] ?? null)
                || !$this->nonEmpty($ref['id'] ?? null)) {
                $issues[] = $this->issue('EVIDENCE_REFERENCE_INVALID', 'evidence_refs[' . $index . ']');
            }
        }
    }

    private function validTimestamp(mixed $value): bool
    {
        if (!is_string($value) || trim($value) === '') {
            return false;
        }
        try {
            $date = new \DateTimeImmutable($value);
            return $date->format(DATE_RFC3339) !== '';
        } catch (\Throwable) {
            return false;
        }
    }

    private function isSha256(mixed $value): bool
    {
        return is_string($value) && preg_match('/^[a-f0-9]{64}$/i', $value) === 1;
    }

    private function nonEmpty(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }
}
