<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Hippocampus;

use IThink\AgiPhp\Brain\Cerebellum\SqlKnowledgeScanner;

use IThink\AgiPhp\Memory\MemoryRepository;
use InvalidArgumentException;
use PDO;
use RuntimeException;

/**
 * Converts passive SQL knowledge candidates into quarantined candidate records
 * in the unified SQL Memory Core. Every imported record remains a candidate.
 * Nothing is executed, promoted, merged or treated as verified.
 */
final class SqlCandidateMemoryImporter
{
    public const NAMESPACE = 'unified_memory';
    public const NAMESPACE_DESCRIPTION = 'Source-preserving quarantined candidates in the unified logical memory.';
    public const ACTOR = 'knowledge_import';

    private const ALLOWED_RIGHTS = [
        'RIGHTS_REVIEW_REQUIRED',
        'INTERNAL_USE_AUTHORIZED',
        'LICENSED_REDISTRIBUTION',
    ];

    public function __construct(
        private readonly PDO $pdo,
        private readonly MemoryRepository $memory
    ) {
        if ($this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('SQL candidate import currently requires SQLite.');
        }
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /**
     * @param array<string,mixed> $scanResult Result of SqlKnowledgeScanner::scan().
     * @return array<string,mixed>
     */
    public function importScanResult(array $scanResult): array
    {
        if (($scanResult['format'] ?? null) !== SqlKnowledgeScanner::FORMAT) {
            throw new InvalidArgumentException('UNSUPPORTED_SQL_SCAN_RESULT_FORMAT.');
        }
        if (($scanResult['sql_executed'] ?? null) !== false
            || ($scanResult['execution_status'] ?? null) !== 'NOT_EXECUTABLE') {
            throw new InvalidArgumentException('SQL_SCAN_RESULT_MUST_REMAIN_NON_EXECUTABLE.');
        }

        $byKind = [
            'schema' => ['imported' => 0, 'unchanged' => 0],
            'row' => ['imported' => 0, 'unchanged' => 0],
            'operation' => ['imported' => 0, 'unchanged' => 0],
        ];
        $imported = 0;
        $unchanged = 0;

        $groups = [
            'schema' => $scanResult['schema_references'] ?? [],
            'row' => $scanResult['row_candidates'] ?? [],
            'operation' => $scanResult['operation_candidates'] ?? [],
        ];
        foreach ($groups as $kind => $candidates) {
            if (!is_array($candidates)) {
                throw new InvalidArgumentException('SQL_SCAN_RESULT_CANDIDATES_INVALID: ' . $kind);
            }
            foreach ($candidates as $candidate) {
                if (!is_array($candidate)) {
                    throw new InvalidArgumentException('SQL_CANDIDATE_INVALID: ' . $kind);
                }
                $result = $this->importCandidate($candidate, $kind);
                if ($result['status'] === 'IMPORTED_AS_CANDIDATE') {
                    $imported++;
                    $byKind[$kind]['imported']++;
                } else {
                    $unchanged++;
                    $byKind[$kind]['unchanged']++;
                }
            }
        }

        return [
            'status' => 'IMPORT_COMPLETED',
            'total_candidates' => $imported + $unchanged,
            'imported_count' => $imported,
            'unchanged_count' => $unchanged,
            'by_kind' => $byKind,
            'execution_status' => 'NOT_EXECUTABLE',
            'automatic_promotion' => false,
        ];
    }

    /**
     * @param array<string,mixed> $candidate
     * @return array{status:string,record_id:string,source_id:string,candidate_id:string,candidate_kind:string}
     */
    public function importCandidate(array $candidate, string $kind): array
    {
        $proposal = self::buildMemoryProposal($candidate, $kind);
        $record = [
            'record_id' => $proposal['record_id'],
            'namespace' => self::NAMESPACE,
            'namespace_description' => self::NAMESPACE_DESCRIPTION,
            'record_type' => $proposal['record_type'],
            'logical_key' => $proposal['logical_key'],
            'title' => $proposal['title'],
            'status' => 'candidate',
            'created_by' => self::ACTOR,
            'change_reason' => 'source_preserving_knowledge_candidate_import',
            'content' => $proposal['content'],
        ];
        $source = $proposal['source'];
        $evidence = $proposal['evidence'];

        if (!$this->memory->hasSource($source['source_id'])) {
            $this->memory->addSource($source);
        }

        $existing = $this->memory->getRecord($proposal['record_id']);
        if ($existing === null) {
            $this->memory->storeRecord($record);
            $status = 'IMPORTED_AS_CANDIDATE';
        } else {
            $expectedHash = hash('sha256', MemoryRepository::encodeCanonical($proposal['content']));
            if (($existing['content_hash'] ?? null) !== $expectedHash) {
                throw new RuntimeException(
                    'Deterministic SQL candidate record ID exists with different content: ' . $proposal['record_id']
                );
            }
            $status = 'UNCHANGED';
        }

        $this->memory->linkSource($proposal['record_id'], $source['source_id'], 'origin');
        $exists = $this->pdo->prepare('SELECT 1 FROM memory_evidence WHERE evidence_id = :id');
        $exists->execute([':id' => $evidence['evidence_id']]);
        if ($exists->fetchColumn() === false) {
            $this->memory->addEvidence($evidence + [
                'record_id' => $proposal['record_id'],
                'source_id' => $source['source_id'],
            ]);
        }

        return [
            'status' => $status,
            'record_id' => $proposal['record_id'],
            'source_id' => $source['source_id'],
            'candidate_id' => $proposal['candidate_id'],
            'candidate_kind' => $kind,
        ];
    }

    /**
     * Build a candidate memory proposal without writing to shared memory.
     * The unified runtime can commit the proposal through its memory gateway.
     *
     * @param array<string,mixed> $candidate
     * @return array<string,mixed>
     */
    public static function buildMemoryProposal(array $candidate, string $kind): array
    {
        self::validateCandidate($candidate, $kind);

        $fingerprint = strtolower((string) $candidate['fingerprint']);
        $sourcePath = (string) $candidate['source_path'];
        $sourceBlobSha = strtolower((string) $candidate['source_blob_sha']);
        $originRepository = (string) $candidate['origin_repository'];
        $originCommit = (string) $candidate['origin_commit'];
        $rights = (string) $candidate['rights_classification'];

        $prefix = match ($kind) {
            'schema' => 'schema',
            'row' => 'row',
            'operation' => 'operation',
        };
        $candidateIdField = $kind === 'schema' ? 'schema_id' : 'candidate_id';
        $candidateId = (string) $candidate[$candidateIdField];

        $recordId = 'unified-sql-' . $prefix . '-candidate-' . substr($fingerprint, 0, 40);
        $sourceId = 'unified-sql-source-' . substr(self::lengthPrefixedHash([
            $originRepository,
            $originCommit,
            $sourcePath,
            $sourceBlobSha,
        ]), 0, 40);

        $content = [
            'origin_repository' => $originRepository,
            'origin_component' => 'SQL knowledge snapshot',
            'transfer_format' => (string) $candidate['format'],
            'transfer_fingerprint' => $fingerprint,
            'source_candidate_id' => $candidateId,
            'candidate_kind' => $kind,
            'admission_status' => (string) $candidate['admission_status'],
            'execution_status' => 'NOT_EXECUTABLE',
            'review_required' => true,
            'source_path' => $sourcePath,
            'source_blob_sha' => $sourceBlobSha,
            'origin_commit' => $originCommit,
            'rights_classification' => $rights,
            'candidate' => $candidate,
        ];

        $span = $candidate['source_span'];
        $evidenceId = 'unified-sql-evidence-' . substr($fingerprint, 0, 40);
        $locator = sprintf(
            '%s bytes %d-%d lines %d:%d-%d:%d statement %d',
            $sourcePath,
            (int) $span['byte_start'],
            (int) $span['byte_end'],
            (int) $span['start_line'],
            (int) $span['start_column'],
            (int) $span['end_line'],
            (int) $span['end_column'],
            (int) $span['statement_ordinal']
        );

        return [
            'record_id' => $recordId,
            'record_type' => 'sql_' . $prefix . '_candidate',
            'logical_key' => $fingerprint,
            'title' => self::truncateTitle(
                'SQL knowledge ' . $kind . ': ' . (string) ($candidate['source_table'] ?? 'schema')
                    . ' from ' . $sourcePath
            ),
            'status' => 'candidate',
            'review_required' => true,
            'candidate_id' => $candidateId,
            'content' => $content,
            'source' => [
                'source_id' => $sourceId,
                'source_type' => 'sql_source_snapshot',
                'title' => 'SQL source snapshot: ' . $sourcePath,
                'locator' => $originRepository . ':' . $sourcePath,
                'publisher' => $originRepository,
                'content_hash' => null,
                'metadata' => [
                    'origin_repository' => $originRepository,
                    'origin_commit' => $originCommit,
                    'source_path' => $sourcePath,
                    'source_blob_sha' => $sourceBlobSha,
                    'rights_classification' => $rights,
                ],
                'created_by' => self::ACTOR,
            ],
            'evidence' => [
                'evidence_id' => $evidenceId,
                'evidence_type' => 'sql_candidate_provenance',
                'excerpt' => 'Candidate ' . $candidateId . ' (' . $kind . ') from ' . $sourcePath,
                'locator' => $locator,
                'assessment_status' => 'unassessed',
                'metadata' => [
                    'candidate_kind' => $kind,
                    'candidate_id' => $candidateId,
                    'candidate_format' => (string) $candidate['format'],
                    'statement_ordinal' => (int) $span['statement_ordinal'],
                    'source_span' => $span,
                    'origin_commit' => $originCommit,
                    'source_blob_sha' => $sourceBlobSha,
                ],
            ],
        ];
    }

    /** @param array<string,mixed> $candidate */
    private static function validateCandidate(array $candidate, string $kind): void
    {
        $expected = match ($kind) {
            'row' => [
                'format' => 'unified-sql-row-candidate/1',
                'admission' => 'CANDIDATE',
                'id_field' => 'candidate_id',
                'extra' => ['row_ordinal', 'source_table', 'source_columns', 'source_values', 'decoded_values', 'canonical_row_hash', 'statement_kind'],
            ],
            'operation' => [
                'format' => 'unified-sql-operation-candidate/1',
                'admission' => 'OPERATION_CANDIDATE',
                'id_field' => 'candidate_id',
                'extra' => ['operation_kind', 'source_table', 'assignments', 'predicate', 'pre_update_state', 'post_update_state', 'original_statement_sha256'],
            ],
            'schema' => [
                'format' => SqlKnowledgeScanner::SCHEMA_REFERENCE_FORMAT,
                'admission' => 'SCHEMA_REFERENCE_ONLY',
                'id_field' => 'schema_id',
                'extra' => ['source_table', 'schema', 'statement_kind'],
            ],
            default => throw new InvalidArgumentException('UNKNOWN_SQL_CANDIDATE_KIND: ' . $kind),
        };

        if (($candidate['format'] ?? null) !== $expected['format']) {
            throw new InvalidArgumentException('SQL_CANDIDATE_FORMAT_MISMATCH: ' . $kind);
        }
        if (($candidate['admission_status'] ?? null) !== $expected['admission']) {
            throw new InvalidArgumentException('SQL_CANDIDATE_ADMISSION_STATUS_INVALID: ' . $kind);
        }
        if (($candidate['execution_status'] ?? null) !== 'NOT_EXECUTABLE') {
            throw new InvalidArgumentException('SQL_CANDIDATE_MUST_REMAIN_NON_EXECUTABLE: ' . $kind);
        }
        if (($candidate['review_required'] ?? null) !== true) {
            throw new InvalidArgumentException('SQL_CANDIDATE_REVIEW_REQUIRED_INVALID: ' . $kind);
        }
        foreach (['origin_repository', 'origin_commit', 'source_path', 'source_blob_sha', 'fingerprint', $expected['id_field'], 'parser_version'] as $field) {
            if (!isset($candidate[$field]) || !is_string($candidate[$field]) || trim($candidate[$field]) === '') {
                throw new InvalidArgumentException('SQL_CANDIDATE_FIELD_REQUIRED: ' . $field);
            }
        }
        if (preg_match('/^[0-9a-f]{64}$/iD', (string) $candidate['fingerprint']) !== 1) {
            throw new InvalidArgumentException('SQL_CANDIDATE_INVALID_FINGERPRINT.');
        }
        if (preg_match('/^[0-9a-f]{40}$/iD', (string) $candidate['source_blob_sha']) !== 1) {
            throw new InvalidArgumentException('SQL_CANDIDATE_INVALID_SOURCE_BLOB_SHA.');
        }
        if (!in_array($candidate['rights_classification'] ?? null, self::ALLOWED_RIGHTS, true)) {
            throw new InvalidArgumentException('SQL_CANDIDATE_RIGHTS_CLASSIFICATION_INVALID.');
        }
        foreach ($expected['extra'] as $field) {
            if (!array_key_exists($field, $candidate)) {
                throw new InvalidArgumentException('SQL_CANDIDATE_FIELD_REQUIRED: ' . $field);
            }
        }
        if (!isset($candidate['source_span']) || !is_array($candidate['source_span'])) {
            throw new InvalidArgumentException('SQL_CANDIDATE_SOURCE_SPAN_REQUIRED.');
        }
        foreach (['statement_ordinal', 'byte_start', 'byte_end', 'start_line', 'start_column', 'end_line', 'end_column'] as $field) {
            if (!array_key_exists($field, $candidate['source_span'])) {
                throw new InvalidArgumentException('SQL_CANDIDATE_SOURCE_SPAN_INVALID: missing ' . $field);
            }
        }
        if ($kind === 'operation') {
            if (($candidate['pre_update_state']['state_status'] ?? null) !== 'UNKNOWN_NOT_RECONSTRUCTED'
                || ($candidate['post_update_state']['state_status'] ?? null) !== 'NOT_COMPUTED') {
                throw new InvalidArgumentException('SQL_OPERATION_STATE_MUST_REMAIN_UNKNOWN.');
            }
        }
    }

    /** @param list<string> $parts */
    private static function lengthPrefixedHash(array $parts): string
    {
        $context = hash_init('sha256');
        foreach ($parts as $part) {
            $bytes = (string) $part;
            hash_update($context, pack('N', strlen($bytes)) . $bytes);
        }
        return hash_final($context);
    }

    private static function truncateTitle(string $title): string
    {
        if (function_exists('mb_substr')) {
            return mb_substr($title, 0, 240, 'UTF-8');
        }
        return substr($title, 0, 240);
    }
}
