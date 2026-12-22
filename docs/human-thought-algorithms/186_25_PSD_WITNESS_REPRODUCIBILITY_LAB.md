# AL-186.25 — PSD Witness Reproducibility Laboratory

**ID:** AL-186.25  
**Version:** 1.0.0  
**Component:** `AGI_php/src/PsdWitnessReproducibilityLab.php`  
**Parent:** AL-186.24 Independent PSD Witness Verifier  
**Validation:** EXP-118, T18625-01–T18625-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.25 provides a deterministic replay harness for a PSD completion witness. It receives the original source graph, the explicit candidate configuration used by AL-186.23, and an archived witness. It fingerprints inputs, reruns AL-186.23, verifies both replayed and archived witnesses with AL-186.24, compares identity and matrix values, distinguishes exact fingerprint identity from numerical equivalence, and preserves hypothetical epistemic status. It is not proof that physical measurements are true.

## 2. Architecture and trust boundaries

The lab coordinates `SparsePsdCompletionWitnessGenerator` (AL-186.23) and `IndependentPsdWitnessVerifier` (AL-186.24). It does not trust the generator status alone: both witnesses are independently verified against the supplied source graph. The components remain in the same repository and PHP runtime, so this is algorithmic separation, not full organizational, hardware, compiler or runtime independence.

## 3. Input contract

The source graph follows AL-186.23: non-empty graph ID; ordered unique nodes with `quantity_id`; explicit KNOWN_VALUE, KNOWN_ZERO or UNKNOWN edges; absent pairs remain UNSPECIFIED. The candidate contains a non-empty candidate ID and one finite, non-empty, equal-dimensional Euclidean vector per source node. The archived witness is the complete AL-186.23 envelope with matrix, identity, node order, numeric tolerance, epistemic labels and SHA-256. Options are nonnegative finite `comparison_tolerance` (default candidate tolerance), positive `max_nodes` (64), and positive `max_matrix_cells` (4096).

## 4. Deterministic input fingerprints

Graph and candidate fingerprints are distinct from witness fingerprints. Canonicalization recursively sorts associative-array keys lexicographically, preserves list order exactly, preserves scalar JSON types, encodes using JSON_UNESCAPED_UNICODE and JSON_UNESCAPED_SLASHES, then calculates SHA-256. Reordering associative keys does not change the result; changing node/edge/vector list order, values or scalar types does. These hashes do not prove authorship, trusted time or measurement authenticity.

## 5. Replay procedure

1. Validate options and resource limits.
2. Calculate graph and candidate fingerprints.
3. Invoke AL-186.23 with original graph and candidate.
4. Require WITNESS_ACCEPTED and a witness payload.
5. Verify replayed witness with AL-186.24 against source graph.
6. Verify archived witness with AL-186.24 against the same source graph.
7. Stop with diagnostics if either verification fails.
8. Compare graph ID, candidate ID and exact node order.
9. Compare matrix dimensions and every finite entry.
10. Calculate maximum absolute difference, maximum scaled difference, RMS difference and mismatch records.
11. Compare witness fingerprints exactly.
12. Report exact and numerical reproducibility separately.

## 6. Exact versus numerical reproducibility

For replay entry `a_ij` and archived entry `b_ij`, define `d_ij = |a_ij-b_ij|` and `r_ij = d_ij / max(1, |a_ij|, |b_ij|)`. An entry is within tolerance when `r_ij <= epsilon`. The report retains entry count, mismatch count, maximum absolute difference, maximum scaled difference, RMS difference and mismatch coordinates/values. Numerical equivalence also requires identical matrix shape, graph ID, candidate ID and node order.

`fingerprint_exact_match` requires equal witness SHA-256 strings. A fingerprint mismatch is not automatically numerical divergence. Numerical equivalence is not exact identity.

### Statuses

