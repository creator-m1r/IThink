# AL-AR04-439 — Attention Invariants and Read-only Projections

Companion to [AL-AR04-439](../architecture/00AR-04_AL-AR04-439_COGNITIVE_ATTENTION_SALIENCE_DYNAMIC_ALLOCATION.md). Documentary constraints only; not evidence of runtime enforcement.

## 63 invariants

1. Attentional control belongs to one shared Cognitive Identity.
2. No independent attention agent or shadow cognitive state is created.
3. Every attention cycle binds a versioned AttentionContext.
4. Every target retains canonical identity or explicit provisional identity status.
5. Target registration does not promote content to fact or durable knowledge.
6. Authorized attentional sets trace to active goal/task/instruction owners.
7. Bottom-up salience is distinct from top-down relevance.
8. Selection history is distinct from both salience and goal relevance.
9. Salience is not treated as importance, value, urgency or truth.
10. Priority dimensions remain separately inspectable.
11. Missing dimensions remain UNKNOWN; they are not silently imputed.
12. No universal scalar is required to resolve all attentional competition.
13. Hard safety and authority constraints retain their source owner.
14. Uncertain hazards may receive verification attention without being asserted as facts.
15. Urgency requires deadline, hazard, dependency or explicit owner evidence.
16. Novelty alone does not create urgency.
17. Focus has explicit start, review and stop conditions.
18. Sustained attention is periodically checked for context and goal drift.
19. Background monitoring has bounded cadence, budget and trigger conditions.
20. Background monitoring states its missed-detection limitations.
21. Suppression never deletes or canonically rejects a target.
22. Suppressed targets can be reopened by declared trigger, audit or authorized request.
23. Repeated interruption cannot automatically create durable priority.
24. Every preemption records cause, authority, displaced work and recovery path.
25. Non-urgent switching checkpoints active context before displacement.
26. Resumption validates context fingerprint and owner revisions.
27. Stale checkpoints are not silently resumed.
28. Every meaningful deferral creates an attentional debt or explicit no-review rationale.
29. Attentional debt has owner, reason and review trigger/deadline.
30. Fairness policy cannot override safety, mandatory work or owner authority.
31. Fixation warnings are computational audit labels, not clinical diagnoses.
32. Omission causes distinguish undetected, unregistered, deprioritized, blocked and processed-but-missed.
33. Omission audits disclose observability and archive limitations.
34. Internal thoughts/memories remain labeled by origin and epistemic status.
35. Multimodal allocation respects AL-114/115 binding, timing and quality.
36. Incompatible modality values are not averaged into false agreement.
37. Working-memory active slots and maintenance demands are bounded.
38. Inactive information remains retrievable through canonical memory owners.
39. Processing depth is distinct from sampling frequency and time-on-task.
40. Divided attention requires actual independent execution capacity.
41. Concurrency checks shared-state consistency and conflicting writes.
42. If parallelism is unsupported, the system uses alternating allocation.
43. AL-427 retains value evaluation, trade-offs and strategic choice.
44. AL-420 retains task/workflow orchestration.
45. AL-434 retains hardware telemetry, hard budgets and homeostatic authority.
46. AL-438 retains anomaly and research-opportunity discovery.
47. AL-439 does not duplicate AL-438 discovery or AL-429 scientific inquiry.
48. AL-417 retains real-world observation/action supervision.
49. AL-413 retains durable knowledge and policy governance.
50. Attention requests cannot authorize physical actions or experiments.
51. Resource use traces to an AL-434 budget/grant.
52. Homeostatic throttling can pause or reduce attention allocations.
53. Selection-history influence is audited for self-reinforcing loops.
54. Thresholds are context/modality-specific unless evidence supports broader transfer.
55. Calibration distinguishes detection sensitivity from selection policy.
56. Audit conclusions preserve counterfactual and missed-input limitations.
57. Policy changes require owner review, versioning and rollback.
58. One anomaly cannot automatically rewrite durable attention policy.
59. Cycle closure preserves deferred targets, checkpoints and unresolved obligations.
60. Attention state changes preserve historical revisions and provenance.
61. A target's repeated presence does not prove importance.
62. Computational attention labels do not imply clinical diagnosis.
63. Attentional selection does not prove subjective awareness or consciousness.

## 10 read-only projections

All projections are derived, versioned and permission-filtered. Canonical goals, entities, memories, workflow and hardware telemetry remain with their owners.

1. **IM439-P01 Attention Context:** cognitive identity, shared-state revision, goals/tasks, policy, safety constraints and resource grant.
2. **IM439-P02 Attentional Target Register:** target identity/kind, source owner, modality, provenance, expiry and current disposition.
3. **IM439-P03 Salience–Relevance–History Profile:** separate bottom-up, top-down and selection-history dimensions with calibration.
4. **IM439-P04 Priority Competition:** hard constraints, factor vectors, incomparable cases, allocation rationale and owner escalation.
5. **IM439-P05 Foreground/Background Allocation:** processing mode/depth, sampling cadence, budget, triggers and stop conditions.
6. **IM439-P06 Interruption and Resumption:** preemption cause, authority, checkpoint, displaced obligations and recovery validation.
7. **IM439-P07 Working-Memory Access:** active slots, maintenance demand, retrieval requests and preserved inactive references.
8. **IM439-P08 Attentional Debt and Fairness:** deferred targets, wait age, deadlines, starvation and fairness exceptions.
9. **IM439-P09 Capture, Fixation and Omission Audit:** event histories, delay, missed signals, false captures and causal uncertainty.
10. **IM439-P10 Policy, Resource and Governance:** AL-434 grants, AL-420 coordination, calibration, policy approvals and rollback lineage.

## Verdict vocabulary

PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. A planned scenario is not an executed test.
