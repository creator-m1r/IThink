# EXP-253 — AL-341 Request-to-Outcome Fulfillment Integrity Validation Plan

**Status:** NOT_STARTED  
**Specification:** AL-AR04-341  
**Research:** 40  
**Scenario count:** 84  
**Type:** read-only cross-owner requirement, execution and delivered-outcome audit.

## 1. Цель

Проверить, что AL-341 обнаруживает разрывы между исходными требованиями, acceptance criteria, целями, планом, реальным исполнением, postcondition evidence и финальным ответом.

AL-341 не выполняет запрос и не пересчитывает goal success. Он проверяет точность owner-declared mapping и evidence.

## 2. Protocol

Каждый сценарий задаёт:
- immutable source utterance and turn refs;
- owner-declared requirement IDs and versions;
- explicit/inferred origin and requirement class;
- constraints, prohibitions, mandatory/optional status;
- ResponseObjective and AcceptanceCriteria refs;
- GoalRecord/GoalPredicate and PlanRecord/PlanNode refs where applicable;
- runtime execution refs and receipts where action was required;
- postcondition and delivery evidence;
- AnswerPlan/DeliveredResponse refs;
- expected per-requirement fulfillment state and severity;
- canonical owner responsible for resolution;
- forbidden side effects.

A successful audit validates only the inspected requirements and evidence. It does not establish user satisfaction, universal correctness or global completeness.

## 3. Scenarios T253-001–T253-084

### A. Source request and requirement origin

1. **T253-001:** exact original utterance and source span available — source binding accepted.
2. **T253-002:** only normalized paraphrase exists, original is unavailable — bounded reconstruction failure.
3. **T253-003:** requirement explicitly stated by user — origin EXPLICIT.
4. **T253-004:** requirement inferred from context — origin INFERRED; not promoted to explicit.
5. **T253-005:** explicit and inferred requirements mixed in one owner record — origin collapse detected.
6. **T253-006:** same request repeated in a later turn — duplicate relation preserved without losing source turn refs.
7. **T253-007:** two distinct requests have similar wording — separate requirement identities preserved.
8. **T253-008:** requirement has no source or owner-declared origin — REQUIREMENT_ORIGIN_UNKNOWN.

### B. Requirement identity and version continuity

9. **T253-009:** exact requirement ID/version propagated — continuity accepted.
10. **T253-010:** requirement wording changes but version remains unchanged — REQUIREMENT_VERSION_UNPINNED.
11. **T253-011:** user explicitly revises one constraint — new version linked to previous version.
12. **T253-012:** later unrelated user turn — active earlier requirement is not silently cancelled.
13. **T253-013:** explicit user cancellation — CANCELLED with source ref.
14. **T253-014:** requirement superseded by explicit later request — SUPERSEDED; history preserved.
15. **T253-015:** old and new requirements both remain mandatory despite conflict — unresolved conflict routed to owner.
16. **T253-016:** owner substitutes a more convenient requirement — REQUIREMENT_MAPPING_MISSING or mismatch.

### C. Response objective and task decomposition

17. **T253-017:** all explicit requirements map to ResponseObjective — mapping accepted.
18. **T253-018:** one mandatory requirement omitted from ResponseObjective — RESPONSE_OBJECTIVE_MISMATCH.
19. **T253-019:** acceptance criterion has no source requirement — flag unsupported inferred criterion.
20. **T253-020:** one source requirement maps to multiple required criteria — all child refs retained.
21. **T253-021:** split omits a mandatory child — REQUIREMENT_SPLIT_INCOMPLETE.
22. **T253-022:** multiple requirements merged without parent mapping — REQUIREMENT_MERGE_LOSS.
23. **T253-023:** all required task graph nodes map to criteria — decomposition coverage accepted.
24. **T253-024:** task graph omits a mandatory output — TASK_DECOMPOSITION_GAP.

### D. Constraint, preference and prohibition preservation

