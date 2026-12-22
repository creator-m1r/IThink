<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186 — compares two captured environments without collapsing independence
 * into a score. Equal values are classified by what they actually establish:
 * equal machine identifiers can indicate the same host; equal software,
 * libraries, limits or images indicate shared configuration, not identity.
 *
 * The assessor trusts neither manifest authenticity nor the truth of values.
 * It only compares explicitly OBSERVED values and preserves unknowns.
 */
final class EnvironmentIndependenceAssessor
{
    public const VERSION = 'AL-186-PHP-0.1.0';

    /** @var array<string,list<string>> */
    private const DIMENSIONS = [
        'host_identity' => [
            'host.machine_id',
            'host.hostname',
            'host.hardware_uuid',
            'host.serial_number',
        ],
        'host_hardware_profile' => [
            'compute.cpu_model',
            'compute.cpu_architecture',
            'compute.logical_cpu_count',
            'compute.memory_total_bytes',
        ],
        'operating_system_stack' => [
            'host.os_family',
            'host.os_name',
            'host.os_version',
            'host.kernel',
            'host.architecture',
            'host.abi',
        ],
        'runtime_stack' => [
            'runtime.language',
            'runtime.interpreter_version',
            'runtime.sapi',
            'runtime.integer_size_bytes',
            'runtime.runtime_build',
            'runtime.compiler',
        ],
        'container_stack' => [
            'container.runtime',
            'container.image_digest',
            'container.platform',
        ],
        'resource_limits' => [
            'resource_limits.php_memory_limit',
            'resource_limits.php_max_execution_time_seconds',
            'resource_limits.process_cpu_quota',
            'resource_limits.process_memory_limit_bytes',
            'resource_limits.disk_quota',
        ],
    ];

    /** @param array<string,mixed> $left
     *  @param array<string,mixed> $right
     *  @param array<string,mixed> $context
     *  @return array<string,mixed>
     */
    public function assess(array $left, array $right, array $context = []): array
    {
        $leftValidation = (new EnvironmentManifestValidator())->validate($left);
        $rightValidation = (new EnvironmentManifestValidator())->validate($right);
        $issues = [];
        if ($leftValidation['status'] !== 'AL186_ENVIRONMENT_MANIFEST_VALID') {
            $issues[] = ['code' => 'LEFT_MANIFEST_INVALID', 'issue_count' => $leftValidation['issue_count']];
        }
        if ($rightValidation['status'] !== 'AL186_ENVIRONMENT_MANIFEST_VALID') {
            $issues[] = ['code' => 'RIGHT_MANIFEST_INVALID', 'issue_count' => $rightValidation['issue_count']];
        }

        $dimensions = [];
        foreach (self::DIMENSIONS as $dimension => $paths) {
            $dimensions[$dimension] = $dimension === 'host_identity'
                ? $this->compareHostIdentity($left, $right, $paths)
                : $this->comparePaths($left, $right, $paths);
        }
        $dimensions['loaded_libraries'] = $this->compareLibraries($left, $right);
        $dimensions['dependency_lockfiles'] = $this->compareDependencies($left, $right);
        $dimensions['external_services'] = $this->compareExternalServices($left, $right);
        $dimensions['capture_implementation'] = $this->compareCaptureTools($left, $right);

        $edges = $this->buildCommonCauseEdges($dimensions);
        $unknowns = [];
        foreach ($dimensions as $name => $dimension) {
            if (in_array($dimension['status'], ['UNKNOWN', 'PARTIALLY_KNOWN'], true)) {
                $unknowns[] = [
                    'dimension' => $name,
                    'reason' => $dimension['reason'],
                    'unobserved_paths' => $dimension['unobserved_paths'] ?? [],
                ];
            }
        }

        $requirements = $this->evaluateRequirements($context['requirements'] ?? [], $dimensions);
        return [
            'schema_id' => 'ithink.environment-independence-assessment',
            'schema_version' => '1.0.0',
            'assessor_version' => self::VERSION,
            'left_environment_id' => $left['environment_id'] ?? null,
            'right_environment_id' => $right['environment_id'] ?? null,
            'status' => $issues === [] ? 'AL186_INDEPENDENCE_ASSESSED' : 'AL186_INDEPENDENCE_ASSESSMENT_INCOMPLETE',
            'issues' => $issues,
            'dimensions' => $dimensions,
            'common_cause_edges' => $edges,
            'unknowns' => $unknowns,
            'requirements' => $requirements,
            'overall_independence_score' => null,
            'claims' => [
                'manifest_schemas_validated' => $issues === [],
                'host_identity_authenticated' => false,
                'different_host_identifiers_observed' => $dimensions['host_identity']['status'] === 'DISTINCT',
                'physical_host_independence_proven' => false,
                'software_stack_independence_proven' => false,
                'common_cause_analysis_complete' => false,
                'overall_independence_score_computed' => false,
                'reproduction_established' => false,
            ],
            'limitations' => [
                'Observed values are compared as reported; the assessor does not authenticate capture sources.',
                'Different software or hardware profiles do not prove separate administration or absence of shared failure causes.',
                'Equal software versions or CPU models indicate shared configuration, not necessarily shared physical infrastructure.',
                'Unknown values remain unknown and are never treated as evidence of independence.',
                'No scalar independence score is calculated.',
            ],
        ];
    }

