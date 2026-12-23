# AL-186.40 — General Polytope Vertex Enumeration and Completeness Certificate

**ID:** AL-186.40  
**Version:** 1.0.0  
**Component:** \`AGI_php/src/PolytopeVertexEnumerationCompletenessCertificate.php\`  
**Parent:** AL-186.39 Covariance Parameter Domain Feasibility Analyzer  
**Validation:** EXP-118, T18640-01–T18640-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`.

## 1. Purpose and exact scope

AL-186.40 accepts a rational polyhedron in H-representation using integer coefficients and integer right-hand sides:

\[
P=\{x\in\mathbb R^n: Ax\le b,\; Cx=d\}.
\]

It produces every vertex as an exact reduced rational coordinate vector and a checkable completeness record. It does not merely enumerate candidate points: it proves boundedness using a supplied positive-normal certificate, then exhaustively enumerates every possible full-rank active constraint set of size n and verifies every resulting candidate against every original constraint.

The current implementation deliberately accepts only safe PHP integers for input coefficients, bounds and positive certificate weights. All Gaussian elimination, rank checks, feasibility checks and vertex deduplication use reduced rational arithmetic with checked integer intermediates. If an intermediate would exceed the safe integer range, the algorithm returns UNKNOWN and does not fall back to floating-point arithmetic.

Supported in this version:
- arbitrary dimension n >= 1 subject to resource limits;
- any finite list of integer linear inequalities;
- any finite list of integer linear equalities, including redundant equalities;
- lower-dimensional, degenerate, singleton and empty feasible sets;
- bounded polyhedra with a valid positive-normal boundedness certificate;
- exact rational vertices;
- exhaustive active-set enumeration with explicit combinatorial limits.

Not supported:
- unbounded polyhedra and extreme-ray enumeration;
- floating-point or symbolic algebra input;
- automatic discovery of the boundedness certificate;
- arbitrary-precision integers beyond the safe native integer range;
- a general LP solver or general-purpose H-to-V package.

## 2. Research basis

The H-representation/V-representation distinction and the vertex-enumeration problem are standard foundations of polyhedral computation. cddlib implements the Double Description method for enumerating vertices and extreme rays from linear inequalities. lrs implements reverse search with rational arithmetic. These are established approaches, but AL-186.40 uses a deliberately smaller exhaustive active-set method with an independently checkable boundedness certificate.

References:
1. cddlib project documentation — Double Description method, H-to-V conversion, vertices and extreme rays: https://github.com/cddlib/cddlib
2. cddlib Reference Manual — mathematical H- and V-representation, including equalities and rays: https://people.inf.ethz.ch/fukudak/cdd_home/cddlibman2021.pdf
3. lrs User's Guide — reverse search, H/V conversion and rational arithmetic: https://cgm.cs.mcgill.ca/~avis/C/lrslib/USERGUIDE72.html
4. Avis and Fukuda, *Reverse search for enumeration*, Discrete Applied Mathematics 65 (1996), DOI 10.1016/0166-218X(95)00026-N: https://doi.org/10.1016/0166-218X(95)00026-N
5. Avis, *A C Implementation of the Reverse Search Vertex Enumeration Algorithm*, describing multiple-precision rational arithmetic: https://www.math.ucdavis.edu/~deloera/MISC/LA-BIBLIO/trunk/Avis/avis.LRS.pdf
6. cddlib Polyhedral FAQ — H/V representations and conditions for conversion: https://cddlib.github.io/polyhedral_faq/

## 3. Mathematical representation

The input uses:
- dimension n;
- inequality rows \(a_i^\top x\le b_i\), i = 1,...,m;
- equality rows \(c_j^\top x=d_j\), j = 1,...,q.

Every coefficient and right-hand side is an integer. The represented coordinates of vertices may be rational.

A vertex is a feasible point at which the normals of the active constraints, together with all equality normals, span \(\mathbb R^n\). Equivalently, there are n linearly independent active rows among the combined equality and inequality row set whose equality system has that point as its unique solution.

This remains valid for lower-dimensional feasible sets. Equality constraints contribute active normals everywhere. Redundant rows are permitted and do not change the feasible set.

## 4. Boundedness certificate

A finite vertex list is not by itself a proof that a polyhedron is bounded. An unbounded polyhedron may have vertices and also have recession directions. AL-186.40 therefore requires an explicit certificate before it claims completeness for a bounded polytope.

The caller supplies one positive integer weight \(\lambda_i>0\) for every inequality row. Let

\[
w^\top=\sum_{i=1}^{m}\lambda_i a_i^\top.
\]

The component checks both conditions:

\[
\operatorname{rank}\begin{bmatrix}C\\A\end{bmatrix}=n
\]

and

\[
\operatorname{rank}\begin{bmatrix}C\\w^\top\end{bmatrix}
=\operatorname{rank}(C).
\]

