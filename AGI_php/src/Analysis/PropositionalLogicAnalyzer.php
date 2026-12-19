<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use JsonException;

/**
 * Bounded, exact truth-table analysis for a deliberately small propositional AST.
 *
 * The analyzer never evaluates PHP, source text, or arbitrary expressions.
 * It provides complete propositional results only when the atom limit is met.
 */
final class PropositionalLogicAnalyzer
{
    /**
     * @param list<array{id:string,formula:array<string,mixed>}> $formulas
     * @return array<string,mixed>
     */
    public function analyze(array $formulas, int $maxAtoms = 12): array
    {
        if ($maxAtoms < 1 || $maxAtoms > 20) {
            throw new InvalidArgumentException('maxAtoms must be between 1 and 20');
        }
        if ($formulas === []) {
            throw new InvalidArgumentException('At least one named formula is required');
        }

        $normalized = [];
        $formulaIds = [];
        $atomSet = [];
        foreach ($formulas as $item) {
            if (!is_array($item) || !isset($item['id'], $item['formula']) || !is_array($item['formula'])) {
                throw new InvalidArgumentException('Every formula requires a non-empty id and formula AST');
            }
            $id = $this->requiredString($item['id'], 'formula id');
            if (isset($formulaIds[$id])) {
                throw new InvalidArgumentException('Duplicate formula id: ' . $id);
            }
            $formulaIds[$id] = true;
            $ast = $this->normalize($item['formula'], $atomSet, 0);
            $normalized[$id] = $ast;
        }

        ksort($normalized, SORT_STRING);
        $atoms = array_keys($atomSet);
        sort($atoms, SORT_STRING);
        $atomCount = count($atoms);
        $base = [
            'analysis_contract' => 'ALG-LOGIC-001',
            'analysis_version' => '1.0.0',
            'reasoning_model' => 'BOUNDED_EXACT_PROPOSITIONAL_TRUTH_TABLE',
            'formula_count' => count($normalized),
            'atom_count' => $atomCount,
            'atoms' => $atoms,
            'normalized_formulas' => $normalized,
            'execution_authorized' => false,
            'source_semantics_proven' => false,
            'limitations' => [
                'Results are exact only for the supplied propositional AST and its named atoms.',
                'The analyzer does not establish that source-language predicates were translated correctly.',
                'No arithmetic, strings, quantifiers, temporal logic, mutable-state semantics, or external solver is used.',
                'An atom is treated as an independent Boolean proposition unless it is literally the same atom identifier.',
                'Truth-table completeness is bounded by maxAtoms; over-limit inputs receive no partial logical conclusions.',
            ],
        ];

        if ($atomCount > $maxAtoms) {
            return $base + [
                'status' => 'INCOMPLETE_ATOM_LIMIT',
                'max_atoms' => $maxAtoms,
                'assignment_count' => null,
                'formula_results' => [],
                'relations' => [],
            ];
        }

        $assignmentCount = 1 << $atomCount;
        $formulaIdsSorted = array_keys($normalized);
        sort($formulaIdsSorted, SORT_STRING);
        $stats = [];
        $relationState = [];
        foreach ($formulaIdsSorted as $id) {
            $stats[$id] = [
                'true_count' => 0,
                'false_count' => 0,
                'satisfiable' => false,
                'tautology' => false,
                'contradiction' => false,
                'satisfying_assignment' => null,
                'falsifying_assignment' => null,
            ];
        }
        foreach ($formulaIdsSorted as $left) {
            foreach ($formulaIdsSorted as $right) {
                $relationState[$left][$right] = [
                    'left_implies_right' => true,
                    'right_implies_left' => true,
                    'left_implies_right_counterexample' => null,
                    'right_implies_left_counterexample' => null,
                ];
            }
        }

        for ($mask = 0; $mask < $assignmentCount; $mask++) {
            $assignment = [];
            foreach ($atoms as $index => $atom) {
                $assignment[$atom] = (($mask >> $index) & 1) === 1;
            }
            $values = [];
            foreach ($formulaIdsSorted as $id) {
                $value = $this->evaluate($normalized[$id], $assignment);
                $values[$id] = $value;
                if ($value) {
                    $stats[$id]['true_count']++;
                    $stats[$id]['satisfying_assignment'] ??= $assignment;
                } else {
                    $stats[$id]['false_count']++;
                    $stats[$id]['falsifying_assignment'] ??= $assignment;
                }
            }
            foreach ($formulaIdsSorted as $left) {
                foreach ($formulaIdsSorted as $right) {
                    if ($values[$left] && !$values[$right]
                        && $relationState[$left][$right]['left_implies_right']) {
                        $relationState[$left][$right]['left_implies_right'] = false;
                        $relationState[$left][$right]['left_implies_right_counterexample'] = $assignment;
                    }
                    if ($values[$right] && !$values[$left]
                        && $relationState[$left][$right]['right_implies_left']) {
                        $relationState[$left][$right]['right_implies_left'] = false;
                        $relationState[$left][$right]['right_implies_left_counterexample'] = $assignment;
                    }
                }
            }
        }

        foreach ($stats as &$result) {
            $result['satisfiable'] = $result['true_count'] > 0;
            $result['tautology'] = $result['false_count'] === 0;
            $result['contradiction'] = $result['true_count'] === 0;
        }
        unset($result);

        $relations = [];
        foreach ($formulaIdsSorted as $left) {
            foreach ($formulaIdsSorted as $right) {
                if ($left === $right) {
                    continue;
                }
                $state = $relationState[$left][$right];
                if ($state['left_implies_right'] || $state['right_implies_left']) {
                    $relations[] = [
                        'left' => $left,
                        'right' => $right,
                        'left_implies_right' => $state['left_implies_right'],
                        'right_implies_left' => $state['right_implies_left'],
                        'equivalent' => $state['left_implies_right'] && $state['right_implies_left'],
                        'counterexample_left_not_right' => $state['left_implies_right_counterexample'],
                        'counterexample_right_not_left' => $state['right_implies_left_counterexample'],
                    ];
                }
            }
        }

        return $base + [
            'status' => 'COMPLETE_EXACT_FOR_PROPOSITIONAL_MODEL',
            'max_atoms' => $maxAtoms,
            'assignment_count' => $assignmentCount,
            'formula_results' => $stats,
            'relations' => $relations,
        ];
    }

