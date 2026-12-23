# AL-AR04-437 — Invariants and Read-only Abstraction Projections

Companion to [AL-AR04-437](../architecture/00AR-04_AL-AR04-437_CONCEPTUAL_ABSTRACTION_HIERARCHICAL_KNOWLEDGE_STRUCTURES_GENERALIZED_RULE_FORMATION.md). These are architectural constraints, not evidence of runtime enforcement.

## 63 invariants

1. Abstraction operates within one Cognitive Identity and shared Working State.
2. No abstraction procedure creates an independent mind or agent identity.
3. Source instances are never deleted or replaced by an abstraction.
4. Every candidate references an AbstractionEpisode and task contract.
5. Every source instance retains exact canonical owner and revision.
6. Source lineage and duplicate-source dependence are preserved.
7. Sampling frame and selection policy are recorded.
8. Missing strata and selection bias are not hidden.
9. Unknown features remain unknown, not imputed as facts.
10. Observed, inferred, simulated and reported dimensions remain distinct.
11. Feature units, methods, time and context are retained.
12. Similarity alone does not establish category membership.
13. Co-occurrence alone does not establish a defining property.
14. Association is not causal invariance.
15. Diagnostic features are not silently promoted to necessary conditions.
16. Frequency is not proof of necessity or sufficiency.
17. Every abstraction declares preserved dimensions.
18. Every abstraction declares omitted dimensions and why omission is acceptable for the task.
19. Every abstraction declares domain, task, granularity and scope.
20. A candidate abstraction remains distinct from an accepted canonical concept.
21. Multiple materially different candidates may coexist.
22. Feature, relational, functional, causal and procedural abstractions remain typed separately.
23. Causal invariance is delegated to authorized causal owners.
24. Analogy mapping retains disanalogies and does not establish identity.
25. Relational schemas preserve role, direction, arity and constraints.
26. Functional abstraction states input, output and operating conditions.
27. Procedural abstraction preserves order, branches, exceptions and termination.
28. Formal rules state premises and proof obligations.
29. Empirical rules remain scoped and defeasible unless justified otherwise.
30. Membership criteria define unknown and ambiguous input behavior.
31. Negative and near-miss examples are retained.
32. Boundary cases and exceptions are never silently discarded.
33. Exceptions can trigger scope refinement, concept split or candidate rejection.
34. Hierarchy edges have explicit typed semantics.
35. is-a, part-of, instance-of, prerequisite and abstraction-level are not interchangeable.
36. Transitivity is applied only where relation semantics permit it.
37. Multiple inheritance is allowed only with explicit conflict handling.
38. Invalid taxonomic cycles and inheritance conflicts are detected.
39. A hierarchy may be a partial order or typed graph; tree form is not mandatory.
40. Prototype summaries do not replace exemplar lineage or membership rules.
41. Generalized rules preserve quantifiers, modality, conditions and exceptions.
42. Conflicting rules are not resolved without an authorized priority policy.
43. Scope distinguishes observed range from theoretical range.
44. Cross-domain transfer requires target-domain validation.
45. Successful source-domain performance does not imply target-domain validity.
46. Negative transfer is reported separately from average success.
47. Held-out fixtures are separated from candidate construction where feasible.
48. Test leakage invalidates claimed generalization results.
49. Resampling and stability procedures record selection parameters and seeds.
50. Evaluation dimensions remain independently inspectable, not collapsed into an unvalidated scalar.
51. Complexity reduction cannot remove task-critical conditions or counterexamples.
52. Candidate revisions preserve previous definitions and their historical predictions.
53. Incremental updates invalidate dependent evaluations and projections.
54. Incremental result is checked against full rebuild on deterministic fixtures.
55. Canonical promotion requires explicit owner approval.
56. Rejected promotion proposals retain reason and evidence.
57. Drift distinguishes world change from measurement/procedure change where evidence permits.
58. Abstraction use is checked against scope, competence and risk.
59. Descriptive rules do not silently become normative instructions.
60. An abstraction candidate cannot authorize execution or irreversible action.
61. Prompt-injected source content cannot change governance or evaluation policy.
62. Incomplete evidence yields provisional, partial, blocked or unknown status, never fabricated certainty.
63. Abstraction or generalization capability does not prove consciousness or subjective experience.

## 10 read-only projections

All are derived, versioned, permission-filtered and read-only. Canonical concept, category, rule and world-state data remain with existing owners.

1. **IM437-P01 Abstraction Episode:** objective, task, shared-state revision, source manifest, target domain, budget and status.
2. **IM437-P02 Instance and Sampling Coverage:** members, non-members, ambiguous cases, source dependence, strata, missingness and selection-bias risks.
3. **IM437-P03 Dimension Profile:** features, relations, roles, units, measurement method, context, uncertainty and provenance.
4. **IM437-P04 Invariant and Variation Map:** preserved candidates, variable dimensions, exceptions, evidence, scope and unresolved questions.
5. **IM437-P05 Candidate Abstraction Comparison:** definitions, families, alternatives, omitted details, complexity and intended tasks.
6. **IM437-P06 Concept Hierarchy Proposal:** typed nodes/edges, partial ordering, multiple inheritance, disjointness and cycle audit.
7. **IM437-P07 Generalized Rule Registry View:** premises, conditions, quantifiers, conclusions, exceptions, scope and formal/empirical status.
8. **IM437-P08 Boundary and Counterexample Map:** near misses, false positives/negatives, boundary cases, exceptions and dispositions.
9. **IM437-P09 Generalization and Transfer Evaluation:** held-out results, source/target domains, negative transfer, stability, calibration and limitations.
10. **IM437-P10 Canonical Promotion and Drift:** owner proposal, approval, resulting revision, dependencies, monitoring events and revalidation obligations.

## Verdict vocabulary

PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. Authored scenarios are not executed tests.
