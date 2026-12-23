<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.19 — unit-aware multi-output first-order covariance propagation.
 *
 * Computes Uy = J Ux J^T for an m-output, n-input model. Unit-coordinate
 * changes are represented by diagonal input/output differential-scale matrices.
 * Absolute affine offsets are applied to point values only and never enter
 * covariance or Jacobian transformations.
 */
final class MultiOutputMeasurementCovarianceEngine
{
    public const VERSION = 'AL-186.19-PHP-0.1.0';

    private SIUnitRegistryAndConversionEngine $units;

    public function __construct(?SIUnitRegistryAndConversionEngine $units = null)
    {
        $this->units = $units ?? new SIUnitRegistryAndConversionEngine();
    }

    /** @param array<string,mixed> $model
     * Required: model_id, input_quantities[], output_quantities[],
     * jacobian[m][n], input_covariance[n][n].
     * @return array<string,mixed>
     */
    public function calculate(array $model): array
    {
        $issues = [];
        $warnings = [];
        foreach (['model_id', 'input_quantities', 'output_quantities', 'jacobian', 'input_covariance'] as $field) {
            if (!array_key_exists($field, $model)) $issues[] = $this->issue('MODEL_FIELD_MISSING', $field);
        }
        if (!$this->nonEmpty($model['model_id'] ?? null)) $issues[] = $this->issue('MODEL_ID_INVALID', 'model_id');
        $inputs = $model['input_quantities'] ?? null;
        $outputs = $model['output_quantities'] ?? null;
        if (!is_array($inputs) || !array_is_list($inputs) || $inputs === []) $issues[] = $this->issue('INPUT_QUANTITIES_INVALID', 'input_quantities');
        if (!is_array($outputs) || !array_is_list($outputs) || $outputs === []) $issues[] = $this->issue('OUTPUT_QUANTITIES_INVALID', 'output_quantities');
        if ($issues !== []) return $this->report('INVALID', $model, $issues, $warnings, null);
        $n = count($inputs);
        $m = count($outputs);
        $jacobian = $model['jacobian'] ?? null;
        $inputCovariance = $model['input_covariance'] ?? null;
        if (!is_array($jacobian) || !array_is_list($jacobian) || count($jacobian) !== $m) {
            $issues[] = $this->issue('JACOBIAN_ROW_COUNT_MISMATCH', 'jacobian');
        }
        if (!is_array($inputCovariance) || !array_is_list($inputCovariance) || count($inputCovariance) !== $n) {
            $issues[] = $this->issue('INPUT_COVARIANCE_DIMENSION_MISMATCH', 'input_covariance');
        }
        if ($issues !== []) return $this->report('INVALID', $model, $issues, $warnings, null);

        $inputIds = [];
        $outputIds = [];
        $inputScales = [];
        $outputScales = [];
        $normalizedInputs = [];
        $normalizedOutputs = [];
        foreach ($inputs as $i => $input) {
            if (!is_array($input)) {
                $issues[] = $this->issue('INPUT_QUANTITY_INVALID', 'input_quantities.' . $i);
                continue;
            }
            $id = $input['quantity_id'] ?? null;
            if (!$this->nonEmpty($id) || isset($inputIds[$id])) {
                $issues[] = $this->issue('INPUT_ID_MISSING_OR_DUPLICATE', 'input_quantities.' . $i . '.quantity_id');
                continue;
            }
            $inputIds[$id] = true;
            if (!$this->finite($input['value'] ?? null)) $issues[] = $this->issue('INPUT_VALUE_NOT_FINITE', 'input_quantities.' . $i . '.value');
            $from = $input['from_unit'] ?? null;
            $to = $input['to_unit'] ?? null;
            $kind = $input['quantity_kind'] ?? null;
            if (!$this->nonEmpty($from) || !$this->nonEmpty($to) || !in_array($kind, ['linear', 'point', 'interval'], true)) {
                $issues[] = $this->issue('INPUT_UNIT_CONTRACT_INVALID', 'input_quantities.' . $i);
                continue;
            }
            $engineKind = $this->unitEngineKind($from, $to, $kind);
            $scale = $this->differentialScale($from, $to, $engineKind);
            if (($scale['status'] ?? null) !== 'RESOLVED') {
                $issues[] = $this->issue('INPUT_UNIT_CONVERSION_FAILED', 'input_quantities.' . $i, $scale);
                continue;
            }
            $inputScales[$i] = $scale['scale'];
            $valueConversion = $this->units->convert([
                'value' => $input['value'], 'from_unit' => $from,
                'to_unit' => $to, 'quantity_kind' => $engineKind,
            ]);
            if (($valueConversion['status'] ?? null) !== 'CONVERTED') {
                $issues[] = $this->issue('INPUT_VALUE_CONVERSION_FAILED', 'input_quantities.' . $i, $valueConversion);
                continue;
            }
            $normalizedInputs[] = [
                'quantity_id' => $id, 'source_value' => $input['value'],
                'normalized_value' => $valueConversion['result']['output_value'],
                'from_unit' => $from, 'to_unit' => $to, 'quantity_kind' => $kind,
                'differential_scale' => $scale['scale'],
                'conversion_record' => $valueConversion['result'],
            ];
        }
        foreach ($outputs as $i => $output) {
            if (!is_array($output)) {
                $issues[] = $this->issue('OUTPUT_QUANTITY_INVALID', 'output_quantities.' . $i);
                continue;
            }
            $id = $output['quantity_id'] ?? null;
            if (!$this->nonEmpty($id) || isset($outputIds[$id])) {
                $issues[] = $this->issue('OUTPUT_ID_MISSING_OR_DUPLICATE', 'output_quantities.' . $i . '.quantity_id');
                continue;
            }
            $outputIds[$id] = true;
            $from = $output['from_unit'] ?? null;
            $to = $output['to_unit'] ?? null;
            $kind = $output['quantity_kind'] ?? null;
            if (!$this->nonEmpty($from) || !$this->nonEmpty($to) || !in_array($kind, ['linear', 'point', 'interval'], true)) {
                $issues[] = $this->issue('OUTPUT_UNIT_CONTRACT_INVALID', 'output_quantities.' . $i);
                continue;
            }
            $engineKind = $this->unitEngineKind($from, $to, $kind);
            $scale = $this->differentialScale($from, $to, $engineKind);
            if (($scale['status'] ?? null) !== 'RESOLVED') {
                $issues[] = $this->issue('OUTPUT_UNIT_CONVERSION_FAILED', 'output_quantities.' . $i, $scale);
                continue;
            }
            $outputScales[$i] = $scale['scale'];
            $normalized = [
                'quantity_id' => $id, 'from_unit' => $from, 'to_unit' => $to,
                'quantity_kind' => $kind, 'differential_scale' => $scale['scale'],
            ];
            if (array_key_exists('value', $output)) {
                if (!$this->finite($output['value'])) {
                    $issues[] = $this->issue('OUTPUT_VALUE_NOT_FINITE', 'output_quantities.' . $i . '.value');
                } else {
                    $converted = $this->units->convert([
                        'value' => $output['value'], 'from_unit' => $from,
                        'to_unit' => $to, 'quantity_kind' => $engineKind,
                    ]);
                    if (($converted['status'] ?? null) !== 'CONVERTED') {
                        $issues[] = $this->issue('OUTPUT_VALUE_CONVERSION_FAILED', 'output_quantities.' . $i, $converted);
                    } else {
                        $normalized['source_value'] = $output['value'];
                        $normalized['normalized_value'] = $converted['result']['output_value'];
                        $normalized['conversion_record'] = $converted['result'];
                    }
                }
            }
            $normalizedOutputs[] = $normalized;
        }
        $sourceJ = [];
        if (is_array($jacobian) && count($jacobian) === $m) {
            foreach ($jacobian as $i => $row) {
                if (!is_array($row) || !array_is_list($row) || count($row) !== $n) {
                    $issues[] = $this->issue('JACOBIAN_COLUMN_COUNT_MISMATCH', 'jacobian.' . $i);
                    continue;
                }
                $sourceJ[$i] = [];
                foreach ($row as $j => $entry) {
                    if (!$this->finite($entry)) $issues[] = $this->issue('JACOBIAN_ENTRY_NOT_FINITE', 'jacobian.' . $i . '.' . $j);
                    else $sourceJ[$i][$j] = (float) $entry;
                }
            }
        }
        $sourceU = [];
        if (is_array($inputCovariance) && count($inputCovariance) === $n) {
            foreach ($inputCovariance as $i => $row) {
                if (!is_array($row) || !array_is_list($row) || count($row) !== $n) {
                    $issues[] = $this->issue('INPUT_COVARIANCE_ROW_INVALID', 'input_covariance.' . $i);
                    continue;
                }
                $sourceU[$i] = [];
                foreach ($row as $j => $entry) {
                    if (!$this->finite($entry)) $issues[] = $this->issue('INPUT_COVARIANCE_ENTRY_NOT_FINITE', 'input_covariance.' . $i . '.' . $j);
                    else $sourceU[$i][$j] = (float) $entry;
                }
            }
        }
        if ($issues !== []) return $this->report('INVALID', $model, $issues, $warnings, null);

        $tolerance = $model['numeric_tolerance'] ?? 1.0e-12;
        if (!$this->finite($tolerance) || $tolerance < 0) {
            $issues[] = $this->issue('NUMERIC_TOLERANCE_INVALID', 'numeric_tolerance');
            return $this->report('INVALID', $model, $issues, $warnings, null);
        }
        if (!$this->symmetric($sourceU, (float) $tolerance) || !$this->positiveSemidefinite($sourceU, (float) $tolerance)) {
            $issues[] = $this->issue('INPUT_COVARIANCE_INVALID', 'input_covariance');
            return $this->report('INVALID', $model, $issues, $warnings, null);
        }

        $targetU = [];
        for ($i = 0; $i < $n; $i++) {
            $targetU[$i] = [];
            for ($j = 0; $j < $n; $j++) $targetU[$i][$j] = $inputScales[$i] * $sourceU[$i][$j] * $inputScales[$j];
        }
        $targetJ = [];
        for ($i = 0; $i < $m; $i++) {
            $targetJ[$i] = [];
            for ($j = 0; $j < $n; $j++) $targetJ[$i][$j] = $outputScales[$i] * $sourceJ[$i][$j] / $inputScales[$j];
        }
        if (!$this->matrixHasShapeFinite($targetU, $n, $n) || !$this->matrixHasShapeFinite($targetJ, $m, $n)) {
            $issues[] = $this->issue('NORMALIZED_MATRIX_NOT_FINITE', 'result.normalized_matrices');
            return $this->report('NUMERIC_OR_COVARIANCE_FAILURE', $model, $issues, $warnings, null);
        }
        $sourceUy = $this->multiply($this->multiply($sourceJ, $sourceU), $this->transpose($sourceJ));
        $targetUy = $this->multiply($this->multiply($targetJ, $targetU), $this->transpose($targetJ));
        if (!$this->matrixHasShapeFinite($sourceUy, $m, $m) || !$this->matrixHasShapeFinite($targetUy, $m, $m)
            || !$this->symmetric($sourceUy, (float) $tolerance) || !$this->symmetric($targetUy, (float) $tolerance)
            || !$this->positiveSemidefinite($sourceUy, (float) $tolerance) || !$this->positiveSemidefinite($targetUy, (float) $tolerance)) {
            $issues[] = $this->issue('OUTPUT_COVARIANCE_INVALID', 'result.output_covariance');
            return $this->report('NUMERIC_OR_COVARIANCE_FAILURE', $model, $issues, $warnings, null);
        }

        $pairwise = [];
        for ($a = 0; $a < $m; $a++) {
            $pairwise[$a] = [];
            for ($b = 0; $b < $m; $b++) {
                $pairwise[$a][$b] = [];
                for ($i = 0; $i < $n; $i++) {
                    $pairwise[$a][$b][$i] = [];
                    for ($j = 0; $j < $n; $j++) {
                        $pairwise[$a][$b][$i][$j] = $targetJ[$a][$i] * $targetU[$i][$j] * $targetJ[$b][$j];
                    }
                }
            }
        }
        $outputSummary = [];
        for ($i = 0; $i < $m; $i++) {
            $variance = max(0.0, $targetUy[$i][$i]);
            $outputSummary[] = [
                'quantity_id' => $outputs[$i]['quantity_id'],
                'unit' => $outputs[$i]['to_unit'],
                'variance' => $variance,
                'standard_uncertainty' => sqrt($variance),
            ];
        }
        $correlations = [];
        for ($i = 0; $i < $m; $i++) {
            $correlations[$i] = [];
            for ($j = 0; $j < $m; $j++) {
                $denominator = sqrt(max(0.0, $targetUy[$i][$i]) * max(0.0, $targetUy[$j][$j]));
                $correlations[$i][$j] = $denominator == 0.0 ? null : $targetUy[$i][$j] / $denominator;
            }
        }
        $details = [
            'input_order' => array_column($normalizedInputs, 'quantity_id'),
            'output_order' => array_column($normalizedOutputs, 'quantity_id'),
            'normalized_inputs' => $normalizedInputs,
            'normalized_outputs' => $normalizedOutputs,
            'source_jacobian' => $sourceJ,
            'normalized_jacobian' => $targetJ,
            'source_input_covariance' => $sourceU,
            'normalized_input_covariance' => $targetU,
            'source_output_covariance' => $sourceUy,
            'normalized_output_covariance' => $targetUy,
            'output_summary' => $outputSummary,
            'output_correlation_matrix' => $correlations,
            'pairwise_input_contributions' => $pairwise,
            'equations' => [
                'input_covariance' => 'Ux_target = Ax * Ux_source * transpose(Ax)',
                'jacobian' => 'J_target = Ay * J_source * inverse(Ax)',
                'output_covariance' => 'Uy = J * Ux * transpose(J)',
                'cross_output_covariance' => 'cov(y_a,y_b) = sum_i sum_j J[a,i] * Ux[i,j] * J[b,j]',
            ],
            'claims' => [
                'multi_output_first_order_covariance_propagation_performed' => true,
                'input_covariance_positive_semidefinite_checked' => true,
                'output_covariance_positive_semidefinite_checked' => true,
                'output_correlations_preserved' => true,
                'physical_model_rederived' => false,
                'jacobian_independently_verified' => false,
            ],
            'stage_versions' => [
                'engine' => self::VERSION,
                'unit_registry' => SIUnitRegistryAndConversionEngine::REGISTRY_VERSION,
            ],
        ];
        $payload = [
            'model_id' => $model['model_id'],
            'stage_versions' => $details['stage_versions'],
            'input_order' => $details['input_order'],
            'output_order' => $details['output_order'],
            'normalized_input_covariance' => $targetU,
            'normalized_jacobian' => $targetJ,
            'normalized_output_covariance' => $targetUy,
            'pairwise_input_contributions' => $pairwise,
        ];
        $details['provenance_payload'] = $payload;
        $details['record_sha256'] = hash('sha256', json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
        return $this->report('CALCULATED', $model, $issues, $warnings, $details);
    }

    /**
     * Ordinary linear units can represent intervals without affine offsets.
     * AL-186.16 reserves its interval kind for affine temperature intervals;
     * route ordinary linear intervals through its offset-free linear path.
     */
    private function unitEngineKind(string $from, string $to, string $requested): string
    {
        if ($requested !== 'interval') return $requested;
        $fromDescription = $this->units->describe($from);
        $toDescription = $this->units->describe($to);
        if (($fromDescription['unit']['kind'] ?? null) === 'linear'
            && ($toDescription['unit']['kind'] ?? null) === 'linear') return 'linear';
        return 'interval';
    }

    private function differentialScale(string $from, string $to, string $kind): array
    {
        $zero = $this->units->convert(['value' => 0.0, 'from_unit' => $from, 'to_unit' => $to, 'quantity_kind' => $kind]);
        $one = $this->units->convert(['value' => 1.0, 'from_unit' => $from, 'to_unit' => $to, 'quantity_kind' => $kind]);
        if (($zero['status'] ?? null) !== 'CONVERTED' || ($one['status'] ?? null) !== 'CONVERTED') {
            return ['status' => 'INVALID', 'zero' => $zero, 'one' => $one];
        }
        $scale = $one['result']['output_value'] - $zero['result']['output_value'];
        if (!is_finite($scale) || $scale == 0.0) return ['status' => 'INVALID', 'reason' => 'DIFFERENTIAL_SCALE_INVALID'];
        return ['status' => 'RESOLVED', 'scale' => $scale, 'zero_record' => $zero['result'], 'one_record' => $one['result']];
    }

    private function multiply(array $a, array $b): array
    {
        $rows = count($a);
        $inner = count($b);
        $cols = count($b[0] ?? []);
        $result = array_fill(0, $rows, array_fill(0, $cols, 0.0));
        for ($i = 0; $i < $rows; $i++) for ($j = 0; $j < $cols; $j++) {
            $sum = 0.0;
            for ($k = 0; $k < $inner; $k++) $sum += $a[$i][$k] * $b[$k][$j];
            if (!is_finite($sum)) return [];
            $result[$i][$j] = $sum;
        }
        return $result;
    }

    private function transpose(array $matrix): array
    {
        $rows = count($matrix);
        $cols = count($matrix[0] ?? []);
        $result = array_fill(0, $cols, array_fill(0, $rows, 0.0));
        for ($i = 0; $i < $rows; $i++) for ($j = 0; $j < $cols; $j++) $result[$j][$i] = $matrix[$i][$j];
        return $result;
    }

    private function symmetric(array $matrix, float $tolerance): bool
    {
        $n = count($matrix);
        for ($i = 0; $i < $n; $i++) for ($j = 0; $j < $n; $j++) {
            if (abs($matrix[$i][$j] - $matrix[$j][$i]) > $tolerance * max(1.0, abs($matrix[$i][$j]), abs($matrix[$j][$i]))) return false;
        }
        return true;
    }

    private function positiveSemidefinite(array $matrix, float $tolerance): bool
    {
        $n = count($matrix);
        $l = array_fill(0, $n, array_fill(0, $n, 0.0));
        $d = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            $l[$i][$i] = 1.0;
            $pivot = $matrix[$i][$i];
            for ($k = 0; $k < $i; $k++) $pivot -= $l[$i][$k] * $l[$i][$k] * $d[$k];
            if ($pivot < -$tolerance) return false;
            $d[$i] = abs($pivot) <= $tolerance ? 0.0 : $pivot;
            for ($j = $i + 1; $j < $n; $j++) {
                $residual = $matrix[$j][$i];
                for ($k = 0; $k < $i; $k++) $residual -= $l[$j][$k] * $l[$i][$k] * $d[$k];
                if ($d[$i] === 0.0) {
                    if (abs($residual) > $tolerance) return false;
                    $l[$j][$i] = 0.0;
                } else $l[$j][$i] = $residual / $d[$i];
            }
        }
        return true;
    }

