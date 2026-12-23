<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Qualitative counterfactual reasoning about removing one part from a whole.
 *
 * The analyzer evaluates explicit part relations, essential part traits,
 * candidate sibling concepts, functional purposes and an optional mechanism
 * chain supplied by the caller. It produces a candidate-only description and
 * never asserts that the scenario actually happened.
 */
final class CounterfactualPartRemoval
{
    public const FORMAT = 'ithink-counterfactual-part-removal/1';

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $whole = $input['whole'] ?? null;
        $part = $input['part'] ?? null;
        if (!is_string($whole) || trim($whole) === '') {
            throw new InvalidArgumentException('whole must be a non-empty string.');
        }
        if (!is_string($part) || trim($part) === '') {
            throw new InvalidArgumentException('part must be a non-empty string.');
        }

        $partsOf = $this->validateStringListMap($input['parts_of'] ?? [], 'parts_of');
        $essentialParts = $this->validateEssentialParts($input['essential_parts'] ?? []);
        $essentialNotes = $this->validateStringMap($input['essential_notes'] ?? [], 'essential_notes');
        $genus = $this->validateStringMap($input['genus'] ?? [], 'genus');
        $siblings = $this->validateStringListMap($input['siblings'] ?? [], 'siblings');
        $functions = $this->validateStringListMap($input['functions'] ?? [], 'functions');
        $isa = $this->validateStringListMap($input['isa'] ?? [], 'isa');
        $mechanismChain = $this->validateMechanismChain($input['mechanism_chain'] ?? null);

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

        $parts = $partsOf[$whole] ?? [];
        $hit = null;
        foreach ($parts as $candidatePart) {
            if ($candidatePart === $part || $isA($candidatePart, $part)) {
                $hit = $candidatePart;
                break;
            }
        }
        if ($hit === null) {
            foreach ($parts as $candidatePart) {
                if ($isA($part, $candidatePart)) {
                    $hit = $candidatePart;
                    break;
                }
            }
        }

        $result = [
            'format' => self::FORMAT,
            'status' => 'COUNTERFACTUAL_CANDIDATE_ONLY',
            'whole' => $whole,
            'requested_part' => $part,
            'matched_part' => $hit,
            'part_of' => $hit !== null,
            'broken' => false,
            'broken_note' => null,
            'to' => null,
            'to_note' => null,
            'remain' => [],
            'lost' => [],
            'breaks' => null,
            'part_note' => null,
            'mechanism_chain_provided' => $mechanismChain !== null,
            'truth_verified' => false,
            'fact_promotion' => false,
            'input_mutated' => false,
        ];
        if ($hit === null) {
            return $result;
        }

        $remain = array_values(array_filter($parts, static fn (string $p): bool => $p !== $hit));
        $result['remain'] = $remain;

        foreach ($essentialParts[$whole] ?? [] as $essential) {
            if ($essential['part'] === $hit || $isA($hit, $essential['part'])) {
                $result['broken'] = true;
                $result['broken_note'] = $essential['note'];
                break;
            }
        }

        if ($result['broken'] === true) {
            $wholeGenus = $genus[$whole] ?? null;
            $candidates = $wholeGenus === null
                ? []
                : array_merge($siblings[$whole] ?? [], [$wholeGenus]);
            foreach ($candidates as $candidate) {
                $required = $essentialParts[$candidate] ?? [];
                if ($required === []) {
                    continue;
                }
                $ok = true;
                foreach ($required as $need) {
                    $has = false;
                    foreach ($remain as $remainingPart) {
                        if ($remainingPart === $need['part'] || $isA($remainingPart, $need['part'])) {
                            $has = true;
                            break;
                        }
                    }
                    if (!$has || $isA($hit, $need['part'])) {
                        $ok = false;
                        break;
                    }
                }
                if (!$ok) {
                    continue;
                }
                $candidateNeedsRemoved = false;
                foreach ($partsOf[$candidate] ?? [] as $candidatePart) {
                    if ($candidatePart === $hit || $isA($hit, $candidatePart)) {
                        $candidateNeedsRemoved = true;
                        break;
                    }
                }
                if ($candidateNeedsRemoved) {
                    continue;
                }
                $result['to'] = $candidate;
                $result['to_note'] = $essentialNotes[$candidate] ?? null;
                break;
            }
        } else {
            $otherFunctions = [];
            foreach ($remain as $remainingPart) {
                foreach ($functions[$remainingPart] ?? [] as $purpose) {
                    $otherFunctions[] = $purpose;
                }
            }
            foreach ($functions[$hit] ?? [] as $purpose) {
                if (!in_array($purpose, $otherFunctions, true)) {
                    $result['lost'][] = $purpose;
                }
            }

            if ($mechanismChain !== null) {
                $at = null;
                foreach ($mechanismChain as $index => $event) {
                    if ($event['subject'] === $hit) {
                        $at = $index;
                        break;
                    }
                }
                if ($at !== null) {
                    for ($k = count($mechanismChain) - 1; $k > $at; $k--) {
                        if ($mechanismChain[$k]['subject'] !== $hit) {
                            $result['breaks'] = $mechanismChain[$k];
                            break;
                        }
                    }
                    $result['part_note'] = $essentialNotes[$hit] ?? null;
                }
            }
        }

        return $result;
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
     * @return array<string,list<array{part:string,note:?string}>>
     */
    private function validateEssentialParts(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('essential_parts must be a map of concept to trait list.');
        }
        $out = [];
        foreach ($value as $concept => $traits) {
            if (!is_string($concept) || trim($concept) === '') {
                throw new InvalidArgumentException('essential_parts concept must be a non-empty string.');
            }
            if (!is_array($traits) || !array_is_list($traits)) {
                throw new InvalidArgumentException('essential_parts traits must be a list for: ' . $concept);
            }
            $list = [];
            foreach ($traits as $index => $trait) {
                if (!is_array($trait)) {
                    throw new InvalidArgumentException('Essential trait at index ' . $index . ' must be an array for: ' . $concept);
                }
                $part = $trait['part'] ?? null;
                if (!is_string($part) || trim($part) === '') {
                    throw new InvalidArgumentException('Essential trait at index ' . $index . ' requires non-empty part for: ' . $concept);
                }
                $note = $trait['note'] ?? null;
                if ($note !== null && !is_string($note)) {
                    throw new InvalidArgumentException('Essential trait note must be a string or null for: ' . $concept);
                }
                $list[] = ['part' => $part, 'note' => $note];
            }
            $out[$concept] = $list;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array<string,mixed>>|null
     */
    private function validateMechanismChain(mixed $value): ?array
    {
        if ($value === null) {
            return null;
        }
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('mechanism_chain must be a list or null.');
        }
        $out = [];
        foreach ($value as $index => $event) {
            if (!is_array($event)) {
                throw new InvalidArgumentException('Mechanism event at index ' . $index . ' must be an array.');
            }
            $subject = $event['subject'] ?? null;
            if (!is_string($subject) || trim($subject) === '') {
                throw new InvalidArgumentException('Mechanism event at index ' . $index . ' requires non-empty subject.');
            }
            $out[] = $event;
        }
        return $out;
    }
}
