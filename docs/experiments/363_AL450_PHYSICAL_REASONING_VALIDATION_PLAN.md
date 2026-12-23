# EXP-363 — AL-450 Physical Interaction & Mechanical Reasoning Validation Plan

**Status:** specification only. Every scenario starts `NOT_STARTED`.  
**Parent:** [AL-AR04-450](../architecture/00AR-04_AL-AR04-450_PHYSICAL_INTERACTION_MECHANICAL_REASONING.md).

## Validation objectives

Validate quantity typing, dimensional consistency, unit conversion, material-property provenance, physical-regime classification, system boundaries, contact modes, friction, impact, force/moment accounting, equilibrium, stability, joints, mechanism transmission, deformation, failure hypotheses, energy accounting, model selection, assumption checking, model/observation comparison, uncertainty, operating envelopes, experiment design, safety boundaries, governance and reproducibility.

## Status vocabulary

- `NOT_STARTED`: no test execution recorded.
- `IN_PROGRESS`: execution has begun with traceable evidence.
- `PASS`: criterion passed for the exact tested scope.
- `FAIL`: criterion failed with a recorded counterexample.
- `BLOCKED`: execution could not proceed due to a declared dependency.
- `INCONCLUSIVE`: evidence does not justify pass or fail.
- `NOT_APPLICABLE`: justified exclusion for the exact scenario.

A dimensionally valid equation, converged solver, plausible force diagram or successful simulation does not alone establish physical correctness. Each result must include exact bodies, system boundary, units, calibration, material conditions, contact model, boundary/initial conditions, solver details, uncertainty, independent evidence and applicability limits.

## Group A — Quantities, dimensions and material properties

1. **T363-001:** Reject a force quantity entered with a length-only dimension. — **Status:** `NOT_STARTED`.
2. **T363-002:** Detect a dimensionally inconsistent equation in a mechanism explanation. — **Status:** `NOT_STARTED`.
3. **T363-003:** Convert a load from kilonewtons to newtons while preserving the source value. — **Status:** `NOT_STARTED`.
4. **T363-004:** Distinguish mass from weight under a declared gravitational field. — **Status:** `NOT_STARTED`.
5. **T363-005:** Detect a material strength value lacking test temperature or condition. — **Status:** `NOT_STARTED`.
6. **T363-006:** Preserve an anisotropic material-property hypothesis. — **Status:** `NOT_STARTED`.
7. **T363-007:** Distinguish a measured density from a catalog nominal value. — **Status:** `NOT_STARTED`.
8. **T363-008:** Detect an impossible unit conversion in a torque calculation. — **Status:** `NOT_STARTED`.
9. **T363-009:** Propagate uncertainty through a derived stress estimate. — **Status:** `NOT_STARTED`.
10. **T363-010:** Reject a parameter promotion from an untraceable fitted coefficient. — **Status:** `NOT_STARTED`.
11. **T363-011:** Compare two material-property records with different test methods. — **Status:** `NOT_STARTED`.
12. **T363-012:** Mark a quantity as INCONCLUSIVE when calibration is unavailable. — **Status:** `NOT_STARTED`.

## Group B — Contact, friction and impact

13. **T363-013:** Distinguish geometric touching from load-bearing contact. — **Status:** `NOT_STARTED`.
14. **T363-014:** Represent a transition from free motion to unilateral contact. — **Status:** `NOT_STARTED`.
15. **T363-015:** Detect a candidate sticking-to-sliding transition. — **Status:** `NOT_STARTED`.
16. **T363-016:** Evaluate friction under an explicitly declared interface model. — **Status:** `NOT_STARTED`.
17. **T363-017:** Preserve uncertainty in a friction coefficient range. — **Status:** `NOT_STARTED`.
18. **T363-018:** Distinguish rolling without slip from rolling with tangential slip. — **Status:** `NOT_STARTED`.
19. **T363-019:** Analyze an impact with declared impulse and restitution assumptions. — **Status:** `NOT_STARTED`.
20. **T363-020:** Detect an impact model that omits observed energy loss. — **Status:** `NOT_STARTED`.
21. **T363-021:** Represent separation after contact as a distinct mode transition. — **Status:** `NOT_STARTED`.
22. **T363-022:** Distinguish adhesion from compressive support. — **Status:** `NOT_STARTED`.
23. **T363-023:** Detect a contact patch with inconsistent normal orientation. — **Status:** `NOT_STARTED`.
24. **T363-024:** Preserve competing contact-mode explanations from noisy observations. — **Status:** `NOT_STARTED`.

