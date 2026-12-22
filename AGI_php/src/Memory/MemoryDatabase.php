<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use PDO;
use RuntimeException;
use InvalidArgumentException;

/**
 * Opens and initializes the durable SQL memory database.
 * Configuration and schema are external files; knowledge is never embedded here.
 */
final class MemoryDatabase
{
    public const SCHEMA_VERSION = 'memory-core-v1';
    public const DOCUMENT_SCHEMA_VERSION = 'memory-documents-v1';
    public const EXTRACTION_SCHEMA_VERSION = 'memory-document-extractions-v1';
    public const STRUCTURING_SCHEMA_VERSION = 'memory-structuring-v1';
    public const OPERATION_GRAPH_SCHEMA_VERSION = 'memory-operation-graph-v1';
    public const EXPRESSION_AST_SCHEMA_VERSION = 'memory-expression-ast-v1';
    public const HYPOTHESIS_EVIDENCE_SCHEMA_VERSION = 'memory-hypothesis-evidence-v1';
    public const KNOWLEDGE_DEPENDENCY_SCHEMA_VERSION = 'memory-knowledge-dependency-impact-v1';
    public const EXPERIMENT_EVENT_LEDGER_SCHEMA_VERSION = 'memory-experiment-event-ledger-v1';

    public static function connectFromConfig(?string $configPath = null): PDO
    {
        $configPath ??= dirname(__DIR__, 2) . '/config/memory.php';
        if (!is_file($configPath)) {
            throw new RuntimeException('Memory configuration file not found: ' . $configPath);
        }
        $config = require $configPath;
        if (!is_array($config)) {
            throw new RuntimeException('Memory configuration must return an array');
        }
        $driver = $config['driver'] ?? 'sqlite';
        if ($driver !== 'sqlite') {
            throw new InvalidArgumentException('Unsupported memory database driver: ' . (string) $driver);
        }
        $databasePath = $config['database_path'] ?? null;
        if (!is_string($databasePath) || trim($databasePath) === '') {
            throw new InvalidArgumentException('memory.database_path must be a non-empty path');
        }
        if (!str_starts_with($databasePath, DIRECTORY_SEPARATOR)) {
            $databasePath = dirname(__DIR__, 2) . '/' . $databasePath;
        }
        $directory = dirname($databasePath);
        if (!is_dir($directory) && !mkdir($directory, 0770, true) && !is_dir($directory)) {
            throw new RuntimeException('Cannot create memory database directory: ' . $directory);
        }
        $pdo = new PDO('sqlite:' . $databasePath);
        self::configure($pdo, (int) ($config['busy_timeout_ms'] ?? 5000));
        return $pdo;
    }

    public static function fromPdo(PDO $pdo): self
    {
        return new self($pdo);
    }

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('IThink memory currently requires SQLite PDO');
        }
        self::configure($pdo, 5000);
        $this->pdo = $pdo;
    }

    public static function configure(PDO $pdo, int $busyTimeoutMs = 5000): void
    {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('MemoryDatabase requires SQLite PDO');
        }
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
        $pdo->exec('PRAGMA busy_timeout = ' . max(0, $busyTimeoutMs));
        $pdo->exec('PRAGMA journal_mode = WAL');
        $pdo->exec('PRAGMA synchronous = NORMAL');
    }

    public function installSchema(?string $schemaPath = null): void
    {
        $schemaPath ??= dirname(__DIR__, 3) . '/database/schema/001_memory_core.sql';
        if (!is_file($schemaPath)) {
            throw new RuntimeException('Memory SQL schema file not found: ' . $schemaPath);
        }
        $schemas = [
            [$schemaPath, self::SCHEMA_VERSION, 'Initial normalized SQL memory schema'],
            [dirname($schemaPath) . '/002_memory_documents.sql', self::DOCUMENT_SCHEMA_VERSION, 'Immutable source-document snapshots and ingestion audit'],
            [dirname($schemaPath) . '/003_memory_document_extractions.sql', self::EXTRACTION_SCHEMA_VERSION, 'Immutable source-span extractions and append-only review decisions'],
            [dirname($schemaPath) . '/004_memory_structuring.sql', self::STRUCTURING_SCHEMA_VERSION, 'Versioned data-driven structuring profiles and immutable candidates'],
            [dirname($schemaPath) . '/005_memory_operation_graph.sql', self::OPERATION_GRAPH_SCHEMA_VERSION, 'SQL registries and append-only source-grounded operation graph candidates'],
            [dirname($schemaPath) . '/006_memory_expression_ast.sql', self::EXPRESSION_AST_SCHEMA_VERSION, 'SQL registries and append-only typed expression AST snapshots'],
            [dirname($schemaPath) . '/007_hypothesis_evidence_memory.sql', self::HYPOTHESIS_EVIDENCE_SCHEMA_VERSION, 'Append-only versioned hypothesis, evidence, evidence-link and ACH matrix memory'],
            [dirname($schemaPath) . '/008_knowledge_dependency_impact.sql', self::KNOWLEDGE_DEPENDENCY_SCHEMA_VERSION, 'Typed append-only cross-registry dependencies and bounded impact reports'],
            [dirname($schemaPath) . '/009_experiment_event_ledger.sql', self::EXPERIMENT_EVENT_LEDGER_SCHEMA_VERSION, 'Append-only hash-chained experimental events, raw artifact references and deviations'],
        ];
        foreach ($schemas as $schema) {
            $path = $schema[0];
            if (!is_file($path)) {
                throw new RuntimeException('Required SQL memory migration not found: ' . $path);
            }
            $sql = file_get_contents($path);
            if (!is_string($sql) || trim($sql) === '') {
                throw new RuntimeException('Memory SQL schema is empty or unreadable: ' . $path);
            }
            $this->pdo->exec($sql);
            $insert = $this->pdo->prepare(
                'INSERT OR IGNORE INTO memory_schema_migrations (migration_id, applied_at, description) VALUES (:id, :at, :description)'
            );
            $insert->execute([
                ':id' => $schema[1],
                ':at' => gmdate('Y-m-d\TH:i:s\Z'),
                ':description' => $schema[2],
            ]);
        }
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }
}
