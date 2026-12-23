# AL-186.17 — Unit-Aware Measurement Model Normalizer

**ID:** AL-186.17  
**Version:** 1.0.0  
**Component:** `AGI_php/src/UnitAwareMeasurementModelNormalizer.php`  
**Status:** L1 — initial deterministic PHP implementation; tests not run.  
**Parent:** AL-186.16 SI Unit Registry and Conversion Engine.  
**Validation plan:** EXP-118, T18617-01–T18617-40.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.17 transforms a supplied first-order measurement-model representation from one declared unit coordinate system into another. It must preserve the mathematical relationships between:
- input quantity values;
- input covariance matrix;
- first-order sensitivity coefficients;
- optional output value;
- optional output variance;
- optional output standard uncertainty.

It delegates all individual unit conversion decisions to AL-186.16. It does not duplicate or silently reinterpret the unit registry.

The normalizer is a coordinate transformation engine, not a physical-model solver, calibration verifier, uncertainty estimator, or measurement certificate issuer.

## 2. Mathematical contract

For an affine coordinate transformation of the input vector:

`x' = A_x x + b_x`

and output coordinate:

`y' = A_y y + b_y`

the covariance transformation is:

`U' = A_x U A_x^T`

The first-order sensitivity row transforms as:

`J' = A_y J A_x^{-1}`

For a single scalar output and independent unit scaling per input, A_x is diagonal with entries a_i and A_y is the scalar a_y:

`U'_{ij} = a_i U_{ij} a_j`

`J'_i = a_y J_i / a_i`

Output variance and standard uncertainty transform as:

`u'^2(y) = a_y^2 u^2(y)`

`u'(y) = |a_y| u(y)`

Offsets b_x and b_y affect point values only. They do not affect covariance, variance, standard uncertainty, or local first-order differential sensitivities under an affine transformation.

## 3. Coordinate conventions

Every input quantity declares:
- `quantity_id`;
- `value`;
- `from_unit`;
- `to_unit`;
- `quantity_kind`: linear, point, or interval;
- `sensitivity_coefficient`, expressed as source-output units per source-input unit.

The model declares:
- `model_id`;
- ordered `input_quantities`;
- `covariance_matrix`, whose row/column order exactly matches input_quantities;
- `output_from_unit`;
- `output_to_unit`;
- `output_quantity_kind`;
- optional `output_value`;
- optional `output_variance`;
- optional `output_standard_uncertainty`;
- optional `numeric_tolerance`.

Input order is semantic. The engine does not sort inputs by identifier, infer order from associative keys, or silently reorder a covariance matrix.

## 4. Affine units and differential semantics

AL-186.16 handles linear, point and interval conversions.

For a point-valued temperature variable, its value is converted using point semantics, including the affine offset. However, covariance and sensitivity transformations use the corresponding interval scale, not the point offset.

For a temperature interval, conversion uses the interval scale and no offset. For an interval expressed in an ordinary linear unit (for example a length difference in metres), the normalizer routes the conversion through AL-186.16's linear scale path because the registry reserves its interval kind for affine temperature interval definitions. Both paths are offset-free.

For ordinary linear variables, the scale factor is obtained through an explicit AL-186.16 conversion record.

The normalizer derives each differential scale by requesting a one-unit conversion using the appropriate differential semantics. It never uses the converted point's offset as a covariance scale.

## 5. Transformation procedure

1. Validate model identity and required fields.
2. Validate that input quantities form an ordered list.
3. Validate unique non-empty quantity identifiers.
4. Validate finite input values and sensitivity coefficients.
5. Validate declared unit strings and quantity semantics.
6. Ask AL-186.16 to convert every input value.
7. Ask AL-186.16 for each input differential scale.
8. Preserve each unit conversion record and its registry provenance.
9. Validate output unit declarations and output semantics.
10. Obtain the output differential scale through AL-186.16.
11. If output_value is supplied, convert it using output point/linear/interval semantics.
12. Validate covariance matrix shape and finite entries.
13. Validate covariance symmetry against explicit numeric tolerance.
14. Preserve the declared variable order.
15. Transform covariance entries using a_i U_ij a_j.
16. Transform each sensitivity using a_y J_i / a_i.
17. If output variance is supplied, transform it using a_y squared.
18. If output standard uncertainty is supplied, transform it using absolute a_y.
19. Reject non-finite transformed values.
20. Construct a complete provenance record.
21. Calculate SHA-256 over the deterministic serialized provenance payload.
22. Return NORMALIZED only when all required transformations succeeded.

