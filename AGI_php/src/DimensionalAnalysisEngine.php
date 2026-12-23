<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.15 — dimensional consistency for bounded measurement-model ASTs.
 * Dimensions are seven-component SI exponent vectors: L, M, T, I, Theta, N, J.
 * No unit conversion is performed; unit labels are declarations supplied by callers.
 */
final class DimensionalAnalysisEngine
{
    public const VERSION = 'AL-186.15-PHP-0.1.0';
    private const BASES = ['L', 'M', 'T', 'I', 'Theta', 'N', 'J'];
    private const EPSILON = 1.0e-10;

    /** @param array<string,mixed> $model */
    public function analyze(array $model): array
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
        $variableDimensions = [];
        $variableUnits = [];
        foreach ($variables as $i => $variable) {
            $path = 'variables.' . $i;
            if (!is_array($variable)) {
                $issues[] = $this->issue('VARIABLE_DECLARATION_INVALID', $path);
                continue;
            }
            $name = $variable['name'] ?? null;
            $unit = $variable['unit'] ?? null;
            if (!is_string($name) || trim($name) === '' || array_key_exists($name, $variableDimensions)) {
                $issues[] = $this->issue('VARIABLE_NAME_INVALID_OR_DUPLICATE', $path . '.name');
                continue;
            }
            if (!is_string($unit) || trim($unit) === '') {
                $issues[] = $this->issue('UNIT_LABEL_MISSING', $path . '.unit');
            }
            $dimension = $this->normalizeDimension($variable['dimension'] ?? null, $path . '.dimension', $issues);
            if ($dimension !== null) {
                $variableDimensions[$name] = $dimension;
                $variableUnits[$name] = is_string($unit) ? $unit : null;
            }
        }
        if (!is_array($expression)) {
            $issues[] = $this->issue('EXPRESSION_INVALID', 'expression');
        }
        if ($issues !== []) {
            return $this->report('INVALID', $modelId, $issues, $warnings, null);
        }

        $derived = $this->infer($expression, $variableDimensions, 'expression', $issues, 0);
        if ($issues !== [] || $derived === null) {
            return $this->report('INVALID', $modelId, $issues, $warnings, null);
        }
        $outputDimension = $derived;
        if (isset($model['declared_output_dimension'])) {
            $declaredOutput = $this->normalizeDimension($model['declared_output_dimension'], 'declared_output_dimension', $issues);
            if ($declaredOutput !== null && !$this->same($declaredOutput, $outputDimension)) {
                $issues[] = $this->issue('OUTPUT_DIMENSION_MISMATCH', 'declared_output_dimension');
            }
        }
        $derivatives = [];
        foreach ($variableDimensions as $name => $inputDimension) {
            $derivatives[$name] = $this->subtract($outputDimension, $inputDimension);
        }

