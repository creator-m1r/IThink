<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.49 — bounded, deterministic reasoning over a declarative condition AST.
 *
 * UNSATISFIABLE is emitted only after exhaustive evaluation of caller-declared
 * closed finite domains. SATISFIABLE includes a concrete satisfying assignment.
 * Open, missing, incomplete, or over-budget domains cannot prove UNSATISFIABLE.
 */
final class FormalConditionAlgebraConstraintReasoner
{
    public const VERSION = 'AL-186.49-PHP-0.1.0';
    private const COMPARISONS = ['eq', 'neq', 'gt', 'gte', 'lt', 'lte', 'in', 'not_in'];

    /**
     * AST nodes:
     * ['bool' => bool]
     * ['var' => 'temperature']
     * ['value' => scalar|null]
     * ['op' => 'and'|'or', 'args' => [node, ...]]
     * ['op' => 'not', 'arg' => node]
     * ['op' => 'exists', 'var' => 'temperature']
     * ['op' => 'compare', 'operator' => comparison, 'left' => node, 'right' => node]
     *
     * Domains: ['temperature' => ['values' => [20, 40], 'closed' => true]]
     */
    public function solve(array $expression, array $domains, int $maxAssignments = 10000): array
    {
        if ($maxAssignments < 1) {
            return $this->result('REJECTED', 'INVALID_ASSIGNMENT_LIMIT', 0, null, false, [
                ['code' => 'ASSIGNMENT_LIMIT_MUST_BE_POSITIVE', 'path' => 'maxAssignments'],
            ]);
        }

        $validation = $this->validateNode($expression, 'expression');
        $domainValidation = $this->validateDomains($domains);
        $issues = array_merge($validation['issues'], $domainValidation['issues']);
        if (!$validation['valid'] || !$domainValidation['valid']) {
            return $this->result('REJECTED', 'INVALID_INPUT', 0, null, false, $issues);
        }

        $variables = array_values(array_unique(array_merge(
            $this->variablesIn($expression),
            array_keys($domains)
        )));
        foreach ($this->variablesIn($expression) as $variable) {
            if (!array_key_exists($variable, $domains)) {
                $issues[] = ['code' => 'VARIABLE_DOMAIN_MISSING', 'path' => 'domains.' . $variable];
            }
        }
        if ($issues !== []) {
            return $this->result('UNKNOWN', 'INCOMPLETE_DOMAIN_DECLARATION', 0, null, false, $issues);
        }

        $allClosed = true;
        foreach ($variables as $variable) {
            if (($domains[$variable]['closed'] ?? false) !== true) $allClosed = false;
        }

        $assignmentCount = 1;
        foreach ($variables as $variable) {
            $count = count($domains[$variable]['values']);
            if ($count === 0) {
                return $this->result(
                    $allClosed ? 'UNSATISFIABLE' : 'UNKNOWN',
                    $allClosed ? 'EMPTY_CLOSED_DOMAIN' : 'EMPTY_OPEN_DOMAIN',
                    0, null, $allClosed, []
                );
            }
            if ($assignmentCount > intdiv($maxAssignments, $count)) {
                return $this->result('UNKNOWN', 'ASSIGNMENT_BUDGET_EXCEEDED', 0, null, false, []);
            }
            $assignmentCount *= $count;
        }

        $checked = 0;
        $unknownSeen = false;
        $witness = null;
        $this->enumerate($variables, $domains, 0, [], function (array $assignment) use (
            $expression, &$checked, &$unknownSeen, &$witness
        ): bool {
            $checked++;
            $value = $this->evaluate($expression, $assignment);
            if ($value === true) {
                $witness = $assignment;
                return false;
            }
            if ($value === null) $unknownSeen = true;
            return true;
        });

        if ($witness !== null) {
            return $this->result('SATISFIABLE', 'SATISFYING_ASSIGNMENT_FOUND', $checked, $witness, false, []);
        }
        if (!$allClosed) {
            return $this->result('UNKNOWN', 'DOMAINS_NOT_DECLARED_CLOSED', $checked, null, false, []);
        }
        if ($unknownSeen) {
            return $this->result('UNKNOWN', 'EVALUATION_CONTAINED_UNKNOWN', $checked, null, false, []);
        }
        return $this->result('UNSATISFIABLE', 'EXHAUSTIVE_CLOSED_DOMAIN_SEARCH', $checked, null, true, []);
    }