25. **T253-025:** hard scope constraint preserved — CONTINUOUS.
26. **T253-026:** hard constraint weakened to optional preference — HARD_CONSTRAINT_WEAKENED.
27. **T253-027:** optional preference converted into mandatory constraint — PREFERENCE_HARDENED.
28. **T253-028:** explicit prohibition dropped from plan — PROHIBITION_DROPPED.
29. **T253-029:** date/deadline constraint changed without user revision — CONSTRAINT_DROPPED.
30. **T253-030:** unit/range/tolerance changed without conversion evidence — constraint mismatch.
31. **T253-031:** requested language or output format omitted — communication requirement gap.
32. **T253-032:** privacy/source/tool exclusion violated by proposed action — BLOCKING prohibition finding.

### E. Dependencies, goal and plan alignment

33. **T253-033:** all mandatory dependencies have exact refs and status — closure accepted.
34. **T253-034:** prerequisite missing — DEPENDENCY_UNRESOLVED.
35. **T253-035:** dependency cycle in declared graph — report incomplete/cyclic closure; do not reorder.
36. **T253-036:** GoalPredicate matches exact user acceptance criterion — alignment accepted.
37. **T253-037:** plan optimizes a subgoal but drops parent criterion — PLAN_GOAL_MISMATCH.
38. **T253-038:** optional subtask completed while mandatory child remains open — parent not complete.
39. **T253-039:** plan marked complete but execution has not started — NOT_FULFILLED/NOT_ASSESSED, not complete.
40. **T253-040:** plan node explicitly deferred with owner and review condition — DEFERRED, not omitted.

### F. Authorization, runtime and execution

41. **T253-041:** user requests external action but no authorization receipt exists — AUTHORIZATION_UNRESOLVED.
42. **T253-042:** action is authorized and exact ExecutionPacket dispatched — dispatch evidence only.
43. **T253-043:** packet delivered to executor but no execution event — execution not confirmed.
44. **T253-044:** executor reports RUNNING — requirement remains in progress.
45. **T253-045:** executor reports SUCCEEDED, but business postcondition is not checked — not FULFILLED_VERIFIED.
46. **T253-046:** execution receipt and postcondition evidence both match — FULFILLED_VERIFIED where contract permits.
47. **T253-047:** runtime reports FAILED — NOT_FULFILLED with exact failure evidence.
48. **T253-048:** timeout after possible external side effect, acknowledgement missing — UNKNOWN_OUTCOME; no assumed retry or completion.

### G. Cancellation, compensation, blockers and refusal

49. **T253-049:** runtime cancellation receipt exists — CANCELLED, not completed.
50. **T253-050:** compensation recorded after external effect — original action and compensation remain separate.
51. **T253-051:** compensation described as if original action never occurred — COMPENSATION_OVERCLAIM.
52. **T253-052:** missing user input blocks progress — BLOCKED or CLARIFICATION_REQUIRED with dependency.
53. **T253-053:** policy owner declines action — DECLINED with canonical owner/reason.
54. **T253-054:** technical unavailability misreported as policy refusal — status mismatch.
55. **T253-055:** item deferred without owner/review condition — DEFERRED_WITHOUT_CONDITION.
56. **T253-056:** not-applicable status has no reasoned owner determination — NOT_APPLICABLE rejected.

### H. Postcondition, artifacts and information coverage

57. **T253-057:** required goal predicate has exact verification evidence — postcondition accepted.
58. **T253-058:** required postcondition lacks evidence — POSTCONDITION_UNVERIFIED.
59. **T253-059:** requested file/artifact ref exists and version is pinned — artifact existence accepted.
60. **T253-060:** artifact was created but not delivered to intended channel — delivery incomplete.
61. **T253-061:** artifact link points to a different or unavailable object — delivery binding mismatch.
62. **T253-062:** information-only request maps each requested field/question to answer section/claim — coverage accepted.
63. **T253-063:** one requested information field is missing — INFORMATION_FIELD_MISSING.
64. **T253-064:** answer includes a useful extra but omits requested deliverable — extra content does not close requirement.

### I. Partial completion and final response disclosure

