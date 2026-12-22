# AL-AR04-265 — Decomposition of Reviewer Disagreement and Research Intake for AL-123

**Identifier:** AL-AR04-265  
**Level:** L1 architecture plus deterministic PHP integration component.  
**Status:** implementation authored; preflight harness NOT RUN; EXP-141 NOT_STARTED.  
**Parent:** AL-AR04-264 append-only AL-231 matrix memory and pairwise review history.  
**Owners reused:** AL-231 (reviewer-coded matrix), AL-264 (immutable matrix and review history), AL-123 (active experimental design), AL-130 (structured discrepancy diagnosis), AL-131 (hypothesis synthesis; not invoked by this component).  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-265 converts an immutable AL-231 matrix plus its complete AL-264 pairwise review history into a deterministic research-intake packet. It identifies exactly where reviewer coding or pairwise positions diverge, preserves the evidence and provenance needed to investigate those divergences, and prepares a typed handoff for AL-123.

It does **not** decide which reviewer is correct, interpret free-text rationales, compute a majority, rank hypotheses, infer truth, synthesize new scientific mechanisms, select an experiment, authorize an intervention, execute a protocol, or promote knowledge.

The packet is an intake object, not an experiment plan and not a scientific verdict.

## 2. Existing ownership and reuse

1. AL-231 remains the owner of the Analysis of Competing Hypotheses matrix and its deterministic cell coding.
2. AL-264 remains the owner of immutable matrix persistence, version-pinned evidence, pairwise review-case projection, and append-only review events.
3. AL-265 reads AL-264's verified matrix snapshot and review history. It does not create another matrix, review ledger, hypothesis store, or evidence registry.
4. AL-123 remains the owner of prediction mapping, candidate experiment generation, discriminability checks, model adequacy, robust ranking, safety gate, and protocol formation.
5. AL-130 remains the owner of structured diagnosis for residual, measurement, action, regime, parameter, and model discrepancies. A reviewer disagreement is not automatically an AL-130 fault episode.
6. AL-131 remains a separate hypothesis-synthesis owner. The current PHP implementation contains a placeholder heuristic; AL-265 does not call it or treat its output as validated scientific synthesis.
7. AL-129 reference fixtures provide bounded examples of discriminating action selection and information criteria. They do not constitute a generic production AL-123 runtime and are not invoked here.

## 3. Inputs and integrity requirements

Required:
- matrix ID and exact matrix version;
- an existing matrix retrievable through `AL231MatrixMemoryBridge::readVerifiedSnapshot`;
- all pairwise case IDs expected for that matrix;
- a persisted AL-264 review history for each pairwise case.

The matrix snapshot must already pass AL-264's report envelope, canonical content hash, hypothesis-version, evidence-version, cell-coverage, and relation-assignment checks. Each pairwise case is additionally read through `AL231MatrixTemporalReviewBridge::readVerifiedPairwiseCase`, which verifies the case content digest, exact parent matrix identity/version, pairwise case ID derivation, both immutable hypothesis snapshot hashes/content, and exact evidence scope before the event history is consumed.

The compiler derives expected pairwise IDs from the exact matrix ID, matrix version, and ordered hypothesis IDs. It requires the caller's case-ID list to be unique and to cover the complete expected set. Reading each history delegates existence and event-hash verification to the existing AL-264 review bridge.

Optional AL-123 context may be supplied, but the compiler never invents missing inputs. Required AL-123 intake fields are:
1. `research_goal`;
2. `model_predictions`;
3. `available_experiment_candidates`;
4. `measurement_and_selection_mechanisms`;
5. `measurement_units_and_timebase`;
6. `outcome_space`;
7. `resource_budget`;
8. `safety_and_authority_constraints`;
9. `predeclared_quality_criteria`;
10. `context_and_applicability`.

An explicit structured value such as `['status' => 'UNKNOWN', 'reason' => 'not characterized']` is information; an absent or empty value is a missing input. The compiler does not convert UNKNOWN to a safe default.

## 4. Disagreement taxonomy

AL-265 emits separate issue records. It does not merge them into a single score.

