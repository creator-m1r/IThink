<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Deterministic executor of explicit prototype mutation operators.
 *
 * A collapsed prototype may carry contradictory selected values and be marked
 * needs_mutation. This operator iterates caller-supplied ordered operators and
 * tries the first matching one for each conflict: replace a value by a genus
 * neighbour, shift a numeric value into explicit bounds, split opposite values
 * into separate nodes, merge carriers or invert slot values. Unresolved
 * conflicts remain explicitly unhandled.
 */
final class PrototypeMutationOperator
{
    public const FORMAT = 'ithink-proto-mutation/1';

    private const ACTIONS = ['replace_neighbor', 'split', 'merge', 'invert', 'shift'];

    /** @var array<string,list<string>> */
    private array $isa = [];
    /** @var list<array{from:string,to:string}> */
    private array $oppositeOf = [];
    /** @var list<array{a:string,b:string}> */
    private array $disjointPairs = [];
    /** @var array<string,list<string>> */
    private array $siblings = [];
    /** @var array<string,string> */
    private array $genus = [];
    /** @var array<string,list<string>> */
    private array $children = [];
    /** @var array<string,string> */
    private array $slotKinds = [];

    /**
     * @param array<string,mixed> $context explicit world and operator data
     */
    public function __construct(array $context = [])
    {
        $this->isa = $this->validateStringListMap($context['isa'] ?? [], 'isa');
        $this->oppositeOf = $this->validateOppositeOf($context['opposite_of'] ?? []);
        $this->disjointPairs = $this->validateDisjointPairs($context['disjoint_pairs'] ?? []);
        $this->siblings = $this->validateStringListMap($context['siblings'] ?? [], 'siblings');
        $this->genus = $this->validateStringMap($context['genus'] ?? [], 'genus');
        $this->children = $this->validateStringListMap($context['children'] ?? [], 'children');
        $this->slotKinds = $this->validateStringMap($context['slot_kinds'] ?? [], 'slot_kinds');
    }

    /**
     * @param array<string,mixed> $input recipe, slots, operators and optional world data
     * @return array<string,mixed>
     */
    public function mutate(array $input): array
    {
        $recipe = $input['recipe'] ?? null;
        if (!is_array($recipe)) {
            throw new InvalidArgumentException('recipe must be an array.');
        }
        $slots = $input['slots'] ?? [];
        if (!is_array($slots) || !array_is_list($slots)) {
            throw new InvalidArgumentException('slots must be a list.');
        }
        $operators = $this->validateOperators($input['operators'] ?? []);
        $context = $input;
        $this->isa = $this->validateStringListMap($context['isa'] ?? [], 'isa');
        $this->oppositeOf = $this->validateOppositeOf($context['opposite_of'] ?? []);
        $this->disjointPairs = $this->validateDisjointPairs($context['disjoint_pairs'] ?? []);
        $this->siblings = $this->validateStringListMap($context['siblings'] ?? [], 'siblings');
        $this->genus = $this->validateStringMap($context['genus'] ?? [], 'genus');
        $this->children = $this->validateStringListMap($context['children'] ?? [], 'children');
        $this->slotKinds = $this->validateStringMap($context['slot_kinds'] ?? [], 'slot_kinds');

        return $this->resolveRecipe($recipe, $slots, $operators);
    }

