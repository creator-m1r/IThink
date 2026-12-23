<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Brain\Hippocampus\SourceSnapshotCatalog;
use IThink\AgiPhp\Brain\Hippocampus\SqlCandidateMemoryImporter;
use IThink\AgiPhp\Brain\Cerebellum\SqlKnowledgeScanner;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

$agiRoot = dirname(__DIR__);
$iThinkRoot = dirname($agiRoot);

function snapshotImportResolvePath(string $path, string $base): string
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

if (isset($options['help']) || $positional === []) {
    fwrite(STDOUT, <<<TEXT
Usage:
  php AGI_php/bin/sql-knowledge-import.php TARGET_SQL_FILE [--database=PATH|:memory:]
                                        [--rights=CLASSIFICATION] [--dry-run]
                                        [--max-candidates=N] [--max-statements=N] [--max-issues=N]

TARGET_SQL_FILE must be listed in AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json.
The command parses SQL passively and stores only quarantined candidate records in IThink SQL Memory Core.
No source SQL statement is ever executed or promoted to verified knowledge.
TEXT . PHP_EOL);
    exit(isset($options['help']) ? 0 : 2);
}

$fileArgument = $positional[0];
$manifestPath = snapshotImportResolvePath('AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json', $iThinkRoot);
$maxCandidates = isset($options['max-candidates']) ? (int) $options['max-candidates'] : 10000;
$maxStatements = isset($options['max-statements']) ? (int) $options['max-statements'] : 100000;
$maxIssues = isset($options['max-issues']) ? (int) $options['max-issues'] : 1000;
$dryRun = isset($options['dry-run']);

try {
    $catalog = SourceSnapshotCatalog::fromFile($iThinkRoot, $manifestPath);
    $descriptor = $catalog->describeTargetFile($fileArgument);
    $rights = isset($options['rights']) && is_string($options['rights'])
        ? $options['rights']
        : $descriptor['rights_classification'];
    $absoluteTarget = $iThinkRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $descriptor['target_path']);
    $sql = file_get_contents($absoluteTarget);
    if ($sql === false) {
        throw new RuntimeException('Unable to read target file: ' . $descriptor['target_path']);
    }
    $source = [
        'origin_repository' => $descriptor['origin_repository'],
        'origin_commit' => $descriptor['origin_commit'],
        'source_path' => $descriptor['source_path'],
        'source_blob_sha' => $descriptor['source_blob_sha'],
    ];
    $scanner = new SqlKnowledgeScanner();
    $scan = $scanner->scan($sql, $source, $rights, true, $maxCandidates, $maxStatements, $maxIssues);

    $scanSummary = [
        'format' => $scan['format'],
        'source' => $scan['source'],
        'rights_classification' => $scan['rights_classification'],
        'source_sha256' => $scan['source_sha256'],
        'statement_count' => $scan['statement_count'],
        'statement_kinds' => $scan['statement_kinds'],
        'parsed_schema_count' => $scan['parsed_schema_count'],
        'parsed_row_statement_count' => $scan['parsed_row_statement_count'],
        'parsed_row_count' => $scan['parsed_row_count'],
        'parsed_operation_count' => $scan['parsed_operation_count'],
        'schema_reference_count' => $scan['schema_reference_count'],
        'row_candidate_count' => $scan['row_candidate_count'],
        'operation_candidate_count' => $scan['operation_candidate_count'],
        'issue_count' => $scan['issue_count'],
        'issues_truncated' => $scan['issues_truncated'],
        'issues' => $scan['issues'],
        'execution_status' => $scan['execution_status'],
        'sql_executed' => $scan['sql_executed'],
    ];

    if ($dryRun) {
        $output = [
            'status' => 'DRY_RUN_NOT_PERSISTED',
            'target_path' => $descriptor['target_path'],
            'source' => $scan['source'],
            'rights_classification' => $rights,
            'scan' => $scanSummary,
            'import' => [
                'status' => 'NOT_ATTEMPTED_DRY_RUN',
                'would_import_candidates' => $scan['schema_reference_count']
                    + $scan['row_candidate_count']
                    + $scan['operation_candidate_count'],
            ],
        ];
        fwrite(STDOUT, json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
        exit(0);
    }

    $databaseOption = isset($options['database']) && is_string($options['database']) ? $options['database'] : null;
    if ($databaseOption === ':memory:') {
        $pdo = new PDO('sqlite::memory:');
        MemoryDatabase::configure($pdo, 5000);
    } elseif ($databaseOption !== null) {
        $databasePath = snapshotImportResolvePath($databaseOption, $iThinkRoot);
        $directory = dirname($databasePath);
        if (!is_dir($directory) && !mkdir($directory, 0770, true) && !is_dir($directory)) {
            throw new RuntimeException('Cannot create database directory: ' . $directory);
        }
        $pdo = new PDO('sqlite:' . $databasePath);
        MemoryDatabase::configure($pdo, 5000);
    } else {
        $pdo = MemoryDatabase::connectFromConfig($agiRoot . '/config/memory.php');
    }
    $memoryDatabase = MemoryDatabase::fromPdo($pdo);
    $memoryDatabase->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
    $memory = new MemoryRepository($pdo);
    $importer = new SqlCandidateMemoryImporter($pdo, $memory);
    $importResult = $importer->importScanResult($scan);

    $output = [
        'status' => 'IMPORT_COMPLETED',
        'target_path' => $descriptor['target_path'],
        'source' => $scan['source'],
        'rights_classification' => $rights,
        'scan' => $scanSummary,
        'import' => $importResult,
    ];
    fwrite(STDOUT, json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
    exit(0);
} catch (Throwable $error) {
    fwrite(STDERR, 'ERROR: ' . $error->getMessage() . PHP_EOL);
    exit(2);
}
