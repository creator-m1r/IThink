<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186 — captures a bounded, local description of the current PHP runtime.
 *
 * The builder never executes shell commands, installs packages, probes network
 * services, or reads arbitrary environment variables. Unsupported facts remain
 * UNKNOWN instead of being inferred from unrelated configuration.
 */
final class EnvironmentManifestBuilder
{
    public const VERSION = 'AL-186-PHP-0.1.0';

    /**
     * @param list<string> $environmentVariableAllowlist
     * @param list<array<string,mixed>> $evidenceRefs
     * @param string|null $projectRoot Optional explicit project root for a Composer lock-file observation.
     * @return array<string,mixed>
     */
    public function capture(
        string $environmentId,
        array $environmentVariableAllowlist = [],
        array $evidenceRefs = [],
        ?string $projectRoot = null
    ): array {
        if (trim($environmentId) === '') {
            throw new \InvalidArgumentException('environmentId must be non-empty');
        }

        $now = gmdate(DATE_RFC3339);
        $osRelease = $this->readOsRelease();
        $cpuModel = $this->readCpuModel();
        $memoryBytes = $this->readMemoryBytes();
        $sourcePath = __FILE__;
        $sourceDigest = is_file($sourcePath) ? hash_file('sha256', $sourcePath) : false;

        $manifest = [
            'schema_id' => 'ithink.environment-manifest',
            'schema_version' => '1.0.0',
            'environment_id' => $environmentId,
            'captured_at' => $now,
            'capture_method' => 'MIXED',
            'capture_tool' => [
                'id' => 'ithink.al186.environment-manifest-builder',
                'version' => self::VERSION,
                'source_sha256' => is_string($sourceDigest) ? $sourceDigest : null,
                'source' => 'AGI_php/src/EnvironmentManifestBuilder.php',
            ],
            'host' => [
                'machine_id' => $this->unknown('Machine identity is not captured by the portable default adapter.'),
                'hostname' => $this->unknown('Hostname is not captured by default because it may disclose local infrastructure names and is not a stable physical identity.'),
                'hardware_uuid' => $this->unknown('Hardware UUID requires a trusted platform-specific adapter and explicit privacy review.'),
                'serial_number' => $this->unknown('Hardware serial number is not collected by the portable default adapter.'),
                'os_family' => $this->observed(PHP_OS_FAMILY, 'PHP_OS_FAMILY', $now),
                'os_name' => $this->observation($osRelease['name'], $osRelease['name'] === null ? 'UNKNOWN' : 'OBSERVED', 'read:/etc/os-release', $now),
                'os_version' => $this->observation($osRelease['version'], $osRelease['version'] === null ? 'UNKNOWN' : 'OBSERVED', 'read:/etc/os-release', $now),
                'kernel' => $this->observed(php_uname('r'), 'php_uname:r', $now),
                'architecture' => $this->observed(php_uname('m'), 'php_uname:m', $now),
                'abi' => $this->observed(PHP_INT_SIZE * 8 . '-bit PHP integer ABI', 'PHP_INT_SIZE', $now),
                'locale' => $this->observation(
                    ($locale = setlocale(LC_ALL, '0')) !== false ? $locale : null,
                    $locale === false ? 'UNKNOWN' : 'OBSERVED',
                    'setlocale:LC_ALL',
                    $now
                ),
                'timezone' => $this->observed(date_default_timezone_get(), 'date_default_timezone_get', $now),
            ],
            'compute' => [
                'cpu_model' => $this->observation($cpuModel, $cpuModel === null ? 'UNKNOWN' : 'OBSERVED', 'read:/proc/cpuinfo', $now),
                'cpu_architecture' => $this->observed(php_uname('m'), 'php_uname:m', $now),
                'logical_cpu_count' => $this->observation($this->logicalCpuCount(), $this->logicalCpuCount() === null ? 'UNKNOWN' : 'OBSERVED', 'read:/proc/cpuinfo', $now),
                'memory_total_bytes' => $this->observation($memoryBytes, $memoryBytes === null ? 'UNKNOWN' : 'OBSERVED', 'read:/proc/meminfo', $now),
                'gpu' => $this->unknown('GPU model and accelerator inventory are not probed by the portable PHP adapter.'),
                'virtualization' => $this->unknown('Virtualization identity is not reliably available through the portable PHP adapter.'),
            ],
            'runtime' => [
                'language' => $this->observed('PHP', 'PHP_VERSION constant', $now),
                'interpreter_version' => $this->observed(PHP_VERSION, 'PHP_VERSION constant', $now),
                'sapi' => $this->observed(PHP_SAPI, 'PHP_SAPI constant', $now),
                'integer_size_bytes' => $this->observed(PHP_INT_SIZE, 'PHP_INT_SIZE constant', $now),
                'compiler' => $this->unknown('The PHP runtime does not expose a portable compiler identity.'),
                'runtime_build' => $this->observed(php_uname('v'), 'php_uname:v', $now),
            ],
            'drivers' => [
                'gpu_drivers' => $this->unknown('GPU driver inventory is not captured by this adapter.'),
                'device_firmware' => $this->unknown('Device firmware inventory requires device-specific adapters.'),
            ],
            'libraries' => $this->capturePhpExtensions($now),
            'dependencies' => $this->captureComposerLock($projectRoot),
            'container' => [
                'runtime' => $this->unknown('Container runtime is not detected by heuristic environment variables.'),
                'image_digest' => $this->unknown('Immutable container image digest is not available from the PHP runtime.'),
                'platform' => $this->unknown('Container platform is not established by this adapter.'),
            ],
            'environment_variables' => $this->captureAllowlistedEnvironment($environmentVariableAllowlist),
            'resource_limits' => [
                'php_memory_limit' => $this->observed(ini_get('memory_limit') ?: 'unlimited', 'ini_get:memory_limit', $now),
                'php_max_execution_time_seconds' => $this->observed((int) ini_get('max_execution_time'), 'ini_get:max_execution_time', $now),
                'process_cpu_quota' => $this->unknown('Host/container CPU quota is not established by this adapter.'),
                'process_memory_limit_bytes' => $this->unknown('Operating-system process memory limit is not established by this adapter.'),
                'disk_quota' => $this->unknown('Disk quota is not established by this adapter.'),
            ],
            'external_services' => [],
            'unknowns' => [
                ['field' => 'host.machine_id', 'reason' => 'Machine identity is not captured by the portable default adapter.'],
                ['field' => 'host.hostname', 'reason' => 'Hostname capture is disabled by default for privacy and because it is not a stable physical identity.'],
                ['field' => 'host.hardware_uuid', 'reason' => 'No trusted platform-specific hardware identity adapter is configured.'],
                ['field' => 'host.serial_number', 'reason' => 'Hardware serial numbers are not collected by the portable default adapter.'],
                ['field' => 'compute.gpu', 'reason' => 'No GPU-specific capture adapter is configured.'],
                ['field' => 'drivers.gpu_drivers', 'reason' => 'No GPU driver capture adapter is configured.'],
                ['field' => 'container.image_digest', 'reason' => 'No trusted container metadata source is configured.'],
                ['field' => 'runtime.compiler', 'reason' => 'Compiler identity is not exposed portably by this PHP runtime.'],
            ],
            'evidence_refs' => $evidenceRefs,
        ];

        return $manifest;
    }

