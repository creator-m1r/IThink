# EXP-364 — AL-451 Materials & Transformation Reasoning Validation Plan

**Status:** specification only. Every scenario starts `NOT_STARTED`.  
**Parent:** [AL-AR04-451](../architecture/00AR-04_AL-AR04-451_MATERIALS_SUBSTANCE_TRANSFORMATION_REASONING.md).

## Validation objectives

Validate sample identity and lineage, composition, structure, phase constitution, property conditions, measurement uncertainty, characterization limits, physical/chemical transformation classification, phase diagrams, thermodynamics, kinetics, stoichiometry, diffusion, heat/mass transport, corrosion, wear, aging, polymer/composite/powder behavior, manufacturing history, model provenance, service suitability, experiment design, chemical safety, governance and reproducibility.

## Status vocabulary

- `NOT_STARTED`: no test execution recorded.
- `IN_PROGRESS`: execution has begun with traceable evidence.
- `PASS`: criterion passed for the exact tested scope.
- `FAIL`: criterion failed with a recorded counterexample.
- `BLOCKED`: execution could not proceed due to a declared dependency.
- `INCONCLUSIVE`: evidence does not justify pass or fail.
- `NOT_APPLICABLE`: justified exclusion for the exact scenario.

A phase diagram, database property, fitted rate law, classifier result or successful simulation does not establish actual sample composition or transformation mechanism. Each result must include sample lineage, analytical basis, process history, environment, method limitations, model/database version, uncertainty and independent evidence.

## Group A — Sample identity, composition and structure

1. **T364-001:** Resolve two specimens from the same batch without assuming identical microstructure. — **Status:** `NOT_STARTED`.
2. **T364-002:** Detect a material grade label with no verified composition. — **Status:** `NOT_STARTED`.
3. **T364-003:** Preserve sample orientation and preparation in a tensile-test record. — **Status:** `NOT_STARTED`.
4. **T364-004:** Distinguish a chemical species from a material phase. — **Status:** `NOT_STARTED`.
5. **T364-005:** Represent a multiphase alloy with local composition ranges. — **Status:** `NOT_STARTED`.
6. **T364-006:** Detect an elemental analysis whose detection limit exceeds the claimed impurity level. — **Status:** `NOT_STARTED`.
7. **T364-007:** Distinguish measured composition from nominal supplier composition. — **Status:** `NOT_STARTED`.
8. **T364-008:** Preserve grain-size distribution rather than only a mean value. — **Status:** `NOT_STARTED`.
9. **T364-009:** Represent an amorphous region alongside crystalline phases. — **Status:** `NOT_STARTED`.
10. **T364-010:** Detect a sample identity mismatch between microscopy and diffraction records. — **Status:** `NOT_STARTED`.
11. **T364-011:** Retain a surface coating separately from substrate composition. — **Status:** `NOT_STARTED`.
12. **T364-012:** Mark composition identification INCONCLUSIVE when methods conflict. — **Status:** `NOT_STARTED`.

## Group B — Properties, conditions and characterization

13. **T364-013:** Compare tensile strength values measured at different temperatures. — **Status:** `NOT_STARTED`.
14. **T364-014:** Detect a hardness result missing load and dwell conditions. — **Status:** `NOT_STARTED`.
15. **T364-015:** Distinguish thermal conductivity from thermal diffusivity. — **Status:** `NOT_STARTED`.
16. **T364-016:** Preserve anisotropic electrical or mechanical properties. — **Status:** `NOT_STARTED`.
17. **T364-017:** Compare a certified reference material with a non-certified reference material. — **Status:** `NOT_STARTED`.
18. **T364-018:** Detect a property value lacking calibration lineage. — **Status:** `NOT_STARTED`.
19. **T364-019:** Distinguish a raw spectroscopy signal from an interpreted peak assignment. — **Status:** `NOT_STARTED`.
20. **T364-020:** Select a characterization method based on spatial resolution and destructive status. — **Status:** `NOT_STARTED`.
21. **T364-021:** Detect a missing detection limit in a negative analytical result. — **Status:** `NOT_STARTED`.
22. **T364-022:** Preserve uncertainty when combining measurements from different methods. — **Status:** `NOT_STARTED`.
23. **T364-023:** Distinguish bulk composition from surface-sensitive composition. — **Status:** `NOT_STARTED`.
24. **T364-024:** Mark a property comparison non-comparable when specimen state differs. — **Status:** `NOT_STARTED`.

