# AL-186.19 — Multi-Output Measurement Model and Covariance Engine

**ID:** AL-186.19  
**Version:** 1.0.0  
**Component:** `AGI_php/src/MultiOutputMeasurementCovarianceEngine.php`  
**Status:** L1 — initial deterministic implementation; tests not run.  
**Parent:** AL-186.18 Normalized Uncertainty Propagation Pipeline.  
**Dependencies:** AL-186.16 SI Unit Registry and Conversion Engine; AL-186.13 Calibration Uncertainty Propagation Engine (mathematical contract); AL-186.18 integration conventions.  
**Validation plan:** EXP-118, T18619-01–T18619-40.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose and scope

AL-186.19 generalizes first-order uncertainty propagation from one scalar output to a vector of multiple outputs. It accepts an ordered vector of input quantities, an ordered vector of output quantities, a complete input covariance matrix and a rectangular Jacobian. It returns the complete output covariance matrix, output variances and standard uncertainties, output correlation matrix, and the complete contribution tensor indexed by output pair and input pair.

The component also normalizes input and output unit coordinates using AL-186.16 conversion semantics. It does not derive the physical model or Jacobian. Every sensitivity coefficient and covariance entry is supplied by the caller.

## 2. Mathematical model

Let:
- `x` be an n-dimensional input vector;
- `y=f(x)` be an m-dimensional output vector;
- `J` be the m-by-n Jacobian, with `J[a,i] = partial y_a / partial x_i`;
- `Ux` be the n-by-n input covariance matrix;
- `Uy` be the m-by-m output covariance matrix.

First-order propagation is:

`Uy = J * Ux * transpose(J)`

Element-wise:

`Uy[a,b] = sum_i sum_j J[a,i] * Ux[i,j] * J[b,j]`

The diagonal entries are output variances:

`variance(y_a) = Uy[a,a]`

The off-diagonal entries are output cross-covariances:

`covariance(y_a,y_b) = Uy[a,b]`

When both output variances are positive, the correlation coefficient is:

`rho[a,b] = Uy[a,b] / sqrt(Uy[a,a] * Uy[b,b])`

When either output variance is zero, correlation is undefined and the implementation returns null for that matrix cell rather than inventing a value.

## 3. Unit-coordinate transformation

For affine unit-coordinate changes, input and output differential scale matrices are diagonal:

`Ax = diag(ax_1, ..., ax_n)`

`Ay = diag(ay_1, ..., ay_m)`

The normalized covariance and Jacobian are:

`Ux_target = Ax * Ux_source * transpose(Ax)`

`J_target = Ay * J_source * inverse(Ax)`

The target output covariance is:

`Uy_target = J_target * Ux_target * transpose(J_target)`

For each output pair:

`Uy_target[a,b] = ay_a * ay_b * Uy_source[a,b]`

Input and output affine offsets affect converted point values only. They do not enter differential scales, covariance matrices or Jacobian transformations. Ordinary linear-unit intervals use the AL-186.16 offset-free linear conversion route. Affine temperature intervals use the interval conversion route.

The engine obtains differential scale by evaluating the unit conversion at two points separated by one source unit and subtracting the converted values. This makes the scale calculation independent of affine offset. Both conversion calls and their records are retained in the unit-scale evidence.

## 4. Input contract

Required top-level fields:
- `model_id`: stable non-empty string;
- `input_quantities`: non-empty ordered list;
- `output_quantities`: non-empty ordered list;
- `jacobian`: rectangular m-by-n numeric matrix;
- `input_covariance`: complete n-by-n numeric matrix.

Each input quantity:
- `quantity_id`: unique non-empty identifier;
- `value`: finite source value;
- `from_unit`: source unit ID;
- `to_unit`: target unit ID;
- `quantity_kind`: linear, point or interval.

Each output quantity:
- `quantity_id`: unique non-empty identifier;
- `from_unit`: source output unit ID;
- `to_unit`: target output unit ID;
- `quantity_kind`: linear, point or interval;
- optional `value`: finite source output value, converted when present.

The Jacobian is expressed in source output units per source input unit. Its row order must match output_quantities. Its column order must match input_quantities. The input covariance row and column order must match input_quantities exactly. No sorting or identifier-based implicit reordering is performed.

Optional `numeric_tolerance` is finite and nonnegative. It controls symmetry and positive-semidefinite numerical checks. It is not a measurement uncertainty.

## 5. Processing algorithm

