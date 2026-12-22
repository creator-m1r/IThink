# EXP-140 — AL-264 Append-Only Matrix Memory and Pairwise Review Bridge

**Component:** AL-AR04-264  
**Status:** NOT_STARTED  
**Harness:** `AGI_php/tests/al264_al231_append_only_matrix_memory.php`  
**Authored assertions:** 24; NOT RUN  
**Validation scenarios:** 40  
**CI:** NOT RUN; do not invoke GitHub Actions without explicit owner approval.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## Objective

Verify that AL-264 persists the complete AL-231 report and every matrix cell in the existing append-only `HypothesisMemoryRepository`, and appends human decisions through the existing temporal comparison workflow without creating a parallel registry or review ledger.

This is an integration/persistence experiment. It does not validate scientific truth, the correctness of reviewer coding, reviewer identity, or the scientific validity of the underlying analysis.

## Environment

- PHP runtime version and build.
- SQLite version and PDO SQLite driver.
- Exact repository commit SHA.
- Exact schema files installed in an isolated test database.
- AL-231 analyzer version.
- AL-263 adapter version.
- AL-264 bridge version.
- Exact command, stdout, stderr and exit code.
- Fixture and report SHA-256 digests.

Use an isolated in-memory SQLite database. The harness applies the existing memory migrations through `MemoryDatabase` and applies the already-existing temporal comparison schema to the test connection only. Do not apply a production migration.

## Focused harness coverage

The 24 authored assertions cover:
- exact historical hypothesis versions;
- exact version-pinned evidence references;
- canonical evidence status, provenance and independence;
- append-only matrix persistence and full cell readback;
- canonical AL-261 report digest verification before artifact extraction;
- report hash verification;
- idempotent retry without duplicate events;
- rejection of content collision, evidence mismatch and unknown versions;
- N-to-pairwise review case projection;
- idempotent pair registration;
- separate conflicting reviewer decisions;
- evidence scope enforcement;
- pair membership enforcement.

Harness status: authored, NOT RUN.

## Full 40-scenario validation

Use all T264 scenarios from the AL-264 architecture document. Record each result independently. Required record fields:
- scenario ID;
- commit SHA;
- runtime and SQLite versions;
- exact command;
- fixture digest;
- schema migration IDs applied in the isolated database;
- matrix ID and matrix version;
- report content hash;
- exact hypothesis ID/version references;
- exact evidence ID/version references;
- cell count and cell digest;
- pairwise comparison IDs and comparison digests;
- reviewer evaluation IDs and evaluation digests;
- stdout, stderr and exit status.

Additional fixtures:
1. Two, three and maximum supported AL-231 hypothesis counts.
2. Multiple evidence records, including VERIFIED, UNVERIFIED, DISPUTED, REJECTED and UNKNOWN.
3. Hypothesis versions with integer values at boundaries and values exceeding platform integer range.
4. Evidence version strings containing nonnumeric characters and delimiter-like content.
5. Duplicate canonical evidence references and duplicate matrix cell keys.
6. Simultaneous identical snapshot writers.
7. Same matrix identity with changed report content.
8. Corrupted report content, corrupted cell assignments and altered stored content hashes.
9. Pairwise review cases for every unordered pair in a three-hypothesis matrix.
10. Multiple reviewers with agreement, disagreement, abstention and requests for additional evidence.
11. Repeated evaluation ID with identical and conflicting payloads.
12. Reviewer evidence references that are present in another matrix but absent from the parent matrix.
13. Reviewer subjects that are not members of the selected pair.
14. Review decisions that attempt to imply global ranking, consensus or hypothesis promotion.

## Acceptance criteria

- AL-231 remains the sole matrix analyzer.
- No new evidence, hypothesis, matrix or review SQL table is created.
- Every hypothesis reference resolves to the exact historical memory version.
- Every evidence reference resolves to the exact canonical AL-261 bundle and existing memory record.
- Complete report and every matrix cell are stored.
- Identical retries are idempotent and do not duplicate events.
- Different content cannot overwrite an existing matrix ID/version.
- Readback verifies report hash and each cell's status/assignments.
- Pairwise review cases preserve exact parent matrix and hypothesis snapshots.
- Reviewer events remain separate and append-only.
- Pairwise decisions do not become a global verdict.
- No reviewer authentication is claimed.
- No experiment execution, authorization, truth determination or knowledge promotion occurs.

No GitHub Actions or CI is run as part of this plan.
