# AL-AR04-264 — Append-Only AL-231 Matrix Memory and Pairwise Review Bridge

**Identifier:** AL-AR04-264  
**Primary component:** `IThink\AgiPhp\Memory\AL231MatrixMemoryBridge`  
**Review component:** `IThink\AgiPhp\Memory\AL231MatrixTemporalReviewBridge`  
**Existing persistence:** `HypothesisMemoryRepository` (schema 007) and `TemporalHypothesisComparisonSqliteRepository`  
**Parent:** AL-AR04-263  
**Maturity:** L1 — implementation and 40 preflight assertions authored; NOT RUN.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-264 persists the complete deterministic AL-231 competing-hypothesis matrix in the existing append-only hypothesis memory and connects pairwise human review to the existing append-only temporal review workflow.

AL-264 does not create a second evidence registry, hypothesis store, matrix database, review-event ledger or SQL migration. It is an integration bridge over existing storage contracts.

The bridge preserves the complete report, every matrix cell, every reviewer assignment, every relation rationale, every coder identity, source lineage, contradictions, unknowns, missing coding and the original no-winner boundary.

## 2. Existing components reused

### 2.1 Hypothesis/evidence/matrix memory

`HypothesisMemoryRepository` already provides:
- immutable hypothesis versions and a mutable current-head pointer;
- immutable evidence records;
- immutable hypothesis/evidence links;
- immutable complete AL-231 matrix snapshots;
- one persisted row per matrix cell;
- append-only event records with payload hashes;
- optimistic concurrency for hypothesis revision;
- readback of historical hypothesis versions and matrix snapshots.

AL-264 uses the existing methods `getHypothesis()`, `getEvidence()`, `storeMatrixSnapshot()`, and `getMatrixSnapshot()`. It does not write directly to PDO or bypass repository validation.

### 2.2 Temporal human review

`TemporalHypothesisComparisonSqliteRepository` and `TemporalHypothesisReviewWorkflow` already provide:
- immutable pairwise comparison records;
- immutable exact hypothesis snapshots;
- append-only human evaluation events;
- idempotent evaluation IDs;
- separate reviewer references, decisions, rationales and evidence references;
- readback with content-hash verification.

AL-264 projects an N-hypothesis AL-231 matrix into all unordered hypothesis pairs and uses this existing pairwise review workflow. It does not create a parallel reviewer-decision table.

## 3. Version and identity bridge

### 3.1 Hypothesis identity

AL-231 reports hypothesis versions as strings. The current `HypothesisMemoryRepository` stores positive integer version numbers.

AL-264 therefore accepts only canonical positive decimal strings (for example `"1"`, `"12"`) that map exactly to an existing integer version. It rejects nonnumeric versions, zero, negative values, leading-zero aliases and integer overflow. It never silently maps an unknown version to the current head.

Before persistence, the bridge retrieves the exact historical hypothesis version and checks:
- stable hypothesis ID;
- statement;
- scope;
- assumptions;
- predictions;
- falsifiers.

The report cannot overwrite or revise the hypothesis snapshot. A mismatch fails closed.

### 3.2 Evidence identity

AL-261 uses canonical evidence references of the form `evidence_id@version`. AL-231 uses an evidence `id`.

AL-263 supplies the exact canonical reference as the AL-231 evidence ID. AL-264 requires that exact reference to exist in the AL-261 canonical evidence bundle and in the existing `HypothesisMemoryRepository` evidence store.

The bridge verifies:
- AL-261 `evidence_status` equals AL-231 `review_status`;
- AL-261 `provenance_ref` equals AL-231 `source_ref`;
- AL-261 `source_independence_group` equals AL-231's group;
- the existing memory record has the same description, review status, observation state, provenance and source-independence group.

No missing evidence record is auto-created. This avoids silently duplicating or fabricating an evidence record. The upstream ingestion process must first register the exact version-pinned evidence reference in the existing memory repository.