    /** @param array<string,mixed> $node @param array<string,bool> $atomSet @return array<string,mixed> */
    private function normalize(array $node, array &$atomSet, int $depth): array
    {
        if ($depth > 128) {
            throw new InvalidArgumentException('Formula AST exceeds maximum nesting depth 128');
        }
        if (!isset($node['op']) || !is_string($node['op'])) {
            throw new InvalidArgumentException('Every AST node requires a string op');
        }
        $op = $node['op'];
        if ($op === 'atom') {
            $name = $this->requiredString($node['name'] ?? null, 'atom name');
            $atomSet[$name] = true;
            return ['op' => 'atom', 'name' => $name];
        }
        if ($op === 'const') {
            if (!array_key_exists('value', $node) || !is_bool($node['value'])) {
                throw new InvalidArgumentException('const node value must be Boolean');
            }
            return ['op' => 'const', 'value' => $node['value']];
        }
        if ($op === 'not') {
            if (!isset($node['arg']) || !is_array($node['arg'])) {
                throw new InvalidArgumentException('not node requires one arg AST');
            }
            $arg = $this->normalize($node['arg'], $atomSet, $depth + 1);
            if ($arg['op'] === 'const') {
                return ['op' => 'const', 'value' => !$arg['value']];
            }
            if ($arg['op'] === 'not') {
                return $arg['arg'];
            }
            return ['op' => 'not', 'arg' => $arg];
        }
        if (in_array($op, ['and', 'or'], true)) {
            if (!isset($node['args']) || !is_array($node['args']) || $node['args'] === []) {
                throw new InvalidArgumentException($op . ' node requires a non-empty args list');
            }
            $args = [];
            foreach ($node['args'] as $child) {
                if (!is_array($child)) {
                    throw new InvalidArgumentException($op . ' child must be an AST node');
                }
                $normalizedChild = $this->normalize($child, $atomSet, $depth + 1);
                if ($normalizedChild['op'] === $op) {
                    foreach ($normalizedChild['args'] as $nested) {
                        $args[] = $nested;
                    }
                } else {
                    $args[] = $normalizedChild;
                }
            }
            $identity = $op === 'and';
            $annihilator = !$identity;
            foreach ($args as $arg) {
                if ($arg['op'] === 'const' && $arg['value'] === $annihilator) {
                    return ['op' => 'const', 'value' => $annihilator];
                }
            }
            $args = array_values(array_filter(
                $args,
                static fn(array $arg): bool => !($arg['op'] === 'const' && $arg['value'] === $identity)
            ));
            $unique = [];
            foreach ($args as $arg) {
                $unique[$this->encode($arg)] = $arg;
            }
            ksort($unique, SORT_STRING);
            $args = array_values($unique);
            $keys = array_fill_keys(array_keys($unique), true);
            foreach ($args as $arg) {
                $complement = $arg['op'] === 'not' ? $arg['arg'] : ['op' => 'not', 'arg' => $arg];
                if (isset($keys[$this->encode($complement)])) {
                    return ['op' => 'const', 'value' => $annihilator];
                }
            }
            if ($args === []) {
                return ['op' => 'const', 'value' => $identity];
            }
            if (count($args) === 1) {
                return $args[0];
            }
            return ['op' => $op, 'args' => $args];
        }
        if (in_array($op, ['implies', 'iff'], true)) {
            if (!isset($node['left'], $node['right']) || !is_array($node['left']) || !is_array($node['right'])) {
                throw new InvalidArgumentException($op . ' node requires left and right AST nodes');
            }
            return [
                'op' => $op,
                'left' => $this->normalize($node['left'], $atomSet, $depth + 1),
                'right' => $this->normalize($node['right'], $atomSet, $depth + 1),
            ];
        }
        throw new InvalidArgumentException('Unsupported propositional AST operator: ' . $op);
    }

