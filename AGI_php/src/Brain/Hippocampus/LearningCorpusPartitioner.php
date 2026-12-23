<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Hippocampus;

use InvalidArgumentException;

/**
 * Deterministic corpus partitioning for deterministic learning/evaluation splits.
 *
 * The partitioner creates whole-source, chapter or paragraph-chunk units and
 * reserves every Nth unit for holdout evaluation. Holdout text is never included
 * in the learn partition. It performs no parsing, extraction or model training.
 */
final class LearningCorpusPartitioner
{
    /**
     * @param list<array{source_id:string,chapters:list<array<string,mixed>>}> $sources
     * @return array<string,mixed>
     */
    public function partition(array $sources, int $holdoutEvery = 5, int $chunkChars = 100000): array
    {
        if ($holdoutEvery < 2) {
            throw new InvalidArgumentException('holdoutEvery must be at least 2.');
        }
        if ($chunkChars < 1) {
            throw new InvalidArgumentException('chunkChars must be positive.');
        }
        if (!array_is_list($sources)) {
            throw new InvalidArgumentException('sources must be a list.');
        }

        $seenSources = [];
        foreach ($sources as $index => $source) {
            if (!is_array($source) || !is_string($source['source_id'] ?? null) || trim($source['source_id']) === '') {
                throw new InvalidArgumentException('source_id is required at source index ' . $index . '.');
            }
            if (isset($seenSources[$source['source_id']])) {
                throw new InvalidArgumentException('Duplicate source_id: ' . $source['source_id']);
            }
            $seenSources[$source['source_id']] = true;
            if (!is_array($source['chapters'] ?? null) || !array_is_list($source['chapters'])) {
                throw new InvalidArgumentException('chapters must be a list for source ' . $source['source_id']);
            }
        }

        usort($sources, static fn(array $a, array $b): int => strcmp($a['source_id'], $b['source_id']));
        $units = [];

        foreach ($sources as $source) {
            $sourceId = $source['source_id'];
            $chapters = [];
            foreach ($source['chapters'] as $chapterIndex => $chapter) {
                if (!is_array($chapter) || !is_string($chapter['text'] ?? null)) {
                    throw new InvalidArgumentException('Chapter text is required for ' . $sourceId . ' at index ' . $chapterIndex);
                }
                $chapters[] = [
                    'unit_id' => (string) ($chapter['unit_id'] ?? ($sourceId . '#chapter-' . ($chapterIndex + 1))),
                    'title' => (string) ($chapter['title'] ?? ('Chapter ' . ($chapterIndex + 1))),
                    'text' => $chapter['text'],
                ];
            }

            if (count($chapters) >= $holdoutEvery) {
                foreach ($chapters as $chapter) {
                    $units[] = $this->makeUnit($sourceId, $chapter['unit_id'], $chapter['title'], $chapter['text']);
                }
                continue;
            }

            $wholeText = implode("\n\n", array_column($chapters, 'text'));
            if (self::characterLength($wholeText) > $chunkChars) {
                $paragraphs = preg_split('/\n\s*\n|\r?\n(?=\s{2,}|\S)/u', $wholeText) ?: [];
                $targetParts = max($holdoutEvery * 2, 10);
                $perChunk = max(1, (int) ceil(count($paragraphs) / $targetParts));
                foreach (array_chunk($paragraphs, $perChunk) as $chunkIndex => $paragraphChunk) {
                    $units[] = $this->makeUnit(
                        $sourceId,
                        $sourceId . '#chunk-' . ($chunkIndex + 1),
                        'Chunk ' . ($chunkIndex + 1),
                        implode("\n\n", $paragraphChunk)
                    );
                }
                continue;
            }

            if ($chapters !== []) {
                $units[] = $this->makeUnit($sourceId, $sourceId, (string) ($source['title'] ?? $sourceId), $wholeText);
            }
        }

        $learn = [];
        $check = [];
        $manifestUnits = [];
        foreach ($units as $index => $unit) {
            $partition = (($index + 1) % $holdoutEvery) === 0 ? 'check' : 'learn';
            $unit['ordinal'] = $index + 1;
            $unit['partition'] = $partition;
            if ($partition === 'check') {
                $check[] = $unit;
            } else {
                $learn[] = $unit;
            }
            $manifestUnits[] = [
                'source_id' => $unit['source_id'],
                'unit_id' => $unit['unit_id'],
                'content_sha256' => $unit['content_sha256'],
                'partition' => $partition,
                'ordinal' => $index + 1,
            ];
        }

        $manifestJson = json_encode(
            self::normalize($manifestUnits),
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        return [
            'status' => $check === [] ? 'NO_HOLDOUT_UNITS' : 'PARTITIONED',
            'training_eligible' => $check !== [],
            'candidate_confirmation_allowed' => $check !== [],
            'holdout_every' => $holdoutEvery,
            'unit_count' => count($units),
            'learn_count' => count($learn),
            'check_count' => count($check),
            'learn' => $learn,
            'check' => $check,
            'manifest_hash' => hash('sha256', $manifestJson),
        ];
    }

    private function makeUnit(string $sourceId, string $unitId, string $title, string $text): array
    {
        return [
            'source_id' => $sourceId,
            'unit_id' => $unitId,
            'title' => $title,
            'text' => $text,
            'content_sha256' => hash('sha256', $text),
        ];
    }

    private static function characterLength(string $text): int
    {
        return function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);
    }

    private static function normalize(mixed $value): mixed
    {
        if (!is_array($value)) {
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