The version string itself is retained in the evidence ID. The bridge never upgrades an old reference to a latest version.

## 4. Immutable matrix persistence

The preferred end-to-end entry point is `persistFromClaimAssessment(matrixId, claimAssessment, actor)`. It verifies the complete AL-261 report's canonical `report_sha256` before reading any embedded artifact. It extracts exactly one `competing_explanations_and_falsifiers` dimension from the AL-261 report, requires provider identity `AL-AR04-231@1.0.0`, requires the normalized `algorithm_artifacts.al231_matrix_report`, and obtains the canonical evidence bundle from the same AL-261 report. It also checks that AL-261 did not claim established truth, knowledge promotion, authorization or execution.

AL-261's normalizer retains the complete AL-231 report only after validating its identity, version, list-shaped report envelope, and no-winner/no-authorization boundary. Invalid artifacts downgrade the dimension to `INDETERMINATE` and are not retained. The AL-261 SHA-256 digest detects content changes relative to the supplied digest; it is not a digital signature, producer authentication or independent attestation of the AL-261 report.

The lower-level `persistSnapshot(matrixId, report, canonicalEvidenceBundle, actor)` remains available for explicit internal integration and performs these steps:

1. Validate the AL-231 report envelope and analysis version.
2. Require `execution_authorized=false`, `decision=NO_HYPOTHESIS_SELECTED`, `ranking=null`, and `probabilities=null`.
3. Validate complete hypothesis, evidence and matrix arrays.
4. Index canonical evidence by exact `evidence_id@version`.
5. Reject duplicate canonical references.
6. Verify every report hypothesis against the exact historical memory version.
7. Verify every report evidence item against both AL-261 and the existing memory record.
8. Compute the repository's canonical JSON SHA-256 digest.
9. If the exact matrix ID/version already exists, accept only byte-equivalent canonical content.
10. Otherwise call the existing `storeMatrixSnapshot()`.
11. Read the snapshot back through `getMatrixSnapshot()`.
12. Verify the persisted content hash and all matrix cells.
13. Return the complete report, cells, hash and bounded persistence status.

### 4.1 Idempotency and collision handling

- First successful write: `PERSISTED`.
- Exact repeated write: `ALREADY_PERSISTED_IDENTICALLY`.
- Same matrix ID/version with different canonical content: reject with `AL264_IMMUTABLE_SNAPSHOT_ID_COLLISION_OR_CONTENT_HASH_MISMATCH`.
- Concurrent identical insert: read back and accept only if the hash is identical.
- A database failure without a matching stored snapshot is propagated.

An identical retry does not append another matrix event.

### 4.2 Read and restoration semantics

`readVerifiedSnapshot()` is a read-only historical retrieval operation. It verifies the stored report's canonical hash and returns the persisted cell rows.

It does not rewind a current head, rewrite a snapshot, reconstruct missing history or rerun AL-231. Re-analysis is a separate explicitly versioned computation and must produce a new matrix version if its content differs.

## 5. Pairwise human review projection

A matrix containing N hypotheses yields exactly `N*(N-1)/2` pairwise review cases.

Each pairwise comparison contains:
- deterministic comparison ID derived from parent matrix ID/version and ordered hypothesis IDs;
- exact left and right hypothesis snapshots;
- SHA-256 digests of both snapshots;
- parent AL-231 matrix ID and version;
- the exact evidence references present in the parent matrix;
- explicit scope marker `PAIRWISE_ONLY_NOT_GLOBAL_MATRIX_VERDICT`.

The existing temporal comparison repository enforces immutable comparison/snapshot records and idempotent registration.

### 5.1 Human decision events

