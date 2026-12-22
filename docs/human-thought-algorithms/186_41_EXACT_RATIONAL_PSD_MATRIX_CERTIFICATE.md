# AL-186.41 — Exact Rational Positive-Semidefinite Matrix Certificate

**ID:** AL-186.41  
**Version:** 1.0.0  
**Component:** \`AGI_php/src/ExactRationalPsdMatrixCertificate.php\`  
**Parent:** AL-186.40 Polytope Vertex Enumeration and Completeness Certificate  
**Validation:** EXP-118, T18641-01–T18641-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`.

## 1. Purpose

AL-186.41 introduces exact rational positive-semidefinite (PSD) and positive-definite (PD) classification for a finite symmetric matrix whose entries are exact rational values.

Unlike AL-186.38, which uses a tolerance-aware floating-point symmetric eigensolver, this component does not use eigenvalues, floating-point tolerances, numerical symmetrization or approximate rank. Symmetry, determinants, signs, and the PD LDLᵀ factorization are computed using reduced rational arithmetic.

The central PSD certificate is the complete set of all principal minors. A real symmetric matrix is PSD if and only if every principal minor is nonnegative. There are \(2^n-1\) nonempty principal minors for an \(n\times n\) matrix. A symmetric matrix is PD if and only if all its leading principal minors are strictly positive. These are different tests; nonnegative leading principal minors alone are not sufficient for PSD.

The implementation deliberately uses exhaustive principal-minor verification for PSD, including singular matrices and matrices with zero leading pivots. It additionally constructs an exact no-pivot LDLᵀ factorization for the PD case. It does not claim that a positive-definite-only LDL routine is sufficient for singular PSD matrices.

## 2. Research basis

1. Harvard, *Semidefinite Optimization and Relaxation*, Chapter 2 §2.1: PSD equivalences, including nonnegative quadratic forms, nonnegative eigenvalues, all principal minors nonnegative, and Gram factorization. https://hankyang.seas.harvard.edu/Semidefinite/sdp
2. Peter J. Hammond, Stanford lecture notes, *Sylvester's Criterion: General Statement*: distinguishes the PD leading-principal-minor criterion from the PSD all-principal-minor criterion. https://web.stanford.edu/~hammond/matrixAlgD20.pdf
3. IIT Madras, *Positive definite matrices*, section on PSD: explains why the leading-minor shortcut fails for semidefinite matrices with zero pivots. https://www.ee.iitm.ac.in/uday/notes/linalg/pd.html
4. Cslib Frontier, *Exact LDLᵀ certificates for rational matrices*: exact witness checking and singular PSD matrices with zero diagonal entries. https://www.cslib.io/cslib-frontier/CslibFrontier/Algorithms/LinearAlgebra/LDLCertificate.html
5. Macaulay2, *PSDdecomposition*: rational matrix PSD decomposition using LDL, including singular diagonal factors. https://macaulay2.com/doc/Macaulay2-1.26.06/share/doc/Macaulay2/SemidefiniteProgramming/html/___P__S__Ddecomposition.html
6. Springer, *Common Factors in Fraction-Free Matrix Decompositions*: exact fraction-free decomposition and determinant arithmetic context. https://link.springer.com/article/10.1007/s11786-020-00495-9

## 3. Mathematical contract

Input matrix \(A\in\mathbb Q^{n\times n}\), \(n\ge1\).

First, exact symmetry is required:

\[
a_{ij}=a_{ji}\quad\text{for all }i,j.
\]

For each nonempty index subset \(S\subseteq\{1,\ldots,n\}\), let \(A[S,S]\) be its principal submatrix. Define:

\[
\Delta_S=\det(A[S,S]).
\]

Then:

\[
A\succeq0\iff \Delta_S\ge0
\quad\text{for every nonempty }S.
\]

There are exactly \(2^n-1\) such subsets. The analyzer enumerates all of them, computes each determinant exactly and retains the complete certificate.

For positive definiteness, Sylvester's criterion states:

\[
A\succ0\iff
\det(A[1\!:\!k,1\!:\!k])>0,\quad k=1,\ldots,n.
\]

