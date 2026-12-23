# AL-AR04-441 — Executive Control Invariants and Read-only Projections

Companion to [AL-AR04-441](../architecture/00AR-04_AL-AR04-441_EXECUTIVE_COGNITIVE_CONTROL_GOAL_MAINTENANCE.md). Documentary constraints; not evidence of runtime enforcement.

## 63 invariants

1. Executive control belongs to the single shared Cognitive Identity.
2. Every operative goal has explicit authority and provenance.
3. Goal scope, validity and version are explicit.
4. Goal and plan are distinct state objects.
5. Goal revision requires authorized evidence and approval.
6. Strategic value and goal priority remain AL-427-owned.
7. External workflow lifecycle remains AL-420-owned.
8. Attention allocation remains AL-439-owned.
9. Working-state storage and continuity remain AL-440-owned.
10. Physical resource budgets remain AL-434-owned.
11. Scientific inquiry semantics remain AL-429-owned.
12. Metacognitive self-state remains AL-435-owned.
13. Every subgoal preserves parent and dependency references.
14. Constraints propagate to dependent goals and operations.
15. Every dispatchable operation has a versioned contract.
16. Operation contract declares owner, inputs, preconditions and outputs.
17. Operation contract declares side effects and reversibility/idempotency.
18. Operation contract declares resource estimate and verification.
19. Eligibility is checked before operation selection.
20. Readiness is distinct from authorization and execution.
21. Blocked operations cannot be dispatched.
22. Dispatch records control-state revision and evidence.
23. Returned output is not automatically verified success.
24. Goal completion requires explicit success criteria and evidence.
25. Activity or tool-call count alone is not progress evidence.
26. Progress observations retain source and criterion references.
27. Proactive and reactive control are separately represented.
28. Goal shielding cannot suppress safety or authorized revision signals.
29. Goal maintenance is checked for drift.
30. Conflicts are recorded, not silently deleted.
31. Conflict resolution is routed to its canonical owner.
32. Control errors compare expected and observed states.
33. Stalls use declared bounded thresholds.
34. Repeated identical failures cannot loop indefinitely.
35. Dead ends are distinguished from missing capability or resource denial.
36. Inhibition records reason, evidence and reconsideration condition.
37. Retry requires contract permission and explicit rationale.
38. Recovery options have stop conditions.
39. Plan revision is versioned and owner-authorized.
40. Multiple goals retain separate hierarchies and progress records.
41. Strategic trade-offs between goals route to AL-427.
42. Fairness policy prevents unexplained starvation.
43. Parallel operations require declared independence or safe synchronization.
44. Concurrent state changes use AL-440 version/transaction controls.
45. Operation sequencing respects dependency closure.
46. Policy adaptation is bounded and reversible.
47. Durable control policy changes require AL-413 governance.
48. Context or goal changes invalidate affected operations.
49. Attention requests route through AL-439.
50. Working-state requests route through AL-440.
51. Resource throttling respects AL-434 grants.
52. External actions remain subject to AL-417 authorization and verification.
53. Control debt tracks deferred and unresolved obligations.
54. A goal cannot close while blocking debt is unaccounted for.
55. Checkpoints preserve goals, task sets, operations, conflicts and owner revisions.
56. Resumption validates authority, context and operation contracts.
57. Stale checkpoints cannot be silently resumed.
58. Control explanations cite state revision, policy and evidence.
59. Audits are reproducible from recorded versions.
60. Goal cancellation requires authority.
61. Suspension preserves a recovery checkpoint when resumable.
62. Escalation identifies owner and unresolved condition.
63. Computational executive control does not prove consciousness or human-equivalent intention.

## 10 read-only projections

1. **IM441-P01 Authorized Goal Registry:** authority, scope, validity, version and status.
2. **IM441-P02 Goal Hierarchy and Constraint Propagation:** parent-child graph, dependencies, constraints and completion criteria.
3. **IM441-P03 Operative Task Set and Control State:** active task rules, policy revision, operative goal and owner revisions.
4. **IM441-P04 Operation Contract Registry:** owner, inputs, preconditions, outputs, side effects, verification and resource estimates.
5. **IM441-P05 Candidate Eligibility and Dispatch Queue:** candidates, readiness, blockers, authorization, selection and dispatch status.
6. **IM441-P06 Progress and Performance Monitor:** expected milestones, observed evidence, deviations, stalls and completion verdicts.
7. **IM441-P07 Conflict, Error and Inhibition Register:** conflict classes, control errors, blocked operations and reconsideration conditions.
8. **IM441-P08 Recovery, Replanning and Control Debt:** retries, alternatives, escalation, deferred work and outstanding obligations.
9. **IM441-P09 Multi-goal and Parallel Operation Coordination:** concurrent goal states, fairness, dependencies and synchronization conflicts.
10. **IM441-P10 Checkpoint, Explanation and Governance Audit:** snapshots, resume validation, control explanations, policy changes and owner handoffs.

## Verdict vocabulary

PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. Planned scenarios are not executed tests.