The second condition means that w lies in the row space of C. Both ranks are computed using exact rational row reduction.

### 4.1 Why this proves boundedness

A recession direction r must satisfy:

\[
Cr=0,\qquad Ar\le0.
\]

Since w is in the row space of C, \(w^\top r=0\). But:

\[
w^\top r=\sum_i\lambda_i(a_i^\top r).
\]

Every term \(a_i^\top r\le0\), and every \(\lambda_i>0\). A sum of non-positive terms can equal zero only when every term is zero. Therefore \(Ar=0\). Combined with \(Cr=0\) and the full-rank condition on [C; A], this implies \(r=0\).

Thus the recession cone contains only the zero direction. For a nonempty polyhedron this establishes boundedness. For an empty polyhedron, it still establishes that the represented feasible set has no nonzero recession direction; the final enumeration distinguishes EMPTY_DOMAIN from a nonempty bounded polytope.

If the caller cannot supply a valid certificate, the component returns UNKNOWN. It does not attempt to infer boundedness from the presence of vertices or from finite enumeration.

## 5. Exact active-set enumeration

After boundedness is certified, the component forms one ordered row list containing all equality rows followed by all inequality rows.

It computes:

\[
N=\binom{m+q}{n}
\]

as a capped integer count. If N exceeds \`maximum_active_sets\`, enumeration does not begin and the result is UNKNOWN.

For every n-element subset S of the combined rows:

1. Construct the square system \(M_Sx=r_S\).
2. Solve it using exact reduced rational Gaussian elimination.
3. If the coefficient matrix is singular, skip the subset.
4. If it has a unique solution, check every equality exactly.
5. Check every inequality exactly.
6. Reject any infeasible solution.
7. Canonicalize every rational coordinate as reduced numerator/positive denominator.
8. Deduplicate identical rational vectors.
9. Enforce \`maximum_vertices\` before accepting an oversized result.

No candidate is accepted based on a floating-point tolerance.

### 5.1 Completeness argument

For every vertex v of a polyhedron, the active constraint normals at v, together with equality normals, span the full ambient space \(\mathbb R^n\). Consequently, there is at least one subset of n linearly independent active rows. The exhaustive enumeration visits that subset. Its unique solution is v, and exact feasibility checks accept it.

Conversely, every accepted candidate satisfies all equalities and inequalities, so every emitted point belongs to P. The result is therefore both sound and complete when:
- the boundedness certificate is valid;
- all active sets were visited;
- all exact arithmetic operations completed;
- no resource limit was exceeded.

This proof does not depend on full dimensionality. It handles lower-dimensional polytopes because equality rows participate in the active set.

## 6. API

\`\`\`php
$engine = new PolytopeVertexEnumerationCompletenessCertificate();

$report = $engine->enumerate(
    $polytope,
    [
        'maximum_active_sets' => 100000,
        'maximum_vertices' => 10000,
    ]
);
\`\`\`

### 6.1 Example

The unit square:

\[
0\le x\le1,\qquad0\le y\le1
\]

can be represented as:

\`\`\`php
$polytope = [
    'dimension' => 2,
    'inequalities' => [
        ['coefficients' => [-1, 0], 'bound' => 0],
        ['coefficients' => [ 1, 0], 'bound' => 1],
        ['coefficients' => [ 0,-1], 'bound' => 0],
        ['coefficients' => [ 0, 1], 'bound' => 1],
    ],
    'equalities' => [],
    'boundedness_certificate' => [
        'positive_weights' => [1, 1, 1, 1],
    ],
];
\`\`\`

The sum of inequality normals is zero, the combined inequality-normal matrix has rank 2, and the empty equality row space contains the zero vector. This is a valid boundedness certificate.

The exact vertices are:
- (0, 0)
- (0, 1)
- (1, 0)
- (1, 1)

### 6.2 Lower-dimensional example

The line segment \(x+y=1\), \(x\ge0\), \(y\ge0\) in \(\mathbb R^2\) is represented with one equality and two inequalities. Positive weights for the two inequality normals sum to a vector in the equality row space, while all normals together span \(\mathbb R^2\). The algorithm enumerates both endpoints exactly.

### 6.3 Input schema

- \`dimension\`: positive integer n.
- \`inequalities\`: ordered list of records with \`coefficients\` (exactly n safe integers) and \`bound\` (safe integer); semantics \(a^\top x\le b\).
- \`equalities\`: ordered list of records with \`coefficients\` (exactly n safe integers) and \`bound\` (safe integer); semantics \(c^\top x=d\).
- \`boundedness_certificate.positive_weights\`: one positive safe integer for each inequality, in the same order as the inequality list.
- \`maximum_active_sets\`: positive integer; default 100000.
- \`maximum_vertices\`: positive integer; default 10000.

## 7. Exact arithmetic and overflow policy

Every input scalar must be a PHP integer other than PHP_INT_MIN. Fractions are represented as:

\[
\frac{p}{q},\qquad q>0,\quad\gcd(|p|,q)=1.
\]

Arithmetic operations normalize fractions after each operation. Integer multiplication and addition are guarded before execution. If any intermediate would overflow the supported signed integer range, the entire computation fails closed with UNKNOWN and \`EXACT_INTEGER_ARITHMETIC_OVERFLOW\`.

The component never silently converts an exact calculation to binary floating point. This is essential: a rounded determinant or feasibility residual could incorrectly change whether an active set is singular or whether a point satisfies a boundary constraint.

The report also contains \`vertices_numeric\`, a convenience conversion for downstream numerical components. This conversion is not part of the exact certificate. The exact rational \`vertices_exact\` remains canonical and must be preserved. Any downstream component using floating-point coordinates must retain this distinction and its own numerical tolerances.

This implementation is not arbitrary-precision arithmetic. A future GMP-backed or decimal big-integer rational engine may extend the supported input range without changing the mathematical certificate contract.

## 8. Status semantics

- \`COMPLETE_VERTEX_SET\`: boundedness certificate accepted; all active sets enumerated; all exact solutions checked; exact vertex set complete.
- \`EMPTY_DOMAIN\`: same proof process completed, but no feasible vertex exists. Given boundedness, the feasible set is empty.
- \`INVALID_INPUT\`: malformed dimensions, rows, integers, weights or options.
- \`UNKNOWN\`: missing/invalid boundedness certificate, active-set or vertex cap exceeded, arithmetic overflow, or another proof-construction failure.

A failed boundedness certificate is UNKNOWN, not proof of unboundedness. The current component does not generate an explicit unbounded ray.

## 9. Certificate contents

A successful report preserves:
- analyzer and schema versions;
- dimension and row counts;
- exact rank of all normals and equality normals;
- positive boundedness weights;
- weighted inequality normal;
- exact row-space and rank certificate checks;
- number of active sets examined;
- whether the active-set enumeration is complete;
- all exact rational vertices;
- numeric convenience projections;
- exact feasibility and deduplication status;
- no mutation and no downstream PSD authorization.

The report is deterministic for identical canonical input and options. Vertex ordering is canonicalized after enumeration. Original inequality/equality row order is preserved for provenance and weight correspondence.

## 10. Relationship to AL-186.39

AL-186.39 supports an explicitly supplied convex hull and axis-aligned box. AL-186.40 adds a route from a general bounded H-polytope to a complete exact V-representation.

Integration must preserve the exact rational vertices. AL-186.39 currently accepts numeric parameter values and delegates matrix evaluation to AL-186.38's floating-point eigensolver. Therefore:
- AL-186.40's exact geometric certificate does not make AL-186.38's eigenvalue classifications exact rational proofs;
- conversion to numeric coordinates must be explicit and recorded;
- PSD/PD conclusions remain tolerance-aware numerical conclusions unless a future exact or interval spectral verifier is introduced;
- no automatic authorization or silent data conversion is permitted.

## 11. Explicit non-goals

AL-186.40 does not:
- enumerate extreme rays of unbounded polyhedra;
- infer boundedness without a supplied certificate;
- solve general linear programs;
- use random sampling to infer completeness;
- use floating-point feasibility or rank decisions;
- repair inconsistent constraints;
- infer missing constraints or parameter bounds;
- claim arbitrary-precision exactness;
- authorize downstream covariance analysis or experiment execution.

## 12. Procedures AL18640.01–AL18640.40

01. Validate JSON serializability. 02. Validate positive dimension. 03. Validate inequality list. 04. Validate equality list. 05. Validate every coefficient vector dimension. 06. Require safe integer inequality coefficients. 07. Require safe integer inequality bounds. 08. Require safe integer equality coefficients. 09. Require safe integer equality bounds. 10. Require one positive weight per inequality. 11. Reject non-positive boundedness weights. 12. Compute combined normal rank exactly. 13. Compute equality normal rank exactly. 14. Compute weighted inequality normal exactly. 15. Verify weighted normal belongs to equality row space. 16. Verify combined normals span ambient space. 17. Return UNKNOWN when boundedness proof fails. 18. Count active sets with a cap. 19. Return UNKNOWN before enumeration when cap exceeded. 20. Enumerate every n-row active subset. 21. Skip singular active systems. 22. Solve nonsingular systems with exact rational elimination. 23. Check all equality rows exactly. 24. Check all inequality rows exactly. 25. Reject infeasible candidates. 26. Normalize every rational coordinate. 27. Deduplicate exact rational vectors. 28. Enforce maximum vertex count. 29. Canonically order emitted vertices. 30. Distinguish empty bounded set. 31. Distinguish complete nonempty vertex set. 32. Preserve exact boundedness certificate. 33. Preserve active-set count. 34. Preserve exact rank evidence. 35. Detect integer multiplication overflow. 36. Detect integer addition overflow. 37. Never fall back to floating-point arithmetic. 38. Preserve exact and numeric vertex representations separately. 39. Keep downstream PSD authorization false. 40. Emit explicit proof status and human-review requirement.

## 13. Invariants INV18640-01–INV18640-40

01. H-representation semantics are fixed. 02. Dimension is positive. 03. All coefficient vectors have exact dimension. 04. Input coefficients are safe integers. 05. Input bounds are safe integers. 06. Equalities are retained. 07. Redundant constraints are allowed. 08. Equality normals participate in rank. 09. Positive weights correspond positionally to all inequalities. 10. Every weight is strictly positive. 11. Weighted normal is calculated exactly. 12. Weighted normal belongs to equality row space. 13. Combined normal rank equals ambient dimension. 14. Boundedness is never inferred from vertices alone. 15. Missing certificate returns UNKNOWN. 16. Active-set count is capped before enumeration. 17. Every n-row subset is visited when within cap. 18. Singular subsets are skipped. 19. Nonsingular systems use exact rational elimination. 20. All equalities are checked exactly. 21. All inequalities are checked exactly. 22. Infeasible candidates are rejected. 23. Rational values are reduced. 24. Denominators are positive. 25. Exact duplicate vertices are emitted once. 26. Vertex limit is enforced. 27. Lower-dimensional sets are supported. 28. Empty bounded sets are distinguished. 29. Complete enumeration requires successful boundedness proof. 30. Arithmetic overflow returns UNKNOWN. 31. No floating fallback occurs. 32. Exact vertices remain available in report. 33. Numeric projection is explicitly secondary. 34. No arbitrary-precision claim is made. 35. No unbounded ray is claimed. 36. No LP solver is claimed. 37. No constraints are inferred. 38. No source input is mutated. 39. No downstream PSD authorization is granted. 40. Human review remains required.

## 14. Test scenarios T18640-01–T18640-40

01. Missing dimension rejected. 02. Zero dimension rejected. 03. Non-list inequalities rejected. 04. Non-list equalities rejected. 05. Coefficient vector of wrong dimension rejected. 06. Floating coefficient rejected. 07. Floating bound rejected. 08. PHP_INT_MIN input rejected. 09. Missing boundedness certificate returns UNKNOWN. 10. Weight count mismatch returns UNKNOWN. 11. Zero boundedness weight rejected. 12. Negative boundedness weight rejected. 13. Valid unit-square boundedness certificate accepted. 14. Weighted normal outside equality row space rejected. 15. Combined normal rank below dimension rejected. 16. Active-set cap exceeded returns UNKNOWN. 17. Vertex cap exceeded returns UNKNOWN. 18. Singular active subset skipped. 19. Unit square returns four exact vertices. 20. Rational intersection returns reduced fractions. 21. Duplicate active bases produce one vertex. 22. Redundant inequality does not duplicate vertices. 23. Redundant equality is retained and handled. 24. Lower-dimensional line segment returns endpoints. 25. Singleton polytope returns one vertex. 26. Empty bounded feasible set returns EMPTY_DOMAIN. 27. Nonempty bounded polytope returns COMPLETE_VERTEX_SET. 28. Candidate violating one inequality is rejected. 29. Candidate violating one equality is rejected. 30. Exact boundary equality is accepted. 31. Negative rational coordinates are normalized. 32. Denominators remain positive. 33. Exact feasibility is independent of floating tolerances. 34. Exact rational duplicate keys are stable. 35. Integer multiplication overflow returns UNKNOWN. 36. Integer addition overflow returns UNKNOWN. 37. No floating fallback is used after overflow. 38. Numeric projection is separate from exact vertex data. 39. Input arrays remain unmodified. 40. Downstream PSD authorization remains false.

## 15. Complexity and maturity

Let M=m+q be the total number of rows and n the ambient dimension. The implementation examines at most \(\binom{M}{n}\) active subsets. Each subset requires exact elimination of an n-by-n system and exact feasibility checks against all M rows. The dominant arithmetic operation count is approximately:

\[
O\!\left(\binom{M}{n}(n^3+Mn)\right),
\]

excluding the growth cost of integer numerators and denominators. Exact rational intermediate values may grow substantially; safe integer guards and explicit enumeration limits are therefore mandatory.

PHP lint, runtime tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.40 remains L1.

**Conclusion:** AL-186.40 introduces a bounded, fail-closed, exact-rational H-to-V path. It can certify a complete vertex set only when a positive-normal boundedness witness is checked and every active set is exhaustively enumerated. It does not mistake a finite list of discovered vertices for proof of completeness.
