# AL-186.20 — Sparse Covariance and Dependency Graph Engine

**ID:** AL-186.20  
**Version:** 1.0.0  
**Component:** `AGI_php/src/SparseCovarianceDependencyGraphEngine.php`  
**Status:** L1 — implementation published; tests not run.  
**Parent:** AL-186.19 Multi-Output Measurement Covariance Engine.  
**Validation:** EXP-118, T18620-01–T18620-40.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.20 introduces a sparse, evidence-bearing graph representation for covariance relationships between measured quantities. It is designed to avoid allocating a dense n-by-n matrix when the graph is incomplete or sparsely populated.

The graph distinguishes three edge states:
- `KNOWN_VALUE`: an explicitly supplied finite covariance value, including a numeric zero;
- `KNOWN_ZERO`: an explicitly asserted exact zero covariance, represented without a floating-point payload;
- `UNKNOWN`: an explicit statement that the covariance is not known.

An absent edge record means `UNSPECIFIED`: the graph contains no assertion about that pair. It is not equivalent to zero and is not equivalent to an explicit UNKNOWN record. This distinction is mandatory and must survive serialization, reporting, merging and later computation.

## 2. Mathematical and epistemic semantics

For quantities (x_i) and (x_j), covariance is:

`cov(x_i,x_j) = E[(x_i-E[x_i])(x_j-E[x_j])]`

A numeric covariance of zero means only that the second-order covariance is zero. It does not generally prove statistical independence.

The graph therefore separates:
1. a numerical value;
2. whether that value has been explicitly established;
3. whether the pair remains unknown;
4. whether the pair has not been described at all.

No absent edge is filled with zero. No UNKNOWN edge is converted into a numeric entry. No statistical independence is inferred from a missing edge or from a zero covariance.

## 3. Data contract

Top-level fields:
- `graph_id`: non-empty stable identifier;
- `nodes`: ordered, non-empty list of quantity nodes;
- `edges`: list of explicit pair records;
- optional `numeric_tolerance`: finite nonnegative PSD validation tolerance.

Node:
- `quantity_id`: unique non-empty string;
- optional `unit`, `role` and other descriptive metadata.

Edge:
- `left_id`: existing node ID;
- `right_id`: existing node ID;
- `state`: KNOWN_VALUE, KNOWN_ZERO or UNKNOWN;
- `value`: required finite number only for KNOWN_VALUE;
- optional `evidence_id`, `source_ref`.

Edges are undirected. A pair is canonicalized by node order for duplicate detection. An edge submitted in reverse endpoint order is the same unordered pair and is rejected as a duplicate if already present. Self-edges encode variances and must not be UNKNOWN. A known numeric diagonal variance must not be negative.

## 4. Sparse representation

The canonical sparse output is a list of known covariance entries:
- left and right node indices;
- left and right quantity identifiers;
- numeric covariance value.

Known-zero entries are preserved explicitly with value 0.0. Unknown pairs are listed separately. Unspecified pairs are counted without being materialized as an unbounded list; at most 100 sample pairs are returned for diagnostics.

The engine computes the expected number of unordered pairs including diagonals:

`P_expected = n(n+1)/2`

The number of unspecified pairs is:

`P_unspecified = P_expected - P_explicit_edge_records`

An incomplete graph does not allocate a dense n-by-n matrix. The dense matrix is constructed only when every unordered pair has an explicit numeric state (KNOWN_VALUE or KNOWN_ZERO) and there are no UNKNOWN pairs. This rule preserves sparse storage for incomplete graphs.

## 5. Dependency connectivity

The dependency adjacency graph includes only explicitly known, nonzero covariance edges. It excludes:
- KNOWN_ZERO edges;
- UNKNOWN edges;
- unspecified pairs.

Connected components are calculated over that adjacency graph. An isolated node forms a component of size one. This connectivity is a structural description of known nonzero covariance relationships, not a causal graph and not a proof of statistical dependence in every possible distributional model.

