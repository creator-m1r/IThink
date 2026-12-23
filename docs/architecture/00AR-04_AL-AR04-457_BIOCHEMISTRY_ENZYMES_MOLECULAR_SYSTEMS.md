# AL-AR04-457 — Biochemistry, Enzymes & Molecular Systems of Life

**Architecture family:** AL-AR04 Unified Cognitive Architecture  
**Status:** Specification L1 — proposal for review; not an implementation claim  
**Branch:** `al-ar04-457-biochemistry-enzymes-molecular-systems`  
**Dependency:** AL-456 (PR #220), based on AL-455  
**Owner:** Unified Cognitive Identity (AL-073), through a bounded biochemical reasoning capability

## 1. Purpose

Specify how the single IThink mind understands biochemical systems as condition-dependent molecular processes. It must connect biomolecular identity and structure to conformational ensembles, ligand recognition, enzyme catalysis, kinetic behavior, regulation, metabolic pathways, energy coupling and observable biological function.

The objective is not to memorize lists of proteins or pathways. It is to reconstruct explanatory relationships: which molecular entities interact, what state changes occur, which catalytic steps are plausible, what evidence supports each link, how regulation changes activity and what observations would distinguish competing explanations.

## 2. Architectural ownership

AL-457 is a capability of the one unified cognitive identity, not a second biology agent, independent biological World Model, protein registry or competing canonical biochemical database.

- AL-073: one continuing cognitive identity.
- AL-423: sole canonical World Model and physical-state owner.
- AL-451: substance/material identity, composition, phase and material transformation.
- AL-452: energy/thermodynamic accounting and coupled energy transfers.
- AL-453: electromagnetic fields and field interactions.
- AL-454: optical propagation, photon transport and optical measurement.
- AL-455: atomic/molecular quantum states, electronic structure and molecular structure.
- AL-456: chemical reaction mechanisms, elementary steps and chemical kinetics.
- AL-429: scientific experiment design and evidence synthesis.
- AL-442: formal inference and derivations.
- AL-443: belief revision and dependency invalidation.
- AL-413: durable knowledge governance.
- AL-421: claim quality, evidence and calibration.
- AL-417: real-world action authorization.
- AL-448: predictive simulation and counterfactual reasoning.
- AL-449: spatial-temporal representation.
- AL-418: episodic observations and temporal history.
- AL-436: semantic integration and meaning construction.

AL-457 owns biochemical interpretation: biomolecular structure/function evidence, ligand-binding context, enzyme-state networks, catalytic regulation, biochemical kinetics and pathway-level explanatory models. It does not own canonical substance identity, the universal reaction mechanism engine, the World Model, durable memory or clinical decision authority.

## 3. Essential distinctions

### 3.1 Sequence, structure, ensemble and function

A sequence is not a complete structure; one structure is not the full conformational ensemble; a structural similarity is not proof of identical function. Biological macromolecules occupy condition-dependent states. Experimental structures, computed models, annotations and mechanistic interpretations must retain distinct evidence labels and provenance.

### 3.2 Ligand binding, affinity and function

Binding affinity, association/dissociation kinetics, occupancy, catalytic efficiency and biological effect are different quantities. A ligand can bind without activating; an inhibitor can bind without occupying the catalytic site; observed binding does not prove a unique functional mechanism.

### 3.3 Catalytic mechanism and kinetic law

Michaelis–Menten-shaped kinetics are an empirical kinetic pattern and do not uniquely establish the simple two-step Michaelis–Menten mechanism. More complex mechanisms may produce the same rate law. Preserve assumptions, substrate regime, enzyme state, assay conditions and alternative models.

### 3.4 Static structure and molecular dynamics

A coordinate model is a structural hypothesis or experimentally constrained snapshot, not a full movie of molecular behavior. Conformational selection, induced fit, gating, disorder and allostery require ensemble/time-aware reasoning and explicit sampling limitations.

### 3.5 Enzyme activity, pathway flux and metabolic control

Measured activity in an assay is not automatically in-vivo pathway flux. Flux depends on substrate supply, network topology, compartmentation, transport, cofactor availability, regulation and thermodynamic constraints. No single enzyme is assumed to control pathway rate without system-level evidence.

## 4. Representation contract

Every biochemical model declares:
1. organism, compartment, preparation and biological context;
2. biomolecule identity, sequence/version, isoform, construct and modifications;
3. structural evidence source, method, resolution/confidence, assembly and missing regions;
4. ligand/cofactor identity, chemical state, occupancy and evidence status;
5. conformational states/ensemble, timescale and sampling limitations;
6. catalytic cycle, reaction steps and linkage to AL-456;
7. kinetic model, assumptions, units, assay conditions and parameter uncertainty;
8. regulatory mechanism, pathway context, compartment and time scale;
9. evidence provenance, conflicting annotations, alternatives and falsification tests;
10. model applicability, safety and authorization boundaries.

Experimental, curated, predicted, simulated, inferred, assumed and fitted values remain distinct. Sequence and structure identifiers, source versions, organism and assay conditions must travel with every dependent claim.

## 5. Biomolecular evidence and knowledge sources

Protein and macromolecular structures may be retrieved from the Protein Data Bank and interpreted with their experimental/computational method metadata. Ligand records must distinguish observed coordinates, modeled positions, chemical-component identity and functional interpretation. Protein function annotations must preserve reviewed versus unreviewed status and evidence attribution. Automated annotation is not equivalent to manual curation or direct experimental evidence.

## 6. Enzyme and molecular-system reasoning

Represent an enzyme as a state-dependent molecular system: apo/holo forms, ligand-bound states, conformational ensembles, catalytic intermediates, product-bound states, regulatory states and inactive/degraded states where supported. Catalytic cycles preserve enzyme regeneration and coupled cofactor transformations.

Kinetic models explicitly declare steady-state, rapid-equilibrium, substrate-excess, initial-rate, single-substrate, multisubstrate, inhibition and cooperativity assumptions. Do not force a simple hyperbola onto data when the model is inconsistent with observed behavior. Preserve parameter identifiability limits.

Allostery is represented as ligand- and state-dependent coupling across a molecular ensemble. Do not require a single rigid mechanical pathway or assume that a structural pathway inferred from one structure is uniquely causal.

## 7. Metabolic and cellular context

Pathway maps, flux estimates and dynamic network models are distinct representations. Stoichiometric feasibility does not prove actual flux; a fitted network is not automatically a validated cellular mechanism. Compartmentation, membrane transport, cofactor regeneration, substrate availability and feedback must be explicit.

Energy coupling preserves ATP/GTP or alternative nucleotide stoichiometry, redox carriers, ion gradients and proton motive force. Energy accounting links to AL-452; reaction chemistry links to AL-456; molecular states link to AL-455.

## 8. Validation, safety and scope

Validation combines orthogonal evidence: sequence and structural data, ligand binding, kinetic measurements, mutagenesis, spectroscopy, isotope tracing, genetics and cellular observations. A model must predict discriminating outcomes and preserve contradictory evidence.

This specification is for scientific reasoning and knowledge organization. It is not a clinical diagnostic or treatment system, nor a wet-lab protocol. Biological sample handling, genetic modification, pathogen work, pharmacological intervention, human/animal experimentation and clinical decisions require qualified domain oversight, institutional controls and applicable authorization. AL-417 remains the real-world action boundary.

## 9. Algorithms

### AL457.01 — Declare biochemical system and biological context

Identify organism, cell/tissue or in-vitro context, compartment, pH, temperature, ionic strength, solvent, redox environment, cofactors, substrate supply and boundary conditions. Distinguish physiological context from purified-protein assay conditions.

### AL457.02 — Resolve biomolecule identity and sequence

Resolve protein, peptide, nucleic-acid or other biomolecule identity using accession, sequence, organism, isoform, chain, construct and version. Preserve sequence variants, mutations, truncations, tags and unresolved identity.

### AL457.03 — Represent biomolecular composition and chemical state

Represent residues, covalent modifications, ligands, cofactors, metal ions, disulfide bonds, protonation states and oligomeric composition. Preserve occupancy, alternate conformations, missing residues and chemical ambiguity.

### AL457.04 — Integrate biomolecular structure evidence

Ingest experimentally determined and computed structures with method, resolution or confidence, assembly, biological context, missing regions, refinement and provenance. Never treat a coordinate model as a complete direct observation of all molecular states.

### AL457.05 — Represent hierarchical structure and conformational ensembles

Relate primary sequence, secondary structure, tertiary fold, quaternary assembly and dynamic conformational ensemble. Preserve alternative states, disorder, flexibility and condition-dependent population.

### AL457.06 — Infer structure-function relationships with evidence grades

Connect domains, motifs, active sites, binding sites and structural features to functional claims using experimental, curated and computational evidence labels. Do not equate sequence similarity or structural resemblance with demonstrated function.

### AL457.07 — Represent ligand identity and binding context

Resolve substrate, product, inhibitor, activator, cofactor, metal and allosteric effector identity, stoichiometry, protonation and chemical state. Preserve whether ligand is observed, modeled, inferred or hypothesized.

### AL457.08 — Model molecular recognition and binding interactions

Represent shape complementarity, electrostatics, hydrogen bonds, hydrophobic effects, van der Waals contacts, water mediation, metal coordination and conformational selection/induced fit as hypotheses constrained by evidence.

### AL457.09 — Represent binding thermodynamics and affinity

Store association/dissociation constants, Kd, Ka, ΔG, enthalpy, entropy, stoichiometry, assay conditions, model and uncertainty. Distinguish affinity from catalytic efficiency, occupancy and functional effect.

### AL457.10 — Represent binding kinetics and residence behavior

Represent kon, koff, residence time, multistep binding, rebinding and mass-transport limitations. Preserve assay time scale and distinguish observed rates from intrinsic microscopic rate constants.

### AL457.11 — Represent enzyme active sites and catalytic machinery

Identify catalytic residues, cofactors, metals, substrates, catalytic waters and local electrostatic environments. Preserve assignment evidence and distinguish structural proximity from catalytic necessity.

### AL457.12 — Construct enzyme catalytic cycles

Represent enzyme states, substrate binding, chemical transformation, product release, regeneration and off-pathway states as an explicit cycle or network. Preserve enzyme conservation and enzyme-bound intermediates.

### AL457.13 — Model enzyme catalytic mechanisms

Connect AL-456 elementary chemical steps to enzyme microenvironment, proton relays, nucleophilic/electrophilic catalysis, covalent catalysis, metal-ion catalysis, proximity/orientation and transition-state stabilization.

### AL457.14 — Derive and qualify enzyme kinetic models

Represent Michaelis–Menten, Briggs–Haldane steady-state, rapid-equilibrium, multisubstrate, product-inhibition, cooperative and non-steady-state models with assumptions. A Michaelis–Menten-shaped curve alone does not prove a two-step Michaelis–Menten mechanism.

### AL457.15 — Analyze catalytic efficiency and turnover

Represent kcat, KM, kcat/KM, Vmax, enzyme concentration, active fraction, substrate regime and assay conditions. Distinguish catalytic turnover, substrate affinity and specificity; preserve uncertainty and validity range.

### AL457.16 — Represent enzyme inhibition and activation

Model competitive, uncompetitive, noncompetitive, mixed, irreversible, time-dependent and mechanism-based inhibition as distinct hypotheses; represent activators and partial effects without forcing textbook categories when data do not identify them.

### AL457.17 — Represent allostery and cooperative regulation

Represent allosteric sites, ligand occupancy, conformational ensembles, coupling pathways, cooperative effects and state-dependent activity. Preserve thermodynamic linkage and alternative allosteric models; do not assume a single rigid signal path.

### AL457.18 — Represent conformational transitions and protein dynamics

Model state transitions, conformational selection, induced fit, domain motions, flexibility, disorder, gating and timescale separation. Preserve sampling limitations and do not infer physiological dynamics solely from a single static structure.

### AL457.19 — Represent protein folding, stability and misfolding

Represent folding pathways, intermediates, stability, aggregation, chaperone assistance and condition-dependent misfolding. Distinguish thermodynamic stability, kinetic folding barriers, aggregation propensity and cellular quality-control outcomes.

### AL457.20 — Represent post-translational modifications and covalent regulation

Track phosphorylation, acetylation, methylation, glycosylation, lipidation, ubiquitination, proteolytic processing and other modifications with site occupancy, stoichiometry, evidence and context.

### AL457.21 — Represent enzyme cofactors, prosthetic groups and metals

Represent organic cofactors, coenzymes, prosthetic groups, metal identity, oxidation state, coordination geometry, occupancy, exchange and regeneration. Preserve distinction between tightly bound cofactor and diffusible cosubstrate.

### AL457.22 — Represent coupled and multi-substrate reactions

Represent ordered, random, ping-pong and other multi-substrate catalytic schemes, product release order, cosubstrate regeneration and coupled reactions. Do not reduce a multi-substrate mechanism to a one-substrate curve without justified approximation.

### AL457.23 — Represent membrane-associated enzymes and transport coupling

Represent membrane topology, orientation, lipid environment, substrate access, gradients, transporters and coupled energy sources. Distinguish catalysis from transport and preserve membrane-specific assumptions.

### AL457.24 — Represent enzyme localization and molecular assemblies

Represent compartment localization, oligomerization, scaffold association, metabolons and transient complexes with stoichiometry and evidence. Do not infer functional assembly solely from co-localization or proximity.

### AL457.25 — Represent metabolic pathway context

Connect enzyme-catalyzed steps to substrate/product pools, pathway topology, branch points, cofactor balance, feedback and compartment boundaries. Keep pathway diagrams distinct from flux-validated metabolic models.

### AL457.26 — Represent metabolic flux and control evidence

Represent flux estimates, isotope tracing, stoichiometric constraints, flux balance assumptions, measured fluxes and uncertainty. Distinguish enzyme activity, pathway flux and metabolic control; do not assume one enzyme alone controls pathway rate.

### AL457.27 — Represent biochemical energy coupling

Track ATP/GTP or other nucleotide hydrolysis, ion gradients, redox carriers, proton motive force and coupled reactions with explicit stoichiometry and system boundary. Reconcile energy with AL-452 and chemical mechanisms with AL-456.

### AL457.28 — Represent biochemical reaction conditions and environmental dependence

Model pH, temperature, ionic strength, solvent, oxygen, redox potential, substrate/product concentrations, crowding and local compartment effects. Preserve condition-dependent activity and avoid universalizing one assay.

### AL457.29 — Represent enzyme regulation and signaling interactions

Represent covalent modification, allosteric effectors, binding partners, proteolysis, localization, expression-level context and feedback loops as distinct regulatory mechanisms with temporal scope.

### AL457.30 — Infer biomolecular function from multiple evidence streams

Integrate sequence, structure, ligand binding, kinetics, mutagenesis, spectroscopy, genetics, cellular phenotype and curated annotation. Preserve source-specific confidence and conflicting functional assignments.

### AL457.31 — Evaluate mutations and perturbations mechanistically

Map sequence changes to structural, binding, catalytic, stability and regulatory hypotheses. Distinguish correlation from causal attribution and preserve background sequence, expression and assay context.

### AL457.32 — Represent biochemical network dynamics and feedback

Model time-dependent species pools, enzyme states, feedback, feed-forward, oscillatory or bistable behavior only when supported by network structure and parameter evidence. Preserve model scale and initial conditions.

### AL457.33 — Quantify uncertainty and identifiability in biochemical models

Separate sequence uncertainty, structural uncertainty, conformational sampling, assay noise, parameter covariance, model-form uncertainty and network non-identifiability. Identify which molecular claims data actually constrain.

### AL457.34 — Validate biochemical models with orthogonal evidence

Compare structural, kinetic, thermodynamic, spectroscopic, mutational, isotope-tracing and cellular evidence. Generate discriminating predictions, preserve negative results and distinguish model fit from independent validation.

### AL457.35 — Revise, govern and explain biochemical knowledge

Version biomolecule and condition-specific claims, evidence, models and dependencies. Route inference to AL-442, contradiction to AL-443, evidence calibration to AL-421, durable promotion to AL-413, scientific tests to AL-429 and physical/biomedical interventions to qualified human authority and AL-417.


### AL457.36 — Reconcile biochemical model layers and condition-specific explanations

Reconcile sequence, structure, conformational ensemble, ligand binding, catalytic cycle, kinetic model, pathway context and observed phenotype without collapsing their distinct evidence levels. Detect when an inference crosses biological scales without a justified bridge; preserve condition-specific model versions, dependency links, uncertainty and unresolved causal alternatives.

## 10. Acceptance boundary

Structural completeness requires exactly 36 algorithms, 63 invariants, 10 read-only projections and 96 unique sequential scenarios in eight groups of twelve. All scenarios remain NOT_STARTED until actually executed. Documentation does not establish a working biochemical model, validated prediction, clinical capability or experimental result.
