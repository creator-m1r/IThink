# AL-186.42 — Exact Rational Negative Quadratic Form Witness Generator

**ID:** AL-186.42  
**Version:** 1.0.0  
**Components:**
- \`AGI_php/src/ExactRationalNegativeQuadraticWitnessGenerator.php\`
- \`AGI_php/src/ExactRationalQuadraticWitnessVerifier.php\`

**Parent:** AL-186.41 Exact Rational PSD Matrix Certificate  
**Validation:** EXP-118, T18642-01–T18642-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`.

## 1. Purpose

AL-186.41 detects non-PSD symmetric rational matrices through a negative principal minor. AL-186.42 advances from a determinant witness to an explicit vector \(x\in\mathbb Q^n\) satisfying:

\[
x\ne0,\qquad x^\top A x<0.
\]

The vector is expressed in the original input coordinate system. The generator retains a congruence-reduction trace, maps the local witness back to original coordinates, and evaluates the quadratic form directly against the original matrix before emitting it.

A separate verifier reparses the original matrix and candidate vector and independently recomputes \(x^\top A x\). It does not trust the generator's reduction trace, reported quadratic value, status or other metadata.

## 2. Research basis

1. Golub and Van Loan, *Matrix Computations*, chapter on symmetric indefinite systems. Symmetric pivoting and congruence transformations are needed for symmetric indefinite factorization; a naive scalar LDLᵀ factorization can fail when pivots vanish. https://www.ee.iitb.ac.in/~belur/uplod/golub-van-loan-matrix-computations-2012-edition-4th.pdf
2. Higham, *Accuracy and Stability of Numerical Algorithms*, symmetric indefinite factorization discussion. Block LDLᵀ uses symmetric permutations and 1×1/2×2 diagonal blocks; inertia is preserved under congruence. https://epubs.siam.org/doi/book/10.1137/1.9780898718027
3. University of Maryland, *Cholesky Decomposition* lecture notes: quadratic forms \(x^\top A x\), and the relationship between signs of a symmetric quadratic form and definiteness. https://www.math.umd.edu/~petersd/401/cholesk.pdf
4. Mathematics LibreTexts, *An Application to Quadratic Forms*: congruence and Sylvester's law of inertia. https://math.libretexts.org/Bookshelves/Linear_Algebra/Linear_Algebra_with_Applications_%28Nicholson%29/08%3A_Orthogonality/8.09%3A_An_Application_to_Quadratic_Forms
5. ETH Zürich research collection, *FPTAS for Indefinite Quadratic Forms*, discussion of rational congruence diagonalization and representation of a quadratic form as a sum of signed squares. https://www.research-collection.ethz.ch/server/api/core/bitstreams/487c9923-03cc-45c6-ba00-19ab687d6f13/content

## 3. Mathematical contract

Input \(A\in\mathbb Q^{n\times n}\), nonempty, exactly symmetric.

Output, when found:

\[
x\in\mathbb Q^n,\quad x\ne0,\quad q=x^\top A x<0.
\]

The witness is a finite rational object. Any independent implementation can verify it using only rational arithmetic and the original matrix.

This is a one-sided certificate:
- a verified witness proves \(A\) is not positive semidefinite;
- failure to find a witness is not, by itself, a proof that \(A\) is PSD;
- no negative witness does not imply positive definiteness or establish the full inertia.

## 4. Input and output

Generator API:

