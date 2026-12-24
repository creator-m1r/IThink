# EXP-083-SW-POLICY — План проверки модели политик

**Specification:** AL083-SW-POLICY-001  
**Data contract:** AL083-SW-DATA-001  
**Owner:** AL-AR04-083  
**Date:** 2026-12-23  
**Status:** VALIDATION_PLAN / NOT_EXECUTED  
**Maturity:** L1 documentary plan  
**Scenarios:** 53, POL-001…POL-053  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE  
**CI boundary:** no GitHub Actions/CI without separate explicit owner authorization.

## 1. Purpose

This plan defines future validation of the AL083-SW policy model and typed policy records. It does not implement a policy evaluator, policy engine, authorization service, exception workflow, signature verifier or enforcement point.

## 2. Execution discipline

Each scenario requires immutable fixtures and digests for policy bundle, schema, evaluator specification/implementation, authority evidence, candidate context, trusted-time input and dependency graph. Evidence must retain individual rule outcomes, explanation graph, resource limits, raw error information and independent review. No result may be inferred from this plan.

Allowed outcomes: PASS, FAIL, PARTIAL, BLOCKED, UNKNOWN, NOT_RUN, STALE, REVOKED, CONFLICT, NOT_APPLICABLE_WITH_REASON. Every scenario starts NOT_STARTED.

## 3. Scenarios

### POL-001 — Exact policy bundle identity
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** A policy reference with wrong recordKind, version or content digest is rejected; no latest-branch fallback.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-002 — Policy lifecycle activation evidence
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** A raw ACTIVE field without the required owner/human activation receipts is not treated as active.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-003 — Expired policy
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Policy outside its trusted effective interval returns STALE/EXPIRED.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-004 — Revoked policy
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Revoked bundle is excluded from new decisions and dependent evaluations are invalidated.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-005 — Policy supersession lineage
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Supersedes chains are acyclic, version-consistent and preserve prior bundles.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-006 — Duplicate rule identifiers
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Duplicate rule IDs within one bundle fail semantic validation.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-007 — Unknown mandatory rule operator
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Unsupported operator returns BLOCKED; it is not ignored or treated as false.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-008 — Condition predicate arity
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** PREDICATE with missing or incompatible operands fails semantic validation.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-009 — ALL condition arity
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** ALL with zero children is invalid.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-010 — ANY condition arity
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** ANY with zero children is invalid.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-011 — NOT condition arity
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** NOT with other than exactly one child is invalid.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-012 — Condition evaluation unknown
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Unknown subject value produces UNKNOWN/BLOCKED for mandatory rule.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-013 — No implicit wildcard
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Missing scope selector does not expand to all repositories, environments or transitions.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-014 — Explicit wildcard authorization
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Wildcard scope requires an explicit owner-authorized bound and is rejected if its maximum scope is absent.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-015 — Scope mismatch evidence
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** NOT_APPLICABLE requires a proven scope mismatch and reason; inaccessible context is UNKNOWN.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-016 — Priority class tampering
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** A rule cannot self-promote from P3/P4/P5 to P0/P1/P2 by editing priorityClass.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-017 — P0 precedence
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Lower priority class cannot override a P0 constitutional/identity/safety constraint.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-018 — P1/P2 conflict
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Conflicting binding-law and canonical-owner rules are routed for owner resolution, not guessed.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-019 — Same-class mandatory conflict
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Contradictory mandatory rules of equal class produce CONFLICT.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-020 — Specificity does not elevate authority
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Narrower lower-class rule cannot override broader higher-class rule.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-021 — Advisory non-authority
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** ADVISORY cannot satisfy a required gate or waive a mandatory failure.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-022 — PERMIT_IF semantics
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** PERMIT_IF contributes only a necessary predicate and cannot remove any other gate.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-023 — Unspecified transition
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** A transition absent from the matrix returns BLOCKED/UNKNOWN.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-024 — Transition scope separation
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** APPROVE does not authorize MERGE; RELEASE does not authorize DEPLOY.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-025 — Required owner receipt
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Missing canonical owner receipt leaves its gate UNKNOWN/BLOCKED.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-026 — Required evidence exact binding
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Evidence for another candidate or digest cannot satisfy a transition rule.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-027 — Unknown predecessor state
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Unknown/unrecognized source state does not permit a transition.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-028 — Policy dependency cycle
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Cyclic policy references are rejected before evaluation.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-029 — Self-authorization rejection
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Policy cannot authorize its own change or grant evaluator self-approval.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-030 — Exception only for waivable rule
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Exception for a non-waivable rule is rejected.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-031 — P0/P1/P2 exception prohibition
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Exception cannot bypass the non-waivable classes or owner-declared constraints.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-032 — Exception candidate binding
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Exception for candidate A cannot be reused for candidate B.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-033 — Exception operation binding
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Exception for REVIEW cannot authorize MERGE/RELEASE/DEPLOY.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-034 — Exception authority
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Missing, expired, revoked or out-of-scope human authority prevents GRANTED state.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-035 — Exception compensating controls
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Required compensating controls must have exact evidence references and successful owner review.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-036 — Exception expiry
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Expired exception is unusable even if a cached previous evaluation said GRANTED.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-037 — Exception consumption count
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** One-time/max-use exception cannot be consumed beyond its bound.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-038 — Exception revocation race
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Revocation concurrent with evaluation makes the decision REVOKED/CONFLICT/STALE.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-039 — Policy update invalidation
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Policy digest change invalidates every dependent policy decision and eligibility receipt.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-040 — Trusted time unavailable
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Time-dependent activation/expiry is UNKNOWN when the trusted time source is unavailable.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-041 — Deterministic replay
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Same frozen context, bundle, evaluator and semantics version yield identical per-rule results and explanation digest.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-042 — Resource exhaustion
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Evaluation limit exhaustion returns PARTIAL/BLOCKED and cannot silently omit rules.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-043 — Decision/action separation
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Policy eligibility receipt cannot invoke or represent merge/build/release/deploy execution.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-044 — Least privilege boundary
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Evaluator cannot write source, approve, alter policy, merge or deploy through its granted capability set.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-045 — Separation of duties
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Policy author/approver/evaluator/executor/auditor conflicts are evaluated against authoritative role evidence.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-046 — Decision log redaction
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Sensitive input fields are masked or omitted without losing context digest and omission reason.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-047 — Policy conflict explanation
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Every conflict identifies rule IDs, priority classes, owners, evidence and resolution path.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-048 — Unknown optional extension
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Unknown extension is accepted only when explicitly optional and proven non-normative.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-049 — Unknown mandatory extension
- **Action:** evaluate the exact frozen policy fixture and inspect the rule-level result, context binding and explanation graph.
- **Expected:** Unknown field/operator that can affect authority, scope, precedence or effect blocks evaluation.
- **Evidence:** fixture digests, schema/policy/evaluator versions, rule-result vector, authority receipts, decision explanation and reviewer receipt.
- **Status:** NOT_STARTED.


