# AL-186.18 — Normalized Uncertainty Propagation Pipeline

**ID:** AL-186.18  
**Version:** 1.0.0  
**Component:** `AGI_php/src/NormalizedUncertaintyPropagationPipeline.php`  
**Status:** L1 — initial deterministic integration implementation; tests not run.  
**Parent:** AL-186.17 Unit-Aware Measurement Model Normalizer.  
**Dependencies:** AL-186.16, AL-186.17, AL-186.13.  
**Validation plan:** EXP-118, T18618-01–T18618-40.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.18 connects three existing components into a staged calculation pipeline:

1. AL-186.17 normalizes the declared measurement-model coordinates, values, covariance matrix and sensitivities through AL-186.16.
2. AL-186.13 propagates uncertainty in the original/source coordinate system.
3. AL-186.13 propagates uncertainty again in the normalized/target coordinate system.
4. AL-186.18 checks whether the two results satisfy the expected affine unit-coordinate invariance relation within a declared numeric tolerance.
5. The pipeline returns stage reports, final target-unit uncertainty, pairwise variance contributions, provenance and explicit limitations.

The pipeline is not a new physical-model solver. It does not derive the measurement equation, infer sensitivity coefficients, authenticate calibration evidence, or establish fitness for purpose.

## 2. Mathematical basis

Let the source input vector be transformed into target coordinates by:

`x' = A_x x + b_x`

and the scalar output by:

`y' = a_y y + b_y`

The covariance and sensitivity transformations are:

`U' = A_x U A_x^T`

`J' = a_y J A_x^{-1}`

The source-coordinate first-order propagated variance is:

`u_y^2 = J U J^T`

The target-coordinate calculation is:

`u_{y'}^2 = J' U' J'^T`

Substitution gives:

`u_{y'}^2 = a_y^2 J U J^T = a_y^2 u_y^2`

Therefore the invariance condition is:

`variance_target = output_differential_scale^2 * variance_source`

and standard uncertainty must satisfy:

`u_target = abs(output_differential_scale) * u_source`

Affine offsets do not enter these expressions. They affect absolute point values but not covariance, variance, standard uncertainty or first-order differentials.

## 3. Input contract

Required top-level fields:
- `model_id`: stable non-empty identifier;
- `input_quantities`: ordered list;
- `covariance_matrix`: square matrix with rows and columns matching the input list order;
- `output_from_unit`;
- `output_to_unit`;
- `output_quantity_kind`: linear, point or interval.

Each input quantity requires:
- `quantity_id`: unique non-empty identifier;
- `value`: finite source-coordinate value;
- `from_unit`;
- `to_unit`;
- `quantity_kind`: linear, point or interval;
- `sensitivity_coefficient`: source output units per source input unit.

Optional fields:
- `output_value`;
- `output_variance`;
- `output_standard_uncertainty`;
- `coverage_factor`;
- `numeric_tolerance`.

The pipeline does not accept a missing covariance matrix and does not synthesize zero covariance entries. The caller must provide a complete covariance matrix in exactly the declared input order.

## 4. Stage architecture

### Stage A — input gate

The pipeline validates required top-level fields, model identity and ordered input-list shape. Detailed semantic and unit validation is delegated to AL-186.17 and AL-186.16.

### Stage B — unit-aware normalization

AL-186.17 is called once. A status other than `NORMALIZED` terminates the pipeline with `NORMALIZATION_FAILED`. The complete normalizer report is retained.

The pipeline verifies that the input identifier sequence in the source model equals the sequence returned by the normalizer. It never sorts or reorders variables.

### Stage C — source-coordinate propagation

The pipeline constructs the AL-186.13 model using:
- original input values;
- original input unit identifiers;
- original source sensitivity coefficients;
- original output unit.

It passes the source covariance matrix preserved by AL-186.17 to AL-186.13.

### Stage D — target-coordinate propagation

The pipeline constructs a second AL-186.13 model using:
- normalized input values;
- declared target input units;
- normalized sensitivity coefficients;
- declared target output unit.

It passes the normalized covariance matrix produced by AL-186.17 to AL-186.13.

