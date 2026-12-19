<?php
declare(strict_types=1);

namespace IThink\\AgiPhp\\Memory;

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
        $schemaPath ??= dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
        if (!is_file($schemaPath)) {
            throw new RuntimeException('Memory SQL schema file not found: ' . $schemaPath);
        }
        $sql = file_get_contents($schemaPath);
        if (!is_string($sql) || trim($sql) === '') {
            throw new RuntimeException('Memory SQL schema is empty or unreadable');
        }
        $this->pdo->exec($sql);
        $insert = $this->pdo->prepare(
            'INSERT OR IGNORE INTO memory_schema_migrations (migration_id, applied_at, description)
             VALUES (:id, :at, :description)'
        );
        $insert->execute([
            ':id' => self::SCHEMA_VERSION,
            ':at' => gmdate('Y-m-d\\TH:i:s\\Z'),
            ':description' => 'Initial normalized SQL memory schema',
        ]);
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }
}