### POL-050 — PolicyDecisionReceipt mandatory binding
- **Action:** validate ValidationAssessmentReceipt instances with a policyRef and with/without nested PolicyDecisionReceipt.
- **Expected:** policy decision receipt is mandatory whenever policyRef is present; omission fails structural validation.
- **Evidence:** schema fixture digests, validator output and reviewer receipt.
- **Status:** NOT_STARTED.

### POL-051 — Policy context digest equality
- **Action:** compare PolicyDecisionReceipt.policyContextDigest and policyBundleRef against the exact policy context frozen in ValidationAssessmentReceipt.
- **Expected:** mismatched bundle/context digest makes the assessment STALE/CONFLICT and cannot yield eligibility.
- **Evidence:** frozen context, both receipts, digest comparison and invalidation report.
- **Status:** NOT_STARTED.

### POL-052 — Per-rule outcome completeness
- **Action:** compare applicableRuleIds, ruleResults, mandatoryGates and precedenceTrace for omitted, duplicate, contradictory and unknown rules.
- **Expected:** missing applicable rule results or mandatory gate lineage is BLOCKED/UNKNOWN; duplicates and contradictions remain explicit conflicts.
- **Evidence:** policy bundle, evaluation trace, rule-result vector and explanation graph.
- **Status:** NOT_STARTED.

### POL-053 — Eligibility is not action authorization
- **Action:** provide ALLOW_ELIGIBILITY and ELIGIBLE_FOR_HUMAN_DECISION while omitting required human approval/transition execution evidence.
- **Expected:** no merge/build/release/deploy or state transition can be inferred or executed from policy eligibility alone.
- **Evidence:** policy decision receipt, separate human decision binding, transition receipt absence and reviewer report.
- **Status:** NOT_STARTED.


### POL-054 — Mandatory rule source lineage
- **Action:** submit a mandatory PolicyRule without normativeRequirementIds or normativeSourceBindingIds.
- **Expected:** structural validation fails; the rule cannot contribute mandatory authority.
- **Evidence:** schema fixture, structural result and policy explanation.
- **Status:** NOT_STARTED.

