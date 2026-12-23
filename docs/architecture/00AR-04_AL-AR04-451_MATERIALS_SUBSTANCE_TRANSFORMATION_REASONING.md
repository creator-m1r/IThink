# AL-AR04-451 — Substance, Materials & Physical-System Transformation Understanding

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Parent:** AL-AR04-450 Physical Interaction & Mechanical Reasoning.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-451 specifies the unified IThink mind's ability to reason about substances, engineering materials, composition, structure, state, phases, physical and chemical transformations, transport, degradation, processing and structure–property–performance relationships.

It must support questions such as:
- What substance or material is present, and how certain is the identification?
- What is its composition, structure, phase constitution and processing history?
- Why does it exhibit particular mechanical, thermal, electrical, chemical or surface properties?
- Is an observed change physical, chemical, phase-related, transport-driven or a combination?
- Which phase or reaction pathways are plausible under stated conditions?
- How do temperature, pressure, atmosphere, concentration, time and processing alter state and properties?
- Why did corrosion, wear, aging, embrittlement, swelling or degradation occur?
- Which characterization or experiment can distinguish competing explanations?
- Does the material meet a declared service requirement within a validated envelope?

**Core principle:** a material is not a name or a single property vector. It is a sample with identity, composition, structure, phase constitution, defects, process history, environmental state, spatial heterogeneity and uncertainty. A transformation explanation must connect these levels without confusing observation, measurement, thermodynamic possibility, kinetic accessibility, model output and causal evidence.

## 2. Scope

AL-451 owns:
- substance/material reasoning episode contracts and sample identity lineage;
- composition and chemical-species representation;
- structure across atomic, molecular, crystal, microstructural and macro scales;
- phase constitution, coexistence, stability and transformation pathways;
- state and process-history reconstruction;
- condition-dependent material properties and uncertainty;
- physical/chemical transformation classification;
- thermodynamic, kinetic, diffusion and transport reasoning interfaces;
- reaction stoichiometry and bounded reaction-kinetics analysis;
- dissolution, mixing, precipitation and solution reasoning;
- oxidation, corrosion, wear, aging and degradation hypotheses;
- polymers, composites, interfaces, powders and porous-material reasoning;
- characterization method selection and method-limit accounting;
- model/database applicability and provenance;
- process–structure–property–performance relationship analysis;
- material compatibility and service-envelope assessment;
- model/measurement discrepancy diagnosis;
- discriminating experiment proposals routed through AL-429;
- traceable material-state and transformation explanations.

## 3. Explicit non-scope

AL-451 does not own:
- canonical World Model, entity registry, durable sample identity or world-state storage (AL-113/AL-423/AL-116);
- generic physical interaction, force, contact and mechanism reasoning (AL-450);
- spatiotemporal scene/event representation (AL-449);
- generic prediction/simulation lifecycle and counterfactual rollout (AL-448);
- canonical causal model discovery or inference (AL-095/AL-100/AL-247–AL-250);
- general inference graph, proof rules and belief revision (AL-442/AL-443);
- scientific experiment design and evidence adjudication (AL-429);
- durable knowledge promotion and provenance governance (AL-413);
- episodic memory (AL-418);
- perception and raw sensor processing (AL-114/AL-115);
- generic skill composition and procedural learning (AL-121/AL-446/AL-447);
- final value-based choice (AL-427);
- physical intervention, chemical handling, synthesis, manufacturing or test authorization (AL-417);
- domain certification, regulatory approval, chemical process safety sign-off or qualified materials engineering decisions.

## 4. Owner boundaries and interfaces

