# AL-186.21 — Covariance Completion and Consistency Analyzer

**ID:** AL-186.21  
**Version:** 1.0.0  
**Component:** `AGI_php/src/CovarianceCompletionConsistencyAnalyzer.php`  
**Status:** L1 — implementation published; tests not run.  
**Parent:** AL-186.20 Sparse Covariance and Dependency Graph Engine.  
**Validation:** EXP-118, T18621-01–T18621-40.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose and scope

AL-186.21 analyzes mathematical consistency conditions of partially specified covariance matrices represented by AL-186.20 graph records. It identifies contradictions that can be demonstrated from known values, calculates necessary pairwise covariance bounds when both marginal variances are known, and explicitly reports when available information is insufficient.

The component does not silently assign values to unknown or unspecified covariance entries. It does not construct a guessed completion. It does not claim that a partially specified matrix has a positive-semidefinite completion merely because all implemented local checks pass.

The output status vocabulary is deliberately conservative:
- `CONTRADICTION`: at least one necessary PSD condition is violated by explicit known values;
- `INDETERMINATE`: at least one covariance pair is UNKNOWN or UNSPECIFIED and no contradiction was found by implemented checks;
- `NO_CONTRADICTION_FOUND`: every covariance entry is explicitly known and the complete matrix passed the implemented PSD check, or all supplied information is resolved without an observed contradiction.

For an incomplete matrix, the engine returns INDETERMINATE even when no local contradiction is found. The phrase NO_CONTRADICTION_FOUND must not be interpreted as a general completion-existence proof; it is a report of the checks actually performed.

## 2. Mathematical foundation

A covariance matrix (U) must be symmetric and positive semidefinite:

`z^T U z >= 0` for every real vector (z).

For any two variables with known variances (u_{ii}) and (u_{jj}), the corresponding 2×2 principal minor must be PSD. Therefore:

`u_ii >= 0`, `u_jj >= 0`, and `|u_ij| <= sqrt(u_ii * u_jj)`.

The covariance interval

`[-sqrt(u_ii*u_jj), +sqrt(u_ii*u_jj)]`

is a **necessary pairwise bound**, not a sufficient condition for the existence of a globally PSD completion. Bounds for different pairs are coupled by larger principal minors and cannot be selected independently without further analysis.

A fully specified 3×3 principal submatrix must also be PSD. AL-186.21 checks every triple for which all three diagonal variances and all three pairwise covariances are explicitly resolved. A violation is a demonstrated contradiction.

## 3. Epistemic state preservation

The input follows AL-186.20:
- KNOWN_VALUE: finite explicit covariance value;
- KNOWN_ZERO: explicit zero covariance;
- UNKNOWN: explicit unresolved covariance;
- UNSPECIFIED: no edge record.

UNKNOWN and UNSPECIFIED are never converted to zero. A numeric zero supplied as KNOWN_VALUE remains distinguishable from KNOWN_ZERO. Evidence identifiers and source references remain in the upstream graph; this analyzer fingerprints the canonical state/value map and graph identity.

Every diagonal variance must be explicitly resolved as KNOWN_VALUE or KNOWN_ZERO. UNKNOWN diagonal variance is invalid. An absent diagonal remains unspecified and prevents a pairwise bound from being calculated for that variable.

## 4. Input contract

- `graph_id`: non-empty stable string;
- `nodes`: non-empty ordered list with unique `quantity_id`;
- `edges`: undirected edge records with valid endpoints and unique unordered pairs;
- `state`: KNOWN_VALUE, KNOWN_ZERO or UNKNOWN;
- `value`: finite numeric value only for KNOWN_VALUE;
- optional `numeric_tolerance`: finite nonnegative number, default 1e-12.

The component rejects duplicate unordered pairs, unknown endpoints, malformed edge states, non-finite numeric values, numeric payloads attached to UNKNOWN/KNOWN_ZERO and negative diagonal variances.

## 5. Analysis pipeline