The bridge delegates decisions to `TemporalHypothesisReviewWorkflow`. Each event preserves:
- evaluation ID;
- reviewer reference;
- decision (`SUPPORTS`, `CHALLENGES`, `NEEDS_MORE_EVIDENCE`, `DEFERRED`, `WITHDRAWN`);
- subject hypothesis, where required;
- rationale;
- exact evidence references;
- offset-aware timestamp;
- repository-computed SHA-256 digest.

The bridge additionally requires every cited evidence reference to belong to the parent matrix.

Different reviewers' conflicting decisions remain separate events. They are never averaged, merged or used to select a winner.

### 5.2 Pairwise boundary

For N greater than two, a decision applies only to its exact pairwise case. It is not a global assessment of the entire N-hypothesis matrix. The set of pairwise decisions does not automatically create a ranking, score, probability, consensus or final verdict.

The existing workflow records reviewer references but explicitly does not authenticate reviewers. Cryptographic identity, role authorization, credential revocation and signature verification remain external trust responsibilities.

## 6. No new SQL schema

AL-264 introduces no migration and no new SQL table.

It reuses:
- `database/schema/007_hypothesis_evidence_memory.sql` through `HypothesisMemoryRepository`;
- `AGI_php/knowledge/mir_web/schema/temporal_hypothesis_comparison.sql` through the existing temporal comparison repository.

The second schema is installed only where an operator has explicitly approved it. The AL-264 test harness installs both existing schemas into an isolated in-memory SQLite database. This is not a production migration.

## 7. Forty procedures

1. **AL264.01 Assessment/report integrity:** verify the AL-261 report schema and digest when using the end-to-end entry point, then require the AL-231 analysis contract.
2. **AL264.02 Report version:** require the supported analyzer version.
3. **AL264.03 Matrix identity:** require a non-empty matrix ID and matrix version.
4. **AL264.04 Epistemic boundary:** require no authorization, no ranking, no probabilities and no selected winner.
5. **AL264.05 Report structure:** require list-shaped hypotheses, evidence and matrix.
6. **AL264.06 Canonical evidence index:** index the AL-261 evidence bundle by exact ID/version.
7. **AL264.07 Duplicate evidence rejection:** reject duplicate canonical references.
8. **AL264.08 Hypothesis version syntax:** accept only positive canonical decimal version strings.
9. **AL264.09 Hypothesis history lookup:** load the exact historical version, not the current head by default.
10. **AL264.10 Hypothesis identity check:** verify the stable hypothesis ID.
11. **AL264.11 Hypothesis statement check:** verify exact statement equality.
12. **AL264.12 Hypothesis scope check:** verify exact scope equality.
13. **AL264.13 Hypothesis assumptions check:** verify exact assumptions equality.
14. **AL264.14 Prediction check:** verify exact predictions equality.
15. **AL264.15 Falsifier check:** verify exact falsifiers equality.
16. **AL264.16 Evidence version check:** require the exact canonical evidence reference.
17. **AL264.17 Evidence authority check:** verify evidence status against AL-261.
18. **AL264.18 Provenance check:** verify source provenance reference.
19. **AL264.19 Independence check:** verify declared source-independence group.
20. **AL264.20 Existing evidence lookup:** require the exact version-pinned memory record.
21. **AL264.21 Evidence description check:** verify the persisted description.
22. **AL264.22 Observation check:** verify the persisted observation state.
23. **AL264.23 Evidence metadata check:** verify persisted status, provenance and independence.
24. **AL264.24 Canonical digest:** hash the complete report using repository canonical JSON.
25. **AL264.25 Existing snapshot lookup:** check matrix ID/version before insert.
26. **AL264.26 Identical retry:** return idempotent success only for identical content.
27. **AL264.27 Collision rejection:** reject different content under the same matrix identity.
28. **AL264.28 Atomic snapshot storage:** delegate complete report/cell insertion to existing repository.
29. **AL264.29 Race recovery:** reread after a concurrent insert and compare the hash.
30. **AL264.30 Readback:** load the stored snapshot through the repository.
31. **AL264.31 Hash verification:** verify the stored report hash.
32. **AL264.32 Cell verification:** preserve all matrix cells and assignments.
33. **AL264.33 Pair enumeration:** generate every unordered hypothesis pair.
34. **AL264.34 Pair identity:** derive stable IDs from parent matrix and pair identities.
35. **AL264.35 Snapshot fingerprint:** hash each exact pairwise hypothesis snapshot.
36. **AL264.36 Existing workflow registration:** delegate immutable comparison registration.
37. **AL264.37 Evidence scope:** constrain reviewer citations to parent matrix evidence references.
38. **AL264.38 Decision append:** delegate separate human decisions to existing review workflow.
39. **AL264.39 Decision history:** read the append-only review event history.
40. **AL264.40 No promotion:** never mutate hypotheses, select winners, authorize experiments or promote knowledge.