    /** Evaluate one expression against a partial context using strong Kleene logic. */
    public function evaluateContext(array $expression, array $context): array
    {
        $validation = $this->validateNode($expression, 'expression');
        if (!$validation['valid']) {
            return ['status' => 'REJECTED', 'value' => null, 'issues' => $validation['issues']];
        }
        $value = $this->evaluate($expression, $context);
        return [
            'status' => $value === true ? 'TRUE' : ($value === false ? 'FALSE' : 'UNKNOWN'),
            'value' => $value,
            'context_keys' => array_values(array_filter(array_keys($context), 'is_string')),
            'expression_mutated' => false,
        ];
    }

    private function result(
        string $status,
        string $reason,
        int $checked,
        ?array $witness,
        bool $exhaustiveProof,
        array $issues
    ): array {
        return [
            'schema_id' => 'ithink.formal-condition-solver-result',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'status' => $status,
            'reason' => $reason,
            'assignments_checked' => $checked,
            'satisfying_assignment' => $witness,
            'exhaustive_closed_domain_proof' => $exhaustiveProof,
            'input_issues' => $issues,
            'scientific_truth_established' => false,
            'proof_scope' => 'DECLARED_FINITE_DOMAINS_AND_SUPPORTED_AST_OPERATORS_ONLY',
        ];
    }

    private function validateDomains(array $domains): array
    {
        $issues = [];
        foreach ($domains as $name => $definition) {
            if (!is_string($name) || trim($name) === '' || !is_array($definition)
                || !isset($definition['values']) || !is_array($definition['values'])
                || !array_key_exists('closed', $definition) || !is_bool($definition['closed'])) {
                $issues[] = ['code' => 'DOMAIN_DEFINITION_INVALID', 'path' => 'domains.' . (string) $name];
                continue;
            }
            foreach ($definition['values'] as $index => $value) {
                if (!$this->isScalarValue($value)) {
                    $issues[] = ['code' => 'DOMAIN_VALUE_NOT_SCALAR', 'path' => 'domains.' . $name . '.values.' . $index];
                }
            }
        }
        return ['valid' => $issues === [], 'issues' => $issues];
    }

    private function validateNode(array $node, string $path): array
    {
        $issues = [];
        if (array_key_exists('bool', $node)) {
            if (!is_bool($node['bool']) || count($node) !== 1) $issues[] = ['code' => 'BOOLEAN_NODE_INVALID', 'path' => $path];
            return ['valid' => $issues === [], 'issues' => $issues];
        }
        if (array_key_exists('var', $node)) {
            if (!is_string($node['var']) || trim($node['var']) === '' || count($node) !== 1) {
                $issues[] = ['code' => 'VARIABLE_NODE_INVALID', 'path' => $path];
            }
            return ['valid' => $issues === [], 'issues' => $issues];
        }
        if (array_key_exists('value', $node)) {
            if (!$this->isScalarValue($node['value']) || count($node) !== 1) {
                $issues[] = ['code' => 'LITERAL_NODE_INVALID', 'path' => $path];
            }
            return ['valid' => $issues === [], 'issues' => $issues];
        }
        $op = $node['op'] ?? null;
        if ($op === 'and' || $op === 'or') {
            if (!is_array($node['args'] ?? null) || $node['args'] === []) {
                $issues[] = ['code' => 'LOGICAL_ARGUMENTS_INVALID', 'path' => $path . '.args'];
            } else {
                foreach ($node['args'] as $i => $child) {
                    if (!is_array($child)) $issues[] = ['code' => 'AST_CHILD_INVALID', 'path' => $path . '.args.' . $i];
                    else array_push($issues, ...$this->validateNode($child, $path . '.args.' . $i)['issues']);
                }
            }
        } elseif ($op === 'not') {
            if (!is_array($node['arg'] ?? null)) $issues[] = ['code' => 'NOT_ARGUMENT_INVALID', 'path' => $path . '.arg'];
            else array_push($issues, ...$this->validateNode($node['arg'], $path . '.arg')['issues']);
        } elseif ($op === 'exists') {
            if (!is_string($node['var'] ?? null) || trim($node['var']) === '') {
                $issues[] = ['code' => 'EXISTS_VARIABLE_INVALID', 'path' => $path . '.var'];
            }
        } elseif ($op === 'compare') {
            if (!in_array($node['operator'] ?? null, self::COMPARISONS, true)
                || !is_array($node['left'] ?? null) || !is_array($node['right'] ?? null)) {
                $issues[] = ['code' => 'COMPARISON_NODE_INVALID', 'path' => $path];
            } else {
                array_push($issues, ...$this->validateNode($node['left'], $path . '.left')['issues']);
                array_push($issues, ...$this->validateNode($node['right'], $path . '.right')['issues']);
            }
        } else {
            $issues[] = ['code' => 'AST_OPERATOR_UNSUPPORTED', 'path' => $path . '.op'];
        }
        return ['valid' => $issues === [], 'issues' => $issues];
    }

