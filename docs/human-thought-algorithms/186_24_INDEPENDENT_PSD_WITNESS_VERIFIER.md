# AL-186.24 — Independent PSD Witness Verifier

**ID:** AL-186.24  
**Version:** 1.0.0  
**Component:** \`AGI_php/src/IndependentPsdWitnessVerifier.php\`  
**Parent:** AL-186.23 Sparse PSD Completion Witness Generator  
**Validation:** EXP-118, T18624-01–T18624-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`.

## 1. Purpose and independence boundary

AL-186.24 independently inspects a serialized PSD completion witness. It does not trust the generator's status, claims, or numerical PSD assertion. It revalidates the witness envelope, matrix dimensions, node identity and order, finiteness, symmetry, numerical positive semidefiniteness, fingerprint, and—when supplied—the source covariance graph.

The verifier is a separate implementation and does not call AL-186.23. It uses a pivoted Schur-complement procedure for numerical PSD checking, whereas AL-186.23 relies on a Gram representation. This creates algorithmic diversity, not complete organizational or implementation independence: both components are in the same repository and may share language/runtime defects.

A successful verification does not prove that the matrix represents physically true covariances. It proves only that the supplied numerical matrix passed the declared checks against the supplied source graph and witness envelope.

## 2. Verification dimensions

The report keeps these dimensions distinct:

1. **Envelope validity:** schema identifiers, required fields and epistemic labels.
2. **Structural validity:** node order, uniqueness, square matrix and resource limits.
3. **Numerical validity:** finite values and symmetry within tolerance.
4. **PSD validity:** pivoted Schur-complement residual check within tolerance.
5. **Integrity validity:** recomputed SHA-256 payload fingerprint.
6. **Source consistency:** optional comparison with every explicitly known source covariance and variance.
7. **Epistemic validity:** generated witness remains hypothetical; no measurement-truth claim is made.
8. **Authenticity:** no digital signature or trusted-author identity is verified by this component.

A report must not collapse these dimensions into a single unsupported claim of truth.

## 3. Input contract

### 3.1 Witness

