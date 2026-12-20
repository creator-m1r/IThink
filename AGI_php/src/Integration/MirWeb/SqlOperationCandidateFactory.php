<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Integration\MirWeb;

use InvalidArgumentException;

/**
 * Creates immutable provenance-bound envelopes for parsed SQL operations.
 * Does not execute, replay, persist, or semantically approve operations.
 */
final class SqlOperationCandidateFactory
{
    private const FORMAT = 'mir-web-sql-operation-candidate/1';

    public function create(
        array $source,
        array $operation,
        string $rightsClassification,
        ?string $parserVersion = null
    ): array {
        foreach (['origin_repository', 'origin_commit', 'source_path', 'source_blob_sha'] as $field) {
            if (!isset($source[$field]) || !is_string($source[$field]) || trim($source[$field]) === '') {
                throw new InvalidArgumentException('INVALID_SOURCE_DESCRIPTOR: missing ' . $field);
            }
        }
        if (preg_match('/^[0-9a-f]{40}$/iD', $source['source_blob_sha']) !== 1) {
            throw new InvalidArgumentException('INVALID_SOURCE_DESCRIPTOR: invalid Git blob SHA-1.');
        }
        if (!in_array($rightsClassification, [
            'RIGHTS_REVIEW_REQUIRED',
            'INTERNAL_USE_AUTHORIZED',
            'LICENSED_REDISTRIBUTION',
        ], true)) {
            throw new InvalidArgumentException('INVALID_RIGHTS_CLASSIFICATION.');
        }
        if (($operation['parse_status'] ?? null) !== 'PARSED_OPERATION_CANDIDATE') {
            throw new InvalidArgumentException('OPERATION_NOT_PARSED.');
        }
        if (($operation['statement_kind'] ?? null) !== 'UPDATE') {
            throw new InvalidArgumentException('UNSUPPORTED_OPERATION_KIND.');
        }
        if (($operation['execution_status'] ?? null) !== 'NOT_EXECUTABLE') {
            throw new InvalidArgumentException('OPERATION_MUST_REMAIN_NON_EXECUTABLE.');
        }
        if (($operation['pre_update_state']['state_status'] ?? null) !== 'UNKNOWN_NOT_RECONSTRUCTED') {
            throw new InvalidArgumentException('PRE_UPDATE_STATE_MUST_REMAIN_UNKNOWN.');
        }
        if (($operation['post_update_state']['state_status'] ?? null) !== 'NOT_COMPUTED') {
            throw new InvalidArgumentException('POST_UPDATE_STATE_MUST_REMAIN_UNCOMPUTED.');
        }
        foreach (['source_span', 'source_table', 'assignments', 'predicate', 'original_statement_sha256'] as $field) {
            if (!array_key_exists($field, $operation)) {
                throw new InvalidArgumentException('INVALID_OPERATION: missing ' . $field);
            }
        }
        foreach (['statement_ordinal', 'byte_start', 'byte_end', 'start_line', 'start_column', 'end_line', 'end_column'] as $field) {
            if (!array_key_exists($field, $operation['source_span'])) {
                throw new InvalidArgumentException('INVALID_OPERATION_SPAN: missing ' . $field);
            }
        }
        if (preg_match('/^[0-9a-f]{64}$/iD', (string) $operation['original_statement_sha256']) !== 1) {
            throw new InvalidArgumentException('INVALID_OPERATION_HASH.');
        }
        $parserVersion ??= (string) ($operation['parser_version'] ?? '');
        if ($parserVersion === '') {
            throw new InvalidArgumentException('MISSING_PARSER_VERSION.');
        }

        $operationHash = hash('sha256', json_encode(
            [
                'table' => $operation['source_table'],
                'assignments' => $operation['assignments'],
                'predicate' => $operation['predicate'],
                'statement_sha256' => $operation['original_statement_sha256'],
            ],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        ));

        $identityParts = [
            $source['origin_repository'],
            $source['origin_commit'],
            $source['source_path'],
            strtolower($source['source_blob_sha']),
            (string) $operation['source_span']['statement_ordinal'],
            $operationHash,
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
            'candidate_id' => 'mirweb-sql-operation-' . substr($fingerprint, 0, 40),
            'fingerprint' => $fingerprint,
            'origin_repository' => $source['origin_repository'],
            'origin_commit' => $source['origin_commit'],
            'source_path' => $source['source_path'],
            'source_blob_sha' => strtolower($source['source_blob_sha']),
            'statement_ordinal' => (int) $operation['source_span']['statement_ordinal'],
            'source_span' => $operation['source_span'],
            'operation_kind' => (string) ($operation['operation_kind'] ?? 'ROW_UPDATE'),
            'statement_kind' => 'UPDATE',
            'source_table' => (string) $operation['source_table'],
            'assignments' => $operation['assignments'],
            'predicate' => $operation['predicate'],
            'predicate_status' => 'STRUCTURALLY_PARSED_NOT_EVALUATED',
            'pre_update_state' => ['state_status' => 'UNKNOWN_NOT_RECONSTRUCTED', 'rows' => null],
            'post_update_state' => ['state_status' => 'NOT_COMPUTED', 'rows' => null],
            'original_statement_sha256' => strtolower((string) $operation['original_statement_sha256']),
            'parser_version' => $parserVersion,
            'rights_classification' => $rightsClassification,
            'admission_status' => 'OPERATION_CANDIDATE',
            'execution_status' => 'NOT_EXECUTABLE',
            'review_required' => true,
        ];
    }
}