Therefore the PD test uses the n leading principal minors. The PSD test still requires every principal minor.

## 4. Input schema

\`\`\`php
$report = (new ExactRationalPsdMatrixCertificate())->certify(
    [
        'matrix' => [
            [2, 1],
            [1, 2],
        ],
    ],
    [
        'maximum_principal_minors' => 65535,
    ]
);
\`\`\`

Matrix entries may be:
- a PHP integer, interpreted as an exact integer rational;
- a record \`['numerator' => int, 'denominator' => int]\`, with nonzero denominator.

Fractions are normalized to a positive denominator and a reduced numerator/denominator pair. PHP floating-point values, numeric strings, booleans, nulls and malformed fraction records are rejected. PHP_INT_MIN is rejected because its absolute value cannot be represented safely in the signed native integer domain.

The matrix must be a nonempty list of n rows, each containing exactly n entries. The matrix must be exactly symmetric. No averaging or repair is performed.

Options:
- \`maximum_principal_minors\`: positive integer; default 65535. If the required count exceeds this limit, the result is UNKNOWN before determinant enumeration.

## 5. Exact algorithm

### 5.1 Parsing and symmetry

1. Validate JSON serializability.
2. Validate matrix list shape and nonzero dimension.
3. Parse every entry into a reduced rational pair.
4. Reject unsupported scalar types and unsafe integer values.
5. Compare mirrored entries by exact rational cross multiplication.
6. If any pair differs, return NOT_SYMMETRIC with exact mismatch coordinates and values.

No tolerance is used. No symmetrization is attempted.

### 5.2 Principal-minor enumeration

The analyzer enumerates every nonempty bitmask from 1 through \(2^n-1\). Each mask identifies a unique principal index subset.

For every subset:
1. Extract the corresponding principal submatrix.
2. Compute its determinant with rational Gaussian elimination and exact row pivoting.
3. If no nonzero pivot exists in the current column, the determinant is exactly zero.
4. Track row-swap parity.
5. Multiply exact pivots to obtain the determinant.
6. Store the exact reduced rational determinant with its original index subset.

No floating-point determinant, eigenvalue or tolerance is used.

### 5.3 PSD certificate

- If every principal minor is nonnegative, return POSITIVE_SEMIDEFINITE or POSITIVE_DEFINITE.
- If any principal minor is negative, return INDEFINITE and retain the first exact negative principal-minor witness.
- A zero principal minor is valid for PSD and does not by itself prove singularity of the entire matrix; the complete certificate determines the classification.
- The full principal-minor list is preserved as the proof object.

The negative-minor witness is an exact algebraic certificate of non-PSD. It is not represented as a negative quadratic-form vector. Producing a canonical rational negative-direction vector is a separate future witness-construction task.

### 5.4 PD certificate and LDLᵀ

When all leading principal minors are strictly positive, the analyzer additionally constructs an exact no-pivot factorization:

\[
A=LDL^\top,
\]

where L is unit lower triangular and every diagonal entry of D is strictly positive.

The factorization is emitted with rational entries. It is a second, structurally different checkable certificate for the PD case.

The current LDL routine is intentionally used only after the leading-minor PD criterion succeeds. It does not attempt to pivot through zero diagonal entries for singular PSD matrices. Singular PSD classification is established by the exhaustive all-principal-minor certificate instead.

## 6. Status semantics

- \`POSITIVE_DEFINITE\`: exact symmetry; every principal minor nonnegative; all leading principal minors strictly positive; exact LDLᵀ factorization emitted.
- \`POSITIVE_SEMIDEFINITE\`: exact symmetry; all principal minors nonnegative; at least one leading principal minor is zero; no PD claim.
- \`INDEFINITE\`: at least one exact negative principal minor exists.
- \`NOT_SYMMETRIC\`: at least one mirrored entry pair differs exactly.
- \`INVALID_INPUT\`: malformed matrix, unsupported scalar or invalid option.
- \`UNKNOWN\`: dimension/bitmask or principal-minor limit exceeded, exact arithmetic overflow, or certificate construction failure.

A negative principal minor proves that the matrix is not PSD. It does not classify the matrix as negative definite or determine its full inertia.

## 7. Exact rational arithmetic

Every rational is represented as:

\[
q=\frac{p}{r},\qquad r>0,\qquad \gcd(|p|,r)=1.
\]

Addition, subtraction, multiplication, division, comparison and determinant elimination use integer operations guarded against signed native integer overflow. An overflow returns UNKNOWN. No floating-point fallback occurs.

This is exact only within the supported native integer intermediate range. It is not arbitrary-precision arithmetic. A future big-integer backend can preserve the rational schema while extending supported magnitude.

## 8. Complexity and resource limits

The analyzer computes \(2^n-1\) principal minors. Each determinant requires up to cubic arithmetic operations in the order of its principal submatrix. The aggregate arithmetic count is bounded by:

\[
O(2^n n^3)
\]

with exact rational numerator/denominator growth potentially dominating actual runtime and memory.

The \`maximum_principal_minors\` limit is checked before enumeration. It defaults to 65535, so the component does not silently begin an unbounded exponential workload. A limit breach returns UNKNOWN, not a partial PSD certificate.

## 9. Relationship to AL-186.38, AL-186.40 and AL-186.39

- AL-186.38: tolerance-aware floating-point spectral analysis of evaluated covariance matrices.
- AL-186.40: exact rational enumeration and completeness certification for bounded polytope vertices.
- AL-186.39: global covariance-domain reasoning from a complete convex-hull generator set.
- AL-186.41: exact rational PSD/PD certification for one finite rational symmetric matrix.

AL-186.41 is an independent exact verifier. It does not silently replace AL-186.38 and does not claim that floating-point AL-186.38 outputs become exact.

A future integration can evaluate rational affine covariance maps at exact AL-186.40 vertices, convert each matrix to exact rational form, and pass it to AL-186.41. If all vertex matrices are exactly PSD, convexity of the PSD cone establishes PSD throughout their convex hull for an affine matrix map. This conclusion requires exact rational parameter vertices, exact rational basis matrices and complete vertex coverage. If any upstream value is floating-point, this exact proof route is not available.

## 10. Explicit non-goals

AL-186.41 does not:
- accept floating-point approximations or tolerance-based symmetry;
- infer missing matrix entries;
- repair, project or symmetrize matrices;
- fit a statistical model;
- estimate covariance parameters or variance components;
- compute eigenvalues or eigenvectors;
- produce a negative quadratic-form direction vector;
- prove PSD over a continuous domain by sampling;
- replace AL-186.38's numerical eigensolver;
- use arbitrary-precision integers;
- authorize downstream analysis or experiments.

## 11. Procedures AL18641.01–AL18641.40

01. Validate JSON serializability. 02. Require a nonempty matrix list. 03. Require square row shape. 04. Parse integer entries exactly. 05. Parse rational records exactly. 06. Reject zero denominators. 07. Normalize denominator signs. 08. Reduce rational fractions. 09. Reject floating-point entries. 10. Reject PHP_INT_MIN. 11. Check exact symmetry. 12. Return mismatch coordinates for nonsymmetric input. 13. Enforce principal-minor cap before enumeration. 14. Enumerate all nonempty index subsets. 15. Extract each principal submatrix. 16. Compute exact determinant. 17. Handle exact zero pivots. 18. Track row-swap sign. 19. Preserve every exact principal minor. 20. Detect a negative principal minor. 21. Return an exact non-PSD witness. 22. Check all principal minors for PSD. 23. Check all leading principal minors for PD. 24. Distinguish PSD from PD. 25. Construct exact LDLᵀ for PD. 26. Verify positive LDL diagonal construction. 27. Preserve rational L and D. 28. Return UNKNOWN on multiplication overflow. 29. Return UNKNOWN on addition overflow. 30. Return UNKNOWN on division overflow. 31. Never use floating-point determinant. 32. Never use eigenvalue tolerance. 33. Never repair input matrix. 34. Preserve input matrix semantics. 35. Keep AL-186.38 as separate numerical analyzer. 36. Preserve exact and numeric workflows as distinct. 37. Retain all principal-minor proof records. 38. Enforce resource cap before expensive work. 39. Keep analysis authorization false. 40. Require human review.

## 12. Invariants INV18641-01–INV18641-40

01. Matrix dimension is positive. 02. Matrix is square. 03. Entries are exact rationals. 04. Denominators are nonzero. 05. Denominators are positive after normalization. 06. Fractions are reduced. 07. Unsupported scalar types are rejected. 08. PHP_INT_MIN is rejected. 09. Symmetry is exact. 10. No symmetrization occurs. 11. Principal subsets are unique. 12. Every nonempty subset is enumerated when within cap. 13. Principal-minor count is \(2^n-1\). 14. Determinants are exact. 15. Zero pivots are handled without division. 16. Row swaps update determinant sign. 17. Every determinant is retained. 18. Negative principal minor rejects PSD. 19. All nonnegative principal minors establish PSD. 20. Leading minors alone do not establish PSD. 21. All positive leading minors establish PD. 22. PD implies PSD in the report. 23. Singular PSD is not mislabeled PD. 24. LDL is emitted only for PD. 25. LDL diagonal is strictly positive. 26. LDL factorization is exact. 27. Overflow returns UNKNOWN. 28. No floating fallback occurs. 29. Resource cap returns UNKNOWN. 30. Partial enumeration is never called complete. 31. No matrix repair occurs. 32. No parameter estimation occurs. 33. No model fitting occurs. 34. No eigenvalue claim is emitted. 35. No numerical tolerance affects status. 36. Negative minor is not mislabeled negative definite. 37. Input is not mutated. 38. AL-186.38 remains independent. 39. Analysis authorization remains false. 40. Human review remains required.

## 13. Test scenarios T18641-01–T18641-40

01. Missing matrix rejected. 02. Empty matrix rejected. 03. Nonsquare matrix rejected. 04. Integer matrix accepted. 05. Rational matrix accepted. 06. Zero denominator rejected. 07. Negative denominator normalized. 08. Common factors reduced. 09. Float entry rejected. 10. PHP_INT_MIN rejected. 11. Exact asymmetric pair returns NOT_SYMMETRIC. 12. Symmetric integer matrix accepted. 13. Principal-minor limit exceeded returns UNKNOWN. 14. One-dimensional positive matrix is PD. 15. One-dimensional zero matrix is PSD singular. 16. One-dimensional negative matrix is INDEFINITE. 17. Two-dimensional PD matrix yields exact LDL. 18. Two-dimensional rank-one PSD matrix accepted. 19. Zero matrix accepted as PSD. 20. Diagonal matrix with zero and positive entries accepted as PSD. 21. Diagonal matrix with a negative entry rejected. 22. Matrix with zero first leading pivot and negative second diagonal rejected. 23. Matrix with nonnegative leading minors but negative non-leading principal minor rejected. 24. All principal minors are retained. 25. Every nonempty subset is enumerated. 26. Exact rational determinant is reduced. 27. Row pivoting preserves determinant sign. 28. Singular principal submatrix determinant is zero. 29. PD leading principal minor certificate is complete. 30. PSD singular matrix receives no PD claim. 31. LDL diagonal entries are strictly positive for PD. 32. LDL reconstruction identity is represented. 33. Negative principal minor is retained as witness. 34. Nonsymmetric input is not repaired. 35. Arithmetic multiplication overflow returns UNKNOWN. 36. Arithmetic addition overflow returns UNKNOWN. 37. Arithmetic division overflow returns UNKNOWN. 38. No floating-point fallback occurs. 39. Analysis authorization remains false. 40. Human review remains required.

## 14. Maturity and conclusion

Static source/documentation audit is performed after the implementation commit. PHP lint, runtime tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.41 remains L1.

**Conclusion:** AL-186.41 gives IThink an exact rational PSD/PD certificate for finite symmetric matrices. PSD is established by all principal minors, not by an invalid leading-minor shortcut. PD receives an additional exact LDLᵀ factorization. Singular PSD matrices are handled explicitly without dividing by zero pivots.
