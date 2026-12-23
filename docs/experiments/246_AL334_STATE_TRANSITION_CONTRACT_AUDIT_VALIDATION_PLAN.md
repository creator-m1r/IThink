# EXP-246 — AL-334 State Transition Contract Audit Validation Plan

**Status:** NOT_STARTED  
**Type:** read-only transition-contract completeness and dependency audit validation  
**Specification:** AL-AR04-334  
**Research:** 33  
**Level:** L1 plan; no implementation or test execution claimed.

## 1. Цель

Проверить, что AL-334 правильно выявляет неполные, противоречивые, устаревшие и недоступные owner-authored transition declarations, не исполняя переходы и не изменяя канонические данные.

Проверяется полнота деклараций, а не истинность доменных инвариантов и не соответствие runtime реализации.

## 2. Методика

Каждый сценарий должен содержать:
- exact owner ref and owner version;
- immutable declaration/snapshot refs;
- declared transition class and risk;
- expected audit finding or no-finding;
- expected owner routing;
- proof boundary: DOCUMENTARY, STATIC_CONTRACT, RUNTIME_EVIDENCE_REQUIRED or FORMAL_PROOF_REQUIRED;
- expected absence of side effects.

Набор включает positive, negative, boundary, adversarial and metamorphic scenarios. До выполнения необходимы fixtures от canonical owners и независимая adjudication expected results.

Все 72 сценария — NOT_STARTED.

## 3. Сценарии T246-001–T246-072

### A. Ownership, identity and versioning

1. **T246-001:** transition ref resolves to one canonical owner and exact version — audit can proceed.
2. **T246-002:** transition ref has no owner — OWNER_UNRESOLVED.
3. **T246-003:** two owners claim same transition authority — OWNER_OWNERSHIP_CONFLICT.
4. **T246-004:** schema version omitted — CONTRACT_VERSION_UNKNOWN.
5. **T246-005:** owner API inaccessible — UNKNOWN/UNAVAILABLE, not empty declaration.
6. **T246-006:** latest schema differs from pinned schema — retain pinned version and report version drift.
7. **T246-007:** legacy alias points to two candidate owners — block ownership-dependent classification.
8. **T246-008:** transition ID is locally invented by AL-334 adapter — authority violation; no local canonical ID creation.

### B. State semantics and triggers

9. **T246-009:** source and target predicates both declared — completeness check passes for these fields only.
10. **T246-010:** only status labels declared, predicates required by owner policy — SOURCE/TARGET_STATE_UNDECLARED.
11. **T246-011:** source-state predicate references unknown field — unresolved contract dependency.
12. **T246-012:** target state is outside declared owner scope — scope mismatch.
13. **T246-013:** trigger is a command but mapped as an occurred event — AL-333 semantic mismatch.
14. **T246-014:** timer trigger has no clock/timeout owner — timeout semantics unresolved.
15. **T246-015:** transition is event-triggered but event schema version missing — contract gap.
16. **T246-016:** multiple triggers are declared with distinct semantics — preserve branches; do not flatten them.

### C. Guards, authorization and preconditions

17. **T246-017:** all required guards reference versioned owner contracts — declared.
18. **T246-018:** required guard missing — GUARD_MISSING.
19. **T246-019:** guard condition is treated as authorization — AUTHORITY_DEPENDENCY_MISSING.
20. **T246-020:** authorization exists but scope excludes target object — report scope mismatch.
21. **T246-021:** authorization is stale relative to transition version — freshness gap.
22. **T246-022:** approval references previous candidate hash after proposal changed — stale approval dependency.
23. **T246-023:** transition has no permission requirement under explicit owner policy — absence is valid, not a defect.
24. **T246-024:** authority owner cannot be resolved — UNKNOWN, never assume permission.

### D. Affected state and side effects

25. **T246-025:** affected objects and fields fully declared — static declaration complete.
26. **T246-026:** write occurs but affected object absent from declaration — AFFECTED_STATE_INCOMPLETE.
27. **T246-027:** external API side effect is hidden as local mutation — HIDDEN_SIDE_EFFECT.
28. **T246-028:** transition modifies shared state but no read version/snapshot is pinned — READ_VERSION_UNBOUND.
29. **T246-029:** read dependencies are pinned but write owner missing — WRITE_OWNER_UNRESOLVED.
30. **T246-030:** derived view depends on changed source but no invalidation/refresher is declared — DERIVED_VIEW_INVALIDATION_MISSING.
31. **T246-031:** transition has no external effects under explicit contract — valid no-side-effect declaration.
32. **T246-032:** two independent state regions are declared orthogonal but share an invariant — composition risk must be declared.

### E. Invariants and cross-owner dependencies

33. **T246-033:** every required invariant resolves to owner/version/scope — reference completeness.
34. **T246-034:** invariant ref is missing — INVARIANT_REF_MISSING.
35. **T246-035:** invariant status is candidate/provisional but used as validated — maturity promotion error.
36. **T246-036:** invariant scope excludes transition context — INVARIANT_SCOPE_MISMATCH.
37. **T246-037:** invariant owner API unavailable — INVARIANT_STATUS_UNKNOWN.
38. **T246-038:** local invariant checks exist but shared cross-owner invariant is omitted — COMPOSITION_RISK_UNDECLARED.
39. **T246-039:** dependency closure references stale graph snapshot — DEPENDENCY_COVERAGE_UNKNOWN.
40. **T246-040:** all affected owners and acknowledgements are declared — static dependency declaration complete.
41. **T246-041:** one downstream consumer is inaccessible — report partial coverage, not complete.
42. **T246-042:** source transition invalidates cached belief/world/self-model view but no owner is named — invalidation gap.

