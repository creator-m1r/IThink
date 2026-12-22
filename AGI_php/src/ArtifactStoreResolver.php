<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Resolves artifact-store://<namespace>/<relative-path> locators below one
 * explicitly configured local root. No network access or arbitrary file://
 * paths are accepted.
 */
final class ArtifactStoreResolver
{
    private string $root;

    public function __construct(string $rootDirectory)
    {
        $root = realpath($rootDirectory);
        if ($root === false || !is_dir($root) || !is_readable($root)) {
            throw new \\InvalidArgumentException('Artifact store root must be an existing readable directory.');
        }
        $this->root = $root === DIRECTORY_SEPARATOR ? '' : rtrim($root, DIRECTORY_SEPARATOR);
    }

    /**
     * @return array{status:string,path:?string}
     */
    public function resolve(string $locator): array
    {
        $parts = parse_url($locator);
        if (!is_array($parts) || ($parts['scheme'] ?? null) !== 'artifact-store'
            || !isset($parts['host']) || !is_string($parts['host'])
            || preg_match('/^[A-Za-z0-9][A-Za-z0-9._-]{0,63}$/', $parts['host']) !== 1
            || isset($parts['query']) || isset($parts['fragment']) || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
            return ['status' => 'LOCATOR_UNSUPPORTED_OR_INVALID', 'path' => null];
        }

        $rawPath = $parts['path'] ?? '';
        if (!is_string($rawPath) || $rawPath === '' || $rawPath[0] !== '/') {
            return ['status' => 'LOCATOR_PATH_INVALID', 'path' => null];
        }

        $segments = explode('/', substr($rawPath, 1));
        if ($segments === []) {
            return ['status' => 'LOCATOR_PATH_INVALID', 'path' => null];
        }
        $decoded = [];
        foreach ($segments as $segment) {
            $value = rawurldecode($segment);
            if ($value === '' || $value === '.' || $value === '..'
                || str_contains($value, '/') || str_contains($value, '\\')
                || str_contains($value, "\0")) {
                return ['status' => 'LOCATOR_PATH_INVALID', 'path' => null];
            }
            $decoded[] = $value;
        }

        $candidate = $this->root . DIRECTORY_SEPARATOR . $parts['host']
            . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $decoded);
        $real = realpath($candidate);
        if ($real === false) {
            return ['status' => 'FILE_NOT_FOUND', 'path' => null];
        }
        $prefix = $this->root . DIRECTORY_SEPARATOR;
        if (!str_starts_with($real, $prefix)) {
            return ['status' => 'LOCATOR_ESCAPES_STORE_ROOT', 'path' => null];
        }
        if (!is_file($real)) {
            return ['status' => 'LOCATOR_NOT_REGULAR_FILE', 'path' => null];
        }
        if (!is_readable($real)) {
            return ['status' => 'FILE_NOT_READABLE', 'path' => null];
        }

        return ['status' => 'RESOLVED', 'path' => $real];
    }
}