### Stage A — structural validation
Validate required fields, non-empty input/output lists, list shape, Jacobian dimensions, covariance dimensions, unique identifiers and finite numeric entries. Stop on any issue.

### Stage B — unit conversion evidence
For every input and output, validate explicit source/target unit pair and quantity semantics through AL-186.16. Convert each input value. Convert an output value only when supplied. Obtain the differential scale separately from absolute point conversion so affine offsets cannot enter differential transformations.

### Stage C — source matrix validation
Validate the input covariance as finite, symmetric and positive semidefinite within the declared tolerance. Validate the full Jacobian shape and finite entries. The caller-supplied ordering is authoritative.

### Stage D — coordinate normalization
Construct diagonal input and output differential transformations. Calculate:
- normalized input covariance;
- normalized Jacobian;
- normalized output covariance.

### Stage E — output matrix validation
Check that intermediate and final matrices have the required dimensions and finite entries. Check source and normalized output covariance symmetry and positive semidefiniteness. A non-finite intermediate or wrong-shaped matrix is a calculation failure, not an empty valid matrix.

### Stage F — derived output data
Extract each output variance and standard uncertainty. Calculate the output correlation matrix, returning null when correlation is undefined due to zero variance. Construct pairwise contribution tensor.

### Stage G — provenance
Preserve source and target matrices, input/output order, conversion records, differential scale evidence, equations, component versions and deterministic SHA-256 fingerprint.

## 6. Pairwise contribution tensor

The component returns:

`C[a][b][i][j] = J_target[a,i] * Ux_target[i,j] * J_target[b,j]`

The dimensions are m × m × n × n.

For each output pair `(a,b)`:

`Uy_target[a,b] = sum_i sum_j C[a,b,i,j]`

The tensor makes it possible to inspect which input variance and covariance terms contribute to each output variance or cross-covariance. It must not be collapsed to diagonal-only terms because correlated input quantities can contribute off-diagonal terms.

## 7. Status model

- `INVALID`: structural, unit, numeric, matrix-shape, or tolerance input rejected.
- `NUMERIC_OR_COVARIANCE_FAILURE`: intermediate or output covariance calculation is non-finite, malformed, asymmetric, or not positive semidefinite.
- `CALCULATED`: all stages completed and result matrices passed declared checks.

Every issue has a stable code and path. No successful report is returned when a required stage fails.

## 8. API example

```php
$engine = new MultiOutputMeasurementCovarianceEngine();

$result = $engine->calculate([
    'model_id' => 'two-input-two-output-example',
    'input_quantities' => [
        [
            'quantity_id' => 'length',
            'value' => 2.0,
            'from_unit' => 'm',
            'to_unit' => 'mm',
            'quantity_kind' => 'linear',
        ],
        [
            'quantity_id' => 'time',
            'value' => 3.0,
            'from_unit' => 's',
            'to_unit' => 'ms',
            'quantity_kind' => 'linear',
        ],
    ],
    'output_quantities' => [
        [
            'quantity_id' => 'position_result',
            'value' => 5.0,
            'from_unit' => 'm',
            'to_unit' => 'mm',
            'quantity_kind' => 'linear',
        ],
        [
            'quantity_id' => 'velocity_result',
            'value' => 2.0,
            'from_unit' => 'm/s',
            'to_unit' => 'm/s',
            'quantity_kind' => 'linear',
        ],
    ],
    'jacobian' => [
        [2.0, 1.0],
        [0.5, 3.0],
    ],
    'input_covariance' => [
        [0.04, 0.01],
        [0.01, 0.09],
    ],
    'numeric_tolerance' => 1.0e-12,
]);
```

This example illustrates the API contract only. The selected unit IDs and sensitivities must be checked against the actual registry and physical measurement model before using the example as a real engineering calculation.

## 9. Error and safety requirements

The implementation must reject:
- missing or duplicate input identifiers;
- missing or duplicate output identifiers;
- empty input or output lists;
- wrong Jacobian row or column count;
- wrong covariance dimensions or ragged rows;
- non-finite values, sensitivities or covariance entries;
- unknown or dimensionally incompatible units;
- quantity-kind mismatches;
- negative or non-finite tolerance;
- covariance matrices failing symmetry or PSD checks;
- overflow or non-finite transformed matrices.