| Owner | Canonical responsibility | AL-451 interface |
|---|---|---|
| AL-073 | single Cognitive Identity / unified runtime | one materials reasoning capability, not a second mind |
| AL-103 / AL-436 | language grounding and meaning | interpret chemical/material terminology and descriptions |
| AL-113 / AL-423 | canonical cognitive/world state and World Model | reference canonical samples, substances, products, environments and process episodes |
| AL-114 / AL-115 | perception and multimodal binding | supply spectroscopy, microscopy, diffraction, thermal, chemical, visual and sensor observations |
| AL-116 / AL-120 | stable identity, types and constraints | resolve sample/material identity, composition types and quantity constraints |
| AL-118 / AL-119 | retrieval and chunking | retrieve standards, phase data, papers, certificates, process records and manuals |
| AL-121 / AL-446 / AL-447 | skill composition, procedural acquisition and meta-learning | consume material/process constraints; no duplicate skills registry |
| AL-179 / AL-180 | categorization and structural analogy | propose material families and analogies, not certify equivalence |
| AL-413 | durable knowledge governance | approve durable composition, property, model and transformation knowledge |
| AL-417 | real-world observation/action lifecycle and authorization | authorize sampling, chemical handling, synthesis, heat treatment, tests and industrial intervention |
| AL-418 | episodic memory | retain durable sample, process, service and experiment episodes |
| AL-420 | unified workflow orchestration | coordinate characterization, model and experiment workflows |
| AL-421 | claim quality, evidence and calibration | assess evidence quality and confidence calibration |
| AL-423 / AL-449 | World Model and spatiotemporal reasoning | supply canonical sample state, geometry, location, event and process timing |
| AL-427 | value evaluation and choice | prioritize material questions and candidate decisions |
| AL-429 | scientific discovery and experiment design | design, review and adjudicate discriminating material experiments |
| AL-434 | homeostasis and compute/resource limits | enforce compute, time, energy and laboratory resource budgets |
| AL-435 | epistemic self-state and metacognition | report uncertainty and capability limits |
| AL-442 / AL-443 | inference and belief revision | derive and revise conclusions with dependencies |
| AL-448 | predictive simulation and model validation | execute general simulation episodes and compare model outcomes |
| AL-450 | physical interaction and mechanical reasoning | provide load, contact, force, wear and mechanical boundary conditions |
| AL-451 | substance/material and transformation reasoning | connect composition, structure, phase, process, properties and environmental transformations |

## 5. Fundamental distinctions

1. **Substance:** chemical matter described by chemical identity/species; not synonymous with a commercial engineering grade.
2. **Chemical species:** entity defined by composition, structure and charge state as relevant; preserve speciation conditions.
3. **Material:** matter selected/processed for a function; may be multiphase, heterogeneous, composite, porous or graded.
4. **Sample/specimen:** a bounded physical portion with identity, location, orientation, preparation and lineage.
5. **Composition:** identity and amount/fraction of constituents with analytical basis and uncertainty.
6. **Structure:** arrangement across scales, including bonding, crystal structure, morphology, defects, interfaces and microstructure.
7. **Phase:** physically distinct homogeneous region defined by state/composition/structure under a declared thermodynamic description; phase coexistence is permitted.
8. **Material state:** composition, structure, defects, residual stress, phase constitution, temperature, pressure and process/service history at a time.
9. **Property:** condition-dependent response/characteristic, not a universal constant detached from specimen and method.
10. **Physical transformation:** change in physical state/arrangement without necessarily interconverting chemical species.
11. **Chemical reaction:** interconversion of chemical species; distinguish net reaction from elementary steps and proposed mechanism.
12. **Phase transition:** change in phase nature or number under changed external conditions; not synonymous with every microstructural change.
13. **Diffusion:** transport driven by gradients and interactions; distinguish self-, tracer-, chemical/interdiffusion and surface/interface pathways.
14. **Thermodynamic stability:** preference under a specified thermodynamic model/conditions; does not guarantee kinetic accessibility.
15. **Kinetic accessibility:** pathway and rate under specified mechanism, activation barriers and transport conditions.
16. **Metastability:** persistence outside global equilibrium over a relevant time scale; not automatically an error.
17. **Processing history:** ordered thermal, mechanical, chemical and manufacturing exposures; grade designation alone is insufficient.
18. **Characterization:** measurement/analysis method with sample preparation, detection limits, spatial resolution, calibration and method-specific blind spots.
19. **Property estimate:** inferred value conditional on sample, method, model and uncertainty; not automatically certified or directly measured.
20. **Structure–property relation:** a conditional relationship; distinguish correlation, mechanism hypothesis and validated causal dependence.
21. **Degradation:** time/environment-dependent change that may involve several coupled mechanisms; no universal degradation label.
22. **Service suitability:** fit to declared operating envelope and requirements; not a general claim of safety or lifetime.

