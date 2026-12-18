<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

/**
 * Converts identity candidate evidence into deterministic human-review cases.
 *
 * It never resolves aliases, chooses canonical documents, or mutates source data.
 */
final class IdentityReviewEngine
{
    public const VERSION = '1.0.0';

    /**
     * @param array<string,mixed> $registry
     * @return array<string,mixed>
     */
    public function buildReviewQueue(array $registry): array
    {
        if (($registry['status'] ?? '') !== 'IDENTITY_CANDIDATE_REGISTRY_BUILT') {
            return $this->failure('IDV-REV-001', 'A successful identity candidate registry is required.');
        }

        foreach (['documents', 'declaration_candidate_groups', 'filename_evidence_groups'] as $field) {
            if (!isset($registry[$field]) || !is_array($registry[$field])) {
                return $this->failure('IDV-REV-002', 'Registry field is missing or malformed: ' . $field);
            }
        }

        $documentsByKey = [];
        $declaredByDocument = [];
        foreach ($registry['documents'] as $document) {
            if (!is_array($document)
                || !isset($document['document_key'], $document['source_path'], $document['source_blob_sha'])
                || !is_string($document['document_key'])
                || !is_string($document['source_path'])
                || !is_string($document['source_blob_sha'])) {
                return $this->failure('IDV-REV-003', 'Malformed document provenance in registry.');
            }
            $documentsByKey[$document['document_key']] = $document;
            $declaredByDocument[$document['document_key']] = [];
        }

        $cases = [];
        foreach ($registry['declaration_candidate_groups'] as $group) {
            if (!is_array($group) || !isset($group['raw_token'], $group['document_keys'])
                || !is_string($group['raw_token']) || !is_array($group['document_keys'])) {
                return $this->failure('IDV-REV-004', 'Malformed declaration candidate group.');
            }

            $raw = $group['raw_token'];
            $keys = array_values(array_unique(array_filter($group['document_keys'], 'is_string')));
            sort($keys, SORT_STRING);
            foreach ($keys as $key) {
                if (isset($declaredByDocument[$key])) {
                    $declaredByDocument[$key][$raw] = true;
                }
            }

            if (count($keys) > 1) {
                $cases[] = $this->caseRecord(
                    'DUPLICATE_DECLARED_IDENTIFIER',
                    'HIGH',
                    [
                        'raw_token' => $raw,
                        'document_keys' => $keys,
                        'declaration_occurrences' => $group['declaration_occurrences'] ?? [],
                    ],
                    'The same exact raw identifier is declared by multiple document versions. This does not establish whether they are duplicates, revisions, or parallel specifications.'
                );
            }
        }

        foreach ($declaredByDocument as $documentKey => $tokens) {
            $rawIds = array_keys($tokens);
            sort($rawIds, SORT_STRING);
            if (count($rawIds) > 1) {
                $cases[] = $this->caseRecord(
                    'MULTIPLE_DECLARATIONS_IN_DOCUMENT',
                    'HIGH',
                    [
                        'document_key' => $documentKey,
                        'source_path' => $documentsByKey[$documentKey]['source_path'],
                        'source_blob_sha' => $documentsByKey[$documentKey]['source_blob_sha'],
                        'raw_declared_ids' => $rawIds,
                    ],
                    'One source document version declares more than one distinct identifier. No declaration is preferred automatically.'
                );
            }
        }

        $filenameByDocument = [];
        foreach ($registry['filename_evidence_groups'] as $group) {
            if (!is_array($group) || !isset($group['raw_token'], $group['filename_occurrences'])
                || !is_string($group['raw_token']) || !is_array($group['filename_occurrences'])) {
                return $this->failure('IDV-REV-005', 'Malformed filename evidence group.');
            }
            foreach ($group['filename_occurrences'] as $occurrence) {
                if (!is_array($occurrence) || !isset($occurrence['source_path'], $occurrence['source_blob_sha'])) {
                    return $this->failure('IDV-REV-006', 'Malformed filename occurrence.');
                }
                $key = hash('sha256', $occurrence['source_path'] . "\0" . $occurrence['source_blob_sha']);
                $filenameByDocument[$key][$group['raw_token']] = true;
            }
        }

        foreach ($documentsByKey as $documentKey => $document) {
            $declared = array_keys($declaredByDocument[$documentKey] ?? []);
            $filenameIds = array_keys($filenameByDocument[$documentKey] ?? []);
            sort($declared, SORT_STRING);
            sort($filenameIds, SORT_STRING);
            foreach ($filenameIds as $filenameId) {
                if (!in_array($filenameId, $declared, true)) {
                    $cases[] = $this->caseRecord(
                        'FILENAME_DECLARATION_MISMATCH',
                        'MEDIUM',
                        [
                            'document_key' => $documentKey,
                            'source_path' => $document['source_path'],
                            'source_blob_sha' => $document['source_blob_sha'],
                            'filename_candidate' => $filenameId,
                            'declared_ids' => $declared,
                        ],
                        'The filename contains an identifier that is not declared by this document version. Filename evidence is not promoted to identity.'
                    );
                }
            }
        }

        $byPath = [];
        foreach ($documentsByKey as $documentKey => $document) {
            $byPath[$document['source_path']][] = [
                'document_key' => $documentKey,
                'source_blob_sha' => $document['source_blob_sha'],
                'declared_ids' => array_keys($declaredByDocument[$documentKey] ?? []),
            ];
        }
        foreach ($byPath as $path => $versions) {
            $distinctShas = array_values(array_unique(array_column($versions, 'source_blob_sha')));
            sort($distinctShas, SORT_STRING);
            if (count($distinctShas) > 1) {
                usort($versions, static fn(array $a, array $b): int =>
                    [$a['source_blob_sha'], $a['document_key']] <=> [$b['source_blob_sha'], $b['document_key']]
                );
                foreach ($versions as &$version) {
                    sort($version['declared_ids'], SORT_STRING);
                }
                unset($version);
                $cases[] = $this->caseRecord(
                    'SAME_PATH_MULTIPLE_CONTENT_VERSIONS',
                    'MEDIUM',
                    ['source_path' => $path, 'versions' => $versions],
                    'The same repository path is represented by multiple content versions. This is version evidence only; it does not prove a revision or supersession relationship.'
                );
            }
        }

        $canonical = [];
        $compact = [];
        foreach (array_keys($declaredByDocument) as $documentKey) {
            foreach (array_keys($declaredByDocument[$documentKey]) as $raw) {
                if (preg_match('/^AL-AR04-(\d+)$/D', $raw, $m) === 1) {
                    $canonical[$m[1]] = true;
                } elseif (preg_match('/^AL-(\d+)$/D', $raw, $m) === 1) {
                    $compact[$m[1]] = true;
                }
            }
        }
        $commonSuffixes = array_values(array_intersect(array_keys($canonical), array_keys($compact)));
        sort($commonSuffixes, SORT_STRING);
        foreach ($commonSuffixes as $suffix) {
            $cases[] = $this->caseRecord(
                'POSSIBLE_NAMESPACE_EQUIVALENCE',
                'MEDIUM',
                [
                    'compact_candidate' => 'AL-' . $suffix,
                    'canonical_candidate' => 'AL-AR04-' . $suffix,
                    'equivalence_applied' => false,
                ],
                'Compact and canonical-looking identifiers share a numeric suffix. This is a review lead only; namespace equivalence has not been established.'
            );
        }

        $unique = [];
        foreach ($cases as $case) {
            $unique[$case['case_id']] = $case;
        }
        $cases = array_values($unique);
        usort($cases, static fn(array $a, array $b): int => [$a['case_type'], $a['case_id']] <=> [$b['case_type'], $b['case_id']]);

        $counts = [];
        foreach ($cases as $case) {
            $counts[$case['case_type']] = ($counts[$case['case_type']] ?? 0) + 1;
        }
        ksort($counts, SORT_STRING);

        return [
            'status' => 'IDENTITY_REVIEW_QUEUE_BUILT',
            'review_engine_version' => self::VERSION,
            'case_count' => count($cases),
            'case_counts_by_type' => $counts,
            'review_cases' => $cases,
            'automatic_resolution_performed' => false,
            'namespace_equivalence_applied' => false,
            'canonical_document_selected' => false,
            'source_mutation_performed' => false,
        ];
    }

    /** @param array<string,mixed> $evidence
     *  @return array<string,mixed>
     */
    private function caseRecord(string $type, string $severity, array $evidence, string $explanation): array
    {
        $json = json_encode(
            ['case_type' => $type, 'evidence' => $evidence],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
        return [
            'case_id' => 'IRV-' . strtoupper(substr(hash('sha256', $json), 0, 20)),
            'case_type' => $type,
            'severity' => $severity,
            'status' => 'PENDING_HUMAN_REVIEW',
            'evidence' => $evidence,
            'explanation' => $explanation,
            'decision' => null,
        ];
    }

    /** @return array<string,mixed> */
    private function failure(string $code, string $message): array
    {
        return [
            'status' => 'IDENTITY_REVIEW_QUEUE_FAILED',
            'review_engine_version' => self::VERSION,
            'case_count' => 0,
            'case_counts_by_type' => [],
            'review_cases' => [],
            'automatic_resolution_performed' => false,
            'namespace_equivalence_applied' => false,
            'canonical_document_selected' => false,
            'source_mutation_performed' => false,
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
        ];
    }
}
