<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.14 — symbolic sensitivity analysis for a bounded expression AST.
 *
 * Expressions are data, never PHP source. No eval(), dynamic function call,
 * external package, implicit variable lookup or arbitrary callback is used.
 */
final class MeasurementModelSensitivityAnalyzer
{
    public const VERSION = 'AL-186.14-PHP-0.1.0';

    /**
     * @param array<string,mixed> $model
     * @param array<string,int|float> $point
     * @param array<string,mixed> $options
     * @return array<string,mixed>
     */
    public function analyze(array $model, array $point, array $options = []): array
    {
        $issues = [];
        $warnings = [];
        $modelId = $model['model_id'] ?? null;
        $variables = $model['variables'] ?? null;
        $expression = $model['expression'] ?? null;
        if (!is_string($modelId) || trim($modelId) === '') {
            $issues[] = $this->issue('MODEL_ID_INVALID', 'model_id');
        }
        if (!is_array($variables) || !array_is_list($variables) || $variables === []) {
            $issues[] = $this->issue('VARIABLES_INVALID', 'variables');
            $variables = [];
        }
        $declared = [];
        foreach ($variables as $i => $name) {
            if (!is_string($name) || trim($name) === '' || isset($declared[$name])) {
                $issues[] = $this->issue('VARIABLE_NAME_INVALID_OR_DUPLICATE', 'variables.' . $i);
            } else {
                $declared[$name] = true;
            }
        }
        if (!is_array($point)) {
            $issues[] = $this->issue('EVALUATION_POINT_INVALID', 'point');
            $point = [];
        }
        foreach ($variables as $name) {
            if (is_string($name) && (!array_key_exists($name, $point) || !$this->finite($point[$name] ?? null))) {
                $issues[] = $this->issue('VARIABLE_VALUE_MISSING_OR_NOT_FINITE', 'point.' . $name);
            }
        }
        foreach ($point as $name => $value) {
            if (!isset($declared[$name])) {
                $issues[] = $this->issue('UNDECLARED_POINT_VARIABLE', 'point.' . (string) $name);
            } elseif (!$this->finite($value)) {
                $issues[] = $this->issue('VARIABLE_VALUE_MISSING_OR_NOT_FINITE', 'point.' . (string) $name);
            }
        }
        if (!is_array($expression)) {
            $issues[] = $this->issue('EXPRESSION_INVALID', 'expression');
        }
        $astIssues = [];
        if (is_array($expression)) {
            $this->validateAst($expression, 'expression', $declared, $astIssues, 0);
            $issues = array_merge($issues, $astIssues);
        }
        $absTol = $options['absolute_tolerance'] ?? 1.0e-7;
        $relTol = $options['relative_tolerance'] ?? 1.0e-5;
        if (!$this->finite($absTol) || $absTol < 0) {
            $issues[] = $this->issue('ABSOLUTE_TOLERANCE_INVALID', 'options.absolute_tolerance');
        }
        if (!$this->finite($relTol) || $relTol < 0) {
            $issues[] = $this->issue('RELATIVE_TOLERANCE_INVALID', 'options.relative_tolerance');
        }
        if ($issues !== []) {
            return $this->report('INVALID', $modelId, $issues, $warnings, null);
        }

        $evaluationIssues = [];
        $value = $this->evaluate($expression, $point, $evaluationIssues, 'expression');
        if ($evaluationIssues !== [] || $value === null || !is_finite($value)) {
            return $this->report('INDETERMINATE', $modelId, $evaluationIssues ?: [$this->issue('MODEL_VALUE_NOT_FINITE', 'expression')], $warnings, null);
        }

        $sensitivities = [];
        $verifiedCount = 0;
        $mismatchCount = 0;
        $unavailableCount = 0;
        foreach ($variables as $name) {
            $derivativeAst = $this->differentiate($expression, $name);
            if ($derivativeAst === null) {
                $issues[] = $this->issue('DERIVATIVE_UNSUPPORTED', 'expression');
                continue;
            }
            $analyticIssues = [];
            $analytic = $this->evaluate($derivativeAst, $point, $analyticIssues, 'derivative.' . $name);
            if ($analyticIssues !== [] || $analytic === null || !is_finite($analytic)) {
                $sensitivities[$name] = ['status' => 'INDETERMINATE', 'analytic' => null, 'numeric' => null];
                $unavailableCount++;
                continue;
            }
            $x = (float) $point[$name];
            $step = $options['finite_difference_step'] ?? (pow(PHP_FLOAT_EPSILON, 1.0 / 3.0) * max(1.0, abs($x)));
            if (!$this->finite($step) || $step <= 0) {
                $issues[] = $this->issue('FINITE_DIFFERENCE_STEP_INVALID', 'options.finite_difference_step');
                continue;
            }
            $plus = $point;
            $minus = $point;
            $plus[$name] = $x + (float) $step;
            $minus[$name] = $x - (float) $step;
            $plusIssues = [];
            $minusIssues = [];
            $fPlus = $this->evaluate($expression, $plus, $plusIssues, 'finite_difference.plus.' . $name);
            $fMinus = $this->evaluate($expression, $minus, $minusIssues, 'finite_difference.minus.' . $name);
            if ($plusIssues !== [] || $minusIssues !== [] || $fPlus === null || $fMinus === null) {
                $sensitivities[$name] = ['status' => 'INDETERMINATE', 'analytic' => $analytic, 'numeric' => null];
                $unavailableCount++;
                continue;
            }
            $numeric = ($fPlus - $fMinus) / (2.0 * (float) $step);
            $difference = abs($analytic - $numeric);
            $allowed = (float) $absTol + (float) $relTol * max(abs($analytic), abs($numeric));
            $matches = is_finite($numeric) && $difference <= $allowed;
            $sensitivities[$name] = [
                'status' => $matches ? 'VERIFIED_WITHIN_TOLERANCE' : 'MISMATCH',
                'analytic' => $analytic,
                'numeric_central_difference' => $numeric,
                'absolute_difference' => $difference,
                'allowed_difference' => $allowed,
                'finite_difference_step' => (float) $step,
                'derivative_expression' => $derivativeAst,
            ];
            if ($matches) {
                $verifiedCount++;
            } else {
                $mismatchCount++;
            }
        }
        if ($issues !== []) {
            return $this->report('INVALID', $modelId, $issues, $warnings, null);
        }
        $status = $mismatchCount > 0 ? 'MISMATCH' : (($unavailableCount > 0 || $verifiedCount !== count($variables)) ? 'INDETERMINATE' : 'VERIFIED');
        $details = [
            'model_value' => $value,
            'evaluation_point' => $point,
            'variable_order' => $variables,
            'sensitivities' => $sensitivities,
            'verified_count' => $verifiedCount,
            'mismatch_count' => $mismatchCount,
            'unavailable_count' => $unavailableCount,
            'verification_method' => 'symbolic_forward_derivative_compared_with_central_finite_difference',
            'absolute_tolerance' => (float) $absTol,
            'relative_tolerance' => (float) $relTol,
        ];
        return $this->report($status, $modelId, $issues, $warnings, $details);
    }