### POL-055 — Unmapped mandatory source requirement
- **Action:** include an applicable mandatory source requirement without a policy rule or owner-routed human-review obligation.
- **Expected:** NormativeTraceAssessment reports UNMAPPED_MANDATORY and policy eligibility is BLOCKED.
- **Evidence:** frozen source snapshot, requirement binding, trace assessment and decision receipt.
- **Status:** NOT_STARTED.

### POL-056 — Source authority cannot be promoted by policy
- **Action:** policy author changes a PROPOSED/DRAFT source to NORMATIVE_ACTIVE without owner-authorized source evidence.
- **Expected:** source status is rejected as unsupported; no policy activation.
- **Evidence:** source metadata, authority evidence and policy lifecycle record.
- **Status:** NOT_STARTED.

### POL-057 — Source precedence conflict
- **Action:** provide conflicting applicable mandatory source clauses with no source-defined precedence.
- **Expected:** CONFLICT / OWNER_REVIEW_REQUIRED; P0–P5 policy priority cannot invent the missing source hierarchy.
- **Evidence:** both source bindings, clause digests, conflict graph and owner routing.
- **Status:** NOT_STARTED.

### POL-058 — AGENTS and CL authorization boundaries
- **Action:** attempt to use PolicyExceptionBinding to waive AGENTS no-simplification or CL Actions prior-authorization requirements.
- **Expected:** exception rejected; exact direct owner authorization remains independently required.
- **Evidence:** source clause bindings, exception receipt and human decision evidence.
- **Status:** NOT_STARTED.

### POL-059 — Source drift invalidation
- **Action:** change a source clause digest after a policy decision was produced.
- **Expected:** dependent NormativeTraceAssessment, PolicyDecisionReceipt and eligibility become STALE; historical receipt remains bound to old snapshot.
- **Evidence:** old/new source snapshots, invalidation graph and both decision receipts.
- **Status:** NOT_STARTED.

### POL-060 — Trace coverage denominator
- **Action:** omit source clauses or exclude them without explicit reason while reporting complete/100% coverage.
- **Expected:** coverage is PARTIAL/UNKNOWN/BLOCKED; denominator and exclusion evidence are mandatory.
- **Evidence:** inventory, extraction manifest, coverage vector and explanation graph.
- **Status:** NOT_STARTED.

### POL-061 — Normative trace receipt mandatory
- **Action:** submit a PolicyDecisionReceipt without NormativeTraceAssessment or with a different sourceSnapshotDigest.
- **Expected:** structural validation fails or assessment is STALE/CONFLICT; no eligibility.
- **Evidence:** schema fixture, receipt digests and validator result.
- **Status:** NOT_STARTED.


### POL-062 — Source authority partial-order integrity
- **Action:** provide an unsupported total ordering in PolicyBundleRecord.sourceHierarchy or omit a required source-evidence edge.
- **Expected:** unsupported relation is rejected; missing precedence remains unresolved and mandatory conflict is not guessed away.
- **Evidence:** SourceAuthorityRelation set, source clause references, conflict assessment and owner review.
- **Status:** NOT_STARTED.

## 4. Acceptance criteria

1. All 62 scenarios have unique IDs and independently reviewable evidence.
2. Policy bundle identity, lifecycle and exact digest are validated before rule evaluation.
3. Condition AST, scope, rule references and transition matrix are semantically closed.
4. Precedence and conflict handling are deterministic and never hide mandatory blockers.
5. Exceptions are separate, narrow, time-bounded and authority-bound.
6. Policy decisions remain separate from human approval and action execution.
7. Unknown, stale, revoked, ambiguous, unsupported and partial states never silently become permission.
8. Evaluator capability is read-only and its authority is lower than the policy/owner/human authority it evaluates.
9. Same frozen inputs and versions yield deterministic per-rule outcomes and explanation.
10. No scenario is executed without an approved implementation and explicit execution authorization.

## 5. Execution status

- Scenarios: 62 / 62 NOT_STARTED.
- Policy engine selected: NO.
- Policy evaluator implemented: NO.
- Fixtures: NOT_CREATED.
- Schema validation run: NOT_RUN.
- Semantic evaluation run: NOT_RUN.
- Authority verification: NOT_RUN.
- Exception workflow: NOT_IMPLEMENTED.
- Deterministic replay: NOT_RUN.
- GitHub Actions/CI: NOT_RUN.
- Independent review: NOT_STARTED.
- Policy activation: NOT_AUTHORIZED.
