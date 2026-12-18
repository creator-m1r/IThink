<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

use PDO;
use PDOException;
use Throwable;

/**
 * Durable SQL adapter for IdentityDecisionLedger.
 *
 * The adapter persists already-validated human decisions. It does not create
 * decisions, interpret evidence, or mutate repository source documents.
 *
 * Version 1 supports PDO SQLite and PDO MySQL/MariaDB. Each driver has an
 * explicit transaction strategy; unknown drivers fail closed.
 */
final class IdentityDecisionLedgerSqlStore
{
    private const SCHEMA_VERSION = 1;
    private const HEAD_TABLE = 'identity_decision_ledger_heads';
    private const RECORD_TABLE = 'identity_decision_ledger_records';
    private const VERSION_TABLE = 'identity_decision_ledger_schema';

    private string $driver;

    public function __construct(
        private readonly PDO $pdo,
        private readonly IdentityDecisionLedger $domain
    ) {
        $this->driver = (string) $this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        if (!in_array($this->driver, ['sqlite', 'mysql'], true)) {
            throw new \InvalidArgumentException('IDV-SQL-001: unsupported PDO driver: ' . $this->driver);
        }
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        if ($this->driver === 'sqlite') {
            $this->pdo->exec('PRAGMA foreign_keys = ON');
        }
    }