### Stage E — invariance verification

Let `s_y` be the output differential scale reported by AL-186.17. The expected target variance is:

`expected = source_variance * s_y * s_y`

The actual target variance is the result independently calculated by the second AL-186.13 call.

The check passes if:

`abs(actual - expected) <= tolerance * max(1, abs(actual), abs(expected))`

The tolerance must be finite and nonnegative. It is an explicit numerical acceptance threshold, not a physical uncertainty or confidence interval.

### Stage F — final report

On success, the pipeline returns both stage reports, the invariance check, target-unit combined variance, target-unit standard uncertainty, optional expanded uncertainty, the complete variance contribution matrix, component versions and a deterministic SHA-256 provenance fingerprint.

## 5. Status model

- `INVALID_INPUT`: top-level request invalid.
- `NORMALIZATION_FAILED`: AL-186.17 did not normalize the model.
- `ORDER_VALIDATION_FAILED`: source and normalized input order differ.
- `SOURCE_PROPAGATION_FAILED`: AL-186.13 rejected source-coordinate propagation.
- `TARGET_PROPAGATION_FAILED`: AL-186.13 rejected target-coordinate propagation.
- `INVARIANCE_FAILED`: both propagation stages completed but the expected variance relation failed.
- `COMPLETED`: all stages and invariance check passed without warnings.
- `COMPLETED_WITH_WARNINGS`: all stages and invariance check passed, but one propagation stage returned warnings.

Nested reports are preserved in stage failure results. A failed stage must not be represented as a successful complete pipeline.

## 6. Output and provenance

Successful output contains:
- AL-186.17 normalization report;
- source-coordinate AL-186.13 propagation report;
- target-coordinate AL-186.13 propagation report;
- source and target combined variances;
- expected target variance;
- actual target variance;
- absolute and relative numerical difference;
- allowed difference;
- pass/fail invariance flag;
- target-unit variance contribution matrix;
- target-unit combined standard uncertainty;
- optional coverage factor and expanded uncertainty;
- pipeline, normalizer and propagation-engine versions;
- provenance payload and SHA-256 fingerprint.

The fingerprint is a deterministic integrity checksum for the serialized payload. It is not a digital signature, trusted timestamp, independent attestation or proof of measurement correctness.

## 7. API example

```php
$pipeline = new NormalizedUncertaintyPropagationPipeline();

$result = $pipeline->run([
    'model_id' => 'linear-position-model',
    'input_quantities' => [
        [
            'quantity_id' => 'position',
            'value' => 2.0,
            'from_unit' => 'm',
            'to_unit' => 'mm',
            'quantity_kind' => 'linear',
            'sensitivity_coefficient' => 3.0,
        ],
        [
            'quantity_id' => 'time',
            'value' => 4.0,
            'from_unit' => 's',
            'to_unit' => 'ms',
            'quantity_kind' => 'linear',
            'sensitivity_coefficient' => 2.0,
        ],
    ],
    'covariance_matrix' => [
        [0.01, 0.002],
        [0.002, 0.04],
    ],
    'output_from_unit' => 'm',
    'output_to_unit' => 'mm',
    'output_quantity_kind' => 'linear',
    'coverage_factor' => 2.0,
    'numeric_tolerance' => 1.0e-10,
]);
```

This is an API-shape example, not a validated physical measurement model. The sensitivity coefficients and covariance entries are illustrative inputs.

## 8. Failure handling

A pipeline stage failure terminates downstream processing. The pipeline must not:
- continue to target propagation after normalization failure;
- continue to invariance verification after either propagation failure;
- silently substitute missing matrix entries;
- infer independent inputs;
- reorder variables to make dimensions appear compatible;
- replace a failed invariance check with a warning-only success;
- suppress nested diagnostics from the failing component.

The stage report is retained to make the failure inspectable.

## 9. Procedures AL18618.01–AL18618.40

