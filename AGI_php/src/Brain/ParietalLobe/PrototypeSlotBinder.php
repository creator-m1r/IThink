<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\ParietalLobe;

use InvalidArgumentException;

/**
 * Deterministic binding of free and conflicting prototype slots from explicit
 * candidate pools.
 *
 * Complementary and conflicting slots may receive additional candidates that
 * come from caller-supplied pools, filtered by situation forbids, requirements,
 * pins, opposition and optional functional role, then scored and capped by an
 * explicit limit. The returned alignment can be passed directly to the
 * superposition collapse engine.
 */
final class PrototypeSlotBinder
{
    /** @var array<string,list<string>> */
    private array $isa = [];
    /** @var list<array{0:string,1:string}> */
    private array $oppositions = [];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function bind(array $input): array
    {
        $alignment = $input['alignment'] ?? null;
        if (!is_array($alignment)) {
            throw new InvalidArgumentException('alignment must be an array.');
        }
        if (($alignment['format'] ?? null) !== PrototypeSlotAligner::FORMAT) {
            throw new InvalidArgumentException('alignment format must be ' . PrototypeSlotAligner::FORMAT . '.');
        }
        $slots = $alignment['slots'] ?? null;
        if (!is_array($slots) || !array_is_list($slots)) {
            throw new InvalidArgumentException('alignment.slots must be a list.');
        }
        $situation = $this->validateSituation($input['situation'] ?? []);
        $pools = $this->validatePools($input['candidate_pools'] ?? []);
        $this->isa = $this->validateIsa($input['isa'] ?? []);
        $this->oppositions = $this->validateOppositions($input['oppositions'] ?? []);
        $limit = $input['limit'] ?? 4;
        if (!is_int($limit) || $limit < 0 || $limit > 1000) {
            throw new InvalidArgumentException('limit must be an integer in 0..1000.');
        }

        $forbid = array_merge($situation['forbid'], $situation['environment']['forbid']);
        $require = array_merge($situation['require'], $situation['environment']['require']);
        $pins = $situation['pins'];

        $boundSlots = [];
        $bindings = [];
        foreach ($slots as $slotIndex => $slot) {
            if (!is_array($slot)) {
                throw new InvalidArgumentException('Slot at index ' . $slotIndex . ' must be an array.');
            }
            $spec = $slot['spec'] ?? null;
            if (!is_array($spec)) {
                throw new InvalidArgumentException('Slot at index ' . $slotIndex . ' requires spec.');
            }
            $key = $spec['key'] ?? null;
            if (!is_string($key) || trim($key) === '') {
                throw new InvalidArgumentException('Slot spec key must be non-empty at index ' . $slotIndex . '.');
            }
            $candidates = $slot['candidates'] ?? null;
            if (!is_array($candidates) || !array_is_list($candidates)) {
                throw new InvalidArgumentException('Slot candidates must be a list: ' . $key);
            }
            foreach ($candidates as $candidateIndex => $candidate) {
                if (!is_array($candidate) || !array_key_exists('value', $candidate) || !is_scalar($candidate['value'])) {
                    throw new InvalidArgumentException('Candidate at index ' . $candidateIndex . ' requires scalar value for slot: ' . $key);
                }
            }

            $category = (string) ($slot['category'] ?? '');
            if (!in_array($category, ['complementary', 'conflicting'], true)) {
                $boundSlots[] = $slot;
                continue;
            }

            $present = [];
            $hasFree = false;
            $freeWeight = 0.0;
            foreach ($candidates as $candidate) {
                $meta = is_array($candidate['meta'] ?? null) ? $candidate['meta'] : [];
                if (($meta['free'] ?? false) === true) {
                    $hasFree = true;
                    $freeWeight = (float) ($candidate['share_weight'] ?? 0.0);
                    continue;
                }
                $present[(string) $candidate['value']] = true;
            }
            $funcRole = (string) ($slot['func_role'] ?? '');
            $candidatesToAdd = [];
            foreach ($pools[$key] ?? [] as $poolCandidate) {
                $value = $poolCandidate['value'];
                if ($value === '' || isset($present[$value])) {
                    continue;
                }
                if ($this->forbidden($value, $forbid)) {
                    continue;
                }
                if ($funcRole !== '' && ($poolCandidate['role'] ?? ('id:' . $value)) !== $funcRole) {
                    continue;
                }
                if ($this->opposedToAny($value, $require) || $this->opposedToAny($value, $pins)) {
                    continue;
                }
                $poolCandidate['score'] = $this->score($value, $poolCandidate, $require, $pins);
                $candidatesToAdd[] = $poolCandidate;
            }
            usort($candidatesToAdd, static fn (array $a, array $b): int => $b['score'] <=> $a['score'] ?: strcmp($a['value'], $b['value']));
            $candidatesToAdd = array_slice($candidatesToAdd, 0, max(0, $limit));
            if ($candidatesToAdd === []) {
                $boundSlots[] = $slot;
                continue;
            }
            $weight = $freeWeight > 0.0 ? $freeWeight : $this->minShare($slot);
            $added = [];
            foreach ($candidatesToAdd as $candidate) {
                $slot['candidates'][] = [
                    'value' => $candidate['value'],
                    'origin_parent' => 'bound',
                    'share_weight' => $weight,
                    'proof' => array_values($candidate['proof']),
                    'meta' => [
                        'bound' => true,
                        'free' => false,
                        'status' => $candidate['status'],
                        'unit' => $candidate['unit'],
                        'score' => $candidate['score'],
                    ],
                ];
                $added[] = $candidate['value'];
            }
            if ($hasFree) {
                $slot['candidates'] = array_values(array_filter(
                    $slot['candidates'],
                    static fn (array $candidate): bool => (($candidate['meta']['free'] ?? false) !== true)
                ));
            }
            $bindings[$key] = count($added);
            $boundSlots[] = $slot;
        }

        $alignment['slots'] = $boundSlots;
        $alignment['bindings'] = $bindings;
        return $alignment;
    }

