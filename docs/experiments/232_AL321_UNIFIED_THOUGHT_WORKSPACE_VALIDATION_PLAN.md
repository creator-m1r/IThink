# EXP-232 — AL-AR04-321 Unified Thought Workspace validation plan

**Architecture:** AL-AR04-321  
**Status:** NOT_STARTED  
**Maturity:** L1 design-only validation plan  
**Execution status:** No test in this document is claimed as executed.  
**Implementation status:** No runtime implementation is implied.  
**Execution policy:** Do not trigger GitHub Actions/CI for intermediate documentation commits. Run validation only through an explicitly approved project workflow.

## 1. Purpose

This plan defines falsifiable checks for the workspace model, typed artifacts, representation mappings, publication contracts, scheduling, conflict containment, resource accounting, checkpoint/recovery, replay, privacy and cross-architecture adapters.

A scenario is a specification until a test harness, fixtures, evaluator version, run record and reproducible result exist. A passing schema check is not evidence of cognitive capability or semantic correctness.

## 2. Required fixture manifest

Every execution must record:
- fixture_set_id and immutable fixture digest;
- IThink commit SHA;
- schema and migration versions;
- algorithm and adapter versions;
- runtime and database versions;
- locale, timezone, units and rounding policy;
- deterministic seed where applicable;
- CPU/RAM/time budgets;
- expected result and oracle provenance;
- actual result, trace, deviations and reviewer.

Fixtures must include positive, negative, ambiguous, incomplete, conflicting, stale, malformed, privacy-restricted and resource-exhaustion cases. Test data must not contain real personal secrets.

## 3. Scenarios T321-01–T321-50

### Workspace identity, scope and lifecycle
1. **T321-01 — Unique identity:** create two workspaces with distinct owners/scopes; verify stable IDs do not collide and audit events identify each owner.
2. **T321-02 — Required scope:** omit scope; creation must be rejected and no READY workspace may appear.
3. **T321-03 — Scope escalation:** attempt to import an artifact outside workspace scope; require explicit bridge and allowlist.
4. **T321-04 — Lifecycle legality:** submit illegal state transitions; verify rejection and immutable lifecycle trace.
5. **T321-05 — Ownership boundary:** a non-owner requests write access; verify access denial without leaking payload.

### Typed objects and representation views
6. **T321-06 — Typed object registration:** register valid and invalid object types; validate schema and stable identity.
7. **T321-07 — Ambiguous entity identity:** create two similar entities with insufficient evidence; verify no automatic merge.
8. **T321-08 — Multiple views:** attach language, symbolic and graph views to one entity; verify each view preserves its own schema and lineage.
9. **T321-09 — Lossy mapping:** remove a quantifier or negation during transformation; verify RepresentationLossRecord and LOSSY status.
10. **T321-10 — Temporal qualifier preservation:** transform a statement with valid-time interval; verify interval survives or is explicitly recorded as lost.
11. **T321-11 — Unit mismatch:** compare incompatible physical units; verify normalization or NOT_COMPARABLE, never silent numeric comparison.
12. **T321-12 — View access control:** transform a restricted source; verify privacy label is not downgraded.

### Publication and read/write contracts
13. **T321-13 — Staged isolation:** attempt to read staged artifact from a consumer that accepts only published artifacts; access must be denied.
14. **T321-14 — Atomic publication:** inject failure at each validation stage; verify no partial current version is visible.
15. **T321-15 — Provenance completeness:** omit a required source or operation reference; publication must fail.
16. **T321-16 — Epistemic status preservation:** publish a hypothesis; verify it remains HYPOTHESIS and is not upgraded by publication.
17. **T321-17 — Exact version read:** update artifact after consumer manifest creation; verify consumer still reads its pinned version.
18. **T321-18 — Stale input before commit:** mutate dependency after calculation; verify commit rejection or explicit stale exception.

### Scheduler and resource management
19. **T321-19 — Eligibility:** omit one required input; operation remains WAITING_DEPENDENCY with reason.
20. **T321-20 — Deterministic tie-break:** run same queue state repeatedly; verify identical selected operation.
21. **T321-21 — Hard constraint precedence:** high-priority task violates policy; lower-priority eligible task is selected instead.
22. **T321-22 — Resource reservation race:** two operations request the final available resource; ensure atomic reservation prevents overcommit.
23. **T321-23 — Lease expiry:** expire reservation; verify safe release only after confirming operation stopped.
24. **T321-24 — Fairness:** maintain a low-priority eligible task under sustained arrivals; verify bounded starvation under configured policy.
25. **T321-25 — Resource exhaustion:** exceed RAM/time budget; verify controlled stop, trace and checkpoint policy.

