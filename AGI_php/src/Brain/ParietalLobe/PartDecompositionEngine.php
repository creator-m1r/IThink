<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\ParietalLobe;

use InvalidArgumentException;

/**
 * Deterministic bounded decomposition of a concept into parts, composition
 * and materials until indivisible leaves are reached.
 *
 * The engine consumes explicit relation rows, explicit inheritance edges and
 * explicit leaf kinds. It never queries a database, never invents a relation
 * and never claims that a decomposition proves identity or essence.
 */
final class PartDecompositionEngine
{
    public const FORMAT = 'ithink-part-decomposition/1';

    private const RELATIONS = ['has_part', 'made_from', 'made_of'];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function decompose(array $input): array
    {
        $topic = $input['topic'] ?? null;
        if (!is_string($topic) || trim($topic) === '') {
            throw new InvalidArgumentException('topic must be a non-empty string.');
        }
        $maxSteps = $input['max_steps'] ?? 64;
        if (!is_int($maxSteps) || $maxSteps < 1 || $maxSteps > 100000) {
            throw new InvalidArgumentException('max_steps must be an integer in 1..100000.');
        }

        $relations = $this->validateRelations($input['relations'] ?? []);
        $leafKinds = $this->validateStringList($input['leaf_kinds'] ?? [], 'leaf_kinds');
        $isa = $this->validateIsa($input['isa'] ?? []);

        $rowsByConcept = [];
        foreach ($relations as $row) {
            $rowsByConcept[$row['concept']][] = $row;
        }

        $isA = function (string $concept, string $target) use ($isa): bool {
            if ($concept === $target) {
                return true;
            }
            $visited = [$concept => true];
            $queue = [$concept];
            $head = 0;
            while ($head < count($queue)) {
                $current = $queue[$head++];
                foreach ($isa[$current] ?? [] as $parent) {
                    if ($parent === $target) {
                        return true;
                    }
                    if (!isset($visited[$parent])) {
                        $visited[$parent] = true;
                        $queue[] = $parent;
                    }
                }
            }
            return false;
        };

        $leafGenera = [];
        foreach ($leafKinds as $kind) {
            foreach ($isa[$kind] ?? [] as $genus) {
                if (!in_array($genus, $leafGenera, true)) {
                    $leafGenera[] = $genus;
                }
            }
        }
        $toLeaf = static function (string $concept) use ($leafGenera, $isA): bool {
            foreach ($leafGenera as $genus) {
                if ($isA($concept, $genus)) {
                    return true;
                }
            }
            return false;
        };

        $down = static function (string $concept, ?string $contextMaterial) use ($rowsByConcept): array {
            $rows = $rowsByConcept[$concept] ?? [];
            $byRel = [];
            $ownByRel = [];
            foreach ($rows as $row) {
                $byRel[$row['rel']][] = $row;
                if ($row['own'] === true) {
                    $ownByRel[$row['rel']][] = $row;
                }
            }
            $items = static fn (array $group): array => array_map(static fn (array $r): string => $r['object'], $group);
            $qtyMap = static function (array $group): array {
                $map = [];
                foreach ($group as $row) {
                    $map[$row['object']] = $row['qty'];
                }
                return $map;
            };

            $ownPart = $ownByRel['has_part'] ?? [];
            if ($ownPart !== []) {
                return ['has_part', $items($ownPart), $qtyMap($ownPart)];
            }
            $ownFrom = $ownByRel['made_from'] ?? [];
            if ($ownFrom !== []) {
                return ['made_from', $items($ownFrom), []];
            }
            $ownMaterial = $ownByRel['made_of'] ?? [];
            if ($ownMaterial !== []) {
                return ['made_of', [$ownMaterial[0]['object']], []];
            }
            if ($contextMaterial !== null && $contextMaterial !== $concept) {
                return ['made_of', [$contextMaterial], []];
            }
            $allPart = $byRel['has_part'] ?? [];
            if ($allPart !== []) {
                return ['has_part', $items($allPart), $qtyMap($allPart)];
            }
            $allFrom = $byRel['made_from'] ?? [];
            if ($allFrom !== []) {
                return ['made_from', $items($allFrom), []];
            }
            $allMaterial = $byRel['made_of'] ?? [];
            if ($allMaterial !== []) {
                return ['made_of_any', [$allMaterial[0]['object']], []];
            }
            return ['', [], []];
        };

        $steps = [];
        $leaves = [];
        $seen = [$topic => true];
        $queue = [[$topic, null]];
        $queueHead = 0;
        $near = [];
        $nearHead = 0;
        $cut = false;

        while ($queueHead < count($queue) || $nearHead < count($near)) {
            if ($nearHead < count($near)) {
                [$current, $context] = $near[$nearHead++];
            } else {
                [$current, $context] = $queue[$queueHead++];
            }
            [$relation, $childItems, $qty] = $down($current, $context);
            if ($childItems === []) {
                if ($current !== $topic) {
                    $leaves[] = $current;
                }
                continue;
            }
            if (count($steps) >= $maxSteps) {
                $cut = true;
                break;
            }
            $steps[] = [
                'whole' => $current,
                'rel' => $relation,
                'items' => $childItems,
                'qty' => $qty,
            ];
            if ($relation === 'made_of_any') {
                continue;
            }
            $ownMaterial = null;
            foreach ($rowsByConcept[$current] ?? [] as $row) {
                if ($row['rel'] === 'made_of' && $row['own'] === true) {
                    $ownMaterial = $row['object'];
                    break;
                }
            }
            $mine = $ownMaterial ?? $context;
            foreach ($childItems as $child) {
                if (isset($seen[$child])) {
                    continue;
                }
                $seen[$child] = true;
                $childContext = $relation === 'has_part' ? $mine : null;
                if ($toLeaf($child)) {
                    $near[] = [$child, $childContext];
                } else {
                    $queue[] = [$child, $childContext];
                }
            }
        }

        $uniqueLeaves = array_values(array_unique($leaves));
        $indivisible = [];
        $unknown = [];
        foreach ($uniqueLeaves as $leaf) {
            $isIndivisible = false;
            foreach ($leafKinds as $kind) {
                if ($isA($leaf, $kind)) {
                    $isIndivisible = true;
                    break;
                }
            }
            if ($isIndivisible) {
                $indivisible[] = $leaf;
            } else {
                $unknown[] = $leaf;
            }
        }

        return [
            'format' => self::FORMAT,
            'status' => $cut ? 'BOUNDED_PARTIAL' : 'DECOMPOSITION_CANDIDATE_ONLY',
            'topic' => $topic,
            'max_steps' => $maxSteps,
            'steps' => $steps,
            'step_count' => count($steps),
            'leaves' => $uniqueLeaves,
            'indivisible' => $indivisible,
            'unknown' => $unknown,
            'cut' => $cut,
            'leaf_kinds' => $leafKinds,
            'leaf_genera' => $leafGenera,
            'relations_are_explicit' => true,
            'world_lookup_performed' => false,
            'identity_merge_performed' => false,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param mixed $value
     * @return list<array{concept:string,rel:string,object:string,qty:mixed,own:bool}>
     */
    private function validateRelations(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('relations must be a list.');
        }
        $out = [];
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Relation at index ' . $index . ' must be an array.');
            }
            $concept = $row['concept'] ?? null;
            $rel = $row['rel'] ?? null;
            $object = $row['object'] ?? null;
            if (!is_string($concept) || trim($concept) === '') {
                throw new InvalidArgumentException('Relation at index ' . $index . ' requires non-empty concept.');
            }
            if (!is_string($rel) || !in_array($rel, self::RELATIONS, true)) {
                throw new InvalidArgumentException('Relation at index ' . $index . ' has unsupported rel.');
            }
            if (!is_string($object) || trim($object) === '') {
                throw new InvalidArgumentException('Relation at index ' . $index . ' requires non-empty object.');
            }
            $own = $row['own'] ?? true;
            if (!is_bool($own)) {
                throw new InvalidArgumentException('Relation own flag must be boolean at index ' . $index . '.');
            }
            $qty = $row['qty'] ?? null;
            if ($qty !== null && !is_int($qty) && !is_float($qty) && !is_string($qty)) {
                throw new InvalidArgumentException('Relation qty must be scalar or null at index ' . $index . '.');
            }
            $out[] = ['concept' => $concept, 'rel' => $rel, 'object' => $object, 'qty' => $qty, 'own' => $own];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<string>
     */
    private function validateStringList(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        $out = [];
        foreach ($value as $index => $item) {
            if (!is_string($item) || trim($item) === '') {
                throw new InvalidArgumentException($field . ' item at index ' . $index . ' must be a non-empty string.');
            }
            if (!in_array($item, $out, true)) {
                $out[] = $item;
            }
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,list<string>>
     */
    private function validateIsa(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('isa must be a map of concept to parent list.');
        }
        $out = [];
        foreach ($value as $concept => $parents) {
            if (!is_string($concept) || trim($concept) === '') {
                throw new InvalidArgumentException('isa concept must be a non-empty string.');
            }
            if (!is_array($parents) || !array_is_list($parents)) {
                throw new InvalidArgumentException('isa parents must be a list for: ' . $concept);
            }
            $list = [];
            foreach ($parents as $index => $parent) {
                if (!is_string($parent) || trim($parent) === '') {
                    throw new InvalidArgumentException('isa parent at index ' . $index . ' must be a non-empty string: ' . $concept);
                }
                if (!in_array($parent, $list, true)) {
                    $list[] = $parent;
                }
            }
            $out[$concept] = $list;
        }
        return $out;
    }
}
