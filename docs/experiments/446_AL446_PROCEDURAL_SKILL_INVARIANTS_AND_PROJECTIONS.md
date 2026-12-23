# AL-AR04-446 — Procedural Skill Acquisition Invariants and Read-only Projections

Companion to [AL-AR04-446](../architecture/00AR-04_AL-AR04-446_PROCEDURAL_SKILL_ACQUISITION_PRACTICE_FEEDBACK_TRANSFER.md). Documentary constraints only; no runtime enforcement is claimed.

## 63 invariants

1. All acquisition occurs within one Cognitive Identity.
2. AL-446 creates no second learner, agent, skill registry or procedural memory.
3. Every learning episode has an explicit task contract and applicability scope.
4. Skill identity resolves through canonical AL-116/AL-121 owners.
5. Prerequisites reference canonical knowledge and exact versions.
6. Prior competence is assessed from traceable performance, not self-report alone.
7. Explanation, confidence and execution performance remain separate dimensions.
8. Task-family invariants are distinguished from instance-specific details.
9. Examples retain source, author, license and generation provenance.
10. Synthetic examples are never represented as observed demonstrations.
11. Every trace preserves raw observations and observation gaps.
12. State, action and outcome alignment is explicit.
13. Partial observability is represented as unknown, not silently imputed.
14. Action preconditions distinguish necessary, sufficient, observed and hypothesized conditions.
15. Effects are inferred from state differences with alternative models retained where ambiguous.
16. Termination conditions are explicit and task-scoped.
17. Subskill reuse requires typed interfaces and context conditions.
18. Hierarchy discovery does not imply that shortest or most compressed plan is best.
19. Skill composition respects AL-121 ownership and contracts.
20. Practice progression is gated by evidence, not repetition count alone.
21. Practice examples distinguish training, tuning, validation and held-out test sets.
22. Task variants test relevant structural differences and boundary conditions.
23. Simulation records environment version, assumptions and fidelity limits.
24. Simulation success is not real-world proof or authorization.
25. Predicted and observed traces are compared stepwise.
26. Raw failed traces are immutable evidence.
27. Failure diagnosis identifies the earliest unsupported transition where possible.
28. One failure may retain multiple competing causal diagnoses.
29. Counterexamples preserve the exact condition that distinguishes the case.
30. Model revisions are versioned, scoped and reversible.
31. Corrections are not generalized beyond their evidence scope.
32. Competence dimensions remain separately reportable.
33. No universal scalar, repetition count or confidence value certifies mastery.
34. Calibration uses independent performance evidence and declared samples.
35. Practice selection respects AL-427 value and AL-434 resource ownership.
36. Attention and working-state allocation remain with AL-439/AL-440.
37. Spacing and interleaving policies are task- and evidence-dependent.
38. Recovery, interruption and safe-stop competence are assessed separately.
39. Noisy or contradictory demonstrations do not force a single action model.
40. Demonstrator-specific habits are separated from task-essential structure.
41. Transfer requires explicit source-to-target mapping.
42. Source-domain success never proves target-domain competence.
43. Negative transfer and skill interference are actively tested.
44. Skill composition is not proof of end-to-end validity.
45. Robustness claims are limited to tested perturbation envelopes.
46. Held-out evaluation prevents training and test leakage.
47. Explanation does not substitute for execution evidence.
48. Competence maturity transitions require explicit gates and owner authority.
49. High-consequence skills require qualified independent review.
50. AL-446 cannot authorize real-world action.
51. AL-417 remains owner of external action lifecycle and authorization.
52. Durable episodes remain with AL-418.
53. Canonical promotion and retirement remain with AL-413.
54. Canonical skill composition contracts remain with AL-121.
55. World Model and state mutation remain with AL-113/AL-423.
56. Scientific claim adjudication remains with AL-429.
57. Belief revision remains with AL-443.
58. Learning does not silently rewrite source knowledge or historical evidence.
59. Post-deployment feedback requires authorization and provenance.
60. Portfolio audits do not create a parallel canonical skill catalogue.
61. Every output preserves uncertainty, limitations and unresolved cases.
62. Every completion claim is bounded by task, context and evidence.
63. All scenarios start NOT_STARTED until actual execution evidence is recorded.
64. CI and GitHub Actions are not required or implied by this specification.

## 10 read-only projections

### IM446-P01 — Learning episode overview

Read-only view of task contract, current phase, dependencies, blockers and owner disposition.

### IM446-P02 — Skill identity and dependency map

Canonical skill references, prerequisite graph, versions and unresolved dependency cycles.

### IM446-P03 — Skill model and control-flow view

Typed operators, preconditions, effects, branches, loops, termination and alternative models.

### IM446-P04 — Example and demonstration provenance

Source, license, author, synthetic/observed status, trace completeness and lineage.

### IM446-P05 — Practice progression and coverage

Worked examples, guided/independent attempts, task variants, support level and branch coverage.

### IM446-P06 — Execution trace comparison

Step-aligned predicted/observed states, deviations, instrumentation gaps and raw evidence references.

### IM446-P07 — Error and revision history

Failure taxonomy, competing diagnoses, counterexamples, model versions and rollback dependencies.

### IM446-P08 — Competence and calibration profile

Separate correctness, reliability, coverage, efficiency, robustness, recovery, explanation and uncertainty.

### IM446-P09 — Transfer and interference map

Source-target mapping, changed conditions, positive/null/negative transfer and interference cases.

### IM446-P10 — Safety, governance and maturity gates

Review status, action authorization references, high-consequence gates, promotion and retirement decisions.

## Projection constraints

All projections are read-only, version-aware and provenance-preserving. They must not mutate canonical skill records, World Model state, belief state, source archives, episodic memory, task execution permissions or review outcomes. A projection must display unknown, stale, conflicting and incomplete evidence explicitly; absence of a record is not proof that an event did not occur.