    private function validateAst(array $node, string $path, array $declared, array &$issues, int $depth): void
    {
        if ($depth > 128) {
            $issues[] = $this->issue('EXPRESSION_DEPTH_EXCEEDED', $path);
            return;
        }
        $op = $node['op'] ?? null;
        if (!is_string($op)) {
            $issues[] = $this->issue('EXPRESSION_OPERATOR_MISSING', $path . '.op');
            return;
        }
        if ($op === 'const') {
            if (!$this->finite($node['value'] ?? null)) {
                $issues[] = $this->issue('CONSTANT_NOT_FINITE', $path . '.value');
            }
            return;
        }
        if ($op === 'var') {
            $name = $node['name'] ?? null;
            if (!is_string($name) || !isset($declared[$name])) {
                $issues[] = $this->issue('UNKNOWN_VARIABLE', $path . '.name');
            }
            return;
        }
        $arity = ['neg' => 1, 'add' => 2, 'sub' => 2, 'mul' => 2, 'div' => 2, 'pow' => 2, 'exp' => 1, 'ln' => 1, 'sin' => 1, 'cos' => 1, 'sqrt' => 1];
        if (!isset($arity[$op])) {
            $issues[] = $this->issue('OPERATOR_NOT_SUPPORTED', $path . '.op');
            return;
        }
        $args = $node['args'] ?? null;
        if (!is_array($args) || !array_is_list($args) || count($args) !== $arity[$op]) {
            $issues[] = $this->issue('OPERATOR_ARITY_INVALID', $path . '.args');
            return;
        }
        foreach ($args as $i => $child) {
            if (!is_array($child)) {
                $issues[] = $this->issue('AST_CHILD_INVALID', $path . '.args.' . $i);
            } else {
                $this->validateAst($child, $path . '.args.' . $i, $declared, $issues, $depth + 1);
            }
        }
        if ($op === 'pow' && isset($args[1]) && is_array($args[1]) && (($args[1]['op'] ?? null) !== 'const')) {
            $issues[] = $this->issue('POWER_EXPONENT_MUST_BE_CONSTANT', $path . '.args.1');
        }
    }