    private function observed(mixed $value, string $source, string $at): array
    {
        return $this->observation($value, 'OBSERVED', $source, $at);
    }

    private function observation(mixed $value, string $status, string $source, string $at): array
    {
        $entry = ['value' => $value, 'status' => $status];
        if (in_array($status, ['OBSERVED', 'DECLARED', 'INFERRED'], true)) {
            $entry['source'] = $source;
            $entry['observed_at'] = $at;
        }
        return $entry;
    }

    private function unknown(string $reason): array
    {
        return ['value' => null, 'status' => 'UNKNOWN', 'reason' => $reason];
    }

    private function readOsRelease(): array
    {
        $path = '/etc/os-release';
        if (!is_readable($path)) {
            return ['name' => null, 'version' => null];
        }
        $values = [];
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
            if (!str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            if (in_array($key, ['PRETTY_NAME', 'NAME', 'VERSION_ID'], true)) {
                $values[$key] = trim($value, " \t\n\r\0\x0B\"'");
            }
        }
        return [
            'name' => $values['PRETTY_NAME'] ?? $values['NAME'] ?? null,
            'version' => $values['VERSION_ID'] ?? null,
        ];
    }

    private function readCpuModel(): ?string
    {
        $path = '/proc/cpuinfo';
        if (!is_readable($path)) {
            return null;
        }
        $contents = file_get_contents($path);
        if (!is_string($contents)) {
            return null;
        }
        if (preg_match('/^(?:model name|Hardware|Processor)\s*:\s*(.+)$/mi', $contents, $match) === 1) {
            return trim($match[1]);
        }
        return null;
    }

