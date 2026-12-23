<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Brain\Hippocampus\SourceSnapshotScanner;

$agiRoot = dirname(__DIR__);
$iThinkRoot = dirname($agiRoot);

function snapshotInventoryResolvePath(string $path, string $base): string
{
    if ($path === '') {
        return $base;
    }
    if (str_starts_with($path, '/')) {
        return $path;
    }
    return rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $path;
}

$options = [];
$positional = [];
foreach (array_slice($argv, 1) as $argument) {
    if (str_starts_with($argument, '--')) {
        $parts = explode('=', substr($argument, 2), 2);
        $options[$parts[0]] = $parts[1] ?? true;
    } else {
        $positional[] = $argument;
    }
}

if (isset($options['help'])) {
    fwrite(STDOUT, <<<TEXT
Usage:
  php AGI_php/bin/source-snapshot-inventory.php [--root=DIR] [--label=source] [--json]
  php AGI_php/bin/source-snapshot-inventory.php --write-manifest=PATH --source-commit=SHA [--source-prefix=PREFIX]
  php AGI_php/bin/source-snapshot-inventory.php --verify=MANIFEST_PATH

The tool only reads files and computes SHA-256 / Git blob SHA-1. It never executes SQL.
TEXT . PHP_EOL);
    exit(0);
}

$scanner = new SourceSnapshotScanner();

try {
    if (isset($options['verify']) && is_string($options['verify'])) {
        $manifestPath = snapshotInventoryResolvePath($options['verify'], $iThinkRoot);
        if (!is_file($manifestPath)) {
            throw new RuntimeException('Manifest not found: ' . $manifestPath);
        }
        $manifest = json_decode((string) file_get_contents($manifestPath), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($manifest)) {
            throw new RuntimeException('Manifest root must be a JSON object.');
        }
        $verification = $scanner->verifyManifest($iThinkRoot, $manifest);
        fwrite(STDOUT, json_encode($verification, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
        exit($verification['status'] === 'MANIFEST_VERIFIED' ? 0 : 2);
    }

    $root = isset($options['root']) && is_string($options['root'])
        ? snapshotInventoryResolvePath($options['root'], $iThinkRoot)
        : $agiRoot . '/knowledge/source_snapshot/source';
    $label = isset($options['label']) && is_string($options['label']) ? $options['label'] : 'source';
    $inventory = $scanner->scanDirectory($root, $label);

    if (isset($options['write-manifest']) && is_string($options['write-manifest'])) {
        $iThinkRootReal = realpath($iThinkRoot);
        $rootReal = realpath($root);
        if ($iThinkRootReal === false || $rootReal === false || !str_starts_with($rootReal, $iThinkRootReal . DIRECTORY_SEPARATOR)) {
            throw new RuntimeException('Manifest root must be inside the IThink repository: ' . $root);
        }
        $rootRelative = str_replace(DIRECTORY_SEPARATOR, '/', substr($rootReal, strlen($iThinkRootReal) + 1));
        $sourcePrefix = isset($options['source-prefix']) && is_string($options['source-prefix'])
            ? trim($options['source-prefix'], '/')
            : '';
        $rights = isset($options['rights']) && is_string($options['rights'])
            ? $options['rights']
            : 'RIGHTS_REVIEW_REQUIRED';
        if (!in_array($rights, ['RIGHTS_REVIEW_REQUIRED', 'INTERNAL_USE_AUTHORIZED', 'LICENSED_REDISTRIBUTION'], true)) {
            throw new RuntimeException('Invalid rights classification: ' . $rights);
        }
        $entries = [];
        foreach ($inventory['entries'] as $entry) {
            $sourceRelativePath = $entry['relative_path'];
            $entries[] = [
                'source_path' => ($sourcePrefix === '' ? '' : $sourcePrefix . '/') . $sourceRelativePath,
                'target_path' => $rootRelative . '/' . $entry['relative_path'],
                'size' => $entry['size'],
                'sha256' => $entry['sha256'],
                'git_blob_sha1' => $entry['git_blob_sha1'],
                'extension' => $entry['extension'],
                'category' => $entry['category'],
                'rights_classification' => $rights,
            ];
        }

        $manifest = [
            'manifest_format' => SourceSnapshotScanner::MANIFEST_FORMAT,
            'target_repository' => 'creator-m1r/IThink',
            'source_repository' => isset($options['source-repository']) && is_string($options['source-repository'])
                ? $options['source-repository']
                : 'external_knowledge_source',
            'source_branch' => isset($options['source-branch']) && is_string($options['source-branch'])
                ? $options['source-branch']
                : 'main',
            'source_git_head' => isset($options['source-commit']) && is_string($options['source-commit'])
                ? $options['source-commit']
                : 'UNKNOWN_SOURCE_COMMIT',
            'captured_at' => gmdate('Y-m-d\TH:i:s\Z'),
            'source_root_on_target' => $rootRelative,
            'included_source_directories' => isset($options['included']) && is_string($options['included'])
                ? array_values(array_filter(array_map('trim', explode(',', $options['included'])), static fn (string $v): bool => $v !== ''))
                : [],
            'excluded_source_paths' => isset($options['excluded']) && is_string($options['excluded'])
                ? array_values(array_filter(array_map('trim', explode(',', $options['excluded'])), static fn (string $v): bool => $v !== ''))
                : [],
            'notes' => isset($options['notes']) && is_string($options['notes']) ? $options['notes'] : '',
            'file_count' => $inventory['file_count'],
            'directory_count' => $inventory['directory_count'],
            'total_bytes' => $inventory['total_bytes'],
            'extensions' => $inventory['extensions'],
            'entries' => $entries,
        ];

        $manifestPath = snapshotInventoryResolvePath($options['write-manifest'], $iThinkRoot);
        $directory = dirname($manifestPath);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Cannot create manifest directory: ' . $directory);
        }
        $encoded = json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        if (file_put_contents($manifestPath, $encoded . PHP_EOL) === false) {
            throw new RuntimeException('Cannot write manifest: ' . $manifestPath);
        }
        $verification = $scanner->verifyManifest($iThinkRoot, $manifest);
        fwrite(STDOUT, json_encode([
            'status' => 'MANIFEST_WRITTEN',
            'manifest_path' => $manifestPath,
            'source_root_on_target' => $rootRelative,
            'file_count' => $inventory['file_count'],
            'directory_count' => $inventory['directory_count'],
            'total_bytes' => $inventory['total_bytes'],
            'extensions' => $inventory['extensions'],
            'verification_status' => $verification['status'],
            'verification_errors' => count($verification['errors']),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
        exit($verification['status'] === 'MANIFEST_VERIFIED' ? 0 : 2);
    }

    if (isset($options['json'])) {
        fwrite(STDOUT, json_encode($inventory, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
    } else {
        fwrite(STDOUT, json_encode([
            'format' => $inventory['format'],
            'root_label' => $inventory['root_label'],
            'file_count' => $inventory['file_count'],
            'directory_count' => $inventory['directory_count'],
            'total_bytes' => $inventory['total_bytes'],
            'extensions' => $inventory['extensions'],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
    }
    exit(0);
} catch (Throwable $error) {
    fwrite(STDERR, 'ERROR: ' . $error->getMessage() . PHP_EOL);
    exit(2);
}