    /**
     * @param array<string,mixed> $recipe
     * @param list<array<string,mixed>> $slots
     * @param list<array{id:string,action:string,kind:string,lo:float,hi:float,title:string}> $operators
     * @return array<string,mixed>
     */
    public function resolveRecipe(array $recipe, array $slots, array $operators): array
    {
        $rawValues = $recipe['values'] ?? [];
        if (!is_array($rawValues)) {
            throw new InvalidArgumentException('recipe.values must be a map.');
        }
        $values = [];
        foreach ($rawValues as $key => $value) {
            if (!is_string($key)) {
                throw new InvalidArgumentException('recipe.values keys must be strings.');
            }
            if (!is_scalar($value)) {
                throw new InvalidArgumentException('recipe.values must contain scalars for: ' . $key);
            }
            $values[$key] = (string) $value;
        }
        $conflicts = $recipe['conflicts'] ?? [];
        if (!is_array($conflicts) || !array_is_list($conflicts)) {
            throw new InvalidArgumentException('recipe.conflicts must be a list.');
        }
        $kinds = $this->kindsByKey($slots);
        $ranges = $this->rangesByKey($slots);
        $mutations = [];
        $unhandled = [];

        foreach ($conflicts as $conflictIndex => $conflict) {
            if (!is_array($conflict)) {
                throw new InvalidArgumentException('Conflict at index ' . $conflictIndex . ' must be an array.');
            }
            $a = $conflict['a'] ?? [];
            $b = $conflict['b'] ?? [];
            if (!is_array($a) || !is_array($b)) {
                throw new InvalidArgumentException('Conflict endpoints must be arrays at index ' . $conflictIndex . '.');
            }
            if ($a === [] || $b === []) {
                continue;
            }
            $this->validateEndpoint($a, $conflictIndex, 'a');
            $this->validateEndpoint($b, $conflictIndex, 'b');
            $done = false;
            foreach ($operators as $operator) {
                if (!$this->kindMatches($operator['kind'], $kinds, $a, $b)) {
                    continue;
                }
                $result = $this->applyOperator($operator, $values, $a, $b, $ranges);
                if ($result === null) {
                    continue;
                }
                $values = $result['values'];
                $mutations[] = $result['mutation'] + [
                    'op' => $operator['id'],
                    'action' => $operator['action'],
                    'title' => $operator['title'],
                ];
                $done = true;
                break;
            }
            if (!$done) {
                $unhandled[] = $conflict;
            }
        }

        $out = $recipe;
        $out['values'] = $values;
        $out['conflicts'] = $unhandled;
        $out['needs_mutation'] = $unhandled !== [];

        return [
            'format' => self::FORMAT,
            'applied' => $mutations !== [],
            'resolved' => count($mutations),
            'mutations' => $mutations,
            'unhandled' => $unhandled,
            'recipe' => $out,
            'input_mutated' => false,
            'winner_selected' => false,
            'truth_verified' => false,
        ];
    }

    /**
     * @param array<string,mixed> $operator
     * @param array<string,string> $values
     * @param array<string,mixed> $a
     * @param array<string,mixed> $b
     * @param array<string,string> $ranges
     * @return array{values:array<string,string>,mutation:array<string,mixed>}|null
     */
    private function applyOperator(array $operator, array $values, array $a, array $b, array $ranges): ?array
    {
        return match ($operator['action']) {
            'replace_neighbor' => $this->replaceNeighbor($values, $a, $b, $ranges),
            'split' => $this->splitNode($values, $a, $b),
            'merge' => $this->mergeCarrier($values, $a, $b),
            'invert' => $this->invertMotion($values, $a, $b),
            'shift' => $this->shiftValue($operator, $values, $a, $b),
            default => null,
        };
    }

    /**
     * @param array<string,string> $values
     * @param array<string,mixed> $a
     * @param array<string,mixed> $b
     * @param array<string,string> $ranges
     * @return array{values:array<string,string>,mutation:array<string,mixed>}|null
     */
    private function replaceNeighbor(array $values, array $a, array $b, array $ranges): ?array
    {
        foreach ([[$b, $a], [$a, $b]] as [$from, $to]) {
            $slot = (string) $from['slot'];
            $old = (string) $from['value'];
            $other = (string) $to['value'];
            $range = (string) ($ranges[$slot] ?? '');
            foreach ($this->neighbors($old) as $candidate) {
                if ($candidate === '' || $candidate === $old || $candidate === $other) {
                    continue;
                }
                if ($this->opposed($candidate, $other)) {
                    continue;
                }
                if ($range !== '' && !$this->inRange($candidate, $range)) {
                    continue;
                }
                $newKey = $this->renameValue($slot, $old, $candidate);
                unset($values[$slot]);
                $values[$newKey] = $candidate;
                return [
                    'values' => $values,
                    'mutation' => [
                        'kind' => 'neighbor',
                        'slot' => $slot,
                        'to_slot' => $newKey,
                        'from' => $old,
                        'to' => $candidate,
                        'reason' => 'opposed_to:' . $other,
                    ],
                ];
            }
        }
        return null;
    }

