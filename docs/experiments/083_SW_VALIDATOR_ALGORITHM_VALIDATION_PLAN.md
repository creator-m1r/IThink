# EXP-083-SW-VALIDATOR — План проверки алгоритма валидации

**Specification:** AL083-SW-VALIDATOR-001  
**Data contract:** AL083-SW-DATA-001  
**Owner:** AL-AR04-083  
**Date:** 2026-12-23  
**Status:** VALIDATION_PLAN / NOT_EXECUTED  
**Maturity:** L1 documentary plan  
**Scenarios:** 46, VAL-001…VAL-046  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE  
**CI boundary:** GitHub Actions/CI requires separate explicit owner authorization.

## 1. Purpose

This plan defines future validation of the read-only AL083-SW validator algorithm. It does not implement a validator, execute test fixtures, establish cryptographic trust, prove formal correctness or authorize lifecycle actions.

## 2. Fixture and execution discipline

Every scenario requires immutable fixture IDs/digests, exact schema/policy/trust-store/validator versions, declared execution environment, command or procedure, expected/actual result, raw evidence, limitations and independent reviewer. Raw JSON bytes are required for duplicate-key tests. A parser that has already discarded duplicate members cannot serve as the raw fixture.

Allowed outcomes: PASS, FAIL, PARTIAL, BLOCKED, UNKNOWN, NOT_RUN, STALE, REVOKED, CONFLICT, NOT_APPLICABLE_WITH_REASON. All scenarios begin NOT_STARTED. No outcome is inferred from documentation.

## 3. Scenarios

### VAL-001 — Immutable request freeze
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Same request inputs produce same context digest; mutable branch movement does not change frozen commit binding.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-002 — Request scope completeness
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Missing parent ChangeRecord, package, candidate/base identity or policy binding returns BLOCKED/UNKNOWN.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-003 — Duplicate-key parser rejection
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Raw JSON with duplicate member names is rejected before materialization.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-004 — Unsupported dialect fail-closed
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Unknown schema dialect or required vocabulary is BLOCKED; no fallback to permissive parser.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-005 — Schema digest pinning
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Schema content differing from requested digest invalidates the run.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-006 — Format annotation/assertion distinction
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Validator reports actual format vocabulary/configuration; annotation-only does not masquerade as assertion.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-007 — Unknown property closure
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Undeclared properties in closed records fail structural validation.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-008 — Record parentage
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** A child record linked to a different ChangeRecord cannot satisfy package closure.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-009 — EvidenceRef digest mismatch
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Resolved content with a different digest returns FAIL and dependent checks cannot pass.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-010 — EvidenceRef version ambiguity
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Multiple authoritative objects for one ID/version return CONFLICT.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-011 — Supersession cycle detection
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** A supersedes cycle is rejected and all affected lineage remains unresolved.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-012 — Reference resource limits
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Depth/node/byte limit exhaustion returns explicit PARTIAL/BLOCKED, never silent truncation.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-013 — Repository stable identity
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Repository display name alone cannot satisfy immutable repository identity.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-014 — Commit-tree pair binding
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Commit with mismatched tree object is rejected.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-015 — Candidate ancestry validation
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Candidate not descended from declared base cannot be BOUND without explicit owner-approved exception.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-016 — Diff digest recomputation
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Digest computed for a different base/candidate pair is rejected.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-017 — Changed artifact coverage
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Any omitted changed file or object causes manifest incompleteness.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-018 — Rename/delete/binary coverage
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Renames, deletions, binary, generated, submodule and LFS entries preserve full object lineage.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-019 — Requirement bidirectional trace
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Uncovered requirement and unexplained changed artifact remain OPEN/PARTIAL.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-020 — Architecture owner closure
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Missing owner receipt or unresolved dependency cannot become no-impact.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-021 — Contribution authentication
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Display label/email without accepted authentication evidence is not AUTHENTICATED.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-022 — AI contribution and human approval
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** MODEL/TOOL/SERVICE contribution cannot satisfy HUMAN decision gate.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-023 — Identity revocation and key rotation
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Revoked identity or superseded credential cannot validate a new decision.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-024 — Verification exact candidate binding
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Check evidence from another commit/tree/diff is STALE or MISMATCH.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-025 — NOT_RUN and skipped preservation
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Missing, skipped, quarantined or NOT_RUN checks cannot be aggregated into PASS.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-026 — Flaky retry denominator
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** All attempts and denominator remain visible; retry does not erase prior failure.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-027 — Local versus CI provenance
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** LOCAL evidence cannot be represented as CI evidence.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-028 — Human decision exact scope
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Approval for candidate A or operation REVIEW cannot authorize candidate B or DEPLOY.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-029 — Authority expiry and revocation
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Expired/revoked authority blocks the requested transition.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-030 — Separation of duties
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Self-approval prohibition is enforced only from authoritative policy evidence; unknown policy returns UNKNOWN.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-031 — SBOM subject binding
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** SBOM digest for a different package does not satisfy release composition.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-032 — Build provenance authenticity levels
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Unsigned, self-asserted, signed-untrusted and verified claims remain distinct.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-033 — in-toto envelope separation
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Valid Statement structure without a trusted signature does not satisfy authenticated provenance.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-034 — SLSA level restraint
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Missing level-specific requirements never permit a SLSA level claim.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-035 — Invalidation transitive closure
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Source/policy/dependency change invalidates every dependent receipt along declared edges.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-036 — Temporal context drift
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Candidate or policy changes before final receipt emission mark the run STALE.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-037 — Mandatory gate dominance
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** No average, majority or confidence score overrides a required blocking gate.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-038 — Explanation completeness
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Every blocker includes reason code, missing evidence, owner and resolution path.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-039 — Read-only behavior
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Validation emits assessment only; no approval, merge, build, release, migration or deployment action occurs.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-040 — Deterministic replay
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Same frozen inputs, policy and validator version yield same ordered result vector and explanation digest.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-041 — Sensitive evidence redaction
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** Secrets never appear in receipts/logs; protected evidence remains reference-bound.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-042 — Single owner and identity
- **Action:** execute the validator phase and check identified by this scenario against the exact frozen fixture context.
- **Expected:** No second registry, independent validator authority or separate Cognitive Identity is created.
- **Evidence:** fixture digest, validator/policy/schema versions, execution log, typed result, explanation tree and reviewer receipt.
- **Status:** NOT_STARTED.


