# AL-AR04-451 — Materials Invariants and Read-only Projections

Companion to [AL-AR04-451](../architecture/00AR-04_AL-AR04-451_MATERIALS_SUBSTANCE_TRANSFORMATION_REASONING.md). Documentary constraints only; no runtime enforcement is claimed.

## 63 invariants

1. AL-451 is a capability of the single AL-073 Cognitive Identity.
2. AL-423 remains the sole canonical owner of the World Model and durable material/sample state.
3. AL-451 creates no duplicate canonical sample registry, materials database, phase database or process-history store.
4. Every episode declares question, sample scope, system boundary, scale, environment, process history and consequence class.
5. Every sample reference resolves through canonical identity or remains an explicit identity hypothesis.
6. Sample preparation, location, orientation and batch lineage are preserved.
7. Nominal material grade is not treated as verified composition or condition.
8. Composition records identify analytical basis, method, detection limits and uncertainty.
9. Chemical species, phase, material grade and finished product remain distinct.
10. Structure is represented at declared length scales.
11. Atomic, crystal, microstructural and macrostructural claims are not conflated.
12. Phase coexistence and spatial heterogeneity are permitted.
13. Material properties retain conditions, direction, rate, method and uncertainty.
14. Properties are not treated as universal constants detached from specimen state.
15. Processing and service histories are explicit and versioned.
16. Heat treatment, cooling rate, atmosphere and prior deformation are not silently omitted.
17. Physical transformation and chemical reaction remain distinct.
18. Chemical reaction denotes interconversion of chemical species.
19. Net reaction and proposed elementary mechanism remain distinct.
20. Phase transition is not equated with every microstructural change.
21. Thermodynamic stability is not equated with kinetic accessibility.
22. Metastable states are retained when supported by evidence.
23. Phase diagrams declare composition, pressure, temperature and model/database assumptions.
24. Equilibrium phase predictions are not treated as process-path microstructure guarantees.
25. Diffusion type and pathway are explicitly identified.
26. Bulk, grain-boundary, surface and interface transport are not conflated.
27. Reaction rate laws do not by themselves prove a reaction mechanism.
28. Stoichiometry is balanced and material/charge accounting is explicit where applicable.
29. Limiting reagents, side reactions, yields and selectivity remain distinct.
30. Dissolution is not automatically classified as chemical reaction.
31. Mixing, dispersion, adsorption and precipitation retain distinct transformation labels.
32. Corrosion, wear, erosion, creep, fatigue and embrittlement remain separate degradation hypotheses.
33. Degradation explanations preserve exposure time and environmental conditions.
34. Polymer properties retain molecular architecture, molecular-weight distribution and processing state where relevant.
35. Composite properties retain constituent, orientation, interface and architecture information.
36. Powder/bulk properties distinguish particle state from aggregate packing and porosity.
37. Characterization methods declare sample preparation and destructive status.
38. Measurement records preserve calibration, detection limit, resolution and uncertainty.
39. Absence of detected signal is bounded by method sensitivity and sampling.
40. Raw signal, calibrated measurement, derived feature and interpretation remain distinct.
41. Classifier output is not treated as verified composition or phase identity.
42. Thermodynamic and kinetic models retain distinct assumptions and outputs.
43. Model/database/software versions and parameter provenance are preserved.
44. Model applicability is bounded by composition, scale, temperature, pressure and process range.
45. Model output does not silently overwrite measured state.
46. Correlation is not automatically a causal structure-property relation.
47. Structure-property-process relations preserve alternative explanations and negative transfer.
48. Material compatibility is assessed for declared pair, interface and environment.
49. Service suitability is limited to declared requirements and operating envelope.
50. Nominal suitability is distinct from validated lifetime and robust performance.
51. Discrepancy diagnosis preserves competing explanations.
52. Experiments specify sampling, controls, calibration and safety dependencies.
53. AL-429 retains scientific experiment design and evidence adjudication.
54. Causal model owners retain canonical causal model ownership.
55. AL-450 retains generic physical interaction and mechanical reasoning ownership.
56. AL-448 retains general prediction/simulation lifecycle ownership.
57. AL-418 retains durable episodic history.
58. AL-413 governs durable knowledge promotion and provenance lifecycle.
59. AL-443 retains belief revision and dependency reconciliation.
60. AL-417 authorizes chemical handling, synthesis, sampling, heat treatment and industrial intervention.
61. Material model output does not authorize physical or chemical action.
62. Qualified personnel and applicable standards remain necessary for testing and certification.
63. All validation scenarios remain NOT_STARTED until actually executed.
64. CI and GitHub Actions are not required or implied by this specification.
65. Every material explanation preserves sample, method, model, condition and applicability lineage.

## 10 read-only projections

### IM451-P01 — Material reasoning episode

Question, sample scope, boundary, scale, environment, process history, consequence and status.

### IM451-P02 — Sample identity and lineage

Canonical specimen, batch, preparation, orientation, location, custody and parent material.

### IM451-P03 — Composition and chemical-species ledger

Constituents, species, concentration basis, impurities, analytical method, detection limits and uncertainty.

### IM451-P04 — Structure and phase constitution

Length scales, crystal/amorphous state, phases, defects, grains, interfaces, porosity and evidence.

### IM451-P05 — Material state and process history

Thermal/mechanical/chemical history, atmosphere, cooling, curing, manufacturing and service exposures.

### IM451-P06 — Condition-dependent properties

Mechanical, thermal, electrical, magnetic, optical, chemical and transport properties with method/conditions.

### IM451-P07 — Transformation and reaction hypotheses

Physical/chemical/phase/transport/degradation transformations, pathways, driving variables and alternatives.

### IM451-P08 — Thermodynamic and kinetic model ledger

Model/database versions, equilibrium/kinetic assumptions, parameters, uncertainty and applicability envelope.

### IM451-P09 — Characterization and discrepancy record

Methods, calibration, resolution, detection limits, observations, residuals and competing diagnoses.

### IM451-P10 — Service suitability, experiments and governance

Requirements, compatibility, degradation risks, experiment proposals, AL-417 authorization and AL-413 disposition.

## Projection constraints

All projections are read-only, version-aware and provenance-preserving. They must not mutate canonical samples, composition, structure, phase state, process history, properties, model versions, beliefs, episodic memory, resource budgets, action permissions or governance outcomes. Each value must retain sample lineage, scale, conditions, analytical basis, epistemic class, uncertainty and source lineage.