    private function logicalCpuCount(): ?int
    {
        $path = '/proc/cpuinfo';
        if (!is_readable($path)) {
            return null;
        }
        $contents = file_get_contents($path);
        if (!is_string($contents)) {
            return null;
        }
        preg_match_all('/^processor\s*:/mi', $contents, $matches);
        return count($matches[0]) > 0 ? count($matches[0]) : null;
    }

    private function readMemoryBytes(): ?int
    {
        $path = '/proc/meminfo';
        if (!is_readable($path)) {
            return null;
        }
        $contents = file_get_contents($path);
        if (!is_string($contents) || preg_match('/^MemTotal:\s*(\d+)\s+kB$/mi', $contents, $match) !== 1) {
            return null;
        }
        return (int) $match[1] * 1024;
    }

    /** @return list<array<string,mixed>> */
    private function capturePhpExtensions(string $now): array
    {
        $extensions = get_loaded_extensions();
        sort($extensions, SORT_STRING);
        $result = [];
        foreach ($extensions as $name) {
            $version = phpversion($name);
            $result[] = [
                'name' => $name,
                'version' => $version === false ? null : $version,
                'status' => 'OBSERVED',
                'source' => 'get_loaded_extensions/phpversion',
                'observed_at' => $now,
            ];
        }
        return $result;
    }

    /** @return list<array<string,mixed>> */
    private function captureComposerLock(?string $projectRoot): array
    {
        if ($projectRoot === null || trim($projectRoot) === '') {
            return [[
                'kind' => 'composer-lock',
                'status' => 'UNKNOWN',
                'reason' => 'No explicit project root was supplied; no dependency file was searched.',
            ]];
        }
        $root = realpath($projectRoot);
        if ($root === false || !is_dir($root)) {
            return [[
                'kind' => 'composer-lock',
                'status' => 'UNKNOWN',
                'reason' => 'Explicit project root does not resolve to a directory.',
            ]];
        }
        $path = $root . DIRECTORY_SEPARATOR . 'composer.lock';
        if (!is_file($path) || !is_readable($path)) {
            return [[
                'kind' => 'composer-lock',
                'status' => 'NOT_FOUND',
                'reason' => 'composer.lock was not found in the explicit project root.',
            ]];
        }
        $digest = hash_file('sha256', $path);
        $size = filesize($path);
        return [[
            'kind' => 'composer-lock',
            'status' => is_string($digest) ? 'OBSERVED' : 'UNKNOWN',
            'path' => 'composer.lock',
            'sha256' => is_string($digest) ? $digest : null,
            'byte_length' => is_int($size) ? $size : null,
            'source' => 'explicit-project-root',
        ]];
    }

    /** @param list<string> $allowlist
     *  @return list<array<string,mixed>>
     */
    private function captureAllowlistedEnvironment(array $allowlist): array
    {
        $result = [];
        $seen = [];
        foreach ($allowlist as $name) {
            if (!is_string($name) || preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name) !== 1) {
                throw new \InvalidArgumentException('Environment variable allowlist contains an invalid name.');
            }
            if (preg_match('/(TOKEN|PASSWORD|PASSWD|SECRET|PRIVATE|CREDENTIAL|AUTH|API[_-]?KEY)/i', $name) === 1) {
                $result[] = ['name' => $name, 'status' => 'REDACTED'];
                continue;
            }
            if (isset($seen[$name])) {
                continue;
            }
            $seen[$name] = true;
            $value = getenv($name);
            $result[] = $value === false
                ? ['name' => $name, 'status' => 'OMITTED']
                : ['name' => $name, 'status' => 'OBSERVED', 'value' => $value];
        }
        return $result;
    }
}