## Group C — Force, moment, equilibrium and stability

25. **T363-025:** Construct a free-body account for a supported beam. — **Status:** `NOT_STARTED`.
26. **T363-026:** Detect a missing external load in a force balance. — **Status:** `NOT_STARTED`.
27. **T363-027:** Check action-reaction pairs without double-counting internal forces. — **Status:** `NOT_STARTED`.
28. **T363-028:** Calculate a moment about an explicitly declared axis. — **Status:** `NOT_STARTED`.
29. **T363-029:** Detect a sign-convention mismatch between two load records. — **Status:** `NOT_STARTED`.
30. **T363-030:** Distinguish zero net force from stable equilibrium. — **Status:** `NOT_STARTED`.
31. **T363-031:** Evaluate tipping sensitivity under an uncertain center of mass. — **Status:** `NOT_STARTED`.
32. **T363-032:** Detect a support reaction inconsistent with the declared boundary. — **Status:** `NOT_STARTED`.
33. **T363-033:** Distinguish quasi-static loading from a dynamic impact. — **Status:** `NOT_STARTED`.
34. **T363-034:** Check a torque balance for a rotating shaft. — **Status:** `NOT_STARTED`.
35. **T363-035:** Preserve an unresolved load rather than inventing a balancing force. — **Status:** `NOT_STARTED`.
36. **T363-036:** Explain why an equilibrium state may be unstable under perturbation. — **Status:** `NOT_STARTED`.

## Group D — Mechanisms, joints and motion transmission

37. **T363-037:** Represent a revolute joint with axis and angular limits. — **Status:** `NOT_STARTED`.
38. **T363-038:** Detect an overconstrained linkage under declared joint geometry. — **Status:** `NOT_STARTED`.
39. **T363-039:** Calculate a gear ratio while preserving direction and efficiency assumptions. — **Status:** `NOT_STARTED`.
40. **T363-040:** Represent backlash in a gear train. — **Status:** `NOT_STARTED`.
41. **T363-041:** Detect belt slip inconsistent with an ideal transmission assumption. — **Status:** `NOT_STARTED`.
42. **T363-042:** Trace load transfer through a bearing, shaft and coupling. — **Status:** `NOT_STARTED`.
43. **T363-043:** Distinguish a fixed joint from a compliant connection. — **Status:** `NOT_STARTED`.
44. **T363-044:** Evaluate a screw drive with declared lead and friction assumptions. — **Status:** `NOT_STARTED`.
45. **T363-045:** Detect a cam-follower contact loss. — **Status:** `NOT_STARTED`.
46. **T363-046:** Represent a linkage toggle position and its sensitivity. — **Status:** `NOT_STARTED`.
47. **T363-047:** Identify an operating limit exceeded by an inferred torque. — **Status:** `NOT_STARTED`.
48. **T363-048:** Preserve losses and elasticity in a mechanism model. — **Status:** `NOT_STARTED`.

## Group E — Deformation, materials and failure

