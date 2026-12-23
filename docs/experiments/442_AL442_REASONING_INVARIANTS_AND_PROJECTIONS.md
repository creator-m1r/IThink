# AL-AR04-442 — Reasoning Invariants and Read-only Projections

Companion to [AL-AR04-442](../architecture/00AR-04_AL-AR04-442_REASONING_ENGINE_MULTI_STEP_INFERENCE_LOGICAL_THOUGHT_CONSTRUCTION.md). Documentary constraints; not evidence of runtime enforcement.

## 63 invariants

1. Inference belongs to the single shared Cognitive Identity.
2. Every inference episode has a target and context.
3. Every proposition has stable identity and typed semantic content.
4. Wording similarity does not establish proposition identity.
5. Proposition time, modality, polarity and quantifier scope are explicit.
6. Every premise has an admission status.
7. Assumptions are never silently promoted to facts.
8. Every premise preserves provenance and validity scope.
9. Every rule has an owner, schema and version.
10. Every inference step identifies its rule and inference mode.
11. Every substitution and side condition is recorded.
12. Every conclusion preserves dependency ancestry.
13. Deductive validity is relative to declared logic and semantics.
14. Validity does not establish real-world premise truth.
15. Inductive results remain ampliative and defeasible.
16. Induction records sample and selection assumptions.
17. Abduction generates candidate explanations, not proven causes.
18. Explanatory fit is distinct from empirical confirmation.
19. Analogy requires explicit source-target structural mapping.
20. Analogical transfer remains a candidate absent independent support.
21. Defeasible rules preserve exception and defeat conditions.
22. Rebutting, undercutting and undermining attacks are distinct.
23. Argumentation semantics are explicit and versioned.
24. Accepted arguments are not automatically true.
25. Contradictory propositions are retained with scope.
26. Inconsistency does not cause unintended unrestricted explosion.
27. Open-world absence is not treated as false.
28. Closed-world policy requires declared completeness.
29. Probability, confidence, support, entailment and truth are distinct.
30. Probability records model and conditioning evidence.
31. Causal claims require authorized causal assumptions/models.
32. Types, units, time and context are checked before rule application.
33. Quantifier and variable scopes are preserved.
34. Universal claims remain vulnerable to in-scope counterexamples.
35. No counterexample found does not prove universal validity.
36. Circular support is detected and blocked unless formally justified.
37. Shared evidence is not counted as independent support twice.
38. Conflicting sources retain separate provenance.
39. Rule priority is explicit; insertion order is not a policy.
40. Derivations are reproducible from input and rule versions.
41. Revisions invalidate or revalidate dependent conclusions.
42. Prior derivations remain available after revision.
43. Formal proof claims require a checkable certificate.
44. Natural-language explanations cannot add unsupported steps.
45. Ambiguity blocks or branches dependent inference.
46. Missing premises and unbound variables remain open obligations.
47. UNKNOWN is a valid result.
48. Failed proof search does not prove falsity.
49. Refutation requires a valid contrary derivation or counterexample.
50. Inference mode cannot be relabeled to inflate certainty.
51. Multi-step reasoning preserves intermediate propositions.
52. Bounded search failure is INCOMPLETE, not INVALID.
53. Candidate generalization promotion remains AL-437/179-governed.
54. Scientific adjudication remains AL-429-governed.
55. Semantic grounding remains AL-103/436-governed.
56. Analogy mapping ownership remains AL-180-governed.
57. Causal model ownership remains with causal-model owners.
58. Executive sequencing remains AL-441-owned.
59. Working-state storage remains AL-440-owned.
60. Attention allocation remains AL-439-owned.
61. Strategic value and choice remain AL-427-owned.
62. Durable knowledge promotion remains AL-413-governed.
63. Explicit inference does not establish consciousness or human-equivalent understanding.

## 10 read-only projections

1. **IM442-P01 Proposition and Premise Ledger:** proposition identity, semantic type, admission status, provenance and context.
2. **IM442-P02 Rule and Formal Semantics Registry:** rule schema, inference mode, owner, version, side conditions and exceptions.
3. **IM442-P03 Inference Episode and Derivation Graph:** target, premises, substitutions, intermediate propositions and dependency edges.
4. **IM442-P04 Deductive Proof and Certificate Register:** proof steps, formal system, checker, assumptions and verification.
5. **IM442-P05 Inductive and Abductive Candidate Register:** samples, hypotheses, explanatory dimensions, uncertainty and tests pending.
6. **IM442-P06 Analogy and Defeasible Inference Register:** mappings, transferred assumptions, defaults, exceptions and defeat conditions.
7. **IM442-P07 Argumentation, Conflict and Defeater Graph:** arguments, attack kinds, semantics, extensions and unresolved conflicts.
8. **IM442-P08 Counterexample, Sensitivity and Circularity Audit:** counterexample coverage, dependency sensitivity, cycles and leakage.
9. **IM442-P09 Uncertainty, Provenance and Revision Lineage:** model assumptions, confidence calibration, sources, revisions and invalidated descendants.
10. **IM442-P10 Explanation, Governance and Owner Handoff:** faithful explanations, candidate knowledge, scientific/causal/abstraction handoffs and AL-413 decisions.

## Verdict vocabulary

PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. Planned scenarios are not executed tests.
