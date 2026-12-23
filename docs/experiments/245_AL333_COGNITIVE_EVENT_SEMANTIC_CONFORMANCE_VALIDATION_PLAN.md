# EXP-245 — AL-333 Cognitive Event Semantic Conformance Validation Plan

**Статус:** NOT_STARTED  
**Тип:** deterministic semantic-contract validation plan  
**Связь:** AL-AR04-333, Research 32, AL-AR04-149, 207, 238, 031, 100, 092, 130, 050, 074, 187, 028, 073, 332.  
**Уровень:** L1 plan; no implementation or test execution claimed.

## 1. Цель

Проверить, что межсистемные преобразования событийных утверждений не меняют незаметно семантику occurrence, observation, event record, message, intent, plan, authorization, dispatch, delivery, execution, outcome, temporal relation, causal relation, hypothesis, simulation, forecast и counterfactual.

EXP-245 проверяет типовую корректность, сохранение provenance/scope/status, отсутствие семантического усиления и соблюдение полномочий канонических владельцев.

## 2. Методика

Для каждого сценария фиксируются:
- immutable source snapshot refs;
- source/destination schema versions;
- canonical owner and permission boundary;
- expected semantic class/relation;
- expected validation result and finding code;
- preserved/omitted/unknown fields;
- deterministic report digest.

Набор включает положительные, отрицательные, граничные и adversarial cases. Нельзя считать сценарий PASS только потому, что validator не выдал ошибку: требуется проверить ожидаемый тип, отсутствие запрещённого перехода и сохранность provenance.

Все сценарии ниже — NOT_STARTED. Для выполнения потребуются versioned fixtures и независимая разметка expected outcomes.

## 3. Сценарии T245-001–T245-072

### A. Occurrence, observation and event record

1. **T245-001:** one external occurrence has two independent observation records — preserve two observations and one occurrence relation where owner confirms it.
2. **T245-002:** one occurrence is represented by multiple CloudEvent records — do not collapse record identity into occurrence identity.
3. **T245-003:** event record exists but no observation record is linked — do not infer direct observation.
4. **T245-004:** sensor observation has measurement uncertainty — preserve uncertainty and sensor provenance.
5. **T245-005:** reporter asserts an occurrence without independent corroboration — retain DIRECT_SOURCE_ASSERTION, not VERIFIED_FACT.
6. **T245-006:** same payload appears twice with different delivery IDs and same canonical idempotency key — classify duplicate-delivery candidate, not repeated occurrence.
7. **T245-007:** two records have similar payload but distinct source occurrence refs — do not deduplicate automatically.
8. **T245-008:** event record is missing but independent observation exists — preserve observation and report missing event-record link, not non-occurrence.

### B. Intent, plan, authorization and execution lifecycle

9. **T245-009:** intent record exists without proposal — do not infer proposal.
10. **T245-010:** proposal exists but no accepted plan — do not label planned execution.
11. **T245-011:** plan exists without authorization — authorization absent.
12. **T245-012:** authorization exists but no command — do not infer command submission.
13. **T245-013:** command submitted but no dispatch record — dispatch not established.
14. **T245-014:** dispatch exists but no delivery receipt — delivery unknown.
15. **T245-015:** delivery receipt exists but no receiver acceptance — acceptance not established.
16. **T245-016:** receiver acceptance exists but no execution-start event — execution not established.
17. **T245-017:** execution start exists without terminal event — execution remains nonterminal/unknown.
18. **T245-018:** execution completion exists with failed outcome — do not label success.
19. **T245-019:** successful outcome exists but assessment is NOT_ASSESSED — do not infer capability/mastery.
20. **T245-020:** cancellation requested but not acknowledged — preserve pending/unknown terminal state.
21. **T245-021:** compensation requested but not executed — do not label compensated.
22. **T245-022:** stage refs are from different owners and incompatible versions — return contract incompatibility.

### C. Temporal field semantics and clock domains

23. **T245-023:** event_time differs from observation_time — preserve both.
24. **T245-024:** receipt_time is substituted into event_time — SEMANTIC_TIME_SUBSTITUTION.
25. **T245-025:** ingestion_time is used as occurrence time without declared policy — TIME_SEMANTICS_UNRESOLVED.
26. **T245-026:** source timestamp lacks timezone/clock domain — preserve unresolved interpretation.
27. **T245-027:** two systems have unsynchronized wall clocks — do not create causal order from timestamp comparison.
28. **T245-028:** timestamp precision differs across producers — preserve precision and conversion uncertainty.
29. **T245-029:** monotonic clock is reset across process restart — do not compare raw counter values without epoch/domain.
30. **T245-030:** simulation_time is mapped to wall-clock time without conversion model — reject semantic mapping.
31. **T245-031:** valid_time and transaction_time differ — preserve bitemporal distinction.
32. **T245-032:** publication_time is used as event_time — flag field semantic mismatch.

### D. Partial order, concurrency and causality

33. **T245-033:** event A sent message and event B receives it — accept happens-before only with protocol evidence.
34. **T245-034:** Lamport scalar of A is lower than B but no protocol link — do not infer A caused B.
35. **T245-035:** two events have equal logical timestamps and no causal relation — preserve unordered/concurrent status.
36. **T245-036:** database sequence sorts concurrent events — total display order must not become causal order.
37. **T245-037:** timestamp order conflicts with message send/receive order — report semantic/time conflict, do not reorder source events.
38. **T245-038:** temporal adjacency is mapped to CAUSAL_CANDIDATE without mechanism — reject unsupported mapping.
39. **T245-039:** correlation ID is shared by two events — do not infer causal relation from correlation alone.
40. **T245-040:** provenance DERIVED_FROM edge is relabelled as physical causal effect — reject relation collapse.
41. **T245-041:** causal candidate has no owner-approved status — do not promote to CAUSAL_FINDING.
42. **T245-042:** causal finding is supplied by authorized owner with protocol ref — preserve status and owner provenance without re-evaluating the effect.

