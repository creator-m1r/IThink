<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use PDO;
use RuntimeException;

/**
 * Builds provisional algorithm-passport candidates from reviewed source sections.
 * Field definitions and heading aliases are read from SQL; no per-algorithm
 * knowledge dictionary is embedded in this class.
 */
final class AlgorithmPassportStructurer
{
    public const PARSER_KEY = 'sql_heading_alias_structurer';
    public const VERSION = '1.0.0';

    private PDO $pdo;
    private MemoryRepository $repository;

    public function __construct(PDO $pdo, MemoryRepository $repository)
    {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('AlgorithmPassportStructurer requires SQLite PDO');
        }
        $this->pdo = $pdo;
        $this->repository = $repository;
    }

    /** @return array<string,mixed> */
    public function structureDocument(
        string $documentId,
        int $documentVersion,
        string $profileKey = 'algorithm_passport',
        string $profileVersion = '1.0.0'
    ): array {
        $document = $this->repository->getDocument($documentId, $documentVersion);
        if ($document === null) {
            throw new InvalidArgumentException('Source document version not found');
        }

        $profileQuery = $this->pdo->prepare(
            'SELECT * FROM memory_structuring_profiles WHERE profile_key=:key AND profile_version=:version'
        );
        $profileQuery->execute([':key' => $profileKey, ':version' => $profileVersion]);
        $profile = $profileQuery->fetch();
        if (!$profile) {
            throw new InvalidArgumentException('Unknown structuring profile version');
        }

        $definitionsQuery = $this->pdo->prepare(
            'SELECT field_key,display_label,value_kind,required_for_completeness,display_order,description
             FROM memory_structuring_field_definitions
             WHERE profile_key=:key AND profile_version=:version
             ORDER BY display_order,field_key'
        );
        $definitionsQuery->execute([':key' => $profileKey, ':version' => $profileVersion]);
        $definitions = $definitionsQuery->fetchAll();

        $aliasesQuery = $this->pdo->prepare(
            'SELECT normalized_heading,field_key FROM memory_structuring_heading_aliases
             WHERE profile_key=:key AND profile_version=:version'
        );
        $aliasesQuery->execute([':key' => $profileKey, ':version' => $profileVersion]);
        $aliases = [];
        foreach ($aliasesQuery->fetchAll() as $alias) {
            $aliases[$alias['normalized_heading']] = $alias['field_key'];
        }

        $definitionByKey = [];
        foreach ($definitions as $definition) {
            $definitionByKey[$definition['field_key']] = $definition;
        }

        $sections = $this->repository->listDocumentExtractions($documentId, $documentVersion);
        $fieldOccurrences = [];
        $unreviewed = [];
        $unmapped = [];
        $reviewStateFingerprint = [];
        foreach ($sections as $section) {
            if ($section['extraction_kind'] !== 'algorithm_section_candidate') {
                continue;
            }
            $reviews = $this->repository->listDocumentExtractionReviews((string) $section['extraction_id']);
            if ($reviews === []) {
                $unreviewed[] = $section['extraction_id'];
                $reviewStateFingerprint[] = (string) $section['extraction_id'] . "\0UNREVIEWED";
                continue;
            }
            $latestReview = $reviews[count($reviews) - 1];
            $reviewStateFingerprint[] = (string) $section['extraction_id'] . "\0" . (string) $latestReview['decision'];
            if ($latestReview['decision'] !== 'ACCEPTED_FOR_STRUCTURING') {
                continue;
            }

            $heading = (string) ($section['payload']['heading'] ?? '');
            $normalized = self::normalizeHeading($heading);
            $fieldKey = $aliases[$normalized] ?? null;
            if ($fieldKey === null || !isset($definitionByKey[$fieldKey])) {
                $unmapped[] = [
                    'extraction_id' => $section['extraction_id'],
                    'heading' => $heading,
                    'normalized_heading' => $normalized,
                ];
                continue;
            }

            $valueText = (string) preg_replace(
                '/\A[ \t]{0,3}#{1,6}[ \t]+[^\r\n]*(?:\r\n|\n|\r)?/u',
                '',
                (string) $section['extracted_text'],
                1
            );
            $occurrence = count($fieldOccurrences[$fieldKey] ?? []) + 1;
            $fieldOccurrences[$fieldKey][] = [
                'field_key' => $fieldKey,
                'occurrence_index' => $occurrence,
                'extraction_id' => $section['extraction_id'],
                'heading_path' => $section['heading_path'],
                'value_kind' => $definitionByKey[$fieldKey]['value_kind'],
                'value_text' => $valueText,
                'value_sha256' => hash('sha256', $valueText),
            ];
        }

        $missingRequired = [];
        $fieldCounts = [];
        foreach ($definitions as $definition) {
            $key = $definition['field_key'];
            $count = count($fieldOccurrences[$key] ?? []);
            $fieldCounts[$key] = $count;
            if ((int) $definition['required_for_completeness'] === 1 && $count === 0) {
                $missingRequired[] = $key;
            }
        }

        $allFields = [];
        foreach ($fieldOccurrences as $occurrences) {
            foreach ($occurrences as $field) {
                $allFields[] = $field;
            }
        }
        usort($allFields, static function (array $a, array $b) use ($definitionByKey): int {
            $order = (int) $definitionByKey[$a['field_key']]['display_order']
                <=> (int) $definitionByKey[$b['field_key']]['display_order'];
            return $order !== 0 ? $order : ($a['occurrence_index'] <=> $b['occurrence_index']);
        });

        if ($allFields === []) {
            return [
                'status' => 'NO_REVIEWED_FIELDS',
                'candidate_id' => null,
                'field_count' => 0,
                'unreviewed_extraction_ids' => $unreviewed,
                'unmapped_headings' => $unmapped,
                'missing_required_fields' => array_column(
                    array_filter($definitions, static fn(array $d): bool => (int) $d['required_for_completeness'] === 1),
                    'field_key'
                ),
            ];
        }

        $sourceExtractionIds = array_values(array_unique($reviewStateFingerprint));
        sort($sourceExtractionIds, SORT_STRING);
        $candidateId = 'sc-' . substr(hash('sha256', implode("\0", [
            $documentId, (string) $documentVersion, $profileKey, $profileVersion, self::PARSER_KEY, self::VERSION, ...$sourceExtractionIds,
        ])), 0, 40);
        $candidate = [
            'candidate_id' => $candidateId,
            'document_id' => $documentId,
            'document_version' => $documentVersion,
            'profile_key' => $profileKey,
            'profile_version' => $profileVersion,
            'parser_key' => self::PARSER_KEY,
            'parser_version' => self::VERSION,
            'source_content_sha256' => $document['content_sha256'],
            'candidate_status' => 'CANDIDATE',
            'completeness' => [
                'field_counts' => $fieldCounts,
                'missing_required_fields' => $missingRequired,
                'complete_by_profile_definition' => $missingRequired === [],
                'semantic_validation' => 'NOT_PERFORMED',
                'scientific_verification' => 'NOT_PERFORMED',
                'execution_authorized' => false,
                'unreviewed_extraction_ids' => $unreviewed,
                'unmapped_headings' => $unmapped,
            ],
            'fields' => $allFields,
        ];

        $persisted = $this->repository->storeStructuredCandidate($candidate);
        return [
            'status' => $persisted['status'],
            'candidate_id' => $candidateId,
            'candidate_revision' => $persisted['candidate_revision'],
            'field_count' => count($allFields),
            'missing_required_fields' => $missingRequired,
            'unreviewed_extraction_ids' => $unreviewed,
            'unmapped_headings' => $unmapped,
            'candidate_status' => 'CANDIDATE',
            'scientific_verification' => 'NOT_PERFORMED',
            'execution_authorized' => false,
        ];
    }

    private static function normalizeHeading(string $heading): string
    {
        $heading = trim($heading);
        if (function_exists('mb_strtolower')) {
            $heading = mb_strtolower($heading, 'UTF-8');
        } else {
            $heading = strtolower(strtr($heading, [
                'А'=>'а','Б'=>'б','В'=>'в','Г'=>'г','Д'=>'д','Е'=>'е','Ё'=>'ё','Ж'=>'ж','З'=>'з',
                'И'=>'и','Й'=>'й','К'=>'к','Л'=>'л','М'=>'м','Н'=>'н','О'=>'о','П'=>'п','Р'=>'р',
                'С'=>'с','Т'=>'т','У'=>'у','Ф'=>'ф','Х'=>'х','Ц'=>'ц','Ч'=>'ч','Ш'=>'ш','Щ'=>'щ',
                'Ъ'=>'ъ','Ы'=>'ы','Ь'=>'ь','Э'=>'э','Ю'=>'ю','Я'=>'я',
            ]));
        }
        $heading = (string) preg_replace('/[\s:：.]+$/u', '', $heading);
        $heading = (string) preg_replace('/\s+/u', ' ', $heading);
        return $heading;
    }
}
