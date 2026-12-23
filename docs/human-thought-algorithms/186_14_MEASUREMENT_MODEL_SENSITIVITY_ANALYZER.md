# AL-186.14 — Measurement Model Sensitivity Analyzer

**ID:** AL-186.14  
**Version:** 1.0.0  
**Component:** `AGI_php/src/MeasurementModelSensitivityAnalyzer.php`  
**Status:** L1 — initial deterministic PHP implementation; tests not run.  
**Parent:** AL-186.13 CalibrationUncertaintyPropagationEngine.  
**Validation plan:** EXP-118, T18614-01–T18614-40.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.14 derives local sensitivity coefficients from an explicit mathematical measurement model represented as a bounded abstract syntax tree (AST). It computes symbolic derivatives with respect to declared input variables, evaluates them at a supplied point and cross-checks each derivative using a central finite-difference approximation.

For a model y = f(x₁,…,xₙ), the local sensitivity coefficient is:

`c_i = ∂f/∂x_i` evaluated at the declared evaluation point.

The output is designed to feed AL-186.13, but integration must preserve the exact variable order, units, model revision and evidence provenance.

## 2. Security and expression representation

The analyzer accepts expression data, not PHP source. It never uses `eval()`, dynamic function calls, arbitrary callbacks, file access or network access.

AST nodes:
- constant: `{op: "const", value: finite_number}`;
- variable: `{op: "var", name: declared_variable}`;
- unary: `neg`, `exp`, `ln`, `sin`, `cos`, `sqrt`;
- binary: `add`, `sub`, `mul`, `div`, `pow`.

Each unary node has one child in `args`; each binary node has two children. `pow` requires a constant exponent in the first implementation. Unknown operators, undeclared variables, malformed arity, excessive depth and non-finite constants are rejected.

The AST is a deliberately bounded language. It is not a general-purpose programming language and must not be extended by executing user-provided code.

## 3. Input contract

```php
(new MeasurementModelSensitivityAnalyzer())->analyze(
    array $model,
    array $point,
    array $options = []
): array
```

Model:
- `model_id`: non-empty stable identifier;
- `variables`: ordered, non-empty list of unique variable names;
- `expression`: AST root.

Evaluation point:
- one finite numeric value for every declared variable;
- no undeclared extra variable keys;
- variable order remains the order declared by the model.

Options:
- `absolute_tolerance`: default 1e-7;
- `relative_tolerance`: default 1e-5;
- `finite_difference_step`: optional positive finite override. When absent, a scale-aware step based on cube root of machine epsilon and the magnitude of the evaluation coordinate is used.

The tolerances compare the symbolic derivative and the numerical central-difference estimate. They are numerical comparison settings, not physical uncertainty values.

## 4. Symbolic differentiation rules

For expressions a and b:

- d(a+b)/dx = da/dx + db/dx;
- d(a-b)/dx = da/dx - db/dx;
- d(ab)/dx = (da/dx)b + a(db/dx);
- d(a/b)/dx = ((da/dx)b - a(db/dx))/b²;
- d(exp(a))/dx = exp(a)(da/dx);
- d(ln(a))/dx = (da/dx)/a;
- d(sin(a))/dx = cos(a)(da/dx);
- d(cos(a))/dx = -sin(a)(da/dx);
- d(sqrt(a))/dx = (da/dx)/(2sqrt(a));
- d(a^p)/dx = p a^(p-1)(da/dx), for constant p.

Constant derivative is zero. A variable derivative is one for the same variable and zero for other declared variables.

The implementation emits derivative ASTs without algebraic simplification. This preserves a transparent derivation tree but may cause expression growth. A future simplifier must preserve exact semantic equivalence, provenance and source-to-derived-node mapping.

## 5. Numerical cross-check

At evaluation coordinate x_i, the analyzer estimates:

`c_i(numeric) ≈ [f(x + h e_i) - f(x - h e_i)] / (2h)`.

It compares the symbolic and numeric values using:

`|c_symbolic - c_numeric| ≤ abs_tol + rel_tol × max(|c_symbolic|, |c_numeric|)`.

The default step is scale-aware. A caller may provide a positive finite step. The numerical comparison is a diagnostic cross-check only. It is not an independent implementation, a formal proof or a guarantee against correlated implementation defects.

A boundary, singularity, overflow or invalid perturbation may make the finite-difference check unavailable. Such a case is INDETERMINATE, not silently VERIFIED.

## 6. Statuses

- `VERIFIED`: every declared variable has a finite symbolic derivative and numerical cross-check within tolerance;
- `MISMATCH`: at least one symbolic/numeric comparison exceeds tolerance;
- `INDETERMINATE`: model value or a derivative check cannot be evaluated safely, or a required verification is unavailable;
- `INVALID`: malformed model, AST, point or options.

VERIFIED means only local agreement between the implemented symbolic rule and finite-difference check at the supplied point. It does not establish global model correctness, dimensional consistency or scientific validity.