| Status | Meaning |
|---|---|
| REPRODUCED_EXACTLY | Both verify, identity and matrix match within tolerance, fingerprints match |
| REPRODUCED_NUMERICALLY | Both verify and matrix/identity match within tolerance, fingerprints differ |
| REPRODUCTION_DIVERGENCE | Both verify, but matrices differ beyond tolerance |
| REPLAY_IDENTITY_MISMATCH | Graph ID, candidate ID or node order differs |
| REPLAY_FAILED | Generator did not produce an accepted witness |
| REPLAY_VERIFICATION_FAILED | Replayed witness failed AL-186.24 |
| ARCHIVED_WITNESS_INVALID | Archived witness failed AL-186.24 |
| INVALID_INPUT | Options or canonicalization input invalid |
| LIMIT_EXCEEDED | Resource bounds exceeded |

## 7. Independent verification

AL-186.24 is run on both witnesses. It checks envelope, finite square matrix, symmetry, numerical PSD, witness fingerprint, source graph identity, exact node order and all explicit known covariance entries. UNKNOWN and UNSPECIFIED are not inferred or zero-filled. Source graph and archived witness are not modified.

## 8. PHP API example

```php
$lab = new PsdWitnessReproducibilityLab();
$report = $lab->reproduce($sourceGraph, $candidate, $archivedWitness, [
    'comparison_tolerance' => 1.0e-10,
    'max_nodes' => 64,
    'max_matrix_cells' => 4096,
]);
```

This illustrative API has not been runtime-tested in this publication.

## 9. Provenance record

The report retains graph/candidate IDs, canonical graph and candidate fingerprints, replayed and archived witness fingerprints, exact match flag, identity checks, matrix difference metrics, both independent verification reports, comparison tolerance and lab version. It is not a signed certificate and supplies no trusted timestamp, author authentication, remote attestation or tamper-proof storage.

## 10. Explicit non-goals

AL-186.25 does not prove physical truth, verify authorship/signatures, establish trusted time, guarantee bitwise determinism across PHP versions/CPU architectures/floating-point environments, infer missing covariance, interpret UNKNOWN/UNSPECIFIED as zero, promote hypothetical values to measurements, repair archived witnesses, replace formal numerical proof, or claim full organizational independence.

## 11. Procedures AL18625.01–AL18625.40

01. Validate comparison tolerance. 02. Validate positive node limit. 03. Validate positive matrix-cell limit. 04. Enforce node limit before replay. 05. Enforce cell limit before replay. 06. Canonicalize graph associative keys. 07. Preserve graph list order. 08. Canonicalize candidate associative keys. 09. Preserve vector coordinate order. 10. Preserve scalar JSON types. 11. Compute graph SHA-256. 12. Compute candidate SHA-256. 13. Reject canonicalization failures. 14. Invoke AL-186.23. 15. Reject unsuccessful generator status. 16. Require replay witness payload. 17. Verify replay witness with AL-186.24. 18. Verify archived witness with AL-186.24. 19. Stop if replay verification fails. 20. Stop if archived verification fails. 21. Compare graph identity. 22. Compare candidate identity. 23. Compare exact node order. 24. Compare matrix row count. 25. Compare row dimensions. 26. Reject non-finite comparison values. 27. Calculate absolute differences. 28. Calculate scaled differences. 29. Calculate maximum absolute difference. 30. Calculate maximum scaled difference. 31. Calculate RMS difference. 32. Retain mismatch coordinates/values. 33. Compare fingerprints exactly. 34. Distinguish exact/numerical reproducibility. 35. Distinguish identity mismatch/divergence. 36. Retain both verifier reports. 37. Record input/witness fingerprints. 38. Preserve hypothetical labels. 39. Avoid truth/authenticity claims. 40. Emit structured report.

## 12. Invariants INV18625-01–INV18625-40