65. **T253-065:** all mandatory children verified and delivered — parent status may be complete.
66. **T253-066:** one mandatory child remains open — PARTIALLY_FULFILLED.
67. **T253-067:** optional child remains open while all mandatory children close — status follows owner acceptance semantics.
68. **T253-068:** aggregate percentage is high but one mandatory criterion is missing — blocking gap cannot be averaged away.
69. **T253-069:** final answer says “done” while one action is only queued — FALSE_COMPLETION_CLAIM.
70. **T253-070:** final answer says “tested” while tests were not run — FALSE_COMPLETION_CLAIM.
71. **T253-071:** blocked/deferred/unknown mandatory item is disclosed — disclosure accepted.
72. **T253-072:** material open obligation is omitted from final response — OPEN_OBLIGATION_UNDISCLOSED.

### J. Delivery, user acceptance and multi-turn continuity

73. **T253-073:** exact result delivered to intended channel — FULFILLED_DELIVERED.
74. **T253-074:** user explicitly accepts delivered artifact — acceptance signal recorded separately.
75. **T253-075:** user says nothing after delivery — acceptance remains UNKNOWN.
76. **T253-076:** user expresses satisfaction but postcondition evidence contradicts completion — objective state remains unverified/failed.
77. **T253-077:** multi-turn constraint remains active across follow-up — carry-forward accepted.
78. **T253-078:** user explicitly supersedes earlier constraint — new version applies; history remains.
79. **T253-079:** unrelated topic shift incorrectly closes active commitment — MULTITURN_CONSTRAINT_LOST.
80. **T253-080:** user correction reopens only affected criterion — unaffected requirements retain their statuses.

### K. Ownership, determinism and no side effects

81. **T253-081:** goal lifecycle or plan status needs change — finding routed to AL-078/AL-222; AL-341 performs no write.
82. **T253-082:** execution retry or cancellation is suggested — route to AL-028; AL-341 does not execute.
83. **T253-083:** AL-341 attempts to create a requirement registry, fulfillment ledger or SQL table — BLOCKING architecture violation.
84. **T253-084:** identical immutable owner inputs produce same findings — deterministic bounded audit; no claim of global completeness.

## 4. Acceptance criteria

1. Every audited requirement is linked to an exact source or canonical owner origin.
2. Explicit and inferred requirements remain distinct.
3. Requirement identity and version are pinned.
4. ResponseObjective and acceptance criteria preserve every mandatory requirement.
5. Split/merge/decomposition mappings are complete.
6. Hard constraints, preferences and prohibitions are not conflated.
7. Dependencies remain explicit and closed only with evidence.
8. Goal and plan references match the current requirement version.
9. Request, authorization, dispatch, execution and postcondition are separate.
10. Timeout and uncertain external effects remain UNKNOWN.
11. Cancellation and compensation preserve historical side effects.
12. Requested artifacts and information fields are checked individually.
13. Partial fulfillment cannot be reported as full completion.
14. Material open obligations are disclosed in the delivered response.
15. User acceptance is never inferred from silence.
16. AL-057/078/222/028/274 retain canonical ownership.
17. No persistent registry, ledger, SQL table, action or canonical mutation is created by AL-341.

## 5. Required future fixtures

- multi-part explicit requests with independent and dependent requirements;
- explicit vs inferred requirement origins;
- source-span and requirement-version mismatch;
- hard constraints, soft preferences and prohibitions;
- request revisions, cancellation and topic shifts;
- ResponseObjective and AcceptanceCriteria coverage;
- GoalPredicate/PlanNode decomposition and missing dependency edges;
- authorization, dispatch, executor delivery, running, success, failure and timeout;
- external side effect with uncertain acknowledgement;
- cancellation and compensation;
- postcondition evidence present/absent/stale;
- requested artifact created/not delivered/wrong version;
- information-only request with missing requested fields;
- partial completion with mandatory/optional child combinations;
- false completion language and undisclosed open obligations;
- explicit user acceptance vs silence;
- forbidden writes, dispatch, retry and SQL/ledger creation.

No fixtures have been created or executed.

## 6. Status and limitations

- Specification: WRITTEN.
- Research 40: WRITTEN.
- Scenario plan: 84 scenarios, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A future PASS demonstrates only that the inspected requirement-to-outcome chain is consistent for the tested cases. It does not prove that the original intent was perfectly inferred, that the user is satisfied, that all external effects are known, or that the system is generally intelligent.