Required fields:
- \`witness_schema_id\` = \`ithink.psd-covariance-completion-witness\`;
- \`witness_schema_version\` = \`1.0.0\`;
- non-empty \`graph_id\` and \`candidate_id\`;
- ordered unique \`node_order\`;
- square finite numeric \`matrix\`;
- \`matrix_semantics\` = \`HYPOTHETICAL_PSD_COMPLETION_WITNESS\`;
- \`source_graph_modified\` = false;
- \`unknown_values_are_measurements\` = false;
- 64-character lowercase hexadecimal \`witness_sha256\`.

### 3.2 Optional source graph

When supplied, it must have the same graph ID and exactly the same ordered node identifiers as the witness. The verifier checks each explicit KNOWN_VALUE and KNOWN_ZERO pair. UNKNOWN and absent/UNSPECIFIED pairs are not compared to invented source values.

### 3.3 Options

- \`numeric_tolerance\`: finite nonnegative tolerance, default 1e-10;
- \`max_nodes\`: positive integer, default 64;
- \`max_matrix_cells\`: positive integer, default 4096.

The verifier checks resource limits before processing the dense matrix.

## 4. Independent numerical PSD procedure

The verifier first checks matrix finiteness and symmetry. It computes a global scale:

\[
s=\max\left(1,\max_{i,j}|W_{ij}|\right).
\]

The allowed absolute tolerance is:

\[
\tau=\epsilon s,
\]

where \(\epsilon\) is the caller-declared numeric tolerance.

The PSD procedure copies the matrix and repeatedly selects the largest remaining diagonal entry as pivot. It applies a symmetric row/column permutation and updates the trailing Schur complement:

\[
A_{ij}\leftarrow A_{ij}-\frac{A_{ik}A_{jk}}{A_{kk}}.
\]

If a residual diagonal is below \(-\tau\), the matrix is rejected. If the largest remaining diagonal is at most \(\tau\), all remaining residual entries must be at most \(\tau\) in absolute value; otherwise the matrix is rejected.

This is a floating-point numerical PSD test, not an exact rational proof, not an interval-arithmetic certificate, and not a formal proof assistant result. Near-zero pivots and residuals are tolerance-sensitive. The report retains pivot and residual diagnostics.

## 5. Symmetry verification

For every \(i<j\), the verifier checks:

\[
|W_{ij}-W_{ji}|\leq\tau.
\]

A symmetry failure returns MATRIX_NOT_SYMMETRIC before PSD processing. The verifier does not average, mirror, repair, round or otherwise mutate asymmetric input.

## 6. Fingerprint verification

The verifier reconstructs the AL-186.23 canonical payload:
1. Remove \`witness_sha256\`.
2. Convert each matrix entry to a 17-significant-digit string using \`sprintf('%.17g', ...)\`.
3. Encode using JSON_UNESCAPED_UNICODE and JSON_UNESCAPED_SLASHES.
4. Calculate SHA-256.
5. Compare using \`hash_equals\`.

The fingerprint is an integrity checksum over the serialized witness payload. It is not a digital signature, author identity proof, secure timestamp, measurement certificate, or proof that the original input data were honest.

A valid hash does not imply a valid PSD matrix; the numerical check is performed separately. A PSD matrix with a mismatching hash is not accepted as an intact witness.

## 7. Source graph comparison

When a source graph is provided:
- graph IDs must match;
- node count and node order must match exactly;
- each source edge endpoint must resolve;
- duplicate unordered pairs are rejected;
- supported states are KNOWN_VALUE, KNOWN_ZERO and UNKNOWN;
- KNOWN_VALUE must carry a finite numeric value;
- KNOWN_ZERO must not carry a numeric value;
- UNKNOWN must not carry a numeric value and cannot be diagonal;
- known diagonal variances cannot be negative;
- all known values and known zeros are compared to the corresponding matrix entries with scale-aware tolerance.

UNSPECIFIED is represented by absence of an edge record. It is not materialized as zero. UNKNOWN and UNSPECIFIED remain distinct source states. The verifier does not infer a covariance value from either state.

If no source graph is supplied, the report must state \`source_graph_checked = false\`. In that case the verifier can validate the matrix and its envelope, but cannot independently establish agreement with the original measurements.

## 8. Status semantics

| Status | Meaning |
|---|---|
| VERIFIED | Envelope, structure, symmetry, numerical PSD, fingerprint and optional source comparison passed |
| INVALID | Witness envelope or structural input is invalid |
| LIMIT_EXCEEDED | Configured node or matrix-cell limit is exceeded |
| MATRIX_NOT_SYMMETRIC | Symmetry check failed |
| NOT_PSD | Numerical PSD check failed |
| FINGERPRINT_MISMATCH | Recomputed SHA-256 differs from supplied fingerprint |
| SOURCE_MISMATCH | Source identity, order, structure or known values disagree |

A VERIFIED result with no source graph means matrix/envelope/integrity verification only. It does not mean source measurement consistency was established.

## 9. PHP API example

\`\`\`php
$verifier = new IndependentPsdWitnessVerifier();

$report = $verifier->verify(
    $witness,
    $sourceGraph,
    [
        'numeric_tolerance' => 1.0e-10,
        'max_nodes' => 64,
        'max_matrix_cells' => 4096,
    ]
);
\`\`\`

The example is illustrative and has not been runtime-tested in this publication.

## 10. Explicit non-goals

AL-186.24 does not:
- trust the generator's returned status;
- call AL-186.23;
- reconstruct missing covariance from absence;
- infer statistical independence or causality;
- repair an asymmetric matrix;
- clip negative eigenvalues;
- regularize or modify the witness;
- prove physical truth of measurements;
- verify digital signatures or author identity;
- prove source data authenticity;
- provide exact symbolic PSD proof;
- replace a formal interval-arithmetic or proof-assistant certificate.

## 11. Procedures AL18624.01–AL18624.40

01. Validate witness schema ID.
02. Validate supported witness schema version.
03. Validate non-empty graph ID.
04. Validate non-empty candidate ID.
05. Validate hypothetical matrix semantics.
06. Validate source immutability declaration.
07. Validate non-measurement declaration for unknown values.
08. Validate fingerprint format.
09. Validate non-empty ordered node list.
10. Validate unique node identifiers.
11. Validate matrix row count.
12. Validate every matrix row dimension.
13. Enforce maximum node count.
14. Enforce maximum matrix-cell count before numerical processing.
15. Reject non-finite matrix entries.
16. Calculate global matrix scale.
17. Check every off-diagonal symmetric pair.
18. Reject asymmetric matrices without repairing them.
19. Copy matrix before numerical elimination.
20. Select largest remaining diagonal pivot.
21. Apply symmetric pivot permutation.
22. Reject materially negative residual diagonal.
23. Check zero-pivot residual block.
24. Reject nonzero residual block beyond tolerance.
25. Apply Schur-complement updates.
26. Reject non-finite residual arithmetic.
27. Preserve pivot diagnostics.
28. Reconstruct canonical fingerprint payload.
29. Format matrix entries with 17 significant digits.
30. Recompute SHA-256.
31. Compare fingerprint using constant-time hash comparison.
32. Check source graph identity when source is supplied.
33. Check exact source node count and order.
34. Validate source edge endpoints and unique pairs.
35. Validate KNOWN_VALUE, KNOWN_ZERO and UNKNOWN semantics.
36. Compare every explicit known source entry.
37. Preserve UNKNOWN and UNSPECIFIED distinctions.
38. State when source graph was not supplied.
39. Never claim measurement truth or digital signature verification.
40. Produce a structured independent verification report.

## 12. Invariants INV18624-01–INV18624-40

01. Verifier has its own version identifier.
02. Verifier does not invoke the generator.
03. Generator status is not trusted.
04. Unsupported witness schema version is rejected.
05. Graph ID is non-empty.
06. Candidate ID is non-empty.
07. Node order is explicit.
08. Node IDs are unique.
09. Matrix is square.
10. Matrix dimensions equal node count.
11. Resource limits are checked before PSD processing.
12. Matrix values are finite.
13. Matrix is not silently repaired.
14. Symmetry is checked pairwise.
15. Tolerance is finite and nonnegative.
16. Global matrix scale is recorded.
17. PSD check uses a separate numerical procedure.
18. Pivot selection is deterministic for equal input ordering.
19. Symmetric pivoting preserves congruence.
20. Negative residual diagonal beyond tolerance is rejected.
21. Zero-pivot residual block is inspected.
22. Non-finite Schur updates are rejected.
23. PSD result is tolerance-qualified.
24. Original witness matrix is not mutated.
25. Fingerprint is recomputed independently.
26. Fingerprint mismatch is rejected.
27. Fingerprint is not treated as a signature.
28. Source graph ID must match witness graph ID.
29. Source node order must match exactly.
30. Duplicate source pairs are rejected.
31. KNOWN_VALUE is finite and checked.
32. KNOWN_ZERO is explicit and checked as zero.
33. UNKNOWN is not converted to zero.
34. UNSPECIFIED is not converted to zero.
35. Every known source entry is compared.
36. No source graph means no source-consistency claim.
37. Source mismatch does not imply non-PSD.
38. Numerical PSD does not imply physical truth.
39. Verification does not promote hypothetical values to measurements.
40. Report distinguishes mathematical, integrity, source and authenticity claims.

## 13. Test scenarios T18624-01–T18624-40

01. Invalid witness schema ID is rejected.
02. Unsupported schema version is rejected.
03. Empty graph ID is rejected.
04. Empty candidate ID is rejected.
05. Incorrect matrix semantics is rejected.
06. False source immutability declaration is rejected.
07. Unknown-as-measurement declaration is rejected.
08. Malformed fingerprint is rejected.
09. Empty node order is rejected.
10. Duplicate node IDs are rejected.
11. Matrix row-count mismatch is rejected.
12. Matrix row-dimension mismatch is rejected.
13. Maximum node limit is enforced.
14. Maximum matrix-cell limit is enforced.
15. NaN matrix value is rejected.
16. Infinite matrix value is rejected.
17. Symmetric positive-definite matrix passes PSD check.
18. Singular PSD matrix passes within tolerance.
19. Materially negative diagonal is rejected.
20. Symmetric indefinite matrix is rejected.
21. Asymmetric matrix is rejected without repair.
22. Near-symmetric matrix follows declared tolerance.
23. Zero pivot with zero residual block is accepted.
24. Zero pivot with nonzero residual block is rejected.
25. Schur update overflow is rejected.
26. Pivot diagnostics are returned.
27. Valid fingerprint is accepted.
28. Modified matrix with stale fingerprint is rejected.
29. Modified metadata with stale fingerprint is rejected.
30. Matching source graph ID is accepted.
31. Mismatching source graph ID is rejected.
32. Mismatching source node count is rejected.
33. Mismatching source node order is rejected.
34. Duplicate source pair is rejected.
35. Known covariance mismatch is rejected.
36. Known zero mismatch is rejected.
37. UNKNOWN edge is not compared as zero.
38. UNSPECIFIED pair is not compared as zero.
39. Missing source graph is explicitly reported as unchecked.
40. VERIFIED does not claim measurement truth or signature authenticity.

## 14. Complexity and resource bounds

Let n be the number of nodes and e the number of explicit source pair records.
- Envelope and node validation: O(n).
- Matrix finiteness and symmetry checks: O(n²).
- Pivoted Schur-complement PSD check: O(n³) arithmetic and O(n²) copied matrix storage.
- Fingerprint reconstruction: O(n²) matrix serialization.
- Optional source comparison: O(e) expected map lookups after O(n) node indexing.

Default limits are 64 nodes and 4096 matrix cells. The component is intentionally bounded and is not presented as a large-scale sparse PSD solver.

## 15. Acceptance and maturity

Acceptance requires manual review of independent algorithm path, pivoting, singular/near-singular behavior, symmetry rejection, fingerprint canonicalization, source graph identity, node order, known-value comparison, epistemic labels, resource limits and honest reporting when source evidence is absent.

PHP lint, tests, GitHub Actions and CI are not run as part of this publication. All 40 new scenarios remain NOT_STARTED. AL-186.24 remains L1.

**Conclusion:** AL-186.24 independently checks whether a serialized hypothetical witness is structurally valid, numerically symmetric and PSD within tolerance, intact according to its fingerprint, and consistent with explicitly supplied known source entries. It does not establish physical truth or authenticity.