## 6. Complete covariance validation

When all unordered pairs are explicitly resolved:
1. construct the symmetric dense covariance matrix in the declared node order;
2. validate nonnegative diagonal variances during edge ingestion;
3. run a pivoted Schur-complement positive-semidefinite check;
4. reject the graph if the completed covariance matrix is not PSD within the declared tolerance.

For incomplete graphs, PSD cannot be established from the known entries alone. The engine returns an incomplete status and does not claim that the partial matrix is PSD or invalid.

The PSD check is a numerical check using floating-point arithmetic and a caller-declared tolerance. It is not a formal exact-arithmetic proof.

## 7. Status model

- `INVALID`: malformed graph, duplicate node or pair, unknown endpoint, invalid edge state, invalid value, negative variance, invalid tolerance, or a complete covariance matrix failing PSD.
- `INCOMPLETE`: structurally valid graph with at least one explicit UNKNOWN pair or unspecified pair.
- `COMPLETE`: every unordered pair, including all diagonal pairs, has an explicit known numeric value or explicit known zero, and the dense covariance matrix passes PSD validation.

A report includes stable issue codes, counts, sparse entries, unknown-pair records, unspecified-pair count and bounded diagnostic sample, connectivity, claims, limitations and a deterministic SHA-256 provenance fingerprint.

## 8. API example

```php
$engine = new SparseCovarianceDependencyGraphEngine();

$result = $engine->analyze([
    'graph_id' => 'sensor-network-01',
    'nodes' => [
        ['quantity_id' => 'temperature'],
        ['quantity_id' => 'pressure'],
        ['quantity_id' => 'flow'],
    ],
    'edges' => [
        ['left_id' => 'temperature', 'right_id' => 'temperature', 'state' => 'KNOWN_VALUE', 'value' => 0.25],
        ['left_id' => 'pressure', 'right_id' => 'pressure', 'state' => 'KNOWN_VALUE', 'value' => 0.09],
        ['left_id' => 'flow', 'right_id' => 'flow', 'state' => 'KNOWN_VALUE', 'value' => 0.16],
        ['left_id' => 'temperature', 'right_id' => 'pressure', 'state' => 'KNOWN_VALUE', 'value' => 0.03],
        ['left_id' => 'temperature', 'right_id' => 'flow', 'state' => 'KNOWN_ZERO'],
        ['left_id' => 'pressure', 'right_id' => 'flow', 'state' => 'UNKNOWN', 'evidence_id' => 'pending-calibration'],
    ],
]);
```

The example is intentionally INCOMPLETE because pressure-flow covariance is explicitly UNKNOWN. It must not be silently treated as zero. The same is true for any pair omitted from the edge list.

## 9. Provenance

Every explicit edge record preserves:
- original endpoint identifiers;
- canonical unordered pair;
- state;
- numeric value when state is KNOWN_VALUE;
- evidence identifier when supplied;
- source reference when supplied.

The provenance payload includes graph ID, node order, edge records, matrix completeness status, unknown-pair records, unspecified-pair count and engine version. SHA-256 is a content fingerprint only; it is not a digital signature, trusted timestamp, external attestation or proof of source authenticity.

## 10. Procedures AL18620.01–AL18620.40

