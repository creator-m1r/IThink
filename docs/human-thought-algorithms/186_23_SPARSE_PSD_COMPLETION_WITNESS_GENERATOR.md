# AL-186.23 — Sparse PSD Completion Witness Generator

**ID:** AL-186.23  
**Version:** 1.0.0  
**Component:** \`AGI_php/src/SparsePsdCompletionWitnessGenerator.php\`  
**Parent:** AL-186.22 Chordal Covariance Clique Analyzer  
**Validation:** EXP-118, T18623-01–T18623-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`.

## 1. Purpose

AL-186.23 creates a concrete, inspectable positive-semidefinite covariance completion witness from explicit caller-supplied Euclidean Gram vectors. It computes a dense Gram matrix, compares every explicitly known source covariance and variance against the candidate, and returns a witness only when all known entries agree within the declared numerical tolerance.

The component deliberately does not claim that AL-186.22's existence theorem automatically provides a numerical construction. The caller must supply candidate coordinates. Those coordinates are hypotheses, not measurements.

This is a witness materializer and verifier, not a general PSD-completion optimizer, not a solver that searches for coordinates, and not a statistical estimator.

## 2. Core mathematical construction

The caller supplies one vector \(z_i \in \mathbb{R}^d\) for each ordered quantity \(i\), with a common finite dimension \(d\).

The component constructs:

\[
W_{ij} = z_i^\mathsf{T} z_j
       = \sum_{k=1}^{d} z_{ik} z_{jk}.
\]

For any real vector \(a \in \mathbb{R}^n\):

\[
a^\mathsf{T} W a
= a^\mathsf{T} Z Z^\mathsf{T} a
= \|Z^\mathsf{T}a\|_2^2
\geq 0.
\]

Therefore \(W = ZZ^\mathsf{T}\) is positive semidefinite in exact arithmetic. The implementation uses floating-point arithmetic, so finite-value checks, explicit tolerance and independent numerical review remain necessary.

The generated matrix is a mathematical candidate completion. It is not a replacement for the source covariance graph.

## 3. Epistemic value classes

The component keeps the following categories separate:

- **MEASURED_VALUE:** a value explicitly present in source evidence. AL-186.23 only checks these values; it never creates them.
- **HYPOTHETICAL_VALUE:** a Gram entry produced from caller-supplied candidate vectors for an UNKNOWN or UNSPECIFIED pair.
- **DERIVED_VALUE:** a value calculated by a declared deterministic rule from known inputs. The Gram entries in this stage are candidate-derived values, but remain hypothetical with respect to the source measurement record.
- **WITNESS_VALUE:** a matrix entry stored in the returned witness object. It must retain the witness's hypothetical status and provenance.

No HYPOTHETICAL_VALUE or WITNESS_VALUE may be promoted to MEASURED_VALUE without a separate evidence-acquisition and human-approval process.

## 4. Input contract

### 4.1 Source graph