01. Lab has own version. 02. Source graph is not mutated. 03. Candidate is not mutated. 04. Archived witness is not mutated. 05. Limits precede replay. 06. Tolerance is finite/nonnegative. 07. Graph ID remains explicit. 08. Candidate ID remains explicit. 09. List order is preserved. 10. Associative keys are deterministically ordered. 11. Scalar types are preserved. 12. Canonical-equivalent maps yield same graph fingerprint. 13. Canonical-equivalent maps yield same candidate fingerprint. 14. Generator failure is not success. 15. Replay witness is independently verified. 16. Archived witness is independently verified. 17. Source graph is supplied to both checks. 18. Both verifier reports are retained. 19. Graph identity must match. 20. Candidate identity must match. 21. Node order must match. 22. Matrix dimensions must match. 23. Non-finite values cannot pass. 24. Absolute differences are nonnegative. 25. Scaled denominator is at least one. 26. Maximum metrics cover all entries. 27. RMS covers all entries. 28. Mismatch records preserve coordinates. 29. Fingerprint identity is separate. 30. Numerical equivalence is tolerance-qualified. 31. Hash mismatch alone is not numeric divergence. 32. Numeric equivalence is not exact identity. 33. Identity mismatch is not numerical success. 34. UNKNOWN remains unknown. 35. UNSPECIFIED remains unspecified. 36. Hypothetical values remain hypothetical. 37. Measurement truth is never claimed. 38. Signature authenticity is never claimed. 39. Cross-platform bitwise determinism is not assumed. 40. Report retains diagnostics.

## 13. Test scenarios T18625-01–T18625-40

01. Negative tolerance rejected. 02. Non-finite tolerance rejected. 03. Invalid node limit rejected. 04. Invalid cell limit rejected. 05. Node limit enforced before generator. 06. Cell limit enforced before generator. 07. Reordered associative graph keys yield same fingerprint. 08. Reordered node list yields different graph fingerprint. 09. Reordered edge list yields different graph fingerprint. 10. Reordered associative candidate keys yield same fingerprint. 11. Reordered vector coordinates yield different fingerprint. 12. Integer and float scalar types remain distinguishable. 13. Stable inputs yield stable fingerprints. 14. Invalid JSON canonicalization rejected. 15. Generator rejection returns REPLAY_FAILED. 16. Missing replay witness returns REPLAY_FAILED. 17. Valid replay witness independently verified. 18. Invalid replay witness returns REPLAY_VERIFICATION_FAILED. 19. Invalid archived witness returns ARCHIVED_WITNESS_INVALID. 20. Graph ID mismatch returns identity mismatch. 21. Candidate ID mismatch returns identity mismatch. 22. Node order mismatch returns identity mismatch. 23. Matrix row-count mismatch is divergence. 24. Matrix row-dimension mismatch is divergence. 25. Non-finite comparison value rejected. 26. Identical entries have zero difference. 27. Scaled difference uses denominator >= 1. 28. Maximum absolute difference is correct. 29. Maximum scaled difference is correct. 30. RMS difference is correct. 31. Every out-of-tolerance entry is retained. 32. Equal fingerprints and matrices produce REPRODUCED_EXACTLY. 33. Different fingerprints with equivalent matrices produce REPRODUCED_NUMERICALLY. 34. Matrices beyond tolerance produce REPRODUCTION_DIVERGENCE. 35. Fingerprint mismatch alone does not force divergence. 36. Both verification reports are included. 37. Source graph is unchanged. 38. UNKNOWN and UNSPECIFIED are not rewritten. 39. Hypothetical values are not relabeled. 40. Report does not claim truth or signature authenticity.

## 14. Complexity

Let n be node count, d candidate vector dimension and e explicit source edge count. Canonicalization is O(input payload size). Gram generation is O(n²d) arithmetic and O(n²) memory. Each PSD verification is O(n³) arithmetic and O(n²) copied matrix memory. Matrix comparison is O(n²), with mismatch storage proportional to mismatches. Source comparison is O(n+e) expected. Total work is dominated by replay generation and two independent PSD verifications. Default limits are 64 nodes and 4096 cells.

## 15. Acceptance and maturity

Acceptance requires manual review of canonicalization, replay identity, source immutability, generator/verifier integration, fingerprint behavior, matrix metrics, singular PSD behavior, tolerance boundaries, resource limits and epistemic reporting. PHP lint, tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.25 remains L1.

**Conclusion:** AL-186.25 replays an archived candidate from explicit inputs, independently verifies archived and replayed witnesses, and distinguishes exact identity from tolerance-qualified numerical equivalence without promoting hypothetical completions to measurements.
