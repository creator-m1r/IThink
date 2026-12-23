<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\ParietalLobe;

use InvalidArgumentException;

/**
 * Bounded deterministic structural analogy between two nodes of an explicit
 * snapshot graph.
 *
 * Mapping starts at source -> target and walks equal-named relations with
 * stable sorted neighbour matching. Matched edges are structural evidence only;
 * a missing target edge whose neighbour is already mapped becomes a hypothesis
 * transfer with explicit basis. Bounds: max nodes, max transfers and a wall
 * clock budget. The result is never promoted to fact.
 */
final class StructuralAnalogyEngine
{
    public const FORMAT = 'ithink-structural-analogy/1';
    public const MAX_NODES = 100;
    public const MAX_TRANSFERS = 20;
    public const MAX_MILLIS = 2000;

    /**
     * @param array<string,mixed> $input
     * @param callable|null $clock returns float seconds
     * @return array<string,mixed>
     */
    public function analyze(array $input, ?callable $clock = null): array
    {
        foreach (array_keys($input) as $key) {
            if (!in_array($key, ['source', 'target', 'limit', 'snapshot'], true)) {
                throw new InvalidArgumentException('Unknown analogy field: ' . $key . '.');
            }
        }
        $source = $this->validateId($input['source'] ?? null, 'source');
        $target = $this->validateId($input['target'] ?? null, 'target');
        if ($source === $target) {
            throw new InvalidArgumentException('source and target must differ.');
        }
        $limit = $input['limit'] ?? self::MAX_NODES;
        if (!is_int($limit) || $limit < 1 || $limit > self::MAX_NODES) {
            throw new InvalidArgumentException('limit must be an integer in 1..' . self::MAX_NODES . '.');
        }
        $snapshot = $input['snapshot'] ?? [];
        if (!is_array($snapshot)) {
            throw new InvalidArgumentException('snapshot must be an array.');
        }
        $entities = $this->entities($snapshot);
        if (!isset($entities[$source]) || !isset($entities[$target])) {
            throw new InvalidArgumentException('Source or target entity is not present in the snapshot.');
        }
        $edges = $this->edges($snapshot);
        $clock = $clock ?? static fn (): float => microtime(true);
        $start = (float) $clock();

        $mapping = [[$source, $target]];
        $known = [$source => $target];
        $used = [$target => true];
        $matched = [];
        $budgetExceeded = false;
        for ($i = 0; $i < count($mapping); $i++) {
            if (((float) $clock() - $start) > self::MAX_MILLIS / 1000) {
                $budgetExceeded = true;
                break;
            }
            [$left, $right] = $mapping[$i];
            $leftEdges = $edges[$left] ?? [];
            $rightEdges = $edges[$right] ?? [];
            $relations = array_keys($leftEdges);
            sort($relations, SORT_STRING);
            foreach ($relations as $relation) {
                if (!isset($rightEdges[$relation])) {
                    continue;
                }
                $leftNeighbors = $leftEdges[$relation];
                $rightNeighbors = $rightEdges[$relation];
                sort($leftNeighbors, SORT_STRING);
                sort($rightNeighbors, SORT_STRING);
                foreach ($leftNeighbors as $index => $leftNeighbor) {
                    $rightNeighbor = $rightNeighbors[$index] ?? null;
                    if ($rightNeighbor === null) {
                        break;
                    }
                    $matched[] = [
                        'source_edge' => $this->edgeId($left, $relation, $leftNeighbor),
                        'target_edge' => $this->edgeId($right, $relation, $rightNeighbor),
                    ];
                    if (!isset($known[$leftNeighbor]) && !isset($used[$rightNeighbor]) && count($mapping) < $limit) {
                        $known[$leftNeighbor] = $rightNeighbor;
                        $used[$rightNeighbor] = true;
                        $mapping[] = [$leftNeighbor, $rightNeighbor];
                    }
                }
            }
        }

        $transfers = [];
        foreach ($edges[$source] ?? [] as $relation => $neighbors) {
            if (isset($edges[$target][$relation])) {
                continue;
            }
            foreach ($neighbors as $neighbor) {
                if (!isset($known[$neighbor]) || count($transfers) >= self::MAX_TRANSFERS) {
                    continue;
                }
                $transfers[] = [
                    'id' => 't' . (count($transfers) + 1),
                    'proposition' => [
                        'subject' => $target,
                        'predicate' => $relation,
                        'object' => $known[$neighbor],
                    ],
                    'based_on' => [$this->edgeId($source, $relation, $neighbor), 'mapping:' . $source . ':' . $target],
                    'status' => 'hypothesis',
                ];
            }
        }

        $question = null;
        $questionKind = null;
        if ($matched === []) {
            $questionKind = 'no_common_links';
            $question = 'No common links found between "' . $this->title($entities, $source) . '" and "' . $this->title($entities, $target) . '". Which features should be considered primary?';
        } elseif ($transfers !== []) {
            $questionKind = 'verify_transfers';
            $propositions = array_map(
                static fn (array $t): string => $t['proposition']['predicate'] . ' -> ' . $t['proposition']['object'],
                $transfers
            );
            $question = 'Transfers are hypotheses only. Verify: ' . implode('; ', $propositions) . '?';
        }

        $elapsedMs = (int) round(((float) $clock() - $start) * 1000);
        return [
            'format' => self::FORMAT,
            'status' => 'ANALOGY_HYPOTHESIS_ONLY',
            'snapshot' => is_string($snapshot['version'] ?? null) ? $snapshot['version'] : null,
            'source' => $source,
            'target' => $target,
            'mapping' => array_map(static fn (array $pair): array => ['source' => $pair[0], 'target' => $pair[1]], $mapping),
            'matched' => $matched,
            'transfers' => $transfers,
            'question' => $question,
            'question_kind' => $questionKind,
            'limits' => ['nodes' => $limit, 'transfers' => self::MAX_TRANSFERS],
            'used' => ['nodes' => count($mapping), 'edges' => count($matched), 'elapsed_ms' => $elapsedMs],
            'time_budget_exceeded' => $budgetExceeded,
            'truth_verified' => false,
            'fact_promotion' => false,
            'input_mutated' => false,
        ];
    }