        $covariance = $model['covariance_dimensions'] ?? null;
        $covarianceReport = null;
        if ($covariance !== null) {
            $covarianceReport = $this->validateCovarianceDimensions($covariance, array_keys($variableDimensions), $variableDimensions, $issues);
        }
        $budget = $model['uncertainty_budget'] ?? null;
        $budgetReport = null;
        if ($budget !== null) {
            $budgetReport = $this->validateBudget($budget, $variableDimensions, $outputDimension, $issues);
        }
        if ($issues !== []) {
            return $this->report('INVALID', $modelId, $issues, $warnings, [
                'expression_dimension' => $outputDimension,
                'variable_dimensions' => $variableDimensions,
                'sensitivity_dimensions' => $derivatives,
            ]);
        }
        $result = [
            'variable_order' => array_keys($variableDimensions),
            'variable_units' => $variableUnits,
            'variable_dimensions' => $variableDimensions,
            'expression_dimension' => $outputDimension,
            'sensitivity_dimensions' => $derivatives,
            'covariance_dimension_report' => $covarianceReport,
            'uncertainty_budget_report' => $budgetReport,
        ];
        return $this->report('DIMENSIONALLY_CONSISTENT', $modelId, [], $warnings, $result);
    }

    private function infer(array $node, array $variables, string $path, array &$issues, int $depth): ?array
    {
        if ($depth > 128) {
            $issues[] = $this->issue('AST_DEPTH_EXCEEDED', $path);
            return null;
        }
        $op = $node['op'] ?? null;
        if (!is_string($op)) {
            $issues[] = $this->issue('OPERATOR_MISSING', $path . '.op');
            return null;
        }
        if ($op === 'const') {
            if (!$this->finite($node['value'] ?? null)) {
                $issues[] = $this->issue('CONSTANT_NOT_FINITE', $path . '.value');
                return null;
            }
            if (isset($node['dimension'])) {
                return $this->normalizeDimension($node['dimension'], $path . '.dimension', $issues);
            }
            return $this->zero();
        }
        if ($op === 'var') {
            $name = $node['name'] ?? null;
            if (!is_string($name) || !array_key_exists($name, $variables)) {
                $issues[] = $this->issue('UNKNOWN_VARIABLE', $path . '.name');
                return null;
            }
            return $variables[$name];
        }
        $arity = ['neg' => 1, 'add' => 2, 'sub' => 2, 'mul' => 2, 'div' => 2, 'pow' => 2, 'exp' => 1, 'ln' => 1, 'sin' => 1, 'cos' => 1, 'sqrt' => 1];
        if (!isset($arity[$op])) {
            $issues[] = $this->issue('OPERATOR_NOT_SUPPORTED', $path . '.op');
            return null;
        }
        $args = $node['args'] ?? null;
        if (!is_array($args) || !array_is_list($args) || count($args) !== $arity[$op]) {
            $issues[] = $this->issue('OPERATOR_ARITY_INVALID', $path . '.args');
            return null;
        }
        $a = is_array($args[0]) ? $this->infer($args[0], $variables, $path . '.args.0', $issues, $depth + 1) : null;
        if ($a === null) {
            if (!is_array($args[0])) $issues[] = $this->issue('AST_CHILD_INVALID', $path . '.args.0');
            return null;
        }
        if ($op === 'neg') return $a;
        if (in_array($op, ['exp', 'ln', 'sin', 'cos'], true)) {
            if (!$this->isDimensionless($a)) {
                $issues[] = $this->issue('TRANSCENDENTAL_ARGUMENT_NOT_DIMENSIONLESS', $path . '.args.0');
                return null;
            }
            return $this->zero();
        }
        if ($op === 'sqrt') return $this->scale($a, 0.5);
        if (!is_array($args[1])) {
            $issues[] = $this->issue('AST_CHILD_INVALID', $path . '.args.1');
            return null;
        }
        $b = $this->infer($args[1], $variables, $path . '.args.1', $issues, $depth + 1);
        if ($b === null) return null;
        if ($op === 'add' || $op === 'sub') {
            if (!$this->same($a, $b)) {
                $issues[] = $this->issue('ADDITION_SUBTRACTION_DIMENSION_MISMATCH', $path);
                return null;
            }
            return $a;
        }
        if ($op === 'mul') return $this->add($a, $b);
        if ($op === 'div') return $this->subtract($a, $b);
        if ($op === 'pow') {
            if (($args[1]['op'] ?? null) !== 'const' || !$this->finite($args[1]['value'] ?? null)) {
                $issues[] = $this->issue('POWER_EXPONENT_MUST_BE_FINITE_CONSTANT', $path . '.args.1');
                return null;
            }
            if (isset($args[1]['dimension'])) {
                $exponentDimension = $this->normalizeDimension($args[1]['dimension'], $path . '.args.1.dimension', $issues);
                if ($exponentDimension !== null && !$this->isDimensionless($exponentDimension)) {
                    $issues[] = $this->issue('POWER_EXPONENT_NOT_DIMENSIONLESS', $path . '.args.1.dimension');
                    return null;
                }
            }
            return $this->scale($a, (float) $args[1]['value']);
        }
        $issues[] = $this->issue('OPERATOR_NOT_SUPPORTED', $path . '.op');
        return null;
    }

    private function validateCovarianceDimensions(mixed $matrix, array $order, array $dimensions, array &$issues): array
    {
        $n = count($order);
        if (!is_array($matrix) || !array_is_list($matrix) || count($matrix) !== $n) {
            $issues[] = $this->issue('COVARIANCE_DIMENSION_MATRIX_SHAPE_INVALID', 'covariance_dimensions');
            return ['status' => 'INVALID'];
        }
        $checked = [];
        foreach ($matrix as $i => $row) {
            if (!is_array($row) || !array_is_list($row) || count($row) !== $n) {
                $issues[] = $this->issue('COVARIANCE_DIMENSION_ROW_INVALID', 'covariance_dimensions.' . $i);
                continue;
            }
            foreach ($row as $j => $entry) {
                $actual = $this->normalizeDimension($entry, 'covariance_dimensions.' . $i . '.' . $j, $issues);
                if ($actual === null) continue;
                $expected = $this->add($dimensions[$order[$i]], $dimensions[$order[$j]]);
                if (!$this->same($actual, $expected)) {
                    $issues[] = $this->issue('COVARIANCE_DIMENSION_MISMATCH', 'covariance_dimensions.' . $i . '.' . $j);
                }
                $checked[$i][$j] = ['expected' => $expected, 'declared' => $actual];
            }
        }
        return ['status' => 'CHECKED', 'variable_order' => $order, 'entries' => $checked];
    }

    private function validateBudget(mixed $budget, array $variables, array $output, array &$issues): array
    {
        if (!is_array($budget) || !array_is_list($budget)) {
            $issues[] = $this->issue('UNCERTAINTY_BUDGET_INVALID', 'uncertainty_budget');
            return ['status' => 'INVALID'];
        }
        $entries = [];
        foreach ($budget as $i => $entry) {
            $path = 'uncertainty_budget.' . $i;
            if (!is_array($entry) || !is_string($entry['variable'] ?? null) || !array_key_exists($entry['variable'], $variables)) {
                $issues[] = $this->issue('UNCERTAINTY_BUDGET_VARIABLE_INVALID', $path . '.variable');
                continue;
            }
            $varianceDimension = $this->normalizeDimension($entry['variance_dimension'] ?? null, $path . '.variance_dimension', $issues);
            if ($varianceDimension === null) continue;
            $name = $entry['variable'];
            $expected = $this->scale($variables[$name], 2.0);
            if (!$this->same($varianceDimension, $expected)) {
                $issues[] = $this->issue('VARIANCE_DIMENSION_MISMATCH', $path . '.variance_dimension');
            }
            $contribution = $this->normalizeDimension($entry['contribution_dimension'] ?? null, $path . '.contribution_dimension', $issues);
            if ($contribution !== null && !$this->same($contribution, $this->scale($output, 2.0))) {
                $issues[] = $this->issue('UNCERTAINTY_CONTRIBUTION_DIMENSION_MISMATCH', $path . '.contribution_dimension');
            }
            $entries[] = ['variable' => $name, 'expected_variance_dimension' => $expected, 'expected_contribution_dimension' => $this->scale($output, 2.0)];
        }
        return ['status' => 'CHECKED', 'entries' => $entries];
    }

    private function normalizeDimension(mixed $dimension, string $path, array &$issues): ?array
    {
        if (!is_array($dimension)) {
            $issues[] = $this->issue('DIMENSION_VECTOR_INVALID', $path);
            return null;
        }
        $normalized = [];
        foreach (self::BASES as $base) {
            $value = $dimension[$base] ?? 0;
            if (!$this->finite($value)) {
                $issues[] = $this->issue('DIMENSION_EXPONENT_INVALID', $path . '.' . $base);
                return null;
            }
            $normalized[$base] = abs((float) $value) < self::EPSILON ? 0.0 : (float) $value;
        }
        foreach ($dimension as $key => $_) {
            if (!in_array($key, self::BASES, true)) {
                $issues[] = $this->issue('UNKNOWN_BASE_DIMENSION', $path . '.' . (string) $key);
                return null;
            }
        }
        return $normalized;
    }

    private function zero(): array { return array_fill_keys(self::BASES, 0.0); }
    private function add(array $a, array $b): array { $r = []; foreach (self::BASES as $k) $r[$k] = $a[$k] + $b[$k]; return $r; }
    private function subtract(array $a, array $b): array { $r = []; foreach (self::BASES as $k) $r[$k] = $a[$k] - $b[$k]; return $r; }
    private function scale(array $a, float $factor): array { $r = []; foreach (self::BASES as $k) $r[$k] = $a[$k] * $factor; return $r; }
    private function same(array $a, array $b): bool { foreach (self::BASES as $k) if (abs($a[$k] - $b[$k]) > self::EPSILON) return false; return true; }
    private function isDimensionless(array $a): bool { return $this->same($a, $this->zero()); }
    private function finite(mixed $v): bool { return (is_int($v) || is_float($v)) && is_finite((float) $v); }
    private function issue(string $code, string $path): array { return ['code' => $code, 'path' => $path]; }

    private function report(string $status, mixed $modelId, array $issues, array $warnings, ?array $result): array
    {
        return [
            'schema_id' => 'ithink.dimensional-analysis-report',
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
                'base_si_dimension_exponents_checked' => true,
                'unit_conversion_performed' => false,
                'unit_labels_authenticated' => false,
                'physical_model_correctness_established' => false,
                'measurement_uncertainty_validated' => false,
            ],
            'limitations' => [
                'Dimension vectors are caller declarations; the engine does not authenticate unit labels or source measurements.',
                'No unit conversion, scale-factor conversion or offset-unit semantics are implemented.',
                'The engine uses floating-point exponents and a documented comparison tolerance.',
                'The supported AST is bounded and does not include conditionals, piecewise functions or arbitrary code.',
                'Dimensional consistency is necessary for many physical equations but does not prove physical correctness.',
            ],
        ];
    }
}
