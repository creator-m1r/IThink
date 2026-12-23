<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Brain\Hippocampus\SourceSnapshotCatalog;
use IThink\AgiPhp\Brain\Cerebellum\SqlKnowledgeScanner;

$agiRoot = dirname(__DIR__);
$iThinkRoot = dirname($agiRoot);

function snapshotScanResolvePath(string $path, string $base): string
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
  php AGI_php/bin/sql-knowledge-scan.php [FILE ...] [--output=PATH] [--max-files=N]
                                   [--max-candidates=N] [--max-statements=N] [--max-issues=N]
                                   [--sample-issues=N] [--rights=CLASSIFICATION]

Without FILE arguments, scans every SQL snapshot listed in FULL_TRANSFER_MANIFEST.json.
The scan never executes SQL; it only creates passive reports and candidate envelopes in memory.
TEXT . PHP_EOL);
    exit(0);
}

$manifestPath = snapshotScanResolvePath('AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json', $iThinkRoot);
$maxCandidates = isset($options['max-candidates']) ? (int) $options['max-candidates'] : 10000;
$maxStatements = isset($options['max-statements']) ? (int) $options['max-statements'] : 100000;
$maxIssues = isset($options['max-issues']) ? (int) $options['max-issues'] : 1000;
$sampleIssueLimit = isset($options['sample-issues']) ? max(0, (int) $options['sample-issues']) : 50;
$maxFiles = isset($options['max-files']) ? max(0, (int) $options['max-files']) : null;
$rightsOverride = isset($options['rights']) && is_string($options['rights']) ? $options['rights'] : null;
$outputPath = isset($options['output']) && is_string($options['output'])
    ? snapshotScanResolvePath($options['output'], $iThinkRoot)
    : null;

try {
    $catalog = SourceSnapshotCatalog::fromFile($iThinkRoot, $manifestPath);
    $scanner = new SqlKnowledgeScanner();

    if ($positional === []) {
        $files = [];
        foreach ($catalog->targetPaths() as $targetPath) {
            if (str_ends_with(strtolower($targetPath), '.sql')) {
                $files[] = $targetPath;
            }
        }
    } else {
        $files = $positional;
    }
    if ($maxFiles !== null) {
        $files = array_slice($files, 0, $maxFiles);
    }

    $aggregate = [
        'format' => 'ithink-sql-corpus-scan/1',
        'manifest_path' => 'AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json',
        'selected_file_count' => count($files),
        'scanned_file_count' => 0,
        'file_error_count' => 0,
        'statement_count' => 0,
        'statement_kinds' => [],
        'parsed_schema_count' => 0,
        'parsed_row_statement_count' => 0,
        'parsed_row_count' => 0,
        'parsed_operation_count' => 0,
        'issue_count' => 0,
        'issue_codes' => [],
        'issue_codes_complete' => true,
        'issue_samples' => [],
        'issue_samples_truncated' => false,
        'file_errors' => [],
        'files' => [],
        'execution_status' => 'NOT_EXECUTABLE',
        'sql_executed' => false,
    ];

    foreach ($files as $file) {
        $descriptor = null;
        try {
            $descriptor = $catalog->describeTargetFile($file);
            $rights = $rightsOverride ?? $descriptor['rights_classification'];
            $absolute = $iThinkRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $descriptor['target_path']);
            $sql = file_get_contents($absolute);
            if ($sql === false) {
                throw new RuntimeException('Unable to read target file: ' . $descriptor['target_path']);
            }
            $source = [
                'origin_repository' => $descriptor['origin_repository'],
                'origin_commit' => $descriptor['origin_commit'],
                'source_path' => $descriptor['source_path'],
                'source_blob_sha' => $descriptor['source_blob_sha'],
            ];
            $scan = $scanner->scan(
                $sql,
                $source,
                $rights,
                false,
                $maxCandidates,
                $maxStatements,
                $maxIssues
            );
            $aggregate['scanned_file_count']++;
            $aggregate['statement_count'] += $scan['statement_count'];
            foreach ($scan['statement_kinds'] as $kind => $count) {
                $aggregate['statement_kinds'][$kind] = ($aggregate['statement_kinds'][$kind] ?? 0) + $count;
            }
            $aggregate['parsed_schema_count'] += $scan['parsed_schema_count'];
            $aggregate['parsed_row_statement_count'] += $scan['parsed_row_statement_count'];
            $aggregate['parsed_row_count'] += $scan['parsed_row_count'];
            $aggregate['parsed_operation_count'] += $scan['parsed_operation_count'];
            $aggregate['issue_count'] += $scan['issue_count'];
            if ($scan['issues_truncated']) {
                $aggregate['issue_codes_complete'] = false;
            }
            foreach ($scan['issues'] as $issue) {
                $code = (string) $issue['code'];
                $aggregate['issue_codes'][$code] = ($aggregate['issue_codes'][$code] ?? 0) + 1;
                if (count($aggregate['issue_samples']) < $sampleIssueLimit) {
                    $aggregate['issue_samples'][] = [
                        'target_path' => $descriptor['target_path'],
                        'source_path' => $descriptor['source_path'],
                    ] + $issue;
                } else {
                    $aggregate['issue_samples_truncated'] = true;
                }
            }
            $aggregate['files'][] = [
                'target_path' => $descriptor['target_path'],
                'source_path' => $descriptor['source_path'],
                'source_blob_sha' => $descriptor['source_blob_sha'],
                'statement_count' => $scan['statement_count'],
                'statement_kinds' => $scan['statement_kinds'],
                'parsed_schema_count' => $scan['parsed_schema_count'],
                'parsed_row_statement_count' => $scan['parsed_row_statement_count'],
                'parsed_row_count' => $scan['parsed_row_count'],
                'parsed_operation_count' => $scan['parsed_operation_count'],
                'issue_count' => $scan['issue_count'],
                'issues_truncated' => $scan['issues_truncated'],
            ];
        } catch (Throwable $error) {
            $aggregate['file_error_count']++;
            $aggregate['file_errors'][] = [
                'target_path' => $descriptor['target_path'] ?? $file,
                'message' => $error->getMessage(),
            ];
        }
    }
    ksort($aggregate['statement_kinds'], SORT_STRING);
    ksort($aggregate['issue_codes'], SORT_STRING);

    if ($outputPath !== null) {
        $directory = dirname($outputPath);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Cannot create output directory: ' . $directory);
        }
        $encoded = json_encode($aggregate, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        if (file_put_contents($outputPath, $encoded . PHP_EOL) === false) {
            throw new RuntimeException('Cannot write scan output: ' . $outputPath);
        }
    }

    if (isset($options['json'])) {
        fwrite(STDOUT, json_encode($aggregate, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
    } else {
        $summary = $aggregate;
        unset($summary['files'], $summary['issue_samples']);
        $summary['issue_samples_truncated'] = $aggregate['issue_samples_truncated'];
        $summary['per_file_report_count'] = count($aggregate['files']);
        $summary['output_written'] = $outputPath;
        fwrite(STDOUT, json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
    }
    exit(0);
} catch (Throwable $error) {
    fwrite(STDERR, 'ERROR: ' . $error->getMessage() . PHP_EOL);
    exit(2);
}