    /** @param list<string> $paths */
    private function compareHostIdentity(array $left, array $right, array $paths): array
    {
        $comparisons = [];
        $equal = 0;
        $different = 0;
        $unknown = [];
        foreach ($paths as $path) {
            $a = $this->readObservedPath($left, $path);
            $b = $this->readObservedPath($right, $path);
            if (!$a['comparable'] || !$b['comparable']) {
                $unknown[] = $path;
                $comparisons[] = [
                    'path' => $path,
                    'status' => 'UNKNOWN',
                    'left_status' => $a['status'],
                    'right_status' => $b['status'],
                ];
                continue;
            }
            $same = $this->canonicalValue($a['value']) === $this->canonicalValue($b['value']);
            $same ? $equal++ : $different++;
            $comparisons[] = [
                'path' => $path,
                'status' => $same ? 'SAME_VALUE' : 'DIFFERENT_VALUE',
                'left_status' => 'OBSERVED',
                'right_status' => 'OBSERVED',
            ];
        }

        if ($equal > 0 && $different > 0) {
            $status = 'PARTIALLY_SHARED';
        } elseif ($equal > 0) {
            // One matching stable identifier is enough to flag a possible
            // common host identity even if other identifiers are unavailable.
            $status = 'SHARED';
        } elseif ($different > 0 && $unknown === []) {
            $status = 'DISTINCT';
        } elseif ($different > 0) {
            $status = 'PARTIALLY_KNOWN';
        } else {
            $status = 'UNKNOWN';
        }

        return [
            'status' => $status,
            'reason' => $equal > 0
                ? 'At least one observed host identifier matches; physical identity still requires independent authentication.'
                : ($status === 'DISTINCT'
                    ? 'All available host identity fields differ; identifiers remain unauthenticated.'
                    : 'No sufficient pair of observed host identity values is available.'),
            'compared_equal_count' => $equal,
            'compared_different_count' => $different,
            'unknown_count' => count($unknown),
            'unobserved_paths' => $unknown,
            'comparisons' => $comparisons,
        ];
    }

    /** @param list<string> $paths */
    private function comparePaths(array $left, array $right, array $paths): array
    {
        $comparisons = [];
        $equal = 0;
        $different = 0;
        $unknown = [];
        foreach ($paths as $path) {
            $a = $this->readObservedPath($left, $path);
            $b = $this->readObservedPath($right, $path);
            if (!$a['comparable'] || !$b['comparable']) {
                $unknown[] = $path;
                $comparisons[] = [
                    'path' => $path,
                    'status' => 'UNKNOWN',
                    'left_status' => $a['status'],
                    'right_status' => $b['status'],
                ];
                continue;
            }
            $same = $this->canonicalValue($a['value']) === $this->canonicalValue($b['value']);
            if ($same) {
                $equal++;
            } else {
                $different++;
            }
            $comparisons[] = [
                'path' => $path,
                'status' => $same ? 'SAME_VALUE' : 'DIFFERENT_VALUE',
                'left_status' => $a['status'],
                'right_status' => $b['status'],
            ];
        }

        $status = $this->aggregateComparisonStatus($equal, $different, count($unknown), count($paths));
        $reason = match ($status) {
            'SHARED' => 'All comparable observed values match; this establishes shared values, not necessarily shared infrastructure.',
            'DISTINCT' => 'All compared observed values differ; this does not authenticate separate administration.',
            'PARTIALLY_SHARED' => 'Some observed values match and others differ.',
            default => 'Insufficient observed values exist on both sides for a complete comparison.',
        };
        return [
            'status' => $status,
            'reason' => $reason,
            'compared_equal_count' => $equal,
            'compared_different_count' => $different,
            'unknown_count' => count($unknown),
            'unobserved_paths' => $unknown,
            'comparisons' => $comparisons,
        ];
    }