The implementation must not:
- infer missing covariance entries;
- assume independent inputs;
- reorder inputs or outputs;
- silently drop cross-covariance;
- treat affine offsets as uncertainty scales;
- claim that the Jacobian was independently verified;
- claim that covariance data are authentic;
- claim that first-order propagation is adequate for every nonlinear model.

## 10. Procedures AL18619.01–AL18619.40

01. Accept an explicitly identified measurement model.
02. Require a non-empty ordered input list.
03. Require a non-empty ordered output list.
04. Validate unique input quantity identifiers.
05. Validate unique output quantity identifiers.
06. Require a rectangular Jacobian with one row per output.
07. Require one Jacobian column per input.
08. Require a complete square input covariance matrix.
09. Bind covariance row and column order to the input list.
10. Bind Jacobian row order to the output list.
11. Bind Jacobian column order to the input list.
12. Reject ragged Jacobian rows.
13. Reject ragged covariance rows.
14. Reject non-finite Jacobian entries.
15. Reject non-finite covariance entries.
16. Resolve each input unit conversion explicitly.
17. Resolve each output unit conversion explicitly.
18. Convert input values while preserving source values.
19. Convert optional output values while preserving source values.
20. Derive differential input scales without affine offsets.
21. Derive differential output scales without affine offsets.
22. Validate the source covariance symmetry.
23. Validate source covariance positive semidefiniteness.
24. Construct the normalized input covariance matrix.
25. Construct the normalized Jacobian.
26. Calculate source output covariance.
27. Calculate normalized output covariance.
28. Validate output covariance dimensions and finite values.
29. Validate output covariance symmetry.
30. Validate output covariance positive semidefiniteness.
31. Extract every output variance.
32. Extract every output standard uncertainty.
33. Calculate output cross-covariances.
34. Calculate defined output correlation coefficients.
35. Return null for undefined zero-variance correlations.
36. Preserve the full four-dimensional pairwise contribution tensor.
37. Preserve source and normalized matrix ordering.
38. Preserve unit conversion and differential-scale evidence.
39. Construct deterministic provenance and SHA-256 fingerprint.
40. Return explicit claims, limitations and stage status.

## 11. Invariants INV18619-01–INV18619-40

01. Every successful calculation has a non-empty model ID.
02. Every successful calculation has at least one input.
03. Every successful calculation has at least one output.
04. Input identifiers are unique.
05. Output identifiers are unique.
06. Jacobian row count equals output count.
07. Jacobian column count equals input count.
08. Input covariance is n-by-n.
09. Covariance ordering equals input ordering.
10. Jacobian row ordering equals output ordering.
11. Jacobian column ordering equals input ordering.
12. No implicit reordering is performed.
13. No covariance entries are inferred.
14. No independence assumptions are introduced.
15. All numeric input values are finite.
16. All Jacobian entries are finite.
17. All covariance entries are finite.
18. Every unit conversion is explicit.
19. Every quantity kind is explicit.
20. Differential scales are nonzero and finite.
21. Affine offsets do not enter covariance transformations.
22. Input covariance is symmetric within tolerance.
23. Input covariance is positive semidefinite within tolerance.
24. Normalized input covariance equals Ax Ux Ax-transpose.
25. Normalized Jacobian equals Ay J Ax-inverse.
26. Output covariance equals J Ux J-transpose.
27. Cross-output covariance is retained.
28. Output covariance is symmetric within tolerance.
29. Output covariance is positive semidefinite within tolerance.
30. Each output variance is its covariance diagonal entry.
31. Each standard uncertainty is the square root of its variance.
32. Correlation is computed only when both variances are positive.
33. Undefined correlation is represented as null.
34. Pairwise contributions preserve both input indices.
35. Summing pairwise contributions recovers each output covariance entry within floating-point arithmetic.
36. Source and target input order remain inspectable.
37. Source and target output order remain inspectable.
38. Conversion evidence is preserved.
39. Fingerprint is not represented as a digital signature.
40. The report does not claim physical-model correctness or independent Jacobian verification.

## 12. Test scenarios T18619-01–T18619-40

