# AL-460 — Invariants and Read-Only Projections

## 63 invariants

1. Every neural claim declares species and biological context.
2. Brain region, spinal region and peripheral nervous system compartments remain distinct.
3. Developmental stage and age are preserved.
4. Cell taxonomy labels are versioned and not presumed cross-atlas equivalent.
5. Neuronal and non-neuronal cell populations are both represented.
6. Molecular identity, morphology, location, connectivity and function remain separate evidence dimensions.
7. Neuron morphology preserves compartments and reconstruction completeness.
8. Membrane potential, current, conductance and ion concentration retain units.
9. Temperature and physiological state are retained for channel kinetics.
10. Action potential initiation is distinct from propagation.
11. Extracellular spike recordings are not silently treated as intracellular membrane traces.
12. Spike rate, spike timing and individual waveform are distinct representations.
13. Chemical and electrical synapses remain distinct.
14. Presynaptic release is distinct from postsynaptic response.
15. Transmitter identity is distinct from receptor subtype and downstream effect.
16. Synaptic strength is context- and state-dependent, not a permanent scalar.
17. Dendritic location and temporal pattern are preserved in synaptic integration.
18. Excitation/inhibition is not reduced to one universal ratio.
19. Neuromodulation is distinct from fast point-to-point synaptic transmission.
20. Glial cells are active participants in neural systems, not merely passive support.
21. Neurovascular coupling is represented with evidence and uncertainty.
22. Myelin structure is distinct from measured conduction function.
23. Anatomical connectivity does not alone establish functional influence.
24. Functional connectivity does not alone establish causal direction.
25. Network directionality, sign, type and uncertainty are preserved.
26. Local microcircuit dynamics are distinct from brain-wide network dynamics.
27. Sensory transduction is distinct from perceptual interpretation.
28. Nociception is distinct from subjective pain experience.
29. Motor neural command is distinct from mechanical execution under AL-450.
30. Autonomic and enteric organization preserves species and target-organ context.
31. Neuroendocrine and neuroimmune interfaces preserve signal direction and timescale.
32. Oscillation bands and features declare filtering, sampling and reference choices.
33. Oscillatory activity is not a direct label for a cognitive state or awareness.
34. Neural development distinguishes genetically guided assembly from experience-dependent refinement.
35. Plasticity mechanisms preserve induction conditions and temporal scale.
36. Plasticity is not automatically beneficial or equivalent to learning.
37. Synaptic homeostasis is distinct from unrestricted synaptic change.
38. Biological neural memory mechanisms are distinct from digital persistent memory.
39. Neural activity correlates do not by themselves establish semantic understanding.
40. Neural measurement preserves modality, calibration, resolution and confounds.
41. Decoded information does not prove a unique neural representation.
42. Model fit is distinct from mechanistic validation.
43. Connectome completeness and sampling coverage are explicitly qualified.
44. Perturbation evidence preserves specificity and off-target effects.
45. Correlation, prediction and causal influence remain distinct.
46. Alternative circuit explanations remain available when evidence is non-identifying.
47. Cross-species neural generalization requires explicit evidence.
48. Cross-scale alignment preserves coordinate frames and time synchronization.
49. Canonical organism state remains under AL-423.
50. Organism-level physiology remains under AL-459.
51. Cellular mechanisms reuse AL-458; biochemical mechanisms reuse AL-457.
52. Attention and cognition algorithms remain under AL-439–AL-448.
53. Language and meaning remain under AL-103 and AL-436.
54. Durable episodic and knowledge governance remain under AL-418 and AL-413.
55. Evidence calibration remains under AL-421 and scientific inquiry under AL-429.
56. Neural homeostasis does not duplicate AL-434 cognitive/runtime homeostasis.
57. AL-460 does not create a second digital brain or canonical neural database.
58. Real-world neural intervention authorization remains under AL-417.
59. Clinical diagnosis and treatment are outside AL-460.
60. All validation scenarios remain NOT_STARTED until executed.
61. No runtime, empirical, clinical or CI validation is implied.

62. Neural datasets preserve source provenance, consent/licensing status, processing lineage and permitted-use constraints.
63. Cross-modal neural alignment preserves temporal synchronization, spatial registration uncertainty and transformation history.

## 10 read-only projections

### IM460-P01 — Neural context and cell taxonomy

Species, region, cell class, atlas version, molecular/morphological features and evidence coverage.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM460-P02 — Membrane excitability and spike dynamics

Membrane voltage, ionic conductances, action-potential initiation/propagation and recording modality.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM460-P03 — Synaptic transmission and integration

Synapse class, transmitter/receptor, release, delay, plasticity state and pre/post compartments.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM460-P04 — Glial, myelin and neurovascular interactions

Glial populations, myelin architecture, extracellular regulation, vascular and metabolic coupling.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM460-P05 — Local circuits and connectomics

Cell-type-resolved connectivity, motifs, directionality, uncertainty and anatomical coverage.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM460-P06 — Sensory and motor pathways

Transduction, afferent coding, central pathways, spinal circuits and descending motor control.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM460-P07 — Autonomic, endocrine and immune neural interfaces

Neural pathways, target organs, signal route, feedback and temporal scale.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM460-P08 — Brain states, oscillations and population dynamics

Arousal, sleep, rhythms, population trajectories, sampling and analysis assumptions.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM460-P09 — Development, plasticity and homeostatic stability

Circuit assembly, refinement, synaptic/intrinsic plasticity, glial contribution and stability.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM460-P10 — Neural evidence, models and causal validation

Observation modalities, model assumptions, perturbations, alternative explanations and provenance.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

## Ownership rule

These projections are task-scoped read-only views. They do not create a second canonical neural database, cell registry, connectome store, memory system or digital brain.
