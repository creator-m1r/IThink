<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Hippocampus;

use InvalidArgumentException;

/**
 * Admission boundary for candidate packages exported by external source.
 *
 * The source package is untrusted data. This policy validates its envelope and
 * preserves its original epistemic state; it never confirms, executes, or
 * promotes a candidate. Final admission remains an independent IThink decision.
 */
final class CandidateAdmissionPolicy
{
    public const FORMAT = 'unified-candidate-transfer/1';
    public const CANDIDATE_STATUSES = ['candidate', 'unsorted', 'conflict'];

    /**
     * @return array{candidate: array<string,mixed>, source: array<string,mixed>, fingerprint: string}
     */
    public function validate(array $package): array
    {
        if (($package['format'] ?? null) !== self::FORMAT) {
            throw new InvalidArgumentException('Unsupported external candidate transfer format.');
        }
        if (($package['version'] ?? null) !== 1) {
            throw new InvalidArgumentException('Unsupported external candidate transfer version.');
        }
        if (($package['ready'] ?? null) !== false) {
            throw new InvalidArgumentException('external transfer packages must remain review-only.');
        }
        if (($package['reviewable'] ?? null) === false) {
            throw new InvalidArgumentException('Rejected external candidate cannot be imported as a review candidate.');
        }

        $candidate = $package['candidate'] ?? null;
        if (!is_array($candidate)) {
            throw new InvalidArgumentException('Candidate payload is required.');
        }

        foreach (['id', 'book', 'quote', 'scope', 'sortingRule'] as $field) {
            if (!is_string($candidate[$field] ?? null) || trim($candidate[$field]) === '') {
                throw new InvalidArgumentException('Candidate field required: ' . $field);
            }
        }

        $status = $candidate['status'] ?? 'candidate';
        if (!is_string($status) || !in_array($status, self::CANDIDATE_STATUSES, true)) {
            throw new InvalidArgumentException('Candidate status must be candidate, unsorted, or conflict.');
        }

        $source = $candidate['source'] ?? null;
        if (!is_array($source)) {
            throw new InvalidArgumentException('Source provenance object is required.');
        }
        foreach (['url', 'finalUrl', 'title', 'format', 'extractionVersion'] as $field) {
            if (!is_string($source[$field] ?? null) || trim($source[$field]) === '') {
                throw new InvalidArgumentException('Source provenance field required: ' . $field);
            }
        }

        foreach (['position', 'entities', 'relations', 'basisRefs'] as $field) {
            if (!is_array($candidate[$field] ?? null)) {
                throw new InvalidArgumentException('Candidate field must be an array: ' . $field);
            }
        }

        $canonical = [
            'format' => self::FORMAT,
            'version' => 1,
            'candidate' => $candidate,
            'ready' => false,
            'reviewable' => true,
        ];
        $fingerprint = hash('sha256', json_encode(
            self::normalize($canonical),
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION
        ));

        return ['candidate' => $candidate, 'source' => $source, 'fingerprint' => $fingerprint];
    }

    /**
     * A package is always imported as a candidate, regardless of its source-side
     * label. Source status is preserved separately and cannot grant authority.
     */
    public function toMemoryRecord(array $validated): array
    {
        $candidate = $validated['candidate'];
        $source = $validated['source'];
        $fingerprint = $validated['fingerprint'];
        $recordId = 'unified-candidate-' . substr($fingerprint, 0, 40);

        return [
            'record_id' => $recordId,
            'namespace' => 'unified_memory',
            'namespace_description' => 'Source-preserving candidate knowledge in the unified logical memory.',
            'record_type' => 'knowledge_candidate',
            'logical_key' => $fingerprint,
            'title' => substr($candidate['book'] . ': ' . $candidate['quote'], 0, 240),
            'status' => 'candidate',
            'created_by' => 'knowledge_import',
            'change_reason' => 'source_preserving_candidate_import',
            'content' => [
                'origin_repository' => 'external_knowledge_source',
                'origin_component' => 'candidate_knowledge_package',
                'transfer_format' => self::FORMAT,
                'transfer_fingerprint' => $fingerprint,
                'source_candidate_id' => $candidate['id'],
                'source_candidate_status' => $candidate['status'] ?? 'candidate',
                'admission_status' => 'CANDIDATE',
                'execution_status' => 'NOT_EXECUTABLE',
                'source' => $source,
                'book' => $candidate['book'],
                'chapter_page' => $candidate['chapterPage'] ?? null,
                'quote' => $candidate['quote'],
                'position' => $candidate['position'],
                'entities' => $candidate['entities'],
                'relations' => $candidate['relations'],
                'scope' => $candidate['scope'],
                'sorting_rule' => $candidate['sortingRule'],
                'basis_refs' => $candidate['basisRefs'],
                'source_decisions' => $candidate['decisions'] ?? [],
                'source_journal' => $candidate['journal'] ?? [],
                'review_required' => true,
            ],
        ];
    }

    private static function normalize(mixed $value): mixed
    {
        if (!is_array($value)) {
            if (is_object($value) || is_resource($value)) {
                throw new InvalidArgumentException('Transfer package must contain JSON-compatible values only.');
            }
            return $value;
        }
        if (array_is_list($value)) {
            return array_map([self::class, 'normalize'], $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $child) {
            $value[$key] = self::normalize($child);
        }
        return $value;
    }
}