    private function validateId(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '' || mb_strlen(trim($value)) > 60) {
            throw new InvalidArgumentException($field . ' must be a non-empty identifier up to 60 characters.');
        }
        return trim($value);
    }

    /**
     * @param array<string,mixed> $snapshot
     * @return array<string,array<string,mixed>>
     */
    private function entities(array $snapshot): array
    {
        $raw = $snapshot['entities'] ?? null;
        if ($raw === null && isset($snapshot['tables']) && is_array($snapshot['tables'])) {
            $raw = $snapshot['tables']['entity'] ?? [];
        }
        if (!is_array($raw)) {
            throw new InvalidArgumentException('snapshot.entities must be a list.');
        }
        $out = [];
        foreach ($raw as $item) {
            if (is_array($item) && is_string($item['id'] ?? null) && trim($item['id']) !== '') {
                $out[$item['id']] = $item;
            }
        }
        return $out;
    }

    /**
     * @param array<string,mixed> $snapshot
     * @return array<string,array<string,list<string>>>
     */
    private function edges(array $snapshot): array
    {
        $raw = $snapshot['links'] ?? null;
        if ($raw === null && isset($snapshot['tables']) && is_array($snapshot['tables'])) {
            $raw = $snapshot['tables']['link'] ?? [];
        }
        if (!is_array($raw)) {
            throw new InvalidArgumentException('snapshot.links must be a list.');
        }
        $out = [];
        foreach ($raw as $link) {
            if (!is_array($link)) {
                continue;
            }
            $from = $link['from_id'] ?? $link['from'] ?? null;
            $to = $link['to_id'] ?? $link['to'] ?? null;
            $rel = $link['rel'] ?? null;
            if (!is_string($from) || $from === '' || !is_string($to) || $to === '' || !is_string($rel) || $rel === '') {
                continue;
            }
            $out[$from][$rel][] = $to;
        }
        return $out;
    }

    private function edgeId(string $from, string $rel, string $to): string
    {
        return $from . ':' . $rel . ':' . $to;
    }

    /** @param array<string,array<string,mixed>> $entities */
    private function title(array $entities, string $id): string
    {
        $title = $entities[$id]['title'] ?? $entities[$id]['label'] ?? $entities[$id]['head'] ?? null;
        return is_string($title) && trim($title) !== '' ? $title : $id;
    }
}