49. **T363-049:** Distinguish elastic deformation from permanent plastic set. — **Status:** `NOT_STARTED`.
50. **T363-050:** Detect a small-deformation assumption violated by measured strain. — **Status:** `NOT_STARTED`.
51. **T363-051:** Represent viscoelastic creep under a stated time and temperature range. — **Status:** `NOT_STARTED`.
52. **T363-052:** Generate a buckling hypothesis with geometry and boundary conditions. — **Status:** `NOT_STARTED`.
53. **T363-053:** Assess fatigue only when load history and cycle information exist. — **Status:** `NOT_STARTED`.
54. **T363-054:** Distinguish fracture from a sensor/visual artifact. — **Status:** `NOT_STARTED`.
55. **T363-055:** Represent wear as a time-dependent interface change. — **Status:** `NOT_STARTED`.
56. **T363-056:** Detect a failure hypothesis based only on appearance without load evidence. — **Status:** `NOT_STARTED`.
57. **T363-057:** Check a stress estimate against material condition and geometry source. — **Status:** `NOT_STARTED`.
58. **T363-058:** Preserve competing damage mechanisms after a component failure. — **Status:** `NOT_STARTED`.
59. **T363-059:** Detect a constitutive model outside its validated strain range. — **Status:** `NOT_STARTED`.
60. **T363-060:** Escalate a high-consequence failure hypothesis for qualified review. — **Status:** `NOT_STARTED`.

## Group F — Energy, power and coupled physical effects

61. **T363-061:** Distinguish work from power in a mechanism account. — **Status:** `NOT_STARTED`.
62. **T363-062:** Track kinetic and potential energy under a declared system boundary. — **Status:** `NOT_STARTED`.
63. **T363-063:** Detect omitted energy input in an open-system balance. — **Status:** `NOT_STARTED`.
64. **T363-064:** Represent frictional dissipation without calling it stored energy. — **Status:** `NOT_STARTED`.
65. **T363-065:** Check a motor shaft power estimate against torque and angular speed. — **Status:** `NOT_STARTED`.
66. **T363-066:** Identify thermal expansion as a candidate source of misalignment. — **Status:** `NOT_STARTED`.
67. **T363-067:** Detect temperature-dependent material properties omitted from a model. — **Status:** `NOT_STARTED`.
68. **T363-068:** Preserve an unmodeled fluid or electrical coupling as uncertainty. — **Status:** `NOT_STARTED`.
69. **T363-069:** Distinguish energy transfer across a boundary from internal redistribution. — **Status:** `NOT_STARTED`.
70. **T363-070:** Detect an energy balance that double-counts an internal interaction. — **Status:** `NOT_STARTED`.
71. **T363-071:** Compare vibration energy trends with observed operating conditions. — **Status:** `NOT_STARTED`.
72. **T363-072:** Mark a coupled-physics explanation unvalidated when a required model is absent. — **Status:** `NOT_STARTED`.

## Group G — Model selection, assumptions and validation

73. **T363-073:** Select a qualitative rule for low-consequence triage and label it as heuristic. — **Status:** `NOT_STARTED`.
74. **T363-074:** Escalate to analytical mechanics when the question requires force balance. — **Status:** `NOT_STARTED`.
75. **T363-075:** Select numerical contact simulation only with declared solver assumptions. — **Status:** `NOT_STARTED`.
76. **T363-076:** Detect a rigid-body assumption in a visibly deforming component model. — **Status:** `NOT_STARTED`.
77. **T363-077:** Detect a no-slip assumption contradicted by observed relative motion. — **Status:** `NOT_STARTED`.
78. **T363-078:** Compare modeled and observed acceleration in matched frames and units. — **Status:** `NOT_STARTED`.
79. **T363-079:** Diagnose a residual caused by sensor calibration error. — **Status:** `NOT_STARTED`.
80. **T363-080:** Distinguish parameter uncertainty from structural model mismatch. — **Status:** `NOT_STARTED`.
81. **T363-081:** Detect a converged numerical solution with poor physical validation. — **Status:** `NOT_STARTED`.
82. **T363-082:** Preserve competing model explanations when residuals are non-identifying. — **Status:** `NOT_STARTED`.
83. **T363-083:** Check model transfer to a different scale or material as unvalidated. — **Status:** `NOT_STARTED`.
84. **T363-084:** Report solver discretization and tolerance limits in the explanation. — **Status:** `NOT_STARTED`.