    private function matrixHasShapeFinite(array $matrix, int $rows, int $columns): bool
    {
        if (!array_is_list($matrix) || count($matrix) !== $rows) return false;
        foreach ($matrix as $row) {
            if (!is_array($row) || !array_is_list($row) || count($row) !== $columns) return false;
            foreach ($row as $value) if (!$this->finite($value)) return false;
        }
        return true;
    }

    private function finite(mixed $value): bool
    {
        return (is_int($value) || is_float($value)) && is_finite((float) $value);
    }

    private function nonEmpty(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

    private function issue(string $code, string $path, array $details = []): array
    {
        $result = ['code' => $code, 'path' => $path];
        if ($details !== []) $result['details'] = $details;
        return $result;
    }

    private function report(string $status, array $model, array $issues, array $warnings, ?array $details): array
    {
        return [
            'schema_id' => 'ithink.multi-output-measurement-covariance-report',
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
                'multi_output_covariance_calculated' => $details !== null,
                'input_covariance_independently_authenticated' => false,
                'jacobian_independently_verified' => false,
                'physical_model_correctness_proven' => false,
                'coverage_probability_established' => false,
                'fitness_for_purpose_assessed' => false,
            ],
            'limitations' => [
                'The supplied Jacobian is not independently derived or verified.',
                'The supplied covariance matrix is not authenticated against calibration records.',
                'First-order propagation may be inadequate for strongly nonlinear models or large uncertainties.',
                'Affine unit transformations are supported; nonlinear coordinate transformations are not.',
                'Correlation coefficients are undefined when either output variance is zero and are returned as null.',
                'The engine does not infer missing covariance entries or independence.',
                'Floating-point arithmetic is used; no arbitrary-precision guarantee is provided.',
            ],
        ];
    }
}