\`\`\`php
$report = (new ExactRationalNegativeQuadraticWitnessGenerator())->generate([
    'matrix' => [
        [0, 1],
        [1, 0],
    ],
]);
\`\`\`

Entries are PHP integers or exact rational records:
\`['numerator' => int, 'denominator' => int]\`.

Floating-point values, numeric strings and booleans are rejected. Denominators must be nonzero. Fractions are normalized to positive denominators and reduced form. PHP_INT_MIN is rejected to avoid unsafe absolute-value and negation operations.

A successful result includes:
- \`status = NEGATIVE_QUADRATIC_WITNESS_FOUND\`;
- \`witness.coordinates\`, in original matrix coordinates;
- \`witness.quadratic_form_value\`, exact reduced rational;
- \`witness_kind\`;
- \`reduction_trace\`;
- a statement that the value was recomputed against the original matrix.

Verifier API:

\`\`\`php
$verification = (new ExactRationalQuadraticWitnessVerifier())->verify(
    $originalInput,
    $generatorReport
);
\`\`\`

The verifier reads only the original matrix and \`witness.coordinates\`. It intentionally ignores the generator's reported scalar and reduction trace.

## 5. Congruence-reduction algorithm

The generator maintains a current symmetric matrix \(M\) and a rational transformation matrix \(T\) satisfying:

\[
M=T^\top A T.
\]

Initially \(M=A\) and \(T=I\). A vector \(z\) in current coordinates maps to original coordinates as \(x=Tz\). Therefore:

\[
z^\top Mz=(Tz)^\top A(Tz)=x^\top Ax.
\]

The reduction repeats one of the following steps.

### 5.1 Negative diagonal

If some current diagonal element \(M_{ii}<0\), choose \(z=e_i\). Then:

\[
z^\top Mz=M_{ii}<0.
\]

Map \(x=Te_i\). This is an exact rational negative witness in original coordinates.

### 5.2 Zero diagonal with nonzero off-diagonal

Suppose no diagonal element is negative, but \(M_{ii}=0\) and \(M_{ij}=b\ne0\). Since negative diagonal entries were already excluded, \(c=M_{jj}\ge0\).

Choose:

\[
t=-\frac{b}{c+1},\qquad z=e_i+t e_j.
\]

Then:

\[
z^\top Mz=2bt+ct^2
=-\frac{b^2(c+2)}{(c+1)^2}<0.
\]

All operations are rational. This handles the important case where a zero scalar pivot cannot be used for division but the matrix is nevertheless indefinite. The vector is mapped back by \(x=Tz\).

### 5.3 Positive diagonal pivot and Schur complement

If neither preceding case applies, choose a positive diagonal pivot \(a=M_{kk}>0\). Apply a simultaneous row/column permutation so the pivot is first:

\[
P^\top M P=
\begin{bmatrix}
a & b^\top\\
b & C
\end{bmatrix}.
\]

The Schur complement is:

\[
S=C-\frac{bb^\top}{a}.
\]

For any \(y\), choose:

\[
z=
\begin{bmatrix}
-\frac{b^\top y}{a}\\
y
\end{bmatrix}.
\]

Then the exact identity holds:

\[
z^\top(P^\top M P)z=y^\top S y.
\]

The transformation is folded into \(T\), so every later witness remains mappable to the original input coordinates. The trace records the pivot value, permutation order and remaining dimension.

### 5.4 Termination

Each positive pivot reduces the current dimension by one. If the reduced matrix becomes zero, no negative witness exists along this reduction path. The generator returns \`NO_NEGATIVE_WITNESS_FOUND\`, not a PSD proof.

For an indefinite symmetric matrix, the reduction must expose either a negative diagonal or a zero-diagonal/nonzero-off-diagonal pair before the reduced form becomes zero. This follows from the congruence identity and the fact that a zero matrix has no negative quadratic direction.

## 6. Independent verification

The verifier performs these steps independently:

1. Validate the original matrix shape.
2. Parse every matrix entry as an exact rational.
3. Check exact symmetry.
4. Parse the witness coordinates.
5. Check vector dimension.
6. Reject the zero vector.
7. Compute all terms \(x_i a_{ij}x_j\) directly.
8. Sum them using its own rational arithmetic implementation.
9. Return VERIFIED only if the exact reduced numerator is strictly negative.

It does not:
- invoke the generator;
- consume or validate the generator's pivot trace;
- trust the generator's claimed quadratic value;
- use floating-point arithmetic;
- infer PSD from a rejected or absent witness.

A verifier overflow returns UNKNOWN, never VERIFIED.

## 7. Exact arithmetic and overflow

Both components use reduced rational pairs with positive denominators. Native integer multiplication and addition are guarded. If an intermediate operation cannot be represented safely, the generator or verifier returns UNKNOWN. No floating-point fallback is permitted.

The two components contain separate arithmetic implementations. This reduces the risk that the verifier merely repeats the generator's internal result path, although shared mathematical assumptions and the PHP runtime remain common dependencies.

## 8. Complexity and limits

Each positive Schur-complement step reduces the matrix dimension by one. Matrix and transformation updates require cubic total arithmetic work in the dense case, with rational numerator/denominator growth potentially dominating runtime and storage.

No arbitrary-precision integer backend is included. This version does not claim polynomial bit complexity independent of rational growth. The current native integer guards are a correctness boundary, not a performance optimization.

## 9. Relationship to AL-186.38–AL-186.41

- AL-186.38: tolerance-aware floating-point eigenanalysis.
- AL-186.39: parameter-domain feasibility over declared convex generator sets.
- AL-186.40: exact rational polytope vertex enumeration and completeness certificate.
- AL-186.41: exact rational PSD/PD classification using principal minors.
- AL-186.42: explicit exact rational negative quadratic-form witness and independent verification.

When AL-186.41 returns INDEFINITE, AL-186.42 can construct a more directly interpretable witness. The two components are independent: AL-186.42 accepts a symmetric rational matrix directly and does not rely on the AL-186.41 status as input.

## 10. Explicit non-goals

AL-186.42 does not:
- prove PSD when no negative witness is found;
- prove positive definiteness or negative definiteness;
- compute the complete inertia or eigenvalues;
- repair or symmetrize a matrix;
- accept floating-point input;
- use approximate arithmetic or tolerances;
- use arbitrary-precision integers;
- authorize statistical analysis or experiments;
- infer scientific validity from an algebraic certificate.

## 11. Procedures AL18642.01–AL18642.40

01. Require a nonempty matrix. 02. Validate square shape. 03. Parse integer entries. 04. Parse rational entries. 05. Reject zero denominators. 06. Normalize denominator signs. 07. Reduce fractions. 08. Reject floating-point values. 09. Reject unsafe minimum integers. 10. Check exact symmetry. 11. Initialize \(M=A\). 12. Initialize \(T=I\). 13. Preserve \(M=T^\top AT\). 14. Search for negative diagonal pivots. 15. Construct unit-coordinate negative witnesses. 16. Search for zero-diagonal/nonzero-off-diagonal pairs. 17. Construct exact rational pair witnesses. 18. Verify the pair formula algebraically. 19. Search for positive diagonal pivots. 20. Apply simultaneous row/column permutation. 21. Compute exact Schur complement. 22. Update the coordinate transformation. 23. Preserve the congruence invariant. 24. Reduce active dimension. 25. Retain every pivot trace entry. 26. Map terminal witness to original coordinates. 27. Evaluate against original matrix. 28. Require strictly negative exact value. 29. Return UNKNOWN on arithmetic overflow. 30. Never use floating fallback. 31. Provide independent verifier. 32. Reparse original matrix in verifier. 33. Reparse candidate coordinates. 34. Reject zero vector. 35. Recompute quadratic form directly. 36. Ignore claimed generator scalar. 37. Ignore generator reduction trace. 38. Verify strict negativity. 39. Keep analysis authorization false. 40. Require human review.

## 12. Invariants INV18642-01–INV18642-40

01. Input matrix dimension is positive. 02. Matrix is square. 03. Entries are exact rationals. 04. Denominators are nonzero. 05. Fractions are reduced. 06. Denominators are positive. 07. Matrix symmetry is exact. 08. Input is not mutated. 09. Initial \(M=A\). 10. Initial \(T=I\). 11. Congruence invariant is preserved. 12. Every pivot is strictly positive before division. 13. Negative diagonal witness is exact. 14. Zero diagonal pair has nonzero off-diagonal. 15. Pair denominator \(c+1\) is positive. 16. Pair witness is nonzero. 17. Pair quadratic value is strictly negative. 18. Schur complement is exact. 19. Permutation is simultaneous. 20. Transformation columns follow permutation. 21. Schur coordinate map is exact. 22. Active dimension decreases. 23. Trace records pivot operations. 24. Original coordinate vector is emitted. 25. Quadratic value is recomputed against original A. 26. Numerator is strictly negative. 27. No floating-point operation participates. 28. Overflow fails closed. 29. No witness is not treated as PSD proof. 30. No full inertia is claimed. 31. Verifier is a separate class. 32. Verifier reparses original matrix. 33. Verifier ignores generator trace. 34. Verifier ignores reported quadratic value. 35. Verifier rejects zero vector. 36. Verifier checks exact symmetry. 37. Verifier computes exact \(x^\top Ax\). 38. VERIFIED requires strict negativity. 39. Analysis authorization remains false. 40. Human review remains required.

## 13. Test scenarios T18642-01–T18642-40

01. Missing matrix rejected. 02. Empty matrix rejected. 03. Nonsquare matrix rejected. 04. Integer symmetric matrix accepted. 05. Rational symmetric matrix accepted. 06. Zero denominator rejected. 07. Negative denominator normalized. 08. Common factors reduced. 09. Float input rejected. 10. PHP_INT_MIN rejected. 11. Asymmetric input rejected. 12. Negative one-dimensional matrix yields witness. 13. Positive one-dimensional matrix yields no witness. 14. Zero one-dimensional matrix yields no witness. 15. Matrix \([[0,1],[1,0]]\) uses zero-diagonal pair witness. 16. Pair witness exact value is negative. 17. Matrix with negative diagonal uses unit direction. 18. Positive pivot followed by negative Schur pivot yields witness. 19. Symmetric permutation is recorded. 20. Transformation maps witness to original coordinates. 21. Rational witness coordinates are reduced. 22. Original quadratic value is recomputed. 23. Positive definite matrix yields no negative witness. 24. Singular PSD matrix yields no negative witness. 25. Indefinite matrix with positive diagonal yields witness after Schur reduction. 26. Zero pivot with nonzero off-diagonal does not divide by zero. 27. Zero matrix terminal state is not labeled PSD. 28. Verifier accepts valid negative witness. 29. Verifier rejects zero vector. 30. Verifier rejects nonnegative quadratic value. 31. Verifier rejects wrong vector dimension. 32. Verifier rejects nonsymmetric matrix. 33. Verifier ignores forged reported scalar. 34. Verifier ignores forged reduction trace. 35. Generator overflow returns UNKNOWN. 36. Verifier overflow returns UNKNOWN. 37. No floating fallback occurs. 38. Generator and verifier arithmetic implementations are separate. 39. Analysis authorization remains false. 40. Human review remains required.

## 14. Maturity and conclusion

Static source/documentation audit is performed after implementation. PHP lint, runtime tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.42 remains L1.

**Conclusion:** AL-186.42 makes indefiniteness explainable by construction. IThink can provide a concrete rational vector, an exact negative quadratic-form value, a trace of congruence reductions, and a separate verifier that recomputes the result from the original matrix.
