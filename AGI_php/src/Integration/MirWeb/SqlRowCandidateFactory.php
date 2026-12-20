<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Integration\MirWeb;

use InvalidArgumentException;

/**
 * Builds deterministic, provenance-complete candidate envelopes.
 * It has no persistence dependency and cannot promote or execute knowledge.
 */
final class SqlRowCandidateFactory
{
    private const FORMAT = 'mir-web-sql-row-candidate/1';

    /**
     * @param array<string,mixed> $source
     * @param array<string,mixed> $statement
     * @param array<string,mixed> $row
     * @return array<string,mixed>
     */
    public function create(
        array $source,
        array $statement,
        array $row,
        string $rightsClassification,
        ?string $parserVersion = null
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
        if (($statement['parse_status'] ?? null) !== 'PARSED') {
            throw new InvalidArgumentException('STATEMENT_NOT_PARSED: only parsed statements can produce row candidates.');
        }
        if (($statement['execution_status'] ?? null) !== 'NOT_EXECUTABLE') {
            throw new InvalidArgumentException('EXECUTION_STATUS_INVALID: SQL candidates must remain non-executable.');
        }
        if (!isset($statement['source_span']) || !is_array($statement['source_span'])) {
            throw new InvalidArgumentException('MISSING_SOURCE_SPAN.');
        }
        foreach (['statement_ordinal', 'byte_start', 'byte_end', 'start_line', 'start_column', 'end_line', 'end_column'] as $field) {
            if (!array_key_exists($field, $statement['source_span'])) {
                throw new InvalidArgumentException('INVALID_SOURCE_SPAN: missing ' . $field);
            }
        }
        foreach (['row_ordinal', 'source_columns', 'source_values', 'decoded_values', 'canonical_row_hash'] as $field) {
            if (!array_key_exists($field, $row)) {
                throw new InvalidArgumentException('INVALID_PARSED_ROW: missing ' . $field);
            }
        }
        if (!is_int($row['row_ordinal']) || $row['row_ordinal'] < 1) {
            throw new InvalidArgumentException('INVALID_ROW_ORDINAL.');
        }
        if (preg_match('/^[0-9a-f]{64}$/iD', (string) $row['canonical_row_hash']) !== 1) {
            throw new InvalidArgumentException('INVALID_CANONICAL_ROW_HASH.');
        }

        $parserVersion ??= (string) ($statement['parser_version'] ?? '');
        if ($parserVersion === '') {
            throw new InvalidArgumentException('MISSING_PARSER_VERSION.');
        }

        $identityParts = [
            $source['origin_repository'],
            $source['origin_commit'],
            $source['source_path'],
            strtolower($source['source_blob_sha']),
            (string) $statement['source_span']['statement_ordinal'],
            (string) $row['row_ordinal'],
            strtolower((string) $row['canonical_row_hash']),
            $parserVersion,
        ];

        $context = hash_init('sha256');
        foreach ($identityParts as $part) {
            $bytes = (string) $part;
            hash_update($context, pack('N', strlen($bytes)) . $bytes);
        }
        $fingerprint = hash_final($context);

        return [
            'format' => self::FORMAT,
            'candidate_id' => 'mirweb-sql-row-' . substr($fingerprint, 0, 40),
            'fingerprint' => $fingerprint,
            'origin_repository' => $source['origin_repository'],
            'origin_commit' => $source['origin_commit'],
            'source_path' => $source['source_path'],
            'source_blob_sha' => strtolower($source['source_blob_sha']),
            'statement_ordinal' => (int) $statement['source_span']['statement_ordinal'],
            'row_ordinal' => $row['row_ordinal'],
            'source_span' => $statement['source_span'],
            'statement_kind' => (string) ($statement['statement_kind'] ?? ''),
            'source_table' => (string) ($statement['source_table'] ?? ''),
            'source_columns' => $row['source_columns'],
            'source_values' => $row['source_values'],
            'decoded_values' => $row['decoded_values'],
            'canonical_row_hash' => strtolower((string) $row['canonical_row_hash']),
            'parser_version' => $parserVersion,
            'rights_classification' => $rightsClassification,
            'admission_status' => 'CANDIDATE',
            'execution_status' => 'NOT_EXECUTABLE',
            'review_required' => true,
        ];
    }
}
