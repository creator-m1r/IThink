# AL-AR04-448 — Predictive Simulation Invariants and Read-only Projections

Companion to [AL-AR04-448](../architecture/00AR-04_AL-AR04-448_PREDICTIVE_SIMULATION_MODEL_VALIDATION_COUNTERFACTUAL_REASONING.md). Documentary constraints only; no runtime enforcement is claimed.

## 63 invariants

1. AL-448 is a capability of the single AL-073 Cognitive Identity.
2. AL-423 remains the sole canonical owner of the World Model.
3. AL-448 creates no duplicate canonical World Model, entity registry or durable world-state store.
4. Every model-use episode declares purpose, target, scope, horizon, budget and evidence gates.
5. Every model reference resolves to a canonical identity, owner and exact version.
6. System boundaries, scales and omitted factors are explicit.
7. Prediction target variables have typed semantics, units, time and tolerance.
8. Model purpose is declared before selecting validation metrics.
9. Observation, model state, assumption, prediction and simulation are distinct information classes.
10. Predicted or simulated values are never silently promoted to observations.
11. Model inputs preserve provenance, timestamps, instruments, transformations and dependence.
12. Temporary task-scoped model views do not become canonical stores.
13. State variables, relations, units and identity conditions are typed and checked.
14. Transition dynamics and observation/measurement mappings are represented separately.
15. Hard constraints, soft constraints, invariants and assumptions are distinguished.
16. Alternative model structures remain available under structural uncertainty.
17. Measurement, parameter, stochastic, structural and distribution-shift uncertainty are not collapsed without justification.
18. Critical model-coherence defects block execution.
19. Prediction methods declare approximation, resolution and numerical tolerances.
20. Every prediction is bound to initial conditions, assumptions, model version and execution trace.
21. Probabilistic intervals require a declared calibration interpretation and evaluation regime.
22. Alternative trajectories have explicit scenario identity and generation policy.
23. Counterfactual scenarios identify a reference case and exact changed conditions.
24. Conditioning on observations is not conflated with intervention.
25. Causal-effect claims require justified causal structure and intervention semantics.
26. Unobserved counterfactual outcomes are not described as historical facts.
27. Uncertainty propagation preserves known uncertainty sources and limitations.
28. Every trajectory is checked against declared hard constraints and domain laws.
29. Prediction-observation comparisons require aligned context, units, timestamps and sampling.
30. Missing or incomparable observations remain explicit.
31. Prediction error diagnosis retains competing explanations when unresolved.
32. One surprising observation cannot silently rewrite canonical model structure.
33. Distribution shift and out-of-domain use are detected and reported.
34. Validation metrics match the declared model purpose and target.
35. Aggregate accuracy cannot conceal subgroup, regime or structural failures.
36. Cross-query coherence is tested in addition to isolated answer accuracy.
37. Counterfactual sensitivity and invariance are checked against declared model structure.
38. Ablation claims record which components changed and possible interactions.
39. Simulation effort is bounded and justified by consequence, uncertainty and resource cost.
40. AL-434 retains resource and homeostatic constraints.
41. AL-427 retains value and final choice authority.
42. AL-429 retains scientific experiment design and evidence synthesis.
43. Causal model owners retain causal discovery and model semantics.
44. AL-442 retains inference rules and derivations.
45. AL-443 retains belief revision and dependency reconciliation.
46. AL-421 retains evidence quality and calibration assessment.
47. AL-413 governs durable model/knowledge promotion and version retirement.
48. AL-418 retains durable episodic history.
49. AL-114/115 retain perception and sensor interpretation.
50. AL-439/440/441 retain attention, working memory and executive control.
51. AL-448 may propose canonical corrections but cannot silently apply them.
52. Every model correction preserves prior versions, evidence and rollback lineage.
53. Model applicability is bounded by a tested envelope.
54. Transfer to another domain, scale or population requires target-specific evidence.
55. Simulation-to-reality gaps are explicitly assessed.
56. Simulation success never certifies deployment safety.
57. External observations, interventions and actions require AL-417 authorization.
58. High-consequence conclusions require qualified human/domain review.
59. Model-based explanations separate entailment from empirical establishment.
60. Unknown and inconclusive results remain explicit.
61. All validation scenarios start NOT_STARTED until actually executed.
62. CI and GitHub Actions are not required or implied by this specification.
63. Every claim about model capability is bounded by exact tested versions and conditions.
64. Counterfactual conclusions report dependence on structural assumptions.

## 10 read-only projections

### IM448-P01 — Model-use episode overview

Question, target, purpose, lifecycle, canonical model versions, resource budget and owner disposition.

### IM448-P02 — Canonical model composition

Referenced World Model components, entities, variables, relations, interfaces and version lineage.

### IM448-P03 — System boundary and assumptions

Spatial/temporal scope, boundary conditions, omitted factors, assumptions and applicability envelope.

### IM448-P04 — State-transition-observation contract

Typed state, transition rules, measurement mapping, units, temporal indices and invariants.

### IM448-P05 — Uncertainty and alternative models

Measurement, parameter, structural, stochastic and shift uncertainty; competing model structures.

### IM448-P06 — Prediction and simulation trace

Initial conditions, method, settings, baseline forecasts, trajectories, counterfactual labels and resource use.

### IM448-P07 — Constraint and coherence audit

Hard/soft constraint results, temporal consistency, cross-query coherence, invariance and ablation.

### IM448-P08 — Prediction-observation discrepancy

Aligned observations, residuals, error classes, competing diagnoses, drift and out-of-domain flags.

### IM448-P09 — Validation and applicability envelope

Purpose-specific metrics, calibration, held-out tests, subgroup/regime results and transfer limits.

### IM448-P10 — Correction governance and safety

Candidate updates, AL-443/AL-413 disposition, AL-417 authorization dependencies, human review and episode status.

## Projection constraints

All projections are read-only, version-aware and provenance-preserving. They must not mutate canonical World Model state, model definitions, entity identities, belief states, durable memory, resource budgets, action permissions or governance outcomes. Observations, predictions, assumptions, simulations and counterfactuals must remain distinguishable in every projection.
