# EXP-201 — AL-272-77 Governed Impact Review Routing Validation Plan

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned scenarios:** 64  
**Rule:** authored scenarios are not execution evidence.

## A. Routing declaration extraction (1–12)

- EXP201-001 — Valid version 1.0.0 declaration is extracted from an exact hash-verified DID.
- EXP201-002 — Missing declaration returns NOT_DECLARED.
- EXP201-003 — Unknown schema version returns DECLARATION_INVALID.
- EXP201-004 — Empty canonical_owner_id is rejected.
- EXP201-005 — Missing requirements list is rejected.
- EXP201-006 — Non-list requirements are rejected.
- EXP201-007 — Duplicate requirement_id is rejected.
- EXP201-008 — Missing review_type is rejected.
- EXP201-009 — Missing reason_code is rejected.
- EXP201-010 — Empty competency_ids is rejected.
- EXP201-011 — Empty competency identifier is rejected.
- EXP201-012 — Requirement and competency ordering is deterministic.

## B. Canonical owner resolution (13–22)

- EXP201-013 — Exact active owner directory entry resolves.
- EXP201-014 — Missing owner ID remains unresolved.
- EXP201-015 — Directory key and embedded owner_id mismatch is rejected.
- EXP201-016 — Missing owner_type is rejected.
- EXP201-017 — Missing authority_ref is rejected.
- EXP201-018 — SUSPENDED owner remains unresolved.
- EXP201-019 — REVOKED owner remains unresolved.
- EXP201-020 — Unknown status is rejected.
- EXP201-021 — Storage owner is not substituted for declared canonical owner.
- EXP201-022 — No owner is inferred from display name or contact data.

## C. Competency resolution (23–34)

- EXP201-023 — Active competency with taxonomy version and definition reference resolves.
- EXP201-024 — Unknown competency remains unresolved.
- EXP201-025 — Competency registry key mismatch is rejected.
- EXP201-026 — Missing taxonomy version is rejected.
- EXP201-027 — Missing definition reference is rejected.
- EXP201-028 — DEPRECATED competency blocks readiness.
- EXP201-029 — RETIRED competency blocks readiness.
- EXP201-030 — Unknown status is rejected.
- EXP201-031 — Duplicate competency IDs are normalized deterministically.
- EXP201-032 — Empty competency list is rejected by declaration validation.
- EXP201-033 — One unresolved competency blocks the whole obligation.
- EXP201-034 — No competency is inferred from review_type free text.

## D. Obligation construction and route planning (35–48)

- EXP201-035 — Exact DID ObjectRef and content hash are pinned to each obligation.
- EXP201-036 — Same exact assessment and requirement produce stable obligation ID.
- EXP201-037 — Different DID revision produces a different obligation ID.
- EXP201-038 — Different DID content hash produces a different obligation ID.
- EXP201-039 — Different impact assessment digest produces a different obligation ID.
- EXP201-040 — Multiple requirements produce separate obligations.
- EXP201-041 — Exact impact paths are attached to the dependent DID.
- EXP201-042 — No path is fabricated for a seed without a dependent path.
- EXP201-043 — Missing declaration produces an unroutable dossier.
- EXP201-044 — Invalid declaration produces an unroutable dossier.
- EXP201-045 — Missing canonical owner produces no ready proposal.
- EXP201-046 — Unresolved competency produces ROUTE_PROPOSAL_BLOCKED.
- EXP201-047 — Incomplete upstream impact assessment cannot yield a complete route plan.
- EXP201-048 — Verified dossiers with no unresolved issues are not silently omitted from the routing audit.

## E. Conflict detection (49–54)

- EXP201-049 — Duplicate obligation group is reported.
- EXP201-050 — Same target and requirement with different canonical owners is a conflict.
- EXP201-051 — Same target and requirement with different competency sets is a conflict.
- EXP201-052 — Identical duplicate obligation IDs with conflicting signatures are reported.
- EXP201-053 — Conflict report ordering is deterministic.
- EXP201-054 — Conflict analyzer never selects a winner or mutates a declaration.

## F. Human approval boundary (55–64)

- EXP201-055 — Missing human approval blocks review dispatch.
- EXP201-056 — Verifier failure blocks review dispatch.
- EXP201-057 — REJECT decision blocks review dispatch.
- EXP201-058 — Wrong obligation ID is rejected.
- EXP201-059 — Wrong exact DID ObjectRef is rejected.
- EXP201-060 — Wrong DID content hash is rejected.
- EXP201-061 — Wrong review_type is rejected.
- EXP201-062 — Missing approval record reference is rejected.
- EXP201-063 — Malformed signature digest is rejected.
- EXP201-064 — Verified review approval cannot authorize experiment execution or canonical promotion.

## Execution record

No scenario has been executed by this plan. Record runtime, PHP version, command, exact commit SHA, output digest, and reviewer approval only after a real run. Do not mark scenarios PASS from source inspection or test-file creation.


## G. Taxonomy coherence addendum (65–66)

- EXP201-065 — Competencies drawn from different taxonomy versions block proposal readiness.
- EXP201-066 — Direct competency resolver call with an empty list is rejected.

The plan now contains 66 scenarios. All remain NOT_STARTED.


## H. Closed review declaration schema addendum (67–68)

- EXP201-067 — Unsupported review_type is rejected by both declaration extraction and planner-boundary validation.
- EXP201-068 — A declared review_routing object with an empty requirements list is invalid and cannot produce a complete route plan.

The plan now contains 68 scenarios. All remain NOT_STARTED.


## I. Routing registry snapshot identity addendum (69–70)

- EXP201-069 — A competency taxonomy snapshot change produces a distinct deterministic review obligation identity.
- EXP201-070 — A canonical owner directory snapshot change produces a different routing_policy_digest.

The plan now contains 70 scenarios. All remain NOT_STARTED.


## J. Verified-assessment boundary addendum (71–72)

- EXP201-071 — A dossier without the exact resolver's VERIFIED identity/hash projection is rejected before route planning.
- EXP201-072 — An assessment that claims scientific validation has already been performed is rejected by this dependency-impact routing stage.

The plan now contains 72 scenarios. All remain NOT_STARTED.