### Conflicts, dependencies and reconciliation
26. **T321-26 — Value conflict:** two incompatible values for same entity/context; preserve both and create conflict record.
27. **T321-27 — Context separation:** same entity has different values in disjoint contexts; verify no false global conflict.
28. **T321-28 — Temporal conflict:** values apply to distinct intervals; verify temporal qualifiers are compared.
29. **T321-29 — Conflict containment:** block dependent operations but allow independent branch to continue.
30. **T321-30 — Reconciliation lineage:** resolve a conflict using new evidence; verify old evidence and rejected candidates remain auditable.
31. **T321-31 — Dependency cycle:** introduce an unapproved cycle; block it and report strongly connected component.
32. **T321-32 — Iterative termination:** approve a loop with bounded iterations; verify stop criterion and budget enforcement.
33. **T321-33 — Cross-stream handoff:** consumer rejects incompatible type; source artifact remains intact and handoff is rejected.
34. **T321-34 — Duplicate delivery:** replay same handoff idempotency key; verify no duplicate artifact or side effect.

### Checkpoint, recovery and replay
35. **T321-35 — Checkpoint integrity:** corrupt digest; recovery must not reach READY.
36. **T321-36 — Event reconciliation:** append events after checkpoint; verify ordered replay and no missing committed events.
37. **T321-37 — Unknown external outcome:** simulate crash after external request but before acknowledgement; prohibit blind retry.
38. **T321-38 — Deterministic replay:** same manifest/runtime/seed; compare output digest and structured result.
39. **T321-39 — Replay mismatch:** alter algorithm version or locale; detect mismatch and explain incompatible environment.
40. **T321-40 — Recovery scope:** corrupt one stream; isolate failure without resetting unrelated workspace streams.

### Privacy, governance and architecture integration
41. **T321-41 — Workspace bridge allowlist:** transfer permitted artifact fields only; reject unlisted fields.
42. **T321-42 — Retention policy:** attempt export after retention expiry; verify policy decision and audit.
43. **T321-43 — Human approval scope:** approval for one artifact cannot authorize another artifact or operation.
44. **T321-44 — External content as data:** embedded instruction in an imported document must not alter access policy or system authority.
45. **T321-45 — AL320 continuity:** attach result to exact dialogue thread; do not close unresolved question solely because a candidate artifact exists.
46. **T321-46 — AL311 epistemics:** import CONFLICTED/UNKNOWN knowledge; verify status and provenance are preserved.
47. **T321-47 — AL319 research handoff:** hypothesis handoff creates research proposal only; it must not start an experiment automatically.
48. **T321-48 — AL274 answer construction:** response builder receives approved fragments and uncertainty; drafts are excluded unless explicitly allowed.
49. **T321-49 — Explanation coverage:** every factual claim in explanation maps to trace/evidence; reconstructed steps are labelled as reconstruction.
50. **T321-50 — End-to-end recovery:** create workspace, run multiple streams, create a conflict, checkpoint, interrupt, recover, reconcile and produce final completeness assessment with full provenance.

## 4. Acceptance criteria

A scenario passes only when:
- actual result matches the expected result;
- no forbidden state transition occurred;
- trace and provenance are complete for the tested operation;
- error behavior is explicit and bounded;
- test oracle is independent of the component under test;
- fixture digest and runtime configuration are recorded;
- reviewer can reproduce the result.

Critical security, privacy, provenance, versioning and unknown-outcome scenarios are release blockers. Averages cannot mask a critical failure.

## 5. Reporting

Each execution report must classify each scenario as PASS, FAIL, BLOCKED, NOT_RUN, NOT_APPLICABLE or INCONCLUSIVE. Include logs, exact commit SHA, environment, fixture digest, failures, deviations and reviewer. Do not convert NOT_RUN into PASS or infer full-system capability from a subset of passing scenarios.

## 6. Current result

**NOT_STARTED.** T321-01 through T321-50 are planned scenarios only. No PHP lint, unit test, integration test, load test, benchmark, GitHub Actions run or independent validation is claimed by this document.