1. Validate graph identity, node list, edge list and numeric tolerance.
2. Build stable node-index mapping without sorting identifiers.
3. Validate unique unordered edge pairs and preserve their epistemic states.
4. Extract explicitly known diagonal variances.
5. For each off-diagonal pair whose two diagonal variances are known, calculate the necessary Cauchy–Schwarz interval.
6. Compare known covariance values against their necessary interval using the declared numerical tolerance.
7. Enumerate all node triples and select those with all six required covariance-matrix entries explicitly resolved.
8. Check each selected 3×3 principal submatrix for positive semidefiniteness.
9. If the entire covariance matrix is explicitly resolved and no local contradiction has been found, assemble the dense matrix and run the complete PSD check.
10. Return CONTRADICTION, INDETERMINATE or NO_CONTRADICTION_FOUND.
11. Generate a deterministic SHA-256 fingerprint of graph ID, node order, state/value map, tolerance, engine version and contradiction records.

## 6. Pairwise bound semantics

Each returned bound includes:
- left and right quantity identifiers;
- epistemic state of the pair;
- necessary lower and upper covariance limits;
- bound type `PAIRWISE_CAUCHY_SCHWARZ_NECESSARY_ONLY`;
- known value when available.

If either diagonal variance is unknown or unspecified, the analyzer does not fabricate a numeric bound. It omits that pair from the calculated-bound list; the pair remains represented by its original state and counts.

A known value outside the necessary interval yields `PAIRWISE_COVARIANCE_BOUND_VIOLATION`. This is a true mathematical contradiction under the supplied variance values, subject to the declared floating-point tolerance.

## 7. Fully specified 3×3 principal submatrices

For every triple (i,j,k), the analyzer requires all six entries:
- u_ii, u_jj, u_kk;
- u_ij, u_ik, u_jk.

Only KNOWN_VALUE and KNOWN_ZERO satisfy the requirement. UNKNOWN and UNSPECIFIED do not.

The resulting symmetric 3×3 matrix is checked using a pivoted Schur-complement procedure. A failure is reported as `FULLY_SPECIFIED_3X3_PRINCIPAL_SUBMATRIX_NOT_PSD`, including the three quantity IDs.

This is a bounded local consistency check. It is not a general PSD-completion solver. For an incomplete matrix of dimension greater than three, other fully specified principal submatrices of size four or larger may exist and are not exhaustively enumerated by this version.

## 8. Complete matrix path

When every unordered pair including every diagonal has an explicit numeric state, the analyzer constructs a dense symmetric matrix in declared node order and checks full PSD. If the complete matrix fails, it reports `COMPLETE_COVARIANCE_MATRIX_NOT_PSD`.

The complete path uses floating-point arithmetic and a caller-supplied tolerance. It is not an exact-arithmetic proof. The dense path has O(n²) memory and O(n³) worst-case arithmetic.

## 9. Status interpretation

| Status | Meaning | Does not mean |
|---|---|---|
| CONTRADICTION | A necessary PSD condition is violated | That every possible source record is wrong |
| INDETERMINATE | Unknown/unspecified pairs remain and no checked contradiction was found | That a completion exists or is impossible |
| NO_CONTRADICTION_FOUND | All entries resolved and complete PSD check passed | That the physical measurement model is correct |

The analyzer does not issue a positive completion-existence claim for an incomplete matrix. It never outputs a completed matrix.

## 10. API example

```php
$engine = new CovarianceCompletionConsistencyAnalyzer();

$result = $engine->analyze([
    'graph_id' => 'partial-sensor-covariance-01',
    'nodes' => [
        ['quantity_id' => 'temperature'],
        ['quantity_id' => 'pressure'],
        ['quantity_id' => 'flow'],
    ],
    'edges' => [
        ['left_id' => 'temperature', 'right_id' => 'temperature', 'state' => 'KNOWN_VALUE', 'value' => 4.0],
        ['left_id' => 'pressure', 'right_id' => 'pressure', 'state' => 'KNOWN_VALUE', 'value' => 9.0],
        ['left_id' => 'flow', 'right_id' => 'flow', 'state' => 'KNOWN_VALUE', 'value' => 16.0],
        ['left_id' => 'temperature', 'right_id' => 'pressure', 'state' => 'KNOWN_VALUE', 'value' => 3.0],
        ['left_id' => 'temperature', 'right_id' => 'flow', 'state' => 'UNKNOWN'],
    ],
]);
```

