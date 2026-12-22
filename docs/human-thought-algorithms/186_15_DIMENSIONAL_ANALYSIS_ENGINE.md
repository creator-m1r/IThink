# AL-186.15 — Dimensional Analysis Engine

**ID:** AL-186.15  
**Version:** 1.0.0  
**Component:** `AGI_php/src/DimensionalAnalysisEngine.php`  
**Status:** L1 — initial deterministic PHP implementation; tests not run.  
**Parent:** AL-186.14 Measurement Model Sensitivity Analyzer.  
**Validation plan:** EXP-118, T18615-01–T18615-40.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.15 verifies dimensional consistency of bounded mathematical measurement models. It derives dimensions from an explicit AST, validates addition/subtraction compatibility, enforces dimensionless arguments for transcendental functions, derives dimensions of local sensitivity coefficients, and checks declared covariance and uncertainty-budget dimensions.

This component complements AL-186.14 and AL-186.13. It does not convert units and does not prove that a physically dimensionally consistent model is scientifically correct.

## 2. SI base-dimension vector

Every quantity dimension is represented by seven exponents, in this fixed order:

- `L`: length;
- `M`: mass;
- `T`: time;
- `I`: electric current;
- `Theta`: thermodynamic temperature;
- `N`: amount of substance;
- `J`: luminous intensity.

A dimension vector is an object/map with these keys and finite numeric exponents. Omitted base keys mean zero. Unknown keys are invalid. Examples:

- dimensionless: all seven exponents zero;
- length: L=1;
- velocity: L=1, T=-1;
- acceleration: L=1, T=-2;
- force: L=1, M=1, T=-2.

The implementation uses floating-point exponents with an explicit comparison tolerance. It does not implement rational-exponent canonicalization.

## 3. Variable declaration

Each variable is declared as:

```json
{
  "name": "v",
  "unit": "m/s",
  "dimension": {"L": 1, "T": -1}
}
```

Unit labels are retained as caller declarations. The engine does not authenticate labels, resolve prefixes, apply scale factors, convert units or interpret affine units such as degrees Celsius.

A unit label and a dimension vector are separate data. The label is not used to infer or override the vector.

## 4. AST dimension rules

The AST operator allowlist matches the bounded measurement-model AST used by AL-186.14.

- constant: dimensionless unless an explicit dimension is supplied;
- variable: declared variable dimension;
- negation: unchanged dimension;
- addition/subtraction: operands must have identical dimensions;
- multiplication: add exponent vectors;
- division: subtract exponent vectors;
- constant power p: multiply the base dimension vector by p;
- square root: multiply exponents by 1/2;
- exp, ln, sin, cos: argument must be dimensionless and output is dimensionless.

No arbitrary source code is evaluated. AST depth and operator arity are checked.

A non-dimensionless constant can be represented with an explicit dimension vector. This supports coefficients with physical units, for example a coefficient in a polynomial term. The expression's numeric evaluator is outside this component.

## 5. Sensitivity coefficient dimensions

For output y=f(x₁,…,xₙ):

`[∂y/∂xᵢ] = [y] / [xᵢ]`.

The engine derives the sensitivity dimension for every variable in declaration order. It does not calculate derivative values; AL-186.14 owns derivative values and symbolic derivative ASTs.

The variable order is preserved for covariance alignment. A caller must not reorder sensitivity values between this report and AL-186.13.

## 6. Covariance dimensions

For inputs xᵢ and xⱼ:

`[Uᵢⱼ] = [xᵢ][xⱼ]`.

The optional `covariance_dimensions` field is a square matrix of dimension vectors. Its row and column order must match the declared variable order exactly. Every cell is checked against the expected product dimension, including off-diagonal covariance terms.

This stage validates dimensions only. It does not test covariance symmetry, positive semidefiniteness, numerical values, correlation coefficients or statistical provenance; AL-186.13 addresses numerical covariance validation.

## 7. Uncertainty-budget dimensions

An optional `uncertainty_budget` list may contain entries with:
- `variable`: declared input variable name;
- `variance_dimension`: expected to equal the square of that input dimension;
- `contribution_dimension`: expected to equal the square of the output dimension.

The variance of xᵢ has dimension [xᵢ]². Each propagated variance contribution cᵢcⱼUᵢⱼ must have output-variance dimension [y]². The engine validates declared entries; it does not calculate numerical contributions or infer missing entries.

## 8. Input and output contract

```php
(new DimensionalAnalysisEngine())->analyze(array $model): array
```

Required model fields:
- non-empty `model_id`;
- ordered non-empty `variables` list;
- each variable has unique non-empty `name`, non-empty `unit` label and dimension vector;
- `expression` bounded AST.

Optional:
- `declared_output_dimension`;
- `covariance_dimensions`;
- `uncertainty_budget`.

