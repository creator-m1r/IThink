<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use IThink\AgiPhp\Brain\Hippocampus\GitBlobShaVerifier;
use IThink\AgiPhp\Brain\TemporalLobe\SqlCreateTableParser;
use IThink\AgiPhp\Brain\TemporalLobe\SqlInsertStatementParser;
use IThink\AgiPhp\Brain\TemporalLobe\SqlStatementLexer;
use IThink\AgiPhp\Brain\TemporalLobe\SqlUpdateStatementParser;

use InvalidArgumentException;

/**
 * Scans one immutable external / SQL snapshot and produces passive schema
 * references, row candidates and operation candidates. Source SQL is never
 * executed, evaluated or applied. Unsupported statements are counted; parser
 * failures are reported explicitly without silently dropping the statement.
 */
final class SqlKnowledgeScanner
{
    public const FORMAT = 'ithink-sql-knowledge-scan/1';
    public const SCHEMA_REFERENCE_FORMAT = 'unified-sql-schema-reference/1';

    private SqlStatementLexer $lexer;
    private SqlCreateTableParser $createTableParser;
    private SqlInsertStatementParser $insertParser;
    private SqlUpdateStatementParser $updateParser;
    private SqlRowCandidateFactory $rowFactory;
    private SqlOperationCandidateFactory $operationFactory;
    private GitBlobShaVerifier $gitBlobVerifier;

    public function __construct(
        ?SqlStatementLexer $lexer = null,
        ?SqlCreateTableParser $createTableParser = null,
        ?SqlInsertStatementParser $insertParser = null,
        ?SqlUpdateStatementParser $updateParser = null,
        ?SqlRowCandidateFactory $rowFactory = null,
        ?SqlOperationCandidateFactory $operationFactory = null,
        ?GitBlobShaVerifier $gitBlobVerifier = null
    ) {
        $this->lexer = $lexer ?? new SqlStatementLexer();
        $this->createTableParser = $createTableParser ?? new SqlCreateTableParser();
        $this->insertParser = $insertParser ?? new SqlInsertStatementParser();
        $this->updateParser = $updateParser ?? new SqlUpdateStatementParser();
        $this->rowFactory = $rowFactory ?? new SqlRowCandidateFactory();
        $this->operationFactory = $operationFactory ?? new SqlOperationCandidateFactory();
        $this->gitBlobVerifier = $gitBlobVerifier ?? new GitBlobShaVerifier();
    }