### VAL-043 — ValidationAssessmentReceipt structural closure
- **Action:** validate a receipt with all required context, schema/policy/validator bindings, phase receipts, check vector, invalidation state and eligibility fields; then omit each required field in separate fixtures.
- **Expected:** complete receipt shape passes; each omission fails; unsupported result/eligibility enum fails.
- **Evidence:** fixture digests, pinned schema digest, structural validator output and reviewer receipt.
- **Status:** NOT_STARTED.

### VAL-044 — CheckResult and PhaseReceipt consistency
- **Action:** compare phase check IDs with actual CheckResult IDs; test duplicate IDs, missing check results and contradictory phase outcomes.
- **Expected:** duplicate/unresolved references and contradictions remain explicit semantic errors; no automatic PASS projection.
- **Evidence:** check graph, fixture digests and semantic discrepancy report.
- **Status:** NOT_STARTED.

### VAL-045 — Explanation graph integrity
- **Action:** validate parentNodeId references, unique node IDs, display ordering and forbidden cycles in explanation nodes.
- **Expected:** missing parents, duplicate IDs and cycles fail semantic validation; a valid acyclic graph remains traceable from conclusion to evidence.
- **Evidence:** graph fixtures, cycle report and explanation traversal.
- **Status:** NOT_STARTED.

### VAL-046 — Blocker ownership and waiver authority
- **Action:** evaluate blockers with identified/unknown owner, required evidence and WAIVED_BY_AUTHORIZED_OWNER state with/without a valid authority-bound waiver.
- **Expected:** text-only waiver cannot resolve a blocker; missing owner or invalid waiver remains OPEN/UNKNOWN/BLOCKED.
- **Evidence:** authority grant reference, waiver receipt, blocker state and owner review.
- **Status:** NOT_STARTED.

## 4. Acceptance criteria

1. All 46 scenarios have unique IDs and independently reviewable evidence.
2. The result vector preserves every individual check state; summary never hides a blocker.
3. Structural, semantic, identity, authorization, cryptographic and transition checks remain separate.
4. Unknown, stale, revoked, inaccessible, partial and not-run evidence never silently becomes PASS.
5. The same frozen inputs and versions produce deterministic ordering and equivalent results.
6. Context drift invalidates the run instead of mutating the old receipt.
7. All resource bounds and retry behavior are explicit and observable.
8. No test or workflow is executed without an approved implementation and explicit execution authorization.
9. No action beyond read-only assessment is performed.

## 5. Execution status

- Scenarios: 46 / 46 NOT_STARTED.
- Validator implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Structural validation run: NOT_RUN.
- Semantic/reference resolution run: NOT_RUN.
- Identity/authority verification: NOT_RUN.
- Cryptographic verification: NOT_RUN.
- Invalidation engine: NOT_IMPLEMENTED.
- Deterministic replay: NOT_RUN.
- GitHub Actions/CI: NOT_RUN.
- Independent review: NOT_STARTED.
- Production authorization: NOT_GRANTED.