    /** @param array<string,mixed> $node @param array<string,bool> $assignment */
    private function evaluate(array $node, array $assignment): bool
    {
        return match ($node['op']) {
            'atom' => $assignment[$node['name']],
            'const' => $node['value'],
            'not' => !$this->evaluate($node['arg'], $assignment),
            'and' => $this->evaluateAll($node['args'], $assignment),
            'or' => $this->evaluateAny($node['args'], $assignment),
            'implies' => !$this->evaluate($node['left'], $assignment) || $this->evaluate($node['right'], $assignment),
            'iff' => $this->evaluate($node['left'], $assignment) === $this->evaluate($node['right'], $assignment),
            default => throw new InvalidArgumentException('Unreachable unsupported normalized operator'),
        };
    }

    private function evaluateAll(array $args, array $assignment): bool
    {
        foreach ($args as $arg) {
            if (!$this->evaluate($arg, $assignment)) {
                return false;
            }
        }
        return true;
    }

    private function evaluateAny(array $args, array $assignment): bool
    {
        foreach ($args as $arg) {
            if ($this->evaluate($arg, $assignment)) {
                return true;
            }
        }
        return false;
    }

    private function encode(array $node): string
    {
        try {
            return json_encode($node, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (JsonException $error) {
            throw new InvalidArgumentException('AST cannot be encoded canonically', 0, $error);
        }
    }

    private function requiredString(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be a non-empty string');
        }
        return $value;
    }
}
