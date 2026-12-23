<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.13 — first-order uncertainty propagation for an explicit measurement model.
 *
 * Computes u_c^2(y) = J U J^T from caller-supplied sensitivity coefficients
 * and an input covariance matrix. No sensitivities are inferred and no
 * covariance is silently assumed to be zero.
 *
 * This component is a deterministic calculator, not a metrology certificate.
 */
final class CalibrationUncertaintyPropagationEngine
{
    public const VERSION = 'AL-186.13-PHP-0.1.0';

    /**
     * @param array<string,mixed> $model
     * Required: model_id, output_unit, input_quantities[].
     * Each input quantity: quantity_id, value, unit, sensitivity_coefficient.
     * @param array<int,array<int,int|float>> $covarianceMatrix
     * @param array<string,mixed> $options Optional coverage_factor and numeric_tolerance.
     * @return array<string,mixed>
     */
    public function propagate(array $model, array $covarianceMatrix, array $options = []): array
    {
        $issues = [];
        $warnings = [];
        foreach (['model_id', 'output_unit', 'input_quantities'] as $field) {
            if (!array_key_exists($field, $model)) {
                $issues[] = $this->issue('MODEL_FIELD_MISSING', $field);
            }
        }
        if (!$this->nonEmpty($model['model_id'] ?? null)) {
            $issues[] = $this->issue('MODEL_ID_INVALID', 'model_id');
        }
        if (!$this->nonEmpty($model['output_unit'] ?? null)) {
            $issues[] = $this->issue('OUTPUT_UNIT_MISSING', 'output_unit');
        }
        $inputs = $model['input_quantities'] ?? null;
        if (!is_array($inputs) || !array_is_list($inputs) || $inputs === []) {
            $issues[] = $this->issue('INPUT_QUANTITIES_INVALID', 'input_quantities');
            $inputs = [];
        }
        $n = count($inputs);
        $ids = [];
        $values = [];
        $sensitivities = [];
        $units = [];
        foreach ($inputs as $i => $input) {
            $path = 'input_quantities.' . $i;
            if (!is_array($input)) {
                $issues[] = $this->issue('INPUT_QUANTITY_INVALID', $path);
                continue;
            }
            $id = $input['quantity_id'] ?? null;
            if (!$this->nonEmpty($id) || isset($ids[$id])) {
                $issues[] = $this->issue('INPUT_ID_MISSING_OR_DUPLICATE', $path . '.quantity_id');
            } else {
                $ids[$id] = true;
            }
            if (!$this->finiteNumber($input['value'] ?? null)) {
                $issues[] = $this->issue('INPUT_VALUE_NOT_FINITE', $path . '.value');
            } else {
                $values[$i] = (float) $input['value'];
            }
            if (!$this->finiteNumber($input['sensitivity_coefficient'] ?? null)) {
                $issues[] = $this->issue('SENSITIVITY_NOT_FINITE', $path . '.sensitivity_coefficient');
            } else {
                $sensitivities[$i] = (float) $input['sensitivity_coefficient'];
            }
            if (!$this->nonEmpty($input['unit'] ?? null)) {
                $issues[] = $this->issue('INPUT_UNIT_MISSING', $path . '.unit');
            } else {
                $units[$i] = $input['unit'];
            }
        }

        $tolerance = $options['numeric_tolerance'] ?? 1.0e-12;
        if (!$this->finiteNumber($tolerance) || $tolerance < 0) {
            $issues[] = $this->issue('NUMERIC_TOLERANCE_INVALID', 'options.numeric_tolerance');
            $tolerance = 1.0e-12;
        }
        if (count($covarianceMatrix) !== $n || !array_is_list($covarianceMatrix)) {
            $issues[] = $this->issue('COVARIANCE_DIMENSION_MISMATCH', 'covariance_matrix');
        }
        foreach ($covarianceMatrix as $i => $row) {
            if (!is_array($row) || !array_is_list($row) || count($row) !== $n) {
                $issues[] = $this->issue('COVARIANCE_ROW_DIMENSION_INVALID', 'covariance_matrix.' . $i);
                continue;
            }
            foreach ($row as $j => $entry) {
                if (!$this->finiteNumber($entry)) {
                    $issues[] = $this->issue('COVARIANCE_ENTRY_NOT_FINITE', 'covariance_matrix.' . $i . '.' . $j);
                }
            }
        }
        if ($issues !== []) {
            return $this->result('INVALID', $model, $issues, $warnings, null);
        }

        $matrix = [];
        for ($i = 0; $i < $n; $i++) {
            $matrix[$i] = [];
            for ($j = 0; $j < $n; $j++) {
                $a = (float) $covarianceMatrix[$i][$j];
                $b = (float) $covarianceMatrix[$j][$i];
                if (abs($a - $b) > $tolerance * max(1.0, abs($a), abs($b))) {
                    $issues[] = $this->issue('COVARIANCE_MATRIX_NOT_SYMMETRIC', 'covariance_matrix.' . $i . '.' . $j);
                }
                $matrix[$i][$j] = ($a + $b) / 2.0;
            }
        }
        if (!$this->isPositiveSemidefinite($matrix, (float) $tolerance)) {
            $issues[] = $this->issue('COVARIANCE_MATRIX_NOT_POSITIVE_SEMIDEFINITE', 'covariance_matrix');
        }
        if ($issues !== []) {
            return $this->result('INVALID', $model, $issues, $warnings, null);
        }

        $contributions = [];
        $varianceTerms = [];
        $variance = 0.0;
        $compensation = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $row = [];
            for ($j = 0; $j < $n; $j++) {
                $term = $sensitivities[$i] * $matrix[$i][$j] * $sensitivities[$j];
                $row[] = $term;
                $varianceTerms[] = $term;
                // Kahan compensated summation reduces avoidable accumulation error.
                $adjusted = $term - $compensation;
                $next = $variance + $adjusted;
                $compensation = ($next - $variance) - $adjusted;
                $variance = $next;
            }
            $contributions[] = $row;
        }
        if (!is_finite($variance) || $variance < -((float) $tolerance)) {
            $issues[] = $this->issue('PROPAGATED_VARIANCE_INVALID', 'result.variance');
            return $this->result('INVALID', $model, $issues, $warnings, null);
        }
        if ($variance < 0) {
            $warnings[] = $this->issue('SMALL_NEGATIVE_VARIANCE_CLAMPED', 'result.variance');
            $variance = 0.0;
        }
        $standardUncertainty = sqrt($variance);
        $coverageFactor = $options['coverage_factor'] ?? null;
        $expanded = null;
        if ($coverageFactor !== null) {
            if (!$this->finiteNumber($coverageFactor) || $coverageFactor <= 0) {
                $issues[] = $this->issue('COVERAGE_FACTOR_INVALID', 'options.coverage_factor');
            } else {
                $expanded = $standardUncertainty * (float) $coverageFactor;
            }
        }
        if ($issues !== []) {
            return $this->result('INVALID', $model, $issues, $warnings, null);
        }
        $details = [
            'input_count' => $n,
            'input_units' => $units,
            'output_unit' => $model['output_unit'],
            'sensitivity_coefficients' => $sensitivities,
            'covariance_matrix' => $matrix,
            'variance_contribution_matrix' => $contributions,
            'combined_variance' => $variance,
            'combined_standard_uncertainty' => $standardUncertainty,
            'coverage_factor' => $coverageFactor,
            'expanded_uncertainty' => $expanded,
            'equation' => 'u_c^2(y) = J U J^T',
        ];
        return $this->result($warnings === [] ? 'CALCULATED' : 'CALCULATED_WITH_WARNINGS', $model, $issues, $warnings, $details);
    }

    private function isPositiveSemidefinite(array $matrix, float $tolerance): bool
    {
        $n = count($matrix);
        $l = array_fill(0, $n, array_fill(0, $n, 0.0));
        $d = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            $l[$i][$i] = 1.0;
            $pivot = (float) $matrix[$i][$i];
            for ($k = 0; $k < $i; $k++) {
                $pivot -= $l[$i][$k] * $l[$i][$k] * $d[$k];
            }
            if ($pivot < -$tolerance) {
                return false;
            }
            if (abs($pivot) <= $tolerance) {
                $d[$i] = 0.0;
            } else {
                $d[$i] = $pivot;
            }
            for ($j = $i + 1; $j < $n; $j++) {
                $residual = (float) $matrix[$j][$i];
                for ($k = 0; $k < $i; $k++) {
                    $residual -= $l[$j][$k] * $l[$i][$k] * $d[$k];
                }
                if ($d[$i] === 0.0) {
                    if (abs($residual) > $tolerance) {
                        return false;
                    }
                    $l[$j][$i] = 0.0;
                } else {
                    $l[$j][$i] = $residual / $d[$i];
                }
            }
        }
        return true;
    }

    private function finiteNumber(mixed $value): bool
    {
        return (is_int($value) || is_float($value)) && is_finite((float) $value);
    }

    private function nonEmpty(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }

    private function result(string $status, array $model, array $issues, array $warnings, ?array $details): array
    {
        return [
            'schema_id' => 'ithink.uncertainty-propagation-report',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'model_id' => $model['model_id'] ?? null,
            'status' => $status,
            'issue_count' => count($issues),
            'warning_count' => count($warnings),
            'issues' => $issues,
            'warnings' => $warnings,
            'result' => $details,
            'claims' => [
                'first_order_covariance_propagation_performed' => $details !== null,
                'sensitivity_coefficients_independently_verified' => false,
                'covariance_sources_independently_verified' => false,
                'unit_conversion_performed' => false,
                'distribution_assumptions_verified' => false,
                'degrees_of_freedom_evaluated' => false,
                'coverage_probability_established' => false,
                'fitness_for_purpose_assessed' => false,
            ],
            'limitations' => [
                'Sensitivity coefficients are supplied inputs; the measurement model is not differentiated or independently verified.',
                'Covariance values are supplied inputs; independence is never inferred and missing entries are not filled with zero.',
                'Input and output unit strings are retained but dimensional algebra and unit conversion are not performed.',
                'The calculation is first-order linear propagation and may be inadequate for strongly nonlinear models or non-Gaussian inputs.',
                'Expanded uncertainty is k times standard uncertainty; coverage probability is not inferred from k alone.',
            ],
        ];
    }
}
