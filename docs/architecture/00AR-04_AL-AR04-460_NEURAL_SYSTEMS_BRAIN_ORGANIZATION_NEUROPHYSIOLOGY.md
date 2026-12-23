# AL-AR04-460 — Neural Systems, Brain Organization & Neurophysiology

**Architecture family:** AL-AR04 Unified Cognitive Architecture  
**Status:** Specification L1 — proposal for review; not an implementation claim  
**Branch:** `al-ar04-460-neural-systems-neurophysiology`  
**Dependency:** AL-459 (PR #223), based on AL-458  
**Owner:** Unified Cognitive Identity (AL-073), through a bounded biological-neuroscience reasoning capability

## 1. Purpose

Specify how the single IThink mind represents and reasons about nervous systems as biological, multiscale, dynamic systems. AL-460 covers neuronal and non-neuronal cell diversity, membrane excitability, action potentials, synapses, local and long-range circuits, sensory and motor pathways, autonomic/enteric systems, neuroendocrine and neuroimmune coupling, arousal and sleep, oscillations, development, plasticity, homeostatic regulation, injury, measurement and model validation.

The purpose is not to copy a human brain into software or claim that a digital system becomes conscious by resembling neural tissue. It is to give IThink a rigorous, evidence-aware model of biological neural mechanisms and their relationship to organism behavior.

## 2. One mind; biological substrate is not cognitive architecture

AL-460 is a capability of the one unified cognitive identity (AL-073), not a second agent, neural digital twin, separate learning engine or competing canonical World Model.

**Critical separation:**
- AL-460 describes biological neural structures, processes, measurements and candidate mechanisms.
- AL-439–AL-448 specify digital cognitive operations: attention, working memory, executive control, reasoning, belief revision, cross-domain integration, knowledge acquisition, procedural learning, meta-learning and predictive simulation.
- AL-103 owns language grounding; AL-436 owns semantic integration and meaning construction.
- AL-423 remains the sole canonical World Model.
- AL-418 owns episodic memory governance; AL-413 owns durable knowledge governance.
- AL-459 owns organism-level physiology and inter-organ integration; AL-460 models neural systems and neural mechanisms without duplicating whole-organism physiology.
- AL-458 owns cellular systems; AL-457 owns biomolecular and enzyme mechanisms; AL-450 owns mechanics and physical movement.
- AL-421 owns claim quality and evidence calibration; AL-429 owns scientific experiment design; AL-443 owns belief revision and contradiction reconciliation.
- AL-434 owns cognitive/runtime homeostasis and resource regulation; AL-460's neural homeostasis is biological subject matter, not a second runtime regulator.
- AL-417 owns real-world action authorization and intervention boundaries.
- AL-460 may inform cognitive design hypotheses but cannot silently replace, duplicate or biologize existing cognitive algorithms.

A neuron is not a software object with one fixed semantic role. A synapse is not a database edge. Neural firing is not equivalent to a proposition, belief, thought or conscious experience. Biological similarity is a hypothesis source, not proof of computational equivalence.

## 3. Biological scope and context

Every neural claim declares species/taxon, strain or population, developmental stage, age, sex where biologically relevant, anatomical region, cell class, physiological state, environmental conditions, experimental preparation, measurement modality and observation interval. Brain regions, cell types and circuit motifs are not assumed to be identical across species or even across individuals.

Neurons and non-neuronal cells are both first-class participants. Molecular identity, morphology, anatomical location, connectivity and physiological function are distinct evidence dimensions. Cell taxonomy is versioned; labels from different atlases are not presumed equivalent without explicit mapping.

## 4. Neural representation contract

A neural entity or process must preserve:
- organism/species, brain/spinal/peripheral region and coordinate frame;
- cell identity, taxonomy version, molecular profile, morphology and reconstruction completeness;
- membrane compartment, ion species, conductance, voltage/current units, temperature and state;
- synapse type, pre/post identity, transmitter/receptor, location, delay, strength estimate and uncertainty;
- circuit directionality, sign/type, evidence source, sampling coverage and alternative connectivity;
- neural event time, sampling rate, synchronization and measurement transformation;
- model family, assumptions, parameters, fitted domain, identifiability and validation status;
- causal perturbation, specificity, off-target effects and alternative explanations.

No single atlas, connectome or electrophysiological recording is treated as a complete brain description.

## 5. Mechanistic distinctions

Preserve electrical versus chemical synapses; membrane potential versus spike rate; intrinsic excitability versus synaptic input; anatomical connectivity versus functional connectivity; correlation versus causal influence; local circuit dynamics versus brain-wide coupling; sensory transduction versus perceptual interpretation; nociception versus pain experience; motor command versus mechanical movement; oscillatory power versus a cognitive state; plasticity marker versus demonstrated learning; and biological memory mechanisms versus digital persistent knowledge.

Excitation/inhibition is not a universal scalar balance. Synaptic strength is not a fixed edge weight. Neuromodulation is not simply another fast synaptic event. Glial contributions, vascular coupling and metabolic constraints are included without treating contested mechanisms as settled.

## 6. Neural development, plasticity and stability

Represent circuit assembly, maturation, activity-dependent refinement, synaptic plasticity, structural remodeling, intrinsic excitability and homeostatic regulation as interacting processes with distinct timescales. Developmental wiring, rapid experience-dependent changes and continuous tuning are not collapsed into one learning mechanism.

Plasticity may be adaptive, maladaptive or neutral relative to a specified function and context. Increased connectivity or activity is not automatically improvement. Stability is not immobility; plasticity is not unrestricted change. Homeostatic mechanisms can constrain plasticity and preserve network operating regimes.

## 7. Measurement and model validity

Preserve the observation modality and what it can actually measure. EEG/MEG, fMRI, calcium imaging, voltage imaging, intracellular recordings, extracellular spikes, tract tracing, electron microscopy, behavioral assays and stimulation have different spatial/temporal resolutions, confounds and inference limits.

Distinguish recorded signal, processed feature, inferred neural source, model state and behavioral interpretation. Neural decoding accuracy does not establish a unique internal representation. A model that reproduces one statistic is not thereby a validated mechanism. A connectome does not by itself reveal dynamic function.

## 8. Safety, ethics and clinical boundary

AL-460 is an educational and research-architecture specification, not a neurological diagnostic, psychiatric diagnostic, treatment, prognosis or brain-stimulation protocol. Human/animal neural recording, stimulation, invasive procedures, pharmacological manipulation and clinical intervention require qualified oversight, ethical approval and applicable authorization. AL-417 remains the real-world action authorization boundary. No actionable invasive protocol is specified here.

## 9. Algorithms

### AL460.01 — Resolve nervous-system biological context and cell identity

Resolve species, strain, developmental stage, age, sex where relevant, brain region, spinal/peripheral compartment, physiological state, preparation and observation interval. Preserve taxonomy and context; do not assume mammalian or human neural organization is universal.

### AL460.02 — Represent neural and non-neural cell diversity

Represent neuronal classes and non-neuronal populations including astrocytes, oligodendrocytes, microglia, ependymal, Schwann, satellite and other context-relevant cells. Preserve molecular, morphological, anatomical and functional evidence as separate feature families.

### AL460.03 — Represent neuronal morphology and compartmental organization

Represent soma, dendritic arbor, axon initial segment, axon, branches, terminals, spines and subcellular compartments. Preserve morphology uncertainty, reconstruction completeness and coordinate frame.

### AL460.04 — Represent membrane excitability and ionic conductances

Represent membrane potential, capacitance, ion gradients, conductances, channels, pumps, reversal potentials, threshold dynamics and state dependence. Preserve units, temperature and species-specific channel kinetics.

### AL460.05 — Represent action-potential initiation and propagation

Represent spike initiation, waveform, threshold, refractory periods, conduction velocity, axonal geometry, branching, propagation failures and temporal jitter. Distinguish recorded extracellular events from inferred intracellular membrane dynamics.

### AL460.06 — Represent chemical synaptic transmission

Represent presynaptic release, vesicle pools, calcium dependence, cleft diffusion, receptor binding, postsynaptic conductance, transmitter clearance and synaptic delay. Preserve transmitter/receptor subtype and synapse-specific evidence.

### AL460.07 — Represent electrical synapses and gap-junction coupling

Represent direct ionic coupling, connexin/pannexin context where relevant, rectification, coupling strength, network synchrony and developmental/state dependence. Do not equate electrical and chemical synapses.

### AL460.08 — Represent synaptic integration and dendritic computation

Represent excitatory/inhibitory inputs, spatial and temporal summation, dendritic nonlinearities, local spikes, compartmental filtering and somatic output. Preserve location and timing of inputs.

### AL460.09 — Represent excitation-inhibition interactions and circuit stability

Represent excitatory and inhibitory cell populations, synaptic targeting, feedback, feedforward inhibition, disinhibition, gain control and activity-dependent balance. Avoid reducing network state to one scalar ratio.

### AL460.10 — Represent neuromodulation and diffuse signaling

Represent modulators, receptor families, source nuclei/cell groups, projection patterns, volume transmission, state dependence, receptor kinetics and downstream effects. Distinguish modulation from point-to-point synaptic transmission.

### AL460.11 — Represent glial-neuronal and neurovascular interactions

Represent astrocytic regulation, oligodendrocyte/myelin support, microglial surveillance, extracellular ion/transmitter regulation, metabolic coupling, blood-brain barrier and neurovascular coupling. Preserve contested mechanisms and evidence strength.

### AL460.12 — Represent myelination and axonal conduction architecture

Represent myelin segments, nodes, paranodes, internodes, axon caliber, conduction velocity, saltatory propagation and activity-dependent myelin changes. Distinguish structural presence from measured conduction function.

### AL460.13 — Represent neural circuit motifs and connectivity

Represent directed/undirected, weighted, signed, typed and probabilistic connections; motifs, recurrent loops, feedforward paths, hubs, convergence/divergence and connectivity uncertainty. Structural connectivity is not functional influence by itself.

### AL460.14 — Represent local microcircuits and regional neural systems

Represent laminar/nuclear organization, local connectivity, cell-type composition, input/output pathways and region-specific dynamics. Preserve species, region boundaries and atlas version.

### AL460.15 — Represent long-range pathways and brain-wide networks

Represent tracts, projections, interregional communication, commissural and association pathways, network communities and dynamic coupling. Distinguish anatomical tract evidence from functional connectivity estimates.

### AL460.16 — Represent sensory transduction and afferent encoding

Represent receptor organs, transduction mechanisms, adaptation, receptive fields, stimulus dimensions, afferent firing and modality-specific pathways. Preserve stimulus calibration and the limits of neural decoding.

### AL460.17 — Represent somatosensory, nociceptive and interoceptive pathways

Represent touch, proprioception, temperature, nociception, visceral signals, ascending pathways, spinal processing and descending modulation. Do not equate nociceptive activity with subjective pain experience.

### AL460.18 — Represent visual, auditory, vestibular, olfactory and gustatory pathways

Represent modality-specific peripheral structures, transduction, pathways, topographic maps, temporal coding and multisensory convergence. Preserve cross-species differences and measurement modality.

### AL460.19 — Represent motor planning pathways and descending control

Represent cortical, brainstem, spinal and peripheral motor pathways; recruitment, descending commands, feedback and context. Keep neural motor representation distinct from AL-450 mechanical execution.

### AL460.20 — Represent spinal circuits, reflexes and central pattern generators

Represent segmental circuitry, sensory feedback, reflex gain, interneuron classes, locomotor rhythms, state dependence and descending modulation. Distinguish reflex arc descriptions from measured causal circuits.

### AL460.21 — Represent autonomic and enteric neural systems

Represent sympathetic, parasympathetic, enteric and species-specific autonomic organizations; ganglia, pre/postganglionic pathways, organ targets, transmitter/receptor effects and visceral feedback.

### AL460.22 — Represent neural control of endocrine and immune interfaces

Represent hypothalamic, pituitary, autonomic, neuroendocrine and neuroimmune pathways; signal direction, time scales, receptor context and feedback. Integrate with AL-459 physiology without duplicating organ-level models.

### AL460.23 — Represent brain state, arousal and sleep-wake regulation

Represent wakefulness, vigilance, sleep stages where applicable, circadian modulation, neuromodulatory systems, oscillations and state transitions. Do not infer subjective awareness from one marker or oscillation.

### AL460.24 — Represent neural oscillations and population dynamics

Represent frequency bands as operational measurement conventions, phase, amplitude, synchrony, cross-frequency relations, traveling waves, population trajectories and nonstationarity. Preserve reference, filtering and sampling choices.

### AL460.25 — Represent developmental assembly and refinement of neural circuits

Represent progenitor lineages, migration, differentiation, axon guidance, synaptogenesis, pruning, activity-dependent refinement, critical/sensitive periods and maturation. Distinguish genetic specification from experience-dependent tuning.

### AL460.26 — Represent synaptic plasticity and structural remodeling

Represent potentiation, depression, timing-dependent plasticity, metaplasticity, homeostatic scaling, intrinsic excitability changes, spine turnover and structural remodeling. Preserve induction protocol, timescale and evidence limitations.

### AL460.27 — Represent learning-related circuit adaptation without claiming cognitive equivalence

Represent neural changes associated with practice, experience, memory formation and behavioral adaptation as biological correlates and candidate mechanisms. Do not equate a plasticity marker with semantic understanding, knowledge or a complete learning algorithm.

### AL460.28 — Represent neural homeostasis, excitability control and stability

Represent activity regulation, inhibitory/excitatory adaptation, synaptic scaling, intrinsic excitability, ion homeostasis, energy constraints and stability-plasticity trade-offs. Distinguish biological homeostasis from AL-434 cognitive/runtime resource regulation.

### AL460.29 — Represent neural injury, repair, degeneration and recovery

Represent injury context, axonal damage, demyelination, inflammation, cell death, plastic reorganization, regeneration limits and functional recovery. Preserve species/tissue differences and avoid clinical prognosis claims.

### AL460.30 — Represent neural-immune, vascular and metabolic coupling

Represent immune signaling, barrier permeability, blood flow, oxygen/glucose delivery, lactate and metabolic support, temperature and activity coupling. Do not treat neurovascular or glial mechanisms as settled when evidence is mixed.

### AL460.31 — Represent neural measurement and observation modalities

Represent intracellular/extracellular electrophysiology, EEG/MEG, calcium/voltage imaging, fMRI, diffusion imaging, microscopy, tracing, stimulation and behavioral measures with resolution, invasiveness, calibration and confounds.

### AL460.32 — Reconcile neural data across spatial and temporal scales

Align molecular, synaptic, cellular, microcircuit, region, whole-brain and behavior observations while preserving sampling rates, coordinate transforms, species and preparation. Avoid false equivalence between scales.

### AL460.33 — Construct, compare and validate neural circuit models

Represent biophysical, conductance-based, rate, spiking, population, dynamical-systems and statistical models with explicit applicability, parameters, identifiability and uncertainty. Fit is not validation; simulation is not biological observation.

### AL460.34 — Integrate neural evidence, causal perturbations and competing explanations

Distinguish correlation, decoding, stimulation effect, lesion evidence, pharmacological manipulation and causal inference. Preserve intervention specificity, off-target effects, alternative circuit explanations and provenance.

### AL460.35 — Explain neural mechanisms while preserving the single cognitive architecture

Generate traceable biological explanations from molecular and synaptic mechanisms through circuits and organism behavior. Keep cognitive algorithms under AL-439–AL-448 and canonical state under AL-423; do not create a second digital brain.


### AL460.36 — Reconcile biological neural mechanisms with evidence and cognitive boundaries

Construct a provenance-preserving explanation from molecular and synaptic events through cells, circuits, neural systems and organism behavior. Explicitly identify what is measured, inferred, modeled or hypothesized; preserve competing mechanisms and uncertainty; and keep digital cognitive operations under their existing AL owners rather than equating biological neural activity with software cognition.

## 10. Acceptance boundary

Structural completeness requires exactly 36 algorithms, 63 invariants, 10 read-only projections and 96 unique sequential scenarios in eight groups of twelve. All scenarios remain NOT_STARTED until actually executed. Documentation does not establish a validated brain model, consciousness, cognition, clinical capability or empirical result.