## 6. Sample, composition and structure contract

A material-state record must preserve:
- canonical sample/specimen and parent batch references;
- sample preparation, location, orientation, surface condition and chain of custody;
- composition, analytical basis, speciation, impurities, detection limits and uncertainty;
- structure and phase observations at declared spatial/length scales;
- defects, grain size, porosity, interfaces, texture and heterogeneity;
- temperature, pressure, atmosphere, humidity and chemical environment;
- process history: casting, forming, heat treatment, cooling, welding, machining, coating, deposition, curing, sintering, additive build and service exposure;
- property values, direction, rate, temperature, test method and calibration;
- source versions, raw data links, transformations and interpretation lineage.

A nominal alloy/polymer/ceramic grade is a candidate identity, not proof of actual composition or condition. Samples from the same batch may differ; subsampling and specimen preparation can introduce bias.

## 7. Transformation ontology

AL-451 must keep separate but composable transformation families:
- **Physical:** phase/state change, melting, freezing, evaporation, condensation, sublimation, crystallization, dissolution, mixing, dispersion and adsorption/desorption where no chemical species conversion is asserted.
- **Chemical:** oxidation/reduction, acid–base, substitution, addition, elimination, polymerization, decomposition, precipitation reactions, curing and surface reactions.
- **Structural/microstructural:** nucleation/growth, recrystallization, grain growth, ordering, precipitation, defect migration, sintering, densification, phase separation and morphology evolution.
- **Transport:** diffusion, interdiffusion, convection, permeation, migration, heat transfer and charge transport.
- **Degradation:** corrosion, erosion, wear, fatigue-assisted damage, creep, embrittlement, hydrolysis, UV/radiation damage, swelling, leaching and biological attack.

A single episode may contain multiple coupled transformations. Each transformation record specifies initial state, final/observed state, driving variables, mechanism hypothesis, kinetic constraints, material balance, evidence and unresolved alternatives.

## 8. Thermodynamics, kinetics and model contract

A thermodynamic claim must declare composition/speciation, state variables, equilibrium assumptions, phases considered, database/model version and uncertainty. A kinetic claim must declare mechanism or empirical rate model, temperature, transport limitations, microstructure, surface condition, time range and fitted parameter provenance.

The system must distinguish:
- thermodynamic favorability from reaction rate;
- equilibrium phase diagram from process path;
- phase transition from microstructural evolution;
- bulk diffusion from grain-boundary/surface/interface transport;
- chemical reaction from dissolution or physical mixing;
- measured property from fitted or database-predicted property;
- equilibrium state from metastable state;
- composition average from local composition distribution.

Model outputs must not silently overwrite measured state. CALPHAD, molecular dynamics, first-principles calculations, phase-field, continuum, kinetic and empirical models have distinct scale assumptions, input requirements and validation envelopes.

## 9. Characterization and measurement contract

Method selection must consider the question, specimen, destructive status, spatial/temporal resolution, sensitivity, detection limit, sample preparation, calibration, uncertainty and known blind spots. Examples include:
- composition/speciation: XRF, ICP-based methods, elemental analysis, chromatography, mass spectrometry and surface-sensitive methods;
- phase/crystal structure: X-ray diffraction, electron diffraction and related scattering methods;
- microstructure: optical microscopy, SEM, TEM, EBSD and tomography;
- molecular structure: IR, Raman, NMR and other spectroscopy;
- thermal behavior: DSC, TGA, dilatometry and calorimetry;
- mechanical behavior: tensile, compression, hardness, fracture, fatigue, creep and tribology tests;
- corrosion/electrochemistry: polarization, impedance, mass loss and environmental exposure tests.