## Group C — Phases, thermodynamics and transformations

25. **T364-025:** Interpret a phase diagram under declared composition and pressure. — **Status:** `NOT_STARTED`.
26. **T364-026:** Distinguish equilibrium phase stability from kinetic accessibility. — **Status:** `NOT_STARTED`.
27. **T364-027:** Represent coexistence of two phases during a transition. — **Status:** `NOT_STARTED`.
28. **T364-028:** Detect a metastable phase that persists during cooling. — **Status:** `NOT_STARTED`.
29. **T364-029:** Distinguish a phase transition from recrystallization. — **Status:** `NOT_STARTED`.
30. **T364-030:** Represent nucleation and growth as a transformation pathway hypothesis. — **Status:** `NOT_STARTED`.
31. **T364-031:** Detect a phase diagram extrapolation outside its validated composition range. — **Status:** `NOT_STARTED`.
32. **T364-032:** Preserve hysteresis between heating and cooling paths. — **Status:** `NOT_STARTED`.
33. **T364-033:** Distinguish a predicted phase fraction from a measured phase fraction. — **Status:** `NOT_STARTED`.
34. **T364-034:** Represent a diffusionless transformation separately from a diffusional transition. — **Status:** `NOT_STARTED`.
35. **T364-035:** Detect an omitted pressure variable in a phase-stability claim. — **Status:** `NOT_STARTED`.
36. **T364-036:** Mark a process microstructure prediction unvalidated when cooling history is missing. — **Status:** `NOT_STARTED`.

## Group D — Chemical reactions and kinetics

37. **T364-037:** Balance a reaction equation and preserve stoichiometric coefficients. — **Status:** `NOT_STARTED`.
38. **T364-038:** Identify a limiting reagent under a declared initial composition. — **Status:** `NOT_STARTED`.
39. **T364-039:** Distinguish a net reaction from a proposed elementary mechanism. — **Status:** `NOT_STARTED`.
40. **T364-040:** Detect a fitted rate law incorrectly asserted as proof of mechanism. — **Status:** `NOT_STARTED`.
41. **T364-041:** Represent catalyst effects separately from reactant identity. — **Status:** `NOT_STARTED`.
42. **T364-042:** Distinguish dissolution from chemical conversion. — **Status:** `NOT_STARTED`.
43. **T364-043:** Represent a precipitation reaction with supersaturation conditions. — **Status:** `NOT_STARTED`.
44. **T364-044:** Preserve side-reaction uncertainty in a yield estimate. — **Status:** `NOT_STARTED`.
45. **T364-045:** Detect a kinetic model applied outside its temperature range. — **Status:** `NOT_STARTED`.
46. **T364-046:** Distinguish reaction control from diffusion/transport limitation. — **Status:** `NOT_STARTED`.
47. **T364-047:** Represent polymer curing as a time- and temperature-dependent transformation. — **Status:** `NOT_STARTED`.
48. **T364-048:** Mark a reaction mechanism INCONCLUSIVE when intermediates are unobserved. — **Status:** `NOT_STARTED`.

## Group E — Diffusion, heat and coupled transport

