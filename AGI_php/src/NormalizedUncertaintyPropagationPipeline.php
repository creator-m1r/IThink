<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.18 — integrates unit normalization (AL-186.17) and first-order
 * covariance propagation (AL-186.13).
 *
 * The pipeline calculates source-coordinate and target-coordinate uncertainty
 * independently, then checks the affine-coordinate invariance relation:
 *
 *   u_target^2 = a_output^2 * u_source^2
 *
 * It does not claim that either supplied model or its sensitivities are true.
 */
final class NormalizedUncertaintyPropagationPipeline
{
    public const VERSION = 'AL-186.18-PHP-0.1.0';

    private UnitAwareMeasurementModelNormalizer $normalizer;
    private CalibrationUncertaintyPropagationEngine $propagationEngine;

    public function __construct(
        ?UnitAwareMeasurementModelNormalizer $normalizer = null,
        ?CalibrationUncertaintyPropagationEngine $propagationEngine = null
    ) {
        $this->normalizer = $normalizer ?? new UnitAwareMeasurementModelNormalizer();
        $this->propagationEngine = $propagationEngine ?? new CalibrationUncertaintyPropagationEngine();
    }

    /**
     * Input schema:
     * model_id, input_quantities[], covariance_matrix,
     * output_from_unit, output_to_unit, output_quantity_kind.
     * Each input has quantity_id, value, from_unit, to_unit, quantity_kind,
     * sensitivity_coefficient. Optional coverage_factor, numeric_tolerance.
     *
     * @param array<string,mixed> $model
     * @return array<string,mixed>
     */
    public function run(array $model): array
    {
        $issues = [];
        $warnings = [];
        foreach (['model_id', 'input_quantities', 'covariance_matrix', 'output_from_unit', 'output_to_unit', 'output_quantity_kind'] as $field) {
            if (!array_key_exists($field, $model)) $issues[] = $this->issue('MODEL_FIELD_MISSING', $field);
        }
        if (!is_string($model['model_id'] ?? null) || trim($model['model_id']) === '') {
            $issues[] = $this->issue('MODEL_ID_INVALID', 'model_id');
        }
        if (!is_array($model['input_quantities'] ?? null) || !array_is_list($model['input_quantities'] ?? [])) {
            $issues[] = $this->issue('INPUT_QUANTITIES_INVALID', 'input_quantities');
        }
        if ($issues !== []) return $this->report('INVALID_INPUT', $model, $issues, $warnings, null);

        $normalization = $this->normalizer->normalize($model);
        if (($normalization['status'] ?? null) !== 'NORMALIZED') {
            $issues[] = $this->issue('NORMALIZATION_STAGE_FAILED', 'normalization', $normalization);
            return $this->report('NORMALIZATION_FAILED', $model, $issues, $warnings, [
                'normalization_report' => $normalization,
                'propagation_report' => null,
            ]);
        }
        $normalized = $normalization['result'];
        $sourceInputs = $model['input_quantities'];
        $normalizedInputs = $normalized['normalized_inputs'];
        $sourceOrder = array_values(array_map(static fn(array $x): string => $x['quantity_id'], $sourceInputs));
        $normalizedOrder = $normalized['input_order'];
        if ($sourceOrder !== $normalizedOrder || count($sourceInputs) !== count($normalizedInputs)) {
            $issues[] = $this->issue('INPUT_ORDER_MISMATCH', 'normalization.result.input_order');
            return $this->report('ORDER_VALIDATION_FAILED', $model, $issues, $warnings, [
                'normalization_report' => $normalization,
                'propagation_report' => null,
            ]);
        }

        $sourcePropagationModel = [
            'model_id' => $model['model_id'] . ':source',
            'output_unit' => $model['output_from_unit'],
            'input_quantities' => [],
        ];
        foreach ($sourceInputs as $input) {
            $sourcePropagationModel['input_quantities'][] = [
                'quantity_id' => $input['quantity_id'],
                'value' => $input['value'],
                'unit' => $input['from_unit'],
                'sensitivity_coefficient' => $input['sensitivity_coefficient'],
            ];
        }
        $targetPropagationModel = [
            'model_id' => $model['model_id'] . ':normalized',
            'output_unit' => $model['output_to_unit'],
            'input_quantities' => [],
        ];
        foreach ($normalizedInputs as $input) {
            $targetPropagationModel['input_quantities'][] = [
                'quantity_id' => $input['quantity_id'],
                'value' => $input['normalized_value'],
                'unit' => $input['to_unit'],
                'sensitivity_coefficient' => $normalized['normalized_sensitivity_coefficients'][$_index = count($targetPropagationModel['input_quantities'])],
            ];
        }

        $options = [];
        if (array_key_exists('coverage_factor', $model)) $options['coverage_factor'] = $model['coverage_factor'];
        if (array_key_exists('numeric_tolerance', $model)) $options['numeric_tolerance'] = $model['numeric_tolerance'];

        $sourcePropagation = $this->propagationEngine->propagate(
            $sourcePropagationModel,
            $normalized['source_covariance_matrix'],
            $options
        );
        if (!in_array($sourcePropagation['status'] ?? null, ['CALCULATED', 'CALCULATED_WITH_WARNINGS'], true)) {
            $issues[] = $this->issue('SOURCE_PROPAGATION_STAGE_FAILED', 'source_propagation', $sourcePropagation);
            return $this->report('SOURCE_PROPAGATION_FAILED', $model, $issues, $warnings, [
                'normalization_report' => $normalization,
                'source_propagation_report' => $sourcePropagation,
                'target_propagation_report' => null,
            ]);
        }

        $targetPropagation = $this->propagationEngine->propagate(
            $targetPropagationModel,
            $normalized['normalized_covariance_matrix'],
            $options
        );
        if (!in_array($targetPropagation['status'] ?? null, ['CALCULATED', 'CALCULATED_WITH_WARNINGS'], true)) {
            $issues[] = $this->issue('TARGET_PROPAGATION_STAGE_FAILED', 'target_propagation', $targetPropagation);
            return $this->report('TARGET_PROPAGATION_FAILED', $model, $issues, $warnings, [
                'normalization_report' => $normalization,
                'source_propagation_report' => $sourcePropagation,
                'target_propagation_report' => $targetPropagation,
            ]);
        }

        $outputScale = $normalized['output']['differential_scale'];
        $expectedTargetVariance = $sourcePropagation['result']['combined_variance'] * $outputScale * $outputScale;
        $actualTargetVariance = $targetPropagation['result']['combined_variance'];
        $tolerance = $model['numeric_tolerance'] ?? 1.0e-12;
        if (!is_int($tolerance) && !is_float($tolerance)) {
            $issues[] = $this->issue('NUMERIC_TOLERANCE_INVALID', 'numeric_tolerance');
            return $this->report('INVALID_INPUT', $model, $issues, $warnings, [
                'normalization_report' => $normalization,
                'source_propagation_report' => $sourcePropagation,
                'target_propagation_report' => $targetPropagation,
            ]);
        }
        $tolerance = (float) $tolerance;
        if (!is_finite($tolerance) || $tolerance < 0.0) {
            $issues[] = $this->issue('NUMERIC_TOLERANCE_INVALID', 'numeric_tolerance');
            return $this->report('INVALID_INPUT', $model, $issues, $warnings, null);
        }
        $difference = abs($actualTargetVariance - $expectedTargetVariance);
        $allowedDifference = $tolerance * max(1.0, abs($actualTargetVariance), abs($expectedTargetVariance));
        $invariantPassed = $difference <= $allowedDifference;
        if (!$invariantPassed) {
            $issues[] = $this->issue('UNIT_INVARIANCE_CHECK_FAILED', 'result.invariance_check', [
                'expected_target_variance' => $expectedTargetVariance,
                'actual_target_variance' => $actualTargetVariance,
                'absolute_difference' => $difference,
                'allowed_difference' => $allowedDifference,
            ]);
            return $this->report('INVARIANCE_FAILED', $model, $issues, $warnings, [
                'normalization_report' => $normalization,
                'source_propagation_report' => $sourcePropagation,
                'target_propagation_report' => $targetPropagation,
                'invariance_check' => [
                    'passed' => false,
                    'expected_target_variance' => $expectedTargetVariance,
                    'actual_target_variance' => $actualTargetVariance,
                    'absolute_difference' => $difference,
                    'allowed_difference' => $allowedDifference,
                ],
            ]);
        }

        if (($sourcePropagation['status'] ?? null) === 'CALCULATED_WITH_WARNINGS'
            || ($targetPropagation['status'] ?? null) === 'CALCULATED_WITH_WARNINGS') {
            $warnings[] = $this->issue('PROPAGATION_STAGE_WARNING', 'propagation');
        }
        $details = [
            'normalization_report' => $normalization,
            'source_propagation_report' => $sourcePropagation,
            'target_propagation_report' => $targetPropagation,
            'invariance_check' => [
                'passed' => true,
                'equation' => 'variance_target = output_differential_scale^2 * variance_source',
                'output_differential_scale' => $outputScale,
                'expected_target_variance' => $expectedTargetVariance,
                'actual_target_variance' => $actualTargetVariance,
                'absolute_difference' => $difference,
                'allowed_difference' => $allowedDifference,
                'relative_difference' => $expectedTargetVariance == 0.0
                    ? null
                    : $difference / abs($expectedTargetVariance),
            ],
            'final_result' => [
                'output_unit' => $model['output_to_unit'],
                'combined_variance' => $actualTargetVariance,
                'combined_standard_uncertainty' => $targetPropagation['result']['combined_standard_uncertainty'],
                'coverage_factor' => $targetPropagation['result']['coverage_factor'],
                'expanded_uncertainty' => $targetPropagation['result']['expanded_uncertainty'],
                'variance_contribution_matrix' => $targetPropagation['result']['variance_contribution_matrix'],
            ],
            'stage_versions' => [
                'pipeline' => self::VERSION,
                'normalizer' => UnitAwareMeasurementModelNormalizer::VERSION,
                'propagation' => CalibrationUncertaintyPropagationEngine::VERSION,
            ],
            'claims' => [
                'normalization_completed' => true,
                'source_covariance_propagation_completed' => true,
                'target_covariance_propagation_completed' => true,
                'unit_invariance_checked' => true,
                'physical_model_rederived' => false,
                'sensitivities_independently_verified' => false,
            ],
        ];
        $fingerprintPayload = [
            'model_id' => $model['model_id'],
            'stage_versions' => $details['stage_versions'],
            'normalization_fingerprint' => $normalized['normalization_record_sha256'] ?? null,
            'source_variance' => $sourcePropagation['result']['combined_variance'],
            'target_variance' => $actualTargetVariance,
            'invariance_check' => $details['invariance_check'],
        ];
        $details['pipeline_record_sha256'] = hash(
            'sha256',
            json_encode($fingerprintPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)
        );
        $details['provenance_payload'] = $fingerprintPayload;
        return $this->report($warnings === [] ? 'COMPLETED' : 'COMPLETED_WITH_WARNINGS', $model, $issues, $warnings, $details);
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
            'schema_id' => 'ithink.normalized-uncertainty-pipeline-report',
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
                'pipeline_completed' => in_array($status, ['COMPLETED', 'COMPLETED_WITH_WARNINGS'], true),
                'unit_invariance_verified_within_tolerance' => $details['invariance_check']['passed'] ?? false,
                'measurement_model_correctness_proven' => false,
                'coverage_probability_established' => false,
                'fitness_for_purpose_assessed' => false,
            ],
            'limitations' => [
                'The pipeline checks numerical invariance of first-order propagated variance under the supplied affine unit-coordinate transformations; it does not prove the physical model.',
                'Both source and target calculations use the same AL-186.13 implementation and are not independent software implementations.',
                'Sensitivity coefficients are supplied inputs transformed by AL-186.17; they are not independently derived or validated.',
                'Covariance positive-semidefiniteness is checked by AL-186.13, but the correctness and provenance of covariance entries are not independently authenticated.',
                'The pipeline supports one scalar output and affine unit transformations only.',
                'Coverage factor multiplication does not establish a coverage probability.',
                'Floating-point tolerance is part of the declared calculation contract; exact arithmetic is not provided.',
            ],
        ];
    }
}