These are method families, not automatic prescriptions. Each actual method must be selected by qualified personnel under applicable standards and safety controls. An absence of a detected peak or signal is bounded by the method's detection limit and sample preparation.

## 10. Algorithms

### AL451.01 — Establish a substance-and-material reasoning episode

Declare the target question, substances/materials, system boundary, length/time scales, environment, process history, required fidelity, consequence class, available evidence and resource budget. Separate identification, explanation, selection, degradation diagnosis, transformation analysis and prediction.

### AL451.02 — Resolve canonical entities and sample identity

Resolve material batches, specimens, components, substances, phases, mixtures, surfaces and environments through canonical AL-116/AL-423 references. Preserve sample lineage, batch identity, location, orientation and unresolved identity hypotheses.

### AL451.03 — Classify the material and substance domain

Identify candidate domain: metals/alloys, ceramics, polymers, composites, semiconductors, biomaterials, fluids, gases, solutions, powders, geological/biological matter or hybrid systems. Preserve uncertainty and avoid inferring composition from appearance alone.

### AL451.04 — Represent composition and chemical identity

Represent elements, isotopes where relevant, chemical species, molecular/ionic entities, stoichiometry, concentration, impurities, additives and composition ranges with source, analytical method, detection limits and uncertainty.

### AL451.05 — Represent structure across length scales

Represent atomic/molecular arrangement, bonding, crystal/amorphous state, grains, phases, defects, pores, inclusions, fibers, interfaces, microstructure and macrostructure with scale and characterization provenance.

### AL451.06 — Represent material state and processing history

Record temperature, pressure, atmosphere, humidity, strain, radiation, thermal history, cooling rate, deformation, curing, deposition, heat treatment, aging and prior service exposure. Do not treat nominal grade as a complete state description.

### AL451.07 — Resolve material properties, conditions and semantic identity

Bind mechanical, thermal, electrical, magnetic, optical, chemical, transport and surface properties to composition, structure, direction, temperature, pressure, rate, environment, test method and uncertainty. Distinguish substance, chemical species, thermodynamic phase, engineering material, manufactured material state, coating, composite architecture and finished product. A phase name does not uniquely identify a commercial material grade; a property value is not a universal constant detached from specimen and method.

### AL451.08 — Classify physical and chemical transformations

Distinguish physical change, chemical reaction, phase transition, diffusion, dissolution, precipitation, adsorption, desorption, crystallization, polymerization, curing, sintering, oxidation, reduction and mechanical microstructure evolution.

### AL451.09 — Represent phase identity and coexistence

Represent phases by composition, structure, order, state variables, stability range, interfaces and measurement evidence. Permit multiphase coexistence and metastable states; do not assume one homogeneous phase.

### AL451.10 — Reason about phase diagrams and thermodynamic stability

Interpret phase diagrams only with composition, pressure, temperature, equilibrium assumptions, database/model version and uncertainty. Distinguish equilibrium phase stability from kinetic accessibility and observed metastability.

### AL451.11 — Analyze phase transitions and transformation pathways

Represent transition conditions, nucleation, growth, diffusionless/diffusional pathways, hysteresis, latent heat, interface motion and competing phases. Separate equilibrium transition points from process-dependent onset and completion.

### AL451.12 — Analyze chemical reactions and stoichiometry

Represent reactants, products, intermediates, balanced equations, reaction extent, limiting reagents, yields, selectivity and side reactions. Preserve reaction conditions and distinguish proposed mechanism from net reaction.

### AL451.13 — Analyze reaction kinetics and rate limitations

Represent rate laws, order, activation parameters, catalysts, transport limitation, surface control, induction, inhibition and temperature dependence. Do not infer a mechanism solely from a fitted empirical rate law.

### AL451.14 — Analyze diffusion and mass transport

