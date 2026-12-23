# EXP-267 — AL-355 Cross-Process Dependency Integrity & Incremental Reassessment Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-355  
**Research:** 54  
**Scenario count:** 84 (T267-001–T267-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Validate cross-owner dependency integrity when facts, evidence, assumptions, rules, algorithms, schemas, policies, contexts or permissions change. Detect under-invalidation, over-invalidation, stale intermediates, incorrect relation semantics and inconsistent incremental recomputation while preserving alternative derivations, joint premises, historical snapshots and branch isolation.

EXP-267 validates dependency contracts. It does not create graph records, schedule operations, execute recomputation, revise beliefs or reverse decisions.

## 2. Предусловия

1. Pin change event ID, event class, authority and exact changed revision.
2. Pin graph, edge, owner-schema and propagation-policy versions.
3. Pin exact endpoint identities and version conventions.
4. Preserve declared edges, observed reads and inferred candidates as distinct evidence classes.
5. Preserve joint-premise and alternative-derivation manifests.
6. Pin SCC/recursion and fixed-point contracts.
7. Pin existing impact-analysis receipts and exact scan limits.
8. Pin operation identities, input fingerprints and update-wave IDs.
9. Preserve historical snapshots, branch states and intermediate artifact fingerprints.
10. Pin full-recompute oracle only where defined.
11. Capture before/after hashes for canonical records.
12. No GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

- Relation types are not collapsed into generic dependency.
- Exact versions and snapshots are mandatory.
- Partial closure is never reported as complete.
- Joint premises differ from alternative derivations.
- A lost support path does not automatically invalidate another valid derivation.
- Cycles require explicit semantics and are not automatically errors.
- Invalidation is not a truth-value change.
- Under-invalidation and over-invalidation are distinct findings.
- Recompute waits for a consistent input snapshot.
- Incremental/full comparison is valid only under identical semantics.
- Historical records and speculative branches remain isolated.
- AL-355 is read-only.

## 4. Сценарии EXP-267

## Identity, relation typing and provenance

### T267-001 — exact endpoint revision is pinned

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-002 — edge direction is reversed in consumer contract

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-003 — logical derivation is confused with evidence support

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-004 — causal influence is asserted from operational use only

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-005 — dependency is declared but has no provenance receipt

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-006 — runtime read is observed but not declared

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-007 — inferred dependency is upgraded to observed without trace

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-008 — dependency scope omits task context

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-009 — edge validity interval expired

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-010 — same stable ID points to different exact revisions

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-011 — owner schema version differs from graph snapshot

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-012 — dependency closure omits one owner namespace

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-013 — partial pagination is falsely marked complete

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-014 — unresolved endpoint is treated as a valid node

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Identity, relation typing and provenance.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

## Joint premises, alternatives and recursion

### T267-015 — derivation requires all three premises

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-016 — one of two alternative derivations is withdrawn

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-017 — both alternatives are withdrawn

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-018 — one support path is removed but another remains valid

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-019 — joint premises are flattened into independent supports

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-020 — alternative derivations are collapsed into one path

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-021 — recursive Datalog rule has explicit fixed-point contract

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-022 — recursive component has no convergence contract

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-023 — graph cycle is mistaken for logical contradiction

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-024 — mutual support cycle is distinguished from causal feedback

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-025 — SCC traversal returns stable component membership

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-026 — multiple derivation provenance is incomplete

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-027 — one premise changes but unrelated alternative branch remains current

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-028 — negative dependency is treated as positive support

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Joint premises, alternatives and recursion.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

## Change events and propagation semantics

### T267-029 — addition of new evidence is processed

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-030 — source withdrawal is processed

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-031 — source replacement is distinguished from addition

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-032 — rule version changes while input facts remain constant

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-033 — schema change invalidates parser-dependent artifact

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-034 — policy change alters propagation rule

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-035 — context change affects only scoped dependents

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-036 — permission revocation affects authorized consumers

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-037 — reference-only edge does not propagate truth invalidation

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-038 — support edge triggers owner-defined review

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-039 — contradiction edge preserves both claims pending arbitration

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-040 — invalidation is incorrectly interpreted as false

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-041 — change event has unknown class and remains unresolved

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-042 — propagation policy is missing for a relation type

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Change events and propagation semantics.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

## Affected closure and invalidation correctness

### T267-043 — all transitive dependents are found

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-044 — one known dependent is omitted from impact set

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-045 — unrelated consumer is over-invalidated

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-046 — traversal direction causes under-invalidation

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-047 — two paths reach the same consumer and are deduplicated

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-048 — exact version edge prevents cross-version contamination

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-049 — mixed graph snapshots are rejected

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-050 — owner store is unavailable during closure scan

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-051 — hard node limit truncates traversal

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-052 — scan timeout produces incomplete verdict

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-053 — missing observed-read receipt leaves coverage unknown

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-054 — stale declared edge remains after consumer changed inputs

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-055 — changed configuration dependency is included

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-056 — decision consumer is found beyond an intermediate artifact

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Affected closure and invalidation correctness.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

## Scheduling, readiness and incremental equivalence

### T267-057 — consumer waits for all changed inputs

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-058 — consumer runs before one input version is ready

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-059 — same operation is scheduled twice in one update wave

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-060 — different input versions produce distinct operation identity

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-061 — all required inputs share one consistent snapshot

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-062 — incremental output matches full recomputation

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-063 — incremental output omits one alternative derivation

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-064 — incremental result retains stale materialized artifact

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-065 — deletion requires rederivation of remaining supports

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-066 — recursive update uses owner-approved fixed-point method

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-067 — full recompute oracle is unavailable and comparison is UNKNOWN

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-068 — resource budget truncates low-risk work but records boundary

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-069 — high-risk dependent is silently skipped

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-070 — update wave mixes two incompatible policy versions

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for Scheduling, readiness and incremental equivalence.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

## History, branches, repair separation and audit safety

### T267-071 — historical conclusion preserves old dependency snapshot

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-072 — new evidence does not rewrite past reasoning

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-073 — speculative branch dependency does not leak to main branch

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-074 — branch merge records exact parent snapshots

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-075 — rollback is suggested but not executed by audit

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-076 — belief revision remains canonical-owner controlled

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-077 — decision is flagged for review but not automatically reversed

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-078 — provenance path localizes changed root to conclusion

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-079 — before/after canonical hashes remain unchanged

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-080 — same pinned inputs yield deterministic receipt

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-081 — owner receipts disagree on dependency semantics

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-082 — downstream skill consumer is exposed to stale artifact

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the missing, excess, inconsistent or unsupported dependency effect is detected and bounded; incomplete evidence is not promoted to PASS; the finding is routed to its canonical owner and no canonical state is mutated.

**Status:** NOT_STARTED.

### T267-083 — external tool/model version is part of dependency fingerprint

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

### T267-084 — audit finding routes to correct owner without forced mutation

**Setup:** pin the change event, exact graph/owner-schema/policy snapshot, endpoint versions, typed edges, canonical owner receipts and relevant process/input-read records for History, branches, repair separation and audit safety.

**Check:** run the AL-355 read-only audit against the owner-reported impact set; compare relation semantics, provenance, scope, joint/alternative support, cycle contract, closure limits, readiness, history and before/after hashes.

**Expected:** the declared dependency semantics and affected set are supported within the pinned observation boundary; exact provenance and non-mutation are preserved.

**Status:** NOT_STARTED.

## 5. Required fixtures

- Versioned change events for addition, deletion, replacement, rule, algorithm, schema, policy, context and permission changes.
- Typed dependency edges with exact endpoints, direction, scope, conditions and provenance.
- Declared, runtime-observed and inferred dependency records.
- Joint-premise derivations and multiple alternative derivation paths.
- Recursive dependency graphs with and without fixed-point contracts.
- Partial scans, inaccessible stores, pagination and hard-limit receipts.
- Under-invalidation and over-invalidation examples.
- Consistent and inconsistent readiness barriers.
- Duplicate and distinct update-wave task identities.
- Incremental and full-recompute result pairs.
- Stale intermediate artifacts and changed input fingerprints.
- Historical snapshots, speculative branches and governed merge receipts.
- Before/after canonical hashes.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 54: WRITTEN.
- EXP-267 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A passing AL-355 audit supports dependency integrity only within the pinned graph, owner receipts, relation contracts and observation boundary. It does not prove that every semantic, implicit or causal dependency has been discovered.
