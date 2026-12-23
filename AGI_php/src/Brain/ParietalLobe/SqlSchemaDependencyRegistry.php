<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\ParietalLobe;

use InvalidArgumentException;

/**
 * Resolves data statements to schema snapshots only through explicit declarations.
 * No table is guessed from a filename and no SQL is executed.
 */
final class SqlSchemaDependencyRegistry
{
    private array $schemas = [];
    private array $declarations = [];

    /**
     * Declarations are data, normally loaded from a reviewed JSON manifest.
     *
     * Required declaration fields:
     * data_source_path, data_source_blob_sha, table,
     * schema_source_path, schema_source_blob_sha.
     */
    public function __construct(array $declarations)
    {
        foreach ($declarations as $ordinal => $declaration) {
            foreach ([
                'data_source_path',
                'data_source_blob_sha',
                'table',
                'schema_source_path',
                'schema_source_blob_sha',
            ] as $field) {
                if (!isset($declaration[$field]) || !is_string($declaration[$field]) || trim($declaration[$field]) === '') {
                    throw new InvalidArgumentException('INVALID_DEPENDENCY_DECLARATION: missing ' . $field . ' at index ' . $ordinal);
                }
            }
            $this->assertBlobSha($declaration['data_source_blob_sha']);
            $this->assertBlobSha($declaration['schema_source_blob_sha']);
            $this->declarations[] = [
                'data_source_path' => $declaration['data_source_path'],
                'data_source_blob_sha' => strtolower($declaration['data_source_blob_sha']),
                'table' => strtolower($declaration['table']),
                'schema_source_path' => $declaration['schema_source_path'],
                'schema_source_blob_sha' => strtolower($declaration['schema_source_blob_sha']),
            ];
        }
    }

    /** @return array<string,mixed> */
    public function registerSchema(array $source, array $schema): array
    {
        foreach (['source_path', 'source_blob_sha'] as $field) {
            if (!isset($source[$field]) || !is_string($source[$field]) || trim($source[$field]) === '') {
                throw new InvalidArgumentException('INVALID_SCHEMA_SOURCE: missing ' . $field);
            }
        }
        $this->assertBlobSha($source['source_blob_sha']);
        if (($schema['parse_status'] ?? null) !== 'PARSED_SCHEMA_REFERENCE') {
            throw new InvalidArgumentException('INVALID_SCHEMA_DESCRIPTOR: schema reference was not parsed.');
        }
        if (($schema['execution_status'] ?? null) !== 'NOT_EXECUTABLE') {
            throw new InvalidArgumentException('INVALID_SCHEMA_DESCRIPTOR: schema must remain non-executable.');
        }
        foreach (['source_table', 'source_span', 'original_statement_sha256', 'ordered_column_names'] as $field) {
            if (!array_key_exists($field, $schema)) {
                throw new InvalidArgumentException('INVALID_SCHEMA_DESCRIPTOR: missing ' . $field);
            }
        }

        $tableKey = strtolower((string) $schema['source_table']);
        $identity = strtolower($source['source_path']) . '|' . strtolower($source['source_blob_sha'])
            . '|' . (string) $schema['source_span']['statement_ordinal'];
        $schemaHash = hash('sha256', json_encode(
            $schema,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        ));

        $existing = $this->schemas[$tableKey][$identity] ?? null;
        if ($existing !== null) {
            if (!hash_equals($existing['schema_descriptor_sha256'], $schemaHash)) {
                return [
                    'registration_status' => 'SCHEMA_DEFINITION_CONFLICT',
                    'source_table' => $schema['source_table'],
                    'schema_identity' => $identity,
                ];
            }
            return [
                'registration_status' => 'SCHEMA_UNCHANGED',
                'source_table' => $schema['source_table'],
                'schema_identity' => $identity,
            ];
        }

        $this->schemas[$tableKey][$identity] = [
            'source_path' => $source['source_path'],
            'source_blob_sha' => strtolower($source['source_blob_sha']),
            'statement_ordinal' => (int) $schema['source_span']['statement_ordinal'],
            'source_table' => (string) $schema['source_table'],
            'schema_descriptor_sha256' => $schemaHash,
            'schema' => $schema,
        ];

        return [
            'registration_status' => 'SCHEMA_REGISTERED',
            'source_table' => $schema['source_table'],
            'schema_identity' => $identity,
        ];
    }

