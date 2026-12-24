# EXP-083-SW-TRACE — План проверки нормативной трассировки

**Specification:** AL083-SW-TRACE-001  
**Policy model:** AL083-SW-POLICY-001  
**Data contract:** AL083-SW-DATA-001  
**Validator:** AL083-SW-VALIDATOR-001  
**Canonical owner:** AL-AR04-083  
**Date:** 2026-12-23  
**Status:** VALIDATION_PLAN / NOT_EXECUTED  
**Maturity:** L1 documentary plan  
**Scenarios:** 53, NTRV-001…NTRV-053  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE  
**CI boundary:** CL remains active; no GitHub Actions/CI without separate explicit prior owner authorization.

## 1. Purpose

This plan defines future validation of immutable normative source bindings, clause-level requirement extraction, canonical ownership, policy mapping, precedence, exception authority, coverage completeness and source-drift invalidation. It does not implement a source parser, requirement extractor, semantic equivalence checker, policy evaluator or enforcement service.

## 2. Frozen fixture requirements

Every scenario must pin repository identity, commit SHA, tree SHA, source paths, blob SHAs, content digests, source statuses, authority evidence, requirement IDs/versions, policy digest, evaluator semantics and exact candidate/context digests. Source snapshots and decisions are immutable; updates create new fixtures and new lineage.

## 3. Scenarios

### NTRV-001 — Frozen source snapshot identity
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Branch-only source locator is rejected; commit, tree, path, blob SHA and content digest must all resolve.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-002 — Source blob mismatch
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** A sourceBlobSha differing from the frozen Git tree returns STALE/CONFLICT.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-003 — Source content digest mismatch
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** A clause/file digest mismatch blocks trace assessment.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-004 — Source status is not inferred
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** A file present in the repository but marked DRAFT/PROPOSED is not treated as active normative authority.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-005 — Authority class is independent
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** A source cannot gain higher authority by changing its sourceClass field without owner-backed evidence.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-006 — Constitutional source priority
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** A subordinate policy cannot override a constitutional requirement.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-007 — AGENTS root governance preservation
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** A policy attempting to weaken AGENTS.md no-simplification obligations is BLOCKED.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-008 — CL active status binding
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** CL is resolved as NORMATIVE/ACTIVE only from its source status and authority evidence.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-009 — CL Actions authorization specificity
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Generic continue/check request does not satisfy direct prior exact-scope Actions permission.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-010 — CL workflow_dispatch is not permission
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Presence of workflow_dispatch does not create authorization to run Actions.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-011 — AL-083 owner identity
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** AL083-SW cannot claim a new owner or independent ChangeRecord authority.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-012 — AL083-SW subordinate profile
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** A software profile rule that contradicts AL-083 owner semantics yields CONFLICT.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-013 — Policy projection cannot self-authorize
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** PolicyBundleRecord cannot establish its own source authority or lifecycle activation.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-014 — Source clause anchor resolution
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Every anchor resolves to the exact source snapshot and clause digest.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-015 — Source clause split lineage
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Splitting one clause into multiple requirement IDs preserves parent lineage and semantic coverage.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-016 — Source clause merge lineage
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Merging source requirements preserves all original source anchors and distinct conditions.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-017 — Requirement ID uniqueness
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Duplicate NTR requirement ID/version conflicts within the same source snapshot.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-018 — Requirement semantic preservation
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** A normalized interpretation that broadens, narrows or reverses source meaning is rejected.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-019 — Original source text preservation
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** A summary without exact original source binding cannot satisfy normative evidence.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-020 — Requirement owner missing
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Mandatory requirement without canonical owner evidence becomes OWNER_REVIEW_REQUIRED/BLOCKED.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-021 — Owner domain mismatch
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Owner receipt for an unrelated domain cannot satisfy the requirement.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-022 — Delegation scope mismatch
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Owner delegation for one operation/scope cannot authorize another.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-023 — Mandatory rule source lineage
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** A mandatory PolicyRule without normativeRequirementIds and source binding IDs fails.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-024 — Rule points to wrong source
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Rule source binding not containing the referenced requirement is rejected.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-025 — Rule weakens source effect
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** A source prohibition represented as advisory or permit rule is BLOCKED.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-026 — Rule expands source scope
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Policy rule broader than the source requirement is CONFLICT/BLOCKED.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-027 — Rule narrows source scope
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Policy rule silently excludes source-mandated subjects/environments is BLOCKED.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-028 — Unmapped mandatory requirement
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Applicable mandatory requirement with no rule blocks transition eligibility.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-029 — Human-review obligation routing
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Non-machine-expressible requirement is accepted only with explicit owner-routed human-review obligation.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-030 — True non-applicability
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** NOT_APPLICABLE_WITH_REASON requires positive scope mismatch evidence.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-031 — Unknown applicability
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Unavailable scope data returns UNKNOWN, not NOT_APPLICABLE.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-032 — Unresolved source precedence
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Conflicting mandatory sources without explicit precedence return CONFLICT.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-033 — Specificity does not create authority
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Narrower/newer machine-readable rule cannot override a higher-authority source.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-034 — AGENTS simplification waiver
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** PolicyExceptionBinding alone cannot waive AGENTS §5 prior direct owner authorization.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-035 — CL authorization is separate
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Policy exception cannot substitute for CL's separate direct prior owner permission.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-036 — Coverage denominator integrity
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Every coverage dimension retains denominator, exclusions and reasons.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-037 — Coverage percentage cannot hide blockers
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** 100% weighted average cannot override one unmapped mandatory requirement.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-038 — Source inventory completeness
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Declared source scope includes all mandatory sections, not only table rows.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-039 — Unlisted paragraph gap
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Mandatory paragraph absent from extracted requirement set yields PARTIAL/BLOCKED, not COMPLETE.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-040 — Source drift changed clause
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Changed clause creates new binding/version and invalidates dependent decisions.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-041 — Source drift moved clause
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Moved clause preserves lineage and revalidates locator and content digest.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-042 — Source removal
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Removed source clause remains in historical lineage and triggers owner review/invalidation.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-043 — Historical decision immutability
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Old decision retains the exact source snapshot it consumed after later source updates.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-044 — Policy activation depends on trace
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Policy cannot become ACTIVE while mandatory source mappings are incomplete.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-045 — Decision receipt embeds trace
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** PolicyDecisionReceipt without NormativeTraceAssessment fails structural validation.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-046 — Source snapshot digest equality
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Policy, trace assessment and validation receipt must bind the same source snapshot digest.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-047 — Trace conflict explanation
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Every source conflict names source IDs, clause anchors, owner domains and resolution route.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-048 — Trace gap explanation
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Every unmapped requirement records why it is unmapped, its owner and blocking status.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-049 — No independent registry
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Trace projections do not create an alternate mutable source/requirement/policy registry.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-050 — Single Cognitive Identity
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Trace worker/evaluator cannot create an independent identity, goals or long-term memory.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-051 — Read-only validator
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Trace evaluation cannot mutate Constitution, AGENTS, CL, AL-083 or PolicyBundleRecord.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.

