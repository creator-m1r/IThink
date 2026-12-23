<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Hippocampus;

use InvalidArgumentException;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * Passive, deterministic inventory and integrity verifier for the transferred
 * external source snapshot. It reads files and computes hashes only; it
 * never executes source SQL or imports knowledge.
 */
final class SourceSnapshotScanner
{
    public const INVENTORY_FORMAT = 'ithink-source-inventory/1';
    public const MANIFEST_FORMAT = 'ithink-source-transfer-manifest/1';

    private GitBlobShaVerifier $gitBlobVerifier;

    public function __construct(?GitBlobShaVerifier $gitBlobVerifier = null)
    {
        $this->gitBlobVerifier = $gitBlobVerifier ?? new GitBlobShaVerifier();
    }

    /**
     * Scan every regular file below a directory in deterministic path order.
     *
     * @return array{
     *   format:string,
     *   root_label:string,
     *   file_count:int,
     *   directory_count:int,
     *   total_bytes:int,
     *   extensions:array<string,int>,
     *   entries:list<array<string,mixed>>
     * }
     */
    public function scanDirectory(string $root, string $rootLabel = 'source'): array
    {
        if (!is_dir($root)) {
            throw new InvalidArgumentException('SNAPSHOT_ROOT_NOT_FOUND: ' . $root);
        }
        $rootReal = realpath($root);
        if ($rootReal === false) {
            throw new InvalidArgumentException('SNAPSHOT_ROOT_UNRESOLVABLE: ' . $root);
        }

        $files = [];
        $directoryCount = 0;
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($rootReal, \FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );
        /** @var SplFileInfo $item */
        foreach ($iterator as $item) {
            $path = $item->getPathname();
            if ($item->isLink()) {
                throw new InvalidArgumentException('SNAPSHOT_SYMLINK_NOT_ALLOWED: ' . $path);
            }
            if ($item->isDir()) {
                $directoryCount++;
                continue;
            }
            if (!$item->isFile()) {
                continue;
            }
            $relative = ltrim(str_replace(DIRECTORY_SEPARATOR, '/', substr($path, strlen($rootReal))), '/');
            if ($relative === '') {
                throw new InvalidArgumentException('SNAPSHOT_EMPTY_RELATIVE_PATH: ' . $path);
            }
            $files[] = [$path, $relative];
        }

        usort($files, static fn (array $a, array $b): int => strcmp($a[1], $b[1]));

        $entries = [];
        $extensions = [];
        $totalBytes = 0;
        foreach ($files as [$absolutePath, $relativePath]) {
            $entry = $this->entryForFile($absolutePath, $relativePath);
            $entries[] = $entry;
            $totalBytes += $entry['size'];
            $extensions[$entry['extension']] = ($extensions[$entry['extension']] ?? 0) + 1;
        }
        ksort($extensions, SORT_STRING);

        return [
            'format' => self::INVENTORY_FORMAT,
            'root_label' => $rootLabel,
            'file_count' => count($entries),
            'directory_count' => $directoryCount,
            'total_bytes' => $totalBytes,
            'extensions' => $extensions,
            'entries' => $entries,
        ];
    }

    /**
     * @return array{relative_path:string,size:int,sha256:string,git_blob_sha1:string,extension:string,category:string}
     */
    public function entryForFile(string $absolutePath, string $relativePath): array
    {
        $content = file_get_contents($absolutePath);
        if ($content === false) {
            throw new InvalidArgumentException('SNAPSHOT_FILE_UNREADABLE: ' . $absolutePath);
        }
        $extension = strtolower((string) pathinfo($relativePath, PATHINFO_EXTENSION));
        return [
            'relative_path' => $relativePath,
            'size' => strlen($content),
            'sha256' => hash('sha256', $content),
            'git_blob_sha1' => $this->gitBlobVerifier->calculate($content),
            'extension' => $extension,
            'category' => self::categoryForExtension($extension),
        ];
    }