| Issue type | Meaning | Permitted next question |
|---|---|---|
| `RELATION_CODING_DISAGREEMENT` | Multiple relation labels exist in one evidence × hypothesis cell | Which operational coding rule and evidence feature explain the different labels? |
| `DIAGNOSTICITY_CODING_DISAGREEMENT` | Reviewers assign different diagnosticity levels | Which predeclared diagnosticity criterion explains the difference? |
| `PAIRWISE_REVIEW_POSITION_DIVERGENCE` | Append-only review events express opposing positions within one pair | Which prediction, assumption, scope, evidence subset, or falsifier explains the divergence? |
| `MISSING_MATRIX_CODING` | No relation assignment exists for a cell | Is the observation available and measurable, and why is coding absent? |
| `UNKNOWN_MATRIX_CODING` | A cell contains an explicit unknown relation | Which missing information or measurement limitation remains? |
| `EVIDENCE_VERIFICATION_INCOMPLETE` | Evidence status is not VERIFIED | Which provenance, integrity, calibration, or independent verification is missing? |
| `HYPOTHESIS_NOT_OPERATIONALIZED` | Predictions or falsifiers are incomplete | Which observable prediction and falsification condition must be specified? |
| `REVIEWER_REQUESTED_MORE_EVIDENCE` | A reviewer explicitly requested more evidence | Which additional observation and competing outcomes are required? |
| `PAIRWISE_REVIEW_DEFERRED` | A review event was deferred | Which prerequisite blocks review? |
| `PAIRWISE_REVIEW_NOT_YET_RECORDED` | A pairwise case has no review events | Is independent review required and under which qualification/evidence scope? |

### 4.1 Position mapping

For a pair (L, R), the following event semantics are normalized only to the pair side:
- SUPPORTS L → LEFT position;
- CHALLENGES L → RIGHT position;
- SUPPORTS R → RIGHT position;
- CHALLENGES R → LEFT position.

If both sides occur in the append-only history, AL-265 emits `PAIRWISE_REVIEW_POSITION_DIVERGENCE`. This is not a vote count, reviewer ranking, consensus estimate, or proof that the events are logically incompatible: evidence subsets, assumptions, and contexts may differ. All original events remain in the packet.

### 4.2 Diagnosticity and rationale

Diagnosticity labels are compared as explicit categorical values; no numerical ordering is inferred. Free-text rationale is preserved byte-for-byte as an opaque reviewer statement. AL-265 does not use keyword matching, sentiment analysis, or semantic inference to decide what the reviewer meant.

## 5. Output contract

`ithink.al231-disagreement-research-intake/1` contains:
- exact source matrix identity, version, status, evidence references, and declared source-independence groups;
- versioned hypothesis snapshots;
- complete evidence records, including review status, observation state, provenance, source-independence group, and observation time;
- all reviewer-coded relations with coder identity, rationale, diagnosticity, and assumptions;
- exact pairwise case IDs;
- every append-only review event with event digest, reviewer reference, decision, subject, rationale, evidence references, and timestamp;
- deterministic disagreement issue IDs and structured details;
- research questions mapped to issue families;
- the AL-123 intake packet, provided context, and explicit missing-input list;
- epistemic boundaries;
- canonical SHA-256 packet digest.

The packet digest detects changes relative to the packet content used to compute it. It is not a digital signature, producer authentication, reviewer authentication, or independent attestation.

## 6. AL-123 handoff semantics

The compiler emits one of:
- `BLOCKED_MISSING_INPUTS` — one or more required AL-123 inputs are absent;
- `READY_FOR_AL123_REVIEW` — all required intake fields have explicit non-empty values.

Both states have `execution_status = AL123_NOT_INVOKED`. READY means only that the packet has the required declared inputs for review by the AL-123 owner; it does not mean the inputs are valid, sufficient, safe, calibrated, or accepted.

The packet explicitly points to:
- AL-123-02 for pairwise prediction mapping;
- AL-123-03 for experiment candidate generation;
- AL-123-04 for discriminability;
- AL-123-06 for model adequacy and misspecification;
- AL-123-07 for robust ranking;
- AL-123-08 for safety, reversibility, and authority gates.

