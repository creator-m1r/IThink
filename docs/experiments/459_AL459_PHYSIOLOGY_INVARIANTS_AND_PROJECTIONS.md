# AL-459 — Invariants and Read-Only Projections

## 63 invariants

1. Organism-level claims declare species/taxon and biological applicability context.
2. Human anatomy and physiology are not treated as universal across multicellular life.
3. Age, developmental stage and reproductive context remain explicit where relevant.
4. Experimental preparation and in-vivo context are not silently conflated.
5. Tissue composition and extracellular matrix remain part of tissue function.
6. Organ identity is distinct from organ-system membership.
7. Organs may participate in multiple overlapping functional systems.
8. Organ-system maps are explanatory views, not exclusive anatomical partitions.
9. Tissue vascularization and innervation preserve spatial and temporal context.
10. Microcirculatory exchange distinguishes filtration, reabsorption and diffusion.
11. Blood flow, pressure, resistance and compliance remain distinct variables.
12. Cardiac output is not equated with tissue perfusion at every site.
13. Respiratory ventilation is distinct from alveolar or surface gas exchange.
14. Gas partial pressure is distinct from total gas content.
15. Oxygen content, delivery and tissue utilization remain distinct.
16. Carrier saturation does not alone establish tissue oxygen availability.
17. Renal filtration is distinct from tubular reabsorption and secretion.
18. Clearance estimates preserve assumptions, units and sampling interval.
19. Digestion, absorption and systemic availability remain distinct.
20. Hepatic storage, transformation, synthesis and clearance remain distinct.
21. Endocrine concentration preserves free/bound forms and temporal pattern.
22. Hormone level is not equated with target-tissue response.
23. Neural electrical activity is distinct from circuit-level and organ response.
24. Autonomic regulation preserves pathway and effector context.
25. Immune state is not inferred from one cell marker or circulating mediator.
26. Lymphatic return and immune surveillance remain distinct but coupled.
27. Musculoskeletal function preserves force, geometry and neural control.
28. External barriers and exchange surfaces are species-specific.
29. Reproductive models preserve life-cycle and species diversity.
30. Thermoregulation declares heat production, transfer, storage and dissipation.
31. Fluid compartments and electrolyte concentrations preserve compartment identity.
32. Osmolality, osmolarity and concentration units are not interchanged silently.
33. Acid-base models distinguish primary disturbance from compensation.
34. Compensation is not assumed to normalize the initiating cause.
35. Energy balance declares boundary, intake, storage, expenditure and time interval.
36. Substrate intake is distinct from absorption and oxidation.
37. Fed, fasted, active and resting states preserve timing and context.
38. Feedback, feedforward and local autoregulation remain distinct.
39. Set/reference ranges are context-dependent, not universal constants.
40. Inter-organ communication preserves source, route, target and delay.
41. Stress adaptation is distinct from disease or irreversible injury.
42. Exercise response preserves intensity, duration, training and environment.
43. Development, maturation and aging are not represented as a single linear clock.
44. Regeneration and repair preserve tissue- and species-specific capacity.
45. Acclimation, developmental plasticity and evolutionary adaptation remain distinct.
46. Organism-level transport networks preserve conservation and boundary conditions.
47. Compensatory reserve is distinct from normal baseline function.
48. Multi-organ failure hypotheses preserve causal uncertainty and alternative paths.
49. Measurements preserve instrument, calibration, sampling site and units.
50. Reference intervals are not automatically individualized targets or diagnoses.
51. Population associations do not establish causal physiological mechanisms.
52. Model fit is not equivalent to independent validation.
53. Cross-scale explanations declare intermediate tissue and organ mechanisms.
54. Canonical organism state remains under AL-423.
55. Cell-level mechanisms remain under AL-458 and biochemical mechanisms under AL-457.
56. Energy and reaction accounting reuse AL-452 and AL-456 without double counting.
57. Formal inference and belief revision remain under AL-442 and AL-443.
58. Scientific experiment design remains under AL-429.
59. Evidence quality and calibration remain under AL-421.
60. Durable knowledge promotion remains under AL-413.
61. Real-world intervention and clinical action authorization remain outside AL-459 under AL-417.
62. AL-459 does not create a duplicate organ registry or canonical physiology database.
63. All validation scenarios remain NOT_STARTED until actually executed.
64. No clinical diagnosis, treatment, runtime validation or CI run is implied.

## 10 read-only projections

### IM459-P01 — Organism context and applicability

Species/taxon, strain, age, developmental stage, reproductive state, environment and experimental preparation.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM459-P02 — Tissue and organ architecture

Tissue composition, matrix, vascularization, innervation, organ boundaries, compartments and overlapping system roles.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM459-P03 — Cardiovascular and microcirculatory transport

Pressure, flow, resistance, compliance, cardiac output, perfusion and exchange evidence.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM459-P04 — Respiratory and gas transport

Ventilation, exchange surfaces, partial pressures, carrier loading, delivery and tissue utilization.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM459-P05 — Renal, digestive and metabolic integration

Filtration, reabsorption, secretion, digestion, absorption, hepatic processing and substrate availability.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM459-P06 — Neural, endocrine and immune regulation

Sensors, signals, hormones, neural circuits, immune mediators, target response and temporal dynamics.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM459-P07 — Fluid, electrolyte, acid-base and thermal balance

Compartments, flows, buffers, heat balance, controlled ranges and compensation.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM459-P08 — Movement, reproduction and life-course state

Mechanical demand, exercise, reproductive physiology, development, repair, aging and adaptation.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM459-P09 — Inter-organ coupling and physiological control loops

Cross-system communication, feedback/feedforward, delays, reserve, stress and compensation.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM459-P10 — Evidence, uncertainty and model governance

Measurements, calibration, assumptions, alternative explanations, validation and owner boundaries.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

## Ownership rule

These projections are task-scoped read-only views. They do not create a second canonical organ registry, physiology database, medical record, organism World Model or durable memory system.
