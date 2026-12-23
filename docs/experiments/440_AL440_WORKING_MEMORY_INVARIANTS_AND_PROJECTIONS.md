# AL-AR04-440 — Working Memory Invariants and Read-only Projections

Companion to [AL-AR04-440](../architecture/00AR-04_AL-AR04-440_COGNITIVE_WORKING_MEMORY_ACTIVE_MENTAL_STATE_CONTEXT_CONTINUITY.md). Documentary constraints; not evidence of runtime enforcement.

## 63 invariants

1. Working memory belongs to one shared Cognitive Identity.
2. No independent memory agent or duplicate cognitive identity is created.
3. Every active state binds a versioned WorkingMemoryContext.
4. Every item has source lineage and an epistemic status.
5. Activation does not promote a candidate to fact or durable knowledge.
6. Temporary bindings do not mutate canonical semantic relations.
7. Item identity and binding identity remain distinct.
8. Working sets are typed and context-scoped.
9. Task sets preserve rules, mappings, scope and owner revision.
10. Premises retain source, confidence, scope and validity.
11. Contradictory premises may coexist without destructive overwrite.
12. Intermediate results retain method, inputs, premises and provisional status.
13. Reusing an intermediate result does not upgrade its epistemic status.
14. Open variables remain explicit and typed.
15. Unknown values are never filled by plausible guesses.
16. Input gating records admission, deferral or rejection reason.
17. Update gating distinguishes new item, item update, binding update and task-set replacement.
18. Multi-item binding changes are atomic where required.
19. Maintenance has an explicit dependency/review reason.
20. Active state has bounded capacity; no unlimited buffer is assumed.
21. Capacity is task- and representation-dependent; no universal human item count is hard-coded.
22. Deactivation is not deletion of canonical information.
23. Inactive items retain stable retrieval references.
24. Reactivation validates context, version, expiry and provenance.
25. AL-439 owns attentional access and resource allocation.
26. AL-440 owns temporary maintenance, bindings and working-state integrity.
27. AL-118 owns retrieval.
28. AL-119 owns chunk construction and omission accounting.
29. AL-418 owns episodic/temporal durable records.
30. AL-113/423 own canonical cognitive/world synchronization.
31. AL-436 owns semantic integration and meaning construction.
32. AL-420 owns workflow/task orchestration.
33. AL-434 owns hardware telemetry and hard resource budgets.
34. AL-413 owns durable knowledge governance.
35. AL-427 owns strategic value evaluation and choice.
36. AL-429 owns scientific inquiry lifecycle.
37. Every working state has explicit temporal/entity/task scope.
38. Context changes are versioned and auditable.
39. Context drift checks include assumptions, bindings, identities and owner revisions.
40. State checkpoints are immutable after commit.
41. Checkpoints include active items, bindings, premises, results, open variables and obligations.
42. State can be reconstructed from checkpoint plus ordered deltas.
43. Continuity certificate distinguishes preserved, changed, stale and unresolved state.
44. Resumption validates current task authority and context before use.
45. Stale state is never silently resumed.
46. Task switching preserves resumable state and displaced obligations.
47. Branches isolate mutable bindings and provisional results.
48. Branch merges require premise, identity, scope and constraint compatibility.
49. Text similarity alone cannot justify branch merge.
50. Material changes invalidate only affected dependent state where possible.
51. Historical versions remain available after invalidation.
52. Concurrent updates require version/transaction conflict detection.
53. Last-write-wins is not used for semantic conflicts without owner authorization.
54. Multimodal items preserve source modality, timestamp and quality.
55. Paraphrase does not replace source evidence.
56. Overflow never silently truncates content.
57. Lossy transformations disclose loss and retain original references.
58. Capacity actions respect AL-434 grants and AL-439 attention allocation.
59. No working-memory operation authorizes physical action.
60. Working-state audit is reproducible from recorded versions.
61. Durable promotion requires AL-413 and relevant evidence owners.
62. Closing a context preserves unresolved obligations and recovery paths.
63. Computational working memory does not prove human-equivalent memory or consciousness.

## 10 read-only projections

1. **IM440-P01 Active Mental State:** cognitive identity, context revision, task set, active working set and owner revisions.
2. **IM440-P02 Working Item Register:** typed items, source, epistemic status, scope, active/latent state and lineage.
3. **IM440-P03 Temporary Binding Graph:** item-to-role, item-to-context, variable, premise and temporal bindings with validity.
4. **IM440-P04 Task Set and Premise Ledger:** active rules, premises, confidence, scope, contradictions and dependencies.
5. **IM440-P05 Intermediate Work and Open Variables:** partial results, methods, unresolved variables and blocking dependencies.
6. **IM440-P06 Active/Latent Capacity View:** active demand, binding density, maintenance/update pressure, inactive references and resource grant.
7. **IM440-P07 Checkpoint and State Delta History:** immutable snapshots, ordered deltas, event cursors and integrity digests.
8. **IM440-P08 Context Continuity and Resumption:** continuity certificates, preserved/changed/stale state and resume verdict.
9. **IM440-P09 Branch, Merge and Contamination Audit:** competing contexts, merge compatibility, identity conflicts and drift findings.
10. **IM440-P10 Owner Governance and Lifecycle:** AL-439/118/119/418/420/434/413 handoffs, policy versions, durable promotion and closure status.

## Verdict vocabulary

PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. Planned scenarios are not executed tests.