    /**
     * @param array<string,mixed> $slot
     */
    private function minShare(array $slot): float
    {
        $minimum = null;
        foreach ((array) ($slot['candidates'] ?? []) as $candidate) {
            $meta = is_array($candidate['meta'] ?? null) ? $candidate['meta'] : [];
            if (($meta['free'] ?? false) === true) {
                continue;
            }
            $weight = (float) ($candidate['share_weight'] ?? 0.0);
            if ($minimum === null || $weight < $minimum) {
                $minimum = $weight;
            }
        }
        return $minimum ?? 0.0;
    }

    /**
     * @param array<string,mixed> $poolCandidate
     * @param list<string> $require
     * @param list<string> $pins
     */
    private function score(string $value, array $poolCandidate, array $require, array $pins): float
    {
        $score = 1.0 + min(3, (int) $poolCandidate['use']);
        if ($this->matchesAny($value, $require)) {
            $score += 4.0;
        }
        foreach ($pins as $pin) {
            if ($this->matches($value, $pin)) {
                $score += 4.0;
            }
        }
        return $score;
    }

    /** @param list<string> $forbid */
    private function forbidden(string $value, array $forbid): bool
    {
        foreach ($forbid as $item) {
            if ($item !== '' && ($value === $item || $this->isA($value, $item))) {
                return true;
            }
        }
        return false;
    }

    /** @param list<string> $values */
    private function opposedToAny(string $value, array $values): bool
    {
        foreach ($values as $item) {
            if ($item !== '' && $item !== $value && $this->opposed($value, $item)) {
                return true;
            }
        }
        return false;
    }

    private function opposed(string $a, string $b): bool
    {
        if ($a === '' || $b === '' || $a === $b) {
            return false;
        }
        foreach ($this->oppositions as $pair) {
            if (($this->matches($a, $pair[0]) && $this->matches($b, $pair[1]))
                || ($this->matches($a, $pair[1]) && $this->matches($b, $pair[0]))
            ) {
                return true;
            }
        }
        return false;
    }

    /** @param list<string> $values */
    private function matchesAny(string $value, array $values): bool
    {
        foreach ($values as $item) {
            if ($this->matches($value, $item)) {
                return true;
            }
        }
        return false;
    }

    private function matches(string $value, string $concept): bool
    {
        if ($value === '' || $concept === '') {
            return false;
        }
        return $value === $concept || $this->isA($value, $concept);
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

    /**
     * @param mixed $value
     * @return array{forbid:list<string>,require:list<string>,pins:list<string>,environment:array{forbid:list<string>,require:list<string>}}
     */
    private function validateSituation(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('situation must be an array.');
        }
        $environment = $value['environment'] ?? [];
        if (!is_array($environment)) {
            throw new InvalidArgumentException('situation.environment must be an array.');
        }
        $pinsRaw = $value['pins'] ?? [];
        if (!is_array($pinsRaw)) {
            throw new InvalidArgumentException('situation.pins must be a map.');
        }
        $pins = [];
        foreach ($pinsRaw as $key => $pin) {
            if (!is_string($key) || trim($key) === '') {
                throw new InvalidArgumentException('situation.pins keys must be non-empty strings.');
            }
            if (!is_scalar($pin)) {
                throw new InvalidArgumentException('situation.pins values must be scalars for: ' . $key);
            }
            $pins[] = (string) $pin;
        }
        return [
            'forbid' => $this->validateStringList($value['forbid'] ?? [], 'situation.forbid'),
            'require' => $this->validateStringList($value['require'] ?? [], 'situation.require'),
            'pins' => $pins,
            'environment' => [
                'forbid' => $this->validateStringList($environment['forbid'] ?? [], 'situation.environment.forbid'),
                'require' => $this->validateStringList($environment['require'] ?? [], 'situation.environment.require'),
            ],
        ];
    }