    private function evaluate(array $node, array $context): ?bool
    {
        if (array_key_exists('bool', $node)) return $node['bool'];
        if (array_key_exists('var', $node)) return array_key_exists($node['var'], $context) ? null : null;
        if (array_key_exists('value', $node) || array_key_exists('set', $node)) return null;
        $op = $node['op'];
        if ($op === 'exists') return array_key_exists($node['var'], $context);
        if ($op === 'not') {
            $value = $this->evaluate($node['arg'], $context);
            return $value === null ? null : !$value;
        }
        if ($op === 'and' || $op === 'or') {
            $unknown = false;
            foreach ($node['args'] as $child) {
                $value = $this->evaluate($child, $context);
                if ($op === 'and' && $value === false) return false;
                if ($op === 'or' && $value === true) return true;
                if ($value === null) $unknown = true;
            }
            if ($unknown) return null;
            return $op === 'and';
        }
        if ($op === 'compare') {
            $left = $this->resolveOperand($node['left'], $context);
            $right = $this->resolveOperand($node['right'], $context);
            if (!$left['known'] || !$right['known']) return null;
            $a = $left['value']; $b = $right['value'];
            return match ($node['operator']) {
                'eq' => get_debug_type($a) === get_debug_type($b) && $a === $b,
                'neq' => !(get_debug_type($a) === get_debug_type($b) && $a === $b),
                'gt' => $this->numericPair($a, $b) ? $a > $b : null,
                'gte' => $this->numericPair($a, $b) ? $a >= $b : null,
                'lt' => $this->numericPair($a, $b) ? $a < $b : null,
                'lte' => $this->numericPair($a, $b) ? $a <= $b : null,
                'in' => is_array($b) ? in_array($a, $b, true) : null,
                'not_in' => is_array($b) ? !in_array($a, $b, true) : null,
                default => null,
            };
        }
        return null;
    }

    private function resolveOperand(array $node, array $context): array
    {
        if (array_key_exists('value', $node)) return ['known' => true, 'value' => $node['value']];\n        if (array_key_exists('set', $node)) return ['known' => true, 'value' => $node['set']];
        if (array_key_exists('var', $node) && array_key_exists($node['var'], $context)) {
            return ['known' => true, 'value' => $context[$node['var']]];
        }
        return ['known' => false, 'value' => null];
    }

    private function enumerate(array $variables, array $domains, int $index, array $assignment, callable $visit): bool
    {
        if ($index >= count($variables)) return $visit($assignment);
        $variable = $variables[$index];
        foreach ($domains[$variable]['values'] as $value) {
            $next = $assignment;
            $next[$variable] = $value;
            if (!$this->enumerate($variables, $domains, $index + 1, $next, $visit)) return false;
        }
        return true;
    }

    private function variablesIn(array $node): array
    {
        if (isset($node['var']) && is_string($node['var'])) return [$node['var']];
        $found = [];
        if (isset($node['left']) && is_array($node['left'])) $found = array_merge($found, $this->variablesIn($node['left']));
        if (isset($node['right']) && is_array($node['right'])) $found = array_merge($found, $this->variablesIn($node['right']));
        if (isset($node['arg']) && is_array($node['arg'])) $found = array_merge($found, $this->variablesIn($node['arg']));
        if (isset($node['args']) && is_array($node['args'])) {
            foreach ($node['args'] as $child) if (is_array($child)) $found = array_merge($found, $this->variablesIn($child));
        }
        return array_values(array_unique($found));
    }

    private function numericPair(mixed $a, mixed $b): bool
    {
        return (is_int($a) || is_float($a)) && (is_int($b) || is_float($b));
    }

    private function isScalarValue(mixed $value): bool
    {
        return is_null($value) || is_bool($value) || is_int($value) || is_float($value) || is_string($value);
    }
}