01. One input and one output reproduce scalar first-order propagation.
02. Two inputs and two outputs produce a 2-by-2 output covariance.
03. Three outputs produce a 3-by-3 output covariance.
04. Rectangular Jacobian with more inputs than outputs is accepted.
05. Rectangular Jacobian with more outputs than inputs is accepted.
06. Missing model ID is rejected.
07. Empty input list is rejected.
08. Empty output list is rejected.
09. Duplicate input identifier is rejected.
10. Duplicate output identifier is rejected.
11. Wrong Jacobian row count is rejected.
12. Wrong Jacobian column count is rejected.
13. Ragged Jacobian is rejected.
14. Wrong covariance row count is rejected.
15. Ragged covariance is rejected.
16. Non-finite Jacobian entry is rejected.
17. Non-finite covariance entry is rejected.
18. Non-symmetric input covariance is rejected.
19. Non-PSD input covariance is rejected.
20. Unknown input unit is rejected.
21. Unknown output unit is rejected.
22. Incompatible input dimensions are rejected.
23. Incompatible output dimensions are rejected.
24. Linear metre-to-millimetre input scaling transforms covariance by scale squared.
25. Simultaneous input and output scaling preserves the expected coordinate transformation.
26. Celsius point offset does not enter differential covariance scaling.
27. Celsius interval scaling does not apply point offset.
28. Ordinary linear-unit interval uses offset-free linear conversion.
29. Nonzero input cross-covariance contributes to output cross-covariance.
30. Output covariance symmetry is preserved.
31. Output covariance PSD is preserved for valid input covariance.
32. Zero output variance yields null correlation.
33. Positive output variances yield finite correlation coefficients.
34. Pairwise contribution tensor dimensions equal m × m × n × n.
35. Sum of pairwise contributions matches each output covariance cell within numeric tolerance.
36. Large finite scales that overflow transformed matrices are rejected.
37. Negative numeric tolerance is rejected.
38. Non-finite numeric tolerance is rejected.
39. Repeated deterministic inputs produce the same provenance fingerprint.
40. Report explicitly states that physical model and Jacobian correctness are not proven.

## 13. Worked two-output example

For two inputs and two outputs:

`J = [[j11,j12],[j21,j22]]`

`Ux = [[u11,u12],[u12,u22]]`

The output covariance is:

`Uy = [[var(y1),cov(y1,y2)],[cov(y1,y2),var(y2)]]`

The cross-output covariance expands to:

`cov(y1,y2) = j11*u11*j21 + j11*u12*j22 + j12*u12*j21 + j12*u22*j22`

This equation explicitly preserves the contributions of both input variances and both symmetric cross-covariance terms. A diagonal-only approximation would discard the latter and is not equivalent unless the input covariance is actually diagonal.

## 14. Integration boundaries

- AL-186.16 owns unit definitions, conversion validity and affine quantity semantics.
- AL-186.13 defines the established scalar first-order covariance propagation contract.
- AL-186.18 provides the single-output staged integration and invariance conventions.
- AL-186.19 owns multi-output Jacobian matrix handling, full output covariance and pairwise contribution tensor.
- AL-186.14 may provide sensitivity analysis, but AL-186.19 does not independently verify Jacobian entries.
- AL-186.15 may provide dimensional analysis, but AL-186.19 does not infer dimensions from arbitrary expressions.

## 15. Limitations and future work

Current implementation:
- first-order propagation only;
- one supplied Jacobian at the declared operating point;
- affine unit-coordinate changes only;
- floating-point matrix arithmetic;
- no arbitrary-precision or interval arithmetic;
- no automatic physical-model differentiation;
- no independent Jacobian implementation;
- no covariance source authentication;
- no nonlinear Monte Carlo or higher-order propagation;
- no distribution, degrees-of-freedom or coverage-probability inference;
- no automatic missing-covariance completion;
- no inference of causal or statistical independence.

Future stages may introduce block covariance models, multiple operating points, second-order propagation, independently implemented matrix oracles, sparse matrix representations, uncertainty distributions and validated numerical linear algebra backends. Each must be specified and versioned separately.

## 16. Acceptance and maturity

Acceptance requires independently reviewed fixtures for:
- scalar reduction equivalence;
- rectangular Jacobian dimensions;
- correlated inputs;
- cross-output covariance;
- unit scaling for inputs and outputs;
- affine point and interval semantics;
- PSD and symmetry boundaries;
- numerical overflow;
- deterministic provenance.

Tests, PHP lint, GitHub Actions and CI are not run as part of this publication. All 40 new scenarios remain NOT_STARTED. AL-186.19 remains L1.

**Conclusion:** AL-186.19 provides a multi-output first-order covariance engine with explicit unit-coordinate normalization, complete cross-output covariance, per-output uncertainty summaries and a pairwise input-contribution tensor. It preserves the mathematical structure of correlated engineering models without claiming that the supplied model or Jacobian is correct.
