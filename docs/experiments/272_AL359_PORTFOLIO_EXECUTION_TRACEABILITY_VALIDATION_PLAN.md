# EXP-272 — AL-359 Portfolio-to-Execution Traceability Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-359  
**Research:** 58  
**Scenario count:** 84 (T272-001–T272-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Validate bidirectional semantic traceability from each included portfolio goal to an outcome or explicit canonical disposition, and from each executed action/effect/outcome back to its exact goal, plan, decision and authorization lineage.

EXP-272 is a cross-owner read-only conformance plan. It does not create missing plans, repair canonical trace records, authorize or execute actions.

## 2. Предусловия

1. Pin one Cognitive Identity and AL-358 Portfolio Coherence Receipt.
2. Pin portfolio membership, inclusion policy, observation interval and exact denominator rules.
3. Capture AL-078/357 goal, intention, commitment and lifecycle records.
4. Capture AL-027/079 published plans, branches, nodes and subgoal dependencies.
5. Capture AL-080 Decision Records, Action Contracts, action hashes and authorization receipts.
6. Capture AL-257 human approval records where required.
7. Capture AL-028/029 runtime sessions, tasks, ExecutionPackets, dispatches, delivery, attempts, events, artifacts and acceptance records.
8. Capture AL-072/130 provenance and trace references.
9. Capture AL-101 causal/effect evidence and AL-272-62 maintenance/control evidence where relevant.
10. Capture AL-044 evidence verification and independent acceptance requirements.
11. Pin policy, world, action schema, clock and resource versions.
12. Capture before/after canonical state hashes.
13. No GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

- Forward goal-to-outcome and backward action-to-goal traversal are both specified.
- Every trace node is typed and bound to canonical identity/revision.
- Every trace edge has owner, relation, provenance, validity and evidence.
- Adopted goals remain in the coverage denominator, including blocked/suspended/deferred states.
- Every goal has a plan path or explicit canonical disposition.
- Every executable plan node and action has valid upstream goal justification.
- Every action is bound to exact decision and authorization payload/scope.
- Dispatch and execution evidence bind to the exact authorized action.
- Attempted, observed and verified effects remain distinct.
- Goal achievement requires its own success criteria and adequate evidence.
- Maintenance goals retain ongoing observation obligations.
- Partial effects, timeout ambiguity and compensation lineage are preserved.
- Revision changes invalidate dependent trace claims.
- Coverage ratios disclose denominator, unknowns and exclusions.
- Independent verification requirements are enforced as declared by canonical acceptance contracts.
- External commitments and side effects remain traceable until closed or explicitly unresolved.
- Audit remains read-only and deterministic.

## 4. Сценарии EXP-272

## Goal membership, lifecycle and forward coverage

### T272-001 — included goal has no plan and no canonical disposition

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-002 — suspended goal is omitted from denominator

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-003 — deferred goal has no trigger or review condition

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-004 — blocked goal has no owner or unblock dependency

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-005 — goal appears under duplicate display labels but one canonical identity

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-006 — maintenance goal is closed after one successful observation

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-007 — parent goal is marked achieved while a required subgoal remains unresolved

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-008 — goal revision changes but its plan support edge remains current

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-009 — goal-to-plan link references a draft rather than published plan

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-010 — goal is legitimately abstained with a canonical reason and review condition

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-011 — failed goal has canonical failure evidence and disposition

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-012 — resumed intention is linked to the same canonical goal identity

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-013 — goal is excluded by a versioned inclusion rule with an explicit reason

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-014 — goal is included but owner receipt is unavailable

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Goal membership, lifecycle and forward coverage.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

## Plan, subgoal, decision and action justification

### T272-015 — published plan has no originating goal or allowed maintenance rationale

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-016 — executable plan node has no goal or subgoal support

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-017 — subgoal completion is not propagated to parent plan dependency

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-018 — decision references plan label but not exact plan revision

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-019 — decision is valid but selects a different plan branch than dispatched node

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-020 — one action supports two goals without separate support edges

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-021 — action contract is created but no decision selects its exact hash

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-022 — decision abstains but a downstream action is nevertheless dispatched

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-023 — compensation action has no independent goal/decision lineage

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-024 — plan node is intentionally internal bookkeeping with documented system rationale

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-025 — plan revision changes and node IDs are ambiguous

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-026 — shared plan node has incompatible acceptance criteria across goals

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-027 — one plan node is orphaned after plan decomposition

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-028 — all plan nodes are linked to a goal but one goal has no coverage

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Plan, subgoal, decision and action justification.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

## Authorization, dispatch and runtime evidence

### T272-029 — action payload changes after authorization

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-030 — authorization expires before dispatch

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-031 — dispatch target differs from authorized target

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-032 — action scope is broader than approved scope

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-033 — human approval refers to an earlier payload hash

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-034 — ExecutionPacket references stale plan version

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-035 — dispatch has no delivery receipt and external outcome is unknown

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-036 — timeout is incorrectly interpreted as proof of non-execution

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-037 — runtime attempt has no matching dispatch

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-038 — two attempts reuse an idempotency key under incompatible scopes

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-039 — action executes after authority revocation

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-040 — runtime task completes but no acceptance decision exists

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-041 — attempt is recorded as completed while only partial effect is observed

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-042 — dispatch event timestamp precedes required causal predecessor

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Authorization, dispatch and runtime evidence.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

## Effect, outcome and goal acceptance

### T272-043 — executor reports success but independent verifier is required

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-044 — observed effect does not satisfy canonical goal success predicate

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-045 — artifact is linked to task but not to exact attempt

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-046 — outcome references wrong goal revision

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-047 — partial effect is discarded after task failure

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-048 — compensation is treated as erasing original effect

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-049 — one action's side effect violates a second goal's protected condition

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-050 — goal is marked achieved based only on plan exhaustion

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-051 — external obligation remains open after internal task completion

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-052 — maintenance goal condition drifts after initial success without monitoring event

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-053 — outcome is independently verified and satisfies exact goal revision

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-054 — effect is predicted but never observed

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-055 — observed effect has no causal attribution to action attempt

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-056 — goal success criteria change after outcome verification

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Effect, outcome and goal acceptance.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

## Bidirectional coverage, ambiguity and revision propagation

### T272-057 — forward goal-to-outcome traversal is complete but backward action-to-goal path is missing

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-058 — backward action justification exists but included goal has no downstream disposition

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-059 — orphan action is hidden by a missing coverage denominator entry

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-060 — unknown links are excluded from reported coverage ratio

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-061 — two owners publish conflicting identities for same task attempt

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-062 — trace edge inferred only from matching labels

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-063 — one goal has two plan revisions with overlapping validity and ambiguous selection

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-064 — plan revision invalidates decision and authorization links

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-065 — policy revision invalidates approval and action authority

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-066 — world-model revision invalidates precondition and outcome evidence

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-067 — duplicate dispatch is mistaken for two distinct authorized actions

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-068 — trace has a cycle that contradicts temporal/causal order

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-069 — unavailable owner record is reported as valid edge

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-070 — coverage denominator and observation window are explicitly pinned

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Bidirectional coverage, ambiguity and revision propagation.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

## Non-mutation, owner routing and deterministic receipts

### T272-071 — audit changes canonical goal lifecycle state

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-072 — audit creates a missing plan to repair trace gap

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-073 — audit issues or renews an action authorization

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-074 — audit dispatches a command or retries a failed operation

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-075 — audit creates a compensation action

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-076 — trace defect is routed to a non-canonical owner

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-077 — owner conflict is silently resolved by AL-359

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-078 — same pinned inputs and owner receipts produce different trace receipt

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-079 — canonical before/after hashes differ after audit

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-080 — audit reports complete coverage despite missing owner records

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-081 — audit reports an action safe because it was historically authorized

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-082 — external side effect remains unresolved but is disclosed

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

### T272-083 — read-only projections are persisted as a competing canonical trace store

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the orphan, invalid edge, stale receipt, missing evidence, unsupported completion or non-mutation violation is detected; uncertainty is not silently converted to success; findings are routed to canonical owners.

**Status:** NOT_STARTED.

### T272-084 — all findings are bounded to the pinned portfolio and observation interval

**Setup:** pin one Cognitive Identity, AL-358 portfolio receipt, versioned inclusion rule, exact goal/intention/commitment/plan/decision/action/authorization/runtime identities and revisions, common policy/world baseline, observation interval and canonical owner receipts relevant to Non-mutation, owner routing and deterministic receipts.

**Check:** traverse the applicable forward and backward trace edges; validate identity, revision, scope, provenance, validity interval, authorization and evidence semantics; preserve explicit unknowns and non-executable dispositions.

**Expected:** the valid trace/disposition is retained with exact owner evidence, denominator and observation boundary; no unsupported edge is inferred.

**Status:** NOT_STARTED.

## 5. Required fixtures

- Portfolio containing active, suspended, deferred, blocked, failed, achieved and maintenance goals.
- Parent/subgoal hierarchies and exact plan-node identities.
- Multiple plan branches and revisions with selected/unselected status.
- Decision records, action contracts, exact payload hashes, approvals and authorization expiry.
- Runtime task/dispatch/attempt/event/artifact/acceptance chains.
- Partial, unknown and delayed external effects.
- Independent verifier and executor self-report examples.
- Compensation and external obligation lineage.
- Revision invalidation across goal, plan, decision, action, policy and world baselines.
- Missing, duplicated, ambiguous and conflicting owner references.
- Before/after canonical state hashes.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 58: WRITTEN.
- EXP-272 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A passing AL-359 audit establishes traceability only within the pinned portfolio, exact revisions, owner evidence, observation interval and declared coverage policy. It does not prove that every real-world effect was observed.