Success status is `DIMENSIONALLY_CONSISTENT`. Invalid or inconsistent declarations produce `INVALID` with stable diagnostic codes and paths. A partial derived result may be retained when an output declaration mismatch is found, but it is never a success status.

## 9. Diagnostics

- MODEL_ID_INVALID
- VARIABLES_INVALID
- VARIABLE_DECLARATION_INVALID
- VARIABLE_NAME_INVALID_OR_DUPLICATE
- UNIT_LABEL_MISSING
- DIMENSION_VECTOR_INVALID
- DIMENSION_EXPONENT_INVALID
- UNKNOWN_BASE_DIMENSION
- EXPRESSION_INVALID
- AST_DEPTH_EXCEEDED
- OPERATOR_MISSING
- OPERATOR_NOT_SUPPORTED
- OPERATOR_ARITY_INVALID
- AST_CHILD_INVALID
- CONSTANT_NOT_FINITE
- UNKNOWN_VARIABLE
- TRANSCENDENTAL_ARGUMENT_NOT_DIMENSIONLESS
- ADDITION_SUBTRACTION_DIMENSION_MISMATCH
- POWER_EXPONENT_MUST_BE_FINITE_CONSTANT
- OUTPUT_DIMENSION_MISMATCH
- COVARIANCE_DIMENSION_MATRIX_SHAPE_INVALID
- COVARIANCE_DIMENSION_ROW_INVALID
- COVARIANCE_DIMENSION_MISMATCH
- UNCERTAINTY_BUDGET_INVALID
- UNCERTAINTY_BUDGET_VARIABLE_INVALID
- VARIANCE_DIMENSION_MISMATCH
- UNCERTAINTY_CONTRIBUTION_DIMENSION_MISMATCH

Each issue contains a stable code and a path into the supplied structure.

## 10. Procedures AL18615.01–AL18615.40

01. Validate model identity.
02. Validate ordered non-empty variable declarations.
03. Reject duplicate variable names.
04. Require a unit label for each variable.
05. Validate all seven SI base exponents.
06. Treat omitted base exponents as zero.
07. Reject unknown base-dimension keys.
08. Reject non-finite dimension exponents.
09. Validate AST root.
10. Enforce AST depth limit.
11. Enforce operator allowlist.
12. Enforce exact AST arity.
13. Resolve variable dimensions by declared name.
14. Reject undeclared variables.
15. Treat dimensionless constants as zero vectors.
16. Accept explicitly dimensioned constants.
17. Preserve dimension under negation.
18. Require equal dimensions for addition.
19. Require equal dimensions for subtraction.
20. Add exponent vectors for multiplication.
21. Subtract exponent vectors for division.
22. Scale exponent vectors for constant powers.
23. Halve exponents for square root.
24. Require dimensionless exp arguments.
25. Require dimensionless ln arguments.
26. Require dimensionless sin arguments.
27. Require dimensionless cos arguments.
28. Derive output dimension from AST.
29. Compare optional declared output dimension.
30. Derive sensitivity dimensions as output/input.
31. Preserve exact variable order.
32. Validate covariance matrix shape.
33. Validate every covariance cell as input_i × input_j.
34. Validate each declared variance dimension as input².
35. Validate each uncertainty contribution as output².
36. Reject malformed budget entries.
37. Retain unit labels without claiming conversion.
38. Keep dimensional validation separate from numerical covariance validation.
39. Never claim physical or scientific correctness from dimensional consistency alone.
40. Produce a versioned report with stable diagnostics and limitations.

## 11. Invariants INV18615-01–INV18615-40

01. SI base order is fixed.
02. Dimension vectors contain only known base keys.
03. Every exponent is finite.
04. Missing base exponents mean zero.
05. Unit label does not silently determine dimension.
06. Unit labels are retained as declarations.
07. Duplicate variable names are rejected.
08. Variable order is preserved.
09. AST is data-only.
10. AST depth is bounded.
11. Operator set is allowlisted.
12. AST arity is exact.
13. Variable lookup is declaration-bound.
14. Dimensionless constants have zero vector.
15. Dimensioned constants require explicit dimensions.
16. Negation does not change dimensions.
17. Addition requires equal dimensions.
18. Subtraction requires equal dimensions.
19. Multiplication adds exponents.
20. Division subtracts exponents.
21. Constant powers scale exponents.
22. Square root halves exponents.
23. Transcendental functions require dimensionless arguments.
24. Transcendental outputs are dimensionless.
25. Output dimension is derived from expression structure.
26. Declared output mismatch is an error.
27. Sensitivity dimensions equal output/input.
28. Sensitivity order equals declared variable order.
29. Covariance row count equals variable count.
30. Covariance column count equals variable count.
31. Covariance cell dimension equals input_i × input_j.
32. Diagonal covariance dimension equals input_i².
33. Variance dimension equals input².
34. Propagated contribution dimension equals output².
35. Missing covariance declarations are not invented.
36. Unit conversion is not claimed.
37. Scale-factor conversion is not performed.
38. Dimensional consistency is not physical proof.
39. No input data is mutated.
40. Report retains engine/schema version and explicit limitations.