## 7. Diagnostics

Input/model: MODEL_ID_INVALID, VARIABLES_INVALID, VARIABLE_NAME_INVALID_OR_DUPLICATE, EVALUATION_POINT_INVALID, VARIABLE_VALUE_MISSING_OR_NOT_FINITE, UNDECLARED_POINT_VARIABLE, EXPRESSION_INVALID.  
AST: EXPRESSION_DEPTH_EXCEEDED, EXPRESSION_OPERATOR_MISSING, CONSTANT_NOT_FINITE, UNKNOWN_VARIABLE, OPERATOR_NOT_SUPPORTED, OPERATOR_ARITY_INVALID, AST_CHILD_INVALID, POWER_EXPONENT_MUST_BE_CONSTANT.  
Numerics: ABSOLUTE_TOLERANCE_INVALID, RELATIVE_TOLERANCE_INVALID, FINITE_DIFFERENCE_STEP_INVALID, LOG_DOMAIN_ERROR, SQRT_DOMAIN_ERROR, DIVISION_BY_ZERO, EVALUATION_NOT_FINITE, MODEL_VALUE_NOT_FINITE, DERIVATIVE_UNSUPPORTED.

Every diagnostic contains a stable code and a path into the supplied structure.

## 8. Required output and provenance

The report preserves:
- model ID;
- engine and schema versions;
- exact evaluation point and variable order;
- model output value;
- symbolic derivative AST for each successfully computed sensitivity;
- analytic derivative value;
- finite-difference value and step;
- absolute difference and allowed tolerance;
- per-variable verification status;
- aggregate counts and status;
- explicit claims and limitations.

The caller must separately preserve the exact model AST bytes, model revision, unit declarations, evaluation point, options, engine version, output report and digests. The analyzer does not sign, seal or authenticate these artifacts.

## 9. Procedures AL18614.01–AL18614.40

01. Validate model envelope and model_id.
02. Validate ordered non-empty variable list.
03. Reject duplicate variable names.
04. Validate every evaluation-point value is finite.
05. Reject missing declared variables.
06. Reject undeclared extra point variables.
07. Validate expression root shape.
08. Validate AST depth limit.
09. Validate operator names against the allowlist.
10. Validate unary and binary operator arity.
11. Reject non-finite constants.
12. Reject undeclared AST variables.
13. Require constant exponent for power.
14. Evaluate the original expression at the declared point.
15. Reject division by zero.
16. Reject logarithm domain violations.
17. Reject square-root domain violations.
18. Detect non-finite intermediate and final values.
19. Derive constant sensitivity as zero.
20. Derive own-variable sensitivity as one.
21. Derive other-variable sensitivity as zero.
22. Apply sum and difference rules.
23. Apply product rule.
24. Apply quotient rule.
25. Apply exponential and logarithmic chain rules.
26. Apply sine and cosine chain rules.
27. Apply square-root chain rule.
28. Apply constant-exponent power rule.
29. Evaluate each symbolic derivative at the point.
30. Generate central finite-difference perturbations.
31. Reject invalid finite-difference step.
32. Mark boundary/singularity perturbations INDETERMINATE.
33. Compare using explicit absolute and relative tolerances.
34. Mark tolerance violations MISMATCH.
35. Preserve derivative AST and numeric evidence.
36. Preserve exact declared variable order.
37. Never execute source code or arbitrary callbacks.
38. Never claim formal proof or independent implementation.
39. Never claim dimensional consistency without dimensional analysis.
40. Export only local sensitivity data for explicit AL-186.13 integration.

## 10. Invariants INV18614-01–INV18614-40

01. Model identity is explicit.
02. Variable order is explicit and stable.
03. Variable names are unique.
04. Every declared variable has exactly one point value.
05. Undeclared point values are rejected.
06. Every point value is finite.
07. AST is bounded and data-only.
08. Unknown AST operators are rejected.
09. AST arity is exact.
10. AST depth is limited.
11. Constants are finite.
12. Variables resolve only through declared point values.
13. Arbitrary PHP execution is impossible through the AST.
14. Power exponent is constant in this version.
15. Domain errors never produce VERIFIED.
16. Division by zero never produces a numeric result.
17. Non-finite intermediate results are rejected.
18. Symbolic derivatives preserve source AST semantics.
19. Constant derivatives are zero.
20. Variable derivatives are exact indicator values.
21. Product rule is applied in full.
22. Quotient rule preserves numerator and denominator terms.
23. Chain rules preserve inner derivatives.
24. Derivative values are evaluated at the declared point.
25. Finite differences perturb only one variable at a time.
26. Finite-difference step is positive and finite.
27. Absolute and relative tolerances are explicit.
28. A mismatch cannot be marked VERIFIED.
29. Unavailable numerical checks remain INDETERMINATE.
30. The numerical cross-check is not called a proof.
31. Variable order is suitable for covariance matrix alignment.
32. Unit strings are not silently invented.
33. Dimensional correctness is not claimed.
34. Global model validity is not claimed.
35. Derivative AST is retained for audit.
36. Engine version is retained.
37. Output is deterministic for fixed inputs and runtime semantics.
38. No input artifact is mutated.
39. No external network or file access occurs.
40. AL-186.13 integration cannot silently upgrade an unverified sensitivity.

