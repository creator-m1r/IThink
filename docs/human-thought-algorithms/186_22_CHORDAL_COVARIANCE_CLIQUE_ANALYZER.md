# AL-186.22 — Chordal Covariance Clique Analyzer

**ID:** AL-186.22  
**Version:** 1.0.0  
**Component:** \`AGI_php/src/ChordalCovarianceCliqueAnalyzer.php\`  
**Parent:** AL-186.21 Covariance Completion and Consistency Analyzer  
**Validation:** EXP-118, T18622-01–T18622-40  
**Maturity:** L1 — tests and PHP lint not run.  
**Invariant:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`.

## 1. Purpose

AL-186.22 analyzes the graph of explicitly specified covariance entries. It determines whether the specified-pattern graph is chordal, derives a perfect elimination order when one exists, enumerates maximal cliques, constructs a maximum-weight clique forest, checks the running-intersection property, and checks positive semidefiniteness of fully specified maximal-clique principal matrices.

The central result is a carefully scoped PSD-completion theorem:

For a chordal specified pattern, when every diagonal variance is known, a partial symmetric matrix has a positive-semidefinite completion if and only if every fully specified principal submatrix indexed by a maximal clique is positive semidefinite.

This theorem applies to the mathematical partial-matrix pattern. It does not assert that unknown entries have been measured, and it does not construct or expose a completed covariance matrix.

## 2. Epistemic model and specified pattern

The input uses AL-186.20 edge states:
- KNOWN_VALUE: an explicitly known finite covariance;
- KNOWN_ZERO: an explicitly asserted zero covariance;
- UNKNOWN: an explicit record that the covariance is unresolved;
- UNSPECIFIED: no edge record.

The specified-pattern graph includes an undirected edge only for off-diagonal KNOWN_VALUE and KNOWN_ZERO records. UNKNOWN and UNSPECIFIED pairs are not edges. A known zero is still a specified matrix entry and therefore still contributes an edge to the specified pattern.

Diagonal entries are variances, not graph edges. Every diagonal variance must be explicitly resolved as KNOWN_VALUE or KNOWN_ZERO before the chordal PSD-completion theorem can be applied.

No edge absence means zero. No UNKNOWN value is replaced with zero.

## 3. Mathematical definitions

A graph is chordal if every cycle of length at least four has a chord. Equivalently, it admits a perfect elimination ordering (PEO): for each vertex, its later neighbors in the ordering form a clique.

Maximum Cardinality Search (MCS) produces a candidate ordering. The reverse of the MCS selection order is checked as a PEO. Failure to satisfy the PEO condition proves that the graph is nonchordal.

A clique is a set of pairwise adjacent vertices. A maximal clique is a clique not strictly contained in another clique. AL-186.22 enumerates maximal cliques using the Bron–Kerbosch algorithm with pivoting and deterministic input-order tie handling.

A clique tree (or clique forest for disconnected graphs) must satisfy the running-intersection property: for every vertex, the maximal cliques containing that vertex induce a connected subtree of the clique forest.

The implementation builds a maximum-weight spanning forest of the clique-intersection graph, with edge weight equal to the cardinality of the intersection. It then verifies the running-intersection property explicitly rather than assuming it.

## 4. PSD-completion theorem and exact scope

For a chordal graph describing the specified entries of a partial symmetric matrix, PSD completion exists if and only if each fully specified principal submatrix indexed by a maximal clique is PSD, provided all diagonal entries are specified.

