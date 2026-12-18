<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

/**
 * Builds a collision-preserving registry of document identity candidates.
 *
 * The registry groups exact raw declared tokens only. It never equates compact
 * and canonical namespaces and never selects a canonical document.
 */
final class IdentityCandidateRegistry
{
    public const VERSION = '1.0.0';

    /**
     * @param array<int,array<string,mixed>> $documentResults
     * @return array<string,mixed>
     */
    public function build(array $documentResults): array
    {
        $declarationGroups = [];
        $filenameGroups = [];
        $documents = [];

        foreach ($documentResults as $index => $result) {
            if (($result['status'] ?? '') !== 'DOCUMENT_IDENTITY_EXTRACTION_COMPLETE') {
                return $this->failure('IDV-REG-001', 'Every input must be a complete document identity extraction result.', $index);
            }
            foreach (['source_path', 'source_blob_sha', 'declarations', 'filename_candidates'] as $required) {
                if (!array_key_exists($required, $result)) {
                    return $this->failure('IDV-REG-002', 'Document result is missing required field: ' . $required, $index);
                }
            }
            if (!is_string($result['source_path']) || $result['source_path'] === ''
                || !is_string($result['source_blob_sha']) || $result['source_blob_sha'] === ''
                || !is_array($result['declarations']) || !is_array($result['filename_candidates'])) {
                return $this->failure('IDV-REG-003', 'Document result contains invalid provenance or collection fields.', $index);
            }

            $documentKey = hash('sha256', $result['source_path'] . "\0" . $result['source_blob_sha']);
            $documents[$documentKey] = [
                'document_key' => $documentKey,
                'source_path' => $result['source_path'],
                'source_blob_sha' => $result['source_blob_sha'],
                'identity_status' => $result['identity_status'] ?? 'NOT_REPORTED',
                'resolution' => 'UNRESOLVED',
            ];

            foreach ($result['declarations'] as $declaration) {
                if (!is_array($declaration)
                    || !isset($declaration['raw_token'], $declaration['occurrence_id'])
                    || !is_string($declaration['raw_token'])
                    || !is_string($declaration['occurrence_id'])) {
                    return $this->failure('IDV-REG-004', 'Declaration occurrence is malformed.', $index);
                }
                $raw = $declaration['raw_token'];
                if (!isset($declarationGroups[$raw])) {
                    $declarationGroups[$raw] = [
                        'raw_token' => $raw,
                        'token_class' => $declaration['token_class'] ?? 'UNCLASSIFIED',
                        'declaration_occurrences' => [],
                        'document_keys' => [],
                    ];
                }
                $declarationGroups[$raw]['declaration_occurrences'][] = [
                    'document_key' => $documentKey,
                    'source_path' => $result['source_path'],
                    'source_blob_sha' => $result['source_blob_sha'],
                    'occurrence_id' => $declaration['occurrence_id'],
                    'role' => $declaration['role'] ?? 'UNCLASSIFIED_DECLARATION',
                    'line_start' => $declaration['line_start'] ?? null,
                    'column_start' => $declaration['column_start'] ?? null,
                    'byte_offset_start' => $declaration['byte_offset_start'] ?? null,
                ];
                $declarationGroups[$raw]['document_keys'][$documentKey] = true;
            }

            foreach ($result['filename_candidates'] as $candidate) {
                if (!is_array($candidate) || !isset($candidate['raw_token']) || !is_string($candidate['raw_token'])) {
                    return $this->failure('IDV-REG-005', 'Filename candidate is malformed.', $index);
                }
                $raw = $candidate['raw_token'];
                if (!isset($filenameGroups[$raw])) {
                    $filenameGroups[$raw] = [
                        'raw_token' => $raw,
                        'filename_occurrences' => [],
                    ];
                }
                $filenameGroups[$raw]['filename_occurrences'][] = [
                    'source_path' => $result['source_path'],
                    'source_blob_sha' => $result['source_blob_sha'],
                    'automatic_declaration' => false,
                ];
            }
        }

        ksort($documents, SORT_STRING);
        ksort($declarationGroups, SORT_STRING);
        ksort($filenameGroups, SORT_STRING);

        $groups = [];
        foreach ($declarationGroups as $raw => $group) {
            $documentKeys = array_keys($group['document_keys']);
            sort($documentKeys, SORT_STRING);
            usort($group['declaration_occurrences'], static function (array $a, array $b): int {
                return [$a['source_path'], $a['source_blob_sha'], $a['byte_offset_start'] ?? -1, $a['occurrence_id']]
                    <=> [$b['source_path'], $b['source_blob_sha'], $b['byte_offset_start'] ?? -1, $b['occurrence_id']];
            });
            $groups[] = [
                'raw_token' => $raw,
                'token_class' => $group['token_class'],
                'declaration_occurrences' => $group['declaration_occurrences'],
                'distinct_document_count' => count($documentKeys),
                'document_keys' => $documentKeys,
                'candidate_status' => count($documentKeys) > 1 ? 'MULTIPLE_DOCUMENT_CANDIDATES' : 'SINGLE_DOCUMENT_CANDIDATE',
                'resolution' => 'UNRESOLVED',
                'canonical_document_selected' => false,
            ];
        }

        $filenameEvidence = [];
        foreach ($filenameGroups as $group) {
            usort($group['filename_occurrences'], static fn(array $a, array $b): int =>
                [$a['source_path'], $a['source_blob_sha']] <=> [$b['source_path'], $b['source_blob_sha']]
            );
            $filenameEvidence[] = $group;
        }

        return [
            'status' => 'IDENTITY_CANDIDATE_REGISTRY_BUILT',
            'registry_version' => self::VERSION,
            'document_count' => count($documents),
            'documents' => array_values($documents),
            'declaration_candidate_groups' => $groups,
            'filename_evidence_groups' => $filenameEvidence,
            'namespace_equivalence_applied' => false,
            'canonical_document_selected' => false,
            'resolution' => 'UNRESOLVED',
            'diagnostics' => [],
        ];
    }

    /** @return array<string,mixed> */
    private function failure(string $code, string $message, int $index): array
    {
        return [
            'status' => 'IDENTITY_CANDIDATE_REGISTRY_FAILED',
            'registry_version' => self::VERSION,
            'document_count' => 0,
            'documents' => [],
            'declaration_candidate_groups' => [],
            'filename_evidence_groups' => [],
            'namespace_equivalence_applied' => false,
            'canonical_document_selected' => false,
            'resolution' => 'UNRESOLVED',
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'document_result_index' => $index,
                'message' => $message,
            ]],
        ];
    }
}