Represent species, concentration/activity gradients, diffusivity, chemical/interdiffusion, vacancies, interfaces, grain boundaries, pores, convection and transport boundary conditions. Distinguish bulk diffusion from surface and interface transport.

### AL451.15 — Analyze heat and coupled transport

Represent heat capacity, conductivity, latent heat, thermal gradients, expansion, heat generation, heat flux and coupled mass/charge transport when supported. Preserve anisotropy, temperature dependence and boundary conditions.

### AL451.16 — Analyze dissolution, mixing and solution behavior

Represent solvent/solute identity, concentration basis, activity, saturation, solubility, mixing, miscibility, precipitation and solvent/environment conditions. Distinguish dissolution from chemical reaction and physical dispersion.

### AL451.17 — Analyze oxidation, corrosion and environmental attack

Represent electrochemical/chemical environment, species, potential, pH, temperature, humidity, flow, deposits, passivation, localized/general attack and time exposure. Preserve competing mechanisms and evidence requirements.

### AL451.18 — Analyze wear, aging and material degradation

Represent fatigue-assisted wear, abrasion, adhesion, erosion, creep, stress corrosion, embrittlement, swelling, UV/radiation damage, hydrolysis, oxidation and biological degradation as distinct candidates with exposure history.

### AL451.19 — Analyze polymers, curing and molecular-network change

Represent molecular weight distribution, chain architecture, crosslink density, crystallinity, glass transition, melting, curing, degradation and viscoelastic state. Avoid treating polymer grade as a single invariant property set.

### AL451.20 — Analyze composites, interfaces and anisotropy

Represent matrix, reinforcement, orientation, volume fraction, interfaces, adhesion, porosity, delamination and scale-dependent properties. Preserve directional response and constituent/interface uncertainty.

### AL451.21 — Analyze powders, porous media and granular materials

Represent particle-size distribution, morphology, packing, pore network, surface area, moisture, flowability, sintering and compaction history. Distinguish particle properties from bulk aggregate properties.

### AL451.22 — Infer material identity and structure from measurements

Combine spectroscopy, diffraction, microscopy, thermal analysis, chromatography, electrochemical tests, mechanical tests and provenance to construct candidate identity/structure hypotheses. Preserve method-specific detection limits and ambiguity.

### AL451.23 — Separate observation, measurement and material hypothesis

Maintain distinct records for raw signals, calibrated measurements, derived features, composition estimates, phase assignments, structural interpretations, fitted parameters and causal explanations. Never turn a classifier label into verified composition.

### AL451.24 — Select characterization and analytical methods

Select candidate methods based on question, sample state, spatial/temporal resolution, destructive/non-destructive constraints, sensitivity, detection limit, calibration, sample preparation and uncertainty. State method blind spots.

### AL451.25 — Select model fidelity for materials reasoning

Choose among qualitative chemistry/material rules, thermodynamic databases, CALPHAD, kinetic models, diffusion/reaction equations, molecular simulation, atomistic calculations, continuum models and empirical correlations according to scope, evidence and cost.

### AL451.26 — Check model domain, assumptions and data provenance

Check equilibrium, ideality, homogeneity, isotropy, dilute-solution, constant-property, local-equilibrium, continuum and closed-system assumptions. Record database, parameter, software, composition range and model version.

### AL451.27 — Reconcile composition, structure, process and properties

Construct traceable candidate relationships from composition and processing through structure/state to properties and performance. Separate correlation, mechanistic hypothesis and validated causal process relation.

### AL451.28 — Analyze manufacturing process effects

Represent casting, forming, machining, welding, additive manufacturing, heat treatment, coating, sintering, polymer processing and surface treatment as process histories with spatial gradients, defects and uncertainty.

### AL451.29 — Analyze material compatibility and interfaces

Evaluate candidate chemical, thermal, galvanic, diffusion, adhesion, swelling and mechanical compatibility among materials, coatings, fluids and environments. Preserve service conditions and interface-specific evidence.