    /**
     * @param array<string,string> $values
     * @return array{values:array<string,string>,mutation:array<string,mixed>}|null
     */
    private function splitNode(array $values, array $a, array $b): ?array
    {
        $sa = (string) $a['slot'];
        $sb = (string) $b['slot'];
        $va = (string) $a['value'];
        $vb = (string) $b['value'];
        if ($sa === $sb || !isset($values[$sa], $values[$sb])) {
            return null;
        }
        $keyA = $sa . '|node:1';
        $keyB = $sb . '|node:2';
        unset($values[$sa], $values[$sb]);
        $values[$keyA] = $va;
        $values[$keyB] = $vb;
        return [
            'values' => $values,
            'mutation' => [
                'kind' => 'split',
                'slot' => $sa,
                'to_slot' => $keyA . '+' . $keyB,
                'from' => $va . '+' . $vb,
                'to' => $va . '+' . $vb,
                'reason' => 'separated_nodes',
            ],
        ];
    }

    /**
     * @param array<string,string> $values
     * @return array{values:array<string,string>,mutation:array<string,mixed>}|null
     */
    private function mergeCarrier(array $values, array $a, array $b): ?array
    {
        $sa = (string) $a['slot'];
        $sb = (string) $b['slot'];
        if ($sa === $sb || !isset($values[$sa], $values[$sb])) {
            return null;
        }
        unset($values[$sb]);
        return [
            'values' => $values,
            'mutation' => [
                'kind' => 'merge',
                'slot' => $sa,
                'to_slot' => $sa,
                'from' => (string) $a['value'] . '+' . (string) $b['value'],
                'to' => (string) $a['value'],
                'reason' => 'single_carrier',
            ],
        ];
    }

    /**
     * @param array<string,string> $values
     * @return array{values:array<string,string>,mutation:array<string,mixed>}|null
     */
    private function invertMotion(array $values, array $a, array $b): ?array
    {
        $sa = (string) $a['slot'];
        $sb = (string) $b['slot'];
        if ($sa === $sb || !isset($values[$sa], $values[$sb])) {
            return null;
        }
        [$values[$sa], $values[$sb]] = [$values[$sb], $values[$sa]];
        return [
            'values' => $values,
            'mutation' => [
                'kind' => 'invert',
                'slot' => $sa,
                'to_slot' => $sb,
                'from' => (string) $a['value'] . '@' . $sa,
                'to' => (string) $b['value'] . '@' . $sa,
                'reason' => 'swapped_roles',
            ],
        ];
    }

    /**
     * @param array<string,mixed> $operator
     * @param array<string,string> $values
     * @param array<string,mixed> $a
     * @param array<string,mixed> $b
     * @return array{values:array<string,string>,mutation:array<string,mixed>}|null
     */
    private function shiftValue(array $operator, array $values, array $a, array $b): ?array
    {
        $lo = (float) $operator['lo'];
        $hi = (float) $operator['hi'];
        if ($hi <= $lo) {
            return null;
        }
        foreach ([[$a], [$b]] as $pair) {
            $slot = (string) $pair[0]['slot'];
            $raw = $values[$slot] ?? (string) $pair[0]['value'];
            $normalized = str_replace(',', '.', $raw);
            if (!is_numeric($normalized)) {
                continue;
            }
            $numeric = (float) $normalized;
            $target = $numeric < $lo ? $lo : ($numeric > $hi ? $hi : ($lo + $hi) / 2.0);
            if (abs($target - $numeric) < 1e-9) {
                return null;
            }
            $values[$slot] = $this->number($target);
            return [
                'values' => $values,
                'mutation' => [
                    'kind' => 'shift',
                    'slot' => $slot,
                    'to_slot' => $slot,
                    'from' => $raw,
                    'to' => $values[$slot],
                    'reason' => 'bounds:' . $this->number($lo) . '..' . $this->number($hi),
                ],
            ];
        }
        return null;
    }

    /** @return list<string> */
    private function neighbors(string $value): array
    {
        $out = [];
        foreach (array_slice($this->siblings[$value] ?? [], 0, 8) as $sibling) {
            $out[] = $sibling;
        }
        $genus = $this->genus[$value] ?? null;
        if ($genus !== null && $genus !== '') {
            $out[] = $genus;
        }
        foreach ($this->children[$value] ?? [] as $child) {
            $out[] = $child;
        }
        return array_values(array_unique($out));
    }

    private function opposed(string $a, string $b): bool
    {
        if ($a === '' || $b === '' || $a === $b) {
            return false;
        }
        foreach ([[$a, $b], [$b, $a]] as [$x, $y]) {
            foreach ($this->oppositeOf as $relation) {
                if ($relation['from'] !== $x) {
                    continue;
                }
                $opposite = $relation['to'];
                if ($opposite === $y || $this->isA($y, $opposite)) {
                    return true;
                }
            }
        }
        foreach ($this->disjointPairs as $pair) {
            if ($this->pairMatches($a, $b, $pair['a'], $pair['b'])
                || $this->pairMatches($a, $b, $pair['b'], $pair['a'])
            ) {
                return true;
            }
        }
        return false;
    }

