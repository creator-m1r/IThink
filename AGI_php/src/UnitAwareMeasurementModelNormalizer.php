<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.17 — transforms a measurement model into a declared target-unit
 * coordinate system while preserving first-order covariance and sensitivity
 * relationships. Unit conversion is delegated to AL-186.16.
 *
 * For x' = A_x x + b_x and y' = A_y y + b_y:
 *   U_x' = A_x U_x A_x^T
 *   J'   = A_y J A_x^-1
 *   U_y' = A_y U_y A_y^T
 *
 * Offsets affect point values, never covariance or differential sensitivities.
 */
final class UnitAwareMeasurementModelNormalizer
{
    public const VERSION = 'AL-186.17-PHP-0.1.0';

    private SIUnitRegistryAndConversionEngine $unitEngine;

    public function __construct(?SIUnitRegistryAndConversionEngine $unitEngine = null)
    {
        $this->unitEngine = $unitEngine ?? new SIUnitRegistryAndConversionEngine();
    }

    /**
     * @param array<string,mixed> $model
     * Required: model_id, input_quantities[], covariance_matrix,
     * output_from_unit, output_to_unit, output_quantity_kind.
     * Each input: quantity_id, value, from_unit, to_unit, quantity_kind,
     * sensitivity_coefficient (d output / d input in source coordinates).
     * @return array<string,mixed>
     */
    public function normalize(array $model): array
    {
        $issues = [];
        $warnings = [];
        foreach (['model_id', 'input_quantities', 'covariance_matrix', 'output_from_unit', 'output_to_unit', 'output_quantity_kind'] as $field) {
            if (!array_key_exists($field, $model)) $issues[] = $this->issue('MODEL_FIELD_MISSING', $field);
        }
        if (!$this->nonEmpty($model['model_id'] ?? null)) $issues[] = $this->issue('MODEL_ID_INVALID', 'model_id');
        $inputs = $model['input_quantities'] ?? null;
        if (!is_array($inputs) || !array_is_list($inputs) || $inputs === []) {
            $issues[] = $this->issue('INPUT_QUANTITIES_INVALID', 'input_quantities');
            $inputs = [];
        }
        $n = count($inputs);
        $ids = [];
        $normalizedInputs = [];
        $inputScales = [];
        $sourceSensitivities = [];
        $inputConversionRecords = [];
        foreach ($inputs as $i => $input) {
            $path = 'input_quantities.' . $i;
            if (!is_array($input)) {
                $issues[] = $this->issue('INPUT_QUANTITY_INVALID', $path);
                continue;
            }
            $id = $input['quantity_id'] ?? null;
            if (!$this->nonEmpty($id) || isset($ids[$id])) {
                $issues[] = $this->issue('INPUT_ID_MISSING_OR_DUPLICATE', $path . '.quantity_id');
                continue;
            }
            $ids[$id] = $i;
            foreach (['from_unit', 'to_unit'] as $field) {
                if (!$this->nonEmpty($input[$field] ?? null)) $issues[] = $this->issue('INPUT_UNIT_INVALID', $path . '.' . $field);
            }
            $kind = $input['quantity_kind'] ?? null;
            if (!in_array($kind, ['linear', 'point', 'interval'], true)) {
                $issues[] = $this->issue('QUANTITY_KIND_INVALID', $path . '.quantity_kind');
                continue;
            }
            if (!$this->finite($input['value'] ?? null)) $issues[] = $this->issue('INPUT_VALUE_NOT_FINITE', $path . '.value');
            if (!$this->finite($input['sensitivity_coefficient'] ?? null)) $issues[] = $this->issue('SENSITIVITY_NOT_FINITE', $path . '.sensitivity_coefficient');
            if (!$this->nonEmpty($input['from_unit'] ?? null) || !$this->nonEmpty($input['to_unit'] ?? null) || !$this->finite($input['value'] ?? null) || !$this->finite($input['sensitivity_coefficient'] ?? null)) continue;

            $valueConversion = $this->unitEngine->convert([
                'value' => $input['value'], 'from_unit' => $input['from_unit'],
                'to_unit' => $input['to_unit'], 'quantity_kind' => $this->unitEngineKind($input['from_unit'], $input['to_unit'], $kind),
            ]);
            if (($valueConversion['status'] ?? null) !== 'CONVERTED') {
                $issues[] = $this->issue('INPUT_UNIT_CONVERSION_FAILED', $path, $valueConversion['issues'] ?? []);
                continue;
            }
            // Covariance and differentials use interval semantics for affine point units.
            $differentialKind = $kind === 'point' ? 'interval' : $this->unitEngineKind($input['from_unit'], $input['to_unit'], $kind);
            $scaleConversion = $this->unitEngine->convert([
                'value' => 1.0, 'from_unit' => $input['from_unit'],
                'to_unit' => $input['to_unit'], 'quantity_kind' => $differentialKind,
            ]);
            if (($scaleConversion['status'] ?? null) !== 'CONVERTED') {
                $issues[] = $this->issue('INPUT_DIFFERENTIAL_SCALE_FAILED', $path, $scaleConversion['issues'] ?? []);
                continue;
            }
            $scale = $scaleConversion['result']['effective_affine_transform']['scale'] ?? null;
            if (!$this->finite($scale) || (float) $scale == 0.0) {
                $issues[] = $this->issue('INPUT_SCALE_INVALID', $path);
                continue;
            }
            $inputScales[$i] = (float) $scale;
            $sourceSensitivities[$i] = (float) $input['sensitivity_coefficient'];
            $normalizedInputs[$i] = [
                'quantity_id' => $id,
                'source_value' => (float) $input['value'],
                'normalized_value' => $valueConversion['result']['output_value'],
                'from_unit' => $input['from_unit'],
                'to_unit' => $input['to_unit'],
                'quantity_kind' => $kind,
                'differential_scale' => (float) $scale,
                'source_sensitivity' => (float) $input['sensitivity_coefficient'],
            ];
            $inputConversionRecords[$i] = $valueConversion['result'];
        }
        $outputKind = $model['output_quantity_kind'] ?? null;
        if (!in_array($outputKind, ['linear', 'point', 'interval'], true)) {
            $issues[] = $this->issue('OUTPUT_QUANTITY_KIND_INVALID', 'output_quantity_kind');
        }
        if (!$this->nonEmpty($model['output_from_unit'] ?? null) || !$this->nonEmpty($model['output_to_unit'] ?? null)) {
            $issues[] = $this->issue('OUTPUT_UNIT_INVALID', 'output_units');
        }
        $covariance = $model['covariance_matrix'] ?? null;
        if (!is_array($covariance) || !array_is_list($covariance) || count($covariance) !== $n) {
            $issues[] = $this->issue('COVARIANCE_DIMENSION_MISMATCH', 'covariance_matrix');
            $covariance = [];
        }
        foreach ($covariance as $i => $row) {
            if (!is_array($row) || !array_is_list($row) || count($row) !== $n) {
                $issues[] = $this->issue('COVARIANCE_ROW_DIMENSION_INVALID', 'covariance_matrix.' . $i);
                continue;
            }
            foreach ($row as $j => $entry) {
                if (!$this->finite($entry)) $issues[] = $this->issue('COVARIANCE_ENTRY_NOT_FINITE', 'covariance_matrix.' . $i . '.' . $j);
            }
        }
        if (count($normalizedInputs) !== $n) $issues[] = $this->issue('INPUT_NORMALIZATION_INCOMPLETE', 'input_quantities');
        if ($issues !== []) return $this->report('INVALID', $model, $issues, $warnings, null);

        $outputDifferentialKind = $outputKind === 'point' ? 'interval' : $this->unitEngineKind($model['output_from_unit'], $model['output_to_unit'], $outputKind);
        $outputScaleResult = $this->unitEngine->convert([
            'value' => 1.0, 'from_unit' => $model['output_from_unit'],
            'to_unit' => $model['output_to_unit'], 'quantity_kind' => $outputDifferentialKind,
        ]);
        if (($outputScaleResult['status'] ?? null) !== 'CONVERTED') {
            $issues[] = $this->issue('OUTPUT_DIFFERENTIAL_SCALE_FAILED', 'output_units', $outputScaleResult['issues'] ?? []);
            return $this->report('INVALID', $model, $issues, $warnings, null);
        }
        $outputScale = (float) ($outputScaleResult['result']['effective_affine_transform']['scale'] ?? NAN);
        if (!is_finite($outputScale) || $outputScale == 0.0) {
            $issues[] = $this->issue('OUTPUT_SCALE_INVALID', 'output_units');
            return $this->report('INVALID', $model, $issues, $warnings, null);
        }

        $outputValueRecord = null;
        if (array_key_exists('output_value', $model)) {
            if (!$this->finite($model['output_value'])) {
                $issues[] = $this->issue('OUTPUT_VALUE_NOT_FINITE', 'output_value');
            } else {
                $outputValueRecord = $this->unitEngine->convert([
                    'value' => $model['output_value'], 'from_unit' => $model['output_from_unit'],
                    'to_unit' => $model['output_to_unit'], 'quantity_kind' => $this->unitEngineKind($model['output_from_unit'], $model['output_to_unit'], $outputKind),
                ]);
                if (($outputValueRecord['status'] ?? null) !== 'CONVERTED') {
                    $issues[] = $this->issue('OUTPUT_VALUE_CONVERSION_FAILED', 'output_value', $outputValueRecord['issues'] ?? []);
                }
            }
        }
        if ($issues !== []) return $this->report('INVALID', $model, $issues, $warnings, null);

        // Validate and symmetrize the declared source covariance matrix.
        $sourceU = [];
        $toleranceValue = $model['numeric_tolerance'] ?? 1.0e-12;
        if (!$this->finite($toleranceValue) || (float) $toleranceValue < 0.0) {
            $issues[] = $this->issue('NUMERIC_TOLERANCE_INVALID', 'numeric_tolerance');
            return $this->report('INVALID', $model, $issues, $warnings, null);
        }
        $tolerance = (float) $toleranceValue;
        for ($i = 0; $i < $n; $i++) {
            $sourceU[$i] = [];
            for ($j = 0; $j < $n; $j++) {
                $a = (float) $covariance[$i][$j];
                $b = (float) $covariance[$j][$i];
                if (abs($a - $b) > $tolerance * max(1.0, abs($a), abs($b))) {
                    $issues[] = $this->issue('COVARIANCE_MATRIX_NOT_SYMMETRIC', 'covariance_matrix.' . $i . '.' . $j);
                }
                $sourceU[$i][$j] = ($a + $b) / 2.0;
            }
        }
        if ($issues !== []) return $this->report('INVALID', $model, $issues, $warnings, null);

        $normalizedU = [];
        $normalizedSensitivity = [];
        for ($i = 0; $i < $n; $i++) {
            $normalizedU[$i] = [];
            $normalizedSensitivity[$i] = $outputScale * $sourceSensitivities[$i] / $inputScales[$i];
            for ($j = 0; $j < $n; $j++) {
                $normalizedU[$i][$j] = $inputScales[$i] * $sourceU[$i][$j] * $inputScales[$j];
                if (!is_finite($normalizedU[$i][$j])) $issues[] = $this->issue('NORMALIZED_COVARIANCE_NOT_FINITE', 'result.covariance_matrix.' . $i . '.' . $j);
            }
            if (!is_finite($normalizedSensitivity[$i])) $issues[] = $this->issue('NORMALIZED_SENSITIVITY_NOT_FINITE', 'result.sensitivities.' . $i);
        }
        $normalizedOutputVariance = null;
        if (array_key_exists('output_variance', $model)) {
            if (!$this->finite($model['output_variance']) || (float) $model['output_variance'] < 0.0) {
                $issues[] = $this->issue('OUTPUT_VARIANCE_INVALID', 'output_variance');
            } else {
                $normalizedOutputVariance = $outputScale * $outputScale * (float) $model['output_variance'];
                if (!is_finite($normalizedOutputVariance)) $issues[] = $this->issue('NORMALIZED_OUTPUT_VARIANCE_NOT_FINITE', 'result.output_variance');
            }
        }
        $normalizedOutputUncertainty = null;
        if (array_key_exists('output_standard_uncertainty', $model)) {
            if (!$this->finite($model['output_standard_uncertainty']) || (float) $model['output_standard_uncertainty'] < 0.0) {
                $issues[] = $this->issue('OUTPUT_STANDARD_UNCERTAINTY_INVALID', 'output_standard_uncertainty');
            } else {
                $normalizedOutputUncertainty = abs($outputScale) * (float) $model['output_standard_uncertainty'];
                if (!is_finite($normalizedOutputUncertainty)) $issues[] = $this->issue('NORMALIZED_OUTPUT_UNCERTAINTY_NOT_FINITE', 'result.output_standard_uncertainty');
            }
        }
        if ($issues !== []) return $this->report('INVALID', $model, $issues, $warnings, null);

        $details = [
            'input_order' => array_values(array_map(static fn(array $x): string => $x['quantity_id'], $normalizedInputs)),
            'normalized_inputs' => array_values($normalizedInputs),
            'source_covariance_matrix' => $sourceU,
            'normalized_covariance_matrix' => $normalizedU,
            'source_sensitivity_coefficients' => array_values($sourceSensitivities),
            'normalized_sensitivity_coefficients' => array_values($normalizedSensitivity),
            'output' => [
                'from_unit' => $model['output_from_unit'], 'to_unit' => $model['output_to_unit'],
                'quantity_kind' => $outputKind, 'differential_scale' => $outputScale,
                'normalized_value' => $outputValueRecord['result']['output_value'] ?? null,
                'source_variance' => array_key_exists('output_variance', $model) ? (float) $model['output_variance'] : null,
                'normalized_variance' => $normalizedOutputVariance,
                'source_standard_uncertainty' => array_key_exists('output_standard_uncertainty', $model) ? (float) $model['output_standard_uncertainty'] : null,
                'normalized_standard_uncertainty' => $normalizedOutputUncertainty,
            ],
            'equations' => [
                'input_covariance' => 'U_target = A_input * U_source * transpose(A_input)',
                'sensitivity' => 'J_target = A_output * J_source * inverse(A_input)',
                'output_variance' => 'variance_target = A_output^2 * variance_source',
                'standard_uncertainty' => 'u_target = abs(A_output) * u_source',
            ],
            'conversion_records' => [
                'inputs' => array_values($inputConversionRecords),
                'output_value' => $outputValueRecord['result'] ?? null,
                'output_differential_scale' => $outputScaleResult['result'],
            ],
            'claims' => [
                'unit_conversions_explicit' => true,
                'covariance_coordinate_transform_performed' => true,
                'sensitivity_coordinate_transform_performed' => true,
                'offsets_excluded_from_covariance_and_differentials' => true,
                'physical_model_rederived' => false,
                'covariance_positive_semidefinite_verified' => false,
                'measurement_uncertainty_recomputed_from_raw_observations' => false,
            ],
        ];
        $provenance = [
            'schema_id' => 'ithink.unit-aware-normalization-record',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'unit_registry_version' => SIUnitRegistryAndConversionEngine::REGISTRY_VERSION,
            'model_id' => $model['model_id'],
            'input_order' => $details['input_order'],
            'normalized_inputs' => $details['normalized_inputs'],
            'source_covariance_matrix' => $details['source_covariance_matrix'],
            'normalized_covariance_matrix' => $details['normalized_covariance_matrix'],
            'normalized_sensitivity_coefficients' => $details['normalized_sensitivity_coefficients'],
            'output' => $details['output'],
            'conversion_records' => $details['conversion_records'],
            'equations' => $details['equations'],
        ];
        $details['normalization_record_sha256'] = hash(
            'sha256',
            json_encode($provenance, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)
        );
        $details['provenance_record'] = $provenance;
        return $this->report('NORMALIZED', $model, $issues, $warnings, $details);
    }