## 6. API example

```php
$normalizer = new UnitAwareMeasurementModelNormalizer();

$result = $normalizer->normalize([
    'model_id' => 'linear-position-model',
    'input_quantities' => [
        [
            'quantity_id' => 'velocity',
            'value' => 2.0,
            'from_unit' => 'm',
            'to_unit' => 'm',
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
    'output_value' => 8.0,
]);
```

The example illustrates the API shape only. It is not a claim that the illustrative sensitivities and covariance values have been independently derived or validated.

## 7. Output contract

Statuses:
- `NORMALIZED`;
- `INVALID`.

The result preserves:
- ordered normalized input records;
- source and normalized covariance matrices;
- source and normalized sensitivity coefficients;
- output unit declarations and differential scale;
- optional normalized output value;
- optional normalized output variance;
- optional normalized output standard uncertainty;
- exact transformation equations;
- AL-186.16 conversion records;
- engine and registry version identifiers;
- normalization provenance payload;
- SHA-256 fingerprint of that payload;
- explicit claims and limitations.

The fingerprint is an integrity checksum over the recorded payload. It is not a digital signature, trusted timestamp, third-party attestation, or proof that the supplied source model is correct.

## 8. Diagnostics

- MODEL_FIELD_MISSING
- MODEL_ID_INVALID
- INPUT_QUANTITIES_INVALID
- INPUT_QUANTITY_INVALID
- INPUT_ID_MISSING_OR_DUPLICATE
- INPUT_UNIT_INVALID
- QUANTITY_KIND_INVALID
- INPUT_VALUE_NOT_FINITE
- SENSITIVITY_NOT_FINITE
- INPUT_UNIT_CONVERSION_FAILED
- INPUT_DIFFERENTIAL_SCALE_FAILED
- INPUT_SCALE_INVALID
- OUTPUT_QUANTITY_KIND_INVALID
- OUTPUT_UNIT_INVALID
- COVARIANCE_DIMENSION_MISMATCH
- COVARIANCE_ROW_DIMENSION_INVALID
- COVARIANCE_ENTRY_NOT_FINITE
- INPUT_NORMALIZATION_INCOMPLETE
- OUTPUT_DIFFERENTIAL_SCALE_FAILED
- OUTPUT_SCALE_INVALID
- OUTPUT_VALUE_NOT_FINITE
- OUTPUT_VALUE_CONVERSION_FAILED
- NUMERIC_TOLERANCE_INVALID
- COVARIANCE_MATRIX_NOT_SYMMETRIC
- NORMALIZED_COVARIANCE_NOT_FINITE
- NORMALIZED_SENSITIVITY_NOT_FINITE
- OUTPUT_VARIANCE_INVALID
- NORMALIZED_OUTPUT_VARIANCE_NOT_FINITE
- OUTPUT_STANDARD_UNCERTAINTY_INVALID
- NORMALIZED_OUTPUT_UNCERTAINTY_NOT_FINITE

Nested AL-186.16 diagnostics are retained in the details of the corresponding normalizer issue.

## 9. Procedures AL18617.01–AL18617.40