Required fields:
- \`graph_id\`: non-empty stable string;
- \`nodes\`: non-empty ordered list of unique \`quantity_id\` records;
- \`edges\`: list of undirected pair records.

Supported edge states:
- \`KNOWN_VALUE\`: finite explicit numeric value;
- \`KNOWN_ZERO\`: explicitly asserted zero, with no numeric value payload;
- \`UNKNOWN\`: unresolved pair, with no numeric value payload.

Absent pair records are UNSPECIFIED. UNKNOWN and UNSPECIFIED remain distinct in source evidence, although both are assigned a hypothetical Gram entry in a candidate witness.

Diagonal entries are variances. UNKNOWN diagonal entries and negative known variances are invalid.

### 4.2 Candidate

Required:
- \`candidate_id\`: non-empty identifier;
- \`vectors\`: map from every source quantity ID to a non-empty, finite numeric list;
- all vectors have the same dimension.

Optional:
- \`numeric_tolerance\`: finite nonnegative relative comparison tolerance, default 1e-10;
- \`max_nodes\`: positive integer, default 64;
- \`max_dimension\`: positive integer, default 64;
- \`max_matrix_cells\`: positive integer, default 4096.

Extra candidate vector keys referring to unknown source nodes are rejected. Missing vectors, mismatched dimensions, non-finite coordinates and resource-limit violations are rejected.

## 5. Processing algorithm

1. Validate source graph identity and candidate identity.
2. Validate source node order and unique quantity IDs.
3. Validate candidate vector coverage: exactly one vector for each source node.
4. Validate common vector dimension and finite coordinates.
5. Validate every source edge endpoint and state.
6. Reject duplicate unordered source pairs.
7. Preserve evidence IDs and source references in mismatch diagnostics.
8. Enforce node and matrix-cell limits before dense allocation.
9. Construct the symmetric Gram matrix in source node order.
10. Check each product and accumulated dot product for finiteness.
11. Compare every KNOWN_VALUE and KNOWN_ZERO source entry with the corresponding Gram entry.
12. Use a scale-aware tolerance: \(|w-u| \leq \epsilon\max(1,|u|,|w|)\).
13. If any known entry mismatches, return CANDIDATE_REJECTED and list all mismatches.
14. If all known entries agree, return WITNESS_ACCEPTED.
15. Count explicit UNKNOWN pairs and absent UNSPECIFIED pairs without mutating the source graph.
16. Attach the complete matrix as a HYPOTHETICAL_PSD_COMPLETION_WITNESS.
17. Fingerprint the witness payload using SHA-256 over deterministic JSON serialization with matrix values rendered using 17 significant digits.

## 6. Status semantics

| Status | Meaning |
|---|---|
| WITNESS_ACCEPTED | Gram matrix is a candidate PSD completion and agrees with every known source entry within tolerance |
| CANDIDATE_REJECTED | Gram matrix is PSD by construction but disagrees with one or more known source entries; it is not a valid completion witness |
| INVALID | Source graph or candidate input violates the contract |
| LIMIT_EXCEEDED | Node or matrix allocation limit prevents construction |

CANDIDATE_REJECTED is not evidence that the source partial matrix has no PSD completion. It rejects only the supplied coordinate candidate.

## 7. Numerical semantics

The Gram construction proves PSD in exact arithmetic. Floating-point multiplication and addition can incur rounding and overflow. The component rejects non-finite products and sums. It does not silently clip, round, regularize or repair values.

Known-entry matching uses a scale-aware tolerance. The tolerance controls comparison against source evidence; it does not change the candidate matrix and does not create an exact equality proof.

No eigenvalue decomposition is performed in this component. Independent numerical PSD verification may be added by a downstream verifier. The Gram representation is retained so that the mathematical construction itself remains auditable.

## 8. Provenance and reproducibility

The witness records:
- source graph ID;
- candidate ID;
- source node order;
- candidate representation type;
- candidate vector dimension;
- all generated matrix values;
- count of checked known source pairs;
- count of UNKNOWN pairs assigned hypothetical witness entries;
- count of UNSPECIFIED pairs assigned hypothetical witness entries;
- numerical tolerance;
- engine version;
- SHA-256 witness fingerprint.

The source graph is not changed. The fingerprint is an integrity identifier for the serialized payload, not a digital signature, proof of authorship, proof of measurement, or external timestamp.

The caller is responsible for preserving the candidate vector payload and its acquisition/approval context if later reproducibility requires rebuilding the witness from source coordinates.

## 9. PHP API example

\`\`\`php
$generator = new SparsePsdCompletionWitnessGenerator();

$result = $generator->generate(
    [
        'graph_id' => 'sensor-covariance-01',
        'nodes' => [
            ['quantity_id' => 'a'],
            ['quantity_id' => 'b'],
            ['quantity_id' => 'c'],
        ],
        'edges' => [
            ['left_id' => 'a', 'right_id' => 'a', 'state' => 'KNOWN_VALUE', 'value' => 1.0],
            ['left_id' => 'b', 'right_id' => 'b', 'state' => 'KNOWN_VALUE', 'value' => 1.0],
            ['left_id' => 'a', 'right_id' => 'b', 'state' => 'KNOWN_VALUE', 'value' => 0.5],
        ],
    ],
    [
        'candidate_id' => 'candidate-gram-001',
        'vectors' => [
            'a' => [1.0, 0.0],
            'b' => [0.5, sqrt(0.75)],
            'c' => [0.0, 1.0],
        ],
    ]
);
\`\`\`

The candidate generates a symmetric Gram matrix. Its a-b covariance is 0.5, matching the known source entry. The a-c and b-c entries are hypothetical witness values, not measurements. This example is illustrative and has not been runtime-tested in this publication.

## 10. Explicit non-goals

AL-186.23 does not:
- search for candidate vectors;
- optimize candidate vectors;
- prove that no completion exists when a candidate is rejected;
- infer statistical independence;
- infer causal relations;
- infer missing covariance from absence;
- turn unknown covariance into zero;
- modify source graph records;
- promote candidate values to measurements;
- claim that the candidate is unique;
- claim that the candidate is the physically true covariance matrix;
- replace AL-186.22's theorem with a numerical optimizer;
- run an eigenvalue solver or exact symbolic PSD proof.

## 11. Procedures AL18623.01–AL18623.40

01. Validate source graph ID.
02. Validate candidate ID.
03. Validate non-empty ordered source nodes.
04. Validate unique quantity identifiers.
05. Validate candidate vector map.
06. Require one candidate vector for every source node.
07. Reject candidate vectors for unknown nodes.
08. Require non-empty coordinate vectors.
09. Require a common coordinate dimension.
10. Enforce maximum coordinate dimension.
11. Reject non-finite coordinates.
12. Validate source edge-list structure.
13. Validate source edge endpoints.
14. Reject duplicate unordered pairs.
15. Accept only KNOWN_VALUE, KNOWN_ZERO and UNKNOWN states.
16. Require finite values for KNOWN_VALUE.
17. Reject numeric payload for KNOWN_ZERO.
18. Reject numeric payload for UNKNOWN.
19. Reject unknown diagonal variances.
20. Reject negative known diagonal variances.
21. Enforce maximum node count.
22. Enforce maximum dense matrix cell count.
23. Construct Gram entries in declared node order.
24. Check every coordinate product for finiteness.
25. Check every dot-product accumulation for finiteness.
26. Preserve matrix symmetry explicitly.
27. Compare candidate entries with all known source entries.
28. Apply scale-aware numeric tolerance.
29. Report all mismatching known pairs.
30. Reject a candidate that violates known evidence.
31. Do not interpret candidate rejection as infeasibility.
32. Count UNKNOWN pairs separately.
33. Count UNSPECIFIED pairs separately.
34. Label generated entries as hypothetical witness values.
35. Preserve source evidence identifiers in mismatch reports.
36. Keep source graph immutable.
37. Record candidate vector dimension and node order.
38. Generate deterministic witness fingerprint.
39. State that Gram PSD guarantee is exact-arithmetic mathematics with floating-point caveats.
40. Never promote hypothetical witness values to measurements.

## 12. Invariants INV18623-01–INV18623-40

01. Source graph ID is non-empty.
02. Candidate ID is non-empty.
03. Source node order is preserved.
04. Source node identifiers are unique.
05. Every source node has exactly one candidate vector.
06. No candidate vector refers to an unknown node.
07. Every candidate vector is non-empty.
08. All candidate vectors have the same dimension.
09. Candidate dimension is bounded.
10. Every coordinate is finite.
11. Source edge endpoints resolve.
12. Each unordered pair appears at most once.
13. Known values are finite.
14. Known zero has no numeric payload.
15. Unknown has no numeric payload.
16. Unknown diagonal variance is invalid.
17. Negative variance is invalid.
18. Matrix allocation is bounded before construction.
19. Gram matrix is symmetric by construction.
20. Gram matrix is PSD in exact arithmetic.
21. Floating-point overflow is rejected.
22. Known values are checked, not overwritten.
23. Known zeros are checked as explicit evidence.
24. Unknown values remain unknown in source.
25. Unspecified pairs remain unspecified in source.
26. Candidate values are hypothetical.
27. Candidate rejection is not source infeasibility.
28. Accepted witness agrees with every known entry within tolerance.
29. Tolerance is explicit and recorded.
30. No automatic clipping or regularization occurs.
31. Source graph is not mutated.
32. Evidence IDs are retained in mismatch diagnostics.
33. Candidate vector dimension is recorded.
34. Source node order is recorded.
35. Unknown and unspecified pair counts are separate.
36. No independence is inferred.
37. No causality is inferred.
38. Fingerprint is not a digital signature.
39. Fingerprint includes the candidate matrix representation.
40. Hypothetical values are never promoted to measured facts.

## 13. Test scenarios T18623-01–T18623-40

01. Missing graph ID is rejected.
02. Missing candidate ID is rejected.
03. Empty source nodes are rejected.
04. Duplicate node IDs are rejected.
05. Missing candidate vector is rejected.
06. Extra candidate vector key is rejected.
07. Empty candidate vector is rejected.
08. Mismatched vector dimensions are rejected.
09. Dimension above configured limit is rejected.
10. NaN coordinate is rejected.
11. Infinite coordinate is rejected.
12. Invalid edge endpoint is rejected.
13. Duplicate unordered pair is rejected.
14. Reversed duplicate pair is rejected.
15. Invalid edge state is rejected.
16. Non-finite known covariance is rejected.
17. Numeric payload on KNOWN_ZERO is rejected.
18. Numeric payload on UNKNOWN is rejected.
19. UNKNOWN diagonal variance is rejected.
20. Negative known variance is rejected.
21. Node count limit is enforced.
22. Matrix cell limit is enforced before dense allocation.
23. A one-dimensional Gram matrix is generated.
24. A multi-dimensional Gram matrix is generated.
25. Generated matrix is symmetric.
26. Known covariance matching the Gram entry is accepted.
27. Known variance matching the Gram diagonal is accepted.
28. Known-zero entry matching zero is accepted.
29. Known covariance mismatch rejects the candidate.
30. Multiple mismatches are all reported.
31. Rejected candidate does not imply source infeasibility.
32. UNKNOWN pair receives a hypothetical witness entry.
33. UNSPECIFIED pair receives a hypothetical witness entry.
34. UNKNOWN and UNSPECIFIED counts remain separate.
35. Source graph is not mutated.
36. Candidate witness is marked hypothetical.
37. Repeated identical input yields stable fingerprint.
38. Non-finite dot-product overflow is rejected.
39. Tolerance is included in witness provenance.
40. Hypothetical witness values are not represented as measured values.

## 14. Complexity and resource bounds

Let n be the number of source nodes and d the candidate vector dimension.
- Candidate coverage validation: O(n) expected map lookups, plus O(total supplied coordinate count).
- Gram matrix construction: O(n²d) arithmetic.
- Dense matrix storage: O(n²).
- Known-pair verification: O(e), where e is the number of explicit source pair records.
- Fingerprint serialization: O(n²) matrix payload size.

Defaults:
- max_nodes = 64;
- max_dimension = 64;
- max_matrix_cells = 4096.

These limits are explicit engineering guards. The component does not allocate the dense matrix until node and cell limits pass.

## 15. Acceptance and maturity

Acceptance requires manual review of complete vector coverage, vector dimension validation, finite arithmetic, known-entry agreement, known-zero handling, unknown/unspecified labeling, candidate rejection semantics, source immutability, deterministic fingerprint and resource limits.

PHP lint, tests, GitHub Actions and CI are not run as part of this publication. All 40 new scenarios remain NOT_STARTED. AL-186.23 remains L1.

**Conclusion:** AL-186.23 creates a concrete PSD Gram witness only from explicit candidate coordinates, validates it against known covariance evidence, and keeps every generated value hypothetical and traceable.