### AL451.30 — Compare material behavior against service requirements

Compare measured/estimated properties and degradation states with load, temperature, chemical environment, lifetime, tolerances, regulatory constraints and required reliability. Separate nominal suitability from validated service performance.

### AL451.31 — Diagnose transformation and degradation discrepancies

Classify disagreement among predicted and observed material state into composition error, sample heterogeneity, phase assignment error, process history gap, kinetic limitation, transport effect, measurement artifact, model inadequacy or unmodeled coupling.

### AL451.32 — Design discriminating characterization and experiments

Propose measurements and controlled experiments that distinguish competing composition, phase, reaction, diffusion, corrosion or degradation hypotheses. Specify sampling, controls, calibration, safety, destructive status and AL-429 review.

### AL451.33 — Learn reusable materials relations with bounded transfer

Extract candidate structure-property-process relations, phase/kinetic patterns and degradation signatures from validated episodes. Preserve material family, composition, scale, processing, environment and negative transfer.

### AL451.34 — Explain a material state or transformation with evidence

Produce a traceable explanation connecting sample identity, composition, structure, phases, state, processing, environment, transformations, properties, measurements, model assumptions, uncertainty and alternatives.

### AL451.35 — Route canonical updates and enforce chemical/process safety

Prepare candidate knowledge updates for AL-423/AL-413 and belief revision through AL-443. Chemical handling, synthesis, heat treatment, corrosion tests, biological processing and industrial interventions require AL-417 authorization, safety controls and qualified domain review.

### AL451.36 — Audit reproducibility and close the episode

Record sample lineage, preparation, composition, methods, calibration, raw data, environment, model/database versions, process history, uncertainty, reviewer decisions, applicability and unresolved questions. Close only the declared scope.

## 11. Output contract

Every AL-451 episode returns:
- question, sample identity, batch lineage and system boundary;
- substance/material domain, composition and analytical basis;
- structure, phases, defects, interfaces and spatial scale;
- process/service history and environment;
- properties with conditions, units, method and uncertainty;
- candidate physical/chemical/structural/transport transformations;
- thermodynamic, kinetic and transport assumptions;
- selected characterization methods and their detection limits/blind spots;
- selected models, database/software versions and applicability envelope;
- distinction among observed, measured, inferred, assumed, fitted, database-derived and simulated claims;
- competing explanations, uncertainty and negative evidence;
- structure–property–process relations and their validation status;
- service requirements, compatibility and degradation hypotheses;
- discriminating measurements/experiments and authorization dependencies;
- candidate canonical updates and governance disposition;
- human review, unresolved questions and closure status.

## 12. Completion criteria

An episode is complete only for its declared sample, batch, composition basis, structure scale, state, environment, process history, time range, methods, models and evidence. It must state what was not measured, what lies below detection limits and which assumptions are unverified.

Thermodynamic favorability does not prove a reaction occurred. A phase diagram does not predict every process microstructure. A fitted kinetic law does not prove a molecular mechanism. A nominal grade does not prove actual composition. A measured surface does not establish bulk composition. A database prediction does not equal a certified measurement. A successful laboratory specimen does not prove production-scale reproducibility or safe industrial operation.

## 13. Research basis and limitations

Research 39 is a selected design dossier, not a systematic review or meta-analysis. It combines official terminology from IUPAC, reference-material and uncertainty practices from NIST, and peer-reviewed materials modelling reviews. It motivates explicit sample lineage, structure/property/process separation, thermodynamic/kinetic distinction, multiscale model provenance and method-aware uncertainty. It does not establish that one database or model is adequate for all materials and conditions.

## 14. Explicit non-claims

AL-451 does not claim that material names uniquely determine properties, that equilibrium phases must form on practical timescales, that every observed change is chemical, that every chemical transformation follows one simple rate law, that a single characterization method reveals complete composition/structure, that a model prediction is a certified value, or that a successful specimen test guarantees manufacturing reproducibility, lifetime or safety. It specifies a capability to be implemented and independently validated.
