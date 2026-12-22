# AL-186.13 — Calibration Uncertainty Propagation Engine

**ID:** AL-186.13  
**Version:** 1.0.0  
**Component:** `AGI_php/src/CalibrationUncertaintyPropagationEngine.php`  
**Status:** L1 — initial deterministic PHP calculator and specification; tests not run.  
**Parent:** AL-186.12 CalibrationTraceabilityVerifier.  
**Validation plan:** EXP-118, scenarios T18613-01–T18613-30.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose and scientific boundary

AL-186.13 implements first-order propagation of uncertainty for an explicitly supplied measurement model using the covariance law:

`u_c^2(y) = J U J^T`

Here J is the row vector of sensitivity coefficients and U is the covariance matrix of input quantities. The engine computes the full contribution matrix, combined variance, combined standard uncertainty and optional expanded uncertainty.

The engine does not infer missing covariance entries, assume independence, derive sensitivity coefficients, differentiate a model, convert units, identify probability distributions, calculate effective degrees of freedom or infer coverage probability from a coverage factor. Those are distinct scientific operations and must remain explicit.

## 2. Input contract

Method:
```php
(new CalibrationUncertaintyPropagationEngine())->propagate(
    array $model,
    array $covarianceMatrix,
    array $options = []
): array
```

Model:
- `model_id`: stable non-empty identifier;
- `output_unit`: explicit output-unit label;
- `input_quantities[]`: ordered input records.

Each input record:
- `quantity_id`: unique within model;
- `value`: finite integer or float;
- `unit`: non-empty declared unit;
- `sensitivity_coefficient`: finite integer or float, supplied by a separately documented model derivation.

Covariance matrix:
- exactly N rows and N columns for N input quantities;
- all entries finite numeric values;
- symmetric within configured numeric tolerance;
- positive semidefinite within tolerance;
- diagonal entries represent input variances;
- off-diagonal entries represent covariances, including negative values where mathematically valid.

Options:
- `numeric_tolerance`: finite non-negative tolerance; default 1e-12;
- `coverage_factor`: optional finite positive factor k.

The matrix order is exactly the order of `input_quantities`. Matrix rows/columns must never be reordered independently of input records.

## 3. Mathematical computation

For N inputs, sensitivity coefficients c_i and covariance elements u_ij:

`u_c^2(y) = Σ_i Σ_j c_i c_j u_ij`

The engine preserves each term:
`contribution[i][j] = c_i * U[i][j] * c_j`.

Combined standard uncertainty:
`u_c(y) = sqrt(u_c^2(y))`.

If a coverage factor k is supplied:
`U_expanded = k * u_c(y)`.

The engine does not assert a coverage probability for the expanded uncertainty. A numerical value of k alone does not establish a probability interval without distributional and degrees-of-freedom assumptions.

The summation uses compensated Kahan accumulation to reduce floating-point summation error. This does not make the calculation exact and does not eliminate representation or model errors.

## 4. Covariance validation

The covariance matrix must:
1. have N rows and N columns;
2. contain finite numeric entries only;
3. be symmetric within the configured tolerance;
4. be positive semidefinite within the configured tolerance;
5. retain all supplied off-diagonal covariance terms;
6. never silently replace missing values with zero.

The first implementation uses an LDLᵀ-style semidefinite check without pivoting. Singular positive-semidefinite matrices are allowed when zero pivots have compatible residual rows. The tolerance is a numerical acceptance parameter, not a physical uncertainty and not a substitute for conditioning analysis. Strongly ill-conditioned matrices require independent numerical review.

## 5. Units and dimensions

Every input has a unit label and the model has an output unit label. The current engine preserves these labels but does not parse dimensional expressions or perform unit conversion. Sensitivity coefficients must already have the correct dimensions of output-unit per input-unit, and covariance terms must be expressed consistently.

A future dimensional-analysis module must verify:
- each sensitivity coefficient dimension;
- each covariance dimension;
- consistency of every contribution term;
- output variance dimension;
- conversion provenance and exact conversion constants.

String equality is not dimensional compatibility. This implementation must not claim dimensional correctness merely because unit strings are present.

## 6. Statuses

- `CALCULATED`: calculation completed with no warnings;
- `CALCULATED_WITH_WARNINGS`: calculation completed but warnings remain;
- `INVALID`: invalid model, matrix, numeric input or calculation state.

A calculated result is not automatically a valid measurement result. Upstream provenance, calibration, model validation and evidence status remain separate inputs and claims.

## 7. Diagnostics

