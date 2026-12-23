# EXP-083-SW-DATA — План валидации машинно-читаемых контрактов AL083-SW

**Specification:** AL083-SW-DATA-001  
**Schema:** schemas/change-control/al083-sw-contracts.schema.json  
**Owner:** AL-AR04-083  
**Date:** 2026-12-23  
**Status:** VALIDATION_PLAN / NOT_EXECUTED  
**Maturity:** L1 documentary plan  
**Scenarios:** 46, SDC-001…SDC-046  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE  
**CI boundary:** GitHub Actions/CI must not be run without separate explicit owner authorization.

## 1. Purpose and boundaries

This plan specifies future validation of structural schema behavior, semantic cross-record checks, identity and digest binding, state-transition legality, invalidation, canonicalization and external attestation mapping. It is not a validator implementation, runtime execution, formal proof, cryptographic audit or release approval.

Every scenario starts NOT_STARTED. No scenario result is inferred from this plan or from the existence of the JSON Schema file.

## 2. Required fixture discipline

Each execution must record schema digest/version, validator name/version/configuration, fixture IDs and digests, exact commands, environment, expected and actual result, logs, limitations and reviewer. Duplicate-key fixtures must be raw JSON bytes because ordinary JSON object parsers may discard duplicate members before validation.

Allowed outcomes: PASS, FAIL, PARTIAL, BLOCKED, UNKNOWN, NOT_RUN, NOT_APPLICABLE_WITH_REASON. Missing or inaccessible evidence must remain explicit.

## 3. Scenarios

### SDC-001 — Schema dialect pinning
- **Fixture:** schema artifact.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Schema declares Draft 2020-12 and validator rejects unsupported dialect.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-002 — Unknown property rejection
- **Fixture:** record fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Unknown internal field is rejected under the pinned schema version, not silently discarded.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-003 — Required field omission
- **Fixture:** record fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Each root record fails when any required identity/lineage field is omitted.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-004 — Record kind discrimination
- **Fixture:** record fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Each recordKind selects exactly one matching root schema; ambiguous or mismatched types fail.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-005 — Digest lexical validation
- **Fixture:** digest fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Invalid algorithm, uppercase hex, short or malformed SHA-256 values fail structural validation.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-006 — Evidence reference completeness
- **Fixture:** reference fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** EvidenceRef without kind, ID, version or digest fails; valid shape still requires resolution.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-007 — Duplicate JSON member rejection
- **Fixture:** raw JSON fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Parser rejects duplicate object member names before schema validation/canonicalization.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-008 — Format assertion configuration
- **Fixture:** validator config.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Validator configuration explicitly asserts date-time/URI formats or reports annotation-only behavior.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-009 — Header composition closure
- **Fixture:** all record fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Valid record-specific properties pass while undeclared properties fail; shared header fields remain accepted.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-010 — Parent ChangeRecord ownership
- **Fixture:** parent refs.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Every record resolves to exactly one canonical AL-083 ChangeRecord; foreign/missing owner fails semantic validation.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-011 — Repository stable identity
- **Fixture:** repository fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Repository display name alone cannot satisfy stable repository identity.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-012 — Repository observation honesty
- **Fixture:** settings fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** NOT_OBSERVED, INACCESSIBLE and UNKNOWN remain distinct from OBSERVED_DISABLED/ENABLED.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-013 — Commit versus tree identity
- **Fixture:** source refs.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** A valid commit SHA with a mismatched tree SHA is rejected by semantic binding.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-014 — Candidate ancestry
- **Fixture:** git lineage fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Candidate not descended from declared base cannot be BOUND without an explicit canonical exception.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-015 — Diff digest binding
- **Fixture:** diff fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Diff digest computed for a different base/candidate pair fails binding.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-016 — Full artifact manifest
- **Fixture:** repository fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Manifest omitting one changed file fails completeness comparison against exact tree diff.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-017 — Rename and deletion lineage
- **Fixture:** diff fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Renamed/deleted objects preserve old/new path and object lineage without being misreported as additions only.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-018 — Binary/generated coverage
- **Fixture:** artifact fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Binary, generated, submodule and LFS changes remain present and carry reviewability/provenance status.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-019 — Manifest deterministic ordering
- **Fixture:** manifest fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Equivalent file inventory orderings produce identical canonical manifest content after defined ordering.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-020 — Identity claim authentication
- **Fixture:** identity fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Display label or email without authentication evidence cannot be treated as authenticated principal.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-021 — AI contribution versus approval
- **Fixture:** contribution fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** MODEL/TOOL contribution cannot satisfy a HUMAN decision requirement.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-022 — Verification exact commit
- **Fixture:** verification fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Check result from a different commit is marked stale/mismatch and excluded from candidate acceptance.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-023 — NOT_RUN preservation
- **Fixture:** verification fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** NOT_RUN, skipped and missing checks cannot be aggregated into PASS.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-024 — Local versus CI evidence
- **Fixture:** verification fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** LOCAL execution cannot be reported as CI execution; CI authorization must be separately bound.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-025 — Partial and flaky evidence
- **Fixture:** verification fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Skipped denominator, conflicting reruns and flaky results remain explicit in aggregate projection.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-026 — Decision digest binding
- **Fixture:** decision fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Approval for candidate A fails against candidate B even when PR number and title are unchanged.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-027 — Decision authority and scope
- **Fixture:** authority fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Unauthenticated or unauthorized identity, or MERGE_ONLY requested as DEPLOY_ONLY, is denied.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-028 — Decision expiry and revocation
- **Fixture:** decision fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Expired, revoked or superseded decision cannot authorize a new transition; history remains preserved.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-029 — Build source binding
- **Fixture:** build fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Build provenance with a different source revision than the approved merge fails release eligibility.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-030 — Builder trust distinction
- **Fixture:** attestation fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** SELF_ASSERTED and UNVERIFIED provenance cannot be projected as TRUSTED_VERIFIED.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-031 — Build output digest
- **Fixture:** artifact fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Output digest mismatch between build evidence and actual package causes quarantine/block.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-032 — Release and SBOM subject binding
- **Fixture:** release fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** SBOM bound to another package digest cannot satisfy current release composition.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-033 — State transition legality
- **Fixture:** transition fixtures.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Illegal transition (e.g. DRAFTED to DEPLOYED) is rejected even when all objects are structurally valid.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-034 — Invalidation dependency closure
- **Fixture:** dependency graph.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Candidate change invalidates all dependent review, verification, approval, build and release receipts according to graph.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-035 — Historical preservation
- **Fixture:** history fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Invalidated/revoked evidence remains retrievable with STALE/REVOKED/SUPERSEDED state and reason.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-036 — Canonicalization equivalence
- **Fixture:** canonicalization fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** JCS-compatible producer and verifier produce identical canonical bytes for the same I-JSON payload.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-037 — Canonicalization rejection
- **Fixture:** raw JSON fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Duplicate keys and incompatible numeric representations fail before digest generation.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-038 — Self-reference prohibition
- **Fixture:** digest graph.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** A record cannot recursively include its own content digest in the bytes used to compute that digest.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-039 — in-toto subject binding
- **Fixture:** attestation fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Statement subject digest and predicate type are checked independently from envelope signature verification.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-040 — SLSA mapping integrity
- **Fixture:** build fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Local build record maps to required SLSA fields without claiming level or trust not evidenced.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.