    /**
     * Explicit schema installation. This method never drops or recreates data.
     * @return array<string,mixed>
     */
    public function installSchema(): array
    {
        try {
            $this->pdo->exec(
                'CREATE TABLE IF NOT EXISTS ' . self::VERSION_TABLE . ' (
                    singleton_id INTEGER PRIMARY KEY,
                    schema_version INTEGER NOT NULL
                )'
            );
            $this->pdo->exec(
                'CREATE TABLE IF NOT EXISTS ' . self::HEAD_TABLE . ' (
                    ledger_id VARCHAR(128) PRIMARY KEY,
                    format_version INTEGER NOT NULL,
                    record_count BIGINT NOT NULL,
                    head_hash CHAR(64) NOT NULL,
                    created_at VARCHAR(40) NOT NULL,
                    updated_at VARCHAR(40) NOT NULL
                )'
            );
            $this->pdo->exec(
                'CREATE TABLE IF NOT EXISTS ' . self::RECORD_TABLE . ' (
                    ledger_id VARCHAR(128) NOT NULL,
                    sequence BIGINT NOT NULL,
                    record_hash CHAR(64) NOT NULL,
                    record_json TEXT NOT NULL,
                    PRIMARY KEY (ledger_id, sequence),
                    UNIQUE (ledger_id, record_hash),
                    FOREIGN KEY (ledger_id) REFERENCES ' . self::HEAD_TABLE . '(ledger_id)
                )'
            );

            $version = $this->pdo->query(
                'SELECT schema_version FROM ' . self::VERSION_TABLE . ' WHERE singleton_id = 1'
            )->fetchColumn();
            if ($version === false) {
                $insert = $this->pdo->prepare(
                    'INSERT INTO ' . self::VERSION_TABLE . ' (singleton_id, schema_version) VALUES (1, :version)'
                );
                $insert->execute(['version' => self::SCHEMA_VERSION]);
            } elseif ((int) $version !== self::SCHEMA_VERSION) {
                return $this->failure('IDV-SQL-005', 'Database schema version is unsupported.');
            }

            return ['status' => 'IDENTITY_SQL_SCHEMA_READY', 'schema_version' => self::SCHEMA_VERSION];
        } catch (Throwable $e) {
            return $this->failure('IDV-SQL-015', 'Schema installation failed: ' . $e->getMessage());
        }
    }

    /** @return array<string,mixed> */
    public function createLedger(string $ledgerId, string $initializedAt): array
    {
        if (!$this->validLedgerId($ledgerId)) {
            return $this->failure('IDV-SQL-002', 'Ledger identifier is invalid.');
        }
        if (!$this->validTimestamp($initializedAt)) {
            return $this->failure('IDV-SQL-016', 'Initialization timestamp is invalid.');
        }
        $schema = $this->checkSchema();
        if ($schema !== null) {
            return $schema;
        }

        try {
            $sql = 'INSERT INTO ' . self::HEAD_TABLE .
                ' (ledger_id, format_version, record_count, head_hash, created_at, updated_at)' .
                ' VALUES (:id, :format, 0, :head, :created, :updated)';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'id' => $ledgerId,
                'format' => IdentityDecisionLedger::FORMAT_VERSION,
                'head' => IdentityDecisionLedger::GENESIS_HASH,
                'created' => $initializedAt,
                'updated' => $initializedAt,
            ]);
            return [
                'status' => 'IDENTITY_SQL_LEDGER_CREATED',
                'ledger_id' => $ledgerId,
                'ledger' => $this->domain->createEmpty(),
            ];
        } catch (PDOException $e) {
            if ($this->isConstraintViolation($e)) {
                return $this->failure('IDV-SQL-004', 'Ledger identifier already exists.');
            }
            return $this->failure('IDV-SQL-015', 'Ledger creation failed: ' . $e->getMessage());
        }
    }

    /**
     * Enumerates every persisted ledger namespace without loading or mutating
     * individual ledger histories. Ordering is normalized in PHP so results
     * do not depend on database collation rules.
     *
     * @return array<string,mixed>
     */
    public function listLedgerIds(): array
    {
        $schema = $this->checkSchema();
        if ($schema !== null) {
            return $schema;
        }

        try {
            $stmt = $this->pdo->query(
                'SELECT ledger_id FROM ' . self::HEAD_TABLE
            );
            $ledgerIds = [];
            $seen = [];
            while (($value = $stmt->fetchColumn()) !== false) {
                if (!is_string($value) || !$this->validLedgerId($value)) {
                    return $this->failure('IDV-SQL-019', 'Ledger enumeration encountered a malformed persisted identifier.');
                }
                if (isset($seen[$value])) {
                    return $this->failure('IDV-SQL-019', 'Ledger enumeration encountered a duplicate identifier.');
                }
                $seen[$value] = true;
                $ledgerIds[] = $value;
            }

            sort($ledgerIds, SORT_STRING);
            return [
                'status' => 'IDENTITY_SQL_LEDGER_IDS_LISTED',
                'ledger_ids' => $ledgerIds,
                'ledger_count' => count($ledgerIds),
                'ordering' => 'PHP_SORT_STRING_BINARY',
            ];
        } catch (Throwable $e) {
            return $this->failure('IDV-SQL-019', 'Ledger enumeration failed: ' . $e->getMessage());
        }
    }

    /** @return array<string,mixed> */
    public function loadLedger(string $ledgerId): array
    {
        if (!$this->validLedgerId($ledgerId)) {
            return $this->failure('IDV-SQL-002', 'Ledger identifier is invalid.');
        }
        $schema = $this->checkSchema();
        if ($schema !== null) {
            return $schema;
        }

        try {
            $headStmt = $this->pdo->prepare(
                'SELECT format_version, record_count, head_hash FROM ' . self::HEAD_TABLE . ' WHERE ledger_id = :id'
            );
            $headStmt->execute(['id' => $ledgerId]);
            $head = $headStmt->fetch();
            if ($head === false) {
                return $this->failure('IDV-SQL-003', 'Ledger was not found.');
            }
            if ((int) $head['format_version'] !== IdentityDecisionLedger::FORMAT_VERSION
                || !is_numeric($head['record_count'])
                || (int) $head['record_count'] < 0
                || !$this->isSha256((string) $head['head_hash'])) {
                return $this->failure('IDV-SQL-006', 'Persisted ledger head metadata is malformed.');
            }

            $recordsStmt = $this->pdo->prepare(
                'SELECT sequence, record_hash, record_json FROM ' . self::RECORD_TABLE .
                ' WHERE ledger_id = :id ORDER BY sequence ASC'
            );
            $recordsStmt->execute(['id' => $ledgerId]);
            $records = [];
            $expectedSequence = 1;
            while (($row = $recordsStmt->fetch()) !== false) {
                if ((int) $row['sequence'] !== $expectedSequence) {
                    return $this->failure('IDV-SQL-006', 'Persisted record sequence is missing or non-contiguous.');
                }
                try {
                    $record = json_decode((string) $row['record_json'], true, 512, JSON_THROW_ON_ERROR);
                } catch (Throwable) {
                    return $this->failure('IDV-SQL-007', 'Persisted record JSON is malformed.');
                }
                if (!is_array($record)
                    || !isset($record['record_hash'])
                    || !is_string($record['record_hash'])
                    || !hash_equals((string) $row['record_hash'], $record['record_hash'])) {
                    return $this->failure('IDV-SQL-008', 'SQL record hash differs from JSON payload.');
                }
                if ($this->canonicalJson($record) !== (string) $row['record_json']) {
                    return $this->failure('IDV-SQL-007', 'Persisted record JSON is not canonical.');
                }
                $records[] = $record;
                $expectedSequence++;
            }

            if (count($records) !== (int) $head['record_count']) {
                return $this->failure('IDV-SQL-006', 'Persisted record count differs from head metadata.');
            }
            $ledger = [
                'status' => 'IDENTITY_DECISION_LEDGER_VALID',
                'format_version' => IdentityDecisionLedger::FORMAT_VERSION,
                'ledger_version' => IdentityDecisionLedger::VERSION,
                'record_count' => count($records),
                'head_hash' => (string) $head['head_hash'],
                'records' => $records,
            ];
            $validation = $this->domain->validate($ledger);
            if ($validation['status'] !== 'IDENTITY_DECISION_LEDGER_VALID') {
                return $this->failure('IDV-SQL-009', 'Persisted ledger fails domain validation.', $validation['diagnostics'] ?? []);
            }
            return [
                'status' => 'IDENTITY_SQL_LEDGER_LOADED',
                'ledger_id' => $ledgerId,
                'ledger' => $ledger,
                'record_count' => count($records),
                'head_hash' => $ledger['head_hash'],
            ];
        } catch (Throwable $e) {
            return $this->failure('IDV-SQL-015', 'Ledger load failed: ' . $e->getMessage());
        }
    }

    /**
     * Persists exactly one append to an existing ledger.
     * @param array<string,mixed> $candidateLedger
     * @return array<string,mixed>
     */
    public function appendLedger(
        string $ledgerId,
        string $expectedHeadHash,
        array $candidateLedger,
        string $updatedAt
    ): array {
        if (!$this->validLedgerId($ledgerId)) {
            return $this->failure('IDV-SQL-002', 'Ledger identifier is invalid.');
        }
        if (!$this->isSha256($expectedHeadHash)) {
            return $this->failure('IDV-SQL-010', 'Expected head hash is malformed.');
        }
        if (!$this->validTimestamp($updatedAt)) {
            return $this->failure('IDV-SQL-016', 'Updated-at timestamp is invalid.');
        }
        $candidateValidation = $this->domain->validate($candidateLedger);
        if ($candidateValidation['status'] !== 'IDENTITY_DECISION_LEDGER_VALID') {
            return $this->failure('IDV-SQL-009', 'Candidate ledger fails domain validation.', $candidateValidation['diagnostics'] ?? []);
        }
        $schema = $this->checkSchema();
        if ($schema !== null) {
            return $schema;
        }

        $transactionOpen = false;
        try {
            if ($this->driver === 'sqlite') {
                // BEGIN IMMEDIATE obtains SQLite's write reservation before
                // reading the head, preventing two writers from sharing a base.
                $this->pdo->exec('BEGIN IMMEDIATE');
            } else {
                $this->pdo->beginTransaction();
            }
            $transactionOpen = true;

            $headSql = 'SELECT format_version, record_count, head_hash FROM ' . self::HEAD_TABLE . ' WHERE ledger_id = :id';
            if ($this->driver === 'mysql') {
                $headSql .= ' FOR UPDATE';
            }
            $headStmt = $this->pdo->prepare($headSql);
            $headStmt->execute(['id' => $ledgerId]);
            $head = $headStmt->fetch();
            if ($head === false) {
                $this->rollback($transactionOpen);
                return $this->failure('IDV-SQL-003', 'Ledger was not found.');
            }
            $currentCount = (int) $head['record_count'];
            $currentHead = (string) $head['head_hash'];
            if (!hash_equals($currentHead, $expectedHeadHash)) {
                $this->rollback($transactionOpen);
                return $this->failure('IDV-SQL-010', 'Expected head is stale.');
            }
            if ((int) $head['format_version'] !== IdentityDecisionLedger::FORMAT_VERSION
                || !$this->isSha256($currentHead)) {
                $this->rollback($transactionOpen);
                return $this->failure('IDV-SQL-006', 'Persisted head metadata is malformed.');
            }

            $storedStmt = $this->pdo->prepare(
                'SELECT sequence, record_hash, record_json FROM ' . self::RECORD_TABLE .
                ' WHERE ledger_id = :id ORDER BY sequence ASC'
            );
            $storedStmt->execute(['id' => $ledgerId]);
            $storedRows = $storedStmt->fetchAll();
            if (count($storedRows) !== $currentCount
                || count($candidateLedger['records']) !== $currentCount + 1) {
                $this->rollback($transactionOpen);
                return $this->failure('IDV-SQL-011', 'Candidate must contain exactly one new record.');
            }

            for ($i = 0; $i < $currentCount; $i++) {
                $candidateRecord = $candidateLedger['records'][$i] ?? null;
                if (!is_array($candidateRecord)
                    || (int) $storedRows[$i]['sequence'] !== $i + 1
                    || !hash_equals((string) $storedRows[$i]['record_hash'], (string) ($candidateRecord['record_hash'] ?? ''))
                    || $this->canonicalJson($candidateRecord) !== (string) $storedRows[$i]['record_json']) {
                    $this->rollback($transactionOpen);
                    return $this->failure('IDV-SQL-012', 'Candidate rewrites or diverges from persisted history.');
                }
            }

            $newRecord = $candidateLedger['records'][$currentCount];
            if (($newRecord['sequence'] ?? null) !== $currentCount + 1
                || !is_string($newRecord['previous_record_hash'] ?? null)
                || !hash_equals($currentHead, $newRecord['previous_record_hash'])
                || !hash_equals((string) $candidateLedger['head_hash'], (string) $newRecord['record_hash'])) {
                $this->rollback($transactionOpen);
                return $this->failure('IDV-SQL-011', 'Candidate append does not extend the persisted head.');
            }

            $recordJson = $this->canonicalJson($newRecord);
            $insert = $this->pdo->prepare(
                'INSERT INTO ' . self::RECORD_TABLE .
                ' (ledger_id, sequence, record_hash, record_json) VALUES (:id, :sequence, :hash, :json)'
            );
            $insert->execute([
                'id' => $ledgerId,
                'sequence' => $currentCount + 1,
                'hash' => $newRecord['record_hash'],
                'json' => $recordJson,
            ]);

            $update = $this->pdo->prepare(
                'UPDATE ' . self::HEAD_TABLE .
                ' SET record_count = :new_count, head_hash = :new_head, updated_at = :updated' .
                ' WHERE ledger_id = :id AND record_count = :old_count AND head_hash = :old_head'
            );
            $update->execute([
                'new_count' => $currentCount + 1,
                'new_head' => $newRecord['record_hash'],
                'updated' => $updatedAt,
                'id' => $ledgerId,
                'old_count' => $currentCount,
                'old_head' => $currentHead,
            ]);
            if ($update->rowCount() !== 1) {
                $this->rollback($transactionOpen);
                return $this->failure('IDV-SQL-013', 'Conditional head update did not affect exactly one row.');
            }

            if ($this->driver === 'sqlite') {
                $this->pdo->exec('COMMIT');
            } else {
                $this->pdo->commit();
            }
            $transactionOpen = false;
            return [
                'status' => 'IDENTITY_SQL_APPEND_COMMITTED',
                'ledger_id' => $ledgerId,
                'record_hash' => $newRecord['record_hash'],
                'record_count' => $currentCount + 1,
                'head_hash' => $newRecord['record_hash'],
            ];
        } catch (Throwable $e) {
            if ($transactionOpen) {
                try {
                    $this->rollback($transactionOpen);
                } catch (Throwable) {
                    return $this->failure('IDV-SQL-017', 'Rollback failed; transaction outcome requires reload and reconciliation.');
                }
            }
            if ($e instanceof PDOException && $this->isLockContention($e)) {
                return $this->failure('IDV-SQL-018', 'Database write lock is busy; reload the ledger and retry the decision against the current head.');
            }
            if ($e instanceof PDOException && $this->isConstraintViolation($e)) {
                return $this->failure('IDV-SQL-014', 'Unique or foreign-key constraint rejected the append.');
            }
            return $this->failure('IDV-SQL-015', 'Transactional append failed: ' . $e->getMessage());
        }
    }

    private function checkSchema(): ?array
    {
        try {
            $version = $this->pdo->query(
                'SELECT schema_version FROM ' . self::VERSION_TABLE . ' WHERE singleton_id = 1'
            )->fetchColumn();
            if ($version === false || (int) $version !== self::SCHEMA_VERSION) {
                return $this->failure('IDV-SQL-005', 'Schema is missing or has an unsupported version; run explicit installation/migration.');
            }
            return null;
        } catch (Throwable) {
            return $this->failure('IDV-SQL-005', 'Schema is missing or inaccessible.');
        }
    }

    private function rollback(bool &$transactionOpen): void
    {
        if (!$transactionOpen) {
            return;
        }
        if ($this->driver === 'sqlite') {
            $this->pdo->exec('ROLLBACK');
        } elseif ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
        $transactionOpen = false;
    }

    private function validLedgerId(string $value): bool
    {
        return $value !== '' && strlen($value) <= 128 && !str_contains($value, "\0");
    }

    private function validTimestamp(string $value): bool
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/D', $value) !== 1) {
            return false;
        }
        try {
            new \DateTimeImmutable($value);
            $errors = \DateTimeImmutable::getLastErrors();
            return $errors === false
                || (($errors['warning_count'] ?? 0) === 0 && ($errors['error_count'] ?? 0) === 0);
        } catch (Throwable) {
            return false;
        }
    }

    private function isSha256(string $value): bool
    {
        return preg_match('/^[a-f0-9]{64}$/D', $value) === 1;
    }

    /** @param mixed $value */
    private function canonicalize($value)
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map(fn($item) => $this->canonicalize($item), $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $item) {
            $value[$key] = $this->canonicalize($item);
        }
        return $value;
    }

    /** @param mixed $value */
    private function canonicalJson($value): string
    {
        return json_encode(
            $this->canonicalize($value),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }

    /** @return array<string,mixed> */
    private function failure(string $code, string $message, array $causes = []): array
    {
        return [
            'status' => 'IDENTITY_SQL_OPERATION_REJECTED',
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
                'causes' => $causes,
            ]],
        ];
    }

    private function isLockContention(PDOException $e): bool
    {
        $message = strtolower($e->getMessage());
        $driverCode = isset($e->errorInfo[1]) ? (int) $e->errorInfo[1] : null;
        return in_array($driverCode, [5, 6], true)
            || in_array((string) $e->getCode(), ['40001'], true)
            || str_contains($message, 'database is locked')
            || str_contains($message, 'database is busy')
            || str_contains($message, 'database table is locked');
    }

    private function isConstraintViolation(PDOException $e): bool
    {
        $code = (string) $e->getCode();
        return in_array($code, ['23000', '23505', '19', '23001'], true)
            || str_contains(strtolower($e->getMessage()), 'unique constraint');
    }
}
