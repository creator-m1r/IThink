<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Hippocampus;

use InvalidArgumentException;
use RuntimeException;

/**
 * Read-only resolver from transferred target paths to their immutable source
 * provenance using the generated FULL_TRANSFER_MANIFEST.json.
 */
final class SourceSnapshotCatalog
{
    /** @var array<string,mixed> */
    private array $manifest;
    /** @var array<string,array<string,mixed>> */
    private array $byTargetPath = [];
    private string $rootReal;

    /**
     * @param array<string,mixed> $manifest
     */
    public function __construct(string $iThinkRoot, array $manifest)
    {
        if (($manifest['manifest_format'] ?? null) !== SourceSnapshotScanner::MANIFEST_FORMAT) {
            throw new InvalidArgumentException('UNSUPPORTED_TRANSFER_MANIFEST_FORMAT.');
        }
        if (!isset($manifest['entries']) || !is_array($manifest['entries'])) {
            throw new InvalidArgumentException('TRANSFER_MANIFEST_ENTRIES_MISSING.');
        }
        $rootReal = realpath($iThinkRoot);
        if ($rootReal === false || !is_dir($rootReal)) {
            throw new InvalidArgumentException('REPOSITORY_ROOT_UNRESOLVABLE: ' . $iThinkRoot);
        }
        $this->rootReal = $rootReal;
        $this->manifest = $manifest;

        foreach ($manifest['entries'] as $index => $entry) {
            if (!is_array($entry) || !isset($entry['target_path']) || !is_string($entry['target_path'])) {
                throw new InvalidArgumentException('TRANSFER_MANIFEST_ENTRY_INVALID: ' . $index);
            }
            $normalized = SourceSnapshotScanner::normalizeRelativePath($entry['target_path']);
            if ($normalized === null) {
                throw new InvalidArgumentException('TRANSFER_MANIFEST_ENTRY_UNSAFE_PATH: ' . $entry['target_path']);
            }
            foreach (['source_path', 'sha256', 'git_blob_sha1'] as $field) {
                if (!isset($entry[$field]) || !is_string($entry[$field]) || trim($entry[$field]) === '') {
                    throw new InvalidArgumentException('TRANSFER_MANIFEST_ENTRY_FIELD_MISSING: ' . $field);
                }
            }
            if (isset($this->byTargetPath[$normalized])) {
                throw new InvalidArgumentException('TRANSFER_MANIFEST_DUPLICATE_TARGET_PATH: ' . $normalized);
            }
            $this->byTargetPath[$normalized] = $entry;
        }
    }

    public static function fromFile(string $iThinkRoot, string $manifestPath): self
    {
        if (!is_file($manifestPath)) {
            throw new RuntimeException('TRANSFER_MANIFEST_NOT_FOUND: ' . $manifestPath);
        }
        $json = file_get_contents($manifestPath);
        if ($json === false) {
            throw new RuntimeException('TRANSFER_MANIFEST_UNREADABLE: ' . $manifestPath);
        }
        try {
            $manifest = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $error) {
            throw new InvalidArgumentException('TRANSFER_MANIFEST_INVALID_JSON: ' . $error->getMessage(), 0, $error);
        }
        if (!is_array($manifest)) {
            throw new InvalidArgumentException('TRANSFER_MANIFEST_ROOT_INVALID.');
        }
        return new self($iThinkRoot, $manifest);
    }

    /**
     * @return array<string,mixed>
     */
    public function manifest(): array
    {
        return $this->manifest;
    }

    public function sourceRootOnTarget(): string
    {
        return (string) ($this->manifest['source_root_on_target'] ?? 'AGI_php/knowledge/source_snapshot/source');
    }

    /**
     * Resolve and verify the exact target file against the manifest entry.
     *
     * @return array{
     *   origin_repository:string,
     *   origin_commit:string,
     *   source_path:string,
     *   source_blob_sha:string,
     *   target_path:string,
     *   sha256:string,
     *   category:string,
     *   rights_classification:string
     * }
     */
    public function describeTargetFile(string $filePath): array
    {
        $normalizedInput = str_replace('\\', '/', $filePath);
        $candidatePath = str_starts_with($normalizedInput, '/')
            ? $normalizedInput
            : $this->rootReal . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalizedInput);
        $real = realpath($candidatePath);
        if ($real === false || !is_file($real)) {
            throw new InvalidArgumentException('TRANSFER_TARGET_FILE_NOT_FOUND: ' . $filePath);
        }
        $rootPrefix = $this->rootReal . DIRECTORY_SEPARATOR;
        if (!str_starts_with($real, $rootPrefix)) {
            throw new InvalidArgumentException('TRANSFER_TARGET_OUTSIDE_REPOSITORY: ' . $filePath);
        }
        $relative = str_replace(DIRECTORY_SEPARATOR, '/', substr($real, strlen($rootPrefix)));
        if (!isset($this->byTargetPath[$relative])) {
            throw new InvalidArgumentException('TRANSFER_TARGET_NOT_IN_MANIFEST: ' . $relative);
        }
        $entry = $this->byTargetPath[$relative];
        $content = file_get_contents($real);
        if ($content === false) {
            throw new RuntimeException('TRANSFER_TARGET_UNREADABLE: ' . $relative);
        }
        if (!hash_equals((string) $entry['sha256'], hash('sha256', $content))
            || !hash_equals(strtolower((string) $entry['git_blob_sha1']), (new GitBlobShaVerifier())->calculate($content))) {
            throw new RuntimeException('TRANSFER_TARGET_CONTENT_DIFFERS_FROM_MANIFEST: ' . $relative);
        }

        return [
            'origin_repository' => (string) ($this->manifest['source_repository'] ?? 'external_knowledge_source'),
            'origin_commit' => (string) ($this->manifest['source_git_head'] ?? 'UNKNOWN_SOURCE_COMMIT'),
            'source_path' => (string) $entry['source_path'],
            'source_blob_sha' => strtolower((string) $entry['git_blob_sha1']),
            'target_path' => $relative,
            'sha256' => (string) $entry['sha256'],
            'category' => (string) ($entry['category'] ?? 'OTHER'),
            'rights_classification' => (string) ($entry['rights_classification'] ?? 'RIGHTS_REVIEW_REQUIRED'),
        ];
    }

    /**
     * @return list<string>
     */
    public function targetPaths(): array
    {
        $paths = array_keys($this->byTargetPath);
        sort($paths, SORT_STRING);
        return $paths;
    }
}
