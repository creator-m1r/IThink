# EXP-353 — AL-440 Working Memory, Active State and Context Continuity Validation Plan

**Catalogue:** 96 scenarios, eight groups × 12. **Initial status:** all NOT_STARTED. Scenario design is not test execution.

Every run records scenario ID, fixture IDs/hashes, cognitive identity, context/task-set revisions, item/binding IDs, source and epistemic lineage, owner revisions, capacity profile, state deltas, checkpoint digest, continuity certificate, expected/actual result, verdict and reviewer. Unknown inputs remain UNKNOWN. No CI is required.

## Group A — Context, items and provenance (T353-001–012)
1. T353-001 Context opens with one unified cognitive identity.
2. T353-002 Missing task authority yields BLOCKED.
3. T353-003 Item preserves source owner and source revision.
4. T353-004 Activation does not promote item to fact.
5. T353-005 Provisional entity remains provisional.
6. T353-006 Epistemic status survives item transformation.
7. T353-007 Temporal and entity scope remain explicit.
8. T353-008 Original payload remains linked after normalization.
9. T353-009 Incompatible context item is deferred or rejected with reason.
10. T353-010 Working set preserves incomplete status when dependency is missing.
11. T353-011 Duplicate detection uses identity evidence.
12. T353-012 Item lineage is reconstructable.

## Group B — Bindings, task sets and gating (T353-013–024)
13. T353-013 Temporary role binding does not mutate canonical relation.
14. T353-014 Item identity differs from binding identity.
15. T353-015 Binding type constraint violation is rejected.
16. T353-016 Atomic multi-binding update cannot expose partial valid state.
17. T353-017 Task set retains rules and owner revision.
18. T353-018 Procedural rule is not misclassified as declarative fact.
19. T353-019 Input gate distinguishes admission, defer and reject.
20. T353-020 Update gate distinguishes item update from binding update.
21. T353-021 Goal change triggers controlled task-set replacement.
22. T353-022 Previous task set remains resumable.
23. T353-023 Irrelevant input cannot overwrite protected premise.
24. T353-024 Gate decision is auditable.

## Group C — Maintenance, updates and capacity (T353-025–036)
25. T353-025 Maintenance has explicit dependency/review reason.
26. T353-026 Active capacity is bounded by task profile.
27. T353-027 No universal item-count constant is imposed.
28. T353-028 Capacity pressure produces explicit action plan.
29. T353-029 Overflow never silently truncates payload.
30. T353-030 Deactivation preserves canonical reference.
31. T353-031 Latent item reactivation validates context.
32. T353-032 Expired item is not silently reactivated.
33. T353-033 AL-434 throttle reduces demand or pauses state work.
34. T353-034 AL-439 retains attentional allocation ownership.
35. T353-035 Item update preserves prior revision.
36. T353-036 Binding update does not replace item payload.

## Group D — Premises, intermediate results and open variables (T353-037–048)
37. T353-037 Premise ledger stores source and scope.
38. T353-038 Contradictory premises coexist without deletion.
39. T353-039 Intermediate result remains provisional.
40. T353-040 Reuse does not upgrade result epistemic status.
41. T353-041 Method version and inputs remain attached to result.
42. T353-042 Open variable retains expected type.
43. T353-043 Unknown value is not filled by plausible guess.
44. T353-044 Dependent operation is blocked when required variable unresolved.
45. T353-045 Temporal order is not inferred from storage order.
46. T353-046 Entity referent does not silently switch identity.
47. T353-047 Multimodal representation retains source evidence.
48. T353-048 Contradiction resolution is delegated to correct owner.

## Group E — Retrieval, chunking and multimodal state (T353-049–060)
49. T353-049 Retrieval request routes through AL-118.
50. T353-050 Retrieved candidate passes input gate before activation.
51. T353-051 Retrieval result does not directly mutate canonical state.
52. T353-052 Chunk construction routes through AL-119.
53. T353-053 Chunk preserves source and omission accounting.
54. T353-054 Original detail remains referenced after chunking.
55. T353-055 Multimodal item preserves modality and timestamp.
56. T353-056 Paraphrase does not replace original source evidence.
57. T353-057 Cross-modal binding validates entity/time alignment.
58. T353-058 Modality quality remains attached.
59. T353-059 Inactive reference remains retrievable.
60. T353-060 Working-memory layer does not become duplicate long-term store.

## Group F — Checkpoint, continuity and resumption (T353-061–072)
61. T353-061 Checkpoint includes task set and active bindings.
62. T353-062 Checkpoint includes premises, results and open variables.
63. T353-063 Committed checkpoint is immutable.
64. T353-064 State reconstructs from checkpoint plus ordered deltas.
65. T353-065 Continuity certificate lists preserved state.
66. T353-066 Continuity certificate lists changed/stale state.
67. T353-067 Changed world premise blocks silent resumption.
68. T353-068 Changed owner revision triggers compatibility check.
69. T353-069 Stale checkpoint is not silently restored.
70. T353-070 Pending obligations survive interruption.
71. T353-071 Task switching preserves recovery path.
72. T353-072 Resume verdict can be BLOCKED/REPLAN.

## Group G — Branches, drift and synchronization (T353-073–084)
73. T353-073 Competing interpretation creates isolated branch.
74. T353-074 Branch records parent and assumptions.
75. T353-075 Branch merge checks premise compatibility.
76. T353-076 Branch merge checks entity identity and scope.
77. T353-077 Text similarity alone cannot merge branches.
78. T353-078 Context drift identifies changed assumption.
79. T353-079 Cross-task contamination is detected.
80. T353-080 Material change invalidates dependent state.
81. T353-081 Historical state remains available after invalidation.
82. T353-082 Concurrent update conflict is detected.
83. T353-083 Semantic conflict is not resolved by blind last-write-wins.
84. T353-084 One shared cognitive identity persists across branches.

## Group H — Owner boundaries, audit and lifecycle (T353-085–096)
85. T353-085 AL-439 owns attention access; AL-440 owns maintenance.
86. T353-086 AL-418 owns episodic record; AL-440 owns active context.
87. T353-087 AL-436 owns meaning integration.
88. T353-088 AL-420 owns workflow orchestration.
89. T353-089 AL-434 owns hardware resource telemetry and grants.
90. T353-090 AL-413 owns durable knowledge promotion.
91. T353-091 Working-state audit is reproducible from versions.
92. T353-092 Durable promotion requires evidence owner approval.
93. T353-093 Closing context preserves open variables and obligations.
94. T353-094 Pause creates checkpoint when resumable.
95. T353-095 End-to-end resume detects incompatible context change.
96. T353-096 Computational working memory is not reported as consciousness.

## Verdicts
PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. All scenarios start NOT_STARTED.