### F. Safety, liveness and runtime semantics

43. **T246-043:** safety and liveness requirements are separately typed — correct distinction.
44. **T246-044:** one combined “must always finish safely” phrase obscures safety/liveness — SAFETY_LIVENESS_COLLAPSE.
45. **T246-045:** liveness depends on scheduler fairness but assumption omitted — FAIRNESS_ASSUMPTION_MISSING.
46. **T246-046:** timeout leads to owner-defined pending state, not automatic rollback — valid if semantics explicit.
47. **T246-047:** timeout is interpreted as successful completion — TIMEOUT_SEMANTICS_AMBIGUOUS.
48. **T246-048:** cancellation may occur after external side effect — require owner recovery/compensation declaration.
49. **T246-049:** pause/resume is owned by runtime subsystem — AL-334 verifies owner ref only.
50. **T246-050:** liveness guarantee is stated without runtime evidence — classify as declaration only, not verified progress.

### G. Commit, retry and recovery

51. **T246-051:** APPLIED and COMMITTED are distinct owner states — valid.
52. **T246-052:** APPLIED is mapped to COMMITTED — commit semantic collapse.
53. **T246-053:** COMMITTED is mapped to VERIFIED without verifier receipt — verification overclaim.
54. **T246-054:** transaction owner and commit point are declared — boundary completeness.
55. **T246-055:** retry exists but no idempotency contract — IDEMPOTENCY_CONTRACT_MISSING.
56. **T246-056:** rollback declared without target version or capability evidence — REVERSIBILITY_OVERCLAIM.
57. **T246-057:** compensation is a separate forward action with own authority — semantic distinction preserved.
58. **T246-058:** compensation is described as erasing history — COMPENSATION_ROLLBACK_COLLAPSE.
59. **T246-059:** recovery procedure has owner and terminal conditions — declaration complete.
60. **T246-060:** recovery is not defined for a declared failure class — RECOVERY_OWNER_MISSING.

### H. Migration, unknowns, report and authority

61. **T246-061:** schema migration includes before/after versions and compatibility scope — complete declaration.
62. **T246-062:** changed field semantics are not versioned — MIGRATION_CONTRACT_MISSING.
63. **T246-063:** unknown state is collapsed into FAILED — UNKNOWN_STATE_COLLAPSE.
64. **T246-064:** partial commit outcome is omitted — incomplete terminal semantics.
65. **T246-065:** audit report claims runtime conformance without runtime evidence — RUNTIME_CONFORMANCE_UNVERIFIED.
66. **T246-066:** audit report claims mathematical proof without formal proof artifact — proof-boundary violation.
67. **T246-067:** AL-334 writes canonical transition record — authority violation.
68. **T246-068:** AL-334 changes invariant status or grants approval — authority violation.
69. **T246-069:** same immutable inputs and rule versions produce different classifications — deterministic audit failure.
70. **T246-070:** source declaration changes between two audits — report must bind each result to exact snapshot/version.
71. **T246-071:** audit detects a gap and routes a proposal to owner without editing owner schema — expected behavior.
72. **T246-072:** all declaration checks pass — conclusion limited to static contract completeness; no claim of runtime or formal correctness.

## 4. Acceptance criteria

1. Every audited declaration is bound to exact owner, object ref, schema and contract version.
2. Source/target state semantics, trigger, guards and affected objects are distinguishable.
3. Authorization is not inferred from guard or proposal.
4. Invariant refs preserve owner, maturity, version and applicability.
5. Cross-owner dependencies and derived-view consequences are declared or explicitly UNKNOWN.
6. Composition risk is not hidden by individually valid local transitions.
7. Safety, liveness, fairness, timeout and stall semantics are not conflated.
8. Applied, committed, verified and published remain distinct.
9. Rollback, compensation, supersession, invalidation and recovery remain distinct.
10. Unknown/unavailable/partial information is not PASS.
11. Static contract completeness is not represented as runtime conformance or formal proof.
12. AL-334 causes no canonical writes, execution, approval, commit, rollback or compensation.

## 5. Required fixtures (future work)

- owner-authored transition declarations from at least three domains;
- valid and invalid state predicate references;
- cross-owner invariant dependency snapshots;
- version drift and stale approval examples;
- external side-effect and idempotency contracts;
- safety/liveness/timeout/fairness declarations;
- commit/recovery/compensation lifecycle examples;
- derived-view invalidation examples;
- inaccessible owner and partial dependency coverage cases;
- deliberately false claims of runtime conformance/formal proof;
- metamorphic pairs: add an undeclared affected field, change schema version, remove a required invariant ref, make owner unavailable, or alter the exact source snapshot.

No fixtures have been created or executed.

## 6. Status and limits

- Architecture specification: written.
- Research source review: documented.
- Scenario plan: 72 scenarios.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A future PASS means that the tested declarations meet AL-334's completeness profile. It does not prove that the declared invariant is true, the implementation follows its contract, or the system preserves all invariants under every execution.