    /**
     * @param mixed $value
     * @return array<string,list<array{value:string,unit:string,status:string,proof:list<string>,use:int,role:?string}>>
     */
    private function validatePools(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('candidate_pools must be a map of slot key to candidate list.');
        }
        $out = [];
        foreach ($value as $slotKey => $list) {
            if (!is_string($slotKey) || trim($slotKey) === '') {
                throw new InvalidArgumentException('candidate_pools slot key must be a non-empty string.');
            }
            if (!is_array($list) || !array_is_list($list)) {
                throw new InvalidArgumentException('candidate_pools values must be lists for: ' . $slotKey);
            }
            $byValue = [];
            foreach ($list as $index => $candidate) {
                if (!is_array($candidate)) {
                    throw new InvalidArgumentException('Pool candidate at index ' . $index . ' must be an array for: ' . $slotKey);
                }
                $candidateValue = $candidate['value'] ?? null;
                if (!is_scalar($candidateValue)) {
                    throw new InvalidArgumentException('Pool candidate value must be scalar at index ' . $index . ' for: ' . $slotKey);
                }
                $valueString = (string) $candidateValue;
                $unit = $candidate['unit'] ?? '';
                $status = $candidate['status'] ?? 'known';
                if (!is_string($unit) || !is_string($status)) {
                    throw new InvalidArgumentException('Pool candidate unit and status must be strings at index ' . $index . ' for: ' . $slotKey);
                }
                $use = $candidate['use'] ?? 0;
                if (!is_int($use) || $use < 0) {
                    throw new InvalidArgumentException('Pool candidate use must be a non-negative integer at index ' . $index . ' for: ' . $slotKey);
                }
                $proof = $candidate['proof'] ?? [];
                if (!is_array($proof) || !array_is_list($proof)) {
                    throw new InvalidArgumentException('Pool candidate proof must be a list at index ' . $index . ' for: ' . $slotKey);
                }
                $proofList = [];
                foreach ($proof as $proofItem) {
                    if (!is_string($proofItem) || trim($proofItem) === '') {
                        throw new InvalidArgumentException('Pool candidate proof items must be non-empty strings for: ' . $slotKey);
                    }
                    $proofList[] = $proofItem;
                }
                $role = $candidate['role'] ?? null;
                if ($role !== null && !is_string($role)) {
                    throw new InvalidArgumentException('Pool candidate role must be a string or null for: ' . $slotKey);
                }
                if (isset($byValue[$valueString])) {
                    $byValue[$valueString]['use'] += $use;
                    continue;
                }
                $byValue[$valueString] = [
                    'value' => $valueString,
                    'unit' => $unit,
                    'status' => $status,
                    'proof' => $proofList,
                    'use' => $use,
                    'role' => $role,
                ];
            }
            $out[$slotKey] = array_values($byValue);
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
            foreach ($parents as $parent) {
                if (!is_string($parent) || trim($parent) === '') {
                    throw new InvalidArgumentException('isa parent must be a non-empty string for: ' . $concept);
                }
                if (!in_array($parent, $list, true)) {
                    $list[] = $parent;
                }
            }
            $out[$concept] = $list;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array{0:string,1:string}>
     */
    private function validateOppositions(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('oppositions must be a list.');
        }
        $out = [];
        foreach ($value as $index => $pair) {
            if (!is_array($pair)) {
                throw new InvalidArgumentException('Opposition at index ' . $index . ' must be an array.');
            }
            $a = $pair['a'] ?? null;
            $b = $pair['b'] ?? null;
            if (!is_string($a) || trim($a) === '' || !is_string($b) || trim($b) === '') {
                throw new InvalidArgumentException('Opposition at index ' . $index . ' requires non-empty a and b.');
            }
            $out[] = [$a, $b];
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
            if (!is_string($item)) {
                throw new InvalidArgumentException($field . ' item at index ' . $index . ' must be a string.');
            }
            $out[] = $item;
        }
        return $out;
    }
}