01. Define the model-normalization purpose and explicit non-goals.
02. Require stable model identity.
03. Require an ordered list of input quantities.
04. Require unique quantity identifiers.
05. Preserve input order as covariance row/column order.
06. Require explicit source and target units per input.
07. Require explicit linear, point or interval semantics.
08. Require finite source input values.
09. Require finite source sensitivity coefficients.
10. Delegate input value conversion to AL-186.16.
11. Delegate input differential-scale derivation to AL-186.16.
12. Use interval semantics for the differential of point-valued affine quantities.
13. Preserve affine point offsets only in converted point values.
14. Exclude affine offsets from covariance transformations.
15. Exclude affine offsets from sensitivity transformations.
16. Require explicit output source and target units.
17. Require explicit output quantity semantics.
18. Derive output differential scale using AL-186.16.
19. Convert optional output point values using point semantics.
20. Convert optional output linear values using linear semantics.
21. Validate covariance matrix row and column counts.
22. Validate every covariance entry is finite.
23. Validate covariance symmetry with explicit tolerance.
24. Do not infer independence or fill missing covariance values.
25. Transform covariance by A U A-transpose.
26. Transform sensitivity by A-output J inverse-A-input.
27. Transform optional output variance by output scale squared.
28. Transform optional standard uncertainty by absolute output scale.
29. Preserve the source covariance matrix.
30. Preserve the normalized covariance matrix.
31. Preserve source sensitivities.
32. Preserve normalized sensitivities.
33. Preserve input conversion evidence.
34. Preserve output conversion evidence.
35. Preserve engine and unit-registry versions.
36. Reject non-finite transformed covariance entries.
37. Reject non-finite transformed sensitivities.
38. Reject non-finite transformed output uncertainty quantities.
39. Produce a deterministic provenance payload and SHA-256 fingerprint.
40. Return explicit claims, limitations and stable diagnostics.

## 10. Invariants INV18617-01–INV18617-40

01. No unit conversion is performed outside AL-186.16.
02. A normalized model retains its model identifier.
03. Input identifiers are unique.
04. Input ordering is preserved.
05. Covariance ordering exactly follows input ordering.
06. Source and target unit declarations are explicit.
07. Quantity semantics are explicit.
08. Non-finite input values are rejected.
09. Non-finite sensitivity coefficients are rejected.
10. Unit conversion failures prevent NORMALIZED status.
11. Differential scales are obtained through explicit unit-engine calls.
12. Differential scales are finite and non-zero.
13. Point-value conversion may include an offset.
14. Point covariance conversion never includes an offset.
15. Point sensitivity conversion never includes an offset.
16. Interval conversion never includes an affine offset.
17. Covariance transforms use both input scale factors.
18. Cross-covariance is not discarded.
19. No independence assumption is introduced.
20. No missing covariance entry is replaced by zero.
21. Matrix dimensions must equal input count.
22. Every covariance entry must be finite.
23. Covariance symmetry is checked.
24. Symmetry tolerance is explicit and nonnegative.
25. Input covariance PSD is not claimed to be verified by this component.
26. Sensitivities are transformed with output/input differential scales.
27. Output offsets do not affect sensitivities.
28. Output variance uses squared output scale.
29. Output standard uncertainty uses absolute output scale.
30. Optional output quantities remain optional.
31. Transformed values must remain finite.
32. Source covariance remains available in the report.
33. Normalized covariance remains available in the report.
34. Source sensitivities remain available in the report.
35. Normalized sensitivities remain available in the report.
36. Unit conversion provenance is retained.
37. Registry and engine versions are retained.
38. Fingerprint is not treated as a digital signature.
39. Coordinate normalization is not physical-model re-derivation.
40. Coverage probability and measurement fitness are not inferred.

## 11. Test scenarios T18617-01–T18617-40