    private function evaluate(array $node, array $point, array &$issues, string $path): ?float
    {
        $op = $node['op'] ?? '';
        if ($op === 'const') return (float) $node['value'];
        if ($op === 'var') return (float) $point[$node['name']];
        $args = $node['args'] ?? [];
        $a = $this->evaluate($args[0], $point, $issues, $path . '.0');
        if ($a === null) return null;
        if ($op === 'neg') return -$a;
        if ($op === 'exp') $v = exp($a);
        elseif ($op === 'ln') {
            if ($a <= 0) { $issues[] = $this->issue('LOG_DOMAIN_ERROR', $path); return null; }
            $v = log($a);
        } elseif ($op === 'sin') $v = sin($a);
        elseif ($op === 'cos') $v = cos($a);
        elseif ($op === 'sqrt') {
            if ($a < 0) { $issues[] = $this->issue('SQRT_DOMAIN_ERROR', $path); return null; }
            $v = sqrt($a);
        } else {
            $b = $this->evaluate($args[1], $point, $issues, $path . '.1');
            if ($b === null) return null;
            if ($op === 'add') $v = $a + $b;
            elseif ($op === 'sub') $v = $a - $b;
            elseif ($op === 'mul') $v = $a * $b;
            elseif ($op === 'div') {
                if ($b == 0.0) { $issues[] = $this->issue('DIVISION_BY_ZERO', $path); return null; }
                $v = $a / $b;
            } elseif ($op === 'pow') {
                $v = $a ** $b;
            } else { $issues[] = $this->issue('OPERATOR_NOT_SUPPORTED', $path); return null; }
        }
        if (!is_finite($v)) { $issues[] = $this->issue('EVALUATION_NOT_FINITE', $path); return null; }
        return $v;
    }

    private function differentiate(array $node, string $variable): ?array
    {
        $op = $node['op'] ?? '';
        if ($op === 'const') return $this->constant(0.0);
        if ($op === 'var') return $this->constant(($node['name'] ?? null) === $variable ? 1.0 : 0.0);
        $a = $node['args'][0] ?? null;
        $b = $node['args'][1] ?? null;
        if (!is_array($a)) return null;
        $da = $this->differentiate($a, $variable);
        if ($da === null) return null;
        if ($op === 'neg') return $this->unary('neg', $da);
        if ($op === 'exp') return $this->binary('mul', $this->unary('exp', $a), $da);
        if ($op === 'ln') return $this->binary('div', $da, $a);
        if ($op === 'sin') return $this->binary('mul', $this->unary('cos', $a), $da);
        if ($op === 'cos') return $this->binary('mul', $this->unary('neg', $this->unary('sin', $a)), $da);
        if ($op === 'sqrt') return $this->binary('div', $da, $this->binary('mul', $this->constant(2.0), $this->unary('sqrt', $a)));
        if (!is_array($b)) return null;
        $db = $this->differentiate($b, $variable);
        if ($db === null) return null;
        if ($op === 'add') return $this->binary('add', $da, $db);
        if ($op === 'sub') return $this->binary('sub', $da, $db);
        if ($op === 'mul') return $this->binary('add', $this->binary('mul', $da, $b), $this->binary('mul', $a, $db));
        if ($op === 'div') return $this->binary('div', $this->binary('sub', $this->binary('mul', $da, $b), $this->binary('mul', $a, $db)), $this->binary('pow', $b, $this->constant(2.0)));
        if ($op === 'pow' && ($b['op'] ?? null) === 'const') {
            $power = (float) $b['value'];
            return $this->binary('mul', $this->binary('mul', $this->constant($power), $this->binary('pow', $a, $this->constant($power - 1.0))), $da);
        }
        return null;
    }

    private function constant(float $value): array { return ['op' => 'const', 'value' => $value]; }
    private function unary(string $op, array $a): array { return ['op' => $op, 'args' => [$a]]; }
    private function binary(string $op, array $a, array $b): array { return ['op' => $op, 'args' => [$a, $b]]; }
    private function finite(mixed $v): bool { return (is_int($v) || is_float($v)) && is_finite((float) $v); }
    private function issue(string $code, string $path): array { return ['code' => $code, 'path' => $path]; }

    private function report(string $status, mixed $modelId, array $issues, array $warnings, ?array $result): array
    {
        return [
            'schema_id' => 'ithink.measurement-model-sensitivity-report',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'model_id' => $modelId,
            'status' => $status,
            'issue_count' => count($issues),
            'warning_count' => count($warnings),
            'issues' => $issues,
            'warnings' => $warnings,
            'result' => $result,
            'claims' => [
                'symbolic_derivatives_computed' => $result !== null,
                'numerical_cross_check_performed' => $result !== null,
                'independent_implementation_used' => false,
                'formal_proof_of_derivative_correctness' => false,
                'dimensional_analysis_performed' => false,
                'global_model_validity_established' => false,
            ],
            'limitations' => [
                'Only the documented bounded AST operators are supported; arbitrary source code is never evaluated.',
                'Central finite differences are a numerical cross-check, not an independent proof and may be unstable near singularities or boundaries.',
                'Power expressions require a constant exponent; non-integer powers require a positive base for real-valued evaluation.',
                'The analyzer computes local sensitivities at one supplied point, not global bounds or a complete uncertainty model.',
                'Units are not parsed and dimensional consistency is not established.',
                'Symbolic derivative trees are not algebraically simplified and may grow substantially for large expressions.',
            ],
        ];
    }
}