The temperature-pressure pair has the necessary interval [-6, 6], so the known covariance 3.0 does not violate its pairwise bound. The pressure-flow and temperature-flow entries are not fully resolved; the result remains INDETERMINATE. No unknown covariance is filled.

## 11. Procedures AL18621.01–AL18621.40

01. Validate a non-empty graph identifier.
02. Validate a non-empty ordered node list.
03. Reject malformed node records.
04. Reject empty node identifiers.
05. Reject duplicate node identifiers.
06. Preserve declared node order.
07. Validate edge-list shape.
08. Validate both endpoints of every edge.
09. Reject duplicate unordered pairs.
10. Accept only KNOWN_VALUE, KNOWN_ZERO and UNKNOWN states.
11. Require a finite value for KNOWN_VALUE.
12. Reject numeric payload for KNOWN_ZERO.
13. Reject numeric payload for UNKNOWN.
14. Reject UNKNOWN diagonal variance.
15. Reject negative known diagonal variance.
16. Validate finite nonnegative numeric tolerance.
17. Extract only explicitly known diagonal variances.
18. Never infer a missing diagonal variance.
19. Calculate pairwise bounds only when both variances are known.
20. Use Cauchy–Schwarz necessary bounds.
21. Preserve the epistemic state beside each bound.
22. Compare known covariance values against pairwise bounds.
23. Report pairwise bound violations as contradictions.
24. Enumerate node triples in deterministic node order.
25. Select only fully specified 3×3 principal submatrices.
26. Exclude UNKNOWN entries from fully specified triples.
27. Exclude UNSPECIFIED entries from fully specified triples.
28. Check selected 3×3 matrices for PSD.
29. Report failing triple identifiers.
30. Detect whether the complete covariance matrix is explicitly resolved.
31. Run full PSD validation only for a complete matrix.
32. Do not construct a guessed completion.
33. Return INDETERMINATE for incomplete data without detected contradiction.
34. Return CONTRADICTION when any checked necessary condition fails.
35. Return NO_CONTRADICTION_FOUND only after complete resolution and full PSD pass.
36. Preserve input node order in reports.
37. Preserve unknown and unspecified distinctions in counts and state maps.
38. Include numerical tolerance in provenance.
39. Generate a deterministic SHA-256 fingerprint.
40. Explicitly disclaim completion existence proof for incomplete matrices.

## 12. Invariants INV18621-01–INV18621-40

01. Graph ID is non-empty for accepted input.
02. Node IDs are unique.
03. Node order is not silently sorted.
04. Edge endpoints always resolve to known nodes.
05. Every unordered pair is recorded at most once.
06. KNOWN_VALUE has a finite number.
07. KNOWN_ZERO has no numeric payload.
08. UNKNOWN has no numeric payload.
09. Missing edge remains UNSPECIFIED.
10. UNKNOWN is never replaced with zero.
11. UNSPECIFIED is never replaced with zero.
12. Known zero remains distinguishable from numeric zero in KNOWN_VALUE.
13. Diagonal covariance is a variance.
14. Negative variance is rejected.
15. Unknown diagonal variance is rejected.
16. Missing diagonal variance is not inferred.
17. Pairwise bounds require both known variances.
18. Pairwise bounds are necessary, not sufficient, for global completion.
19. Bound endpoints are symmetric around zero.
20. Bound magnitude is sqrt(u_ii*u_jj).
21. A known value outside a necessary bound is a contradiction.
22. Numerical tolerance is finite and nonnegative.
23. Only fully specified triples enter the 3×3 PSD check.
24. UNKNOWN does not satisfy a triple-entry requirement.
25. UNSPECIFIED does not satisfy a triple-entry requirement.
26. Failed 3×3 PSD check is reported with its node IDs.
27. A complete matrix receives a full PSD check.
28. An incomplete matrix receives no full PSD claim.
29. No missing value is estimated.
30. No completion matrix is emitted.
31. INDETERMINATE does not mean impossible.
32. INDETERMINATE does not mean feasible.
33. NO_CONTRADICTION_FOUND is not a physical-model proof.
34. No statistical independence is inferred.
35. No causality is inferred.
36. Node ordering is stable in provenance.
37. Tolerance is included in provenance.
38. State/value distinctions are included in provenance.
39. Fingerprint is not a digital signature.
40. Limitations are included in every successful analysis report.