AL-265 does not implement these procedures. In particular, it does not select an experiment from the current AL-129 C++ fixture.

## 7. Failure behavior

- Missing or invalid parent matrix: fail closed.
- Matrix version mismatch: fail closed.
- Missing, duplicated, foreign, or incomplete pairwise case IDs: fail closed.
- Missing pairwise case or invalid review-history digest: fail closed through the existing review repository.
- Unknown or missing cell data: preserve as an issue; never coerce to NEUTRAL.
- Unverified evidence: preserve its status; do not upgrade.
- Incomplete predictions/falsifiers: preserve and report missing operationalization.
- Missing AL-123 inputs: produce an explicit blocked intake packet; do not fill by inference.
- Conflicting reviewer positions: preserve both; do not average, vote, or choose.
- No unresolved disagreement detected: ask whether the hypotheses still make distinct, testable predictions; do not claim consensus.

## 8. Forty implementation procedures

1. Validate matrix ID as non-empty text.
2. Validate matrix version as non-empty text.
3. Read the matrix through the verified AL-264 memory bridge.
4. Reject a missing snapshot.
5. Require AL-231 analysis identity.
6. Require exact matrix-version equality.
7. Require the no-winner decision boundary.
8. Read the canonical hypothesis list.
9. Derive pairwise case IDs from matrix identity and ordered hypothesis IDs.
10. Validate the supplied case-ID collection as a list.
11. Reject blank case IDs.
12. Reject duplicate case IDs.
13. Require exact set equality between supplied and expected pairwise IDs.
14. Read and verify every persisted pairwise case against its exact AL-231 parent matrix.
15. Verify both hypothesis snapshot digests and evidence scope.
16. Read every pairwise history through AL-264.
17. Rely on repository-level event digest verification.
16. Preserve every review event separately.
17. Map SUPPORTS/CHALLENGES events to the exact left/right pair position.
18. Detect positions recorded on both sides without computing a vote.
19. Emit an issue for a pair with no review events.
20. Preserve NEEDS_MORE_EVIDENCE events as explicit requests.
21. Preserve DEFERRED events as unresolved prerequisites.
22. Convert AL-231 relation-coding disagreements into issue records.
23. Convert missing matrix cells into issue records.
24. Convert unknown matrix cells into issue records.
25. Compare diagnosticity labels within each cell as categorical values.
26. Preserve all evidence records and their exact versioned IDs.
27. Preserve evidence review status without promotion.
28. Preserve provenance and source-independence groups.
29. Preserve every reviewer-coded relation and its coder reference.
30. Preserve rationale as opaque text.
31. Detect hypotheses without operationalized predictions/falsifiers.
32. Generate a research question for each present issue family.
33. Generate pairwise prediction requirements from exact hypothesis snapshots.
34. Validate AL-123 context fields only for explicit non-empty presence.
35. List every missing AL-123 required input.
36. Mark the handoff blocked when any required input is missing.
37. Mark the handoff ready for review only when all required inputs are present.
38. Keep AL-123 invocation status explicitly NOT_INVOKED.
39. Keep authorization, execution, promotion, and World Model mutation false.
40. Canonicalize the complete packet and compute its SHA-256 digest.

## 9. Forty invariants

