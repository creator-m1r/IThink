<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use Throwable;
use IThink\AgiPhp\Identity\DocumentIdentityExtractor;

/**
 * Imports repository knowledge documents into immutable SQL snapshots.
 * It never modifies or deletes the source files.
 */
final class DocumentMemoryImporter
{
    public const VERSION = '1.0.0';

    private MemoryRepository $memory;
    private DocumentIdentityExtractor $identityExtractor;

    public function __construct(MemoryRepository $memory, ?DocumentIdentityExtractor $identityExtractor = null)
    {
        $this->memory = $memory;
        $this->identityExtractor = $identityExtractor ?? new DocumentIdentityExtractor();
    }

    /**
     * @param list<string> $relativeRoots
     * @return array<string,mixed>
     */
    public function importRepository(string $repositoryRoot, array $relativeRoots = ['docs', 'skills']): array
    {
        $root = realpath($repositoryRoot);
        if ($root === false || !is_dir($root)) {
            throw new RuntimeException('Repository root does not exist: ' . $repositoryRoot);
        }
        $startedAt = gmdate('Y-m-d\TH:i:s\Z');
        $paths = [];
        foreach ($relativeRoots as $relativeRoot) {
            if (!is_string($relativeRoot) || trim($relativeRoot) === '' || str_starts_with($relativeRoot, '/')) {
                throw new RuntimeException('Import roots must be non-empty relative paths');
            }
            $normalizedRoot = str_replace(chr(92), '/', $relativeRoot);
            if (in_array('..', explode('/', $normalizedRoot), true)) {
                throw new RuntimeException('Parent-directory traversal is not allowed in import roots: ' . $relativeRoot);
            }
            $absoluteRoot = realpath($root . DIRECTORY_SEPARATOR . $relativeRoot);
            if ($absoluteRoot === false || !is_dir($absoluteRoot) || !str_starts_with($absoluteRoot, $root . DIRECTORY_SEPARATOR)) {
                throw new RuntimeException('Import root is missing or outside repository: ' . $relativeRoot);
            }
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($absoluteRoot, FilesystemIterator::SKIP_DOTS)
            );
            foreach ($iterator as $file) {
                if (!$file->isFile() || $file->isLink()) {
                    continue;
                }
                $extension = strtolower($file->getExtension());
                if (!in_array($extension, ['md', 'txt'], true)) {
                    continue;
                }
                $absolutePath = $file->getRealPath();
                if (!is_string($absolutePath) || !str_starts_with($absolutePath, $root . DIRECTORY_SEPARATOR)) {
                    continue;
                }
                $paths[] = $absolutePath;
            }
        }
        $paths = array_values(array_unique($paths));
        sort($paths, SORT_STRING);

        $imported = 0;
        $unchanged = 0;
        $failed = [];
        $manifestParts = [];
        foreach ($paths as $absolutePath) {
            $relativePath = str_replace(DIRECTORY_SEPARATOR, '/', substr($absolutePath, strlen($root) + 1));
            $content = file_get_contents($absolutePath);
            if (!is_string($content)) {
                $failed[] = ['path' => $relativePath, 'error' => 'READ_FAILED'];
                continue;
            }
            if (preg_match('//u', $content) !== 1) {
                $failed[] = ['path' => $relativePath, 'error' => 'INVALID_UTF8'];
                continue;
            }
            $contentHash = hash('sha256', $content);
            $manifestParts[] = $relativePath . "\0" . $contentHash;
            $title = $this->extractTitle($content, basename($relativePath));
            $documentType = $this->classifyDocument($relativePath, $content);
            try {
                $identity = $this->identityExtractor->extract($content, $relativePath, $contentHash);
            } catch (Throwable $error) {
                $identity = [
                    'status' => 'DOCUMENT_IDENTITY_EXTRACTION_FAILED',
                    'identity_status' => 'NOT_EVALUATED',
                    'diagnostic' => get_class($error) . ': ' . $error->getMessage(),
                    'resolution' => 'UNRESOLVED',
                    'canonical_document_selected' => false,
                ];
            }
            try {
                $result = $this->memory->storeDocumentSnapshot([
                    'document_id' => 'doc-' . substr(hash('sha256', $relativePath), 0, 40),
                    'source_path' => $relativePath,
                    'document_type' => $documentType,
                    'title' => $title,
                    'content_text' => $content,
                    'content_sha256' => $contentHash,
                    'repository' => 'creator-m1r/IThink',
                    'repository_ref' => 'local_working_tree',
                    'identity' => $identity,
                    'metadata' => [
                        'file_extension' => strtolower(pathinfo($relativePath, PATHINFO_EXTENSION)),
                        'byte_count' => strlen($content),
                        'line_count' => substr_count($content, "\n") + 1,
                        'identity_status' => $identity['identity_status'] ?? 'NOT_EVALUATED',
                        'declared_identifiers' => $identity['distinct_declared_ids'] ?? [],
                        'filename_candidates' => $identity['filename_candidates'] ?? [],
                    ],
                    'importer_version' => self::VERSION,
                ]);
                if ($result['status'] === 'IMPORTED') {
                    $imported++;
                } else {
                    $unchanged++;
                }
            } catch (Throwable $error) {
                $failed[] = ['path' => $relativePath, 'error' => get_class($error) . ': ' . $error->getMessage()];
            }
        }
        sort($manifestParts, SORT_STRING);
        $manifestHash = hash('sha256', implode("\n", $manifestParts));
        $completedAt = gmdate('Y-m-d\TH:i:s\Z');
        $status = count($failed) > 0 ? 'IMPORT_COMPLETED_WITH_ERRORS' : 'IMPORT_COMPLETED';
        $run = [
            'run_id' => 'doc-ingest-' . bin2hex(random_bytes(16)),
            'started_at' => $startedAt,
            'completed_at' => $completedAt,
            'status' => $status,
            'manifest_hash' => $manifestHash,
            'scanned_count' => count($paths),
            'imported_count' => $imported,
            'unchanged_count' => $unchanged,
            'failed_count' => count($failed),
            'roots' => $relativeRoots,
            'report' => ['failed_documents' => $failed, 'manifest_entry_count' => count($manifestParts)],
        ];
        $this->memory->recordDocumentIngestionRun($run);
        return $run;
    }

    private function extractTitle(string $content, string $fallback): string
    {
        foreach (preg_split('/\R/', $content) ?: [] as $line) {
            if (preg_match('/^\s{0,3}#\s+(.+?)\s*#*\s*$/u', $line, $match) === 1) {
                return trim($match[1]);
            }
        }
        return $fallback;
    }

    private function classifyDocument(string $path, string $content): string
    {
        if (str_starts_with($path, 'skills/')) {
            return 'skill_specification';
        }
        if (str_starts_with($path, 'docs/experiments/')) {
            return 'experiment_record';
        }
        if (str_starts_with($path, 'docs/human-thought-algorithms/')) {
            return 'human_thought_algorithm';
        }
        if (str_starts_with($path, 'docs/principles/')) {
            return 'principle';
        }
        if (str_starts_with($path, 'docs/sources/')) {
            return 'source_reference';
        }
        if (str_starts_with($path, 'docs/roadmap/')) {
            return 'roadmap';
        }
        if (str_starts_with($path, 'docs/architecture/')) {
            if (preg_match('/\b(?:AL-AR04-\d{3}|AL\d{3}|algorithm passport|паспорт алгоритма)\b/iu', $path . "\n" . substr($content, 0, 5000)) === 1) {
                return 'algorithm_specification';
            }
            return 'architecture_specification';
        }
        return 'knowledge_document';
    }
}