## 13. Test scenarios T18621-01–T18621-40

01. Missing graph ID is rejected.
02. Empty node list is rejected.
03. Duplicate node ID is rejected.
04. Unknown edge endpoint is rejected.
05. Duplicate unordered pair is rejected.
06. Reversed duplicate pair is rejected.
07. Invalid edge state is rejected.
08. KNOWN_VALUE without value is rejected.
09. KNOWN_VALUE with NaN is rejected.
10. KNOWN_VALUE with infinity is rejected.
11. KNOWN_ZERO with numeric payload is rejected.
12. UNKNOWN with numeric payload is rejected.
13. UNKNOWN diagonal variance is rejected.
14. Negative diagonal variance is rejected.
15. Negative tolerance is rejected.
16. Non-finite tolerance is rejected.
17. Missing diagonal variance produces no pairwise bound.
18. One known variance and one unknown variance produce no pairwise bound.
19. Two known variances produce a symmetric necessary interval.
20. Covariance exactly on the pairwise boundary is accepted within tolerance.
21. Covariance inside the pairwise interval is not flagged.
22. Covariance outside the pairwise interval is a contradiction.
23. Explicit KNOWN_ZERO is evaluated as zero but retains its state.
24. UNKNOWN pair remains unknown.
25. Unspecified pair remains unspecified.
26. Fully specified PSD 3×3 principal submatrix passes.
27. Fully specified non-PSD 3×3 principal submatrix is detected.
28. Incomplete 3×3 triple is not treated as a numeric matrix.
29. Multiple fully specified triples are checked independently.
30. Complete PSD matrix passes full PSD validation.
31. Complete non-PSD matrix is rejected as contradiction.
32. Incomplete graph with no local contradiction returns INDETERMINATE.
33. Incomplete graph with a pairwise violation returns CONTRADICTION.
34. Incomplete graph with a 3×3 violation returns CONTRADICTION.
35. Complete graph does not claim completion construction.
36. No unknown covariance value is synthesized.
37. Node order is preserved in report.
38. Provenance includes numeric tolerance.
39. Repeated deterministic input yields identical fingerprint.
40. Report never equates absence of contradiction with proof of incomplete-matrix completion.

## 14. Complexity

Let n be the number of nodes and e the number of explicit edge records.
- Graph validation and indexing: expected O(n+e).
- Pairwise bound analysis: O(n²) pair scan.
- Fully specified triple enumeration: O(n³) candidate triples.
- Each 3×3 PSD check has constant arithmetic cost.
- Complete dense PSD path: O(n²) memory and O(n³) arithmetic.

This version is a conservative consistency analyzer, not a high-performance general PSD-completion solver. Future work may add graph-chordality analysis, clique-tree conditions, semidefinite feasibility backends and rigorous interval arithmetic. Those extensions must preserve the evidence states and must not silently turn a numerical feasible point into an observed fact.

## 15. Acceptance and maturity

Acceptance requires independently reviewed fixtures for pairwise boundaries, missing diagonal variances, known-zero/unknown/unspecified distinctions, 3×3 PSD and non-PSD principal submatrices, complete PSD and non-PSD matrices, numerical tolerance boundaries, provenance stability and status semantics.

Tests, PHP lint, GitHub Actions and CI are not run as part of this publication. All 40 new scenarios remain NOT_STARTED. AL-186.21 remains L1.

**Conclusion:** AL-186.21 can demonstrate certain covariance contradictions and calculate necessary pairwise bounds without fabricating unknown measurements. It is intentionally conservative about what can and cannot be concluded from partial evidence.