1. AL-265 reads only a verified AL-264 matrix snapshot.
2. Matrix ID is never inferred from a filename or caller display label.
3. Matrix version is exact and immutable.
4. The parent analysis contract remains AL-231.
5. The no-winner boundary is preserved.
6. Hypothesis IDs are not rewritten.
7. Hypothesis versions are not coerced into new versions.
8. Hypothesis statements are preserved.
9. Hypothesis scopes are preserved.
10. Predictions are preserved without semantic rewriting.
11. Falsifiers are preserved without semantic rewriting.
12. Evidence IDs retain their exact version pins.
13. Evidence provenance is preserved.
14. Source-independence groups are not interpreted as proof of independence.
15. Evidence status is never upgraded.
16. Observation state is never inferred from missingness.
17. Every expected pairwise case is required.
18. No duplicate pairwise case ID is accepted.
19. Pairwise review histories are read from the existing append-only repository.
20. Event digests must pass the existing repository check.
21. Reviewer references remain opaque.
22. Reviewer authentication is not claimed.
23. Every review event remains separately represented.
24. Reviewer decisions are never averaged.
25. No majority or consensus is computed.
26. Pairwise divergence is not a global matrix verdict.
27. Relation disagreement is distinct from diagnosticity disagreement.
28. Diagnosticity categories are not assigned invented numeric weights.
29. Rationale text is not semantically interpreted.
30. Missing coding is not converted to neutral coding.
31. UNKNOWN is not converted to NEUTRAL.
32. NOT_APPLICABLE is not converted to support or contradiction.
33. A reviewer request for more evidence remains an explicit request.
34. Missing AL-123 inputs are not fabricated.
35. READY_FOR_AL123_REVIEW is not an AL-123 execution result.
36. AL-123 is not invoked by the compiler.
37. No experiment is selected.
38. No protocol is registered or locked.
39. No action is authorized or executed.
40. No hypothesis is promoted and no World Model state is changed.

## 10. Forty validation scenarios

1. Valid matrix snapshot is accepted.
2. Unknown matrix ID is rejected.
3. Unknown matrix version is rejected.
4. Mismatched matrix version is rejected.
5. Non-AL-231 parent report is rejected.
6. Parent report with a winner decision is rejected.
7. Missing pairwise case list is rejected.
8. Partial pairwise case set is rejected.
9. Duplicate pairwise case ID is rejected.
10. Foreign pairwise case ID is rejected.
11. Missing persisted pairwise case is rejected.
12. Review history with invalid content hash is rejected by the repository.
13. Empty review history is reported as not yet reviewed.
14. SUPPORTS left and SUPPORTS right produce a divergence issue.
15. SUPPORTS left and CHALLENGES left produce a divergence issue.
16. CHALLENGES right maps to the left-side position.
17. NEEDS_MORE_EVIDENCE is preserved.
18. DEFERRED is preserved.
19. WITHDRAWN remains in raw review history without becoming a vote.
20. Multiple reviewers remain separate.
21. Multiple events from one reviewer remain separate.
22. Relation coding disagreement is surfaced.
23. Diagnosticity disagreement is surfaced independently.
24. Different rationale text is preserved without semantic classification.
25. Missing matrix cell is surfaced.
26. UNKNOWN matrix cell is surfaced.
27. Unverified evidence remains unverified.
28. Evidence provenance remains version-pinned.
29. Source-independence groups are preserved.
30. Non-operationalized hypothesis is surfaced.
31. Pairwise prediction requirements preserve both versions.
32. Empty AL-123 context lists all ten required inputs.
33. One missing AL-123 field blocks the handoff.
34. Explicit UNKNOWN measurement model is accepted as an explicit unknown, not as a known model.
35. Complete explicit context yields READY_FOR_AL123_REVIEW.
36. READY does not change AL123_NOT_INVOKED.
37. No experiment selection is emitted.
38. No authorization or execution is emitted.
39. Repeated compilation over identical immutable inputs yields the same packet digest.
40. Packet changes alter the digest and require a new packet version at the caller's persistence boundary.

## 11. Metrics and audit signals

The packet exposes counts that consumers may derive without changing source records:
- issue count by issue type;
- number of matrix relation disagreements;
- number of diagnosticity disagreements;
- number of pairwise review cases with no events;
- number of pairwise review cases with divergent positions;
- number of NEEDS_MORE_EVIDENCE and DEFERRED events;
- count of missing AL-123 inputs;
- count of hypotheses lacking operationalization.

These are coverage and workload indicators, not confidence, truth, reviewer quality, or hypothesis probability.

## 12. Implementation and validation status

Implementation:
- `AGI_php/src/Memory/AL231DisagreementResearchIntakeCompiler.php`
- `AGI_php/tests/al265_disagreement_research_intake.php`

The harness contains 40 authored assertions (36 direct checks and 4 rejection scenarios). It has NOT RUN. PHP lint has NOT RUN. EXP-141 is NOT_STARTED. No GitHub Actions/CI was invoked. No production experiment was executed.
