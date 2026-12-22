# AL-186.38 — Covariance Positive-Semidefinite Feasibility Analyzer

**ID:** AL-186.38  
**Version:** 1.0.0  
**Component:** \`AGI_php/src/CovariancePsdFeasibilityAnalyzer.php\`  
**Parent:** AL-186.37 Covariance Parameter Identifiability Analyzer  
**Validation:** EXP-118, T18638-01–T18638-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`.

## 1. Purpose

AL-186.38 evaluates whether explicitly supplied real symmetric matrices are positive semidefinite (PSD) or positive definite (PD), using a deterministic symmetric Jacobi eigenvalue algorithm and declared numerical tolerances.

It accepts:
1. A direct candidate matrix, already assembled by the caller.
2. An affine covariance evaluation \(V(\theta)=\sum_j \theta_j B_j\), where every basis matrix and every scalar parameter value is supplied explicitly.

The component does not estimate parameters, fit a model, optimize a covariance structure, repair a matrix, or prove that every point in a continuous parameter domain is feasible. It evaluates the finite matrices actually supplied in the request.

## 2. Mathematical definitions

For a real symmetric matrix \(A\in\mathbb R^{n\times n}\):

\[
A\succeq 0 \iff x^\top A x\ge 0\quad \forall x\in\mathbb R^n
\]

and

\[
A\succ 0 \iff x^\top A x>0\quad \forall x\ne 0.
\]

By the spectral theorem, these conditions are equivalent to all eigenvalues being respectively nonnegative or strictly positive. A PSD matrix may be singular; positive definiteness is strictly stronger.

The covariance cone is closed and convex. If \(A_1,\ldots,A_k\) are PSD and \(c_i\ge0\), then \(\sum_i c_i A_i\) is PSD. This fact is useful for understanding covariance parameter constraints, but this component does not infer a complete feasible parameter region from a finite set of evaluations.

