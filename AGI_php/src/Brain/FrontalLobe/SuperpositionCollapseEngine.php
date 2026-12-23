<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;
use IThink\AgiPhp\Brain\ParietalLobe\PrototypeSlotAligner;

/**
 * Deterministic collapse of an aligned prototype superposition under an
 * explicit situation specification.
 *
 * Steps: unary filtering -> arc consistency (AC-3) -> bounded deterministic
 * A* search over the remaining domains. Contradictory values remain flagged
 * as needing mutation; no winner, truth or fact promotion is produced.
 */
final class SuperpositionCollapseEngine
{
    public const FORMAT = 'ithink-superposition-collapse/1';

    /** @var array<string,list<string>> */
    private array $isa = [];
    /** @var list<array{0:string,1:string}> */
    private array $oppositions = [];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function collapse(array $input): array
    {
        $alignment = $this->validateAlignment($input['alignment'] ?? null);
        $situation = $this->validateSituation($input['situation'] ?? []);
        $options = $this->validateOptions($input['options'] ?? []);
        $this->isa = $this->validateIsa($input['isa'] ?? []);
        $this->oppositions = $this->validateOppositions($input['oppositions'] ?? []);

        $byKey = [];
        foreach ($alignment['slots'] as $index => $slot) {
            $byKey[$slot['spec']['key']] = $index;
        }
        $order = array_keys($byKey);
        sort($order, SORT_STRING);

        $domains = [];
        foreach ($order as $key) {
            $domains[$key] = [];
            foreach ($alignment['slots'][$byKey[$key]]['candidates'] as $candidate) {
                $domains[$key][] = $candidate;
            }
        }

        $inconsistent = [];
        $this->applyUnary($situation, $order, $domains, $inconsistent);
        [$arcs, $skippedArcs] = $this->buildArcs($input['arcs'] ?? [], $order);
        [$removed, $guardExhausted] = $this->enforce($arcs, $domains);
        foreach ($order as $key) {
            if ($domains[$key] === [] && $this->requiredSlot($alignment, $byKey[$key])) {
                $inconsistent[] = ['slot' => $key, 'reason' => 'required_empty'];
            }
        }
        $consistent = $inconsistent === [];

        $readinessReport = null;
        $reason = null;
        if (array_key_exists('readiness', $input) && $input['readiness'] !== null) {
            if (!is_array($input['readiness'])) {
                throw new InvalidArgumentException('readiness must be an array or null.');
            }
            $readinessReport = (new PrototypeReadinessGate())->check($input['readiness']);
            if (($readinessReport['ready'] ?? false) !== true) {
                $consistent = false;
                $reason = 'readiness_gate';
                $inconsistent[] = [
                    'slot' => '*',
                    'reason' => 'readiness_gate',
                    'failed' => $readinessReport['failed'] ?? [],
                ];
            }
        }

        $prototypes = [];
        $evaluated = 0;
        if ($consistent) {
            $active = array_values(array_filter($order, static fn (string $key): bool => $domains[$key] !== []));
            [$prototypes, $evaluated] = $this->search(
                $active,
                $domains,
                $options['max_prototypes'],
                $options['max_nodes'],
                $alignment['alphas'],
                $options['adapter_weight']
            );
        }

        $mutationConfigured = false;
        $mutationApplied = false;
        if (array_key_exists('mutation', $input) && $input['mutation'] !== null) {
            if (!is_array($input['mutation'])) {
                throw new InvalidArgumentException('mutation must be an array or null.');
            }
            $mutationConfigured = true;
            $mutationInput = $input['mutation'];
            $mutator = new PrototypeMutationOperator($mutationInput);
            foreach ($prototypes as &$prototype) {
                if (($prototype['needs_mutation'] ?? false) === true) {
                    $resolution = $mutator->mutate(['recipe' => $prototype, 'slots' => $alignment['slots']] + $mutationInput);
                    $prototype['mutation'] = $resolution;
                    if (($resolution['applied'] ?? false) === true) {
                        $mutationApplied = true;
                    }
                }
            }
            unset($prototype);
        }

        $slotReport = [];
        foreach ($order as $key) {
            $slotIndex = $byKey[$key];
            $slotReport[] = [
                'key' => $key,
                'kind' => $alignment['slots'][$slotIndex]['spec']['kind'],
                'category' => $alignment['slots'][$slotIndex]['category'],
                'required' => $this->requiredSlot($alignment, $slotIndex),
                'domain' => count($domains[$key]),
                'values' => array_map(static fn (array $c): string => (string) $c['value'], $domains[$key]),
            ];
        }

        return [
            'format' => self::FORMAT,
            'consistent' => $consistent,
            'parents' => $alignment['parents'],
            'alphas' => $alignment['alphas'],
            'distance' => $alignment['distance'],
            'common_ancestor' => $alignment['common_ancestor'],
            'bindings' => $alignment['bindings'] ?? [],
            'slots' => $slotReport,
            'arcs' => count($arcs),
            'skipped_arc_count' => $skippedArcs,
            'removed' => $removed,
            'arc_queue_guard_exhausted' => $guardExhausted,
            'inconsistent' => $inconsistent,
            'reason' => $reason,
            'readiness' => $readinessReport,
            'prototypes' => $prototypes,
            'evaluated' => $evaluated,
            'max_prototypes' => $options['max_prototypes'],
            'max_nodes' => $options['max_nodes'],
            'adapter_weight' => $options['adapter_weight'],
            'mutation_configured' => $mutationConfigured,
            'mutation_applied' => $mutationApplied,
            'winner_selected' => false,
            'truth_verified' => false,
            'fact_promotion_performed' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $situation
     * @param list<string> $order
     * @param array<string,list<array<string,mixed>>> $domains
     * @param list<array<string,mixed>> $inconsistent
     */
    private function applyUnary(array $situation, array $order, array &$domains, array &$inconsistent): void
    {
        $environment = $situation['environment'];
        $forbid = array_merge($situation['forbid'], $environment['forbid']);
        $require = array_merge($situation['require'], $environment['require']);

        if ($forbid !== []) {
            foreach ($order as $key) {
                $domains[$key] = array_values(array_filter(
                    $domains[$key],
                    function (array $candidate) use ($forbid): bool {
                        foreach ($forbid as $forbidden) {
                            if ($this->matches((string) $candidate['value'], $forbidden)) {
                                return false;
                            }
                        }
                        return true;
                    }
                ));
            }
        }

        foreach ($situation['pins'] as $key => $value) {
            if (!isset($domains[$key])) {
                continue;
            }
            $domains[$key] = array_values(array_filter(
                $domains[$key],
                fn (array $candidate): bool => $this->matches((string) $candidate['value'], (string) $value)
            ));
        }

        foreach ($situation['bounds'] as $bound) {
            $param = $bound['param'];
            if ($param === '') {
                continue;
            }
            $slot = str_starts_with($param, 'param:') ? $param : 'param:' . $param;
            if (!isset($domains[$slot])) {
                continue;
            }
            $operator = $bound['op'];
            $value = $bound['val_si'];
            $domains[$slot] = array_values(array_filter(
                $domains[$slot],
                fn (array $candidate): bool => $this->boundOk((string) $candidate['value'], $operator, $value)
            ));
        }

        foreach ($require as $requiredValue) {
            $slots = [];
            foreach ($order as $key) {
                $has = false;
                $kept = [];
                foreach ($domains[$key] as $candidate) {
                    $value = (string) $candidate['value'];
                    if ($this->matches($value, $requiredValue)) {
                        $has = true;
                        $kept[] = $candidate;
                    } elseif (!$this->opposed($value, $requiredValue)) {
                        $kept[] = $candidate;
                    }
                }
                $domains[$key] = $kept;
                if ($has) {
                    $slots[] = $key;
                }
            }
            if ($slots === []) {
                $inconsistent[] = ['slot' => '*', 'reason' => 'require_missing', 'value' => $requiredValue];
                continue;
            }
            if (count($slots) === 1) {
                $slotKey = $slots[0];
                $domains[$slotKey] = array_values(array_filter(
                    $domains[$slotKey],
                    fn (array $candidate): bool => $this->matches((string) $candidate['value'], $requiredValue)
                ));
            }
        }
    }

    /**
     * @param mixed $rawArcs
     * @param list<string> $order
     * @return array{0:list<array<string,mixed>>,1:int}
     */
    private function buildArcs(mixed $rawArcs, array $order): array
    {
        if (!is_array($rawArcs) || !array_is_list($rawArcs)) {
            throw new InvalidArgumentException('arcs must be a list.');
        }
        $known = array_fill_keys($order, true);
        $arcs = [];
        $skipped = 0;
        foreach ($rawArcs as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Arc at index ' . $index . ' must be an array.');
            }
            $a = $row['a'] ?? $row['from'] ?? '';
            $b = $row['b'] ?? $row['to'] ?? '';
            if (!is_string($a) || !is_string($b)) {
                throw new InvalidArgumentException('Arc endpoints must be strings at index ' . $index . '.');
            }
            if ($a === $b || !isset($known[$a], $known[$b])) {
                $skipped++;
                continue;
            }
            $relation = $row['relation'] ?? $row['rel'] ?? 'conflicts';
            if (!is_string($relation)) {
                throw new InvalidArgumentException('Arc relation must be a string at index ' . $index . '.');
            }
            if ($relation !== 'requires') {
                $relation = 'conflicts';
            }
            $pairs = [];
            $rawPairs = $row['pairs'] ?? [];
            if (!is_array($rawPairs) || !array_is_list($rawPairs)) {
                throw new InvalidArgumentException('Arc pairs must be a list at index ' . $index . '.');
            }
            foreach ($rawPairs as $pairIndex => $pair) {
                if (!is_array($pair) || count($pair) < 2) {
                    throw new InvalidArgumentException('Arc pair at index ' . $pairIndex . ' requires two values at arc ' . $index . '.');
                }
                $values = array_values($pair);
                $pairs[] = [(string) $values[0], (string) $values[1]];
            }
            $arcs[] = ['a' => $a, 'b' => $b, 'relation' => $relation, 'pairs' => $pairs];
            if ($relation === 'conflicts') {
                $reverse = [];
                foreach ($pairs as [$pa, $pb]) {
                    $reverse[] = [$pb, $pa];
                }
                $arcs[] = ['a' => $b, 'b' => $a, 'relation' => 'conflicts', 'pairs' => $reverse];
            }
        }
        return [$arcs, $skipped];
    }

    /**
     * @param list<array<string,mixed>> $arcs
     * @param array<string,list<array<string,mixed>>> $domains
     * @return array{0:int,1:bool}
     */
    private function enforce(array $arcs, array &$domains): array
    {
        $queue = $arcs;
        $removed = 0;
        $guard = 20000;
        $exhausted = false;
        while ($queue !== []) {
            if ($guard-- <= 0) {
                $exhausted = true;
                break;
            }
            $arc = array_shift($queue);
            $before = count($domains[$arc['a']]);
            if ($before === 0) {
                continue;
            }
            $kept = [];
            foreach ($domains[$arc['a']] as $candidate) {
                if ($this->supported((string) $candidate['value'], $domains[$arc['b']], $arc)) {
                    $kept[] = $candidate;
                }
            }
            if (count($kept) === $before) {
                continue;
            }
            $removed += $before - count($kept);
            $domains[$arc['a']] = $kept;
            foreach ($arcs as $other) {
                if ($other['b'] === $arc['a'] && $other['a'] !== $arc['b']) {
                    $queue[] = $other;
                }
            }
        }
        return [$removed, $exhausted];
    }

    /**
     * @param list<array<string,mixed>> $domainB
     * @param array<string,mixed> $arc
     */
    private function supported(string $valueA, array $domainB, array $arc): bool
    {
        if ($arc['relation'] === 'requires') {
            $required = [];
            foreach ($arc['pairs'] as [$pa, $pb]) {
                if ($this->matches($valueA, $pa)) {
                    $required[] = $pb;
                }
            }
            if ($required === [] && $arc['pairs'] !== []) {
                return true;
            }
            if ($required === [] && $arc['pairs'] === []) {
                return $domainB !== [];
            }
            foreach ($domainB as $candidate) {
                foreach ($required as $pb) {
                    if ($this->matches((string) $candidate['value'], $pb)) {
                        return true;
                    }
                }
            }
            return false;
        }
        if ($arc['pairs'] === []) {
            return false;
        }
        foreach ($domainB as $candidate) {
            $conflict = false;
            foreach ($arc['pairs'] as [$pa, $pb]) {
                if ($this->matches($valueA, $pa) && $this->matches((string) $candidate['value'], $pb)) {
                    $conflict = true;
                    break;
                }
            }
            if (!$conflict) {
                return true;
            }
        }
        return false;
    }

    /**
     * @param list<string> $active
     * @param array<string,list<array<string,mixed>>> $domains
     * @param array<string,float> $alphas
     * @return array{0:list<array<string,mixed>>,1:int}
     */
    private function search(array $active, array $domains, int $maxPrototypes, int $budget, array $alphas, float $adapterWeight): array
    {
        $count = count($active);
        $suffix = array_fill(0, $count + 1, 0.0);
        for ($i = $count - 1; $i >= 0; $i--) {
            $minimum = INF;
            foreach ($domains[$active[$i]] as $candidate) {
                $minimum = min($minimum, $this->slotCost($candidate, $adapterWeight));
            }
            if ($minimum === INF) {
                $minimum = 0.0;
            }
            $suffix[$i] = $suffix[$i + 1] + $minimum;
        }
        $frontier = [[
            'i' => 0,
            'assign' => [],
            'g' => 0.0,
            'f' => $suffix[0],
            'key' => '',
        ]];
        $prototypes = [];
        $evaluated = 0;
        while ($frontier !== [] && count($prototypes) < $maxPrototypes && $evaluated < $budget) {
            usort($frontier, static fn (array $x, array $y): int => $x['f'] <=> $y['f'] ?: strcmp($x['key'], $y['key']));
            $node = array_shift($frontier);
            $evaluated++;
            $i = $node['i'];
            if ($i >= $count) {
                $prototypes[] = $this->recipe($node['assign'], $alphas, $adapterWeight);
                continue;
            }
            $key = $active[$i];
            foreach ($domains[$key] as $candidate) {
                $g = $node['g'] + $this->slotCost($candidate, $adapterWeight);
                $assign = $node['assign'];
                $assign[$key] = $candidate;
                $frontier[] = [
                    'i' => $i + 1,
                    'assign' => $assign,
                    'g' => $g,
                    'f' => $g + $suffix[$i + 1],
                    'key' => $node['key'] . '|' . (string) $candidate['value'],
                ];
            }
        }
        usort($prototypes, static fn (array $x, array $y): int => $x['cost'] <=> $y['cost'] ?: strcmp($x['key'], $y['key']));
        $rank = 0;
        foreach ($prototypes as &$prototype) {
            $prototype['rank'] = ++$rank;
        }
        unset($prototype);
        return [$prototypes, $evaluated];
    }

    /**
     * @param array<string,mixed> $candidate
     */
    private function slotCost(array $candidate, float $adapterWeight): float
    {
        $cost = 1.0 - (float) ($candidate['share_weight'] ?? 0.0);
        if (($candidate['meta']['adapter'] ?? false) === true) {
            $cost += $adapterWeight;
        }
        return $cost;
    }

    /**
     * @param array<string,array<string,mixed>> $assign
     * @param array<string,float> $alphas
     * @return array<string,mixed>
     */
    private function recipe(array $assign, array $alphas, float $adapterWeight): array
    {
        $values = [];
        $proof = [];
        $free = 0;
        $adapters = 0;
        $cost = 0.0;
        $shares = array_fill_keys(array_keys($alphas), 0.0);
        foreach ($assign as $key => $candidate) {
            $values[(string) $key] = (string) $candidate['value'];
            $cost += $this->slotCost($candidate, $adapterWeight);
            if (($candidate['meta']['free'] ?? false) === true) {
                $free++;
            }
            if (($candidate['meta']['adapter'] ?? false) === true) {
                $adapters++;
            }
            $origin = (string) ($candidate['origin_parent'] ?? '');
            if ($origin !== '' && isset($shares[$origin])) {
                $shares[$origin] += (float) ($candidate['share_weight'] ?? 0.0);
            }
            foreach ((array) ($candidate['proof'] ?? []) as $item) {
                $proof[] = (string) $item;
            }
        }
        $total = array_sum($shares);
        if ($total > 0.0) {
            foreach ($shares as $key => $value) {
                $shares[$key] = $value / $total;
            }
        }
        $deviation = 0.0;
        foreach ($alphas as $key => $alpha) {
            $deviation += abs(($shares[$key] ?? 0.0) - (float) $alpha);
        }
        $conflicts = $this->recipeConflicts($assign);
        ksort($values);
        return [
            'rank' => 0,
            'key' => implode('|', array_values($values)),
            'cost' => round($cost, 6),
            'deviation' => round($deviation, 6),
            'values' => $values,
            'parents_share' => array_map(static fn (float $v): float => round($v, 6), $shares),
            'free' => $free,
            'adapters' => $adapters,
            'needs_mutation' => $conflicts !== [],
            'conflicts' => $conflicts,
            'proof' => array_values(array_unique($proof)),
        ];
    }

    /**
     * @param array<string,array<string,mixed>> $assign
     * @return list<array<string,mixed>>
     */
    private function recipeConflicts(array $assign): array
    {
        $values = [];
        foreach ($assign as $key => $candidate) {
            if (($candidate['meta']['free'] ?? false) === true) {
                continue;
            }
            $values[] = ['slot' => (string) $key, 'value' => (string) $candidate['value']];
        }
        $out = [];
        $count = count($values);
        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                if ($this->opposed($values[$i]['value'], $values[$j]['value'])) {
                    $out[] = ['a' => $values[$i], 'b' => $values[$j]];
                }
            }
        }
        return $out;
    }

    private function matches(string $value, string $concept): bool
    {
        if ($value === '' || $concept === '') {
            return false;
        }
        return $value === $concept || $this->isA($value, $concept);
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

    private function boundOk(string $value, string $operator, float $bound): bool
    {
        if (!is_numeric($value)) {
            return true;
        }
        $numeric = (float) $value;
        return match ($operator) {
            '<=' => $numeric <= $bound,
            '>=' => $numeric >= $bound,
            '==', 'in' => abs($numeric - $bound) < 1e-9,
            default => true,
        };
    }

    private function requiredSlot(array $alignment, int $index): bool
    {
        return (bool) ($alignment['slots'][$index]['spec']['required'] ?? false);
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
     * @return array<string,mixed>
     */
    private function validateAlignment(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('alignment must be an array.');
        }
        if (($value['format'] ?? null) !== PrototypeSlotAligner::FORMAT) {
            throw new InvalidArgumentException('alignment format must be ' . PrototypeSlotAligner::FORMAT . '.');
        }
        $parents = $value['parents'] ?? null;
        if (!is_array($parents) || !array_is_list($parents) || $parents === []) {
            throw new InvalidArgumentException('alignment.parents must be a non-empty list.');
        }
        foreach ($parents as $parent) {
            if (!is_string($parent) || trim($parent) === '') {
                throw new InvalidArgumentException('alignment.parents must contain non-empty strings.');
            }
        }
        $alphas = $value['alphas'] ?? null;
        if (!is_array($alphas) || $alphas === []) {
            throw new InvalidArgumentException('alignment.alphas must be a non-empty map.');
        }
        $normalizedAlphas = [];
        foreach ($alphas as $parentId => $alpha) {
            if (!is_string($parentId) || (!is_int($alpha) && !is_float($alpha))) {
                throw new InvalidArgumentException('alignment.alphas must map parent ids to numbers.');
            }
            $normalizedAlphas[$parentId] = (float) $alpha;
        }
        $slots = $value['slots'] ?? null;
        if (!is_array($slots) || !array_is_list($slots)) {
            throw new InvalidArgumentException('alignment.slots must be a list.');
        }
        $normalizedSlots = [];
        $seenKeys = [];
        foreach ($slots as $slotIndex => $slot) {
            if (!is_array($slot)) {
                throw new InvalidArgumentException('Alignment slot at index ' . $slotIndex . ' must be an array.');
            }
            $spec = $slot['spec'] ?? null;
            if (!is_array($spec)) {
                throw new InvalidArgumentException('Alignment slot at index ' . $slotIndex . ' requires spec.');
            }
            $key = $spec['key'] ?? null;
            if (!is_string($key) || trim($key) === '') {
                throw new InvalidArgumentException('Alignment slot spec key must be non-empty at index ' . $slotIndex . '.');
            }
            if (isset($seenKeys[$key])) {
                throw new InvalidArgumentException('Duplicate alignment slot key: ' . $key);
            }
            $seenKeys[$key] = true;
            $specKind = $spec['kind'] ?? 'relation';
            if (!in_array($specKind, ['relation', 'measure'], true)) {
                throw new InvalidArgumentException('Alignment slot spec kind must be relation or measure: ' . $key);
            }
            $candidates = $slot['candidates'] ?? null;
            if (!is_array($candidates) || !array_is_list($candidates)) {
                throw new InvalidArgumentException('Alignment slot candidates must be a list: ' . $key);
            }
            $normalizedCandidates = [];
            foreach ($candidates as $candidateIndex => $candidate) {
                if (!is_array($candidate)) {
                    throw new InvalidArgumentException('Candidate at index ' . $candidateIndex . ' must be an array for slot: ' . $key);
                }
                $candidateValue = $candidate['value'] ?? null;
                if (!is_string($candidateValue) && !is_int($candidateValue) && !is_float($candidateValue) && !is_bool($candidateValue)) {
                    throw new InvalidArgumentException('Candidate value must be scalar for slot: ' . $key);
                }
                $shareWeight = $candidate['share_weight'] ?? 0.0;
                if (!is_int($shareWeight) && !is_float($shareWeight)) {
                    throw new InvalidArgumentException('Candidate share_weight must be numeric for slot: ' . $key);
                }
                $originParent = $candidate['origin_parent'] ?? '';
                if (!is_string($originParent)) {
                    throw new InvalidArgumentException('Candidate origin_parent must be a string for slot: ' . $key);
                }
                $meta = $candidate['meta'] ?? [];
                if (!is_array($meta)) {
                    throw new InvalidArgumentException('Candidate meta must be an array for slot: ' . $key);
                }
                $proof = $candidate['proof'] ?? [];
                if (!is_array($proof)) {
                    throw new InvalidArgumentException('Candidate proof must be an array for slot: ' . $key);
                }
                $normalizedCandidates[] = [
                    'value' => (string) $candidateValue,
                    'origin_parent' => $originParent,
                    'share_weight' => (float) $shareWeight,
                    'proof' => array_values($proof),
                    'meta' => $meta,
                ];
            }
            $normalizedSlots[] = [
                'field' => (string) ($slot['field'] ?? ''),
                'rel' => (string) ($slot['rel'] ?? ''),
                'kind' => (string) ($slot['kind'] ?? $specKind),
                'category' => (string) ($slot['category'] ?? ''),
                'func_role' => $slot['func_role'] ?? null,
                'present' => is_array($slot['present'] ?? null) ? $slot['present'] : [],
                'candidates' => $normalizedCandidates,
                'conflicts' => is_array($slot['conflicts'] ?? null) ? $slot['conflicts'] : [],
                'spec' => [
                    'key' => $key,
                    'kind' => $specKind,
                    'range' => (string) ($spec['range'] ?? ''),
                    'unit' => (string) ($spec['unit'] ?? ''),
                    'required' => (bool) ($spec['required'] ?? false),
                    'single_value' => (bool) ($spec['single_value'] ?? true),
                ],
            ];
        }
        return [
            'format' => PrototypeSlotAligner::FORMAT,
            'parents' => array_values($parents),
            'alphas' => $normalizedAlphas,
            'distance' => $value['distance'] ?? null,
            'common_ancestor' => $value['common_ancestor'] ?? null,
            'bindings' => is_array($value['bindings'] ?? null) ? $value['bindings'] : [],
            'slots' => $normalizedSlots,
        ];
    }

    /**
     * @param mixed $value
     * @return array{forbid:list<string>,require:list<string>,pins:array<string,string>,bounds:list<array{param:string,op:string,val_si:float}>,environment:array{forbid:list<string>,require:list<string>}}
     */
    private function validateSituation(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('situation must be an array.');
        }
        $environmentRaw = $value['environment'] ?? [];
        if (!is_array($environmentRaw)) {
            throw new InvalidArgumentException('situation.environment must be an array.');
        }
        $pinsRaw = $value['pins'] ?? [];
        if (!is_array($pinsRaw)) {
            throw new InvalidArgumentException('situation.pins must be a map.');
        }
        $pins = [];
        foreach ($pinsRaw as $key => $pin) {
            if (!is_string($key) || trim($key) === '') {
                throw new InvalidArgumentException('situation.pins slot keys must be non-empty strings.');
            }
            if (!is_string($pin) && !is_int($pin) && !is_float($pin)) {
                throw new InvalidArgumentException('situation.pins values must be scalars for: ' . $key);
            }
            $pins[$key] = (string) $pin;
        }
        $boundsRaw = $value['bounds'] ?? [];
        if (!is_array($boundsRaw) || !array_is_list($boundsRaw)) {
            throw new InvalidArgumentException('situation.bounds must be a list.');
        }
        $bounds = [];
        foreach ($boundsRaw as $index => $bound) {
            if (!is_array($bound)) {
                throw new InvalidArgumentException('Bound at index ' . $index . ' must be an array.');
            }
            $param = $bound['param'] ?? $bound['concept'] ?? '';
            if (!is_string($param)) {
                throw new InvalidArgumentException('Bound param must be a string at index ' . $index . '.');
            }
            $operator = $bound['op'] ?? '==';
            if (!is_string($operator)) {
                throw new InvalidArgumentException('Bound op must be a string at index ' . $index . '.');
            }
            $valSi = $bound['val_si'] ?? 0.0;
            if (!is_int($valSi) && !is_float($valSi)) {
                throw new InvalidArgumentException('Bound val_si must be numeric at index ' . $index . '.');
            }
            $bounds[] = ['param' => $param, 'op' => $operator, 'val_si' => (float) $valSi];
        }
        return [
            'forbid' => $this->validateStringList($value['forbid'] ?? [], 'situation.forbid'),
            'require' => $this->validateStringList($value['require'] ?? [], 'situation.require'),
            'pins' => $pins,
            'bounds' => $bounds,
            'environment' => [
                'forbid' => $this->validateStringList($environmentRaw['forbid'] ?? [], 'situation.environment.forbid'),
                'require' => $this->validateStringList($environmentRaw['require'] ?? [], 'situation.environment.require'),
            ],
        ];
    }

    /**
     * @param mixed $value
     * @return array{max_prototypes:int,max_nodes:int,adapter_weight:float}
     */
    private function validateOptions(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('options must be an array.');
        }
        $options = ['max_prototypes' => 6, 'max_nodes' => 2000, 'adapter_weight' => 0.5];
        foreach ($value as $key => $item) {
            if (!array_key_exists($key, $options)) {
                throw new InvalidArgumentException('Unknown collapse option: ' . (string) $key);
            }
            if (!is_int($item) && !is_float($item)) {
                throw new InvalidArgumentException('Collapse option must be numeric: ' . $key);
            }
            if ($key === 'max_prototypes') {
                if (!is_int($item) || $item < 1 || $item > 100) {
                    throw new InvalidArgumentException('max_prototypes must be an integer in 1..100.');
                }
                $options[$key] = $item;
            } elseif ($key === 'max_nodes') {
                if (!is_int($item) || $item < 1 || $item > 1000000) {
                    throw new InvalidArgumentException('max_nodes must be an integer in 1..1000000.');
                }
                $options[$key] = $item;
            } else {
                if ($item < 0) {
                    throw new InvalidArgumentException('adapter_weight must be non-negative.');
                }
                $options[$key] = (float) $item;
            }
        }
        return $options;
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