### NTRV-052 — No CI without authorization
- **Action:** evaluate the exact frozen source/requirement/policy fixture, inspect source binding, owner resolution, rule mapping, coverage vector and invalidation graph.
- **Expected:** Validation plan execution cannot trigger GitHub Actions absent separate explicit prior owner permission.
- **Evidence:** source snapshot manifest, clause digests, requirement binding set, owner/delegation receipts, policy decision, trace assessment and independent review.
- **Status:** NOT_STARTED.


### NTRV-053 — Source authority is a partial order, not invented total rank
- **Action:** submit a sourceHierarchy that linearly ranks sources where the normative documents declare only scoped or partial precedence, or omit a precedence edge.
- **Expected:** unsupported ordering is rejected; absent precedence remains NO_PRECEDENCE_DECLARED/UNRESOLVED and conflicting mandatory obligations remain CONFLICT.
- **Evidence:** source clauses, SourceAuthorityRelation records, owner review and trace explanation.
- **Status:** NOT_STARTED.

## 4. Acceptance criteria

1. All 53 scenarios have unique IDs and complete reproducible fixture manifests.
2. Source identity, status, authority and content integrity are separately checked.
3. Every mandatory source clause in the declared scope is represented by stable requirement identity and owner.
4. Every mandatory policy rule resolves to exact source requirements and source snapshots.
5. Every applicable mandatory requirement maps to a gate/evidence path or explicit owner-routed human review; otherwise eligibility is blocked.
6. Source precedence is never invented by policy priority, specificity, recency or machine readability.
7. AGENTS no-simplification and CL Actions permission retain their own direct owner-authorization requirements.
8. Coverage reports preserve dimension-level denominators and exclusions.
9. Source drift invalidates dependent decisions without rewriting historical source lineage.
10. No scenario is executed without an approved implementation and explicit execution authorization.

## 5. Execution status

- Scenarios: 53 / 53 NOT_STARTED.
- Source parser: NOT_IMPLEMENTED.
- Requirement extractor: NOT_IMPLEMENTED.
- Semantic preservation checker: NOT_IMPLEMENTED.
- Policy mapping evaluator: NOT_IMPLEMENTED.
- Trace fixtures: NOT_CREATED.
- Schema validation: NOT_RUN.
- Semantic evaluation: NOT_RUN.
- Independent review: NOT_STARTED.
- Policy activation: NOT_AUTHORIZED.
- GitHub Actions/CI: NOT_RUN.