    private function compareLibraries(array $left, array $right): array
    {
        $a = $this->libraryMap($left['libraries'] ?? null);
        $b = $this->libraryMap($right['libraries'] ?? null);
        if ($a === null || $b === null) {
            return $this->unknownDimension('Loaded library inventory is missing or malformed.');
        }
        $same = $a === $b;
        return [
            'status' => $same ? 'SHARED' : 'DISTINCT',
            'reason' => $same
                ? 'Loaded PHP extension names and versions match; the same binaries or administration are not proven.'
                : 'Loaded PHP extension inventories differ.',
            'left_count' => count($a),
            'right_count' => count($b),
            'left_inventory_sha256' => hash('sha256', $this->canonicalValue($a)),
            'right_inventory_sha256' => hash('sha256', $this->canonicalValue($b)),
        ];
    }

    private function compareDependencies(array $left, array $right): array
    {
        $a = $this->dependencyDigests($left['dependencies'] ?? null);
        $b = $this->dependencyDigests($right['dependencies'] ?? null);
        if ($a === null || $b === null) {
            return $this->unknownDimension('Dependency lockfile digest is absent, unknown or not observed on both sides.');
        }
        $same = $a === $b;
        return [
            'status' => $same ? 'SHARED' : 'DISTINCT',
            'reason' => $same
                ? 'Dependency lockfile digests match; package provenance and installed byte identity remain unverified.'
                : 'Dependency lockfile digests differ.',
            'left_lock_digests' => $a,
            'right_lock_digests' => $b,
        ];
    }

    private function compareExternalServices(array $left, array $right): array
    {
        $a = $this->serviceSet($left['external_services'] ?? null);
        $b = $this->serviceSet($right['external_services'] ?? null);
        if ($a === null || $b === null) {
            return $this->unknownDimension('External service inventories are missing or malformed.');
        }
        if ($a === [] || $b === []) {
            return $this->unknownDimension('An empty external service list has no explicit observation marker and cannot prove that no services are shared.');
        }
        $intersection = array_values(array_intersect($a, $b));
        sort($intersection, SORT_STRING);
        $union = array_values(array_unique(array_merge($a, $b)));
        sort($union, SORT_STRING);
        $status = $intersection === []
            ? 'DISTINCT'
            : (count($intersection) === count($union) ? 'SHARED' : 'PARTIALLY_SHARED');
        return [
            'status' => $status,
            'reason' => $intersection === []
                ? 'No common declared external service identifiers were found.'
                : 'Common external services may create shared failure or data dependencies.',
            'common_service_ids' => $intersection,
            'left_service_count' => count($a),
            'right_service_count' => count($b),
        ];
    }

    private function compareCaptureTools(array $left, array $right): array
    {
        $a = $left['capture_tool'] ?? null;
        $b = $right['capture_tool'] ?? null;
        if (!is_array($a) || !is_array($b)
            || !$this->nonEmpty($a['id'] ?? null) || !$this->nonEmpty($b['id'] ?? null)) {
            return $this->unknownDimension('Capture tool identity is not available on both sides.');
        }
        $leftDigest = $a['source_sha256'] ?? null;
        $rightDigest = $b['source_sha256'] ?? null;
        if (!$this->isSha256($leftDigest) || !$this->isSha256($rightDigest)) {
            return [
                'status' => 'PARTIALLY_KNOWN',
                'reason' => 'Capture tool ID/version are declarations, but one or both source digests are unavailable.',
                'left_tool_id' => $a['id'] ?? null,
                'right_tool_id' => $b['id'] ?? null,
                'same_source_digest' => false,
                'unobserved_paths' => ['capture_tool.source_sha256'],
            ];
        }
        $sameDigest = hash_equals($leftDigest, $rightDigest);
        $sameDeclaration = ($a['id'] ?? null) === ($b['id'] ?? null)
            && ($a['version'] ?? null) === ($b['version'] ?? null);
        $status = $sameDigest ? 'SHARED' : ($sameDeclaration ? 'PARTIALLY_SHARED' : 'DISTINCT');
        return [
            'status' => $status,
            'reason' => $sameDigest
                ? 'Capture source digests match; a common capture implementation defect is possible.'
                : ($sameDeclaration
                    ? 'Capture tool ID/version declarations match but source digests differ.'
                    : 'Capture tool source digests differ; authenticity is not established.'),
            'left_tool_id' => $a['id'] ?? null,
            'right_tool_id' => $b['id'] ?? null,
            'same_source_digest' => $sameDigest,
        ];
    }