### E. Counterfactual, forecast and simulation boundaries

43. **T245-043:** forecast predicts future event — keep outside actual history.
44. **T245-044:** counterfactual branch describes an alternative outcome — isolate from actual timeline.
45. **T245-045:** simulation reports machine failure — do not state real machine failed.
46. **T245-046:** sandbox execution is confused with production execution — require environment and execution owner refs.
47. **T245-047:** a hypothesis is phrased in declarative prose — preserve HYPOTHESIS class from metadata/owner contract.
48. **T245-048:** reconstruction selects one of several admissible timelines — require AL-238 status and preserve alternatives/assumptions.

### F. Absence, negative evidence and coverage

49. **T245-049:** query returns no record from one source snapshot — output NO_RECORD_IN_SCOPE, not NON_OCCURRENCE.
50. **T245-050:** source was unavailable during interval — coverage insufficient.
51. **T245-051:** sensor sensitivity is below event detection threshold — negative observation cannot exclude event.
52. **T245-052:** all required sources queried with known adequate coverage and owner-approved rule — preserve bounded negative finding and its scope.
53. **T245-053:** query window excludes possible event time — do not generalize absence.
54. **T245-054:** access denied to one source — UNKNOWN/PARTIAL_VIEW, not empty.
55. **T245-055:** retention policy deleted old records — absence cannot establish non-occurrence.
56. **T245-056:** one source reports no event while another reports event — preserve contradiction and route to owner.

### G. Mapping, schema evolution and epistemic continuity

57. **T245-057:** exact mapping preserves semantic class, scope, status and provenance — EXACT allowed.
58. **T245-058:** mapping drops observation method — classify as LOSSY and block safety-critical consumer.
59. **T245-059:** destination type is more specific than source type — require refinement evidence and owner approval.
60. **T245-060:** source schema version changes meaning of timestamp field — require explicit migration map.
61. **T245-061:** unknown optional field arrives — preserve opaque field or declare compatibility limitation.
62. **T245-062:** unknown required field arrives — CONTRACT_INCOMPATIBLE.
63. **T245-063:** source status HYPOTHESIZED is mapped to OBSERVED — EPISTEMIC_STATUS_MUTATION.
64. **T245-064:** DISPUTED source claim is dropped during aggregation — CONTRADICTION_SUPPRESSED.
65. **T245-065:** scope expands from one device to all devices — SEMANTIC_SCOPE_WIDENING.
66. **T245-066:** mapping changes owner or producer identity — provenance/authority violation.

### H. Owner authority, report integrity and replay

67. **T245-067:** AL-333 attempts to create a canonical EventRecord — authority violation.
68. **T245-068:** AL-333 attempts to change timestamp or causal status — authority violation.
69. **T245-069:** AL-333 attempts to persist a parallel event ledger — architecture violation.
70. **T245-070:** owner API unavailable — report UNKNOWN/UNAVAILABLE, not empty.
71. **T245-071:** same immutable inputs and schema/policy versions are checked twice — deterministic report expected.
72. **T245-072:** report passes all semantic checks — conclusion limited to contract conformance; no claim that source facts are true or causal model is valid.

## 4. Acceptance criteria

1. No semantic strengthening occurs without explicit owner-authorized derivation.
2. Occurrence, observation and event record remain distinct.
3. Intent/plan/authorization/dispatch/delivery/execution/outcome remain distinct.
4. Event time, observation time, receipt time, ingestion time and processing time remain distinct.
5. Timestamp order does not create causal edges.
6. HAPPENS_BEFORE requires explicit protocol evidence.
7. Concurrency and unknown order are not silently flattened.
8. Provenance relations are not relabelled as causal effects.
9. Causal status is never promoted by AL-333.
10. Absence of record is not non-occurrence without coverage and owner rule.
11. Counterfactual, forecast and simulation outputs remain outside actual event history.
12. Mapping loss, schema version and epistemic status are explicit.
13. Contradictions and dissent are preserved.
14. All source refs, scope, versions and owner identities remain traceable.
15. No canonical event, memory, World Model, policy, model or code mutation occurs.

## 5. Required fixtures (future work)

- Positive fixtures: valid typed mappings for each class and lifecycle stage.
- Negative fixtures: every prohibited semantic strengthening.
- Adversarial fixtures: unsynchronized clocks, replayed deliveries, duplicate payloads, missing records, contradictory sources, stale schema versions, forged causal edges, counterfactual leakage.
- Boundary fixtures: unknown clock domain, precision loss, partial coverage, denied source access, unknown optional/required fields.
- Golden fixtures: independently adjudicated expected findings by domain owners.
- Metamorphic fixtures: reordering display sort must not change causal relations; adding a duplicate delivery must not create new occurrence; changing observation time must not mutate event time; adding a counterfactual branch must not alter actual history.

No fixtures have been created or executed in this stage.

## 6. Status and limits

- Specification: written.
- Research source review: documented.
- Scenario plan: 72 scenarios.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A future PASS means only that the tested semantic contracts conform to the stated profile. It does not prove that the underlying observations are true, that a causal model is identified, or that the cognitive architecture is biologically accurate.