    /** @return array<string,mixed> */
    public function resolveDataStatement(array $dataSource, array $statement): array
    {
        foreach (['source_path', 'source_blob_sha'] as $field) {
            if (!isset($dataSource[$field]) || !is_string($dataSource[$field]) || trim($dataSource[$field]) === '') {
                throw new InvalidArgumentException('INVALID_DATA_SOURCE: missing ' . $field);
            }
        }
        $this->assertBlobSha($dataSource['source_blob_sha']);
        if (!in_array($statement['statement_kind'] ?? null, ['INSERT', 'REPLACE'], true)) {
            throw new InvalidArgumentException('UNSUPPORTED_DATA_STATEMENT: expected parsed INSERT or REPLACE.');
        }
        if (($statement['parse_status'] ?? null) !== 'PARSED') {
            throw new InvalidArgumentException('UNPARSED_DATA_STATEMENT.');
        }

        $table = strtolower((string) ($statement['source_table'] ?? ''));
        if ($table === '') {
            throw new InvalidArgumentException('MISSING_DATA_TABLE.');
        }

        $matches = array_values(array_filter(
            $this->declarations,
            static fn(array $declaration): bool =>
                $declaration['data_source_path'] === $dataSource['source_path']
                && $declaration['data_source_blob_sha'] === strtolower($dataSource['source_blob_sha'])
                && $declaration['table'] === $table
        ));

        if (count($matches) === 0) {
            return [
                'resolution_status' => 'SCHEMA_UNRESOLVED',
                'source_table' => $statement['source_table'],
                'reason' => 'NO_EXPLICIT_DEPENDENCY_DECLARATION',
            ];
        }
        if (count($matches) !== 1) {
            return [
                'resolution_status' => 'SCHEMA_DEPENDENCY_AMBIGUOUS',
                'source_table' => $statement['source_table'],
                'declaration_count' => count($matches),
            ];
        }

        $declaration = $matches[0];
        $schemaKey = $table;
        $schemaMatches = [];
        foreach ($this->schemas[$schemaKey] ?? [] as $registered) {
            if (
                $registered['source_path'] === $declaration['schema_source_path']
                && $registered['source_blob_sha'] === $declaration['schema_source_blob_sha']
                && strtolower($registered['source_table']) === $table
            ) {
                $schemaMatches[] = $registered;
            }
        }

        if (count($schemaMatches) === 0) {
            return [
                'resolution_status' => 'SCHEMA_REFERENCE_MISSING',
                'source_table' => $statement['source_table'],
                'declared_schema_source_path' => $declaration['schema_source_path'],
                'declared_schema_source_blob_sha' => $declaration['schema_source_blob_sha'],
            ];
        }
        if (count($schemaMatches) !== 1) {
            return [
                'resolution_status' => 'SCHEMA_DEFINITION_CONFLICT',
                'source_table' => $statement['source_table'],
                'schema_definition_count' => count($schemaMatches),
            ];
        }

        $resolved = $schemaMatches[0];
        $schemaColumns = $resolved['schema']['ordered_column_names'];
        $insertColumns = $statement['source_columns'];
        $normalizedSchemaColumns = array_map('strtolower', $schemaColumns);
        $unknownColumns = array_values(array_filter(
            $insertColumns,
            static fn(string $column): bool => !in_array(strtolower($column), $normalizedSchemaColumns, true)
        ));

        return [
            'resolution_status' => $unknownColumns === [] ? 'SCHEMA_RESOLVED' : 'SCHEMA_COLUMN_MISMATCH',
            'source_table' => $statement['source_table'],
            'schema_source_path' => $resolved['source_path'],
            'schema_source_blob_sha' => $resolved['source_blob_sha'],
            'schema_statement_ordinal' => $resolved['statement_ordinal'],
            'schema_descriptor_sha256' => $resolved['schema_descriptor_sha256'],
            'ordered_schema_columns' => $schemaColumns,
            'insert_columns' => $insertColumns,
            'unknown_insert_columns' => $unknownColumns,
            'schema_reference' => $resolved['schema'],
            'admission_status' => 'CANDIDATE',
            'execution_status' => 'NOT_EXECUTABLE',
            'review_required' => true,
        ];
    }

    private function assertBlobSha(string $sha): void
    {
        if (preg_match('/^[0-9a-f]{40}$/iD', $sha) !== 1) {
            throw new InvalidArgumentException('INVALID_GIT_BLOB_SHA.');
        }
    }
}
