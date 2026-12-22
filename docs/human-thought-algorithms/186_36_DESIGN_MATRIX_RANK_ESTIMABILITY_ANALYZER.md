# AL-186.36 — Design Matrix Construction and Rank/Estimability Analyzer

**ID:** AL-186.36  
**Version:** 1.0.0  
**Component:** `AGI_php/src/DesignMatrixRankEstimabilityAnalyzer.php`  
**Parent:** AL-186.35 Independent Mixed-Model Structure Validator  
**Validation:** EXP-118, T18636-01–T18636-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.36 converts an explicit observation-level dataset and explicit factor/term declarations into fixed-effect matrix X and random-effect matrix Z. It reports matrix dimensions, numerical rank, nullity, pivot/dependent columns, approximate linear-dependency witnesses, categorical missing-cell diagnostics, and estimability of caller-declared linear contrasts.

This is not a model fitter. It does not infer a covariance model, fit variance components, calculate standard errors, or authorize analysis.

The input must contain actual observation-level rows. A design generator's planned terminal runs are not silently treated as observed measurements. Planned design rows and observed data rows are distinct evidence classes and must be passed with their provenance by a caller.

## 2. Research basis and mathematical boundaries

For the fixed part of a linear model, the mean is Xβ. Full column rank of X is the standard condition for unique identification of every coefficient in the declared parameterization. If X is rank deficient, some coefficient vectors produce the same fitted mean. This does not imply that every scientifically meaningful contrast is non-estimable.

For a declared contrast Lβ, estimability is tested by whether L belongs to the row space of X. In this implementation, X and the contrast row are normalized independently before the contrast row is appended. The analyzer then reuses the effective normalized tolerance computed for X. This prevents a mere rescaling of the contrast coefficients from changing its estimability classification. A contrast is classified as estimable when the numerical rank is unchanged.

For a linear mixed model, fixed-effect mean identifiability and covariance-parameter identifiability are different problems. Covariance identifiability depends on the random-effect design matrix, the parameterized covariance structures, and the residual covariance structure. Rank of Z alone is not a proof of covariance-parameter identifiability.

Sources:
- Wang, W. (2013), *Identifiability of linear mixed effects models*, Electronic Journal of Statistics 7, 244–263. https://doi.org/10.1214/13-EJS770
- Wang, W. (2016), *Identifiability of covariance parameters in linear mixed effects models*, Linear Algebra and its Applications 506, 603–613. https://doi.org/10.1016/j.laa.2016.06.022
- Amestoy, M., van de Wiel, M.A., van Wieringen, W.N. (2023), *Identifiability of the random effects’ covariance matrix of the linear mixed model*. https://doi.org/10.1080/03610926.2023.2272003
- MixedModels.jl, *Rank deficiency in mixed-effects models*: https://juliastats.org/MixedModels.jl/v4.22/rankdeficiency/
- Kuznetsova, A., Brockhoff, P.B., Christensen, R.H.B. (2017), *lmerTest Package: Tests in Linear Mixed Effects Models*, Journal of Statistical Software 82(13). https://doi.org/10.18637/jss.v082.i13

The sources establish why rank, estimability and covariance identifiability must remain separate report dimensions. Numerical rank is tolerance-dependent; exact algebraic rank and floating-point numerical rank are not interchangeable.

## 3. API and data contract

```php
$report = $analyzer->analyze(
    $observations,
    $factors,
    $fixedTerms,
    $randomTerms,
    $contrasts,
    $options
);
```

### 3.1 Observations

Each observation has:
- unique non-empty `observation_id`;
- `factor_values`, an associative map from factor ID to typed value.

The observation table represents the rows actually analyzed by this component. Missing factor values are rejected. Numeric values must be finite integers/floats. Categorical values must exactly match a declared level using type-sensitive comparison.

This release does not accept a response vector or fit a regression. The response is intentionally outside this matrix-construction contract.

### 3.2 Factor declarations

Each factor has `factor_id` and `type`:
- `NUMERIC`: one numeric column, preserving the supplied numerical scale;
- `CATEGORICAL`: explicit ordered `levels` and coding.

Categorical coding:
- `TREATMENT`: one indicator for each non-reference level; the reference level is explicit or the first declared level;
- `SUM`: one column for each level except the final declared level; the final level is encoded as -1 in every contrast column;
- `ONE_HOT`: one indicator column for every declared level.

