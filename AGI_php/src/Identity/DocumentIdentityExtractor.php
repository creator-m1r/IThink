<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

/**
 * Extracts document identity declarations without resolving identity conflicts.
 *
 * Only title and explicitly labelled metadata in the document's opening
 * header are declarations. Body mentions remain ordinary occurrences.
 * Filename tokens are recorded as independent candidates, never declarations.
 */
final class DocumentIdentityExtractor
{
    public const VERSION = '1.0.0';

    private const HEADER_LINE_LIMIT = 40;

    private const DECLARATION_LABEL_PATTERN =
        '/^\s*(?:\*\*)?(?:canonical\s+id|algorithm\s+id|identifier|id|идентификатор)\s*(?:\*\*)?\s*[:=]\s*/iu';

    /**
     * @return array<string,mixed>
     */
    public function extract(string $source, string $sourcePath, string $sourceBlobSha): array
    {
        if ($sourcePath === '' || $sourceBlobSha === '') {
            return $this->failure('IDV-DOC-000', 'Source path and source blob SHA are required.');
        }
        if (preg_match('//u', $source) !== 1) {
            return $this->failure('IDV-DOC-001', 'Document source is not valid UTF-8.');
        }

        $lexer = new IdentifierLexer();
        $scan = $lexer->scan($source, $sourcePath, $sourceBlobSha);
        if ($scan['status'] !== 'LEXICAL_SCAN_COMPLETE') {
            return $this->failure('IDV-DOC-002', 'Lexical scan failed; declaration extraction aborted.', $scan['diagnostics']);
        }

        $lines = preg_split('/\n/', $source);
        if (!is_array($lines)) {
            return $this->failure('IDV-DOC-003', 'Unable to split source into lines.');
        }

        $lineStarts = [];
        $offset = 0;
        foreach ($lines as $index => $line) {
            $lineStarts[$index + 1] = $offset;
            $offset += strlen($line) + 1;
        }

        $titleLineNumber = null;
        foreach (array_slice($lines, 0, 10, true) as $index => $candidateLine) {
            if (preg_match('/^\s{0,3}#{1,2}\s+/', $candidateLine) === 1) {
                $titleLineNumber = $index + 1;
                break;
            }
        }

        $declarations = [];
        $classified = [];
        foreach ($scan['occurrences'] as $occurrence) {
            $lineNumber = $occurrence['line_start'];
            $line = $lines[$lineNumber - 1] ?? '';
            $isTitle = $lineNumber === $titleLineNumber;
            $labelMatch = $lineNumber <= self::HEADER_LINE_LIMIT
                && preg_match(self::DECLARATION_LABEL_PATTERN, $line, $labelParts) === 1;

            if ($isTitle || $labelMatch) {
                $role = $isTitle ? 'TITLE_DECLARATION' : 'METADATA_DECLARATION';
                $declarations[] = [
                    'raw_token' => $occurrence['raw_token'],
                    'token_class' => $occurrence['token_class'],
                    'role' => $role,
                    'line_start' => $occurrence['line_start'],
                    'column_start' => $occurrence['column_start'],
                    'byte_offset_start' => $occurrence['byte_offset_start'],
                    'byte_offset_end_exclusive' => $occurrence['byte_offset_end_exclusive'],
                    'occurrence_id' => $occurrence['occurrence_id'],
                    'source_blob_sha' => $sourceBlobSha,
                ];
                $classified[$occurrence['occurrence_id']] = true;
            }
        }

        $filename = basename($sourcePath);
        $filenameScan = $lexer->scan($filename, $sourcePath . '#filename', hash('sha256', $filename));
        $filenameCandidates = array_map(
            static fn (array $occurrence): array => [
                'raw_token' => $occurrence['raw_token'],
                'token_class' => $occurrence['token_class'],
                'candidate_role' => 'FILENAME_IDENTITY_CANDIDATE',
                'automatic_declaration' => false,
            ],
            $filenameScan['occurrences']
        );

        $distinct = [];
        foreach ($declarations as $declaration) {
            $distinct[$declaration['raw_token']] = true;
        }
        $distinctIds = array_keys($distinct);
        $status = match (count($distinctIds)) {
            0 => 'NO_DECLARATION',
            1 => 'SINGLE_DECLARATION',
            default => 'MULTIPLE_DECLARATIONS',
        };

        $bodyOccurrences = [];
        foreach ($scan['occurrences'] as $occurrence) {
            $occurrence['role'] = isset($classified[$occurrence['occurrence_id']])
                ? 'DECLARATION_OCCURRENCE'
                : 'BODY_MENTION';
            $bodyOccurrences[] = $occurrence;
        }

        return [
            'status' => 'DOCUMENT_IDENTITY_EXTRACTION_COMPLETE',
            'identity_status' => $status,
            'source_path' => $sourcePath,
            'source_blob_sha' => $sourceBlobSha,
            'extractor_version' => self::VERSION,
            'declarations' => $declarations,
            'distinct_declared_ids' => $distinctIds,
            'filename_candidates' => $filenameCandidates,
            'occurrences' => $bodyOccurrences,
            'diagnostics' => [],
            'resolution' => 'UNRESOLVED',
            'canonical_document_selected' => false,
        ];
    }

    /** @return array<string,mixed> */
    private function failure(string $code, string $message, array $causes = []): array
    {
        return [
            'status' => 'DOCUMENT_IDENTITY_EXTRACTION_FAILED',
            'identity_status' => 'NOT_EVALUATED',
            'declarations' => [],
            'distinct_declared_ids' => [],
            'filename_candidates' => [],
            'occurrences' => [],
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
                'causes' => $causes,
            ]],
            'resolution' => 'UNRESOLVED',
            'canonical_document_selected' => false,
        ];
    }
}
