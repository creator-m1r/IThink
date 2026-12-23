# AL-458 — Invariants and Read-Only Projections

## 63 invariants

1. Cell models declare organism, strain, cell type, lineage and preparation context.
2. Cell line, primary cell, organoid and in-vivo cell contexts are not silently conflated.
3. Cell type, developmental state, activation state and cell-cycle phase remain distinct.
4. Cell ontology mappings preserve source version and classification uncertainty.
5. Cell boundaries and compartment topology are explicit.
6. Membrane orientation, sidedness and permeability are preserved.
7. Measured membrane composition is distinct from inferred membrane organization.
8. Membrane potential and electrochemical gradients preserve sign and reference conventions.
9. Passive transport and active transport remain distinct.
10. Channels, carriers, pumps and exchangers preserve their different mechanisms.
11. Transport direction and stoichiometry are explicit.
12. Transport energy coupling is reconciled with AL-452.
13. Organelle identity and state are condition-dependent and versioned.
14. Organelle morphology and position are not treated as static universal properties.
15. Organelle biogenesis, fission, fusion and turnover are distinct events.
16. Membrane contact sites do not imply membrane fusion.
17. Membrane proximity alone does not prove molecular transfer.
18. Vesicular trafficking is distinct from diffusion and contact-site transfer.
19. Cargo identity and trafficking route preserve uncertainty and alternatives.
20. Cytoskeletal structure and force generation link to AL-450 without duplicate mechanics.
21. Spatial localization preserves coordinate frame and uncertainty through AL-449.
22. Cell polarity is distinct from cell identity and lineage.
23. Cellular energy accounting preserves system boundary and transient accumulation.
24. Cell metabolism reuses AL-457 biochemical and AL-456 reaction semantics.
25. Gene expression layers preserve transcription, processing, translation and degradation distinctions.
26. Signaling diagrams do not by themselves establish causal necessity or sufficiency.
27. Receptor occupancy is distinct from downstream signaling response.
28. Signaling models preserve feedback, delays, localization and dose dependence.
29. Cross-talk preserves shared components and alternative network topologies.
30. Cell-cycle labels are distinct from measured molecular checkpoint state.
31. Cell division preserves chromosome and organelle inheritance uncertainty.
32. Cell differentiation preserves lineage evidence and alternative trajectories.
33. Homeostasis is represented as regulated ranges, not exact fixed constants.
34. Stress response distinguishes adaptation, damage, recovery and death.
35. Autophagy initiation is distinct from completed autophagic flux.
36. Cell-death mode is not inferred from a single marker.
37. Cell-cell communication preserves sender, receiver, signal and spatial context.
38. Adhesion and extracellular matrix interactions preserve mechanical context.
39. Population averages are not treated as single-cell states.
40. Single-cell omics preserve batch, dropout, normalization and sampling uncertainty.
41. Spatial omics preserve registration and resolution limits.
42. Live-cell imaging preserves sampling interval, phototoxicity and tracking uncertainty.
43. Image signal is not automatically equated with molecular event occurrence.
44. Cell migration preserves substrate, environment and force context.
45. Cell growth and division preserve nutrient and resource constraints.
46. Prokaryotic, plant and animal cell architectures are not conflated.
47. Cross-scale explanations declare intermediate mechanisms and uncertainty.
48. Predictive simulations preserve model form and initial conditions.
49. Model fit is not equivalent to independent biological validation.
50. Conflicting observations and negative results remain available.
51. Cell ontology and GO annotations retain evidence attribution.
52. Reactome pathway curation is not treated as direct observation of every sample.
53. Canonical biological state remains under AL-423.
54. Durable knowledge promotion remains under AL-413.
55. Belief revision and contradiction handling remain under AL-443.
56. Claim quality and evidence calibration remain under AL-421.
57. Scientific experiment design remains under AL-429.
58. Real-world biological intervention requires AL-417 authorization.
59. No duplicate canonical cell registry, organelle store or biological World Model is created.
60. All validation scenarios remain NOT_STARTED until actually executed.
61. No CI or GitHub Actions run is required or implied.

62. Cross-scale cellular explanations declare intermediate mechanisms and preserve modality-specific uncertainty; no scale transition is treated as self-evident.

63. Cell-state transitions preserve reversibility, transition timing and the evidence required to classify a state as terminal.

## 10 read-only projections

### IM458-P01 — Cell identity and context

Organism, strain, cell type, lineage, developmental state, preparation and ontology provenance.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM458-P02 — Cell boundary and compartment topology

Membranes, lumen/cytosol/extracellular spaces, orientation, permeability and connectivity.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM458-P03 — Membrane transport and electrochemical gradients

Transporter/channel/pump, cargo, direction, stoichiometry, gating, gradient and energy coupling.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM458-P04 — Organelle state and contact network

Organelle identity, morphology, localization, fission/fusion, turnover and contact-site evidence.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM458-P05 — Intracellular trafficking and cytoskeleton

Cargo routes, vesicle states, motors, tracks, force context and uncertainty.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM458-P06 — Cell signaling and regulatory networks

Receptors, molecular states, second messengers, pathway cross-talk, feedback and temporal evidence.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM458-P07 — Cell cycle, division and differentiation

Cell-state labels, checkpoint evidence, lineage, transitions, reversibility and uncertainty.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM458-P08 — Homeostasis, stress and cell fate

Regulated variables, stressors, adaptation, recovery, damage, autophagy and death evidence.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM458-P09 — Single-cell and spatial observations

Omics/imaging modality, sample, resolution, batch, segmentation, tracking and statistical uncertainty.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM458-P10 — Cross-scale evidence and governance

Molecular-to-cell bridge, alternative explanations, validation, provenance, owner boundaries and authorization.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

## Ownership rule

These projections are task-scoped read-only views. They do not create a second canonical cell registry, organelle database, pathway store, biological World Model or durable memory system.