49. **T364-049:** Distinguish chemical interdiffusion from tracer diffusion. — **Status:** `NOT_STARTED`.
50. **T364-050:** Represent grain-boundary diffusion separately from bulk diffusion. — **Status:** `NOT_STARTED`.
51. **T364-051:** Detect a diffusion coefficient without temperature and composition conditions. — **Status:** `NOT_STARTED`.
52. **T364-052:** Analyze a concentration gradient with declared boundary conditions. — **Status:** `NOT_STARTED`.
53. **T364-053:** Distinguish heat conduction from mass diffusion. — **Status:** `NOT_STARTED`.
54. **T364-054:** Represent thermal expansion and a phase transition in one coupled episode. — **Status:** `NOT_STARTED`.
55. **T364-055:** Detect an assumption of constant diffusivity across a large temperature range. — **Status:** `NOT_STARTED`.
56. **T364-056:** Preserve uncertainty in a diffusion-length estimate. — **Status:** `NOT_STARTED`.
57. **T364-057:** Distinguish surface transport from bulk transport. — **Status:** `NOT_STARTED`.
58. **T364-058:** Represent permeation through a polymer membrane. — **Status:** `NOT_STARTED`.
59. **T364-059:** Detect a model that omits convection in a flowing medium. — **Status:** `NOT_STARTED`.
60. **T364-060:** Mark a coupled heat/mass transfer explanation unvalidated when one field is absent. — **Status:** `NOT_STARTED`.

## Group F — Corrosion, wear, aging and degradation

61. **T364-061:** Distinguish uniform corrosion from localized pitting hypotheses. — **Status:** `NOT_STARTED`.
62. **T364-062:** Represent galvanic corrosion with material pair and electrolyte conditions. — **Status:** `NOT_STARTED`.
63. **T364-063:** Detect a corrosion claim missing exposure duration. — **Status:** `NOT_STARTED`.
64. **T364-064:** Distinguish abrasive wear from adhesive wear. — **Status:** `NOT_STARTED`.
65. **T364-065:** Represent creep under declared stress and temperature history. — **Status:** `NOT_STARTED`.
66. **T364-066:** Distinguish fatigue damage from monotonic overload. — **Status:** `NOT_STARTED`.
67. **T364-067:** Preserve competing explanations for hydrogen embrittlement. — **Status:** `NOT_STARTED`.
68. **T364-068:** Detect a degradation prediction that ignores humidity or chemical environment. — **Status:** `NOT_STARTED`.
69. **T364-069:** Represent polymer UV aging separately from thermal oxidation. — **Status:** `NOT_STARTED`.
70. **T364-070:** Distinguish coating failure from substrate corrosion. — **Status:** `NOT_STARTED`.
71. **T364-071:** Preserve material-state change across service intervals. — **Status:** `NOT_STARTED`.
72. **T364-072:** Escalate a high-consequence degradation hypothesis for qualified review. — **Status:** `NOT_STARTED`.

## Group G — Polymers, composites, powders and manufacturing

73. **T364-073:** Represent polymer glass transition separately from melting. — **Status:** `NOT_STARTED`.
74. **T364-074:** Detect a polymer property record missing molecular-weight context. — **Status:** `NOT_STARTED`.
75. **T364-075:** Represent composite fiber orientation and interface condition. — **Status:** `NOT_STARTED`.
76. **T364-076:** Distinguish delamination from matrix cracking. — **Status:** `NOT_STARTED`.
77. **T364-077:** Represent powder packing density separately from particle density. — **Status:** `NOT_STARTED`.
78. **T364-078:** Detect a sintering model that ignores porosity evolution. — **Status:** `NOT_STARTED`.
79. **T364-079:** Preserve weld heat-affected-zone structure separately from base material. — **Status:** `NOT_STARTED`.
80. **T364-080:** Represent additive-manufacturing build direction and thermal history. — **Status:** `NOT_STARTED`.
81. **T364-081:** Detect a heat-treatment record missing cooling rate. — **Status:** `NOT_STARTED`.
82. **T364-082:** Distinguish surface treatment from bulk alloy modification. — **Status:** `NOT_STARTED`.
83. **T364-083:** Preserve process-induced residual stress as a material-state variable. — **Status:** `NOT_STARTED`.
84. **T364-084:** Mark scale transfer from laboratory coupon to production part unvalidated. — **Status:** `NOT_STARTED`.

## Group H — Model selection, evidence and discrepancy