AL-186.22 may return \`PSD_COMPLETION_EXISTS_BY_CHORDAL_THEOREM\` only if all of the following hold:
1. the specified-pattern graph is chordal;
2. all diagonal variances are explicitly known;
3. every maximal clique matrix is fully specified;
4. every maximal clique matrix passes the numerical PSD check;
5. the constructed clique forest passes the running-intersection check;
6. no contradiction has been detected.

The result proves mathematical existence under the partial-matrix model and numerical tolerance used. It does not construct the completion and does not claim that any unknown covariance has a particular value.

For nonchordal patterns, PSD of all maximal cliques is not sufficient in general. The component returns \`NONCHORDAL_INDETERMINATE\` when no contradiction is detected. A future general solver may analyze nonchordal patterns, but this component does not pretend to do so.

## 5. Input contract

Required:
- \`graph_id\`: non-empty stable string;
- \`nodes\`: non-empty ordered list of unique \`quantity_id\` records;
- \`edges\`: list of undirected pair records;
- each edge has valid \`left_id\`, \`right_id\` and state;
- KNOWN_VALUE has finite numeric \`value\`;
- KNOWN_ZERO and UNKNOWN have no numeric value.

Optional:
- \`numeric_tolerance\`: finite nonnegative number, default 1e-12;
- \`max_nodes\`: positive integer, default 48;
- \`max_clique_search_steps\`: positive integer, default 100000.

Duplicate unordered pairs, unknown endpoints, invalid states, non-finite values, UNKNOWN diagonal entries and negative diagonal variances are rejected.

## 6. Processing stages

1. Validate graph identity, ordered nodes, edge records and resource limits.
2. Build an ID-to-index mapping without reordering input nodes.
3. Preserve known edge states and values.
4. Build the specified-pattern adjacency structure from KNOWN_VALUE and KNOWN_ZERO off-diagonal pairs only.
5. Run Maximum Cardinality Search.
6. Reverse the selection order and verify the perfect-elimination condition.
7. Enumerate maximal cliques using pivoted Bron–Kerbosch search.
8. Stop with LIMIT_EXCEEDED if the configured search budget is exceeded.
9. Build a maximum-weight spanning forest of the clique-intersection graph.
10. Verify the running-intersection property for every graph vertex.
11. Assemble each maximal-clique principal matrix only when all its diagonal and pairwise entries are known.
12. Run the numerical PSD check for every fully specified maximal clique.
13. Detect explicit non-PSD clique contradictions.
14. Apply the chordal PSD-completion theorem only when all preconditions hold.
15. Generate a SHA-256 provenance fingerprint from graph identity, node order, known pattern, variances, tolerance, clique list, status and engine version.

## 7. Maximal-clique matrix checks

For each maximal clique C, the component requires:
- a known diagonal variance for every vertex in C;
- a known covariance for every distinct pair of vertices in C.

Because every pair of distinct vertices in a clique is adjacent in the specified-pattern graph, an edge record exists for each pair. The record must be KNOWN_VALUE or KNOWN_ZERO. UNKNOWN pairs cannot be clique edges and therefore cannot be included in a maximal clique.

A fully specified clique matrix that fails PSD is a direct contradiction. A clique with a missing diagonal variance is not checked and blocks a completion-existence proof.

The PSD procedure uses pivoted Schur-complement elimination in floating-point arithmetic. The tolerance is explicit and included in provenance. This is a numerical test, not exact symbolic arithmetic or a formal interval-arithmetic certificate.

## 8. Clique forest and running intersection

The clique-intersection graph has one vertex per maximal clique. Two clique vertices are connected when their intersection is nonempty. The weight is the number of shared original graph vertices.

Kruskal's maximum spanning forest algorithm selects intersection edges in descending weight order with deterministic tie handling. The implementation then checks each original graph vertex: all maximal cliques containing that vertex must be connected using only selected forest edges between such cliques.

Disconnected original graphs produce a clique forest, not an artificially connected tree. Empty intersections are never used to connect unrelated graph components.

## 9. Status semantics

| Status | Meaning |
|---|---|
| CONTRADICTION | A fully specified maximal-clique principal matrix failed PSD |
| PSD_COMPLETION_EXISTS_BY_CHORDAL_THEOREM | All theorem preconditions passed |
| INDETERMINATE | Chordal pattern, but required clique/diagonal evidence is incomplete |
| NONCHORDAL_INDETERMINATE | Pattern is nonchordal; local clique checks do not prove global completion |
| LIMIT_EXCEEDED | Configured node or clique-search budget exceeded |
| INVALID | Input contract violation |

A nonchordal graph may still be PSD-completable. NONCHORDAL_INDETERMINATE does not mean impossible.

## 10. API example

\`\`\`php
$engine = new ChordalCovarianceCliqueAnalyzer();

$result = $engine->analyze([
    'graph_id' => 'line-sensor-covariance',
    'nodes' => [
        ['quantity_id' => 'a'],
        ['quantity_id' => 'b'],
        ['quantity_id' => 'c'],
    ],
    'edges' => [
        ['left_id' => 'a', 'right_id' => 'a', 'state' => 'KNOWN_VALUE', 'value' => 1.0],
        ['left_id' => 'b', 'right_id' => 'b', 'state' => 'KNOWN_VALUE', 'value' => 1.0],
        ['left_id' => 'c', 'right_id' => 'c', 'state' => 'KNOWN_VALUE', 'value' => 1.0],
        ['left_id' => 'a', 'right_id' => 'b', 'state' => 'KNOWN_VALUE', 'value' => 0.2],
        ['left_id' => 'b', 'right_id' => 'c', 'state' => 'KNOWN_VALUE', 'value' => 0.3],
    ],
]);

// The specified pattern is a chordal path with maximal cliques {a,b} and {b,c}.
// If both 2x2 clique matrices pass PSD, the chordal theorem establishes
// existence of a PSD completion. The a-c covariance remains unmeasured.
\`\`\`

The analyzer does not output the value of covariance(a,c).

## 11. Procedures AL18622.01–AL18622.40

01. Validate a non-empty graph identifier.
02. Validate a non-empty ordered node list.
03. Reject malformed node records.
04. Reject empty node identifiers.
05. Reject duplicate node identifiers.
06. Preserve declared node order.
07. Validate edge-list shape.
08. Validate edge endpoints.
09. Reject duplicate unordered pairs.
10. Accept only KNOWN_VALUE, KNOWN_ZERO and UNKNOWN states.
11. Require finite values for KNOWN_VALUE.
12. Reject numeric payloads for KNOWN_ZERO.
13. Reject numeric payloads for UNKNOWN.
14. Reject UNKNOWN diagonal variances.
15. Reject negative known diagonal variances.
16. Build pattern edges only from known off-diagonal values and known zeros.
17. Keep UNKNOWN pairs outside the specified pattern.
18. Keep absent pairs outside the specified pattern.
19. Run Maximum Cardinality Search deterministically.
20. Derive a candidate perfect-elimination order.
21. Verify the perfect-elimination condition.
22. Report a witness to failed PEO verification.
23. Enumerate maximal cliques with pivoted Bron–Kerbosch.
24. Enforce a clique-search operation budget.
25. Enforce a maximum node budget.
26. Build the clique-intersection graph.
27. Weight intersections by shared-vertex count.
28. Build a maximum-weight spanning clique forest.
29. Preserve disconnected clique-forest components.
30. Verify the running-intersection property.
31. Require all clique diagonal variances to be known.
32. Require all clique pair entries to be known.
33. Check each fully specified maximal-clique matrix for PSD.
34. Report a non-PSD clique as contradiction.
35. Apply the chordal PSD-completion theorem only after all preconditions pass.
36. Return NONCHORDAL_INDETERMINATE for unresolved nonchordal patterns.
37. Never infer unknown covariance values.
38. Never convert absent pairs to zero.
39. Include node order, clique structure and tolerance in provenance.
40. Generate a deterministic SHA-256 fingerprint.

## 12. Invariants INV18622-01–INV18622-40

01. Graph ID is non-empty.
02. Node IDs are unique.
03. Node order is preserved.
04. Every edge endpoint resolves.
05. Each unordered pair is recorded once.
06. KNOWN_VALUE is finite.
07. KNOWN_ZERO has no numeric payload.
08. UNKNOWN has no numeric payload.
09. UNKNOWN diagonal variance is invalid.
10. Negative variance is invalid.
11. Known zero remains a specified matrix entry.
12. Unknown pair is not a specified-pattern edge.
13. Missing pair is not a specified-pattern edge.
14. No missing covariance is replaced with zero.
15. MCS tie handling is deterministic.
16. PEO verification is explicit.
17. A nonchordal result is not called infeasible.
18. Maximal cliques are inclusion-maximal.
19. Clique enumeration obeys configured limits.
20. Clique intersections use original vertex identity.
21. Clique forest edges have nonempty intersections.
22. Forest construction does not connect disjoint components.
23. Running intersection is explicitly verified.
24. A clique PSD matrix requires all its entries.
25. Unknown diagonal variance blocks theorem application.
26. Non-PSD fully specified clique is a contradiction.
27. Incomplete clique is not numerically completed.
28. Floating-point tolerance is explicit.
29. Numerical PSD is not exact symbolic proof.
30. Chordal theorem is used only for chordal pattern.
31. Chordal theorem requires known diagonal variances.
32. Chordal theorem requires every maximal clique PSD.
33. Chordal theorem requires running intersection.
34. Completion existence does not identify unknown values.
35. No completed matrix is emitted.
36. No independence is inferred.
37. No causality is inferred.
38. Resource-limit result is not a mathematical contradiction.
39. Provenance includes node order and clique pattern.
40. Fingerprint is not a digital signature.

## 13. Test scenarios T18622-01–T18622-40

01. Missing graph ID is rejected.
02. Empty nodes are rejected.
03. Duplicate node IDs are rejected.
04. Unknown edge endpoint is rejected.
05. Duplicate unordered pair is rejected.
06. Reversed duplicate pair is rejected.
07. Invalid edge state is rejected.
08. Non-finite known covariance is rejected.
09. Numeric payload on KNOWN_ZERO is rejected.
10. Numeric payload on UNKNOWN is rejected.
11. Unknown diagonal variance is rejected.
12. Negative diagonal variance is rejected.
13. Known-zero off-diagonal entry contributes to the specified pattern.
14. UNKNOWN off-diagonal entry does not contribute to the specified pattern.
15. Absent pair does not contribute to the specified pattern.
16. A path graph is detected as chordal.
17. A cycle of length four without a chord is detected as nonchordal.
18. A cycle with an explicit chord is detected as chordal.
19. MCS reverse order passes PEO verification for a chordal graph.
20. PEO verification returns a witness for a nonchordal graph.
21. A complete graph produces one maximal clique.
22. An edgeless graph produces singleton maximal cliques.
23. A path graph produces edge maximal cliques.
24. A clique contained in another is not emitted as maximal.
25. Clique search limit returns LIMIT_EXCEEDED.
26. Node limit returns LIMIT_EXCEEDED.
27. Clique forest connects cliques with shared vertices.
28. Disconnected graph yields a clique forest.
29. Running-intersection property passes for a valid clique tree.
30. A fully specified PSD clique passes.
31. A fully specified non-PSD clique is a contradiction.
32. Missing diagonal variance blocks completion proof.
33. UNKNOWN pair is not inserted into a clique matrix.
34. Chordal path with PSD maximal cliques proves PSD completion existence.
35. Nonchordal graph with locally PSD cliques remains indeterminate.
36. Nonchordal status is not interpreted as infeasibility.
37. No completion matrix is emitted.
38. No unknown covariance value is inferred.
39. Repeated input produces a stable fingerprint.
40. The theorem result requires chordality, known diagonals, PSD cliques and running intersection.

## 14. Complexity and bounded execution

Let n be the number of nodes, m the number of specified off-diagonal pairs and q the number of maximal cliques.
- Graph construction: O(n+m) expected.
- MCS selection: O(n²+m) in this straightforward implementation because each selection scans all unselected vertices; PEO validation: O(n+m) expected with adjacency-set membership checks.
- Bron–Kerbosch maximal-clique enumeration: exponential worst case; bounded by \`max_clique_search_steps\`.
- Clique-intersection candidate construction: O(q² * c), where c is intersection processing cost.
- Kruskal forest: O(q² log q) candidate sorting in the current implementation.
- Running-intersection verification: O(n * (q + f)) in the current straightforward traversal, where f is clique-forest edge count.
- PSD checks: sum over maximal cliques of O(|C|³) arithmetic and O(|C|²) temporary matrix memory.

The default node limit is 48 and clique-search budget is 100000 recursive visits. These are engineering safety limits, not mathematical bounds on the problem.

## 15. Acceptance and maturity

Acceptance requires manually reviewed fixtures for chordal paths, trees, complete graphs, disconnected graphs, nonchordal cycles, chordal cycles with chords, maximal-clique enumeration, clique forest, running intersection, known-zero semantics, missing diagonals, PSD and non-PSD clique matrices, resource limits and theorem preconditions.

PHP lint, tests, GitHub Actions and CI are not run as part of this publication. All 40 new scenarios remain NOT_STARTED. AL-186.22 remains L1.

**Conclusion:** AL-186.22 turns chordal graph structure into a rigorous route for proving existence of PSD covariance completions, while keeping unknown measurements unknown and refusing to overclaim for nonchordal patterns.
