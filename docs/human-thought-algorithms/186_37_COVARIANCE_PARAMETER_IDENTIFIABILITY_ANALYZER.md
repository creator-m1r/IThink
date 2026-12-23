# AL-186.37 — Covariance Parameter Identifiability Analyzer

**ID:** AL-186.37  
**Version:** 1.0.0  
**Component:** \`AGI_php/src/CovarianceParameterIdentifiabilityAnalyzer.php\`  
**Parent:** AL-186.36 Design Matrix Rank and Estimability Analyzer  
**Validation:** EXP-118, T18637-01–T18637-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`.

## 1. Purpose

AL-186.37 evaluates global injectivity of an explicitly declared **linear covariance-parameter map** for a Gaussian linear mixed model. It receives the observation-level random-effect design matrix Z from AL-186.36, explicit covariance basis matrices for random effects, and explicit residual covariance basis matrices.

For a linear covariance parameterization,

\[
V(\theta)=\sum_{j=1}^{p}\theta_j B_j,
\]

where each \(B_j\) is a declared symmetric \(n\times n\) matrix and each \(\theta_j\) is a scalar parameter. The analyzer constructs the linear map from the parameter vector to the unique entries of V and checks whether this map is injective.

For a random-effect component with selected design matrix \(Z_r\), a covariance basis matrix \(K_{rj}\) induces the observation-space basis

\[
B_{rj}=Z_r K_{rj} Z_r^\top.
\]

For a residual covariance parameter, its basis matrix is supplied directly in observation space. If the same parameter ID contributes to multiple independent components, the corresponding observation-space basis matrices are summed. This represents one shared scalar parameter affecting multiple covariance contributions.

## 2. Research basis and mathematical boundary

Wei Wang (2013) derives identifiability conditions for linear mixed-effects covariance structures and explains that non-identifiability can arise even when a model is not over-parameterized. Wang (2016/2017) gives necessary and sufficient checks for covariance parameter identifiability without requiring model fitting.

Amestoy, van de Wiel and van Wieringen (2024 issue; first published online 2023) formulate identifiability through injectivity of the covariance map and derive necessary and sufficient conditions that account for the image of potentially nonlinear covariance parameterizations. Their work is important for a strict boundary in this implementation: a simple full-column-rank check is exact for the declared linear map on an open parameter domain, but it is not a universal substitute for the more general nonlinear/domain-aware criterion.

For the supported model, define the symmetric-entry operator \(svec_u\) by listing entries \((i,j)\) for \(0\le i\le j<n\) in deterministic row-major upper-triangle order. Define

\[
M=
\begin{bmatrix}
svec_u(B_1)&svec_u(B_2)&\cdots&svec_u(B_p)
\end{bmatrix}.
\]

Then

\[
svec_u(V(\theta))=M\theta.
\]

When the admissible parameter domain contains a nonempty open subset of \(\mathbb R^p\), the declared linear covariance map is globally injective if and only if

\[
\operatorname{rank}(M)=p.
\]

If the rank is below p, a nonzero vector \(d\) in the null space satisfies \(Md=0\). Thus \(\theta\) and \(\theta+t d\), whenever both are in the declared parameter domain, produce the same covariance matrix. The analyzer reports a basis of such numerical directions, not a single arbitrary winner.

This condition concerns covariance-parameter identifiability for the supplied linear map. It does not by itself establish the identifiability of the complete statistical model, which also includes mean structure and distributional assumptions.

Research sources:
- Wang, W. (2013). *Identifiability of linear mixed effects models*. Electronic Journal of Statistics, 7, 244–263. DOI: https://doi.org/10.1214/13-EJS770
- Wang, W. (2017). *Checking identifiability of covariance parameters in linear mixed effects models*. Journal of Applied Statistics, 44(11), 1938–1946. DOI: https://doi.org/10.1080/02664763.2016.1238050
- Amestoy, M., van de Wiel, M.A., van Wieringen, W.N. (2024). *Identifiability of the random effects’ covariance matrix of the linear mixed model*. Communications in Statistics—Theory and Methods, 53(21), 7711–7722. DOI: https://doi.org/10.1080/03610926.2023.2272003