Model: MODEL_FIELD_MISSING, MODEL_ID_INVALID, OUTPUT_UNIT_MISSING, INPUT_QUANTITIES_INVALID, INPUT_QUANTITY_INVALID, INPUT_ID_MISSING_OR_DUPLICATE, INPUT_VALUE_NOT_FINITE, INPUT_UNIT_MISSING, SENSITIVITY_NOT_FINITE.  
Matrix: COVARIANCE_DIMENSION_MISMATCH, COVARIANCE_ROW_DIMENSION_INVALID, COVARIANCE_ENTRY_NOT_FINITE, COVARIANCE_MATRIX_NOT_SYMMETRIC, COVARIANCE_MATRIX_NOT_POSITIVE_SEMIDEFINITE.  
Options/numerics: NUMERIC_TOLERANCE_INVALID, COVERAGE_FACTOR_INVALID, PROPAGATED_VARIANCE_INVALID, SMALL_NEGATIVE_VARIANCE_CLAMPED.

Each diagnostic includes a stable code and path. No diagnostic should disclose private instrument, laboratory, operator or certificate data.

## 8. Required output

The report includes:
- schema ID/version and engine version;
- model ID and status;
- issue/warning counts and diagnostics;
- input count and declared unit labels;
- sensitivity coefficients;
- validated covariance matrix;
- full variance contribution matrix;
- combined variance;
- combined standard uncertainty;
- optional coverage factor and expanded uncertainty;
- calculation equation;
- explicit boolean claims and limitations.

The engine must report false for independent verification of sensitivity coefficients, covariance sources, unit conversion, distribution assumptions, degrees of freedom, coverage probability and fitness-for-purpose assessment.

## 9. Procedures AL18613.01–AL18613.40

01. Validate model envelope and required fields.
02. Validate model ID.
03. Validate output unit label.
04. Validate input quantity list type and non-empty state.
05. Validate every input record shape.
06. Validate unique quantity IDs.
07. Reject non-finite input values.
08. Require explicit input unit labels.
09. Require finite sensitivity coefficients.
10. Preserve the declared order of input quantities.
11. Require covariance matrix row count N.
12. Require each covariance row length N.
13. Reject non-numeric and non-finite covariance entries.
14. Validate matrix symmetry within explicit tolerance.
15. Validate positive semidefiniteness, including singular matrices.
16. Reject materially negative variance pivots.
17. Reject incompatible residuals for zero pivots.
18. Never infer zero covariance from missing data.
19. Preserve negative covariance where valid.
20. Preserve all diagonal variance entries.
21. Compute every c_i U_ij c_j contribution.
22. Compute combined variance using compensated summation.
23. Reject non-finite propagated variance.
24. Reject materially negative propagated variance.
25. Clamp only tiny negative numerical residue within declared tolerance and emit warning.
26. Compute combined standard uncertainty.
27. Validate optional coverage factor.
28. Compute expanded uncertainty only when k is supplied.
29. Never infer coverage probability from k alone.
30. Preserve input and output unit labels.
31. Explicitly disclaim unit conversion.
32. Explicitly disclaim sensitivity derivation.
33. Explicitly disclaim independent covariance-source verification.
34. Explicitly disclaim distribution and degrees-of-freedom evaluation.
35. Preserve the complete contribution matrix.
36. Keep output deterministic for identical ordered inputs and engine version.
37. Emit stable issue codes and JSON-like paths.
38. Keep raw source artifacts immutable and outside calculator mutation.
39. Return INVALID without numerical result on invalid model or matrix.
40. Integrate report into AL-186.12/AL-186.11 evidence chain without upgrading scientific validity.

## 10. Invariants INV18613-01–INV18613-40

01. Model identity is explicit.
02. Output unit is explicit.
03. At least one input quantity is required.
04. Input quantity IDs are unique.
05. Input values are finite.
06. Input units are non-empty.
07. Sensitivity coefficients are finite.
08. Input ordering is preserved.
09. Matrix dimensions equal N by N.
10. Matrix entries are finite.
11. Matrix symmetry is checked.
12. Positive semidefiniteness is checked.
13. Singular PSD matrices are not automatically rejected.
14. Negative diagonal variance cannot pass PSD validation.
15. Missing covariance is not treated as zero.
16. Correlation is not assumed absent.
17. Negative covariance is retained if valid.
18. Each contribution term is inspectable.
19. Combined variance follows J U Jᵀ.
20. Summation uses compensated accumulation.
21. Non-finite result is invalid.
22. Materially negative variance is invalid.
23. Tiny negative residue is explicitly warned.
24. Standard uncertainty is square root of combined variance.
25. Coverage factor must be finite and positive.
26. Expanded uncertainty is only computed when requested.
27. Coverage probability is never inferred from k alone.
28. Unit strings are preserved.
29. Dimensional correctness is not claimed.
30. Sensitivities are not independently derived.
31. Covariance sources are not authenticated.
32. Distribution assumptions are not fabricated.
33. Degrees of freedom are not fabricated.
34. Fitness for purpose is not asserted.
35. Diagnostics are stable and path-specific.
36. Invalid input cannot produce a CALCULATED status.
37. Calculation output is deterministic for fixed inputs.
38. Source measurement and calibration artifacts remain immutable.
39. Numerical tolerance is explicit and bounded by finite non-negative validation.
40. A computed uncertainty is not a scientific-validity certificate.