    /**
     * Verify a transfer manifest against the files present in the target tree.
     * When source_root_on_target is declared, the complete file set is compared,
     * so missing and unexpected files are reported explicitly.
     *
     * @param array<string,mixed> $manifest
     * @return array{status:string,checked_files:int,expected_files:int,errors:list<string>}
     */
    public function verifyManifest(string $repositoryRoot, array $manifest): array
    {
        if (($manifest['manifest_format'] ?? null) !== self::MANIFEST_FORMAT) {
            throw new InvalidArgumentException('UNSUPPORTED_TRANSFER_MANIFEST_FORMAT.');
        }
        if (!isset($manifest['entries']) || !is_array($manifest['entries'])) {
            throw new InvalidArgumentException('TRANSFER_MANIFEST_ENTRIES_MISSING.');
        }
        $rootReal = realpath($repositoryRoot);
        if ($rootReal === false) {
            throw new InvalidArgumentException('REPOSITORY_ROOT_UNRESOLVABLE: ' . $repositoryRoot);
        }

        $errors = [];
        $expectedTargetPaths = [];
        $checked = 0;
        foreach ($manifest['entries'] as $index => $entry) {
            if (!is_array($entry)) {
                $errors[] = 'invalid_entry:' . $index;
                continue;
            }
            foreach (['target_path', 'sha256', 'git_blob_sha1', 'size'] as $field) {
                if (!array_key_exists($field, $entry)) {
                    $errors[] = 'entry_missing_field:' . $index . ':' . $field;
                }
            }
            if (!isset($entry['target_path']) || !is_string($entry['target_path']) || trim($entry['target_path']) === '') {
                $errors[] = 'entry_invalid_target_path:' . $index;
                continue;
            }
            $targetPath = self::normalizeRelativePath($entry['target_path']);
            if ($targetPath === null) {
                $errors[] = 'entry_unsafe_target_path:' . $entry['target_path'];
                continue;
            }
            if (isset($expectedTargetPaths[$targetPath])) {
                $errors[] = 'entry_duplicate_target_path:' . $targetPath;
                continue;
            }
            $expectedTargetPaths[$targetPath] = true;

            if (isset($entry['sha256']) && (!is_string($entry['sha256']) || preg_match('/^[0-9a-f]{64}$/D', $entry['sha256']) !== 1)) {
                $errors[] = 'entry_invalid_sha256:' . $targetPath;
            }
            if (isset($entry['git_blob_sha1'])
                && (!is_string($entry['git_blob_sha1']) || preg_match('/^[0-9a-f]{40}$/D', $entry['git_blob_sha1']) !== 1)) {
                $errors[] = 'entry_invalid_git_blob_sha1:' . $targetPath;
            }
            if (!isset($entry['size']) || !is_int($entry['size']) || $entry['size'] < 0) {
                $errors[] = 'entry_invalid_size:' . $targetPath;
            }

            $absoluteTarget = $rootReal . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $targetPath);
            if (!is_file($absoluteTarget)) {
                $errors[] = 'missing_file:' . $targetPath;
                continue;
            }
            $content = file_get_contents($absoluteTarget);
            if ($content === false) {
                $errors[] = 'unreadable_file:' . $targetPath;
                continue;
            }
            $checked++;
            if (isset($entry['size']) && is_int($entry['size']) && strlen($content) !== $entry['size']) {
                $errors[] = 'size_mismatch:' . $targetPath;
            }
            if (isset($entry['sha256']) && is_string($entry['sha256'])
                && !hash_equals($entry['sha256'], hash('sha256', $content))) {
                $errors[] = 'sha256_mismatch:' . $targetPath;
            }
            if (isset($entry['git_blob_sha1']) && is_string($entry['git_blob_sha1'])
                && !hash_equals($entry['git_blob_sha1'], $this->gitBlobVerifier->calculate($content))) {
                $errors[] = 'git_blob_mismatch:' . $targetPath;
            }
        }