## 12. Test scenarios T18615-01–T18615-40

01. Length variable derives L.
02. Velocity variable derives L T^-1.
03. Acceleration variable derives L T^-2.
04. Dimensionless variable derives zero vector.
05. Omitted base exponents are zero.
06. Unknown base key is rejected.
07. Non-finite exponent is rejected.
08. Missing unit label is rejected.
09. Duplicate variable name is rejected.
10. Unknown AST variable is rejected.
11. Constant is dimensionless by default.
12. Explicitly dimensioned constant is supported.
13. Negation preserves dimensions.
14. Addition of two lengths succeeds.
15. Addition of length and time fails.
16. Subtraction of equal dimensions succeeds.
17. Subtraction of incompatible dimensions fails.
18. Multiplication of velocity and time derives length.
19. Division of length by time derives velocity.
20. Constant square power doubles exponents.
21. Square root halves exponents.
22. Exponential of dimensionless argument succeeds.
23. Exponential of length argument fails.
24. Logarithm of dimensionless argument succeeds.
25. Sine of dimensional argument fails.
26. Cosine of dimensional argument fails.
27. Unsupported AST operator fails.
28. Wrong AST arity fails.
29. Excessive AST depth fails.
30. Declared output dimension is checked.
31. Sensitivity dimension equals output/input.
32. Sensitivity variable order is preserved.
33. Covariance matrix dimensions are checked.
34. Covariance row mismatch fails.
35. Off-diagonal covariance dimension uses input_i × input_j.
36. Variance dimension equals input squared.
37. Contribution dimension equals output squared.
38. Invalid uncertainty-budget variable fails.
39. Unit label is not converted or authenticated.
40. Dimensionally consistent status does not claim physical correctness.

## 13. Worked dimensional example

For:

`s = v t + \frac{1}{2} a t^2`

declare:
- [v] = L T^-1;
- [t] = T;
- [a] = L T^-2;
- 1/2 dimensionless.

Then:

`[v t] = (L T^-1)(T) = L`

and:

`[a t²] = (L T^-2)(T²) = L`.

Both terms are length, so their sum has dimension L. The expected output dimension is length.

The sensitivity dimensions are:
- [∂s/∂v] = T;
- [∂s/∂t] = L T^-1;
- [∂s/∂a] = T².

These results can be cross-checked against AL-186.14 derivative expressions.

## 14. Scientific and standards references

- BIPM, *The International System of Units (SI Brochure)*, 9th edition and current updates: SI base quantities, units and coherent derived units.
- NIST Special Publication 811, *Guide for the Use of the International System of Units (SI)*: SI usage and unit-expression conventions.
- JCGM 100:2008, *Evaluation of measurement data — Guide to the expression of uncertainty in measurement*: measurement model, sensitivity coefficients and uncertainty contributions.
- NIST TN 1297, *Guidelines for Evaluating and Expressing the Uncertainty of NIST Measurement Results*: uncertainty components and sensitivity coefficients.

These references establish context, not certification of the component. The implementation must be validated independently against curated dimensional-analysis fixtures.

## 15. Limitations and future work

This first slice does not implement:
- unit conversion, prefixes or conversion factors;
- affine/offset unit semantics;
- unit registries, aliases or provenance authentication;
- rational exponent normalization;
- interval dimensions or uncertainty in dimensions;
- vector/tensor quantities;
- symbolic differentiation or numeric model evaluation;
- automatic detection of missing physical parameters;
- full covariance numerical validation;
- physical-law validation or scientific truth assessment.

Future stages should add a versioned SI unit registry, rational-exponent canonicalization, typed quantity algebra, unit conversion as an explicit provenance-bearing operation, independent dimensional fixtures and direct compatibility checks with AL-186.13/14.

## 16. Acceptance and maturity

Acceptance requires independently curated reference models, dimensional mismatch fixtures, covariance-order alignment tests, sensitivity-dimension checks, uncertainty-budget checks, and explicit verification that no conversion is inferred from labels.

Tests, GitHub Actions and CI are not run as part of this publication. AL-186.15 remains L1.

**Conclusion:** AL-186.15 adds dimensional reasoning to the measurement-model pipeline. It makes dimensional assumptions explicit, derives output and sensitivity dimensions, checks covariance and variance dimensions, and prevents dimensionally inconsistent expressions from being silently treated as valid.