01. Normalize a single metre-valued input to millimetres.
02. Normalize a single millimetre-valued input to metres.
03. Normalize two inputs while preserving their declared order.
04. Reject duplicate input identifiers.
05. Reject an empty input list.
06. Reject non-finite input value.
07. Reject non-finite sensitivity coefficient.
08. Reject unknown source unit.
09. Reject unknown target unit.
10. Reject incompatible source and target dimensions.
11. Transform a 1×1 covariance matrix by the square of the input scale.
12. Transform a 2×2 covariance matrix using both diagonal scale factors.
13. Preserve non-zero cross-covariance after unit conversion.
14. Preserve zero cross-covariance without claiming independence.
15. Reject covariance matrix with wrong row count.
16. Reject covariance row with wrong column count.
17. Reject non-finite covariance entry.
18. Reject asymmetric covariance matrix beyond tolerance.
19. Accept a symmetric covariance matrix within declared tolerance.
20. Transform sensitivity when only input units change.
21. Transform sensitivity when only output units change.
22. Transform sensitivity when both input and output units change.
23. Verify J_target = a_output × J_source / a_input.
24. Convert absolute Celsius point to kelvin point.
25. Convert Fahrenheit point to Celsius point.
26. Confirm Celsius point offset does not enter covariance scale.
27. Confirm Celsius point offset does not enter sensitivity scale.
28. Convert Celsius interval to Fahrenheit interval.
29. Convert an interval expressed in ordinary linear units without an affine offset.
30. Transform optional output variance by output scale squared.
31. Transform optional output standard uncertainty by absolute output scale.
32. Convert optional output value using declared point semantics.
33. Reject invalid output quantity semantics.
34. Reject incompatible output units.
35. Reject non-finite output variance.
36. Reject negative output variance.
37. Reject non-finite output standard uncertainty.
38. Reject negative output standard uncertainty.
39. Preserve AL-186.16 conversion records and registry version.
40. Reproduce the same SHA-256 fingerprint for the same serialized normalization provenance payload.

## 12. Worked covariance example

Suppose input coordinates are transformed by:

`x'_1 = 1000 x_1`, `x'_2 = 0.001 x_2`

Then:

`A_x = diag(1000, 0.001)`

For source covariance:

`U = [[u11, u12], [u12, u22]]`

the target covariance is:

`U' = [[1000000 u11, u12], [u12, 0.000001 u22]]`

The cross-covariance happens to retain its numeric value in this example because the two scale factors multiply to one. This is not a general rule: the full expression is always a_i U_ij a_j.

## 13. Worked sensitivity example

Let output be converted from metres to millimetres, so a_y = 1000. Let an input be converted from seconds to milliseconds, so a_x = 1000.

Then:

`J' = 1000 J / 1000 = J`

The numeric sensitivity is unchanged in this particular pairing. If only the output unit changed, the sensitivity would multiply by 1000. If only the input unit changed, it would divide by 1000.

## 14. Integration contract

- AL-186.16 remains the single authority for unit definitions and conversion semantics within this software release.
- AL-186.15 dimension inference remains separate. Unit conversion does not replace dimensional consistency analysis.
- AL-186.14 symbolic sensitivity analysis may provide source-coordinate sensitivities; AL-186.17 transforms them after unit coordinate changes.
- AL-186.13 remains the numerical covariance propagation component. AL-186.17 transforms the covariance and sensitivity coordinates but does not calculate the propagated output variance from J U J-transpose.
- A downstream pipeline may pass the normalized model into AL-186.13 only after checking that the transformed covariance matrix and transformed sensitivity coefficients use exactly matching variable order and units.

## 15. Limitations and future work

The current implementation does not:
- re-evaluate or symbolically rewrite the physical model AST;
- prove the supplied sensitivities are correct;
- verify covariance positive-semidefiniteness independently;
- infer or fill missing covariance values;
- perform nonlinear coordinate transformations;
- transform a multi-output Jacobian or block output covariance matrix;
- calculate new uncertainty from raw observations;
- determine degrees of freedom or coverage probability;
- apply significant-digit or rounding policies;
- establish calibration traceability or fitness for purpose;
- provide arbitrary-precision arithmetic.

Only affine unit-coordinate transformations are supported. Nonlinear transformations require local Jacobians and may require second-order or distribution-aware propagation.

## 16. Acceptance and maturity

Acceptance requires independently checked fixtures for linear scale changes, affine point conversions, interval conversions, covariance cross-terms, sensitivity transformations, output uncertainty scaling, invalid dimensions, invalid semantics and deterministic provenance fingerprints.

Tests, GitHub Actions and CI are not run as part of this publication. All 40 new scenarios remain NOT_STARTED. AL-186.17 remains L1.

**Conclusion:** AL-186.17 transforms a first-order measurement model as a coordinated mathematical object. Values, covariance, sensitivities and output uncertainty are converted together, with affine offsets restricted to point values and every unit conversion delegated to the versioned AL-186.16 registry.