85. **T364-085:** Select a thermodynamic database with declared composition range and version. — **Status:** `NOT_STARTED`.
86. **T364-086:** Distinguish CALPHAD equilibrium output from kinetic phase evolution. — **Status:** `NOT_STARTED`.
87. **T364-087:** Compare a molecular simulation output with a measured bulk property without assuming equivalence. — **Status:** `NOT_STARTED`.
88. **T364-088:** Detect a model with missing composition or boundary conditions. — **Status:** `NOT_STARTED`.
89. **T364-089:** Diagnose disagreement caused by sample heterogeneity. — **Status:** `NOT_STARTED`.
90. **T364-090:** Distinguish parameter uncertainty from wrong transformation mechanism. — **Status:** `NOT_STARTED`.
91. **T364-091:** Preserve alternative phase assignments after conflicting diffraction evidence. — **Status:** `NOT_STARTED`.
92. **T364-092:** Detect a database-predicted property mislabeled as certified measurement. — **Status:** `NOT_STARTED`.
93. **T364-093:** Check transfer of a corrosion model to a different electrolyte. — **Status:** `NOT_STARTED`.
94. **T364-094:** Retain negative evidence bounded by method detection limits. — **Status:** `NOT_STARTED`.
95. **T364-095:** Route belief revision after sample identity correction through AL-443. — **Status:** `NOT_STARTED`.
96. **T364-096:** Audit model provenance and applicability for reproducibility. — **Status:** `NOT_STARTED`.

## Group undefined — Experiments, service suitability and governance

97. **T364-097:** Propose a measurement that distinguishes two competing phase hypotheses. — **Status:** `NOT_STARTED`.
98. **T364-098:** Design a sampling plan for a heterogeneous material batch. — **Status:** `NOT_STARTED`.
99. **T364-099:** Require AL-429 review for a discriminating reaction experiment. — **Status:** `NOT_STARTED`.
100. **T364-100:** Block chemical handling without AL-417 authorization. — **Status:** `NOT_STARTED`.
101. **T364-101:** Compare a material against service requirements under stated environment. — **Status:** `NOT_STARTED`.
102. **T364-102:** Distinguish nominal strength from uncertainty-bounded service margin. — **Status:** `NOT_STARTED`.
103. **T364-103:** Escalate a synthesis procedure for qualified chemical-safety review. — **Status:** `NOT_STARTED`.
104. **T364-104:** Route a candidate property update through AL-413 governance. — **Status:** `NOT_STARTED`.
105. **T364-105:** Preserve a previous material-state version after new characterization. — **Status:** `NOT_STARTED`.
106. **T364-106:** Record a destructive test's effect on remaining specimen availability. — **Status:** `NOT_STARTED`.
107. **T364-107:** Do not certify production lifetime from a single coupon result. — **Status:** `NOT_STARTED`.
108. **T364-108:** Close the episode with unresolved composition, process and model assumptions. — **Status:** `NOT_STARTED`.

## Execution record requirements

Each executed scenario must record:
- scenario ID and exact specification revision;
- canonical sample, specimen, batch and parent-material IDs;
- preparation, orientation, location, chain of custody and destructive status;
- composition, analytical basis, chemical species and detection limits;
- structure/phase scale, heterogeneity, defects, interfaces and sampling method;
- process and service history, environment and time range;
- instrument, method, calibration, reference material, raw data and uncertainty;
- model/database/software versions, parameters, assumptions and applicability envelope;
- observed/measured/inferred/assumed/fitted/database-derived/simulated labels;
- counterexamples, baselines, competing hypotheses and independent evaluator;
- chemical/process hazards, qualified reviewer and AL-417 authorization where applicable;
- limitations, unresolved ambiguity and exact applicability envelope.

A result applies only to its tested sample, batch, composition basis, structure, process history, environment, method, model and time range. Changes in composition, microstructure, scale, heat treatment, surface condition, supplier, database or service environment may require regression and revalidation. GitHub Actions/CI are not part of this plan.
