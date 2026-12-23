<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Ranks candidate question kinds into a hypothesis hint using explicit
 * evidence sets per topic and basis.
 *
 * Basis priority is asked > experience > sibling > typical > relation >
 * analogy; equal basis compares exact fractions, then explicit kind order.
 * Only the top five candidates are kept, may receive explicit prepared
 * answers, and the result is always a hypothesis or unknown, never verified
 * knowledge.
 */
final class QuestionHintRanker
{
    public const FORMAT = 'ithink-intuition/1';

    private const ALLOWED_KEYS = [
        'branch', 'text', 'topics', 'subject', 'asked', 'evidence', 'labels',
        'kind_order', 'hints', 'prepared',
    ];
    private const BASES = ['experience', 'sibling', 'typical', 'relation', 'analogy'];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function rank(array $input): array
    {
        foreach (array_keys($input) as $key) {
            if (!in_array($key, self::ALLOWED_KEYS, true)) {
                throw new InvalidArgumentException('Unknown intuition field: ' . $key . '.');
            }
        }
        $text = $input['text'] ?? '';
        if (!is_string($text)) {
            throw new InvalidArgumentException('text must be a string.');
        }
        $labels = $this->validateStringMap($input['labels'] ?? [], 'labels');
        $kindOrder = $this->validateIntMap($input['kind_order'] ?? [], 'kind_order');
        $hints = $this->validateStringMap($input['hints'] ?? [], 'hints');
        $preparedMap = $input['prepared'] ?? [];
        if (!is_array($preparedMap)) {
            throw new InvalidArgumentException('prepared must be a map.');
        }
        $topicsInput = $this->validateTopics($input['topics'] ?? []);
        $subject = $input['subject'] ?? null;
        if ($subject !== null && !is_string($subject)) {
            throw new InvalidArgumentException('subject must be a string or null.');
        }
        $evidence = $this->validateEvidence($input['evidence'] ?? []);
        $asked = null;
        if (array_key_exists('asked', $input) && $input['asked'] !== null) {
            if (!is_array($input['asked'])) {
                throw new InvalidArgumentException('asked must be an array or null.');
            }
            $askedKind = $input['asked']['kind'] ?? null;
            if (!is_string($askedKind) || trim($askedKind) === '') {
                throw new InvalidArgumentException('asked.kind must be a non-empty string.');
            }
            $address = $input['asked']['address'] ?? 'asked';
            if (!is_string($address) || trim($address) === '') {
                throw new InvalidArgumentException('asked.address must be a non-empty string.');
            }
            $asked = ['kind' => $askedKind, 'address' => $address];
        }

        $output = [
            'format' => self::FORMAT,
            'status' => 'unknown',
            'input' => $text,
            'topics' => [],
            'subject' => null,
            'likely' => [],
            'hint' => $hints['none'] ?? '',
            'branch' => null,
            'truth_verified' => false,
            'fact_promotion' => false,
            'input_mutated' => false,
        ];

        $branch = $input['branch'] ?? null;
        if (!is_array($branch) || !is_string($branch['kind'] ?? null) || !is_string($branch['value'] ?? null)) {
            return $output;
        }
        $output['branch'] = $branch['kind'] . ':' . $branch['value'];
        if ($branch['kind'] === 'out' || $branch['value'] !== 'guess') {
            return $output;
        }

        $output['topics'] = $topicsInput;
        $output['subject'] = $subject;
        if ($topicsInput === []) {
            return $output;
        }

        $candidates = [];
        $add = static function (string $kind, string $basis, array $score, array $evidence, ?string $topicId) use (&$candidates, $labels): void {
            if (!isset($labels[$kind])) {
                return;
            }
            $candidate = [
                'kind' => $kind,
                'label' => $labels[$kind],
                'basis' => $basis,
                'score' => $score,
                'evidence' => array_values(array_unique($evidence)),
                'topic' => $topicId,
                'status' => 'hypothesis',
                'prepared' => null,
            ];
            if (!isset($candidates[$kind])) {
                $candidates[$kind] = $candidate;
                return;
            }
            $old = $candidates[$kind];
            $better = self::basisRank($basis) < self::basisRank((string) $old['basis'])
                || (self::basisRank($basis) === self::basisRank((string) $old['basis']) && self::fractionMore($score, (array) $old['score']));
            if ($better) {
                $candidates[$kind] = $candidate;
            }
        };

        if ($asked !== null) {
            $add($asked['kind'], 'asked', [1, 1], [$asked['address']], $topicsInput[0]['id']);
        }
        foreach ($topicsInput as $topic) {
            $id = $topic['id'];
            $topicEvidence = $evidence[$id] ?? [];
            $experience = $topicEvidence['experience'] ?? [];
            foreach ($experience as $kind => $entry) {
                $add($kind, 'experience', $entry['score'], $entry['evidence'], $id);
            }
            if ($experience === []) {
                foreach ($topicEvidence['sibling'] ?? [] as $kind => $entry) {
                    $add($kind, 'sibling', $entry['score'], $entry['evidence'], $id);
                }
            }
            foreach ($topicEvidence['typical'] ?? [] as $kind => $entry) {
                $add($kind, 'typical', $entry['score'], $entry['evidence'], $id);
            }
            $relation = $topicEvidence['relation'] ?? [];
            foreach ($relation as $kind => $entry) {
                $add($kind, 'relation', $entry['score'], $entry['evidence'], $id);
            }
            if ($experience === [] && $relation === []) {
                foreach ($topicEvidence['analogy'] ?? [] as $kind => $entry) {
                    $add($kind, 'analogy', $entry['score'], $entry['evidence'], $id);
                }
            }
        }
        if ($candidates === []) {
            return $output;
        }

        $ordered = array_values($candidates);
        usort($ordered, static function (array $a, array $b) use ($kindOrder): int {
            $rank = self::basisRank((string) $a['basis']) <=> self::basisRank((string) $b['basis']);
            if ($rank !== 0) {
                return $rank;
            }
            if (self::fractionMore((array) $a['score'], (array) $b['score'])) {
                return -1;
            }
            if (self::fractionMore((array) $b['score'], (array) $a['score'])) {
                return 1;
            }
            return ($kindOrder[(string) $a['kind']] ?? 999) <=> ($kindOrder[(string) $b['kind']] ?? 999);
        });
        $top = array_slice($ordered, 0, 5);
        $topicNames = [];
        foreach ($topicsInput as $topic) {
            $topicNames[$topic['id']] = $topic['name'];
        }
        foreach ($top as $index => $candidate) {
            $topicId = $candidate['topic'] ?? $topicsInput[0]['id'];
            $key = $topicId . '|' . $candidate['kind'];
            $prepared = $preparedMap[$key] ?? null;
            if ($prepared !== null && !is_array($prepared)) {
                throw new InvalidArgumentException('prepared entries must be arrays or null for: ' . $key);
            }
            $top[$index]['prepared'] = $prepared;
        }
        $topCandidate = $top[0];
        $topTopicId = $topCandidate['topic'] ?? $topicsInput[0]['id'];
        $display = $subject ?? ($topicNames[$topTopicId] ?? '');
        if ($display === '') {
            $display = (string) $topTopicId;
        }
        $template = $hints['guess'] ?? '';
        $output['status'] = 'hypothesis';
        $output['likely'] = $top;
        $output['hint'] = strtr($template, [
            '{label}' => (string) $topCandidate['label'],
            '{topic}' => $display,
        ]);
        return $output;
    }