## 3. API

\`\`\`php
$report = $analyzer->analyze(
    $designMatrixReport,
    $randomEffectComponents,
    $residualComponents,
    $options
);
\`\`\`

The first argument must be a successful AL-186.36 report with schema ID \`ithink.design-matrix-rank-estimability-report\` and an observation-level \`result.random_matrix\`. A rank-deficient Z report is permitted: the covariance map must be evaluated using the actual supplied Z, not rejected solely because Z lacks full column rank.

### 3.1 Random-effect component declaration

Each entry in \`randomEffectComponents\` contains:
- \`component_id\`: globally unique non-empty component ID;
- \`z_column_ids\`: non-empty ordered list of column IDs from AL-186.36 result.random_matrix.column_ids;
- \`covariance_basis\`: non-empty ordered list of basis declarations.

Each covariance basis declaration contains:
- \`parameter_id\`: non-empty global parameter ID;
- \`matrix\`: finite symmetric \(q_r\times q_r\) numeric matrix, where \(q_r\) equals the number of selected Z columns.

The selected Z columns are copied in the caller-declared order. Each covariance basis matrix is interpreted in exactly that order. The analyzer computes \(Z_r K_{rj} Z_r^\top\). A basis matrix may contain off-diagonal entries, which represent covariance directions between the selected random-effect coefficients.

A parameter ID may occur in multiple different components. In that case, the analyzer adds all corresponding observation-space basis matrices into one \(B_j\). A parameter ID may not be repeated twice inside the same component declaration.

### 3.2 Residual component declaration

Each entry in \`residualComponents\` contains:
- \`component_id\`: globally unique non-empty component ID;
- \`parameter_id\`: non-empty global parameter ID;
- \`matrix\`: finite symmetric \(n\times n\) numeric basis matrix in observation space.

Examples of declared residual basis matrices include identity, block-diagonal, autoregressive basis, or another explicitly constructed symmetric matrix. The analyzer does not infer a residual structure from observation order, timestamps, unit IDs or AL-186.34 covariance labels. The caller must provide the exact basis matrix and preserve its construction provenance.

A residual parameter may share its parameter ID with a random-effect contribution. The induced basis matrices are then summed, which is essential for detecting confounding between random-effect and residual covariance contributions.

### 3.3 Options

- \`absolute_tolerance\`: default \(10^{-12}\);
- \`relative_tolerance\`: default \(10^{-10}\);
- \`parameter_space_type\`: must be \`OPEN_SUBSET_OF_R_P\` in this release.

The supported parameter-domain declaration represents an open subset of a p-dimensional Euclidean parameter space. It covers common interior parameter regions such as positive variance parameters and positive-definite covariance matrices. It does not represent a parameter space restricted to a lower-dimensional surface, a singleton, or a nonlinear image with boundary-only admissibility.

## 4. Covariance basis construction

### 4.1 Extracting Z columns

The analyzer validates the AL-186.36 report schema, observation count, Z row count, Z column IDs, row widths and finite numeric entries. Each random-effect component selects its exact Z columns by ID. Unknown, duplicated or empty selections are rejected.

### 4.2 Random-effect basis

For every declared \(K_{rj}\), the analyzer checks:
- exact square dimensions;
- numeric finite entries;
- symmetry under the declared absolute-plus-relative tolerance.

It then computes every entry of \(B_{rj}=Z_rK_{rj}Z_r^\top\) using explicit matrix multiplication. Non-finite derived values or overflow are rejected. The implementation does not assume K is diagonal, does not assume independent random slopes, and does not infer a covariance structure from the names of random terms.

### 4.3 Residual basis

Residual basis matrices are validated as finite symmetric n-by-n matrices. Their values are used as supplied. The analyzer does not estimate a residual covariance or transform a declared AR(1), compound-symmetry, spatial, or unstructured label into a matrix.

### 4.4 Shared parameters and aggregation

For each global parameter ID, all contributions from all random and residual components are added elementwise. This yields exactly one observation-space basis matrix \(B_j\) per scalar parameter. This aggregation makes parameter sharing explicit and allows the analyzer to detect whether a shared residual/random parameterization creates a zero or dependent covariance direction.

## 5. Identifiability matrix

The analyzer traverses the upper triangle of each aggregated \(B_j\) in deterministic row-major order. Diagonal and off-diagonal entries are included once each. No \(\sqrt{2}\) weighting is applied: the unweighted upper-triangle representation is an injective coordinate representation of symmetric matrices and therefore preserves linear dependence and rank.

Parameter columns are sorted by parameter ID for deterministic output. The matrix has \(n(n+1)/2\) rows and p columns. The report retains the complete matrix and its row/column semantics.

The analyzer computes numerical rank using partial-pivot Gauss–Jordan elimination with matrix scaling and an effective tolerance:

\[
\tau_{\mathrm{normalized}}=
\frac{\tau_{\mathrm{absolute}}}{\max |M_{ij}|}
+\tau_{\mathrm{relative}}.
\]

The original matrix scale and normalized tolerance are both reported. Rank is tolerance-dependent and must not be presented as an exact symbolic rank.

## 6. Non-identifiability witnesses

When rank(M) is less than p, the analyzer constructs a numerical basis of the null space by assigning one free parameter coordinate to 1 at a time and solving for pivot coordinates in the reduced row-echelon system.

Each witness contains:
- free parameter index;
- full coefficient vector aligned with sorted \`parameter_ids\`;
- maximum absolute residual \(\max_i |(Md)_i|\).

A witness describes a parameter perturbation direction that leaves all represented covariance entries unchanged up to the reported numerical residual. It is not a claim that arbitrary movement along the direction remains inside every possible constrained parameter domain. The supported open-domain declaration makes local movement possible around interior points, but the caller must preserve the actual admissible parameter bounds.

If nullity is greater than one, the report returns a basis spanning the numerical null space. It does not select a single direction as uniquely responsible for the ambiguity.

## 7. Result states

- \`LINEAR_COVARIANCE_MAP_IDENTIFIABLE\`: numerical rank equals the number of declared scalar parameters under the stated tolerance and open-domain assumption.
- \`LINEAR_COVARIANCE_MAP_NON_IDENTIFIABLE\`: numerical rank is below the number of parameters; null-space witness directions are returned.
- \`INVALID_INPUT\`: source report, matrix, component, parameter, tolerance, or domain declaration is invalid.

The report separately preserves:
- parameter IDs and contributing components;
- covariance basis matrix;
- rank, nullity and pivot/dependent parameter indices;
- null-space witness basis and residuals;
- matrix scale and effective tolerance;
- source report schema and analyzer version;
- deterministic parameterization fingerprint.

## 8. Positive-semidefinite feasibility is a separate problem

A covariance matrix must be positive semidefinite (and often positive definite for a nonsingular Gaussian likelihood). This analyzer checks symmetry and finite values of basis matrices but does **not** establish that a candidate \(V(\theta)\), K matrix, or parameterized covariance is positive semidefinite for every admissible parameter value.

Linear injectivity and PSD feasibility are logically distinct:
- a covariance map may be injective while some parameter values produce an invalid non-PSD covariance;
- a non-identifiable map may still produce PSD covariance matrices;
- a PSD constraint can restrict the admissible parameter domain and may matter for nonlinear or boundary-restricted parameterizations.

The report therefore sets \`positive_semidefinite_feasibility_evaluated = false\`. A separate PSD feasibility analyzer must consume the exact parameterization and domain. No Cholesky/eigenvalue claim is made here.

## 9. Explicit limitations

AL-186.37 does not:
- analyze nonlinear covariance parameterizations;
- handle lower-dimensional or boundary-only parameter domains;
- compute a general nonlinear injectivity criterion;
- compute a Jacobian at a parameter point or local differential identifiability;
- prove identifiability of the complete probability model;
- check positive semidefiniteness or positive definiteness;
- estimate covariance parameters or fit a model;
- calculate likelihood, Fisher information, standard errors or confidence intervals;
- infer covariance basis matrices from a structure label;
- infer residual correlation from observation order or time;
- treat rank of Z as a substitute for rank of the covariance map;
- silently drop or merge parameters;
- authorize statistical analysis.

## 10. Provenance and reproducibility

The source AL-186.36 report must be archived with:
- original observations and their order;
- factor declarations and random-term declarations;
- Z column IDs and values;
- covariance component declarations;
- every K basis and residual basis matrix;
- parameter IDs, shared-parameter aggregation, tolerances and parameter-domain declaration;
- complete output matrix, rank and null-space witnesses.

The canonical fingerprint recursively sorts associative keys, preserves list order and scalar types, and uses JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES, JSON_PRESERVE_ZERO_FRACTION and JSON_THROW_ON_ERROR. The fingerprint identifies the declared parameterization; it does not prove authorship, trusted time, source authenticity, measurement truth or scientific validity.

## 11. Integration sequence

1. AL-186.33 generates the planned experimental-unit hierarchy.
2. AL-186.34 specifies candidate fixed/random effects and covariance assumptions.
3. AL-186.35 independently checks structural correspondence and provenance.
4. AL-186.36 constructs observation-level X and Z from explicit observations.
5. AL-186.37 constructs the linear covariance map and tests its injectivity.
6. A subsequent PSD feasibility component checks admissible covariance matrices and parameter domains.
7. A subsequent nonlinear identifiability component handles nonlinear covariance parameterizations and domain-aware injectivity.
8. Human statistical review resolves parameter meaning, admissible domains and model assumptions.
9. A separate fitting component performs estimation only after review.
10. AL-186.26 archives declarations, matrices, reports, approvals and results.

## 12. Procedures AL18637.01–AL18637.40

01. Validate JSON serializability of all input declarations. 02. Validate AL-186.36 report schema. 03. Validate successful source result structure. 04. Validate observation count. 05. Validate Z row count. 06. Validate Z row widths. 07. Validate finite Z entries. 08. Validate unique Z column IDs. 09. Validate random component list shape. 10. Validate residual component list shape. 11. Validate unique component IDs across both source types. 12. Validate random component IDs. 13. Validate non-empty Z column selection. 14. Resolve every selected Z column ID. 15. Preserve selected Z column order. 16. Validate covariance basis list. 17. Validate globally non-empty parameter IDs. 18. Reject duplicate parameter IDs within one component. 19. Validate K matrix dimensions. 20. Validate K matrix finite entries. 21. Validate K matrix symmetry. 22. Compute ZKZ-transpose basis. 23. Reject non-finite derived basis entries. 24. Validate residual basis dimensions. 25. Validate residual basis finite entries. 26. Validate residual basis symmetry. 27. Aggregate contributions sharing one parameter ID. 28. Validate parameter-domain type. 29. Validate absolute and relative tolerances. 30. Sort global parameter IDs deterministically. 31. Vectorize upper-triangle covariance entries. 32. Construct parameter-to-covariance matrix M. 33. Normalize M by its maximum absolute scale. 34. Calculate numerical rank with partial pivoting. 35. Calculate nullity. 36. Construct a null-space witness basis. 37. Calculate witness reconstruction residuals. 38. Separate covariance-map identifiability from PSD feasibility. 39. Preserve source, tolerance and parameterization fingerprints. 40. Emit deterministic non-authorizing report.

## 13. Invariants INV18637-01–INV18637-40

01. Source observations originate from an explicit AL-186.36 report. 02. Planned runs are not silently treated as observed data. 03. Z values are validated finite numbers. 04. Z column IDs are unique. 05. Component IDs are globally unique. 06. Every selected Z column exists. 07. Selected column order is preserved. 08. Every K matrix matches selected Z dimension. 09. Every K entry is finite. 10. Every K matrix is symmetric within tolerance. 11. Every residual basis matrix is n-by-n. 12. Every residual basis entry is finite. 13. Every residual basis matrix is symmetric within tolerance. 14. Every scalar parameter has a stable non-empty ID. 15. A parameter may intentionally contribute to multiple components. 16. Duplicate same-component parameter declarations are rejected. 17. Shared parameter contributions are summed, never overwritten. 18. Random covariance basis is computed as ZKZ-transpose. 19. Residual basis is used exactly as declared. 20. No covariance structure is inferred from labels. 21. The covariance map is explicitly linear. 22. The supported parameter domain is an open subset of R^p. 23. Nonlinear and lower-dimensional domains are rejected as unsupported. 24. Symmetric entries are represented once. 25. Parameter columns are deterministically ordered. 26. Matrix scale is preserved. 27. Rank tolerance is preserved. 28. Numerical rank is labeled tolerance-dependent. 29. Rank equals parameter count only under the declared criterion. 30. Nullity equals parameter count minus rank. 31. Every null witness aligns with parameter IDs. 32. Every null witness reports residual. 33. Multiple null directions are retained. 34. No parameter is silently dropped. 35. Z rank is not substituted for covariance-map rank. 36. PSD feasibility is not inferred. 37. No covariance parameter is estimated. 38. No model is fitted. 39. Scientific validity is not asserted. 40. Analysis is not authorized.

## 14. Test scenarios T18637-01–T18637-40

01. Invalid source report schema rejected. 02. Invalid source report status rejected. 03. Missing random matrix rejected. 04. Observation count mismatch rejected. 05. Random matrix row count mismatch rejected. 06. Random matrix row width mismatch rejected. 07. Non-finite Z entry rejected. 08. Duplicate Z column ID rejected. 09. Random component container must be a list. 10. Residual component container must be a list. 11. Duplicate component ID across source types rejected. 12. Empty random Z selection rejected. 13. Unknown Z column ID rejected. 14. Z column selection order preserved. 15. Empty covariance basis rejected. 16. Empty parameter ID rejected. 17. Duplicate parameter ID inside one component rejected. 18. K dimension mismatch rejected. 19. Non-finite K entry rejected. 20. Non-symmetric K rejected. 21. Diagonal K basis produces ZKZ-transpose. 22. Off-diagonal K basis produces symmetric covariance contribution. 23. Multiple K bases produce separate parameter columns. 24. Shared parameter across components aggregates contributions. 25. Residual basis dimension mismatch rejected. 26. Non-finite residual basis entry rejected. 27. Non-symmetric residual basis rejected. 28. Identity residual basis is represented correctly. 29. Shared random/residual parameter contributions aggregate. 30. Full-column-rank covariance map is identified. 31. Duplicate covariance basis columns produce non-identifiability. 32. Linear combination dependency produces null-space witness. 33. Nullity and witness count reconcile. 34. Witness residual is reported. 35. Rank-deficient Z is still evaluated through actual ZKZ-transpose. 36. Absolute tolerance affects numerical rank deterministically. 37. Relative tolerance affects numerical rank deterministically. 38. Unsupported nonlinear/lower-dimensional domain rejected. 39. PSD feasibility remains NOT_EVALUATED. 40. Fitting, estimation and analysis authorization remain false.

## 15. Complexity and maturity

Let n be the number of observations, q the number of selected random-effect columns, p the number of distinct covariance parameters, and c the number of random/residual covariance basis contributions. Constructing each random basis costs O(n²q²) in the direct multiplication implementation. Aggregating residual bases costs O(cn²). The parameter-to-covariance matrix has n(n+1)/2 rows and p columns. Gaussian elimination has worst-case cubic dependence on the matrix dimension and is implemented in dense form; memory is O(n²p) for the covariance map plus O(n²p) for retained basis matrices.

This initial implementation favors transparent deterministic operations over sparse or operator-based performance. Large n and p require future sparse/banded representations, memory budgets and independent numerical backends. Those optimizations must preserve exact component provenance and witness semantics.

PHP lint, runtime tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.37 remains L1.

**Conclusion:** AL-186.37 moves IThink from inspecting the random-effect design matrix to inspecting the actual declared mapping from covariance parameters to the observation covariance. It exposes parameter combinations that cannot be distinguished by the supplied design without fitting a model or hiding ambiguous parameters.
