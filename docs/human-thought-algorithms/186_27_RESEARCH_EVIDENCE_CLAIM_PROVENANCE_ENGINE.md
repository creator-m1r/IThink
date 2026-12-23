# AL-186.27 — Research Evidence and Claim Provenance Engine

**ID:** AL-186.27  
**Version:** 1.0.0  
**Component:** `AGI_php/src/ResearchEvidenceClaimProvenanceEngine.php`  
**Parent:** AL-186.26 Immutable Research Experiment Archive  
**Validation:** EXP-118, T18627-01–T18627-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.27 models the provenance of research claims as an explicit typed graph. Evidence records, claim records and directed relations are separate entities. The engine validates identifiers and endpoint types, detects cycles in derivation/dependency relations, counts explicit support/refutation links, and produces a deterministic graph fingerprint. It does not decide whether a claim is true, rank source credibility, calculate a confidence score, or promote hypotheses into facts.

## 2. Node types

### Evidence records

Every evidence record has a unique non-empty `evidence_id`, an allowed `evidence_type`, and a non-empty description. Optional `artifact_sha256` must be a 64-character lowercase hexadecimal digest. Allowed types: `OBSERVATION`, `SOURCE_DOCUMENT`, `EXPERIMENT_RESULT`, `COMPUTED_RESULT`, `HYPOTHESIS`, `HUMAN_REVIEW`, `REFERENCE`.

### Claim records

Every claim has a unique non-empty `claim_id`, a non-empty statement and an explicit epistemic state. Allowed states: `OBSERVED`, `REPORTED`, `DERIVED`, `HYPOTHESIS`, `PROVISIONAL_CONCLUSION`, `REVIEWED_CONCLUSION`. These are supplied classifications, not conclusions inferred by this component.

## 3. Relation types and direction

Relations have unique IDs, `from_id`, `to_id` and `relation_type`. Both endpoints must identify existing evidence or claim nodes, and self-relations are rejected.

| Relation | Direction and meaning |
|---|---|
| SUPPORTS | Evidence → Claim; explicitly recorded support relation |
| REFUTES | Evidence → Claim; explicitly recorded counter-evidence relation |
| DERIVED_FROM | Derived item → its source item; participates in derivation-cycle check |
| DEPENDS_ON | Dependent item → prerequisite item; participates in dependency-cycle check |
| ASSUMES | Claim or evidence → explicitly assumed item |
| VERIFIED_BY | Item → evidence/review record identified as verifier |
| CONTRADICTS | Item → item; explicit contradiction link |

`SUPPORTS` and `REFUTES` require an evidence source and claim target. The remaining relations may connect any two distinct existing nodes. Relation semantics are asserted by the caller and are not independently validated as scientific facts.

## 4. Structural claim assessment

For each claim, the engine counts `SUPPORTS` and `REFUTES` relations. It emits:
- `CONTESTED` when both counts are positive;
- `HAS_SUPPORT_LINKS` when support count is positive and refutation count is zero;
- `HAS_REFUTATION_LINKS` when refutation count is positive and support count is zero;
- `NO_EVIDENCE_LINKS` when both counts are zero.

These labels describe graph structure only. A support link does not mean proof; a refutation link does not mean disproof. The engine does not assess evidence quality, independence, relevance, sample size, bias, uncertainty or methodological validity. It does not treat the number of links as confidence.

## 5. Derivation-cycle detection

A directed depth-first search checks cycles among `DERIVED_FROM` and `DEPENDS_ON` edges. If a cycle exists, the graph is rejected with a bounded cycle witness path. This prevents circular derivation/dependency chains from being silently represented as acyclic provenance. Other relation types are excluded from this particular cycle rule because contradiction, support and verification relations can legitimately form reciprocal or cyclic discussion structures.

## 6. Deterministic fingerprint

The complete graph envelope is canonicalized recursively: associative keys are sorted lexicographically, list order is preserved, scalar types are preserved, and JSON uses unescaped Unicode/slashes plus `JSON_PRESERVE_ZERO_FRACTION`. SHA-256 fingerprints the canonical graph. Reordering associative keys does not change the fingerprint; reordering evidence, claims or relations does. The fingerprint is not a signature, trusted timestamp or source-authenticity proof.

## 7. API example

```php
$engine = new ResearchEvidenceClaimProvenanceEngine();
$report = $engine->analyze($evidence, $claims, $relations);
```

All IDs and relation directions must be explicit in caller input. The API example is illustrative and has not been runtime-tested in this publication.

## 8. Validation and output

The engine checks list shape, record types, unique IDs, allowed evidence and epistemic types, required descriptions/statements, optional digest format, relation type, relation ID uniqueness, endpoint existence, direction of support/refutation, self-relations and derivation/dependency cycles. Invalid graphs return `INVALID_INPUT` or `INVALID_GRAPH` with structured issue codes and paths. Valid graphs return `GRAPH_ANALYZED`, deterministic fingerprint, counts and per-claim structural assessments.

## 9. Statuses

| Status | Meaning |
|---|---|
| GRAPH_ANALYZED | Graph passed structural checks and assessments were generated |
| INVALID_INPUT | Top-level collections are not lists |
| INVALID_GRAPH | One or more node/relation/provenance checks failed |

## 10. Explicit epistemic boundaries

The component preserves supplied distinctions but does not infer that a document is reliable, that an observation is accurate, that an experiment is reproducible, or that a human review is correct. It does not collapse reported, observed, derived, hypothetical and reviewed claims into a generic fact class. A later evidence-quality subsystem may attach explicit methodology assessments, but those assessments must themselves carry provenance and must not overwrite original records.

