<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Hippocampus;

use InvalidArgumentException;

/**
 * Deterministic triage of candidate memory records into four shelves:
 * useful, review, junk and conflict.
 *
 * The classifier evaluates only explicit text features and caller-supplied
 * lexical facts. It never deletes, promotes or rewrites memory records.
 */
final class MemoryShelfClassifier
{
    public const FORMAT = 'ithink-memory-shelf-classification/1';
    private const SHELVES = ['useful', 'review', 'junk', 'conflict'];

    /** @var list<string> */
    private array $garbagePatterns;
    private int $reviewKnownRatioThreshold;
    private int $usefulKnownRatioThreshold;
    private int $usefulMinSeen;

    /** @param array<string,mixed> $config */
    public function __construct(array $config = [])
    {
        $this->garbagePatterns = is_array($config['garbage_patterns'] ?? null)
            ? array_values(array_map('strval', $config['garbage_patterns']))
            : ['/(.)\1\1/u', '/ые[ео]\b/u', '/ыо\b/u', '/[ъь][аеёиоуыэюя]{2}/u'];
        foreach ($this->garbagePatterns as $pattern) {
            if (@preg_match($pattern, '') === false) {
                throw new InvalidArgumentException('Invalid garbage pattern: ' . $pattern);
            }
        }
        $this->reviewKnownRatioThreshold = (int) ($config['review_known_ratio_threshold'] ?? 50);
        $this->usefulKnownRatioThreshold = (int) ($config['useful_known_ratio_threshold'] ?? 70);
        $this->usefulMinSeen = (int) ($config['useful_min_seen'] ?? 2);
        if ($this->reviewKnownRatioThreshold < 0 || $this->reviewKnownRatioThreshold > 100
            || $this->usefulKnownRatioThreshold < 0 || $this->usefulKnownRatioThreshold > 100
            || $this->usefulMinSeen < 1) {
            throw new InvalidArgumentException('Invalid memory shelf classifier thresholds.');
        }
    }

    /**
     * @param list<array<string,mixed>> $records
     * @return array<string,mixed>
     */
    public function classify(array $records): array
    {
        if (!array_is_list($records)) {
            throw new InvalidArgumentException('records must be a list.');
        }
        $counts = array_fill_keys(self::SHELVES, 0);
        $results = [];
        foreach ($records as $index => $record) {
            if (!is_array($record)) {
                throw new InvalidArgumentException('Record at index ' . $index . ' must be an array.');
            }
            $recordId = isset($record['record_id']) && is_string($record['record_id']) && trim($record['record_id']) !== ''
                ? $record['record_id']
                : 'record-' . $index;
            $text = $record['text'] ?? null;
            if (!is_string($text)) {
                throw new InvalidArgumentException('Record text is required: ' . $recordId);
            }
            $kind = isset($record['kind']) && is_string($record['kind']) && trim($record['kind']) !== ''
                ? $record['kind']
                : 'unknown';
            $seen = $record['seen'] ?? 0;
            if (!is_int($seen) || $seen < 0) {
                throw new InvalidArgumentException('Record seen must be a non-negative integer: ' . $recordId);
            }
            $knownRatio = $record['known_ratio'] ?? null;
            if ($knownRatio !== null && (!is_int($knownRatio) || $knownRatio < 0 || $knownRatio > 100)) {
                throw new InvalidArgumentException('Record known_ratio must be null or an integer in 0..100: ' . $recordId);
            }
            $features = $this->features(
                $text,
                $kind,
                $seen,
                $knownRatio,
                self::optionalBool($record, 'has_verb', $recordId),
                self::optionalBool($record, 'genus_known', $recordId),
                self::optionalBool($record, 'subject_noun', $recordId)
            );
            [$shelf, $reasons] = $this->decide($kind, $seen, $knownRatio, $features);
            $counts[$shelf]++;
            $results[] = [
                'record_id' => $recordId,
                'shelf' => $shelf,
                'status' => 'SHELF_CANDIDATE_ONLY',
                'reason_codes' => $reasons,
                'features' => $features,
                'original_status' => $record['status'] ?? null,
                'promotion_performed' => false,
                'deletion_performed' => false,
            ];
        }
        return [
            'format' => self::FORMAT,
            'status' => 'CLASSIFIED',
            'record_count' => count($records),
            'counts' => $counts,
            'results' => $results,
            'thresholds' => [
                'review_known_ratio_threshold' => $this->reviewKnownRatioThreshold,
                'useful_known_ratio_threshold' => $this->usefulKnownRatioThreshold,
                'useful_min_seen' => $this->usefulMinSeen,
            ],
            'input_mutated' => false,
            'promotion_performed' => false,
            'note' => 'Triage candidates only; no record is deleted, promoted or silently moved into long-term memory.',
        ];
    }