Coding and reference levels are part of the model parameterization. Changing them changes the meaning and identity of coefficients. No implicit alphabetic ordering or inferred reference category is allowed.

### 3.3 Fixed terms and interactions

Each fixed term contains a unique `term_id` and an ordered `factor_ids` list.
- One factor ID creates a main-effect term.
- Two or more factor IDs create the Cartesian product of their declared factor columns, representing an interaction basis.
- Factor order is preserved in generated column identifiers.
- An intercept is included by default and can be disabled explicitly with `include_intercept = false`.

The caller is responsible for declaring the intended terms. The component does not infer interactions from observed correlations or silently add hierarchical terms.

### 3.4 Random terms

Each random term contains:
- unique `term_id`;
- categorical `grouping_factor_id`;
- optional `group_levels` (defaults to the factor's declared levels);
- optional `slope_factor_ids`.

For each declared group level, Z receives an intercept column and one column for every encoded slope basis column. Slope columns are multiplied by the group indicator. The matrix is an incidence/design matrix only; it does not encode or estimate a covariance matrix.

This release models one categorical grouping factor per random term. Nested/crossed covariance structures, correlations between random slopes, and residual covariance are not inferred from Z. Those declarations remain in AL-186.34 and require a later covariance-parameter identifiability component.

### 3.5 Contrasts

Each contrast has a unique `contrast_id` and a coefficient vector whose length and order exactly match X's `column_ids`. A contrast is tested for row-space membership using the same numerical tolerance as the matrix rank calculation.

The caller must construct the contrast in the same coding parameterization as X. The analyzer does not translate scientific estimands into contrast vectors automatically.

### 3.6 Numerical options

- `absolute_tolerance`, default 1e-12;
- `relative_tolerance`, default 1e-10;
- `include_intercept`, default true;
- `maximum_combinations_per_term`, default 10,000.

Tolerances must be finite and non-negative. Combination limit must be a positive integer. The effective rank threshold is reported. The chosen tolerance is part of the result and must be archived with the matrix.

## 4. Matrix construction

### 4.1 Fixed matrix X

Rows follow observation order. Columns follow intercept, fixed-term declaration order, factor declaration level order, and deterministic product order. The report retains all matrix values and exact column IDs.

### 4.2 Random matrix Z

Rows follow observation order. Columns follow random-term declaration order, group-level declaration order and slope-basis order. For an observation, a group-specific column is zero unless the observation belongs to that group. The intercept basis is 1; each slope basis is multiplied by its group's indicator.

### 4.3 Missing categorical combinations

For every fixed term with at least two categorical factors, the analyzer enumerates the declared Cartesian product, compares it with combinations present in the observation rows, and returns all missing combinations. If the Cartesian product exceeds the explicit combination limit, the diagnostic is NOT_EVALUATED_LIMIT_EXCEEDED rather than a partial or truncated claim.

Missing cells are descriptive evidence. They may cause rank deficiency, but not every missing cell necessarily makes every coefficient or estimand non-estimable. The rank and contrast tests remain authoritative for their declared numerical parameterization.

## 5. Rank algorithm and dependency witnesses

The current implementation uses partial-pivot Gaussian elimination in floating-point arithmetic. The matrix is first normalized by its maximum absolute entry when that scale exceeds the absolute tolerance. The effective threshold in normalized coordinates is `absolute_tolerance / matrix_scale + relative_tolerance`; the report retains the original matrix scale and effective threshold. This is algebraically equivalent to an absolute-plus-relative threshold in original coordinates. The report retains the tolerances, matrix scale, effective threshold, pivot columns and dependent columns.

For each dependent column, the elimination result is used to calculate an approximate linear combination of pivot columns and a maximum absolute reconstruction residual. The witness is numerical, not an exact symbolic identity. Its residual is reported in original matrix units and must be interpreted relative to matrix scale and the declared tolerance.

Exact structural checks separately detect zero columns and byte/value-identical duplicate columns using explicit tolerances. This is not a general exact rational rank engine. It does not claim that absence of duplicate columns implies full rank: a dependency can involve three or more columns.

This release does not implement SVD, QR with column pivoting, arbitrary-precision rational arithmetic, condition-number estimation, or interval-certified rank. Those are future numerical backends. Ill-conditioned matrices can produce tolerance-sensitive classifications; such cases require independent numerical review.

## 6. Estimability and identifiability report

The analyzer reports separately:
- `X.full_column_rank`;
- `X.rank` and `X.nullity`;
- `Z.full_column_rank`;
- `Z.rank` and `Z.nullity`;
- pivot/dependent columns and approximate dependency witnesses;
- estimability of each supplied contrast;
- missing categorical combinations;
- exact structural zero/duplicate column findings.

It always states:
- `covariance_parameter_identifiability_evaluated = false`;
- `model_fitted = false`;
- `variance_components_estimated = false`;
- `scientific_validity_established = false`;
- `analysis_authorized = false`;
- `human_statistical_review_required = true`.

A rank-deficient Z does not automatically mean a covariance parameter is non-identifiable, and full rank Z does not prove covariance-parameter identifiability. The covariance parameterization and residual covariance model must be supplied to a separate analysis.

## 7. Validation and failure behavior

Invalid shape, unknown factor references, invalid level values, non-finite numeric values, duplicate IDs, malformed contrast vectors, unsupported coding, invalid tolerances and resource-limit violations return INVALID_INPUT with structured issue codes and paths. No partial matrix is presented as a successful result.

Matrices are not silently column-dropped or reparameterized. Every declared column remains visible. The analyzer does not choose a preferred generalized inverse or silently remove aliases.

## 8. Safety, provenance and reproducibility

Observation order, factor level order, term order, coding, reference levels, intercept policy, tolerances and combination limit affect matrix identity. They must be preserved in the AL-186.26 immutable archive with the original input data and report.

The canonical serialization policy recursively sorts associative keys, preserves list order, preserves scalar types, and uses JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES, JSON_PRESERVE_ZERO_FRACTION and JSON_THROW_ON_ERROR.

The report is deterministic for identical inputs and runtime numeric behavior. SHA-256 identity is not a proof of source authenticity or scientific truth. Floating-point rank may vary across platforms or numerical libraries; this implementation's own elimination order and tolerance are part of the method record.

## 9. Explicit non-goals

AL-186.36 does not:
- fit fixed or mixed models;
- estimate β, random effects, variance components or covariance parameters;
- compute standard errors, confidence intervals, p-values, degrees of freedom, power or likelihood;
- infer covariance identifiability from Z rank;
- prove exact rational rank or use arbitrary-precision arithmetic;
- compute SVD, QR decomposition, condition numbers or interval bounds;
- automatically delete columns, select contrasts or alter factor coding;
- infer scientific estimands;
- treat planned design rows as observed data;
- authorize an experiment or statistical analysis.

## 10. Integration

1. AL-186.33 creates the planned experimental-unit hierarchy.
2. AL-186.34 specifies candidate fixed/random roles and covariance assumptions.
3. AL-186.35 checks structural correspondence and provenance.
4. AL-186.36 receives an explicit observation table and factor/term declarations, constructs X and Z, and checks rank and caller-defined contrasts.
5. A future AL-186.37 covariance-parameter identifiability analyzer consumes Z plus explicit covariance parameterization and residual covariance basis.
6. Human statistical review resolves parameterization, estimand and scientific design questions.
7. A separate fitting component performs approved estimation.
8. Post-fit diagnostics inspect convergence, singularity, residuals and sensitivity.
9. AL-186.26 archives inputs, matrices, rank reports, approvals and fitted outputs.

## 11. Procedures AL18636.01–AL18636.40

01. Validate observation list. 02. Validate factor list. 03. Validate fixed-term list. 04. Validate random-term list. 05. Validate contrast list. 06. Validate numerical tolerances. 07. Validate combination resource limit. 08. Validate unique factor IDs. 09. Validate factor type. 10. Validate categorical levels. 11. Validate categorical coding. 12. Validate reference level. 13. Validate unique observation IDs. 14. Validate factor value maps. 15. Reject missing factor values. 16. Reject non-finite numeric values. 17. Reject undeclared categorical levels. 18. Validate fixed-term IDs. 19. Validate fixed-term factor references. 20. Construct intercept according to policy. 21. Construct numeric columns. 22. Construct treatment-coded columns. 23. Construct sum-coded columns. 24. Construct one-hot columns. 25. Construct interaction product columns. 26. Validate random grouping factors. 27. Construct group-specific random intercept columns. 28. Construct group-specific slope columns. 29. Validate contrast vector dimensions. 30. Test contrast row-space membership. 31. Calculate X numerical rank. 32. Calculate Z numerical rank. 33. Report pivot columns. 34. Report dependent columns. 35. Calculate approximate dependency witnesses. 36. Detect exact structural zero columns. 37. Detect duplicate columns. 38. Enumerate missing categorical combinations within limit. 39. Preserve tolerances and method metadata. 40. Emit non-authorizing deterministic report.

## 12. Invariants INV18636-01–INV18636-40

01. Observations are explicit inputs. 02. Planned runs are not silently treated as observations. 03. Observation IDs are unique. 04. Factor IDs are unique. 05. Factor types are explicit. 06. Categorical levels are ordered and explicit. 07. Coding is explicit. 08. Reference level is explicit or deterministic by declaration. 09. Numeric values are finite. 10. Categorical values are declared. 11. Missing factor values are errors. 12. Term order is preserved. 13. Factor order in interactions is preserved. 14. Intercept policy is explicit. 15. X row order follows observations. 16. X column IDs are retained. 17. Z row order follows observations. 18. Z column IDs are retained. 19. Random grouping factors are categorical. 20. Random group levels are explicit. 21. Random slopes are declared. 22. Z is not a covariance matrix. 23. Rank tolerance is explicit. 24. Effective threshold is reported. 25. Numerical rank is labeled tolerance-dependent. 26. Pivot columns are retained. 27. Dependent columns are retained. 28. Dependency witnesses include residual. 29. Zero columns are reported. 30. Duplicate columns are reported. 31. Multi-column dependencies are not reduced to duplicate checks. 32. Contrasts match X column order. 33. Estimability uses row-space membership. 34. Missing cells are descriptive, not automatic verdicts. 35. Combination enumeration has a resource limit. 36. No automatic column deletion occurs. 37. Covariance identifiability is not inferred. 38. No model is fitted. 39. No scientific truth is asserted. 40. No analysis is authorized.

## 13. Test scenarios T18636-01–T18636-40

01. Empty observation list rejected. 02. Duplicate observation ID rejected. 03. Missing factor value rejected. 04. Unknown categorical level rejected. 05. Non-finite numeric value rejected. 06. Duplicate factor ID rejected. 07. Invalid factor type rejected. 08. Invalid categorical level list rejected. 09. Invalid coding rejected. 10. Unknown treatment reference rejected. 11. Missing fixed-term factor rejected. 12. Duplicate fixed-term ID rejected. 13. Intercept column constructed. 14. Intercept can be disabled. 15. Numeric factor column constructed. 16. Treatment coding excludes reference. 17. Sum coding uses final level as -1. 18. One-hot coding creates all declared columns. 19. Two-factor interaction product constructed. 20. Three-factor interaction product constructed. 21. Unknown random grouping factor rejected. 22. Non-categorical random grouping factor rejected. 23. Random intercept columns are group-specific. 24. Random slope columns are group-specific. 25. Invalid random slope rejected. 26. Invalid tolerance rejected. 27. Combination limit must be positive. 28. Zero X column detected. 29. Duplicate X columns detected. 30. Multi-column linear dependency detected with witness. 31. Full-rank X reported. 32. Rank-deficient X reported. 33. Rank and nullity reconcile. 34. Estimable contrast accepted. 35. Non-estimable contrast rejected. 36. Contrast vector dimension mismatch rejected. 37. Missing categorical combination reported. 38. Combination enumeration limit reported. 39. Z rank reported independently of X. 40. Covariance identifiability and analysis authorization remain false.

## 14. Complexity and maturity

Matrix storage is O(n(p+q)), where n is observation count, p is fixed-column count and q is random-column count. Gaussian elimination is O(m·n·k) for an m-by-n matrix with k pivot steps; worst-case square rank computation is cubic. Dependency witnesses add reconstruction work proportional to the number of dependent columns times matrix storage. Missing categorical combination enumeration is bounded by the caller-configured per-term combination limit.

PHP lint, runtime tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.36 remains L1.

**Conclusion:** AL-186.36 gives IThink an explicit numerical representation of fixed and random effects, exposes rank deficiencies rather than hiding them, and checks declared estimands without confusing mean-model rank with covariance-parameter identifiability.