01. Define the pipeline as an integration layer, not a new physical model.
02. Require a stable model identifier.
03. Require an ordered input quantity list.
04. Require a complete source covariance matrix.
05. Require explicit source and target input units.
06. Require explicit quantity semantics for every input.
07. Require explicit source and target output units.
08. Require explicit output quantity semantics.
09. Delegate unit conversion to AL-186.17 and AL-186.16.
10. Stop when normalization fails.
11. Preserve the complete normalization report.
12. Compare source and normalized input identifier order.
13. Reject any input-order mismatch.
14. Construct a source-coordinate propagation model.
15. Preserve source-coordinate sensitivity coefficients.
16. Pass the original covariance matrix to AL-186.13.
17. Stop when source propagation fails.
18. Construct a target-coordinate propagation model.
19. Preserve normalized input values and target units.
20. Pass normalized sensitivity coefficients to AL-186.13.
21. Pass normalized covariance to AL-186.13.
22. Stop when target propagation fails.
23. Obtain the output differential scale from AL-186.17.
24. Calculate expected target variance from source variance and output scale.
25. Compare expected and actual target variance.
26. Require finite nonnegative numerical tolerance.
27. Use a scale-aware absolute difference threshold.
28. Return INVARIANCE_FAILED when the comparison fails.
29. Preserve both propagation reports.
30. Preserve pairwise target variance contributions.
31. Preserve target combined variance.
32. Preserve target combined standard uncertainty.
33. Preserve optional expanded uncertainty without inferring coverage probability.
34. Preserve warnings from either propagation stage.
35. Preserve component versions.
36. Preserve normalization provenance fingerprint.
37. Construct deterministic pipeline provenance.
38. Calculate pipeline SHA-256 fingerprint.
39. State that physical-model correctness is not proven.
40. Return explicit stage status, claims and limitations.

## 10. Invariants INV18618-01–INV18618-40

01. AL-186.17 is the only normalization component called by the pipeline.
02. AL-186.13 is the propagation component used for both coordinate systems.
03. Unit definitions are not duplicated in AL-186.18.
04. The input model identifier is preserved in the outer report.
05. Source input order is preserved.
06. Normalized input order must equal source input order.
07. Covariance row and column order must match the declared input order.
08. No covariance entry is inferred.
09. No independence assumption is introduced.
10. A normalization failure prevents propagation.
11. A source propagation failure prevents target propagation.
12. A target propagation failure prevents invariance success.
13. Source propagation uses source sensitivities.
14. Target propagation uses normalized sensitivities.
15. Source propagation uses source covariance.
16. Target propagation uses normalized covariance.
17. Source propagation uses source output units.
18. Target propagation uses target output units.
19. The output differential scale comes from the normalization report.
20. Affine offsets do not enter variance invariance.
21. Expected target variance is source variance times output scale squared.
22. Actual target variance comes from target AL-186.13 calculation.
23. Tolerance must be finite.
24. Tolerance must be nonnegative.
25. Invariance is checked using a scale-aware difference.
26. Failed invariance is not reported as successful completion.
27. Both stage reports are retained on completed runs.
28. Stage diagnostics are retained on failed runs.
29. Target pairwise contributions remain available.
30. Target combined variance remains available.
31. Target standard uncertainty remains available.
32. Coverage factor is not treated as proof of coverage probability.
33. Component versions are recorded.
34. Normalization fingerprint is retained.
35. Pipeline fingerprint covers its declared provenance payload.
36. Fingerprint is not a digital signature.
37. The same AL-186.13 implementation is used in both coordinate systems.
38. Numerical invariance is not independent software verification.
39. Physical model correctness is not inferred.
40. Measurement fitness for purpose is not inferred.

## 11. Test scenarios T18618-01–T18618-40

