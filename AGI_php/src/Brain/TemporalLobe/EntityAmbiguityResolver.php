<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\TemporalLobe;

use InvalidArgumentException;

/**
 * Resolve mentions of snapshot entities to explicit meanings.
 *
 * Meanings are found entities, never guesses: two or more matches return an
 * ambiguity question with alternatives, and no match returns status unknown.
 * The resolver never chooses a sense on its own; selection belongs to a human
 * or to the next dialogue turn.
 */
final class EntityAmbiguityResolver
{
    public const FORMAT = 'ithink-entity-ambiguity/1';
    private const MAX_TEXT = 500;

    /** @var array<string,mixed> */
    private array $snapshot;

    /**
     * @param array<string,mixed> $snapshot
     */
    public function __construct(array $snapshot = [])
    {
        $this->snapshot = $snapshot;
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $allowed = ['text', 'snapshot'];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown ambiguity field: ' . $key . '.');
            }
        }
        if (isset($input['snapshot'])) {
            if (!is_array($input['snapshot'])) {
                throw new InvalidArgumentException('snapshot must be an array.');
            }
            $this->snapshot = $input['snapshot'];
        }
        return $this->run(['text' => $input['text'] ?? null]);
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function run(array $input): array
    {
        foreach (array_keys($input) as $key) {
            if ($key !== 'text') {
                throw new InvalidArgumentException('Unknown ambiguity field: ' . $key . '.');
            }
        }
        $text = is_string($input['text'] ?? null) ? trim($input['text']) : '';
        if ($text === '' || mb_strlen($text) > self::MAX_TEXT) {
            throw new InvalidArgumentException('text: must be a non-empty string up to ' . self::MAX_TEXT . ' chars.');
        }

        $candidates = $this->mentions($text);
        $meanings = [];
        $labels = $this->kindLabels();
        foreach ($candidates as $index => $candidate) {
            $kind = (string) ($candidate['kind'] ?? '');
            $label = $candidate['title'] . ($kind !== '' ? ' (' . ($labels[$kind] ?? $kind) . ')' : '');
            $meanings[] = [
                'id' => 'm' . ($index + 1),
                'label' => $label,
                'entity' => $candidate['id'],
                'evidence' => ['entity:' . $candidate['id']],
            ];
        }

        if ($meanings === []) {
            return [
                'format' => self::FORMAT,
                'text' => $text,
                'status' => 'unknown',
                'meanings' => [],
                'selected' => null,
                'question' => 'Не знаю такого понятия: «' . $text . '». Уточните, что имеется в виду.',
            ];
        }
        if (count($meanings) === 1) {
            return [
                'format' => self::FORMAT,
                'text' => $text,
                'status' => 'resolved',
                'meanings' => $meanings,
                'selected' => $meanings[0]['id'],
                'question' => null,
            ];
        }
        return [
            'format' => self::FORMAT,
            'text' => $text,
            'status' => 'ambiguous',
            'meanings' => $meanings,
            'selected' => null,
            'question' => 'Вы имеете в виду ' . implode(' или ', array_map(static fn ($m) => '«' . $m['label'] . '»', $meanings)) . '?',
        ];
    }

    /**
     * @return list<array{id: string, title: string, kind: string}>
     */
    public function mentions(string $text): array
    {
        $words = $this->words($text);
        if ($words === []) {
            return [];
        }
        $out = [];
        $tables = $this->snapshot['tables'] ?? null;
        $entities = is_array($tables) && is_array($tables['entity'] ?? null) ? $tables['entity'] : [];
        foreach ($entities as $entity) {
            if (!is_array($entity)) {
                continue;
            }
            $id = is_string($entity['id'] ?? null) ? $entity['id'] : '';
            $title = is_string($entity['title_ru'] ?? null) ? trim($entity['title_ru']) : '';
            if ($id === '' || $title === '') {
                continue;
            }
            $titleWords = $this->words($title);
            if ($titleWords === []) {
                continue;
            }
            $matched = true;
            $score = 0;
            foreach ($titleWords as $word) {
                $found = false;
                foreach ($words as $input) {
                    if ($this->wordMatches($input, $word)) {
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $matched = false;
                    break;
                }
                $score += mb_strlen($word);
            }
            if (!$matched) {
                continue;
            }
            if ($this->normalize($text) === $this->normalize($title)) {
                $score += 1000;
            }
            $out[] = [
                'id' => $id,
                'title' => $title,
                'kind' => (string) ($entity['kind'] ?? ''),
                'score' => $score,
                'mentions' => count($titleWords),
            ];
        }
        usort($out, static function ($a, $b) {
            return ($b['score'] <=> $a['score'])
                ?: ($b['mentions'] <=> $a['mentions'])
                ?: strcmp($a['id'], $b['id']);
        });
        return array_map(
            static fn ($item) => ['id' => $item['id'], 'title' => $item['title'], 'kind' => $item['kind']],
            $out
        );
    }

    /**
     * @return list<string>
     */
    private function words(string $text): array
    {
        $clean = preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower($text)) ?? '';
        $parts = preg_split('/\s+/u', trim($clean), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        return array_values(array_filter($parts, static fn ($word) => $word !== ''));
    }

    private function wordMatches(string $input, string $titleWord): bool
    {
        if ($input === $titleWord) {
            return true;
        }
        $min = min(mb_strlen($input), mb_strlen($titleWord));
        if ($min < 4) {
            return false;
        }
        $common = 0;
        for ($i = 0; $i < $min; $i++) {
            if (mb_substr($input, $i, 1) !== mb_substr($titleWord, $i, 1)) {
                break;
            }
            $common++;
        }
        return $common >= 4 && $common / $min >= 0.75;
    }

    private function normalize(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', mb_strtolower($text)) ?? '');
    }

    /**
     * @return array<string,string>
     */
    private function kindLabels(): array
    {
        return [
            'country' => 'страна', 'continent' => 'континент', 'city' => 'город', 'place' => 'место',
            'river' => 'река', 'mountain' => 'гора', 'ocean' => 'океан', 'scientist' => 'учёный',
            'person' => 'человек', 'artist' => 'художник', 'writer' => 'писатель', 'composer' => 'композитор',
            'organ' => 'орган', 'system' => 'система', 'organism' => 'организм', 'work' => 'произведение',
            'book' => 'книга', 'movement' => 'направление', 'discovery' => 'открытие', 'animal' => 'животное',
            'plant' => 'растение',
        ];
    }
}