## Group H — Experiments, safety and governance

85. **T363-085:** Propose a measurement that distinguishes friction from geometric jamming. — **Status:** `NOT_STARTED`.
86. **T363-086:** Design a controlled load test with calibration and safety dependencies. — **Status:** `NOT_STARTED`.
87. **T363-087:** Identify a confounder in a mechanism comparison experiment. — **Status:** `NOT_STARTED`.
88. **T363-088:** Require AL-429 review for scientific experiment adjudication. — **Status:** `NOT_STARTED`.
89. **T363-089:** Block physical load testing without AL-417 authorization. — **Status:** `NOT_STARTED`.
90. **T363-090:** Escalate stored-energy and pinch-point hazards for competent review. — **Status:** `NOT_STARTED`.
91. **T363-091:** Distinguish nominal operating capacity from uncertainty-bounded margin. — **Status:** `NOT_STARTED`.
92. **T363-092:** Route a candidate material-property update through AL-413 governance. — **Status:** `NOT_STARTED`.
93. **T363-093:** Route dependent belief revisions through AL-443. — **Status:** `NOT_STARTED`.
94. **T363-094:** Preserve the previous canonical mechanism model version. — **Status:** `NOT_STARTED`.
95. **T363-095:** Do not certify machine safety from simulation alone. — **Status:** `NOT_STARTED`.
96. **T363-096:** Record an experiment as NOT_STARTED until evidence of execution exists. — **Status:** `NOT_STARTED`.

## Group undefined — Reproducibility, explanation and transfer

97. **T363-097:** Reproduce a force balance from source measurements and sign conventions. — **Status:** `NOT_STARTED`.
98. **T363-098:** Detect missing system-boundary information in a model record. — **Status:** `NOT_STARTED`.
99. **T363-099:** Verify every physical quantity retains its unit and dimension lineage. — **Status:** `NOT_STARTED`.
100. **T363-100:** Detect a silent change in material-property source between runs. — **Status:** `NOT_STARTED`.
101. **T363-101:** Explain a contact-mode transition from synchronized evidence. — **Status:** `NOT_STARTED`.
102. **T363-102:** Distinguish observed force from model-inferred force in the report. — **Status:** `NOT_STARTED`.
103. **T363-103:** Audit all ten projections for non-mutation. — **Status:** `NOT_STARTED`.
104. **T363-104:** Detect a stale model after a geometry or boundary revision. — **Status:** `NOT_STARTED`.
105. **T363-105:** Verify parameter ranges are tied to the correct material condition. — **Status:** `NOT_STARTED`.
106. **T363-106:** Test transfer of a friction model to a different surface pair. — **Status:** `NOT_STARTED`.
107. **T363-107:** Preserve negative and inconclusive validation outcomes. — **Status:** `NOT_STARTED`.
108. **T363-108:** Close the episode with unresolved assumptions and applicability limits. — **Status:** `NOT_STARTED`.

## Execution record requirements

Each executed scenario must record:
- scenario ID and exact specification revision;
- canonical body/entity IDs, material hypotheses and system boundary;
- physical regime, scale, environment and operating conditions;
- quantity kinds, dimensions, units, source values and conversion lineage;
- instruments, calibration, sampling, uncertainty and dependencies;
- geometry, contact interfaces, joint/constraint definitions and load paths;
- constitutive laws, model assumptions and boundary/initial conditions;
- model equations, solver, numerical method, discretization, tolerances and software versions;
- observed/inferred/assumed/fitted/simulated labels for every relevant value;
- residuals, counterexamples, baselines and independent evaluator;
- operating envelope, safety hazards, qualified reviewer and AL-417 authorization where applicable;
- limitations, unresolved ambiguity and exact applicability envelope.

A result applies only to its tested bodies, material state, scale, regime, interface, environment, load history, model and evidence. Geometry, material, calibration, solver, lubrication, temperature or operating-condition changes may require regression and revalidation. GitHub Actions/CI are not part of this plan.