    /**
     * @param array<string,mixed> $source
     * @return array<string,mixed>
     */
    public function scan(
        string $sql,
        array $source,
        string $rightsClassification,
        bool $collectCandidates = true,
        int $maxCandidates = 10000,
        int $maxStatements = 100000,
        int $maxIssues = 1000
    ): array {
        foreach (['origin_repository', 'origin_commit', 'source_path', 'source_blob_sha'] as $field) {
            if (!isset($source[$field]) || !is_string($source[$field]) || trim($source[$field]) === '') {
                throw new InvalidArgumentException('INVALID_SOURCE_DESCRIPTOR: missing ' . $field);
            }
        }
        if (preg_match('/^[0-9a-f]{40}$/iD', $source['source_blob_sha']) !== 1) {
            throw new InvalidArgumentException('INVALID_SOURCE_DESCRIPTOR: source_blob_sha must be a Git blob SHA-1.');
        }
        if (!in_array($rightsClassification, [
            'RIGHTS_REVIEW_REQUIRED',
            'INTERNAL_USE_AUTHORIZED',
            'LICENSED_REDISTRIBUTION',
        ], true)) {
            throw new InvalidArgumentException('INVALID_RIGHTS_CLASSIFICATION.');
        }
        if ($maxCandidates < 1 || $maxStatements < 1 || $maxIssues < 0) {
            throw new InvalidArgumentException('INVALID_SCANNER_LIMIT.');
        }

        $this->gitBlobVerifier->assertMatches($sql, $source['source_blob_sha']);
        $statements = $this->lexer->split($sql);
        if (count($statements) > $maxStatements) {
            throw new InvalidArgumentException('SCAN_STATEMENT_LIMIT_EXCEEDED: no partial result was produced.');
        }

        $statementKinds = [];
        $schemaReferences = [];
        $rowCandidates = [];
        $operationCandidates = [];
        $issues = [];
        $issueCount = 0;
        $issuesTruncated = false;
        $candidateCount = 0;

        $parsedSchemaCount = 0;
        $parsedRowStatementCount = 0;
        $parsedRowCount = 0;
        $parsedOperationCount = 0;

        foreach ($statements as $statement) {
            $keywords = $this->leadingKeywords((string) $statement['text'], 2);
            $kind = $this->statementKind($keywords);
            $statementKinds[$kind] = ($statementKinds[$kind] ?? 0) + 1;

            if ($keywords === []) {
                $this->recordIssue(
                    $issues,
                    $issueCount,
                    $issuesTruncated,
                    $maxIssues,
                    'EMPTY_OR_NON_KEYWORD_STATEMENT',
                    $statement,
                    'No leading SQL keyword could be identified.'
                );
                continue;
            }

            $first = $keywords[0];
            $second = $keywords[1] ?? '';

            if ($first === 'CREATE' && $second === 'TABLE') {
                try {
                    $schema = $this->createTableParser->parse($statement);
                    $parsedSchemaCount++;
                    if ($collectCandidates) {
                        if ($candidateCount + 1 > $maxCandidates) {
                            throw new InvalidArgumentException('SCAN_CANDIDATE_LIMIT_EXCEEDED: no partial result was produced.');
                        }
                        $schemaReferences[] = $this->buildSchemaCandidate($source, $schema, $rightsClassification);
                        $candidateCount++;
                    }
                } catch (InvalidArgumentException $error) {
                    if (str_starts_with($error->getMessage(), 'SCAN_')) {
                        throw $error;
                    }
                    $this->recordIssue(
                        $issues,
                        $issueCount,
                        $issuesTruncated,
                        $maxIssues,
                        'SCHEMA_PARSE_ERROR',
                        $statement,
                        $error->getMessage()
                    );
                }
                continue;
            }

            if ($first === 'INSERT' || $first === 'REPLACE') {
                try {
                    $parsed = $this->insertParser->parse($statement);
                    $parsedRowStatementCount++;
                    foreach ($parsed['rows'] as $row) {
                        $parsedRowCount++;
                        if ($collectCandidates) {
                            if ($candidateCount + 1 > $maxCandidates) {
                                throw new InvalidArgumentException('SCAN_CANDIDATE_LIMIT_EXCEEDED: no partial result was produced.');
                            }
                            $rowCandidates[] = $this->rowFactory->create(
                                $source,
                                $parsed,
                                $row,
                                $rightsClassification
                            );
                            $candidateCount++;
                        }
                    }
                } catch (InvalidArgumentException $error) {
                    if (str_starts_with($error->getMessage(), 'SCAN_')) {
                        throw $error;
                    }
                    $this->recordIssue(
                        $issues,
                        $issueCount,
                        $issuesTruncated,
                        $maxIssues,
                        'INSERT_PARSE_ERROR',
                        $statement,
                        $error->getMessage()
                    );
                }
                continue;
            }

            if ($first === 'UPDATE') {
                try {
                    $operation = $this->updateParser->parse($statement);
                    $parsedOperationCount++;
                    if ($collectCandidates) {
                        if ($candidateCount + 1 > $maxCandidates) {
                            throw new InvalidArgumentException('SCAN_CANDIDATE_LIMIT_EXCEEDED: no partial result was produced.');
                        }
                        $operationCandidates[] = $this->operationFactory->create(
                            $source,
                            $operation,
                            $rightsClassification
                        );
                        $candidateCount++;
                    }
                } catch (InvalidArgumentException $error) {
                    if (str_starts_with($error->getMessage(), 'SCAN_')) {
                        throw $error;
                    }
                    $this->recordIssue(
                        $issues,
                        $issueCount,
                        $issuesTruncated,
                        $maxIssues,
                        'UPDATE_PARSE_ERROR',
                        $statement,
                        $error->getMessage()
                    );
                }
            }
        }

        ksort($statementKinds, SORT_STRING);
        return [
            'format' => self::FORMAT,
            'source' => [
                'origin_repository' => $source['origin_repository'],
                'origin_commit' => $source['origin_commit'],
                'source_path' => $source['source_path'],
                'source_blob_sha' => strtolower($source['source_blob_sha']),
            ],
            'rights_classification' => $rightsClassification,
            'source_sha256' => hash('sha256', $sql),
            'statement_count' => count($statements),
            'statement_kinds' => $statementKinds,
            'parsed_schema_count' => $parsedSchemaCount,
            'parsed_row_statement_count' => $parsedRowStatementCount,
            'parsed_row_count' => $parsedRowCount,
            'parsed_operation_count' => $parsedOperationCount,
            'schema_reference_count' => count($schemaReferences),
            'row_candidate_count' => count($rowCandidates),
            'operation_candidate_count' => count($operationCandidates),
            'issue_count' => $issueCount,
            'issues_truncated' => $issuesTruncated,
            'issues' => $issues,
            'schema_references' => $schemaReferences,
            'row_candidates' => $rowCandidates,
            'operation_candidates' => $operationCandidates,
            'admission_status' => 'KNOWLEDGE_CANDIDATES_ONLY',
            'execution_status' => 'NOT_EXECUTABLE',
            'sql_executed' => false,
        ];
    }