## 11. Procedures AL18627.01–AL18627.40

01. Require evidence list. 02. Require claims list. 03. Require relation list. 04. Validate evidence record shape. 05. Validate evidence ID. 06. Reject duplicate evidence ID. 07. Validate evidence type. 08. Validate evidence description. 09. Validate optional artifact digest format. 10. Validate claim record shape. 11. Validate claim ID. 12. Reject duplicate claim ID. 13. Validate claim statement. 14. Validate explicit epistemic state. 15. Validate relation record shape. 16. Validate relation ID. 17. Reject duplicate relation ID. 18. Validate relation type. 19. Validate endpoint types and existence. 20. Reject self-relations. 21. Require evidence-to-claim SUPPORTS direction. 22. Require evidence-to-claim REFUTES direction. 23. Build derivation adjacency. 24. Build dependency adjacency. 25. Detect derivation/dependency cycles. 26. Return cycle witness. 27. Count support links. 28. Count refutation links. 29. Derive structural assessment only. 30. Preserve caller epistemic state. 31. Preserve evidence and claim identifiers. 32. Preserve relation IDs. 33. Canonicalize associative keys. 34. Preserve list order. 35. Preserve scalar JSON types. 36. Calculate graph fingerprint. 37. Reject non-serializable graph. 38. Avoid source-quality scoring. 39. Avoid automatic fact promotion. 40. Emit explicit provenance diagnostics.

## 12. Invariants INV18627-01–INV18627-40

01. Evidence and claims are distinct node types. 02. Evidence IDs are non-empty. 03. Claim IDs are non-empty. 04. Evidence IDs are unique. 05. Claim IDs are unique. 06. Relation IDs are unique. 07. Evidence types belong to the allowlist. 08. Epistemic states belong to the allowlist. 09. Evidence descriptions are non-empty. 10. Claim statements are non-empty. 11. Optional artifact digests are format-checked. 12. Relation types belong to the allowlist. 13. Every relation endpoint exists. 14. Self-relations are invalid. 15. SUPPORTS originates at evidence. 16. SUPPORTS terminates at claim. 17. REFUTES originates at evidence. 18. REFUTES terminates at claim. 19. Relation direction is retained. 20. Derivation edges are directed. 21. Dependency edges are directed. 22. Derivation/dependency cycles are rejected. 23. Cycle witness is reported. 24. Support count reflects explicit links only. 25. Refutation count reflects explicit links only. 26. Structural labels are not truth labels. 27. Link count is not confidence. 28. Evidence quality is not scored. 29. Independence is not inferred. 30. Original epistemic state is preserved. 31. Hypotheses are not promoted to facts. 32. Contradictions remain explicit relations. 33. Verification links remain explicit relations. 34. Associative keys are canonicalized. 35. List order is preserved. 36. Scalar types are preserved. 37. Fingerprint is deterministic for canonical-equivalent maps. 38. Fingerprint is not an authenticity signature. 39. Invalid graphs return structured issues. 40. Valid output explicitly denies truth establishment.

## 13. Test scenarios T18627-01–T18627-40

01. Non-list evidence rejected. 02. Non-list claims rejected. 03. Non-list relations rejected. 04. Non-array evidence record rejected. 05. Empty evidence ID rejected. 06. Duplicate evidence ID rejected. 07. Unknown evidence type rejected. 08. Empty evidence description rejected. 09. Malformed artifact digest rejected. 10. Non-array claim rejected. 11. Empty claim ID rejected. 12. Duplicate claim ID rejected. 13. Empty claim statement rejected. 14. Unknown epistemic state rejected. 15. Non-array relation rejected. 16. Empty relation ID rejected. 17. Duplicate relation ID rejected. 18. Unknown relation type rejected. 19. Unknown relation endpoint rejected. 20. Self-relation rejected. 21. Claim-to-evidence SUPPORTS rejected. 22. Claim-to-evidence REFUTES rejected. 23. Acyclic DERIVED_FROM graph accepted. 24. Acyclic DEPENDS_ON graph accepted. 25. Two-node derivation cycle rejected. 26. Multi-node dependency cycle rejected. 27. Cycle witness identifies repeated node. 28. Support link count is exact. 29. Refutation link count is exact. 30. Mixed links produce CONTESTED. 31. Support-only links produce HAS_SUPPORT_LINKS. 32. Refutation-only links produce HAS_REFUTATION_LINKS. 33. No links produce NO_EVIDENCE_LINKS. 34. Original epistemic state remains unchanged. 35. Reordered associative keys preserve fingerprint. 36. Reordered node list changes fingerprint. 37. Reordered relation list changes fingerprint. 38. Non-serializable graph is rejected. 39. No truth or confidence claim appears in output. 40. Hypothesis remains a hypothesis.

## 14. Complexity

Let V be evidence plus claim node count and R relation count. Validation and relation indexing are O(V+R) expected. Cycle detection over derivation/dependency edges is O(V+R) expected. Canonical fingerprinting is O(S log K) in a conservative bound for serialized input size S and associative key counts K, with O(S) additional memory. Assessment generation is O(number of claims + support/refutation relations).

## 15. Acceptance and maturity

Acceptance requires manual review of node typing, relation direction, endpoint resolution, cycle semantics, structural assessment, deterministic fingerprinting, preservation of epistemic state and non-claims. PHP lint, tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.27 remains L1.

**Conclusion:** AL-186.27 makes the provenance of research claims explicit and inspectable. It records how claims are connected to evidence without confusing graph connectivity with scientific proof.