## 11. Test scenarios T18613-01–T18613-30

01. One input, positive variance and sensitivity: verify c²u².
02. Two independent inputs with diagonal covariance: verify sum of variance contributions.
03. Two correlated inputs with positive covariance: verify cross terms.
04. Two correlated inputs with negative covariance: preserve valid negative cross terms.
05. Fully singular positive-semidefinite covariance matrix.
06. Positive-definite covariance matrix.
07. Asymmetric covariance matrix.
08. Covariance matrix with negative variance diagonal.
09. Symmetric matrix with a negative eigenvalue / non-PSD structure.
10. Matrix row count differs from input count.
11. Matrix column count differs from input count.
12. NaN covariance entry.
13. Infinite covariance entry.
14. Missing covariance entries are rejected, not filled with zero.
15. Duplicate input quantity ID.
16. Non-finite input value.
17. Non-finite sensitivity coefficient.
18. Missing input unit.
19. Missing output unit.
20. Empty input quantity list.
21. Negative numeric tolerance.
22. Non-finite numeric tolerance.
23. Zero coverage factor.
24. Negative or non-finite coverage factor.
25. Expanded uncertainty equals k times standard uncertainty.
26. Tiny negative numerical residue produces explicit warning if encountered in a controlled numerical fixture.
27. Materially negative propagated variance is invalid.
28. Large dynamic range exercises compensated summation.
29. Same ordered input produces deterministic identical report.
30. Valid calculation does not claim unit conversion, verified sensitivities, authenticated covariance, coverage probability or fitness for purpose.

## 12. Security, evidence and reproducibility

All model values, sensitivity coefficients and covariance entries are untrusted input. The component performs no external network requests, no code execution, no file mutation and no automatic source-data discovery. It does not evaluate arbitrary user-supplied expressions.

For reproducible evidence, the caller should seal:
- model definition and revision;
- sensitivity coefficient derivation artifact and digest;
- covariance source records and digests;
- input ordering;
- unit declarations and conversion provenance, if performed upstream;
- engine version and runtime identity;
- numeric tolerance;
- options and exact input bytes;
- output report and digest.

The calculator itself does not seal or authenticate these records. Its output must be linked to AL-186.11 provenance and AL-186.12 calibration traceability without mutating upstream evidence.

## 13. Integration rules

AL-186.12 traceability reports may supply uncertainty inputs only through explicit, documented mapping. A calibration record's standard uncertainty must not be blindly added to another standard uncertainty. The caller must provide a valid measurement model, sensitivity coefficients and covariance matrix representing the actual dependency structure.

AL-186.10 acceptance criteria may consume the calculated standard or expanded uncertainty only when the criterion's comparator profile explicitly defines the uncertainty treatment. An absent covariance or unresolved provenance must not be silently promoted to zero uncertainty or PASS.

## 14. Known limitations and next work

The current engine implements first-order covariance propagation only. It does not derive sensitivity coefficients, support nonlinear Monte Carlo propagation, model non-Gaussian distributions, calculate effective degrees of freedom, calculate coverage intervals, perform dimensional algebra, convert units, propagate uncertainty through a full calibration graph automatically, model systematic effects, or decide fitness for purpose.

Next stages should separately specify:
- uncertainty source registry and evidence linkage;
- dimensional algebra and unit conversion;
- sensitivity derivation with symbolic/numeric model validation;
- non-linear propagation and Monte Carlo sampling with recorded PRNG and seed;
- distribution models, degrees of freedom and coverage intervals;
- calibration-graph propagation with covariance between stages;
- independent numerical reference implementations and test vectors.

## 15. Acceptance and maturity

Acceptance requires 30 executable scenarios, exact diagnostic assertions, reference calculations independently checked, singular PSD fixtures, covariance cross-term fixtures, deterministic output checks, immutable source evidence and integration tests. Tests must be run and reviewed before any maturity upgrade.

No tests, GitHub Actions or CI are run as part of this publication. AL-186.13 remains L1.

## 16. Scientific references

- JCGM 100:2008 (GUM), Evaluation of measurement data — Guide to the Expression of Uncertainty in Measurement.
- JCGM 101:2008, Supplement 1 to the GUM — Propagation of distributions using a Monte Carlo method.
- JCGM 102:2011, Supplement 2 to the GUM — Extension to any number of output quantities.
- JCGM 200:2012 (VIM), International Vocabulary of Metrology.
- NIST Technical Note 1297, Guidelines for Evaluating and Expressing the Uncertainty of NIST Measurement Results.

These are scientific references, not claims that this implementation has been independently validated or conforms to a particular accreditation regime.

**Conclusion:** AL-186.13 provides an inspectable, deterministic first-order calculation of combined standard uncertainty from explicitly supplied sensitivities and covariance. It preserves the mathematical contribution of each pair of inputs and makes missing scientific assumptions visible rather than inventing them.