    /**
     * @param array<string,mixed> $source
     * @param array<string,mixed> $schema
     * @return array<string,mixed>
     */
    private function buildSchemaCandidate(array $source, array $schema, string $rightsClassification): array
    {
        $descriptorHash = hash('sha256', json_encode(
            $schema,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        ));
        $identityParts = [
            $source['origin_repository'],
            $source['origin_commit'],
            $source['source_path'],
            strtolower($source['source_blob_sha']),
            (string) $schema['source_span']['statement_ordinal'],
            $descriptorHash,
            (string) $schema['parser_version'],
        ];
        $context = hash_init('sha256');
        foreach ($identityParts as $part) {
            $bytes = (string) $part;
            hash_update($context, pack('N', strlen($bytes)) . $bytes);
        }
        $fingerprint = hash_final($context);

        return [
            'format' => self::SCHEMA_REFERENCE_FORMAT,
            'schema_id' => 'unified-sql-schema-' . substr($fingerprint, 0, 40),
            'fingerprint' => $fingerprint,
            'origin_repository' => $source['origin_repository'],
            'origin_commit' => $source['origin_commit'],
            'source_path' => $source['source_path'],
            'source_blob_sha' => strtolower($source['source_blob_sha']),
            'statement_ordinal' => (int) $schema['source_span']['statement_ordinal'],
            'source_span' => $schema['source_span'],
            'statement_kind' => 'CREATE_TABLE',
            'source_table' => (string) $schema['source_table'],
            'schema' => $schema,
            'parser_version' => (string) $schema['parser_version'],
            'rights_classification' => $rightsClassification,
            'admission_status' => 'SCHEMA_REFERENCE_ONLY',
            'execution_status' => 'NOT_EXECUTABLE',
            'review_required' => true,
        ];
    }

    /**
     * Return up to $limit leading SQL keywords, skipping whitespace and comments.
     * This is only a classifier helper; it is not a SQL parser.
     *
     * @return list<string>
     */
    private function leadingKeywords(string $sql, int $limit): array
    {
        $length = strlen($sql);
        $offset = 0;
        $keywords = [];
        while ($offset < $length && count($keywords) < $limit) {
            while ($offset < $length && ctype_space($sql[$offset])) {
                $offset++;
            }
            if ($offset >= $length) {
                break;
            }
            $char = $sql[$offset];
            $next = $sql[$offset + 1] ?? '';
            if ($char === '-' && $next === '-') {
                $offset += 2;
                while ($offset < $length && $sql[$offset] !== "\n" && $sql[$offset] !== "\r") {
                    $offset++;
                }
                continue;
            }
            if ($char === '#') {
                while ($offset < $length && $sql[$offset] !== "\n" && $sql[$offset] !== "\r") {
                    $offset++;
                }
                continue;
            }
            if ($char === '/' && $next === '*') {
                $end = strpos($sql, '*/', $offset + 2);
                if ($end === false) {
                    return $keywords;
                }
                $offset = $end + 2;
                continue;
            }
            if (preg_match('/\G([A-Za-z_][A-Za-z0-9_]*)/D', $sql, $match, 0, $offset) === 1) {
                $keywords[] = strtoupper($match[1]);
                $offset += strlen($match[1]);
                continue;
            }
            break;
        }
        return $keywords;
    }

    /** @param list<string> $keywords */
    private function statementKind(array $keywords): string
    {
        if ($keywords === []) {
            return 'UNKNOWN';
        }
        $first = $keywords[0];
        $second = $keywords[1] ?? '';
        if ($first === 'CREATE' && $second === 'TABLE') {
            return 'CREATE_TABLE';
        }
        if ($first === 'CREATE') {
            return $second === '' ? 'CREATE_OTHER' : 'CREATE_' . $second;
        }
        if (in_array($first, ['INSERT', 'REPLACE', 'UPDATE'], true)) {
            return $first;
        }
        return $first;
    }

    /**
     * @param list<array<string,mixed>> $issues
     * @param array<string,mixed> $statement
     */
    private function recordIssue(
        array &$issues,
        int &$issueCount,
        bool &$issuesTruncated,
        int $maxIssues,
        string $code,
        array $statement,
        string $message
    ): void {
        $issueCount++;
        if (count($issues) >= $maxIssues) {
            $issuesTruncated = true;
            return;
        }
        $issues[] = [
            'code' => $code,
            'statement_ordinal' => (int) $statement['ordinal'],
            'start_line' => (int) $statement['start_line'],
            'start_column' => (int) $statement['start_column'],
            'byte_start' => (int) $statement['byte_start'],
            'byte_end' => (int) $statement['byte_end'],
            'message' => $message,
        ];
    }
}