### SDC-041 — End-to-end package closure
- **Fixture:** end-to-end fixture.
- **Action:** execute the specified structural or semantic check using the exact pinned schema and fixture.
- **Expected:** Package with one missing or mismatched reference remains PARTIAL/BLOCKED/UNKNOWN; no completeness overclaim.
- **Evidence:** fixture digest, validator configuration, command/log, result and reviewer receipt.
- **Status:** NOT_STARTED.


### SDC-042 — Authorship contribution record
- **Fixture:** mixed human/model/tool contribution history with partial attribution.
- **Action:** validate contributor kinds, disclosure states, artifact scopes and provenance references.
- **Expected:** model/tool contribution never satisfies human authorship/approval; unresolved attribution remains explicit.
- **Evidence:** fixture digest, structural result, semantic attribution report.
- **Status:** NOT_STARTED.

### SDC-043 — Requirement trace map completeness
- **Fixture:** requirements, changed artifact manifest, one unexplained file and one uncovered requirement.
- **Action:** validate bidirectional requirement-to-artifact and artifact-to-requirement coverage.
- **Expected:** unexplained paths and uncovered requirements remain OPEN; no completeness claim.
- **Evidence:** trace matrix, manifest digest and discrepancy report.
- **Status:** NOT_STARTED.

### SDC-044 — Architecture impact closure
- **Fixture:** direct/transitive dependency graph with an owner receipt missing and one excluded component.
- **Action:** assess relation types, impact domains, owner routing and closure state.
- **Expected:** exclusions require rationale; missing owner receipt or unresolved dependency keeps closure PARTIAL/OPEN/UNKNOWN.
- **Evidence:** dependency graph, owner receipt set and closure report.
- **Status:** NOT_STARTED.

### SDC-045 — Dependency and license manifest
- **Fixture:** direct/transitive packages with pinned and floating versions, unknown licenses, scan unavailable and SBOM subject mismatch.
- **Action:** validate dependency identity, scope, digest, license/vulnerability states and SBOM reference.
- **Expected:** unknown/unavailable remains UNKNOWN; mutable dependency and SBOM mismatch block relevant release claim.
- **Evidence:** dependency manifest, source references and SBOM binding report.
- **Status:** NOT_STARTED.

### SDC-046 — Migration safety envelope
- **Fixture:** destructive migration, backup created but restore unverified, mixed-version consumers and compensation-only recovery.
- **Action:** validate migration identity, preconditions, backup/compatibility/recovery states and execution authorization.
- **Expected:** created backup is not VERIFIED_RESTORABLE; compensation-only is not rollback; C7 remains blocked without L4 owner decision.
- **Evidence:** migration digest, backup evidence, compatibility matrix and blocked transition receipt.
- **Status:** NOT_STARTED.

## 4. Acceptance criteria

1. All 46 scenarios are independently executable and have unique IDs.
2. Structural validation and semantic validation are reported separately.
3. Schema validity never implies authorization, trusted identity, digest correctness, signature validity or legal transition.
4. Unknown, stale, revoked, inaccessible and NOT_RUN states remain distinguishable.
5. Every cross-record claim is resolved against exact record versions and content digests.
6. Invalidation preserves history and marks dependent evidence stale rather than deleting it.
7. No SLSA level, trusted attestation, RFC 8785 adoption or runtime capability is claimed without evidence and owner approval.
8. No GitHub Actions/CI workflow is run by this plan.

## 5. Execution status

- Scenarios: 46 / 46 NOT_STARTED.
- Validator implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Schema validation run: NOT_RUN.
- Semantic validation run: NOT_RUN.
- Cryptographic/signature verification: NOT_RUN.
- GitHub Actions/CI: NOT_RUN.
- Independent review: NOT_STARTED.
- Runtime enforcement: NOT_OBSERVED.