    private static function basisRank(string $basis): int
    {
        return ['asked' => 0, 'experience' => 1, 'sibling' => 2, 'typical' => 3, 'relation' => 4, 'analogy' => 5][$basis] ?? 9;
    }

    /**
     * @param array{0:int,1:int} $a
     * @param array{0:int,1:int} $b
     */
    private static function fractionMore(array $a, array $b): bool
    {
        return ((int) ($a[0] ?? 0)) * ((int) ($b[1] ?? 1)) > ((int) ($b[0] ?? 0)) * ((int) ($a[1] ?? 1));
    }

    /**
     * @param mixed $value
     * @return list<array{id:string,name:string}>
     */
    private function validateTopics(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('topics must be a list.');
        }
        $out = [];
        foreach (array_slice($value, 0, 3) as $index => $topic) {
            if (!is_array($topic)) {
                throw new InvalidArgumentException('Topic at index ' . $index . ' must be an array.');
            }
            $id = $topic['id'] ?? null;
            if (!is_string($id) || trim($id) === '') {
                throw new InvalidArgumentException('Topic at index ' . $index . ' requires non-empty id.');
            }
            $name = $topic['name'] ?? ($topic['head'] ?? '');
            if (!is_string($name)) {
                throw new InvalidArgumentException('Topic name must be a string at index ' . $index . '.');
            }
            $out[] = ['id' => $id, 'name' => $name];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,array<string,array<string,array{score:array{0:int,1:int},evidence:list<string>}>>>
     */
    private function validateEvidence(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('evidence must be a map of topic id to basis sets.');
        }
        $out = [];
        foreach ($value as $topicId => $bases) {
            if (!is_string($topicId) || trim($topicId) === '' || !is_array($bases)) {
                throw new InvalidArgumentException('evidence must map non-empty topic ids to arrays.');
            }
            $normalizedBases = [];
            foreach ($bases as $basis => $sets) {
                if (!is_string($basis) || !in_array($basis, self::BASES, true)) {
                    throw new InvalidArgumentException('Unknown evidence basis for topic ' . $topicId . ': ' . (string) $basis);
                }
                if (!is_array($sets)) {
                    throw new InvalidArgumentException('Evidence basis sets must be a map for topic ' . $topicId . '.');
                }
                $normalizedSets = [];
                foreach ($sets as $kind => $entry) {
                    if (!is_string($kind) || trim($kind) === '' || !is_array($entry)) {
                        throw new InvalidArgumentException('Evidence kind entries must be arrays for topic ' . $topicId . '.');
                    }
                    $score = $entry['score'] ?? null;
                    if (!is_array($score) || count($score) !== 2 || !array_is_list($score) || !is_int($score[0] ?? null) || !is_int($score[1] ?? null) || $score[1] <= 0 || $score[0] < 0) {
                        throw new InvalidArgumentException('Evidence score must be [non-negative int, positive int] for ' . $topicId . '/' . $kind . '.');
                    }
                    $evidenceList = $entry['evidence'] ?? [];
                    if (!is_array($evidenceList) || !array_is_list($evidenceList)) {
                        throw new InvalidArgumentException('Evidence list must be a list for ' . $topicId . '/' . $kind . '.');
                    }
                    $items = [];
                    foreach ($evidenceList as $item) {
                        if (!is_string($item) || trim($item) === '') {
                            throw new InvalidArgumentException('Evidence items must be non-empty strings for ' . $topicId . '/' . $kind . '.');
                        }
                        $items[] = $item;
                    }
                    $normalizedSets[$kind] = ['score' => [$score[0], $score[1]], 'evidence' => $items];
                }
                $normalizedBases[$basis] = $normalizedSets;
            }
            $out[$topicId] = $normalizedBases;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,string>
     */
    private function validateStringMap(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a map of strings.');
        }
        $out = [];
        foreach ($value as $key => $item) {
            if (!is_string($key) || $key === '' || !is_string($item)) {
                throw new InvalidArgumentException($field . ' must map non-empty strings to strings.');
            }
            $out[$key] = $item;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,int>
     */
    private function validateIntMap(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a map of integers.');
        }
        $out = [];
        foreach ($value as $key => $item) {
            if (!is_string($key) || $key === '' || !is_int($item)) {
                throw new InvalidArgumentException($field . ' must map non-empty strings to integers.');
            }
            $out[$key] = $item;
        }
        return $out;
    }
}