01. Require a stable non-empty graph identifier.
02. Require a non-empty ordered node list.
03. Validate every node identifier.
04. Reject duplicate node identifiers.
05. Preserve the declared node order.
06. Accept only explicitly declared edge records.
07. Validate both edge endpoints against the node registry.
08. Treat edges as undirected.
09. Canonicalize unordered endpoint pairs for duplicate detection.
10. Reject duplicate unordered pairs, including reversed duplicates.
11. Accept KNOWN_VALUE only with a finite numeric value.
12. Accept KNOWN_ZERO only without a numeric payload.
13. Accept UNKNOWN only without a numeric payload.
14. Reject invalid edge states.
15. Reject UNKNOWN self-edges for variances.
16. Reject negative known diagonal variances.
17. Preserve evidence identifiers.
18. Preserve source references.
19. Distinguish explicit known zero from missing edge.
20. Distinguish explicit UNKNOWN from missing edge.
21. Calculate the expected unordered pair count.
22. Calculate the unspecified pair count without enumerating all missing pairs.
23. Return a bounded unspecified-pair diagnostic sample.
24. Preserve known covariance entries in sparse form.
25. Avoid dense matrix allocation for incomplete graphs.
26. Build a dense matrix only for a complete explicit graph.
27. Build adjacency from known nonzero covariance edges only.
28. Exclude known-zero edges from dependency connectivity.
29. Exclude UNKNOWN edges from dependency connectivity.
30. Calculate connected components including isolated nodes.
31. Validate the numeric tolerance.
32. Check PSD only when the covariance matrix is complete.
33. Reject a complete matrix that fails PSD validation.
34. Do not claim PSD for incomplete matrices.
35. Preserve source node ordering in every output representation.
36. Preserve all explicit edge states in the report.
37. Include unknown-pair records in the report.
38. Include completeness and pair counts in the report.
39. Generate a deterministic SHA-256 provenance fingerprint.
40. State that covariance connectivity does not establish causality or independence.

## 11. Invariants INV18620-01–INV18620-40

01. Every accepted graph has a non-empty graph ID.
02. Every accepted graph has at least one node.
03. Node identifiers are unique.
04. Node order is stable and explicit.
05. Every edge endpoint references an existing node.
06. Every unordered pair occurs at most once.
07. Edge orientation does not change pair identity.
08. KNOWN_VALUE contains a finite numeric value.
09. KNOWN_ZERO contains no numeric payload.
10. UNKNOWN contains no numeric payload.
11. An absent edge is UNSPECIFIED.
12. UNSPECIFIED is not numerically equal to zero.
13. UNKNOWN is not numerically equal to zero.
14. Explicit zero remains represented in sparse output.
15. Unknown remains represented in the unknown-pair output.
16. A diagonal edge represents variance.
17. Unknown diagonal variance is rejected.
18. Negative known diagonal variance is rejected.
19. Known covariance entries preserve endpoint identity.
20. Evidence identifiers are not discarded.
21. Source references are not discarded.
22. Expected pair count is n(n+1)/2.
23. Unspecified count equals expected count minus explicit edge count.
24. Unspecified pairs are not all materialized.
25. Incomplete graph output does not allocate an n-by-n dense matrix.
26. Complete matrix is built in declared node order.
27. Only known nonzero covariance edges enter adjacency.
28. Known-zero edges do not connect dependency components.
29. Unknown edges do not connect dependency components.
30. Every isolated node appears in a connected component.
31. PSD is checked only for a complete matrix.
32. An incomplete matrix is never reported as PSD-confirmed.
33. A complete non-PSD matrix is rejected.
34. Tolerance is finite and nonnegative.
35. All accepted numeric covariance values are finite.
36. No missing covariance is inferred.
37. No independence is inferred.
38. No causality is inferred.
39. Fingerprint includes graph structure and edge states.
40. Fingerprint is not described as a digital signature.

## 12. Test scenarios T18620-01–T18620-40