    /**
     * @return array<string,mixed>
     */
    private function features(
        string $text,
        string $kind,
        int $seen,
        ?int $knownRatio,
        ?bool $hasVerb,
        ?bool $genusKnown,
        ?bool $subjectNoun
    ): array {
        $lower = mb_strtolower($text);
        $words = preg_split('/[^\p{L}]+/u', $lower, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $garbage = false;
        foreach ($this->garbagePatterns as $pattern) {
            if (preg_match($pattern, $lower) === 1) {
                $garbage = true;
                break;
            }
        }
        $cyrillicOnly = preg_match('/[^\p{Cyrillic}\p{N}\s.,;:!?«»"()—–\-%°]/u', $text) !== 1;
        $firstPerson = preg_match('/\b(я|мне|меня|мой|моя|моё|мои|мы|нас|наш)\b/u', $lower) === 1;
        $hasNumber = preg_match('/\d/u', $text) === 1;
        $wordShape = preg_match(
            '/^[а-яё-]+(ющ|ящ|ащ|ущ|ем|им|енн|анн|нн|вш)(ий|ая|ее|ие|их|им|ими|ую|ого|ому|ой|ый|ые|ых|ым|ыми|ое)$|^[а-яё-]+(ен|ан|ён|ят|ит)(а|о|ы)?$/u',
            $lower
        ) === 1;
        return [
            'kind' => $kind,
            'seen' => $seen,
            'words_count' => count($words),
            'known_ratio' => $knownRatio,
            'cyrillic_only' => $cyrillicOnly,
            'garbage' => $garbage,
            'first_person' => $firstPerson,
            'has_number' => $hasNumber,
            'word_shape' => $wordShape,
            'has_verb' => $hasVerb,
            'genus_known' => $genusKnown,
            'subject_noun' => $subjectNoun,
        ];
    }

    /** @return array{0:string,1:list<string>} */
    private function decide(string $kind, int $seen, ?int $knownRatio, array $features): array
    {
        if (!$features['cyrillic_only'] || $features['garbage']) {
            return ['junk', ['FOREIGN_ALPHABET_OR_GARBAGE']];
        }
        if ($kind === 'claim' && ($features['genus_known'] === false || $features['subject_noun'] === false)) {
            return ['conflict', ['CLAIM_CONFLICTS_WITH_KNOWN_STRUCTURE']];
        }
        if ($features['first_person']) {
            return ['review', ['PERSONAL_OR_UNVERIFIED_VOICE']];
        }
        if ($kind === 'claim' && ($features['genus_known'] === null || $features['subject_noun'] === null)) {
            return ['review', ['CLAIM_STRUCTURE_UNKNOWN']];
        }
        if ($knownRatio !== null && $knownRatio < $this->reviewKnownRatioThreshold) {
            return ['review', ['LOW_KNOWN_LEXICAL_RATIO']];
        }
        if ($kind === 'claim' && $features['genus_known'] === true && $features['subject_noun'] === true) {
            return ['useful', ['STRUCTURED_CLAIM_WITH_KNOWN_STRUCTURE']];
        }
        if ($seen >= $this->usefulMinSeen && $knownRatio !== null && $knownRatio >= $this->usefulKnownRatioThreshold) {
            return ['useful', ['REPEATED_WITH_HIGH_KNOWN_RATIO']];
        }
        if ($features['word_shape'] || $features['has_number'] || $features['has_verb'] === true) {
            return ['review', ['PLAUSIBLE_BUT_UNCONFIRMED']];
        }
        return ['review', ['INSUFFICIENT_POSITIVE_EVIDENCE']];
    }

    private static function optionalBool(array $record, string $field, string $recordId): ?bool
    {
        if (!array_key_exists($field, $record) || $record[$field] === null) {
            return null;
        }
        if (!is_bool($record[$field])) {
            throw new InvalidArgumentException('Record ' . $field . ' must be boolean or null: ' . $recordId);
        }
        return $record[$field];
    }
}