    private function buildCommonCauseEdges(array $dimensions): array
    {
        $edges = [];
        $edgeMap = [
            'host_identity' => ['kind' => 'MATCHING_HOST_IDENTIFIER', 'impact' => 'high', 'evidence' => 'OBSERVED_VALUE_MATCH'],
            'host_hardware_profile' => ['kind' => 'SHARED_HARDWARE_CONFIGURATION', 'impact' => 'medium', 'evidence' => 'OBSERVED_VALUE_MATCH'],
            'operating_system_stack' => ['kind' => 'SHARED_OS_CONFIGURATION', 'impact' => 'medium', 'evidence' => 'OBSERVED_VALUE_MATCH'],
            'runtime_stack' => ['kind' => 'SHARED_RUNTIME_CONFIGURATION', 'impact' => 'medium', 'evidence' => 'OBSERVED_VALUE_MATCH'],
            'container_stack' => ['kind' => 'SHARED_CONTAINER_CONFIGURATION', 'impact' => 'high', 'evidence' => 'OBSERVED_VALUE_MATCH'],
            'resource_limits' => ['kind' => 'SHARED_RESOURCE_LIMITS', 'impact' => 'medium', 'evidence' => 'OBSERVED_VALUE_MATCH'],
            'loaded_libraries' => ['kind' => 'SHARED_LIBRARY_INVENTORY', 'impact' => 'medium', 'evidence' => 'OBSERVED_VALUE_MATCH'],
            'dependency_lockfiles' => ['kind' => 'SHARED_DEPENDENCY_LOCKFILE', 'impact' => 'high', 'evidence' => 'OBSERVED_VALUE_MATCH'],
            'external_services' => ['kind' => 'COMMON_EXTERNAL_SERVICE', 'impact' => 'high', 'evidence' => 'DECLARED_IDENTIFIER_OVERLAP'],
            'capture_implementation' => ['kind' => 'SHARED_CAPTURE_IMPLEMENTATION', 'impact' => 'medium', 'evidence' => 'CAPTURE_SOURCE_DIGEST_MATCH'],
        ];
        foreach ($edgeMap as $dimension => $edge) {
            if (in_array($dimensions[$dimension]['status'] ?? null, ['SHARED', 'PARTIALLY_SHARED'], true)) {
                $kind = $edge['kind'];
                $evidence = $edge['evidence'];
                if ($dimension === 'capture_implementation'
                    && ($dimensions[$dimension]['status'] ?? null) === 'PARTIALLY_SHARED') {
                    $kind = 'CAPTURE_TOOL_DECLARATION_MATCH';
                    $evidence = 'DECLARED_TOOL_IDENTITY_MATCH';
                }
                $edges[] = [
                    'source' => 'left_environment',
                    'target' => 'right_environment',
                    'dimension' => $dimension,
                    'kind' => $kind,
                    'potential_impact' => $edge['impact'],
                    'evidence_status' => $evidence,
                    'causal_effect_confirmed' => false,
                ];
            }
        }
        return $edges;
    }

    private function evaluateRequirements(mixed $requirements, array $dimensions): array
    {
        if (!is_array($requirements) || !array_is_list($requirements) || $requirements === []) {
            return ['status' => 'NOT_EVALUATED', 'items' => []];
        }
        $items = [];
        foreach ($requirements as $index => $requirement) {
            if (!is_array($requirement) || !$this->nonEmpty($requirement['dimension'] ?? null)) {
                $items[] = ['index' => $index, 'status' => 'INVALID_REQUIREMENT'];
                continue;
            }
            $dimension = $requirement['dimension'];
            $required = $requirement['required_assessment'] ?? null;
            if (!array_key_exists($dimension, $dimensions)
                || !in_array($required, ['INDEPENDENT', 'SHARED', 'PARTIALLY_SHARED', 'DISTINCT', 'PARTIALLY_KNOWN', 'UNKNOWN', 'NOT_APPLICABLE'], true)) {
                $items[] = ['index' => $index, 'dimension' => $dimension, 'status' => 'INVALID_REQUIREMENT'];
                continue;
            }
            $actual = $dimensions[$dimension]['status'];
            $requiredComparable = $required === 'INDEPENDENT' ? 'DISTINCT' : $required;
            $items[] = [
                'dimension' => $dimension,
                'required_assessment' => $required,
                'actual_assessment' => $actual,
                'status' => $actual === $requiredComparable ? 'MATCHED_UNAUTHENTICATED_OBSERVATION' : 'NOT_MATCHED',
                'allow_unknown' => ($requirement['allow_unknown'] ?? false) === true,
            ];
            if ($actual === 'UNKNOWN' && ($requirement['allow_unknown'] ?? false) === true) {
                $items[array_key_last($items)]['status'] = 'EXPLICITLY_ALLOWED_UNKNOWN';
            }
        }
        $statuses = array_column($items, 'status');
        return [
            'status' => in_array('INVALID_REQUIREMENT', $statuses, true)
                ? 'INVALID'
                : (in_array('NOT_MATCHED', $statuses, true) ? 'NOT_MATCHED' : 'OBSERVATION_CRITERIA_MATCHED'),
            'items' => $items,
        ];
    }

