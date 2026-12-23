<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\ParietalLobe;

use InvalidArgumentException;

/**
 * Deterministic, bounded graph-ring traversal for bounded relation graphs.
 *
 * The caller supplies a relation snapshot and a versioned relation-order map.
 * Traversal is bidirectional, but out() remains directional. This component
 * does not infer relation symmetry or create new knowledge.
 */
final class KnowledgeGraphRingTraversal
{
    /** @var array<string,list<array{relation:string,to:string,order:int,back:bool}>> */
    private array $adjacency = [];

    /** @param list<array{from:string,to:string,relation:string,order?:int}> $edges
     *  @param array<string,int> $relationOrder
     */
    public function __construct(array $edges, private array $relationOrder, private int $defaultBudget = 300)
    {
        if ($defaultBudget < 1) {
            throw new InvalidArgumentException('defaultBudget must be positive.');
        }
        foreach ($relationOrder as $relation => $order) {
            if (!is_string($relation) || trim($relation) === '' || !is_int($order)) {
                throw new InvalidArgumentException('relationOrder must map non-empty relation keys to integer order.');
            }
        }
        foreach ($edges as $index => $edge) {
            if (!is_array($edge)) {
                throw new InvalidArgumentException('Graph edge must be an array at index ' . $index);
            }
            foreach (['from', 'to', 'relation'] as $field) {
                if (!is_string($edge[$field] ?? null) || trim($edge[$field]) === '') {
                    throw new InvalidArgumentException('Graph edge field required: ' . $field);
                }
            }
            $relation = $edge['relation'];
            if (!array_key_exists($relation, $relationOrder)) {
                continue;
            }
            $order = $edge['order'] ?? $index;
            if (!is_int($order)) {
                throw new InvalidArgumentException('Graph edge order must be an integer.');
            }
            $this->adjacency[$edge['from']][] = [
                'relation' => $relation, 'to' => $edge['to'], 'order' => $order, 'back' => false,
            ];
            $this->adjacency[$edge['to']][] = [
                'relation' => $relation, 'to' => $edge['from'], 'order' => $order, 'back' => true,
            ];
        }
    }

    /**
     * @param list<string> $seeds
     * @return array<string,array{ring:int,relation:?string,from:?string,back:bool}>
     */
    public function around(array $seeds, int $maxRing = 2, ?int $budget = null): array
    {
        if ($maxRing < 0) {
            throw new InvalidArgumentException('maxRing cannot be negative.');
        }
        $budget ??= $this->defaultBudget;
        if ($budget < 1) {
            throw new InvalidArgumentException('budget must be positive.');
        }

        $out = [];
        $frontier = [];
        foreach ($seeds as $seed) {
            if (!is_string($seed) || trim($seed) === '') {
                throw new InvalidArgumentException('Every seed must be non-empty text.');
            }
            if (!isset($out[$seed])) {
                $out[$seed] = ['ring' => 0, 'relation' => null, 'from' => null, 'back' => false];
                $frontier[] = $seed;
            }
        }

        for ($ring = 1; $ring <= $maxRing && $frontier !== []; $ring++) {
            $next = [];
            foreach ($frontier as $node) {
                $edges = $this->adjacency[$node] ?? [];
                usort($edges, fn(array $a, array $b): int => [
                    $this->relationOrder[$a['relation']], $a['back'], $a['order'], $a['to'],
                ] <=> [
                    $this->relationOrder[$b['relation']], $b['back'], $b['order'], $b['to'],
                ]);
                foreach ($edges as $edge) {
                    if (isset($out[$edge['to']])) {
                        continue;
                    }
                    if (count($out) >= $budget) {
                        break 3;
                    }
                    $out[$edge['to']] = [
                        'ring' => $ring,
                        'relation' => $edge['relation'],
                        'from' => $node,
                        'back' => $edge['back'],
                    ];
                    $next[] = $edge['to'];
                }
            }
            $frontier = $next;
        }
        return $out;
    }

    /** @return list<string> */
    public function out(string $node, string $relation): array
    {
        $result = [];
        foreach ($this->adjacency[$node] ?? [] as $edge) {
            if (!$edge['back'] && $edge['relation'] === $relation) {
                $result[] = $edge['to'];
            }
        }
        return $result;
    }

    /** @return array{0:string,1:list<string>}|null */
    public function nearest(string $from, callable $predicate, int $maxRing = 2, ?int $budget = null): ?array
    {
        $rings = $this->around([$from], $maxRing, $budget);
        $best = null;
        foreach ($rings as $node => $info) {
            if ($info['ring'] > 0 && $predicate($node)
                && ($best === null || $info['ring'] < $rings[$best]['ring'])) {
                $best = $node;
            }
        }
        if ($best === null) {
            return null;
        }
        $path = [$best];
        for ($node = $best; $rings[$node]['from'] !== null; $node = $rings[$node]['from']) {
            array_unshift($path, $rings[$node]['from']);
        }
        return [$best, $path];
    }

    /**
     * Find a nearby node sharing outgoing targets under the selected relation types.
     * Returns a candidate and the shared targets; it does not assert semantic equivalence.
     *
     * @param list<string> $relations
     * @param list<string> $skip
     * @return array{0:string,1:list<string>}|null
     */
    public function analogy(string $node, array $relations, array $skip = [], int $maxRing = 2): ?array
    {
        $mine = [];
        foreach ($relations as $relation) {
            foreach ($this->out($node, $relation) as $target) {
                $mine[$relation . '|' . $target] = $target;
            }
        }
        if ($mine === []) {
            return null;
        }

        $best = null;
        $bestShared = [];
        foreach ($this->around([$node], $maxRing) as $candidate => $info) {
            if ($info['ring'] === 0 || in_array($candidate, $skip, true)) {
                continue;
            }
            $shared = [];
            foreach ($relations as $relation) {
                foreach ($this->out($candidate, $relation) as $target) {
                    if (isset($mine[$relation . '|' . $target]) && $target !== $node) {
                        $shared[$target] = $target;
                    }
                }
            }
            if (count($shared) > count($bestShared)) {
                $best = $candidate;
                $bestShared = $shared;
            }
        }
        return $best === null ? null : [$best, array_values($bestShared)];
    }
}