01. Complete single-input model passes all pipeline stages.
02. Complete two-input model passes all pipeline stages.
03. Source input order is preserved in normalized input order.
04. Deliberately mismatched input order is rejected.
05. Missing model identifier is rejected.
06. Missing input covariance matrix is rejected.
07. Normalization failure stops the pipeline.
08. Unknown input unit produces normalization failure.
09. Incompatible input dimensions produce normalization failure.
10. Invalid quantity semantics produce normalization failure.
11. Source covariance with invalid dimensions fails source propagation.
12. Source covariance with non-finite entry fails source propagation.
13. Source covariance that is not symmetric fails source propagation.
14. Source covariance that is not positive semidefinite fails source propagation.
15. Target covariance validation failure is preserved as target-stage failure.
16. Source sensitivity values are passed unchanged to source propagation.
17. Normalized sensitivity values are passed to target propagation.
18. Source covariance is passed to source propagation.
19. Normalized covariance is passed to target propagation.
20. Input scale change from metres to millimetres preserves output physical variance after output scaling.
21. Output scale change from metres to millimetres multiplies variance by one million.
22. Input and output scale changes are applied together.
23. Nonzero cross-covariance remains represented in target contribution matrix.
24. Correlated inputs are not treated as independent.
25. Celsius point offset does not affect propagated variance.
26. Celsius-to-kelvin point conversion uses differential scale for uncertainty.
27. Celsius interval conversion uses no point offset.
28. Fahrenheit point conversion does not inject offset into covariance.
29. Output differential scale is taken from normalization report.
30. Non-finite tolerance is rejected.
31. Negative tolerance is rejected.
32. Zero tolerance requires exact floating-point equality.
33. Invariance mismatch returns INVARIANCE_FAILED.
34. Both propagation reports are retained after successful invariance check.
35. Target variance contribution matrix is retained.
36. Target combined standard uncertainty is retained.
37. Optional coverage factor produces expanded uncertainty.
38. Warnings from a propagation stage produce COMPLETED_WITH_WARNINGS.
39. Same input and deterministic stage reports reproduce the same pipeline fingerprint.
40. Report explicitly avoids claiming physical-model proof or coverage probability.

## 12. Worked invariance example

Assume one input coordinate is converted from metres to millimetres, so its input scale is 1000. The output is converted from metres to millimetres, so its output scale is also 1000.

The transformed sensitivity is:

`J' = 1000 J / 1000 = J`

The transformed input variance is multiplied by 1,000,000. Therefore the target propagated output variance is multiplied by 1,000,000, exactly matching the output coordinate scale squared.

If only the input coordinate is rescaled and the output coordinate remains unchanged, the sensitivity changes inversely and the propagated output variance remains numerically invariant.

## 13. Integration boundaries

- AL-186.16 owns the SI and selected non-SI unit registry and conversion semantics.
- AL-186.17 owns coordinated conversion of values, covariance and sensitivity coordinates.
- AL-186.13 owns covariance validation and first-order uncertainty propagation.
- AL-186.18 owns stage orchestration, order checks, invariance comparison and combined provenance.
- AL-186.14 may supply sensitivities, but AL-186.18 does not independently verify them.
- AL-186.15 may provide dimensional analysis, but this pipeline does not replace dimensional consistency checks.

## 14. Limitations and future work

Current implementation:
- supports one scalar output;
- uses affine unit transformations only;
- runs source and target calculations using the same AL-186.13 implementation;
- does not independently verify sensitivities;
- does not re-derive the physical model;
- does not authenticate covariance provenance;
- does not infer probability distributions or degrees of freedom;
- does not establish coverage probability from a coverage factor;
- does not provide exact or arbitrary-precision arithmetic;
- does not establish measurement fitness for purpose.

Future work may add multi-output Jacobians, block covariance propagation, explicit dimensional signatures, independently implemented reference calculations, uncertainty-distribution metadata, and richer evidence authentication. Those features must be separate, versioned changes and must not be implied by this implementation.

## 15. Acceptance and maturity

Acceptance requires independently checked fixtures for:
- source and target propagation;
- linear input and output scale changes;
- affine point and interval semantics;
- correlated input covariance;
- order mismatch;
- all stage-failure paths;
- invariance tolerance boundaries;
- deterministic provenance.

Tests, GitHub Actions and CI are not run as part of this publication. All 40 new scenarios remain NOT_STARTED. AL-186.18 remains L1.

**Conclusion:** AL-186.18 joins unit-aware normalization and first-order uncertainty propagation into a staged, inspectable pipeline. It explicitly checks numerical variance invariance under the declared unit-coordinate transformation while preserving the complete source and target evidence chain.