## 8. Forty invariants

- **INV264-01** AL-231 remains the sole owner of matrix analysis.
- **INV264-02** AL-264 is persistence/review integration, not a second analyzer.
- **INV264-03** The complete AL-231 report is persisted.
- **INV264-04** The matrix version is never rewritten.
- **INV264-05** The AL-261 report digest and the AL-231 report's epistemic boundary are verified before persistence.
- **INV264-06** Every hypothesis points to an existing exact memory version.
- **INV264-07** A nonnumeric hypothesis version is rejected.
- **INV264-08** An unknown historical hypothesis version is rejected.
- **INV264-09** The current hypothesis head is never substituted for a requested historical version.
- **INV264-10** Hypothesis statement is immutable within the snapshot.
- **INV264-11** Hypothesis scope is immutable within the snapshot.
- **INV264-12** Hypothesis assumptions are immutable within the snapshot.
- **INV264-13** Predictions are immutable within the snapshot.
- **INV264-14** Falsifiers are immutable within the snapshot.
- **INV264-15** Every evidence reference is exact ID plus version.
- **INV264-16** Unknown evidence versions are rejected.
- **INV264-17** Evidence versions are never upgraded.
- **INV264-18** Evidence status comes from the canonical AL-261 bundle.
- **INV264-19** Provenance comes from the canonical AL-261 bundle.
- **INV264-20** Source-independence metadata comes from the canonical AL-261 bundle.
- **INV264-21** Existing evidence memory must match the report.
- **INV264-22** Missing evidence is not auto-created.
- **INV264-23** All cells, including missing and unknown cells, are persisted.
- **INV264-24** All coder assignments and rationales remain intact.
- **INV264-25** Matrix snapshots are append-only.
- **INV264-26** Identical retries do not duplicate events.
- **INV264-27** Different content cannot reuse the same matrix ID/version.
- **INV264-28** Stored report hashes are verified on read.
- **INV264-29** Historical readback never rewinds current state.
- **INV264-30** No additional evidence or hypothesis registry is created.
- **INV264-31** Pairwise case identity includes the parent matrix version.
- **INV264-32** Pairwise snapshots are exact and content-hashed.
- **INV264-33** Every unordered pair is represented once per matrix version.
- **INV264-34** Pairwise review is not a global matrix verdict.
- **INV264-35** Reviewer decisions remain independent append-only events.
- **INV264-36** Conflicting reviewers are never averaged or overwritten.
- **INV264-37** Reviewer evidence references must belong to the parent matrix.
- **INV264-38** Reviewer reference is not proof of authentication.
- **INV264-39** Pairwise decisions do not alter the parent matrix or hypothesis memory.
- **INV264-40** No winner selection, probability generation, experiment execution, authorization or knowledge promotion occurs.

## 9. Forty validation scenarios