    private function readObservedPath(array $manifest, string $path): array
    {
        $value = $manifest;
        foreach (explode('.', $path) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return ['comparable' => false, 'status' => 'MISSING', 'value' => null];
            }
            $value = $value[$segment];
        }
        if (!is_array($value) || !in_array($value['status'] ?? null, ['OBSERVED'], true)
            || !array_key_exists('value', $value) || $value['value'] === null) {
            return [
                'comparable' => false,
                'status' => is_array($value) ? (string) ($value['status'] ?? 'INVALID') : 'INVALID',
                'value' => null,
            ];
        }
        return ['comparable' => true, 'status' => 'OBSERVED', 'value' => $value['value']];
    }

    private function libraryMap(mixed $libraries): ?array
    {
        if (!is_array($libraries) || !array_is_list($libraries)) {
            return null;
        }
        $map = [];
        foreach ($libraries as $entry) {
            if (!is_array($entry) || ($entry['status'] ?? null) !== 'OBSERVED'
                || !$this->nonEmpty($entry['name'] ?? null)
                || !is_string($entry['version'] ?? null) || trim($entry['version']) === '') {
                return null;
            }
            $map[$entry['name']] = $entry['version'];
        }
        ksort($map, SORT_STRING);
        return $map;
    }

    private function dependencyDigests(mixed $dependencies): ?array
    {
        if (!is_array($dependencies) || !array_is_list($dependencies)) {
            return null;
        }
        $digests = [];
        foreach ($dependencies as $entry) {
            if (!is_array($entry) || ($entry['kind'] ?? null) !== 'composer-lock') {
                continue;
            }
            if (($entry['status'] ?? null) !== 'OBSERVED'
                || !$this->isSha256($entry['sha256'] ?? null)) {
                return null;
            }
            $digests[] = $entry['sha256'];
        }
        if ($digests === []) {
            return null;
        }
        sort($digests, SORT_STRING);
        return $digests;
    }

    private function serviceSet(mixed $services): ?array
    {
        if (!is_array($services) || !array_is_list($services)) {
            return null;
        }
        $ids = [];
        foreach ($services as $service) {
            if (!is_array($service) || !$this->nonEmpty($service['id'] ?? null)) {
                return null;
            }
            $ids[] = $service['id'];
        }
        $ids = array_values(array_unique($ids));
        sort($ids, SORT_STRING);
        return $ids;
    }

    private function aggregateComparisonStatus(int $equal, int $different, int $unknown, int $total): string
    {
        if ($equal === 0 && $different === 0) {
            return 'UNKNOWN';
        }
        if ($unknown > 0) {
            return 'PARTIALLY_KNOWN';
        }
        if ($equal > 0 && $different > 0) {
            return 'PARTIALLY_SHARED';
        }
        return $equal === $total ? 'SHARED' : 'DISTINCT';
    }

    private function unknownDimension(string $reason): array
    {
        return ['status' => 'UNKNOWN', 'reason' => $reason, 'unobserved_paths' => []];
    }

    private function canonicalValue(mixed $value): string
    {
        if (is_array($value)) {
            if (!array_is_list($value)) {
                ksort($value, SORT_STRING);
            }
            foreach ($value as $key => $entry) {
                if (is_array($entry)) {
                    $value[$key] = json_decode($this->canonicalValue($entry), true);
                }
            }
        }
        return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
    }

    private function isSha256(mixed $value): bool
    {
        return is_string($value) && preg_match('/^[a-f0-9]{64}$/i', $value) === 1;
    }

    private function nonEmpty(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }
}