        $sourceRootOnTarget = $manifest['source_root_on_target'] ?? null;
        if (is_string($sourceRootOnTarget) && trim($sourceRootOnTarget) !== '') {
            $normalizedRoot = self::normalizeRelativePath($sourceRootOnTarget);
            if ($normalizedRoot === null) {
                $errors[] = 'unsafe_source_root_on_target:' . $sourceRootOnTarget;
            } else {
                $absoluteSnapshotRoot = $rootReal . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalizedRoot);
                if (!is_dir($absoluteSnapshotRoot)) {
                    $errors[] = 'missing_snapshot_root:' . $normalizedRoot;
                } else {
                    $actualTargetPaths = $this->listRelativeFiles($absoluteSnapshotRoot);
                    $prefix = $normalizedRoot . '/';
                    $expectedUnderRoot = [];
                    foreach (array_keys($expectedTargetPaths) as $expectedPath) {
                        if (str_starts_with($expectedPath, $prefix)) {
                            $expectedUnderRoot[$expectedPath] = true;
                        }
                    }
                    foreach ($actualTargetPaths as $relativePath) {
                        $fullTargetPath = $prefix . $relativePath;
                        if (!isset($expectedUnderRoot[$fullTargetPath])) {
                            $errors[] = 'unexpected_file:' . $fullTargetPath;
                        }
                    }
                    foreach (array_keys($expectedUnderRoot) as $expectedPath) {
                        if (!in_array(substr($expectedPath, strlen($prefix)), $actualTargetPaths, true)) {
                            $errors[] = 'missing_file_from_tree:' . $expectedPath;
                        }
                    }
                }
            }
        }

        return [
            'status' => $errors === [] ? 'MANIFEST_VERIFIED' : 'MANIFEST_MISMATCH',
            'checked_files' => $checked,
            'expected_files' => count($expectedTargetPaths),
            'errors' => $errors,
        ];
    }

    /**
     * @return list<string>
     */
    public function listRelativeFiles(string $root): array
    {
        $rootReal = realpath($root);
        if ($rootReal === false) {
            throw new InvalidArgumentException('DIRECTORY_UNRESOLVABLE: ' . $root);
        }
        $paths = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($rootReal, \FilesystemIterator::SKIP_DOTS)
        );
        /** @var SplFileInfo $item */
        foreach ($iterator as $item) {
            if ($item->isLink()) {
                throw new InvalidArgumentException('SNAPSHOT_SYMLINK_NOT_ALLOWED: ' . $item->getPathname());
            }
            if (!$item->isFile()) {
                continue;
            }
            $paths[] = ltrim(str_replace(DIRECTORY_SEPARATOR, '/', substr($item->getPathname(), strlen($rootReal))), '/');
        }
        sort($paths, SORT_STRING);
        return $paths;
    }

    public static function categoryForExtension(string $extension): string
    {
        return match ($extension) {
            'sql' => 'SQL_SNAPSHOT',
            'json', 'jsonl' => 'STRUCTURED_DATA',
            'md' => 'DOCUMENTATION',
            'txt', 'tsv' => 'TEXT_REFERENCE',
            'php', 'js', 'mjs', 'py', 'swift', 'mm', 'h', 'cpp', 'c', 'rb', 'sh' => 'SOURCE_CODE_REFERENCE',
            'asm' => 'ASSEMBLY_REFERENCE',
            'off' => 'GEOMETRY_DATA',
            '' => 'NO_EXTENSION',
            default => 'OTHER',
        };
    }

    public static function normalizeRelativePath(string $path): ?string
    {
        $normalized = str_replace('\\', '/', $path);
        if ($normalized === '' || str_starts_with($normalized, '/') || preg_match('/^[A-Za-z]:\//', $normalized) === 1) {
            return null;
        }
        $segments = explode('/', $normalized);
        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                return null;
            }
        }
        return implode('/', $segments);
    }
}