Research basis:
- Harvard, *Semidefinite Optimization and Relaxation*, Chapter 2, §2.1: definition of PSD through the quadratic form and equivalent eigenvalue/factorization characterizations. https://hankyang.seas.harvard.edu/Semidefinite/sdp
- James R. Lee, University of Washington, *Lecture 1: PSD matrices*: spectral theorem, eigenvalue characterization and convex-cone property. https://homes.cs.washington.edu/~jrl/teaching/cse599Isp21/notes/lecture1.pdf
- MathWorks, *Determine Whether Matrix Is Symmetric Positive Definite*: floating-point eigenvalues near zero require tolerance-aware classification. https://www.mathworks.com/help/matlab/math/determine-whether-matrix-is-positive-definite.html
- R package svrep documentation, \`is_psd_matrix\`: symmetry and tolerance-scaled negative eigenvalue checks. https://search.r-project.org/CRAN/refmans/svrep/html/is_psd_matrix.html
- Wang (2013), *Identifiability of linear mixed effects models*: response covariance combines random-effect and residual covariance contributions; identifiability and covariance feasibility are separate questions. DOI: https://doi.org/10.1214/13-EJS770

## 3. API

\`\`\`php
$report = $analyzer->analyze(
    $candidates,
    $options
);
\`\`\`

Each candidate has a unique non-empty \`matrix_id\`.

### 3.1 Direct matrix candidate

\`\`\`php
[
    'matrix_id' => 'V-observed-design-A',
    'matrix' => [
        [2.0, 0.5],
        [0.5, 1.0],
    ],
]
\`\`\`

The matrix must be a non-empty, square, finite numeric array. It must be symmetric within the declared symmetry tolerance. A matrix outside that tolerance is reported as \`NOT_SYMMETRIC\`; the eigensolver is not run for that candidate.

### 3.2 Affine parameter evaluation

\`\`\`php
[
    'matrix_id' => 'V-theta-001',
    'basis_matrices' => [
        [
            'parameter_id' => 'residual_variance',
            'matrix' => [[1.0, 0.0], [0.0, 1.0]],
        ],
        [
            'parameter_id' => 'random_intercept_variance',
            'matrix' => [[1.0, 1.0], [1.0, 1.0]],
        ],
    ],
    'parameter_values' => [
        'residual_variance' => 0.25,
        'random_intercept_variance' => 1.5,
    ],
]
\`\`\`

The evaluated matrix is assembled as the exact declared finite sum:

\[
V(\theta)=\sum_{j=1}^{p}\theta_j B_j.
\]

Every parameter ID must have exactly one basis declaration in the candidate and exactly one finite numeric value. Duplicate parameter IDs, undeclared parameter values, missing parameter values, inconsistent basis dimensions, non-square bases, non-finite entries and arithmetic overflow are input errors. Parameter values may be negative at this layer: the analyzer tests the resulting matrix, and does not silently impose variance-component bounds. A higher-level parameter-domain validator must separately enforce model-specific constraints such as nonnegative variances or bounded correlations.

### 3.3 Options

- \`absolute_tolerance\`: default \(10^{-12}\), finite and nonnegative.
- \`relative_tolerance\`: default \(10^{-10}\), finite and nonnegative.
- \`maximum_jacobi_rotations\`: optional positive integer. If omitted, default is \(\max(50,20n^2)\).

The symmetry tolerance is:

\[
\tau_s=\tau_a+\tau_r\max_{i,j}|A_{ij}|.
\]

The eigensolver convergence tolerance is:

\[
\tau_c=\tau_a+\tau_r\max_{i,j}|A_{ij}|.
\]

The PSD classification tolerance is:

\[
\tau_\lambda=\tau_a+\tau_r\max_i|\lambda_i|.
\]

The report stores the relevant scales and thresholds. These tolerances are computational declarations, not universal scientific constants.

## 4. Input validation

For each candidate, the analyzer validates:
1. Candidate container is a list.
2. Candidate declaration is an associative record.
3. Matrix ID is a non-empty string and unique across the request.
4. Direct matrix or affine declaration is present.
5. Matrix dimension is positive.
6. Matrix has exactly n rows.
7. Every row has exactly n entries.
8. Every entry is an integer or float and finite.
9. Every affine basis ID is non-empty and unique within that candidate.
10. Every affine parameter has a matching basis.
11. Every basis matrix has the same square dimension.
12. Every affine parameter value is finite numeric.
13. Every arithmetic accumulation remains finite.
14. Tolerances are finite and nonnegative.
15. Rotation limit, when supplied, is a positive integer.

Malformed candidates do not receive a PSD/PD conclusion. The request returns structured issues and retains any candidate reports that were independently completed before the invalid request was finalized.

## 5. Symmetry validation and round-off handling

For each pair \(i<j\), calculate:

\[
\delta_{ij}=|A_{ij}-A_{ji}|.
\]

Let \(\delta_{\max}=\max_{i<j}\delta_{ij}\). If \(\delta_{\max}>\tau_s\), return \`NOT_SYMMETRIC\` and do not call the symmetric eigensolver.

If asymmetry is within tolerance, the eigensolver receives:

\[
A_s=\frac{A+A^\top}{2}.
\]

The original matrix and the symmetrized matrix are both retained. This operation is permitted only to remove asymmetry already classified as round-off-sized under the caller's declared tolerance. It is not a matrix repair operation and does not project an invalid matrix onto the PSD cone.

## 6. Symmetric Jacobi eigensolver

The implementation uses deterministic largest-off-diagonal Jacobi rotations.

### 6.1 Initialization

- Copy the validated symmetric matrix.
- Initialize eigenvector accumulator \(Q=I_n\).
- Compute the maximum absolute off-diagonal entry.
- Compute the convergence threshold from the matrix scale and tolerances.

### 6.2 Pivot selection

At each rotation, inspect all entries with \(i<j\) and select the first pair attaining the largest absolute off-diagonal magnitude. Deterministic row-major traversal resolves ties.

If the maximum off-diagonal magnitude is at or below the convergence tolerance, the eigensolver has converged.

### 6.3 Rotation

For selected pivot indices p and q, define:

\[
\tau=\frac{a_{qq}-a_{pp}}{2a_{pq}},
\qquad
t=\frac{\operatorname{sign}(\tau)}{|\tau|+\sqrt{1+\tau^2}},
\]

with the implementation's positive sign convention when \(\tau=0\), then

\[
c=(1+t^2)^{-1/2},\qquad s=tc.
\]

The rotation updates the p/q diagonal entries, annihilates the selected off-diagonal pair, updates the remaining symmetric row/column entries, and accumulates the same orthogonal rotation into Q.

After convergence, the diagonal entries approximate the eigenvalues, and columns of Q approximate corresponding eigenvectors.

### 6.4 Convergence and numerical boundary

If the maximum rotation count is reached while the maximum off-diagonal residual remains above tolerance, the candidate receives \`EIGENANALYSIS_NOT_CONVERGED\`. The analyzer returns no PSD or PD conclusion for that candidate.

The implementation does not silently increase the rotation budget, switch to another eigensolver, or treat a non-converged diagonal as a verified spectrum.

## 7. PSD/PD classification

Sort computed eigenvalue/eigenvector pairs by ascending eigenvalue.

For each eigenvalue:
- \(\lambda<-\tau_\lambda\): materially negative under the declared tolerance;
- \(-\tau_\lambda\le\lambda\le\tau_\lambda\): numerically near zero;
- \(\lambda>\tau_\lambda\): materially positive.

Candidate statuses:
- \`INDEFINITE\`: at least one materially negative eigenvalue;
- \`POSITIVE_SEMIDEFINITE_SINGULAR_OR_BOUNDARY\`: no materially negative eigenvalue and at least one near-zero eigenvalue;
- \`POSITIVE_DEFINITE\`: every eigenvalue is materially positive;
- \`NOT_SYMMETRIC\`: symmetry condition failed;
- \`EIGENANALYSIS_NOT_CONVERGED\`: Jacobi convergence condition failed.

The phrase “singular or boundary” is deliberate. A near-zero eigenvalue may arise from a mathematically singular covariance matrix, a parameter value on the boundary of the PSD cone, or finite-precision uncertainty. The report does not pretend to distinguish those causes without additional exact or higher-precision evidence.

The boolean \`psd_feasible\` is true for the two PSD statuses and false for \`INDEFINITE\` or \`NOT_SYMMETRIC\`. For non-converged candidates it is null. The boolean \`positive_definite\` is true only for \`POSITIVE_DEFINITE\`.

## 8. Negative-direction witnesses

For every materially negative eigenvalue, return its eigenvector \(v\), eigenvalue and the quadratic form evaluated against the original input matrix:

\[
q(v)=v^\top A v.
\]

The report includes \`negative_direction_confirmed\`, which is true only if the original-matrix quadratic form is below the negative classification threshold.

The witness is numerical. Its usefulness is tied to the reported eigenvalue, tolerance, eigenanalysis convergence residual and quadratic-form value. It is not an exact rational proof.

Near-zero eigenvectors are not labeled as negative witnesses. They are reflected in the near-zero eigenvalue count and nullity estimate.

## 9. Affine parameterization boundary

The affine input form evaluates a finite set of parameter vectors. It does not prove PSD for every point in a continuous parameter domain.

For an affine map over a box, PSD at every vertex is sufficient for PSD throughout the box because the box is the convex hull of its vertices and the PSD cone is convex. However, the number of vertices grows exponentially with the number of parameters, parameter domains may not be boxes, and a vertex list is only exhaustive if its completeness is established. AL-186.38 therefore does not automatically generate vertices or claim global domain feasibility.

A later domain-feasibility algorithm may:
- accept a formally defined parameter domain;
- prove that the domain is a convex polytope or another supported set;
- enumerate or otherwise certify its extreme points;
- evaluate every required extreme point;
- preserve proof obligations for domain completeness;
- separately validate nonlinear parameter maps and parameter constraints.

## 10. Relationship to AL-186.37

AL-186.37 tests whether the declared linear covariance-parameter map is injective. AL-186.38 tests whether explicitly evaluated covariance matrices are PSD or PD.

These properties are independent:
- an injective covariance map may produce an indefinite matrix for an invalid parameter vector;
- a non-identifiable covariance map may still produce PSD matrices;
- a singular PSD covariance matrix is not automatically an invalid covariance matrix;
- a PD matrix does not prove that its parameters are identifiable.

AL-186.38 does not infer or consume a parameter estimate from AL-186.37. The caller must provide the exact basis matrices and parameter values to be evaluated.

## 11. Explicit non-goals

AL-186.38 does not:
- fit a mixed model;
- estimate covariance parameters;
- optimize likelihood or REML;
- infer parameter constraints from names or model conventions;
- project or repair an indefinite matrix;
- clip negative eigenvalues;
- silently replace a covariance matrix with its nearest PSD approximation;
- establish PSD for every point of a continuous parameter domain;
- prove that an affine candidate list exhausts a domain;
- analyze nonlinear covariance maps globally;
- infer statistical identifiability;
- calculate confidence intervals, standard errors or p-values;
- authorize experiments or statistical analyses.

## 12. Provenance and reproducibility

Archive:
- original candidate matrix or affine basis matrices;
- exact parameter IDs and values;
- original matrix before any round-off symmetrization;
- symmetrized matrix supplied to the eigensolver;
- symmetry, convergence and classification tolerances;
- rotation limit and actual rotation count;
- eigenvalues and eigenvectors;
- maximum off-diagonal residual;
- negative-direction quadratic witnesses;
- analyzer version and complete report.

Canonical JSON recursively sorts associative keys, preserves list order and scalar types, and uses JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES, JSON_PRESERVE_ZERO_FRACTION and JSON_THROW_ON_ERROR. The component returns the complete candidate evaluations but does not itself persist them into the immutable research archive.

## 13. Procedures AL18638.01–AL18638.40

01. Validate JSON serializability. 02. Validate candidate list. 03. Validate candidate record. 04. Validate unique matrix ID. 05. Select direct or affine construction. 06. Validate nonempty matrix. 07. Validate square dimensions. 08. Validate row widths. 09. Validate finite numeric matrix entries. 10. Validate affine basis list. 11. Validate unique affine parameter IDs. 12. Validate every parameter has a basis. 13. Validate every basis dimension. 14. Validate finite basis entries. 15. Validate finite parameter values. 16. Accumulate affine matrix. 17. Reject arithmetic overflow. 18. Calculate maximum asymmetry. 19. Compare asymmetry with declared tolerance. 20. Preserve non-symmetric candidate as NOT_SYMMETRIC. 21. Symmetrize only tolerance-sized asymmetry. 22. Initialize Jacobi eigenvector accumulator. 23. Select deterministic largest off-diagonal pivot. 24. Calculate stable Jacobi rotation parameters. 25. Rotate symmetric matrix. 26. Accumulate eigenvector rotations. 27. Recalculate off-diagonal residual. 28. Enforce maximum rotation count. 29. Return non-convergence without PSD conclusion. 30. Sort eigenpairs deterministically. 31. Calculate scale-aware eigenvalue tolerance. 32. Count materially negative eigenvalues. 33. Count near-zero eigenvalues. 34. Count materially positive eigenvalues. 35. Classify PSD singular/boundary status. 36. Classify PD status. 37. Construct negative eigenvector witnesses. 38. Verify witness quadratic form on original matrix. 39. Preserve all tolerances and numerical residuals. 40. Emit non-authorizing report without matrix repair.

## 14. Invariants INV18638-01–INV18638-40

01. Candidate matrices are explicit caller inputs. 02. Candidate IDs are unique. 03. Every accepted matrix is nonempty. 04. Every accepted matrix is square. 05. Every accepted matrix entry is finite. 06. Affine parameter IDs are explicit. 07. Affine basis IDs are unique per candidate. 08. Every parameter value has a basis. 09. Every basis has a matching parameter value. 10. Affine basis dimensions agree. 11. Affine accumulation is finite. 12. Original matrix values are retained. 13. Symmetry is checked before eigenanalysis. 14. Asymmetry above tolerance is not silently repaired. 15. Only tolerance-sized asymmetry is averaged for the eigensolver. 16. Original and symmetric matrices are both reported. 17. Jacobi pivot selection is deterministic. 18. Jacobi rotations are orthogonal transformations. 19. Eigenvectors are accumulated with the same rotations. 20. Convergence is based on an explicit off-diagonal residual. 21. Rotation budget is enforced. 22. Non-convergence does not produce a PSD claim. 23. Eigenvalue order is deterministic ascending. 24. Eigenvalue tolerance is scale-aware. 25. Negative eigenvalues are distinguished from near-zero values. 26. Near-zero values are not asserted strictly positive. 27. PSD and PD are separate classifications. 28. Singular PSD matrices are not automatically rejected. 29. Negative witnesses include eigenvectors. 30. Negative witnesses include original-matrix quadratic forms. 31. Witnesses are labeled numerical. 32. No exact-rational proof is claimed. 33. Finite evaluations do not imply global domain feasibility. 34. No parameter domain is inferred. 35. No model is fitted. 36. No parameter is estimated. 37. No matrix is repaired or projected. 38. No negative eigenvalue is clipped. 39. No statistical identifiability is inferred. 40. Analysis authorization remains false.

## 15. Test scenarios T18638-01–T18638-40

01. Non-list candidates rejected. 02. Invalid candidate declaration rejected. 03. Empty matrix ID rejected. 04. Duplicate matrix ID rejected. 05. Empty matrix rejected. 06. Non-square matrix rejected. 07. Ragged row rejected. 08. NaN matrix entry rejected. 09. Infinite matrix entry rejected. 10. Non-symmetric matrix above tolerance returns NOT_SYMMETRIC. 11. Tiny asymmetry within tolerance is symmetrized and original retained. 12. One-dimensional positive scalar returns PD. 13. Identity matrix returns PD. 14. Diagonal positive matrix returns PD. 15. Rank-deficient diagonal PSD matrix returns PSD singular/boundary. 16. Zero matrix returns PSD singular/boundary. 17. Matrix with one negative eigenvalue returns INDEFINITE. 18. Matrix with multiple negative eigenvalues returns multiple witnesses. 19. Off-diagonal symmetric PSD matrix is classified correctly. 20. Off-diagonal indefinite matrix is classified correctly. 21. Negative witness quadratic form is checked on original matrix. 22. Duplicate affine parameter ID rejected. 23. Missing affine parameter value rejected. 24. Parameter value without basis rejected. 25. Affine basis dimension mismatch rejected. 26. Non-finite affine basis rejected. 27. Non-finite parameter value rejected. 28. Affine evaluation overflow rejected. 29. Affine random/residual contributions are summed. 30. Negative variance-like parameter is not silently clipped. 31. Absolute tolerance affects classification deterministically. 32. Relative tolerance affects classification deterministically. 33. Low Jacobi rotation budget reports non-convergence. 34. Non-converged matrix receives no PSD boolean. 35. Eigenvalues are sorted ascending. 36. Eigenvectors correspond to returned eigenvalues. 37. Repeated eigenvalues do not cause false negative classification. 38. Candidate results preserve independent matrix IDs. 39. Multiple candidate statuses aggregate deterministically. 40. Matrix repair, model fitting and analysis authorization remain false.

## 16. Complexity and maturity

For an n-by-n dense symmetric matrix, each Jacobi rotation updates O(n) matrix and eigenvector entries, and each pivot search costs O(n²). With r rotations, the current implementation costs O(r n²) and stores O(n²) matrix/eigenvector state. The default rotation budget is O(n²), producing an O(n⁴) worst-case upper bound for this deliberately transparent implementation. More efficient cyclic sweeps, Householder tridiagonalization plus QR, divide-and-conquer eigenanalysis, or vetted numerical libraries may be considered later, but any replacement must preserve tolerances, eigenpair residuals, deterministic provenance and witness semantics.

PHP lint, runtime tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.38 remains L1.

**Conclusion:** AL-186.38 gives IThink an explicit, auditable numerical check of whether supplied covariance matrices are PSD or PD, while preserving near-zero boundary cases, negative-direction witnesses, input matrices and numerical uncertainty. It never silently repairs an invalid covariance matrix.