01. A valid one-node graph with a known variance is complete.
02. A two-node graph with both variances and covariance is complete.
03. A graph with one omitted off-diagonal pair is incomplete.
04. An omitted edge is reported as unspecified, not zero.
05. An explicit UNKNOWN edge is distinguished from an omitted edge.
06. An explicit KNOWN_ZERO edge remains in sparse output.
07. A KNOWN_VALUE edge with numeric zero remains distinguishable by state from KNOWN_ZERO.
08. A reversed duplicate edge is rejected.
09. A duplicate node ID is rejected.
10. An unknown endpoint is rejected.
11. A missing graph ID is rejected.
12. An empty node list is rejected.
13. A malformed edge record is rejected.
14. An unsupported edge state is rejected.
15. A KNOWN_VALUE edge without a numeric value is rejected.
16. A KNOWN_VALUE edge with NaN or infinity is rejected.
17. A KNOWN_ZERO edge carrying a numeric value is rejected.
18. An UNKNOWN edge carrying a numeric value is rejected.
19. An UNKNOWN diagonal variance is rejected.
20. A negative diagonal variance is rejected.
21. A valid complete 2-by-2 PSD matrix is accepted.
22. A complete non-PSD 2-by-2 matrix is rejected.
23. A singular PSD covariance matrix is accepted within tolerance.
24. A complete matrix is emitted in declared node order.
25. An incomplete graph does not emit a dense covariance matrix.
26. An incomplete graph returns sparse known entries only.
27. Unspecified-pair count matches n(n+1)/2 minus explicit records.
28. Unspecified diagnostic sample is capped at 100 pairs.
29. Known nonzero covariance creates an adjacency edge.
30. Known zero covariance does not create an adjacency edge.
31. UNKNOWN covariance does not create an adjacency edge.
32. An isolated node appears as a singleton component.
33. Multiple disconnected dependency groups are separated.
34. Numeric tolerance below zero is rejected.
35. Non-finite numeric tolerance is rejected.
36. Pair endpoint order does not alter canonical pair identity.
37. Evidence ID is preserved on an edge.
38. Source reference is preserved on an edge.
39. Repeated deterministic graph input yields the same fingerprint.
40. Report does not claim causality, independence or PSD for incomplete graphs.

## 13. Integration with AL-186.19

AL-186.19 consumes a complete numeric input covariance matrix. AL-186.20 provides an evidence-preserving sparse representation and determines whether the graph contains enough explicit numeric information to assemble such a matrix.

Only a `COMPLETE` graph may be converted into a dense covariance matrix for AL-186.19. An `INCOMPLETE` graph must be rejected by any adapter that requires a complete covariance matrix. The adapter must not replace UNKNOWN or UNSPECIFIED entries with zeros.

A future adapter may map node order and covariance entries into the AL-186.19 input contract, but it must preserve the graph fingerprint and edge evidence as upstream provenance.

## 14. Complexity and limitations

For n nodes and e explicit edges:
- node indexing is O(n);
- edge validation and sparse record construction are expected O(e);
- connected-component traversal is O(n+e);
- unspecified pair count is O(1) after pair-count arithmetic;
- a bounded diagnostic sample costs at most O(n²) scanning in the current implementation until 100 missing pairs are found;
- complete dense matrix assembly and PSD validation require O(n²) storage and O(n³) arithmetic in the worst case.

The current implementation is sparse for incomplete graph storage, but it is not a specialized sparse Cholesky solver. Complete covariance validation intentionally materializes a dense matrix. Very large complete graphs will require a separately specified sparse PSD backend, memory limits and resource-budget policy.

The graph records covariance structure, not causal structure. Covariance does not establish causality. Zero covariance does not generally establish independence. The engine does not infer a joint probability distribution or recover unknown covariance values.

## 15. Acceptance and maturity

Acceptance requires independently reviewed fixtures for explicit zero, unknown, unspecified, reversed duplicate edges, diagonal variance handling, complete PSD and non-PSD matrices, singular PSD boundaries, connected components, sparse memory behavior, provenance stability and adapter rejection of incomplete graphs.

Tests, PHP lint, GitHub Actions and CI are not run as part of this publication. All 40 new scenarios remain NOT_STARTED. AL-186.20 remains L1.

**Conclusion:** AL-186.20 makes covariance knowledge explicit and inspectable. It preserves the difference between a measured zero, an unknown relationship and a relationship that has not yet been described, while keeping incomplete graph representations sparse.