## 11. Test scenarios T18614-01–T18614-40

01. Constant expression has zero derivative for every declared variable.
02. Variable x differentiated by x gives one.
03. Variable x differentiated by y gives zero.
04. Sum rule for x+y.
05. Difference rule for x-y.
06. Product rule for x*y.
07. Quotient rule for x/y away from zero denominator.
08. Exponential chain rule.
09. Natural logarithm chain rule in domain.
10. Sine chain rule.
11. Cosine chain rule.
12. Square-root chain rule for positive argument.
13. Constant integer power.
14. Constant fractional power with positive base.
15. Non-constant exponent is rejected.
16. Unknown operator is rejected.
17. Wrong operator arity is rejected.
18. Unknown AST variable is rejected.
19. Duplicate declared variable is rejected.
20. Missing evaluation variable is rejected.
21. Extra evaluation variable is rejected.
22. NaN or INF evaluation point is rejected.
23. NaN or INF constant is rejected.
24. Excessive AST depth is rejected.
25. Division by zero yields INDETERMINATE.
26. Logarithm of non-positive value yields INDETERMINATE.
27. Square root of negative value yields INDETERMINATE.
28. Non-finite intermediate result yields INDETERMINATE.
29. Central difference agrees for a linear function.
30. Central difference agrees for a quadratic function within tolerance.
31. Central difference agrees for a smooth nonlinear function within tolerance.
32. Deliberately corrupted symbolic fixture yields MISMATCH.
33. Perturbation crossing a domain boundary yields INDETERMINATE.
34. Zero finite-difference step is invalid.
35. Negative finite-difference step is invalid.
36. Negative absolute tolerance is invalid.
37. Non-finite relative tolerance is invalid.
38. Derivative AST is retained in report.
39. Variable order remains stable for covariance matrix mapping.
40. VERIFIED does not claim formal proof, independent implementation, dimensional analysis or global validity.

## 12. Integration with AL-186.13

The analyzer returns one sensitivity per declared variable in explicit variable order. AL-186.13 covariance matrix rows and columns must use precisely this same order. No sorting, map iteration or inferred reordering may occur between the two components.

Only sensitivities with `VERIFIED_WITHIN_TOLERANCE` may be proposed for a strict verified-input workflow. MISMATCH and INDETERMINATE results must remain visible and must not be silently substituted by finite-difference values. A caller may still retain analytic estimates for exploratory work, but must label them as unverified and must not represent them as accepted metrological coefficients.

The analyzer does not provide unit dimensions. A separate dimensional-analysis stage must verify that each derivative has output-unit/input-unit dimensions before AL-186.13 uses it in a traceable uncertainty budget.

## 13. Limitations and future work

This first slice does not implement:
- symbolic simplification or common-subexpression elimination;
- general exponentiation with variable exponents;
- piecewise expressions, conditionals, lookup tables or discontinuous models;
- matrices, vectors or multiple outputs;
- automatic unit parsing and dimensional algebra;
- interval arithmetic or global derivative bounds;
- automatic differentiation independent of symbolic rules;
- high-precision arithmetic;
- adaptive finite-difference step selection;
- uncertainty of model parameters or model discrepancy;
- formal proof of derivative correctness.

Future work should introduce a typed dimensional expression layer, interval/dual-number independent checks, AST canonicalization with source maps, domain analysis, expression complexity budgets and multi-output Jacobians.

## 14. Scientific references

- JCGM 100:2008, Guide to the Expression of Uncertainty in Measurement (GUM), including sensitivity coefficients and first-order uncertainty propagation.
- JCGM 101:2008, Supplement 1 to the GUM, for distribution propagation using Monte Carlo methods.
- NIST Technical Note 1297, Guidelines for Evaluating and Expressing the Uncertainty of NIST Measurement Results.
- NIST Digital Library of Mathematical Functions, sections on derivatives and elementary functions.

References motivate the metrological context; they do not certify this implementation or replace independent validation.

## 15. Acceptance and maturity

Acceptance requires executable scenarios, independently checked reference derivatives, domain-boundary fixtures, finite-difference convergence checks, AST security review, deterministic output verification and explicit covariance-order integration tests.

Tests, GitHub Actions and CI are not run as part of this publication. AL-186.14 remains L1.

**Conclusion:** AL-186.14 creates an auditable bridge from a bounded mathematical model to local sensitivity coefficients. It retains symbolic derivations and numerical cross-check evidence while refusing to confuse local agreement with proof, dimensional validity or global scientific correctness.