    /**
     * AL-186.16 models affine temperature intervals separately. For an interval
     * expressed in ordinary linear units (for example metres or seconds), use
     * the unit engine's linear conversion path; both paths are offset-free.
     */
    private function unitEngineKind(string $from, string $to, string $requested): string
    {
        if ($requested !== 'interval') return $requested;
        $fromDescription = $this->unitEngine->describe($from);
        $toDescription = $this->unitEngine->describe($to);
        $fromKind = $fromDescription['unit']['kind'] ?? null;
        $toKind = $toDescription['unit']['kind'] ?? null;
        if ($fromKind === 'linear' && $toKind === 'linear') return 'linear';
        return 'interval';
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
        $issue = ['code' => $code, 'path' => $path];
        if ($details !== []) $issue['details'] = $details;
        return $issue;
    }

    private function report(string $status, array $model, array $issues, array $warnings, ?array $details): array
    {
        return [
            'schema_id' => 'ithink.unit-aware-model-normalization-report',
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
                'coordinate_transform_performed' => $details !== null,
                'source_measurement_model_proven' => false,
                'source_covariance_independently_authenticated' => false,
                'uncertainty_coverage_probability_established' => false,
            ],
            'limitations' => [
                'The engine transforms supplied values, covariance matrices and first-order sensitivities; it does not re-derive the physical model.',
                'Input covariance positive-semidefinite validation is not performed here; use AL-186.13 or an independent validated matrix verifier.',
                'The caller is responsible for preserving the declared input order and for supplying covariance entries in that exact order.',
                'The result uses floating-point arithmetic and does not provide arbitrary-precision guarantees.',
                'Nonlinear coordinate transformations require a local Jacobian and may need higher-order uncertainty propagation; only affine unit transformations are supported.',
                'The transformation does not establish calibration traceability, uncertainty distributions, degrees of freedom or coverage probability.',
            ],
        ];
    }
}
