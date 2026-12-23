<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\ParietalLobe;

use InvalidArgumentException;

/**
 * Deterministic alignment of parent-class slots from explicit facts.
 *
 * Fields may be single-valued or set-valued; parts may be grouped by an
 * explicit functional role signature. Every slot is classified as common,
 * complementary, conflicting or incompatible. Incompatibility is derived from
 * explicit opposite-of relations and explicit disjoint pairs only.
 */
final class PrototypeSlotAligner
{
    public const FORMAT = 'ithink-prototype-slot-alignment/1';

    private array $isa = [];
    private array $oppositeOf = [];
    private array $disjointPairs = [];
    private bool $depthBudgetExhausted = false;

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function align(array $input): array
    {
        $parents = $this->validateParents($input['parents'] ?? null);
        $alphas = $this->normalizeAlphas($parents, $input['alphas'] ?? []);
        $this->isa = $this->validateStringListMap($input['isa'] ?? [], 'isa');
        $this->oppositeOf = $this->validateOppositeOf($input['opposite_of'] ?? []);
        $this->disjointPairs = $this->validateDisjointPairs($input['disjoint_pairs'] ?? []);
        $this->depthBudgetExhausted = false;

        $parentCount = count($parents);
        $fields = [];
        foreach ($parents as $parent) {
            $parentId = $parent['id'];
            foreach ($parent['facts'] as $fact) {
                $field = $fact['field'];
                if (!isset($fields[$field])) {
                    $fields[$field] = [
                        'kind' => $fact['kind'],
                        'rel' => $fact['rel'],
                        'set_valued' => $fact['set_valued'],
                        'func_role' => $fact['func_role'],
                        'by_parent' => [],
                    ];
                }
                $fields[$field]['by_parent'][$parentId][] = $fact;
            }
        }

        $slots = [];
        $slotKeys = [];
        foreach ($fields as $field => $meta) {
            foreach ($this->buildSlots((string) $field, $meta, $alphas, $parentCount) as $slot) {
                $key = $slot['spec']['key'];
                if (isset($slotKeys[$key])) {
                    throw new InvalidArgumentException('Slot key collision: ' . $key);
                }
                $slotKeys[$key] = true;
                $slots[] = $slot;
            }
        }
        $this->markConflicts($slots);

        $stats = ['common' => 0, 'complementary' => 0, 'conflicting' => 0, 'incompatible' => 0];
        foreach ($slots as $slot) {
            $stats[$slot['category']]++;
        }
        usort($slots, static fn (array $a, array $b): int => strcmp($a['spec']['key'], $b['spec']['key']));

        $distances = [];
        $distance = null;
        $commonAncestor = null;
        for ($i = 0; $i < $parentCount; $i++) {
            for ($j = $i + 1; $j < $parentCount; $j++) {
                $a = $parents[$i]['id'];
                $b = $parents[$j]['id'];
                $d = $this->distance($a, $b);
                $distances[$a . '|' . $b] = $d;
                if ($i === 0 && $j === 1) {
                    $distance = $d;
                    $commonAncestor = $this->commonAncestor($a, $b);
                }
            }
        }

        return [
            'format' => self::FORMAT,
            'parents' => array_map(static fn (array $p): string => $p['id'], $parents),
            'alphas' => $alphas,
            'distance' => $distance,
            'common_ancestor' => $commonAncestor,
            'distances' => $distances,
            'slots' => $slots,
            'stats' => $stats,
            'depth_budget_exhausted' => $this->depthBudgetExhausted,
            'truth_verified' => false,
            'identity_merge_performed' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param list<array<string,mixed>> $parents
     * @return array<string,float>
     */
    private function normalizeAlphas(array $parents, mixed $raw): array
    {
        if (!is_array($raw)) {
            throw new InvalidArgumentException('alphas must be a map of parent id to number.');
        }
        $known = [];
        foreach ($parents as $parent) {
            $known[$parent['id']] = true;
        }
        foreach ($raw as $id => $value) {
            if (!is_string($id) || !isset($known[$id])) {
                throw new InvalidArgumentException('Alpha refers to an undeclared parent: ' . (string) $id);
            }
            if (!is_int($value) && !is_float($value)) {
                throw new InvalidArgumentException('Alpha must be numeric for parent: ' . $id);
            }
        }
        $out = [];
        $sum = 0.0;
        foreach ($parents as $parent) {
            $weight = max(0.0, (float) ($raw[$parent['id']] ?? 0.0));
            $out[$parent['id']] = $weight;
            $sum += $weight;
        }
        if ($parents === []) {
            return [];
        }
        if ($sum <= 0.0) {
            $equal = 1.0 / count($parents);
            foreach ($out as $id => $_) {
                $out[$id] = $equal;
            }
            return $out;
        }
        foreach ($out as $id => $weight) {
            $out[$id] = $weight / $sum;
        }
        return $out;
    }

    /**
     * @param array<string,mixed> $meta
     * @param array<string,float> $alphas
     * @return list<array<string,mixed>>
     */
    private function buildSlots(string $field, array $meta, array $alphas, int $parentCount): array
    {
        $byParent = $meta['by_parent'];
        $present = array_keys($byParent);
        $slots = [];

        if ($meta['func_role'] === true || $meta['set_valued'] === true) {
            $groups = [];
            foreach ($byParent as $parentId => $facts) {
                foreach ($facts as $fact) {
                    $key = $meta['func_role'] === true ? (string) ($fact['role'] ?? '') : (string) $fact['value'];
                    $groups[$key][$parentId][] = $fact;
                }
            }
            foreach ($groups as $valueKey => $groupByParent) {
                $here = array_keys($groupByParent);
                $category = count($here) >= $parentCount ? 'common' : 'complementary';
                $key = $meta['func_role'] === true
                    ? 'rel:' . $meta['rel'] . ':role:' . (string) $valueKey
                    : 'rel:' . $meta['rel'] . ':' . (string) $valueKey;
                $slots[] = $this->makeSlot(
                    $key,
                    $field,
                    $meta,
                    $groupByParent,
                    $here,
                    $category,
                    $alphas,
                    $meta['func_role'] === true ? (string) $valueKey : null
                );
            }
            return $slots;
        }

        $distinct = [];
        foreach ($byParent as $facts) {
            $distinct[(string) $facts[0]['value']] = true;
        }
        $category = count($present) < $parentCount
            ? 'complementary'
            : (count($distinct) > 1 ? 'conflicting' : 'common');
        $key = $meta['kind'] === 'measure' ? $field : 'rel:' . $meta['rel'];
        $slots[] = $this->makeSlot($key, $field, $meta, $byParent, $present, $category, $alphas, null);
        return $slots;
    }

    /**
     * @param array<string,mixed> $meta
     * @param array<string,list<array<string,mixed>>> $byParent
     * @param list<string> $present
     * @param array<string,float> $alphas
     * @return array<string,mixed>
     */
    private function makeSlot(
        string $key,
        string $field,
        array $meta,
        array $byParent,
        array $present,
        string $category,
        array $alphas,
        ?string $funcRole
    ): array {
        $candidates = [];
        $range = '';
        $unit = '';
        foreach ($byParent as $parentId => $facts) {
            foreach ($facts as $fact) {
                if ($range === '' && $fact['range'] !== '') {
                    $range = $fact['range'];
                }
                if ($unit === '' && $fact['unit'] !== '') {
                    $unit = $fact['unit'];
                }
                $candidates[] = [
                    'value' => (string) $fact['value'],
                    'origin_parent' => (string) $parentId,
                    'share_weight' => (float) ($alphas[$parentId] ?? 0.0),
                    'proof' => array_values($fact['proof']),
                    'meta' => [
                        'role' => $fact['role'],
                        'qty' => $fact['qty'],
                        'status' => $fact['status'],
                        'free' => false,
                    ],
                ];
            }
        }
        if ($category === 'complementary') {
            $missing = [];
            foreach (array_keys($alphas) as $parentId) {
                if (!in_array($parentId, $present, true)) {
                    $missing[] = (string) $parentId;
                }
            }
            $weight = 0.0;
            foreach ($missing as $parentId) {
                $weight += (float) ($alphas[$parentId] ?? 0.0);
            }
            $candidates[] = [
                'value' => 'none',
                'origin_parent' => '',
                'share_weight' => $weight,
                'proof' => ['free:none'],
                'meta' => ['free' => true, 'missing' => $missing],
            ];
        }

        return [
            'field' => $field,
            'rel' => $meta['rel'],
            'kind' => $meta['kind'],
            'category' => $category,
            'func_role' => $funcRole,
            'present' => $present,
            'candidates' => $candidates,
            'conflicts' => [],
            'spec' => [
                'key' => $key,
                'kind' => $meta['kind'] === 'measure' ? 'measure' : 'relation',
                'range' => $range,
                'unit' => $unit,
                'required' => $category === 'common' || $category === 'conflicting',
                'single_value' => $meta['set_valued'] === false || $meta['kind'] === 'measure',
            ],
        ];
    }

    /**
     * @param list<array<string,mixed>> $slots
     */
    private function markConflicts(array &$slots): void
    {
        $byField = [];
        foreach ($slots as $index => $slot) {
            $byField[$slot['field']][] = $index;
        }
        foreach ($byField as $indices) {
            $candidates = [];
            foreach ($indices as $index) {
                foreach ($slots[$index]['candidates'] as $candidate) {
                    if (($candidate['meta']['free'] ?? false) === true) {
                        continue;
                    }
                    $candidates[] = [
                        'slot' => $index,
                        'value' => (string) $candidate['value'],
                        'parent' => (string) $candidate['origin_parent'],
                        'proof' => array_values($candidate['proof']),
                    ];
                }
            }
            $count = count($candidates);
            for ($a = 0; $a < $count; $a++) {
                for ($b = $a + 1; $b < $count; $b++) {
                    if ($candidates[$a]['parent'] === $candidates[$b]['parent']) {
                        continue;
                    }
                    if ($candidates[$a]['value'] === $candidates[$b]['value']) {
                        continue;
                    }
                    $proof = $this->oppose($candidates[$a]['value'], $candidates[$b]['value']);
                    if ($proof === null) {
                        continue;
                    }
                    $conflict = [
                        'a' => $candidates[$a]['value'],
                        'b' => $candidates[$b]['value'],
                        'parents' => [$candidates[$a]['parent'], $candidates[$b]['parent']],
                        'proof' => $proof,
                    ];
                    $slots[$candidates[$a]['slot']]['conflicts'][] = $conflict;
                    if ($candidates[$b]['slot'] !== $candidates[$a]['slot']) {
                        $slots[$candidates[$b]['slot']]['conflicts'][] = $conflict;
                    }
                }
            }
        }
        foreach ($slots as $index => $slot) {
            if ($slot['conflicts'] !== []) {
                $slots[$index]['category'] = 'incompatible';
            }
        }
    }

    /**
     * @return list<string>|null proof references when opposed; null when compatible or unproven
     */
    private function oppose(string $a, string $b): ?array
    {
        foreach ([[$a, $b], [$b, $a]] as [$x, $y]) {
            foreach ($this->oppositeOf as $relation) {
                if ($relation['from'] !== $x) {
                    continue;
                }
                $opposite = $relation['to'];
                if ($opposite === $y || $this->isA($y, $opposite)) {
                    return $relation['proof'];
                }
            }
        }
        foreach ($this->disjointPairs as $pair) {
            if ($this->pairMatches($a, $b, $pair['a'], $pair['b'])
                || $this->pairMatches($a, $b, $pair['b'], $pair['a'])
            ) {
                return $pair['proof'];
            }
        }
        return null;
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

    /** @return array<string,int> */
    private function ancestorDepths(string $concept): array
    {
        $depth = [$concept => 0];
        $queue = [$concept];
        $head = 0;
        $budget = 4096;
        while ($head < count($queue) && $budget-- > 0) {
            $current = $queue[$head++];
            foreach ($this->isa[$current] ?? [] as $parent) {
                $candidate = $depth[$current] + 1;
                if (!isset($depth[$parent]) || $depth[$parent] > $candidate) {
                    $depth[$parent] = $candidate;
                    $queue[] = $parent;
                }
            }
        }
        if ($head < count($queue)) {
            $this->depthBudgetExhausted = true;
        }
        return $depth;
    }

    private function commonAncestor(string $a, string $b): ?string
    {
        $depthA = $this->ancestorDepths($a);
        $depthB = $this->ancestorDepths($b);
        $best = null;
        $bestDepth = null;
        foreach ($depthA as $ancestor => $distanceA) {
            if (!isset($depthB[$ancestor])) {
                continue;
            }
            $distance = max($distanceA, $depthB[$ancestor]);
            if ($best === null || $distance < $bestDepth || ($distance === $bestDepth && (string) $ancestor < $best)) {
                $best = (string) $ancestor;
                $bestDepth = $distance;
            }
        }
        return $best;
    }

    private function distance(string $a, string $b): ?int
    {
        $ancestor = $this->commonAncestor($a, $b);
        if ($ancestor === null) {
            return null;
        }
        return $this->ancestorDepths($a)[$ancestor] + $this->ancestorDepths($b)[$ancestor];
    }

    /**
     * @param mixed $value
     * @return list<array{id:string,facts:list<array<string,mixed>>}>
     */
    private function validateParents(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value) || $value === []) {
            throw new InvalidArgumentException('parents must be a non-empty list.');
        }
        $out = [];
        $seen = [];
        foreach ($value as $index => $parent) {
            if (!is_array($parent)) {
                throw new InvalidArgumentException('Parent at index ' . $index . ' must be an array.');
            }
            $id = $parent['id'] ?? null;
            if (!is_string($id) || trim($id) === '') {
                throw new InvalidArgumentException('Parent at index ' . $index . ' requires non-empty id.');
            }
            if (isset($seen[$id])) {
                throw new InvalidArgumentException('Duplicate parent id: ' . $id);
            }
            $seen[$id] = true;
            $facts = $parent['facts'] ?? [];
            if (!is_array($facts) || !array_is_list($facts)) {
                throw new InvalidArgumentException('Parent facts must be a list: ' . $id);
            }
            $normalized = [];
            foreach ($facts as $factIndex => $fact) {
                $normalized[] = $this->validateFact($fact, $id, $factIndex);
            }
            $out[] = ['id' => $id, 'facts' => $normalized];
        }
        return $out;
    }

    /**
     * @return array<string,mixed>
     */
    private function validateFact(mixed $fact, string $parentId, int $index): array
    {
        if (!is_array($fact)) {
            throw new InvalidArgumentException('Fact at index ' . $index . ' must be an array for parent: ' . $parentId);
        }
        $field = $fact['field'] ?? null;
        if (!is_string($field) || trim($field) === '') {
            throw new InvalidArgumentException('Fact at index ' . $index . ' requires non-empty field for parent: ' . $parentId);
        }
        $rel = $fact['rel'] ?? $field;
        if (!is_string($rel) || trim($rel) === '') {
            throw new InvalidArgumentException('Fact rel must be a non-empty string for parent: ' . $parentId);
        }
        $kind = $fact['kind'] ?? 'relation';
        if (!in_array($kind, ['relation', 'measure'], true)) {
            throw new InvalidArgumentException('Fact kind must be relation or measure for parent: ' . $parentId);
        }
        $value = $fact['value'] ?? null;
        if (!is_string($value) && !is_int($value) && !is_float($value) && !is_bool($value)) {
            throw new InvalidArgumentException('Fact value must be scalar for parent: ' . $parentId);
        }
        $role = $fact['role'] ?? null;
        if ($role !== null && !is_string($role)) {
            throw new InvalidArgumentException('Fact role must be a string or null for parent: ' . $parentId);
        }
        $unit = $fact['unit'] ?? '';
        $range = $fact['range'] ?? '';
        $status = $fact['status'] ?? 'known';
        if (!is_string($unit) || !is_string($range) || !is_string($status)) {
            throw new InvalidArgumentException('Fact unit, range and status must be strings for parent: ' . $parentId);
        }
        $qty = $fact['qty'] ?? null;
        if ($qty !== null && !is_int($qty) && !is_float($qty) && !is_string($qty)) {
            throw new InvalidArgumentException('Fact qty must be scalar or null for parent: ' . $parentId);
        }
        $proof = $fact['proof'] ?? [];
        if (!is_array($proof) || !array_is_list($proof)) {
            throw new InvalidArgumentException('Fact proof must be a list for parent: ' . $parentId);
        }
        $proofList = [];
        foreach ($proof as $proofIndex => $item) {
            if (!is_string($item) || trim($item) === '') {
                throw new InvalidArgumentException('Fact proof item at index ' . $proofIndex . ' must be a non-empty string for parent: ' . $parentId);
            }
            $proofList[] = $item;
        }
        $setValued = $fact['set_valued'] ?? false;
        $funcRole = $fact['func_role'] ?? false;
        if (!is_bool($setValued) || !is_bool($funcRole)) {
            throw new InvalidArgumentException('Fact set_valued and func_role must be booleans for parent: ' . $parentId);
        }
        return [
            'field' => $field,
            'rel' => $rel,
            'kind' => $kind,
            'value' => (string) $value,
            'role' => $role,
            'unit' => $unit,
            'range' => $range,
            'qty' => $qty,
            'status' => $status,
            'proof' => $proofList,
            'set_valued' => $setValued,
            'func_role' => $funcRole,
        ];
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
     * @return list<array{from:string,to:string,proof:list<string>}>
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
            $proof = $this->validateProof($row['proof'] ?? [], 'opposite_of', $index);
            $out[] = ['from' => $from, 'to' => $to, 'proof' => $proof];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array{a:string,b:string,proof:list<string>}>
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
            $proof = $this->validateProof($row['proof'] ?? [], 'disjoint_pairs', $index);
            $out[] = ['a' => $a, 'b' => $b, 'proof' => $proof];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<string>
     */
    private function validateProof(mixed $value, string $field, int $index): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' proof must be a list at index ' . $index . '.');
        }
        $out = [];
        foreach ($value as $item) {
            if (!is_string($item) || trim($item) === '') {
                throw new InvalidArgumentException($field . ' proof items must be non-empty strings at index ' . $index . '.');
            }
            $out[] = $item;
        }
        return $out;
    }
}