1. **T264-01** Valid AL-231 report envelope is accepted.
2. **T264-02** Wrong analysis contract is rejected.
3. **T264-03** Unsupported analyzer version is rejected.
4. **T264-04** Tampered AL-261 digest or report with authorization enabled is rejected.
5. **T264-05** Report with a selected winner is rejected.
6. **T264-06** Report with ranking or probabilities is rejected.
7. **T264-07** Missing hypothesis list is rejected.
8. **T264-08** Duplicate canonical evidence references are rejected.
9. **T264-09** Nonnumeric hypothesis version is rejected.
10. **T264-10** Unknown historical hypothesis version is rejected.
11. **T264-11** Leading-zero version alias is rejected.
12. **T264-12** Hypothesis statement mismatch is rejected.
13. **T264-13** Hypothesis scope mismatch is rejected.
14. **T264-14** Hypothesis assumptions mismatch is rejected.
15. **T264-15** Prediction mismatch is rejected.
16. **T264-16** Falsifier mismatch is rejected.
17. **T264-17** Evidence reference absent from canonical bundle is rejected.
18. **T264-18** Canonical evidence status mismatch is rejected.
19. **T264-19** Provenance mismatch is rejected.
20. **T264-20** Source-independence group mismatch is rejected.
21. **T264-21** Missing version-pinned memory evidence record is rejected.
22. **T264-22** Persisted evidence description mismatch is rejected.
23. **T264-23** Persisted observation-state mismatch is rejected.
24. **T264-24** Persisted evidence status mismatch is rejected.
25. **T264-25** First valid snapshot is stored.
26. **T264-26** All matrix cells and assignments are stored.
27. **T264-27** Exact duplicate snapshot retry is idempotent.
28. **T264-28** Identical retry appends no duplicate event.
29. **T264-29** Same matrix ID/version with changed report content is rejected.
30. **T264-30** Readback verifies the content hash.
31. **T264-31** Unknown matrix snapshot returns null.
32. **T264-32** Two hypotheses produce one pairwise review case.
33. **T264-33** Three hypotheses produce three pairwise review cases.
34. **T264-34** Pairwise case registration is idempotent.
35. **T264-35** Pairwise snapshots pin the parent matrix version.
36. **T264-36** Two independent reviewer decisions are appended separately.
37. **T264-37** Conflicting reviewer decisions remain visible.
38. **T264-38** Evidence outside the parent matrix is rejected.
39. **T264-39** A review subject outside the pair is rejected.
40. **T264-40** Review events do not promote hypotheses or alter the parent matrix.

## 10. Implementation status

Implemented:
- complete AL-231 report handoff from AL-263;
- append-only matrix persistence through the existing `HypothesisMemoryRepository`;
- exact historical hypothesis version checks;
- exact version-pinned evidence bundle and memory checks;
- canonical SHA-256 integrity verification;
- idempotent retry and collision rejection;
- verified readback of report and cells;
- N-hypothesis to N*(N-1)/2 pairwise review projection;
- append-only reviewer decision events through the existing temporal review workflow;
- reviewer evidence scope constrained to the parent matrix;
- 40 authored preflight assertions;
- no new SQL migration.

Not implemented:
- reviewer authentication, signature verification, role/credential validation or revocation;
- external signature/attestation of the AL-261 report itself; the local SHA-256 check is integrity-only;
- automated semantic extraction of reviewer assignments;
- global adjudication across all pairwise review cases;
- automatic consensus, voting, scoring, ranking or truth determination;
- automatic evidence ingestion into `HypothesisMemoryRepository`;
- replay/re-execution of the AL-231 analyzer during historical readback;
- automatic knowledge promotion or hypothesis lifecycle changes.

The existing temporal workflow stores reviewer references but does not authenticate them. A pairwise decision applies only to the exact pair and parent matrix version. A separate, explicitly authorized trust service is required before reviewer identity can be treated as authenticated.

**Validation status:** 40 assertions authored, NOT RUN. EXP-140 NOT_STARTED. PHP lint NOT RUN. Full suite NOT RUN. CI NOT RUN. No production schema migration, experiment execution, authorization or knowledge promotion.