    private function pairMatches(string $a, string $b, string $left, string $right): bool
    {
        return ($a === $left || $this->isA($a, $left))
            && ($b === $right || $this->isA($b, $right));
    }

    private function isA(string $concept, string $target): bool
    {
        if ($concept === $target) {
            return true;
        }
        $visited = [$concept => true];
        $queue = [$concept];
        $head = 0;
        while ($head < count($queue)) {
            $current = $queue[$head++];
            foreach ($this->isa[$current] ?? [] as $parent) {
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
    }

    private function inRange(string $value, string $rangeIds): bool
    {
        foreach (explode(',', $rangeIds) as $range) {
            $trimmed = trim($range);
            if ($trimmed !== '' && ($value === $trimmed || $this->isA($value, $trimmed))) {
                return true;
            }
        }
        return false;
    }

    private function renameValue(string $key, string $old, string $new): string
    {
        $suffix = ':' . $old;
        if ($old !== '' && str_ends_with($key, $suffix)) {
            return substr($key, 0, -strlen($suffix)) . ':' . $new;
        }
        return $key;
    }

    private function number(float $value): string
    {
        if (abs($value - round($value)) < 1e-9) {
            return (string) (int) round($value);
        }
        return rtrim(rtrim((string) round($value, 3), '0'), '.');
    }

    /**
     * @param list<array<string,mixed>> $slots
     * @return array<string,string>
     */
    private function kindsByKey(array $slots): array
    {
        $out = [];
        foreach ($slots as $slot) {
            if (!is_array($slot)) {
                continue;
            }
            $spec = $slot['spec'] ?? null;
            $key = is_array($spec) ? (string) ($spec['key'] ?? '') : '';
            if ($key === '') {
                continue;
            }
            $kind = (string) ($slot['kind'] ?? 'relation');
            $rel = (string) ($slot['rel'] ?? '');
            $out[$key] = $kind === 'measure' ? 'measure' : ($this->slotKinds[$rel] ?? 'any');
        }
        return $out;
    }

    /**
     * @param list<array<string,mixed>> $slots
     * @return array<string,string>
     */
    private function rangesByKey(array $slots): array
    {
        $out = [];
        foreach ($slots as $slot) {
            if (!is_array($slot)) {
                continue;
            }
            $spec = $slot['spec'] ?? null;
            $key = is_array($spec) ? (string) ($spec['key'] ?? '') : '';
            if ($key !== '') {
                $out[$key] = is_array($spec) ? (string) ($spec['range'] ?? '') : '';
            }
        }
        return $out;
    }

    /**
     * @param array<string,string> $kinds
     * @param array<string,mixed> $a
     * @param array<string,mixed> $b
     */
    private function kindMatches(string $operatorKind, array $kinds, array $a, array $b): bool
    {
        if ($operatorKind === 'any' || $operatorKind === '') {
            return true;
        }
        return $operatorKind === $this->slotKind((string) ($a['slot'] ?? ''), $kinds)
            || $operatorKind === $this->slotKind((string) ($b['slot'] ?? ''), $kinds);
    }

    /** @param array<string,string> $kinds */
    private function slotKind(string $key, array $kinds): string
    {
        if (isset($kinds[$key])) {
            return $kinds[$key];
        }
        if (str_starts_with($key, 'param:')) {
            return 'measure';
        }
        if (preg_match('/^rel:([a-z_]+)/', $key, $matches) === 1) {
            return $this->slotKinds[$matches[1]] ?? 'any';
        }
        return 'any';
    }

    /**
     * @param array<string,mixed> $endpoint
     */
    private function validateEndpoint(array $endpoint, int $conflictIndex, string $side): void
    {
        $slot = $endpoint['slot'] ?? null;
        $value = $endpoint['value'] ?? null;
        if (!is_string($slot) || trim($slot) === '') {
            throw new InvalidArgumentException('Conflict ' . $side . ' endpoint requires non-empty slot at index ' . $conflictIndex . '.');
        }
        if (!is_scalar($value)) {
            throw new InvalidArgumentException('Conflict ' . $side . ' endpoint requires scalar value at index ' . $conflictIndex . '.');
        }
    }

    /**
     * @param mixed $value
     * @return list<array{id:string,action:string,kind:string,lo:float,hi:float,title:string}>
     */
    private function validateOperators(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('operators must be a list.');
        }
        $out = [];
        $seen = [];
        foreach ($value as $index => $operator) {
            if (!is_array($operator)) {
                throw new InvalidArgumentException('Operator at index ' . $index . ' must be an array.');
            }
            $id = $operator['id'] ?? null;
            if (!is_string($id) && !is_int($id)) {
                throw new InvalidArgumentException('Operator id must be a string or integer at index ' . $index . '.');
            }
            $id = (string) $id;
            if (trim($id) === '') {
                throw new InvalidArgumentException('Operator id must be non-empty at index ' . $index . '.');
            }
            if (isset($seen[$id])) {
                throw new InvalidArgumentException('Duplicate operator id: ' . $id);
            }
            $seen[$id] = true;
            $action = $operator['action'] ?? null;
            if (!is_string($action) || !in_array($action, self::ACTIONS, true)) {
                throw new InvalidArgumentException('Operator action must be one of: ' . implode(', ', self::ACTIONS) . ' at index ' . $index . '.');
            }
            $kind = $operator['kind'] ?? 'any';
            if (!is_string($kind)) {
                throw new InvalidArgumentException('Operator kind must be a string at index ' . $index . '.');
            }
            $lo = $operator['lo'] ?? 0.0;
            $hi = $operator['hi'] ?? 0.0;
            if ((!is_int($lo) && !is_float($lo)) || (!is_int($hi) && !is_float($hi))) {
                throw new InvalidArgumentException('Operator lo and hi must be numeric at index ' . $index . '.');
            }
            $title = $operator['title'] ?? '';
            if (!is_string($title)) {
                throw new InvalidArgumentException('Operator title must be a string at index ' . $index . '.');
            }
            $out[] = [
                'id' => $id,
                'action' => $action,
                'kind' => $kind === '' ? 'any' : $kind,
                'lo' => (float) $lo,
                'hi' => (float) $hi,
                'title' => $title,
            ];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,list<string>>
     */
    private function validateStringListMap(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a map of concept to string list.');
        }
        $out = [];
        foreach ($value as $key => $items) {
            if (!is_string($key) || trim($key) === '') {
                throw new InvalidArgumentException($field . ' key must be a non-empty string.');
            }
            if (!is_array($items) || !array_is_list($items)) {
                throw new InvalidArgumentException($field . ' values must be lists for: ' . $key);
            }
            $list = [];
            foreach ($items as $index => $item) {
                if (!is_string($item) || trim($item) === '') {
                    throw new InvalidArgumentException($field . ' item at index ' . $index . ' must be a non-empty string: ' . $key);
                }
                if (!in_array($item, $list, true)) {
                    $list[] = $item;
                }
            }
            $out[$key] = $list;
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
            throw new InvalidArgumentException($field . ' must be a map of string to string.');
        }
        $out = [];
        foreach ($value as $key => $item) {
            if (!is_string($key) || trim($key) === '') {
                throw new InvalidArgumentException($field . ' key must be a non-empty string.');
            }
            if (!is_string($item)) {
                throw new InvalidArgumentException($field . ' value must be a string for: ' . $key);
            }
            $out[$key] = $item;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array{from:string,to:string}>
     */
    private function validateOppositeOf(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('opposite_of must be a list.');
        }
        $out = [];
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('opposite_of item at index ' . $index . ' must be an array.');
            }
            $from = $row['from'] ?? null;
            $to = $row['to'] ?? null;
            if (!is_string($from) || trim($from) === '' || !is_string($to) || trim($to) === '') {
                throw new InvalidArgumentException('opposite_of item at index ' . $index . ' requires non-empty from and to.');
            }
            $out[] = ['from' => $from, 'to' => $to];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array{a:string,b:string}>
     */
    private function validateDisjointPairs(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('disjoint_pairs must be a list.');
        }
        $out = [];
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('disjoint_pairs item at index ' . $index . ' must be an array.');
            }
            $a = $row['a'] ?? null;
            $b = $row['b'] ?? null;
            if (!is_string($a) || trim($a) === '' || !is_string($b) || trim($b) === '') {
                throw new InvalidArgumentException('disjoint_pairs item at index ' . $index . ' requires non-empty a and b.');
            }
            $out[] = ['a' => $a, 'b' => $b];
        }
        return $out;
    }
}
