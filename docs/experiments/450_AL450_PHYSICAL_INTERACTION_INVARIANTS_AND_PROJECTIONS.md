# AL-AR04-450 — Physical Interaction Invariants and Read-only Projections

Companion to [AL-AR04-450](../architecture/00AR-04_AL-AR04-450_PHYSICAL_INTERACTION_MECHANICAL_REASONING.md). Documentary constraints only; no runtime enforcement is claimed.

## 63 invariants

1. AL-450 is a capability of the single AL-073 Cognitive Identity.
2. AL-423 remains the sole canonical owner of the World Model and durable world state.
3. AL-450 creates no duplicate canonical body registry, material database, mechanism store or physical-world graph.
4. Every physical-reasoning episode declares question, system boundary, bodies, regime, scale, purpose, fidelity and consequence class.
5. Every body reference resolves through canonical identity or remains an explicit identity hypothesis.
6. Every physical quantity carries a quantity kind, dimensional signature and unit.
7. Unit conversions preserve raw values and transformation lineage.
8. Dimensional homogeneity is necessary but not sufficient for equation validity.
9. Quantities with matching dimensions are not assumed to share the same semantic kind.
10. Every measurement records conditions, source, instrument and calibration where available.
11. Measured, inferred, assumed, fitted, nominal and simulated quantities remain distinct.
12. Uncertainty and dependencies are preserved for values and parameters.
13. Material properties retain source, test method, temperature, direction and material condition.
14. Appearance alone does not establish a material constant.
15. Every model declares physical regime, scale and applicability envelope.
16. System boundary and omitted components are explicit.
17. Initial and boundary conditions are explicit for each model episode.
18. Rigid-body assumptions are not silently applied to deformable systems.
19. Linear, isotropic and homogeneous material assumptions are explicit and bounded.
20. Quasi-static assumptions are explicit and checked against observed dynamics.
21. Contact mode is represented explicitly and may change over time.
22. Geometric touching alone does not prove load-bearing contact.
23. Friction models declare interface, surface conditions and applicable regime.
24. No universal friction coefficient is assumed.
25. Force and moment vectors declare frame, direction, point/axis and sign convention.
26. External loads, internal forces and constraint reactions are not conflated.
27. Action-reaction pairs are represented consistently without double-counting internal forces.
28. Free-body accounts preserve system boundaries and unresolved loads.
29. Equilibrium is not equated with stability.
30. Static balance is not treated as proof of dynamic stability.
31. Frictionless and no-slip assumptions are not silently introduced.
32. Impact models declare restitution/impulse assumptions and energy dissipation.
33. Rolling without slip is checked against relative tangential motion.
34. Joints declare degrees of freedom, limits and relevant compliance/backlash.
35. Mechanism transmission preserves ratio, direction, losses, backlash and operating limits.
36. Deformation distinguishes elastic, plastic, viscoelastic and damage hypotheses.
37. Failure hypotheses require load history, material state and relevant geometry evidence.
38. Energy accounts identify system boundary and exchanges.
39. Open-system conservation claims include relevant input/output terms.
40. Energy, work, power and force remain distinct quantities.
41. Coupled thermal, fluid, electrical or magnetic effects are declared when relevant.
42. Qualitative physical rules carry preconditions and counterexamples.
43. Heuristic predictions are not represented as full physical derivations.
44. Model fidelity is selected for task, consequence, evidence, uncertainty and cost.
45. Simulation results preserve solver, numerical method, discretization and tolerance details.
46. Convergence does not establish physical accuracy.
47. Model-to-observation comparisons use matched frames, units, conditions and time ranges.
48. Residual diagnosis preserves competing explanations.
49. Fitted parameters are not automatically promoted to measured material properties.
50. Physical feasibility is bounded by validated operating envelopes.
51. Nominal feasibility is distinguished from robust margin under uncertainty.
52. Safety hazards are hypotheses requiring qualified assessment, not autonomous certification.
53. Discriminating experiments specify instrumentation, controls, confounders and safety review.
54. AL-429 retains scientific experiment design and evidence adjudication.
55. Causal model owners retain canonical causal model ownership.
56. AL-448 retains general prediction/simulation lifecycle ownership.
57. AL-449 retains canonical spatiotemporal reasoning ownership.
58. AL-418 retains durable episodic history.
59. AL-413 governs durable knowledge promotion and provenance lifecycle.
60. AL-443 retains belief revision and dependency reconciliation.
61. AL-417 authorizes physical intervention, load testing, actuation and deployment.
62. Physical feasibility or simulation output does not authorize an external action.
63. Domain standards and qualified human engineering review remain mandatory where applicable.
64. All validation scenarios remain NOT_STARTED until actually executed.
65. CI and GitHub Actions are not required or implied by this specification.
66. Every explanation preserves source, model, parameter, assumption and applicability lineage.

## 10 read-only projections

### IM450-P01 — Physical reasoning episode

Question, system boundary, bodies, regime, scale, fidelity, consequence class and status.

### IM450-P02 — Quantity and metrology ledger

Quantity kinds, dimensions, units, raw values, conversions, instruments, calibration, conditions and uncertainty.

### IM450-P03 — Body and material profile

Canonical body references, geometry, material hypotheses, property ranges, sources and test conditions.

### IM450-P04 — Interaction and contact modes

Participants, interfaces, contact geometry, mode hypotheses, normal/tangential directions and transition evidence.

### IM450-P05 — Force, moment and load-path account

Applied loads, reactions, moments, sign conventions, system boundary, free-body accounts and unresolved terms.

### IM450-P06 — Mechanism, joints and constraints

Bodies, joints, degrees of freedom, transmission ratios, backlash, compliance, losses and limits.

### IM450-P07 — Model assumptions and applicability

Physical regime, constitutive laws, boundary conditions, idealizations, solver, tolerances and validated envelope.

### IM450-P08 — Energy, deformation and failure hypotheses

Energy storage/transfer/dissipation, deformation mode, failure candidates and supporting evidence.

### IM450-P09 — Model comparison and discrepancy diagnosis

Observed versus modeled quantities, residuals, calibration, competing diagnoses and validation status.

### IM450-P10 — Feasibility, safety and governance

Operating margins, hazard hypotheses, experiment proposals, AL-417 authorization dependencies and owner disposition.

## Projection constraints

All projections are read-only, version-aware and provenance-preserving. They must not mutate canonical bodies, materials, mechanisms, contact histories, physical parameters, model versions, beliefs, episodic memory, resource budgets, action permissions or governance outcomes. Each value must retain its quantity kind, dimensions, units, epistemic class, conditions and source lineage.
